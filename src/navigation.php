<?php

require_once __DIR__.'/lib/Cocktail.php';

use Cocktail\Recette;

$filAriane = [];
$sousCategories = [];
// Si il y a l'indice 'recette' dans le tableau $_GET, cela correspond à l'affichage détaillée d'une recette.
if (isset($_GET['recette'])) {
  try {
    // On vérifie si l'indice de la recette est dans le tableau des recettes préférés dans le tableau de session.
    $estPrefere = isset($_SESSION['recettesPreferees'][$_GET['recette']]);
    $recette = new Recette($_GET['recette'], $estPrefere);
    ?>
    <article>
      <h1>Affichage détaillé de recette</h1>
<?php $recette->afficher(true); ?>
    </article>
<?php } catch (Cocktail\ExceptionRecetteInexistante $e) {
  echo '<h2>Erreur 404: '.$e->getMessage().'</h2>';
}
  exit(0);
}
if (isset($_GET['categorieCourante'])) {
  $categorieCourante = str_replace('_', ' ', $_GET['categorieCourante']);
  if (isset($_SESSION['fil'])) {
    $filAriane = $_SESSION['fil'];
  }
} else {
  $categorieCourante = 'Aliment';
}
try {
  $ing = new Cocktail\Ingredient($categorieCourante);

  $filAriane[] = $categorieCourante;
  $sousCategories = $ing->getSousCategorie();

  ?>
<nav>
  <h3>Aliment courant</h3>
<?php
  // construction de l'affichage du fil Ariane. On renverse la liste pour avoir en premier la première catégorie
  // sélectionnée
  $affichageFilAriane = '';
  // Je récupère l'indice de la categorieCourante dans le filAriane pour pouvoir supprimer les éléments se trouvant
  // après. Cela permet losque l'utilisateur, sélectionne une catégorie se trouvant déjà dans le fil ariane de
  // pouvoir afficher le chemin parcouru pour arriver à cette catégorie. En effet, il faut suppimer toutes les sous
  // catégories précédemment visitées à partir de la catégorie courante.
  $indice = array_search($categorieCourante, $filAriane);
  if (false !== $indice) {
    $filAriane = array_slice($filAriane, 0, $indice + 1);
  }
  $_SESSION['fil'] = $filAriane;

  foreach ($filAriane as $categorie) {
    $affichageFilAriane .= '<a href="?page=navigation&categorieCourante='.str_replace(' ', '_', $categorie).
            '">'.$categorie.'</a> / ';
  }
  // On souhaite retirer le dernier slash du fil ariane.
  echo rtrim($affichageFilAriane, ' / ');
  ?>
    <p>Sous-catégories&nbsp;:</p>
    <ul>
<?php
  // affichage des sous-catégories de la catégorie courante.
  if (!empty($sousCategories)) {
    foreach ($sousCategories as $categorie) {?>
        <li><a href="?page=navigation&categorieCourante=<?php echo str_replace(' ', '_', $categorie); ?>">
            <?php echo $categorie; ?></a></li>
<?php }
    }
  ?>
  </ul>
</nav>
<article>
  <h1>Liste des cocktails</h1>
  <div id="grille-recettes">
<?php
  $recettesAAfficher = Recette::getRecettesPossedantIngredients([$categorieCourante]);
  foreach ($recettesAAfficher as $recetteAAfficher) {
    // Si l'indice de la recette se trouve dans le tableau des recettes préférées, on doit avoir le bouton coeur plein.
    // Ainsi, on met le booléen 'estRecettePreferee' à true, pour obtenir un affichage en conséquence.
    if (isset($_SESSION['recettesPreferees'][$recetteAAfficher->getIndice()])) {
      $recetteAAfficher->estRecettePreferee(true);
    }
    $recetteAAfficher->afficher(false);
  }
  ?>
  </div>
</article>
<?php
} catch (Cocktail\ExceptionIngredientNonReconnu $e) {
  echo 'Erreur 404: '.$e->getMessage();
}
?>
