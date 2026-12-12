<?php
$maxlin=39; //Maximo de lineas de items.

if(count($parametros)==0) show_error('Faltan parametros');
$id = $parametros[0];
$dbid=$this->db->escape($id);

$mSQL = "
SELECT a.numero, a.fecha, 
	a.evaluador, 
	CONCAT(b.nombre,' ',b.apellido) nombre1, 
	CONCAT(b.nacional, b.cedula) cedula1,
	b.cargo cargo1, d.descrip dcargo1,
	f.depadesc depa1, 
	b.ingreso ingreso1,
	a.evaluado, 
	CONCAT(c.nombre,' ',c.apellido) nombre2, 
	CONCAT(c.nacional, c.cedula) cedula2,
	c.cargo cargo2, e.descrip dcargo2,
	g.depadesc depa2,
	c.ingreso ingreso2, a.comenta1, a.comenta2,
	resultado
FROM evalp a
JOIN pers  b ON a.evaluador = b.codigo
JOIN pers  c ON a.evaluado  = c.codigo
JOIN carg  d ON b.cargo = d.cargo
JOIN carg  e ON c.cargo = e.cargo
JOIN depa  f ON b.depto = f.departa
JOIN depa  g ON c.depto = g.departa
WHERE a.id = ${dbid}
";


$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha     = dbdate_to_human($row->fecha);
$numero   = $row->numero;

$evaluador = $row->evaluador;
$nombre1   = $this->us_ascii2html(trim($row->nombre1));
$cedula1   = $row->cedula1;
$cargo1    = $row->cargo1;
$dcargo1   = $this->us_ascii2html(trim($row->dcargo1));
$depa1     = $this->us_ascii2html(trim($row->depa1));
$ingreso1  = dbdate_to_human($row->ingreso1);
$evaluado  = $row->evaluado;
$nombre2   = $this->us_ascii2html(trim($row->nombre2));
$cedula2   = $row->cedula2;
$cargo2    = $row->cargo2;
$dcargo2   = $this->us_ascii2html(trim($row->dcargo2));
$depa2     = $this->us_ascii2html(trim($row->depa2));
$ingreso2  = dbdate_to_human($row->ingreso2);
$resultado = $row->resultado;

$comenta1  = $this->us_ascii2html(trim($row->comenta1));
$comenta2  = $this->us_ascii2html(trim($row->comenta2));

$dbnumero = $this->db->escape($numero);
$lineas   = 0;
$uline    = array();


$mSQL = "
SELECT 
c.grupo, c.id idg, SUM(a.nota) nota, sum(b.base) base,  c.porcentaje, COUNT(*) cana,  
sum(a.nota*100/b.base) fact,
sum(a.nota*100/b.base)/count(*) prom1,
sum(a.nota*100/b.base)*c.porcentaje/(count(*)*100) prom2
FROM itevalp a 
JOIN evalf   b ON a.funcion = b.id 
JOIN evalg   c ON b.grupo = c.id
WHERE a.numero = ${dbnumero}
GROUP BY c.id
";
$totales = $this->datasis->dameareg($mSQL);

$mSQL = "
SELECT a.*, c.grupo, c.id idg, b.base, c.porcentaje
FROM itevalp a 
JOIN evalf   b ON a.funcion = b.id 
JOIN evalg   c ON b.grupo = c.id
WHERE a.numero = ${dbnumero}
ORDER BY c.id, b.id
";

$mSQL_2   = $this->db->query($mSQL);
$detalle  = $mSQL_2->result();
?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Evaluacion <?php echo $numero ?></title>
<link rel="stylesheet" href="<?php echo $this->_direccion ?>/assets/default/css/formatos.css" type="text/css" >
</head>
<body>

<script type="text/php">
	if (isset($pdf)) {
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
		$pdf->add_object($foot, 'all');

		$text = "PP {PAGE_NUM} de {PAGE_COUNT}";

		// Center the text
		$width = Font_Metrics::get_text_width('PP 1 de 2', $font, $size);
		$pdf->page_text($w / 2 - $width / 2, $y, $text, $font, $size, $color);

	}
</script>

<?php
//************************
//     Encabezado
//************************
$estilo1 = "style='color: #111111;background: #EEEEEE;border-top: 1px solid black;font-size: 8pt;text-align:center;' ";
$estilo2 = "style='text-align:center;' ";
$encabezado = <<<encabezado
	<table style="width: 100%;" class="header">
		<td valign='bottom'><h1 style="text-align: left">Evaluaci&oacute;n de Desempe&ntilde;o</h1></td>
		<td valign='bottom'><h1 style="text-align: left">Fecha: ${fecha} </h1></td>
		<td valign='bottom'><h1 style="text-align: right">N&uacute;mero: ${numero}</h1></td>
	</table>
	<table style="width: 100%;" class="change_order_items" >
		<tr>
			<th colspan="6" style='text-align:left;'>I DATOS DEL EVALUADO</th>
		</tr><tr>
			<td ${estilo1}>NOMBRE</td>
			<td ${estilo2}>${nombre2}</td>
			<td ${estilo1}>C.I.:</td>
			<td ${estilo2}>${cedula2}</td>
			<td ${estilo1}>FECHA DE INGRESO</td>
			<td ${estilo2}>${ingreso2}</td>
		</tr>
	</table>
	<table style="width: 100%;" class="change_order_items" >
		<tr>
			<td ${estilo1}>CARGO</td>
			<td ${estilo2}>${dcargo2}</td>
			<td ${estilo1} colspan="2">DEPARTAMENTO</td>
			<td ${estilo2} colspan="2">${depa2}</td>
		</tr>
	</table>
	<table style="width: 100%;" class="change_order_items" >
		<tr>
			<th colspan="6" style='text-align:left;'>II DATOS DEL EVALUADOR</th>
		</tr><tr>
			<td ${estilo1}>NOMBRE</td>
			<td ${estilo2}>${nombre1}</td>
			<td ${estilo1}>C.I.:</td>
			<td ${estilo2}>${cedula1}</td>
			<td ${estilo1}>NIVEL</td>
			<td ${estilo2}>GERENCIA</td>
		</tr>
	</table>
	<table style="width: 100%;" class="change_order_items" >
		<tr>
			<td ${estilo1}>CARGO</td>
			<td ${estilo2}>${dcargo1}</td>
			<td ${estilo1} colspan="2">DEPARTAMENTO</td>
			<td ${estilo2} colspan="2">${depa1}</td>
		</tr>
	</table>
	<br>

encabezado;
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$encabezado_tabla=<<<encabezado_tabla
	<table class="change_order_items">
		<thead>
			<tr>
				<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;width:30pt;' >Nro.</th>
				<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;' >Valoraci&oacute;n</th>
				<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;width:40pt;' >Ponderacion</th>
				<th style='color: #111111;background: #EEEEEE;border: 1px solid black;font-size: 8pt;width:40pt;' >Base</th>
			</tr>
		</thead>
		<tbody>
encabezado_tabla;
//Fin Encabezado Tabla

//************************
//     Pie Pagina
//************************
$pie_final=<<<piefinal
		</tbody>

		<tfoot style='border:1px solid;background:#EEEEEE;'>
			<tr>
   
			</tr>
		</tfoot>
	</table>
piefinal;

$pie_continuo=<<<piecontinuo
		</tbody>
		<tfoot>
			<tr>
				<td colspan="5" style="text-align: right;">CONTINUA...</td>
			</tr>
		</tfoot>
	</table>
<div style="page-break-before: always;"></div>
piecontinuo;
//Fin Pie Pagina

$mod     = $clinea = false;
$npagina = true;
$i       = 0;
$grupo   = 'XXXXXX';
$grupoa  = '';
$tnota   = 0;
$tbase   = 0;
$titems  = 0;
$prom1   = 0;
$prom2   = 0;
$porcen  = 0;
foreach ($detalle AS $items){ $i++;
	do {
		if($npagina){
			$this->incluir('X_CINTILLO');
			echo $encabezado;
			echo $encabezado_tabla;
			$npagina=false;
		}
	   if ( $grupo <> $items->grupo ){
			$grupo  = $items->grupo;
			$grupod = $this->us_ascii2html(trim($items->grupo)); 
			if ($i > 1){
				$tp = nformat($tnota*100/$tbase);
?>
			<tr>
				<td style='border-top:1px solid;text-align:right;font-size:10pt;' colspan="2">Parcial Alcanzado: <?php echo  $tp; ?>%</td><td style="text-align: center;font-size:10pt;border:1pt solid;"><?php echo $tnota; ?></td><td style="text-align: center;font-size:10pt;border:1pt solid;"><?php echo $tbase; ?></td>
			</tr>
<?php
		   } else {
				$porcen = $items->porcentaje;
			}
?>
			<tr>
				<td colspan="4" style="text-align: left;font-size:12pt;border:1pt solid;"><?php echo $grupod.' '.$items->porcentaje.'%' ?></td>
			</tr>
<?php
			$tnota   = 0;
			$tbase   = 0;
			$titems  = 0;
			$prom1   = 0;
			$prom2   = 0;
	   }
?>
			<tr class="<?php if(!$mod) echo 'even_row'; else  echo 'odd_row'; ?>">
				<td style="text-align: center"><?php echo ($clinea)? '': $i; ?></td>
				<td>
					<?php
					if(!$clinea){
						$descrip = $this->us_ascii2html(trim($items->descrip));
						$descrip = str_replace("\r",'',$descrip);
						$descrip = str_replace(array("\t"),' ',$descrip);
						$descrip = wordwrap($descrip,130,"\n");
						$arr_des = explode("\n",$descrip);
					}

					while(count($arr_des)>0){
						$uline   = array_shift($arr_des);
						echo $uline.'<br>';
						$lineas++;
						if($lineas >= $maxlin && count($detalle)!=$i){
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
				<td style="text-align: center;"><?php echo ($clinea)? '': nformat($items->nota,0); ?></td>
				<td style="text-align: center;" ><?php echo ($clinea)? '': nformat($items->base,0);  ?></td>
			</tr>
<?php
		$tnota   += $items->nota;
		$tbase   += $items->base;
		$titems  += $items->base;
	   
		if($npagina){
			echo $pie_continuo;
		}else{
			$mod = ! $mod;
		}
	} while ($clinea);
}
$tp = nformat($tnota*100/$tbase);
?>
			<tr style='font-size:10pt;'>
				<td style='border-top:1px solid;text-align:right;' colspan="2">Parcial Alcanzado: <?php echo  $tp; ?>%</td><td style="text-align: center;font-size:10pt;border:1pt solid;"><?php echo $tnota; ?></td><td style="text-align: center;font-size:10pt;border:1pt solid;"><?php echo $tbase; ?></td>
			</tr>
	</table>
<span style='font-size:11pt;font-weight: bold;'><i>RESUMEN</i></span>
<table width='100%'>
   <tr>
	  <td>
<table class="change_order_items" style='font-size:11pt;'>
<tr style='font-size:8pt;background: #EEEEEE;'><th>Grupo</th><th>Ponderacion</th><th>Porcentaje</th><th>Parcial</th></tr>

<?php
$ptotal = 0;
foreach($totales AS $res){ 
	echo "<tr style='font-size:8pt;'>";
	echo "<td>".$res['grupo'].'</td>';
	echo "<td style='text-align:center;'>".$res['nota'].'/'.$res['base'].'</td>';
	echo "<td style='text-align:center;'>".nformat($res['porcentaje']).'%</td>';
	echo "<td style='text-align:center;'>".nformat($res['prom2']).'%</td>';
	$ptotal += $res['prom2'];
 	echo "</tr>";
}


//echo "<tr style='font-size:14pt;'><td colspan='3' style='text-align:right;border-top:1px solid;'>Total: </td><td style='text-align:center;border-top:1px solid;'>".nformat($ptotal)."%</td></tr>";
?>
</table>
</td>
<td style='text-align:center;'>
<?php
echo "<span style='text-align:center;font-size:18pt;'>Resultado: <b>".nformat($ptotal)."%</b></span>";
?>
</td>
</tr>
</table>
<table style='font-size:8pt;width:100%;border:1px solid;'>
	<tr style='background: #EEEEEE;font-size:8pt;'>
		<!--th style='width:50%;'>Comentarios del Evaluador</th-->
		<th>Comentarios del Evaluado</th>
	</tr>
	<tr>
		<!--td style='width:50%;'><?php echo $comenta1; ?></td-->
		<td><?php echo $comenta2; ?></td>
	</tr>
</table>

<table style='font-size:8pt;width:100%;'>
	<tr style='font-size:8pt;'>
		<td style='height:50px;width:50%;text-align: center;'></td>
		<td style='text-align: center;'></td>
	</tr><tr>
		<td style='text-align: center;border-top:1px solid;'>Firma del Evaluador</td>
		<td style='text-align: center;border-top:1px solid;'>Firma del Evaluado</td>
	</tr>
</table>
</body>
</html>
