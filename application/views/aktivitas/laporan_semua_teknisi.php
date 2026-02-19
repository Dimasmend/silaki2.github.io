<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Laporan Aktivitas Semua Teknisi</title>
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
        .teknisi-section {
            margin-bottom: 40px;
            page-break-inside: avoid;
        }
        .teknisi-header {
            background: #3c8dbc;
            color: white;
            padding: 10px 15px;
            border-radius: 5px 5px 0 0;
            margin-bottom: 0;
        }
        .teknisi-content {
            border: 1px solid #ddd;
            border-top: none;
            padding: 15px;
            border-radius: 0 0 5px 5px;
        }
        .table-responsive {
            margin-top: 15px;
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
                    Laporan Aktivitas Semua Teknisi
                    <small>Laporan Lengkap Aktivitas Kerja</small>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="<?= base_url('home') ?>"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li><a href="<?= base_url('aktivitas/laporan_admin') ?>">Laporan Admin</a></li>
                    <li class="active">Semua Teknisi</li>
                </ol>
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">
                            <div class="box-header no-print">
                                <h3 class="box-title">Laporan Aktivitas Semua Teknisi</h3>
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
                                    <h2><strong>LAPORAN AKTIVITAS KERJA SEMUA TEKNISI</strong></h2>
                                    <h3>Periode: <?= date('d/m/Y') ?></h3>
                                    <p>Total Teknisi: <?= count($dataTeknisi) ?></p>
                                </div>

                                <!-- Laporan Per Teknisi -->
                                <?php if (!empty($dataTeknisi)): ?>
                                    <?php foreach ($dataTeknisi as $teknisi): ?>
                                        <div class="teknisi-section">
                                            <h4 class="teknisi-header">
                                                <i class="fa fa-user"></i> <?= $teknisi->nama ?>
                                                <span class="pull-right">
                                                    Total: <?= isset($aktivitas_semua[$teknisi->nama]) ? count($aktivitas_semua[$teknisi->nama]) : 0 ?> Aktivitas
                                                </span>
                                            </h4>
                                            
                                            <div class="teknisi-content">
                                                <?php if (isset($aktivitas_semua[$teknisi->nama]) && !empty($aktivitas_semua[$teknisi->nama])): ?>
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
                                                                <?php foreach ($aktivitas_semua[$teknisi->nama] as $aktivitas): ?>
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
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="alert alert-info text-center">
                                        <i class="fa fa-info-circle"></i> Tidak ada data teknisi
                                    </div>
                                <?php endif; ?>

                                <!-- Tanda Tangan -->
                                <div class="signature-section">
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
                                    <div class="signature-box">
                                        <div class="signature-line">
                                            <strong>Direktur</strong><br>
                                            Direktur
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