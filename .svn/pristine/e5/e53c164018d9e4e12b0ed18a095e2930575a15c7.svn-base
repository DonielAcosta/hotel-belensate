<?php
if(count($parametros) < 0) show_error('Faltan parametros');
$id=$parametros[0];

$this->load->helper('fecha');
$sel=array(
	'a.codigo', 'a.nacional', 'a.tipo',
	'a.cedula', 'a.nombre', 'a.apellido', 'a.status',
	'CONCAT_WS(\'\',a.direc1,a.direc2,a.direc3) AS direc',
	'a.sexo', 'a.civil', 'a.cargo', 'a.sueldo',
	'a.ingreso', 'a.retiro', 'b.descrip AS dcargo'
);
$this->db->select($sel);
$this->db->from('pers AS a');
$this->db->join('carg AS b','a.cargo=b.cargo','left');
$this->db->where('a.id', $id);
$mSQL_1 = $this->db->get();

if($mSQL_1->num_rows()==0) show_error('Trabajador no encontrado');
$row = $mSQL_1->row();

$codigo   = trim($row->codigo);
$tipo     = strtoupper($row->tipo);
$nacional = strtoupper($row->nacional);
$status   = strtoupper($row->status);
$cedula   = intval(preg_replace('/[^0-9]+/','',trim($row->cedula)));
$nombre   = $this->us_ascii2html($row->nombre.', '.$row->apellido);
$apellido = $this->us_ascii2html($row->apellido);
$direc    = $this->us_ascii2html(strtoupper($row->direc));
$sexo     = strtoupper($row->sexo);
$civil    = strtoupper($row->civil);
$cargo    = $row->cargo;
$sueldo   = $row->sueldo;
$ssueldo  = htmlnformat($row->sueldo);
$ingreso  = dbdate_to_human($row->ingreso);
$retiro   = dbdate_to_human($row->retiro);
$titulo1  = $this->datasis->traevalor('TITULO1');
$titulo2  = $this->datasis->traevalor('TITULO2');
$titulo3  = $this->datasis->traevalor('TITULO3');
$ciudad   = $this->datasis->traevalor('CIUDAD');
$dcargo   = $this->us_ascii2html($row->dcargo);

$uspers   = $this->secu->getpers();
$en_nombre='________________________';
$en_cedula='____________________';
$en_cargo ='____________________';

if(!empty($uspers) && $uspers!=$codigo){
	$dbupers  = $this->db->escape($uspers);
	$rowval=$this->datasis->damerow("SELECT CONCAT(a.nombre,' ',a.apellido) AS nombre,a.cedula,b.descrip FROM pers AS a JOIN carg AS b ON a.cargo=b.cargo WHERE a.codigo=${dbupers}");
	if(!empty($rowval)){
		$en_nombre = $this->us_ascii2html($rowval['nombre']);
		$en_cedula = number_format(intval(preg_replace('/[^0-9]+/','',trim($rowval['cedula']))),0,'', '.' );
		$en_cargo  = $this->us_ascii2html($rowval['descrip']);
	}
}

$datetime1 =  new DateTime($row->ingreso);
if($status=='R'){
	$datetime2 =  new DateTime($row->retiro);
}else{
	$datetime2 =  new DateTime();
}
$interval  = date_diff($datetime1, $datetime2);

$antiguedad = '';
if($interval->y >1 ) $antiguedad .= $interval->y.' A&ntilde;os '; else $antiguedad .= $interval->y.' A&ntilde;o ';
if($interval->m >1 ) $antiguedad .= $interval->m.' meses y '    ; else $antiguedad .= $interval->m.' mes y ';
if($interval->d >1 ) $antiguedad .= $interval->d.' d&iacute;as '; else $antiguedad .= $interval->d.' d&iacute;a ';

if($tipo == 'S'){
	$stipo   = 'semanal';
	$sueldom = $row->sueldo*4;
	$sueldod = ($row->sueldo/7);
}elseif($tipo == 'B'){
	$sueldom = $row->sueldo*2;
	$stipo   = 'bisemanal';
	$sueldod = ($row->sueldo/14);
}elseif($tipo == 'Q'){
	$sueldom = $row->sueldo*2;
	$stipo   = 'quincenal';
	$sueldod = ($row->sueldo/15);
}elseif($tipo == 'M'){
	$sueldom = $row->sueldo;
	$stipo   = 'mensual';
	$sueldod = ($row->sueldo/30);
}
$ssueldod = htmlnformat($sueldod);

$meses    = 6;
$fdesde   = date('Ymd',mktime(0, 0, 0, date('n')-$meses,1));
$fhasta   = date('Ymd',mktime(0, 0, 0, date('n'), 0));
$dbcodigo = $this->db->escape($codigo);
$mSQL = "SELECT COUNT(*) AS meses, AVG(aa.monto) AS val FROM (
	SELECT DATE_FORMAT(fecha,'%m-%Y') AS fval, SUM(valor) AS monto
	FROM nomina AS a
	JOIN conc AS b ON a.concepto=b.concepto
	WHERE codigo=${dbcodigo} AND fecha BETWEEN ${fdesde} AND ${fhasta}
	GROUP BY fval) AS aa";
$rowval=$this->datasis->damerow($mSQL);
if(!empty($rowval)){
	$meses   = intval($rowval['meses']);
	$sueldop = floatval($rowval['val']);
	if($sueldop==0.0) $sueldop = floatval($sueldom);
	$ssueldop= htmlnformat($sueldop);
}

$dirigido=$this->input->post('dirigido');
if($dirigido===false || empty($dirigido)){
	$dirigido = 'A quien pueda interesar';
}

?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Constancia de trabajo</title>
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

<h1 style='text-align:center;padding:1.4em;'>CONSTANCIA DE TRABAJO</h1>

<p style="text-align:justify">
Por medio de la presente, yo, <?php echo strtoupper($en_nombre); ?>, titular de la c&eacute;dula de identidad Nro. <?php echo $en_cedula; ?>,
en mi car&aacute;cter de <?php echo strtoupper($en_cargo); ?> de <?php echo $titulo1; ?>, hago constar que
<?php echo ($sexo=='F')? 'la': 'el'; ?> ciudadan<?php echo ($sexo=='F')? 'a': 'o'; ?>:
</p>

<h2 style='text-align:center;font-size:0.95em'><?php echo strtoupper($nombre); ?></h2>

<p style="text-align:justify">
T&iacute;tular de la c&eacute;dula de identidad Nro. <b><?php echo number_format($cedula,0,'', '.' ); ?></b>, <?php echo ($status=='R' || $status=='I')? 'laboro' : 'labora actualmente' ?> en esta empresa
desde el <b><?php echo $datetime1->format('d'); ?> DE <?php echo strtoupper(mesLetra($datetime1->format('n'))); ?> DE <?php echo $datetime1->format('Y'); ?></b>,
ocupando el cargo de <b><?php echo strtoupper($dcargo); ?></b> y devengando un sueldo <b><?php echo strtoupper($stipo); ?></b> de <b>Bs. <?php echo $ssueldo ?></b>.
</p>

<p style='padding:0;margin:0;'>Tabla informativa del empleado:</p>

<table style='width:100%;font-size:0.8em;'>
	<tr>
		<th>Fecha de ingreso</th>
		<th>Antig&uuml;edad</th>
		<th>Sueldo B&aacute;sico</th>
		<th>Salario mensual</th>
		<th>Salario diario </th>
	</tr><tr>
		<td style='text-align:center;border:solid 1px'><?php echo $ingreso;    ?></td>
		<td style='text-align:center;border:solid 1px'><?php echo $antiguedad; ?></td>
		<td style='text-align:center;border:solid 1px'><?php echo $ssueldo;    ?></td>
		<td style='text-align:center;border:solid 1px'><?php echo $ssueldop;   ?></td>
		<td style='text-align:center;border:solid 1px'><?php echo $ssueldod;   ?></td>
	</tr>
</table>

<p>
<?php if($meses>1){?>
Salario promedio mensual &uacute;ltimos <?php echo $meses; ?> meses
Bs.<?php echo numletra($sueldop) ?>
<?php } ?>
</p>

<p>
Constancia que se expide por la parte interesada en <?php echo $ciudad; ?>, a los <?php echo numletra_entero(date('d')); ?> d&iacute;as
del mes de <?php echo mesLetra(date('n')); ?> del a&ntilde;o <?php echo trim(numletra_entero(date('Y'))); ?>.
</p>

<p>Sin mas que hacer referencia,</p>

<p>Atentamente,</p>
<br /><br /><br /><br /><br />
<p style='text-align:center'>Firma Autorizada y Sello de la Empresa</p>
</body>
</html>
