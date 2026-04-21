<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/TailwindCSS-4.0-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="TailwindCSS">
  <img src="https://img.shields.io/badge/PWA-Progressive%20Web%20App-5A0FC8?style=for-the-badge&logo=pwa&logoColor=white" alt="PWA">
</p>

<h1 align="center">Galeri Sekolah Digital</h1>
<p align="center">
  <strong>Platform Galeri Digital Modern untuk Institusi Pendidikan</strong><br>
  Dibangun dengan Laravel 12, Teknologi PWA, dan Fitur AI-Powered
</p>

<p align="center">
  <a href="#demo">Demo</a> |
  <a href="#fitur">Fitur</a> |
  <a href="#teknologi">Teknologi</a> |
  <a href="#instalasi">Instalasi</a> |
  <a href="#kontak">Kontak</a>
</p>

---

## Tentang Proyek Ini

**Galeri Sekolah Digital** adalah aplikasi web komprehensif yang dirancang khusus untuk institusi pendidikan dalam mengelola, menampilkan, dan mengarsipkan konten digital mereka. Platform ini mendemonstrasikan kemampuan pengembangan web modern dengan fitur enterprise-grade termasuk teknologi Progressive Web App (PWA), asisten chatbot AI, analitik real-time, dan sistem multi-role pengguna.

### Fitur Utama
- **Arsitektur Enterprise-Ready** dibangun dengan Laravel 12
- **Progressive Web App** dengan kemampuan offline
- **AI Chatbot** untuk bantuan pengguna 24/7
- **Dashboard Analitik Real-Time** untuk monitoring performa
- **Sistem Multi-Role** dengan perizinan granular
- **Desain Responsif** dioptimasi untuk semua perangkat

---

## Demo

### **Live Demo Video**
[![Watch Demo Video](https://img.shields.io/badge/Watch%20Demo-Video-red?style=for-the-badge&logo=youtube&logoColor=white)](https://drive.google.com/drive/folders/10P9y0LiNrU8sXYv23nHS6wu3sY4rlkVV?usp=sharing)

*Klik badge di atas untuk menonton video demo lengkap yang menampilkan semua fitur*

### **Screenshot**

#### Tampilan Galeri
![Gallery](https://raw.githubusercontent.com/Muhammadawali1/galeri-sekolah/main/public/foto/Gallery.png)

#### Dashboard Analitik
![Analytics](https://raw.githubusercontent.com/Muhammadawali1/galeri-sekolah/main/public/foto/Analytics.png)

#### PWA Mobile
![PWA](https://raw.githubusercontent.com/Muhammadawali1/galeri-sekolah/main/public/foto/Pwa.png)

---

## Fitur

### **Fitur Inti**
- **Sistem Galeri Interaktif** dengan fungsi like, comment, dan download
- **Manajemen Pengguna Multi-Role** (Admin, User, Guest)
- **Progressive Web App** dengan kemampuan install dan offline
- **Asisten AI Chatbot** untuk dukungan pengguna 24/7
- **Dashboard Analitik Real-Time** dengan insight pengunjung
- **Desain Responsif** dioptimasi untuk mobile dan desktop
- **Mode Gelap** untuk pengalaman pengguna yang lebih baik

### **Fitur Lanjutan**
- **Manajemen Konten** untuk foto, profil guru, kegiatan ekstrakurikuler
- **Sistem Informasi Sekolah** dengan pengumuman dan update
- **Manajemen Kontak** dengan penanganan pesan
- **Upload File** dengan penyimpanan dan delivery yang dioptimasi
- **Fungsi Pencarian & Filter** untuk penemuan konten yang mudah
- **Kemampuan Berbagi Sosial** untuk promosi konten

### **Fitur Teknis**
- **Arsitektur RESTful API**
- **Migrasi Database** dengan kontrol versi
- **Autentikasi & Autorisasi** dengan Laravel Sanctum
- **Sistem Caching** untuk optimasi performa
- **Penanganan Error** dan logging
- **Fitur Keamanan** (CSRF, XSS protection, validasi input)

---

## Teknologi

### **Backend**
- **Framework**: Laravel 12.0
- **Bahasa**: PHP 8.2+
- **Database**: MySQL 8.0
- **Autentikasi**: Laravel Sanctum
- **Package Management**: Composer
- **Testing**: PHPUnit

### **Frontend**
- **CSS Framework**: TailwindCSS 4.0
- **Build Tool**: Vite 7.0.4
- **JavaScript**: ES6+ dengan Axios
- **PWA**: Laravel PWA Package
- **Icons**: Font Awesome 6.4.0

### **Alat Pengembangan**
- **Environment**: Laravel Sail (Docker)
- **Code Formatting**: Laravel Pint
- **Log Management**: Laravel Pail
- **Testing**: PHPUnit dengan Faker
- **Version Control**: Git

---

## Instalasi

### **Prasyarat**
- PHP 8.2 atau lebih tinggi
- Composer
- MySQL 8.0 atau MariaDB
- Node.js 18+ (untuk aset frontend)
- Git

### **Instalasi Langkah-demi-Langkah**

1. **Clone repository**
   ```bash
   git clone https://github.com/usernamekamu/galeri-sekolah-digital.git
   cd galeri-sekolah-digital
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database**
   ```bash
   # Edit file .env dengan kredensial database kamu
   DB_DATABASE=galeri_sekolah
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Build aset frontend**
   ```bash
   npm run build
   ```

7. **Start server development**
   ```bash
   php artisan serve
   # Atau gunakan environment development
   composer run dev
   ```

### **Kredensial Login Default**
- **Admin**: `admin@example.com` / `password`
- **User**: `user@example.com` / `password`

---

## Struktur Proyek

```
galeri-sekolah/
|
|--- app/
|   |--- Http/Controllers/
|   |   |--- Web/              # Controllers untuk user
|   |   |--- Admin/            # Controllers untuk admin
|   |   |--- Api/              # Endpoints API
|   |--- Models/               # Model Eloquent
|   |--- Services/             # Logika bisnis
|
|--- resources/views/
|   |--- layouts/             # Template master
|   |--- guest/               # Halaman publik
|   |--- user/                # Halaman user terautentikasi
|   |--- admin/               # Dashboard admin
|   |--- components/          # Komponen reusable
|
|--- database/
|   |--- migrations/          # Schema database
|   |--- seeders/             # Data sampel
|
|--- public/
|   |--- storage/             # File yang diupload
|   |--- manifest.json        # Konfigurasi PWA
|   |--- serviceworker.js     # Service worker PWA
|
|--- tests/                   # Suite tes
```

---

## Dokumentasi API

### **Endpoint Autentikasi**
- `POST /login` - Autentikasi pengguna
- `POST /register` - Registrasi pengguna
- `POST /logout` - Logout pengguna

### **Endpoint Galeri**
- `GET /api/photos` - Daftar semua foto
- `POST /api/photos` - Upload foto (admin only)
- `POST /api/photos/{id}/like` - Like/unlike foto
- `POST /api/photos/{id}/comment` - Tambah komentar

### **Endpoint Analitik**
- `GET /api/analytics/visits` - Statistik pengunjung
- `GET /api/analytics/popular` - Konten populer
- `GET /api/analytics/export` - Export data

---

## Kontribusi

Kontribusi sangat welcome! Silakan submit Pull Request. Untuk perubahan besar, buka issue terlebih dahulu untuk diskusi.

### **Panduan Pengembangan**
- Ikuti standar coding PSR-12
- Tulis tes untuk fitur baru
- Update dokumentasi sesuai kebutuhan
- Gunakan conventional commit messages

---

## Performa & Keamanan

### **Fitur Performa**
- **Strategi Caching** dengan Redis
- **Optimasi Gambar** dan lazy loading
- **Optimasi Query Database**
- **Minifikasi Aset** dan kompresi
- **Arsitektur CDN Ready**

### **Fitur Keamanan**
- **Proteksi CSRF** pada semua form
- **Pencegahan XSS** dengan sanitasi input
- **Proteksi SQL Injection** dengan Eloquent ORM
- **Rate Limiting** pada endpoint API
- **Upload File Aman** dengan validasi

---

## Dukungan Browser

- **Chrome** 80+
- **Firefox** 75+
- **Safari** 13+
- **Edge** 80+
- **Mobile Browsers** (iOS Safari, Android Chrome)

---

## Lisensi

Proyek ini dilisensikan under MIT License - lihat file [LICENSE](LICENSE) untuk detail.

---

## Kontak

### **Informasi Developer**
- **Nama**: Muhammad Raihan
- **Email**: muhammadraihan9222@gmail.com
- **Portfolio**: [GitHub Profile](https://github.com/usernamekamu)

### **Link Proyek**
- **Live Demo**: [Coming Soon]
- **Dokumentasi**: [Wiki](https://github.com/usernamekamu/galeri-sekolah-digital/wiki)
- **Issues**: [GitHub Issues](https://github.com/usernamekamu/galeri-sekolah-digital/issues)
- **Discussions**: [GitHub Discussions](https://github.com/usernamekamu/galeri-sekolah-digital/discussions)

### **Hubungi Saya**
- **LinkedIn**: [Profil LinkedIn Kamu]
- **Twitter**: [@usernamekamu]
- **Website**: [Website Pribadi Kamu]

---

## Ucapan Terima Kasih

- **Tim Laravel** untuk framework yang amazing
- **Tim TailwindCSS** untuk CSS framework utility-first
- **Komunitas Open Source** untuk inspirasi dan dukungan

---

<p align="center">
  <strong>Terima kasih telah melihat proyek saya! Jika kamu merasa ini membantu, silakan berikan bintang! </strong> 
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Dibuat%20dengan%20%E2%99%A5%20oleh%20Muhammad%20Raihan-red?style=for-the-badge" alt="Made with love">
</p>
