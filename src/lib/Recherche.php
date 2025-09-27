<?php

// Espace de nom permettant la conversion d'une chaîne de recherche
// d'ingrédients en données structurées.
//
// La fonction principale de cet espace est [lireCriteresDeRecherche].
//
// Le code est arrangé comme un simple analyseur lexical (lexer) et
// syntaxique (parser): les fonctions préfixées [initiale*] sont
// utilisées par le lexer pour identifier les caractères un à un alors que
// celles préfixées [cherche*] permettent l'avancée jusqu'au prochain
// jeton (token). Les fonctions préfixées [extraire*] sont quant à elles
// le cœur de l'analyseur syntaxique et permettent la lecture des ingrédients
// en tant que "bloc" de texte avec une sémantique donnée.

namespace Cocktail\Recherche;

require_once 'Exception.php';

// On laisse ces caractères dans un tableau si on veut un jour étendre
// le code (blanc avec tabulation ou citation avec simple quote par exemple).
const BLANCS = [' '];
const CITATIONS = ['"'];

// Exception levée en cas de chaîne de recherche avec un nombre impair de
// caractères de début ou de fin de citation.
//
// Voir [extraireIngredientAvecCitation] pour plus d'infos sur cette exception.
class ExceptionRechercheCitationNonTerminee extends \Cocktail\Exception\ExceptionCocktail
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

// Retourne [true] si l'initiale de [$chaine] est un caractère de début ou
// de fin de citation d'un critère de recherche, [false] sinon.
function initialeEstCitation($chaine)
{
  return initialeEst($chaine, function ($c) {
    return in_array($c, CITATIONS);
  });
}

// Consomme l'initiale de [$chaine] ou ne fait rien si la chaîne est vide.
//
// Attention: cette fonction effectue une mutation de [$chaine].
function chercheProchainCaractere(&$chaine)
{
  $chaine = substr($chaine, 1);
}

// Consomme récursivement les initiales de [$chaine] jusqu'à trouver un
// caractère non blanc ou être arrivé en fin de chaîne.
//
// Attention: cette fonction effectue une mutation de [$chaine].
function chercheProchainNonBlanc(&$chaine)
{
  while (initialeEstUnBlanc($chaine)) {
    chercheProchainCaractere($chaine);
  }
}

// Consomme [$chaine] caractère par caractère pour en extraire une
// sous-chaîne tant que [$predicat] appliqué à la chaine évalue à [false],
// puis applique [$postCondition] à [$chaine] si [$postCondition !== null].
//
// Attention: cette fonction effectue une mutation de [$chaine].
// Attention: cette fonction peut lancer des exceptions si [$predicat]
//            ou [$postCondition] en lève.
function extraireChaineJusqua(&$chaine, $predicat, $postCondition = null)
{
  $sousChaine = '';
  while ('' !== $chaine && !call_user_func($predicat, $chaine)) {
    $sousChaine .= $chaine[0];
    chercheProchainCaractere($chaine);
  }
  if (null !== $postCondition) {
    $postCondition($chaine);
  }

  return $sousChaine;
}

// Consomme [$chaine] pour en extraire un nom d'ingrédient simple, non cité.
//
// Cette fonction lit un nom d'ingrédient jusqu'à la fin de chaîne ou jusqu'à
// la lecture d'un blanc terminant le nom de l'ingrédient.
//
// Attention: cette fonction effectue une mutation de [$chaine].
function extraireIngredientSansCitation(&$chaine)
{
  return extraireChaineJusqua($chaine, __NAMESPACE__.'\initialeEstUnBlanc');
}

// Consomme [$chaine] pour en extraire un nom d'ingrédient cité.
//
// Cette fonction lit un nom d'ingrédient jusqu'à la fin de chaîne ou jusqu'à
// la lecture d'un caractère de fin de citation.
//
// Si le nom de l'ingrédient n'est pas terminé par un caractère de fin de
// citation, une exception de type [ExceptionRechercheCitationNonTerminee]
// est levée.
//
// Attention: cette fonction effectue une mutation de [$chaine].
// Attention: cette fonction lance des exceptions.
function extraireIngredientAvecCitation(&$chaine)
{
  if (initialeEstCitation($chaine)) {
    chercheProchainCaractere($chaine);
  }

  return extraireChaineJusqua(
    $chaine,
    __NAMESPACE__.'\initialeEstCitation',
    function (&$postChaine) {
      if (!initialeEstCitation($postChaine)) {
        throw new ExceptionRechercheCitationNonTerminee('Citation fermante manquante dans la chaîne: '.$postChaine);
      }
      chercheProchainCaractere($postChaine);
    });
}

// Retourne un [array] des critères de recherche indiqués par [$chaine].
//
// Le tableau retourné est constitué de trois élements:
// - un premier [array] contenant les ingrédients désirés
// - un second [array] contenant les ingrédients à proscrire
// - un troisième [array] contenant les ingrédients lus mais non trouvés dans
//   le fichier de données de la hiérarchie des ingrédients
//
// Cette fonction peut lancer une exception de type
// [ExceptionRechercheCitationNonTerminee] si [$chaine] est mal formée.
//
// Attention: cette fonction lance des exceptions.
function lireCriteresDeRecherche($chaine)
{
  $ingredientsDesires = [];
  $ingredientsProscrits = [];
  $ingredientsInexistants = [];
  while (true) {
    chercheProchainNonBlanc($chaine);
    if ('' === $chaine) {
      break;
    }
    switch ($chaine[0]) {
      case '"':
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
  require __DIR__.'/../resources/Donnees.inc.php';
  foreach ([&$ingredientsDesires, &$ingredientsProscrits] as &$tableau) {
    foreach ($tableau as $index => $ingredient) {
      if (!isset($Hierarchie[$ingredient])) {
        $ingredientsInexistants[] = $ingredient;
        unset($tableau[$index]);
      }
    }
  }

  // On réindexe les ingrédients pour faciliter l'écriture des tests unitaires
  // échouants sur les l'ordre d'insertion initial altérés.
  $ingredientsDesires = array_values($ingredientsDesires);
  $ingredientsProscrits = array_values($ingredientsProscrits);

  return [$ingredientsDesires, $ingredientsProscrits, $ingredientsInexistants];
}
