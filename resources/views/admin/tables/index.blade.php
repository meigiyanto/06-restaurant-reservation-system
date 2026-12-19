@extends('layouts.app')
@section('title', 'Kelola Meja')
@section('content')
<div class="flex flex-wrap items-center gap-3">
    <h1 class="text-3xl font-extrabold">Kelola meja</h1>
    <a href="{{ route('admin.tables.create') }}" class="ml-auto rounded-lg bg-amber-700 px-4 py-2 font-semibold text-white hover:bg-amber-800">+ Tambah Meja</a>
</div>
@include('admin._nav')

<div class="overflow-x-auto rounded-2xl border border-stone-200 bg-white shadow-sm">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-stone-100 text-stone-600"><tr><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Area</th><th class="px-4 py-3">Kapasitas</th><th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr></thead>
        <tbody class="divide-y divide-stone-100">
        @forelse($tables as $table)
            <tr>
                <td class="px-4 py-3 font-bold">{{ $table->code }}</td>
                <td class="px-4 py-3">{{ $table->name }}<span class="block text-xs text-stone-500">{{ $table->description }}</span></td>
                <td class="px-4 py-3">{{ $table->area }}</td>
                <td class="px-4 py-3">{{ $table->capacity }} tamu</td>
                <td class="px-4 py-3">
                    <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $table->is_active ? 'bg-emerald-100 text-emerald-900' : 'bg-stone-200 text-stone-600' }}">{{ $table->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.tables.edit', $table) }}" class="rounded-lg border border-stone-300 px-3 py-1.5 font-semibold hover:bg-stone-100">Ubah</a>
                        <form method="POST" action="{{ route('admin.tables.destroy', $table) }}" onsubmit="return confirm('Hapus / nonaktifkan meja {{ $table->code }}?')">
                            @csrf @method('DELETE')
                            <button class="rounded-lg border border-red-300 px-3 py-1.5 font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-stone-500">Belum ada meja.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $tables->links() }}</div>
<p class="mt-2 text-xs text-stone-500">Meja yang sudah memiliki riwayat reservasi tidak dihapus permanen, melainkan dinonaktifkan agar riwayat tetap utuh.</p>
@endsection
