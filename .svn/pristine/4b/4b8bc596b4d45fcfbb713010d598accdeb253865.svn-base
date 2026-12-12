<?php
if(isset($parametros[2])){
	$nnomina   = $parametros[2];
	$dbnnomina = $this->db->escape($nnomina);
	$cana      = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM nomina WHERE numero=${dbnnomina}"));
	if($cana==0) show_error('No existe ninguna nomina con el numero '.$nnomina);
	$tabla = 'nomina';
	$addsel= ',a.transac';
	$g_ww  = "AND numero=${dbnnomina}";
	$g_wwa = "AND a.numero=${dbnnomina}";
}else{
	$cana = intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM prenom'));
	if($cana==0) show_error('No existe ninguna prenomina');
	$tabla = 'prenom';
	$g_ww  = $g_wwa = $addsel = '';
}

$tit = 'PAGO DE NOMINA';
$rif = htmlspecialchars(trim($this->datasis->traevalor('RIF')));

$cintillo_titulo1= $this->us_ascii2html(trim($this->datasis->traevalor('TITULO1')));
$cintillo_titulo2= $this->us_ascii2html(trim($this->datasis->traevalor('TITULO2')));
$cintillo_titulo3= $this->us_ascii2html(trim($this->datasis->traevalor('TITULO3')));
$cintillo_titulo2= htmlspecialchars(preg_replace('/[Rr][Ii][Ff] *:? *[VJPGvjpg][0-9\-]+/', ' ', $cintillo_titulo2));
$cintillo_titulo3= htmlspecialchars(preg_replace('/[Rr][Ii][Ff] *:? *[VJPGvjpg][0-9\-]+/', ' ', $cintillo_titulo3));

$ndesde=$nhasta=0;
//Comentar para eliminar la paginacion.
if(isset($parametros[0])){ $ndesde = intval($parametros[0]); }
if(isset($parametros[1])){ $nhasta = intval($parametros[1]); }

//Maximo de lineas de items.
$sql="SELECT MAX(aa.cana) FROM (
	SELECT codigo, COUNT(*) AS cana
	FROM ${tabla}
	WHERE MID(concepto,1,1)<>'9' AND valor<>0 ${g_ww} GROUP BY codigo) AS aa";
$maxrow=intval($this->datasis->dameval($sql));
if($maxrow<=15){
	$ba = false;
	$maxlin=15;
}else{
	$ba = true;
	$maxlin=45;
}
?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>Recibo de N&oacute;mina</title>
</head>
<body style="margin-left: 30px; margin-right: 30px; margin-top: 20px; margin-bottom: 20px;">
<?php
$eol = false;
$sql = "SELECT codigo FROM ${tabla}  WHERE valor<>0 ${g_ww} GROUP BY codigo";
if($ndesde+$nhasta>0){
	$sql .= " LIMIT ${ndesde},${nhasta}";
}
$_query = $this->db->query($sql);
$nitems = $_query->num_rows();
foreach ($_query->result() as $_row){ $nitems--;
	echo ($eol)? '<br>' : '';
	$dbcodigo  = $this->db->escape($_row->codigo);

	$mSQL = "SELECT
		a.contrato,
		b.nombre AS ncontrato,
		CONCAT_WS(' ',TRIM(c.nombre),TRIM(c.apellido)) AS nombre,
		c.nacional,
		TRIM(c.cedula) AS cedula,
		c.ingreso,
		a.codigo,
		d.descrip AS cargo,
		a.fecha,
		c.enlace,
		b.tipo,
		a.fechap,
		c.sueldo,
		b.prestamos ${addsel}
	FROM ${tabla} AS a
	JOIN noco   AS b ON a.contrato=b.codigo
	JOIN pers   AS c ON a.codigo=c.codigo
	JOIN carg   AS d ON c.cargo=d.cargo
	WHERE a.codigo=${dbcodigo} AND a.valor<>0
	AND MID(a.concepto,1,1)<>'9' ${g_wwa}
	LIMIT 1";

	$mSQL_1 = $this->db->query($mSQL);
	if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
	$row = $mSQL_1->row();

	$tipo      = trim($row->tipo);
	$pprestamo = strtoupper($row->prestamos);
	$contrato  = $this->us_ascii2html(trim($row->contrato));
	$ncontrato = $this->us_ascii2html(trim($row->ncontrato));
	$nombre    = $this->us_ascii2html($row->nombre);
	$nacional  = $this->us_ascii2html(trim($row->nacional));
	$cedula    = (preg_match('/^[0-9]+$/',$row->cedula))? number_format($row->cedula,0,'', '.') : $row->cedula;
	$ingreso   = $row->ingreso;
	$hingreso  = dbdate_to_human($ingreso);
	$fecha     = $row->fecha;
	$enlace    = $row->enlace;
	$hfecha    = dbdate_to_human($fecha);
	$codigo    = $this->us_ascii2html(trim($row->codigo));
	$cargo     = $this->us_ascii2html(trim($row->cargo));
	$fechap    = dbdate_to_human($row->fechap);

	//$nsize     = 2.1-round(strlen($row->nombre)*0.0375,2);
	//if($nsize<0.5) $nsize = 0.5;
	$nsize     = 1;

	$datetime1 = new DateTime($ingreso);
	$datetime2 = new DateTime($fecha);
	$interval  = date_diff($datetime1, $datetime2);

	$antiguedad = '';
	if($interval->y >1 ) $antiguedad .= $interval->y.' A&ntilde;os '; else $antiguedad .= $interval->y.' A&ntilde;o ';
	if($interval->m >1 ) $antiguedad .= $interval->m.' meses y '    ; else $antiguedad .= $interval->m.' mes y ';
	if($interval->d >1 ) $antiguedad .= $interval->d.' d&iacute;as '; else $antiguedad .= $interval->d.' d&iacute;a ';
	$tiponoms = '';

	if($tipo=='M'){
		$tiponoms = 'MENSUAL';
		$dias = $datetime2->format('d')-1;
		$msueldo = $row->sueldo;
	}elseif($tipo=='Q'){
		$tiponoms = 'QUINCENAL';
		if($datetime2->format('d')==31){
			$dias = 15;
		}elseif($datetime2->format('d')==29){
			$dias = 13;
		}elseif($datetime2->format('d')==28){
			$dias = 12;
		}else{
			$dias = 14;
		}
		$msueldo = $row->sueldo*2;
	}elseif($tipo=='S'){
		$tiponoms = 'SEMANAL';
		$dias = 6;
		$msueldo = 30*$row->sueldo/7;
	}elseif($tipo=='B'){
		$tiponoms = 'BISEMANAL';
		$dias = 14;
		$msueldo = 14*$row->sueldo/7;
	}elseif($tipo=='O'){
		$dias = $msueldo = 0;
	}else{
		$dias = $msueldo = 0;
	}

	$periodo = '';
	if($dias>0){
		$datetime2->sub(new DateInterval('P'.$dias.'D'));
		$datetime2->format('d');
		$periodo   = 'PERIODO '.$datetime2->format('d').' AL '.$hfecha;
	}

	$dbfecha   = $this->db->escape($fecha);
	$dbenlace  = $this->db->escape($enlace);

	$lineas = 0;
	$uline  = array();

	/*$mSQL="SELECT
		TRIM(concepto) AS concepto,
		IF(monto=valor,0,monto) AS monto,
		descrip,
		(valor>0)*valor AS asigna,
		(valor<0)*valor AS deduc
	FROM ${tabla}
	WHERE codigo=${dbcodigo} AND valor<>0
	AND MID(concepto,1,1)<>'9' ${g_ww}";*/

	$mSQL="SELECT
		TRIM(a.concepto) AS concepto,
   		IF(COALESCE(b.crecibo,'N')='N', 0, IF(TRIM(MID(a.descrip,1,2)) REGEXP '^[0-9]+', TRIM(MID(a.descrip,1,2)),IF(a.monto = a.valor, 0, a.monto))) AS monto,
		IF(TRIM(MID(a.descrip,1,2)) REGEXP '^[0-9]+', TRIM(MID(a.descrip,3,50)), a.descrip) descrip,
		(a.valor>0)*a.valor AS asigna,
		(a.valor<0)*a.valor AS deduc
	FROM ${tabla}  AS a
	LEFT JOIN conc AS b ON a.concepto=b.concepto
	WHERE a.codigo=${dbcodigo} AND a.valor<>0
	AND MID(a.concepto,1,1)<>'9' ${g_ww}";

	$mSQL_2 = $this->db->query($mSQL);
	if($mSQL_2->num_rows()==0) show_error('Error en registro');
	$detalle  = $mSQL_2->result();

	if($tabla=='nomina'){
		$dbtransac = $this->db->escape($row->transac);
		$mSQL = "SELECT
			b.tipo_doc,
			MIN(b.numero) mnumer,
			MAX(b.numero) numero,
			SUM(b.monto)  monto,
			SUM(a.abono)  abonos,
			SUM(a.abono)  cuota,
			SUM(b.monto-b.abonos) AS saldo
		FROM itccli AS a
		JOIN smov   AS b ON a.numccli=b.numero AND a.tipoccli=b.tipo_doc AND a.cod_cli=b.cod_cli
		WHERE b.cod_cli=${dbenlace} AND b.transac=${dbtransac}
		GROUP BY b.tipo_doc";
	}else{
		$mSQL = "SELECT
			b.tipo_doc,
			MIN(b.numero) mnumer,
			MAX(b.numero) numero,
			SUM(b.monto)  monto,
			SUM(b.abonos) abonos,
			SUM(a.cuota)  cuota,
			SUM(b.monto-b.abonos) AS saldo
		FROM pres AS a
		JOIN smov AS b ON a.cod_cli=b.cod_cli AND a.tipo_doc=b.tipo_doc AND a.numero=b.numero
		WHERE a.cod_cli=${dbenlace} AND b.monto>b.abonos AND a.apartir<=${dbfecha}";
		if($pprestamo != 'S') $mSQL .= " AND b.monto=0";
		$mSQL .= " GROUP BY b.tipo_doc";
	}

	$mSQL_3   = $this->db->query($mSQL);
	$detalle3 = $mSQL_3->result();

	$totales=array('asigna'=>0,'deduc'=>0,'pres'=>0);
?>
<div style='font-size:0.6em; font-family: "verdana", "sans-serif";'>
<?php
//************************
//     Encabezado
//************************
$encabezado = "<br>
	<table style='width:100%; border-collapse: collapse;'>
		<tr style='font-weight:bold;font-size:1.8em;'>
			<td style='text-align:left ;'>${cintillo_titulo1}</td>
			<td style='text-align:right;'>${tit} ${tiponoms}</td>
		</tr><tr>
			<td style='text-align:left ;' >${cintillo_titulo2}<br>${cintillo_titulo3} Rif: ${rif}</td>
			<td style='text-align:right;font-weight:bold;font-size:1.2em;'>${periodo}</td>
		</tr>
	</table>
	<table style='width:100%; border-collapse: collapse;'>
		<tr>
			<td>Obra/Contrato</td>
			<td><b>${ncontrato}</b></td>
			<td>Fecha</td>
			<td><b>${hfecha}</b></td>
			<td>F.Pago</td>
			<td><b>${fechap}</b></td>
		</tr><tr>
			<td>Trabajador</td>
			<td><b style='font-size:${nsize}em;'>${nombre}</b></td>
			<td>C&eacute;dula</td>
			<td><b>${nacional}-${cedula}</b></td>
			<td>Cod.</td>
			<td><b>${codigo}</b></td>
		</tr><tr>
			<td>Cargo</td>
			<td><b>${cargo}</b></td>
			<td>Antig&uuml;edad</td>
			<td><b>${antiguedad}</b></td>
			<td>Ingreso</td>
			<td><b>${hingreso}</b></td>
		</tr>
	</table>";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$encabezado_tabla="
	<table style='padding-top:0; border-collapse: collapse; width:100%;'>
		<thead>
			<tr style='background: #EEEEEE;border: 1px solid black; font-size: 1.1em;' >
				<th>C&oacute;digo</th>
				<th>Cantidad</th>
				<th>Descripci&oacute;n del pago</th>
				<th>Asignaci&oacute;n</th>
				<th>Deducci&oacute;n</th>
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
				<td colspan="5" style="text-align: right;">CONTINUA...</td>
			</tr>
		</tfoot>
	</table>
<div style="page-break-before: always;"></div>
piecontinuo;
//Fin Pie Pagina

$mod     = $clinea = false;
$npagina = true;
$i       = $gpres = 0;
foreach ($detalle as $items){
	if($tabla=='nomina' && $items->concepto=='PRES'){
		$gpres = floatval($items->deduc);
		continue;
	}else{
		$i++;
	}
	do {
		if($npagina){
			echo $encabezado;
			echo $encabezado_tabla;
			$npagina=false;
		}
?>
			<tr>
				<td style="text-align: center;"><?php echo $items->concepto; ?></td>
				<td style="text-align: center;"><?php
					if($items->monto!=0){
						echo str_replace(',00','',nformat($items->monto));
					}else{
						echo '--';
					}
				?></td>
				<td>
					<?php
					if(!$clinea){
						$descrip = trim($items->descrip);
						$descrip = str_replace("\r",'',$descrip);
						$descrip = str_replace(array("\t"),' ',$descrip);
						$descrip = wordwrap($descrip,40,"\n");
						$arr_des = explode("\n",$descrip);
					}

					while(count($arr_des)>0){
						$uline   = array_shift($arr_des);
						echo $this->us_ascii2html($uline).'<br>';
						$lineas++;
						if($lineas >= $maxlin  && count($detalle)!=$i){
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
				<td style="text-align: right;"><?php echo ($clinea)? '': ($items->asigna==0)? '-': nformat($items->asigna); $totales['asigna'] += $items->asigna; ?></td>
				<td style="text-align: right;"><?php echo ($clinea)? '': ($items->deduc ==0)? '-': nformat($items->deduc) ; $totales['deduc']  += $items->deduc;  ?></td>
			</tr>
<?php
		if($npagina){
			echo $pie_continuo;
		}else{
			$mod = ! $mod;
		}
	} while ($clinea);
}

for(1;$lineas<$maxlin;$lineas++){ ?>
			<tr>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
			</tr>
<?php
	$mod = ! $mod;
}
echo $pie_final;
?>

<table width="100%" style="border-collapse: collapse;" >
	<tr>
		<td style="text-align:center; border-style:solid; border-width:1px;width:30%;" valign="bottom"><br><br><br><br><br><br><br>
			Recibi Conforme:
		</td>
		<td style="text-align:center; border-style:solid; border-width:1px;width:30%;">
			<table colspan='100%'>
				<tr>
					<td colspan='3'>Pr&eacute;stamos:</td>
				</tr>
				<?php foreach ($detalle3 as $pres){ $i++; if($pres->saldo<0){ $pres->saldo=0; } ?>
				<tr>
					<td><?php echo trim($pres->tipo_doc);
						if($pres->numero==$pres->mnumer){
							echo $pres->numero;
						}else{
							echo ' '.$pres->mnumer.'-'.$pres->numero;
						}
					?></td>
					<td><?php echo nformat($pres->saldo); ?></td>
					<td><?php echo '-'.nformat(abs($pres->cuota)); $totales['pres'] += $pres->cuota; ?></td>
				</tr>
				<?php }
				if($tabla=='nomina' && $gpres-$totales['pres'] != 0){
					$totales['pres'] = $gpres;
				}
				?>
			</table>
		</td>
		<td style="text-align: right; border-style:solid; border-width:1px;background: #EEEEEE;">
			<table style='margin-left:auto'>
				<tr>
					<td>Total Asignaciones</td>
					<td style="text-align: right;"><?php echo nformat($totales['asigna']); ?>&nbsp;</td>
				</tr><tr>
					<td>Total Deducciones</td>
					<td style="text-align: right;"><?php echo nformat($totales['deduc']); ?>&nbsp;</td>
				</tr><tr style='font-weight:bold;font-size:1.05em;'>
					<td>TOTAL NOMINA</td>
					<td style="text-align: right;"><?php echo nformat($totales['asigna']-abs($totales['deduc'])); ?>&nbsp;</td>
				</tr><tr>
					<td>Desc. de Pr&eacute;stamos</td>
					<td style="text-align: right;"><?php echo nformat($totales['pres']); ?>&nbsp;</td>
				</tr><tr style='font-weight:bold;font-size:1.5em;'>
					<td>TOTAL A PAGAR&nbsp;&nbsp;</td>
					<td style="text-align: right;"><?php echo nformat($totales['asigna']-abs($totales['deduc'])-abs($totales['pres'])); ?>&nbsp;</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
</div>
<?php
	if($nitems>0){
		echo ($eol || $ba)? '<div style="page-break-before: always;"></div>' : '';
		$eol = !$eol;
	}
} ?>
</body>
</html>
