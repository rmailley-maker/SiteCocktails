<?php
require_once __DIR__.'/lib/Cocktail.php';

Cocktail\initialiserEnvironnement();
session_start();
if (!isset($_SESSION['recettesPreferees'])) {
  $_SESSION['recettesPreferees'] = [];
}
if (isset($_GET['recherche'])) {
  $champDeRecherche = $_GET['recherche'];
} else {
  $champDeRecherche = '';
}

require_once __DIR__.'/lib/Cocktail.php';

$reponseInscription = '';
$reponseConnexion = '';

if (isset($_POST['inscrire'])) {
  try {
    Cocktail\inscrire(
      $_POST['inscription_login'] ?? '',
      $_POST['inscription_mot_de_passe'] ?? '',
      $_POST['inscription_nom'] ?? '',
      $_POST['inscription_prenom'] ?? '',
      $_POST['inscription_sexe'] ?? '',
      $_POST['inscription_date_naissance'] ?? ''
    );
    $_SESSION['login'] = $_POST['inscription_login'];
  } catch (Exception $e) {
    $reponseInscription = 'Erreur : '.$e->getMessage();
  }
} elseif (isset($_POST['profil'])) {
  try {
    Cocktail\modifierProfil(
      $_POST['inscription_nom'] ?? '',
      $_POST['inscription_prenom'] ?? '',
      $_POST['inscription_sexe'] ?? '',
      $_POST['inscription_date_naissance'] ?? ''
    );
    $reponseInscription = 'Le profil a bien été modifié';
  } catch (Exception $e) {
    $reponseInscription = 'Erreur : '.$e->getMessage();
  }
} elseif (isset($_POST['connecter'])) {
  try {
    Cocktail\connecter($_POST['connexion_login'] ?? '', $_POST['connexion_mot_de_passe'] ?? '');
  } catch (Cocktail\ExceptionUtilisateur $e) {
    $reponseConnexion = 'Erreur : '.$e->getMessage();
  }
} elseif (isset($_GET['deconnecter'])) {
  Cocktail\deconnecter();
  header('Location: index.php');
}

?>
<!DOCTYPE html>
<html lang="fr">
  <head>
      <title><?php if (isset($_GET['page'])) {
        echo ucfirst($_GET['page']);
      } else {
        echo 'Cocktails';
      } ?></title>
      <meta charset="utf-8"/>
      <link rel="stylesheet" href="./css/style.css" type="text/css" media="screen"/>
      <script src="./js/jquery-3.7.1.min.js"></script>
  </head>
  <body>
    <script>
        //Cet évènement sur DOMContentLoaded est obligatoire pour
        //associer l'évènement sur les boutons car sinon les boutons
        // sont inconnus. En effet, les boutons sont du code généré avec PHP.
        $(document).ready(function() {
            const coeurVide = "♡";
            const coeurPlein = "❤️";
            $('button').click(function() {
                const indice = $(this).val();
                if($(this).text() === coeurPlein) {
                    console.log("plein");
                    $(this).text(coeurVide);
                } else {
                    console.log("vide");
                    $(this).text(coeurPlein);
                }

                $.get("index.php", {page : "recettesPreferees", indice: indice});
            });
        });
    </script>
    <header>
      <nav>
        <ul>
          <li><a href="?page=navigation">Navigation</a></li>
          <li><a href="?page=recettesPreferees">Recettes ❤️</a></li>
          <li>
            <label for="recherche">Recherche&nbsp;:</label>
            <form action="#" method="GET">
              <input type="text" name="recherche" id="recherche"
                     value="<?php if (isset($_GET['recherche'])) {
                       echo htmlspecialchars($_GET['recherche']);
                     } ?>" />
              <input type='hidden' name='page' value='recherche' />
              <input type="submit" value="Rechercher" />
            </form>
          </li>
          <li><?php require_once __DIR__.'/zone_utilisateur.php'; ?></li>
        </ul>
      </nav>
    </header>
    <main>
<?php $pagesPossibles = ['navigation', 'recettesPreferees', 'recherche', 'inscription'];
if (isset($_GET['page'])) {
  if (in_array($_GET['page'], $pagesPossibles)) {
    if ('navigation' == $_GET['page']) {
      require_once __DIR__.'/'.$_GET['page'].'.php';
    } else { ?>
        <article>
            <?php require_once __DIR__.'/'.$_GET['page'].'.php'; ?>
        </article>
      <?php }
    } else { ?>
      <h1>Erreur 404&nbsp;: Page non trouv&eacute;e</h1>
<?php }
    } else { ?>
      <div class="accueil">
        <h1>Bienvenue sur le site de cocktails</h1>
        <p>Cliquez sur "Navigation" pour découvrir les différentes recettes !</p>
      </div>
<?php } ?>
    </main>
    <footer>&copy;Cocktails by Rudy, Thomas et Ken</footer>
  </body>
</html>
