<?php

// Espace de nom permettant la conversion d'une chaîne de recherche
// d'ingrédients en données structurées.
//
// La fonction principale de cet espace est [lireCriteresDeRecherche].
//
// Le code est arrangé comme un simple analyseur lexical (lexer) et
// syntaxique (parser), ainsi les fonctions préfixées [initiale*] sont
// utilisés par le lexer pour identifier les caractères un à un alors que
// celles préfixées [cherche*] permettent l'avancée jusqu'au prochain
// jeton (token). Les fonctions préfixées [extraire*] sont quant à elles
// le cœur de l'analyseur syntaxique et permettent la lecture des ingrédients
// en tant que "bloc" de texte avec une sémantique donnée.

namespace Cocktail\Recherche;

require_once 'Exception.php';

// L'ensemble des blancs ("whitespaces") est semblable à IFS en shell.
const BLANCS = [' ', "\t", "\n"];
const SPECIAUX = ['+', '-', '"'];

// Classe de base pour toutes les exceptions pouvant être levée par ce module.
class ExceptionRecherche extends \Cocktail\Exception\ExceptionCocktail
{
  public function __construct(
    $message,
    $code = 0,
    ?Throwable $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}

// Voir [extraireIngredientSansCitation] et [extraireIngredientAvecCitation]
// pour plus d'infos sur cette exception.
class ExceptionRechercheIngredientVide extends ExceptionRecherche
{
  public function __construct(
    $message,
    $code = 0,
    ?Throwable $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}

// Voir [extraireIngredientAvecCitation] pour plus d'infos sur cette exception.
class ExceptionRechercheIngredientInvalide extends ExceptionRecherche
{
  public function __construct(
    $message,
    $code = 0,
    ?Throwable $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}

// Voir [extraireIngredientAvecCitation] pour plus d'infos sur cette exception.
class ExceptionRechercheIngredientMalCite extends ExceptionRecherche
{
  public function __construct(
    $message,
    $code = 0,
    ?Throwable $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}

// Retourne la valeur de la fonction [$predicat] appliquée à la lettre
// initiale de [$chaine] ou [false] si la chaîne est vide.
function initialeEst($chaine, $predicat)
{
  return 0 === strlen($chaine) ? false : $predicat($chaine[0]);
}

// Retourne [true] si l'initiale de [$chaine] est un blanc, [false] sinon.
function initialeEstUnBlanc($chaine)
{
  return initialeEst($chaine, function ($c) {
    return in_array($c, BLANCS);
  });
}

// Retourne [true] si l'initiale de [$chaine] est l'un des caractères spéciaux
// utilisés pour la citation d'un critère de recherche, son ajout dans
// la liste de recherche ou dans la liste noire, [false] sinon.
function initialeEstSpeciale($chaine)
{
  return initialeEst($chaine, function ($c) {
    return in_array($c, SPECIAUX);
  });
}

// Retourne [true] si l'initiale de [$chaine] n'est ni un blanc, ni un
// caractère spécial, [false] sinon.
function initialeEstNonBlancNonSpeciale($chaine)
{
  return !initialeEstUnBlanc($chaine) && !initialeEstSpeciale($chaine);
}

// Retourne [true] si l'initiale de [$chaine] est un caractère de début ou de
// fin de citation, [false] sinon.
function initialeEstCitation($chaine)
{
  return initialeEst($chaine, function ($c) {
    return '"' === $c;
  });
}

// Consomme récursivement les initiales de [$chaine] jusqu'à trouver un
// caractère non blanc ou être arrivé en fin de chaîne.
//
// Cette fonction retourne [true] si un blanc a été consommé, [false] sinon.
//
// Attention: cette fonction effectue une mutation de [$chaine].
function chercheProchainNonBlanc(&$chaine)
{
  $taille = strlen($chaine);
  $i = 0;
  while ($i < $taille && initialeEstUnBlanc($chaine[$i])) {
    ++$i;
  }
  $chaine = substr($chaine, $i);

  return 0 !== $i;
}

// Consomme l'initiale de [$chaine] ou ne fait rien si la chaîne est vide.
//
// Attention: cette fonction effectue une mutation de [$chaine].
function chercheProchainCaractere(&$chaine)
{
  $chaine = substr($chaine, 1);

  return $chaine;
}

// Consomme [$chaine] pour en extraire un nom d'ingrédient simple, non cité.
//
// Cette fonction lit un nom d'ingrédient jusqu'à la fin de chaîne ou jusqu'à
// la lecture d'un blanc terminant le nom de l'ingrédient.
//
// Si le nom de l'ingrédient extrait est de taille nulle, une exception de
// type [ExceptionRechercheIngredientVide] est levée.
// Si le nom de l'ingrédient contient des caractères spéciaux ne pouvant
// figurer que dans un nom d'ingrédient cité, une exception de type
// [ExceptionRechercheIngredientInvalide] est levée.
//
// Attention: cette fonction effectue une mutation de [$chaine].
// Attention: cette fonction lance des exceptions.
function extraireIngredientSansCitation(&$chaine)
{
  $taille = strlen($chaine);
  $i = 0;
  while ($i < $taille && initialeEstNonBlancNonSpeciale($chaine[$i])) {
    ++$i;
  }
  $ingredient = substr($chaine, 0, $i);
  if (0 === strlen($ingredient)) {
    throw new ExceptionRechercheIngredientVide('Ingredient vide dans la chaîne: '.$chaine);
  }
  $chaine = substr($chaine, $i);

  return $ingredient;
}

// Consomme [$chaine] pour en extraire un nom d'ingrédient cité.
//
// Cette fonction lit un nom d'ingrédient jusqu'à la fin de chaîne ou jusqu'à
// la lecture d'un caractère de fin de citation.
//
// Si le nom de l'ingrédient extrait est de taille nulle, une exception de
// type [ExceptionRechercheIngredientVide] est levée.
// Si le nom de l'ingrédient n'est pas terminé par un caractère de fin de
// citation, une exception de type [ExceptionRechercheIngredientMalCite] est
// levée.
//
// Attention: cette fonction effectue une mutation de [$chaine].
// Attention: cette fonction lance des exceptions.
function extraireIngredientAvecCitation(&$chaine)
{
  $taille = strlen($chaine);
  $i = 0;
  while ($i < $taille && !initialeEstCitation($chaine[$i])) {
    ++$i;
  }
  if (!initialeEstCitation($chaine[$i])) {
    throw new ExceptionRechercheIngredientMalCite('Citation fermante manquante dans la chaîne: '.$chaine);
  }
  $ingredient = substr($chaine, 0, $i);
  if (0 === strlen($ingredient)) {
    throw new ExceptionRechercheIngredientVide('Ingredient vide dans la chaîne: '.$chaine);
  }
  $chaine = substr($chaine, $i + 1);

  return $ingredient;
}

// Retourne un [array] des critères de recherche indiqués par [$chaine].
//
// Le tableau retourné est constitué de deux élements:
// - un premier [array] des ingrédients désirés
// - un second [array] des ingrédients à proscrire
//
// Cette fonction peut lancer des exceptions de type
// [ExceptionRechercheIngredientVide], [ExceptionRechercheIngredientInvalide]
// ou [ExceptionRechercheIngredientMalCite] si [$chaine] est mal formée.
// Pour plus de détails sur les conditions de génération de ces exceptions,
// lire la doc des fonctions [extraireIngredientSansCitation] et
// [extraireIngredientAvecCitation].
//
// Attention: cette fonction lance des exceptions.
function lireCriteresDeRecherche($chaine)
{
  $ingredientsDesires = [];
  $ingredientsProscrits = [];
  $tailleInitiale = strlen($chaine);
  while (true) {
    $blancEstTrouve = chercheProchainNonBlanc($chaine);
    $longueur = strlen($chaine);
    if (!$blancEstTrouve && 0 !== $longueur && $longueur !== $tailleInitiale) {
      throw new ExceptionRechercheIngredientInvalide('Début de nom d\'ingredient non précédé par un espace');
    }
    if (0 === $longueur) {
      break;
    }
    switch ($chaine[0]) {
      case '"':
        $chaine = substr($chaine, 1);
        $ingredientsDesires[] = extraireIngredientAvecCitation($chaine);
        break;
      case '-':
      case '+':
        $tableauIngredients = &$ingredientsProscrits;
        if ('+' === $chaine[0]) {
          $tableauIngredients = &$ingredientsDesires;
        }
        chercheProchainCaractere($chaine);
        if (initialeEstCitation($chaine)) {
          chercheProchainCaractere($chaine);
          $tableauIngredients[] = extraireIngredientAvecCitation($chaine);
        } else {
          $tableauIngredients[] = extraireIngredientSansCitation($chaine);
        }
        break;
      default:
        $ingredientsDesires[] = extraireIngredientSansCitation($chaine);
        break;
    }
  }

  return [$ingredientsDesires, $ingredientsProscrits];
}
