<?php
if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);

if(isset($parametros[1]) && $parametros[1]=='S'){
	$sfirma=true;
}else{
	$sfirma=false;
}

$mSQL_1 = $this->db->query('SELECT
	a.fecha,a.numero,TRIM(b.nomfis) nomfis, a.proveed, TRIM(a.nombre) nombre, a.breten,a.tipo_doc,a.reten,a.creten, a.totbruto,
	b.direc1,b.direc2,b.direc3,b.telefono,b.rif,c.activida,c.base1,c.tari1, a.ffactura, a.serie, a.nfiscal, a.totpre
FROM gser AS a
JOIN sprv AS b ON a.proveed=b.proveed
LEFT JOIN rete AS c ON c.codigo=a.creten
WHERE a.reten>0 AND a.id='.$dbid);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();
/*
$row->nombre   = (preg_match('//u',$row->nombre))? $row->nombre: utf8_encode($row->nombre);
$row->nomfis   = (preg_match('//u',$row->nomfis))? $row->nomfis: utf8_encode($row->nomfis);
$row->direc1   = (preg_match('//u',$row->direc1))? $row->nombre: utf8_encode($row->direc1);
$row->direc2   = (preg_match('//u',$row->direc2))? $row->nombre: utf8_encode($row->direc2);
$row->direc3   = (preg_match('//u',$row->direc3))? $row->nombre: utf8_encode($row->direc3);
$row->activida = (preg_match('//u',$row->activida))? $row->nombre: utf8_encode($row->activida);
*/
$fecha    = dbdate_to_human($row->fecha);
$periodo  = substr($row->fecha,0,7);
$panio    = substr($row->fecha,0,4);
$pmes     = substr($row->fecha,5,2);
$ffecha   = dbdate_to_human($row->ffactura);
$totpre   = $row->totpre;
$totbruto = $row->totbruto;
$serie    = trim($row->serie);
$numero   = trim($row->numero);
$proveed  = htmlspecialchars(trim($row->proveed));
$tipo_doc = trim($row->tipo_doc);
$breten   = $row->breten;
$reten    = $row->reten;
$creten   = trim($row->creten);
$nombre   = (empty($row->nomfis))? (trim($row->nombre)) : ($row->nomfis);
$direc1   = (trim($row->direc1));
$direc2   = (trim($row->direc2));
$direc3   = (trim($row->direc3));
$direc    = $direc1.$direc2.$direc3;
$telefono = (trim($row->telefono));
$rif      = (trim($row->rif));
$activida = (trim($row->activida));
$base1    = $row->base1;
$tari1    = $row->tari1;
$nfiscal  = trim($row->nfiscal);

$mSQL_2 = $this->db->query('SELECT
e.codigorete,c.activida,e.base,e.porcen,e.monto, c.pama1,c.concepto
FROM gereten AS e
JOIN rete AS c ON c.codigo=e.codigorete
WHERE e.idd='.$dbid);

$subject = 'ISLR/'.$tipo_doc.'/'.$numero.'/'.abs($reten).'/'.$row->fecha;
?>
<html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>DATOS DEL CONTRIBUYENTE SUJETO A RETENCION DE I.S.L.R. <?php echo $numero ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" />
</head>
<body style='font-size:0.7em;margin-left: 0px; margin-right: 0px;'>
<script type="text/php">
if(isset($pdf)){
	$pdf->add_info('Subject', '<?php echo  $subject; ?>');
}
</script>
<?php ob_start(); ?>
<table style="width: 100%;">
	<thead>
		<tr>
			<td>
				<div class="page" style="font-size: 7pt">
					<table style="width: 100%;" class="header">
						<tr>
							<td><h1 style="text-align: left;font-size:1.2em" >COMPROBANTE DE RETENCI&Oacute;N DE I.S.L.R. SEG&Uacute;N DECRETO 1808 DEL 12/05/1997</h1></td>
							<td align='right' style='font-size:1.2em"'>Fecha: <b><?php echo $fecha; ?></b></td>
					   </tr>
					</table>
					<table style="width: 100%;">
						<tr>
							<td style='text-align:justify;font-size:0.8em'>Ley I.S.L.R.-Art 9: En concordancia con lo establecido en el Art 1 del reglamento estan obligados a
							practicar la retenci&oacute;n del impuesto, los deudores o pagadores de enriquecimientos netos o ingresos brutos
							de las siguientes actividades realizadas en el pais por personas naturales residentes, personas naturales no residentes
							personas jur&iacute;dicas domiciliadas y personas jur&iacute;dicas no domiciliadas y asimilada, a estas de acuerdo con los siguientes porcentajes.</td>
						</tr>
					</table>
				</div>
				<br />
				<table style="width: 100%;">
					<tr>
						<td style="text-align:center;">Nombre del Agente de Retenci&oacute;n<br><b><?php echo $this->datasis->traevalor('TITULO1'); ?></b></td>
						<td style="text-align:center;">Registro de informaci&oacute;n Fiscal<br><b><?php echo str_replace ('-','',$this->datasis->traevalor('RIF')); ?></b></td>
						<td style="text-align:center;">Per&iacute;odo de Imposici&oacute;n<br> A&ntilde;o: <b><?php echo $panio; ?></b> Mes: <b><?php echo $pmes; ?></b></td>
					</tr><tr>
						<td style="text-align:center;" colspan="3">Direcci&oacute;n Fiscal del Agente de Retenci&oacute;n<br><b style='font-size:0.9em'><?php echo $this->datasis->traevalor('TITULO2').' '.preg_replace('/[Rr][Ii][Ff] *:? *[VJPGvjpg][0-9\-]+/', ' ',$this->datasis->traevalor('TITULO3')); ?></b></td>
					</tr>
				</table>
				<br />

				<table style="width: 100%;">
					<tr>
						<td style="text-align:center;">Nombre del sujeto retenido<br><b><?php echo $nombre;  ?></b></td>
						<td style="text-align:center;">Registro de informaci&oacute;n Fiscal<br><b><?php echo $rif; ?></b></td>
					</tr><tr>
						<td style="text-align:center;" colspan="2">Direcci&oacute;n Fiscal del sujeto retenido<br><b style='font-size:0.9em'><?php echo $direc; ?></b></td>
					</tr>
				</table>
				<br />
			</td>
		</tr>
	</thead>
	<tr>
		<td>
			<table style='font-size:0.8em;'>
				<thead>
					<tr style="background:#FAFAFA;font-size:0.8em">
						<th>Fecha de Emisi&oacute;n</th>
						<th>N&#176; del Documento Factura</th>
						<th>N&#176; de control de documento</th>
						<!--<th>Total de la Compra</th>-->
						<th>C&oacute;digo y Concepto de la Retenci&oacute;n</th>
						<th>Monto de la base Imponible</th>
						<th>% de Retenci&oacute;n</th>
						<th>Sustraendo</th>
						<th>Monto del pago Objeto de Retenci&oacute;n</th>
					</tr>
				</thead><tbody>
<?php
			$reten=$i=0;
			$rowspan = ($mSQL_2->num_rows()>1)? 'rowspan="'.$mSQL_2->num_rows().'"':'';
			$detalle = $mSQL_2->result();
			foreach($detalle as $items){ $i++;
				$reten+=$items->monto;
				$sustraendo = $items->monto-round($items->base*$items->porcen/100,2);
?>
				<tr>
					<?php if($i==1){ ?>
					<td<?php echo ' '.$rowspan;?>><?php echo $ffecha;  ?></td>
					<td<?php echo ' '.$rowspan;?>><?php echo $serie;   ?></td>
					<td<?php echo ' '.$rowspan;?>><?php echo $nfiscal; ?></td>
					<!--<td style="text-align: right;"><?php echo nformat($totbruto);?></td>-->
					<?php } ?>
					<td><?php echo htmlspecialchars($items->concepto.'-'.$items->activida) ?></td>
					<td style="text-align: right;"><?php echo nformat($items->base);       ?></td>
					<td style="text-align: right;"><?php echo snformat($items->porcen);    ?></td>
					<td style="text-align: right;"><?php echo nformat($sustraendo);        ?></td>
					<td style="text-align: right;"><?php echo nformat($items->monto);      ?></td>
				</tr>
<?php		} while($i<4){ echo '<tr><td colspan="8">&nbsp;</td></tr>'; $i++; } ?>
				</tbody><tfoot style='border-top: 1px solid black;'>
					<tr>
						<td colspan='7' style="text-align:right;"><b>Totales</b>: </td>
						<td style="text-align: right;"><b style='font-size:1.1em'><?php echo nformat($reten); ?></b></td>
					</tr>
				</tfoot>
			</table>
		</td>
	</tr>
</table>
<br /><br />
<br /><br />
<br /><br />
<table style="width:100%;">
	<tr>
		<td align='left'  >__________________________<br><b>Agente de Retenci&oacute;n</b></td>
		<td align='center'>__________________________<br><b>Fecha de Entrega</b></td>
		<td align='right' >__________________________<br><b>Firma y sello del contribuyente</b></td>
	</tr>
</table>
<?php
$_hhtml=ob_get_contents();
ob_end_clean();
?>
<?php echo $_hhtml;
if(!$sfirma){ ?>
<br /><br />
<br /><br />
<?php
	echo $_hhtml;
}

$arch= 'images/sello.png';
if($sfirma && file_exists($arch)){ ?>
<div style='position: absolute;left:<?php echo ceil(rand(5,20))?>px;bottom:560px;transform:rotate(<?php echo ceil(rand(-9,9))?>deg);'>
	<img src="<?php echo $this->_direccion.'/'.$arch; ?>"  width="110" alt="firma">
</div>
<?php } ?>
</body>
</html>
