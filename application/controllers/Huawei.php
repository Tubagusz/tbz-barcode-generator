<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Huawei extends CI_Controller {

	function __construct() {
		parent::__construct();
		if (!($this->session->userdata('logged_in'))) {
			redirect(site_url("/login"));
		}
		$this->load->library('ciqrcode');
		$this->load->model('Product_history_model', 'history');
	}

	public function index()
	{
		$data["title"] = "Dashboard";
		$data["result"] = $this->db->query("SELECT * FROM huawei")->result();   
		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar');
		$this->load->view('layout/topbar');
		$this->load->view('huawei/huawei', $data);
		$this->load->view('layout/footer');
	}

public function tambah()
{
    $sn  = htmlspecialchars(addslashes($_POST["sn"]));
    $mac = htmlspecialchars(addslashes($_POST["mac"]));
    $pon = htmlspecialchars(addslashes($_POST["pon"]));

    // Cari PN terakhir
    $last = $this->db->query("SELECT pn FROM huawei ORDER BY id DESC LIMIT 1")->row();
    if ($last) {
        // Ambil angka dari PN terakhir
        $last_number = intval(preg_replace('/[^0-9]/', '', $last->pn));
        $pn = $last_number + 1;
    } else {
        $pn = 44471; // nilai awal
    }

    // Simpan ke database
    $this->db->query("INSERT INTO huawei VALUES (
        null,
        '$pn',
        '$sn',
        '$mac',
        '$pon'
    )");

    // Generate QR Code
    $temp_dir_qr = FCPATH . 'assets/img/qr/';
    $file_qr_sn  = $temp_dir_qr . $sn.".png";
    $file_qr_mac = $temp_dir_qr . $mac.".png";
    QRcode::png($sn, $file_qr_sn, QR_ECLEVEL_L, 10, 0);
    QRcode::png($mac, $file_qr_mac, QR_ECLEVEL_L, 10, 0);

    // Log to monthly history
    $this->history->log_product('HUAWEI', 1);

    $this->session->set_flashdata('alert', '<div class="alert alert-success">Data berhasil ditambahkan</div>');
    redirect('/huawei');
}


	public function ubah($id)
	{
		$pn = htmlspecialchars(addslashes($_POST["pn"]));
		$sn = htmlspecialchars(addslashes($_POST["sn"]));
		$mac = htmlspecialchars(addslashes($_POST["mac"]));
		$pon = htmlspecialchars(addslashes($_POST["pon"]));

		$this->db->query("UPDATE huawei SET
			pn = '$pn',
			sn = '$sn',
			mac = '$mac',
			pon = '$pon'
			WHERE id = $id
		");

		$this->session->set_flashdata('alert', '<div class="alert alert-success">Data berhasil diperbarui</div>');
		redirect('/huawei');
	}

public function formatter()
{
    $data["title"] = "Formatter Huawei";
    $this->load->view('layout/header', $data);
    $this->load->view('layout/sidebar');
    $this->load->view('layout/topbar');
    $this->load->view('apps_formatterhuawei'); // pastikan nama file view sama
    $this->load->view('layout/footer');
}



public function formatter_tambah()
{
    $raw = $this->input->post('raw_data', true);
    $raw = trim($raw);
    if ($raw === '') {
        $this->session->set_flashdata('alert', '<div class="alert alert-warning">⚠️ Tidak ada data untuk diproses.</div>');
        redirect('huawei');
        return;
    }

    // Pisah blok berdasarkan baris kosong (toleran CR/LF)
    $blocks = preg_split("/\r\n\s*\r\n|\n\s*\n|\r\s*\r/", $raw);

    // Ambil PN terakhir sekali, lalu increment per insert
    $last = $this->db->query("SELECT pn FROM huawei ORDER BY id DESC LIMIT 1")->row();
    $next_pn = $last ? intval(preg_replace('/[^0-9]/', '', $last->pn)) + 1 : 44471;

    $qr_dir = FCPATH . 'assets/img/qr/';
    if (!is_dir($qr_dir)) mkdir($qr_dir, 0777, true);

    $inserted = 0;
    $failedBlocks = [];
    $blockIndex = 0;

    foreach ($blocks as $block) {
        $block = trim($block);
        if ($block === '') continue;
        
        $blockIndex++;
        $sn = $mac = $pon = '';
        $missingFields = [];

        // pecah baris per blok
        $lines = preg_split("/\r\n|\n|\r/", $block);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') continue;

            // hilangkan prefix seperti "(S)" atau "(23S)" di awal
            $line_clean = preg_replace('/^\([^)]*\)\s*/', '', $line);

            // ambil SN (support "GPON SN:" atau "SN:")
            if (preg_match('/(?:GPON\s*)?SN\s*:\s*(\S+)/i', $line_clean, $m)) {
                $sn = trim($m[1]);
                continue;
            }

            // ambil MAC
            if (preg_match('/MAC\s*:\s*([A-Fa-f0-9:\.\-]+)/i', $line_clean, $m)) {
                $mac_raw = preg_replace('/[^A-Fa-f0-9]/', '', $m[1]);
                if ($mac_raw !== '') {
                    $mac = strtoupper(implode('-', str_split($mac_raw, 2)));
                }
                continue;
            }

            // ambil PON (support "PON NO:" dan "PON:")
            if (preg_match('/PON(?:\s*NO)?\s*:\s*(\S+)/i', $line_clean, $m)) {
                $pon = trim($m[1]);
                continue;
            }
        }

        // Check missing fields
        if ($sn === '') $missingFields[] = 'SN';
        if ($mac === '') $missingFields[] = 'MAC';

        // jika minimal SN + MAC ada, simpan
        if ($sn !== '' && $mac !== '') {
            // insert ke tabel huawei
            $this->db->insert('huawei', [
                'pn'  => $next_pn,
                'sn'  => $sn,
                'mac' => $mac,
                'pon' => $pon
            ]);

            // generate QR (pastikan folder writable)
            QRcode::png($sn,  $qr_dir . $sn . ".png",  QR_ECLEVEL_L, 10, 0);
            QRcode::png($mac, $qr_dir . $mac . ".png", QR_ECLEVEL_L, 10, 0);

            $next_pn++;
            $inserted++;
        } else {
            // Simpan data yang gagal
            $failedBlocks[] = [
                'index' => $blockIndex,
                'content' => htmlspecialchars($block),
                'missing' => $missingFields,
                'found' => [
                    'SN' => $sn ?: '-',
                    'MAC' => $mac ?: '-',
                    'PON' => $pon ?: '-'
                ]
            ];
        }
    }

    // Build notification message
    $total = $blockIndex;
    $failedCount = count($failedBlocks);

    if ($inserted > 0) {
        // Log to monthly history (batch)
        $this->history->log_product('HUAWEI', $inserted);
        $message = "<div class='alert alert-success' style='border-radius: 12px;'>
            <strong>✅ Berhasil!</strong> {$inserted} dari {$total} data berhasil disimpan.
        </div>";
    } else {
        $message = "";
    }

    if ($failedCount > 0) {
        $message .= "<div class='alert alert-danger' style='border-radius: 12px;'>
            <strong>❌ {$failedCount} data gagal diproses</strong>
            <p style='margin: 10px 0 0 0; font-size: 0.9em;'>Data tidak lengkap - pastikan setiap blok memiliki minimal SN dan MAC.</p>
        </div>";
        
        $message .= "<div class='card mb-3' style='border: 1px solid rgba(239, 68, 68, 0.3);'>
            <div class='card-header' style='background: rgba(239, 68, 68, 0.1); color: #ef4444;'>
                <strong>📋 Detail Data Gagal</strong>
            </div>
            <div class='card-body' style='max-height: 400px; overflow-y: auto;'>";
        
        foreach ($failedBlocks as $fail) {
            $missingBadges = '';
            foreach ($fail['missing'] as $field) {
                $missingBadges .= "<span style='background: #ef4444; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75em; margin-right: 4px;'>{$field} tidak ditemukan</span>";
            }
            
            $message .= "<div style='background: rgba(239, 68, 68, 0.05); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 8px; padding: 12px; margin-bottom: 10px;'>
                <div style='margin-bottom: 8px;'>
                    <strong style='color: #ef4444;'>Blok #{$fail['index']}</strong>
                    <span style='margin-left: 10px;'>{$missingBadges}</span>
                </div>
                <div style='display: flex; gap: 15px; margin-bottom: 8px; font-size: 0.85em;'>
                    <span><strong>SN:</strong> {$fail['found']['SN']}</span>
                    <span><strong>MAC:</strong> {$fail['found']['MAC']}</span>
                    <span><strong>PON:</strong> {$fail['found']['PON']}</span>
                </div>
                <details style='margin-top: 8px;'>
                    <summary style='cursor: pointer; color: #666; font-size: 0.85em;'>Lihat data mentah</summary>
                    <pre style='background: #1a1a24; color: #a1a1aa; padding: 10px; border-radius: 6px; margin-top: 8px; font-size: 0.8em; white-space: pre-wrap;'>{$fail['content']}</pre>
                </details>
            </div>";
        }
        
        $message .= "</div></div>";
    }

    $this->session->set_flashdata('alert', $message);
    redirect('huawei');
}

public function clear_all()
{
    $this->db->empty_table('huawei'); // nama tabel Huawei
    $this->session->set_flashdata('success', '<div class="alert alert-success">Semua data Huawei berhasil dihapus!</div>');
    redirect('huawei');
}



	public function hapus($id)
	{
		$this->db->query("DELETE FROM huawei WHERE id = $id");
		$this->session->set_flashdata('alert', '<div class="alert alert-success">Data berhasil dihapus</div>');
		redirect('/huawei');
	}

	public function laporan()
	{
		$result = $this->db->query("SELECT * FROM huawei")->result();
		$data["result"] = $result;
		date_default_timezone_set('Asia/Jakarta');
		
		// Ambil nama file dari parameter, default jika kosong
		$filename = $this->input->get('filename') ? $this->input->get('filename') : 'Laporan_Huawei_' . date('d-m-Y');
		$filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $filename);
		
		// mPDF dengan ukuran 32cm x 48cm (320mm x 480mm) Portrait
		$mpdf = new \Mpdf\Mpdf([
			'format' => [320, 480],
			'orientation' => 'P',
			'margin_left' => 5,
			'margin_right' => 5,
			'margin_top' => 5,
			'margin_bottom' => 5,
			'default_font' => 'arial',
			'mode' => 'utf-8', 
			'compression' => false,
			'pdf_version' => '1.4'
		]);

		$html = $this->load->view('huawei/laporan', $data, true);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filename . '.pdf', 'D');
	}

	public function laporan_preview()
	{
		$result = $this->db->query("SELECT * FROM huawei")->result();
		$data["result"] = $result;
		date_default_timezone_set('Asia/Jakarta');
		
		// mPDF dengan ukuran 32cm x 48cm (320mm x 480mm) Portrait
		$mpdf = new \Mpdf\Mpdf([
			'format' => [320, 480],
			'orientation' => 'P',
			'margin_left' => 5,
			'margin_right' => 5,
			'margin_top' => 5,
			'margin_bottom' => 5,
			'default_font' => 'arial',
			'mode' => 'utf-8', 
			'compression' => false,
			'pdf_version' => '1.4'
		]);

		$html = $this->load->view('huawei/laporan', $data, true);
		$mpdf->WriteHTML($html);
		$mpdf->Output('Preview_Laporan_Huawei.pdf', 'I'); // 'I' = Inline (tampilkan di browser)
	}

	
}

