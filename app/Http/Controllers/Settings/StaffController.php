<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\ClinicSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function create(): View
    {
        return view('settings.staff.create', [
            'roles' => User::ROLES,
            'defaultSlotDuration' => ClinicSetting::current()->default_slot_duration_minutes,
            'defaultSessionFee' => ClinicSetting::current()->default_session_fee,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStaff($request);

        DB::transaction(function () use ($validated, $request): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'role' => $validated['role'],
                'status' => $validated['status'],
                'password' => Hash::make($validated['password']),
            ]);

            if ($user->role === 'therapist') {
                $this->syncTherapistProfile($user, $validated, $request);
            }
        });

        return redirect()->route('settings.index', ['tab' => 'staff'])
            ->with('success', "Staff account for \"{$validated['name']}\" created.");
    }

    public function edit(User $staff): View
    {
        $staff->load('therapistProfile');

        return view('settings.staff.edit', [
            'staff' => $staff,
            'roles' => User::ROLES,
            'defaultSlotDuration' => ClinicSetting::current()->default_slot_duration_minutes,
            'defaultSessionFee' => ClinicSetting::current()->default_session_fee,
        ]);
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $validated = $this->validateStaff($request, $staff);

        if ($request->user()?->id === $staff->id) {
            if ($validated['role'] !== 'admin' || $validated['status'] !== 'active') {
                return back()->withInput()->with('error', 'You cannot demote or deactivate your own active admin account.');
            }
        }

        DB::transaction(function () use ($staff, $validated, $request): void {
            $payload = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'role' => $validated['role'],
                'status' => $validated['status'],
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = Hash::make($validated['password']);
            }

            $staff->update($payload);

            if ($staff->role === 'therapist') {
                $this->syncTherapistProfile($staff, $validated, $request);
            }
        });

        return redirect()->route('settings.index', ['tab' => 'staff'])
            ->with('success', "Staff account for \"{$staff->name}\" updated.");
    }

    public function toggle(Request $request, User $staff): RedirectResponse
    {
        if ($request->user()?->id === $staff->id) {
            return redirect()->route('settings.index', ['tab' => 'staff'])
                ->with('error', 'You cannot deactivate your own logged-in admin account.');
        }

        $newStatus = $staff->status === 'active' ? 'inactive' : 'active';
        $staff->update(['status' => $newStatus]);

        return redirect()->route('settings.index', ['tab' => 'staff'])
            ->with('success', "{$staff->name} marked as {$newStatus}.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateStaff(Request $request, ?User $staff = null): array
    {
        $isCreate = $staff === null;
        $isTherapist = $request->input('role') === 'therapist';

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($staff?->id),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'status' => ['required', 'in:active,inactive'],
            'password' => [$isCreate ? 'required' : 'nullable', 'string', 'min:6', 'confirmed'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'specialization' => [$isTherapist ? 'required' : 'nullable', 'string', 'max:255'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:80'],
            'slot_duration_minutes' => ['nullable', 'integer', 'min:10', 'max:240'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'home_visit_fee' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'is_available_for_home_visits' => ['nullable', 'boolean'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function syncTherapistProfile(User $user, array $validated, Request $request): void
    {
        $clinic = ClinicSetting::current();

        $user->therapistProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'qualification' => $validated['qualification'] ?? null,
                'specialization' => $validated['specialization'] ?? 'General Physiotherapy',
                'license_number' => $validated['license_number'] ?? null,
                'experience_years' => $validated['experience_years'] ?? 0,
                'slot_duration_minutes' => $validated['slot_duration_minutes'] ?? $clinic->default_slot_duration_minutes,
                'consultation_fee' => $validated['consultation_fee'] ?? $clinic->default_session_fee,
                'home_visit_fee' => $validated['home_visit_fee'] ?? ($clinic->default_session_fee + $clinic->default_home_visit_charge),
                'is_available_for_home_visits' => $request->boolean('is_available_for_home_visits'),
                'bio' => $validated['bio'] ?? null,
            ]
        );
    }
}
