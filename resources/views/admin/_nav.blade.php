<nav class="mb-6 flex flex-wrap gap-2 text-sm font-semibold">
    @foreach([
        ['admin.dashboard', 'Dashboard'],
        ['admin.reservations.index', 'Reservasi'],
        ['admin.tables.index', 'Meja'],
        ['admin.waitlist.index', 'Daftar Tunggu'],
        ['admin.reports.occupancy', 'Laporan Okupansi'],
    ] as [$route, $label])
        <a href="{{ route($route) }}" class="rounded-full px-4 py-2 {{ request()->routeIs($route) ? 'bg-amber-700 text-white' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:bg-amber-50' }}">{{ $label }}</a>
    @endforeach
</nav>
