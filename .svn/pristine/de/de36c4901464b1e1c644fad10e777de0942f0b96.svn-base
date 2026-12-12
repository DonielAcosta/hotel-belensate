<?php

use LDAP\Result;

/** ProteoERP
 *  FUNCIONES INVOCADAS POR AJAX
 *
 *
 *
 *  BUSQUEDAS
 *		PROVEEDORES 	buscasprv
 *
 *		CLIENTES	buscascli
 *
 *		INVENTARIO	buscasinv
 *				buscascstart   (Busca sinv solo articulos para compras con codigos alternos)
 *				buscasinvart   (Busca sinv solo articulos)
 *
 *		FACTURAS	buscasfacdev   (Busca facturas para aplicarles devolucion)
 *
 *		FORMAS DE PAGO	buscasfpadev   (Busca las formas de pago de una factura para devolverlos)
 *
 *		PLAN DE CUENTAS buscacpla
 *cambios para proteoerp
 *
 *
 *
 *
 *
*/
class Ajax extends Controller {
	var $autolimit=50; //Limite en el autocomplete;

	function Ajax(){
		parent::Controller();
		session_write_close();
	}

	function index(){

	}

	//******************************************************************
	//           Auto complete
	//
	function buscasprv(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');
		$mtipo  = $this->input->post('tipo');


		$qdb  = $this->db->escape('%'.$mid.'%');
		$qdbi = $this->db->escape($mid.'%');
		$qmid = $this->db->escape($mid);

		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();

			//Cheque si existe el codigo
			$mSQL="SELECT id,TRIM(nombre) AS nombre, TRIM(rif) AS rif, proveed, direc1 AS direc, reteiva,dcredito,contrato,fiscal
				FROM sprv WHERE proveed=${qmid} LIMIT 1";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() == 1){
				$row = $query->row_array();
				$proveed = $this->en_utf8($row['proveed']);
				$retArray['value']   	= $proveed;
				$retArray['label']   	= $proveed.' ('.$row['rif'].') '.$this->en_utf8($row['nombre']);
				$retArray['rif']     	= $row['rif'];
				$retArray['nombre']  	= $this->en_utf8($row['nombre']);
				$retArray['proveed'] 	= $proveed;
				$retArray['direc']   	= $this->en_utf8($row['direc']);
				$retArray['reteiva'] 	= floatval($row['reteiva']);
				$retArray['dcredito']  	= $row['dcredito'];
				$retArray['contrato']   = $this->en_utf8($row['contrato']);
				$retArray['fiscal']		= trim($row['fiscal']);
				$retArray['id']      	= intval($row['id']);
				array_push($retorno, $retArray);
				$ww=" AND proveed<>${qmid}";
			}else{
				$ww='';
			}

			$sologrupo = '';
			if($mtipo == 'M'){  // Proveedores de Mercancia
				$grupo = $this->datasis->traevalor('SCSTGRUPOMER','BUSCAR SOLO DE GRUPO PROVEEDORES DE MERCANCIA ');
				if(!empty($grupo)){
					$dbgrupo = $this->db->escape($grupo);
					$ch = intval($this->datasis->dameval('SELECT COUNT(*) FROM grpr WHERE grupo='.$dbgrupo));
					if($ch == 1){
						$sologrupo = " AND grupo=${dbgrupo} ";
					}
				}
			}

			$mSQL="SELECT id,TRIM(nombre) AS nombre, TRIM(rif) AS rif, proveed, direc1 AS direc, reteiva,dcredito,contrato,fiscal
				FROM sprv
				WHERE (rif LIKE ${qdb} OR nombre LIKE ${qdb} OR proveed=${qdbi}) ${ww} ${sologrupo}
				ORDER BY nombre LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$proveed = $this->en_utf8($row['proveed']);
					$retArray['value']   = $proveed;
					$retArray['label']   = $proveed.' ('.$row['rif'].') '.$this->en_utf8($row['nombre']);
					$retArray['rif']     = $row['rif'];
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['proveed'] = $proveed;
					$retArray['direc']   = $this->en_utf8($row['direc']);
					$retArray['reteiva'] = floatval($row['reteiva']);
					$retArray['dcredito']= $row['dcredito'];
					$retArray['contrato']= $this->en_utf8($row['contrato']);
					$retArray['id']      = intval($row['id']);
					$retArray['fiscal']	 = trim($row['fiscal']);
					array_push($retorno, $retArray);
				}
			}
			if(count($retorno)>0){
				$data = json_encode($retorno);
			}
		}
		echo $data;
		return true;
	}

	//******************************************************************
	//  BUSCA LOS CHEQUES DE CLIENTES
	//
	function buscachequecli(){
		$mid     = $this->input->post('q');
		$cod_cli = $this->input->post('cod_cli');
		if($mid == false) $mid  = $this->input->post('term');


		$data = '[ ]';
		if($mid !== false && $cod_cli !== false ){
			$qmid = $this->db->escape($mid);
			$qdb  = $this->db->escape('%'.$mid.'%');
			$mcod_cli = $this->db->escape($cod_cli);

			$retArray = $retorno = array();

			//Mira si existe el codigo
			$mSQL="SELECT id, num_ref, fecha, monto, tipo, banco
				FROM sfpa WHERE cod_cli=${mcod_cli} AND num_ref LIKE ${qdb} AND tipo IN ('CH','DE')
				ORDER BY fecha DESC LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['num_ref'];
					$retArray['label']   = $row['fecha'].' '.$row['tipo'].' '.$this->en_utf8($row['num_ref'].' '.number_format($row['monto'],2));
					$retArray['fecha']   = $row['fecha'];
					$retArray['num_ref'] = $this->en_utf8($row['num_ref']);
					$retArray['monto']   = $row['monto'];
					$retArray['tipo']    = $row['tipo'];
					$retArray['banco']   = trim($row['banco']);
					$retArray['id']      = $row['id'];
					array_push($retorno, $retArray);
				}
			}

			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	//******************************************************************
	//  BUSCA LOS CHEQUES DE PROVEEDORES
	function buscachequeprv(){
		$mid     = $this->input->post('q');
		$cod_prv = $this->input->post('cod_prv');
		$codbanc = $this->input->post('codbanc');

		if($mid == false) $mid  = $this->input->post('term');


		$data = '[ ]';
		if($mid !== false && $cod_prv !== false && $codbanc !== false ){
			$qmid     = $this->db->escape($mid);
			$qdb      = $this->db->escape('%'.$mid.'%');
			$mcod_prv = $this->db->escape($cod_prv);
			$mcodbanc = $this->db->escape($codbanc);

			$retArray = $retorno = array();

			//Mira si existe el codigo
			$mSQL="SELECT id, numero, fecha, monto,tipo_op FROM bmov
				WHERE clipro='P' AND codcp=${mcod_prv} AND numero LIKE ${qdb} AND tipo_op IN ('CH','ND') AND codbanc=${mcodbanc}
				ORDER BY fecha DESC LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['numero'];
					$retArray['label']   = $row['fecha'].' '.$row['tipo_op'].$this->en_utf8($row['numero'].' '.number_format($row['monto'],2));
					$retArray['fecha']   = $row['fecha'];
					$retArray['numero']  = $this->en_utf8($row['numero']);
					$retArray['monto']   = $row['monto'];
					$retArray['tipo_op'] = $row['tipo_op'];
					$retArray['id']      = $row['id'];
					array_push($retorno, $retArray);
				}
			}

			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	//******************************************************************
	//  BUSCA LOS SOCIOS
	function buscasocio($sactivo='S'){
		$comodin = $this->datasis->traevalor('COMODIN');
		$mid     = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$solo = $this->input->post('solo');
		if( $solo == false) $solo = 'T';

		$qmid = $this->db->escape($mid);
		$qdb  = $this->db->escape('%'.$mid.'%');

		if($sactivo=='N'){
			$wactivo = '';
		}else{
			$wactivo = 'AND status="A"';
		}

		$sale = '[]';
		//$data = array();
		if($mid !== false){
			$retArray = $retorno = array();
			$sel ='id, TRIM(CONCAT(nombres," ",apellidos)) AS nombre,
					TRIM(nombres) AS nombres, TRIM(apellidos) AS apellidos, TRIM(cedula) AS cedula, accion, tipo';

			//Mira si existe el codigo
			$mSQL="
			SELECT ${sel}
			FROM scliclub a
			WHERE accion=${qmid} AND derivado='S' ${wactivo}";

			// DEBE SER ACTIVO
			$query = $this->db->query($mSQL);
			if ($query->num_rows() == 1){
				$row = $query->row_array();
				$retArray['value']  = $row['accion'];
				$retArray['label']  = $row['cedula'].' '.$this->en_utf8(trim($row['nombres'])).' Accion: '.$this->en_utf8($row['accion']);
				$retArray['cedula'] = $row['cedula'];
				$retArray['nombres'] = $this->en_utf8($row['nombres']);
				$retArray['apellido'] = $this->en_utf8($row['apellidos']);
				$retArray['accion'] = $row['accion'];
				$retArray['tipo']   = $row['tipo'];
				$retArray['id']     = $row['id'];
				array_push($retorno, $retArray);
				$ww=" AND accion<>${qmid}";
			}else{
				$ww='';
			}

			$mSQL="
			SELECT ${sel}
			FROM scliclub a
			WHERE (accion LIKE ${qdb} OR cedula LIKE ${qdb} OR nombres LIKE ${qdb} OR apellidos LIKE ${qdb}) AND paraderiv='S' ${wactivo} ${ww}
			ORDER BY accion LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']  = $row['accion'];
					$retArray['label']  = $row['cedula'].' '.$this->en_utf8(trim($row['nombre'])).' Accion: '.$this->en_utf8($row['accion']);
					$retArray['cedula'] = $row['cedula'];
					$retArray['nombre'] = $this->en_utf8($row['nombre']);
					$retArray['nombres'] = $this->en_utf8($row['nombres']);
					$retArray['apellido'] = $this->en_utf8($row['apellidos']);
					$retArray['accion'] = $row['accion'];
					$retArray['tipo']   = $row['tipo'];
					$retArray['id']     = $row['id'];
					array_push($retorno, $retArray);
				}
			}
			if(count($retorno)>0)
				$sale = json_encode($retorno);
		}
		echo $sale;
		return true;
	}

	//******************************************************************
	//  BUSCA LOS EXTERNOS
	function buscaexterno($sactivo='S'){
		$comodin = $this->datasis->traevalor('COMODIN');
		$mid     = $this->input->post('q');
		$tip     = $this->input->post('tipo');

		if($tip=='EXTERNO'){
			if($mid == false) $mid  = $this->input->post('term');

			if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
				$mid=str_replace($comodin,'%',$mid);
			}
			$solo = $this->input->post('solo');
			if( $solo == false) $solo = 'T';

			$qmid = $this->db->escape($mid);
			$qdb  = $this->db->escape('%'.$mid.'%');

			if($sactivo=='N'){
				$wactivo = '';
			}else{
				$wactivo = 'AND estatus="A"';
			}

			$sale = '[]';
			//$data = array();
			if($mid !== false){
				$retArray = $retorno = array();
				$sel ='id, TRIM(CONCAT(nombres," ",apellidos)) AS nombre,
						TRIM(nombres) AS nombres, TRIM(apellidos) AS apellidos, TRIM(cedula) AS cedula, tipo';

				//Mira si existe el codigo
				$mSQL="
				SELECT ${sel}
				FROM clubex a
				WHERE cedula=${qmid} ${wactivo}";

				// DEBE SER ACTIVO
				$query = $this->db->query($mSQL);
				if ($query->num_rows() == 1){
					$row = $query->row_array();
					$retArray['value']  = $row['cedula'];
					$retArray['label']  = $row['cedula'].' '.$this->en_utf8(trim($row['nombres']));
					$retArray['cedula'] = $row['cedula'];
					$retArray['nombres'] = $this->en_utf8($row['nombres']);
					$retArray['apellido'] = $this->en_utf8($row['apellidos']);
					$retArray['tipo']   = $row['tipo'];
					$retArray['id']     = $row['id'];
					array_push($retorno, $retArray);
					$ww=" AND cedula<>${qmid}";
				}else{
					$ww='';
				}

				$mSQL="
				SELECT ${sel}
				FROM clubex a
				WHERE (cedula LIKE ${qdb} OR nombres LIKE ${qdb} OR apellidos LIKE ${qdb}) ${wactivo} ${ww}
				ORDER BY cedula LIMIT ".$this->autolimit;

				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$retArray['value']  = $row['cedula'];
						$retArray['label']  = $row['cedula'].' '.$this->en_utf8(trim($row['nombre']));
						$retArray['cedula'] = $row['cedula'];
						$retArray['nombre'] = $this->en_utf8($row['nombre']);
						$retArray['nombres'] = $this->en_utf8($row['nombres']);
						$retArray['apellido'] = $this->en_utf8($row['apellidos']);
						$retArray['tipo']   = $row['tipo'];
						$retArray['id']     = $row['id'];
						array_push($retorno, $retArray);
					}
				}
				if(count($retorno)>0)
					$sale = json_encode($retorno);
			}
			echo $sale;
			return true;
		}

		if($tip=='INVITADO'){
			if($mid == false) $mid  = $this->input->post('term');

			if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
				$mid=str_replace($comodin,'%',$mid);
			}
			$solo = $this->input->post('solo');
			if( $solo == false) $solo = 'T';

			$qmid = $this->db->escape($mid);
			$qdb  = $this->db->escape('%'.$mid.'%');

			if($sactivo=='N'){
				$wactivo = '';
			}else{
				$wactivo = '';
			}

			$sale = '[]';
			//$data = array();
			if($mid !== false){
				$retArray = $retorno = array();
				$sel ='id, TRIM(CONCAT(nombres," ",apellidos)) AS nombre,
						TRIM(nombres) AS nombres, TRIM(apellidos) AS apellidos, TRIM(cedula) AS cedula, tipo';

				//Mira si existe el codigo
				$mSQL="
				SELECT ${sel}
				FROM itsoivt a
				WHERE cedula=${qmid} ${wactivo}";

				// DEBE SER ACTIVO
				$query = $this->db->query($mSQL);
				if ($query->num_rows() == 1){
					$row = $query->row_array();
					$retArray['value']  = $row['cedula'];
					$retArray['label']  = $row['cedula'].' '.$this->en_utf8(trim($row['nombres']));
					$retArray['cedula'] = $row['cedula'];
					$retArray['nombres'] = $this->en_utf8($row['nombres']);
					$retArray['apellido'] = $this->en_utf8($row['apellidos']);
					$retArray['tipo']   = $row['tipo'];
					$retArray['id']     = $row['id'];
					array_push($retorno, $retArray);
					$ww=" AND cedula<>${qmid}";
				}else{
					$ww='';
				}

				$mSQL="
				SELECT ${sel}
				FROM itsoivt a
				WHERE (cedula LIKE ${qdb} OR nombres LIKE ${qdb} OR apellidos LIKE ${qdb}) ${wactivo} ${ww}
				ORDER BY cedula LIMIT ".$this->autolimit;

				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$retArray['value']  = $row['cedula'];
						$retArray['label']  = $row['cedula'].' '.$this->en_utf8(trim($row['nombre']));
						$retArray['cedula'] = $row['cedula'];
						$retArray['nombre'] = $this->en_utf8($row['nombre']);
						$retArray['nombres'] = $this->en_utf8($row['nombres']);
						$retArray['apellido'] = $this->en_utf8($row['apellidos']);
						$retArray['tipo']   = $row['tipo'];
						$retArray['id']     = $row['id'];
						array_push($retorno, $retArray);
					}
				}
				if(count($retorno)>0)
					$sale = json_encode($retorno);
			}
			echo $sale;
			return true;
		}

		if($tip=='EVENTUAL'){
			if($mid == false) $mid  = $this->input->post('term');

			if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
				$mid=str_replace($comodin,'%',$mid);
			}
			$solo = $this->input->post('solo');
			if( $solo == false) $solo = 'T';

			$qmid = $this->db->escape($mid);
			$qdb  = $this->db->escape('%'.$mid.'%');

			if($sactivo=='N'){
				$wactivo = '';
			}else{
				$wactivo = '';
			}

			$sale = '[]';
			//$data = array();
			if($mid !== false){
				$retArray = $retorno = array();
				$sel ='id, TRIM(CONCAT(nombres," ",apellidos)) AS nombre,
						TRIM(nombres) AS nombres, TRIM(apellidos) AS apellidos, TRIM(cedula) AS cedula';

				//Mira si existe el codigo
				$mSQL="
				SELECT ${sel}
				FROM clubev a
				WHERE cedula=${qmid} ${wactivo}";

				// DEBE SER ACTIVO
				$query = $this->db->query($mSQL);
				if ($query->num_rows() == 1){
					$row = $query->row_array();
					$retArray['value']  = $row['cedula'];
					$retArray['label']  = $row['cedula'].' '.$this->en_utf8(trim($row['nombres']));
					$retArray['cedula'] = $row['cedula'];
					$retArray['nombres'] = $this->en_utf8($row['nombres']);
					$retArray['apellido'] = $this->en_utf8($row['apellidos']);
					$retArray['id']     = $row['id'];
					array_push($retorno, $retArray);
					$ww=" AND cedula<>${qmid}";
				}else{
					$ww='';
				}

				$mSQL="
				SELECT ${sel}
				FROM clubev a
				WHERE (cedula LIKE ${qdb} OR nombres LIKE ${qdb} OR apellidos LIKE ${qdb}) ${wactivo} ${ww}
				UNION ALL
				SELECT ${sel}
				FROM clubitev a
				WHERE (cedula LIKE ${qdb} OR nombres LIKE ${qdb} OR apellidos LIKE ${qdb}) ${wactivo} ${ww}
				ORDER BY cedula LIMIT ".$this->autolimit;

				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$retArray['value']  = $row['cedula'];
						$retArray['label']  = $row['cedula'].' '.$this->en_utf8(trim($row['nombre']));
						$retArray['cedula'] = $row['cedula'];
						$retArray['nombre'] = $this->en_utf8($row['nombre']);
						$retArray['nombres'] = $this->en_utf8($row['nombres']);
						$retArray['apellido'] = $this->en_utf8($row['apellidos']);
						$retArray['id']     = $row['id'];
						array_push($retorno, $retArray);
					}
				}
				if(count($retorno)>0)
					$sale = json_encode($retorno);
			}
			echo $sale;
			return true;
		}
	}

	//******************************************************************
	//  BUSCA LOS CLIENTES
	function buscascli($sactivo='S'){
		$comodin = $this->datasis->traevalor('COMODIN');
		$mid     = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$solo = $this->input->post('solo');
		if( $solo == false) $solo = 'T';

		$qmid = $this->db->escape($mid);
		$qdb  = $this->db->escape('%'.$mid.'%');

		if($sactivo=='N'){
			$wactivo = '';
		}else{
			$wactivo = 'AND a.tipo<>0';
		}

		if($solo == 'C'){  // solo clientes a credito
			$wactivo .= ' AND a.credito="S" AND a.limite > 0 ';
		}

		if($solo == 'E'){ // solo clientes al contado
			$wactivo .= ' AND a.credito="N"  ';
		}

		$sale = '[]';
		//$data = array();
		if($mid !== false){
			$retArray = $retorno = array();
			$sel ='
				a.id, TRIM(a.nombre) AS nombre, TRIM(a.rifci) AS rifci, a.cliente, a.tipo,
				CONCAT(TRIM(COALESCE(a.dire11,""))," ",COALESCE(a.dire12,"")) AS direc, CONCAT(TRIM(a.telefono)," ",
				a.telefon2) telefono, a.mmargen, a.ciudad1, b.entidad estado, a.vendedor, a.observa,
				a.grupo, a.contacto, "" empleado,a.tiva, a.formap';

			//Mira si existe el codigo
			$mSQL="
			SELECT ${sel}
			FROM scli a
			LEFT JOIN estado b ON a.estado=b.codigo
			WHERE a.cliente=${qmid} ${wactivo}";

			// DEBE SER ACTIVO
			$query = $this->db->query($mSQL);
			if ($query->num_rows() == 1){
				$row = $query->row_array();
				$retArray['value']   = $row['cliente'];
				$retArray['label']   = $row['rifci'].' '.$this->en_utf8(trim($row['nombre'])).' Edo.'.$this->en_utf8($row['estado']);
				$retArray['rifci']   = $row['rifci'];
				$retArray['nombre']  = $this->en_utf8($row['nombre']);
				$retArray['cod_cli'] = $row['cliente'];
				$retArray['tipo']    = $row['tipo'];
				$retArray['telef']   = $this->en_utf8($row['telefono']);
				$retArray['direc']   = $this->en_utf8($row['direc']);
				$retArray['desc']    = floatval($row['mmargen']);
				$retArray['telefono']= $this->en_utf8($row['telefono']);
				$retArray['ciudad']  = $this->en_utf8($row['ciudad1']);
				$retArray['estado']  = $this->en_utf8($row['estado']);
				$retArray['vendedor']= $row['vendedor'];
				$retArray['observa'] = $this->en_utf8($row['observa']);
				$retArray['contacto']= $this->en_utf8($row['contacto']);
				$retArray['grupo']   = $row['grupo'];
				$retArray['empleado']= $row['empleado'];
				$retArray['tiva']    = trim($row['tiva']);
				$retArray['dias']    = $row['formap'];
				$retArray['id']      = $row['id'];
				array_push($retorno, $retArray);
				$ww=" AND cliente<>${qmid}";
			}else{
				$ww='';
			}

			$mSQL="
			SELECT ${sel}
			FROM scli a
			LEFT JOIN estado b ON a.estado=b.codigo
			WHERE (a.cliente LIKE ${qdb} OR a.rifci LIKE ${qdb} OR a.nombre LIKE ${qdb}) ${wactivo} ${ww}
			ORDER BY a.nombre LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['cliente'];
					$retArray['label']   = $row['rifci'].' '.$this->en_utf8(trim($row['nombre'])).' Edo.'.$this->en_utf8($row['estado']);
					$retArray['rifci']   = $row['rifci'];
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['cod_cli'] = $row['cliente'];
					$retArray['tipo']    = $row['tipo'];
					$retArray['telef']   = $this->en_utf8($row['telefono']);
					$retArray['direc']   = $this->en_utf8($row['direc']);
					$retArray['desc']    = floatval($row['mmargen']);
					$retArray['telefono']= $this->en_utf8($row['telefono']);
					$retArray['ciudad']  = $this->en_utf8($row['ciudad1']);
					$retArray['estado']  = $this->en_utf8($row['estado']);
					$retArray['vendedor']= $row['vendedor'];
					$retArray['observa'] = $this->en_utf8($row['observa']);
					$retArray['contacto']= $this->en_utf8($row['contacto']);
					$retArray['grupo']   = $row['grupo'];
					$retArray['empleado']= $row['empleado'];
					$retArray['tiva']    = $row['tiva'];
					$retArray['dias']    = $row['formap'];
					$retArray['id']      = $row['id'];
					array_push($retorno, $retArray);
				}
			}
			if(count($retorno)>0)
				$sale = json_encode($retorno);
		}
		echo $sale;
		return true;
	}

	//******************************************************************
	// BUSCA LOS PRINCIPIOS ACTIVOS PARA SUNDECOB
	//
	function buscasundecob($tabla){

		$data = '[{ }]';
		if (in_array($tabla,array('dcomercial','forma','marca','material','pactivo','rubro','subrubro','unidad'))) {
			$mid  = $this->input->post('q');
			$qdb  = $this->db->escape('%'.$mid.'%');

			if($mid !== false){
				$retArray = $retorno = array();
				$mSQL="SELECT codigo, TRIM(descrip) AS descrip
					FROM sc_$tabla
					WHERE (id LIKE ${qdb} OR descrip LIKE ${qdb})
					ORDER BY descrip LIMIT ".$this->autolimit;
				if ( $tabla == 'pactivo'){
					$mSQL="SELECT id codigo, TRIM(descrip) AS descrip
						FROM sc_$tabla
						WHERE (codigo LIKE ${qdb} OR descrip LIKE ${qdb})
						ORDER BY descrip LIMIT ".$this->autolimit;
				}

				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$retArray['value']    = $row['codigo'];
						$retArray['label']    = '('.$row['codigo'].') '.$this->en_utf8($row['descrip']);
						$retArray['descrip']  = $this->en_utf8($row['descrip']);
						array_push($retorno, $retArray);
					}
				}
				if(count($data)>0)
					$data = json_encode($retorno);
			}
		}
		echo $data;
		return true;
	}

	//Busca las ubicaciones
	function buscaubica(){
		$mid  = $this->input->post('q');
		$qdb  = $this->db->escape('%'.$mid.'%');

		$data = '[{ }]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL  = "SELECT DISTINCT TRIM(ubica) AS ubica
			FROM sinv
			WHERE ubica LIKE ${qdb} AND TRIM(ubica)<>''
			ORDER BY ubica LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']    = $this->en_utf8($row['ubica']);
					$retArray['label']    = $this->en_utf8($row['ubica']);
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
	}

	#CAP-Busca propuestas fivegalo
	function buscapropuesta(){
		$codcli = $this->input->post('codcli');
		$dbcodcli = $this->db->escape($codcli);
		$mid = $this->input->post('q');
		$retorno = array();

		if($mid !== false){
			$qdb = $this->db->escape('%'.$mid.'%');

			if($codcli == '' || empty($codcli)){
				$mSQL = "SELECT numero,nombre,cod_cli,rifci,tasa1,ccobranza,tasa2
						FROM fpcm
						WHERE numero LIKE ${qdb} AND estatus = 'F'
						ORDER BY numero LIMIT ".$this->autolimit;
			}else{
				$mSQL = "SELECT numero,nombre,cod_cli,rifci,tasa1,ccobranza,tasa2
						FROM fpcm
						WHERE numero LIKE ${qdb} AND estatus = 'F' AND cod_cli = ${dbcodcli}
						ORDER BY numero LIMIT ".$this->autolimit;
			}

			$query = $this->db->query($mSQL);

			if ($query->num_rows() > 0){
				foreach($query->result_array() as $row) {
					$retorno[] = array(
						'value' 	=> $this->en_utf8($row['numero']),
						'label' 	=> $this->en_utf8($row['numero'].'-'.$row['nombre']),
						'nombre'	=> $this->en_utf8($row['nombre']),
						'cliente'	=> $this->en_utf8($row['cod_cli']),
						'rifci'		=> $this->en_utf8($row['rifci']),
						'tasa1'		=> floatval($row['tasa1']),
						'cobra'		=> floatval($row['ccobranza']),
						'tasa2'		=> floatval($row['tasa2'])
					);
				}
			}
		}

		header('Content-Type: application/json; charset=utf-8');

		echo json_encode($retorno);
	}

	//Busca las Grupo
	function buscagrupo(){
		$mid  = $this->input->post('q');
		$qdb  = $this->db->escape('%'.$mid.'%');

		$data = '[{ }]';
		if($mid !== false){
			$retArray = $retorno = array();

			$mSQL  = "
			SELECT a.grupo, CONCAT(a.depto,'-',a.linea,'-',a.grupo,'-',a.nom_grup) nombre, a.linea, a.depto, b.descrip nlinea, c.descrip ndepto, a.nom_grup ngrupo
			FROM grup a
			JOIN line b ON a.linea = b.linea
			JOIN dpto c ON a.depto = c.depto
			WHERE grupo LIKE ${qdb} OR nom_grup LIKE ${qdb}
			ORDER BY grupo LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']    = $this->en_utf8($row['grupo']);
					$retArray['label']    = $this->en_utf8($row['nombre']);
					$retArray['grupo']    = $this->en_utf8($row['grupo']);
					$retArray['linea']    = $this->en_utf8($row['linea']);
					$retArray['depto']    = $this->en_utf8($row['depto']);
					$retArray['nlinea']   = $this->en_utf8($row['nlinea']);
					$retArray['ndepto']   = $this->en_utf8($row['ndepto']);
					$retArray['ngrupo']   = $this->en_utf8($row['ngrupo']);

					array_push($retorno, $retArray);
				}
			}

		$data = json_encode($retorno);
		}
		echo $data;
	}


	function buscastarifa(){
		$mid  = $this->input->post('q');
		$qdb  = $this->db->escape('%'.$mid.'%');

		$data = '[{ }]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL  = "SELECT minimo, actividad, id
			FROM tarifa
			WHERE actividad LIKE $qdb
			ORDER BY actividad LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']    = $row['id'];
					$retArray['minimo']   = $row['minimo'];
					$retArray['actividad']= $this->en_utf8($row['actividad']);
					$retArray['label']    = $this->en_utf8($row['actividad'].' ( '.$row['minimo'].')');
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	//******************************************************************
	//  BUSCA LOS CLIENTES PARA COBRO DE SERVICIO
	//
	function buscascliser(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qmid = $this->db->escape($mid);
		$qdb  = $this->db->escape('%'.$mid.'%');

		$ut = $this->datasis->dameval("SELECT valor FROM utributa ORDER BY fecha DESC LIMIT 1");

		$data = '[ ]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="SELECT TRIM(a.nombre) AS nombre, TRIM(a.rifci) AS rifci, a.cliente, a.tipo , a.dire11 AS direc,
				IF(a.tarimonto>0,ROUND(a.tarimonto*$ut,2), ROUND(b.minimo*$ut,2)) precio1, a.upago, a.telefono, b.id codigo,
				IF(a.tarimonto>0,a.tarimonto,b.minimo) AS utribu,b.tipo AS taritipo
				FROM scli AS a
				JOIN tarifa AS b ON a.tarifa=b.id
				WHERE (cliente LIKE ${qdb} OR rifci LIKE ${qdb} OR nombre LIKE ${qdb})
				ORDER BY rifci LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$dt1 = DateTime::createFromFormat('Ymd',$row['upago'].'01');
					$dt2 = new DateTime();
					$interval = $dt1->diff($dt2);
					$cana = $interval->format('%m')+$interval->format('%Y')*12;

					$retArray['value']    = $row['cliente'];
					$retArray['label']    = '('.$row['rifci'].') '.$this->en_utf8($row['nombre']);
					$retArray['rifci']    = $row['rifci'];
					$retArray['nombre']   = $this->en_utf8($row['nombre']);
					$retArray['cod_cli']  = $this->en_utf8($row['cliente']);
					$retArray['codigo']   = $row['codigo'];
					$retArray['tipo']     = $row['tipo'];
					$retArray['precio1']  = $row['precio1'];
					$retArray['telefono'] = $row['telefono'];
					$retArray['upago']    = $row['upago'];
					$retArray['utribu']   = $row['utribu'];
					$retArray['taritipo'] = $row['taritipo'];
					$retArray['direc']    = $this->en_utf8($row['direc']);
					$retArray['cana']     = $cana;
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	//******************************************************************
	//  BUSCA LOS CLIENTES PARA COBRO DE SERVICIO DE GAS
	//
	function buscascligas(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qmid = $this->db->escape($mid);
		$qdb  = $this->db->escape('%'.$mid.'%');

		$data = '[ ]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="
			SELECT TRIM(a.nombre) AS nombre, TRIM(a.rifci) AS rifci, a.cliente, a.tipo,
			a.dire11 AS direc, b.codigo, a.status, a.codigo codapto, a.aparto, CONCAT(c.urbaniz,' ',c.edificio) direccion, c.edificio, c.urbaniz,
			if(a.tipo = 1, b.precio1, if( a.tipo=2, b.precio2, if( a.tipo=3, b.precio3, b.precio4 ))) precio1, a.telefono, a.upago, 1 utribu,
			a.tarifa taritipo, a.email
			FROM scli AS a
			JOIN sinv AS b ON b.codigo = 'TGAS'
			JOIN fedi AS c ON MID(a.codigo,1,5) = c.codigo
			WHERE a.codigo<>'' AND (a.cliente LIKE ${qdb} OR a.rifci LIKE ${qdb} OR a.nombre LIKE ${qdb} OR a.codigo LIKE ${qdb} )
			ORDER BY a.nombre LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$dt1 = DateTime::createFromFormat('Ymd',$row['upago'].'01');
					$dt2 = new DateTime();
					$interval = $dt1->diff($dt2);
					$cana = $interval->format('%m')+$interval->format('%Y')*12;

					$retArray['value']    = $row['cliente'];
					$retArray['label']    = $this->en_utf8($row['nombre'].' '.$row['urbaniz'].' '.$row['edificio'].' '.$row['aparto']) ;
					$retArray['rifci']    = $row['rifci'];
					$retArray['nombre']   = $this->en_utf8($row['nombre']);
					$retArray['cod_cli']  = $this->en_utf8($row['cliente']);
					$retArray['codigo']   = $row['codigo'];
					$retArray['tipo']     = $row['tipo'];
					$retArray['precio1']  = $row['precio1'];
					$retArray['telefono'] = $row['telefono'];
					$retArray['upago']    = substr($row['upago'],-2).'-'.substr($row['upago'],0,4);
					$retArray['taritipo'] = $row['taritipo'];
					$retArray['direc']    = $this->en_utf8($row['direc']);
					$retArray['cana']     = $cana;
					$retArray['codapto']  = $row['codapto'];
					$retArray['aparto']   = $row['aparto'];
					$retArray['direccion'] = '<div style="font-size:1.4em;text-align:center;">Urb: '.$row['direccion'].'</div>';
					$retArray['email']     = $row['email'];

					if ( $row['status'] == 'A')
						$retArray['estatus']  = '<span style="background:green;color:white;">ACTIVO</span>';
					elseif ($row['status'] == 'C')
						$retArray['estatus']  = '<span style="background:red;color:white;">CORTADO</span>';
					elseif ($row['status'] == 'S')
						$retArray['estatus']  = '<span style="background:yellow;">SUSPENDIDO</span>';
					elseif ($row['status'] == 'E')
						$retArray['estatus']  = '<span style="background:blue;color:white;">EXONERADO</span>';
					else
						$retArray['estatus']  = $row['status'];


					$monto = 0;
					//for ( $i = 1, )


					//$interval->format('%m')+$interval->format('%Y')*12;
					array_push($retorno, $retArray);
				}
			}
			//if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	/**************************************************************
	 *
	 *  BUSCA LAS RUTAS DE VAQUERAS
	 *
	*/
	function buscalruta(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$fecha = $this->input->post('fecha');
		if($fecha == false){
			$fecha=date('Y-m-d');
		}else{
			$edate   = explode('/',$fecha);
			$fecha   = date('Y-m-d',mktime(0, 0, 0, $edate[1],$edate[0],$edate[2]));
		}

		$qmid  = $this->db->escape($mid);
		$qdb   = $this->db->escape('%'.$mid.'%');
		$qfecha =$this->db->escape($fecha);

		$data = '[ ]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="SELECT DISTINCT TRIM(a.nombre) AS nombre, TRIM(a.codigo) AS codigo
				FROM lruta AS a
				JOIN lrece AS b ON a.codigo=b.ruta AND b.fecha=${qfecha}
				WHERE (a.codigo LIKE ${qdb} OR a.nombre LIKE ${qdb})
				ORDER BY a.nombre LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']    = $this->en_utf8($row['codigo']);
					$retArray['label']    = $this->en_utf8('('.$row['codigo'].') '.$row['nombre']);
					$retArray['nombre']   = $this->en_utf8($row['nombre']);
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	/**************************************************************
	 *
	 *  BUSCA LAS VAQUERAS
	 *
	*/
	function buscalvaca(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qmid = $this->db->escape($mid);
		$qdb  = $this->db->escape('%'.$mid.'%');

		$data = '[ ]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="SELECT a.id,TRIM(a.codigo) AS codigo, TRIM(a.nombre) AS nombre
				FROM lvaca AS a
				WHERE (a.codigo LIKE ${qdb} OR a.nombre LIKE ${qdb})
				ORDER BY a.nombre LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']    = $this->en_utf8($row['codigo']);
					$retArray['label']    = $this->en_utf8('('.$row['codigo'].') '.$row['nombre']);
					$retArray['nombre']   = $this->en_utf8($row['nombre']);
					$retArray['id']       = $row['id'];
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	//**************************************************************
	// BUSCA LOS INVENTARIO
	//
	function buscasinv(){
		$recargo= $this->datasis->traevalor('PFACRECARGO','(S/N) Aplica recago en pedidos');
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		$alma   = $this->input->post('alma');
		$codcli = $this->input->post('codcli');
		$vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
		$mcaub  = trim(strtoupper($this->datasis->traevalor('MULTICAUB','Permte la venta multialmacen en facturacion (s/N)')));
		$tasad  = $this->datasis->tasadolar();

		if($alma=='--'){ //Extrae el almacen del usuario
			$alma=$this->secu->getalmacen();
			if(empty($alma)){
				$alma=false;
			}
		}

		if($mid == false) $mid = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		if($vnega=='N'){
			$wwad = ($mcaub=='S')? 'i.existen,':'';
			$wvnega=" AND  IF(MID(a.tipo,1,1) IN ('S','C'),1, ((COALESCE(e.existen,0)+COALESCE(g.existen,${wwad} 0))>0 OR (b.suplemen=${qba} OR a.barras=${qba}))) ";
		}elseif($vnega=='C'){
			$wwad = ($mcaub=='S')? 'i.existen,':'';
			$wvnega=" AND (IF(MID(a.tipo,1,1) IN ('S','C'),1, ((COALESCE(e.existen,0)+COALESCE(g.existen,${wwad} 0))>0 OR (b.suplemen=${qba} OR a.barras=${qba}))) OR a.vnega='S') ";
		}else{
			$wvnega='';
		}

		$data = '[]';

		if($mid !== false){

			$prefac = array();
			$sql="SELECT TRIM(codigoa) AS codigo, SUM(IF(tipoa='F',1,-1)*cana) AS cana FROM sitems WHERE MID(numa,1,1)='_' AND fecha=CURDATE() AND tipoa<>'X' GROUP BY codigoa";
			$query  = $this->db->query($sql);
			if($query->num_rows() > 0){
				foreach($query->result() as  $row){
					$prefac[$row->codigo]=floatval($row->cana);
				}
			}


			$vdescu=$this->datasis->traevalor('DESCUFIJO');
			if($vdescu=='S') $colnom='a.descufijo'; else $colnom='0';
			if($alma === false){
				//Vemos si aplica descuento solo promocional
				if($this->db->table_exists('sinvpromo')){
					$mSQL = "
					SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio,
					a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,a.clase,a.alto, ";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup AS c ON a.grupo=c.grupo
					LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
					LEFT JOIN sinv      AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
					LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
					ORDER BY a.descrip LIMIT ".$this->autolimit;
				}else{
					$mSQL="
					SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(f.lote,'') AS lote,
					COALESCE(f.vence,'') AS vence,
					COALESCE(f.precio,0) AS precio,
					a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,a.clase,a.alto,";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup AS c ON a.grupo=c.grupo
					LEFT JOIN sinv AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
					LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
					ORDER BY a.descrip LIMIT ".$this->autolimit;
				}
			}else{
				$almadb  = $this->db->escape($alma);
				if($this->db->table_exists('sinvpromo')){
					$mSQL="
					SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),e.existen) AS existen,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(h.lote,'') AS lote,
					COALESCE(h.vence,'') AS vence,
					COALESCE(h.precio,0) AS precio,
					a.maxven, a.minven, a.fracci, COALESCE(i.existen,0) AS otalma, a.talicuota,a.clase,a.alto,";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup      AS c ON a.grupo=c.grupo
					LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
					LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
					LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
					LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
					LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
					LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
					ORDER BY a.descrip LIMIT ".$this->autolimit;

				}else{
					$mSQL="
					SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),e.existen) AS existen,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(h.lote,'') AS lote,
					COALESCE(h.vence,'') AS vence,
					COALESCE(h.precio,0) AS precio,
					IF(a.codigo='TPC',0,1) AS ordeni,
					a.maxven, a.minven, a.fracci,
					COALESCE(i.existen,0) AS otalma, a.talicuota,a.clase,a.alto,";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup      AS c ON a.grupo=c.grupo
					LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
					LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
					LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
					LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
					LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
					ORDER BY ordeni,a.descrip LIMIT ".$this->autolimit;
				}
			}
			//Fin del descuento promocional

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach($query->result_array() as  $row){
					$codigo = $row['codigo'];

					if($row['descufijo']>0){
						$descufijo=$row['descufijo']/100;
					}elseif($row['promo']>0){
						$descufijo=$row['promo']/100;
					}elseif($row['dgrupo']>0){
						$descufijo=$row['dgrupo']/100;
					}else{
						$descufijo = 0;
					}
					if($descufijo>1) $descufijo = 0;

					$retArray['label']     = '('.$row['codigo'].')'.$this->en_utf8($row['descrip']).' Bs.'.$row['precio1'].'  '.$row['existen'].'';
					$retArray['value']     = $this->en_utf8($row['codigo']);
					$retArray['codigo']    = $this->en_utf8($row['codigo']);
					$retArray['cana']      = $cana;
					$retArray['tipo']      = $row['tipo'];
					$retArray['peso']      = floatval($row['peso']);
					$retArray['alto']	   = intval($row['alto']);
					$retArray['ultimo']    = $row['ultimo'];
					$retArray['pond']      = $row['pond'];
					//$retArray['base1']     = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
					$retArray['base2']     = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']     = round($row['precio3']*100/(100+$row['iva']),2);
					//$retArray['base4']     = round($row['precio4']*100/(100+$row['iva']),2);

					$dbcod = $this->db->escape($this->en_utf8($row['codigo']));
					$invrw= $this->datasis->damerow("SELECT COUNT(*) as existe,recargo,comivend FROM inver WHERE codigo=${dbcod}");
					$existe= floatval($invrw['existe']);
					if($recargo!='S'){
						$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
						$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
						$retArray['based1']= round((($row['precio1']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
						$retArray['based4']= round(($row['precio4']*100/(100+$row['iva'])/$tasad),2);
					}elseif(!empty($codcli)){
						//Evalua zona
						$dbcodcli = $this->db->escape($codcli);
						$zona = $this->datasis->dameval("SELECT zona FROM scli WHERE cliente=${dbcodcli}");
						if(empty($zona || is_null($zona))){
							$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
							$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
							$retArray['based1']= round((($row['precio1']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
							$retArray['based4']= round(($row['precio4']*100/(100+$row['iva'])/$tasad),2);
						}else{
							//Obtiene porcentajes de recargo
							$dbzona = $this->db->escape($zona);
							$zonarw = $this->datasis->damerow("SELECT recargo,comivend FROM zona WHERE codigo=${dbzona}");
							$drecarg= floatval($zonarw['recargo']);
							$dcomivd= floatval($zonarw['comivend']);
							$totar	= floatval($drecarg+$dcomivd);
							if($existe==0){
								//Producto no esta en la lista de exentos
								$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
								$totrec = floatval((($totar*$valdol)/100)+$valdol);
								$retArray['base1'] = $totrec;
								$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);

								$retArray['based1']= round($totrec/$tasad,2);
								$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
							}else{
								//Producto si esta en la lista de exentos
								$inverr = trim($invrw['recargo']);
								$inverc = trim($invrw['comivend']);
								if($inverr=='S' && $inverc=='S'){
									$retArray['base4'] = round($row['precio1']*100/(100+$row['iva']),2);
									$retArray['base1'] = round(($row['precio4']*100/(100+$row['iva']))*(1-$descufijo),2);
									$retArray['based1']= round((($row['precio4']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
									$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
								}
								if($inverr=='S' && $inverc!='S'){
									$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
									$totrec = floatval((($dcomivd*$valdol)/100)+$valdol);
									$retArray['base1'] = $totrec;
									$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);

									$retArray['based1']= round($totrec/$tasad,2);
									$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
								}
								if($inverr!='S' && $inverc=='S'){
									$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
									$totrec = floatval((($drecarg*$valdol)/100)+$valdol);
									$retArray['base1'] = $totrec;
									$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);

									$retArray['based1']= round($totrec/$tasad,2);
									$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
								}
								if($inverr!='S' && $inverc!='S'){
									$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
									$totrec = floatval((($totar*$valdol)/100)+$valdol);
									$retArray['base1'] = $totrec;
									$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);

									$retArray['based1']= round($totrec/$tasad,2);
									$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
								}
							}
						}
					}else{
						$retArray['base4'] = round($row['precio1']*100/(100+$row['iva']),2);
						$retArray['base1'] = round(($row['precio4']*100/(100+$row['iva']))*(1-$descufijo),2);
						$retArray['based1']= round((($row['precio4']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
						$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
						/*
						$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
						$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
						$retArray['based1']= round((($row['precio1']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
						$retArray['based4']= round(($row['precio4']*100/(100+$row['iva'])/$tasad),2);
						*/
					}

					//$retArray['based1']    = round((($row['precio1']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
					$retArray['based2']    = round(($row['precio2']*100/(100+$row['iva'])/$tasad),2);
					$retArray['based3']    = round(($row['precio3']*100/(100+$row['iva'])/$tasad),2);
					//$retArray['based4']    = round(($row['precio4']*100/(100+$row['iva'])/$tasad),2);

					$retArray['descrip']   = $this->en_utf8($row['descrip']);
					$retArray['barras']    =  $this->en_utf8($row['barras']);
					//$retArray['descrip'] = wordwrap($row['descrip'], 25, '<br />');
					$retArray['iva']       = $row['iva'];
					$retArray['existen']   = (empty($row['existen']))? 0 : round($row['existen'],2);
					$retArray['marca']     =  $this->en_utf8(trim($row['marca']));
					$retArray['ubica']     =  $this->en_utf8(trim($row['ubica']));
					$retArray['unidad']    =  $this->en_utf8(trim($row['unidad']));
					$retArray['alterno']   =  $this->en_utf8(trim($row['alterno']));
					$retArray['id']        = intval($row['id']);
					$retArray['modides']   = strtoupper($row['modides']);
					$retArray['escala1']   = floatval($row['escala1']);
					$retArray['pescala1']  = floatval($row['pescala1']);
					$retArray['escala2']   = floatval($row['escala2']);
					$retArray['pescala2']  = floatval($row['pescala2']);
					$retArray['escala3']   = floatval($row['escala3']);
					$retArray['pescala3']  = floatval($row['pescala3']);
					$retArray['clave']     = trim($row['clave']);
					$retArray['bbarras']   = (intval($row['bbarras']))? 'S': 'N';
					$retArray['barra']     = (intval($row['bbarras']))? $row['barra']: '';
					$retArray['lote']      = trim($row['lote']);
					$retArray['vence']     = trim($row['vence']);
					$retArray['maxven']    = floatval($row['maxven']);
					$retArray['minven']    = floatval($row['minven']);
					$retArray['fracci']    = floatval($row['fracci']);
					$retArray['otalma']    = floatval($row['otalma']);
					$retArray['prefac']    = (isset($prefac[$codigo]))? floatval($prefac[$codigo]) : 0;
					$retArray['talicuota'] = trim($row['talicuota']);
					$retArray['cargo']     = trim($row['cargo']);
					$retArray['clase']     = trim($row['clase']);
					if($row['precio']>0){
						$retArray['precio1'] = $row['precio'];
						$retArray['preciod1']= round($row['precio']/$tasad,2);
					}else{
						$retArray['precio1'] = $row['precio1'];
						$retArray['preciod1']= round($row['precio1']/$tasad,2);
					}

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//**************************************************************
	// BUSCA LOS INVENTARIO PARA FINANCIADORA
	//
	function buscasinvfinancia(){
		$recargo= $this->datasis->traevalor('PFACRECARGO','(S/N) Aplica recago en pedidos');
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		$alma   = $this->input->post('alma');
		$codcli = $this->input->post('codcli');
		$vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
		$mcaub  = trim(strtoupper($this->datasis->traevalor('MULTICAUB','Permte la venta multialmacen en facturacion (s/N)')));
		$tasad  = $this->datasis->tasadolar();

		if($alma=='--'){ //Extrae el almacen del usuario
			$alma=$this->secu->getalmacen();
			if(empty($alma)){
				$alma=false;
			}
		}

		if($mid == false) $mid = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		if($vnega=='N'){
			$wwad = ($mcaub=='S')? 'i.existen,':'';
			$wvnega=" AND  IF(MID(a.tipo,1,1) IN ('S','C'),1, ((COALESCE(e.existen,0)+COALESCE(g.existen,${wwad} 0))>0 OR (b.suplemen=${qba} OR a.barras=${qba}))) ";
		}elseif($vnega=='C'){
			$wwad = ($mcaub=='S')? 'i.existen,':'';
			$wvnega=" AND (IF(MID(a.tipo,1,1) IN ('S','C'),1, ((COALESCE(e.existen,0)+COALESCE(g.existen,${wwad} 0))>0 OR (b.suplemen=${qba} OR a.barras=${qba}))) OR a.vnega='S') ";
		}else{
			$wvnega='';
		}

		$data = '[]';

		if($mid !== false){

			$prefac = array();
			$sql="SELECT TRIM(codigoa) AS codigo, SUM(IF(tipoa='F',1,-1)*cana) AS cana FROM sitems WHERE MID(numa,1,1)='_' AND fecha=CURDATE() AND tipoa<>'X' GROUP BY codigoa";
			$query  = $this->db->query($sql);
			if($query->num_rows() > 0){
				foreach($query->result() as  $row){
					$prefac[$row->codigo]=floatval($row->cana);
				}
			}


			$vdescu=$this->datasis->traevalor('DESCUFIJO');
			if($vdescu=='S') $colnom='a.descufijo'; else $colnom='0';
			if($alma === false){
				//Vemos si aplica descuento solo promocional
				if($this->db->table_exists('sinvpromo')){
					$mSQL = "
					SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio,
					a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,a.clase,a.alto, ";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup AS c ON a.grupo=c.grupo
					LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
					LEFT JOIN sinv      AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
					LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
					AND a.clase = 'X'
					ORDER BY a.descrip LIMIT ".$this->autolimit;
				}else{
					$mSQL="
					SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(f.lote,'') AS lote,
					COALESCE(f.vence,'') AS vence,
					COALESCE(f.precio,0) AS precio,
					a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,a.clase,a.alto,";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup AS c ON a.grupo=c.grupo
					LEFT JOIN sinv AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
					LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
					AND a.clase = 'X'
					ORDER BY a.descrip LIMIT ".$this->autolimit;
				}
			}else{
				$almadb  = $this->db->escape($alma);
				if($this->db->table_exists('sinvpromo')){
					$mSQL="
					SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),e.existen) AS existen,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(h.lote,'') AS lote,
					COALESCE(h.vence,'') AS vence,
					COALESCE(h.precio,0) AS precio,
					a.maxven, a.minven, a.fracci, COALESCE(i.existen,0) AS otalma, a.talicuota,a.clase,a.alto,";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup      AS c ON a.grupo=c.grupo
					LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
					LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
					LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
					LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
					LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
					LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
					AND a.clase = 'X'
					ORDER BY a.descrip LIMIT ".$this->autolimit;

				}else{
					$mSQL="
					SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),e.existen) AS existen,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(h.lote,'') AS lote,
					COALESCE(h.vence,'') AS vence,
					COALESCE(h.precio,0) AS precio,
					IF(a.codigo='TPC',0,1) AS ordeni,
					a.maxven, a.minven, a.fracci,
					COALESCE(i.existen,0) AS otalma, a.talicuota,a.clase,a.alto,";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup      AS c ON a.grupo=c.grupo
					LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
					LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
					LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
					LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
					LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
					AND a.clase = 'X'
					ORDER BY ordeni,a.descrip LIMIT ".$this->autolimit;
				}
			}
			//Fin del descuento promocional

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach($query->result_array() as  $row){
					$codigo = $row['codigo'];

					if($row['descufijo']>0){
						$descufijo=$row['descufijo']/100;
					}elseif($row['promo']>0){
						$descufijo=$row['promo']/100;
					}elseif($row['dgrupo']>0){
						$descufijo=$row['dgrupo']/100;
					}else{
						$descufijo = 0;
					}
					if($descufijo>1) $descufijo = 0;

					$retArray['label']     = '('.$row['codigo'].')'.$this->en_utf8($row['descrip']).' Bs.'.$row['precio1'].'  '.$row['existen'].'';
					$retArray['value']     = $this->en_utf8($row['codigo']);
					$retArray['codigo']    = $this->en_utf8($row['codigo']);
					$retArray['cana']      = $cana;
					$retArray['tipo']      = $row['tipo'];
					$retArray['peso']      = floatval($row['peso']);
					$retArray['alto']	   = intval($row['alto']);
					$retArray['ultimo']    = $row['ultimo'];
					$retArray['pond']      = $row['pond'];
					//$retArray['base1']     = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
					$retArray['base2']     = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']     = round($row['precio3']*100/(100+$row['iva']),2);
					//$retArray['base4']     = round($row['precio4']*100/(100+$row['iva']),2);

					$dbcod = $this->db->escape($this->en_utf8($row['codigo']));
					$invrw= $this->datasis->damerow("SELECT COUNT(*) as existe,recargo,comivend FROM inver WHERE codigo=${dbcod}");
					$existe= floatval($invrw['existe']);
					if($recargo!='S'){
						$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
						$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
						$retArray['based1']= round((($row['precio1']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
						$retArray['based4']= round(($row['precio4']*100/(100+$row['iva'])/$tasad),2);
					}elseif(!empty($codcli)){
						//Evalua zona
						$dbcodcli = $this->db->escape($codcli);
						$zona = $this->datasis->dameval("SELECT zona FROM scli WHERE cliente=${dbcodcli}");
						if(empty($zona || is_null($zona))){
							$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
							$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
							$retArray['based1']= round((($row['precio1']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
							$retArray['based4']= round(($row['precio4']*100/(100+$row['iva'])/$tasad),2);
						}else{
							//Obtiene porcentajes de recargo
							$dbzona = $this->db->escape($zona);
							$zonarw = $this->datasis->damerow("SELECT recargo,comivend FROM zona WHERE codigo=${dbzona}");
							$drecarg= floatval($zonarw['recargo']);
							$dcomivd= floatval($zonarw['comivend']);
							$totar	= floatval($drecarg+$dcomivd);
							if($existe==0){
								//Producto no esta en la lista de exentos
								$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
								$totrec = floatval((($totar*$valdol)/100)+$valdol);
								$retArray['base1'] = $totrec;
								$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);

								$retArray['based1']= round($totrec/$tasad,2);
								$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
							}else{
								//Producto si esta en la lista de exentos
								$inverr = trim($invrw['recargo']);
								$inverc = trim($invrw['comivend']);
								if($inverr=='S' && $inverc=='S'){
									$retArray['base4'] = round($row['precio1']*100/(100+$row['iva']),2);
									$retArray['base1'] = round(($row['precio4']*100/(100+$row['iva']))*(1-$descufijo),2);
									$retArray['based1']= round((($row['precio4']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
									$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
								}
								if($inverr=='S' && $inverc!='S'){
									$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
									$totrec = floatval((($dcomivd*$valdol)/100)+$valdol);
									$retArray['base1'] = $totrec;
									$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);

									$retArray['based1']= round($totrec/$tasad,2);
									$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
								}
								if($inverr!='S' && $inverc=='S'){
									$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
									$totrec = floatval((($drecarg*$valdol)/100)+$valdol);
									$retArray['base1'] = $totrec;
									$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);

									$retArray['based1']= round($totrec/$tasad,2);
									$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
								}
								if($inverr!='S' && $inverc!='S'){
									$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
									$totrec = floatval((($totar*$valdol)/100)+$valdol);
									$retArray['base1'] = $totrec;
									$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);

									$retArray['based1']= round($totrec/$tasad,2);
									$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
								}
							}
						}
					}else{
						$retArray['base4'] = round($row['precio1']*100/(100+$row['iva']),2);
						$retArray['base1'] = round(($row['precio4']*100/(100+$row['iva']))*(1-$descufijo),2);
						$retArray['based1']= round((($row['precio4']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
						$retArray['based4']= round(($row['precio1']*100/(100+$row['iva'])/$tasad),2);
						/*
						$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
						$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
						$retArray['based1']= round((($row['precio1']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
						$retArray['based4']= round(($row['precio4']*100/(100+$row['iva'])/$tasad),2);
						*/
					}

					//$retArray['based1']    = round((($row['precio1']*100/(100+$row['iva']))*(1-$descufijo))/$tasad,2);
					$retArray['based2']    = round(($row['precio2']*100/(100+$row['iva'])/$tasad),2);
					$retArray['based3']    = round(($row['precio3']*100/(100+$row['iva'])/$tasad),2);
					//$retArray['based4']    = round(($row['precio4']*100/(100+$row['iva'])/$tasad),2);

					$retArray['descrip']   = $this->en_utf8($row['descrip']);
					$retArray['barras']    =  $this->en_utf8($row['barras']);
					//$retArray['descrip'] = wordwrap($row['descrip'], 25, '<br />');
					$retArray['iva']       = $row['iva'];
					$retArray['existen']   = (empty($row['existen']))? 0 : round($row['existen'],2);
					$retArray['marca']     =  $this->en_utf8(trim($row['marca']));
					$retArray['ubica']     =  $this->en_utf8(trim($row['ubica']));
					$retArray['unidad']    =  $this->en_utf8(trim($row['unidad']));
					$retArray['alterno']   =  $this->en_utf8(trim($row['alterno']));
					$retArray['id']        = intval($row['id']);
					$retArray['modides']   = strtoupper($row['modides']);
					$retArray['escala1']   = floatval($row['escala1']);
					$retArray['pescala1']  = floatval($row['pescala1']);
					$retArray['escala2']   = floatval($row['escala2']);
					$retArray['pescala2']  = floatval($row['pescala2']);
					$retArray['escala3']   = floatval($row['escala3']);
					$retArray['pescala3']  = floatval($row['pescala3']);
					$retArray['clave']     = trim($row['clave']);
					$retArray['bbarras']   = (intval($row['bbarras']))? 'S': 'N';
					$retArray['barra']     = (intval($row['bbarras']))? $row['barra']: '';
					$retArray['lote']      = trim($row['lote']);
					$retArray['vence']     = trim($row['vence']);
					$retArray['maxven']    = floatval($row['maxven']);
					$retArray['minven']    = floatval($row['minven']);
					$retArray['fracci']    = floatval($row['fracci']);
					$retArray['otalma']    = floatval($row['otalma']);
					$retArray['prefac']    = (isset($prefac[$codigo]))? floatval($prefac[$codigo]) : 0;
					$retArray['talicuota'] = trim($row['talicuota']);
					$retArray['cargo']     = trim($row['cargo']);
					$retArray['clase']     = trim($row['clase']);
					if($row['precio']>0){
						$retArray['precio1'] = $row['precio'];
						$retArray['preciod1']= round($row['precio']/$tasad,2);
					}else{
						$retArray['precio1'] = $row['precio1'];
						$retArray['preciod1']= round($row['precio1']/$tasad,2);
					}

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//**************************************************************
	// BUSCA LOS INVENTARIO
	//
	function buscasinvpfac(){
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		$alma   = $this->input->post('alma');
		$vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
		$mcaub  = trim(strtoupper($this->datasis->traevalor('MULTICAUB','Permte la venta multialmacen en facturacion (s/N)')));
		$tasad  = $this->datasis->tasadolar();

		if($alma=='--'){ //Extrae el almacen del usuario
			$alma=$this->secu->getalmacen();
			if(empty($alma)){
				$alma=false;
			}
		}

		if($mid == false) $mid = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		if($vnega=='N'){
			$wwad = ($mcaub=='S')? 'i.existen,':'';
			$wvnega=" AND  IF(MID(a.tipo,1,1) IN ('S','C'),1, ((COALESCE(e.existen,0)+COALESCE(g.existen,${wwad} 0))>0 OR (b.suplemen=${qba} OR a.barras=${qba}))) ";
		}elseif($vnega=='C'){
			$wwad = ($mcaub=='S')? 'i.existen,':'';
			$wvnega=" AND (IF(MID(a.tipo,1,1) IN ('S','C'),1, ((COALESCE(e.existen,0)+COALESCE(g.existen,${wwad} 0))>0 OR (b.suplemen=${qba} OR a.barras=${qba}))) OR a.vnega='S') ";
		}else{
			$wvnega='';
		}

		$data = '[]';

		if($mid !== false){

			$prefac = array();
			$sql="SELECT TRIM(codigoa) AS codigo, SUM(IF(tipoa='F',1,-1)*cana) AS cana FROM sitems WHERE MID(numa,1,1)='_' AND fecha=CURDATE() AND tipoa<>'X' GROUP BY codigoa";
			$query  = $this->db->query($sql);
			if($query->num_rows() > 0){
				foreach($query->result() as  $row){
					$prefac[$row->codigo]=floatval($row->cana);
				}
			}


			$vdescu=$this->datasis->traevalor('DESCUFIJO');
			if($vdescu=='S') $colnom='a.descufijo'; else $colnom='0';
			if($alma === false){
				//Vemos si aplica descuento solo promocional
				if($this->db->table_exists('sinvpromo')){
					$mSQL = "
					SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio,a.preciod1,a.preciod2,a.preciod3,a.preciod4, a.based1,a.based2,a.based3,a.based4,
					a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,a.clase, ";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup AS c ON a.grupo=c.grupo
					LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
					LEFT JOIN sinv      AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
					LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
					ORDER BY a.descrip LIMIT ".$this->autolimit;
				}else{
					$mSQL="
					SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(f.lote,'') AS lote,
					COALESCE(f.vence,'') AS vence,
					COALESCE(f.precio,0) AS precio,
					a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,a.clase,a.preciod1,a.preciod2,a.preciod3,a.preciod4, a.based1,a.based2,a.based3,a.based4,";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup AS c ON a.grupo=c.grupo
					LEFT JOIN sinv AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
					LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
					ORDER BY a.descrip LIMIT ".$this->autolimit;
				}
			}else{
				$almadb  = $this->db->escape($alma);
				if($this->db->table_exists('sinvpromo')){
					$mSQL="
					SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),e.existen) AS existen,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(h.lote,'') AS lote,
					COALESCE(h.vence,'') AS vence,
					COALESCE(h.precio,0) AS precio,
					a.maxven, a.minven, a.fracci, COALESCE(i.existen,0) AS otalma, a.talicuota,a.clase,a.preciod1,a.preciod2,a.preciod3,a.preciod4,a.based1,a.based2,a.based3,a.based4,";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup      AS c ON a.grupo=c.grupo
					LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
					LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
					LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
					LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
					LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
					LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
					ORDER BY a.descrip LIMIT ".$this->autolimit;

				}else{
					$mSQL="
					SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
					a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),e.existen) AS existen,a.id,a.modides,
					a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
					COALESCE(h.lote,'') AS lote,
					COALESCE(h.vence,'') AS vence,
					COALESCE(h.precio,0) AS precio,
					IF(a.codigo='TPC',0,1) AS ordeni,
					a.maxven, a.minven, a.fracci,
					COALESCE(i.existen,0) AS otalma, a.talicuota,a.clase,a.preciod1,a.preciod2,a.preciod3,a.preciod4, a.based1,a.based2,a.based3,a.based4, ";
					$mCARGO = " '' cargo ";
					$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
					if ($hay == 1){
						$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
					}
					$mSQL .= $mCARGO."
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					LEFT JOIN grup      AS c ON a.grupo=c.grupo
					LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
					LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
					LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
					LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
					LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
					ORDER BY ordeni,a.descrip LIMIT ".$this->autolimit;
				}
			}
			//Fin del descuento promocional

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach($query->result_array() as  $row){
					$codigo = $row['codigo'];

					if($row['descufijo']>0){
						$descufijo=$row['descufijo']/100;
					}elseif($row['promo']>0){
						$descufijo=$row['promo']/100;
					}elseif($row['dgrupo']>0){
						$descufijo=$row['dgrupo']/100;
					}else{
						$descufijo = 0;
					}
					if($descufijo>1) $descufijo = 0;

					$retArray['label']     = '('.$row['codigo'].')'.$this->en_utf8($row['descrip']).' Bs.'.$row['precio1'].'  '.$row['existen'].'';
					$retArray['value']     = $this->en_utf8($row['codigo']);
					$retArray['codigo']    = $this->en_utf8($row['codigo']);
					$retArray['cana']      = $cana;
					$retArray['tipo']      = $row['tipo'];
					$retArray['peso']      = floatval($row['peso']);
					$retArray['ultimo']    = $row['ultimo'];
					$retArray['pond']      = $row['pond'];
					$retArray['base1']     = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
					$retArray['base2']     = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']     = round($row['precio3']*100/(100+$row['iva']),2);
					$retArray['base4']     = round($row['precio4']*100/(100+$row['iva']),2);

					$retArray['based1']    = $row['based1'];
					$retArray['based2']    = $row['based2'];
					$retArray['based3']    = $row['based3'];
					$retArray['based4']    = $row['based4'];

					$retArray['descrip']   = $this->en_utf8($row['descrip']);
					$retArray['barras']    =  $this->en_utf8($row['barras']);
					//$retArray['descrip'] = wordwrap($row['descrip'], 25, '<br />');
					$retArray['iva']       = $row['iva'];
					$retArray['existen']   = (empty($row['existen']))? 0 : round($row['existen'],2);
					$retArray['marca']     =  $this->en_utf8(trim($row['marca']));
					$retArray['ubica']     =  $this->en_utf8(trim($row['ubica']));
					$retArray['unidad']    =  $this->en_utf8(trim($row['unidad']));
					$retArray['alterno']   =  $this->en_utf8(trim($row['alterno']));
					$retArray['id']        = intval($row['id']);
					$retArray['modides']   = strtoupper($row['modides']);
					$retArray['escala1']   = floatval($row['escala1']);
					$retArray['pescala1']  = floatval($row['pescala1']);
					$retArray['escala2']   = floatval($row['escala2']);
					$retArray['pescala2']  = floatval($row['pescala2']);
					$retArray['escala3']   = floatval($row['escala3']);
					$retArray['pescala3']  = floatval($row['pescala3']);
					$retArray['clave']     = trim($row['clave']);
					$retArray['bbarras']   = (intval($row['bbarras']))? 'S': 'N';
					$retArray['barra']     = (intval($row['bbarras']))? $row['barra']: '';
					$retArray['lote']      = trim($row['lote']);
					$retArray['vence']     = trim($row['vence']);
					$retArray['maxven']    = floatval($row['maxven']);
					$retArray['minven']    = floatval($row['minven']);
					$retArray['fracci']    = floatval($row['fracci']);
					$retArray['otalma']    = floatval($row['otalma']);
					$retArray['prefac']    = (isset($prefac[$codigo]))? floatval($prefac[$codigo]) : 0;
					$retArray['talicuota'] = trim($row['talicuota']);
					$retArray['cargo']     = trim($row['cargo']);
					$retArray['clase']     = trim($row['clase']);
					if($row['precio']>0){
						$retArray['precio1'] = $row['precio'];
						$retArray['preciod1']= $row['preciod1'];
					}else{
						$retArray['precio1'] = $row['precio1'];
						$retArray['preciod1']= $row['preciod1'];
					}

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}



	/**************************************************************
	 *
	 *  BUSCA LOS INVENTARIO DESDE AFUERA DE WP
	 *
	*/
	function buscasinvex(){
		$comodin= $this->datasis->traevalor('COMODIN');

		$mid    = $this->uri->segment($this->uri->total_segments());

		if($mid == false) {
			echo 'Consulta Vacia';
			return;
		}

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		$data = '[]';
		if($mid !== false){

			// Busca
			$mSQL="
			SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo,
			a.precio1, precio2, precio3, precio4, a.iva, if(a.existen>=0,a.existen,0) existen,
			a.tipo,a.peso, a.ultimo, a.pond, a.barras, a.marca, a.modelo
			FROM sinv AS a
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb}) AND a.activo='S'
			ORDER BY if(a.existen>0,0,1), a.descrip LIMIT 30";

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['codigo']  = $row['codigo'];
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = $row['peso'];
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['base1']   = round($row['precio1']*100/(100+$row['iva']),2);
					$retArray['base2']   = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']   = round($row['precio3']*100/(100+$row['iva']),2);
					$retArray['base4']   = round($row['precio4']*100/(100+$row['iva']),2);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['barras']  = $row['barras'];
					$retArray['iva']     = $row['iva'];
					$retArray['existen'] = $row['existen'];
					$retArray['marca']   = $row['marca'];
					$retArray['modelo']  = $row['modelo'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}




	/**************************************************************
	 *
	 *  BUSCA LOS INVENTARIO
	 *
	*/
	function buscarnoti(){
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();

			$mSQL="
				SELECT DISTINCT a.id AS numero, a.serial AS codigo,
				a.precio1,precio2,precio3,precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras
				FROM rnoti AS a
				WHERE (a.id LIKE $qdb OR a.nomcliente LIKE  $qdb OR a.serial=${qba}) a.estado<>'ENTREGADO'
				ORDER BY a.id LIMIT ".$this->autolimit;
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']   = '('.$row['codigo'].')'.$this->en_utf8($row['descrip']).' Bs.'.$row['precio1'].'  '.$row['existen'].'';
					$retArray['value']   = $row['codigo'];
					$retArray['codigo']  = $row['codigo'];
					$retArray['cana']    = $cana;
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = $row['peso'];
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['base1']   = round($row['precio1']*100/(100+$row['iva']),2);
					$retArray['base2']   = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']   = round($row['precio3']*100/(100+$row['iva']),2);
					$retArray['base4']   = round($row['precio4']*100/(100+$row['iva']),2);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['barras']  = $row['barras'];
					//$retArray['descrip'] = wordwrap($row['descrip'], 25, '<br />');
					$retArray['iva']     = $row['iva'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//Trae el precio 1 para las tarifas de estacionamiento
	function buscaprecio1(){
		$mid  = $this->input->post('q');

		$data=array(0.0,0.0);
		if($mid !== false){
			$dbmid = $this->db->escape($mid);
			$retArray = $retorno = array();
			$mSQL="SELECT base1,base2,iva FROM sinv WHERE codigo=${dbmid} LIMIT 1";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				$row  = $query->row();
				$data = array($row->base1,$row->base2,$row->iva);
			}
		}
		echo json_encode($data);
		return true;
	}

	//Busca los transportistas para las recepciones
	function lrecetrans(){
		$mid    = $this->input->post('q');

		$data = '[]';
		if($mid !== false && preg_match('/^[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/', $mid)){
			$date    = DateTime::createFromFormat('d/m/Y', $mid);
			$dbfecha = $this->db->escape($date->format('Y-m-d'));

			$dbmid = $this->db->escape($mid);
			$retArray = $retorno = array();

			$mSQL="SELECT id, CONCAT(ruta, ' ', nombre) AS val
			FROM lrece
			WHERE fechal=${dbfecha} AND MID(ruta,1,1)='G'
			ORDER BY nombre";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = $this->en_utf8(trim($row['val']));
					$retArray['value']    = $row['id'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	//Busca los efectos para ser conciliados
	function buscaconci(){
		$mid  = $this->input->post('codbanc');
		$mid2 = $this->input->post('fecha');

		$data = '[]';
		if($mid !== false && preg_match("/^(0[1-9]|1[012])\/[0-9]{4}$/", $mid2)){

			$edate   = explode('/',$mid2);

			$fdesde  = date('Y-m-d',mktime(0, 0, 0, $edate[0]-3,1,$edate[1]));
			$fecha   = date('Y-m-d',mktime(0, 0, 0, $edate[0]+1,0,$edate[1]));
			$dbfecha = $this->db->escape($fecha);
			$dbfdesde= $this->db->escape($fdesde);

			$dbmid = $this->db->escape($mid);
			$retArray = $retorno = array();

			$cana= $this->datasis->dameval("SELECT COUNT(*) AS cana FROM bmov
				WHERE codbanc=${dbmid} AND anulado<>'S' AND liable<>'N'
				AND fecha <= ${dbfecha}
				AND (concilia='0000-00-00' OR concilia IS NULL OR concilia=${dbfecha})");
			$cana = intval($cana);
			if($cana < 3000){
				$ww='';
			}else{
				$ww="AND fecha > ${dbfdesde}";
			}

			$mSQL="SELECT id,numero, tipo_op AS tipo, fecha, monto,concilia
			FROM bmov
			WHERE codbanc=${dbmid} AND anulado<>'S' AND liable<>'N'
			AND fecha <= ${dbfecha} ${ww}
			AND (concilia='0000-00-00' OR concilia IS NULL OR concilia=${dbfecha})
			ORDER BY fecha,transac, numero";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$objdate = date_create($row['fecha']);

					$retArray['id']      = $row['id'];
					$retArray['numero']  = $row['numero'];
					$retArray['tipo']    = $row['tipo'];
					$retArray['fecha']   = $objdate->format('d/m/Y');
					$retArray['monto']   = $row['monto'];
					$retArray['concilia']= (empty($row['concilia']) || $row['concilia']=='0000-00-00')? false : true;

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}

	//******************************************************************
	//Busca icon
	function buscaicon(){
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb    = $this->db->escape('%'.$mid.'%');
		$qba    = $this->db->escape($mid);
		$tipo   = $this->input->post('tipo');

		$data = '[]';
		if($mid !== false && $tipo!==false){
			if($tipo=='E'){
				$tipo='I';
			}elseif($tipo=='S'){
				$tipo='E';
			}else{
				echo $data;
				return;
			}

			$dbtipo = $this->db->escape($tipo);
			$retArray = $retorno = array();

			$mSQL="SELECT TRIM(a.codigo) AS codigo, a.concepto
				FROM icon AS a
				WHERE (a.codigo LIKE ${qdb} OR a.concepto LIKE  ${qdb}) AND tipo=${dbtipo}
				ORDER BY a.concepto LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = $this->en_utf8('('.$row['codigo'].') '.trim($row['concepto']));
					$retArray['value']    = $row['codigo'];
					$retArray['concepto'] = $this->en_utf8(trim($row['concepto']));
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	// Busca sinv solo articulos para compras con codigos alternos
	//
	function buscascstart($serv='N'){
		$comodin = $this->datasis->traevalor('COMODIN');
		$mid     = $this->input->post('q');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}

		$qdb    = $this->db->escape($mid.'%');
		$qba    = $this->db->escape($mid);
		$sprv   = $this->input->post('sprv');

		$tasag = $tasar = $tasaa = 0;
		$ivaactual = $this->datasis->ivaplica();
		if(count($ivaactual)>0){
			$tasag = floatval($ivaactual['tasa']);
			$tasar = floatval($ivaactual['redutasa']);
			$tasaa = floatval($ivaactual['sobretasa']);
		}

		$femision  = $this->input->post('femision');
		if(!empty($femision)){
			$dbfemision = $this->_humandate($femision);
			if(preg_match('/[1-9][0-9]{3}\-?[01][0-9]\-?[0123][0-9]/',$dbfemision)){
				$ivaaplica  = $this->datasis->ivaplica($dbfemision);
			}else{
				$ivaaplica  = $this->datasis->ivaplica();
			}
		}else{
			$ivaaplica = $ivaactual;
		}

		// BUSCA POR CODIGO DE PROVEEDOR
		$data = '[ ]';
		if($mid !== false){
			$retArray = $retorno = array();

			$mSQL=" FROM sinv AS a LEFT JOIN barraspos AS b ON a.codigo=b.codigo LEFT JOIN sinvprov f ON a.codigo=f.codigo AND a.prov1=f.proveed ";
			if(!empty($sprv)){
				$dbsprv = $this->db->escape($sprv);
				$mSQL.="LEFT JOIN sinvprov  AS c ON c.proveed=${dbsprv} AND c.codigo=a.codigo ";
				$ww = 'OR c.codigop LIKE '.$qdb;
			}else{
				$ww ='';
			}

			if($serv=='S'){
				$mSQL .= 'LEFT JOIN mgas  AS d ON a.gasto=d.codigo';
				$wwser = '(a.tipo=\'Articulo\' OR (a.tipo=\'Servicio\' AND d.codigo IS NOT NULL))';
				$sdesc = 'IF(a.tipo=\'Articulo\',TRIM(a.descrip),TRIM(d.descrip))';
			}else{
				$wwser = 'a.tipo=\'Articulo\'';
				$sdesc = 'TRIM(a.descrip)';
			}

			$mSQL="SELECT DISTINCT ${sdesc} AS descrip, TRIM(a.codigo) AS codigo, a.precio1,precio2,precio3,precio4, a.iva,a.existen,a.tipo, a.alterno, a.barras
				,a.peso, a.ultimo, a.pond, a.standard,a.dolar, a.formcal, a.activo, a.exmax-a.existen AS sug, f.codigop ".$mSQL;

			$mSQL.=" WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR b.suplemen=${qba} OR a.alterno LIKE ${qdb} ${ww}) AND ${wwser}
				ORDER BY a.descrip LIMIT ".$this->autolimit;
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ){
					$sug = floatval($row['sug']);
					$retArray['label']   = $this->en_utf8('('.$row['codigo'].') '.$row['descrip'].' '.$row['precio1'].' Bs. - '.$row['existen']);
					$retArray['value']   = $this->en_utf8($row['codigo']);
					$retArray['codigo']  = $this->en_utf8($row['codigo']);
					$retArray['cana']    = $cana;
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = $row['peso'];
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['standard']= $row['standard'];
					$retArray['dolar']= $row['dolar'];
					$retArray['formcal'] = $row['formcal'];
					$retArray['existen'] = floatval($row['existen']);
					$retArray['base1']   = $row['precio1']*100/(100+$row['iva']);
					$retArray['base2']   = $row['precio2']*100/(100+$row['iva']);
					$retArray['base3']   = $row['precio3']*100/(100+$row['iva']);
					$retArray['base4']   = $row['precio4']*100/(100+$row['iva']);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					//$retArray['descrip'] = wordwrap($row['descrip'], 25, '<br />');
					$retArray['activo']  = $row['activo'];
					$retArray['sug']     = ($sug>0)? $sug : $cana;
					$retArray['alterno'] = $this->en_utf8($row['barras']);
					$retArray['codprv']  = $this->en_utf8($row['codigop']);

					//Hace las correcciones para efectos con alicuotas anteriores
					$iva = floatval($row['iva']);
					if($iva>0){
						if($iva==$tasag){
							$iva = floatval($ivaaplica['tasa']);
						}elseif($iva==$tasar){
							$iva = floatval($ivaaplica['redutasa']);
						}elseif($iva==$tasaa){
							$iva = floatval($ivaaplica['sobretasa']);
						}
					}
					$retArray['iva'] = $iva;

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}

	function getivas(){
		$femision  = $this->input->post('femision');
		if(!empty($femision)){
			$nfemision = $this->_humandate($femision);
			if(preg_match('/[1-9][0-9]{3}\-?[01][0-9]\-?[0123][0-9]/',$nfemision)){
				$ivaaplica  = $this->datasis->ivaplica($nfemision);
			}
		}else{
			$ivaaplica  = $this->datasis->ivaplica();
		}
		echo json_encode($ivaaplica);
	}

	function getivasdev(){
		$factura = $this->input->post('factura');
		if(!empty($factura)){
			$dbfactura = $this->db->escape($factura);
			$femision  = $this->datasis->dameval("SELECT fecha FROM sfac WHERE tipo_doc='F' AND numero=${dbfactura}");
			if(!empty($femision)){
				if(preg_match('/[1-9][0-9]{3}\-?[01][0-9]\-?[0123][0-9]/',$femision)){
					$ivaaplica  = $this->datasis->ivaplica($femision);
				}
			}else{
				$ivaaplica  = $this->datasis->ivaplica();
			}
			echo json_encode($ivaaplica);
		}
	}

	function buscascstcambio()
{
    $mid = $this->input->post('q');
    $qdb = $this->db->escape('%' . $mid . '%');

    $data = '[{}]';
    if ($mid !== false) {
        $retArray = $retorno = array();

        $mSQL = "
            SELECT
                id,
                tipo_doc,
                numero,
                CONCAT_WS(' ', tipo_doc, numero, proveed, nombre,
                    DATE_FORMAT(fecha,'%d/%m/%Y')) AS descrip
            FROM scst
            WHERE (numero LIKE {$qdb} OR nombre LIKE {$qdb})
              AND tipo_doc IN ('FC','NE')
            ORDER BY fecha DESC, control DESC
            LIMIT 20";

        $query = $this->db->query($mSQL);
        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $row) {
                $retArray['value']    = $this->en_utf8($row['descrip']);
                $retArray['label']    = $this->en_utf8($row['descrip']);
                $retArray['numero']   = $this->en_utf8($row['numero']);
                $retArray['tipo_doc'] = $this->en_utf8($row['tipo_doc']);
                array_push($retorno, $retArray);
            }
        }

        $data = json_encode($retorno);
    }
    echo $data;
}
	// Busca sinv solo articulos
	function buscasinvart_nuevo($activo='S',$chneg='N'){
		$alma   = $this->input->post('alma');
		$dbalma = $this->db->escape($alma);

		$gasto  = $this->datasis->dameval("SELECT gasto FROM caub WHERE ubica=${dbalma}");

		if($activo=='S'){
			$activo=' AND a.activo=\'S\'';
		}else{
			$activo='';
		}

		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();

			if(empty($alma)){
				$mcana='a.existen';
				$mjoin='';
			}else{
				if($gasto<>'S'){
					$mcana='c.existen';
					$mjoin='LEFT JOIN itsinv AS c ON a.codigo=c.codigo AND c.alma='.$dbalma;
				}else{
					$mcana='a.existen';
					$mjoin='';
				}
			}

			if($chneg!='S'){
				$vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
				if($vnega=='N'){
					if($gasto<>'S'){
						$wvnega=" AND ${mcana}>0 ";
					}else{
						$wvnega='';
					}
				}else{
					$wvnega='';
				}
			}else{
				$wvnega='';
			}

			$warti = " AND MID(a.tipo,1,1) IN ('A','F') ";
			if(trim(strtoupper($this->datasis->traevalor('SNTESERVICIOS','Entregar Servicios'))) == 'S' )
				$warti = "";

			$sntepreciodolar = $this->datasis->traevalor('SNTEPRECIODOLAR','(S)Muestra el precio en dolares en snte');
			if($sntepreciodolar<>'S'){
				###################
				# BUSCA SIN DOLAR #
				###################
				$mSQL="SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, TRIM(a.alterno) AS alterno, a.precio1,precio2,precio3,precio4, a.iva,${mcana},a.tipo,
					a.peso, a.ultimo, a.pond, a.fracci, COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio, a.standard, a.dolar
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					${mjoin}
					LEFT JOIN lotesinv AS f ON a.codigo=f.codigo AND f.existen > 0 AND f.alma = ${dbalma}
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR b.suplemen=${qba} OR a.alterno LIKE ${qba})
						${activo} ${warti} ${wvnega}
					ORDER BY a.descrip LIMIT ".$this->autolimit;
			}

			if($sntepreciodolar=='S'){
				###################
				# BUSCA CON DOLAR #
				###################
				$mSQL="SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, TRIM(a.alterno) AS alterno, a.precio1,precio2,precio3,precio4, a.iva,${mcana},a.tipo,
					a.peso, a.ultimo, a.pond, a.fracci, COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio, a.standard, a.dolar,
					IF(a.preciod1<=0,ROUND(a.precio1/(SELECT cambio FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1),2),a.preciod1) AS preciodolar, a.id
					FROM sinv AS a
					LEFT JOIN barraspos AS b ON a.codigo=b.codigo
					${mjoin}
					LEFT JOIN lotesinv AS f ON a.codigo=f.codigo AND f.existen > 0 AND f.alma = ${dbalma}
					WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR b.suplemen=${qba} OR a.alterno LIKE ${qba})
						${activo} ${warti} ${wvnega}
					ORDER BY a.descrip LIMIT ".$this->autolimit;
			}

			$cana=1;

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']   = '('.$this->en_utf8($row['codigo']).') '.$this->en_utf8($row['descrip']).' '.$row['precio1'].' Bs. - '.round($row['existen'],2);
					$retArray['value']   = $this->en_utf8($row['codigo']);
					$retArray['codigo']  = $this->en_utf8($row['codigo']);
					$retArray['alterno'] = $this->en_utf8($row['alterno']);
					$retArray['cana']    = $cana;
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = floatval($row['peso']);
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['existen'] = (empty($row['existen']))? 0 : round($row['existen'],2);
					$retArray['base1']   = round($row['precio1']*100/(100+$row['iva']),2);
					$retArray['base2']   = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']   = round($row['precio3']*100/(100+$row['iva']),2);
					$retArray['base4']   = round($row['precio4']*100/(100+$row['iva']),2);
					$retArray['fracci']  = floatval($row['fracci']);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['iva']     = $row['iva'];
					$retArray['lote']    = $row['lote'];
					$retArray['flote']   = $row['vence'];
					$retArray['precio1'] = round($row['precio'],2);

					$retArray['standard']  = $row['standard'];
					$retArray['dolar']     = $row['dolar'];
					$retArray['id']      = $row['id'];

					if($sntepreciodolar=='S'){
						$retArray['preciodolar']     = $row['preciodolar'];
					}

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	// Busca sinv solo articulos
	function buscasinvart($activo='S',$chneg='S'){
		$alma   = $this->input->post('alma');
		$dbalma = $this->db->escape($alma);

		$gasto  = $this->datasis->dameval("SELECT gasto FROM caub WHERE ubica=${dbalma}");

		if($activo=='S'){
			$activo=' AND a.activo=\'S\'';
		}else{
			$activo='';
		}

		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}

		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();

			if(empty($alma)){
				$mcana='a.existen';
				$mjoin='';
			}else{
				if($gasto<>'S'){
					$mcana='c.existen';
					$mjoin='LEFT JOIN itsinv AS c ON a.codigo=c.codigo AND c.alma='.$dbalma;
				}else{
					$mcana='a.existen';
					$mjoin='';
				}
			}

			if($chneg!='S'){
				$vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
				if($vnega=='N'){
					if($gasto<>'S'){
						$wvnega=" AND ${mcana}>0 ";
					}else{
						$wvnega='';
					}
				}else{
					//$wvnega='';
					$wvnega=" AND ${mcana}>0 ";
				}
			}else{
				$wvnega='';
			}

			$warti = " AND MID(a.tipo,1,1) IN ('A','F') ";
			if(trim(strtoupper($this->datasis->traevalor('SNTESERVICIOS','Entregar Servicios'))) == 'S' )
				$warti = "";

			$mSQL="SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, TRIM(a.alterno) AS alterno, a.precio1,precio2,precio3,precio4, a.iva,${mcana},a.tipo,
				a.peso, if(a.formcal='S',a.standard,a.ultimo) ultimo, a.pond, a.fracci, COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio, a.standard, a.dolar, a.id
				FROM sinv AS a
				LEFT JOIN barraspos AS b ON a.codigo=b.codigo
				${mjoin}
				LEFT JOIN lotesinv AS f ON a.codigo=f.codigo AND f.existen > 0 AND f.alma = ${dbalma}
				WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR b.suplemen=${qba} OR a.alterno LIKE ${qba})
					${activo} ${warti} ${wvnega}
				ORDER BY a.descrip LIMIT ".$this->autolimit;

			$cana=1;

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']   = '('.$this->en_utf8($row['codigo']).') '.$this->en_utf8($row['descrip']).' '.$row['precio1'].' Bs. - '.round($row['existen'],2);
					$retArray['value']   = $this->en_utf8($row['codigo']);
					$retArray['codigo']  = $this->en_utf8($row['codigo']);
					$retArray['alterno'] = $this->en_utf8($row['alterno']);
					$retArray['cana']    = $cana;
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = floatval($row['peso']);
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['existen'] = (empty($row['existen']))? 0 : round($row['existen'],2);
					$retArray['base1']   = round($row['precio1']*100/(100+$row['iva']),2);
					$retArray['base2']   = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']   = round($row['precio3']*100/(100+$row['iva']),2);
					$retArray['base4']   = round($row['precio4']*100/(100+$row['iva']),2);
					$retArray['fracci']  = floatval($row['fracci']);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['iva']     = $row['iva'];
					$retArray['lote']    = $row['lote'];
					$retArray['flote']   = $row['vence'];
					$retArray['precio1'] = round($row['precio1'],2);

					$retArray['standard']  = $row['standard'];
					$retArray['dolar']     = $row['dolar'];
					$retArray['id']        = $row['id'];


					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	function ordpart(){
		$ordp  = $this->input->post('ordp');
		$esta  = $this->input->post('esta');
		$tipo  = $this->input->post('tipo');

		$data = '[]';
		if($ordp !== false &&  $esta !== false &&  $tipo!== false){
			$dbnumero=$this->db->escape($ordp);
			if($tipo=='E'){
				$mSQL="SELECT c.codigo,COALESCE(b.descrip,c.descrip) AS descrip
				,SUM(COALESCE(b.cantidad*IF(tipoordp='E',-1,1),0)) AS tracana
				,c.cantidad
				FROM stra AS a
				JOIN itstra AS b ON a.numero=b.numero
				RIGHT JOIN ordpitem AS c ON a.ordp=c.numero AND b.codigo=c.codigo
				WHERE c.numero=${dbnumero}
				GROUP BY c.codigo";

				$retArray=$retorno=array();
				$query = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$cana=$row['cantidad']+$row['tracana'];
						if($cana>0){
							$retArray['codigo']   = trim($row['codigo']);
							$retArray['cantidad'] = $cana;
							$retArray['descrip']  = $this->en_utf8(trim($row['descrip']));

							array_push($retorno, $retArray);
						}
					}
					$data = json_encode($retorno);
				}
			}else{
				$dbesta=$this->db->escape($esta);
				$mSQL="SELECT b.codigo, b.descrip
				SUM(b.cantidad*IF(a.tipoordp='E',1,-1)) AS cantidad
				FROM stra AS a
				JOIN itstra AS b ON a.numero=b.numero
				WHERE a.ordp=${dbnumero} AND a.esta=${dbesta}
				GROUP BY b.codigo";

				$retArray=$retorno=array();
				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$cana=$row['cantidad'];
						if($cana>0){
							$retArray['codigo']   = trim($row['codigo']);
							$retArray['cantidad'] = $cana;
							$retArray['descrip']  = $this->en_utf8(trim($row['descrip']));

							array_push($retorno, $retArray);
						}
					}
					$data = json_encode($retorno);
				}
			}
			echo $data;
		}

	}

	//******************************************************************
	// Chequea que el gasto no este duplicado
	//
	function gserdupli(){
		$proveed = $this->input->post('proveed');
		$tipo_doc= $this->input->post('tipo_doc');
		$numero  = $this->input->post('numero');
		//$rt=array('status'=>'B','control'=>'','fecha'=>'','serie'=>'','monto'=>0,'nfiscal'=>'','tipo_doc'=>'');
		$rt=array('status'=>'B');

		if($proveed!==false && $numero !== false && $tipo_doc!== false){
			$dbproveed = $this->db->escape(trim($proveed));
			$dbnumero  = $this->db->escape(trim($numero ));
			$dbtipo_doc= $this->db->escape(trim($tipo_doc));
			$row = $this->datasis->damerow("SELECT totbruto AS monto,tipo_doc,fecha,serie,nfiscal FROM gser WHERE tipo_doc<>'XX' AND tipo_doc=${dbtipo_doc} AND proveed=${dbproveed} AND (numero=${dbnumero}  OR serie=${dbnumero})");
			if(!empty($row)){
				$rt['status']   = 'A';
				$rt['control']  = $row['nfiscal'];
				$rt['fecha']    = $this->_datehuman($row['fecha']);
				$rt['serie']    = $row['serie'];
				$rt['monto']    = $row['monto'];
				$rt['nfiscal']  = $row['nfiscal'];
				//$rt['tipo_doc'] = $row['tipo_doc'];
			}
		}
		echo json_encode($rt);
	}

	//******************************************************************
	// Chequea que el gasto no este duplicado
	//
	function scstdupli(){
		$proveed = $this->input->post('proveed');
		$tipo_doc= $this->input->post('tipo_doc');
		$numero  = $this->input->post('numero');
		$rt=array('status'=>'B');

		if($proveed!==false && $numero !== false && $tipo_doc!== false){
			$dbproveed = $this->db->escape(trim($proveed));
			$dbnumero  = $this->db->escape(trim($numero ));
			$dbtipo_doc= $this->db->escape(trim($tipo_doc));
			$row = $this->datasis->damerow("SELECT montonet AS monto,tipo_doc,fecha,serie,nfiscal FROM scst WHERE tipo_doc<>'XX' AND tipo_doc=${dbtipo_doc} AND proveed=${dbproveed} AND (numero=${dbnumero}  OR serie=${dbnumero})");
			if(!empty($row)){
				$rt['status']   = 'A';
				$rt['control']  = $row['nfiscal'];
				$rt['fecha']    = $this->_datehuman($row['fecha']);
				$rt['serie']    = $row['serie'];
				$rt['monto']    = $row['monto'];
				$rt['nfiscal']  = $row['nfiscal'];
				//$rt['tipo_doc'] = $row['tipo_doc'];
			}
		}
		echo json_encode($rt);
	}
	//******************************************************************
	//Enlista las facturas pendientes del mismo dia
	//
	function facturapend(){
		$retorno = array();
		$mSQL="SELECT a.id,a.numero, a.totalg, a.cod_cli, TRIM(LOWER(b.nombre)) AS nombre, b.rifci, a.usuario, a.tipo_doc
				FROM  sfac AS a
				JOIN  scli AS b ON a.cod_cli=b.cliente
				WHERE a.referen='P' AND fecha=CURDATE()
				ORDER BY numero DESC LIMIT ".$this->autolimit;
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$retArray = array();
			foreach( $query->result_array() as  $row ) {
				$retArray['id']      = intval($row['id']);
				$retArray['cod_cli'] = $row['cod_cli'];
				$retArray['rifci']   = $row['rifci'];
				$retArray['nombre']  = $this->en_utf8(ucwords($row['nombre']));
				$retArray['totalg']  = $row['totalg'];
				$retArray['usuario'] = trim($row['usuario']);
				$retArray['tipo']    = ($row['tipo_doc']=='F')? 'Fac':'Dev';
				array_push($retorno, $retArray);
			}
		}
		echo json_encode($retorno);
	}

	//******************************************************************
	//Busca facturas para aplicarles devolucion o nota de despacho
	//
	function buscasfacdev(){
		$mid   = $this->input->post('q');
		$data = '[{ }]';
		if($mid !== false){
			$wwad = '';
			$scli = $this->input->post('scli');
			if($scli !== false && !empty($scli)){
				$sclidb= $this->db->escape($scli);
				$wwad = ' AND a.cod_cli='.$sclidb;
			}

			if($mid[0]!='0'){
				$mid=str_pad($mid, 8, '0', STR_PAD_LEFT);
			}

			if(strlen($mid)<8){
				$mid=$mid.'%';
			}
			$qdb   = $this->db->escape($mid);

			$vreduiva = $this->datasis->traevalor('REDUIVA');
			$retArray = $retorno = array();

			$mSQL="SELECT a.numero, a.totalg, a.totals, a.cod_cli, TRIM(b.nombre) AS nombre, TRIM(b.rifci) AS rifci, b.tipo, b.dire11 AS direc,a.fecha,vd,a.almacen, b.tiva, a.reduiva
				FROM  sfac AS a
				JOIN  scli AS b ON a.cod_cli=b.cliente
				WHERE a.numero LIKE ${qdb} AND a.tipo_doc='F' AND MID(a.numero,1,1)<>'_' ${wwad}
				ORDER BY numero DESC LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']   = $this->en_utf8($row['numero'].'-'.$row['nombre'].' '.$this->_datehuman($row['fecha']).' '.$row['totalg'].' Bs.');
					$retArray['value']   = $row['numero'];
					$retArray['cod_cli'] = $row['cod_cli'];
					$retArray['rifci']   = $row['rifci'];
					$retArray['fecha']   = $this->_datehuman($row['fecha']);
					$retArray['tipo']    = $row['tipo'];
					$retArray['direc']   = $this->en_utf8(trim($row['direc']));
					$retArray['nombre']  = $this->en_utf8(trim($row['nombre']));
					$retArray['totalg']  = $row['totalg'];
					$retArray['vd']      = $row['vd'];
					$retArray['almacen'] = $row['almacen'];
					$retArray['tiva']    = $row['tiva'];
					$retArray['totals']  = $row['totals'];
					if($vreduiva=='S'){
						$retArray['reduiva'] = $row['reduiva'];
					}else{
						$retArray['reduiva'] = 0;
					}
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}else{
				$retArray[0]['label']   = 'No se consiguieron facturas para aplicar';
				$retArray[0]['value']   = '';
				$retArray[0]['cod_cli'] = '';
				$retArray[0]['rifci']   = '';
				$retArray[0]['fecha']   = '';
				$retArray[0]['tipo']    = '';
				$retArray[0]['nombre']  = '';
				$retArray[0]['direc']   = '';
				$retArray[0]['vd']      = '';
				$retArray[0]['almacen'] = '';
				$retArray[0]['tiva']    = '';
				$retArray[0]['totals']  = '';
				$data = json_encode($retArray);
			}
		}
		echo $data;
	}
	//******************************************************************
	//Buscar factura de compra para devolver
	//
	function buscascstdev(){
		$mid   = $this->input->post('q');
		$sprv  = $this->input->post('sprv');
		$data = '[ ]';
		if($mid !== false && !empty($sprv)){

			$dbsprv= $this->db->escape($sprv);
			$qdb   = $this->db->escape('%'.$mid.'%');

			$retArray = $retorno = array();

			$mSQL="SELECT a.numero, a.montonet AS totalg,a.nombre, TRIM(b.nombre) AS nombre, TRIM(b.rif) AS rif,
				a.fecha,control,b.reteiva, a.recep, a.reduiva
				FROM scst AS a
				JOIN sprv AS b ON a.proveed=b.proveed
				WHERE a.actuali>=a.fecha AND a.serie LIKE ${qdb} AND a.tipo_doc='FC' AND a.proveed=${dbsprv}
				ORDER BY numero DESC LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				if(date('d')<=15){
					$pdia  ='01';
					$dia   ='15';
				}else{
					$pdia  ='16';
					$dia   =date('d', mktime(0, 0, 0, date('n'), 0));
				}
				$rivafechai =date('Ym'.$pdia);
				$rivafechac =date('Ym'.$dia );
				$mki = strtotime('last Monday');
				$mkc = strtotime('next Monday -1 day');

				/*
				$mki = strtotime('last Monday');
				$mkc = strtotime('next Monday -1 day');
				$rivafechai = date('Ymd',$mki);
				$rivafechac = date('Ymd',$mkc);*/

				$vreduiva = $this->datasis->traevalor('REDUIVA');

				foreach( $query->result_array() as  $row ) {
					$fecha  = str_replace('-','',$row['recep']);
					$aplrete= $fecha>=$rivafechai && $fecha<=$rivafechac;

					$retArray['label']   = $this->en_utf8($row['numero'].'-'.$row['nombre'].' '.$this->_datehuman($row['fecha']).' '.$row['totalg'].' Bs.');
					$retArray['value']   = $row['numero'];
					$retArray['control'] = $row['control'];
					$retArray['rif']     = $row['rif'];
					$retArray['reteiva'] = ($aplrete)? floatval($row['reteiva']) : 0;
					$retArray['fecha']   = $this->_datehuman($row['fecha']);
					$retArray['msj']     = null;
					$retArray['aplrete'] = intval($aplrete);
					if($vreduiva=='S'){
						$retArray['reduiva'] = floatval($row['reduiva']);
					}else{
						$retArray['reduiva'] = 0;
					}

					$contribu= $this->datasis->traevalor('CONTRIBUYENTE');
					$rif     = $this->datasis->traevalor('RIF');
					if($contribu=='ESPECIAL' && strtoupper($rif[0])!='V'){
						$retArray['msj'] = ($aplrete)? null :'No se realizara la retención de impuesto por estar fuera de período '.date('d/m/Y',$mki).' - '.date('d//m/Y',$mkc);
					}

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}else{
				$retArray[0]['label']   = 'No se consiguieron facturas';
				$retArray[0]['value']   = '';
				$retArray[0]['control'] = '';
				$retArray[0]['rif']     = '';
				$retArray[0]['fecha']   = '';
				$retArray[0]['msj']     = null;
				$retArray[0]['aplrete'] = 1;
				$retArray[0]['reduiva'] = 0;
				$data = json_encode($retArray);
			}
		}else{
			$retArray[0]['label']   = 'Por favor seleccione un proveedor primero';
			$retArray[0]['value']   = '';
			$retArray[0]['control'] = '';
			$retArray[0]['rif']     = '';
			$retArray[0]['fecha']   = '';
			$retArray[0]['msj']     = null;
			$retArray[0]['aplrete'] = 1;
			$retArray[0]['reduiva'] = 0;
			$data = json_encode($retArray);
		}
		echo $data;
	}

	//******************************************************************
	//Busca las formas de pago de una factura para devolverlos
	//
	function buscasfpadev(){
		$mid = $this->input->post('q');

		$data = '[{ }]';
		if($mid !== false){
			$dbfactura = $this->db->escape($mid);
			$referen   = $this->datasis->dameval('SELECT referen FROM sfac WHERE tipo_doc=\'F\' AND numero='.$dbfactura);
			$retArray = $retorno = array();
			$mSQL="SELECT SUM(ROUND((bb.cana-bb.dev)*preca*(1+bb.iva/100),2)) AS monto FROM (
				SELECT aa.cana,SUM(COALESCE(d.cana,0)) AS dev,aa.codigo,aa.iva,aa.preca
				FROM (SELECT SUM(b.cana) AS cana,TRIM(a.codigo) AS codigo,a.iva,b.preca,b.numa
				FROM sinv AS a
				JOIN sitems AS b ON a.codigo=b.codigoa
				WHERE b.numa=${dbfactura} AND b.tipoa='F'
				GROUP BY b.codigoa,b.preca) AS aa
				LEFT JOIN sfac   AS c  ON aa.numa=c.factura AND c.tipo_doc='D'
				LEFT JOIN sitems AS d ON c.numero=d.numa AND c.tipo_doc=d.tipoa AND aa.codigo=d.codigoa AND aa.preca=d.preca
				GROUP BY aa.codigo,aa.preca
				) AS bb";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$devsfpa = $this->datasis->traevalor('SFACDEVSFPA');
				foreach( $query->result_array() as $id=>$row){
					$retArray['monto']   = round($row['monto'],2);
					if($devsfpa=='E'){
						$sql = "SELECT tipo,num_ref,banco FROM sfpa WHERE tipo_doc='F${referen}' AND numero=${dbfactura} ORDER BY monto DESC";
						$qq  = $this->db->query($sql);
						if($qq->num_rows() == 1 && $referen=='E'){
							$rr = $qq->row();
							if($rr->tipo=='EF'){
								$retArray['tipo']    = 'EF';
								$retArray['num_ref'] = '';
								$retArray['banco']   = '';
							}else{
								$retArray['tipo']    = '';
								$retArray['num_ref'] = '';
								$retArray['banco']   = '';
							}
						}

					}elseif($devsfpa!='S' || $referen=='C'){
						$retArray['tipo']    = ($referen=='C')? '' : 'EF';
						$retArray['num_ref'] = '';
						$retArray['banco']   = '';
					}else{
						$rowval = $this->datasis->damerow("SELECT tipo,num_ref,banco FROM sfpa WHERE tipo_doc='F${referen}' AND numero=${dbfactura} ORDER BY monto DESC LIMIT 1");
						if(!empty($rowval)){
							if($rowval['tipo']=='FD'){
								$maestra   = $this->datasis->dameval("SELECT maestra FROM sfac WHERE numero=${dbfactura} AND tipo_doc='F'");
								$dbmaestra = $this->db->escape($maestra);
								$rowval2 = $this->datasis->damerow("SELECT tipo,num_ref,banco FROM sfpa WHERE tipo_doc='F${referen}' AND numero=${dbmaestra} ORDER BY monto DESC LIMIT 1");
								if(!empty($rowval2)){
									$rowval = $rowval2;
								}
							}
							$retArray['tipo']    = trim($rowval['tipo']);
							$retArray['num_ref'] = trim($rowval['num_ref']);
							$retArray['banco']   = trim($rowval['banco']);
						}else{
							$retArray['tipo']    = ($referen=='C')? '' : 'EF';
							$retArray['num_ref'] = $retArray['banco'] = '';
						}
					}
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	//Busca los articulos de una factura para devolverlos
	//
	function buscasinvdev(){
		$mid = $this->input->post('q');

		$data = '[ ]';
		if($mid !== false){
			$dbfactura = $this->db->escape($mid);
			$retArray = $retorno = array();
			$mSQL="
			SELECT
				aa.descrip,aa.cana,SUM(COALESCE(d.cana,0)) AS dev,aa.codigo, aa.precio1,aa.precio2,aa.precio3,aa.precio4,
				aa.iva, aa.ivafac, aa.existen, aa.tipo,aa.peso, aa.ultimo, aa.pond,aa.preca,aa.detalle,aa.modides,aa.clave, aa.lote, aa.flote,aa.talicuota
				FROM (SELECT TRIM(a.descrip) AS descrip,SUM(b.cana) AS cana,TRIM(a.codigo) AS codigo, a.precio1,a.precio2,a.precio3,a.precio4,
				a.iva,b.iva AS ivafac,a.existen,a.tipo,a.peso, a.ultimo, a.pond,b.preca,b.numa,b.detalle,a.modides,a.clave, b.lote, b.flote,a.talicuota
				FROM sinv AS a
				JOIN sitems AS b ON a.codigo=b.codigoa
				WHERE b.numa=${dbfactura} AND b.tipoa='F'
				GROUP BY b.codigoa,b.preca) AS aa
				LEFT JOIN sfac   AS c  ON aa.numa=c.factura AND c.tipo_doc='D'
				LEFT JOIN sitems AS d ON c.numero=d.numa AND c.tipo_doc=d.tipoa AND aa.codigo=d.codigoa AND aa.preca=d.preca
				GROUP BY aa.codigo,aa.preca
				ORDER BY aa.descrip
			";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $id=>$row ) {
					if(empty($row['cana'])) $row['cana']=0;
					if(empty($row['dev']))  $row['dev'] =0;
					$saldo = $row['cana']-$row['dev'];
					if($saldo<=0) continue;

					$retArray['codigo']  = $this->en_utf8($row['codigo']);
					$retArray['detalle'] = $this->en_utf8(trim($row['detalle']));
					$retArray['cana']    = $saldo;
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = $row['peso'];
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['preca']   = round($row['preca'],2);
					$retArray['base1']   = round($row['precio1']*100/(100+$row['iva']),2);
					$retArray['base2']   = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']   = round($row['precio3']*100/(100+$row['iva']),2);
					$retArray['base4']   = round($row['precio4']*100/(100+$row['iva']),2);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['iva']     = $row['ivafac'];
					$retArray['modides'] = strtoupper($row['modides']);
					$retArray['clave']   = trim($row['clave']);
					$retArray['lote']    = $row['lote'];
					$retArray['flote']   = $row['flote'];
					$retArray['talicuota']= trim($row['talicuota']);

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}


	//******************************************************************
	//Busca los articulos de un combo
	//
	function buscasinvcombo(){
		$mid = $this->input->post('q');

		$data = '[ ]';
		if($mid !== false){
			$dbcombo = $this->db->escape($mid);
			$retArray = $retorno = array();
			$mSQL="SELECT a.codigo,a.descrip,b.tipo,b.ultimo,b.pond,
			a.precio,b.peso,b.precio1,b.iva,a.cantidad,b.clave,b.talicuota
			FROM sinvcombo AS a
			JOIN sinv AS b ON a.codigo=b.codigo
			WHERE a.combo=${dbcombo}";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as $id=>$row ){

					if($row['precio']>0){
						$precio=round($row['precio'],2);
					}else{
						$precio=round($row['precio1']*100/(100+$row['iva']),2);
					}

					$retArray['codigo']  = $this->en_utf8($row['codigo']);
					$retArray['cana']    = $row['cantidad'];
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = $row['peso'];
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['preca']   = $precio;
					$retArray['base1']   = $precio;
					$retArray['base2']   = $precio;
					$retArray['base3']   = $precio;
					$retArray['base4']   = $precio;
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['iva']     = $row['iva'];
					$retArray['combo']   = $mid;
					$retArray['clave']   = trim($row['clave']);
					$retArray['talicuota']=trim($row['talicuota']);
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	//Buscar los articulos para devolver compras
	//
	function buscaitscstdev(){
		$mid = $this->input->post('q');

		$data = '[ ]';
		if($mid !== false){
			$dbcontrol= $this->db->escape($mid);
			$retArray = $retorno = array();

			$mSQL="SELECT a.codigo,b.descrip,a.iva,b.peso,if(b.pond<>a.costo,a.costo,b.pond) AS pond,b.precio1,a.cantidad, b.tipo,a.marcado
				FROM itscst AS a
				JOIN sinv AS b ON a.codigo=b.codigo
				WHERE a.control=${dbcontrol}";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result_array() as  $id=>$row){
					$retArray['codigo']  = $this->en_utf8(trim($row['codigo']));
					$retArray['descrip'] = $this->en_utf8(trim($row['descrip']));
					$retArray['iva']     = $row['iva'];
					$retArray['peso']    = $row['peso'];
					$retArray['pond']    = $row['pond'];
					$retArray['cana']    = $row['cantidad'];
					$retArray['marcado'] = round(floatval($row['marcado']),2);
					$retArray['precio1'] = round($row['precio1'],2);
					$retArray['tipo']    = trim($row['tipo']);
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	//Busca los articulos de una factura para despacharlos
	//
	function buscasinvsnot(){
		$mid  = $this->input->post('q');
		$tipo = $this->input->post('tipo');

		$data = '[]';
		if($mid !== false){
			$dbfactura = $this->db->escape($mid);
			$retArray = $retorno = $arr_devolu = array();
			if($tipo!='D'){
				$mSQL="SELECT TRIM(c.codigo) AS codigoa, TRIM(c.descrip) AS desca, a.cana,SUM(IF(d.tipo='D',-1,1)*e.entrega) AS entregado
				FROM (
					SELECT  aa.codigoa, aa.desca,aa.numa, SUM(aa.cana) AS cana
					FROM sitems AS aa
					WHERE aa.numa=${dbfactura} AND aa.tipoa='F' AND aa.despacha<>'S'
					GROUP BY aa.codigoa
				) AS a
				JOIN sinv   AS c ON a.codigoa=c.codigo AND MID(c.tipo,1,1)<>'S'
				LEFT JOIN itsnot AS e ON a.numa=e.factura AND e.codigo=a.codigoa
				LEFT JOIN snot   AS d ON  d.numero=e.numero
				GROUP BY c.codigo
				ORDER BY c.descrip";

				//Restas las devoluciones
				$mSQL_2="SELECT  TRIM(aa.codigoa) AS codigoa, SUM(aa.cana) AS cana
					FROM sitems AS aa
					JOIN sfac   AS bb ON bb.tipo_doc=aa.tipoa AND aa.numa=bb.numero
					WHERE bb.factura=${dbfactura} AND bb.tipo_doc='D'
					GROUP BY aa.codigoa";
				$query = $this->db->query($mSQL_2);
				if($query->num_rows() > 0){
					foreach( $query->result() as $row ) {
						$arr_devolu[$row->codigoa]=$row->cana;
					}
				}
			}else{
				$mSQL = "SELECT  TRIM(c.codigo) AS codigoa, TRIM(c.descrip) AS desca, SUM(IF(b.tipo='D',-1,1)*a.entrega) AS cana, 0 AS entregado
				FROM itsnot AS a
				JOIN snot AS b ON a.numero=b.numero
				JOIN sinv AS c ON a.codigo=c.codigo AND MID(c.tipo,1,1)<>'S'
				WHERE b.factura=${dbfactura}
				GROUP BY a.codigo";
			}

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result_array() as $id=>$row){
					$codigo = $row['codigoa'];
					if(empty($row['entregado'])) $row['entregado']=0;
					if(isset($arr_devolu[$codigo])) $row['entregado'] += $arr_devolu[$codigo];
					if(empty($row['cana']))      $row['cana'] =0;
					$saldo = $row['cana']-$row['entregado'];
					if($saldo <=0) continue;

					$retArray['codigo']  = $this->en_utf8(trim($row['codigoa']));
					$retArray['descrip'] = $this->en_utf8(trim($row['desca']));
					$retArray['saldo']   = $saldo;
					$retArray['cant']    = $row['cana'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}


	//******************************************************************
	//Busca los articulos que esten por rma
	//
	function buscastrarma(){
		$sprv = $this->input->post('sprv');
		$alma = $this->input->post('alma');

		$data = '[ ]';
		if($sprv !== false && $alma !== false){
			$dbsprv = $this->db->escape($sprv);
			$dbalma = $this->db->escape($alma);
			$retArray = $retorno = array();
			$mSQL="SELECT a.codigo, SUM(IF(b.envia=$dbalma,-1,1)*a.cantidad) AS cantidad, a.descrip
				FROM itstra AS a
				JOIN stra AS b ON a.numero=b.numero
				WHERE b.proveed=$dbsprv AND (b.envia=$dbalma OR b.recibe=$dbalma)
				GROUP BY a.codigo
				HAVING cantidad>0";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $id=>$row ) {
					$retArray['codigo']  = $this->en_utf8($row['codigo']);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['cantidad']= $row['cantidad'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	//  Busca los efectos que se deben para los cruces
	//
	function buscasprm(){
		$mid = $this->input->post('sprv');

		$data = '[ ]';
		if($mid !== false){
			$dbsprv   = $this->db->escape($mid);
			$retArray = $retorno = array();
			$mSQL="SELECT id, fecha,monto, numero, tipo_doc, monto-abonos AS saldo, numche
			FROM sprm
			WHERE tipo_doc IN ('FC','ND','GI') AND abonos<monto AND cod_prv=${dbsprv} ";

			$fdesde = $this->input->post('desde');
			$fdesde = $this->_humandate($fdesde);
			if($fdesde !== false){
				$dbfdesde = $this->db->escape($fdesde);
				$mSQL .= " AND fecha>=${dbfdesde}";
			}

			$fhasta = $this->input->post('hasta');
			$fhasta = $this->_humandate($fhasta);
			if($fhasta !== false){
				$dbfhasta = $this->db->escape($fhasta);
				$mSQL .= " AND fecha<=${dbfhasta}";
			}

			$mSQL .= ' ORDER BY fecha';

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $id=>$row ) {
					$retArray['numero']  = trim($row['numero']);
					$retArray['tipo_doc']= trim($row['tipo_doc']);
					$retArray['fecha']   = $row['fecha'];
					$retArray['monto']   = $row['monto'];
					$retArray['saldo']   = $row['saldo'];
					$retArray['numche']  = trim($row['numche']);
					$retArray['id']      = $row['id'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}


	//******************************************************************
	//Busca los efectos que pueden aplicarse
	//
	function buscasmovapan($tipo=null){
		$mid = $this->input->post('scli');

		if($tipo=='annc'){
			$ww = 'tipo_doc IN (\'AN\',\'NC\')';
		}else{
			$ww = 'tipo_doc IN (\'FC\',\'ND\',\'GI\')';
		}

		$data = '[ ]';
		if($mid !== false){
			$dbscli   = $this->db->escape($mid);
			$retArray = $retorno = array();
			$mSQL="SELECT id, fecha,monto, numero, tipo_doc, monto-abonos AS saldo
			FROM smov
			WHERE ${ww} AND abonos<monto AND cod_cli=${dbscli}
			ORDER BY fecha ASC";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $id=>$row ) {
					$retArray['numero']   = trim($row['numero']);
					$retArray['tipo_doc'] = trim($row['tipo_doc']);
					$retArray['fecha']    = $row['fecha'];
					$retArray['monto']    = $row['monto'];
					$retArray['saldo']    = $row['saldo'];
					$retArray['id']       = $row['id'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	// Busca los efectos que pueden aplicarse a proveedor
	//
	function buscasprmapan($tipo=null){
		$mid = $this->input->post('sprv');

		if($tipo=='annc'){
			$ww = 'tipo_doc IN (\'AN\',\'NC\')';
		}else{
			$ww = 'tipo_doc IN (\'FC\',\'ND\',\'GI\')';
		}

		$data = '[ ]';
		if($mid !== false){
			$dbsprv   = $this->db->escape($mid);
			$retArray = $retorno = array();
			$mSQL="SELECT id, fecha,monto, numero, tipo_doc, monto-abonos AS saldo
			FROM sprm
			WHERE ${ww} AND abonos<monto AND cod_prv=${dbsprv}
			ORDER BY fecha DESC ";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $id=>$row ) {
					$retArray['numero']  = trim($row['numero']);
					$retArray['tipo_doc']= trim($row['tipo_doc']);
					$retArray['fecha']   = $row['fecha'];
					$retArray['monto']   = $row['monto'];
					$retArray['saldo']   = $row['saldo'];
					$retArray['id']      = $row['id'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	//Busca los efectos que se deben para los cruces
	//
	function buscasmov(){
		$mid = $this->input->post('scli');

		$data = '[ ]';
		if($mid !== false){
			$dbscli   = $this->db->escape($mid);
			$retArray = $retorno = array();
			$mSQL="SELECT id, fecha,monto, numero, tipo_doc, monto-abonos AS saldo
			FROM smov
			WHERE tipo_doc IN ('FC','ND','GI') AND abonos<monto AND cod_cli=${dbscli} ";

			$fdesde = $this->input->post('desde');
			$fdesde = $this->_humandate($fdesde);
			if($fdesde !== false){
				$dbfdesde = $this->db->escape($fdesde);
				$mSQL .= " AND fecha>=${dbfdesde}";
			}

			$fhasta = $this->input->post('hasta');
			$fhasta = $this->_humandate($fhasta);
			if($fhasta !== false){
				$dbfhasta = $this->db->escape($fhasta);
				$mSQL .= " AND fecha<=${dbfhasta}";
			}

			$mSQL.=' ORDER BY fecha';

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $id=>$row ) {
					$retArray['numero']  = trim($row['numero']);
					$retArray['tipo_doc']= trim($row['tipo_doc']);
					$retArray['fecha']   = $row['fecha'];
					$retArray['monto']   = $row['monto'];
					$retArray['saldo']   = $row['saldo'];
					$retArray['id']      = $row['id'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}


	//******************************************************************
	//Busca los efectos para las relaciones de cobro
	//
	function buscasmovrc(){
		$mid = $this->input->post('q');

		$data = '[ ]';
		if($mid !== false){
			$dbnumero = $this->db->escape('%'.$mid.'%');

			$retArray = $retorno = array();
			$mSQL="SELECT a.id, a.fecha, a.vence, a.monto, a.numero, a.tipo_doc, a.monto-a.abonos AS saldo, b.nombre, a.cod_cli, COALESCE(a.rcobro,0) AS rcobro
			FROM smov a JOIN scli b ON a.cod_cli=b.cliente
			WHERE a.tipo_doc IN ('FC','ND','GI') AND a.monto>a.abonos AND a.numero LIKE ${dbnumero}
			ORDER BY fecha DESC
			LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $id=>$row ) {
					$retArray['label']   = $row['tipo_doc'].$row['numero'].' '.$this->_datehuman($row['fecha']).' '.$row['saldo'].' '.$this->en_utf8($row['nombre']);
					$retArray['value']   = $row['numero'];
					$retArray['tipo_doc']= trim($row['tipo_doc']);
					$retArray['fecha']   = $this->_datehuman($row['fecha']);
					$retArray['vence']   = $this->_datehuman($row['vence']);
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['monto']   = $row['monto'];
					$retArray['saldo']   = $row['saldo'];
					$retArray['rcobro']  = $row['rcobro'];
					$retArray['id']      = $row['id'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}


	//******************************************************************
	//Busca la factura afectada para otin
	//
	function buscaafecta(){
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		$cliente= $this->input->post('cliente');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape('%'.$mid.'%');

		$data = '[{ }]';
		if($mid !== false){
			$retArray = $retorno = array();
			$cliente  = trim($cliente);
			if(empty($cliente)){
				$ww = '';
			}else{
				$ww = ' AND cod_cli='.$this->db->escape($cliente);
			}

			$mSQL="SELECT
				a.numero,a.fecha,a.totalg,a.nfiscal,a.cod_cli,a.nombre,a.rifci,direc,dire1,a.reduiva,a.rebamonto,a.iva
			FROM sfac AS a
			WHERE tipo_doc='F' AND a.referen<>'P' AND numero LIKE ${qdb} ${ww}
			ORDER BY fecha DESC
			LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result_array() as  $row){
					$retArray['label']   = '('.$row['numero'].') '.$row['totalg'];
					$retArray['value']   = trim($row['numero']);
					$retArray['fecha']   = $this->_datehuman($row['fecha']);
					$retArray['nfiscal'] = trim($row['nfiscal']);
					$retArray['rifci']   = trim($row['rifci']);
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['cod_cli'] = $this->en_utf8(trim($row['cod_cli']));
					$retArray['direc']   = $this->en_utf8(trim($row['direc']).trim($row['dire1']));
					$retArray['totalg']  = floatval($row['totalg']);
					$retArray['reduiva'] = floatval($row['reduiva']);
					$retArray['rebamonto']= floatval($row['rebamonto']);
					$retArray['iva']= floatval($row['iva']);
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}



	function buscadev($sactivo='S'){

		$cliente= $this->input->post('cliente');


		$data = array();
		if($cliente !== false){
			$retArray = $retorno = array();

			$cliente  = trim($cliente);
			if(empty($cliente)){
				$ww = '';
			}else{
				$ww = 'f.cod_cli='.$this->db->escape($cliente);
			}


			$sel ='f.numero, f.cod_cli,f.tipo_doc,f.nombre,f.id,f.totalg,f.transac';
			$mSQL="
			SELECT ${sel}
			FROM
			sfac f
			LEFT JOIN smov AS c ON f.transac = c.transac
			AND f.numero = c.numero
			WHERE ${ww}

				AND c.tipo_ref='DV'
				AND f.factura IS NOT NULL
					AND f.factura != ''
				AND c.abonos=0 AND f.fecha>=20260101

			";
			// DEBE SER ACTIVO
			$query = $this->db->query($mSQL);
			if ($query->num_rows() == 1){
				$row = $query->row_array();
				$retArray['value']   = $row['numero'];
				$retArray['label']   = $row['totalg'].' '.$this->en_utf8(trim($row['nombre'])).' Edo.'.$this->en_utf8($row['cod_cli']);
				$retArray['numero']    = $row['numero'];
				//$retArray['rifci']   = $row['rifci'];
				$retArray['nombre']  = $this->en_utf8($row['nombre']);
				$retArray['cod_cli'] = $row['cod_cli'];
				$retArray['tipo_doc']    = $row['tipo_doc'];
				$retArray['totalg']    = $row['totalg'];
				//$retArray['factura']    = $row['factura'];
				$retArray['transac']    = $row['transac'];
				$retArray['id']      = $row['id'];
				array_push($retorno, $retArray);

			}else{
				$ww='';
			}


			$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}
	//******************************************************************
	//Busca la factura afectada para NC a facturas cobradas
	//
	function buscaafectasprm(){
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		$sprv   = $this->input->post('sprv');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape('%'.$mid.'%');

		$data = '[]';
		if($mid !== false && $sprv !== false){
			$dbsprv   = $this->db->escape($sprv);
			$retArray = $retorno = array();

			//Retencion de iva bimensual
			//if(date('d')<=15){
			//	$pdia  ='01';
			//	$dia   ='15';
			//}else{
			//	$pdia  ='16';
			//	$dia   =date('d', mktime(0, 0, 0, date('n'), 0));
			//}
			//$rivafechai =date('Ym'.$pdia);
			//$rivafechac =date('Ym'.$dia );
			//Fin de la retencion de iva bimensual

			//Retencion de iva semanal
			$rivafechai = date('Ymd',strtotime('last Monday'));
			$rivafechac = date('Ymd',strtotime('next Monday -1 day'));
			//Fin de la retencion de iva semanal

			$mSQL ="SELECT a.tipo_doc,a.serie,a.fecha,a.montonet AS totalg, a.montasa, a.monredu, a.monadic, a.tasa, a.reducida, a.sobretasa, a.exento, a.reteiva,a.reduiva,a.rebamonto
				FROM scst AS a
				LEFT JOIN sprm AS b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero AND a.transac=b.transac AND a.proveed=b.cod_prv
				WHERE a.tipo_doc='FC' AND a.proveed=${dbsprv} AND a.serie LIKE ${qdb} ";
				//LIMIT ".$this->autolimit;
			$mSQL.=' UNION ALL ';
//AND (b.abonos>=b.monto OR b.monto IS NULL)
			$mSQL.=" SELECT a.tipo_doc,a.serie, a.fecha, a.totbruto AS totalg, a.montasa, a.monredu, a.monadic, a.tasa, a.reducida, a.sobretasa, a.exento, a.reteiva,a.reduiva,a.rebamonto
				FROM gser AS a
				LEFT JOIN sprm AS b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero AND a.transac=b.transac AND a.proveed=b.cod_prv
				WHERE a.tipo_doc='FC' AND a.proveed=${dbsprv} AND a.serie LIKE ${qdb}
				ORDER BY fecha DESC
				LIMIT ".$this->autolimit;
//AND (b.abonos>=b.monto OR b.monto IS NULL)

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']     = $row['tipo_doc'].$row['serie'].' '.$this->_datehuman($row['fecha']).' '.($row['totalg']);
					$retArray['value']     = $row['serie'];
					$retArray['fecha']     = $this->_datehuman($row['fecha']);
					$retArray['montasa']   = floatval($row['montasa']);
					$retArray['monredu']   = floatval($row['monredu']);
					$retArray['monadic']   = floatval($row['monadic']);
					$retArray['tasa']      = floatval($row['tasa']);
					$retArray['reducida']  = floatval($row['reducida']);
					$retArray['sobretasa'] = floatval($row['sobretasa']);
					$retArray['exento']    = floatval($row['exento']);
					$retArray['reteiva']   = floatval($row['reteiva']);
					$retArray['reduiva']   = floatval($row['reduiva']);
					$retArray['rebamonto'] = floatval($row['rebamonto']);

					$fecha=intval(str_replace('-','',$row['fecha']));
					if($retArray['reteiva']>0){
						if($fecha>=$rivafechai && $fecha<=$rivafechac){
							$aplrete='S';
						}else{
							$aplrete='V';
						}
					}else{
						$aplrete='N';
					}
					$retArray['aplrete']   = $aplrete;

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	//Saldo de proveedor
	//
	function ajaxsaldosprv(){
		$mid = $this->input->post('clipro');

		if($mid !== false){
			$dbsprv = $this->db->escape($mid);

			$this->db->select_sum('a.monto*IF(tipo_doc IN ("FC","ND","GI"),1,-1)','saldo');
			$this->db->from('sprm AS a');
			$this->db->where('a.cod_prv',$mid);
			$q=$this->db->get();
			$row = $q->row_array();
			echo (empty($row['saldo']))? 0: $row['saldo'];
		}else{
			echo 0;
		}
	}

	//******************************************************************
	//Saldo de cliente
	//
	function ajaxsaldoscli(){
		$mid = $this->input->post('clipro');
		if($mid !== false){
			$this->db->select_sum('a.monto*IF(tipo_doc IN ("FC","ND","GI"),1,-1)','saldo');
			$this->db->from('smov AS a');
			$this->db->where('a.cod_cli',$mid);
			$q=$this->db->get();
			$row = $q->row_array();
			echo (empty($row['saldo']))? 0: $row['saldo'];
		}else{
			echo 0;
		}
	}

	//******************************************************************
	//Saldo de cliente vencido
	//
	function ajaxsaldoscliven(){
		$mid = $this->input->post('clipro');

		if($mid !== false){
			$this->db->select_sum('a.monto*IF(a.tipo_doc IN ("FC","ND","GI"),1,-1)','saldo');
			$this->db->from('smov AS a');
			$this->db->where('a.cod_cli',$mid);
			$this->db->where('a.vence <=',date('Y-m-d'));
			$q=$this->db->get();
			$row = $q->row_array();
			echo (empty($row['saldo']))? 0: $row['saldo'];
		}else{
			echo 0;
		}
	}

	//******************************************************************
	//Saldo de cliente vencido, ch devueltos y sucursales
	//
	function ajaxsaldosclivench(){
		header('Content-Type: application/json');
		$mid = $this->input->post('clipro');

		$rt = array('saldo'=>0,'chedev'=>0,'gestion'=>'');

		if($mid !== false){
			ob_start();
				$this->ajaxsaldoscliven();
				$saldo=ob_get_contents();
			@ob_end_clean();
			$rt['saldo'] = $saldo;

			$this->db->select_sum('a.monto','saldo');
			$this->db->from('smov AS a');
			$this->db->join('prmo AS c','a.transac=c.transac');
			$this->db->where('a.cod_cli',$mid);
			$this->db->where('a.abonos < a.monto');
			$this->db->where('a.tipo_doc','ND');
			$this->db->where('c.tipop','3');

			$q=$this->db->get();
			$row = $q->row_array();
			$rt['chedev'] = (empty($row['saldo']))? 0: $row['saldo'];


			//Saca las sucursales
			$retorno  = array();
			$dbclipro = $this->db->escape($mid);
			$mSQL="SELECT id,TRIM(nombre) AS nombre, TRIM(direc) AS direc FROM sclisucu WHERE cliente=${dbclipro} ORDER BY nombre";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result_array() as  $row){
					$retArray['id']     = intval($row['id']);
					if(!empty($row['nombre'])){
						$retArray['nombre'] = $this->en_utf8($row['nombre']);
						$retArray['direc']  = $this->en_utf8($row['direc']);

						array_push($retorno, $retArray);
					}
				}
			}
			$rt['sucu'] = $retorno;

			//Busca los ultimos comentarios
			if($this->db->table_exists('gecli')){
				$mSQL="
					SELECT DATE_FORMAT(a.fecha, '%d/%m/%Y' ) fecha, TRIM(a.descrip) descrip, a.status
					FROM gecli a JOIN scli b ON a.cliente = b.id
					WHERE a.status IN ('A','P') AND b.cliente=${dbclipro} ORDER BY a.status DESC, a.fecha DESC";
				$query = $this->db->query($mSQL);
				$msal = '';
				if($query->num_rows() > 0){
					$msal = '<div style="background:#1E90FF;text-align:center;font-weight:bold;font-size:10pt;">GESTION DE COBRO</div>';
					foreach($query->result_array() as  $row){
						if(!empty($row['descrip'])){
							$msal .= '<table style="width:100%;border:1px solid grey;" >';
							$msal .= '<tr><td>('.$row['status'].') Fecha: '.$row['fecha'].'</td></tr>';
							$msal .= '<tr><td>'.$this->en_utf8($row['descrip']).'</td></tr>';
							$msal .= '</table>';
						}
					}
				}
				$rt['gestion'] = $msal;
			}
		}
		echo json_encode($rt);
	}


	//******************************************************************
	//Saldo de pedido de cliente
	//
	function ajaxsaldoscliped(){
		$mid = $this->input->post('clipro');
		if( $mid !== false ){

			$this->db->select_sum('a.totalg','saldo');
			$this->db->from('pfac AS a');
			$this->db->where('a.cod_cli',$mid);
			$this->db->where('a.status <>','C');
			$q = $this->db->get();
			$row = $q->row_array();
			echo (empty($row['saldo']))? 0: $row['saldo'];

		}else{
			echo 0;
		}
	}


	//******************************************************************
	//Saldo pendiente de proveedor
	//
	function ajaxsanncprov(){
		$mid = $this->input->post('clipro');
		if($mid !== false){
			$this->db->select_sum('(a.monto-abonos)*(tipo_doc IN ("AN","NC"))','saldo');
			$this->db->from('sprm AS a');
			$this->db->where('a.cod_prv',$mid);
			$this->db->where('a.monto > a.abonos');
			$q=$this->db->get();
			$row = $q->row_array();
			echo (empty($row['saldo']))? '0.00': $row['saldo'];
		}else{
			echo '0.00';
		}
	}

	//******************************************************************
	// Busca Plan de cuentas
	//
	function buscacpla(){
		$mid   = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qdb   = $this->db->escape($mid.'%');

		$data = '[{ }]';
		if($mid !== false){
			$qformato=$this->datasis->formato_cpla();
			$retArray = $retorno = array();

			$mSQL="SELECT codigo, descrip, departa, ccosto
			FROM cpla WHERE codigo LIKE $qdb AND codigo LIKE \"$qformato\"";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = $row['codigo'].'-'.$this->en_utf8($row['descrip']);
					$retArray['value']    = $row['codigo'];
					$retArray['descrip']  = $this->en_utf8($row['descrip']);
					$retArray['departa']  = $row['departa'];
					$retArray['ccosto']   = $row['ccosto'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}else{
				//Busca por Descripcion
				$qdb   = $this->db->escape('%'.$mid.'%');
				$mSQL="SELECT codigo, descrip, departa, ccosto FROM cpla WHERE descrip LIKE $qdb AND codigo LIKE \"$qformato\"";;
				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$retArray['label']    = $row['codigo'].'-'.$this->en_utf8($row['descrip']);
						$retArray['value']    = $row['codigo'];
						$retArray['descrip']  = $this->en_utf8($row['descrip']);
						$retArray['departa']  = $row['departa'];
						$retArray['ccosto']   = $row['ccosto'];

						array_push($retorno, $retArray);
					}
					$data = json_encode($retorno);
				}else{
					$retArray[0]['label']    = 'No se consiguieron cuentas';
					$retArray[0]['value']    = '';
					$retArray[0]['descrip']  = '';
					$retArray[0]['departa']  = '';
					$retArray[0]['ccosto']   = '';

					$data = json_encode($retArray);
				}
			}
		}
		echo $data;
	}

	//******************************************************************
	// Autocomplete para buscar las reservaciones
	//
	function buscares(){
		$mid   = $this->input->post('q');
		$qdb   = $this->db->escape('%'.$mid.'%');
		$scli  = $this->input->post('scli');

		$data = '[{ }]';
		if($mid !== false){
			$qformato=$this->datasis->formato_cpla();
			$retArray = $retorno = array();
			if(!empty($scli)) $ww='AND cliente='.$this->db->escape($scli); else $ww='';

			$mSQL="SELECT a.id,a.numero,a.fecha,a.cliente,a.edificacion,a.inmueble,a.reserva,b.nombre,b.rifci, b.tipo AS sclitipo,dire11 AS direc,c.uso
			FROM edres AS a
			JOIN scli AS b ON a.cliente=b.cliente
			JOIN edinmue AS c ON a.inmueble=c.id
			WHERE numero LIKE $qdb  $ww";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = $row['numero'].'-'.$this->en_utf8($row['nombre']);
					$retArray['value']    = $row['numero'];
					$retArray['nombre']   = $this->en_utf8($row['nombre']);
					$retArray['edifi']    = $row['edificacion'];
					$retArray['inmue']    = $row['inmueble'];
					$retArray['rifci']    = $row['rifci'];
					$retArray['cliente']  = $row['cliente'];
					$retArray['sclitipo'] = $row['sclitipo'];
					$retArray['direc']    = $row['direc'];
					$retArray['uso']      = $row['uso'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}else{
				$retArray['label']    = 'No se consiguieron reservaciones';
				$retArray['value']    = '';
				$retArray['nombre']   = '';
				$retArray['edifi']    = '';
				$retArray['inmue']    = '';
				$retArray['rifci']    = '';
				$retArray['cliente']  = '';
				$retArray['sclitipo'] = '';
				$retArray['direc']    = '';
				$retArray['uso']      = '';

				$data = json_encode($retArray);
			}
		}
		echo $data;
	}

	//******************************************************************
	// Autocomplete para buscar las inmuebles
	//
	function buscainmu(){
		$mid   = $this->input->post('q');
		$qdb   = $this->db->escape('%'.$mid.'%');

		$data = '[{ }]';
		if($mid !== false){
			$qformato = $this->datasis->formato_cpla();
			$retArray = $retorno = array();

			$mSQL="SELECT a.id, a.codigo, a.descripcion, b.cliente, b.nombre
			FROM edinmue AS a
			JOIN scli AS b ON a.ocupante = b.cliente
			WHERE a.codigo LIKE ${qdb} OR a.descripcion LIKE ${qdb} OR b.nombre LIKE ${qdb}
			ORDER BY a.descripcion LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']    = $row['codigo'].'-'.$this->en_utf8($row['nombre']);
					$retArray['value']    = $row['id'];
					$retArray['nombre']   = $this->en_utf8($row['nombre']);
					$retArray['descrip']  = $this->en_utf8($row['descripcion']);
					$retArray['cod_cli']  = $row['cliente'];
					$retArray['codigo']   = $row['codigo'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}else{
				$retArray['label']    = 'Busqueda vacia';
				$retArray['value']    = '';
				$retArray['nombre']   = '';
				$retArray['descrip']  = '';
				$retArray['cod_cli']  = '';
				$retArray['codigo']   = '';

				$data = json_encode($retArray);
			}
		}
		echo $data;
	}

	//******************************************************************
	// Autocomplete para mgas
	//
	function automgas(){
		$q   = $this->input->post('q');
		if($q === false) $q  = $this->input->post('term');

		$data = '[{ }]';
		if($q!==false){
			$mid = $this->db->escape('%'.$q.'%');
			$mSQL = "SELECT a.codigo, a.descrip
				FROM mgas AS a
			WHERE a.codigo LIKE ${mid} OR a.descrip LIKE ${mid} ORDER BY a.descrip LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			$retArray = array();
			$retorno = array();
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']      = $row['codigo'];
					$retArray['label']      = trim($row['codigo']).' - '.$this->en_utf8(trim($row['descrip']));
					$retArray['codigo']     = $this->en_utf8(trim($row['codigo']));
					$retArray['descrip']    = $this->en_utf8(trim($row['descrip']));

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}

	function saldoscon(){
		$tipo    = $this->input->post('tipo');
		$tipod   = $this->input->post('tipod');
		$clipro  = $this->input->post('clipro');
		$retorno = array();
		header('Content-Type: application/json');

		if($tipo!==false && $clipro!==false && $tipod!==false){
			$dbtipo   = $this->db->escape($tipo);
			$dbclipro = $this->db->escape($clipro);
			$retArray = array();
			$mSQL="SELECT a.codigo, c.descrip, c.tipo, c.peso, c.ultimo, c.pond,
					c.precio1, c.precio2, c.precio3, c.precio4, c.barras, c.iva, c.id, c.existen,
					c.marca, c.ubica, c.unidad, c.alterno,c.modides,
					c.escala1, c.pescala1, c.escala2, c.pescala2,
					c.escala3, c.pescala3, c.clave,
					c.maxven, c.minven, c.fracci,
					SUM(a.cana*IF(b.tipod='R',-1,1)) AS cana
				FROM itscon AS a
				JOIN scon   AS b ON a.id_scon=b.id
				JOIN sinv   AS c ON a.codigo=c.codigo
				WHERE b.tipo=${dbtipo} AND b.clipro=${dbclipro} AND b.tipod IN ('E','R')
				GROUP BY a.codigo";
			if($tipod=='E'){
				$mSQL .= ' HAVING cana <0';
			}elseif($tipod=='R'){
				$mSQL .= ' HAVING cana >0';
			}
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result_array() as $row){
					$retArray['codigo']  = $this->en_utf8($row['codigo']);
					$retArray['cana']    = floatval(abs($row['cana']));
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = floatval($row['peso']);
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['base1']   = round($row['precio1']*100/(100+$row['iva']),2);
					$retArray['base2']   = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']   = round($row['precio3']*100/(100+$row['iva']),2);
					$retArray['base4']   = round($row['precio4']*100/(100+$row['iva']),2);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['barras']  =  $this->en_utf8($row['barras']);
					$retArray['iva']     = $row['iva'];
					$retArray['existen'] = (empty($row['existen']))? 0 : round($row['existen'],2);
					$retArray['marca']   =  $this->en_utf8(trim($row['marca']));
					$retArray['ubica']   =  $this->en_utf8(trim($row['ubica']));
					$retArray['unidad']  =  $this->en_utf8(trim($row['unidad']));
					$retArray['alterno'] =  $this->en_utf8(trim($row['alterno']));
					$retArray['id']      = intval($row['id']);
					$retArray['modides'] = strtoupper($row['modides']);
					$retArray['escala1'] = floatval($row['escala1']);
					$retArray['pescala1']= floatval($row['pescala1']);
					$retArray['escala2'] = floatval($row['escala2']);
					$retArray['pescala2']= floatval($row['pescala2']);
					$retArray['escala3'] = floatval($row['escala3']);
					$retArray['pescala3']= floatval($row['pescala3']);
					$retArray['clave']   = trim($row['clave']);
					$retArray['maxven']  = floatval($row['maxven']);
					$retArray['minven']  = floatval($row['minven']);
					$retArray['fracci']  = floatval($row['fracci']);


					array_push($retorno, $retArray);
				}
			}
		}
		echo json_encode($retorno);
	}

	//******************************************************************
	//Autocomplete para botr
	//
	function autobotr($tipo=null){
		$q   = $this->input->post('q');

		$data = '[]';
		if($q!==false){
			if(!empty($tipo)){
				$ww = 'AND a.tipo='.$this->db->escape($tipo);
			}else{
				$ww = '';
			}
			$mid = $this->db->escape('%'.$q.'%');
			$mSQL = "SELECT a.codigo, a.nombre descrip
				FROM botr AS a
			WHERE (a.codigo LIKE ${mid} OR a.nombre LIKE ${mid}) ${ww}
			ORDER BY a.nombre LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			$retArray = array();
			$retorno = array();
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']      = $row['codigo'];
					$retArray['label']      = trim($row['codigo']).' - '.$this->en_utf8(trim($row['descrip']));
					$retArray['codigo']     = $this->en_utf8(trim($row['codigo']));
					$retArray['descrip']    = $this->en_utf8(trim($row['descrip']));

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}


	//******************************************************************
	//Autocomplete para las labores de sinv
	//
	function buscaordplabor(){
		$mid   = $this->input->post('q');
		$data = '[{ }]';
		if($mid!==false){
			$mid  = $this->db->escape($mid);
			$mSQL = "SELECT a.estacion,a.nombre,a.actividad,a.tunidad,a.tiempo
				FROM sinvplabor AS a
			WHERE a.producto=${mid}";

			$query = $this->db->query($mSQL);
			$retArray = array();
			$retorno = array();
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['nombre']   = $this->en_utf8(trim($row['nombre']));
					$retArray['actividad']= $row['actividad'];
					$retArray['tunidad']  = $row['tunidad'];
					$retArray['tiempo']   = $row['tiempo'];
					$retArray['estacion'] = $row['estacion'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}

	//******************************************************************
	//Autocomplete para las recetas de sinv
	//
	function buscaordpitem(){
		$mid   = $this->input->post('q');
		$data = '[{ }]';
		if($mid!==false){
			$mid  = $this->db->escape($mid);
			$mSQL = "SELECT a.codigo, a.descrip,a.cantidad,a.merma,a.ultimo
				FROM sinvpitem AS a
			WHERE a.producto=${mid}";

			$query = $this->db->query($mSQL);
			$retArray = array();
			$retorno = array();
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['codigo']  = $this->en_utf8(trim($row['codigo']));
					$retArray['descrip'] = $this->en_utf8(trim($row['descrip']));
					$retArray['merma']   = (empty($row['merma']))? 0 : $row['merma'];
					$retArray['cantidad']= $row['cantidad'];
					$retArray['ultimo']  = $row['ultimo'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}

	//******************************************************************
	//Para cerrar la ventana luego de una operacion exitosa
	//
	function reccierraventana($reload=null){
		if($reload!='N') $rr='$(window).unload(function() { window.opener.location.reload(); });'; else $rr='';
		$script='
		<script language="javascript" type="text/javascript">
		$(function(){
			'.$rr.';
			try{
				window.opener.sfacrecarga();
			}catch (err){ }
			window.close();
		});
		</script>';

		$data['content'] = '<center>Operaci&oacute;n Exitosa</center>';
		$data['head']    = script('jquery.js').$script;
		$data['title']   = '';
		$this->load->view('view_ventanas', $data);
	}

	function buscasinv2(){
		$comodin=$this->datasis->traevalor('COMODIN');
		$mid  = $this->input->post('q');
		if(strlen($comodin)==1){
			$mid=str_replace($comodin,'%',$mid);
		}

		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();

			$mSQL="SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.precio1,precio2,precio3,precio4, a.iva,a.existen,a.tipo
				,a.peso, a.ultimo, a.pond,a.formcal,a.id FROM sinv AS a
				WHERE a.codigo LIKE ".$this->db->escape($mid.'%')." AND a.activo='S'
				ORDER BY a.descrip";

			$query = $this->db->query($mSQL);
			$cant=$query->num_rows();
			if(!($cant>0)){
				$mSQL="SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.precio1,precio2,precio3,precio4, a.iva,a.existen,a.tipo
				,a.peso, a.ultimo, a.pond,a.formcal,a.id FROM sinv AS a
				WHERE a.codigo LIKE ".$this->db->escape('%'.$mid.'%')." AND a.activo='S'
				ORDER BY a.descrip";
				$query = $this->db->query($mSQL);
				$cant=$query->num_rows();
			}

			if(!($cant>0)){
				$mSQL="SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.precio1,precio2,precio3,precio4, a.iva,a.existen,a.tipo
				,a.peso, a.ultimo, a.pond,a.formcal,a.id FROM sinv AS a
				WHERE a.descrip LIKE ".$this->db->escape($mid.'%')." AND a.activo='S'
				ORDER BY a.descrip";
				$query = $this->db->query($mSQL);
				$cant=$query->num_rows();
			}

			if(!($cant>0)){
				$mSQL="SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.precio1,precio2,precio3,precio4, a.iva,a.existen,a.tipo
				,a.peso, a.ultimo, a.pond,a.formcal,a.id FROM sinv AS a
				WHERE a.descrip LIKE ".$this->db->escape('%'.$mid.'%')." AND a.activo='S'
				ORDER BY a.descrip";
				$query = $this->db->query($mSQL);
				$cant=$query->num_rows();
			}

			$cana=1;
			if ($cant > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']   = '('.$row['codigo'].') '.$row['descrip'].' '.$row['precio1'].' Bs. - '.$row['existen'];
					$retArray['value']   = $row['codigo'];
					$retArray['codigo']  = $row['codigo'];
					$retArray['cana']    = $cana;
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = $row['peso'];
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['formcal'] = $row['formcal'];
					$retArray['id']      = $row['id'];
					$retArray['base1']   = round($row['precio1']*100/(100+$row['iva']),2);
					$retArray['base2']   = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']   = round($row['precio3']*100/(100+$row['iva']),2);
					$retArray['base4']   = round($row['precio4']*100/(100+$row['iva']),2);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					//$retArray['descrip'] = wordwrap($row['descrip'], 25, '<br />');
					$retArray['iva']     = $row['iva'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	//  Busca aranceles
	//
	function buscaaran(){
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		$data = '[{ }]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="SELECT a.codigo, a.descrip, a.tarifa
			FROM aran AS a
			WHERE a.descrip LIKE ${qdb} OR a.codigo LIKE ${qdb}";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']   = '('.$row['codigo'].') '.$row['descrip'].' '.$row['tarifa'];
					$retArray['value']   = $row['codigo'];
					$retArray['tarifa']  = $row['tarifa'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	function sprvfc(){
		$sprv   = $this->input->post('sprv');
		$mid    = $this->input->post('q');

		if(!($sprv!==false && $mid!==false)){
			return true;
		}
		$comodin= $this->datasis->traevalor('COMODIN');
		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$data = '[{ }]';
		if($mid !== false){
			$qdb   = $this->db->escape($mid.'%');
			$dbsprv= $this->db->escape($sprv);

			//if(date('d')<=15){
			//	$pdia  ='01';
			//	$dia   ='15';
			//}else{
			//	$pdia  ='16';
			//	$dia   =date('d', mktime(0, 0, 0, date('n'), 0));
			//}
			//$rivafechai =date('Ym'.$pdia);
			//$rivafechac =date('Ym'.$dia );

			$rivafechai = date('Ymd',strtotime('last Monday'));
			$rivafechac = date('Ymd',strtotime('next Monday -1 day'));

			$retArray = $retorno = array();
			$mSQL="SELECT a.numero, a.fecha
			FROM gser AS a
			WHERE a.numero LIKE ${qdb} AND a.tipo_doc='FC' AND a.proveed=${dbsprv}
			UNION ALL
			SELECT b.numero, b.fecha
			FROM scst AS b
			WHERE b.numero LIKE ${qdb} AND b.tipo_doc='FC' AND b.proveed=${dbsprv}";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$fecha  = str_replace('-','',$row['fecha']);

					$retArray['label']   = '('.$row['numero'].') '.$this->_datehuman($row['fecha']);
					$retArray['value']   = $row['numero'];
					$retArray['fecha']   = $this->_datehuman($row['fecha']);
					$retArray['aplrete'] = $fecha>=$rivafechai && $fecha<=$rivafechac;

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//******************************************************************
	//Funcion para traer los clientes en los pedidos ligeros
	//
	function scliex(){
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		$data = '[{ }]';
		if($mid !== false){
			$retArray = $retorno = array();

			//Cheque si existe el codigo
			$mSQL="SELECT TRIM(nombre) AS nombre, TRIM(rifci) AS rifci, cliente
				FROM scli WHERE cliente=${qba} LIMIT 1";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() == 1){
				$row = $query->row_array();

				$retArray['rifci']   = $row['rifci'];
				$retArray['nombre']  = $this->en_utf8($row['nombre']);
				$retArray['cod_cli'] = $row['cliente'];
				array_push($retorno, $retArray);
				$ww=" AND cliente<>${qba}";
			}else{
				$ww='';
			}

			$mSQL="SELECT TRIM(nombre) AS nombre, TRIM(rifci) AS rifci, cliente
				FROM scli WHERE (cliente LIKE ${qdb} OR rifci LIKE ${qdb} OR nombre LIKE ${qdb}) $ww
				ORDER BY rifci LIMIT ".$this->autolimit;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['rifci']   = $row['rifci'];
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['cod_cli'] = $row['cliente'];
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	// Para JQGRID
	function ddsucu(){
		$mSQL = "SELECT TRIM(codigo) codigo, CONCAT(TRIM(codigo),' ',TRIM(sucursal)) sucursal FROM sucu ORDER BY codigo";
		echo $this->datasis->llenaopciones($mSQL, true);
	}

	function ddtarjeta(){
		$mSQL = "SELECT tipo, CONCAT(tipo,' ',nombre) nombre FROM tarjeta WHERE activo!='N' AND tipo NOT IN ('EF', 'DE', 'NC','RI','IR','RP')";
		echo $this->datasis->llenaopciones($mSQL, true);
	}

	function ddbanco(){
		$mSQL = "SELECT cod_banc, CONCAT(cod_banc, ' ', nomb_banc) banco FROM tban WHERE cod_banc<>'CAJ' ORDER BY nomb_banc ";
		echo $this->datasis->llenaopciones($mSQL, true);
	}

	function ddbanc(){
		$tipo = $this->uri->segment(3);
		$id   = $this->uri->segment(4);
		$mSQL  = "SELECT codbanc, CONCAT(codbanc, ' ', banco, numcuent) banco ";
		$mSQL .= "FROM banc ";
		$mSQL .= "WHERE activo='S'  ";
		if ( $tipo == 'B' ) $mSQL .= " AND tbanco<>'CAJ' ";
		if ( $tipo == 'C' ) $mSQL .= " AND tbanco='CAJ' ";
		$mSQL .= "ORDER BY (tbanco='CAJ'), codbanc ";
		echo $this->datasis->llenaopciones($mSQL, true, $id);
	}


	function ddusuario(){
		$mSQL = "SELECT us_codigo, CONCAT(us_codigo, ' ', us_nombre) us_nombre FROM usuario ORDER BY us_codigo";
		echo $this->datasis->llenaopciones($mSQL, true);
	}

	function ddcajero(){
		$mSQL = "SELECT cajero, CONCAT(cajero, ' ', nombre) nombre FROM scaj ORDER BY nombre";
		echo $this->datasis->llenaopciones($mSQL, true);
	}

	function ddcaub(){
		$mSQL = "SELECT ubica, CONCAT(ubica, ' ', ubides) ubides FROM caub ORDER BY ubica ";
		echo $this->datasis->llenaopciones($mSQL, true);
	}

	function ddvende(){
		$mSQL = "SELECT TRIM(vendedor) vendedor, CONCAT(trim(vendedor), ' ', trim(nombre)) nombre FROM vend ORDER BY vendedor ";
		echo $this->datasis->llenaopciones($mSQL, true);
	}

	function dddivi(){
		$mSQL = "SELECT division, CONCAT(division,' ',descrip) descrip  FROM divi ORDER BY division";
		echo $this->datasis->llenaopciones($mSQL, true);
	}

	function dddepag(){
		$mSQL = "SELECT depto, CONCAT(depto,' ',descrip) descrip FROM dpto WHERE tipo='G' ORDER BY depto";
		echo $this->datasis->llenaopciones($mSQL, true);
	}

	function dddepai(){
		$mSQL = "SELECT depto, CONCAT(depto,' ',descrip) descrip FROM dpto WHERE tipo='I' ORDER BY depto";
		echo $this->datasis->llenaopciones($mSQL, true);
	}

	function ddgrcl(){
		$mSQL = "SELECT grupo, CONCAT(grupo, ' ', gr_desc) banco FROM grcl ORDER BY grupo ";
		echo $this->datasis->llenaopciones($mSQL, true);
	}



	//******************************************************************
	// BUSCA GASTO
	//
	function buscamgas(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qdb  = $this->db->escape('%'.$mid.'%');
		$qmid = $this->db->escape($mid.'%');

		$data = '[{ }]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="SELECT TRIM(descrip) AS nombre, codigo FROM mgas WHERE descrip LIKE ${qdb} OR codigo LIKE ${qmid} ORDER BY descrip LIMIT 20";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['codigo'];
					$retArray['label']   = $this->en_utf8($row['nombre']).'('.$row['codigo'].') ';
					$retArray['descrip'] = $this->en_utf8($row['nombre']);
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
		return true;
	}

	//******************************************************************
	// BUSCA GASTO o PROVEEDOR
	//
	function buscasprvmgas(){
		$tipo  = $this->input->post('cargo');
		$cta   = $this->input->post('acelem');

		if ( $cta == 'ctade')
			$tipo = substr($tipo,0,1);
		else
			$tipo = substr($tipo,2,1);

		if ( $tipo == 'P')
			$this->buscasprv();
		else
			$this->buscamgas();
	}

	//******************************************************************
	// BUSCA TRABAJADOR
	//
	function buscapers(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qdb  = $this->db->escape('%'.$mid.'%');
		$qmid = $this->db->escape($mid.'%');

		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="	SELECT codigo, CONCAT(TRIM(apellido),', ',TRIM(nombre),' (',nacional,TRIM(cedula),')') AS label,
					CONCAT(TRIM(apellido),', ',TRIM(nombre))  nombre, sueldo, enlace,TRIM(cedula) AS cedula, nacional
				FROM pers WHERE nombre LIKE ${qdb} OR apellido LIKE ${qdb} OR codigo LIKE ${qmid}  OR enlace LIKE ${qmid}
				ORDER BY nombre LIMIT 20";
			$query = $this->db->query($mSQL);

			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['codigo'];
					$retArray['label']   = $this->en_utf8($row['label']);
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['sueldo']  = $row['sueldo'];
					$retArray['cedula']  = $row['cedula'];
					$retArray['nacional']= $row['nacional'];
					$retArray['enlace']  = $this->en_utf8($row['enlace']);
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
		return true;
	}

	//******************************************************************
	//          BUSCA CONCEPTO DE NOMINA
	//
	function buscaconc(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qdb  = $this->db->escape('%'.$mid.'%');
		$qmid = $this->db->escape($mid.'%');

		$data = '[{ }]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="	SELECT concepto, CONCAT(TRIM(descrip),' (',concepto,')') AS label,
					IF(tipo='A','Asignacion',IF(tipo='D','Deduccion','Otros')) tipo,
					TRIM(descrip) descrip, formula
				FROM conc WHERE descrip LIKE ${qdb} OR concepto LIKE ${qmid} ORDER BY concepto LIMIT 20";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['concepto'];
					$retArray['label']   = $this->en_utf8($row['label']);
					$retArray['tipo']    = $this->en_utf8($row['tipo']);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['formula'] = $this->en_utf8($row['formula']);
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
		return true;
	}


	//******************************************************************
	//      BUSCA EFECTOS DE CLIENTE
	//
	function buscasmovep(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qdb  = $this->db->escape('%'.$mid.'%');
		$qmid = $this->db->escape($mid.'%');

		$cod_cli = $this->input->post('cargo');

		$data = '[{ }]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="	SELECT numero, CONCAT(tipo_doc, numero, ' ', fecha, ' Monto:', monto-abonos) label, tipo_doc, monto-abonos monto, abonos FROM smov
				WHERE cod_cli=".$this->db->escape($cod_cli)." AND monto>abonos AND tipo_doc IN ('FC','ND') AND numero LIKE ${qmid}
				ORDER BY tipo_doc, numero LIMIT 20";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']    = $row['numero'];
					$retArray['label']    = $this->en_utf8($row['label']);
					$retArray['tipo_doc'] = $row['tipo_doc'];
					$retArray['monto']    = $row['monto'];
					$retArray['abonos']   = $row['abonos'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
		return true;
	}

	//******************************************************************
	//  BUSCA PROVEEDOR EN SPRV Y PROVOCA
	//
	function ajaxsprv(){
		$rif=$this->input->post('rif');
		if($rif!==false){
			$dbrif=$this->db->escape($rif);
			$nombre=$this->datasis->dameval("SELECT nombre FROM provoca WHERE rif=${dbrif}");
			if(empty($nombre)){
				$nombre=$this->datasis->dameval("SELECT nombre FROM sprv WHERE rif=${dbrif}");
			}
			if(empty($nombre)){
				if(preg_match("/(^[VEJG][0-9]{9}[[:blank:]]*$)/", $rif)>0){
					$t=$this->_crif($rif);
					$nombre=$t['nombre'];
				}elseif(preg_match("/(^[VE][0-9]+[[:blank:]]*$)/", $rif)>0){
					$t=$this->_cced($rif);
					$nombre=$t['nombre'];
				}
			}
			echo trim($nombre);
		}
	}

	function _datehuman($fecha){
		$edate   = explode('-',$fecha);
		$fecha   = date('d/m/Y',mktime(0, 0, 0, $edate[1],$edate[2],$edate[0]));
		return $fecha;
	}

	function _humandate($fecha){
		$edate   = explode('/',$fecha);
		if(count($edate)==3){
			$fecha = date('Y-m-d',mktime(0, 0, 0, $edate[1],$edate[0],$edate[2]));
		}else{
			$fecha = false;
		}
		return $fecha;
	}

	//******************************************************************
	//  TRAE LOS DATOS DEL PARTICIPANTE EN EVENTOS
	//
	function traeparti(){
		$rifci = $this->input->post('rifci');
		$t=array(
			'error'    => 1,
			'msj'      => 'Cedula o rif no valido',
			'telefono' => '',
			'email'    => '',
			'sector'   => ''
		);
		if($rifci == false) echo json_encode($t);
		$cedula = $this->db->escape($rifci);
		$mSQL = "SELECT count(*) FROM proparti WHERE cedula=".$cedula;
		if ( $this->datasis->dameval($mSQL) > 0 ) {
			$mSQL = "SELECT telefono, email, sector FROM proparti WHERE cedula=".$cedula;
			$row = $this->datasis->damerow($mSQL);
			$t['error']    = 0;
			$t['msj']      = 'Registro encontrado';
			$t['telefono'] = $row['telefono'];
			$t['email']    = $row['email'];
			$t['sector']   = $row['sector'];
		}
		echo json_encode($t);
	}

	//******************************************************************
	//  CONSULTA INTELIGENTE DE RIF/CEDULA
	//
	function intelirifci(){
		$rifci = strtoupper($this->input->post('rifci'));
		$t=array(
			'error'  =>1,
			'msj'    =>'Cedula o rif no valido',
			'codigo' => '',
			'nombre' => '',
			'tipo'   => '',
			'nacio'  => '',
			'telefono'  => ''
		);
		if($rifci == false) echo json_encode($t);

		$dbrifci=$this->db->escape($rifci);
		$nac = substr($rifci,0,1);
		$ced = substr($rifci,1);
		$mSQL="SELECT cliente, nombre, tipo, aniversario, telefono FROM scli WHERE rifci=${dbrifci}";
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			foreach ($query->result() as $row){
				$t['codigo'] = $row->cliente;
				$t['nombre'] = $row->nombre;
				$t['tipo']   =  $row->tipo;
				$t['nacio']  =  $row->aniversario;
				$t['telefono']  =  $row->telefono;
			}
			$t['error']=0;
			$t['msj']='Resultados encontrados: '.$query->num_rows();
		}else{
			$r = array('error'=>1);
			if(preg_match("/(^[VEJG][0-9]{9}[[:blank:]]*$)/", $rifci)>0){
				$r=$this->_crif($rifci);
			}elseif(preg_match("/(^[VE][0-9]+[[:blank:]]*$)/", $rifci)>0){
				$r=$this->_cced($rifci);
			}
			if($r['error']==0){
				$t['error']  = 0;
				$t['codigo'] = '';
				$t['nombre'] = $r['nombre'];
				$t['tipo']   = 1;
				$t['nacio']  = $r['nacio'];
				$t['msj']='Resultados encontrados: 1';
			}else{
				// Busca CNE
				/*
				if ( preg_match("/(^[VE][0-9]+[[:blank:]]*$)/", $rifci)>0  ){
					$bdatos = $this->datasis->dameval('SHOW DATABASES LIKE "cne"');
					if ( $bdatos ){
						$bdatos = $this->datasis->dameval('SHOW TABLES FROM cne LIKE "electores"');
						if ( $bdatos ){
							$mSQL="SELECT CONCAT_WS(pnombre, snombre, papellido, sapellido) nombre FROM cne.electores WHERE nacionalidad='${nac}' AND cedula=${ced}";
							$nombre = $this->datasis->dameval($mSQL);
							$t['error']=0;
							$t['data'][]=array('codigo'=>'','nombre'=>$nombre,'tipo'=>1);
							$t['msj']='Resultados encontrados: 1';
						} else 	$t['msj']='No se encontraron resultados 1';
					} else 	$t['msj']='No se encontraron resultados 2';

				} else 	$t['msj']='No se encontraron resultados 3 ';
				*/
				$t['msj']='No se encontraron resultados 3 ';
			}
		}
		echo json_encode($t);
	}

	//******************************************************************
	//  CONSULTA LA CEDULA O RIF EN INTERNET
	//
	function traerif(){
		$rifci = $this->input->post('rifci');
		$t=array(
			'error' =>1,
			'msj'   =>'Cedula o rif no valido',
			'nombre'=>'',
			'tasa'  =>75
		);

		if($rifci == false) echo json_encode($t);

		if(preg_match("/(^[VEJG][0-9]{9}[[:blank:]]*$)/", $rifci)>0){
			$t=$this->_crif($rifci);
		}elseif(preg_match("/(^[VE][0-9]+[[:blank:]]*$)/", $rifci)>0){
			$t=$this->_cced($rifci);
		}
		echo json_encode($t);
	}

	function _crif($rif){
		$rt=array(
			'error' =>0,
			'msj'   =>'',
			'nombre'=>'',
			'tasa'  =>75,
			'tiva'  =>'N'
		);

		$linkrif = $this->datasis->traevalor('LINKRIF','Enlace para consultar rif sin captcha');
		if(empty($linkrif)){
			$url='http://contribuyente.seniat.gob.ve/getContribuyente/getrif?rif='.urlencode(strtoupper($rif));
		}else{
			$url=$linkrif.'?rif='.urlencode(strtoupper($rif));
		}
		$result = @file_get_contents($url);
		if($result===false){
			$rt['error']=1;
			$rt['msj']  ='Recurso no disponible';
		}else{
			$result=str_replace('<rif:' ,'<' ,$result);
			$result=str_replace('</rif:','</',$result);

			if(stripos($result,'450 El Rif del Contribuyente No es')===false){
				$xml=simplexml_load_string($result);
				$linea = preg_replace('/\(.*\)/', '', $xml->Nombre);
				$agret = $xml->AgenteRetencionIVA;
				$contr = $xml->ContribuyenteIVA;

				if($contr=='SI'){
					$rt['tiva'] = 'C';
				}

				if($agret=='SI'){
					$rt['tiva'] = 'E';
				}

				$rt['nombre'] = (preg_match('//u', $linea))? $linea:utf8_encode($linea);
				$rt['tasa']   = floatval($xml->Tasa);
			}else{
				$rt['error']=1;
				$rt['msj']  ='Contribuyente no encontrado';
			}
		}
		return $rt;
	}

	function _cced($ced){
		$rt=array(
			'error' =>0,
			'msj'   =>'',
			'nombre'=>'',
			'tasa'  =>75,
			'tiva'  =>'N'
		);
		// Si la data del cne esta local la prefiere
		$bdatos = $this->datasis->dameval('SHOW DATABASES LIKE "cne"');
		if ( $bdatos ){
			$nac = strtoupper($ced[0]);
			$ced = substr($ced,1);
			$bdatos = $this->datasis->dameval('SHOW TABLES FROM cne LIKE "electores"');
			if ( $bdatos ){
				$mSQL="SELECT CONCAT_WS(' ',pnombre, snombre, papellido, sapellido) nombre, fecha FROM cne.electores WHERE nacionalidad='${nac}' AND cedula=${ced}";
				$res = $this->datasis->damereg($mSQL);
				$rt['error']  = 0;
				$rt['nombre'] = $res['nombre'];
				$rt['nacio']  = $this->_datehuman($res['fecha']);
				$rt['msj']='Cedula no encontrada';
			} else {
				$rt['error']=1;
				$rt['msj'] = 'No se encontraron resultados 1';
			}
		}else{
			$postdata = http_build_query(array(
				'nacionalidad' => strtoupper($ced[0]),
				'cedula'       => substr($ced,1)
				)
			);
			$opts = array('http' =>array(
					'method'  => 'GET',
					'timeout' => 7,
					'header'  => 'Content-type: application/x-www-form-urlencoded',
				)
			);
			$context = stream_context_create($opts);
			$result = @file('http://www.cne.gob.ve/web/registro_electoral/ce.php?'.$postdata, false, $context);
			if($result===false){
				$rt['error']=1;
				$rt['msj']  ='Recurso no disponible';
			}else{
				$act=false;
				foreach($result as $line){
					if($act){
						$linea=html_entity_decode(strip_tags($line));
						break;
					}elseif(stripos($line,'Nombre')!==false){
						$act=true;
					}
				}
				if(isset($linea)){
					$linea = preg_replace('/\(.*\)/', '', $linea);
					$rt['nombre'] = utf8_encode(trim($linea));
				}else{
					$rt['error']=1;
					$rt['msj']  ='Cedula no encontrada';
				}
			}
		}
		return $rt;
	}

	//******************************************************************
	// Busca precios de pasajes
	//
	function consultaprecio(){
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');

		$this->rapyd->load('dataform');
		$mSQL = 'todavia';

		$codofiorg = $this->input->post('codofiorg');
		$codofides = '00'; //$this->input->post('codofides');

		$form = new DataForm(site_url('ajax/consultaprecio/process'));

		// Origen
		$form->codofiorg = new dropdownField('Origen','codofiorg');
		$form->codofiorg->option('00','Seleccione');
		$form->codofiorg->options("SELECT codofi, desofi FROM pllanos_pasaje.tbofici WHERE codofi>0 ORDER BY desofi");
		$form->codofiorg->style = 'width:180px;';

		// Destino
		$form->codofides = new dropdownField('Destino.','codofides');
		$form->codofides->option('00','Seleccione');
		$form->codofides->options("SELECT codofi, desofi FROM pllanos_pasaje.tbofici WHERE codofi>0 ORDER BY desofi ");
		$form->codofides->style = 'width:180px;';

		$form->submit = new submitField("Buscar","btn_submit");

		$form->build_form();

		$salida  = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">'."\n";
		$salida .= '<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">'."\n";
		$salida .= '<head>'."\n";
		$salida .= '<meta http-equiv="Content-type" content="text/html; charset=<?=$this->config->item(\'charset\'); ?>" >'."\n";
		$salida .= '<title>ProteoERP<?php if(isset($title)) echo \':\'.preg_replace(\'/<[^>]*>/\', \'\', $title); ?></title>'."\n";
		$salida .= style("ventanas.css");

		$salida .= script('jquery-min.js');
		$salida .= script('jquery-migrate-min.js'); //SOLO PARA JQUERY 1.9 - 2.0
		$salida .= phpscript('nformat.js');
		$salida .= script('jquery-ui.custom.min.js');

		$salida .= style('themes/ui.jqgrid.css');
		$salida .= script('i18n/grid.locale-sp.js');
		$salida .= script('jquery.jqGrid.min.js');

		$salida .= style('themes/proteo/proteo.css');
		$salida .= '</head>'."\n";
		$salida .= '<body><center>'."\n";
		$salida .= '<form action="'.site_url('ajax/consultaprecio/process').'" method="post" id="df1"><div class="alert"></div>'."\n";
		$titu = "Destino";

		//if($form->on_success()){
		if ( $codofiorg > 0 || $codofides > 0 ) {

			$titu = "Destino";
			if ( $codofiorg == 0 && $codofides > 0 ) {
				$mSQL ='SELECT a.codofiorg, b.desofi desorg, a.codofides, b.desofi desdes, a.prec_02 buscama, a.prec_01 ejecutivo,';
				$titu = "Origen";
			} else
				$mSQL ='SELECT a.codofiorg, b.desofi desorg, a.codofides, c.desofi desdes, a.prec_02 buscama, a.prec_01 ejecutivo,';

			$mSQL .='d.valsegu seguro, d.vtasa tasa, round(a.prec_02+d.valsegu+d.vtasa,2) total_buscama,  round(a.prec_01+d.valsegu+d.vtasa,2) total_ejecutivo
					FROM pllanos_pasaje.tbprecios a
					JOIN pllanos_pasaje.tbofici b ON a.codofiorg=b.codofi
					JOIN pllanos_pasaje.tbofici c ON a.codofides=c.codofi
					JOIN pllanos_pasaje.tbparam d ON a.codofiorg=d.codofiori
			        WHERE a.codofiorg>0 AND a.codofides>0 AND a.prec_01>0 AND a.prec_02>0 ';

			if ( $codofiorg > 0 )
				$mSQL .=' AND a.codofiorg = '.$this->db->escape($codofiorg);

			if ( $codofides > 0 )
				$mSQL .=' AND a.codofides = '.$this->db->escape($codofides);

			$mSQL .=' ORDER by a.codofiorg, a.codofides';
			$mSQL .=' LIMIT 40';

			$query = $this->db->query($mSQL);
			$rs = "";

			if ($query->num_rows() > 0){
				$rs .= "\n<div style='width:500px;'>\n";
				$rs  = "<table id='bprecios'>\n";
				$rs .= "<thead>\n";
				$rs .= "\t<tr>\n";
				$rs .= "<th>$titu</th>\n";
				$rs .= "<th>Seguro</th>\n";
				$rs .= "<th>Tasa</th>\n";
				$rs .= "<th>Ejecutivo</th>\n";
				$rs .= "<th>Total_E</th>\n";
				$rs .= "<th>Buscama</th>\n";
				$rs .= "<th>Total_B</th>\n";

				$rs .= "\t</tr>\n";
				$rs .= "</thead>\n";
				$rs .= "<tbody>\n";
				foreach( $query->result() as  $row ){
					$rs .= "\t<tr>\n";
					$rs .= "<td>".$row->desdes."</td>\n";
					$rs .= "<td style='text-align:right'>".$row->seguro."</td>\n";
					$rs .= "<td align='right'>".$row->tasa."</td>\n";
					$rs .= "<td align='right'>".$row->buscama."</td>\n";
					$rs .= "<td align='right'>".$row->total_buscama."</td>\n";
					$rs .= "<td align='right'>".$row->ejecutivo."</td>\n";
					$rs .= "<td align='right'>".$row->total_ejecutivo."</td>\n";
					$rs .= "\t</tr>\n";
				}
				$rs .= "</tbody>\n";
				$rs .= "</table>\n";
				$rs .= "</div>\n";
			}
		}else{
			$rs ='';
		}

		$salida .= "\n<table><tr>";
		//$salida .= "<td>Origen: ".$form->codofiorg->output."</td><td>Destino: ".$form->codofides->output."</td>";
		$salida .= "<td>Origen: ".$form->codofiorg->output."</td>";
		$salida .= "<td>".$form->submit->output."</td>";
		$salida .= "</tr></table>";
		$salida .= '</form>';

		$salida .= $rs;

		$salida .= '
<script type="text/javascript">
		$(document).ready(function() {
			tableToGrid("#bprecios",{
				width:"600",
				height:"250",
				colModel: [
				{name: "'.$titu.'",   id: "'.$titu.'",   width: 200 },
				{name: "Seguro",    id: "Seguro",    width:  50, align:"center" },
				{name: "Tasa",      id: "Tasa",      width:  50, align:"center" },
				{name: "Ejecutivo", id: "Ejecutivo", width:  70, align:"right" },
				{name: "Total_E",    id: "Total_E",    width:  70, align:"right", title: "Total" },
				{name: "Buscama",   id: "Buscama",   width:  70, align:"right" },
				{name: "Total_B",    id: "Total_B",    width:  70, align:"right", title: "Total" },
				]

			 });
		})
</script>';

		$salida .= 	"Seleccione un Origen";

		$salida .= '</center></body>';
		$salida .= '</html>';

		echo $salida;

	}

	function saldocuenta(){
		$cuenta  = $this->input->get('cuenta');
		$dbcuenta= $this->db->escape($cuenta);

		$mSQL="SELECT SUM(debe-haber) AS val FROM datasis.itcasi WHERE cuenta=${dbcuenta}";
		$monto=$this->datasis->dameval($mSQL);
		echo $monto;
	}

	//Trae solo las ordc
	function traeorden(){
		$cod_prv = $this->input->post('cod_prv');
		header('Content-Type: application/json');
		if(!empty($cod_prv)){
			$rt=array();
			$dbcod_prv = $this->db->escape($cod_prv);
			//cambiar recibida S, para solo traer las recepcionadas


			$mSQL="SELECT CONCAT('OC_', id) AS id,numero,fecha,montotot AS monto,peso,'OC' AS tipo  FROM ordc WHERE status IN ('PE','BA') AND proveed=${dbcod_prv} ORDER BY fecha DESC LIMIT 30";
			$query = $this->db->query($mSQL);
			if($query->num_rows()>0){
				foreach ($query->result() as $row){
					$rt[] = $row;
				}
			}

			if(count($rt)>0){
				echo json_encode($rt);
			}else{
				echo json_encode(null);
			}
		}else{
			echo json_encode(null);
		}
	}

	//Trae Ordenes de compra y Notas de Entrega


function traeordc()
{
	$cod_prv = $this->input->post('cod_prv');
	//Almacen de la compra (scst.depo) que se esta montando, para comparar contra el de cada orden/nota
	$almacen_scst = trim($this->input->post('almacen'));
	header('Content-Type: application/json');
	if (!empty($cod_prv)) {
		$rt = array();
		$dbcod_prv = $this->db->escape($cod_prv);
		//cambiar recibida S, para solo traer las recepcionadas AND recibida='S'
		$mSQL = "SELECT CONCAT('OC_', id) AS id,numero,fecha,factura, montotot AS monto,peso,'OC' AS tipo, TRIM(almacen) AS almacen  FROM ordc WHERE
		status IN ('PE','BA') AND proveed=${dbcod_prv}  ORDER BY fecha DESC LIMIT 30";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$rt[] = $row;
			}
		}

		$mSQL = "SELECT CONCAT('NE_', id) AS id,numero,fecha,factura, montotot AS monto,peso,'NE' AS tipo, TRIM(depo) AS almacen  FROM scst WHERE tipo_doc='NE' AND proveed=${dbcod_prv}  AND factura IS NULL ORDER BY fecha DESC LIMIT 30";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$rt[] = $row;
			}
		}

		//Marca cada orden/nota si su almacen difiere del almacen de la compra que se esta montando
		if (!empty($almacen_scst)) {
			foreach ($rt as &$row) {
				$row->distintoalmacen = (!empty($row->almacen) && trim($row->almacen) !== $almacen_scst) ? true : false;
			}
			unset($row);
		}

		if (count($rt) > 0) {
			echo json_encode($rt);
		} else {
			echo json_encode(null);
		}
	} else {
		echo json_encode(null);
	}
}

	function traeitordc()
	{
		header('Content-Type: application/json');
		$factura = '';
		$ids = $this->input->post('ids');
		if (is_array($ids)) {
			$rt = array();
			$ids_ords = $ids_scst = array();

			foreach ($ids as $val) {
				if (preg_match('/^(?P<tipo>(OC|NE))_(?P<id>[0-9]+)$/', $val, $matches) > 0) {
					if ($matches['tipo'] == 'NE') {
						$ids_scst[] = $matches['id'];
					} elseif ($matches['tipo'] == 'OC') {
						$ids_ords[] = $matches['id'];
					}
				}
			}

			if (count($ids_ords) > 0) {
				$sel = array(
					'TRIM(c.descrip) AS descrip',
					'TRIM(c.codigo) AS codigo',
					'c.precio1',
					'c.precio2',
					'c.precio3',
					'c.precio4',
					'TRIM(c.ubica) AS ubica',
					'c.iva',
					'c.existen',
					'c.tipo',
					'c.peso',
					'b.costo AS ultimo',
					'b.costo AS pond',
					'c.activo',
					'SUM(b.cantidad-b.recibido) AS cantidad',
						'c.alterno',	'a.factura'

				);
				$this->db->select($sel);
				$this->db->from('ordc   AS a');
				$this->db->join('itordc AS b', 'a.numero=b.numero');
				$this->db->join('sinv   AS c', 'b.codigo=c.codigo');
				$this->db->where_in('a.id', $ids_ords);
				$this->db->group_by('c.codigo');
				$this->db->where_in('a.status', array('PE', 'BA'));

				$query = $this->db->get();
				if ($query->num_rows() > 0) {
					foreach ($query->result_array() as $row) {
						$row['cantidad'] = floatval($row['cantidad']);
						if ($row['cantidad'] <= 0) continue;
						$row['control'] = null;
						$row['descrip'] = $this->en_utf8($row['descrip']);
						$row['marcado'] = 0;
						$rt[] = $row;
					}
				}
			}

			if (count($ids_scst) > 0) {
				$canexis = array();
				$sel = array('a.id', 'a.numero', 'TRIM(b.codigo) AS codigo', 'SUM(b.cantidad) AS cantidad', 'a.control', 'a.notae', 'a.proveed', 'a.licor');
				$this->db->select($sel);
				$this->db->from('scst   AS a');
				$this->db->join('itscst AS b', 'a.control=b.nentrega');
				$this->db->where_in('a.id', $ids_scst);
				$this->db->where('a.tipo_doc', 'NE');
				$this->db->groupby('a.id,b.codigo');
				$this->db->orderby('a.control');
				$query = $this->db->get();
				$factura = '';
				if ($query->num_rows() > 0) {
					foreach ($query->result() as $row) {
						if ($factura == '') $factura = $row->numero;
						$canexis[$row->id][$row->codigo] = floatval($row->cantidad);
					}
				}

				$sel = array(
					'a.id',
					'TRIM(c.descrip) AS descrip',
					'TRIM(c.codigo) AS codigo',
					'c.precio1',
					'c.precio2',
					'c.precio3',
					'c.precio4',
					'TRIM(c.ubica) AS ubica',
					'c.iva',
					'c.existen',
					'c.tipo',
					'c.peso',
					'c.ultimo',
					'c.pond',
					'c.activo',

					'SUM(b.cantidad) AS cantidad',
					'a.control',
					'a.notae',
					'a.numero',
					'a.proveed',
					'a.licor','c.alterno'
				);
				$this->db->select($sel);
				$this->db->from('scst   AS a');
				$this->db->join('itscst AS b', 'a.control=b.control');
				$this->db->join('sinv   AS c', 'b.codigo=c.codigo');
				$this->db->where_in('a.id', $ids_scst);
				$this->db->where('a.tipo_doc', 'NE');
				$this->db->groupby('a.id,b.codigo');
				$this->db->orderby('a.control');

				$query = $this->db->get();
				if ($query->num_rows() > 0) {
					foreach ($query->result_array() as $row) {
						$row['cantidad'] = floatval($row['cantidad']);
						$rid = $row['id'];
						$rco = $row['codigo'];
						$rco = $row['alterno'];
						if (isset($canexis[$rid][$rco])) {
							$row['cantidad'] = $row['cantidad'] - $canexis[$rid][$rco];
							if ($row['cantidad'] <= 0) continue;
						}
						$row['descrip'] = $this->en_utf8($row['descrip']);
						if ($row['cantidad'] > 0)
							$row['notae'] = $row['notae'];
						$row['numero'] = $row['numero'];
						$row['proveed'] = $row['proveed'];

						$diffrm = 0;
						if ($row['notae'] == 'S') {
							//Revisa si abonos en remision
							$dbproveed 	= $this->db->escape($row['proveed']);
							$dbnumero	= $this->db->escape($row['numero']);

							$mSQL = "SELECT monto,abonos
								FROM remision.sprm
								WHERE numero=${dbnumero}
								AND cod_prv=${dbproveed}
								AND tipo_doc='NE'";
							$rowspre = $this->datasis->damerow($mSQL);
							$spremont = floatval($rowspre['monto']);
							$spreabon = floatval($rowspre['abonos']);

							if ($spreabon == 0) {
								$diffrm = 0;
							} else if ($spreabon > 0 && ($spremont > $spreabon)) {
								$diffrm = 1;
							} else {
								$diffrm = 0;
							}
						}

						$row['licor'] = $diffrm;

						$rt[] = $row;
					}
				}

				// Actualiza la NE
				if (count($ids_scst) == 1) {
					if (count($rt) == 0) {
						$mSQL = 'UPDATE scst SET factura=' . $this->db->escape($factura) . ' WHERE id=' . reset($ids_scst);
						$this->db->query($mSQL);
					}
				}
			}
			// Elimina si no tiene nada
			if (count($rt) > 0) {
				// Si estan activados los bultos
				$cbulto = $this->datasis->traevalor('SCSTBULTO', 'Colocal S para que asuma que TODAS las compras son por bulto');
				if ($cbulto == 'S') {
					$i = 0;
					foreach ($rt as $val) {
						$dbcodigo = $this->db->escape($val['codigo']);
						$fracci = $this->datasis->dameval('SELECT fracci FROM sinv WHERE codigo=' . $dbcodigo);
						if ($fracci > 1) {
							$rt[$i]['cantidad'] = intval($val['cantidad'] / $fracci);
							$rt[$i]['ultimo']   = $val['ultimo'] * $fracci;
							$rt[$i]['pond']     = $val['pond'] * $fracci;
						}
						$i++;
					}
				}
				echo json_encode($rt);
			} else {
				echo json_encode(null);
			}
		} else {
			echo json_encode(null);
		}
	}


	function rifrep($tipo='C'){
		$rifci  = $this->input->post('rifci');
		$codigo = trim($this->input->post('codigo'));
		$rt    = array('rt'=>false,'msj'=>'');

		if($rifci!==false){

			$rifci   = strtoupper(str_replace(array('-',' ','.'),'',$rifci));
			$dbrifci = $this->db->escape($rifci);

			if($tipo=='C'){
				$mSQL="SELECT nombre FROM scli WHERE rifci=${dbrifci}";
				if(!empty($codigo)){
					$mSQL.=" AND cliente<>".$this->db->escape($codigo);
				}
			}else{
				$mSQL="SELECT nombre FROM sprv WHERE rif=${dbrifci}";
				if(!empty($codigo)){
					$mSQL.=" AND proveed<>".$this->db->escape($codigo);
				}
			}

			$query = $this->db->query($mSQL);

			if($query->num_rows() > 0){
				$rt['rt'] = true;
				$rt['msj'] = '<b>Ya existen registros con el mismo rif o c&eacute;dula:</b> <ul>';
				foreach ($query->result() as $row){
					$rt['msj'] .= '<li>'.htmlspecialchars($this->en_utf8($row->nombre)).'</li>';
				}
				$rt['msj'] .= '</ul> Puede estar repitiendo el registro';
			}
		}
		echo json_encode($rt);
	}

	function en_utf8($str){
		return (preg_match('//u', $str))? $str : utf8_encode($str);
		//if($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1'){
		//	return utf8_encode($str);
		//}else{
		//	return $str;
		//}
	}

	function get_municipio(){
		$entidad = $this->input->post('estado');
		echo "<option value=''>Seleccione un Municipio ($entidad)</option>";
		if(!empty($entidad)){
			$mSQL = $this->db->query("SELECT codigo, municipio FROM municipios WHERE entidad=$entidad ORDER BY municipio");
			if($mSQL){
				foreach($mSQL->result() AS $fila ){
					echo "<option value='".$fila->codigo."'>".$fila->municipio."</option>";
				}
			}
		}
	}

	function traemunicipio(){
		$entidad = $this->input->post('estado');
		echo "<option value=''>Seleccione un Municipio ($entidad)</option>";
		if(!empty($entidad)){
			$mSQL = $this->db->query("SELECT id, municipio FROM municipios WHERE entidad=$entidad ORDER BY municipio");
			if($mSQL){
				foreach($mSQL->result() AS $fila ){
					echo "<option value='".$fila->id."'>".$fila->municipio."</option>";
				}
			}
		}
	}



	function get_parroquia(){
		$entidad   = $this->input->post('entidad');
		$municipio = $this->input->post('municipio');
		if(!empty($municipio) && !empty($entidad)){
			$mSQL=$this->db->query("SELECT codigo, parroquia FROM parroquias WHERE entidad=$entidad AND municipio=$municipio ORDER BY parroquia");
			if($mSQL){
				echo "<option value=''>Seleccione una Parroquia</option>";
				foreach($mSQL->result() AS $fila ){
					echo "<option value='".$fila->codigo."'>".$fila->parroquia."</option>";
				}
			}
		}else{
			echo "<option value=''>Seleccione un Municipio primero</option>";
		}
	}

	function get_evento(){
		$campana = $this->input->post('campana');
		if(!empty($campana)){
			$mSQL=$this->db->query("SELECT id, nombre FROM proevent WHERE campana=$campana ORDER BY nombre");
			if($mSQL){
				echo "<option value=''>Seleccione un Evento</option>";
				foreach($mSQL->result() AS $fila ){
					echo "<option value='".$fila->id."'>".$fila->nombre."</option>";
				}
			}
		}else{
			echo "<option value=''>Seleccione una Campa&acute;a primero</option>";
		}
	}


	function get_aplica( $term = ''){
		if ( $term == '') $term   = $this->input->post('term');
		$salida = '';
		if(!empty($term)){
			$mSQL = $this->db->query("SELECT id, aplica FROM sinvapli WHERE aplica LIKE '%${term}%' ORDER BY aplica");
			if($mSQL){
				$salida .= "[";
				$i = 0;
				foreach( $mSQL->result() AS $fila ){
					if ( $i > 0 ) $salida .= ',';
					$salida .= '{"id":"'.$i.'","name":"'.$fila->aplica.'","value":"'.$fila->aplica.'"}';
					$i++;
				}
				echo $salida.']';
			}
		}else{
			echo "[]";
		}
	}

	function get_area(){
		$term   = $this->input->post('term');
		$salida = '';
		if(!empty($term)){
			$mSQL = $this->db->query("SELECT id, area FROM sinvarea WHERE area LIKE '%${term}%' ORDER BY area");
			if($mSQL){
				$salida .= "[";
				$i = 0;
				foreach( $mSQL->result() AS $fila ){
					if ( $i > 0 ) $salida .= ',';
					$salida .= '{"id":"'.$fila->area.'","label":"'.$fila->area.'","value":"'.$fila->area.'"}';
					$i++;
				}
				echo $salida.']';
			}
		}else{
			echo '[]';
		}
	}


	function buscagser(){
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		$data = '[]';
		if($mid !== false){
			if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
				$mid=str_replace($comodin,'%',$mid);
			}
			$qdb  = $this->db->escape('%'.$mid.'%');

			$retArray = $retorno = array();
			$mSQL="SELECT a.id, a.tipo_doc,a.serie, a.fecha, a.totbruto AS totalg, a.totpre AS totals, a.nfiscal,b.nombre
				FROM gser AS a
				JOIN sprv AS b ON a.proveed=b.proveed
				WHERE a.tipo_doc='FC' AND a.serie LIKE ${qdb}
				ORDER BY fecha DESC
				LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result_array() as  $row){
					$retArray['label']   = $row['tipo_doc'].$row['serie'].' '.$this->en_utf8($row['nombre']).' '.$this->_datehuman($row['fecha']).' '.($row['totalg']);
					$retArray['value']   = trim($row['serie']);
					$retArray['nfiscal'] = trim($row['nfiscal']);
					$retArray['fecha']   = $this->_datehuman($row['fecha']);
					$retArray['totals']  = floatval($row['totals']);
					$retArray['totalg']  = floatval($row['totalg']);
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['id']      = intval($row['id']);

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}


	function get_asislista(){
		$campana = $this->input->post('campana');
		$evento  = $this->input->post('evento');
		$dbcampana = $this->db->escape($campana);
		$dbevento  = $this->db->escape($evento );
		if( $campana>0 && $evento > 0 ){
			$mSQL=$this->db->query("SELECT * FROM proasiste WHERE campana=${dbcampana} AND evento=${dbevento} ORDER BY id DESC");
			if($mSQL){
				echo "<table width='100%'>";
				foreach($mSQL->result() as $fila ){
					echo '<tr><td>'.$fila->cedula.'</td><td>'.$fila->nombre.'</td><td>'.$fila->telefono.'</td></tr>';
				}
			}
		}else{
			echo '</table>';
		}
	}


	//******************************************************************
	//   Mostrar Estadistica
	//
	function codesta($mCOD = '', $mPROV=''){
		$mRET  = $mVSEMA = $mVMES = $mV3MES = $mV6MES = $mFRACCI = 0;
		$mSQL  = $mALTERNO = $salida = '';
		$orden = $this->input->post('orden');
		if(empty($mCOD)) $mCOD = $this->input->post('mCOD');
		if(empty($mPROV)) $mPROV = $this->input->post('mPROV');

		$mCODIGO = $this->db->escape($mCOD);

		$rrow= $this->datasis->damerow("SELECT a.fracci,a.exmin,a.exmax,a.exord,a.exdes,a.alterno,a.id,a.clase,b.descrip AS cdescrip,a.tipo,a.precio1,round(a.preciod1,2) as preciod1 FROM sinv AS a LEFT JOIN sinvclase AS b ON a.clase=b.codigo WHERE a.codigo=${mCODIGO} AND MID(a.tipo,1,1)<>'S'");
		if(!empty($rrow)){
			$mFRACCI  = $rrow['fracci'];
			$mPEDIDO  = $rrow['exord'];
			$mALTERNO = $rrow['alterno'];
			$mPRECIO1 = $rrow['precio1'];
			$mPRECIOD1 = $rrow['preciod1'];
			$id       = intval($rrow['id']);
		}else{
			return false;
		}

		if($this->db->table_exists('scststatis')){
			$meses   = 6;
			$mktimh  = mktime(0, 0, 0, date('n')-1);
			$mktimd  = mktime(0, 0, 0, date('n')-($meses));
			$mddesde = date('Ym',$mktimd);
			$mdhasta = date('Ym',$mktimh);

			$mSQL="SELECT
				AVG(vendido) AS prom
			FROM scststatis
			WHERE id_sinv=${id} AND (comprado>0 OR existen>0) AND mes BETWEEN ${mddesde} AND ${mdhasta}";
			$prom = floatval($this->datasis->dameval($mSQL));
		}else{
			$prom = 0;
		}

		$rrow['exmin'] = round($rrow['exmin'] ,2);
		$rrow['exmax'] = round($rrow['exmax'] ,2);
		$rrow['exdes'] = round($rrow['exdes'] ,2);

		// Busca codigo de proveedor
		if(!empty($mPROV)){
			$mPROVEED = $this->db->escape($mPROV);
			$codp = $this->datasis->dameval('SELECT codigop FROM sinvprov WHERE codigo='.$mCODIGO.' AND proveed='.$mPROVEED);
			$salida .= "Cod.Prov.: <b id='_codprv' data-id='${id}'>${codp}</b><br>";
		}

		if(!empty($mALTERNO)){
			$salida .= "Alt.: <b id='_alterno' data-id='${id}'>${mALTERNO}</b><br>";
		}

		if(!empty($rrow['clase'])){
			$salida .= "Clase: $rrow[clase] <b>$rrow[cdescrip]</b>";
		}

		$salida .= "<table style='width:100%;'>";
		$salida .= "<tr><td>M&iacute;n.</td><td align='right' style='font-weight: bold;'>$rrow[exmin]</td><td>M&aacute;x.</td><td align='right' style='font-weight: bold;'>$rrow[exmax]</td></tr>";
		$salida .= "<tr><td>P.Cliente</td><td align='right' style='font-weight: bold;'> $rrow[exdes]</td><td>UxCaja</td><td align='right' style='font-weight: bold;'>${mFRACCI}</td></tr>";
		$salida .= "<tr><td>Ultimo.Precio</td><td align='right' style='font-weight: bold;'>$mPRECIO1</td></tr>";
		$salida .= "</table>";

		$costo = 0;
		$mSQL  = "
		SELECT MID(CONCAT(TRIM(a.proveed),' - ',b.nombre),1,20) proveedor, a.fecha, a.cantidad, a.costo, TRIM(a.proveed) AS proveed
		FROM itscst AS a
		JOIN sprv   AS b ON a.proveed=b.proveed
		JOIN scst   AS c ON a.control=c.control
		WHERE a.codigo=${mCODIGO} AND c.actuali>=c.fecha ORDER BY a.fecha DESC LIMIT 3";
		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			$proveed='';
			$salida .= "<table id='ucompra' style='border-collapse:collapse;padding:0px;width:100%;' >\n";
			$salida .= "<thead style='background:#FFFF00;border-bottom: 1px solid black;'>\n";
			$salida .= "\t<tr>\n";
			$salida .= "<th colspan='4'>&Uacute;ltimas compras</th>\n";
			$salida .= "\t</tr><tr>\n";
			$salida .= "<th>Fecha</th>\n";
			$salida .= "<th>Cant.</th>\n";
			$salida .= "<th>Costo</th>\n";
			$salida .= "\t</tr>\n";
			$salida .= "</thead>\n";
			$salida .= "<tbody>\n";
			foreach( $query->result() as  $row ){
				if($costo<=0) $costo= floatval($row->costo);

				if($proveed!=$row->proveed){
					$salida .= "<tr style='background:#DFDFDF;'>\n";
					$salida .= "<td align='center' colspan='3'  style='font-size:0.8em'>".$row->proveedor."</td>\n";
					$salida .= "</tr>";
					$proveed = $row->proveed;
				}

				$salida .= "<tr style='background:#FFFFFF;border-bottom: 1px solid black;'>\n";
				$salida .= "<td align='left'  >".$row->fecha."</td>\n";
				$salida .= "<td align='center'>".round($row->cantidad)."</td>\n";
				$salida .= "<td align='right' >".$row->costo."</td>\n";
				$salida .= "</tr>\n";
			}
			$salida .= "</tbody>\n";
			$salida .= "</table>\n";
		}

		$mSQL   = "
		SELECT SUM(cantidad)
		FROM costos
		WHERE origen='3I' AND codigo=${mCODIGO} AND fecha >= ADDDATE(CURDATE(),-365)";
		$mV6MES = $this->datasis->dameval($mSQL)/2;

		$mSQL   = "
		SELECT SUM(cantidad)
		FROM costos
		WHERE origen='3I' AND codigo=${mCODIGO} AND fecha >= ADDDATE(CURDATE(),-180)";
		$mV3MES = $this->datasis->dameval($mSQL)/2;

		$mSQL   = "
		SELECT SUM(cantidad)
		FROM costos
		WHERE origen='3I' AND codigo=${mCODIGO} AND fecha >=ADDDATE(CURDATE(),-90)";
		$mVMES  = $this->datasis->dameval($mSQL)/3;

		$mSQL   = "
		SELECT SUM(cantidad)
		FROM costos
		WHERE origen='3I' AND codigo=${mCODIGO} AND fecha >= ADDDATE(CURDATE(),-60)";
		$mVSEMA = $this->datasis->dameval($mSQL)/8;

		/*$salida .= "<table style='background:#FFBF00;border: 1px solid black;width:100%;'>";
		$salida .= "<tr><td>Venta por Semana</td><td align='right'>".round($mVSEMA,2)."</td></tr>";
		$salida .= "<tr><td>Venta por Mes    </td><td align='right'>".round($mVMES,2)."</td></tr>";
		$salida .= "<tr><td>Venta por 3 Meses</td><td align='right'>".round($mV3MES,2)."</td></tr>";
		$salida .= "<tr><td>Venta por 6 Meses</td><td align='right'>".round($mV6MES,2)."</td></tr>";
		$salida .= "</tabla>";*/

		$mSQL = "
		SELECT COALESCE((SUM(cana) / 3), 0) AS promedio
		FROM sfacnte
		WHERE fecha BETWEEN
		    IF(MONTH(ADDDATE(CURDATE(), INTERVAL -3 MONTH)) = 2,
		        IF(DAYOFMONTH(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH))) = 28, ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH)), INTERVAL -27 DAY), ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH)), INTERVAL -28 DAY)),
		        IF(DAYOFMONTH(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH))) = 30, ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH)), INTERVAL -29 DAY), ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH)), INTERVAL -30 DAY))) AND
		        LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH))
		    AND codigo = ${mCODIGO};
		";
		$promedioUltimos3Mes = $this->datasis->dameval($mSQL);

		$mSQL = "
		SELECT COALESCE(SUM(cana), 0) AS cantidad
		FROM sfacnte
		WHERE fecha BETWEEN IF(MONTH(CURDATE()) = 2,
		    IF(DAYOFMONTH(LAST_DAY(CURDATE())) = 28, ADDDATE(LAST_DAY(CURDATE()), INTERVAL -27 DAY), ADDDATE(LAST_DAY(CURDATE()), INTERVAL -28 DAY)),
		    IF(DAYOFMONTH(LAST_DAY(CURDATE())) = 30, ADDDATE(LAST_DAY(CURDATE()), INTERVAL -29 DAY), ADDDATE(LAST_DAY(CURDATE()), INTERVAL -30 DAY))) AND
		    LAST_DAY(CURDATE())
		    AND codigo = ${mCODIGO};
		";
		$ventaMesActual = $this->datasis->dameval($mSQL);

		$mSQL = "
		SELECT COALESCE(SUM(cana), 0) AS cantidad
		FROM sfacnte
		WHERE fecha BETWEEN
		    IF(MONTH(ADDDATE(CURDATE(), INTERVAL -1 MONTH)) = 2,
		        IF(DAYOFMONTH(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH))) = 28, ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH)), INTERVAL -27 DAY), ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH)), INTERVAL -28 DAY)),
		        IF(DAYOFMONTH(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH))) = 30, ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH)), INTERVAL -29 DAY), ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH)), INTERVAL -30 DAY))) AND
		        LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH))
		    AND codigo = ${mCODIGO};
		";
		$ventaMesAnterior = $this->datasis->dameval($mSQL);

		$mSQL = "
		SELECT DATE_FORMAT(fecha, '%d-%m-%Y')
		FROM sfacnte
		WHERE codigo = ${mCODIGO}
		ORDER BY fecha DESC
		LIMIT 1;
		";
		$ventaUltimaFecha =  $this->datasis->dameval($mSQL);

		$mSQL= "
		SELECT Promedio6 FROM rotacionsino WHERE codigo=${mCODIGO};
		";
		$promedioseismeses =  $this->datasis->dameval($mSQL);

		$salida .= "<table style='background:#FFBF00;border: 1px solid black;width:100%;'>";
		$salida .= "<tr><td style='font-weight: bold;'>Promedio 6 meses</td><td align='right'>".round($promedioseismeses,2)."</td></tr>";
		$salida .= "<tr><td style='font-weight: bold;'>Promedio 3 meses</td><td align='right'>".round($promedioUltimos3Mes,2)."</td></tr>";
		$salida .= "<tr><td style='font-weight: bold;'>Mes Anterior  </td><td align='right'>".round($ventaMesAnterior,2)."</td></tr>";
		$salida .= "<tr><td style='font-weight: bold;'>Mes Actual</td><td align='right'>".round($ventaMesActual,2)."</td></tr>";
		$salida .= "<tr><td style='font-weight: bold;'>Fecha Ultima Venta</td><td align='right'>".$ventaUltimaFecha."</td></tr>";
		$salida .= "</tabla>";

		$existen=0;
		$mSQL = "SELECT alma, existen FROM itsinv WHERE existen<>0 AND  codigo=${mCODIGO}";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= "<table id='texiste' style='border-collapse:collapse;padding:0px;width:100%;' >\n";
			$salida .= "<thead style='background:#CFCFCF;border-bottom: 1px solid black;'>\n";
			$salida .= "\t<tr>\n";
			$salida .= "<th>Almac&eacute;n</th>\n";
			$salida .= "<th>Existencia</th>\n";
			$salida .= "\t</tr>\n";
			$salida .= "</thead>\n";
			$salida .= "<tbody>\n";
			foreach( $query->result() as  $row ){
				$cana = floatval($row->existen);
				$existen += $cana;
				$salida .= "\t<tr style='background:#EFEFEF;'>\n";
				$salida .= "<td align='center'>".$row->alma."   </td>\n";
				$salida .= "<td align='right' >".$row->existen."</td>\n";
				$salida .= "\t</tr>\n";
			}
			$salida .= "</tbody>\n";
			$salida .= "<tfoot style='background:#AAAAAA;'><tr><td>Total</td><td  align='right'><b>${existen}</b></td></tr></tfoot>\n";
			$salida .= "</table>\n";
		}else{
			$salida .='<b>Sin existencia</b>';
		}

		$mSQL = "SELECT DATE_FORMAT(b.fecha,'%d/%c/%Y') fecha, b.numero, b.status, b.proveed, cantidad-recibido saldo FROM itordc a JOIN ordc b ON a.numero=b.numero AND a.codigo=${mCODIGO} AND b.status IN ('PE','BA') ";
		if($orden!==false){
			$mSQL .= ' WHERE  b.numero<> '.$this->db->escape($orden);
		}
		$mSQL .= " ORDER BY a.numero DESC LIMIT 2";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$salida .= "<table id='texiste' style='border-collapse:collapse;padding:0px;width:100%;background:#74DF00;' >\n";
			$salida .= "<thead style='background:#CFCFCF;border-bottom: 1px solid black;'>\n";
			$salida .= "\t<tr>\n";
			$salida .= "<th colspan='4'>TOTAL ORDENADO  ".$mPEDIDO."</th>\n";
			$salida .= "\t</tr><tr>\n";
			$salida .= "<th>Prov</th>\n";
			$salida .= "<th>Fecha</th>\n";
			$salida .= "<th>Cant.</th>\n";
			$salida .= "\t</tr>\n";
			$salida .= "</thead>\n";
			$salida .= "<tbody>\n";
			foreach( $query->result() as  $row ){
				$salida .= "\t<tr style='background:#EFEFEF;'>\n";
				$salida .= "<td align='center'>".$row->proveed."</td>\n";
				$salida .= "<td align='right' >".$row->fecha."</td>\n";
				$salida .= "<td align='right' >".$row->saldo."</td>\n";
				$salida .= "\t</tr>\n";
			}
			$salida .= "</tbody>\n";
			$salida .= "</table>\n";
		}

		if($prom>0){
			$desp = 30*$existen/$prom;
			$pend = 30/$prom;
			$prop = "data-desp='${desp}' data-pend='${pend}'";
		}else{
			$prop = '';
		}

		$salida = "C&oacute;d.: <b id='_codesta' data-costo='${costo}' data-id='${id}' ${prop}>${mCOD}</b><br>".$salida;

		$canaf = intval($this->datasis->dameval("SELECT COUNT(*) AS v FROM sinvfot WHERE codigo=${mCODIGO}"));
		if($canaf>0 ){
			$fotourl = site_url('inventario/fotos/thumbnail/'.$id);
			$salida .= "<img src='${fotourl}' width='140' alt='Cargando...'>";
		}

		echo $salida;
	}


	//******************************************************************
	//Busca las facturas a repartir
	function buscacobrep(){
		$mid  = intval($this->input->post('id'));

		$data = '[]';
		if($mid >= 0){

			$dbmid = $this->db->escape($mid);
			$retArray = $retorno = array();

			$mSQL="SELECT a.id, a.numero, a.tipo_doc AS tipo, a.fecha,
				c.monto-c.abonos AS monto,b.nombre, a.repcob, a.cod_cli AS cliente
			FROM sfac AS a
			JOIN scli AS b ON a.cod_cli=b.cliente
			JOIN smov AS c ON a.numero=c.numero AND a.transac=c.transac
			WHERE reparto=${mid} AND c.monto-c.abonos>0 AND a.tipo_doc='F'
			ORDER BY numero";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$objdate = date_create($row['fecha']);

					$retArray['id']      = $row['id'];
					$retArray['numero']  = $row['numero'];
					$retArray['tipo']    = $row['tipo'];
					$retArray['fecha']   = $objdate->format('d/m/Y');
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['monto']   = $row['monto'];
					$retArray['repcob']  = trim($row['repcob']);
					$retArray['cliente'] = trim($row['cliente']);

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
	}

	function flotastatus(){
		$id   = intval($this->input->post('id_flota'));
		$data = array('sta'=>0, 'nota'=>'');
		if($id > 0){
			if($this->db->table_exists('itflota')){
				$factork=0.9; //Factor del kilometraje
				$factord=5;   //Factor de dias
				$ser = array();
				$hoy = date('Ymd');
				$mSQL= "SELECT
					b.descrip
				FROM flota   AS a
				JOIN itflota AS b ON a.id=b.id_flota
				WHERE id_flota=${id} AND b.brevision='S' AND b.id_itflota=0 AND a.kestimado>0 AND
					(IF(COALESCE(b.kilorev,0)>0,a.kestimado>=((b.kilorev*${factork})+b.kilometraje),0) OR IF(b.revision>'0000-00-00',${hoy}>=(b.revision + INTERVAL ${factord} DAY),0))
				GROUP BY b.descrip";
				$query = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					$data['sta'] = 1;
					foreach($query->result() as $row){
						$ser[] = $this->en_utf8(ucwords(mb_strtolower($row->descrip)));
					}
				}
				$data['nota'] = implode(',',$ser);
			}
		}
		echo json_encode($data);
	}

	function dummy(){
		echo 'Por favor espere mientras es redireccionado.';
	}

	####################################################################
	# DE ACA EN ADELANTE FUNCIONES REALIZADAS POR CARLOS PIÑA          #
	####################################################################

	//**************************************************************
	// BUSCA LOS PRODUCTOS ENTRADA PRODUCCION
	//
	function buscasinventrada_prodc(){
		$data 		= array();
		$retArray 	= array();
		$retorno 	= array();
		$sale 		= '[]';
		$num  		= $this->input->post('q');
		$qdb		= $this->db->escape('%'.$num.'%');
		$esta  		= $this->input->post('estacion');
		$dbesta		= $this->db->escape($esta);
		$tp			=$this->input->post('tp');

		if($esta ==='07' && $tp ==='TERM'){
			$mSQL = "SELECT a.codigo,a.descrip,b.unidad
			FROM prodp AS a
			JOIN sinv AS b ON a.codigo=b.codigo
			JOIN itprodp AS c ON a.codigo=c.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A') AND a.codigo NOT IN('EMP500G','EMP250NE','EMP250G','EMP1KG') AND c.estacion=${dbesta}
			ORDER BY a.codigo DESC";
		}
		if($esta =='08'&& $tp ==='TERM'){
			$mSQL = "SELECT a.codigo,a.descrip,b.unidad
			FROM prodp AS a
			JOIN sinv AS b ON a.codigo=b.codigo
			JOIN itprodp AS c ON a.codigo=c.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('E','A') AND a.codigo NOT IN('CG1/5K','CM250/5','CM500/5K') AND c.estacion=${dbesta}
			ORDER BY a.codigo DESC";
		}else{

			$mSQL = "SELECT a.codigo,a.descrip,b.unidad
			FROM prodp AS a
			JOIN sinv AS b ON a.codigo=b.codigo
			JOIN itprodp AS c ON a.codigo=c.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('E','A') AND c.estacion=${dbesta}
			ORDER BY a.codigo DESC";
		}

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			foreach( $query->result_array() as  $row ) {
				$retArray['value']  	= trim($row['codigo']);
				$retArray['label']  	= 'Codigo: '.$row['codigo'].' Descrip.: '.$this->en_utf8(trim($row['descrip']));
				$retArray['descrip'] 	= trim($row['descrip']);
				$retArray['unidad'] 	= trim($row['unidad']);

				array_push($retorno, $retArray);
			}
		}

		if(count($retorno)>0)$sale = json_encode($retorno);

		echo $sale;
		return true;
	}

	function buscasinventrada_prodc_old(){
		$data 		= array();
		$retArray 	= array();
		$retorno 	= array();
		$sale 		= '[]';
		$num  		= $this->input->post('q');
		$qdb		= $this->db->escape('%'.$num.'%');
		$esta  		= $this->input->post('estacion');
		$dbesta		= $this->db->escape($esta);

		$mSQL = "SELECT a.codigo,a.descrip,b.unidad
		FROM prodp AS a
		JOIN sinv AS b ON a.codigo=b.codigo
		JOIN itprodp AS c ON a.codigo=c.producto
		WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
		AND a.tipo IN ('E','A') AND c.estacion=${dbesta}
		ORDER BY a.codigo DESC";

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			foreach( $query->result_array() as  $row ) {
				$retArray['value']  	= trim($row['codigo']);
				$retArray['label']  	= 'Codigo: '.$row['codigo'].' Descrip.: '.$this->en_utf8(trim($row['descrip']));
				$retArray['descrip'] 	= trim($row['descrip']);
				$retArray['unidad'] 	= trim($row['unidad']);

				array_push($retorno, $retArray);
			}
		}

		if(count($retorno)>0)$sale = json_encode($retorno);

		echo $sale;
		return true;
	}

	//**************************************************************
	// BUSCA LOS ENCARGADOS PARA PRODUCCION
	//
	function buscaencargados_prodc(){
		$data 		= array();
		$retArray 	= array();
		$retorno 	= array();
		$sale 		= '[]';
		$num  		= $this->input->post('q');
		$qdb		= $this->db->escape('%'.$num.'%');

		$mSQL = "SELECT codigo,nombre
		FROM estajefe
		WHERE (codigo LIKE ${qdb} OR nombre LIKE ${qdb})
		ORDER BY codigo DESC";

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			foreach( $query->result_array() as  $row ) {
				$retArray['value']  	= trim($row['codigo']);
				$retArray['label']  	= 'Codigo: '.$row['codigo'].' Nombre: '.$this->en_utf8(trim($row['nombre']));
				$retArray['descrip'] 	= trim($row['nombre']);

				array_push($retorno, $retArray);
			}
		}

		if(count($retorno)>0)$sale = json_encode($retorno);

		echo $sale;
		return true;

	}

	//**************************************************************
	// BUSCA LOS PRODUCTOS PARA PRODUCCION
	//
	function buscasinv_prodc(){
		$data 		= array();
		$retArray 	= array();
		$retorno 	= array();
		$sale 		= '[]';
		$num  		= $this->input->post('q');
		$qdb		= $this->db->escape('%'.$num.'%');
		$esta  		= $this->input->post('estacion');
		$dbesta		= $this->db->escape($esta);
		$tp			=$this->input->post('tp');

		//ZARANDA
		if($esta=='01'){

			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('S')
			ORDER BY codigo DESC";

			/*
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('S','A')
			AND b.estacion='04'
			ORDER BY codigo DESC";*/
		}
		//SELECCION1
		if($esta=='02'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion='01'
			ORDER BY codigo DESC";
		}
		//TUESTE
		if($esta=='03'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion='02'
			ORDER BY codigo DESC";
		}
		//ZARANDA2
		if($esta=='04'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion='03'
			ORDER BY codigo DESC";
		}
		//SELECCION2
		if($esta=='05'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion='04'
			ORDER BY codigo DESC";
		}
		//MOLIDO
		if($esta=='06'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion='05'
			ORDER BY codigo DESC";
		}

		//EMPAQUETADO
		if($esta=='07' && $tp =='EMP'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			JOIN sinv AS c ON a.codigo=c.codigo
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			ORDER BY codigo DESC";
		}else if($esta=='07'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion IN ('06','05')
			ORDER BY codigo DESC";

		}
		//EMBALAJE
		if($esta=='08'&& $tp ==='BULTO'){
			// $mSQL = "SELECT a.codigo,a.descrip
			// FROM prodp AS a
			// JOIN itprodp AS b ON a.codigo=b.producto
			// JOIN sinv AS c ON a.codigo=c.codigo
			// WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			// AND a.tipo IN ('A') AND a.codigo NOT IN('EMP1KG','EMP250G','EMP250NE','EMP500G') AND b.estacion='06'
			// ORDER BY codigo DESC";
			$mSQL = "SELECT a.codigo,a.descrip
				FROM prodp AS a
				JOIN sinv AS b ON a.codigo=b.codigo
				JOIN itprodp AS c ON a.codigo=c.producto
				WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb}) AND
				a.tipo IN('A') AND a.codigo NOT IN('CG1/5K','CM250/5','CM500/5K') and c.estacion=07
				ORDER BY a.codigo DESC";
		}else if($esta=='08'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion='07'
			ORDER BY codigo DESC";
		}

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			foreach( $query->result_array() as  $row ) {
				$retArray['value']  	= trim($row['codigo']);
				$retArray['label']  	= 'Codigo: '.$row['codigo'].' Descrip.: '.$this->en_utf8(trim($row['descrip']));
				$retArray['descrip'] 	= trim($row['descrip']);

				array_push($retorno, $retArray);
			}
		}

		if(count($retorno)>0)$sale = json_encode($retorno);

		echo $sale;
		return true;

	}

	function buscasinv_prodc_old(){
		$data 		= array();
		$retArray 	= array();
		$retorno 	= array();
		$sale 		= '[]';
		$num  		= $this->input->post('q');
		$qdb		= $this->db->escape('%'.$num.'%');
		$esta  		= $this->input->post('estacion');
		$dbesta		= $this->db->escape($esta);

		if($esta=='01'){
			/*
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('S')
			ORDER BY codigo DESC";
			*/
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('S','A')
			AND b.estacion='04'
			ORDER BY codigo DESC";
		}

		if($esta=='02'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion='01'
			ORDER BY codigo DESC";
		}

		if($esta=='04' || $esta=='05'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion='03'
			ORDER BY codigo DESC";
		}

		if($esta=='03'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion='02'
			ORDER BY codigo DESC";
		}

		if($esta=='06'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion IN ('05','03')
			ORDER BY codigo DESC";
		}

		if($esta=='07'){
			$mSQL = "SELECT a.codigo,a.descrip
			FROM prodp AS a
			JOIN itprodp AS b ON a.codigo=b.producto
			WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb})
			AND a.tipo IN ('A')
			AND b.estacion='06'
			ORDER BY codigo DESC";
		}

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			foreach( $query->result_array() as  $row ) {
				$retArray['value']  	= trim($row['codigo']);
				$retArray['label']  	= 'Codigo: '.$row['codigo'].' Descrip.: '.$this->en_utf8(trim($row['descrip']));
				$retArray['descrip'] 	= trim($row['descrip']);

				array_push($retorno, $retArray);
			}
		}

		if(count($retorno)>0)$sale = json_encode($retorno);

		echo $sale;
		return true;

	}

	//**************************************************************
	// BUSCA LOS MAQUINARIA PARA PRODUCCION
	//
	function buscamaq_prodc(){
		$data 		= array();
		$retArray 	= array();
		$retorno 	= array();
		$sale 		= '[]';
		$num  		= $this->input->post('q');
		$qdb		= $this->db->escape('%'.$num.'%');

		$mSQL = "SELECT codigo,descrip
		FROM prodm
		WHERE (codigo LIKE ${qdb} OR descrip LIKE ${qdb})
		ORDER BY codigo DESC";

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			foreach( $query->result_array() as  $row ) {
				$retArray['value']  	= trim($row['codigo']);
				$retArray['label']  	= 'Codigo: '.$row['codigo'].' Descrip.: '.$this->en_utf8(trim($row['descrip']));
				$retArray['descrip'] 	= trim($row['descrip']);

				array_push($retorno, $retArray);
			}
		}

		if(count($retorno)>0)$sale = json_encode($retorno);

		echo $sale;
		return true;

	}

	//**************************************************************
	// BUSCA LOS INVENTARIO PARA SFAC
	//
	function buscasinv_dolar_sfac(){
		$recargo= $this->datasis->traevalor('ZONARECARGO','(S/N) Aplica recago en ventas');
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		$alma   = $this->input->post('alma');
		$codcli = $this->input->post('codcli');
		$vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
		$mcaub  = trim(strtoupper($this->datasis->traevalor('MULTICAUB','Permte la venta multialmacen en facturacion (s/N)')));

		if($alma=='--'){ //Extrae el almacen del usuario
			$alma=$this->secu->getalmacen();
			if(empty($alma)){
				$alma=false;
			}
		}

		if($mid == false) $mid = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		if($vnega=='N'){
			$wwad = ($mcaub=='S')? 'i.existen,':'';
			$wvnega=" AND  IF(MID(a.tipo,1,1) IN ('S','C'),1, ((COALESCE(e.existen,0)+COALESCE(g.existen,${wwad} 0))>0 OR (b.suplemen=${qba} OR a.barras=${qba}))) ";
		}elseif($vnega=='C'){
			$wwad = ($mcaub=='S')? 'i.existen,':'';
			$wvnega=" AND (IF(MID(a.tipo,1,1) IN ('S','C'),1, ((COALESCE(e.existen,0)+COALESCE(g.existen,${wwad} 0))>0 OR (b.suplemen=${qba} OR a.barras=${qba}))) OR a.vnega='S') ";
		}else{
			$wvnega='';
		}

		$data = '[]';

		if($mid !== false){

			$prefac = array();
			$sql="SELECT TRIM(codigoa) AS codigo, SUM(IF(tipoa='F',1,-1)*cana) AS cana FROM sitems WHERE MID(numa,1,1)='_' AND fecha=CURDATE() AND tipoa<>'X' GROUP BY codigoa";
			$query  = $this->db->query($sql);
			if($query->num_rows() > 0){
				foreach($query->result() as  $row){
					$prefac[$row->codigo]=floatval($row->cana);
				}
			}


			$vdescu=$this->datasis->traevalor('DESCUFIJO');
			if($vdescu=='S') $colnom='a.descufijo'; else $colnom='0';
			$sfacdolar=$this->datasis->traevalor('SFACDOLARIZADA','(S/N)Muestra modulo de facturacion con campos dolarizados');
			if($sfacdolar<>'S'){
				//******************************************************
				//Query para Bolivares
				//
				if($alma === false){
					//Vemos si aplica descuento solo promocional
					if($this->db->table_exists('sinvpromo')){
						$mSQL = "
						SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(a.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,a.clase ";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup AS c ON a.grupo=c.grupo
						LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
						LEFT JOIN sinv      AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
						LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
						ORDER BY a.descrip LIMIT ".$this->autolimit;
					}else{
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(a.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(f.lote,'') AS lote,
						COALESCE(f.vence,'') AS vence,
						COALESCE(f.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota, a.clase,";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup AS c ON a.grupo=c.grupo
						LEFT JOIN sinv AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
						LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
						ORDER BY a.descrip LIMIT ".$this->autolimit;
					}
				}else{
					$almadb  = $this->db->escape($alma);
					if($this->db->table_exists('sinvpromo')){
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(a.existen,0),e.existen) AS existen,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(h.lote,'') AS lote,
						COALESCE(h.vence,'') AS vence,
						COALESCE(h.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, COALESCE(i.existen,0) AS otalma, a.talicuota, a.clase,";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup      AS c ON a.grupo=c.grupo
						LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
						LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
						LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
						LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
						LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
						LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
						ORDER BY a.descrip LIMIT ".$this->autolimit;

					}else{
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(a.existen,0),e.existen) AS existen,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(h.lote,'') AS lote,
						COALESCE(h.vence,'') AS vence,
						COALESCE(h.precio,0) AS precio,
						IF(a.codigo='TPC',0,1) AS ordeni,
						a.maxven, a.minven, a.fracci,
						COALESCE(i.existen,0) AS otalma, a.talicuota, a.clase,";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup      AS c ON a.grupo=c.grupo
						LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
						LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
						LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
						LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
						LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
						ORDER BY ordeni,a.descrip LIMIT ".$this->autolimit;
					}
				}
				//
				//******************************************************
			}else{
				//******************************************************
				//Query para Dolares
				//
				$tasa	   = $this->datasis->tasadolar();
				$decimales = $this->datasis->decimalesdolar();
				if($alma === false){
					//Vemos si aplica descuento solo promocional
					if($this->db->table_exists('sinvpromo')){
						$mSQL = "
						SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(a.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,
						ROUND(IF(a.precio1=0,0,a.precio1/$tasa),$decimales) AS dolar,a.clase, ";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup AS c ON a.grupo=c.grupo
						LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
						LEFT JOIN sinv      AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
						LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
						ORDER BY a.descrip LIMIT ".$this->autolimit;
					}else{
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(a.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(f.lote,'') AS lote,
						COALESCE(f.vence,'') AS vence,
						COALESCE(f.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,
						ROUND(IF(a.precio1=0,0,a.precio1/$tasa),$decimales) AS dolar, a.clase,";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup AS c ON a.grupo=c.grupo
						LEFT JOIN sinv AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
						LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
						ORDER BY a.descrip LIMIT ".$this->autolimit;
					}
				}else{
					$almadb  = $this->db->escape($alma);
					if($this->db->table_exists('sinvpromo')){
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(a.existen,0),e.existen) AS existen,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(h.lote,'') AS lote,
						COALESCE(h.vence,'') AS vence,
						COALESCE(h.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, COALESCE(i.existen,0) AS otalma, a.talicuota,
						ROUND(IF(a.precio1=0,0,a.precio1/$tasa),$decimales) AS dolar,a.clase, ";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup      AS c ON a.grupo=c.grupo
						LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
						LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
						LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
						LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
						LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
						LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
						ORDER BY a.descrip LIMIT ".$this->autolimit;

					}else{
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(a.existen,0),e.existen) AS existen,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(h.lote,'') AS lote,
						COALESCE(h.vence,'') AS vence,
						COALESCE(h.precio,0) AS precio,
						IF(a.codigo='TPC',0,1) AS ordeni,
						a.maxven, a.minven, a.fracci,
						COALESCE(i.existen,0) AS otalma, a.talicuota,
						ROUND(IF(a.precio1=0,0,a.precio1/$tasa),$decimales) AS dolar,a.clase, ";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup      AS c ON a.grupo=c.grupo
						LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
						LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
						LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
						LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
						LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
						ORDER BY ordeni,a.descrip LIMIT ".$this->autolimit;
					}
				}
				//
				//******************************************************
			}
			//Fin del descuento promocional

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach($query->result_array() as  $row){
					$codigo = $row['codigo'];

					if($row['descufijo']>0){
						$descufijo=$row['descufijo']/100;
					}elseif($row['promo']>0){
						$descufijo=$row['promo']/100;
					}elseif($row['dgrupo']>0){
						$descufijo=$row['dgrupo']/100;
					}else{
						$descufijo = 0;
					}
					if($descufijo>1) $descufijo = 0;

					$retArray['label']     = '('.$row['codigo'].')'.$this->en_utf8($row['descrip']).' Bs.'.$row['precio1'].'  '.$row['existen'].'';
					$retArray['value']     = $this->en_utf8($row['codigo']);
					$retArray['codigo']    = $this->en_utf8($row['codigo']);
					$retArray['cana']      = $cana;
					$retArray['tipo']      = $row['tipo'];
					$retArray['peso']      = floatval($row['peso']);
					$retArray['ultimo']    = $row['ultimo'];
					$retArray['pond']      = $row['pond'];
					//$retArray['base1']     = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
					$retArray['base2']     = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']     = round($row['precio3']*100/(100+$row['iva']),2);
					if($recargo!='S'){
						$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
						$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
					}else{
						if(!empty($codcli)){
							$dbcodcli = $this->db->escape($codcli);
							//Obtiene la zona
							$zona = $this->datasis->dameval("SELECT zona FROM scli WHERE cliente=${dbcodcli}");
							if(empty($zona || is_null($zona))){
								$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
								$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
							}else{
								//Obtiene porcentajes de recargo
								$dbzona = $this->db->escape($zona);
								$recarg = $this->datasis->dameval("SELECT SUM(recargo+comivend) as recarg FROM zona WHERE codigo=${dbzona}");
								$recarg = floatval($recarg);
								if($recarg==0){
									$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
									$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
								}else{
									//Aplica recargo
									$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
									$totrec = floatval((($recarg+$valdol)/100)+$valdol);
									$retArray['base1'] = $totrec;
									$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
								}
							}
						}else{
							$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
							$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
						}
					}
					$retArray['descrip']   = $this->en_utf8($row['descrip']);
					$retArray['barras']    =  $this->en_utf8($row['barras']);
					//$retArray['descrip'] = wordwrap($row['descrip'], 25, '<br />');
					$retArray['iva']       = $row['iva'];
					$retArray['existen']   = (empty($row['existen']))? 0 : round($row['existen'],2);
					$retArray['marca']     =  $this->en_utf8(trim($row['marca']));
					$retArray['ubica']     =  $this->en_utf8(trim($row['ubica']));
					$retArray['unidad']    =  $this->en_utf8(trim($row['unidad']));
					$retArray['alterno']   =  $this->en_utf8(trim($row['alterno']));
					$retArray['id']        = intval($row['id']);
					$retArray['modides']   = strtoupper($row['modides']);
					$retArray['escala1']   = floatval($row['escala1']);
					$retArray['pescala1']  = floatval($row['pescala1']);
					$retArray['escala2']   = floatval($row['escala2']);
					$retArray['pescala2']  = floatval($row['pescala2']);
					$retArray['escala3']   = floatval($row['escala3']);
					$retArray['pescala3']  = floatval($row['pescala3']);
					$retArray['clave']     = trim($row['clave']);
					$retArray['bbarras']   = (intval($row['bbarras']))? 'S': 'N';
					$retArray['barra']     = (intval($row['bbarras']))? $row['barra']: '';
					$retArray['lote']      = trim($row['lote']);
					$retArray['vence']     = trim($row['vence']);
					$retArray['maxven']    = floatval($row['maxven']);
					$retArray['minven']    = floatval($row['minven']);
					$retArray['fracci']    = floatval($row['fracci']);
					$retArray['otalma']    = floatval($row['otalma']);
					$retArray['prefac']    = (isset($prefac[$codigo]))? floatval($prefac[$codigo]) : 0;
					$retArray['talicuota'] = trim($row['talicuota']);
					$retArray['cargo']     = trim($row['cargo']);
					$retArray['clase']     = trim($row['clase']);
					if($sfacdolar=='S'){
						$retArray['dolar'] = $row['dolar'];
					}

					if($row['precio']>0)
						$retArray['precio1'] = $row['precio'];
					else
						$retArray['precio1'] = $row['precio1'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//**************************************************************
	// BUSCA LOS INVENTARIO PARA SPRE
	//
	function buscasinv_dolar_spre(){
		$recargo= $this->datasis->traevalor('ZONARECARGO','(S/N) Aplica recago en ventas');
		$codcli = $this->input->post('codcli');
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		$alma   = $this->input->post('alma');
		$vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
		$mcaub  = trim(strtoupper($this->datasis->traevalor('MULTICAUB','Permte la venta multialmacen en facturacion (s/N)')));

		if($alma=='--'){ //Extrae el almacen del usuario
			$alma=$this->secu->getalmacen();
			if(empty($alma)){
				$alma=false;
			}
		}

		if($mid == false) $mid = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		if($vnega=='N'){
			$wwad = ($mcaub=='S')? 'i.existen,':'';
			$wvnega=" AND  IF(MID(a.tipo,1,1) IN ('S','C'),1, ((COALESCE(e.existen,0)+COALESCE(g.existen,${wwad} 0))>0 OR (b.suplemen=${qba} OR a.barras=${qba}))) ";
		}elseif($vnega=='C'){
			$wwad = ($mcaub=='S')? 'i.existen,':'';
			$wvnega=" AND (IF(MID(a.tipo,1,1) IN ('S','C'),1, ((COALESCE(e.existen,0)+COALESCE(g.existen,${wwad} 0))>0 OR (b.suplemen=${qba} OR a.barras=${qba}))) OR a.vnega='S') ";
		}else{
			$wvnega='';
		}

		$data = '[]';

		if($mid !== false){

			$prefac = array();
			$sql="SELECT TRIM(codigoa) AS codigo, SUM(IF(tipoa='F',1,-1)*cana) AS cana FROM sitems WHERE MID(numa,1,1)='_' AND fecha=CURDATE() AND tipoa<>'X' GROUP BY codigoa";
			$query  = $this->db->query($sql);
			if($query->num_rows() > 0){
				foreach($query->result() as  $row){
					$prefac[$row->codigo]=floatval($row->cana);
				}
			}


			$vdescu=$this->datasis->traevalor('DESCUFIJO');
			if($vdescu=='S') $colnom='a.descufijo'; else $colnom='0';
			$spredolar=$this->datasis->traevalor('SPREDOLARIZADO','(S/N)Muestra modulo de presupuestos con campos dolarizados');
			if($spredolar<>'S'){
				//******************************************************
				//Query para Bolivares
				//
				if($alma === false){
					//Vemos si aplica descuento solo promocional
					if($this->db->table_exists('sinvpromo')){
						$mSQL = "
						SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota, a.clase,";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup AS c ON a.grupo=c.grupo
						LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
						LEFT JOIN sinv      AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
						LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
						ORDER BY a.descrip LIMIT ".$this->autolimit;
					}else{
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(f.lote,'') AS lote,
						COALESCE(f.vence,'') AS vence,
						COALESCE(f.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,a.clase, ";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup AS c ON a.grupo=c.grupo
						LEFT JOIN sinv AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
						LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
						ORDER BY a.descrip LIMIT ".$this->autolimit;
					}
				}else{
					$almadb  = $this->db->escape($alma);
					if($this->db->table_exists('sinvpromo')){
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),e.existen) AS existen,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(h.lote,'') AS lote,
						COALESCE(h.vence,'') AS vence,
						COALESCE(h.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, COALESCE(i.existen,0) AS otalma, a.talicuota, a.clase,";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup      AS c ON a.grupo=c.grupo
						LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
						LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
						LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
						LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
						LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
						LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
						ORDER BY a.descrip LIMIT ".$this->autolimit;

					}else{
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),e.existen) AS existen,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(h.lote,'') AS lote,
						COALESCE(h.vence,'') AS vence,
						COALESCE(h.precio,0) AS precio,
						IF(a.codigo='TPC',0,1) AS ordeni,
						a.maxven, a.minven, a.fracci,
						COALESCE(i.existen,0) AS otalma, a.talicuota, a.clase,";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup      AS c ON a.grupo=c.grupo
						LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
						LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
						LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
						LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
						LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
						ORDER BY ordeni,a.descrip LIMIT ".$this->autolimit;
					}
				}
				//
				//******************************************************
			}else{
				//******************************************************
				//Query para Dolares
				//
				$tasa	   = $this->datasis->tasadolar();
				$decimales = $this->datasis->decimalesdolar();
				if($alma === false){
					//Vemos si aplica descuento solo promocional
					if($this->db->table_exists('sinvpromo')){
						$mSQL = "
						SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,
						ROUND(IF(a.precio1=0,0,a.precio1/$tasa),$decimales) AS dolar, a.clase,";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup AS c ON a.grupo=c.grupo
						LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
						LEFT JOIN sinv      AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
						LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
						ORDER BY a.descrip LIMIT ".$this->autolimit;
					}else{
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),a.existen) existen, a.marca, a.ubica,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(f.lote,'') AS lote,
						COALESCE(f.vence,'') AS vence,
						COALESCE(f.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, 0 AS otalma, a.talicuota,
						ROUND(IF(a.precio1=0,0,a.precio1/$tasa),$decimales) AS dolar, a.clase,";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup AS c ON a.grupo=c.grupo
						LEFT JOIN sinv AS g ON a.enlace=g.codigo AND a.tipo='Fraccion'
						LEFT JOIN lotesinv  AS f ON a.codigo=f.codigo AND f.existen > 0
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B'
						ORDER BY a.descrip LIMIT ".$this->autolimit;
					}
				}else{
					$almadb  = $this->db->escape($alma);
					if($this->db->table_exists('sinvpromo')){
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo,c.margen AS dgrupo,d.margen AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),e.existen) AS existen,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(h.lote,'') AS lote,
						COALESCE(h.vence,'') AS vence,
						COALESCE(h.precio,0) AS precio,
						a.maxven, a.minven, a.fracci, COALESCE(i.existen,0) AS otalma, a.talicuota,
						ROUND(IF(a.precio1=0,0,a.precio1/$tasa),$decimales) AS dolar,a.clase, ";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup      AS c ON a.grupo=c.grupo
						LEFT JOIN sinvpromo AS d ON a.codigo=d.codigo
						LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
						LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
						LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
						LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
						LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
						ORDER BY a.descrip LIMIT ".$this->autolimit;

					}else{
						$mSQL="
						SELECT DISTINCT TRIM(a.descrip) descrip, TRIM(a.codigo) codigo, a.marca, a.ubica, a.unidad, a.alterno,
						a.precio1,a.precio2,a.precio3,a.precio4, a.iva,a.existen,a.tipo,a.peso, a.ultimo, a.pond, a.barras, ${colnom} AS descufijo, c.margen AS dgrupo,0 AS promo, IF(a.tipo='Fraccion',COALESCE(g.existen,0),e.existen) AS existen,a.id,a.modides,
						a.escala1, a.pescala1, a.escala2, a.pescala2, a.escala3, a.pescala3,a.clave, ((b.suplemen=${qba} OR a.barras=${qba}) AND COALESCE(b.suplemen,'')<>a.codigo AND a.barras<>a.codigo) AS bbarras, IF(a.barras=${qba}, a.barras ,IF(b.suplemen=${qba},b.suplemen,'')) AS barra,
						COALESCE(h.lote,'') AS lote,
						COALESCE(h.vence,'') AS vence,
						COALESCE(h.precio,0) AS precio,
						IF(a.codigo='TPC',0,1) AS ordeni,
						a.maxven, a.minven, a.fracci,
						COALESCE(i.existen,0) AS otalma, a.talicuota,
						ROUND(IF(a.precio1=0,0,a.precio1/$tasa),$decimales) AS dolar,a.clase, ";
						$mCARGO = " '' cargo ";
						$hay = $this->datasis->dameval('SELECT count(*) FROM funciones WHERE nombre="easociado" AND modulo="SFAC" AND script!="" ');
						if ($hay == 1){
							$mCARGO = $this->datasis->dameval('SELECT script FROM funciones WHERE nombre="easociado" AND modulo="SFAC"').' ';
						}
						$mSQL .= $mCARGO."
						FROM sinv AS a
						LEFT JOIN barraspos AS b ON a.codigo=b.codigo
						LEFT JOIN grup      AS c ON a.grupo=c.grupo
						LEFT JOIN itsinv    AS e ON a.codigo=e.codigo AND e.alma=${almadb}
						LEFT JOIN sinv      AS f ON a.enlace=f.codigo AND a.tipo='Fraccion'
						LEFT JOIN itsinv    AS g ON f.codigo=g.codigo AND g.alma=${almadb}
						LEFT JOIN lotesinv  AS h ON a.codigo=h.codigo AND h.existen > 0
						LEFT JOIN (SELECT aa.codigo, SUM(aa.existen) AS existen FROM itsinv AS aa JOIN caub AS bb ON aa.alma=bb.ubica AND bb.tipo='S' AND aa.alma<> ${almadb} GROUP BY aa.codigo) AS i ON a.codigo=i.codigo
						WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE ${qdb} OR a.barras LIKE ${qdb} OR a.alterno LIKE ${qdb} OR b.suplemen=${qba}) AND a.activo='S' AND c.status <> 'B' ${wvnega}
						ORDER BY ordeni,a.descrip LIMIT ".$this->autoliinvertirmit;
					}
				}
				//
				//******************************************************
			}
			//Fin del descuento promocional

			$retArray = $retorno = array();
			$cana=1;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach($query->result_array() as  $row){
					$codigo = $row['codigo'];

					if($row['descufijo']>0){
						$descufijo=$row['descufijo']/100;
					}elseif($row['promo']>0){
						$descufijo=$row['promo']/100;
					}elseif($row['dgrupo']>0){
						$descufijo=$row['dgrupo']/100;
					}else{
						$descufijo = 0;
					}
					if($descufijo>1) $descufijo = 0;

					$retArray['label']     = '('.$row['codigo'].')'.$this->en_utf8($row['descrip']).' Bs.'.$row['precio1'].'  '.$row['existen'].'';
					$retArray['value']     = $this->en_utf8($row['codigo']);
					$retArray['codigo']    = $this->en_utf8($row['codigo']);
					$retArray['cana']      = $cana;
					$retArray['tipo']      = $row['tipo'];
					$retArray['peso']      = floatval($row['peso']);
					$retArray['ultimo']    = $row['ultimo'];
					$retArray['pond']      = $row['pond'];
					//$retArray['base1']     = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
					if($recargo!='S'){
						$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
						$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva'])),2);
					}else{
						if(!empty($codcli)){
							$dbcodcli = $this->db->escape($codcli);
							//Obtiene la zona
							$zona = $this->datasis->dameval("SELECT zona FROM scli WHERE cliente=${dbcodcli}");
							if(empty($zona || is_null($zona))){
								$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
								$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
							}else{
								//Obtiene porcentajes de recargo
								$dbzona = $this->db->escape($zona);
								$recarg = $this->datasis->dameval("SELECT SUM(recargo+comivend) as recarg FROM zona WHERE codigo=${dbzona}");
								$recarg = floatval($recarg);
								if($recarg==0){
									$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
									$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
								}else{
									//Aplica recargo
									$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
									$totrec = floatval((($recarg+$valdol)/100)+$valdol);
									$retArray['base1'] = $totrec;
									$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
								}
							}
						}else{
							$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
							$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva']))*(1-$descufijo),2);
						}
					}
					$retArray['base2']     = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']     = round($row['precio3']*100/(100+$row['iva']),2);
					//$retArray['base4']     = round($row['precio4']*100/(100+$row['iva']),2);
					$retArray['descrip']   = $this->en_utf8($row['descrip']);
					$retArray['barras']    =  $this->en_utf8($row['barras']);
					//$retArray['descrip'] = wordwrap($row['descrip'], 25, '<br />');
					$retArray['iva']       = $row['iva'];
					$retArray['existen']   = (empty($row['existen']))? 0 : round($row['existen'],2);
					$retArray['marca']     =  $this->en_utf8(trim($row['marca']));
					$retArray['ubica']     =  $this->en_utf8(trim($row['ubica']));
					$retArray['unidad']    =  $this->en_utf8(trim($row['unidad']));
					$retArray['alterno']   =  $this->en_utf8(trim($row['alterno']));
					$retArray['id']        = intval($row['id']);
					$retArray['modides']   = strtoupper($row['modides']);
					$retArray['escala1']   = floatval($row['escala1']);
					$retArray['pescala1']  = floatval($row['pescala1']);
					$retArray['escala2']   = floatval($row['escala2']);
					$retArray['pescala2']  = floatval($row['pescala2']);
					$retArray['escala3']   = floatval($row['escala3']);
					$retArray['pescala3']  = floatval($row['pescala3']);
					$retArray['clave']     = trim($row['clave']);
					$retArray['bbarras']   = (intval($row['bbarras']))? 'S': 'N';
					$retArray['barra']     = (intval($row['bbarras']))? $row['barra']: '';
					$retArray['lote']      = trim($row['lote']);
					$retArray['vence']     = trim($row['vence']);
					$retArray['maxven']    = floatval($row['maxven']);
					$retArray['minven']    = floatval($row['minven']);
					$retArray['fracci']    = floatval($row['fracci']);
					$retArray['otalma']    = floatval($row['otalma']);
					$retArray['prefac']    = (isset($prefac[$codigo]))? floatval($prefac[$codigo]) : 0;
					$retArray['talicuota'] = trim($row['talicuota']);
					$retArray['cargo']     = trim($row['cargo']);
					$retArray['clase']     = trim($row['clase']);
					if($spredolar=='S'){
						$retArray['dolar'] = $row['dolar'];
					}

					if($row['precio']>0)
						$retArray['precio1'] = $row['precio'];
					else
						$retArray['precio1'] = $row['precio1'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}

	//**************************************************************
	// BUSCA LOS INVENTARIO PARA SNTE
	//
	function buscasinv_dolar_snte($activo='S',$chneg='S'){
		$recargo= $this->datasis->traevalor('ZONARECARGO','(S/N) Aplica recago en ventas');
		$codcli = $this->input->post('codcli');
		$alma   = $this->input->post('alma');
		$dbalma = $this->db->escape($alma);

		$gasto  = $this->datasis->dameval("SELECT gasto FROM caub WHERE ubica=${dbalma}");

		if($activo=='S'){
			$activo=' AND a.activo=\'S\'';
		}else{
			$activo='';
		}

		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}

		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();

			if(empty($alma)){
				$mcana='a.existen';
				$mjoin='';
			}else{
				if($gasto<>'S'){
					$mcana='c.existen';
					$mjoin='LEFT JOIN itsinv AS c ON a.codigo=c.codigo AND c.alma='.$dbalma;
				}else{
					$mcana='a.existen';
					$mjoin='';
				}
			}

			if($chneg!='S'){
				$vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
				if($vnega=='N'){
					if($gasto<>'S'){
						$wvnega=" AND ${mcana}>0 ";
					}else{
						$wvnega='';
					}
				}else{
					//$wvnega='';
					$wvnega=" AND ${mcana}>0 ";
				}
			}else{
				$wvnega='';
			}

			$warti = " AND MID(a.tipo,1,1) IN ('A','F','C') ";
			if(trim(strtoupper($this->datasis->traevalor('SNTESERVICIOS','Entregar Servicios'))) == 'S' )
				$warti = "";
			$sntedolar=$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de notas de entrega con campos dolarizados');
			//**********************************************************
			//Query para Bolivares
			//
			if($sntedolar<>'S'){
			$mSQL="SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, TRIM(a.alterno) AS alterno, a.precio1,precio2,precio3,precio4, a.iva,${mcana},a.tipo,
				a.peso, if(a.formcal='S',a.standard,a.ultimo) ultimo, a.pond, a.fracci, COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio, a.standard, a.dolar
				,a.clase
				FROM sinv AS a
				LEFT JOIN barraspos AS b ON a.codigo=b.codigo
				${mjoin}
				LEFT JOIN lotesinv AS f ON a.codigo=f.codigo AND f.existen > 0 AND f.alma = ${dbalma}
				WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR b.suplemen=${qba} OR a.alterno LIKE ${qba})
					${activo} ${warti} ${wvnega}
				ORDER BY a.descrip LIMIT ".$this->autolimit;
			}
			//
			//**********************************************************

			//**********************************************************
			//Query para Dolares
			//
			if($sntedolar=='S'){
			$tasa	   = $this->datasis->tasadolar();
			$decimales = $this->datasis->decimalesdolar();
			$mSQL="SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, TRIM(a.alterno) AS alterno, a.precio1,precio2,precio3,precio4, a.iva,${mcana},a.tipo,
				a.peso, if(a.formcal='S',a.standard,a.ultimo) ultimo, a.pond, a.fracci, COALESCE(f.lote,'') AS lote, COALESCE(f.vence,'') AS vence, COALESCE(f.precio,0) AS precio, a.standard,
				ROUND(IF(a.precio1=0,0,a.precio1/$tasa),$decimales) AS dolar,a.clase
				FROM sinv AS a
				LEFT JOIN barraspos AS b ON a.codigo=b.codigo
				${mjoin}
				LEFT JOIN lotesinv AS f ON a.codigo=f.codigo AND f.existen > 0 AND f.alma = ${dbalma}
				WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR b.suplemen=${qba} OR a.alterno LIKE ${qba})
					${activo} ${warti} ${wvnega}
				ORDER BY a.descrip LIMIT ".$this->autolimit;
			}
			//
			//**********************************************************

			$cana=1;

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['label']   = '('.$this->en_utf8($row['codigo']).') '.$this->en_utf8($row['descrip']).' '.$row['precio1'].' Bs. - '.round($row['existen'],2);
					$retArray['value']   = $this->en_utf8($row['codigo']);
					$retArray['codigo']  = $this->en_utf8($row['codigo']);
					$retArray['alterno'] = $this->en_utf8($row['alterno']);
					$retArray['cana']    = $cana;
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = floatval($row['peso']);
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['existen'] = (empty($row['existen']))? 0 : round($row['existen'],2);
					//$retArray['base1']   = round($row['precio1']*100/(100+$row['iva']),2);
					if($recargo!='S'){
						$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
						$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva'])),2);
					}else{
						if(!empty($codcli)){
							$dbcodcli = $this->db->escape($codcli);
							//Obtiene la zona
							$zona = $this->datasis->dameval("SELECT zona FROM scli WHERE cliente=${dbcodcli}");
							if(empty($zona || is_null($zona))){
								$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
								$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva'])),2);
							}else{
								//Obtiene porcentajes de recargo
								$dbzona = $this->db->escape($zona);
								$recarg = $this->datasis->dameval("SELECT SUM(recargo+comivend) as recarg FROM zona WHERE codigo=${dbzona}");
								$recarg = floatval($recarg);
								if($recarg==0){
									$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
									$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva'])),2);
								}else{
									//Aplica recargo
									$valdol = floatval(round($row['precio4']*100/(100+$row['iva']),2));
									$totrec = floatval((($recarg+$valdol)/100)+$valdol);
									$retArray['base1'] = $totrec;
									$retArray['base4'] = round(($row['precio1']*100/(100+$row['iva'])),2);
								}
							}
						}else{
							$retArray['base4'] = round($row['precio4']*100/(100+$row['iva']),2);
							$retArray['base1'] = round(($row['precio1']*100/(100+$row['iva'])),2);
						}
					}
					$retArray['base2']   = round($row['precio2']*100/(100+$row['iva']),2);
					$retArray['base3']   = round($row['precio3']*100/(100+$row['iva']),2);
					//$retArray['base4']   = round($row['precio4']*100/(100+$row['iva']),2);
					$retArray['fracci']  = floatval($row['fracci']);
					$retArray['descrip'] = $this->en_utf8($row['descrip']);
					$retArray['iva']     = $row['iva'];
					$retArray['lote']    = $row['lote'];
					$retArray['flote']   = $row['vence'];
					$retArray['precio1'] = round($row['precio'],2);

					$retArray['standard']  = $row['standard'];
					$retArray['clase']  = $row['clase'];
					if($sntedolar=='S'){
						$retArray['dolar']     = $row['dolar'];
					}


					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}


    //Devuelve tipo de moneda en tarjeta ves
	function tarjetamoneda(){
	//Array paso json
	$data = array();

	//Valores
	$tipo = $this->input->post('tipo');

	//Ubica tipo de moneda
	$tarjeta = $this->datasis->damereg("SELECT moneda, coalesce(percepcion,0) percep FROM tarjeta WHERE tipo='$tipo'");

	//Valores devueltos
	$data['moneda'] = $tarjeta['moneda'];
	$data['percep'] = $tarjeta['percep'];

	echo json_encode($data);
	}

	function provocasprv(){
		//$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		$data = '[]';
		if($mid !== false){

			$qdb  = $this->db->escape('%'.$mid.'%');

			$retArray = $retorno = array();
			$mSQL="SELECT nombre, rif FROM provoca WHERE rif LIKE ${qdb}
				 ";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result_array() as  $row){
					$retArray['label']   = $row['nombre'];
					$retArray['value']   = trim($row['rif']);
					$retArray['rif'] = $row['rif'];
					$retArray['nombre']   = $row['nombre'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}
	//******************************************************************
	//Calcula y devuelve diferencia en cambio en smov
	//
	function getmonedif(){
		$rt = array('montofc'=>0,'razon'=>0, 'ncambio'=>array(), 'acambio'=>0, 'msj'=>'');
		$femision = $this->input->post('femision');
		$moneda   = $this->input->post('moneref');
		$fecha    = $this->input->post('fecha');
		$tipo_doc = $this->input->post('tipo_doc');
		$numero   = $this->input->post('numero');
		$tasadolar= floatval($this->input->post('tasadolar'));
		$montofc  = 0;

		if($tipo_doc=='GI'){
			$dbnumero 	= $this->db->escape($numero);
			$tran		= $this->datasis->dameval("SELECT transac FROM smov WHERE numero=${dbnumero} AND tipo_doc='GI'");
			$dbtran		= $this->db->escape($tran);
			$montofc	= $this->datasis->dameval("SELECT totalg FROM sfac WHERE transac=${dbtran} AND tipo_doc='F'");
			$numero   	= $this->input->post('numero');
		}

		$fccambio = 0;
		$nfemision= $fcmoneda = '';
		if(!empty($femision) && !empty($moneda)){
			if($tipo_doc!==false && $numero!==false){
				$dbtipo_doc = $this->db->escape($tipo_doc);
				$dbnumero   = $this->db->escape($numero);

				if($tipo_doc=='FC' || $tipo_doc=='ND'){

					$sql = "SELECT moneda,cambio, CONCAT_WS(' ',fecha,hora) AS h FROM sfac WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero}";
					$rowval = $this->datasis->damerow($sql);
					if(!empty($rowval)){
						$fcmoneda  = trim($rowval['moneda']);
						if(!empty($fcmoneda)){
							$fccambio  = floatval($rowval['cambio']);
							$nfemision = trim($rowval['h']);
						}
					}
				}


				if($fccambio==0){
					$nfemision  = $this->datasis->dameval("SELECT CONCAT_WS(' ',fecha,hora) AS v FROM smov WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero}");
				}
			}else{
				$nfemision = $this->_humandate($femision);
				$nfemision = $nfemision.' 23:59:59';
			}
			if(preg_match('/[1-9][0-9]{3}\-?[01][0-9]\-?[0123][0-9] [0-9]{1,2}:[0-9]{2}:[0-9]{2}/',$nfemision)){
				$dbnfemision= $this->db->escape($nfemision);
				$moneorg    = $this->datasis->dameval("SELECT TRIM(moneda) AS v FROM mone WHERE omision='S' LIMIT 1");
				if(empty($moneorg)) $moneorg = 'VES';
				$dbmoneorg  = $this->db->escape($moneorg);
				$dbmoneda   = $this->db->escape($moneda);

				$acambio = 0;
				if($fcmoneda!=$moneorg && $fccambio>0){
					$acambio = $fccambio;
				}else{
					$mSQL = "SELECT cambio FROM monecam WHERE moneorg=${dbmoneorg} AND moneda=${dbmoneda} AND fecha <= ${dbnfemision} ORDER BY fecha DESC LIMIT 1";
					$acambio = $this->datasis->dameval($mSQL);
				}

				$mSQL = "FROM monecam WHERE moneorg=${dbmoneorg} AND moneda=${dbmoneda} ";
				if($fecha===false){
					$mSQL .= "ORDER BY fecha DESC LIMIT 1";
				}else{
					$nfecha = $this->_humandate($fecha);
					if(preg_match('/[1-9][0-9]{3}\-?[01][0-9]\-?[0123][0-9]/',$nfecha)){
						$dbafechah = $this->db->escape($nfecha.' 23:59:59');
						$dbafechad = $this->db->escape($nfecha.' 00:00:00');
						$ww = "AND fecha BETWEEN ${dbafechad} AND ${dbafechah} ORDER BY fecha DESC";

						$sql = "SELECT COUNT(*) AS v ${mSQL} ${ww}";
						$cana = $this->datasis->dameval($sql);
						$cana = intval($cana);
						if($cana==0){
							$ww = "AND fecha <= ${dbafechah} ORDER BY fecha DESC LIMIT 1";
						}
						$mSQL .= $ww;
					}elseif(preg_match('/[1-9][0-9]{3}\-?[01][0-9]\-?[0123][0-9] [0-9]{1,2}:[0-9]{2}:[0-9]{2}/',$nfecha)){
						$dbnfecha = $this->db->escape($nfecha);
						$mSQL .= "AND fecha<=${dbnfecha} ORDER BY fecha DESC LIMIT 1";
					}
				}
				$mSQL = 'SELECT cambio, fecha, TIME(fecha) AS hora '.$mSQL;

				$query = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					foreach($query->result() as $row){
						//$ncambio = $row->cambio;
						$ncambio = $tasadolar;
						$hora    = $row->hora;
						$razon   = ($acambio!=0)? $ncambio/$acambio : 0;

						/*
						if($razon>1){
							$ncambio = $row->cambio;
							$rt['ncambio'][] = array('ncambio'=>$ncambio,'hora'=>$hora,'razon'=>$razon);
						}
						*/
						/*if($razon==1){*/
							$rt['ncambio'][] = array('ncambio'=>$ncambio,'hora'=>$hora,'razon'=>$razon);
						/*}*/
					}
				}

				$rt['acambio']= $acambio;
				$rt['montofc']= $montofc;
				$rt['msj']    = '';
			}
		}
		echo json_encode($rt);
	}

	//******************************************************************
	//Calcula y devuelve diferencia en cambio en smov
	//
	function getmonedif_old(){
		$rt = array('razon'=>0, 'ncambio'=>array(), 'acambio'=>0, 'msj'=>'');
		$femision = $this->input->post('femision');
		$moneda   = $this->input->post('moneref');
		$fecha    = $this->input->post('fecha');
		$tipo_doc = $this->input->post('tipo_doc');
		$numero   = $this->input->post('numero');

		$fccambio = 0;
		$nfemision= $fcmoneda = '';
		if(!empty($femision) && !empty($moneda)){
			if($tipo_doc!==false && $numero!==false){
				$dbtipo_doc = $this->db->escape($tipo_doc);
				$dbnumero   = $this->db->escape($numero);

				if($tipo_doc=='FC' || $tipo_doc=='ND'){
					$sql = "SELECT moneda,cambio, CONCAT_WS(' ',fecha,hora) AS h FROM sfac WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero}";
					$rowval = $this->datasis->damerow($sql);
					if(!empty($rowval)){
						$fcmoneda  = trim($rowval['moneda']);
						if(!empty($fcmoneda)){
							$fccambio  = floatval($rowval['cambio']);
							$nfemision = trim($rowval['h']);
						}
					}
				}


				if($fccambio==0){
					$nfemision  = $this->datasis->dameval("SELECT CONCAT_WS(' ',fecha,hora) AS v FROM smov WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero}");
				}
			}else{
				$nfemision = $this->_humandate($femision);
				$nfemision = $nfemision.' 23:59:59';
			}
			if(preg_match('/[1-9][0-9]{3}\-?[01][0-9]\-?[0123][0-9] [0-9]{1,2}:[0-9]{2}:[0-9]{2}/',$nfemision)){
				$dbnfemision= $this->db->escape($nfemision);
				$moneorg    = $this->datasis->dameval("SELECT TRIM(moneda) AS v FROM mone WHERE omision='S' LIMIT 1");
				if(empty($moneorg)) $moneorg = 'VES';
				$dbmoneorg  = $this->db->escape($moneorg);
				$dbmoneda   = $this->db->escape($moneda);

				$acambio = 0;
				if($fcmoneda!=$moneorg && $fccambio>0){
					$acambio = $fccambio;
				}else{
					$mSQL = "SELECT cambio FROM monecam WHERE moneorg=${dbmoneorg} AND moneda=${dbmoneda} AND fecha <= ${dbnfemision} ORDER BY fecha DESC LIMIT 1";
					$acambio = $this->datasis->dameval($mSQL);
				}

				$mSQL = "FROM monecam WHERE moneorg=${dbmoneorg} AND moneda=${dbmoneda} ";
				if($fecha===false){
					$mSQL .= "ORDER BY fecha DESC LIMIT 1";
				}else{
					$nfecha = $this->_humandate($fecha);
					if(preg_match('/[1-9][0-9]{3}\-?[01][0-9]\-?[0123][0-9]/',$nfecha)){
						$dbafechah = $this->db->escape($nfecha.' 23:59:59');
						$dbafechad = $this->db->escape($nfecha.' 00:00:00');
						$ww = "AND fecha BETWEEN ${dbafechad} AND ${dbafechah} ORDER BY fecha DESC";

						$sql = "SELECT COUNT(*) AS v ${mSQL} ${ww}";
						$cana = $this->datasis->dameval($sql);
						$cana = intval($cana);
						if($cana==0){
							$ww = "AND fecha <= ${dbafechah} ORDER BY fecha DESC LIMIT 1";
						}
						$mSQL .= $ww;
					}elseif(preg_match('/[1-9][0-9]{3}\-?[01][0-9]\-?[0123][0-9] [0-9]{1,2}:[0-9]{2}:[0-9]{2}/',$nfecha)){
						$dbnfecha = $this->db->escape($nfecha);
						$mSQL .= "AND fecha<=${dbnfecha} ORDER BY fecha DESC LIMIT 1";
					}
				}
				$mSQL = 'SELECT cambio, fecha, TIME(fecha) AS hora '.$mSQL;

				$query = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					foreach($query->result() as $row){
						$ncambio = $row->cambio;
						$hora    = $row->hora;
						$razon   = ($acambio!=0)? $ncambio/$acambio : 0;
						if($razon>1){
							$rt['ncambio'][] = array('ncambio'=>$ncambio,'hora'=>$hora,'razon'=>$razon);
						}
						if($razon>0){
							$rt['ncambio'][] = array('ncambio'=>$ncambio,'hora'=>$hora,'razon'=>$razon);
						}
					}
				}

				$rt['acambio']= $acambio;
				$rt['msj']    = '';
			}
		}
		echo json_encode($rt);
	}

	//**************************************************************
	// BUSCA LIMITE DE CREDITO PARA SNTE
	//
	function sntelimite(){
		// Array paso json
		$data = array();

		//Variables
		$saldo  = 0;
		$limite = 0;

		//Valores
		$codcli = $this->input->post('codcli');
		$totalg = $this->input->post('totalg');

		//Consulta limite
		$limite  = $this->datasis->dameval("SELECT limite  FROM scli WHERE cliente='$codcli'");
		$credito = $this->datasis->dameval("SELECT credito FROM scli WHERE cliente='$codcli'");
		if($limite>0 && $credito=='S'){
			$saldo = $this->datasis->dameval("SELECT SUM(monto-abonos) AS saldo FROM smov WHERE cod_cli='$codcli' AND tipo_doc IN ('FC','ND')");
			$suma  = $saldo+$totalg;
			$resta = $limite-$suma;
			if($resta<=0){
				$aprueba = 'N';
			}else{
				$aprueba = 'S';
			}

		}else{
			$aprueba = 'N';
		}

		$data['aprueba'] = $aprueba;
		$data['limite']  = $limite;
		$data['saldo']   = $saldo;
		$data['credito'] = $credito;

		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve tasa de la moneda
	//
	function monetasa(){
		// Array paso json
		$data = array();

		//Valores
		$moneda = $this->input->post('moneda');

		//Consulta
		$cambio = $this->datasis->dameval("SELECT cambio FROM monecam WHERE moneda='$moneda' ORDER BY fecha DESC LIMIT 1");
		if(empty($cambio)) $cambio = 0;

		//Json
		$data['cambio'] = $cambio;

		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve valores del documento en divisa para smov
	//
	function cclidivisas(){
		// Array paso json
		$data = array();

		//Valores
		$numero = $this->input->post('numero');

		//Consulta
		$tasadoc	= $this->datasis->dameval("SELECT dolarcambio FROM smov WHERE numero='$numero'");
		$mascara  	= $this->datasis->dameval("SELECT mascara FROM smov WHERE numero='$numero'");
		$montodoc 	= $this->datasis->dameval("SELECT monto FROM smov WHERE numero='$numero'");
		$abonos	  	= $this->datasis->dameval("SELECT abonos FROM smov WHERE numero='$numero'");
		$saldobs	= $this->datasis->dameval("SELECT ROUND(monto-abonos,2) FROM smov WHERE numero='$numero'");

		//Json
		$data['tasadoc'] 	= $tasadoc;
		$data['mascara'] 	= $mascara;
		$data['montodoc']	= $montodoc;
		$data['abonos']		= $abonos;
		$data['saldobs']	= $saldobs;

		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve deuda endivisa para smov cobro a clientes
	//
	function deudadivisas(){
		// Array paso json
		$data = array();

		//Valores
		$codcli = $this->input->post('id');
		$notas  = $this->input->post('notas');

		//Variables
		$deuda = '';

		//Consulta
		if($notas=='S'){
			$mSQL="
			SELECT IF(a.mascara='VES','USD',a.mascara) AS mascara,
			IF(dolarcambio>0,ROUND((SUM(a.monto-a.abonos))/dolarcambio,2),
			ROUND((SUM(a.monto-a.abonos))/(SELECT cambio FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1),2)
			) AS saldo,
			COUNT(*) AS cantidad
			FROM smov AS a
			JOIN mone AS b
			ON a.mascara=b.moneda
			WHERE b.mascara='S'
			AND a.cod_cli='$codcli'
			AND a.tipo_ref='NE'
			GROUP BY mascara
			";
		}else{
			$mSQL="
			SELECT IF(a.mascara='VES','USD',a.mascara) AS mascara,
			IF(dolarcambio>0,ROUND((SUM(a.monto-a.abonos))/dolarcambio,2),
			ROUND((SUM(a.monto-a.abonos))/(SELECT cambio FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1),2)
			) AS saldo,
			COUNT(*) AS cantidad
			FROM smov AS a
			JOIN mone AS b
			ON a.mascara=b.moneda
			WHERE b.mascara='S'
			AND a.cod_cli='$codcli'
			AND a.tipo_ref!='NE'
			GROUP BY mascara
			";
		}
		$query = $this->db->query($mSQL);
		$data=$query->result();


		echo json_encode($data);
	}

	//******************************************************************
	//Busca tasa usada en documento
	//
	function smovtasadoc(){
		// Array paso json
		$data = array();

		//Valores
		$itnumero = $this->input->post('itnumero');

		//Variables
		$tasadoc = 0;
		$saldobs = 0;

		//Consulta
		$tasadoc = $this->datasis->dameval("SELECT dolarcambio FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
		$saldobs = $this->datasis->dameval("SELECT ROUND(monto-abonos,2) FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
		$mascara = $this->datasis->dameval("SELECT mascara FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
		$montobs = $this->datasis->dameval("SELECT monto FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
		$montodi = $this->datasis->dameval("SELECT montod FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
		$saldodi = $this->datasis->dameval("SELECT montod-abonosd FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");


		//Json
		$data['tasadoc'] = $tasadoc;
		$data['saldobs'] = $saldobs;
		$data['mascara'] = $mascara;
		$data['montobs'] = $montobs;
		$data['montodi'] = $montodi;
		$data['saldodi'] = $saldodi;

		echo json_encode($data);
	}


	//******************************************************************
	//Busca costo codigo producto
	//
	function validacosto(){
		// Array paso json
		$data = array();

		//Valores
		$codigoa = $this->input->post('codigoa');



		//Consulta
		$estandar = $this->datasis->dameval("SELECT truncate(`standard`,2)  AS estandar FROM sinv WHERE codigo='$codigoa'");
		$dolar = $this->datasis->dameval("SELECT truncate(dolar,2) AS dolar FROM sinv WHERE codigo='$codigoa'");



		//Json
		$data['estandar'] = $estandar;
		$data['dolar'] = $dolar;

		echo json_encode($data);
	}


	function buscainvfis(){

		$fecha = $this->input->post('fecha');
		$numero = $this->input->post('numero');
	   $arr_invs = array();
	   $mSQL=$this->db->query("SHOW TABLES LIKE 'INV%________'");
	   foreach($mSQL->result_array() AS $row){
		   foreach($row as $key=>$value){
			   if(preg_match('/^INV[a-zA-Z0-9]+\d{8}$/', $value)){
				   $arr_invs[] = $value;
			   }
		   }
	   }

	   $data = array();
	   foreach ($arr_invs as $table) {
   $codigo = $this->datasis->dameval("SELECT COUNT(codigo) AS codigo
	   FROM $table
	   WHERE DATE(fecha) >= STR_TO_DATE($fecha, '%Y%m%d')
	   AND codigo IN (SELECT codigo
					   FROM itscst  AS a
					   LEFT JOIN scst AS b ON  a.numero=b.numero
						WHERE b.recep =$fecha and a.control=$numero)");
  $data['codigo'] = $codigo;
   }
	   echo json_encode($data);



   }
	//**********************************************************************
	//Actualiza precios de NE en bs
	//
	function actualizabs(){
		//Valores
		$numero    = $this->input->post('numero');
		$tasadolar = $this->input->post('tasadolar');

		//Consulta
		$num_ref = $this->datasis->dameval("SELECT num_ref FROM smov WHERE numero = '$numero' AND tipo_doc='ND' AND tipo_ref='NE'");
		$id		 = $this->datasis->dameval("SELECT id FROM snte WHERE numero = '$num_ref'");
		//$this->datasis->actuasnte($id,$tasadolar);
		$this->datasis->actuasnte_smov($id,$tasadolar);
	}

	//**********************************************************************
	//Actualiza precios de NE en bs
	//
	function actualizabs2(){
		//Valores
		$id    = $this->input->post('id');
		$fecha = $this->input->post('fecha');

		$tasadolar = $this->input->post('tasa');
		if(is_array($id)){
        foreach($id as $fila){
            $this->datasis->actuasnte_smov($fila, $tasadolar);
        }
		} else {
			// Si es un solo ID, se procesa directo
			$this->datasis->actuasnte_smov($id, $tasadolar);
		}

		//$this->datasis->actuasnte_smov($id,$tasadolar);
	}

		//agrega aqui para snte
		function actualizabs3(){
			//Valores
			$id    = $this->input->post('id');

			$tasadolar = $this->input->post('tasa');

			//Consulta
			//$num_ref = $this->datasis->dameval("SELECT num_ref FROM smov WHERE numero = '$numero' AND tipo_doc='ND' AND tipo_ref='NE'");
			//$id		 = $this->datasis->dameval("SELECT id FROM snte WHERE numero = '$num_ref'");
			//$this->datasis->actuasnte($id,$tasadolar);
			$this->datasis->actuasnte_smov2($id,$tasadolar);
		}

	//******************************************************************
	//Nuevo saldo de la NE
	//
	function nuevosaldonota(){
		//Valores
		$itnumero = $this->input->post('itnumero');

		//Consulta
		$abonos = $this->datasis->dameval("SELECT abonos FROM smov WHERE numero='$itnumero'");
		if($abonos==0){
			$saldobs = $this->datasis->dameval("SELECT ROUND(monto-abonos,2) FROM smov WHERE numero='$itnumero'");
		}else{
			$dolarhoy = $CI->datasis->tasadolar();
			$saldobs = $this->datasis->dameval("SELECT (((montod-abonosd)*$dolarhoy)+abonos) FROM smov WHERE numero='$itnumero'");
			$mSQL="
			UPDATE smov SET monto = $saldobs WHERE numero='$itnumero';
			";
			$this->db->query($mSQL);
			$tasanueva = $this->datasis->dameval("SELECT $saldobs/montod FROM smov WHERE WHERE numero='$itnumero'");
			$num_ref = $this->datasis->dameval("SELECT num_ref FROM smov WHERE WHERE numero='$itnumero'");
			$mSQL="
			UPDATE snte SET dolarcambio = $tasanueva WHERE numero='$num_ref';
			";
			$this->db->query($mSQL);
		}

		//Json
		$data['saldobs'] = $saldobs;

		echo json_encode($data);
	}

	//******************************************************************
	//Nuevo saldo de la NE
	//
	function nuevosaldonotao(){
		//Valores
		$itnumero = $this->input->post('itnumero');

		//Consulta
		$saldobs = $this->datasis->dameval("SELECT ROUND(monto-abonos,2) FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");

		//Json
		$data['saldobs'] = $saldobs;

		echo json_encode($data);
	}


	//******************************************************************
	//Nuevo saldo de la NE divisas
	//
	function nuevosaldonotadi(){
		//Valores
		$itnumero = $this->input->post('itnumero');

		//Consulta
		$abonos = $this->datasis->dameval("SELECT abonos FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
		if($abonos==0){
			$saldobs = $this->datasis->dameval("SELECT montod-abonosd FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
			$this->db->query("UPDATE smov SET monto = (((montod-abonosd)*dolarcambio)+abonos) WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
		}else{
			$dolarhoy = $this->datasis->tasadolar();
			$saldobs = $this->datasis->dameval("SELECT (((montod-abonosd)*$dolarhoy)+abonos) FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
			$mSQL="
			UPDATE smov SET monto = $saldobs WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE';
			";
			$this->db->query($mSQL);
			$tasanueva = $this->datasis->dameval("SELECT $saldobs/montod FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
			$num_ref = $this->datasis->dameval("SELECT num_ref FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
			$mSQL="
			UPDATE snte SET dolarcambio = $tasanueva WHERE numero='$num_ref';
			";
			$this->db->query($mSQL);
			$mSQL="
			UPDATE smov SET dolarcambio = $tasanueva WHERE num_ref='$num_ref';
			";
			$this->db->query($mSQL);
			$saldobs = $this->datasis->dameval("SELECT montod-abonosd FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");
		}



		//Json
		$data['saldodi'] = $saldobs;

		echo json_encode($data);
	}

	//******************************************************************
	//Nueva tasa de la NE
	//
	function nuevatasanota(){
		//Valores
		$itnumero = $this->input->post('itnumero');

		//Consulta
		$tasa = $this->datasis->dameval("SELECT dolarcambio FROM smov WHERE numero='$itnumero' AND tipo_doc='ND' AND tipo_ref='NE'");

		//Json
		$data['tasa'] = $tasa;

		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve dolar de nota
	//
	function dolarnota(){
		//Valores
		$numero = $this->input->post('numero');

		//Consulta
		$tasa = $this->datasis->dameval("SELECT dolarcambio FROM snte WHERE numero='$numero'");

		//Json
		$data['tasa'] = $tasa;

		echo json_encode($data);
	}

	##################################
    # CONSULTA BANCO SI TIENE DIVISA #
    ##################################
    function sprmbancogser(){
	// Array paso json
	$data  = array();

	//Valores
	$banco = $this->input->post('banco');

	$moneda = $this->datasis->dameval("SELECT moneda  FROM banc WHERE codbanc='$banco'");

	$tipo   = $this->datasis->dameval("SELECT tipocta FROM banc WHERE codbanc='$banco'");

	if($moneda<>'VES'){
	    $respuesta = 'S';
	}else{
	    $respuesta = 'N';
	}

	//if($tipo=='K'){
	//	$cheque   = $this->datasis->banprox($banco);
	//	$numeroch = str_pad($cheque, 12, '0', STR_PAD_LEFT);
	//}else{
	//	$numeroch = 0;
	//}

	$tasa = $this->datasis->dameval("SELECT cambio FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1");

	$data['respuesta'] = $respuesta;
	$data['moneda']    = $moneda;
	$data['tipo']      = $tipo;
	//$data['cheque']    = $numeroch;
	$data['tasa']      = $tasa;

	echo json_encode($data);
    }

    ############################
    # CONSULTA TASA EN MONECAM #
    ############################
    function tasa(){
	// Array paso json
	$data  = array();

	//Consulta ultima tasa
	$tasa = $this->datasis->dameval("SELECT cambio FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1");

	$data['tasa'] = $tasa;

	echo json_encode($data);
    }

    ###############
    # EXPORTACION #
    ###############
    function exportar(){
		// Array paso json
		$data  = array();

		//Valores
		$modulo = $this->input->post('modulo');
		$fecha  = $this->input->post('fecha');

		//Consulta ultima tasa
		if($modulo=='value1'){
			$mSQL = "
			SELECT fecha,tipo_doc,numero,cod_cli AS clipro,totalg AS monto, 'FACTURA' AS origen
			FROM sfac
			WHERE fecha = '$fecha'
			";

			$query = $this->db->query($mSQL);
		}

		if($modulo=='value2'){
			$mSQL = "
			SELECT fecha,tipo_doc,numero,proveed AS clipro,totneto AS monto, 'GASTO' AS origen
			FROM gser
			WHERE fecha = '$fecha'
			";

			$query = $this->db->query($mSQL);
		}

		if($modulo=='value3'){
			$mSQL = "
			SELECT fecha,tipo_doc,numero,proveed AS clipro,montonetr AS monto, 'COMPRA' AS origen
			FROM scst
			WHERE fecha = '$fecha'
			";

			$query = $this->db->query($mSQL);
		}

		if($modulo=='value4'){
			$mSQL = "
			SELECT fecha,tipo_doc,numero,cod_cli AS clipro,totalg AS monto, 'FACTURA' AS origen
			FROM sfac
			WHERE fecha = '$fecha'
			UNION ALL
			SELECT fecha,tipo_doc,numero,proveed AS clipro,totneto AS monto, 'GASTO' AS origen
			FROM gser
			WHERE fecha = '$fecha'
			UNION ALL
			SELECT fecha,tipo_doc,numero,proveed AS clipro,montonetr AS monto, 'COMPRA' AS origen
			FROM scst
			WHERE fecha = '$fecha'
			";

			$query = $this->db->query($mSQL);
		}

		$data = $query->result();

		echo json_encode($data);
	}

	#############################
	# Tasa segun fecha y moneda #
	#############################
	function tasafecha(){
		// Array paso json
		$data  = array();

		//Valores
		$moneda = $this->input->post('moneda');
		$fecha  = $this->input->post('fecha');
		if($moneda=='mone1'){
			$mone = 'USD';
		}
		//Consulta ultima tasa
		$mSQL = "
		SELECT cambio
		FROM monecam
		WHERE moneda = '$mone'
		AND SUBSTRING(fecha, 1, 10) = '$fecha'
		ORDER BY fecha DESC
		LIMIT 1
		";

		$tasa = $this->datasis->dameval($mSQL);
		if(empty($tasa)){
			$tasa = 0;
		}

		$data['tasa'] = $tasa;

		echo json_encode($data);
	}

	#########################
	# Devuelve nombre de BD #
	#########################
	function dbnombre(){
		$data  = array();
		$nombre = $this->db->database;
		$data['nombredb'] = $nombre;
		echo json_encode($data);
	}

	##############################################
	# BUSCA TIPO DE OPERACION BANCARIA PARA BCAJ #
	##############################################
	function tipoopera(){
		// Array paso json
		$data = array();

		// Valores recibidos
		$codbanc   = $this->input->post('recibe');

		// Busqueda en diferentes tablas
		$rows = $this->datasis->damerow("SELECT a.tipotra, a.formaca
					      FROM tban AS a JOIN banc AS b
					      ON b.tbanco=a.cod_banc WHERE codbanc='$codbanc'");

		$data['tipotra'] = $rows['tipotra'];
		$data['formaca'] = $rows['formaca'];

		echo json_encode($data);




	}
	function soloretirorec(){

		$data = '[{ }]';
				// Valores recibidos
		//$codbanc   = $this->input->post('envia');
		$mid   = $this->input->post('moneda');

			$retArray = $retorno = array();

			$mSQL="SELECT TRIM(codbanc) AS c,CONCAT_WS('-',TRIM(codbanc),TRIM(banco)) AS desca FROM banc
			WHERE  tbanco='CAJ' AND moneda='$mid' ORDER BY banco DESC";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['desca']   = $row['desca'];
					$retArray['c']   = $row['c'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}

		echo $data;


	}

	function banc(){
		//$mid   = $this->input->post('moneda');
		$data = '[{ }]';

			$retArray = $retorno = array();

			$mSQL="SELECT TRIM(codbanc) AS c,CONCAT_WS('-',TRIM(codbanc),TRIM(banco)) AS desca FROM banc ORDER BY banco";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['desca']   = $row['desca'];
					$retArray['c']   = $row['c'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}

		echo $data;

	}

	function soloretiroenv(){
		//$mid   = $this->input->post('moneda');
		$data = '[{ }]';





			$retArray = $retorno = array();

			$mSQL="SELECT TRIM(codbanc) AS c,CONCAT_WS('-',TRIM(codbanc),TRIM(banco)) AS desca FROM banc  where  tbanco<>'CAJ' ORDER BY banco ";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['desca']   = $row['desca'];
					$retArray['c']   = $row['c'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}

		echo $data;

	}

	function tipoopera2(){ /*aqui nuevo*/
		// Array para almacenar los valores
		$data = array();

		// Valores recibidos
		$codbanc = $this->input->post('recibe');
		$codbanc1 = $this->input->post('envia');

		// Busqueda en diferentes tablas
		$rows = $this->datasis->damerow("SELECT (SELECT tbanco FROM banc
		WHERE activo='S' AND codbanc='$codbanc' ) as tbanco,(SELECT tbanco FROM banc WHERE activo='S' AND codbanc='$codbanc1') as banco,
		(SELECT proxch FROM banc
		WHERE activo='S' AND codbanc='$codbanc' ) as proxch,
		(SELECT proxch FROM banc WHERE activo='S' AND codbanc='$codbanc1') as proxch2,(SELECT moneda FROM banc
		WHERE activo='S' AND codbanc='$codbanc1') as moneda FROM banc limit 1");

		// Verificar si tbanco está presente y asignarlo al objeto $data
		if (isset($rows['tbanco'])) {
		  $data['tbanco'] = $rows['tbanco'];
		  $data['proxch'] = $rows['proxch'];
		}

		// Verificar si banco está presente y asignarlo al objeto $data
		if (isset($rows['banco'])) {
		  $data['banco'] = $rows['banco'];
		  $data['proxch2'] = $rows['proxch2'];
		  $data['moneda'] = $rows['moneda'];
		}


		echo json_encode($data);
	  }

	  function cajacaja(){ /*aqui nuevo*/
		// Array para almacenar los valores
		$data = array();

		// Valores recibidos
		$tipoe = $this->input->post('tipoe');
		// $codbanc1 = $this->input->post('envia');
		if($tipoe=='ND'){
			$retArray = $retorno = array();
			// Busqueda en diferentes tablas
			$mSQL="SELECT TRIM(codbanc) AS c,
		CONCAT_WS('-',TRIM(codbanc),TRIM(banco)) AS desca,moneda
		FROM banc  where tbanco!='CAJ' ORDER BY banco";

	  $query = $this->db->query($mSQL);
	  if($query->num_rows() > 0){
		  foreach( $query->result_array() as  $row ) {

			  $retArray['desca']   = $row['desca'];
			  $retArray['c']   = $row['c'];
			  $retArray['moneda']   = $row['moneda'];
			  array_push($retorno, $retArray);
		  }
		  $data = json_encode($retorno);
	  }
		}


	  echo $data;

	  }
	  function tipoopera3(){ /*aqui nuevo*/


		$mid   = $this->input->post('moneda');
		$data = '[{ }]';


		if($mid !== false){


			$retArray = $retorno = array();

			$mSQL="SELECT TRIM(codbanc) AS c,CONCAT_WS('-',TRIM(codbanc),TRIM(banco)) AS desca,moneda FROM banc  where moneda='$mid' ORDER BY banco";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['desca']   = $row['desca'];
					$retArray['c']   = $row['c'];
					$retArray['moneda']   = $row['moneda'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;


	}

	function tipooperaa(){ /*aqui nuevo*/


		$moneda   = $this->input->post('moneda');
		$tipo   = $this->input->post('tipo');
		$tipoe = $this->input->post('tipoe');

		$data = '[{ }]';


		if($moneda == 'VES' && $tipo=='CAJ'){


			$retArray = $retorno = array();

			$mSQL="SELECT TRIM(codbanc) AS c,
			CONCAT_WS('-',TRIM(codbanc),TRIM(banco)) AS desca,
			moneda
			FROM banc
			where moneda='$moneda' AND tbanco='CAJ'
			ORDER BY banco DESC ";

						$query = $this->db->query($mSQL);
						if($query->num_rows() > 0){
							foreach( $query->result_array() as  $row ) {

								$retArray['desca']   = $row['desca'];
								$retArray['c']   = $row['c'];
								$retArray['moneda']   = $row['moneda'];
								array_push($retorno, $retArray);
							}
							$data = json_encode($retorno);
						}
					}else{

			if($tipoe=='ND'){
			$retArray = $retorno = array();

			$mSQL="SELECT TRIM(codbanc) AS c,
			CONCAT_WS('-',TRIM(codbanc),TRIM(banco)) AS desca,
			moneda
			FROM banc
			where moneda='$moneda' AND tbanco!='CAJ'
			ORDER BY banco";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['desca']   = $row['desca'];
					$retArray['c']   = $row['c'];
					$retArray['moneda']   = $row['moneda'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}else{
			$retArray = $retorno = array();

			$mSQL="SELECT TRIM(codbanc) AS c,
			CONCAT_WS('-',TRIM(codbanc),TRIM(banco)) AS desca,
			moneda
			FROM banc
			where moneda='$moneda'
			ORDER BY banco";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['desca']   = $row['desca'];
					$retArray['c']   = $row['c'];
					$retArray['moneda']   = $row['moneda'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}

		if($moneda == 'USD' && $tipo=='CAJ'){
			$retArray = $retorno = array();

			$mSQL="SELECT TRIM(codbanc) AS c,
			CONCAT_WS('-',TRIM(codbanc),TRIM(banco)) AS desca,
			moneda
			FROM banc
			where moneda='$moneda' AND tbanco='CAJ'
			ORDER BY banco DESC";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['desca']   = $row['desca'];
					$retArray['c']   = $row['c'];
					$retArray['moneda']   = $row['moneda'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}


		}
		echo $data;


	}
	function tipoopera4(){ /*aqui nuevo*/


		$mid   = $this->input->post('moneda');
		$data = '[{ }]';


		if($mid !== false){


			$retArray = $retorno = array();

			$mSQL="SELECT TRIM(codbanc) AS c,CONCAT_WS('-',TRIM(codbanc),TRIM(banco)) AS desca,moneda FROM banc  where moneda<>'$mid' ORDER BY banco";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['desca']   = $row['desca'];
					$retArray['c']   = $row['c'];
					$retArray['moneda']   = $row['moneda'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;


	}

	function consiguemone(){
		$data = array();

		// Valores recibidos
		$banco     = $this->input->post('banco');

		$rows = $this->datasis->damerow("SELECT moneda
						FROM banc  WHERE codbanc='$banco'");

		$data['moneda'] = $rows['moneda'];


		echo json_encode($data);


	}

	function monedas(){ /*aqui nuevo*/


		$mid   = $this->input->post('moneda');
		$data = '[{ }]';


		if($mid !== false){


			$retArray = $retorno = array();

			$mSQL="SELECT DISTINCT moneda FROM banc  where moneda<>'$mid' ";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['moneda']   = $row['moneda'];

					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;


	}


	#############################################
	# CALCULO COMISION TARJETA CREDITO PARA BCAJ#
	#############################################
	function comisiontc(){
		// Array paso json
		$data = array();

		// Valores recibidos
		$monto     = $this->input->post('monto');
		$codbanc   = $this->input->post('recibe');

		// Busqueda en diferentes tablas
		$tipotra   = $this->datasis->dameval("SELECT a.tipotra
											  FROM tban AS a JOIN banc AS b
										      ON b.tbanco=a.cod_banc WHERE codbanc='$codbanc'");
		$comitc    = $this->datasis->dameval("SELECT a.comitc
										      FROM tban AS a JOIN banc AS b
										      ON b.tbanco=a.cod_banc WHERE codbanc='$codbanc'");

		$impuesto  = $this->datasis->dameval("SELECT a.impuesto
										      FROM tban AS a JOIN banc AS b
										      ON b.tbanco=a.cod_banc WHERE codbanc='$codbanc'");

		$tasaiva   = $this->datasis->dameval("SELECT tasa
										      FROM civa
										      ORDER BY fecha DESC
										      LIMIT 1");

		// Calculos
		$tccomi    = ($monto*$comitc)/100;
		$islr      = ($monto/(1+($tasaiva/100)))*$impuesto/100;
		$neto      = $monto-$tccomi-$islr;

		$data['tipotra'] = $tipotra;
		$data['tccomi']  = $tccomi;
		$data['islr']    = $islr;
		$data['neto']    = $neto;

		echo json_encode($data);
	}

	#############################################
	# CALCULO COMISION TARJETA DEBITO PARA BCAJ #
	#############################################
	function comisiontd(){
		// Array paso json
		$data = array();

		// Valores recibidos
		$monto     = $this->input->post('monto');
		$codbanc   = $this->input->post('recibe');

		// Busqueda en diferentes tablas
		$tipotra   = $this->datasis->dameval("SELECT a.tipotra
											  FROM tban AS a JOIN banc AS b
										      ON b.tbanco=a.cod_banc WHERE codbanc='$codbanc'");
		$comitd    = $this->datasis->dameval("SELECT a.comitd
										      FROM tban AS a JOIN banc AS b
										      ON b.tbanco=a.cod_banc WHERE codbanc='$codbanc'");

		$impuesto  = $this->datasis->dameval("SELECT a.impuesto
										      FROM tban AS a JOIN banc AS b
										      ON b.tbanco=a.cod_banc WHERE codbanc='$codbanc'");

		$tasaiva   = $this->datasis->dameval("SELECT tasa
										      FROM civa
										      ORDER BY fecha DESC
										      LIMIT 1");

		// Calculos
		$tdcomi    = ($monto*$comitd)/100;
		$islr      = 0;
		$neto      = $monto-$tdcomi-$islr;

		$data['tipotra'] = $tipotra;
		$data['tdcomi']  = $tdcomi;
		$data['islr']    = $islr;
		$data['neto']    = $neto;

		echo json_encode($data);
	}

//**********************
    //Devuelve tipo de moneda en tarjeta
    //
    function tarjetamoneda2(){
		//Array paso json
		$data = array();

		//Valores
		$tipo = $this->input->post('tipo');

		//Ubica tipo de moneda
		$rows = $this->datasis->damerow("SELECT moneda, percepcion FROM tarjeta WHERE tipo='$tipo'");

		//Valores devueltos
		$data['moneda'] 	= $rows['moneda'];
		$data['percepcion'] = $rows['percepcion'];
		echo json_encode($data);
    }

    ################################
	# MARCA LA NOTA CON EL REPARTO #
	################################
	function repartonota(){
		//Valores
		$numero = $this->input->post('numero');
		$id     = $this->input->post('id');

		//Marca el campo reparto en snte
		$this->db->query("UPDATE snte SET reparto='$id' WHERE numero=$numero");
	}

	//**************************************************************
    // BUSCA LA TASA DEL DOCUMENTO
    //
    function ajaxdevuelvetasa(){
	// Array paso json
	$data = array();

	//Valores
	$numfact = $this->input->post('numfact');

	//Consulta tasa del documento
	$tasa = $this->datasis->dameval("SELECT dolarcambio FROM sfac WHERE numero=$numfact");

	$data['tasa'] = $tasa;

	echo json_encode($data);
    }

    #################################
    # CONSULTA FILTRO REPARTO NOTAS #
    #################################
    function repartofiltro(){
	// Array paso json
	$data  = array();

	//Valores
	$vendedor = $this->input->post('vendedor');
	$cliente  = $this->input->post('cliente');
	$numero   = $this->input->post('numero');

	//Consulta
	//Vendedor todos, cliente y numero vacio
	if($vendedor=='todos' && empty($cliente) && empty($numero)){
	    $query = $this->db->query("SELECT numero, fecha, cod_cli, nombre, vende, gtotal
				       FROM snte
				       WHERE tipo='E'
				       AND reparto=0
				       ORDER BY FECHA DESC
				       LIMIT 300");
	}

	//Vendedor diferente de todos, cliente y numero vacio
	if($vendedor<>'todos' && empty($cliente) && empty($numero)){
	    $query = $this->db->query("SELECT numero, fecha, cod_cli, nombre, vende, gtotal
				       FROM snte
				       WHERE tipo='E'
				       AND reparto=0
				       AND vende='$vendedor'
				       ORDER BY FECHA DESC
				       LIMIT 300");
	}

	//Vendedor cliente lleno, vendedor y numero vacio
	if($vendedor=='todos' && !empty($cliente) && empty($numero)){
	    $query = $this->db->query("SELECT numero, fecha, cod_cli, nombre, vende, gtotal
				       FROM snte
				       WHERE tipo='E'
				       AND reparto=0
				       AND nombre LIKE '%$cliente%'
				       ORDER BY FECHA DESC
				       LIMIT 300");
	}

	//Vendedor numero lleno y cliente vacio, vendedor vacio
	if($vendedor=='todos' && empty($cliente) && !empty($numero)){
	    $query = $this->db->query("SELECT numero, fecha, cod_cli, nombre, vende, gtotal
				       FROM snte
				       WHERE tipo='E'
				       AND reparto=0
				       AND numero LIKE '%$numero%'
				       ORDER BY FECHA DESC
				       LIMIT 300");
	}

	if($query->num_rows() > 0){
	    foreach($query->result() as $row){
		$numero  = $row->numero;
		$fecha   = $row->fecha;
		$cod_cli = $row->cod_cli;
		$nombre  = $row->nombre;
		$vende   = $row->vende;
		$monto   = $row->gtotal;

		$data['valores'] []=  array('numero'  => "$numero",
					    'fecha'   => "$fecha",
					    'cod_cli' => "$cod_cli",
					    'nombre'  => "$nombre",
					    'vende'   => "$vende",
					    'monto'   =>  nformat($monto, 2, ',', ' '));

	    }
	}
	//var_dump($data);
	echo json_encode($data);
    }

    ############################################
    # DEVUELVE TASA DE FECHA SMOV SELECCIONADA #
    ############################################
    function tasafechasmov(){
		// Array paso json
		$data  = array();

		//Valores
		$fecharecibida = $this->input->post('fecha');
		//$dbfecha = $this->db->escape($fecharecibida);


		//Formatea fecha
		//$date=date_create("$fecharecibida");
		//$fecha = date_format($date,"Y-m-d");
		$fecha = $fecharecibida;

		//Query
		$mSQL = "SELECT
			IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'USD' LIMIT 1) IS NULL,
			(SELECT cambio FROM monecam WHERE fecha < '$fecha' AND moneda = 'USD' ORDER BY fecha DESC LIMIT 1),
			(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'USD' LIMIT 1)) AS cambio
			FROM monecam
			LIMIT 1
		";

		$cambiod = $this->datasis->dameval($mSQL);
		if(empty($cambiod))$cambiod = 0;

		$mSQL = "SELECT
			IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'EUR' LIMIT 1) IS NULL,
			(SELECT cambio FROM monecam WHERE fecha < '$fecha' AND moneda = 'EUR' ORDER BY fecha DESC LIMIT 1),
			(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'EUR' LIMIT 1)) AS cambio
			FROM monecam
			LIMIT 1
		";

		$cambioe = $this->datasis->dameval($mSQL);
		if(empty($cambioe))$cambioe = 0;

		$mSQL = "SELECT
			IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'COP' LIMIT 1) IS NULL,
			(SELECT cambio FROM monecam WHERE fecha < '$fecha' AND moneda = 'COP' ORDER BY fecha DESC LIMIT 1),
			(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'COP' LIMIT 1)) AS cambio
			FROM monecam
			LIMIT 1
		";

		$cambiop = $this->datasis->dameval($mSQL);
		if(empty($cambiop))$cambiop = 0;

		$data['dolar'] = $cambiod;
		$data['euro']  = $cambioe;
		$data['peso']  = $cambiop;

		echo json_encode($data);
	}

	#######################
	# RECHAZO DE FACTURAS #
	#######################
	function sclicredirechaza(){
		// Array paso json
		$data  = array();

		// Valores
		$numero   = $this->input->post('numero');
		$usuario  = $this->session->userdata('usuario');
		$motivo   = $this->input->post('motivo');

		// Cambia sfac
		$this->db->query("UPDATE sfac SET crediaprueba=NULL WHERE numero='$numero'");

		// Cambia sclicredi
		$this->db->query("UPDATE sclicredi SET status='R' WHERE numero='$numero'");
		$this->db->query("UPDATE sclicredi SET autoriza='$usuario' WHERE numero='$numero' AND status='R'");
		$this->db->query("UPDATE sclicredi SET otro='$motivo'      WHERE numero='$numero' AND status='R'");
	}

	##############################################
	# BUSCA VALOR DEL CAMPO CREDIAPRUEBA EN SFAC #
	##############################################
	function sclicredi(){
		// Array paso json
		$data  = array();

		// Valores
		$numero   = $this->input->post('numero');
		$usuario  = $this->session->userdata('usuario');
		$dias     = $this->input->post('dias');
		$cliente  = $this->input->post('cliente');
		$solicita = $this->input->post('solicita');
		$solicita = $solicita+1000000;
		$motivo   = $this->input->post('motivo');


		// Modifica tabla sclicredi
		$this->db->query("UPDATE sclicredi SET status='C'          WHERE numero='$numero' AND status='P'");
		$this->db->query("UPDATE sclicredi SET autoriza='$usuario' WHERE numero='$numero' AND status='C'");
		$this->db->query("UPDATE sclicredi SET credidias='$dias'   WHERE numero='$numero' AND status='C'");
		$this->db->query("UPDATE sclicredi SET otro='$motivo'      WHERE numero='$numero' AND status='C'");

		// Modifica tabla sfac
		$this->db->query("UPDATE sfac SET crediaprueba='S' WHERE numero='$numero'");

		// Modifica la ficha del cliente
		$this->db->query("UPDATE scli SET formap='$dias'     WHERE cliente='$cliente'");
		$this->db->query("UPDATE scli SET limite='$solicita' WHERE cliente='$cliente'");
		$this->db->query("UPDATE scli SET credito='S'        WHERE cliente='$cliente'");
	}

	//******************************************************************
    //Borra tabla anexos
    //
    function tablaanexosborra(){
		$this->db->query("TRUNCATE TABLE anexos");
	}

	//******************************************************************
    //Inserta datos en tabla anexos
    //
    function tablaanexos(){
		$numero = $this->input->post('numero');
		$fecha  = $this->input->post('fecha');

		$data  = array();
		$data['numero']	= $numero;
		$data['fecha']	= "$fecha";

		$this->db->insert('anexos',$data);
	}

	///*Desmarca de tabla anexo
	function tablaborra(){
	$numero = $this->input->post('numero');
	$this->db->query("DELETE FROM anexos WHERE numero= ${numero}");
	}

	//******************************************************************
	///actualiza estado descartado
	//
	function estadosfpa(){
		$numero = $this->input->post('numero');
		$this->db->query("UPDATE sfpa	SET  estado='D'	WHERE tipo= 'RD' AND numero= ${numero}");
	}

	//Adela
	function buscard(){
		$mid   = $this->input->post('q');
		$data = '[{ }]';


		if($mid !== false){


			$retArray = $retorno = array();

			$mSQL="SELECT tipo_doc,numero,fecha, ABS(monto) AS monto, TRIM(nombre) AS nombre, CONCAT(cod_cli, '-', nombre) AS clienteT, a.id, cod_cli
			FROM sfpa AS a
			JOIN scli AS b ON a.cod_cli= b.cliente
			WHERE  a.numero LIKE '%${mid}%' AND a.tipo='RD' AND a.monto < 0 AND a.estado IS NULL";

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {

					$retArray['label']   = $this->en_utf8($row['numero'].'-'.$row['nombre'].' '.$this->_datehuman($row['fecha']).' '.$row['monto'].' Bs.');
					$retArray['value']   = $row['numero'];
					$retArray['nombre'] = 	$this->en_utf8(trim($row['nombre']));
					$retArray['clienteT'] = $this->en_utf8(trim($row['clienteT']));
					$retArray['cod_cli'] = $row['cod_cli'];
					$retArray['fecha']   = $this->_datehuman($row['fecha']);

					$retArray['monto']  = $row['monto'];
					$retArray['id']  = $row['id'];
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}else{
				$retArray[0]['label']   = 'No se consiguieron facturas para aplicar';
				$retArray[0]['value']   = '';
				$retArray[0]['cliente'] = '';
				$retArray[0]['fecha']   = '';
				$retArray[0]['monto']   = '';
				$retArray['clienteT']  = '';
				$retArray['cod_cli'] = '';
				$retArray['id'] = '';
				$data = json_encode($retArray);
			}
		}
		echo $data;
	}
	//Recibe numeroCOnfirmacion pago reintegro aquii adele
	function tpago(){
		$nconfirmacion =  $this->input->post('nconfirmacion');
		$id =  $this->input->post('id');

		$this->db->query("UPDATE sfpa	SET estado='P', nconfirmacion='${nconfirmacion}' WHERE tipo= 'RD' AND id=${id}");
	}
	//Recibe fecha pago reintegro aqui adele
	function tfecha(){
		$fechap =  $this->input->post('fechap');
		$id =  $this->input->post('id');

		$this->db->query("UPDATE sfpa	SET  fechap=${fechap} WHERE tipo= 'RD' AND id=${id}");
	}
	//Busca Factura Etiquetas
	function buscafactura(){
	$mid  = $this->input->post('q');
	$qdb  = $this->db->escape('%'.$mid.'%');

	$data = '[{}]';
	if($mid !== false){
	    $retArray = $retorno = array();

	    $mSQL  = "
	    SELECT id, CONCAT_WS(' ',proveed, nombre, fecha, numero) descrip,numero,fecha
	    FROM scst
	    WHERE numero LIKE ${qdb}
	    ORDER BY fecha DESC,control DESC";


	    $query = $this->db->query($mSQL);
	    if ($query->num_rows() > 0){
		foreach( $query->result_array() as  $row ) {
		    $retArray['value']    = $this->en_utf8($row['descrip']);
		    $retArray['label']    = $this->en_utf8($row['descrip']);
		    $retArray['numero']    = $this->en_utf8($row['numero']);
			 $retArray['fecha']    = $this->en_utf8($row['fecha']);

		    array_push($retorno, $retArray);
		}
	    }


	$data = json_encode($retorno);

	}
	echo $data;

    }

	function buscanentrega()
    {
        // Capturamos el texto que el usuario va escribiendo (parámetro 'q')
        $mid  = $this->input->post('q');
        $qdb  = $this->db->escape('%' . $mid . '%');

        $data = '[{}]';
        if ($mid !== false) {
            $retArray = $retorno = array();

            // Buscamos en temp_entregado aplicando el LIKE al número de control
            $mSQL  = "
                SELECT
                    num_entrega AS ncontrol,
                    CONCAT_WS(' ','NºControl ',num_entrega ,'Fecha Imp', fecha_impresion,'Origen ', orden_origen) descrip
                FROM temp_entregado
                WHERE num_entrega LIKE ${qdb}
                GROUP BY num_entrega
                ORDER BY num_entrega DESC";

            $query = $this->db->query($mSQL);
            if ($query->num_rows() > 0) {
                foreach ($query->result_array() as $row) {
                    // Estructura idéntica con tus métodos de codificación utf8
                    $retArray['value']  = $this->en_utf8($row['descrip']);
                    $retArray['label']  = $this->en_utf8($row['descrip']);
                    // Guardamos el número de entrega limpio para el trigger de selección
                    $retArray['numero'] = $this->en_utf8($row['ncontrol']);

                    array_push($retorno, $retArray);
                }
            }

            $data = json_encode($retorno);
        }
        echo $data;
    }

	function ordc(){
		$numero = $this->input->post('numero');
		$data = '[{ }]';



		if(!empty($numero)){
			$retArray = $retorno = array();
			$dbnumero = $this->db->escape($numero);
			$mSQL = "
			SELECT d.id,d.codigo, b.descrip,
			d.cantidad pedido, b.barras, b.marca, c.fecha, c.proveed
			from itordc d
			JOIN sinv b ON  d.codigo=b.codigo
			join ordc c ON  d.numero=c.numero
			where d.numero=$numero and recalma<cantidad
			ORDER BY  fecha DESC
			 ";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
			foreach ($query->result_array() as $row){
				$retArray['id']   = $row['id'];
				$retArray['descrip']   = $row['descrip'];
				$retArray['codigo']   = $row['codigo'];
				$retArray['pedido']   = $row['pedido'];
				$retArray['barras']   = $row['barras'];
				$retArray['marca']   = $row['marca'];
				$retArray['fecha']   = $row['fecha'];
				$retArray['proveed']   = $row['proveed'];

				array_push($retorno, $retArray);
			}
			$data = json_encode($retorno);
			}
		}
		echo $data;
	}

	//Función para agregar opciones a la línea de sugerencia de compras, Marco
	function agregarOpcionesLinea() {
		$valorDepartamento = $this->input->post('valorDepartamento');
		$mSQL = "
		SELECT linea, CONCAT(TRIM(linea), ' - ', TRIM(descrip)) AS descrip
		FROM line
		WHERE depto = ${valorDepartamento}
		ORDER BY descrip ASC;
		";
		$result = "<option value=\"\">Seleccione una línea</option>\n";
		$query = $this->db->query($mSQL);

		foreach ($query->result() AS $row) {
			$result .= "<option value=".$row->linea.">".$row->descrip."</option>\n";
		}

		echo $result;
 	}
	//Función para agregar opciones al grupo de sugerencia de compras, Marco
	function agregarOpcionesGrupo() {
		$valorLinea = $this->input->post('valorLinea');
		$mSQL = "
		SELECT grupo, CONCAT(TRIM(grupo), ' - ', TRIM(nom_grup)) AS nom_grup
		FROM grup
		WHERE tipo = 'I' AND linea = ${valorLinea}
		ORDER BY nom_grup ASC;
		";
		$result = "<option value=\"\">Seleccione un grupo</option>\n";
		$query = $this->db->query($mSQL);

		foreach ($query->result() AS $row) {
			$result .= "<option value=".$row->grupo.">".$row->nom_grup."</option>\n";
		}

		echo $result;
	}

	//Función que te trae la media recortada, Marco
	function populateIndicadores(){
		$data = array();
		$codigo = $this->input->post('codigo');


		$data['codigo']	= $codigo;
		$data['Promedio6'] = $this->cutMeanSix($codigo);
		$data['Dias_Inventario6'] = $this->diasEnInventario($codigo, 6); //Aquí hice el cambio
		$data['Dias_Inventario3'] = $this->diasEnInventario($codigo, 3);// aqui hice el cambio
		$data['Dias_Sin_Inventario6'] = $this->diasSinInventario($codigo, 6);
		$data['Dias_Sin_Inventario3'] = $this->diasSinInventario($codigo, 3);
		$data['rotacion_6'] = $this->rotacionInventario($codigo, 6, "r");
		$data['rotacion_12'] = $this->rotacionInventario($codigo, 12, "r");


		$this->db->empty_table('indicadores_ventas');
		$this->db->insert('indicadores_ventas',$data);


		//
	}

	function diasEnInventario($codigo, $meses) {
		$sql = "
		SELECT existen
		FROM sinv
		WHERE codigo = '${codigo}'";
		$query = $this->db->query($sql);
		$query = $query->row();

		$actual = (float) $query->existen;
		$dias = 30;
		$promedio = 0.0;
		$resultado = 0.0;

		if ($meses == 6) {
			$promedio = $this->cutMeanSix($codigo);
		} else {
			$promedio = $this->promedio($codigo, $meses);
		}

		$resultado = $actual/($promedio/$dias);
		$resultado = (int) $resultado;

		return $resultado;
	}


	function inventarioParaNMeses() { //Marco
		$codigo = $this->input->post('codigo');
		$meses = $this->input->post('meses');
		$promedio = 0;
		$resultadoFinal = 0;

		$mSQL = "
		SELECT existen FROM sinv
		WHERE codigo = '".$codigo."';
		";
		$query = $this->db->query($mSQL);
		$result = $query->result();
		$result = $result->existen;
		$actual = $result;

		$mSQL = "
		SELECT exord FROM sinv
		WHERE codigo = '".$codigo."';
		";
		$query = $this->db->query($mSQL);
		$result = $query->result();
		$result = $result->exord;
		$ordenadoViejo = $result;

		$mSQL = "
		SELECT IF(exmax > existen, CEIL(exmax - IF(existen > 0, existen, 0)), 0) AS sug
		FROM sinv
		WHERE codigo = '".$codigo."';
		";
		$query = $this->db->query($mSQL);
		$result = $query->result();
		$result = $result->sug;
		$ordenadoNuevo = $result;

		if ($meses == 6) {
			$promedio = $this->cutMeanSix($codigo);
		} else {
			$promedio = $this->promedio($codigo, $meses);
		}

		if ($promedio > 0) {
			$resultadoFinal = ($actual + $ordenadoViejo + $ordenadoNuevo) / $promedio;
		} else {
			$resultadoFinal = 0;
		}

		$resultadoFinal = round($resultadoFinal, 0);
		return $resultadoFinal;
	}

	function rotacionInventario($codigo, $meses, $formaRetorno) { //Marco
		$sqlCantidad = "
		SELECT ROUND(SUM(cantidad)*-1, 0) AS cantidad
		FROM costos
		WHERE
			codigo = '${codigo}' AND
			fecha BETWEEN ADDDATE(CURDATE(), INTERVAL -${meses} MONTH) AND
			CURDATE() AND
			origen IN ('3I', '4N');";

		$sqlPromedio = "
		SELECT ROUND(AVG(salcant), 0) AS promedio
		FROM costos
		WHERE
			codigo = '${codigo}' AND
		 	fecha BETWEEN ADDDATE(CURDATE(), INTERVAL -${meses} MONTH) AND
		 	CURDATE();
		";


		$cantidadVendida = $this->db->query($sqlCantidad);
		$cantidadVendida = $cantidadVendida->row();
		$cantidadVendida = $cantidadVendida->cantidad;
		$cantidadVendida = (int) $cantidadVendida;

		$promedioInventarios = $this->db->query($sqlPromedio);
		$promedioInventarios = $promedioInventarios->row();
		$promedioInventarios = $promedioInventarios->promedio;
		$promedioInventarios = (int) $promedioInventarios;


		$rotacionInventario = (int) round($cantidadVendida / $promedioInventarios, 0);
		$diasInventario = (int) round(30 * $meses / $rotacionInventario, 0);

		switch ($formaRetorno) {
			case "r":
				return $rotacionInventario;
				break;
			case "d":
				return $diasInventario;
				break;
			default:
				return "Valor inválido";
		}

	}

	function diasSinInventario($codigo, $meses) { //Marco
		$queryForToday = "SELECT TO_DAYS(CURDATE()) AS dia_hoy;";
		$today         = 0;
		$origen        = "";
		$lastDate      = 0;

		$resultToday = $this->db->query($queryForToday);
		if ($resultToday->num_rows() > 0) {
			$row   = $resultToday->row();
			$today = $row->dia_hoy;
		}

		$sqlQueryOne = "
		SELECT TO_DAYS(fecha) AS fecha, ROUND(salcant, 0) AS cantidad
		FROM costos
		WHERE codigo = '${codigo}' AND
			fecha BETWEEN ADDDATE(CURDATE(), INTERVAL -${meses} MONTH) AND CURDATE()
		ORDER BY fecha ASC;
		";
		$diasSInventario = 0;
		$bandera = false;
		$result = $this->db->query($sqlQueryOne);

		if ($result->num_rows() > 0) {
			foreach ($result->result() AS $row) {
				if ($row->cantidad == 0 && $bandera == false) {
					$diasSInventario -= $row->fecha;
					$bandera = true;
				} else if ($row->cantidad != 0 && $bandera == true) {
					$diasSInventario += $row->fecha;
					$bandera = false;
				} else {
					continue;
				}
			}
	    }

		$sqlQueryTwo = "
		SELECT origen, TO_DAYS(fecha) AS fecha, ROUND(salcant, 0) AS cantidad
		FROM costos
		WHERE codigo = '${codigo}' AND
			fecha BETWEEN ADDDATE(CURDATE(), INTERVAL -${meses} MONTH) AND CURDATE()
		ORDER BY fecha DESC
		LIMIT 1;
		";
		$result = $this->db->query($sqlQueryTwo);
		if ($result->num_rows() > 0) {
			$row = $result->row();

			$origen   = $row->origen;
			$lastDate = $row->fecha;
		}

		foreach ($result->result() AS $row) {
			if ($row->cantidad == 0) {
				$diasSInventario += $today;
			} else {
				$sqlQueryThree = "
				SELECT origen, TO_DAYS(fecha) AS fecha, ROUND(salcant, 0) AS cantidad
				FROM costos
				WHERE codigo = '${codigo}' AND
					fecha BETWEEN ADDDATE(CURDATE(), INTERVAL -${meses} MONTH) AND CURDATE() AND
					origen <> '${origen}'
				ORDER BY fecha DESC
				LIMIT 1;
				";

				$result = $this->db->query($sqlQueryThree);
				if ($result->num_rows() > 0) {
					$row = $result->row();
					if ($lastDate == $row->fecha) {
						$diasSInventario -= $row->fecha;
						$diasSInventario += $today;
					}
				}
			}
		}

		$result = $this->db->query($sqlQueryOne);
		if ($result->num_rows() == 0) {
            if ($this->LastValue($codigo, $meses + 3) != 0) {
                $diasSInventario = $this->diasSinInventario($codigo, $meses + 3);
            } else {
				$sqlQueryFour = "SELECT existen
					FROM sinv WHERE codigo = '${codigo}'
					GROUP BY codigo
					LIMIT 1";
				$result = $this->db->query($sqlQueryFour);
				$existenciaActual = 0;
				if ($result->num_rows() != 0) {
					$row = $result->row();
					$existenciaActual = $row->existen;
				} else {
                    $existenciaActual = 0;
                }

                if ($existenciaActual != 0) {
			    	$sqlQueryFour = "
			    	SELECT TO_DAYS(ADDDATE(CURDATE(), INTERVAL -${meses} MONTH)) AS days;
			    	";
			    	$result = $this->db->query($sqlQueryFour);
			    	if ($result->num_rows() > 0) {
			    		$row = $result->row();
			    		$diasSInventario -= $row->days;
			    		$diasSInventario += $today;
			    	}
				} else {
                    $diasSInventario = 0;
                }
            }
		}

		$diasSInventario = (int) $diasSInventario;
		return $diasSInventario;
	}

	function cutMeanSix($codigo) { //Marco
		$mSQL = "SELECT\n";
		$firstDayOfMonth = "";
		$monthsInArray = array();
		$resultOfQuery = array();
		for ($i = 1; $i <= 8; $i++) {
		    $firstDayOfMonth = mktime(0, 0, 0, date('n')-$i, 1);
		    $finalDayOfMonth = mktime(0, 0, 0, date('n')+1-$i, -0);
		    $month = mktime(0, 0, 0, date('n')-$i);

		    $firstDayOfMonth = date('Ymd', $firstDayOfMonth);
		    $finalDayOfMonth = date('Ymd', $finalDayOfMonth);
		    $month = date('m', $month);
		    $monthsInArray[] = $month;

		    $mSQL .= "COALESCE(SUM((cana) * (fecha BETWEEN ${firstDayOfMonth} AND ${finalDayOfMonth})), 0) AS '${month}'";
		    if ($i != 8) {
		        $mSQL .= ',';
		    }
		}
		$mSQL .= "\nFROM sfacnte
		WHERE codigo = '${codigo}' AND
		    fecha BETWEEN ${firstDayOfMonth} AND CURDATE();";

		$query = $this->db->query($mSQL);
		echo $mSQL;
		foreach ($monthsInArray AS $index) {
		    foreach ($query->result_array() AS $row) {
		        $resultOfQuery[] = $row["${index}"];
		    }
		}

		$lengthOfQuery = count($resultOfQuery);
		$indx = 1;
		$band = 0;

		while ($indx < $lengthOfQuery && $band == 0) {
		    $band = 1;
		    $aux = 0;
		    for ($j = 0; $j < $lengthOfQuery - 1; $j++) {
		        if ($resultOfQuery[$j] > $resultOfQuery[$j + 1]) {
		            $band = 0;
		            $aux = $resultOfQuery[$j];
		            $resultOfQuery[$j] = $resultOfQuery[$j + 1];
		            $resultOfQuery[$j + 1] = $aux;
		        }
		    }
		    $indx++;
		}

		$sum = 0;
		$meanSixMonth = 0;

		for ($j = 1; $j < $lengthOfQuery - 1; $j++) {
		    $sum += $resultOfQuery[$j];
		}

		$meanSixMonth = $sum / 6;

		$meanSixMonth = (float) $meanSixMonth;
		return $meanSixMonth;

	}

	function promedio($codigo, $meses) { //Marco
		$mSQL = "
		SELECT COALESCE((SUM(cana) / ${meses}), 0) AS promedio
		FROM sfacnte
		WHERE
			fecha BETWEEN
					IF(MONTH(ADDDATE(CURDATE(), INTERVAL -${meses} MONTH)) = 2,
						IF(DAYOFMONTH(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -${meses} MONTH))) = 28, ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -${meses} MONTH)), INTERVAL -27 DAY), ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -${meses} MONTH)), INTERVAL -28 DAY)),
						IF(DAYOFMONTH(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -${meses} MONTH))) = 30, ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -${meses} MONTH)), INTERVAL -29 DAY), ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -${meses} MONTH)), INTERVAL -30 DAY))) AND
				   LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH))
			AND codigo = '${codigo}';
		";

		$query = $this->db->query($mSQL);
		$promedio = 0;
		foreach ($query->result() as $row) {
			$promedio = (float) $row->promedio;
		}

		return $promedio;
	}

	function LastValue($codigo, $meses) {
        $return_value = 0;

        $query = "
        SELECT ROUND(salcant, 0) AS cantidad
        FROM costos
        WHERE codigo = '${codigo}' AND
            fecha BETWEEN ADDDATE(CURDATE(), INTERVAL -${meses} MONTH) AND CURDATE()
        ORDER BY fecha DESC
        LIMIT 1";

        $result = $this->db->query($query);

        if ($result->num_rows() > 0) {
			$row          = $result->row();
			$return_value = $row->cantidad;
        } else {
            $return_value = 0;
        }

        $return_value = (int) $return_value;
        return $return_value;
    }

    //DEVUELVE USA DECIMAL DE UN CODIGO
    function cod_usa_decimal(){
		$data		= array();
		$codigo		= $this->input->post('codigo');
		$dbcodigo	= $this->db->escape($codigo);
		$mSQL 		= "SELECT tdecimal FROM sinv WHERE codigo=${dbcodigo}";
		$decimal	= $this->datasis->dameval($mSQL);
		$data['usa']= $decimal;
		echo json_encode($data);
	}

	//COMPRUEBA EN TARJETA QUE EXISTA FP PARA VUELTO ELECTRONICO
	function fpvueltoelect(){
		$data = array();
		$mSQL = 'SELECT tipo FROM tarjeta WHERE codprv !=""';
		$tipo = trim($this->datasis->dameval($mSQL));
		$data['tipo']= $tipo;
		echo json_encode($data);
	}
}
