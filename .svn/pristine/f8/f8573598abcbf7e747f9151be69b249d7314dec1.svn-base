<?php
$anio = date('Y');
if(date('m') < 10) $anio = $anio-1;



//Concepto de retencion ISLR
//$sql = "SELECT concepto FROM conc WHERE (encab2 REGEXP '[Ii]\\.?[Ss]\\.?[Ll]\\.[Rr]\\.?' OR encab1 REGEXP '[Ii]\\.?[Ss]\\.?[Ll]\\.[Rr]\\.?') AND MID(concepto,1,1)<>'9' LIMIT 1";
$sql = "SELECT concepto FROM conc WHERE (encab2 LIKE '%I.S.L.R.%' OR encab1 LIKE '%I.S.L.R.%') AND MID(concepto,1,1)<>'9' LIMIT 1";
$concepto = $this->datasis->dameval($sql);
$fdesde   = date('Y-m-d', mktime(0, 0, 0, 1, 1, $anio));
$fhasta   = date('Y-m-d', mktime(0, 0, 0,12,31, $anio));

// Por trimestres
$pini = $anio.'0101';
$pend = $anio.'0331';

$sini = $anio.'0401';
$send = $anio.'0631';

$tini = $anio.'0701';
$tend = $anio.'0931';

$cini = $anio.'1001';
$cend = $anio.'1231';


$id = 0;
if(count($parametros)>0){
	$id     = $parametros[0];
	$dbid   = $this->db->escape($id);
	$codigo = $this->datasis->dameval('SELECT TRIM(codigo) AS codigo FROM pers WHERE id='.$dbid);
	if(empty($codigo)) show_error('Trabajador no valido id: '.$id); 

	if(count($parametros) > 1){  // POR TRIMESTRE
		if( $parametros[1] == '1' ){
			$fdesde   = $pini;
			$fhasta   = $pend;
		}elseif( $parametros[1] == '2' ){
			$fdesde   = $sini;
			$fhasta   = $send;
		}elseif( $parametros[1] == '3' ){
			$fdesde   = $tini;
			$fhasta   = $send;
		}elseif( $parametros[1] == '4' ){
			$fdesde   = $cini;
			$fhasta   = $cend;
		}
	}
}else{
	$codigo = '';
}

$dbfdesde = $this->db->escape($fdesde);
$dbfhasta = $this->db->escape($fhasta);
$hufdesde = dbdate_to_human($fdesde);
$hufhasta = dbdate_to_human($fhasta);

$maxlin=20; //Maximo de lineas de items.

$rif             = htmlspecialchars(trim($this->datasis->traevalor('RIF')));
$cintillo_titulo1= $this->us_ascii2html(trim($this->datasis->traevalor('TITULO1')));
$cintillo_titulo2= $this->us_ascii2html(trim($this->datasis->traevalor('TITULO2')));
$cintillo_titulo3= $this->us_ascii2html(trim($this->datasis->traevalor('TITULO3')));

$cintillo_titulo2= htmlspecialchars(preg_replace('/[Rr][Ii][Ff] *:? *[VJPGvjpg][0-9\-]+/', ' ', $cintillo_titulo2));
$cintillo_titulo3= htmlspecialchars(preg_replace('/[Rr][Ii][Ff] *:? *[VJPGvjpg][0-9\-]+/', ' ', $cintillo_titulo3));


if(!$this->db->table_exists('meses')){
	$nmese = array('ENERO','FEBRERO','MARZO', 'ABRIL','MAYO', 'JUNIO','JULIO', 'AGOSTO', 'SEPTIEMBRE','OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE');
	$mSQL="CREATE TABLE `meses` (
		`mes` INT(11) NOT NULL,
		`nombre` VARCHAR(50) NULL DEFAULT NULL,
		PRIMARY KEY (`mes`)
	)
	ENGINE=MyISAM";
	$this->db->simple_query($mSQL);

	foreach($nmese as $id=>$nom){
		$this->db->set('mes'   , $id+1);
		$this->db->set('nombre', $nom);
		$this->db->insert('meses');
	}
}
?><html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" >
<title>RELACI&Oacute;N DE RETENCIONES DE ISLR TRABAJADOR</title>
</head>
<body style="margin-left: 30px; margin-right: 30px; margin-top: 20px; margin-bottom: 20px;">

<?php
$eol = false;
$dbconcepto = $this->db->escape($concepto);
if($id>0){
	$obj  = new stdClass();
	$obj->codigo=$codigo;
	$result = array($obj);
}else{
	$mSQL = "SELECT a.codigo FROM pers a WHERE b.fecha BETWEEN ${dbfdesde} AND ${dbfhasta} GROUP BY codigo";
	$_query = $this->db->query($mSQL);
	if($_query->num_rows() == 0) show_error('No se consiguieron proveedores con retenciones');
	$result = $_query->result();
}
$fr=false;
foreach($result as $_row){
	if($fr){ echo '<div style="page-break-before: always;"></div>';}
	$fr=true;

	$dbcodigo  = $this->db->escape($_row->codigo);
	$mSQL = "SELECT codigo, CONCAT_WS(' ',TRIM(nombre),TRIM(apellido)) AS nomfis,
		CONCAT_WS(' ',TRIM(direc1),TRIM(direc2),TRIM(direc3)) AS direccion, telefono, rif
	FROM pers WHERE codigo=${dbcodigo}";

	$mSQL_1 = $this->db->query($mSQL);
	if($mSQL_1->num_rows()==0) continue;
	$row = $mSQL_1->row();

	$codigo    = $this->us_ascii2html(trim($row->codigo    ));
	$nombre    = $this->us_ascii2html(trim($row->nomfis    ));
	$direccion = $this->us_ascii2html(trim($row->direccion ));
	$telefono  = $this->us_ascii2html(trim($row->telefono  ));
	$rif       = $this->us_ascii2html(trim($row->rif       ));

	$lineas = 0;
	$uline  = array();

	$mSQL="SELECT aa.nombre, bb.totalp, bb.retenido, bb.tasa
	FROM meses AS aa
	LEFT JOIN (
		SELECT
			codigo, MONTH(a.fecha) mes,
			SUM(a.valor) AS monto,
			SUM((b.grupo LIKE  '%X%')*(b.tipo='A')*a.valor) AS totalp,
			SUM((a.concepto=${dbconcepto})*ABS(a.valor)) AS retenido,
			ROUND(SUM((a.concepto=${dbconcepto})*ABS(a.valor))*100/SUM((b.grupo LIKE  '%X%')*(b.tipo='A')*a.valor),2) AS tasa
		FROM nomina AS a
		JOIN conc   AS b ON a.concepto=b.concepto
		WHERE a.fecha BETWEEN ${dbfdesde} AND ${dbfhasta}  AND a.codigo=${dbcodigo}
		GROUP BY MONTH(a.fecha)
	) AS bb ON aa.mes=bb.mes";

	$mSQL_2 = $this->db->query($mSQL);
	if($mSQL_2->num_rows() == 0) show_error('Error en registro');
	$detalle  = $mSQL_2->result();
?>
<div style='font-size:0.6em; font-family: "verdana", "sans-serif";'>
<?php
//**************************************************************
//     Encabezado
//
$encabezado = $this->incluir('X_CINTILLO')."
	<br><br>
	<table style='width:90%; border-collapse: collapse;' align='center'>
		<tr style='font-weight:bold;font-size:2em;'>
			<td style='text-align:center;font-size:16px;'>Comprobantes de retencones del ISLR anual para personas naturales receptoras de sueldos y demas remuneraciones similares</td>
		</tr><tr>
			<td style='text-align:center;font-weight:bold;font-size:16px;'>Ejercicio gravable desde ${hufdesde} hasta ${hufhasta}</td>
		</tr>
	</table>
	<br><br>
	<table style='width:90%; border-collapse: collapse;'  align='center'>
		<tr>
			<td width='100'>Beneficiario de los pagos o abonos en cuenta</td>
			<td><b style='font-size:1.2em;'>${nombre}</b></td>
		</tr><tr>
			<td>Nro. de rif</td>
			<td><b>${rif}</b></td>
		</tr><tr>
			<td>Tel&eacute;fono</td>
			<td><b>${telefono}</b></td>
		</tr><tr>
			<td>Direcci&oacute;n</td>
			<td><b>${direccion}</b></td>
		</tr>
	</table>
";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$encabezado_tabla="
<br><br>
	<table style='padding-top:0; border-collapse: collapse; width:90%;' align='center'>
		<thead>
			<tr style='background: #EEEEEE;border: 1px solid black; font-size: 12px;' >
				<th style='border: 1px solid black;'>Mes</th>
				<th style='border: 1px solid black;'>Remuneraciones pagadas o abonadas en cuenta</th>
				<th style='border: 1px solid black;'>%</th>
				<th style='border: 1px solid black;'>Impuesto</th>
				<th style='border: 1px solid black;'>Remuneraciones pagadas o abonadas en cuenta acumulados</th>
				<th style='border: 1px solid black;'>Impuesto retenido acumulado</th>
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
				<td colspan="7" style="text-align: right;">Continua...</td>
			</tr>
		</tfoot>
	</table>
<div style="page-break-before: always;"></div>
piecontinuo;
//Fin Pie Pagina

$mod = $clinea = false;
$npagina = true;
$i = $acum = 0;
$totales = array('totalp'=>0,'base'=>0,'retenido'=>0);
foreach($detalle as $items){ $i++;
	do{
		if($npagina){
			echo $encabezado;
			echo $encabezado_tabla;
			$npagina=false;
		}

		$lineas++;
		if($lineas >= $maxlin){
			$lineas =0;
			$npagina=true;
		}

		echo ($mod)? "<tr style='font-size: 12px;background: #CCCCCC'>": "<tr style='font-size: 12px;background: #FFFFFF'>";
?>
			<td style="text-align: left;border-left:1px solid black;"><?php echo ucfirst(strtolower($items->nombre)); ?></td>
			<td style="text-align: right;"><?php echo ($clinea)? '': ($items->totalp  == 0)? '-': nformat($items->totalp);  $totales['totalp'] += $items->totalp; ?></td>
			<td style="text-align: right;"><?php echo ($clinea)? '': ($items->tasa    == 0)? '-': snformat($items->tasa); ?></td>
			<td style="text-align: right;"><?php echo ($clinea)? '': ($items->retenido== 0)? '-': nformat($items->retenido); $totales['retenido'] += $items->retenido; ?></td>
			<td style="text-align: right;"><?php echo ($clinea)? '': ($totales['totalp'] == 0)?   '-': nformat($totales['totalp']);   ?></td>
			<td style="text-align: right;"><?php echo ($clinea)? '': ($totales['retenido'] == 0)? '-': nformat($totales['retenido']); ?></td>
		</tr>
<?php
		if($npagina){
			echo $pie_continuo;
		}else{
			$mod = ! $mod;
		}
	}while($clinea);
}

echo $pie_final;
?>
<br><br>
<table width="90%" style="border-collapse: collapse;"  align='center'>
	<tr>
		<td style="text-align:center; border-style:solid; border-width:1px;width:30%;" valign="bottom">
		   <br><br><br><br><br><?php echo $cintillo_titulo1; ?>
		</td>
		<td style="text-align:center; border-style:solid; border-width:1px;width:30%;" valign="bottom">
		   <br><br><br><br><br>
		   <table style='width:100%'><tr><td>Lugar:</td><td>Fecha:</td><td>Firma:</td></tr></table>
		</td>
	</tr>
</table>
</div>
<?php
} ?>
</body>
</html>
