<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as Lee;

use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

use PhpOffice\PhpSpreadsheet\Cell\DataType as CellDataType;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Helper\Downloader;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class XLSXReporte {
	var $DBquery;
	var $DBfieldsName;
	var $DBfieldsType;
	var $DBfieldsMax_lengt;
	var $workbook;
	var $worksheet;
	var $cols   = [];
	var $ccols  = 0;
	//var $crows;
	var $Titulo   = '';
	var $SubTitulo;
	var $SobreTabla;
	var $tituHeader;
	var $grupoLabel;
	var $ctotalizar;
	var $cgrupo;
	var $colspos;
	var $Logo;

	var $Acumulador    = array();
	var $tituSubHeader = array();
	var $centrar       = array();
	var $wstring       = array('string','char',252,253,254);
	var $wnumber       = array('real','int','decimal',1,2,3,4,5,8,9,16,246);
	var $wdate         = array('date','datetime',7,10,11,12);
	var $totalizar     = array();
	var $grupo         = array();
	var $rows          = array();
	var $fCols         = array();

	var $fc = 5;
	var $cc = 0;
	var $ii = 0;
	var $fi = 0;
	
	var $fcount  = 0;
	var $colum   = 0;
	var $fname   = '';
	var $sistema = '';
	var $dRep    = TRUE;
	var $footer  = true;

	function __construct($mSQL=''){
		$this->ci     = & get_instance();

		$this->ccols  = 0;
		$this->letras = $this->ci->datasis->letras();

		if(!empty($mSQL)){
			$this->DBquery  = $this->ci->db->query($mSQL);
			$data = $this->DBquery->field_data();
			foreach ($data as $field){
				$this->DBfieldsName[]                 = $field->name;
				$this->DBfieldsType[$field->name]     = $field->type;
				$this->DBfieldsMax_lengt[$field->name]= $field->max_length;
			}

			$fechausr = $this->ci->datasis->traevalor('REPFECHAUSR','Mostrar fecha y usuario de quien genero el reporte');
			if($fechausr=='S'){
				$this->sistema = ' '.date('d/m/Y  H:i:s').' '.$this->ci->secu->usuario();
			}else{
				$this->sistema = $this->ci->datasis->traevalor('SISTEMA');
				if(empty($this->sistema)) $this->sistema = 'ProteoERP';
			}

			$this->fname     = tempnam('/tmp', 'reporte.xlsx');
			$this->workbook  = new Spreadsheet();
			$this->worksheet = $this->workbook->getActiveSheet();

			// Set document properties
			$this->workbook->getProperties()->setCreator($this->ci->secu->getnombre())
				->setLastModifiedBy(date('Y-m-d H:i:s'))
				->setTitle($this->Titulo)
				->setSubject($this->sistema)
				->setDescription('Generado desde ProteoERP.')
				->setKeywords('ProteoERP')
				->setCategory('ProteoERP');
		}

		//estilos encabezados
		$estilo = array(
				'font'=>['bold'=>true,'size'=>12,'color'=>['argb'=>'FFFFFF']],
				'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'376092']],
				'alignment'=>['horizontal'=>Alignment::HORIZONTAL_CENTER]
		);

		$estilo1 = array(
				'font'=>['bold'=>true,'size'=>16,'color'=>['argb'=>'FFFFFF']],
				'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'8C1313']],
				'alignment'=>['horizontal'=>Alignment::HORIZONTAL_CENTER]
		);
	}

	function tcols(){
		$this->dRep=false;
		foreach ($this->DBfieldsName as $row){
			$this->AddCol($row,20,$row);
		}
	}

	//******************************************************************
	// Agregar columnas
	function AddCol($DBnom, $width=-1, $TInom ,$align='L', $size=''){
		if (in_array($DBnom, $this->DBfieldsName)){
			// Busca si ya esta en las columnas
			$esta = array_search($DBnom, array_column($this->cols,'campo'));
			if (!$esta){
				if(is_array($TInom)) $TInom = implode(' ',$TInom);
				$this->colspos[$DBnom] = $this->ccols;
				$this->cols[]          = ['titulo'=>$TInom,'campo'=>$DBnom];
				$this->centrar[]       ='';
				$this->ccols++;
				$a = $this->colum;
				$this->colum++;
			}
		}
	}

	//******************************************************************
	// Encabezado
	function Header(){
		$this->ii = 6;
		$tcols    = count($this->cols)-1;
		$lhasta   = $this->letras[$tcols];

		if(count($this->tituHeader)==0){
			$this->tituHeader=array();
		}

		if(count($this->tituSubHeader)==0){
			$this->tituSubHeader=array();
		}

		$this->worksheet
			->setCellValue('A1', $this->utf8(implode(' ',$this->tituHeader)))
			//->setCellValue('A2', $this->utf8(implode(' ',$this->tituSubHeader)))
			->setCellValue('A3', $this->utf8($this->Titulo ))
			->setCellValue('A4', $this->utf8($this->SubTitulo))
			->setCellValue('A5', $this->utf8($this->SobreTabla));


		$this->worksheet->getStyle('A1')->getFont()->setBold(true)->setName('Verdana')->setSize(10);
		$this->worksheet->getStyle('A2')->getFont()->setSize(7)->setItalic(true);

		$this->worksheet->getStyle('A3')->getFont()->setBold(true)->setName('Verdana')->setSize(14);
		$this->worksheet->getStyle('A3:A4')->getAlignment()->setHorizontal('center');


		$lastcol = $lhasta;
		for($i=1;$i<=5;$i++){
			$this->worksheet->mergeCells("A${i}:${lastcol}${i}");
		}
		$this->lastcol=$lastcol;
		$encab='A6:'.$lastcol.'6';
		$this->worksheet->freezePane('A7');
		$this->worksheet->setAutoFilter($encab);
		$this->worksheet->getStyle($encab)->applyFromArray(
			array(
				'font' => array('bold' => true),
				'alignment' => array('horizontal' => Alignment::HORIZONTAL_CENTER,),
				'borders'   => array('button' => array('style' => Border::BORDER_THIN)
				),
				'fill' => array(
					'type'       => Fill::FILL_GRADIENT_LINEAR,
					'rotation'   => 90,
					'startcolor' => array('argb' => 'FFA0A0A0'),
					'endcolor'   => array('argb' => 'FFFFFFFF')
				)
			)
		);

		foreach (range('A', $this->worksheet->getHighestColumn()) as $col) {
			$this->worksheet->getColumnDimension($col)->setAutoSize(true);
		}
	}

	//******************************************************************
	// Cuerpo
	function Table() {
		if($this->dRep)
			$this->Header();//Encabezado
		//------------campos tabla-------------------------------
		foreach($this->cols AS $cl=>$cols){
			$celda = $this->letras[$cl].$this->ii;
			$this->worksheet->setCellValueByColumnAndRow($cl+1,$this->ii,$cols['titulo']);
			$this->worksheet->getStyle($celda)->getFont()->getColor()->setRGB ('FFFFFF');
		}
		$n     = $this->ii;
		$celda = $this->letras[count($this->cols)-1].$n;
		$this->worksheet->getStyle('A'.$n.':'.$celda)
			->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('2066B2');

		$this->ii=$this->ii+2;
		//----------fin campos tabla-----------------------------
		//----------inicializa valores-----------------------------
		if($this->ctotalizar){
			foreach($this->cols  as $i=>$fila ){
				$gtotal[$fila['campo']]= 0;
			}
			$rgtotal=$gtotal;
		}

		//----------fin inicializa valores--------------------------
		//**--inicio data set, recorre fila a fila --------------------------
		foreach($this->DBquery->result_array() as $row){
			//------se recorre por columnas para calculo de totales y escritura de datos----------------------------
			foreach($this->cols AS $o=>$cols){
				$campo=$cols['campo'];
				$nf=$row;
				if (preg_match("/^__cC[0-9]+$/", $campo)>0){
					$sal=$this->_parsePattern($this->fCols[$campo]);
					$val=$this->fCols[$campo];
					if (count($sal)>0){
						foreach($sal as $pasa){
							//if(!is_numeric($nf[$pasa])) $nf[$pasa]=0;
							$val=str_replace('<#'.$pasa.'#>',$nf[$pasa],$val);
						}
						$col='$val='.$val.';';
						eval($col);
						$row[$campo]=$val;
					}
				}

				if ($this->ctotalizar){
					if (in_array($campo,$this->totalizar)){
						$gtotal[$campo] +=$row[$campo];
						if($this->cgrupo){
							for($u=0;$u<count($this->grupo);$u++){
								$stotal[$u][$campo]+=$row[$campo];
								$rstotal[$u][$campo] =$stotal[$u][$campo];
							}
						}
						$rgtotal[$campo]=$gtotal[$campo];
						//if (in_array($campo, $this->Acumulador)) $row[$campo]=$stotal[$u-1][$campo];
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
				$l=$this->ii;
				$this->selectWrite($l-1, $o,$row[$campo],$campo);
				//------se escribe los datos----------------------------
			}
			$this->ii++;
		}
		////**--fin data set, recorre fila a fila --------------------------
		//
		////--escritura totales finales --------------------------
		//if ($this->ctotalizar){
		//		if ($this->cgrupo){
		//			for($u=0;$u<count($this->grupo);$u++){
		//				foreach($this->cols AS $h=>$cols){
		//					$campo=$cols['campo'];
		//					if(in_array($campo,$this->totalizar))
		//						//--------escritura totales finales--------------
		//						$this->worksheet->write_number($this->ii-1, $h,$rstotal[$u][$campo],$this->t2);
		//					else
		//						$this->worksheet->write_number($this->ii-1, $h,' ',$this->t2);
		//				}
		//				foreach($this->cols  as $i=>$fila ){
		//					$stotal[$u][$fila['campo']] = 0;
		//				}
		//				$this->ii++;
		//			}
		//
		//		}
		//	//--------escritura TOTAL FINAL--------------
		//	foreach($this->cols AS $h=>$cols){
		//		$campo=$cols['campo'];
		//		if(in_array($campo,$this->totalizar)){
		//			$this->worksheet->write_number($this->ii-1, $h,$rgtotal[$campo],$this->t1);
		//		}else{
		//			$this->worksheet->write_number($this->ii-1, $h,' ',$this->t1);
		//		}
		//	}
		//}
		////--fin escritura totales finales --------------------------
		//if($this->dRep){
		$this->Footer();

	}

	function setType($campo,$tipo){//relleno
		$this->DBfieldsType[$campo]=$tipo;
	}

	function setTitulo($tit='Listado',$size='',$font=''){
		//$this->Titulo = $tit;
		$this->Titulo = (preg_match('//u', $tit))? utf8_decode($tit) : $tit;
	}

	function setVan($van){
		//$this->setvan=$van;
	}

	function setSubTitulo($tit='',$size='',$font=''){
		if(!empty($tit)){
			$this->SubTitulo = (preg_match('//u', $tit))? utf8_decode($tit) : $tit;
		}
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
			if (in_array($sale, $this->DBfieldsName) || array_key_exists($sale,$this->fCols)){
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
		if(is_array($param)){
			$data=$param;
		}else{
			$data= func_get_args();
		}
		foreach($data as $sale){
			if(in_array($sale, $this->DBfieldsName)){
				$this->AddCol($sale,-1,'G:'.ucwords($sale));
			}
		}

	}

	function setSobreTabla($SobreTabla,$size=8,$font='Arial'){
		$this->SobreTabla = (preg_match('//u', $SobreTabla))? utf8_decode($SobreTabla) : $SobreTabla;
	}

	function setHeadGrupo($label='',$campo='',$font='',$size='',$type=''){
	}

	function setGrupoLabel($label){
		if(is_array($label))
			$data=$label;
		else
			$data=func_get_args();

		foreach($data as $label){
			$salida = $this->_parsePattern($label);
			if(count($salida)){
				foreach($salida as $DBnom){
					$bexis=false;
					foreach($this->cols as $colums){
						if($colums['campo']==$DBnom){
							$bexis=true;
							break;
						}
					}
					if(!$bexis) $this->AddCol($DBnom,-1,'G:'.ucwords($DBnom));
				}
			}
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
			$linea='A'.$this->ii;
			$arreglo[0]=$label;
			$this->worksheet->write_row($linea, $arreglo , $this->h4);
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
		foreach($this->rows as $i=>$key ){
			if(array_key_exists($i,$data))
				$fila[$key]=$data[$i];
			else
				$fila[$key]=' ';
			//$this->worksheet->write($this->ii, $i, $fila[$key]);
		}
		$this->ii++;
	}

	function AddPage(){
	}

	//******************************************************************
	//
	function Footer(){
		foreach($this->totalizar as $tot){
			if(isset($this->colspos[$tot])){
				$pos = $this->letras[$this->colspos[$tot]]; //$this->worksheet->getColumnDimensionByColumn($this->colspos[$tot]); ->getColumnIndex();    //stringFromColumnIndex($this->colspos[$tot]);
				if($this->ii-2 > 7){
					$celda = $pos.($this->ii-1);
					$this->worksheet->setCellValue($celda, "=SUM(${pos}7:${pos}".($this->ii-2).")");
					$this->worksheet->getStyle($celda)->getFont()->getColor()->setRGB ('FFFFFF');
					$this->worksheet->getStyle($celda)->getFont()->setBold(true);
					$this->worksheet->getStyle($celda)->getNumberFormat()->setFormatCode('###,###,##0.00');
				}
			}
		}

		$this->worksheet->setCellValue('A'.($this->ii+2), $this->utf8($this->Titulo.' :: '.$this->sistema));

		$this->worksheet->getStyle('A'.($this->ii+2))->getFont()->setSize(8);
		$this->worksheet->getStyle('A'.($this->ii+2))
			->getAlignment()
			->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$this->worksheet->mergeCells('A'.($this->ii+2).':'.$this->lastcol.($this->ii+2));
		
		$n     = $this->ii-1;
		$celda = $this->letras[count($this->cols)-1].$n;
		$this->worksheet->getStyle('A'.$n.':'.$celda)
			->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('2066B2');

	}

	//******************************************************************
	// Salida
	function Output($ruta=''){
		$nomb='';
		if(empty($nomb)){
			$nomb=date('d-m-Y');
		}
		$fname = preg_replace('/[\/:*?"<>| ]/','',$nomb); //memowrite($nomb);

		if($ruta == ''){ 
			$ruta ='php://output';
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment;filename="reporte.xlsx"');
			header('Cache-Control: max-age=0');
		} else {
			echo $ruta;
		}
		$writer = new Xlsx($this->workbook);
		$writer->save($ruta);
	}

	//******************************************************************
	// Parse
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

	//******************************************************************
	// Imprime la linea
	function selectWrite($f,$c,$campo,$dbcampo){
		if(isset($this->DBfieldsType[$dbcampo])){
			$tipo=$this->DBfieldsType[$dbcampo];
		}else{
			$tipo='';
		}
		$celda = $this->letras[$c].$f;
		$c++;
		if(in_array($tipo,$this->wnumber)){
			$xtypo = DataType::TYPE_NUMERIC;
			$this->worksheet->setCellValueExplicitByColumnAndRow($c,$f,$campo,$xtypo);
			$this->worksheet->getStyle($celda)->getNumberFormat()->setFormatCode('###,###,##0.00');

		}elseif(in_array($tipo,$this->wstring)){
			$campo=trim($campo);
			$xtypo = DataType::TYPE_STRING;
			$this->worksheet->setCellValueExplicitByColumnAndRow($c,$f,$this->utf8($campo),$xtypo);

		}elseif(in_array($tipo,$this->wdate)){
			$xtypo = DataType::TYPE_STRING;
			if(function_exists('dbdate_to_human')){
				$campo=dbdate_to_human($campo);
			}
			$this->worksheet->setCellValueExplicitByColumnAndRow($c,$f,$campo,$xtypo);

		}else{
			if(preg_match('@(^[1-9][0-9]*(\.[0-9]+)?$)|(^0?\.[0-9]+$)@i',$campo)>0){
				$xtypo = DataType::TYPE_NUMERIC;
				$this->worksheet->setCellValueExplicitByColumnAndRow($c,$f,$campo,$xtypo);
			}else{
				$xtypo = DataType::TYPE_STRING;
				$campo=trim($campo);
				$this->worksheet->setCellValueExplicitByColumnAndRow($c,$f,$this->utf8($campo),$xtypo);
			}
		}
	}

	function grupoCambio($bache,$row){
		return false;
	}

	function AddCof($field=-1,$width=-1,$caption='',$align='L', $tipo=''){//$fontsize=11
		if(is_array($caption))
			$caption=implode(' ',$caption);
		//$caption = (preg_match('//u', $caption))? utf8_decode($caption) : $caption;
		//Add a column to the table
		if($field!=-1){
			$correcto=false;
			$sal=$this->_parsePattern($field);

			if(count($sal)>0){
				$correcto=true;
				foreach($sal as $pasa){
					if (!in_array($pasa, $this->DBfieldsName)){
						$correcto=false;
					}
				}
			}
			if ($correcto){
				$nname='__cC'.$this->fcount;
				$this->cols[]=array( 'campo'=>$nname, 'titulo'=>$caption,'tipo'=>$tipo);//,'w'=>$width, 'a'=>$align,'s'=>$fontsize
				$this->rows[]=$nname;
				$this->fCols[$nname]=$field;
				$this->fcount++;
				//$this->setType($nname,'real');
			}
		}
	}

	function setLogo($logo=''){
		if (file_exists($this->Logo))
			$this->Logo = $logo;
		else
			$this->Logo = 'images/logo.jpg';
	}


	function utf8($val){
		if($this->ci->db->char_set=='latin1'){
			return utf8_encode($val);
		}
		return $val;
	}
	
	//******************************************************************
	// Envia el grafico
	function grafico($formato){
		//$CI = & get_instance();
		//echo '<center>'.$CI->genesvg($formato,[]).'</center>';
	}

}

//class PDFReporte extends XLSXReporte{
//	function PDFReporte($mSQL=''){
//		$this->XLSXReporte($mSQL);
//	}
//}
