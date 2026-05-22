<?php

require_once "Hewan.php";

class Mamalia extends Hewan
{
    public function melahirkan()
    {
        echo $this->nama . " berkembang biak dengan melahirkan <br>";
    }
}