```markdown
# 🚗 Sistem Manajemen Inventaris & Fiskal Showroom Kendaraan

Proyek ini adalah implementasi nyata pilar-pilar OOP (*Abstraction, Inheritance, Encapsulation, Polymorphism*) menggunakan bahasa PHP murni yang terintegrasi dengan basis data MySQL.

## 📊 Class Diagram UML (Mermaid)

```mermaid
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
    ManajemenShowroom --> Kendaraan : Polymorphic Collection
```
```

---

### 🚀 Langkah 3: Commit & Push File `README.md` ke GitHub
Setelah file `README.md` diisi dan disimpan di komputer lokalmu, saatnya mengirim berkas tersebut ke GitHub menggunakan perintah Git di terminal/CMD:

1. Buka terminal di folder proyekmu.
2. Tambahkan file tersebut ke antrean Git:
   ```bash
   git add README.md
   ```
3. [cite_start]Lakukan commit khusus untuk dokumentasi[cite: 45]:
   ```bash
   git commit -m "docs(Job 5-6): Menambahkan README.md dengan class diagram Mermaid"
   ```
4. Kirim (*push*) ke repositori online kamu:
   ```bash
   git push origin main
