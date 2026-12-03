# 🎓 Univents — Sistem Informasi Acara Kampus Terintegrasi

**Tema:** Sistem Informasi Manajemen Kegiatan Kampus & Ticketing Digital

---

## 📖 Deskripsi Aplikasi

Selama ini, informasi kegiatan kampus sering tersebar di berbagai media sosial dan grup chat sehingga mahasiswa sulit memantau jadwal, sementara organisasi penyelenggara masih membutuhkan alur publikasi, pendataan, pembayaran, dan presensi yang lebih terpusat. Univents hadir sebagai aplikasi web berbasis Laravel dan PostgreSQL yang menyatukan seluruh proses tersebut untuk tiga peran utama: Mahasiswa, Penyelenggara (Organisasi), dan Admin.   Melalui Univents, mahasiswa dapat mencari dan memfilter acara, menyimpan acara favorit, mendaftar sesuai kuota, mengunggah bukti bayar untuk acara berbayar, mendapatkan E-Ticket ber-QR code hingga E-Sertifikat, serta memberi ulasan. Sementara itu, organisasi dapat mengelola acara, memverifikasi pembayaran, mencatat kehadiran hari-H, dan mengekspor laporan transaksi, sedangkan Admin memvalidasi pengajuan acara, mengelola kategori dan pengguna, serta memantau transaksi secara menyeluruh.   

---

## ✨ Daftar Fitur

### 👨‍🎓 Mahasiswa
* Registrasi akun (Nama, NPM, Program Studi, Semester, Email), login, serta pembaruan profil dan kata sandi
* Pencarian acara berdasarkan kata kunci dan filter kategori serta penyimpanan acara favorit (Event Tersimpan)
* Pendaftaran acara dengan pengecekan kuota dan pencegahan pendaftaran ganda
* Alur pembayaran acara berbayar (invoice, unggah bukti transfer, dan pemantauan status pembayaran)
* Pengunduhan E-Ticket ber-QR Code (PDF) dan E-Sertifikat setelah kehadiran terverifikasi
* Pemberian rating dan ulasan acara serta notifikasi status pendaftaran dan pembayaran

### 🏛️ Penyelenggara (Organisasi / Ormawa)
* Dashboard ringkasan statistik acara dan jumlah pendaftar
* Manajemen acara (CRUD), pengaturan kuota, konfigurasi tiket gratis/berbayar, dan pengajuan validasi ke Admin
* Verifikasi bukti pembayaran peserta (Approve/Reject) dan ekspor laporan transaksi ke Excel
* Presensi peserta hari-H menggunakan kode QR/tiket unik serta rekap ulasan peserta

### 🛡️ Administrator
* Validasi pengajuan acara dari organisasi (persetujuan atau penolakan beserta alasan)
* Monitoring transaksi global dan ekspor laporan transaksi ke Excel/CSV
* Pengelolaan master kategori acara serta pengelolaan status keaktifan akun pengguna

---

## 🏗️ Struktur Folder (Pola Arsitektur MVC)

```text
univents/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── Admin/
│   │   │   ├── Organization/
│   │   │   └── Student/
│   │   └── Middleware/
│   └── Models/
│       ├── User.php
│       ├── Organization.php
│       ├── Category.php
│       ├── Event.php
│       ├── Registration.php
│       ├── Payment.php
│       ├── Ticket.php
│       ├── Certificate.php
│       ├── EventReview.php
│       ├── Notification.php
│       └── History.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── admin/
│       ├── organization/
│       ├── student/
│       └── welcome.blade.php
├── routes/
│   └── web.php
├── .env.example
├── composer.json
├── package.json
└── README.md
