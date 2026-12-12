<?php

class Cbarras extends Controller {

	function __construct(){
		parent::__construct();
		$this->load->library('barcode');
	}

	function crea(
					$code='1234567801', 
					$x=160, 
					$y=30, 
					$width=2, 
					$height=50, 
					$img_width=320, 
					$img_height=60,
					$type = 'code39'
					){
	
		//$fontSize = 10;   // GD1 in px ; GD2 in point
		//$marge    = 10;   // between barcode and hri in pixel
		$angle    = 0;    // rotation in degrees : nb : non horizontable barcode might not be usable because of pixelisation

  
		// -------------------------------------------------- //
		//            ALLOCATE GD RESSOURCE
		// -------------------------------------------------- //
		$im     = imagecreatetruecolor($img_width, $img_height);
		$black  = ImageColorAllocate($im,0x00,0x00,0x00);
		$white  = ImageColorAllocate($im,0xff,0xff,0xff);
		$red    = ImageColorAllocate($im,0xff,0x00,0x00);
		$blue   = ImageColorAllocate($im,0x00,0x00,0xff);
		imagefilledrectangle($im, 0, 0, $img_width, $img_height, $white);

		// -------------------------------------------------- //
		//                      BARCODE
		// -------------------------------------------------- //
		$data = Barcode::gd($im, $black, $x, $y, $angle, $type, array('code'=>$code), $width, $height);
  
		// -------------------------------------------------- //
		//                    GENERATE
		// -------------------------------------------------- //
		//header('Content-type: image/gif');
		echo base64_encode(imagegif($im));
		imagedestroy($im);
    }

	function drawCross($im, $color, $x, $y){
		imageline($im, $x - 10, $y, $x + 10, $y, $color);
		imageline($im, $x, $y- 10, $x, $y + 10, $color);
	}
}
?>
