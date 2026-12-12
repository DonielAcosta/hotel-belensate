<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH . 'application/controllers/ventas/pfac.php');
class Pfacweb extends Pfac {

	function __construct(){
		parent::__construct();
		$this->secu->login_pweb();
	}

	// Activa el proceso de pedido desde la web
	function cwfac(){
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
			logusu('pfacweb no entro');
			return false;
		}

		ob_start();
			parent::leewfac();
			$_result=ob_get_contents();
		@ob_end_clean();
		$res = json_decode($_result,true);

	}

	// Activa el proceso de pedido desde FTP
	function cffac(){
		header('Content-type: application/json');
		session_write_close();
		$this->load->library('rapyd');

		$i = 0;
		$rt=$this->secu->login_pftp();
		if($rt===false){
			$sal['error'] = 'Error de autentificacion.';
			$sal['op']    = false;
			$sal['numero']= '';
			echo json_encode($sal);
			logusu('pfacftp no entro');
			return false;
		}

		ob_start();
			parent::leeffac();
			$_result=ob_get_contents();
		@ob_end_clean();
		$res = json_decode($_result,true);

	}

	function saldocli($cliente){
		$mSQL = "
			SELECT SUM(a.monto-a.abonos) AS saldo 
			FROM smov AS a 
			LEFT JOIN sfac b ON a.transac=b.transac 
			WHERE 
			a.tipo_doc NOT IN ('NC','AB','AN') AND 
			DATE_ADD(a.vence,	INTERVAL 2 DAY)<=CURDATE() AND 
			a.monto>a.abonos AND 
			IF(b.transac IS NULL, 1, if(coalesce(b.entregado,ADDDATE(a.fecha, INTERVAL -2 DAY)) >= b.fecha,1,0 )) 
			AND a.cod_cli='${cliente}'
		";
		echo $this->datasis->dameval($mSQL);
		
		
	}


}
