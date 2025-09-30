<?php

namespace Cocktail;

require_once __DIR__.'/Recette.php';

class RecetteCorrespondante extends Recette
{
  private $scoreCorrespondance;
  private $recherche;

  public function __construct($indice, $recherche)
  {
    parent::__construct($indice);
    $recette = new Recette($indice);
    $ingredientsRecette = $recette->getIndex();
    // TODO: peut-être sémantiquement faux
    // Ici on utilise == de PHP, c'est peut-être pas ce qu'on veut ?
    // Il n'y a pas de .equals ou operator== comme en Java/C++...
    $intersectionDesire = array_intersect($recherche->getIngredientsDesires(), $recette->getIngredients());
    $intersectionProscrite = 0;
    foreach ($recherche->getIngredientsProscrits() as $ingredient) {
      if (!in_array($ingredient, $ingredientsRecette)) {
        ++$intersectionProscrite;
      }
    }
    $this->scoreCorrespondance = (count($intersectionDesire) + $intersectionProscrite) / $recherche->getNombreIngredients();
    // TODO: bien comprendre les scores à 0% (relire Donnees.inc.php)
  }

  // TODO: manque de surcharge de méthodes pour avoir correspondance de nom
  //       avec la classe mère....
  public static function getRecettesCorrespondantesPossedantIngredients(array $categoriesSouhaites, Recherche $recherche): array
  {
    $recettesCorrespondantes = [];
    foreach (parent::getRecettesPossedantIngredients($categoriesSouhaites) as $r) {
      $recettesCorrespondantes = new RecetteCorrespondante($r->getIndice(), $recherche);
    }

    return recettesCorrespondantes;
  }

  protected function afficherTitre(bool $detaille)
  {
    parent::afficherTitre($detaille);
    printf(' - Correspondance: %3.0f%%', $this->scoreCorrespondance * 100.);
  }
}
