# Sistem Manajemen Hukum BKK

Sistem Manajemen Permasalahan Hukum untuk PT BPR BKK PURWODADI (Perseroda) yang dibangun menggunakan Laravel.

## Tentang Aplikasi

Aplikasi ini adalah sistem manajemen kasus hukum yang dirancang khusus untuk PT BPR BKK PURWODADI (Perseroda). Sistem ini memungkinkan pengelolaan kasus hukum, dokumentasi, dan tracking status kasus secara terpusat dan terstruktur.

### Fitur Utama

- **Manajemen Kasus Hukum**: CRUD kasus hukum dengan sistem kode unik
- **Kategorisasi Kasus**: Pengelompokan berdasarkan jenis kasus (perdata, pidana, dll)
- **Tracking Status**: Pelacakan status kasus dari awal hingga selesai
- **Manajemen Pihak Terkait**: Pencatatan penggugat, tergugat, dan pihak lainnya
- **Sistem Dokumen**: Upload dan manajemen dokumen kasus
- **Feedback System**: Sistem feedback untuk kasus
- **Dashboard Analytics**: Overview dan statistik kasus
- **User Management**: Manajemen pengguna dengan role-based access
- **Reporting**: Generate laporan kasus dalam berbagai format

### Teknologi

- **Framework**: Laravel 12.x
- **PHP**: 8.2+
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **Database**: MySQL/SQLite
- **Build Tool**: Vite
- **PDF Generation**: DomPDF

## Instalasi

### Persyaratan

- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & NPM
- Database (MySQL/PostgreSQL/SQLite)

### Langkah Instalasi

1. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database setup**
   - Konfigurasi database di file `.env`
   - Jalankan migrasi:
   ```bash
   php artisan migrate --seed
   ```

4. **Build assets**
   ```bash
   npm run build
   ```

## Development

### Menjalankan Development Server

#### Local Development (Localhost)
```bash
# Opsi 1: Menggunakan composer (recommended)
composer run dev

# Opsi 2: Manual
php artisan serve
npm run dev
```

#### Server Network (Akses dari IP lain)
```bash
# Untuk akses dari jaringan lokal, tentukan host dan port
php artisan serve --host=0.0.0.0 --port=8000

# Atau dengan IP spesifik server
php artisan serve --host=192.168.1.100 --port=8000

# Jalankan Vite dengan network access
npm run dev -- --host

# Atau jalankan semua dengan composer
composer run dev
```

**Catatan**: 
- Pastikan firewall mengizinkan akses ke port yang digunakan
- Ganti `192.168.1.100` dengan IP server yang sebenarnya
- Untuk production, gunakan web server seperti Apache atau Nginx

### Database

- **Migrasi**: `php artisan migrate`
- **Seed data**: `php artisan db:seed`
- **Reset database**: `php artisan migrate:fresh --seed`

### Testing

```bash
php artisan test
```

## Struktur Aplikasi

### Models
- `LegalCase`: Model utama untuk kasus hukum
- `CaseType`: Jenis/kategori kasus
- `CaseParty`: Pihak-pihak terkait kasus
- `CaseDocument`: Dokumen-dokumen kasus
- `CaseFeedback`: Feedback kasus
- `CaseStatusLog`: Log perubahan status

### Controllers
- `LegalCaseController`: CRUD kasus hukum
- `DashboardController`: Dashboard dan analytics
- `DocumentController`: Manajemen dokumen
- `ReportController`: Generate laporan
- `AdminController`: Administrasi sistem

### Views
- `layouts/`: Template layout utama
- `legal-cases/`: Views untuk manajemen kasus
- `dashboard.blade.php`: Dashboard utama
- `reports/`: Views untuk laporan

## Konfigurasi Tema BKK

Aplikasi menggunakan custom theme dengan warna korporat BKK:
- **Primary Blue**: #3838A8
- **Gold Yellow**: #FFD700
- **CSS Theme**: `public/css/bkk-theme.css`

## Fitur Keamanan

- Authentication menggunakan Laravel Breeze
- Authorization dengan Policies
- CSRF Protection
- SQL Injection Protection
- XSS Protection

## Deployment

1. **Production build**
   ```bash
   npm run build
   composer install --optimize-autoloader --no-dev
   ```

2. **Cache optimization**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. **Set permissions**
   ```bash
   chmod -R 755 storage
   chmod -R 755 bootstrap/cache
   ```

© 2025 PT BPR BKK PURWODADI (Perseroda)