<?php
declare(strict_types=1);

class Animal {
    public function manger(): void {
        echo "Je mange." . PHP_EOL;
    }
}

class Chien extends Animal {
    public function aboyer(): void {
        echo "Wouf !" . PHP_EOL;
    }
}
# 6.1 a
class Chat extends Animal {
    public function miauler(): void { echo "Miaou !" . PHP_EOL; }
}
# 6.1 b
# Non : Call to undefined method Chien::miauler(). 
# miauler() appartient à Chat, et Chien n'en hérite pas.

$c = new Chien();
$c->manger();    // héritée d'Animal
$c->aboyer();    // propre à Chien
?>

<?php
/*
class Personne {
    public function __construct(protected string $nom) {}

    public function presentation(): string {
        return "Je suis " . $this->nom;
    }
}

class Etudiant extends Personne {
    public function __construct(string $nom, private string $filiere) {
        parent::__construct($nom);   // appelle le constructeur du parent
    }

    public function presentation(): string {
        return parent::presentation() . ", étudiant en " . $this->filiere;
    }
}

$e = new Etudiant("Ahmed", "Informatique");
echo $e->presentation() . "<br>";
*/

/*
6.2 a
Sans parent::__construct($nom), $nom n'est jamais initialisé : 
presentation() lève Typed property Personne::$nom must not be accessed before initialization. 
Le constructeur de la classe fille remplace celui du parent et n'appelle pas le parent automatiquement.
6.2 b
Avec private, $nom serait inaccessible dans Etudiant. Avec protected, il est accessible dans la classe et ses filles, 
mais pas depuis l'extérieur.
*/

class Base {
    final public function afficher(): void {
        echo "Méthode finale" . "<br>";
    }
}

final class Outil {
    public const VERSION = "1.0";
}

class Produit {
    public function __construct(public readonly string $reference) {}
}

$p = new Produit("REF-001");
echo $p->reference . "<br>";
/*
6.3.a Les trois erreurs :

1.Cannot override final method Base::afficher()
2.Class SousOutil cannot extend final class Outil
3.Cannot modify readonly property Produit::$reference

6.4
*/
?>
<?php
class Personne {
    public string $nom;
    public string $prenom;
    private string $dateNaissance;
    private string $villeNaissance;
    private string $cin;

    public function __construct(string $nom, string $prenom, string $dateNaissance,
                                string $villeNaissance, string $cin) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->villeNaissance = $villeNaissance;
        $this->cin = $cin;
    }

    protected function getAge(): int {
        return (new DateTime($this->dateNaissance))->diff(new DateTime())->y;
    }

    public function __toString(): string {
        return "{$this->prenom} {$this->nom} ({$this->getAge()} ans)";
    }
}

class Etudiant extends Personne {
    private string $cne;

    public function __construct(string $nom, string $prenom, string $dateNaissance,
                                string $villeNaissance, string $cin, string $cne) {
        parent::__construct($nom, $prenom, $dateNaissance, $villeNaissance, $cin);
        $this->cne = $cne;
    }

    public function getCne(): string {
        return $this->cne;
    }

    public function __toString(): string {
        return parent::__toString() . " - CNE : " . $this->cne;
    }
}

$etudiants = [];
$etudiants[] = new Etudiant("Alaoui", "Youssef", "2002-03-10", "Casablanca", "AB111111", "R100001");
$etudiants[] = new Etudiant("Benani", "Salma",   "2001-11-25", "Rabat",      "BC222222", "R100002");
$etudiants[] = new Etudiant("Chraibi", "Omar",   "2003-01-05", "Fès",        "CD333333", "R100003");
$etudiants[] = new Etudiant("Driouch", "Lina",   "2002-07-19", "Marrakech",  "DE444444", "R100004");
$etudiants[] = new Etudiant("El Fassi", "Anas",  "2000-09-30", "Tanger",     "EF555555", "R100005");

foreach ($etudiants as $e) {
    echo $e . "<br>";
}
/*

6.4.a Avec getAge() privée, l'appel depuis Etudiant donne Call to private method Etudiant::getAge() from scope Etudiant. Il faut la passer en protected (ou public).

6.4.b dateNaissance est private : seule Personne y a accès. Même si un Etudiant est une Personne, la visibilité est définie par la classe qui déclare l'attribut, et les classes filles ne voient pas ses membres privés. PHP lève un Warning: Undefined property à la lecture, et crée une propriété dynamique distincte à l'écriture. Pour y accéder, il faut un accesseur ou une visibilité protected.

6.4.c On évite la duplication (principe DRY). Si le format d'affichage de Personne change, Etudiant en profite automatiquement, et il y a moins de risques d'incohérence.

*/


/*
7.1 
Dans un_an(), $this->montant 1 * ... : l'opérateur est manquant entre montant et 1, ce qui donne une erreur de syntaxe. Il devait y avoir un +.
7.2
Montant après un an, avec un taux de t % : montant × (1 + t / 100)
Le code de l'étudiant multiplie par montant une seconde fois, ce qui est faux mathématiquement.
7.3
Non : l'énoncé dit « montant initial et intérêt », mais le constructeur prend l'intérêt en premier. 
Les deux paramètres étant des nombres, PHP n'a aucun moyen de détecter une inversion à l'appel, 
ce qui produit un résultat faux sans message d'erreur (par exemple new Compte(400, 10) créerait un compte de 10 DH à 400 %).
*/



class Compte {
    private float $montant;
    private float $interet;   // en pourcentage annuel

    public function __construct(float $montantInitial, float $interet) {
        $this->montant = $montantInitial;
        $this->interet = $interet;
    }

    public function un_an(): void {
        $this->montant = $this->montant * (1 + $this->interet / 100);
    }

    public function get_montant(): float {
        return $this->montant;
    }
}

$c1 = new Compte(400, 10);
$c2 = new Compte(2500, 5);

for ($i = 1; $i <= 10; $i++) {
    $c1->un_an();
    $c2->un_an();
}

echo '<p> Valeur du compte 1 = ' . number_format($c1->get_montant(), 2, ',', ' ') . ' dirhams </p>';
echo '<p> Valeur du compte 2 = ' . number_format($c2->get_montant(), 2, ',', ' ') . ' dirhams </p>';