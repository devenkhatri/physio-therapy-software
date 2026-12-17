@php
    $isEdit = isset($exercise);
    $redirectTo = request('redirect_to', old('redirect_to'));
@endphp

@if($redirectTo)
    <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Exercise Name *</label>
        <input type="text" name="name" required value="{{ old('name', $exercise->name ?? '') }}" placeholder="e.g. Scapular Wall Angels" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Target Body Region *</label>
        <input type="text" name="target_body_part" list="bodyRegionSuggestions" required value="{{ old('target_body_part', $exercise->target_body_part ?? '') }}" placeholder="e.g. Cervical (Neck), Knee, Lumbar & Glutes" class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
        <datalist id="bodyRegionSuggestions">
            <option value="Cervical (Neck)">
            <option value="Lumbar & Glutes">
            <option value="Knee">
            <option value="Shoulder & Upper Back">
            <option value="Ankle & Foot">
            <option value="Hip & Core">
            <option value="Wrist & Elbow">
        </datalist>
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Category *</label>
            <select name="category" required class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                @foreach($categories as $value => $label)
                    <option value="{{ $value }}" {{ old('category', $exercise->category ?? 'strengthening') === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Difficulty *</label>
            <select name="difficulty_level" required class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
                @foreach($difficultyLevels as $value => $label)
                    <option value="{{ $value }}" {{ old('difficulty_level', $exercise->difficulty_level ?? 'beginner') === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Patient Instructions *</label>
        <textarea name="instructions" rows="3" required placeholder="Clear step-by-step instructions for performing the exercise..." class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">{{ old('instructions', $exercise->instructions ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Clinical Precautions / Red Flags</label>
        <textarea name="precautions" rows="2" placeholder="Optional safety notes, pain limits, or contraindications..." class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">{{ old('precautions', $exercise->precautions ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Reference Image URL</label>
        <input type="url" name="image_url" value="{{ old('image_url', $exercise->image_url ?? '') }}" placeholder="https://..." class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label class="block text-xs font-bold text-[#3C4A3A] mb-1">Instructional Video URL</label>
        <input type="url" name="video_url" value="{{ old('video_url', $exercise->video_url ?? '') }}" placeholder="https://..." class="w-full text-xs rounded-xl border border-[#E6DFD3] px-3 py-2.5 bg-ivory-100 focus:bg-white focus:ring-2 focus:ring-brand-500">
    </div>

    <div class="sm:col-span-2 pt-1">
        <label class="inline-flex items-center gap-2 text-xs font-bold text-[#3C4A3A] cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $exercise->is_active ?? true) ? 'checked' : '' }} class="rounded text-brand-600 focus:ring-brand-500">
            Active in Exercise Library (available for patient prescription)
        </label>
    </div>
</div>
