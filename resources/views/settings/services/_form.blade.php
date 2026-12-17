@php
    $isEdit = isset($service);
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Service Name *</label>
        <input type="text" name="name" required value="{{ old('name', $service->name ?? '') }}" placeholder="e.g. In-Clinic Physiotherapy Session" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Service Code *</label>
        <input type="text" name="code" required value="{{ old('code', $service->code ?? '') }}" placeholder="e.g. SRV-CLIN-PHY" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500 font-mono">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Service Type *</label>
        <select name="service_type" required class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            @foreach($serviceTypes as $value => $label)
                <option value="{{ $value }}" {{ old('service_type', $service->service_type ?? 'clinic_session') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Duration (Minutes) *</label>
        <input type="number" min="5" max="360" name="duration_minutes" required value="{{ old('duration_minutes', $service->duration_minutes ?? $clinic->default_slot_duration_minutes) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Base Rate ({{ $clinic->currency_symbol }}) *</label>
        <input type="number" step="0.01" min="0" name="base_rate" required value="{{ old('base_rate', $service->base_rate ?? $clinic->default_session_fee) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Home Add-On Fee ({{ $clinic->currency_symbol }}) *</label>
            <input type="number" step="0.01" min="0" name="home_visit_additional_fee" required value="{{ old('home_visit_additional_fee', $service->home_visit_additional_fee ?? 0) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
        </div>

        <div>
            <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Tax (%) *</label>
            <input type="number" step="0.01" min="0" max="100" name="tax_percentage" required value="{{ old('tax_percentage', $service->tax_percentage ?? $clinic->default_tax_percentage) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
        </div>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Description</label>
        <textarea name="description" rows="2" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">{{ old('description', $service->description ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label class="inline-flex items-center gap-2 text-xs font-bold text-[#3C4A3A] cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }} class="rounded text-brand-600 focus:ring-brand-500">
            Active (available in Appointment &amp; Billing selectors)
        </label>
    </div>
</div>
