<div class="msg" style="display:none;">
  <?php echo @$this->session->flashdata('msg'); ?>
</div>

<div class="box">
    <div class="box-header">
        <form class="form-inline" method="POST" action="">
            <div class="row">
                <div class="form-group col-md-2">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="tanggal_dari">Dari Tanggal:</label>
                        </div>
                        <div class="col-md-12">
                            <input type="date" class="form-control" id="tanggal_dari" name="tanggal_dari" 
                                   value="<?php echo isset($filter_values['tanggal_dari']) ? $filter_values['tanggal_dari'] : ''; ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <div class="row">
                        <div class="col-md-12">
                           <label for="tanggal_sampai">Sampai Tanggal:</label>
                        </div>
                        <div class="col-md-12">
                             <input type="date" class="form-control" id="tanggal_sampai" name="tanggal_sampai"
                                    value="<?php echo isset($filter_values['tanggal_sampai']) ? $filter_values['tanggal_sampai'] : ''; ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="pelanggan">Pelanggan:</label>
                        </div>
                        <div class="col-md-12">
                            <select class="form-control" id="pelanggan" name="pelanggan">
                                <option value="">-- Pilih Pelanggan --</option>
                                <?php foreach ($dataPelanggan as $pelanggan): ?>
                                    <option value="<?php echo $pelanggan->id; ?>"
                                            <?php echo (isset($filter_values['pelanggan']) && $filter_values['pelanggan'] == $pelanggan->id) ? 'selected' : ''; ?>>
                                        <?php echo $pelanggan->nama; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="tim" class="text-left">Tim:</label>
                        </div>
                        <div class="col-md-12">
                            <select class="form-control" id="tim" name="tim">
                                <option value="">-- Pilih Tim --</option>
                                <?php foreach ($dataTim as $tim): ?>
                                    <option value="<?php echo $tim->id; ?>"
                                            <?php echo (isset($filter_values['tim']) && $filter_values['tim'] == $tim->id) ? 'selected' : ''; ?>>
                                        <?php echo $tim->nama; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="teknisi" class="text-center">Teknisi:</label>
                        </div>
                        <div class="col-md-12">
                            <?php if ($this->userdata->id_teknisi > 0): ?>
                                <?php foreach ($dataTeknisi as $teknisi): ?>
                                    <?php if ($teknisi->id == $this->userdata->id_teknisi): ?>
                                        <select class="form-control" id="teknisi" name="teknisi">
                                            <option value="<?php echo $teknisi->id; ?>" selected>
                                                <?php echo $teknisi->nama; ?>
                                            </option>
                                        </select>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <select class="form-control" id="teknisi" name="teknisi">
                                    <option value="">-- Pilih Teknisi --</option>
                                    <?php foreach ($dataTeknisi as $teknisi): ?>
                                        <option value="<?php echo $teknisi->id; ?>"
                                            <?php echo (isset($filter_values['teknisi']) && $filter_values['teknisi'] == $teknisi->id) ? 'selected' : ''; ?>>
                                            <?php echo $teknisi->nama; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="status" class="text-center">Status:</label>
                        </div>
                        <div class="col-md-12">
                            <select class="form-control" id="status" name="status">
                                <option value="">-- Pilih Status --</option>
                                <option value="belum diproses" <?php echo (isset($filter_values['status']) && $filter_values['status'] == 'belum diproses') ? 'selected' : ''; ?>>Belum Diproses</option>
                                <option value="sedang diproses" <?php echo (isset($filter_values['status']) && $filter_values['status'] == 'sedang diproses') ? 'selected' : ''; ?>>Sedang Diproses</option>
                                <option value="selesai" <?php echo (isset($filter_values['status']) && $filter_values['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" style="margin-top:20px;">
                <div class="form-group col-md-12 text-left">
                    <button type="submit" class="btn btn-success">Filter</button>
                    <button type="submit" name="action" value="print" class="btn btn-primary" target="_blank">
                        <i class="fa fa-print"></i> Print Laporan
                    </button>
                    <a href="<?php echo site_url('aktivitas/laporan'); ?>" class="btn btn-default">Reset Filter</a>
                </div>
            </div>
        </form>
    </div>

<div class="box-body">
  <table id="list-data" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Penugasan</th>
        <th>Tim</th>
        <th>Teknisi</th>
        <th>Tanggal</th>
        <th>Kegiatan</th>
        <th>Dokumentasi</th>
        <th>Catatan</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($dataAktivitas)): ?>
        <?php foreach ($dataAktivitas as $r): ?>
          <tr>
            <td>
              <?php
              echo '<small><strong>Pelanggan:</strong> ' . htmlspecialchars($r->pelanggan) . '</small><br>';
              echo '<small><strong>Alamat:</strong> ' . htmlspecialchars($r->alamat) . '</small><br>';
              echo '<small><strong>Deskripsi Penugasan:</strong> ' . htmlspecialchars($r->deskripsi_penugasan) . '</small><br>';
              ?>
            </td>
            <td>
              <small><?php echo htmlspecialchars($r->tim_teknisi); ?></small>
            </td>
            <td>
              <small><strong><?php echo htmlspecialchars($r->teknisi); ?></strong></small>
            </td>
            <td>
              <small>
                <?php 
                  echo htmlspecialchars(date('d/m/Y', strtotime($r->tanggal))); 
                ?>
              </small><br>
            </td>
            <td>
              <small><?php echo htmlspecialchars($r->deskripsi); ?></small><br>
            </td>
            <td>
              <small>
                <?php if (!empty($r->dokumentasi)): ?>
                  <button class="btn btn-info btn-xs" data-toggle="modal" data-target="#fotoModal-<?php echo $r->id; ?>">
                    Lihat Foto
                  </button>
                  
                  <!-- Modal -->
                  <div class="modal fade" id="fotoModal-<?php echo $r->id; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Foto Dokumentasi</h5>
                          <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                          </button>
                        </div>
                        <div class="modal-body text-center">
                          <img src="<?php echo base_url('uploads/dokumentasi/' . $r->dokumentasi); ?>" 
                               class="img-fluid" style="max-width: 100%; height: auto;">
                        </div>
                      </div>
                    </div>
                  </div>
                <?php else: ?>
                  <span class="text-muted">Tidak ada foto</span>
                <?php endif; ?>
              </small>
            </td>
            <td>
              <small><?php echo htmlspecialchars($r->catatan); ?></small><br>
            </td>
            <td>
              <?php
                    $status = htmlspecialchars($r->status);
                    $labelClass = 'label-default';
                    if ($status == 'belum diproses') {
                    $labelClass = 'label-danger';
                    } elseif ($status == 'sedang diproses') {
                    $labelClass = 'label-primary';
                    } elseif ($status == 'selesai') {
                    $labelClass = 'label-success';
                    }
                ?>
                <small>
                    <span class="label <?php echo $labelClass; ?>">
                    <?php echo $status; ?>
                    </span>
                </small>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td class="text-center"><em>Data aktivitas tidak ditemukan</em></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>


