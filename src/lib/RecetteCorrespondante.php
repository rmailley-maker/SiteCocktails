<?php

namespace Cocktail;

require_once __DIR__.'/Recette.php';
require_once __DIR__.'/Exception.php';

class ExceptionRecetteCorrespondanteSansScoreCalcule extends Exception\ExceptionCocktail
{
  public function __construct(
    $message,
    $code = 0,
    ?Throwable $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}

class RecetteCorrespondante extends Recette
{
  private $scoreCorrespondance;
  private $recherche;

  public function __construct($indice, $estRecettePreferee = false)
  {
    parent::__construct($indice, $estRecettePreferee);
    $this->scoreCorrespondance = null;
  }

  public function calculerScoreCorrespondance($recherche)
  {
    $ingredients = [$this->getIngredients()];
    foreach ($ingredients[0] as $ingredient) {
      $ingredients[] = $ingredient->getToutesSupersCategories();
    }
    $ingredients = array_unique(array_merge(...$ingredients), SORT_REGULAR);
    $intersectionDesire = count(array_intersect(
      $recherche->getIngredientsDesires(),
      $ingredients));
    $intersectionProscrite = 0;
    foreach ($recherche->getIngredientsProscrits() as $ingredientProscrit) {
      if (!in_array($ingredientProscrit, $ingredients)) {
        ++$intersectionProscrite;
      }
    }
    // Si le nombre d'ingrédients est vide, cette ligne lance une exception.
    // Il devrait être impossible d'instancier une RecetteCorrespondante sans
    // ingrédients à rechercher donc cette vérification doit se faire en amont.
    $this->scoreCorrespondance = ($intersectionDesire + $intersectionProscrite)
        / $recherche->getNombreIngredients();
    // Ici on fait du zèle avec Intval parceque floor retourne un flottant
    // (PHP... *soupir*) mais en pratique ça ne devrait rien changer, la
    // précision des entiers étant inférieure à celle des flottants.
    $this->scoreCorrespondance = intval(floor($this->scoreCorrespondance * 100.));
  }

  public function getScoreCorrespondance()
  {
    if (null === $this->scoreCorrespondance) {
      throw new ExceptionRecetteCorrespondanteSansScoreCalcule('Score indéfini car non calculé.');
    }

    return $this->scoreCorrespondance;
  }

  protected function afficherTitre(bool $detaille)
  {
    parent::afficherTitre($detaille); ?>
    <p>
      Correspondance&nbsp;:
<?php printf('%3.0d%%', $this->scoreCorrespondance); ?>
    </p>
<?php
  }

  public function afficher(bool $detaille)
  {
    if (null === $this->scoreCorrespondance) {
      throw new ExceptionRecetteCorrespondanteSansScoreCalcule("Impossible d'afficher une recette correspondante sans score calculé.");
    }
    if ($this->scoreCorrespondance <= 0) {
      return;
    }
    parent::afficher($detaille);
  }

  public static function compare($recetteA, $recetteB)
  {
    $diffScore = $recetteB->scoreCorrespondance - $recetteA->scoreCorrespondance;
    if (0 === $diffScore) {
      return strcmp($recetteA->getTitre(), $recetteB->getTitre());
    }

    return $diffScore;
  }
}
