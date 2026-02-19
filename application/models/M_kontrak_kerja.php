<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kontrak_kerja extends CI_Model {

	public function select_all_kontrak_kerja() {
		$sql = "SELECT * FROM kontrak_kerja";
		$data = $this->db->query($sql);
		return $data->result();
	}

	public function select_all() {
		$sql = "SELECT * FROM kontrak_kerja";
		$data = $this->db->query($sql);
		return $data->result();
	}

	public function select_by_id($id) {
		$sql = "SELECT * FROM kontrak_kerja WHERE id = '{$id}'";
		$data = $this->db->query($sql);
		return $data->row();
	}

	public function update($data) {
		$sql = "UPDATE kontrak_kerja 
				SET pelanggan='" . $data['pelanggan'] . "',
					tanggal_kontrak='" . $data['tanggal_kontrak'] . "',
					ditandatangani='" . $data['ditandatangani'] . "'
					
				WHERE id='" . $data['id'] . "'";

		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function delete($id) {
		$sql = "DELETE FROM kontrak_kerja WHERE id = '" . $id . "'";
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function insert($data) {
		$sql = "INSERT INTO kontrak_kerja (pelanggan, tanggal_kontrak, ditandatangani) 
				VALUES (
					'" . $data['pelanggan'] . "',
					'" . $data['tanggal_kontrak'] . "',
					'" . $data['ditandatangani'] . "'
	
				)";
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function insert_batch($data) {
		$this->db->insert_batch('kontrak_kerja', $data);
		return $this->db->affected_rows();
	}

	public function check_pelanggan($pelanggan) {
		$this->db->where('pelanggan', $pelanggan);
		$data = $this->db->get('kontrak_kerja');
		return $data->num_rows();
	}

	public function total_rows() {
		$data = $this->db->get('kontrak_kerja');
		return $data->num_rows();
	}

	// Tambahan: load semua pelanggan
	public function get_all_pelanggan() {
		$query = $this->db->get('pelanggan');
		return $query->result();
	}


}

	