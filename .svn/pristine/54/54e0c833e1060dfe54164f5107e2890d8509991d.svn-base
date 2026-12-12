<?php
if(count($parametros) < 0) show_error('Faltan parametros');
$id=$parametros[0];

$this->load->helper('fecha');
$sel=array( 'a.cliente', 'a.limite',
	'a.nombre', 'TRIM(a.nomfis) AS nomfis', 'a.rifci',
	'CONCAT(a.dire11,\' \',a.dire12) AS direc'
);
$this->db->select($sel);
$this->db->from('scli AS a');
$this->db->where('a.id', $id);
$mSQL_1 = $this->db->get();

if($mSQL_1->num_rows()==0) show_error('Cliente no encontrado');
$row = $mSQL_1->row();

$cliente  = trim($row->cliente);
$dbcliente= $this->db->escape($cliente);
$rifci    = trim($row->rifci);
$nombre   = $this->us_ascii2html((empty($row->nomfis))? $row->nombre:$row->nomfis);
$direc    = $this->us_ascii2html($row->direc);
$ingreso  = $this->datasis->dameval("SELECT MIN(fecha) AS v FROM sfac WHERE cod_cli=${dbcliente} AND tipo_doc='F' AND fecha<>'0000-00-00'");
$limite   = floatval($row->limite);
$titulo1  = $this->datasis->traevalor('TITULO1');
$titulo2  = $this->datasis->traevalor('TITULO2');
$titulo3  = $this->datasis->traevalor('TITULO3');
$ciudad   = $this->datasis->traevalor('CIUDAD');
$enombre  = $this->us_ascii2html($this->secu->getnombre());

$cifras    = strlen(floor($row->limite));
$datetime1 =  new DateTime($ingreso);
$datetime2 =  new DateTime();
$interval  = date_diff($datetime1, $datetime2);

$antiguedad = '';
if($interval->y > 0){
	if($interval->y==1){
		$antiguedad = 'un (1) ';
	}else{
		$antiguedad = numletra_entero($interval->y).' ('.$interval->y.') ';
	}
	if($interval->y >1) $antiguedad .= 'a&ntilde;os'; else $antiguedad .= 'a&ntilde;o';
}elseif($interval->m > 0){
	if($interval->m==1){
		$antiguedad = 'un (1) ';
	}else{
		$antiguedad = numletra_entero($interval->m).' ('.$interval->m.') ';
	}
	if($interval->m >1) $antiguedad .= 'meses'      ; else $antiguedad .= 'mes';
}elseif($interval->d > 0){
	if($interval->d==1){
		$antiguedad = 'un (1) ';
	}else{
		$antiguedad = numletra_entero($interval->d).' ('.$interval->d.') ';
	}
	if($interval->d >1) $antiguedad = 'd&iacute;as' ; else $antiguedad .= 'd&iacute;a';
}

$dirigido=$this->input->post('dirigido');
if($dirigido===false || empty($dirigido)){
	$dirigido = 'A quien pueda interesar';
}

?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Referencia Comercial</title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
</head>
<body style="margin-left: 30px; margin-right: 30px;font-size:1.2em">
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

<?php $this->incluir('X_CINTILLO'); ?>
<br />
<p style='padding:0;margin:0;'>Sres.</p>
<b><?php echo $dirigido; ?></b>

<h1 style='text-align:center;padding:1.4em;'>Referencia Comercial</h1>

<p style="text-align:justify">
Por medio de la presente, se hace constar que <b><?php echo strtoupper($nombre); ?></b>, titular
<?php echo (preg_match("/(^[VEJG][0-9]{9}$)/",$rifci)>0)? 'del R.I.F.':'de la c&eacute;dula de identidad'; ?> Nro. <b><?php echo $rifci; ?></b>,
es cliente de esta instituci&oacute;n desde hace <b><?php echo $antiguedad; ?></b>, manteniendo un cr&eacute;dito otorgado de hasta
<b><?php echo numletra_entero($cifras).' ('.$cifras.') ' ?>cifras</b>
<?php
if($cifras>0){
echo 'los cuales ha cancelado en los t&eacute;rminos acordados demostrando seriedad y cumplimientos en sus pagos.';
}
?>
</p>

<p style="text-align:justify">
Constancia que se expide por la parte interesada en <?php echo $ciudad; ?>, a los <?php echo numletra_entero(date('d')); ?> d&iacute;as
del mes de <?php echo mesLetra(date('n')); ?> del a&ntilde;o <?php echo trim(numletra_entero(date('Y'))); ?>.
</p>

<p>Sin mas que hacer referencia,</p>

<p>Atentamente,</p>
<br /><br /><br /><br /><br />
<p style='text-align:center'><?php echo $enombre; ?><br/>Firma Autorizada y Sello de la Empresa</p>
</body>
</html>
