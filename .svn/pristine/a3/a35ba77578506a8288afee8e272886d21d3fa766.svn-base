<?php
/*
 * ProteoERP
 *
 * @autor Andres Hocevar
 * @license  GNU GPL v3
 *
 *  Preparacion de facturas para la entrega
 * 
 * 
*/

class Prepasnin extends Controller {
	var $url     = 'ventas/prepasnin/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->rapyd->load('dataform');  
		//redirect($this->url.'preparasnin');
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'181','titulo'=>'Preparacion Solicitudes','mensaje'=>'Preparacion Solicitudes','panel'=>'PREPARACION','ejecutar'=>'ventas/prepasnin','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>800,'alto'=>400));
		redirect($this->url.'preparasnin');
	}


	//******************************************************************
	// Para revisar la mercancia antes de despachar
	//
	function Preparasnin(){  
		//Revisa si ingreso
		if(!$this->session->userdata('logged_in')){ 
			echo '<h1>Debe entrar al sistema con su usuario</h1>';
			return;
		}

		//Prepara la Factura
		$mError = '';
		$bultos     = 1;
		$preparador = 0;
		$errores    = 0;
		$cana       = 0;
		//$pidecana   = $this->datasis->traevalor('PREPACANA','PIDE CANTIDAD EN PREPARACION');
		
		
		$edit = new DataForm($this->url."preparasnin/process");  

		$edit->numero = new inputField("Nro. de Pedido", "Numero");  
		$edit->numero->rule = "trim|required|max_length[8]";
		$edit->numero->size = 9;

		$edit->codigo = new inputField("Producto", "Codigo");  
		$edit->codigo->rule = "trim|max_length[15]";
		$edit->codigo->size = 12;
		
		$edit->preparador = new dropdownField ('Preparador', 'preparador');
		$edit->preparador->option('','Ninguno');
		$edit->preparador->options('SELECT us_codigo, us_nombre FROM usuario WHERE MID(us_codigo,1,1)="0" ORDER BY us_nombre');
		$edit->preparador->style = 'width:200px;';

		//$edit->preparador->insertValue = $preparador;

		$edit->build();  

		$data['title'] = 'Preparacion de Solicitudes';
		$data['rapyd_head'] = $this->rapyd->get_head(); 

		if  ($edit->on_show() || $edit->on_error()) {  
			$data['form']  =&  $edit;
		}

		if ($edit->on_success()){
			// Busca el pedido
			$salida = '';
			$numero = intval($edit->numero->value);
			$numero = str_pad($numero, 8, '0', STR_PAD_LEFT);

			$cana   = intval($edit->cana->value);
			// Completa el numero

			$codigo='';
			if (!empty($edit->codigo->value))
				$codigo = $edit->codigo->value;

			$dbcodigo = $this->db->escape($codigo);
			$mSQL = 'SELECT * FROM snin WHERE numero="'.$numero.'" ';
			$snin = $this->datasis->damereg($mSQL);
			if ( empty($snin)){
				$mError .= 'Solicitud no encontrada ';
				$codigo='';
			} else {
				$salida = '
				<table style="width:100%;border-collapse:collapse;padding:0px;background:#EDEDFD;font-size:8pt;">
					<tr>
						<td>Numero</td><td><b>'.$snin['numero'].'</b></td>
						<td>Fecha</td><td>'.dbdate_to_human($snin['numero']).'</td>
					</tr>
					<tr>
						<td>Nombre</td><td colspan="4"><b>'.$snin['nombre'].'</b></td>
					</tr>
					<tr>
						<td>Direccion</td><td colspan="4">'.$snin['dir_cli'].'</td>
					</tr>
				</table>
				';
				$data['factura']    = $salida;
//				$data['bultos']     = $snin['bultos'];
//				$data['preparador'] = $snin['piquero'];
//				$data['errores']    = $snin['errores'];
				
				// Busca producto
				if ($codigo != ''){
					$cantidad = 1;
					if ( $cana > 1 ) $cantidad = $cana;
					$mSQL = 'SELECT * FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo;
					$sinv = $this->datasis->damereg($mSQL);
					if ( empty($sinv)){
						// Busca en adicionales
						$mSQL  = '
							SELECT a.codigo, a.cantidad 
							FROM barraspos a
							JOIN itsnin    b ON a.codigo = b.codigo AND b.numero="'.$snin['numero'].'"
							WHERE suplemen='.$dbcodigo;

						$barra = $this->datasis->damereg($mSQL);
						if ( empty($barra)){
							$mError .= 'Codigo '.$codigo.' no encontrado ';
							$codigo  = '';
						}else{
							$codigo   = $barra['codigo'];
							$cantidad = intval($barra['cantidad']);
							if( $cantidad <= 0) $cantidad = 1;
							$dbcodigo = $this->db->escape($codigo);
							$mSQL = 'SELECT * FROM sinv WHERE codigo='.$dbcodigo;
							$sinv = $this->datasis->damereg($mSQL);
						}
					} 
					
					if ($codigo != ''){
						// Busca si esta en el pedido
						$codigob = $codigo;
						$codigo = $this->datasis->dameval('SELECT codigo FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo);
						$dbcodigo = $this->db->escape($codigo);
						$mSQL = 'SELECT count(*) FROM itsnin WHERE numero="'.$snin['numero'].'" AND codigo='.$dbcodigo;
						$hay = $this->datasis->dameval($mSQL);
						if ( $hay == 0 ){
							$mError .= 'Producto no fue vendido en esta factura';
						}else{
							$mSQL = 'SELECT count(*) FROM itprepasnin WHERE numa="'.$snin['numero'].'" AND codigo='.$this->db->escape($sinv['codigo']);
							$hay  = $this->datasis->dameval($mSQL);
							if ($hay == 0){
								$this->geneitprepa($snin['numero']);
							}
							$mSQL = 'SELECT * FROM itprepasnin WHERE numa="'.$snin['numero'].'" AND codigo='.$this->db->escape($sinv['codigo']);
							$item = $this->datasis->damereg($mSQL);
							if ( empty($item)){
								$mError .= 'Producto devuelto '.$codigo;
							} else {
								// Busca si ya se completo
								$mSQL  = 'SELECT b.cana-a.cana dife FROM itprepasnin a JOIN itsnin b ON a.numa=b.numero AND a.codigoa=b.codigo WHERE a.id='.$item['id'];
								$saldo = $this->datasis->dameval($mSQL);
								if ($saldo > 0 ){
									if ($saldo >= $cantidad ){
										$mSQL = 'UPDATE itprepasnin SET cana=cana+'.$cantidad.' WHERE id='.$item['id'];
										$this->db->query($mSQL);
									} else {
										$mError .= 'El saldo es menor a un empaque, ingrese por el codigo individual '.$codigo;
									}
								} else {
									$mError .= 'Producto ya completo '.$codigo;
								}
							}
						}
					}
				}
				$tablap = $this->tablaprod($snin['numero']);
				if (!empty($tablap)){
					$data['avance'] = $tablap['avance'];
					$data['tabla']  = $tablap['tabla'];  
					$data['tabla1'] = $tablap['tabla1'];
				}
			}
			$data['form']  =&  $edit;
		}

		$data['error']   = $mError;
		$data['head']    = script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		//$data['head']   .= style('rapyd.css');
		//$data['head']   .= script('plugins/jquery.numeric.pack.js');
		//$data['head']   .= script('plugins/jquery.floatnumber.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= style('impromptu/default.css');
		$data['head']   .= script('jquery-impromptu.js');

		$this->load->view('view_prepasnin', $data);  
	}

	//******************************************************************
	// Busca codigo
	function buscod(){
		$numero   = intval($this->input->post('numero'));
		$numero   = str_pad($numero, 8, '0', STR_PAD_LEFT);
		$dbnumero = $this->db->escape($numero);

		$mSQL = 'SELECT * FROM snin WHERE tipo = "E" AND numero="'.$numero.'" ';
		$snin = $this->datasis->damereg($mSQL);
		
		$codigo   = $this->input->post('codigo');
		$dbcodigo = $this->db->escape($codigo);
		$mError = '';

		$cana   = intval($this->input->post('cana'));
		$cantidad = 1;
		if ( $cana > 1 ) $cantidad = $cana;

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Error',
			'avance'  => '',
			'tabla1'  => null,
			'tabla2'  => null
		);

		// Busca producto
		if ($codigo != ''){
			//$cantidad = 1;
			$mSQL = 'SELECT * FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo;
			$sinv = $this->datasis->damereg($mSQL);
			if ( empty($sinv)){
				// Busca en adicionales
				$mSQL  = '
					SELECT a.codigo, a.cantidad 
					FROM barraspos a
					JOIN itsnin    b ON a.codigo = b.codigo AND b.numero="'.$snin['numero'].'"
					WHERE suplemen='.$dbcodigo;

				$barra = $this->datasis->damereg($mSQL);
				if ( empty($barra)){
					$mError .= 'Codigo '.$codigo.' no encontrado ';
					$codigo  = '';
				}else{
					$codigo   = $barra['codigo'];
					$cantidad = intval($barra['cantidad']);
					if( $cantidad <= 0) $cantidad = 1;
					$dbcodigo = $this->db->escape($codigo);
					$mSQL = 'SELECT * FROM sinv WHERE codigo='.$dbcodigo;
					$sinv = $this->datasis->damereg($mSQL);
				}
			} 
			if ($codigo != ''){
				// Busca si esta en el pedido
				$codigob = $codigo;
				$codigo = $this->datasis->dameval('SELECT codigo FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo);
				$dbcodigo = $this->db->escape($codigo);
				$mSQL = 'SELECT count(*) FROM itsnin WHERE numero='.$dbnumero.' AND codigo='.$dbcodigo;
				$hay = $this->datasis->dameval($mSQL);
				
				if ( $hay == 0 ){
					$mError .= 'Producto no fue vendido en esta factura';
					$rt['mensaje'] = $mError;
					$rt['status']  = 'B';
				}else{
					$mSQL = 'SELECT count(*) FROM itprepasnin WHERE numa='.$dbnumero.' AND codigoa='.$dbcodigo;
					$hay  = $this->datasis->dameval($mSQL);
					if ($hay == 0){
						$this->geneitprepa($numero);
					}
					$mSQL = 'SELECT * FROM itprepasnin WHERE numa='.$dbnumero.' AND codigoa='.$dbcodigo;
					$item = $this->datasis->damereg($mSQL);
					if ( empty($item)){
						$mError .= 'Producto devuelto '.$codigo;
						$rt['mensaje'] = $mError;
						$rt['status']   = 'B';
					} else {
						// Busca si ya se completo
						$mSQL  = 'SELECT b.cana-a.cana dife FROM itprepasnin a JOIN itsnin b ON a.numa=b.numero AND a.codigoa=b.codigo WHERE a.id='.$item['id'];
						$saldo = $this->datasis->dameval($mSQL);
						if ($saldo > 0 ){
							if ($saldo >= $cantidad ){
								$mSQL = 'UPDATE itprepasnin SET cana=cana+'.$cantidad.' WHERE id='.$item['id'];
								$this->db->query($mSQL);
							} else {
								$mError .= 'El saldo es menor a un empaque, ingrese por el codigo individual '.$codigo;
								$rt['mensaje'] = $mError;
								$rt['status']   = 'B';
							}
						} else {
							$mError .= 'Producto ya completo '.$codigo;
							$rt['mensaje'] = $mError;
							$rt['status']   = 'B';
						}
					}
				}
				if ($rt['status'] == 'A' ){
					$tablap = $this->tablaprod($numero);
					if (!empty($tablap)){
						$rt['avance'] = $tablap['avance'];
						$rt['tabla1'] = $tablap['tabla'];  
						$rt['tabla2'] = $tablap['tabla1'];
					}
				}
			} else {
				$rt=array(
					'status'  => 'B',
					'mensaje' => $mError, //'Codigo vacio',
					'avance'  => '',
					'tabla1'  => null,
					'tabla2'  => null
				);
			}
		}
		echo json_encode($rt);
	}


	//******************************************************************
	// Busca codigo
	function busnum(){
		$numero   = intval($this->input->post('numero'));
		$numero   = str_pad($numero, 8, '0', STR_PAD_LEFT);
		$dbnumero = $this->db->escape($numero);
		$rt       = array();
		if (empty($this->input->post('numero')) ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Numero vacio',
				'avance'  => '',
				'factura' =>'',
				'tabla1'  => null,
				'tabla2'  => null,
				'preparador' => '',
				
			);
			echo json_encode($rt);
			return true;
		}

		$mError   = '';
		$cantidad = 1;
		$factura  = '';

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Error',
			'avance'  => '',
			'factura' => '',
			'tabla1'  => null,
			'tabla2'  => null,
			'preparador' => '',
			
		);

		$mSQL = 'SELECT * FROM snin a JOIN scli b ON a.cod_cli = b.cliente WHERE a.tipo = "E"  AND a.numero='.$dbnumero.' ';
		$snin = $this->datasis->damereg($mSQL);
		$dbcod_cli = $this->db->escape($snin['numero']);
		$saldo = floatval($this->datasis->dameval("SELECT SUM(monto*IF(tipo_doc IN ('FC','ND','GI'),1,-1)) saldo FROM smov WHERE cod_cli=${dbcod_cli}"));
		
		if ( empty($snin)){
			$rt['status']  = 'B';
			$rt['mensaje'] = 'Solicitud no encontrado';
		} else {
			
			$factura = '
			<table style="width:100%;border-collapse:collapse;padding:0px;background:#EDEDFD;font-size:8pt;">
				<tr>
					<td>Numero</td><td><b>'.$snin['numero'].'</b></td>
					<td>Fecha</td><td>'.dbdate_to_human($snin['numero']).'</td>
					
				</tr>
				<tr>
					<td>Nombre</td><td colspan="4"><b>'.$this->datasis->us_ascii2html($snin['nombre']).'</b></td>
				</tr>
				<tr>
					<td>Limite de credito</td><td colspan="4">'.$this->datasis->us_ascii2html($snin['limite']).'</td>
				</tr>
			</table>
			';
			$rt['factura']    = $factura;
		
			$tablap = $this->tablaprod($numero);
			if (!empty($tablap)){
				$rt['avance'] = $tablap['avance'];
				$rt['tabla1'] = $tablap['tabla'];  
				$rt['tabla2'] = $tablap['tabla1'];
			}
		}
		//print_r($rt);
		
		echo json_encode($rt);
	}


	//******************************************************************
	// Busca codigo
	function buscaj(){
		$codigo   = str_replace('?','', $this->input->post('codigo'));
		$dbcodigo = $this->db->escape($codigo);
		$salida = '';
		// Busca producto
		if ($codigo != ''){
			$mSQL = 'SELECT * FROM barraspos WHERE codigo='.$dbcodigo;
			$barras = $this->db->query($mSQL);
			if($barras->num_rows() > 0){
				$salida  = '<table style="font-size:8pt;" border="1">';
				$salida .= '<tr style="background:#EFEFEF;"><th>Codigo</th><th>Cant</th></tr>';
				foreach ($barras->result() as $row){
					$salida .= '<tr><td>'.$row->suplemen.'</td><td style="text-align:right;">'.nformat($row->cantidad,0).'</td></tr>';
				}
				$salida   .= '</table>';
			}
			echo $salida;
		} else {
			echo 'No tiene por caja';
		}
	}


	//******************************************************************
	// Guarda valores
	/*function cambia(){
		$numero     = intval($this->input->post('numero'));
		$numero     = str_pad($numero, 8, '0', STR_PAD_LEFT);
		$dbnumero   = $this->db->escape($numero);
		$bultos	    = intval($this->input->post('bultos'));
		$preparador	= intval($this->input->post('preparador'));
		$errores	= intval($this->input->post('errores'));
		
		$data = array();
		$data['bultos']     = $bultos;
		$data['preparador']	= $preparador;
		$data['errores']	= $errores;
		
		$this->db->where('numero',$numero);
		$this->db->update('pfac',$data);
		
	}*/
	
	//******************************************************************
	// Envia a facturar
	//
	function facturar(){
		$numero = trim($this->uri->segment($this->uri->total_segments()));
		if ( strlen($numero) < 8 ) $numero = str_pad($numero, 8, '0', STR_PAD_LEFT);

		$dbnumero = $this->db->escape($numero);
		// Mira si exite el Pedido
		$mSQL = 'SELECT COUNT(*) FROM snin WHERE prepara != "N" AND numero='.$dbnumero;
		if ( $this->datasis->dameval($mSQL) == 0 ){
			echo 'No existe ese pedido o no ha sido preparado ';
			return;
		}

		$mSQL = 'SELECT * FROM snin WHERE prepara != "N" AND numero='.$dbnumero;
		$pfac = $this->datasis->damereg($mSQL);

		// Devuelve las diferencias
		$mSQL = '
			UPDATE  
			itprepasnin a 
			JOIN itsnin  b ON a.numa=b.numero AND a.codigoa = b.codigo
			JOIN itsinv  c ON a.codigoa = c.codigo AND c.alma = "0001"
			SET c.existen = c.existen + (b.cana- a.cana) 
			WHERE b.cana>a.cana AND a.numa='.$dbnumero ;
		$this->db->query($mSQL);

		$mSQL = '
			UPDATE  
			itprepasnin a 
			JOIN itsnin  b ON a.numa=b.numero AND a.codigoa = b.codigo
			JOIN sinv    c ON a.codigoa = c.codigo 
			SET c.existen = c.existen + (b.cana - a.cana) 
			WHERE b.cana>a.cana AND a.numa='.$dbnumero ;
		$this->db->query($mSQL);

		// Ajusta los montos
		$mSQL = '
			UPDATE 
			itprepasnin a 
			JOIN itsnin  b ON a.numa=b.numero AND a.codigoa = b.codigo
			SET b.cana = a.cana, b.tota = a.cana*b.preca
			WHERE a.numa='.$dbnumero ;
		$this->db->query($mSQL);
		// Elimina lo que estan en 0
		$this->db->query('DELETE FROM itsnin WHERE cana=0 AND numero='.$dbnumero);
		//Cambia el estatus del Pedido a prepardo
		$this->db->query('UPDATE snin SET tipo = "C", prepara = "S" WHERE numero='.$dbnumero);
		$this->db->query('UPDATE itprepasnin SET canfac=cana  WHERE numa='.$dbnumero);
		$this->db->query('DELETE FROM itprepasnin WHERE cana=0 AND canfac=0 AND numa='.$dbnumero);

		// Actualiza PFAC
		$totalg = $canasum = $renglones = 0;
		$mSQL = "SELECT COUNT(*) AS renglones, SUM(cana) AS canasum, SUM(importe) totals, SUM(importe+ROUND(importe*iva/100,2))-SUM(importe) iva, SUM(importe+ROUND(importe*iva/100,2)) totalg FROM itsnin WHERE numero=${dbnumero}";
		$mREG = $this->datasis->damerow($mSQL);
		if(!empty($mREG)){
			$totals    = floatval($mREG['totals']);
			$iva       = floatval($mREG['iva']);
			$totalg    = floatval($mREG['totalg']);
			$canasum   = floatval($mREG['canasum']);
			$renglones = intval($mREG['renglones']);

			$mSQL = "UPDATE snin SET stotal=${totals}, impuesto=${iva}, gtotal=${totalg}, observa ='ENTREGADO' WHERE numero=${dbnumero}";
			$ban  = $this->db->simple_query($mSQL);
		}
		echo 'Solicitud Cerrada';
		return;
	}



	//******************************************************************
	// Para revisar la mercancia antes de despachar
	//
	function PreparaSfac(){  
		//Prepara la Factura
		$mError = '';
		$edit = new DataForm($this->url."prepara/process");  

		$edit->numero = new inputField("Nro. de Factura", "Numero");  
		$edit->numero->rule = "trim|required|max_length[8]";
		$edit->numero->size = 9;

		$edit->codigo = new inputField("Codigo del Producto", "Codigo");  
		$edit->codigo->rule = "trim|max_length[15]";
		$edit->codigo->size = 15;

		$edit->bultos = new inputField("Cant. Bultos", "Bultos");  
		$edit->bultos->rule  = "trim|max_length[4]";
		$edit->bultos->size  = 5;

		$edit->submit    = new submitField('Buscar','btn_submit');
		$edit->bcomenzar = new buttonField('Comenzar', 'bcomenzar', 'acomenzar()');
		$edit->build();  

		$data['title'] = 'Preparacion de Facturas';
		$data['rapyd_head'] = $this->rapyd->get_head(); 
		
		if  ($edit->on_show() || $edit->on_error()) {  
			$data['form']  =&  $edit;
		}

		if ($edit->on_success()){
			// Busca la factura
			$salida = '';
			$numero = intval($edit->numero->value);
			$bultos = intval($edit->bultos->value);
			$codigo='';
			if (!empty($edit->codigo->value))
				$codigo = $edit->codigo->value;

			$dbcodigo = $this->db->escape($codigo);
			$mSQL = 'SELECT * FROM sfac WHERE tipo_doc="F" AND numero LIKE "%'.$numero.'"';
			$sfac = $this->datasis->damereg($mSQL);
			if ( empty($sfac)){
				$mError .= 'Factura no encontrada ';
			} else {
				$salida = '
				<table style="width:100%;border-collapse:collapse;padding:0px;background:#EDEDFD;font-size:8pt;">
					<tr>
						<td>Numero</td><td><b>'.$sfac['numero'].'</b></td>
						<td>Fecha</td><td>'.dbdate_to_human($sfac['numero']).'</td>
						<td>Bultos</td><td>'.$sfac['bultos'].'</td>
					</tr>
					<tr>
						<td>Nombre</td><td colspan="4"><b>'.$sfac['nombre'].'</b></td>
					</tr>
					<tr>
						<td>Direccion</td><td colspan="4">'.$sfac['direc'].' '.$sfac['dire1'].'</td>
					</tr>
				</table>
				';
				$data["factura"] = $salida;

				//Revisa si los bultos los tiene
				$this->db->where('id',$sfac['id']);
				if ( $bultos > 0 )
					$this->db->update('sfac',array('bultos'=>$bultos));
				else
					$this->db->update('sfac',array('bultos'=>'1'));

				// Busca producto
				if ($codigo != ''){
					$mSQL = 'SELECT * FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo;
					$sinv = $this->datasis->damereg($mSQL);
					if ( empty($sinv)){
						$mError .= 'Codigo '.$codigo.' no encontrado ';
					} else {
						// Busca si esta en la factura
						$codigob = $codigo;
						$codigo = $this->datasis->dameval('SELECT codigo FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo);
						$mSQL = 'SELECT count(*) FROM sitems WHERE numa="'.$sfac['numero'].'" AND tipoa="F" AND codigoa='.$codigo;
						$hay = $this->datasis->dameval($mSQL);
						if ( $hay == 0 ){
							$mError .= 'Producto no fue vendido en esta factura';
						}else{
							$mSQL = 'SELECT count(*) FROM itprepa WHERE numa="'.$sfac['numero'].'" AND codigoa='.$this->db->escape($sinv['codigo']);
							$hay  = $this->datasis->dameval($mSQL);
							if ($hay == 0){
								$this->geneitprepa($sfac['numero']);
							}
							$mSQL = 'SELECT * FROM itprepa WHERE numa="'.$sfac['numero'].'" AND codigoa='.$this->db->escape($sinv['codigo']);
							$item = $this->datasis->damereg($mSQL);
							if ( empty($item)){
								$mError .= 'Producto devuelto '.$codigo;
							} else {
								// Busca si ya se completo
								$mSQL  = 'SELECT SUM(b.cana)-a.cana dife FROM itprepa a JOIN sitems b ON a.numa=b.numa AND a.codigoa=b.codigoa WHERE a.id='.$item['id'];
								$saldo = $this->datasis->dameval($mSQL);
								if ($saldo > 0 ){
									$mSQL = 'UPDATE itprepa SET cana=cana+1 WHERE id='.$item['id'];
									$this->db->query($mSQL);
								} else {
									$mError .= 'Producto ya completo '.$codigo;
								}
							}
						}
					}
				}
				$tablap = $this->tablaprod($sfac['numero']);
				if (!empty($tablap)){
					$data['avance'] = $tablap['avance'];
					$data['tabla']  = $tablap['tabla'];  
					$data['tabla1'] = $tablap['tabla1'];
				}
			}
			$data['form']  =&  $edit;
		}  

		$data['error']   = $mError;
		$data['head']    = script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= styledi('rapyd.css');
		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= script('plugins/jquery.floatnumber.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= style('impromptu/default.css');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-impromptu.js');

		$this->load->view('view_prepasnin', $data);  
	}

	//******************************************************************
	// Construye las Tablas
	function tablaprod($numero){
		// Tabla de productos
		$salida  = '';
		$salida1 = '';
		$data    = array();
		$cana    = 0;
		$canfac  = 0;
		$query = $this->db->query('SELECT a.codigoa, b.barras, b.descrip, a.cana, a.canfac FROM itprepasnin a JOIN sinv b ON a.codigoa=b.codigo WHERE a.numa="'.$numero.'" ORDER BY a.cana DESC, b.descrip');
		if($query->num_rows() > 0){
			$salida  = '<table style="font-size:8pt;">';
			$salida .= '<tr style="background:#BFBFBF;"><th>Codigo</th><th>Descripcion</th><th>Cantidad</th><th>Faltan</th></tr>';
			$salida1  = '<table style="font-size:8pt;background:#E7F5DB;">';
			$salida1 .= '<tr style="background:#C4D8B1;"><th>Codigo</th><th>Descripcion</th><th>Cantidad</th><th>Faltan</th></tr>';
			foreach ($query->result() as $row){
				$cana   += $row->cana;
				$canfac += $row->canfac;
				$estilo = '';
				if ( $row->cana > 0 && $row->cana <> $row->canfac ) {
					$estilo = ' style="background:#FFFF00;"';
				}
				if ( $row->canfac == $row->cana ) {
					$salida1 .= '<tr '.$estilo.'><td>'.$row->codigoa.'</td><td>'.$this->datasis->us_ascii2html($row->descrip).'</td>
					<td style="text-align:right;">'.nformat($row->cana,0).'</td>
					<td style="text-align:right;">'.nformat($row->canfac-$row->cana,0).'</td></tr>';
				} else {
					$salida .= '<tr '.$estilo.'><td>'.$row->codigoa.'</td><td>'.$this->datasis->us_ascii2html($row->descrip).'</td>
					<td style="text-align:right;">'.nformat($row->cana,0).'</td>
					<td style="text-align:right;">'.nformat($row->canfac-$row->cana,0).'</td></tr>';
				}
			}
			$salida1   .= '
			<tr style="background:#008000;font-size:10pt; color:white;font-weight:bold;" >
			<td>&nbsp;</td><td style="text-align:right;">Totales:</td>
			<td style="text-align:right;">'.nformat($cana,0).'</td>
			<td style="text-align:right;">'.nformat($canfac,0).'</td></tr>';
		
			$salida   .= '</table>';
			$salida1  .= '</table>';
			
			$porce = nformat($cana*100/$canfac,0);
			
			if ( $cana <> $canfac ){
				$data["tabla"]  = $salida;  
				$data["tabla1"] = $salida1;  
				//Actualiza pfac
				$this->db->query('UPDATE snin SET prepara="P", fprepa=now() WHERE numero="'.$numero.'"');
			} else {
				$data["tabla"]  = '<h1>Revision concluida</h1>';  
				$data["tabla1"] = $salida1;  
				//Actualiza snin
				$this->db->query('UPDATE snin SET prepara="S" WHERE numero="'.$numero.'"');
			}
			$data['avance'] = '<div style="font-size:18pt;color:#1E90FF;text-align:center;"><b>AVANCE '.$porce.'%</b></div>';
		}
		return $data;
	}

	//******************************************************************
	// Llena la tabla itprepa
	//
	function geneitprepa($numero){
		$dbnumero = $this->db->escape($numero);
		$snin = $this->datasis->damereg('SELECT * FROM snin WHERE numero='.$dbnumero);
		if ( empty($snin) ) return false;
		$mSQL = "
		INSERT IGNORE INTO itprepasnin (tipoa, numa, codigoa, cana, canfac, usuario, estampa, hora,  transac, id_snin, barra )
		SELECT  tipo, numero, codigo, cana, sum(canfac) canfac, usuario, estampa, hora, transac, id_snin, barra 
		FROM (
			SELECT 'N' as tipo, a.numero, a.codigo, 0 cana, a.cana canfac, 
				".$this->db->escape($this->session->userdata('usuario'))." usuario, 
				CURDATE() estampa, CURTIME() hora, '".$snin['transac']."' transac, 
				".$snin['id']." id_snin, '' barra 
			FROM itsnin a
			WHERE numero='".$numero."'
			GROUP BY codigo
		) meco
		GROUP BY codigo
		HAVING canfac > 0 ";
		$this->db->query($mSQL);
		return true;
	}

	//******************************************************************
	// Eficiencia del picking
	//
	function picking(){
		$this->rapyd->load('dataform','datatable');
		//$cod=($this->uri->segment(4)==false) ? 
		$usuario   = $this->input->post('usuario');
		$pedido    = str_pad(intval($this->input->post('pedido')), 8, '0', STR_PAD_LEFT);
		$intervalo = intval($this->datasis->traevalor('PREPADIASPIQ','En preparacion recolectar pedidos desde numero de dias'));
		if ($intervalo <=0 ) $intervalo = 1;
		$script='
		<script type="text/javascript" charset=ISO-8859-1">
		$(document).ready(function() {
			$("#codigo").attr("value", "");
			$("#codigo").focus();
		});
		function dbuscar(){
			$("form").submit();
		}
		</script>';

		$fusuario = array(
			'name'      => 'usuario',
			'id'        => 'usuario',
			'value'     => '',
			'size'      => '16',
		);

		$fpedido = array(
			'name'      => 'pedido',
			'id'        => 'pedido',
			'value'     => '',
			'size'      => '16',
		);

		$out  = form_open('ventas/prepa/picking');
		$out .= '<tr><td align="right">Usuario: </td><td>'.form_input($fusuario).'';
		$out .= '<tr><td align="right">Pedido:  </td><td>'.form_input($fpedido).'</td></tr>';
		$out .= '<tr><td> </td><td>'.form_submit('btnsubmit','Enviar').form_close();
		$contenido = $out;
		$mSalida = '';
		if(!empty($usuario) && !empty($pedido)){
			$dbusuario = $this->db->escape($usuario);
			$nombre    = $this->datasis->dameval('SELECT us_nombre FROM usuario WHERE us_codigo='.$dbusuario);
			if (!empty($nombre)){
				$mSalida .= 'Nombre del Usuario: '.$nombre;
				$dbpedido = $this->db->escape($pedido);
				$pfac     = $this->datasis->damereg('SELECT numero, nombre, piquero, piqini, piqfin, timediff(piqfin, piqini) dife FROM pfac WHERE fecha>=ADDDATE(CURDATE(), INTERVAL -'.$intervalo.' DAY) AND numero='.$dbpedido);
				if (!empty($pfac)){
					$mSalida .= ' Pedido; '.$pfac['numero'].' '.$pfac['nombre'];
					// Busca si tiene abierto un picking
					$tiene = $this->datasis->dameval('SELECT COUNT(*) FROM pfac WHERE piqfin IS NULL AND piquero='.$dbusuario.' AND numero<>'.$dbpedido);
					if ($tiene==0){
						// Busca si ya esta terminado
						if ($pfac['piqfin']>0){
							$mSalida = '<p style="color:green;font-size:14pt;font-weight:bold;">El pedido '.$pedido.' ya fue preparado</p>';
						} else {
							// Busca si ya esta iniciado
							if (!empty($pfac['piquero'] && $usuario!=$pfac['piquero'])){
								$mSalida = '<p style="color:red;font-size:14pt;font-weight:bold;">El pedido '.$pedido.' ya esta abierta por otro usuario</p>';
							} else {
								// Actualiza el pedido con el usuario 
								if( $usuario == $pfac['piquero'] )
									$this->db->query('UPDATE pfac SET piqfin=now() WHERE numero='.$dbpedido);
								else
									$this->db->query('UPDATE pfac SET piquero='.$dbusuario.', piqini=now()  WHERE numero='.$dbpedido);
							}
						}
					} else {
						$mSalida = '<p style="color:red;font-size:14pt;font-weight:bold;">Ud ya tiene un pedido ABIERTO</p>';
					}
				} else {
					$mSalida = 'No se consiguio el pedido ';
				}
			} else {
				$mSalida = '<p style="color:red;font-size:14pt;font-weight:bold;">Usuario NO ENCONTRADO</p>';
			}
		}
		$query = $this->db->query('
			SELECT a.*, b.us_nombre, c.zona 
			FROM pfac a 
			LEFT JOIN usuario b ON a.piquero = b.us_codigo
			JOIN scli c ON a.cod_cli = c.cliente
			WHERE piquero<>"" AND piqini > 0 AND piqfin IS NULL
			');
		if($query->num_rows()>0){
			$mSalida .= '<table style="font-size:12pt;">';
			$mSalida .= '<tr style="background:#BFBFBF;"><th>Hora</th><th>Fecha</th><th>Cantidad</th><th>Usuario</th></tr>';
			foreach ($query->result() as $row){
				$estilo = '';
				//if ( $row->cana > 0 && $row->cana <> $row->canfac ) {
					$estilo = '';// style="color:#FFFFFF;"';
				//}
				$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$mSalida .= '
				<tr '.$estilo.'>
					<td>'.substr($row->piqini,10,10).'</td>
					<td>'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:right;">'.nformat($cana,0).'</td>
					<td style="text-align:left;">'.$row->us_nombre.'</td>
					<td style="text-align:center;">'.$row->zona.'</td>
				</tr>';
			}
			$mSalida   .= '</table>';
		}

		$data['title']   = '<b style="font-size:16pt;">Preparacion de Pedidos</b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		$data['content'] = $contenido;
		$data['bajo']    = $mSalida;
		$data['head']    = script('jquery.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= styledi('estilos.css');
		$data['head']   .= $this->rapyd->get_head().$script;
		$data['head']   .= $script;
		$this->load->view('view_ventanas', $data);
	}



	//******************************************************************
	// Instalar
	function instalar(){
		if(!$this->db->table_exists('itprepasnin')){
			$mSQL="
				CREATE TABLE itprepasnin (
						tipoa    CHAR(1)       NULL DEFAULT NULL,
						numa     VARCHAR(8)    NULL DEFAULT NULL,
						codigoa  CHAR(15)      NULL DEFAULT NULL,
						lote     VARCHAR(12)   NULL DEFAULT NULL COMMENT 'Lotes probable',
						cana     DECIMAL(12,3) NULL DEFAULT NULL,
						canfac   DECIMAL(12,3) NULL DEFAULT NULL,
						usuario  VARCHAR(12)   NULL DEFAULT NULL,
						estampa  DATE          NULL DEFAULT NULL,
						hora     VARCHAR(8)    NULL DEFAULT NULL,
						transac  VARCHAR(8)    NULL DEFAULT NULL,
						id_snin  INT(11)       NULL DEFAULT NULL,
						barra    VARCHAR(15)   NULL DEFAULT NULL COMMENT 'Cod de barras',
						id       INT(11)       UNSIGNED NOT NULL AUTO_INCREMENT,
					PRIMARY KEY   (id),
					INDEX numero  (tipoa, numa),
					INDEX codigo  (codigoa),
					INDEX transac (transac),
					INDEX snin    (id_snin)
				)
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC
				;";
			$this->db->query($mSQL);
		}

		$itcampos=$this->db->list_fields('itprepasnin');
		if(!in_array('lote', $itcampos)) $this->db->query("ALTER TABLE itprepasnin ADD COLUMN lote VARCHAR(12) NULL DEFAULT NULL COMMENT 'Lote'  AFTER codigoa");

		

		//$itcampos=$this->db->list_fields('pfac');
		//if(!in_array('preparador', $itcampos)) $this->db->query("ALTER TABLE pfac ADD COLUMN preparador INT(11) NULL DEFAULT NULL COMMENT 'Preparador de Pedidos'");
		//if(!in_array('errores',    $itcampos)) $this->db->query("ALTER TABLE pfac ADD COLUMN errores    INT(11) NULL DEFAULT NULL COMMENT 'Preparador de Pedidos'");

	}
}
