<?php
require_once __DIR__.'/lib/LoggerUtilisateur.php';

$reponseRenvoyee = '';

if (isset($_POST['inscrire'])) {
  try {
    LoggerUtilisateur\inscrire(
      $_POST['inscription_login'],
      $_POST['inscription_mot_de_passe'],
      $_POST['inscription_nom'],
      $_POST['inscription_prenom'],
      $_POST['inscription_date_naissance']
    );
    $reponseRenvoyee = 'Inscription réussi !';
  } catch (Exception $e) {
    $reponseRenvoyee = 'Erreur : '.$e->getMessage();
  }
}
?>
<div class="inscription">
    <h1>Inscription</h1>
    <form method="post">
        <fieldset title="Inscription" >
            <label for="inscription_login">Login(obligatoire)&nbsp;: </label>
            <input type="text" id="inscription_login" name="inscription_login" required /> <br />

            <label for="login_mot_de_passe">Mot de passe&nbsp;: </label>
            <input type="password" id="login_mot_de_passe" name="inscription_mot_de_passe" /> <br />

            <label for="nom">Nom de famille&nbsp;:</label>
            <input type="text" id="nom" name="inscription_nom" /> <br />

            <label for="prenom">Prénom&nbsp;: </label>
            <input type="text" id="prenom" name="inscription_prenom" /> <br />

            <label for="date_naissance">Date de naissance&nbsp;:</label>
            <input type="date" id="date_naissance" name="inscription_date_naissance" /> <br />

            <input type="submit" name="inscrire" value="M'inscrire" />
        </fieldset>
    </form>
    <p><?php echo $reponseRenvoyee; ?></>
</div>
