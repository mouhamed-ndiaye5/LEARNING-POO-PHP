<?php
error_reporting (E_ALL);
ini_set('display_errors',1);
class Vehicule{
private $marque;
public function __construct ($marque){
    $this->marque = $marque;
   
}
 public function getMarque(){
        return $this->marque;
    }
    protected function rouler(){
        echo 'Le vehicule roule';
    }
}
class Voiture extends Vehicule{
private $portes;
public function __construct($marque,$portes ){
    parent::__construct($marque);
    $this->portes = $portes;
}
public function getPortes(){
    echo $this->portes;
}
public function rouler(){
    echo "La voiture est entrain de rouler sur la route <br>";
}
}
class Moto extends Voiture{
    
public function rouler(){
    echo 'La moto roule sur deux roues <br>';
}
}
$vs1 = new Voiture("Mercedes", 8);
$m1 = new Moto ("kross", 0);

 $vs1->getMarque();   // Toyota
echo $vs1->getPortes();   // 4
$vs1->rouler();           // La voiture roule sur la route...

echo $m1->getMarque();   // Yamaha
$m1->rouler();