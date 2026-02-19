<?php
// application/models/M_teknisi.php

defined('BASEPATH') OR exit('No direct script access allowed');

class M_teknisi extends CI_Model {

	public function select_all_teknisi() {
		return $this->db->get('teknisi')->result();
	}

	public function select_all() {
    	return $this->db->get('teknisi')->result();
	}

	public function select_by_id($id) {
		return $this->db->get_where('teknisi', ['id' => $id])->row();
	}

	public function get_teknisi_by_penugasan($id_penugasan, $id_teknisi = '') 
	{
		$this->db->select('t.id, t.nama');
		$this->db->from('tim_pelanggan p');
		$this->db->join('tim_teknisi_anggota ta', 'ta.tim_id = p.id_tim', 'left');
		$this->db->join('teknisi t', 't.id = ta.teknisi_id', 'left');
		$this->db->where('p.id', $id_penugasan);

		if (!empty($id_teknisi) && intval($id_teknisi) > 0) {
			$this->db->where('t.id', $id_teknisi);
		}

		return $this->db->get()->result();
	}

	public function update($data) {
		$this->db->where('id', $data['id']);
		$this->db->update('teknisi', [
			'nama' => $data['nama'],
			'username' => $data['username'],
			'password' => $data['password'],
			'jenis_kelamin' => $data['jenis_kelamin'],
			'agama' => $data['agama'],
			'no_hp' => $data['no_hp'],
			'alamat' => $data['alamat']
		]);
		return $this->db->affected_rows();
	}

	public function delete($id) {
		$this->db->where('id', $id);
		$this->db->delete('teknisi');
		return $this->db->affected_rows();
	}

	public function insert($data) {
		log_message('debug', 'M_teknisi insert called with data: ' . print_r($data, true));
		$this->db->insert('teknisi', $data);
		$affected_rows = $this->db->affected_rows();
		log_message('debug', 'M_teknisi insert affected rows: ' . $affected_rows);
		return $affected_rows;
	}

	public function insert_batch($data) {
		$this->db->insert_batch('teknisi', $data);
		return $this->db->affected_rows();
	}

	public function check_nama($nama) {
		$this->db->where('nama', $nama);
		$data = $this->db->get('teknisi');
		return $data->num_rows();
	}

	public function total_rows() {
		$data = $this->db->get('teknisi');
		return $data->num_rows();
	}

	public function select_by_username($username) {
		return $this->db->get_where('teknisi', ['username' => $username])->row();
	}

	// Ambil data teknisi lengkap dengan join tim teknisi dan pelanggan
	public function get_teknisi_full($nama_teknisi) {
		$this->db->select('t.*, tim.nama as nama_tim, p.nama as nama_pelanggan, p.no_kontak, p.alamat');
		$this->db->from('teknisi t');
		$this->db->join('tim_teknisi tim', 'tim.id = t.id_tim', 'left');
		$this->db->join('pelanggan p', 'p.id = t.id_pelanggan', 'left');
		$this->db->where('t.nama', $nama_teknisi);
		return $this->db->get()->row_array();
	}

	public function get_all_teknisi() {
		return $this->db->get('teknisi')->result();
	}
}

/* End of file M_teknisi.php */
/* Location: ./application/models/M_teknisi.php */
