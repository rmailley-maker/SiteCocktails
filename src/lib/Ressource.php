<?php

namespace Cocktail;

// TODO: réécrire ce code, probablement en utilisant le mot-clef global.
//       Pour le moment on laisse comme ça, même si c'est horrible niveau
//       performance.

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
}
