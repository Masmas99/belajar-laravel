<div class="max-w-3xl mx-auto space-y-6">
    <x-slot name="header">
        <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
            Pengaturan Kafe
        </h2>
    </x-slot>

    <div>
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900">Profil & Informasi Kafe</h1>
        <p class="text-sm text-zinc-500 mt-0.5">Informasi ini akan tampil di bagian header halaman menu pelanggan.</p>
    </div>

    @if (session()->has('message'))
        <div class="px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit="save" class="bg-white rounded-xl border border-zinc-200/80 p-6 space-y-5">
        <!-- Logo -->
        <div>
            <label class="block text-xs font-medium text-zinc-700 mb-2">Logo Kafe</label>
            <div class="flex items-center gap-4">
                @if ($logo)
                    <img src="{{ $logo->temporaryUrl() }}" alt="Preview Logo" class="size-16 rounded-xl object-cover border border-zinc-200" />
                @elseif ($existingLogo)
                    <img src="{{ str_starts_with($existingLogo, 'http') ? $existingLogo : Storage::url($existingLogo) }}" alt="Logo Kafe" class="size-16 rounded-xl object-cover border border-zinc-200" />
                @else
                    <div class="size-16 rounded-xl bg-zinc-100 border border-zinc-200 flex items-center justify-center text-zinc-400 text-xs font-medium">
                        LOGO
                    </div>
                @endif

                <div class="space-y-1.5">
                    <input type="file" wire:model="logo" accept="image/*" class="block text-xs text-zinc-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-zinc-100 file:text-zinc-800 hover:file:bg-zinc-200" />
                    @if ($existingLogo)
                        <button type="button" wire:click="removeLogo" class="text-xs text-red-600 hover:text-red-700">
                            Hapus logo
                        </button>
                    @endif
                    @error('logo') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-zinc-700 mb-1">Nama Kafe</label>
                <input type="text" wire:model="cafe_name" class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900" />
                @error('cafe_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-zinc-700 mb-1">Jam Operasional</label>
                <input type="text" wire:model="opening_hours" placeholder="08:00 - 22:00 WIB" class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900" />
                @error('opening_hours') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-zinc-700 mb-1">Nomor WhatsApp</label>
                <input type="text" wire:model="whatsapp_number" placeholder="6281234567890" class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900" />
                @error('whatsapp_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-zinc-700 mb-1">Informasi Wi-Fi (SSID / Password)</label>
                <input type="text" wire:model="wifi_info" placeholder="KopiSenja_WiFi / kopisenja2026" class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900" />
                @error('wifi_info') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-zinc-700 mb-1">Alamat Kafe</label>
                <textarea wire:model="address" rows="2" class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"></textarea>
                @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-3 border-t border-zinc-100 flex justify-end">
            <button type="submit" class="px-5 py-2 rounded-lg bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
