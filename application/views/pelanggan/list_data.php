
<?php
  foreach ($dataPelanggan as $pelanggan) {
    ?>
    <tr>
      <td style="min-width:230px;"><?php echo $pelanggan->nama; ?></td>
      <td><?php echo $pelanggan->no_kontak; ?></td>
      <td><?php echo $pelanggan->alamat; ?></td>
      <td><?php echo $pelanggan->tanggal; ?></td>
      <td><?php echo $pelanggan->deskripsi; ?></td>
      
     <?php   if($this->userdata->level == 'admin') {  ?>
      <td class="text-center" style="min-width:230px;">
        <button class="btn btn-warning update-dataPelanggan" data-id="<?php echo $pelanggan->id; ?>"><i class="glyphicon glyphicon-repeat"></i> Update</button>
        <button class="btn btn-danger konfirmasiHapus-pelanggan" data-id="<?php echo $pelanggan->id; ?>" data-toggle="modal" data-target="#konfirmasiHapus"><i class="glyphicon glyphicon-remove-sign"></i> Delete</button>
      </td>
      <?php } ?>
    </tr>
    <?php
  }
?>
