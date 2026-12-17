# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# TABIK PUN – Catatan Bukti Inspeksi & Penyimpanan Unik

**Project:** TABIK PUN Website Remake  
**Version:** 1.1  
**Platform:** Web Application  
**Organization:** BPOM  
**Architecture:** MVC  

## 1. Project Overview

### 1.1 Latar Belakang

TABIK PUN merupakan portal internal yang berfungsi sebagai pusat penyimpanan dan akses tautan Google Spreadsheet berisi data inspeksi, pengawasan, pemeriksaan, serta dokumentasi kegiatan berdasarkan kategori dan program kerja.

Saat ini TABIK PUN masih menggunakan Google Sites sehingga memiliki keterbatasan dalam pengelolaan autentikasi, kontrol akses, administrasi akun, dan fleksibilitas desain.

Diperlukan remake menjadi aplikasi web mandiri dengan tampilan lebih modern, profesional, responsif, serta memiliki sistem autentikasi dan keamanan yang lebih baik.

### 1.2 Tujuan

1. Memindahkan website TABIK PUN dari Google Sites ke aplikasi web mandiri.
2. Mempertahankan 100% konten, navigasi, struktur halaman, dan tautan website lama.
3. Memperbarui UI/UX tanpa mengubah fungsi utama aplikasi.
4. Menerapkan autentikasi dan pembatasan akses pengguna.
5. Menyediakan dashboard administrator untuk mengelola akun.
6. Meningkatkan keamanan aplikasi melalui authentication, authorization, dan session management.

### 1.3 Prinsip Utama

Project ini merupakan REMAKE, bukan pengembangan sistem bisnis baru.

Seluruh konten, kategori, submenu, gambar, deskripsi, QR Code, dan link spreadsheet harus mengikuti website asli. Tidak boleh mengarang, menghilangkan, atau mengganti konten tanpa dasar.

---

## 2. Technology Stack

| Komponen | Teknologi |
|---|---|
| Framework | CodeIgniter 3 |
| Backend | PHP 7.4 |
| Frontend | HTML5, CSS3, Bootstrap |
| JavaScript | JavaScript, jQuery |
| Database | MySQL |
| Web Server | Apache / XAMPP |
| Architecture | MVC |
| Database Driver | MySQLi |

**Ketentuan:** Jangan menggunakan Laravel, CodeIgniter 4, React, Vue, atau framework lain. Pertahankan kompatibilitas dengan PHP 7.4.

Catatan: PHP 7.4 dan CI3 merupakan teknologi legacy. Deployment wajib memperhatikan pembatasan akses server, HTTPS, dan mitigasi risiko keamanan.

---

## 3. User Roles & Permissions

Aplikasi memiliki dua role.

### 3.1 User

- Login dan logout.
- Mengakses seluruh halaman TABIK PUN.
- Melihat informasi setiap kategori.
- Membuka tautan Google Spreadsheet.
- Mengakses seluruh navigasi yang tersedia.

User tidak memiliki akses ke dashboard administrasi maupun pengelolaan akun.

### 3.2 Admin

Memiliki seluruh hak akses User ditambah:

- Mengakses dashboard admin.
- Melihat statistik akun.
- Melihat daftar pengguna.
- Menambahkan akun.
- Mengubah informasi pengguna.
- Mengubah role pengguna.
- Mengaktifkan dan menonaktifkan akun.
- Melakukan reset password.
- Menghapus akun.
- Melihat riwayat aktivitas autentikasi dan administrasi.

**Batasan:** Admin hanya mengelola akun pengguna. Pengelolaan konten dan link spreadsheet melalui dashboard tidak termasuk scope pengembangan.

---

## 4. Information Architecture

Pertahankan struktur navigasi website lama sebagai berikut.

### 4.1 Menu Utama

**A. Home**

Halaman utama dan informasi pengantar TABIK PUN.

**B. Renlak**

Halaman informasi dan tautan Renlak.

**C. Bisnis Proses**

- Sarana Distribusi
  - Sarprod MD
  - Sarprod OBA
  - Sarprod Kosmetik
- Sampling, Uji & Monev TMS
  - Iklan
- SPPG
  - Tembakau/Rokok Elektronik
  - Cesium-137
  - TL Pengaduan Konsumen
  - DAK
- IKU TL

**D. Competency & Innovation**

Halaman informasi Competency & Innovation.

**E. Program Review**

- Money Bulanan
- System Audit
- Document Review
- Management Review

Catatan: Nama dan susunan menu mengikuti screenshot website lama. Lakukan validasi dengan Google Sites asli sebelum migrasi final.

### 4.2 Navigation Requirements

- Sidebar dengan navigasi bertingkat.
- Submenu menggunakan accordion.
- Active state pada halaman yang sedang dibuka.
- Sidebar dapat di-collapse pada desktop.
- Mobile menggunakan off-canvas navigation.
- Breadcrumb untuk menunjukkan posisi halaman.
- Navigasi konsisten di seluruh halaman.

---

## 5. Functional Requirements

### 5.1 Authentication

**FR-01 Login**
- Login menggunakan username dan password.
- Memvalidasi kredensial serta status akun.
- Login hanya tersedia bagi akun yang dibuat admin.
- Tidak menyediakan registrasi publik.
- Pesan kesalahan login tidak membocorkan keberadaan username.

**FR-02 Session**
- Menggunakan session CodeIgniter 3.
- Regenerasi session ID setelah login.
- Session timeout berdasarkan waktu tidak aktif.
- Validasi autentikasi pada setiap halaman internal.
- Akun yang dinonaktifkan tidak boleh mempertahankan akses.

**FR-03 Logout**
- Menghapus session.
- Mengarahkan pengguna ke halaman login.
- Mencegah akses kembali menggunakan session yang telah berakhir.

### 5.2 Admin Dashboard

**FR-04 Dashboard**

Menampilkan ringkasan:
- Total pengguna.
- Total akun aktif.
- Total akun nonaktif.
- Total administrator.
- Aktivitas login terbaru.

Dashboard harus sederhana dan berorientasi pada kebutuhan administrasi, bukan dipenuhi visualisasi yang tidak diperlukan.

### 5.3 User Management

**FR-05 Daftar Pengguna**

Menampilkan:
- Nama lengkap.
- Username.
- Role.
- Status akun.
- Tanggal pembuatan.
- Terakhir login.
- Aksi.

Fitur pencarian, filter role, filter status, pagination, dan detail pengguna.

**FR-06 Tambah Pengguna**

Field:
- Nama lengkap.
- Username.
- Password.
- Konfirmasi password.
- Role.
- Status akun.

Username harus unik dan seluruh input divalidasi.

**FR-07 Edit Pengguna**

Admin dapat mengubah nama, username, role, dan status akun.

**FR-08 Reset Password**

Admin dapat mengatur password baru. Password lama tidak boleh ditampilkan dan seluruh password wajib disimpan dalam bentuk hash.

**FR-09 Status Akun**

Admin dapat mengaktifkan atau menonaktifkan akun. Akun nonaktif tidak dapat login.

**FR-10 Hapus Pengguna**

Penghapusan harus melalui konfirmasi. Admin tidak boleh menghapus atau menonaktifkan satu-satunya akun administrator aktif.

### 5.4 Content & Spreadsheet

**FR-11 Home**

Mempertahankan seluruh konten, identitas, gambar, dan informasi dari website lama.

**FR-12 Category Pages**

Setiap menu dan submenu memiliki halaman yang sesuai dengan konten aslinya.

Halaman dapat memuat:
- Judul kategori.
- Deskripsi.
- Link spreadsheet.
- Gambar.
- QR Code.
- Dokumen atau informasi pendukung.

**FR-13 Spreadsheet Access**

- Semua URL spreadsheet harus dipertahankan.
- Link hanya ditampilkan melalui halaman internal setelah login.
- Link dapat dibuka melalui tab baru.
- Tidak menggunakan URL dummy pada migrasi final.

Catatan keamanan: Autentikasi portal tidak otomatis mengamankan Google Spreadsheet. Izin akses dokumen tetap mengikuti pengaturan sharing Google Drive masing-masing.

---

## 6. UI/UX & DESIGN REQUIREMENTS

### 6.1 Design Direction

Gunakan pendekatan **Professional Editorial Enterprise UI**.

Desain harus terlihat seperti portal informasi internal instansi yang dirancang secara profesional, bukan template dashboard generik.

Referensi karakter visual:
- Minimalist enterprise website.
- Editorial information layout.
- Modern government digital portal.
- Clean typography and structured navigation.
- Functional, content-first interface.

### 6.2 Visual Identity

Pertahankan identitas TABIK PUN melalui warna magenta/pink dari website lama, tetapi gunakan secara terukur.

Rekomendasi warna:
- Primary Accent: TABIK PUN Magenta.
- Primary Text: Charcoal / Dark Gray.
- Background: Off-white / Light Gray.
- Surface: White.
- Secondary: Muted Gray.
- Status: Green, Amber, Red.

Magenta menjadi aksen identitas, bukan warna dominan pada seluruh komponen.

### 6.3 Anti-AI-Slop Design Rules

WAJIB DIPATUHI:

1. Jangan menggunakan desain dashboard template AI yang generik.
2. Hindari gradient berlebihan, glassmorphism, neon, dan efek dekoratif tidak relevan.
3. Jangan memenuhi dashboard dengan card statistik yang tidak memiliki fungsi.
4. Hindari penggunaan border radius terlalu besar pada semua elemen.
5. Jangan menggunakan shadow tebal pada setiap card.
6. Hindari ikon yang tidak konsisten atau dekoratif.
7. Jangan membuat semua informasi menjadi card; gunakan tabel, section, list, dan typography sesuai kebutuhan.
8. Gunakan spacing dan alignment yang konsisten.
9. Animasi hanya berupa transisi ringan untuk navigasi dan interaksi.
10. Prioritaskan keterbacaan, efisiensi navigasi, dan kemudahan penggunaan.

### 6.4 Layout

**Sidebar**
- Identitas TABIK PUN.
- Navigasi utama dan submenu.
- Accordion.
- Active state yang jelas.
- Collapsible pada desktop.
- Off-canvas pada mobile.

**Topbar**
- Page title.
- Breadcrumb.
- Informasi pengguna.
- Profile dropdown.
- Logout.

**Content Area**
- Lebar konten proporsional.
- Struktur informasi jelas.
- Hindari dekorasi yang mengganggu konten.
- Pertahankan karakter visual website lama melalui identitas warna dan kontennya.

**Login Page**
- Tampilan minimalis dan profesional.
- Branding TABIK PUN.
- Username dan password.
- Password visibility toggle.
- Validasi serta notifikasi login.

### 6.5 Typography & Responsiveness

- Gunakan maksimal dua jenis font.
- Hierarki heading dan body text harus konsisten.
- Hindari penggunaan terlalu banyak ukuran font.
- Mendukung desktop, laptop, tablet, dan smartphone.
- Tidak ada horizontal overflow yang mengganggu.

---

## 7. Security Requirements

Keamanan harus diterapkan di backend, bukan hanya pada tampilan frontend.

| ID | Requirement |
|---|---|
| SEC-01 | Password menggunakan password_hash() dan password_verify(). |
| SEC-02 | Implementasi Role-Based Access Control. |
| SEC-03 | Validasi role pada setiap endpoint admin. |
| SEC-04 | Mengaktifkan CSRF Protection CI3. |
| SEC-05 | Melakukan validasi input dan escaping output untuk mencegah XSS. |
| SEC-06 | Menggunakan Query Builder atau parameterized query untuk mencegah SQL Injection. |
| SEC-07 | Membatasi percobaan login dan menerapkan temporary lockout. |
| SEC-08 | Mengaktifkan session regeneration, timeout, HttpOnly, Secure, dan SameSite Cookie sesuai deployment. |
| SEC-09 | Mencatat login berhasil/gagal serta aktivitas administrasi. |
| SEC-10 | Menggunakan HTTPS pada production dan melindungi file konfigurasi serta kredensial database. |

Seluruh halaman internal wajib memerlukan autentikasi. Penyembunyian menu frontend tidak dianggap sebagai mekanisme keamanan.

---

## 8. Database Design

Database: `tabik_pun`

### 8.1 users

| Field | Type |
|---|---|
| id | INT, Primary Key |
| full_name | VARCHAR(150) |
| username | VARCHAR(100), Unique |
| password | VARCHAR(255) |
| role | ENUM('user','admin') |
| status | ENUM('active','inactive') |
| must_change_password | TINYINT(1) |
| last_login | DATETIME |
| created_at | DATETIME |
| updated_at | DATETIME |

### 8.2 login_attempts

| Field | Type |
|---|---|
| id | INT, Primary Key |
| username | VARCHAR(100) |
| ip_address | VARCHAR(45) |
| status | ENUM('success','failed') |
| attempted_at | DATETIME |

### 8.3 activity_logs

| Field | Type |
|---|---|
| id | INT, Primary Key |
| user_id | INT, Nullable |
| action | VARCHAR(100) |
| description | TEXT |
| ip_address | VARCHAR(45) |
| created_at | DATETIME |

Gunakan InnoDB, index pada kolom pencarian, serta relasi yang mempertahankan histori audit ketika akun dihapus.

---

## 9. Application Structure

Gunakan struktur MVC CodeIgniter 3.

**Controllers**
- Auth.php
- Home.php
- Renlak.php
- BisnisProses.php
- CompetencyInnovation.php
- ProgramReview.php
- admin/Dashboard.php
- admin/Users.php
- admin/ActivityLogs.php

**Models**
- User_model.php
- Auth_model.php
- Login_attempt_model.php
- Activity_log_model.php

**Views**
- layouts/
- auth/
- pages/
- admin/

**Assets**
- css/
- js/
- images/
- vendor/

Ketentuan:
- Gunakan reusable layout.
- Pisahkan controller, model, dan view.
- Hindari query database di view.
- Hindari duplikasi kode.
- Gunakan naming convention konsisten.

---

## 10. Scope of Work

### In Scope
- Remake seluruh website.
- Replikasi konten dan navigasi.
- Migrasi seluruh link spreadsheet.
- Login dan logout.
- Session management.
- Role User dan Admin.
- Dashboard administrasi.
- User management.
- Reset password.
- Audit log.
- Responsive design.
- Security implementation.
- Functional testing.

### Out of Scope
- Pembuatan spreadsheet baru.
- Perubahan isi spreadsheet.
- Input data inspeksi baru.
- Google Sheets API integration.
- Sistem approval.
- Sistem pelaporan baru.
- Registrasi publik.
- Content management system.
- Role tambahan di luar User dan Admin.

---

## 11. Development Phases

| Phase | Aktivitas | Output |
|---|---|---|
| 1 | Audit website Google Sites dan inventarisasi konten | Website Inventory |
| 2 | UI/UX redesign seluruh halaman | Design Prototype |
| 3 | Database, authentication, RBAC, dan user management | Backend |
| 4 | Implementasi frontend seluruh halaman | Web Application |
| 5 | Migrasi konten, gambar, dan spreadsheet links | Content Migration |
| 6 | Functional testing, security testing, deployment | Final Application |

Pengembangan dilakukan bertahap. Jangan langsung membangun seluruh sistem sebelum desain dan struktur konten divalidasi.

---

## 12. Acceptance Criteria

Aplikasi dinyatakan memenuhi requirement apabila:

**Content**
- [ ] Seluruh menu dan submenu tersedia.
- [ ] Seluruh konten sesuai website asli.
- [ ] Seluruh link spreadsheet berfungsi.
- [ ] Tidak ada halaman atau navigasi yang rusak.

**Authentication**
- [ ] Login dan logout berfungsi.
- [ ] Akun nonaktif tidak dapat login.
- [ ] Halaman internal terlindungi.
- [ ] Session timeout berjalan.

**Administration**
- [ ] Admin dapat CRUD akun pengguna.
- [ ] Admin dapat mengatur role dan status.
- [ ] Reset password berfungsi.
- [ ] User tidak dapat mengakses dashboard admin.
- [ ] Aktivitas penting tercatat.

**Security**
- [ ] Password tersimpan dalam hash.
- [ ] CSRF, XSS, dan SQL Injection protection diterapkan.
- [ ] Backend memvalidasi seluruh hak akses.
- [ ] Session dikelola dengan aman.

**UI/UX**
- [ ] Desain profesional dan konsisten.
- [ ] Tidak menggunakan pola AI-generated dashboard yang generik.
- [ ] Responsive di berbagai perangkat.
- [ ] Navigasi mudah digunakan.
- [ ] Konten mudah dibaca.

---

## 13. Instructions for Antigravity

Sebelum memulai development:

1. Pelajari PRD secara keseluruhan.
2. Audit website TABIK PUN lama dan inventarisasi semua halaman, konten, serta URL spreadsheet.
3. Jangan mengarang konten atau menggunakan data dummy sebagai pengganti konten asli.
4. Buat UI/UX prototype terlebih dahulu sebelum backend.
5. Ikuti technology stack secara konsisten.
6. Pertahankan seluruh fungsi dan navigasi website lama.
7. Terapkan authentication dan authorization di backend.
8. Jangan membuat fitur di luar scope.
9. Gunakan komponen reusable dan struktur MVC.
10. Pastikan setiap tahap diuji sebelum melanjutkan.

**FINAL DEVELOPMENT PRIORITIES**

1. CONTENT PRESERVATION – Seluruh konten dan link asli harus tetap tersedia.
2. DESIGN QUALITY – Tampilan harus profesional, berkarakter, clean, dan bebas dari desain AI slop.
3. SECURITY – Autentikasi, otorisasi, manajemen akun, dan perlindungan aplikasi harus berjalan dengan benar.

**Hasil akhir harus terasa seperti versi resmi TABIK PUN yang telah dimodernisasi, bukan website baru yang kehilangan karakter dan struktur aslinya.**