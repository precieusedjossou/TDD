<?php

namespace App\Services;

class Calculatrice
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
     public static function division(int $a, int $b){
        if($b === 0){
            throw new \Exception("Impossible de diviser par 0 ", 1);
        }
        return $a/$b;
    }
}
