<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Aktivitas</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css'); ?>">
  <style>
    @media print {
      .no-print {
        display: none;
      }
    }

    .ttd {
      margin-top: 60px;
      width: 300px;
      float: right;
      text-align: center;
    }

    .ttd .tanggal {
      margin-bottom: 80px;
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <h3 class="text-center">LAPORAN AKTIVITAS TEKNISI</h3>
  <hr>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="thead-dark">
        <tr>
          <th>Teknisi</th>
          <th>Bidang</th>
          <th>Tugas</th>
          <th>Pelanggan</th>
          <th>No. Kontak</th>
          <th>Alamat</th>
          <th>Tanggal</th>
          <th>Tim Teknisi</th>
          <th>Deskripsi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($dataAktivitas as $aktivitas): ?>
        <tr>
          <td><?= $aktivitas->teknisi; ?></td>
          <td><?= $aktivitas->bidang; ?></td>
          <td><?= $aktivitas->tugas; ?></td>
          <td><?= $aktivitas->pelanggan; ?></td>
          <td><?= $aktivitas->no_kontak; ?></td>
          <td><?= $aktivitas->alamat; ?></td>
          <td><?= date('d-m-Y', strtotime($aktivitas->tanggal)); ?></td>
          <td><?= $aktivitas->tim_teknisi; ?></td>
          <td><?= $aktivitas->deskripsi; ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Tanda Tangan -->
  <div class="ttd">
    <div class="tanggal">
      <?php
        date_default_timezone_set('Asia/Jakarta');
        echo "Dicetak pada: " . date('d-m-Y');
      ?>
    </div>
    <div>
      Mengetahui,<br>
      <b>Admin / Pimpinan</b>
    </div>
    <br><br><br>
    <div><u>(_____________________)</u></div>
  </div>

  <!-- Tombol Cetak -->
  <div class="no-print mt-5">
    <button onclick="window.print()" class="btn btn-primary">
      <i class="glyphicon glyphicon-print"></i> Cetak Laporan
    </button>
    <a href="<?= base_url('Aktivitas'); ?>" class="btn btn-default">
      <i class="glyphicon glyphicon-arrow-left"></i> Kembali
    </a>
  </div>
</div>

</body>
</html>
