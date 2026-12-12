<?php
$maxlin = 50; //Maximo de lineas

if(count($parametros)==0) show_error('Faltan parametros ');
$id   = $parametros[0];
$dbid = $this->db->escape($id);

$mSQL_1 = $this->db->query('SELECT
fecha,vence,ffactura,tipo_doc,numero,proveed,nombre,totpre,totneto,credito,totiva,totbruto,reteiva,anticipo,credito,
monto1,cheque1,codb1,reten,orden,cajachi,serie,transac,negreso,tipo1,benefi
FROM gser WHERE id='.$dbid);

if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row    = $mSQL_1->row();

$tipo_doc = trim($row->tipo_doc);
if($tipo_doc=='AJ') show_error('Gasto por ajuste de inventario, debe imprimirlo por el modulo respectivo');
if($tipo_doc=='XX') show_error('Gasto por anulado, no se puede imprimir');

$fecha    = dbdate_to_human($row->fecha);
$vence    = dbdate_to_human($row->vence);
$ffecha   = dbdate_to_human($row->ffactura);
$numero   = trim($row->numero);
$nombre   = $this->ascii_us($row->nombre);
$proveed  = $this->ascii_us($row->proveed);
$totpre   = nformat($row->totpre);
$totiva   = nformat($row->totiva);
$totbruto = nformat($row->totbruto);
$reten    = nformat($row->reten);
$totneto  = nformat($row->totneto);
$reteiva  = nformat($row->reteiva);
$anticipo = nformat($row->anticipo);
$credito  = nformat($row->credito);
$monto1   = nformat($row->monto1);
$cheque1  = trim($row->cheque1);
$codb1    = trim($row->codb1);
$orden    = trim($row->orden);
$serie    = trim($row->serie);
$negreso  = trim($row->negreso);
$tipo1    = trim($row->tipo1);
if(empty($row->benefi)){
	$benefi = $this->ascii_us($row->benefi);
}else{
	$benefi = $nombre;
}

$dbnumero  = $this->db->escape($numero);
$dbproveed = $this->db->escape($row->proveed);
$dbfecha   = $this->db->escape($row->fecha);
$dbtransac = $this->db->escape($row->transac);

if($tipo_doc=='GA'){
	$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM nomina WHERE transac=${dbtransac}");
	$cana = intval($cana);
	if($cana>0){
		show_error('Gasto de nomina, debe sacarlo por los formatos de nomina');
	}
}

if($row->cajachi=='S'){
	$cachi = true;
	$mSQL_2  = $this->db->query("SELECT a.numero,a.fecha,a.proveed,a.codigo,a.descrip,a.precio,a.iva,a.importe,a.rif,a.proveedor,a.numfac,a.fechafac,a.nfiscal
	FROM gitser AS a
	WHERE a.numero=${dbnumero} AND a.proveed=${dbproveed} AND a.fecha=${dbfecha} AND a.transac=${dbtransac}");
	//WHERE idgser=${dbid}");
}else{
	$cachi = false;
	$mSQL_2  = $this->db->query("SELECT a.numero,a.fecha,a.proveed,a.codigo,a.descrip,a.precio,a.iva,a.importe
	FROM gitser AS a
	WHERE a.numero=${dbnumero} AND a.proveed=${dbproveed} AND a.fecha=${dbfecha} AND a.transac=${dbtransac}");
	//WHERE idgser=${dbid}");
}
$ndetalle=$mSQL_2->num_rows();
if($ndetalle==0) show_error('Registro presenta inconsistencias');
$detalle = $mSQL_2->result();

if($row->monto1>0){
	$dbcodb1  = $this->db->escape($codb1);
	$cuenta   = $this->db->query("SELECT numcuent, banco,tbanco FROM banc WHERE  codbanc=${dbcodb1}");
	if($cuenta->num_rows() > 0){
		$row2     = $cuenta->row();
		$numcuent = trim($row2->numcuent);
		$banco    = $this->ascii_us($row2->banco);
		$tbanco   = trim($row2->tbanco);
		if($tbanco=='CAJ'){
			$fpago = 'CAJA';
		}else{
			$fpago = 'BANCO';
		}
		$fpago   .= "(${codb1}) ${banco} CUENTA: ".substr($numcuent,-10)." MONTO: ${monto1} NRO. ".ltrim($cheque1,'0');
	}else{
		$fpago   = "(${codb1})";
	}
}else{
	$numcuent = '';
	$banco    = '';
	$fpago    = 'CREDITO';
}

if($tipo_doc=='FC'){
	if(empty($negreso)){
		$documento = 'GASTO A CREDITO';
	}else{
		$documento = 'COMPROBANTE DE EGRESO NRO '.$negreso;
	}
}elseif($tipo_doc=='XX'){
	$documento = 'COMPROBANTE **ANULADO**';
}elseif($tipo_doc=='ND'){
	$documento = 'NOTA DE DEBITO';
}else{
	$documento = 'COMPROBANTE';
}

$tprecio = $tiva=$timporte=$lineas=0;
$pagina  = 0;

$separado_simple = str_repeat(chr(196), 80);
$separado_doble  = str_repeat(chr(205), 80);
$ssprint = '%-16s'.chr(15).'%-40s'.chr(18).'%13s%11s%14s'."\n";

//************************
// Cheque
//************************
if($tipo1=='C'){
	$mkt = mktime();
	$meses=array('Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');
	$ciudad= strtoupper($this->datasis->traevalor('CIUDAD'));

	$dia    = date('d'    ,$mkt);
	$mes    = date('n'    ,$mkt)-1;
	$anio   = date('Y'    ,$mkt);
	$nmes   = $meses[$mes];

	$encabcheque  = str_repeat(' ',55).'#'.$monto1."\n\n\n";
	$encabcheque .= str_repeat(' ',22).$benefi."\n\n";
	$encabcheque .= str_repeat(' ',16).chr(15).strtoupper(numletra($row->monto1)).chr(18)."\n\n\n";
	$encabcheque .= str_repeat(' ', 8).strtoupper("${ciudad} ${dia} de ${nmes}").str_repeat(' ',8).$anio."\n\n\n\n\n\n\n\n\n";
}
//Fin de cheque

//************************
//     Encabezado
//************************
$encabezado  = chr(27).chr(15)."\n";
$encabezado .= chr(15).chr(14).$this->datasis->traevalor('TITULO1').chr(18)."\n";
$encabezado .= chr(15).$this->datasis->traevalor('TITULO2').chr(18)."\n";
$encabezado .= chr(15).$this->datasis->traevalor('TITULO3').chr(18)."\n\n";
$encabezado .= chr(18).str_pad($documento,37).'      FECHA: '.$fecha.'   VENCE: '.$vence."\n";
$encabezado .='PROVEEDOR    : '.$proveed.' '.str_pad(substr($nombre,0,63),63)."\n";
$encabezado .='FACTURA/GASTO: '.$numero.'                       SEGUN O/C NRO(S) : '.$orden."\n";
$encabezado .='PAGADO ASI   : '.chr(15).$fpago.chr(18)."\n";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$encabezado_tabla  = chr(18).$separado_doble."\n";
$encabezado_tabla .= 'CODIGO         DESCRIPCION                    MONTO    IMPUESTO    IMPORTE'."\n";
$encabezado_tabla .= $separado_doble ."\n";
//Fin Encabezado Tabla

//************************
//     Pie Pagina
//************************
$pie_final   = $separado_doble."\n";
$pie_final  .= sprintf($ssprint,'','',$totpre,$totiva,$totbruto);
$pie_final  .= $separado_simple."\n";
$pie_final  .= ' RET. I.S.L.R.  : '.str_pad($reten   ,15,' ',0).'                   NETO      : '.str_pad($totbruto, 15,' ',0)."\n";
$pie_final  .= ' RET. I.V.A     : '.str_pad($reteiva ,15,' ',0).'                   CANCELADO : '.str_pad($monto1,   15,' ',0)."\n";
$pie_final  .= ' ANTICIPOS      : '.str_pad($anticipo,15,' ',0).'                   CREDITO   : '.str_pad($credito,  15,' ',0)."\n";
$pie_final  .= $separado_simple."\n";
$pie_final  .= "\n";
$pie_final  .= ' RECIBIDO POR:                     C.I.                FECHA ____/____/_____'."\n";
$pie_final  .= $separado_simple."\n";
$pie_final  .= "\n";
$pie_final  .= ' ELABORADO POR:         AUDITORIA:         AUTORIZADO POR:         APROBADO:'."\n";
$pie_final  .= $separado_simple.chr(12);

$pie_continuo   = $separado_doble."\n";
$pie_continuo  .= str_pad('CONTINUA... ',80,0)."\n";
$pie_continuo  .= $separado_simple."\n";
$pie_continuo  .= "\n";
$pie_continuo  .= ' ELABORADO POR:         AUDITORIA:         AUTORIZADO POR:         APROBADO:'."\n";
$pie_continuo  .= $separado_simple.chr(12);
//Fin Pie Pagina

$mod     = $clinea = false;
$npagina = $fpagina = true;
$i       = 0;
$sumline = 0;
foreach ($detalle as $items){ $i++; $ndetalle=$ndetalle-1;

	if($cachi){
		$cachi_desc  = trim($items->rif).' ';
		$cachi_desc .= trim($items->proveedor).' ';
		$cachi_desc .= 'Factura: '.trim($items->numfac).' ';
		$nfiscachi   = trim($items->nfiscal);
		if(!empty($nfiscachi)){
			$cachi_desc .= 'Control: '.$nfiscachi.' ';
		}
		$cachi_desc .= 'Fecha: '.dbdate_to_human($items->fechafac).' ';
		$lineas++;
	}else{
		$cachi_desc = '';
	}

	do {
		if($npagina){
			$addlin = 0;
			if($fpagina){
				$fpagina=false;
				if($tipo1=='C'){
					echo $encabcheque;
					$addlin = substr_count($encabcheque,"\n");
				}
			}

			echo $encabezado;
			echo $encabezado_tabla;
			$lineas = substr_count($encabezado,"\n")+substr_count($encabezado_tabla,"\n")+substr_count($pie_final,"\n")+$addlin;
			$npagina= false;
		}
		if(!$clinea){
			$descrip = $this->ascii_us($items->descrip);
			$descrip = str_replace("\r",'',$descrip);
			$descrip = str_replace(array("\t"),' ',$descrip);
			$descrip = wordwrap($descrip,40,"\n");
			$arr_des = explode("\n",$descrip);
			$uline   = substr(array_shift($arr_des),0,40);

			echo sprintf($ssprint,$this->ascii_us($items->codigo),$uline,nformat($items->precio),nformat($items->iva),nformat($items->importe));
			$lineas++;
		}

		while(count($arr_des)>0){ $lineas++;
			$uline   = array_shift($arr_des);
			echo sprintf($ssprint, '',$uline,'','','');

			if($lineas >= $maxlin){
				if($ndetalle>0){
					$lineas =0;
					$npagina=true;
				}
				if(count($arr_des)>0){
					$clinea = true;
				}else{
					$clinea = false;
				}
				break;
			}
		}

		if(count($arr_des)==0 && $clinea) $clinea=false;

		if(!empty($cachi_desc)){ $lineas++;
			echo $this->ascii_us($cachi_desc);
		}

		if($npagina && $ndetalle>0){
			echo $pie_continuo;
		}else{
			$mod = ! $mod;
		}
	} while ($clinea);
}
for(1;$lineas<$maxlin;$lineas++){
	echo "\n";
}
echo $pie_final;
//echo chr(12);
?>
