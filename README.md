# Sitecocktails

Groupe: MAILLEY-OFTINGER-RIMLINGER / TP3


## Servir le projet avec un serveur web

Le projet de nécessite pas d'autres dépendances qu'un serveur HTTP équipé
d'un module d'interprétation pour PHP 7.1.3+.

L'ensemble des fichiers dynamiques et statiques à servir par ce serveur se
trouvent par convénience dans le dossier `src` pour faciliter sa consultation
locale en faisant juste pointer le serveur web sur le dossier `src` en
question. Exemple en utilisant le serveur php intégré à l'interpréteur PHP:

> php -S 127.0.0.1:8000 -t ./src

Par défaut, le projet est lancé en mode "production" et n'affiche pas les
erreurs non gérées par la logique du code (telles que les exceptions non
attrapées ou les erreurs de syntaxe) sur la page web, pour éviter les fuites
d'informations. Les erreurs sont quand même enregistrées dans un fichier de log
`sitecocktails_prod.log` créé à la racine du projet.

Pour configurer le projet en mode "développement", utiliser
`make set-php-dev-env`; les erreurs sont ainsi enregistrées dans
`sitecocktails_dev.log` et aussi affichées sur la page web.

Pour empêcher le projet de modifier la configuration par défaut de PHP (si on
utilise un serveur préconfiguré par exemple), utilisez `make set-php-no-env`
ou commentez la ligne d'initialisation de l'environnement au début du fichier
`src/index.php`.


## Fichiers de configurations du projet

Le projet contient certains fichiers d'inclusion (présents par défaut ou non,
créés à la volée lors de l'activation de certaines fonctions ou non) permettants
de stocker des informations nécessaires à son bon fonctionnement.

- `src/resources/Donnees.inc.php`: fichier de données contenant les
                                   ingrédients, recettes et catégories
                                   utilisés dans le projet. Présent par défaut.
- `src/Environnement.inc.php`: fichier optionnel permettant de passer le projet
                               en mode "développement", activant l'affichage
                               d'erreurs avec des informations sensibles sur la
                               page et dans les logs et désactivant le cache.
                               Ce mode est activé si une des commandes
                               `make setup-dev`, `make setup-deb-dev` ou
                               `make set-php-dev-env` a été utilisée.
                               Créé à la volée si une des commandes précédentes
                               a été utilisée.
- `src/Utilisateurs.inc.php`: fichier servant de "base de donnée" des
                              utilisateurs inscrits sur le site.
                              Créé à la volée après l'inscription d'un
                              utilisateur au site de cocktails.


## Installation des dépendances de développement

Pour installer les dépendances de développement permettant de formater le code
et de lancer les tests unitaires, un Makefile est mise à disposition. Si le
gestionnaire de paquets PHP composer et un serveur web sont déjà installés sur
le système, la commande suivante installe et configure le projet en mode de
développement.

> make setup-dev

Pour installer l'interpréteur PHP et le paquet composer du système sur une
distribution basée sur debian, on peut utiliser (commande demandant des droits
superutilisateur par sudo):

> make setup-deb-deb

Ces commandes configurent toutes les deux le projet en mode développement.
