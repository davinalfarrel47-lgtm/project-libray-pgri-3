# Sistem Manajemen Perpustakaan PGRI 3

Sistem informasi manajemen perpustakaan berbasis web untuk mengelola pendaftaran siswa/guru, peminjaman buku, pengembalian buku, dan manajemen katalog buku.

## Fitur Utama

- **Dashboard Siswa**: Melihat katalog buku, riwayat pinjaman, dan status keanggotaan.
- **Dashboard Guru**: Manajemen siswa dan fitur tambahan.
- **Admin Panel**: Mengelola pendaftaran anggota, pendaftaran guru (persetujuan), manajemen buku, kategori ('Sosial', dll), dan melacak status peminjaman.
- **Responsif**: Antarmuka dioptimalkan untuk perangkat mobile dan desktop (UX modern).
- **Proses Persetujuan**: Registrasi akun baru (siswa dan guru) membutuhkan persetujuan admin untuk aktivasi.

## Struktur Direktori

- `api/` - Berisi endpoint backend dan logika bisnis.
- `assets/` - CSS, JS, Gambar, dan file unggahan.
- `components/` - Bagian front-end yang dapat digunakan kembali (Header, Footer, Navigasi).
- `config/` - Konfigurasi database dan pengaturan sistem.
- `database/` - Skema dan file terkait database.
- `includes/` - Fungsi utilitas dan skrip pendukung.
- `pages/` - Halaman utama untuk siswa, guru, dan admin.

## Pengaturan Lokal

1. Pastikan server lokal (seperti XAMPP/MAMP) terpasang.
2. Clone atau salin repositori ke direktori `htdocs` Anda (contoh `xampp/htdocs/webperpusPGRI3`).
3. Impor skema database dari folder `database/` ke MySQL Anda.
4. Sesuaikan konfigurasi koneksi di folder `config/`.
5. Buka `http://localhost/webperpusPGRI3` di browser Anda.

## Catatan Rilis
- Pembaruan terkini termasuk penambahan kategori bacaan, perbaikan manajemen file, optimalisasi tampilan mobile, dan penambahan alur persetujuan guru dan siswa.
