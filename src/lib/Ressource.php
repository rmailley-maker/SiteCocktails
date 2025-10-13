<?php

namespace Cocktail;

require __DIR__.'/../resources/Donnees.inc.php';

class Ressource
{
  public static function getHierarchie()
  {
    global $Hierarchie;

    return $Hierarchie;
  }

  public static function getRecettes()
  {
    global $Recettes;

    return $Recettes;
  }

  public static function getUtilisateurs()
  {
    global $tousLesUtilisateurs;
    if (!file_exists(__DIR__.'/../Utilisateur.inc.php')) {
      file_put_contents(__DIR__.'/../Utilisateur.inc.php', '<?php $tousLesUtilisateurs= array();?>');

      return [];
    } else {
      require __DIR__.'/../Utilisateur.inc.php';

      return $tousLesUtilisateurs;
    }
  }
}
