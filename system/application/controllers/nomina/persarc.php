<?php
/**
	ProteoERP
	
	@autor    Andres Hocevar
	@license  GNU GPL v3
*/

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class Persarc extends Controller {
	function __construct(){
		parent::__construct();
		$this->datasis->modulo_nombre( 'PERS', $ventana=0 );
	}

	function planilla($traba,$ano=0){
		$ano = intval($ano);
		if (empty($traba)){ 
			echo 'Falta el trabajador';
			return;
		}
		
		$dbtraba = $this->db->escape($traba);
		if ($ano==0) $ano = date('Y')-1;
		$mSQL = '
		SELECT YEAR(a.fecha) Z18, 
			c.cedula   K14, 
			mid(c.rif,1,1)   S14,
			mid(c.rif,2,1)   T14,
			mid(c.rif,3,1)   U14,
			mid(c.rif,4,1)   V14,
			mid(c.rif,5,1)   W14,
			mid(c.rif,6,1)   X14,
			mid(c.rif,7,1)   Y14,
			mid(c.rif,8,1)   Z14,
			mid(c.rif,9,1)  AA14,
			mid(c.rif,10,1) AB14,
			CONCAT(c.apellido,", ", c.nombre)   A14, 
			SUM(a.valor) C26, 
			b.valor I32,
			(SELECT COUNT(*) FROM hijos WHERE hijos.codigo=a.codigo) G55
		FROM nomina   a
		JOIN utributa b ON b.ano =  YEAR(a.fecha)
		JOIN pers    c ON a.codigo=c.codigo
		WHERE c.id='.$dbtraba.' AND a.concepto IN ("0101","0102","0152") AND YEAR(a.fecha)='.$ano.'
		GROUP BY a.codigo';
		$datos = $this->datasis->damereg($mSQL);
		if (empty($datos)){
			echo 'NO HAY DATOS ';
			return;
		}
		$celdas = array_keys($datos);
		$arch = "./formrep/FORMATOS_TI_01_AR-I.xls";
		$pinfo = pathinfo($arch);
		
		$wb = \PhpOffice\PhpSpreadsheet\IOFactory::load($arch);
		$ws = $wb->setActiveSheetIndex(0);
		$meco = '';
		foreach($celdas as $celda){
			$ws->setCellValue($celda,$datos[$celda]);
		}
		$writer = new Xlsx($wb);
		$arch = "./uploads/FORMATOS_TI_01_AR-I.xls";
		$writer->save($arch);

		echo $meco.' <a href="'.base_url().'uploads/FORMATOS_TI_01_AR-I.xls">Descargar planilla de Excel</a> ';
	}
}
