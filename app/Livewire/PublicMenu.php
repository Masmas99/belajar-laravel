<?php

namespace App\Livewire;

use App\Models\CafeSetting;
use App\Models\Category;
use App\Models\Menu;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.public')]
class PublicMenu extends Component
{
    #[Url(as: 'meja')]
    public string $meja = '';

    public string $search = '';

    public string $activeCategory = 'all';

    /** @var array<int, int> [menu_id => quantity] */
    public array $cart = [];

    public function mount(): void
    {
        $this->cart = session('cafe_cart', []);

        if (trim($this->meja) !== '') {
            session(['cafe_table' => trim($this->meja)]);
        } else {
            session()->forget('cafe_table');
        }
    }

    public function selectCategory(string $slug): void
    {
        $this->activeCategory = $slug;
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

    public function getCartCountProperty(): int
    {
        return array_sum($this->cart);
    }

    public function render()
    {
        $setting = CafeSetting::current();

        $categories = Category::with(['menus' => function ($query) {
            $query->when($this->search !== '', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
                ->orderByDesc('is_available')
                ->orderByDesc('is_best_seller')
                ->orderBy('name');
        }])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $filteredCategories = $categories
            ->when($this->activeCategory !== 'all', fn ($col) => $col->where('slug', $this->activeCategory))
            ->filter(fn ($cat) => $cat->menus->isNotEmpty());

        $promoMenus = Menu::with('category')
            ->where('is_promo', true)
            ->where('is_available', true)
            ->latest()
            ->take(6)
            ->get();

        $bestSellerImage = Menu::where('is_best_seller', true)
            ->whereNotNull('image_url')
            ->where('image_url', '!=', '')
            ->orderByDesc('price')
            ->first()?->image_src
            ?? Menu::whereNotNull('image_url')->where('image_url', '!=', '')->first()?->image_src;

        $allMenus = $filteredCategories->flatMap(fn ($cat) => $cat->menus);

        $cartItems = collect();
        if (! empty($this->cart)) {
            $cartMenuMap = Menu::whereIn('id', array_keys($this->cart))->get()->keyBy('id');
            $cartItems = collect($this->cart)
                ->map(function (int $qty, int $menuId) use ($cartMenuMap) {
                    $menu = $cartMenuMap->get($menuId);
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

        return view('pages.landing.public-menu', [
            'setting' => $setting,
            'categories' => $categories,
            'filteredCategories' => $filteredCategories,
            'allMenus' => $allMenus,
            'promoMenus' => $promoMenus,
            'bestSellerImage' => $bestSellerImage,
            'totalMenuCount' => $categories->sum(fn ($c) => $c->menus->count()),
            'cartItems' => $cartItems,
            'cartTotal' => (int) $cartItems->sum('subtotal'),
        ])->title($setting->cafe_name.' — Menu Digital');
    }
}
