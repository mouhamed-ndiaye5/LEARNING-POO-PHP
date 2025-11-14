<?php /*
class Lampe{
    private $allumer = false;
    public function allumer(){
       return $this->allumer = true;
    }
    public function eteindre(){
        return $this->allumer = false;
    }
    public function etat(){
        if ($this->allumer == true){
            echo "La lampe est allumer";
        } else{echo " la lampe est eteinte";}
    }
}
//$lampe= new Lampe;
//$lampe->eteindre();
//$lampe->etat();
// exo 2
class Compte{
    private $titulaire;
    private $solde = 5000 ;
    private $bool = false;
    public function retirer($montant){
if ($montant <= $this->solde){
$this->bool =true;
} 
if ($this->bool == true){
echo "vous allez faire un retrait avec succes";
    } else {
        echo "Impossible votre solde est insuffisant";
    }
}
}
//$amed = new Compte();
//$amed->retirer(6000);

// exo 3
class Panier {
    private $produits = [];

    public function ajouterProduit($produit) {
        $this->produits[] = $produit;
    }

    public function getTotal() {
        $total = 0;
        foreach ($this->produits as $produit) {
            $total += $produit->getPrix();
        }
        return $total;
       
    }
}

$panier = new Panier();
$panier->ajouterProduit(new Produit("Riz", 5000));
$panier->ajouterProduit(new Produit("Huile", 3000));

$total = $panier->getTotal();
if ($total){ echo "Le total du panier est : " . $this->total . " FCFA";} 
*/
class Utilisateurs {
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
        $this->estconnecte = true;
        return "Utilisateur connecté";
    }

    public function se_deconnecter(){
        $this->estconnecte = false;
        return "Utilisateur déconnecté";
    }
}

class Admin extends Utilisateurs {
    private $permissions;

    public function getPermissions(){
        return $this->permissions;
    }
        
    public function setPermissions($permissions){
        $this->permissions = $permissions;
    }
}

// Utilisateur simple
$Marc = new Utilisateurs("Marc", "User", "marc@gmail.com");
echo $Marc->se_connecter() . "<br>";
if ($Marc->estConnecte()) {
    echo "L'utilisateur {$Marc->getNom()} est maintenant connecté<br>";
}

// Admin
$admin = new Admin("Jean", "Admin", "jean@gmail.com");
$admin->setPermissions("Gérer les utilisateurs");

echo "Admin : {$admin->getNom()} <br>";
echo "Rôle : {$admin->getRole()} <br>";
echo "Permissions : {$admin->getPermissions()}";