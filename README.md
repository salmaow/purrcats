purrcats/
│
├── admin/                          # Folder Admin Panel
│   ├── dashboard.php              # Dashboard admin (statistik, kelola kucing)
│   ├── add_cat.php                # Form tambah kucing baru
│   ├── edit_cat.php               # Form edit data kucing
│   ├── delete_cat.php             # Hapus kucing
│   ├── manage_adoptions.php       # Kelola transaksi adopsi
│   └── verify_payment.php         # Verifikasi pembayaran adopter
│
├── user/                           # Folder User Panel
│   ├── dashboard.php              # Dashboard user (transaksi saya)
│   └── adoption_detail.php        # Detail transaksi adopsi
│
├── includes/                       # Folder Components Reusable
│   ├── header.php                 # Header navbar (sudah dibuat)
│   └── footer.php                 # Footer (sudah dibuat)
│
├── uploads/                        # Folder Upload Files
│   ├── cats/                      # Foto kucing
│   │   ├── .htaccess              # Security untuk folder upload
│   │   └── (foto-foto kucing)
│   ├── payments/                  # Bukti pembayaran
│   │   ├── .htaccess
│   │   └── (bukti transfer)
│   └── index.php                  # Prevent directory listing
│
├── assets/                         # Folder Aset Statis
│   ├── css/
│   │   └── style.css              # (Opsional - karena sudah inline)
│   ├── js/
│   │   └── script.js              # (Opsional - untuk interaktivitas)
│   ├── images/
│   │   ├── logo.png
│   │   ├── default-cat.jpg        # Foto default jika foto kucing error
│   │   └── banner.jpg
│   └── fonts/
│       └── (custom fonts jika ada)
│
├── database/                       # Folder Database
│   └── purrcats_db.sql            # File SQL database (sudah dibuat)
│
├── config.php                      # File konfigurasi utama (sudah dibuat)
│
├── index.php                       # Homepage (sudah dibuat)
├── adopsi.php                      # Katalog kucing (sudah dibuat)
├── detail_kucing.php               # Detail produk kucing (sudah dibuat)
├── checkout.php                    # Halaman checkout (sudah dibuat)
│
├── login.php                       # Halaman login
├── register.php                    # Halaman registrasi
├── logout.php                      # Proses logout
├── reset_password.php              # Reset password
│
├── tentang_kami.php                # Halaman tentang kami
├── kontak.php                      # Halaman kontak (opsional)
│
├── .htaccess                       # Apache configuration
├── robots.txt                      # SEO robots
└── README.md                       # Dokumentasi project


📋 PENJELASAN STRUKTUR:

┌─────────────────────────────────────────────────────────────┐
│ FOLDER UTAMA                                                 │
└─────────────────────────────────────────────────────────────┘

/admin/         → Semua file untuk admin panel
                  (kelola kucing, verifikasi transaksi)

/user/          → Dashboard user untuk lihat transaksi mereka

/includes/      → Header & Footer yang reusable
                  (dipanggil di semua halaman)

/uploads/       → Tempat simpan semua file upload
                  - /cats/ untuk foto kucing
                  - /payments/ untuk bukti transfer

/assets/        → Gambar, CSS, JS tambahan
                  (logo, default image, dll)

/database/      → File SQL untuk import database


┌─────────────────────────────────────────────────────────────┐
│ FILE HALAMAN UTAMA (Root)                                    │
└─────────────────────────────────────────────────────────────┘

config.php              → Koneksi DB & fungsi helper
index.php               → Homepage / Landing page
adopsi.php              → Katalog lengkap kucing
detail_kucing.php       → Detail 1 kucing + button checkout
checkout.php            → Form checkout & upload bukti bayar

login.php               → Form login (admin & user)
register.php            → Form registrasi user baru
logout.php              → Proses logout
reset_password.php      → Reset password

tentang_kami.php        → About us page


┌─────────────────────────────────────────────────────────────┐
│ KEAMANAN & BEST PRACTICES                                    │
└─────────────────────────────────────────────────────────────┘

✅ /uploads/ memiliki .htaccess untuk security
✅ Semua input di-sanitize (XSS protection)
✅ Prepared statements (SQL Injection protection)
✅ Session management yang aman
✅ File upload validation
✅ Role-based access control (admin vs user)


┌─────────────────────────────────────────────────────────────┐
│ PERMISSION FOLDER (chmod)                                    │
└─────────────────────────────────────────────────────────────┘

/uploads/           → 755 (writable untuk PHP)
/uploads/cats/      → 755
/uploads/payments/  → 755

Semua file PHP    → 644
Semua folder      → 755


┌─────────────────────────────────────────────────────────────┐
│ FILE YANG SUDAH DIBUAT ✅                                    │
└─────────────────────────────────────────────────────────────┘

✅ database/purrcats_db.sql
✅ config.php
✅ includes/header.php
✅ includes/footer.php
✅ index.php
✅ adopsi.php
✅ detail_kucing.php
✅ checkout.php


┌─────────────────────────────────────────────────────────────┐
│ FILE YANG AKAN DIBUAT SELANJUTNYA 🔜                        │
└─────────────────────────────────────────────────────────────┘

🔜 login.php
🔜 register.php
🔜 logout.php
🔜 reset_password.php

🔜 user/dashboard.php
🔜 user/adoption_detail.php

🔜 admin/dashboard.php
🔜 admin/add_cat.php
🔜 admin/edit_cat.php
🔜 admin/delete_cat.php
🔜 admin/manage_adoptions.php
🔜 admin/verify_payment.php

🔜 tentang_kami.php

🔜 uploads/.htaccess (security)
🔜 .htaccess (routing)


┌─────────────────────────────────────────────────────────────┐
│ CARA SETUP PROJECT                                           │
└─────────────────────────────────────────────────────────────┘

1. Extract/copy folder 'purrcats' ke htdocs/www
2. Import database/purrcats_db.sql ke phpMyAdmin
3. Sesuaikan config.php (DB_HOST, DB_USER, DB_PASS)
4. Buat folder uploads/ dan set permission 755
5. Akses http://localhost/purrcats/
6. Login admin: admin / admin123
7. Login user: salma_adopter / user123




# =============================================
# FILE: README.md
# Dokumentasi project
# =============================================
# 🐾 Purrcats E-Commerce - Adopsi Kucing dengan Mahar Komitmen

Platform e-commerce adopsi kucing pertama di Indonesia yang menggunakan sistem mahar (Rp 100.000 - Rp 500.000) sebagai bentuk komitmen dan tanggung jawab adopter.

## 🚀 Fitur Utama

### Untuk User/Adopter:
- ✅ Katalog kucing lengkap dengan filter
- ✅ Detail informasi & cerita rescue setiap kucing
- ✅ Sistem checkout yang mudah
- ✅ Upload bukti pembayaran
- ✅ Dashboard untuk tracking transaksi
- ✅ Konsultasi gratis selamanya

### Untuk Admin:
- ✅ Dashboard dengan statistik lengkap
- ✅ Kelola kucing (CRUD)
- ✅ Verifikasi pembayaran adopter
- ✅ Kelola semua transaksi
- ✅ Update status kucing (available/reserved/adopted)

## 📦 Teknologi

- **Backend:** PHP 7.4+ dengan PDO
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Server:** Apache with mod_rewrite

## 🛠️ Cara Install

### 1. Requirements
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache dengan mod_rewrite enabled
- Extension PHP: PDO, pdo_mysql, gd

### 2. Installation Steps

```bash
# 1. Clone atau download project
git clone https://github.com/yourrepo/purrcats.git
# atau extract ZIP file

# 2. Pindahkan ke htdocs (XAMPP) atau www (WAMP)
mv purrcats /path/to/htdocs/

# 3. Buat database
mysql -u root -p
CREATE DATABASE purrcats_db;
exit;

# 4. Import database
mysql -u root -p purrcats_db < database/purrcats_db.sql

# 5. Konfigurasi database
# Edit file config.php:
# - DB_HOST (default: localhost)
# - DB_USER (default: root)
# - DB_PASS (default: '')
# - DB_NAME (default: purrcats_db)

# 6. Set permission untuk uploads folder
chmod -R 755 uploads/
chmod -R 755 uploads/cats/
chmod -R 755 uploads/payments/

# 7. Akses website
http://localhost/purrcats/
```

## 🔐 Default Login

### Admin
- **Username:** admin
- **Password:** admin123

### User (untuk testing)
- **Username:** salma_adopter
- **Password:** user123

**⚠️ PENTING:** Ubah password default setelah instalasi!

## 📁 Struktur Folder

```
purrcats/
├── admin/              # Admin panel
├── user/               # User dashboard
├── includes/           # Reusable components (header, footer)
├── uploads/            # File uploads (cats, payments)
├── assets/             # Static assets (images, css, js)
├── database/           # SQL files
├── config.php          # Main configuration
├── index.php           # Homepage
├── adopsi.php          # Catalog page
├── detail_kucing.php   # Product detail
├── checkout.php        # Checkout process
├── login.php           # Login page
├── register.php        # Register page
└── tentang_kami.php    # About page
```

## 🔧 Konfigurasi

### Database Configuration (config.php)
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'purrcats_db');
```

### Upload Configuration
- Max file size: 5MB
- Allowed formats: JPG, JPEG, PNG, GIF
- Upload path: uploads/cats/ dan uploads/payments/

## 🛡️ Security Features

- ✅ SQL Injection protection (Prepared Statements)
- ✅ XSS protection (Input sanitization)
- ✅ CSRF protection (Session-based)
- ✅ File upload validation
- ✅ Password hashing (bcrypt)
- ✅ Role-based access control
- ✅ Secure folder permissions

## 📱 Responsive Design

Website sudah responsive dan bisa diakses dari:
- 💻 Desktop
- 📱 Mobile
- 📱 Tablet

## 🐛 Troubleshooting

### Error: "Database connection failed"
- Pastikan MySQL sudah running
- Cek konfigurasi database di config.php
- Pastikan database purrcats_db sudah dibuat

### Error: "Permission denied" saat upload
```bash
chmod -R 755 uploads/
```

### Error: "Headers already sent"
- Pastikan tidak ada output sebelum session_start()
- Cek file config.php tidak ada spasi/newline di awal

### Error: ".htaccess tidak work"
- Enable mod_rewrite di Apache
- Cek AllowOverride di httpd.conf

## 📞 Support

Jika ada pertanyaan atau masalah:
- 📧 Email: admin@purrcats.com
- 📱 WhatsApp: +62 812-3456-7890
- 📷 Instagram: @purrcats.id

## 📄 License

Copyright © 2024 Purrcats. All rights reserved.

## 👨‍💻 Developer

Developed with 🧡 for rescue cats in Indonesia

---

**Made with ❤️ by Purrcats Team**