<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Teknisi extends AUTH_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_teknisi');
        
        // Load custom validation
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<div class="alert alert-danger">', '</div>');
    }

    // Halaman utama Teknisi
    public function index() {
        $data['userdata'] = $this->userdata;
        $data['dataTeknisi'] = $this->M_teknisi->select_all();

        $data['page'] = "teknisi";
        $data['judul'] = "Data Teknisi";
        $data['deskripsi'] = "Manage Data Teknisi";
        $data['modal_tambah_teknisi'] = show_my_modal('modals/modal_tambah_teknisi', 'tambah-teknisi', $data);

        $this->template->views('teknisi/home', $data);
    }

    // Load data teknisi (AJAX)
    public function tampil() {
        $data['dataTeknisi'] = $this->M_teknisi->select_all();
        $this->load->view('teknisi/list_data', $data);
    }

    

    public function prosesTambah() {
    $this->form_validation->set_rules('nama', 'Nama', 'trim|required');
    $this->form_validation->set_rules('username', 'Username', 'trim|required|callback_check_username_unique');
    $this->form_validation->set_rules('password', 'Password', 'trim|required');
    //$this->form_validation->set_rules('bidang', 'Bidang', 'trim|required');
    //$this->form_validation->set_rules('tugas', 'Tugas', 'trim|required');
    $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'trim|required');
    $this->form_validation->set_rules('agama', 'Agama', 'trim|required');
    $this->form_validation->set_rules('no_hp', 'No HP', 'trim|required');
    $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');


    if ($this->form_validation->run() == TRUE) {
        $nama     = $this->input->post('nama', TRUE);
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);
        //$bidang   = $this->input->post('bidang', TRUE);
        //$tugas    = $this->input->post('tugas', TRUE);
        $jenis_kelamin = $this->input->post('jenis_kelamin', TRUE);
        $agama = $this->input->post('agama', TRUE);
        $no_hp = $this->input->post('no_hp', TRUE);
        $alamat = $this->input->post('alamat', TRUE);

        // Simpan ke tabel teknisi
        $data_teknisi = [
            'nama'     => $nama,
            'username' => $username,
            'password' => $password,
            //'bidang'   => $bidang,
            //'tugas'    => $tugas
            'jenis_kelamin' => $jenis_kelamin,
            'agama' => $agama,
            'no_hp' => $no_hp,
            'alamat' => $alamat
        ];
        
        // Debug: log the data being inserted
        log_message('debug', 'Inserting teknisi data: ' . print_r($data_teknisi, true));
        
        $insert_teknisi = $this->M_teknisi->insert($data_teknisi);

        // Simpan ke tabel admin untuk login
        $data_admin = [
            'username' => $username,
            'password' => md5($password), // Gunakan MD5 sesuai dengan sistem yang ada
            'nama'     => $nama
        ];
        
        // Debug: log the admin data being inserted
        log_message('debug', 'Inserting admin data: ' . print_r($data_admin, true));
        
        $insert_admin = $this->db->insert('admin', $data_admin);

        if ($insert_teknisi > 0 && $insert_admin) {
            $out['status'] = '';
            $out['msg'] = show_succ_msg('Data Teknisi dan User berhasil ditambahkan', '20px');
        } else {
            // Jika salah satu gagal, hapus data yang sudah masuk
            if ($insert_teknisi > 0) {
                $this->db->where('username', $username);
                $this->db->delete('teknisi');
            }
            if ($insert_admin) {
                $this->db->where('username', $username);
                $this->db->delete('admin');
            }
            
            $out['status'] = '';
            $out['msg'] = show_err_msg('Gagal menambahkan data teknisi atau user', '20px');
        }
    } else {
        $out['status'] = 'form';
        $out['msg'] = show_err_msg(validation_errors());
    }

    echo json_encode($out);
}




//Update

    public function update() 
    {
		$id = trim($_POST['id']);

		$data['dataTeknisi'] = $this->M_teknisi->select_by_id($id);
		$data['userdata'] = $this->userdata;

		echo show_my_modal('modals/modal_update_teknisi', 'update-teknisi', $data);
	}



//PROSES UPDATE
	public function prosesUpdate() {
		$this->form_validation->set_rules('nama', 'Nama', 'trim|required');
		$this->form_validation->set_rules('username', 'Username', 'trim|required|callback_check_username_unique_update');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');
		//$this->form_validation->set_rules('bidang', 'Bidang', 'trim|required');
		//$this->form_validation->set_rules('tugas', 'Tugas', 'trim|required');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'trim|required');
        $this->form_validation->set_rules('agama', 'Agama', 'trim|required');
        $this->form_validation->set_rules('no_hp', 'No HP', 'trim|required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');

		$data = $this->input->post();
		if ($this->form_validation->run() == TRUE) {
			// Update tabel teknisi
			$result_teknisi = $this->M_teknisi->update($data);
			
			// Update tabel admin
			$data_admin = [
				'username' => $data['username'],
				'password' => md5($data['password']),
				'nama'     => $data['nama']
			];
			
			$this->db->where('username', $data['username']);
			$result_admin = $this->db->update('admin', $data_admin);

			if ($result_teknisi > 0 && $result_admin) {
				$out['status'] = '';
				$out['msg'] = show_succ_msg('Data Teknisi dan User Berhasil diupdate', '20px');
			} else {
				$out['status'] = '';
				$out['msg'] = show_err_msg('Data Teknisi Gagal diupdate', '20px');
			}
		} else {
			$out['status'] = 'form';
			$out['msg'] = show_err_msg(validation_errors());
		}

		echo json_encode($out);
	}

    // Hapus data teknisi
    public function delete() {
        $id = $this->input->post('id');
        if (!$id) {
            echo show_err_msg('ID tidak ditemukan untuk dihapus', '20px');
            return;
        }

        // Ambil data teknisi sebelum dihapus untuk menghapus data admin
        $teknisi = $this->M_teknisi->select_by_id($id);
        
        // Hapus dari tabel teknisi
        $result_teknisi = $this->M_teknisi->delete($id);
        
        // Hapus dari tabel admin jika ada
        if ($teknisi && $result_teknisi > 0) {
            $this->db->where('username', $teknisi->username);
            $this->db->delete('admin');
        }

        echo $result_teknisi > 0 
            ? show_succ_msg('Data teknisi dan user berhasil dihapus', '20px') 
            : show_err_msg('Data teknisi gagal dihapus', '20px');
    }

    // Export data teknisi ke Excel
    public function export() {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'Username');
        $sheet->setCellValue('D1', 'Password');
        $sheet->setCellValue('E1', 'Bidang');
        $sheet->setCellValue('F1', 'Tugas');

        // Data
        $data = $this->M_teknisi->select_all();
        $row = 2;
        foreach ($data as $d) {
            $sheet->setCellValue("A$row", $d->id);
            $sheet->setCellValue("B$row", $d->nama);
            $sheet->setCellValue("C$row", $d->username);
            $sheet->setCellValue("D$row", $d->password);
            $sheet->setCellValue("E$row", $d->bidang);
            $sheet->setCellValue("F$row", $d->tugas);
            $row++;
        }

        // Output
        $filename = 'Data_Teknisi.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    // Test method untuk debugging
    public function test() {
        // Test database connection
        $this->load->database();
        
        // Test select all
        $data = $this->M_teknisi->select_all();
        echo "Total teknisi records: " . count($data) . "<br>";
        
        // Test table structure
        $fields = $this->db->list_fields('teknisi');
        echo "Teknisi table fields: " . implode(', ', $fields) . "<br>";
        
        $admin_fields = $this->db->list_fields('admin');
        echo "Admin table fields: " . implode(', ', $admin_fields) . "<br>";
        
        // Test insert teknisi
        $test_data = [
            'nama' => 'Test Teknisi',
            'username' => 'test_' . time(),
            'password' => 'test123',
            'bidang' => 'Test Bidang',
            'tugas' => 'Test Tugas'
        ];
        
        $result_teknisi = $this->M_teknisi->insert($test_data);
        echo "Insert teknisi result: " . $result_teknisi . "<br>";
        
        // Test insert admin
        $test_admin = [
            'username' => $test_data['username'],
            'password' => md5($test_data['password']),
            'nama' => $test_data['nama']
        ];
        
        $result_admin = $this->db->insert('admin', $test_admin);
        echo "Insert admin result: " . $result_admin . "<br>";
        
        // Clean up test data
        $this->db->where('nama', 'Test Teknisi');
        $this->db->delete('teknisi');
        
        $this->db->where('username', $test_data['username']);
        $this->db->delete('admin');
        
        echo "Test completed!";
    }

    // Test method untuk debugging login teknisi
    public function test_login() {
        // Test data teknisi
        $test_username = 'test_teknisi_' . time();
        $test_password = 'test123';
        
        // Insert test teknisi
        $test_data = [
            'nama' => 'Test Teknisi Login',
            'username' => $test_username,
            'password' => $test_password,
            'bidang' => 'Test Bidang',
            'tugas' => 'Test Tugas'
        ];
        
        $result_teknisi = $this->M_teknisi->insert($test_data);
        
        // Insert test admin
        $test_admin = [
            'username' => $test_username,
            'password' => md5($test_password),
            'nama' => 'Test Teknisi Login'
        ];
        
        $result_admin = $this->db->insert('admin', $test_admin);
        
        if ($result_teknisi > 0 && $result_admin) {
            echo "Test teknisi berhasil dibuat!<br>";
            echo "Username: " . $test_username . "<br>";
            echo "Password: " . $test_password . "<br>";
            echo "Silakan coba login dengan kredensial di atas<br>";
            echo "<a href='" . base_url('Auth') . "'>Klik di sini untuk login</a><br>";
        } else {
            echo "Gagal membuat test teknisi!";
        }
    }
    
    // Cleanup test data
    public function cleanup_test() {
        $this->db->where('nama', 'Test Teknisi Login');
        $this->db->delete('teknisi');
        
        $this->db->where('nama', 'Test Teknisi Login');
        $this->db->delete('admin');
        
        echo "Test data berhasil dibersihkan!";
    }

    // Custom validation untuk username unik di kedua tabel
    public function check_username_unique($username) {
        // Cek di tabel teknisi
        $this->db->where('username', $username);
        $teknisi_count = $this->db->get('teknisi')->num_rows();
        
        // Cek di tabel admin
        $this->db->where('username', $username);
        $admin_count = $this->db->get('admin')->num_rows();
        
        if ($teknisi_count > 0 || $admin_count > 0) {
            $this->form_validation->set_message('check_username_unique', 'Username sudah digunakan di sistem');
            return FALSE;
        }
        
        return TRUE;
    }

    // Custom validation untuk username unik saat update
    public function check_username_unique_update($username) {
        $id = $this->input->post('id');
        
        // Cek di tabel teknisi (exclude current record)
        $this->db->where('username', $username);
        $this->db->where('id !=', $id);
        $teknisi_count = $this->db->get('teknisi')->num_rows();
        
        // Cek di tabel admin (exclude current record by username)
        $current_teknisi = $this->M_teknisi->select_by_id($id);
        $this->db->where('username', $username);
        if ($current_teknisi) {
            $this->db->where('username !=', $current_teknisi->username);
        }
        $admin_count = $this->db->get('admin')->num_rows();
        
        if ($teknisi_count > 0 || $admin_count > 0) {
            $this->form_validation->set_message('check_username_unique_update', 'Username sudah digunakan di sistem');
            return FALSE;
        }
        
        return TRUE;
    }
}
