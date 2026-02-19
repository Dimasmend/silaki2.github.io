
<?php
  foreach ($dataTim_Pelanggan as $tim ) {
    ?>
    <tr>
      <td><?php echo $tim->nama; ?></td>
      <td><?php echo $tim->deskripsi; ?></td>
      <td><?php echo $tim->nama_tim; ?></td>
      <td><?php echo $tim->nama_teknisi; ?></td>
      <td><?php echo $tim->tanggal_penugasan;?></td>
      <td><?php echo $tim->deskripsi_penugasan;?></td>
    <td>
        <?php
            if ($tim->status == 'belum diproses') {
                echo '<span class="label label-danger" style="font-size:small;">Belum Diproses</span>';
            } elseif ($tim->status == 'sedang diproses') {
                echo '<span class="label label-primary" style="font-size:small;">Sedang Diproses</span>';
            } elseif ($tim->status == 'selesai') {
                echo '<span class="label label-success" style="font-size:small;">Selesai</span>';
            } elseif ($tim->status == 'ditangguhkan') {
                echo '<span class="label label-default" style="font-size:small;">Ditangguhkan</span>';
            }
        ?>
    </td>
      <td class="text-center" style="min-width:230px;">
        <button class="btn btn-warning update-penugasan" data-id="<?php echo $tim->id; ?>"><i class="glyphicon glyphicon-repeat"></i> Update</button>
        <button class="btn btn-danger konfirmasiHapus-penugasan" data-id="<?php echo $tim->id; ?>" data-toggle="modal" data-target="#konfirmasiHapus"><i class="glyphicon glyphicon-remove-sign"></i> Delete</button>
      </td>
    </tr>
    <?php
  }
?>
