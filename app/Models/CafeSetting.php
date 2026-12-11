<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CafeSetting extends Model
{
    protected $fillable = [
        'cafe_name',
        'logo_url',
        'opening_hours',
        'wifi_info',
        'whatsapp_number',
        'address',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'cafe_name' => config('app.name', 'Kopi Senja'),
            'opening_hours' => '08:00 - 22:00 WIB',
            'wifi_info' => 'KopiSenja_Guest / kopisenja2026',
            'whatsapp_number' => '6281234567890',
            'address' => 'Jl. Sudirman No. 12, Jakarta',
        ]);
    }

    public function getLogoSrcAttribute(): ?string
    {
        if (! $this->logo_url) {
            return null;
        }

        if (str_starts_with($this->logo_url, 'http://') || str_starts_with($this->logo_url, 'https://')) {
            return $this->logo_url;
        }

        return Storage::url($this->logo_url);
    }
}
