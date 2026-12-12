<?php
require_once('sfac.php');
class mensualidad extends sfac {

	var $titp  = 'Mensualidad';
	var $tits  = 'Cobro de servicios mensuales';
	var $url   = 'ventas/mensualidad/';
	var	$vnega = 'S';


	function __construct(){
		parent::__construct();
		$this->back_dataedit='/datafilter';
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		//$this->datasis->modulo_id(216,1);
	}

	//******************************************************************
	// Para facturar servicios por mes
	//
	function servxmes($status){
		$this->load->library('validation');
		$this->genesal=false;
		$this->back_url=$this->url.'filteredgrid';

		$cliente = $this->input->post('cod_cli');
		$nombre  = $this->input->post('fnombre');
		$cana    = $this->input->post('cana_0');
		$sfpatipo= trim($this->input->post('tipo_0'));
		$utribu  = $this->input->post('utribu');
		unset($_POST['utribu']);

		if($sfpatipo=='-' || empty($sfpatipo)){
			//echo 'Debe seleccionar una forma de pago';
			$rt=array(
				'status' =>'B',
				'mensaje'=>'Debe seleccionar una forma de pago',
				'pk'     =>'',
				'manual' =>$manual,
				'vuelto' =>0
			);
			echo json_encode($rt);
			return;
		}

		//Averigua si es residencial o no para cobrar iva
		$tipotari= trim($this->datasis->dameval('SELECT b.tipo FROM scli AS a JOIN tarifa AS b ON a.tarifa=b.id WHERE cliente='.$this->db->escape($cliente)));
		if($tipotari=='C'){
			$codigo = $this->datasis->traevalor('SINVTARIFAIVA','RELACIONA ARTICULO CON LOS SERVICOS CON IVA');
		}else{
			$codigo = $this->datasis->traevalor('SINVTARIFA','RELACIONA ARTICULO CON LOS SERVICIOS');
		}

		if(empty($cana) || empty($cliente)){
			echo 'Los campos de cliente y cantidad son obligatorios.';

			return;
		}

		if(!$this->validation->existescli($cliente)){
			echo 'El c&oacute;digo del cliente es inv&aacute;lido';
			return;
		}

		if(empty($nombre)){
			echo 'El campo nombre es necesario.';
			return;
		}else{
			$dbcliente=$this->db->escape($cliente);
			$nom= $this->datasis->dameval('SELECT nombre FROM scli WHERE cliente='.$dbcliente);
			if(empty($nom)){
				$dbnombre = $this->db->escape(utf8_decode($nombre));
				$mSQL="UPDATE scli SET nombre=$dbnombre WHERE cliente=$dbcliente";
				$this->db->simple_query($mSQL);
			}
		}

		$sclir  = $this->datasis->damereg("SELECT * FROM scli WHERE cliente= ".$this->db->escape($cliente));
		$sinvr  = $this->datasis->damereg("SELECT * FROM sinv WHERE codigo = ".$this->db->escape($codigo));

		$campos = $this->db->list_fields('sfac');
		if (!in_array('upago',$campos)){
			$mSQL="ALTER TABLE `sfac` ADD COLUMN `upago` INT(10) NULL DEFAULT NULL COMMENT 'Fecha desde que se pago el servicio mensual' AFTER `maestra`;";
			$this->db->simple_query($mSQL);
		}

		if ($status=='insert'){
			$meses=array('Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');

			$date   = DateTime::createFromFormat('Ymd', $sclir['upago'].'01');

			$desde = dbdate_to_human($sclir['upago'].'01','m/Y');

			$tarifa= round($this->input->post('preca_0'),2);

			$_POST['pfac']        = '';
			$_POST['fecha']       = date('d/m/Y');
			$_POST['cajero']      = $this->secu->getcajero();
			$_POST['vd']          = $this->secu->getvendedor();
			$_POST['almacen']     = $this->secu->getalmacen();
			$_POST['tipo_doc']    = 'F';
			$_POST['factura']     = '';
			//$_POST['cod_cli']     = $row->cliente;
			$_POST['sclitipo']    = '1';
			$_POST['nombre']      = $sclir['nombre'];
			$_POST['rifci']       = $sclir['rifci'];
			$_POST['direc']       = $sclir['dire11'];
			$_POST['upago']       = $sclir['upago'];

			$monto  = 0;
			$costos = $this->_utributa($sclir['upago'],$cana);
			foreach($costos as $id=>$val){
				$preca = round($val[0]*$utribu,2);
				$tota  = $preca*$val[1];

				$date->add(new DateInterval('P1M'));
				$ind = 'codigoa_'.$id;  $_POST[$ind] = $codigo;
				$ind = 'desca_'.$id;    $_POST[$ind] = $sinvr['descrip'];
				$ind = 'cana_'.$id;     $_POST[$ind] = $val[1];
				$ind = 'preca_'.$id;    $_POST[$ind] = $preca;
				$ind = 'tota_'.$id;     $_POST[$ind] = $tota;
				$ind = 'precio1_'.$id;  $_POST[$ind] = 0;
				$ind = 'precio2_'.$id;  $_POST[$ind] = 0;
				$ind = 'precio3_'.$id;  $_POST[$ind] = 0;
				$ind = 'precio4_'.$id;  $_POST[$ind] = 0;
				$ind = 'itiva_'.$id;    $_POST[$ind] = round($sinvr['iva'],2);
				$ind = 'sinvpeso_'.$id; $_POST[$ind] = 0;
				$ind = 'sinvtipo_'.$id; $_POST[$ind] = 'Servicio';

				$ind = 'detalle_'.$id;
				if($val[1]>1){
					$_POST[$ind] = 'Desde '.$meses[$date->format('n')-1].' de '.$date->format('Y');
					$mm=$val[1]-1;
					$date->add(new DateInterval('P'.$mm.'M'));
					$_POST[$ind] .= ' hasta '.$meses[$date->format('n')-1].' de '.$date->format('Y');
				}else{
					$_POST[$ind] = 'Mes '.$meses[$date->format('n')-1].' de '.$date->format('Y');
				}

				$monto += $tota;
			}

			//$_POST['tipo_0']     = $this->input->post('fcodigo');
			$_POST['sfpafecha_0']  = '';
			//$_POST['num_ref_0']  = $this->input->post('fcomprob');
			$_POST['banco_0']      = '';
			$_POST['monto_0']      = $monto*(1+($sinvr['iva']/100)) ;

			if($monto<=0){
				echo 'Monto incorrecto.';
				return;
			}

			ob_start();
				parent::dataedit();
				$rt = ob_get_contents();
			@ob_end_clean();

			$getdata=json_decode($rt,true);
			if($getdata['status']=='A'){
				echo "Venta Guardada ".$getdata['pk']['id'];
			}else{
				echo $getdata['mensaje'];
			}
		}
	}

	//******************************************************************
	// Para facturar gas por mes
	//
	function gasxmes($status){
		$this->load->library('validation');
		$this->genesal = false;
		$this->back_url=$this->url.'jqgas';

		$cliente  = $this->input->post('cod_cli');
		$cana     = $this->input->post('cana');
		$formap   = $this->input->post('formap');
		$num_ref  = $this->input->post('num_ref');
		$suspende = $this->input->post('suspende');
		if ( $suspende == 'true') $suspende = true; else $suspende = false;

		$tpreca   = $this->input->post('preca');
	
		$email   = $this->input->post('email');
		$rifci   = $this->input->post('rifci');
		$telefono= $this->input->post('telefono');

		$dbcliente = $this->db->escape($cliente);
		// Arregla la cedula y el correo
		if ( !empty($rifci) ) {
			$rifci = strtoupper($rifci);
			$rifci = str_replace(".","",$rifci);
			$rifci = str_replace(",","",$rifci);
			$rifci = str_replace("-","",$rifci);
			$rifci = str_replace(" ","",$rifci);
			$this->db->query('UPDATE scli SET rifci='.$this->db->escape($rifci).' WHERE cliente='.$dbcliente);
		}
		if ( !empty($email) ) {
			$this->db->query('UPDATE scli SET email='.$this->db->escape($email).' WHERE cliente='.$dbcliente);
		}
		if ( !empty($telefono) ) {
			$this->db->query('UPDATE scli SET telefono='.$this->db->escape($telefono).' WHERE cliente='.$dbcliente);
		}
		
		if($formap=='-' || empty($formap)){
			//echo 'Debe seleccionar una forma de pago';
			$rt=array(
				'status' =>'B',
				'mensaje'=>'Debe seleccionar una forma de pago',
				'pk'     =>'',
				'manual' =>'N',
				'vuelto' =>0
			);
			echo json_encode($rt);
			return;
		}

		if( empty($cliente)){
			//echo 'Los campos de cliente y cantidad son obligatorios.';
			$rt=array(
				'status' =>'B',
				'mensaje'=>'El campo de cliente es obligatorio.',
				'pk'     =>'',
				'manual' =>'N',
				'vuelto' =>0
			);
			echo json_encode($rt);
			return;
		}

		if( empty($cana) && $tpreca == 0 ){
			//echo 'Los campos de cliente y cantidad son obligatorios.';
			$rt=array(
				'status' =>'B',
				'mensaje'=>'El campo de cantidad debe ser mayor que 0.',
				'pk'     =>'',
				'manual' =>'N',
				'vuelto' =>0
			);
			echo json_encode($rt);
			return;
		}

		if(!$this->validation->existescli($cliente)){
			//echo 'El c&oacute;digo del cliente es inv&aacute;lido';
			$rt=array(
				'status' =>'B',
				'mensaje'=>'El codigo del cliente es invalido',
				'pk'     =>'',
				'manual' =>'N',
				'vuelto' =>0
			);
			echo json_encode($rt);
			return;
		}

		$sclir  = $this->datasis->damereg("SELECT * FROM scli WHERE cliente= ".$this->db->escape($cliente));
		$campos = $this->db->list_fields('sfac');

		if ($status=='insert'){
			$meses = array('Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');
			$date  = DateTime::createFromFormat('Ymd', $sclir['upago'].'01');
			$desde = dbdate_to_human($sclir['upago'].'25','m/Y');

			$tarifa= round($this->input->post('preca_0'),2);

			$_POST['pfac']     = '';
			$_POST['fecha']    = date('d/m/Y');
			$_POST['cajero']   = $this->secu->getcajero();
			$_POST['vd']       = $this->secu->getvendedor();
			$_POST['almacen']  = $this->secu->getalmacen();
			$_POST['tipo_doc'] = 'F';
			$_POST['factura']  = '';
			$_POST['sclitipo'] = '1';
			$_POST['nombre']   = $sclir['nombre'];
			$_POST['rifci']    = $sclir['rifci'];
			$_POST['direc']    = $sclir['dire11'];
			$_POST['upago']    = $sclir['upago'];

			ob_start();
				$arre = $this->tarigas();
			@ob_end_clean();

			$monto  = 0;
			$base   = 0;
			$id     = 0;
			foreach( $arre as $item ){
				$preca = $item['monto'];
				$tota  = $item['monto'];
				if ( empty($item['codigo']) )
					$item['codigo'] = 'REINS';

				$sinvr = $this->datasis->damereg("SELECT * FROM sinv WHERE codigo=".$this->db->escape($item['codigo']));

				if ( $sinvr['iva'] > 0 ){
					$preca = $sinvr['base1'];
					$tota  = $sinvr['base1'];
				}

				$ind = 'codigoa_'.$id;  $_POST[$ind] = $item['codigo'];
				
				if ( $item['codigo'] == 'REINS' ){
					$ind = 'desca_'.$id;    $_POST[$ind] = trim($sinvr['descrip']);
					$ind = 'detalle_'.$id;  $_POST[$ind] = trim($sinvr['descrip']);
				} else {
					$ind = 'desca_'.$id;    $_POST[$ind] = trim($sinvr['descrip']).' '.$item['deta'];
					$ind = 'detalle_'.$id;  $_POST[$ind] = trim($sinvr['descrip']).' '.$item['deta'];
				}

				$ind = 'cana_'.$id;     $_POST[$ind] = 1;
			
				if ( $item['codigo'] == 'DESC01' || $item['codigo'] == 'DESC02' ){
					$ind = 'preca_'.$id;    $_POST[$ind] = $preca;
					$ind = 'tota_'.$id;     $_POST[$ind] = $tota;
				} else {
					$ind = 'preca_'.$id;    $_POST[$ind] = $preca;
					$ind = 'tota_'.$id;     $_POST[$ind] = $tota;
				}
				
				$ind = 'precio1_'.$id;  $_POST[$ind] = 0;
				$ind = 'precio2_'.$id;  $_POST[$ind] = 0;
				$ind = 'precio3_'.$id;  $_POST[$ind] = 0;
				$ind = 'precio4_'.$id;  $_POST[$ind] = 0;
				$ind = 'itiva_'.$id;    $_POST[$ind] = round($sinvr['iva'],2);
				$ind = 'sinvpeso_'.$id; $_POST[$ind] = 0;
				$ind = 'sinvtipo_'.$id; $_POST[$ind] = 'Servicio';

				$monto += $tota+round($tota*$sinvr['iva']/100,2);
				$id++;
			}

			// Agrega la Suspencion del servicio
			if ( $suspende ){
				$sinvr = $this->datasis->damereg("SELECT * FROM sinv WHERE codigo='SUSPE'");
				if ( $sinvr['iva'] > 0 ){
					$preca = $sinvr['base1'];
					$tota  = $sinvr['base1'];
				} else {
					$preca = $sinvr['precio1'];
					$tota  = $sinvr['precio1'];
				}
				$ind = 'codigoa_'.$id;  $_POST[$ind] = $sinvr['codigo'];
				$ind = 'desca_'.$id;    $_POST[$ind] = trim($sinvr['descrip']);
				$ind = 'cana_'.$id;     $_POST[$ind] = 1;
				$ind = 'preca_'.$id;    $_POST[$ind] = $preca;
				$ind = 'tota_'.$id;     $_POST[$ind] = $tota;
				$ind = 'precio1_'.$id;  $_POST[$ind] = 0;
				$ind = 'precio2_'.$id;  $_POST[$ind] = 0;
				$ind = 'precio3_'.$id;  $_POST[$ind] = 0;
				$ind = 'precio4_'.$id;  $_POST[$ind] = 0;
				$ind = 'itiva_'.$id;    $_POST[$ind] = round($sinvr['iva'],2);
				$ind = 'sinvpeso_'.$id; $_POST[$ind] = 0;
				$ind = 'sinvtipo_'.$id; $_POST[$ind] = 'Servicio';
				$ind = 'detalle_'.$id;  $_POST[$ind] = trim($sinvr['descrip']);
				$monto += $tota;
				$monto += $tota+round($tota*$sinvr['iva']/100,2);
				$id++;
			}

			$_POST['referen']    = 'E';
			$_POST['tipo_0']     = $formap;

			$_POST['num_ref_0']  = '';
			$_POST['banco_0']    = '';
			if ( $formap != 'EF' ){ 
				$_POST['num_ref_0']  = $num_ref;
				$_POST['banco_0']    = 'BOD';
			}
			$_POST['monto_0']    = $monto ;
			$_POST['sfpafecha_0'] = '';

			ob_start();
				parent::dataedit();
				$rt = ob_get_contents();
			@ob_end_clean();
		
			$getdata = json_decode($rt,true);

			if ( is_array($getdata) ){ 
				if($getdata['status']=='A'){
					$id = $getdata['pk']['id'];
					if ( $suspende ){
						$this->db->query('UPDATE scli SET status="C" WHERE cliente='.$dbcliente);
					}
					// Cambia los descuentos y Recalcula
					$transac = $this->datasis->dameval("SELECT transac FROM sfac WHERE id=${id}");
					$this->db->query('UPDATE sitems SET preca = -1*abs(preca), tota = -1*abs(tota) WHERE codigoa IN ("DESC01","DESC02") AND transac="'.$transac.'"');
					$mSQL = '
					SELECT  sum(tota) totals, sum(round(tota*(100+iva)/100,2)) totalg, 
							sum(round(tota*(100+iva)/100,2)) - sum(tota) iva, 
							sum(tota*(iva=0)) exento, sum(round(tota*(100+iva)/100,2))-sum(tota) tasa, 
							sum(tota*(iva>0)) montasa
					FROM sitems 
					WHERE transac="'.$transac.'" ';
					$reg  = $this->datasis->damereg($mSQL);

					$mSQL = '
					UPDATE sfac SET
					totals  = '.$reg['totals'].',
					totalg  = '.$reg['totalg'].',
					iva     = '.$reg['iva'].',
					exento  = '.$reg['exento'].',
					tasa    = '.$reg['tasa'].',
					montasa = '.$reg['montasa'].'
					WHERE transac="'.$transac.'"';
					$this->db->query($mSQL);

					$mSQL = 'UPDATE sfpa SET monto='.$reg['totalg'].'WHERE transac="'.$transac.'"';
					$this->db->query($mSQL);

				}
			} else {
				$rr=array(
					'status' =>'B',
					'mensaje'=>'Respuesta invalida '.$rt,
					'pk'     =>'',
					'manual' =>'N',
					'vuelto' =>0
				);
				$rt = json_encode($rr);
			}
			echo $rt;
		}
	}

	//******************************************************************
	// Tarifa de servicio
	//
	function tarifa(){
		$cliente   = $this->input->post('cliente');
		$cana      = $this->input->post('cana');
		$dbcliente = $this->db->escape($cliente);
		$upago     = $this->datasis->dameval('SELECT upago FROM scli WHERE cliente='.$dbcliente);
		$cobros = $this->_utributa($upago,$cana);

		$mSQL="SELECT 
			IF(a.tarimonto>0,ROUND(a.tarimonto,2), ROUND(b.minimo,2)) precio1
			FROM scli AS a
			JOIN tarifa AS b ON a.tarifa=b.id
			WHERE cliente=${dbcliente}";
		$tarifa = $this->datasis->dameval($mSQL);

		$monto = $cana = 0;
		foreach($cobros as $val){
			$monto+= $val[0]*$val[1];
			$cana += $val[1];
		}
		echo round($monto/$cana,2);
	}


	//******************************************************************
	// Tarifa de servicio de Gas
	//
	function tarigas( $cliente = '',  $cana = 0 ){
		if ( !$cliente )  $cliente   = $this->input->post('cliente');
		if ( !$cliente )  $cliente   = $this->input->post('cod_cli');
		if ( $cana == 0 ) $cana      = $this->input->post('cana');

		if ( $cana <= 0 ) {
			$rt = array('monto'=>0, 'cana'=>0, 'promedio'=>0, 'deta'=>'<h2>No tiene deuda pendiente</h2>');
			$arre[] = array('codigo'=>'','deta'=>'<h1>CLIENTE SOLVENTE</h1>','monto'=>0);
			echo json_encode($rt);
			return $arre;
		}
		
		$dbcliente = $this->db->escape($cliente);
		$reg       = $this->datasis->damereg('SELECT upago, tarifa, status, fecha_cor, fecha_rei, EXTRACT(YEAR_MONTH FROM fecha_cor) ucorte, codigo  FROM scli WHERE cliente='.$dbcliente);
		$upago     = $reg['upago' ];
		$tarifa    = $reg['tarifa'];
		$estatus   = $reg['status'];
		$fcorte    = $reg['fecha_cor'];
		$ucorte    = $reg['ucorte'];
		$freinsta  = $reg['fecha_rei'];
		$codigo    = $reg['codigo'];
		$arre      = array();
		$dias      = 0;
		
		if ( empty($tarifa)) $tarifa  = '3';

		if ( $estatus == 'E') {
			$rt = array('monto'=>0, 'cana'=>0, 'promedio'=>0, 'deta'=>'<h1>CLIENTE EXONERADO</h1>');
			$arre[] = array('codigo'=>'','deta'=>'<h1>CLIENTE EXONERADO</h1>','monto'=>0);

		} elseif ( $estatus == 'C') {
			$dt1      = DateTime::createFromFormat('Ymd',$upago.'01');
			if ( $ucorte ){
				$dt2 = DateTime::createFromFormat('Ymd',$ucorte.'01');
			} else {
				$dt2  = DateTime::createFromFormat('Ymd',$upago.'01');
				$dt2->add(new DateInterval('P2M'));
			}

			$interval = $dt1->diff($dt2);
			$cana     = $interval->format('%m')+$interval->format('%Y')*12;

			$dt3  = $dt1->diff($dt2);
			$cana = ($dt3->y*12)+$dt3->m;
		
			$anomes = substr($fcorte,0,7);
			$anomes = str_replace('-','',$anomes);
			$prueba = $upago+1;

			$monto = 0;
			$msalida = '<table width="100%"><tr><td>Mes</td><td>Monto</td></tr>';
			for ( $i = 1; $i <= $cana; $i++ ){
				$upago   = $upago+1;
				if ( substr($upago,-2) > 12) {
					$ano = substr($upago,0,4);
					$ano++;
					$upago = $ano.'01';
				}

				$mSQL    = 'SELECT tarf0'.$tarifa.' FROM ftar WHERE EXTRACT(YEAR_MONTH FROM fecha) <= '.$upago.' ORDER BY fecha DESC LIMIT 1';
				$valor   = $this->datasis->dameval($mSQL);
				if ( $cana == $i ){
					$dias    = substr($fcorte,-2);
					$parcial = $valor*$dias/30;
					$monto  += $parcial;
					$msalida .= '<tr><td>'.dbdate_to_human($fcorte).'</td><td style="text-align:right;color:red;"><b>'.nformat($parcial,2).'</b></td></tr>';
					$arre[]   = array('codigo'=>'TGAS','deta'=>dbdate_to_human($fcorte),'monto'=>$parcial);
				} else {
					$monto  += $valor;
					$msalida .= '<tr><td>'.substr($upago,-2).'-'.substr($upago,0,4).'</td><td align="right">'.$valor.'</td></tr>';
					$arre[]   = array('codigo'=>'TGAS','deta'=>substr($upago,-2).'-'.substr($upago,0,4),'monto'=>$valor);
				}
			}

			// Agrega la reinstalacion
			$mSQL = "SELECT COUNT(*) 
					FROM sitems a JOIN sfac b ON a.transac = b.transac
					JOIN scli c ON b.cod_cli = c.cliente
					WHERE a.codigoa='REINS' AND b.cod_cli=${dbcliente} AND c.status='C' AND c.fecha_cor<=a.fecha ";
			// Busca si ya pago
			$ver = $this->datasis->dameval($mSQL);
			if ( $ver == 0 ){
				$reins = $this->datasis->dameval('SELECT precio1 FROM sinv WHERE codigo="REINS" AND activo="S"');
				IF ($reins > 0 ){
					$monto  += $reins;
					$msalida .= '<tr><td>REINSTALACION</td><td align="right">'.$reins.'</td></tr>';
					$arre[]   = array('codigo'=>'REINS','deta'=>'REINSTALACION.','monto'=>$reins);
				}
			}
			// Si solo tiene 
			$msalida .= '</table>';
			$i = $i-1;
			$promedio = $monto;
			if ( $cana > 0 ) $promedio = round($monto/$cana,2);
			$rt = array('monto'=>$monto, 'cana'=>$cana, 'promedio'=>$promedio, 'deta'=>$msalida, 'fcorte'=>$prueba.' corte'.$anomes.' cana '.$cana);

		} else { 
			$dt1    = DateTime::createFromFormat('Ymd',$upago.'01');
			$frein  = DateTime::createFromFormat('Ymd',str_replace('-','',$freinsta));
			$dias = 0;
			$dt2 = new DateTime();

			if ( $dt1 < $frein ){
				$dt1 = $frein;
				$interval = $dt1->diff($dt2);
				$dt3 = $dt1->diff($dt2);
				$maxcana = ($dt3->y*12)+$dt3->m+2;
				$dias = substr($freinsta,-2);
				if ( $maxcana <= 0 ){ 
					$cana    = 1;
					$maxcana = 1;
				}
				if ( $dias < 30) $dias =  30-substr($freinsta,-2); else $dias = 0;
			} else {
				$interval = $dt1->diff($dt2);
				$dt3  = $dt1->diff($dt2);
				$maxcana = ($dt3->y*12)+$dt3->m;
			}
			//$maxcana  = $interval->format('%m')+$interval->format('%Y')*12;
			if ($cana > $maxcana ) $cana = $maxcana;

			$monto = 0;
			$msalida = '<table width="100%"><tr><td>Mes</td><td>Monto</td></tr>';
			for ( $i = 1; $i <= $cana; $i++ ){
				$upago   = $upago+1;
				if ( substr($upago,-2) > 12) {
					$ano = substr($upago,0,4);
					$ano++;
					$upago = $ano.'01';
				}
				$mSQL  = 'SELECT tarf0'.$tarifa.' FROM ftar WHERE EXTRACT(YEAR_MONTH FROM fecha) <= '.$upago.' ORDER BY fecha DESC LIMIT 1';
				$valor = $this->datasis->dameval($mSQL);
				if ( $dias > 0 && $i == 1){
					$valor = round($valor*$dias/30,3);
					$monto  += $valor;
				} else {
					$monto  += $valor;
				}
				$msalida .= '<tr><td>'.substr($upago,-2).'-'.substr($upago,0,4).'</td><td align="right">'.$valor.'</td></tr>';
				$arre[]   = array('codigo'=>'TGAS','deta'=>substr($upago,-2).'-'.substr($upago,0,4),'monto'=>$valor);

				// Revisa si tiene descuento
				$mSQL = "SELECT CONCAT('".substr($upago,-2)."','-',year(fecha)) fecha, codigo, descrip, monto FROM fdes WHERE MONTH(fecha)=".substr($upago,-2)." AND YEAR(fecha)=".substr($upago,0,4)." AND apto=".$this->db->escape($codigo);
				$descu = $this->db->query($mSQL);
				foreach ($descu->result() as $decu){
					$msalida .= '<tr style="background:red;color:white;"><td>'.$decu->fecha.'</td><td align="right">-'.nformat($decu->monto).'</td></tr>';
					$arre[]   = array('codigo'=>'DESC01','deta'=>substr($upago,-2).'-'.substr($upago,0,4),'monto'=>$decu->monto);
					$monto   -= $decu->monto;
				}
				// Revisa si tiene descuento por Edificio
				$mSQL = "SELECT CONCAT('".substr($upago,-2)."','-',year(fecha)) fecha, codigo, descrip, monto FROM fdes WHERE MONTH(fecha)=".substr($upago,-2)." AND YEAR(fecha)=".substr($upago,0,4)." AND apto=".$this->db->escape(substr($codigo,0,5));
				$descu = $this->db->query($mSQL);
				foreach ($descu->result() as $decu){
					$msalida .= '<tr style="background:orange;color:white;"><td>'.$decu->fecha.'</td><td align="right">-'.nformat($decu->monto).'</td></tr>';
					$arre[]   = array('codigo'=>'DESC02','deta'=>substr($upago,-2).'-'.substr($upago,0,4),'monto'=>$decu->monto);
					$monto   -= $decu->monto;
				}
			}
			$msalida .= '</table>';
			$i = $i-1;
			$promedio = 0;
			if ( $cana > 0) $promedio = round($monto/$cana,2);
			$rt = array('monto'=>$monto, 'cana'=>$cana, 'promedio'=>$promedio, 'deta'=>$msalida);
		}
		$rt['fecha_rei'] = $freinsta;
		$rt['fecha_cor'] = $fcorte;
		$rt['dias']      = $dias;
		$rt['cana']      = $cana;
		
		$rt['upago'] = $upago;
		echo json_encode($rt);
		return $arre;
	}

	//******************************************************************
	// Anula Factura de Gas
	function gasanula( $id = 0){
		if ( $id > 0 ){
			$cana = $this->datasis->dameval('SELECT count(*) FROM sitems WHERE codigoa="TGAS" AND id_sfac='.$id);
			$dbid  = $this->db->escape($id);
			if ( $cana > 0 ){
				$numero    = $this->datasis->dameval('SELECT numero FROM sfac WHERE id='.$dbid);
				$dbnumero  = $this->db->escape($numero);
				$cliente   = $this->datasis->dameval('SELECT cod_cli FROM sfac WHERE id='.$dbid);
				$dbcliente = $this->db->escape($cliente);
				$mSQL = 'UPDATE sfac SET tipo_doc="X" WHERE id='.$dbid;
				$this->db->query($mSQL);
				$mSQL = 'UPDATE sitems SET tipoa="X" WHERE id_sfac='.$dbid;
				$this->db->query($mSQL);
				$mSQL = 'UPDATE sfpa SET tipo_doc="XX" WHERE numero='.$dbnumero;
				$this->db->query($mSQL);
				$this->db->query('UPDATE scli SET upago=upago-'.$cana.' WHERE cliente='.$dbcliente);
				logusu('sfac',"Factura de gas ${numero} ${id} ELIMINADA");
				echo 'Factura Anulada ';
			} else 	echo 'Factura no anulada ';
		} else echo 'Error indeterminado';
	}


	//******************************************************************
	//
	function calsaldo(){
		$mSQL = 'SELECT id, cliente, upago, 10000 cana FROM scli WHERE codigo<>"" AND status IN ("A","C")';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			ob_start();
				$arre = $this->tarigas( $row->cliente, $row->cana );
			@ob_end_clean();
			$monto  = 0;
			foreach($arre as $item){
				if ( $item['codigo'] == 'DESC02' || $item['codigo'] == 'DESC02' )
					$monto -= $item['monto'];
				else	
					$monto += $item['monto'];
			}
			$this->db->query('UPDATE scli SET saldo='.$monto.' WHERE id='.$row->id );
		}
	}


	//******************************************************************
	//
	function _utributa($upago,$cana){
		$upago  = $upago.'01';

		$date   = DateTime::createFromFormat('Ymd', $upago);
		$date->add(new DateInterval("P1M"));
		$fdesde = $date->format('Ymd');

		$date   = DateTime::createFromFormat('Ymd', $upago);
		$date->add(new DateInterval("P${cana}M"));
		$hasta  = $date->format('Ym');
		$fhasta = $date->format('Ymd');

		$dbfdesde = $this->db->escape($fdesde);
		$dbfhasta = $this->db->escape($fhasta);

		$arr_tari=array();
		$tarifave=$this->datasis->dameval("SELECT valor FROM utributa WHERE fecha <= $dbfdesde ORDER BY fecha DESC LIMIT 1");

		$arr_tari[substr($upago,0,6)]=$tarifave;

		$mSQL = "SELECT valor,DATE_FORMAT(DATE_ADD(fecha,INTERVAL 1 MONTH),'%Y%m') AS fecha FROM utributa WHERE fecha BETWEEN $dbfdesde AND $dbfhasta";
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$indfecha = str_replace('-','',$row->fecha);
			$arr_tari[$indfecha] = $row->valor;
		}

		$cobros   = array();
		$valor    = $tarifave;
		$cana     =  $i = 0;
		$date     = DateTime::createFromFormat('Ymd', $upago);
		$indfecha = date('Ym', mktime(0, 0, 0, $date->format('n')+1, 1,$date->format('Y')));
		while($indfecha <= $hasta){
			if(isset($arr_tari[$indfecha]) && $cana > 0){
				$cobros[]= array($valor,$cana);
				$cana    = 0;
				$valor   = $arr_tari[$indfecha];
			}
			$i++;
			$cana++;
			$indfecha = date('Ym', mktime(0, 0, 0, $date->format('n')+1+$i, 1,$date->format('Y')));
		}
		if($cana > 0){
			$cobros[]= array($valor,$cana);
		}
		return $cobros;
	}

	//******************************************************************
	//
	//
	function _pre_insert($do,$action='I'){
		$rt = parent::_pre_insert($do,$action);
		if( $rt === false){
			return $rt;
		}
		$dbcliente = $this->db->escape($do->get('cod_cli'));
		$msql    = 'SELECT tarifa,upago FROM scli WHERE cliente='.$dbcliente;
		$row     = $this->datasis->damerow($msql);

		$upago   = trim($row['upago']).'01';
		$tarifa  = trim($row['tarifa']);
		if(empty($upago)) $upago=date('Ym');

		$cana  = 0;
		$ccana = $do->count_rel('sitems');
		for($i = 0;$i < $ccana;$i++){
			if ( $do->get_rel('sitems','codigoa',$i) == 'TGAS' )
				$cana    += $do->get_rel('sitems','cana'    ,$i);

		}

		$objdated = date_create(dbdate_to_human($upago,'Y-m-d'));
		$objdated->add(new DateInterval('P1M'));
		$desde   = date_format($objdated, 'm/Y');

		$objdate = date_create(dbdate_to_human($upago,'Y-m-d'));
		$objdate->add(new DateInterval('P'.$cana.'M'));
		$hasta   = date_format($objdate, 'm/Y');

		$this->_fhasta = date_format($objdate, 'Ym');
	}

	function _post_insert($do,$action='I'){
		$rt = parent::_post_insert($do,$action);

		if($rt === false){
			return $rt;
		}

		if(isset($this->_fhasta)){
			$dbcliente = $this->db->escape($do->get('cod_cli'));
			$dbupago   = $this->db->escape($this->_fhasta);
			$mSQL = "UPDATE scli SET upago=$dbupago WHERE cliente=$dbcliente";
			$this->db->simple_query($mSQL);
		}

		return true;
	}

	function _post_delete($do){
		$rt = parent::_post_delete($do);
		$upago  = $do->get('upago');
		$cliente= $do->get('cliente');

		$dbcliente = $this->db->escape($do->get('cod_cli'));
		$dbupago   = $this->db->escape($upago);
		$mSQL = "UPDATE scli SET upago=$dbupago WHERE cliente=$dbcliente";
		$this->db->simple_query($mSQL);

		return true;
	}


	function lotegas( $status=null, $grupo, $upago, $tarifa){
		$this->load->helper('download');
		$this->genesal=false;
		$this->back_url=$this->url.'filteredgrid';

		$dbgrupo = $this->db->escape($grupo);
		$dbupago = $this->db->escape($upago);
		$dbtarifa= $this->db->escape($tarifa);
		$data   = '';

		if($status=='insert'){
			$codigo = $this->datasis->traevalor('SINVTARIFA');
			$iva    = $this->datasis->dameval("SELECT iva FROM sinv WHERE codigo=".$this->db->escape($codigo));
			$descrip= $this->datasis->dameval("SELECT descrip FROM sinv WHERE codigo=".$this->db->escape($codigo));
			$ut     = $this->datasis->dameval("SELECT valor FROM utributa ORDER BY fecha DESC LIMIT 1");
			$cana   = 1;

			$mSQL="SELECT TRIM(a.nombre) AS nombre, TRIM(a.rifci) AS rifci, a.cliente, a.tipo , a.dire11 AS direc, round(b.minimo*$ut,2) precio1, a.upago, a.telefono, b.id codigo
				FROM scli AS a
				JOIN tarifa AS b ON a.tarifa=b.id
				WHERE a.grupo=$dbgrupo AND a.upago=$dbupago AND a.tarifa=$dbtarifa
				ORDER BY rifci";

			$query = $this->db->query($mSQL);
			foreach ($query->result() as $row){
				$dbcliente= $this->db->escape($row->cliente);
				$sql      = "SELECT SUM(monto*(tipo_doc IN ('FC','GI','ND'))) AS debe, SUM(monto*(tipo_doc IN ('NC','AB','AN'))) AS haber FROM smov WHERE cod_cli=$dbcliente";
				$qquery    = $this->db->query($sql);
				if ($qquery->num_rows() > 0){
					$rrow = $qquery->row();
					$saldo=$rrow->debe-$rrow->haber;
				}else{
					$saldo=0;
				}
				$saldo += $row->precio1*(1+($iva/100));
				$sql="UPDATE scli SET credito='S',tolera=10,maxtole=10,limite=$saldo,formap=30 WHERE cliente=$dbcliente";
				$this->db->simple_query($sql);

				$desde = dbdate_to_human($row->upago.'01','m/Y');

				$_POST['pfac']        = '';
				$_POST['fecha']       = date('d/m/Y');
				$_POST['cajero']      = $this->secu->getcajero();
				$_POST['vd']          = $this->secu->getvendedor();
				$_POST['almacen']     = $this->secu->getalmacen();
				$_POST['tipo_doc']    = 'F';
				$_POST['factura']     = '';
				$_POST['cod_cli']     = $row->cliente;
				$_POST['sclitipo']    = '1';
				$_POST['nombre']      = $row->nombre;
				$_POST['rifci']       = $row->rifci;
				$_POST['direc']       = $row->direc;
				$_POST['upago']       = $row->upago;
				$_POST['codigoa_0']   = $codigo;

				$_POST['desca_0']     = $descrip;

				$_POST['detalle_0']   = "Desde $desde";
				$_POST['cana_0']      = $cana;
				$_POST['preca_0']     = $row->precio1;

				$_POST['tota_0']      = $row->precio1;
				$_POST['precio1_0']   = 0;
				$_POST['precio2_0']   = 0;
				$_POST['precio3_0']   = 0;
				$_POST['precio4_0']   = 0;
				$_POST['itiva_0']     = round($iva,2);
				$_POST['sinvpeso_0']  = 0;
				$_POST['sinvtipo_0']  = 'Servicio';

				$_POST['tipo_0']       = '';
				$_POST['sfpafecha_0']  = '';
				$_POST['num_ref_0']    = '';
				$_POST['banco_0']      = '';
				$_POST['monto_0']      = $row->precio1*(1+($iva/100)) ;

				ob_start();
					parent::dataedit();
					$rt = ob_get_contents();
				@ob_end_clean();

				$getdata=json_decode($rt,true);

				if($getdata['status']=='A'){
					$id=$getdata['pk']['id'];
					$url=$this->_direccion='http://localhost/'.site_url('formatos/descargartxt/FACTSER/'.$id);
					$data .= file_get_contents($url);
					$data .= "<FIN>\r\n";
				}
			}
			force_download('inprin.prn', preg_replace("/[\r]*\n/","\r\n",$data));
		}
	}

	//******************************************************************
	// 
	function factucred(){
		$this->rapyd->load('dataedit','dataform','datagrid');

		$form = new DataForm('ventas/mensualidad/factucred/modifica');

		$form->grupo = new dropdownField('Grupo', 'grupo');
		$form->grupo->option('','Seleccione un grupo');
		$form->grupo->options('SELECT grupo, CONCAT(grupo," ",gr_desc) gr_desc FROM grcl ORDER BY gr_desc');
		$form->grupo->rule = 'required';
		$form->grupo->size = 6;
		$form->grupo->maxlength = 4;
		$form->grupo->style = 'width:300px';
		//$form->grupo->insertValue = $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"');

		$form->submit("btnsubmit","Consultar");
		$form->build_form();

		$tt='';
		if ($form->on_success()){
			$grupo  = trim($form->grupo->newValue);
			$dbgrupo= $this->db->escape($grupo);
			$ut     = $this->datasis->dameval('SELECT valor FROM utributa ORDER BY fecha DESC LIMIT 1');

			$link=anchor($this->url.'lote/insert/$grupo/<#upago#>/<#tarifa#>','Facturar Mes');
			$sel=array('COUNT(*) AS cana','CONCAT(a.upago,\'01\') AS pago','a.upago','TRIM(a.tarifa) AS tarifa','b.actividad',"SUM(b.minimo*$ut) AS monto");
			$grid = new DataGrid('Lista de efectos');
			$grid->db->select($sel);
			$grid->db->from('scli   AS a');
			$grid->db->join('tarifa AS b','a.tarifa=b.id');
			$grid->db->where('a.grupo',$grupo);
			$grid->db->where('a.upago IS NOT NULL');
			$grid->db->where('a.upago <>','');
			$grid->db->groupby('a.upago,a.tarifa');

			//$grid->column('Facturar'   );
			$grid->column_orderby('Cantidad'   , '<#cana#> '.$link ,'cana','align="right"');
			$grid->column_orderby('&Uacute;ltimo pago', '<dbdate_to_human><#pago#></dbdate_to_human>','upago','align="center"');
			$grid->column_orderby('Tarifa'     , '(<#tarifa#>) <#actividad#>','tarifa');
			$grid->column_orderby('Monto'      , '<nformat><#monto#></nformat>' ,'monto' ,'align="right"');
			$grid->build();

			$tt = $grid->output;
		}

		$data['content'] =$form->output.$tt;
		$data['head']    = script('jquery.js');
		$data['head']   .= script('jquery-ui.js');
		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= script('plugins/jquery.meiomask.js');
		$data['head']   .= style('vino/jquery-ui.css');
		$data['head']   .= $this->rapyd->get_head();
		$data['title']   = '<h1>Facturaci&oacute;n de servicio a cr&eacute;dito</h1>';
		$this->load->view('view_ventanas', $data);
	}
}
