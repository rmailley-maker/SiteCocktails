<?php

require_once __DIR__.'/../src/lib/RecetteCorrespondante.php';
require_once __DIR__.'/../src/lib/Recherche.php';

use Cocktail\ExceptionRecetteCorrespondanteSansScoreCalcule;
use Cocktail\RecetteCorrespondante;
use Cocktail\Recherche;
use PHPUnit\Framework\TestCase;

final class RecetteCorrespondanteTest extends TestCase
{
  // Fonction pour tester la correspondance entre une chaîne de recherche
  // et sa RecetteCorrespondante. Cette fonction utilitaire est une variante
  // simplifiée de la logique de recherche.php et ne prends en compte que
  // les éléments de recherche désirés.
  public function assertMatchingRecettesCorrespondantes($attendus, $chaineRecherche)
  {
    $recherche = new Recherche($chaineRecherche);
    $actuels = RecetteCorrespondante::getRecettesPossedantIngredients(
      $recherche->getIngredientsDesires());
    $this->assertSame(count($attendus), count($actuels));
    foreach ($attendus as $attendu) {
      $trouve = false;
      foreach ($actuels as $actuel) {
        if ($actuel->getTitre() === $attendu[0]) {
          $trouve = true;
          $actuel->calculerScoreCorrespondance($recherche);
          $this->assertSame($attendu[1], $actuel->getScoreCorrespondance());
          break;
        }
      }
      $this->assertSame($trouve, true);
    }
  }

  public function testAfficherRecetteCorrespondanteSansScoreCalcule()
  {
    $r = new RecetteCorrespondante(0);
    $this->expectException(ExceptionRecetteCorrespondanteSansScoreCalcule::class);
    $r->afficher(false);
  }

  public function testGetScoreCorrespondanceRecetteCorrespondanteSansScoreCalcule()
  {
    $r = new RecetteCorrespondante(0);
    $this->expectException(ExceptionRecetteCorrespondanteSansScoreCalcule::class);
    $r->getScoreCorrespondance();
  }

  public function testRecherchesSimplesDeRecettesCorrespondantes()
  {
    $this->assertMatchingRecettesCorrespondantes(
      [['Bloody Mary', 100]],
      '"Jus de légumes"');
    $this->assertMatchingRecettesCorrespondantes(
      [
        ['Cocktail MAP', 100], ['Negroni Cocktail', 100],
        ['Aquarium', 50], ['Champagne en cocktail', 50],
        ['Cocktail MTS', 50], ['Cocktail au Martini', 50],
        ['Cocktail léger au martini', 50], ['Hulk ( cocktail )', 50],
      ],
      'Martini Angostura');
    $this->assertMatchingRecettesCorrespondantes(
      [
        ['Cocktail MAP', 100], ['Negroni Cocktail', 50],
        ['Champagne en cocktail', 50], ['Hulk ( cocktail )', 50],
      ],
      '"Martini blanc" Angostura');
  }
}
