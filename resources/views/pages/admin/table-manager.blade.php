<div class="max-w-5xl mx-auto space-y-6">
    <x-slot name="header">
        <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
            Manajemen Meja
        </h2>
    </x-slot>

    <!-- Header Row -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-900">Daftar Meja Kafe</h1>
            <p class="text-sm text-zinc-500 mt-0.5">Tambah, ubah, dan kelola nomor meja untuk pemesanan di tempat serta QR Code.</p>
        </div>
        <button
            type="button"
            wire:click="openCreate"
            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition"
        >
            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Meja
        </button>
    </div>

    @if (session()->has('message'))
        <div class="px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('message') }}
        </div>
    @endif

    <!-- Search Bar -->
    <div class="bg-white rounded-xl border border-zinc-200/80 p-4">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Cari nomor meja, nama, atau area (Indoor/Outdoor/VIP)..."
            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
        />
    </div>

    <!-- Table List -->
    <div class="bg-white rounded-xl border border-zinc-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-100 text-sm">
                <thead class="bg-zinc-50/70">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Meja</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Area</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Kapasitas</th>
                        <th class="px-5 py-3 text-center text-xs font-medium uppercase tracking-wider text-zinc-400">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($tables as $table)
                        <tr wire:key="table-{{ $table->id }}" class="hover:bg-zinc-50/60 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center justify-center min-w-[40px] h-9 px-2 rounded-lg bg-zinc-900 text-white text-xs font-semibold tabular-nums">
                                        {{ $table->table_number }}
                                    </span>
                                    <div>
                                        <p class="font-medium text-zinc-900">{{ $table->name ?? 'Meja ' . $table->table_number }}</p>
                                        <a href="{{ $table->menu_url }}" target="_blank" class="text-[11px] text-zinc-400 hover:text-zinc-700 font-mono">
                                            /menu?meja={{ $table->table_number }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-zinc-100 text-zinc-700 text-xs font-medium">
                                    {{ $table->location ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-zinc-600 tabular-nums">
                                {{ $table->capacity }} orang
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                <button
                                    type="button"
                                    wire:click="toggleActive({{ $table->id }})"
                                    role="switch"
                                    aria-checked="{{ $table->is_active ? 'true' : 'false' }}"
                                    class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none {{ $table->is_active ? 'bg-emerald-500' : 'bg-zinc-300' }}"
                                >
                                    <span class="pointer-events-none inline-block size-4 transform rounded-full bg-white shadow transition duration-200 {{ $table->is_active ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                </button>
                                <div class="text-[11px] mt-0.5 {{ $table->is_active ? 'text-emerald-700' : 'text-zinc-400' }}">
                                    {{ $table->is_active ? 'Aktif' : 'Nonaktif' }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a
                                    href="{{ route('admin.qr-code', ['meja' => $table->table_number]) }}"
                                    class="text-xs font-medium text-zinc-700 hover:text-zinc-900 px-2.5 py-1 rounded-md border border-zinc-200 hover:bg-zinc-50 transition"
                                >
                                    QR Meja
                                </a>
                                <button
                                    type="button"
                                    wire:click="openEdit({{ $table->id }})"
                                    class="text-xs font-medium text-zinc-600 hover:text-zinc-900 px-2.5 py-1 rounded-md hover:bg-zinc-100 transition"
                                >
                                    Ubah
                                </button>
                                <button
                                    type="button"
                                    wire:click="delete({{ $table->id }})"
                                    wire:confirm="Hapus meja '{{ $table->table_number }}'?"
                                    class="text-xs font-medium text-red-600 hover:text-red-700 px-2.5 py-1 rounded-md hover:bg-red-50 transition"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-zinc-400">
                                Belum ada meja terdaftar. Klik "Tambah Meja" untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Create / Edit Table -->
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-900/40 backdrop-blur-[1px]">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md p-6 space-y-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">
                        {{ $editingId ? 'Ubah Meja' : 'Tambah Meja Baru' }}
                    </h3>
                    <button type="button" wire:click="$set('showModal', false)" class="text-zinc-400 hover:text-zinc-700">
                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">
                                Nomor Meja <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                wire:model="table_number"
                                placeholder="Contoh: 07 / VIP-2"
                                class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                            />
                            @error('table_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">
                                Kapasitas (Orang) <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="number"
                                min="1"
                                max="50"
                                wire:model="capacity"
                                class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                            />
                            @error('capacity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Nama / Label Meja (Opsional)</label>
                        <input
                            type="text"
                            wire:model="name"
                            placeholder="Contoh: Meja Pojok Jendela"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                        />
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Area / Lokasi</label>
                        <input
                            type="text"
                            wire:model="location"
                            placeholder="Contoh: Indoor, Outdoor, Lantai 2, VIP"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                        />
                        @error('location') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-zinc-700">
                        <input type="checkbox" wire:model="is_active" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900" />
                        Meja aktif (dapat dipilih pelanggan)
                    </label>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button
                            type="button"
                            wire:click="$set('showModal', false)"
                            class="px-4 py-2 rounded-lg border border-zinc-200 text-sm text-zinc-600 hover:bg-zinc-50 transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition"
                        >
                            Simpan Meja
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
