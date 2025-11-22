<?php

namespace Tests\Unit;

use App\Services\Produit;
use App\Services\Panier;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    protected Panier $panier ;
    protected function setUp(): void{
        $this-> panier = new Panier();
    }

    public function test_ajouter_un_produit_au_panier(){
        $this->panier->ajouterProduit( produit: new Produit(nom: "Mangue", prix: 100));
        $this->assertTrue(count($this->panier->tabProduct) == 1);
        $this->assertArrayHasKey("mangue",$this->panier->tabProduct);
    }

    public function test_quantite_incremente_apres_un_nouvel_ajout(){
        $this->panier->ajouterProduit(produit: new Produit(nom: "Mangue", prix: 100));
        $this->panier->ajouterProduit(produit: new Produit(nom: "Mangue", prix: 100));
        $quantite = $this->panier->tabProduct['mangue']['quantite'];
        echo $quantite;
        $this->assertEquals(2,$quantite);
    }

    public function test_produit_supprimer(){
        $panier = new Panier();
        $panier->ajouterProduit(produit: new Produit(nom: "Mangue", prix: 100));
        $panier->ajouterProduit(produit: new Produit(nom: "Mangue", prix: 100));
        $panier->supprimerProduit("mangue");
        $quantite = $panier->tabProduct['mangue']['quantite'];
        $this->assertEquals(1,$quantite);
        $panier->supprimerProduit("mangue");
        $this->assertArrayNotHasKey("mangue",$panier->tabProduct);
        
    }
}
