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
        <small><strong><?php echo htmlspecialchars($r->teknisi); ?></strong></small><br>
        <small><strong>Bidang:</strong> <?php echo htmlspecialchars($r->bidang); ?></small><br>
        <small><strong>Tugas:</strong> <?php echo htmlspecialchars($r->tugas); ?></small><br>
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
                         class="img-responsive" style="max-width: 100%; height: auto;">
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
        <small>
          <span class="badge badge-<?php 
            echo ($r->status == 'selesai') ? 'success' : (($r->status == 'sedang diproses') ? 'warning' : 'danger'); 
          ?>">
            <?php echo ucfirst(htmlspecialchars($r->status)); ?>
          </span>
        </small>
      </td>
    </tr>
  <?php endforeach; ?>
<?php else: ?>
  <tr>
    <td colspan="8" class="text-center">
      <em>Tidak ada data aktivitas yang sesuai dengan filter.</em>
    </td>
  </tr>
<?php endif; ?>
