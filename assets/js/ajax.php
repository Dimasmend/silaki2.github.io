<script type="text/javascript">
	var MyTable = $('#list-data').dataTable({
		  "paging": true,
		  "lengthChange": true,
		  "searching": true,
		  "ordering": true,
		  "info": true,
		  "autoWidth": false
		});

	window.onload = function() {
		
		
		 
		<?php if ($page == 'teknisi') { ?>
			tampilTeknisi();
		<?php } ?>

		<?php if ($page == 'tim_teknisi') { ?>
			tampilTim_Teknisi();
		<?php } ?>

		<?php if ($page == 'pelanggan') { ?>
			tampilPelanggan();
		<?php } ?>

		<?php if ($page == 'timpelanggan') { ?>
			tampilTim_Pelanggan();
		<?php } ?>
		
		<?php if ($page == 'aktivitas') { ?>
			tampilKegiatan();
		<?php } ?>

		

		<?php
			if ($this->session->flashdata('msg') != '') {
				echo "effect_msg();";
			}
		?>
	}

	function refresh() {
		MyTable = $('#list-data').dataTable();
	}

	function effect_msg_form() {
		// $('.form-msg').hide();
		$('.form-msg').show(1000);
		setTimeout(function() { $('.form-msg').fadeOut(1000); }, 3000);
	}

	function effect_msg() {
		// $('.msg').hide();
		$('.msg').show(1000);
		setTimeout(function() { $('.msg').fadeOut(1000); }, 3000);
	}
	function tampilProduk() {
		$.get('<?php echo base_url('Production/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-produk').html(data);
			refresh();
		});
	}

	function tampilFinance() {
		$.get('<?php echo base_url('Finance/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-finance').html(data);
			refresh();
		});
	}

		function tampilTeknisi() {
		$.get('<?php echo base_url('Teknisi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-teknisi').html(data);
			refresh();
		});
	}

	function tampilTim_Teknisi() {
		$.get('<?php echo base_url('Tim_Teknisi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-tim_teknisi').html(data);
			refresh();
		});
	}


	function tampilAnggota_Tim_Teknisi() {
		$.get('<?php echo base_url('Anggota_Tim_Teknisi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-anggota_tim_teknisi').html(data);
			refresh();
		});
	}


	function tampilMaterial() {
		$.get('<?php echo base_url('Material/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-material').html(data);
			refresh();
		});
	}


	function tampilPeralatan() {
		$.get('<?php echo base_url('Peralatan/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-peralatan').html(data);
			refresh();
		});
	}


	function tampilPelanggan() {
		$.get('<?php echo base_url('Pelanggan/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-pelanggan').html(data);
			refresh();
		});
	}

	function tampilJadwal_Instalasi() {
		$.get('<?php echo base_url('Jadwal_Instalasi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-jadwal_instalasi').html(data);
			refresh();
		});
	}


	function tampilKontrak_Kerja() {
		$.get('<?php echo base_url('Kontrak_Kerja/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-kontrak_kerja').html(data);
			refresh();
		});
	}


	function tampilSurvey_Lokasi() {
		$.get('<?php echo base_url('Survey_Lokasi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-survey_lokasi').html(data);
			refresh();
		});
	}

	function tampilInstalasi() {
		$.get('<?php echo base_url('Instalasi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-instalasi').html(data);
			refresh();
		});
	}

	function tampilBerita_Acara() {
		$.get('<?php echo base_url('Berita_Acara/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-berita_acara').html(data);
			refresh();
		});
	}

	function tampilAktivitas() {
		/*
		$.get('<?php echo base_url('Aktivitas/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-aktivitas').html(data);
			refresh();
		});
		*/
	}

	function tampilKegiatan() {
		$.get('<?php echo base_url('Aktivitas/tampilkegiatan'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-kegiatan').html(data);
			refresh();
		});
	}

	//PEGAWAI	

	function tampilPegawai() {
		$.get('<?php echo base_url('Pegawai/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-pegawai').html(data);
			refresh();
		});
	}

	var id_pegawai;
	$(document).on("click", ".konfirmasiHapus-pegawai", function() {
		id_pegawai = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataPegawai", function() {
		var id = id_pegawai;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Pegawai/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilPegawai();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataPegawai", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Pegawai/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#update-pegawai').modal('show');
		})
	})

	$('#form-tambah-pegawai').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Pegawai/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilPegawai();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-pegawai").reset();
				$('#tambah-pegawai').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$(document).on('submit', '#form-update-pegawai', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Pegawai/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilPegawai();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-pegawai").reset();
				$('#update-pegawai').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-pegawai').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-pegawai').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})


	//Produk

	$('#form-tambah-produk').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Production/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilProduk();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-produk").reset();
				$('#tambah-produk').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	var id_produk;
	$(document).on("click", ".konfirmasiHapus-production", function() {
		id_produk = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataProduk", function() {
		var id = id_produk;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Production/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilProduk();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataProduction", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Production/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			// console.log(data);
			$('#tempat-modal').html(data);
			$('#update-produk').modal('show');
		})
	})

	$(document).on('submit', '#form-update-produk', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Production/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilProduk();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-produk").reset();
				$('#update-produk').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-produk').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-produk').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})


	//Finance

	$('#form-tambah-finance').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Finance/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			// console.log(data)
			var out = jQuery.parseJSON(data);

			tampilFinance();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-finance").reset();
				$('#tambah-finance').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	var id_finance;
	$(document).on("click", ".konfirmasiHapus-finance", function() {
		id_finance = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataFinance", function() {
		var id = id_finance;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Finance/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			window.location.reload();
			tampilProduk();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on('submit', '#form-update-finance', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Finance/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilProduk();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-finance").reset();
				$('#update-finance').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
				window.location.reload();
			}
		})

		e.preventDefault();
	});


	$(document).on("click", ".update-dataFinance", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Finance/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			// console.log(data)
			$('#tempat-modal').html(data);
			$('#update-finance').modal('show');

			// $('#update-kota').modal('show');
		})
	})

	$('#tambah-finance').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-finance').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})


	//Kota
	function tampilKota() {
		$.get('<?php echo base_url('Kota/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-kota').html(data);
			refresh();
		});
	}

	var id_kota;
	$(document).on("click", ".konfirmasiHapus-kota", function() {
		id_kota = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataKota", function() {
		var id = id_kota;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Kota/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilKota();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataKota", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Kota/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#update-kota').modal('show');
		})
	})

	$(document).on("click", ".detail-dataKota", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Kota/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-kota').modal('show');
		})
	})

	$('#form-tambah-kota').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Kota/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilKota();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-kota").reset();
				$('#tambah-kota').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$(document).on('submit', '#form-update-kota', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Kota/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilKota();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-kota").reset();
				$('#update-kota').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-kota').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-kota').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	//Posisi
	function tampilPosisi() {
		$.get('<?php echo base_url('Posisi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-posisi').html(data);
			refresh();
		});
	}

	var id_posisi;
	$(document).on("click", ".konfirmasiHapus-posisi", function() {
		id_posisi = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataPosisi", function() {
		var id = id_posisi;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Posisi/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilPosisi();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataPosisi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Posisi/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#update-posisi').modal('show');
		})
	})

	$(document).on("click", ".detail-dataPosisi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Posisi/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-posisi').modal('show');
		})
	})

	$('#form-tambah-posisi').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Posisi/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilPosisi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-posisi").reset();
				$('#tambah-posisi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-posisi', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Posisi/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilPosisi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-posisi").reset();
				$('#update-posisi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-posisi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-posisi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})


//Teknisi
	function tampilTeknisi() {
		$.get('<?php echo base_url('Teknisi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-teknisi').html(data);
			refresh();
		});
	}

	var id_teknisi;
	$(document).on("click", ".konfirmasiHapus-teknisi", function() {
		id_teknisi = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataTeknisi", function() {
		var id = id_teknisi;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Teknisi/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilTeknisi();
			$('.msg').html(data);
			effect_msg();
		})
	})


	$(document).on("click", ".update-dataTeknisi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Teknisi/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-teknisi').modal('show');
		})
	})



	$(document).on("click", ".detail-dataTeknisi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Teknisi/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-teknisi').modal('show');
		})
	})

	$('#form-tambah-teknisi').submit(function(e) {
		var data = $(this).serialize();
		
		// Debug: log the form data
		console.log('Form data being submitted:', data);

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Teknisi/prosesTambah'); ?>',
			data: data,
			beforeSend: function() {
				console.log('Sending AJAX request...');
			}
		})
		.done(function(data) {
			console.log('AJAX response received:', data);
			var out = jQuery.parseJSON(data);

			tampilTeknisi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-teknisi").reset();
				$('#tambah-teknisi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})
		.fail(function(xhr, status, error) {
			console.log('AJAX request failed:', error);
			console.log('Status:', status);
			console.log('Response:', xhr.responseText);
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-teknisi', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Teknisi/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilTeknisi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-teknisi").reset();
				$('#update-teknisi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-teknisi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-teknisi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})



//Tim Teknisi
	function tampilTim_Teknisi() {
		$.get('<?php echo base_url('Tim_Teknisi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-tim_teknisi').html(data);
			refresh();
		});
	}

	var id_tim_teknisi;
	$(document).on("click", ".konfirmasiHapus-tim_teknisi", function() {
		id_tim_teknisi = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataTim_Teknisi", function() {
		var id = id_tim_teknisi;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Tim_Teknisi/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilTim_Teknisi();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataTim_Teknisi", function() {
		var id = $(this).attr("data-id");

		if (!id) {
			alert('Error: ID tim tidak ditemukan');
			return;
		}

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Tim_Teknisi/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			
			// Show the update modal
   			$('#update-tim_teknisi').modal('show');
		})
		.fail(function(xhr, status, error) {
			console.error('Error loading update modal:', error);
			alert('Gagal memuat form update. Silakan coba lagi.');
		})
	})



	$(document).on("click", ".detail-dataTim_Teknisi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Tim_Teknisi/detail'); ?>",
			data: "id=" + id
		})
		.done(function(response) {
			try {
				var data = jQuery.parseJSON(response);
				
				if (data.status === 'success') {
					// Create detail modal HTML
					var modalHtml = `
						<div class="modal fade" id="detail-tim_teknisi" tabindex="-1" role="dialog">
							<div class="modal-dialog modal-lg" role="document">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h4 class="modal-title">Detail Tim Teknisi</h4>
									</div>
									<div class="modal-body">
										<div class="row">
											<div class="col-md-6">
												<h5><strong>Informasi Tim</strong></h5>
												<table class="table table-bordered">
													<tr><td><strong>ID Tim</strong></td><td>${data.data.id}</td></tr>
													<tr><td><strong>Nama Tim</strong></td><td>${data.data.nama}</td></tr>
													<tr><td><strong>Total Anggota</strong></td><td>${data.data.total_anggota}</td></tr>
													<tr><td><strong>Dibuat</strong></td><td>${data.data.created_at}</td></tr>
													<tr><td><strong>Diupdate</strong></td><td>${data.data.updated_at}</td></tr>
												</table>
											</div>
											<div class="col-md-6">
												<h5><strong>Daftar Anggota</strong></h5>
												<div class="table-responsive">
													<table class="table table-striped table-bordered" id="tabel-detail-anggota">
														<thead>
															<tr>
																<th>Urutan</th>
																<th>Nama Teknisi</th>
																<th>Status</th>
															</tr>
														</thead>
														<tbody>
					`;
					
					// Add anggota rows
					if (data.data.anggota && data.data.anggota.length > 0) {
						data.data.anggota.forEach(function(anggota) {
							var status = anggota.is_ketua ? '<span class="label label-success">Ketua</span>' : '<span class="label label-info">Anggota</span>';
							modalHtml += `
								<tr>
									<td>${anggota.urutan}</td>
									<td>${anggota.nama}</td>
									<td>${status}</td>
								</tr>
							`;
						});
					} else {
						modalHtml += '<tr><td colspan="3" class="text-center">Tidak ada anggota</td></tr>';
					}
					
					modalHtml += `
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
									</div>
								</div>
							</div>
						</div>
					`;
					
					// Remove existing modal and add new one
					$('#detail-tim_teknisi').remove();
					$('body').append(modalHtml);
					$('#detail-tim_teknisi').modal('show');
					
					// Initialize DataTable for anggota
					$('#tabel-detail-anggota').dataTable({
						"paging": false,
						"lengthChange": false,
						"searching": false,
						"ordering": true,
						"info": false,
						"autoWidth": false
					});
					
				} else {
					alert('Error: ' + data.message);
				}
			} catch (e) {
				console.error('Error parsing response:', e);
				alert('Terjadi kesalahan saat memuat detail tim');
			}
		})
		.fail(function() {
			alert('Gagal memuat detail tim teknisi');
		})
	})

	$('#form-tambah-tim_teknisi').submit(function(e) {
		var data = $(this).serialize();

		// Additional validation for checklist
		var checkedBoxes = $('.anggota-checkbox:checked');
		if (checkedBoxes.length < 1) {
			alert('Minimal harus memilih 1 anggota tim!');
			e.preventDefault();
			return false;
		}

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Tim_Teknisi/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilTim_Teknisi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-tim_teknisi").reset();
				
				// Reset checklist manager if exists
				if (typeof window.timTeknisiChecklistManager !== 'undefined') {
					window.timTeknisiChecklistManager.resetForm();
				}
				
				$('#tambah-tim_teknisi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-tim_teknisi', function(e){
		// Use TimTeknisiUpdateChecklistManager to handle form submission
		if (typeof window.timTeknisiUpdateChecklistManager !== 'undefined') {
			if (!window.timTeknisiUpdateChecklistManager.handleFormSubmit(e)) {
				return false;
			}
		}

		var data = $(this).serialize();
		console.log('Update form data being sent:', data);

		// Additional validation for checklist
		var checkedBoxes = $('.update-anggota-checkbox:checked');
		console.log('Update checked boxes count:', checkedBoxes.length);
		console.log('Update checked boxes values:', checkedBoxes.map(function() { return $(this).val(); }).get());
		
		if (checkedBoxes.length < 1) {
			alert('Minimal harus memilih 1 anggota tim!');
			e.preventDefault();
			return false;
		}

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Tim_Teknisi/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilTim_Teknisi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-tim_teknisi").reset();
				
				// Reset update checklist manager if exists
				if (typeof window.timTeknisiUpdateChecklistManager !== 'undefined') {
					window.timTeknisiUpdateChecklistManager.resetForm();
				}
				
				$('#update-tim_teknisi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-tim_teknisi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-tim_teknisi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})


//Anggota Tim Teknisi
	function tampilAnggota_Tim_Teknisi() {
		$.get('<?php echo base_url('Anggota_Tim_Teknisi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-anggota_tim_teknisi').html(data);
			refresh();
		});
	}

	var id_anggota_tim_teknisi;
	$(document).on("click", ".konfirmasiHapus-anggota_tim_teknisi", function() {
		id_anggota_tim_teknisi = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataAnggota_Tim_Teknisi", function() {
		var id = id_anggota_tim_teknisi;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Anggota_Tim_Teknisi/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilAnggota_Tim_Teknisi();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataAnggota_Tim_Teknisi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Anggota_Tim_Teknisi/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-anggota_tim_teknisi').modal('show');
		})
	})



	$(document).on("click", ".detail-dataAnggota_Tim_Teknisi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Anggota_Tim_Teknisi/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-anggota_tim_teknisi').modal('show');
		})
	})

	$('#form-tambah-anggota_tim_teknisi').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Anggota_Tim_Teknisi/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilAnggota_Tim_Teknisi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-anggota_tim_teknisi").reset();
				$('#tambah-anggota_tim_teknisi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-anggota_tim_teknisi', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Anggota_Tim_Teknisi/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilAnggota_Tim_Teknisi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-anggota_tim_teknisi").reset();
				$('#update-anggota_tim_teknisi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-anggota_tim_teknisi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-anggota_tim_teknisi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})



//Material
	function tampilMaterial() {
		$.get('<?php echo base_url('Material/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-material').html(data);
			refresh();
		});
	}

	var id_material;
	$(document).on("click", ".konfirmasiHapus-material", function() {
		id_material = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataMaterial", function() {
		var id = id_material;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Material/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilMaterial();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataMaterial", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Material/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-material').modal('show');
		})
	})



	$(document).on("click", ".detail-dataMaterial", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Material/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-material').modal('show');
		})
	})

	$('#form-tambah-material').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Material/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilMaterial();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-material").reset();
				$('#tambah-material').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-material', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Material/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilMaterial();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-material").reset();
				$('#update-material').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-material').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-material').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})



//Peralatan
	function tampilPeralatan() {
		$.get('<?php echo base_url('Peralatan/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-peralatan').html(data);
			refresh();
		});
	}

	var id_peralatan;
	$(document).on("click", ".konfirmasiHapus-peralatan", function() {
		id_peralatan = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataPeralatan", function() {
		var id = id_peralatan;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Peralatan/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilPeralatan();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataPeralatan", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Peralatan/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-peralatan').modal('show');
		})
	})



	$(document).on("click", ".detail-dataPeralatan", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Peralatan/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-peralatan').modal('show');
		})
	})

	$('#form-tambah-peralatan').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Peralatan/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilPeralatan();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-peralatan").reset();
				$('#tambah-peralatan').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-peralatan', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Peralatan/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilPeralatan();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-peralatan").reset();
				$('#update-peralatan').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-peralatan').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-peralatan').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})	



//Pelanggan
	function tampilPelanggan() {
		$.get('<?php echo base_url('Pelanggan/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-pelanggan').html(data);
			refresh();
		});
	}

	var id_pelanggan;
	$(document).on("click", ".konfirmasiHapus-pelanggan", function() {
		id_pelanggan = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataPelanggan", function() {
		var id = id_pelanggan;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Pelanggan/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilPelanggan();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataPelanggan", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Pelanggan/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-pelanggan').modal('show');
		})
	})



	$(document).on("click", ".detail-dataPelanggan", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Pelanggan/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-pelanggan').modal('show');
		})
	})

	$('#form-tambah-pelanggan').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Pelanggan/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilPelanggan();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-pelanggan").reset();
				$('#tambah-pelanggan').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-pelanggan', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Pelanggan/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilPelanggan();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-pelanggan").reset();
				$('#update-pelanggan').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-pelanggan').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-pelanggan').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})




//Jadwal_Instalasi
	function tampilJadwal_Instalasi() {
		$.get('<?php echo base_url('Jadwal_Instalasi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-jadwal_instalasi').html(data);
			refresh();
		});
	}

	var id_jadwal_instalasi;
	$(document).on("click", ".konfirmasiHapus-jadwal_instalasi", function() {
		id_jadwal_instalasi = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataJadwal_Instalasi", function() {
		var id = id_jadwal_instalasi;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Jadwal_Instalasi/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilJadwal_Instalasi();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataJadwal_Instalasi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Jadwal_Instalasi/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-jadwal_instalasi').modal('show');
		})
	})



	$(document).on("click", ".detail-dataJadwal_Instalasi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Jadwal_Instalasi/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-jadwal_instalasi').modal('show');
		})
	})

	$('#form-tambah-jadwal_instalasi').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Jadwal_Instalasi/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilJadwal_Instalasi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-jadwal_instalasi").reset();
				$('#tambah-jadwal_instalasi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-jadwal_instalasi', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Jadwal_Instalasi/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilJadwal_Instalasi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-jadwal_instalasi").reset();
				$('#update-jadwal_instalasi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-jadwal_instalasi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-jadwal_instalasi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})



//Kontrak_Kerja
	function tampilKontrak_Kerja() {
		$.get('<?php echo base_url('Kontrak_Kerja/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-kontrak_kerja').html(data);
			refresh();
		});
	}

	var id_kontrak_kerja;
	$(document).on("click", ".konfirmasiHapus-kontrak_kerja", function() {
		id_kontrak_kerja = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataKontrak_Kerja", function() {
		var id = id_kontrak_kerja;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Kontrak_Kerja/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilKontrak_Kerja();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataKontrak_Kerja", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Kontrak_Kerja/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-kontrak_kerja').modal('show');
		})
	})



	$(document).on("click", ".detail-dataKontrak_Kerja", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Kontrak_Kerja/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-kontrak_kerja').modal('show');
		})
	})

	$('#form-tambah-kontrak_kerja').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Kontrak_Kerja/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilKontrak_Kerja();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-kontrak_kerja").reset();
				$('#tambah-kontrak_kerja').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-kontrak_kerja', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Kontrak_Kerja/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilKontrak_Kerja();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-kontrak_kerja").reset();
				$('#update-kontrak_kerja').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-kontrak_kerja').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-kontrak_kerja').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})


//Survey_Lokasi
	function tampilSurvey_Lokasi() {
		$.get('<?php echo base_url('Survey_Lokasi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-survey_lokasi').html(data);
			refresh();
		});
	}

	var id_survey_lokasi;
	$(document).on("click", ".konfirmasiHapus-survey_lokasi", function() {
		id_survey_lokasi = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataSurvey_Lokasi", function() {
		var id = id_survey_lokasi;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Survey_Lokasi/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilSurvey_Lokasi();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataSurvey_Lokasi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Survey_Lokasi/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-survey_lokasi').modal('show');
		})
	})



	$(document).on("click", ".detail-dataSurvey_Lokasi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Survey_Lokasi/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-survey_lokasi').modal('show');
		})
	})

	$('#form-tambah-survey_lokasi').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Survey_Lokasi/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilSurvey_Lokasi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-survey_lokasi").reset();
				$('#tambah-survey_lokasi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-survey_lokasi', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Survey_Lokasi/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilSurvey_Lokasi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-survey_lokasi").reset();
				$('#update-survey_lokasi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-survey_lokasi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-survey_lokasi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})


//Instalasi
	function tampilInstalasi() {
		$.get('<?php echo base_url('Instalasi/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-instalasi').html(data);
			refresh();
		});
	}

	var id_instalasi;
	$(document).on("click", ".konfirmasiHapus-instalasi", function() {
		id_instalasi = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataInstalasi", function() {
		var id = id_instalasi;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Instalasi/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilInstalasi();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataInstalasi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Instalasi/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-instalasi').modal('show');
		})
	})



	$(document).on("click", ".detail-dataInstalasi", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Instalasi/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-instalasi').modal('show');
		})
	})

	$('#form-tambah-instalasi').submit(function(e) {
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Instalasi/prosesTambah'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilInstalasi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-instalasi").reset();
				$('#tambah-instalasi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});


	$(document).on('submit', '#form-update-instalasi', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Instalasi/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilInstalasi();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-instalasi").reset();
				$('#update-instalasi').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-instalasi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-instalasi').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})		


//Berita_Acara
		function tampilBerita_Acara() {
		$.get('<?php echo base_url('Berita_Acara/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-berita_acara').html(data);
			refresh();
		});
	}

	var id_berita_acara;
	$(document).on("click", ".konfirmasiHapus-berita_acara", function() {
		id_berita_acara = $(this).attr("data-id");
	})
	$(document).on("click", ".hapus-dataBerita_Acara", function() {
		var id = id_berita_acara;

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Berita_Acara/delete'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilBerita_Acara();
			$('.msg').html(data);
			effect_msg();
		})
	})

	$(document).on("click", ".update-dataBerita_Acara", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Berita_Acara/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-berita_acara').modal('show');
		})
	})



	$(document).on("click", ".detail-dataBerita_Acara", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Berita_Acara/detail'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-berita_acara').modal('show');
		})
	})

//Tambah Berita Acara

	$("#form-tambah-berita_acara").submit(function(e) {
  e.preventDefault();

  var formData = new FormData(this);

  $.ajax({
    type: "POST",
    url: "<?= base_url('Berita_Acara/prosesTambah') ?>", // ← Pastikan ini benar!
    data: formData,
    contentType: false,
    processData: false,
    cache: false,
    success: function(response) {
      console.log(response);
      $("#tambah-berita_acara").modal('hide');
      tampilBerita_Acara(); // reload list
    },
    error: function(xhr) {
      console.log(xhr.responseText);
      alert("Terjadi kesalahan saat mengirim data: " + xhr.statusText);
    }
  });
});





//Aktivitas
		function tampilAktivitas() {
		$.get('<?php echo base_url('Aktivitas/tampil'); ?>', function(data) {
			MyTable.fnDestroy();
			$('#data-aktivitas').html(data);
			refresh();
		});
	}

	var id_aktivitas;
	$(document).on("click", ".konfirmasiHapus-aktivitas", function() {
		id_aktivitas = $(this).attr("data-id");
		console.log('ID aktivitas yang akan dihapus:', id_aktivitas);
	})
	$(document).on("click", ".hapus-dataAktivitas", function() {
		var id = id_aktivitas;
		console.log('Mengirim request hapus untuk id:', id);
		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Aktivitas/delete'); ?>",
			data: "id=" + id
		})
		.done(function(data) {
			console.log('Response dari server:', data);
			$('#konfirmasiHapus').modal('hide');
			tampilAktivitas();
			$('.msg').html(data);
			effect_msg();
		});
	})

	$(document).on("click", ".update-dataAktivitas", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Aktivitas/update'); ?>",
			data: "id=" + id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-aktivitas').modal('show');
		})
	})



	$(document).on("click", ".detail-dataAktivitas", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Aktivitas/detail'); ?>",
			data: "id=" + id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
			$('#tabel-detail').dataTable({
				  "paging": true,
				  "lengthChange": false,
				  "searching": true,
				  "ordering": true,
				  "info": true,
				  "autoWidth": false
				});
			$('#detail-aktivitas').modal('show');
		})
	})

//Tambah Aktivitas

	$("#form-tambah-aktivitas").submit(function(e) {
  e.preventDefault();

  var formData = new FormData(this);

  $.ajax({
    type: "POST",
    url: "<?= base_url('Aktivitas/prosesTambah') ?>", // ← Pastikan ini benar!
    data: formData,
    contentType: false,
    processData: false,
    cache: false,
    success: function(response) {
      console.log(response);
      $("#tambah-aktivtas").modal('hide');
      tampilAktivitas(); // reload list
    },
    error: function(xhr) {
      console.log(xhr.responseText);
      alert("Terjadi kesalahan saat mengirim data: " + xhr.statusText);
    }
  });
});

	$(document).on('submit', '#form-update-aktivitas', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('Aktivitas/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);

			tampilAktivitas();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-aktivitas").reset();
				$('#update-aktivitas').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})

		e.preventDefault();
	});

	$('#tambah-aktivitas').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-aktivitas').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	// ============================================
	// TIM PELANGGAN ATAU PENUGASAN FUNCTIONS
	// ============================================
	
	function tampilTim_Pelanggan() {
		$.get('<?php echo base_url(); ?>timpelanggan/tampil', function(data) {
			MyTable.fnDestroy();
			$('#data-tim-pelanggan').html(data);
			refresh();
		});
	}

	

	$('#form-tambah-penugasan').submit(function(e) {
		var data = $(this).serialize();
		
		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('timpelanggan/tambah'); ?>',
			data: data,
			beforeSend: function() {
				console.log('Sending AJAX request...');
			}
		})
		.done(function(data) {
			console.log('AJAX response received:', data);
			var out = jQuery.parseJSON(data);

			tampilTim_Pelanggan();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-penugasan").reset();
				$('#tambah-penugasan').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
		})
		.fail(function(xhr, status, error) {
			console.log('AJAX request failed:', error);
			console.log('Status:', status);
			console.log('Response:', xhr.responseText);
		})

		e.preventDefault();
	});

	$(document).on("click", ".update-penugasan", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('timpelanggan/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-penugasan').modal('show');
		})
	})


	$(document).on('submit', '#form-update-penugasan', function(e){
		var data = $(this).serialize();

		$.ajax({
			method: 'POST',
			url: '<?php echo base_url('timpelanggan/prosesUpdate'); ?>',
			data: data
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);
			
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-penugasan").reset();
				$('#update-penugasan').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
			tampilTim_Pelanggan();
		})

		e.preventDefault();
	});

	$('#tambah-tambah-penugasan').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-penugasan').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})


	var id_penugasan;
	$(document).on("click", ".konfirmasiHapus-penugasan", function() {
		id_penugasan = $(this).attr("data-id");
	})
	
	$(document).on("click", ".hapus-dataPenugasan", function() {
		var id = id_penugasan;
		// alert("Hapus data penugasan dengan ID: " + id);

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('timpelanggan/delete'); ?>",
			data: "id=" + id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilTim_Pelanggan();
			$('.msg').html(data);
			effect_msg();
		})
			
	})


	// ============================================
	// KEGIATAN FUNCTIONS
	// ============================================
	
		

	$('#form-tambah-kegiatan').submit(function(e) {
		var data = $(this).serialize();
		
		var formData = new FormData(this);

		$.ajax({
			type: 'POST',
			url: '<?php echo base_url('Aktivitas/tambah'); ?>',
			data: formData,
			contentType: false,
			processData: false,
			cache: false,
			beforeSend: function() {
				console.log('Sending AJAX request...');
			}
		})
		.done(function(data) {
			console.log('AJAX response received:', data);
			var out = jQuery.parseJSON(data);

			tampilKegiatan();
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-tambah-kegiatan").reset();
				$('#tambah-kegiatan').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
			// reset form
			$('#form-tambah-kegiatan')[0].reset();
		})
		.fail(function(xhr, status, error) {
			console.log('AJAX request failed:', error);
			console.log('Status:', status);
			console.log('Response:', xhr.responseText);
		})

		e.preventDefault();
	});

	$(document).on("click", ".update-kegiatan", function() {
		var id = $(this).attr("data-id");

		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Aktivitas/update'); ?>",
			data: "id=" +id
		})
		.done(function(data) {
			$('#tempat-modal').html(data);
   			$('#update-kegiatan').modal('show');
		})
	})

	var id_kegiatan;
	$(document).on("click", ".konfirmasiHapus-kegiatan", function() {
		id_kegiatan = $(this).attr("data-id");
	})
	
	$(document).on("click", ".hapus-dataKegiatan", function() {
		var id = id_kegiatan;
		$.ajax({
			method: "POST",
			url: "<?php echo base_url('Aktivitas/delete'); ?>",
			data: "id=" + id
		})
		.done(function(data) {
			$('#konfirmasiHapus').modal('hide');
			tampilKegiatan();
			$('.msg').html(data);
			effect_msg();
		})
			
	})


	$(document).on('submit', '#form-update-kegiatan', function(e){
		var formData = new FormData(this);

		$.ajax({
			type: 'POST',
			url: '<?php echo base_url('Aktivitas/prosesUpdateKegiatan'); ?>',
			data: formData,
			contentType: false,
			processData: false,
			cache: false
		})
		.done(function(data) {
			var out = jQuery.parseJSON(data);
			
			if (out.status == 'form') {
				$('.form-msg').html(out.msg);
				effect_msg_form();
			} else {
				document.getElementById("form-update-kegiatan").reset();
				$('#update-kegiatan').modal('hide');
				$('.msg').html(out.msg);
				effect_msg();
			}
			tampilKegiatan();
		})

		e.preventDefault();
	});

	$('#tambah-tambah-kegiatan').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})

	$('#update-kegiatan').on('hidden.bs.modal', function () {
	  $('.form-msg').html('');
	})
</script>
