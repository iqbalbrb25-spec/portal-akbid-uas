@extends('layouts.admin')

@section('title', 'Edit Pengumuman')
@section('header', 'Edit Pengumuman')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="title" class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Pengumuman</label>
                <input id="title" type="text" name="title" value="{{ old('title', $announcement->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
            </div>
            <div>
                <label for="content" class="block text-sm font-semibold text-slate-700 mb-1.5">Isi Pengumuman</label>
                <textarea id="content" name="content" rows="5" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">{{ old('content', $announcement->content) }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div>
                    <label for="event_date" class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Kegiatan (opsional)</label>
                    <input id="event_date" type="date" name="event_date" value="{{ old('event_date', $announcement->event_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-700 pt-6 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $announcement->is_active)) class="rounded border-slate-300 text-[#0D9488] focus:ring-[#0D9488]">
                    <span>Tampilkan (Aktif)</span>
                </label>
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition">Perbarui</button>
                <a href="{{ route('admin.announcements.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">Batal</a>
            </div>
        </form>
    </div>
@endsection
