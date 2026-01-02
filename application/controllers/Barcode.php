<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barcode extends CI_Controller {

    public function index()
    {
        // Isi QR Code
        $isi1 = 'https://www.malasngoding.com';
        $isi2 = 'https://www.indahs.com';

        // Tentukan folder sementara untuk menyimpan QR
        $tempdir = FCPATH . 'assets/img/qr/'; // Pastikan folder ini ada dan writable

        // Cek apakah folder temp ada, jika belum buat
        if (!file_exists($tempdir)) {
            mkdir($tempdir, 0777, true); // Membuat folder dengan permission 0777
        }

        // Tentukan nama file QR
        $file1 = $tempdir . "qrcode1.png";
        $file2 = $tempdir . "qrcode2.png";

        // Buat QR Code ke dalam file
        $this->load->library('ciqrcode');
        QRcode::png($isi1, $file1, QR_ECLEVEL_L, 10, 0);
        QRcode::png($isi2, $file2, QR_ECLEVEL_L, 10, 0);

        // Tampilkan QR Code di halaman
        $data['qr1'] = base_url('assets/img/qr/qrcode1.png');
        $data['qr2'] = base_url('assets/img/qr/qrcode2.png');

        $this->load->view('qr_view', $data);
    }
}
