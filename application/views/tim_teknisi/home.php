<div class="msg" style="display:none;">
  <?php echo @$this->session->flashdata('msg'); ?>
</div>

<div class="box">
  <div class="box-header">
    <?php if($userdata->level == 'admin') { ?>
    <div class="col-md-6" style="padding: 0;">
        <button class="form-control btn btn-primary" data-toggle="modal" data-target="#tambah-tim_teknisi"><i class="glyphicon glyphicon-plus-sign"></i> Tambah Data</button>
    </div>
    <div class="col-md-3" style="display: none;">
        <a href="<?php echo base_url('Tim_Teknisi/export'); ?>" class="form-control btn btn-default"><i class="glyphicon glyphicon glyphicon-floppy-save"></i> Export Data Excel</a>
    </div>
    <div class="col-md-3" style="display: none;">
        <button class="form-control btn btn-default" data-toggle="modal" data-target="#import-tim_teknisi"><i class="glyphicon glyphicon glyphicon-floppy-open"></i> Import Data Excel</button>
    </div>
    <?php } ?>
  </div>
  <!-- /.box-header -->
  <div class="box-body">
    <table id="list-data" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th style="width: 25%;">Nama Tim</th>
          <th style="width: 45%;">Anggota Tim</th>
          <th style="width: 30%; text-align: center;">Aksi</th>
        </tr>
      </thead>
      <tbody id="data-tim_teknisi">
        
      </tbody>
    </table>
  </div>
</div>

<?php echo $modal_tambah_tim_teknisi; ?>

<div id="tempat-modal"></div>

<?php show_my_confirm('konfirmasiHapus', 'hapus-dataTim_Teknisi', 'Hapus Data Ini?', 'Ya, Hapus Data Ini'); ?>
<?php
  $data['judul'] = 'Tim_Teknisi';
  $data['url'] = 'Tim_Teknisi/import';
  echo show_my_modal('modals/modal_import', 'import-tim_teknisi', $data);
?>

<!-- Modal Detail Tim -->
<div class="modal fade" id="detail-tim" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Detail Tim Teknisi</h4>
      </div>
      <div class="modal-body" id="detail-tim-content">
        <div class="text-center">
          <i class="fa fa-spinner fa-spin fa-2x"></i>
          <p>Loading...</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript for Enhanced Tim Teknisi Management -->
<script type="text/javascript">
$(document).ready(function() {
    'use strict';
    
    // Handle detail tim button
    $(document).on('click', '.detail-tim', function() {
        const timId = $(this).data('id');
        
        // Show modal
        $('#detail-tim').modal('show');
        
        // Reset content
        $('#detail-tim-content').html(`
            <div class="text-center">
                <i class="fa fa-spinner fa-spin fa-2x"></i>
                <p>Loading detail tim...</p>
            </div>
        `);
        
        // Load detail via AJAX
        $.post('<?= base_url("Tim_Teknisi/detail") ?>', 
            { id: timId },
            function(response) {
                if (response.status === 'success') {
                    displayTimDetail(response.data);
                } else {
                    $('#detail-tim-content').html(`
                        <div class="alert alert-danger">
                            <i class="fa fa-exclamation-triangle"></i>
                            ${response.message || 'Gagal memuat detail tim'}
                        </div>
                    `);
                }
            },
            'json'
        ).fail(function() {
            $('#detail-tim-content').html(`
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-triangle"></i>
                    Terjadi kesalahan saat memuat data
                </div>
            `);
        });
    });
    
    // Display tim detail function
    function displayTimDetail(data) {
        let anggotaHtml = '';
        
        if (data.anggota && data.anggota.length > 0) {
            anggotaHtml = '<div class="row">';
            data.anggota.forEach((member, index) => {
                const ketuaBadge = member.is_ketua ? '<span class="label label-warning">Ketua</span>' : '';
                anggotaHtml += `
                    <div class="col-md-6">
                        <div class="panel panel-default">
                            <div class="panel-body">
                                <i class="glyphicon glyphicon-user"></i>
                                <strong>${member.nama}</strong>                                
                            </div>
                        </div>
                    </div>
                `;
            });
            anggotaHtml += '</div>';
        } else {
            anggotaHtml = '<div class="alert alert-info">Belum ada anggota dalam tim ini</div>';
        }
        
        const detailHtml = `
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <tr style="display:none;">
                            <th style="width: 20%;">ID Tim</th>
                            <td>${data.id}</td>
                        </tr>
                        <tr>
                            <th>Nama Tim</th>
                            <td><strong>${data.nama}</strong></td>
                        </tr>
                        <tr>
                            <th>Total Anggota</th>
                            <td>
                                <span class="label label-primary">${data.total_anggota} orang</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Dibuat</th>
                            <td>${new Date(data.created_at).toLocaleDateString('id-ID')}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Update</th>
                            <td>${new Date(data.updated_at).toLocaleDateString('id-ID')}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <h4><i class="glyphicon glyphicon-users"></i> Anggota Tim</h4>
            ${anggotaHtml}
        `;
        
        $('#detail-tim-content').html(detailHtml);
    }
    
    // Enhanced error handling for existing buttons
    $(document).on('click', '.konfirmasiHapus-tim_teknisi', function() {
        const timId = $(this).data('id');
        $('#konfirmasiHapus').data('tim-id', timId);
    });
    
    // Update delete handling
    $(document).on('click', '.hapus-dataTim_Teknisi', function() {
        const timId = $('#konfirmasiHapus').data('tim-id');
        
        if (!timId) {
            alert('ID tim tidak ditemukan');
            return;
        }
        
        $.post('<?= base_url("Tim_Teknisi/delete") ?>', 
            { id: timId },
            function(response) {
                $('.form-msg').html(response).show();
                $('#konfirmasiHapus').modal('hide');
                
                // Reload data
                $('#data-tim_teknisi').load('<?= base_url("Tim_Teknisi/tampil") ?>');
                
                // Hide message after 3 seconds
                setTimeout(() => {
                    $('.form-msg').fadeOut();
                }, 3000);
            }
        ).fail(function() {
            alert('Terjadi kesalahan saat menghapus data');
        });
    });
    
    console.log('Tim Teknisi enhanced view loaded successfully');
});
</script>

<!-- Additional CSS for better display -->
<style>
.anggota-list .label {
    margin: 2px;
    padding: 5px 8px;
    font-size: 11px;
}

.btn-group .btn {
    margin: 1px;
}

#detail-tim .modal-dialog {
    width: 90%;
    max-width: 800px;
}

.panel {
    margin-bottom: 10px;
}

.panel-body {
    padding: 10px;
}

@media (max-width: 768px) {
    .btn-group {
        display: flex;
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin: 2px 0;
        width: 100%;
    }
    
    .anggota-list .label {
        display: block;
        margin: 3px 0;
        text-align: center;
    }
}
</style>