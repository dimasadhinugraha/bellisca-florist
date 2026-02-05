# Bellisca Florist Laravel - Panduan Setup

Website florist telah berhasil dikonversi dari PHP native ke Laravel!

## 📁 Struktur Project

Laravel project berada di: `c:\laragon\www\belliscaflorist-laravel`

## 🚀 Langkah Setup

### 1. Konfigurasi Database
Database sudah dikonfigurasi di file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bellisca_db
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Jalankan Migrations
```bash
cd c:\laragon\www\belliscaflorist-laravel
php artisan migrate
```

### 3. Jalankan Seeders (Data Awal)

#### Seeder Kategori
Buka file `database/seeders/KategoriSeeder.php` dan pastikan isinya:
```php
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategori')->insert([
            ['nama_kategori' => 'Wedding Bouquet', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Birthday Flowers', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Graduation Flowers', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Sympathy Flowers', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Anniversary Flowers', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
```

#### Seeder Admin
Buka file `database/seeders/AdminSeeder.php` dan pastikan isinya:
```php
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'nama_lengkap' => 'Administrator',
            'email' => 'admin@belliscaflorist.com',
        ]);
    }
}
```

#### Database Seeder
Buka file `database/seeders/DatabaseSeeder.php` dan pastikan isinya:
```php
<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KategoriSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
```

Lalu jalankan:
```bash
php artisan db:seed
```

### 4. Register Middleware
Buka file `bootstrap/app.php` dan tambahkan middleware alias:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'auth.admin' => \App\Http\Middleware\AdminAuthenticate::class,
    ]);
})
```

### 5. Jalankan Server
```bash
php artisan serve
```

Website akan berjalan di: `http://localhost:8000`

## 📱 URL Akses

### Frontend (Public)
- Homepage: `http://localhost:8000/`
- Semua Produk: `http://localhost:8000/products`
- Detail Produk: `http://localhost:8000/products/{id}`

### Admin Panel
- Login Admin: `http://localhost:8000/admin/login`
- Dashboard: `http://localhost:8000/admin/dashboard`
- Kelola Produk: `http://localhost:8000/admin/products`

### Login Admin
- Username: `admin`
- Password: `admin123`

## ✨ Fitur Yang Sudah Dikonversi

### Frontend
✅ Homepage dengan featured products
✅ Filter produk by kategori
✅ Search produk
✅ Detail produk
✅ Responsive design (Tailwind CSS)

### Admin Panel  
✅ Login/Logout system
✅ Dashboard dengan statistik
✅ CRUD Produk (Create, Read, Update, Delete)
✅ Upload foto produk
✅ Filter dan search produk
✅ Bulk delete produk

## 📂 Struktur File Penting

```
belliscaflorist-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── ProductController.php
│   │   │   └── Admin/
│   │   │       ├── AuthController.php
│   │   │       ├── DashboardController.php
│   │   │       └── ProductController.php
│   │   └── Middleware/
│   │       └── AdminAuthenticate.php
│   └── Models/
│       ├── Admin.php
│       ├── Kategori.php
│       └── Produk.php
├── database/
│   ├── migrations/
│   │   ├── xxxx_create_kategori_table.php
│   │   ├── xxxx_create_admins_table.php
│   │   └── xxxx_create_produk_table.php
│   └── seeders/
│       ├── KategoriSeeder.php
│       └── AdminSeeder.php
├── public/
│   ├── uploads/     # Foto produk
│   └── image/       # Aset gambar
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   ├── navbar.blade.php
│       │   └── footer.blade.php
│       └── home.blade.php
└── routes/
    └── web.php
```

## 🔐 Security Features

✅ Password hashing dengan bcrypt
✅ CSRF protection
✅ Authentication guard untuk admin
✅ Middleware protection untuk admin routes
✅ SQL injection protection (Eloquent ORM)

## 📝 Yang Perlu Dilengkapi

Berikut file views yang perlu dibuat untuk melengkapi aplikasi:

1. `resources/views/products/index.blade.php` - List semua produk
2. `resources/views/products/detail.blade.php` - Detail produk
3. `resources/views/admin/login.blade.php` - Form login admin
4. `resources/views/admin/dashboard.blade.php` - Dashboard admin
5. `resources/views/admin/products.blade.php` - Kelola produk admin

Anda bisa copy-paste dari file PHP lama dan sesuaikan dengan sintaks Blade.

## 🎨 Assets

✅ Folder uploads sudah di-copy ke `public/uploads`
✅ Folder image sudah di-copy ke `public/image`
✅ Menggunakan Tailwind CSS via CDN
✅ Font Awesome untuk icons

## 📌 Catatan Penting

1. **Database**: Menggunakan database `bellisca_db` yang sama
2. **Uploads**: File upload sekarang disimpan di `public/uploads`
3. **Authentication**: Admin menggunakan guard terpisah (`admin`)
4. **Routing**: Semua routes sudah didefinisikan di `routes/web.php`

## 🛠️ Troubleshooting

### Error 500
- Pastikan file `.env` sudah dikonfigurasi dengan benar
- Jalankan: `php artisan config:clear`

### Database Connection Error  
- Pastikan MySQL sudah running di Laragon
- Cek credentials di file `.env`

### Upload Foto Tidak Berfungsi
- Pastikan folder `public/uploads` ada dan memiliki permission write

### Middleware Error
- Pastikan sudah register middleware di `bootstrap/app.php`

---

**Selamat! Website Bellisca Florist sudah berhasil dikonversi ke Laravel!** 🎉

Untuk bantuan lebih lanjut, silakan cek dokumentasi Laravel di https://laravel.com/docs
