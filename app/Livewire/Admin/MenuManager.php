<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class MenuManager extends Component
{
    use WithFileUploads;

    public string $search = '';

    public string $filterCategory = '';

    public string $filterAvailability = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public ?int $category_id = null;

    public string $price = '';

    public string $discount_price = '';

    public bool $is_available = true;

    public bool $is_best_seller = false;

    public bool $is_promo = false;

    public $photo = null;

    public ?string $existingImage = null;

    public function openCreate(): void
    {
        $this->authorizeAdmin();
        $this->resetForm();
        $this->category_id = Category::orderBy('sort_order')->value('id');
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorizeAdmin();
        $menu = Menu::findOrFail($id);
        $this->editingId = $menu->id;
        $this->name = $menu->name;
        $this->description = (string) ($menu->description ?? '');
        $this->category_id = $menu->category_id;
        $this->price = (string) $menu->price;
        $this->discount_price = $menu->discount_price ? (string) $menu->discount_price : '';
        $this->is_available = (bool) $menu->is_available;
        $this->is_best_seller = (bool) $menu->is_best_seller;
        $this->is_promo = (bool) $menu->is_promo;
        $this->existingImage = $menu->image_url;
        $this->photo = null;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->authorizeAdmin();

        $validated = $this->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0'],
            'discount_price' => ['nullable', 'integer', 'min:0', 'lt:price'],
            'is_available' => ['boolean'],
            'is_best_seller' => ['boolean'],
            'is_promo' => ['boolean'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ], [
            'discount_price.lt' => 'Harga promo harus lebih rendah dari harga normal.',
        ]);

        $imagePath = $this->existingImage;
        if ($this->photo) {
            if ($this->existingImage && ! str_starts_with($this->existingImage, 'http')) {
                Storage::disk('public')->delete($this->existingImage);
            }
            $imagePath = $this->photo->store('menus', 'public');
        }

        $data = [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?: null,
            'price' => (int) $validated['price'],
            'discount_price' => $validated['discount_price'] !== '' && $validated['discount_price'] !== null
                ? (int) $validated['discount_price']
                : null,
            'image_url' => $imagePath,
            'is_available' => $validated['is_available'],
            'is_best_seller' => $validated['is_best_seller'],
            'is_promo' => $validated['is_promo'] || ($validated['discount_price'] !== '' && $validated['discount_price'] !== null),
        ];

        if ($this->editingId) {
            Menu::findOrFail($this->editingId)->update($data);
            session()->flash('message', 'Menu berhasil diperbarui.');
        } else {
            Menu::create($data);
            session()->flash('message', 'Menu baru berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleAvailable(int $id): void
    {
        abort_unless(auth()->check(), 403);
        $menu = Menu::findOrFail($id);
        $menu->update(['is_available' => ! $menu->is_available]);
    }

    public function toggleBestSeller(int $id): void
    {
        $this->authorizeAdmin();
        $menu = Menu::findOrFail($id);
        $menu->update(['is_best_seller' => ! $menu->is_best_seller]);
    }

    public function togglePromo(int $id): void
    {
        $this->authorizeAdmin();
        $menu = Menu::findOrFail($id);
        $menu->update(['is_promo' => ! $menu->is_promo]);
    }

    public function delete(int $id): void
    {
        $this->authorizeAdmin();
        $menu = Menu::findOrFail($id);

        if ($menu->image_url && ! str_starts_with($menu->image_url, 'http')) {
            Storage::disk('public')->delete($menu->image_url);
        }

        $menu->delete();
        session()->flash('message', 'Menu berhasil dihapus.');
    }

    protected function resetForm(): void
    {
        $this->reset([
            'editingId',
            'name',
            'description',
            'category_id',
            'price',
            'discount_price',
            'photo',
            'existingImage',
        ]);
        $this->is_available = true;
        $this->is_best_seller = false;
        $this->is_promo = false;
        $this->resetValidation();
    }

    protected function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }

    public function render()
    {
        $menus = Menu::with('category')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterCategory !== '', fn ($q) => $q->where('category_id', $this->filterCategory))
            ->when($this->filterAvailability === 'available', fn ($q) => $q->where('is_available', true))
            ->when($this->filterAvailability === 'sold_out', fn ($q) => $q->where('is_available', false))
            ->latest()
            ->get();

        $isAdmin = auth()->user()?->isAdmin() ?? false;

        return view($isAdmin ? 'pages.admin.menu-manager' : 'pages.staff.menu-stock', [
            'menus' => $menus,
            'categories' => Category::orderBy('sort_order')->orderBy('id')->get(),
            'isAdmin' => $isAdmin,
        ]);
    }
}
