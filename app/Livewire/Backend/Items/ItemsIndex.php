<?php

namespace App\Livewire\Backend\Items;

use App\Core\Repositories\backend\ItemsRepositpry;
use App\Models\Brands;
use App\Models\Calibers;
use App\Models\Categories;
use App\Models\Items;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ItemsIndex extends Component
{
    use WithPagination;
    #[Layout('backend.layouts.cp')]
    #[Url(history: true)]

    public $search = '';
    public $caliber_id = '';
    public $category_id = '';

    public $brand_id = '';
    public $action = 'index';

    #[On('goto-items')]
    public function goto($action = 'index')
    {
        $this->action = $action;
    }

    #[On('delete-item')]
    public function delete($id): void
    {
        $item = Items::find($id);
        if ($item) {
            $item->delete();
            $this->dispatch('success', message: __('Done Deleted successfully'));
        }
    }

    public function edit($id): void
    {
        $this->dispatch('edit-item', $id);
        $this->action = 'create';
    }

    public function render(ItemsRepositpry $itemsRepositpry)
    {
        $calibers = Calibers::query()->active()->get();
        $categories = Categories::query()->active()->sub()->get();
        $brands = Brands::query()->active()->get();
        $items = $itemsRepositpry->all($this->search, $this->caliber_id, $this->category_id, $this->brand_id);
        return view('livewire.backend.items.items-index', [
            'items' => $items,
            'calibers' => $calibers,
            'categories' => $categories,
            'brands' => $brands
        ]);
    }
}
