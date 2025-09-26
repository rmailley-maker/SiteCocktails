<?php

namespace Cocktail\Exception;

// Classe d'exception de base pour toutes les exceptions personnalisées
// pouvant être levées de l'espace de nom Cocktail et ses sous-espaces.
class ExceptionCocktail extends \Exception
{
  public function __construct(
    $message,
    $code = 0,
    ?Throwable $previous = null)
  {
    parent::__construct($message, $code, $previous);
  }
}
