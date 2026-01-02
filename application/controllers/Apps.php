<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Apps extends CI_Controller {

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
		$data["result"] = $this->db->query("SELECT * FROM data_zte")->result();
		$data["monthly_income"] = $this->history->get_monthly_income(5000);
		$data["total_income"] = $this->history->get_all_time_income(5000);
		$data["history_data"] = $this->history->get_all_history();
		$this->load->view('layout/header', $data);
		$this->load->view('layout/sidebar');
		$this->load->view('layout/topbar');
		$this->load->view('apps', $data);
		$this->load->view('layout/footer');
	}

	public function tambah()
	{
		$product = htmlspecialchars(addslashes($_POST["product"]));
		$model = htmlspecialchars(addslashes($_POST["model"]));
		$en = htmlspecialchars(addslashes($_POST["en"]));
		$sn = htmlspecialchars(addslashes($_POST["sn"]));
		$mac = htmlspecialchars(addslashes($_POST["mac"]));

		$this->db->query("INSERT INTO data_zte VALUES (
			null,
			'$product',
			'$model',
			'$en',
			'$sn',
			'$mac'
		)");

		$temp_dir_qr = FCPATH . 'assets/img/qr/';
		$file_qr_sn = $temp_dir_qr . $sn.".png";
		$file_qr_mac = $temp_dir_qr . $mac.".png";
		QRcode::png($sn, $file_qr_sn, QR_ECLEVEL_L, 10, 0);
		QRcode::png($mac, $file_qr_mac, QR_ECLEVEL_L, 10, 0);

		// Log to monthly history
		$this->history->log_product('ZTE', 1);

		$this->session->set_flashdata('alert', '<div class="alert alert-success">Data berhasil ditambahkan</div>');
		redirect('/');
	}

	public function formatter()
{
    $data["title"] = "Formatter ZTE";
    $this->load->view('layout/header', $data);
    $this->load->view('layout/sidebar');
    $this->load->view('layout/topbar');
    $this->load->view('apps_formatter', $data);
    $this->load->view('layout/footer');
}

public function formatter_proses()
{
    $raw = trim(preg_replace("/[\r]+/", "", $this->input->post('raw_data')));

    if (empty($raw)) {
        $this->session->set_flashdata('alert', '<div class="alert alert-warning">⚠️ Tidak ada data untuk diproses.</div>');
        redirect('apps');
        return;
    }

    // Pisahkan blok berdasarkan baris kosong
    $blocks = preg_split("/\n\s*\n/", $raw, -1, PREG_SPLIT_NO_EMPTY);

    $successCount = 0;
    $failedBlocks = [];

    foreach ($blocks as $index => $block) {
        $en = $sn = $macFormatted = '';
        $missingFields = [];

        // Tangkap EN
        if (preg_match('/EN[:]?([^\s]+)/i', $block, $m)) {
            $en = strtoupper(trim($m[1]));
        } else {
            $missingFields[] = 'EN';
        }

        // Tangkap SN (dukung "SN:" dan "GPON SN" dengan atau tanpa titik dua)
        if (preg_match('/GPON\s*SN[:]?([^\s]+)/i', $block, $m) || preg_match('/SN[:]?([^\s]+)/i', $block, $m)) {
            $sn = strtoupper(trim($m[1]));
        } else {
            $missingFields[] = 'SN';
        }

        // Tangkap MAC
        if (preg_match('/MAC[:]?([^\s]+)/i', $block, $m)) {
            $macRaw = strtoupper(trim($m[1]));
            $macFormatted = implode('-', str_split($macRaw, 2));
        } else {
            $missingFields[] = 'MAC';
        }

        // Jika data lengkap → simpan & buat QR
        if ($en && $sn && $macFormatted) {
            $this->db->insert('data_zte', [
                'product' => 'GPON OLT',
                'model'   => 'ZTE F670L',
                'en'      => $en,
                'sn'      => $sn,
                'mac'     => $macFormatted
            ]);

            // Buat QR Code
            $temp_dir_qr = FCPATH . 'assets/img/qr/';
            if (!is_dir($temp_dir_qr)) mkdir($temp_dir_qr, 0777, true);

            QRcode::png($sn,  $temp_dir_qr . $sn  . ".png", QR_ECLEVEL_L, 10, 0);
            QRcode::png($macFormatted, $temp_dir_qr . $macFormatted . ".png", QR_ECLEVEL_L, 10, 0);

            $successCount++;
        } else {
            // Simpan blok gagal dengan detail
            $failedBlocks[] = [
                'index' => $index + 1,
                'content' => htmlspecialchars($block),
                'missing' => $missingFields,
                'found' => [
                    'EN' => $en ?: '-',
                    'SN' => $sn ?: '-',
                    'MAC' => $macFormatted ?: '-'
                ]
            ];
        }
    }

    // Log to monthly history (batch)
    if ($successCount > 0) {
        $this->history->log_product('ZTE', $successCount);
    }

    // Buat notifikasi hasil
    $total = count($blocks);
    $failedCount = count($failedBlocks);

    if ($successCount > 0) {
        $message = "<div class='alert alert-success' style='border-radius: 12px;'>
            <strong>✅ Berhasil!</strong> {$successCount} dari {$total} data berhasil disimpan.
        </div>";
    } else {
        $message = "";
    }

    if ($failedCount > 0) {
        $message .= "<div class='alert alert-danger' style='border-radius: 12px;'>
            <strong>❌ {$failedCount} data gagal diproses</strong>
            <p style='margin: 10px 0 0 0; font-size: 0.9em;'>Data tidak lengkap - pastikan setiap blok memiliki EN, SN, dan MAC.</p>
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
                    <span><strong>EN:</strong> {$fail['found']['EN']}</span>
                    <span><strong>SN:</strong> {$fail['found']['SN']}</span>
                    <span><strong>MAC:</strong> {$fail['found']['MAC']}</span>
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
    redirect('apps');
}



	public function ubah($id)
	{
		$product = htmlspecialchars(addslashes($_POST["product"]));
		$model = htmlspecialchars(addslashes($_POST["model"]));
		$en = htmlspecialchars(addslashes($_POST["en"]));
		$sn = htmlspecialchars(addslashes($_POST["sn"]));
		$mac = htmlspecialchars(addslashes($_POST["mac"]));

		$this->db->query("UPDATE data_zte SET
			product = '$product',
			model = '$model',
			en = '$en',
			sn = '$sn',
			mac = '$mac'
			WHERE id = $id
			");

		$this->session->set_flashdata('alert', '<div class="alert alert-success">Data berhasil diperbarui</div>');
		redirect('/');
	}

public function clear_all()
{
    $this->db->empty_table('data_zte'); // hapus semua data
    $this->session->set_flashdata('success',
        '<div class="alert alert-success">Semua data ZTE berhasil dihapus!</div>'
    );
    redirect('apps'); // <-- kembali ke halaman Apps
}




	public function hapus($id)
	{
		$this->db->query("DELETE FROM data_zte WHERE id = $id");
		$this->session->set_flashdata('alert', '<div class="alert alert-success">Data berhasil dihapus</div>');
		redirect('/');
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
		
		redirect('/');
	}

	public function laporan()
	{
		$result = $this->db->query("SELECT * FROM data_zte")->result();
		date_default_timezone_set('Asia/Jakarta');
		
		// Load SVG barcode library
		$this->load->library('svg_barcode');
		
		// Generate SVG barcodes untuk setiap item
		$data_with_svg = [];
		foreach ($result as $row) {
			$item = (array) $row;
			$item['barcode_en'] = $this->svg_barcode->get_barcode_inline($row->en, 120, 20);
			$item['barcode_sn'] = $this->svg_barcode->get_barcode_inline($row->sn, 120, 20);
			$item['barcode_mac'] = $this->svg_barcode->get_barcode_inline($row->mac, 120, 20);
			$data_with_svg[] = (object) $item;
		}
		
		// Ambil nama file dari parameter, default jika kosong
		$filename = $this->input->get('filename') ? $this->input->get('filename') : 'Laporan_ZTE_' . date('d-m-Y');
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
			'compression' => false, // KUNCI UTAMA: Matikan kompresi
			'pdf_version' => '1.4'
		]);

		// Process in chunks to avoid pcre.backtrack_limit error
		$chunk_size = 50; // Process 50 records at a time
		$chunks = array_chunk($data_with_svg, $chunk_size);
		$is_first_chunk = true;
		
		foreach ($chunks as $chunk) {
			$data["result"] = $chunk;
			$data["is_first_chunk"] = $is_first_chunk;
			$data["is_continuation"] = !$is_first_chunk;
			$html = $this->load->view('laporan', $data, true);
			$mpdf->WriteHTML($html);
			$is_first_chunk = false;
		}
		
		$mpdf->Output($filename . '.pdf', 'D');
	}

	public function laporan_preview()
	{
		$result = $this->db->query("SELECT * FROM data_zte")->result();
		date_default_timezone_set('Asia/Jakarta');
		
		// Load SVG barcode library
		$this->load->library('svg_barcode');
		
		// Generate SVG barcodes untuk setiap item
		$data_with_svg = [];
		foreach ($result as $row) {
			$item = (array) $row;
			$item['barcode_en'] = $this->svg_barcode->get_barcode_inline($row->en, 120, 20);
			$item['barcode_sn'] = $this->svg_barcode->get_barcode_inline($row->sn, 120, 20);
			$item['barcode_mac'] = $this->svg_barcode->get_barcode_inline($row->mac, 120, 20);
			$data_with_svg[] = (object) $item;
		}
		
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

		// Process in chunks to avoid pcre.backtrack_limit error
		$chunk_size = 50; // Process 50 records at a time
		$chunks = array_chunk($data_with_svg, $chunk_size);
		$is_first_chunk = true;
		
		foreach ($chunks as $chunk) {
			$data["result"] = $chunk;
			$data["is_first_chunk"] = $is_first_chunk;
			$data["is_continuation"] = !$is_first_chunk;
			$html = $this->load->view('laporan', $data, true);
			$mpdf->WriteHTML($html);
			$is_first_chunk = false;
		}
		
		$mpdf->Output('Preview_Laporan_ZTE.pdf', 'I'); // 'I' = Inline (tampilkan di browser)
	}

	public function profil()
	{
		$session_data = $this->session->userdata('logged_in');
		$id_user = $session_data["id_user"];

		$username = htmlspecialchars(addslashes($_POST["username"]));
		$nama_user = htmlspecialchars(addslashes($_POST["nama_user"]));

		$query = $this->db->query("UPDATE user SET 
			username = '$username',
			nama_user = '$nama_user'
			WHERE id_user = $id_user
			");
		echo "<script>
		alert('Profil berhasil diperbarui, anda akan logout terlebih dahulu !');
		document.location='../login/logout';
		</script>";
	}

	public function password()
	{
		$session_data = $this->session->userdata('logged_in');
		$id_user = $session_data["id_user"];

		$password_sebelum = htmlspecialchars(addslashes($_POST["password_sebelum"]));
		$password_baru = htmlspecialchars(addslashes($_POST["password_baru"]));
		$konfirmasi_password = htmlspecialchars(addslashes($_POST["konfirmasi_password"]));

		$query = $this->db->query("SELECT * FROM user WHERE id_user = $id_user");
		$data = $query->row();

		if ($data->password != $password_sebelum) {
			$this->session->set_flashdata('failed', '<div class="alert alert-danger" style="border-radius: 0px; border: 0px solid #333;"><i class="fa fa-remove"></i> Password Sebelum Tidak Sesuai !</div>');
			redirect('/apps');
		} elseif ($password_baru != $konfirmasi_password) {
			$this->session->set_flashdata('failed', '<div class="alert alert-danger" style="border-radius: 0px; border: 0px solid #333;"><i class="fa fa-remove"></i> Konfirmasi Password Tidak Sesuai !</div>');
			redirect('/apps');
		} else {
			$query = $this->db->query("UPDATE user SET 
				password = 'sha1($password_baru)'
				WHERE id_user = $id_user
				");
			echo "<script>
			alert('Password berhasil diperbarui, anda akan logout terlebih dahulu !');
			document.location='../login/logout';
			</script>";
		}
	}
}
