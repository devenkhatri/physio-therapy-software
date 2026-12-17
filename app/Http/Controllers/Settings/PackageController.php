<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PackageController extends Controller
{
    public const PACKAGE_TYPES = [
        'clinic' => 'In-Clinic Package',
        'home_visit' => 'Home Visit Package',
        'hybrid' => 'Hybrid (Clinic + Home)',
    ];

    public function create(): View
    {
        return view('settings.packages.create', [
            'packageTypes' => self::PACKAGE_TYPES,
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePackage($request);
        $validated['is_active'] = $request->boolean('is_active');

        $package = Package::create($validated);

        return redirect()->route('settings.index', ['tab' => 'packages'])
            ->with('success', "Package \"{$package->name}\" created.");
    }

    public function edit(Package $package): View
    {
        return view('settings.packages.edit', [
            'package' => $package,
            'packageTypes' => self::PACKAGE_TYPES,
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $validated = $this->validatePackage($request);
        $validated['is_active'] = $request->boolean('is_active');

        $package->update($validated);

        return redirect()->route('settings.index', ['tab' => 'packages'])
            ->with('success', "Package \"{$package->name}\" updated.");
    }

    public function toggle(Package $package): RedirectResponse
    {
        $package->update(['is_active' => ! $package->is_active]);
        $state = $package->is_active ? 'activated' : 'deactivated';

        return redirect()->route('settings.index', ['tab' => 'packages'])
            ->with('success', "Package \"{$package->name}\" {$state}.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePackage(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'service_id' => ['nullable', 'exists:services,id'],
            'package_type' => ['required', Rule::in(array_keys(self::PACKAGE_TYPES))],
            'total_sessions' => ['required', 'integer', 'min:1', 'max:500'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'validity_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
