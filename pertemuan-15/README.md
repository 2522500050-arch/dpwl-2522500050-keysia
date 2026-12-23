# pertemuan-15

P15 - Cetak Bukti Laporan Sewa

Fitur untuk mencetak atau menyimpan Laporan Sewa sebagai PDF, sesuai periode yang dipilih. Fitur ini melanjutkan Laporan Sewa pada P14.

File yang Terlibat

Semua file berada di dalam folder application.

File Status
config/routes.php diubah
controllers/Laporan_controller.php diubah
views/admin/laporan_sewa.php diubah
views/admin/laporan_sewa_cetak.php baru

Tidak ada perubahan pada database maupun model. Data diambil dengan getLaporanTransaksi() di Dasbor_model.php yang sudah ada.

Tahapan Pembuatan
Tahap 1 - Menambahkan route

Di config/routes.php, tambahkan di bawah route P14:

php
// Route P15 - Cetak Bukti Laporan Sewa
$route['admin/laporan/sewa/cetak'] = 'Laporan_controller/cetak';

Tahap 2 - Mengubah controller

Di controllers/Laporan_controller.php:

Isi method sewa() yang lama (cek login, validasi tanggal, ambil data, hitung total) dipindahkan ke method private siapkanLaporan(): array.
siapkanLaporan() mengembalikan data dengan return, tidak langsung memanggil view.
sewa() dan method baru cetak() memakai data yang sama:
php
public function sewa(): void
{
$this->view('admin/laporan_sewa', $this->siapkanLaporan());
}

public function cetak(): void
{
$this->view('admin/laporan_sewa_cetak', $this->siapkanLaporan());
}

Dengan cara ini, angka di halaman laporan dan di hasil cetak dihitung oleh kode yang sama.

Tahap 3 - Menambahkan tombol Cetak Laporan

Di views/admin/laporan_sewa.php, tambahkan setelah tombol Periode Bulan Ini:

php

<?php if (!$errors): ?>
  <a href="<?= $e(site_url('admin/laporan/sewa/cetak') . '?' . http_build_query($filter)) ?>" class="btn btn-success">
    <i class="fa fa-print"></i> Cetak Laporan
  </a>
<?php endif; ?>

http_build_query($filter) membawa tanggal mulai dan tanggal selesai ke halaman cetak. Tombol disembunyikan jika tanggal tidak valid.

Tahap 4 - Membuat halaman cetak

Buat file views/admin/laporan_sewa_cetak.php yang berisi:

Judul Laporan Sewa Kendaraan dan periode.
Ringkasan: total pembayaran valid, total denda, dan jumlah transaksi.
Tabel rincian transaksi.
Tombol Cetak / Simpan sebagai PDF (window.print()) dan Kembali ke Laporan.

Tahap 5 - Mengatur tampilan cetak

Bagian <style> pada halaman cetak mengatur:

@page { size: A4 landscape; } agar tabel muat.
@media print untuk menyembunyikan header, sidebar, footer, dan tombol (.no-print).
Cara Menggunakan
Jalankan Apache dan MySQL.
Buka http://localhost/dpwl-2522500050/admin, lalu login sebagai admin.
Pilih menu Laporan > Laporan Sewa.
Isi Tanggal Mulai dan Tanggal Selesai, lalu klik Terapkan Filter.
Klik Cetak Laporan.
Klik Cetak / Simpan sebagai PDF.
Pada Destination, pilih Save as PDF. Matikan Headers and footers, centang Background graphics, lalu klik Save.
Daftar Pengujian
[ Berhasil] Tombol Cetak Laporan tampil di halaman Laporan Sewa.
[ Berhasil] Periode di halaman cetak sama dengan filter.
[ Berhasil] Total pembayaran, total denda, dan jumlah transaksi sama dengan halaman laporan.
[ Berhasil] Periode tanpa transaksi menampilkan pesan data kosong.
[ Berhasil] Sidebar dan tombol tidak ikut tercetak.
[ Berhasil] PDF berhasil disimpan.
