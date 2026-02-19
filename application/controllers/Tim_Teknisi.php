<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Tim_Teknisi extends AUTH_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_tim_teknisi');
        $this->load->model('M_teknisi'); // Tambahkan model teknisi
    }

    // ajax ambil tim teknisi
    public function get_teknisi_by_tim() {
        $id_tim = $this->input->post('id_tim');
        if (!$id_tim) {
            echo json_encode([]);
            return;
        }

        $teknisi_list = $this->M_tim_teknisi->get_teknisi_by_tim_id($id_tim);
        echo json_encode($teknisi_list);
    }
    // Halaman utama Tim Teknisi
    public function index() {
        $data['userdata'] = $this->userdata;
        $data['dataTim_Teknisi'] = $this->M_tim_teknisi->select_all();
        $data['dataTeknisi'] = $this->M_teknisi->select_all(); // Load teknisi untuk dropdown

        $data['page'] = "tim_teknisi";
        $data['judul'] = "Data Tim Teknisi";
        $data['deskripsi'] = "Manage Data Tim Teknisi";
        $data['modal_tambah_tim_teknisi'] = show_my_modal('modals/modal_tambah_tim_teknisi', 'tambah-tim_teknisi', $data);

        $this->template->views('tim_teknisi/home', $data);
    }

    // Load data tim teknisi (AJAX)
    public function tampil() {
         $data['userdata'] = $this->userdata;
        if($this->userdata->level == 'admin') { 
            $data['dataTim_Teknisi'] = $this->M_tim_teknisi->select_all();
        }else{
          $data['dataTim_Teknisi'] = $this->M_tim_teknisi->get_all_tim_by_teknisi_id($this->userdata->id_teknisi);
        }

        $this->load->view('tim_teknisi/list_data', $data);
    }

    // Proses tambah data tim teknisi
    public function prosesTambah() {
        $this->form_validation->set_rules('nama', 'Nama', 'trim|required');
        
        // Validasi anggota array
        $anggota = $this->input->post('anggota');
        if (empty($anggota) || !is_array($anggota) || count($anggota) < 1) {
            $out['status'] = 'form';
            $out['msg'] = show_err_msg('Minimal harus memilih 1 anggota tim!');
            echo json_encode($out);
            return;
        }

        if ($this->form_validation->run() == TRUE) {
            // Prepare data for new structure
            $data = array(
                'nama' => trim($this->input->post('nama')),
                'anggota' => array_values(array_unique($anggota)) // Remove duplicates and reindex
            );
            
            // Check for minimum members
            if (count($data['anggota']) < 1) {
                $out['status'] = 'form';
                $out['msg'] = show_err_msg('Minimal harus memilih 1 anggota tim!');
            } else {
                // Check nama tim tidak duplikat
                if ($this->M_tim_teknisi->check_nama($data['nama']) > 0) {
                    $out['status'] = 'form';
                    $out['msg'] = show_err_msg('Nama tim sudah ada, gunakan nama lain!');
                } else {
                    $result = $this->M_tim_teknisi->insert($data);

                    $out['status'] = '';
                    $out['msg'] = $result
                        ? show_succ_msg('Data Tim Teknisi Berhasil ditambahkan', '20px')
                        : show_err_msg('Data Tim Teknisi Gagal ditambahkan', '20px');
                }
            }
            
        } else {
            $out['status'] = 'form';
            $out['msg'] = show_err_msg(validation_errors());
        }

        echo json_encode($out);
    }


    // Hapus data tim teknisi
    public function delete() {
        $id = $this->input->post('id');
        if (!$id) {
            echo show_err_msg('ID tidak ditemukan untuk dihapus', '20px');
            return;
        }

        $result = $this->M_tim_teknisi->delete($id);
        echo $result 
            ? show_succ_msg('Data tim teknisi berhasil dihapus', '20px') 
            : show_err_msg('Data tim teknisi gagal dihapus', '20px');
    }

    // Update data tim teknisi
    public function update() {
        $id = trim($_POST['id']);

        $data['dataTim_Teknisi'] = $this->M_tim_teknisi->select_by_id($id);
        $data['userdata'] = $this->userdata;
        $data['dataTeknisi'] = $this->M_teknisi->select_all(); // Load teknisi untuk dropdown

        echo show_my_modal('modals/modal_update_tim_teknisi', 'update-tim_teknisi', $data);
    }

    // Proses update data tim teknisi
    public function prosesUpdate() {
        $this->form_validation->set_rules('nama', 'Nama', 'trim|required');
        $this->form_validation->set_rules('id', 'ID', 'trim|required');
        
        // Validasi anggota array
        $anggota = $this->input->post('anggota');
        if (empty($anggota) || !is_array($anggota) || count($anggota) < 1) {
            $out['status'] = 'form';
            $out['msg'] = show_err_msg('Minimal harus memilih 1 anggota tim!');
            echo json_encode($out);
            return;
        }

        if ($this->form_validation->run() == TRUE) {
            // Prepare data for new structure
            $data = array(
                'id' => $this->input->post('id'),
                'nama' => trim($this->input->post('nama')),
                'anggota' => array_values(array_unique($anggota)) // Remove duplicates and reindex
            );
            
            // Check for minimum members
            if (count($data['anggota']) < 1) {
                $out['status'] = 'form';
                $out['msg'] = show_err_msg('Minimal harus memilih 1 anggota tim!');
            } else {
                // Check nama tim tidak duplikat (exclude current ID)
                if ($this->M_tim_teknisi->check_nama($data['nama'], $data['id']) > 0) {
                    $out['status'] = 'form';
                    $out['msg'] = show_err_msg('Nama tim sudah ada, gunakan nama lain!');
                } else {
                    $result = $this->M_tim_teknisi->update($data);

                    $out['status'] = '';
                    $out['msg'] = $result
                        ? show_succ_msg('Data Tim Teknisi Berhasil diupdate', '20px')
                        : show_err_msg('Data Tim Teknisi Gagal diupdate', '20px');
                }
            }
        } else {
            $out['status'] = 'form';
            $out['msg'] = show_err_msg(validation_errors());
        }

        echo json_encode($out);
    }

    // Export data tim teknisi ke Excel
    public function export() {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nama Tim');
        $sheet->setCellValue('C1', 'Anggota');
        $sheet->setCellValue('D1', 'Total Anggota');
        $sheet->setCellValue('E1', 'Created At');

        // Data
        $data = $this->M_tim_teknisi->select_all();
        $row = 2;
        foreach ($data as $d) {
            $sheet->setCellValue("A$row", $d->id);
            $sheet->setCellValue("B$row", $d->nama);
            $sheet->setCellValue("C$row", $d->nama_anggota ?: 'Tidak ada anggota');
            $sheet->setCellValue("D$row", $d->total_anggota);
            $sheet->setCellValue("E$row", $d->created_at);
            $row++;
        }

        // Auto resize columns
        foreach(range('A','E') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Style header
        $sheet->getStyle('A1:E1')->getFont()->setBold(true);
        $sheet->getStyle('A1:E1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('A1:E1')->getFill()->getStartColor()->setARGB('FFCCCCCC');

        // Output
        $filename = 'Data_Tim_Teknisi_' . date('Y-m-d_H-i-s') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    // Get detail tim dengan anggota (AJAX)
    public function detail() {
        $id = $this->input->post('id');
        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan']);
            return;
        }

        $tim = $this->M_tim_teknisi->get_tim_with_anggota_details($id);
        if (!$tim) {
            echo json_encode(['status' => 'error', 'message' => 'Data tim tidak ditemukan']);
            return;
        }

        $response = [
            'status' => 'success',
            'data' => [
                'id' => $tim->id,
                'nama' => $tim->nama,
                'total_anggota' => count($tim->anggota_details),
                'anggota' => $tim->anggota_details,
                'created_at' => $tim->created_at,
                'updated_at' => $tim->updated_at
            ]
        ];

        echo json_encode($response);
    }

    // Check availability teknisi (AJAX)
    public function checkTeknisiAvailability() {
        $teknisi_id = $this->input->post('teknisi_id');
        $exclude_tim_id = $this->input->post('exclude_tim_id');
        
        $available = $this->M_tim_teknisi->check_teknisi_availability($teknisi_id, $exclude_tim_id);
        
        echo json_encode([
            'available' => $available,
            'message' => $available ? 'Teknisi tersedia' : 'Teknisi sudah tergabung dalam tim lain'
        ]);
    }

    // Get tim by teknisi (untuk referensi)
    public function getTimByTeknisi() {
        $teknisi_id = $this->input->post('teknisi_id');
        $tim_list = $this->M_tim_teknisi->get_tim_by_teknisi_id($teknisi_id);
        
        echo json_encode([
            'status' => 'success',
            'data' => $tim_list
        ]);
    }
}
