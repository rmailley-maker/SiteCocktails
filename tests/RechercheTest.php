<?php

require_once __DIR__.'/../src/lib/Recherche.php';

use Cocktail\ExceptionRechercheCitationNonTerminee;
use Cocktail\Recherche;
use PHPUnit\Framework\TestCase;

final class CriteresDeRechercheTest extends TestCase
{
  // Vérifie que les ingrédients désirés, proscrits et non reconnus sous forme
  // de tableaux de chaînes de caractères de [$expected] sont les mêmes que
  // les champs de l'objet [Recherche $actual].
  public function assertMatchingRecherche($expected, $actual)
  {
    // fwrite(STDERR, print_r($actual, true));
    $this->assertSame($expected, [
      array_map(fn ($x) => $x->getNom(), $actual->getIngredientsDesires()),
      array_map(fn ($y) => $y->getNom(), $actual->getIngredientsProscrits()),
      $actual->getChainesNonReconnues(),
    ]);
  }

  public function testCritereVide()
  {
    $this->assertMatchingRecherche([[], [], []], new Recherche(''));
    $this->assertMatchingRecherche([[], [], []], new Recherche('     '));
  }

  public function testCritereDesireSansCitation()
  {
    $this->assertMatchingRecherche(
      [['Citron'], [], []],
      new Recherche('Citron'));
    $this->assertMatchingRecherche(
      [['Citron'], [], []],
      new Recherche('   Citron   '));
    $this->assertMatchingRecherche(
      [['Citron'], [], ['Cidre', 'de', 'pommes']],
      new Recherche('  Citron  Cidre de pommes '));
    $this->assertMatchingRecherche(
      [['Citron', 'Limonade'], [], ['Cidre', 'de', 'pommes']],
      new Recherche('  Citron  Cidre de Limonade pommes '));
  }

  public function testCritereDesireAvecCitation()
  {
    $this->assertMatchingRecherche(
      [['Citron vert'], [], []], new Recherche('  "Citron vert"  '));
    $this->assertMatchingRecherche(
      [['Citron vert', 'Framboise'], [], ['noix + fromage']],
      new Recherche('  "Citron vert"   "Framboise" "noix + fromage" '));
    $this->assertMatchingRecherche(
      [['Citron vert', 'Framboise'], [], ['noix + fromage']],
      new Recherche('  "Citron vert"   "Framboise""noix + fromage" '));
    $this->assertMatchingRecherche(
      [['Citron vert', 'Framboise', 'Citron'], [], ['noix + fromage']],
      new Recherche('  "Citron vert"   "Framboise""noix + fromage"Citron '));
  }

  public function testCritereDesireAvecPlusSansCitation()
  {
    $this->assertMatchingRecherche(
      [['Citron'], [], []],
      new Recherche('+Citron'));
    $this->assertMatchingRecherche(
      [['Citron', 'Limonade'], [], []],
      new Recherche('  +Citron   +Limonade '));
    $this->assertMatchingRecherche(
      [['Citron', 'Limonade'], [], ['Citron+Limonade']],
      new Recherche('+Citron +Limonade +Citron+Limonade '));
  }

  public function testCritereDesireAvecPlusAvecCitation()
  {
    $this->assertMatchingRecherche(
      [['Citron vert'], [], []],
      new Recherche('+"Citron vert"'));
    $this->assertMatchingRecherche(
      [['Citron vert', 'Limonade'], [], ['noix + fromage']],
      new Recherche('+"Citron vert"  "noix + fromage" +Limonade'));
    $this->assertMatchingRecherche(
      [['Citron vert', 'Limonade'], [], ['noix + fromage']],
      new Recherche('+"Citron vert"  "noix + fromage"+Limonade'));
  }

  public function testCritereProscritSansCitation()
  {
    $this->assertMatchingRecherche(
      [[], ['Citron'], []],
      new Recherche('-Citron'));
    $this->assertMatchingRecherche(
      [[], ['Citron'], ['sushi']],
      new Recherche('  -Citron  -sushi  '));
  }

  public function testCritereProscritAvecCitation()
  {
    $this->assertMatchingRecherche(
      [[], ['Citron vert'], []],
      new Recherche('-"Citron vert"'));
    $this->assertMatchingRecherche(
      [[], ['Citron vert', 'Framboise'], ['noix + fromage']],
      new Recherche(' -"Citron vert" -Framboise -"noix + fromage"'));
  }

  public function testMixDeCriteres()
  {
    $this->assertMatchingRecherche(
      [['Limonade'],
        ['Citron vert', 'Eau', 'Lait'],
        ['piment', 'rouge', '+"', 'tomate/cerise']],
      new Recherche('  -"Citron vert" "piment" rouge ++" -Eau -"Lait"  +Limonade tomate/cerise'));
  }

  public function testRechercheCitationNonTerminee()
  {
    $this->assertMatchingRecherche(
      [[], [], ['Citron"']],
      new Recherche('Citron"'));
    $this->expectException(ExceptionRechercheCitationNonTerminee::class);
    new Recherche('"Citronvert ');
    new Recherche('"Jus de Citron" -Framboise "Citron vert Eau');
  }

  public function testExemplesSujet()
  {
    $this->assertMatchingRecherche(
      [['Jus de fruits', 'Sel'], ['Whisky'], []],
      new Recherche('"Jus de fruits" +Sel -Whisky'));
    $this->assertMatchingRecherche(
      [['Citron'], [], ['Jus de legumes', 'grenadine', 'et', 'saucisson']],
      new Recherche('"Jus de legumes" Citron grenadine et saucisson'));
    $this->assertMatchingRecherche(
      [['Vodka'], [], ['Sel-Citron']],
      new Recherche('Vodka +Sel-Citron'));
    $this->expectException(ExceptionRechercheCitationNonTerminee::class);
    new Recherche('"Jus de fruits +Citron');
  }
}
