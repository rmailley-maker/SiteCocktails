<?php
require_once 'lib/Cocktail.php';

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
    <div id="grille-recettes">
<?php
  $indicesRecettes = [];
  // TODO: que faire en cas de collision ?
  //       (ingrédient désiré et proscrit à la fois)
  foreach (array_merge($ingredientsDesires, $ingredientsProscrits) as $ingredient) {
    $indicesRecettesCourants = Cocktail\Recette::getRecettesPossedantIngredient($ingredient);
    $indicesRecettes = array_merge($indicesRecettes, $indicesRecettesCourants);
  }
  foreach ($indicesRecettes as $indiceRecette) {
    $recette = new Cocktail\Recette($indiceRecette);
    $ingredientsRecette = $recette->getInformations('index');
    $intersectionDesire = array_intersect($ingredientsDesires, $ingredientsRecette);
    $intersectionProscrite = array_intersect($ingredientsProscrits, $ingredientsRecette);
    // TODO: vérifier risque de division par 0 ?
    $score = (count($intersectionDesire) + count($intersectionProscrite)) / (count($ingredientsDesires) + count($ingredientsProscrits));
    // TODO: bien comprendre les scores à 0% (relire Donnees.inc.php)
    if (0 == $score) {
      continue;
    }
    $recette->getAffichage(false, $score);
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
