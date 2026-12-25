@extends('layouts.app')

@section('title', $news->title . ' — Berita Kampus')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <a href="{{ route('news.index') }}" class="inline-flex items-center text-sm font-semibold text-[#0D9488] hover:text-teal-700 mb-6">&larr; Kembali ke Berita</a>
        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @if ($news->image_path)
                <img src="{{ Storage::url($news->image_path) }}" alt="{{ $news->title }}" class="w-full h-64 sm:h-96 object-cover">
            @endif
            <div class="p-6 sm:p-10 space-y-5">
                <p class="text-sm text-slate-500">{{ $news->published_at?->translatedFormat('d F Y') }}</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] leading-tight">{{ $news->title }}</h1>
                @if ($news->excerpt)
                    <p class="text-slate-600 font-medium border-l-4 border-[#0D9488] pl-4">{{ $news->excerpt }}</p>
                @endif
                <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $news->content }}</div>
            </div>
        </article>
    </div>
@endsection
