<?php
namespace App\Core\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

trait runInTransaction
{
    public function runInTransaction(callable $callback)
    {
        try {
            return DB::transaction($callback);
        } catch (\Throwable $th) {

            Log::error('Transaction Failed: ' . $th->getMessage(), [
                'trace' => $th->getTraceAsString()
            ]);
            throw $th;
        }
    }
}
