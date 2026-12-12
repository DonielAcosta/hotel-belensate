<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_asistencia extends Controller {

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


	public function asistencia(){
		Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed

		$tipo =$this->input->post('tipo');
		$fecha=$this->input->post('fecha');
		$hora =$this->input->post('hora');
		$imei =$this->input->post('imei');
		
		$datos=array(
			'tipo'  => $tipo,
			'fecha' => $fecha,
			'hora'  => $hora,
			'imei'  => $imei
		);

		$this->load->model('mpagos');
		$resp1=$this->mpagos->asistencia($datos);
		echo $resp1;

	}

	public function imei(){
		Header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
		Header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
		Header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed

		$tipo  =$this->input->post('tipo');
		$cedula=$this->input->post('cedula');
		$fecha =$this->input->post('fecha');
		$hora  =$this->input->post('hora');
		$imei  =$this->input->post('imei');
		
		$datos=array(
			'cedula' => $cedula,
			'tipo'   => $tipo,
			'fecha'  => $fecha,
			'hora'   => $hora,
			'imei'   => $imei
		);

		$this->load->model('mpagos');
		$this->mpagos->imei($datos);
		$resp1=$this->mpagos->asistencia($datos);
		echo $resp1;
	}

}
