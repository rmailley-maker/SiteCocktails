<?php

require_once __DIR__.'/../src/lib/LoggerUtilisateur.php';

use PHPUnit\Framework\TestCase;

use function Cocktail\est_date_naissance_valide as date_naissance_valide;
use function Cocktail\est_nom_ou_prenom_valide as nom_prenom_valide;
use function Cocktail\est_nom_utilisateur_valide as login_valide;
use function Cocktail\est_sexe_valide as sexe_valide;

final class LoggerUtilisateurTest extends TestCase
{
  public function testLoginVide()
  {
    $this->assertFalse(login_valide(''));
  }

  public function testLoginLettresAccentuees()
  {
    $this->assertFalse(login_valide('thomàs'));
  }

  public function testLoginEspaces()
  {
    $this->assertFalse(login_valide('login avec espace'));
  }

  public function testLoginLettresMinuscules()
  {
    $this->assertTrue(login_valide('thomas'));
  }

  public function testLoginLettresMajuscules()
  {
    $this->assertTrue(login_valide('THOMAS'));
  }

  public function testLoginChiffres()
  {
    $this->assertTrue(login_valide('123456789'));
  }

  public function testLoginAvecToutMelangee()
  {
    $this->assertTrue(login_valide('ThomAs2005'));
  }

  public function testNomPrenomVide()
  {
    $this->assertTrue(nom_prenom_valide(''));
  }

  public function testNomPrenomTiretsNonEncadreesParDesLettres()
  {
    $this->assertFalse(nom_prenom_valide('-'));
    $this->assertFalse(nom_prenom_valide(' -'));
    $this->assertFalse(nom_prenom_valide('- '));
    $this->assertFalse(nom_prenom_valide(' - '));
    $this->assertFalse(nom_prenom_valide("'-"));
    $this->assertFalse(nom_prenom_valide("-'"));
    $this->assertFalse(nom_prenom_valide("'-'"));
    $this->assertFalse(nom_prenom_valide('a-'));
    $this->assertFalse(nom_prenom_valide('-a'));
  }

  public function testNomPrenomTiretsEncadrees()
  {
    $this->assertTrue(nom_prenom_valide('a-b'));
  }

  public function testNomPrenomApostropheEncadree()
  {
    $this->assertTrue(nom_prenom_valide("a'b"));
  }

  public function testNomPrenomApostrophesNonEncadreesParDesLettres()
  {
    $this->assertFalse(nom_prenom_valide("'"));
    $this->assertFalse(nom_prenom_valide("a'"));
    $this->assertFalse(nom_prenom_valide("'a"));
    $this->assertFalse(nom_prenom_valide("' "));
    $this->assertFalse(nom_prenom_valide(" '"));
    $this->assertFalse(nom_prenom_valide(" ' "));
  }

  public function testNomPrenomMinusculesUniquement()
  {
    $this->assertTrue(nom_prenom_valide('thomas'));
  }

  public function testNomPrenomMajusculesUniquement()
  {
    $this->assertTrue(nom_prenom_valide('THOMAS'));
  }

  public function testNomPrenomLettresAccentuees()
  {
    $this->assertTrue(nom_prenom_valide('thomàs'));
  }

  public function testNomPrenomUnEspace()
  {
    $this->assertTrue(nom_prenom_valide('prenom composee'));
  }

  public function testNomPrenomPlusieursEspaces()
  {
    $this->assertTrue(nom_prenom_valide('prenom  composee'));
  }

  public function testNomPrenomToutMelangees()
  {
    $this->assertTrue(nom_prenom_valide("prénom avec  tout-mél'ANgée"));
  }

  public function testDateNaissanceVide()
  {
    $this->assertTrue(date_naissance_valide(''));
  }

  public function testDateNaissanceFormatInvalide()
  {
    $this->assertFalse(date_naissance_valide('date avec format invalide'));
    $this->assertFalse(date_naissance_valide('05-06-01'));
    $this->assertFalse(date_naissance_valide('02005-06-01'));
    $this->assertFalse(date_naissance_valide('2005-6-01'));
    $this->assertFalse(date_naissance_valide('2005-006-01'));
    $this->assertFalse(date_naissance_valide('02-06-1'));
    $this->assertFalse(date_naissance_valide('02-06-001'));
    $this->assertFalse(date_naissance_valide('06-01'));
    $this->assertFalse(date_naissance_valide('2005/06/30'));
  }

  public function testDateNaissancePasAnterieurA18Ans()
  {
    $this->assertFalse(date_naissance_valide('2025-06-30'));
  }

  public function testDateNaissanceAnterieurA18Ans()
  {
    $this->assertTrue(date_naissance_valide('2005-06-30'));
  }

  public function testSexeValideSiVide()
  {
    $this->assertTrue(sexe_valide(''));
  }

  public function testSexeInvalideSiNiFNiH()
  {
    $this->assertFalse(sexe_valide('a'));
  }

  public function testSexeValideSiH() {
      $this->assertTrue(sexe_valide('h'));
      $this->assertTrue(sexe_valide('H'));
  }

  public function testSexeValideSiF() {
      $this->assertTrue(sexe_valide('f'));
      $this->assertTrue(sexe_valide('F'));
  }
}
