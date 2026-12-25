@extends('layouts.app')

@section('title', 'Program Studi — Akademi Kebidanan')

@section('content')
    <section class="bg-gradient-to-r from-teal-700 to-[#0D9488] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl sm:text-4xl font-extrabold">Program Studi</h1>
            <p class="text-teal-50 mt-2 text-sm sm:text-base">Pilihan jenjang pendidikan kebidanan untuk masa depan profesional Anda.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse ($programs as $program)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <span class="inline-flex px-2.5 py-1 rounded-lg bg-teal-100 text-teal-800 text-xs font-semibold mb-3">{{ $program->degree }}</span>
                    <h2 class="text-xl font-bold text-[#0F172A]">{{ $program->name }}</h2>
                    <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $program->description }}</p>
                </div>
            @empty
                <p class="text-slate-500">Belum ada data program studi.</p>
            @endforelse
        </div>
    </section>
@endsection
