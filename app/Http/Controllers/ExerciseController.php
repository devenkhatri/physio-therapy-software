<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Patient;
use App\Models\PrescribedExercise;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExerciseController extends Controller
{
    public const CATEGORIES = [
        'strengthening' => 'Strengthening',
        'stretching' => 'Stretching',
        'mobility' => 'Mobility / Range of Motion',
        'balance' => 'Balance & Proprioception',
        'aerobic' => 'Aerobic & Conditioning',
        'postural' => 'Postural Correction',
    ];

    public const DIFFICULTY_LEVELS = [
        'beginner' => 'Beginner',
        'intermediate' => 'Intermediate',
        'advanced' => 'Advanced',
    ];

    public function index(Request $request): View
    {
        $query = Exercise::where('is_active', true);

        if ($request->filled('target')) {
            $query->where('target_body_part', 'like', "%{$request->input('target')}%");
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $exercises = $query->latest('id')->paginate(12)->withQueryString();
        $targetRegions = Exercise::where('is_active', true)
            ->orderBy('target_body_part')
            ->distinct()
            ->pluck('target_body_part');
        $patients = Patient::where('status', 'active')->orderBy('first_name')->get();
        $therapists = User::where('role', 'therapist')->where('status', 'active')->get();
        $categories = self::CATEGORIES;

        return view('exercises.index', compact('exercises', 'targetRegions', 'patients', 'therapists', 'categories'));
    }

    public function create(): View
    {
        return view('exercises.create', [
            'categories' => self::CATEGORIES,
            'difficultyLevels' => self::DIFFICULTY_LEVELS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateExercise($request);
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        $exercise = Exercise::create($validated);

        return $this->redirectAfterMutation($request, "Exercise \"{$exercise->name}\" added to the library.");
    }

    public function edit(Exercise $exercise): View
    {
        return view('exercises.edit', [
            'exercise' => $exercise,
            'categories' => self::CATEGORIES,
            'difficultyLevels' => self::DIFFICULTY_LEVELS,
        ]);
    }

    public function update(Request $request, Exercise $exercise): RedirectResponse
    {
        $validated = $this->validateExercise($request);
        $validated['is_active'] = $request->boolean('is_active');

        $exercise->update($validated);

        return $this->redirectAfterMutation($request, "Exercise \"{$exercise->name}\" updated.");
    }

    public function toggle(Request $request, Exercise $exercise): RedirectResponse
    {
        $exercise->update(['is_active' => ! $exercise->is_active]);
        $state = $exercise->is_active ? 'activated' : 'deactivated';

        return $this->redirectAfterMutation($request, "Exercise \"{$exercise->name}\" {$state}.");
    }

    public function prescribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'therapist_id' => 'required|exists:users,id',
            'exercise_id' => 'required|exists:exercises,id',
            'sets' => 'required|integer|min:1|max:10',
            'repetitions' => 'required|integer|min:1|max:50',
            'hold_seconds' => 'required|integer|min:0|max:120',
            'frequency_times_daily' => 'required|integer|min:1|max:6',
            'notes' => 'nullable|string|max:255',
        ]);

        PrescribedExercise::create($validated);

        return redirect()->route('patients.show', $validated['patient_id'])
            ->with('success', 'Exercise prescribed successfully to patient home care plan!');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateExercise(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'target_body_part' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:'.implode(',', array_keys(self::CATEGORIES))],
            'difficulty_level' => ['required', 'in:'.implode(',', array_keys(self::DIFFICULTY_LEVELS))],
            'instructions' => ['required', 'string'],
            'precautions' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function redirectAfterMutation(Request $request, string $message): RedirectResponse
    {
        if ($request->input('redirect_to') === 'settings' && $request->user()?->isAdmin()) {
            return redirect()->route('settings.index', ['tab' => 'exercises'])
                ->with('success', $message);
        }

        return redirect()->route('exercises.index')->with('success', $message);
    }
}
