<?php
$this->load->helper('fecha');

$mSQL = "
SELECT 
	fecha, 
	sum(anterior)  anterior, 
	sum(parcial)   parcial,
	sum(dife)      dife,
	sum(falta)     falta,
	sum(sobra)     sobra,
	sum(uanterior) uanterior,
	sum(uparcial)  uparcial,
	sum(udife)     udife,
	sum(ufalta)    ufalta,
	sum(usobra)    usobra,
	
	sum(anterior*(conci='P'))   panterior, 
	sum(aa.parcial*(conci='P')) pparcial,
	sum(dife*(conci='P'))       pdife,
	sum(falta*(conci='P'))      pfalta,
	sum(sobra*(conci='P'))      psobra,
	sum(uanterior*(conci='P'))  puanterior,
	sum(uparcial*(conci='P'))   puparcial,
	sum(udife*(conci='P'))      pudife,
	sum(ufalta*(conci='P'))     pufalta,
	sum(usobra*(conci='P'))     pusobra,
	
	sum(anterior*(conci!='P'))   canterior, 
	sum(aa.parcial*(conci!='P')) cparcial,
	sum(dife*(conci!='P'))       cdife,
	sum(falta*(conci!='P'))      cfalta,
	sum(sobra*(conci!='P'))      csobra,
	sum(uanterior*(conci!='P'))  cuanterior,
	sum(uparcial*(conci!='P'))   cuparcial,
	sum(udife*(conci!='P'))      cudife,
	sum(ufalta*(conci!='P'))     cufalta,
	sum(usobra*(conci!='P'))     cusobra
FROM (
	SELECT 
	a.codigo, b.descrip, a.fecha, a.precio, a.existen, 
	sum(IF(a.anterior<0,0,COALESCE(a.anterior,0))) anterior, 
	sum(COALESCE(a.parcial,0)) parcial, 
	sum(COALESCE(a.parcial,0))-sum( IF(a.anterior<0,0,COALESCE(a.anterior,0)) ) dife, 
	IF(sum(COALESCE(a.parcial,0))>sum( IF(a.anterior<0,0,COALESCE(a.anterior,0)) ), 0, sum(IF(a.anterior<0,0,COALESCE(a.anterior,0)))-sum(COALESCE(a.parcial,0))) falta, 
	IF(sum(COALESCE(a.parcial,0))>sum(IF(a.anterior<0,0,COALESCE(a.anterior,0))), sum(COALESCE(a.parcial,0))-sum(IF(a.anterior<0,0,COALESCE(a.anterior,0))),0) sobra, 
	ROUND(sum( IF(a.anterior<0,0,COALESCE(a.anterior,0)*a.ultimo)),2) uanterior, 
	ROUND(sum(COALESCE(a.parcial,0)*a.ultimo),2) uparcial, 
	ROUND(sum(COALESCE(a.parcial,0)*a.ultimo)-sum( IF(a.anterior<0,0,COALESCE(a.anterior,0))*a.ultimo),2) udife, 
	ROUND(IF(sum(COALESCE(a.parcial,0))>sum( IF(a.anterior<0,0,COALESCE(a.anterior,0)) ), 0, sum(IF(a.anterior<0,0,COALESCE(a.anterior,0))*a.ultimo)-sum(COALESCE(a.parcial,0))*a.ultimo),2) ufalta, 
	ROUND(IF(sum(COALESCE(a.parcial,0))>sum(IF(a.anterior<0,0,COALESCE(a.anterior,0))), sum(COALESCE(a.parcial,0)*a.ultimo)-sum(IF(a.anterior<0,0,COALESCE(a.anterior,0))*a.ultimo),0),2) usobra, 
	a.tipo, a.usuario, 
	GROUP_CONCAT(if(a.ubica='****','',a.ubica) SEPARATOR ' ') ubica, 
	count(*) cuantos, 
	if(c.codigo IS NULL,'P','C') conci 
	FROM (invfel as a) JOIN sinv as b ON a.codigo=b.codigo LEFT JOIN codconci c ON a.codigo=c.codigo 
	WHERE b.activo = 'S' 
	GROUP BY codigo 
	HAVING (anterior<>0 OR parcial<>0) 
) aa
";
$row = $this->datasis->damereg($mSQL);

if(empty($row)) show_error('Toma de Inventario Vacia');

$fecha       = dbdate_to_human($row['fecha']); 
$anterior    = $row['anterior']; 
$parcial     = $row['parcial'];
$dife        = $row['dife'];
$falta       = $row['falta'];
$sobra       = $row['sobra'];
$uanterior   = $row['uanterior'];
$uparcial    = $row['uparcial'];
$udife       = $row['udife'];
$ufalta      = $row['ufalta'];
$usobra      = $row['usobra'];

$panterior   = $row['panterior']; 
$pparcial    = $row['pparcial'];
$pdife       = $row['pdife'];
$pfalta      = $row['pfalta'];
$psobra      = $row['psobra'];
$puanterior  = $row['puanterior'];
$puparcial   = $row['puparcial'];
$pudife      = $row['pudife'];
$pufalta     = $row['pufalta'];
$pusobra     = $row['pusobra'];
$canterior   = $row['canterior']; 
$cparcial    = $row['cparcial'];
$cdife       = $row['cdife'];
$cfalta      = $row['cfalta'];
$csobra      = $row['csobra'];
$cuanterior  = $row['cuanterior'];
$cuparcial   = $row['cuparcial'];
$cudife      = $row['cudife'];
$cufalta     = $row['cufalta'];
$cusobra     = $row['cusobra'];

$ppropo = round($pparcial*100/$parcial,2);
$cpropo = 100-$ppropo;

$uppropo = round($puparcial*100/$uparcial,2);
$ucpropo = 100-$uppropo;

// Dolar
$divisa = $this->datasis->damereg('SELECT cambio, oficial, referencia, mercado1, mercado2, mercado3, mercado4 FROM monecam WHERE fecha < "'.$row['fecha'].'" ORDER BY fecha DESC LIMIT 1 ');
// Inv
$inv = $this->datasis->dameval('SELECT count(*) FROM sinv WHERE MID(tipo,1,1)="A" AND activo="S" ');

?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Resultado de Toma de Inventario</title>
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
<h1 style='text-align:center;'>TOMA DE INVENTARIO DEL <?php echo $fecha; ?></h1>
<?php
$estilo1 = "style='background-color:#FDFDFD;color:#2E4A76;font-size:12pt;font-weight:bold'";
$estilo2 = "style='background-color:#2E4A76;color:#FFFFFF;'";
$estilo3 = "style='text-align:right;border:solid 1px;font-size:14pt;'";
$estilo4 = "style='text-align:right;border:solid 1px;font-size:12pt;'";
//$divisa['cambio']

$tunidad = "
<table style='width:100%;font-size:10pt;' cellpadding='0' cellspacing='0'>
	<tr ${estilo1}><td colspan='5'>Resumen por unidades</td></tr>
	<tr ${estilo2}>
		<th>Segun Sistema</th>
		<th>Segun Conteo</th>
		<th>Sobrantes</th>
		<th>Faltantes</th>
		<th>Diferencia</th>
	</tr><tr>
		<td ${estilo3}><b>".nformat($anterior,0)."</b></td>
		<td ${estilo3}><b>".nformat($parcial,0) ."</b></td>
		<td ${estilo3}><b>".nformat($sobra,0)   ."</b></td>
		<td ${estilo3}><b>".nformat($falta,0)   ."</b></td>
		<td ${estilo3}><b>".nformat($dife,0)    ."</b></td>
	</tr>
</table>
<table style='width:100%;font-size:10pt;' cellpadding='0' cellspacing='0'>
	<tr ${estilo1}>
	<td colspan='4'>Valores Segun</td></tr>
	</tr><tr>
		<td style='text-align:right;'>Sistema&nbsp;</td>
		<td ${estilo4}>".nformat($uanterior)."</td>
		<td ${estilo4}>".nformat($uanterior/$divisa['cambio'])."</td>
		<td style='text-align:right;'>Sobrantes&nbsp;</td>
		<td ${estilo4}>".nformat($usobra)."</td>
		<td ${estilo4}>".nformat($usobra/$divisa['cambio'])."</td>
	</tr><tr>
		<td style='text-align:right;'>Conteo&nbsp;</td>
		<td ${estilo4}>".nformat($uparcial) ."</td>
		<td ${estilo4}>".nformat($uparcial/$divisa['cambio'])."</td>
		<td style='text-align:right;'>Faltantes&nbsp;</td>
		<td ${estilo4}>".nformat($ufalta)   ."</td>
		<td ${estilo4}>".nformat($ufalta/$divisa['cambio'])."</td>
	</tr><tr>
		<td style='text-align:right;'></td>
		<td></td>
		<td></td>
		<td style='text-align:right;'>Diferencia&nbsp;</td>
		<td ${estilo4}>".nformat($udife)."</td>
		<td ${estilo4}><b>".nformat($udife/$divisa['cambio'])   ."</b></td>
	</tr>
</table>
";
  
$tunidad .= "<br>
<table style='width:100%;font-size:10pt;' cellpadding='0' cellspacing='0'>
	<tr ${estilo1}>
		<td colspan='5'>Inventario Propio por unidades</td></tr>
	<tr ${estilo2}>
		<th>Segun Sistema</th>
		<th>Segun Conteo</th>
		<th>Sobrantes</th>
		<th>Faltantes</th>
		<th>Diferencia</th>
	</tr><tr>
		<td ${estilo3}><b>".nformat($panterior,0)."</b></td>
		<td ${estilo3}><b>".nformat($pparcial,0) ."</b></td>
		<td ${estilo3}><b>".nformat($psobra,0)   ."</b></td>
		<td ${estilo3}><b>".nformat($pfalta,0)   ."</b></td>
		<td ${estilo3}><b>".nformat($pdife,0)    ."</b></td>
	</tr>
</table>
<table style='width:100%;font-size:10pt;' cellpadding='0' cellspacing='0'>
	<tr ${estilo1}>
		<td colspan='4'>Total Valores segun</td></tr>
	</tr><tr>
		<td style='text-align:right;'>Sistema&nbsp;</td>
		<td ${estilo4}>".nformat($puanterior)."</td>
		<td ${estilo4}>".nformat($puanterior/$divisa['cambio'])."</td>
		<td style='text-align:right;'>Sobrantes&nbsp;</td>
		<td ${estilo4}>".nformat($pusobra)   ."</td>
		<td ${estilo4}>".nformat($pusobra/$divisa['cambio'])."</td>
	</tr><tr>
		<td style='text-align:right;'>Conteo&nbsp;</td>
		<td ${estilo4}>".nformat($puparcial) ."</td>
		<td ${estilo4}>".nformat($puparcial/$divisa['cambio'])."</td>
		<td style='text-align:right;'>Faltantes&nbsp;</td>
		<td ${estilo4}>".nformat($pufalta)   ."</td>
		<td ${estilo4}>".nformat($pufalta/$divisa['cambio'])."</td>
	</tr><tr>
		<td style='text-align:right;'></td>
		<td></td>
		<td></td>
		<td style='text-align:right;'>Diferencia&nbsp;</td>
		<td ${estilo4}>".nformat($pudife)."</td>
		<td ${estilo4}>".nformat($pudife/$divisa['cambio'])."</td>
	</tr>
</table>
";

$tunidad .= "<br>
<table style='width:100%;font-size:10pt;' cellpadding='0' cellspacing='0'>
	<tr ${estilo1}>
		<td colspan='5'>Inventario a Consignacion por unidades</td></tr>
	<tr ${estilo2}>
		<th>Segun Sistema</th>
		<th>Segun Conteo</th>
		<th>Sobrantes</th>
		<th>Faltantes</th>
		<th>Diferencia</th>
	</tr><tr>
		<td ${estilo3}><b>".nformat($canterior,0)."</b></td>
		<td ${estilo3}><b>".nformat($cparcial,0) ."</b></td>
		<td ${estilo3}><b>".nformat($csobra,0)   ."</b></td>
		<td ${estilo3}><b>".nformat($cfalta,0)   ."</b></td>
		<td ${estilo3}><b>".nformat($cdife,0)    ."</b></td>
	</tr>
</table>
<table style='width:100%;font-size:10pt;' cellpadding='0' cellspacing='0'>
	<tr ${estilo1}>
		<td colspan='4'>Total Valores</td></tr>
	</tr><tr>
		<td style='text-align:right;'>Sistema&nbsp;</td>
		<td ${estilo4}>".nformat($cuanterior)."</td>
		<td ${estilo4}>".nformat($cuanterior/$divisa['cambio'])."</td>
		<td style='text-align:right;'>Sobrantes&nbsp;</td>
		<td ${estilo4}>".nformat($cusobra)   ."</td>
		<td ${estilo4}>".nformat($cusobra/$divisa['cambio'])."</td>
	</tr><tr>
		<td style='text-align:right;'>Conteo&nbsp;</td>
		<td ${estilo4}>".nformat($cuparcial) ."</td>
		<td ${estilo4}>".nformat($cuparcial/$divisa['cambio'])."</td>
		<td style='text-align:right;'>Faltantes&nbsp;</td>
		<td ${estilo4}>".nformat($cufalta)   ."</td>
		<td ${estilo4}>".nformat($cufalta/$divisa['cambio'])."</td>
	</tr><tr>
		<td style='text-align:right;'></td>
		<td></td>
		<td></td>
		<td style='text-align:right;'>Diferencia&nbsp;</td>
		<td ${estilo4}>".nformat($cudife)."</td>
		<td ${estilo4}>".nformat($cudife/$divisa['cambio'])."</td>
	</tr>
</table>
";
echo $tunidad;
$totpor ="<br>
<table style='width:100%;font-size:10pt;' cellpadding='0' cellspacing='0'>
	<tr ${estilo1}>
		<td colspan='3'>Proporcion entre Inventario a Consignacion y Propio</td></tr>
	<tr ${estilo2}>
		<th style='text-align:center;'>Inventario </th>   
		<th style='text-align:center;'>Propio</th>   
		<th style='text-align:center;'>Consignacion</th>
	</tr>
	<tr>
		<td style='font-size:14pt;text-align:center;background:#FAFAFA;border:solid 1px;'>Por Unidades </td>   
		<td style='font-size:14pt;text-align:center;background:#FAFAFA;border:solid 1px;'>".$ppropo."%</td>   
		<td style='font-size:14pt;text-align:center;background:#FAFAFA;border:solid 1px;'>".$cpropo."%</td>
	</tr>
	<tr>
		<td style='font-size:14pt;text-align:center;background:#FAFAFA;border:solid 1px;'>Por Valor</td>   
		<td style='font-size:14pt;text-align:center;background:#FAFAFA;border:solid 1px;'>".$uppropo."%</td>   
		<td style='font-size:14pt;text-align:center;background:#FAFAFA;border:solid 1px;'>".$ucpropo."%</td>
	</tr>
</table>
";
echo $totpor;

?>
<br>
<table style='width: 100%;' cellpadding='0' cellspacing='0'>
	<tr style='height:70px;'>
		<td style="font-size: 10pt; text-align:center;border:solid 1px;height:70px;">&nbsp;</td>
		<td style="font-size: 10pt; text-align:center;border:solid 1px;">&nbsp;</td>
		<td style="font-size: 10pt; text-align:center;border:solid 1px;">&nbsp;</td>
	</tr>
	<tr>
		<td style="font-size: 10pt; text-align:center;border:solid 1px;" valign='bottom'><b>Elaborado por</b></td>
		<td style="font-size: 10pt; text-align:center;border:solid 1px;" valign='bottom'><b>Revisado por</b></td>
		<td style="font-size: 10pt; text-align:center;border:solid 1px;" valign='bottom'><b>Aprobado por</b></td>
	</tr>
</table>


</body>
</html>
