<?php

namespace App\Livewire\Admin;

use App\Models\CafeSetting;
use App\Models\CafeTable;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
class QrCodeGenerator extends Component
{
    #[Url(as: 'meja')]
    public string $meja = '';

    public string $mode = 'general';

    public string $tableNumber = '01';

    public int $size = 280;

    public function mount(): void
    {
        if (trim($this->meja) !== '') {
            $this->mode = 'table';
            $this->tableNumber = trim($this->meja);
        } else {
            $firstTable = CafeTable::where('is_active', true)->orderBy('table_number')->value('table_number');
            if ($firstTable) {
                $this->tableNumber = $firstTable;
            }
        }
    }

    public function getTargetUrlProperty(): string
    {
        $baseUrl = route('public.menu');

        if ($this->mode === 'table' && trim($this->tableNumber) !== '') {
            return $baseUrl.'?meja='.urlencode(trim($this->tableNumber));
        }

        return $baseUrl;
    }

    public function getQrSvgProperty(): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($this->size, 2),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        return $writer->writeString($this->targetUrl);
    }

    public function render()
    {
        return view('pages.admin.qr-code-generator', [
            'setting' => CafeSetting::current(),
            'tables' => CafeTable::where('is_active', true)->orderBy('table_number')->get(),
        ]);
    }
}
