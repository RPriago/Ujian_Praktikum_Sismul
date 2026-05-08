# 🏀 Sistem Manajemen Sewa Lapangan Basket & Padel

Aplikasi web untuk mengelola data lapangan dan melakukan *tracking* waktu penyewaan secara *real-time* dengan fitur *countdown timer*.

Dikembangkan menggunakan **CodeIgniter 4** dan **Bootstrap 5** sebagai bagian dari ujian praktikum Sistem Multimedia (Sismul).

---

## ✨ Fitur Utama

| Fitur | Keterangan |
|---|---|
| 🔐 Autentikasi Admin | Login dengan session expire otomatis 8 jam |
| 🏟️ Master Data Lapangan | CRUD lengkap dengan upload foto lapangan |
| 📋 Sistem Transaksi | Form penyewaan lapangan basket & padel |
| ⏱️ Live Timer Dashboard | Countdown real-time dengan sinkronisasi PHP & JavaScript serta alert 10 menit sebelum waktu habis |

---

## 🛠️ Teknologi yang Digunakan

- **Framework:** CodeIgniter 4
- **Frontend:** Bootstrap 5
- **Database:** MySQL
- **Bahasa Pemrograman:** PHP 8.1+
- **Server Lokal:** XAMPP

---

## 📦 Instalasi & Setup

> **Prasyarat:** Pastikan sudah menginstal XAMPP, Composer, dan PHP 8.1+.

### 1️⃣ Clone Repository

Buka terminal di folder `htdocs` (atau folder kerja kamu), lalu jalankan:

```bash
git clone https://github.com/USERNAME/NAMA_REPO.git
cd NAMA_REPO
```

Jika folder `vendor/` tidak ikut ter-*clone*, jalankan:

```bash
composer install
```

---

### 2️⃣ Setup Database

1. Jalankan **Apache** dan **MySQL** melalui XAMPP.
2. Buka browser dan akses:

```text
http://localhost/phpmyadmin/
```

3. Buat database baru dengan nama:

```text
db_sismul
```

4. Import file:

```text
database/db_sismul.sql
```

5. Klik tombol **Go** untuk menjalankan import.

---

### 3️⃣ Konfigurasi Environment (.env)

File `.env` tidak di-*push* ke repository demi keamanan.

#### Langkah konfigurasi:

1. Cari file bernama:

```text
env
```

2. Duplikat file tersebut lalu rename menjadi:

```text
.env
```

3. Buka file `.env`, kemudian ubah konfigurasi berikut:

```ini
# Base URL Aplikasi
app.baseURL = 'http://localhost:8080/'

# Timezone
app.appTimezone = 'Asia/Jakarta'

# Database
database.default.hostname = 127.0.0.1
database.default.database = db_sismul
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

4. Hapus tanda `#` pada konfigurasi yang digunakan.
5. Simpan file `.env`.

---

### 4️⃣ Jalankan Aplikasi

Buka terminal di folder project lalu jalankan:

```bash
php spark serve
```

Akses aplikasi melalui browser:

```text
http://localhost:8080/
```

---

## 🔐 Akun Login Default

| Field | Value |
|---|---|
| Username | `admin` |
| Password | `admin123` |

> ⚠️ Disarankan mengganti password setelah login pertama untuk keamanan.

---

## 🎨 Panduan untuk Developer Frontend

Seluruh tampilan UI berada di folder:

```text
app/Views/
```

### Yang dapat dimodifikasi:

- Struktur HTML
- Komponen Bootstrap
- Tampilan halaman

### Menambahkan CSS Kustom

Simpan file CSS di:

```text
public/css/style.css
```

Lalu panggil pada file view:

```html
<link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
```

> ⚠️ Jangan mengubah variabel PHP di dalam `<?= ... ?>` agar data dari database tetap berjalan dengan baik.

---

## 📁 Struktur Folder Penting

```text
├── app/
│   ├── Controllers/    # Logika aplikasi
│   ├── Models/         # Query database
│   └── Views/          # Tampilan UI
│
├── database/
│   └── db_sismul.sql   # File database
│
├── public/
│   ├── css/            # CSS kustom
│   └── uploads/        # Upload foto lapangan
│
└── .env                # Konfigurasi lokal
```

---

## 🚀 Fitur Countdown Timer

Sistem dilengkapi fitur *live countdown timer* yang:

- Berjalan secara *real-time*
- Sinkron antara PHP dan JavaScript
- Memberikan alert 10 menit sebelum waktu sewa habis
- Membantu admin memonitor status penyewaan lapangan

---

## 🤝 Kontribusi

Pull request dan issue sangat terbuka.

Pastikan:

- Aplikasi dapat dijalankan tanpa error
- Database sudah sesuai
- Tidak ada bug sebelum mengajukan PR

---

## 📄 Lisensi

Project ini dibuat untuk kebutuhan pembelajaran dan ujian praktikum Sistem Multimedia.

---

<div align="center">

### 🚀 Selamat Ngoding & Semoga Bermanfaat!

</div>
