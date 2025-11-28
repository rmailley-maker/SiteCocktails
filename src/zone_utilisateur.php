<?php

require_once __DIR__.'/lib/LoggerUtilisateur.php';

if (isset($_SESSION['login'])) {
  echo '<p>'.$_SESSION['login'].'</p>
  <a href="?page=inscription&profil">Profil</a>
  <a href="?deconnecter=1">Se déconnecter</a>';
} else {
  require_once __DIR__.'/formulaire_login.html';
  echo "<a href='?page=inscription'>M'inscrire</a>";
}

echo '<p>'.$reponseConnexion.'</p>';

?>






