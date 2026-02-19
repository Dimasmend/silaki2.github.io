<?php foreach ($dataAktivitas as $r): ?>
  <tr>
    <td>
      <?php
      echo '<small><strong>Pelanggan:</strong> ' . htmlspecialchars($r->namaPelanggan) . '</small><br>';
      echo '<small><strong>Deskripsi:</strong> ' . htmlspecialchars($r->deskripsiPelanggan) . '</small><br>';
      echo '<small><strong>Penugasan:</strong> ' . htmlspecialchars($r->deskripsi_penugasan) . '</small><br>';
     
      ?>
    </td>
    <td>
      <small><?php echo htmlspecialchars($r->namaTim); ?></small>
    </td>
    <td>
      
      <small><strong><?php echo htmlspecialchars($r->namaTeknisi); ?></strong></small>
    </td>
    <td>
      <small>
        <?php 
          echo htmlspecialchars(date('d/m/Y', strtotime($r->tanggal_pengerjaan))); 
        ?>
      </small><br>
    </td>
    <td>
      <small><?php echo htmlspecialchars($r->kegiatan); ?></small><br>
    </td>
    
    <td>
      <small>
        <button class="btn btn-info btn-xs" data-toggle="modal" data-target="#fotoModal-<?php echo $r->id; ?>">
          Lihat Foto
        </button>
      </small>

      <!-- Modal -->
      <div class="modal fade" id="fotoModal-<?php echo $r->id; ?>" tabindex="-1" role="dialog" aria-labelledby="fotoModalLabel-<?php echo $r->id; ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="fotoModalLabel-<?php echo $r->id; ?>">Foto Dokumentasi</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body text-center">
              <?php if (!empty($r->dokumentasi)): ?>
                <?php
                $link = 'uploads/dokumentasi/' . $r->dokumentasi;
                ?>
                <img src="<?php echo base_url($link); ?>" alt="Foto Dokumentasi" class="img-fluid" style="max-width:100%; height:auto;">
              <?php else: ?>
                <p>Tidak ada foto dokumentasi.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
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
        } elseif ($status == 'ditangguhkan') {
          $labelClass = 'label-default';
        }

      ?>
      <small>
        <span class="label <?php echo $labelClass; ?>">
            <?php echo ucwords($status); ?>
        </span>
      </small>
    </td>

    <td class="text-center" style="min-width:230px;">
      <button class="btn btn-warning update-kegiatan" data-id="<?php echo $r->id; ?>">
        <i class="glyphicon glyphicon-repeat"></i> Update
      </button>
      <button class="btn btn-danger konfirmasiHapus-kegiatan" data-id="<?php echo $r->id; ?>" data-toggle="modal" data-target="#konfirmasiHapus">
        <i class="glyphicon glyphicon-remove-sign"></i> Delete
      </button>
    </td>
  </tr>
<?php endforeach; ?>
