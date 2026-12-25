@extends('layouts.admin')

@section('title', 'Edit Program Studi')
@section('header', 'Edit Program Studi')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.programs.update', $program) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Program Studi</label>
                <input id="name" type="text" name="name" value="{{ old('name', $program->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
            </div>
            <div>
                <label for="degree" class="block text-sm font-semibold text-slate-700 mb-1.5">Jenjang / Gelar</label>
                <input id="degree" type="text" name="degree" value="{{ old('degree', $program->degree) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">
            </div>
            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0D9488] focus:ring-[#0D9488]">{{ old('description', $program->description) }}</textarea>
            </div>
            <div>
                <label for="image" class="block text-sm font-semibold text-slate-700 mb-1.5">Ganti Gambar (opsional)</label>
                <input id="image" type="file" name="image" accept="image/*" class="w-full text-sm text-slate-600">
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition">Perbarui</button>
                <a href="{{ route('admin.programs.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition">Batal</a>
            </div>
        </form>
    </div>
@endsection
