# CStation — Learning Pass Membership
Gunakan gambar `reference/learning-pass-design.webp` sebagai referensi layout utama. Asset WebP transparan ada di `assets/`. Pertahankan logo dan maskot asli CStation dari folder assets (referensi mockup menampilkan variasi logo dan maskot; jangan gunakan variasi itu).

## Instruksi untuk AI developer
Redesign halaman Membership yang sudah tersedia, bukan membuat aplikasi atau alur pembayaran baru. Pelajari stack dan komponen existing sebelum melakukan perubahan. Pertahankan sidebar global, route, otorisasi, query database, paket aktif, durasi, harga, manfaat, form upload bukti, validasi, status transaksi, dan notifikasi yang sudah ada. Jangan hardcode data produk jika sudah dinamis. Pertahankan pesan informasi rekening yang sudah ada, sesuai izin pengguna.

Buat komponen LearningPassCard yang reusable. Gunakan CSS untuk membentuk kartu tiket (border radius 18px, border tipis, shadow sangat halus, notch setengah lingkaran kiri/kanan pada pemisah, dashed divider). Jangan gunakan screenshot sebagai background atau membuat teks menjadi gambar. Bagian atas: label kategori, judul, ilustrasi clay transparan di kanan. Bagian tengah: benefit ringkas dengan ikon outline. Bagian bawah: harga dan tombol 'Pilih & Upload Bukti'. Pastikan teks tidak tertutup ilustrasi; susun ulang pada card sempit. Semua CTA menggunakan handler existing. Jangan tambahkan diskon, badge, paket, atau biaya fiktif.

## Design tokens (rekomendasi)
- Primary: #9561D9; primary CTA #8242C5; text #201D29.
- Surface #FFFFFF; background #FAF8F5; border #E9E4EF.
- Pale accent: lavender #EFE5FD, mint #E5F5E9, yellow #FFF3CD, peach #FCE7DF, green #E0F4E5.
- Font: gunakan font existing atau Plus Jakarta Sans; title 23–26px desktop, card title 19–22px, body 13–14px; harga 24–30px.
- Desktop 3 kolom, tablet 2, mobile 1; gap 16–20px; tinggi kartu seragam; CTA sejajar, touch target minimal 44px. Sidebar ikut pola responsive existing.
- Gunakan WebP dengan CSS object-fit: contain, loading lazy untuk aset non-kritis; jangan crop ilustrasi, gunakan alt bila bermakna dan alt kosong jika dekoratif.
- Jaga focus ring, kontras, serta aksesibilitas keyboard. Jangan mengubah global CSS tanpa kebutuhan.

## Pemetaan contoh paket (harga dari screenshot; data backend tetap sumber kebenaran)
| Paket | Harga / bulan | Ilustrasi |
| --- | --- | --- |
| Akuntansi Dasar | Rp 149.000 | accounting-basic.webp |
| Akuntansi Keuangan | Rp 179.000 | financial-accounting.webp |
| Pajak Dasar | Rp 159.000 | tax-basic.webp |
| Akuntansi Perpajakan | Rp 199.000 | tax-accounting.webp |
| Excel untuk Akuntansi | Rp 129.000 | excel-accounting.webp |

Benefit: akses video rekaman, modul PDF, file latihan, bank soal selama 1 bulan. Gunakan isi actual paket jika berbeda.
Setelah implementasi, uji tampilan desktop/tablet/mobile, state keyboard, CTA, upload bukti pembayaran, dan tidak ada regresi sidebar/route/otorisasi. Laporkan file yang diubah dan hasil verifikasi.
