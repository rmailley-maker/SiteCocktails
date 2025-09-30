<?php

require_once __DIR__.'/lib/LoggerUtilisateur.php';

$reponseRenvoyee = '';

try {
  if (isset($_POST['inscrire'])) {
    LoggerUtilisateur\inscrire($_POST['login'], $_POST['mot_de_passe']);
    $reponseRenvoyee = 'Inscription réussi !';
  } elseif (isset($_POST['connecter'])) {
    LoggerUtilisateur\connecter($_POST['login'], $_POST['mot_de_passe']);
  }
} catch (Exception $e) {
  $reponseRenvoyee = 'Erreur : '.$e->getMessage();
}

// TODO : mieux gérer le changement d'interface entre celle non-login et celle login

if (isset($_SESSION['login'])) {
  echo '<p>'.$_SESSION['login'].'</p>
  <button type="submit">Profil</button>
  <button type="submit">Se déconnecter</button>';
} else {
  include __DIR__.'/formulaire_utilisateur.html';
  echo $reponseRenvoyee;
}

?>






