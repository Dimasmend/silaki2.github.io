<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_tim_teknisi extends CI_Model {



    public function total_rows_by_teknisi($id_teknisi) {
        $this->db->select('tim_id');
        $this->db->where('teknisi_id', $id_teknisi);
        $this->db->group_by('tim_id');
        $data = $this->db->get('tim_teknisi_anggota');
        return $data->num_rows();
    }

    public function get_all_tim_by_teknisi_id($id_teknisi) 
    {
        // Ambil semua tim yang memiliki teknisi_id tertentu, beserta semua anggota tiap tim
        $this->db->select('tt.id, tt.nama, tt.id_pelanggan, tt.created_at, tt.updated_at');
        $this->db->from('tim_teknisi tt');
        $this->db->join('tim_teknisi_anggota tta', 'tt.id = tta.tim_id');
        $this->db->where('tta.teknisi_id', $id_teknisi);
        $this->db->group_by('tt.id');
        $this->db->order_by('tt.id', 'ASC');
        $tims = $this->db->get()->result();

        $result = [];
        foreach ($tims as $tim) {
            $this->db->select('tta.teknisi_id, tta.urutan, tta.is_ketua, t.nama as nama_teknisi');
            $this->db->from('tim_teknisi_anggota tta');
            $this->db->join('teknisi t', 'tta.teknisi_id = t.id');
            $this->db->where('tta.tim_id', $tim->id);
            $this->db->order_by('tta.urutan', 'ASC');
            $anggota = $this->db->get()->result();

            // Format output sesuai sebelumnya
            $tim->anggota = $anggota;
            $tim->nama_anggota = implode(', ', array_map(function($a) { return $a->nama_teknisi; }, $anggota));
            $tim->id_anggota = implode(',', array_map(function($a) { return $a->teknisi_id; }, $anggota));
            $tim->total_anggota = count($anggota);

            $result[] = $tim;
        }

        return $result;
    }

    public function get_teknisi_by_tim_id($id_tim, $id_teknisi = '') 
    {
        if (!empty($id_teknisi) && intval($id_teknisi) > 0) 
        {
            $this->db->select('tta.*, t.nama as nama_teknisi');
            $this->db->from('tim_teknisi_anggota tta');
            $this->db->join('teknisi t', 'tta.teknisi_id = t.id', 'left');
            $this->db->where('tta.teknisi_id', $id_teknisi);
           // $this->db->where('tta.tim_id', $id_tim);
            $this->db->group_by('tta.teknisi_id');
            $this->db->order_by('tta.urutan', 'ASC');
        }else{
            $this->db->select('tta.*, t.nama as nama_teknisi');
            $this->db->from('tim_teknisi_anggota tta');
            $this->db->join('teknisi t', 'tta.teknisi_id = t.id', 'left');
            $this->db->where('tta.tim_id', $id_tim);
            $this->db->order_by('tta.urutan', 'ASC');
        }
       
        $anggota = $this->db->get()->result();
        return $anggota;
    }
    

    public function select_tim_all()
    {
        $sql = "SELECT * FROM tim_teknisi";
        $data = $this->db->query($sql);
        return $data->result();
    }


    // Ambil semua data tim teknisi dengan anggota
    public function select_all() {
        $this->db->select('tt.id, tt.nama, tt.id_pelanggan, tt.created_at, tt.updated_at,
                          GROUP_CONCAT(t.nama ORDER BY tta.urutan SEPARATOR ", ") as nama_anggota,
                          GROUP_CONCAT(tta.teknisi_id ORDER BY tta.urutan SEPARATOR ",") as id_anggota,
                          COUNT(tta.teknisi_id) as total_anggota');
        $this->db->from('tim_teknisi tt');
        $this->db->join('tim_teknisi_anggota tta', 'tt.id = tta.tim_id', 'left');
        $this->db->join('teknisi t', 'tta.teknisi_id = t.id', 'left');
        $this->db->group_by('tt.id, tt.nama, tt.id_pelanggan, tt.created_at, tt.updated_at');
        $this->db->order_by('tt.id', 'ASC');
        return $this->db->get()->result();
    }

    // Ambil data berdasarkan ID dengan detail anggota
    public function select_by_id($id) {
        // Get basic tim info
        $this->db->select('*');
        $this->db->from('tim_teknisi');
        $this->db->where('id', $id);
        $tim = $this->db->get()->row();
        
        if (!$tim) {
            return null;
        }
        
        // Get anggota details
        $this->db->select('tta.*, t.nama as nama_teknisi');
        $this->db->from('tim_teknisi_anggota tta');
        $this->db->join('teknisi t', 'tta.teknisi_id = t.id', 'left');
        $this->db->where('tta.tim_id', $id);
        $this->db->order_by('tta.urutan', 'ASC');
        $anggota = $this->db->get()->result();
        
        // Add anggota to tim object
        $tim->anggota = $anggota;
        
        // For backward compatibility, create anggota1-8 properties
        for ($i = 1; $i <= 8; $i++) {
            $tim->{"anggota$i"} = null;
            $tim->{"nama_anggota$i"} = null;
        }
        
        foreach ($anggota as $index => $member) {
            $position = $member->urutan;
            if ($position >= 1 && $position <= 8) {
                $tim->{"anggota$position"} = $member->teknisi_id;
                $tim->{"nama_anggota$position"} = $member->nama_teknisi;
            }
        }
        
        return $tim;
    }

    // Insert data tim teknisi dengan anggota
    public function insert($data) {
        $this->db->trans_start();
        
        // Insert tim data
        $this->db->insert('tim_teknisi', [
            'nama' => $data['nama'],
            'id_pelanggan' => isset($data['id_pelanggan']) ? $data['id_pelanggan'] : null
        ]);
        
        $tim_id = $this->db->insert_id();
        
        // Insert anggota data
        if ($tim_id && !empty($data['anggota'])) {
            $anggota_data = [];
            foreach ($data['anggota'] as $urutan => $teknisi_id) {
                if (!empty($teknisi_id)) {
                    $anggota_data[] = [
                        'tim_id' => $tim_id,
                        'teknisi_id' => $teknisi_id,
                        'urutan' => $urutan,
                        'is_ketua' => ($urutan == 1) ? 1 : 0
                    ];
                }
            }
            
            if (!empty($anggota_data)) {
                $this->db->insert_batch('tim_teknisi_anggota', $anggota_data);
            }
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            return false;
        }
        
        return $tim_id;
    }

    // Insert batch (untuk compatibility)
    public function insert_batch($data) {
        $affected = 0;
        foreach ($data as $item) {
            if ($this->insert($item)) {
                $affected++;
            }
        }
        return $affected;
    }

    // Update data tim teknisi dengan anggota
    public function update($data) {
        $this->db->trans_start();
        
        // Update tim data
        $this->db->where('id', $data['id']);
        $this->db->update('tim_teknisi', [
            'nama' => $data['nama'],
            'id_pelanggan' => isset($data['id_pelanggan']) ? $data['id_pelanggan'] : null
        ]);
        
        // Delete existing anggota
        $this->db->delete('tim_teknisi_anggota', ['tim_id' => $data['id']]);
        
        // Insert new anggota data
        if (!empty($data['anggota'])) {
            $anggota_data = [];
            foreach ($data['anggota'] as $urutan => $teknisi_id) {
                if (!empty($teknisi_id)) {
                    $anggota_data[] = [
                        'tim_id' => $data['id'],
                        'teknisi_id' => $teknisi_id,
                        'urutan' => $urutan,
                        'is_ketua' => ($urutan == 1) ? 1 : 0
                    ];
                }
            }
            
            if (!empty($anggota_data)) {
                $this->db->insert_batch('tim_teknisi_anggota', $anggota_data);
            }
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            return false;
        }
        
        return true;
    }

    // Hapus data berdasarkan ID (cascade delete akan handle anggota)
    public function delete($id) {
        $this->db->delete('tim_teknisi', ['id' => $id]);
        return $this->db->affected_rows() > 0;
    }

    // Cek nama tim teknisi (apakah sudah ada)
    public function check_nama($nama, $exclude_id = null) {
        $this->db->where('nama', $nama);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get('tim_teknisi')->num_rows();
    }

    // Total semua baris data
    public function total_rows() {
        return $this->db->get('tim_teknisi')->num_rows();
    }
    
    // Get anggota by tim_id
    public function get_anggota_by_tim_id($tim_id) {
        $this->db->select('tta.*, t.nama as nama_teknisi');
        $this->db->from('tim_teknisi_anggota tta');
        $this->db->join('teknisi t', 'tta.teknisi_id = t.id', 'left');
        $this->db->where('tta.tim_id', $tim_id);
        $this->db->order_by('tta.urutan', 'ASC');
        return $this->db->get()->result();
    }
    
    // Check if teknisi is already in any team
    public function check_teknisi_availability($teknisi_id, $exclude_tim_id = null) {
        $this->db->where('teknisi_id', $teknisi_id);
        if ($exclude_tim_id) {
            $this->db->where('tim_id !=', $exclude_tim_id);
        }
        return $this->db->get('tim_teknisi_anggota')->num_rows() == 0;
    }
    
    
    // Helper method: Convert old format (anggota1-8) to new format (anggota array)
    public function convert_old_to_new_format($data) {
        $anggota = [];
        for ($i = 1; $i <= 8; $i++) {
            $key = "anggota$i";
            if (isset($data[$key]) && !empty($data[$key])) {
                $anggota[$i] = $data[$key];
            }
        }
        
        return [
            'nama' => $data['nama'],
            'id_pelanggan' => isset($data['id_pelanggan']) ? $data['id_pelanggan'] : null,
            'anggota' => $anggota
        ];
    }
    
    // Get tim with detailed anggota info for display
    public function get_tim_with_anggota_details($id) {
        $tim = $this->select_by_id($id);
        if (!$tim) {
            return null;
        }
        
        // Get detailed anggota info
        $anggota_details = [];
        if (!empty($tim->anggota)) {
            foreach ($tim->anggota as $member) {
                $anggota_details[] = [
                    'id' => $member->teknisi_id,
                    'nama' => $member->nama_teknisi,
                    'urutan' => $member->urutan,
                    'is_ketua' => $member->is_ketua
                ];
            }
        }
        
        $tim->anggota_details = $anggota_details;
        return $tim;
    }

    // Get tim teknisi where specific teknisi is a member
    public function get_tim_by_teknisi_id($teknisi_id) {
        $this->db->select('tt.id, tt.nama, tt.id_pelanggan, tt.created_at, tt.updated_at');
        $this->db->from('tim_teknisi tt');
        $this->db->join('tim_teknisi_anggota tta', 'tt.id = tta.tim_id');
        $this->db->where('tta.teknisi_id', $teknisi_id);
        $this->db->order_by('tt.id', 'ASC');
        return $this->db->get()->result();
    }

    // Get tim teknisi dengan anggota where specific teknisi is a member
    public function get_tim_with_members_by_teknisi_id($teknisi_id) {
        // First get the tim(s) where teknisi is a member
        $tims = $this->get_tim_by_teknisi_id($teknisi_id);
        
        if (empty($tims)) {
            return [];
        }
        
        $result = [];
        foreach ($tims as $tim) {
            // Get all members of this tim
            $this->db->select('tta.teknisi_id, tta.urutan, tta.is_ketua, t.nama as nama_teknisi');
            $this->db->from('tim_teknisi_anggota tta');
            $this->db->join('teknisi t', 'tta.teknisi_id = t.id');
            $this->db->where('tta.tim_id', $tim->id);
            $this->db->order_by('tta.urutan', 'ASC');
            $anggota = $this->db->get()->result();
            
            $tim->anggota = $anggota;
            $result[] = $tim;
        }
        
        return $result;
    }

    // Get teknisi ID by username (assuming username matches with teknisi name or email)
    public function get_teknisi_id_by_username($username) {
        $this->db->select('id');
        $this->db->from('teknisi');
        $this->db->where('nama', $username);
        $this->db->or_where('email', $username);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row()->id;
        }
        return null;
    }
}

/* End of file M_tim_teknisi.php */
/* Location: ./application/models/M_tim_teknisi.php */
