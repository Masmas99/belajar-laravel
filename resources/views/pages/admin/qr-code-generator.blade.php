<div
    class="max-w-5xl mx-auto space-y-6"
    x-data="{
        downloadPng() {
            const svgEl = this.$refs.qrContainer.querySelector('svg');
            if (!svgEl) return;
            const svgData = new XMLSerializer().serializeToString(svgEl);
            const svgBlob = new Blob([svgData], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(svgBlob);
            const img = new Image();
            img.onload = () => {
                const padding = 48;
                const headerH = 56;
                const footerH = 44;
                const canvas = document.createElement('canvas');
                canvas.width = img.width + padding * 2;
                canvas.height = img.height + padding * 2 + headerH + footerH;
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                ctx.fillStyle = '#18181b';
                ctx.font = '600 20px sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(@js($setting->cafe_name), canvas.width / 2, 42);

                ctx.drawImage(img, padding, headerH + 12);

                ctx.fillStyle = '#52525b';
                ctx.font = '500 15px sans-serif';
                const label = @js($mode === 'table' && trim($tableNumber) !== '' ? 'Meja ' . trim($tableNumber) . ' • Scan untuk Menu' : 'Scan untuk melihat Menu Digital');
                ctx.fillText(label, canvas.width / 2, canvas.height - 24);

                URL.revokeObjectURL(url);
                const link = document.createElement('a');
                const suffix = @js($mode === 'table' && trim($tableNumber) !== '' ? '-meja-' . trim($tableNumber) : '');
                link.download = 'qr-menu' + suffix + '.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            };
            img.src = url;
        },
        downloadSvg() {
            const svgEl = this.$refs.qrContainer.querySelector('svg');
            if (!svgEl) return;
            const svgData = new XMLSerializer().serializeToString(svgEl);
            const blob = new Blob([svgData], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            const suffix = @js($mode === 'table' && trim($tableNumber) !== '' ? '-meja-' . trim($tableNumber) : '');
            link.download = 'qr-menu' + suffix + '.svg';
            link.href = url;
            link.click();
            URL.revokeObjectURL(url);
        }
    }"
>
    <x-slot name="header">
        <h2 class="font-semibold text-base text-zinc-900 tracking-tight">
            Generator QR Code
        </h2>
    </x-slot>

    <div>
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900">QR Code Menu Digital</h1>
        <p class="text-sm text-zinc-500 mt-0.5">Buat dan unduh QR Code dinamis untuk umum atau spesifik per nomor meja.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Configuration Panel -->
        <div class="bg-white rounded-xl border border-zinc-200/80 p-6 space-y-5 print:hidden">
            <div>
                <label class="block text-xs font-medium uppercase tracking-wider text-zinc-400 mb-2">
                    Tipe QR Code
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <button
                        type="button"
                        wire:click="$set('mode', 'general')"
                        class="px-4 py-2.5 rounded-lg border text-sm font-medium transition {{ $mode === 'general' ? 'border-zinc-900 bg-zinc-900 text-white' : 'border-zinc-200 text-zinc-700 hover:bg-zinc-50' }}"
                    >
                        QR Umum
                    </button>
                    <button
                        type="button"
                        wire:click="$set('mode', 'table')"
                        class="px-4 py-2.5 rounded-lg border text-sm font-medium transition {{ $mode === 'table' ? 'border-zinc-900 bg-zinc-900 text-white' : 'border-zinc-200 text-zinc-700 hover:bg-zinc-50' }}"
                    >
                        QR Per Meja
                    </button>
                </div>
            </div>

            @if ($mode === 'table')
                <div class="space-y-2.5">
                    @if ($tables->isNotEmpty())
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Pilih Meja Terdaftar</label>
                            <select
                                wire:model.live="tableNumber"
                                class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                            >
                                @foreach ($tables as $t)
                                    <option value="{{ $t->table_number }}">{{ $t->display_label }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Atau Ketik Nomor Meja Manual</label>
                        <input
                            type="text"
                            wire:model.live="tableNumber"
                            placeholder="Contoh: 05"
                            class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                        />
                    </div>
                </div>
            @endif

            <div>
                <label class="block text-xs font-medium text-zinc-700 mb-1">URL Tujuan</label>
                <div class="flex items-center gap-2">
                    <input
                        type="text"
                        readonly
                        value="{{ $this->targetUrl }}"
                        class="w-full rounded-lg border-zinc-200 bg-zinc-50 text-xs font-mono text-zinc-600"
                    />
                    <a
                        href="{{ $this->targetUrl }}"
                        target="_blank"
                        class="shrink-0 px-3 py-2 rounded-lg border border-zinc-200 text-xs font-medium text-zinc-700 hover:bg-zinc-50 transition"
                    >
                        Buka
                    </a>
                </div>
            </div>

            <div class="pt-2 flex flex-wrap gap-2.5">
                <button
                    type="button"
                    @click="downloadPng()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition"
                >
                    Unduh PNG
                </button>
                <button
                    type="button"
                    @click="downloadSvg()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-zinc-200 text-zinc-700 text-sm font-medium hover:bg-zinc-50 transition"
                >
                    Unduh SVG
                </button>
                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-zinc-200 text-zinc-700 text-sm font-medium hover:bg-zinc-50 transition"
                >
                    Cetak / PDF
                </button>
            </div>
        </div>

        <!-- Printable QR Preview Card -->
        <div class="bg-white rounded-xl border border-zinc-200/80 p-8 flex flex-col items-center justify-center text-center">
            <p class="text-xs font-medium uppercase tracking-widest text-zinc-400">Scan Menu Digital</p>
            <h3 class="mt-1 text-lg font-semibold text-zinc-900">{{ $setting->cafe_name }}</h3>

            @if ($mode === 'table' && trim($tableNumber) !== '')
                <span class="mt-2 inline-flex items-center px-3 py-0.5 rounded-full bg-zinc-900 text-white text-xs font-medium">
                    Meja {{ trim($tableNumber) }}
                </span>
            @endif

            <div x-ref="qrContainer" class="mt-6 p-4 rounded-xl border border-zinc-200 bg-white inline-block">
                {!! $this->qrSvg !!}
            </div>

            <p class="mt-5 text-xs text-zinc-500">Arahkan kamera ponsel ke QR Code untuk melihat menu.</p>
            @if ($setting->wifi_info)
                <p class="mt-1 text-xs text-zinc-400">Wi-Fi: {{ $setting->wifi_info }}</p>
            @endif
        </div>
    </div>
</div>
