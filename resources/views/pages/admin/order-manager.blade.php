<div wire:poll.10s class="max-w-6xl mx-auto space-y-6">
    <x-slot name="header">
        <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
            Pesanan Masuk
        </h2>
    </x-slot>

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-900">Daftar Pesanan Pelanggan</h1>
            <p class="text-sm text-zinc-500 mt-0.5">Pantau pesanan dari meja (QR) maupun pesanan dari jauh secara real-time.</p>
        </div>
        <span class="inline-flex items-center gap-1.5 text-xs text-zinc-500">
            <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Auto-refresh setiap 10 detik
        </span>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-zinc-200/80 p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-zinc-400">Menunggu Diproses</p>
            <p class="mt-1.5 text-2xl font-semibold tabular-nums text-amber-600">{{ $pendingCount }}</p>
        </div>
        <div class="bg-white rounded-xl border border-zinc-200/80 p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-zinc-400">Sedang Dibuat</p>
            <p class="mt-1.5 text-2xl font-semibold tabular-nums text-blue-600">{{ $preparingCount }}</p>
        </div>
        <div class="bg-white rounded-xl border border-zinc-200/80 p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-zinc-400">Omzet Hari Ini</p>
            <p class="mt-1.5 text-2xl font-semibold tabular-nums text-zinc-900">Rp {{ number_format($todayTotal, 0, ',', '.') }}</p>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('message') }}
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-xl border border-zinc-200/80 p-4 flex flex-col sm:flex-row gap-3">
        <div class="flex-1">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari kode pesanan, nama pemesan, atau nomor meja..."
                class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
            />
        </div>
        <select wire:model.live="filterType" class="rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
            <option value="">Semua Tipe</option>
            <option value="general">Pesanan Umum</option>
            <option value="dine_in">Di Meja</option>
            <option value="pickup">Ambil Sendiri</option>
            <option value="delivery">Pesan Antar</option>
        </select>
        <select wire:model.live="filterStatus" class="rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900">
            <option value="">Semua Status</option>
            <option value="pending">Menunggu</option>
            <option value="preparing">Diproses</option>
            <option value="ready">Siap</option>
            <option value="completed">Selesai</option>
            <option value="cancelled">Dibatalkan</option>
        </select>
    </div>

    <!-- Orders List -->
    <div class="space-y-4">
        @forelse ($orders as $order)
            <div wire:key="order-{{ $order->id }}" class="bg-white rounded-xl border border-zinc-200/80 p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-sm font-semibold text-zinc-900">{{ $order->order_code }}</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $order->order_type === 'dine_in' ? 'bg-zinc-900 text-white' : ($order->order_type === 'delivery' ? 'bg-indigo-100 text-indigo-800' : 'bg-sky-100 text-sky-800') }}">
                                {{ $order->type_label }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-zinc-100 text-zinc-700">
                                {{ $order->payment_method_label }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ match($order->status) {
                                    'pending' => 'bg-amber-100 text-amber-800',
                                    'preparing' => 'bg-blue-100 text-blue-800',
                                    'ready' => 'bg-emerald-100 text-emerald-800',
                                    'completed' => 'bg-zinc-100 text-zinc-600',
                                    'cancelled' => 'bg-rose-100 text-rose-700',
                                    default => 'bg-zinc-100 text-zinc-700'
                                } }}">
                                {{ $order->status_label }}
                            </span>
                        </div>
                        <p class="text-sm text-zinc-800 font-medium">
                            {{ $order->customer_name }}
                            @if ($order->customer_email)
                                <span class="ml-2 text-xs font-normal text-zinc-500">{{ $order->customer_email }}</span>
                            @endif
                            @if ($order->customer_phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer_phone) }}" target="_blank" class="ml-2 text-xs text-emerald-700 underline">
                                    {{ $order->customer_phone }}
                                </a>
                            @endif
                        </p>
                        @if ($order->delivery_address)
                            <p class="text-xs text-zinc-500">Alamat: {{ $order->delivery_address }}</p>
                        @endif
                        @if ($order->notes)
                            <p class="text-xs text-amber-700">Catatan: "{{ $order->notes }}"</p>
                        @endif
                    </div>

                    <div class="text-left sm:text-right shrink-0">
                        <p class="text-base font-bold tabular-nums text-zinc-900">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-zinc-400">{{ $order->created_at?->diffForHumans() }}</p>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="rounded-lg bg-zinc-50 border border-zinc-100 px-4 py-2.5 divide-y divide-zinc-200/60 text-xs">
                    @foreach ($order->items as $item)
                        <div class="py-1.5 flex items-center justify-between gap-2">
                            <span class="text-zinc-700 font-medium">{{ $item->menu_name }} <span class="text-zinc-400">&times;{{ $item->quantity }}</span></span>
                            <span class="tabular-nums text-zinc-900 font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Quick Status Actions -->
                <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
                    @if ($order->status === 'pending')
                        <button type="button" wire:click="updateStatus({{ $order->id }}, 'preparing')" class="px-3 py-1.5 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition">
                            Proses Pesanan
                        </button>
                    @endif
                    @if ($order->status === 'preparing')
                        <button type="button" wire:click="updateStatus({{ $order->id }}, 'ready')" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700 transition">
                            Tandai Siap
                        </button>
                    @endif
                    @if (in_array($order->status, ['preparing', 'ready']))
                        <button type="button" wire:click="updateStatus({{ $order->id }}, 'completed')" class="px-3 py-1.5 rounded-lg border border-zinc-200 text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition">
                            Selesai
                        </button>
                    @endif
                    @if (in_array($order->status, ['pending', 'preparing']))
                        <button type="button" wire:click="updateStatus({{ $order->id }}, 'cancelled')" wire:confirm="Batalkan pesanan {{ $order->order_code }}?" class="px-3 py-1.5 rounded-lg text-rose-600 text-xs font-medium hover:bg-rose-50 transition">
                            Batalkan
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-zinc-200/80 p-10 text-center text-sm text-zinc-400">
                Belum ada pesanan masuk.
            </div>
        @endforelse
    </div>
</div>
