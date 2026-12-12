<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH . 'application/controllers/ventas/pfac.php');
class Api extends Controller {

	function __construct(){
		parent::__construct();
		//$this->load->library("rapyd");
		//$this->sucu=$this->datasis->traevalor('NROSUCU');
	}

	function index(){

	}

    public function test_db() {
		// 1. Headers manuales (compatibles con PHP viejo y CI antiguo)
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
		header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
		header('Content-Type: application/json; charset=utf-8');
	
		// 2. Manejo de peticiones OPTIONS (CORS)
		if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
			exit;
		}
	
		// 3. Obtener datos enviados desde Expo
		$json = file_get_contents('php://input');
		$data_received = json_decode($json, true);
	
		// 4. Respuesta simple en formato JSON
		$response = array(
			"status" => "success",
			"message" => "Conectado exitosamente al servidor PROTEOMAT",
			"folder" => "sincro/api"
		);
	
		echo json_encode($response);
		exit; // Usamos exit para evitar que CI renderice algo más
	}
}
