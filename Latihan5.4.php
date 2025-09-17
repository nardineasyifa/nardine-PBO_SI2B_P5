<?php
// Class induk
class Kendaraan {
    public $merek;
    public $harga;

    public function __construct($merek, $harga) {
        $this->merek = $merek;
        $this->harga = $harga;
    }
}

// Class turunan
class Pesawat extends Kendaraan {
    private $tinggiMaks;
    private $kecepatanMaks;

    // Setter
    public function setTinggiMaks($tinggi) {
        $this->tinggiMaks = $tinggi;
    }

    public function setKecepatanMaks($kecepatan) {
        $this->kecepatanMaks = $kecepatan;
    }

    // Getter
    public function bacaTinggiMaks() {
        return $this->tinggiMaks;
    }

    public function bacaKecepatanMaks() {
        return $this->kecepatanMaks;
    }

    // Hitung biaya operasional
    public function biayaOperasional() {
        $tinggi = $this->tinggiMaks;
        $kecepatan = $this->kecepatanMaks;
        $harga = $this->harga;

        if ($tinggi > 5000 && $kecepatan > 800) {
            return 0.3 * $harga;
        } elseif ($tinggi >= 3000 && $tinggi <= 5000 && $kecepatan >= 500 && $kecepatan <= 800) {
            return 0.2 * $harga;
        } elseif ($tinggi < 3000 && $kecepatan < 500) {
            return 0.1 * $harga;
        } else {
            return 0.05 * $harga;
        }
    }

    // Cetak info
    public function infoPesawat() {
        echo "Biaya operasional pesawat <b>{$this->merek}</b> dengan harga Rp " . 
             number_format($this->harga, 0, ',', '.') .
             " yang memiliki tinggi maksimum {$this->tinggiMaks} feet dan kecepatan maksimum {$this->kecepatanMaks} km/jam adalah Rp " . 
             number_format($this->biayaOperasional(), 0, ',', '.') . "<br/><br/>";
    }
}

// ---------------- Main Program ---------------- //
$pesawat1 = new Pesawat("Boeing 737", 2000000);
$pesawat1->setTinggiMaks(7500);
$pesawat1->setKecepatanMaks(650);

$pesawat2 = new Pesawat("Boeing 747", 3500000);
$pesawat2->setTinggiMaks(5800);
$pesawat2->setKecepatanMaks(750);

$pesawat3 = new Pesawat("Cassa", 750000);
$pesawat3->setTinggiMaks(3500);
$pesawat3->setKecepatanMaks(500);

// Output
$pesawat1->infoPesawat();
$pesawat2->infoPesawat();
$pesawat3->infoPesawat();
?>
