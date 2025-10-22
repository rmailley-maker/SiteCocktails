<?php

use Cocktail\Ressource;

require_once __DIR__.'/lib/Cocktail.php';

$reponseRenvoyee = '';

$nomEnregistree = '';
$prenomEnregistree = '';
$dateEnregistree = '';

$tousLesUtilisateurs = Ressource::getUtilisateurs();

if (isset($_POST['inscrire'])) {
  try {
    Cocktail\inscrire(
      $_POST['inscription_login'],
      $_POST['inscription_mot_de_passe'],
      $_POST['inscription_nom'],
      $_POST['inscription_prenom'],
      $_POST['inscription_sexe'],
      $_POST['inscription_date_naissance']
    );
    Cocktail\connecter($_POST['inscription_login'], $_POST['inscription_mot_de_passe']);

    /* On fait cette instruction car on a inscription.php et zone_utilisateur.php qui essayent en même temps
        d'accéder à la variable de session login. Il se peut que zone_utilisateur.php s'exécute avant
        inscription.php et donc qu'il accède à la variable avant qu'elle ne soit mis à jour ici,
        ce qui fait que l'utilisateur sera connecté, mais ne le verra pas, et devra rafraichir la page
        pour que ça se mette à jour. On fait donc le rafraichissement ici.
    */
    header('Location: index.php');
  } catch (Exception $e) {
    $reponseRenvoyee = 'Erreur : '.$e->getMessage();
  }
} elseif (isset($_POST['profil'])) {
  try {
    Cocktail\modifierProfil(
      $_POST['inscription_nom'],
      $_POST['inscription_prenom'],
      $_POST['inscription_sexe'],
      $_POST['inscription_date_naissance']
    );
    $tousLesUtilisateurs = Ressource::getUtilisateurs();
    $reponseRenvoyee = 'Le profil a bien été modifié';
  } catch (Exception $e) {
    $reponseRenvoyee = 'Erreur : '.$e->getMessage();
  }
}
?>
<div class="inscription">
    <h1><?php
            if (isset($_GET['profil'])) {
              echo 'Profil';
            } else {
              echo 'Inscription';
            }
?></h1>
    <form method="post">
        <fieldset title="Inscription" >
            <label for="inscription_login">Login(obligatoire)&nbsp;: </label>
            <input type="text" id="inscription_login" name="inscription_login" required
            <?php if (isset($_GET['profil'])) {
              echo 'disabled';
            } ?>/> <br />

            <label for="login_mot_de_passe">Mot de passe&nbsp;: </label>
            <input type="password" id="login_mot_de_passe" name="inscription_mot_de_passe"
            <?php if (isset($_GET['profil'])) {
              echo 'disabled';
            } ?>/> <br />

            <label for="nom">Nom de famille&nbsp;:</label>
            <input type="text" id="nom" name="inscription_nom"
                   value="<?php if (isset($_SESSION['login']) && isset($tousLesUtilisateurs[$_SESSION['login']]['nom'])) {
                     echo $tousLesUtilisateurs[$_SESSION['login']]['nom'];
                   } ?>" /> <br />

            <label for="prenom">Prénom&nbsp;: </label>
            <input type="text" id="prenom" name="inscription_prenom"
                   value="<?php if (isset($_SESSION['login']) && isset($tousLesUtilisateurs[$_SESSION['login']]['prenom'])) {
                     echo $tousLesUtilisateurs[$_SESSION['login']]['prenom'];
                   } ?>"/> <br />

            <label>Sexe&nbsp;:</label>

            <label for="sexe_homme">Homme&nbsp;:</label>
            <input type="radio" value="h" name="inscription_sexe" id="sexe_homme" <?php if (isset($_SESSION['login'])
                    && isset($tousLesUtilisateurs[$_SESSION['login']]['date_naissance'])
                    && 'h' == $tousLesUtilisateurs[$_SESSION['login']]['sexe']) {
              echo 'checked';
            } ?>/>

            <label for="sexe_femme">Femme&nbsp;:</label>
            <input type="radio" value="f" name="inscription_sexe" id="sexe_femme" <?php if (isset($_SESSION['login'])
                    && isset($tousLesUtilisateurs[$_SESSION['login']]['date_naissance'])
                    && 'f' == $tousLesUtilisateurs[$_SESSION['login']]['sexe']) {
              echo 'checked';
            } ?> />
            <br />

            <label for="date_naissance">Date de naissance&nbsp;:</label>
            <input type="date" id="date_naissance" name="inscription_date_naissance"
                   value="<?php if (isset($_SESSION['login']) && isset($tousLesUtilisateurs[$_SESSION['login']]['date_naissance'])) {
                     echo $tousLesUtilisateurs[$_SESSION['login']]['date_naissance'];
                   } ?>"/> <br />

            <input type="submit"
                   name="<?php
                   if (isset($_GET['profil'])) {
                     echo 'profil';
                   } else {
                     echo 'inscrire';
                   }?>"
                   value="<?php
            if (isset($_GET['profil'])) {
              echo 'Modifier mon profil';
            } else {
              echo "M'inscrire";
            }
?>" />
        </fieldset>
    </form>
    <p><?php echo $reponseRenvoyee; ?></p>
</div>
