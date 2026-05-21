# Limbangan.id - Portal Berita Digital

Portal berita modern untuk masyarakat Limbangan, Garut dengan teknologi Laravel 11.

## Fitur Utama

### Frontend Portal Publik
- ✅ Halaman utama dengan berita terbaru
- ✅ Berita populer/trending
- ✅ Halaman detail berita dengan sharing sosial media
- ✅ Kategori berita
- ✅ Search berita realtime
- ✅ Sistem komentar
- ✅ Halaman tentang dan kontak
- ✅ Responsive design

### Admin Panel
- ✅ Dashboard dengan statistik
- ✅ Manajemen berita (CRUD)
- ✅ Manajemen kategori
- ✅ Manajemen user dengan role
- ✅ Manajemen komentar
- ✅ Upload thumbnail otomatis
- ✅ SEO slug otomatis

### Keamanan
- ✅ Authentication dengan Laravel Breeze
- ✅ CSRF protection
- ✅ Validation form
- ✅ Password hashing
- ✅ Rate limiting login

## Persyaratan Teknis

- PHP 8.3+
- Composer
- Node.js & NPM
- MySQL 8.0+

## Instalasi

### 1. Clone atau Extract Project
```bash
cd limbanganid
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Node Dependencies
```bash
npm install
```

### 4. Konfigurasi Environment
```bash
# Copy .env.example ke .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Konfigurasi Database
Edit file `.env` dan sesuaikan:
```
DB_DATABASE=limbanganid
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Migrasi Database
```bash
# Run migrations
php artisan migrate

# (Optional) Seed data untuk testing
php artisan db:seed
```

### 7. Build Assets
```bash
npm run build
```

Atau untuk development dengan hot reload:
```bash
npm run dev
```

### 8. Jalankan Server
```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

## Penggunaan

### Akses Portal
- **Frontend**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin/dashboard

### Buat User Admin Pertama
```bash
php artisan tinker

# Di dalam tinker console
User::create([
    'name' => 'Admin',
    'email' => 'admin@limbangan.id',
    'password' => bcrypt('password123'),
    'role' => 'admin'
]);
```

Kemudian login dengan email `admin@limbangan.id` dan password `password123`.

## Struktur Database

### Tabel Users
- id, name, email, password, role, timestamps

### Tabel Categories
- id, name, slug, description, timestamps

### Tabel Posts
- id, title, slug, thumbnail, content, category_id, user_id, status, views, timestamps

### Tabel Comments
- id, post_id, name, comment, status, timestamps

## Struktur Folder

```
limbanganid/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Controllers admin panel
│   │   └── Auth/           # Controllers authentication
│   ├── Models/             # Eloquent models
│   └── Providers/          # Service providers
├── database/
│   └── migrations/         # Database migrations
├── resources/
│   ├── views/
│   │   ├── frontend/       # Frontend views
│   │   ├── admin/          # Admin panel views
│   │   ├── auth/           # Authentication views
│   │   └── layouts/        # Layout templates
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php            # Web routes
│   ├── api.php            # API routes
│   └── auth.php           # Auth routes
├── config/                # Configuration files
├── storage/               # File storage
├── public/                # Public assets
└── package.json
```

## Fitur Warna & Desain

### Palet Warna
- **Primary Blue**: #2563EB
- **Dark Blue**: #1E3A8A
- **Light Blue**: #DBEAFE
- **White**: #FFFFFF
- **Gray Text**: #6B7280

### Font
- **Poppins** dari Google Fonts

## Deployment

### Host yang Direkomendasikan
- **VPS**: Ubuntu 22 + Nginx + PHP 8.3 + MySQL 8
- **Shared Hosting**: 
  - Niagahoster
  - Rumahweb
  - IDCloudHost

### Pre-deployment Checklist
```bash
# Optimize untuk production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Compile assets untuk production
npm run build

# Pastikan APP_DEBUG=false di .env
```

## Troubleshooting

### Issue: Database connection error
- Pastikan MySQL service berjalan
- Cek konfigurasi `.env` (DB_HOST, DB_USER, DB_PASSWORD)

### Issue: Storage permission error
```bash
chmod -R 755 storage bootstrap/cache
```

### Issue: Missing dependencies
```bash
# Update composer
composer update

# Update npm
npm update
```

## Support & Dokumentasi

- [Laravel Documentation](https://laravel.com/docs/11.x)
- [Tailwind CSS](https://tailwindcss.com/docs)
- [Alpine.js](https://alpinejs.dev/)

## Lisensi

MIT License

## Kontak

Untuk pertanyaan atau feedback, silakan hubungi:
- Email: redaksi@limbangan.id
- Website: limbangan.id

---

Selamat menggunakan Limbangan.id Portal Berita! 🎉
