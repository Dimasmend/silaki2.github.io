
<?php
  foreach ($dataTim_Teknisi as $tim_teknisi) {
    ?>
    <tr>
      <td style="min-width:230px;">
        <strong><?php echo $tim_teknisi->nama; ?></strong>
        <br>
        <small class="text-muted">
          <?php echo $tim_teknisi->total_anggota; ?> anggota
          <?php if ($tim_teknisi->created_at): ?>
            | Dibuat: <?php echo date('d/m/Y', strtotime($tim_teknisi->created_at)); ?>
          <?php endif; ?>
        </small>
      </td>
      <td style="min-width:300px;">
        <?php if (!empty($tim_teknisi->nama_anggota)): ?>
          <div class="anggota-list">
            <?php 
              $anggota_names = explode(', ', $tim_teknisi->nama_anggota);
              $anggota_ids = explode(',', $tim_teknisi->id_anggota);
              foreach ($anggota_names as $index => $nama): 
            ?>
              <span class="label label-info" style="margin: 2px; display: inline-block;">
                <i class="glyphicon glyphicon-user"></i> <?php echo $nama; ?>
              </span>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <span class="text-muted"><em>Tidak ada anggota</em></span>
        <?php endif; ?>
      </td>
      <td class="text-center" style="min-width:300px;">
        <div class="btn-group">
          <button class="btn btn-info btn-sm detail-tim" data-id="<?php echo $tim_teknisi->id; ?>" title="Detail Tim">
            <i class="glyphicon glyphicon-eye-open"></i> Detail
          </button>
          <?php if($userdata->level == 'admin') { ?>
          <button class="btn btn-warning btn-sm update-dataTim_Teknisi" data-id="<?php echo $tim_teknisi->id; ?>" title="Update Tim">
            <i class="glyphicon glyphicon-repeat"></i> Update
          </button>
          <button class="btn btn-danger btn-sm konfirmasiHapus-tim_teknisi" data-id="<?php echo $tim_teknisi->id; ?>" data-toggle="modal" data-target="#konfirmasiHapus" title="Hapus Tim">
            <i class="glyphicon glyphicon-remove-sign"></i> Delete
          </button>
          <?php } ?>
        </div>
      </td>
    </tr>
    <?php
  }
?>
