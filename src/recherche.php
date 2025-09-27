<?php
require_once 'lib/Cocktail.php';

use Cocktail\Recherche\ExceptionRechercheCitationNonTerminee;

use function Cocktail\Recherche\lireCriteresDeRecherche;

?>
<article>
  <h1>R&eacute;sultats de recherche</h1>
  <section>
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
<?php }
  } catch (ExceptionRechercheCitationNonTerminee $_) { ?>
    <p>
      Probl&egrave;me de syntaxe dans votre requ&ecirc;te&nbsp;:
      nombre impair de double-quotes
    </p>
    <?php } ?>
  </section>
  <section>
<?php $ingredient = new Cocktail\Ingredient($ingredientsDesires[0]);
$indicesRecettes = Cocktail\Recette::getRecettesPossedantIngredient($ingredient->nomIngredient);
foreach ($indicesRecettes as $indicesRecette) {
  $recettes = new Cocktail\Recette($indicesRecette);
  $recettes->getAffichage(false);
}
print_r($recettes); ?>
  </section>
</article>
