<?php
$maxlin=7; //Maximo de lineas de items.

if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);


$mSQL = "
SELECT If(a.referen='E','Efectivo',IF( a.referen='C','Cr&eacute;dito',IF(a.referen='M','Mixto','Pendiente'))) AS referen,a.nfiscal,
	a.tipo_doc,a.numero,a.cod_cli,TRIM(c.nomfis) AS nomfis,c.nombre,c.rifci,CONCAT_WS('',TRIM(c.dire11),c.dire12) AS direccion,a.factura,a.fecha,a.vence,a.vd,
	IF(a.iva=0,'(E)',a.iva) AS iva,a.totals,a.totalg AS totalg, a.exento,a.tasa, a.montasa, a.reducida, a.monredu, a.sobretasa,a.monadic, b.nombre AS nomvend,
	a.peso,c.telefono,a.observa,a.observ1,a.descuento, a.dolarcambio,round(a.totalsd,2) AS totalsd,
	round(a.totalgd,2) as totalgd, a.dolarcambio,
	round(a.exentod,2) as exentod,SUBSTR(a.orden, 2) as orden
FROM sfactemp AS a
JOIN scli AS c ON a.cod_cli=c.cliente
LEFT JOIN vend b ON a.vd=b.vendedor
WHERE a.id=${dbid}";

$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha     = dbdate_to_human($row->fecha);
$vence     = dbdate_to_human($row->vence);
$numero    = $row->numero;
$orden    = $row->orden;
$dbnumero  = $this->db->escape($numero);
$cod_cli   = $this->us_ascii2html($row->cod_cli);
$rifci     = $this->us_ascii2html(trim($row->rifci));
$nombre    = (empty($row->nomfis))? $this->us_ascii2html($row->nombre) : $this->us_ascii2html($row->nomfis);
$ugtotal   = floatval($row->totalg);
$stotal    = nformat($row->totals);
//$gtotal    = nformat($row->totalg);
$gtotal	   = $this->datasis->dameval("SELECT ROUND(SUM(preca*cana),2) FROM sitemstemp WHERE numa=${dbnumero} AND tipoa='F'");
$gtotal	   = nformat($gtotal);
$gtotald   = nformat($row->totalgd);
$gtotalb   = nformat($row->totalgd);
$dolar     = nformat($row->dolarcambio);
$exento    = nformat($row->exento);
$exentod   = nformat($row->exentod);
$observa   = $this->us_ascii2html(trim($row->observ1).trim($row->observ1));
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
$tasad = nformat($row->dolarcambio);
$fafecta    = '';
$dbtipo_doc = $this->db->escape($tipo_doc);
$dbnumero   = $this->db->escape($numero);
$dborden  = $this->db->escape($orden);

if($numero[0]=='_'){
	if($tipo_doc == 'F'){
		$documento = 'PRE-FACTURA';
	}else{
	}
}elseif($tipo_doc == 'F'){
	$documento = 'FACTURA';
}elseif($tipo_doc == 'D'){
	$documento = 'NOTA DE CREDITO';

	$dbafecta = $this->db->escape($factura);
	$derow    = $this->datasis->damerow("SELECT nfiscal,maqfiscal,fecha,manual FROM sfactemp WHERE tipo_doc='F' AND numero=${dbafecta}");
	if(!empty($derow)){
		$fafecta  = dbdate_to_human($derow['fecha']);
		$ivaaplica= $this->datasis->ivaplica($derow['fecha']);
	}

}elseif($tipo_doc == 'X' && $numero[0]!='N'){
	$documento = 'FACTURA ANULADA';
}elseif($tipo_doc == 'X' && $numero[0]=='N'){
	$documento = 'NOTA DE CREDITO ANULADA';

	$dbafecta = $this->db->escape($factura);
	$derow    = $this->datasis->damerow("SELECT nfiscal,maqfiscal,fecha,manual FROM sfactemp WHERE tipo_doc='F' AND numero=${dbafecta}");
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
	ROUND(a.preca*a.cana,2) AS importe, IF(a.iva=0,'(E)',a.iva) AS iva, a.detalle, ROUND(a.preca*100/(100-${descuento}),2) AS sdpreca,
	ROUND(a.precad,2) as precad,round(a.totad,2) AS imported,	 ROUND(a.precad*100/(100-0.00),2) AS 
	 sdprecad
FROM sitemstemp AS a
JOIN sinv   AS b ON a.codigoa=b.codigo
WHERE a.numa=${dbnumero} AND a.tipoa=${dbtipo_doc}";
//echo $mSQL;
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
	<p style='height: 45px;'> </p>
	<table style='width:100%;font-size: 9pt;margin-left: -24px;' class='header' cellpadding='0' cellspacing='0'>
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
		<p>
	</table>
";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$estilo  = "style='color: #111111;border: 1px solid black;font-size: 8pt;";
$encabezado_tabla="
		<table  style=\"padding-top:0;font-size:0.6em;width:100% border-spacing: 0;border-collapse: collapse;\">
		<thead>
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td colspan='2' style='border: 1px outset #000000;font-weight:bold;font-size:8pt;text-align:center;'> Equivalente USD</td>
				
			</tr>
			<tr>
				<th ${estilo}width:40px;' >C&oacute;digo</th>
				<th ${estilo}'>Descripci&oacute;n de la Venta del Bien o Servicio</th>
				<th ${estilo}width:50px;' >Cant.</th>
				<th ${estilo}width:50px;' >Peso Kg.</th>
				<th ${estilo}width:70px;' >Precio Bs</th>
				<th ${estilo}width:35px;' >IVA%</th>
				<th ${estilo}width:70px;' >Monto Bs</th>
				<th ${estilo}width:70px;' >Precio USD</th>
				<th ${estilo}width:70px;' >Monto USD</th>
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
				<td colspan='4' style='text-align: right;'>Adiciones, Anulaciones, Descuento ${sdescue}:</td>
				<td colspan='2' style='text-align: right;font-size:10px;'>Bs <#descuento#></td>
				<td colspan='2' style='text-align: right;font-size:10px;'>USD <#descuentod#></td>
			</tr>";

if($row->exento>0){
	$pie_final.="<tr>
				<td style='text-align: right;'></td>
				<td colspan='4' style='text-align: right;'>Monto Total Exento o Exonerado:</td>
				<td colspan='2' style='text-align: right;font-size:10px;'>Bs <#exento#></td>
				<td colspan='2' style='text-align: right;font-size:10px;'>USD ${exentod}</td>
			</tr>";
}

if($row->monredu>0){
	$alicuota=snformat($ivaaplica['redutasa']);
	$pie_final.="<tr>
				<td style='text-align: right;'></td>
				<td colspan='4' style='text-align: right;'>Base Imponible Alicuota ${alicuota}%:</td>
				<td colspan='2' style='text-align: right;font-size:10px;' >Bs <#monredu#></td>
				<td colspan='2' style='text-align: right;font-size:10px;' >USD <#monredud#></td>
			</tr><tr>
				<td style='text-align: right;'></td>
				<td colspan='4' style='text-align: right;'>Monto Total del Impuesto Alicuota ${alicuota}%:</td>
				<td colspan='2' style='text-align: right;font-size:10px;'>Bs <#reducida#></td>
				<td colspan='2' style='text-align: right;font-size:10px;'>USD <#reducidad#></td>
			</tr>";
}

$alicuota=snformat($ivaaplica['tasa']);
$pie_final.="<tr>
			<td style='text-align: right;'></td>
			<td colspan='4' style='text-align: right;'>Base Imponible Alicuota ${alicuota}%:</td>
			<td colspan='2' style='text-align: right;font-size:10px;' >Bs <#montasa#></td>
			<td colspan='2' style='text-align: right;font-size:10px;' >USD <#montasad#></td>
		</tr><tr>
			<td style='text-align: right;'></td>
			<td colspan='4' style='text-align: right;'>Monto Total del Impuesto Alicuota ${alicuota}%:</td>
			<td colspan='2' style='text-align: right;font-size:10px;'>Bs <#tasa#></td>
			<td colspan='2' style='text-align: right;font-size:10px;'>USD <#tasad#></td>
		</tr>";

if($row->monadic>0){
	$alicuota=snformat($ivaaplica['sobretasa']);
	$pie_final.="<tr>
				<td style='text-align: right;'></td>
				<td colspan='4' style='text-align: right;'>Base Imponible Alicuota ${alicuota}%:</td>
				<td colspan='2' style='text-align: right;font-size:10px;' >Bs <#monadic#></td>
				<td colspan='2' style='text-align: right;font-size:10px;' >USD <#monadic#></td>
			</tr><tr>
				<td style='text-align: right;'></td>
				<td colspan='4' style='text-align: right;'>Monto Total del Impuesto Alicuota ${alicuota}%:</td>
				<td colspan='2' style='text-align: right;font-size:10px;'>Bs <#sobretasa#></td>
				<td colspan='2' style='text-align: right;font-size:10px;'>USD <#sobretasad#></td>
			</tr>";
}

$pie_final.=	"<tr style='border-top: 1px solid;'>
				<td style='text-align: right;'></td>
				<td colspan='4' style='text-align: right;'><b>MONTO TOTAL DE LA VENTA:</b></td>
				<td colspan='2' style='text-align: right;font-size:14px;font-weight:bold;'>Bs ${gtotal}</td>
				<td colspan='2' style='text-align: right;font-size:14px;font-weight:bold;'>USD ${gtotald} </td>
			</tr>
			<tr>
				<td colspan='9' style='text-align: left;font-size:8px;'>Tasa de cambio aplicable segun gaceta del BCV <b>${dolar}</b></td>
			</tr>
			<tr>
				<td colspan='9' style='text-align: left;font-size:8px;'>El monto equivalente en USD sera ajustado en la fecha del pago con base a la TRC-BCV que este vigente</td>
			</tr>
		</tfoot>
	</table>
	<br>";

if($row->orden!=''){
   $pie_final.="
<table>
		<tr>
			<td style='text-align: left;'></td>
			<td style='text-align:left;font-weight:bold;font-size:12px;'>Observacion: NE ${orden}</td>
			<td style='text-align: left;'></td>
			<td colspan='2' style='text-align: left;'></td>
			<td colspan='2'style='text-align: left;'></td>
			<td colspan='2'style='text-align: left;'></td>
		</tr>
		</table
		
	";
}	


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
$mgtasa=$mrtasa=$matasa=$mexentd=$mexent=$msdgtasa=$msdrtasa=$msdatasa=$msdexent=0;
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
			    <td style="text-align: right;" ><?php echo ($clinea)? '': nformat($items->peso); ?></td>
				<td style="text-align: right;"><?php echo ($clinea)? '': nformat($items->preca); ?></td>
			
			  
				<td style="text-align: right;" ><?php echo ($clinea)? '': $items->iva; ?></td>
			 
				<td style="text-align: right;"><?php echo ($clinea)? '': nformat(($items->sdpreca*$items->cana)); ?></td>
			    <td style="text-align: right;"><?php echo ($clinea)? '': nformat($items->precad); ?></td>
			    <td style="text-align: right;"><?php echo ($clinea)? '': nformat(($items->imported)); ?></td>
			</tr>
<?php
		if($npagina){
			echo $pie_continuo;
		}else{
			$mod = ! $mod;
		}
	} while ($clinea);
							 
	$mexent+=round($items->preca*$items->cana,2)*($items->iva==0);
	$mexentd+=round($items->precad*$items->cana,2)*($items->iva==0);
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
		echo "<td colspan='9' style='text-align: center;'>${observa}</td>";
		$observa='';
	}else{
?>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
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
$pie_final=str_replace('<#descuentod#>',nformat($mdescuento),$pie_final);
$pie_final=str_replace('<#exento#>'   ,nformat($mexent),$pie_final);
$pie_final=str_replace('<#exentod#>'   ,nformat($mexentd),$pie_final);
$pie_final=str_replace('<#monredu#>'  ,nformat($mrtasa),$pie_final);
$pie_final=str_replace('<#monredud#>'  ,nformat($mrtasa),$pie_final);
$pie_final=str_replace('<#montasa#>'  ,nformat($mgtasa),$pie_final);
$pie_final=str_replace('<#montasad#>'  ,nformat($mgtasa),$pie_final);
$pie_final=str_replace('<#monadic#>'  ,nformat($matasa),$pie_final);
$pie_final=str_replace('<#monadicd#>'  ,nformat($matasa),$pie_final);
$pie_final=str_replace('<#reducida#>' ,nformat($trtasa),$pie_final);
$pie_final=str_replace('<#reducidad#>' ,nformat($trtasa),$pie_final);
$pie_final=str_replace('<#tasa#>'     ,nformat($tgtasa),$pie_final);
$pie_final=str_replace('<#tasad#>'     ,nformat($tgtasa),$pie_final);
$pie_final=str_replace('<#sobretasa#>',nformat($tatasa),$pie_final);
$pie_final=str_replace('<#sobretasad#>',nformat($tatasa),$pie_final);



echo $pie_final;
?>
</body>
</html>
