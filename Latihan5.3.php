<?php
// Class induk
abstract class BangunDatar {
    abstract public function luas();
    abstract public function keliling();
}

// Class Persegi
class Persegi extends BangunDatar {
    public $sisi;

    public function __construct($sisi) {
        $this->sisi = $sisi;
    }

    public function luas() {
        return $this->sisi * $this->sisi;
    }

    public function keliling() {
        return 4 * $this->sisi;
    }
}

// Class Lingkaran
class Lingkaran extends BangunDatar {
    public $r;

    public function __construct($r) {
        $this->r = $r;
    }

    public function luas() {
        return 3.14 * $this->r * $this->r;
    }

    public function keliling() {
        return 2 * 3.14 * $this->r;
    }
}

// Class Persegi Panjang
class PersegiPanjang extends BangunDatar {
    public $panjang, $lebar;

    public function __construct($panjang, $lebar) {
        $this->panjang = $panjang;
        $this->lebar = $lebar;
    }

    public function luas() {
        return $this->panjang * $this->lebar;
    }

    public function keliling() {
        return 2 * ($this->panjang + $this->lebar);
    }
}

// Class Segitiga
class Segitiga extends BangunDatar {
    public $alas, $tinggi;

    public function __construct($alas, $tinggi) {
        $this->alas = $alas;
        $this->tinggi = $tinggi;
    }

    public function luas() {
        return 0.5 * $this->alas * $this->tinggi;
    }

    // anggap segitiga sama kaki
    public function keliling() {
        $sisiMiring = sqrt(pow($this->alas/2, 2) + pow($this->tinggi, 2));
        return $this->alas + (2 * $sisiMiring);
    }
}

// Main Program
echo "<b>Persegi</b><br/>";
$persegi = new Persegi(5);
echo "Luas: " . $persegi->luas() . "<br/>";
echo "Keliling: " . $persegi->keliling() . "<br/><br/>";

echo "<b>Lingkaran</b><br/>";
$lingkaran = new Lingkaran(7);
echo "Luas: " . $lingkaran->luas() . "<br/>";
echo "Keliling: " . $lingkaran->keliling() . "<br/><br/>";

echo "<b>Persegi Panjang</b><br/>";
$pp = new PersegiPanjang(10, 4);
echo "Luas: " . $pp->luas() . "<br/>";
echo "Keliling: " . $pp->keliling() . "<br/><br/>";

echo "<b>Segitiga</b><br/>";
$segitiga = new Segitiga(6, 8);
echo "Luas: " . $segitiga->luas() . "<br/>";
echo "Keliling: " . $segitiga->keliling() . "<br/>";
?>
