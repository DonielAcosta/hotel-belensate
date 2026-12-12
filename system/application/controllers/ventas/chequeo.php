<?php
class Chequeo extends Controller {
	var $mModulo = 'CHEQUEO';
	var $titp    = 'Chequeo de Bultos y Cargas';
	var $tits    = 'Chequeo de Bultos y Cargas';
	var $url     = 'ventas/chequeo';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CHEQUEO', $ventana=0 );
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'153','titulo'=>'Chequeo de Bultos y Cargas','mensaje'=>'Chequeo de Bultos y Cargas','panel'=>'DESPACHO','ejecutar'=>'chequeo()','target'=>'javascript','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		$this->datasis->modulo_nombre( 'CHEQUEO', $ventana=0 );
	}
	
}
