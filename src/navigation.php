<?php

use Cocktail\Recette;

require_once __DIR__.'/lib/Cocktail.php';
$filAriane = [];
$sousCategories = [];
// Si il y a l'indice 'recette' dans le tableau $_GET, cela correspond à l'affichage détaillée d'une recette.
if (isset($_GET['recette'])) {
  try {
    $recette = new Recette($_GET['recette']);
    $score = null;
    // On vérifie si on a également le score de correspondance fourni. Si oui, on l'affiche.
    if (isset($_GET['score'])) {
      $score = $_GET['score'];
    } ?>
    <article>
<?php $recette->afficher(true, $score); ?>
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
  <div id="grille-recettes">
<?php
$indicesRecettesAAfficher = Recette::getRecettesPossedantIngredients((array) $categorieCourante);
foreach ($indicesRecettesAAfficher as $indiceRecette) {
  try {
    $recetteCourante = new Recette($indiceRecette);
  } catch (Cocktail\ExceptionRecetteInexistante $e) {
    echo 'Erreur 404: '.$e->getMessage();
  }
  $recetteCourante->afficher(false);
}
?>
  </div>
</article>
<?php
