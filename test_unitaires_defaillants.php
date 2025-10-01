<?php

// Code de test de la recherche fonctionnant alors que le même code dans
// les tests unitaires échoue... À investiguer...

require_once 'src/lib/Cocktail.php';

$a = new Cocktail\Ingredient('Citron');
$b = new Cocktail\Ingredient('Citron');

$c = ($a == $b);
printf("%d\n", $c);

function testScope()
{
  $r = new Cocktail\Recherche('"Jus de fruits" +Sel -Whisky');
  $exp = [
    array_map(fn ($x) => $x->getNom(), $r->getIngredientsDesires()),
    array_map(fn ($x) => $x->getNom(), $r->getIngredientsProscrits()),
    $r->getChainesNonReconnues(),
  ];

  return $exp;
}

$expected = [['Jus de fruits', 'Sel'], ['Whisky'], []];
$actual = testScope();

print_r($actual);
print_r($expected);

printf("%d\n", $expected == $actual);
