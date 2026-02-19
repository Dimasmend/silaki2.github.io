<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_timpelanggan extends CI_Model {

    public function select_all() {
        $sql = "SELECT tp.*,p.nama,p.deskripsi, tt.nama as nama_tim, n.nama as nama_teknisi, n.bidang, n.tugas
                FROM tim_pelanggan tp 
                LEFT JOIN tim_teknisi tt ON tp.id_tim = tt.id 
                LEFT JOIN pelanggan p ON tp.id_pelanggan = p.id
                LEFT JOIN teknisi n ON tp.id_teknisi = n.id
                ORDER BY tp.id DESC";
        $data = $this->db->query($sql);
        return $data->result();
    }

    public function select_by_id($id) {
        $sql = "SELECT tp.*, tt.nama as nama_tim 
                FROM tim_pelanggan tp 
                LEFT JOIN tim_teknisi tt ON tp.id_tim = tt.id 
                WHERE tp.id = '{$id}'";
        $data = $this->db->query($sql);
        return $data->row();
    }

    public function insert($data) {
        $sql = "INSERT INTO tim_pelanggan (id_pelanggan, id_teknisi, id_tim, deskripsi_penugasan, tanggal_penugasan, status) 
                VALUES ('" . $data['id_pelanggan'] . "', '" . $data['id_teknisi'] . "', '" . $data['id_tim'] . "', '" . $data['deskripsi_penugasan'] . "', '" . $data['tanggal_penugasan'] . "', '" . $data['status'] . "')";
        
        $this->db->query($sql);
        return 1; // Return success
    }

    public function update($id, $data) 
    {
        $this->db->where('id', $id);
		$this->db->update('tim_pelanggan', [
			'id_pelanggan' => $data['id_pelanggan'],
			'id_teknisi' => $data['id_teknisi'],
			'id_tim' => $data['id_tim'],
			'deskripsi_penugasan' => $data['deskripsi_penugasan'],
			'tanggal_penugasan' => $data['tanggal_penugasan'],
			'status' => $data['status'],
		]);
		return 1; // Return success
    }

    public function delete($id) {
        $this->db->where('id', $id);
        $this->db->delete('tim_pelanggan');
        return 1; // Return success
    }
			

    public function insert_batch($data) {
        $this->db->insert_batch('tim_pelanggan', $data);
        return 1; // Return success
    }

    public function check_id_tim($id_tim) {
        $this->db->where('id_tim', $id_tim);
        $data = $this->db->get('tim_pelanggan');
        return $data->num_rows();
    }

    public function total_rows() {
        $data = $this->db->get('tim_pelanggan');
        return $data->num_rows();
    }
}
