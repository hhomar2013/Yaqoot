<?php

namespace App\Livewire\Forms\backend;

use App\Core\DTOs\backend\CategoryDTO;

use App\Helpers\WithPreviewHelper;
use Livewire\Attributes\Validate;
use Livewire\Form;

class categoriesForm extends Form
{
    use WithPreviewHelper;

    public $name_ar;
    public $name_en;
    public $image;
    public $imagePreview;
    public $old_image_path;
    public $parent_id;

    public function updatedImage($value)
    {
        $this->imagePreview = $this->getPreviewUrl($value);
    }

    public function toDTO(): CategoryDTO
    {
        $data = new CategoryDTO(
            name_ar: $this->name_ar,
            name_en: $this->name_en,
            image: $this->image,
            old_image_path: $this->old_image_path,
            parent_id: $this->parent_id,
        );
        return $data;
    }



}