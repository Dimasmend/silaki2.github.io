<?php foreach ($dataAktivitas as $aktivitas): ?>
  <tr>
    <td><?php echo $aktivitas->teknisi; ?></td>
    <td><?php echo $aktivitas->bidang; ?></td>
    <td><?php echo $aktivitas->tugas; ?></td>
    <td><?php echo $aktivitas->pelanggan; ?></td>
    <td><?php echo $aktivitas->no_kontak; ?></td>
    <td><?php echo $aktivitas->alamat; ?></td>
    <td><?php echo $aktivitas->tanggal; ?></td>
    <td><?php echo $aktivitas->tim_teknisi; ?></td>
    <td><?php echo $aktivitas->deskripsi; ?></td>


    <td class="text-center" style="min-width:230px;">
      <button class="btn btn-warning update-dataAktivitas" data-id="<?php echo $aktivitas->id; ?>">
        <i class="glyphicon glyphicon-repeat"></i> Update
      </button>
      <button class="btn btn-danger konfirmasiHapus-aktivitas" data-id="<?php echo $aktivitas->id; ?>" data-toggle="modal" data-target="#konfirmasiHapus">
        <i class="glyphicon glyphicon-remove-sign"></i> Delete
      </button>
    </td>
  </tr>
<?php endforeach; ?>
