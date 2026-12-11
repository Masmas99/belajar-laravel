<div wire:poll.15s class="min-h-screen bg-[#FAF6F1] text-[#3B2314]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 pb-24 lg:pb-8">
        <!-- Top Cafe Header -->
        <header class="bg-white rounded-2xl border border-[#ECE2D8] px-5 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3.5 min-w-0">
                @if ($setting->logo_src)
                    <img src="{{ $setting->logo_src }}" alt="{{ $setting->cafe_name }}" class="size-12 rounded-xl object-cover border border-[#ECE2D8] shrink-0" />
                @else
                    <div class="size-12 rounded-xl bg-[#6B3E26] text-white font-bold text-lg flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($setting->cafe_name, 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-lg font-bold tracking-tight text-[#3B2314] truncate">
                            {{ $setting->cafe_name }}
                        </h1>
                        @if (trim($meja) !== '')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#6B3E26] text-white text-xs font-medium">
                                Meja {{ trim($meja) }}
                            </span>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-0.5 text-xs text-[#8C6D59] mt-0.5">
                        @if ($setting->opening_hours)
                            <span class="inline-flex items-center gap-1">
                                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                {{ $setting->opening_hours }}
                            </span>
                        @endif
                        @if ($setting->address)
                            <span class="truncate">{{ $setting->address }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Search Input -->
            <div class="relative w-full md:flex-1 md:max-w-xl">
                <svg class="size-4 text-[#9A7B67] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    type="text"
                    wire:model.live.debounce.250ms="search"
                    placeholder="Cari kopi, pastry, atau makanan..."
                    class="w-full pl-10 pr-8 py-2 rounded-xl border-[#E5D8CC] bg-[#FAF6F1] text-sm text-[#3B2314] placeholder-[#A48875] focus:bg-white focus:border-[#6B3E26] focus:ring-[#6B3E26]"
                />
                @if ($search !== '')
                    <button
                        type="button"
                        wire:click="$set('search', '')"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#9A7B67] hover:text-[#3B2314]"
                        aria-label="Hapus pencarian"
                    >
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endif
            </div>
        </header>

        <!-- Main Full-Width Landscape Layout -->
        <div class="mt-5 space-y-6">
            <!-- Category Cards Bar (Equal Width, Aligned Full-Width with Header & Search) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-flow-col lg:auto-cols-fr gap-3">
                <button
                    type="button"
                    wire:click="selectCategory('all')"
                    class="w-full rounded-2xl p-3.5 text-left transition border-2 {{ $activeCategory === 'all' ? 'bg-white border-[#6B3E26] text-[#3B2314] shadow-sm' : 'bg-[#6B3E26] border-[#6B3E26] text-white hover:bg-[#5A331F]' }}"
                >
                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $activeCategory === 'all' ? 'bg-[#F3EAE2] text-[#6B3E26]' : 'bg-white/20 text-white' }}">
                        Tersedia
                    </span>
                    <p class="mt-2.5 text-sm font-bold leading-tight truncate">Semua</p>
                    <p class="text-[11px] mt-0.5 {{ $activeCategory === 'all' ? 'text-[#8C6D59]' : 'text-white/75' }}">
                        {{ $totalMenuCount }} item
                    </p>
                </button>

                @foreach ($categories as $category)
                    <button
                        type="button"
                        wire:click="selectCategory('{{ $category->slug }}')"
                        class="w-full rounded-2xl p-3.5 text-left transition border-2 {{ $activeCategory === $category->slug ? 'bg-white border-[#6B3E26] text-[#3B2314] shadow-sm' : 'bg-[#6B3E26] border-[#6B3E26] text-white hover:bg-[#5A331F]' }}"
                    >
                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $activeCategory === $category->slug ? 'bg-[#F3EAE2] text-[#6B3E26]' : 'bg-white/20 text-white' }}">
                            Tersedia
                        </span>
                        <p class="mt-2.5 text-sm font-bold leading-tight truncate">{{ $category->name }}</p>
                        <p class="text-[11px] mt-0.5 {{ $activeCategory === $category->slug ? 'text-[#8C6D59]' : 'text-white/75' }}">
                            {{ $category->menus->count() }} item
                        </p>
                    </button>
                @endforeach
            </div>

            <!-- Promo Hari Ini (Warm Brown Accent Landscape Strip) -->
            @if ($promoMenus->isNotEmpty() && $search === '')
                <section class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#8C6D59]">Promo Hari Ini</h2>
                        <span class="text-[11px] text-[#9A7B67]">Geser &rarr;</span>
                    </div>

                    <div class="flex gap-3.5 overflow-x-auto pb-1 snap-x snap-mandatory">
                        @foreach ($promoMenus as $promo)
                            @php $promoImg = $promo->image_src ?: $bestSellerImage; @endphp
                            <div class="snap-start shrink-0 w-72 bg-white rounded-2xl border border-[#ECE2D8] p-2.5 flex items-center gap-3 shadow-sm">
                                <div class="relative size-20 rounded-xl overflow-hidden bg-[#F3EAE2] shrink-0">
                                    @if ($promoImg)
                                        <img src="{{ $promoImg }}" alt="{{ $promo->name }}" class="size-full object-cover" />
                                    @endif
                                    <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded-md bg-rose-500 text-white text-[9px] font-bold uppercase">
                                        Promo
                                    </span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-xs font-bold text-[#3B2314] truncate">{{ $promo->name }}</h3>
                                    <div class="mt-1 flex items-baseline gap-1.5 tabular-nums">
                                        <span class="text-xs font-bold text-[#6B3E26]">
                                            Rp {{ number_format($promo->effective_price, 0, ',', '.') }}
                                        </span>
                                        @if ($promo->hasActiveDiscount())
                                            <span class="text-[10px] text-[#A48875] line-through">
                                                Rp {{ number_format($promo->price, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </div>
                                    <button
                                        type="button"
                                        wire:click="addToCart({{ $promo->id }})"
                                        class="mt-2 inline-flex items-center px-2.5 py-1 rounded-lg bg-[#6B3E26] text-white text-[11px] font-semibold hover:bg-[#56311D] transition"
                                    >
                                        + Tambah
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Landscape Menu Grid (4 columns on desktop, 2 on mobile) -->
            @if ($allMenus->isNotEmpty())
                <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($allMenus as $menu)
                        @php
                            $qtyInCart = $cart[$menu->id] ?? 0;
                            $menuImg = $menu->image_src ?: $bestSellerImage;
                        @endphp
                        <article
                            wire:key="pub-menu-{{ $menu->id }}"
                            class="bg-white rounded-2xl border border-[#ECE2D8] p-2.5 flex flex-col justify-between shadow-sm hover:shadow-md transition {{ ! $menu->is_available ? 'grayscale opacity-60' : '' }}"
                        >
                            <div>
                                <!-- Landscape Photo -->
                                <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-[#F3EAE2]">
                                    @if ($menuImg)
                                        <img src="{{ $menuImg }}" alt="{{ $menu->name }}" class="size-full object-cover" />
                                    @endif

                                    <!-- Badges -->
                                    <div class="absolute top-2 left-2 flex flex-wrap gap-1">
                                        @if ($menu->is_best_seller && $menu->is_available)
                                            <span class="px-2 py-0.5 rounded-full bg-amber-100/95 text-amber-900 text-[10px] font-bold shadow-sm">
                                                Best Seller
                                            </span>
                                        @endif
                                        @if ($menu->is_promo && $menu->is_available)
                                            <span class="px-2 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-bold shadow-sm">
                                                Promo
                                            </span>
                                        @endif
                                    </div>

                                    @if (! $menu->is_available)
                                        <div class="absolute inset-0 bg-[#3B2314]/55 flex items-center justify-center">
                                            <span class="px-2.5 py-1 rounded-lg bg-white text-[#3B2314] text-[10px] font-bold uppercase tracking-wider">
                                                Sold Out
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Title & Description -->
                                <div class="mt-2.5 px-1">
                                    <h3 class="text-sm font-bold text-[#3B2314] leading-snug line-clamp-1">
                                        {{ $menu->name }}
                                    </h3>
                                    @if ($menu->description)
                                        <p class="mt-0.5 text-[11px] text-[#8C6D59] line-clamp-1">
                                            {{ $menu->description }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Price & Coffee-Brown + Button -->
                            <div class="mt-3 px-1 pb-0.5 flex items-end justify-between gap-2">
                                <div class="tabular-nums leading-tight">
                                    @if ($menu->hasActiveDiscount())
                                        <p class="text-[10px] text-[#A48875] line-through">
                                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                                        </p>
                                        <p class="text-sm font-bold text-[#6B3E26]">
                                            Rp {{ number_format($menu->discount_price, 0, ',', '.') }}
                                        </p>
                                    @else
                                        <p class="text-sm font-bold text-[#6B3E26]">
                                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                                        </p>
                                    @endif
                                </div>

                                @if ($menu->is_available)
                                    @if ($qtyInCart > 0)
                                        <div class="inline-flex items-center gap-1.5 rounded-lg border border-[#E5D8CC] bg-[#FAF6F1] p-0.5">
                                            <button
                                                type="button"
                                                wire:click="decrementCart({{ $menu->id }})"
                                                class="size-6 rounded-md bg-white border border-[#E5D8CC] text-[#6B3E26] font-bold text-xs flex items-center justify-center hover:bg-[#F3EAE2]"
                                            >
                                                &minus;
                                            </button>
                                            <span class="text-xs font-bold tabular-nums w-4 text-center text-[#3B2314]">{{ $qtyInCart }}</span>
                                            <button
                                                type="button"
                                                wire:click="incrementCart({{ $menu->id }})"
                                                class="size-6 rounded-md bg-[#6B3E26] text-white font-bold text-xs flex items-center justify-center hover:bg-[#56311D]"
                                            >
                                                +
                                            </button>
                                        </div>
                                    @else
                                        <button
                                            type="button"
                                            wire:click="addToCart({{ $menu->id }})"
                                            aria-label="Tambah {{ $menu->name }}"
                                            class="size-8 rounded-lg bg-[#6B3E26] text-white font-bold text-base flex items-center justify-center hover:bg-[#56311D] active:scale-95 transition shrink-0"
                                        >
                                            +
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </article>
                    @endforeach
                </section>
            @else
                <div class="py-12 text-center bg-white rounded-2xl border border-[#ECE2D8]">
                    <p class="text-sm font-semibold text-[#3B2314]">Menu tidak ditemukan</p>
                    <p class="text-xs text-[#8C6D59] mt-1">Coba kata kunci lain atau pilih kategori "Semua".</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Floating Cart Icon Button (Direct Link to /detail) -->
    @if ($this->cartCount > 0)
        <div class="fixed bottom-5 right-5 z-30">
            <a
                href="{{ route('public.detail') }}"
                aria-label="Buka detail pesanan"
                title="Detail Pesanan ({{ $this->cartCount }} item)"
                class="relative size-14 rounded-full bg-[#6B3E26] text-white shadow-lg hover:bg-[#56311D] active:scale-95 flex items-center justify-center transition"
            >
                <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
                <span class="absolute -top-1 -right-1 min-w-[22px] h-[22px] px-1 rounded-full bg-rose-500 text-white text-[11px] font-bold tabular-nums flex items-center justify-center ring-2 ring-white">
                    {{ $this->cartCount }}
                </span>
            </a>
        </div>
    @endif
</div>
