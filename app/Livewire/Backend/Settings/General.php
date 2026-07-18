<?php

namespace App\Livewire\Backend\Settings;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app.backend')]
class General extends Component
{
    public function render()
    {
        return view('livewire.backend.settings.general');
    }
}
