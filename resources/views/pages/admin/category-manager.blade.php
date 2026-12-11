<div class="max-w-5xl mx-auto space-y-6">
    <x-slot name="header">
        <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
            Manajemen Kategori
        </h2>
    </x-slot>

    <!-- Header Row -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-900">Kategori Menu</h1>
            <p class="text-sm text-zinc-500 mt-0.5">Kelompokkan menu dan atur urutan tampil di halaman pelanggan.</p>
        </div>
        <button
            type="button"
            wire:click="openCreate"
            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition"
        >
            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Kategori
        </button>
    </div>

    @if (session()->has('message'))
        <div class="px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('message') }}
        </div>
    @endif

    <!-- Category Table -->
    <div class="bg-white rounded-xl border border-zinc-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-100 text-sm">
                <thead class="bg-zinc-50/70">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Urutan</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Nama Kategori</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Slug</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Jumlah Menu</th>
                        <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($categories as $category)
                        <tr wire:key="cat-{{ $category->id }}" class="hover:bg-zinc-50/60 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <span class="w-7 text-center font-medium tabular-nums text-zinc-700">{{ $category->sort_order }}</span>
                                    <button
                                        type="button"
                                        wire:click="moveUp({{ $category->id }})"
                                        class="p-1 rounded hover:bg-zinc-200/70 text-zinc-500 hover:text-zinc-900 transition"
                                        title="Naikkan urutan"
                                    >
                                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                        </svg>
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="moveDown({{ $category->id }})"
                                        class="p-1 rounded hover:bg-zinc-200/70 text-zinc-500 hover:text-zinc-900 transition"
                                        title="Turunkan urutan"
                                    >
                                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 font-medium text-zinc-900">{{ $category->name }}</td>
                            <td class="px-5 py-3.5 text-zinc-500 font-mono text-xs">{{ $category->slug }}</td>
                            <td class="px-5 py-3.5 text-zinc-600 tabular-nums">{{ $category->menus_count }} menu</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button
                                    type="button"
                                    wire:click="openEdit({{ $category->id }})"
                                    class="text-xs font-medium text-zinc-600 hover:text-zinc-900 px-2.5 py-1 rounded-md hover:bg-zinc-100 transition"
                                >
                                    Ubah
                                </button>
                                <button
                                    type="button"
                                    wire:click="delete({{ $category->id }})"
                                    wire:confirm="Hapus kategori '{{ $category->name }}'? Semua menu di dalam kategori ini juga akan terhapus."
                                    class="text-xs font-medium text-red-600 hover:text-red-700 px-2.5 py-1 rounded-md hover:bg-red-50 transition"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-zinc-400">
                                Belum ada kategori. Klik "Tambah Kategori" untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Create / Edit -->
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-900/40 backdrop-blur-[1px]">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md p-6 space-y-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">
                        {{ $editingId ? 'Ubah Kategori' : 'Tambah Kategori' }}
                    </h3>
                    <button type="button" wire:click="$set('showModal', false)" class="text-zinc-400 hover:text-zinc-700">
                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Nama Kategori</label>
                        <input
                            type="text"
                            wire:model="name"
                            placeholder="Contoh: Signature Coffee"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                        />
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Urutan Tampil</label>
                        <input
                            type="number"
                            min="0"
                            wire:model="sort_order"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                        />
                        @error('sort_order') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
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
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
