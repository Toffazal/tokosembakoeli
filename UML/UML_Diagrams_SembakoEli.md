# UML & DFD Diagrams (Mermaid.js & PlantUML) untuk Aplikasi Toko Sembako Eli

Dokumen ini berisi kode/sintaks **Mermaid.js** dan **PlantUML** untuk membuat diagram UML dan DFD untuk aplikasi skripsi Anda yang berjudul:
**"Penerapan Random Forest dan XGboost untuk prediksi penjualan dan manajemen persediaan pada toko sembako Eli"**

Setiap diagram disajikan dalam 2 versi:
1. **Versi Mermaid**: Dapat disalin dan ditempelkan langsung di editor **[mermaid.live](https://mermaid.live)**.
2. **Versi PlantUML**: Telah dioptimalkan khusus untuk ukuran kertas **A4 (Margin Kiri 4 cm, Kanan 3 cm, Atas 4 cm, Bawah 3 cm)** dengan resolusi cetak tajam (`dpi 300`), tipografi proporsional, serta pemotongan teks otomatis agar tidak buram/pecah saat dimasukkan ke Microsoft Word. Dapat disalin ke **[planttext.com](https://www.planttext.com)** atau editor PlantUML lainnya.

---

## 1. Use Case Diagram

Diagram ini menggambarkan aktor yang berinteraksi dengan sistem dan fungsi-fungsi utama (Use Cases) yang ada dalam sistem, termasuk integrasi ke Python ML Engine.

#### Versi Mermaid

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

#### Versi PlantUML

```plantuml
@startuml
' === KONFIGURASI OPTIMASI CETAK A4 (MARGIN KIRI 4CM, KANAN 3CM) ===
skinparam dpi 300
skinparam defaultFontName "Arial"
skinparam defaultFontSize 10
skinparam Shadowing false
skinparam packageStyle rectangle
skinparam actorStyle awesome

left to right direction

skinparam actor {
    BorderColor #1a365d
    BackgroundColor #ebf8ff
}
skinparam usecase {
    BorderColor #2b2b2b
    BackgroundColor #f7fafc
    ArrowColor #2d3748
}

actor "Admin / Kasir" as Admin

rectangle "Sistem Informasi Toko Sembako Eli" {
    package "Operasional & Master Data" {
        usecase "Login & Profil" as UC_Login
        usecase "Kelola Kategori" as UC_Kategori
        usecase "Kelola Produk & Stok" as UC_Produk
        usecase "Pencatatan Transaksi" as UC_Transaksi
        usecase "Import Excel Transaksi" as UC_Import
        usecase "Cetak Struk" as UC_Cetak
    }
    
    package "Machine Learning & Laporan" {
        usecase "Pelatihan Model\nRF & XGBoost" as UC_Train
        usecase "Generate Prediksi\n7 Hari" as UC_Predict
        usecase "Lihat Rekomendasi\nRestok" as UC_Dashboard
        usecase "Lihat Laporan & MAE" as UC_Laporan
        usecase "Export Data & Laporan" as UC_Export
    }
}

actor "Laravel\nScheduler" as Scheduler << System >>
actor "Python ML\nEngine" as MLEngine << Service >>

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

Scheduler --> UC_Train
UC_Train <..> MLEngine : <<communicate>>
MLEngine --> UC_Predict
UC_Predict ..> UC_Dashboard : <<include>>
UC_Predict ..> UC_Laporan : <<include>>

@enduml
```

---

## 2. Activity Diagram

Di bawah ini adalah dua Activity Diagram yang mewakili dua alur kerja terpenting dalam aplikasi.

### A. Alur Transaksi Penjualan & Pemotongan Stok

Menggambarkan alur kasir menginput transaksi penjualan hingga stok terpotong secara otomatis.

#### Versi Mermaid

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

#### Versi PlantUML

```plantuml
@startuml
' === KONFIGURASI OPTIMASI CETAK A4 (MARGIN KIRI 4CM, KANAN 3CM) ===
skinparam dpi 300
skinparam defaultFontName "Arial"
skinparam defaultFontSize 10
skinparam Shadowing false
skinparam conditionStyle insidediamond
skinparam ActivityFontSize 10
skinparam ArrowColor #2d3748

|#ebf8ff|Admin / Kasir|
start
:Input Data Transaksi\n(atau Import Excel);

|#e6fffa|Sistem|
:Cek Ketersediaan\nStok Produk;

if (Stok >= Jumlah Beli?) then (Ya / Cukup)
    :Simpan Transaksi &\nDetail ke Database;
    :Kurangi Stok Produk\nSecara Otomatis;
    :Transaksi Berhasil\nDisimpan;
    
    |Admin / Kasir|
    :Cetak Struk\n(Opsional);
    stop
else (Tidak / Kurang)
    |Admin / Kasir|
    #ffebee:Terima Peringatan\n"Stok Tidak Cukup";
    detach
endif
@enduml
```

### B. Alur Pelatihan Model (Training) & Prediksi Penjualan AI

Menggambarkan alur pelatihan model Machine Learning (Random Forest & XGBoost) yang dipicu secara otomatis (Scheduler/Cron Job) atau manual oleh Admin, dilanjutkan dengan batch inferensi prediksi penjualan 7 hari ke depan.

#### Versi Mermaid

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

#### Versi PlantUML

```plantuml
@startuml
' === KONFIGURASI OPTIMASI CETAK A4 (MARGIN KIRI 4CM, KANAN 3CM) ===
skinparam dpi 300
skinparam defaultFontName "Arial"
skinparam defaultFontSize 10
skinparam Shadowing false
skinparam ActivityFontSize 10
skinparam ArrowColor #2d3748

skinparam partition {
    BorderColor #1a365d
    BackgroundColor #f7fafc
    FontStyle bold
}

start

partition "1. Fase Pelatihan Model (Training)" {
    :Pemicu: Jadwal Cron (00:00)\natau Manual oleh Admin;
    :Laravel Dispatch TrainModelJob\n(Request POST /api/train);
    :Python ML Tarik Data Historis &\nLakukan Feature Engineering;
    :Training Model\nRandom Forest & XGBoost;
    :Evaluasi Metrik MAE &\nPilih Model Terbaik;
    :Simpan File Model (.pkl) &\nCatat Log Training;
}

partition "2. Fase Prediksi Penjualan (Inference)" {
    :Laravel Dispatch\nGeneratePredictionJob (7 Hari);
    :Kirim Request Batch Predict\n(POST /api/predict/batch);
    :Python ML Hitung Estimasi\nPrediksi Produk (t+1 s/d t+7);
    :Simpan Hasil Prediksi\nke Tabel 'prediksi_penjualan';
    :Perbarui Tampilan Grafik Dashboard\n& Rekomendasi Restok;
}

stop
@enduml
```

---

## 3. Sequence Diagram

Sequence diagram ini menggambarkan interaksi antar objek dalam sistem dari waktu ke waktu.

### A. Sequence Diagram: Pencatatan Transaksi Penjualan

#### Versi Mermaid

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

#### Versi PlantUML

```plantuml
@startuml
' === KONFIGURASI OPTIMASI CETAK A4 (MARGIN KIRI 4CM, KANAN 3CM) ===
skinparam dpi 300
skinparam defaultFontName "Arial"
skinparam defaultFontSize 10
skinparam sequenceMessageAlign center
skinparam maxMessageSize 150
skinparam ParticipantPadding 12
skinparam BoxPadding 10
skinparam NoteTextAlignment center
skinparam responseMessageBelowArrow true
skinparam Shadowing false

skinparam sequence {
    ArrowColor #2b2b2b
    ActorBorderColor #2b2b2b
    LifeLineBorderColor #555555
    LifeLineBackgroundColor #f5f5f5
    
    ParticipantBorderColor #1a365d
    ParticipantBackgroundColor #ebf8ff
    ParticipantFontStyle bold
    
    DatabaseBorderColor #234e52
    DatabaseBackgroundColor #e6fffa
    DatabaseFontStyle bold
}

autonumber

actor "Admin /\nKasir" as Admin
participant "Form\nTransaksi" as View
participant "Transaksi\nController" as Ctrl
database "Model &\nDatabase" as DB

Admin -> View : Input Produk & Qty,\nKlik Simpan
activate View

View -> Ctrl : POST /admin/transaksi
activate Ctrl

Ctrl -> DB : Cek Ketersediaan Stok\n(produk_id)
activate DB
DB --> Ctrl : Data Stok & Harga Produk
deactivate DB

alt Stok Kurang (< Qty Beli)
    Ctrl --> View : Error: "Stok tidak mencukupi"
    View --> Admin : Tampilkan Notifikasi Gagal
else Stok Cukup (>= Qty Beli)
    Ctrl -> DB : Simpan Header Transaksi\n& Detail Transaksi
    activate DB
    Ctrl -> DB : Kurangi Stok Produk\n(stok - qty)
    DB --> Ctrl : Transaksi Berhasil Disimpan
    deactivate DB
    
    Ctrl --> View : Redirect dengan Pesan Sukses
    deactivate Ctrl
    View --> Admin : Tampilkan Pesan Sukses\n& Opsi Cetak Struk
    deactivate View
end

@enduml
```

### B. Sequence Diagram: Pelatihan Model & Prediksi AI (Otomatis via Laravel Scheduler)

#### Versi Mermaid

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

#### Versi PlantUML

```plantuml
@startuml
' === KONFIGURASI OPTIMASI CETAK A4 (MARGIN KIRI 4CM, KANAN 3CM) ===
skinparam dpi 300
skinparam defaultFontName "Arial"
skinparam defaultFontSize 10
skinparam sequenceMessageAlign center
skinparam maxMessageSize 150
skinparam ParticipantPadding 12
skinparam BoxPadding 10
skinparam NoteTextAlignment center
skinparam responseMessageBelowArrow true
skinparam Shadowing false

' Palet warna profesional & bersih untuk dokumen/skripsi
skinparam sequence {
    ArrowColor #2b2b2b
    ActorBorderColor #2b2b2b
    LifeLineBorderColor #555555
    LifeLineBackgroundColor #f5f5f5
    
    ParticipantBorderColor #1a365d
    ParticipantBackgroundColor #ebf8ff
    ParticipantFontStyle bold
    
    DatabaseBorderColor #234e52
    DatabaseBackgroundColor #e6fffa
    DatabaseFontStyle bold
    
    NoteBorderColor #744210
    NoteBackgroundColor #fffaf0
}

autonumber

participant "Laravel\nScheduler" as Cron
participant "TrainModel\nJob" as JobTrain
participant "Python ML\nEngine" as PyAPI
database "Database\n(MySQL)" as DB
participant "Generate\nPredictionJob" as JobPred

Cron -> JobTrain : Trigger otomatis\nsetiap jam 00:00 (Malam)
activate JobTrain

JobTrain -> DB : Ambil API URL\ndari tabel Website
activate DB
DB --> JobTrain : API URL (http://127.0.0.1:5000)
deactivate DB

JobTrain -> PyAPI : POST /api/train
activate PyAPI

note over PyAPI
  Baca data historis
  transaksi dari DB
end note

PyAPI -> DB : SELECT * FROM\ntransaksi & detail
activate DB
DB --> PyAPI : Data riwayat penjualan
deactivate DB

note over PyAPI
  Preprocessing, training
  RF & XGBoost, evaluasi MAE
end note

PyAPI --> JobTrain : HTTP 200 {status: success,\nmae_rf: ..., mae_xgb: ...}
deactivate PyAPI

JobTrain -> JobPred : Dispatch GeneratePredictionJob
deactivate JobTrain
activate JobPred

loop Setiap Produk & Hari ke 1 s/d 7
    JobPred -> PyAPI : POST /api/predict\n{produk_id, tgl, fitur...}
    activate PyAPI
    note over PyAPI
      Prediksi penjualan via
      model RF & XGBoost
    end note
    PyAPI --> JobPred : Response {prediksi_rf,\nprediksi_xgb}
    deactivate PyAPI
    
    JobPred -> DB : INSERT/UPDATE tabel\n'prediksi_penjualan'
    activate DB
    DB --> JobPred : Berhasil
    deactivate DB
end

JobPred -> DB : Selesai, perbarui status\n& riwayat prediksi
activate DB
DB --> JobPred : Data tersimpan
deactivate DB
deactivate JobPred

@enduml
```

---

## 4. Class Diagram

Class diagram ini memetakan kelas-kelas Model Eloquent di Laravel beserta relasi database (ORM) yang digunakan pada aplikasi Toko Sembako Eli.

#### Versi Mermaid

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

#### Versi PlantUML

```plantuml
@startuml
' === KONFIGURASI OPTIMASI CETAK A4 (MARGIN KIRI 4CM, KANAN 3CM) ===
skinparam dpi 300
skinparam defaultFontName "Arial"
skinparam defaultFontSize 9
skinparam classFontSize 10
skinparam classAttributeFontSize 9
skinparam nodesep 25
skinparam ranksep 30
skinparam Shadowing false
top to bottom direction

skinparam class {
    BorderColor #1a365d
    BackgroundColor #ebf8ff
    HeaderBackgroundColor #bee3f8
    ArrowColor #2d3748
}

class User {
    +int id
    +string name
    +string email
    +string role
    +string password
    +datetime email_verified_at
    +rememberToken()
}

class Website {
    +int id
    +string nama_toko
    +string alamat
    +string telepon
    +string api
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

' Relasi Antar Model
Kategori "1" -down-> "0..*" Produk : contains
Transaksi "1" -down-> "0..*" TransaksiDetail : has
Produk "1" -down-> "0..*" TransaksiDetail : ordered_in
Produk "1" -down-> "0..*" PrediksiPenjualan : predicted_for
Produk "1" -down-> "0..*" RiwayatStok : logs

@enduml
```

---

## 5. Data Flow Diagram (DFD)

Mermaid.js dan PlantUML memetakan DFD yang secara visual memisahkan *External Entities* (persegi), *Processes* (lingkaran/oval), dan *Data Stores* (database/silinder).

### A. DFD Level 0 (Context Diagram)

Context Diagram menunjukkan interaksi batas luar sistem dengan entitas eksternal (Admin, Laravel Scheduler, dan Python ML Engine).

#### Versi Mermaid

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

#### Versi PlantUML

```plantuml
@startuml
' === KONFIGURASI OPTIMASI CETAK A4 (MARGIN KIRI 4CM, KANAN 3CM) ===
skinparam dpi 300
skinparam defaultFontName "Arial"
skinparam defaultFontSize 9
skinparam Shadowing false
skinparam nodesep 25
skinparam ranksep 35

skinparam rectangle {
    BorderColor #1a365d
    BackgroundColor #ebf8ff
    FontStyle bold
}

skinparam usecase {
    BorderColor #234e52
    BackgroundColor #e6fffa
    FontStyle bold
}

skinparam arrow {
    Color #2d3748
    FontSize 8
}

' Entitas Eksternal
rectangle "Admin / Kasir / Pemilik" as Admin
rectangle "Laravel Scheduler\n(Cron Job)" as Scheduler
rectangle "Python ML Engine" as MLEngine

' Proses Utama
usecase "0.0\nSistem Prediksi Penjualan\n& Manajemen Persediaan\nToko Sembako Eli" as System

' Aliran Data Admin
Admin --> System : Input Kategori, Produk, & Stok\nInput Transaksi & Import Excel
System --> Admin : Laporan Transaksi & Cetak Struk\nNotifikasi Stok Kritis & Rekomendasi\nVisualisasi Prediksi & Export Excel

' Aliran Data Scheduler
Scheduler --> System : Trigger Pelatihan\nModel Harian (00:00)

' Aliran Data ML Engine
System --> MLEngine : Request Train & Predict\n(POST /api/train, /api/predict)
MLEngine --> System : Nilai Evaluasi MAE Model &\nHasil Prediksi 7 Hari

@enduml
```

### B. DFD Level 1

DFD Level 1 memecah proses utama menjadi sub-proses detail serta menunjukkan penyimpanan data (_Data Store_).

#### Versi Mermaid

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

#### Versi PlantUML

```plantuml
@startuml
' === KONFIGURASI OPTIMASI CETAK A4 (MARGIN KIRI 4CM, KANAN 3CM) ===
skinparam dpi 300
skinparam defaultFontName "Arial"
skinparam defaultFontSize 9
skinparam Shadowing false
skinparam nodesep 20
skinparam ranksep 25

skinparam rectangle {
    BorderColor #1a365d
    BackgroundColor #ebf8ff
    FontStyle bold
}

skinparam usecase {
    BorderColor #2b6cb0
    BackgroundColor #e2e8f0
    FontStyle bold
}

skinparam database {
    BorderColor #234e52
    BackgroundColor #e6fffa
    FontStyle bold
}

skinparam arrow {
    Color #2d3748
    FontSize 8
}

' Entitas Eksternal
rectangle "Admin / Kasir" as Admin
rectangle "Laravel Scheduler" as Scheduler
rectangle "Python ML Engine" as MLEngine

' Data Stores
database "D1: Kategori" as D1
database "D2: Produk" as D2
database "D3: Transaksi & Detail" as D3
database "D4: Riwayat Stok" as D4
database "D5: Prediksi Penjualan" as D5
database "D6: Website Settings" as D6

' Proses
usecase "1.0\nKelola Produk\n& Kategori" as P1
usecase "2.0\nTransaksi\nPenjualan" as P2
usecase "3.0\nManajemen\nPersediaan" as P3
usecase "4.0\nPelatihan\nModel AI" as P4
usecase "5.0\nPeramalan\nPenjualan" as P5
usecase "6.0\nPelaporan &\nVisualisasi" as P6

' Alur Data P1
Admin --> P1 : Tambah/Ubah Produk & Kategori
P1 --> D1 : Simpan Kategori
P1 --> D2 : Simpan Produk
P1 --> Admin : Tampilkan List Produk

' Alur Data P2
Admin --> P2 : Input Transaksi / Import Excel
P2 --> D3 : Simpan Transaksi & Detail
P2 --> D2 : Kurangi Stok Produk
P2 --> Admin : Cetak Struk

' Alur Data P3
Admin --> P3 : Restock Manual
P3 --> D2 : Update Stok Produk
P3 --> D4 : Catat Riwayat Stok
P3 --> Admin : Rekomendasi Restock

' Alur Data P4
Scheduler --> P4 : Trigger Jam 00:00
D6 --> P4 : Baca URL API
D3 --> P4 : Riwayat Transaksi
P4 --> MLEngine : POST /api/train
MLEngine --> P4 : Nilai MAE Model
P4 --> P5 : Trigger Prediksi

' Alur Data P5
D2 --> P5 : Data Produk
D6 --> P5 : Baca URL API
P5 --> MLEngine : POST /api/predict
MLEngine --> P5 : Hasil Prediksi 7 Hari
P5 --> D5 : Simpan Hasil Prediksi

' Alur Data P6
D3 --> P6 : Riwayat Transaksi
D5 --> P6 : Hasil Prediksi
D2 --> P6 : Sisa Stok
P6 --> Admin : Tampilan Dashboard & Export Excel

@enduml
```
