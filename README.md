# 📄 Real-Time Productivity Apps

Aplikasi kolaborasi dokumen secara real-time, terinspirasi dari Google Docs.
Dibangun dengan Laravel 12, Laravel Reverb (WebSocket), dan Bootstrap 5.

---

## 🛠 Teknologi

| Layer    | Teknologi                                    |
|----------|----------------------------------------------|
| Backend  | Laravel 12, PHP 8.2+, MySQL                  |
| Frontend | Blade, Bootstrap 5, Bootstrap Icons          |
| Auth     | Laravel Breeze (Blade)                       |
| Build    | Vite                                         |
| Realtime | Laravel Reverb, Laravel Echo, WebSocket      |
| Deploy   | Localhost / LAN (IP Address)                 |

---

## ⚙️ Cara Install

### 1. Prasyarat
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL (XAMPP direkomendasikan)

### 2. Clone & Install

```bash
git clone <repo-url>
cd realtime-productivity-apps

composer install
npm install

cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi .env

Edit `.env` sesuaikan database dan IP server:

```env
APP_URL=http://<IP_SERVER>:8000
ASSET_URL=http://<IP_SERVER>:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=realtime_productivity
DB_USERNAME=root
DB_PASSWORD=

REVERB_SERVER_HOST=0.0.0.0
REVERB_HOST="127.0.0.1"
REVERB_PORT=8080

VITE_REVERB_HOST=<IP_SERVER>
VITE_REVERB_PORT=8080
```

> Ganti `<IP_SERVER>` dengan IP laptop kamu (cek via `ipconfig`)

### 4. Buat Database

```sql
CREATE DATABASE realtime_productivity CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Migrasi & Build

```bash
php artisan migrate
npm run build
```

> ⚠️ **Penting:** Setelah `npm run build`, pastikan file `public/hot` **tidak ada**.
> Jika ada, hapus: `del public\hot` (Windows) atau `rm public/hot` (Linux/Mac)

---

## 🚀 Cara Menjalankan

Jalankan **3 terminal** bersamaan:

```bash
# Terminal 1 — Laravel Server (akses LAN)
php artisan serve --host=0.0.0.0 --port=8000

# Terminal 2 — Reverb WebSocket Server
php artisan reverb:start --host=0.0.0.0 --port=8080 --debug

# Terminal 3 — (Development only) Vite
npm run dev
```

> Untuk **production**, cukup Terminal 1 & 2. Jangan jalankan `npm run dev` — gunakan `npm run build`.

**Akses:**
| Device | URL |
|--------|-----|
| Laptop | `http://localhost:8000` |
| HP/LAN | `http://<IP_SERVER>:8000` |

---

## ⚠️ Troubleshooting: CSS/JS Tidak Muncul di HP

**Penyebab:** File `public/hot` masih ada dari sesi `npm run dev` sebelumnya. Laravel membaca file ini dan mencoba memuat asset dari Vite dev server (port 5173) yang tidak berjalan.

**Solusi:**

```bash
# Hapus file hot
del public\hot        # Windows
rm public/hot         # Linux/Mac

# Rebuild assets
npm run build
```

Atau gunakan script helper: `start-production.bat`

---

## 📁 Struktur Folder

```
realtime-productivity-apps/
├── app/
│   ├── Console/Commands/
│   │   ├── TestDocuments.php           # Artisan test CRUD
│   │   └── TestRealtime.php            # Artisan test realtime
│   ├── Events/
│   │   └── DocumentUpdated.php         # Broadcast event realtime
│   ├── Http/Controllers/
│   │   ├── Auth/                       # Auth controllers (Breeze)
│   │   ├── Controller.php              # Base controller (AuthorizesRequests)
│   │   ├── DocumentController.php      # CRUD + broadcast
│   │   └── ProfileController.php
│   ├── Models/
│   │   ├── Document.php                # UUID, scopes, soft-delete
│   │   └── User.php
│   ├── Policies/
│   │   └── DocumentPolicy.php          # 403 untuk bukan pemilik
│   └── View/Components/
│       ├── AppLayout.php
│       ├── EditorLayout.php
│       └── GuestLayout.php
├── database/migrations/
│   ├── create_users_table.php
│   ├── create_documents_table.php      # uuid, is_trashed, last_opened_at
│   ├── create_cache_table.php
│   └── create_jobs_table.php
├── public/
│   └── build/                          # Output npm run build (CSS, JS, fonts)
├── resources/
│   ├── css/app.css                     # Bootstrap 5 + Google Docs style
│   ├── js/
│   │   ├── app.js                      # Bootstrap 5 JS
│   │   └── bootstrap.js                # Axios + Laravel Echo + Reverb
│   └── views/
│       ├── auth/                       # Login, Register, Password pages
│       ├── components/
│       │   └── app-logo.blade.php
│       ├── editor/
│       │   ├── index.blade.php         # Editor + realtime Echo listener
│       │   └── partials/
│       │       ├── toolbar.blade.php
│       │       └── statusbar.blade.php
│       ├── layouts/
│       │   ├── app.blade.php           # Dashboard layout
│       │   ├── editor.blade.php        # Editor layout (inject JS vars)
│       │   └── guest.blade.php         # Auth layout
│       ├── profile/
│       ├── dashboard.blade.php         # Dashboard Google Docs style
│       └── welcome.blade.php
├── routes/
│   ├── web.php                         # Semua route web
│   ├── auth.php                        # Auth routes (Breeze)
│   └── channels.php                    # Private channel authorization
├── .env
├── .env.example
├── vite.config.js                      # host 0.0.0.0, HMR LAN config
├── start-production.bat                # Helper: hapus hot + instruksi
└── start-dev.bat                       # Helper: panduan dev mode
```

---

## ✅ Progress Checklist

### Tahap 1 — Setup Project ✅
- [x] Install Laravel 12, konfigurasi MySQL
- [x] Install Bootstrap 5, Bootstrap Icons, Vite
- [x] Install Laravel Reverb, Laravel Echo, Pusher JS
- [x] Konfigurasi Broadcasting ke Reverb

### Tahap 2 — Authentication ✅
- [x] Register, Login, Logout, Remember Me
- [x] Forgot Password, Reset Password
- [x] Middleware `auth` & `guest`
- [x] UI Bootstrap 5 (tanpa Tailwind/Alpine)

### Tahap 3 — Google Docs UI ✅
- [x] Dashboard: template cards, recent docs (list + grid view)
- [x] Editor: navbar, toolbar 20+ tombol, statusbar, canvas A4
- [x] Keyboard shortcuts: Ctrl+B/I/U/K/S
- [x] Layout editor terpisah dari dashboard

### Tahap 4 — Document Management ✅
- [x] Migration `documents` (uuid, is_trashed, last_opened_at)
- [x] Model `Document`: UUID auto-generate, route binding, scopes
- [x] `DocumentPolicy`: hanya pemilik (403 untuk user lain)
- [x] CRUD: POST buat → redirect editor, PATCH save (AJAX), DELETE trash (AJAX)
- [x] Dashboard: data real dari DB, empty state, urut by last_opened_at
- [x] Auto-save 2 detik + tombol Save + Ctrl+S
- [x] Toast notification, modal konfirmasi delete

### Tahap 5 — Realtime Collaborative Editing ✅
- [x] Event `DocumentUpdated` (ShouldBroadcast)
- [x] Private Channel `documents.{uuid}` + channel authorization
- [x] `broadcast()->toOthers()` — tidak broadcast ke diri sendiri
- [x] Laravel Echo subscribe + listen `.document.updated`
- [x] Update konten & judul tanpa refresh halaman
- [x] Guard `isRemoteUpdate` mencegah auto-save loop
- [x] Indikator koneksi: Menghubungkan (🟡) / Terhubung (🟢) / Terputus (🔴)
- [x] Graceful degradation: AJAX save tetap jalan meski Reverb mati

### Bugfix ✅
- [x] `Controller.php`: tambah `use AuthorizesRequests` (fix 500 pada semua route dokumen)
- [x] Form create: `method="GET"` → `method="POST"` ke `documents.store`
- [x] Broadcast crash: wrap `broadcast()` dalam `try/catch`
- [x] `REVERB_SERVER_HOST=0.0.0.0` dipisah dari `REVERB_HOST=127.0.0.1`
- [x] `public/hot` dihapus: CSS/JS kini dimuat dari `/build/` bukan dev server
- [x] Tambah `ASSET_URL` di `.env` untuk URL asset yang benar di LAN
- [x] CSS tulis ulang: hapus duplikat & selector menggantung, editor A4 layout benar

---

## 📋 Daftar Command Terminal

```bash
# Install
composer install && npm install

# Database
php artisan migrate
php artisan migrate:rollback

# Build assets (WAJIB untuk production/LAN)
npm run build

# Hapus hot file (jika CSS tidak muncul di HP)
del public\hot

# Jalankan semua service
php artisan serve --host=0.0.0.0 --port=8000
php artisan reverb:start --host=0.0.0.0 --port=8080 --debug
npm run dev   # development only

# Test
php artisan test:documents   # Test CRUD & model
php artisan test:realtime    # Test event & channel

# Utilitas
php artisan optimize:clear   # Clear semua cache
php artisan route:list        # Lihat semua route
```

---

## 📝 Changelog

### v0.6.0 — Bugfix & Perbaikan CSS/JS LAN
- Fix `public/hot` tidak terhapus → CSS/JS tidak muncul di HP via LAN
- Tambah `ASSET_URL` di `.env` untuk URL asset yang benar
- Update `vite.config.js`: `server.host = '0.0.0.0'`, tambah HMR config
- Tulis ulang `app.css` dari awal: hapus duplikat, perbaiki struktur
- Fix layout editor A4: `editor-paper-container` di tengah background `#f1f3f4`
- Fix `Controller.php` kosong → tambah `use AuthorizesRequests`
- Fix form create dokumen: `method="GET"` → `method="POST"` ke `documents.store`
- Fix broadcast crash saat Reverb mati: wrap dalam `try/catch`
- Fix `REVERB_HOST`: pisah server-side (`0.0.0.0`) dan client-side (`127.0.0.1`)
- Tambah `start-production.bat` dan `start-dev.bat`

### v0.5.0 — Tahap 5: Realtime Collaborative Editing
- Event `DocumentUpdated` (ShouldBroadcast): uuid, title, content, updated_by
- Private Channel `documents.{uuid}` + authorization di `channels.php`
- `broadcast()->toOthers()` di `DocumentController::update()`
- Laravel Echo listener di editor: update konten real-time tanpa refresh
- Guard `isRemoteUpdate` + `toOthers()` mencegah echo loop
- Indikator koneksi WebSocket (kuning/hijau/merah) dengan animasi pulse
- Artisan command `test:realtime` untuk verifikasi

### v0.4.0 — Tahap 4: Document Management
- Migration `documents` table (UUID, soft delete, last_opened_at)
- Model `Document`, `DocumentPolicy`, `DocumentController` (Resource)
- Dashboard: data nyata dari DB, empty state, urut last_opened_at DESC
- Blank Document → buat dokumen di DB → redirect ke editor
- AJAX save (PATCH), AJAX trash (DELETE), auto-save 2 detik, Ctrl+S
- Toast notification, modal konfirmasi delete dengan spinner

### v0.3.0 — Tahap 3: Google Docs UI
- Dashboard ala Google Docs: template cards + recent docs (list/grid)
- Editor layout terpisah: navbar, toolbar 20+ tombol, statusbar, canvas A4
- Komponen `x-app-logo`, `x-editor-layout`

### v0.2.0 — Tahap 2: Authentication
- Laravel Breeze (Blade), Bootstrap 5 (tanpa Tailwind/Alpine)
- Register, Login, Logout, Remember Me, Forgot/Reset Password

### v0.1.0 — Tahap 1: Setup Project
- Laravel 12, MySQL, Bootstrap 5, Vite, Reverb, Echo

---

## 📌 Catatan Penting

- **MySQL** harus distart dari XAMPP Control Panel sebelum menjalankan server
- **`public/hot`** harus dihapus setelah mematikan `npm run dev`
- Reverb berjalan di port **8080** — pastikan tidak diblokir firewall Windows
- Untuk akses dari HP: `VITE_REVERB_HOST` di `.env` harus berisi IP LAN server
- `QUEUE_CONNECTION=sync` — event broadcast langsung tanpa queue worker
