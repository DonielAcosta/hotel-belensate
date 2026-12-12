<?php

if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);

$idcodigo=(isset($parametros[1]))? $parametros[1]: '';

$mSQL = "
SELECT IF(a.referen='E','Efectivo',IF( a.referen='C','Cr&eacute;dito',IF(a.referen='M','Mixto','Pendiente'))) AS referen,a.nfiscal,
	a.tipo_doc,a.numero,a.cod_cli,TRIM(c.nomfis) AS nomfis,c.nombre,c.rifci,CONCAT_WS('',TRIM(c.dire11),c.dire12) AS direccion,a.factura,a.fecha,a.vence,b.vendedor AS vd,
	a.iva,a.totals,a.totalg, a.exento,a.tasa, a.montasa, a.reducida, a.monredu, a.sobretasa,a.monadic, b.nombre AS nomvend, b.telefono AS telfvend,
	a.peso,c.telefono,a.observa,a.observ1,a.descuento,a.almacen,a.maestra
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
$vendedor  = $row->vd;
$alma      = $row->almacen;
$factura   = ($tipo_doc=='D')? $row->factura :'';
$sdescue   = snformat($descuento).'%';
$telfvend  = $row->telfvend;
$maestra   = $row->maestra;
$idafecta  = 0;

$fafecta    = $sntes = $sfacs = '';
$dbtipo_doc = $this->db->escape($tipo_doc);
$dbnumero   = $this->db->escape($numero);
$dbmaestra  = $this->db->escape($maestra);
$arr_sntes  = $arr_sfacs = array();

if($numero[0]=='_'){
	if($tipo_doc == 'F'){
		$documento = 'PRE-FACTURA';
	}else{
		$documento = 'PRE-DEVOLUCI&Oacute;N';
	}
}elseif($tipo_doc == 'F'){
	$documento = 'FACTURA';

	$sntesql = "SELECT a.numero, a.id FROM snte AS a WHERE factura=${dbmaestra} AND a.tipo<>'A'";
	$qq = $this->db->query($sntesql);
	if($qq->num_rows()>0){
		$rr = $qq->result();
		foreach ($rr as $it){
			$arr_sntes[] = anchor('formatos/verhtml/KARSNTE/'.$it->id.'/'.$idcodigo,$it->numero);
		}
		$sntes = '<span style=\'color:red\'>Notas de entrega:</span> <b>'.implode(', ',$arr_sntes).'</b>';
	}

	$sfacsql = "SELECT a.numero, a.id FROM sfac AS a WHERE factura=${dbnumero} AND a.tipo_doc='D'";
	$qq = $this->db->query($sfacsql);
	if($qq->num_rows()>0){
		$rr = $qq->result();
		foreach ($rr as $it){
			$arr_sfacs[] = anchor('formatos/verhtml/KARFACTURA/'.$it->id.'/'.$idcodigo,$it->numero);
		}
		$sfacs = '<span style=\'color:red\'>Devoluciones:</span> <b>'.implode(', ',$arr_sfacs).'</b>';
	}

}elseif($tipo_doc == 'D'){
	$documento = 'NOTA DE CREDITO';

	$dbafecta = $this->db->escape($factura);
	$derow    = $this->datasis->damerow("SELECT nfiscal,maqfiscal,fecha,manual,id FROM sfac WHERE tipo_doc='F' AND numero=${dbafecta}");
	if(!empty($derow)){
		$fafecta  = dbdate_to_human($derow['fecha']);
		$ivaaplica= $this->datasis->ivaplica($derow['fecha']);
		$idafecta = $derow['id'];
	}

}elseif($tipo_doc == 'X' && $numero[0]!='N'){
	$documento = 'FACTURA ANULADA';
}elseif($tipo_doc == 'X' && $numero[0]=='N'){
	$documento = 'NOTA DE CREDITO ANULADA';

	$dbafecta = $this->db->escape($factura);
	$derow    = $this->datasis->damerow("SELECT nfiscal,maqfiscal,fecha,manual,id FROM sfac WHERE tipo_doc='F' AND numero=${dbafecta}");
	if(!empty($derow)){
		$fafecta  = dbdate_to_human($derow['fecha']);
		$ivaaplica= $this->datasis->ivaplica($derow['fecha']);
		if($derow['manual']=='S'){
			$factura = $derow['nfiscal'];
			$idafecta= $derow['id'];
		}
	}
}else{
	$documento = 'DOCUMENTO';
}

$ivaaplica = $this->datasis->ivaplica($row->fecha);
$lineas = 0;
$uline  = array();

$mSQL="SELECT a.codigoa AS codigo, b.descrip AS desca, a.cana, a.preca, b.peso*a.cana AS peso,
	a.tota AS importe, a.iva, a.detalle, ROUND(a.preca*100/(100-${descuento}),2) AS sdpreca, b.id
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
<style>
a {
	color: #7098D0;
}
</style>
</head>
<body style="margin-left: 30px; margin-right: 30px;">

<?php
//************************
//     Encabezado
//
//************************
$encabezado = "
	<table style='width:100%;font-size: 9pt;' class='header' cellpadding='0' cellspacing='0'>
		<tr>
			<td valign='bottom'><h1 style='text-align:left;border-bottom:1px solid;font-size:12pt;'>${documento} Nro. ${numero}</h1></td>
			<td valign='bottom'><h1 style='text-align:right;border-bottom:1px solid;font-size:12pt;'>Emisi&oacute;n: ${fecha}</h1></td>
		</tr><tr>
			<td>RIF, CI: <b>${rifci}</b> &nbsp;&nbsp; Almac&eacute;n: <b>${alma}</b>  &nbsp;&nbsp; Cliente: <b>${cod_cli}</b> &nbsp;&nbsp; Condici&oacute;n: <b>${referen}</b></td>";
if(empty($factura)){
	$encabezado .= "<td style='text-align:right'>Vencimiento: <b>${vence}</b></td>";
}else{
	$link=anchor('formatos/verhtml/KARFACTURA/'.$idafecta.'/'.$idcodigo,$factura);
	$encabezado .= "<td style='text-align:right;color:red'>Afecta:  <b>${link}</b> de fecha <b>${fafecta}</b></td>";
}
$encabezado .= "</tr><tr>
		<td colspan='2'>Raz&oacute;n Social: <b>${nombre}</b></td>
	</tr><tr>
		<td colspan='2'>Domicilio: <b style='font-size:0.9em'>${direc}, Telf: ${telefono}</b></td>
	</tr><tr>
		<td colspan='2'>Vendedor: <b>$vendedor - ${nomvend} ${telfvend}</b> &nbsp;&nbsp; ${sntes} &nbsp;&nbsp; ${sfacs}</td>
	</tr>
</table>";

// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$estilo  = "style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;";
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
		<tfoot style='border:1px solid;background:#EEEEEE;'>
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
//Fin Pie Pagina

echo $encabezado;
echo $encabezado_tabla;

$mod = false;
$i   = 0;
$mgtasa=$mrtasa=$matasa=$mexent=$msdgtasa=$msdrtasa=$msdatasa=$msdexent=0;
foreach ($detalle as $items){ $i++; $mod = ! $mod; ?>
	<tr <?php echo ($items->id==$idcodigo)? 'style="background-color:#FFFF00"' : ((!$mod)? 'class="even_row"' : 'class="odd_row"'); ?>>
		<td style="text-align: center;"><?php echo trim($items->codigo); ?></td>
		<td><?php
				$ddetall = $this->us_ascii2html(trim($items->detalle));
				$descrip = $this->us_ascii2html(trim($items->desca));
				if(strlen($ddetall) > 0){
					if(strpos($ddetall,$descrip)!==false){
						$descrip = $ddetall;
					}else{
						$descrip .= ' '.$ddetall;
					}
				}
				$descrip = str_replace("\r",'',$descrip);
				$descrip = str_replace(array("\t"),' ',$descrip);
				echo $descrip;
		?></td>
		<td style="text-align: right;"><?php echo nformat($items->cana); ?></td>
		<td style="text-align: right;"><?php echo nformat($items->sdpreca); ?></td>
		<td class="change_order_total_col"><?php echo  nformat($items->sdpreca*$items->cana); ?></td>
		<td style="text-align: right;" ><?php echo snformat($items->iva); ?></td>
	</tr>
<?php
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

if(!empty($observa)){
	echo "<tr><td colspan='6' style='text-align: center;'>${observa}</td></tr>";
	$observa='';
}
$mod = ! $mod;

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
