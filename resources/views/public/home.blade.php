@extends('layouts.app')

@section('title', 'Beranda — Portal Resmi Akademi Kebidanan')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-teal-700 via-[#0D9488] to-emerald-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 text-teal-50 text-xs font-semibold tracking-wide uppercase">
                        Terakreditasi &amp; Berdedikasi
                    </span>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight">
                        Mencetak Bidan Profesional, Humanis, dan Peduli Masyarakat
                    </h1>
                    <p class="text-base sm:text-lg text-teal-50 leading-relaxed max-w-2xl">
                        Akademi Kebidanan menghadirkan pendidikan tinggi kebidanan yang unggul dalam keterampilan klinis, riset kesehatan ibu &amp; anak, serta pengabdian masyarakat yang berkelanjutan.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <a href="{{ route('programs.index') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-white text-[#0D9488] font-bold text-sm hover:bg-teal-50 transition shadow-sm">
                            Lihat Program Studi
                        </a>
                        <a href="{{ route('community-services.index') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-teal-900/30 border border-white/30 text-white font-bold text-sm hover:bg-teal-900/50 transition">
                            Kegiatan Pengabdian
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 hidden lg:block">
                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/15 rounded-xl p-4">
                                <p class="text-3xl font-extrabold">{{ $programs->count() }}+</p>
                                <p class="text-xs text-teal-100 mt-1">Program Studi</p>
                            </div>
                            <div class="bg-white/15 rounded-xl p-4">
                                <p class="text-3xl font-extrabold">{{ $facilities->count() }}+</p>
                                <p class="text-xs text-teal-100 mt-1">Fasilitas Kampus</p>
                            </div>
                            <div class="bg-white/15 rounded-xl p-4">
                                <p class="text-3xl font-extrabold">{{ $communityServices->count() }}+</p>
                                <p class="text-xs text-teal-100 mt-1">Pengabdian Aktif</p>
                            </div>
                            <div class="bg-white/15 rounded-xl p-4">
                                <p class="text-3xl font-extrabold">{{ $news->count() }}+</p>
                                <p class="text-xs text-teal-100 mt-1">Berita Terbaru</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Direktur --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-4 flex justify-center">
                <div class="w-44 h-44 sm:w-52 sm:h-52 rounded-2xl bg-teal-50 border border-teal-100 flex items-center justify-center text-[#0D9488]">
                    <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
            <div class="md:col-span-8 space-y-4">
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0D9488]">Sambutan Direktur</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0F172A]">Selamat Datang di Portal Resmi Akademi Kebidanan</h2>
                <blockquote class="text-slate-600 leading-relaxed italic border-l-4 border-[#0D9488] pl-4">
                    &ldquo;Kami berkomitmen mendidik generasi bidan yang tidak hanya unggul dalam kompetensi akademik dan klinis, tetapi juga memiliki empati serta jiwa pengabdian tinggi untuk meningkatkan derajat kesehatan ibu dan anak di Indonesia.&rdquo;
                </blockquote>
                <div>
                    <p class="font-bold text-[#0F172A]">Bd. Hj. Siti Aminah, S.ST., M.Kes</p>
                    <p class="text-sm text-slate-500">Direktur Akademi Kebidanan</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14 sm:pb-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-[#0D9488] flex items-center justify-center font-bold mb-4">V</div>
                <h3 class="text-xl font-bold text-[#0F172A] mb-3">Visi Institusi</h3>
                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    Menjadi perguruan tinggi kebidanan unggulan yang menghasilkan tenaga bidan profesional, beretika, berdaya saing nasional, dan berkomitmen dalam pelayanan kesehatan ibu dan anak.
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-[#0D9488] flex items-center justify-center font-bold mb-4">M</div>
                <h3 class="text-xl font-bold text-[#0F172A] mb-3">Misi Institusi</h3>
                <ul class="space-y-2 text-slate-600 text-sm sm:text-base list-disc list-inside">
                    <li>Menyelenggarakan pendidikan kebidanan berbasis bukti (evidence-based practice).</li>
                    <li>Melaksanakan penelitian terapan di bidang kesehatan ibu dan anak.</li>
                    <li>Mengembangkan kegiatan pengabdian masyarakat yang berdampak nyata.</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="bg-white border-y border-slate-200 py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Akademik</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">Program Studi Unggulan</h2>
                </div>
                <a href="{{ route('programs.index') }}" class="text-sm font-semibold text-[#0D9488] hover:text-teal-700">Lihat Semua &rarr;</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse ($programs as $program)
                    <div class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-6 hover:border-[#0D9488] transition">
                        <span class="inline-flex px-2.5 py-1 rounded-lg bg-teal-100 text-teal-800 text-xs font-semibold mb-3">{{ $program->degree }}</span>
                        <h3 class="text-lg font-bold text-[#0F172A]">{{ $program->name }}</h3>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $program->description }}</p>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm">Belum ada data program studi.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Sarana &amp; Prasarana</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">Fasilitas Kampus</h2>
            </div>
            <a href="{{ route('facilities.index') }}" class="text-sm font-semibold text-[#0D9488] hover:text-teal-700">Lihat Semua &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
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
                        <h3 class="font-bold text-[#0F172A]">{{ $facility->name }}</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ Str::limit($facility->description, 100) }}</p>
                    </div>
                </div>
            @empty
                <p class="text-slate-500 text-sm">Belum ada data fasilitas.</p>
            @endforelse
        </div>
    </section>

    {{-- Kegiatan Pengabdian Masyarakat Terbaru --}}
    <section class="bg-white border-y border-slate-200 py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Modul Khusus</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">Kegiatan Pengabdian Masyarakat</h2>
                </div>
                <a href="{{ route('community-services.index') }}" class="text-sm font-semibold text-[#0D9488] hover:text-teal-700">Lihat Semua Kegiatan &rarr;</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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
                    <article class="bg-[#F8FAFC] rounded-2xl border border-slate-200 overflow-hidden flex flex-col hover:shadow-md transition">
                        <img src="{{ $serviceImage }}" alt="{{ $service->title }}" class="h-48 w-full object-cover">
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-teal-600 text-white text-xs font-semibold">{{ $service->category }}</span>
                                <span class="text-xs text-slate-500">{{ $service->activity_date?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="font-bold text-[#0F172A] text-base leading-snug mb-2">
                                <a href="{{ route('community-services.show', $service) }}" class="hover:text-[#0D9488] transition">{{ $service->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 mb-3">{{ $service->location }}</p>
                            <p class="text-sm text-slate-600 leading-relaxed flex-1">{{ Str::limit($service->summary ?? $service->content, 110) }}</p>
                            <a href="{{ route('community-services.show', $service) }}" class="mt-4 inline-flex items-center text-sm font-semibold text-[#0D9488] hover:text-teal-700">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="text-slate-500 text-sm">Belum ada kegiatan pengabdian masyarakat.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7">
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Informasi</span>
                        <h2 class="text-2xl font-bold text-[#0F172A] mt-1">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="text-sm font-semibold text-[#0D9488] hover:text-teal-700">Semua &rarr;</a>
                </div>
                <div class="space-y-4">
                    @forelse ($news as $item)
                        <article class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-[#0D9488] transition">
                            <p class="text-xs text-slate-500 mb-1">{{ $item->published_at?->translatedFormat('d M Y') }}</p>
                            <h3 class="font-bold text-[#0F172A] text-base">
                                <a href="{{ route('news.show', $item) }}" class="hover:text-[#0D9488] transition">{{ $item->title }}</a>
                            </h3>
                            <p class="text-sm text-slate-600 mt-1.5">{{ Str::limit($item->excerpt ?? $item->content, 120) }}</p>
                        </article>
                    @empty
                        <p class="text-slate-500 text-sm">Belum ada berita.</p>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Akademik</span>
                        <h2 class="text-2xl font-bold text-[#0F172A] mt-1">Pengumuman</h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-[#0D9488] hover:text-teal-700">Semua &rarr;</a>
                </div>
                <div class="space-y-4">
                    @forelse ($announcements as $announcement)
                        <article class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-[#0D9488] transition">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="px-2 py-0.5 rounded bg-teal-50 text-[#0D9488] text-[11px] font-semibold">Aktif</span>
                                @if ($announcement->event_date)
                                    <span class="text-xs text-slate-500">{{ $announcement->event_date->translatedFormat('d M Y') }}</span>
                                @endif
                            </div>
                            <h3 class="font-bold text-[#0F172A] text-sm">
                                <a href="{{ route('announcements.show', $announcement) }}" class="hover:text-[#0D9488] transition">{{ $announcement->title }}</a>
                            </h3>
                        </article>
                    @empty
                        <p class="text-slate-500 text-sm">Belum ada pengumuman aktif.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
