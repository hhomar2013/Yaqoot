<?php
namespace App\Core\Repositories\backend;

use App\Models\Accounts;
use Illuminate\Database\Eloquent\Collection;

class AccountRepository
{

    public function searchAndGet(?string $searchTerm = null, $accountTypeFilter = null): Collection
    {
        return Accounts::query()
            ->when($accountTypeFilter, function ($query) use ($accountTypeFilter) {
                $query->where('account_type_id', $accountTypeFilter);
            })
            ->when($searchTerm, function ($query) use ($searchTerm) {
                $query->where(function ($subQuery) use ($searchTerm) {
                    $subQuery->where('name', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('code', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('phone', 'LIKE', "%{$searchTerm}%")
                        ->orWhere('address', 'LIKE', "%{$searchTerm}%");
                });
            })
            ->latest()
            ->get();
    }
}