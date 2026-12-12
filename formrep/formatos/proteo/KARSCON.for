<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);

$idcodigo=(isset($parametros[1]))? $parametros[1]: '';

$mSQL = "SELECT a.numero,a.clipro,
	COALESCE(c.nombre,b.nombre) AS nombre, a.almacen,
	COALESCE(c.nomfis,b.nomfis) AS nomfis,COALESCE(c.rifci,b.rif) AS rifci,
	CONCAT_WS('',TRIM(c.dire11),c.dire12,TRIM(b.direc1), b.direc2) AS direccion,a.fecha,
	a.impuesto AS iva,a.stotal AS totals,a.gtotal AS totalg, COALESCE(c.telefono,b.telefono) AS telefono,
	a.peso, CONCAT_WS('',a.observ1,a.observ2) AS observa,a.status,a.tipod,a.tipo
FROM scon AS a
LEFT JOIN scli AS c ON a.clipro=c.cliente AND a.tipo='C'
LEFT JOIN sprv AS b ON a.clipro=b.proveed AND a.tipo='P'
WHERE a.id=${dbid}";

$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha    = dbdate_to_human($row->fecha);
$numero   = $row->numero;
$clipro   = htmlspecialchars($row->clipro);
$rifci    = $this->us_ascii2html($row->rifci);
$nombre   = $this->us_ascii2html($row->nombre);
$stotal   = nformat($row->totals);
$gtotal   = nformat($row->totalg);
$iva      = nformat($row->iva);
$observa  = $this->us_ascii2html($row->observa);
$status   = trim($row->status);
$tipo     = trim($row->tipo);
$tipod    = trim($row->tipod);
$almacen  = trim($row->almacen);

$peso     = nformat($row->peso);
$impuesto = nformat($row->iva);
$direc    = $this->us_ascii2html($row->direccion);
$telefono = $this->us_ascii2html(trim($row->telefono));
$ttitu    = ($tipo=='C') ? 'Cliente':'Proveedor';
$ttitu2   = ($tipod=='R') ? 'RECIBIDA':'ENVIADA';
$dbnumero   = $this->db->escape($numero);
if(!empty($telefono)){
	$direc .= " Telf: ${telefono}";
}

$lineas = 0;
$uline  = array();

$mSQL="SELECT a.codigo,b.descrip AS desca,a.cana,a.precio AS preca,a.importe,a.iva, b.id
FROM itscon AS a
JOIN sinv AS b ON a.codigo=b.codigo
WHERE a.numero=${dbnumero} AND a.id_scon=${dbid}";

$mSQL_2 = $this->db->query($mSQL);
$detalle  = $mSQL_2->result();
?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>NOTA DE CONSIGNACI&Oacute;N <?php echo $numero ?></title>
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
			<td valign='bottom'><h1 style='text-align:left;border-bottom:1px solid;font-size:12pt;'>CONSIGNACI&Oacute;N ${ttitu2} DE ".strtoupper($ttitu)." Nro. ${numero}</h1></td>
			<td valign='bottom'><h1 style='text-align:right;border-bottom:1px solid;font-size:12pt;'>FECHA: ${fecha}</h1></td>
		</tr><tr>
			<td>${ttitu}: <b>(${clipro}) ${nombre}</b></td>
			<td style='text-align: right;'>RIF/CI: <b>${rifci}</b></td>
		</tr><tr>
			<td>Direcci&oacute;n: <b style='font-size:0.9em;'>${direc}</b></td>
			<td style='text-align: right;'>Almac&eacute;n: <b>${almacen}</b></td>
		</tr><tr>
			<td colspan='2'>Observaci&oacute;n: <b>${observa}</bb></td>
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
				<th ${estilo}' >Cant.</th>
				<th ${estilo}' >Precio U.</th>
				<th ${estilo}' >Monto</th>
				<th ${estilo}' >IVA%</th>
			</tr>
		</thead>
		<tbody>
";
//Fin Encabezado Tabla

//************************
//     Pie Pagina
//************************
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
				<td colspan="3" style="text-align: right;font-size:2em;font-weight:bold;">${gtotal}</td>
			</tr>
		</tfoot>

	</table>
piefinal;
//Fin Pie Pagina

$mod = false;
$i   = 0;

echo $encabezado;
echo $encabezado_tabla;
foreach ($detalle as $items){ $i++; ?>
	<tr <?php echo ($items->id==$idcodigo)? 'style="background-color:#FFFF00"' : ((!$mod)? 'class="even_row"' : 'class="odd_row"'); ?>>
		<td style="text-align: center;"><?php echo trim($items->codigo); ?></td>
		<td><?php echo $this->us_ascii2html(trim($items->desca)); ?></td>
		<td style="text-align: right;"><?php echo nformat($items->cana); ?></td>
		<td style="text-align: right;"><?php echo nformat($items->preca); ?></td>
		<td style="text-align: right;"><?php echo nformat($items->preca*$items->cana); ?></td>
		<td style="text-align: right;"><?php echo nformat($items->iva); ?></td>
	</tr>
<?php
	$mod = ! $mod;
}
echo $pie_final;
?>
</body>
</html>
