<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Accounts extends Model
{
    use HasTranslations, SoftDeletes;
    protected $guarded = [];
    public $translatable = [
        'name',
    ];

    public function accountType(): BelongsTo
    {
        return $this->BelongsTo(AccountTypes::class, 'account_type_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
