<?php

class Vertebrate
{
    public function __construct()
    {
        $this->presentatiVertebrate();
    }

    protected function presentatiVertebrate()
    {
        echo "Sono un animale vertebrato\n";
    }
}

class WarmBlooded extends Vertebrate
{
    public function __construct()
    {
        parent::__construct();
        $this->presentatiWarmBlooded();
    }

    protected function presentatiWarmBlooded()
    {
        echo "Sono un animale a sangue caldo\n";
    }
}

class ColdBlooded extends Vertebrate
{
    public function __construct()
    {
        parent::__construct();
        $this->presentatiColdBlooded();
    }

    protected function presentatiColdBlooded()
    {
        echo "Sono un animale a sangue freddo\n";
    }
}

class Mammal extends WarmBlooded
{
    public function __construct()
    {
        parent::__construct();
        $this->presentatiMammal();
    }

    protected function presentatiMammal()
    {
        echo "Sono un mammifero\n";
    }
}

class Bird extends WarmBlooded
{
    public function __construct()
    {
        parent::__construct();
        $this->presentatiBird();
    }

    protected function presentatiBird()
    {
        echo "Sono un uccello\n";
    }
}

class Fish extends ColdBlooded
{
    public function __construct()
    {
        parent::__construct();
        $this->presentatiFish();
    }

    protected function presentatiFish()
    {
        echo "Sono un pesce\n";
    }
}

class Reptile extends ColdBlooded
{
    public function __construct()
    {
        parent::__construct();
        $this->presentatiReptile();
    }

    protected function presentatiReptile()
    {
        echo "Sono un rettile\n";
    }
}

class Amphibian extends ColdBlooded
{
    public function __construct()
    {
        parent::__construct();
        $this->presentatiAmphibian();
    }

    protected function presentatiAmphibian()
    {
        echo "Sono un anfibio\n";
    }
}

$leone = new Mammal();
echo "\n";
$uccello = new Bird();
echo "\n";
$pesce = new Fish();
echo "\n";
$rettile = new Reptile();
echo "\n";
$anfibio = new Amphibian();
