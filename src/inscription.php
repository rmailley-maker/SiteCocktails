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
            <label for="inscription_login">Login (obligatoire)&nbsp;: </label>
            <input type="text" id="inscription_login" name="inscription_login" required
            <?php if (isset($_GET['profil'])) {
              echo 'disabled';
            } ?> value = "<?php if (isset($_POST['inscription_login'])) {
              echo $_POST['inscription_login'];
            } elseif (isset($_SESSION['login'])) {
              echo $_SESSION['login'];
            } ?>"/> <br />

            <label for="login_mot_de_passe">Mot de passe (obligatoire)&nbsp;: </label>
            <input type="password" id="login_mot_de_passe" name="inscription_mot_de_passe" required
            <?php if (isset($_GET['profil'])) {
              echo 'disabled';
            } ?>  value= "<?php if (isset($_POST['inscription_mot_de_passe'])) {
              echo $_POST['inscription_mot_de_passe'];
            } ?>"/> <br />
            <!--Contrairement au login, on ne peut pas remettre le mot de passe dans le champ lors de la consultation
                du profil car le hashage se fait à sens unique : impossible de reconstituer le mot d'origine à partir
                de sa version hashée-->
            <label for="nom">Nom de famille&nbsp;:</label>
            <input type="text" id="nom" name="inscription_nom"
                   value="<?php if (isset($_POST['inscription_nom'])) {
                     echo $_POST['inscription_nom'];
                   } elseif (isset($_SESSION['login'])) {
                     echo $_SESSION['nom'];
                   }?>" /> <br />

            <label for="prenom">Prénom&nbsp;: </label>
            <input type="text" id="prenom" name="inscription_prenom"
                   value="<?php if (isset($_POST['inscription_prenom'])) {
                     echo $_POST['inscription_prenom'];
                   } elseif (isset($_SESSION['login'])) {
                     echo $_SESSION['prenom'];
                   }?>"/> <br />

            <label>Sexe&nbsp;:</label>

            <label for="sexe_homme">Homme&nbsp;:</label>
            <input type="radio" value="h" name="inscription_sexe" id="sexe_homme" <?php
            if (isset($_POST['inscription_sexe']) && 'h' == $_POST['inscription_sexe']) {
              echo 'checked';
            } elseif (isset($_SESSION['login'])
            && isset($_SESSION['sexe'])
            && 'h' == $_SESSION['sexe']) {
              echo 'checked';
            } ?>/>

            <label for="sexe_femme">Femme&nbsp;:</label>
            <input type="radio" value="f" name="inscription_sexe" id="sexe_femme" <?php
            if (isset($_POST['inscription_sexe']) && 'f' == $_POST['inscription_sexe']) {
              echo 'checked';
            } elseif (isset($_SESSION['login'])
            && isset($_SESSION['sexe'])
            && 'f' == $_SESSION['sexe']) {
              echo 'checked';
            }?> />
            <br />

            <label for="date_naissance">Date de naissance&nbsp;:</label>
            <input type="date" id="date_naissance" name="inscription_date_naissance"
                   value="<?php if (isset($_POST['inscription_date_naissance'])) {
                     echo $_POST['inscription_date_naissance'];
                   } elseif (isset($_SESSION['login'])) {
                     echo $_SESSION['date_naissance'];
                   }?>"/> <br />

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
      echo '<p>Vous êtes connecté</p>';
    } else {
      // TODO : potentiellement trouver une autre manière de faire que le global
      global $reponseInscription;
      echo '<p>'.$reponseInscription.'</p>';
    } ?>
</div>
