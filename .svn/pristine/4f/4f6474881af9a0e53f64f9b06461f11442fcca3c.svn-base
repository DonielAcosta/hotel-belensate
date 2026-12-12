<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Fivegalo extends Controller {
	var $url     = 'portal/fivegalo/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
	}

	function index(){
		$this->instalar();
		$this->load->view('view_portal_fivegalo');
	}

	function validaLogin(){
		// Valores enviados por el formulario
        $usuario= $this->input->post('cedula_o_email');
		$clave	= $this->input->post('password');

		//echo 'usuario: ' .$usuario .' clave: ' . $clave;

		// Valida campos vacios
		if (empty($usuario) || empty($clave)) {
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
    		    if (($fila['cedula'] == $usuario || $fila['email'] == $usuario) && $fila['clave'] == $clave) {
    		        $coincidencias[] = $fila;
    		    }
    		}

			/*echo "<pre>";
        	print_r($coincidencias);
        	echo "</pre>";
        	die();*/

			if (empty($coincidencias)) {
				// Mensaje en caso de encontrar coincidencia con la tabla pfreg
				echo "<script>
	    		alert('Datos incorrectos. Inténtalo de nuevo.');
	    		window.history.back();
	    	    </script>";
			} else {
				// Obtener el registro completo del usuario coincidente
	        	$usuario_encontrado = !empty($coincidencias) ? reset($coincidencias) : null;

				// Llena la tabla logusu
				$datos_sesion = array(
				    'usuario_id' => $usuario_encontrado['id'],
				    'usuario'    => $usuario_encontrado['cedula'],
					'nombre'     => $usuario_encontrado['nombre'],
				    'logueado'   => TRUE
				);
				$this->session->set_userdata($datos_sesion);
				logusu('PORTAL',"Usuario ${usuario} ingreso al portal de pagos");

				// Se concatena el ID a la URL
	        	$url = site_url('portal/pfmenu/bienvenido/' . $usuario_encontrado['id']);

				echo "<script>
	    		alert('Bienvenido " . $usuario_encontrado['nombre'] . "');
				window.location.href = '" . $url . "';
	    		</script>";
			}
		}
	}

	function instalar(){
		if(!$this->db->table_exists('pfreg')){
			$mSQL="CREATE TABLE `pfreg` (
				id         INT(11)	NOT   NULL AUTO_INCREMENT,
				cedula     CHAR(9)	NULL DEFAULT NULL,
				nombre     CHAR(45)	NULL DEFAULT NULL,
				telf 	   CHAR(11)	NULL DEFAULT NULL,
				email      CHAR(50)	NULL DEFAULT NULL,
				clave      CHAR(12)	NULL DEFAULT NULL,
				PRIMARY KEY (id),
				UNIQUE KEY cedula (cedula)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			AUTO_INCREMENT=1";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('pfpagos')){
			$mSQL="CREATE TABLE `pfpagos` (
				id         INT(11)	NOT   NULL AUTO_INCREMENT,
				cliente    CHAR(5)	NULL DEFAULT NULL,
				fecha	   DATE NOT NULL DEFAULT '0000-00-00',
				origen 	   CHAR(3)	NULL DEFAULT NULL,
				destino	   CHAR(3)	NULL DEFAULT NULL,
				cedula     CHAR(9)	NULL DEFAULT NULL,
				telf 	   CHAR(11)	NULL DEFAULT NULL,
				referen    CHAR(50)	NULL DEFAULT NULL,
				monto      DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				PRIMARY KEY (id)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			AUTO_INCREMENT=1";
			$this->db->query($mSQL);
		}
	}
}