<?php
namespace App\Core\DTOs\backend;

class CategoryDTO
{
    public function __construct(
        public readonly string $name_ar,
        public readonly string $name_en,
        public readonly mixed $image,
        public readonly mixed $old_image_path,
        public readonly ?int $parent_id = null,
    ) {

    }





}
