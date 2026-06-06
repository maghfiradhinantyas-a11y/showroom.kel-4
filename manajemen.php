<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/MobilKonvensional.php';
require_once __DIR__ . '/../models/MobilListrik.php';
require_once __DIR__ . '/../models/MotorBesar.php';

class ManajemenShowroom {
    private $db;
    private $koleksiKendaraan = []; // Menggantikan ArrayList (Polymorphic Collection)

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Membaca data dari DB dan memasukkannya ke dalam Koleksi Objek Polimorfik
    public function loadDataInventaris() {
        $query = "SELECT * FROM kendaraan";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if ($row['jenis_kendaraan'] == 'konvensional') {
                $this->koleksiKendaraan[] = new MobilKonvensional(
                    $row['id_kendaraan'], $row['brand'], $row['model'], $row['tahun'], $row['harga_dasar'],
                    $row['kapasitas_mesin'], $row['jenis_bahan_bakar']
                );
            } elseif ($row['jenis_kendaraan'] == 'listrik') {
                $this->koleksiKendaraan[] = new MobilListrik(
                    $row['id_kendaraan'], $row['brand'], $row['model'], $row['tahun'], $row['harga_dasar'],
                    $row['kapasitas_baterai'], $row['jarak_tempuh']
                );
            } elseif ($row['jenis_kendaraan'] == 'motor_besar') {
                $this->koleksiKendaraan[] = new MotorBesar(
                    $row['id_kendaraan'], $row['brand'], $row['model'], $row['tahun'], $row['harga_dasar'],
                    $row['tipe_rantai'], $row['mode_berkendara']
                );
            }
        }
        return $this->koleksiKendaraan;
    }
}
?>