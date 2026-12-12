<?php
$anio = date('Y');
if(date('m') < 10) $anio = $anio-1;

$fdesde   = date('Y-m-d', mktime(0, 0, 0, 1, 1, $anio));
$fhasta   = date('Y-m-d', mktime(0, 0, 0,12,31, $anio));
$dbfdesde = $this->db->escape($fdesde);
$dbfhasta = $this->db->escape($fhasta);
$hufdesde = dbdate_to_human($fdesde);
$hufhasta = dbdate_to_human($fhasta);

$id = 0;
if(count($parametros)>0){
	$id   = $parametros[0];
	$dbid = $this->db->escape($id);
	$proveed = $this->datasis->dameval('SELECT proveed FROM sprv WHERE id='.$dbid);
	if(empty($proveed)){ show_error('Proveedor no valido'); }
}else{
	$proveed='';
}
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
<title>RELACI&Oacute;N DE RETENCIONES DE ISLR</title>
</head>
<body style="margin-left: 30px; margin-right: 30px; margin-top: 20px; margin-bottom: 20px;">

<?php
$eol = false;

if($id>0){
	$obj  = new stdClass();
	$obj->proveed=$proveed;
	$result = array($obj);
}else{
	$mSQL = "
	SELECT aa.proveed FROM (
		SELECT a.proveed
		FROM gser a
		LEFT JOIN rete b ON a.creten=b.codigo
		JOIN meses c ON MONTH(a.fecha)=c.mes
		WHERE a.reten>0 AND a.fecha BETWEEN ${dbfdesde} AND ${dbfhasta}
	UNION ALL
		SELECT a.cod_prv AS proveed
		FROM itppro a
		LEFT JOIN rete b ON a.creten=b.codigo
		JOIN meses c ON MONTH(a.fecha)=c.mes
		WHERE a.reten>0 AND a.fecha BETWEEN ${dbfdesde} AND ${dbfhasta}
	UNION ALL
		SELECT
		b.proveed
		FROM gereten AS a
		JOIN scst AS b ON a.idd=b.id AND a.origen='SCST'
		WHERE b.recep BETWEEN ${dbfdesde} AND ${dbfhasta}
	UNION ALL
		SELECT
		b.proveed
		FROM gereten AS a
		JOIN gser AS b ON a.idd=b.id AND a.origen='GSER'
		WHERE b.fecha BETWEEN ${dbfdesde} AND ${dbfhasta}
	) aa
	GROUP BY proveed";
	$_query = $this->db->query($mSQL);
	if($_query->num_rows() == 0) show_error('No se consiguieron proveedores con retenciones');
	$result = $_query->result();
}
$fr=false;
foreach($result as $_row){
	if($fr){ echo '<div style="page-break-before: always;"></div>';}
	$fr=true;

	$dbproveed  = $this->db->escape($_row->proveed);
	$mSQL = "SELECT proveed, TRIM(nomfis) AS nomfis,
		CONCAT_WS(' ',TRIM(direc1),TRIM(direc2),TRIM(direc3)) AS direccion, telefono, rif
	FROM sprv WHERE proveed=${dbproveed}";

	$mSQL_1 = $this->db->query($mSQL);
	if($mSQL_1->num_rows()==0) continue;
	$row = $mSQL_1->row();

	$proveed   = $this->us_ascii2html(trim($row->proveed   ));
	$nombre    = $this->us_ascii2html(trim($row->nomfis    ));
	$direccion = $this->us_ascii2html(trim($row->direccion ));
	$telefono  = $this->us_ascii2html(trim($row->telefono  ));
	$rif       = $this->us_ascii2html(trim($row->rif       ));

	$lineas = 0;
	$uline  = array();

	$mSQL="
		SELECT b.mes, b.nombre, REPLACE(MAX(aa.declaracion),' ','') declaracion,  SUM(aa.totalp) totalp, SUM(aa.base) base, MAX(aa.tasa) tasa, SUM(aa.reten) retenido
		FROM meses b
		LEFT JOIN (
			SELECT COALESCE(b.proveed,c.proveed) AS proveed, MONTH(COALESCE(b.fecha,c.recep)) AS mes, COALESCE(b.serie,c.serie,'') AS declaracion, COALESCE(b.totpre,c.cstotal) AS totalp, a.base, FORMAT(a.porcen,2) AS tasa, a.monto AS reten
                FROM gereten AS a
                JOIN rete AS f ON a.codigorete=f.codigo
                JOIN sprm AS g ON a.transac=g.transac  AND g.cod_prv='RETEN'
                LEFT JOIN gser AS b ON a.origen='GSER' AND a.idd=b.id AND b.proveed=${dbproveed} AND b.tipo_doc <> 'XX'
                LEFT JOIN scst AS c ON a.origen='SCST' AND a.idd=c.id AND c.proveed=${dbproveed} AND c.actuali >= c.fecha
                LEFT JOIN sprv AS d ON b.proveed=d.proveed
                LEFT JOIN sprv AS e ON c.proveed=e.proveed
                WHERE COALESCE(b.id,c.id) IS NOT NULL AND g.fecha BETWEEN ${dbfdesde} AND ${dbfhasta}
			UNION ALL
			SELECT a.proveed, MONTH(a.fecha) mes, IF(d.serie IS NULL, '', d.serie) declaracion, a.totpre totalp, IF(a.breten=0,a.totpre, a.breten) base, IF(b.tari1 IS NULL, 3, b.tari1) tasa, a.reten
				FROM gser a
				LEFT JOIN rete    b ON a.creten = b.codigo
				LEFT JOIN gereten c ON c.idd=a.id
				LEFT JOIN sprm    d ON a.transac=d.transac AND d.cod_prv = 'RETEN'
				WHERE a.tipo_doc <> 'XX' AND a.fecha BETWEEN ${dbfdesde} AND ${dbfhasta} AND a.reten > 0 AND a.proveed = ${dbproveed} AND c.idd IS NULL
			UNION ALL
			SELECT a.proveed, MONTH(a.fecha) mes, IF(d.serie IS NULL, '', d.serie) declaracion, g.precio totalp, g.precio base, IF(f.tipo=1,b.tari1, h.tari1) tasa, 0 reten
				FROM gitser       g
				JOIN gser         a ON g.transac = a.transac AND a.proveed = g.proveed AND a.numero = g.numero
				LEFT JOIN gereten c ON c.idd=a.id
				JOIN mgas         e ON e.codigo = g.codigo
				LEFT JOIN rete    b ON e.reten = b.codigo
				LEFT JOIN rete    h ON e.retej = h.codigo
				JOIN sprv         f ON a.proveed = f.proveed
				LEFT JOIN sprm    d ON EXTRACT(YEAR_MONTH FROM d.fecha) = EXTRACT(YEAR_MONTH FROM a.fecha) AND d.cod_prv = 'RETEN' AND d.tipo_doc = 'AB' AND d.serie IS NOT NULL
				WHERE a.tipo_doc <> 'XX' AND g.fecha BETWEEN ${dbfdesde} AND ${dbfhasta} AND a.reten = 0 AND a.proveed = ${dbproveed} AND IF(f.tipo=1,b.tari1, h.tari1) > 0 AND g.precio < IF(f.tipo=1,b.pama1 , h.pama1) AND c.idd IS NULL
				GROUP BY a.proveed, MONTH(a.fecha), tasa
			UNION ALL
			SELECT a.cod_prv  proveed, MONTH(b.fecha) AS mes, b.serie declaracion, a.breten totalp, a.breten base, d.tari1 tasa, a.reten
				FROM itppro       a
				JOIN sprm         b ON a.transac = b.transac AND b.cod_prv = 'RETEN'
				LEFT JOIN gereten c ON c.idd=a.id
				JOIN rete         d ON a.creten = d.codigo
				WHERE a.tipoppro = 'AB' AND a.cod_prv=${dbproveed} AND a.reten<>0 AND a.fecha BETWEEN ${dbfdesde} AND ${dbfhasta} AND c.idd IS NULL
				GROUP BY a.cod_prv, MONTH(b.fecha), d.tari1
			) aa ON aa.mes = b.mes AND aa.totalp <> 0
		GROUP BY b.mes, aa.tasa";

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
			<td style='text-align:center;font-size:16px;'>RELACI&Oacute;N DE I.S.L.R. RETENIDO (ARC)</td>
		</tr><tr>
			<td style='text-align:center;font-weight:bold;font-size:16px;'>DESDE EL ${hufdesde} HASTA EL ${hufhasta}</td>
		</tr>
	</table>
	<br><br>
	<table style='width:90%; border-collapse: collapse;'  align='center'>
		<tr>
			<td width='100'>NOMBRE O RAZ&Oacute;N SOCIAL</td>
			<td><b style='font-size:1.2em;'>${nombre}</b></td>
		</tr><tr>
			<td>NRO. DE RIF</td>
			<td><b>${rif}</b></td>
		</tr><tr>
			<td>TEL&Eacute;FONO</td>
			<td><b>${telefono}</b></td>
		</tr><tr>
			<td>DIRECCI&Oacute;N</td>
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
				<th style='border: 1px solid black;'>MES</th>
				<th style='border: 1px solid black;'>NRO DE<br>DECLARACI&Oacute;N</th>
				<th style='border: 1px solid black;'>TOTAL<br>PAGO OBJETO<br>A RETENCI&Oacute;N</th>
				<th style='border: 1px solid black;'>BASE<br>IMPONIBLE</th>
				<th style='border: 1px solid black;'>TASA %</th>
				<th style='border: 1px solid black;'>MONTO<br>RETENIDO</th>
				<th style='border: 1px solid black;'>TOTAL<br>ACUMULADO</th>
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
				<td colspan="7" style="text-align: right;">CONTINUA...</td>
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
			<td style="text-align: left;border-left:1px solid black;"><?php echo $items->nombre; ?></td>
			<td style="text-align: center;"><?php echo $this->us_ascii2html($items->declaracion); ?></td>
			<td style="text-align: right;"><?php echo ($clinea)? '': ($items->totalp  == 0)? '-': nformat($items->totalp);;  $totales['totalp'] += $items->totalp; ?></td>
			<td style="text-align: right;"><?php echo ($clinea)? '': ($items->base    == 0)? '-': nformat($items->base);;    $totales['base']   += $items->base; ?></td>
			<td style="text-align: right;"><?php echo ($clinea)? '': ($items->tasa    == 0)? '-': snformat($items->tasa); ?></td>
			<td style="text-align: right;"><?php echo ($clinea)? '': ($items->retenido== 0)? '-': nformat($items->retenido);; $totales['retenido'] += $items->retenido; ?></td>
			<td style="text-align: right;border-right:1px solid black;"><?php echo ($clinea)? '': ($totales['retenido'] ==0)? '-': nformat($totales['retenido']);  ?></td>
		</tr>
<?php
		if($npagina){
			echo $pie_continuo;
		}else{
			$mod = ! $mod;
		}
	}while($clinea);
}
?>
		<tr style='font-size: 12px;font-weight:bold;'>
			<td style="text-align: center;border-left:1px solid black;border-bottom:1px solid black;">&nbsp;</td>
			<td style="text-align: right;border-bottom:1px solid black;"> </td>
			<td style="text-align: right;border-bottom:1px solid black;"> </td>
			<td style="text-align: right;border-bottom:1px solid black;"> </td>
			<td style="text-align: right;border-bottom:1px solid black;"> </td>
			<td style="text-align: right;border-bottom:1px solid black;"> </td>
			<td style="text-align: right;border-right:1px solid black;border-bottom:1px solid black;"> </td>
		</tr>
		<tr style='background: #EEEEEE;border-top: 1px solid black; font-size: 14px;font-weight:bold;'>
			<td style="text-align: center;background: #AAAAAA;border-left:1px solid black;border-bottom:1px solid black;"> </td>
			<td style="text-align: right;border-bottom:1px solid black;">TOTALES </td>
			<td style="text-align: right;border-bottom:1px solid black;"><?php echo nformat($totales['totalp']); ?></td>
			<td style="text-align: right;border-bottom:1px solid black;"><?php echo nformat($totales['base']); ?></td>
			<td style="text-align: right;background: #AAAAAA;border-bottom:1px solid black;"> </td>
			<td style="text-align: right;border-bottom:1px solid black;"><?php echo nformat($totales['retenido']); ?></td>
			<td style="text-align: right;background: #AAAAAA;border-right:1px solid black;border-bottom:1px solid black;"> </td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
		</tr>
<?php
echo $pie_final;
?>
<br><br>
<table width="90%" style="border-collapse: collapse;"  align='center'>
	<tr>
		<td style="text-align:center; border-style:solid; border-width:1px;width:30%;" valign="bottom">
		   <br><br><br><br><br><?php echo $cintillo_titulo1; ?>
		</td>
		<td style="text-align:center; border-style:solid; border-width:1px;width:30%;" valign="bottom">
		   <br><br><br><br><br>CONTRIBUYENTE
		</td>
	</tr>
</table>
</div>
<?php
} ?>
</body>
</html>
