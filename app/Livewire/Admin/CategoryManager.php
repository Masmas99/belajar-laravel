<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CategoryManager extends Component
{
    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public int $sort_order = 0;

    public function openCreate(): void
    {
        $this->authorizeAdmin();
        $this->reset(['editingId', 'name']);
        $this->sort_order = (int) (Category::max('sort_order') ?? 0) + 1;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorizeAdmin();
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->sort_order = $category->sort_order;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->authorizeAdmin();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug ?: 'kategori';
        $counter = 1;

        while (
            Category::where('slug', $slug)
                ->when($this->editingId, fn ($q) => $q->where('id', '!=', $this->editingId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter++;
        }

        if ($this->editingId) {
            $category = Category::findOrFail($this->editingId);
            $category->update([
                'name' => $validated['name'],
                'slug' => $slug,
                'sort_order' => $validated['sort_order'],
            ]);
            session()->flash('message', 'Kategori berhasil diperbarui.');
        } else {
            Category::create([
                'name' => $validated['name'],
                'slug' => $slug,
                'sort_order' => $validated['sort_order'],
            ]);
            session()->flash('message', 'Kategori baru berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'sort_order']);
    }

    public function moveUp(int $id): void
    {
        $this->authorizeAdmin();
        $current = Category::findOrFail($id);
        $previous = Category::where('sort_order', '<', $current->sort_order)
            ->orderByDesc('sort_order')
            ->first();

        if ($previous) {
            $tempOrder = $current->sort_order;
            $current->update(['sort_order' => $previous->sort_order]);
            $previous->update(['sort_order' => $tempOrder]);
        }
    }

    public function moveDown(int $id): void
    {
        $this->authorizeAdmin();
        $current = Category::findOrFail($id);
        $next = Category::where('sort_order', '>', $current->sort_order)
            ->orderBy('sort_order')
            ->first();

        if ($next) {
            $tempOrder = $current->sort_order;
            $current->update(['sort_order' => $next->sort_order]);
            $next->update(['sort_order' => $tempOrder]);
        }
    }

    public function delete(int $id): void
    {
        $this->authorizeAdmin();
        Category::findOrFail($id)->delete();
        session()->flash('message', 'Kategori berhasil dihapus.');
    }

    protected function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }

    public function render()
    {
        return view('pages.admin.category-manager', [
            'categories' => Category::withCount('menus')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }
}
