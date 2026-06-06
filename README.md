classDiagram
    direction BT
    class Database {
        -string host
        -string username
        -string password
        -string db_name
        #PDO conn
        +__construct()
        +getConnection()
    }

    class Kendaraan {
        <<abstract>>
        #int id_kendaraan
        #string brand
        #string model
        #int tahun
        #double hargaDasar
        +__construct()
        +getBrand()
        +getModel()
        +getTahun()
        +getHargaDasar()
        +hitungPajakTahunan()*
        +tampilkanSpesifikasi()*
    }

    class MobilKonvensional {
        -int kapasitasMesin
        -string jenisBahanBakar
        +__construct()
        +hitungPajakTahunan()
        +tampilkanSpesifikasi()
    }

    class MobilListrik {
        -int kapasitasBaterai
        -int jarakTempuh
        +__construct()
        +hitungPajakTahunan()
        +tampilkanSpesifikasi()
    }

    class MotorBesar {
        -string tipeRantai
        -string modeBerkendara
        +__construct()
        +hitungPajakTahunan()
        +tampilkanSpesifikasi()
    }

    class ManajemenShowroom {
        -Database db
        -array koleksiKendaraan
        +__construct()
        +loadDataInventaris() array
    }

    MobilKonvensional --> Kendaraan : Inheritance
    MobilListrik --> Kendaraan : Inheritance
    MotorBesar --> Kendaraan : Inheritance
    ManajemenShowroom --> Database : Uses
    ManajemenShowroom --> Kendaraan : Polymorphic Collection   git push origin main
