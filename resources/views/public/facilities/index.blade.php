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
                @php
                    $facilityFallback = match (true) {
                        str_contains(strtolower($facility->name), 'laboratorium') => 'images/lab-kebidanan.jpg',
                        str_contains(strtolower($facility->name), 'perpustakaan') => 'images/perpustakaan.jpg',
                        str_contains(strtolower($facility->name), 'kelas') => 'images/ruang-kelas.jpg',
                        str_contains(strtolower($facility->name), 'asrama') => 'images/asrama.jpg',
                        default => 'images/lab-kebidanan.jpg',
                    };
                    $facilityImage = $facility->image_path ? Storage::url($facility->image_path) : asset($facilityFallback);
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <img src="{{ $facilityImage }}" alt="{{ $facility->name }}" class="h-48 w-full object-cover">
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
