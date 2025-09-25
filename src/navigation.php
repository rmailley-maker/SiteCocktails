<?php
include("resources/Donnees.inc.php");
include("Recette.php");
include_once("Ingredient.php");
$filAriane = array();
$sousCategories = array();
if (isset($_GET["categorieCourante"])) {
    $categorieCourante = $_GET["categorieCourante"];
    if (isset($_SESSION["fil"])) {
        $filAriane = $_SESSION["fil"];
    }
} else {
    $categorieCourante = "Aliment";
}
$ing = new Ingredient($categorieCourante);
$filAriane[] = $categorieCourante;
$sousCategories = $ing->getSousCategorie();


?>
    <div>
        <h3>Aliment courant</h3>
        <?php
        //construction de l'affichage du fil Ariane. On renverse la liste pour avoir en premier la première catégorie
        //sélectionnée
        $affichageFilAriane = "";
//Je récupère l'indice de la categorieCourante dans le filAriane pour pouvoir supprimer les éléments se trouvant
//après. Cela permet losque l'utilisateur, sélectionne une catégorie se trouvant déjà dans le fil ariane de
//pouvoir afficher le chemin parcouru pour arriver à cette catégorie. En effet, il faut suppimer toutes les sous
//catégories précédemment visitées à partir de la catégorie courante.
$indice = array_search($categorieCourante, $filAriane);
if ($indice !== false) {
    $filAriane = array_slice($filAriane, 0, $indice+1);
}
$_SESSION["fil"] = $filAriane;

foreach ($filAriane as $categorie) {
    $affichageFilAriane .= "<a href=\"?page=navigation&categorieCourante=$categorie\">" . $categorie. "</a> / ";
}
echo $affichageFilAriane;
?>
        <p>Sous-catégories&nbsp;:</p>
        <ul>
            <?php
            //affichage des sous-catégories de la catégorie courante.
            if (!empty($sousCategories)) {
                foreach ($sousCategories as $categorie) {
                    echo "
            <li><a href=\"?page=navigation&categorieCourante=$categorie\">" . $categorie . "</a></li>
";
                }
            }
?>
        </ul>
    </div>
<?php
