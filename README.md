# Website Sekolah Memasak Prima

Aplikasi web untuk mengelola website sekolah memasak dengan fitur admin dashboard menggunakan PHP Native dan Tailwind CSS.

## 🚀 Fitur

- ✅ Autentikasi Multi-Role (Admin, Chef, Author)
- ✅ Manajemen Aktivitas (Workshop, Demo Masak)
- ✅ Manajemen Artikel/Berita
- ✅ Manajemen Kategori
- ✅ Manajemen Pengguna
- ✅ Sistem Pesan Kontak
- ✅ Dashboard Admin dengan statistik
- ✅ Responsive design dengan tema cooking
- ✅ Modern UI dengan efek glass morphism
- ✅ Notifikasi real-time

## 🍳 Struktur Database

### Tabel Utama:
- **User**: Admin, Chef, dan Author dengan bio dan foto profil
- **Activity**: Workshop, demo masak dengan jadwal dan harga
- **NewsArticle**: Artikel dan berita dengan sistem publish
- **Category**: Kategori untuk aktivitas dan artikel
- **SitePage**: Halaman statis seperti About Us
- **ContactSubmission**: Pesan dari form kontak website

## 🛠️ Teknologi

- **Backend**: PHP Native (tanpa framework)
- **Frontend**: HTML, CSS, JavaScript
- **Styling**: Tailwind CSS (CDN) dengan tema cooking (orange/red)
- **Database**: MySQL dengan schema untuk cooking school
- **Server**: Apache/Nginx dengan PHP
- **Containerization**: Docker (opsional)

## 📋 Prerequisites

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web server (Apache/Nginx)
- Browser modern

## 🚀 Quick Start

### 1. Clone Repository
```bash
git clone <repository-url>
cd BNSP
```

### 2. Setup Database
1. Import file `table_schema.sql` ke database MySQL Anda
2. Update konfigurasi database di `controller/db_connection.php`

### 3. Jalankan Aplikasi

#### Menggunakan PHP Built-in Server
```bash
php -S localhost:8000
```

#### Menggunakan Docker (Opsional)
```bash
docker-compose up -d
```

### 4. Akses Aplikasi
Buka browser dan akses: `http://localhost:8000`

## 📁 Struktur Project

```
BNSP/
├── assets/
│   ├── css/
│   │   └── custom.css          # Custom CSS styles (cooking theme)
│   └── js/
│       └── utils.js            # JavaScript utilities
├── controller/
│   ├── activities_crud.php     # Activities CRUD operations  
│   ├── articles_crud.php       # Articles CRUD operations
│   ├── categories_crud.php     # Categories CRUD operations
│   ├── contacts_crud.php       # Contacts CRUD operations
│   ├── users_crud.php          # Users CRUD operations
│   ├── contact_submit.php      # Landing page contact form
│   ├── db_connection.php       # Database connection
│   ├── get_options.php         # Get dropdown options for forms
│   ├── get_stats.php           # Get dashboard statistics
│   ├── login_process.php       # Login processing
│   ├── logout.php              # Logout processing
│   └── register_process.php    # Registration processing
├── view/
│   ├── layout.php              # Main layout template (cooking theme)
│   ├── login.php               # Login page untuk admin
│   ├── register.php            # Registration page (Chef/Author)
│   └── dashboard-cooking.php   # Main admin dashboard
├── docker-compose.yml          # Docker configuration
├── Dockerfile                  # Docker image
├── index.html                  # Entry point
├── init-db.sh                  # Database initialization script
└── table_schema.sql            # Database schema
```

## 🎨 Tailwind CSS Setup

### CDN Setup (Sudah Terpasang)
Aplikasi ini menggunakan Tailwind CSS via CDN yang sudah terpasang di layout template. Tidak perlu setup tambahan atau build process.

**Keunggulan CDN:**
- ✅ Tidak perlu Node.js atau npm
- ✅ Tidak perlu build process  
- ✅ Langsung bisa digunakan
- ✅ Selalu up-to-date
- ✅ Fast loading dari CDN

## 🔧 Konfigurasi

### Database Configuration
Update file `controller/db_connection.php`:
```php
$host = 'localhost';
$dbname = 'nama_database';
$username = 'username_db';
$password = 'password_db';
```

### Tailwind Configuration
File `tailwind.config.js` berisi konfigurasi custom untuk:
- Warna tema
- Animasi custom
- Typography
- Komponen custom

## 🎯 Penggunaan

### 1. Register/Login
- Akses halaman utama
- Pilih "Daftar" untuk membuat akun baru
- Atau "Masuk" jika sudah punya akun

### 2. Dashboard
- Lihat statistik sekolah memasak
- Kelola aktivitas workshop dan demo
- Kelola artikel dan berita
- Kelola pengguna dan kategori
- Baca pesan kontak dari pengunjung

### 3. CRUD Operations
- **Create**: Tambah aktivitas, artikel, kategori, pengguna baru
- **Read**: Data ditampilkan di dashboard dengan tab navigation
- **Update**: Edit data yang sudah ada
- **Delete**: Hapus data yang tidak diperlukan

## 🎨 Customization

### Mengubah Tema Warna
Edit file `view/layout.php` di bagian Tailwind config:
```javascript
tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: {
                    500: '#your-color',
                    600: '#your-darker-color',
                }
            }
        }
    }
}
```

### Menambah Komponen CSS Custom
Edit file `assets/css/custom.css` untuk menambah styling custom.

### Mengubah Layout
File `view/layout.php` adalah template utama yang digunakan semua halaman.

## 🚨 Troubleshooting

### Error Database Connection
1. Pastikan MySQL service berjalan
2. Periksa konfigurasi di `controller/db_connection.php`
3. Pastikan database dan tabel sudah dibuat

### Tailwind CSS Tidak Muncul
1. Periksa koneksi internet (untuk CDN)
2. Pastikan path file CSS benar
3. Buka developer tools untuk melihat error

### Permission Error
```bash
chmod -R 755 /path/to/project
```

## 📚 Resources

- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [PHP Manual](https://www.php.net/manual/)
- [MySQL Documentation](https://dev.mysql.com/doc/)

## 🤝 Contributing

1. Fork repository
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 License

Project ini menggunakan [MIT License](LICENSE).

## 👨‍💻 Author

Developed with ❤️ for BNSP Certification

---

**Happy Coding!** 🚀
# bnsp-pvp-native
# bnsp-pvp-native
