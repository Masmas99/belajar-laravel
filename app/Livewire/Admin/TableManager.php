<?php

namespace App\Livewire\Admin;

use App\Models\CafeTable;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class TableManager extends Component
{
    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $table_number = '';

    public string $name = '';

    public int $capacity = 4;

    public string $location = 'Indoor';

    public bool $is_active = true;

    public function openCreate(): void
    {
        $this->authorizeAdmin();
        $this->resetForm();
        $nextNum = CafeTable::count() + 1;
        $this->table_number = str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT);
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorizeAdmin();
        $table = CafeTable::findOrFail($id);

        $this->editingId = $table->id;
        $this->table_number = $table->table_number;
        $this->name = (string) ($table->name ?? '');
        $this->capacity = $table->capacity;
        $this->location = (string) ($table->location ?? '');
        $this->is_active = (bool) $table->is_active;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->authorizeAdmin();

        $validated = $this->validate([
            'table_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('cafe_tables', 'table_number')->ignore($this->editingId),
            ],
            'name' => ['nullable', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'location' => ['nullable', 'string', 'max:60'],
            'is_active' => ['boolean'],
        ], [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique' => 'Nomor meja ini sudah terdaftar.',
        ]);

        $data = [
            'table_number' => trim($validated['table_number']),
            'name' => trim($validated['name'] ?? '') !== '' ? trim($validated['name']) : 'Meja '.trim($validated['table_number']),
            'capacity' => $validated['capacity'],
            'location' => trim($validated['location'] ?? '') !== '' ? trim($validated['location']) : null,
            'is_active' => $validated['is_active'],
        ];

        if ($this->editingId) {
            CafeTable::findOrFail($this->editingId)->update($data);
            session()->flash('message', 'Data meja berhasil diperbarui.');
        } else {
            CafeTable::create($data);
            session()->flash('message', 'Meja baru berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleActive(int $id): void
    {
        $this->authorizeAdmin();
        $table = CafeTable::findOrFail($id);
        $table->update(['is_active' => ! $table->is_active]);
    }

    public function delete(int $id): void
    {
        $this->authorizeAdmin();
        CafeTable::findOrFail($id)->delete();
        session()->flash('message', 'Meja berhasil dihapus.');
    }

    protected function resetForm(): void
    {
        $this->reset(['editingId', 'table_number', 'name']);
        $this->capacity = 4;
        $this->location = 'Indoor';
        $this->is_active = true;
        $this->resetValidation();
    }

    protected function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }

    public function render()
    {
        $tables = CafeTable::query()
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('table_number', 'like', '%'.$this->search.'%')
                        ->orWhere('name', 'like', '%'.$this->search.'%')
                        ->orWhere('location', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('table_number')
            ->get();

        return view('pages.admin.table-manager', [
            'tables' => $tables,
        ]);
    }
}
