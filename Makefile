
all: fix test

fix:
	./vendor/bin/php-cs-fixer fix

test:
	./vendor/bin/phpunit tests

check:
	./vendor/bin/php-cs-fixer check

# Configuration de l'environnement de développement PHP pour un système
# linux basé sur debian (avec l'interpréteur du système).
setup:
	sudo apt install -y php-xml composer
	composer require --dev friendsofphp/php-cs-fixer phpunit/phpunit
