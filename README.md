# FRESH Consultant — Custom WordPress Theme

![Version](https://img.shields.io/badge/version-1.0.0-blue)
![WordPress](https://img.shields.io/badge/WordPress-%3E%3D%206.0-21759B)
![PHP](https://img.shields.io/badge/PHP-%3E%3D%208.0-777BB4)
![License](https://img.shields.io/badge/license-GPL--2.0--or--later-green)

Tema WordPress kustom dan responsif untuk **FRESH Consultant (PT Fresh Galang Mandiri)** — lembaga pembinaan dan konsultasi Keselamatan dan Kesehatan Kerja (K3) berbasis di Yogyakarta.

Tema ini dibangun untuk mengimplementasikan tiga mockup desain menjadi situs katalog pelatihan yang berfungsi penuh:

1. **Design 1.1** — halaman katalog program pelatihan dengan pencarian & filter AJAX,
2. **Design 1.2** — halaman detail program sertifikasi K3 dengan kurikulum, jadwal, dan formulir pendaftaran cepat,
3. **Design 1.3** — formulir pendaftaran multi-step 3 langkah.

> **Konteks:** proyek ini dibuat sebagai bagian dari tes tahap pertama posisi *Fullstack Website Developer* di PT Arena Wisata Mandiri.

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi & Persyaratan](#teknologi--persyaratan)
- [Instalasi](#instalasi)
- [Panduan Uji Singkat](#panduan-uji-singkat)
- [Struktur Project](#struktur-project)
- [Custom Post Type, Taxonomy & Meta Field](#custom-post-type-taxonomy--meta-field)
- [AJAX Endpoint & Keamanan](#ajax-endpoint--keamanan)
- [Kustomisasi](#kustomisasi)
- [Seeder Data Awal](#seeder-data-awal)
- [Troubleshooting](#troubleshooting)
- [Penggunaan AI & Perbaikan Manual](#penggunaan-ai--perbaikan-manual)
- [Lisensi & Kontak](#lisensi--kontak)

---

## Fitur Utama

### 1. Katalog Program Pelatihan — `front-page.php`

- Hero banner dengan header overlay transparan yang berubah menjadi solid putih saat halaman di-scroll.
- Pencarian *real-time* dan 5 filter interaktif berbasis AJAX tanpa reload halaman:
  - **Kategori**, **Metode**, **Sertifikasi**, **Lokasi**
  - **Urutkan:** Jadwal Terdekat, Jadwal Terbaru, Nama A–Z, Nama Z–A
- Filter **Sertifikasi** menyembunyikan section yang berlawanan. Kedua grup — **Sertifikasi** dan **Non Sertifikasi** — di-query dan di-render terpisah.
- Pagination AJAX mandiri per grup (12 program per halaman per grup).
- Loading state, *empty state* + tombol reset filter, dan *error state* + tombol coba lagi.
- Render awal di server (SSR) untuk kedua grup; modal pencarian di header mengirim kata kunci lewat query `?q=` ke beranda.
- Arsip Custom Post Type `pelatihan` (`archive-pelatihan.php`) memakai layout katalog yang sama.

### 2. Detail Pelatihan — `single-pelatihan.php`

- Hero ringkasan program: judul, *callout* badge sertifikat, CTA "Daftar Pelatihan Sekarang", serta gambar unggulan atau ilustrasi SVG bawaan.
- Strip info pelaksanaan: tanggal, metode, dan lokasi.
- Navigasi tab *sticky* dengan *scroll-spy* (IntersectionObserver):
  `Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal`.
- Accordion interaktif untuk modul kurikulum per kelompok: **Kelompok Dasar**, **Kelompok Inti**, dan **Kelompok Penunjang** (satu baris teks meta = satu item).
- Tabel jadwal responsif dengan format per baris meta: `Tanggal | Tempat | Kota`.
- Sidebar *sticky* berisi formulir pendaftaran cepat dengan validasi client-side & server-side.
- Section "Pelatihan yang Mungkin Anda Butuhkan" berisi 3 pelatihan terbaru lainnya.
- Blok Persyaratan, Fasilitas, dan Training Method hanya tampil jika datanya diisi di meta box.

### 3. Formulir Pendaftaran Multi-Step — `page-pendaftaran.php`

Template halaman **"Pendaftaran Pelatihan (Multi-Step)"** dengan progress bar dinamis dan validasi per langkah:

| Langkah | Judul | Field |
| --- | --- | --- |
| 1 | Informasi Pelatihan | Judul Pelatihan *(prefill via `?pelatihan=`)*, Jumlah Peserta, Nama Perusahaan |
| 2 | Jadwal, Metode & Lokasi | Metode Pelatihan, Jenis Sertifikasi, Rencana Tanggal, Kota/Lokasi |
| 3 | Data Kontak PIC & Konfirmasi | Nama Lengkap PIC, No. HP/WhatsApp, Email, Catatan *(opsional)*, ringkasan konfirmasi otomatis |

- Ringkasan langkah terakhir dibuat dengan DOM API (`textContent`) sehingga input pengguna tidak pernah dieksekusi sebagai HTML.
- Setelah sukses tampil panel konfirmasi dengan opsi "Daftarkan Program Lain" atau kembali ke katalog.
- Submit disimpan sebagai post **non-publik** Custom Post Type `pendaftaran_masuk` dan dapat dipantau di WP Admin → **Pendaftaran Masuk**, lengkap dengan kolom kustom *Program Pelatihan*, *Kontak*, dan *Sumber Form*.
- Sumber form tercatat otomatis: *Form Detail Pelatihan* atau *Form Multi-Step Pendaftaran*.

### 4. Header, Footer & Halaman Statis

- Header adaptif: mode overlay di katalog/arsip/taxonomy, mode solid putih di halaman detail dan pendaftaran — logo ikut berganti varian saat scrolled.
- Dropdown menu **Pelatihan** (Program Sertifikasi, Program Non Sertifikasi, Pendaftaran Pelatihan), drawer navigasi mobile, modal pencarian, skip-link, dan region toast dengan `aria-live`.
- Footer berisi alamat perusahaan, badge ALPK3 & ISO (placeholder SVG), kontak telepon/email, navigasi, dan ikon sosial media yang mengarah ke bagian `#sosial-media` di halaman Kontak.
- Halaman statis (Tentang Kami, Artikel, Aktivitas, Kontak) memakai `page.php`; kontennya diedit lewat WP Admin → Pages.

### 5. Auto-Seeder Data Awal — `inc/seeder.php`

Saat tema pertama kali **diaktifkan**, seeder (`after_switch_theme`) menyiapkan situs agar langsung bisa diuji — tanpa perlu input data manual. Detailnya ada di bagian [Seeder](#seeder-data-awal).

---

## Teknologi & Persyaratan

| Kebutuhan | Versi | Keterangan |
| --- | --- | --- |
| WordPress | **≥ 6.0** | Sesuai header `style.css` |
| PHP | **≥ 8.0** | Sesuai header `style.css` |
| Database | — | Database bawaan WordPress (MySQL/MariaDB umumnya) |

**Stack tema:**

- PHP murni mengikuti pola standar WordPress (tanpa framework, tanpa Composer).
- Satu stylesheet modular `assets/css/main.css` berbasis CSS variables (`--fc-navy`, `--fc-blue`, dst.) di `:root`.
- Satu berkas JavaScript vanilla `assets/js/main.js` (**tanpa jQuery / tanpa proses build npm**) — semua aset di-enqueue lewat `wp_enqueue_scripts` dan data AJAX disuntikkan aman lewat `wp_localize_script` (`fcApp`).
- Font **Plus Jakarta Sans** dari Google Fonts, dengan fallback font sistem bila tidak ada koneksi internet.
- Ilustrasi pengganti (logo, gambar pelatihan, visual pendaftaran, badge footer) digambar sebagai SVG inline, jadi tema tetap rapi walau belum ada logo/gambar resmi yang diunggah.
- Tema ini **tidak bergantung pada plugin apa pun** — semua fitur berjalan dari kode tema itu sendiri.

---

## Instalasi

### Cara A — Clone dengan Git (disarankan)

Di dalam direktori instalasi WordPress Anda:

```bash
cd wp-content/themes
git clone https://github.com/fazallsaid/fresh-consultant.git fresh-consultant
```

### Cara B — Manual (ZIP / salin folder)

1. Unduh repository ini, lalu salin folder project ke `wp-content/themes/fresh-consultant` (saat mengekstrak ZIP GitHub, rename folder hasil ekstraknya menjadi `fresh-consultant`).
2. Atau melalui WP Admin: **Appearance → Themes → Add New → Upload Theme**, pilih berkas ZIP, lalu *Install Now*.

### Langkah Aktivasi

1. Masuk ke **WP Admin → Appearance → Themes**, lalu klik **Activate** pada tema **FRESH Consultant**.
   - Pada aktivasi pertama, seeder otomatis membuat halaman pendukung, taxonomy, dan 28 contoh program pelatihan (lihat [Seeder](#seeder-data-awal)).
2. Masuk ke **Settings → Permalinks**, lalu klik **Save Changes** untuk menyegarkan aturan rewrite URL Custom Post Type `pelatihan`.
3. Selesai — katalog tampil di beranda (front page), halaman detail di URL `/pelatihan/<slug>/`, dan formulir pendaftaran di `/pendaftaran/`.

> **Catatan:** seeder berjalan lewat hook `after_switch_theme`, jadi ia hanya berjalan **saat tema diaktifkan**. Jika tema dinonaktifkan lalu diaktifkan lagi, seeder tidak akan menduplikasi halaman, term, atau program yang sudah ada.

---

## Panduan Uji Singkat

Urutan cek yang disarankan untuk penguji:

1. **Beranda/katalog:** coba kata kunci pencarian, ubah filter Kategori/Metode/Lokasi/Sertifikasi/Urutkan, lalu klik pagination di kedua grup — semua harus memperbarui grid tanpa reload.
2. **Modal pencarian** (ikon kaca pembesar di header): cari "TKBT", halaman akan kembali ke beranda dengan hasil terfilter.
3. **Detail pelatihan:** buka *"Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI"* — cek tab scroll-spy, accordion kurikulum, tabel jadwal, dan kirim formulir cepat di sidebar.
4. **Pendaftaran multi-step:** klik **Hubungi Kami** di header, isi 3 langkah sampai ringkasan konfirmasi, lalu kirim.
5. **WP Admin → Pendaftaran Masuk:** pastikan dua pengiriman di atas muncul dengan kolom Program, Kontak, dan Sumber Form yang benar.
6. **WP Admin → Program Pelatihan:** edit satu pelatihan, ubah field meta box (badge, tanggal, modul, jadwal), simpan, lalu refresh halaman detailnya.

---

## Struktur Project

```text
fresh-consultant/
├── style.css                 # Header tema WordPress (nama, versi 1.0.0, requirement WP ≥ 6.0 & PHP ≥ 8.0)
├── functions.php             # Setup tema, enqueue aset & font, helper URL, pemuat modul inc/
├── header.php                # Header global (overlay/solid), navigasi, modal pencarian, toast region
├── footer.php                # Footer global PT FRESH GALANG MANDIRI
├── front-page.php            # Katalog pelatihan Design 1.1 (SSR awal + kontainer hasil AJAX)
├── index.php                 # Fallback WordPress → memakai front-page.php
├── archive-pelatihan.php     # Arsip CPT pelatihan → memakai layout katalog front-page.php
├── single-pelatihan.php      # Detail pelatihan Design 1.2 + form pendaftaran cepat
├── page-pendaftaran.php      # Template "Pendaftaran Pelatihan (Multi-Step)" Design 1.3
├── page.php                  # Template halaman statis standar
├── inc/
│   ├── post-types.php        # Registrasi CPT, 4 taxonomy, meta box pelatihan, kolom admin pendaftaran
│   ├── ajax-handlers.php     # Render kartu & section katalog, endpoint filter, endpoint submit pendaftaran
│   ├── seeder.php            # Pembuatan halaman, term taxonomy & 28 program pelatihan saat tema diaktifkan
│   └── svg-placeholders.php  # Logo SVG, placeholder gambar/foto K3, visual pendaftaran, badge footer
└── assets/
    ├── css/main.css          # Seluruh stylesheet tema (CSS variables di :root)
    └── js/main.js            # Seluruh interaksi frontend (katalog AJAX, accordion, scroll-spy, form)
```

---

## Custom Post Type, Taxonomy & Meta Field

### Custom Post Type

| CPT | Publik | Keterangan |
| --- | --- | --- |
| `pelatihan` | Ya (`has_archive`, slug `/pelatihan/`) | Menu **Program Pelatihan** di admin; mendukung title, editor, thumbnail, excerpt; tampil di REST API |
| `pendaftaran_masuk` | Tidak (UI admin saja) | Menyimpan setiap pendaftaran masuk; judul post berbentuk `Nama PIC - Nama Perusahaan`, ringkasan data tersimpan di konten post |

### Taxonomy (semua hierarkis, publik, tampil di REST API & kolom admin)

| Taxonomy | Slug | Term hasil seeder |
| --- | --- | --- |
| Kategori | `kategori_pelatihan` | K3 & Safety · Lingkungan & Mutu · Teknis Industri |
| Metode | `metode_pelatihan` | Online · Tatap Muka (Offline) · Blended Learning |
| Sertifikasi | `sertifikasi_pelatihan` | `sertifikasi` · `non-sertifikasi` ← *slug ini krusial, lihat Troubleshooting* |
| Lokasi | `lokasi_pelatihan` | Yogyakarta · Jakarta · Surabaya · Semarang |

### Meta Box "Detail Program Pelatihan" (`inc/post-types.php`)

Diisi lewat WP Admin → Program Pelatihan → edit post. Untuk field list, **satu baris = satu item** (Enter untuk baris baru).

| Meta key | Field | Format |
| --- | --- | --- |
| `_fc_badge_sertifikat` | Highlight Sertifikat (hero) | Teks satu baris |
| `_fc_tanggal_label` | Label Tanggal Tampil | Teks, mis. `2 - 4 September 2026` |
| `_fc_tanggal_mulai` | Tanggal Mulai | `YYYY-MM-DD` — dipakai untuk sorting jadwal |
| `_fc_tempat` | Tempat / Venue | Teks satu baris |
| `_fc_modul_dasar` | Modul: Kelompok Dasar | 1 baris = 1 materi |
| `_fc_modul_inti` | Modul: Kelompok Inti | 1 baris = 1 materi |
| `_fc_modul_penunjang` | Modul: Kelompok Penunjang | 1 baris = 1 materi |
| `_fc_persyaratan` | Persyaratan Peserta | 1 baris = 1 item |
| `_fc_fasilitas` | Fasilitas | 1 baris = 1 item |
| `_fc_training_method` | Training Method | 1 baris = 1 item |
| `_fc_jadwal_json` | Jadwal Tersedia | 1 baris per jadwal: `Tanggal \| Tempat \| Kota` |

Meta internal pendaftaran yang disimpan untuk kolom admin: `_fc_reg_judul`, `_fc_reg_email`, `_fc_reg_phone`, `_fc_reg_source`.

---

## AJAX Endpoint & Keamanan

Kedua endpoint terdaftar untuk pengguna login **maupun tamu** (`wp_ajax_` + `wp_ajax_nopriv_`). URL AJAX, nonce, dan URL halaman diteruskan ke frontend lewat objek `fcApp` (`ajaxUrl`, `nonce`, `catalogUrl`, `registrationUrl`).

| Action | Fungsi | Parameter utama | Respons |
| --- | --- | --- | --- |
| `fc_filter_pelatihan` | Filter + pagination katalog | `search`, `kategori`, `metode`, `lokasi`, `sort`, `sertifikasi`, `page_sertifikasi`, `page_non_sertifikasi` | HTML grid + pagination untuk grup `sertifikasi` & `non_sertifikasi`, total `found_posts`, dan nilai `filter_sertifikasi` |
| `fc_submit_pendaftaran` | Simpan pendaftaran (form cepat & multi-step) | `form_source`, `nama_lengkap`, `nama_perusahaan`, `email`, `no_hp`, `judul_pelatihan`, `jumlah_peserta`, `metode_pelatihan`, `jenis_sertifikasi`, `rencana_tanggal`, `lokasi_pelatihan`, `pesan` | Sukses: pesan + `id` post. Validasi gagal: HTTP **422** + map error per field. Gagal simpan: HTTP **500** |

**Validasi server `fc_submit_pendaftaran`:** nama lengkap, nama perusahaan, dan judul pelatihan wajib diisi; email harus valid (`is_email`); nomor HP/WhatsApp harus cocok pola `^[0-9+\-\s]{9,18}$`.

**Lapisan keamanan yang dipakai:**

- Nonce AJAX `fc_ajax_nonce` diverifikasi dengan `check_ajax_referer` di kedua endpoint.
- Meta box dilindungi `wp_verify_nonce` + guard autosave + `current_user_can( 'edit_post' )`.
- Semua input `$_POST`/`$_GET` melewati `wp_unslash` lalu `sanitize_text_field` / `sanitize_textarea_field` / `sanitize_email` / `absint` sesuai jenisnya.
- Semua output template memakai `esc_html` / `esc_attr` / `esc_url` / `esc_textarea`.
- Ringkasan form dan toast di frontend dibangun dengan DOM API + `textContent` (bukan `innerHTML` atas input pengguna) untuk mencegah XSS.
- CPT `pendaftaran_masuk` bersifat non-publik (`public => false`, hanya `show_ui` di admin).

---

## Kustomisasi

- **Logo resmi:** unggah melalui **Appearance → Customize → Site Identity**. Jika belum diunggah, tema memakai logo SVG bawaan (varian terang untuk hero overlay, gelap untuk header solid/scrolled).
- **Gambar program:** isi *Featured Image* pada tiap post Program Pelatihan untuk mengganti ilustrasi placeholder SVG bawaan (gambar dimuat *lazy*).
- **Konten program:** edit kurikulum, persyaratan, fasilitas, training method, dan jadwal lewat meta box pada post pelatihan — field list cukup dipisah dengan Enter.
- **Halaman statis:** teks Tentang Kami, Artikel, Aktivitas, dan Kontak dapat diedit penuh lewat WP Admin → Pages (slug jangan diubah agar tautan header/footer tetap bekerja).
- **Halaman pendaftaran:** jika membuat ulang secara manual, buat halaman dengan slug `pendaftaran` lalu pilih template **"Pendaftaran Pelatihan (Multi-Step)"**. Judul pelatihan dapat di-prefill lewat query `?pelatihan=<judul>`.
- **Warna & gaya:** seluruh token desain (navy `#071630`, biru `#1D54B6`, radius, shadow, transisi) didefinisikan sebagai CSS variables di `:root` pada `assets/css/main.css`.
- **Font:** Plus Jakarta Sans via Google Fonts (`functions.php`) dengan fallback font sistem.

> **Catatan teknis:** lokasi menu `primary_menu` & `footer_menu` memang didaftarkan di `functions.php`, namun navigasi header/footer saat ini memakai tautan langsung ke slug halaman hasil seeder (`fc_get_page_url()`), bukan `wp_nav_menu()`. Mengedit menu lewat **Appearance → Menus** karena itu belum mengubah tampilan header/footer.

---

## Seeder Data Awal

Berjalan sekali pada hook `after_switch_theme` (`inc/seeder.php`):

- **5 halaman** (hanya jika slug-nya belum ada): `pendaftaran` (dengan template multi-step), `tentang-kami`, `artikel`, `aktivitas`, `kontak` (berisi alamat, telepon, dan email resmi perusahaan).
- **12 term taxonomy** (hanya jika belum ada): 3 kategori, 3 metode, 2 sertifikasi (`sertifikasi` & `non-sertifikasi`), 4 lokasi.
- **28 program pelatihan** — dibuat **hanya jika belum ada satu pun post `pelatihan`** (status apa pun):
  - 1 program unggulan lengkap: *TKBT Tingkat 2 by KEMNAKER RI* (kurikulum dasar/inti/penunjang, persyaratan, fasilitas, training method, dan 2 baris jadwal terisi penuh),
  - 13 program sertifikasi,
  - 14 program non-sertifikasi.
- Di akhir seeder, `flush_rewrite_rules()` dijalankan agar URL `/pelatihan/...` langsung bekerja.

---

## Troubleshooting

| Gejala | Penyebab umum & perbaikan |
| --- | --- |
| Klik program di katalog → 404 | Rewrite rule belum segar. Buka **Settings → Permalinks → Save Changes**. |
| Katalog kosong padahal data pelatihan ada | Query katalog mengelompokkan berdasarkan slug taxonomy `sertifikasi_pelatihan` = `sertifikasi` / `non-sertifikasi`, dan hanya menampilkan post berstatus *publish*. Pastikan slug term persis seperti itu dan post sudah diterbitkan. |
| Data contoh tidak muncul saat aktivasi pertama | Seeder melewati pembuatan program jika sudah ada post `pelatihan` apa pun di situs. Hapus/pindahkan post lama, lalu nonaktifkan → aktifkan ulang tema (atau jalankan ulang logic `fc_run_initial_seeder()`). |
| Sorting jadwal tidak berurutan | Urutan jadwal memakai meta `_fc_tanggal_mulai` (`YYYY-MM-DD`). Isi field *Tanggal Mulai* pada meta box setiap pelatihan. |
| Filter/pagination AJAX selalu error | Pastikan tidak ada plugin keamanan yang memblokir `admin-ajax.php`, lalu periksa Console/Network di DevTools. Nilai nonce `fc_ajax_nonce` diterbitkan per halaman — gunakan halaman yang di-render tema terbaru, bukan cache lama. |
| Form pendaftaran gagal terkirim | Periksa pesan error per field (HTTP 422 untuk validasi, 500 untuk gagal simpan). Validasi server: nama, perusahaan, judul wajib; email valid; HP 9–18 karakter (angka, `+`, `-`, spasi). |
| Logo/gambar masih ilustrasi bawaan | Itu perilaku yang diharapkan sebelum kustomisasi: logo tampil SVG bawaan sampai Custom Logo diunggah, dan thumbnail tampil placeholder sampai Featured Image diisi. |
| Font terlihat beda saat offline | Plus Jakarta Sans dimuat dari Google Fonts; tanpa internet browser otomatis memakai fallback font sistem yang didefinisikan di CSS. |

---

## Penggunaan AI & Perbaikan Manual

Transparansi proses pengerjaan (sesuai catatan pengerjaan proyek):

- **Bagian yang dibantu AI:**
  - Penyusunan kerangka awal registrasi Custom Post Type (`pelatihan`, `pendaftaran_masuk`), 4 taxonomy filter, serta boilerplate handler AJAX WordPress.
  - Pembuatan kerangka dasar stylesheet CSS modular, komponen SVG placeholder, dan skrip validasi formulir multi-step.
- **Bagian yang diperiksa & diperbaiki secara manual:**
  - Penyesuaian presisi visual, warna, spacing, serta perilaku responsif mobile/tablet agar sesuai dengan 3 file mockup desain (`Design1.1`, `Design1.2`, `Design1.3`).
  - Perbaikan typo teks dari mockup asli (seperti "Lengkapi date" → "Lengkapi data" dan "nama peruhaaan" → "nama perusahaan").
  - Penambahan pengamanan WordPress (`wp_verify_nonce`, `check_ajax_referer`, sanitasi & escaping output, serta pencegahan XSS pada ringkasan form dengan DOM API).
  - Pengujian aksesibilitas keyboard (Tab, Enter, Escape), kontras warna WCAG AA, serta pengujian alur filter AJAX dan submit pendaftaran secara lokal di WordPress.

---

## Lisensi & Kontak

- **Versi tema:** 1.0.0
- **Lisensi:** GNU General Public License v2 or later (lihat header `style.css`)
- **Author:** Fazal Said Wicaksono
- **Repository:** <https://github.com/fazallsaid/fresh-consultant>

**PT FRESH GALANG MANDIRI (FRESH Consultant)** — sesuai footer & halaman Kontak hasil seeder:

- No. 41/B1, Perum Nitikan Jaya Residence, Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, DIY 55162
- Telepon: (0274) 422-1986
- Email: fresh_consultant@yahoo.com
