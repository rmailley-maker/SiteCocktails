<?php

namespace LoggerUtilisateur;

function est_nom_utilisateur_valide($nom_utilisateur): bool
{
  // obligé de mettre != 0 car sinon ça retourne un entier et non un booléen
  return 0 != preg_match('/^([0-9]|[a-z]|[A-Z])+$/', $nom_utilisateur);
}

function est_nom_ou_prenom_valide($nom_ou_prenom): bool
{
  return 0 !=
      preg_match(
        "/^([a-zA-ZÀ-ú]| |([a-zA-ZÀ-ú]'[a-zA-ZÀ-ú])|([a-zA-ZÀ-ú]-[a-zA-ZÀ-ú]))+$/",
        $nom_ou_prenom
      );
}

function est_date_naissance_valide($date_naissance): bool
{
  $format_date_correct = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $date_naissance);
  if (!$format_date_correct) {
    return false;
  }

  $aujourdhui = new \DateTime();
  $differenceEnAnnee = $aujourdhui->diff(new \DateTime($date_naissance))->y;

  return $differenceEnAnnee >= 18;
}
