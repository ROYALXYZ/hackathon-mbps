# RAMA · Hackathon MBPS

RAMA adalah prototipe workflow magang dan konversi nilai berbasis OBE:

`Proposal → Konversi CPMK → Logbook → Penilaian Mitra → Laporan → Klaim & Penilaian DPL → Rilis Nilai`

## Stack

- PHP `8.2+`
- Laravel `12`
- SQLite (default lokal) atau PostgreSQL/MySQL
- Inertia Laravel `2` + React `18` + TypeScript
- Vite `7` + Tailwind CSS `3`
- Composer `2.x`
- Node.js `20+` dan npm
- Mailpit untuk email lokal

## Dependencies

Install sebelum menjalankan project:

- PHP 8.2+ dengan extensions: `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo`, `pdo_sqlite`, `tokenizer`, `xml`
- Composer 2.x
- Node.js 20+ / npm
- Git
- Mailpit binary, hanya diperlukan untuk menguji alur email DPL/Mitra

Periksa instalasi:

```powershell
php --version
php -m
composer --version
node --version
npm --version
git --version
```

Pastikan `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, dan `xml` muncul pada output `php -m`. Jika Composer melaporkan extension lain yang kurang, aktifkan extension tersebut di `php.ini`, lalu buka terminal baru.

## Install Windows

Clone dan masuk ke project:

```powershell
git clone https://github.com/ROYALXYZ/hackathon-mbps.git
cd hackathon-mbps
```

Install dependency dan siapkan environment:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database/database.sqlite
php artisan migrate --seed
npm install
npm run build
```

Katalog MK/CPMK sudah tersedia di `database/data/courses.json`; tidak ada file data eksternal yang perlu disalin.

Alternatif setup otomatis setelah `composer install`:

```powershell
composer run setup
php artisan db:seed
```

## Mailpit

Mailpit adalah SMTP server lokal + web UI untuk menangkap email tanpa mengirim email sungguhan.

1. Download binary Windows dari halaman release resmi: <https://github.com/axllent/mailpit/releases/latest>
2. Rename binary menjadi `mailpit.exe`.
3. Simpan, misalnya, di `C:\Tools\Mailpit\mailpit.exe`.
4. Jalankan:

```powershell
& "C:\Tools\Mailpit\mailpit.exe"
```

Default endpoint:

- SMTP: `127.0.0.1:1025`
- Web UI: <http://127.0.0.1:8025>

`.env.example` sudah dikonfigurasi untuk Mailpit:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
```

Biarkan Mailpit tetap berjalan saat menguji:

- email pengajuan konversi ke DPL
- signed review DPL tanpa login
- permintaan penilaian Mitra

## Run Development

Terminal 1, server Laravel:

```powershell
php artisan serve
```

Terminal 2, Vite:

```powershell
npm run dev
```

Buka <http://127.0.0.1:8000>.

Alternatif, jalankan script Laravel yang sudah disediakan:

```powershell
composer run dev
```

`composer run dev` menjalankan Laravel, queue worker, log viewer, dan Vite secara bersamaan. Mailpit tetap dijalankan pada terminal terpisah.

Jika menjalankan proses secara manual dan fitur queue digunakan, buka terminal tambahan:

```powershell
php artisan queue:listen --tries=1
```

## Demo Account

Seeder membuat akun berikut:

| Role | Email | Password |
|---|---|---|
| Admin Prodi | `prodi@amikom.ac.id` | `password` |
| Kaprodi | `kaprodi@amikom.ac.id` | `password` |
| Mahasiswa | NIM `31.11.0001` | login melalui menu mahasiswa |

Data demo internship:

- ID Magang: `FIK0000011`
- Periode: `24/08/2026–31/10/2026`

## Verification

```powershell
php artisan test
npm run build
```

Expected baseline saat ini: seluruh test pass dan TypeScript/Vite build pass.

## Troubleshooting

Reset database demo:

```powershell
php artisan migrate:fresh --seed
```

Bersihkan cache Laravel setelah mengubah `.env`:

```powershell
php artisan optimize:clear
```

Jika email tidak muncul, pastikan Mailpit aktif, port `1025` tidak digunakan proses lain, lalu buka <http://127.0.0.1:8025>.

Jika Vite asset tidak tampil, jalankan `npm run dev` saat development atau `npm run build` untuk asset production.

## Main Routes

- Student dashboard: `/mahasiswa/dashboard`
- Onboarding: `/mahasiswa/onboarding`
- Proposal konversi: `/mahasiswa/konversi`
- Dokumen klaim: `/mahasiswa/form/dokumen-klaim`
- Klaim + review/nilai DPL: `/mahasiswa/form/klaim-nilai`
- Laporan magang: `/mahasiswa/laporan`
- Admin proposal: `/admin/proposals`
- Admin rilis nilai: `/admin/nilai`
- Mailpit: <http://127.0.0.1:8025>

## Grade Release

Nilai dirilis per mata kuliah, bukan per CPMK:

```text
Nilai akhir = (rata-rata CPMK Mitra × 70%) + (rata-rata CPMK DPL × 30%)
```

| Nilai angka | Nilai huruf |
|---:|:---:|
| 81–100 | A |
| 61–80 | B |
| 41–60 | C |
| 21–40 | D |
| 0–20 | E |

CPMK hanya menjadi parameter penilaian. Output final Admin Prodi berisi kode/nama MK, SKS, CPMK, objective, durasi, nilai Mitra, nilai DPL, nilai angka, dan nilai huruf.

## Security

Jangan commit:

- `.env` dan credential provider
- `vendor/` dan `node_modules/`
- `public/build/`
- database SQLite lokal
- file upload/runtime storage
- binary/tool lokal

`.gitignore` sudah mencakup item tersebut. Gunakan credential baru untuk deployment; jangan menyalin secret lokal ke repository.
