<?php
namespace App\Livewire\Backend\Settings;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

class SettingIndex extends Component
{
    #[Url(keep: true, history: true)]
    public $currentPage = 'general';

    public function clearForm()
    {
        $this->currentPage = 'general';
    }

    public function changeCurrentPage($currentPage)
    {
        $this->currentPage = $currentPage;
    }

    #[Layout('backend.layouts.cp')]
    public function render()
    {
        return view('livewire.backend.settings.setting-index');
    }
}
