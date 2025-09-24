<?php
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Cocktails</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="style.css" type="text/css" media="screen"/>
    </head>
    <body>
        <header>
            <nav>
                <ul>
                    <li><a href="?page=recherche">Navigation</a></li>
                    <li><a href="?page=recettesPreferees">Recettes</a></li>
                    <li>
                        <p>Recherche&nbsp;:</p>
                        <form action="#" method="POST">
                            <input name="recherche" type="text"/>
                            <input type="submit" value="Rechercher"/>
                        </form>
                    </li>
                    <li>zone de connexion</li>
                </ul>
            </nav>
        </header>
        <footer>&copy;Cocktails by Rudy, Thomas et Ken</footer>
    </body>
</html>