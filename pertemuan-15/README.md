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
