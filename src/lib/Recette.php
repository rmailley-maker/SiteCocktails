<?php
include 'resources/Donnees.inc.php';
include 'Ingredient.php';

class Recette
{
    public $indRecette;

    public function __construct($indRecette)
    {
        $this->indRecette = $indRecette;
    }

    /***
     *
     * @param $categorie
     * @return array avec toutes les indices des recettes possédant l'ingrédient passé en paramètre ou ayant des
     * ingrédients dont les super-catégories sont l'ingrédient recherché.
     */
    public static function getRecettesPossedantIngredient($categorie)
    {
        global $Recettes;
        $res = [];
        // On parcourt toutes les recettes.
        foreach ($Recettes as $indRecette => $recette) {
            $recetteCourante = new Recette($indRecette);
            // On récupères les ingrédients à l'indice 'index' de chaque recette.
            $lesIngredients = $recetteCourante->getInformations('index');
            foreach ($lesIngredients as $ingredientCourant) {
                $ingredientObjet = new Ingredient($ingredientCourant);
                // Pour chaque ingrédient de chaque recette, on trouve ces super-catégories.
                $lesSuperCategories = $ingredientObjet->getToutesSuperCategorie();
                // Si dans toutes les super-catégories, il y a l'ingrédient recherché on met la recette dans
                // le tableau 'res'.
                if (in_array($categorie, $lesSuperCategories)) {
                    $res[$indRecette] = $indRecette;
                }
            }
        }

        return $res;
    }

    /***
     * permet d'obtenir des informations à propos d'un cocktail.
     * @param $informationNecessaire string qui permet de spécifier l'information grâce à l'indice dans le tableau.
     * Par exemple, on peut récupérer les ingrédients à l'indice "index" au deuxième niveau du tableau $Recettes.
     * @return array|mixed qui contient les informations.
     */
    private function getInformations($informationNecessaire)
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
    public function getTitre()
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
     */
    public function getAffichage($detaille)
    {
        $titreRecette = $this->getTitre();
        // Si on veut l'affichage détaillé, les ingrédients détaillés se récupère à l'indice "ingredients".
        if ($detaille) {
            $ingredients = $this->getInformations('ingredients');
        } else {
            $ingredients = $this->getInformations('index');
        }
        echo '
        <div>
';

        if ($detaille) {
            echo "
            <h2>$titreRecette</h2>
";
        } else {
            echo '
        <a href="?titre=' . str_replace(' ', '_', $titreRecette) . '">' . $titreRecette . '</a>
';
        } ?>
        <img src="<?php echo $this->getNomImage(); ?>" alt="<?php echo $titreRecette; ?>"/>
        <ul>
            <?php
            foreach ($ingredients as $ingredient) {
                echo "
                <li>$ingredient</li>
";
            } ?>
        </ul>
        <?php
        if ($detaille) {
            $preparation = $this->getInformations('preparation');
            echo "
            <p>$preparation</p>
";
        }
        echo '
        <div/>
'; ?>

        <?php
    }

    /***
     * @return string du nom de l'image. Si l'image correspondant au cocktail n'existe pas, elle renvoit l'image
     * par défaut.
     */
    private function getNomImage()
    {
        $nomFichierProbable = 'resources/Photos/' . ucfirst(str_replace(' ', '_', strtolower($this->getTitre()))) . '.jpg';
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

print_r(Recette::getTitreDeToutesLesRecettes());

print_r(Recette::getRecettesPossedantIngredient('Aliment'));*/
?>