@extends('layouts.app')

@section('title', 'Daftar Kegiatan Pengabdian Masyarakat — Akademi Kebidanan')

@section('content')
    <section class="bg-gradient-to-r from-teal-700 to-[#0D9488] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="inline-block text-xs font-semibold uppercase tracking-wider text-teal-100 mb-2">Modul Khusus</span>
            <h1 class="text-2xl sm:text-4xl font-extrabold">Kegiatan Pengabdian Masyarakat</h1>
            <p class="text-teal-50 mt-2 max-w-2xl text-sm sm:text-base">
                Dokumentasi program penyuluhan kesehatan ibu &amp; anak, posyandu, dan bakti sosial yang dilaksanakan oleh sivitas akademika.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{-- Filter Bar --}}
        <form method="GET" action="{{ route('community-services.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm mb-8 grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label for="category" class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori</label>
                <select id="category" name="category" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="year" class="block text-xs font-semibold text-slate-600 mb-1.5">Tahun</label>
                <select id="year" name="year" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
                    <option value="">Semua Tahun</option>
                    @foreach ($years as $year)
                        <option value="{{ $year }}" @selected((string) request('year') === (string) $year)>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition">
                    Terapkan Filter
                </button>
                @if (request()->filled('category') || request()->filled('year'))
                    <a href="{{ route('community-services.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Grid Kartu Kegiatan --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($communityServices as $service)
                @php
                    $serviceFallback = match (strtolower($service->category)) {
                        'penyuluhan' => 'images/penyuluhan.jpg',
                        'posyandu' => 'images/posyandu.jpg',
                        'bakti sosial' => 'images/bakti-sosial.jpg',
                        default => 'images/penyuluhan.jpg',
                    };
                    $serviceImage = $service->image_path ? Storage::url($service->image_path) : asset($serviceFallback);
                @endphp
                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition">
                    <img src="{{ $serviceImage }}" alt="{{ $service->title }}" class="h-48 w-full object-cover">
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex px-2.5 py-1 rounded-full bg-teal-600 text-white text-xs font-semibold">{{ $service->category }}</span>
                            <span class="text-xs text-slate-500">{{ $service->activity_date?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h2 class="font-bold text-[#0F172A] text-base leading-snug mb-2">
                            <a href="{{ route('community-services.show', $service) }}" class="hover:text-[#0D9488] transition">{{ $service->title }}</a>
                        </h2>
                        <div class="text-xs text-slate-500 space-y-1 mb-3">
                            <p><strong class="text-slate-700">Lokasi:</strong> {{ $service->location }}</p>
                            <p><strong class="text-slate-700">Penanggung Jawab:</strong> {{ $service->lead_name }}</p>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1">{{ Str::limit($service->summary ?? $service->content, 120) }}</p>
                        <a href="{{ route('community-services.show', $service) }}" class="mt-4 inline-flex items-center text-sm font-semibold text-[#0D9488] hover:text-teal-700">
                            Lihat Detail Kegiatan &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                    Tidak ada kegiatan pengabdian masyarakat yang sesuai dengan filter.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $communityServices->links() }}
        </div>
    </section>
@endsection
