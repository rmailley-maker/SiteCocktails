<?php

namespace Cocktail;

require_once __DIR__.'/Ingredient.php';
require_once __DIR__.'/Exception.php';
require_once __DIR__.'/Ressource.php';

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
  private $indice;
  private $estRecettePreferee;

  /**
   * @throws ExceptionRecetteInexistante si l'indice de la recette n'existe
   *                                     pas dans le tableau `$Recettes`
   */
  public function __construct(int $indice, bool $estRecettePreferee = false)
  {
    if ($indice < 0 || $indice > count(Ressource::getRecettes())) {
      throw new ExceptionRecetteInexistante('Cette recette n\'existe pas');
    }
    $this->indice = $indice;
    $this->estRecettePreferee = $estRecettePreferee;
  }

  public function getIndice(): int
  {
    return $this->indice;
  }

  /***
   *
   * @param array $categoriesSouhaites avec les `string` des noms des
   *                                   ingredients souhaités.
   * @param array $inverserRecherche pour trouver les recettes ne
   *                                 correspondant pas aux ingrédients
   *                                 souhaités.
   * @return array avec des objets recettes possédant au moins un des
   *               ingrédients passé en paramètre ou ayant des
   *               ingrédients dont les super-catégories sont un des
   *               ingrédients recherchés.
   */
  public static function getRecettesPossedantIngredients(
    array $categoriesSouhaites,
    bool $inverserRecherche = false): array
  {
    // Permet la création dynamique de filles de Recettes.
    $classe = get_called_class();
    $res = [];
    // On parcourt toutes les recettes.
    foreach (Ressource::getRecettes() as $indice => $recette) {
      $recetteCourante = new Recette($indice);
      // On récupères les ingrédients à l'indice 'index' de chaque recette.
      $lesIngredients = $recetteCourante->getIndex();
      foreach ($lesIngredients as $ingredientCourant) {
        $ingredientObjet = new Ingredient($ingredientCourant);
        // Pour chaque ingrédient de chaque recette, on trouve ces
        // super-catégories.
        $lesSuperCategories = $ingredientObjet->getToutesSupersCategories();
        // Si dans toutes les super-catégories, il y a l'ingrédient recherché
        // on met la recette dans le tableau 'res'.
        foreach ($categoriesSouhaites as $categorieCouranteSouhaitee) {
          if ((!$inverserRecherche
              && in_array($categorieCouranteSouhaitee, $lesSuperCategories))
              || ($inverserRecherche
              && !in_array($categorieCouranteSouhaitee, $lesSuperCategories))) {
            $res[$indice] = new $classe($indice);
          }
        }
      }
    }

    return $res;
  }

  // TODO: renommer cela pour éviter de confondre avec getIndice
  /***
   * @return array|mixed de `string` des ingredients de chaque recette
   */
  public function getIndex()
  {
    return $this->getInformations('index');
  }

  public function getIngredients()
  {
    // TODO: noms de variables nazes, à changer
    $ingredients = [];
    foreach ($this->getIndex() as $ingredientsDIndex) {
      $ingredients[] = new Ingredient($ingredientsDIndex);
    }

    return $ingredients;
  }

  /***
   * permet d'obtenir des informations à propos d'un cocktail.
   * @param $informationNecessaire string qui permet de spécifier
   *                               l'information grâce à l'indice dans le
   *                               tableau. Par exemple, on peut récupérer
   *                               les ingrédients à l'indice "index" au
   *                               deuxième niveau du tableau $Recettes.
   * @return array|mixed qui contient les informations.
   */
  private function getInformations(string $informationNecessaire)
  {
    $information = [];
    foreach (Ressource::getRecettes() as $recette) {
      if ($recette['titre'] == $this->getTitre()) {
        // Si on veut les ingredients détaillés, on doit retirer les '|'
        // entre chaque ingredient.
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
    return Ressource::getRecettes()[$this->indice]['titre'];
  }

  protected function afficherDivOuvrante()
  { ?>
    <div class="recette">
        <div class="recette-titre">
<?php }

  protected function afficherTitre(bool $detaille)
  {
    // Pour savoir quel coeur on doit afficher dans le bouton
    $coeurPlein = '❤️';
    $coeurVide = '♡';
    if ($this->estRecettePreferee) {
      $coeur = $coeurPlein;
    } else {
      $coeur = $coeurVide;
    }
    if ($detaille) { ?>
      <h2><?php echo $this->getTitre(); ?></h2>
      <?php } else { ?>
      <a href="?page=navigation&recette=<?php echo $this->indice; ?>&prefere=<?php echo $this->estRecettePreferee; ?>">
      <?php echo $this->getTitre(); ?>
      </a>
<?php } ?>
       <button title="Informe si cette recette est préférée"
               value="<?php echo $this->indice; ?>"><?php echo $coeur; ?></button>
<?php }

  protected function afficherDeLImageALaDivFermante(bool $detaille)
  {
    // Si on veut l'affichage détaillé, les ingrédients détaillés se récupère
    // à l'indice "ingredients".
    if ($detaille) {
      $ingredients = $this->getInformations('ingredients');
    } else {
      $ingredients = $this->getIndex();
    }
    ?>
      </div>
      <img src="<?php echo $this->getNomImage(); ?>"
           alt="<?php echo $this->getTitre(); ?>"/>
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
<?php }

  /***
   * Fonction qui permet l'affichage d'une recette
   *
   * @param boolean $detaille qui permet de préciser si on veut soit un
   *                          affichage synthétique soit un affichage
   *                          détaillé du cocktail. Si on est dans un
   *                          affichage synthétique, il faut que le
   *                          titre soit un lien vers l'affichag détaillé.
   *                          Si on est dans un affichage détaillé, il faut
   *                          la liste des ingrédients détaillée, la
   *                          préparation du cocktail et le titre du cocktail
   *                          n'est plus un lien.
   */
  public function afficher(bool $detaille)
  {
    $this->afficherDivOuvrante();
    $this->afficherTitre($detaille);
    $this->afficherDeLImageALaDivFermante($detaille);
  }

  /***
   * @return string du nom de l'image. Si l'image correspondant au cocktail
   *                n'existe pas, elle renvoit l'image par défaut.
   */
  private function getNomImage(): string
  {
    // Il faut retirer les accents des noms de cocktails. En effet, les noms
    // des fichiers sont sans accents.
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

  public function estRecettePreferee(bool $pref)
  {
    $this->estRecettePreferee = $pref;
  }
}

?>
