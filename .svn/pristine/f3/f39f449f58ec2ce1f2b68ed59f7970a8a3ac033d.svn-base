<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once 'vendor/autoload.php';

class Formatos extends Controller{
	var $_direccion;
	var $_rootdir;

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('barcode');
		$this->load->library('jsmin');
		$this->load->library('svggraf');
		$this->load->library('cidompdf');
		$this->load->plugin('numletra');
		$this->load->helper('string');
	}

	//******************************************************************
	// Ver formato en PDF
	function ver(){
		$parametros= func_get_args();
		$this->_rootdir   = $_SERVER['DOCUMENT_ROOT'].'/'.trim_slashes($this->config->item('base_url'));
		$this->_direccion = '';
		if (count($parametros)>0){
			$_arch_nombre = implode('-',$parametros).'.pdf';
			$_fnombre     = array_shift($parametros);
			$_dbfnombre   = $this->db->escape($_fnombre);
			$query = $this->db->query('SELECT proteo FROM formatos WHERE nombre='.$_dbfnombre);
			if ($query->num_rows() > 0){
				$row   = $query->row();
				$forma = $row->proteo;
				if(empty($forma)){
					$forma = $this->_crearep($_fnombre);
				}
				ob_start();
					echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
					$_html = ob_get_contents();
				@ob_end_clean();
				if(strlen($_html)>0){
					$_html = str_replace('src="/',  'src="', $_html);
					$_html = str_replace('href="/', 'href="',$_html);
					$_html = str_replace("src='/",  "src='", $_html);
					$_html = str_replace("href='/", "href='",$_html);
					$this->cidompdf->html2pdf($_html,$_arch_nombre);
				}else
					echo 'Formato no definido';
			}else{
				$forma = $this->_crearep($_fnombre);
				ob_start();
					echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
					$_html=ob_get_contents();
				@ob_end_clean();
				if(strlen($_html)>0){
					$_html = str_replace('src="/',  'src="', $_html);
					$_html = str_replace('href="/', 'href="',$_html);
					$_html = str_replace("src='/",  "src='", $_html);
					$_html = str_replace("href='/", "href='",$_html);
					$this->cidompdf->html2pdf($_html,$_arch_nombre);
				}else
					echo 'Formato no existe';
			}
		}else{
			echo 'Faltan parametros';
		}
	}

	function genesvg($grafico, $_param=[]){
		return $this->svggraf->genesvg($grafico, $_param);
	}

	function genesvg64($grafico, $_param=[]){
		return $this->svggraf->genesvg64($grafico, $_param);
	}

	function genesvg2png($grafico, $_param=[]){
		return $this->svggraf->genesvg2png($grafico, $_param);
	}

	function prueba(){
		$im64 = $this->genesvg2png('PRUEBA');
		echo '<img src=\'data:images/png;base64,'.$im64.'\' style="height: auto; width: 500px; max-width: none; min-height: none; min-width: none;" />';
	}

	//******************************************************************
	//
	function descargar(){
		$parametros= func_get_args();
		$this->_direccion='http://localhost/'.trim_slashes($this->config->item('base_url'));
		// Version nueva de dompdf 0.83
		$this->_direccion=base_url();
		$this->_rootdir   = $_SERVER['DOCUMENT_ROOT'].'/'.trim_slashes($this->config->item('base_url'));
		$this->_direccion = '';
		if (count($parametros)>0){
			$_arch_nombre=implode('-',$parametros).'.pdf';
			$_fnombre=array_shift($parametros);
			$_dbfnombre=$this->db->escape($_fnombre);
			$query = $this->db->query('SELECT proteo FROM formatos WHERE nombre='.$_dbfnombre);
			if ($query->num_rows() > 0){
				$row = $query->row();
				$forma= $row->proteo;
				if(empty($forma)){
					$forma=$this->_crearep($_fnombre);
				}
				ob_start();
					echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
					$_html=ob_get_contents();
				@ob_end_clean();
				if(strlen($_html)>0){
					$_html = str_replace('src="/',  'src="', $_html);
					$_html = str_replace('href="/', 'href="',$_html);
					$_html = str_replace("src='/",  "src='", $_html);
					$_html = str_replace("href='/", "href='",$_html);
					$this->cidompdf->html2pdf($_html,$_arch_nombre,true);
				}else
					echo 'Formato no definido';
			}else{
				$forma=$this->_crearep($_fnombre);
				ob_start();
					echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
					$_html=ob_get_contents();
				@ob_end_clean();
				if(strlen($_html)>0){
					$_html = str_replace('src="/',  'src="', $_html);
					$_html = str_replace('href="/', 'href="',$_html);
					$_html = str_replace("src='/",  "src='", $_html);
					$_html = str_replace("href='/", "href='",$_html);
					$this->cidompdf->html2pdf($_html,$_arch_nombre);
				}else
					echo 'Formato no existe';
			}
		}else{
			echo 'Faltan parametros';
		}
	}

	//******************************************************************
	// Manda a un archivo
	function archivo(){
		$parametros = func_get_args();
		$this->_direccion='http://localhost/'.trim_slashes($this->config->item('base_url'));
		// Version nueva de dompdf 0.83
		$this->_direccion=base_url();
		$this->_direccion='';
		$this->_rootdir   = $_SERVER['DOCUMENT_ROOT'].'/'.trim_slashes($this->config->item('base_url'));
		if (count($parametros)>0){
			$_arch_nombre = implode('-',$parametros).'.pdf';
			$_fnombre     = array_shift($parametros);
			$_dbfnombre   = $this->db->escape($_fnombre);
			$query = $this->db->query('SELECT proteo FROM formatos WHERE nombre='.$_dbfnombre);
			if ($query->num_rows() > 0){
				$row = $query->row();
				$forma= $row->proteo;
				if(empty($forma)){
					$forma=$this->_crearep($_fnombre);
				}
				ob_start();
					echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
					$_html=ob_get_contents();
				@ob_end_clean();
				if(strlen($_html)>0){
					$_html = str_replace('src="/',  'src="', $_html);
					$_html = str_replace('href="/', 'href="',$_html);
					$_html = str_replace("src='/",  "src='", $_html);
					$_html = str_replace("href='/", "href='",$_html);
					$this->cidompdf->html2pdfile( $_html ,$_arch_nombre);
					echo $_arch_nombre;
				}
			}else{
				$forma=$this->_crearep($_fnombre);
				echo '';
			}
		}else{
			echo '';
		}
	}

	//******************************************************************
	// Descarga por paginas
	function pagina(){
		$parametros = func_get_args();
		$this->_direccion='http://localhost/'.trim_slashes($this->config->item('base_url'));
		// Version nueva de dompdf 0.83
		$this->_direccion = ''; //base_url();
		$this->_rootdir   = $_SERVER['DOCUMENT_ROOT'].'/'.trim_slashes($this->config->item('base_url'));
		if (count($parametros)>0){
			$_arch_nombre = implode('-',$parametros).'.pdf';
			$_fnombre     = array_shift($parametros);
			$_dbfnombre   = $this->db->escape($_fnombre);
			$query = $this->db->query('SELECT proteo FROM formatos WHERE nombre='.$_dbfnombre);
			if ($query->num_rows() > 0){
				$paginas = $_POST['cuantos'];
				$row     = $query->row();
				$forma   = $row->proteo;
				if(empty($forma)){
					$forma=$this->_crearep($_fnombre);
				}
				$lista = array();
				$bajar = 'downloads/';
				$cmd   = "gs -q -dNOPAUSE -dBATCH -sDEVICE=pdfwrite -sOutputFile=${bajar}${_fnombre}.pdf ";
				for($i = 1; $i <= $paginas; $i++){
					$_POST['mpagina'] = $i;
					$_arch_nombre = $_fnombre.'_'.$i.'.pdf';
					$this->_hace( $forma, $_arch_nombre );
					$cmd .= $bajar.$_arch_nombre.' ';
					$lista[] = $bajar.$_arch_nombre;
				}
				$result = shell_exec($cmd);

				echo site_url('downloads/'.$_fnombre.'.pdf');
			}else{
				$forma=$this->_crearep($_fnombre);
				echo '';
			}
		}else{
			echo 'Faltan parametros';
		}
	}

	//******************************************************************
	//
	function _hace( $forma, $_arch_nombre ){
		$this->_direccion= ''; //base_url();
		$this->_rootdir   = $_SERVER['DOCUMENT_ROOT'].'/'.trim_slashes($this->config->item('base_url'));
		ob_start();
			echo  eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
			$_html = ob_get_contents();
		@ob_end_clean();
		if(strlen($_html)>0){
			file_put_contents( 'downloads/'.str_replace('.pdf','.html',$_arch_nombre), $_html);
			@$this->cidompdf->html2pdfile( $_html ,$_arch_nombre);

		}
	}

	//******************************************************************
	// Descarga txt
	function descargartxt(){
		$this->load->helper('download');
		$parametros= func_get_args();
		if (count($parametros)>0){
			//$_arch_nombre=implode('-',$parametros);
			$_fnombre=array_shift($parametros);
			$_dbfnombre=$this->db->escape($_fnombre);
			$forma = $this->datasis->dameval('SELECT txt FROM formatos WHERE nombre='.$_dbfnombre);
			if(empty($forma)){
				$forma=$this->_crearep($_fnombre,'txt');
			}

			if (!empty($forma)){
				ob_start();
					echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
					$_txt = ob_get_contents();
				@ob_end_clean();
				if(strlen($_txt)>0){
					if(!array_key_exists('HTTP_USER_AGENT', $_SERVER))
						$_SERVER['HTTP_USER_AGENT']='curl';

					if(!isset($_arch_nombre)) $_arch_nombre='inprin.prn';
					force_download($_arch_nombre, preg_replace("/[\r]*\n/","\r\n",$_txt));
				}else{
					$forma=$this->_crearep($_fnombre,'txt');
					echo 'Formato no definido';
				}
			}else{
				$forma=$this->_crearep($_fnombre,'txt');
				ob_start();
					echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
					$_txt=ob_get_contents();
				@ob_end_clean();

				if(strlen($_txt)>0){
					if(!array_key_exists('HTTP_USER_AGENT', $_SERVER))
						$_SERVER['HTTP_USER_AGENT']='curl';

					if(!isset($_arch_nombre)) $_arch_nombre='inprin.prn';
					force_download($_arch_nombre, preg_replace("/[\r]*\n/","\r\n",$_txt));
				}else{
					$forma=$this->_crearep($_fnombre,'txt');
					echo 'Formato no existe';
				}
			}
		}else{
			echo 'Faltan parametros';
		}
	}

	//******************************************************************
	// Ver txt
	function solotxt(){
		$parametros= func_get_args();
		if (count($parametros)>0){
			$_fnombre=array_shift($parametros);
			$_dbfnombre=$this->db->escape($_fnombre);
			$query = $this->db->query('SELECT txt FROM formatos WHERE nombre='.$_dbfnombre);
			if ($query->num_rows() > 0){
				$row = $query->row();
				$forma= $row->txt;

				if(empty($forma)){
					$forma=$this->_crearep($_fnombre,'txt');
				}

				ob_start();
					echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
					$_txt=ob_get_contents();
				@ob_end_clean();

				if(strlen($_txt)>0)
					echo $_txt;
				else
					echo '';
			}
		}
	}
		
		
	//******************************************************************
	// Ver txt
	function vertxt(){
		$parametros= func_get_args();
		if (count($parametros)>0){
			$_fnombre=array_shift($parametros);
			$_dbfnombre=$this->db->escape($_fnombre);
			$query = $this->db->query('SELECT txt FROM formatos WHERE nombre='.$_dbfnombre);
			if ($query->num_rows() > 0){
				$row = $query->row();
				$forma= $row->txt;

				if(empty($forma)){
					$forma=$this->_crearep($_fnombre,'txt');
				}

				ob_start();
					echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
					$_txt=ob_get_contents();
				@ob_end_clean();

				if(strlen($_txt)>0){

$salida = '
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-type" content="text/html; charset="'.$this->config->item('charset').'" >
<title>Ver TXT '.$_fnombre.'</title>
</head>
<body style="margin-left: 30px;margin-right:30px;font-family: \'Courier New\', Courier, monospace;font-size:18px;">
<style>
span { font-size:11px; }
</style>
';

					$_txt = str_replace("\n",'<br>',$_txt);
					$_txt = str_replace(" ",'&nbsp;',$_txt);
					$_txt = str_replace(chr(15).chr(14),'<span style="font-size:18px; font-weight:bold;">',$_txt);
					$_txt = str_replace(chr(15),'<span>',$_txt);
					$_txt = str_replace(chr(18),'</span>',$_txt);


					$_txt = $salida.$_txt;
					echo $_txt.'</body></html>';

				}else{
					$forma=$this->_crearep($_fnombre,'txt');
					echo 'Formato no definido';
				}
			}else{
				$forma=$this->_crearep($_fnombre,'txt');
				echo 'Formato no existe';
			}
		}else{
			echo 'Faltan parametros';
		}
	}

	//******************************************************************
	// Agregar un formato a otro
	function incluir($nombre, $eco = true){
		$_dbfnombre=$this->db->escape($nombre);
		$query = $this->db->query('SELECT proteo FROM formatos WHERE nombre='.$_dbfnombre);
		if ($query->num_rows() > 0){
			$row = $query->row();
			if(empty($row->proteo)){
				$rep = $this->_crearep($nombre,'proteo');
			}else{
				$rep = $row->proteo;
			}
		}else{
			$rep = $this->_crearep($nombre,'proteo');
		}
		if ($eco){
			echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $rep )).'<?php ');
		}else{
			ob_start();
				echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $rep )).'<?php ');
				$_txt=ob_get_contents();
			@ob_end_clean();
			return $_txt;
		}
	}


	//******************************************************************
	// Incluir el campo txt
	function incluirtxt($nombre,$out=false){
		$_dbfnombre=$this->db->escape($nombre);
		$query = $this->db->query('SELECT txt FROM formatos WHERE nombre='.$_dbfnombre);
		if ($query->num_rows() > 0){
			$row = $query->row();
			if(empty($row->txt)){
				$rep = $this->_crearep($nombre,'txt');
			}else{
				$rep = $row->txt;
			}
		}else{
			$rep = $this->_crearep($nombre,'txt');
		}
		if($out){
			ob_start();
				echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $rep )).'<?php ');
				$_txt=ob_get_contents();
			@ob_end_clean();
			return $_txt;
		}else{
			echo eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $rep )).'<?php ');
		}
	}

	//******************************************************************
	// Ver en html
	function verhtml(){
		$parametros= func_get_args();
		$this->_direccion='/'.trim_slashes($this->config->item('base_url'));
		// Version nueva de dompdf 0.83
		$this->_direccion=site_url();
		$this->_rootdir   = $_SERVER['DOCUMENT_ROOT'].'/'.trim_slashes($this->config->item('base_url'));
		if (count($parametros)>0){
			$_fnombre  = array_shift($parametros);
			$_dbfnombre= $this->db->escape($_fnombre);
			$query = $this->db->query('SELECT proteo FROM formatos WHERE nombre='.$_dbfnombre);
			if ($query->num_rows() > 0){
				$row   = $query->row();
				$forma = $row->proteo;
				if(empty($forma)){
					$forma=$this->_crearep($_fnombre);
				}
				//echo $forma;
				eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
			}else{
				$forma=$this->_crearep($_fnombre);
				eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
			}
		}else{
			echo 'Faltan parametros';
		}
	}

	//******************************************************************
	// Ver con forma de salida
	function verform(){
		$parametros= func_get_args();
		$this->_direccion='/'.trim_slashes($this->config->item('base_url'));
		// Version nueva de dompdf 0.83
		$this->_direccion = site_url();
		$this->_rootdir   = $_SERVER['DOCUMENT_ROOT'].'/'.trim_slashes($this->config->item('base_url'));
		if (count($parametros)>0){
			$_fnombre  = array_shift($parametros);
			$_dbfnombre= $this->db->escape($_fnombre);
			$query = $this->db->query('SELECT proteo FROM formatos WHERE nombre='.$_dbfnombre);
			if ($query->num_rows() > 0){
				$row   = $query->row();
				$forma = $row->proteo;
				if(empty($forma)){
					$forma=$this->_crearep($_fnombre);
				}
				//echo $forma;
				eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
			}else{
				$forma=$this->_crearep($_fnombre);
				eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
			}
		}else{
			echo 'Faltan parametros';
		}
	}


	//******************************************************************
	//
	function verhtmllocal(){
		$parametros= func_get_args();
		$this->_direccion='http://localhost/'.trim_slashes($this->config->item('base_url'));
		// Version nueva de dompdf 0.83
		$this->_direccion=base_url();
		$this->_rootdir   = $_SERVER['DOCUMENT_ROOT'].'/'.trim_slashes($this->config->item('base_url'));
		if (count($parametros)>0){
			$_fnombre  = array_shift($parametros);
			$_dbfnombre= $this->db->escape($_fnombre);
			$query = $this->db->query('SELECT proteo FROM formatos WHERE nombre='.$_dbfnombre);
			if ($query->num_rows() > 0){
				$row  = $query->row();
				$forma= $row->proteo;
				if(empty($forma)){
					$forma=$this->_crearep($_fnombre);
				}
				eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
			}else{
				$forma=$this->_crearep($_fnombre);
				eval('?>'.preg_replace('/;*\s*\?>/', '; ?>', str_replace('<?=', '<?php echo ', $forma)).'<?php ');
			}
		}else{
			echo 'Faltan parametros';
		}
	}

	//******************************************************************
	//
	function cintillo($cinti = 'CINTILLO'){
		// Cintillo por defecto si no existe
		$mhtml = "\n";
		$mhtml .= '			<!-- CINTILLO -->'."\n";
		$mhtml .= '			<div id="section_header">'."\n";
		$mhtml .= '				<table style="width: 100%;" >'."\n";
		$mhtml .= '					<tr>'."\n";
		$mhtml .= '						<td width=140 rowspan="3"><img src="\'.$this->_direccion.\'/images/logo.jpg" width="127"></td>'."\n";
		$mhtml .= '						<td><span style="text-align:left;font-size:1.4em;font-style:italic;font-weight: bold;">\'.trim($this->datasis->traevalor("TITULO1")).\'</span></td>'."\n";
		$mhtml .= '					</tr><tr>'."\n";
		$mhtml .= '						<td style="font-size: 8pt"><b>RIF: \'.$this->datasis->traevalor("RIF").\'</b></td>'."\n";
		$mhtml .= '					</tr><tr>'."\n";
		$mhtml .= '						<td><div style="font-size: 8pt">\'.trim($this->datasis->traevalor("TITULO2")).\' \'.trim($this->datasis->traevalor("TITULO3")).\'<div></td>'."\n";
		$mhtml .= '					</tr>'."\n";
		$mhtml .= '				</table>'."\n";
		$mhtml .= '			</div>'."\n";
		$mhtml .= '			<!-- FIN CINTILLO -->'."\n";

		if ( $this->datasis->dameval('SELECT COUNT(*) FROM formatos WHERE nombre="X_'.$cinti.'"') == 0 ){
			$this->db->query('INSERT INTO formatos SET proteo=?, nombre="X_'.$cinti.'"', array($mhtml));
		}
		return $this->traeyeva($cinti);

	}

	//******************************************************************
	//
	function scriptphp($script = 'SCRIPTP'){
		$mhtml  = "\n";
		$mhtml .= '<!-- SCRIPT PARA CONTROL DE FORMATO -->'."\n";
		$mhtml .= '<script type="text/php">'."\n";
		$mhtml .= 'if ( isset($pdf) ) {'."\n";
		$mhtml .= '	$font = Font_Metrics::get_font("verdana");;'."\n";
		$mhtml .= '	$size = 6;'."\n";
		$mhtml .= '	$color = array(0,0,0);'."\n";
		$mhtml .= '	$text_height = Font_Metrics::get_font_height($font, $size);'."\n";
		$mhtml .= '	$foot = $pdf->open_object();'."\n";
		$mhtml .= '	$w = $pdf->get_width();'."\n";
		$mhtml .= '	$h = $pdf->get_height();'."\n";
		$mhtml .= '	// Draw a line along the bottom'."\n";
		$mhtml .= '	$y = $h - $text_height - 24;'."\n";
		$mhtml .= '	$pdf->line(16, $y, $w - 16, $y, $color, 0.5);'."\n";
		$mhtml .= '	$pdf->close_object();'."\n";
		$mhtml .= '	$pdf->add_object($foot, "all");'."\n";
		$mhtml .= '	$text = "PP {PAGE_NUM} de {PAGE_COUNT}";  '."\n";
		$mhtml .= '	// Center the text'."\n";
		$mhtml .= '	$width = Font_Metrics::get_text_width("PP 1 de 2", $font, $size);'."\n";
		$mhtml .= '	$pdf->page_text($w / 2 - $width / 2, $y, $text, $font, $size, $color);'."\n";
		$mhtml .= '}'."\n";
		$mhtml .= '</script>'."\n";
		$mhtml .= '<!-- FIN SCRIPTPHP -->'."\n";

		if($this->datasis->dameval('SELECT COUNT(*) FROM formatos WHERE nombre="X_'.$script.'"') == 0 ){
			$this->db->query('INSERT INTO formatos SET proteo=?, nombre="X_'.$script.'"', array($mhtml));
		}
		return $this->traeyeva($script);
	}

	//******************************************************************
	//
	function rephead($rhead = 'REPHEAD', $titulo){
		$mhtml  = '<!DOCTYPE html>'."\n".'<html>'."\n";
		$mhtml .= '<head>'."\n";
		$mhtml .= '<title>'.$titulo.'</title>'."\n";
		$mhtml .= '<link rel="STYLESHEET" href="\'.$this->_direccion.\'/assets/default/css/formatos.css" type="text/css" />'."\n";
		$mhtml .= '</head>'."\n";

		if ( $this->datasis->dameval('SELECT COUNT(*) FROM formatos WHERE nombre="X_'.$rhead.'"') == 0 ){
			$this->db->query('INSERT INTO formatos SET proteo=?, nombre="X_'.$rhead.'"', array($mhtml));
		}
		return $this->traeyeva($rhead);
	}

	//******************************************************************
	//
	function _crearep($nombre,$tipo='proteo'){
		$nombre = strtoupper($nombre);
		$arch = "./formrep/formatos/${tipo}/${nombre}.for";
		if (file_exists($arch)){
			$forma=file_get_contents($arch);
			$data = array('nombre' => $nombre, $tipo => $forma);
			$mSQL = $this->db->insert_string('formatos', $data)." ON DUPLICATE KEY UPDATE ${tipo}=VALUES(${tipo})";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){
				return '';
			}
			return $forma;
		}else{
			return '';
		}
	}

	//******************************************************************
	//
	function traeyeva($parte){
		$mhtml =  $this->datasis->dameval('SELECT proteo FROM formatos WHERE nombre="X_'.$parte.'"');
		$salida = '';
		eval("\$salida = '". $mhtml."';");
		return $salida;
	}

	//******************************************************************
	//
	function us_ascii2html($str){
		$rt =trim($str);

		if($this->db->char_set=='latin1'){
			$rt=utf8_encode($rt);
		}
		//Convierte los caracteres de us-ascii
		$rt =str_replace(utf8_encode(chr(165)),'Ñ',$rt);
		$rt =str_replace(utf8_encode(chr(164)),'ñ',$rt);
		$rt =str_replace(utf8_encode(chr(166)),'ª',$rt);
		$rt =str_replace(utf8_encode(chr(167)),'º',$rt);

		$rt =htmlspecialchars($rt,ENT_COMPAT,'UTF-8');
		if($this->config->item('charset')!='UTF-8'){
			$rt= utf8_decode($rt);
		}
		return $rt;
	}

	//******************************************************************
	//
	function us_ascii($str){
		$rt =trim($str);

		if($this->db->char_set=='latin1'){
			$rt=utf8_encode($rt);
		}
		//Convierte los caracteres de us-ascii
		$rt =str_replace(chr(165),'Ñ',$rt);
		$rt =str_replace(chr(164),'ñ',$rt);
		$rt =str_replace(chr(166),'ª',$rt);
		$rt =str_replace(chr(167),'º',$rt);

		return $rt;
	}

	//******************************************************************
	//
	function ascii_us($str){
		$rt =trim($str);

		if($this->db->char_set=='latin1'){
			$rt=utf8_encode($rt);
		}

		$rt =str_replace(utf8_encode(chr(165)),chr(165),$rt);
		$rt =str_replace(utf8_encode(chr(164)),chr(164),$rt);
		$rt =str_replace(utf8_encode(chr(166)),chr(166),$rt);
		$rt =str_replace(utf8_encode(chr(167)),chr(167),$rt);
		$rt =str_replace(utf8_encode(chr(194)),chr(167),$rt);

		//Convierte los caracteres de us-ascii
		$rt =str_replace('Ñ',chr(165),$rt);
		$rt =str_replace('ñ',chr(164),$rt);
		$rt =str_replace('ª',chr(166),$rt);
		$rt =str_replace('º',chr(167),$rt);
		$rt =str_replace(chr(194),chr(167),$rt);

		return $rt;
	}

	//******************************************************************
	// Crea codigo de barras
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
	
		$angle    = 0;    // rotation in degrees : nb : non horizontable barcode might not be usable because of pixelisation

		$im     = imagecreatetruecolor($img_width, $img_height);
		$black  = ImageColorAllocate($im,0x00,0x00,0x00);
		$white  = ImageColorAllocate($im,0xff,0xff,0xff);
		$red    = ImageColorAllocate($im,0xff,0x00,0x00);
		$blue   = ImageColorAllocate($im,0x00,0x00,0xff);
		imagefilledrectangle($im, 0, 0, $img_width, $img_height, $white);

		// BARCODE
		$data = Barcode::gd($im, $black, $x, $y, $angle, $type, array('code'=>$code), $width, $height);
  
		// GENERA Y CAPTURA
        ob_start();
		imagegif($im);
		$img  =   ob_get_contents();
		imagedestroy($im);
		$meco = base64_encode($img);
		ob_end_clean();
		return $meco;
    }

	//******************************************************************
	// Genera Barra
	function genebarra($codigo,$densidad=2,$alto=30){
		// This will output the barcode as HTML output to display in the browser
		$generator = new Picqer\Barcode\BarcodeGeneratorHTML();
		return $generator->getBarcode($codigo, $generator::TYPE_CODE_128,$densidad,$alto);
	}

	//+*****************************************************************
	// Instalar
	function instalar(){
		$campos=$this->db->list_fields('formatos');
		if(!in_array('proteo' ,$campos)) $this->db->simple_query("ALTER TABLE `formatos` ADD COLUMN `proteo`  TEXT NULL AFTER `forma`"  );
		if(!in_array('harbour',$campos)) $this->db->simple_query("ALTER TABLE `formatos` ADD COLUMN `harbour` TEXT NULL AFTER `proteo`" );
		if(!in_array('tcpdf'  ,$campos)) $this->db->simple_query("ALTER TABLE `formatos` ADD COLUMN `tcpdf`   TEXT NULL AFTER `forma`"  );
		if(!in_array('txt'    ,$campos)) $this->db->simple_query("ALTER TABLE `formatos` ADD COLUMN `txt`     TEXT NULL AFTER `harbour`");
	}
}
