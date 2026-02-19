<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_aktivitas extends CI_Model {


	public function total_rows_by_teknisi($id_teknisi)
	{
		$this->db->where('id_teknisi', $id_teknisi);
		$data = $this->db->get('aktivitas_teknisi');
		return $data->num_rows();

	}

	public function select_all_aktivitas() {
		$sql = "SELECT * FROM aktivitas";
		$data = $this->db->query($sql);
		return $data->result();
	}


	public function select_all_kegiatan($id_teknisi = '') {
		$sql = "SELECT a.*,p.nama as namaPelanggan, p.deskripsi as deskripsiPelanggan,
		tp.deskripsi_penugasan,t.nama as namaTim,tk.nama as namaTeknisi,tk.bidang as bidangTeknisi,
		 tk.tugas as tugasTeknisi FROM aktivitas_teknisi a 
		 LEFT JOIN tim_pelanggan tp ON a.id_penugasan = tp.id 
		 LEFT JOIN tim_teknisi t ON tp.id_tim = t.id 
		 LEFT JOIN teknisi tk ON a.id_teknisi = tk.id 
		 LEFT JOIN pelanggan p ON tp.id_pelanggan = p.id";
		if (!empty($id_teknisi) && $id_teknisi > 0) {
			$sql .= " WHERE a.id_teknisi = '" . $id_teknisi . "'";
		}
		$sql .= " ORDER BY a.tanggal_pengerjaan DESC";
		$data = $this->db->query($sql);
		return $data->result();
	}

	public function select_kegiatan($id) {
		$sql = "SELECT a.*,p.id as idPelanggan ,p.nama as namaPelanggan, p.deskripsi as deskripsiPelanggan,
		tp.id_tim as idTim,tp.deskripsi_penugasan,t.nama as namaTim,tk.nama as namaTeknisi,tk.bidang as bidangTeknisi,
		 tk.tugas as tugasTeknisi FROM aktivitas_teknisi a left join tim_pelanggan tp 
		 on a.id_penugasan = tp.id left join tim_teknisi t on tp.id_tim = t.id left join 
		 teknisi tk on a.id_teknisi = tk.id left join pelanggan p on tp.id_pelanggan = p.id WHERE a.id = '".$id."'";

		$data = $this->db->query($sql);
		return $data->row();
	}

	public function select_all() {
		$sql = "SELECT * FROM aktivitas";
		$data = $this->db->query($sql);
		return $data->result();
	}

	public function select_by_id($id) {
		$sql = "SELECT * FROM aktivitas WHERE id = '{$id}'";
		$data = $this->db->query($sql);
		return $data->row();
	}

	

	public function update($data) {
		
		$sql = "UPDATE aktivitas_teknisi SET 
		id_penugasan = '" . $data['id_penugasan'] . "',
		id_teknisi = '" . $data['id_teknisi'] . "',
		kegiatan = '" . $data['kegiatan'] . "',
		catatan = '" . $data['catatan'] . "',
		tanggal_pengerjaan = '" . $data['tanggal_pengerjaan'] . "',
		status = '" . $data['status'] . "'" . (isset($data['dokumentasi']) && $data['dokumentasi'] !== '' ? ", dokumentasi = '" . $data['dokumentasi'] . "'" : "") . "
		WHERE id = '" . $data['id_kegiatan'] . "'";		
		$result = $this->db->query($sql);
		return $result ? true : false;
	}


	public function delete($id) {

		// ambil data dokumentasi, kemudian hapus filenya
		$sql = "SELECT dokumentasi FROM aktivitas_teknisi WHERE id = '" . $id . "'";
		$data = $this->db->query($sql);
		$dokumentasi = $data->row()->dokumentasi;

		// Hapus file dokumentasi jika ada
		if ($dokumentasi) {
			$file = FCPATH . 'uploads/dokumentasi/' . $dokumentasi;
			if (file_exists($file)) {
				unlink($file);
			}
		}

		if ($dokumentasi) {
			// hapus file jika ada
			$file = FCPATH . 'uploads/dokumentasi/' . $dokumentasi;
			if (file_exists($file)) {
				unlink($file);
			}
		}

		$sql = "DELETE FROM aktivitas_teknisi WHERE id = '" . $id . "'";
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

public function insert($data) 
{
    $sql = "INSERT INTO aktivitas_teknisi (id_penugasan, id_teknisi, kegiatan, catatan, tanggal_pengerjaan, status, dokumentasi) 
            VALUES (
                '" . $data['id_penugasan'] . "', 
                '" . $data['id_teknisi'] . "',
                '" . $data['kegiatan'] . "',
                '" . $data['catatan'] . "',
                '" . $data['tanggal_pengerjaan'] . "',
                '" . $data['status'] . "',
                '" . $data['dokumentasi'] . "')";
    
    $this->db->query($sql);
    return $this->db->affected_rows();
}


	public function insert_batch($data) {
		$this->db->insert_batch('aktivitas', $data);
		return $this->db->affected_rows();
	}

	public function check_nama($nama) {
		$this->db->where('nama', $nama);
		$data = $this->db->get('aktivitas');
		return $data->num_rows();
	}

	public function total_rows() {
		$data = $this->db->get('aktivitas_teknisi');
		return $data->num_rows();
	}

	public function select_by_teknisi($teknisi) {
		$sql = "SELECT * FROM aktivitas WHERE teknisi = '" . $teknisi . "'";
		$data = $this->db->query($sql);
		return $data->result();
	}

	public function count_by_teknisi($teknisi) {
		$sql = "SELECT COUNT(*) as total FROM aktivitas WHERE teknisi = '" . $teknisi . "'";
		$data = $this->db->query($sql);
		return $data->row()->total;
	}

	public function select_all_kegiatan_with_filter($filters = array()) {
		$sql = "SELECT a.*, p.nama as pelanggan, p.no_kontak, p.alamat,
				tp.deskripsi_penugasan, t.nama as tim_teknisi, tk.nama as teknisi, 
				tk.bidang, tk.tugas, a.tanggal_pengerjaan as tanggal, 
				a.kegiatan as deskripsi, a.catatan, a.status, a.dokumentasi
				FROM aktivitas_teknisi a 
				LEFT JOIN tim_pelanggan tp ON a.id_penugasan = tp.id 
				LEFT JOIN tim_teknisi t ON tp.id_tim = t.id 
				LEFT JOIN teknisi tk ON a.id_teknisi = tk.id 
				LEFT JOIN pelanggan p ON tp.id_pelanggan = p.id";
		
		$where_conditions = array();
		
		// Filter berdasarkan tanggal
		if (!empty($filters['tanggal_dari'])) {
			$where_conditions[] = "a.tanggal_pengerjaan >= '" . $filters['tanggal_dari'] . "'";
		}
		
		if (!empty($filters['tanggal_sampai'])) {
			$where_conditions[] = "a.tanggal_pengerjaan <= '" . $filters['tanggal_sampai'] . "'";
		}
		
		// Filter berdasarkan pelanggan
		if (!empty($filters['pelanggan'])) {
			$where_conditions[] = "tp.id_pelanggan = '" . $filters['pelanggan'] . "'";
		}
		
		// Filter berdasarkan tim
		if (!empty($filters['tim'])) {
			$where_conditions[] = "tp.id_tim = '" . $filters['tim'] . "'";
		}
		
		// Filter berdasarkan teknisi
		if (!empty($filters['teknisi'])) {
			$where_conditions[] = "a.id_teknisi = '" . $filters['teknisi'] . "'";
		}
		
		// Filter berdasarkan status
		if (!empty($filters['status'])) {
			$where_conditions[] = "a.status = '" . $filters['status'] . "'";
		}
		
		// Tambahkan WHERE clause jika ada kondisi
		if (!empty($where_conditions)) {
			$sql .= " WHERE " . implode(' AND ', $where_conditions);
		}
		
		$sql .= " ORDER BY a.tanggal_pengerjaan DESC";
		
		$data = $this->db->query($sql);
		return $data->result();
	}
}

/* End of file M_aktivitas.php */
/* Location: ./application/models/M_aktivitas.php */
