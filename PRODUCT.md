# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Scratch prototype `theme_01/` menggunakan HTML5, Tailwind CSS, GSAP (animasi & ScrollTrigger), dan komponen pendukung Material (Material Symbols & pola elevasi/kontrol Material), sebagai prototipe desain keseluruhan untuk platform WordPress e-commerce produk digital Indotechnology (`digitalproduk-theme`, `digitalproduk-core`, `digitalproduk-midtrans`).

## Users

Dua segmen pembeli utama di Indonesia yang dilayani sejajar:
1. **Developer, Engineer, & UI/UX Designer**: mencari source code aplikasi web siap produksi, plugin WordPress mandiri, dan Figma design system untuk mempercepat proyek klien atau produk internal.
2. **Pemilik Bisnis / UMKM & Tim HR**: mencari starterpack dokumen operasional siap edit (seperti HRD Starterpack DOCX/XLSX) dan workspace Notion untuk menstandarkan operasional bisnis tanpa menyusun dari nol.

## Product Purpose

Katalog dan marketplace aset digital Indotechnology yang memungkinkan pembeli meninjau spesifikasi, format berkas, dan isi paket secara transparan lalu langsung membeli dengan pembayaran otomatis Midtrans Snap (QRIS & Virtual Account) dan mendapatkan akses unduhan instan setelah pembayaran terverifikasi.

## Positioning

Marketplace aset digital teknik & operasional bisnis lokal Indonesia dengan integrasi Midtrans Snap otomatis (QRIS, GoPay, ShopeePay, VA BCA/Mandiri/BNI/BRI) dan verifikasi Server-to-Server tanpa konfirmasi manual admin, memberikan tautan unduh kriptografis instan begitu transaksi terverifikasi.

## Operating Context

- Pembeli menelusuri katalog di desktop maupun mobile, memfilter berdasarkan kategori atau mencari berdasarkan format/teknologi, meninjau detail spesifikasi file, lalu checkout lewat halaman `/checkout/` atau modal Midtrans Snap.
- Istilah domain utama (mengacu pada `GLOSSARY.md`): `Digital Product`, `Product Category`, `Landing Page` (misal `/hrd/`), `Product Order`, `Snap Token`, `Payment Notification Webhook`, `Gross Amount Validation`, `Download Token`, dan `Server-to-Server Verification`.

## Capabilities and Constraints

- **Kategori Produk Nyata**: Source Code Web, Plugin WordPress, Figma Design System, Workspace Notion, serta Starterpack & Dokumen Bisnis (HRD Starterpack).
- **Pembayaran**: Midtrans Snap otomatis — QRIS (GoPay, OVO, ShopeePay, DANA, BCA) dan Virtual Account (BCA, Mandiri, BNI, BRI).
- **Pengiriman File**: Download instan pasca pelunasan terverifikasi (ZIP / Google Drive / tautan duplikasi Figma & Notion).
- **Lisensi**: Sekali bayar, tanpa langganan, boleh digunakan untuk proyek internal perusahaan maupun proyek klien sesuai ketentuan produk.
- **Batasan Factual**: Tidak boleh mengarang testimoni pelanggan, jumlah penjualan, atau metrik performa yang tidak ada buktinya di repositori.
- **Scope Scratch 1 (`theme_01/`)**: Storefront beranda lengkap (Navbar, Hero, Katalog interaktif + filter/search, Alur 3 langkah Midtrans, FAQ, CTA & Footer) dalam tema **Light** berbasis warna logo Indotechnology, dipadukan aksen bentuk organik 3D/fluid halus di latar light serta komponen pendukung Material.

## Brand Commitments

- **Nama & Tagline**: `Indotechnology` — `BUILD • INNOVATE • GROW`.
- **Aset Logo Resmi**: `Logo Indotechnology.png` / `Logo Indotechnology1.png` dan `wp-content/themes/digitalproduk-theme/assets/images/logo-indotechnology-2026.png` (monogram pita dinamis gradasi Electric Blue & Cyber Cyan ke Growth Lime dengan digital pixel blocks).
- **Mode Visual yang Dikunci User**: Tema **Light** yang selaras dengan palet logo Indotechnology, diperkaya aksen kedalaman organik fluid/3D halus pada latar terang (terinspirasi referensi visual user) dan tidak memakai gaya neo-brutalisme ataupun goresan kuas cat lama.

## Evidence on Hand

- Logo resmi: `Logo Indotechnology.png`, `Logo Indotechnology1.png`, `wp-content/themes/digitalproduk-theme/assets/images/logo-indotechnology-2026.png`.
- Produk & aset preview SVG di `wp-content/themes/digitalproduk-theme/assets/images/products/`:
  - `fullstack-laravel-vue-marketplace`
  - `mastering-ai-coding-automation`
  - `panduan-membangun-agensi-web-modern`
  - `react-nextjs-landing-page-library`
  - `saas-dashboard-ui-kit-figma-pro`
  - `ultimate-freelance-os-notion`
  - Serta produk unggulan `HRD Starterpack` (`/hrd/`) dengan format `.docx` & `.xlsx` dan prototipe produk pada `.scratch/indotech-technical-commerce.html`.
- Pola konten WordPress eksisting di `wp-content/themes/digitalproduk-theme/patterns/`.

## Product Principles

1. **Kejelasan Sebelum Klik Beli**: Setiap aset menampilkan format file, cakupan isi, dan jenis lisensi dengan transparan sebelum checkout.
2. **Kecepatan dari Pencarian ke Pembayaran**: Navigasi, pencarian, dan filter kategori langsung mempersempit katalog tanpa hambatan.
3. **Kepercayaan Pembayaran Otomatis**: Alur 3 langkah Midtrans (QRIS/VA → Verifikasi Otomatis → Download Instan) dijelaskan jujur dan mudah dipindai.
4. **Satu Katalog, Dua Audiens**: Visual dan bahasa melayani developer/desainer maupun tim bisnis/HR secara seimbang tanpa terasa terlalu sempit atau terlalu teknis.

## Accessibility & Inclusion

- Kontras teks memenuhi WCAG AA (≥ 4.5:1 untuk teks isi, ≥ 3:1 untuk teks besar) di atas permukaan terang.
- Dukungan navigasi keyboard, focus-visible yang jelas, dan responsivitas penuh dari mobile hingga desktop.
