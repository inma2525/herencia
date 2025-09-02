<?php
    require("Persona.php");

    class Empleado extends Persona{
        private $cargo;
        private $salario;

        public function __construct($dni,$nombre,$apellidos,$edad,$telefono="",$email="",$cargo="",$salario=1200){
            parent::__construct($dni,$nombre,$apellidos,$edad,$telefono,$email);
            $this->cargo=$cargo;
            $this->salario=$salario;
        }


    }

?>

     