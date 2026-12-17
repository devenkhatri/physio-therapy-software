@extends('layouts.app')

@section('title', 'Edit Service')

@section('content')
<div class="py-6 max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#1F2C1E] tracking-tight">Edit Service</h1>
            <p class="text-xs text-[#6B7869] mt-1">Update pricing, duration, or availability for {{ $service->name }}.</p>
        </div>
        <a href="{{ route('settings.index', ['tab' => 'services']) }}" class="text-xs font-bold text-[#5C6B5A] hover:text-brand-800">&larr; Back to Services</a>
    </div>

    <form action="{{ route('settings.services.update', $service) }}" method="POST" class="bg-[#FDFCF9] rounded-2xl border border-[#E6DFD3] shadow-xs p-6 space-y-6">
        @csrf
        @method('PUT')
        @include('settings.services._form', ['service' => $service])

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#E6DFD3]">
            <a href="{{ route('settings.index', ['tab' => 'services']) }}" class="px-5 py-2.5 rounded-xl border border-[#E6DFD3] text-xs font-bold text-[#4A5749] hover:bg-ivory-200">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-xs">Update Service</button>
        </div>
    </form>
</div>
@endsection
