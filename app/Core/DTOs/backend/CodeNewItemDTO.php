<?php
namespace App\Core\DTOs\backend;

class CodeNewItemDTO
{

    public function __construct(
        public readonly string $sku,
        public readonly string $name_ar,
        public readonly string $name_en,
        public mixed $image = null,
        public readonly int $category_id,
        public readonly int $brand_id,
        public readonly int $caliber_id,
        public readonly float $weight,
        public readonly float $quantity,
        public ?string $notes,
    ) {
    }

    public function toArray(): array
    {
        return [
            'sku' => $this->sku,
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en,
            ],
            'image' => $this->image,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'caliber_id' => $this->caliber_id,
            'weight' => $this->weight,
            'quantity' => $this->quantity,
            'notes' => $this->notes,
        ];
    }

}