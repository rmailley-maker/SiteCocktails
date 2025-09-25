<?php
include("resources/Donnees.inc.php");

class Ingredient
{
    public $nomIngredient;

    public function __construct($nomIngredient)
    {
        $this->nomIngredient = $nomIngredient;
    }

    /***
     * @return array avec toutes les super-catégories d'un ingrédient jusqu'à remonter à la super-catégorie 'Aliment'.
     */
    public function getToutesSuperCategorie()
    {
        global $Hierarchie;
        //tableau retourné avec toutes les super-catégories et l'ingrédient lui-même.
        $res[$this->nomIngredient] = $this->nomIngredient;
        //super-catégories directes de l'ingrédient concerné. 'Aliment' n'a pas de super-catégorie.
        if (isset($Hierarchie[$this->nomIngredient]['super-categorie'])) {
            $lesSuperCategorieCourantes = $Hierarchie[$this->nomIngredient]["super-categorie"];
        }
        //on va remonter la "branche" des super-catégories jusqu'à la super-catégorie "Aliment".
        while (!empty($lesSuperCategorieCourantes)) {
            //ici, on stocke temporairement les super-catégories des catégories actuelles
            $superCategoriesSuperieures = array();
            foreach ($lesSuperCategorieCourantes as $categorie) {
                $res[$categorie] = $categorie;
                if (isset($Hierarchie[$categorie]["super-categorie"])) {
                    foreach ($Hierarchie[$categorie]["super-categorie"] as $superCategorie) {
                        $superCategoriesSuperieures[$superCategorie] = $superCategorie;
                    }
                }
            }
            //On transverse le tableau $superCategoriesSuperieures dans $lesSuperCategorieCourantes pour continuer les
            //les itérations.
            unset($lesSuperCategorieCourantes);
            $lesSuperCategorieCourantes = $superCategoriesSuperieures;

        }
        return $res;
    }

    public function getSousCategorie()
    {
        global $Hierarchie;
        $res = array();
        if (isset($Hierarchie[$this->nomIngredient]['sous-categorie'])) {
            $res = $Hierarchie[$this->nomIngredient]['sous-categorie'];
        }
        return $res;
    }
}

/* = new Ingredient('Cerise');
print_r($ing1->getToutesSuperCategorie());
print_r($ing1->getSousCategorie());*/
