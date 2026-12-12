<?php
class Frontdesk extends Controller
{
	var $rack   = array();
	var $fechai;

	function Frontdesk(){
		parent::Controller();
		$this->fechai = date('Ymd');
		$this->load->library('rapyd');
		//$this->load->database('hotel',TRUE);
	}

	function index(){
		redirect("hospitalidad/frontdesk/fdpanel");
	}

	function fdpanel(){
		if ( $this->uri->segment($this->uri->total_segments()) != 'fpanel' ){
			$desde = intval($this->uri->segment($this->uri->total_segments()));
			$this->fechai = $desde;
		} else
			$desde = 0;

		$this->pinta($desde);
	}

	//******************************************************************
	// Crea Arreglo
	function arreglo( $desde ){
		if ( $desde == 0) 
			$ini = 0;
		else
			$ini = $this->datasis->dameval("SELECT DATEDIFF(".$desde.",CURDATE()) ");

		$mSQL = "SELECT 
			DATE_ADD( curdate(), INTERVAL ${ini}      DAY) + 0 d0,
			DATE_ADD( curdate(), INTERVAL ${ini} +  1 DAY) + 0 d1,
			DATE_ADD( curdate(), INTERVAL ${ini} +  2 DAY) + 0 d2,
			DATE_ADD( curdate(), INTERVAL ${ini} +  3 DAY) + 0 d3,
			DATE_ADD( curdate(), INTERVAL ${ini} +  4 DAY) + 0 d4,
			DATE_ADD( curdate(), INTERVAL ${ini} +  5 DAY) + 0 d5,
			DATE_ADD( curdate(), INTERVAL ${ini} +  6 DAY) + 0 d6,
			DATE_ADD( curdate(), INTERVAL ${ini} +  7 DAY) + 0 d7,
			DATE_ADD( curdate(), INTERVAL ${ini} +  8 DAY) + 0 d8,
			DATE_ADD( curdate(), INTERVAL ${ini} +  9 DAY) + 0 d9,
			DATE_ADD( curdate(), INTERVAL ${ini} + 10 DAY) + 0 d10,
			DATE_ADD( curdate(), INTERVAL ${ini} + 11 DAY) + 0 d11,
			DATE_ADD( curdate(), INTERVAL ${ini} + 12 DAY) + 0 d12,
			DATE_ADD( curdate(), INTERVAL ${ini} + 13 DAY) + 0 d13,
			DATE_ADD( curdate(), INTERVAL ${ini} + 14 DAY) + 0 d14,
			DATE_ADD( curdate(), INTERVAL ${ini} + 15 DAY) + 0 d15,
			DATE_ADD( curdate(), INTERVAL ${ini} + 16 DAY) + 0 d16,
			DATE_ADD( curdate(), INTERVAL ${ini} + 17 DAY) + 0 d17,
			DATE_ADD( curdate(), INTERVAL ${ini} + 18 DAY) + 0 d18,
			DATE_ADD( curdate(), INTERVAL ${ini} + 19 DAY) + 0 d19
		";

		memowrite('Ini='.$ini.' desde='.$desde.' sql='.$mSQL);
		
		$marreglo = array();
		$marreglo['fechas'] = $this->datasis->damereg($mSQL);
		$mSQL = "SELECT habit, status FROM habi ORDER BY habit";
		$cursor = $this->db->query($mSQL);
		foreach( $cursor->result() as $row ){
			for ($i = 0; $i <= 19; $i++ ){
				if ( $row->status == 'B') 
					$marreglo[$row->habit]['d'.$i] = array('estado'=>'BB', 'enlace'=>'', 'id'=>0, 'id2'=>0);
				else
					$marreglo[$row->habit]['d'.$i] = array('estado'=>'DD', 'enlace'=>'', 'id'=>0, 'id2'=>0);
			}
		}

		// Coloca el status
		$mSQL = '
		SELECT a.fecha_in+0 fecha_in, a.fecha_ou+0 fecha_ou, a.habit, a.checkin+0 checkin, a.confirma, b.status, b.ocupada, a.id 
		FROM hres a 
		JOIN habi b ON a.habit=b.habit 
		WHERE  fecha_in <= '.$marreglo['fechas']['d19'].' AND fecha_ou >= '.$marreglo['fechas']['d0'].' AND checkout < fecha_in 
		ORDER BY a.habit, a.fecha_in ';
		$ocupa = $this->db->query($mSQL);
		foreach( $ocupa->result() as $row ){
			$mFECHAI   = $marreglo['fechas']['d0'];
			$mFECHAF   = $marreglo['fechas']['d19'];
			
			$mFECHA_IN = $row->fecha_in;
			$mFECHA_OU = $row->fecha_ou;
			$mHABIT    = $row->habit;
			$mSTATUS   = $row->status;
			$mOCUPADA  = $row->ocupada;
			$mCHECKIN  = $row->checkin;
			$mID       = $row->id;
		
			// ESTA DENTRO DEL RANGO
			if ( $mFECHA_IN < $mFECHAI )
				$mDIA =  $mFECHAI;
			else
				$mDIA = $mFECHA_IN;
			$i = 0;
			foreach( $marreglo['fechas'] AS $dias ){
				if( $dias == $mFECHA_IN ){      // Entrada
					if($marreglo[$mHABIT]['d'.$i]['estado'] == 'DD'){
						if( !empty($mCHECKIN) ){ 
							$marreglo[$mHABIT]['d'.$i]['estado'] = 'EO';  // Entrada Ocupada
							$marreglo[$mHABIT]['d'.$i]['id'] = $mID;
						}else{
							$marreglo[$mHABIT]['d'.$i]['estado'] = 'EE';  // Entrada Reservada
							$marreglo[$mHABIT]['d'.$i]['id'] = $mID;
						}
					} else {
						if( !empty($mCHECKIN) ){
							$marreglo[$mHABIT]['d'.$i]['estado'] = 'SE';  // Entrada Salida 
							$marreglo[$mHABIT]['d'.$i]['id2'] = $mID;
						}else {
							$marreglo[$mHABIT]['d'.$i]['estado'] = 'SE';  // Entrada Salida
							$marreglo[$mHABIT]['d'.$i]['id2'] = $mID;
						}
					}
					//$marreglo[$mHABIT]['d'.$i]['id'] = $mID;
				} elseif( $dias > $mFECHA_IN ){
					if ( $dias == $mFECHA_OU ){  // Salida
						if($marreglo[$mHABIT]['d'.$i]['estado'] == 'EE'){
							$marreglo[$mHABIT]['d'.$i]['estado'] = 'SE';
							$marreglo[$mHABIT]['d'.$i]['id2'] = $mID;
						}else{
							if( !empty($mCHECKIN) ){
								$marreglo[$mHABIT]['d'.$i]['estado'] = 'SO';
								$marreglo[$mHABIT]['d'.$i]['id'] = $mID;
							}else{
								$marreglo[$mHABIT]['d'.$i]['estado'] = 'SS';
								$marreglo[$mHABIT]['d'.$i]['id'] = $mID;
							}
						}
					} elseif ( $dias < $mFECHA_OU) {
						if( !empty($mCHECKIN) ){
							$marreglo[$mHABIT]['d'.$i]['estado'] = 'OO';
							$marreglo[$mHABIT]['d'.$i]['id'] = $mID;
						} else {
							if ($row->confirma == 'S' ){
								$marreglo[$mHABIT]['d'.$i]['estado'] = 'RD';
								$marreglo[$mHABIT]['d'.$i]['id'] = $mID;
							}else{
								$marreglo[$mHABIT]['d'.$i]['estado'] = 'RR';
								$marreglo[$mHABIT]['d'.$i]['id'] = $mID;
							}
						}
					}
				}
				if($marreglo[$mHABIT]['d'.$i]['estado'] == 'DD'){
					$marreglo[$mHABIT]['d'.$i]['id'] = 0;
					$marreglo[$mHABIT]['d'.$i]['id2'] = 0;
				}

				$i++;
			}
		}
		$this->rack = $marreglo;
		return $marreglo;
		
	}

	//******************************************************************
	// Genera Rack
	function genera(){
		$marreglo = $this->arreglo( $this->fechai  );
//print_r($marreglo);
//die();

		$panel  = '<table class="cell-border hover" id="track" width="100%">';
		$panel .= '<thead>';
		$panel .= '<tr><th align="center">H/F</th>';

		//Coloca la primera fila
		$fechas =array();
		$i = 1;
		foreach( $this->rack['fechas'] AS $dias ){
			$panel .= '<th align="center">'.substr($dias,6,2).'-'.substr($dias,4,2).'</th>';
			$fechas[$i] = $dias;
			$i++;
		}
		$panel .= '</tr>';
		$panel .= '</thead><tbody>';

		$mSQL = "SELECT habit, CONCAT(habit, MID(tipo,1,1), if(estado='SUCIA','*',' ')) habita, status FROM habi ORDER BY habit";
		$cursor = $this->db->query($mSQL);
		foreach( $cursor->result() as $row ){
			$panel .= '<tr>';
			$panel .= '<td>'.$row->habita.'</td>';
			$i = 1;

			$mTD = '<td style="background:#F0F0F0;">';
			$mBB = '<td style="background:#BF0000;">'.image('list-remove.png').'</td>';


			foreach( $this->rack[$row->habit] AS $cuartos ){
				$mID  = $cuartos['id'];
				$mDD  = '<td style="background:#FFFFFF;"><a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Agregar una Reservacion">'.image('DD.png','Disponible').'</a></td>';
				$mSD  = $mTD.'<a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz clic para Agregar una Reservaacion">'.image('SD.png','Reservar').'</a></td>';

				$mRD  = $mTD.'<a href="javascript:menures(\'' .$mID.'\');" title="Opciones de Reservaciones">'.image('RD.png','Reservada y Confirmada').'</a></td>';
				$mRR  = $mTD.'<a href="javascript:menures(\'' .$mID.'\');" title="Opciones de Reservaciones">'.image('RR.png','Reservada').'</a></td>';
				$mOO  = $mTD.'<a href="javascript:menuhues(\''.$mID.'\');" title="Opciones del Huesped">'.image('OO.png','Ocupada').'</a></td>';

				$mEE  = $mTD.'<a href="javascript:checkin(\''.$mID.'\');" title="Hacer el Check In">'.image('EE.png','Entrada').'</a></td>';
				$mEO  = $mTD.'<a href="javascript:menuhues(\''.$mID.'\');" title="Opciones del Huesped">'.image('EE.png','Entrada').'</a></td>';
				$mSS  = $mTD.'<a href="javascript:menures(\''.$mID.'\');" title="Opciones del Huesped">'.image('SS.png','Salida Sucia').'</a>';
				$mSE  = $mTD.'<a href="javascript:menures(\''.$mID.'\');" title="Opciones del Huesped">'.image('SS.png','Salida Sucia').'</a>';
				$mSE .=      '<a href="javascript:menures(\''.$mID.'\');" title="Haz clic para Agregar una Reservaacion">'.image('EE.png','Entrada').'</a></td>';
				$mSO  = $mTD.'<a href="javascript:menuhues(\''.$mID.'\');" title="Hacer el Check In">'.image('SS.png','Salida Sucia').'</a><a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz clic para Agregar una Reservaacion">'.image('SD.png','Reservar').'</a></td>';

				if ( $cuartos['estado'] == 'BB' )
					$panel .= $mBB;
				elseif ( $cuartos['estado'] == 'RD' )
					$panel .= '<td style="background:#F0F0F0;"><a href="javascript:menures(\''.$cuartos['id'].'\');" title="Hacer el Check In">'.image('RD.png','Reservada y Confirmada').'</a></td>';
				elseif ( $cuartos['estado'] == 'EE' )
					$panel .= '<td style="background:#F0F0F0;"><a href="javascript:checkin(\''.$cuartos['id'].'\');" title="Hacer el Check In">'.image('EE.png','Entrada').'</a></td>';
				elseif ( $cuartos['estado'] == 'EO' )
					$panel .= '<td style="background:#F0F0F0;"><a href="javascript:menuhues(\''.$cuartos['id'].'\');" title="Opciones del Huesped">'.image('EE.png','Entrada').'</a></td>';
				elseif ( $cuartos['estado'] == 'SS' )
					$panel .= '<td style="background:#F0F0F0;"><a href="javascript:menures(\''.$cuartos['id'].'\');" title="Opciones del Huesped">'.image('SS.png','Salida Sucia').'</a><a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz clic para Agregar una Reservacion">'.image('SD.png','Reservar').'</a></td>';
				elseif ( $cuartos['estado'] == 'SE' )
					$panel .= '<td style="background:#F0F0F0;"><a href="javascript:menures(\''.$cuartos['id'].'\');" title="Opciones del Huesped">'.image('SS.png','Salida Sucia').'</a><a href="javascript:menures(\''.$cuartos['id2'].'\');" title="Haz clic para Agregar una Reservacion">'.image('EE.png','Entrada').'</a></td>';
				elseif ( $cuartos['estado'] == 'SO' )
					$panel .= '<td style="background:#F0F0F0;"><a href="javascript:menuhues(\''.$cuartos['id'].'\');" title="Hacer el Check In">'.image('SS.png','Salida Sucia').'</a><a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz clic para Agregar una Reservaacion">'.image('SD.png','Reservar').'</a></td>';
				elseif ( $cuartos['estado'] == 'RR' )
					$panel .= '<td style="background:#F0F0F0;"><a href="javascript:menures(\''.$cuartos['id'].'\');" title="Hacer el Check In">'.image('RR.png','Reservada').'</a></td>';
				elseif ( $cuartos['estado'] == 'OO' )
					$panel .= '<td style="background:#F9F0F9;"><a href="javascript:menuhues(\''.$cuartos['id'].'\');" title="Opciones del Huesped">'.image('OO.png','Ocupada').'</a></td>';
				elseif ( $cuartos['estado'] == 'DD' )
					$panel .= '<td style="background:#FFFFFF;"><a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz clic para Agregar una Reservaacion">'.image('DD.png','Disponible').'</a></td>';
				else
					$panel .= '<td align="center">'.$cuartos['estado'].'</td>';
				$i++;
			}
			$panel .= '</tr>';
		}
		$panel .= '</tbody></table>';
		return $panel;
	}

	//******************************************************************
	// Actualizar por AJAX
	function refresca(){
		echo $this->genera();
	}

	//******************************************************************
	// Genera Menu Izquierdo de Rack
	function genelista(){
		$mdia = dbdate_to_human($this->datasis->dameval("SELECT max(fecha) fecha FROM diario "));

		$lista  = '<table>';
		$lista .= '<tr><td>Fecha del Rack</td></tr>';
		$lista .= '<tr><td><input class="input" type="text" id="mdesde" name="mdesde" value="'.dbdate_to_human($this->fechai).'" size="10" /></td></tr>';
		$lista .= '<tr><td><button style="width:100px;" onclick="mueve()">Actualizar</button></td></tr>';
		//$lista .= '<tr><td>Habitacion</td>td></tr>';
		//$lista .= '<tr><td><input class="input" type="text" id="mhabit" name="mhabit" value="" size="6" /></td></tr>';
		$lista .= '<input type="hidden" id="mid" name="mid" value="" />';

		$lista .= '</table>';
		$lista .= '<table>';
		$lista .= '<tr><th><h2>OPCIONES</h2></th></tr>';
		$lista .= '<tr><td><button style="width:100px;" onclick="cargodiario()">Cargo Diario, fin de dia '.$mdia.'</button></td></tr>';
		$lista .= '<tr><td><button style="width:100px;">Listados y Reportes</button></td></tr>';
		//$lista .= '<tr><td><button style="width:100px;">Crear Cliente</button></td></tr>';
		$lista .= '<tr><td><button style="width:100px;">Ingreso lista de status de habitaciones</button></td></tr>';
		$lista .= '<tr><td><button style="width:100px;">Cierre de Cajero</button></td></tr>';
		$lista .= '<tr><td><button style="width:100px;" onclick="refresca()">Refrescar Rack</button></td></tr>';

		$lista .= '</table>';

		$lista .= '
		<script>
			$("#mdesde").datepicker({dateFormat:"dd/mm/yy"});
		</script>';
		return $lista;
		
	}

	//******************************************************************
	// Envia el arreglo a la salida
	function pinta(){
		$data['lista']   = $this->genelista();
		$data['content'] = $this->genera();
		$data['title']   = '<h1>RECEPCION</h1>';
		//$data['rack'] = $this->rack;
		$this->load->view('view_frontdesk', $data);
	}

	//******************************************************************
	// Menu de Huespedes
	function menuhues($id = 0){
		$dbid = $this->db->escape($id);
		$form = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$dbid);
		
		$content = "
		<table width='100%' style='border: 1px solid #FAFAFA;'>
			<tr>
				<td colspan='8' style='border:1px solid grey;font-size:12pt;text-align:center;font-weight:bold;background:#CFCFCF;color:#395D77;'>DATOS DE LA HABITACION</td>
			</tr>
			<tr>
				<td >Ingreso</td>
				<td  style='font-size:14pt;'>".dbdate_to_human($form['fecha_in'])."</td>
				<td >Salida</td>
				<td  style='font-size:14pt;'>".dbdate_to_human($form['fecha_ou'])."</td>
				<td >Habitacion</td>
				<td  style='font-size:14pt;'>".$form['habit']."</td>
				<td >Confirmado</td>
				<td >".$form['confirma']."</td>
			</tr>
		</table>

		<table width='100%' style='border: 1px solid #FAFAFA;'>
			<tr>
				<td colspan='6' 
					style='
						border:1px solid grey;
						font-size:12pt;
						text-align:center;
						font-weight:bold;
						background:#CFCFCF;
						color:#395D77;'>
				DATOS DEL HUESPED
				</td>
			</tr>
			<tr>
				<td>Cedula</td>
				<td>".$form['cedula']."</td>
				<td>Nacionalidad</td>
				<td>".$form['nacional']."</td>
				<td>Visa</td>
				<td>".$form['visa']."</td>
			</tr>
			<tr>
				<td>Nombre</td>
				<td>".$form['nombre']."</td>
				<td>Telefono</td>
				<td>".$form['telefono']."</td>
				<td>Edad</td>
				<td>".$form['edad']."</td>
			</tr>
			<tr>
				<td>Apellido</td>
				<td>".$form['apellido']."</td>
				<td>Email</td>
				<td>".$form['email']."</td>
				<td>Civil</td>
				<td>".$form['civil']."</td>
			</tr>
		
			<tr>
				<td>Proceden</td>
				<td>".$form['proceden']."</td>
				<td>Profesion</td>
				<td>".$form['profesion']."</td>
				<td>Tipoh</td>
				<td>".$form['tipoh']."</td>
			</tr>
			<tr>
				<td>Destino</td>
				<td>".$form['destino']."</td>
				<td>Motivo</td>
				<td>".$form['motivo']."</td>
				<td>Comision</td>
				<td>".$form['comision']."</td>
			</tr>
			<tr>
				<td>Transporte</td>
				<td>".$form['transpor']."</td>
				<td>Equipaje</td>
				<td>".$form['equipaje']."</td>
				<td>Vehiculo</td>
				<td>".$form['vehiculo']."</td>
			</tr>
		</table>


		<table width='100%' style='border: 1px solid #FAFAFA;'>
		<tr>
			<td>
				<table width='100%' style='border: 1px solid #FAFAFA;'>
					<tr>
						<td>Direccion</td>
					</tr><tr>
						<td>".$form['dire1']."</td>
					</tr>
				</table>
			</td><td>
				<table width='100%' style='border: 1px solid #FAFAFA;'>
					<tr>
						<td><a href='#' onclick='tarifa(".$form['id'].")'>Tarifa</a></td>
						<td><a >".$form['tarifa']."</td>
					</tr><tr>
						<td>Limite</td>
						<td>".$form['limite']."</td>
					</tr><tr>
						<td>Formap</td>
						<td>".$form['formap']."</td>
					</tr>
				</table>
			</td><td>
				<table width='100%' style='border: 1px solid #FAFAFA;'>
					<tr>
						<td>Imptur</td>
						<td>".$form['imptur']."</td>
					</tr><tr>
						<td>Acompa</td>
						<td>".$form['acompa']."</td>
					</tr>
				</table>
			</td>
		</tr>
		</table>

		<table width='100%'>
			<tr>
				<td colspan='4' >Asociar huesped a la cuenta del cliente:</td>
			</tr>
			<tr>
				<td>Cliente</td>
				<td>".$form['cod_cli']."</td>
				<td>Nombre</td>
				<td>".$form['nom_cli']."</td>
				<td>Paga</td>
				<td>".$form['clipaga']."</td>
			</tr>
		</table>
		<br>
		<table width='100%' style='border:1px solid grey;'>
			<tr>
				<td rowspan='2'>OBSERVACIONES</td>
				<td>".$form['observa1']."</td>
			</tr>
		</table>
		
		
		<table width='100%' style='border:1px solid grey;'>
			<tr>
				<td colspan='5' style='border:1px solid grey;font-size:12pt;text-align:center;font-weight:bold;background:#CFCFCF;color:#395D77;'>PERSONAS QUE VIENEN CON EL HUESPED</td>
			</tr>
			<tr>
				<td>Cedula</td>
				<td>Nombre</td>
				<td>Apellido</td>
				<td>Nacionalidad</td>
				<td>Visa</td>
			</tr>
			<tr>
				<td>".$form['acoc1']."</td>
				<td>".$form['acon1']."</td>
				<td>".$form['acoa1']."</td>
				<td>".$form['acoi1']."</td>
				<td>".$form['acov1']."</td>
			</tr>
			<tr>
				<td>".$form['acoc2']."</td>
				<td>".$form['acon2']."</td>
				<td>".$form['acoa2']."</td>
				<td>".$form['acoi2']."</td>
				<td>".$form['acov2']."</td>
			</tr>
			<tr>
				<td>".$form['acoc3']."</td>
				<td>".$form['acon3']."</td>
				<td>".$form['acoa3']."</td>
				<td>".$form['acoi3']."</td>
				<td>".$form['acov3']."</td>
			</tr>
			<tr>
				<td>".$form['acoc4']."</td>
				<td>".$form['acon4']."</td>
				<td>".$form['acoa4']."</td>
				<td>".$form['acoi4']."</td>
				<td>".$form['acov4']."</td>
			</tr>
			<tr>
				<td>".$form['acoc5']."</td>
				<td>".$form['acon5']."</td>
				<td>".$form['acoa5']."</td>
				<td>".$form['acoi5']."</td>
				<td>".$form['acov5']."</td>
			</tr>
		</table>


		<table width='100%' style='border:1px solid grey;'>
			<tr>
				<td colspan='2' style='border:1px solid grey;font-size:12pt;text-align:center;font-weight:bold;background:#CFCFCF;color:#395D77;'>CARGOS FIJOS</td>
				<td colspan='2' style='border:1px solid grey;font-size:12pt;text-align:center;font-weight:bold;background:#CFCFCF;color:#395D77;'>CARGOS FIJOS</td>
			</tr>
			<tr>
				<td  >Cargo</td>
				<td  >Monto</td>
				<td  >Cargo</td>
				<td  >Monto</td>
			</tr>
			<tr>
				<td  >1 ".$form['codigo1']."</td>
				<td  >".$form['precio1']."</td>
				<td  >2 ".$form['codigo2']."</td>
				<td  >".$form['precio2']."</td>
			</tr>
			<tr>
				<td  >3 ".$form['codigo3']."</td>
				<td  >".$form['precio3']."</td>
				<td  >4 ".$form['codigo4']."</td>
				<td  >".$form['precio4']."</td>
			</tr>
		</table>
		";
		$menusup = '
		<ul>
		<li><a class="active" href="'.site_url('hospitalidad/frontdesk').'">Regresar</a></li>
		<li><a href="#" onclick="anticipo(\''.$form['localiza'].'\')">Anticipo</a></li>
		<li><a href="#" onclick="ncredito(\''.$form['localiza'].'\')">Nota de Credito</a></li>
		<li><a href="#" onclick="cargo(\''.$form['localiza'].'\')">Cargos</a></li>
		<li><a href="#" onclick="editarr(\''.$form['localiza'].'\')">Editar</a></li>
		<li><a href="#" onclick="checkout(\''.$form['id'].'\')">Check Out</a></li>
		<li><a href="#">Imprimir</a></li>
		<li><a href="#">Cerrar/Facturar</a></li>
		</ul>
		';

//		<li><a href="#" onclick="reintegro(\''.$form['localiza'].'\')">Reintegro</a></li>


		$data['hresid']  = $id; 
		$data['menusup'] = $menusup; 
		$data['detalle'] = $this->genedetalle($form['localiza']);

		$data['lista']   = ''; //$this->genelista();
		$data['content'] = $content;
		$data['title']   = '<h1>MENU DE HUSPEDES</h1>';
		$this->load->view('view_menuhotel', $data);
	
	}

	//******************************************************************
	// Menu de Reservados
	function menures($id = 0){
		if ( $id == 0){
			echo 'Error id en 0, intente de nuevo';
			return false;
		}
		$dbid = $this->db->escape($id);
		$form = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$dbid);
		if ( substr($form['checkin'],0,4) > 0 ){
			redirect("hospitalidad/frontdesk/menuhues/".$id);
			return false;
		}
//die(substr($form['checkin'],0,4));
		$content = "
		<div width='300' style='border:1px solid black;'>
		<table  width='100%' style='border: 1px solid #FAFAFA;'>
			<tr>
				<td colspan='8' style='border:1px solid grey;font-size:12pt;text-align:center;font-weight:bold;background:#CFCFCF;color:#395D77;'>DATOS DE LA HABITACION</td>
			</tr>
			<tr>
				<td >Ingreso</td>
				<td  style='font-size:14pt;'>".dbdate_to_human($form['fecha_in'])."</td>
				<td >Salida</td>
				<td  style='font-size:14pt;'>".dbdate_to_human($form['fecha_ou'])."</td>
				<td >Habitacion</td>
				<td  style='font-size:14pt;'>".$form['habit']."</td>
				<td >Confirmado</td>
				<td >".$form['confirma']."</td>
			</tr>
		</table>
		<table width='100%' style='border: 1px solid #FAFAFA;'>
			<tr>
				<td colspan='6' 
					style='
						border:1px solid grey;
						font-size:12pt;
						text-align:center;
						font-weight:bold;
						background:#CFCFCF;
						color:#395D77;'>
				DATOS DEL HUESPED
				</td>
			</tr>
			<tr>
				<td>Cedula</td>
				<td>".$form['cedula']."</td>
				<td>Nacionalidad</td>
				<td>".$form['nacional']."</td>
				<td>Visa</td>
				<td>".$form['visa']."</td>
			</tr>
			<tr>
				<td>Nombre</td>
				<td>".$form['nombre']."</td>
				<td>Telefono</td>
				<td>".$form['telefono']."</td>
				<td>Edad</td>
				<td>".$form['edad']."</td>
			</tr>
			<tr>
				<td>Apellido</td>
				<td>".$form['apellido']."</td>
				<td>Email</td>
				<td>".$form['email']."</td>
				<td>Civil</td>
				<td>".$form['civil']."</td>
			</tr>
			<tr>
				<td>Proceden</td>
				<td>".$form['proceden']."</td>
				<td>Profesion</td>
				<td>".$form['profesion']."</td>
				<td>Tipoh</td>
				<td>".$form['tipoh']."</td>
			</tr>
			<tr>
				<td>Destino</td>
				<td>".$form['destino']."</td>
				<td>Motivo</td>
				<td>".$form['motivo']."</td>
				<td>Comision</td>
				<td>".$form['comision']."</td>
			</tr>
			<tr>
				<td>Transporte</td>
				<td>".$form['transpor']."</td>
				<td>Equipaje</td>
				<td>".$form['equipaje']."</td>
				<td>Vehiculo</td>
				<td>".$form['vehiculo']."</td>
			</tr>
		</table>
		<table width='100%' style='border: 1px solid #FAFAFA;'>
		<tr>
			<td>
				<table width='100%' style='border: 1px solid #FAFAFA;'>
					<tr>
						<td>Direccion</td>
					</tr><tr>
						<td>".$form['dire1']."</td>
					</tr>
				</table>
			</td><td>
				<table width='100%' style='border: 1px solid #FAFAFA;'>
					<tr>
						<td>Tarifa</td>
						<td>".$form['tarifa']."</td>
					</tr><tr>
						<td>Limite</td>
						<td>".$form['limite']."</td>
					</tr><tr>
						<td>Formap</td>
						<td>".$form['formap']."</td>
					</tr>
				</table>
			</td><td>
				<table width='100%' style='border: 1px solid #FAFAFA;'>
					<tr>
						<td>Imptur</td>
						<td>".$form['imptur']."</td>
					</tr><tr>
						<td>Acompa</td>
						<td>".$form['acompa']."</td>
					</tr>
				</table>
			</td>
		</tr>
		</table>
		<table width='100%'>
			<tr>
				<td colspan='4' >Asociar huesped a la cuenta del cliente:</td>
			</tr>
			<tr>
				<td>Cliente</td>
				<td>".$form['cod_cli']."</td>
				<td>Nombre</td>
				<td>".$form['nom_cli']."</td>
				<td>Paga</td>
				<td>".$form['clipaga']."</td>
			</tr>
		</table>
		<br>
		<table width='100%' style='border:1px solid grey;'>
			<tr>
				<td rowspan='2'>OBSERVACIONES</td>
				<td>".$form['observa1']."</td>
			</tr>
		</table>
		</div>
		";

		$menusup = '
		<ul>
		<li><a class="active" href="'.site_url('hospitalidad/frontdesk').'">Regresar</a></li>
		<li><a href="#" onclick="anticipo(\''.$form['localiza'].'\')">Anticipo</a></li>
		<li><a href="#" onclick="ncredito(\''.$form['localiza'].'\')">Nota de Credito</a></li>
		<li><a href="#" onclick="cargo(\''.$form['localiza'].'\')">Cargos</a></li>
		<li><a href="#" onclick="reintegro(\''.$form['localiza'].'\')">Reintegro</a></li>
		<li><a href="#" onclick="confirma(\''.$form['localiza'].'\')">Confirmar</a></li>
		<li><a href="#" onclick="editarr(\''.$form['localiza'].'\')">Editar</a></li>
		<li><a href="#" onclick="checkin(\''.$form['id'].'\')">Check In</a></li>
		<li><a href="#">Imprimir</a></li>
		<li><a href="#">Cerrar/Facturar</a></li>
		</ul>
		';

		$data['hresid']  = $id; 
		$data['menusup'] = $menusup; 
		$data['detalle'] = $this->genedetalle($form['localiza']);
		$data['lista']   = ''; //$this->genelista();
		$data['content'] = $content;
		$data['title']   = '<h1>MENU DE RESERVADO</h1>';
		$this->load->view('view_menuhotel', $data);
	
	}

	//******************************************************************
	// Genera Menu Izquierdo de Reservaciones
	function genedetalle($localiza){
		$items = $this->datasis->dameareg('SELECT * FROM hcon WHERE numa='.$this->db->escape($localiza));
		$detalle  = '<table id="detalle">';
		$detalle .= '			<tr>
				<td colspan="5" style="border:1px solid grey;font-size:12pt;text-align:center;font-weight:bold;background:#CFCFCF;color:#395D77;">ESTADO DE CUENTA</td>
			</tr>';

		$detalle .= '<tr><th>Codigo</th>';
		$detalle .= '<th>Fecha</th>';
		$detalle .= '<th>Referencia</th>';
		$detalle .= '<th>Descripcion</th>';
		$detalle .= '<th>Monto</th></tr>';
		$total    = 0;
		foreach ( $items AS $deta ){
			$detalle .= '<tr><td>'.$deta['codigoa'].'</td>';
			$detalle .= '<td>'.$deta['fecha'].  '</td>';
			$detalle .= '<td>'.$deta['refe'].   '</td>';
			$detalle .= '<td>'.$deta['desca'].  '</td>';
			$detalle .= '<td align="right">'.nformat($deta['tota']).'</td></tr>';
			$total += $deta['tota'];
		}
		$detalle .= '<tr><td colspan="4">Total</td>';
		$detalle .= '<td align="right">'.nformat($total).'</td>';
		$detalle .= '</table>';
		return $detalle;
	}

	//******************************************************************
	// Genera Menu Izquierdo de Reservaciones
	function genelistar(){
		$lista  = '<table>';
		$lista .= '<tr><tr>Fecha</tr></tr>';
		$lista .= '<tr><div id="dfecha"></div></tr>';
		$lista .= '<tr>Habitacion</tr>';
		$lista .= '<tr><div id="dhabi"></div></tr>';
		$lista .= '</table>';
		$lista .= '<table>';
		$lista .= '<tr><th><h2>OPCIONES</h2></th></tr>';
		$lista .= '<tr><td><button style="width:100px;" onclick="cargodiario()">Cargo Diario, fin de dia</button></td></tr>';
		$lista .= '<tr><td><button style="width:100px;">Listados y Reportes</button></td></tr>';
		//$lista .= '<tr><td><button style="width:100px;">Crear Cliente</button></td></tr>';
		$lista .= '<tr><td><button style="width:100px;">Ingreso lista de status de habitaciones</button></td></tr>';
		$lista .= '<tr><td><button style="width:100px;">Cierre de Cajero</button></td></tr>';
		$lista .= '<tr><td><button style="width:100px;" onclick="refresca()">Refrescar Rack</button></td></tr>';

		$lista .= '</table>';
		return $lista;
		
	}



}
?>
