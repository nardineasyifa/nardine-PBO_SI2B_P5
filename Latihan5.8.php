<?php
// Class Pegawai
class Pegawai {
    public $npp;
    public $nama;

    public function __construct($npp, $nama) {
        $this->npp = $npp;
        $this->nama = $nama;
    }

    public function gaji() {
        return "Gaji pokok untuk pegawai {$this->nama}";
    }

    public function tunjangan() {
        return "Tunjangan untuk pegawai {$this->nama}";
    }

    public function bekerja() {
        return "{$this->nama} sedang bekerja sebagai pegawai.";
    }
}

// Class KepalaDepartemen (Overriding method bekerja)
class KepalaDepartemen extends Pegawai {
    public $departemen;

    public function __construct($npp, $nama, $departemen) {
        parent::__construct($npp, $nama);
        $this->departemen = $departemen;
    }

    // Override method bekerja
    public function bekerja() {
        return "{$this->nama} sedang memimpin departemen {$this->departemen}.";
    }
}

// Tes overriding
$pegawai1 = new Pegawai("001", "Andi");
echo $pegawai1->bekerja() . "<br>";

$kepala = new KepalaDepartemen("002", "Budi", "IT");
echo $kepala->bekerja() . "<br>";
?>
