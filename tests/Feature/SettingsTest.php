<?php

namespace Tests\Feature;

use App\Models\ClinicSetting;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\Patient;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsTest extends TestCase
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

    public function test_only_admin_can_access_settings_and_see_settings_link(): void
    {
        foreach (['clinic', 'staff', 'services', 'packages', 'equipment', 'exercises'] as $tab) {
            $this->actingAs($this->admin)
                ->get(route('settings.index', ['tab' => $tab]))
                ->assertOk();
        }

        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertSee(route('settings.index'));

        $this->actingAs($this->therapist)
            ->get(route('settings.index'))
            ->assertForbidden();

        $this->actingAs($this->therapist)
            ->get(route('dashboard'))
            ->assertDontSee(route('settings.index'));

        $this->actingAs($this->receptionist)
            ->get(route('settings.index'))
            ->assertForbidden();

        $this->actingAs($this->receptionist)
            ->put(route('settings.clinic.update'), ['clinic_name' => 'Hacked'])
            ->assertForbidden();
    }

    public function test_admin_can_update_clinic_settings_and_defaults_apply_to_sessions(): void
    {
        $response = $this->actingAs($this->admin)->put(route('settings.clinic.update'), [
            'clinic_name' => 'Apex Rehab Clinic',
            'clinic_tagline' => 'Sports & Spine Center',
            'clinic_description' => 'Specialized orthopedic and home rehab.',
            'phone' => '+91 90000 11111',
            'email' => 'care@apexrehab.local',
            'address' => 'Indiranagar, Bengaluru',
            'currency_symbol' => '₹',
            'default_session_fee' => 850.00,
            'default_home_visit_charge' => 300.00,
            'default_slot_duration_minutes' => 60,
            'default_tax_percentage' => 5.00,
            'invoice_prefix' => 'APX',
            'invoice_footer_note' => 'Payment due within 7 days.',
            'theme' => 'ocean_mist',
            'footer_left_text' => 'Apex Rehab • Custom Footer',
            'footer_right_text' => '',
        ]);

        $response->assertRedirect(route('settings.index', ['tab' => 'clinic']));

        $this->assertDatabaseHas('clinic_settings', [
            'clinic_name' => 'Apex Rehab Clinic',
            'invoice_prefix' => 'APX',
            'default_session_fee' => 850.00,
            'theme' => 'ocean_mist',
            'footer_left_text' => 'Apex Rehab • Custom Footer',
        ]);

        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertSee('Apex Rehab Clinic')
            ->assertSee('Apex Rehab • Custom Footer')
            ->assertSee('Ocean Teal & Cool Mist Clinical Palette')
            ->assertSee('#1D7380');

        $this->actingAs($this->admin)
            ->put(route('settings.clinic.update'), [
                'clinic_name' => 'Apex Rehab Clinic',
                'clinic_tagline' => 'Sports & Spine Center',
                'currency_symbol' => '₹',
                'default_session_fee' => 850.00,
                'default_home_visit_charge' => 300.00,
                'default_slot_duration_minutes' => 60,
                'default_tax_percentage' => 5.00,
                'invoice_prefix' => 'APX',
                'theme' => 'invalid_theme',
            ])
            ->assertSessionHasErrors('theme');

        $patient = Patient::create([
            'patient_uid' => 'PHY-2026-0100',
            'first_name' => 'Riya',
            'last_name' => 'Nair',
            'gender' => 'female',
            'phone' => '+91 99999 00000',
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->post(route('sessions.store'), [
            'patient_id' => $patient->id,
            'therapist_id' => $this->therapist->id,
            'session_date' => date('Y-m-d'),
            'service_location' => 'home_visit',
            'current_pain_vas' => 4,
            'billing_type' => 'per_session',
        ]);

        $this->assertDatabaseHas('invoices', [
            'patient_id' => $patient->id,
            'service_amount' => 850.00,
            'travel_charge' => 300.00,
            'total_amount' => 1150.00,
        ]);

        $invoicePrefix = ClinicSetting::current()->invoice_prefix;
        $this->assertSame('APX', $invoicePrefix);
    }

    public function test_admin_can_manage_staff_and_cannot_lock_out_self(): void
    {
        $createResponse = $this->actingAs($this->admin)->post(route('settings.staff.store'), [
            'name' => 'Dr. Meera Iyer',
            'email' => 'meera.physio@physio.local',
            'phone' => '+91 98123 12345',
            'role' => 'therapist',
            'status' => 'active',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'specialization' => 'Pediatric & Neuro Rehab',
            'qualification' => 'MPT (Neuro)',
            'experience_years' => 7,
            'slot_duration_minutes' => 45,
            'consultation_fee' => 750.00,
            'home_visit_fee' => 1050.00,
            'is_available_for_home_visits' => '1',
        ]);

        $createResponse->assertRedirect(route('settings.index', ['tab' => 'staff']));

        $newStaff = User::where('email', 'meera.physio@physio.local')->firstOrFail();
        $this->assertDatabaseHas('therapist_profiles', [
            'user_id' => $newStaff->id,
            'specialization' => 'Pediatric & Neuro Rehab',
            'consultation_fee' => 750.00,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('settings.staff.toggle', $newStaff))
            ->assertRedirect(route('settings.index', ['tab' => 'staff']));

        $this->assertDatabaseHas('users', [
            'id' => $newStaff->id,
            'status' => 'inactive',
        ]);

        // Self-lockout guard
        $this->actingAs($this->admin)
            ->patch(route('settings.staff.toggle', $this->admin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)
            ->put(route('settings.staff.update', $this->admin), [
                'name' => $this->admin->name,
                'email' => $this->admin->email,
                'role' => 'receptionist',
                'status' => 'active',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_manage_services_packages_and_equipment(): void
    {
        $this->actingAs($this->admin)->post(route('settings.services.store'), [
            'name' => 'Sports Taping & Rehab',
            'code' => 'SRV-TAPE-01',
            'service_type' => 'modality',
            'duration_minutes' => 30,
            'base_rate' => 550.00,
            'home_visit_additional_fee' => 150.00,
            'tax_percentage' => 0.00,
            'is_active' => '1',
        ])->assertRedirect(route('settings.index', ['tab' => 'services']));

        $service = Service::where('code', 'SRV-TAPE-01')->firstOrFail();

        $this->actingAs($this->admin)->put(route('settings.services.update', $service), [
            'name' => 'Sports Taping & Kinesio Rehab',
            'code' => 'SRV-TAPE-01',
            'service_type' => 'modality',
            'duration_minutes' => 35,
            'base_rate' => 650.00,
            'home_visit_additional_fee' => 150.00,
            'tax_percentage' => 5.00,
            'is_active' => '1',
        ])->assertRedirect(route('settings.index', ['tab' => 'services']));

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'base_rate' => 650.00,
        ]);

        $this->actingAs($this->admin)->post(route('settings.packages.store'), [
            'name' => '5-Session Ankle Recovery',
            'service_id' => $service->id,
            'package_type' => 'clinic',
            'total_sessions' => 5,
            'price' => 2800.00,
            'validity_days' => 30,
            'is_active' => '1',
        ])->assertRedirect(route('settings.index', ['tab' => 'packages']));

        $package = Package::where('name', '5-Session Ankle Recovery')->firstOrFail();

        $this->actingAs($this->admin)
            ->patch(route('settings.packages.toggle', $package))
            ->assertRedirect(route('settings.index', ['tab' => 'packages']));

        $this->assertDatabaseHas('packages', [
            'id' => $package->id,
            'is_active' => 0,
        ]);

        $this->actingAs($this->admin)->post(route('settings.equipment.store'), [
            'name' => 'Laser Therapy Unit',
            'equipment_code' => 'EQ-LASER-01',
            'is_portable' => '1',
            'current_location' => 'clinic',
            'serial_number' => 'LSR-2026-001',
            'status' => 'operational',
        ])->assertRedirect(route('settings.index', ['tab' => 'equipment']));

        $equipment = Equipment::where('equipment_code', 'EQ-LASER-01')->firstOrFail();

        $this->actingAs($this->admin)->put(route('settings.equipment.update', $equipment), [
            'name' => 'Laser Therapy Unit',
            'equipment_code' => 'EQ-LASER-01',
            'is_portable' => '1',
            'current_location' => 'assigned_to_home_visit',
            'serial_number' => 'LSR-2026-001',
            'status' => 'under_maintenance',
        ])->assertRedirect(route('settings.index', ['tab' => 'equipment']));

        $this->assertDatabaseHas('equipment', [
            'id' => $equipment->id,
            'current_location' => 'assigned_to_home_visit',
            'status' => 'under_maintenance',
        ]);
    }

    public function test_admin_can_upload_serve_and_remove_brand_logo(): void
    {
        Storage::fake('public');

        $this->get(route('brand.logo'))->assertNotFound();

        $file = UploadedFile::fake()->image('clinic-logo.png', 160, 160);

        $this->actingAs($this->admin)->put(route('settings.clinic.update'), [
            'clinic_name' => 'PhysioCare',
            'clinic_tagline' => 'Rehab & Home EMR',
            'currency_symbol' => '₹',
            'default_session_fee' => 600.00,
            'default_home_visit_charge' => 250.00,
            'default_slot_duration_minutes' => 45,
            'default_tax_percentage' => 0.00,
            'invoice_prefix' => 'INV',
            'theme' => 'sage_ivory',
            'logo' => $file,
        ])->assertRedirect(route('settings.index', ['tab' => 'clinic']));

        $setting = ClinicSetting::current();
        $this->assertNotNull($setting->logo_path);
        Storage::disk('public')->assertExists($setting->logo_path);

        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertSee(route('brand.logo'));

        $this->get(route('brand.logo'))->assertOk();

        $oldPath = $setting->logo_path;

        $this->actingAs($this->admin)->put(route('settings.clinic.update'), [
            'clinic_name' => 'PhysioCare',
            'clinic_tagline' => 'Rehab & Home EMR',
            'currency_symbol' => '₹',
            'default_session_fee' => 600.00,
            'default_home_visit_charge' => 250.00,
            'default_slot_duration_minutes' => 45,
            'default_tax_percentage' => 0.00,
            'invoice_prefix' => 'INV',
            'theme' => 'sage_ivory',
            'remove_logo' => '1',
        ])->assertRedirect(route('settings.index', ['tab' => 'clinic']));

        Storage::disk('public')->assertMissing($oldPath);
        $this->assertNull(ClinicSetting::current()->logo_path);
        $this->get(route('brand.logo'))->assertNotFound();
    }
}
