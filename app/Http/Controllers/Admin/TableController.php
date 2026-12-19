<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TableController extends Controller
{
    public function index(): View
    {
        return view('admin.tables.index', [
            'tables' => RestaurantTable::orderBy('area')->orderBy('code')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.tables.form', ['table' => new RestaurantTable(['is_active' => true, 'capacity' => 4])]);
    }

    public function store(Request $request): RedirectResponse
    {
        RestaurantTable::create($this->validated($request));

        return redirect()->route('admin.tables.index')->with('success', 'Meja baru berhasil ditambahkan.');
    }

    public function edit(RestaurantTable $table): View
    {
        return view('admin.tables.form', compact('table'));
    }

    public function update(Request $request, RestaurantTable $table): RedirectResponse
    {
        $table->update($this->validated($request, $table));

        return redirect()->route('admin.tables.index')->with('success', "Meja {$table->code} berhasil diperbarui.");
    }

    public function destroy(RestaurantTable $table): RedirectResponse
    {
        if ($table->reservations()->exists()) {
            $table->update(['is_active' => false]);

            return redirect()->route('admin.tables.index')
                ->with('error', "Meja {$table->code} memiliki riwayat reservasi, jadi dinonaktifkan saja (tidak dihapus) agar riwayat tetap utuh.");
        }

        $table->delete();

        return redirect()->route('admin.tables.index')->with('success', "Meja {$table->code} berhasil dihapus.");
    }

    private function validated(Request $request, ?RestaurantTable $table = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('restaurant_tables', 'code')->ignore($table)],
            'name' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'area' => ['required', Rule::in(config('restaurant.areas'))],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.unique' => 'Kode meja ini sudah dipakai meja lain.',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
