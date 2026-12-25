@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Admin')

@section('content')
    <div class="mb-6">
        <p class="text-sm text-slate-600">Selamat datang, <strong class="text-[#0F172A]">{{ auth()->user()->name }}</strong>. Berikut ringkasan konten Portal Akademi Kebidanan.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <a href="{{ route('admin.community-services.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-[#0D9488] transition">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengabdian Masyarakat</p>
            <p class="text-3xl font-extrabold text-[#0D9488] mt-2">{{ $stats['community_services'] }}</p>
            <p class="text-xs text-slate-500 mt-2">Kelola kegiatan &rarr;</p>
        </a>

        <a href="{{ route('admin.news.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-[#0D9488] transition">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Berita Kampus</p>
            <p class="text-3xl font-extrabold text-[#0F172A] mt-2">{{ $stats['news'] }}</p>
            <p class="text-xs text-slate-500 mt-2">Kelola berita &rarr;</p>
        </a>

        <a href="{{ route('admin.announcements.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-[#0D9488] transition">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengumuman</p>
            <p class="text-3xl font-extrabold text-[#0F172A] mt-2">{{ $stats['announcements'] }}</p>
            <p class="text-xs text-slate-500 mt-2">Kelola pengumuman &rarr;</p>
        </a>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.programs.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-[#0D9488] transition">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Program Studi</p>
                <p class="text-3xl font-extrabold text-[#0F172A] mt-2">{{ $stats['programs'] }}</p>
                <p class="text-xs text-slate-500 mt-2">Kelola prodi &rarr;</p>
            </a>

            <a href="{{ route('admin.facilities.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-[#0D9488] transition">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Fasilitas Kampus</p>
                <p class="text-3xl font-extrabold text-[#0F172A] mt-2">{{ $stats['facilities'] }}</p>
                <p class="text-xs text-slate-500 mt-2">Kelola fasilitas &rarr;</p>
            </a>

            <a href="{{ route('admin.users.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-[#0D9488] transition">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengguna</p>
                <p class="text-3xl font-extrabold text-[#0F172A] mt-2">{{ $stats['users'] }}</p>
                <p class="text-xs text-slate-500 mt-2">Kelola akun &rarr;</p>
            </a>
        @endif
    </div>
@endsection
