<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require 'vendor/autoload.php';
class Svggraf {
	var $ci;

	function __construct(){
		$this->ci =& get_instance();
	}

	function ver($nombre){
		$dbnombre = $this->ci->db->escape($nombre);
		$grafico  = $this->ci->datasis->dameval('SELECT grafico FROM graficos WHERE nombre='.$dbnombre);
		$links   ='';
		eval($grafico);
		$graph = new Goat1000\SVGGraph\SVGGraph($ancho, $alto, $settings);
		$graph->colours($colores);
		$graph->values($valores);
		if(!empty($links)) $graph->links($links);
		$graph->render($tipo);
		echo $this->fetchJs();
	}

	//******************************************************************
	// Genera grafico svg
	function solosvg($nombre, $_param=[]){
		$dbnombre = $this->ci->db->escape($nombre);
		$grafico  = $this->ci->datasis->dameval('SELECT grafico FROM graficos WHERE nombre='.$dbnombre);
		$links    = '';
		$ancho    = 640;
		$alto     = 480;
		$tipo     = 'BarGraph';
		$settings = [];
		$colores  = '';
		$valores  = [1,2,3];
		eval($grafico);

		$graph = new Goat1000\SVGGraph\SVGGraph($ancho, $alto, $settings);
		$graph->colours($colores);
		$graph->values($valores);
		if(!empty($links)) $graph->links($links);
		return $graph->fetch($tipo);
	}

	//******************************************************************
	// Genera grafico svg
	function fetchJs(){
		return Goat1000\SVGGraph\SVGGraph::fetchJavascript();
	}

	//******************************************************************
	// Genera grafico en formato png para PDF
	function genesvg2png($grafico, $_param=[]){
		$svg      = $this->solosvg($grafico, $_param);
		$imagen   = $this->ci->datasis->svg2png($svg);
		$imagen64 = base64_encode($imagen);
		$imaobj   = imagecreatefromstring($imagen);
		ob_start();
			imagepng($imaobj);
			$image = ob_get_contents();
		ob_end_clean();
		return base64_encode($image);
	}

	//******************************************************************
	// Genera grafico de solosvg
	function genesvg($grafico, $_param=[]){
		$svg = $this->solosvg($grafico, $_param);
		return $svg;
	}

	//******************************************************************
	// Genera grafico de solosvg y codifica 64
	function genesvg64($grafico, $_param=[]){
		$svg = $this->solosvg($grafico, $_param);
		return base64_encode($svg);
	}

	//******************************************************************
	// Genera grafico svg
	function graficosvg(
		$links='',
		$ancho=640,
		$alto=480,
		$tipo='BarGraph',
		$settings = [],	$colores = '',$valores = [1,2,3])
	{

		$graph = new Goat1000\SVGGraph\SVGGraph($ancho, $alto, $settings);
		$graph->colours($colores);
		$graph->values($valores);
		if(!empty($links)) $graph->links($links);
		$rt = ['grafico'=>$graph->fetch($tipo),'graficojs'=>$graph->fetchJavascript()];
		return $rt;
	}

}
