<?php
if(count($parametros) < 0) show_error('Faltan parametros');
$id=$parametros[0];

$sel=array('a.tipo_doc','a.numero','a.cod_prv','a.fecha','a.monto','a.abonos','a.banco','a.benefi'
,'b.nombre','TRIM(b.nomfis) AS nomfis','TRIM(b.direc1) AS direc','b.rif','a.tipo_op','a.numche'
,'CONCAT_WS(\' \',observa1,observa2) AS observa','b.rif AS rifci','a.transac');
$this->db->select($sel);
$this->db->from('sprm AS a');
$this->db->join('sprv AS b'  ,'a.cod_prv=b.proveed');
$this->db->where('a.id'      , $id);
$this->db->where('a.tipo_doc','AN');

$mSQL_1 = $this->db->get();

if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');

$row = $mSQL_1->row();
$tipo_doc = trim($row->tipo_doc);
$numero   = trim($row->numero);
$proveed  = $this->ascii_us($row->cod_prv);
$tipo_doc = trim($row->tipo_doc);
$fecha    = $row->fecha;
$hfecha   = dbdate_to_human($row->fecha);
$monto    = nformat($row->monto);
$montole  = strtoupper(numletra($row->monto));
$abonos   = $row->abonos;
$nombre   = (empty($row->nomfis))? $this->ascii_us($row->nombre) : $this->ascii_us($row->nomfis);
$rifci    = $this->ascii_us($row->rifci);
$direc    = $this->ascii_us($row->direc);
$observa  = wordwrap(trim(str_replace(',',', ',$this->ascii_us($row->observa))), 100);
$transac  = $row->transac;
$tipo_op  = trim($row->tipo_op);
$banco    = $this->ascii_us($row->banco);
$numche   = trim($row->numche);
if(empty($row->benefi)){
	$benefi = $nombre;
}else{
	$benefi = $this->ascii_us($row->benefi);
}

$sql  = 'SELECT tbanco,moneda,banco,numcuent FROM banc WHERE codbanc='.$this->db->escape($banco);
$tban = $this->datasis->damerow($sql);

if($tipo_op=='CH'){
	$tbanco = 'banco';
	$tpago  = 'BANCO: '.$tban['banco'].' CUENTA: '.substr($tban['numcuent'],-10).' CHEQUE: '.ltrim($numche,'0');
	$titu   = 'ANTICIPO A PROVEEDOR EN CHEQUE';
}elseif($tipo_op=='ND' && $tban['tbanco']=='CAJ'){
	$tbanco = 'caja';
	$tpago  = $tban['banco'];
	$titu   = 'ANTICIPO A PROVEEDOR EN EFECTIVO';
}elseif($tipo_op=='ND' && $tban['tbanco']!='CAJ'){
	$tbanco = 'banco';
	$tpago  = 'BANCO: '.$tban['banco'].' CUENTA: '.substr($tban['numcuent'],-10).' DEBITO: '.ltrim($numche,'0');
	$titu   = 'ANTICIPO A PROVEEDOR POR TRANSFERENCIA BANCARIA';
}else{
	$tbanco = '';
	$tpago  = ' ';
	$titu   = 'ANTICIPO ';
}

$separado_simple = str_repeat(chr(196), 80);
$separado_doble  = str_repeat(chr(205), 80);

//************************
// Cheque
//************************
if($tipo_op=='CH'){
	$mkt = mktime();
	$meses=array('Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');
	$ciudad= strtoupper($this->datasis->traevalor('CIUDAD'));

	$dia    = date('d',$mkt);
	$mes    = date('n',$mkt)-1;
	$anio   = date('Y',$mkt);
	$nmes   = $meses[$mes];

	$encabcheque  = str_repeat(' ',55).'#'.$monto."\n\n\n";
	$encabcheque .= str_repeat(' ',22).$benefi."\n\n";
	$encabcheque .= str_repeat(' ',16).chr(15).$montole.chr(18)."\n\n\n";
	$encabcheque .= str_repeat(' ', 8).strtoupper("${ciudad} ${dia} de ${nmes}").str_repeat(' ',8).$anio."\n\n\n\n\n\n\n\n\n";
}
//Fin de cheque

//************************
//     Encabezado
//************************
$encabezado  = chr(15).chr(14).$this->datasis->traevalor('TITULO1').chr(18)."\n";
$encabezado .= chr(15).$this->datasis->traevalor('TITULO2').chr(18)."\n";
$encabezado .= chr(15).$this->datasis->traevalor('TITULO3').chr(18)."\n\n";
$encabezado .= chr(18).str_pad("${titu} NRO. ${numero}",62).' FECHA: '.$hfecha."\n";
$encabezado .='CANCELADO A  : '.$proveed.' '.str_pad(substr($nombre,0,63),63)."\n";
$encabezado .='RIF/CI       : '.str_pad($rifci,11)."\n";
$encabezado .='LA SUMA DE   : ***'.$monto.'***'."\n";
$encabezado .='FORMA DE PAGO: '.chr(15).$tpago.chr(18)."\n";
$encabezado .='CONCEPTO     : '.chr(15).$observa.chr(18)."\n";
// Fin  Encabezado

//************************
//     Pie Pagina
//************************
$pie_final   = $separado_simple."\n";
$pie_final  .= "\n";
$pie_final  .= ' RECIBIDO POR:                     C.I.                FECHA ____/____/_____'."\n";
$pie_final  .= $separado_simple."\n";
$pie_final  .= "\n";
$pie_final  .= ' ELABORADO POR:         AUDITORIA:         AUTORIZADO POR:         APROBADO:'."\n";
$pie_final  .= $separado_simple.chr(12);
//Fin Pie Pagina

if($tipo_op=='CH'){
    echo $encabcheque;
}
echo $encabezado;
echo $pie_final;
?>
