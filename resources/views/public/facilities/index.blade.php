@extends('layouts.app')

@section('title', 'Fasilitas Kampus — Akademi Kebidanan')

@section('content')
    <section class="bg-gradient-to-r from-teal-700 to-[#0D9488] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl sm:text-4xl font-extrabold">Fasilitas Kampus</h1>
            <p class="text-teal-50 mt-2 text-sm sm:text-base">Sarana dan prasarana penunjang pembelajaran teori maupun praktik klinik kebidanan.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($facilities as $facility)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    @if ($facility->image_path)
                        <img src="{{ Storage::url($facility->image_path) }}" alt="{{ $facility->name }}" class="w-full h-44 object-cover">
                    @else
                        <div class="w-full h-44 bg-teal-50 flex items-center justify-center text-[#0D9488] font-semibold text-sm">
                            {{ $facility->name }}
                        </div>
                    @endif
                    <div class="p-5">
                        <h2 class="text-lg font-bold text-[#0F172A]">{{ $facility->name }}</h2>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $facility->description }}</p>
                    </div>
                </div>
            @empty
                <p class="text-slate-500">Belum ada data fasilitas.</p>
            @endforelse
        </div>
    </section>
@endsection
