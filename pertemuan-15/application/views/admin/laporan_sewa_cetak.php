<?php
require APPPATH . 'views/templates/header.php';
require APPPATH . 'views/templates/sidebar.php';

$filter = $filter ?? ['tanggal_mulai' => '', 'tanggal_selesai' => ''];
$errors = $errors ?? [];
$laporan = $laporan ?? [];

$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$rupiah = static fn($value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');
$tanggal = static function ($value): string {
  $waktu = strtotime((string) $value);
  return $waktu === false ? (string) $value : date('d-m-Y', $waktu);
};
?>
<style>
  .cetak-laporan { max-width: 1100px; margin: 0 auto; padding: 20px; color: #222; }
  .cetak-laporan .judul { text-align: center; margin-bottom: 25px; }
  .cetak-laporan .judul h2 { margin: 0 0 6px; font-weight: bold; }
  .cetak-laporan .rekap { display: flex; gap: 18px; margin-bottom: 12px; }
  .cetak-laporan .rekap div { flex: 1; border: 1px solid #555; padding: 10px; }
  .cetak-laporan .rekap strong { display: block; font-size: 16px; margin-top: 4px; }
  .cetak-laporan .table > thead > tr > th,
  .cetak-laporan .table > tbody > tr > td { border: 1px solid #555; }
  .cetak-laporan .angka { text-align: right; white-space: nowrap; }

  @page { size: A4 landscape; margin: 10mm; }

  @media print {
    .main-header, .main-sidebar, .main-footer, .control-sidebar,
    .control-sidebar-bg, .no-print { display: none !important; }
    body, .wrapper, .content-wrapper { background: #fff !important; min-height: 0 !important; }
    .content-wrapper { margin: 0 !important; }
    .content, .box, .box-body { margin: 0 !important; padding: 0 !important; border: 0 !important; box-shadow: none !important; }
    .cetak-laporan { max-width: none; padding: 0; font-size: 11px; }
    .cetak-laporan tr { page-break-inside: avoid; }
  }
</style>
<div class="content-wrapper">
  <section class="content">
    <div class="box box-default">
      <div class="box-body">
        <?php if ($errors): ?>
          <div class="alert alert-danger">
            <ul><?php foreach ($errors as $pesan): ?><li><?= $e($pesan) ?></li><?php endforeach; ?></ul>
          </div>
        <?php else: ?>
          <div class="cetak-laporan">
            <div class="judul">
              <h2>LAPORAN SEWA KENDARAAN</h2>
              <div>Rekapitulasi transaksi penyewaan kendaraan</div>
            </div>

            <p><strong>Periode:</strong> <?= $e($tanggal($filter['tanggal_mulai'])) ?> s.d. <?= $e($tanggal($filter['tanggal_selesai'])) ?></p>

            <div class="rekap">
              <div>Total Pembayaran Sewa (Valid)<strong><?= $rupiah($total_pembayaran_sewa ?? 0) ?></strong></div>
              <div>Total Denda<strong><?= $rupiah($total_denda ?? 0) ?></strong></div>
              <div>Jumlah Transaksi<strong><?= count($laporan) ?> transaksi</strong></div>
            </div>

            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Kode Sewa</th>
                  <th>Penyewa</th>
                  <th>Tanggal Mulai</th>
                  <th>Tanggal Selesai</th>
                  <th>Waktu Ambil</th>
                  <th>Jumlah Kendaraan</th>
                  <th>Status</th>
                  <th>Pembayaran Valid</th>
                  <th>Total Denda</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($laporan === []): ?>
                  <tr><td colspan="10" class="text-center">Tidak terdapat transaksi sewa pada periode ini.</td></tr>
                <?php endif; ?>
                <?php foreach ($laporan as $i => $baris): ?>
                  <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= $e($baris['kode_sewa'] ?? '') ?></td>
                    <td><?= $e($baris['nm_lngkp'] ?? '') ?><br><small><?= $e($baris['user_plg'] ?? '') ?></small></td>
                    <td><?= $e($baris['tgl_mulai'] ?? '') ?></td>
                    <td><?= $e($baris['tgl_selesai'] ?? '') ?></td>
                    <td><?= $e($baris['wkt_ambil'] ?? '') ?></td>
                    <td class="text-center"><?= (int) ($baris['jumlah_kendaraan'] ?? 0) ?></td>
                    <td><?= $e($baris['status_sewa'] ?? '') ?></td>
                    <td class="angka"><?= $rupiah($baris['total_pembayaran_valid'] ?? 0) ?></td>
                    <td class="angka"><?= $rupiah($baris['total_denda'] ?? 0) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>

        <div class="no-print text-center">
          <?php if (!$errors): ?>
            <button type="button" class="btn btn-primary" onclick="window.print()">
              <i class="fa fa-print"></i> Cetak / Simpan sebagai PDF
            </button>
          <?php endif; ?>
          <a href="<?= $e(site_url('admin/laporan/sewa') . '?' . http_build_query($filter)) ?>" class="btn btn-default">
            <i class="fa fa-arrow-left"></i> Kembali ke Laporan
          </a>
        </div>
      </div>
    </div>
  </section>
</div>
<?php require APPPATH . 'views/templates/footer.php'; ?>
