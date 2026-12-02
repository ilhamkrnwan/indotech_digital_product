# Indotech Digital Product E-Commerce

Platform e-commerce katalog dan penjualan aset digital berbasis WordPress dengan integrasi pembayaran Midtrans Snap otomatis.

## Language

### E-Commerce & Catalog

**Digital Product**:
Entitas aset digital yang dijual ke pengguna (berupa template kode, file desain, atau plugin) yang dikelola melalui custom post type `digital_product`.
_Avoid_: Item, barang, listing

**Product Category**:
Taksonomi klasifikasi produk (`product_category`) untuk mengelompokkan jenis aset digital berdasarkan format atau topiknya.
_Avoid_: Asset category, tag, grup barang

**Landing Page**:
Halaman penawaran khusus berfokus konversi (misalnya `/hrd`) yang dirancang untuk traffic iklan dan tertaut ke satu atau lebih `Digital Product` sebagai sumber data harga serta pengiriman berkas.
_Avoid_: Sales funnel page, promo post, microsite

**HRD Starterpack**:
Bundel `Digital Product` khusus praktisi HRD dan pemilik bisnis yang berisi tiga folder utama (`EBOOK HRD 2027`, `EBOOK HRD PROMPT`, dan `BONUS TEMPLATE KEPERLUAN HRD`).
_Avoid_: Paket surat, kumpulan PDF

**Google Drive Fulfillment**:
Mekanisme pengiriman akses paket berukuran besar melalui tautan folder Google Drive resmi yang terbuka otomatis setelah pembayaran terverifikasi.
_Avoid_: Kirim link manual, chat link admin

**Product Order**:
Catatan transaksi pesanan (`product_order`) yang mencakup status verifikasi pembayaran Midtrans, rincian pembeli, dan nominal transaksi.
_Avoid_: Invoice, tagihan, bill

### Payment & Gateway

**Snap Token**:
Token sesi pembayaran sementara berumur pendek yang diperoleh dari API Midtrans Snap untuk membuka modal pop-up checkout.
_Avoid_: Payment code, session key

**Payment Notification Webhook**:
Endpoint REST API (`/wp-json/digitalproduk/v1/midtrans-notification`) yang menerima payload status transaksi terverifikasi dari Midtrans.
_Avoid_: Callback URL, return URL

**Gross Amount Validation**:
Proses rekonsiliasi yang memverifikasi bahwa nilai mata uang yang dibayarkan pelanggan di gateway sama persis dengan harga produk di database.
_Avoid_: Price matching, amount check

**Download Token**:
String acak kriptografis 32-karakter berentropi tinggi yang diterbitkan saat pesanan dibuat untuk mengotorisasi akses unduh dan mencegah serangan IDOR.
_Avoid_: Order secret, file key

**Server-to-Server Verification**:
Panggilan API langsung dari backend server ke endpoint resmi Midtrans (`/v2/{order_id}/status`) dengan Server Key rahasia guna memastikan keabsahan status transaksi tanpa memercayai sinyal browser.
_Avoid_: Client check, frontend callback verification

### Infrastructure & Deployment

**VHost Target**:
Direktori virtual host OpenLiteSpeed pada server VPS (`/home/indotechnology.co.id/public_html`) yang menjadi rumah publik bagi instalasi WordPress ini.
_Avoid_: Web root, public dir

**Investasi Archive**:
Cadangan snapshot file dan dump database lengkap dari situs investasi lama yang diarsipkan di luar direktori publik server.
_Avoid_: Legacy backup, zip lama

