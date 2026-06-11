# Artikel Blog

Aplikasi web sederhana berbasis PHP dan MySQL untuk pengelolaan artikel blog.

## Identitas

**Nama:** Rahmat Enomoto  
**NIM:** 230605110010

---

## Deskripsi

Artikel Blog merupakan aplikasi berbasis web yang dirancang untuk mengelola artikel secara sederhana. Sistem menyediakan struktur dasar halaman admin dan koneksi database MySQL sebagai fondasi pengembangan fitur manajemen artikel.

---

## Teknologi yang Digunakan

- PHP Native
- MySQL
- HTML5
- CSS3
- XAMPP/Laragon

---

## Struktur Folder

```text
Artikel Blog/
│
├── admin/
│   ├── index.php
│   └── ceklogin.php
│
├── assets/
│   └── style.css
│
├── inc/
│   ├── index.php
│   └── koneksi.php
│
└── README.md
```

---

## Konfigurasi Database

File konfigurasi database berada pada:

```php
inc/koneksi.php
```

Konfigurasi default:

```php
define('DBHOST', 'localhost');
define('DBUSER', 'root');
define('DBPASS', 'root');
define('DBNAME', 'web_artikel');
```

Buat database terlebih dahulu:

```sql
CREATE DATABASE web_artikel;
```

---

## Cara Menjalankan Project

### 1. Clone Repository

```bash
git clone <url-repository>
```

atau ekstrak file ZIP ke folder web server.

### 2. Pindahkan Project

Jika menggunakan XAMPP:

```text
htdocs/
└── Artikel Blog/
```

### 3. Buat Database

Masuk ke phpMyAdmin lalu buat database:

```sql
web_artikel
```

### 4. Sesuaikan Koneksi Database

Edit file:

```text
inc/koneksi.php
```

Jika username atau password MySQL berbeda.

### 5. Jalankan Web Server

Aktifkan:

- Apache
- MySQL

melalui XAMPP atau Laragon.

### 6. Akses Project

```text
http://localhost/Artikel%20Blog
```

atau

```text
http://localhost/Artikel Blog
```

sesuai konfigurasi server.

---

## Fitur Saat Ini

- Struktur dasar aplikasi artikel
- Koneksi database MySQL
- Halaman admin
- Halaman login (template)

---

## Pengembangan Selanjutnya

- Login administrator
- CRUD artikel
- Kategori artikel
- Upload gambar artikel
- Pencarian artikel
- Dashboard admin
- Manajemen pengguna

---

## Lisensi

Project ini dibuat untuk kebutuhan pembelajaran dan pengembangan aplikasi web berbasis PHP.
