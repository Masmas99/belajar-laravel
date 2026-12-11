<div class="max-w-5xl mx-auto space-y-6">
    <x-slot name="header">
        <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
            Manajemen Pengguna
        </h2>
    </x-slot>

    <!-- Header Row -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-900">Daftar Pengguna</h1>
            <p class="text-sm text-zinc-500 mt-0.5">Kelola akun Admin/Owner dan Kasir/Staf beserta hak aksesnya.</p>
        </div>
        <button
            type="button"
            wire:click="openCreate"
            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition"
        >
            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Pengguna
        </button>
    </div>

    @if (session()->has('message'))
        <div class="px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Filter Bar -->
    <div class="bg-white rounded-xl border border-zinc-200/80 p-4 flex flex-col sm:flex-row gap-3">
        <div class="flex-1">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nama atau email pengguna..."
                class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
            />
        </div>
        <select
            wire:model.live="filterRole"
            class="rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
        >
            <option value="">Semua Peran</option>
            <option value="admin">Admin / Owner</option>
            <option value="staff">Kasir / Staf</option>
        </select>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl border border-zinc-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-100 text-sm">
                <thead class="bg-zinc-50/70">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Pengguna</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Peran</th>
                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">Dibuat</th>
                        <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($users as $user)
                        <tr wire:key="user-{{ $user->id }}" class="hover:bg-zinc-50/60 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="size-9 rounded-full bg-zinc-900 text-white text-xs font-medium flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <p class="font-medium text-zinc-900 truncate">{{ $user->name }}</p>
                                            @if ($user->id === auth()->id())
                                                <span class="px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-500 text-[10px] font-medium">Anda</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-zinc-500 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if ($user->isAdmin())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-zinc-900 text-white text-xs font-medium">
                                        Admin / Owner
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-zinc-100 text-zinc-700 text-xs font-medium">
                                        Kasir / Staf
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs text-zinc-500">
                                {{ $user->created_at?->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button
                                    type="button"
                                    wire:click="openEdit({{ $user->id }})"
                                    class="text-xs font-medium text-zinc-600 hover:text-zinc-900 px-2.5 py-1 rounded-md hover:bg-zinc-100 transition"
                                >
                                    Ubah
                                </button>
                                @if ($user->id !== auth()->id())
                                    <button
                                        type="button"
                                        wire:click="delete({{ $user->id }})"
                                        wire:confirm="Hapus pengguna '{{ $user->name }}'?"
                                        class="text-xs font-medium text-red-600 hover:text-red-700 px-2.5 py-1 rounded-md hover:bg-red-50 transition"
                                    >
                                        Hapus
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-zinc-400">
                                Tidak ada pengguna ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Create / Edit User -->
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-900/40 backdrop-blur-[1px] overflow-y-auto">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md p-6 space-y-5 shadow-lg my-8">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">
                        {{ $editingId ? 'Ubah Pengguna' : 'Tambah Pengguna Baru' }}
                    </h3>
                    <button type="button" wire:click="$set('showModal', false)" class="text-zinc-400 hover:text-zinc-700">
                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Nama Lengkap</label>
                        <input
                            type="text"
                            wire:model="name"
                            placeholder="Contoh: Budi Santoso"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                        />
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Email</label>
                        <input
                            type="email"
                            wire:model="email"
                            placeholder="kasir2@kafe.test"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                        />
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Peran (Hak Akses)</label>
                        <select
                            wire:model="role"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                        >
                            <option value="staff">Kasir / Staf (Update stok menu saja)</option>
                            <option value="admin">Admin / Owner (Akses penuh CMS)</option>
                        </select>
                        @error('role') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">
                            Password {{ $editingId ? '(Kosongkan jika tidak diubah)' : '' }}
                        </label>
                        <input
                            type="password"
                            wire:model="password"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                        />
                        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Konfirmasi Password</label>
                        <input
                            type="password"
                            wire:model="password_confirmation"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                        />
                    </div>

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
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
