<?php
namespace App\Core\DTOs\backend;

class createAcoountDTO
{
    public function __construct(
        public readonly string $name_ar,
        public readonly string $name_en,
        public readonly string $code,
        public readonly string $phone,
        public readonly string $address,
        public readonly string $account_type,
    ) {
    }
}