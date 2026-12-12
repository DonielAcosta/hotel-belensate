<?php 
require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

class cidompdf {
	var $paper;
	var $orien;

	function __construct(){
		$this->paper = 'letter';
		$this->orien = 'portrait'; //landscape
	}

	function html2pdf($html,$nombre='formato.pdf',$attach=false){
		$dompdf = new Dompdf();
		if(preg_match('/<!\-\-\@size_paper (?P<x>[0-9\.]+)x(?P<y>[0-9\.]+)\-\->/', $html, $matches)){
			$x = $matches['x']*72/25.4;
			$y = $matches['y']*72/25.4;
			$dompdf->set_paper(array(0,0,$x,$y), $this->orien);
		}elseif(preg_match('/<!\-\-\@paper (?P<paper>letter|legal|A4|folio) @orien (?P<orien>portrait|landscape) *\-\->/', $html, $matches)){
			$paper = $matches['paper'];
			$orien = $matches['orien'];
			$dompdf->set_paper($paper, $orien);
		}else{
			$dompdf->set_paper($this->paper, $this->orien);
		}

		$dompdf->getOptions()->setChroot($_SERVER['DOCUMENT_ROOT']);
		$dompdf->load_html($html);
		$dompdf->render();
		$dompdf->stream($nombre, array('Attachment' => $attach));
	}

	function html2pdfile($html,$nombre='formato.pdf',$attach=false){
		$dompdf = new Dompdf();
		if(preg_match('/<!\-\-\@size_paper (?P<x>[0-9\.]+)x(?P<y>[0-9\.]+)\-\->/', $html, $matches)){
			$x = $matches['x']*72/25.4;
			$y = $matches['y']*72/25.4;
			$dompdf->set_paper(array(0,0,$x,$y), $this->orien);
		}else{
			$dompdf->set_paper($this->paper, $this->orien);
		}

		$dompdf->getOptions()->setChroot(base_url());
		$dompdf->load_html($html);
		$dompdf->render();
		$salida = $dompdf->output();
		file_put_contents('downloads/'.$nombre,$salida);
		return $nombre;
	}
}
