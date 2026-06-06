<?php
require_once 'Kendaraan.php';

class MotorBesar extends Kendaraan {
    private $tipeRantai;
    private $modeBerkendara;

    public function __construct($id_kendaraan, $brand, $model, $tahun, $hargaDasar, $tipeRantai, $modeBerkendara) {
        parent::__construct($id_kendaraan, $brand, $model, $tahun, $hargaDasar);
        $this->tipeRantai = $tipeRantai;
        $this->modeBerkendara = $modeBerkendara;
    }

    // Overriding hitung pajak: 1.5% * hargaDasar
    public function hitungPajakTahunan() {
        return 0.015 * $this->hargaDasar;
    }

    public function tampilkanSpesifikasi() {
        return "Rantai: " . $this->tipeRantai . " Drive, Mode: " . $this->modeBerkendara;
    }
}
?>