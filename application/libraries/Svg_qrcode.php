<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'libraries/qrcode/qrconst.php';
require_once APPPATH . 'libraries/qrcode/qrtools.php';
require_once APPPATH . 'libraries/qrcode/qrspec.php';
require_once APPPATH . 'libraries/qrcode/qrinput.php';
require_once APPPATH . 'libraries/qrcode/qrbitstream.php';
require_once APPPATH . 'libraries/qrcode/qrsplit.php';
require_once APPPATH . 'libraries/qrcode/qrrscode.php';
require_once APPPATH . 'libraries/qrcode/qrmask.php';
require_once APPPATH . 'libraries/qrcode/qrencode.php';

/**
 * SVG QR Code Generator
 * Generates vector QR codes that can be imported to CorelDraw
 */
class Svg_qrcode {
    
    /**
     * Generate SVG QR code
     */
    public function generate($text, $size = 100, $margin = 2) {
        // Generate QR code matrix
        $qr = QRcode::text($text, false, QR_ECLEVEL_L, 1, 0);
        
        if ($qr === null) {
            return $this->generate_simple($text, $size);
        }
        
        $matrix = $qr;
        $matrix_size = count($matrix);
        $cell_size = $size / ($matrix_size + $margin * 2);
        
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size . '" viewBox="0 0 ' . $size . ' ' . $size . '">';
        $svg .= '<rect width="100%" height="100%" fill="white"/>';
        
        for ($y = 0; $y < $matrix_size; $y++) {
            for ($x = 0; $x < $matrix_size; $x++) {
                if (isset($matrix[$y][$x]) && $matrix[$y][$x]) {
                    $px = ($x + $margin) * $cell_size;
                    $py = ($y + $margin) * $cell_size;
                    $svg .= '<rect x="' . $px . '" y="' . $py . '" width="' . $cell_size . '" height="' . $cell_size . '" fill="black"/>';
                }
            }
        }
        
        $svg .= '</svg>';
        return $svg;
    }
    
    /**
     * Simple QR placeholder if main generator fails
     */
    private function generate_simple($text, $size) {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size . '" viewBox="0 0 ' . $size . ' ' . $size . '">';
        $svg .= '<rect width="100%" height="100%" fill="white" stroke="black" stroke-width="1"/>';
        $svg .= '<text x="50%" y="50%" text-anchor="middle" font-size="8" fill="black">QR</text>';
        $svg .= '</svg>';
        return $svg;
    }
    
    /**
     * Get inline SVG for HTML embedding (uses existing PNG if available)
     */
    public function get_inline_from_file($filepath, $size = 50) {
        if (file_exists($filepath)) {
            // Return embedded image as base64 for compatibility
            $data = base64_encode(file_get_contents($filepath));
            return '<img src="data:image/png;base64,' . $data . '" width="' . $size . '" height="' . $size . '" />';
        }
        return '';
    }
}
