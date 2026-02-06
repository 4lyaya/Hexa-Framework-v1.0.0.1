========================================================================
                      🔷 HEXA PHP FRAMEWORK (V1.0) 🔷
========================================================================

Hexa adalah framework PHP modern yang dibangun dengan arsitektur 
MVC (Model-View-Controller) yang ringan, cepat, dan aman. 

Didesain khusus untuk pengembang yang menginginkan kesederhanaan 
seperti Laravel namun dengan performa yang lebih lincah.

------------------------------------------------------------------------
🚀 FITUR UTAMA
------------------------------------------------------------------------
- Custom Router      : URL bersih dan cantik (Clean URL).
- MVC Architecture   : Pemisahan logika, data, dan tampilan.
- Hexa CLI           : Sistem migrasi database otomatis lewat terminal.
- Security Ready     : CSRF Protection & Password Hashing (Bcrypt).
- Resource Folder    : Manajemen Views, CSS, dan JS yang terpusat.
- Environment Support: Konfigurasi aman menggunakan file .env.

------------------------------------------------------------------------
🛠️ INSTALASI & PERSIAPAN
------------------------------------------------------------------------
1. Pastikan folder project berada di server lokal (Laragon/XAMPP).
2. Buka terminal di folder root Hexa, lalu jalankan:
   > composer install
3. Ubah nama file .env.example menjadi .env (atau buat file .env baru).
4. Sesuaikan konfigurasi database di file .env:
   DB_NAME=hexa_db
   DB_USER=root
   DB_PASS=
5. Jalankan migrasi database via terminal:
   > php hexa.php migrate
6. Jalankan server:
   > php -S localhost:8000 -t public

------------------------------------------------------------------------
📂 STRUKTUR DIREKTORI
------------------------------------------------------------------------
/app        : Logika Utama (Controllers & Models).
/core       : Engine Framework (Router, Session, Database, dll).
/database   : File Migrasi SQL (.sql).
/public     : Entry Point (index.php) & Aset Publik (CSS/JS).
/resources  : File Mentah Tampilan (Views) & Aset Pengembangan.
/routes     : Definisi rute aplikasi (web.php).

------------------------------------------------------------------------
📖 CONTOH PENGGUNAAN CEPAT
------------------------------------------------------------------------
1. Membuat Route (routes/web.php):
   $app->get('/home', [HomeController::class, 'index']);

2. Menggunakan View (Controller):
   return $this->render('home', ['nama' => 'Akmal']);

3. Form Keamanan (Views):
   Setiap form POST wajib menyertakan: <?= csrf_field() ?>

------------------------------------------------------------------------
👨‍💻 DEVELOPER
------------------------------------------------------------------------
Nama   : Akmal Raditya Wijaya
Email  : shinobukocho3346@gmail.com
Status : Hexa Version 1.0 (Stable)

------------------------------------------------------------------------
📝 LISENSI
------------------------------------------------------------------------
#### Project ini di bawah lisensi MIT. Silakan dikembangkan dan dimodifikasi.
========================================================================