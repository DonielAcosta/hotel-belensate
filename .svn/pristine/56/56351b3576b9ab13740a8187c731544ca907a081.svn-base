<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);


class C_trancerca extends Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */

	public function entrega(){
		Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
		$this->instalar();
        $len=$this->input->post('len');
		$cod =$this->input->post('cod');
		$fecha=$this->input->post('fecha');
		$uuid=$this->input->post('uuid');
		$location=$this->input->post('location');
		

		$this->load->model('m_trancerca');

		for ($i=0; $i < $len; $i++) { 

			$datos=array(
				"cod" => $cod[$i],
				"fecha" => $fecha[$i],
				"uuid" => $uuid,
				"location" => $location[$i]
			);
				$resp1=$this->m_trancerca->bultos($datos);
				$this->m_trancerca->log($datos);
		}
		
			
				echo $resp1;
			
			

	}
 

	public function transbordo(){
		Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
		$this->instalar();
        $len=$this->input->post('len');
		$cod =$this->input->post('cod');
		$fecha=$this->input->post('fecha');
		$uuid=$this->input->post('uuid');
		$location=$this->input->post('location');
		

		$this->load->model('m_trancerca');

		for ($i=0; $i < $len; $i++) { 

			$datos=array(
				"cod" => $cod[$i],
				"fecha" => $fecha[$i],
				"uuid" => $uuid,
				"location" => $location[$i]
			);
				$resp1=$this->m_trancerca->transbordo($datos);
				$this->m_trancerca->log($datos);
		}
		
			
				echo $resp1;
			
			

	}


public function imei() {

		Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
		$this->instalar();
        $len=$this->input->post('len');
		$cod =$this->input->post('cod');
		$fecha=$this->input->post('fecha');
		$uuid=$this->input->post('uuid');
		$cedula =$this->input->post('cedula');
		$location=$this->input->post('location');

		$this->load->model('m_trancerca');	

		$data=array(
				"cedula" => $cedula,
				"uuid" => $uuid
			);
				$resp1=$this->m_trancerca->uuid($data);

		if ($resp1>0) {

			for ($i=0; $i < $len; $i++) { 

				$datos=array(
					"cod" => $cod[$i],
					"fecha" => $fecha[$i],
					"uuid" => $uuid,
					"location" => $location[$i]
				);
					$resp2=$this->m_trancerca->bultos($datos);
			}
			
			echo $resp2;
				
			
		}
	        

}

public function imei2() {

	Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
	Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
	Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
	$this->instalar();
	$len=$this->input->post('len');
	$cod =$this->input->post('cod');
	$fecha=$this->input->post('fecha');
	$uuid=$this->input->post('uuid');
	$cedula =$this->input->post('cedula');
	$location=$this->input->post('location');

	$this->load->model('m_trancerca');	

	$data=array(
			"cedula" => $cedula,
			"uuid" => $uuid
		);
			$resp1=$this->m_trancerca->uuid($data);

	if ($resp1>0) {

		for ($i=0; $i < $len; $i++) { 

			$datos=array(
				"cod" => $cod[$i],
				"fecha" => $fecha[$i],
				"uuid" => $uuid,
				"location" => $location[$i]
			);
				$resp2=$this->m_trancerca->transbordo($datos);
		}
		
		echo $resp2;
			
		
	}
		

}

function gripitrudt(){
	Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
	Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
	Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
	$uuid=$this->input->post('uuid');
	$bd1=$this->db->query("SELECT codigo, CONCAT(nacional,cedula) cedula FROM pers WHERE uuid='$uuid'");
	$dt1=$bd1->row_array();

	if ($bd1->num_rows() > 0) {
			$html='';
			$bd=$this->db->query("SELECT DISTINCT nom, id FROM gudt");
			$bd3=$this->db->query("SELECT codigo, CONCAT(descrip, '', placa) nom FROM flota");
			$html.='
			<table id="table" class="w3-table-all w3-hoverable w3-centered">
                    <tr>
                        <td class="w3-barras">Flota:</td>
                        <td><select class="w3-select" id="flota">
                            <option value="" selected disabled>Seleccione</option>
			';
			foreach ($bd3->result_array() as $dt3) {
				$html.=' <option value="'.$dt3['codigo'].'">'.$dt3['nom'].'</option>';
			}

			$html.='
			</select></td>
			</tr>
			</table><br>
			';
			
			foreach ($bd->result_array() as $dt){
				$html.='
				<table id="table" class="w3-table-all w3-hoverable w3-centered">
				<caption class="w3-barras w3-text-white">'.$dt['nom'].'</caption>';

				$bd2=$this->db->query("SELECT descrip, id FROM pudt WHERE idgudt='".$dt['id']."' order by id");
				foreach ($bd2->result_array() as $dt2) {
					
					$html.='<tr class="w3-text-black">
							<td>'.$dt2['descrip'].'</td>
							<td><select class="w3-select" name="condi">
							<option value="" disabled selected>Seleccione</option>
							<option value="B">Bueno</option>
							<option value="R">Regular</option>
							<option value="M">Malo</option>
							</select</td>
							<td><input class="w3-check" type="checkbox" name="check"></td>
							<input type="hidden" value="'.$dt2['id'].'" name="idpudt">
							</tr>';
				}
				

				$html.='</table>';
			}
			$html.='<br>

			<table id="table" class="w3-table-all w3-hoverable w3-centered">
			<tr>
			<td class="w3-barras">Observaciones:</td>
			<td><textarea id="observ" name="observ" rows="4" placeholder="Descripcion..." maxlength="255" cols="25"></textarea>
			</tr>
			</table>
						
			<input type="hidden" id="user" value="'.$dt1['codigo'].'">
			<input type="hidden" id="cedula" value="'.$dt1['cedula'].'">
			
			';

			echo $html;

	}

	}

function guardar_rev() {
	Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
	Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
	Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
	$this->instalar();
	$this->load->model('m_trancerca');
	$condi=$this->input->post('condi');
	$ipudt=$this->input->post('idpudt');
	$row=$this->input->post('rows');
	$num=$this->datasis->fprox_numero('nrudt');
	$flota=$this->input->post('flota');
	$cedula=$this->input->post('cedula');
	$user=$this->input->post('user');
	$observ=$this->input->post('observ');
	$fecha=date('Y-m-d');
	$hora=date('H:i:s');

	$a=array(
		'num' => $num,
		'cedula' => $cedula,
		'flota' => $flota,
		'fecha' => $fecha,
		'hora' => $hora,
		'user' => $user,
		'observ' => $observ
	);

	$this->m_trancerca->regrev1($a);


	for ($i=0; $i <= $row; $i++) {

		if ($ipudt[$i]>0) {

			$datos=array(
				'condi' => $condi[$i],
				'id' => $ipudt[$i],
				'num' => $num
			);

			$resp=$this->m_trancerca->regrev2($datos);
		}
	
		
	}

	if ($resp>0) {
		echo '1';
	} 

}

function uuidorden() {
	Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
	Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
	Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
	$uuid=$this->input->post('uuid');
	$this->mostrarorden($uuid);
}

function mostrarorden($uuid) {
	
	$bd=$this->db->query("SELECT codigo, CONCAT(nacional,cedula) cedula FROM pers WHERE uuid='$uuid'");
	$dt=$bd->row_array();

	if ($bd->num_rows() > 0) {
		$cont=0;
		$bd2=$this->db->query("SELECT a.id, a.nomcli_org, a.nomcli_des, a.contenido, a.cant, a.entregado, a.codigo, a.googlemap, a.maporg, a.mapdes
		FROM encom AS a 
		JOIN chofer AS b ON a.chofer=b.cedula
		WHERE a.chofer='".$dt['cedula']."' && a.retiro='S' && entregado IS NULL");
		$html='	<table id="table" class="w3-table-all w3-hoverable w3-centered"><tr class="w3-barras"><th>Cliente Origen</th><th>Cliente Destino</th><th>Contenido</th><th>Cantidad</th><th></th></tr>';
		foreach ($bd2->result_array() as $dt2) {
			$cont++;
			$maporg='maporg'.$cont;
			$mapdes='mapdes'.$cont;
			
			$html.='<tr class="w3-text-black">
			<input type="hidden" name="id_orden" value="'.$dt2['id'].'">
			<input type="hidden" id="'.$maporg.'" value="'.htmlentities($dt2['maporg']).'">
			<input type="hidden" id="'.$mapdes.'" value="'.htmlentities($dt2['mapdes']).'">
			<td><a onclick="mostrarmap($(\'#'.$maporg.'\').val())">'.$dt2['nomcli_org'].'</a></td>
			<td><a onclick="mostrarmap($(\'#'.$mapdes.'\').val())">'.$dt2['nomcli_des'].'</a></td>
			<td>'.$dt2['contenido'].'</td>
			<td>'.$dt2['cant'].'</td>
			<td><input class="w3-check" type="checkbox" name="check"></td>
			</tr>
			';

		}

		$html.='</table><input type="hidden" value="'.$dt['codigo'].'" id="codigo">';

		echo $html;
		

	}


}

function guardarorden() {
	Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
	Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
	Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
	$this->instalar();
	$this->load->model('m_trancerca');
	$id=$this->input->post('id');
	$user=$this->input->post('user');
	$google=$this->input->post('google');
	$row=$this->input->post('rows');
	$uuid=$this->input->post('uuid');


	for ($i=0; $i <= $row; $i++) {

		if ($id[$i]>0) {

			$datos=array(
				'id' => $id[$i],
				'user' => $user,
				'google' => $google
			);

			$resp=$this->m_trancerca->ordenretiro($datos);
		}
	
		
	}

	if ($resp>0) {
		$this->mostrarorden($uuid);
	} 
}

function rutatrans() {
	Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
	Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
	Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed

	$bd=$this->db->query("SELECT a.ruta, c.descrip FROM reparto AS a
	JOIN repabulto AS b ON a.id=b.reparto 
	JOIN sclirut AS c ON a.ruta=c.ruta
	WHERE a.tipo='C' GROUP BY a.ruta ORDER BY c.descrip")->result_array();

	$html='<option vaulue="" selected disabled>Seleccione</option>';
	foreach ($bd as $dt) {

		$html.='<option value="'.$dt['ruta'].'">'.$dt['descrip'].'</option>';

	}

	echo $html;

}

function tbultos() {
		
		Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
		
		$ruta=$this->input->post('ruta');
	
		
			$bd=$this->db->query("SELECT COUNT(*) total, c.descrip FROM reparto AS a
			JOIN repabulto AS b ON a.id=b.reparto 
			JOIN sclirut AS c ON a.ruta=c.ruta
			WHERE a.tipo='C' && a.ruta='$ruta' && b.fentrega IS NULL;")->result_array();
			$html='	<table id="table" class="w3-table-all w3-hoverable w3-centered"><tr class="w3-barras"><th>Ruta</th><th>Pendientes</th><th>Procesados</th></tr>';
			foreach ($bd as $dt) {
				
				$html.='<tr class="w3-text-black">
				<td>'.$dt['descrip'].'</td>
				<td>'.$dt['total'].'</td>
				<td id="totalscanner">0</td>
				</tr>
				';

			}

			$html.='</table>';

			echo $html;
			

}

function rutatrans2() {
	Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
	Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
	Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed

	$bd=$this->db->query("SELECT a.id, CONCAT(c.descrip,' ',a.id) descrip FROM reparto AS a
	JOIN repabulto AS b ON a.id=b.reparto 
	JOIN sclirut AS c ON a.ruta=c.ruta
	WHERE a.tipo='C' GROUP BY a.id ORDER BY c.descrip;")->result_array();

	$html='<option vaulue="" selected disabled>Seleccione</option>';
	foreach ($bd as $dt) {

		$html.='<option value="'.$dt['id'].'">'.$dt['descrip'].'</option>';

	}

	echo $html;

}

function tbultos2() {
		
		Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
		
		$id=$this->input->post('ruta');
	
		
			$bd=$this->db->query("SELECT COUNT(*) total, c.descrip FROM reparto AS a
			JOIN repabulto AS b ON a.id=b.reparto 
			JOIN sclirut AS c ON a.ruta=c.ruta
			WHERE a.tipo='C' && a.id='$id' && b.transbordo IS NULL")->result_array();
			$html='	<table id="table" class="w3-table-all w3-hoverable w3-centered"><tr class="w3-barras"><th>Ruta</th><th>Pendientes</th><th>Procesados</th></tr>';
			foreach ($bd as $dt) {
				
				$html.='<tr class="w3-text-black">
				<td>'.$dt['descrip'].'</td>
				<td>'.$dt['total'].'</td>
				<td id="totalscanner">0</td>
				</tr>
				';

			}

			$html.='</table>';

			echo $html;
			

}

public function instalar() {

	if (!$this->db->table_exists('repabulto')) {
		$mSQL="		
		CREATE TABLE `repabulto` (
			`id` INT(11) NOT NULL AUTO_INCREMENT,
			`fecha` DATE NULL DEFAULT NULL COMMENT 'Fecha de Despacho',
			`reparto` INT(11) NULL DEFAULT NULL COMMENT 'Reparto',
			`pedido` VARCHAR(8) NULL DEFAULT NULL COMMENT 'Nro Pedido' COLLATE 'utf8_general_ci',
			`factura` VARCHAR(8) NULL DEFAULT NULL COMMENT 'Nro de Faturas' COLLATE 'utf8_general_ci',
			`bulto` VARCHAR(2) NULL DEFAULT NULL COMMENT 'Nro de Bulto' COLLATE 'utf8_general_ci',
			`preparada` DATETIME NULL DEFAULT NULL COMMENT 'Momento de registro',
			`camion` DATETIME NULL DEFAULT NULL COMMENT 'Momento de montada al camion',
			`usuario1` CHAR(12) NULL DEFAULT NULL COMMENT 'Usuario prepara' COLLATE 'utf8_general_ci',
			`usuario2` CHAR(12) NULL DEFAULT NULL COMMENT 'Usuario de Camion' COLLATE 'utf8_general_ci',
			`documento` VARCHAR(10) NULL DEFAULT NULL COMMENT 'Numero de Documento' COLLATE 'utf8_general_ci',
			`fentrega` DATETIME NULL DEFAULT NULL,
			`codigo` VARCHAR(15) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`googlemap` VARCHAR(100) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			PRIMARY KEY (`id`) ,
			INDEX `fecha` (`fecha`) ,
			INDEX `reparto` (`reparto`) ,
			INDEX `pedido` (`pedido`) ,
			INDEX `factura` (`factura`) 
		)
		COLLATE='utf8_general_ci'
		ENGINE=MyISAM;
		";
		$this->db->query($mSQL);
	}

	if (!$this->db->table_exists('sfacrep')) {
		$mSQL="		
		CREATE TABLE `sfacrep` (
			`tipo_doc` VARCHAR(2) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
			`aliado` VARCHAR(5) NOT NULL DEFAULT '0' COLLATE 'utf8_general_ci',
			`numero` VARCHAR(8) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
			`fecha` DATE NOT NULL DEFAULT '0000-00-00',
			`vence` DATE NULL DEFAULT NULL,
			`vd` VARCHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`cod_cli` VARCHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`sclisucu` INT(11) NULL DEFAULT NULL,
			`rifci` VARCHAR(13) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`nombre` VARCHAR(200) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`direc` VARCHAR(300) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`dire1` VARCHAR(200) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`orden` VARCHAR(10) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`referen` CHAR(1) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`iva` DECIMAL(19,2) NULL DEFAULT NULL,
			`inicial` DECIMAL(19,2) NULL DEFAULT NULL,
			`totals` DECIMAL(19,2) NULL DEFAULT NULL,
			`totalg` DECIMAL(19,2) NULL DEFAULT NULL,
			`status` CHAR(1) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`observa` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`observ1` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`devolu` DECIMAL(19,2) NULL DEFAULT NULL,
			`cajero` VARCHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`almacen` VARCHAR(4) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`peso` DECIMAL(19,2) NULL DEFAULT NULL,
			`factura` VARCHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`pedido` VARCHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`estampa` DATE NULL DEFAULT NULL,
			`hora` VARCHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`nfiscal` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`zona` VARCHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`ciudad` VARCHAR(40) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`comision` DECIMAL(19,2) NULL DEFAULT NULL,
			`pagada` DATE NULL DEFAULT NULL,
			`sepago` CHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
			`dias` DECIMAL(8,2) NULL DEFAULT '0.00',
			`fpago` DATE NULL DEFAULT '0000-00-00',
			`comical` DECIMAL(19,2) NULL DEFAULT '0.00',
			`exento` DECIMAL(19,2) NULL DEFAULT NULL,
			`tasa` DECIMAL(19,2) NULL DEFAULT NULL,
			`reducida` DECIMAL(19,2) NULL DEFAULT NULL,
			`sobretasa` DECIMAL(19,2) NULL DEFAULT NULL,
			`montasa` DECIMAL(19,2) NULL DEFAULT NULL,
			`monredu` DECIMAL(19,2) NULL DEFAULT NULL,
			`monadic` DECIMAL(19,2) NULL DEFAULT NULL,
			`notcred` DECIMAL(19,2) NULL DEFAULT NULL,
			`fentrega` DATE NULL DEFAULT NULL,
			`fpagom` DATE NULL DEFAULT NULL,
			`fdespacha` DATE NULL DEFAULT NULL,
			`udespacha` VARCHAR(12) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`numarma` VARCHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`maqfiscal` VARCHAR(20) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`dmaqfiscal` VARCHAR(20) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`nromanual` VARCHAR(14) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`fmanual` DATE NULL DEFAULT NULL,
			`reiva` DECIMAL(19,2) NULL DEFAULT NULL,
			`creiva` VARCHAR(20) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`freiva` DATE NULL DEFAULT NULL,
			`ereiva` DATE NULL DEFAULT NULL,
			`vexenta` CHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
			`id` INT(11) NOT NULL AUTO_INCREMENT,
			`certificado` VARCHAR(32) NULL DEFAULT NULL COMMENT 'Certificado de exencion de IVA' COLLATE 'utf8_general_ci',
			`maestra` CHAR(8) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`entregado` DATETIME NULL DEFAULT NULL,
			`comiadi` DECIMAL(10,2) NULL DEFAULT '0.00',
			`upago` INT(10) NULL DEFAULT NULL,
			`manual` CHAR(50) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
			`reparto` INT(11) NULL DEFAULT NULL,
			`embalada` CHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
			`fembalada` DATETIME NULL DEFAULT NULL,
			`rcobro` INT(11) NULL DEFAULT '0',
			`descuento` DECIMAL(10,2) NULL DEFAULT '0.00',
			`descu1` DECIMAL(10,2) NULL DEFAULT '0.00',
			`descu2` DECIMAL(10,2) NULL DEFAULT '0.00',
			`descu3` DECIMAL(10,2) NULL DEFAULT '0.00',
			`pagacon` DECIMAL(10,2) NULL DEFAULT '0.00',
			`sprv` VARCHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`basecomi` DECIMAL(17,2) NULL DEFAULT '0.00',
			`repcob` CHAR(2) NULL DEFAULT NULL COMMENT 'Cobro en reparto' COLLATE 'utf8_general_ci',
			`bultos` INT(10) NULL DEFAULT '1',
			`entregable` CHAR(1) NULL DEFAULT 'S' COMMENT 'Si la factura se puede entregar o repartir' COLLATE 'utf8_general_ci',
			`spre` VARCHAR(8) NULL DEFAULT '' COLLATE 'utf8_general_ci',
			`prepara` VARCHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
			`imprepa` VARCHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
			`totalcana` DECIMAL(13,3) NULL DEFAULT '0.000',
			`renglones` INT(11) NULL DEFAULT '0',
			`reduiva` DECIMAL(19,2) NULL DEFAULT '0.00',
			`rebamonto` DECIMAL(17,2) NULL DEFAULT '0.00',
			`fprepa` DATETIME NULL DEFAULT NULL COMMENT 'Hora de Preparacion',
			`fimpre` DATETIME NULL DEFAULT NULL COMMENT 'Hora de impresion de hoja de picking',
			`moneda` VARCHAR(3) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`cambio` DECIMAL(18,2) NULL DEFAULT NULL,
			`dolar` DECIMAL(18,4) NULL DEFAULT '0.0000',
			`dolarcambio` DECIMAL(18,4) NULL DEFAULT '0.0000',
			`guia` VARCHAR(50) NULL DEFAULT NULL COMMENT 'Guia de traslado' COLLATE 'utf8_general_ci',
			`unidades` INT(11) NULL DEFAULT '0' COMMENT 'Cantidad de unidades',
			`envmail` CHAR(1) NULL DEFAULT 'N' COMMENT 'Si se envio por email' COLLATE 'utf8_general_ci',
			`tipofac` CHAR(1) NULL DEFAULT 'I' COMMENT 'Tipo de factura Inv, Serv, Mix' COLLATE 'utf8_general_ci',
			`snteu` VARCHAR(8) NULL DEFAULT NULL COMMENT 'Numero de NE parcial o unica' COLLATE 'utf8_general_ci',
			`comidoc` VARCHAR(8) NULL DEFAULT NULL COMMENT 'Relacion de Pago de Comisiones' COLLATE 'utf8_general_ci',
			`ivad` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'IVA dolar',
			`iniciald` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Inicial dolar',
			`totalsd` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Subtotal dolar',
			`totalgd` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Total dolar',
			`comicald` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Comision dolar',
			`exentod` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Exento dolar',
			`tasad` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Tasa dolar',
			`reducidad` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Reducida dolar',
			`sobretasad` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Sobre tasa dolar',
			`montasad` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Montasa dolar',
			`monredud` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Monredu dolar',
			`monadicd` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Monadic dolar',
			`reivad` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Retencion IVA dolar',
			`comiadid` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Comision adicional dolar',
			`pagacond` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Pagacon dolar',
			`basecomid` DECIMAL(19,4) NULL DEFAULT NULL COMMENT 'Base comision dolar',
			`fprevisada` CHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
			`rep_orig` INT(11) NULL DEFAULT NULL,
			`ruta` VARCHAR(5) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
			`sucursal` VARCHAR(20) NULL DEFAULT '' COLLATE 'utf8_general_ci',
			PRIMARY KEY (`id`),
			UNIQUE INDEX `numero` (`tipo_doc`, `numero`, `aliado`),
			INDEX `fecha` (`fecha`),
			INDEX `cliente` (`cod_cli`),
			INDEX `transaccion` (`transac`),
			INDEX `pedido` (`pedido`),
			INDEX `sepago` (`sepago`),
			INDEX `maestra` (`maestra`),
			INDEX `factura` (`factura`),
			INDEX `reparto` (`reparto`),
			INDEX `snte` (`snteu`)
		)
		COLLATE='utf8_general_ci'
		ENGINE=MyISAM;
		";
		$this->db->query($mSQL);
	}

	if (!$this->db->table_exists('logentrega')) {
		$mSQL="		
		CREATE TABLE `logentrega` (
			`id` INT(10) NOT NULL AUTO_INCREMENT,
			`codigo` VARCHAR(15) NOT NULL COLLATE 'utf8mb4_general_ci',
			`cod` VARCHAR(25) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
			`fecha` DATETIME NULL DEFAULT NULL,
			`googlemap` VARCHAR(100) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
			`estampa` DATETIME NULL DEFAULT NULL,
			PRIMARY KEY (`id`) 
		)
		COLLATE='utf8mb4_general_ci'
		ENGINE=MyISAM;		
		";
		$this->db->query($mSQL);
	}



	$campos1 = $this->db->list_fields('repabulto');

	if(!in_array('fentrega',$campos1)){
		$mSQL = "ALTER TABLE `repabulto`  ADD COLUMN `fentrega` DATETIME NULL";
		$this->db->query($mSQL);
	}

	if(!in_array('codigo',$campos1)){
		$mSQL = "ALTER TABLE `repabulto`  ADD COLUMN `codigo` VARCHAR (15) NULL";
		$this->db->query($mSQL);
	}

	if(!in_array('googlemap',$campos1)){
		$mSQL = "ALTER TABLE `repabulto`  ADD COLUMN `googlemap` VARCHAR (100) NULL";
		$this->db->query($mSQL);
	}


	if(!in_array('transbordo',$campos1)){
		$mSQL = "ALTER TABLE `repabulto`  ADD COLUMN `transbordo` DATETIME NULL";
		$this->db->query($mSQL);
	}	

	$campos2 = $this->db->list_fields('sfacrep');

	if(!in_array('codigo',$campos2)){
		$mSQL = "ALTER TABLE `sfacrep`  ADD COLUMN `codigo` varchar(15) NULL";
		$this->db->query($mSQL);
	}

	$campos3 = $this->db->list_fields('encom');

	if(!in_array('entregado',$campos3)){
		$mSQL = "ALTER TABLE `encom`  ADD COLUMN `entregado` DATETIME NULL";
		$this->db->query($mSQL);
	}

	if(!in_array('codigo',$campos3)){
		$mSQL = "ALTER TABLE `encom`  ADD COLUMN `codigo` VARCHAR (15) NULL";
		$this->db->query($mSQL);
	}

	if(!in_array('googlemap',$campos3)){
		$mSQL = "ALTER TABLE `encom`  ADD COLUMN `googlemap` VARCHAR (100) NULL";
		$this->db->query($mSQL);
	}

	if(!in_array('chofer',$campos3)){
		$mSQL = "ALTER TABLE `encom`  ADD COLUMN `chofer` VARCHAR (15) NULL";
		$this->db->query($mSQL);
	}

	if(!in_array('maporg',$campos3)){
		$mSQL = "ALTER TABLE `encom`  ADD COLUMN `maporg` TEXT NULL";
		$this->db->query($mSQL);
	}

	if(!in_array('mapdes',$campos3)){
		$mSQL = "ALTER TABLE `encom`  ADD COLUMN `mapdes` TEXT NULL";
		$this->db->query($mSQL);
	}

	

}



}
