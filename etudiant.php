<?php
error_reporting (E_ALL);
ini_set('display_errors',1);
class Etudiant{
    private $nom;
    private $note;
    public function __construct ($nom, $note){
        $this->nom = $nom;
        $this->note = $note;
    }
    public function getNOM(){
        return $this->nom;
    }
    public function getNote(){
        return $this->note;
    }
    public function setNOM($nom){
         $this->nom = $nom;
    }
    public function setNote($note){
         $this->note = $note;
    }
}
class Classe{
    private $etudiants= [];
    public function ajouter($etudiant){
        $this->etudiants[]= $etudiant;
    }
    public function afficher(){
        foreach($this->etudiants as $etudiant){
            echo "Nom: {$etudiant->getNOM()} , Note: {$etudiant->getNote()} <br>";
        }
    }
    public function rechercher($nom){
        $gis = false;
        foreach($this->etudiants as $etudiant){
            if ($nom == $etudiant->getNom()){
                echo "Cet etudiant de nom $nom existe";
                $gis=true;
            }
        }
        if (!$gis){ echo "L etudiant que vous chercher ne se trouve pas dans notre ecole";}
    }
    public function meilleur(){
       if (empty($this->etudiants)){
        return 0;}
else{
    $meilleur = $this->etudiants[0];
        foreach($this->etudiants as $etudiant){ 
    if ($etudiant->getNote() > $meilleur->getNote()){
        $meilleur = $etudiant;
    }
    } echo "Le meilleur étudiant est " . $meilleur->getNom() . " avec " . $meilleur->getNote();; 
}
}

}


$classe = new Classe();
$classe->ajouter(new Etudiant("Awa", 15));
$classe->ajouter(new Etudiant("Moussa", 12));
$classe->ajouter(new Etudiant("Fatou", 18));
 $classe->meilleur();
