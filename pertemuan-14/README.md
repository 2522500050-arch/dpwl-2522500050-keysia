# pertemuan-14

# P14 - Dasbor Analitik dan Laporan Transaksi Berbasis MVC

## A. Validasi Baseline P13

| Komponen                    | Hasil Pemeriksaan                                                              | Status   |
| --------------------------- | ------------------------------------------------------------------------------ | -------- |
| Sumber artefak P13          | Artefak proyek, kode sumber, dan dokumentasi P13 lengkap dan terverifikasi.    | Berhasil |
| Workspace dan konfigurasi   | Struktur direktori, environment, dan konfigurasi aplikasi valid tanpa konflik. | Berhasil |
| Struktur aplikasi dan MVC   | Pemisahan Model, View, dan Controller rapi dan sesuai standar proyek.          | Berhasil |
| Koneksi basis data          | Koneksi ke basis data aktif, stabil, dan lolos uji autentikasi.                | Berhasil |
| Tabel dan relasi basis data | Skema tabel, primary key, foreign key, dan indeks sesuai kebutuhan.            | Berhasil |
| Fitur P1–P13                | Seluruh modul dan alur fitur dari P1 hingga P13 berfungsi normal.              | Berhasil |

**Temuan dan perbaikan:**

- ...
  **Status Baseline P13:** [Siap Digunakan]
  **Catatan:** Seluruh hasil validasi baseline P13 berhasil dan aplikasi siap digunakan untuk pengembangan modul P14 (Dasbor Analitik dan Laporan Transaksi Berbasis MVC).

## B. Analisis Kebutuhan Dasbor Analitik dan Laporan Transaksi

### B.1. Kebutuhan Dasbor

Dasbor menyajikan enam indikator utama:

1. Total transaksi penyewaan.
2. Total kendaraan yang disewa.
3. Total pembayaran terverifikasi.
4. Total nominal pembayaran terverifikasi.
5. Total transaksi selesai.
6. Total denda tercatat.
   Visualisasi menggunakan **Doughnut Chart** untuk menampilkan jumlah transaksi berdasarkan status.

### B.2. Kebutuhan Pengolahan Data

Pengolahan data menggunakan tabel transaksi, penyewa, kendaraan, pembayaran, pengembalian, dan denda sesuai relasi basis data aplikasi.
Dasar periode disesuaikan dengan jenis informasi:

- Transaksi dan kendaraan: `t_sewa.tgl_mulai`.
- Transaksi selesai dan denda: `t_kembali.tgl_wkt_blk` (catatan: pada kueri `Dasbor_model` di modul, acuan periode mengikuti `t_sewa.tgl_mulai` sesuai keselarasan implementasi).
- Pembayaran: `t_bayar.tgl_wkt_byr`.
  Pengolahan menggunakan JOIN, prepared statement, dan fungsi agregasi dengan memperhatikan kemungkinan penggandaan hasil akibat relasi antartabel.

### B.3. Kebutuhan Laporan

Laporan menyajikan informasi transaksi, penyewa, kendaraan, status transaksi, pembayaran, dan denda sesuai ketersediaan data.
Penyaringan dilakukan berdasarkan periode yang dipilih. Hasil rincian dan rekapitulasi harus konsisten dengan data sumber.

### B.4. Pembagian Tanggung Jawab MVC

**Model:** mengambil dan mengolah data dasbor serta laporan.
**Controller:** mengendalikan akses, memvalidasi parameter, dan menyiapkan data untuk View.
**View:** menyajikan indikator, grafik donat, filter periode, dan laporan transaksi.

### B.5. Catatan Analisis

Temuan atau keputusan khusus: Agregasi kendaraan, pembayaran, dan denda perlu dipisahkan (subquery/agregasi terpisah) agar relasi one-to-many tidak menggandakan hasil.
Hal yang perlu diperhatikan saat implementasi: Konsistensi status pembayaran (`valid`), penanganan nilai NULL (`COALESCE`), validasi format tanggal `YYYY-MM-DD`, serta kesiapan aset Chart.js lokal pada AdminLTE 2.4.18.
**Status Analisis:** Selesai

## C. Implementasi Model Dasbor Analitik dan Laporan Transaksi

### C.1. Implementasi Model Dasbor

Model Dasbor diimplementasikan pada `application/models/Dasbor_model.php` menggunakan PHP dan MySQLi
prepared statement.
Model ini menyediakan method untuk:

- `getRingkasan()` mengambil enam indikator dasbor berdasarkan periode dan kriteria pada kueri.
- `getTransaksiPerStatus()` menghitung transaksi berdasarkan status penyewaan.
- `getTransaksiPerPeriode()` mengelompokkan transaksi berdasarkan bulan tanggal mulai sewa.
- `getPembayaranPerPeriode()` mengelompokkan pembayaran valid berdasarkan bulan waktu pembayaran.
- `getLaporanTransaksi()` mengambil laporan transaksi beserta jumlah kendaraan, total pembayaran
  valid, dan total denda.
  Method `ambilSatuBaris()` dan `ambilSemuaBaris()` digunakan untuk menjalankan prepared statement dan
  mengembalikan hasil kueri dalam bentuk array.
  Pengolahan data menggunakan subquery dan fungsi agregasi. Pada laporan transaksi, agregasi
  kendaraan, pembayaran, dan denda dilakukan secara terpisah agar relasi one-to-many tidak
  menggandakan nilai agregat per transaksi.
  Periode transaksi, kendaraan, transaksi selesai, dan denda mengikuti `t_sewa.tgl_mulai`. Periode
  pembayaran mengikuti `t_bayar.tgl_wkt_byr` dengan status pembayaran `valid`.

### D.1. Pengembangan Controller Admin

Controller Dasbor dikembangkan pada `application/controllers/Admin.php` dengan mengintegrasikan
`Dasbor_model.php`.
Pengembangan meliputi:

- Penerapan autentikasi admin melalui `require_admin_login()`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan parameter `tanggal_mulai` dan `tanggal_selesai`.
- Validasi format dan validitas tanggal serta urutan periode.
- Pemanggilan method Model untuk mengambil ringkasan indikator, transaksi berdasarkan status dan
  periode, serta pembayaran berdasarkan periode.
- Pengiriman data dan pesan kesalahan ke View `admin/index`.
- Pembatasan metode permintaan menggunakan method `wajibMetode()`.
  Validasi tanggal dilakukan melalui method `validasiTanggal()` dengan format `YYYY-MM-DD` dan zona
  waktu `Asia/Jakarta`.

### D.2. Implementasi Controller Laporan Transaksi

Controller Laporan dibuat pada `application/controllers/Laporan_controller.php` untuk menangani
halaman laporan transaksi.
Implementasi meliputi:

- Integrasi dengan `Dasbor_model.php`.
- Penerapan autentikasi admin melalui `require_admin_login()`.
- Pembatasan permintaan menggunakan metode HTTP `GET`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan dan validasi parameter `tanggal_mulai` dan `tanggal_selesai`.
- Pemanggilan method `getLaporanTransaksi()` untuk mengambil data laporan.
- Penghitungan rekapitulasi pembayaran dan denda dari baris laporan yang sama.
- Pengiriman data laporan, filter, rekapitulasi, dan pesan kesalahan ke View `admin/laporan_sewa`.
- Penanganan kesalahan pengambilan data dari Model.
  Validasi periode memastikan tanggal menggunakan format `YYYY-MM-DD`, merupakan tanggal kalender yang
  valid, dan tanggal mulai tidak melebihi tanggal selesai.

### E.1. Penambahan Route Laporan Transaksi

Route laporan transaksi ditambahkan pada `application/config/routes.php` dengan pemetaan:

- URL: `admin/laporan/sewa`
- Controller: `Laporan_controller`
- Method: `sewa()`
  Route tersebut digunakan untuk mengakses halaman laporan transaksi melalui Controller Laporan. Route
  yang telah tersedia dari P1–P13 tetap dipertahankan.

### E.2. Penambahan Menu Laporan Transaksi

Navigasi admin dikembangkan pada `application/views/templates/sidebar.php`.
Perubahan meliputi:

- Mengubah label Dashboard menjadi Dasbor Analitik.
- Menambahkan menu Laporan dengan submenu Laporan Sewa.
- Menghubungkan submenu dengan route `admin/laporan/sewa`.
- Menampilkan penanda aktif pada menu sesuai route yang sedang dibuka.
- Mempertahankan menu administrasi yang telah tersedia pada P1–P13.
  Navigasi menggunakan struktur menu AdminLTE 2.4.18 dan URL yang dibentuk melalui `site_url()`.

### E.3. Pemeriksaan Route dan Navigasi

Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan navigasi P14 telah terintegrasi dengan struktur menu aplikasi.

Aspek pemeriksaan meliputi:

1. Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa`.
2. Pemanggilan URL laporan mencapai proses pada method `sewa()`.
3. Menu Laporan memiliki tautan menuju route `admin/laporan/sewa`.
4. Menu Dasbor Analitik memiliki tautan menuju route dashboard.
5. Route dan menu administrasi P1-P13 tetap dipertahankan.
6. Pengendalian akses admin tetap mengikuti mekanisme autentikasi aplikasi.

| No. | Aspek Pemeriksaan                   | Hasil Aktual                                                                                                                                                           | Status |
| --- | ----------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------ |
| 1   | Pemetaan route laporan              | Route `admin/laporan/sewa` terdaftar di `routes.php` mengarah ke `Laporan_controller/sewa`.                                                                            | Sesuai |
| 2   | Pemanggilan method `sewa()`         | Akses melalui `index.php/admin/laporan/sewa` masuk ke `Laporan_controller::sewa()` dan memunculkan pesan `View tidak ditemukan.` karena view belum dibuat (tahap F.2). | Sesuai |
| 3   | Tautan menu Laporan                 | Submenu Laporan Sewa mengarah ke `site_url('admin/laporan/sewa')` dan aktif saat rute sesuai.                                                                          | Sesuai |
| 4   | Tautan menu Dasbor Analitik         | Menu Dasbor Analitik mengarah ke `site_url('admin')` dengan penanda aktif sesuai rute.                                                                                 | Sesuai |
| 5   | Keberlanjutan route dan menu P1-P13 | Menu dan fitur administrasi sebelumnya tetap tersedia dan dapat diakses.                                                                                               | Sesuai |
| 6   | Pengendalian akses admin            | Akses terproteksi `require_admin_login()` dan sesi admin aktif.                                                                                                        | Sesuai |

**Catatan temuan dan perbaikan:**

- URL tanpa `index.php` (`localhost/dpwl-2522500050/admin/laporan/sewa`) sempat mengembalikan Not Found, sedangkan `index.php/admin/laporan/sewa` berhasil memanggil `Laporan_controller::sewa()` hingga tahap pemanggilan view (`admin/laporan_sewa`). Perlu cek konfigurasi `mod_rewrite`/Apache Laragon bila ingin memakai URL tanpa `index.php`.

**Status Pemeriksaan E.3:** Sesuai

### F.1. Pengembangan View Dasbor Admin

View dasbor admin dikembangkan pada `application/views/admin/index.php`.
Hasil implementasi meliputi:

1. Enam indikator utama dasbor.
2. Filter periode berdasarkan tanggal mulai dan tanggal selesai.
3. Informasi periode yang dipilih.
4. Satu grafik Doughnut berdasarkan status transaksi.
5. Keterangan status dan jumlah transaksi.
6. Integrasi Chart.js menggunakan aset lokal AdminLTE 2.4.18.
7. Penanganan kondisi data kosong.
   **Catatan temuan dan perbaikan:**

- ...
  **Status Implementasi:** [Selesai]

### F.2. Pengembangan View Laporan Transaksi

View laporan transaksi dibuat pada `application/views/admin/laporan_sewa.php`.
Hasil implementasi meliputi:

1. Filter laporan berdasarkan tanggal mulai dan tanggal selesai.
2. Informasi periode laporan.
3. Rekapitulasi total pembayaran valid dan total denda.
4. Tabel rincian transaksi dan identitas penyewa.
5. Informasi periode sewa, kendaraan, dan status transaksi.
6. Total pembayaran valid dan total denda per transaksi.
7. Penanganan kondisi laporan tanpa data.
   **Catatan temuan dan perbaikan:**

- ...
  **Status Implementasi:** [Selesai]

### F.3. Pengujian View Dasbor dan Laporan Sewa

| No. | Skenario                                        | Hasil Aktual                                                                                                                                                                                                                                                                                                  | Status |
| --- | ----------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------ |
| 1   | Menampilkan dasbor analitik                     | Halaman `/admin` tampil dengan tema AdminLTE dan 6 kartu indikator: Total Transaksi `2`, Kendaraan Disewa `3`, Pembayaran Terverifikasi `4`, Nominal Pembayaran Valid `Rp 1.607.000`, Transaksi Selesai `1`, dan Denda Tercatat `1`.                                                                          | Sesuai |
| 2   | Filter periode dasbor                           | Rentang `01/12/2026` s.d. `22/12/2026` diterapkan melalui GET dan menampilkan ringkasan indikator serta grafik sesuai periode.                                                                                                                                                                                | Sesuai |
| 3   | Menampilkan grafik transaksi berdasarkan status | Grafik Doughnut tampil dengan keterangan `aktif`: `1`, `selesai`: `1`, dan Total Transaksi `2`.                                                                                                                                                                                                               | Sesuai |
| 4   | Menampilkan halaman Laporan Sewa                | Menu **Laporan > Laporan Sewa** mengarah ke `/admin/laporan/sewa` dan menampilkan filter, ringkasan, serta tabel laporan (badge `2 transaksi`).                                                                                                                                                               | Sesuai |
| 5   | Filter periode laporan                          | Rentang `01/12/2026` s.d. `22/12/2026` diterapkan dan menyaring data `INV/20261216/01` serta `INV/20261201/01`.                                                                                                                                                                                               | Sesuai |
| 6   | Menampilkan ringkasan pembayaran dan denda      | Info-box menampilkan Total Pembayaran Sewa `Rp 1.355.000` (akumulasi baris laporan: `Rp 500.000` + `Rp 855.000`) dan Total Denda `Rp 0`.                                                                                                                                                                      | Sesuai |
| 7   | Menampilkan tabel laporan transaksi             | Seluruh kolom tampil rapi: `INV/20261216/01` (Keysia Riski Amalia / `Keysiariski_`, `2026-12-16` s.d. `2026-12-17`, `12:46:13`, `1` kendaraan, `selesai`, `Rp 500.000`, denda `Rp 0`) dan `INV/20261201/01` (`2026-12-01` s.d. `2026-12-04`, `00:28:02`, `2` kendaraan, `aktif`, `Rp 855.000`, denda `Rp 0`). | Sesuai |
| 8   | Pengujian regresi menu dan fitur P1-P13         | Menu Manajemen Admin, Manajemen Kendaraan, Verifikasi Pembayaran, Pelunasan Transaksi, Serah Terima, Pengembalian Kendaraan, Denda Keterlambatan, dan Logout tetap tersedia.                                                                                                                                  | Sesuai |

Catatan pengujian:

- Tanggal pengujian: 22 Desember 2026
- Data uji: Periode `01/12/2026` s.d. `22/12/2026` pada workspace `dpwl-2522500050` (`INV/20261216/01` dan `INV/20261201/01`)
- Temuan: Terdapat selisih nilai antara kartu Nominal Pembayaran Valid di Dasbor Analitik (`Rp 1.607.000`, 4 pembayaran valid) dengan Total Pembayaran Sewa di Laporan Sewa (`Rp 1.355.000` dari penjumlahan 2 baris transaksi), serta Denda Tercatat `1` di dasbor sementara Total Denda pada laporan periode ini `Rp 0` (mengikuti perbedaan dasar tanggal/relasi kueri pada modul).
- Perbaikan: Belum dilakukan perubahan kode; dicatat sebagai observasi kesesuaian dasar perhitungan antar-halaman.
