<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * SVG Graph Components
 *
 * @author   Andres Hocevar
 * @version  0.1
 * @filesource
**/
require_once('SVGGraph/SVGGraph.php');
class Graphsvg {
/*
	function Graphsvg(){

	}
*/
	function instance($w,$h,$st = null){
		$graph = new SVGGraph($w,$h,$st);
		return $graph;
	}

	function svg2png($svg){
		$im = new Imagick();
		if(strpos($svg,'<?xml')===false){
			$svg = '<?xml version="1.0"?>'.$svg;
		}
		$im->readImageBlob($svg);
		$im->setImageFormat('png');
		return $im->getimageblob();
	}

}