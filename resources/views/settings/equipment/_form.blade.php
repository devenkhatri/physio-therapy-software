<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Equipment Name *</label>
        <input type="text" name="name" required value="{{ old('name', $equipment->name ?? '') }}" placeholder="e.g. Portable 4-Channel IFT & TENS Unit" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Equipment Code *</label>
        <input type="text" name="equipment_code" required value="{{ old('equipment_code', $equipment->equipment_code ?? '') }}" placeholder="e.g. EQ-PORT-IFT-02" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500 font-mono">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Current Location *</label>
        <select name="current_location" required class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            @foreach($locations as $value => $label)
                <option value="{{ $value }}" {{ old('current_location', $equipment->current_location ?? 'clinic') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Operational Status *</label>
        <select name="status" required class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            @foreach($statuses as $value => $label)
                <option value="{{ $value }}" {{ old('status', $equipment->status ?? 'operational') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Serial Number</label>
        <input type="text" name="serial_number" value="{{ old('serial_number', $equipment->serial_number ?? '') }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500 font-mono">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Purchase Date</label>
        <input type="date" name="purchase_date" value="{{ old('purchase_date', isset($equipment) && $equipment->purchase_date ? $equipment->purchase_date->format('Y-m-d') : '') }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Last Serviced Date</label>
        <input type="date" name="last_serviced_date" value="{{ old('last_serviced_date', isset($equipment) && $equipment->last_serviced_date ? $equipment->last_serviced_date->format('Y-m-d') : '') }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Next Service Due</label>
        <input type="date" name="next_service_due" value="{{ old('next_service_due', isset($equipment) && $equipment->next_service_due ? $equipment->next_service_due->format('Y-m-d') : '') }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div class="sm:col-span-2">
        <label class="inline-flex items-center gap-2 text-xs font-bold text-[#3C4A3A] cursor-pointer">
            <input type="hidden" name="is_portable" value="0">
            <input type="checkbox" name="is_portable" value="1" {{ old('is_portable', $equipment->is_portable ?? false) ? 'checked' : '' }} class="rounded text-brand-600 focus:ring-brand-500">
            Portable unit (can be carried for domiciliary home visits)
        </label>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Notes</label>
        <textarea name="notes" rows="2" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">{{ old('notes', $equipment->notes ?? '') }}</textarea>
    </div>
</div>
