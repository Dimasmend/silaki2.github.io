<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Timpelanggan extends AUTH_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_timpelanggan');
        $this->load->model('M_pelanggan');
        $this->load->model('M_tim_teknisi');
        $this->load->model('M_teknisi');
    }

    public function index() {
        
        
        $data['userdata'] = $this->userdata;
        $data['dataPelanggan'] = $this->M_pelanggan->select_all();
        $data['dataTim_Teknisi'] = $this->M_tim_teknisi->select_all();
        $data['dataTeknisi'] = $this->M_teknisi->select_all();

        $data['page'] = "timpelanggan";
        $data['judul'] = "Penugasan Teknisi";
        $data['deskripsi'] = "Manage Data Penugasan";
        $data['modal_tambah_penugasan'] = show_my_modal('modals/modal_tambah_penugasan', 'tambah-penugasan', $data);

        $this->template->views('timpelanggan/home', $data);
    }

    public function tampil() {
       
        $data['dataTim_Pelanggan'] = $this->M_timpelanggan->select_all();
        $this->load->view('timpelanggan/list_data', $data);
    }

    public function tambah()
    {
        
        $this->form_validation->set_rules('id_pelanggan', 'Id Pelanggan', 'trim|required');
        $this->form_validation->set_rules('id_tim', 'Id Tim', 'trim|required');
        $this->form_validation->set_rules('id_teknisi', 'Id Teknisi', 'trim|required');
        $this->form_validation->set_rules('deskripsi_penugasan', 'Deskripsi Penugasan', 'trim|required');
        $this->form_validation->set_rules('tanggal_penugasan', 'Tanggal Penugasan', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');

        if ($this->form_validation->run() == TRUE) 
        {
            $id_pelanggan = $this->input->post('id_pelanggan', TRUE);
            $id_tim = $this->input->post('id_tim', TRUE);
            $id_teknisi = $this->input->post('id_teknisi', TRUE);
            $deskripsi_penugasan = $this->input->post('deskripsi_penugasan', TRUE);
            $tanggal_penugasan = $this->input->post('tanggal_penugasan', TRUE);
            $status = $this->input->post('status', TRUE);

        // Simpan ke tabel teknisi
        $data = [
            'id_pelanggan' => $id_pelanggan,
            'id_tim' => $id_tim,
            'id_teknisi' => $id_teknisi,
            'deskripsi_penugasan' => $deskripsi_penugasan,
            'tanggal_penugasan' => $tanggal_penugasan,
            'status' => $status
             ];

        $result = $this->M_timpelanggan->insert($data);

        if ($result > 0) 
        {
            $out['status'] = '';
            $out['msg'] = show_succ_msg('Data penugasan berhasil ditambahkan', '20px');
        } else {
            $out['status'] = '';
            $out['msg'] = show_err_msg('Data penugasan gagal ditambahkan', '20px');
        }
        }else{
            $out['status'] = 'form';
            $out['msg'] = show_err_msg(validation_errors());
        }

        echo json_encode($out);
    }

    public function update() {
        $id = trim($_POST['id']);

        $data['dataPenugasan'] = $this->M_timpelanggan->select_by_id($id);
        $data['userdata'] = $this->userdata;
        $data['dataPelanggan'] = $this->M_pelanggan->select_all();
        $data['dataTim_Teknisi'] = $this->M_tim_teknisi->select_all();
        $data['dataTeknisi'] = $this->M_teknisi->select_all();
        echo show_my_modal('modals/modal_update_penugasan', 'update-penugasan', $data);

    }

    public function prosesUpdate() {
        $this->form_validation->set_rules('id_pelanggan', 'Id Pelanggan', 'trim|required');
        $this->form_validation->set_rules('id_tim', 'Id Tim', 'trim|required');
        $this->form_validation->set_rules('id_teknisi', 'Id Teknisi', 'trim|required');
        $this->form_validation->set_rules('deskripsi_penugasan', 'Deskripsi Penugasan', 'trim|required');
        $this->form_validation->set_rules('tanggal_penugasan', 'Tanggal Penugasan', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');

        if ($this->form_validation->run() == TRUE) {
            $id = $this->input->post('id_penugasan', TRUE);
            $id_pelanggan = $this->input->post('id_pelanggan', TRUE);
            $id_tim = $this->input->post('id_tim', TRUE);
            $id_teknisi = $this->input->post('id_teknisi', TRUE);
            $deskripsi_penugasan = $this->input->post('deskripsi_penugasan', TRUE);
            $tanggal_penugasan = $this->input->post('tanggal_penugasan', TRUE);
            $status = $this->input->post('status', TRUE);

            // Simpan ke tabel teknisi
            $data = [
                'id_pelanggan' => $id_pelanggan,
                'id_tim' => $id_tim,
                'id_teknisi' => $id_teknisi,
                'deskripsi_penugasan' => $deskripsi_penugasan,
                'tanggal_penugasan' => $tanggal_penugasan,
                'status' => $status
            ];

            //die(json_encode($data));

            $result = $this->M_timpelanggan->update($id, $data);

            if ($result > 0) {
                $out['status'] = '';
                $out['msg'] = show_succ_msg('Data penugasan berhasil diupdate', '20px');
            } else {
                $out['status'] = '';
                $out['msg'] = show_err_msg('Data penugasan gagal diupdate', '20px');
            }
        } else {
            $out['status'] = 'form';
            $out['msg'] = show_err_msg(validation_errors());
        }

        echo json_encode($out);
    }

     // Hapus data tim_pelanggan
    public function delete() {
        $id = $this->input->post('id');
        if (!$id) {
            echo show_err_msg('ID tidak ditemukan untuk dihapus', '20px');
            return;
        }

        $result = $this->M_timpelanggan->delete($id);

        echo $result > 0 
            ? show_succ_msg('Data penugasan berhasil dihapus', '20px') 
            : show_err_msg('Data penugasan gagal dihapus', '20px');
    }

    /*
    public function hapus() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $this->input->post('id');
            
            $result = $this->M_timpelanggan->delete($id);
            
            if ($result > 0) {
                $response['status'] = 1;
                $response['pesan'] = "Data tim pelanggan berhasil dihapus!";
            } else {
                $response['status'] = 0;
                $response['pesan'] = "Data tim pelanggan gagal dihapus!";
            }
            
            echo json_encode($response);
        }
    }
        */

   
}
