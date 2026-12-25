@extends('layouts.app')

@section('title', 'Berita Kampus — Akademi Kebidanan')

@section('content')
    <section class="bg-gradient-to-r from-teal-700 to-[#0D9488] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl sm:text-4xl font-extrabold">Berita Kampus</h1>
            <p class="text-teal-50 mt-2 text-sm sm:text-base">Kabar terbaru seputar kegiatan akademik dan kemahasiswaan Akademi Kebidanan.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <form method="GET" action="{{ route('news.index') }}" class="mb-8 flex gap-3 max-w-lg">
            <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari berita..." class="flex-1 rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
            <button type="submit" class="px-5 py-2 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition">Cari</button>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($news as $item)
                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col">
                    <p class="text-xs text-slate-500 mb-2">{{ $item->published_at?->translatedFormat('d M Y') }}</p>
                    <h2 class="font-bold text-[#0F172A] text-base leading-snug mb-2">
                        <a href="{{ route('news.show', $item) }}" class="hover:text-[#0D9488] transition">{{ $item->title }}</a>
                    </h2>
                    <p class="text-sm text-slate-600 flex-1">{{ Str::limit($item->excerpt ?? $item->content, 120) }}</p>
                    <a href="{{ route('news.show', $item) }}" class="mt-4 text-sm font-semibold text-[#0D9488] hover:text-teal-700">Baca Selengkapnya &rarr;</a>
                </article>
            @empty
                <p class="text-slate-500 col-span-full">Tidak ada berita ditemukan.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $news->links() }}</div>
    </section>
@endsection
