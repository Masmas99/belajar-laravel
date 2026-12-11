<div class="max-w-6xl mx-auto space-y-6">
    <x-slot name="header">
        <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
            Manajemen Menu
        </h2>
    </x-slot>

    <!-- Header Row -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-900">Daftar Menu Kafe</h1>
            <p class="text-sm text-zinc-500 mt-0.5">
                @if ($isAdmin)
                    Kelola menu, harga, foto, dan ubah status stok/promo secara real-time.
                @else
                    Mode Kasir/Staf: Anda dapat memperbarui status ketersediaan stok secara real-time.
                @endif
            </p>
        </div>

        @if ($isAdmin)
            <button
                type="button"
                wire:click="openCreate"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition"
            >
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Menu
            </button>
        @endif
    </div>

    @if (session()->has('message'))
        <div class="px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('message') }}
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="bg-white rounded-xl border border-zinc-200/80 p-4 flex flex-col sm:flex-row gap-3">
        <div class="flex-1">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nama atau deskripsi menu..."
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

    <!-- Menu Table with Real-Time Quick Toggles -->
    <div class="bg-white rounded-xl border border-zinc-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-100 text-sm">
                <thead class="bg-zinc-50/70">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Menu</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Kategori</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Harga</th>
                        <th class="px-5 py-3 text-center text-xs font-medium uppercase tracking-wider text-zinc-400">Tersedia</th>
                        <th class="px-5 py-3 text-center text-xs font-medium uppercase tracking-wider text-zinc-400">Best Seller</th>
                        <th class="px-5 py-3 text-center text-xs font-medium uppercase tracking-wider text-zinc-400">Promo</th>
                        @if ($isAdmin)
                            <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-400">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($menus as $menu)
                        <tr wire:key="menu-{{ $menu->id }}" class="hover:bg-zinc-50/60 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3 min-w-[220px]">
                                    @if ($menu->image_src)
                                        <img
                                            src="{{ $menu->image_src }}"
                                            alt="{{ $menu->name }}"
                                            class="size-11 rounded-lg object-cover border border-zinc-200/80 shrink-0 {{ ! $menu->is_available ? 'grayscale opacity-60' : '' }}"
                                        />
                                    @else
                                        <div class="size-11 rounded-lg bg-zinc-100 border border-zinc-200/60 flex items-center justify-center text-zinc-400 shrink-0">
                                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-medium text-zinc-900 truncate">{{ $menu->name }}</p>
                                        @if ($menu->description)
                                            <p class="text-xs text-zinc-500 line-clamp-1 max-w-xs">{{ $menu->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-zinc-100 text-zinc-700 text-xs font-medium">
                                    {{ $menu->category?->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap tabular-nums">
                                @if ($menu->hasActiveDiscount())
                                    <div class="flex flex-col">
                                        <span class="text-xs text-zinc-400 line-through">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                        <span class="font-semibold text-emerald-700">Rp {{ number_format($menu->discount_price, 0, ',', '.') }}</span>
                                    </div>
                                @else
                                    <span class="font-medium text-zinc-900">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                @endif
                            </td>

                            <!-- Quick Toggle: Tersedia / Habis (Admin & Staff) -->
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                <button
                                    type="button"
                                    wire:click="toggleAvailable({{ $menu->id }})"
                                    role="switch"
                                    aria-checked="{{ $menu->is_available ? 'true' : 'false' }}"
                                    class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none {{ $menu->is_available ? 'bg-emerald-500' : 'bg-zinc-300' }}"
                                    title="{{ $menu->is_available ? 'Tersedia (klik untuk ubah ke Habis)' : 'Habis (klik untuk ubah ke Tersedia)' }}"
                                >
                                    <span class="pointer-events-none inline-block size-4 transform rounded-full bg-white shadow transition duration-200 {{ $menu->is_available ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                </button>
                                <div class="text-[11px] mt-0.5 {{ $menu->is_available ? 'text-emerald-700' : 'text-zinc-400' }}">
                                    {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                </div>
                            </td>

                            <!-- Quick Toggle: Best Seller (Admin Only) -->
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                <button
                                    type="button"
                                    @if ($isAdmin) wire:click="toggleBestSeller({{ $menu->id }})" @else disabled @endif
                                    role="switch"
                                    aria-checked="{{ $menu->is_best_seller ? 'true' : 'false' }}"
                                    class="relative inline-flex h-5 w-9 shrink-0 rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none {{ $menu->is_best_seller ? 'bg-amber-500' : 'bg-zinc-200' }} {{ $isAdmin ? 'cursor-pointer' : 'opacity-50 cursor-not-allowed' }}"
                                >
                                    <span class="pointer-events-none inline-block size-4 transform rounded-full bg-white shadow transition duration-200 {{ $menu->is_best_seller ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                </button>
                            </td>

                            <!-- Quick Toggle: Promo (Admin Only) -->
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                <button
                                    type="button"
                                    @if ($isAdmin) wire:click="togglePromo({{ $menu->id }})" @else disabled @endif
                                    role="switch"
                                    aria-checked="{{ $menu->is_promo ? 'true' : 'false' }}"
                                    class="relative inline-flex h-5 w-9 shrink-0 rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none {{ $menu->is_promo ? 'bg-rose-500' : 'bg-zinc-200' }} {{ $isAdmin ? 'cursor-pointer' : 'opacity-50 cursor-not-allowed' }}"
                                >
                                    <span class="pointer-events-none inline-block size-4 transform rounded-full bg-white shadow transition duration-200 {{ $menu->is_promo ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                </button>
                            </td>

                            @if ($isAdmin)
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <button
                                        type="button"
                                        wire:click="openEdit({{ $menu->id }})"
                                        class="text-xs font-medium text-zinc-600 hover:text-zinc-900 px-2.5 py-1 rounded-md hover:bg-zinc-100 transition"
                                    >
                                        Ubah
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="delete({{ $menu->id }})"
                                        wire:confirm="Hapus menu '{{ $menu->name }}'?"
                                        class="text-xs font-medium text-red-600 hover:text-red-700 px-2.5 py-1 rounded-md hover:bg-red-50 transition"
                                    >
                                        Hapus
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 7 : 6 }}" class="px-5 py-10 text-center text-zinc-400">
                                Tidak ada menu ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Create / Edit Menu -->
    @if ($showModal && $isAdmin)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-900/40 backdrop-blur-[1px] overflow-y-auto">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-lg p-6 space-y-5 shadow-lg my-8">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">
                        {{ $editingId ? 'Ubah Menu' : 'Tambah Menu Baru' }}
                    </h3>
                    <button type="button" wire:click="$set('showModal', false)" class="text-zinc-400 hover:text-zinc-700">
                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Nama Menu</label>
                            <input type="text" wire:model="name" placeholder="Contoh: Es Kopi Susu Gula Aren" class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900" />
                            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Kategori</label>
                            <select wire:model="category_id" class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
                                <option value="">Pilih kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Harga Normal (Rp)</label>
                            <input type="number" min="0" wire:model="price" placeholder="28000" class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900" />
                            @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Harga Promo (Opsional)</label>
                            <input type="number" min="0" wire:model="discount_price" placeholder="24000" class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900" />
                            @error('discount_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Deskripsi Singkat</label>
                            <textarea wire:model="description" rows="2" placeholder="Ceritakan bahan utama atau rasa menu..." class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"></textarea>
                            @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Foto Menu (Maks 2MB)</label>
                            <input type="file" wire:model="photo" accept="image/*" class="block w-full text-xs text-zinc-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-zinc-100 file:text-zinc-800 hover:file:bg-zinc-200" />
                            @error('photo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                            @if ($photo)
                                <img src="{{ $photo->temporaryUrl() }}" class="mt-2 h-20 w-20 rounded-lg object-cover border border-zinc-200" alt="Preview" />
                            @elseif ($existingImage)
                                <img src="{{ str_starts_with($existingImage, 'http') ? $existingImage : Storage::url($existingImage) }}" class="mt-2 h-20 w-20 rounded-lg object-cover border border-zinc-200" alt="Current" />
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-5 pt-1">
                        <label class="inline-flex items-center gap-2 text-xs text-zinc-700">
                            <input type="checkbox" wire:model="is_available" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900" />
                            Tersedia
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs text-zinc-700">
                            <input type="checkbox" wire:model="is_best_seller" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900" />
                            Best Seller
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs text-zinc-700">
                            <input type="checkbox" wire:model="is_promo" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900" />
                            Label Promo
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 rounded-lg border border-zinc-200 text-sm text-zinc-600 hover:bg-zinc-50 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition">
                            Simpan Menu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
