<?php

// Fichier principal permettant une inclusion unique (require_once) pour
// accéder aux fonctionnalités de l'espace de nom Cocktail dans le repertoire
// "src/lib".

namespace Cocktail;

require_once __DIR__.'/Environnement.php';
require_once __DIR__.'/Ressource.php';
require_once __DIR__.'/Exception.php';
require_once __DIR__.'/Ingredient.php';
require_once __DIR__.'/Recette.php';
require_once __DIR__.'/Recherche.php';
require_once __DIR__.'/RecetteCorrespondante.php';
require_once __DIR__.'/LoggerUtilisateur.php';
