nom_archive := Mailley.Rudy_Oftinger.Thomas_Rimlinger.Ken

all: fix test

fix:
	./vendor/bin/php-cs-fixer fix

test:
	./vendor/bin/phpunit tests

check:
	./vendor/bin/php-cs-fixer check

# Créer une archive pour rendre le projet.
zip: $(nom_archive).zip

# On crée un repertoire temporaire pour insérer le .git dans l'archive,
# contournant les limitations de "git archive" et de la commande zip pour
# l'insertion dans des sous-repertoires. C'est moche mais ça marche...
$(nom_archive).zip:
	rm -rf $(nom_archive) $(nom_archive).zip
	git archive --format=zip --prefix=$(nom_archive)/ HEAD > $(nom_archive).zip
	mkdir -p $(nom_archive)
	ln -s ../.git $(nom_archive)/.git
	zip -r $(nom_archive).zip $(nom_archive)/.git/
	rm -rf $(nom_archive)


zip-check: $(nom_archive).zip
	unzip -l $(nom_archive).zip

apt-install-system-php:
	sudo apt install -y php-xml composer

composer-install-dev-deps:
	composer install

# Force une configuration d'environnement de développement dans PHP.
set-php-dev-env:
	echo '<?php return "dev";' > src/Environnement.inc.php

# Désactive l'initialisation d'un environnement; utilise la préconfiguration
# de PHP.
set-php-no-env:
	echo '<?php return "no";' > src/Environnement.inc.php

# Configuration de l'environnement de développement du projet pour un système
# déjà configuré avec un serveur PHP et un exécutable composer.
setup-dev: composer-install-dev-deps set-php-dev-env

# Configuration de l'environnement de développement du projet pour un système
# linux basé sur debian (avec l'interpréteur PHP et composer du système).
setup-deb-dev: apt-install-system-php setup-dev

.PHONY: all fix test check apt-install-system-php composer-install-dev-deps \
	set-php-dev-env setup-dev setup-deb-dev set-php-no-env zip zip-check
