<?php
class Warung {
    Private $barang;

    Public Function __construct($barang) {
        $this->barang = $barang;
    }

    public function menampilkanBarang () {
        foreach ($this->barang as $namaBarang => $harga) {
            echo "-'$namaBarang dengan harga Rp $harga\n";
        }
    }
}

$barang = [
    "Kecap" => 3000,
    "Tepung Terigu" => 4000
];

$barang1 = new Warung ($barang);
$barang1->menampilkanBarang();
?>