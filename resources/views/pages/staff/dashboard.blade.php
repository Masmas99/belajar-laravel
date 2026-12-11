@php
    $activeMenusCount = \App\Models\Menu::where('is_available', true)->count();
    $soldOutMenusCount = \App\Models\Menu::where('is_available', false)->count();
    $soldOutMenus = \App\Models\Menu::with('category')->where('is_available', false)->take(8)->get();
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
            Dashboard Kasir / Staf
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-900">
                    Halo, {{ Auth::user()->name }}
                </h1>
                <p class="mt-1 text-sm text-zinc-500">
                    Mode Kasir/Staf — Pantau dan ubah ketersediaan stok menu secara real-time.
                </p>
            </div>
            <div class="flex items-center gap-2.5">
                <a
                    href="{{ route('public.menu') }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-zinc-200 bg-white text-sm font-medium text-zinc-700 hover:bg-zinc-50 transition"
                >
                    Lihat Menu Publik
                </a>
                <a
                    href="{{ route('admin.menus') }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition"
                >
                    Update Stok Menu
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl border border-zinc-200/80 p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-400">
                    Menu Tersedia
                </p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-emerald-700">
                    {{ $activeMenusCount }}
                </p>
            </div>

            <div class="bg-white rounded-xl border border-zinc-200/80 p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-400">
                    Menu Habis (Sold Out)
                </p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-rose-600">
                    {{ $soldOutMenusCount }}
                </p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200/80 p-6">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-100">
                <h3 class="text-sm font-semibold text-zinc-900">Daftar Menu Sedang Habis</h3>
                <a href="{{ route('admin.menus') }}" class="text-xs text-zinc-500 hover:text-zinc-900">Kelola Stok &rarr;</a>
            </div>
            <div class="mt-3 divide-y divide-zinc-100">
                @forelse ($soldOutMenus as $menu)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-zinc-800 truncate">{{ $menu->name }}</p>
                            <p class="text-xs text-zinc-400">{{ $menu->category?->name }}</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-zinc-100 text-zinc-500 text-xs font-medium">
                            Habis
                        </span>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-emerald-600">Semua menu saat ini tersedia.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
