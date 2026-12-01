<?php
class Personne {

    // ----- Attributs publics -----
    public string $nom;
    public string $prenom;

    // ----- Attributs privés -----
    private string $dateNaissance;   // format "AAAA-MM-JJ"
    private string $villeNaissance;
    protected string $cin;

    // ----- Constructeur -----
    public function __construct(
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $villeNaissance,
        string $cin
    ) {
        // TODO : initialiser les 5 attributs avec $this->
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->villeNaissance = $villeNaissance;
        $this->cin = $cin;
    }

    // ----- Méthode publique -----
    public function getName(): string {
        // TODO : retourner "Prénom Nom"
        return $this->prenom . " " . $this->nom;
    }

    // ----- Méthode privée -----
    private function getAge(): int {
        // TODO : calculer l'âge avec DateTime
        // Indice : $naissance = new DateTime($this->dateNaissance);
        //          $aujourdhui = new DateTime();
        //          $naissance->diff($aujourdhui)->y
        $naissance = new DateTime($this->dateNaissance);
        $aujourdhui = new DateTime();
        $difference = $aujourdhui->diff($naissance);
        return $difference->y;
    }
    public function printAge(): void{
        echo "Age: " . $this->getAge() . "<br>";
    }
    public function __destruct() {
        echo "Detruire : " . __CLASS__ ." ".$this->nom." ".$this->prenom."<br>";
    }
}

$p = new Personne("Hachimi", "Sara", "2000-05-14", "Marrakech", "EE123456");

echo $p->getName() . "<br>";   // à vous de prédire le résultat
// resultat est Sara Hachimi
echo $p->nom . "<br>";

// resultat est Hachimi

// 1.1

//echo $p->cin;
// Fatal error: Uncaught Error: Cannot access private property Personne::$cin

// echo $p->dateNaissance;
// Fatal error: Uncaught Error: Cannot access private property Personne::$dateNaissance

// echo $p->getAge();
// Fatal error: Uncaught Error: Call to private method Personne::getAge() from global scope

// 1.2
// laisser cin en public va faciliter l'acces a ce variable pour tous les utilisateur ce qui va provoquer des problems

// 1.3
// meme si getAge() est privée, on peut bien l'utiliser pour des methode de classe comme la fonction pour afficher les informations de la personne ou 
// une fonction pour verifier si la personne est mineur ou majeur etc.
$p->printAge();

// 1.4
// Fatal error: Uncaught Error: Cannot access protected property Personne::$cin
// Le comportement depuis l'exterieur ne change pas