<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class TEXTOReporte {
	var $fcount=0;
	var $DBquery;
	var $DBfieldsName;
	var $DBfieldsType;
	var $DBfieldsMax_lengt;
	var $DBcharset;
	var $workbook;
	var $worksheet;
	var $fname;
	var $cols;
	var $ccols;
	var $crows;
	var $Titulo='';
	var $Acumulador=array();
	var $SubTitulo;
	var $SobreTabla;
	var $tituHeader;
	var $tituSubHeader=array();
	var $centrar=array();
	var $wstring=array('string','char');
	var $wnumber=array('real','int','decimal');
	var $wdate=array('date');
	var $fc=5;
	var $cc=0;
	var $ii=0;
	var $fi=0;
	var $totalizar=array();
	var $ctotalizar;
	var $grupo=array();
	var $cgrupo;
	var $dRep = TRUE;
	var $grupoLabel;
	var $colum=0;
	var $rows=array();
	var $fCols=array();
	var $footer = true;

	var $encabezado = '';
	var $encabtabla = '';

	var $separador  = ' ';
	var $sepgrupos  = ' ';

	var $salida = '';
	var $vienen = '';

	var $nropagina  = 1;
	var $nrolinea   = 0;
	var $maxlineas  = 58;

	var $setvan     = 'N';


	function TEXTOReporte($mSQL=''){
		$this->ccols=0;
		if(!empty($mSQL)){
			$CI = & get_instance();
			$CI->load->helper('download');

			$this->DBquery  = $CI->db->query($mSQL);
			$this->DBcharset= $CI->db->char_set;
			$this->charset = ($this->DBcharset=='utf8')? 'UTF-8' : 'ISO-8859-1';
			$data=$this->DBquery->field_data();
			foreach ($data as $field){
				$this->DBfieldsName[]                 =$field->name;
				$this->DBfieldsType[$field->name]     =$field->type;
				$this->DBfieldsMax_lengt[$field->name]=$field->max_length;
			}
		}
	}

	function tcols(){
		$this->dRep=false;
		foreach ($this->DBfieldsName as $row){
			$this->AddCol($row,20,$row);
		}
	}

	function AddCol($DBnom, $width=-1, $TInom , $align='L', $size='', $twidth=-1, $tsize='N'){
		//Add a column to the table
		if ( in_array($DBnom, $this->DBfieldsName) ){
			if(is_array($TInom)) $TInom=implode(' ',$TInom);
			$this->cols[]=array('titulo'=>$TInom,'campo'=>$DBnom,'align'=>$align, 'width'=>$width, 'size'=>$size, 'twidth'=>$twidth, 'tsize'=>$tsize);

			$ancho = $this->cancho($twidth, $width);
			$this->separador .= str_pad('-',$ancho,'-').' ';

			$this->centrar[]='';
			$this->ccols++;
			$this->colum++;
		}
	}

	function Header(){
		$this->ii = 6;
		$charset = $this->charset;
		$this->encabezado .= chr(18);

		if(count($this->tituHeader)>0){
			$ifilas = implode(' ',$this->tituHeader);
			$this->encabezado .= $ifilas."\n";
		}

		if(count($this->tituSubHeader)>0){
			$ifilas = implode(' ',$this->tituSubHeader);
			//$this->encabezado .= $ifilas."\n";
		}

		$this->encabezado .= $this->Titulo."\n";
		if(!empty($this->SubTitulo)){
			$this->encabezado .= $this->SubTitulo."\n";
		}
		if(!empty($this->SobreTabla)){
			$this->encabezado .= $this->SobreTabla."\n";
		}
		$this->encabezado .= chr(15);
	}

	function entabla(){
		$this->encabtabla = $this->separador."\n ";
		$this->sepgrupos  = ' ';
		$aalign=array();
		foreach($this->cols AS $cl=>$cols){
			$ancho = $this->cancho($cols['twidth'], $cols['width']);
			$this->encabtabla .= str_pad(trim($cols['titulo']),$ancho,' ',STR_PAD_BOTH).' ';
			if(isset($cols['align'])){
				if($cols['align']=='C')     $aalign[$cols['campo']]='center';
				elseif($cols['align']=='R') $aalign[$cols['campo']]='right';
				else						$aalign[$cols['campo']]='left';
			}
			if(in_array( $cols['campo'], $this->totalizar )){
				$this->sepgrupos .= str_pad('-',$ancho,'-').' ';
			}else{
				$this->sepgrupos .= str_pad(' ',$ancho,' ').' ';
			}
		}
		$this->encabtabla .= "\n";
		$this->encabtabla .= $this->separador."\n";
		return $aalign;
	}

	function cancho( $twidth, $width){
		if ($twidth > 0 )
			$ancho = $twidth;
		else
			$ancho = round($width*0.7,0);
		return $ancho;
	}

	function Table() {
		if($this->dRep)
		$this->Header();
		$this->salida .= $this->encabezado;
		$this->salida .= "\n";

		//------------campos tabla-------------------------------
		$aalign = $this->entabla();
		$this->salida .= $this->encabtabla;

		// Si no termino utilizan Vienen
		//$this->salida .= " Vienen ......... \n";

		$this->ii = $this->ii+2;
		//----------fin campos tabla-----------------------------

		$this->salida .= $this->vienen;
		$this->salida .= "\n";
		$this->ii = $this->ii+1;

		//----------inicializa valores-----------------------------
		if($this->ctotalizar){
			foreach($this->cols  as $i=>$fila ){
				$gtotal[$fila['campo']]= 0;
			}
			$rgtotal = $gtotal;
		}
		$cambio = false;
		if($this->cgrupo){
			foreach($this->grupo as $fila){
				if($this->ctotalizar) $stotal[]=$rstotal[]=$gtotal;
				$bache[$fila] = NULL;
			}
		}
		$one = $this->cgrupo;
		//----------fin inicializa valores--------------------------
		//**--inicio data set, recorre fila a fila --------------------------

		$this->nropagina  =  1;
		$this->nrolinea   =  1;
		$this->maxlineas  = 50;

		foreach( $this->DBquery->result_array() as $row ){
			//----------Se escriben solo en primer instancia los grupos----------------------
			if ( $this->nrolinea >= $this->maxlineas ){
				$saldo1 = 0;
				if($this->ctotalizar || $this->setvan == 'S' ) {
					foreach( $this->totalizar AS $meco  ) $saldo1 += abs($stotal[0][$meco]);
					$meso = 'Van';
					if ($saldo1 > 0){
						$this->salida .= ' ';
						foreach($this->cols AS $h=>$cols){
							$campo = $cols['campo'];
							$ancho = $this->cancho($cols['twidth'], $cols['width']);
							if(in_array( $campo, $this->totalizar)){
								$this->salida .= str_pad(nformat($stotal[0][$campo]),$ancho,' ',STR_PAD_LEFT).' ';
							} else {
								if ( $meso == 'Van')
									$this->salida .= str_pad($meso,$ancho,' ',STR_PAD_LEFT).' ';
								else
									$this->salida .= str_pad($meso,$ancho,'.',STR_PAD_LEFT).' ';
								$meso = ' ';
							}
						}
						$this->salida .= "\n";
						$this->nrolinea++;
						$this->ii++;
					}
				}


				$this->salida .= "\n".chr(12);
				$this->salida .= $this->encabezado;
				$this->salida .= "\n";
				//------------campos tabla-------------------------------
				$aalign = $this->entabla();
				$this->salida .= $this->encabtabla;

				//-----------Determina si el total quedo truncado -----------\\
				//$saldo1 = 0;
				if($this->ctotalizar || $this->setvan == 'S' ) {
					//foreach( $this->totalizar AS $meco  ) $saldo1 += abs($stotal[0][$meco]);
					$meso = 'Vienen';
					if ($saldo1 > 0){
						$this->salida .= ' ';
						foreach($this->cols AS $h=>$cols){
							$campo = $cols['campo'];
							$ancho = $this->cancho($cols['twidth'], $cols['width']);
							if(in_array( $campo, $this->totalizar)){
								$this->salida .= str_pad(nformat($stotal[0][$campo]),$ancho,' ',STR_PAD_LEFT).' ';
							} else {
								if ( $meso == 'Vienen')
									$this->salida .= str_pad($meso,$ancho,' ',STR_PAD_LEFT).' ';
								else
									$this->salida .= str_pad($meso,$ancho,'.',STR_PAD_LEFT).' ';
								$meso = ' ';
							}
						}
						$this->salida .= "\n";
						$this->nrolinea++;
						$this->ii++;
					}
				}

				//-----------------------------------------------------------\\
				$this->ii = $this->ii+2;
				$this->nrolinea   =  1;
				$this->nropagina++;

			}
			if($one){
				$one = false;
				foreach($this->grupo as $fila)$bache[$fila]=$row[$fila];
				$this->GroupTableHeader($row,1);
			};
			//----------------------------------------------------------------------
			if($this->cgrupo) $cambio=$this->grupoCambio($bache,$row);
			if($cambio){
				foreach($this->grupo as $fila) $bache[$fila]=$row[$fila];
				if ($this->ctotalizar){
					for($u=0;$u<count($this->grupo)-($cambio-1);$u++){//se recorre por grupos

						$this->salida .= $this->sepgrupos."\n";
						$this->nrolinea++;

						$this->salida .= ' ';
						foreach($this->cols AS $h=>$cols){//se recorre por columnas
							$ancho = $this->cancho($cols['twidth'], $cols['width']);
							$campo=$cols['campo'];
							if(in_array($campo,$this->totalizar)){ //se verifica si la columna fue mandada a totalizar
								//----se escribe los totales de grupos----------------------------
								$monto = nformat($stotal[$u][$campo]);
								if ( $aalign[$campo] == 'center') $this->salida .= str_pad($monto, $ancho, ' ',STR_PAD_BOTH);
								if ( $aalign[$campo] == 'left')   $this->salida .= str_pad($monto, $ancho, ' ',STR_PAD_RIGHT);
								if ( $aalign[$campo] == 'right')  $this->salida .= str_pad($monto, $ancho, ' ',STR_PAD_LEFT);
								$this->salida .= ' ';
							}else{
								$this->salida .= str_pad('',$ancho,' ').' ';
							}
						}
						$this->salida .= "\n";
						$this->nrolinea++;
						foreach($this->cols  as $fila){ //se inicializan totale
							$stotal[$u][$fila['campo']] = 0;
						}
						$this->ii++;
					}
				}
				//------se escribe los titulos de grupos----------------------------
				$this->GroupTableHeader($row,$cambio);
				$cambio=false;
			}

			//------se recorre por columnas para calculo de totales y escritura de datos----------------------------
			$this->salida .= ' ';
			foreach($this->cols AS $o=>$cols){
				$campo=$cols['campo'];
				$nf = $row;
				if (preg_match("/^__cC[0-9]+$/", $campo)>0){
					$sal = $this->_parsePattern($this->fCols[$campo]);
					$val = $this->fCols[$campo];
					if (count($sal)>0){
						foreach($sal as $pasa){
							$val = str_replace('<#'.$pasa.'#>',$nf[$pasa],$val);
						}
						$col = '$val='.$val.';';
						eval($col);
						$row[$campo] = $val;
					}
				}

				if ($this->ctotalizar){
					if (in_array($campo,$this->totalizar)){
						$gtotal[$campo] += $row[$campo];
						if($this->cgrupo){
							for($u=0;$u<count($this->grupo);$u++){
								$stotal[$u][$campo]+=$row[$campo];
								$rstotal[$u][$campo] =$stotal[$u][$campo];
							}
						}
						$rgtotal[$campo]=$gtotal[$campo];
						if (in_array($campo, $this->Acumulador)){
							if($this->cgrupo)
								$row[$campo]=$stotal[0][$campo];
							else
								$row[$campo]=$gtotal[$campo];
						}
					}else{
						$total[$campo]=$gtotal[$campo]=$rtotal[$campo]=$rgtotal[$campo]=' ';
						for($u=0;$u<count($this->grupo);$u++){
					 		$stotal[$u][$campo]=$rstotal[$u][$campo]=' ';
					 	}
					}
				}

				//------se escribe los datos----------------------------
				$l = $this->ii;
				$ancho = $this->cancho($cols['twidth'], $cols['width']);
				$this->selectWrite($l-1, $o,$row[$campo],$campo,$aalign[$campo],$ancho);

				//------se escribe los datos----------------------------
			}
			$this->salida .= "\n";
			$this->nrolinea++;
			$this->ii++;
		}
		//**--fin data set, recorre fila a fila --------------------------

		//--escritura totales finales --------------------------
		if ($this->ctotalizar){
			if ($this->cgrupo){
				for($u=0;$u<count($this->grupo);$u++){

					$this->salida .= $this->sepgrupos;
					$this->salida .= "\n";

					$this->salida .= ' ';
					foreach($this->cols AS $h=>$cols){
						$campo=$cols['campo'];
						$ancho = $this->cancho($cols['twidth'], $cols['width']);
						if(in_array($campo,$this->totalizar)){
							//--------escritura totales finales--------------
							$monto = nformat($stotal[$u][$campo]);
							if ( $aalign[$campo] == 'center') $this->salida .= str_pad($monto, $ancho, ' ',STR_PAD_BOTH);
							if ( $aalign[$campo] == 'left')   $this->salida .= str_pad($monto, $ancho, ' ',STR_PAD_RIGHT);
							if ( $aalign[$campo] == 'right')  $this->salida .= str_pad($monto, $ancho, ' ',STR_PAD_LEFT);
							$this->salida .= ' ';
							//$this->salida .= str_pad(nformat($rstotal[$u][$campo]),$ancho,' ',STR_PAD_LEFT).' ';
						} else
							$this->salida .= str_pad(' ',$ancho,' ').' ';
					}
					$this->salida .= "\n";
					foreach($this->cols  as $i=>$fila ){
						$stotal[$u][$fila['campo']] = 0;
					}
					$this->ii++;
				}
			}
			//--------escritura TOTAL FINAL--------------
			$this->salida .= str_replace('-','=',$this->sepgrupos);
			$this->salida .= "\n";

			//$this->salida .= $separador;
			$this->salida .= ' ';
			$this->vienen  = ' ';

			foreach($this->cols AS $h=>$cols){
				$campo = $cols['campo'];
				$ancho = $this->cancho($cols['twidth'], $cols['width']);
				if(in_array( $campo, $this->totalizar)){
					$this->salida .= str_pad(nformat($rgtotal[$campo]),$ancho,' ',STR_PAD_LEFT).' ';
					$this->vienen .= str_pad(nformat($rgtotal[$campo]),$ancho,' ',STR_PAD_LEFT).' ';
				}else{
					$this->salida .= str_pad(' ',$ancho,' ').' ';
					$this->vienen .= str_pad(' ',$ancho,' ').' ';
				}
			}
			$this->salida .= "\n";
			//$this->salida .= $separador;
		}
		//--fin escritura totales finales --------------------------
		//if($this->dRep){
		//	$this->Footer();
		//}
	}

	function setType($campo,$tipo){//relleno
		$this->DBfieldsType[$campo]=$tipo;
	}

	function setVan($van){//relleno
		$this->setvan=$van;
	}


	function setTitulo($tit='Listado',$size='',$font=''){
		$this->Titulo =$tit;
	}

	function setSubTitulo($tit='',$size='',$font=''){
		if(!empty($tit) ) $this->SubTitulo =$tit;
	}

	function setTableTitu($size='',$font=''){

	}

	function setRow($size='',$font=''){
	}

	function setHead($tituHeader='',$size='',$font=''){
	}

	function setSubHead($tituSubHeader='',$size='',$font=''){
	}

	function setHeadValores($param){
		$CI =& get_instance();
		$data= func_get_args();
		foreach($data as $sale)
			$this->tituHeader[]=$CI->datasis->traevalor($sale);
	}

	function setSubHeadValores($param){
		$CI =& get_instance();
		$data= func_get_args();
		foreach($data as $sale)
			$this->tituSubHeader[]=$CI->datasis->traevalor($sale);
	}

	function setAcumulador($param){
		if(is_array($param))
			$data=$param;
		else
			$data= func_get_args();
		foreach($data as $sale){
			if (in_array($sale, $this->DBfieldsName) OR array_key_exists($sale,$this->fCols)){
				$this->Acumulador[]=$sale;
				if (!in_array($sale, $this->totalizar)){
					$this->totalizar[]=$sale;
					$this->ctotalizar=true;
				}
			}
		}
	}

	function setTotalizar($param){
		if(is_array($param))
			$data=$param;
		else
			$data= func_get_args();
		$i=0;
		foreach($data as $sale){
			if (in_array($sale, $this->DBfieldsName) OR array_key_exists($sale,$this->fCols)){
				$this->totalizar[]=$sale;
				$this->ctotalizar=true;
			}
		}
	}

	function setGrupo($param){
		if(is_array($param))
			$data=$param;
		else
			$data= func_get_args();

		foreach($data as $sale){
			if (in_array($sale, $this->DBfieldsName)){
				$this->grupo[]=$sale;
				$this->cgrupo=True;
			}
		}
	}

	function setSobreTabla($SobreTabla,$size=8,$font='Arial'){
		$this->SobreTabla=$SobreTabla;
	}

	function setHeadGrupo($label='',$campo='',$font='',$size='',$type=''){
	}

	function setGrupoLabel($label){
		if(is_array($label))
			$data=$label;
		else
			$data= func_get_args();
		foreach($data as $sale){
			$correcto=true;
			$sal=$this->_parsePattern($sale);
			if (count($sal)>0){
				foreach($sal as $pasa){
					if (!in_array($pasa, $this->DBfieldsName)){
						$correcto=false;
					}
				}
			}else{
				if (!in_array($sale, $this->DBfieldsName)) $correcto=false;
			}
			if($correcto)
				$this->grupoLabel[]=$sale;
			else
				$this->grupoLabel[]=NULL;
		}
	}

	function GroupTableHeader($row,$n=0){
		for($i=$n-1;$i<count($this->grupo);$i++){
			if (!empty($this->grupoLabel[$i])){

				$sal=$this->_parsePattern($this->grupoLabel[$i]);
				if(count($sal)>0){
					$label=$this->grupoLabel[$i];
					foreach($sal as $pasa){
						if($this->DBfieldsType[$pasa]=='date'){
							if(function_exists('dbdate_to_huma')){
								$row[$pasa]=dbdate_to_human($row[$pasa]);
							}
						}
						$label=str_replace('<#'.$pasa.'#>',$row[$pasa],$label);
					}
				}else
					$label=$this->grupoLabel[$i];
			}else{
				$label=$this->grupo[$i].' '.$row[$this->grupo[$i]];
			}

			$this->salida .= ' '.$label."\n";
			$this->ii++;
			$this->nrolinea++;
		}
	}

	function Row($data,$linea=0,$pinta=1) {
	}

	function CalcWidths($width,$align) {
	}

	function add_fila($param){
		$data= func_get_args();
		$fila= array();
		foreach($this->rows  as $i=>$key){
			if(array_key_exists($i, $data))
				$fila[$key]=$data[$i];
			else
				$fila[$key]=' ';
		}
	}

	function AddPage(){
	}

	function Footer(){
		//echo '</table>';
		//$this->centrar[0]=$this->Titulo.' :: Sistema ProteoERP';
		//echo "\nVanjijiji ............\n";
	}

	function Output(){
		if(!array_key_exists('HTTP_USER_AGENT', $_SERVER))
			$_SERVER['HTTP_USER_AGENT']='curl';

		force_download('repo.prn', preg_replace("/[\r]*\n/","\r\n",$this->salida));
	}

	function _parsePattern($pattern){
		$template = $pattern;
		$parsedcount = 0;
		$salida=array();
		while (strpos($template,'#>')>0) {
			$parsedcount++;
			$parsedfield = substr($template,strpos($template,"<#")+2,strpos($template,"#>")-strpos($template,"<#")-2);
			$salida[]=$parsedfield;
			$template = str_replace("<#".$parsedfield ."#>","",$template);
		}
		return $salida;
	}

	function selectWrite($f,$c,$campo,$dbcampo,$align, $twidth=-1){
		if(isset($this->DBfieldsType[$dbcampo])){
			if(    in_array($this->DBfieldsType[$dbcampo], array('real', 4, 5,246))) { $campo=nformat($campo); }
			elseif(in_array($this->DBfieldsType[$dbcampo], array('date',10,12,  7))) { $campo=dbdate_to_human($campo); }
			elseif(in_array($this->DBfieldsType[$dbcampo], array('int' ,1,2,9,3,8))) { $campo=intval($campo); }
		}
		if ( $align == 'center') $this->salida .= str_pad(trim(substr($campo,0,$twidth)), $twidth, ' ',STR_PAD_BOTH);
		if ( $align == 'left')   $this->salida .= str_pad(trim(substr($campo,0,$twidth)), $twidth, ' ',STR_PAD_RIGHT);
		if ( $align == 'right')  $this->salida .= str_pad(trim(substr($campo,0,$twidth)), $twidth, ' ',STR_PAD_LEFT);
		$this->salida .= ' ';
	}

	function grupoCambio($bache,$row){
		$i=0;
		foreach($this->grupo as $fila) {
			$i++;
			if($bache[$fila]!==$row[$fila]){
				return $i;
			}
		}
		return false;
	}

	function AddCof($field=-1,$width=-1,$caption='',$align='L', $tipo=''){
		if(is_array($caption))
			$caption=implode(' ',$caption);
		//Add a column to the table
		if($field!=-1){
			$correcto=false;
			$sal=$this->_parsePattern($field);

			if (count($sal)>0){
				$correcto=true;
				foreach($sal as $pasa){
					if (!in_array($pasa, $this->DBfieldsName)){
						$correcto=false;
					}
				}
			}
			if ($correcto){
				$nname='__cC'.$this->fcount;
				$this->cols[]=array( 'campo'=>$nname, 'titulo'=>$caption,'tipo'=>$tipo,'align'=>$align);
				$this->rows[]=$nname;
				$this->fCols[$nname]=$field;
				$this->fcount++;
			}
		}
	}

	function us_ascii2html($str){
		$rt = rtrim($str);

		//Convierte los caracteres de us-ascii
		if($this->is_utf8($rt)){
			$rt =str_replace(utf8_encode(chr(165)),'Ñ',$rt);
			$rt =str_replace(utf8_encode(chr(164)),'ñ',$rt);
			$rt =str_replace(utf8_encode(chr(166)),'º',$rt);

			$rt =htmlspecialchars($rt,ENT_COMPAT,'UTF-8');

			if($this->DBcharset=='latin1'){
				$rt= utf8_decode($rt);
			}
		}else{
			$rt =str_replace(chr(165),'Ñ',$rt);
			$rt =str_replace(chr(164),'ñ',$rt);
			$rt =str_replace(chr(166),'º',$rt);

			$rt =htmlspecialchars($rt,ENT_COMPAT,'ISO-8859-1');
		}

		$rt =str_replace(' ','&nbsp;',$rt);
		return $rt;
	}

	function is_utf8($str){
		$c=0; $b=0;
		$bits=0;
		$len=strlen($str);
		for($i=0; $i<$len; $i++){
			$c=ord($str[$i]);
			if($c > 128){
				if(($c >= 254)) return false;
				elseif($c >= 252) $bits=6;
				elseif($c >= 248) $bits=5;
				elseif($c >= 240) $bits=4;
				elseif($c >= 224) $bits=3;
				elseif($c >= 192) $bits=2;
				else return false;
				if(($i+$bits) > $len) return false;
				while($bits > 1){
					$i++;
					$b=ord($str[$i]);
					if($b < 128 || $b > 191) return false;
					$bits--;
				}
			}
		}
		return true;
	}

}

class PDFReporte extends TEXTOReporte{
	function PDFReporte($mSQL=''){
		$this->TEXTOReporte($mSQL);
	}
}
