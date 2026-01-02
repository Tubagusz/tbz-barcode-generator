<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class Pdf_generator {
    
    private $dompdf;
    
    public function __construct() {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'Arial');
        
        $this->dompdf = new Dompdf($options);
        
        // Set custom paper size: 32cm x 48cm = 320mm x 480mm
        // Convert mm to points: 1mm = 2.83465 points
        $width = 320 * 2.83465;  // 906.3 points
        $height = 480 * 2.83465; // 1360.6 points
        $this->dompdf->setPaper([0, 0, $width, $height], 'portrait');
    }
    
    public function generate($html, $filename = 'laporan.pdf', $stream = true) {
        $this->dompdf->loadHtml($html);
        $this->dompdf->render();
        
        if ($stream) {
            $this->dompdf->stream($filename, ['Attachment' => false]);
        } else {
            return $this->dompdf->output();
        }
    }
    
    public function set_paper($width_cm, $height_cm, $orientation = 'portrait') {
        $width = $width_cm * 10 * 2.83465;  // cm to mm to points
        $height = $height_cm * 10 * 2.83465;
        $this->dompdf->setPaper([0, 0, $width, $height], $orientation);
    }
}
