@php
    $isEdit = isset($staff);
    $profile = $isEdit ? $staff->therapistProfile : null;
    $selectedRole = old('role', $staff->role ?? 'therapist');
@endphp

<div class="space-y-6">
    <div>
        <h2 class="text-sm font-bold text-[#1F2C1E] pb-2 border-b border-[#E6DFD3]">1. Account &amp; Role Details</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
            <div>
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Full Name *</label>
                <input type="text" name="name" required value="{{ old('name', $staff->name ?? '') }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Email Address *</label>
                <input type="email" name="email" required value="{{ old('email', $staff->email ?? '') }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $staff->phone ?? '') }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Role *</label>
                    <select name="role" id="staffRoleSelect" required onchange="toggleTherapistFields(this.value)" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                        @foreach($roles as $value => $label)
                            <option value="{{ $value }}" {{ $selectedRole === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Status *</label>
                    <select name="status" required class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                        <option value="active" {{ old('status', $staff->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $staff->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Password {{ $isEdit ? '(Leave blank to keep current)' : '*' }}</label>
                <input type="password" name="password" {{ $isEdit ? '' : 'required' }} class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Confirm Password {{ $isEdit ? '' : '*' }}</label>
                <input type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }} class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            </div>
        </div>
    </div>

    <div id="therapistProfileSection" class="{{ $selectedRole === 'therapist' ? '' : 'hidden' }}">
        <h2 class="text-sm font-bold text-[#1F2C1E] pb-2 border-b border-[#E6DFD3]">2. Physiotherapist Clinical Profile</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
            <div>
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Specialization *</label>
                <input type="text" name="specialization" id="therapistSpecialization" value="{{ old('specialization', $profile->specialization ?? 'General Physiotherapy') }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Qualification</label>
                <input type="text" name="qualification" value="{{ old('qualification', $profile->qualification ?? '') }}" placeholder="e.g. MPT (Orthopedics), BPT" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">License Number</label>
                <input type="text" name="license_number" value="{{ old('license_number', $profile->license_number ?? '') }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Experience (Years)</label>
                <input type="number" min="0" max="80" name="experience_years" value="{{ old('experience_years', $profile->experience_years ?? 0) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Slot Duration (min)</label>
                <input type="number" min="10" max="240" name="slot_duration_minutes" value="{{ old('slot_duration_minutes', $profile->slot_duration_minutes ?? $defaultSlotDuration) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Clinic Fee</label>
                    <input type="number" step="0.01" min="0" name="consultation_fee" value="{{ old('consultation_fee', $profile->consultation_fee ?? $defaultSessionFee) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Home Visit Fee</label>
                    <input type="number" step="0.01" min="0" name="home_visit_fee" value="{{ old('home_visit_fee', $profile->home_visit_fee ?? ($defaultSessionFee + 250)) }}" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            <div class="sm:col-span-2">
                <label class="inline-flex items-center gap-2 text-xs font-bold text-[#3C4A3A] cursor-pointer">
                    <input type="hidden" name="is_available_for_home_visits" value="0">
                    <input type="checkbox" name="is_available_for_home_visits" value="1" {{ old('is_available_for_home_visits', $profile->is_available_for_home_visits ?? true) ? 'checked' : '' }} class="rounded text-brand-600 focus:ring-brand-500">
                    Available for Domiciliary Home Visits
                </label>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Clinical Bio</label>
                <textarea name="bio" rows="2" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">{{ old('bio', $profile->bio ?? '') }}</textarea>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleTherapistFields(role) {
        const section = document.getElementById('therapistProfileSection');
        const specInput = document.getElementById('therapistSpecialization');
        if (role === 'therapist') {
            section.classList.remove('hidden');
            specInput.required = true;
        } else {
            section.classList.add('hidden');
            specInput.required = false;
        }
    }
    toggleTherapistFields(document.getElementById('staffRoleSelect').value);
</script>
