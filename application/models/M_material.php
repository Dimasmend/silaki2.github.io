<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_material extends CI_Model {

	public function select_all_material() {
		$sql = "SELECT * FROM material";
		$data = $this->db->query($sql);
		return $data->result();
	}

	public function select_all() {
		$sql = "SELECT * FROM material";
		$data = $this->db->query($sql);
		return $data->result();
	}

	public function select_by_id($id) {
		$sql = "SELECT * FROM material WHERE id = '{$id}'";
		$data = $this->db->query($sql);
		return $data->row();
	}

	

	public function update($data) {
		$sql = "UPDATE material SET nama_material='" .$data['nama_material'] ."', stock='" .$data['stock'] ."' , satuan='" .$data['satuan'] ."', keterangan='" .$data['keterangan'] ."'WHERE id='" .$data['id'] ."'";

		$this->db->query($sql);

		return $this->db->affected_rows();
	}


	public function delete($id) {
		$sql = "DELETE FROM material WHERE id = '" . $id . "'";
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

public function insert($data) {
    $sql = "INSERT INTO material (nama_material, stock, satuan, keterangan) 
            VALUES (
                '" . $data['nama_material'] . "',
                 '" . $data['stock'] . "',
                  '" . $data['satuan'] . "', 
                '" . $data['keterangan'] . "')";
    
    $this->db->query($sql);
    return $this->db->affected_rows();
}


	public function insert_batch($data) {
		$this->db->insert_batch('material', $data);
		return $this->db->affected_rows();
	}

	public function check_nama_material($nama_material) {
		$this->db->where('nama_material', $nama_material);
		$data = $this->db->get('material');
		return $data->num_rows();
	}

	public function total_rows() {
		$data = $this->db->get('material');
		return $data->num_rows();
	}
}

/* End of file M_material.php */
/* Location: ./application/models/M_material.php */
