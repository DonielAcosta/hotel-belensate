<?php

class Maqfiscal extends Controller {

	function __construct(){
		parent::__construct();
	}

	function index(){
		echo '<h1>MAQFISCAL</h1h1>';

	}
	
	function traer($caja=''){
		$this->instalar();
		header('Content-Type: application/json');
	
		if (empty($caja)) {
			echo json_encode(["status" => "error", "mensaje" => "Falta parametro caja"]);
			exit;
		}
		$dbcaja = $this->db->escape($caja); 
		// Busca el documento más antiguo PENDIENTE para esa caja
		$mSQL   = "SELECT id, tipo, comandos FROM cola_fiscal WHERE caja = ${dbcaja} AND estado = 'pendiente' ORDER BY id ASC LIMIT 1";
		$impri  = $this->datasis->damereg($mSQL);
	
		if ($impri) {
			// Hay factura pendiente, se envia Rust
			echo json_encode([
				"status"   => "pendiente",
				"id"       => $impri['id'],
				"tipo"     => $impri['tipo'],
				"comandos" => $impri['comandos']
			]);
		} else {
			// No hay nada, Rust seguirá durmiendo
			echo json_encode(["status" => "vacia"]);
		}
	}

	//******************************************************************
	//
	function recibe(){
		$this->instalar();
		header('Content-Type: application/json');
		// Leemos el JSON que envía Rust
		$input = json_decode(file_get_contents('php://input'), true);
	
		$id        = $input['id'] ?? null;
		$estado    = $input['estado'] ?? 'fallida'; // 'ok' o 'error'
		$respuesta = json_encode($input); // Guarda la respuesta 

		if ($id) {
			// Actualiza la cola
			$mSQL = "UPDATE cola_fiscal SET estado = ?, respuesta = ? WHERE id = ?";
			$this->db->query($mSQL, [$estado, $respuesta, $id]);
			if($input['estado'] == 'ok' )
				$numero = trim(str_replace(['Ref:','ND','NC','D','F'],'',$input['mensaje']));
				if ($input['tipo_documento'] == 'FC'){
					$this->db->where('tipo_doc','F');
					$this->db->where('numero',$numero);
					$this->db->update('sfac', ['nfiscal'=>$input['numero_fiscal'], 'maqfiscal'=>$input['serial'] ] );
					//memowrite($this->db->last_query());
					
				} else if($input['tipo_documento'] == 'NC'){
					$this->db->where('numero',$numero);
					$this->db->where('tipo_doc','NC');
					$this->db->update('smov', ['nfiscal'=>$input['numero_fiscal'], 'maqfiscal'=>$input['serial'] ] );
					//memowrite($this->db->last_query());

					if(substr($input['mensaje'],0,6) == 'Ref: D'){
						$this->db->where('numero',$numero);
						$this->db->where('tipo_doc','D');
						$this->db->update('sfac', ['nfiscal'=>$input['numero_fiscal'], 'maqfiscal'=>$input['serial'] ] );
						//memowrite($this->db->last_query());
					}
					
				} else if($input['tipo_documento'] == 'ND'){
					$this->db->where('numero',$numero);
					$this->db->where('tipo_doc','ND');
					$this->db->update('otin', ['nfiscal'=>$input['numero_fiscal'], 'maqfiscal'=>$input['serial'] ] );
					//memowrite($this->db->last_query());
				}
			echo json_encode(["status" => "ok"]);
		} else {
			echo json_encode(["status" => "error", "mensaje" => "Falta ID"]);
		}
	}
	
	//******************************************************************
	// 
	function pulso(){
		$this->instalar();
		header('Content-Type: application/json');

		// Recibimos el estado de Rust
		 $input  = json_decode(file_get_contents('php://input'), true);
		 $caja   = $input['caja_id'] ?? null;
		 $estado = $input['estado'] ?? 'offline';
		 $serial = $input['serial'] ?? null;
		 $ip     = $input['ip'] ?? null;
		 

		if (empty($caja)) { echo json_encode(["error" => "Falta caja"]); exit; }

		// Usamos INSERT ... ON DUPLICATE KEY UPDATE (Upsert)
		// Si la caja existe, actualiza la hora y estado. Si no, la crea.
		 $mSQL = "INSERT INTO estatus_fiscal (caja_id, estado, ultima_vista, serial_impresora, ip) 
				  VALUES (?, ?, NOW(), ?, ?) 
				  ON DUPLICATE KEY UPDATE 
				  estado = VALUES(estado), 
				  ultima_vista = NOW(), 
				  serial_impresora = VALUES(serial_impresora),
				  ip = VALUES(ip)";

		 $this->db->query($mSQL,[$caja, $estado, $serial, $ip]);
		 //$stmt->execute([$caja, $estado, $serial]);

		echo json_encode(["status" => "ok"]);	
	}

	//******************************************************************
	// Status de la caja
	function status_caja($caja = ''){
		$this->instalar();
		header('Content-Type: application/json');

		$fiscal = $this->datasis->traevalor('IMPFISCAL','Indica si se usa o no impresoras fiscales, esto activa opcion para cierre X y Z (s/N)','SFAC');
		if ( $fiscal <> 'S') {
			echo json_encode(["online" => true]);
			return;
		}
		
		if (empty($caja)) { echo json_encode(["online" => false]); return; }
		$dbcaja = $this->db->escape($caja);
		
		// Pregunta: Cuándo fue la última vez que esta caja reportó estar viva?
		// Le damos una tolerancia de 45 segundos (por si hay lag de red)
		$mSQL = "
			SELECT estado, serial_impresora 
			FROM estatus_fiscal 
			WHERE caja_id = ${dbcaja} AND ultima_vista > DATE_SUB(NOW(), INTERVAL 45 SECOND)
		";
		$row = $this->datasis->damereg($mSQL);
		
		if ($row) {
			// Si hay registro reciente, está online
			echo json_encode([
				"online" => true,
				"estado" => $row['estado'],
				"serial" => $row['serial_impresora']
			]);
		} else {
			// Si no hay registro reciente o nunca ha reportado, está offline
			echo json_encode(["online" => false]);
		}
	}

	//**************************************************************
	// Recibe configuracion
	function rec_config($caja='01'){
		$this->instalar();
		$this->db->query('UPDATE mfiscal SET ubica=now() WHERE id=1');
		$confi = $this->datasis->damereg('SELECT * FROM mfiscal WHERE caja_id="01" ORDER BY estampa DESC, hora DESC LIMIT 1');
		$confi = [
			"port"         => $confi['port'],
			"serialport"   => (int)($confi['serialport'] ?? 9600),
			"data_bits"    => $confi['data_bits'],
			"parity"       => $confi['parity'],
			"stop_bits"    => (int)($confi['stop_bits'] ?? 1),
			"timeout"      => (int)($confi['timeout'] ?? 2),
			"cts_ignore"   => (bool)($confi['cts_ignore'] ?? true),
			"formato"      => $confi['formato'],
			"url_nube"     => $confi['url_nube'],
			"numero_serie" => $confi['numero_serie'],
			"dominio"      => $confi['dominio'],
			"caja_id"      => $confi['caja_id']
		];
		http_response_code(200);
		header('content-Type: application/json');
		echo json_encode($confi);
		
	}
		
	//**************************************************************
	// Envia configuracion
	function env_config(){
		$this->instalar();
		header('Content-Type: application/json');

		// Recibimos el estado de Rust
		 $input  = json_decode(file_get_contents('php://input'), true);
		 $caja   = $input['caja_id'] ?? null;

		if (empty($caja)) { echo json_encode(["error" => "Falta caja"]); exit; }

		// Usamos INSERT 
		$this->db->insert('mfiscal', $input);
		echo json_encode(["status" => "ok"]);	
	}
	
	
	//******************************************************************
	// Crea las tablas
	function instalar() {
		if(!$this->db->table_exists('cola_fiscal')){
			$mSQL = "
			CREATE TABLE cola_fiscal (
				caja       VARCHAR(5) NOT NULL COMMENT 'Identificador de la PC',
				comandos   TEXT       NOT NULL COMMENT 'Texto crudo de la factura',
				estado     ENUM('pendiente','procesada','fallida') NOT NULL DEFAULT 'pendiente',
				respuesta  TEXT           NULL DEFAULT NULL COMMENT 'JSON con la respuesta de la impresora',
				created_at DATETIME       NULL DEFAULT current_timestamp(),
				updated_at DATETIME       NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				id         INT(11)    NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX caja_estado (caja, estado)
			)";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('cola_fiscal');
		if(!in_array('tipo' ,$campos)) $this->db->query("ALTER TABLE cola_fiscal ADD COLUMN tipo ENUM('factura', 'comando') NOT NULL DEFAULT 'factura' AFTER caja");
	
		if(!$this->db->table_exists('estatus_fiscal')){
			$mSQL = "
				CREATE TABLE estatus_fiscal (
					caja_id          VARCHAR(5)  NOT NULL PRIMARY KEY,
					estado           ENUM('online','offline','imprimiendo') NOT NULL DEFAULT 'offline',
					ultima_vista     DATETIME    NOT NULL,
					serial_impresora VARCHAR(20) NULL DEFAULT NULL,
					ip               VARCHAR(20) NULL DEFAULT NULL
				)
			";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('estatus_fiscal');
		if(!in_array('ip' ,$campos)) $this->db->query("ALTER TABLE estatus_fiscal ADD COLUMN ip VARCHAR(20) NULL DEFAULT NULL AFTER serial_impresora");

		if(!$this->db->table_exists('config_fiscal')){
			$mSQL = "
				CREATE TABLE config_fiscal (
					caja_id          VARCHAR(5)  NOT NULL PRIMARY KEY,
					estado           ENUM('online','offline','imprimiendo') NOT NULL DEFAULT 'offline',
					ultima_vista     DATETIME    NOT NULL,
					serial_impresora VARCHAR(20) NULL DEFAULT NULL,
					ip               VARCHAR(20) NULL DEFAULT NULL
				)
			";
			$this->db->query($mSQL);
		}
		
	
		if(!$this->db->table_exists('mfiscal')){
			$mSQL = "
				CREATE TABLE mfiscal (
					caja_id          VARCHAR(2)   NOT NULL DEFAULT '',
					ubica            VARCHAR(150) NULL DEFAULT NULL,
					status           VARCHAR(1)   NULL DEFAULT NULL,
					port             VARCHAR(6)   NULL DEFAULT NULL,
					serialport       INT(11)      NULL DEFAULT NULL,
					data_bits        VARCHAR(6)   NULL DEFAULT NULL,
					parity           VARCHAR(8)   NULL DEFAULT NULL,
					stop_bits        INT(11)      NULL DEFAULT NULL,
					timeout          INT(5)       NULL DEFAULT NULL,
					cts_ignore       TINYINT(1)   NULL DEFAULT NULL,
					formato          VARCHAR(1)   NULL DEFAULT NULL,
					url_nube         VARCHAR(150) NULL DEFAULT NULL,
					numero_serie     VARCHAR(20)  NULL DEFAULT NULL,
					dominio          VARCHAR(150) NULL DEFAULT NULL,
					estampa          DATE         NULL DEFAULT curdate(),
					usuario          VARCHAR(20)  NULL DEFAULT 'FISCAL',
					hora             VARCHAR(10)  NOT NULL DEFAULT curtime(),
					id               INT(11) NOT  NULL AUTO_INCREMENT,
					PRIMARY KEY (id) 
				)
				ENGINE=MyISAM
			";
			$this->db->query($mSQL);
		}



	}
}
