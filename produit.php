<?php
error_reporting (E_ALL);
ini_set('display_errors',1);
class Produit{
    private $nom ;
    private $prix;
    public function __construct($nom, $prix){
        $this->nom = $nom;
        $this->prix = $prix;
    }
    public function getNom(){
        return $this->nom;
    }
    public function getPrix(){
        return $this->prix;
    }
 public function setNom($nom){
        return $this->nom = $nom;
    }
    public function setPrix($prix){
        return $this->prix = $prix;
    }
        
    }
/// 2 em clsse
class Panier{
    private $produits = [];
    public function ajouter_produits($produit){
        $this->produits[] = $produit;
    }
    public function getTotal(){
        $total = 0;
        foreach($this->produits as  $produit){
            $total += $produit->getPrix();
        } return $total;
    }
    public function produit_cher(){
        if (count($this->produits) == 0 ){
            return 0;
        } else{
            if ($produit_cher = $this->produits[0]){
 foreach($this->produits as $produit){
if ($produit->getPrix() > $produit_cher->getPrix()){
    $produit_cher = $produit;
}
            } return $produit_cher;
        }
    }
}
    public function recherche_produit($nom){
        $trouver = false;
        if (count($this->produits) === 0 ){
            return 0;
        }
        else{
        foreach($this->produits as $produit){
if ($nom == $produit->getNom()){
    $trouver == true;
    return " C est vrai";
    break;
}
    } if (!$trouver){
        return "C est faux";
    }
    }
        }
        public function afficher(){
            foreach($this->produits as $produit){
                echo "Nom: {$produit->getNom()}; Prix: {$produit->getPrix()} <br> ";
            }
        }
}

// objets
$panier = new Panier;
$panier->ajouter_produits(new Produit("Savon", 8000));
$panier->ajouter_produits(new Produit("Lait", 2000));
$panier->ajouter_produits(new Produit("Sucre", 4000));
$paris = $panier->getTotal();
 $panier->afficher();
if ($paris){
    echo "LE prix total est $paris <br>";
}
$product = $panier->produit_cher();
if ($product) {
    echo "Le produit le plus cher est " . $product->getNom() . " avec un prix de " . $product->getPrix()."<br>";
}
echo $panier->recherche_produit("bool");
