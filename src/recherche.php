<?php
global $Recettes;
require_once __DIR__.'/lib/Cocktail.php';

use Cocktail\Recherche\ExceptionRechercheCitationNonTerminee;

use function Cocktail\Recherche\lireCriteresDeRecherche;

?>
<article>
  <section>
  <h1>Recherche de recettes</h1>
  <h2>Informations sur la recherche</h2>
<?php try {
  list($ingredientsDesires, $ingredientsProscrits, $ingredientsIndetermine) = lireCriteresDeRecherche($champDeRecherche);
  if (0 !== count($ingredientsDesires)) { ?>
    <p>
      Liste des aliments souhait&eacute;s&nbsp;:
      <?php echo implode(', ', $ingredientsDesires); ?>
    </p>
<?php }
  if (0 !== count($ingredientsProscrits)) { ?>
    <p>
      Liste des aliments non souhait&eacute;s&nbsp;:
      <?php echo implode(', ', $ingredientsProscrits); ?>
    </p>
<?php }
  if (0 !== count($ingredientsIndetermine)) { ?>
    <p>
      &Eacute;l&eacute;ments non reconnus dans la requ&ecirc;te&nbsp;:
      <?php echo implode(', ', $ingredientsIndetermine); ?>
    </p>
<?php } ?>
  </section>
  <section>
  <h2>R&eacute;sultats de recherche</h2>
<?php $nombreIngredients = (count($ingredientsDesires) + count($ingredientsProscrits));
  if (0 === $nombreIngredients) { ?>
    <p>
      Probl&egrave;me dans votre requ&eacute;te : recherche impossible.
    </p>
<?php } else { ?>
    <div id="grille-recettes">
<?php $indicesRecettes = [];
  // TODO: que faire en cas de collision ?
  //       (ingrédient désiré et proscrit à la fois)
  foreach ($ingredientsDesires as $ingredient) {
    $indicesRecettesCourants = Cocktail\Recette::getRecettesPossedantIngredients([$ingredient]);
    $indicesRecettes = array_merge($indicesRecettes, $indicesRecettesCourants);
  }
  require_once 'resources/Donnees.inc.php';
  // TODO:
  // Créer un tableau par différenciation c'est moche, il faudrait une fonction
  // dans lib/Recette.php pour chercher les recettes sans ingrédient(s) donnés.
  $recettesProscrites = $Recettes;
  foreach ($recettesProscrites as $indiceRecette => $recette) {
    if (isset($recette['index'])) {
      foreach ($ingredientsProscrits as $ingredient) {
        if (in_array($ingredient, $recette['index'])) {
          unset($recettesProscrites[$indiceRecette]);
        }
      }
    }
  }
  // TODO: réécrire tout ça une fois l'API d'Ingredients/Recette stabilisée
  $indicesRecettes = array_merge($indicesRecettes, array_keys($recettesProscrites));
  $recettesTriees = [];
  foreach ($indicesRecettes as $indiceRecette) {
    $recette = new Cocktail\Recette($indiceRecette);
    $ingredientsRecette = $recette->getIndexRecette();
    $intersectionDesire = array_intersect($ingredientsDesires, $ingredientsRecette);
    $intersectionProscrite = 0;
    foreach ($ingredientsProscrits as $ingredient) {
      if (!in_array($ingredient, $ingredientsRecette)) {
        ++$intersectionProscrite;
      }
    }
    $score = (count($intersectionDesire) + $intersectionProscrite) / $nombreIngredients;
    // TODO: bien comprendre les scores à 0% (relire Donnees.inc.php)
    if (0 == $score) {
      continue;
    }
    $recettesTriees[$indiceRecette] = $score;
    // TODO: utiliser usort sur objet Recette au lieu de reconstruire.
    arsort($recettesTriees);
  }
  foreach ($recettesTriees as $indiceRecette => $score) {
    $recette = new Cocktail\Recette($indiceRecette);
    $recette->getAffichage(false, $score);
  }
} ?>
    </div>
<?php
} catch (ExceptionRechercheCitationNonTerminee $_) { ?>
    <p>
      Probl&egrave;me de syntaxe dans votre requ&ecirc;te&nbsp;:
      nombre impair de double-quotes
    </p>
    <?php } ?>
  </section>
</article>
