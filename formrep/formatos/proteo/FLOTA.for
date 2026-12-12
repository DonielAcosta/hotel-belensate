<?php
$maxlin=39; //Maximo de lineas de items.

if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);

$mSQL = "
SELECT a.codigo, a.descrip, a.tipo, a.placa, a.marca, a.modelo, a.ano,
	a.capacidad, a.volumen, a.paradas, a.serialc, a.serialm, a.color,
	a.propietario, a.cedula, a.activo, a.propia, a.instrucciones, a.kestimado
FROM flota AS a
WHERE a.id=${dbid}";

$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$codigo      = $row->codigo;
$descrip     = $row->descrip;
$tipo        = $row->tipo;
$placa       = $row->placa;
$marca       = $row->marca;
$modelo      = (empty($row->modelo)? '~':$row->modelo);
$ano         = $row->ano;
$capacidad   = nformat($row->capacidad);
$volumen     = nformat($row->volumen);
$paradas     = nformat($row->paradas);
$serialc     = (empty($row->serialc)? '~':$row->serialc);
$serialm     = (empty($row->serialm)? '~':$row->serialm);
$color       = $row->color;
$propietario = $row->propietario;
$cedula      = $row->cedula;
$activo      = $row->activo;
$propia      = $row->propia;
$instruc     = $row->instrucciones;
$kestimado   = nformat($row->kestimado,0);
$fecha       = date('d/m/Y H:i:s');

$act_razon='';
if($activo=='N'){
	$sql   = "SELECT bb.observa,bb.estampa FROM (SELECT MAX(id) AS id FROM flotactiva WHERE id_flota=${dbid}) AS aa JOIN flotactiva AS bb ON aa.id=bb.id";
	$rowval= $this->datasis->damerow($sql);
	if(!empty($rowval)){
		$act_razon='Inactivo desde el <b>'.dbdate_to_human($rowval['estampa']).'</b> por: ';
		$act_razon.='<b>'.$rowval['observa'].'</b>';
	}
}

$lineas = 0;
$uline  = array();

$mSQL="SELECT aa.cana, aa.descrip, aa.fecha, bb.nota, bb.kilometraje, bb.estado
FROM (SELECT COUNT(*) AS cana, descrip, MAX(fecha) AS fecha, MAX(id) AS id
FROM itflota
WHERE id_flota=${dbid} AND tipo IN ('S')
GROUP BY descrip) AS aa
JOIN itflota AS bb ON aa.id=bb.id";
$mSQL_2 = $this->db->query($mSQL);
if($mSQL_2->num_rows()==0){
	$obj  = new stdClass();
	$obj->cana       =  0;
	$obj->descrip    = '';
	$obj->fecha      = '';
	$obj->nota       = '';
	$obj->kilometraje=  0;
	$obj->estado     = '';

	$detalle = array($obj);
}else{
	$detalle = $mSQL_2->result();
}

$sinv='';
$mSQL="SELECT descrip, SUM(cantidad) AS cana FROM itflota WHERE id_flota=${dbid} AND tipo IN ('I') GROUP BY descrip HAVING cana>0";
$mSQL_3 = $this->db->query($mSQL);
$detalle2 = $mSQL_3->result();
if($mSQL_3->num_rows()>0){$i=0;
	$sinv .= '<b style="font-size:0.8em">Inventario:</b><table style="width:100%;font-size:0.8em"><tr>';
	foreach($detalle2 as $items){ $i++;
		$sinv .= '<td>( ) '.snformat($items->cana).' x '.$items->descrip.'</td>';
		if($i%3==0) $sinv .= '</tr><tr>';
	}
	$sinv .= '</tr></table>';
}
?><html>
<head>
<title>Flota <?php echo $descrip; ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
</head>
<body style="margin-left: 30px; margin-right: 30px;">
<?php
//************************
//     Encabezado
//
//************************
$encabezado = "
	<table style='width:100%;' class='header' cellpadding='0' cellspacing='0'>
		<tr>
			<td valign='bottom'><h1 style='text-align:left ;border-bottom:1px solid;font-size:1em;'>Flota veh&iacute;cular: (${codigo}) ${descrip}</h1></td>
			<td valign='bottom'><h1 style='text-align:right;border-bottom:1px solid;font-size:1em;'>Fecha de Emisi&oacute;n: ${fecha}</h1></td>
		</tr>
	</table>

	<table style='width:100%;font-size:0.8em' class='header' cellpadding='0' cellspacing='0'>
		<tr>
			<td>Marca:   <b>${marca}</b></td>
			<td>Serial Motor: <b>${serialc}</b></td>
			<td>Serial Carrocer&iacute;a:  <b>${serialm}</b></td>
			<td>A&ntilde;o: <b>${ano}</b></td>
		</tr><tr>
			<td>Modelo:  <b>${modelo}</b></td>
			<td>Placa:   <b>${placa}</b></td>
			<td>M&aacute;x. Carga: <b>${capacidad}</b></td>
			<td>Color:   <b>${color}</b></td>
		</tr><tr>
			<td colspan='4'>Instrucciones: <b>${instruc}</b></td>
		</tr><tr>
			<td colspan='4'>${act_razon}</td>
		</tr>
	</table>
";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$estilo  = "style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 1em;";
$encabezado_tabla="
	<table class=\"change_order_items\" style=\"padding-top:0; \">
		<thead>
			<tr>
				<th ${estilo}' rowspan='2'>Servicio</th>
				<th ${estilo}' rowspan='2'>Cant.</th>
				<th ${estilo}' colspan='3'>&Uacute;ltimo servicio aplicado</th>
				<th ${estilo}' rowspan='2'>Estado</th>
			</tr><tr>
				<th ${estilo}' >Fecha</th>
				<th ${estilo}' >Kilometraje</th>
				<th ${estilo}' >Nota</th>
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
	</table>
piefinal;

$pie_continuo=<<<piecontinuo
		</tbody>
		<tfoot>
			<tr>
				<td colspan="6" style="text-align: right;">CONTINUA...</td>
			</tr>
		</tfoot>
	</table>
<div style="page-break-before: always;"></div>
piecontinuo;
//Fin Pie Pagina

$i = 0;
$mod = $clinea = false;
$npagina = true;
foreach($detalle as $items){ $i++;
	do{
		if($npagina){
			$this->incluir('X_CINTILLO');
			echo $encabezado.$sinv;
			echo $encabezado_tabla;
			$npagina=false;
		}
?>
			<tr class="<?php if(!$mod) echo 'even_row'; else  echo 'odd_row'; ?>">
				<td><?php echo ($clinea)? '': trim($items->descrip);   ?></td>
				<td style="text-align: center;"><?php echo ($clinea)? '': nformat($items->cana,0); ?></td>
				<td style="text-align: center;"><?php echo ($clinea)? '': dbdate_to_human($items->fecha); ?></td>
				<td style="text-align: right;" ><?php echo ($clinea)? '': nformat($items->kilometraje); ?></td>
				<td>
					<?php
					if(!$clinea){
						$descrip = $this->us_ascii2html(trim($items->nota));
						$descrip = str_replace("\r",'',$descrip);
						$descrip = str_replace(array("\t"),' ',$descrip);
						$descrip = wordwrap($descrip,40,"\n");
						$arr_des = explode("\n",$descrip);
					}

					while(count($arr_des)>0){
						$uline   = array_shift($arr_des);
						echo htmlspecialchars($uline).'<br />';
						$lineas++;
						if($lineas >= $maxlin){
							$lineas =0;
							$npagina=true;
							if(count($arr_des)>0){
								$clinea = true;
							}else{
								$clinea = false;
							}
							break;
						}
					}
					if(count($arr_des)==0 && $clinea) $clinea=false;
					?>
				</td>
				<td style="text-align: center;" ><?php echo $items->estado; ?></td>
			</tr>
<?php
		if($npagina){
			echo $pie_continuo;
		}else{
			$mod = ! $mod;
		}
	}while($clinea);
}

for(1;$lineas<$maxlin;$lineas++){ ?>
			<tr class="<?php if(!$mod) echo 'even_row'; else  echo 'odd_row'; ?>">
				<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
				<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
			</tr>
<?php
	$mod = ! $mod;
}
echo $pie_final;
?>
</body>
</html>
