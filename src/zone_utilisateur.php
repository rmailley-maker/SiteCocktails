<?php

require_once __DIR__.'/lib/LoggerUtilisateur.php';

$message = '';

if (isset($_POST['inscrire'])) {
  try {
    LoggerUtilisateur\inscrire($_POST['nom_utilisateur'], $_POST['mot_de_passe']);
    $message = 'Inscription réussi !';
  } catch (Exception $e) {
    $message = 'Erreur : '.$e->getMessage();
  }
}
?>

<form method="post" action="#">

    <label for="nom_utilisateur">Nom d'utilisateur&nbsp;:</label>
    <input type="text" id="nom_utilisateur" name="nom_utilisateur"/>
    <label for="mot_de_passe">Mot de passe&nbsp;:</label>
    <input type="text" id="mot_de_passe" name="mot_de_passe"/>

    <button type="submit" name="inscrire">M'inscrire</button>
    <button type="submit" name="connecter">Me connecter</button>

    <?php echo $message; ?>
</form>




