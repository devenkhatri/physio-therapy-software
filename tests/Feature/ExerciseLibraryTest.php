<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExerciseLibraryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $therapist;

    private User $receptionist;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Dr. Sanjeev Roy',
            'email' => 'admin@physio.local',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('admin123'),
        ]);

        $this->therapist = User::create([
            'name' => 'Dr. Rajesh Sharma',
            'email' => 'therapist@physio.local',
            'role' => 'therapist',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);

        $this->receptionist = User::create([
            'name' => 'Kavita Das',
            'email' => 'reception@physio.local',
            'role' => 'receptionist',
            'status' => 'active',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_admin_and_therapist_can_add_and_edit_exercises(): void
    {
        $this->actingAs($this->admin)
            ->get(route('exercises.index'))
            ->assertOk()
            ->assertSee('Add Exercise');

        $this->actingAs($this->admin)
            ->get(route('exercises.create'))
            ->assertOk();

        $createResponse = $this->actingAs($this->admin)->post(route('exercises.store'), [
            'name' => 'Scapular Wall Angels',
            'target_body_part' => 'Shoulder & Upper Back',
            'category' => 'postural',
            'difficulty_level' => 'beginner',
            'instructions' => 'Stand against wall and slide arms overhead slowly.',
            'precautions' => 'Stop if anterior shoulder pinching occurs.',
            'is_active' => '1',
        ]);

        $createResponse->assertRedirect(route('exercises.index'));

        $this->assertDatabaseHas('exercises', [
            'name' => 'Scapular Wall Angels',
            'target_body_part' => 'Shoulder & Upper Back',
            'category' => 'postural',
            'difficulty_level' => 'beginner',
            'is_active' => 1,
        ]);

        $exercise = Exercise::where('name', 'Scapular Wall Angels')->firstOrFail();

        $this->actingAs($this->therapist)
            ->get(route('exercises.edit', $exercise))
            ->assertOk();

        $updateResponse = $this->actingAs($this->therapist)->put(route('exercises.update', $exercise), [
            'name' => 'Scapular Wall Angels (Modified)',
            'target_body_part' => 'Shoulder & Upper Back',
            'category' => 'mobility',
            'difficulty_level' => 'intermediate',
            'instructions' => 'Keep ribs tucked while sliding arms.',
            'precautions' => 'Avoid shrugging upper traps.',
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('exercises.index'));

        $this->assertDatabaseHas('exercises', [
            'id' => $exercise->id,
            'name' => 'Scapular Wall Angels (Modified)',
            'category' => 'mobility',
            'difficulty_level' => 'intermediate',
        ]);
    }

    public function test_toggling_exercise_hides_inactive_exercise_from_library_index(): void
    {
        $exercise = Exercise::create([
            'name' => 'Single Leg Balance',
            'target_body_part' => 'Ankle & Foot',
            'category' => 'balance',
            'difficulty_level' => 'beginner',
            'instructions' => 'Stand on one foot near a counter for 30 seconds.',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('exercises.toggle', $exercise), ['redirect_to' => 'settings'])
            ->assertRedirect(route('settings.index', ['tab' => 'exercises']));

        $this->assertDatabaseHas('exercises', [
            'id' => $exercise->id,
            'is_active' => 0,
        ]);

        $this->flushSession();

        $this->actingAs($this->therapist)
            ->get(route('exercises.index'))
            ->assertOk()
            ->assertDontSee('Single Leg Balance')
            ->assertSee('No exercises found matching your filter criteria.');
    }

    public function test_receptionist_cannot_create_edit_or_toggle_exercises(): void
    {
        $exercise = Exercise::create([
            'name' => 'Heel Slides',
            'target_body_part' => 'Knee',
            'category' => 'mobility',
            'difficulty_level' => 'beginner',
            'instructions' => 'Slide heel toward glutes while lying supine.',
            'is_active' => true,
        ]);

        $this->actingAs($this->receptionist)->get(route('exercises.create'))->assertForbidden();
        $this->actingAs($this->receptionist)->post(route('exercises.store'), [
            'name' => 'Blocked Exercise',
            'target_body_part' => 'Knee',
            'category' => 'mobility',
            'difficulty_level' => 'beginner',
            'instructions' => 'Test',
        ])->assertForbidden();
        $this->actingAs($this->receptionist)->get(route('exercises.edit', $exercise))->assertForbidden();
        $this->actingAs($this->receptionist)->put(route('exercises.update', $exercise), [
            'name' => 'Blocked Edit',
            'target_body_part' => 'Knee',
            'category' => 'mobility',
            'difficulty_level' => 'beginner',
            'instructions' => 'Test',
        ])->assertForbidden();
        $this->actingAs($this->receptionist)->patch(route('exercises.toggle', $exercise))->assertForbidden();
    }

    public function test_exercise_store_validates_required_and_enum_fields(): void
    {
        $response = $this->actingAs($this->admin)->post(route('exercises.store'), [
            'name' => '',
            'target_body_part' => '',
            'category' => 'invalid_category',
            'difficulty_level' => 'expert',
            'instructions' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'target_body_part', 'category', 'difficulty_level', 'instructions']);
    }
}
