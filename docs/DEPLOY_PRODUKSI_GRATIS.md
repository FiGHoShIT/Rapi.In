# Panduan Deploy Produksi Gratis (Rp 0/Bulan) — Rapi.in

Panduan ini membawa aplikasi **Rapi.in** (Laravel 13 + PostgreSQL Neon + Gmail SMTP + Google OAuth + Midtrans) ke internet dengan **HTTPS otomatis** menggunakan **Render.com Free Tier + Docker**.

---

## 1. Pastikan File Rahasia Tidak Ter-push ke GitHub

Sebelum mengunggah proyek ke repositori GitHub (sangat disarankan repositori **Private**):
1. Pastikan file `.env`, `mobile/.env`, dan `database/database.sqlite` **tidak** ter-commit (`.gitignore` sudah mengecualikan `.env`).
2. Jalankan perintah berikut di PowerShell (`D:\Rapi.In`) untuk memeriksa status Git:
   ```powershell
   git status
   ```
   Pastikan `.env` **tidak muncul** di daftar file yang akan di-commit.

---

## 2. Buat `APP_KEY` Baru Khusus Produksi

Jangan pakai ulang `APP_KEY` dari laptop lokal. Buat kunci baru di PowerShell:
```powershell
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan key:generate --show
```
Salin hasilnya (format: `base64:...`) untuk ditempel di Render.

---

## 3. Deploy Web Service Gratis di Render.com

1. Buka **https://render.com** dan login dengan akun **GitHub** Anda.
2. Klik **New +** → **Web Service**.
3. Pilih repositori GitHub proyek **Rapi.in**.
4. Atur konfigurasi layanan:
   - **Name:** `rapiin` *(URL Anda akan menjadi `https://rapiin.onrender.com` atau serupa)*
   - **Region:** **Singapore** *(sama dengan region Neon.tech untuk latensi tercepat!)*
   - **Language / Runtime:** **Docker** *(Render otomatis mendeteksi `Dockerfile` di root repo)*
   - **Instance Type:** **Free** (Rp 0)
   - **Health Check Path:** `/up`
5. Pada bagian **Environment Variables**, tambahkan variabel berikut:

| Key | Nilai |
| :--- | :--- |
| `APP_NAME` | `Rapi.in` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | *(hasil `artisan key:generate --show` di langkah 2)* |
| `APP_URL` | `https://NAMA-APP-ANDA.onrender.com` |
| `APP_TIMEZONE` | `Asia/Jakarta` |
| `LOG_CHANNEL` | `stderr` |
| `LOG_LEVEL` | `warning` |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | *(Connection String PostgreSQL dari **Neon.tech**)* |
| `DB_SSLMODE` | `require` |
| `SESSION_DRIVER` | `database` |
| `SESSION_ENCRYPT` | `true` |
| `SESSION_SECURE_COOKIE` | `true` |
| `SESSION_HTTP_ONLY` | `true` |
| `SESSION_SAME_SITE` | `lax` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `sync` |
| `MAIL_MAILER` | `smtp` |
| `MAIL_SCHEME` | `smtps` |
| `MAIL_HOST` | `smtp.gmail.com` |
| `MAIL_PORT` | `465` |
| `MAIL_USERNAME` | `muhamadfigi813@gmail.com` |
| `MAIL_PASSWORD` | *(16 huruf App Password Gmail Anda tanpa spasi)* |
| `MAIL_FROM_ADDRESS` | `muhamadfigi813@gmail.com` |
| `MAIL_FROM_NAME` | `Rapi.in` |
| `GOOGLE_CLIENT_ID` | *(Client ID Google OAuth Anda)* |
| `GOOGLE_CLIENT_SECRET` | *(Client Secret Google OAuth Anda)* |
| `GOOGLE_REDIRECT_URI` | `https://NAMA-APP-ANDA.onrender.com/auth/google/callback` |
| `PAYMENT_DRIVER` | `midtrans` |
| `MIDTRANS_MERCHANT_ID` | *(Merchant ID Midtrans)* |
| `MIDTRANS_CLIENT_KEY` | *(Client Key Midtrans)* |
| `MIDTRANS_SERVER_KEY` | *(Server Key Midtrans)* |
| `MIDTRANS_IS_PRODUCTION` | `false` *(ubah ke `true` jika akun Production Midtrans sudah disetujui)* |
| `WHATSAPP_CS_PHONE` | `6281234567890` *(ganti nomor WA CS Anda)* |
| `INITIAL_ADMIN_NAME` | `Admin Rapi.in` |
| `INITIAL_ADMIN_EMAIL` | *(email pribadi Anda untuk login Admin)* |
| `INITIAL_ADMIN_PASSWORD` | *(sandi kuat ≥ 12 karakter: huruf besar, kecil, angka, simbol)* |

6. Klik **Deploy Web Service**. Container otomatis membangun PHP 8.3 + Nginx, menjalankan migrasi ke Neon.tech, mengisi katalog layanan (`ServiceCatalogSeeder`), dan membuat akun Admin produksi pertama Anda.
7. **PENTING setelah deploy pertama berhasil & Anda bisa login Admin:** Hapus variabel `INITIAL_ADMIN_PASSWORD` dari Dashboard Render agar sandi plaintext Admin tidak lagi tersimpan di env.

---

## 4. Sambungkan URL HTTPS Live ke Midtrans & Google OAuth

Begitu `https://NAMA-APP-ANDA.onrender.com` aktif:

1. **Midtrans Dashboard** (`Settings → Configuration / Payment`):
   - Isi **Payment Notification URL** dengan:
     `https://NAMA-APP-ANDA.onrender.com/api/payments/webhook`
   - Klik **Save**. Sekarang setiap pembayaran QRIS/VA langsung memanggil webhook server Anda secara otomatis dengan verifikasi SHA-512.
2. **Google Cloud Console** (`Google Auth Platform → Clients → Web client`):
   - Tambahkan di **Authorized JavaScript origins**:
     `https://NAMA-APP-ANDA.onrender.com`
   - Tambahkan di **Authorized redirect URIs**:
     `https://NAMA-APP-ANDA.onrender.com/auth/google/callback`
   - Klik **Save**.

---

## 5. Catatan Operasional Free Tier

- **Render Free Tier** menidurkan container setelah 15 menit tanpa trafik (*cold start* ~20–30 detik pada akses pertama) dan penyimpanan disk lokal bersifat sementara saat container di-redeploy.
- Begitu aplikasi mulai memiliki pengguna aktif/transaksi rutin, pindahkan penyimpanan file KYC/foto ke **Cloudflare R2 (10 GB gratis)** menggunakan driver `s3` Laravel, dan pertimbangkan VPS murah (~Rp 50rb/bulan) agar selalu aktif 24/7 tanpa *sleep*.

---

## 6. Build APK Android Produksi (v2.0.0) ke URL Live

Setelah URL `https://NAMA-APP-ANDA.onrender.com` aktif dan bisa dibuka di browser, bangun APK Android v2.0.0 agar langsung mengarah ke server produksi HTTPS:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File d:\Rapi.In\mobile\scripts\build-apk.ps1 -BuildType release -ServerUrl "https://NAMA-APP-ANDA.onrender.com"
```

*(Untuk uji coba debug ke server live tanpa keystore release, ganti `-BuildType release` menjadi `-BuildType debug`.)*
