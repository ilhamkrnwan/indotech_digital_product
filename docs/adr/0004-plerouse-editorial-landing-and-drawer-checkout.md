# Plerouse-Style Editorial Landing & Drawer Checkout for HRD Starterpack

Status: accepted

Untuk kampanye konversi **HRD Starterpack** (`theme_01/`), tata letak halaman utama diubah dari katalog/teks panjang menjadi alur editorial kontras tinggi bergaya Plerouse dengan palet logo Indotechnology yang diperlembut (`#f8f8f5`, `#0b1727`, `#dbeafe`, `#d9f99d`), salinan teks yang ringkas (*to-the-point*), dan skala harga bertingkat (`Rp 245.000 → Rp 145.000 → Rp 75.000 + Bonus`).

Scratch 1 memakai drawer untuk mendemonstrasikan checkout dan pengecekan status dengan data contoh. Ilustrasi line art disimpan sebagai WebP dengan rasio yang mengikuti bingkai prototipe.

Di WordPress, halaman **HRD Starterpack** dipilih sebagai beranda statis. Halaman ini memakai template **Landing Editorial HRD** dan blok pola **HRD Starterpack — Landing Editorial**. Editor halaman mengelola isi, sementara Site Editor mengelola header dan footer. Kartu penawaran membaca harga dari produk `hrd-starterpack`. Katalog tetap tersedia di `/produk/`.

CTA mengarahkan pembeli ke `/checkout/` dengan produk HRD terpilih. Midtrans Snap membuka pilihan pembayaran dari halaman tersebut. `/thank-you/` memerlukan nomor pesanan dan kode akses untuk menampilkan status atau tautan unduhan. Checkout hanya tersedia ketika harga dan URL unduhan HTTPS sudah dikonfigurasi pada produk.
