<?php
class Voiture {
    public string $couleur;
    public int $vitesse;

    public function __construct(string $couleur = "Blanche", int $vitesse = 0) {
        $this->couleur = $couleur;
        $this->vitesse = $vitesse;
    }

    public function afficher(): void {
        echo "Couleur : {$this->couleur} | Vitesse : {$this->vitesse} km/h <br>";
    }
}

$v1 = new Voiture();               // valeurs par défaut
$v2 = new Voiture("Rouge", 50);    // valeurs personnalisées
$v1->afficher();
$v2->afficher();

$test1 = new Voiture("Noire");
$test2 = new Voiture(120);
$test1->afficher();
$test2->afficher();

// 2.1
// a.
// On remarque que lorsequ'on cree un objet avec declaration d'un seul 
// attribut, le premier attribut dans le constructeur prend la valeur donne 
// comme parametre et le deuxieme prend la valeur par default, c'est pour 
// ca que la couleur de la voiture test2 est 120 et pas sa vitesse.

// 2.1
// b.
// La promotion de propriétés du constructeur (PHP 8.0+) permet de déclarer
// et d’initialiser une propriété directement dans la signature du constructeur,
// sans avoir à la déclarer séparément dans la classe ni à écrire
// l’affectation $this->x = $x. Le code devient ainsi beaucoup plus court, 
// plus lisible et plus facile à maintenir

// 2.2
// a.
// Fatal error: Cannot redeclare Voiture::__construct()
// En PHP, on ne peut pas redéfinir plusieurs constructeurs (__construct) dans
// une même classe car PHP ne supporte pas la surcharge de méthodes
// (method overloading)

// b.
// Solution : un seul constructeur avec des valeurs par défaut


class Voiture2 {
    public function __construct(public string $couleur) {
        echo "Voiture {$this->couleur} créée." . "<br>";
    }

    public function __destruct() {
        echo "Voiture {$this->couleur} détruite." . "<br>";
    }
}

$maVoiture = new Voiture2("Blanche");
unset($maVoiture);          // appelle __destruct()
echo "Fin du script." . "<br>";
echo "<br>";
//2.3
//a.
// 1 er message est echo du constructeur
// 2 eme message est echo du destructeur
// 3 eme message est l'echo simple du script


//b.
// 1 er message est echo du constructeur
// 2 eme message est l'echo simple du script
// 3 eme message est echo du destructeur

$a = new Voiture2("Rouge");
$b = new Voiture2("Bleu");

//c.
// Le premier objet cree est le dernier detruite
// Le dernier cree est le premier detruit