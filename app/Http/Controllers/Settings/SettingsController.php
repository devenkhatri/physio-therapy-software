<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\ClinicSetting;
use App\Models\Equipment;
use App\Models\Exercise;
use App\Models\Package;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SettingsController extends Controller
{
    public const TABS = ['clinic', 'staff', 'services', 'packages', 'equipment', 'exercises'];

    public function index(Request $request): View
    {
        $activeTab = in_array($request->query('tab'), self::TABS, true)
            ? $request->query('tab')
            : 'clinic';

        $clinic = ClinicSetting::current();
        $themes = ClinicSetting::THEMES;
        $staff = User::with('therapistProfile')->orderBy('role')->orderBy('name')->get();
        $services = Service::withCount('packages')->orderBy('service_type')->orderBy('name')->get();
        $packages = Package::with('service')->orderBy('package_type')->orderBy('name')->get();
        $equipmentList = Equipment::orderBy('status')->orderBy('name')->get();
        $exercises = Exercise::orderByDesc('is_active')->orderBy('target_body_part')->orderBy('name')->get();

        return view('settings.index', compact(
            'activeTab',
            'clinic',
            'themes',
            'staff',
            'services',
            'packages',
            'equipmentList',
            'exercises'
        ));
    }

    public function updateClinic(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'clinic_name' => ['required', 'string', 'max:150'],
            'clinic_tagline' => ['required', 'string', 'max:150'],
            'clinic_description' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
            'currency_symbol' => ['required', 'string', 'max:10'],
            'default_session_fee' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'default_home_visit_charge' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'default_slot_duration_minutes' => ['required', 'integer', 'min:10', 'max:240'],
            'default_tax_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'invoice_prefix' => ['required', 'string', 'max:20', 'alpha_dash'],
            'invoice_footer_note' => ['nullable', 'string', 'max:500'],
            'theme' => ['required', Rule::in(array_keys(ClinicSetting::THEMES))],
            'footer_left_text' => ['nullable', 'string', 'max:255'],
            'footer_right_text' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $clinic = ClinicSetting::query()->first() ?? ClinicSetting::create(ClinicSetting::DEFAULTS);

        $data = collect($validated)->except(['logo', 'remove_logo'])->all();

        if ($request->boolean('remove_logo') && $clinic->logo_path) {
            Storage::disk('public')->delete($clinic->logo_path);
            $data['logo_path'] = null;
        }

        if ($request->hasFile('logo')) {
            if ($clinic->logo_path) {
                Storage::disk('public')->delete($clinic->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('branding', 'public');
        }

        $clinic->update($data);
        ClinicSetting::clearCache();

        return redirect()->route('settings.index', ['tab' => 'clinic'])
            ->with('success', 'Clinic & application settings updated successfully.');
    }

    public function brandLogo(): Response
    {
        $clinic = ClinicSetting::current();

        if (empty($clinic->logo_path) || ! Storage::disk('public')->exists($clinic->logo_path)) {
            abort(404);
        }

        return Storage::disk('public')->response($clinic->logo_path, null, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
