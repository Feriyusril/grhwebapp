# 🚀 GRH Apparel - Panduan Deploy ke cPanel

Aplikasi e-commerce Laravel 11 untuk kaos custom dengan fitur desain DTF dan real-time pricing.

## ✨ Fitur Utama

- 🎨 **Designer Kaos Profesional** dengan Fabric.js
- 💰 **Real-time Pricing** untuk DTF printing
- 🛒 **E-commerce Lengkap** dengan keranjang dan checkout
- 💳 **Integrasi Midtrans** untuk pembayaran
- 📦 **Integrasi RajaOngkir** untuk ongkos kirim
- 👤 **Manajemen User** dengan role admin/customer
- 📱 **Responsive Design** dengan Tailwind CSS + DaisyUI

## 🎯 Deploy Super Mudah (3 Langkah)

### 1. Setup Database

1. Login ke **cPanel** → **MySQL Databases**
2. Buat database baru: `grh_apparel` (atau nama lain)
3. Buat user database dan assign ke database
4. Buka **phpMyAdmin**
5. Import file `database.sql` yang disertakan

### 2. Upload & Extract

1. Buka **File Manager** di cPanel
2. Upload file `grh-apparel.zip` ke folder `public_html`
3. Extract file ZIP
4. Pindahkan semua isi folder hasil extract ke `public_html`

### 3. Konfigurasi Environment

1. Copy file `.env.example.cpanel` menjadi `.env`
2. Edit file `.env` dan sesuaikan:

```env
APP_URL=https://yourdomain.com

# Database (sesuaikan dengan yang dibuat di step 1)
DB_DATABASE=cpanel_user_grhapparel
DB_USERNAME=cpanel_user  
DB_PASSWORD=your_database_password

# Email (opsional, default menggunakan log)
MAIL_FROM_ADDRESS="noreply@yourdomain.com"

# Payment Gateway (isi jika sudah punya akun)
MIDTRANS_SERVER_KEY=your-midtrans-server-key
MIDTRANS_CLIENT_KEY=your-midtrans-client-key

# Shipping API (opsional)
RAJAONGKIR_KEY=your-rajaongkir-api-key
```

**Selesai!** 🎉 Aplikasi sudah bisa diakses di domain Anda.

## 🔐 Login Admin Default

- **Email:** admin@grhapparel.com
- **Password:** Admin123!

⚠️ **PENTING:** Segera ganti password admin setelah login pertama!

## 📁 Struktur Folder

```
public_html/
├── app/                 # Core aplikasi
├── bootstrap/           # Bootstrap Laravel
├── config/             # Konfigurasi
├── database/           # Migrations & seeders
├── public/             # Assets & entry point
│   ├── index.php       # Entry point utama
│   ├── .htaccess       # URL rewriting
│   └── assets/         # Logo & gambar
├── resources/          # Views & assets
├── routes/             # Route definitions
├── storage/            # File storage
├── vendor/             # Dependencies (sudah include)
├── .env                # Environment config
├── .htaccess           # Root redirect
└── database.sql        # Database dump
```

## 🛠️ Troubleshooting

### Jika halaman menampilkan error 500:
1. Pastikan file `.env` sudah dikonfigurasi dengan benar
2. Cek permission folder `storage/` dan `bootstrap/cache/` (755)
3. Pastikan database sudah diimport dengan benar

### Jika gambar tidak muncul:
1. Pastikan folder `public/storage` ada
2. Jika tidak ada, buat symlink manual atau copy folder `storage/app/public` ke `public/storage`

### Jika redirect tidak bekerja:
1. Pastikan file `.htaccess` ada di root dan di folder `public/`
2. Pastikan mod_rewrite aktif di hosting

## 🎨 Kustomisasi Brand

### Logo & Warna
- Upload logo ke `public/assets/logo.png`
- Edit warna di file CSS atau gunakan Tailwind classes
- Warna brand: `#111827` (dark), `#ef4444` (red), `#f5f5f5` (light)

### Konten
- Edit halaman statis melalui admin panel
- Tambah produk dan kategori melalui admin
- Atur pricing rules untuk DTF printing

## 🔧 Konfigurasi Lanjutan

### Email (SMTP)
```env
MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
```

### Payment Gateway Production
```env
MIDTRANS_IS_PRODUCTION=true
MIDTRANS_SERVER_KEY=Mid-server-your-production-key
MIDTRANS_CLIENT_KEY=Mid-client-your-production-key
```

### Queue (untuk hosting yang support)
```env
QUEUE_CONNECTION=database
```
Kemudian jalankan: `php artisan queue:work`

## 📞 Support

Jika mengalami kesulitan:
1. Cek log error di `storage/logs/laravel.log`
2. Pastikan semua requirement PHP terpenuhi (PHP 8.2+)
3. Hubungi support hosting untuk bantuan teknis

## 📄 Lisensi

- **Laravel Framework:** MIT License
- **Tailwind CSS:** MIT License  
- **DaisyUI:** MIT License
- **Fabric.js:** MIT License
- **Font Noto Sans JP:** SIL Open Font License

---

**GRH Apparel** - Solusi E-commerce Kaos Custom Terlengkap 🎨👕
