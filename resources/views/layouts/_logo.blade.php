@php
    $logoUrl = $clinicSettings->logoUrl();
    $boxClass = $boxClass ?? 'w-9 h-9 rounded-xl';
    $iconClass = $iconClass ?? 'w-5 h-5';
@endphp

@if($logoUrl)
    <div class="{{ $boxClass }} overflow-hidden bg-white border border-[#E6DFD3] flex items-center justify-center shrink-0 shadow-xs">
        <img src="{{ $logoUrl }}" alt="{{ $clinicSettings->clinic_name }} Logo" class="w-full h-full object-contain p-0.5">
    </div>
@else
    <div class="{{ $boxClass }} bg-gradient-to-tr from-brand-700 to-brand-500 flex items-center justify-center text-white shadow-md shadow-brand-700/20 shrink-0">
        <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
    </div>
@endif
