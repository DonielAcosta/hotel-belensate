<?php
//Recibe parámetros
if(count($parametros) < 0) show_error('Faltan parametros');
$id=$parametros[0];
$t=$parametros[2]; # Variable amortizacion solo pendiente o no

//Ubica campos de tabla maestra
$sel=array('a.numero','a.fecha','a.cod_cli','a.nombre AS cliente','a.rifci','CONCAT_WS(\'\',TRIM(b.dire11),b.dire12) AS direc'
,'b.ciudad1 AS ciudad','c.nombre AS zona','b.telefono','d.codigo AS codigoa','d.descrip','a.anho','a.color','a.factura');
$this->db->select($sel);
$this->db->from('fpcm AS a');
$this->db->join('scli AS b','a.cod_cli=b.cliente' ,'left');
$this->db->join('zona AS c','b.zona=c.codigo' ,'left');
$this->db->join('sinv AS d','a.codigoa=d.codigo' ,'left');
$this->db->join('vend AS e','a.vend=e.vendedor' ,'left');
$this->db->where('a.id', $id);
$mSQL_1 = $this->db->get();
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

//Variables del query
$numero		= htmlspecialchars(trim($row->numero));
$hfecha		= dbdate_to_human($row->fecha);
$cod_cli	= $this->us_ascii2html($row->cod_cli);
$cliente	= $this->us_ascii2html($row->cliente);
$rifci		= $this->us_ascii2html($row->rifci);
$telef		= $this->us_ascii2html($row->telefono);
$ciudad		= $this->us_ascii2html($row->ciudad);
$direc		= $this->us_ascii2html($row->direc);
$codigoa	= $this->us_ascii2html($row->codigoa);
$descrip	= $this->us_ascii2html($row->descrip);
$anho		= trim($row->anho);
$color		= $this->us_ascii2html($row->color);
$factura	= $this->us_ascii2html($row->factura);

//Obtiene datos de la tabla detalle
if (!empty($factura)) {
if ($t == 'T') {
	$sel=array('*');
	$this->db->select($sel);
	$this->db->from('itfpcm');
	$this->db->where('numero', $numero);
	$this->db->order_by('nrocuota', 'ASC');
	$mSQL_2 = $this->db->get();
} else {
	$sel = array('a.*');
	$this->db->select($sel, FALSE);
	$this->db->from('itfpcm a');
	$this->db->join('fpcm b', 'a.numero = b.numero');
	$this->db->join('smov c', "c.observa1 LIKE CONCAT(a.nrocuota, '/%', TRIM(b.factura), '%')", 'left');
	$this->db->where('a.numero', $numero);
	$this->db->group_by(array('a.numero', 'a.nrocuota'));
	$this->db->having('(MAX(c.monto) - MAX(c.abonos)) !=', 0, FALSE);
	$this->db->order_by('a.nrocuota', 'ASC');
	$mSQL_2 = $this->db->get();
}
}else{
    $sel=array('*');
	$this->db->select($sel);
	$this->db->from('itfpcm');
	$this->db->where('numero', $numero);
	$this->db->order_by('nrocuota', 'ASC');
	$mSQL_2 = $this->db->get();
}
//HTLM ?>
<html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Propuesta Comercial <?php echo $numero ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >

<style> 
	hr { 
		width: 100%; /* Ajusta el ancho de la línea */ 
		height: 1px; /* Define el grosor de la línea */ 
		background-color: #3A5774; /* Cambia el color de la línea */ 
		margin: 0px auto; /* Centra la línea horizontalmente */ 
	} 
</style>
</head>
<body>
<?php //$this->incluir('X_CINTILLO'); ?>
   
<div style="width: 100%; text-align:center;">
	<table style="width: 100%;border-collapse: collapse;" border=0>
		<tr>
			<td style='width:33%;text-align: left;'><img src="images/dft.png" alt="none" width="50" height="30"></td>
			<td style='width:33%;text-align: center;'><img src="images/mack.png" alt="none" width="50" height="30"></td>
			<td style='width:33%;text-align: right;'><img src="images/don.png" alt="none" width="120" height="30"></td>
		</tr>
	</table>
</div>
<br>
<div style="width: 100%; text-align:center;">
	<table  class="header">
		<tr>
			<td valign='bottom'><h1 style="text-align: left;color: #3A5774;">PROPUESTA COMERCIAL No. <?php echo $numero; ?></h1></td>
			<td valign='bottom'><h1 style="text-align: right;color: #3A5774;">Fecha: <?php echo $hfecha; ?></h1></td>
		</tr>
	</table>
</div>
<hr/>
<div style="width: 100%; text-align:center;">
	<table align='center' style="width: 100%; font-size: 8pt;" border="0">
		<tr>
		   <td style="text-align: left;font-weight: bold;">Cliente:</td>
		   <td style="text-align: left;"><?php echo $cod_cli; ?></td>
		   <td style="text-align: left;font-weight: bold;">Nombre:</td>
		   <td style="text-align: left;"><?php echo $cliente; ?></td>
		   <td style="text-align: left;font-weight: bold;">RIF/CI:</td>
		   <td style="text-align: left;"><?php echo $rifci; ?></td>
	   	</tr>
	   <tr>
		   <td style="text-align: left;font-weight: bold;">Tel&eacute;fono</td>
		   <td style="text-align: left;"><?php echo $telef; ?></td>
		   <td style="text-align: left;font-weight: bold;">Ciudad:</td>
		   <td style="text-align: left;"><?php echo $ciudad; ?></td>
		   <td style="text-align: left;font-weight: bold;">Direcci&oacute;n</td>
		   <td style="text-align: left;"><?php echo $direc; ?></td>
	   	</tr>
	  	<tr>
		   <td style="text-align: left;font-weight: bold;">Codigo:</td>
		   <td style="text-align: left;"><?php echo $codigoa; ?></td>
		   <td style="text-align: left;font-weight: bold;">Descripci&oacute;n:</td>
		   <td style="text-align: left;"><?php echo $descrip; ?></td>
		   <td style="text-align: left;font-weight: bold;">A&ntilde;o/Color:</td>
		   <td style="text-align: left;"><?php echo $anho.'/'.$color; ?></td>
	   	</tr>
	</table>
</div>
<hr/>
<br>
<div style="width: 100%; text-align:center;">
	<table align='center' style="width: 100%; font-size: 8pt;" border="0" cellspacing='0' cellpadding='0'>
		<tr>
			<td style="text-align: center;font-weight: bold;border: 1px outset #000000;">Nro</td>
			<td style="text-align: center;font-weight: bold;border: 1px outset #000000;">Cuota</td>
		   	<td style="text-align: center;font-weight: bold;border: 1px outset #000000;">Cuota Fija</td>
		   	<td style="text-align: center;font-weight: bold;border: 1px outset #000000;">Especial</td>
		   	<td style="text-align: center;font-weight: bold;border: 1px outset #000000;">Total Cuota</td>
		   	<td style="text-align: center;font-weight: bold;border: 1px outset #000000;">Gastos+Cobro</td>
		   	<td style="text-align: center;font-weight: bold;border: 1px outset #000000;">Intereses</td>
		   	<td style="text-align: center;font-weight: bold;border: 1px outset #000000;">Amortizaci&oacute;n</td>
		   	<td style="text-align: center;font-weight: bold;border: 1px outset #000000;">Saldos</td>
	   	</tr>
	   	<?php
		if($mSQL_2->num_rows() > 0){
		   	$sum1 = 0;
		   	$sum2 = 0;
		   	$sum3 = 0;
		   	$sum4 = 0;
		   	$sum5 = 0;
		   	$sum6 = 0;
		   	$sum7 = 0;
			foreach($mSQL_2->result() as $row){
	   			$sum1 = $sum1+floatval($row->cuotafija);
			   	$sum2 = $sum2+floatval($row->especial);
			   	$sum3 = $sum3+floatval($row->totcuota);
			   	$sum4 = $sum4+floatval($row->girocobro);
			   	$sum5 = $sum5+floatval($row->interes);
			   	$sum6 = $sum6+floatval($row->amortizacion);
			   	$sum7 = $sum7+floatval($row->saldo);
	   			?>
				<tr><td style="text-align: center;border: 1px outset #000000;"><?php echo $row->nrocuota;?></td>
	   			<td style="text-align: center;border: 1px outset #000000;"><?php echo $row->fcuota;?></td>
	   			<td style="text-align: right;border: 1px outset #000000;"><?php echo nformat($row->cuotafija,2);?></td>
	   			<td style="text-align: right;border: 1px outset #000000;"><?php echo nformat($row->especial,2);?></td>
	   			<td style="text-align: right;border: 1px outset #000000;"><?php echo nformat($row->totcuota,2);?></td>
	   			<td style="text-align: right;border: 1px outset #000000;"><?php echo nformat($row->girocobro,2);?></td>
	   			<td style="text-align: right;border: 1px outset #000000;"><?php echo nformat($row->interes,2);?></td>
	   			<td style="text-align: right;border: 1px outset #000000;"><?php echo nformat($row->amortizacion,2);?></td>
				<td style="text-align: right;border: 1px outset #000000;"><?php echo nformat($row->saldo,2);?></td></tr> <?php
			}
		} ?>
	   	<tr>
			<td style="text-align: center;font-weight: bold;border: 1px outset #000000;" colspan='2'>Totales:</td>
		   	<td style="text-align: right;font-weight: bold;border: 1px outset #000000;"><?php echo nformat($sum1,2) ?></td>
		   	<td style="text-align: right;font-weight: bold;border: 1px outset #000000;"><?php echo nformat($sum2,2) ?></td>
		   	<td style="text-align: right;font-weight: bold;border: 1px outset #000000;"><?php echo nformat($sum3,2) ?></td>
		   	<td style="text-align: right;font-weight: bold;border: 1px outset #000000;"><?php echo nformat($sum4,2) ?></td>
		   	<td style="text-align: right;font-weight: bold;border: 1px outset #000000;"><?php echo nformat($sum5,2) ?></td>
		   	<td style="text-align: right;font-weight: bold;border: 1px outset #000000;"><?php echo nformat($sum6,2) ?></td>
		   	<td style="text-align: right;font-weight: bold;border: 1px outset #000000;">&nbsp;</td>
	   	</tr>
	</table>
</div>
