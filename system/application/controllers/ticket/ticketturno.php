<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * ProteoERP
 *
 * @autor    Carlos Piña
 * @license  GNU GPL v3
*/
class Ticketturno extends Controller {
	var $url ='ticket/ticketcli/';
	
	function __construct(){
		parent::__construct();
		
	}
	
	function index(){
	        $this->load->view('view_ticketturno');
	}

}
?>