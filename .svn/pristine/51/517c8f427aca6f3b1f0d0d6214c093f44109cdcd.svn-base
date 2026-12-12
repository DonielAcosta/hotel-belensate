<?php
$_arch_nombre='sfac.fis';
$tipo_iva = 'A'; //'I' manda iva incluido, 'A' manda el iva adicional
$chancho  =  40; //Cantidad de caracteres por lineas (40 PF-220-II, 80 PF-300-II)
$puerto   =   1; //1 para COM1
$test     = 'N'; //S para prueba, utiliza pnpdlltest.dll
$debug    = 'N'; //S para activar depuracion

if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);

$con=$this->db->query('SELECT tasa,redutasa,sobretasa FROM civa ORDER BY fecha desc LIMIT 1');
if($con->num_rows() > 0){
	$t =$con->row('tasa');
	$rt=$con->row('redutasa');
	$st=$con->row('sobretasa');

	if($this->datasis->traevalor('REDUIVA') == 'S'){
		$t =12;
		$rt=7;
		$st=9;
	}
}else{
	show_error('Debe cargar la tabla de IVA.');
}

$mSQL = "SELECT If(a.referen='E','CONTADO',IF( a.referen='C','CREDITO',IF(a.referen='M','MIXTO','Pendiente'))) AS referen,
	a.tipo_doc,a.numero,a.cod_cli,a.nombre,a.rifci,CONCAT(c.dire11,c.dire12) AS direccion,a.factura,a.fecha,a.vence,a.vd,
	a.iva,a.totals,a.totalg, a.exento,b.nombre AS nomvend,tipo_doc, a.numero,a.peso,c.telefono,a.observa,
	a.tasa, a.montasa, a.reducida, a.monredu, a.sobretasa,a.monadic,TRIM(c.nomfis) AS nomfis, a.reduiva, a.rebamonto,
	DATEDIFF(a.vence, a.fecha) AS ddiff
FROM sfac a
JOIN scli AS c ON a.cod_cli=c.cliente
LEFT JOIN vend b ON a.vd=b.vendedor
WHERE a.id=${dbid}";

$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha     = dbdate_to_human($row->fecha);
$vence     = dbdate_to_human($row->vence);
$numero    = $row->numero;
$cod_cli   = trim($row->cod_cli);
$rifci     = trim($row->rifci);
$nombre    = (empty($row->nomfis))? trim($row->nombre) : $row->nomfis;
$stotal    = nformat($row->totals);
$gtotal    = nformat($row->totalg);
$peso      = nformat($row->peso);
$impuesto  = nformat($row->iva);
$direccion = trim($row->direccion);
$tipo_doc  = $row->tipo_doc;
$referen   = $row->referen;
$telefono  = trim($row->telefono);
$nomvend   = $row->nomvend;
$factura   = ($tipo_doc=='D')? $row->factura :'';
$vd        = $row->vd;
$factnumero= $tipo_doc.$numero;
$reduiva   = $row->reduiva;
$ddiff     = intval(abs($row->ddiff));
$fp        = ($referen == 'C' && $ddiff>1)? 'CREDITO' : 'CONTADO';

$nombre     = str_replace(',','',$nombre);
$rifci      = str_replace(',','',$rifci );
$dbtipo_doc = $this->db->escape($tipo_doc);
$dbnumero   = $this->db->escape($numero);

if($tipo_doc=='X' || $referen=='P'){
	show_error('Factura anulada o no cobrada');
}

$mSQL="SELECT
	codigoa AS codigo,desca,cana,preca,tota AS importe,iva,detalle
FROM sitems
WHERE numa=${dbnumero} AND tipoa=${dbtipo_doc} ORDER BY desca";
$mSQL_2  = $this->db->query($mSQL);

$encab  = 'CLIENTE: '.str_pad($cod_cli,7).' REF.:'.$factnumero."\n";
$encab .= 'PAGA CON:'.$fp."\n";
$encab .= $direccion."\n";
//$encab .= $row->observa;

echo "TEST ${test}\n";
echo "DEBUG ${debug}\n";
echo "PUERTO ${puerto}\n";
echo "TASAS ${t}, ${rt}, ${st}\n";

if($tipo_doc=='F'){
	echo "<ABRIR_CF,${nombre},${rifci}>\n";
}else{
	$afecta   = $row->factura;
	$dbafecta = $this->db->escape($afecta);
	$derow    = $this->datasis->damerow("SELECT nfiscal,maqfiscal,fecha FROM sfac WHERE tipo_doc='F' AND numero=${dbafecta}");
	if(empty($derow)){
		show_error('Factura inexistente');
	}
	$derow['nfiscal']  = trim($derow['nfiscal']);
	$derow['maqfiscal']= trim($derow['maqfiscal']);
	echo "<ABRIR_DEVOLUCION,${nombre},${rifci},".$derow['nfiscal'].','.$derow['maqfiscal'].','.dbdate_to_human($derow['fecha'],'dmy').','.date('Hi').">\n";
}

$detalle = $mSQL_2->result();
foreach($detalle as $items){
	//Tasa
	if($items->iva==0){
		$tasa = '0';
	}elseif($items->iva-$reduiva == $t){
		$tasa = '1';
	}elseif($items->iva-$reduiva == $rt){
		$tasa = '2';
	}elseif($items->iva-$reduiva == $st){
		$tasa = '3';
	}else{
		show_error('Tasa no programada '.$items->iva);
	}

	//precio y cantidad
	if($tipo_iva=='I'){
		$precio = number_format($items->preca*((100+$items->iva)/100),2,'','');
	}else{
		$precio = number_format($items->preca,2,'','');
	}

	$cana    = number_format($items->cana,3,'','');
	$descrip = str_replace(',','',trim($items->desca));
	$ddetall = trim($items->detalle);

	echo "<ITEM_CF,".substr($descrip,0,$chancho).",".$cana.",".$precio.",".$tasa.">\n";
}
echo "<CERRAR_CFP>\n";

$encab  = wordwrap($encab,$chancho,"\n");
$arr_lin= explode("\n",$encab);
foreach($arr_lin as $i=>$linea){
	$o=$i+1;
	if(strlen(trim($linea))>0){
		$linea = str_replace(',',"",$linea);
		echo "<TEXTO_CF,${linea}>\n";
	}
}
echo "<CERRAR_CF>\n";
echo "<END>\n";
?>
