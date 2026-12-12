<?
//@config
	set_time_limit(3000);
	$obj->SetTitle('Prueba1');
	$obj->SetSubject('Para prueba');
	$obj->SetKeywords('TCPDF, PDF, example, test, guide');
	$obj->setHeaderFont(Array('helvetica', '', 6));


	$pie     = $this->datasis->traevalor('SISTEMA');
	//$obj->SetHeaderData('mla.jpg',30,$titulo1,$titulo2."\n".$titulo3."\n".$titulo4);
	$obj->setPrintHeader(FALSE);
	$obj->AddPage('','LETTER');
	$tpag  = $obj->getPageHeight();
	$tmh   = $obj->getHeaderMargin();
	$tmf   = $obj->getFooterMargin();

	$obj->narchivo = 'ETIQUETAS1';
	$obj->textpie[0]  = '';
	$obj->textpie[1]  ='Etiquetas';
	$obj->textpie[2]  =$this->datasis->traevalor('TITULO3');
	$obj->textpie[3]  ='Pagina ';
	$obj->textpie[4]='**'.$this->datasis->traevalor('SISTEMA').'**';

	$this->consultas();
//@@config

//@encab

//@@encab

//@encab2

//@@encab2

//@encab3

//@@encab3

//@pie
	//$pdf->Cell(186, 20, 'PIE DE LA PAGINA 1', 1, 1, 'C');
//@@pie

//@pie2
	//$pdf->Cell(186, 40, 'PIE DE LAS PAGINAS DEL MEDIO', 1, 1, 'C');
//@@pie2

//@pie3

//@@pie3

//@cuerpo
	require_once(APPPATH.'/controllers/inventario/consultas.php');
	//279 × 216
	$titulo = $this->datasis->traevalor('TITULO1');
	$rif = $this->datasis->traevalor('RIF');
	$limite=275;
	$anchoi=60;
	$alto=30;
	//$objt->SetY($objt->lencabp);
	//$this->encab($objt);

	$bandera=1;
	$objt->setY(10);
	$mitad=$objt->getPageWidth()/3;
	$mitad=$mitad-10;
	$tampag=$objt->getPageHeight();
	//$objt->setFillColor(0,0,0,5);
	$est_line=array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0,'color' => array(0, 0, 0));
	$objt->SetLineStyle($est_line);
	//$objt->Cell(0,4,'etiqueta',0,1,'C',1);
	$i=0;$ii=0;

	foreach($this->detalle AS $items){
		//$bandera++;
		if(($objt->getY()+$alto) >= $limite){
			$objt->addPage('','LETTER');
			$objt->SetY(10);
		}
		for($i=0;$i<$this->cant;$i++){

			if(($objt->getY()+$alto) >= $limite){
				$objt->addPage('','LETTER');
				$objt->SetY(10);
			}
			$objt->SetFont('arial', 'B', 6);
			$aux1=$objt->getY();
			$aux3=$objt->getX();
			$objt->MultiCell(($mitad/2)+10,6,$titulo,0,'L',0);

			$aux5=$objt->getY();
			$objt->setXY($aux3+($mitad/2)+10,$aux1);
			$objt->Cell($mitad/2,4,'Fecha: '.date('m/Y'),0,1);

			$objt->setXY($aux3+($mitad/2)+10,$aux1+2);
			$objt->Cell($mitad/2,4,'Rif:  '.$rif,0,1);

			$objt->Line($aux3, $aux1, $aux3+$mitad, $aux1,$est_line);
			$objt->Line($aux3, $aux5, $aux3+$mitad, $aux5,$est_line);
			$objt->setXY($aux3,$aux5);

			$objt->SetFont('arial', 'B', 12);
			$descufijo=consultas::_desc_precio($items->codigo,'sinv');
			$precio= $items->precio-($items->precio*$descufijo/100);
			$tasa  = trim(intval($items->iva));
			$base  = round($precio*100/(100+$tasa),2);
			$iva   = round($precio-$base,2);

			$objt->Cell(29,5,'PMVP: ', 0, 0, 'R', 0, '', 0);
			$objt->Cell(33,5,'Bs. '.$base."   ",   0, 0, 'R', 0, '', 0);

			$objt->setXY($aux3,$aux5+5);
			$objt->Cell(29,5,'IVA '.$tasa.'%:', 0, 0, 'R', 0, '', 0);
			$objt->Cell(33,5, 'Bs. '.$iva."   ",         0, 0, 'R', 0, '', 0);

			$objt->setXY($aux3,$aux5+10);
			$objt->Cell(29,5,'Total a pagar:',   'B', 0, 'R', 0, '', 0);
			$objt->Cell(33,5,'Bs. '.nformat($precio)."   ", 'B', 0, 'R', 0, '', 0);

			$objt->setXY($aux3,$aux5+16);
			$objt->SetFont('arial', 'B', 6);

			$objt->setX($aux3);
			$objt->SetFont('arial', 'B', 8);
			$objt->MultiCell($mitad,10,substr(trim($items->descrip),0,30)."\n".'PLU:  '.$items->codigo.'  BARRAS: '.$items->barras,0,'C',0,1);
			//$objt->setX($aux3);

			if($bandera==3){
				$objt->Line($aux3+$mitad, $aux1, $aux3+$mitad, $aux1+$alto,$est_line);//VERT 2
				$objt->Line($aux3,$aux1,$aux3,$aux1+$alto,$est_line);//vert1
				//$objt->Line($aux3+$anchoi,$aux1+4,$aux3+$anchoi,$aux1+$anchoi+5);
				$objt->Line($aux3, $aux1+$alto, $aux3+$mitad,$aux1+$alto);//horizontal
				$objt->setY($aux1+$alto+2);
				$bandera=1;
			}elseif($bandera==2){
				$objt->Line($aux3+$mitad,$aux1,$aux3+$mitad,$aux1+$alto,$est_line);
				$objt->Line($aux3,$aux1,$aux3,$aux1+$alto);
				//$objt->Line($aux3+$anchoi,$aux1+4,$aux3+$anchoi,$aux1+$anchoi+5);
				$objt->Line($aux3,$aux1+$alto,$aux3+$mitad,$aux1+$alto,$est_line);
				$objt->setXY($aux3+$mitad+3,$aux1);
				$bandera++;
			}else{
				$objt->Line($aux3+$mitad, $aux1, $aux3+$mitad, $aux1+$alto,$est_line);//vert2
				$objt->Line($aux3,$aux1,$aux3,$aux1+$alto);//vert1
				//$objt->Line($aux3+$anchoi,$aux1+4,$aux3+$anchoi,$aux1+$anchoi+5);
				$objt->Line($aux3,$aux1+$alto,$aux3+$mitad,$aux1+$alto);//horizontal2
				$objt->setXY($aux3+$mitad+3,$aux1);
				$bandera++;
			}
		}
	}
	//$op=$this->input->post("opcion");
	$objt->Output($objt->narchivo.'.pdf','D');
//@@cuerpo

//@enc_der

//@@enc_der

//@consultas
	$this->cant=$this->input->post('cant');
	$mSQL=$this->input->post('consul');

	$mSQL_1=$this->db->query($mSQL);
	//$row = $mSQL_1->row();

	$this->detalle =$mSQL_1->result();
	//echo $cant."<br>";
	//print("<pre>");
	//print_r($this->detalle);
//@@consultas

?>
