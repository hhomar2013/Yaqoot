<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Categories extends Model
{
    use HasTranslations, SoftDeletes;

    protected $casts = [
        'name' => 'json',
        'description' => 'json',
        'is_active' => 'boolean',
    ];

    public $translatable = [
        'name',
        'description',
    ];

    protected $guarded = [];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function parent()
    {
        return $this->belongsTo(Categories::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Categories::class, 'parent_id');
    }

    public function scopeMain($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeSub($query)
    {
        return $query->whereNotNull('parent_id');
    }

    public function scopeOfName($query, $name)
    {
        return $query->where('name->ar', 'like', "%$name%")->orWhere('name->en', 'like', "%$name%");
    }
}
