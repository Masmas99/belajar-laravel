<?php

namespace App\Livewire;

use App\Mail\OrderReceiptMail;
use App\Models\CafeSetting;
use App\Models\CafeTable;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class OrderDetail extends Component
{
    public const DELIVERY_FEE = 10000;

    /** @var array<int, int> [menu_id => quantity] */
    public array $cart = [];

    public bool $isTableMode = false;

    public bool $showQuickAddMenu = false;

    public string $quickAddSearch = '';

    public string $order_type = Order::TYPE_GENERAL;

    public string $payment_method = Order::PAYMENT_QRIS;

    public string $table_number = '';

    public string $customer_name = '';

    public string $customer_email = '';

    public string $customer_phone = '';

    public string $delivery_address = '';

    public string $notes = '';

    public ?int $lastOrderId = null;

    public bool $receiptEmailSent = false;

    public function mount(): void
    {
        $this->cart = session('cafe_cart', []);

        $savedTable = trim((string) session('cafe_table', ''));
        if ($savedTable !== '') {
            $this->isTableMode = true;
            $this->order_type = Order::TYPE_DINE_IN;
            $this->table_number = $savedTable;
        } else {
            $this->isTableMode = false;
            $this->order_type = Order::TYPE_GENERAL;
            $this->table_number = '';
        }
    }

    public function addToCart(int $menuId): void
    {
        $menu = Menu::find($menuId);
        if (! $menu || ! $menu->is_available) {
            return;
        }

        $this->cart[$menuId] = ($this->cart[$menuId] ?? 0) + 1;
        session(['cafe_cart' => $this->cart]);
    }

    public function incrementCart(int $menuId): void
    {
        $this->addToCart($menuId);
    }

    public function decrementCart(int $menuId): void
    {
        if (! isset($this->cart[$menuId])) {
            return;
        }

        if ($this->cart[$menuId] <= 1) {
            unset($this->cart[$menuId]);
        } else {
            $this->cart[$menuId]--;
        }

        session(['cafe_cart' => $this->cart]);
    }

    public function clearCart(): void
    {
        $this->cart = [];
        session()->forget('cafe_cart');
    }

    public function toggleQuickAddMenu(): void
    {
        $this->showQuickAddMenu = ! $this->showQuickAddMenu;
        if (! $this->showQuickAddMenu) {
            $this->quickAddSearch = '';
        }
    }

    public function setOrderType(string $type): void
    {
        if (! $this->isTableMode) {
            return;
        }

        if (! in_array($type, [Order::TYPE_DINE_IN, Order::TYPE_PICKUP, Order::TYPE_DELIVERY], true)) {
            return;
        }

        $this->order_type = $type;
        $this->resetValidation();
    }

    public function setPaymentMethod(string $method): void
    {
        if (! in_array($method, [Order::PAYMENT_QRIS, Order::PAYMENT_COD], true)) {
            return;
        }

        $this->payment_method = $method;
        $this->resetValidation('payment_method');
    }

    public function placeOrder(): void
    {
        if (empty($this->cart)) {
            $this->addError('cart', 'Keranjang belanja masih kosong.');

            return;
        }

        if (! $this->isTableMode) {
            $this->order_type = Order::TYPE_GENERAL;
            $this->table_number = '';
        }

        $rules = [
            'order_type' => ['required', Rule::in([Order::TYPE_GENERAL, Order::TYPE_DINE_IN, Order::TYPE_PICKUP, Order::TYPE_DELIVERY])],
            'payment_method' => ['required', Rule::in([Order::PAYMENT_QRIS, Order::PAYMENT_COD])],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];

        if ($this->isTableMode) {
            if ($this->order_type === Order::TYPE_DINE_IN) {
                $rules['table_number'] = ['required', 'string', 'max:20'];
                $rules['customer_phone'] = ['nullable', 'string', 'max:30'];
            } elseif ($this->order_type === Order::TYPE_PICKUP) {
                $rules['customer_phone'] = ['required', 'string', 'max:30'];
            } else {
                $rules['customer_phone'] = ['required', 'string', 'max:30'];
                $rules['delivery_address'] = ['required', 'string', 'max:500'];
            }
        }

        $validated = $this->validate($rules, [
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'customer_email.required' => 'Alamat Gmail wajib diisi untuk pengiriman struk.',
            'customer_email.email' => 'Format alamat email tidak valid.',
            'table_number.required' => 'Nomor meja wajib diisi untuk pesan di meja.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi untuk metode ini.',
            'delivery_address.required' => 'Alamat lengkap pengiriman wajib diisi untuk pesan antar.',
        ]);

        $menus = Menu::whereIn('id', array_keys($this->cart))->get()->keyBy('id');
        $itemsData = [];
        $subtotalAmount = 0;

        foreach ($this->cart as $menuId => $qty) {
            $menu = $menus->get($menuId);
            if (! $menu || ! $menu->is_available || $qty < 1) {
                continue;
            }

            $unitPrice = $menu->effective_price;
            $subtotal = $unitPrice * $qty;
            $subtotalAmount += $subtotal;

            $itemsData[] = [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'unit_price' => $unitPrice,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        if (empty($itemsData)) {
            $this->addError('cart', 'Menu di keranjang sudah habis atau tidak tersedia.');

            return;
        }

        $deliveryFee = ($this->isTableMode && $validated['order_type'] === Order::TYPE_DELIVERY) ? self::DELIVERY_FEE : 0;
        $grandTotal = $subtotalAmount + $deliveryFee;

        $order = DB::transaction(function () use ($validated, $itemsData, $deliveryFee, $grandTotal) {
            $code = 'ORD-'.now()->format('ymd').'-'.strtoupper(Str::random(4));

            $order = Order::create([
                'order_code' => $code,
                'order_type' => $validated['order_type'],
                'payment_method' => $validated['payment_method'],
                'table_number' => ($this->isTableMode && $validated['order_type'] === Order::TYPE_DINE_IN) ? trim($validated['table_number']) : null,
                'customer_name' => trim($validated['customer_name']),
                'customer_email' => trim($validated['customer_email']),
                'customer_phone' => isset($validated['customer_phone']) && trim($validated['customer_phone']) !== ''
                    ? trim($validated['customer_phone'])
                    : null,
                'delivery_address' => ($this->isTableMode && $validated['order_type'] === Order::TYPE_DELIVERY) ? trim($validated['delivery_address']) : null,
                'notes' => isset($validated['notes']) && trim($validated['notes']) !== '' ? trim($validated['notes']) : null,
                'delivery_fee' => $deliveryFee,
                'total_amount' => $grandTotal,
                'status' => Order::STATUS_PENDING,
            ]);

            $order->items()->createMany($itemsData);

            return $order;
        });

        $this->receiptEmailSent = false;
        try {
            Mail::to($order->customer_email)->send(new OrderReceiptMail($order->load('items'), CafeSetting::current()));
            $this->receiptEmailSent = true;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email struk pesanan: '.$e->getMessage(), [
                'order_id' => $order->id,
                'email' => $order->customer_email,
            ]);
        }

        $this->lastOrderId = $order->id;
        $this->cart = [];
        $this->notes = '';
        $this->showQuickAddMenu = false;
        session()->forget('cafe_cart');
    }

    public function getQuickAddMenusProperty()
    {
        if (! $this->showQuickAddMenu) {
            return collect();
        }

        return Menu::where('is_available', true)
            ->when($this->quickAddSearch !== '', function ($query) {
                $query->where('name', 'like', '%'.$this->quickAddSearch.'%');
            })
            ->orderByDesc('is_best_seller')
            ->orderBy('name')
            ->take(12)
            ->get();
    }

    public function getCartItemsProperty()
    {
        if (empty($this->cart)) {
            return collect();
        }

        $menus = Menu::whereIn('id', array_keys($this->cart))->get()->keyBy('id');

        return collect($this->cart)
            ->map(function (int $qty, int $menuId) use ($menus) {
                $menu = $menus->get($menuId);
                if (! $menu) {
                    return null;
                }

                return (object) [
                    'menu' => $menu,
                    'quantity' => $qty,
                    'unit_price' => $menu->effective_price,
                    'subtotal' => $menu->effective_price * $qty,
                ];
            })
            ->filter()
            ->values();
    }

    public function getCartCountProperty(): int
    {
        return array_sum($this->cart);
    }

    public function getCartSubtotalProperty(): int
    {
        return (int) $this->cartItems->sum('subtotal');
    }

    public function getDeliveryFeeProperty(): int
    {
        return $this->isTableMode && $this->order_type === Order::TYPE_DELIVERY && $this->cartCount > 0
            ? self::DELIVERY_FEE
            : 0;
    }

    public function getCartTotalProperty(): int
    {
        return $this->cartSubtotal + $this->deliveryFee;
    }

    public function getLastOrderProperty(): ?Order
    {
        if (! $this->lastOrderId) {
            return null;
        }

        return Order::with('items')->find($this->lastOrderId);
    }

    public function getWhatsappConfirmUrlProperty(): ?string
    {
        $order = $this->lastOrder;
        $setting = CafeSetting::current();

        if (! $order || ! $setting->whatsapp_number) {
            return null;
        }

        $phone = preg_replace('/[^0-9]/', '', $setting->whatsapp_number);
        if (! $phone) {
            return null;
        }

        $lines = [
            "Halo *{$setting->cafe_name}*, saya baru membuat pesanan:",
            "Kode: *{$order->order_code}*",
            "Tipe: *{$order->type_label}*",
            "Pembayaran: *{$order->payment_method_label}*",
            "Nama: {$order->customer_name}",
        ];

        if ($order->customer_email) {
            $lines[] = "Email Struk: {$order->customer_email}";
        }

        if ($order->delivery_address) {
            $lines[] = "Alamat: {$order->delivery_address}";
        }

        $lines[] = '';
        $lines[] = '*Daftar Pesanan:*';
        foreach ($order->items as $item) {
            $lines[] = "- {$item->menu_name} x{$item->quantity} (Rp ".number_format($item->subtotal, 0, ',', '.').')';
        }
        $lines[] = '';
        if ($order->delivery_fee > 0) {
            $lines[] = 'Ongkos Kirim: Rp '.number_format($order->delivery_fee, 0, ',', '.');
        }
        $lines[] = '*Total: Rp '.number_format($order->total_amount, 0, ',', '.').'*';

        if ($order->notes) {
            $lines[] = "Catatan: {$order->notes}";
        }

        return 'https://wa.me/'.$phone.'?text='.rawurlencode(implode("\n", $lines));
    }

    public function render()
    {
        $setting = CafeSetting::current();

        return view('pages.landing.order-detail', [
            'setting' => $setting,
            'activeTables' => CafeTable::where('is_active', true)->orderBy('table_number')->get(),
        ])->title('Detail Pesanan — '.$setting->cafe_name);
    }
}
