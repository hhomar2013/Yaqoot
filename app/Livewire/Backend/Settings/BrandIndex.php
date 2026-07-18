<?php

namespace App\Livewire\Backend\Settings;

use App\Core\Contracts\ComponentInterface;
use App\Models\Brands;
use Livewire\Attributes\On;
use Livewire\Component;

class BrandIndex extends Component implements ComponentInterface
{

    public $name_ar;
    public $name_en;
    public $isEdit = false;




    public function cancel(): void
    {
        $this->reset('name_ar', 'name_en', 'isEdit');
    }

    #[On('deleteBrand')]
    public function delete($id): void
    {
        $brand = Brands::find($id);
        $brand->delete();
        $this->dispatch('brandIndex');
        $this->dispatch('success', message: __('Done Deleted successfully'));
        $this->cancel();
    }
    public function edit($id): void
    {
        $brand = Brands::find($id);

        $this->name_ar = $brand->getTranslation('name', 'ar');
        $this->name_en = $brand->getTranslation('name', 'en');
        $this->isEdit = $brand->id;
    }
    public function save(): void
    {
        $this->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);
        $brand = Brands::create([
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en,
            ],
        ]);
        $this->dispatch('brandIndex');
        $this->dispatch('success', message: __('Done saved successfully'));
        $this->cancel();
    }
    public function submit(): void
    {
        $this->isEdit ? $this->update() : $this->save();
    }
    public function update(): void
    {
        $this->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);
        $brand = Brands::find($this->isEdit);
        $brand->update([
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en,
            ],
        ]);
        $this->dispatch('brandIndex');
        $this->dispatch('success', message: __('Done Updated successfully'));
        $this->cancel();
    }
    #[On('brandIndex')]
    public function render()
    {
        $brands = Brands::query()->latest()->get();
        return view('livewire.backend.settings.brand-index', ['brands' => $brands]);
    }
}
