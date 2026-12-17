<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Package Name *</label>
        <input type="text" name="name" required value="{{ old('name', $package->name ?? '') }}" placeholder="e.g. 10-Session Orthopedic Rehabilitation Package" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Package Type *</label>
        <select name="package_type" required class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            @foreach($packageTypes as $value => $label)
                <option value="{{ $value }}" {{ old('package_type', $package->package_type ?? 'clinic') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Linked Service (Optional)</label>
        <select name="service_id" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            <option value="">-- Any / General --</option>
            @foreach($services as $svc)
                <option value="{{ $svc->id }}" {{ old('service_id', $package->service_id ?? '') == $svc->id ? 'selected' : '' }}>{{ $svc->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Total Sessions *</label>
        <input type="number" min="1" max="500" name="total_sessions" required value="{{ old('total_sessions', $package->total_sessions ?? 10) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Package Price ({{ $clinicSettings->currency_symbol }}) *</label>
            <input type="number" step="0.01" min="0" name="price" required value="{{ old('price', $package->price ?? 5000) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
        </div>

        <div>
            <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Validity (Days) *</label>
            <input type="number" min="1" max="3650" name="validity_days" required value="{{ old('validity_days', $package->validity_days ?? 60) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
        </div>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Description</label>
        <textarea name="description" rows="2" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">{{ old('description', $package->description ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label class="inline-flex items-center gap-2 text-xs font-bold text-[#3C4A3A] cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $package->is_active ?? true) ? 'checked' : '' }} class="rounded text-brand-600 focus:ring-brand-500">
            Active (available for purchase at Billing Desk)
        </label>
    </div>
</div>
