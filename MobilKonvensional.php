<?php
require_once 'Kendaraan.php';

class MobilKonvensional extends Kendaraan {
    private $kapasitasMesin;
    private $jenisBahanBakar;

    public function __construct($id_kendaraan, $brand, $model, $tahun, $hargaDasar, $kapasitasMesin, $jenisBahanBakar) {
        parent::__construct($id_kendaraan, $brand, $model, $tahun, $hargaDasar);
        $this->kapasitasMesin = $kapasitasMesin;
        $this->jenisBahanBakar = $jenisBahanBakar;
    }

    // Overriding hitung pajak: (2% * hargaDasar) + (cc * 500)
    public function hitungPajakTahunan() {
        return (0.02 * $this->hargaDasar) + ($this->kapasitasMesin * 500);
    }

    public function tampilkanSpesifikasi() {
        return "Mesin: " . $this->kapasitasMesin . " cc, Bahan Bakar: " . $this->jenisBahanBakar;
    }
}
?>