<?php
if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);
$mprec= true;

$idcodigo=(isset($parametros[1]))? $parametros[1]: '';

$mSQL = "SELECT a.numero,a.cod_cli,c.nombre,TRIM(c.nomfis) AS nomfis,c.rifci,CONCAT_WS('',TRIM(c.dire11), c.dire12) AS direccion,a.fecha,a.vende AS vd,
	a.impuesto AS iva,a.stotal AS totals,a.gtotal AS totalg, b.nombre AS nomvend,
	a.peso,c.telefono, a.observa, a.factura
FROM snte AS a
JOIN scli AS c ON a.cod_cli=c.cliente
LEFT JOIN vend AS b ON a.vende=b.vendedor
WHERE a.id=${dbid}";

$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha    = dbdate_to_human($row->fecha);
$numero   = $row->numero;
$cod_cli  = htmlspecialchars(trim($row->cod_cli));
$rifci    = htmlspecialchars(trim($row->rifci));
$nombre   = $this->us_ascii2html($row->nombre);
$stotal   = nformat($row->totals);
$gtotal   = nformat($row->totalg);
$iva      = nformat($row->iva);
$factura  = trim($row->factura);
$observa  = $this->us_ascii2html($row->observa);

$peso     = nformat($row->peso);
$impuesto = nformat($row->iva);
$direc    = $this->us_ascii2html($row->direccion);
$telefono = htmlspecialchars(trim($row->telefono));
$nomvend  = htmlspecialchars(trim($row->nomvend));

$sfac = '--';
if(!empty($factura)){
	$dbfactura = $this->db->escape($factura);
	$idsfac = $this->datasis->dameval("SELECT id FROM sfac WHERE numero=${dbfactura} AND tipo_doc='F'");
	$sfac   = anchor('formatos/verhtml/KARFACTURA/'.$idsfac.'/'.$idcodigo,$factura);
}

$dbnumero   = $this->db->escape($numero);
$mSQL="SELECT a.codigo,b.descrip AS desca,a.cana,a.precio AS preca,a.importe,a.iva, b.id
FROM itsnte AS a
JOIN sinv AS b ON a.codigo=b.codigo
WHERE a.numero=${dbnumero}";
$mSQL_2 = $this->db->query($mSQL);
$detalle  = $mSQL_2->result();
?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>NOTA DE ENTREGA <?php echo $numero ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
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
			<td valign='bottom'><h1 style='text-align:left;border-bottom:1px solid;font-size:12pt;'>NOTA DE ENTREGA Nro. ${numero}</h1></td>
			<td valign='bottom'><h1 style='text-align:right;border-bottom:1px solid;font-size:12pt;'>FECHA: ${fecha}</h1></td>
		</tr><tr>
			<td>Cliente: <b>(${cod_cli})</b> <b style='text-size:0.8em'>${nombre}</b> <b>${rifci}</b></td>
			<td style='text-align:right;color:red'>Factura: <b>${sfac}</b></td>
		</tr><tr>
			<td>Direcci&oacute;n: <b style='font-size:0.8em'>${direc}</b></td>
			<td style='text-align:right;'>Tel&eacute;fono:  <b>${telefono}</b></td>
		</tr><tr>
			<td colspan='2'>Observaci&oacute;n: <b style='font-size:0.8em'>${observa}</bb></td>
		</tr>
	</table>
";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$estilo  = "style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;";
$encabezado_tabla="
	<table class=\"change_order_items\" style=\"padding-top:0; \">
		<thead>
			<tr>
				<th ${estilo}' >C&oacute;digo</th>
				<th ${estilo}' >Descripci&oacute;n</th>
				<th ${estilo}' >Cant.</th>";
if($mprec){
	$encabezado_tabla.="<th ${estilo}' >Precio U.</th>
				<th ${estilo}' >Monto</th>
				<th ${estilo}' >IVA%</th>";
}
$encabezado_tabla.="</tr>
		</thead>
		<tbody>
";
//Fin Encabezado Tabla

//************************
//     Pie Pagina
//************************
if($mprec){
	$col_span=6;
	$pie_final=<<<piefinal
			</tbody>
			<tfoot style='border:1px solid;background:#EEEEEE;'>
				<tr>
					<td  style="text-align: right;"></td>
					<td colspan="2" style="text-align: right;"><b>Sub-Total:</b></td>
					<td colspan="3" style="text-align: right;font-size:16px;font-weight:bold;" >${stotal}</td>
				</tr>
				<tr>
					<td style="text-align: right;"></td>
					<td colspan="2" style="text-align: right;"><b>Impuesto</b></td>
					<td colspan="3" style="text-align: right;font-size:16px;font-weight:bold;">${iva}</td>
				</tr>
				<tr style='border-top: 1px solid;background:#AAAAAA;'>
					<td style="text-align: right;"></td>
					<td colspan="2" style="text-align: right;"><b>MONTO TOTAL:</b></td>
					<td colspan="3" style="text-align: right;font-size:20px;font-weight:bold;">${gtotal}</td>
				</tr>
			</tfoot>

		</table>
piefinal;
}else{
		$col_span=3;
		$pie_final=<<<piefinal
			</tbody>
		</table>
piefinal;
}
//Fin Pie Pagina

$mod = false;
$i   = 0;

echo $encabezado;
echo $encabezado_tabla;
foreach ($detalle as $items){ $i++;
	$mod = ! $mod;
?>
	<tr <?php echo ($items->id==$idcodigo)? 'style="background-color:#FFFF00"' : ((!$mod)? 'class="even_row"' : 'class="odd_row"'); ?>>
		<td style="text-align: center;"><?php echo trim($items->codigo); ?></td>
		<td><?php
			$descrip = trim($items->desca);
			$descrip = str_replace("\r",'',$descrip);
			$descrip = str_replace(array("\t"),' ',$descrip);
			echo $descrip;
		?></td>
		<td style="text-align: right;"><?php echo nformat($items->cana); ?></td>
		<?php if($mprec){ ?>
			<td style="text-align: right;"><?php     echo nformat($items->preca); ?></td>
			<td class="change_order_total_col"><?php echo nformat($items->preca*$items->cana); ?></td>
			<td style="text-align: right;" ><?php    echo snformat($items->iva); ?></td>
		<?php }?>
	</tr>
<?php
}
echo $pie_final;
?>
</body>
</html>
