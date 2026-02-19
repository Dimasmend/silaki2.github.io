<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('M_admin');
		$this->load->library('session');
	}
	
	public function index() {
		if ($this->session->userdata('logged_in')) {
			redirect('Home');
		}
		$this->load->view('login');
	}

	public function login() {
		$username = $this->input->post('username');
		$password = md5($this->input->post('password'));

		// Cek di tabel admin
		$user = $this->db->get_where('admin', [
			'username' => $username,
			'password' => $password
		])->row();

		if ($user) {
			$id_teknisi = 0;

			if ($user->level === 'karyawan') {
				// Jika levelnya karyawan, cari id_teknisi dari tabel teknisi
				$teknisi = $this->db->get_where('teknisi', ['username' => $user->username])->row();
				if ($teknisi) {
					$id_teknisi = $teknisi->id;
				}
			}

			// Set session data
			$session_data = [
				'logged_in' => TRUE,
				'user_id' => $user->id,
				'username' => $user->username,
				'nama' => $user->nama,
				'level' => $user->level,
				'foto' => $user->foto,
				'id_teknisi' => $id_teknisi
			];
			
			$this->session->set_userdata($session_data);
			
			// Redirect ke halaman yang sama dengan karyawan
			redirect('Home');
		} else {
			$this->session->set_flashdata('error', 'Username atau password salah!');
			redirect('Auth');
		}
	}

	public function logout() {
		$this->session->sess_destroy();
		redirect('Auth');
	}
}

/* End of file Login.php */
/* Location: ./application/controllers/Login.php */