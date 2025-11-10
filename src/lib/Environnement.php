<?php

namespace Cocktail;

// Initialise certaines valeurs de la configuration de PHP (php.ini)
// et la gestion d'erreurs en fonction de l'environnement souhaité.
//
// Cette fonction se base sur la valeur retournée par le fichier
// [src/Environnement.inc.php] pour déterminer l'environnement à configurer:
// - si le fichier retourne 'dev' alors l'environnement de développement
//   est activé avec un affichage détaillé des erreurs dans un fichier de log,
//   sur stderr et sur le site web. La mise en cache est aussi désactivée.
// - si le fichier retourne 'no' alors cette fonction est une no-op.
// - si le fichier n'existe pas ou retourne une autre valeur, le mode
//   production est activé avec une absence d'affichage des erreurs et une
//   obfuscation des exceptions levées mais non gérées sur le site web.
//   Les erreurs restent loggées dans un fichier et sur stderr.
function initialiserEnvironnement()
{
  define('FICHIER_ENVIRONNEMENT', __DIR__.'/../Environnement.inc.php');
  $fichierDeLog = __DIR__.'/../../sitecocktails_prod.log';
  if (file_exists(FICHIER_ENVIRONNEMENT)) {
    $environnement = strtolower(require FICHIER_ENVIRONNEMENT);
    if ('dev' === $environnement) {
      ini_set('display_errors', '1');
      ini_set('display_startup_errors', '1');
      error_reporting(E_ALL);
      ini_set('opcache.enable', '0');
      ini_set('log_errors', '1');
      ini_set('error_log', __DIR__.'/../../sitecocktails_dev.log');
      $fichierDeLog = __DIR__.'/../../sitecocktails_dev.log';
    } elseif ('no' === $environnement) {
      return;
    }
  } else {
    $environnement = 'dev';
  }
  // La doc n'est pas claire sur les comportements qui retournent des exceptions
  // et ceux qui sont des erreurs. Il semble que les erreurs sont un artefact
  // historique du langage donc on traite les deux au cas ou...
  // On notera que les erreurs sont enregistrées mais continuent l'exécution
  // du programme, contrairement aux exceptions.
  set_error_handler(function ($errno, $errstr, $errfile, $errline) use ($fichierDeLog, $environnement) {
    $message = sprintf(
      "[ERREUR %d] %s dans %s à la ligne %d\n",
      $errno,
      $errstr,
      $errfile,
      $errline);
    error_log($message, 3, 'php://stderr');
    error_log($message, 3, $fichierDeLog);
    if ('dev' === $environnement) {
      echo $message;
    }

    return false;
  });
  set_exception_handler(function ($throwable) use ($fichierDeLog, $environnement) {
    $message = sprintf(
      "[%s] %s dans %s à la ligne %d\nTrace de la pile:\n%s\n",
      get_class($throwable),
      $throwable->getMessage(),
      $throwable->getFile(),
      $throwable->getLine(),
      $throwable->getTraceAsString());
    error_log($message, 3, 'php://stderr');
    error_log($message, 3, $fichierDeLog);
    if ('dev' === $environnement) {
      echo $message;
    } else {
      echo "Erreur 500: une exception levée par le site n'a pas été gérée. ";
      echo "Demandez à l'administrateur du site de lire les logs";
      echo ' et de la corriger.';
    }
  });
}
