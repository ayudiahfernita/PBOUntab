<?php

require_once 'Orang.php';

class Mahasiswa extends Orang
{
    protected $nim;
    protected $jurusan;
    protected $nilaiTugas;
    protected $nilaiUTS;
    protected $nilaiUAS;

    public function __construct(
        $nama,
        $umur,
        $alamat,
        $nim,
        $jurusan,
        $nilaiTugas,
        $nilaiUTS,
        $nilaiUAS
    ) {
        parent::__construct($nama, $umur, $alamat);

        $this->nim = $nim;
        $this->jurusan = $jurusan;
        $this->nilaiTugas = $nilaiTugas;
        $this->nilaiUTS = $nilaiUTS;
        $this->nilaiUAS = $nilaiUAS;
    }

    public function hitungNilaiAkhir()
    {
        return (
            ($this->nilaiTugas * 0.3) +
            ($this->nilaiUTS * 0.3) +
            ($this->nilaiUAS * 0.4)
        );
    }

    public function getGrade()
    {
        $nilai = $this->hitungNilaiAkhir();

        if ($nilai >= 85) {
            return 'A';
        } elseif ($nilai >= 75) {
            return 'B';
        } elseif ($nilai >= 65) {
            return 'C';
        } elseif ($nilai >= 50) {
            return 'D';
        }

        return 'E';
    }

    public function getStatus()
    {
        return $this->hitungNilaiAkhir() >= 75
            ? 'LULUS'
            : 'TIDAK LULUS';
    }

    public function infoMahasiswa()
    {
        return "
            NIM : {$this->nim} <br>
            Jurusan : {$this->jurusan} <br>
            Nilai Akhir : " . number_format($this->hitungNilaiAkhir(), 2) . " <br>
            Grade : {$this->getGrade()} <br>
            Status : {$this->getStatus()} <br>
        ";
    }
}
