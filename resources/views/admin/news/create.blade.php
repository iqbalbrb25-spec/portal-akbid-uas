@extends('layouts.admin')

@section('title', 'Tambah Berita')
@section('header', 'Tambah Berita')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div>
                <label for="title" class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Berita</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
            </div>
            <div>
                <label for="excerpt" class="block text-sm font-semibold text-slate-700 mb-1.5">Ringkasan (Excerpt)</label>
                <textarea id="excerpt" name="excerpt" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">{{ old('excerpt') }}</textarea>
            </div>
            <div>
                <label for="content" class="block text-sm font-semibold text-slate-700 mb-1.5">Isi Berita</label>
                <textarea id="content" name="content" rows="6" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">{{ old('content') }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="published_at" class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Terbit</label>
                    <input id="published_at" type="date" name="published_at" value="{{ old('published_at', now()->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
                </div>
                <div>
                    <label for="image" class="block text-sm font-semibold text-slate-700 mb-1.5">Gambar (opsional)</label>
                    <input id="image" type="file" name="image" accept="image/*" class="w-full text-sm text-slate-600">
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition">Simpan</button>
                <a href="{{ route('admin.news.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">Batal</a>
            </div>
        </form>
    </div>
@endsection
