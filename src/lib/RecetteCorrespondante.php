<?php

namespace Cocktail;

require_once __DIR__.'/Recette.php';

class RecetteCorrespondante extends Recette
{
  private $scoreCorrespondance;
  private $recherche;

  public function __construct($indice, $estRecettePreferee, $recherche)
  {
    parent::__construct($indice, $estRecettePreferee);
    // TODO: peut-être sémantiquement faux
    // Ici on utilise == de PHP, c'est peut-être pas ce qu'on veut ?
    // Il n'y a pas de .equals ou operator== comme en Java/C++...
    $intersectionDesire = array_intersect($recherche->getIngredientsDesires(), $this->getIngredients());
    $intersectionProscrite = 0;
    foreach ($recherche->getIngredientsProscrits() as $ingredient) {
      if (!in_array($ingredient, $this->getIndex())) {
        ++$intersectionProscrite;
      }
    }
    $this->scoreCorrespondance = (count($intersectionDesire) + $intersectionProscrite) / $recherche->getNombreIngredients();
  }

  // TODO: manque de surcharge de méthodes pour avoir correspondance de nom
  //       avec la classe mère....
  public static function getRecettesCorrespondantesPossedantIngredients(array $categoriesSouhaites, Recherche $recherche): array
  {
    $recettesCorrespondantes = [];
    foreach (parent::getRecettesPossedantIngredients($categoriesSouhaites) as $r) {
      $recettesCorrespondantes = new RecetteCorrespondante($r->getIndice(), false, $recherche);
    }

    return recettesCorrespondantes;
  }

  protected function afficherTitre(bool $detaille)
  {
    parent::afficherTitre($detaille); ?>
    <p>
      Correspondance&nbsp;:
<?php printf('%3.0f%%', $this->scoreCorrespondance * 100.); ?>
    </p>
<?php }
  }
