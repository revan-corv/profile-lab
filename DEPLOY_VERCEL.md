# Panduan Deploy Laravel ke Vercel (`Dockerfile.vercel` + FrankenPHP)

Panduan singkat untuk men-deploy aplikasi Laravel + Vite + PostgreSQL (Supabase) ini ke Vercel menggunakan dukungan resmi **Container Images** (`Dockerfile.vercel` + FrankenPHP).

## 1. Pengaturan di Vercel Project Settings

Saat mengimpor repositori Git ke Vercel (menu **Project Settings → Build & Deployment**), pastikan pengaturannya:

- **Framework Preset**: `Other` (atau kosongkan override **Build Command** & **Output Directory** di dashboard agar Vercel memakai `Dockerfile.vercel` dan [`vercel.json`](./vercel.json))
- Pastikan **Build Command**, **Install Command**, dan **Output Directory** di dashboard tidak di-override manual (biarkan default / nonaktif).

> Konfigurasi container (`"framework": "container"`) didefinisikan di [`vercel.json`](./vercel.json), [`Dockerfile.vercel`](./Dockerfile.vercel), dan [`Caddyfile`](./Caddyfile).

---

## 2. Environment Variables di Dashboard Vercel

Buka **Project Settings → Environment Variables**, lalu tambahkan variabel berikut secara manual.

> **Penting:** Nilai Environment Variable di dashboard Vercel ditulis **tanpa tanda kutip** (`"` atau `'`). Contoh: tulis `Website Lab SI`, bukan `"Website Lab SI"`.

| Variabel | Nilai Contoh / Wajib | Keterangan |
|---|---|---|
| `APP_NAME` | `Website Lab SI` | Nama aplikasi (tulis tanpa tanda kutip jika ada spasi) |
| `APP_ENV` | `production` | Wajib `production` |
| `APP_DEBUG` | `false` | Wajib `false` di production agar stack trace tidak bocor |
| `APP_KEY` | `base64:<hasil-key-generate>` | Generate lokal dengan `php artisan key:generate --show`, jangan masukkan ke repo |
| `APP_URL` | `https://profile-lab-nu.vercel.app` | URL domain Vercel Anda (atau custom domain) |
| `DB_CONNECTION` | `pgsql` | Driver database PostgreSQL |
| `DB_HOST` | `aws-0-ap-northeast-1.pooler.supabase.com` | Host Supabase (disarankan Connection Pooler untuk serverless) |
| `DB_PORT` | `6543` | Port Supabase Pooler (`6543` untuk Transaction Pooler, `5432` untuk Session/Direct) |
| `DB_DATABASE` | `postgres` | Nama database Supabase |
| `DB_USERNAME` | `postgres.iyrbeawzelizzmlpcosu` | Username database (`postgres.<project-ref>`) dari dashboard Supabase |
| `DB_PASSWORD` | `<password-database-supabase>` | Password database Supabase (isi manual di Vercel, jangan di-commit) |
| `DB_SSLMODE` | `require` | Wajib untuk koneksi TLS ke Supabase |
| `SESSION_DRIVER` | `database` | Menyimpan session ke tabel `sessions` di PostgreSQL |
| `CACHE_STORE` | `database` | Menyimpan cache ke tabel `cache` di PostgreSQL |
| `LOG_CHANNEL` | `stderr` | Mengarahkan log Laravel ke stderr agar muncul di Vercel Runtime Logs |
| `VIEW_COMPILED_PATH` | `/tmp/storage/framework/views` | Direktori sementara untuk hasil kompilasi Blade |
| `APP_SERVICES_CACHE` | `/tmp/storage/bootstrap/cache/services.php` | Cache provider/services Laravel di `/tmp` |
| `APP_PACKAGES_CACHE` | `/tmp/storage/bootstrap/cache/packages.php` | Cache manifest package Laravel di `/tmp` |
| `APP_CONFIG_CACHE` | `/tmp/storage/bootstrap/cache/config.php` | Cache konfigurasi Laravel di `/tmp` |
| `APP_ROUTES_CACHE` | `/tmp/storage/bootstrap/cache/routes-v7.php` | Cache route Laravel di `/tmp` |
| `APP_EVENTS_CACHE` | `/tmp/storage/bootstrap/cache/events.php` | Cache event discovery Laravel di `/tmp` |

Pastikan seluruh migrasi database (termasuk tabel `sessions` dan `cache`) sudah dijalankan ke Supabase sebelum mengakses aplikasi.


### Variabel Tambahan untuk Upload File Permanen (Supabase Storage S3)

Agar fitur upload (gambar komunitas, avatar, surat izin lab, berita, modul praktikum, dll.) tidak error `Read-only file system` di Vercel:

1. Buka **Supabase Dashboard → Storage → New bucket**, buat bucket (misalnya `uploads`) dan aktifkan **Public bucket**.
2. Buka **Supabase Dashboard → Project Settings → Storage → S3 Access Keys → New access key**, lalu catat Access Key ID, Secret Access Key, Endpoint, dan Region.
3. Tambahkan variabel berikut di **Vercel → Settings → Environment Variables** (gunakan prefix `SUPABASE_S3_*` agar tidak bentrok dengan environment container Vercel):

| Variabel | Nilai Contoh / Wajib | Keterangan |
|---|---|---|
| `SUPABASE_S3_KEY` | `<s3-access-key-id>` | Dari Supabase Storage → S3 Access Keys (`iyrbeawzelizzmlpcosu`) |
| `SUPABASE_S3_SECRET` | `<s3-secret-access-key>` | Dari Supabase Storage → S3 Access Keys (`iyrbeawzelizzmlpcosu`) |
| `SUPABASE_S3_REGION` | `ap-northeast-1` | Sesuaikan dengan Region project Supabase Anda |
| `SUPABASE_S3_BUCKET` | `uploads` | Nama bucket yang dibuat di Supabase Storage |
| `SUPABASE_S3_ENDPOINT` | `https://iyrbeawzelizzmlpcosu.storage.supabase.co/storage/v1/s3` | S3 Endpoint dari dashboard Supabase |
| `SUPABASE_S3_URL` | `https://iyrbeawzelizzmlpcosu.supabase.co/storage/v1/object/public/uploads` | URL publik bucket (opsional; kosongkan jika bucket Private) |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `true` | Wajib `true` untuk Supabase Storage S3 |

> *(Fallback `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL` tetap didukung jika tidak diisi `SUPABASE_S3_*`.)*

---

## 3. Cara Melihat Runtime Logs (Jika Terjadi Error 500)

Jika halaman menampilkan **500 Internal Server Error**:

1. Buka dashboard Vercel dan pilih proyek Anda.
2. Masuk ke tab **Logs** (atau **Deployments** → pilih deployment aktif → tab **Runtime Logs** / **Functions**).
3. Filter berdasarkan status `500` atau container function utama.
4. Karena `LOG_CHANNEL=stderr` diaktifkan, pesan error dan stack trace Laravel (serta log FrankenPHP/Caddy) akan tampil langsung di Runtime Logs.

---

## 4. Batasan Serverless di Vercel

Perhatikan keterbatasan berikut saat menjalankan Laravel di Vercel:

- **File upload tidak permanen**: Filesystem container Vercel bersifat *read-only* kecuali folder `/tmp`, dan isi `/tmp` bersifat sementara (*ephemeral* — bisa hilang kapan saja antar request atau deployment). Fitur upload ke disk lokal (`storage/app/public` atau `storage/app/private`) tidak akan bertahan lama dan `php artisan storage:link` tidak bekerja secara persisten. Untuk upload permanen di production, gunakan object storage eksternal seperti **Supabase Storage** (atau S3-compatible storage).
- **Queue worker & scheduler tidak berjalan**: Vercel adalah platform *serverless* berbasis request HTTP, sehingga `php artisan queue:work` dan `php artisan schedule:run` tidak berjalan terus-menerus di latar belakang. Gunakan `QUEUE_CONNECTION=sync` jika tidak memakai worker terpisah, atau jalankan worker/cron di layanan eksternal (misalnya Vercel Cron Jobs yang memanggil endpoint tertentu).
- **Cold start**: Function PHP yang lama tidak menerima trafik akan mengalami *cold start* saat request pertama masuk, sehingga respons awal bisa sedikit lebih lambat.
