# Laporan UAS Praktikum Interoperabilitas — REST API Merchandise

## Identitas Mahasiswa
* **Nama:** Farrelino Putra Setiawan
* **NIM:** 362558302013
* **Kelas / Prodi:** 2E / Sarjana Terapan Teknologi Rekayasa Perangkat Lunak (TRPL)
* **Institusi:** Politeknik Negeri Banyuwangi
* **Mata Kuliah:** Praktikum Interoperabilitas
* **Dosen Pengampu:** Ahmad Ripaldi

---

## 1. Deskripsi Proyek
Proyek ini merupakan implementasi **RESTful API** berbasis **Laravel** untuk manajemen katalog dan stok *merchandise* (produk, kategori, dan idol). Sistem ini mengimplementasikan standar interoperabilitas aplikasi web modern melalui pertukaran data berformat **JSON**, keamanan berbasis token menggunakan **Laravel Sanctum**, pembatasan hak akses menggunakan **Token Abilities**, operasi **CRUD** dengan validasi relasi database, serta pengujian otomatis menggunakan **Pest PHP** (*Unit Testing* dan *Integration Testing*).

---

## 2. Teknologi yang Digunakan
* **Framework Backend:** Laravel (PHP)
* **Database:** MySQL (Production/Lokal) & SQLite In-Memory (Automated Testing)
* **Authentikasi & Otorisasi:** Laravel Sanctum (`Personal Access Tokens` & `Token Abilities`)
* **Testing Framework:** Pest PHP

---

## 3. Cara Instalasi & Menjalankan Proyek
1. **Clone repositori:**
   git clone [https://github.com/linodefontaine/praktikum-api-main.git](https://github.com/linodefontaine/praktikum-api-main.git)
   cd praktikum-api-main

   ---

## 4. Implementasi Fitur Wajib

### A. Authentikasi (Authentication)
Mekanisme autentikasi dibangun menggunakan **Laravel Sanctum** pada `App\Http\Controllers\AuthController`. Pengguna melakukan registrasi atau login untuk mendapatkan `access_token` bertipe `Bearer` yang wajib dikirimkan pada header HTTP (`Authorization: Bearer <token>`) untuk mengakses seluruh endpoint terproteksi.

| Method | Endpoint | Akses | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | Mendaftarkan akun pengguna baru dan mengembalikan token akses |
| `POST` | `/api/login` | Public | Memverifikasi kredensial pengguna dan mengembalikan token akses |
| `POST` | `/api/logout` | Protected | Mencabut (*revoke*) token akses yang sedang digunakan |
| `GET` | `/api/user` | Protected | Mengambil informasi profil pengguna yang sedang terautentikasi |

### B. Otorisasi (Authorization)
Otorisasi diterapkan menggunakan **Sanctum Token Abilities** dengan mendaftarkan alias middleware `abilities` dan `ability` pada `bootstrap/app.php`, lalu menerapkannya pada grup rute di `routes/api.php`:
* **`ability:products:read`**: Memberikan izin khusus untuk melihat daftar dan detail data produk (`GET`).
* **`ability:products:write`**: Memberikan izin khusus untuk menambahkan, mengubah, dan menghapus data produk (`POST`, `PUT`, `DELETE`).
* **Penanganan Penolakan Akses:**
  * Permintaan tanpa token valid menghasilkan respons **`401 Unauthenticated`**.
  * Permintaan dengan token valid tetapi tidak memiliki *ability* yang dipersyaratkan menghasilkan respons **`403 Forbidden`**.

### C. Operasi CRUD Merchandise (`Products`)
Operasi CRUD dikelola oleh `App\Http\Controllers\ProductController` yang terhubung dengan tabel relasi `categories` (`category_id`) dan `idols` (`idol_id`), serta mendukung fitur pencarian, *pagination*, dan unggah gambar ke disk `public`.

| Method | Endpoint | Ability Wajib | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/products` | `products:read` | Menampilkan daftar produk dengan pagination (10 item/halaman) dan filter `?search=` |
| `GET` | `/api/products/{id}` | `products:read` | Menampilkan detail satu produk berdasarkan ID (`404` jika tidak ditemukan) |
| `POST` | `/api/products` | `products:write` | Menambahkan data produk baru beserta validasi input, relasi, dan file gambar |
| `PUT` | `/api/products/{id}` | `products:write` | Memperbarui data produk dan mengganti file gambar lama di storage jika diunggah ulang |
| `DELETE` | `/api/products/{id}` | `products:write` | Menghapus data produk dari database sekaligus menghapus file gambar terkait |

---

## 5. Pengujian Otomatis (Testing)
Pengujian dilakukan menggunakan **Pest PHP** untuk memastikan keandalan logika internal maupun alur komunikasi antar endpoint API.

### A. Unit Testing (`tests/Unit/ProductUnitTest.php`)
Menguji komponen dan logika model `Product` secara terisolasi tanpa ketergantungan HTTP request maupun database eksternal:
1. **Validasi Struktur Fillable Model:** Memastikan properti `$fillable` pada `App\Models\Product` memuat seluruh kolom yang diizinkan (`name`, `price`, `stock`, `category_id`, `idol_id`, `image`).
2. **Validasi Kalkulasi Nilai Aset Stok:** Memastikan perhitungan nilai total aset produk (`price * stock`) menghasilkan nilai numerik yang akurat.

### B. Integration Testing (`tests/Feature/ProductApiTest.php`)
Menguji integrasi menyeluruh antara routing, middleware autentikasi, middleware otorisasi, controller, validasi, dan operasi database menggunakan trait `RefreshDatabase`:
1. **Registrasi Pengguna:** Menguji `POST /api/register` mengembalikan status `201 Created` dan struktur JSON berisi `access_token`.
2. **Login Pengguna:** Menguji `POST /api/login` mengembalikan status `200 OK` beserta `access_token`.
3. **Proteksi Authentikasi:** Menguji akses `GET /api/products` tanpa token ditolak dengan status `401 Unauthenticated`.
4. **Proteksi Otorisasi:** Menguji akses `POST /api/products` menggunakan token yang hanya memiliki ability `products:read` ditolak dengan status `403 Forbidden`.
5. **Siklus CRUD Lengkap:** Menguji skenario berurutan pembuatan produk (`POST` -> `201`), pembacaan daftar & detail produk (`GET` -> `200`), pembaruan harga/nama produk (`PUT` -> `200`), hingga penghapusan produk (`DELETE` -> `200`) serta verifikasi hilangnya data pada database.

## 6. Pemetaan Bukti Implementasi Syarat UAS & Fitur Tambahan (Client UI)

| Komponen Wajib | Lokasi File Bukti di Repositori | Keterangan Implementasi |
| :--- | :--- | :--- |
| **Authentikasi** | `app/Http/Controllers/AuthController.php`, `routes/api.php` | Implementasi `register()`, `login()`, dan `logout()` menggunakan Laravel Sanctum token (`Bearer`). |
| **Otorisasi** | `bootstrap/app.php`, `routes/api.php`, `app/Http/Controllers/AuthController.php` | Pendaftaran middleware alias `ability` & `abilities` serta pembatasan akses `products:read` dan `products:write`. |
| **CRUD Merchandise** | `app/Http/Controllers/ProductController.php`, `app/Models/Product.php`, `database/migrations/` | Endpoint lengkap `GET`, `POST`, `PUT`, `DELETE` pada `/api/products` beserta relasi `categories` dan `idols`. |
| **Integration Testing** | `tests/Feature/ProductApiTest.php` | Pengujian HTTP end-to-end mencakup Register (`201`), Login (`200`), Unauthenticated (`401`), Forbidden (`403`), dan siklus CRUD. |
| **Unit Testing** | `tests/Unit/ProductUnitTest.php` | Pengujian terisolasi pada model `Product` untuk validasi properti `$fillable` dan kalkulasi nilai aset stok. |

### Hasil Eksekusi `php artisan test`
    PASS  Tests\Unit\ProductUnitTest
    ✓ model product memiliki atribut fillable yang sesuai
    ✓ perhitungan nilai total aset stok produk berjalan akurat

    PASS  Tests\Feature\ProductApiTest
    ✓ user dapat melakukan registrasi dan mendapatkan token
    ✓ user dapat login dan mendapatkan token
    ✓ akses endpoint products tanpa token ditolak (401 Unauthenticated)
    ✓ token dengan ability products:read saja ditolak saat menambah produk (403 Forbidden)
    ✓ user dengan ability lengkap dapat melakukan CRUD merchandise

    Tests:    7 passed (25 assertions)
    Duration: 1.20s