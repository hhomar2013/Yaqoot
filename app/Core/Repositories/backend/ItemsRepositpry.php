<?php

namespace App\Core\Repositories\backend;


use App\Models\Items;

class ItemsRepositpry
{
    public function all($search = null, $caliber_id = null, $category_id = null, $brand_id = nul)
    {
        $query = Items::query()->with('caliber', 'category')->orderBy('id', 'desc');
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($caliber_id && $caliber_id != 'null') {
            $query->where('caliber_id', $caliber_id);
        }
        if ($category_id && $category_id != 'null') {
            $query->where('category_id', $category_id);
        }
        if ($brand_id && $brand_id != 'null') {
            $query->where('brand_id', $brand_id);
        }
        return $query->paginate(8);
    }
}
