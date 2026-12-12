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

class Prepa extends Controller {
	var $url     = 'ventas/prepa/';
	var $mModulo = 'PREPA';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->rapyd->load('dataform');  
		//redirect($this->url.'prepara');
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'153','titulo'=>'Preparacion Pedidos','mensaje'=>'Preparacion Pedidos','panel'=>'PREPARACION','ejecutar'=>'ventas/prepa','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>1100,'alto'=>600));
		redirect($this->url.'prepara');
	}


	//******************************************************************
	// Para revisar la mercancia antes de despachar
	function prepara(){  
		//Revisa si ingreso
		if(!$this->session->userdata('logged_in')){ 
			echo '<h1>Debe entrar al sistema con su usuario</h1>';
			return;
		}

		//Prepara la Factura
		$mError = '';
		$bultos     = 1;
		$cestas     = 0;
		$bolsas     = 0;
		$preparador = 0;
		$errores    = 0;
		$cana       = 0;
		$pidecana   = $this->datasis->traevalor('PREPACANA','PIDE CANTIDAD EN PREPARACION');
		
		$edit = new DataForm($this->url."prepara/process");  

		$edit->numero = new inputField("Nro. de Pedido", "Numero");  
		$edit->numero->rule = "trim|required|max_length[8]";
		$edit->numero->size = 9;

		$edit->codigo = new inputField("Producto", "Codigo");  
		$edit->codigo->rule = "trim|max_length[15]";
		$edit->codigo->size = 12;

		$edit->bultos = new inputField('Bultos', 'Bultos');  
		$edit->bultos->rule  = 'trim|max_length[4]';
		$edit->bultos->size  = 3;
		$edit->bultos->insertValue = $bultos;

		$edit->cestas = new inputField('Cestas', 'Cestas');  
		$edit->cestas->rule  = 'trim|max_length[4]';
		$edit->cestas->size  = 3;
		$edit->cestas->insertValue = $cestas;

		$edit->bolsas = new inputField('Bolsas', 'bolsas');  
		$edit->bolsas->rule  = 'trim|max_length[4]';
		$edit->bolsas->size  = 3;
		$edit->bolsas->insertValue = $bolsas;

		if ($pidecana == 'S'){
			$edit->cana = new inputField('Cant.','cana');  
			$edit->cana->rule  = 'trim|max_length[6]';
			$edit->cana->size  = 3;
			$edit->cana->insertValue = $cana;
			$edit->cana->css_class = 'inputnum';
		}else{
			$edit->cana = new hiddenField(' ','cana');  
			$edit->cana->rule  = 'trim|max_length[6]';
			$edit->cana->size  = 3;
			$edit->cana->insertValue = 0;
		}
		
		$edit->preparador = new dropdownField ('Preparador', 'preparador');
		$edit->preparador->option('','Ninguno');
		$edit->preparador->options('SELECT us_codigo, us_nombre FROM usuario WHERE MID(us_codigo,1,1)="0" ORDER BY us_nombre');
		$edit->preparador->style = 'width:200px;';

		$edit->errores = new inputField ('Errores', 'errores');
		$edit->errores->rule  = "trim";
		$edit->errores->size  = 3;
		$edit->errores->maxlength = 3;
		$edit->errores->insertValue  = $errores;

		$edit->build();  

		$data['title'] = 'Preparacion de Pedidos';
		$data['rapyd_head'] = $this->rapyd->get_head(); 

		if  ($edit->on_show() || $edit->on_error()) {  
			$data['form']  =&  $edit;
		}

		if ($edit->on_success()){
			// Busca el pedido
			$salida = '';
			$numero = intval($edit->numero->value);
			$numero = str_pad($numero, 8, '0', STR_PAD_LEFT);

			if($edit->cestas->value > 0){
				$bultos = intval($edit->bultos->value);
				$cestas = intval($edit->cestas->value);
				$bolsas = intval($edit->bolsas->value);
			}else{
				$bultos = intval($edit->bultos->value);
			}
			$cana   = intval($edit->cana->value);
			// Completa el numero
			
			//$preparador = intval($edit->preparador->value);
			$errores    = intval($edit->errores->value);

			$codigo='';
			if (!empty($edit->codigo->value))
				$codigo = $edit->codigo->value;

			$dbcodigo = $this->db->escape($codigo);
			$mSQL = 'SELECT * FROM pfac WHERE autoriza="S" AND numero="'.$numero.'" ';
			$pfac = $this->datasis->damereg($mSQL);
			if ( empty($pfac)){
				$mError .= 'Pedido no encontrada ';
				$codigo='';
			} else {
				$salida = '
				<table style="width:100%;border-collapse:collapse;padding:0px;background:#EDEDFD;font-size:8pt;">
					<tr>
						<td>Numero</td><td><b>'.$pfac['numero'].'</b></td>
						<td>Fecha</td><td>'.dbdate_to_human($pfac['numero']).'</td>
						<td>Bultos</td><td>'.$pfac['bultos'].'</td>
					</tr>
					<tr>
						<td>Nombre</td><td colspan="4"><b>'.$pfac['nombre'].'</b></td>
					</tr>
					<tr>
						<td>Direccion</td><td colspan="4">'.$pfac['direc'].' '.$pfac['dire1'].'</td>
					</tr>
				</table>
				';
				$data['factura']    = $salida;
				$data['bultos']     = $pfac['bultos'];
				$data['preparador'] = $pfac['piquero'];
				$data['errores']    = $pfac['errores'];
				
				// Busca producto
				if ($codigo != ''){
					$cantidad = 1;
					if ( $cana > 1 ) $cantidad = $cana;
					/* $mSQL = 'SELECT * FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo;
					$sinv = $this->datasis->damereg($mSQL); */

					$mSQL = "SELECT CONCAT('(',a.codigo,') ',descrip) descripmsj,a.* 
					FROM sinv a WHERE codigo=".$dbcodigo." OR barras=".$dbcodigo;
					$sinv = $this->datasis->damereg($mSQL);

					if ( empty($sinv)){
						// Busca en adicionales
						$mSQL  = '
							SELECT a.codigo, a.cantidad 
							FROM barraspos a
							JOIN itpfac    b ON a.codigo = b.codigoa AND b.numa="'.$pfac['numero'].'"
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
							/* $mSQL = 'SELECT * FROM sinv WHERE codigo='.$dbcodigo;
							$sinv = $this->datasis->damereg($mSQL); */

							$mSQL = "SELECT CONCAT('(',a.codigo,') ',descrip) descripmsj,a.* 
							FROM sinv a WHERE codigo=".$dbcodigo;
							$sinv = $this->datasis->damereg($mSQL);
						}
					} 
					
					if ($codigo != ''){
						// Busca si esta en el pedido
						$product = $sinv['descripmsj'];
						$codigob = $codigo;
						$codigo = $this->datasis->dameval('SELECT codigo FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo);
						$dbcodigo = $this->db->escape($codigo);
						$mSQL = 'SELECT count(*) FROM itpfac WHERE numa="'.$pfac['numero'].'" AND codigoa='.$dbcodigo;
						$hay = $this->datasis->dameval($mSQL);
						if ( $hay == 0 ){
							//$product = $this->datasis->dameval("SELECT CONCAT('(',a.codigo,') ',descrip) FROM sinv a WHERE a.codigo=".$dbcodigo);
							$mError .= 'Producto: '.$product.', no fue vendido en esta factura';
						}else{
							
							$mSQL = 'SELECT * FROM itprepa WHERE numa="'.$pfac['numero'].'" AND codigoa='.$this->db->escape($sinv['codigo']);
							$hay  = $this->datasis->damereg($mSQL);

							/*
							$preparacion = $this->load->database('preparacion', TRUE);
							$hay = $preparacion->select('*')->
							from('itprepa')->
							where(['numa'=>$numero,'codigoa'=>$codigo])->
							get()->row_array(); */
							
							if (empty($hay)){
								$this->geneitprepa($pfac['numero']);
								/*
								$hay = $preparacion->select('*')->
								from('itprepa')->
								where(['numa'=>$numero,'codigoa'=>$codigo])->
								get()->row_array(); */

								$mSQL = 'SELECT * FROM itprepa WHERE numa="'.$pfac['numero'].'" AND codigoa='.$this->db->escape($sinv['codigo']);
								$hay  = $this->datasis->damereg($mSQL);
							}
							/*
							$mSQL = 'SELECT * FROM itprepa WHERE numa="'.$pfac['numero'].'" AND codigoa='.$this->db->escape($sinv['codigo']);
							$item = $this->datasis->damereg($mSQL); */
							$item =&$hay;
							if ( empty($item)){
								$mError .= 'Producto devuelto '.$codigo;
							} else {
								// Busca si ya se completo
								//$mSQL  = 'SELECT SUM(b.cana+COALESCE(b.bonifica,0))-a.cana dife FROM itprepa a JOIN itpfac b ON a.numa=b.numa AND a.codigoa=b.codigoa WHERE a.id='.$item['id'];
								$mSQL  = 'SELECT (canfac - a.cana) dife FROM itprepa a WHERE a.id='.$item['id'];
								$saldo = $this->datasis->dameval($mSQL);
								if ($saldo > 0 ){
									if ($saldo >= $cantidad ){
										
										$mSQL = 'UPDATE itprepa SET cana=cana+'.$cantidad.' WHERE id='.$item['id'];
										$this->db->query($mSQL);
										//$preparacion->set('cana','cana+'.$cantidad,FALSE)->where(['id'=>$item['id']])->update('itprepa');
									} else {
										$mError .= 'El saldo es menor a un empaque, ingrese por el codigo individual '.$codigo;
									}
								} else {
									$mError .= 'Producto ya completo: '.$product;
								}
							}
						}
					}
				}
				$tablap = $this->tablaprod($pfac['numero']);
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
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= style('impromptu/default.css');
		$data['head']   .= script('jquery-impromptu.js');

		$this->load->view('view_prepa', $data);  
	}

	//******************************************************************
	// Busca codigo
	function buscod(){
		$numero   = intval($this->input->post('numero'));
		$numero   = str_pad($numero, 8, '0', STR_PAD_LEFT);
		$dbnumero = $this->db->escape($numero);

		$mSQL = 'SELECT * FROM pfac WHERE autoriza="S" AND numero="'.$numero.'" ';
		$pfac = $this->datasis->damereg($mSQL);
		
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
			/* $mSQL = 'SELECT * FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo;
			$sinv = $this->datasis->damereg($mSQL); */

			$mSQL = "SELECT CONCAT('(',a.codigo,') ',descrip) descripmsj,a.* FROM sinv a WHERE codigo=".$dbcodigo." OR barras=".$dbcodigo;
			$sinv = $this->datasis->damereg($mSQL);

			if ( empty($sinv)){
				// Busca en adicionales
				$mSQL  = '
					SELECT a.codigo, a.cantidad 
					FROM barraspos a
					JOIN itpfac    b ON a.codigo = b.codigoa AND b.numa="'.$pfac['numero'].'"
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
					/* $mSQL = 'SELECT * FROM sinv WHERE codigo='.$dbcodigo;
					$sinv = $this->datasis->damereg($mSQL); */

					$mSQL = "SELECT CONCAT('(',a.codigo,') ',descrip) descripmsj,a.* 
					FROM sinv a WHERE codigo=".$dbcodigo;
					$sinv = $this->datasis->damereg($mSQL);

				}
			} 
			if ($codigo != ''){
				// Busca si esta en el pedido
				$codigob = $codigo;
				$product = $sinv['descripmsj'];
				$codigo = $this->datasis->dameval('SELECT codigo FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo);
				$dbcodigo = $this->db->escape($codigo);
				$mSQL = 'SELECT count(*) FROM itpfac WHERE numa='.$dbnumero.' AND codigoa='.$dbcodigo;
				$hay = $this->datasis->dameval($mSQL);
				if ( $hay == 0 ){
					//$product = $this->datasis->dameval("SELECT CONCAT('(',a.codigo,') ',descrip) FROM sinv a WHERE a.codigo=".$dbcodigo);
					$mError .= 'Producto: '.$product.', no fue vendido en esta factura';
					$rt['mensaje'] = $mError;
					$rt['status']  = 'B';
				}else{
					
					$mSQL = 'SELECT * FROM itprepa WHERE numa='.$dbnumero.' AND codigoa='.$dbcodigo;
					$hay  = $this->datasis->damereg($mSQL);
					/*
					$preparacion = $this->load->database('preparacion', TRUE);
					$hay = $preparacion->select('*')->
					from('itprepa')->
					where(['numa'=>$numero,'codigoa'=>$codigo])->
					get()->row_array(); */

					if (empty($hay)){
						$this->geneitprepa($numero);

						/*
						$hay = $preparacion->select('*')->
						from('itprepa')->
						where(['numa'=>$numero,'codigoa'=>$codigo])->
						get()->row_array(); */

						$mSQL = 'SELECT * FROM itprepa WHERE numa='.$dbnumero.' AND codigoa='.$dbcodigo;
						$hay  = $this->datasis->damereg($mSQL);
					}

					/*
					$mSQL = 'SELECT * FROM itprepa WHERE numa='.$dbnumero.' AND codigoa='.$dbcodigo;
					$item = $this->datasis->damereg($mSQL); */

					$item = &$hay;
					if ( empty($item)){
						$mError .= 'Producto devuelto '.$codigo;
						$rt['mensaje'] = $mError;
						$rt['status']   = 'B';
					} else {
						// Busca si ya se completo
						
						$mSQL  = 'SELECT (a.canfac - a.cana) as dif FROM itprepa a WHERE a.id='.$item['id'];
						$saldo = $this->datasis->dameval($mSQL);
						
						/*
						$saldo = $preparacion->select('(canfac - cana) as dif')->
						from('itprepa')->where(['id'=>$item['id']])->get()->row_array(); */
						
						if ($saldo > 0 ){
							if ($saldo >= $cantidad ){
								
								$mSQL = 'UPDATE itprepa SET cana=cana+'.$cantidad.' WHERE id='.$item['id'];
								$this->db->query($mSQL);
								//$preparacion->set('cana','cana+'.$cantidad,FALSE)->where(['id'=>$item['id']])->update('itprepa');
							} else {
								$mError .= 'El saldo es menor a un empaque, ingrese por el codigo individual '.$codigo;
								$rt['mensaje'] = $mError;
								$rt['status']   = 'B';
							}
						} else {
							$mError .= 'Producto ya completo: '.$product;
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
			$prepara = $this->datasis->dameval("SELECT prepara FROM pfac where numero='".$numero."'");
			$rt['prepara'] = $prepara;  

		}
		echo json_encode($rt);
	}


	//******************************************************************
	// Busca codigo
	function busnum(){
		$numero   = $this->input->post('numero');
		if (empty($numero) ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Numero vacio',
				'factura' => '',
				'avance'  => '',
				'tabla1'  => null,
				'tabla2'  => null,
				'bultos'  => 0,
				'preparador' => '',
				'errores'    => 0
			);
			echo json_encode($rt);
			return true;
		}
		$numero   = intval($numero);
		$numero   = str_pad($numero, 8, '0', STR_PAD_LEFT);
		$dbnumero = $this->db->escape($numero);
		$rt       = array();
		$mError   = '';
		$cantidad = 1;
		$factura  = '';
		$prepara  = $this->datasis->dameval('SELECT prepara FROM pfac WHERE numero ='.$dbnumero);

		$rt=array(
			'status'     => 'A',
			'mensaje'    => 'Error',
			'factura'    => '',
			'avance'     => '',
			'tabla1'     => null,
			'tabla2'     => null,
			'bultos'     => 0,
			'cestas'     => 0,
			'bolsas'     => 0,
			'preparador' => '',
			'errores'    => 0,
			'prepara'    => $prepara
		);

		$mSQL = 'SELECT * FROM pfac WHERE autoriza="S" AND numero='.$dbnumero.' ';
		$pfac = $this->datasis->damereg($mSQL);
		if ( empty($pfac)){
			$rt['status']  = 'B';
			$rt['mensaje'] = 'Pedido no encontrado';
		} else {
			// Busca el piquero
			$piq = '';
			if (!empty($pfac['piquero'])){
				$piq = $this->datasis->dameval('SELECT nombre FROM pickers WHERE id='.$pfac['piquero']);
			}
			$mSQL = 'UPDATE pfac SET bultos=0 WHERE bultos=0 AND numero='.$dbnumero.' ';
			$this->db->query($mSQL);
			$factura = '
			<table style="width:100%;border-collapse:collapse;padding:0px;background:#EDEDFD;font-size:8pt;">
				<tr>
					<td>Numero</td><td><b>'.$pfac['numero'].'</b></td>
					<td>Fecha</td><td>'.dbdate_to_human($pfac['numero']).'</td>
					<td>Bultos</td><td>'.$pfac['bultos'].'</td>
				</tr>
				<tr>
					<td>Nombre</td><td colspan="4"><b>'.$this->datasis->us_ascii2html($pfac['nombre']).'</b></td>
				</tr>
				<tr>
					<td>Direccion</td><td colspan="4">'.$this->datasis->us_ascii2html($pfac['direc']).' '.$this->datasis->us_ascii2html($pfac['dire1']).'</td>
				</tr>
				';
			if(!empty($piq)){
				$factura .= '
				<tr>
					<td>Recolector</td><td colspan="4">'.$this->datasis->us_ascii2html($piq).'</td>
				</tr>
				';
			}	
			$factura .= '
			</table>
			';
			$rt['factura']    = $factura;
			$rt['bultos']     = $pfac['bultos'];
			$rt['cestas']     = $pfac['cestas'];
			$rt['bolsas']     = $pfac['bolsas'];
			if ( empty($pfac['piquero']))
				$rt['preparador'] = $pfac['preparador'];
			else
				$rt['preparador'] = $pfac['piquero'];
				$rt['errores']    = $pfac['errores'];
		
			$tablap = $this->tablaprod($numero);
			if (!empty($tablap)){
				$rt['avance'] = $tablap['avance'];
				$rt['tabla1'] = $tablap['tabla'];  
				$rt['tabla2'] = $tablap['tabla1'];
			}
		}
		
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
	// Busca cestas
	function buscacesta(){
		$mid    = $this->input->post('q');
		//if($mid == false) $mid  = $this->input->post('term');
		$qmid = $this->db->escape($mid);
		$qdb  = $this->db->escape('%'.$mid.'%');

		$sale = '[]';
		if($mid !== false){
			$retArray = $retorno = array();
    			#$us =$this->session->userdata('usuario');
                #$almacen = $this->datasis->dameval("select almacen from usuario where us_codigo='{$us}'");
		        #$sede = (($almacen =='0001')? 'M':'G');
		        
		        //Mira si existe el codigo
		        $mSQL="
			    SELECT codigo, estado, id, color, sede, serie,tipo
			    FROM cestas a
			    WHERE a.estado = 'D' AND CONCAT(serie,sede,tipo,a.codigo) LIKE ${qdb}
			    LIMIT 20";
			
			/*
			$mSQL="
			SELECT codigo, estado, id, color, sede, serie,tipo
			FROM cestas a
			WHERE a.estado = 'D' AND CONCAT(serie,sede,tipo,a.codigo) LIKE ${qdb} 
			LIMIT 20"; */

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['serie'].$row['sede'].$row['tipo'].$row['codigo'];
					$retArray['label']   = 'Nro. '.$row['serie'].$row['sede'].$row['tipo'].$row['codigo']; 
					$retArray['color']   = $row['color'];
					$retArray['sede']    = $row['sede'];
					$retArray['serie']   = $row['serie'];
					$retArray['tipo']   = $row['tipo'];
					$retArray['estado']  = $row['estado'];
					$retArray['id']      = $row['id'];
					array_push($retorno, $retArray);
				}
			}
			if(count($retorno)>0)
				$sale = json_encode($retorno);
		}
		echo $sale;
		return true;
	}


	//******************************************************************
	// Cestas
	function cestas(){
		$numero = $this->input->post('numero');
        //$estacion = $this->input->post('estacion');
        $cestas = $this->input->post('cestas');
		if(!empty($cestas)){
			$cestasa = [];
			$mensaje =''; 
			foreach($cestas as $cesta){
				$dbcesta = $this->db->escape(substr($cesta, 3));
				$inits = str_split(substr($cesta, 0,3));

				$sql = "select * FROM cestas WHERE codigo=$dbcesta AND serie='{$inits[0]}' AND sede='{$inits[1]}' AND tipo='{$inits[2]}' AND estado='D'";
				//echo $sql;
				$cestaD = $this->datasis->damereg($sql);
				if($cestaD['estado'] =='D') {
					$data = array(
						'pedido' => $numero,
						'cesta' => $cesta,
						'tamano' => $cestaD['tipo'],
						'serie' => $cestaD['serie'],
						'sede' => $cestaD['sede'],
						'usuario' => $this->session->userdata('usuario'),
						'fdespacho' => date('Y-m-d')
					);
					$inserted = $this->db->insert('cestasmov', $data);

					if($inserted){
						$cestasa[$cesta] = true;
						$mensaje .= "\n Cesta $cesta registrada";
					} else {
						$mensaje .= "\n Error al registrar la cesta $cesta";
						continue;
					}
					
					//$this->db->where('codigo', trim($cesta));
					$where = [
						'serie' => $inits[0],
                        'sede' => $inits[1],
                        'tipo' => $inits[2],
                        'codigo' => trim(substr($cesta,3))
					];
					$this->db->where($where);
					$this->db->update('cestas',['estado'=>'E']);
					
				} else {
					$dbcesta = $this->db->escape($cesta);
					$dbnumero = $this->db->escape($numero);

					$sql="SELECT pedido,fdespacho FROM cestasmov WHERE cesta = $dbcesta and frecibido is null order by fdespacho desc limit 1";
					$cestam = $this->datasis->damereg($sql);

					$existe = ($cestam['pedido'] == $numero);
					$cestasa[$cesta] = $existe;
					if($existe == false)
					$mensaje .= "\n Cesta $cesta no disponible ultimo movimiento (Pedido: {$cestam['pedido']}, Despachada: {$cestam['fdespacho']})";
				}
			}
		} else {
			echo json_encode([
				'resultado' => false,
				'mensaje' => 'No hay cestas seleccionadas',
				'cestas' => [],
			]);
			return true;
		}
		$resultado = true;
		foreach($cestasa as $cest) {
			if($cest == false) {
				$resultado = false;
				break;
			}
		}
		echo json_encode([
            'resultado' => $resultado,
            'mensaje' => $mensaje,
			'cestas' => $cestasa,
		]);
	}
	//******************************************************************
	// bolsas
	function bolsas(){
		$numero = $this->input->post('numero');
        $bolsas = $this->input->post('bolsas');
		$cantidad = array_reduce($bolsas,function($a,$b) {
			$a+=$b;
			return $a;
		},0);
		
		foreach($bolsas as $k =>$v){
			$this->db->where('codigo',$k)->set('existen','existen-'.$v,FALSE)->update('itsinv');
		}

		$bolsas= json_encode($bolsas);

		$update ="UPDATE pfac set dbolsas='${bolsas}',bolsas='${cantidad}' WHERE numero='${numero}'";
		$this->db->query($update);
		echo json_encode([
			'resultado' => true,
            'mensaje' => 'Bolsas registradas '.$cantidad,
		]);
	}


	//******************************************************************
	// Guarda valores
	function cambia(){
		$numero     = intval($this->input->post('numero'));
		$numero     = str_pad($numero, 8, '0', STR_PAD_LEFT);
		$dbnumero   = $this->db->escape($numero);
		$preparador	= intval($this->input->post('preparador'));
		$errores	= intval($this->input->post('errores'));
		//$bcant      = $this->datasis->dameval('SELECT bultos FROM pfac WHERE numero ='.$dbnumero);

		$data = array();

		$data['preparador']	= $preparador;
		$data['errores']	= $errores;
		
		$this->db->where('numero',$numero);
		$this->db->update('pfac',$data);
		logusu('pfac','Asigno '.$errores.' errores al pedido: '.$numero);
		//echo 'Cambiado';	
		
	}

	//******************************************************************
	//Cambiar solo bultos y cestas 
	function cambiab(){
		$numero   = intval($this->input->post('numero'));
		$numero   = str_pad($numero, 8, '0', STR_PAD_LEFT);
		$dbnumero = $this->db->escape($numero);
		$origen   = $this->input->post('origen');

		$bultos	  = intval($this->input->post('bultos'));
		$cestas	  = intval($this->input->post('cestas'));
		$bolsas	  = intval($this->input->post('bolsas'));

		//chequeo de bultos, cestas y cuantas veces se ha cambiado		
		$update = $this->datasis->damereg('SELECT cactuali,bactuali,bolsactuali  FROM pfac WHERE numero ='.$dbnumero);
		//$cestas_update = $this->datasis->dameval('SELECT cactuali  FROM pfac WHERE numero ='.$dbnumero);
		//$bolsas_update = $this->datasis->dameval('SELECT bolsactuali  FROM pfac WHERE numero ='.$dbnumero);

		if(!$this->datasis->sidapuede('PFACOTR','bprepa')){
			if($origen == 'B'){
				if($update['bactuali'] >= 1){
					echo 'No se pueden cambiar los bultos, contacte con su supervisor';
					return; 
				}
			}else if ($origen == 'C'){
				if($update['cactuali'] >= 1){
					echo 'No se pueden cambiar las cestas, contacte con su supervisor';
					return;
				}
			}else if ($origen == 'BL'){
				if($update['bolsactuali'] >= 1){
					echo 'No se pueden cambiar las bolsas, contacte con su supervisor';
					return;
				}
			}
		}

		$data = array();
		//$data['bultos']     = $bultos+$bolsas;
		$data['bultos']     = $bultos;
		$data['cestas']     = $cestas;
		$data['bolsas']     = $bolsas;
		/*
		if($bultos >= 0){
			$data['bactuali']     = 1;
		}
		if($cestas >= 1){
			$data['cactuali']     = 1;
		}
		if($bolsas >= 1){
			$data['bolsactuali']     = 1;
		}*/
		// bloquea actualziaciones
		$this->db->where('numero',$numero);
		$this->db->update('pfac',$data);
		
		//echo $origen;
	}
	
	//******************************************************************
	// Envia a facturar
	function facturar(){
		$numero = trim($this->uri->segment($this->uri->total_segments()));
		if ( strlen($numero) < 8 ) $numero = str_pad($numero, 8, '0', STR_PAD_LEFT);

		$dbnumero = $this->db->escape($numero);
		// Mira si exite el Pedido
		$mSQL = 'SELECT COUNT(*) FROM pfac WHERE prepara != "N" AND numero='.$dbnumero;
		if ( $this->datasis->dameval($mSQL) == 0 ){
			echo 'No existe ese pedido o no ha sido preparado ';
			return;
		}

		$mSQL = 'SELECT * FROM pfac WHERE prepara != "N" AND numero='.$dbnumero;
		$pfac = $this->datasis->damereg($mSQL);
		
		// Revisa si tiene vendedor
		$vd = $pfac['vd'];
		$dbalma = $this->db->escape($pfac['almacen']);
		if ( empty($vd)){
			$mSQL = '
			SELECT if(c.vendedor="", b.vendedor, c.vendedor ) vendedor
			FROM pfac a
			JOIN scli b ON a.cod_cli = b.cliente
			JOIN zona c ON b.zona = c.codigo
			WHERE a.numero = '.$dbnumero;
			$vd = $this->datasis->dameval($mSQL);
		}
		/*
		$preparacion = $this->load->database('preparacion', TRUE);
		$this->db->query('DELETE FROM itprepa where numa ='.$dbnumero);
		$data = $preparacion->query("SELECT * FROM itprepa WHERE numa='$numero'")->result_array();
		foreach($data as $k =>$v) unset($data[$k]['id']);
		$this->db->set($data);
		$this->db->insert('itprepa'); */

		//Verifica si el pedido tiene faltantes
		$autorizacion = $this->datasis->traevalor('PREPAAUTORIZA', 'Activa la autorizacion para PREPA (S/N)', 'PREPA');
		if($autorizacion == 'S'){
			//
			$prepara = $this->datasis->damereg('SELECT SUM(cana) cana, SUM(canfac) canfac FROM itprepa WHERE numa ='.$dbnumero);
			$ariza = $this->datasis->dameval('SELECT COUNT(*) FROM ariza WHERE numero ='.$dbnumero.' AND (autoriza IS NULL OR autoriza = "S") AND modulo ='.$this->db->escape($this->mModulo));
			if($prepara['cana'] != $prepara['canfac'] && $ariza == 0){
				echo json_encode('<h3>Existen diferencias en pedido, para continuar necesita solicitar autorizacion</h3>');
				return; 
			}else if($prepara['cana'] != $prepara['canfac'] && $ariza > 0){
				$data2 = $this->db->query('SELECT * FROM ariza WHERE numero ='.$dbnumero.' AND modulo ="'.$this->mModulo.'"');
				$row   = $data2->row_array();

				if($row['autoriza'] == 'N'){
					echo '<h3>La solicitud de autorizacion se denego con el motivo: '.$row['motivo'].'</h3>';
					return; 
				}else if($row['autoriza'] == ''){
					echo '<h3>La solicitud de autorizacion no se ha respondido</h3>';
					return; 
				}
			}
		}


		//Ingreso en una tabla los productos faltantes en el pedido
		$mSQL = 'SELECT numa, codigoa, cana, canfac, usuario, estampa, hora, transac
		FROM itprepa 
		WHERE cana <> canfac AND canfac > 0 AND numa ='.$dbnumero;
		$query = $this->db->query($mSQL);

		if($query->num_rows() > 0){
			$fallas = []; 
			foreach($query->result() as $row){
				$fallas['numa'] = $row->numa;
				$fallas['codigoa'] = $row->codigoa;
				$fallas['cana'] = $row->cana;
				$fallas['canfac'] = $row->canfac;
				$fallas['usuario'] = $row->usuario;
				$fallas['estampa'] = $row->estampa;
				$fallas['hora'] = $row->hora;
				$fallas['transac'] = $row->transac;

				$this->db->insert('itprepa_fallas', $fallas);
			}
		}


		// Devuelve las diferencias
		$mSQL = '
			UPDATE
			itprepa a
			JOIN itpfac  b ON a.numa=b.numa AND a.codigoa = b.codigoa
			JOIN itsinv  c ON a.codigoa = c.codigo AND c.alma = '.$dbalma.'
			SET c.existen = c.existen + (b.cana+COALESCE(b.bonifica,0) - a.cana) 
			WHERE b.cana>a.cana AND a.numa='.$dbnumero ;
		$this->db->query($mSQL);

		$mSQL = '
			UPDATE  
			itprepa a 
			JOIN itpfac  b ON a.numa=b.numa AND a.codigoa = b.codigoa
			JOIN sinv    c ON a.codigoa = c.codigo 
			SET c.existen = c.existen + (b.cana+COALESCE(b.bonifica,0) - a.cana) 
			WHERE b.cana>a.cana AND a.numa='.$dbnumero ;
		$this->db->query($mSQL);

		// Ajusta los montos
		$mSQL = '
			UPDATE 
			itprepa a 
			JOIN itpfac  b ON a.numa=b.numa AND a.codigoa = b.codigoa
			SET b.cana = a.cana-COALESCE(b.bonifica,0), b.tota = a.cana*b.preca
			WHERE a.numa='.$dbnumero ;
		$this->db->query($mSQL);
		// Elimina lo que estan en 0
		$this->db->query('DELETE FROM itpfac WHERE cana=0 AND numa='.$dbnumero);
		//Cambia el estatus del Pedido a prepardo
		//Cambio para pedidos expo
			//$this->db->query('UPDATE pfac SET prepara = "S" WHERE numero='.$dbnumero);
			$this->db->query('UPDATE pfac SET prepara = "S", `status` = CASE WHEN `status` = "Z" THEN "P" ELSE `status` END WHERE numero = '.$dbnumero);


		// Fin cambio Pedidos Expo
		
		
		$this->db->query('UPDATE itprepa SET canfac=cana  WHERE numa='.$dbnumero);
		$this->db->query('DELETE FROM itprepa WHERE cana=0 AND canfac=0 AND numa='.$dbnumero);

		/*$preparacion->query('DELETE FROM itprepa where numa ='.$dbnumero);
		$data = $this->db->query("SELECT * FROM itprepa WHERE numa='$numero'")->result_array();
		foreach($data as $k =>$v) unset($data[$k]['id']);
		$preparacion->set($data);
		$preparacion->insert('itprepa'); */

		// Actualiza PFAC
		$totalg = $canasum = $renglones = 0;
		$mSQL = "SELECT COUNT(*) AS renglones, SUM(cana) AS canasum, SUM(tota) totals, SUM(tota+ROUND(tota*iva/100,2))-SUM(tota) iva, SUM(tota+ROUND(tota*iva/100,2)) totalg FROM itpfac WHERE numa=${dbnumero}";
		$mREG = $this->datasis->damerow($mSQL);
		if(!empty($mREG)){
			$totals    = floatval($mREG['totals']);
			$iva       = floatval($mREG['iva']);
			$totalg    = floatval($mREG['totalg']);
			$canasum   = floatval($mREG['canasum']);
			$renglones = intval($mREG['renglones']);

			$mSQL = "UPDATE pfac SET totals=${totals}, iva=${iva}, totalg=${totalg}, vd='${vd}' WHERE numero=${dbnumero}";
			$ban  = $this->db->simple_query($mSQL);
		}
		echo 'Pedido marcado para facturar';
		return;
	}

	//******************************************************************
	//Para solicitar la autorizacion de los pedidos
	function solautoriza(){
		$numero = $this->input->post('numero');
		$motivo = $this->input->post('motivo');

		$existe = $this->datasis->dameval('SELECT COUNT(*) FROM ariza WHERE numero ="'.$numero.'" AND modulo = "'.$this->mModulo.'"');

		if($existe == 0){
			$data = array(
				'modulo'  => $this->mModulo, 
				'numero'  => $numero,
				'us_soli' => $this->session->userdata('usuario'),
				'motivod' => $motivo,
				'estampa' => date('Y-m-d')
			);
	
			$this->db->insert('ariza', $data);
	
			echo json_encode('<h3>Solicitud de autorizacion enviada</h3>');
		}else{
			echo json_encode('<h3>Ya se creo una solicitud de autorizacion para este pedido</h3>');
		}
	}



	//******************************************************************
	// Para revisar la mercancia antes de despachar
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
					/* $mSQL = 'SELECT * FROM sinv WHERE codigo='.$dbcodigo.' OR barras='.$dbcodigo;
					$sinv = $this->datasis->damereg($mSQL);
 */
					$mSQL = "SELECT CONCAT('(',a.codigo,') ',descrip) descripmsj,a.* FROM sinv a WHERE codigo=".$dbcodigo.' OR barras='.$dbcodigo;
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
							//$product = $this->datasis->dameval("SELECT CONCAT('(',a.codigo,') ',descrip) FROM sinv a WHERE a.codigo=".$dbcodigo);
							$product = $sinv['descripmsj'];
							$mError .= 'Producto: '.$product.', no fue vendido en esta factura';
						}else{
							
							$mSQL = 'SELECT count(*) FROM itprepa WHERE numa="'.$sfac['numero'].'" AND codigoa='.$this->db->escape($sinv['codigo']);
							$hay  = $this->datasis->dameval($mSQL);
							/*
							$preparacion = $this->load->database('preparacion', TRUE);
							$hay = $preparacion->select('count(*) as hay')->
							from('itprepa')->
							where(['numa'=>$sfac['numero'],'codigoa'=>$sinv['codigo']])->
							get()->row_array(); */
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
									$mError .= 'Producto ya completo: '.$product;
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

		$this->load->view('view_prepa', $data);  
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
		/*
		$preparacion = $this->load->database('preparacion', TRUE);
		$query =  $preparacion->query('SELECT a.codigoa, b.barras, b.descrip, a.cana, a.canfac FROM itprepa a JOIN sinv b ON a.codigoa=b.codigo WHERE a.numa="'.$numero.'" ORDER BY a.cana DESC, b.descrip'); */
		$query = $this->db->query('SELECT a.codigoa, b.barras, b.descrip, a.cana, a.canfac FROM itprepa a JOIN sinv b ON a.codigoa=b.codigo WHERE a.numa="'.$numero.'" ORDER BY a.cana DESC, b.descrip');
		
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
				$this->db->query('UPDATE pfac SET prepara="P", fprepa=now() WHERE numero="'.$numero.'"');
			} else {
				$data["tabla"]  = '<h1>Revision concluida</h1>';  
				$data["tabla1"] = $salida1;  
				//Actualiza pfac
				$this->db->query('UPDATE pfac SET prepara="S" WHERE numero="'.$numero.'"');
			}
			$data['avance'] = '<div style="font-size:18pt;color:#1E90FF;text-align:center;"><b>AVANCE '.$porce.'%</b></div>';

		}		
		return $data;
	}

	//******************************************************************
	//Revisa si esta impresa la etiqueta
	function etiqueimpre(){
		$numero = $this->input->post("numero");
		$impreso = $this->datasis->damereg("SELECT imetiqueta,dbolsas FROM pfac WHERE numero='$numero'");
		$dbolsas = $impreso['dbolsas'];
		$impreso = $impreso['imetiqueta'];
		$dbnumero = $this->db->escape($numero);

		$tcestas = $this->datasis->dameval("SELECT COUNT(*) FROM cestasmov WHERE pedido =".$dbnumero);
		$dbolsas = ((!empty($dbolsas))? json_decode($dbolsas,TRUE):null);
		//echo $tcestas;
		if($impreso=="N"){
			//$sql = "UPDATE pfac SET imetiqueta='S' WHERE numero='$numero'";
			//$this->db->query($sql);
			
			echo json_encode( array('impreso' => $impreso, 'cestas' => $tcestas,'bolsas'=>$dbolsas));
		}else{
			if($this->datasis->sidapuede('PFACOTR','impeti')){
				echo json_encode( array('impreso' => $impreso, 'cestas' => $tcestas,'bolsas'=>$dbolsas));
			}else{
				echo json_encode( array('impreso' => 'NO', 'cestas' => $tcestas,'bolsas'=>$dbolsas));
			}
		}
	}


	//******************************************************************
	// Llena la tabla itprepa
	//
	function geneitprepa($numero){
		$dbnumero = $this->db->escape($numero);
		$pfac = $this->datasis->damereg('SELECT * FROM pfac WHERE numero='.$dbnumero);
		if ( empty($pfac) ) return false;

		/*
		$data = $this->db->query("SELECT 'F' tipoa, a.numa, a.codigoa, 0 cana, sum(a.cana+COALESCE(a.bonifica,0)) canfac, 
		    '".$this->session->userdata('usuario')."' usuario, 
			CURDATE() estampa, CURTIME() hora, '".$pfac['transac']."' transac, 
			".$pfac['id']." id_sfac, '' barra 
			FROM itpfac a
			WHERE numa='".$numero."'
			GROUP BY codigoa")->result_array();
		
		$preparacion = $this->load->database('preparacion', TRUE);
		$preparacion->set($data);
		$preparacion->insert('itprepa'); */
		
		
		$mSQL = "
		INSERT IGNORE INTO itprepa (tipoa, numa, codigoa, cana, canfac, usuario, estampa, hora,  transac, id_sfac, barra )
		SELECT  tipoa, numa, codigoa, cana, sum(canfac) canfac, usuario, estampa, hora, transac, id_sfac, barra 
		FROM (
			SELECT 'F' tipoa, a.numa, a.codigoa, 0 cana, sum(a.cana+COALESCE(a.bonifica,0)) canfac, 
				".$this->db->escape($this->session->userdata('usuario'))." usuario, 
				CURDATE() estampa, CURTIME() hora, '".$pfac['transac']."' transac, 
				".$pfac['id']." id_sfac, '' barra 
			FROM itpfac a
			WHERE numa='".$numero."'
			GROUP BY codigoa
		) meco
		GROUP BY codigoa 
		HAVING canfac > 0 ";
		$this->db->query($mSQL);
		return true;
	}

	//******************************************************************
	// Eficiencia del picking
	function picking(){
		$user=$this->session->userdata('usuario');
		$this->rapyd->load('dataform','datatable');
		$usuario   = trim($this->input->post('usuario'));
		$almaus = $this->datasis->dameval("SELECT almacen FROM usuario WHERE us_codigo='$user'");
		$pedido    = str_pad(intval($this->input->post('pedido')), 8, '0', STR_PAD_LEFT);
		$intervalo = intval($this->datasis->traevalor('PREPADIASPIQ','En preparacion recolectar pedidos desde numero de dias'));
		if ($intervalo <=0 ) $intervalo = 3;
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

		$out  = '
		<table style="border:1px solid;">
			<caption>Recolector/Picker</caption>
			<tr>
				<td colspan="2">'.form_open('ventas/prepa/picking').'</td>
			</tr><tr>
				<td align="right">Numero: </td>
				<td>'.form_input($fusuario).'</td>
			</tr><tr>
				<td align="right">Pedido: </td>
				<td>'.form_input($fpedido).'</td>
			</tr><tr>
				<td></td>
				<td>'.form_submit('btnsubmit','Enviar').form_close().'</td>
			</tr>
		</table>
		';
		$contenido = $out;

		$mSalida = '';
		if(!empty($usuario) && !empty($pedido)){
			$dbusuario = $this->db->escape($usuario);
			$nombre    = $this->datasis->dameval('SELECT nombre FROM pickers WHERE id='.$dbusuario);
			if (!empty($nombre)){
				$mSalida .= 'Nombre del Usuario: '.$nombre;
				$dbpedido = $this->db->escape($pedido);
				$pfac     = $this->datasis->damereg('SELECT numero, nombre, IF(piquero="",NULL,piquero) piquero, piqini, piqfin, timediff(piqfin, piqini) dife FROM pfac WHERE fecha>=ADDDATE(CURDATE(), INTERVAL -'.$intervalo.' DAY) AND numero='.$dbpedido);
				if (!empty($pfac)){
					$piquero = $this->datasis->dameval("SELECT nombre FROM pickers WHERE id='".$pfac['piquero']."'");
					$mSalida .= ' Pedido; '.$pfac['numero'].' '.$pfac['nombre'];
					// Busca si tiene abierto un picking
					$tiene = $this->datasis->dameval('SELECT COUNT(*) FROM pfac WHERE piqfin IS NULL AND piquero='.$dbusuario.' AND numero<>'.$dbpedido);
//					if ($tiene==0){
						// Busca si ya esta terminado
						if(!is_null($pfac['piquero'])  && $pfac['piqfin']>0) {
							$mSalida = "<p style='color:green;font-size:14pt;font-weight:bold;'>El pedido $pedido ya fue preparado por el piquero: $piquero tiempo demorado: {$pfac['dife']}</p>";
						} else {
							// Busca si ya esta iniciado
							if (!empty($pfac['piquero']) && $usuario!=$pfac['piquero']){
								$mSalida = "<p style='color:red;font-size:14pt;font-weight:bold;'>El pedido $pedido ya esta abierta por otro usuario: ({$pfac['piquero']})</p>";
							} else {
								// Actualiza el pedido con el usuario 
								if( $usuario == $pfac['piquero'] )
									$this->db->query('UPDATE pfac SET piqfin=now() WHERE numero='.$dbpedido);
								else
									$this->db->query('UPDATE pfac SET piquero='.$dbusuario.', piqini=now()  WHERE numero='.$dbpedido);
							}
						}
//					} else {
//						$mSalida = '<p style="color:red;font-size:14pt;font-weight:bold;">Ya tiene un pedido ABIERTO</p>';
//					}
				} else {
					$mSalida = 'No se consiguio el pedido '.$pedido;
				}
			} else {
				$mSalida = '<p style="color:red;font-size:14pt;font-weight:bold;">Usuario NO ENCONTRADO</p>';
			}
		}

		$sql = "
		SELECT a.*, b.id codigo, b.nombre, c.zona 
			FROM pfac a 
			LEFT JOIN pickers b ON a.piquero = b.id
			JOIN scli    c ON a.cod_cli = c.cliente
			WHERE piquero<>'' AND piqini>0 AND piqfin IS NULL";
			if($almaus<>''){
				$sql .=" AND a.almacen='$almaus'";
			}
		$sql .=" ORDER BY a.fecha DESC
		LIMIT 50
		";

		$query = $this->db->query($sql);

		$pedidos = '';
		if($query->num_rows()>0){
			$pedidos .= '
			<div style="height: 40rem;overflow: auto;">
			<table style="font-size:12pt;height:1rem;">
				<tr style="background:#BFBFBF;">
					<th>Almacen</th>
					<th>Recolector</th>
					<th>Pedido</th>
					<th>Hora</th>
					<th>Fecha</th>
					<th>Unidades</th>
				</tr>';

			foreach ($query->result() as $row){
				$estilo = '';
				$mSQL = '
					SELECT sum(cana+COALESCE(bonifica,0)) 
					FROM itpfac 
					WHERE numa="'.$row->numero.'"';

				$cana   = $this->datasis->dameval($mSQL);
				$pedidos .= '
				<tr '.$estilo.'>';

				if ($row->almacen == '0001'){
					$pedidos .= '
					<td style="text-align:center;background:#81FB72;">'.$row->almacen.'</td>';
				} else {
					$pedidos .= '
					<td style="text-align:center;background:#CDEBF5;">'.$row->almacen.'</td>';
				}

				$pedidos .= '
					<td style="text-align:left;">'.$row->nombre.' ('.$row->codigo.') </td>
					<td>'.$row->numero.'</td>
					<td>'.substr($row->piqini,10,10).'</td>
					<td>'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:right;">'.nformat($cana,0).'</td>
				</tr>';
			}
			$pedidos   .= '</table></div>';
		}

		$mSQL = '
			SELECT GROUP_CONCAT(DISTINCT almacen) almacenes 
			FROM pickers 
			WHERE activo="S"';
		$alma = $this->datasis->dameval($mSQL);
		$almacenes = explode(',',$alma);
		
		
		$query = $this->db->query('SELECT * FROM pickers WHERE activo="S" AND almacen="0001" ORDER BY almacen,nombre');
		$piqueros1 = '
		<div class="table_component" role="region" tabindex="0">';
		if($query->num_rows()>0){
			$piqueros1 .= '
				<table>
					<caption style="background:#81FB72;">Almacen <b>MATURIN</b></caption>
					<thead>
					<tr>
						<th>Numero</th>
						<th>Nombre</th>
						<th>Alma</th>
					</tr>
					</thead>
					<tbody>';

				foreach ($query->result() as $row){
					$estilo = '';
					$piqueros1 .= '
					<tr '.$estilo.'>
						<td>'.$row->id.'</td>
						<td>'.$row->nombre.'</td>
						<td style="text-align:center;background:#81FB72;">'.$row->almacen.'</td>
					</tr>';
				}

				$piqueros1   .= '
					</tbody>
				</table>
			</div>';
		}

		$query = $this->db->query('SELECT * FROM pickers WHERE activo="S" AND almacen="0002" ORDER BY almacen,nombre');
		$piqueros2 = '
		<div class="table_component" role="region" tabindex="0">';
		if($query->num_rows()>0){
			$piqueros2 .= '
			<table>
				<caption style="background:#CDEBF5;">Almacen <b>GUARENAS</b></caption>
				<thead>
				<tr>
					<th>Numero</th>
					<th>Nombre</th>
					<th>Alma</th>
				</tr>
				</thead>
				<tbody>';

			foreach ($query->result() as $row){
				$estilo = '';
				$piqueros2 .= '
				<tr '.$estilo.'>
					<td>'.$row->id.'</td>
					<td>'.$row->nombre.'</td>
					<td style="text-align:center;background:#CDEBF5;">'.$row->almacen.'</td>
				</tr>';
			}
			$piqueros2   .= '
				</tbody>
			</table>
		</div>';
			
		}

		$style = '
			<style>
			.table_component {overflow: auto;width: 100%;}
			.table_component table {
				border: 1px solid #dededf;
				table-layout: fixed;WILMER PINELA (37) 
				border-collapse: collapse;
				border-spacing: 1px;
				text-align: left;
				font-size: 12px;
			}
			.table_component caption {caption-side: top;text-align: center;font-size:14px;}
			.table_component th {
				border: 1px solid #dededf;
				background-color: #eceff1;
				color: #000000;
				padding: 3px;
			}
			.table_component td {
				border: 1px solid #dededf;
				background-color: #ffffff;
				color: #000000;
				padding: 3px;
			}
			</style>
		';

		$layout = 
		'<table style="width:100%;border-collapse:collapse;">
			<tr>
				<td>
					<table>
						<tr>
							<td colspan="2">'.$out.'</td>
						</tr><tr>
							<td valign="top">'.$piqueros1.'</td>
							<td valign="top">'.$piqueros2.'</td>
							
						</tr>
					</table>
				</td>
				<td valign="top">
					<table>
						<tr>
							<td>'.$mSalida.'</td>
						</tr><tr>
							<td valign="top">'.$pedidos.'</td>
						</tr>
					</table>
				<td>
				</td>
			</tr>
		</table>
		';

		$data['title']   = '<b style="font-size:16pt;">Preparacion de Pedidos</b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		//$data['content'] = $contenido;
		$data['style']   = $style;
		$data['bajo']    = $layout; //$mSalida;
		$data['head']    = script('jquery.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= styledi('estilos.css');
		$data['head']   .= $this->rapyd->get_head().$script;
		$data['head']   .= $script;
		$this->load->view('view_ventanas', $data);
	}

	//*************************************************************************************************
	//EFICIENCIA DEL EMBALADOR 
	function embalador(){
		$this->rapyd->load('dataform','datatable');
		$usuario   = $this->input->post('usuario');
		$pedido    = str_pad(intval($this->input->post('pedido')), 8, '0', STR_PAD_LEFT);
		$intervalo = intval($this->datasis->traevalor('PREPADIASPIQ','En preparacion recolectar pedidos desde numero de dias'));
		if ($intervalo <=0 ) $intervalo = 3;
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

		$out  = '
		<table style="border:1px solid;">
			<caption>Embalador/Despachador</caption>
			<tr>
				<td colspan="2">'.form_open('ventas/prepa/embalador').'</td>
			</tr><tr>
				<td align="right">Numero: </td>
				<td>'.form_input($fusuario).'</td>
			</tr><tr>
				<td align="right">Pedido: </td>
				<td>'.form_input($fpedido).'</td>
			</tr><tr>
				<td></td>
				<td>'.form_submit('btnsubmit','Enviar').form_close().'</td>
			</tr>
		</table>
		';
		$contenido = $out;

		$mSalida = '';
		if(!empty($usuario) && !empty($pedido)){
			$dbusuario = $this->db->escape($usuario);
			$nombre    = $this->datasis->dameval('SELECT nombre FROM pickers WHERE id='.$dbusuario);
			//print_r('SELECT nombre FROM pickers WHERE id='.$dbusuario);die();
			if (!empty($nombre)){
				$mSalida .= 'Nombre del Usuario: '.$nombre;
				$dbpedido = $this->db->escape($pedido);
				$pfac     = $this->datasis->damereg('SELECT numero, nombre, embalador, piqini, piqfin, timediff(piqfin, piqini) dife 
				FROM pfac WHERE fecha>=ADDDATE(CURDATE(), INTERVAL -'.$intervalo.' DAY) AND numero='.$dbpedido);
				if (!empty($pfac)){
					$mSalida .= ' Pedido; '.$pfac['numero'].' '.$pfac['nombre'];
						// Busca si ya esta terminado
						if (!empty($pfac['embalador'] && $usuario!=$pfac['embalador'])){
							$mSalida = '<p style="color:red;font-size:14pt;font-weight:bold;">El pedido '.$pedido.' ya esta abierto por otro usuario</p>';
						} else {
							$this->db->query('UPDATE pfac SET embalador='.$dbusuario.', hembala=now()  WHERE numero='.$dbpedido);
						}
				} else {
					$mSalida = 'No se consiguio el pedido ';
				}
			} else {
				$mSalida = '<p style="color:red;font-size:14pt;font-weight:bold;">Usuario NO ENCONTRADO</p>';
			}
		}

		$query = $this->db->query('
			SELECT a.*, b.id codigo, b.nombre, c.zona 
			FROM pfac a 
			LEFT JOIN pickers b ON a.embalador = b.id
			     JOIN scli    c ON a.cod_cli = c.cliente
			WHERE embalador<>"" AND WEEK(fecha)=WEEK(CURDATE())');

		$pedidos = '';
		if($query->num_rows()>0){
			$pedidos .= '
			<h1>Pedidos por embalar</h1>
				<div style="height: 40rem;overflow: auto;">
					<table style="font-size:12pt;">
						<tr style="background:#BFBFBF;">
							<th>Almacen</th>
							<th>Embalador</th>
							<th>Pedido</th>
							<th>Fecha Pedido</th>
							<th>Fecha embala</th>
							<th>Unidades</th>
						</tr>';

			foreach ($query->result() as $row){
				$estilo = '';
				$mSQL = '
					SELECT sum(cana+COALESCE(bonifica,0)) 
					FROM itpfac 
					WHERE numa="'.$row->numero.'"';

				$cana   = $this->datasis->dameval($mSQL);
				$pedidos .= '
				<tr '.$estilo.'>';

				if ($row->almacen == '0001'){
					$pedidos .= '
					<td style="text-align:center;background:#81FB72;">'.$row->almacen.'</td>';
				} else {
					$pedidos .= '
					<td style="text-align:center;background:#CDEBF5;">'.$row->almacen.'</td>';
				}

				$pedidos .= '
					<td style="text-align:left;">'.$row->nombre.' ('.$row->codigo.') </td>
					<td>'.$row->numero.'</td>
					<td>'.dbdate_to_human($row->fecha).'</td>
					<td>'.$row->hembala.'</td>
					<td>'.substr($row->embalador,10,10).'</td>
					<td style="text-align:right;">'.nformat($cana,0).'</td>
				</tr>';
			}
			$pedidos   .= '</div></table>';
		}

		$mSQL = '
			SELECT GROUP_CONCAT(DISTINCT almacen) almacenes 
			FROM pickers 
			WHERE activo="S"';
		$alma = $this->datasis->dameval($mSQL);
		$almacenes = explode(',',$alma);
		
		
		$query = $this->db->query('SELECT * FROM pickers WHERE activo="S" AND almacen="0001" ORDER BY almacen,nombre');
		$piqueros1 = '
		<div class="table_component" role="region" tabindex="0">';
		if($query->num_rows()>0){
			$piqueros1 .= '
				<table>
					<caption style="background:#81FB72;">Almacen <b>MATURIN</b></caption>
					<thead>
					<tr>
						<th>Numero</th>
						<th>Nombre</th>
						<th>Alma</th>
					</tr>
					</thead>
					<tbody>';

				foreach ($query->result() as $row){
					$estilo = '';
					$piqueros1 .= '
					<tr '.$estilo.'>
						<td>'.$row->id.'</td>
						<td>'.$row->nombre.'</td>
						<td style="text-align:center;background:#81FB72;">'.$row->almacen.'</td>
					</tr>';
				}
				$piqueros1   .= '
					</tbody>
				</table>
			</div>';
		}

		$query = $this->db->query('SELECT * FROM pickers WHERE activo="S" AND almacen="0002" ORDER BY almacen,nombre');
		$piqueros2 = '
		<div class="table_component" role="region" tabindex="0">';
		if($query->num_rows()>0){
			$piqueros2 .= '
			<table>
				<caption style="background:#CDEBF5;">Almacen <b>GUARENAS</b></caption>
				<thead>
				<tr>
					<th>Numero</th>
					<th>Nombre</th>
					<th>Alma</th>
				</tr>
				</thead>
				<tbody>';

			foreach ($query->result() as $row){
				$estilo = '';
				$piqueros2 .= '
				<tr '.$estilo.'>
					<td>'.$row->id.'</td>
					<td>'.$row->nombre.'</td>
					<td style="text-align:center;background:#CDEBF5;">'.$row->almacen.'</td>
				</tr>';
			}
			$piqueros2   .= '
				</tbody>
			</table>
		</div>';
			
		}

		$style = '
			<style>
			.table_component {overflow: auto;width: 100%;}
			.table_component table {
				border: 1px solid #dededf;
				table-layout: fixed;
				border-collapse: collapse;
				border-spacing: 1px;
				text-align: left;
				font-size: 12px;
			}
			.table_component caption {caption-side: top;text-align: center;font-size:14px;}
			.table_component th {
				border: 1px solid #dededf;
				background-color: #eceff1;
				color: #000000;
				padding: 3px;
			}
			.table_component td {
				border: 1px solid #dededf;
				background-color: #ffffff;
				color: #000000;
				padding: 3px;
			}
			</style>
		';

		$layout = 
		'<table style="width:100%;border-collapse:collapse;">
			<tr>
				<td>
					<table>
						<tr>
							<td colspan="2">'.$out.'</td>
						</tr><tr>
							<td valign="top">'.$piqueros1.'</td>
							<td valign="top">'.$piqueros2.'</td>
							
						</tr>
					</table>
				</td>
				<td valign="top">
					<table>
						<tr>
							<td>'.$mSalida.'</td>
						</tr><tr>
							<td valign="top">'.$pedidos.'</td>
						</tr>
					</table>
				<td>
				</td>
			</tr>
		</table>
		';

		$data['title']   = '<b style="font-size:16pt;">Preparacion de Pedidos</b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		//$data['content'] = $contenido;
		$data['style']   = $style;
		$data['bajo']    = $layout; //$mSalida;
		$data['head']    = script('jquery.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= styledi('estilos.css');
		$data['head']   .= $this->rapyd->get_head().$script;
		$data['head']   .= $script;
		$this->load->view('view_ventanas', $data);
	}

	function sacarecolector(){
		$salida='';
		$query = $this->db->query('SELECT * FROM pickers WHERE activo="S" AND almacen="0001" ORDER BY almacen,nombre');
		if($query->num_rows()>0){
				foreach ($query->result() as $row){
					$barra = $this->genebarra($row->id,2);
					$salida .= '
						<div class="etiqueta" style=" margin-top:50px;border: 2px solid #ccc; padding: 20px; width: 300px; box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);">
							<div class="logo" style="text-align: center; margin-bottom: 15px;">
								<img src="' . site_url('assets/images/InsuamincaLogo.png') . '" alt="Logo de la Empresa" style="max-width: 100px; height: auto;">
							</div>
							<div class="datos" style="text-align: left;">
								<h2 style="text-align: center; margin-bottom: 10px;">'.$row->nombre.'</h2>
								<div style="width:100%;display:flex;">
									<div style="width:50%;">
										<p style="margin: 5px 0;"><strong>Cédula:</strong> <span id="cedula">'.$row->cedula.'</span></p>
										<p style="margin: 5px 0;"><strong>Almacén:</strong> <span id="almacen">'.$row->almacen.'</span></p>
									</div>
									<div style="width:50%;margin-left: 10px;">
										'.$barra.'
									</div>
								</div>

							</div>
						</div>
					';
				}
		}
		echo $salida;
	}

	function genebarra($codigo,$densidad=2,$alto=30){
		$this->load->library('rapyd');
		$this->load->library('barcode');
		$this->load->library('jsmin');
		$this->load->library('svggraf');
		$this->load->library('cidompdf');
		$this->load->plugin('numletra');
		$this->load->helper('string');
		// This will output the barcode as HTML output to display in the browser
		$generator = new Picqer\Barcode\BarcodeGeneratorHTML();
		return $generator->getBarcode($codigo, $generator::TYPE_CODE_128,$densidad,$alto);
	}

	//******************************************************************
	// Instalar
	function instalar(){
		if(!$this->db->table_exists('itprepa')){
			$mSQL='
				CREATE TABLE itprepa (
						tipoa    CHAR(1)       NULL DEFAULT NULL,
						numa     VARCHAR(8)    NULL DEFAULT NULL,
						codigoa  CHAR(15)      NULL DEFAULT NULL,
						lote     VARCHAR(12)   NULL DEFAULT NULL COMMENT "Lotes probable",
						cana     DECIMAL(12,3) NULL DEFAULT NULL,
						canfac   DECIMAL(12,3) NULL DEFAULT NULL,
						usuario  VARCHAR(12)   NULL DEFAULT NULL,
						estampa  DATE          NULL DEFAULT NULL,
						hora     VARCHAR(8)    NULL DEFAULT NULL,
						transac  VARCHAR(8)    NULL DEFAULT NULL,
						id_sfac  INT(11)       NULL DEFAULT NULL,
						barra    VARCHAR(15)   NULL DEFAULT NULL COMMENT "Cod de barras",
						id       INT(11)       UNSIGNED NOT NULL AUTO_INCREMENT,
					PRIMARY KEY   (id),
					INDEX numero  (tipoa, numa),
					INDEX codigo  (codigoa),
					INDEX transac (transac),
					INDEX sfac    (id_sfac)
				)
				ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('itprepa_fallas')){
			$mSQL='
				CREATE TABLE itprepa_fallas (
						tipoa    CHAR(1)       NULL DEFAULT NULL,
						numa     VARCHAR(8)    NULL DEFAULT NULL,
						codigoa  CHAR(15)      NULL DEFAULT NULL,
						lote     VARCHAR(12)   NULL DEFAULT NULL COMMENT "Lotes probable",
						cana     DECIMAL(12,3) NULL DEFAULT NULL,
						canfac   DECIMAL(12,3) NULL DEFAULT NULL,
						usuario  VARCHAR(12)   NULL DEFAULT NULL,
						estampa  DATE          NULL DEFAULT NULL,
						hora     VARCHAR(8)    NULL DEFAULT NULL,
						transac  VARCHAR(8)    NULL DEFAULT NULL,
						id_sfac  INT(11)       NULL DEFAULT NULL,
						barra    VARCHAR(15)   NULL DEFAULT NULL COMMENT "Cod de barras",
						id       INT(11)       UNSIGNED NOT NULL AUTO_INCREMENT,
					PRIMARY KEY   (id),
					INDEX numero  (tipoa, numa),
					INDEX codigo  (codigoa),
					INDEX transac (transac),
					INDEX sfac    (id_sfac)
				)
				ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('cestas')){
			$mSQL='
			CREATE TABLE cestas (
				id     INT(11) NOT NULL AUTO_INCREMENT,
				codigo VARCHAR(10) NULL DEFAULT NULL,
				tipo   VARCHAR(50) NULL DEFAULT NULL,
				color  VARCHAR(20) NULL DEFAULT NULL,
				estado VARCHAR(1) NULL DEFAULT NULL COMMENT "Estado fisico de la cesta (disponible,entregada,mantenimiento,retirada)",
				PRIMARY KEY (id)
				UNIQUE INDEX indcodigo (codigo)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('cestasmov')){
			$mSQL='
			CREATE TABLE cestasmov (
				id        INT(11) NOT NULL AUTO_INCREMENT,
				cesta     VARCHAR(10) NULL DEFAULT NULL,
				pedido    VARCHAR(15) NULL DEFAULT NULL,
				fdespacho DATE NULL DEFAULT NULL,
				frecibido DATE NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)
			ENGINE=MyISAM;';
			$this->db->query($mSQL);
		}

		$this->datasis->creaentmenus('PFACOTR', 'bprepa', 'Cambiar Bultos', 'Permiso para cambiar bultos mas de una vez' );


		$itcampos=$this->db->list_fields('itprepa');
		if(!in_array('lote', $itcampos)) $this->db->query("ALTER TABLE itprepa ADD COLUMN lote VARCHAR(12) NULL DEFAULT NULL COMMENT 'Lote'  AFTER codigoa");

		$itcampos=$this->db->list_fields('pfac');
		if(!in_array('preparador', $itcampos)) $this->db->query("ALTER TABLE pfac ADD COLUMN preparador INT(11) NULL DEFAULT NULL COMMENT 'Preparador de Pedidos'");
		if(!in_array('errores',    $itcampos)) $this->db->query("ALTER TABLE pfac ADD COLUMN errores    INT(11) NULL DEFAULT NULL COMMENT 'Preparador de Pedidos'");
		if(!in_array('dbolsas',    $itcampos)) $this->db->query("ALTER TABLE pfac ADD COLUMN dbolsas    text NULL DEFAULT NULL COMMENT 'json de las bolsas'");

		if(!in_array('bactuali',   $itcampos)) $this->db->query("ALTER TABLE pfac ADD COLUMN bactuali   TINYINT(1) NULL DEFAULT 0 COMMENT 'Si se actualizo la cant de bultos'");
		if(!in_array('cactuali',   $itcampos)) $this->db->query("ALTER TABLE pfac ADD COLUMN cactuali   TINYINT(1) NULL DEFAULT 0 COMMENT 'Si se actualizo la cant de cestas'");
		if(!in_array('bolsactuali',   $itcampos)) $this->db->query("ALTER TABLE pfac ADD COLUMN bolsactuali   TINYINT(1) NULL DEFAULT 0 COMMENT 'Si se actualizo la cant de cestas'");
		if(!in_array('bolsas',     $itcampos)) $this->db->query('ALTER TABLE pfac ADD COLUMN bolsas INT(10) NULL DEFAULT "0" AFTER bultos');

	}
}
