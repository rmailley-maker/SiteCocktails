<?php
session_start();
if (isset($_GET['recherche'])) {
  $champDeRecherche = $_GET['recherche'];
} else {
  $champDeRecherche = '';
}
?>
<!DOCTYPE html>
<html>
  <head>
        <title><?php if (isset($_GET['page'])) {
          echo ucfirst($_GET['page']);
        } else {
          echo 'Cocktails';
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
            <label for="recherche">Recherche&nbsp;:</label>
            <form action="#" method="GET">
              <input type="text" name="recherche" id="recherche"
                     value="<?php echo htmlspecialchars($champDeRecherche); ?>" />
              <input type='hidden' name='page' value='recherche' />
              <input type="submit" value="Rechercher" />
            </form>
          </li>
          <li><?php require_once __DIR__.'/zone_utilisateur.php'; ?></li>
        </ul>
      </nav>
    </header>
    <main>
<?php $pagesPossibles = ['navigation', 'recettesPreferees', 'recherche', 'inscription'];
if (isset($_GET['page'])) {
  if (in_array($_GET['page'], $pagesPossibles)) {
    if ('navigation' == $_GET['page']) {
      require_once __DIR__.'/'.$_GET['page'].'.php';
    } else { ?>
        <article>
            <?php require_once __DIR__.'/'.$_GET['page'].'.php'; ?>
        </article>
      <?php }
    } else { ?>
      <h1>Erreur 404&nbsp;: Page non trouv&eacute;e</h1>
<?php }
    } else { ?>
      <div class="accueil">
        <h1>Bienvenue sur le site de cocktails</h1>
        <p>Cliquez sur "Navigation" pour découvrir les différentes recettes !</p>
      </div>
<?php } ?>
    </main>
    <footer>&copy;Cocktails by Rudy, Thomas et Ken</footer>
  </body>
</html>
