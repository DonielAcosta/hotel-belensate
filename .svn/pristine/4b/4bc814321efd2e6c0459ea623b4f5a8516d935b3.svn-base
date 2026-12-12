<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class HTMLReporte {
	var $DBquery;
	var $DBfieldsType;
	var $DBcharset;
	var $workbook;
	var $worksheet;
	var $DBfieldsMax_lengt;
	var $fname;
	var $cols;
	var $ccols;
	var $crows;
	var $SubTitulo;
	var $SobreTabla;
	var $tituHeader;
	var $ctotalizar;
	var $cgrupo;
	var $Logo;
	var $grupoLabel;

	var $fcount       = 0;
	var $DBfieldsName = [];
	var $Titulo       = '';
	var $charset      = 'UTF-8';

	var $Acumulador    = array();
	var $tituSubHeader = array();
	var $centrar       = array();
	var $wstring       = array('string','char');
	var $wnumber       = array('real','int','decimal');
	var $wdate         = array('date');
	var $totalizar     = array();
	var $grupo         = array();
	var $rows          = array();
	var $fCols         = array();
	var $fc            = 5;
	var $cc            = 0;
	var $ii            = 0;
	var $fi            = 0;

	var $dRep    = true;
	var $colum   = 0;

	var $footer  = true;
	var $sistema = 'ProteoERP';
	var $houtput = '';            // Salida
	var $grafico = '';

	//******************************************************************
	function __construct($mSQL=''){
		$this->ccols = 0;
		if(!empty($mSQL)){
			$CI = & get_instance();
			$this->houtput   = $this->encabeza();
			$this->DBquery   = $CI->db->query($mSQL);
			$this->DBcharset = $CI->db->char_set;
			$this->charset   = ($this->DBcharset=='utf8')? 'UTF-8' : 'ISO-8859-1';
			$this->grafico   = '';
			$data=$this->DBquery->field_data();
			foreach ($data as $field){
				$this->DBfieldsName[]                 = $field->name;
				$this->DBfieldsType[$field->name]     = $field->type;
				$this->DBfieldsMax_lengt[$field->name]= $field->max_length;
			}

			$fechausr = $CI->datasis->traevalor('REPFECHAUSR','Mostrar fecha y usuario de quien genero el reporte');
			if($fechausr=='S'){
				$this->sistema = ' '.date('d/m/Y H:i:s').' '.$CI->secu->usuario();
			}else{
				$this->sistema = $CI->datasis->traevalor('SISTEMA');
				if(empty($this->sistema)) $this->sistema = 'ProteoERP';
			}
		} else {
			$this->houtput = '<!DOCTYPE html><html><body><h1>Consulta Vacia</h1></body></html>';
		}
	}
	
	//******************************************************************
	function tcols(){
		$this->dRep = false;
		foreach ($this->DBfieldsName as $row){
			$this->AddCol($row,20,$row);
		}
	}

	//******************************************************************
	function AddCol($DBnom, $width=-1, $TInom ,$align='L', $size='',$sizetxt='',$link='', $img=''){
		$CI =& get_instance();
		//Add a column to the table
		if(!empty($this->DBfieldsName)){
			if (in_array($DBnom, $this->DBfieldsName)){
				if(is_array($TInom)) $TInom=implode('|',$TInom);
				$this->cols[]=array('titulo'=>$TInom,'campo'=>$DBnom,'align'=>$align,'link'=>$link, 'img'=>$img);
				$this->centrar[]='';
				$this->ccols++;
				$this->colum++;
			}
		}
	}


	//******************************************************************
	// Encabezado
	function Header(){
		$CI        =& get_instance();
		$this->ii  = 6;

		if(count($this->tituHeader)>0)
			$ifilas=implode(' ',$this->tituHeader);

		if(count($this->tituSubHeader)>0)
			$ifilas = implode(' ',$this->tituSubHeader);
			
		$this->houtput .= '<h1 style="text-align:center;">'.$CI->datasis->carapecial($this->us_ascii2html($this->Titulo)).'</h1>';

		if(!empty($this->SubTitulo))
			$this->houtput .= '<h2 style="text-align:center;">'.$CI->datasis->carapecial($this->us_ascii2html($this->SubTitulo)).'</h2>';

		if(!empty($this->SobreTabla))
			$this->houtput .= '<h2>'.$CI->datasis->carapecial($this->us_ascii2html($this->SobreTabla)).'</h2>';
	}

	//******************************************************************
	// Hace el listado
	function Table() {
		$CI =& get_instance();

		if($this->dRep)
			$this->Header();//Encabezado

		$this->houtput .= $this->grafico;
		$this->houtput .= '<table>';
		$this->houtput .= '<tr>';

		// Campos tabla
		$aalign = array();
		if(!empty($this->cols)){
			foreach($this->cols AS $cl=>$cols){
				$etitulo = $CI->datasis->carapecial($this->us_ascii2html($cols['titulo']));
				$etitulo = str_replace('|','<br>',$etitulo);
				$this->houtput .= '<th>'.$etitulo.'</th>';
				if(isset($cols['align'])){
					if($cols['align']=='C'){
						$aalign[$cols['campo']]='center';
					}elseif($cols['align']=='R'){
						$aalign[$cols['campo']]='right';
					}else{
						$aalign[$cols['campo']]='left';
					}
				}
			}
		}
		$this->houtput .=  '</tr>';

		$this->ii=$this->ii+2;
		// Fin campos tabla

		// Inicializa valores
		if($this->ctotalizar){
			foreach($this->cols  as $i=>$fila ){
				$gtotal[$fila['campo']]= 0;
			}
			$rgtotal=$gtotal;
		}
		$cambio=false;
		if($this->cgrupo){
			foreach($this->grupo as $fila){
				if($this->ctotalizar) $stotal[]=$rstotal[]=$gtotal;
				$bache[$fila] =NULL;
			}
		}
		$one=$this->cgrupo;
		// Fin inicializa valores

		// Inicio data set, recorre fila a fila
		if(!empty($this->DBquery)){
			foreach( $this->DBquery->result_array() as $row ){
				// Se escriben solo en primer instancia los grupos
				if($one){
					$one = false;
					foreach($this->grupo as $fila)$bache[$fila]=$row[$fila];
					$this->GroupTableHeader($row,1);
				};

				if($this->cgrupo) $cambio=$this->grupoCambio($bache,$row);
				if($cambio){
					foreach($this->grupo as $fila) $bache[$fila]=$row[$fila];
					if ($this->ctotalizar){
						for($u=0;$u<count($this->grupo)-($cambio-1);$u++){//se recorre por grupos
							$this->houtput .= '<tr>';
							foreach($this->cols AS $h=>$cols){//se recorre por columnas
								$campo=$cols['campo'];
								if(in_array($campo,$this->totalizar)){ //se verifica si la columna fue mandada a totalizar
									// Se escribe los totales de grupos
									$this->houtput .= '<td style=\'text-align:'.$aalign[$campo].';border-top-style: solid;border-width:1px;border-color:#000000;\'>'.nformat($stotal[$u][$campo]).'</td>';
								}else{
									$this->houtput .= '<td>&nbsp;</td>';
								}
							}
							$this->houtput .= '</tr>';
							foreach($this->cols  as $fila){ //se inicializan totale
								$stotal[$u][$fila['campo']] = 0;
							}
							$this->ii++;
						}
					}
					// Se escribe los titulos de grupos
					$this->GroupTableHeader($row,$cambio);
					$cambio=false;
				}

				// Recorre por columnas para calculo de totales
				$this->houtput .= '<tr>';
				foreach($this->cols AS $o=>$cols){
					$campo = $cols['campo'];
					$nf    = $row;
					if (preg_match("/^__cC[0-9]+$/", $campo)>0){
						$sal = $this->_parsePattern($this->fCols[$campo]);
						$val = $this->fCols[$campo];
						if (count($sal)>0){
							foreach($sal as $pasa){
								$val=str_replace('<#'.$pasa.'#>',$nf[$pasa],$val);
							}
							$col='$val='.$val.';';
							eval($col);
							$row[$campo]=$val;
						}
					}
	
					if ($this->ctotalizar){
						if (in_array($campo,$this->totalizar)){
							$gtotal[$campo] += $row[$campo];
							if($this->cgrupo){
								for($u=0;$u<count($this->grupo);$u++){
									$stotal[$u][$campo] += $row[$campo];
									$rstotal[$u][$campo] = $stotal[$u][$campo];
								}
							}
							$rgtotal[$campo] = $gtotal[$campo];
							if (in_array($campo, $this->Acumulador)){
								if($this->cgrupo)
									$row[$campo] = $stotal[0][$campo];
								else
									$row[$campo] = $gtotal[$campo];
							}
						}else{
							$total[$campo] = $gtotal[$campo]=$rtotal[$campo]=$rgtotal[$campo]=' ';
							for($u=0;$u<count($this->grupo);$u++){
								$stotal[$u][$campo] = $rstotal[$u][$campo] = ' ';
							}
						}
					}
					
					// Se escribe los datos
					$l = $this->ii;
					$lnk = '';
					if (isset($cols['link'])){
						$lnk = $cols['link'];
						foreach($row as $pasa => $val ){
							//var_dump($pasa);
							if (substr($pasa,0,3)=='__cC'){ // Columna Calculado
								if($this->DBfieldsType[$pasa]=='date'){
									if(function_exists('dbdate_to_human')){
										$val = dbdate_to_human($val);
									}
								}
							}
							$lnk = str_replace('<#'.$pasa.'#>',urlencode($val),$lnk);
						}
					}
	
					$this->selectWrite($l-1, $o,$row[$campo],$campo,$aalign[$campo],$lnk,$cols['img']);
					
					// Se escribe los datos
				}
				$this->houtput .= '</tr>';
				$this->ii++;
			}
		}
		// Fin data set, recorre fila a fila
	
		// Escritura totales finales
		if ($this->ctotalizar){
			if ($this->cgrupo){
				for($u=0;$u<count($this->grupo);$u++){
			
					$this->houtput .= '<tr style="background:#E89300;">';
					foreach($this->cols AS $h=>$cols){
						$campo=$cols['campo'];
						if(in_array($campo,$this->totalizar))
							// Escritura totales finales
							$this->houtput .= '<td style=\'text-align:'.$aalign[$campo].';border-top-style: solid;border-width:1px;border-color:#000000;\'>'.nformat($rstotal[$u][$campo]).'</td>';
						else
							$this->houtput .= '<td></td>';
					}
					$this->houtput .= '</tr>';
					foreach($this->cols  as $i=>$fila ){
						$stotal[$u][$fila['campo']] = 0;
					}
					$this->ii++;
				}
			}
				
			// Escritura TOTAL FINAL
			$this->houtput .= '<tr>';
			foreach($this->cols AS $h=>$cols){
				$campo=$cols['campo'];
				if(in_array($campo,$this->totalizar)){
					$this->houtput .= '<td style="text-align:right;">'.nformat($rgtotal[$campo]).'</td>';
				}else{
					$this->houtput .= '<td></td>';
				}
			}
			$this->houtput .= '</tr>';
		}
		// Fin escritura totales finales
		if($this->dRep){
			$this->Footer();
		}
	}

	function setType($campo,$tipo){//relleno
		$this->DBfieldsType[$campo]=$tipo;
	}

	function setTitulo($tit='Listado',$size='',$font=''){
		$this->Titulo = $tit;
	}

	function setVan($van){
		//$this->setvan=$van;
	}

	function setSubTitulo($tit='',$size='',$font=''){
		if(!empty($tit) ) 
			$this->SubTitulo =$tit;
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
		$CI =& get_instance();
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

			$this->houtput .= '<tr><td colspan=\''.$this->colum.'\' style="background:#2E4B77;font-weight:bold;color:#FAFAFA;">'.$CI->datasis->carapecial($this->us_ascii2html($label)).'</td></tr>';
			$this->ii++;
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
		$this->houtput .= '</table>';
		$this->houtput .= '</body>';
		$this->houtput .= '<!-- '.$this->sistema.' -->';
		$this->houtput .= '</html>';
	}

	function Output(){
		echo $this->houtput;
	}

	function _parsePattern($pattern){
		$template = $pattern;
		$parsedcount = 0;
		$salida = array();
		while (strpos($template,'#>')>0) {
			$parsedcount++;
			$parsedfield = substr($template,strpos($template,"<#")+2,strpos($template,"#>")-strpos($template,"<#")-2);
			$salida[]=$parsedfield;
			$template = str_replace("<#".$parsedfield ."#>","",$template);
		}
		return $salida;
	}

	//******************************************************************
	// Escribe la linea
	function selectWrite($f,$c,$campo,$dbcampo,$align, $link='', $img=''){
		if(isset($this->DBfieldsType[$dbcampo])){
			if(!is_null($campo) && $campo!=''){
				if(    in_array($this->DBfieldsType[$dbcampo], array('real',4,5,246))  ) { $campo=nformat($campo); }
				elseif(in_array($this->DBfieldsType[$dbcampo], array('date',10,12,7))  ) { $campo=dbdate_to_human($campo); }
				elseif(in_array($this->DBfieldsType[$dbcampo], array('int' ,1,2,9,3,8))) { $campo=intval($campo); }
			}
		}

		$campo1 = $this->us_ascii2html($campo);
		if (!empty($img)){
			$atri = explode('_',$img);
			foreach($atri as $aa){
				if(substr($aa,0,1)=='H') $height=substr($aa,1);
				if(substr($aa,0,1)=='B') $border=substr($aa,1);
			}
			$campo1 = img(array('src'=>$campo, 'height' => $height,'border'=>$border));
			
			//$campo1 = $img;
		}

		$this->houtput .= '<td style=\'text-align:'.$align.';\'>';
		if (!empty($link)){
			$this->houtput .= '<a href="#" onclick="ir(\''.$campo.'\',\''.$link.'\');return false;">';
			$this->houtput .= $campo1;
			$this->houtput .= '</a>';
		} else {
			$this->houtput .= $campo1;
		}

		$this->houtput .= '</td>';
	}

	function setLogo($logo=''){
		if (file_exists($this->Logo))
			$this->Logo = $logo;
		else
			$this->Logo = 'images/logo.jpg';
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

	function AddCof($field=-1,$width=-1,$caption='',$align='L', $tipo=''){//$fontsize=11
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
				//$this->setType($nname,'real');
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

	//******************************************************************
	// Configura encabezado de html inicial
	function encabeza(){
		$CI      = & get_instance();
		$charset = $this->charset;
		
		$cabeza = '
<!DOCTYPE html>
<html>
<head>
<meta http-equiv=\'Content-Type\' content=\'text/html; charset='.$charset.'\' >
<title>'.$CI->datasis->carapecial($this->us_ascii2html($this->Titulo)).'</title>
<style type=\'text/css\'>
body{ font-family:Arial, Helvetica, sans-serif; }
h1{font-size:1.2em;padding:0px;margin:0px;}
h2{font-size:0.8em;padding:0px;margin:0px;}
h3{font-size:1em;padding:0px;}
h4{font-size:1em;padding:0px;}

table{
	width:100%;
	border-collapse:collapse;padding:0;
	box-shadow:3px 3px 5px #000000;border-radius:5px;
	position: relative;
	font-size: 7px;
}

th{
	color:#FFFFFF;
	background:#2066B2;
	#background: -moz-linear-gradient(top,  #000000 0%, #3F21FF 100%);
	#background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#000000), color-stop(100%,#3F21FF));
	#background: -webkit-linear-gradient(top,#000000 0%,#3F21FF 100%);
	#background: -o-linear-gradient(top,#000000 0%,#3F21FF 100%);
	#background: -ms-linear-gradient(top,#000000 0%,#3F21FF 100%);
	background: linear-gradient(top,#000000 0%,#3F21FF 100%);
	filter: progid:DXImageTransform.Microsoft.gradient(startColorstr=\'#000000\',endColorstr=\'#3F21FF\',GradientType=0s);
	border-bottom-style: solid;
	border-width:1px;
	border-color:#000000;
	font-size:14px;
	font-weight:bold;
	padding:5px;
	text-align:center;
	vertical-align:top;
	position: sticky;
	top: 0;
}

tr{color:#000000;font-size:10px;font-weight:100;}
tr:hover td{background:#FFF952;}
tr:nth-child(odd) td{background:#EFEFEF;}
tr:nth-child(odd):hover td{background:#FFF952;}
td{background:#FEFEFE;padding:2px 5px;text-align:left;vertical-align:top;}
th:first-child{border-top-left-radius:5px;}
th:last-child{border-top-right-radius:5px;}
tr:last-child td:first-child{border-bottom-left-radius:5px;}
tr:last-child td:last-child{
border-bottom-right-radius:5px;
}

</style>
<script>
function ir(campo,donde){
	window.open("'.site_url().'"+donde+"/", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
}
</script>
</head>
<body>';
	
		return $cabeza;
	}

	//******************************************************************
	// Envia el grafico
	function setgrafico($formato){
		$CI = & get_instance();
		$this->grafico = '<center>'.$CI->genesvg($formato,[]).'</center>';
		//echo $this->grafico; die();
	}
}

class PDFReporte extends HTMLReporte{
	function __construct($mSQL=''){
		parent::__construct($mSQL);
		$rhtml = new HTMLReporte($mSQL);
	}
}
