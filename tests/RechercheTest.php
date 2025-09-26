<?php

require_once 'src/lib/Cocktail.php';

use Cocktail\Recherche\ExceptionRechercheIngredientInvalide;
use Cocktail\Recherche\ExceptionRechercheIngredientMalCite;
use Cocktail\Recherche\ExceptionRechercheIngredientVide;
use PHPUnit\Framework\TestCase;

use function Cocktail\Recherche\lireCriteresDeRecherche as R;

final class LireCriteresDeRechercheTest extends TestCase
{
  public function testCritereVide()
  {
    $this->assertSame([[], []], R(''));
    $this->assertSame([[], []], R("   \t   \n "));
  }

  public function testCritereDesireSansQuote()
  {
    $this->assertSame([['citron'], []], R('citron'));
    $this->assertSame([['citron'], []], R(" \n \t citron \t \n "));
    $this->assertSame(
      [['citron', 'noix'], []],
      R(" \n \t citron \t noix \n "));
  }

  public function testCritereDesireAvecQuote()
  {
    $this->assertSame(
      [['citron vert'], []],
      R(" \n \t\"citron vert\" \t \n "));
    $this->assertSame(
      [['citron vert', 'noix + fromage'], []],
      R(" \n \t\"citron vert\" \t \n  \"noix + fromage\""));
  }

  public function testCritereDesireAvecPlusSansQuote()
  {
    $this->assertSame([['citron'], []], R('+citron'));
    $this->assertSame(
      [['citron', 'noix'], []],
      R('+citron +noix'));
  }

  public function testCritereDesireAvecPlusAvecQuote()
  {
    $this->assertSame([['citron vert'], []], R('+"citron vert"'));
    $this->assertSame(
      [['citron vert', 'noix + fromage'], []],
      R('+"citron vert"  "noix + fromage"'));
  }

  public function testCritereProscritSansQuote()
  {
    $this->assertSame([[], ['citron']], R('-citron'));
    $this->assertSame([[], ['citron', 'noix']], R("\t -citron -noix \n"));
  }

  public function testCritereProscritAvecQuote()
  {
    $this->assertSame([[], ['citron vert']], R('-"citron vert"'));
    $this->assertSame(
      [[], ['citron vert', 'noix + fromage']],
      R("\n \t  -\"citron vert\"  \n -\"noix + fromage\" \t"));
  }

  public function testMixDeCriteres()
  {
    $this->assertSame(
      [['piment rouge ++', 'paprika', 'tomate/cerise'],
        ['citron - vert que ça', 'eau']],
      R('  -"citron - vert que ça" "piment rouge ++" -eau  +paprika tomate/cerise'));
  }

  public function testRechercheIngredientVide()
  {
    $this->expectException(ExceptionRechercheIngredientVide::class);
    R('+');
    R(' + ');
    R(' - ');
    R('""');
    R('+""');
    R('-""');
  }

  public function testRechercheIngredientInvalide()
  {
    $this->expectException(ExceptionRechercheIngredientInvalide::class);
    R('citron+');
    R('citron-vert');
    R('citron"vert');
  }

  public function testRechercheIngredientMalCite()
  {
    $this->expectException(ExceptionRechercheIngredientMalCite::class);
    R('"citron');
    R('citron"');
    R('citron""');
  }
}
