<?php
namespace App\Core\Services\backend;

use App\Core\DTOs\backend\CodeNewItemDTO;
use App\Core\Helpers\runInTransaction;
use App\Models\ItemQtyMovements;
use App\Models\Items;

class CodeNewItemService
{

    use runInTransaction;
    public function createItem(CodeNewItemDTO $dto): Items
    {

        $item = $this->runInTransaction(function () use ($dto) {
            $item = Items::create($dto->toArray());
            $qty = $dto->quantity;
            ItemQtyMovements::create([
                'item_id' => $item->id,
                'type' => 'add',
                'old_qty' => 0,
                'new_qty' => $qty,
                'balance' => $qty,
                'notes' => 'Initial stock',
            ]);

            return $item;
        });
        return $item;
    }



}


