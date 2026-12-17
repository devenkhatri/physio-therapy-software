<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public const LOCATIONS = [
        'clinic' => 'In-Clinic',
        'assigned_to_home_visit' => 'Assigned to Home Visit',
    ];

    public const STATUSES = [
        'operational' => 'Operational',
        'under_maintenance' => 'Under Maintenance',
        'out_of_order' => 'Out of Order',
    ];

    public function create(): View
    {
        return view('settings.equipment.create', [
            'locations' => self::LOCATIONS,
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEquipment($request);
        $validated['is_portable'] = $request->boolean('is_portable');

        $equipment = Equipment::create($validated);

        return redirect()->route('settings.index', ['tab' => 'equipment'])
            ->with('success', "Equipment \"{$equipment->name}\" added.");
    }

    public function edit(Equipment $equipment): View
    {
        return view('settings.equipment.edit', [
            'equipment' => $equipment,
            'locations' => self::LOCATIONS,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $validated = $this->validateEquipment($request, $equipment);
        $validated['is_portable'] = $request->boolean('is_portable');

        $equipment->update($validated);

        return redirect()->route('settings.index', ['tab' => 'equipment'])
            ->with('success', "Equipment \"{$equipment->name}\" updated.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEquipment(Request $request, ?Equipment $equipment = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'equipment_code' => [
                'required',
                'string',
                'max:60',
                Rule::unique('equipment', 'equipment_code')->ignore($equipment?->id),
            ],
            'is_portable' => ['nullable', 'boolean'],
            'current_location' => ['required', Rule::in(array_keys(self::LOCATIONS))],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'purchase_date' => ['nullable', 'date'],
            'last_serviced_date' => ['nullable', 'date'],
            'next_service_due' => ['nullable', 'date'],
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
