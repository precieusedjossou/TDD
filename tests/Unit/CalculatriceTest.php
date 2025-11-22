<?php

namespace Tests\Unit;

use App\Services\Calculatrice;
use Exception;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CalculatriceTest extends TestCase
{
  #[DataProvider('divisionProvider')] 
  public function testDivision( int $a, int $b, int|string $expected){
    if (is_string($expected)){
      $this->expectException($expected);
    }
    $resultat = Calculatrice::division($a,$b);
    if (is_numeric($expected)){
      $this->assertEquals($expected,$resultat);
    }
  }
  public static function divisionProvider(){
    return[
      "division de 1 par 1" => [1, 1, 1],
      "division de 1 par -1" => [1, -1, -1],
      "division de 1 par 0" => [1, 0, Exception::class]
    ];
  }
 // public function test_division_un_par_un(){
  //   $resultat = Calculatrice::division(1,1);
   //  $this->assertEquals(1,$resultat);
 //  }
 //  public function test_division_un_par_moins_un(){
 //    $resultat = Calculatrice::division(1,-1);
 //    $this->assertEquals(-1,$resultat);
 // }
 // public function test_division_un_par_zero(){
  //  $this->expectException(\Exception::class);
 //   $resultat = Calculatrice::division(1,0);
 // }
}
