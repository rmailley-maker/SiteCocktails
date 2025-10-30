<?php

namespace Cocktail;

require __DIR__.'/../resources/Donnees.inc.php';

// On utilise ici des constantes parce qu'elles ne résident pas dans
// le même espace de nom que les variables globales, ce qui permet
// leur "survie" aux modifications de variables globales que
// certaines bibliothèques comme phpunit effectuent.
define('HIERARCHIE', $Hierarchie);
define('RECETTES', $Recettes);

// Classe permettant un accès à des des valeurs accessibles par le biais de
// différentes ressources externes (typiquement, des fichiers '.inc.php').
class Ressource
{
  public const FICHIER_UTILISATEURS = __DIR__.'/../Utilisateurs.inc.php';

  // Retourne la hiérarchie des Aliments du site.
  public static function getHierarchie()
  {
    return HIERARCHIE;
  }

  // Retourne l'ensemble des recettes du site.
  public static function getRecettes()
  {
    return RECETTES;
  }

  // Retourne l'ensemble des utilisateurs inscrits au site.
  public static function getUtilisateurs()
  {
    if (!file_exists(self::FICHIER_UTILISATEURS)) {
      file_put_contents(self::FICHIER_UTILISATEURS, '<?php return [];?>');

      return [];
    } else {
      return require self::FICHIER_UTILISATEURS;
    }
  }

  // Met à jour l'ensemble des utilisateurs isncrits au site.
  public static function setUtilisateurs($tousLesUtilisateurs)
  {
    return file_put_contents(
      self::FICHIER_UTILISATEURS,
      '<?php return '.var_export($tousLesUtilisateurs, true).';?>');
  }
}
