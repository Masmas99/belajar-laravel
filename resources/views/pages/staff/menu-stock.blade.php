<div class="max-w-5xl mx-auto space-y-6">
    <x-slot name="header">
        <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
            Kontrol Stok Menu (Kasir / Staf)
        </h2>
    </x-slot>

    <div>
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900">Ketersediaan Stok Menu</h1>
        <p class="text-sm text-zinc-500 mt-0.5">
            Klik tombol switch untuk langsung mengubah status <strong>Tersedia / Habis</strong> secara real-time di halaman pelanggan.
        </p>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-xl border border-zinc-200/80 p-4 flex flex-col sm:flex-row gap-3">
        <div class="flex-1">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nama menu..."
                class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
            />
        </div>
        <select
            wire:model.live="filterCategory"
            class="rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
        >
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        <select
            wire:model.live="filterAvailability"
            class="rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
        >
            <option value="">Semua Status</option>
            <option value="available">Tersedia</option>
            <option value="sold_out">Habis (Sold Out)</option>
        </select>
    </div>

    <!-- Stock Table -->
    <div class="bg-white rounded-xl border border-zinc-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-100 text-sm">
                <thead class="bg-zinc-50/70">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Menu</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Kategori</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Harga</th>
                        <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-400">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($menus as $menu)
                        <tr wire:key="staff-menu-{{ $menu->id }}" class="hover:bg-zinc-50/60 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($menu->image_src)
                                        <img
                                            src="{{ $menu->image_src }}"
                                            alt="{{ $menu->name }}"
                                            class="size-10 rounded-lg object-cover border border-zinc-200/80 shrink-0 {{ ! $menu->is_available ? 'grayscale opacity-60' : '' }}"
                                        />
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-medium text-zinc-900 truncate">{{ $menu->name }}</p>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            @if ($menu->is_best_seller)
                                                <span class="text-[10px] font-medium px-1.5 py-0.5 rounded bg-amber-100 text-amber-800">Best Seller</span>
                                            @endif
                                            @if ($menu->is_promo)
                                                <span class="text-[10px] font-medium px-1.5 py-0.5 rounded bg-rose-100 text-rose-700">Promo</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-zinc-600">
                                {{ $menu->category?->name ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap tabular-nums font-medium text-zinc-900">
                                Rp {{ number_format($menu->effective_price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2.5">
                                    <span class="text-xs font-medium {{ $menu->is_available ? 'text-emerald-700' : 'text-zinc-400' }}">
                                        {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                    </span>
                                    <button
                                        type="button"
                                        wire:click="toggleAvailable({{ $menu->id }})"
                                        role="switch"
                                        aria-checked="{{ $menu->is_available ? 'true' : 'false' }}"
                                        class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none {{ $menu->is_available ? 'bg-emerald-500' : 'bg-zinc-300' }}"
                                    >
                                        <span class="pointer-events-none inline-block size-4 transform rounded-full bg-white shadow transition duration-200 {{ $menu->is_available ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-zinc-400">
                                Tidak ada menu ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
