@extends('layouts.app')

@section('title', $communityService->title . ' — Pengabdian Masyarakat')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <a href="{{ route('community-services.index') }}" class="inline-flex items-center text-sm font-semibold text-[#0D9488] hover:text-teal-700 mb-6">
            &larr; Kembali ke Daftar Kegiatan
        </a>

        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @php
                $serviceFallback = match (strtolower($communityService->category)) {
                    'penyuluhan' => 'images/penyuluhan.jpg',
                    'posyandu' => 'images/posyandu.jpg',
                    'bakti sosial' => 'images/bakti-sosial.jpg',
                    default => 'images/penyuluhan.jpg',
                };
                $serviceImage = $communityService->image_path ? Storage::url($communityService->image_path) : asset($serviceFallback);
            @endphp
            <img src="{{ $serviceImage }}" alt="{{ $communityService->title }}" class="w-full h-64 sm:h-96 object-cover">

            <div class="p-6 sm:p-10 space-y-6">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex px-3 py-1 rounded-full bg-teal-600 text-white text-xs font-semibold">
                        {{ $communityService->category }}
                    </span>
                    <span class="text-sm text-slate-500">
                        {{ $communityService->activity_date?->translatedFormat('d F Y') }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] leading-tight">
                    {{ $communityService->title }}
                </h1>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#F8FAFC] border border-slate-200 rounded-xl p-4 text-sm">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Lokasi Pelaksanaan</p>
                        <p class="font-semibold text-[#0F172A] mt-0.5">{{ $communityService->location }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Penanggung Jawab</p>
                        <p class="font-semibold text-[#0F172A] mt-0.5">{{ $communityService->lead_name }}</p>
                    </div>
                </div>

                @if ($communityService->summary)
                    <div class="border-l-4 border-[#0D9488] pl-4 py-1 text-slate-700 font-medium leading-relaxed">
                        {{ $communityService->summary }}
                    </div>
                @endif

                <div class="prose max-w-none text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $communityService->content }}
                </div>
            </div>
        </article>
    </div>
@endsection
