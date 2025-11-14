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

class Classe {
    private $etudiants= [];
    public function ajouter_etudiant($etudiant){
      
 $this->etudiants[] = $etudiant;
    }
    public function afficher(){
        foreach($this->etudiants as $etudiant ){
            echo "NOM : {$etudiant->getNOM()} - NOTE : {$etudiant->getNote()}<br>";
        }
    }
    public function moyenne(){ 
        $somme = count($this->etudiants);
        $bn = 0;
        foreach ($this->etudiants as $etudiant){
            $bn += $etudiant->getNote();
        }
       return $moyenne = $bn/$somme ;
    }
}
$mg = new Etudiant('magi', 10);
$rc = new Etudiant('raki', 12);
$classe = new Classe();
$classe->ajouter_etudiant($mg);
$classe->ajouter_etudiant($rc);
$classe->afficher();
echo $classe->moyenne();