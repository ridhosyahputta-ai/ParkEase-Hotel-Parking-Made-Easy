# ParkEase Hotel — Parking Made Easy

Sistem Manajemen Parkir Hotel berbasis web yang dibangun menggunakan **PHP Native** dan **MySQL** untuk kebutuhan **Uji Kompetensi Keahlian (UKK RPL Paket 2)**. Dirancang dengan estetika *Luxury Hospitality* yang elegan, responsif, dan **100% offline-ready** tanpa ketergantungan CDN eksternal.

---

## Fitur Utama Berdasarkan Role

| Role | Hak Akses & Fitur Utama |
| :--- | :--- |
| **Admin** | - Manajemen data pengguna (`tb_user`) dengan kontrol status aktif/nonaktif<br>- Pengelolaan tarif parkir per jam (`motor`, `mobil`, `lainnya`)<br>- Pengelolaan area parkir hotel & kapasitas slot (`tb_area_parkir`)<br>- Manajemen data kendaraan tamu (`tb_kendaraan`)<br>- Pemantauan dashboard operasional & riwayat log aktivitas sistem (`tb_log_aktivitas`) |
| **Petugas** | - Dashboard ringkasan kapasitas & ketersediaan slot area parkir real-time<br>- Input transaksi kendaraan masuk (kendaraan terdaftar atau registrasi kendaraan baru)<br>- Proses transaksi kendaraan keluar dengan perhitungan durasi & biaya otomatis<br>- Cetak struk bukti pembayaran parkir ukuran thermal (`80mm`) |
| **Owner** | - Rekapitulasi transaksi parkir selesai berdasarkan filter rentang tanggal<br>- Ringkasan total kendaraan keluar dan akumulasi pendapatan parkir<br>- Cetak laporan pendapatan parkir siap print (`window.print()`) |

---

## Sorotan Desain & UX

- **Luxury Hotel Palette**: Mengusung warna dominan **Navy Blue** (`#0f172a`) dan aksen **Gold / Amber** (`#d97706`) yang konsisten di seluruh halaman.
- **Modern Glassmorphism Login**: Halaman autentikasi dengan latar belakang basement parkir full-screen, kartu *Navy Glassmorphism*, *expanding gold underline*, *floating label*, *subtle typing pulse*, serta tombol *quick-fill* untuk demo pengujian.
- **Smooth Fade to Navy Transitions**: Transisi masuk dan keluar halaman (*login* & *logout*) yang halus berbasis CSS `@keyframes` dan JavaScript vanilla murni.
- **100% Offline-Ready**: Seluruh CSS, ikon SVG inline, dan aset gambar tersimpan lokal sehingga berjalan cepat di lingkungan XAMPP lokal.

---

## Tech Stack

- **Backend**: PHP Native (Procedural + MySQLi)
- **Database**: MySQL (`db_parkir`)
- **Frontend**: HTML5, CSS3 (Internal/Modular), JavaScript Vanilla
- **Server Lingkungan**: XAMPP (Apache & MySQL)

---

## Struktur Folder

```text
parkir/
├── admin/
│   ├── area.php                 # CRUD data area parkir & kapasitas
│   ├── header.php               # Layout & proteksi akses role Admin
│   ├── index.php                # Dashboard ringkasan Administrator
│   ├── kendaraan.php            # CRUD data kendaraan tamu
│   ├── log.php                  # Riwayat log aktivitas sistem
│   ├── tarif.php                # CRUD tarif parkir per jam
│   └── user.php                 # CRUD pengguna & manajemen role
├── assets/
│   ├── img/
│   │   └── bg-parkir.jpg        # Gambar latar halaman login
│   └── logout_transition.php    # Shared overlay transisi logout
├── auth/
│   ├── login.php                # Halaman login Navy Glassmorphism
│   ├── logout.php               # Proses penghapusan sesi & log
│   └── proses_login.php         # Validasi kredensial & redirect role
├── owner/
│   ├── header.php               # Layout & proteksi akses role Owner
│   └── index.php                # Laporan rekapitulasi & cetak pendapatan
├── petugas/
│   ├── cetak_struk.php          # Halaman cetak struk thermal 80mm
│   ├── header.php               # Layout & proteksi akses role Petugas
│   ├── index.php                # Dashboard ketersediaan slot & parkir aktif
│   └── transaksi.php            # Proses transaksi masuk & keluar
├── config.php                   # Koneksi database & konfigurasi timezone
├── functions.php                # Middleware cekAkses, catatLog, hitungBiayaParkir
├── index.php                    # Auto-redirect berdasarkan session role
├── .gitignore
└── README.md
```

---

## Panduan Instalasi Lokal

1. **Clone Repository** ke dalam direktori `htdocs/` pada instalasi XAMPP Anda:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/ridhosyahputta-ai/ParkEase-Hotel-Parking-Made-Easy.git parkir
   ```
2. **Import Database**:
   - Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
   - Buat database baru dengan nama `db_parkir`.
   - Import file `db_parkir.sql` ke dalam database `db_parkir`.
3. **Konfigurasi Koneksi Database** (jika diperlukan):
   - Periksa file `config.php` dan sesuaikan `$host`, `$user`, `$pass`, dan `$db` dengan konfigurasi MySQL lokal Anda (default XAMPP: `localhost`, `root`, password kosong, `db_parkir`).
4. **Jalankan Aplikasi**:
   - Pastikan service **Apache** dan **MySQL** aktif di XAMPP Control Panel.
   - Akses aplikasi melalui browser di:
     ```text
     http://localhost/parkir
     ```

---

## Akun Default Pengujian

| Username | Password | Role | Keterangan |
| :--- | :--- | :--- | :--- |
| `admin` | `password` | **Admin** | Akses penuh data master & log aktivitas |
| `petugas` | `password` | **Petugas** | Operasional masuk/keluar & cetak struk |
| `owner` | `password` | **Owner** | Laporan rekapitulasi & cetak pendapatan |

> *Tips: Pada halaman login tersedia tombol **Demo Login** (`admin`, `petugas`, `owner`) untuk mengisi kredensial pengujian secara otomatis.*
