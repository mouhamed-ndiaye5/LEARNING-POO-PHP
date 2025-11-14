<?php
class Banque{
    protected  $compte;
    public array $comptes = [];
    private $solde;
    public function __construct($compte){
        $this->compte = $compte;
    }
    public function getCompte(){
        return $this->compte;
    }       

public function ajouter_compte( $compte){
    $this->comptes[] = $compte ;
   
} ////////////////////////////////////
    public function removeCompte($compte) {
        // Trouver l'index du compte à supprimer
        $index = array_search($compte, $this->comptes);
        if ($index !== false) {
            // Supprimer le compte donné de la liste de comptes
            unset($this->comptes[$index]);
            // Ré-indexer le tableau
            $this->comptes = array_values($this->comptes);
            echo "Compte '$compte' supprimé avec succès.";
            var_dump($this->comptes);
        }
    }
public function deposer_compte($somme){
  return  $this->solde += $somme ;

}
public function retirer_compte($somme){
    if ($this->solde >= $somme){
        return $this->solde -= $somme ;
    } else {echo 'Solde insuffisant' ;}
}

}

class Compte {
    private $nom;
    private $numero;
    private $solde;
    public function __construct($nom, $numero, $solde){
        $this->nom = $nom;
        $this->numero = $numero;
        $this->solde = $solde;
    }
  public function deposer_compte($somme){
      $this->solde += $somme ;
    echo "Nom de compte : $this->nom <br> Numero de compte : $this->numero <br> Nouveau solde : $this->solde <br>";
  }
  public function retirer_compte($somme){
    if ($this->solde >= $somme){
         $this->solde -= $somme ;
         echo "Nom de compte : $this->nom <br> Numero de compte : $this->numero <br> Nouveau solde : $this->solde <br>";
    } else {echo 'Solde insuffisant' ;}
}
}
// objet et les bugs commencent

$c = new Compte("Mouhamed", "24580", 20000);
$c->deposer_compte(5000);
$c->retirer_compte(2000);
$compte1 = new Banque("Amed");
$compte1->ajouter_compte("Mouhamed");
$compte1->ajouter_compte("Amed");
$compte1->ajouter_compte("Rassoul");

 $compte1->removeCompte("Rassoul");
