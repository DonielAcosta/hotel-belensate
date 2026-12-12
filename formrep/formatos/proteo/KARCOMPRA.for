<?php
if(count($parametros)==0) show_error('Faltan parametros ');
$id  = $parametros[0];
$dbid= $this->db->escape($id);

$idcodigo=(isset($parametros[1]))? $parametros[1]: '';

//ENCABEZADO
$moneda = $this->datasis->traevalor('MONEDA');
$mSQL_1 = $this->db->query("SELECT
a.tipo_doc,a.numero,a.fecha,a.vence,a.control,a.actuali,a.depo,a.proveed,b.nombre,TRIM(b.nomfis) AS nomfis,a.montotot,a.montoiva,a.montonet,a.peso, a.transac,
if(a.actuali>=a.fecha,'CARGADA','PENDIENTE') cargada, a.control, a.cexento, a.cgenera, a.creduci, a.cadicio, a.cimpuesto, a.ctotal, a.reten, a.reteiva, a.cstotal,
observa1,observa2,observa3,a.recep,a.reduiva,a.rebamonto,a.crebamonto
FROM scst AS a
JOIN sprv AS b ON a.proveed=b.proveed
WHERE a.id=${dbid}");
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha    =dbdate_to_human($row->fecha);
$numero   =$row->numero;
$control  =$row->control;
$depo     =trim($row->depo);
$proveed  =$this->us_ascii2html($row->proveed);
$nombre   =(empty($row->nomfis))? $this->us_ascii2html(trim($row->nombre)) : $this->us_ascii2html($row->nomfis);
$montotot =$row->montotot;
$montoiva =$row->montoiva;
$montonet =$row->montonet;
$peso     =$row->peso;
$speso    =snformat($row->peso);
$cargada  =$row->cargada;
$control  =$row->control;
$recep    =$row->recep;
$vence    =dbdate_to_human($row->vence);
$actuali  =dbdate_to_human($row->actuali);
$observa  =$this->us_ascii2html(trim($row->observa1).' '.trim($row->observa2).' '.trim($row->observa3));

$cexento   =$row->cexento;
$cgenera   =$row->cgenera;
$creduci   =$row->creduci;
$cadicio   =$row->cadicio;
$cimpuesto =$row->cimpuesto;
$ctotal    =$row->ctotal;
$reten     =$row->reten;
$reteiva   =$row->reteiva;
$cstotal   =$row->cstotal;
$crebamonto=$row->crebamonto;

$crecep='';
if($cargada=='CARGADA'){
	$crecep=' Recepcionada: <b>'.dbdate_to_human($recep).'</b>';
}

$reten = $this->datasis->dameval("SELECT SUM(monto) FROM sprm WHERE cod_prv='RETEN' AND transac=".$row->transac)+0;

if($row->tipo_doc=='FC'){
	$tit1 = 'Compra';
}elseif($row->tipo_doc=='NC'){
	$tit1 = 'Nota de Cr&eacute;dito';
}elseif($row->tipo_doc=='NE'){
	$tit1 = 'Nota de Entrega';
}else{
	$tit1 = 'Documento';
}
$rowspan=7;
$dbcontrol=$this->db->escape($control);
//ARTICULOS
if($row->tipo_doc=='FC'){
	$canaent = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM itscst AS a JOIN scst AS b ON a.nentrega=b.control WHERE a.control=${dbcontrol}"));
	$mSQL_2 = $this->db->query("SELECT a.numero,a.codigo,a.descrip,a.cantidad,a.costo,a.importe, a.precio2,
	a.devcant , b.serie AS nentrega, IF(a.costo>=a.precio2,'===>>','') AS alerta,a.tipo, c.id
	FROM itscst AS a
	LEFT JOIN scst   AS b ON a.nentrega=b.control
	LEFT JOIN sinv   AS c ON a.codigo=c.codigo
	WHERE a.control=${dbcontrol} ORDER BY a.posicion");
}else{
	$canaent=0;
	$mSQL_2 = $this->db->query("SELECT a.numero,a.codigo,a.descrip,a.cantidad,a.costo,a.importe, a.precio2,
	a.devcant , NULL AS nentrega, IF(a.costo>=a.precio2,'==>>','') AS alerta,a.tipo, c.id
	FROM itscst AS a
	LEFT JOIN sinv   AS c ON a.codigo=c.codigo
	WHERE a.control=${dbcontrol} ORDER BY a.posicion");
}

if($canaent>0){
	$rowspan = 8;
}else{
	$rowspan = 7;
}

$detalle =$mSQL_2->result();

//ENCABEZADO PRINCIPAL
$encabeza = '
<div class="page" style="font-size: 7pt">
	<table style="width:100%;font-size:7pt;" class="header">
		<tr>
			<td valign=\'bottom\'><h1 style="text-align: left">'.$tit1.' '.$cargada.'</h1></td>
			<td valign=\'bottom\'><h1 style="text-align: right">N&uacute;mero: '.$numero.'</h1></td>
		</tr>
	</table>
</div>
';
// ENCABEZADO PRIMERA PAGINA
$encabeza1p = '
<table style="width: 100%; font-size: 8pt;">
	<tr>
		<td>Fecha: <b>'.$fecha.'</b> '.$crecep.' Actualizado: <b>'.$actuali.'</b> Vencimiento: <b>'.$vence.'</b></td>
		<td style="text-align: right;">Almac&eacute;n: <b>'.$depo.'</b></td>
	</tr><tr>
		<td>Proveedor: <b>('.$proveed.') '.$nombre.'</b></td>
		<td style="text-align: right;">Peso: <b>'.$speso.'</b></td>
	</tr><tr>
		<td colspan=\'2\'>Observaci&oacute;n: <b>'.$observa.'</b></td>
	</tr>
</table>
';

$encatabla = '
<tr style="border:1px solid;background:#EEEEEE;">
	<th>C&oacute;digo</th>
	<th>Descripci&oacute;n</th>
	<th>Cantidad</th>
	<th>Faltante</th>
	<th>Costo</th>
	<th>Asignado</th>';
if($canaent>0){
	$encatabla .= '<th>N.Entrega</th>';
}
$encatabla .=    '<th>Importe</th>
			</tr>';

?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title><?php echo $tit1.' '.$numero; ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
</head>
<body>
<div id="body">

<table style="width: 100%;">
	<thead><tr>
		<td><?php echo $encabeza.' '.$encabeza1p ?></td>
	</tr></thead>
	<tr>
		<td><div id="content"><div class="page" style="font-size: 7pt">
			<table class="change_order_items">
				<thead><?php echo $encatabla ?></thead>
				<tbody>
<?php
$mod=false;
$i=0;
$pagina = 0 ;
foreach ($detalle as $items){ $i++; ?>
				<tr <?php echo ($items->id==$idcodigo)? 'style="background-color:#FFFF00"' : ((!$mod)? 'class="even_row"' : 'class="odd_row"'); ?>>
					<td style="text-align:left"><?php echo $this->us_ascii2html($items->codigo) ?></td>
					<td><?php echo $this->us_ascii2html($items->descrip) ?></td>
					<td style="text-align: center"><?php
						if(!empty($items->nentrega)){
	   						$color='#95ACFE';
							echo 'N.E. ';
						}else{
							$color='black';
						}
						echo '<span style="color:'.$color.'">'.snformat($items->cantidad,2).'<span>';
					?></td>
					<td style="text-align: center"><?php echo snformat($items->devcant,2); ?></td>
					<td style="text-align: right;"><?php echo nformat($items->costo).$moneda  ?></td>
					<td style="text-align: right;"><?php echo (substr($items->tipo,0,1)!='S')?"<b>".$items->alerta."</b>".nformat($items->precio2):'--'; ?></td>
					<?php if($canaent>0){ ?>
						<td style="text-align: right;"><?php echo  $items->nentrega;   ?></td>
					<?php } ?>
					<td style="text-align: right;"><?php echo  nformat($items->importe).$moneda;   ?></td>
				</tr>
<?php
	$mod = ! $mod;
}
?>
			</tbody>
			<tfoot style='border:1px solid;background:#EEEEEE;'>
			<tr><td colspan="<?php echo $rowspan; ?>">
				<table width="100%">
					<tr>
						<td rowspan='3'>
							<table style='font-size:0.8em'>
								<tr>
									<td style="text-align:left;">Ret. IVA:</td>
									<td class="change_order_total_col"><b><?php echo  nformat($reteiva).$moneda?></b></td>
									<td style="text-align:left;">Ret. ISLR:</td>
									<td class="change_order_total_col"><b><?php echo  nformat($reten).$moneda?></b></td>
								</tr><tr>
									<td style="text-align:left;">Exento CxP:</td>
									<td class="change_order_total_col"><b><?php echo  nformat($cexento).$moneda?></b></td>
									<td style="text-align:left;">Base CxP:</td>
									<td class="change_order_total_col"><b><?php echo  nformat($cstotal).$moneda?></b></td>
								</tr><tr>
									<td style="text-align:left;">Impuesto CxP:</td>
									<td class="change_order_total_col"><b><?php echo  nformat($cimpuesto).$moneda?></b></td>
									<td style="text-align:left;">Total CxP</td>
									<td class="change_order_total_col"><b><?php echo  nformat($ctotal).$moneda?></b></td>
								</tr><tr>
									<td style="text-align:left;">Desc.Aprovechar</td>
									<td class="change_order_total_col"><b><?php echo  nformat($ctotal-$montonet).$moneda?></b></td>
									<td style="text-align:left;">Neto CxP</td>
									<td class="change_order_total_col"><b><?php echo  nformat($ctotal-$reteiva-$reten).$moneda?></b></td>
								</tr>
							</table>
						</td>
						<td style="text-align: right;">Sub-Total:</td>
						<td class="change_order_total_col"><b><?php echo  nformat($montotot).$moneda?></b></td>
					</tr><tr>
						<td style="text-align: right;">Impuesto:</td>
						<td class="change_order_total_col"><b><?php echo  nformat($montoiva).$moneda ?></b></td>
					</tr><tr>
						<td style="text-align: right;"><b>Total:</b></td>
						<td class="change_order_total_col"><b><?php echo  nformat($montonet).$moneda ?></b></td>
					</tr>
				</table>
			</td></tr>
			</tfoot>
			</table>
			</div>
		</div></td>
	</tr>
</table>

</div>
</body>
</html>
