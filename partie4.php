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
    public function __toString(): string {
    // TODO : utiliser $this->getAge() (méthode privée !)
    $age = $this->getAge();
    return "$this->prenom $this->nom ($age ans)";

    }

    // ----- Méthode privée -----
    private function getAge(): int {
        $naissance = new DateTime($this->dateNaissance);
        $aujourdhui = new DateTime();
        $difference = $aujourdhui->diff($naissance);
        return $difference->y;
    }
    public function __destruct() {
        echo "Detruire : " . __CLASS__ ." ".$this->nom." ".$this->prenom."<br>";
    }
}
$p = new Personne("Hachimi", "Sara", "2000-05-14", "Marrakech", "EE123456");
echo $p . "<br>";
// 4.1
// la methode getAge() fonctionne ici car une methode private ne dit pas inaccesible 
// mais dit accesible dans le scope de la classe, donc un appel a l'interieur de la 
// classe est autorisee par contre un appel a l'exterieur de la classe n'est pas autorise, 
// dans notre cas la methode __toString est une methode interne de la classe donc l'utilsation 
// de getAge() est autorisee est fonctionne sans erreur

//4.2
// Fatal error: Personne::__toString(): Return type must be string when declared

//4.3
//