@php
    $backMenuUrl = $isTableMode && trim($table_number) !== ''
        ? route('public.menu', ['meja' => trim($table_number)])
        : route('public.menu');
@endphp

<div class="min-h-screen bg-[#FAF6F1] max-w-2xl mx-auto shadow-sm border-x border-zinc-200/70 pb-12">
    <!-- Sticky Header -->
    <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-sm border-b border-zinc-200/80 px-5 py-4 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <a
                href="{{ $backMenuUrl }}"
                class="p-1.5 -ml-1.5 rounded-lg text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition"
                aria-label="Kembali ke menu"
            >
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base font-semibold text-zinc-900 leading-tight">Detail Pesanan</h1>
                <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $setting->cafe_name }}</p>
            </div>
        </div>

        @if ($isTableMode && trim($table_number) !== '')
            <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full bg-[#6B3E26] text-white text-xs font-medium">
                Meja {{ trim($table_number) }}
            </span>
        @endif
    </header>

    @if ($this->lastOrder)
        @php $receipt = $this->lastOrder; @endphp
        <!-- Struk & Status Pesanan Real-Time -->
        <div wire:poll.15s class="p-5 space-y-5">
            <div class="bg-white rounded-2xl border border-zinc-200/80 p-6 space-y-5">
                <div class="text-center">
                    <div class="mx-auto size-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <h2 class="mt-3 text-base font-semibold text-zinc-900">
                        {{ $receipt->payment_method === 'qris' ? 'Pesanan Dibuat — Selesaikan Pembayaran QRIS' : 'Pesanan Terkirim!' }}
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Kode: <span class="font-mono font-semibold text-zinc-900">{{ $receipt->order_code }}</span>
                    </p>
                </div>

                @if ($receipt->customer_email)
                    <div class="rounded-xl px-3.5 py-2.5 text-xs {{ $receiptEmailSent ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : 'bg-zinc-100 text-zinc-600' }}">
                        @if ($receiptEmailSent)
                            Struk pesanan telah dikirim ke <span class="font-semibold">{{ $receipt->customer_email }}</span>.
                        @else
                            Email struk tercatat untuk <span class="font-semibold">{{ $receipt->customer_email }}</span>.
                        @endif
                    </div>
                @endif

                <div class="rounded-xl bg-zinc-50 border border-zinc-200/80 p-4 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status</span>
                        <span class="font-semibold text-emerald-700">{{ $receipt->status_label }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tipe</span>
                        <span class="font-medium text-zinc-900">{{ $receipt->type_label }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Pembayaran</span>
                        <span class="font-medium text-zinc-900">{{ $receipt->payment_method_label }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Pemesan</span>
                        <span class="font-medium text-zinc-900">{{ $receipt->customer_name }}</span>
                    </div>
                    @if ($receipt->customer_email)
                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500 shrink-0">Gmail Struk</span>
                            <span class="font-medium text-zinc-900 truncate">{{ $receipt->customer_email }}</span>
                        </div>
                    @endif
                    @if ($receipt->delivery_address)
                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500 shrink-0">Alamat</span>
                            <span class="font-medium text-zinc-900 text-right">{{ $receipt->delivery_address }}</span>
                        </div>
                    @endif
                </div>

                <div class="divide-y divide-zinc-100 text-xs">
                    @foreach ($receipt->items as $item)
                        <div class="py-2 flex justify-between gap-2">
                            <span class="text-zinc-700">{{ $item->menu_name }} &times;{{ $item->quantity }}</span>
                            <span class="font-medium tabular-nums text-zinc-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    @if ($receipt->delivery_fee > 0)
                        <div class="py-2 flex justify-between gap-2 text-gray-500">
                            <span>Ongkos Kirim</span>
                            <span class="font-medium tabular-nums text-zinc-900">Rp {{ number_format($receipt->delivery_fee, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>

                <div class="flex justify-between pt-3 border-t border-zinc-100 text-sm font-bold tabular-nums">
                    <span>Total</span>
                    <span>Rp {{ number_format($receipt->total_amount, 0, ',', '.') }}</span>
                </div>

                <div class="flex flex-col gap-2.5 pt-1">
                    @if ($this->whatsappConfirmUrl)
                        <a
                            href="{{ $this->whatsappConfirmUrl }}"
                            target="_blank"
                            class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-semibold text-center hover:bg-emerald-700 transition"
                        >
                            Konfirmasi via WhatsApp Kafe
                        </a>
                    @endif
                    <a
                        href="{{ $backMenuUrl }}"
                        class="w-full py-2.5 rounded-xl border border-zinc-200 text-zinc-700 text-xs font-medium text-center hover:bg-zinc-50 transition"
                    >
                        Kembali ke Menu
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Form Detail Pesanan & Checkout -->
        <form wire:submit="placeOrder" class="p-5 space-y-5">
            @error('cart')
                <div class="p-3 rounded-lg bg-rose-50 text-rose-700 text-xs">{{ $message }}</div>
            @enderror

            <!-- 1. Detail Pesanan / Item Dipilih + Tambah Menu -->
            <section class="bg-white rounded-2xl border border-zinc-200/80 p-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Detail Pesanan</span>
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            wire:click="toggleQuickAddMenu"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-zinc-900 hover:text-zinc-600 transition"
                        >
                            {{ $showQuickAddMenu ? 'Tutup Pilihan' : '+ Tambah Menu' }}
                        </button>
                        @if ($this->cartCount > 0)
                            <button type="button" wire:click="clearCart" class="text-xs font-medium text-rose-600 hover:text-rose-700">
                                Kosongkan
                            </button>
                        @endif
                    </div>
                </div>

                @if ($showQuickAddMenu)
                    <div class="rounded-xl border border-zinc-200 bg-zinc-50/80 p-3 space-y-2.5">
                        <input
                            type="text"
                            wire:model.live.debounce.200ms="quickAddSearch"
                            placeholder="Cari menu untuk ditambahkan..."
                            class="w-full rounded-lg border-zinc-200 bg-white text-xs py-1.5 px-3 focus:border-[#6B3E26] focus:ring-zinc-900"
                        />
                        <div class="max-h-48 overflow-y-auto divide-y divide-zinc-200/70">
                            @forelse ($this->quickAddMenus as $qMenu)
                                <div wire:key="qadd-{{ $qMenu->id }}" class="py-2 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-xs font-medium text-zinc-900 truncate">{{ $qMenu->name }}</p>
                                        <p class="text-[11px] text-gray-500 tabular-nums">Rp {{ number_format($qMenu->effective_price, 0, ',', '.') }}</p>
                                    </div>
                                    <button
                                        type="button"
                                        wire:click="addToCart({{ $qMenu->id }})"
                                        class="shrink-0 px-2.5 py-1 rounded-md bg-[#6B3E26] text-white text-[11px] font-medium hover:bg-[#56311D] transition"
                                    >
                                        + Tambah
                                    </button>
                                </div>
                            @empty
                                <p class="py-3 text-center text-xs text-gray-500">Menu tidak ditemukan.</p>
                            @endforelse
                        </div>
                    </div>
                @endif

                @if ($this->cartItems->isNotEmpty())
                    <div class="divide-y divide-zinc-100">
                        @foreach ($this->cartItems as $item)
                            <div wire:key="detail-item-{{ $item->menu->id }}" class="py-2.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-zinc-900 truncate">{{ $item->menu->name }}</p>
                                    <p class="text-xs text-gray-500 tabular-nums">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                </div>
                                <div class="inline-flex items-center gap-2 shrink-0">
                                    <button
                                        type="button"
                                        wire:click="decrementCart({{ $item->menu->id }})"
                                        title="{{ $item->quantity === 1 ? 'Hapus item' : 'Kurangi jumlah' }}"
                                        class="size-7 rounded-md border border-zinc-200 text-xs font-semibold text-zinc-700 hover:bg-zinc-100 flex items-center justify-center transition"
                                    >
                                        &minus;
                                    </button>
                                    <span class="text-xs font-semibold tabular-nums w-4 text-center">{{ $item->quantity }}</span>
                                    <button
                                        type="button"
                                        wire:click="incrementCart({{ $item->menu->id }})"
                                        class="size-7 rounded-md bg-[#6B3E26] text-white text-xs font-semibold hover:bg-[#56311D] flex items-center justify-center transition"
                                    >
                                        +
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-zinc-200 py-6 text-center space-y-2">
                        <p class="text-xs text-gray-500">Keranjang Anda masih kosong.</p>
                        <div class="flex items-center justify-center gap-3">
                            <button
                                type="button"
                                wire:click="toggleQuickAddMenu"
                                class="text-xs font-semibold text-zinc-900 underline underline-offset-2"
                            >
                                + Tambah menu di sini
                            </button>
                            <span class="text-zinc-300">|</span>
                            <a href="{{ $backMenuUrl }}" class="text-xs text-gray-500 hover:text-zinc-900">
                                Lihat katalog
                            </a>
                        </div>
                    </div>
                @endif
            </section>

            <!-- 2. Data Pemesan (QR Umum tanpa metode/meja; QR Meja dengan pilihan metode & meja) -->
            <section class="bg-white rounded-2xl border border-zinc-200/80 p-4 space-y-4">
                @if ($isTableMode)
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">
                            Metode Pemesanan
                        </label>
                        <div class="grid grid-cols-3 gap-2">
                            <button
                                type="button"
                                wire:click="setOrderType('dine_in')"
                                class="px-2.5 py-2.5 rounded-xl border text-xs font-medium text-center transition {{ $order_type === 'dine_in' ? 'border-[#6B3E26] bg-[#6B3E26] text-white' : 'border-zinc-200 text-zinc-700 hover:bg-zinc-50' }}"
                            >
                                Di Meja
                            </button>
                            <button
                                type="button"
                                wire:click="setOrderType('pickup')"
                                class="px-2.5 py-2.5 rounded-xl border text-xs font-medium text-center transition {{ $order_type === 'pickup' ? 'border-[#6B3E26] bg-[#6B3E26] text-white' : 'border-zinc-200 text-zinc-700 hover:bg-zinc-50' }}"
                            >
                                Ambil Sendiri
                            </button>
                            <button
                                type="button"
                                wire:click="setOrderType('delivery')"
                                class="px-2.5 py-2.5 rounded-xl border text-xs font-medium text-center transition {{ $order_type === 'delivery' ? 'border-[#6B3E26] bg-[#6B3E26] text-white' : 'border-zinc-200 text-zinc-700 hover:bg-zinc-50' }}"
                            >
                                Pesan Antar
                            </button>
                        </div>
                    </div>
                @else
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Data Pemesan
                    </p>
                @endif

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">
                            Nama Pemesan <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            wire:model="customer_name"
                            placeholder="Nama Anda"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-[#6B3E26] focus:ring-zinc-900"
                        />
                        @error('customer_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">
                            Alamat Gmail (untuk kirim struk) <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="email"
                            wire:model="customer_email"
                            placeholder="contoh@gmail.com"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-[#6B3E26] focus:ring-zinc-900"
                        />
                        <p class="mt-1 text-[11px] text-gray-500">Struk pesanan akan dikirim otomatis ke alamat Gmail ini.</p>
                        @error('customer_email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    @if ($isTableMode && $order_type === 'dine_in')
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">
                                Nomor Meja <span class="text-red-500">*</span>
                            </label>
                            @if ($activeTables->isNotEmpty())
                                <select
                                    wire:model="table_number"
                                    class="w-full rounded-lg border-zinc-300 text-sm focus:border-[#6B3E26] focus:ring-zinc-900"
                                >
                                    <option value="">Pilih nomor meja...</option>
                                    @foreach ($activeTables as $t)
                                        <option value="{{ $t->table_number }}">{{ $t->display_label }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input
                                    type="text"
                                    wire:model="table_number"
                                    placeholder="Contoh: 05"
                                    class="w-full rounded-lg border-zinc-300 text-sm focus:border-[#6B3E26] focus:ring-zinc-900"
                                />
                            @endif
                            @error('table_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    @if ($isTableMode && ($order_type === 'pickup' || $order_type === 'delivery'))
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">
                                Nomor WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                wire:model="customer_phone"
                                placeholder="Contoh: 08123456789"
                                class="w-full rounded-lg border-zinc-300 text-sm focus:border-[#6B3E26] focus:ring-zinc-900"
                            />
                            @error('customer_phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    @if ($isTableMode && $order_type === 'delivery')
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">
                                Alamat Lengkap Pengiriman <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                wire:model="delivery_address"
                                rows="2"
                                placeholder="Jl. Merdeka No. 10, patokan dekat..."
                                class="w-full rounded-lg border-zinc-300 text-sm focus:border-[#6B3E26] focus:ring-zinc-900"
                            ></textarea>
                            @error('delivery_address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">
                            Catatan Pesanan (Opsional)
                        </label>
                        <input
                            type="text"
                            wire:model="notes"
                            placeholder="Contoh: less sugar, es dipisah"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-[#6B3E26] focus:ring-zinc-900"
                        />
                    </div>
                </div>
            </section>

            <!-- 3. Metode Pembayaran & Ringkasan Total -->
            <section class="bg-white rounded-2xl border border-zinc-200/80 p-4 space-y-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">
                        Metode Pembayaran
                    </label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button
                            type="button"
                            wire:click="setPaymentMethod('qris')"
                            class="p-3 rounded-xl border text-left transition {{ $payment_method === 'qris' ? 'border-[#6B3E26] bg-[#6B3E26] text-white' : 'border-zinc-200 text-zinc-800 hover:bg-zinc-50' }}"
                        >
                            <p class="text-xs font-semibold">QRIS</p>
                            <p class="text-[11px] mt-0.5 {{ $payment_method === 'qris' ? 'text-zinc-300' : 'text-gray-500' }}">
                                Scan & bayar instan
                            </p>
                        </button>

                        <button
                            type="button"
                            wire:click="setPaymentMethod('cod')"
                            class="p-3 rounded-xl border text-left transition {{ $payment_method === 'cod' ? 'border-[#6B3E26] bg-[#6B3E26] text-white' : 'border-zinc-200 text-zinc-800 hover:bg-zinc-50' }}"
                        >
                            <p class="text-xs font-semibold">COD (Bayar di Tempat)</p>
                            <p class="text-[11px] mt-0.5 {{ $payment_method === 'cod' ? 'text-zinc-300' : 'text-gray-500' }}">
                                Bayar tunai saat diterima
                            </p>
                        </button>
                    </div>
                    @error('payment_method') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="pt-3 border-t border-zinc-100 space-y-3">
                    <div class="space-y-1.5 text-xs">
                        <div class="flex items-center justify-between text-gray-500">
                            <span>Subtotal</span>
                            <span class="tabular-nums font-medium text-zinc-700">
                                Rp {{ number_format($this->cartSubtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        @if ($isTableMode && $order_type === 'delivery')
                            <div class="flex items-center justify-between text-gray-500">
                                <span>Ongkos Kirim</span>
                                <span class="tabular-nums font-medium text-zinc-700">
                                    Rp {{ number_format($this->deliveryFee, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-2 border-t border-zinc-100 text-sm">
                            <span class="font-medium text-zinc-900">Total Pembayaran</span>
                            <span class="text-base font-bold tabular-nums text-zinc-900">
                                Rp {{ number_format($this->cartTotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        @if ($this->cartCount === 0) disabled @endif
                        class="w-full py-3 rounded-xl bg-[#6B3E26] text-white text-sm font-semibold hover:bg-[#56311D] disabled:opacity-40 disabled:cursor-not-allowed transition"
                    >
                        {{ $payment_method === 'qris' ? 'Lanjut ke Pembayaran' : 'Kirim Pesanan' }}
                    </button>
                </div>
            </section>
        </form>
    @endif
</div>
