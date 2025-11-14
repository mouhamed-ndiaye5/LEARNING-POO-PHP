<?php  
/*
class Livre{
    private $titre;
    private $auteur;
    public function __construct($titre, $auteur){
        $this->titre = $titre;
        $this->auteur = $auteur;
    }
    public function getTitre(){
        return $this->titre;
    }
    public function getAuteur(){
        return $this->auteur;
    }
    public function setTitre($titre){
         $this->titre = $titre;
    }
    public function setAuteur($auteur){
         $this->auteur = $auteur;
    }
}
// classe bibliotheque
class bibliotheque{
    private $livres= [];
    public function ajouter($livre){
        $this->livres[] = $livre;
    }
    public function afficher(){
        foreach ($this->livres as $livre ){
            echo "Ce livre qui a comme titre {$livre->getTitre()} est ecrit par {$livre->getAuteur()} <br> ";
        }
    }
    public function recherche($titre){
       
        foreach($this->livres as $livre){
            if ($titre == $livre->getTitre()){
                echo "True <br>";
        
                break;
            } 
          } if ($titre !== $livre->getTitre()){ echo " False <br>";}
    }
}

// Place aux objets
$l1 = new Livre("Femme noir", "Faty Dieng");
$l2 = new Livre ("Afrique", "David Diop");
$bib = new bibliotheque;
$bib->ajouter($l1);
$bib->ajouter($l2);
$bib->afficher();

$bib->recherche("bring"); */
Class Livre{
    private $titre;
    private $auteur;
    private $livres = [];
    public function __construct($titre, $auteur){
        $this->titre = $titre;
        $this->auteur = $auteur;
    }
    public function getTitre(){
        return $this->titre;
    }
    public function getAuteur(){
        return $this->auteur;
    }
    public function setTitre($titre){
         $this->titre = $titre;
    }
    public function setAuteur($auteur){
         $this->auteur = $auteur;
    }
    public function ajouter_livre($livre){
        $this->livres[] = $livre;
       
    }
    public function supprimer_livre($livre){
    foreach($this->livres as $index=>$livress){
        if ($livre == $livress ){
            unset($this->livres[$index]);
            echo "Le livre {$livre} supprimé <br>";
        }
    } 
}
}

$l1 = new Livre("Femme noir", "Faty Dieng");
$l2 = new Livre ("Afrique", "David Diop");
$l1->ajouter_livre($l1);
$l2->ajouter_livre("Manuelle");
$l2->supprimer_livre("Manuelle");
