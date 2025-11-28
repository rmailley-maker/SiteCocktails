<?php

require_once __DIR__.'/lib/LoggerUtilisateur.php';

if (isset($_SESSION['login'])) {
  echo '<p>'.$_SESSION['login'].'</p>
  <a href="?page=inscription&profil">Profil</a>
  <a href="?deconnecter=1">Se déconnecter</a>';
} else {
  ?> <form method="post" action="#">
    <div>
        <label for="login">Login&nbsp;:</label>
        <input type="text" id="login" name="connexion_login"/>
    </div>
    <div>
        <label for="mot_de_passe">Mot de passe&nbsp;:</label>
        <input type="password" id="mot_de_passe" name="connexion_mot_de_passe"/>
    </div>

    <input type="submit" name="connecter" value="Me connecter"/>
</form>
    <?php
  echo "<a href='?page=inscription'>M'inscrire</a>";
}

echo '<p>'.$reponseConnexion.'</p>';

?>






