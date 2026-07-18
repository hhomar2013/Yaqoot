<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Calibers extends Model
{
    use HasTranslations, SoftDeletes;

    public $translatable = [
        'name',
    ];
    protected $guarded = [];

    public function scopeActive($q)
    {
        return $q->where('isActive', true);
    }

}
