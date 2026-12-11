# FRESH Consultant - Custom WordPress Theme

Tema WordPress kustom dan responsif yang dibangun untuk tes tahap pertama posisi **Fullstack Website Developer** (PT Arena Wisata Mandiri), mengimplementasikan desain halaman katalog program pelatihan, detail program sertifikasi K3, serta formulir pendaftaran multi-step **FRESH Consultant (PT Fresh Galang Mandiri)**.

## Fitur Utama

1. **Katalog Program Pelatihan (`front-page.php` / `archive-pelatihan.php`)**
   - Hero banner responsif dengan navbar overlay yang otomatis beradaptasi saat di-scroll.
   - Pencarian real-time + 5 filter interaktif (Kategori, Metode, Sertifikasi, Lokasi, Urutkan) berbasis AJAX tanpa reload halaman.
   - Pengelompokan otomatis **Sertifikasi** & **Non Sertifikasi** beserta pagination AJAX, loading state, empty state, dan error state.
2. **Detail Pelatihan (`single-pelatihan.php`)**
   - Hero ringkasan program, badge sertifikasi, strip info pelaksanaan (tanggal, metode, lokasi).
   - Sticky tab navigation dengan scroll-spy (`Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal`).
   - Accordion interaktif pada modul kurikulum, tabel jadwal responsif, serta formulir pendaftaran cepat (sticky sidebar) dengan validasi client-side & server-side.
   - Rekomendasi pelatihan terkait di bagian bawah halaman.
3. **Formulir Pendaftaran Multi-Step (`page-pendaftaran.php`)**
   - Formulir 3 langkah bertahap (*Informasi Pelatihan*, *Jadwal & Lokasi*, *Data Kontak PIC & Konfirmasi*) dengan progress bar dinamis.
   - Validasi tiap langkah, ringkasan data otomatis di langkah terakhir, penyimpanan data ke Custom Post Type `pendaftaran_masuk` di dashboard WordPress, serta notifikasi toast sukses/gagal.
4. **Auto-Seeder Data Awal (`inc/seeder.php`)**
   - Saat tema pertama kali diaktifkan, halaman navigasi, 4 taxonomy, dan 28 contoh program pelatihan (termasuk TKBT Tingkat 2) otomatis dibuat agar situs langsung siap diuji.

## Cara Instalasi

1. Clone repository ini ke dalam direktori tema WordPress Anda:
   ```bash
   cd wp-content/themes
   git clone <url-repository-anda> fresh-consultant
   ```
2. Masuk ke **WP Admin -> Appearance -> Themes**, lalu klik **Activate** pada tema **FRESH Consultant**.
3. Masuk ke **Settings -> Permalinks**, lalu klik **Save Changes** untuk menyegarkan aturan rewrite URL Custom Post Type `pelatihan`.
4. Buka beranda situs untuk melihat katalog pelatihan, klik salah satu program untuk melihat halaman detail, atau klik tombol **Hubungi Kami** untuk mencoba formulir pendaftaran 3 langkah.
5. Seluruh data pendaftaran yang masuk dapat dilihat melalui menu **WP Admin -> Pendaftaran Masuk**.
6. (Opsional) Unggah logo resmi melalui **Appearance -> Customize -> Site Identity** dan gambar program melalui **Featured Image** pada tiap post Pelatihan untuk mengganti placeholder SVG bawaan.

## Penggunaan AI & Perbaikan Manual

- **Bagian yang dibantu AI:**
  - Penyusunan kerangka awal registrasi Custom Post Type (`pelatihan`, `pendaftaran_masuk`), 4 taxonomy filter, serta boilerplate handler AJAX WordPress.
  - Pembuatan kerangka dasar stylesheet CSS modular, komponen SVG placeholder, dan skrip validasi formulir multi-step.
- **Bagian yang diperiksa & diperbaiki secara manual:**
  - Penyesuaian presisi visual, warna, spacing, serta perilaku responsif mobile/tablet agar sesuai dengan 3 file mockup desain (`Design1.1`, `Design1.2`, `Design1.3`).
  - Perbaikan typo teks dari mockup asli (seperti "Lengkapi date" menjadi "Lengkapi data" dan "nama peruhaaan" menjadi "nama perusahaan").
  - Penambahan pengamanan WordPress (`wp_verify_nonce`, `check_ajax_referer`, sanitasi & escaping output, serta pencegahan XSS pada ringkasan form dengan DOM API).
  - Pengujian aksesibilitas keyboard (Tab, Enter, Escape), kontras warna WCAG AA, serta pengujian alur filter AJAX dan submit pendaftaran secara lokal di WordPress.
