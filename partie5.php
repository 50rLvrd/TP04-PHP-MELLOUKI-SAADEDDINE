<?php
class Utilisateur {
    public string $nom;
    public int $age;
    private string $motDePasse;

    public function __construct(string $nom, int $age, string $motDePasse) {
        $this->nom = $nom;
        $this->age = $age;
        $this->motDePasse = $motDePasse;
    }
/*
    public function __serialize(): array {
        return [
            'nom' => $this->nom,
            'age' => $this->age,
            // $motDePasse est volontairement exclu pour des raisons de sécurité
        ];
    }
*/
    public function __unserialize(array $data): void {
        $this->nom = $data['nom'];
        $this->age = $data['age'];
        $this->motDePasse = "";   // à réinitialiser
    }
}

$u = new Utilisateur("Alice", 25, "secret123");
$serialise = serialize($u);
echo "Sérialisé : $serialise" . "<br>";
$restaure = unserialize($serialise);
var_dump($restaure);

/*
5.1
chaine : Sérialisé : O:11:"Utilisateur":2:{s:3:"nom";s:5:"Alice";s:3:"age";i:25;}
Le mot de passe n'y figure pas.
5.2
sans __serialize 
chaine : Sérialisé : O:11:"Utilisateur":3:{s:3:"nom";s:5:"Alice";s:3:"age";i:25;s:23:"UtilisateurmotDePasse";s:9:"secret123";}
Le mot de passe apparaît en clair
s'il est stocké dans un fichier, une session ou un cookie, il fuite.
5.3
$motDePasse vaut "". Dans une vraie application :
on ne stocke jamais de mot de passe en clair, seulement un hash (password_hash) en base ;
après désérialisation, on recharge les données sensibles depuis la base ou on redemande l'authentification.
5.4
nserialize() sur des données contrôlées par l'utilisateur permet une PHP Object Injection : 
l'attaquant fabrique une chaîne qui instancie des classes existantes de l'application. 
Leurs méthodes magiques (__wakeup, __destruct, __toString…) s'exécutent alors avec des valeurs choisies par lui, 
ce qui peut mener à la suppression de fichiers, à l'exécution de code, etc. Alternative : json_encode() / json_decode(), 
qui ne produisent que des données et pas d'objets arbitraires. À défaut, on peut utiliser unserialize($s, ['allowed_classes' => false]).
*/