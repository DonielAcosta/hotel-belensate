<?php
$this->load->helper('fecha');

$titulo1  = $this->datasis->traevalor('TITULO1');
$titulo2  = $this->datasis->traevalor('TITULO2');
$titulo3  = $this->datasis->traevalor('TITULO3');
$ciudad   = $this->datasis->traevalor('CIUDAD');
$enombre  = $this->us_ascii2html($this->secu->getnombre());

$propia = $propie = '';
$placa      = '______________';
$marca      = '______________';
$modelo     = '_________________';
$ano        = '________';
$color      = '______________';
$serialc    = '__________________';
$serialm    = '__________________';
$propietario= '_________________________';
$pcedula    = '__________________';

$flota  = $this->input->post('flota');
if(!empty($flota)){
	$dbflota = $this->db->escape($flota);
	$mSQL = "SELECT a.placa, a.marca, a.modelo, a.ano, a.color, a.propia, a.serialc, a.serialm, a.propietario, a.cedula  FROM flota AS a WHERE a.codigo=${dbflota}";
	$rowval = $this->datasis->damerow($mSQL);
	if(!empty($rowval)){
		if(!empty($rowval['placa']))        $placa       = mb_strtoupper(trim($rowval['placa']));
		if(!empty($rowval['marca']))        $marca       = mb_strtoupper($this->us_ascii2html($rowval['marca']));
		if(!empty($rowval['modelo']))       $modelo      = mb_strtoupper($this->us_ascii2html($rowval['modelo']));
		if(!empty($rowval['ano']))          $ano         = mb_strtoupper(trim($rowval['ano']));
		if(!empty($rowval['color']))        $color       = mb_strtoupper(trim($rowval['color']));
		if(!empty($rowval['propia']))       $propia      = mb_strtoupper(trim($rowval['propia']));
		if(!empty($rowval['serialc']))      $serialc     = mb_strtoupper(trim($rowval['serialc']));
		if(!empty($rowval['serialm']))      $serialm     = mb_strtoupper(trim($rowval['serialm']));
		if(!empty($rowval['propietario'])){ $propietario = mb_strtoupper($this->us_ascii2html($rowval['propietario'])); $propie=trim($rowval['propietario']); }
		if(!empty($rowval['cedula'])){
			$_pcedula = trim($rowval['cedula']);
			$naciona = $_pcedula[0];
			if($naciona=='V' || $naciona=='E'){
				$pcedula  = number_format(intval(preg_replace('/[^0-9]+/','',$_pcedula)),0,'', '.' );
				$pcedula = $naciona.'-'.$pcedula;
			}
		}
	}
}

$cedula  = '_______________';
$nombre  = '___________________';
$chofer = $this->input->post('chofer');
if(!empty($chofer)){
	$dbchofer = $this->db->escape($chofer);
	$mSQL = "SELECT cedula, nombre FROM chofer AS a WHERE tipo IN ('C','B') AND a.codigo=${dbchofer}";
	$rowval = $this->datasis->damerow($mSQL);
	if(!empty($rowval)){
		if(!empty($rowval['nombre']))  $nombre  = mb_strtoupper($this->us_ascii2html($rowval['nombre']));
		if(!empty($rowval['cedula'])){
			$_pcedula = trim($rowval['cedula']);
			$naciona  = $_pcedula[0];
			if($naciona=='V' || $naciona=='E'){
				$cedula  = number_format(intval(preg_replace('/[^0-9]+/','',$_pcedula)),0,'', '.' );
				$cedula = $naciona.'-'.$cedula;
			}
		}
	}
}

$uspers   = $this->secu->getpers();
$en_nombre='________________________';
$en_cedula='____________________';
$en_cargo ='____________________';

if(!empty($uspers)){
	$dbupers  = $this->db->escape($uspers);
	$rowval=$this->datasis->damerow("SELECT CONCAT(a.nombre,' ',a.apellido) AS nombre,a.cedula,b.descrip FROM pers AS a JOIN carg AS b ON a.cargo=b.cargo WHERE a.codigo=${dbupers}");
	if(!empty($rowval)){
		$en_nombre = mb_strtoupper($this->us_ascii2html($rowval['nombre']));
		$en_cedula = number_format(intval(preg_replace('/[^0-9]+/','',trim($rowval['cedula']))),0,'', '.' );
		$en_cargo  = mb_strtoupper($this->us_ascii2html($rowval['descrip']));
	}
}

$vadici = $nautoriza = '';
$autoriza = '______________________';
$ciautori = '______________';
$ban_empre= $propia=='S' && empty($propie);
if($ban_empre){
	$autoriza = "<b>${en_nombre}</b>, ${en_cargo} de la empresa ${titulo1}";
	$ciautori = $en_cedula;
	$nautoriza= $en_nombre;
}else{
	$autoriza = "<b>${propietario}</b>, de c&eacute;dula n&uacute;mero <b>${pcedula}</b>";
	$ciautori = $pcedula;
	$vadici   = 'de mi propiedad';
	$nautoriza= $propietario;
}

?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Autorizaci&oacute;n</title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
</head>
<body style="margin-left: 30px; margin-right: 30px;font-size:1.2em;line-height: 2.2em">
<?php if($ban_empre){ ?>
<script type="text/php">
if(isset($pdf)){
  $font = Font_Metrics::get_font("verdana");;
  $size = 6;
  $color = array(0,0,0);
  $text_height = Font_Metrics::get_font_height($font, $size);

  $foot = $pdf->open_object();

  $w = $pdf->get_width();
  $h = $pdf->get_height();

  // Draw a line along the bottom
  $y = $h - $text_height - 24;
  $pdf->line(16, $y, $w - 16, $y, $color, 0.5);

  $pdf->close_object();
  $pdf->add_object($foot, "all");

  $text = "<?php echo $titulo1.' '.$titulo2.' '.$titulo3; ?>";

  // Center the text
  $width = Font_Metrics::get_text_width($text, $font, $size);
  $pdf->page_text($w / 2 - $width / 2, $y, $text, $font, $size, $color);

}
</script>
<?php
	$this->incluir('X_CINTILLO');
}else{
	echo "<p style='height: 50px;'> </p>";
}
?>
<h1 style='text-align:center;padding:1.4em;'>Autorizaci&oacute;n</h1>

<p style="text-align:justify;">
Yo <?php echo $autoriza; ?> por medio de la presente autorizo al ciudadano/a <b><?php echo $nombre; ?></b> titular de la c&eacute;dula de identidad
n&uacute;mero <b><?php echo $cedula; ?></b> a conducir por todo el territorio nacional un veh&iacute;culo <?php echo $vadici; ?> con las siguientes caracteristicas:
placa <b><?php echo $placa; ?></b>, marca <b><?php echo $marca; ?></b>, modelo <b><?php echo $modelo; ?></b>,
color <b><?php echo $color; ?></b>, a&ntilde;o <b><?php echo $ano; ?></b>,
serial de carrocer&iacute;a <b><?php echo $serialc ?></b>,
serial del motor <b><?php echo $serialm ?></b>.
</p>
<br />
<p style="text-align:justify;">
Constancia que se expide por la parte interesada en <?php echo $ciudad; ?>, a los <?php echo numletra_entero(date('d')); ?> d&iacute;as
del mes de <?php echo mesLetra(date('n')); ?> del a&ntilde;o <?php echo trim(numletra_entero(date('Y'))); ?>.
</p>

<p>Atentamente,</p>
<br /><br />
<p style='text-align:center'><?php echo $nautoriza; ?><br/>Firma Autorizada</p>
</body>
</html>
