<?php
$maxlin = 61; //Maximo de lineas de items.

if(count($parametros)==0) show_error('Faltan parametros');

$f1presup=false;
$arrids=explode('-',$parametros[0]);
foreach($arrids as $id){
if(!$f1presup){ $f1presup=true; }
$dbid=$this->db->escape($id);

$mSQL_1 = $this->db->query("
SELECT a.fecha,a.numero,a.cod_cli,a.nombre,a.direc,a.totals,a.iva,a.totalg,a.anticipo,a.peso,a.referen,a.observa,a.rifci,
  CONCAT(trim(c.dire11),' ', c.dire12) AS direccion,a.factura,a.fecha,a.vence,a.vd, b.nombre AS nomvend, c.dire11, c.dire12
FROM pfac a
JOIN scli AS c ON a.cod_cli=c.cliente
LEFT JOIN vend b ON a.vd=b.vendedor
WHERE a.id=${dbid}");

if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha     = dbdate_to_human($row->fecha);
$numero    = trim($row->numero);
$cod_cli   = $this->ascii_us($row->cod_cli);
$rifci     = trim($row->rifci);
$nombre    = $this->ascii_us($row->nombre);
$totals    = $row->totals;
$totalg    = $row->totalg;
$iva       = $row->iva;
$peso      = $row->peso;
$anticipo  = $row->anticipo;
$direccion = $this->ascii_us($row->direccion);
$dire11    = $this->ascii_us($row->dire11);
$dire12    = $this->ascii_us($row->dire12);
$observa   = $this->ascii_us(trim($row->observa));
$referen   = $this->ascii_us(trim($row->referen));
$nomvend   = $this->ascii_us($row->nomvend);
$vd        = $row->vd;

$dbnumero  = $this->db->escape($row->numero);
$lineas    = 0;
$uline     = array();
$mSQL_2    = $this->db->query("SELECT a.codigoa AS codigo, b.descrip AS desca, a.cana, a.preca, a.tota, a.iva, b.peso
  FROM itpfac AS a
  JOIN sinv   AS b ON a.codigoa=b.codigo
  WHERE a.numa=${dbnumero} AND a.cana>0");
$detalle= $mSQL_2->result();

$separado_simple = str_repeat(chr(196), 80);
$separado_doble  = str_repeat(chr(205), 80);

//************************
//     Encabezado
//************************
$encabezado  = chr(27).chr(15)."\n";
$encabezado .= chr(15).chr(14).$this->datasis->traevalor('TITULO1').chr(18)."\n";
$encabezado .= chr(15).$this->datasis->traevalor('TITULO2').chr(18)."\n";
$encabezado .= chr(15).$this->datasis->traevalor('TITULO3').chr(18)."\n\n";
$encabezado .= chr(18).'PEDIDO '.$numero.str_repeat(' ', 48).' FECHA '.$fecha."\n";
$encabezado .= 'Cliente: '.$cod_cli.'  RIF : '.str_pad($rifci,10).' VEND.: '.$vd.'-'."${nomvend}\n";
$encabezado .= 'Nombre : '.chr(15).substr($nombre,0,142).chr(18)."\n";
$encabezado .= 'Direc. : '.chr(15).substr($dire11.' '.$dire12,0,142).chr(18)."\n";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$encabezado_tabla  = chr(18).$separado_doble."\n";
$encabezado_tabla .= ' CODIGO         DESCRIPCION             CANTIDAD      PRECIO         IMPORTE'."\n";
$encabezado_tabla .= $separado_doble."\n";
//Fin Encabezado Tabla

//************************
//     Pie Pagina
//************************
$colum = chr(179);
$pie_final  = $separado_doble."\n";
if(!empty($observa)){
	$pie_final .= ' Condiciones: '.trim($observa)."\n";
}
$pie_final .= ' Peso: <--peso-->'."\n";
if(!empty($referen)){
	$pie_final .= ' Referencia: '.$referen."\n";
}
$pie_final .= $separado_simple."\n";
$pie_final .= "   Preparado por:   ${colum}    Autorizado por:     ${colum}  Sub Total Bs.: ".str_pad(nformat($totals),   15,' ',0)."\n";
$pie_final .= "                    ${colum}                        ${colum}   Impuesto Bs.: ".str_pad(nformat($iva),      15,' ',0)."\n";
$pie_final .= "                    ${colum}                        ${colum}      Total Bs.: ".str_pad(nformat($totalg),   15,' ',0)."\n";
$pie_final .= "                    ${colum}                        ${colum}       Anticipo: ".str_pad(nformat($anticipo), 15,' ',0)."\n";
$pie_final .= $separado_simple.chr(12);

$pie_continuo   = $separado_doble."\n";
$pie_continuo  .= '  CONTINUA...'."\n";
$pie_continuo  .= $separado_doble.chr(12);
//Fin Pie Pagina

$clinea  = false;
$npagina = true;
$i       = 0;
$sumline = 0;
$tpeso   = 0;
$ssprint = '%-16s'.chr(15).'%-41s'.chr(18).'%8s %13s %15s'."\n";
foreach ($detalle as $items){ $i++;
	do {
		if($npagina){
			echo $encabezado;
			echo $encabezado_tabla;
			$lineas =  substr_count($encabezado,"\n")+substr_count($encabezado_tabla,"\n")+substr_count($pie_final,"\n");
			$npagina=false;
		}

		if(!$clinea){
			$ddetall = '';
			$descrip = trim($items->desca);

			if(strlen($ddetall) > 0){
				if(strpos($ddetall,$descrip)!==false){
					$descrip = $ddetall;
				}else{
					$descrip .= "\n".$ddetall;
				}
			}

			$descrip = str_replace("\r",'',$descrip);
			$descrip = str_replace(array("\t"),' ',$descrip);

			$descrip = wordwrap($descrip,41,"\n");
			$arr_des = explode("\n",$descrip);
			$uline   = substr(array_shift($arr_des),0,41);

			echo sprintf($ssprint,$this->ascii_us($items->codigo),$this->ascii_us($uline),nformat($items->cana),nformat($items->preca),nformat($items->tota));

			$tpeso += $items->peso*$items->cana;

			$lineas++;
			if($lineas >= $maxlin){
				$lineas =0;
				$npagina=true;
			}

			if(count($arr_des)>0){
				$clinea = true;
			}
		}

		if(!$npagina){
			while(count($arr_des)>0){
				$uline   = array_shift($arr_des);
				echo sprintf($ssprint, '',$this->ascii_us($uline),'','','');

				$lineas++;
				if($lineas >= $maxlin){
					$lineas =0;
					$npagina=true;
					if(count($arr_des)>0){
						$clinea = true;
					}else{
						$clinea = false;
					}
				}
			}
		}

		if(count($arr_des)==0 && $clinea){
			$clinea=false;
		}

		if($npagina){
			echo $pie_continuo;
			break;
		}
	} while ($clinea);
}
for(1;$lineas<$maxlin;$lineas++){
	echo "\n";
}
echo str_replace('<--peso-->', str_pad(nformat($tpeso), 13), $pie_final);
}
?>
