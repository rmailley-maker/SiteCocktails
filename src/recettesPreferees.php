<h1>Mes recettes préférées</h1>
<script>
    $(document).ready(function() {
        $('button').click(function() {
            //Quand on est sur la page 'recettePreferees', on souhaite cacher toute la recette dès qu'on clique
            //sur le bouton coeur. Ici, on a pas besoin de faire le distinguo car si une recette s'affiche ici, c'est
            //qu'on est sur un coeur plein.
            $(this).closest('.recette').hide();
            //Si le nombre de recettes visibles est 0, on affiche le texte.
            if($('#grille-recettes .recette:visible').length === 0)
                $('#grille-recettes').text('Vous n\'avez pas encore de recettes préférées.');

        });
    });
</script>
<?php
require_once __DIR__.'/lib/Cocktail.php';

use Cocktail\Recette;

// Si on a 'indice' dans le tableau GET cela signifie qu'on doit soit ajouter ou supprimer une recette
// du tableau des recettes préférées stocké dans la variable de session.
if (isset($_GET['indice'])) {
  if (isset($_SESSION['recettesPreferees'][$_GET['indice']])) {
    unset($_SESSION['recettesPreferees'][$_GET['indice']]);
  } else {
    $_SESSION['recettesPreferees'][$_GET['indice']] = $_GET['indice'];
  }
}

// Je vérifie également si le tableau est vide, car il peut exister mais être vide. Dans le cas vide, cela signifie que
// l'utilisateur n'a pas de recettes préférées ainsi on veut afficher le texte.
if (isset($_SESSION['recettesPreferees']) && count($_SESSION['recettesPreferees']) > 0) { ?>
  <div id="grille-recettes">
<?php
foreach ($_SESSION['recettesPreferees'] as $indice) {
  $recette = new Recette($indice, true);
  $recette->afficher(false);
} ?>
  </div>
<?php } else { ?>
    <p>Vous n'avez pas encore de recettes préférées.</p>

<?php
}
?>
