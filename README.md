# Surat Scanner

Aplikasi web berbasis Laravel untuk mendigitalkan arsip surat masuk instansi. Petugas memotret surat melalui webcam, teks surat diekstrak dengan OCR Tesseract, lalu form pengisian surat terisi otomatis. Jika format surat tidak sesuai template, pengguna dapat melengkapi form secara manual. Data surat ditampilkan di dashboard lengkap dengan statistik, pencarian, filter status, serta aksi detail, edit, dan hapus.

## Fitur

- Pemindaian surat melalui webcam dengan fallback unggah gambar
- OCR surat berbahasa Indonesia dan Inggris menggunakan Tesseract
- Parsing otomatis surat dengan format berlabel untuk mengisi form
- Fallback input manual bila format surat tidak dikenali
- Dashboard surat masuk: statistik total, baru masuk/disposisi, dan selesai
- Pencarian berdasarkan nomor surat, pengirim, perihal, disposisi, dan catatan
- Filter berdasarkan status surat
- CRUD surat masuk melalui modal: tambah, detail, edit, dan hapus dengan konfirmasi
- Notifikasi toast untuk umpan balik aksi

## Alur Penggunaan

1. Buka halaman **Webcam** (`/webcam`).
2. Aktifkan kamera, lalu potret surat yang akan diarsipkan.
3. Gambar dikirim ke server untuk diproses dengan OCR dan parser.
4. Hasil parsing ditampilkan pada form:
   - **Format sesuai**: form terisi otomatis, pengguna memeriksa lalu menyimpan.
   - **Format tidak sesuai**: field yang gagal terbaca diisi manual oleh pengguna.
5. Data surat tersimpan di database dan muncul di **Dashboard** (`/index`).

### Format Surat Berlabel

Parser mengenali field berdasarkan label pada surat, misalnya:

```text
Nomor: 007/UND/I/2027
Tanggal: 01-01-2027
Pengirim: Dinas Komunikasi dan Informatika
Perihal: Undangan Rapat Koordinasi Tahunan
```

Variasi label yang didukung: `Nomor`/`No. Surat`, `Tanggal`/`Tanggal Terima`, `Pengirim`/`Dari`, `Perihal`/`Hal`. Format tanggal yang didukung: `dd-mm-yyyy`, `dd/mm/yyyy`, dan `dd Bulan yyyy`.

## Status Pengembangan

- [x] Dashboard surat masuk (tabel, statistik, pencarian, filter)
- [x] Modal tambah, detail, edit, dan hapus surat (data contoh di frontend)
- [x] Halaman webcam dan endpoint OCR dasar
- [ ] Tabel dan model `surat_masuk` di database
- [ ] CRUD surat masuk terhubung ke database
- [ ] Endpoint scan webcam (OCR + parser otomatis)
- [ ] Parser format surat berlabel
- [ ] Alur form scan: auto-fill, konfirmasi, fallback manual

## Teknologi

- Laravel 13, PHP 8.3
- MySQL
- Tesseract OCR (`thiagoalessio/tesseract_ocr`)
- Tailwind CSS (CDN)
- JavaScript (vanilla)

## Kebutuhan

- PHP >= 8.3 dengan ekstensi yang dibutuhkan Laravel
- Composer
- MySQL
- Tesseract OCR beserta paket bahasa Indonesia:

```bash
sudo apt install tesseract-ocr tesseract-ocr-ind
```

## Instalasi

```bash
git clone <url-repository> surat_scanner
cd surat_scanner

composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database pada `.env` (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu jalankan migrasi:

```bash
php artisan migrate
```

## Menjalankan Aplikasi

```bash
php artisan serve
```

Buka salah satu halaman berikut:

| Halaman | URL |
| --- | --- |
| Dashboard surat masuk | `http://localhost:8000/index` |
| Webcam scan | `http://localhost:8000/webcam` |

## Endpoint

| Method | URL | Nama Route | Keterangan |
| --- | --- | --- | --- |
| GET | `/index` | `index` | Dashboard surat masuk |
| GET | `/webcam` | `webcam.index` | Halaman webcam |
| POST | `/webcam/capture` | `webcam.capture` | Simpan hasil capture webcam |
| POST | `/webcam/extract` | `webcam.extract` | Ekstrak teks surat dengan OCR |

## Struktur Proyek

```text
app/
  Http/Controllers/WebcamController.php   # Halaman webcam dan OCR
  Jobs/ProcessDocumentJob.php             # Job pemrosesan dokumen (rencana)
resources/views/
  index.blade.php                         # Dashboard surat masuk
  webcam.blade.php                        # Halaman capture webcam
  test.blade.php                          # Uji unggah gambar + OCR
public/js/
  mail-scanner.js                         # Logika dashboard dan modal
routes/
  web.php                                 # Definisi route
```
