<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CafeTable extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_number',
        'name',
        'capacity',
        'location',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getDisplayLabelAttribute(): string
    {
        $label = 'Meja '.$this->table_number;

        if ($this->location) {
            $label .= ' — '.$this->location;
        }

        return $label;
    }

    public function getMenuUrlAttribute(): string
    {
        return route('public.menu', ['meja' => $this->table_number]);
    }
}
