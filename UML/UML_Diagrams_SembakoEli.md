# UML & DFD Diagrams (Mermaid.js) untuk Aplikasi Toko Sembako Eli

Dokumen ini berisi kode/sintaks Mermaid.js untuk membuat diagram UML dan DFD untuk aplikasi skripsi Anda yang berjudul:
**"Penerapan Random Forest dan XGboost untuk prediksi penjualan dan manajemen persediaan pada toko sembako Eli"**

Anda dapat menyalin kode di bawah masing-masing judul diagram dan menempelkannya langsung di editor **[mermaid.live](https://mermaid.live)**.

---

## 1. Use Case Diagram

Diagram ini menggambarkan aktor yang berinteraksi dengan sistem dan fungsi-fungsi utama (Use Cases) yang ada dalam sistem, termasuk integrasi ke Python ML Engine.

```mermaid
graph TD
    %% Aktor
    Admin((Admin / Kasir))
    Scheduler((Laravel Scheduler))
    MLEngine((Python ML Engine))

    %% Batasan Sistem
    subgraph Sistem Toko Sembako Eli
        UC_Login(Login & Kelola Profil)
        UC_Kategori(Kelola Kategori Produk)
        UC_Produk(Kelola Data Produk & Stok)
        UC_Transaksi(Pencatatan Transaksi Penjualan)
        UC_Import(Import Penjualan dari Excel)
        UC_Cetak(Cetak Struk Transaksi)
        UC_Dashboard(Lihat Ringkasan & Rekomendasi Restock)
        UC_Laporan(Lihat Laporan & Prediksi Penjualan)
        UC_Export(Export Data & Prediksi ke Excel)

        UC_Train(Pelatihan Model RF & XGBoost)
        UC_Predict(Generate Prediksi 7 Hari ke Depan)
    end

    %% Relasi Aktor Admin
    Admin --> UC_Login
    Admin --> UC_Kategori
    Admin --> UC_Produk
    Admin --> UC_Transaksi
    Admin --> UC_Import
    Admin --> UC_Cetak
    Admin --> UC_Dashboard
    Admin --> UC_Laporan
    Admin --> UC_Export

    %% Relasi Aktor Laravel Scheduler
    Scheduler --> UC_Train

    %% Relasi Aktor Python ML Engine
    UC_Train -.-> MLEngine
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

Menggambarkan alur bagaimana sistem secara otomatis memicu Python Engine setiap tengah malam (00:00) menggunakan Scheduler/Cron Job untuk melatih model Random Forest & XGBoost dan membuat prediksi 7 hari ke depan.

```mermaid
stateDiagram-v2
    [*] --> WaktuTengahMalam: Pukul 00:00 (Tengah Malam)
    WaktuTengahMalam --> HubungiPythonAPI: Laravel Scheduler memicu TrainModelJob (POST /api/train)
    HubungiPythonAPI --> AmbilDataMySQL: Python ML Engine membaca data transaksi & produk dari MySQL
    AmbilDataMySQL --> PreprocessingData: Preprocessing data & Feature Engineering (is_weekend, hari raya, dll)
    PreprocessingData --> TrainingModel: Training model Random Forest & XGBoost secara parallel
    TrainingModel --> HitungMAE: Evaluasi performa model & hitung nilai MAE (Mean Absolute Error)
    HitungMAE --> SimpanModel: Simpan model yang terlatih (.pkl / .json)
    SimpanModel --> ResponseSukses: Python kirim status sukses & MAE ke Laravel
    ResponseSukses --> TriggerPredictionJob: Laravel dispatch GeneratePredictionJob (7 Hari ke depan)

    state GeneratePredictionJob {
        [*] --> LoopProduk: Iterasi setiap produk & target hari (t+1 s/d t+7)
        LoopProduk --> POSTPredict: Laravel kirim POST /api/predict dengan parameter fitur
        POSTPredict --> PythonPredict: Python Engine menghitung nilai prediksi dengan RF & XGBoost
        PythonPredict --> SimpanPrediksi: Simpan hasil prediksi & MAE terbaru ke tabel 'prediksi_penjualan'
        SimpanPrediksi --> CekIterasi: Semua produk & hari selesai?
        state CekIterasi <<choice>>
        CekIterasi --> LoopProduk: Belum
        CekIterasi --> SelesaiLoop: Ya
    }

    GeneratePredictionJob --> UpdateUI: Dashboard & Laporan menampilkan grafik perbandingan prediksi & rekomendasi restock terbaru
    UpdateUI --> [*]
```

---

## 3. Sequence Diagram

Sequence diagram ini menggambarkan interaksi antar objek dalam sistem dari waktu ke waktu.

### A. Sequence Diagram: Pencatatan Transaksi Penjualan

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Admin/Kasir
    participant View as Blade View (Form Transaksi)
    participant Ctrl as TransaksiController
    participant ModelP as Produk (Model)
    participant ModelT as Transaksi (Model)
    participant DB as Database (MySQL)

    Admin->>View: Input produk & kuantitas, klik Simpan
    View->>Ctrl: POST /admin/transaksi (data transaksi)
    activate Ctrl

    Ctrl->>ModelP: FindOrFail(produk_id)
    activate ModelP
    ModelP-->>Ctrl: Data Produk (Stok, Harga)
    deactivate ModelP

    alt Stok < Kuantitas Beli
        Ctrl-->>View: Redirect back dengan error "Stok tidak mencukupi"
        View-->>Admin: Tampilkan notifikasi error stok
    else Stok >= Kuantitas Beli
        Ctrl->>DB: Start DB Transaction

        Ctrl->>ModelT: Create Transaksi (total, keuntungan, tanggal, dll)
        activate ModelT
        ModelT->>DB: INSERT INTO transaksi
        ModelT-->>Ctrl: Transaksi ID
        deactivate ModelT

        Ctrl->>DB: INSERT INTO transaksi_detail (transaksi_id, produk_id, qty, subtotal, dll)

        Ctrl->>ModelP: Update stok (stok = stok - qty)
        activate ModelP
        ModelP->>DB: UPDATE produk SET stok = ...
        ModelP-->>Ctrl: Success
        deactivate ModelP

        Ctrl->>DB: Commit DB Transaction
        Ctrl-->>View: Redirect ke Indeks Transaksi dengan Flash Message Sukses
        deactivate Ctrl
        View-->>Admin: Tampilkan pesan sukses & opsi cetak struk/thermal
    end
```

### B. Sequence Diagram: Pelatihan Model & Prediksi AI (Otomatis via Laravel Scheduler)

```mermaid
sequenceDiagram
    autonumber
    participant Cron as Laravel Scheduler (Cron)
    participant JobTrain as TrainModelJob (Laravel)
    participant PyAPI as Python ML Engine API
    participant DB as Database (MySQL)
    participant JobPred as GeneratePredictionJob (Laravel)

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
