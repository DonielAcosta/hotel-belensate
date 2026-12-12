<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH . 'application/controllers/finanzas/gecli.php');
class Gecliweb extends Gecli {

	function __construct(){
		parent::__construct();
		$this->secu->login_pweb();
	}

	// Activa el proceso de pago desde la web
	function cwecli(){
		header('Content-type: application/json');
		session_write_close();
		$this->load->library('rapyd');

		$i = 0;
		$rt=$this->secu->login_pweb();
		if($rt===false){
			$sal['error'] = 'Error de autentificacion.';
			$sal['op']    = false;
			$sal['numero']= '';
			echo json_encode($sal);
			logusu('gecliweb no entro');
			return false;
		}
		$campos=$this->db->list_fields('gecli');
		if(!in_array('idinter',   $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN idinter    INT(11)       NULL DEFAULT NULL');
		$this->leewecli();

	}


}
