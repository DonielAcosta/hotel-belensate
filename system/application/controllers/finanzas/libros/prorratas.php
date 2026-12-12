<?php
class prorratas{
	function prorrata($mes){
		$sema = '';
		if(strlen($mes) > 6){
			$sema = substr($mes,6);
			$mes  = substr($mes,0,6);
		}

		$CI =& get_instance();
		$udia=days_in_month(substr($mes,4),substr($mes,0,4));
		$fdesde=$mes.'01';
		$fhasta=$mes.$udia;

		if($sema > 0){
			$fese = $CI->datasis->damereg("SELECT fecha, fin FROM semanas WHERE id=${sema}");
			$fdesde=$fese['fecha'];
			$fhasta=$fese['fin'];
		}
		$dbfdesde = $CI->db->escape($fdesde);
		$dbfhasta = $CI->db->escape($fhasta);

		$hs = ($sema>0)? "DESDE EL DIA ".dbdate_to_human($fdesde)." HASTA ".dbdate_to_human($fhasta): '';

		$anomes=$mes;
		if(substr($anomes,4,2) == '01') $nomes = 'ENERO' ;
		if(substr($anomes,4,2) == '02') $nomes = 'FEBRERO' ;
		if(substr($anomes,4,2) == '03') $nomes = 'MARZO' ;
		if(substr($anomes,4,2) == '04') $nomes = 'ABRIL' ;
		if(substr($anomes,4,2) == '05') $nomes = 'MAYO' ;
		if(substr($anomes,4,2) == '06') $nomes = 'JUNIO' ;
		if(substr($anomes,4,2) == '07') $nomes = 'JULIO' ;
		if(substr($anomes,4,2) == '08') $nomes = 'AGOSTO' ;
		if(substr($anomes,4,2) == '09') $nomes = 'SEPTIEMBRE' ;
		if(substr($anomes,4,2) == '10') $nomes = 'OCTUBRE' ;
		if(substr($anomes,4,2) == '11') $nomes = 'NOVIEMBRE' ;
		if(substr($anomes,4,2) == '12') $nomes = 'DICIEMBRE' ;

		$data['titulo']  ="<table width='100%'><tr>\n";
		$data['titulo'] .="<td align='left'></td>\n";
		$data['titulo'] .="<td align='center'><h2>".$CI->datasis->traevalor('TITULO1')."</h2><span style='font-size:0.8em'>RIF: ".$CI->datasis->traevalor('RIF')."</span></td>\n";
		$data['titulo'] .="<td align='right'></td>\n";
		$data['titulo'] .="</tr>\n";
		$data['titulo'] .="</table><br>\n";
		$data['titulo'] .="<b>INFORME DE PRORRATEO PARA EL MES DE ${nomes} DE ".substr($anomes,0,4)." ${hs}</b><br>\n";

		//DEBITOS
		$mSQL = "SELECT
			SUM((general+reducida+adicional)*IF(tipo IN ('NC','DE'),-1,1 )) gravadas,
			SUM(stotal*IF(tipo IN ('NC','DE'),-1,1 )) vtotal,
			SUM((geneimpu+reduimpu+adicimpu)*IF(tipo IN ('NC','DE'),-1,1 )) ivatotal
			FROM siva
			WHERE fechal=${dbfdesde} AND libro='V' AND tipo!='RI'";
		$export = $CI->db->query($mSQL);


		$data['debitos'] = "<br>\n";
		if($export->num_rows()){
			$row = $export->row();
			if($row->vtotal!=0){
				$prorrata=round($row->gravadas*100/$row->vtotal,2);
			}else{
				$prorrata=0;
			}

			$data['cuerpo']  = "<br>\n";
			$data['cuerpo'] .= "<table valign='center' width='100%'>\n";
			$data['cuerpo'] .= "<tr><td colspan='5' align='left'><b>C&Aacute;LCULO DE LA PORCI&Oacute;N DEDUCIBLE</b> </td></tr>\n";
			$data['cuerpo'] .= "<tr bgcolor=\"#c0c0c0\">\n";
			$data['cuerpo'] .= "   <td align='center'>Ventas Gravadas</td>\n";
			$data['cuerpo'] .= "   <td align='center'> / </td>\n";
			$data['cuerpo'] .= "   <td align='center'>Ventas Totales</td>\n";
			$data['cuerpo'] .= "   <td align='center'> = </td>\n";
			$data['cuerpo'] .= "   <td align='center'>Prorrata%</td>\n";
			$data['cuerpo'] .= "   <td align='center'>D&eacute;bito Fiscal</td>\n";
			$data['cuerpo'] .= '</tr><tr>';
			$data['cuerpo'] .= "	<td align='center'><b> ".nformat($row->gravadas,2)."</b></td>";
			$data['cuerpo'] .= "	<td align='center'>/</td>";
			$data['cuerpo'] .= "	<td align='center'><b> ".nformat($row->vtotal,2)."</b></td>";
			$data['cuerpo'] .= "	<td align='center'>=</td>";
			$data['cuerpo'] .= "	<td align='center'><b> ".nformat($prorrata,2)."</b></td>";
			$data['cuerpo'] .= "	<td align='center'><b> ".nformat($row->ivatotal,2)."</b></td>";
			$data['cuerpo'] .= "</tr></table>\n";
		}
		$export->free_result();

		// SUMARIO DE CREDITOS FISCALES
		$i = 0;
		$mSQL = "SELECT
			SUM((geneimpu+reduimpu+adicimpu)*(fuente IN ('CP','MP'))*IF(tipo IN ('NC','DE'),-1,1)) dedu,
		  	SUM((geneimpu+reduimpu+adicimpu)*(fuente NOT IN ('CP','MP'))*IF(tipo IN ('NC','DE'),-1,1)) nodedu
		  FROM siva WHERE fechal=${anomes}01 AND libro='C' AND tipo<>'RI'";

		$export = $CI->db->query($mSQL);
		if($export->num_rows()){
			$row = $export->row();
			$i++;

			if($i>1) $data['cuerpo'] .= "</table> <br>\n";
			$data['cuerpo'] .= "<b>AJUSTE Y APLICACI&Oacute;N DEL PRORRATEO</b>\n";
			$data['cuerpo'] .= "<table valign='center'  width='100%'>\n";
			$data['cuerpo'] .= "  <tr><td colspan='2' align='left'><b>SUMARIO DE CR&Eacute;DITOS FISCALES</b> </td></tr>\n";
			$data['cuerpo'] .= "  <tr>\n";
			$data['cuerpo'] .= "    <td align='left'>Cr&eacute;ditos Totalmente Deducibles</td>\n";
			$data['cuerpo'] .= "    <td align='right' >".nformat($row->dedu,2)."</td>\n";
			$data['cuerpo'] .= "  </tr><tr>\n";
			$data['cuerpo'] .= "    <td align='left'>Cr&eacute;ditos no Deducibles</td>\n";
			$data['cuerpo'] .= "    <td align='right' >".nformat(0,2)."</td>\n";
			$data['cuerpo'] .= "  </tr><tr>\n";
			$data['cuerpo'] .= "    <td align='left'>Cr&eacute;ditos Parcialmente Deducibles</td>\n";
			$data['cuerpo'] .= "    <td align='right'>".nformat($row->nodedu,2)."</td>\n";
			$data['cuerpo'] .= "  </tr><tr>\n";
			$data['cuerpo'] .= "    <td align='left'>Total Cr&eacute;ditos Fiscales</td>\n";
			$data['cuerpo'] .= "    <td align='right'>".nformat($row->dedu+$row->nodedu,2)."</td>\n";
			$data['cuerpo'] .= "  <tr>\n";
			$data['cuerpo'] .= "</table> <br>\n";
			$data['cuerpo'] .= "<br>\n";

			$data['cuerpo'] .= "<table valign='center' width='100%'>\n";
			$data['cuerpo'] .= "  <tr><td colspan='2' align='left'><b>SUMARIO DE CR&Eacute;DITOS SUJETOS A PRORRATEO</b> </td></tr>\n";
			$data['cuerpo'] .= "  <tr>\n";
			$data['cuerpo'] .= "    <td align='left'>Cr&eacute;ditos Parcialmente Deducibles</td>\n";
			$data['cuerpo'] .= "    <td align='right'>".nformat($row->nodedu,2)."</td>\n";
			$data['cuerpo'] .= "  </tr><tr>\n";
			$data['cuerpo'] .= "    <td align='left'>Cr&eacute;ditos Deducibles (Aplicaci&oacute;n Prorrata: ".nformat($row->nodedu,2)." x ".nformat($prorrata,2)."%) </td>\n";
			$data['cuerpo'] .= "    <td align='right'>".nformat($row->nodedu*$prorrata/100,2)."</td>\n";
			$data['cuerpo'] .= "  </tr><tr>\n";
			$data['cuerpo'] .= "    <td align='left'>Porci&oacute;n sin derecho a Cr&eacute;dito</td>\n";
			$data['cuerpo'] .= "    <td align='right'>".nformat($row->nodedu-$row->nodedu*$prorrata/100,2)."</td>\n";
			$data['cuerpo'] .= "  <tr>\n";
			$data['cuerpo'] .= "</table><br>\n";
			$data['cuerpo'] .= "<br>\n";
			$data['cuerpo'] .= "<table valign='center' width='100%'>\n";
			$data['cuerpo'] .= "  <tr><td colspan=2 align='left'><b>CR&Eacute;DITOS DEDUCIBLES DESPUES DEL PRORRATEO</b> </td></tr>\n";
			$data['cuerpo'] .= "  <tr>\n";
			$data['cuerpo'] .= "    <td align='left'>Total Cr&eacute;ditos Fiscales</td>\n";
			$data['cuerpo'] .= "    <td align='right'>".nformat($row->dedu+$row->nodedu,2)."</td>\n";
			$data['cuerpo'] .= "  </tr><tr>\n";
			$data['cuerpo'] .= "    <td align='left'>Porci&oacute;n sin Derecha a Cr&eacute;dito</td>\n";
			$data['cuerpo'] .= "    <td align='right'>".nformat($row->nodedu-$row->nodedu*$prorrata/100,2)."</td>\n";
			$data['cuerpo'] .= "  </tr><tr>\n";
			$data['cuerpo'] .= "    <td align='left'>Cr&eacute;ditos no Deducibles</td>\n";
			$data['cuerpo'] .= "    <td align='right'>".nformat(0,2)."</td>\n";
			$data['cuerpo'] .= "  </tr>\n";
			$data['cuerpo'] .= "</table>\n";
			$data['cuerpo'] .= "<br>\n";
			$data['cuerpo'] .= "<table valign='center' width='100%'>\n";
			$data['cuerpo'] .= "  <tr>\n";
			$data['cuerpo'] .= "    <td align='left'><b>TOTAL CR&Eacute;DITOS FISCALES DEDUCIBLES...</b></td>\n";
			$data['cuerpo'] .= "    <td align='right'><b style='font-size:1.2em'>".nformat($row->dedu+$row->nodedu*$prorrata/100 ,2)."</b></td>\n";
			$data['cuerpo'] .= "  </tr>\n";
			$data['cuerpo'] .= "</table>\n";
		}
		//$CI->load->view('view_prorrata',$data);
		return $CI->load->view('view_prorrata',$data,true);
	}
}
