<?php
$maxlin = 61; //Maximo de lineas de items.

if(count($parametros)==0) show_error('Faltan parametros');
$id   = $parametros[0];
$dbid = $this->db->escape($id);
//Para esconder o no los precios
if(isset($parametros[1])){
	if($parametros[1]=='S'){
		$mprec=false;
	}else{
		$mprec=true;
	}
}else{
	$mprec=true;
}

$mSQL = "SELECT a.numero,a.cod_cli,c.nombre,TRIM(c.nomfis) AS nomfis,c.rifci,CONCAT_WS('',TRIM(c.dire11), c.dire12) AS direccion,a.fecha,a.vende AS vd,
	a.impuesto AS iva,a.stotal AS totals,a.gtotal AS totalg, b.nombre AS nomvend,
	a.peso,c.telefono, a.observa
FROM snte AS a
JOIN scli AS c ON a.cod_cli=c.cliente
LEFT JOIN vend AS b ON a.vende=b.vendedor
WHERE a.id=${dbid}";

$mSQL_1 = $this->db->query($mSQL);
if($mSQL_1->num_rows()==0) show_error('Registro no encontrado');
$row = $mSQL_1->row();

$fecha     = dbdate_to_human($row->fecha);
$numero    = trim($row->numero);
$cod_cli   = $this->us_ascii($row->cod_cli);
$rifci     = trim($row->rifci);
$nombre    = $this->us_ascii($row->nombre);
$totals    = $row->totals;
$totalg    = $row->totalg;
$iva       = $row->iva;
$peso      = $row->peso;
$direc     = $this->us_ascii($row->direccion);
$observa   = $this->us_ascii(trim($row->observa));
$nomvend   = $this->us_ascii($row->nomvend);
$vd        = $row->vd;

$dbnumero  = $this->db->escape($row->numero);
$lineas    = 0;
$uline     = array();
$mSQL_2    = $this->db->query("SELECT a.codigo, b.descrip AS desca, a.cana, a.precio AS preca, a.importe AS tota, a.iva, b.peso
  FROM itsnte AS a
  JOIN sinv   AS b ON a.codigo=b.codigo
  WHERE a.numero=${dbnumero} AND a.cana>0");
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
$encabezado .= chr(18).'NOTA DE ENTREGA '.$numero.str_repeat(' ', 39).' FECHA '.$fecha."\n";
$encabezado .= 'Cliente: '.$cod_cli.'  RIF : '.str_pad($rifci,10).' VEND.: '.$vd.'-'."${nomvend}\n";
$encabezado .= 'Nombre : '.chr(15).substr($nombre,0,142).chr(18)."\n";
$encabezado .= 'Direc. : '.chr(15).substr($direc,0,142).chr(18)."\n";
// Fin  Encabezado

//************************
//   Encabezado Tabla
//************************
$encabezado_tabla  = chr(18).$separado_doble."\n";
$encabezado_tabla .= ' CODIGO         DESCRIPCION             CANTIDAD      ';
if($mprec){
	$encabezado_tabla .= 'PRECIO         IMPORTE'."\n";
}
$encabezado_tabla .= "\n";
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
$pie_final .= $separado_simple."\n";
if($mprec){
	$pie_final .= "   Preparado por:  ${colum}    Autorizado por:    ${colum}  Sub Total Bs.: ".str_pad(nformat($totals),   17,' ',0)."\n";
	$pie_final .= "                   ${colum}                       ${colum}   Impuesto Bs.: ".str_pad(nformat($iva),      17,' ',0)."\n";
	$pie_final .= "                   ${colum}                       ${colum}      Total Bs.: ".str_pad(nformat($totalg),   17,' ',0)."\n";
}else{
	$pie_final .= "   Preparado por:  ${colum}    Autorizado por:    ${colum} \n";
	$pie_final .= "                   ${colum}                       ${colum} \n";
	$pie_final .= "                   ${colum}                       ${colum} \n";
}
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
			$lineas = substr_count($encabezado,"\n")+substr_count($encabezado_tabla,"\n")+substr_count($pie_final,"\n");
			$npagina= false;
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

			if($mprec){
				echo sprintf($ssprint,substr($this->us_ascii($items->codigo),0,15),substr($this->us_ascii($uline),0,41),nformat($items->cana),nformat($items->preca),nformat($items->tota));
			}else{
				echo sprintf($ssprint,substr($this->us_ascii($items->codigo),0,15),substr($this->us_ascii($uline),0,41),nformat($items->cana),'','');
			}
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
				echo sprintf($ssprint, '',$this->us_ascii($uline),'','','');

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
?>
