<?php
$maxlin = 24; //Maximo de lineas de items.

if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);

$mSQL = "SELECT IF(a.referen='E','Contado',IF( a.referen='C','Credito',IF(a.referen='M','Mixto','Pendiente'))) AS referen,
	a.tipo_doc,a.numero,a.cod_cli,a.nombre,a.rifci,CONCAT_WS('',TRIM(c.dire11),TRIM(c.dire12)) AS direccion,a.factura,a.fecha,a.vence,a.vd,
	a.iva,a.totals,a.totalg, a.exento,a.tasa, a.montasa, a.reducida, a.monredu, a.sobretasa,a.monadic,
	TRIM(c.nomfis) AS nomfis,b.nombre AS nomvend,tipo_doc, a.numero,a.peso,c.telefono,c.formap,a.referen AS condi,a.descuento
FROM sfac a
JOIN scli AS c ON a.cod_cli=c.cliente
LEFT JOIN vend b ON a.vd=b.vendedor
WHERE a.id=${dbid}";

$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha    = dbdate_to_human($row->fecha);
$vence    = dbdate_to_human($row->vence);
$numero   = $row->numero;
$cod_cli  = trim($row->cod_cli);
$rifci    = trim($row->rifci);
$nombre   = (empty($row->nomfis))? $row->nombre : $row->nomfis;
$stotal   = nformat($row->totals);
$gtotal   = nformat($row->totalg);
$ugtotal  = floatval($row->totalg);
$peso     = nformat($row->peso);
$impuesto = nformat($row->iva);
$direccion= wordwrap(trim($row->direccion),40,"\n");
$tipo_doc = $row->tipo_doc;
$referen  = strtoupper($row->referen);
$telefono = trim($row->telefono);
$nomvend  = $row->nomvend;
$factura  = ($tipo_doc=='D')? $row->factura :'';
$base     = nformat($row->totals - $row->exento );
$exento   = nformat($row->exento);
$vd       = str_pad($row->vd,4);
$ivaaplica= $this->datasis->ivaplica($row->fecha);
$afecta   = ($tipo_doc=='D')? 'Afecta: '.$factura : '';
$descuento= floatval($row->descuento);
$sdescue  = snformat($descuento).'%';

$condi = $row->condi;
/*
$formap= intval($row->formap);
if($formap <= 1 && $condi=='C'){
	$vence    = $fecha;
	$referen = 'CONTADO';
}
*/

$dd=explode("\n",$direccion);
foreach($dd as $iid=>$val){
	$obj ='direc'.$iid;
	$$obj=$val;
}
if(!isset($direc1)){
	$direc1='';
}

$dbtipo_doc = $this->db->escape($tipo_doc);
$dbnumero   = $this->db->escape($numero);

if($tipo_doc == 'F'){
	$documento = 'FACTURA';
}elseif($tipo_doc == 'D'){
	$documento = 'NOTA DE CREDITO';

	$dbafecta = $this->db->escape($factura);
	$derow    = $this->datasis->damerow("SELECT nfiscal,maqfiscal,fecha,manual FROM sfac WHERE tipo_doc='F' AND numero=${dbafecta}");
	if(!empty($derow)){
		$fafecta = dbdate_to_human($derow['fecha']);
		$afecta .= ' de fecha '.$fafecta;
		$ivaaplica= $this->datasis->ivaplica($derow['fecha']);
		if($derow['manual']=='S'){
			$factura = $derow['nfiscal'];
		}
	}
}elseif($tipo_doc == 'X'){
	$documento = 'DOCUMENTO ANULADO';
}else{
	$documento = 'DOCUMENTO';
}

$lineas = 0;
$uline  = array();

$mSQL="SELECT
	a.codigoa AS codigo,a.desca,a.cana,a.preca,a.tota AS importe,a.iva,a.detalle, b.peso*a.cana AS peso,
	ROUND(a.preca*100/(100-${descuento}),2) AS sdpreca
FROM sitems AS a
JOIN sinv AS b ON a.codigoa=b.codigo
WHERE numa=${dbnumero} AND tipoa=${dbtipo_doc}";

$mSQL_2   = $this->db->query($mSQL);
$detalle  = $mSQL_2->result();
$art_cana = $mSQL_2->num_rows();
$separador= chr(196);

//************************
//     Encabezado
//************************

$encabezado  ="\n\n\n\n\n";
$encabezado .=' Nombre   :'.chr(15).str_pad("(${cod_cli}) ".$this->ascii_us($nombre),70).chr(18).str_pad($documento,16,' ',0).':'.chr(15).chr(14).$numero.chr(18)."\n";
$encabezado .=' RIF/C.I. :'.str_pad($rifci,16)."   Vend: ${vd}   Vence :${vence} Fecha:${fecha}\n";
$encabezado .=' Direccion:'.chr(15).str_pad($this->ascii_us($direc0.$direc1),70).chr(18)."\n";
$encabezado .='     Telf.:'.str_pad($telefono,34).chr(14).$referen.CHR(15).CHR(18)." ${afecta}\n";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
//$encabezado_tabla  = str_pad('', 80, $separador)."\n";
$encabezado_tabla = CHR(18).' CODIGO   DESCRIPCION                   PESO     CANT     PRECIO    IMPORTE IVA'.CHR(18)."\n";
$encabezado_tabla .= str_pad('', 80, $separador)."\n";
//Fin Encabezado Tabla

//************************
//     Pie Pagina
//************************
$pie_final  = CHR(18).str_pad('', 80, $separador)."\n";
$pie_final .= str_pad('ADICIONES, ANULACIONES, DESCUENTO '.$sdescue.': ' ,   60,' ',0).chr(15).chr(14).'<#descuento#>'.chr(18)."\n";
$pie_final .= " Peso: <----------->".str_pad('MONTO EXENTO O EXONERADO: ',   40,' ',0).chr(15).chr(14).'<#exento#>'.chr(18)."\n";

if($row->monredu>0){
	$alicuota=nformat($ivaaplica['redutasa']);
	$pie_final .= str_pad('BASE IMPONIBLE SEGUN ALICUOTA DEL '.snformat($alicuota,2).'%: ',      60,' ',0).chr(15).chr(14).'<#monredu#>'.chr(18)."\n";
	$pie_final .= str_pad('MONTO TOTAL DEL IMPUESTO SEGUN ALICUOTA '.snformat($alicuota,2).'%: ',60,' ',0).chr(15).chr(14).'<#reducida#>'.chr(18)."\n";
}

$pie_final .= str_pad('BASE IMPONIBLE SEGUN ALICUOTA DEL '.snformat($ivaaplica['tasa'],2).'%: ',      60,' ',0).chr(15).chr(14).'<#montasa#>'.chr(18)."\n";
$pie_final .= str_pad('MONTO TOTAL DEL IMPUESTO SEGUN ALICUOTA '.snformat($ivaaplica['tasa'],2).'%: ',60,' ',0).chr(15).chr(14).'<#tasa#>'.chr(18)."\n";

if($row->monadic>0){
	$alicuota=nformat($ivaaplica['sobretasa']);
	$pie_final .= str_pad('BASE IMPONIBLE SEGUN ALICUOTA DEL '.snformat($alicuota,2).'%: ',      60,' ',0).chr(15).chr(14).'<#monadic#>'.chr(18)."\n";
	$pie_final .= str_pad('MONTO TOTAL DEL IMPUESTO SEGUN ALICUOTA '.snformat($alicuota,2).'%: ',60,' ',0).chr(15).chr(14).'<#sobretasa#>'.chr(18)."\n";
}

$pie_final .= str_pad('VALOR TOTAL DE LA VENTA DE LOS BIENES: ' ,     60,' ',0).chr(15).chr(14).str_pad($gtotal,  17,' ',0).chr(18)."\n";
$pie_final .= substr(str_pad('FAVOR EMITIR CHEQUE A NOMBRE DE '.$this->datasis->traevalor('TITULO1'), 80, ' ', STR_PAD_BOTH),0,80);
$pie_final .= "\n\n\n\n\n";

$pie_continuo   = str_pad('', 80, $separador)."\n";
$pie_continuo  .= '  CONTINUA...'."\n";
//Fin Pie Pagina

$mod     = $clinea = false;
$npagina = true;
$i       = 0;
$sumline = 0;
$tpeso   = 0;
$mgtasa=$mrtasa=$matasa=$mexent=$msdgtasa=$msdrtasa=$msdatasa=$msdexent=0;
foreach ($detalle as $items){ $i++;
	do {
		if($npagina){
			echo $encabezado;
			echo $encabezado_tabla;
			$lineas =  substr_count($encabezado,"\n")+substr_count($encabezado_tabla,"\n")+substr_count($pie_continuo,"\n");
			$npagina=false;
		}
		if(!$clinea){
			$ddetall = trim($items->detalle);
			$descrip = trim($items->desca);

			if(strlen($ddetall) > 0 ) {
				if(strpos($ddetall,$descrip)!==false){
					$descrip = $ddetall;
				}else{
					$descrip .= "\n".$ddetall;
				}
			}

			$descrip = str_replace("\r",'',$descrip);
			$descrip = str_replace(array("\t"),' ',$descrip);

			$descrip = wordwrap($descrip,50,"\n");
			$arr_des = explode("\n",$descrip);
			$uline   = array_shift($arr_des);
			echo chr(15)." ".sprintf('%-13s %-49s %9s %16s %17s %20s %4s',$this->ascii_us($items->codigo),$this->ascii_us($uline),nformat($items->peso),nformat($items->cana),nformat($items->sdpreca),nformat($items->cana*$items->sdpreca),nformat($items->iva,2));
			echo "\n";
			$tpeso += $items->peso;
			$art_cana--;
			$lineas++;
		}

		while(count($arr_des)>0){
			$uline   = array_shift($arr_des);

			echo sprintf('%-13s %-49s %9s %16s %17s %20s %4s', '', '',$this->ascii_us($uline),'','','','');
			echo "\n";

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
		if(count($arr_des)==0 && $clinea)
			$clinea=false;
		if($npagina){
			echo $pie_continuo;
		}else{
			$mod = ! $mod;
		}
	} while ($clinea);

	$mexent+=round($items->preca*$items->cana,2)*($items->iva==0);
	$mgtasa+=round($items->preca*$items->cana,2)*($ivaaplica['tasa']     >0 && $items->iva==$ivaaplica['tasa']     );
	$mrtasa+=round($items->preca*$items->cana,2)*($ivaaplica['redutasa'] >0 && $items->iva==$ivaaplica['redutasa'] );
	$matasa+=round($items->preca*$items->cana,2)*($ivaaplica['sobretasa']>0 && $items->iva==$ivaaplica['sobretasa']);

	$msdexent+=round($items->sdpreca*$items->cana,2)*($items->iva==0);
	$msdgtasa+=round($items->sdpreca*$items->cana,2)*($ivaaplica['tasa']     >0 && $items->iva==$ivaaplica['tasa']);
	$msdrtasa+=round($items->sdpreca*$items->cana,2)*($ivaaplica['redutasa'] >0 && $items->iva==$ivaaplica['redutasa']);
	$msdatasa+=round($items->sdpreca*$items->cana,2)*($ivaaplica['sobretasa']>0 && $items->iva==$ivaaplica['sobretasa']);
}
$tgtasa = round($mgtasa/100*$ivaaplica['tasa']     ,2);
$trtasa = round($mrtasa/100*$ivaaplica['redutasa'] ,2);
$tatasa = round($matasa/100*$ivaaplica['sobretasa'],2);
for(1;$lineas<$maxlin;$lineas++){
	echo "\n";
}

$sum_stotal = $mexent+$mgtasa+$mrtasa+$matasa;
$sum_simpue = $tgtasa+$trtasa+$tatasa;
$diff = $ugtotal-$sum_stotal-$sum_simpue;
if($diff!= 0){
	if($tgtasa>0){
		$diffb=round($diff*100/($ivaaplica['tasa']+100),2);
		$diffi=$diff-$diffb;

		$tgtasa += $diffi;
		$mgtasa += $diffb;
	}elseif($trtasa>0){
		$diffb=round($diff*100/($ivaaplica['redutasa']+100),2);
		$diffi=$diff-$diffb;

		$trtasa += $diffi;
		$mrtasa += $diffb;
	}elseif($tatasa>0){
		$diffb=round($diff*100/($ivaaplica['sobretasa']+100),2);
		$diffi=$diff-$diffb;

		$tatasa += $diffi;
		$matasa += $diffb;
	}
}
$sum_stotal = $mexent+$mgtasa+$mrtasa+$matasa;
$mdescu     = $msdexent+$msdgtasa+$msdrtasa+$msdatasa-$sum_stotal;

$pie_final = str_replace('<#descuento#>',str_pad(nformat($mdescu), 17,' ',0),$pie_final);
$pie_final = str_replace('<#exento#>'   ,str_pad(nformat($mexent), 17,' ',0),$pie_final);
$pie_final = str_replace('<#monredu#>'  ,str_pad(nformat($mrtasa), 17,' ',0),$pie_final);
$pie_final = str_replace('<#montasa#>'  ,str_pad(nformat($mgtasa), 17,' ',0),$pie_final);
$pie_final = str_replace('<#monadic#>'  ,str_pad(nformat($matasa), 17,' ',0),$pie_final);
$pie_final = str_replace('<#reducida#>' ,str_pad(nformat($trtasa), 17,' ',0),$pie_final);
$pie_final = str_replace('<#tasa#>'     ,str_pad(nformat($tgtasa), 17,' ',0),$pie_final);
$pie_final = str_replace('<#sobretasa#>',str_pad(nformat($tatasa), 17,' ',0),$pie_final);
$pie_final = str_replace('<----------->',str_pad(nformat($tpeso) , 13), $pie_final);
echo  $pie_final;
echo "\n";
?>
