<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    function __construct() {
        parent::__construct();
        if (!($this->session->userdata('logged_in'))) {
            redirect(site_url("/login"));
        }
        $this->load->model('Product_history_model', 'history');
    }

    public function index()
    {
        // Get active product counts
        $zte_active = $this->db->count_all('data_zte');
        $huawei_active = $this->db->count_all('huawei');
        
        // Get monthly stats (last 6 months)
        $monthly_stats = $this->history->get_monthly_stats(6);
        
        // Get all-time totals from history
        $zte_all_time = $this->history->get_total_all_time('ZTE');
        $huawei_all_time = $this->history->get_total_all_time('HUAWEI');
        
        // Get this month totals
        $zte_this_month = $this->history->get_this_month('ZTE');
        $huawei_this_month = $this->history->get_this_month('HUAWEI');
        
        // Get income data
        $monthly_income = $this->history->get_monthly_income(5000);
        $total_income = $this->history->get_all_time_income(5000);
        $history_data = $this->history->get_all_history();
        
        // Get daily stats (last 30 days)
        $daily_stats = $this->history->get_daily_stats(30);
        $daily_history_data = $this->history->get_all_daily_history(30);
        $total_paid = $this->history->get_total_paid(30);
        
        $data = [
            'title' => 'Dashboard',
            'zte_active' => $zte_active,
            'huawei_active' => $huawei_active,
            'this_month_total' => $zte_this_month + $huawei_this_month,
            'all_time_total' => $zte_all_time + $huawei_all_time,
            'monthly_stats' => $monthly_stats,
            'monthly_income' => $monthly_income,
            'total_income' => $total_income,
            'history_data' => $history_data,
            'daily_stats' => $daily_stats,
            'daily_history_data' => $daily_history_data,
            'total_paid' => $total_paid
        ];
        
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('dashboard', $data);
        $this->load->view('layout/footer');
    }

    public function update_history()
    {
        $id = intval($this->input->post('history_id'));
        $count = intval($this->input->post('count'));
        
        if ($id && $count >= 0) {
            $this->history->update_history_count($id, $count);
            $this->session->set_flashdata('alert', '<div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>Data history berhasil diperbarui</div>');
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i>Gagal memperbarui data history</div>');
        }
        
        redirect('dashboard');
    }

    public function add_daily_history()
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
        
        redirect('dashboard');
    }

    public function update_daily_history()
    {
        $id = intval($this->input->post('daily_id'));
        $count = intval($this->input->post('count'));
        
        if ($id && $count >= 0) {
            $this->history->update_daily_count($id, $count);
            $this->session->set_flashdata('alert', '<div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>Data harian berhasil diperbarui</div>');
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i>Gagal memperbarui data harian</div>');
        }
        
        redirect('dashboard');
    }

    public function delete_daily_history($id)
    {
        $id = intval($id);
        
        if ($id) {
            $this->history->delete_daily_entry($id);
            $this->session->set_flashdata('alert', '<div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>Data harian berhasil dihapus</div>');
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i>Gagal menghapus data harian</div>');
        }
        
        redirect('dashboard');
    }

    public function toggle_paid()
    {
        $id = intval($this->input->post('id'));
        $paid = intval($this->input->post('paid'));
        
        if ($id) {
            $this->history->update_paid_status($id, $paid);
            
            // Return updated totals
            $total_paid = $this->history->get_total_paid(30);
            echo json_encode([
                'success' => true,
                'total_paid_count' => $total_paid['count'],
                'total_paid_income' => number_format($total_paid['income'], 0, ',', '.')
            ]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
}
