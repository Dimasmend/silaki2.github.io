<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aktivitas</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print { display: none; }
        }
        .ttd {
            width: 300px;
            float: right;
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
        }
        .tanggal-cetak {
            margin-top: 30px;
            font-style: italic;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center">Laporan Data Aktivitas</h2>
    <button class="btn btn-primary no-print" onclick="window.print()">
        <span class="glyphicon glyphicon-print"></span> Print
    </button>
    <a href="<?= base_url('Aktivitas/laporan') ?>" class="btn btn-default no-print">
        <span class="glyphicon glyphicon-arrow-left"></span> Kembali
    </a>
    <br><br>
    <table class="table table-bordered table-striped" style="font-size: 12px; width: 100%;">
        <thead>
            <tr>
                <th>Teknisi</th>
                <th>Nama Pelanggan</th>
                <th>Kontak Pelanggan</th>
                <th>Alamat Pengerjaan</th>
                <th>Tanggal Pengerjaan</th>
                <th>Tim Teknisi</th>
                <th>Deskripsi Penugasan</th>
                <th>Deskripsi Kegiatan</th>
                <th>Catatan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($dataAktivitas)): ?>
                <?php foreach ($dataAktivitas as $aktivitas): ?>
                    <tr>
                        <td><?= htmlspecialchars($aktivitas->teknisi) ?></td>
                        <td><?= htmlspecialchars($aktivitas->pelanggan) ?></td>
                        <td><?= htmlspecialchars($aktivitas->no_kontak) ?></td>
                        <td><?= htmlspecialchars($aktivitas->alamat) ?></td>
                        <td><?= htmlspecialchars($aktivitas->tanggal) ?></td>
                        <td><?= htmlspecialchars($aktivitas->tim_teknisi) ?></td>
                        <td><?= htmlspecialchars($aktivitas->deskripsi_penugasan) ?></td>
                        <td><?= htmlspecialchars($aktivitas->deskripsi) ?></td>
                        <td><?= htmlspecialchars($aktivitas->catatan) ?></td>
                        <td><?= htmlspecialchars($aktivitas->status) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="10" class="text-center">Tidak ada data aktivitas.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="tanggal-cetak">
        Dicetak pada: <b><?= date('d-m-Y') ?></b>
    </div>
    <div class="ttd">
        <br><br>
        <p>Mengetahui,</p>
        <br><br><br>
        <p>(      Pimpinan      )</p>
    </div>
</div>
</body>
</html> 