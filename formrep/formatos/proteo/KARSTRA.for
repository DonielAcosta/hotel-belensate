<?php
if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);

$idcodigo=(isset($parametros[1]))? $parametros[1]: '';

if($this->db->field_exists('proveed', 'stra')){
	$rma=true;
	$mSQL = 'SELECT
	a.numero,a.fecha,a.envia,a.recibe,CONCAT_WS("",TRIM(a.observ1),a.observ2) AS observa
	,b.ubides AS enviades, c.ubides AS recibedes,TRIM(a.proveed) AS proveed,d.nombre,TRIM(d.nomfis) AS nomfis, a.condiciones
	FROM stra AS a
	LEFT JOIN caub AS b ON a.envia =b.ubica
	LEFT JOIN caub AS c ON a.recibe=c.ubica
	LEFT JOIN sprv AS d ON a.proveed=d.proveed
	WHERE a.id='.$dbid;
}else{
	$rma=false;
	$mSQL = 'SELECT
	a.numero,a.fecha,a.envia,a.recibe,CONCAT_WS("",TRIM(a.observ1),a.observ2) AS observa
	,b.ubides AS enviades, c.ubides AS recibedes,"" AS proveed,"" AS nombre,"" AS nomfis,"" AS condiciones
	FROM stra AS a
	LEFT JOIN caub AS b ON a.envia =b.ubica
	LEFT JOIN caub AS c ON a.recibe=c.ubica
	WHERE a.id='.$dbid;

}

$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha     = dbdate_to_human($row->fecha);
$numero    = $row->numero;
$envia     = $this->us_ascii2html(trim($row->envia));
$enviades  = $this->us_ascii2html(trim($row->enviades));
$recibe    = $this->us_ascii2html(trim($row->recibe));
$recibedes = $this->us_ascii2html(trim($row->recibedes));
$observa   = $this->us_ascii2html(trim($row->observa));
$dbnumero  = $this->db->escape($numero);
$sprv      = $this->us_ascii2html(trim($row->proveed));
$nombre    = (empty($row->nomfis))? htmlspecialchars(trim($row->nombre)) : htmlspecialchars($row->nomfis);
$condi     = htmlspecialchars(trim($row->condiciones));
$vacio     = '';

$canaotr=$ccosto=0;
$ww = '';
if($envia=='INFI'){
	$invfis = true;
	$titulo = 'INVENTARIO FISICO';
	$titulo2= '';
	$oob    = 'vacio';
	if(!empty($idcodigo)){
		$ww = ' AND b.id='.$idcodigo;
		$canaotr = $this->datasis->dameval("SELECT COUNT(*) FROM itstra AS a JOIN sinv AS b ON a.codigo=b.codigo WHERE a.numero=${dbnumero} AND b.id<>${idcodigo}");
		$canaotr = intval($canaotr);
		$ccosto  = $this->datasis->dameval("SELECT SUM(a.cantidad*a.costo) AS v FROM itstra AS a WHERE a.numero=${dbnumero}");
		$ccosto  = floatval($ccosto);
	}
}else{
	$invfis = false;
	if(empty($sprv)){
		$titulo = 'TRANSFERENCIA';
		$titulo2= 'Observaci&oacute;n';
		$oob    ='observa';
	}else{
		$titulo = 'TRANSFERENCIA POR RMA';
		$titulo2= 'Condiciones:';
		$oob    ='condi';
	}
}

$totcosto= 0;
$lineas  = 0;
$uline   = array();

$mSQL_2 = $this->db->query('SELECT
a.codigo,b.descrip AS desca,a.cantidad AS cana,a.costo,a.anteri,b.id
FROM itstra AS a
JOIN sinv AS b ON a.codigo=b.codigo
WHERE a.numero='.$dbnumero.$ww);
$detalle  = $mSQL_2->result();
?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title><?php echo $titulo.' '.$numero ?></title>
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
			<td valign='bottom'><h1 style='text-align:left;border-bottom:1px solid;font-size:12pt;'>${titulo} Nro. ${numero}</h1></td>
			<td valign='bottom'><h1 style='text-align:right;border-bottom:1px solid;font-size:12pt;'>Fecha: ${fecha}</h1></td>
		</tr><tr>
			<td>Almac&eacute;n que env&iacute;a:<b>(${envia}) ${enviades}</b></td>
			<td style='text-align:right;'>Almac&eacute;n que recibe:<b>(${recibe}) ${recibedes}</b></td>
		</tr><tr>
			<td colspan='2' style='text-align:center;'><b>${titulo2}</b></td>
		</tr><tr>
			<td colspan='2' style='text-align:center;'>".$$oob."</td>
		</tr>
";
if(!empty($sprv)){
	$encabezado.="
		<tr>
			<td colspan='2'>Proveedor:<b>(${sprv}) ${nombre}</b></td>
		</tr>";
}
$encabezado .= '</table><br />';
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
				<th ${estilo}' >Costo</th>";
if($invfis){
	$encabezado_tabla.="<th ${estilo}' >Anterior</th>";
	$encabezado_tabla.="<th ${estilo}' >Contado</th>";
	$colspan=6;
}else{
	$colspan=4;
}
$encabezado_tabla.="			</tr>
		</thead>
		<tbody>
";

//Fin Encabezado Tabla

//************************
//     Pie Pagina
//************************
$ccolspan=$colspan-1;
$pie_final=<<<piefinal
		</tbody>
		<tfoot style='border:1px solid;background:#EEEEEE;'>
			<tr style='border-top: 1px solid;background:#AAAAAA;'>
				<td style="text-align: right;font-size:18px;" colspan="${ccolspan}">Total:</td>
				<td style="text-align: right;font-size:18px;font-weight:bold;"> %s </td>
			</tr>
		</tfoot>

	</table>
piefinal;
//Fin Pie Pagina

$mod = false;
$i   = 0;
echo $encabezado;
echo $encabezado_tabla;
foreach ($detalle as $items){ $i++;
	$totcosto += $items->costo*$items->cana;
	$mod = ! $mod;
?>
	<tr <?php echo ($items->id==$idcodigo)? 'style="background-color:#FFFF00"' : ((!$mod)? 'class="even_row"' : 'class="odd_row"'); ?>>
		<td style="text-align: center;"><?php echo trim($items->codigo); ?></td>
		<td><?php
			$descrip = trim($items->desca);
			$descrip = str_replace("\r",'',$descrip);
			$descrip = str_replace(array("\t"),' ',$descrip);

			echo $this->us_ascii2html($descrip);
		?></td>
		<td style="text-align: right;"><?php echo nformat($items->cana); ?></td>
		<td style="text-align: right;"><?php echo nformat($items->costo*$items->cana); ?></td>
		<?php if($invfis){ ?>
		<td style="text-align: right;"><?php echo nformat($items->anteri); ?></td>
		<td style="text-align: right;"><?php echo nformat($items->anteri+$items->cana); ?></td>
		<?php } ?>
	</tr>
<?php
}
if($canaotr>0){?>
	<tr <?php echo ((!$mod)? 'class="even_row"' : 'class="odd_row"'); ?>>
		<td style="text-align: center;" colspan="6"><b>. . . . Renglones restantes: <span style='font-size:1.4em;'><?php echo snformat($canaotr); ?></span></b></td>
	</tr>
<?php
}

echo sprintf($pie_final,($ccosto>0)? nformat($ccosto) : nformat($totcosto));
?>
</body>
</html>
