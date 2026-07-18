<?php

namespace App\Livewire\Forms\backend;

use App\Core\Contracts\ComponentInterface;
use App\Core\DTOs\backend\CodeNewItemDTO;
use App\Helpers\WithPreviewHelper;
use App\Models\Calibers;
use App\Models\Categories;
use App\Models\Items;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CodeNewItemForm extends Form
{
    use WithPreviewHelper;
    public $categoryChild = [];
    #[Validate('required')]
    public $category_id;
    public $categoryChild_id;
    #[Validate('required')]
    public $caliber_id;
    #[Validate('required')]
    public $brand_id;
    #[Validate('required')]
    public $sku;
    #[Validate('required')]
    public $name_ar;
    #[Validate('required')]
    public $name_en;
    #[Validate('nullable|image|mimes:jpeg,png,jpg,gif|max:10240')]
    public $image;
    public $imagePreview;
    public $manufacturer;
    #[Validate('nullable')]
    public $notes;
    #[Validate('required')]
    public $quantity;
    #[Validate('required')]
    public $weight;

    public $is_Edit = false;

    public $old_image_path;

    public function edit($id)
    {
        $this->is_Edit = $id;
        $item = Items::query()->with('category')->find($id);
        $this->name_ar = $item->getTranslation('name', 'ar');
        $this->name_en = $item->getTranslation('name', 'en');
        $this->category_id = $item->category->parent_id;
        $this->categoryChild_id = $item->category_id;
        $this->caliber_id = $item->caliber_id;
        $this->brand_id = $item->brand_id;
        $this->weight = $item->weight;
        $this->quantity = $item->quantity;
        $this->notes = $item->notes;
        $this->sku = $item->sku;
        $this->image = $item->image;
        $this->imagePreview = $this->image ? asset('storage/' . $this->image) : null;
        $this->old_image_path = $item->image;

    }

    public function buildDTO(): CodeNewItemDTO
    {
        $dto = new CodeNewItemDTO(
            sku: $this->sku,
            name_ar: $this->name_ar,
            name_en: $this->name_en,
            image: $this->image ?? 'assets/images/nour.png',
            category_id: $this->categoryChild_id,
            brand_id: $this->brand_id,
            caliber_id: $this->caliber_id,
            weight: $this->weight,
            quantity: $this->quantity,
            notes: $this->notes,
        );


        return $dto;
    }


    public function updatedImage($value)
    {
        $this->imagePreview = $this->getPreviewUrl($value);
    }

    public function updatedCategoryId($value): void
    {
        $this->categoryChild = [];
        if ($value) {
            $this->categoryChild = Categories::query()->active()->where('parent_id', $value)->get();
        }
    }

    public function updated($value)
    {
        switch ($value) {

            case 'name_en':
                $this->generateSku();
                break;
            case 'caliber_id':
                $this->getDefaultCaliber();
                break;
            default;
        }
    }

    private function generateSku(): void
    {
        // $prefix = Str::upper(Str::substr($this->name_en, 0, 3));
        $this->sku = 'YQT' . '-' . rand(10000, 99999);
    }

    private function getDefaultCaliber()
    {

        $caliber = Calibers::query()->find($this->caliber_id);

        if ($caliber) {
            $this->manufacturer = $caliber->value;
        }
    }




}
