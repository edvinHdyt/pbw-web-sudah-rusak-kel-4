# SudahRusak

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament_v3-FDAE4B?style=flat-square&logo=filament&logoColor=black)
![Livewire](https://img.shields.io/badge/Livewire_3-FB70A9?style=flat-square&logo=livewire&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL_8.4-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)
![Midtrans](https://img.shields.io/badge/Payment-Midtrans-00AEEF?style=flat-square)

Platform web layanan jasa perbaikan perangkat teknologi yang dibangun dengan **Laravel**, **Filament v3**, dan **Livewire 3**. **SudahRusak** mengelola seluruh alur servis—mulai dari pelacakan status perbaikan bertahap oleh pelanggan, persetujuan akun staf oleh Super Admin, pengelolaan data master & pesanan, hingga pembayaran online terintegrasi **Midtrans**.

**Live Demo:** [https://www.sudah-rusak.my.id](https://www.sudah-rusak.my.id)

---

## Fitur Utama

* **Pelacakan Servis Pelanggan:** Pelanggan dapat melacak progres perbaikan perangkat secara real-time melalui nomor resi/ID pesanan di halaman utama (`/`).
* **Manajemen Order & Status Bertahap:** Panel admin `/admin` mendukung pembaruan **Status Konfirmasi** dan **Status Order** secara reaktif menggunakan Livewire (`Menunggu Konfirmasi` → `Pengecekan` → `Proses Service` → `Selesai` / `Cancel`).
* **Integrasi Pembayaran Midtrans:** Pemrosesan pembayaran online dan pembaruan status transaksi otomatis melalui webhook notifikasi (`settlement`).
* **Akses Berbasis Role & Persetujuan Akun:** Pengguna baru wajib diverifikasi emailnya dan disetujui oleh **Super Admin** (penetapan role dan status `is_acc` / `is_accepted`) melalui modal **Terima** sebelum dapat mengakses panel operasional (dijaga middleware `is_accepted`).
* **Dashboard Analitik & Data Master:** Ringkasan jumlah servis per tahun, grafik bulanan, serta pengelolaan master `Device`, `Merk`, `Kategori`, `Teknisi`, dan `Harga Master` (khusus Super Admin).
* **Lokalisasi Bahasa Indonesia:** Seluruh antarmuka Filament, pesan validasi (`lang/id/validation.php`), dan notifikasi autentikasi tersedia dalam Bahasa Indonesia.

---

## Role & Hak Akses

| Modul / Fitur | Pelanggan (Publik) | Teknisi | Admin | Super Admin |
| :--- | :---: | :---: | :---: | :---: |
| Landing Page & Lacak Servis (`/`) | ✅ | — | — | — |
| Pembayaran Online (Midtrans) | ✅ | — | — | — |
| Autentikasi (Login, Register, Verifikasi Email, Reset Password) | — | ✅ | ✅ | ✅ |
| Dashboard Ringkasan & Grafik Servis | — | ✅ | ✅ | ✅ |
| Modul Pesanan (`Orders`) | — | Terbatas | ✅ | ✅ |
| Modul Transaksi (`Payments`) | — | — | ✅ | ✅ |
| Daftar Pengguna & Persetujuan Akun (`is_acc`) | — | — | — | ✅ |
| Modul Teknisi | — | — | ✅ | ✅ |
| Master Menu (Device, Merk, Kategori, Harga Master) | — | ❌ | ❌ | ✅ |
| Profil Pengguna (`/profile` / `/admin/profile`) | — | ✅ | ✅ | ✅ |

---

## Tech Stack

| Lapisan | Teknologi / Layanan |
| :--- | :--- |
| **Backend Framework** | Laravel (PHP) |
| **Panel Admin & UI Reaktif** | Filament v3, Livewire 3 |
| **Frontend & Asset** | Tailwind CSS, Vite |
| **Database** | MySQL v8.4 |
| **Payment Gateway** | Midtrans |
| **Hosting & Domain** | Wasmer Edge, DomaiNesia (`sudah-rusak.my.id`) |

---

## Instalasi Lokal

1. **Clone repositori dan pasang dependensi**
   ```bash
   git clone https://github.com/edvinhdyt/pbw-web-sudah-rusak-kel-4.git
   cd pbw-web-sudah-rusak-kel-4
   composer install
   npm install
   ```

2. **Konfigurasi file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan nilai variabel di `.env`:
   * Koneksi database MySQL lokal (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
   * Kredensial Midtrans Sandbox (`MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION=false`).
   * Konfigurasi email (`MAIL_*`) untuk verifikasi email dan reset kata sandi.
   * Bahasa aplikasi (`APP_LOCALE=id`, `APP_FALLBACK_LOCALE=en`).

3. **Jalankan migrasi, seeder, dan build asset**
   ```bash
   php artisan migrate --seed
   php artisan filament:assets
   npm run build
   ```

4. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` untuk halaman pelanggan dan `http://127.0.0.1:8000/admin` untuk panel admin.

---

## Route Utama

| Method | Path | Keterangan |
| :--- | :--- | :--- |
| `GET` | `/up` | Health check bawaan Laravel |
| `GET` | `/` | Landing page & form lacak servis pelanggan |
| `POST` | `/lacak-service/{id}` | Pengambilan detail & status servis |
| `POST` | `/lacak-service/{id}/midtrans...` | Endpoint transaksi / callback Midtrans |
| `GET` | `/dashboard` | Redirect ke panel `/admin` |
| `GET/PATCH/DELETE` | `/profile` | Manajemen profil (middleware `['auth', 'is_accepted']`) |
| `ANY` | `/admin/*` | Panel administrasi Filament v3 |

---

## Konfigurasi Produksi (Wasmer Edge & DomaiNesia)

* **Proxy & HTTPS:** `trustProxies(at: '*')` di `bootstrap/app.php` serta `URL::forceScheme('https')` pada environment `production` di `AppServiceProvider` agar Livewire, Filament, dan *signed URL* email bebas dari *mixed content*.
* **Database MySQL v8.4:** Wasmer Edge menyediakan `DB_HOST`, `DB_NAME`, `DB_USERNAME`, `DB_PORT`, dan `DB_PASSWORD` otomatis saat fitur *Enable Database* aktif. Tambahkan `DB_CONNECTION=mysql` di environment variables dan petakan fallback `DB_NAME` → `DB_DATABASE` pada `config/database.php`:
  ```php
  'database' => env('DB_DATABASE', env('DB_NAME', 'laravel')),
  ```
* **Session & Cache:** Menggunakan `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, dan `LOG_CHANNEL=stderr`.
* **Keamanan Webhook Midtrans:** Path `POST` webhook Midtrans dikecualikan dari CSRF melalui `validateCsrfTokens(except: [...])` di `bootstrap/app.php`, dan *Payment Notification URL* diarahkan langsung ke `https://www.sudah-rusak.my.id/<path-webhook>` (hindari domain tanpa `www` agar `POST` tidak gagal akibat redirect).

* **Email Deliverability:** Disarankan menggunakan layanan *transactional email* berbasis HTTP API (Resend, Brevo, atau Mailgun) serta memasang record **SPF**, **DKIM**, dan **DMARC** pada DNS DomaiNesia agar email verifikasi dan reset password tidak masuk ke folder Spam.

---

## Tim Pengembang

**Kelompok 4 — Pos Dukun 66 (PBW)**
* Muhamad Edvin Hidayat - 4524210054
* Fatimah - 4524210039
* Zaidan Dziaulfawwaz - 4524210105
* Maghfiroh Lisabiliana - 4524210040
* Belvaria Hendriyani - 4524210078
* Inna Lutfiah Fatih - 4524210044

---

## Lisensi

Proyek ini dikembangkan untuk keperluan pembelajaran dan layanan web **SudahRusak** oleh Kelompok 4 — Pos Dukun 66.
