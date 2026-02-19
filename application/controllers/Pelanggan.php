<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Pelanggan extends AUTH_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_pelanggan');
        $this->load->model('M_tim_teknisi');
    }

    // Halaman utama Pelanggan
    public function index() {
        $data['userdata'] = $this->userdata;
        $data['dataPelanggan'] = $this->M_pelanggan->select_all();
        $data['dataTim_Teknisi'] = $this->M_tim_teknisi->select_all();

        $data['page'] = "pelanggan";
        $data['judul'] = "Data Pelanggan";
        $data['deskripsi'] = "Manage Data Pelanggan";
        $data['modal_tambah_pelanggan'] = show_my_modal('modals/modal_tambah_pelanggan', 'tambah-pelanggan', $data);

        $this->template->views('pelanggan/home', $data);
    }

    // Load data pelanggan (AJAX)
    public function tampil() {
        
        if($this->userdata->level == 'admin') { 
          $data['dataPelanggan'] = $this->M_pelanggan->select_all();
        }else{
          $data['dataPelanggan'] = $this->M_pelanggan->select_by_teknisi($this->userdata->id_teknisi);
        }
        $this->load->view('pelanggan/list_data', $data);
    }

    // Proses tambah data pelanggan
    public function prosesTambah() {
		$this->form_validation->set_rules('nama', 'Nama', 'trim|required');
		$this->form_validation->set_rules('no_kontak', 'No Kontak', 'trim|required');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		$this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|required');
		//$this->form_validation->set_rules('tim_teknisi', 'Tim_Teknisi', 'trim|required');
		
		$data = $this->input->post();
		if ($this->form_validation->run() == TRUE) {
			$result = $this->M_pelanggan->insert($data);

			if ($result > 0) {
				$out['status'] = '';
				$out['msg'] = show_succ_msg('Data Pelanggan Berhasil ditambahkan', '20px');
			} else {
				$out['status'] = '';
				$out['msg'] = show_err_msg('Data Pelanggan Gagal ditambahkan', '20px');
			}
		} else {
			$out['status'] = 'form';
			$out['msg'] = show_err_msg(validation_errors());
		}

		echo json_encode($out);
	}


//Update

		public function update() {
		$id = trim($_POST['id']);

		$data['dataPelanggan'] = $this->M_pelanggan->select_by_id($id);
		$data['userdata'] = $this->userdata;
		$data['dataTim_Teknisi'] = $this->M_tim_teknisi->select_all();

		echo show_my_modal('modals/modal_update_pelanggan', 'update-pelanggan', $data);
	}





//PROSES UPDATE
	public function prosesUpdate() {

		$this->form_validation->set_rules('nama', 'Nama', 'trim|required');
		$this->form_validation->set_rules('no_kontak', 'Nomor Kontak', 'trim|required');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required');
		$this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|required');
		//$this->form_validation->set_rules('tim_teknisi', 'Tim_Teknisi', 'trim|required');
			

		$data 	= $this->input->post();
		if ($this->form_validation->run() == TRUE) {
			$result = $this->M_pelanggan->update($data);

			if ($result > 0) {
				$out['status'] = '';
				$out['msg'] = show_succ_msg('Data Pelanggan Berhasil diupdate', '20px');
			} else {
				$out['status'] = '';
				$out['msg'] = show_succ_msg('Data Pelanggan Gagal diupdate', '20px');
			}
		} else {
			$out['status'] = 'form';
			$out['msg'] = show_err_msg(validation_errors());
		}

		echo json_encode($out);
	}

    // Hapus data pelanggan
    public function delete() {
        $id = $this->input->post('id');
        if (!$id) {
            echo show_err_msg('ID tidak ditemukan untuk dihapus', '20px');
            return;
        }

        $result = $this->M_pelanggan->delete($id);

        echo $result > 0 
            ? show_succ_msg('Data pelanggan berhasil dihapus', '20px') 
            : show_err_msg('Data pelanggan gagal dihapus', '20px');
    }

    // Export data pelanggan ke Excel
    public function export() {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'Nomor Kontak');
        $sheet->setCellValue('D1', 'Alamat');
        $sheet->setCellValue('E1', 'Tanggal');
        $sheet->setCellValue('F1', 'Deskripsi');
        $sheet->setCellValue('G1', 'Tim_Teknisi');

      
        // Data
        $data = $this->M_pelanggan->select_all();
        $row = 2;
        foreach ($data as $d) {
            $sheet->setCellValue("A$row", $d->id);
            $sheet->setCellValue("B$row", $d->nama);
            $sheet->setCellValue("C$row", $d->no_kontak);
            $sheet->setCellValue("D$row", $d->alamat);
            $sheet->setCellValue("D$row", $d->tanggal);
            $sheet->setCellValue("D$row", $d->deskripsi);
            $sheet->setCellValue("D$row", $d->tim_teknisi);
            $row++;
        }

        // Output
        $filename = 'Data_Pelanggan.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }
}
