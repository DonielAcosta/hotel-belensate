<?php
$maxlin=33; //Maximo de lineas de items.

if(count($parametros) < 0) show_error('Faltan parametros');
$id = $parametros[0];

$this->db->select("*");
$this->db->from('medhisto');
$this->db->where('id', $id);

$mSQL_1 = $this->db->get();
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row       = $mSQL_1->row();
$numero    = $row->numero;
$ingreso   = dbdate_to_human($row->ingreso);
$nombre    = $row->nombre;
$papellido = $row->papellido;
$sapellido = $row->sapellido;
$nacional  = $row->nacional;
$cedula    = $row->cedula;
$sexo      = $row->sexo;
$nacio     = dbdate_to_human($row->nacio);
$estado    = $row->estado;
$ciudad    = $row->ciudad;
$ecivil    = $row->ecivil;
$ocupacion = $row->ocupacion;
$direccion = $row->direccion;
$telefono  = $row->telefono;
$referido  = $row->referido;
$email     = $row->email;
$usuario   = $row->usuario;
$estampa   = $row->estampa;
$hora      = $row->hora;
$edad      = $row->edad;
$id        = $row->id;

$dbhistoria= $this->db->escape($numero);

$mSQL="SELECT
	a.fecha,c.id AS grupo,c.nombre AS ngrupo,b.nombre AS campo,a.descripcion AS valor
FROM medhvisita AS a
JOIN medhtab    AS b ON a.tabula=b.id
JOIN medhgrup  AS c ON b.grupo=c.id
WHERE historia=${dbhistoria}
ORDER BY a.fecha";
$mSQL_2 = $this->db->query($mSQL);
$detalle  = $mSQL_2->result();
$art_cana = $mSQL_2->num_rows();

?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Comprobante de retenci&oacute;n de IVA <?php echo $numero ?></title>
<link rel="STYLESHEET" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
</head>
<body>
<script type="text/php">
if ( isset($pdf) ) {

	$font = Font_Metrics::get_font("verdana");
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

	$text = "PP {PAGE_NUM} de {PAGE_COUNT}";

	// Center the text
	$width = Font_Metrics::get_text_width("PP 1 de 2", $font, $size);
	$pdf->page_text($w / 2 - $width / 2, $y, $text, $font, $size, $color);
}
</script>
<div id="section_header">
	<table style="width: 100%;" class="header">
		<tr>
			<td width=229 rowspan="2"><img src="<?php echo $this->_direccion ?>/images/logo.jpg" width="227"></td>
			<td><h1 style="text-align: right"><?php echo $this->datasis->traevalor('TITULO1') ?></h1></td>
		</tr><tr>
			<td style="text-align: right">
			<div class="page" style="font-size: 7pt"><?php echo $this->datasis->traevalor('TITULO2').' '.$this->datasis->traevalor('TITULO3') ?><br>
				<b>RIF: <?php echo $this->datasis->traevalor('RIF') ?></b>
			</div>
			</td>
		</tr>
	</table>

	<div class="page" style="font-size: 7pt">
	<table style="width: 100%;" class="header">
		<tr>
			<td ><h1 style="text-align:left">HISTORIA MEDICA Nro. <?php echo $numero ?></h1></td>
			<td style="text-align:right;font-size:12pt;">FECHA <b><?php echo $ingreso; ?></b></td>
		</tr>
	</table>
	</div>
</div>

<div id="body">
	<table style="width: 100%;font-size: 10pt;">
		<tr>
			<td>01 APELLIDOS</td>
			<td><?php echo $papellido ?></td>
		</tr>
		<tr>
			<td>02 NOMBRES</td>
			<td><?php echo $nombre ?></td>
		</tr>
		<tr>
			<td>03 CEDULA</td>
			<td><?php echo $nacional.$cedula ?></td>
		</tr>
		<tr>
			<td>04 SEXO</td>
			<td>
<?php
			if ($sexo == 'M') echo 'MASCULINO';
			if ($sexo == 'F') echo 'FEMENINO';
			if ($sexo == 'O') echo 'OTRO';
			?>
</td>
		</tr>
		<tr>
			<td>05 FECHA DE NACIMIENTO</td>
			<td><?php echo $nacio ?></td>
		</tr>
		<tr>
			<td>06 EDAD</td>
			<td><?php echo $this->datasis->edad($row->nacio)  ?></td>
		</tr>
		<tr>
			<td>07 LUGAR DE NACIMIENTO</td>
			<td><?php echo $estado ?></td>
		</tr>
		<tr>
			<td>08 ESTADO CIVIL</td>
			<td><?php
			if ($ecivil == 'C') echo 'CASADO(A)';
			if ($ecivil == 'S') echo 'SOLTERO(A)';
			if ($ecivil == 'D') echo 'DIVORCIADO(A)';
			if ($ecivil == 'V') echo 'VIUDO(A)';
			if ($ecivil == 'R') echo 'RELACION ESTABLE';

 ?></td>
		</tr>
		<tr>
			<td>09 OCUPACION</td>
			<td><?php echo $ocupacion ?></td>
		</tr>
		<tr>
			<td>10 DIRECCION</td>
			<td><?php echo $direccion ?></td>
		</tr>
		<tr>
			<td>11 TELEFONOS</td>
			<td><?php echo $telefono ?></td>
		</tr>
		<tr>
			<td>** REFERIDO POR</td>
			<td><?php echo $referido ?></td>
		</tr>
	</table>

<br />

<table width='100%'>

<?php
$i=0;
$ngrupo='';
foreach ($detalle as $row){ $i++;


	if($ngrupo!=$row->ngrupo){
		echo '<tr><td colspan="2" style="font-size:1.2em;text-align:center">'.$row->ngrupo.' ',dbdate_to_human($row->fecha).'</td></tr>';
		$ngrupo=$row->ngrupo;
	}

	//if($i%2)
	echo '<tr>';
	echo '<td>'.$row->campo.'</td>';
	echo '<td>'.$row->valor.'</td>';
	//if(!$i%2)
	echo '</tr>';
}
?>
</table>
</div>
</body>
</html>
