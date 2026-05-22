<?php

class Orang
{
    protected $nama;
    protected $umur;
    protected $alamat;

    public function __construct($nama, $umur, $alamat)
    {
        $this->nama = $nama;
        $this->umur = $umur;
        $this->alamat = $alamat;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function infoOrang()
    {
        return "Nama : {$this->nama} <br>
                Umur : {$this->umur} tahun <br>
                Alamat : {$this->alamat} <br>";
    }
}
