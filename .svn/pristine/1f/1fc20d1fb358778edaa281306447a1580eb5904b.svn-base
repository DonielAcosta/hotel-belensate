<?php
$maxlin=38; //Maximo de lineas de items.

$scajas='N'; //Mostrar columnas con las cajas (Cantidad/Fraccion)

if(count($parametros)==0) show_error('Faltan parametros');
$id = $parametros[0];
$dbid=$this->db->escape($id);

//Para esconder o no los precios
if(isset($parametros[1])){
	if($parametros[1]=='S'){
		$mprec=false;
	}else{
		$mprec=true;
	}
}else{
	$mprec=true;
}

//Para imprimir solo los productos pendientes
if(isset($parametros[2])){
	if($parametros[2]=='S'){
		$spend=false;
	}else{
		$spend=true;
	}
}else{
	$spend=false;
}

$mSQL_1 = $this->db->query('SELECT a.fecha,a.numero,a.peso,a.arribo,a.proveed,
	a.nombre,a.condi,
	a.montotot AS totals,
	a.montoiva AS iva,
	a.montonet AS totalg,
	b.direc1 AS direccion,
	b.rif,
	CONCAT_WS(\' \',TRIM(a.condi1),TRIM(a.condi2),TRIM(a.condi3)) AS obs
	FROM ordc AS a
	JOIN sprv AS b ON a.proveed=b.proveed
	WHERE  a.id='.$dbid);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha    = dbdate_to_human($row->fecha);
$numero   = $this->us_ascii2html(trim($row->numero));
$proveed  = $this->us_ascii2html(trim($row->proveed));
$rifci    = $this->us_ascii2html(trim($row->rif));
$nombre   = $this->us_ascii2html(trim($row->nombre));
$stotal   = nformat($row->totals);
$gtotal   = nformat($row->totalg);
$peso     = nformat($row->peso);
$impuesto = nformat($row->iva);
$direccion= $this->us_ascii2html(trim($row->direccion));
$obs      = $this->us_ascii2html($row->obs);

$dbnumero = $this->db->escape($numero);
$lineas   = 0;
$uline    = array();
$sql      = 'SELECT a.codigo, b.alterno, a.descrip AS desca, a.cantidad AS cana, a.costo AS preca, a.importe,
		b.tdecimal, a.recibido, (a.cantidad/IF(COALESCE(b.fracci,1)>0,COALESCE(b.fracci,1),1)) AS divi
	FROM itordc AS a
	JOIN sinv AS b ON a.codigo=b.codigo
	WHERE a.numero='.$dbnumero;
if($spend){
	$sql .= ' AND a.cantidad > a.recibido';
}
$mSQL_2   = $this->db->query($sql);
$detalle  = $mSQL_2->result();
?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Orden de Compra <?php echo $numero ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
</head>
<body>

<script type="text/php">
	if (isset($pdf)) {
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
		$pdf->add_object($foot, 'all');

		$text = "PP {PAGE_NUM} de {PAGE_COUNT}";

		// Center the text
		$width = Font_Metrics::get_text_width('PP 1 de 2', $font, $size);
		$pdf->page_text($w / 2 - $width / 2, $y, $text, $font, $size, $color);

	}
</script>

<?php
//************************
//     Encabezado
//************************
$encabezado = <<<encabezado
	<table style="width: 100%;" class="header">
		<tr>
			<td valign='bottom'><h1 style="text-align: left">Orden de compra ${numero}</h1></td>
			<td valign='bottom'><h1 style="text-align: right">Fecha: ${fecha}</h1></td>
		</tr><tr>
			<td>Proveedor: <b style='font-size:0.8em'>${nombre}</b>  <span style='font-size:0.8em'>(${proveed})</span></td>
			<td style='text-align:right'>RIF.: <b>${rifci}</b></td>
		</tr><tr>
			<td colspan='2'>Direcci&oacute;n: <b style='font-size:0.7em'>${direccion}</b></td>
		</tr><tr>
			<td colspan='2' style='text-align:center;font-size:0.8em'>${obs}</td>
		</tr>
	</table>
encabezado;
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$encabezado_tabla="
	<table class='change_order_items'>
		<thead>
			<tr>
				<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;' ".(($scajas=='S')? 'rowspan=\'2\'':'').">C&oacute;d. Alt.</th>
				<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;' ".(($scajas=='S')? 'rowspan=\'2\'':'').">C&oacute;digo</th>
				<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;' ".(($scajas=='S')? 'rowspan=\'2\'':'').">Descripci&oacute;n</th>
				<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;' ".(($scajas=='S')? 'colspan=\'2\'':'').">Cantidad</th>";
if($mprec){
	$encabezado_tabla.="
				<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;' ".(($scajas=='S')? 'rowspan=\'2\'':'').">Precio</th>
				<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;' ".(($scajas=='S')? 'rowspan=\'2\'':'').">Importe</th>";
}
if($scajas=='S'){
	$encabezado_tabla.="</tr><tr>
	<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;' >Unid.</th>
	<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;' >Cajas</th>";
}
$encabezado_tabla.="</tr>
		</thead>
		<tbody>";
//Fin Encabezado Tabla

//************************
//     Pie Pagina
//************************
if($mprec){
	$sspan=3+($scajas=='S');
	$pie_final=<<<piefinal
			</tbody>

			<tfoot style='border:1px solid;background:#EEEEEE;'>
				<tr>
					<td colspan="${sspan}" style="text-align: left;">Peso: <b>${peso}</b></td>
					<td colspan="2" style="text-align: right;"><b>SUB-TOTAL:</b></td>
					<td class="change_order_total_col"><b>${stotal}</b></td>
				</tr><tr>
					<td colspan="${sspan}" style="text-align: right;"></td>
					<td colspan="2" style="text-align: right;"><b>IMPUESTO:</b></td>
					<td class="change_order_total_col"><b>${impuesto}</b></td>
				</tr><tr  style='border-top: 1px solid;background:#AAAAAA;'>
					<td colspan="${sspan}" style="text-align: right;"></td>
					<td colspan="2" style="text-align: right;font-size:1.5em;"><b>TOTAL:</b></td>
					<td class="change_order_total_col" style="font-size:1.5em;" ><b>${gtotal}</b></td>
				</tr>
			</tfoot>
		</table>
		<table width="100%">
			<tr>
				<td style="text-align:center;"><b>Preparado por: </b></td>
				<td style="text-align:center;"><b>Autorizado por:</b></td>
			</tr>
		</table>
piefinal;
}else{
	$sspan=4+($scajas=='S');
	$pie_final=<<<piefinal
			</tbody>
			<tfoot style='border:1px solid;background:#EEEEEE;'>
				<tr style='border-top: 1px solid;background:#AAAAAA;'>
					<td colspan="${sspan}" style="text-align: left;">Peso: <b>${peso}</b></td>
				</tr>
			</tfoot>
		</table>
		<table width="100%">
			<tr>
				<td style="text-align:center;"><b>Preparado por: </b></td>
				<td style="text-align:center;"><b>Autorizado por:</b></td>
			</tr>
		</table>
piefinal;
}

$colspan= ($mprec)? 6+($scajas=='S'): 2+($scajas=='S');
$pie_continuo=<<<piecontinuo
		</tbody>
		<tfoot>
			<tr>
				<td colspan="${colspan}" style="text-align: right;">CONTINUA...</td>
			</tr>
		</tfoot>
	</table>
<div style="page-break-before: always;"></div>
piecontinuo;
//Fin Pie Pagina

$mod     = $clinea = false;
$npagina = true;
$i       = 0;

foreach ($detalle as $items){ $i++;
	do {
		if($npagina){
			$this->incluir('X_CINTILLO');
			echo $encabezado;
			echo $encabezado_tabla;
			$npagina=false;
		}
?>
			<tr class="<?php if(!$mod) echo 'even_row'; else  echo 'odd_row'; ?>">
				<td style="text-align: left">&nbsp;<?php echo ($clinea)? '': $items->alterno; ?></td>
				<td style="text-align: left">&nbsp;<?php echo ($clinea)? '': $items->codigo;  ?></td>
				<td style="font-size:0.8em">
					<?php
					if(!$clinea){
						$descrip = trim($items->desca);
						$descrip = str_replace("\r",'',$descrip);
						$descrip = str_replace(array("\t"),' ',$descrip);
						$descrip = wordwrap($descrip,50,"\n");
						$arr_des = explode("\n",$descrip);
					}

					while(count($arr_des)>0){
						$uline   = array_shift($arr_des);
						echo $this->us_ascii2html($uline).'<br>';
						$lineas++;
						if($lineas >= $maxlin && count($detalle)!=$i){
							$lineas =0;
							$npagina=true;
							if(count($arr_des)>0){
								$clinea = true;
							}else{
								$clinea = false;
							}
							break;
						}
					}
					if(count($arr_des)==0 && $clinea) $clinea=false;
					?>
				</td>
				<?php if($items->tdecimal == 'N' ){ ?>
				<td style="text-align: right;"><?php echo ($clinea)? '': nformat($items->cana,0); ?></td>
				<?php }else{ ?>
				<td style="text-align: right;"><?php echo ($clinea)? '': nformat($items->cana,3); ?></td>
				<?php }
				if($scajas=='S'){ ?>
				<td style="text-align: right;"><?php echo ($clinea)? '': snformat($items->divi,2); ?></td>
				<?php }
				if($mprec){ ?>
				<td style="text-align: right;" ><?php echo ($clinea)? '': nformat($items->preca); ?></td>
				<td class="change_order_total_col"><?php echo ($clinea)? '':nformat($items->preca*$items->cana); ?></td>
				<?php } ?>
			</tr>
<?php
		if($npagina){
			echo $pie_continuo;
		}else{
			$mod = ! $mod;
		}
	} while ($clinea);
}

if($mSQL_2->num_rows()==0){
	$this->incluir('X_CINTILLO');
	echo $encabezado;
	echo $encabezado_tabla;
	$npagina=false;
}

for(1;$lineas<$maxlin;$lineas++){ ?>
			<tr class="<?php if(!$mod) echo 'even_row'; else  echo 'odd_row'; ?>">
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<?php if($scajas=='S'){ ?><td>&nbsp;</td><?php } ?>
				<?php if($mprec){ ?>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<?php } ?>
			</tr>
<?php
	$mod = ! $mod;
}
echo $pie_final;
?>
</body>
</html>
