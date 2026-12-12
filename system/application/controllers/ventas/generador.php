<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

defined('BASEPATH') OR exit('No direct script access allowed');

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as Lee;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\DataType as CellDataType;

//**********************************************************************
//
class Generador extends Controller {
	
	public function index( $mone='D', $dias = 2 ){
		$resultado = shell_exec('pwd');
		$filename  = 'oferta'.$mone.'_'.date('Ymd').'.xlsx';
		$ultimo    = 'ultimo.xlsx';
		if ($mone<>'D') $ultimo = 'ultimob.xlsx';

		$fila_inicio = 12;

		$lee = new Lee();
		$spreadsheet = $lee->load('/usr/samba/generador/ofertascorreo.xlsx'); 

		$spreadsheet->getProperties()
			->setCreator("Sistema ProteoERP")
			->setLastModifiedBy("Sistema ProteoERP")
			->setTitle("Hoja de Pedido")
			->setSubject("Hoja de Pedido")
			->setDescription(
				"Documento generado por ProteoERp para ".$this->datasis->traevalor('TITULO1')
			)
			->setCategory("Mercadeo");


		$validLocale = \PhpOffice\PhpSpreadsheet\Settings::setLocale('es');
		if (!$validLocale) {
			echo 'Unable to set locale to '.$locale." - reverting to en_us<br />\n";
		}

		// Trae los numeros del rif
		$nrif = str_replace('J','', $this->datasis->traevalor('RIF'));
		$nrif = str_replace('-','', $nrif);
		$nrif = str_replace('V','', $nrif);

		$sheet = $spreadsheet->getActiveSheet();
		$sheet->getProtection()->setSheet(true);
		$sheet->getProtection()->setPassword('.'.$nrif.'.');
		$sheet->getProtection()->setSheet(true);
		$sheet->getProtection()->setSort(true);
		$sheet->getProtection()->setInsertRows(true);
		$sheet->getProtection()->setFormatCells(true);

		$ciudad = $this->datasis->traevalor('CIUDAD');
		$sheet->setCellValue('I10', $ciudad.' '.date('d/m/Y H:i'));

		$dias = $this->datasis->traevalor('DIASLISTADEPRECIOS','Dias para las listas de precios');
		if (empty($dias)) $dias=2;

		$mSQL = '
		INSERT IGNORE sinvprec 
			(codigo, descrip, fecha, ultimo, base1, base2, base3, base4, oultimo, obase1,obase2,obase3,obase4, omargen1, omargen2, omargen3, omargen4) 
		SELECT codigo, descrip, now() fecha, 0 ultimo, base1, base2, base3, base4,  ultimo,  base1, base2, base3, base4, margen1, margen2, margen3, margen4
		FROM sinv ';
		$this->db->query($mSQL);

		$forma  = 'X_GENEPEDI';
		$tlista = 'Precios expresados en USD';
		if ($mone == 'P') { 
			$forma  = 'X_GENEPEDP';
			$tlista = 'Precios expresados en Bolivares';
		}
		if ($mone == 'B') $forma = 'X_GENEPEDB';


		$sheet->setCellValue('D10', $tlista);

		$mSQL = $this->datasis->dameval('SELECT proteo FROM formatos WHERE nombre='.$this->db->escape($forma));;

		$estilo = array(
				'font'=>['bold'=>true,'size'=>12,'color'=>['argb'=>'FFFFFF']],
				'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'A52A2A']],
				'alignment'=>['horizontal'=>Alignment::HORIZONTAL_CENTER]
		);

		$estilo1 = array(
				'font'=>['bold'=>true,'size'=>16,'color'=>['argb'=>'FFFFFF']],
				'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'EB7878']],
				'alignment'=>['horizontal'=>Alignment::HORIZONTAL_CENTER]
		);

		// Desprotege las celdas de cliente
		for ( $k=2;$k<10;$k++){
			$sheet->setCellValue('B'.$k, '');
			$sheet->getStyle('B'.$k)->getProtection()
			->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);
		}

		$query  = $this->db->query($mSQL);
		$n      = $fila_inicio;
		$grupo  = '@#@%$#$^&&&*()()()))&*$#';
		$dolarp = $this->datasis->dameval('SELECT proyecta FROM monecam WHERE moneda="USD" AND proyecta>0 ORDER BY fecha DESC LIMIT 1');

		$ultimacol = '';
		foreach ($query->result() as $row){
			// Busca la ultima columna
			if($ultimacol == ''){
				foreach (range('A', 'Z') as $colu) {
					if(!isset($row->$colu))
						break;
					else
						$ultimacol=$colu;
				}
			}

			if ($grupo <> $row->grupo ){
				$sheet->mergeCells('A'.$n.':'.$ultimacol.$n);
				$sheet->setCellValue('A'.$n, $row->nom_grup);
				$grupo = $row->grupo;

				if($row->grupo == 'ZZZZZZZZ' )
					$sheet->getStyle('A'.$n)->applyFromArray($estilo1);
				else
					$sheet->getStyle('A'.$n)->applyFromArray($estilo);

				$n++;
			}
			$sheet->getCell('A'.$n)->setValueExplicit($row->A,CellDataType::TYPE_STRING);
			
			foreach (range('A', $ultimacol) as $colu) {
				$sheet->setCellValue($colu.$n, $row->$colu);
			}

			$sheet->setCellValue('E'.$n, 0);
			$sheet->getStyle('E'.$n)->getProtection()
			->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);

			$amarillo = array('fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'FFFF00']]);
			$sheet->getStyle('E'.$n)->applyFromArray($amarillo);

			$ahora = time();

			$sheet->setCellValue('F'.$n, '=E'.$n.'*D'.$n);
			$sheet->setCellValue('I'.$n, '=D'.$n.'*E'.$n.'*H'.$n);

			$n++;
		}

		$sheet->setCellValue('E'.$n, 'TOTAL:');
		$sheet->setCellValue('F'.$n, '=SUM(F'.$fila_inicio.':F'.($n-1).')');

		$sheet->setCellValue('H'.$n, 'TOTAL:');
		$sheet->setCellValue('I'.$n, '=SUM(I'.$fila_inicio.':I'.($n-1).')');

		$sheet->getStyle('E'.$fila_inicio.':E'.$n)->getNumberFormat()->setFormatCode('#,##0.00');
		$sheet->getStyle('F'.$fila_inicio.':F'.$n)->getNumberFormat()->setFormatCode('#,##0');
		
		$sheet->getStyle('L5:L'.$n)->getNumberFormat()->setFormatCode('#,##0.00');
		$sheet->getStyle('E5:H'.$n)->getNumberFormat()->setFormatCode('#,##0.00');
		$sheet->getStyle('J5:J'.$n)->getNumberFormat()->setFormatCode('#,##0.00');
	
		$sheet->getPageSetup()->setPrintArea('A1:L'.$n);

		$estilo = array(
				'font'=>['bold'=>true,'size'=>12],
				'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'99CC00']]
		);
		$sheet->getStyle('E'.$n)->applyFromArray($estilo);
		$sheet->getStyle('F'.$n)->applyFromArray($estilo);

		$sheet->getStyle('H'.$n)->applyFromArray($estilo);
		$sheet->getStyle('I'.$n)->applyFromArray($estilo);


        ob_start();
        $writer = new Xlsx($spreadsheet);
        $writer->save('/usr/samba/generador/'.$filename); 
		$writer->save('/srv/www/htdocs/generador/'.$filename);
		$writer->save('/srv/www/htdocs/generador/'.$ultimo);
        ob_end_clean();

		echo '<h1>Libro de excell generado para ventas</h1> <a href="/generador/'.$filename.'">'.$filename.'</a>'; //
		return;

	}


	//******************************************************************
	// Lista con precio proyectado
	public function proyecta(){
		$this->index( 'P', 2 );	
	}
		
	//******************************************************************
	// Llena una hoja de excel con un formato
	public function llenaexcel($formato){
		$resultado = shell_exec('pwd');
		$filename = 'oferta_'.date('Ymd').'.xlsx';

		$fila_inicio = 12;

		$lee = new Lee();
		$spreadsheet = $lee->load('/usr/samba/generador/ofertascorreo.xlsx'); 

		// Trae los numeros del rif
		$nrif = str_replace('J','', $this->datasis->traevalor('RIF'));
		$nrif = str_replace('-','', $nrif);
		$nrif = str_replace('V','', $nrif);

		$sheet = $spreadsheet->getActiveSheet();
		$sheet->getProtection()->setSheet(true);
		$sheet->getProtection()->setPassword('.'.$nrif.'.');
		$sheet->getProtection()->setSheet(true);
		$sheet->getProtection()->setSort(true);
		$sheet->getProtection()->setInsertRows(true);
		$sheet->getProtection()->setFormatCells(true);

		$ciudad = $this->datasis->traevalor('CIUDAD');
		$sheet->setCellValue('I10', $ciudad.' '.date('d/m/Y H:i'));

		$query = $this->db->query("SELECT valor FROM valores WHERE nombre = 'DIASLISTADEPRECIOS'");
		$row = $query->row();
		if (isset($row)){ if($row->valor > 0 ) $dias = $row->valor;}

		$mSQL = '
		INSERT IGNORE sinvprec 
			(codigo, descrip, fecha, ultimo, base1, base2, base3, base4, oultimo, obase1,obase2,obase3,obase4, omargen1, omargen2, omargen3, omargen4) 
		SELECT codigo, descrip, now() fecha, 0 ultimo, base1, base2, base3, base4,  ultimo,  base1, base2, base3, base4, margen1, margen2, margen3, margen4
		FROM sinv ';
		$query = $this->db->query($mSQL);

		$mSQL = '';
		$query = $this->db->query("SELECT proteo FROM formatos WHERE nombre='X_GENEPEDI'");
		$row = $query->row();
		if (isset($row)){ if( !empty($row->proteo) ) $mSQL = $row->proteo;}

		$estilo = array(
				'font'=>['bold'=>true,'size'=>12,'color'=>['argb'=>'FFFFFF']],
				'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'A52A2A']],
				'alignment'=>['horizontal'=>Alignment::HORIZONTAL_CENTER]
		);

		$estilo1 = array(
				'font'=>['bold'=>true,'size'=>16,'color'=>['argb'=>'FFFFFF']],
				'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'EB7878']],
				'alignment'=>['horizontal'=>Alignment::HORIZONTAL_CENTER]
		);

		$query = $this->db->query($mSQL);
		$n = $fila_inicio;
		$grupo = '@#@%$#$^&&&*()()()))&*$#';

		$ultimacol = '';
		foreach ($query->result() as $row){
			// Busca la ultima columna
			if($ultimacol == ''){
				foreach (range('A', 'Z') as $colu) {
					if(!isset($row->$colu))
						break;
					else
						$ultimacol=$colu;
				}
			}

			if ($grupo <> $row->grupo ){
				$sheet->mergeCells('A'.$n.':'.$ultimacol.$n);
				$sheet->setCellValue('A'.$n, $row->nom_grup);
				$grupo = $row->grupo;
				if($row->grupo == 'ZZZZZZZZ' )
					$sheet->getStyle('A'.$n)->applyFromArray($estilo1);
				else
					$sheet->getStyle('A'.$n)->applyFromArray($estilo);
				$n++;
			}
			$sheet->getCell('A'.$n)->setValueExplicit($row->A,CellDataType::TYPE_STRING);
			

			foreach (range('A', $ultimacol) as $colu) {
				$sheet->setCellValue($colu.$n, $row->$colu);
			}

			$sheet->setCellValue('E'.$n, 0);
			$sheet->getStyle('E'.$n)->getProtection()
			->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);

			$amarillo = array('fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'FFFF00']]);
			$sheet->getStyle('E'.$n)->applyFromArray($amarillo);

			$ahora = time();

			$sheet->setCellValue('F'.$n, '=E'.$n.'*D'.$n);
			$sheet->setCellValue('I'.$n, '=D'.$n.'*E'.$n.'*H'.$n);

			$n++;
		}

		$sheet->setCellValue('E'.$n, 'TOTAL:');
		$sheet->setCellValue('F'.$n, '=SUM(F'.$fila_inicio.':F'.($n-1).')');

		$sheet->setCellValue('H'.$n, 'TOTAL:');
		$sheet->setCellValue('I'.$n, '=SUM(I'.$fila_inicio.':I'.($n-1).')');

		$sheet->getStyle('E'.$fila_inicio.':E'.$n)->getNumberFormat()->setFormatCode('#,##0.00');
		$sheet->getStyle('F'.$fila_inicio.':F'.$n)->getNumberFormat()->setFormatCode('#,##0');
		
		$sheet->getStyle('L5:L'.$n)->getNumberFormat()->setFormatCode('#,##0.00');
		$sheet->getStyle('E5:H'.$n)->getNumberFormat()->setFormatCode('#,##0.00');
		$sheet->getStyle('J5:J'.$n)->getNumberFormat()->setFormatCode('#,##0.00');

		$estilo = array(
				'font'=>['bold'=>true,'size'=>12],
				'fill'=>['fillType'=>Fill::FILL_SOLID,'startColor'=>['argb'=>'99CC00']]
		);
		$sheet->getStyle('E'.$n)->applyFromArray($estilo);
		$sheet->getStyle('F'.$n)->applyFromArray($estilo);

		$sheet->getStyle('H'.$n)->applyFromArray($estilo);
		$sheet->getStyle('I'.$n)->applyFromArray($estilo);
	
        ob_start();
        $writer = new Xlsx($spreadsheet);
        $writer->save('/usr/samba/generador/'.$filename); 
		$writer->save('/srv/www/htdocs/generador/'.$filename);
		$writer->save('/srv/www/htdocs/generador/ultimo.xlsx');
        ob_end_clean();

		echo '<h1>Libro de excell generado para ventas</h1> <a href="/generador/'.$filename.'">'.$filename.'</a>'; //
		return;
	} 
	
}
