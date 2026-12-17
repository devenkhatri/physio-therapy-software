@extends('layouts.app')

@section('title', 'Clinic & App Settings')

@section('content')
<div class="py-6 space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#1F2C1E] tracking-tight">Clinic &amp; Application Settings</h1>
            <p class="text-xs text-[#6B7869] mt-1">Configure clinic profile, billing defaults, staff accounts &amp; roles, services, packages, equipment, and exercise library.</p>
        </div>
    </div>

    <!-- Settings Tabs -->
    @php
        $tabs = [
            'clinic' => ['label' => 'Clinic & Defaults', 'count' => null],
            'staff' => ['label' => 'Staff & Roles', 'count' => $staff->count()],
            'services' => ['label' => 'Services', 'count' => $services->count()],
            'packages' => ['label' => 'Packages', 'count' => $packages->count()],
            'equipment' => ['label' => 'Equipment', 'count' => $equipmentList->count()],
            'exercises' => ['label' => 'Exercise Library', 'count' => $exercises->count()],
        ];
    @endphp

    <div class="bg-[#FDFCF9] p-2 rounded-2xl border border-[#E6DFD3] shadow-xs flex flex-wrap gap-1.5">
        @foreach($tabs as $key => $tab)
            <a href="{{ route('settings.index', ['tab' => $key]) }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-colors {{ $activeTab === $key ? 'bg-brand-600 text-white shadow-xs' : 'text-[#4A5749] hover:bg-ivory-200' }}">
                <span>{{ $tab['label'] }}</span>
                @if($tab['count'] !== null)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $activeTab === $key ? 'bg-white/20 text-white' : 'bg-ivory-200 text-[#3C4A3A]' }}">
                        {{ $tab['count'] }}
                    </span>
                @endif
            </a>
        @endforeach
    </div>

    <!-- Tab 1: Clinic & Billing Defaults -->
    @if($activeTab === 'clinic')
        <form action="{{ route('settings.clinic.update') }}" method="POST" enctype="multipart/form-data" class="bg-[#FDFCF9] rounded-2xl border border-[#E6DFD3] shadow-xs p-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-sm font-bold text-[#1F2C1E] pb-2 border-b border-[#E6DFD3] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                    1. Clinic Profile &amp; Branding
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                    <div class="sm:col-span-2 p-4 rounded-2xl bg-ivory-100 border border-[#E6DFD3] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            @include('layouts._logo', ['boxClass' => 'w-14 h-14 rounded-2xl', 'iconClass' => 'w-7 h-7'])
                            <div>
                                <div class="text-xs font-bold text-[#1F2C1E]">Brand Logo</div>
                                <p class="text-[11px] text-[#6B7869] mt-0.5">Shown in the sidebar, login page, and printable invoices (PNG, JPG, WebP up to 2 MB).</p>
                                @if($clinic->logoUrl())
                                    <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-rose-700 mt-1.5 cursor-pointer">
                                        <input type="checkbox" name="remove_logo" value="1" class="rounded text-rose-600 focus:ring-rose-500">
                                        Remove current logo &amp; revert to default icon
                                    </label>
                                @endif
                            </div>
                        </div>

                        <div class="shrink-0">
                            <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="block w-full text-xs text-[#4A5749] file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-600 file:text-white hover:file:bg-brand-700 cursor-pointer">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Clinic Name *</label>
                        <input type="text" name="clinic_name" required value="{{ old('clinic_name', $clinic->clinic_name) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Header Tagline *</label>
                        <input type="text" name="clinic_tagline" required value="{{ old('clinic_tagline', $clinic->clinic_tagline) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Clinic Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $clinic->phone) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Billing / Contact Email</label>
                        <input type="email" name="email" value="{{ old('email', $clinic->email) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Clinic Subtitle / Invoice Description</label>
                        <textarea name="clinic_description" rows="2" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">{{ old('clinic_description', $clinic->clinic_description) }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Clinic Address</label>
                        <textarea name="address" rows="2" placeholder="Street, Area, City, PIN" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">{{ old('address', $clinic->address) }}</textarea>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-bold text-[#1F2C1E] pb-2 border-b border-[#E6DFD3] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                    2. Billing, Appointment &amp; Invoice Defaults
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Currency Symbol *</label>
                        <input type="text" name="currency_symbol" required value="{{ old('currency_symbol', $clinic->currency_symbol) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Default Session Fee *</label>
                        <input type="number" step="0.01" min="0" name="default_session_fee" required value="{{ old('default_session_fee', $clinic->default_session_fee) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Default Home Travel Charge *</label>
                        <input type="number" step="0.01" min="0" name="default_home_visit_charge" required value="{{ old('default_home_visit_charge', $clinic->default_home_visit_charge) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Default Slot Duration (min) *</label>
                        <input type="number" min="10" max="240" name="default_slot_duration_minutes" required value="{{ old('default_slot_duration_minutes', $clinic->default_slot_duration_minutes) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Default Tax (%) *</label>
                        <input type="number" step="0.01" min="0" max="100" name="default_tax_percentage" required value="{{ old('default_tax_percentage', $clinic->default_tax_percentage) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Invoice Prefix *</label>
                        <input type="text" name="invoice_prefix" required value="{{ old('invoice_prefix', $clinic->invoice_prefix) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500 font-mono">
                    </div>

                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Invoice Footer Note</label>
                        <input type="text" name="invoice_footer_note" value="{{ old('invoice_footer_note', $clinic->invoice_footer_note) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-bold text-[#1F2C1E] pb-2 border-b border-[#E6DFD3] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                    3. Appearance, Theme &amp; Application Footer
                </h2>

                <div class="mt-4 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-[#3C4A3A] mb-2">Color Theme * <span class="font-normal text-[#6B7869]">(Select a palette and click Save Clinic Settings)</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" id="themeCardsGrid">
                            @php
                                $selectedTheme = old('theme', $clinic->theme ?? 'sage_ivory');
                            @endphp
                            @foreach($themes as $themeKey => $themeOption)
                                @php $isSelected = $selectedTheme === $themeKey; @endphp
                                <label data-theme-card="{{ $themeKey }}"
                                       class="relative flex flex-col justify-between p-3.5 rounded-2xl border cursor-pointer transition-all {{ $isSelected ? 'border-2 border-brand-600 bg-brand-50/70 ring-2 ring-brand-500/20' : 'border-[#E6DFD3] bg-ivory-100 hover:bg-white' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <input type="radio" name="theme" value="{{ $themeKey }}" {{ $isSelected ? 'checked' : '' }} onchange="updateThemeSelectionUI()" class="text-brand-600 focus:ring-brand-500 cursor-pointer">
                                            <span class="text-xs font-extrabold text-[#1F2C1E]">{{ $themeOption['name'] }}</span>
                                        </div>
                                        <div class="flex items-center gap-1 shrink-0">
                                            <span class="w-4 h-4 rounded-full border border-black/10" style="background-color: {{ $themeOption['brand'][600] }}"></span>
                                            <span class="w-4 h-4 rounded-full border border-black/10" style="background-color: {{ $themeOption['brand'][200] }}"></span>
                                            <span class="w-4 h-4 rounded-full border border-black/10" style="background-color: {{ $themeOption['ivory'][100] }}"></span>
                                        </div>
                                    </div>
                                    <div class="mt-2 flex items-end justify-between gap-2">
                                        <p class="text-[11px] text-[#6B7869] leading-snug">{{ $themeOption['description'] }}</p>
                                        <span data-theme-badge class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand-600 text-white {{ $isSelected ? '' : 'hidden' }}">
                                            Selected
                                        </span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <script>
                        function updateThemeSelectionUI() {
                            const cards = document.querySelectorAll('#themeCardsGrid [data-theme-card]');
                            cards.forEach((card) => {
                                const radio = card.querySelector('input[type="radio"]');
                                const badge = card.querySelector('[data-theme-badge]');
                                const checked = radio && radio.checked;

                                card.classList.toggle('border-2', checked);
                                card.classList.toggle('border-brand-600', checked);
                                card.classList.toggle('bg-brand-50/70', checked);
                                card.classList.toggle('ring-2', checked);
                                card.classList.toggle('ring-brand-500/20', checked);
                                card.classList.toggle('border-[#E6DFD3]', !checked);
                                card.classList.toggle('bg-ivory-100', !checked);
                                card.classList.toggle('hover:bg-white', !checked);

                                if (badge) {
                                    badge.classList.toggle('hidden', !checked);
                                }
                            });
                        }
                    </script>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Footer Left Text</label>
                            <input type="text" name="footer_left_text" value="{{ old('footer_left_text', $clinic->footer_left_text) }}" placeholder="e.g. {{ $clinic->clinic_name }} Management Software &bull; {{ $clinic->clinic_tagline }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                            <p class="text-[10px] text-[#6B7869] mt-1">Leave blank to auto-generate from Clinic Name &amp; Tagline.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Footer Right Text</label>
                            <input type="text" name="footer_right_text" value="{{ old('footer_right_text', $clinic->footer_right_text) }}" placeholder="Leave blank to show active theme name" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                            <p class="text-[10px] text-[#6B7869] mt-1">Leave blank to automatically display the selected theme palette.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-[#E6DFD3]">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-xs transition-colors">
                    Save Clinic Settings
                </button>
            </div>
        </form>
    @endif

    <!-- Tab 2: Staff & Roles -->
    @if($activeTab === 'staff')
        <div class="bg-[#FDFCF9] rounded-2xl border border-[#E6DFD3] shadow-xs overflow-hidden">
            <div class="p-4 border-b border-[#E6DFD3] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-[#1F2C1E]">Staff Accounts &amp; Role Permissions</h2>
                    <p class="text-[11px] text-[#6B7869]">Manage clinic directors, physiotherapists, front-desk receptionists, and account statuses.</p>
                </div>
                <a href="{{ route('settings.staff.create') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors self-start sm:self-auto">
                    + Add Staff Member
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-ivory-100 text-[#5C6B5A] font-bold uppercase border-b border-[#E6DFD3] text-[11px]">
                        <tr>
                            <th class="px-5 py-3">Name &amp; Contact</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Therapist Profile</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E6DFD3]">
                        @foreach($staff as $member)
                            <tr class="hover:bg-ivory-100/70 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-[#1F2C1E]">{{ $member->name }}</div>
                                    <div class="text-[11px] text-[#6B7869]">{{ $member->email }} @if($member->phone) &bull; {{ $member->phone }} @endif</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-brand-50 text-brand-800 border border-brand-200">
                                        {{ $member->role }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-[11px] text-[#4A5749]">
                                    @if($member->therapistProfile)
                                        <div class="font-semibold text-[#1F2C1E]">{{ $member->therapistProfile->specialization }}</div>
                                        <div>Clinic: {{ $clinic->currency_symbol }}{{ number_format($member->therapistProfile->consultation_fee, 0) }} &bull; Home: {{ $clinic->currency_symbol }}{{ number_format($member->therapistProfile->home_visit_fee, 0) }}</div>
                                    @else
                                        <span class="text-[#8A7D69]">&mdash;</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $member->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $member->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('settings.staff.edit', $member) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-ivory-200 hover:bg-ivory-300 text-[#3C4A3A] font-bold text-[11px]">
                                        Edit
                                    </a>
                                    @if(auth()->id() !== $member->id)
                                        <form action="{{ route('settings.staff.toggle', $member) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg border border-[#E6DFD3] hover:bg-ivory-200 text-[11px] font-bold {{ $member->status === 'active' ? 'text-rose-700' : 'text-brand-700' }}">
                                                {{ $member->status === 'active' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Tab 3: Services -->
    @if($activeTab === 'services')
        <div class="bg-[#FDFCF9] rounded-2xl border border-[#E6DFD3] shadow-xs overflow-hidden">
            <div class="p-4 border-b border-[#E6DFD3] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-[#1F2C1E]">Clinical Services &amp; Rates</h2>
                    <p class="text-[11px] text-[#6B7869]">Configure consultation types, clinic &amp; home-visit pricing, durations, and tax rates.</p>
                </div>
                <a href="{{ route('settings.services.create') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors self-start sm:self-auto">
                    + Add Service
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-ivory-100 text-[#5C6B5A] font-bold uppercase border-b border-[#E6DFD3] text-[11px]">
                        <tr>
                            <th class="px-5 py-3">Service &amp; Code</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Duration</th>
                            <th class="px-4 py-3">Base Rate / Home Add-On</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E6DFD3]">
                        @forelse($services as $service)
                            <tr class="hover:bg-ivory-100/70 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-[#1F2C1E]">{{ $service->name }}</div>
                                    <div class="text-[11px] font-mono text-brand-700">{{ $service->code }}</div>
                                </td>
                                <td class="px-4 py-3.5 capitalize text-[#4A5749]">{{ str_replace('_', ' ', $service->service_type) }}</td>
                                <td class="px-4 py-3.5 font-semibold">{{ $service->duration_minutes }} min</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-bold text-[#1F2C1E]">{{ $clinic->currency_symbol }}{{ number_format($service->base_rate, 2) }}</div>
                                    @if($service->home_visit_additional_fee > 0)
                                        <div class="text-[10px] text-amber-800">+{{ $clinic->currency_symbol }}{{ number_format($service->home_visit_additional_fee, 2) }} home fee</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $service->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $service->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('settings.services.edit', $service) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-ivory-200 hover:bg-ivory-300 text-[#3C4A3A] font-bold text-[11px]">
                                        Edit
                                    </a>
                                    <form action="{{ route('settings.services.toggle', $service) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-[#E6DFD3] hover:bg-ivory-200 text-[11px] font-bold {{ $service->is_active ? 'text-rose-700' : 'text-brand-700' }}">
                                            {{ $service->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">No services configured yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Tab 4: Packages -->
    @if($activeTab === 'packages')
        <div class="bg-[#FDFCF9] rounded-2xl border border-[#E6DFD3] shadow-xs overflow-hidden">
            <div class="p-4 border-b border-[#E6DFD3] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-[#1F2C1E]">Treatment Packages</h2>
                    <p class="text-[11px] text-[#6B7869]">Manage prepaid multi-session bundles sold at the billing desk.</p>
                </div>
                <a href="{{ route('settings.packages.create') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors self-start sm:self-auto">
                    + Add Package
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-ivory-100 text-[#5C6B5A] font-bold uppercase border-b border-[#E6DFD3] text-[11px]">
                        <tr>
                            <th class="px-5 py-3">Package Name</th>
                            <th class="px-4 py-3">Type &amp; Linked Service</th>
                            <th class="px-4 py-3">Sessions / Validity</th>
                            <th class="px-4 py-3">Price</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E6DFD3]">
                        @forelse($packages as $pkg)
                            <tr class="hover:bg-ivory-100/70 transition-colors">
                                <td class="px-5 py-3.5 font-bold text-[#1F2C1E]">{{ $pkg->name }}</td>
                                <td class="px-4 py-3.5 text-[11px]">
                                    <span class="capitalize font-semibold text-[#3C4A3A]">{{ str_replace('_', ' ', $pkg->package_type) }}</span>
                                    @if($pkg->service)
                                        <div class="text-[#6B7869]">{{ $pkg->service->name }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="font-bold">{{ $pkg->total_sessions }} sessions</span>
                                    <span class="text-[#6B7869]">/ {{ $pkg->validity_days }} days</span>
                                </td>
                                <td class="px-4 py-3.5 font-extrabold text-brand-800">{{ $clinic->currency_symbol }}{{ number_format($pkg->price, 2) }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $pkg->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $pkg->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('settings.packages.edit', $pkg) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-ivory-200 hover:bg-ivory-300 text-[#3C4A3A] font-bold text-[11px]">
                                        Edit
                                    </a>
                                    <form action="{{ route('settings.packages.toggle', $pkg) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-[#E6DFD3] hover:bg-ivory-200 text-[11px] font-bold {{ $pkg->is_active ? 'text-rose-700' : 'text-brand-700' }}">
                                            {{ $pkg->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">No packages configured yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Tab 5: Equipment -->
    @if($activeTab === 'equipment')
        <div class="bg-[#FDFCF9] rounded-2xl border border-[#E6DFD3] shadow-xs overflow-hidden">
            <div class="p-4 border-b border-[#E6DFD3] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-[#1F2C1E]">Physiotherapy Equipment &amp; Modalities</h2>
                    <p class="text-[11px] text-[#6B7869]">Track clinic modalities, portable home-visit units, service schedules, and operational status.</p>
                </div>
                <a href="{{ route('settings.equipment.create') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors self-start sm:self-auto">
                    + Add Equipment
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-ivory-100 text-[#5C6B5A] font-bold uppercase border-b border-[#E6DFD3] text-[11px]">
                        <tr>
                            <th class="px-5 py-3">Equipment &amp; Code</th>
                            <th class="px-4 py-3">Portability &amp; Location</th>
                            <th class="px-4 py-3">Next Service Due</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E6DFD3]">
                        @forelse($equipmentList as $eq)
                            <tr class="hover:bg-ivory-100/70 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-[#1F2C1E]">{{ $eq->name }}</div>
                                    <div class="text-[11px] font-mono text-brand-700">{{ $eq->equipment_code }} @if($eq->serial_number) &bull; SN: {{ $eq->serial_number }} @endif</div>
                                </td>
                                <td class="px-4 py-3.5 text-[11px]">
                                    <span class="font-semibold">{{ $eq->is_portable ? 'Portable Kit' : 'Stationary' }}</span>
                                    <div class="text-[#6B7869] capitalize">{{ str_replace('_', ' ', $eq->current_location) }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-[11px]">
                                    {{ $eq->next_service_due ? $eq->next_service_due->format('d M, Y') : 'Not scheduled' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $eq->status === 'operational' ? 'bg-emerald-100 text-emerald-800' : ($eq->status === 'under_maintenance' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                        {{ str_replace('_', ' ', $eq->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('settings.equipment.edit', $eq) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-ivory-200 hover:bg-ivory-300 text-[#3C4A3A] font-bold text-[11px]">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">No equipment recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Tab 6: Exercise Library Management -->
    @if($activeTab === 'exercises')
        <div class="bg-[#FDFCF9] rounded-2xl border border-[#E6DFD3] shadow-xs overflow-hidden">
            <div class="p-4 border-b border-[#E6DFD3] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-[#1F2C1E]">Exercise Library Management</h2>
                    <p class="text-[11px] text-[#6B7869]">Add, update, or toggle visibility of therapeutic exercises in the prescription library.</p>
                </div>
                <a href="{{ route('exercises.create', ['redirect_to' => 'settings']) }}" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors self-start sm:self-auto">
                    + Add Exercise
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-ivory-100 text-[#5C6B5A] font-bold uppercase border-b border-[#E6DFD3] text-[11px]">
                        <tr>
                            <th class="px-5 py-3">Exercise Name</th>
                            <th class="px-4 py-3">Body Region</th>
                            <th class="px-4 py-3">Category / Level</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E6DFD3]">
                        @forelse($exercises as $exercise)
                            <tr class="hover:bg-ivory-100/70 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-[#1F2C1E]">{{ $exercise->name }}</div>
                                    <div class="text-[11px] text-[#6B7869] line-clamp-1 max-w-md">{{ $exercise->instructions }}</div>
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-[#3C4A3A]">{{ $exercise->target_body_part }}</td>
                                <td class="px-4 py-3.5 capitalize text-[11px]">
                                    <span class="font-semibold">{{ $exercise->category }}</span>
                                    <span class="text-[#6B7869]">&bull; {{ $exercise->difficulty_level }}</span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $exercise->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $exercise->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('exercises.edit', ['exercise' => $exercise, 'redirect_to' => 'settings']) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-ivory-200 hover:bg-ivory-300 text-[#3C4A3A] font-bold text-[11px]">
                                        Edit
                                    </a>
                                    <form action="{{ route('exercises.toggle', $exercise) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="redirect_to" value="settings">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-[#E6DFD3] hover:bg-ivory-200 text-[11px] font-bold {{ $exercise->is_active ? 'text-rose-700' : 'text-brand-700' }}">
                                            {{ $exercise->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">No exercises in library yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
