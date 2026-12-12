<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * ProteoERP
 *
 * @autor    Carlos Piña
 * @license  GNU GPL v3
*/
class Ticketcli extends Controller {
	var $url ='ticket/ticketcli/';
	
	function Ticket(){
		parent::Controller();
		
	}
	
	function index(){
		$this->instalar();
		$this->load->view('view_ticketcli');
	}
	
	//******************************************************************
	//Busca el cliente en scli
	//
	function buscacliente(){
		// Array paso json
		$data  = array();
	
		//Valores
		$rifci = $this->input->post('rifci');
		
		//Query
		$mSQL = 'SELECT nombre FROM scli WHERE rifci = "'.$rifci.'"';
		$dbnombre = $this->datasis->dameval($mSQL);
		
		//Valores devueltos
		$data['dbnombre'] = $dbnombre;
		
		echo json_encode($data);
	}
	
	//******************************************************************
	//Busca clave en valores de opcion preferencial
	//
	function claveprefen(){
		// Array paso json
		$data  = array();
		
		//Query
		$clave = $this->datasis->traevalor('TICKETCLAVE','Clave ticket preferencial');
		
		//Valores devueltos
		$data['clave'] = $clave;
		
		echo json_encode($data);
	}
	
	//******************************************************************
	//Guarda el ticket en BD
	//
	function guardaticket(){
		date_default_timezone_set('America/Caracas');

		//Valores
		$rifci	= $this->input->post('rifci');
		$cadena = $this->input->post('cadena');
		$tipo	= $this->input->post('tipo');
		$fecha	= date('Y-m-d');
		$hora	= date('H:i:s');
		$codcli	= $this->datasis->dameval('SELECT cliente FROM scli WHERE rifci = "'.$rifci.'"');
		$nombre	= $this->datasis->dameval('SELECT nombre  FROM scli WHERE rifci = "'.$rifci.'"');
		
		//Guarda en BD
		$data=array();
		if($tipo<>'J'){
			$data['ticket']		= $cadena;
			$data['codcli']		= $codcli;
			$data['nombre']		= $nombre;
			$data['tipo']		= $tipo;
			$data['status']		= 'E';
			$data['fecha']		= $fecha;
			$data['solicitud']	= $hora;
		}else{
			$data['ticket']		= $cadena;
			$data['codcli']		= $codcli;
			$data['nombre']		= $nombre;
			$data['tipo']		= $tipo;
			$data['status']		= 'F';
			$data['fecha']		= $fecha;
			$data['solicitud']	= $hora;
			$data['factura']	= $hora;
			$data['pfactura']	= 'DT';
			$data['ufactura']	= $this->session->userdata('usuario');
		}
		
		$this->db->insert('tickett',$data);
	}
	
	//******************************************************************
	//Comprueba clave preferencial
	//
	function clavepre(){
		// Array paso json
		$data  = array();
		
		//Valores
		$clavep	= $this->input->post('clavep');
		$clavev = $this->datasis->traevalor('TICKETCLAVE','Clave ticket preferencial');
		
		//Query
		if(!empty($clavep)){
			if($clavep==$clavev){
				$iguales = 'S';
			}else{
				$iguales = 'N';
			}
		}
		
		//Valores devueltos
		$data['iguales'] = $iguales;
		
		echo json_encode($data);
	}
	
	//******************************************************************
	//Revisa si existe el ticket
	//
	function ticketduplicado(){
		//Valores
		$cadena = $this->input->post('cadena');
		$fecha	= date('Y-m-d');
		
		//Query
		$mSQL = 'SELECT COUNT(*) FROM tickett WHERE ticket = "'.$cadena.'" AND status<>"F" AND fecha = "'.$fecha.'"';
		$sql  = $this->datasis->dameval($mSQL);
		if($sql>0){
			$existe = 'S';
		}else{
			$existe = 'N';
		}
		
		//Valores devueltos
		$data['existe'] = $existe;
		
		echo json_encode($data);
	}
	
	function instalar(){
		$this->datasis->traevalor('TICKETCLAVE','Clave ticket preferencial');
		
		if (!$this->db->table_exists('tickett')) {
		$mSQL = "CREATE TABLE `tickett` (
			`ticket` VARCHAR(10) NULL DEFAULT NULL COMMENT 'NUMERO DEL TICKET' COLLATE 'utf8mb4_general_ci',
			`codcli` VARCHAR(5) NULL DEFAULT NULL COMMENT 'CODIGO DEL CLIENTE' COLLATE 'utf8mb4_general_ci',
			`nombre` VARCHAR(100) NULL DEFAULT NULL COMMENT 'NOMBRE DEL CLIENTE' COLLATE 'utf8mb4_general_ci',
			`tipo` VARCHAR(1) NULL DEFAULT 'T' COMMENT '(T)TOTAL ATENCION (P)PREFERENCIAL (F)FIN (S)SOLO PRECIOS (C)COTIZACIONES (J)DIRECTO A CAJA' COLLATE 'utf8mb4_general_ci',
			`status` VARCHAR(1) NULL DEFAULT 'E' COMMENT '(E)ESPERA (F)BARRA DE FACTURACION (C)CAJA (F)FIN DEL PROCESO' COLLATE 'utf8mb4_general_ci',
			`ufactura` VARCHAR(12) NULL DEFAULT NULL COMMENT 'USUARIO FACTURADOR' COLLATE 'utf8mb4_general_ci',
			`ucaja` VARCHAR(12) NULL DEFAULT NULL COMMENT 'USUARIO CAJA' COLLATE 'utf8mb4_general_ci',
			`pfactura` VARCHAR(2) NULL DEFAULT NULL COMMENT 'PUESTO DE FACTURACION QUE ATIENDE' COLLATE 'utf8mb4_general_ci',
			`pcaja` VARCHAR(2) NULL DEFAULT NULL COMMENT 'PUESTO DE CAJA QUE ATIENDE' COLLATE 'utf8mb4_general_ci',
			`fecha` DATE NOT NULL DEFAULT '0000-00-00' COMMENT 'FECHA DEL MOVIMIENTO',
			`solicitud` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'HORA DE SOLICITUD DEL TICKET',
			`factura` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'HORA DE ATENCION EN BARRA',
			`caja` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'HORA DE ATENCION EN CAJA',
			`fin` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'HORA DE FINALIZADO TODO',
			`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID PRINCIPAL',
			PRIMARY KEY (`id`) USING BTREE,
			INDEX `ticket` (`ticket`) USING BTREE,
			INDEX `fecha` (`fecha`) USING BTREE,
			INDEX `status` (`status`) USING BTREE,
			INDEX `tipo` (`tipo`) USING BTREE)
			COMMENT='Turno de Tickets Atencion Clientes'
			COLLATE='utf8mb4_general_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
	}
}
?>
