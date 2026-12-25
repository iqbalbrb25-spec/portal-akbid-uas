@extends('layouts.admin')

@section('title', 'Pengabdian Masyarakat')
@section('header', 'Kegiatan Pengabdian Masyarakat')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <p class="text-sm text-slate-600">Kelola dokumentasi kegiatan penyuluhan, posyandu, dan bakti sosial.</p>
        <a href="{{ route('admin.community-services.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition shadow-sm">
            + Tambah Kegiatan
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Judul</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5">Lokasi</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($communityServices as $service)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5 font-semibold text-[#0F172A]">{{ $service->title }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full bg-teal-100 text-teal-800 text-xs font-semibold">{{ $service->category }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $service->activity_date?->translatedFormat('d M Y') }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $service->location }}</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.community-services.edit', $service) }}" class="inline-flex px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 text-xs font-semibold hover:bg-amber-200 transition">Edit</a>
                            <form method="POST" action="{{ route('admin.community-services.destroy', $service) }}" class="inline" onsubmit="return confirm('Hapus kegiatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex px-3 py-1.5 rounded-lg bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200 transition">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada data kegiatan pengabdian masyarakat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $communityServices->links() }}</div>
@endsection
