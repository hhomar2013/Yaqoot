<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountTypes extends Model
{
    use HasTranslations, SoftDeletes;
    protected $guarded = [];
    public $translatable = [
        'name',
    ];
    public function accountCount()
    {
        return $this->hasMany(Accounts::class)->count();
    }
    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
