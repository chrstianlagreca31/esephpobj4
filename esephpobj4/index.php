<?php

class Car {
    private $num_telaio;

    
    protected function setNumTelaio($num_telaio) {
        $this->num_telaio = $num_telaio;
    }

    
    protected function getNumTelaio() {
        return $this->num_telaio;
    }
}

class Fiat extends Car {
    protected $license;
    protected $name;

  
    public function __construct($name, $license, $num_telaio) {
        $this->name = $name;
        $this->license = $license;
        $this->setNumTelaio($num_telaio);

        $this->stampaInfo();
    }

    
    protected function stampaInfo() {
        echo "La mia macchina è $this->name, con targa $this->license e numero di telaio " . $this->getNumTelaio() . ".\n";
    }
}


$auto = new Fiat("Opel", "ND 123 OJ", 1234);