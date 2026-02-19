
<?php
  foreach ($dataTeknisi as $teknisi) {
    ?>
    <tr>
      <td style="min-width:230px;"><?php echo $teknisi->nama; ?></td>
      <td><?php echo $teknisi->username; ?></td>
      <td><?php echo $teknisi->password; ?></td>

      <!--<td><?php echo $teknisi->bidang; ?></td>
      <td><?php echo $teknisi->tugas; ?></td> -->
      <td><?php echo $teknisi->jenis_kelamin; ?></td>
      <td><?php echo $teknisi->agama; ?></td>
      <td><?php echo $teknisi->no_hp; ?></td>
      <td><?php echo $teknisi->alamat; ?></td>

      <td class="text-center" style="min-width:230px;">
        <button class="btn btn-warning update-dataTeknisi" data-id="<?php echo $teknisi->id; ?>"><i class="glyphicon glyphicon-repeat"></i> Update</button>
        <button class="btn btn-danger konfirmasiHapus-teknisi" data-id="<?php echo $teknisi->id; ?>" data-toggle="modal" data-target="#konfirmasiHapus"><i class="glyphicon glyphicon-remove-sign"></i> Delete</button>
      </td>
    </tr>
    <?php
  }
?>
