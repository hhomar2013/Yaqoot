<?php

namespace App\Core\Services\backend;

use App\Core\DTOs\backend\createAcoountDTO;
use App\Core\Helpers\runInTransaction;
use App\Models\Accounts;


class accountService
{
    use runInTransaction;

    public function createAccount(createAcoountDTO $dto): Accounts
    {
        return $this->runInTransaction(function () use ($dto) {
            return $this->executeCreateAccount($dto);
        });
    }

    private function executeCreateAccount(createAcoountDTO $dto): Accounts
    {
        $account = Accounts::query()->create([
            'code' => $dto->code,
            'name' => [
                'ar' => $dto->name_ar,
                'en' => $dto->name_en,
            ],
            'phone' => $dto->phone,
            'address' => $dto->address,
            'account_type_id' => $dto->account_type
        ]);

        return $account;
    }






}