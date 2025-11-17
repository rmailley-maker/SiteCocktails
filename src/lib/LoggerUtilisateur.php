<?php

// TODO: fusionner dans l'espace de nom Cocktail\LoggerUtilisateur ?
// TODO: supprimer les globals, créer une méthode dans lib/Ressource.php ?

namespace Cocktail;

require_once __DIR__.'/Exception.php';
// TODO: supprimer ce fichier "privé".
require_once __DIR__.'/Ressource.php';

class ExceptionUtilisateur extends Exception\ExceptionCocktail
{
  public function __construct(
    $message,
    $code = 0,
    ?Throwable $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}

function inscrire($nomUtilisateur, $motDePasse, $nom, $prenom, $sexe, $date_naissance)
{
  if (0 == strlen($nomUtilisateur)) {
    throw new ExceptionUtilisateur("Le nom d'utilisateur est obligatoire");
  }

  if (0 == strlen($motDePasse)) {
    throw new ExceptionUtilisateur('Le mot de passe est obligatoire');
  }

  if (!est_nom_utilisateur_valide($nomUtilisateur)) {
    throw new ExceptionUtilisateur("Le nom d'utilisateur est dans un format invalide");
  }

  if (!est_nom_ou_prenom_valide($nom)) {
    throw new ExceptionUtilisateur('Le nom de famille est dans un format invalide');
  }
  if (!est_nom_ou_prenom_valide($prenom)) {
    throw new ExceptionUtilisateur('Le prénom est dans un format invalide');
  }

  if (!est_date_naissance_valide($date_naissance)) {
    throw new ExceptionUtilisateur('Vous devez avoir plus de 18 ans');
  }

  if (!est_sexe_valide($sexe)) {
    throw new ExceptionUtilisateur('Le sexe "'.$sexe.'" est incorrect');
  }

  $tousLesUtilisateurs = Ressource::getUtilisateurs();

  if (isset($tousLesUtilisateurs[$nomUtilisateur])) {
    throw new ExceptionUtilisateur('Un compte avec ce login existe déjà');
  }
  $tousLesUtilisateurs[$nomUtilisateur] = [
    'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
    'nom' => $nom,
    'prenom' => $prenom,
    'sexe' => $sexe,
    'date_naissance' => $date_naissance,
    'recettesPreferees' => [],
  ];

  $ecriture_reussie = Ressource::setUtilisateurs($tousLesUtilisateurs);

  if (!$ecriture_reussie) {
    throw new ExceptionUtilisateur("erreur d'écriture");
  }

  $_SESSION['login'] = $nomUtilisateur;
  $_SESSION['nom'] = $nom;
  $_SESSION['prenom'] = $prenom;
  $_SESSION['sexe'] = $sexe;
  $_SESSION['date_naissance'] = $date_naissance;
}

function connecter($nomUtilisateur, $motDePasse)
{
  if (0 == strlen($nomUtilisateur)) {
    throw new ExceptionUtilisateur("Le nom d'utilisateur est obligatoire");
  }

  $tousLesUtilisateurs = Ressource::getUtilisateurs();

  if (!isset($tousLesUtilisateurs[$nomUtilisateur])) {
    throw new ExceptionUtilisateur("Aucun compte avec ce login n'existe");
  }
  if (!password_verify($motDePasse, $tousLesUtilisateurs[$nomUtilisateur]['mot_de_passe'])) {
    throw new ExceptionUtilisateur('Mot de passe incorrect');
  }

  $_SESSION['login'] = $nomUtilisateur;
  $_SESSION['nom'] = $tousLesUtilisateurs[$nomUtilisateur]['nom'];
  $_SESSION['prenom'] = $tousLesUtilisateurs[$nomUtilisateur]['prenom'];
  $_SESSION['sexe'] = $tousLesUtilisateurs[$nomUtilisateur]['sexe'];
  $_SESSION['date_naissance'] = $tousLesUtilisateurs[$nomUtilisateur]['date_naissance'];
  // Cela permet d'ajouter les recettes préférées de l'utilisateur à la session actuelle. On ne fait pas 'array_merge'
  // pour ne pas avoir de réindexage. L'opérateur '+' assure l'unicité des indices. Si un indice est présent dans les 2
  // tableux, il conserve la valeur présente dans le tableau de l'opérande gauche. Mais ici dans notre cas, cela n'importe peu,
  // deux mêmes éléments ont un même indice.
  $_SESSION['recettesPreferees'] = $_SESSION['recettesPreferees'] + $tousLesUtilisateurs[$nomUtilisateur]['recettesPreferees'];
}

function modifierProfil($nom, $prenom, $sexe, $date_naissance)
{
  $tousLesUtilisateurs = Ressource::getUtilisateurs();

  if (!est_nom_ou_prenom_valide($nom)) {
    throw new ExceptionUtilisateur('Le nom de famille est dans un format invalide');
  }
  if (!est_nom_ou_prenom_valide($prenom)) {
    throw new ExceptionUtilisateur('Le prénom est dans un format invalide');
  }

  if (!est_sexe_valide($sexe)) {
    throw new ExceptionUtilisateur('Le sexe '.$sexe.' est incorrect');
  }

  if (!est_date_naissance_valide($date_naissance)) {
    throw new ExceptionUtilisateur('Vous devez avoir plus de 18 ans');
  }

  $tousLesUtilisateurs[$_SESSION['login']]['nom'] = $nom;
  $tousLesUtilisateurs[$_SESSION['login']]['prenom'] = $prenom;
  $tousLesUtilisateurs[$_SESSION['login']]['sexe'] = $sexe;
  $tousLesUtilisateurs[$_SESSION['login']]['date_naissance'] = $date_naissance;

  $ecriture_reussie = Ressource::setUtilisateurs($tousLesUtilisateurs);

  if (!$ecriture_reussie) {
    throw new ExceptionUtilisateur("erreur d'écriture");
  }

  $_SESSION['nom'] = $nom;
  $_SESSION['prenom'] = $prenom;
  $_SESSION['sexe'] = $sexe;
  $_SESSION['date_naissance'] = $date_naissance;
}

function deconnecter()
{
  $tousLesUtilisateurs = Ressource::getUtilisateurs();
  $tousLesUtilisateurs[$_SESSION['login']]['recettesPreferees'] = $_SESSION['recettesPreferees'];
  Ressource::setUtilisateurs($tousLesUtilisateurs);
  unset($_SESSION['login']);
  unset($_SESSION['mot_de_passe']);
}

function est_nom_utilisateur_valide($nom_utilisateur): bool
{
  // obligé de mettre != 0 car sinon ça retourne un entier et non un booléen
  return 0 != preg_match('/^([0-9]|[a-z]|[A-Z])+$/', $nom_utilisateur);
}

function est_nom_ou_prenom_valide($nom_ou_prenom): bool
{
  return 0 !=
      preg_match(
        "/^([a-zA-ZÀ-ú]| |([a-zA-ZÀ-ú]'[a-zA-ZÀ-ú])|([a-zA-ZÀ-ú]-[a-zA-ZÀ-ú]))*$/",
        $nom_ou_prenom
      );
}

function est_date_naissance_valide($date_naissance): bool
{
  if (0 == strlen($date_naissance)) {
    return true;
  }

  $format_date_correct = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $date_naissance);
  if (!$format_date_correct) {
    return false;
  }

  $aujourdhui = new \DateTime();
  $differenceEnAnnee = $aujourdhui->diff(new \DateTime($date_naissance))->y;

  return $differenceEnAnnee >= 18;
}

function est_sexe_valide($sexe): bool
{
  return 0 == strlen($sexe) || 'f' == strtolower($sexe) || 'h' == strtolower($sexe);
}
