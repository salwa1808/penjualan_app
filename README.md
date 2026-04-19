# 📦 Aplikasi Penjualan (Laravel 8)

Aplikasi sederhana berbasis web untuk mengelola data penjualan menggunakan Laravel 8, PHP, dan MySQL.

---

## 🚀 Fitur

* Tambah data penjualan
* Tampilkan data penjualan
* Edit data penjualan
* Hapus data penjualan
* Perhitungan total penjualan

---

## 🛠️ Teknologi

* PHP 8.x
* Laravel 8
* MySQL
* HTML, CSS

---

## 📂 Struktur Database

Tabel: `penjualans`

| Field       | Tipe Data   |
| ----------- | ----------- |
| id          | bigint (AI) |
| nama_produk | varchar     |
| jumlah      | integer     |
| harga       | decimal     |
| tanggal     | date        |
| created_at  | timestamp   |
| updated_at  | timestamp   |

---

## ⚙️ Cara Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/penjualan-app.git
cd penjualan-app
```

---

### 2. Install Dependency

```bash
composer install
```

---

### 3. Copy File Environment

```bash
cp .env.example .env
```

---

### 4. Konfigurasi Database

Edit file `.env`:

```env
DB_DATABASE=penjualan_db
DB_USERNAME=root
DB_PASSWORD=
```

---

### 5. Generate Key

```bash
php artisan key:generate
```

---

### 6. Migrasi Database

```bash
php artisan migrate
```

---

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka di browser:

```
http://127.0.0.1:8000/penjualan
```

---

## 🌐 Alternatif (XAMPP)

Jika menggunakan XAMPP:

```
http://localhost/penjualan-app/public/penjualan
```

---

## 📸 Tampilan Aplikasi

*(Tambahkan screenshot di sini jika ada)*

---

## 👨‍💻 Author

* Nama: [Isi Nama Kamu]
* NIM: [Isi NIM]
* Kelas: [Isi Kelas]

---

## 📌 Catatan

Aplikasi ini dibuat untuk keperluan pembelajaran CRUD menggunakan Laravel.
