<?php
namespace App\Core\Contracts;

use App\Core\DTOs\backend\CategoryDTO;
use App\Models\Categories;

interface CategoryServiceInterface
{
    public function createCategory(CategoryDTO $dto): Categories;

    public function updateCategory(Categories $category, CategoryDTO $dto): void;

    public function deleteCategory(int $id): void;


}