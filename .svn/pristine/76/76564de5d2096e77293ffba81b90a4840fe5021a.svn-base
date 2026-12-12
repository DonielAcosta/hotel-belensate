<?php
class Frontdesk extends Controller{
	var $mModulo = 'FRONTDESK';
	var $titp    = 'FRONTDESK';
	var $tits    = 'FRONTDESK';
	var $url     = 'hospitalidad/frontdesk/';
	var $tdias   = 20;
	var $tancho  = 1050;
	var $talto   = 600;

	var $rack      = array();
	var $fechai;
	var $asumeigtf = '';
	var $eurodolar = 'N';
	var $monemas   = 'USD';

	function __construct(){
		parent::__construct();
		$this->fechai = date('Ymd');
		$this->load->library('rapyd');
		$asumeigtf = trim($this->datasis->traevalor('ASUMEIGTF','ASUME LA EMPRESA EL PAGO DE IGTF S/n'));
		$this->monemas    = 'USD';
		$this->eurodolar  = $this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');
		if ($this->eurodolar=='S') $this->monemas = 'EUR';
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'815','titulo'=>'Frontdesk','mensaje'=>'Frontdesk','panel'=>'GESTION','ejecutar'=>'hospitalidad/frontdesk','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>1300,'alto'=>650));
		$this->datasis->modintramenu( 1300, 650, substr($this->url,0,-1) );
		$desde = $this->datasis->dameval('SELECT MAX(fecha)+0 FROM diario');
		redirect("hospitalidad/frontdesk/fdpanel/".$desde.'/-');
	}

	//******************************************************************
	//
	function fdpanel($desde,$tarifa){
		$this->pinta($desde,$tarifa);
	}

	//******************************************************************
	// Crea Arreglo
	function arreglo( $desde ){

		if ( $desde == 0) 
			$desde = $this->datasis->dameval('SELECT MAX(fecha) FROM diario');

		$ini = $this->datasis->dameval("SELECT DATEDIFF(".$desde.",CURDATE()) ");

		$dhasta = $this->tdias-1;

		$mSQL = "SELECT ";
		for ( $i=0; $i<$dhasta; $i++){
			$mSQL .= "DATE_ADD( curdate(), INTERVAL ${ini} + ${i} DAY) + 0 d${i},";
		}
		$mSQL .= "DATE_ADD( curdate(), INTERVAL ${ini} + ${i} DAY) + 0 d${i}";
		
		$marreglo           = array();
		$marreglo['fechas'] = $this->datasis->damereg($mSQL);
		
		$mSQL   = "SELECT habit, status FROM habi ORDER BY habit";
		$cursor = $this->db->query($mSQL);
		foreach( $cursor->result() as $row ){
			for ($i = 0; $i <= $dhasta; $i++ ){
				if ( $row->status == 'B') 
					$marreglo[$row->habit]['d'.$i] = array('estado'=>'BB', 'enlace'=>'', 'id'=>0, 'id2'=>0);
				else
					$marreglo[$row->habit]['d'.$i] = array('estado'=>'DD', 'enlace'=>'', 'id'=>0, 'id2'=>0);
			}
		}

		// Coloca el status
		$mSQL = '
		SELECT a.localiza, a.fecha_in+0 fecha_in, a.fecha_ou+0 fecha_ou, a.habit, a.checkin+0 checkin, a.confirma, b.status, b.ocupada, a.id 
		FROM hres a 
		JOIN habi b ON a.habit=b.habit 
		WHERE  fecha_in <= '.$marreglo['fechas']['d'.$dhasta].' AND fecha_ou >= '.$marreglo['fechas']['d0'].' AND checkout < fecha_in 
		ORDER BY a.habit, a.fecha_in ';
		$ocupa = $this->db->query($mSQL);
		foreach( $ocupa->result() as $row ){
			$mFECHAI   = $marreglo['fechas']['d0'];
			$mFECHAF   = $marreglo['fechas']['d'.$dhasta];
			
			$mLOCALIZA = $row->localiza;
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
							$marreglo[$mHABIT]['d'.$i]['estado'] = 'SE';  // Salida Entrada el mismo dia
							$marreglo[$mHABIT]['d'.$i]['id2'] = $mID;
						}else {
							$marreglo[$mHABIT]['d'.$i]['estado'] = 'SE';  // Salida Entrada el mismo dia
							$marreglo[$mHABIT]['d'.$i]['id2'] = $mID;
						}
					}
					if (substr($mLOCALIZA,0,1)=='M'){
						$marreglo[$mHABIT]['d'.$i]['estado'] = 'MM';
						$marreglo[$mHABIT]['d'.$i]['id'] = $mID;
					}

				} elseif( $dias > $mFECHA_IN ){
					if ( $dias == $mFECHA_OU ){  // Salida
						if($marreglo[$mHABIT]['d'.$i]['estado'] == 'EE'){
							$marreglo[$mHABIT]['d'.$i]['estado'] = 'SE';
							$marreglo[$mHABIT]['d'.$i]['id2']    = $mID;
						}else{
							if( !empty($mCHECKIN) ){
								$marreglo[$mHABIT]['d'.$i]['estado'] = 'SO';
								$marreglo[$mHABIT]['d'.$i]['id']     = $mID;
							}else{
								$marreglo[$mHABIT]['d'.$i]['estado'] = 'SS';
								$marreglo[$mHABIT]['d'.$i]['id']     = $mID;
							}
							if (substr($mLOCALIZA,0,1)=='M'){
								$marreglo[$mHABIT]['d'.$i]['estado'] = 'MM';
								$marreglo[$mHABIT]['d'.$i]['id']     = $mID;
							}
						}
					} elseif ( $dias < $mFECHA_OU) {
						if( !empty($mCHECKIN && substr($mLOCALIZA,0,1)!='M') ){
							$marreglo[$mHABIT]['d'.$i]['estado'] = 'OO';
							$marreglo[$mHABIT]['d'.$i]['id']     = $mID;
						} else {
							if ($row->confirma == 'S' ){
								$marreglo[$mHABIT]['d'.$i]['estado'] = 'RD';
								$marreglo[$mHABIT]['d'.$i]['id']     = $mID;
							}else{
								$marreglo[$mHABIT]['d'.$i]['estado'] = 'RR';
								$marreglo[$mHABIT]['d'.$i]['id']     = $mID;
							}
							if (substr($mLOCALIZA,0,1)=='M'){
								$marreglo[$mHABIT]['d'.$i]['estado'] = 'MM';
								$marreglo[$mHABIT]['d'.$i]['id']     = $mID;
							}
						}
					}
				}
				if( $marreglo[$mHABIT]['d'.$i]['estado'] == 'DD'){
					$marreglo[$mHABIT]['d'.$i]['id'] = 0;
					$marreglo[$mHABIT]['d'.$i]['id2'] = 0;
				}
				$i++;
			}
		}
		$this->rack = $marreglo;
		//print_r($marreglo);die();
		return $marreglo;
		
	}

	//******************************************************************
	// Genera Rack
	function generap($desde){
		$tarifa  = $this->input->post('tarifa');
		$tipo    = $this->input->post('tipo');
		$estatus = $this->input->post('estatus');
		$busca   = $this->input->post('busca');
		if (empty($tarifa))  $tarifa  = '-';
		if (empty($tipo))    $tipo    = '-';
		if (empty($estatus)) $estatus = '-';
		echo $this->_genera($desde, $tarifa, $tipo, $estatus, $busca);
	}

	//******************************************************************
	// Genera Rack
	function genera($desde, $tarifa='-', $tipo='-',$estatus='-', $busca=''){
		return $this->_genera($desde, $tarifa, $tipo, $estatus, $busca);
	}

	//******************************************************************
	// Genera Rack
	function _genera($desde='', $tarifa='-', $tipo='-', $estatus='-', $busca=''){
		if (!empty($desde)){
			$this->fechai = $desde;
		}
		$fturno  = $this->datasis->dameval('SELECT DATE_FORMAT(MAX(fecha),"%Y%m%d") mdia FROM diario'); 

		$marreglo = $this->arreglo( $this->fechai  );

		$panel  = '<table class="cell-border hover" id="track" style="width:100%;font-size:11px;">';
		$panel .= '<thead>';
		$panel .= '<tr><th style="text-align:center;font-weight:bold;">Hab/Fecha</th>';

		//Aplica la busqueda
		if(!empty($busca)){
			$mSQL = '
			SELECT GROUP_CONCAT(habit) habits 
			FROM hres 
			WHERE 
			(
				habit    LIKE "%'.$busca.'%" OR 
				cedula   LIKE "%'.$busca.'%" OR 
				nombre   LIKE "%'.$busca.'%" OR
				apellido LIKE "%'.$busca.'%" OR
				localiza LIKE "%'.$busca.'%" OR
				master   LIKE "%'.$busca.'%"
			)  AND checkout=0
			';
			$cri      = $this->datasis->dameval($mSQL);
			$buscacri = explode(',', $cri );
		}
		
		//Coloca la primera fila
		$fechas = array();
		$i      = 1;
		foreach( $this->rack['fechas'] AS $dias ){
			$panel     .= '<th align="center">'.substr($dias,6,2).'-'.substr($dias,4,2).'</th>';
			$fechas[$i] = $dias;
			$i++;
		}
		$panel .= '</tr>';
		$panel .= '</thead><tbody>';

		$mSQL = "
		SELECT a.habit, CONCAT(a.habit, ' ', a.tipo, if(a.estado='S','*',' ')) habita, MID(a.estado,1,1) estado, a.status, a.ocupada 
		FROM habi a 
		LEFT JOIN hres b ON a.habit=b.habit AND MID(b.localiza,1,1)='M' 
		WHERE a.habit=a.habit ";
		if ($tarifa <> '-')   $mSQL .= " AND a.tarifa  = '${tarifa}' AND a.comodin='N' ";
		if ($tipo   <> '-')   $mSQL .= " AND a.tipo    = '${tipo}'   AND a.comodin='N' ";
		if ($estatus == 'OO') $mSQL .= " AND a.ocupada = 'S'         AND a.comodin='N' AND b.localiza IS NULL";
		if ($estatus == 'DD') $mSQL .= " AND a.ocupada = 'N'         AND a.comodin='N' AND b.localiza IS NULL";
		$mSQL .= " ORDER BY habit ";

		$cursor = $this->db->query($mSQL);
		foreach( $cursor->result() as $row ){
			// Mantenimiento
/*			if ( $estatus == 'OO' ){
				if (substr($this->rack[$row->habit]['d0']['estado'],0,1) <> 'S')
					continue;
			}
*/
			// Salida
			if (substr($estatus,0,1) == 'S')
				if (substr($this->rack[$row->habit]['d0']['estado'],0,1) <> 'S')
					continue;

			// Entrada
			if (substr($estatus,1,1) == 'E' ) 
				if (substr($this->rack[$row->habit]['d0']['estado'],1,1) <> 'E') 
					continue;
			
			// Reservada
			if (substr($estatus,0,1) == 'R' ) 
				if (substr($this->rack[$row->habit]['d0']['estado'],0,1) <> 'R') 
					continue;

			// Disponible
			if ( $estatus == 'DD' ) 
				if ($this->rack[$row->habit]['d0']['estado'] <> 'DD') 
					continue;

			// Busca
			if ( !empty($busca) )
				if(array_search($row->habit, $buscacri) === false )
					continue;

			$msucia  = '<a href="javascript:limpiaha(\''.$row->habit.'\');" title="Haz clic para limpiar">'.$row->habita.'</a>';
			$mlimpia = $row->habita;

			$fondo = $this->hcolor($row->habit);

			$panel .= '<tr>';

			$activaal = $this->datasis->traevalor('HAMALLAVES','Activar modulo de ama de llaves');
			if ($activaal == 'N'){
				if ($row->estado=='S')
					$panel .= '<td style="background:'.$fondo.';font-weight:bold;">'.$msucia.'</td>';
				else
					$panel .= '<td style="background:'.$fondo.';font-weight:bold;">'.$mlimpia.'</td>';
			} else
				$panel .=     '<td style="background:'.$fondo.';font-weight:bold;">'.$mlimpia.'</td>';
			
			$i = 1;

			$mTD = '<td style="background:#F0F0F0;">';
			$mBB = '<td style="background:#BF0000;">'.image('list-remove.png').'</td>';
			$mMM = '<td style="background:#BF0000;">'.image('repara.png').'</td>';

			foreach( $this->rack[$row->habit] AS $cuartos ){
				$mID  = $cuartos['id'];
				$mID2 = $cuartos['id2'];

				$nombre  = $this->datasis->dameval('SELECT CONCAT(MID(localiza,2,7)," ",cedula," ",nombre," ",apellido," ",observa1) nombre FROM hres WHERE id='.$mID);
				$nombre2 = $this->datasis->dameval('SELECT CONCAT(MID(localiza,2,7)," ",cedula," ",nombre," ",apellido," ",observa1) nombre FROM hres WHERE id='.$mID2);

				// Diferencia Walkin
				//die($fechas[$i].' == '.$fturno.' || '.$fechas[$i].'  '.date('Ymd'));

				if($fechas[$i] == $fturno || $fechas[$i]==date('Ymd')){
					$mDD  = '<td style="background:#FFFFFF;"><a href="javascript:walkin(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Agregar una Reservacion">'.image('DD.png','Disponible').'</a></td>';
					//die($fechas[$i].'=='.$fturno.' || '.$fechas[$i].'=='.date('Ymd'));
				}else{
					$mDD  = '<td style="background:#FFFFFF;"><a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Agregar una Reservacion">'.image('DD.png','Disponible').'</a></td>';
				}

				$mSD  = $mTD.'<a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz clic para Agregar una Reservacion">'.image('SD.png','Reservar').'</a></td>';

				$mRD  = $mTD.'<a href="javascript:menures(\'' .$mID.'\');" title="Opciones de Reservaciones">'.image('RD.png','Reservada y Confirmada ').'</a></td>';
				$mRR  = $mTD.'<a href="javascript:menures(\'' .$mID.'\');" title="Opciones de Reservaciones">'.image('RR.png','Reservada ').'</a></td>';
				$mOO  = $mTD.'<a href="javascript:menuhues(\''.$mID.'\');" title="Opciones del Huesped"     >'.image('OO.png','Ocupada ').'</a></td>';

				$mEE  = $mTD.'<a href="javascript:checkin(\''. $mID.'\');" title="Hacer el Check In"   >'.image('EE.png','Entrada ').'</a></td>';
				$mEO  = $mTD.'<a href="javascript:menuhues(\''.$mID.'\');" title="Opciones del Huesped">'.image('EE.png','Entrada ').'</a></td>';
				$mSS  = $mTD.'<a href="javascript:menures(\''. $mID.'\');" title="Opciones del Huesped">'.image('SS.png','Salida Sucia ').'</a>';

				$mSE  = $mTD.'<a href="javascript:menures(\''. $mID.'\');" title="Opciones del Huesped">'.image('SS.png','Salida Sucia ').'</a>';
				$mSE .=      '<a href="javascript:menures(\''. $mID.'\');" title="Haz doble clic para Agregar una Reservacion">'.image('EE.png','Entrada ').'</a></td>';
				$mSO  = $mTD.'<a href="javascript:menuhues(\''.$mID.'\');" title="Hacer el Check In"   >'.image('SS.png','Salida Sucia ').'</a><a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz clic para Agregar una Reservacion">'.image('SD.png','Reservar ').'</a></td>';

				if ( $cuartos['estado'] == 'BB' )
					$panel .= $mBB;
				elseif ( $cuartos['estado'] == 'MM' )
					$panel .= '<td style="background:#FFB400;">'.image('MA.png',$nombre).'</td>';
				elseif ( $cuartos['estado'] == 'RD' )
					$panel .= '<td style="background:#A2F3A2;"><a href="javascript:menures(\''.$cuartos['id'].'\');" title="Hacer el Check In">'.image('RD.png','Reservada y Confirmada '.$nombre).'</a></td>';
				elseif ( $cuartos['estado'] == 'EE' )
					$panel .= '<td style="background:#F0F0F0;"><a href="javascript:menures(\''.$cuartos['id'].'\');" title="Hacer el Check In">'.image('EE.png','Entrada '.$nombre).'</a></td>';
				elseif ( $cuartos['estado'] == 'EO' )
					$panel .= '<td style="background:#F0F0A0;"><a href="javascript:menuhues(\''.$cuartos['id'].'\');" title="Opciones del Huesped">'.image('EE.png','Entrada '.$nombre).'</a></td>';
				elseif ( $cuartos['estado'] == 'SS' )
					$panel .= '<td style="background:#F0F0F0;"><a href="javascript:menures(\''.$cuartos['id'].'\');" title="Opciones del Huesped">'.image('SS.png','Salida Sucia '.$nombre).'</a><a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz clic para Agregar una Reservacion">'.image('SD.png','Reservar').'</a></td>';
				elseif ( $cuartos['estado'] == 'SE' )
					$panel .= '<td style="background:#F0F0F0;"><a href="javascript:menuhues(\''.$cuartos['id'].'\');" title="Opciones del Huesped">'.image('SS.png','Salida Sucia '.$nombre).'</a><a href="javascript:menures(\''.$cuartos['id2'].'\');" title="Haz clic para Agregar una Reservacion">'.image('EE.png','Entrada '.$nombre2).'</a></td>';
				elseif ( $cuartos['estado'] == 'SO' )
					$panel .= '<td style="background:#F0F0A0;"><a href="javascript:menuhues(\''.$cuartos['id'].'\');" title="Hacer el Check In">'.image('SS.png','Salida Sucia '.$nombre).'</a><a href="javascript:reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz clic para Agregar una Reservacion">'.image('SD.png','Reservar').'</a></td>';
				elseif ( $cuartos['estado'] == 'RR' )
					$panel .= '<td  id="target" style="background:#F9B6F4;"><a href="javascript:menures(\''.$cuartos['id'].'\');" title="Hacer el Check In">'.image('RR.png','Reservada '.$nombre).'</a></td>';
				elseif ( $cuartos['estado'] == 'OO' )
					$panel .= '<td style="background:#F9F0A9;"><a href="javascript:menuhues(\''.$cuartos['id'].'\');" title="Opciones del Huesped">'.image('OO.png','Ocupada '.$nombre).'</a>*</td>';
				elseif ( $cuartos['estado'] == 'DD' ){
					if($fechas[$i] == $fturno || $fechas[$i]==date('Ymd')){
						$mDD  = '<td style="background:#FFFFFF;text-align:center;" ondblclick="walkin(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz doble clic para Agregar un Walkin o una Reservacion"> </td>';
					}else{
						$mDD  = '<td style="background:#FFFFFF;text-align:center;" ondblclick="reservar(\''.$row->habit.'\',\''.$fechas[$i].'\');" title="Haz doble clic para Agregar una Reservacion"> </td>';
					}
					$panel .= $mDD;
				}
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
	// Codigo de Colores
	//
	//	Defecto       = #BFFCCF   Verde
	//	Ocupada Sucia = #FEB809   Ocre
	//	Ocupada Libre = #FFFF00   Amarillo
	//	Limpia        = #FA343E   Rojo
	//	Bloqueada     = #FE3737   Rojo
	//  Reservada     = #F9B6F4   Morado
	//  R.Garantizada = #A2F3A2   Verde
	function hcolor($habit){
		$mSQL = '
		SELECT habit, status, estado, ocupada 
		FROM habi 
		WHERE habit="'.$habit.'"';
		
		$habi  = $this->datasis->damereg($mSQL);
		$fondo = '#BFFCCF';
		if ($habi['estado']=='S') {   // Sucia 
			if ($habi['ocupada']=='S')
				$fondo = '#FEB809';
			else
				$fondo = '#FFFF00';
		}else{  // Limpia
			if ($habi['ocupada']=='S')
				$fondo = '#FA343E';
		}
		if ($habi['status'] == 'B') $fondo = '#FE3737';
		return $fondo;
	}

	//******************************************************************
	// Tabla de colores
	function tablacol(){
/*
			<tr></tr>
				<td style='background:#FA343E;'>Limpia</td>
 */

		$salida = "
		<table style='width:100%;border-collapse: collapse;'>
			<caption>LEYENDA</Caption>
			<tr>
				<td style='background:#BFFCCF;'>Habitacion Disponible</td>
			<tr></tr>
				<td style='background:#FEB809;'>Habitacion Ocupada Sucia</td>
			<tr></tr>
				<td style='background:#FFFF00;'>Habitacion Sucia</td>
			<tr></tr>
				<td style='background:#FE3737;'>Habitacion Bloqueada</td>
			<tr></tr>
				<td style='background:#F9B6F4;'>Reservacion </td>
			<tr></tr>
				<td style='background:#A2F3A2;'>Reservacion Garantizada</td>
			</tr>
		</table>
		";
		return $salida;
	}

	//******************************************************************
	// Actualizar por AJAX
	function refresca(){
		echo $this->genera();
	}

	//******************************************************************
	// Genera Menu Izquierdo de Rack
	function genelista($desde,$tarifa){
		$mdia   = dbdate_to_human($this->datasis->dameval("SELECT max(fecha) fecha FROM diario "));
		$mdolar = nformat($this->datasis->tasafechaeu('','oficial'));
		if ($this->fechai == 0) $this->fechai = date('Ymd');
		if ($desde > 0) $this->fechai = $desde;

		$mSQL = 'SELECT a.codigo, concat(a.codigo, " Precio: ", format(a.precio,2)) desca FROM prec a ORDER BY codigo ';
		$tari = $this->datasis->llenaopciones($mSQL, true, 'mtari','width:200px;', array($tarifa), 'S', 'Tarifas');
		$tari = str_replace('"',"'",$tari);

		$aestatus = array( 
			'EE' => 'Entradas',
			'SS' => 'Sucias',
			'SO' => 'Salidas',
			'BB' => 'Bloqueadas',
			'OO' => 'Ocupadas',
			'DD' => 'Disponibles'
		);

		$estatus = $this->datasis->llenaopsel($aestatus, true, 'mestatus','width:200px;','Estatus');
		$estatus = str_replace('"',"'",$estatus);

		$mSQL = 'SELECT tipo, concat(tipo, " ", descrip) desca FROM thab a ORDER BY tipo ';
		$tipo = $this->datasis->llenaopciones($mSQL, true, 'mtipo','width:200px;', array($tarifa), 'S', 'Tipos');
	
		$tipo = str_replace('"',"'",$tipo);
		
		$lista  = ' 
		<table style="background:#1E90FF;width:100%;border:1px solid grey;">
			<tr>
				<th colspan="2" style="background:#35312A;text-align:center;color:white;font-size:16px;"><center>CRITERIOS</center></th>
			</tr><tr>
				<td colspan="2" style="text-align:center;font-size:14pt;">Fecha: <input class="input" type="text" id="mdesde" name="mdesde" value="'.dbdate_to_human($this->fechai).'" size="8" /></td>
			</tr><tr>
				<td colspan="2" align="center">'.$tari.'</td>
			</tr><tr>
				<td colspan="2" align="center">'.$tipo.'</td>
			</tr><tr>
				<td colspan="2" align="center">'.$estatus.'</td>
			</tr><tr>
				<td colspan="2" align="center">'.img(array('src'=>'images/buscar.png','height'=>20,'alt'=>'Buscar','title'=>'Buscar','border'=>'0')).' <input class="input" type="text" id="mbusca" name="mbusca" value="" maxlengh="50" size="14"></td>
			</tr><tr>
				<td><button style="width:100%;" onclick="mueve()">Aplicar </button></td>
				<td><button style="width:100%;" onclick="limpia()">Limpiar</button></td>
			</tr>
		</table>
		<input type="hidden" id="mid" name="mid" value="" />
		';


		$lista .= '
		<table width="100%">
			<tr>
				<th style="background:#2A446C;text-align:center;color:white;font-size:16px;"><center>OPCIONES</center></th>
			</tr><tr>
				<td><button style="width:100%;font-size:16px;" onclick="novedades()">'.img(array('src' =>"images/editar.png", 'height' => 20, 'alt'=>'Libro de eventos', 'title' => 'Libro de eventos', 'border'=>'0')).'<b>Novedades</b></button></td>
			</tr><tr>
				<td><button style="width:100%;font-size:16px;" onclick="listados()">'.img(array('src' =>"images/reportes.gif", 'height' => 20, 'alt'=>'Listados', 'title' => 'Listados', 'border'=>'0')).' <b>Listados</b></button></td>
			</tr><tr>
				<td><button style="width:100%;font-size:16px;" onclick="cierre()">'.img(array('src' =>"images/ventafon.png", 'height' => 20, 'alt'=>'Cerrar', 'title' => 'Cerrar', 'border'=>'0')).' <b>Cerrar Turno</b></button></td>
			</tr><tr>
				<td><button style="width:100%;font-size:16px;background:#FFA500;" onclick="estado()"><b>Estado actual</b></button></td>
			</tr><tr>
				<td><button style="width:100%;font-size:16px;background:#FFA500;" onclick="cargodiario()"><b>Cargar Dia</b><br>&Uacute;ltimo '.$mdia.'</button></td>
			</tr>
		</table>';
		
		$lista .= '
		<table style="background:#049D04;width:100%">
			<tr style="color:white;text-align:center;font-weight:bold;font-size:16px;">
			<td>Bs/'.$this->monemas.'</td>
			<td>'.$mdolar.'</td>
		</tr>
		</table>';

		$lista .= '
		<script>
			$("#mdesde").datepicker({dateFormat:"dd/mm/yy"});
		</script>';

		$lista .= $this->ocupacion();
		return $lista;
	}

	//******************************************************************
	// Resumen de ocupacion
	function ocupacion(){
		$mSQL = '
		SELECT 
			COUNT(b.localiza)                     ocupa, 
			COUNT(if(b.localiza IS NULL,1,NULL )) libre,
			COUNT(if(a.status="B",1,NULL ))       bloquea,
			COUNT(*)                              total
		FROM habi a 
		LEFT JOIN hres b ON 
					a.habit=b.habit AND 
					b.checkin>0     AND 
					b.checkout=0    AND 
					MID(b.localiza,1,1)<>"M"
		WHERE a.comodin="N" 
		ORDER BY a.tipo
		';

		$valores = $this->datasis->damereg($mSQL);
		$dispo = $valores['total']-$valores['bloquea'];
		$porce = $valores['ocupa']*100/$dispo;

		$lista = '
		<table style="background:#E5E5E5;width:100%;border:1px solid grey;" >
			<tr style="font-size:8pt;">
				<th align="center">Ocupacion %</th>
				<th align="center">Total Hab.</th>
				<th align="center">Ocupadas</th>
			</tr>
			<tr style="font-size:12pt;">
				<td align="center">'.nformat($porce).'%</td>
				<td align="center">'.$dispo.'</td>
				<td align="center">'.$valores['ocupa'].'</td>
			</tr>
		</table>';
		return $lista;
	}


	//******************************************************************
	// Detalle de estado
	function detaestado( $fecha = '0', $orden='tipo', $orienta='P'){
		$columnas = [];
		$cabeza   = [];
		
		if($fecha=='0') $fecha = date('Ymd');
		$mSQL = '
		SELECT b.localiza, a.habit, a.'.$orden.' tipo, a.`status`, IF(b.localiza IS NULL,"N","S") ocupada, 
			   a.estado, c.localiza reserva, COALESCE(c.confirma, "N") confirma, COALESCE(b.id, c.id, 0) id,
			   d.descrip
		FROM habi a 
		LEFT JOIN hres b ON a.habit=b.habit AND b.checkin>0 AND b.checkout=0
			AND b.fecha_ou>="'.$fecha.'" AND b.checkin<="'.$fecha.'"
		LEFT JOIN hres c ON a.habit=c.habit AND c.checkin=0 
			AND c.fecha_ou>="'.$fecha.'" AND c.fecha_in<="'.$fecha.'"
		LEFT JOIN thab d ON a.tipo = d.tipo
		WHERE a.comodin = "N"
		ORDER BY a.'.$orden.', a.habit
		';

		$ff = $this->datasis->damereg('SELECT REPLACE(DATE_ADD("'.$fecha.'", INTERVAL 1 DAY),"-","") prox,REPLACE(DATE_ADD("'.$fecha.'", INTERVAL -1 DAY),"-","") ante');

		$pro = site_url('hospitalidad/frontdesk/detaestado/'.$ff['prox'].'/'.$orden.'/'.$orienta);
		$ant = site_url('hospitalidad/frontdesk/detaestado/'.$ff['ante'].'/'.$orden.'/'.$orienta);
		if ($orienta=='P') 
			$ori = site_url('hospitalidad/frontdesk/detaestado/'.$fecha.'/'.$orden.'/L');
		else 
			$ori = site_url('hospitalidad/frontdesk/detaestado/'.$fecha.'/'.$orden.'/P');

		if ($orden=='tipo') 
			$ord = site_url('hospitalidad/frontdesk/detaestado/'.$fecha.'/piso/'.$orienta);
		else
			$ord = site_url('hospitalidad/frontdesk/detaestado/'.$fecha.'/tipo/'.$orienta);


		$query  = $this->db->query($mSQL);
		$salida = '<table style="width:100%;border-collapse:collapse;padding:0px;background:#BFBFBF;" border="0">';
		$mlon   = $this->datasis->dameval('SELECT count(*) maxi FROM habi a GROUP BY a.'.$orden.' ORDER BY maxi DESC LIMIT 1');
		$tipo   = ''; 
		if ($orienta=='P') $salida .= '</tr>';

		foreach( $query->result() as $row ){
			// Crea una columna
			if ($tipo <> $row->tipo){
				$tipo     = $row->tipo;
				$cabeza[] = $tipo;
				$columnas[$tipo] = [];
				if ($orienta=='P')
					$salida .= '<th onclick="resumtipo(\''.$tipo.'\',\''.$orden.'\')" title="'.$row->descrip.'" style="width:6.66%;background:#213655;color:white;">'.$tipo.'</th>';
			}
			$columnas[$tipo][] = ['HAB'=>$row->habit, 'STA'=>$row->status, 'OCU'=>$row->ocupada, "EST"=>$row->estado, 'LOC'=>$row->localiza, 'RES'=>$row->reserva, 'CON'=>$row->confirma, 'ID'=>$row->id];
		}

		// Total
		$OO = 0;
		$BL = 0;
		$RR = 0;
		$DD = 0;
		if ($orienta=='P'){
			$salida .= '</tr>';
			$lon = count($cabeza);
			$k = 0;
			for ($k=0;$k<$mlon;$k++){
				$salida .= '<tr>';
				for ($i=0;$i<$lon;$i++){
					if (isset($columnas[$cabeza[$i]][$k]['HAB'])){
						$fondo = $this->hcolor($columnas[$cabeza[$i]][$k]['HAB']);
						if($columnas[$cabeza[$i]][$k]['OCU']=='S'){
							$salida .= '<td style="background:'.$fondo.';" align="center" onclick="menuhues('.$columnas[$cabeza[$i]][$k]['ID'].')">'.$columnas[$cabeza[$i]][$k]['HAB'].'<br>';
							$salida .= image('OO.png','Ocupada');
							$OO++;
						} else {
							if($columnas[$cabeza[$i]][$k]['STA']=='B'){
								$salida .= '<td style="background:'.$fondo.';" align="center">'.$columnas[$cabeza[$i]][$k]['HAB'].'<br>';
								$salida .= image('list-remove.png');	
								$BL++;
							} elseif ($columnas[$cabeza[$i]][$k]['RES']>0){
								if ($columnas[$cabeza[$i]][$k]['CON'] == 'S')
									$salida .= '<td style="background:'.$fondo.';" align="center" onclick="menures('.$columnas[$cabeza[$i]][$k]['ID'].')">'.$columnas[$cabeza[$i]][$k]['HAB'].'<br>';
								else
									$salida .= '<td style="background:'.$fondo.';" align="center" onclick="menures('.$columnas[$cabeza[$i]][$k]['ID'].')">'.$columnas[$cabeza[$i]][$k]['HAB'].'<br>';
								$salida .= image('RR.png');	
								$RR++;
							} else {
								$salida .= '<td style="background:'.$fondo.';text-align:center" onclick="reservar(\''.$columnas[$cabeza[$i]][$k]['HAB'].'\',\''.$fecha.'\')">'.$columnas[$cabeza[$i]][$k]['HAB'].'<br>';
								$salida .= image('DD.png','Disponible');
								$DD++;
							}
						}
						$salida .= '</td>';
					}else{
						$salida .= '<td style="background:#BFBFBF;">&nbsp;</td>';
					}
				}
				$salida .= '</tr>';
			}
			$salida .= '</table>';
			//echo $salida;
		} else {
			$lon = count($cabeza);
			$k   = 0;
			foreach($columnas AS $tip=>$hab){
				$salida .= '<tr>';
				$salida .= '<td style="width:6.66%;background:#213655;color:white;text-align:center;">'.$tip.'</td>';
				foreach($hab AS $nro ) {
					if($nro['OCU']=='S'){
						$salida .= '<td style="background:#FCE195;" align="center" onclick="menuhues('.$nro['ID'].')">'.$nro['HAB'].'<br>';
						$salida .= image('OO.png','Ocupada');
						$OO++;
					} else {
						if($nro['STA']=='B'){
							$salida .= '<td style="background:#FBE5E5;" align="center">'.$nro['HAB'].'<br>';
							$salida .= image('list-remove.png');	
							$BL++;
						} elseif ($nro['RES']>0){
							if ($nro['CON'] == 'S')
								$salida .= '<td style="background:#90EE90;text-align:center" onclick="menures('.$nro['ID'].')">'.$nro['HAB'].'<br>';
							else
								$salida .= '<td style="background:#DEE6E8;text-align:center" onclick="menures('.$nro['ID'].')">'.$nro['HAB'].'<br>';
							$salida .= image('RR.png');	
							$RR++;
						} else {
							$salida .= '<td style="background:#FFFFFF;text-align:center" onclick="reservar(\''.$nro['HAB'].'\',\''.$fecha.'\')">'.$nro['HAB'].'<br>';
							$salida .= image('DD.png','Disponible');
							$DD++;
						}
					}
					$salida .= '</td>';
				}
				$salida .= '</tr>';
			}
			$salida .= '</table>';
		}

		$title = '
		<table style="width:100%;border:1pt;background:#213655;">
			<tr>
				<td style="color:white;"><span style="font-size:14pt;">RESUMEN AL DIA '.dbdate_to_human($fecha).'</span></td>
				<td><a href="'.$ant.'">'.img(array('src'=>'images/arrow_left.png',  'height'=>25, 'alt'=>'Dia Anterior', 'title'=>'Dia Anterior','border'=>'0')).'</a></td>
				<td><a href="'.$pro.'">'.img(array('src'=>'images/arrow_right.png', 'height'=>25, 'alt'=>'Proximo dia',  'title'=>'Proximo dia', 'border'=>'0')). '</a></td>
				<td><a href="'.$ori.'">'.img(array('src'=>'images/RedoGreen.png',   'height'=>25, 'alt'=>'Orientacion (Vertical/Horizontal)',  'title'=>'Orientacion (Vertical/Horizontal)', 'border'=>'0')).'</a></td>
				<td><a href="'.$ord.'">'.img(array('src'=>'images/cambiocodigo.jpg','height'=>25, 'alt'=>'Agrupado (Tipo/Piso)',  'title'=>'Agrupado (Tipo/Piso)', 'border'=>'0')).'</a></td>
			</tr>
		</table>
		';

		$por = $OO*100/($OO+$DD+$RR); // Porcentaje
		$title .= '
		<table style="width:100%;border:1pt;background:#2C8EF7;color:#000000;text-align:center;">
			<tr>
			<td style="background:#1D5CA2;color:#FFFFFF;">Ocupadas '.nformat($OO,0).'</td>
			<td>Reservadas '.nformat($RR,0).'</td>
			<td style="background:#1D5CA2;color:#FFFFFF;">Disponibles '.nformat($DD,0).'</td>
			<td>Bloqueadas '.nformat($BL,0).'</td>
			<td style="background:#1D5CA2;color:#FFFFFF;">Ocupacion '.nformat($por,2).'%</td>
			</tr>
		</table>
		';

		$OO = 0;
		$BL = 0;
		$RR = 0;
		$DD = 0;

		$script = '
		<script>
		$(document).ready(function() {
			$("#fedita").dialog({
				autoOpen:false,
				height:400,
				width:600,
				modal:true,
				buttons:{
				"Guardar":
				function(){
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
					var murl=$("#df1").attr("action");
					$.ajax({
						type:"POST",
						dataType:"html",
						async:false,
						url:murl,
						data:$("#df1").serialize(),
						error:
							function(xhr,ajaxOptions,thrownError){
								$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
							},
						success:
							function(r,s,x){
								$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
								try{
									var json=JSON.parse(r);
									if(json.status=="A"){
										$("#fedita").dialog("option","beforeClose",null);
										$("#fedita").dialog("close");
										mueve();
										window.open(\''.site_url('hospitalidad/frontdesk/menures').'\'+json.pk.id, \'_blank\', \'width=900, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
										return true;
									}else{
										$.prompt(json.mensaje);}
									}
								catch(e){
									$("#fedita").html(r);
								}
							}
					})
				},
				"Cancelar":
					function(){
						$("#fedita").html("");
						var fnclose=$("#fedita").dialog("option","beforeClose");
						$("#fedita").dialog("option","beforeClose",null);
						$("#fedita").dialog("close");
						$("#fedita").dialog("option","beforeClose",fnclose);
				}
			},
			close:	function(){	$("#fedita").html("");},
			beforeClose:function(event,ui){return confirm("Seguro desea cerrar?");},
			open:
				function(event,ui){
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
				}
			});
		});
		
		function menuhues(id){
			window.open("'.site_url('hospitalidad/frontdesk/menuhues').'/'.'"+id, \'_blank\', \'width=1200, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-100), screeny=((screen.availWidth/2)-100)\');
		}

		function menures(id){
			window.open("'.site_url('hospitalidad/frontdesk/menures').'/'.'"+id, \'_blank\', \'width=900, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		}
		
		function reservar(habi,dia){
			$.post("'.site_url('hospitalidad/hres/dataedit/create').'/"+habi+"/"+dia, 
				function(data){
					$("#fedita").html(data);
					$("#fedita").dialog("option", "width", 700 );
					$("#fedita").dialog("option", "height", 500 );
					$("#fedita").dialog("open");
			});
		}
		
		function resumtipo(tipo,orden){
			$.post("'.site_url('hospitalidad/frontdesk/resutipo').'/"+tipo+"/"+orden+"/'.$fecha.'", 
			function(data){
				$.prompt("<h1>Resumen por "+orden+"  "+tipo+"</h1>"+data);
			});
		}
		</script>
		';

		$extras = '<div id=\'fedita\' title=\'Agregar/Editar Registro\'></div>';

		$data['head']   = script('jquery-min.js');
		$data['head']  .= script('jquery-migrate-min.js');
		$data['head']  .= script('jquery-ui.custom.min.js');
		$data['head']  .= script('jquery.ui.selectmenu.js');
		$data['head']  .= script('plugins/jquery.numeric.pack.js');
		$data['head']  .= script('plugins/jquery.floatnumber.js');
		$data['head']  .= script('jquery.plugin.js');
		$data['head']  .= script('jquery.timeentry.min.js');
		$data['head']  .= script('jquery-impromptu.js');

		$data['head']  .= phpscript('nformat.js');

		$data['head']  .= style('jquery.ui.selectmenu.css');
		$data['head']  .= style('jquery.timeentry.css');
		$data['head']  .= style('themes/proteo/proteo.css');
		$data['head']  .= styledi('rapyd.css');
		$data['head']  .= style('impromptu/default.css');

 		$data['head']  .='<link rel="stylesheet" href="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.css" type="text/css">';
		$data['head']  .= '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/elements/proteo/css/rapyd_components.css" type="text/css" />';
		$data['head']  .= '<script language="javascript" type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.js"></script>';
		$data['head']  .= '<script language="javascript" type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar-setup.js"></script>';

		$data['extras']  = $extras;
		$data['script']  = $script;
		$data['content'] = $salida;
		$data['title']   = $title;
		$this->load->view('view_ventanas_sola', $data);

	}

	//******************************************************************
	//
	function resutipo($tipo,$orden,$fecha){
		$mSQL = '
			SELECT a.tipo tipo, COUNT(*) nro, 
				sum(IF(b.localiza IS NULL,1,0)) docupa, 
				sum(IF(b.localiza IS NULL,0,1)) ocupa, 
				sum(if(c.localiza IS NOT NULL AND b.localiza IS NULL ,1,0)) reserva,
				a.estado, d.descrip 
			FROM habi a
			LEFT JOIN hres b ON a.habit = b.habit AND 
					       b.checkin   > 0 AND 
					       b.checkout  = 0 AND 
					       b.fecha_ou >= "'.$fecha.'" AND 
					       b.checkin  <= "'.$fecha.'"
			LEFT JOIN hres c ON a.habit = c.habit AND 
						   c.checkin    = 0 AND 
						   c.fecha_ou  >= "'.$fecha.'" AND 
						   c.fecha_in  <= "'.$fecha.'"
			LEFT JOIN thab d ON a.tipo = d.tipo
			WHERE a.comodin="N" AND a.`status`="A" AND ';

		if($orden == 'tipo')
			$mSQL .= ' a.tipo="'.$tipo.'" ';
		else
			$mSQL .= ' a.piso="'.$tipo.'" ';

		$mSQL .= ' GROUP BY a.'.$orden.'
		';
		$resulta = $this->datasis->damereg($mSQL);
		if($orden == 'tipo')
			$sale  = '<center><b>'.$resulta['descrip'].'</b></center>';
		else
			$sale  = '';
		
		$sale .= '<table>';
		$sale .= '<tr><td>Total Habitaciones</td><td>'.$resulta['nro'].'</td></tr>';
		$sale .= '<tr><td>Ocupadas          </td><td>'.$resulta['ocupa'].'</td></tr>';
		$sale .= '<tr><td>Desocupadas       </td><td>'.$resulta['docupa'].'</td></tr>';
		$sale .= '<tr><td>Reservadas        </td><td>'.$resulta['reserva'].'</td></tr>';
		$sale .= '</table>';

		echo $sale;
		
	}
		
		
	//******************************************************************
	// Envia el arreglo a la salida
	function pinta($desde,$tarifa){
		// Usuario y cajero
		if(!$this->session->userdata('logged_in')){
			redirect();
		}

		$usuario = $this->session->userdata('usuario');
		$usr = $this->datasis->damereg('SELECT * FROM usuario WHERE us_codigo="'.$usuario.'"');

		$data['lista']   = $this->genelista($desde,$tarifa);
		$data['content'] = $this->genera($desde,$tarifa);
		$data['title']   = '<h1>Rack de Habitaciones '.date('d/m/Y').' Usuario: '.$usr['us_nombre'].' ('.$usr['cajero'].')</h1>';
		$data['leyenda'] = $this->tablacol();
		$this->load->view('view_frontdesk', $data);
	}

	//******************************************************************
	// Menu de Huespedes
	function menuhues($id = 0){
		$dbid  = $this->db->escape($id);
		$form  = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$dbid);
		$bhabi = $this->datasis->damereg('SELECT * FROM habi WHERE habit="'.$form['habit'].'"');

		$this->creacli($id);

		$transporte = array('T'=>'Terrestre','A'=>'Aereo','M'=>'Maritimo','O'=>'Otros');
		$motivo     = $this->datasis->dameval('SELECT descrip FROM moti WHERE motivo="'.$form['motivo'].'"');
		$nacional   = $this->datasis->dameval('SELECT pais FROM nacion  WHERE codigo="'.$form['nacional'].'"');

		$visa = array('T'=>'Turista','R'=>'Residente','N'=>'Transeunte','O'=>'Otros');

		$tipoh = array(
			'PAR'=>'Particular',
			'AGE'=>'Agencia',
			'COR'=>'Corporativo',
			'RUO'=>'Grupo',
			'GOB'=>'Gobierno',
			'CON'=>'Convenio',
			'FUN'=>'Funcionario'
		);

		$civil   = array('S'=>'Soltero','C'=>'Casado','D'=>'Divorciado','V'=>'Viudo','O'=>'Otro');
		$formap  = array('A'=>'Abono', 'T'=>'Tarjeta', 'C'=>'Credito');
		$sino    = array('S'=>'SI', 'N'=>'NO');
		$clipaga = array('T'=>'Todo', 'H'=>'Solo Habitacion');

		$ocupantes = $form['acompa']+$form['ninos']+$form['infantes'];

		$capt = 'text-align:left;font-size:12px;background:#1F65B1;color:white;font-weight:bold;';
		$content = "
		<div id='dvrese' style='overflow:auto;border: 1px solid #0B3861;background: #FAFAFA;height:322px;width:100%;'>			
		<table width='100%' style='border: 1px solid #FAFAFA;'>
			<caption style='".$capt."'>DATOS DE LA HABITACI&Oacute;N</caption>
			<tr>
				<td >Entrada:</td>
				<td  style='font-size:12px;'>".dbdate_to_human($form['fecha_in'])."</td>
				<td >Habitaci&oacute;n:</td>
				<td style='font-size:12px;' colspan='2'>".$form['habit']." ".$bhabi['descrip']."</td>
				<td ><a href='#' onclick='tarifa(".$form['id'].")'>TARIFA</a> ".$form['tarifa']."</td>
				<td style='font-size:12px;'>".$form['montop']."</td>
			</tr>
			<tr>
				<td >Salida:</td>
				<td  style='font-size:12px;'>".dbdate_to_human($form['fecha_ou'])."</td>
				<td >Extensi&oacute;n:</td>
				<td style='font-size:12px;'>".$bhabi['telefono']."</td>
				<td  style='font-size:12px;'></td>
				<td >Descuento:</td>
				<td >".$form['descu']."%</td>
			</tr>
		</table>

		<table width='100%' style='border: 1px solid #FAFAFA;'>
			<caption style='".$capt."'>DATOS DEL HU&Eacute;SPED</caption>
			<tr>
				<td>C&eacute;dula/Pasaporte:</td>
				<td><b>".$form['cedula']."</b></td>
				<td>Nacionalidad:</td>
				<td><b>".$nacional."</b></td>
				<td>Visa:</td>
				<td><b>".$visa[$form['visa']]."</b></td>
			</tr>
			<tr>
				<td>Nombre:</td>
				<td><b>".$form['nombre']."</b></td>
				<td>Tel&eacute;fono:</td>
				<td><b>".$form['telefono']."</b></td>
				<td>F. Nacimiento:</td>
				<td><b>".dbdate_to_human($form['nacio'])."</b></td>
			</tr>
			<tr>
				<td>Apellido:</td>
				<td><b>".$form['apellido']."</b></td>
				<td>Email:</td>
				<td><b>".$form['email']."</b></td>
				<td>Edo. Civil:</td>
				<td><b>".$civil[$form['civil']]."</b></td>
			</tr>
			<tr>
				<td>Procedencia:</td>
				<td><b>".$form['proceden']."</b></td>
				<td>Profesi&oacute;n:</td>
				<td><b>".$form['profesion']."</b></td>
				<td>Hu&eacute;sped:</td>
				<td><b>".$tipoh[$form['tipoh']]."</b></td>
			</tr>
			<tr>
				<td>Destino:</td>
				<td><b>".$form['destino']."</b></td>
				<td>Motivo:</td>
				<td><b>".$motivo."</b></td>
				<td>Comisi&oacute;n:</td>
				<td><b>".$form['comision']."</b></td>
			</tr>
			<tr>
				<td>Transporte:</td>
				<td><b>".$transporte[$form['transpor']]."</b></td>
				<td>Equipaje:</td>
				<td><b>".$sino[$form['equipaje']]."</b></td>
				<td>Placa:</td>
				<td><b>".$form['vehiculo']."</b></td>
			</tr>
		</table>
		<table width='100%' style='border: 1px solid #FAFAFA;'>
		<tr>
			<td>
				<table width='100%' style='border: 1px solid #FAFAFA;'>
					<tr>
						<td>Direcci&oacute;n:</td>
					</tr><tr>
						<td>".$form['dire1']."</td>
					</tr>
				</table>
			</td><td>
				<table width='100%' style='border: 1px solid #FAFAFA;'>
					<tr>
						<td></td>
						<td></td>
					</tr><tr>";
		if($form['credito']!=0){
			$content .= "
						<td>Cr&eacute;dito:</td>
						<td style='font-size:10pt;text-align:center;background:#24F708'><b>**TIENE CREDITO**</b></td>";
		}else{
			$content .= "
						<td>Cr&eacute;dito:</td>
						<td style='color:white;font-size:10pt;text-align:center;background:#FF0000;'><b>**SIN CREDITO**</b></td>";
		}

		$content .= "
					</tr><tr>
						<td>Forma de Pago:</td>
						<td>".$formap[$form['formap']]."</td>
					</tr>
				</table>
			</td><td>
				<table width='100%' style='border: 1px solid #FAFAFA;'>
					<tr>
						<td>Imp. tur&iacute;stico:</td>
						<td>".$sino[$form['imptur']]."</td>
					</tr><tr>
						<td>Ocupantes:</td>
						<td>".$ocupantes."</td>
					</tr>
				</table>
			</td>
		</tr>
		</table>
		";

		if (!empty($form['cod_cli'])){
			$content .= "
			<table width='100%'>
				<tr>
					<td colspan='4' >Asociar hu&eacute;sped a la cuenta del cliente:</td>
				</tr>
				<tr>
					<td>Cliente:</td>
					<td>".$form['cod_cli']."</td>
					<td>Nombre:</td>
					<td>".$form['nom_cli']."</td>
					<td>Paga:</td>
					<td>".$clipaga[$form['clipaga']]."</td>
				</tr>
			</table>
			";
		}

		$content .= "
		<br>
		<table width='100%' style='border:1px solid grey;'>
			<tr>
				<td width='80'>OBSERVACIONES</td>
				<td>".$form['observa1']."</td>
			</tr>
		</table>
		";

		if (!empty($form['acoc1'])){
			$content .= "
			<table width='100%' style='border:1px solid grey;'>
				<caption style='".$capt."'>PERSONAS QUE VIENEN CON EL HU&Eacute;SPED</caption>
			<tr>
					<td>C&eacute;dula</td>
					<td>Nombre</td>
					<td>Apellido</td>
					<td>Nacionalidad</td>
					<td>Visa</td>
				</tr>
				";
	
				$content .= "
				<tr>
					<td>".$form['acoc1']."</td>
					<td>".$form['acon1']."</td>
					<td>".$form['acoa1']."</td>
					<td>".$form['acoi1']."</td>
					<td>".$visa[$form['acov1']]."</td>
				</tr>
				";

			if (!empty($form['acoc2'])){
				$content .= "
				<tr>
					<td>".$form['acoc2']."</td>
					<td>".$form['acon2']."</td>
					<td>".$form['acoa2']."</td>
					<td>".$form['acoi2']."</td>
					<td>".$visa[$form['acov2']]."</td>
				</tr>
				";
			}
	
			if (!empty($form['acoc3'])){
				$content .= "
				<tr>
					<td>".$form['acoc3']."</td>
					<td>".$form['acon3']."</td>
					<td>".$form['acoa3']."</td>
					<td>".$form['acoi3']."</td>
					<td>".$visa[$form['acov3']]."</td>
				</tr>
				";
			}
	
			if (!empty($form['acoc4'])){
				$content .= "
				<tr>
					<td>".$form['acoc4']."</td>
					<td>".$form['acon4']."</td>
					<td>".$form['acoa4']."</td>
					<td>".$form['acoi4']."</td>
					<td>".$visa[$form['acov4']]."</td>
				</tr>
				";
			}
	
			if (!empty($form['acoc5'])){
				$content .= "
				<tr>
					<td>".$form['acoc5']."</td>
					<td>".$form['acon5']."</td>
					<td>".$form['acoa5']."</td>
					<td>".$form['acoi5']."</td>
					<td>".$visa[$form['acov5']]."</td>
				</tr>
				";
			}
	
			$content .= "
			</table>";
		}

		if (!empty($form['codigo1'])){
			$content .= "
			<table width='100%' style='border:1px solid grey;'>
				<caption style='".$capt."'>CARGOS FIJOS</caption>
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
		}
		$content .= '</div>';

		// Habitaciones Asociadas
		$content .= $this->habsocia($form['localiza'], $form['master']);
		$content .= $this->hlogcambios($form['localiza']);

		$menusup = '
		<ul>
		<li><a href="#" onclick="anticipo(\''. $form['localiza'].'\')">Cobros</a></li>
		<li><a href="#" onclick="cargo(\''.    $form['localiza'].'\')">Cargos</a></li>
		<li><a href="#" onclick="trascargo(\''.$form['localiza'].'\')">Trasladar Cargos</a></li>
		<li><a href="#" onclick="editarh(\''.  $form['localiza'].'\')">Editar</a></li>
		<li><a href="#" onclick="checkout(\''. $form['id'].'\')">Check Out</a></li>
		<li><a href="#" onclick="imprihues(\''.$form['id'].'\')">Imprimir</a></li>
		<li><a href="#" onclick="fusiona(\''.  $form['id'].'\')">Fusionar</a></li>
		<li><a href="#">Cerrar</a></li>
		</ul>
		';

		$data['hresid']  = $id; 
		$data['menusup'] = $menusup; 
		$data['detalle'] = $this->genedetalle($form['localiza']);
		$data['menude']  = 'H'; 

		$data['lista']   = ''; //$this->genelista();
		$data['content'] = $content;
		$loc  = substr($form['localiza'],1,7)+0;
		$tasa = nformat($this->datasis->tasafechaeu('','oficial'));
		$data['title']   = '<h1>HU&Eacute;SPEDES HABITACION: '.$form['habit'].' LOCALIZADOR: '.$loc.' TASA: <span style="color:#BFF384;">'.$tasa.'Bs/$</span></h1>';
		$this->load->view('view_menuhotel', $data);
	
	}

	//******************************************************************
	// Crea cliente a partir de hres
	function creacli($idhres){
		// Busca en clientes
		$idhres = intval($idhres);
		if ($idhres == 0 ) return '';
		
		$cliente  = '';
		$hres     = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$idhres);
		$cedula   = $hres['cedula'];
		$dbcedula = $this->db->escape($cedula);
		
		$esta = $this->datasis->dameval('SELECT count(*) FROM scli WHERE rifci='.$dbcedula);
		if ( $esta > 0 ){
			$cliente = $this->datasis->dameval('SELECT cliente FROM scli WHERE rifci='.$dbcedula);
		} else { 
			$codcli  = $this->datasis->proxcli( $cedula );
			if (!empty($codcli)){
				$cliente = $codcli;
				$data    = array();
				$data['cliente']  = $codcli;
				$data['rifci']    = $cedula;
				$data['nombre']   = $hres['nombre'].' '.$hres['apellido'];
				$data['grupo']    = $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"');
				$data['dire11']   = $hres['dire1'];
				$data['telefono'] = $hres['telefono'];
				$data['ciudad1']  = $this->datasis->traevalor('CIUDAD');
				$data['tiva']     = 'N';
				$data['zona']     = $this->datasis->traevalor('ZONAXDEFECTO');
				$data['email']    = $hres['email'];
				$data['tipo']     = '1';
				$data['credito']  = 'N';
				$data['limite']   = '0';
				$this->db->insert('scli',$data);
			}
		}
		return $cliente;
		
	}

	//******************************************************************
	// Busca las habitaciones asociadas
	function habsocia($localiza, $master){
		$content = '';
		if (empty($master))
			$mSQL = 'SELECT habit, id, localiza, master FROM hres WHERE localiza<>"'.$localiza.'" AND  localiza IN ("'.$localiza.'") OR master="'.$localiza.'"';
		else
			$mSQL = 'SELECT habit, id, localiza, master FROM hres WHERE localiza<>"'.$localiza.'" AND localiza IN ("'.$localiza.'","'.$master.'") OR master="'.$master.'"';

		$asoc = $this->datasis->dameareg($mSQL);
		if( !empty($asoc)){
			$content .= "<div style='border: 1px solid #4D4D4D;font-size:10pt;background:#FFFF00;'>";
			$i = 1;
			foreach( $asoc AS $co ){
				if ($co['localiza']==$localiza){
					continue;
				}elseif ($co['localiza']==$master) {
					$content .= '&nbsp;<span style=\'background:#000000;color:#FFFFFF;\'>['.$co['habit'].']</span>';
				}else{
					$content .= '&nbsp;<a href="#" onclick="deasoc(\''.$co['id'].'\')" >'.$co['habit'].'</a>';
				}
				$i++;
				if ($i>=10){
					$content .= '<br>';
					$i = 1;
				}
			}
			$content .= "</div>";
		} else {
			$content .= "
			<table width='100%' style='border: 1px solid #4D4D4D;font-size:10pt;background:#FFFF00;'>
				<tr>
				<td>No tiene habitaciones asociadas ".$master."</td>
				</tr>
			</table>\n";
		}
		return $content;
	}

	//******************************************************************
	// Desasocia habitaciones asociadas o vinculadas
	function desasoc(){
		//$localiza = $this->
		
	}


	//******************************************************************
	// Menu de Reservados
	function menures($id = 0){
		$id = intval($id);
		if ( $id == 0){
			echo 'Error id en 0, intente de nuevo';
			return false;
		}

		$dbid       = $this->db->escape($id);
		$form       = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$dbid);
		$bhabi      = $this->datasis->damereg('SELECT * FROM habi WHERE habit="'.$form['habit'].'"');
		$transporte = array('T'=>'Terrestre','A'=>'Aereo','M'=>'Maritimo','O'=>'Otros');
		$motivo     = $this->datasis->dameval('SELECT descrip FROM moti WHERE motivo="'.$form['motivo'].'"');
		$nacional   = $this->datasis->dameval('SELECT pais FROM nacion  WHERE codigo="'.$form['nacional'].'"');

		$visa = array('T'=>'Turista','R'=>'Residente','N'=>'Transeunte','O'=>'Otros');

		$tipoh = array(
			'PAR' => 'Particular',
			'AGE' => 'Agencia',
			'COR' => 'Corporativo',
			'RUO' => 'Grupo',
			'GOB' => 'Gobierno',
			'CON' => 'Convenio',
			'FUN' => 'Funcionario'
		);

		$civil   = array('S'=>'Soltero','C'=>'Casado','D'=>'Divorciado','V'=>'Viudo','O'=>'Otro');
		$formap  = array('A'=>'Abono', 'T'=>'Tarjeta', 'C'=>'Credito');
		$sino    = array('S'=>'SI', 'N'=>'NO');
		$clipaga = array('T'=>'Todo', 'H'=>'Solo Habitacion');

		$capt = 'text-align:left;font-size:12px;background:#1F65B1;color:white;font-weight:bold;';
		
		$montop = $form['montop'];
		if ($montop == 0){
			$montop = $this->datasis->dameval('SELECT precio FROM prec WHERE lista="'.$form['lista'].'" AND codigo="'.$form['tarifa'].'"');
			if ($montop > 0 )
				$this->db->query('UPDATE hres SET montop='.$montop.' WHERE id='.$dbid);
		}
		if(!is_numeric($montop)) $montop=0;

		$content = '
		<table width="100%" style="border: 1px solid #FAFAFA;">
			<caption style="'.$capt.'">DATOS DE LA HABITACI&Oacute;N</caption>
			<tr>
				<td >Entrada:</td><td  style="font-size:12px;">'.dbdate_to_human($form['fecha_in']).'</td>
				<td >Habitaci&oacute;n:</td><td style="font-size:12px;" colspan="2">'.$form['habit'].' '.$bhabi['descrip'].'</td>
				<td ><a href="#" onclick="tarifa('.$form['id'].')">TARIFA</a> '.$form['tarifa'].'</td>
				<td style="font-size:12px;">'.round($montop*(100-$form['descu'])/100,2).'</td>
			</tr><tr>
				<td >Salida:</td><td  style="font-size:12px;">'.dbdate_to_human($form['fecha_ou']).'</td>
				<td >Extensi&oacute;n:</td><td style="font-size:12px;">'.$bhabi['telefono'].'</td>
				<td  style="font-size:12px;"></td>
				<td >Descuento:</td><td >'.$form['descu'].'%</td>
			</tr>
		</table>
		';

		$content .= '
		<table width="100%" style="border: 1px solid #FAFAFA;">
			<caption style="'.$capt.'">DATOS DEL HU&Eacute;SPED</caption>
			<tr>
				<td>C&eacute;dula/Pasaporte:</td>
				<td><b>'.$form['cedula'].'</b></td>
				<td></td>
				<td><b></b></td>
			</tr>
			<tr>
				<td>Nombre:  </td><td><b>'.$form['nombre'].'</b></td>
				<td>Apellido:</td><td><b>'.$form['apellido'].'</b></td>
			</tr>
			<tr>
				<td>Tel&eacute;fono:</td><td><b>'.$form['telefono'].'</b></td>
				<td>Email:          </td><td><b>'.$form['email'].'</b></td>
			</tr>
		</table>
		';

		if(!empty($form['cod_cli'])){
			$content .= '
			<table width="100%">
				<tr>
					<td colspan="4" >Asociar huesped a la cuenta del cliente:</td>
				</tr>
				<tr>
					<td>Cliente</td><td>'.$form['cod_cli'].'</td>
					<td>Nombre </td><td>'.$form['nom_cli'].'</td>
					<td>Paga   </td><td>'.$form['clipaga'].'</td>
				</tr>
			</table>
			';
		}

		$content .= '
		<table width="100%" style="border:1px solid grey;">
			<tr>
				<td>OBSERVACIONES</td>
			</tr><tr>
				<td>'.$form['observa1'].'</td>
			</tr>
		</table>
		</div>
		';

		// Habitaciones Asociadas
		$content .= $this->habsocia($form['localiza'], $form['master']);

		// Calcula el monto total
		$montotal = $this->datasis->damereg('SELECT DATEDIFF(fecha_ou, fecha_in) dias, round(DATEDIFF(fecha_ou, fecha_in)*montop*(100-descu)/100,2) total FROM hres WHERE id='.$id);
		// Debe sumar los desayunos y las camas
		$desa   = $montotal['dias']*$form['desayuno']*$this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="DESY"');
		$cama   = $montotal['dias']*$form['camaad'  ]*$this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="CAMA"');
		$presup = $this->presup($form['localiza']);

		$content .= '
		<div style="font-size:12px;width: 100%;margin: 0 auto;display: flex;justify-content: center;">
			<div style="width:33%;">Noches: <b>'.$montotal['dias'].'</b></div> 
			<div style="width:33%;text-align:center;">Total '.$this->monemas.': <b>'.nformat($presup['presup'],2).'</b></div> 
			<div style="width:33%;text-align:right;">Usr: <b>'.$form['usuario'].'</b></div>
		</div>';

		$content .= $this->hlogcambios($form['localiza']);

		$menusup = '
		<ul>
		<li><a href="#" onclick="anticipo(\''.$form['localiza'].'\')">Cobros</a></li>
		';

		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM hgas WHERE reser="S"');
		if ($hay>0)
			$menusup .= '<li><a href="#" onclick="cargo(\''.$form['localiza'].'\')">Cargos</a></li>';

		$menusup .= '
		<li><a href="#" onclick="confirma(\''.$form['localiza'].'\')">Confirmar</a></li>
		<li><a href="#" onclick="editarr(\''.$form['localiza'].'\')">Editar</a></li>';
		
		// Coloca la opcion si se puede hacer el checkin o el early Checkin
		$fturno  = $this->datasis->dameval('SELECT MAX(fecha) FROM diario'); 

		if ($bhabi['ocupada']!='S'){
			if($form['fecha_in']==$fturno){
				$menusup .= '
				<li><a href="#" onclick="checkin(\''.$form['id'].'\')">Check In</a></li>';
			}else if($form['fecha_in']=date('Y-m-d')){
				$menusup .= '
				<li><a href="#" onclick="early(\''.$form['id'].'\')">Early Checkin</a></li>';
			}
		}

		$menusup .= '
		<li><a href="#" onclick="imprires(\''.$form['id'].'\')">Imprimir</a></li>
		<li><a href="#" onclick="cerrarr(\''.$form['id'].'\')">Facturar</a></li>
		<li><a href="#" onclick="eliminar(\''.$form['id'].'\')">Eliminar</a></li>
		</ul>
		';

		$data['hresid']  = $id;
		$data['menusup'] = $menusup;
		$data['detalle'] = $this->genedetalle($form['localiza']);
		$data['lista']   = '';
		$data['menude']  = 'R';
		$data['content'] = $content;
		$loc = substr($form['localiza'],1,7)+0;
		$data['title']   = '<h1>RESERVACIONES HABITACION:'.$form['habit'].' LOC: '.$loc.'</h1>';
		$this->load->view('view_menuhotel', $data);
	
	}

	//******************************************************************
	// Trae los cambios por localizador
	function hlogcambios($localiza){
		$content = '';
		// Trae cambios por localizador
		$logu = $this->db->query('SELECT * FROM hlogusu WHERE localiza="'.$localiza.'" ORDER BY fecha DESC, hora DESC');
		if ($logu->num_rows() > 0) {
			$capt1 = 'text-align:left;font-size:12px;background:#A52A2A;color:white;font-weight:bold;';
			$content .= "
			<div id='dvdetalle' style='overflow:auto;border: 1px solid #0B3861;background: #FAFAFA;height:100px;width:100%;'>			
			<table width='100%' style='border: 1px solid #4D4D4D;'>
				<caption style='".$capt1."'>CAMBIOS REALIZADOS A LA CUENTA</caption>
				<tr style='background:#E5E5E5;'>
					<th>Fecha</th>
					<th>Hora</th>
					<th>Usuario</th>
					<th>Observaciones</th>
				</tr>
			</div>
			";
			foreach ($logu->result() as $row){
			$content .= '
				<tr>
					<td>'.$row->fecha.'</td>
					<td>'.$row->hora.'</td>
					<td>'.$row->usuario.'</td>
					<td>'.$row->observa1.' // '.$row->observa2.'</td>
				</tr>
			';
			}
			$content .= "</table>\n";
		}
		return $content;
	}


	//******************************************************************
	// Genera Menu Izquierdo de Reservaciones
	function genedetalle($localiza){
		// Elimina si hay codigos en blanco
		$this->db->query('DELETE FROM hcon WHERE (factura IS NULL OR factura="") AND numa='.$this->db->escape($localiza).' AND (codigoa IS NULL OR codigoa="") ORDER BY fecha');
		
		$asumeigtf = trim($this->datasis->traevalor('ASUMEIGTF','ASUME LA EMPRESA EL PAGO DE IGTF S/N'));
		IF ($asumeigtf=='S')
			$items = $this->datasis->dameareg('SELECT * FROM hcon WHERE (factura IS NULL OR factura="") AND numa='.$this->db->escape($localiza).' AND codigoa<>"IGTF" ORDER BY fecha');
		else
			$items = $this->datasis->dameareg('SELECT * FROM hcon WHERE (factura IS NULL OR factura="") AND numa='.$this->db->escape($localiza).' ORDER BY fecha');

		$detalle  = '';
		$linea    = '';

		$total    = 0;
		$totalb   = 0;
		$debe     = 0;
		$debeb    = 0;
		$haber    = 0;
		$saldo    = 0;
		$haberb   = 0;
		$saldob   = 0;
		$presup   = 0;
		
		$presup   = $this->presup($localiza);
		
		foreach ( $items AS $deta ){
			$hgas = $this->datasis->damereg('SELECT * FROM hgas WHERE cod_gas="'.$deta['codigoa'].'" ');

			if($deta['marca']=='S') $checa='checked'; else $checa='';

			$linea = '
			<tr>
				<td><input type="checkbox" name="'.$deta['id'].'" value="'.$deta['marca'].'" '.$checa.' onchange="marcahcon('.$deta['id'].')"></td>
			';

			$linea .= '
			';
			if ($deta['codigoa'] == 'DEG'){  //Deposito en resguardo
				$linea .= '
					<td style="background:#BFBFBF;"><a href="#" onclick="impriabo('.$deta['id'].')">'.img(array('src'=>'assets/default/images/print.png','height'=>20,'alt'=>'Imprimir','title'=>'Imprimir','border'=>'0')).'</a></td>
					<td style="background:#FFFF00;"><a href="#" onclick="rgarantia('.$deta['id'].')">'.$deta['codigoa'].'</a></td>
				';
			} else if ($deta['codigoa'] == 'DIFC'){ // Diferencia en Cambio
				$linea .= '
					<td style="background:#BFBFBF;"><a href="#" onclick="impriabo('.$deta['id'].')">'.img(array('src'=>'assets/default/images/print.png','height'=>20,'alt'=>'Imprimir','title'=>'Imprimir','border'=>'0')).'</a></td>
					<td style="background:#E5E5E5;"><a href="#" onclick="rdifc('.$deta['id'].')">'.$deta['codigoa'].'</a></td>
				';
			} else if ($deta['codigoa'] == 'NCRE'){ // Nota de credito
				$linea .= '
					<td style="background:#BFBFBF;"><a href="#" onclick="impriabo('.$deta['id'].')">'.img(array('src'=>'assets/default/images/print.png','height'=>20,'alt'=>'Imprimir','title'=>'Imprimir','border'=>'0')).'</a></td>
					<td style="background:#E5E5E5;"><a href="#" onclick="rncre('.$deta['id'].')">'.$deta['codigoa'].'</a></td>
				';
			} else if ($deta['codigoa'] == 'ABO'){ // Abono
				$linea .= '
					<td style="background:#BFBFBF;"><a href="#" onclick="impriabo('.$deta['id'].')">'.img(array('src'=>'assets/default/images/print.png','height'=>20,'alt'=>'Imprimir','title'=>'Imprimir','border'=>'0')).'</a></td>
					<td style="background:#E5E5E5;">'.$deta['codigoa'].'</td>
				';

			} else if ($deta['codigoa'] == 'REI'){ // Reintegro
				$linea .= '
					<td style="background:#BFBFBF;"><a href="#" onclick="impriabo('.$deta['id'].')">'.img(array('src'=>'assets/default/images/print.png','height'=>20,'alt'=>'Imprimir','title'=>'Imprimir','border'=>'0')).'</a></td>
					<td style="background:#E5E5E5;">'.$deta['codigoa'].'</td>
				';

			} else {
				if( $hgas['cargo'] == 'S' && $deta['codigoa']!='NCRE' && $deta['codigoa']!='IGTF' ){
					// Verifica monto disponible
					$mSQL = '
					SELECT SUM(tota) tota 
					FROM (
						SELECT tota FROM hcon WHERE id = '.$deta['id'].'
						UNION ALL
						SELECT tota FROM hcon WHERE idrela = '.$deta['id'].'
					) aa
					';
					$neto = $this->datasis->dameval($mSQL);
					if ($neto == 0){
						$linea .= '
							<td style="background:#FAFA4F;">DEV</td>
							<td>'.$deta['codigoa'].'</td>
						';
					} else {
						$linea .= '
							<td style="background:#FFFFFF;">&nbsp;</td>
							<td><a href="#" onclick="ncredito(\''.$deta['id'].'\','.$deta['tota'].', '.$deta['totab'].')">'.$deta['codigoa'].'</a></td>
						';
					}

				}else{
					$linea .= '
						<td style="background:#FFFFFF;">&nbsp;</a></td>
						<td>'.$deta['codigoa'].'</td>
					';
				}
			}

			$total  += $deta['tota'];
			$totalb += $deta['totab'];
			if ( $deta['tota'] > 0 ){
				$debe   += $deta['tota'];
				$debeb  += $deta['totab'];
			} else {
				$haber  += $deta['tota'];
				$haberb += $deta['totab'];
			}

			$linea .= '
				<td>'.$deta['habit'].'</td>
				<td>'.$deta['fecha'].'</td>';

			$estane = $this->datasis->dameval('SELECT count(*) FROM hgas WHERE notae="S" AND cod_gas='.$this->db->escape($deta['codigoa']));
				
			if ($estane != 0 ){
				$idd = $this->datasis->dameval('SELECT id FROM snte WHERE numero='.$this->db->escape($deta['refe']));
				$linea .= '
				<td style="background:#F9EF9E;"><a href="#" onclick="imprinco('.$idd.')">'.$deta['refe'].'</a></td>
				';
			} else {
				$linea .= '
				<td>'.$deta['refe']. '</td>';
			}
			$linea .= '
				<td>'.$deta['desca'].'</td>
				<td align="right">'.nformat($deta['tota']).'</td>
			';

			if ($total>0){
				$linea .= '
					<td style="text-align:right;background:#F4CDCE;"><b>'.nformat($total).'</b></td>
					';
			}else{
				$linea .= '
					<td style="text-align:right;background:#C7FC99;"><b>'.nformat($total).'</b></td>
					';
			}

			$linea .= '
				<td align="right">'.nformat($deta['totab']).'</td>
				';

			if ($total>0){
				$linea .= '
					<td style="text-align:right;background:#F4CDCE;"><b>'.nformat($totalb).'</b></td>
					';
			}else{
				$linea .= '
					<td style="text-align:right;background:#C7FC99;"><b><b>'.nformat($totalb).'</b></td>
					';
			}
			$detalle = $linea.$detalle;
		}

		$cambioi = 0;
		if (abs(round($total,2))>0) $cambioi = round($totalb,2)/round($total,2);
		$encab  = '
		<table style="width:100%;border-collapse:collapse;padding:0px;">
			<tr>
				<td style="align:right;font-size:12pt;font-weight:bold;">'.$this->monemas.':</td>
				<td style="text-align:center;font-size:10pt;font-weight:bold;color:#107710;">'.nformat($debe).'</td>
				<td style="text-align:center;font-size:10pt;font-weight:bold;color:#107710;">'.nformat($haber).'</td>
		';

		if ($total>0){
			$encab .= '
				<td style="text-align:right;font-size:10pt;font-weight:bold;background:#FF0000;color:white;">'.nformat($total).'</td>
			';
		}else{
			$encab .= '
				<td style="text-align:right;font-size:10pt;font-weight:bold;background:#008000;color:white;">'.nformat($total).'</td>
			';
		}

		$encab  .= '
				<td style="align:right;font-size:12pt;font-weight:bold;">Bs.:</td>
				<td style="text-align:center;font-size:10pt;font-weight:bold;">'.nformat($debeb).'</td>
				<td style="text-align:center;font-size:10pt;font-weight:bold;">'.nformat($haberb).'</td>
		';

		if ($totalb>0){
			$encab .= '
				<td style="text-align:right;font-size:10pt;font-weight:bold;background:#FF0000;color:white;">'.nformat($totalb).'</td>
			';
		}else{
			$encab .= '
				<td style="text-align:right;font-size:10pt;font-weight:bold;background:#008000;color:white;">'.nformat($totalb).'</td>
			';
		}
		$encab .= '
				<td style="text-align:center;font-size:10pt;font-weight:bold;background:#FAFA4C;">Cotizado '.$this->monemas.': '.nformat($presup['presup']).'</td>
		';
				
		$encab .= '
			</tr>
		</table>
		<table id="detalle">
			<caption style="border:1px solid grey;font-size:12pt;text-align:center;font-weight:bold;background:#CFCFCF;color:#395D77;">ESTADO DE CUENTA <a href="#" onclick="impriedo(\''.$localiza.'\')">'.img(array('src'=>'assets/default/images/print.png','height'=>20,'alt'=>'Imprimir','title'=>'Imprimir','border'=>'0')).'</a></caption>
			<tr style="border:1px solid grey;font-size:9pt;text-align:center;font-weight:bold;background:#167228;color:#FFFFFF;">
				<td>*</td>
				<td>&nbsp;</td>
				<td>Cod.</td>
				<td>Hab.</td>
				<td>Fecha</td>
				<td>Referencia</td>
				<td>Descripci&oacute;n</td>
				<td>Monto '.$this->monemas.'</td>
				<td>Saldo '.$this->monemas.'</td>
				<td>Monto </td>
				<td>Saldo </td>
			</tr>
			'.$detalle.'		</table>';

		return $encab;
	}

	//******************************************************************
	// Presupuesto
	function presup($localiza){
		$mSQL = '
		SELECT   
			DATEDIFF(a.fecha_ou,a.fecha_in) dias, 
			if(a.pcamaad =0,b.preciod1,a.pcamaad )*COALESCE(a.camaad,   0) cama, 
			if(a.pcodesa =0,c.preciod1,a.pcodesa )*COALESCE(a.desayuno, 0) desayuno, 
			if(a.pcodesan=0,d.preciod1,a.pcodesan)*COALESCE(a.desayunon,0) desayunon, 
			a.montop tarifa, 
			(
				(a.montop-ROUND(a.montop*a.descu/100,2))+
				if(a.pcamaad =0,b.preciod1,a.pcamaad )*COALESCE(a.camaad,   0)+
				if(a.pcodesa =0,c.preciod1,a.pcodesa )*COALESCE(a.desayuno, 0)+
				if(a.pcodesan=0,d.preciod1,a.pcodesan)*COALESCE(a.desayunon,0)
			)*
			DATEDIFF(a.fecha_ou,a.fecha_in) presup,
			(
				(e.precio-ROUND(a.precio*a.descu/100,2))+
				b.preciod1*COALESCE(a.camaad,   0)+
				c.preciod1*COALESCE(a.desayuno, 0)+
				d.preciod1*COALESCE(a.desayunon,0)
			)*
			DATEDIFF(a.fecha_ou,a.fecha_in) actual
		FROM hres a
		JOIN sinv b ON b.codigo="CAMA"
		JOIN sinv c ON c.codigo = if(a.codesa ="","DESY", a.codesa)
		JOIN sinv d ON d.codigo = if(a.codesan="","DESY", a.codesan)
		JOIN prec e ON a.tarifa = e.codigo AND a.lista=e.lista
		WHERE localiza=?';

		$pres = $this->datasis->damereg($mSQL, $localiza);
		if (empty($pres))
			$pres = ['dias'=>0, 'cama'=>0, 'desayuno'=>0, 'tarifa'=>0, 'presup'=>0];

		return $pres;
	}

	//******************************************************************
	// Genera Menu Izquierdo de Reservaciones
	function genelistar(){
		$lista  = '
		<table>
			<tr>Fecha</tr>
			<tr>
				<div id="dfecha"></div>
			</tr><tr>
				Habitacion
			</tr><tr>
				<div id="dhabi"></div>
			</tr>
		</table>';
		
		$lista  = '
		<table>
			<tr>
				<th><h2>OPCIONES</h2></th>
			</tr>
			<tr>
				<td><button style="width:100px;" onclick="cargodiario()">Cargo Diario, fin de dia</button></td>
			</tr>
			<tr>
				<td><button style="width:100px;">Listados y Reportes</button></td>
			</tr>
			<tr>
				<td><button style="width:100px;">Ingreso lista de status de habitaciones</button></td>
			</tr>
			<tr>
				<td><button style="width:100px;">Cierre de Cajero</button></td>
			</tr>
			<tr>
				<td><button style="width:100px;" onclick="refresca()">Refrescar Rack</button></td>
			</tr>
		</table>';
		return $lista;
		
	}

	//******************************************************************
	// Instalar 
	function instalar(){
		$campos=$this->db->list_fields('hres');
		if ( !in_array('id', $campos) ) {
			$mSQL = '
			ALTER TABLE hres
				ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER fturno,
				DROP PRIMARY KEY,
				ADD UNIQUE INDEX localizador (localiza),
				ADD PRIMARY KEY (id)
			';
			$this->db->query($mSQL);
		};
		if(!in_array('transac', $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN transac  VARCHAR(8)');
		if(!in_array('descu',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN descu    DECIMAL(10,2) NULL DEFAULT "0"');
		if(!in_array('nacio',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN nacio    DATE');
		if(!in_array('usuario', $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN usuario  VARCHAR(12)');
		if(!in_array('credito', $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN credito  VARCHAR(1)    NULL DEFAULT "0"');
		if(!in_array('grupo',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN grupo    VARCHAR(4)    NULL DEFAULT ""');
		if(!in_array('walkin',  $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN walkin   VARCHAR(1)    NULL DEFAULT "N"');
		if(!in_array('early',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN early    VARCHAR(1)    NULL DEFAULT "N"');
		if(!in_array('pcamaad', $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN pcamaad  DECIMAL(15,2) NULL DEFAULT "0"');
		if(!in_array('pcodesa', $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN pcodesa  DECIMAL(15,2) NULL DEFAULT "0"');
		if(!in_array('pcodesan',$campos)) $this->db->query('ALTER TABLE hres ADD COLUMN pcodesan DECIMAL(15,2) NULL DEFAULT "0"');

		$campos=$this->db->list_fields('smov');
		if(!in_array('nroex',    $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN nroex     VARCHAR(15) NULL AFTER ncredito');
		if(!in_array('localiza', $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN localiza  VARCHAR(8)  NULL DEFAULT NULL');

		$campos=$this->db->list_fields('hcon');
		if(!in_array('transac', $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN transac VARCHAR(8)');
		if(!in_array('totab',   $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN totab   DECIMAL(17,2)');
		if(!in_array('ivab',    $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN ivab    DECIMAL(17,2)');
		if(!in_array('estampa', $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN estampa DATE NULL DEFAULT CURDATE()');
		if(!in_array('usuario', $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN usuario VARCHAR(12) NULL DEFAULT NULL');
		if(!in_array('factura', $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN factura VARCHAR(8)');
		if(!in_array('id',      $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN id INT  NULL AUTO_INCREMENT AFTER `factura`, ADD PRIMARY KEY (id)');
		if(!in_array('idrela',  $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN idrela  INT NULL DEFAULT 0');
		if(!in_array('marca',   $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN marca   CHAR(1)  NULL DEFAULT "N"');
		if(!in_array('atota',   $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN atota   DECIMAL(17,2) NULL DEFAULT 0');
		if(!in_array('atotab',  $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN atotab  DECIMAL(17,2) NULL DEFAULT 0');

		$campos = $this->db->list_fields('snte');
		if(!in_array('localiza', $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN localiza VARCHAR(8) NULL DEFAULT NULL COMMENT "LOCALIZADOR DE HOTEL"');
		if(!in_array('parcial',  $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN parcial CHAR(1)    NULL DEFAULT "N"');
		if(!in_array('prefac',   $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN prefac  VARCHAR(8) NULL DEFAULT NULL COMMENT "Numero de prefactura"');

		// Diario de cargos
		if($this->datasis->dameval('SELECT COUNT(*) FROM diario') == 0){
			$mSQL='INSERT INTO diario SET fecha=CURDATE(), cuentas=0, monto=0, ocupacion=0, cajero="", dia=CURDATE(), hora=CURTIME()';
			$this->db->query($mSQL);
		}
		
		$campos = $this->db->list_fields('hgas');
		if (!in_array('grupo',  $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN grupo  VARCHAR(4) NULL DEFAULT NULL');
		if (!in_array('notae',  $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN notae  CHAR(1)    NULL DEFAULT "N"');
		if (!in_array('reser',  $campos)) $this->db->query('ALTER TABLE hgas ADD COLUMN reser  CHAR(1)    NULL DEFAULT "N"');

		$campos = $this->db->list_fields('habi');
		if(!in_array('dota1',$campos))   $this->db->query('ALTER TABLE habi ADD COLUMN dota1   VARCHAR(50)');
		if(!in_array('dota2',$campos))   $this->db->query('ALTER TABLE habi ADD COLUMN dota2   VARCHAR(50)');
		if(!in_array('dota3',$campos))   $this->db->query('ALTER TABLE habi ADD COLUMN dota3   VARCHAR(50)');
		if(!in_array('dota4',$campos))   $this->db->query('ALTER TABLE habi ADD COLUMN dota4   VARCHAR(50)');
		if(!in_array('dota5',$campos))   $this->db->query('ALTER TABLE habi ADD COLUMN dota5   VARCHAR(50)');
		if(!in_array('tarifa',$campos))  $this->db->query('ALTER TABLE habi ADD COLUMN tarifa  VARCHAR(3)');
		if(!in_array('plazas',$campos))  $this->db->query('ALTER TABLE habi ADD COLUMN plazas  INT(11)');
		if(!in_array('comodin',$campos)) $this->db->query('ALTER TABLE habi ADD COLUMN comodin CHAR(1) NULL DEFAULT "N"');

		$campos=$this->db->list_fields('grcl');
		if(!in_array('publico',$campos)) $this->db->query("ALTER TABLE grcl ADD COLUMN publico CHAR(1) NOT NULL DEFAULT 'S' COMMENT 'Grupos que puedan ser asignados al publico en general'");

		// Rrevisa la dimension tiempo
		$this->datasis->dim_tiempo(date('Y')-1);

		// Agrega grupo DEIN
		$ivas = $this->datasis->ivaplica();
		$esta = $this->datasis->dameval('SELECT COUNT(*) CANA FROM grup WHERE grupo="DEIN"');
		if ($esta == 0){
			// Busca la linea
			$lindep = $this->datasis->damereg('SELECT depto, linea FROM line WHERE descrip="MENU"');
			if (!empty($lindep)){
				$data = [
					'grupo'    => 'DEIN',
					'nom_grup' => 'DESAYUNOS INCLUIDOS',
					'tipo'     => 'I',
					'comision' => 0.00,
					'linea'    => $lindep['linea'],
					'depto'    => $lindep['depto'],
					'status'   => 'A',
					'orden'    => 'AA',
					'ubica'    => 'N',
				];
				$this->db->insert('grup',$data);
			}
		}

		// Agrega desayuno
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM hgas WHERE cod_gas="DESY"');
		if ($hay == 0){
			$data = [
				'cod_gas' => 'DESY',
				'descrip' => 'DESAYUNO',
				'monto'   => 5,
				'porcent' => 0,
				'iva'     => $ivas['tasa'],
				'imptur'  => 0.00,
				'cargo'   => 'S',
				'codigo'  => 'DESY',
				'fijo'    => 'S',
				'orden'   => 'ZZ',
				'grupo'   => '',
				'notae'   => 'N'
			];
			$this->db->insert('hgas',$data);
		}

		// Agrega cama adicional
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM hgas WHERE cod_gas="CAMA"');
		if ($hay == 0){
			$data = [
				'cod_gas' => 'CAMA',
				'descrip' => 'CAMA ADICIONAL',
				'monto'   => 10,
				'porcent' => 0,
				'iva'     => $ivas['tasa'],
				'imptur'  => 0.00,
				'cargo'   => 'S',
				'codigo'  => 'CAMA',
				'fijo'    => 'S',
				'orden'   => 'ZZ',
				'grupo'   => '',
				'notae'   => 'N'
			];
			$this->db->insert('hgas',$data);
		}

		// Agrega early checkin
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM hgas WHERE cod_gas="EACI"');
		if ($hay == 0){
			$data = [
				'cod_gas' => 'EACI',
				'descrip' => 'EARLY CHECKIN',
				'monto'   => 10,
				'porcent' => 30,
				'iva'     => $ivas['tasa'],
				'imptur'  => 0.00,
				'cargo'   => 'S',
				'codigo'  => 'EACI',
				'fijo'    => 'N',
				'orden'   => 'ZZ',
				'grupo'   => '',
				'notae'   => 'N'
			];
			$this->db->insert('hgas',$data);
		}

		// Agrega late checkout
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM hgas WHERE cod_gas="LTCO"');
		if ($hay == 0){
			$data = [
				'cod_gas' => 'LTCO',
				'descrip' => 'LATE CHECKOUT',
				'monto'   => 10,
				'porcent' => 30,
				'iva'     => $ivas['tasa'],
				'imptur'  => 0.00,
				'cargo'   => 'S',
				'codigo'  => 'LTCO',
				'fijo'    => 'N',
				'orden'   => 'ZZ',
				'grupo'   => '',
				'notae'   => 'N'
			];
			$this->db->insert('hgas',$data);
		}
		// Arregla sinv
		$this->datasis->genehgas();
	}
}
?>
