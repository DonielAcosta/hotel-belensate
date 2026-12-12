<?php

class Frames extends Controller
{
	var $cargo=0;
	
	function __construct(){
		parent::__construct();
		$this->load->library("rapyd");
	}

	function index(){
		$data['pre']='sfac';
		$this->load->view('view_repoframe',$data);
	}
	
	function cabeza(){
		$this->load->view('view_repoCabeza');
	}

}

?>