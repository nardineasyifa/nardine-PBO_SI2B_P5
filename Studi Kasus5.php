<?php
class Employee {
    public $nama;
    public $gaji_pokok;
    public $lama_kerja;

    public function __construct($nama, $gaji_pokok, $lama_kerja) {
        $this->nama = $nama;
        $this->gaji_pokok = $gaji_pokok;
        $this->lama_kerja = $lama_kerja;
    }

    public function hitungGaji() {
        return $this->gaji_pokok;
    }

    public function informasi() {
        echo "Nama: $this->nama, gaji pokok: Rp $this->gaji_pokok, lama kerja: $this->lama_kerja<br>";
    }
}

class Programmer extends Employee {
    public function hitungGaji() {
        $gaji = $this->gaji_pokok;
        if ($this->lama_kerja < 1) {
            $bonus = 0;
        } elseif ($this->lama_kerja >= 1 && $this->lama_kerja <= 10) {
            $bonus = 0.01 * $this->lama_kerja * $this->gaji_pokok;
        } else {
            $bonus = 0.02 * $this->lama_kerja * $this->gaji_pokok;
        }
        return $gaji + $bonus;
    }

    public function informasi() {
        echo "Nama: $this->nama, gaji pokok: Rp $this->gaji_pokok, lama kerja: $this->lama_kerja<br>";
    }
}

class Direktur extends Employee {
    public function hitungGaji() {
        $gaji = $this->gaji_pokok;
        $bonus = 0.5 * $this->lama_kerja * $this->gaji_pokok;
        $tunjangan = 0.1 * $this->lama_kerja * $this->gaji_pokok;
        return $gaji + $bonus + $tunjangan;
    }

    public function informasi() {
        echo "Nama: $this->nama, gaji pokok: Rp $this->gaji_pokok, lama kerja: $this->lama_kerja<br>";
    }
}

class PegawaiMingguan extends Employee {
    public $harga_barang;
    public $stok;
    public $terjual;

    public function __construct($nama, $gaji_pokok, $lama_kerja, $harga_barang, $stok, $terjual) {
        parent::__construct($nama, $gaji_pokok, $lama_kerja);
        $this->harga_barang = $harga_barang;
        $this->stok = $stok;
        $this->terjual = $terjual;
    }

    public function hitungGaji() {
        $gaji = $this->gaji_pokok;
        $persentase = ($this->terjual / $this->stok) * 100;

        if ($persentase > 70) {
            $bonus = 0.1 * $this->harga_barang * $this->terjual;
        } else {
            $bonus = 0.03 * $this->harga_barang * $this->terjual;
        }
        return $gaji + $bonus;
    }

    public function informasi() {
        echo "Nama: $this->nama, gaji pokok: Rp $this->gaji_pokok, lama kerja: $this->lama_kerja, 
        harga barang: Rp $this->harga_barang, stok: $this->stok, terjual: $this->terjual<br>";
    }
}

$programmer1 = new Programmer("Arman", 5000000, 5);
$programmer1->informasi();
echo "Gaji Programmer: " . $programmer1->hitungGaji() . "<br/><br/>";

$direktur1 = new Direktur("Nardine", 10000000, 8);
$direktur1->informasi();
echo "Gaji Direktur: " . $direktur1->hitungGaji() . "<br/><br/>";

$pegawaimingguan1 = new PegawaiMingguan("Cika", 2000000, 2, 50000, 100, 80);
$pegawaimingguan1->informasi();
echo "Gaji Pegawai Mingguan: " . $pegawaimingguan1->hitungGaji() . "<br/><br/>";
?>
