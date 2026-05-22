<?php

require_once 'Mahasiswa.php';

class MahasiswaTI extends Mahasiswa
{
    private $bahasaPemrograman;

    public function __construct(
        $nama,
        $umur,
        $alamat,
        $nim,
        $nilaiTugas,
        $nilaiUTS,
        $nilaiUAS,
        $bahasaPemrograman
    ) {
        parent::__construct(
            $nama,
            $umur,
            $alamat,
            $nim,
            'Teknik Informatika',
            $nilaiTugas,
            $nilaiUTS,
            $nilaiUAS
        );

        $this->bahasaPemrograman = $bahasaPemrograman;
    }

    public function skill()
    {
        return "Skill Coding : {$this->bahasaPemrograman}";
    }
}
