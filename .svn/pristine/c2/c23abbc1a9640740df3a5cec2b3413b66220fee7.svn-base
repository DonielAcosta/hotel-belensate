<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Whatsapp {

    public function envia($telefono='',$text=''){
		$CI =& get_instance();
		$CI->config->load('notifica');
		$url   = $CI->config->item('wa_url');   //url
		$token = $CI->config->item('wa_token'); //token

		//validaciones
		$telefono = str_replace([' ', '(', ')','.',',','-'], '', $telefono); //Limpia el numero de telefono , . -
		$telefono = preg_replace('/\/.*$/', '', $telefono); // eliminar todo después de /
		try{
			$mensaje = array(
				'messaging_product' => 'whatsapp',
				'to'                => $telefono,
				'type'              => 'text',
				'text'              => ['body' => $text, 'preview_url' => false]
			);
			$curl = curl_init();
			curl_setopt_array($curl, array(
				CURLOPT_URL            => $url,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_POST           => true,
				CURLOPT_POSTFIELDS     => json_encode($mensaje),
				CURLOPT_HTTPHEADER     => array('Content-Type: application/json')
			));

			$response = json_decode(curl_exec($curl), true);
			print_r($response);
			curl_close($curl);

		}catch (\Throwable $th) {
			echo $th->getMessage();
		}
	}

}


