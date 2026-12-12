<?php
$maxlin=50; //Maximo de lineas de items.

if(count($parametros) < 0) show_error('Faltan parametros');
$id=$parametros[0];

$sel=array('a.tipo_doc','a.numero','a.cod_prv','a.fecha','a.monto','a.abonos','a.banco','a.benefi'
,'b.nombre','TRIM(b.nomfis) AS nomfis','TRIM(b.direc1) AS direc','b.rif','a.tipo_op','a.numche'
,'CONCAT_WS(\' \',observa1,observa2) AS observa','b.rif AS rifci','a.transac');
$this->db->select($sel);
$this->db->from('sprm AS a');
$this->db->join('sprv AS b'  ,'a.cod_prv=b.proveed');
$this->db->where('a.id'   , $id);
$this->db->where('a.tipo_doc','AB');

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
$observa  = wordwrap(trim(str_replace(',',', ',$this->ascii_us($row->observa))),130);
$transac  = $row->transac;
$tipo_op  = trim($row->tipo_op);
$banco    = $this->ascii_us(trim($row->banco));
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
	$fpago  = 'BANCO: '.$tban['banco'].' CUENTA: '.substr($tban['numcuent'],-10).' CHEQUE: '.ltrim($numche,'0');
	$titu   = 'EGRESO CON CHEQUE';
}elseif($tipo_op=='ND' && $tban['tbanco']=='CAJ'){
	$tbanco = 'caja';
	$fpago  = $tban['banco'];
	$titu   = 'EGRESO EN EFECTIVO';
}elseif($tipo_op=='ND' && $tban['tbanco']!='CAJ'){
	$tbanco = 'banco';
	$fpago  = 'BANCO: '.$tban['banco'].' CUENTA: '.substr($tban['numcuent'],-10).' DEBITO: '.ltrim($numche,'0');
	$titu   = 'EGRESO POR TRANSFERENCIA BANCARIA';
}else{
	$tbanco = '';
	$fpago  = ' ';
	$titu   = 'EGRESO ';
}

$sel=array('b.tipo_doc','b.numero','b.fecha','b.monto','b.abono','b.reten','b.ppago','b.cambio','b.mora','b.reteiva');
$this->db->select($sel);
$this->db->from('sprm AS a');
$this->db->join('itppro AS b','a.tipo_doc = b.tipoppro AND a.numero=b.numppro AND a.cod_prv=b.cod_prv');
$this->db->where('a.cod_prv' ,$proveed);
$this->db->where('a.tipo_doc',$tipo_doc);
$this->db->where('a.numero'  ,$numero);
$this->db->where('a.fecha'   ,$row->fecha);
$mSQL_2 = $this->db->get();
$detalle= $mSQL_2->result();

$separado_simple = str_repeat(chr(196), 80);
$separado_doble  = str_repeat(chr(205), 80);

$ittot['monto']=$ittot['reten']=$ittot['ppago']=$ittot['cambio']=$ittot['mora']=$ittot['reteiva']=$ittot['abono']=$lineas=0;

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
	$encabcheque .= str_repeat(' ',16).chr(15).strtoupper(numletra($row->monto)).chr(18)."\n\n\n";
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
$encabezado .='FORMA DE PAGO: '.chr(15).$fpago.chr(18)."\n";
$encabezado .='CONCEPTO     : '.chr(15).$observa.chr(18)."\n";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$encabezado_tabla  = chr(18).$separado_doble."\n";
$encabezado_tabla .= ' DOCUMENTO    FECHA      MONTO/ABONO      RET/ISLR     DES/P/PAGO    ABONO NETO'."\n";
$encabezado_tabla .= $separado_doble."\n";
//Fin Encabezado Tabla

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

$pie_continuo   = $separado_simple."\n";
$pie_continuo  .= '  CONTINUA...'."\n";
$pie_continuo  .= ' RECIBIDO POR:                     C.I.                FECHA ____/____/_____'."\n";
$pie_continuo  .= $separado_simple."\n";
$pie_continuo  .= "\n";
$pie_continuo  .= ' ELABORADO POR:         AUDITORIA:         AUTORIZADO POR:         APROBADO:'."\n";
$pie_continuo  .= $separado_simple.chr(12);
//Fin Pie Pagina

$ssprint = '%-11s%11s%15s%13s%15s%15s'."\n";
$mod     = $clinea = false;
$npagina = $fpagina=true;
$i       = 0;
$restan  = count($detalle);
foreach ($detalle as $items){ $i++; $restan--;
	do {
		if($npagina){
			$addlin = 0;
			if($fpagina){
				$fpagina = false;
				echo $encabcheque;
				$addlin = substr_count($encabcheque,"\n");
			}
			echo $encabezado;
			echo $encabezado_tabla;
			$lineas =  substr_count($encabezado,"\n")+substr_count($encabezado_tabla,"\n")+substr_count($pie_final,"\n")+$addlin+2;
			$npagina=false;
		}

		$ittot['monto']   += $items->monto;
		$ittot['reten']   += $items->reten;
		$ittot['ppago']   += $items->ppago;
        $ittot['abono']   += $items->abono;

		$num = $items->tipo_doc.$items->numero;
		echo sprintf($ssprint,$num,dbdate_to_human($items->fecha),nformat($items->monto),nformat($items->reten),nformat($items->ppago),nformat($items->abono));

		$lineas++;
		if($lineas >= $maxlin && $restan>0){
			$lineas =0;
			$npagina=true;
			echo $pie_continuo;
			break;
		}

	} while ($clinea);
}

for(1; $lineas<$maxlin;$lineas++){ echo "\n"; }

echo $separado_doble."\n";
echo sprintf($ssprint,'','',nformat($ittot['monto']),nformat($ittot['reten']),nformat($ittot['ppago']),nformat($ittot['abono']));
echo $pie_final;
?>
