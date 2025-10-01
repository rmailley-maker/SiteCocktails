<?php

require_once __DIR__.'/../src/lib/Cocktail.php';

use Cocktail\ExceptionRechercheCitationNonTerminee;
use PHPUnit\Framework\TestCase;

// Retourne les ingrédients désirés, proscrits et non reconnus sous forme
// de tableaux de chaînes de caractères pour les tests unitaires.
function R($chaine)
{
  $r = new Cocktail\Recherche($chaine);

  return [
    array_map(fn ($x) => $x->getNom(), $r->getIngredientsDesires()),
    array_map(fn ($y) => $y->getNom(), $r->getIngredientsProscrits()),
    $r->getChainesNonReconnues(),
  ];
}

final class CriteresDeRechercheTest extends TestCase
{
  public function testCritereVide()
  {
    $this->assertSame([[], [], []], R(''));
    $this->assertSame([[], [], []], R('     '));
  }

  public function testCritereDesireSansCitation()
  {
    $this->assertSame([['Citron'], [], []], R('Citron'));
    $this->assertSame([['Citron'], [], []], R('   Citron   '));
    $this->assertSame(
      [['Citron'], [], ['Cidre', 'de', 'pommes']],
      R('  Citron  Cidre de pommes '));
    $this->assertSame(
      [['Citron', 'Limonade'], [], ['Cidre', 'de', 'pommes']],
      R('  Citron  Cidre de Limonade pommes '));
  }

  public function testCritereDesireAvecCitation()
  {
    $this->assertSame(
      [['Citron vert'], [], []], R('  "Citron vert"  '));
    $this->assertSame(
      [['Citron vert', 'Framboise'], [], ['noix + fromage']],
      R('  "Citron vert"   "Framboise" "noix + fromage" '));
    $this->assertSame(
      [['Citron vert', 'Framboise'], [], ['noix + fromage']],
      R('  "Citron vert"   "Framboise""noix + fromage" '));
    $this->assertSame(
      [['Citron vert', 'Framboise', 'Citron'], [], ['noix + fromage']],
      R('  "Citron vert"   "Framboise""noix + fromage"Citron '));
  }

  public function testCritereDesireAvecPlusSansCitation()
  {
    $this->assertSame([['Citron'], [], []], R('+Citron'));
    $this->assertSame(
      [['Citron', 'Limonade'], [], []], R('  +Citron   +Limonade '));
    $this->assertSame(
      [['Citron', 'Limonade'], [], ['Citron+Limonade']],
      R('+Citron +Limonade +Citron+Limonade '));
  }

  public function testCritereDesireAvecPlusAvecCitation()
  {
    $this->assertSame([['Citron vert'], [], []], R('+"Citron vert"'));
    $this->assertSame(
      [['Citron vert', 'Limonade'], [], ['noix + fromage']],
      R('+"Citron vert"  "noix + fromage" +Limonade'));
    $this->assertSame(
      [['Citron vert', 'Limonade'], [], ['noix + fromage']],
      R('+"Citron vert"  "noix + fromage"+Limonade'));
  }

  public function testCritereProscritSansCitation()
  {
    $this->assertSame([[], ['Citron'], []], R('-Citron'));
    $this->assertSame([[], ['Citron'], ['sushi']], R('  -Citron  -sushi  '));
  }

  public function testCritereProscritAvecCitation()
  {
    $this->assertSame(
      [[], ['Citron vert'], []],
      R('-"Citron vert"'));
    $this->assertSame(
      [[], ['Citron vert', 'Framboise'], ['noix + fromage']],
      R(' -"Citron vert" -Framboise -"noix + fromage"'));
  }

  public function testMixDeCriteres()
  {
    $this->assertSame(
      [['Limonade'],
        ['Citron vert', 'Eau', 'Lait'],
        ['piment', 'rouge', '+"', 'tomate/cerise']],
      R('  -"Citron vert" "piment" rouge ++" -Eau -"Lait"  +Limonade tomate/cerise'));
  }

  public function testRechercheCitationNonTerminee()
  {
    $this->assertSame(
      [[], [], ['Citron"']],
      R('Citron"'));
    $this->expectException(ExceptionRechercheCitationNonTerminee::class);
    R('"Citronvert ');
    R('"Jus de Citron" -Framboise "Citron vert Eau');
  }

  public function testExemplesSujet()
  {
    $this->assertSame(
      [['Jus de fruits', 'Sel'], ['Whisky'], []],
      R('"Jus de fruits" +Sel -Whisky'));
    $this->assertSame(
      [['Jus de fruits', 'Sel'], ['Whisky'], []],
      R('"Jus de fruits" +Sel -Whisky'));
  }
}
