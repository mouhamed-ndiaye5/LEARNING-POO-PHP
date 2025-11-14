<?php
/*class Utilisateur {
private $nom;
private $role;
private $connect = false ;

public function __construct($nom, $role, $connect){
$this->nom = $nom;
$this->role = $role;
$this->connect = $connect;
}
public function est_connecter(){
    if ($this->connect === true ){
       
        return true ;
    } elseif($this->connect ===  false ){
        
         return false;
    } else{ die;}

}
public function est_admin(){
    if ($this->role == "admin" && $this->connect === true){
        return true;
    } else {return false ; }
}

}

$moussa = new Utilisateur("Moussa", "admin", true);
$awa = new Utilisateur("Awa", "user", false);
 echo $moussa->est_connecter();
  echo $moussa->est_admin(); 
  class Utilisateurs{
    protected $nom;
    protected $role;
    protected $email;
    private $estconnecte = false;
    public function __construct($nom, $role, $email){
        $this->nom = $nom;
        $this->role = $role;
        $this->email = $email;
       
    }
    public function getNom(){
        return $this->nom;
    }

    public function getRole(){
        return $this->role;
    }

    public function getEmail(){
        return $this->email;
    }

    public function estConnecte(){
        return $this->estconnecte;
    }
    public function se_connecter(){
        return $this->est_connecte = true;
      
    } 
    public function se_deconnecter(){
        $this->estconnecte = false;
        return "Utilisateur s est deconnecte ";
    }


}
class Admin extends Utilisateurs{
    private $permissions;
   
    public function getPermissions(){
        return $this->permissions;
    }
    public function setPermissions($permissions){
        return $this->permissions = $permissions ;
    }
}

$Marc = new Utilisateurs("Marc","Users","marc@gmail.com");
 $connect = $Marc->se_connecter(); if ($connect){
    echo "L utilisateur nommer {$Marc->getNom()} vient de se connecter";
 }
$Marc = new Admin();
$admin = $Marc->getPermissions();
if ($admin){
    $Marc->getRole() == $admin;
    echo $Marc->getRole();
} */
$a = 5;
$b = "5";

var_dump($a == $b); // true, car PHP convertit le string en int
var_dump($a === $b); // false, car types différents (int vs string)
