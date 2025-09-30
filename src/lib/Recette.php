<?php

namespace Cocktail;

include __DIR__.'/../resources/Donnees.inc.php';
include __DIR__.'/Ingredient.php';
require_once __DIR__.'/Exception.php';

class ExceptionRecetteInexistante extends Exception\ExceptionCocktail
{
  public function __construct(
    $message,
    $code = 0,
    ?Throwable $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}

class Recette
{
  public $indRecette;

  /**
   * @throws ExceptionRecetteInexistante si l'indice de la recette n'existe pas dans le tableau `$Recettes`
   */
  public function __construct($indRecette)
  {
    global $Recettes;
    if ($indRecette < 0 || $indRecette > count($Recettes)) {
      throw new ExceptionRecetteInexistante('Cette recette n\'existe pas');
    }
    $this->indRecette = $indRecette;
  }

  /***
   *
   * @param array $categoriesSouhaites avec les `string` des noms des ingredients souhaitées.
   * @return array avec des objets recettes possédant au moins un des ingrédients passé en paramètre ou ayant des
   * ingrédients dont les super-catégories sont un des ingrédients recherchés.
   */
  public static function getRecettesPossedantIngredients(array $categoriesSouhaites): array
  {
    global $Recettes;
    $res = [];
    // On parcourt toutes les recettes.
    foreach ($Recettes as $indRecette => $recette) {
      $recetteCourante = new Recette($indRecette);
      // On récupères les ingrédients à l'indice 'index' de chaque recette.
      $lesIngredients = $recetteCourante->getIndexRecette();
      foreach ($lesIngredients as $ingredientCourant) {
        $ingredientObjet = new Ingredient($ingredientCourant);
        // Pour chaque ingrédient de chaque recette, on trouve ces super-catégories.
        $lesSuperCategories = $ingredientObjet->getToutesSuperCategorie();
        // Si dans toutes les super-catégories, il y a l'ingrédient recherché on met la recette dans
        // le tableau 'res'.
        foreach ($categoriesSouhaites as $categorieCouranteSouhaitee) {
          if (in_array($categorieCouranteSouhaitee, $lesSuperCategories)) {
            $res[$indRecette] = $indRecette;
          }
        }
      }
    }

    return $res;
  }

  /***
   * @return array|mixed de `string` des ingredients de chaque recette
   */
  public function getIndexRecette()
  {
    return $this->getInformations('index');
  }

  /***
   * permet d'obtenir des informations à propos d'un cocktail.
   * @param $informationNecessaire string qui permet de spécifier l'information grâce à l'indice dans le tableau.
   * Par exemple, on peut récupérer les ingrédients à l'indice "index" au deuxième niveau du tableau $Recettes.
   * @return array|mixed qui contient les informations.
   */
  private function getInformations(string $informationNecessaire)
  {
    global $Recettes;
    $information = [];
    foreach ($Recettes as $recette) {
      if ($recette['titre'] == $this->getTitre()) {
        // Si on veut les ingredients détaillés, on doit retirer les '|' entre chaque ingredient.
        if ('ingredients' == $informationNecessaire) {
          $information = explode('|', $recette['ingredients']);
        } else {
          $information = $recette[$informationNecessaire];
        }
      }
    }

    return $information;
  }

  /***
   * @return string le titre de la recette
   */
  public function getTitre(): string
  {
    global $Recettes;

    return $Recettes[$this->indRecette]['titre'];
  }

  /***
   * Fonction qui permet l'affichage d'une recette
   * @param boolean $detaille qui permet de préciser si on veut soit un affichage synthétique soit
   * un affichage détaillé du cocktail. Si on est dans un affichage synthétique, il faut que le titre soit un lien
   * vers l'affichag détaillé. Si on est dans un affichage détaillé, il faut la liste des ingrédients détaillée,
   * la préparation du cocktail et le titre du cocktail n'est plus un lien.
   * @param int|null $scoreCorrespondance int score|null de pertinence de la recette lors de
   * son affichage dans le cadre d'une recherche.
   */
  public function getAffichage(bool $detaille, ?int $scoreCorrespondance = null)
  {
    $titreRecette = $this->getTitre();
    // Si on veut l'affichage détaillé, les ingrédients détaillés se récupère à l'indice "ingredients".
    if ($detaille) {
      $ingredients = $this->getInformations('ingredients');
    } else {
      $ingredients = $this->getIndexRecette();
    }
    ?>
    <div class="recette">
      <?php if ($detaille) { ?>
      <h2><?php echo $titreRecette; ?></h2>
      <?php } else { ?>
      <a href="?page=navigation&recette=<?php echo $this->indRecette; ?><?php if (null != $scoreCorrespondance) { ?>
      &score=<?php echo $scoreCorrespondance;
      } ?>">
        <?php echo $titreRecette;
        if (null !== $scoreCorrespondance) {
          printf(' - Correspondance: %3.0f%%', $scoreCorrespondance * 100.);
        } ?>
      </a>
      <?php } ?>
      <img src="<?php echo $this->getNomImage(); ?>"
           alt="<?php echo $titreRecette; ?>"/>
      <ul>
      <?php foreach ($ingredients as $ingredient) { ?>
        <li><?php echo $ingredient; ?></li>
      <?php } ?>
      </ul>
      <?php if ($detaille) { ?>
      <p>
        <?php echo $this->getInformations('preparation'); ?>
      </p>
      <?php } ?>
    </div>
    <?php
  }

  /***
   * @return string du nom de l'image. Si l'image correspondant au cocktail n'existe pas, elle renvoit l'image
   * par défaut.
   */
  private function getNomImage(): string
  {
    // Il faut retirer les accents des noms de cocktails. En effet, les noms des fichiers sont sans accents.
    $lettresAccents = [
      'à', 'â', 'ä', 'á', 'ã', 'å',
      'î', 'ï', 'ì', 'í',
      'ô', 'ö', 'ò', 'ó', 'õ', 'ø',
      'ù', 'û', 'ü', 'ú',
      'é', 'è', 'ê', 'ë',
      'ç', 'ÿ', 'ñ',
    ];
    $lettresSansAccents = [
      'a', 'a', 'a', 'a', 'a', 'a',
      'i', 'i', 'i', 'i',
      'o', 'o', 'o', 'o', 'o', 'o',
      'u', 'u', 'u', 'u',
      'e', 'e', 'e', 'e',
      'c', 'y', 'n',
    ];
    $nomSansAccents = str_replace($lettresAccents, $lettresSansAccents, strtolower($this->getTitre()));
    $nomFichierProbable = 'resources/Photos/'.ucfirst(str_replace(' ', '_', $nomSansAccents)).'.jpg';
    if (!file_exists($nomFichierProbable)) {
      return 'resources/Photos/default.jpg';
    } else {
      return $nomFichierProbable;
    }
  }
}

/*$recette1 = new Recette(4);
$recette1->getAffichage(false);

$recette2 = new Recette(0);
$recette2->getAffichage(true);

print_r(Recette::getRecettesPossedantIngredients((array) 'Framboise'));*/
?>
