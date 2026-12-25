@extends('layouts.app')

@section('title', 'Pengumuman — Akademi Kebidanan')

@section('content')
    <section class="bg-gradient-to-r from-teal-700 to-[#0D9488] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl sm:text-4xl font-extrabold">Pengumuman</h1>
            <p class="text-teal-50 mt-2 text-sm sm:text-base">Informasi akademik dan kemahasiswaan resmi terbaru.</p>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-4">
        @forelse ($announcements as $announcement)
            <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 hover:border-[#0D9488] transition">
                <div class="flex items-center gap-3 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-teal-100 text-teal-800 text-xs font-semibold">Aktif</span>
                    @if ($announcement->event_date)
                        <span class="text-xs text-slate-500">{{ $announcement->event_date->translatedFormat('d F Y') }}</span>
                    @endif
                </div>
                <h2 class="text-lg font-bold text-[#0F172A]">
                    <a href="{{ route('announcements.show', $announcement) }}" class="hover:text-[#0D9488] transition">{{ $announcement->title }}</a>
                </h2>
                <p class="text-sm text-slate-600 mt-2">{{ Str::limit($announcement->content, 160) }}</p>
            </article>
        @empty
            <p class="text-slate-500">Belum ada pengumuman aktif.</p>
        @endforelse

        <div class="pt-4">{{ $announcements->links() }}</div>
    </section>
@endsection
