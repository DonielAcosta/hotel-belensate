<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Pfmenu extends Controller {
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

    function bienvenido($id = ''){
	    $id = intval($id);

		// Query documentos pendientes
		$this->db->select('cod_cli, tipo_doc, numero, (monto - abonos) AS saldo, (montod - abonosd) AS saldod, fecha, vence', FALSE);
		$this->db->where('(monto - abonos) > 0', NULL, FALSE);
		$this->db->where_in('tipo_doc', array('FC', 'GI'));
		$this->db->order_by('vence', 'ASC');
		$query = $this->db->get('smov');

		$arraySmov = $query->result_array();

		// Query para bancos destino
		$this->db->select('codbanc, numcuent');
		$this->db->from('banc');
		$this->db->where('tipocta', 'K');
		$query = $this->db->get();

		$arrayBanc = $query->result_array();

		/*echo "<pre>";
        print_r($arrayBanc);
        echo "</pre>";
        die();*/

		// Arreglo con datos para vista
        $data = array(
			'arraySmov' => $arraySmov,
			'arrayBanc' => $arrayBanc
	    );

	    // Cargar la vista pasándole los datos
	    $this->load->view('view_pfmenu', $data);
    }

	function recibePago(){
		// Valores enviados por el formulario
		$cliente= $this->input->post('codigo_cliente');
        $fecha 	= $this->input->post('fecha_pago');
		$banco 	= $this->input->post('banco_origen');
		$bancd 	= $this->input->post('banco_destino');
		$cedula	= $this->input->post('cedula_titular');
		$telf 	= $this->input->post('telefono');
		$referen= $this->input->post('numero_referencia');
		$monto	= $this->input->post('monto');
		
		// Valida campos vacios
		if (
		    trim((string) $cliente) === '' ||
		    trim((string) $fecha) === '' ||
		    trim((string) $banco) === '' ||
		    trim((string) $bancd) === '' ||
		    trim((string) $cedula) === '' ||
		    trim((string) $telf) === '' ||
		    trim((string) $referen) === '' ||
		    trim((string) $monto) === ''
		) {
		    // Hay al menos un campo vacío
			echo "<script>
	    	alert('Hay campos vacíos. Por favor, asegúrate de completar todo el formulario.');
	    	window.history.back();
	        </script>";
		} else {
			// Crea arreglo con pagos
			$this->db->where('destino', $bancd);
			$query = $this->db->get('pfpagos');
			$arrayPagos = $query->result_array();

			// Crea arreglo para datos de pago
			$recibePago = array(
			    'codigo_cliente'    => $cliente,
			    'fecha_pago'        => $fecha,
			    'banco_origen'      => $banco,
			    'banco_destino'     => $bancd,
			    'cedula_titular'    => $cedula,
			    'telefono'          => $telf,
			    'numero_referencia' => $referen,
			    'monto'             => $monto
			);

			// Busca coincidencias en caso de pago repetido
			$coincidencias = array();

			$destinoBuscado  = trim((string) $recibePago['banco_destino']);
			$referenBuscada  = trim((string) $recibePago['numero_referencia']);

			foreach ($arrayPagos as $pago) {
			    $destinoFila = isset($pago['destino']) ? trim((string) $pago['destino']) : '';
			    $referenFila = isset($pago['referen']) ? trim((string) $pago['referen']) : '';

			    if ($destinoFila === $destinoBuscado && $referenFila === $referenBuscada) {
			        $coincidencias[] = $pago;
			    }
			}

			/*echo "<pre>";
        	print_r($arrayPagos);
        	echo "</pre>";
        	die();*/

			// Guarda pago en BD
			$data = array(
			    'cliente'   => $cliente,
			    'fecha'     => $fecha,
			    'origen'    => $banco,
			    'destino'   => $bancd,
			    'cedula'    => $cedula,
			    'telf'		=> $telf,
			    'referen' 	=> $referen,
			    'monto'     => $monto
			);

			if ($this->db->insert('pfpagos', $data)) {
			    // Inserción exitosa
			    $insert_id = $this->db->insert_id();
				echo "<script>
	    		alert('Registro guardado con éxito.');
				window.history.back();
	    		</script>";
			} else {
				// Error al insertar
				echo "<script>
	    		alert('Ocurrió un error al guardar el registro. Por favor, inténtalo de nuevo o contacta a soporte.');
	    		window.history.back();
	    		</script>";
			}

			if (!empty($coincidencias)) {
				echo "<script>
	    		alert('Ya existe un pago registrado con estos mismos datos. De igual forma, se guardó el registro.');
	        	</script>";
			}
		}
	}
}