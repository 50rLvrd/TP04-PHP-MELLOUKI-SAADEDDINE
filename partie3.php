<?php

class Personne {
    private string $nom = "";
    private string $prenom = "";
    private string $dateNaissance = "";

    public function __set(string $name, mixed $value): void {
        // TODO : n'autoriser que les propriétés existantes
        // Indice : property_exists($this, $name)
        // Sinon : afficher un message "Propriété $name inexistante"
        if (strlen($value) >= 2) {
            
            if (property_exists($this, $name)) {
            $this->$name = $value;
            } 
            else {
            echo "Propriété $name inexistante" . "<br>";
            }
        }
        else{
            throw new InvalidArgumentException('Valeur doit etre au moins 2 charactere');
        }
        
    }

    public function __get(string $name): mixed {
        // TODO : retourner la valeur si la propriété existe, sinon null
        if (property_exists($this, $name)) {
            return $this->$name;
        } 
        else {
            echo "Propriété $name inexistante" . "<br>";
        }
    }

    public function __isset(string $name): bool {
        // TODO
        if (property_exists($this, $name)) {
            return true;
        } 
        else {
            return false;
        }
    }

    public function __unset(string $name): void {
        // TODO : remettre la propriété à "" (chaîne vide)
        if (property_exists($this, $name)) {
            $this->$name = "";
        } 
        else {
            echo "Propriété $name inexistante <br>";
        }
    }
}

$p = new Personne();
$p->nom = "Hachimi";             // → __set
echo $p->nom . "<br>";      // → __get
echo "<br>";
var_dump(isset($p->nom)). "<br>";       // → __isset
echo "<br>";
unset($p->nom);                 // → __unset
echo "<br>";
var_dump(isset($p->nom));
echo "<br>";
echo "<br>";
$p->telephone = "0600000000";   // propriété inexistante :
//  que se passe-t-il ?
//  on obtient le message traite dans else "Propriété telephone inexistante"

// Questions :
/*
3.1
3.2
sans __set en écrivant $p->nom = "X" ,si nom est private
on obtient un message d'erreur comme quoi la variable
qu'on veut modifier est inaccessible a cause de l'attribut private qu'on lui a donner
Par contre avec __set on peut bien modifier la variable hors de la classe comme on a fait dans le code au dessus
3.3
__set ne casse pas l'encapsulation si elle est correctement 
implementee, mais elle peut affaiblir la clarte du code et introduire
 des risques si elle est mal configuree.
 pour valider la valeur on utilise la fonction (property_exists($this, $var)
avec des structure conditionnele if else
*/
// 3.4
echo "<br>";
try {
    $p->nom = "a";
} catch (InvalidArgumentException $exception) {
    echo "Erreur : " . htmlspecialchars($exception->getMessage(), ENT_QUOTES, "UTF-8") . "<br>";
}