<?php
// application/controllers/Aktivitas.php

defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Aktivitas extends AUTH_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_aktivitas');
        $this->load->model('M_pelanggan');
        $this->load->model('M_tim_teknisi');
        $this->load->model('M_teknisi');
    }

    public function index() {
        $data['userdata'] = $this->userdata;
       // $data['dataaktivitas'] = $this->M_aktivitas->select_all();

        $data['page'] = "aktivitas";
        $data['judul'] = "Data Aktivitas";
        $data['deskripsi'] = "Manage Data Aktivitas";
        $id_teknisi = $this->userdata->id_teknisi;
        $data['dataPelanggan'] = $this->M_pelanggan->selectallpenugasan($id_teknisi);
        //$data['tim_teknisi'] = $this->M_tim_teknisi->select_all();
       // $data['teknisi'] = $this->M_teknisi->get_all_teknisi();
      $data['modal_tambah_kegiatan'] = show_my_modal(
            'modals/modal_tambah_kegiatan',
            'tambah-kegiatan',
            $data,
            'lg'
        );

        $this->template->views('aktivitas/home', $data);
    }

    public function tampil() {
        
        $data['dataAktivitas'] = $this->M_aktivitas->select_all();
        $this->load->view('aktivitas/list_data', $data);
    }

    function tampilkegiatan() {
        $data['userdata'] = $this->userdata;
        $id_teknisi = $this->userdata->id_teknisi;
        $data['dataAktivitas'] = $this->M_aktivitas->select_all_kegiatan($id_teknisi);
        $this->load->view('aktivitas/list_data', $data);
    }

    public function tampillaporan() {
        // Ambil data POST untuk filter
        $filters = array();

        // Default filter teknisi jika id_teknisi > 0
        if ($this->userdata->id_teknisi > 0) {
            $filters['teknisi'] = $this->userdata->id_teknisi;
        }

        if ($this->input->post()) {
            $filters['tanggal_dari'] = $this->input->post('tanggal_dari');
            $filters['tanggal_sampai'] = $this->input->post('tanggal_sampai');
            $filters['pelanggan'] = $this->input->post('pelanggan');
            $filters['tim'] = $this->input->post('tim');
            $filters['status'] = $this->input->post('status');
            // Override teknisi filter jika id_teknisi > 0
            if ($this->userdata->id_teknisi > 0) {
            $filters['teknisi'] = $this->userdata->id_teknisi;
            } else {
            $filters['teknisi'] = $this->input->post('teknisi');
            }
        }
        
      
        
        // Ambil data aktivitas berdasarkan filter atau tampilkan semua jika tidak ada filter
        $data['dataAktivitas'] = $this->M_aktivitas->select_all_kegiatan_with_filter($filters);
        $this->load->view('aktivitas/list_data_laporan', $data);
    }

    public function get_teknisi_by_penugasan() {
        $id_teknisi = $this->userdata->id_teknisi;
        $id_penugasan = $this->input->post('id_penugasan');
        $data = $this->M_teknisi->get_teknisi_by_penugasan($id_penugasan,$id_teknisi);
        echo json_encode($data);
    }

    public function tambah()
    {
        $this->form_validation->set_rules('id_penugasan', 'Id Pelanggan', 'trim|required');
        $this->form_validation->set_rules('id_teknisi', 'Id Teknisi', 'trim|required');
        $this->form_validation->set_rules('kegiatan', 'Deskripsi Kegiatan / Aktivitas', 'trim|required');
        $this->form_validation->set_rules('tanggal_pengerjaan', 'Tanggal Pengerjaan', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');

        if ($this->form_validation->run() == TRUE) 
        {
            $id_penugasan = $this->input->post('id_penugasan', TRUE);
            $id_teknisi = $this->input->post('id_teknisi', TRUE);
            $kegiatan = $this->input->post('kegiatan', TRUE);
            $catatan = $this->input->post('catatan', TRUE);
            $tanggal_pengerjaan = $this->input->post('tanggal_pengerjaan', TRUE);
            $status = $this->input->post('status', TRUE);

            $dokumentasi = '';
            if (isset($_FILES['dokumentasi']) && isset($_FILES['dokumentasi']['name']) && $_FILES['dokumentasi']['name'] != '') {
                $dokumentasi = $_FILES['dokumentasi']['name'];
                $dokumentasi_tmp = $_FILES['dokumentasi']['tmp_name'];
                // Generate unique filename
                $ext = pathinfo($dokumentasi, PATHINFO_EXTENSION);
                $dokumentasi = uniqid('dokumentasi_', true) . '.' . $ext;
                $dokumentasi_dir = 'uploads/dokumentasi/';
                move_uploaded_file($dokumentasi_tmp, $dokumentasi_dir . $dokumentasi);
            }


        // Simpan ke tabel teknisi
        $data = [
            'id_penugasan' => $id_penugasan,
            'id_teknisi' => $id_teknisi,
            'kegiatan' => $kegiatan,
            'catatan' => $catatan,
            'tanggal_pengerjaan' => $tanggal_pengerjaan,
            'status' => $status,
            'dokumentasi' => $dokumentasi
        ];

        $result = $this->M_aktivitas->insert($data);

        if ($result > 0) 
        {
            $out['status'] = '';
            $out['msg'] = show_succ_msg('Data aktivitas berhasil ditambahkan', '20px');
        } else {
            $out['status'] = '';
            $out['msg'] = show_err_msg('Data aktivitas gagal ditambahkan', '20px');
        }
        }else{
            $out['status'] = 'form';
            $out['msg'] = show_err_msg(validation_errors());
        }

        echo json_encode($out);
    }

    public function prosesTambah() {
        $this->_validate();
        $data = $this->input->post();

        if ($this->form_validation->run() == TRUE) {
            $result = $this->M_aktivitas->insert($data);
            $out['status'] = '';
            $out['msg'] = $result > 0 ? show_succ_msg('Data Aktivitas Berhasil ditambahkan', '20px') : show_err_msg('Data Aktivitas Gagal ditambahkan', '20px');
        } else {
            $out['status'] = 'form';
            $out['msg'] = show_err_msg(validation_errors());
        }

        echo json_encode($out);
    }

    public function update() {
        $id = $this->input->post('id');
        $data['dataKegiatan'] = $this->M_aktivitas->select_kegiatan($id);
        $data['userdata'] = $this->userdata;        
        $id_teknisi = $this->userdata->id_teknisi;
        $data['dataPelanggan'] = $this->M_pelanggan->selectallpenugasan($id_teknisi);
        $kegiatan = $data['dataKegiatan'];
        $id_tim = $kegiatan->idTim;
        $data['dataTeknisi'] = $this->M_tim_teknisi->get_teknisi_by_tim_id($id_tim,$id_teknisi);

        echo show_my_modal('modals/modal_update_kegiatan', 'update-kegiatan', $data, 'lg');
    }

    public function prosesUpdateKegiatan() {
        $this->form_validation->set_rules('uid_penugasan', 'Id Pelanggan', 'trim|required');
        $this->form_validation->set_rules('uid_teknisi', 'Id Teknisi', 'trim|required');
        $this->form_validation->set_rules('ukegiatan', 'Deskripsi Kegiatan / Aktivitas', 'trim|required');
        $this->form_validation->set_rules('utanggal_pengerjaan', 'Tanggal Pengerjaan', 'trim|required');
        $this->form_validation->set_rules('ustatus', 'Status', 'trim|required');

        if ($this->form_validation->run() == TRUE) 
        {
            $id_kegiatan = $this->input->post('uid_kegiatan', TRUE);
            $id_penugasan = $this->input->post('uid_penugasan', TRUE);
            $id_teknisi = $this->input->post('uid_teknisi', TRUE);
            $kegiatan = $this->input->post('ukegiatan', TRUE);
            $catatan = $this->input->post('ucatatan', TRUE);
            $tanggal_pengerjaan = $this->input->post('utanggal_pengerjaan', TRUE);
            $status = $this->input->post('ustatus', TRUE);

            $dokumentasi = '';
            if (isset($_FILES['udokumentasi']) && isset($_FILES['udokumentasi']['name']) && $_FILES['udokumentasi']['name'] != '') {
                $dokumentasi = $_FILES['udokumentasi']['name'];
                $dokumentasi_tmp = $_FILES['udokumentasi']['tmp_name'];
                // Generate unique filename
                $ext = pathinfo($dokumentasi, PATHINFO_EXTENSION);
                $dokumentasi = uniqid('dokumentasi_', true) . '.' . $ext;
                $dokumentasi_dir = 'uploads/dokumentasi/';
                move_uploaded_file($dokumentasi_tmp, $dokumentasi_dir . $dokumentasi);
            }


        // Simpan ke tabel teknisi
        $data = [
            'id_kegiatan' => $id_kegiatan,
            'id_penugasan' => $id_penugasan,
            'id_teknisi' => $id_teknisi,
            'kegiatan' => $kegiatan,
            'catatan' => $catatan,
            'tanggal_pengerjaan' => $tanggal_pengerjaan,
            'status' => $status,
            'dokumentasi' => $dokumentasi
        ];

        $result = $this->M_aktivitas->update($data);

        if ($result > 0) 
        {
            $out['status'] = '';
            $out['msg'] = show_succ_msg('Data aktivitas berhasil diupdate', '20px');
        } else {
            $out['status'] = '';
            $out['msg'] = show_err_msg('Data aktivitas gagal diupdate', '20px');
        }
        }else{
            $out['status'] = 'form';
            $out['msg'] = show_err_msg(validation_errors());
        }

        echo json_encode($out);
    }

    public function delete() {
        $id = $this->input->post('id');
        if (!$id) {
            echo show_err_msg('ID tidak ditemukan untuk dihapus', '20px');
            return;
        }

        $result = $this->M_aktivitas->delete($id);
        echo $result > 0 ? show_succ_msg('Data Aktivitas berhasil dihapus', '20px') : show_err_msg('Data Aktivitas gagal dihapus', '20px');
    }

    public function laporan() {
        $userdata = $this->userdata;
        $data['page'] = "laporan";
        $data['judul'] = "Laporan";
        $data['deskripsi'] = "Data Aktivitas";

        $data['dataPelanggan'] = $this->M_pelanggan->select_all();       
        $data['dataTim'] = $this->M_tim_teknisi->select_tim_all();     
        $data['dataTeknisi'] = $this->M_teknisi->get_all_teknisi();
         // Ambil data POST untuk filter
        $filters = array();
        // Default filter teknisi jika id_teknisi > 0
        if ($this->userdata->id_teknisi > 0) {
            $filters['teknisi'] = $this->userdata->id_teknisi;
        }

        if ($this->input->post()) {
            $filters['tanggal_dari'] = $this->input->post('tanggal_dari');
            $filters['tanggal_sampai'] = $this->input->post('tanggal_sampai');
            $filters['pelanggan'] = $this->input->post('pelanggan');
            $filters['tim'] = $this->input->post('tim');
            $filters['status'] = $this->input->post('status');
            // Override teknisi filter jika id_teknisi > 0
            if ($this->userdata->id_teknisi > 0) {
            $filters['teknisi'] = $this->userdata->id_teknisi;
            } else {
            $filters['teknisi'] = $this->input->post('teknisi');
            }
        }
        
        // Ambil data aktivitas berdasarkan filter atau tampilkan semua jika tidak ada filter
        $data['dataAktivitas'] = $this->M_aktivitas->select_all_kegiatan_with_filter($filters);
        
        // Untuk mempertahankan nilai filter di form setelah submit
        $data['filter_values'] = $filters;
        
        $data['userdata'] = $userdata;
        
        // Jika ada request untuk print/export ke PDF, redirect ke halaman laporan terpisah
        if ($this->input->post('action') == 'print') {
            $this->print_laporan($filters);
            return;
        }
        
        $this->template->views('aktivitas/laporan', $data);
    }

    public function print_laporan($filters = array()) {
        // Jika tidak ada filter yang dikirim via parameter, ambil dari POST
        if (empty($filters)) {
            $filters = array();
            if ($this->input->post()) {
                $filters['tanggal_dari'] = $this->input->post('tanggal_dari');
                $filters['tanggal_sampai'] = $this->input->post('tanggal_sampai');
                $filters['pelanggan'] = $this->input->post('pelanggan');
                $filters['tim'] = $this->input->post('tim');
                $filters['teknisi'] = $this->input->post('teknisi');
                $filters['status'] = $this->input->post('status');
            }
        }
        
        $data['dataAktivitas'] = $this->M_aktivitas->select_all_kegiatan_with_filter($filters);
        $data['userdata'] = $this->userdata;
        
        $this->load->view('laporan/laporan', $data);
    }

    public function laporan_admin() {
        $data['userdata'] = $this->userdata;
        $data['dataTeknisi'] = $this->M_teknisi->get_all_teknisi();
        $data['dataPelanggan'] = $this->M_pelanggan->select_all();
        $data['dataTimTeknisi'] = $this->M_tim_teknisi->select_all();

        $data['aktivitas_per_teknisi'] = [];
        foreach ($data['dataTeknisi'] as $teknisi) {
            $data['aktivitas_per_teknisi'][$teknisi->nama] = $this->M_aktivitas->count_by_teknisi($teknisi->nama);
        }

        $data['page'] = "laporan_admin";
        $data['judul'] = "Laporan Aktivitas Teknisi";
        $data['deskripsi'] = "Laporan Aktivitas Kerja Per Teknisi";
        $this->template->views('aktivitas/laporan_admin', $data);
    }

    public function save_laporan() {
        log_message('error', 'POST save_laporan: ' . print_r($this->input->post(), true));
        $this->_validate();
        $data = $this->input->post();

        if ($this->form_validation->run() == TRUE) {
            $result = $this->M_aktivitas->insert($data);
            $response = $result > 0
                ? ['status' => 'success', 'message' => 'Data aktivitas berhasil disimpan']
                : ['status' => 'error', 'message' => 'Gagal menyimpan data aktivitas'];
        } else {
            $response = ['status' => 'error', 'message' => validation_errors()];
        }

        echo json_encode($response);
    }

    public function generate_laporan($teknisi_nama = null) {
        if (!$teknisi_nama) redirect('aktivitas/laporan_admin');
        $data['userdata'] = $this->userdata;
        $data['teknisi_nama'] = $teknisi_nama;
        $data['dataAktivitas'] = $this->M_aktivitas->select_by_teknisi($teknisi_nama);
        $data['teknisi_info'] = $this->M_teknisi->get_teknisi_full($teknisi_nama);
        $this->load->view('aktivitas/laporan_teknisi_detail', $data);
    }

    public function laporan_teknisi($teknisi_nama = null) {
        if (!$teknisi_nama) redirect('aktivitas/laporan_admin');
        $data['userdata'] = $this->userdata;
        $data['teknisi_nama'] = $teknisi_nama;
        $data['dataAktivitas'] = $this->M_aktivitas->select_by_teknisi($teknisi_nama);
        $this->load->view('aktivitas/laporan_teknisi_detail', $data);
    }

    public function laporan_semua_teknisi() {
        $data['userdata'] = $this->userdata;
        $data['dataTeknisi'] = $this->M_teknisi->get_all_teknisi();
        $data['aktivitas_semua'] = [];

        foreach ($data['dataTeknisi'] as $teknisi) {
            $data['aktivitas_semua'][$teknisi->nama] = $this->M_aktivitas->select_by_teknisi($teknisi->nama);
        }

        $this->load->view('aktivitas/laporan_semua_teknisi', $data);
    }

    private function _validate() {
        $this->form_validation->set_rules('teknisi', 'Teknisi', 'trim|required');
        $this->form_validation->set_rules('bidang', 'Bidang', 'trim|required');
        $this->form_validation->set_rules('tugas', 'Tugas', 'trim|required');
        $this->form_validation->set_rules('pelanggan', 'Pelanggan', 'required');
        $this->form_validation->set_rules('no_kontak', 'No Kontak', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('tim_teknisi', 'Tim Teknisi', 'trim|required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|required');
    }

    public function export() {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Teknisi');
        $sheet->setCellValue('C1', 'Bidang');
        $sheet->setCellValue('D1', 'Pelanggan');
        $sheet->setCellValue('E1', 'No Kontak');
        $sheet->setCellValue('F1', 'Alamat');
        $sheet->setCellValue('G1', 'Tanggal');
        $sheet->setCellValue('H1', 'Tim Teknisi');
        $sheet->setCellValue('I1', 'Deskripsi');

        $data = $this->M_aktivitas->select_all();
        $row = 2;
        foreach ($data as $d) {
            $sheet->setCellValue("A$row", $d->id);
            $sheet->setCellValue("B$row", $d->teknisi);
            $sheet->setCellValue("C$row", $d->bidang);
            $sheet->setCellValue("D$row", $d->pelanggan);
            $sheet->setCellValue("E$row", $d->no_kontak);
            $sheet->setCellValue("F$row", $d->alamat);
            $sheet->setCellValue("G$row", $d->tanggal);
            $sheet->setCellValue("H$row", $d->tim_teknisi);
            $sheet->setCellValue("I$row", $d->deskripsi);
            $row++;
        }

        $filename = 'Data_Instalasi.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }
}
