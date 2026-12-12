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

$mSQL = 'SELECT
a.numero,a.fecha,almacen,CONCAT_WS("",TRIM(observ1),observ2) AS observa
,b.ubides AS almacendes
FROM conv AS a
LEFT JOIN caub AS b ON a.almacen =b.ubica
WHERE a.id='.$dbid;

$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha     = dbdate_to_human($row->fecha);
$numero    = $row->numero;
$almacen   = htmlspecialchars(trim($row->almacen));
$almacendes= htmlspecialchars(trim($row->almacendes));
$observa   = htmlspecialchars(trim($row->observa));
$dbnumero  = $this->db->escape($numero);

$totcosto= 0;
$lineas  = 0;
$uline   = array();

$mSQL_2 = $this->db->query('SELECT
a.codigo,b.descrip AS desca,a.salida,a.entrada,IF(a.salida>0,a.costo,0) AS costo, b.id
FROM itconv AS a
JOIN sinv AS b ON a.codigo=b.codigo
WHERE a.numero='.$dbnumero);
$detalle  = $mSQL_2->result();
?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>CONVERSI&Oacute;N <?php echo $numero ?></title>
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
			<td valign='bottom'><h1 style='text-align:left;border-bottom:1px solid;font-size:12pt;'>CONVERSI&Oacute;N Nro. ${numero}</h1></td>
			<td valign='bottom'><h1 style='text-align:right;border-bottom:1px solid;font-size:12pt;'>Fecha: ${fecha}</h1></td>
		</tr><tr>
			<td colspan='2'>Almac&eacute;n:<b>(${almacen}) ${almacendes}</b></td>
		</tr>
		<tr>
			<td colspan='2' style='text-align:center;'><b>Observaci&oacute;n</b></td>
		</tr>
		<tr>
			<td colspan='2' style='text-align:center;'>${observa}</td>
		</tr>
	</table><br />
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
				<th ${estilo}' >Salida</th>
				<th ${estilo}' >Entrada</th>
				<th ${estilo}' >Costo</th>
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
			<tr style='border-top: 1px solid;background:#AAAAAA;'>
				<td style="text-align: right;font-size:20px;" colspan="4">&nbsp;</td>
				<td style="text-align: right;font-size:20px;" >%s</td>
			</tr>
		</tfoot>

	</table>
piefinal;

//Fin Pie Pagina

$mod       = false;
$i=$ctotal = 0;

echo $encabezado;
echo $encabezado_tabla;
foreach($detalle as $items){ $i++; $totcosto += $items->costo; ?>
	<tr <?php echo ($items->id==$idcodigo)? 'style="background-color:#FFFF00"' : ((!$mod)? 'class="even_row"' : 'class="odd_row"'); ?>>
		<td style="text-align: center;"><?php echo trim($items->codigo); ?></td>
		<td><?php echo $this->us_ascii2html($items->desca); ?> </td>
		<td style="text-align: right;"><?php echo nformat($items->salida);  ?></td>
		<td style="text-align: right;"><?php echo nformat($items->entrada); ?></td>
		<td style="text-align: right;"><?php echo ($items->costo>0)? nformat($items->costo):'-';   ?></td>
	</tr>
<?php
	$mod = ! $mod;
}
echo sprintf($pie_final,nformat($totcosto));
?>
</body>
</html>
