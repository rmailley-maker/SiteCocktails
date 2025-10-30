<?php

// Classe permettant la conversion d'une chaîne de recherche
// d'ingrédients en données structurées.
//
// Le code est arrangé comme un simple analyseur lexical (lexer) et
// syntaxique (parser): les méthodes préfixées [initiale*] sont
// utilisées par le lexer pour identifier les caractères un à un alors que
// celles préfixées [cherche*] permettent l'avancée jusqu'au prochain
// jeton (token). Les fonctions préfixées [extraire*] sont quant à elles
// le cœur de l'analyseur syntaxique et permettent la lecture des ingrédients
// en tant que "bloc" de texte avec une sémantique donnée.

namespace Cocktail;

require_once __DIR__.'/Ingredient.php';

// Exception levée en cas de chaîne de recherche avec un nombre impair de
// caractères de début ou de fin de citation.
//
// Voir [extraireIngredientAvecCitation] pour plus d'infos sur cette exception.
class ExceptionRechercheCitationNonTerminee extends Exception\ExceptionCocktail
{
  public function __construct(
    $message,
    $code = 0,
    ?Throwable $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}

// Classe représentant des critères de recherche basés sur des ingrédients
// indiqués par une chaîne de caractères.
//
// Attention: l'instanciation de cette classe peut lancer des exceptions.
class Recherche
{
  private $ingredientsDesires;
  private $ingredientsProscrits;
  private $chainesNonReconnues;
  private $recherche;

  // Ce constructeur peut lancer une exception de type
  // [ExceptionRechercheCitationNonTerminee] si [$chaineDeRecherche] possède
  // un nombre impair de parenthèses.
  //
  // Attention: l'instanciation de cette classe peut lancer des exceptions.
  public function __construct($chaineDeRecherche)
  {
    // On copie la chaîne car les méthodes d'analyse de celle-ci reposent
    // sur des mutations.
    $this->recherche = $chaineDeRecherche;
    $this->ingredientsDesires = [];
    $this->ingredientsProscrits = [];
    $this->chainesNonReconnues = [];
    while (true) {
      $this->chercheProchainNonBlanc();
      if ('' === $this->recherche) {
        break;
      }
      try {
        switch ($this->recherche[0]) {
          case '"':
            $this->ingredientsDesires[] = $this->extraireIngredientAvecCitation();
            break;
          case '-':
          case '+':
            $tableauIngredients = &$this->ingredientsProscrits;
            if ('+' === $this->recherche[0]) {
              $tableauIngredients = &$this->ingredientsDesires;
            }
            $this->chercheProchainCaractere($this->recherche);
            if ($this->initialeEstCitation($this->recherche)) {
              $tableauIngredients[] = $this->extraireIngredientAvecCitation();
            } else {
              $tableauIngredients[] = $this->extraireIngredientSansCitation();
            }
            break;
          default:
            $this->ingredientsDesires[] = $this->extraireIngredientSansCitation();
            break;
        }
      } catch (ExceptionIngredientNonReconnu $e) {
        $this->chainesNonReconnues[] = $e->getNom();
      }
    }
  }

  // Retourne une liste d'[Ingredient] désirés dans la recherche.
  public function getIngredientsDesires()
  {
    return $this->ingredientsDesires;
  }

  // Retourne une liste d'[Ingredient] à proscrire de la recherche.
  public function getIngredientsProscrits()
  {
    return $this->ingredientsProscrits;
  }

  // Retourne une liste de [string] des noms d'ingrédients non reconnus
  // (construire un [Ingredient] avec un de ces noms lêverait une exception).
  public function getChainesNonReconnues()
  {
    return $this->chainesNonReconnues;
  }

  // Retourne le nombre total d'ingrédients reconnus dans la recherche
  // (désirés et proscrits).
  public function getNombreIngredients()
  {
    return count($this->ingredientsDesires) + count($this->ingredientsProscrits);
  }

  // Retourne la valeur de la fonction [$predicat] appliquée à la lettre
  // initiale de [$this->recherche] ou [false] si la chaîne est vide.
  private function initialeEst($predicat)
  {
    return 0 === strlen($this->recherche) ? false : $predicat($this->recherche[0]);
  }

  // Retourne [true] si l'initiale de [$this->recherche] est un blanc,
  // [false] sinon.
  private function initialeEstUnBlanc()
  {
    return $this->initialeEst(function ($c) {
      return ' ' === $c;
    });
  }

  // Retourne [true] si l'initiale de [$this->recherche] est un caractère de
  // début ou de fin de citation d'un critère de recherche, [false] sinon.
  private function initialeEstCitation()
  {
    return $this->initialeEst(function ($c) {
      return '"' === $c;
    });
  }

  // Consomme l'initiale de [$this->recherche] ou ne fait rien si la chaîne
  // est vide.
  //
  // Attention: cette méthode effectue une mutation de [$this->recherche].
  private function chercheProchainCaractere()
  {
    $this->recherche = substr($this->recherche, 1);
  }

  // Consomme récursivement les initiales de [$this->recherche] jusqu'à trouver
  // un caractère non blanc ou être arrivé en fin de chaîne.
  //
  // Attention: cette méthode effectue une mutation de [$this->recherche].
  private function chercheProchainNonBlanc()
  {
    while ($this->initialeEstUnBlanc()) {
      $this->chercheProchainCaractere();
    }
  }

  // Consomme [$this->recherche] caractère par caractère pour en extraire une
  // sous-chaîne tant que [$predicat] appliqué à la chaine évalue à [false],
  // puis applique [$postCondition] à [$this->recherche] si
  // [$postCondition !== null].
  //
  // Attention: cette fonction effectue une mutation de [$this->recherche].
  // Attention: cette fonction peut lancer des exceptions si [$predicat]
  //            ou [$postCondition] en lève.
  private function extraireChaineJusqua($predicat, $postCondition = null)
  {
    $chaineExtraite = '';
    while ('' !== $this->recherche && !$this->$predicat()) {
      $chaineExtraite .= $this->recherche[0];
      $this->chercheProchainCaractere();
    }
    if (null !== $postCondition) {
      $postCondition();
    }

    return $chaineExtraite;
  }

  // Consomme [$this->recherche] pour en extraire un nom d'ingrédient simple
  // (non cité) et retourne un [Ingredient] à partir de ce nom.
  //
  // Cette fonction lit un nom d'ingrédient jusqu'à la fin de chaîne ou jusqu'à
  // la lecture d'un blanc terminant le nom de l'ingrédient.
  //
  // Attention: cette fonction effectue une mutation de [$this->recherche].
  // Attention: cette fonction lance une exception
  //            [ExceptionIngredientNonReconnu] en cas d'extraction de nom
  //            d'ingrédient non reconnus.
  private function extraireIngredientSansCitation()
  {
    return new Ingredient($this->extraireChaineJusqua('initialeEstUnBlanc'));
  }

  // Consomme [$this->recherche] pour en extraire un nom d'ingrédient cité et
  // retourne un [Ingredient] à partir de ce nom.
  //
  // Cette fonction lit un nom d'ingrédient jusqu'à la fin de chaîne ou jusqu'à
  // la lecture d'un caractère de fin de citation.
  //
  // Si le nom de l'ingrédient n'est pas terminé par un caractère de fin de
  // citation, une exception de type [ExceptionRechercheCitationNonTerminee]
  // est levée.
  //
  // Attention: cette fonction effectue une mutation de [$this->recherche].
  // Attention: cette fonction lance une exception
  //            [ExceptionIngredientNonReconnu] en cas d'extraction de nom
  //            d'ingrédient non reconnus.
  private function extraireIngredientAvecCitation()
  {
    if ($this->initialeEstCitation()) {
      $this->chercheProchainCaractere();
    }

    return new Ingredient(
      $this->extraireChaineJusqua(
        'initialeEstCitation',
        function () {
          if (!$this->initialeEstCitation()) {
            throw new ExceptionRechercheCitationNonTerminee('Citation fermante manquante dans la chaîne de recherche');
          }
          $this->chercheProchainCaractere();
        }));
  }
}
