<?php
class Arqueo extends Controller {
	
	function __construct() {
		parent::__construct();
		$this->load->library("rapyd");
	}

	function index($fecha='d/m/Y') {
		$data['fecha']=$fecha;
		$this->load->view('view_arqueo', $data);
	}
}
?>
