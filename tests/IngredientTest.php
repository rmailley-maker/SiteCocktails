<?php

require_once __DIR__.'/../src/lib/Ingredient.php';

use Cocktail\ExceptionIngredientNonReconnu;
use Cocktail\Ingredient;
use PHPUnit\Framework\TestCase;

final class IngredientTest extends TestCase
{
  public function testIngredientReconnu()
  {
    $this->assertSame('Citron', strval(new Ingredient('Citron')));
  }

  public function testIngredientNonReconnuNonExistant()
  {
    $this->expectException(ExceptionIngredientNonReconnu::class);
    new Ingredient('Zitron');
  }

  public function testIngredientNonReconnuMauvaiseCasse()
  {
    $this->expectException(ExceptionIngredientNonReconnu::class);
    new Ingredient('citron');
  }
}
