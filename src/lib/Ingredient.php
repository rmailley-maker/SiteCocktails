<?php

namespace Cocktail;

require_once __DIR__.'/Ressource.php';
require_once __DIR__.'/Exception.php';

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
    if (!isset(Ressource::getHierarchie()[$nom])) {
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
    // tableau retourné avec toutes les super-catégories et l'ingrédient
    // lui-même.
    $res[$this->nom] = $this->nom;
    // super-catégories directes de l'ingrédient concerné.
    // 'Aliment' n'a pas de super-catégorie.
    if (isset(Ressource::getHierarchie()[$this->nom]['super-categorie'])) {
      $lesSuperCategorieCourantes = Ressource::getHierarchie()[$this->nom]['super-categorie'];
    }
    // on va remonter la "branche" des super-catégories jusqu'à la
    // super-catégorie "Aliment".
    while (!empty($lesSuperCategorieCourantes)) {
      // ici, on stocke temporairement les super-catégories des catégories
      // actuelles
      $superCategoriesSuperieures = [];
      foreach ($lesSuperCategorieCourantes as $categorie) {
        $res[$categorie] = $categorie;
        if (isset(Ressource::getHierarchie()[$categorie]['super-categorie'])) {
          foreach (Ressource::getHierarchie()[$categorie]['super-categorie'] as $superCategorie) {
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
    $res = [];
    if (isset(Ressource::getHierarchie()[$this->nom]['sous-categorie'])) {
      $res = Ressource::getHierarchie()[$this->nom]['sous-categorie'];
    }

    return $res;
  }
}

/* = new Ingredient('Cerise');
print_r($ing1->getToutesSuperCategorie());
print_r($ing1->getSousCategorie());*/
