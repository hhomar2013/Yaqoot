<?php

namespace App\Livewire\Backend\Items;

use App\Core\Contracts\ComponentInterface;
use App\Core\Services\backend\CodeNewItemService;
use App\Helpers\WithPreviewHelper;
use App\Livewire\Forms\backend\CodeNewItemForm;
use App\Models\Brands;
use App\Models\Calibers;
use App\Models\Categories;
use App\Models\Items;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class CodeNewItem extends Component
{
    use WithPreviewHelper, WithFileUploads, WithPagination;

    public CodeNewItemForm $form;

    public function submit(CodeNewItemService $codeNewItemService): void
    {
        $this->form->is_Edit ? $this->update() : $this->save($codeNewItemService);
    }
    public function save(CodeNewItemService $codeNewItemService): void
    {

        $this->form->validate();
        $dto = $this->form->buildDTO();
        if ($dto->image) {
            $dto->image = $this->uploadImage($dto->image, 'items');
        }

        $item = $codeNewItemService->createItem($dto);
        if ($item) {
            $this->form->reset();
            $this->dispatch('success', message: __('Done saved successfully'));
            $this->dispatch('goto-items');
        }


    }
    #[On('edit-item')]
    public function edit($id): void
    {
        $this->form->edit($id);
    }
    public function update(): void
    {

        // $this->form->validate();
        $dto = $this->form->buildDTO();
        if ($dto->image != $this->form->old_image_path) {
            $this->deleteImage($this->form->old_image_path);
            $dto->image = $this->uploadImage($dto->image, 'items');
        } else {
            $dto->image = $this->form->old_image_path;
        }
        $item = Items::query()->findOrFail($this->form->is_Edit);
        $item->update([
            'name' => [
                'ar' => $dto->name_ar,
                'en' => $dto->name_en,
            ],
            'sku' => $dto->sku,
            'image' => $dto->image,
            'brand_id' => $dto->brand_id,
            'caliber_id' => $dto->caliber_id,
            'category_id' => $dto->category_id,
            'weight' => $dto->weight,
        ]);

        if ($item) {
            $this->form->reset();
            $this->dispatch('success', message: __('Done Updated successfully'));
            $this->dispatch('goto-items');
        }
    }


    public function cancel(): void
    {
        $this->dispatch('goto-items');
    }



    public function render()
    {
        $calibers = Calibers::query()->active()->get();
        $categories = Categories::query()->active()->Main()->get();
        $brands = Brands::query()->active()->get();

        return view('livewire.backend.items.code-new-item', [
            'categories' => $categories,
            'categoryChild' => $this->form->categoryChild,
            'calibers' => $calibers,
            'brands' => $brands,

        ]);
    }
}
