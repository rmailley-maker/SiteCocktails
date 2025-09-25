<?php
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title><?php if (isset($_GET["page"])) {
            echo ucfirst($_GET["page"]);
        } else {
            echo "Cocktails";
        } ?></title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="style.css" type="text/css" media="screen"/>
    </head>
    <body>
        <header>
            <nav>
                <ul>
                    <li><a href="?page=navigation">Navigation</a></li>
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
        <main>
<?php
$pagesPossibles = array("navigation","recettesPreferees");
if (isset($_GET['page'])) {
    if (in_array($_GET['page'], $pagesPossibles)) {
        include($_GET['page'] . ".php");
    }
} else {?>
            <h1>Bienvenue sur le site de cocktails</h1>
<?php
}
?>
        </main>
        <footer>&copy;Cocktails by Rudy, Thomas et Ken</footer>
    </body>
</html>