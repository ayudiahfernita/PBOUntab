<?php

require_once 'Orang.php';

class Dosen extends Orang
{
    protected $nidn;
    protected $matkul;

    public function __construct(
        $nama,
        $umur,
        $alamat,
        $nidn,
        $matkul
    ) {
        parent::__construct($nama, $umur, $alamat);

        $this->nidn = $nidn;
        $this->matkul = $matkul;
    }

    public function infoDosen()
    {
        return "
            NIDN : {$this->nidn} <br>
            Mata Kuliah : {$this->matkul} <br>
        ";
    }
}
