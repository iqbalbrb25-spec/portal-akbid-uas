@extends('layouts.app')

@section('title', $announcement->title . ' — Pengumuman')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <a href="{{ route('announcements.index') }}" class="inline-flex items-center text-sm font-semibold text-[#0D9488] hover:text-teal-700 mb-6">&larr; Kembali ke Pengumuman</a>
        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-10 space-y-5">
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full bg-teal-100 text-teal-800 text-xs font-semibold">Pengumuman Aktif</span>
                @if ($announcement->event_date)
                    <span class="text-sm text-slate-500">{{ $announcement->event_date->translatedFormat('d F Y') }}</span>
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A]">{{ $announcement->title }}</h1>
            <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $announcement->content }}</div>
        </article>
    </div>
@endsection
