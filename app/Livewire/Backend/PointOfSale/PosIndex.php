<?php

namespace App\Livewire\Backend\PointOfSale;

use App\Models\Items;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

class PosIndex extends Component
{

    public $search = '';

    public $item = [];

    #[On('barcodeScanner')]
    public function barcodeScanner($barcode)
    {
        $this->search = $barcode;
        $search = Items::query()->where('sku', $barcode)->with('category', 'brand', 'caliber')->first();
        if ($search) {
            // add to cart
            $this->item[] = $search;

        }
    }

    public function updatedSearch($value)
    {
        $this->item = [];
        $this->dispatch('barcodeScanner', $value);
    }

    #[Layout('backend.layouts.pos')]
    public function render()
    {
        return view('livewire.backend.point-of-sale.pos-index');
    }
}
