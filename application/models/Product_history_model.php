<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_history_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Log product addition to history
     * @param string $type 'ZTE' or 'HUAWEI'
     * @param int $count Number of products added (default 1)
     */
    public function log_product($type, $count = 1) {
        $year_month = date('Y-m');
        
        // Check if entry exists for this month
        $existing = $this->db->where('product_type', $type)
                             ->where('year_month', $year_month)
                             ->get('product_history')
                             ->row();
        
        if ($existing) {
            // Update count
            $this->db->where('id', $existing->id)
                     ->set('count', 'count + ' . intval($count), FALSE)
                     ->update('product_history');
        } else {
            // Insert new entry
            $this->db->insert('product_history', [
                'product_type' => $type,
                'year_month' => $year_month,
                'count' => $count
            ]);
        }
        
        // Also log to daily history
        $this->log_daily_product($type, $count);
    }

    /**
     * Log product addition to daily history
     * @param string $type 'ZTE' or 'HUAWEI'
     * @param int $count Number of products added (default 1)
     */
    public function log_daily_product($type, $count = 1) {
        $today = date('Y-m-d');
        
        // Check if entry exists for today
        $existing = $this->db->where('product_type', $type)
                             ->where('date', $today)
                             ->get('daily_history')
                             ->row();
        
        if ($existing) {
            // Update count
            $this->db->where('id', $existing->id)
                     ->set('count', 'count + ' . intval($count), FALSE)
                     ->update('daily_history');
        } else {
            // Insert new entry
            $this->db->insert('daily_history', [
                'product_type' => $type,
                'date' => $today,
                'count' => $count
            ]);
        }
    }

    /**
     * Get daily stats for the last N days
     * @param int $days Number of days to fetch
     * @return array
     */
    public function get_daily_stats($days = 30) {
        $result = $this->db->select('date, product_type, SUM(count) as total_count')
                           ->from('daily_history')
                           ->where('date >=', date('Y-m-d', strtotime("-$days days")))
                           ->group_by(['date', 'product_type'])
                           ->order_by('date', 'DESC')
                           ->get()
                           ->result();
        
        // Reorganize data by date
        $daily_data = [];
        foreach ($result as $row) {
            if (!isset($daily_data[$row->date])) {
                $daily_data[$row->date] = [
                    'date' => $row->date,
                    'date_formatted' => date('d M Y', strtotime($row->date)),
                    'day_name' => date('l', strtotime($row->date)),
                    'zte' => 0,
                    'huawei' => 0,
                    'total' => 0
                ];
            }
            
            if ($row->product_type == 'ZTE') {
                $daily_data[$row->date]['zte'] = $row->total_count;
            } else {
                $daily_data[$row->date]['huawei'] = $row->total_count;
            }
            $daily_data[$row->date]['total'] = $daily_data[$row->date]['zte'] + $daily_data[$row->date]['huawei'];
        }
        
        return array_values($daily_data);
    }

    /**
     * Get all daily history records (raw data with IDs for editing)
     * @param int $days Number of days to fetch
     * @return array
     */
    public function get_all_daily_history($days = 30) {
        return $this->db->where('date >=', date('Y-m-d', strtotime("-$days days")))
                        ->order_by('date', 'DESC')
                        ->order_by('product_type', 'ASC')
                        ->get('daily_history')
                        ->result();
    }

    /**
     * Update daily history count by ID
     * @param int $id Daily history ID
     * @param int $count New count value
     * @return bool
     */
    public function update_daily_count($id, $count) {
        return $this->db->where('id', $id)
                        ->update('daily_history', ['count' => intval($count)]);
    }

    /**
     * Add new daily history entry
     * @param string $type 'ZTE' or 'HUAWEI'
     * @param string $date Date in Y-m-d format
     * @param int $count Count value
     * @return bool
     */
    public function add_daily_entry($type, $date, $count) {
        // Check if entry already exists
        $existing = $this->db->where('product_type', $type)
                             ->where('date', $date)
                             ->get('daily_history')
                             ->row();
        
        if ($existing) {
            // Update existing entry
            return $this->db->where('id', $existing->id)
                            ->update('daily_history', ['count' => intval($count)]);
        } else {
            // Insert new entry
            return $this->db->insert('daily_history', [
                'product_type' => $type,
                'date' => $date,
                'count' => intval($count)
            ]);
        }
    }

    /**
     * Delete daily history entry by ID
     * @param int $id Daily history ID
     * @return bool
     */
    public function delete_daily_entry($id) {
        return $this->db->where('id', $id)
                        ->delete('daily_history');
    }

    /**
     * Update paid status for daily history
     * @param int $id Daily history ID
     * @param int $paid 1 for paid, 0 for unpaid
     * @return bool
     */
    public function update_paid_status($id, $paid) {
        return $this->db->where('id', $id)
                        ->update('daily_history', ['paid' => intval($paid)]);
    }

    /**
     * Get total paid amount from daily history
     * @param int $days Number of days to check
     * @return array Contains paid count and total
     */
    public function get_total_paid($days = 30) {
        $result = $this->db->select_sum('count')
                           ->where('paid', 1)
                           ->where('date >=', date('Y-m-d', strtotime("-$days days")))
                           ->get('daily_history')
                           ->row();
        
        $paid_count = $result->count ? $result->count : 0;
        
        return [
            'count' => $paid_count,
            'income' => $paid_count * 5000
        ];
    }

    /**
     * Get monthly stats for the last N months
     * @param int $months Number of months to fetch
     * @return array
     */
    public function get_monthly_stats($months = 6) {
        $result = [];
        
        for ($i = $months - 1; $i >= 0; $i--) {
            $year_month = date('Y-m', strtotime("-$i months"));
            $month_label = date('M Y', strtotime("-$i months"));
            
            // Get ZTE count
            $zte = $this->db->where('product_type', 'ZTE')
                            ->where('year_month', $year_month)
                            ->get('product_history')
                            ->row();
            
            // Get Huawei count
            $huawei = $this->db->where('product_type', 'HUAWEI')
                               ->where('year_month', $year_month)
                               ->get('product_history')
                               ->row();
            
            $result[] = [
                'month' => $month_label,
                'year_month' => $year_month,
                'zte' => $zte ? $zte->count : 0,
                'huawei' => $huawei ? $huawei->count : 0
            ];
        }
        
        return $result;
    }

    /**
     * Get all-time total by type
     * @param string $type 'ZTE' or 'HUAWEI'
     * @return int
     */
    public function get_total_all_time($type) {
        $result = $this->db->select_sum('count')
                           ->where('product_type', $type)
                           ->get('product_history')
                           ->row();
        return $result->count ? $result->count : 0;
    }

    /**
     * Get this month's count by type
     * @param string $type 'ZTE' or 'HUAWEI'
     * @return int
     */
    public function get_this_month($type) {
        $year_month = date('Y-m');
        $result = $this->db->where('product_type', $type)
                           ->where('year_month', $year_month)
                           ->get('product_history')
                           ->row();
        return $result ? $result->count : 0;
    }

    /**
     * Get complete history for reports
     * @return array
     */
    public function get_all_history() {
        return $this->db->order_by('year_month', 'DESC')
                        ->get('product_history')
                        ->result();
    }

    /**
     * Get this month's income (count x Rp.5000)
     * Income resets every 1st of the month
     * @param int $rate Rate per product (default Rp.5000)
     * @return array Contains count and total income
     */
    public function get_monthly_income($rate = 5000) {
        $year_month = date('Y-m');
        
        // Get ZTE count for this month
        $zte = $this->db->where('product_type', 'ZTE')
                        ->where('year_month', $year_month)
                        ->get('product_history')
                        ->row();
        
        // Get Huawei count for this month
        $huawei = $this->db->where('product_type', 'HUAWEI')
                           ->where('year_month', $year_month)
                           ->get('product_history')
                           ->row();
        
        $zte_count = $zte ? $zte->count : 0;
        $huawei_count = $huawei ? $huawei->count : 0;
        $total_count = $zte_count + $huawei_count;
        $total_income = $total_count * $rate;
        
        return [
            'zte_count' => $zte_count,
            'huawei_count' => $huawei_count,
            'total_count' => $total_count,
            'total_income' => $total_income,
            'month_name' => date('F Y')
        ];
    }

    /**
     * Get all-time total income (sum of all products x rate)
     * @param int $rate Rate per product (default Rp.5000)
     * @return array Contains count and total income
     */
    public function get_all_time_income($rate = 5000) {
        $result = $this->db->select_sum('count')
                           ->get('product_history')
                           ->row();
        
        $total_count = $result->count ? $result->count : 0;
        $total_income = $total_count * $rate;
        
        return [
            'total_count' => $total_count,
            'total_income' => $total_income
        ];
    }

    /**
     * Update history count by ID
     * @param int $id History ID
     * @param int $count New count value
     * @return bool
     */
    public function update_history_count($id, $count) {
        return $this->db->where('id', $id)
                        ->update('product_history', ['count' => intval($count)]);
    }

    /**
     * Get history by ID
     * @param int $id History ID
     * @return object
     */
    public function get_history_by_id($id) {
        return $this->db->where('id', $id)
                        ->get('product_history')
                        ->row();
    }
}
