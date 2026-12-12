<?php
$mdev = false; //Muestra las devoluciones detalladas

if(count($parametros)==0) show_error('Faltan parametros ');
$numero=$parametros[0];
$dbnumero=$this->db->escape($numero);
$mSQL=$this->db->query("SELECT a.tipo, a.fecha,a.cajero,b.nombre, a.caja,a.recibido, a.ingreso,a.observa, a.usuario, c.us_nombre AS usrnombre
	FROM rcaj AS a
	JOIN scaj AS b  ON a.cajero=b.cajero
	LEFT JOIN usuario AS c ON a.usuario=c.us_codigo
	WHERE a.numero=${dbnumero}");
$row = $mSQL->row();

$fecha    = dbdate_to_human($row->fecha);
$cajero   = $row->cajero;
$caja     = $row->caja;
$observa  = $row->observa;
$usuario  = $row->usuario;
$scajdes  = $row->nombre;
$usrnombre= $row->usrnombre;

$tasadia = $this->datasis->dameval("SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$row->fecha'");

$titulo= $this->datasis->traevalor('TITULO1');

if($mdev){
	$this->db->select(array('a.numero','a.nombre','a.totalg',));
	$this->db->from('sfac AS a');
	$this->db->where('a.cajero',$row->cajero);
	$this->db->where('a.fecha',$row->fecha);
	$this->db->where('a.tipo_doc','D');
	$qdev = $this->db->get();
}

$dbcajero = $this->db->escape($cajero);
$rowval  = $this->datasis->damerow("SELECT COUNT(*) AS cana, SUM(monto) AS monto FROM sfpa WHERE cierre=${dbnumero} AND cobrador=${dbcajero} AND tipo='RP'");
if(!empty($rowval)){
	$rpsum = floatval($rowval['monto']);
	$rpcan = intval($rowval['cana']);
}else{
	$rpsum = $rpcan = 0;
}

$dbfecha = $this->db->escape($row->fecha);
$rowval  = $this->datasis->damerow("SELECT COUNT(*) AS cana, SUM(IF(MID(numero,1,1)='D',-1,1)*totalg) AS monto FROM sfac WHERE fecha=${dbfecha} AND cajero=${dbcajero} AND tipo_doc='X'");
if(!empty($rowval)){
	$ansum = floatval($rowval['monto']);
	$ancan = intval($rowval['cana']);
}else{
	$ansum = $ancan = 0;
}

$dbfecha = $this->db->escape($row->fecha);
$rowval  = $this->datasis->damerow("SELECT COUNT(*) AS cana, SUM(totalg) AS monto FROM sfac WHERE fecha=${dbfecha} AND cajero=${dbcajero} AND tipo_doc='D'");
if(!empty($rowval)){
	$dvsum = floatval($rowval['monto']);
	$dvcan = intval($rowval['cana']);
}else{
	$dvsum = $dvcan = 0;
}
?>
<html>
<head>
<title>Arqueo de Caja<?php echo $numero ?></title>
<link rel="STYLESHEET" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" />
</head>
<body>
<script type="text/php">

if ( isset($pdf) ) {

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

	$text = "PP {PAGE_NUM} de {PAGE_COUNT}";

	// Center the text
	$width = Font_Metrics::get_text_width("PP 1 de 2", $font, $size);
	$pdf->page_text($w / 2 - $width / 2, $y, $text, $font, $size, $color);
}
</script>
<div id="body">
	<table style="width: 100%;">
		<thead>
			<tr>
				<td><div id="section_header">
						<table style="width: 100%;" class="header">
							<tr>
								<td width=140 rowspan="2"><img src="<?php echo $this->_direccion.'/images/logo.jpg'; ?>" width="127" alt="Logo"></td>
								<td><h1 style="text-align: left"><?php echo $titulo; ?></h1></td>
							</tr>
							<tr>
								<td>
									<div class="page" style="font-size: 7pt">
										<?php echo $this->datasis->traevalor('TITULO2').' '.$this->datasis->traevalor('TITULO3'); ?> <br>
										RIF: <?php echo $this->datasis->traevalor('RIF'); ?>
									</div>
								</td>
							</tr>
						</table>
					</div>
					<div class="page" style="font-size: 7pt">
						<table style="width: 100%;margin: auto;background: #285D91;" class="header">
							<tr>
								<td><h1 style="text-align: center;color: #FFFFFF;">Cierre definitivo de caja </h1></td>
								<td><h1 style="text-align: center;color: #FFFFFF;">N&uacute;mero: <?php echo $numero ?></h1></td>
							</tr>
						</table>
						<table style="width: 100%; font-size: 10pt;">
							<tr>
								<td>Caja:<strong><?php echo $caja;    ?></strong></td>
								<td>Fecha: <strong><?php echo $fecha; ?></strong></td>
							</tr>
							<tr>
								<td>Cajero: <strong><?php echo $cajero; ?></strong></td>
								<td>Nombre: <strong><?php echo $scajdes; ?></strong></td>
							</tr>
						</table>
					</div>
				</td>
			</tr>
		</thead>
		<tr>
			<td>
				<div id="content">
					<div class="page" style="font-size: 10pt">
					<?php
					$mSQLs=$titulo=$pos=array();
					if(stripos($this->uri->uri_string(), 'html')>0){
						$mSQLs[]="SELECT a.tipo, b.nombre,a.recibido, a.sistema, a.diferencia, b.moneda
						 FROM itrcaj AS a
						 JOIN tarjeta AS b ON a.tipo=b.tipo
						 WHERE a.numero=${dbnumero} AND cierre='N'";
					   $titulo[]='Seg&uacute;n Pre-cierre';
					   $pos[]   ='pre';
					}

					$mSQLs[]="SELECT a.tipo, b.nombre,a.recibido, a.sistema, a.diferencia, b.moneda
						 FROM itrcaj AS a
						 JOIN tarjeta AS b ON a.tipo=b.tipo
						 WHERE a.numero=${dbnumero} AND cierre='S'";
					$titulo[]='Seg&uacute;n Cierre';
					$pos[]   ='cie';

					foreach($mSQLs as $id=>$mSQL){
						$recibido = $ingreso =0;
						$itpos    = $pos[$id];
						$qquery = $this->db->query($mSQL);
						if($qquery->num_rows() > 0){
					?>
						<table class="change_order_items">
							<thead>
								 <tr>
									<th colspan='5' style='background: #285D91;color: #FFFFFF;font-size: 16px;'><?php echo $titulo[$id]; ?></th>
								 </tr>
								<tr>
									<th style="font-size: 12px;background: #77D877;">Forma de pago</th>
								    <th style="font-size: 12px;background: #77D877;">Moneda</th>
									<th style="font-size: 12px;background: #77D877;">Monto recibido</th>
									<th style="font-size: 12px;background: #77D877;">Monto sistema</th>
									<th style="font-size: 12px;background: #77D877;">Diferencia</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($qquery->result() as $i=>$rrow){
								   if($rrow->moneda!='USD'){
									$class=($i%2) ? 'even_row' :  'odd_row';
									echo "<tr class='$class'  style='font-size: 10pt' >";
									echo '<td>('.$rrow->tipo.') '.$rrow->nombre.'</td>';
								    echo '<td>'.$rrow->moneda.'</td>';
									echo '<td style="text-align: right">'.nformat($rrow->recibido).'</td>';
									echo '<td style="text-align: right;color: #D9A35D">'.nformat($rrow->sistema).'</td>';
									echo '<td style="text-align: right;color: red;">'.nformat($rrow->recibido-$rrow->sistema).'</td>';
									echo '</tr>';
									$recibido +=$rrow->recibido;
									$ingreso +=$rrow->sistema;
								   }
								}
								?>
							</tbody>
							<tfoot>
								<tr>
								   <td style="font-size: 11px;text-align: right;background: #D9D9D9;color: #253C54;" ><b>Totales BS</b></td>
								    <td style="font-size: 11px;text-align: right;background: #D9D9D9;color: #253C54;" > </td>
									<td style="text-align: right; font-size: 11px;background: #D9D9D9;color: #253C54;" class="change_order_total_col"><b><?php echo nformat($recibido); ?></b></td>
								    <?php $recibidobs=$recibido; ?>
									<td style="text-align: right; font-size: 11px;background: #D9D9D9;color: #253C54;" class="change_order_total_col"><b><?php echo nformat($ingreso); ?></b></td>
								    <?php $ingresobs=$ingreso; ?>
									<td style="text-align: right; font-size: 11px;background: #D9D9D9;color: #253C54;" class="change_order_total_col"><b><?php echo nformat($recibido-$ingreso); ?></b></td>
								    <?php $restabs=$recibido-$ingreso; ?>
								</tr>
							   <tr><td><br></td></tr>
							   <?php
						   		foreach ($qquery->result() as $i=>$rrow){
								   if($rrow->moneda=='USD'){
									$class=($i%2) ? 'even_row' :  'odd_row';
									echo "<tr class='$class'  style='font-size: 10pt' >";
									echo '<td style="border: 1px outset #000000;">('.$rrow->tipo.') '.$rrow->nombre.'</td>';
								    echo '<td style="border: 1px outset #000000;">'.$rrow->moneda.'</td>';
									echo '<td style="text-align: right;border: 1px outset #000000;">'.nformat($rrow->recibido).'</td>';
									echo '<td style="text-align: right;border: 1px outset #000000;">'.nformat($rrow->sistema).'</td>';
									echo '<td style="text-align: right;border: 1px outset #000000;color: red;">'.nformat($rrow->recibido-$rrow->sistema).'</td>';
									echo '</tr>';
									$recibido +=$rrow->recibido;
									$ingreso +=$rrow->sistema;
								   }
								}
						   		?>
							   <tr>
								   <td style="font-size: 11px;text-align: right;background: #D9D9D9;color: #253C54;" ><b>Equivalente BS</b></td>
								    <td style="font-size: 11px;text-align: right;background: #D9D9D9;color: #253C54;" > </td>
									<td style="text-align: right; font-size: 11px;background: #D9D9D9;color: #253C54;" class="change_order_total_col"><b><?php echo nformat(($rrow->recibido)*$tasadia); ?></b></td>
									<td style="text-align: right; font-size: 11px;background: #D9D9D9;color: #253C54;" class="change_order_total_col"><b><?php echo nformat(($rrow->sistema)*$tasadia); ?></b></td>
									<td style="text-align: right; font-size: 11px;background: #D9D9D9;color: #253C54;" class="change_order_total_col"><b><?php echo nformat(($rrow->recibido-$rrow->sistema)*$tasadia); ?></b></td>
								</tr>
							   <tr><td><br></td></tr>
							    <tr>
								   <td style="font-size: 12px;text-align: right;background: #E3E387;color: #000000;" ><b>Total Geneal</b></td>
								    <td style="font-size: 12px;text-align: right;background: #E3E387;color: #000000;" > </td>
									<td style="text-align: right; font-size: 12px;background: #E3E387;color: #000000;" class="change_order_total_col"><b><?php echo nformat((($rrow->recibido)*$tasadia)+$recibidobs); ?></b></td>
									<td style="text-align: right; font-size: 12px;background: #E3E387;color: #000000;" class="change_order_total_col"><b><?php echo nformat((($rrow->sistema)*$tasadia)+$ingresobs); ?></b></td>
									<td style="text-align: right; font-size: 12px;background: #E3E387;color: #000000;" class="change_order_total_col"><b><?php echo nformat((($rrow->recibido-$rrow->sistema)*$tasadia)+$restabs); ?></b></td>
								</tr>
							    <tr><td><br></td></tr>
								<?php
								if($itpos='cie'){
									if($rpsum>0){ ?>
								<tr>
									<td style="font-size: 14px;text-align: right;" >RET. IVA PENDIENTE</td>
									<td style="text-align: right; font-size: 14px;" class="change_order_total_col"></td>
									<td style="text-align: right; font-size: 14px;color:#646464" class="change_order_total_col"> (<?php echo $rpcan ?>) <b><?php echo nformat($rpsum); ?></b></td>
									<td style="text-align: right; font-size: 14px;" class="change_order_total_col"></td>
								</tr>
								<?php } if($ansum>0){ ?>
								<tr>
									<td style="font-size: 14px;text-align: right;" >DOC. ANULADOS</td>
									<td style="text-align: right; font-size: 14px;" class="change_order_total_col"></td>
									<td style="text-align: right; font-size: 14px;color:#646464" class="change_order_total_col">(<?php echo $ancan ?>) <b><?php echo nformat($ansum); ?></b></td>
									<td style="text-align: right; font-size: 14px;" class="change_order_total_col"></td>
								</tr>
								<?php } if($ansum>0){ ?>
								<tr>
									<td style="font-size: 14px;text-align: right;" >DEVOLUCIONES</td>
									<td style="text-align: right; font-size: 14px;" class="change_order_total_col"></td>
									<td style="text-align: right; font-size: 14px;color:#646464" class="change_order_total_col">(<?php echo $dvcan ?>) <b><?php echo nformat($dvsum); ?></b></td>
									<td style="text-align: right; font-size: 14px;" class="change_order_total_col"></td>
								</tr>
								<?php
									}
								}
								?>
							</tfoot>
						</table>
					<?php
						}
					}
					?>
					</div>
				</div>
			</td>
		</tr>
	</table>

	<?php
	if($mdev){
		if($qdev->num_rows() > 0){ ?>
	<div class="page" style="font-size: 14pt">
	<table class="change_order_items">
		<thead>
		<tr>
			<th colspan='3'><h1>Devoluciones</h1></th>
		</tr>
		<tr>
			<th style="font-size: 16px;">N&uacute;mero</th>
			<th style="font-size: 16px;">Nombre</th>
			<th style="font-size: 16px;">Monto</th>
		</tr>
		</thead>
		<tbody>
			<?php
			$total=0;
			foreach ($qdev->result() as $i=>$rrow){
				$class=($i%2) ? 'even_row' :  'odd_row';
				echo "<tr class='$class'  style='font-size: 12pt' >";
				echo '<td>'.$rrow->numero.'</td>';
				echo '<td style="text-align: left">'.$rrow->nombre.'</td>';
				echo '<td style="text-align: right">'.nformat($rrow->totalg).'</td>';
				echo '</tr>';
				$total +=$rrow->totalg;
			}
			?>
		</tbody>
		<tfoot>
		<tr>
			<td></td>
			<td style="text-align: right; font-size: 16px;"><b>TOTAL:</b></td>
			<td style="text-align: right; font-size: 16px;" class="change_order_total_col"><b><?php echo nformat($total) ?></b></</td>
		</tr>
		</tfoot>
	</table>
	</div>
   <?php }
   } ?>
   	<table width="100%">
		<tr>
			<td style="text-align:left; border-style:solid;font-size:0.8em" valign="bottom" colspan="2"><b>Observaciones:</b><br><br></td>
		</tr>
		<tr style="height:30px">
			<td style="text-align:center; border-style:solid;width:30%;font-size:0.8em" valign="bottom"><br><br><br><b>Entregado por:</b> <?php echo ucwords(strtolower($scajdes)); ?></td>
			<td style="text-align:center; border-style:solid;width:30%;font-size:0.8em" valign="bottom"><b>Recibido por:</b> <?php echo ucwords(strtolower($usrnombre)); ?></td>
		</tr>
	</table>
</div>
</body>
</html>
