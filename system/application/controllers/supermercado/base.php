<?php

class Poscuadre extends Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->library("rapyd");
		$this->rapyd->set_connection('supermer');
		//$this->datasis->modulo_id(108);
		$this->load->database('supermer',TRUE);
	}
	
	function index() {
		
	}
	
}
?>