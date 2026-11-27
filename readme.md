# Tugas Praktikum 9 - Desain dan Pemrograman Berorientasi Objek (Arsitektur MVP)

## Janji
Saya **Muhammad Rusydi Akramallah** dengan NIM **2508255** mengerjakan Tugas Praktikum 9 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahan-Nya maka saya tidak akan melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

## 📌 Deskripsi Proyek
Proyek ini merupakan implementasi aplikasi web berbasis **PHP Native** menggunakan arsitektur **Model-View-Presenter (MVP)** dengan pendekatan **Strict Passive View (*Dumb View*)**. 

Aplikasi ini bertema **Sistem Manajemen Rekrutmen & HR**, yang mengelola dua modul data yang saling berelasi:
1. **Data Kandidat Karyawan**: Mengelola pelamar kerja beserta posisi yang dilamar, domisili, skor tes, dan tahun pengalaman kerja.
2. **Jadwal Interview**: Mengelola jadwal wawancara kerja yang terhubung langsung (*Foreign Key*) dengan data kandidat, pewawancara, tanggal, jam, ruangan, dan status interview berformat `ENUM`.

---

## 🚀 Fitur Utama
* **CRUD Data Kandidat**:
  * **Create**: Menambahkan data kandidat baru.
  * **Read**: Menampilkan daftar kandidat dalam tabel yang terurut berdasarkan skor tes tertinggi.
  * **Update**: Mengubah data kandidat yang sudah tersimpan dengan fitur *prefill* formulir.
  * **Delete**: Menghapus data kandidat dengan konfirmasi aksi.
* **CRUD Data Jadwal Interview (Modul Relasi)**:
  * **Create**: Menjadwalkan interview dengan memilih kandidat langsung dari *dropdown selection* (berelasi dengan tabel kandidat) dan memilih status dari *dropdown ENUM*.
  * **Read**: Menampilkan daftar jadwal interview lengkap dengan nama kandidat dan posisi hasil `JOIN`, badge warna status, dan total jadwal.
  * **Update**: Memperbarui jadwal interview dengan opsi kandidat dan status yang otomatis terpilih (*pre-selected*).
  * **Delete**: Membatalkan/menghapus jadwal interview.
* **Relasi Antar Tabel (*Foreign Key*)**:
  * Menggunakan `FOREIGN KEY (kandidat_id) REFERENCES kandidat(id) ON DELETE CASCADE ON UPDATE CASCADE`.
* **Prinsip Strict Passive View**:
  * Layer View benar-benar pasif: **tidak ada** `require_once` class Model/Entity, **tidak ada** perulangan (`foreach`), dan **tidak ada** fungsi agregasi/penghitungan (`count()`). Seluruh markup tabel dan opsi formulir dirakit di Presenter.
* **Interface Contracts**:
  * Menerapkan kontrak interface (`KontrakModel`, `KontrakView`, `KontrakPresenter`) pada setiap modul untuk memastikan modularitas, *abstraction*, dan *decoupling*.
* **Navigasi Tab Antar Modul**:
  * Dilengkapi tombol navigasi tab di bagian atas untuk memudahkan pengguna beralih antara Data Kandidat dan Jadwal Interview.

---

## 🛠 Desain Komponen Arsitektur MVP

Aplikasi ini membagi tanggung jawab komponen ke dalam tiga layer utama:

### 1. Model (Layer Data & Logika Bisnis)
Bertanggung jawab menyiapkan data, mengeksekusi *query* SQL dengan *prepared statement*, dan mengembalikan objek entitas.
- **`DB.php`**: *Base class* pengelola koneksi database MySQL menggunakan PDO (*PHP Data Objects*) yang aman dari serangan SQL Injection.
- **`Kandidat.php` & `JadwalInterview.php`**: Entity/POJO class yang merepresentasikan atribut dari entitas kandidat dan jadwal interview beserta method *getter* & *setter*.
- **`TabelKandidat.php`**: Turunan dari `DB` dan mengimplementasikan `KontrakModel`. Melakukan operasi SQL (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) untuk tabel `kandidat`.
- **`TabelJadwalInterview.php`**: Turunan dari `DB` dan mengimplementasikan `KontrakModelJadwal`. Melakukan query relasi (`JOIN`) serta operasi CRUD untuk tabel `jadwal_interview`.
- **`KontrakModel.php` & `KontrakModelJadwal.php`**: Interface yang menjadi kontrak wajib bagi class Model.

### 2. View (Layer Antarmuka - Strict Passive View)
Bertanggung jawab hanya untuk membaca template HTML murni dan mengganti token *placeholder* (seperti `{{TABLE_ROWS}}`, `{{TOTAL_DATA}}`, `{{KANDIDAT_OPTIONS}}`) dengan string data yang telah disiapkan oleh Presenter.
- **`ViewKandidat.php`**: Mengimplementasikan `KontrakView`. Merender file template `skin.html` dan `form.html`.
- **`ViewJadwalInterview.php`**: Mengimplementasikan `KontrakViewJadwal`. Merender file template `skin_jadwal.html` dan `form_jadwal.html`.
- **`KontrakView.php` & `KontrakViewJadwal.php`**: Interface kontrak method render untuk View.

### 3. Presenter (Layer Penghubung & Presentation Logic)
Bertindak sebagai otak penghubung antara Model dan View.
- **`PresenterKandidat.php`**: Mengimplementasikan `KontrakPresenter`. Mengambil daftar kandidat dari Model, merakit baris HTML tabel (`buildRowHtml`), menghitung total data, dan menginstruksikan View untuk merender output.
- **`PresenterJadwalInterview.php`**: Mengimplementasikan `KontrakPresenterJadwal`. Merakit baris HTML jadwal interview, menyiapkan opsi *dropdown* kandidat dari relasi, menyiapkan opsi status `ENUM`, serta menangani aksi tambah/ubah/hapus.
- **`KontrakPresenter.php` & `KontrakPresenterJadwal.php`**: Interface yang mendefinisikan operasi dan fitur yang harus disediakan Presenter.

---

## 📂 Struktur Proyek

```text
project/
├── index.php                         # Entry point utama (Modul Kandidat)
├── jadwal.php                        # Entry point (Modul Jadwal Interview)
├── models/                           # Layer Data & Entity
│   ├── DB.php                        # Koneksi PDO & Prepared Statement Wrapper
│   ├── Kandidat.php                  # Entity Class Kandidat
│   ├── JadwalInterview.php           # Entity Class Jadwal Interview
│   ├── KontrakModel.php              # Interface Kontrak Model Kandidat
│   ├── KontrakModelJadwal.php        # Interface Kontrak Model Jadwal
│   ├── TabelKandidat.php             # Implementasi DAO Tabel Kandidat
│   └── TabelJadwalInterview.php      # Implementasi DAO Tabel Jadwal Interview
├── views/                            # Layer Passive View
│   ├── KontrakView.php               # Interface Kontrak View Kandidat
│   ├── KontrakViewJadwal.php         # Interface Kontrak View Jadwal
│   ├── ViewKandidat.php              # Strict Passive View Kandidat
│   └── ViewJadwalInterview.php       # Strict Passive View Jadwal Interview
├── presenters/                       # Layer Presenter (Presentation Logic)
│   ├── KontrakPresenter.php          # Interface Kontrak Presenter Kandidat
│   ├── KontrakPresenterJadwal.php    # Interface Kontrak Presenter Jadwal
│   ├── PresenterKandidat.php         # Implementasi Presenter Kandidat
│   └── PresenterJadwalInterview.php  # Implementasi Presenter Jadwal Interview
└── template/                         # Template HTML Murni
    ├── skin.html                     # Template Tabel Daftar Kandidat
    ├── form.html                     # Template Form Tambah/Ubah Kandidat
    ├── skin_jadwal.html              # Template Tabel Daftar Jadwal Interview
    └── form_jadwal.html              # Template Form Tambah/Ubah Jadwal Interview
```

---

## 🔄 Alur Program (Program Flow)

### 1. Menampilkan Daftar Data (Read)
1. Pengguna membuka URL aplikasi (`index.php` untuk Kandidat atau `jadwal.php` untuk Jadwal Interview).
2. File *entry point* menginstansiasi Model dan View, lalu menyuntikkannya ke dalam Presenter (*Dependency Injection*).
3. File *entry point* memanggil method `tampilkanKandidat()` / `tampilkanJadwal()` pada Presenter.
4. Presenter memanggil Model untuk mengambil data dari database.
5. Presenter menghitung jumlah data (`count()`) dan melakukan looping data untuk merakit potongan HTML baris tabel (`<tr>...</tr>`).
6. Presenter menyerahkan potongan HTML baris tabel dan jumlah total data ke View.
7. View mengganti token `{{TABLE_ROWS}}` dan `{{TOTAL_DATA}}` pada template HTML terkait, kemudian mengembalikan HTML utuh ke browser pengguna.

### 2. Menampilkan Form Tambah / Ubah
1. Pengguna mengklik tombol **+ Tambah** (`?screen=add`) atau tombol **Edit** (`?screen=edit&id={id}`).
2. File *entry point* memanggil `tampilkanFormKandidat()` / `tampilkanFormJadwal()` pada Presenter.
3. Jika mode Ubah (*Edit*):
   - Presenter meminta satu data spesifik ke Model berdasarkan `id`.
   - Presenter menyiapkan array `$formData` (dan pada Jadwal Interview, Presenter juga menyiapkan *dropdown* opsi relasi kandidat serta status enum dengan status `selected` yang sesuai).
4. Presenter menyerahkan data tersebut ke View.
5. View menimpa token-token form (seperti `{{NAMA}}`, `{{KANDIDAT_OPTIONS}}`, dll.) dan mengembalikan tampilan formulir ke browser.

### 3. Menyimpan Data (Create / Update / Delete)
1. Form dikirimkan melalui metode HTTP `POST` dengan parameter `action` bernilai `'tambah'`, `'ubah'`, atau `'hapus'`.
2. File *entry point* menangkap data form dari `$_POST` dan meneruskannya ke method Presenter yang sesuai (`tambah...()`, `ubah...()`, atau `hapus...()`).
3. Presenter memerintahkan Model untuk mengeksekusi query database (`INSERT`, `UPDATE`, atau `DELETE`) menggunakan *prepared statement*.
4. Setelah transaksi database selesai, Presenter melakukan *redirect* kembali ke halaman daftar utama (`header("Location: index.php")` atau `header("Location: jadwal.php")`).

---

## 🗄 Desain Database

### Tabel `kandidat`
Menampung informasi pelamar kerja.
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT(11)` | Primary Key, Auto Increment |
| `nama` | `VARCHAR(100)` | Nama lengkap kandidat |
| `posisi` | `VARCHAR(100)` | Posisi yang dilamar |
| `domisili` | `VARCHAR(100)` | Kota tempat tinggal |
| `skorTes` | `INT(11)` | Nilai hasil tes masuk (0 - 100) |
| `pengalamanTahun` | `INT(11)` | Pengalaman kerja dalam hitungan tahun |

### Tabel `jadwal_interview`
Menampung jadwal wawancara yang berelasi dengan kandidat.
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT(11)` | Primary Key, Auto Increment |
| `kandidat_id` | `INT(11)` | **Foreign Key** ke `kandidat(id)` |
| `pewawancara` | `VARCHAR(100)` | Nama pewawancara / interviewer |
| `tanggal` | `VARCHAR(50)` | Tanggal pelaksanaan wawancara |
| `jam` | `VARCHAR(20)` | Waktu pelaksanaan wawancara |
| `ruangan` | `VARCHAR(100)` | Ruang pertemuan / media interview (misal: Zoom/Meet) |
| `status` | `ENUM(...)` | Pilihan status: `'Dijadwalkan'`, `'Selesai'`, `'Dibatalkan'` |

---

## 📸 Dokumentasi Program

Berikut adalah dokumentasi tampilan antarmuka dan rekaman demonstrasi program.


https://github.com/user-attachments/assets/91d351d3-92ca-4905-b545-9b5ac4009484

