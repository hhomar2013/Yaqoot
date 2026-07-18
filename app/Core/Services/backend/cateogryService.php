<?php

namespace App\Core\Services\backend;

use App\Core\Contracts\CategoryServiceInterface;
use App\Core\DTOs\backend\CategoryDTO;
use App\Core\Helpers\runInTransaction;
use App\Models\Categories;
use DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class cateogryService implements CategoryServiceInterface
{

    use runInTransaction;

    public function updateCategory(Categories $category, CategoryDTO $dto): void
    {

        if ($dto->image != $dto->old_image_path) {
            $this->deleteOldImage($dto->old_image_path);
            $imagePath = $this->uploadImage($dto->image);
        } else {
            $imagePath = $dto->old_image_path;
        }
        $category->update([
            'name' => [
                'ar' => $dto->name_ar,
                'en' => $dto->name_en,
            ],
            'slug' => Str::slug($dto->name_en),
            'image' => $imagePath,
        ]);
    } // update category

    public function createCategory(CategoryDTO $dto): Categories
    {
        return $this->runInTransaction(function () use ($dto) {
            $parentCategory = $this->executeCreateCategory($dto);
            return $parentCategory;
        });
    }

    private function executeCreateCategory(CategoryDTO $dto): Categories
    {
        $imagePath = $this->uploadImage($dto->image) ?? null;
        $parentCategory = Categories::create([
            'name' => [
                'ar' => $dto->name_ar,
                'en' => $dto->name_en,
            ],
            'slug' => Str::slug($dto->name_en),
            'image' => $imagePath,
            'parent_id' => $dto->parent_id,
            'is_active' => false,
        ]);
        return $parentCategory;
    }// end of executeCreateCategory

    public function deleteCategory(int $id): void
    {
        $category = Categories::findOrFail($id);
        $category->delete();
    }

    private function uploadImage($image): ?string
    {
        if (!$image || is_string($image)) {
            return "";
        }
        return $image->store('categories', 'public');
    }

    private function deleteOldImage($imagePath)
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }




}
