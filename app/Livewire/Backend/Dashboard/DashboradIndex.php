<?php

namespace App\Livewire\Backend\Dashboard;

use Livewire\Attributes\Layout;
use Livewire\Component;

class DashboradIndex extends Component
{

    public function toPos()
    {
        $this->redirect(route('admin.pos'));
    }


    #[Layout('backend.layouts.cp')]
    public function render()
    {
        return view('livewire.backend.dashboard.dashborad-index')
            ->title(__('Dashboard'));
    }
}
