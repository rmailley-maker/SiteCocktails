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
  public const FICHIER_UTILISATEURS = __DIR__.'/../Utilisateurs.inc.php';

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
    if (!file_exists(self::FICHIER_UTILISATEURS)) {
      file_put_contents(self::FICHIER_UTILISATEURS, '<?php return [];?>');

      return [];
    } else {
      return require self::FICHIER_UTILISATEURS;
    }
  }

  public static function setUtilisateurs($tousLesUtilisateurs)
  {
    return file_put_contents(
      self::FICHIER_UTILISATEURS,
      '<?php return '.var_export($tousLesUtilisateurs, true).';?>');
  }
}
