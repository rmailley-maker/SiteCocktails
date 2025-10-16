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
    $this->assertSame('Jus de fruits', strval(new Ingredient('Jus de fruits')));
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

  public function testSousCategorieIngredientsFeuilles()
  {
    $this->assertSame([], new Ingredient('Menthe')->getSousCategorie());
  }

  public function testSuperCategorieAliment()
  {
    $this->assertSame([], new Ingredient('Aliment')->getToutesSupersCategories());
  }
}
