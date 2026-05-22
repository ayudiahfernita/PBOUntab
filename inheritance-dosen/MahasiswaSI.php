<?php

require_once 'Mahasiswa.php';

class MahasiswaSI extends Mahasiswa
{
    private $tools;

    public function __construct(
        $nama,
        $umur,
        $alamat,
        $nim,
        $nilaiTugas,
        $nilaiUTS,
        $nilaiUAS,
        $tools
    ) {
        parent::__construct(
            $nama,
            $umur,
            $alamat,
            $nim,
            'Sistem Informasi',
            $nilaiTugas,
            $nilaiUTS,
            $nilaiUAS
        );

        $this->tools = $tools;
    }

    public function skill()
    {
        return "Tools Analisa : {$this->tools}";
    }
}
