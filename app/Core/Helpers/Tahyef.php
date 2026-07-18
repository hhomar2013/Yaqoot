<?php
namespace App\Core\Helpers;

trait Tahyef
{
    public function tahyef($weight, $caliber): float
    {
        $price = $weight * $caliber / 21;
        return $price;
    } // tahyef price

}

