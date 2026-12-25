@extends('layouts.admin')

@section('title', 'Program Studi')
@section('header', 'Kelola Program Studi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <p class="text-sm text-slate-600">Kelola daftar program studi Akademi Kebidanan.</p>
        <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#0D9488] text-white text-sm font-semibold hover:bg-teal-700 transition shadow-sm">
            + Tambah Program Studi
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Nama Program</th>
                    <th class="px-5 py-3.5">Jenjang / Gelar</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($programs as $program)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5 font-semibold text-[#0F172A]">{{ $program->name }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $program->degree }}</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.programs.edit', $program) }}" class="inline-flex px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 text-xs font-semibold hover:bg-amber-200 transition">Edit</a>
                            <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" class="inline" onsubmit="return confirm('Hapus program studi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex px-3 py-1.5 rounded-lg bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200 transition">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-8 text-center text-slate-500">Belum ada program studi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $programs->links() }}</div>
@endsection
