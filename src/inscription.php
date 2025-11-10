<div class="inscription">
    <h1><?php
            if (isset($_GET['profil'])) {
              echo 'Profil';
            } else {
              echo 'Inscription';
            }
    $estSurInscriptionEtDejaInscrit = isset($_SESSION['login']) && !isset($_GET['profil']);
    ?></h1>
    <form method="post" <?php if ($estSurInscriptionEtDejaInscrit) {
      echo 'hidden';
    }?> >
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

    <?php if ($estSurInscriptionEtDejaInscrit) {
      echo '<p>Vous êtes d&eacute;j&agrave; inscrit</p>';
    } ?>
</div>
