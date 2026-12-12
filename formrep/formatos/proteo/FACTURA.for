<?php
$maxlin=39; //Maximo de lineas de items.

if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);

$mSQL = "
SELECT If(a.referen='E','Efectivo',IF( a.referen='C','Cr&eacute;dito',IF(a.referen='M','Mixto','Pendiente'))) AS referen,a.nfiscal,
	a.tipo_doc,a.numero,a.cod_cli,TRIM(c.nomfis) AS nomfis,c.nombre,c.rifci,CONCAT_WS('',TRIM(c.dire11),c.dire12) AS direccion,a.factura,a.fecha,a.vence,a.vd,
	a.iva,a.totals,a.totalg, a.exento,a.tasa, a.montasa, a.reducida, a.monredu, a.sobretasa,a.monadic, b.nombre AS nomvend,
	a.peso,c.telefono,a.observa,a.observ1,a.descuento
FROM sfac AS a
JOIN scli AS c ON a.cod_cli=c.cliente
LEFT JOIN vend b ON a.vd=b.vendedor
WHERE a.id=${dbid}";

$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha     = dbdate_to_human($row->fecha);
$vence     = dbdate_to_human($row->vence);
$numero    = $row->numero;
$cod_cli   = $this->us_ascii2html($row->cod_cli);
$rifci     = $this->us_ascii2html(trim($row->rifci));
$nombre    = (empty($row->nomfis))? $this->us_ascii2html($row->nombre) : $this->us_ascii2html($row->nomfis);
$ugtotal   = floatval($row->totalg);
$stotal    = nformat($row->totals);
$gtotal    = nformat($row->totalg);
$exento    = nformat($row->exento);
$observa   = $this->us_ascii2html(trim($row->observa).trim($row->observ1));
$descuento = floatval($row->descuento);
$tasa      = nformat($row->tasa);
$montasa   = nformat($row->montasa);
$reducida  = nformat($row->reducida);
$monredu   = nformat($row->monredu);
$sobretasa = nformat($row->sobretasa);
$monadic   = nformat($row->monadic);
$peso      = nformat($row->peso);
$impuesto  = nformat($row->iva);
$direc     = $this->us_ascii2html($row->direccion);
$tipo_doc  = trim($row->tipo_doc);
$referen   = trim($row->referen);
$nfiscal   = htmlspecialchars(trim($row->nfiscal));
$telefono  = htmlspecialchars(trim($row->telefono));
$nomvend   = $this->us_ascii2html($row->nomvend);
$factura   = ($tipo_doc=='D')? $row->factura :'';
$sdescue   = snformat($descuento).'%';

$fafecta    = '';
$dbtipo_doc = $this->db->escape($tipo_doc);
$dbnumero   = $this->db->escape($numero);

if($numero[0]=='_'){
	if($tipo_doc == 'F'){
		$documento = 'PRE-FACTURA';
	}else{
		$documento = 'PRE-DEVOLUCI&Oacute;N';
	}
}elseif($tipo_doc == 'F'){
	$documento = 'FACTURA';
}elseif($tipo_doc == 'D'){
	$documento = 'NOTA DE CREDITO';

	$dbafecta = $this->db->escape($factura);
	$derow    = $this->datasis->damerow("SELECT nfiscal,maqfiscal,fecha,manual FROM sfac WHERE tipo_doc='F' AND numero=${dbafecta}");
	if(!empty($derow)){
		$fafecta  = dbdate_to_human($derow['fecha']);
		$ivaaplica= $this->datasis->ivaplica($derow['fecha']);
	}

}elseif($tipo_doc == 'X' && $numero[0]!='N'){
	$documento = 'FACTURA ANULADA';
}elseif($tipo_doc == 'X' && $numero[0]=='N'){
	$documento = 'NOTA DE CREDITO ANULADA';

	$dbafecta = $this->db->escape($factura);
	$derow    = $this->datasis->damerow("SELECT nfiscal,maqfiscal,fecha,manual FROM sfac WHERE tipo_doc='F' AND numero=${dbafecta}");
	if(!empty($derow)){
		$fafecta  = dbdate_to_human($derow['fecha']);
		$ivaaplica= $this->datasis->ivaplica($derow['fecha']);
		if($derow['manual']=='S'){
			$factura = $derow['nfiscal'];
		}
	}
}else{
	$documento = 'DOCUMENTO';
}

$ivaaplica = $this->datasis->ivaplica($row->fecha);
$lineas = 0;
$uline  = array();

$mSQL="SELECT a.codigoa AS codigo, b.descrip AS desca, a.cana, a.preca, b.peso*a.cana AS peso,
	a.tota AS importe, a.iva, a.detalle, ROUND(a.preca*100/(100-${descuento}),2) AS sdpreca
FROM sitems AS a
JOIN sinv   AS b ON a.codigoa=b.codigo
WHERE a.numa=${dbnumero} AND a.tipoa=${dbtipo_doc}";

$mSQL_2 = $this->db->query($mSQL);
$detalle  = $mSQL_2->result();
?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title><?php echo $documento.' '.$numero ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
</head>
<body style="margin-left: 30px; margin-right: 30px;">

<script type="text/php">
	/*if (isset($pdf)) {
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
		$pdf->add_object($foot, 'all');

		$text = "PP {PAGE_NUM} de {PAGE_COUNT}";

		// Center the text
		$width = Font_Metrics::get_text_width('PP 1 de 2', $font, $size);
		$pdf->page_text($w / 2 - $width / 2, $y, $text, $font, $size, $color);

	}*/
</script>

<?php
//************************
//     Encabezado
//
//************************
$encabezado = "
	<p style='height: 50px;'> </p>
	<table style='width:100%;font-size: 9pt;' class='header' cellpadding='0' cellspacing='0'>
		<tr>
			<td valign='bottom'><h1 style='text-align:left;border-bottom:1px solid;font-size:12pt;'>${documento} Nro. ${numero}</h1></td>
			<td valign='bottom'><h1 style='text-align:right;border-bottom:1px solid;font-size:12pt;'>Fecha de Emisi&oacute;n: ${fecha}</h1></td>
		</tr><tr>
			<td>RIF, CI o Pasaporte: <b>${rifci}</b> &nbsp;&nbsp;C&oacute;d. Cliente: <b>${cod_cli}</b></td>";
if(empty($factura))
	$encabezado .= "<td style='text-align:right'>Fecha de Vencimiento: <b>${vence}</b></td>";
else
	$encabezado .= "<td style='text-align:right'>Documento Afectado:  <b>${factura}</b> de fecha <b>${fafecta}</b></td>";
		$encabezado .= "</tr><tr>
			<td colspan='2'>Raz&oacute;n Social: <b>${nombre}</b></td>
		</tr><tr>
			<td colspan='2'>Domicilio Fiscal: <b style='font-size:0.9em'>${direc}</b></td>
		</tr><tr>
			<td>Tel&eacute;fono:  <b>${telefono}</b></td>
			<td style='text-align:right'>Condici&oacute;n: <b>${referen}</b></td>
		</tr>
	</table>
";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$estilo  = "style='color: #111111;border: 1px solid black;font-size: 8pt;";
$encabezado_tabla="
	<table class=\"change_order_items\" style=\"padding-top:0; \">
		<thead>
			<tr>
				<th ${estilo}width:130px;' >C&oacute;digo</th>
				<th ${estilo}' >Descripci&oacute;n de la Venta del Bien o Servicio</th>
				<th ${estilo}width:50px;' >Cant.</th>
				<th ${estilo}width:80px;' >Precio U.</th>
				<th ${estilo}width:90px;' >Monto</th>
				<th ${estilo}width:35px;' >IVA%</th>
			</tr>
		</thead>
		<tbody>
";
//Fin Encabezado Tabla

//************************
//     Pie Pagina
//************************
$pie_final="
		</tbody>
		<tfoot style='border:1px solid;'>
		<tr>
				<td style='text-align: right;'></td>
				<td colspan='2' style='text-align: right;'><b>Adiciones, Anulaciones, Descuento ${sdescue}:</b></td>
				<td colspan='3' style='text-align: right;font-size:14px;font-weight:bold;'><#descuento#></td>
			</tr>";

if($row->exento>0){
	$pie_final.="<tr>
				<td style='text-align: right;'></td>
				<td colspan='2' style='text-align: right;'><b>Monto Total Exento o Exonerado del IVA:</b></td>
				<td colspan='3' style='text-align: right;font-size:14px;font-weight:bold;'><#exento#></td>
			</tr>";
}

if($row->monredu>0){
	$alicuota=snformat($ivaaplica['redutasa']);
	$pie_final.="<tr>
				<td style='text-align: right;'></td>
				<td colspan='2' style='text-align: right;'><b>Monto Total de la Base Imponible seg&uacute;n Alicuota ${alicuota}%:</b></td>
				<td colspan='3' style='text-align: right;font-size:16px;font-weight:bold;' ><#monredu#></td>
			</tr><tr>
				<td style='text-align: right;'></td>
				<td colspan='2' style='text-align: right;'><b>Monto Total del Impuesto seg&uacute;n Alicuota ${alicuota}%:</b></td>
				<td colspan='3' style='text-align: right;font-size:16px;font-weight:bold;'><#reducida#></td>
			</tr>";
}

$alicuota=snformat($ivaaplica['tasa']);
$pie_final.="<tr>
			<td style='text-align: right;'></td>
			<td colspan='2' style='text-align: right;'><b>Monto Total de la Base Imponible seg&uacute;n Alicuota ${alicuota}%:</b></td>
			<td colspan='3' style='text-align: right;font-size:16px;font-weight:bold;' ><#montasa#></td>
		</tr><tr>
			<td style='text-align: right;'></td>
			<td colspan='2' style='text-align: right;'><b>Monto Total del Impuesto seg&uacute;n Alicuota ${alicuota}%:</b></td>
			<td colspan='3' style='text-align: right;font-size:16px;font-weight:bold;'><#tasa#></td>
		</tr>";

if($row->monadic>0){
	$alicuota=snformat($ivaaplica['sobretasa']);
	$pie_final.="<tr>
				<td style='text-align: right;'></td>
				<td colspan='2' style='text-align: right;'><b>Monto Total de la Base Imponible seg&uacute;n Alicuota ${alicuota}%:</b></td>
				<td colspan='3' style='text-align: right;font-size:16px;font-weight:bold;' ><#monadic#></td>
			</tr><tr>
				<td style='text-align: right;'></td>
				<td colspan='2' style='text-align: right;'><b>Monto Total del Impuesto seg&uacute;n Alicuota ${alicuota}%:</b></td>
				<td colspan='3' style='text-align: right;font-size:16px;font-weight:bold;'><#sobretasa#></td>
			</tr>";
}

$pie_final.=	"<tr style='border-top: 1px solid;'>
				<td style='text-align: right;'></td>
				<td colspan='2' style='text-align: right;'><b>VALOR TOTAL DE LA VENTA O SERVICIO:</b></td>
				<td colspan='3' style='text-align: right;font-size:20px;font-weight:bold;'>${gtotal}</td>
			</tr>
		</tfoot>
	</table>";


$pie_continuo=<<<piecontinuo
		</tbody>
		<tfoot>
			<tr>
				<td colspan="6" style="text-align: right;">CONTINUA...</td>
			</tr>
		</tfoot>
	</table>
<div style="page-break-before: always;"></div>
piecontinuo;
//Fin Pie Pagina

$mod     = $clinea = false;
$npagina = true;
$i       = 0;
$mgtasa=$mrtasa=$matasa=$mexent=$msdgtasa=$msdrtasa=$msdatasa=$msdexent=0;
foreach ($detalle as $items){ $i++;
	do {
		if($npagina){
			//$this->incluir('X_CINTILLO');
			echo $encabezado;
			echo $encabezado_tabla;
			$npagina=false;
		}
?>
			<tr>
				<td style="text-align: center;"><?php echo trim($items->codigo); ?></td>
				<td>
					<?php
					if(!$clinea){
						$ddetall = $this->us_ascii2html(trim($items->detalle));
						$descrip = $this->us_ascii2html(trim($items->desca));
						if(strlen($ddetall) > 0){
							if(strpos($ddetall,$descrip)!==false){
								$descrip = $ddetall;
							}else{
								$descrip .= "\n".$ddetall;
							}
						}
						$descrip = str_replace("\r",'',$descrip);
						$descrip = str_replace(array("\t"),' ',$descrip);
						$descrip = wordwrap($descrip,40,"\n");
						$arr_des = explode("\n",$descrip);
					}

					while(count($arr_des)>0){
						$uline   = array_shift($arr_des);
						echo $uline.'<br />';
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
				<td style="text-align: right;"><?php echo ($clinea)? '': nformat($items->cana); ?></td>
				<td style="text-align: right;"><?php echo ($clinea)? '': nformat($items->preca); ?></td>
				<td class="change_order_total_col"><?php echo ($clinea)? '': nformat($items->sdpreca*$items->cana); ?></td>
				<td style="text-align: right;" ><?php echo ($clinea)? '': nformat($items->iva); ?></td>
			</tr>
<?php
		if($npagina){
			echo $pie_continuo;
		}else{
			$mod = ! $mod;
		}
	} while ($clinea);
	$mexent+=round($items->preca*$items->cana,2)*($items->iva==0);
	$mgtasa+=round($items->preca*$items->cana,2)*($ivaaplica['tasa']     >0 && $items->iva==$ivaaplica['tasa']);
	$mrtasa+=round($items->preca*$items->cana,2)*($ivaaplica['redutasa'] >0 && $items->iva==$ivaaplica['redutasa']);
	$matasa+=round($items->preca*$items->cana,2)*($ivaaplica['sobretasa']>0 && $items->iva==$ivaaplica['sobretasa']);

	$msdexent+=round($items->sdpreca*$items->cana,2)*($items->iva==0);
	$msdgtasa+=round($items->sdpreca*$items->cana,2)*($ivaaplica['tasa']     >0 && $items->iva==$ivaaplica['tasa']);
	$msdrtasa+=round($items->sdpreca*$items->cana,2)*($ivaaplica['redutasa'] >0 && $items->iva==$ivaaplica['redutasa']);
	$msdatasa+=round($items->sdpreca*$items->cana,2)*($ivaaplica['sobretasa']>0 && $items->iva==$ivaaplica['sobretasa']);
}

$tgtasa = round($mgtasa/100*$ivaaplica['tasa']     ,2);
$trtasa = round($mrtasa/100*$ivaaplica['redutasa'] ,2);
$tatasa = round($matasa/100*$ivaaplica['sobretasa'],2);

for(1;$lineas<$maxlin;$lineas++){ ?>
			<!--<tr class="<?php if(!$mod) echo 'even_row'; else  echo 'odd_row'; ?>">-->
			<tr>
<?php
	if(!empty($observa)){
		echo "<td colspan='6' style='text-align: center;'>${observa}</td>";
		$observa='';
	}else{
?>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
<?php
	}
?>
			</tr>
<?php
	$mod = ! $mod;
}
$sum_stotal = $mexent+$mgtasa+$mrtasa+$matasa;
$sum_simpue = $tgtasa+$trtasa+$tatasa;
$diff = $ugtotal-$sum_stotal-$sum_simpue;
if($diff!= 0){
	if($tgtasa>0){
		$diffb=round($diff*100/($ivaaplica['tasa']+100),2);
		$diffi=$diff-$diffb;

		$tgtasa += $diffi;
		$mgtasa += $diffb;
	}elseif($trtasa>0){
		$diffb=round($diff*100/($ivaaplica['redutasa']+100),2);
		$diffi=$diff-$diffb;

		$trtasa += $diffi;
		$mrtasa += $diffb;
	}elseif($tatasa>0){
		$diffb=round($diff*100/($ivaaplica['sobretasa']+100),2);
		$diffi=$diff-$diffb;

		$tatasa += $diffi;
		$matasa += $diffb;
	}
}
$sum_stotal = $mexent+$mgtasa+$mrtasa+$matasa;
$mdescuento = $msdexent+$msdgtasa+$msdrtasa+$msdatasa-$sum_stotal;

$pie_final=str_replace('<#descuento#>',nformat($mdescuento),$pie_final);
$pie_final=str_replace('<#exento#>'   ,nformat($mexent),$pie_final);
$pie_final=str_replace('<#monredu#>'  ,nformat($mrtasa),$pie_final);
$pie_final=str_replace('<#montasa#>'  ,nformat($mgtasa),$pie_final);
$pie_final=str_replace('<#monadic#>'  ,nformat($matasa),$pie_final);
$pie_final=str_replace('<#reducida#>' ,nformat($trtasa),$pie_final);
$pie_final=str_replace('<#tasa#>'     ,nformat($tgtasa),$pie_final);
$pie_final=str_replace('<#sobretasa#>',nformat($tatasa),$pie_final);

echo $pie_final;
?>
</body>
</html>
