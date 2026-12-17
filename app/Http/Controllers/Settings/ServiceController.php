<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\ClinicSetting;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public const SERVICE_TYPES = [
        'clinic_session' => 'In-Clinic Session',
        'home_visit_session' => 'Home Visit Session',
        'consultation' => 'Clinical Consultation',
        'modality' => 'Modality / Specialized Procedure',
    ];

    public function create(): View
    {
        return view('settings.services.create', [
            'serviceTypes' => self::SERVICE_TYPES,
            'clinic' => ClinicSetting::current(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateService($request);
        $validated['is_active'] = $request->boolean('is_active');

        $service = Service::create($validated);

        return redirect()->route('settings.index', ['tab' => 'services'])
            ->with('success', "Service \"{$service->name}\" created.");
    }

    public function edit(Service $service): View
    {
        return view('settings.services.edit', [
            'service' => $service,
            'serviceTypes' => self::SERVICE_TYPES,
            'clinic' => ClinicSetting::current(),
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $this->validateService($request, $service);
        $validated['is_active'] = $request->boolean('is_active');

        $service->update($validated);

        return redirect()->route('settings.index', ['tab' => 'services'])
            ->with('success', "Service \"{$service->name}\" updated.");
    }

    public function toggle(Service $service): RedirectResponse
    {
        $service->update(['is_active' => ! $service->is_active]);
        $state = $service->is_active ? 'activated' : 'deactivated';

        return redirect()->route('settings.index', ['tab' => 'services'])
            ->with('success', "Service \"{$service->name}\" {$state}.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateService(Request $request, ?Service $service = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('services', 'code')->ignore($service?->id),
            ],
            'service_type' => ['required', Rule::in(array_keys(self::SERVICE_TYPES))],
            'description' => ['nullable', 'string', 'max:1000'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:360'],
            'base_rate' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'home_visit_additional_fee' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'tax_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
