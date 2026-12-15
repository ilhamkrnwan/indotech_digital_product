# Spesifikasi Redesign Landing Page HRD Starterpack (Referensi Plerouse)

Dokumen ini menjadi acuan desain, arsitektur blok, keringkasan teks (*to-the-point*), dan prompt pembuatan gambar ChatGPT untuk revisi `theme_01/` yang mengadaptasi gaya visual [Plerouse Banking Landing Page](https://dribbble.com/shots/27479994-Plerouse-Banking-Landing-Page).

Pada landing WordPress `/hrd`, hero terpusat dengan carousel dan katalog berlatar gelap mengikuti susunan editorial awal. Headline memakai Opsi B, rincian paket mengambil Opsi A, dan galeri langsung menampilkan gambar Opsi 1. Video vertikal dan penawaran bertumpuk mengikuti `/hrd-3`. Harga dan nilai bonus pada `/hrd` berasal dari konfigurasi produk WordPress, dengan tombol beli menuju halaman produk di Lynk.id.

---

## 1. Arsip Gambar Referensi

Seluruh tangkapan layar referensi tersimpan di [`docs/references/plerouse/`](./references/plerouse/):

| File | Fokus Struktur Referensi |
|---|---|
| [`01-overview-split.jpg`](./references/plerouse/01-overview-split.jpg) | Gambaran alur kontras antar blok (Terang → Gelap → Pastel → Grid 4 Kartu) |
| [`02-hero-light.jpg`](./references/plerouse/02-hero-light.jpg) | Hero terang, headline dengan *inline pill & circular portraits*, kartu focal berbingkai, & strip fitur bawah |
| [`03-dark-stacked-index.jpg`](./references/plerouse/03-dark-stacked-index.jpg) | Blok gelap dengan indeks tipografi bertumpuk (`01–04`) + kartu potret mengambang |
| [`04-accent-pink-split.jpg`](./references/plerouse/04-accent-pink-split.jpg) | Blok warna aksen penuh: pertanyaan tajam + angka besar (`3.100+`) di kiri, 2 kartu harga/nilai di kanan |
| [`05-4card-editorial-grid.jpg`](./references/plerouse/05-4card-editorial-grid.jpg) | Pernyataan ringkas berikon kunci + 4 kartu visual sejajar (grafik minimal + potret editorial) |
| [`06-dark-footer-wordmark.jpg`](./references/plerouse/06-dark-footer-wordmark.jpg) | Footer gelap dengan CTA langsung, 3 avatar, dan *oversized wordmark* dengan pill bertumpuk |

---

## 2. Prinsip Keringkasan Konten (*To-The-Point*)

1. **Maksimal 1–2 baris subcopy per bagian.** Tidak ada paragraf deskripsi panjang.
2. **Data nyata `C:\KAIRAV\indotech\ebook_01_HRD` dipadatkan:**
   - **3 Folder Utama Google Drive:** `EBOOK HRD 2027` (14 file), `EBOOK HRD PROMPT` (7 file), `BONUS TEMPLATE KEPERLUAN HRD` (3.000+ file: Form SDM 01–48, 13 Kamus KPI, 259 SOP 18 divisi).
   - **Tangga Harga:** Normal ~~Rp 245.000~~ → E-book ~~Rp 145.000~~ → **Order Hari Ini Rp 75.000 + Bonus**.
   - **Pengiriman:** Otomatis masuk **Google Drive** setelah pembayaran Midtrans (QRIS / Virtual Account).
3. **Daftar isi panjang hanya muncul saat tab/baris diklik** (interaktif di Section 2 indeks `01–04`), bukan digelar memenuhi layar.

---

## 3. Ilustrasi dan prompt ImageGen

Kelima gambar dibuat dengan ImageGen bawaan dan dikonversi ke WebP untuk Scratch 1. Brief bersama mencakup line art 2D editorial, kontur navy, blok warna matte, wajah polos, dan latar kantor penuh tanpa transparansi. Karakter perempuan memakai jilbab yang menutup rambut dan leher. Karakter laki-laki tampil dengan rambut pendek rapi. Para karakter memakai blus atau kemeja kantor.

| Aset | Dimensi | Arahan gambar |
| --- | --- | --- |
| [Hero](../theme_01/assets/images/hero-hrd-lineart.webp) | 960 × 720 | Kepala HRD berjilbab krem dan berblus navy memegang map di kantor terakota dengan jendela dan rak berkas. Sisakan ruang untuk badge. |
| [Spesialis HRD](../theme_01/assets/images/index-hrd-practitioner-lineart.webp) | 640 × 800 | Laki-laki berkacamata persegi, berambut pendek belah samping, dan berkemeja navy memegang buku catatan di kantor bernuansa biru-teal. |
| [Koordinator operasional](../theme_01/assets/images/index-hrd-operations-lineart.webp) | 640 × 640 | Perempuan berjilbab olive dan blus krem menyortir map di meja kantor dengan latar sienna dan jendela berpetak. |
| [HR generalist](../theme_01/assets/images/grid-hrd-generalist-lineart.webp) | 640 × 640 | Perempuan berjilbab terakota dan blus navy meninjau dokumen di meja, dengan latar krem, panel peach, serta rak berkas. |
| [Manajer operasional](../theme_01/assets/images/grid-hrd-manager-lineart.webp) | 640 × 640 | Laki-laki berambut pendek tersisir dan berkemeja krem membawa map, dengan partisi dan lemari arsip berlatar biru. |

Avatar di hero dan footer serta klaster di bagian penawaran memakai potongan lingkaran dari ilustrasi yang sama.

## 4. Keputusan visual dan interaksi

- Kanvas krem `#f8f7ef` beralih ke putih. Navy `#101b24` memisahkan indeks dan footer. Penawaran memakai pastel biru `#c7d5ff` dengan aksen lime `#d9f99d` dan cyan `#bae6fd`.
- Manrope dipakai untuk judul editorial. Bobot 500 memberi ruang pada foto, sedangkan angka penawaran dan wordmark memakai bobot 800.
- Hero memakai prioritas pemuatan tinggi. Potret di bagian bawah memakai lazy loading, dan dimensi eksplisit menjaga ruang bagi gambar.
- GSAP membuka bingkai hero, menggeser crop potret indeks, menggambar coretan harga, dan mengisi grafik. Penanda indeks bergerak mengikuti tab aktif. Transisi mengikuti pengaturan pengurangan gerakan.
- Checkout dan cek pesanan terbuka di panel samping dan berjalan sebagai simulasi prototipe.

---

## 5. Pemetaan Struktur Blok `theme_01/` (5 Bagian + Checkout Drawer)

1. **Hero** memadukan headline, potret kecil di dalam judul, dan kartu 4:3 berbingkai miring. Strip isi paket menjorok ke blok gelap.
2. **Indeks** menempatkan angka aktif di kiri, judul di tengah, dan potret di kanan yang melewati garis pemisah. Panel bawah menampilkan rincian pilihan dan potret pendamping.
3. **Penawaran** memasangkan klaster wajah dan angka `3.100+` di kiri dengan kartu harga `Rp 75.000` dan kartu bonus bertumpuk di kanan.
4. **Grid editorial** memasangkan dua potret dengan kartu dot matrix dan kartu hemat 69%. Empat kartu tampil dalam satu baris di desktop dan dua kolom di ponsel.
5. **Footer** memakai garis pemisah vertikal di antara merek dan CTA. Wordmark `HRD Kit.` memenuhi lebar footer dengan tiga label isi paket.
