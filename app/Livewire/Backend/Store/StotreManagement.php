<?php

namespace App\Livewire\Backend\Store;

use Livewire\Attributes\Layout;
use Livewire\Component;

class StotreManagement extends Component
{

    #[Layout('backend.layouts.cp')]
    public function render()
    {
        return view('livewire.backend.store.stotre-management');
    }
}
