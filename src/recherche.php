<?php
require_once __DIR__.'/lib/Cocktail.php';

use Cocktail\ExceptionRechercheCitationNonTerminee;
use Cocktail\RecetteCorrespondante;

if (!isset($_GET['recherche'])) {
  $_GET['recherche'] = '';
}
?>
  <h1>Recherche de recettes</h1>
  <section>
    <h2>Informations sur la recherche</h2>
<?php try {
  $recherche = new Cocktail\Recherche($_GET['recherche']);
  $infosRechercheManquantes = true;
  if (0 !== count($recherche->getIngredientsDesires())) {
    $infosRechercheManquantes = false; ?>
    <p>
      Liste des aliments souhait&eacute;s&nbsp;:
      <?php echo implode(', ', $recherche->getIngredientsDesires()); ?>
    </p>
<?php }
  if (0 !== count($recherche->getIngredientsProscrits())) {
    $infosRechercheManquantes = false; ?>
    <p>
      Liste des aliments non souhait&eacute;s&nbsp;:
      <?php echo implode(', ', $recherche->getIngredientsProscrits()); ?>
    </p>
<?php }
  if (0 !== count($recherche->getChainesNonReconnues())) {
    $infosRechercheManquantes = false; ?>
    <p>
      &Eacute;l&eacute;ments non reconnus dans la requ&ecirc;te&nbsp;:
      <?php echo implode(', ', $recherche->getChainesNonReconnues()); ?>
    </p>
<?php }
  if ($infosRechercheManquantes) { ?>
    <p>
      Aucune information à afficher.
    </p>
<?php } ?>
  </section>
  <section>
    <h2>R&eacute;sultats de recherche</h2>
<?php if (0 === $recherche->getNombreIngredients()) { ?>
      <p>
        Probl&egrave;me dans votre requ&ecirc;te : recherche impossible.
      </p>
<?php } else { ?>
      <div id="grille-recettes">
<?php
  $recettesDesirees = RecetteCorrespondante::getRecettesPossedantIngredients($recherche->getIngredientsDesires());
  $recettesProscrites = RecetteCorrespondante::getRecettesPossedantIngredients($recherche->getIngredientsProscrits(), true);
  $recettesRecherchees = array_unique(array_merge($recettesDesirees, $recettesProscrites), SORT_REGULAR);
  foreach ($recettesRecherchees as $recette) {
    $recette->calculerScoreCorrespondance($recherche);
  }
  usort($recettesRecherchees, 'Cocktail\RecetteCorrespondante::compare');
  foreach ($recettesRecherchees as $recette) {
    // Si l'indice de la recette se trouve dans le tableau des recettes préférées, on doit avoir le bouton coeur plein.
    // Ainsi, on met le booléen 'estRecettePreferee' à true, pour obtenir un affichage en conséquence.
    if (isset($_SESSION['recettesPreferees'][$recette->getIndice()])) {
      $recette->estRecettePreferee(true);
    }
    $recette->afficher(false);
  } ?>
      </div>
<?php }
} catch (ExceptionRechercheCitationNonTerminee $_) { ?>
      <p>
        Probl&egrave;me de syntaxe dans votre requ&ecirc;te&nbsp;:
        nombre impair de double-quotes
      </p>
    <?php } ?>
  </section>
