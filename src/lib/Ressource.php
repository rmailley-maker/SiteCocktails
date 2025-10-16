<?php

namespace Cocktail;

require __DIR__.'/../resources/Donnees.inc.php';

// On utilise ici des constantes parce qu'elles ne résident pas dans
// le même espace de nom que les variables globales, ce qui permet
// leur "survie" aux modifications de variables globales que
// certaines bibliothèques comme phpunit effectuent.
define('HIERARCHIE', $Hierarchie);
define('RECETTES', $Recettes);

class Ressource
{
  public static function getHierarchie()
  {
    return HIERARCHIE;
  }

  public static function getRecettes()
  {
    return RECETTES;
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
