<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;
function pdf_create($html, $filename, $stream=TRUE)
{
    //require_once("dompdf/dompdf_config.inc.php");
    //spl_autoload_register('DOMPDF_autoload');

    $dompdf = new Dompdf();
    $dompdf->load_html($html);;
    $dompdf->render();

    if ($stream) {
        $dompdf->stream($filename.".pdf");
    } else {
        write_file("./invoices_temp/invoice_$filename.pdf", $dompdf->output());
    }
}
