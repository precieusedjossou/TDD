<?php

namespace App\Services;

class Produit
{
    public string $id;


    public function __construct( public string $nom, public int $prix)
    {
        $this->id = strtolower($nom);
    }
}
