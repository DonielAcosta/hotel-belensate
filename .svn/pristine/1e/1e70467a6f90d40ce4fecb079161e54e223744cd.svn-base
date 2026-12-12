<?php
/**
 * ProteoERP
 *
 * @autor    Ender Ochoa, Andres Hocevar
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

class XLSReporte { //extends writeexcel_workbookbig  {
	var $DBquery;
	var $DBfieldsName      = [];  // Nombre de los campos
	var $DBfieldsType      = [];  // Tipos de los caPOS
	var $DBfieldsMax_lengt = [];  // Longitud de los campos
	
	var $workbook;
	var $worksheet;
	var $fname = '';    // Nombre del archivo de Salida
	var $cols  = [];    // Arreglo de la columnas con titulo y campo
	var $ccols = 0;   	// Total de columnas
	var $crows;   		// Sin uso
	var $Titulo = '';   // Titulo
	var $SubTitulo;
	var $SobreTabla;
	var $tituHeader;
	var $ctotalizar;
	var $cgrupo;
	var $grupoLabel;
	var $Logo;

	var $letras        = [];
	var $fcount        = 0;
	var $Acumulador    = array();
	var $tituSubHeader = array();
	var $centrar       = array();
	var $wstring       = array('string','char',252,253,254);
	var $wnumber       = array('real','int','decimal',1,2,3,4,5,8,9,16,246);
	var $wdate         = array('date','datetime',7,10,11,12);
	var $totalizar     = array();
	var $grupo         = array();
	
	var $fc = 5;
	var $cc = 0;
	var $ii = 0;
	var $fi = 0;
	
	//var $cgrupos=array();
	var $dRep    = true;
	var $colum   = 0;
	var $rows    = array();
	var $fCols   = array();
	var $footer  = true;
	var $sistema = '';

	function __construct($mSQL=''){
		$CI =& get_instance();

		$this->ccols  = 0;
		$this->letras = $CI->datasis->letras();

		if(!empty($mSQL)){
			$this->DBquery  = $CI->db->query($mSQL);
			$data = $this->DBquery->field_data();
			foreach ($data as $field){
				$this->DBfieldsName[]                 = $field->name;
				$this->DBfieldsType[$field->name]     = $field->type;
				$this->DBfieldsMax_lengt[$field->name]= $field->max_length;
				$this->ccols++;
			}

			$fechausr = $CI->datasis->traevalor('REPFECHAUSR','Mostrar fecha y usuario de quien genero el reporte');
			if($fechausr=='S'){
				$this->sistema = ' '.date('d/m/Y H:i:s').' '.$CI->secu->usuario();
			}else{
				$this->sistema = $CI->datasis->traevalor('SISTEMA');
				if(empty($this->sistema)) $this->sistema = 'ProteoERP';
			}

			$this->fname     = tempnam('/tmp', 'reporte.xlsx');
			$this->workbook  = new Spreadsheet();
			$this->worksheet = $this->workbook->getActiveSheet();

			// Set document properties
			$this->workbook->getProperties()->setCreator($CI->secu->getnombre())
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

	//******************************************************************
	//
	function tcols(){
		$this->dRep=false;
		foreach ($this->DBfieldsName as $row){
			$this->AddCol($row,20,$row);
		}
	}

	//******************************************************************
	// Agrega una columna
	function AddCol($DBnom, $width=-1, $TInom , $align='L', $size=''){
		if (in_array($DBnom, $this->DBfieldsName)){
			if(is_array($TInom)) $TInom=implode(' ',$TInom);
			$this->cols[]    = array('titulo'=>$TInom,'campo'=>$DBnom);
			$this->centrar[] = '';
			$this->ccols++;
			$a = $this->colum;
			$this->colum++;
		}
	}

	//******************************************************************
	// Encabezado
	function Header(){
		$CI =& get_instance();

		$this->ii = 6;
		$cfilas   = $this->centrar;
		$ifilas   = array('');
		$tcols    = count($this->cols)-1;
		$lhasta   = $this->letras[$tcols];
	
		$n = 1;
		if (!empty($this->Logo)){
			$celda  = 'A'.$n;
			$chasta = $lhasta.$n;

			$this->worksheet->mergeCells($celda.':'.$chasta);
			$dibujo = new Drawing();
			$dibujo->setName('Test BMP');
			$dibujo->setPath(__DIR__.'/../../../'.$this->Logo);
			$dibujo->setCoordinates('A1');
			$dibujo->setHeight(40);
			$dibujo->setWorksheet($this->worksheet);
			$this->worksheet->getRowDimension($n)->setRowHeight(40);
			$this->ii++;
			$n++;
		}
		
		// Nombre de la Empresa
		if(count($this->tituHeader)>0){
			foreach($this->tituHeader AS $ifilas ){
				$celda  = 'A'.$n;
				$chasta = $lhasta.$n;

				$this->worksheet->mergeCells($celda.':'.$chasta);

				$this->worksheet->setCellValue($celda, $ifilas);
				$this->worksheet->getRowDimension($n)->setRowHeight(14);
				$this->worksheet->getStyle($celda)
								->getFont()->setBold(true)
                                ->setName('Verdana')
                                ->setSize(10);
				$n++;
			}
		}

		// Direccion
		if(count($this->tituSubHeader)>0){
			foreach($this->tituSubHeader AS $ifilas ){
				$celda  = 'A'.$n;
				$chasta = $lhasta.$n;
				
				$this->worksheet->mergeCells($celda.':'.$chasta);

				$this->worksheet->setCellValue('A'.$n, $ifilas);
				$this->worksheet->getRowDimension($n)->setRowHeight(10);
				$this->worksheet->getStyle('A'.$n)->getFont()->setItalic(true)
                                ->setName('Verdana')
                                ->setSize(7);
				$n++;
			}
		}
		$n++;
		
		// Titulo
		$celda  = 'A'.$n;
		$chasta = $lhasta.$n;
		$this->worksheet->mergeCells($celda.':'.$chasta);
		$this->worksheet->setCellValue('A'.$n, $this->Titulo);
		$this->worksheet->getRowDimension($n)->setRowHeight(16);
		$this->worksheet->getStyle('A'.$n)->getFont()
						->setBold(true)
                              ->setName('Verdana')
                              ->setSize(14);
		$this->worksheet->getStyle('A'.$n)->getAlignment()->setHorizontal('center');
		$n++;

		// Sub Titulo
		$celda  = 'A'.$n;
		$chasta = $lhasta.$n;
		$this->worksheet->mergeCells($celda.':'.$chasta);
		$this->worksheet->setCellValue('A'.$n, $this->SubTitulo);
		$this->worksheet->getRowDimension($n)->setRowHeight(11);
		$this->worksheet->getStyle('A'.$n)->getFont()
						->setBold(false)
						->setItalic(true)
						->setName('Verdana')
						->setSize(9);
		$this->worksheet->getStyle('A'.$n)->getAlignment()->setHorizontal('center');
		$n++;
		$n++;

		// Sobretabla
		$celda  = 'A'.$n;
		$chasta = $lhasta.$n;
		$this->worksheet->mergeCells($celda.':'.$chasta);
		$this->worksheet->setCellValue('A'.$n, $this->SobreTabla);
		$this->worksheet->getRowDimension($n)->setRowHeight(8);
		$this->worksheet->getStyle('A'.$n)->getFont()
						->setBold(false)
						->setItalic(true)
						->setName('Verdana')
						->setSize(7);
		$this->worksheet->getStyle('A'.$n)->getAlignment()->setHorizontal('center');
		$n++;

		return $n;
	}

	//******************************************************************
	// Escribe el cuerpo de la hoja
	function Table() {
		if($this->dRep)
			$n = $this->Header();//Encabezado
		$this->ii = $n;

		$estilo = array(
				'font'=>['bold'=>true,'size'=>10,'color'=>['argb'=>'FFFFFF']],
				'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'2066B2']],
				'alignment'=>['horizontal'=>Alignment::HORIZONTAL_CENTER]
		);


		//----------Encabezado de tabla----------
		$i = 0;
		foreach($this->cols AS $cl=>$cols){
			$celda  = $this->letras[$i].$n;
			$titulo = $cols['titulo'];
			$this->worksheet->setCellValue($celda, $titulo);
			$this->worksheet->getStyle($celda)->getAlignment()->setHorizontal('center');
			$this->worksheet->getStyle($celda)->getFont()->getColor()->setRGB ('FFFFFF');
			$this->worksheet->getStyle($celda)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
			$this->worksheet->getStyle($celda)->getFont()->setBold(true)->setName('Verdana')->setSize(10);
			$i++;
		}

		$this->worksheet->getStyle('A'.$n.':'.$celda)
			->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('2066B2');


		$this->ii = $this->ii+2;
		//----------Fin encabezado tabla-------------


		//----------inicializa valores---------------
		$n = $this->ii;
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
		
		//-----inicio data set, recorre fila a fila ----------------
		foreach( $this->DBquery->result_array() as $row ){
			//----Se escriben solo en primer instancia los grupos---
			if($one){
				$one=false;
				foreach($this->grupo as $fila) $bache[$fila]=$row[$fila];
				$this->GroupTableHeader($row,1);
			};
			//------------------------------------------------------
			if($this->cgrupo) $cambio=$this->grupoCambio($bache,$row);
			if($cambio){
				foreach($this->grupo as $fila)$bache[$fila]=$row[$fila];
				if ($this->ctotalizar){
					for($u=0;$u<count($this->grupo)-($cambio-1);$u++){//se recorre por grupos
						foreach($this->cols AS $h=>$cols){//se recorre por columnas
							$campo = $cols['campo'];
							$n = $this->ii-1;
							$celda = $this->letras[$h].$n;
							if(in_array($campo,$this->totalizar)){ //se verifica si la columna fue mandada a totalizar
								//----se escribe los totales de grupos----------------------------
								$this->worksheet->getStyle($celda)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

								$this->worksheet->getStyle($celda)->getNumberFormat()->setFormatCode('###,###,##0.00');
								$this->worksheet->setCellValueExplicit($celda, $stotal[$u][$campo], DataType::TYPE_NUMERIC);

								$this->worksheet->getStyle($celda)
									->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
									->getStartColor()->setARGB('CFCFCF');
								$this->worksheet->getStyle($celda)->getFont()->setBold(true)->setName('Verdana')->setSize(10);


							}else{
								$this->worksheet->setCellValue($celda, '');
							}
						}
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
				//------se escribe los datos------------
				$l = $this->ii;
				$this->selectWrite($l-1, $o,$row[$campo],$campo);
				$f = $l-1;
				//------se escribe los datos------------
			}
			$this->ii++;
		}
		//**--fin data set, recorre fila a fila -------

		//------escritura totales finales ----------
		if ($this->ctotalizar){
			if ($this->cgrupo){
				for($u=0;$u<count($this->grupo);$u++){
					foreach($this->cols AS $h=>$cols){
						$campo = $cols['campo'];
						$f     = $this->ii-1;
						$celda = $this->letras[$h].$f;
						if(in_array($campo,$this->totalizar)){
							//-------escritura totales finales------
							$this->worksheet->getStyle($celda)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
							$this->worksheet->getStyle($celda)->getNumberFormat()->setFormatCode('###,###,##0.00');
							$this->worksheet->setCellValueExplicit($celda, $rstotal[$u][$campo], DataType::TYPE_NUMERIC);

							$this->worksheet->getStyle($celda)
								->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
								->getStartColor()->setARGB('CFCFCF');
							$this->worksheet->getStyle($celda)->getFont()->setBold(true)->setName('Verdana')->setSize(10);


						}else{
							$this->worksheet->setCellValueExplicit($celda, '', DataType::TYPE_STRING);
						}

					}
					foreach($this->cols  as $i=>$fila ){
						$stotal[$u][$fila['campo']] = 0;
					}
					$this->ii++;
				}
			}
			//--------escritura TOTAL FINAL--------------
			foreach($this->cols AS $h=>$cols){
				$campo = $cols['campo'];
				$f     = $this->ii-1;
				$celda = $this->letras[$h].$f;
				if(in_array($campo,$this->totalizar)){
					$this->worksheet->getStyle($celda)->getNumberFormat()->setFormatCode('###,###,##0.00');
					$this->worksheet->setCellValueExplicit($celda, $rgtotal[$campo], DataType::TYPE_NUMERIC);
				}else{
					$this->worksheet->setCellValueExplicit($celda, '', DataType::TYPE_STRING);
				}
				$this->worksheet->getStyle($celda)->getFont()->getColor()->setRGB ('FFFFFF');
				//$this->worksheet->getStyle($celda)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
				$this->worksheet->getStyle($celda)->getFont()->setBold(true)->setName('Verdana')->setSize(10);
			}
			$f = $this->ii-1;
			$this->worksheet->getStyle('A'.$f.':'.$celda)
			->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('2066B2');

		}
		//--fin escritura totales finales ----------------
		if($this->dRep){
			$this->Footer();
		}

	}

	function setType($campo,$tipo){//relleno
		$this->DBfieldsType[$campo]=$tipo;
	}

	function setVan($van){//relleno
		//$this->setvan=$van;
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
		$CI   =& get_instance();
		$data = func_get_args();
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

	//******************************************************************
	// Etiqueta de Grupo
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

	//******************************************************************
	// Encabezado de grupos
	function GroupTableHeader( $row, $n=0){
		$lhasta   = $this->letras[count($this->cols)-1];
		for($i=$n-1; $i<count($this->grupo); $i++){
			if (!empty($this->grupoLabel[$i])){

				$sal = $this->_parsePattern($this->grupoLabel[$i]);
				if(count($sal)>0){

					$label = $this->grupoLabel[$i];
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
			$arreglo[0] = $label;
			$ii = 0;
			$nn = $this->ii-1;
			foreach($arreglo AS $conte ){
				$celda = $this->letras[$ii].$nn;//die($celda);
				$chasta = $lhasta.$nn;
				$this->worksheet->setCellValue($celda, $conte);
				$this->worksheet->getStyle($celda)->getAlignment()->setHorizontal('left');
				//$this->worksheet->getStyle($celda)->getFont()->getColor()->setRGB ('000000');
				//$this->worksheet->getStyle($celda)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
				$this->worksheet->getStyle($celda)->getFont()
							->setBold(true)
							->setName('Verdana')
							->setSize(10)
							->getColor()->setRGB ('000000');;

				$this->worksheet->mergeCells($celda.':'.$chasta);

				$this->worksheet->getStyle($celda.':'.$celda)
					->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
					->getStartColor()->setARGB('DFDFDF');

				$ii++;
			}

			//$this->worksheet->write_row($linea, $arreglo , $this->h4);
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

	function Footer(){
		$this->centrar[0]=$this->Titulo.' :: '.$this->sistema;
		$filas = $this->centrar;
		$l='A'.($this->ii+2);
		//$this->worksheet->write_row($l, $filas, $this->h5);
	}

	//******************************************************************
	// Salida
	function Output($ruta=''){
		$i = 0;
		foreach($this->cols AS $cl=>$cols){
			$celda  = $this->letras[$i];
			$this->worksheet->getColumnDimension($celda)->setAutoSize(true);
			$i++;
		}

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
	// Escribe la celda
	function selectWrite($f,$c,$campo,$dbcampo){
		if(isset($this->DBfieldsType[$dbcampo])){
			$tipo=$this->DBfieldsType[$dbcampo];
		}else{
			$tipo='string';
		}

		if(!is_null($campo) && $campo!=''){
			if(in_array($tipo,$this->wnumber)){
				$celda = $this->letras[$c].$f;
				$this->worksheet->getStyle($celda)->getNumberFormat()->setFormatCode('###,###,##0.00');
				$this->worksheet->setCellValueExplicit($celda, $campo, DataType::TYPE_NUMERIC);

			}elseif(in_array($tipo,$this->wstring)){
				$celda = $this->letras[$c].$f;
				$this->worksheet->setCellValueExplicit($celda, $campo, DataType::TYPE_STRING);


			}elseif(in_array($tipo,$this->wdate)){
				if(function_exists('dbdate_to_human')){
					$campo=dbdate_to_human($campo);
				}
				$celda = $this->letras[$c].$f;
				$this->worksheet->setCellValue($celda, $campo);
				
			}else{
				if(preg_match('@(^[1-9][0-9]*(\.[0-9]+)?$)|(^0?\.[0-9]+$)@i',$campo)>0){
					$celda = $this->letras[$c].$f;
					$this->worksheet->setCellValue($celda, $campo);

				}else{
					$celda = $this->letras[$c].$f;
					$this->worksheet->setCellValue($celda, $campo);

				}
			}
		}
	}

	function grupoCambio($bache,$row){
		$i=0;
		foreach($this->grupo as $fila) {
			$i++;
			if ($bache[$fila]!==$row[$fila])
				return $i;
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
				$this->cols[]=array( 'campo'=>$nname, 'titulo'=>$caption,'tipo'=>$tipo);//,'w'=>$width, 'a'=>$align,'s'=>$fontsize
				$this->rows[]=$nname;
				$this->fCols[$nname]=$field;
				$this->fcount++;
			}
		}
	}

	function setLogo($logo=''){
		if (file_exists($this->Logo))
			$this->Logo = $logo;
		else
			$this->Logo = 'images/logo.jpg';
	}

}
/*
class PDFReporte extends XLSReporte{
	function __construct($mSQL=''){
		$this->XLSReporte($mSQL);
	}
}
*/
class PDFReporte extends XLSReporte{
	function __construct($mSQL=''){
		parent::__construct($mSQL);
		$rxls = new XLSReporte($mSQL);
	}
}


