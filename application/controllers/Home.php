<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends AUTH_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model('M_pegawai');
		$this->load->model('M_posisi');
		$this->load->model('M_kota');
		$this->load->model('M_admin');
		$this->load->model('M_teknisi');
		$this->load->model('M_tim_teknisi');
		$this->load->model('M_aktivitas');
		$this->load->model('M_pelanggan');
	}

	public function index() {
		
		//$data['jml_user'] = $this->M_admin->total_rows();
		

		$data['userdata'] = $this->userdata;

		if ($this->userdata->level == 'karyawan')
		{
			$id_teknisi = $this->userdata->id_teknisi;
			$data['jml_aktivitas'] = $this->M_aktivitas->total_rows_by_teknisi($id_teknisi);
			$data['jml_pelanggan'] = $this->M_pelanggan->total_rows_by_teknisi($id_teknisi);
			$data['jml_tim_teknisi'] = $this->M_tim_teknisi->total_rows_by_teknisi($id_teknisi);
		}else{
			$data['jml_teknisi'] = $this->M_teknisi->total_rows();
			$data['jml_tim_teknisi'] = $this->M_tim_teknisi->total_rows();
			$data['jml_aktivitas'] = $this->M_aktivitas->total_rows();
			$data['jml_pelanggan'] = $this->M_pelanggan->total_rows();
		}

		$data['page'] = "home";
		$data['judul'] = "Beranda";
		$data['deskripsi'] = "Manage Data";
		$this->template->views('home', $data);
	}

	public function list_user() {
		$data['userdata'] = $this->userdata;
		$data['page'] = "data_user";
		$data['judul'] = "Data User";
		$data['deskripsi'] = "Manage Data User";
		$data['listuser'] = $this->M_admin->selectAll();
		$this->template->views('listuser', $data);
	}

	public function detailuser() {
		$data['userdata'] = $this->userdata;
		$iduser = $this->input->get('id');
		$data['page'] = "detail_data_user";
		$data['judul'] = "Detail Data User";
		$data['deskripsi'] = "Manage Detail Data User";
		$data['detailData'] = $this->M_admin->select2($iduser);
		$this->template->views('listuser_detail', $data);
	}
}

/* End of file Home.php */
/* Location: ./application/controllers/Home.php */
