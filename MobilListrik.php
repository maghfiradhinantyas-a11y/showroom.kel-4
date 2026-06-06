<?php
require_once 'Kendaraan.php';

class MobilListrik extends Kendaraan {
    private $kapasitasBaterai;
    private $jarakTempuh;

    public function __construct($id_kendaraan, $brand, $model, $tahun, $hargaDasar, $kapasitasBaterai, $jarakTempuh) {
        parent::__construct($id_kendaraan, $brand, $model, $tahun, $hargaDasar);
        $this->kapasitasBaterai = $kapasitasBaterai;
        $this->jarakTempuh = $jarakTempuh;
    }

    // Overriding hitung pajak: 0.5% * hargaDasar
    public function hitungPajakTahunan() {
        return 0.005 * $this->hargaDasar;
    }

    public function tampilkanSpesifikasi() {
        return "Baterai: " . $this->kapasitasBaterai . " kWh, Jarak Tempuh: " . $this->jarakTempuh . " km";
    }
}
?>