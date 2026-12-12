<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Pfreg extends Controller {
	var $url     = 'portal/pfreg/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
	}

	function index(){
		$this->load->view('view_pfreg');
	}

    function registroNuevo(){
		// Valores enviados por el formulario
        $cedula = $this->input->post('cedula');
		$nombre = $this->input->post('nombre_apellido');
		$telf	= $this->input->post('telefono');
		$email	= $this->input->post('email');
		$clave	= $this->input->post('password');

		// Valida campos vacios
		if (empty($cedula) || empty($nombre) || empty($telf) || empty($email) || empty($clave)) {
			// Mensaje en caso de encontrar coincidencia con la tabla pfreg
			echo "<script>
	    	alert('Hay campos vacíos. Por favor, asegúrate de completar todo el formulario.');
	    	window.history.back();
	        </script>";
		} else {
			// Arreglo con tabla pfreg
			$query = $this->db->get('pfreg');
    		$registros = $query->result_array();

			// Arreglo se llena si hay coincidencia con la tabla pfreg
			$coincidencias = array();
			foreach ($registros as $fila) {
    		    if ($fila['cedula'] == $cedula || $fila['email'] == $email || $fila['telf'] == $telf) {
    		        $coincidencias[] = $fila;
    		    }
    		}

			/*echo "<pre>";
        	print_r($coincidencias);
        	echo "</pre>";
        	die();*/

			if (!empty($coincidencias)) {
				// Mensaje en caso de encontrar coincidencia con la tabla pfreg
				echo "<script>
	    		alert('Esta cédula, teléfono o correo ya están registrados. Contacta a soporte para recuperar el acceso.');
	    		window.history.back();
	    	    </script>";
			} else {
				$data = [
					'cedula'	=> $cedula,
					'nombre'	=> $nombre,
					'telf'		=> $telf,
					'email'		=> $email,
					'clave'		=> $clave
				];

				if ($this->db->insert('pfreg', $data)) {
				    // Inserción exitosa
				    $insert_id = $this->db->insert_id();
					echo "<script>
	    			alert('Registro guardado con éxito.');
					window.location.href = '" . site_url('portal/fivegalo') . "';
	    	    	</script>";
				} else {
					// Error al insertar
					echo "<script>
	    			alert('Ocurrió un error al guardar el registro. Por favor, inténtalo de nuevo o contacta a soporte.');
	    			window.history.back();
	    	    	</script>";
				}
			}
		}
    }
}