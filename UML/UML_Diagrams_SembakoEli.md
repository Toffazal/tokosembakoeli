# UML & DFD Diagrams (Mermaid.js) untuk Aplikasi Toko Sembako Eli

Dokumen ini berisi kode/sintaks Mermaid.js untuk membuat diagram UML dan DFD untuk aplikasi skripsi Anda yang berjudul:
**"Penerapan Random Forest dan XGboost untuk prediksi penjualan dan manajemen persediaan pada toko sembako Eli"**

Anda dapat menyalin kode di bawah masing-masing judul diagram dan menempelkannya langsung di editor **[mermaid.live](https://mermaid.live)**.

---

## 1. Use Case Diagram

Diagram ini menggambarkan aktor yang berinteraksi dengan sistem dan fungsi-fungsi utama (Use Cases) yang ada dalam sistem, termasuk integrasi ke Python ML Engine.

```mermaid
graph LR
    %% Aktor Utama (Kiri)
    Admin((fa:fa-user Admin / Kasir))

    %% Batasan Sistem & Pengelompokan Use Case
    subgraph Sistem["Sistem Informasi Toko Sembako Eli"]
        subgraph Modul_Operasional["1. Operasional & Master Data"]
            UC_Login(Login & Profil)
            UC_Kategori(Kelola Kategori)
            UC_Produk(Kelola Produk & Stok)
            UC_Transaksi(Pencatatan Transaksi)
            UC_Import(Import Excel Transaksi)
            UC_Cetak(Cetak Struk)
        end

        subgraph Modul_AI["2. Machine Learning & Laporan"]
            UC_Train(Pelatihan Model RF & XGBoost)
            UC_Predict(Generate Prediksi 7 Hari)
            UC_Dashboard(Lihat Rekomendasi Restok)
            UC_Laporan(Lihat Laporan & MAE)
            UC_Export(Export Data & Laporan)
        end
    end

    %% Aktor Sistem & Service Eksternal (Kanan)
    Scheduler((fa:fa-clock Laravel Scheduler))
    MLEngine((fa:fa-robot Python ML Engine))

    %% Relasi Aktor Admin
    Admin --> UC_Login
    Admin --> UC_Kategori
    Admin --> UC_Produk
    Admin --> UC_Transaksi
    Admin --> UC_Import
    Admin --> UC_Cetak
    Admin --> UC_Train
    Admin --> UC_Dashboard
    Admin --> UC_Laporan
    Admin --> UC_Export

    %% Relasi Scheduler & Python ML Engine
    Scheduler --> UC_Train
    UC_Train <--> MLEngine
    MLEngine --> UC_Predict
    UC_Predict -.-> UC_Dashboard
    UC_Predict -.-> UC_Laporan
```

---

## 2. Activity Diagram

Di bawah ini adalah dua Activity Diagram yang mewakili dua alur kerja terpenting dalam aplikasi.

### A. Alur Transaksi Penjualan & Pemotongan Stok

Menggambarkan alur kasir menginput transaksi penjualan hingga stok terpotong secara otomatis.

```mermaid
stateDiagram-v2
    state "Admin / Kasir" as User {
        [*] --> InputTransaksi
        InputTransaksi: 1. Input Data Transaksi (atau Import Excel)

        TampilkanError: 2. Terima Peringatan Stok Tidak Cukup

        CetakStruk: 3. Cetak Struk (Opsional)
    }

    state "Sistem" as Sistem {
        CekStok: 1. Cek Ketersediaan Stok Produk
        SimpanDB: 2. Simpan Transaksi & TransaksiDetail ke Database
        KurangiStok: 3. Kurangi Stok Produk Otomatis
        SelesaiTransaksi: 4. Transaksi Berhasil Disimpan
    }

    %% Transisi / Alur
    InputTransaksi --> CekStok

    state ValidasiStok <<choice>>
    CekStok --> ValidasiStok

    ValidasiStok --> TampilkanError: Stok < Jumlah Beli
    TampilkanError --> InputTransaksi

    ValidasiStok --> SimpanDB: Stok >= Jumlah Beli
    SimpanDB --> KurangiStok
    KurangiStok --> SelesaiTransaksi
    SelesaiTransaksi --> CetakStruk
    CetakStruk --> [*]
```

### B. Alur Pelatihan Model (Training) & Prediksi Penjualan AI

Menggambarkan alur pelatihan model Machine Learning (Random Forest & XGBoost) yang dipicu secara otomatis (Scheduler/Cron Job) atau manual oleh Admin, dilanjutkan dengan batch inferensi prediksi penjualan 7 hari ke depan.

```mermaid
stateDiagram-v2
    direction LR

    state "1. Fase Pelatihan Model (Training)" as PhaseTraining {
        direction TB
        [*] --> PemicuTraining: Jadwal Cron / Manual Admin
        PemicuTraining --> KirimRequestJob: Laravel dispatch TrainModelJob (POST /api/train)
        KirimRequestJob --> TarikDataFeature: Python ML ambil data transaksi & Feature Engineering
        TarikDataFeature --> LatihModel: Training model Random Forest & XGBoost
        LatihModel --> EvaluasiModel: Hitung skor MAE & tentukan model terbaik
        EvaluasiModel --> SimpanModelRiwayat: Simpan file model (.pkl) & log riwayat training
        SimpanModelRiwayat --> [*]
    }

    state "2. Fase Prediksi Penjualan (Inference)" as PhaseInference {
        direction TB
        [*] --> TriggerBatchPrediksi: Laravel dispatch GeneratePredictionJob (7 Hari)
        TriggerBatchPrediksi --> KirimBatchPredict: Request POST /api/predict/batch
        KirimBatchPredict --> HitungEstimasi: Engine hitung prediksi per produk (t+1 s/d t+7)
        HitungEstimasi --> SimpanTabelPrediksi: Simpan hasil ke tabel 'prediksi_penjualan'
        SimpanTabelPrediksi --> UpdateTampilan: Perbarui grafik dashboard & rekomendasi restok
        UpdateTampilan --> [*]
    }

    [*] --> PhaseTraining
    PhaseTraining --> PhaseInference: Training Berhasil
    PhaseInference --> [*]
```

---

## 3. Sequence Diagram

Sequence diagram ini menggambarkan interaksi antar objek dalam sistem dari waktu ke waktu.

### A. Sequence Diagram: Pencatatan Transaksi Penjualan

```mermaid
%%{init: {'theme': 'default', 'themeVariables': { 'fontSize': '15px', 'actorFontSize': '15px', 'messageFontSize': '14px', 'noteFontSize': '14px' }}}%%
sequenceDiagram
    autonumber
    actor Admin as Admin / Kasir
    participant View as Form Transaksi
    participant Ctrl as TransaksiController
    participant DB as Model & Database

    Admin->>View: Input Produk & Jumlah, Klik Simpan
    View->>Ctrl: POST /admin/transaksi
    activate Ctrl

    Ctrl->>DB: Cek Ketersediaan Stok (produk_id)
    activate DB
    DB-->>Ctrl: Data Stok & Harga Produk
    deactivate DB

    alt Stok Kurang (< Qty Beli)
        Ctrl-->>View: Error: "Stok tidak mencukupi"
        View-->>Admin: Tampilkan Notifikasi Gagal
    else Stok Cukup (>= Qty Beli)
        Ctrl->>DB: Simpan Header Transaksi & Detail
        Ctrl->>DB: Kurangi Stok Produk (stok - qty)
        activate DB
        DB-->>Ctrl: Transaksi Berhasil Disimpan
        deactivate DB

        Ctrl-->>View: Redirect dengan Pesan Sukses
        deactivate Ctrl
        View-->>Admin: Tampilkan Pesan Sukses & Opsi Cetak Struk
    end
```

### B. Sequence Diagram: Pelatihan Model & Prediksi AI (Otomatis via Laravel Scheduler)

```mermaid
%%{init: {'theme': 'default', 'themeVariables': { 'fontSize': '15px', 'actorFontSize': '15px', 'messageFontSize': '14px', 'noteFontSize': '14px' }}}%%
sequenceDiagram
    autonumber
    participant Cron as Laravel Scheduler
    participant JobTrain as TrainModelJob
    participant PyAPI as Python ML Engine
    participant DB as Database (MySQL)
    participant JobPred as GeneratePredictionJob

    Cron->>JobTrain: Trigger otomatis setiap jam 00:00 (Tengah Malam)
    activate JobTrain
    JobTrain->>DB: Ambil API URL dari tabel Website (Settings)
    DB-->>JobTrain: API URL (contoh: http://127.0.0.1:5000)

    JobTrain->>PyAPI: POST /api/train
    activate PyAPI
    Note over PyAPI: Python membaca data historis dari database MySQL untuk training
    PyAPI->>DB: SELECT * FROM transaksi & transaksi_detail
    DB-->>PyAPI: Data riwayat penjualan
    Note over PyAPI: Melakukan preprocessing, training Random Forest & XGBoost, dan hitung MAE
    PyAPI-->>JobTrain: HTTP 200 {status: success, mae_rf: ..., mae_xgb: ...}
    deactivate PyAPI

    JobTrain->>JobPred: Dispatch GeneratePredictionJob
    deactivate JobTrain
    activate JobPred

    loop Setiap Produk & Hari ke 1-7
        JobPred->>PyAPI: POST /api/predict {produk_id, tanggal, features...}
        activate PyAPI
        Note over PyAPI: Memprediksi penjualan menggunakan model RF & XGBoost
        PyAPI-->>JobPred: Response {prediksi_rf: ..., prediksi_xgb: ...}
        deactivate PyAPI
        JobPred->>DB: INSERT/UPDATE ke tabel 'prediksi_penjualan'
    end

    JobPred->>DB: Selesai. Update status & hasil prediksi terbaru
    deactivate JobPred
```

---

## 4. Class Diagram

Class diagram ini memetakan kelas-kelas Model Eloquent di Laravel beserta relasi database (ORM) yang digunakan pada aplikasi Toko Sembako Eli.

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string role
        +string password
        +datetime email_verified_at
        +rememberToken()
    }

    class Kategori {
        +int id
        +string nama
        +produk() HasMany
    }

    class Produk {
        +int id
        +int kategori_id
        +string nama
        +string deskripsi
        +decimal hargamodal
        +decimal hargajual
        +float stok
        +float stok_minimal
        +string foto
        +kategori() BelongsTo
        +transaksiDetail() HasMany
        +prediksiPenjualan() HasMany
        +riwayatStok() HasMany
    }

    class Transaksi {
        +int id
        +string kode_transaksi
        +decimal total
        +decimal keuntungan
        +decimal bayar
        +decimal kembalian
        +date tanggal
        +string hari
        +int bulan
        +int tahun
        +boolean is_weekend
        +boolean is_libur_nasional
        +boolean is_ramadhan
        +boolean is_idul_fitri
        +boolean is_idul_adha
        +boolean is_tahun_baru
        +detail() HasMany
    }

    class TransaksiDetail {
        +int id
        +int transaksi_id
        +int produk_id
        +decimal hargamodal
        +decimal hargajual
        +float jumlah
        +decimal subtotal
        +transaksi() BelongsTo
        +produk() BelongsTo
    }

    class PrediksiPenjualan {
        +int id
        +int produk_id
        +date tanggal_prediksi
        +decimal prediksi_rf
        +decimal prediksi_xgb
        +decimal mae_rf
        +decimal mae_xgb
        +produk() BelongsTo
    }

    class RiwayatStok {
        +int id
        +int produk_id
        +float stok_sebelum
        +float jumlah_penambahan
        +float stok_sesudah
        +produk() BelongsTo
    }

    class Website {
        +int id
        +string nama_toko
        +string alamat
        +string telepon
        +string api
    }

    %% Relasi antar Class / Tabel
    Kategori "1" --> "0..*" Produk : contains
    Produk "1" --> "0..*" TransaksiDetail : ordered_in
    Transaksi "1" --> "0..*" TransaksiDetail : has
    Produk "1" --> "0..*" PrediksiPenjualan : predicted_for
    Produk "1" --> "0..*" RiwayatStok : logs
```

---

## 5. Data Flow Diagram (DFD)

Mermaid.js menggambar DFD menggunakan format Flowchart (`graph`), yang secara visual memisahkan _Entities_ (persegi), _Processes_ (lingkaran), dan _Data Stores_ (silinder/database).

### A. DFD Level 0 (Context Diagram)

Context Diagram menunjukkan interaksi batas luar sistem dengan entitas eksternal (Admin, Laravel Scheduler, dan Python ML Engine).

```mermaid
graph TD
    %% Entitas Eksternal
    Admin[Admin / Kasir / Pemilik]
    Scheduler[Laravel Scheduler / Cron Job]
    MLEngine[Python ML Engine]

    %% Proses Utama
    System((0.0 <br> Sistem Prediksi Penjualan & <br> Manajemen Persediaan Toko Eli))

    %% Aliran Data dari/ke Admin
    Admin -- "Input Kategori, Produk, & Stok" --> System
    Admin -- "Input Transaksi Penjualan & Import Excel" --> System
    System -- "Laporan Transaksi & Cetak Struk" --> Admin
    System -- "Notifikasi Stok Kritis & Rekomendasi Restock" --> Admin
    System -- "Visualisasi Proyeksi Penjualan (RF vs XGBoost)" --> Admin
    System -- "Export Excel (Riwayat & Prediksi)" --> Admin

    %% Aliran Data dari/ke Scheduler
    Scheduler -- "Trigger Pelatihan Model Harian (00:00)" --> System

    %% Aliran Data dari/ke ML Engine
    System -- "Request Train (POST /api/train)" --> MLEngine
    System -- "Request Predict (POST /api/predict)" --> MLEngine
    MLEngine -- "Nilai Evaluasi MAE Model" --> System
    MLEngine -- "Hasil Prediksi Penjualan (7 Hari)" --> System
```

### B. DFD Level 1

DFD Level 1 memecah proses utama menjadi sub-proses detail serta menunjukkan penyimpanan data (_Data Store_).

```mermaid
graph TD
    %% Entitas Eksternal
    Admin[Admin / Kasir / Pemilik]
    Scheduler[Laravel Scheduler / Cron Job]
    MLEngine[Python ML Engine]

    %% Data Stores (Penyimpanan)
    D1[(D1: Kategori)]
    D2[(D2: Produk)]
    D3[(D3: Transaksi & Detail)]
    D4[(D4: Riwayat Stok)]
    D5[(D5: Prediksi Penjualan)]
    D6[(D6: Website Settings)]

    %% Proses-Proses
    P1((1.0 <br> Kelola Produk <br> & Kategori))
    P2((2.0 <br> Transaksi <br> Penjualan))
    P3((3.0 <br> Manajemen <br> Persediaan & Stok))
    P4((4.0 <br> Pelatihan Model <br> RF & XGBoost))
    P5((5.0 <br> Peramalan / <br> Prediksi Penjualan))
    P6((6.0 <br> Pelaporan & <br> Visualisasi))

    %% Aliran Data Proses 1.0 (Produk & Kategori)
    Admin -- "Tambah/Ubah data produk & kategori" --> P1
    P1 -- "Simpan kategori" --> D1
    P1 -- "Simpan produk" --> D2
    P1 -- "Tampilkan list produk" --> Admin

    %% Aliran Data Proses 2.0 (Transaksi Penjualan)
    Admin -- "Input transaksi manual / Import Excel" --> P2
    P2 -- "Simpan data transaksi & detail" --> D3
    P2 -- "Potong/kurangi stok produk" --> D2
    P2 -- "Cetak Struk / Laporan" --> Admin

    %% Aliran Data Proses 3.0 (Manajemen Persediaan & Stok)
    Admin -- "Tambah stok (restock manual)" --> P3
    P3 -- "Update stok produk" --> D2
    P3 -- "Catat riwayat penambahan stok" --> D4
    P3 -- "Kirim rekomendasi jumlah restock" --> Admin

    %% Aliran Data Proses 4.0 (Pelatihan Model)
    Scheduler -- "Trigger otomatis pukul 00:00" --> P4
    P4 -- "Baca URL API" --> D6
    P4 -- "Ambil riwayat transaksi" --> D3
    P4 -- "POST /api/train (training model)" --> MLEngine
    MLEngine -- "Return nilai MAE model" --> P4
    P4 -- "Memicu proses prediksi" --> P5

    %% Aliran Data Proses 5.0 (Peramalan Penjualan)
    P5 -- "Ambil data produk" --> D2
    P5 -- "Baca URL API" --> D6
    P5 -- "POST /api/predict" --> MLEngine
    MLEngine -- "Hasil prediksi 7 hari ke depan" --> P5
    P5 -- "Simpan hasil prediksi & MAE" --> D5

    %% Aliran Data Proses 6.0 (Pelaporan & Visualisasi)
    D3 -- "Riwayat penjualan" --> P6
    D5 -- "Hasil prediksi" --> P6
    D2 -- "Sisa stok" --> P6
    P6 -- "Tampilkan grafik & status stok di Dashboard" --> Admin
    P6 -- "Unduh file Excel" --> Admin
```
