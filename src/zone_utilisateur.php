<?php

require_once __DIR__.'/lib/LoggerUtilisateur.php';

$reponseRenvoyee = '';

try {
  if (isset($_POST['connecter'])) {
    LoggerUtilisateur\connecter($_POST['connexion_login'], $_POST['connexion_mot_de_passe']);
  } elseif (isset($_GET['deconnecter'])) {
    LoggerUtilisateur\deconnecter();
    header('Location: index.php');
  }
} catch (Exception $e) {
  $reponseRenvoyee = 'Erreur : '.$e->getMessage();
}

// TODO : mieux gérer le changement d'interface entre celle non-login et celle login

if (isset($_SESSION['login'])) {
  echo '<p>'.$_SESSION['login'].'</p>
  <a href="?page=inscription&profil">Profil</a>
  <a href="?deconnecter=1">Se déconnecter</a>';
} else {
  require_once __DIR__.'/formulaire_login.html';
  echo "<a href='?page=inscription'>M'inscrire</a>";
}

echo '<p>'.$reponseRenvoyee.'</p>';
?>






