<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dailyreport extends CI_Controller {

    function __construct() {
        parent::__construct();
        if (!($this->session->userdata('logged_in'))) {
            redirect(site_url("/login"));
        }
        $this->load->model('Product_history_model', 'history');
    }

    public function index()
    {
        // Get daily history data (last 30 days)
        $daily_history_data = $this->history->get_all_daily_history(30);
        $total_paid = $this->history->get_total_paid(30);
        
        // Calculate totals
        $total_count = 0;
        foreach($daily_history_data as $d) {
            $total_count += $d->count;
        }
        
        $data = [
            'title' => 'Daily Report',
            'daily_history_data' => $daily_history_data,
            'total_paid' => $total_paid,
            'total_count' => $total_count
        ];
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('daily_report', $data);
        $this->load->view('layout/footer');
    }

    public function add()
    {
        $type = $this->input->post('product_type');
        $date = $this->input->post('date');
        $count = intval($this->input->post('count'));
        
        if ($type && $date && $count >= 0) {
            $this->history->add_daily_entry($type, $date, $count);
            $this->session->set_flashdata('alert', '<div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>Data harian berhasil ditambahkan</div>');
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i>Gagal menambahkan data harian</div>');
        }
        
        redirect('dailyreport');
    }

    public function update()
    {
        $id = intval($this->input->post('daily_id'));
        $count = intval($this->input->post('count'));
        
        if ($id && $count >= 0) {
            $this->history->update_daily_count($id, $count);
            $this->session->set_flashdata('alert', '<div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>Data harian berhasil diperbarui</div>');
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i>Gagal memperbarui data harian</div>');
        }
        
        redirect('dailyreport');
    }

    public function delete($id)
    {
        $id = intval($id);
        
        if ($id) {
            $this->history->delete_daily_entry($id);
            $this->session->set_flashdata('alert', '<div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>Data harian berhasil dihapus</div>');
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i>Gagal menghapus data harian</div>');
        }
        
        redirect('dailyreport');
    }

    public function toggle_paid()
    {
        $id = intval($this->input->post('id'));
        $paid = intval($this->input->post('paid'));
        
        if ($id) {
            $this->history->update_paid_status($id, $paid);
            
            // Return updated totals
            $total_paid = $this->history->get_total_paid(30);
            $daily_history_data = $this->history->get_all_daily_history(30);
            
            $total_count = 0;
            foreach($daily_history_data as $d) {
                $total_count += $d->count;
            }
            
            echo json_encode([
                'success' => true,
                'total_paid_count' => $total_paid['count'],
                'total_paid_income' => number_format($total_paid['income'], 0, ',', '.'),
                'total_unpaid_count' => $total_count - $total_paid['count'],
                'total_unpaid_income' => number_format(($total_count - $total_paid['count']) * 5000, 0, ',', '.')
            ]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
}
