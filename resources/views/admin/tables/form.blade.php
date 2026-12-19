@extends('layouts.app')
@section('title', $table->exists ? 'Ubah Meja' : 'Tambah Meja')
@section('content')
<h1 class="text-3xl font-extrabold">{{ $table->exists ? 'Ubah meja '.$table->code : 'Tambah meja' }}</h1>
@include('admin._nav')

<form method="POST" action="{{ $table->exists ? route('admin.tables.update', $table) : route('admin.tables.store') }}" class="max-w-2xl space-y-4 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
    @csrf
    @if($table->exists) @method('PUT') @endif
    <div class="grid gap-4 sm:grid-cols-2">
        <label class="block text-sm font-medium">Kode meja * <span class="font-normal text-stone-500">(unik, mis. A1)</span>
            <input name="code" required value="{{ old('code', $table->code) }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <label class="block text-sm font-medium">Nama meja *
            <input name="name" required value="{{ old('name', $table->name) }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <label class="block text-sm font-medium">Kapasitas (tamu) *
            <input type="number" name="capacity" required min="1" max="50" value="{{ old('capacity', $table->capacity) }}" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
        </label>
        <label class="block text-sm font-medium">Area *
            <select name="area" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">
                @foreach(config('restaurant.areas') as $area)<option value="{{ $area }}" @selected(old('area', $table->area) === $area)>{{ $area }}</option>@endforeach
            </select>
        </label>
    </div>
    <label class="block text-sm font-medium">Deskripsi
        <textarea name="description" rows="2" class="mt-1 w-full rounded-lg px-3 py-2 ring-amber-500 focus:ring-2">{{ old('description', $table->description) }}</textarea>
    </label>
    <label class="flex items-center gap-2 text-sm font-medium">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $table->is_active)) class="rounded">
        Aktif (ditawarkan ke tamu)
    </label>
    <div class="flex gap-3">
        <button class="rounded-lg bg-amber-700 px-5 py-2.5 font-semibold text-white hover:bg-amber-800">Simpan</button>
        <a href="{{ route('admin.tables.index') }}" class="rounded-lg border border-stone-300 px-5 py-2.5 font-semibold hover:bg-stone-100">Batal</a>
    </div>
</form>
@endsection
