<?php if(count($parametros) < 1) show_error('Faltan parametros');
$id = $parametros[0];
$ncneg = false; //Indica si los montos de las NC los muestra negativos

if(isset($parametros[1]) && $parametros[1]=='S'){
	$sfirma=true;
}else{
	$sfirma=false;
}

$sel=array('a.emision','a.periodo','a.tipo_doc','a.fecha','a.numero','a.nfiscal','a.afecta', 'c.serie serie1','d.serie serie2'
,'a.clipro','TRIM(b.nombre) AS nombre','TRIM(b.nomfis) AS nomfis','a.rif','a.exento','CONCAT_WS(\' \',TRIM(b.direc1),b.direc2) AS direc'
,'a.tasa'    ,'a.general'  ,'a.geneimpu'
,'a.tasaadic','a.adicional','adicimpu'
,'a.tasaredu','a.reducida' ,'a.reduimpu'
,'a.stotal','a.impuesto','a.gtotal','a.reiva','a.nrocomp','a.transac',
'IF(c.transac IS NOT NULL,\'GSER\',\'SCST\') AS procede',
'COALESCE(d.reduiva,c.reduiva,a.reduiva) AS reduiva',
'COALESCE(d.crebamonto,c.rebamonto,a.rebamonto) AS rebamonto',
'COALESCE(d.fafecta,d.fecha,a.emision) AS fafecta');
$this->db->select($sel);
$this->db->from('riva AS a');
$this->db->join('sprv AS b','a.clipro=b.proveed');
$this->db->join('gser AS c','a.transac=c.transac','LEFT');
$this->db->join('scst AS d','a.transac=d.transac','LEFT');

$this->db->where('a.id' , $id);
$mSQL_1 = $this->db->get();

if ($mSQL_1->num_rows() == 0){ show_error('Retención no encontrada');}

$row = $mSQL_1->row();

$nrocomp   = htmlspecialchars(trim($row->nrocomp));
$emision   = dbdate_to_human($row->emision);
$periodo   = trim($row->periodo);
$tipo_doc  = trim($row->tipo_doc);
$transac   = $row->transac;
$fecha     = dbdate_to_human($row->fecha);
$nfiscal   = htmlspecialchars(trim($row->nfiscal));
$procede   = $row->procede;
$reduiva   = floatval($row->reduiva);
$rebamonto = floatval($row->rebamonto);
$ivas      = $this->datasis->ivaplica($row->fafecta);

$arr_per   = explode('-',$periodo);
if(count($arr_per) > 1){
	$panio= $arr_per[0];
	$pmes = $arr_per[1];
}else{
	$panio= substr($periodo,0,4);
	$pmes = substr($periodo,4,2);
}

$afecta = trim($row->afecta);
if(!empty($afecta)){
	$dbafecta = $this->db->escape($afecta);
	$dbclipro = $this->db->escape($row->clipro);
	$aafecta  = $this->datasis->dameval("SELECT TRIM(serie) AS serie FROM scst WHERE numero=${dbafecta} AND proveed=${dbclipro} AND tipo_doc='FC'");
	if(empty($aafecta)){
		$aafecta  = $this->datasis->dameval("SELECT TRIM(serie) AS serie FROM gser WHERE numero=${dbafecta} AND proveed=${dbclipro} AND tipo_doc='FC'");
	}

	if(!empty($aafecta)){
		$afecta = htmlspecialchars($aafecta);
	}
}else{
	$afecta    = '';
}

$clipro    = $this->us_ascii2html($row->clipro) ;
$nombre    = (empty($row->nomfis))? $this->us_ascii2html($row->nombre) : $this->us_ascii2html($row->nomfis);
$direc     = $this->us_ascii2html($row->direc);

//$numero    = trim($row->numero);
$nnumero   = trim($row->serie1.$row->serie2);
if(empty($nnumero)){
	$dbtipo_doc= $this->db->escape($tipo_doc);
	$dbproveed = $this->db->escape($clipro);
	$dbnumero  = $this->db->escape(trim($row->numero));
	$dbtransac = $this->db->escape($transac);
	$nnumero=$this->datasis->dameval("SELECT serie FROM sprm WHERE tipo_doc=${dbtipo_doc} AND transac=${dbtransac} AND cod_prv=${dbproveed} AND numero=${dbnumero}");
	if(empty($nnumero)){
		$nnumero=trim($row->numero);
	}
}
$numero    = htmlspecialchars($nnumero) ;

$rif       = htmlspecialchars(trim($row->rif));
$exento    = $row->exento   ;
$general   = $row->general  ;
$geneimpu  = $row->geneimpu ;
$adicional = $row->adicional;
$adicimpu  = $row->adicimpu ;
$reducida  = $row->reducida ;
$reduimpu  = $row->reduimpu ;
$stotal    = $row->stotal   ;
$impuesto  = $row->impuesto ;
$gtotal    = $row->gtotal   ;
$reiva     = $row->reiva    ;
$tipotra   = '01';

$tasa      = $row->tasa     ;
$tasaadic  = $row->tasaadic ;
$tasaredu  = $row->tasaredu ;

/*
$tasa      = $ivas['tasa'];
$tasaadic  = $ivas['sobretasa'];
$tasaredu  = $ivas['redutasa'];
*/

$prete     = round($reiva/($impuesto-$rebamonto),2);

if($ncneg && $tipo_doc=='NC'){
	$exento    = (-1)*$exento   ;
	$general   = (-1)*$general  ;
	$geneimpu  = (-1)*$geneimpu ;
	$adicional = (-1)*$adicional;
	$adicimpu  = (-1)*$adicimpu ;
	$reducida  = (-1)*$reducida ;
	$reduimpu  = (-1)*$reduimpu ;
	$stotal    = (-1)*$stotal   ;
	$impuesto  = (-1)*$impuesto ;
	$gtotal    = (-1)*$gtotal   ;
	$reiva     = (-1)*$reiva    ;
}

if($tipo_doc=='FC'){
	$tipotra   = '01';
}elseif($tipo_doc=='ND'){
	$tipotra   = '02';
}elseif($tipo_doc=='NC'){
	$tipotra   = '03';
}
$subject = 'IVA/'.$tipo_doc.'/'.$row->nrocomp.'/'.abs($reiva).'/'.$row->periodo.'/'.$row->emision;
?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Comprobante de retenci&oacute;n de IVA <?php echo $numero ?></title>
<link rel="STYLESHEET" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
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
								<td><h1 style="text-align: left;font-size:1.2em" >COMPROBANTE DE RETENCI&Oacute;N DEL IMPUESTO AL VALOR AGREGADO</h1></td>
								<td align='right' style='font-size:1.2em"'>N&uacute;mero: <b><?php echo str_replace('-','',$periodo).$nrocomp ?></b>&nbsp;&nbsp;&nbsp;&nbsp;Fecha de Emisi&oacute;n: <b><?php echo $emision; ?></b></td>
						   </tr>
						</table>
						<table style="width: 100%;">
							<tr>
								<td style='text-align:justify;font-size:0.8em'>Decreto con Rango, Valor y Fuerza de Ley de Reforma de la Ley de Impuestos al valor agregado No. 1.436 del 17 de Noviembre de 2014
								Este comprobante se emite seg&uacute;n lo establecido en el Art&iacute;culo No.16 de la Providencia Administrativa SNAT/2015/0049 de fecha 14/07/2015
								Publicada en Gaceta Oficial No. 40.720 de fecha 10 de Agosto de 2015.<br>
								(Ley IVA - Art. 11: La Administraci&oacute;n Tributaria podr&aacute; designar como responsables del pago del impuesto, en calidad de agentes de
								retenci&oacute;n, a quienes por sus funciones p&uacute;blicas o por raz&oacute;n de sus actividades privadas
								intervengan en operaciones gravadas con el impuesto establecido en esta Ley.)"</td>
							</tr>
						</table>
				   </div>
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
				<table style='font-size:0.9em;'>
					<thead>
						<tr style="background:#FAFAFA;font-size:0.8em">
							<th>Fecha de la Factura ND/NC</th>
							<th>N&#176; De Documento Factura ND/NC</th>
							<th>N&#176; Control del Documento</th>
							<th>Tipo de Operac</th>
							<th>N&#176; de Factura Afectada</th>
							<th>Total Compra con IVA</th>
							<th>Compras Exentas &oacute; sin derecho a Cr&eacute;edito Fiscal</th>
							<th>Base Imponible</th>
							<th>Alicuota %</th>
							<th>Impuesto I.V.A. </th>
							<!--<th>% de Retenci&oacute;n</th>-->
							<th>I.V.A. Retenido</th>
						</tr>
					</thead><tbody>
						<tr>
							<td rowspan="3"><?php echo $fecha;   ?></td>
							<td rowspan="3"><?php echo $numero;  ?></td>
							<td rowspan="3"><?php echo $nfiscal; ?></td>
							<td rowspan="3" style="text-align: center;"><?php echo $tipotra; ?></td>
							<td rowspan="3"><?php echo $afecta;  ?></td>
							<td rowspan="3" style="text-align: right;"><?php echo nformat($gtotal-$rebamonto);    ?></td>
							<td rowspan="3" style="text-align: right;"><?php echo nformat($exento);    ?></td>

							<td style="text-align: right;"><?php echo  nformat($reducida); ?></td>
							<td style="text-align: right;"><?php echo snformat($tasaredu); ?></td>
							<td style="text-align: right;"><?php echo  nformat($reduimpu); ?></td>

							<!--<td rowspan="3" style="text-align: right;"><?php echo nformat($prete*100); ?></td>-->
							<td rowspan="3" style="text-align: right;"><?php echo nformat($reiva);     ?></td>
						</tr><tr>
							<td style="text-align: right;"><?php echo  nformat($general);             ?></td>
							<td style="text-align: right;"><?php echo snformat($tasa-$reduiva);       ?></td>
							<td style="text-align: right;"><?php echo  nformat($geneimpu-$rebamonto); ?></td>
						</tr><tr>
							<td style="text-align: right;"><?php echo  nformat($adicional);  ?></td>
							<td style="text-align: right;"><?php echo snformat($tasaadic);   ?></td>
							<td style="text-align: right;"><?php echo  nformat($adicimpu);   ?></td>
						</tr>
					</tbody><tfoot style='border-top: 1px solid black;'>
						<tr>
							<td colspan='5' style="text-align:right;"><b>Totales:</b></td>
							<td style="text-align: right;"><?php echo nformat($gtotal-$rebamonto);   ?></td>
							<td style="text-align: right;"><?php echo nformat($exento);   ?></td>
							<td style="text-align: right;"><?php echo nformat($general+$adicional+$reducida);  ?></td>
							<td style="text-align: right;"></td>
							<td style="text-align: right;"><?php echo nformat($geneimpu+$adicimpu+$reduimpu-$rebamonto); ?></td>
							<!--<td style="text-align: right;"></td>-->
							<td style="text-align: right;"><b style='font-size:1.2em'><?php echo nformat($reiva); ?></b></td>
						</tr>
					</tfoot>
				</table>
			</td>
		</tr>
</table>
<?php
$arch= 'images/sello.png';
if($sfirma && file_exists($arch)){ ?>
<div style='position: absolute;left:<?php echo ceil(rand(5,20))?>px;bottom:550px;transform:rotate(<?php echo ceil(rand(-9,9))?>deg);'>
	<img src="<?php echo $this->_direccion.'/'.$arch; ?>"  width="110" alt="firma">
</div>
<?php } ?>
<br /><br />
<br /><br />
<br /><br />
<table style="width: 100%;">
	<tr>
		<td align='left'  >___________________________<br><b>Agente de Retenci&oacute;n</b></td>
		<td align='center'>___________________________<br><b>Fecha de Entrega</b></td>
		<td align='right' >___________________________<br><b>Firma y sello del contribuyente</b></td>
	</tr>
</table>
<?php
$_hhtml=ob_get_contents();
ob_end_clean();

echo $_hhtml;
if(!$sfirma){ ?>
<br /><br />
<br /><br />
<?php
	echo $_hhtml;
} ?>
</body>
</html>
