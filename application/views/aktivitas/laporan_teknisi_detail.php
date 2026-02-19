<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Laporan Aktivitas - <?= $teknisi_nama ?></title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/eksternal/font-awesome.min.css') ?>">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?= base_url('assets/eksternal/ionicons.min.css') ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('assets/login/dist/css/AdminLTE.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/login/dist/css/skins/_all-skins.min.css') ?>">
    
    <style>
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
        }
        .print-only { display: none; }
        .header-laporan {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .teknisi-info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .table-responsive {
            margin-top: 20px;
        }
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 50px;
            padding-top: 10px;
        }
    </style>
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header -->
            <section class="content-header no-print">
                <h1>
                    Laporan Aktivitas Teknisi
                    <small>Detail Aktivitas <?= $teknisi_nama ?></small>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="<?= base_url('home') ?>"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li><a href="<?= base_url('aktivitas/laporan_admin') ?>">Laporan Admin</a></li>
                    <li class="active">Detail <?= $teknisi_nama ?></li>
                </ol>
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">
                            <div class="box-header no-print">
                                <h3 class="box-title">Laporan Aktivitas <?= $teknisi_nama ?></h3>
                                <div class="box-tools pull-right">
                                    <button type="button" class="btn btn-success btn-sm" onclick="window.print()">
                                        <i class="fa fa-print"></i> Print Laporan
                                    </button>
                                    <a href="<?= base_url('aktivitas/laporan_admin') ?>" class="btn btn-primary btn-sm">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                            
                            <div class="box-body">
                                <!-- Header Laporan -->
                                <div class="header-laporan">
                                    <h2><strong>LAPORAN AKTIVITAS KERJA</strong></h2>
                                    <h3>Teknisi: <?= $teknisi_nama ?></h3>
                                    <p>Periode: <?= date('d/m/Y') ?></p>
                                </div>

                                <!-- Informasi Teknisi -->
                                <div class="teknisi-info">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Nama Teknisi:</strong> <?= $teknisi_nama ?>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Total Aktivitas:</strong> <?= count($dataAktivitas) ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tabel Aktivitas -->
                                <?php if (!empty($dataAktivitas)): ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th width="5%">No</th>
                                                    <th width="10%">Tanggal</th>
                                                    <th width="15%">Bidang</th>
                                                    <th width="15%">Tugas</th>
                                                    <th width="15%">Pelanggan</th>
                                                    <th width="10%">No Kontak</th>
                                                    <th width="15%">Alamat</th>
                                                    <th width="15%">Tim Teknisi</th>
                                                    <th width="30%">Deskripsi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no = 1; ?>
                                                <?php foreach ($dataAktivitas as $aktivitas): ?>
                                                    <tr>
                                                        <td><?= $no++ ?></td>
                                                        <td><?= date('d/m/Y', strtotime($aktivitas->tanggal)) ?></td>
                                                        <td><?= $aktivitas->bidang ?></td>
                                                        <td><?= $aktivitas->tugas ?></td>
                                                        <td><?= $aktivitas->pelanggan ?></td>
                                                        <td><?= $aktivitas->no_kontak ?></td>
                                                        <td><?= $aktivitas->alamat ?></td>
                                                        <td><?= $aktivitas->tim_teknisi ?></td>
                                                        <td><?= $aktivitas->deskripsi ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info text-center">
                                        <i class="fa fa-info-circle"></i> Tidak ada aktivitas untuk teknisi ini
                                    </div>
                                <?php endif; ?>

                                <!-- Tanda Tangan -->
                                <div class="signature-section">
                                    <div class="signature-box">
                                        <div class="signature-line">
                                            <strong><?= $teknisi_nama ?></strong><br>
                                            Teknisi
                                        </div>
                                    </div>
                                    <div class="signature-box">
                                        <div class="signature-line">
                                            <strong>Supervisor</strong><br>
                                            Supervisor
                                        </div>
                                    </div>
                                    <div class="signature-box">
                                        <div class="signature-line">
                                            <strong>Manager</strong><br>
                                            Manager
                                        </div>
                                    </div>
                                </div>

                                <!-- Footer -->
                                <div class="text-center" style="margin-top: 30px;">
                                    <small class="text-muted">
                                        Laporan ini dibuat pada: <?= date('d/m/Y H:i:s') ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- jQuery 3 -->
    <script src="<?= base_url('assets/login/plugins/jquery/jquery.min.js') ?>"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="<?= base_url('assets/bootstrap/js/bootstrap.min.js') ?>"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url('assets/login/dist/js/adminlte.min.js') ?>"></script>
</body>
</html> 