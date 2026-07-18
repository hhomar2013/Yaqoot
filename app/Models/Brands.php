<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Brands extends Model
{
    use HasTranslations, SoftDeletes;
    protected $guarded = [];
    public $translatable = [
        'name',
    ];

    protected $casts = [
        'name' => 'json',
    ];


    public function scopeActive($query): void
    {
        $query->where('is_active', true);
    }


}
