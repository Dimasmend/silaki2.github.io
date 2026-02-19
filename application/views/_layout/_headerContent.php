<section class="content-header">
	<h1>
	  Halaman <?php echo @$judul; ?>
	  <small><?php echo @$deskripsi; ?></small>
	</h1>

	<ol class="breadcrumb">
		<?php
		$segments = $this->session->flashdata('segment');

		// Pastikan flashdata 'segment' adalah array dan tidak kosong
		if (is_array($segments) && count($segments) > 0) {
			$jumlah = count($segments);
			for ($i = 0; $i < $jumlah; $i++) {
				if ($i == 0) {
					echo '<li><i class="fa fa-dashboard"></i> ' . $segments[$i] . '</li>';
				} elseif ($i == ($jumlah - 1)) {
					echo '<li class="active">' . $segments[$i] . '</li>';
				} else {
					echo '<li>' . $segments[$i] . '</li>';
				}
			}

			// Jika hanya 1 item
			if ($jumlah == 1) {
				echo '<li class="active">Here</li>';
			}
		}
		?>
	</ol>
</section>
