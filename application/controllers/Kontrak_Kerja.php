<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Kontrak_Kerja extends AUTH_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_kontrak_kerja');
        $this->load->model('M_pelanggan');
    }

    public function index() {
        $data['userdata'] = $this->userdata;
        $data['dataKontrak_Kerja'] = $this->M_kontrak_kerja->select_all();

        $data['page'] = "kontrak_kerja";
        $data['judul'] = "Data Kontrak Kerja";
        $data['deskripsi'] = "Manage Data Kontrak Kerja";

        // Load data dropdown pelanggan untuk modal tambah
        $data['pelanggan'] = $this->M_pelanggan->select_all();
        

        $data['modal_tambah_kontrak_kerja'] = show_my_modal(
            'modals/modal_tambah_kontrak_kerja',
            'tambah-kontrak_kerja',
            $data
        );

        $this->template->views('kontrak_kerja/home', $data);
    }

    public function tampil() {
        $data['dataKontrak_Kerja'] = $this->M_kontrak_kerja->select_all();
        $this->load->view('kontrak_kerja/list_data', $data);
    }

    public function prosesTambah() {
        $this->form_validation->set_rules('pelanggan', 'Pelanggan', 'trim|required');
        $this->form_validation->set_rules('tanggal_kontrak', 'Tanggal_Kontrak', 'trim|required');
        $this->form_validation->set_rules('ditandatangani', 'Ditandatangani', 'required');

        $data = $this->input->post();
        if ($this->form_validation->run() == TRUE) {
            $result = $this->M_kontrak_kerja->insert($data);
            $out['status'] = '';
            $out['msg'] = $result > 0
                ? show_succ_msg('Data Kontrak Kerja Berhasil ditambahkan', '20px')
                : show_err_msg('Data Kontrak Kerja Gagal ditambahkan', '20px');
        } else {
            $out['status'] = 'form';
            $out['msg'] = show_err_msg(validation_errors());
        }

        echo json_encode($out);
    }

    public function update() {
        $id = $this->input->post('id');
        $data['dataKontrak_Kerja'] = $this->M_kontrak_kerja->select_by_id($id);
        $data['userdata'] = $this->userdata;

        // Tambahkan data pelangganke modal update
        $data['pelanggan'] = $this->M_pelanggan->select_all();
        
        echo show_my_modal(
            'modals/modal_update_kontrak_kerja',
            'update-kontrak_kerja',
            $data
        );
    }

    public function prosesUpdate() {
    $this->form_validation->set_rules('pelanggan', 'Pelanggan', 'trim|required');
    $this->form_validation->set_rules('tanggal_kontrak', 'Tanggal Kontrak', 'trim|required');
    $this->form_validation->set_rules('ditandatangani', 'Ditandatangani', 'required');

    $data = $this->input->post();

    // DEBUG: tampilkan semua data post untuk memastikan value dikirim
    // Jangan lupa hapus ini di production!
    log_message('error', 'POST UPDATE: ' . print_r($data, true));

    if ($this->form_validation->run() == TRUE) {
        $result = $this->M_kontrak_kerja->update($data);
        $out['status'] = '';
        $out['msg'] = $result > 0
            ? show_succ_msg('Data Kontrak Kerja Berhasil diupdate', '20px')
            : show_err_msg('Data Kontrak Kerja Gagal diupdate', '20px');
    } else {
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

        $result = $this->M_kontrak_kerja->delete($id);

        echo $result > 0 
            ? show_succ_msg('Data Kontrak Kerja berhasil dihapus', '20px') 
            : show_err_msg('Data Kontrak Kerja gagal dihapus', '20px');
    }

    public function export() {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Pelanggan');
        $sheet->setCellValue('C1', 'Tanggal Kontrak');
        $sheet->setCellValue('D1', 'Ditandatangani');

        // Data
        $data = $this->M_kontrak_kerja->select_all();
        $row = 2;
        foreach ($data as $d) {
            $sheet->setCellValue("A$row", $d->id);
            $sheet->setCellValue("B$row", $d->pelanggan);
            $sheet->setCellValue("C$row", $d->tanggal_kontrak);
            $sheet->setCellValue("D$row", $d->ditandatangani);

            $row++;
        }

        $filename = 'Data_Kontrak_Kerja.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }
}
