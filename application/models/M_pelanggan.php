<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_pelanggan extends CI_Model {


	public function select_by_teknisi($id_teknisi) {
		$this->db->select('pelanggan.*');
		$this->db->from('pelanggan');
		$this->db->join('tim_pelanggan', 'pelanggan.id = tim_pelanggan.id_pelanggan', 'left');
		$this->db->where('tim_pelanggan.id_teknisi', $id_teknisi);
		$this->db->group_by('pelanggan.id');
		$data = $this->db->get();
		return $data->result();
	}

	public function total_rows_by_teknisi($id_teknisi) {
		$this->db->select('id_pelanggan');
		$this->db->where('id_teknisi', $id_teknisi);
		$this->db->group_by('id_pelanggan');
		$data = $this->db->get('tim_pelanggan');
		return $data->num_rows();
	}

	public function select_all_pelanggan() {
		$sql = "SELECT * FROM pelanggan";
		$data = $this->db->query($sql);
		return $data->result();
	}

	public function select_all() {
		$sql = "SELECT * FROM pelanggan";
		$data = $this->db->query($sql);
		return $data->result();
	}

	public function select_by_id($id) {
		$sql = "SELECT * FROM pelanggan WHERE id = '{$id}'";
		$data = $this->db->query($sql);
		return $data->row();
	}

	public function selectallpenugasan($id_teknisi = ''){
		// ambil semua data penugasan teknisi
		if ($id_teknisi == 0) {
			$sql = "SELECT tp.*, p.nama as namaPelanggan,p.id as idPelanggan, t.nama as namaTim FROM tim_pelanggan tp 
					LEFT JOIN pelanggan p ON tp.id_pelanggan = p.id 
					LEFT JOIN tim_teknisi t ON tp.id_tim = t.id
					ORDER BY tp.id DESC";
			$data = $this->db->query($sql);
		
		} else {
			$sql = "SELECT tp.*, p.nama as namaPelanggan,p.id as idPelanggan, t.nama as namaTim FROM tim_pelanggan tp 
					LEFT JOIN pelanggan p ON tp.id_pelanggan = p.id 
					LEFT JOIN tim_teknisi t ON tp.id_tim = t.id
					WHERE tp.id_teknisi = '{$id_teknisi}'
					ORDER BY tp.id DESC";
			$data = $this->db->query($sql);
		}
		return $data->result();
	}

	public function selectbypenugasan($id_teknisi = '') 
	{
		// ambil data pelanggan berdasarkan penugasan
		if ($id_teknisi == 0) {
			$sql = "SELECT p.*,tp.id as id_penugasan FROM pelanggan p
					LEFT JOIN tim_pelanggan tp ON p.id = tp.id_pelanggan
					GROUP BY p.id";
			$data = $this->db->query($sql);
		} else {
			$sql = "SELECT p.*,tp.id as id_penugasan FROM pelanggan p
					JOIN tim_pelanggan tp ON p.id = tp.id_pelanggan
					WHERE tp.id_teknisi = '{$id_teknisi}'
					GROUP BY p.id";
			$data = $this->db->query($sql);
		}
		return $data->result();
	}

	public function update($data) {
		$sql = "UPDATE pelanggan SET nama='" .$data['nama'] ."', no_kontak='" .$data['no_kontak'] ."', alamat='" .$data['alamat'] ."', tanggal='" .$data['tanggal'] ."', deskripsi='" .$data['deskripsi'] ."'  WHERE id='" .$data['id'] ."'";

		$this->db->query($sql);

		return $this->db->affected_rows();
	}


	public function delete($id) {
		$sql = "DELETE FROM pelanggan WHERE id = '" . $id . "'";
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

public function insert($data) {
    $sql = "INSERT INTO pelanggan (nama, no_kontak, alamat, tanggal, deskripsi) 
            VALUES (
                '" . $data['nama'] . "', 
                '" . $data['no_kontak'] . "',
                '" . $data['alamat'] . "',
                '" . $data['tanggal'] . "', 
                '" . $data['deskripsi'] . "')";

    
    $this->db->query($sql);
    return $this->db->affected_rows();
}


	public function insert_batch($data) {
		$this->db->insert_batch('pelanggan', $data);
		return $this->db->affected_rows();
	}

	public function check_nama($nama) {
		$this->db->where('nama', $nama);
		$data = $this->db->get('pelanggan');
		return $data->num_rows();
	}

	public function total_rows() {
		$data = $this->db->get('pelanggan');
		return $data->num_rows();
	}

	// Get pelanggan by tim teknisi name
	public function select_by_tim_teknisi($tim_teknisi_name) {
		$sql = "SELECT * FROM pelanggan WHERE tim_teknisi = ?";
		$data = $this->db->query($sql, [$tim_teknisi_name]);
		return $data->result();
	}

	// Count pelanggan by tim teknisi name
	public function count_by_tim_teknisi($tim_teknisi_name) {
		$sql = "SELECT COUNT(*) as total FROM pelanggan WHERE tim_teknisi = ?";
		$data = $this->db->query($sql, [$tim_teknisi_name]);
		return $data->row()->total;
	}
}

/* End of file M_pelanggan.php */
/* Location: ./application/models/M_pelanggan.php */
