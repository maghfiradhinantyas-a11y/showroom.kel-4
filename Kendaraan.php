<?php
abstract class Kendaraan {
    // Encapsulation menggunakan protected agar properti bisa diakses oleh subclass-nya
    protected $id_kendaraan;
    protected $brand;
    protected $model;
    protected $tahun;
    protected $hargaDasar;

    public function __construct($id_kendaraan, $brand, $model, $tahun, $hargaDasar) {
        $this->id_kendaraan = $id_kendaraan;
        $this->brand = $brand;
        $this->model = $model;
        $this->tahun = $tahun;
        $this->hargaDasar = $hargaDasar;
    }

    // Getter untuk kebutuhan penampilan data di Web View
    public function getBrand() { return $this->brand; }
    public function getModel() { return $this->model; }
    public function getTahun() { return $this->tahun; }
    public function getHargaDasar() { return $this->hargaDasar; }

    // Abstract methods yang WAJIB di-override oleh kelas anak
    abstract public function hitungPajakTahunan();
    abstract public function tampilkanSpesifikasi();
}
?>