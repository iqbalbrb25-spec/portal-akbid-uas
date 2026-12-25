@extends('layouts.admin')

@section('title', 'Edit Kegiatan Pengabdian')
@section('header', 'Edit Kegiatan Pengabdian Masyarakat')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.community-services.update', $communityService) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="title" class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Kegiatan</label>
                <input id="title" type="text" name="title" value="{{ old('title', $communityService->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori</label>
                    <select id="category" name="category" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
                        @foreach (['Penyuluhan', 'Posyandu', 'Bakti Sosial'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $communityService->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="activity_date" class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Pelaksanaan</label>
                    <input id="activity_date" type="date" name="activity_date" value="{{ old('activity_date', $communityService->activity_date?->format('Y-m-d')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="location" class="block text-sm font-semibold text-slate-700 mb-1.5">Lokasi</label>
                    <input id="location" type="text" name="location" value="{{ old('location', $communityService->location) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
                </div>
                <div>
                    <label for="lead_name" class="block text-sm font-semibold text-slate-700 mb-1.5">Penanggung Jawab</label>
                    <input id="lead_name" type="text" name="lead_name" value="{{ old('lead_name', $communityService->lead_name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
                </div>
            </div>
            <div>
                <label for="summary" class="block text-sm font-semibold text-slate-700 mb-1.5">Ringkasan Singkat</label>
                <textarea id="summary" name="summary" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">{{ old('summary', $communityService->summary) }}</textarea>
            </div>
            <div>
                <label for="content" class="block text-sm font-semibold text-slate-700 mb-1.5">Isi Laporan Kegiatan</label>
                <textarea id="content" name="content" rows="5" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">{{ old('content', $communityService->content) }}</textarea>
            </div>
            <div>
                <label for="image" class="block text-sm font-semibold text-slate-700 mb-1.5">Ganti Foto Dokumentasi (opsional)</label>
                <input id="image" type="file" name="image" accept="image/*" class="w-full text-sm text-slate-600">
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition">Perbarui</button>
                <a href="{{ route('admin.community-services.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">Batal</a>
            </div>
        </form>
    </div>
@endsection
