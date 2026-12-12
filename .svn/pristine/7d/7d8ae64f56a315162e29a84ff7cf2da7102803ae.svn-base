<?php
/**
 * ProteoERP
 *
 * @autor    Carlos Pina
 * @license  GNU GPL v3
*/
class Socmov extends Controller {
	var $mModulo='SOCMOV';
	var $titp='Movimiento de Socios';
	var $tits='Movimiento de Socios';
	var $url ='ventas/socmov/';
	var $genesal  = true;
	var $_creanfac= false;

	function Verificador(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
	}

	function index(){
		$this->instalar();
		$data = array();
		$data['script']	 ='<script src="../system/jquery/jquery-3.3.1.min.js"></script>';
		$this->load->view('view_socmov',$data);
	}

	function buscasocio(){
		$data	 = array();
		$socio	 = $this->input->post('socio');
		$dbsocio = $this->db->escape($this->input->post('socio'));

		$mSQL = "SELECT * FROM scliclub WHERE accion = ${dbsocio}";
		$rows = $this->datasis->damerow($mSQL);
		if(!empty($rows)){
			$data['status'] 	= $rows['status'];
			$data['accion'] 	= $rows['accion'];
			$data['carnet'] 	= $rows['carnet'];
			$data['tipo'] 		= $rows['tipo'];
			$data['relacion'] 	= $rows['relacion'];
			$data['derivado'] 	= $rows['derivado'];
			$data['fechai'] 	= $rows['fechai'];
			$data['fechar'] 	= $rows['fechar'];
			$data['sede'] 		= $rows['sede'];
			$data['otros'] 		= $rows['otros'];

			$data['genero'] 		= $rows['genero'];
			$data['apellidos'] 		= $rows['apellidos'];
			$data['nombres'] 		= $rows['nombres'];
			$data['cedula'] 		= $rows['cedula'];
			$data['nacionalidad']	= $rows['nacionalidad'];
			$data['fechan'] 		= $rows['fechan'];
			$data['edad'] 			= $rows['edad'];

			$mSQL= "SELECT * FROM scliclub WHERE derivado = ${dbsocio}";
			$sql = $this->db->query($mSQL);
			$data['databenefi'] = $sql->result();

			echo json_encode($data);
		}
	}

	function buscaexterno(){
		$data	 = array();
		$socio	 = $this->input->post('socio');
		$dbsocio = $this->db->escape($this->input->post('socio'));

		$mSQL = "SELECT * FROM clubex WHERE carnet=${dbsocio} OR codigo=${dbsocio}";
		$rows = $this->datasis->damerow($mSQL);
		if(!empty($rows)){
			$data['carnet'] = $rows['carnet'];
			$data['codigo'] = $rows['codigo'];

			if($rows['tipo']=='T')$tipo='Trabajador Club';
			if($rows['tipo']=='C')$tipo='Concesionario';
			if($rows['tipo']=='I')$tipo='Instructor';
			if($rows['tipo']=='E')$tipo='Empleado Conce.';
			if($rows['tipo']=='A')$tipo='Alumno';
			if($rows['tipo']=='O')$tipo='Otro';

			$data['tipo'] 	= $tipo;
			
			if($rows['condicion']=='F')$condi='Fijo';
			if($rows['condicion']=='C')$condi='Contratado';
			if($rows['condicion']=='E')$condi='Eventual';
			if($rows['condicion']=='P')$condi='Pasajero';
			if($rows['condicion']=='O')$condi='Otro';

			$data['condicion'] 	= $condi;

			if($rows['area']=='A')$area='Administracion';
			if($rows['area']=='O')$area='Operaciones';
			if($rows['area']=='M')$area='Mantenimiento';
			if($rows['area']=='D')$area='Deportivo';
			
			$data['area'] 		= $area;
			$dbactiv=$this->db->escape($rows['actividad']);
			$data['actividad'] 	= $this->datasis->dameval("SELECT actividad FROM clubact WHERE id=${dbactiv}");
			$data['fechai'] 	= $rows['fechai'];
			$data['fechar'] 	= $rows['fechar'];

			if($rows['estatus']=='A')$estatus='Activo';
			if($rows['estatus']=='I')$estatus='Inactivo';
			if($rows['estatus']=='S')$estatus='Sancionado';
			if($rows['estatus']=='R')$estatus='Retirado';
			
			$data['estatus'] 	= $estatus;
			
			$dbcargo=$this->db->escape($rows['cargo']);
			$data['cargo'] 		= $this->datasis->dameval("SELECT nombre FROM clubcarg WHERE id=${dbcargo}");
			$data['cedula'] 	= $rows['cedula'];
			$data['apellidos'] 	= $rows['apellidos'];
			$data['nombres'] 	= $rows['nombres'];
			$data['genero'] 	= $rows['genero'];

			if($rows['turno']=='D')$turno='Diurno';
			if($rows['turno']=='N')$turno='Nocturno';
			if($rows['turno']=='T')$turno='Tarde';

			$data['turno']		= $turno;
			$data['horaid']		= $rows['horadi'];
			$data['horaif']		= $rows['horadf'];
			$data['horatd']		= $rows['horati'];
			$data['horatf']		= $rows['horatf'];
			$data['horand']		= $rows['horani'];
			$data['horanf']		= $rows['horanf'];
			$data['lunes']		= $rows['lunes'];
			$data['martes']		= $rows['martes'];
			$data['miercoles']	= $rows['miercoles'];
			$data['jueves']		= $rows['jueves'];
			$data['viernes']	= $rows['viernes'];
			$data['sabado']		= $rows['sabado'];
			$data['domingo']	= $rows['domingo'];

			$data['vehiculo']	= $rows['vehiculo'];
			$data['placa']		= $rows['placa'];
			$data['modelov']	= $rows['modelov'];
			$data['estatusv']	= $rows['estatusv'];
		}

		echo json_encode($data);
	}

	function busca(){
		$data	 = array();
		$socio	 = $this->input->post('socio');
		$dbsocio = $this->db->escape($this->input->post('socio'));

		$mSQL = "
		SELECT nombres, apellidos, cedula, `status`, codcli, tipo
		FROM scliclub
		WHERE accion = ${dbsocio}
		UNION ALL
		SELECT nombres, apellidos, cedula, estatus, codigo, 'EXTERNO' AS tipo
		FROM clubex
		WHERE carnet = ${dbsocio}
		";

		$rows = $this->datasis->damerow($mSQL);
		if(!empty($rows)){
			$data['nombre'] 	= $rows['nombres'];
			$data['apellido'] 	= $rows['apellidos'];
			$data['cedula'] 	= $rows['cedula'];
			$data['status'] 	= $rows['status'];

			if($rows['tipo']=='COMPRA'){
				$data['tipo'] = 'SOCIO';
			}elseif($rows['tipo']=='CESION'){
				$data['tipo'] = 'SOCIO';
			}elseif($rows['tipo']=='HERENCIA'){
				$data['tipo'] = 'SOCIO';
			}elseif($rows['tipo']=='TRASPASO'){
				$data['tipo'] = 'SOCIO';
			}elseif($rows['tipo']=='FAMILIAR'){
				$data['tipo'] = 'SOCIO';
			}else{
				$data['tipo'] = $rows['tipo'];
			}

			$data['encuentra']	= 'S';
			$data['foto']		= $this->buscafoto($socio);
			
			$codcli				= $rows['codcli'];
			$dbcodcli 			= $this->db->escape($codcli);
			$mSQL				= "SELECT COUNT(*) FROM smov WHERE cod_cli=${dbcodcli} AND monto!=abonos";
			$cana				= $this->datasis->dameval($mSQL);
			$data['cana'] 		= $cana;
			$amarillo			= $this->datasis->traevalor('CLUBAMARILLO','Cantidad limite de cuotas vencidas');
			if(empty($amarillo)){
				$data['amarillo'] = 2;
			}else{
				$data['amarillo'] = floatval($amarillo);
			}

			if($rows['tipo']=='EXTERNO'){
				$mSQL = "SELECT lunes,martes,miercoles,jueves,viernes,sabado,domingo,turno,horadi,horadf,horati,
				horatf,horani,horanf
				FROM clubex
				WHERE carnet = ${dbsocio}";

				$rows = $this->datasis->damerow($mSQL);

				if(!empty($rows)){
					$data['lunes'] = $rows['lunes'];
					$data['martes'] = $rows['martes'];
					$data['miercoles'] = $rows['miercoles'];
					$data['jueves'] = $rows['jueves'];
					$data['viernes'] = $rows['viernes'];
					$data['sabado'] = $rows['sabado'];
					$data['domingo'] = $rows['domingo'];
					$data['turno'] = $rows['turno'];
					$data['horadi'] = $rows['horadi'];
					$data['horadf'] = $rows['horadf'];
					$data['horati'] = $rows['horati'];
					$data['horatf'] = $rows['horatf'];
					$data['horani'] = $rows['horani'];
					$data['horanf'] = $rows['horanf'];
				}
			}
		}else{
			$data['encuentra']	= 'N';
		}
		echo json_encode($data);
	}
	
	function buscafoto($socio){
		$dbaccion   = $this->db->escape($socio);
		$mSQL 		= "SELECT COUNT(*) FROM clubfot WHERE codigo=${dbaccion}";
		$existe		= $this->datasis->dameval($mSQL);
		if($existe!=0){
			$mSQL   = "SELECT ruta FROM clubfot WHERE codigo=${dbaccion}";
			$foto   = $this->datasis->dameval($mSQL);
			$mSQL   = "SELECT nombre FROM clubfot WHERE codigo=${dbaccion}";
			$nombre = $this->datasis->dameval($mSQL);
			$fot	= $foto.'/'.$nombre;
		}else{
			$foto = "0";
			$fot  = $foto;
		}
		return $fot;
	}
	
	function creafromsocmov(){
		
	}

	function saveeventu(){
		$numero		= $this->datasis->fprox_numero('nclubev');
		$numero		= str_pad($numero, 8, '0', STR_PAD_LEFT);

		$fcedula 	= trim($this->input->post('fcedula'));
		$fapellidos = trim($this->input->post('fapellidos'));
		$fnombres 	= trim($this->input->post('fnombres'));
		$fmotivo 	= trim($this->input->post('fmotivo'));
		$fautoriza 	= trim($this->input->post('fautoriza'));

		$fmarca 	= trim($this->input->post('fmarca'));
		$fmodelo 	= trim($this->input->post('fmodelo'));
		$fplaca 	= trim($this->input->post('fplaca'));
		$festado 	= trim($this->input->post('festado'));

		$acomp		= $this->input->post('acompana');

		$data = array();
		$data['numero'] 	= $numero;
		$data['cedula'] 	= $fcedula;
		$data['apellidos'] 	= $fapellidos;
		$data['nombres'] 	= $fnombres;
		$data['motivo'] 	= $fmotivo;
		$data['autoriza'] 	= $fautoriza;
		$data['vmarca'] 	= $fmarca;
		$data['vmodelo'] 	= $fmodelo;
		$data['vplaca'] 	= $fplaca;
		$data['vestado'] 	= $festado;
		$data['fecha']		= date('Y-m-d');
		$data['hora'] 		= date('h:i:s');

		$this->db->insert("clubev", $data);

		foreach($acomp as $row){
			$data = array();
			$data['numero'] 	= $numero;
			$data['cedula'] 	= $row['cedula'];
			$data['apellidos'] 	= $row['apelli'];
			$data['nombres'] 	= $row['nombre'];
			$data['fecha'] 		= date('Y-m-d');
			$data['hora'] 		= date('h:i:s');

			$this->db->insert("clubitev", $data);
		}
	}

	function abrereporte(){
		$this->datasis->jwinopen(site_url('reportes/ver/SMOVECU/SCLI/'));
	}

	function instalar(){
		if(!$this->db->table_exists('clubev')){
			$mSQL = "
			CREATE TABLE `clubev` (
				`numero` CHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`cedula` CHAR(9) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`apellidos` CHAR(30) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`nombres` CHAR(30) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`motivo` CHAR(200) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`autoriza` CHAR(30) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`vmarca` CHAR(20) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`vmodelo` CHAR(20) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`vplaca` CHAR(20) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`vestado` CHAR(200) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`fecha` DATE NOT NULL DEFAULT '0000-00-00',
				`hora` TIME NOT NULL DEFAULT '00:00:00',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `numero` (`numero`) USING BTREE,
				INDEX `cedula` (`cedula`) USING BTREE
			)
			COMMENT='Club eventuales'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('clubitev')){
			$mSQL = "
			CREATE TABLE `clubitev` (
				`numero` CHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`cedula` CHAR(9) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`apellidos` CHAR(30) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`nombres` CHAR(30) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`fecha` DATE NOT NULL DEFAULT '0000-00-00',
				`hora` TIME NOT NULL DEFAULT '00:00:00',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `idevent` (`numero`) USING BTREE
			)
			COMMENT='Acompanantes de eventuales Club'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('nclubev')){
			$mSQL = "
			CREATE TABLE `nclubev` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`numero`) USING BTREE
			)
			COMMENT='Numeracion Club Eventuales'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";
			$this->db->query($mSQL);
		}
	}
	
}
?>
