<?php
if(count($parametros) < 0) show_error('Faltan parametros');
$id=$parametros[0];

$sel=array('a.tipo','a.numero','a.fecha','a.tarjeta','a.tdebito','a.cheques','a.efectivo'
,'a.comision','a.islr','a.monto','a.envia','TRIM(a.bancoe) AS bancoe','a.tipoe','a.numeroe'
,'a.recibe','TRIM(a.bancor) AS bancor','a.tipor','a.numeror','CONCAT_WS(" ",TRIM(a.concepto),TRIM(a.concep2)) AS concepto'
,'TRIM(a.benefi) AS benefi','a.transac','b.numcuent AS bnumcuent','c.numcuent AS cnumcuent');
$this->db->select($sel);
$this->db->from('bcaj AS a');
$this->db->join('banc AS b','a.envia=b.codbanc' ,'left');
$this->db->join('banc AS c','a.recibe=c.codbanc','left');
$this->db->where('a.id'   , $id);
$this->db->where('a.tipo','DE');

$mSQL_1 = $this->db->get();

if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');

$row = $mSQL_1->row();

$tipo     = htmlspecialchars(trim($row->tipo));
$numero   = htmlspecialchars(trim($row->numero));
$hfecha    = dbdate_to_human($row->fecha);
$tarjeta  = $row->tarjeta;
$tdebito  = $row->tdebito;
$cheques  = $row->cheques;
$efectivo = $row->efectivo;
$comision = $row->comision;
$islr     = $row->islr;
$monto    = $row->monto;
$envia    = htmlspecialchars(trim($row->envia));
$bancoe   = htmlspecialchars(trim($row->bancoe));
$tipoe    = htmlspecialchars(trim($row->tipoe));
$numeroe  = htmlspecialchars(trim($row->numeroe));
$recibe   = $row->recibe;
$bancor   = htmlspecialchars(trim($row->bancor));
$tipor    = htmlspecialchars(trim($row->tipor));
$numeror  = htmlspecialchars(trim($row->numeror));
$concepto = htmlspecialchars(trim($row->concepto));
$benefi   = htmlspecialchars(trim($row->benefi));
$transac  = $row->transac;
$bnumcuent= htmlspecialchars(trim($row->bnumcuent));
$cnumcuent= htmlspecialchars(trim($row->cnumcuent));

//Detalle
$dbdeposito = $this->db->escape($row->numero);
$mSQL = '
SELECT a.deposito, a.cod_cli, MID(b.nombre,1,35) nombre, CONCAT(a.tipo_doc, a.numero) numero, a.num_ref cheque, MID(c.nomb_banc,1,15) banco, a.monto
FROM sfpa a 
JOIN scli b ON a.cod_cli = b.cliente
JOIN tban c ON a.banco = c.cod_banc
WHERE a.tipo = "CH" AND a.deposito='.$dbdeposito;

$mSQL_2 = $this->db->query($mSQL);
$detalle  = $mSQL_2->result();

?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Deposito <?php echo $numero ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
</head>
<body style="margin-left: 30px; margin-right: 30px;">

<?php $this->incluir('X_CINTILLO'); ?>

<div style="width: 100%; text-align:center;">
	<table  class="header" width='100%'>
		<tr>
			<td valign='bottom'><h1 style="text-align: left">COMPROBANTE DE DEPOSITO No. <?php echo $numero; ?></h1></td>
			<td valign='bottom'><h1 style="text-align: right">Fecha: <?php echo $hfecha; ?></h1></td>
		</tr>
	</table>
</div>
<table style="width: 100%; text-align:center;"><tr><td>
	<table align='center' style="width: 90%; font-size: 10pt;">
		<?php if($efectivo>0){ ?>
		<tr>
			<td style="text-align: left;"><b>Monto en Billetes y Monedas</b></td>
			<td style="text-align: right;" ><?php echo nformat($efectivo); ?></td>
		</tr>
		<?php } ?>
		<?php if($cheques>0){ ?>
		<tr>
			<td style="text-align: left;"><b>Monto en Cheques</b></td>
			<td style="text-align: right;" ><?php echo nformat($cheques); ?></td>
		</tr>
		<?php } ?>
		<?php if($tarjeta>0){ ?>
		<tr>
			<td style="text-align: left;"><b>Monto en Tarjeta de Cr&eacute;dito</b></td>
			<td style="text-align: right;" ><?php echo nformat($tarjeta); ?></td>
		</tr>
		<?php } ?>
		<?php if($tdebito>0){ ?>
		<tr>
			<td style="text-align: left;"><b>Monto en Tarjeta de D&eacute;bito</b></td>
			<td style="text-align: right;border-bottom-style:dotted;" ><?php echo nformat($tdebito); ?></td>
		</tr>
		<?php } ?>
		<tr style="border-bottom-style:solid;">
			<td style="text-align: left;"><b>Total dep&oacute;sitado</b></td>
			<td style="text-align: right;" ><b><?php echo nformat($efectivo+$cheques+$tarjeta+$tdebito); ?></b></td>
		</tr>
	</table>
</td>
<td valign='top'>
	<table align='center' style="width: 95%; font-size: 10pt;">
		<tr>
			<td colspan="2">MENOS DEDUCCIONES:</td>
		</tr>
		<?php if($tdebito+$tarjeta>0){ ?>
		<tr>
			<td  style="text-align: left;"><b>Por comisi&oacute;n de tarjetas</b></td>
			<td style="text-align: right;" ><?php echo nformat($comision); ?></td>
		</tr>
		<tr>
			<td style="text-align: left;"><b>Por retenci&oacute;n ISLR</b></td>
			<td style="text-align: right;border-bottom-style:dotted;" ><?php echo nformat($islr); ?></td>
		</tr>
		<tr style="font-size:1.5em;border-bottom-style:solid;">
			<td style="text-align: left;"><b>Total deducciones</b></td>
			<td style="text-align: right;" ><b><?php echo nformat($comision+$islr); ?></b></td>
		</tr>
		<tr>
			<td colspan="2">&nbsp;</td>
		</tr>
		<?php } ?>
	</table>
</td></tr></table>
<table  align='center' style="width: 95%; font-size: 14pt;border:1px solid #AFAFAF;">
	<tr>
		<td style="text-align:right;">Monto neto del deposito Bs. </td>
		<td style="text-align:left;"><b><?php echo nformat($monto); ?></b></td>
	</tr>
</table>
<BR>

<div style="width: 100%; text-align:center;">
	<table align='center' style="font-size: 8pt;width:95%;">
		<tr>
			<td>Caja que env&iacute;a:</td>
			<td><b><?php echo "${envia} ${bancoe}"; ?></b></td>
			<td>Egreso n&uacute;mero:</td>
			<td><b><?php echo "${tipoe}: ${numeroe}"; ?></b></td>
		</tr>
		<tr>
			<td>Banco que recibe:</td>
			<td><b><?php echo "${recibe} ${bancor} C.C.No.: ${cnumcuent}"; ?></b></td>
			<td>Ingreso n&uacute;mero:</td>
			<td><b><?php echo "${tipor}: ${numeror}"; ?></b></td>
		</tr>
		<tr>
			<td><b>Por concepto de:</b></td>
			<td colspan='3'><?php echo $concepto; ?></td>
		</tr>
	</table>
</div>
<br>
<!--div>
	<table width="100%" style="border-collapse: collapse;" >
		<tr>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom"><br><br><br>Recibido por:</td>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom">C.I.:        </td>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom">Fecha:       </td>
		</tr>
		<tr>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom"><br><br><br>Elaborado por:</td>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom">Autor&iacute;a:</td>
			<td style="text-align:center; border-style:solid; border-width:2px;font-size:8pt" valign="bottom">Autorizado por:</td>
		</tr>
	</table>
</div-->
<?php
if ( $mSQL_2->num_rows() > 0 ){
	//Abre la Tabla
?>
		<table width='95%' align='center' style="font-size: 9px;border: 1px solid #AFAFAF;">
			<tr class="<?php echo 'even_row'; ?>">
				<td style="text-align: center;">Cliente</td>
				<td style="text-align: center;">Nombre</td>
				<td style="text-align: center;">Documento</td>
				<td style="text-align: center;">Banco</td>
				<td style="text-align: center;">Nro Cheque</td>
				<td style="text-align: center;">Monto</td>
			</tr>
<?php
	$i = 0;
	foreach ($detalle as $sfpa){ 
	   $i++;
?>
				<tr class="<?php echo 'odd_row'; ?>">
					<td style="text-align: center;"><?php echo $sfpa->cod_cli; ?></td>
					<td style="text-align: left;"  ><?php echo $sfpa->nombre;  ?></td>
					<td style="text-align: center;"><?php echo $sfpa->numero;  ?></td>
					<td style="text-align: left;"  ><?php echo $sfpa->banco;   ?></td>
					<td style="text-align: center;"><?php echo $sfpa->cheque;  ?></td>
					<td style="text-align: right;" ><?php echo nformat($sfpa->monto); ?></td>
				</tr>
	<?php
	}
	echo '<tr class="even_row"><td></td><td></td><td></td><td></td><td style="text-align: right;">TOTAL</td><td style="text-align: right;"><stromg>'.nformat($cheques).'</strong></td></tr>'; 
	echo "</table>\n";
}
?>

</body>
</html>
