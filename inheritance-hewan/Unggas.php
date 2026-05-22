<?php
require_once "Hewan.php";
class Unggas extends Hewan
{
    public function bertelur()
    {
        echo $this->nama . " berkembang biak dengan bertelur <br>";
    }
}