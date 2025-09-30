<?php

namespace Cocktail;

include __DIR__.'/../resources/Donnees.inc.php';

class ExceptionIngredientNonReconnu extends Exception\ExceptionCocktail
{
  private $nom;

  public function __construct(
    $nom,
    $code = 0,
    ?Throwable $previous = null)
  {
    parent::__construct(
      "$nom n'est pas un nom d'ingrédient reconnu.",
      $code,
      $previous);
    $this->nom = $nom;
  }

  public function getNom()
  {
    return $this->nom;
  }
}

class Ingredient
{
  private $nom;

  public function __construct($nom)
  {
    global $Hierarchie;
    if (!isset($Hierarchie[$nom])) {
      throw new ExceptionIngredientNonReconnu($nom);
    }
    $this->nom = $nom;
  }

  public function __toString()
  {
    return $this->getNom();
  }

  public function getNom()
  {
    return $this->nom;
  }

  /***
   * @return array avec toutes les `string` super-catégories d'un ingrédient
   *               jusqu'à remonter à la super-catégorie 'Aliment'.
   */
  public function getToutesSuperCategorie()
  {
    global $Hierarchie;
    // tableau retourné avec toutes les super-catégories et l'ingrédient
    // lui-même.
    $res[$this->nom] = $this->nom;
    // super-catégories directes de l'ingrédient concerné.
    // 'Aliment' n'a pas de super-catégorie.
    if (isset($Hierarchie[$this->nom]['super-categorie'])) {
      $lesSuperCategorieCourantes = $Hierarchie[$this->nom]['super-categorie'];
    }
    // on va remonter la "branche" des super-catégories jusqu'à la
    // super-catégorie "Aliment".
    while (!empty($lesSuperCategorieCourantes)) {
      // ici, on stocke temporairement les super-catégories des catégories
      // actuelles
      $superCategoriesSuperieures = [];
      foreach ($lesSuperCategorieCourantes as $categorie) {
        $res[$categorie] = $categorie;
        if (isset($Hierarchie[$categorie]['super-categorie'])) {
          foreach ($Hierarchie[$categorie]['super-categorie'] as $superCategorie) {
            $superCategoriesSuperieures[$superCategorie] = $superCategorie;
          }
        }
      }
      // On transverse le tableau $superCategoriesSuperieures dans
      // $lesSuperCategorieCourantes pour continuer les les itérations.
      unset($lesSuperCategorieCourantes);
      $lesSuperCategorieCourantes = $superCategoriesSuperieures;
    }

    return $res;
  }

  public function getSousCategorie()
  {
    global $Hierarchie;
    $res = [];
    if (isset($Hierarchie[$this->nom]['sous-categorie'])) {
      $res = $Hierarchie[$this->nom]['sous-categorie'];
    }

    return $res;
  }
}

/* = new Ingredient('Cerise');
print_r($ing1->getToutesSuperCategorie());
print_r($ing1->getSousCategorie());*/
