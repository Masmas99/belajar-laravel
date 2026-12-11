<?php

namespace App\Livewire\Admin;

use App\Models\CafeSetting;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class CafeSettingsManager extends Component
{
    use WithFileUploads;

    public string $cafe_name = '';

    public string $opening_hours = '';

    public string $wifi_info = '';

    public string $whatsapp_number = '';

    public string $address = '';

    public $logo = null;

    public ?string $existingLogo = null;

    public function mount(): void
    {
        $setting = CafeSetting::current();
        $this->cafe_name = (string) $setting->cafe_name;
        $this->opening_hours = (string) ($setting->opening_hours ?? '');
        $this->wifi_info = (string) ($setting->wifi_info ?? '');
        $this->whatsapp_number = (string) ($setting->whatsapp_number ?? '');
        $this->address = (string) ($setting->address ?? '');
        $this->existingLogo = $setting->logo_url;
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $validated = $this->validate([
            'cafe_name' => ['required', 'string', 'max:120'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'wifi_info' => ['nullable', 'string', 'max:150'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $setting = CafeSetting::current();
        $logoPath = $this->existingLogo;

        if ($this->logo) {
            if ($this->existingLogo && ! str_starts_with($this->existingLogo, 'http')) {
                Storage::disk('public')->delete($this->existingLogo);
            }
            $logoPath = $this->logo->store('cafe', 'public');
            $this->existingLogo = $logoPath;
            $this->logo = null;
        }

        $setting->update([
            'cafe_name' => $validated['cafe_name'],
            'logo_url' => $logoPath,
            'opening_hours' => $validated['opening_hours'] ?: null,
            'wifi_info' => $validated['wifi_info'] ?: null,
            'whatsapp_number' => $validated['whatsapp_number'] ?: null,
            'address' => $validated['address'] ?: null,
        ]);

        session()->flash('message', 'Pengaturan profil kafe berhasil disimpan.');
    }

    public function removeLogo(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        $setting = CafeSetting::current();

        if ($setting->logo_url && ! str_starts_with($setting->logo_url, 'http')) {
            Storage::disk('public')->delete($setting->logo_url);
        }

        $setting->update(['logo_url' => null]);
        $this->existingLogo = null;
        $this->logo = null;
        session()->flash('message', 'Logo kafe berhasil dihapus.');
    }

    public function render()
    {
        return view('pages.admin.cafe-settings-manager', [
            'setting' => CafeSetting::current(),
        ]);
    }
}
