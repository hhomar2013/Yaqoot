<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Items extends Model
{
    use SoftDeletes, HasTranslations;
    protected $guarded = [];

    protected $translatable = [
        'name',
    ];


    protected $casts = [
        'name' => 'array',
        'weight' => 'decimal:2',
        'quantity' => 'decimal:2',
    ];


    public function category()
    {
        return $this->belongsTo(Categories::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brands::class);
    }

    public function caliber()
    {
        return $this->belongsTo(Calibers::class);
    }

    public function qtyMovements()
    {
        return $this->hasMany(ItemQtyMovements::class);
    }
}
