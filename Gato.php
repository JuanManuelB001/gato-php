<?php

class Gato{

    // DECLARACION DE VARIABLES
    private $nombre;
    private $genero;
    private $color;
    private $raza;
    private $encargado;

    // CONSTRUCTOR
    public function __construct(){
        $this->nombre = 'patitas';
        $this->genero = 'masculino';
        $this->color = 'blanco con negro';
        $this->raza = 'criollo';
        $this->encargado = true;
    }

 

    public function tomarLeche(){
        echo $this->getNombre() ." Esta tomando leche";
    }

    public function pasear(){
        echo $this->nombre ." Esta en el parque";
    }
    
   public function setNombre($nombre){
        $this->nombre = $nombre;
    }

    public function getNombre(){
        return $this->nombre;
    }

    //METODO DESTRUCCION
    public function __destruct(){
        echo "Destuyendo Objeto Gato...";
    }


}

?>