<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Visitas extends Controller {
	var $mModulo = 'VISITAS';
	var $titp    = 'Visitas Diarias';
	var $tits    = 'Visitas Diarias';
	var $url     = 'ventas/visitas/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'VISITAS', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'180','titulo'=>'Visitas Diarias','mensaje'=>'Visitas Diarias','panel'=>'VISITAS','ejecutar'=>'ventas/visitas','target'=>'popu','visible'=>'S','pertenece'=>'100','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		//$grid->wbotonadd(array("id"=>"funcion",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Ejemplo"));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('VISITAS', 'JQ');
		$param['otros']       = $this->datasis->otros('VISITAS', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('visitas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'visitas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'visitas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('visitas', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '330', '500' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:150, maxlength: 150 }',
		));
/*
		$grid->addField('apellido');
		$grid->label('Apellido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:150, maxlength: 150 }',
		));
*/

		$grid->addField('empresa');
		$grid->label('Empresa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('dpto');
		$grid->label('Departamento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:150, maxlength: 150 }',
		));


		$grid->addField('direcc');
		$grid->label('Direccion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('rifci');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('telefono');
		$grid->label('Telefono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->addField('cvisita');
		$grid->label('Concepto Visita');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('temp');
		$grid->label('Temperatura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('VISITAS','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('VISITAS','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('VISITAS','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('VISITAS','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: visitasadd, editfunc: visitasedit, delfunc: visitasdel, viewfunc: visitasshow");

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if ($deployed) {
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('visitas');

		$response   = $grid->getData('visitas', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = "??????";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM visitas WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('visitas', $data);
					echo "Registro Agregado";

					logusu('VISITAS',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM visitas WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM visitas WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE visitas SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("visitas", $data);
				logusu('VISITAS',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('visitas', $data);
				logusu('VISITAS',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM visitas WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM visitas WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM visitas WHERE id=$id ");
				logusu('VISITAS',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit');
	
		$edit = new DataEdit('', 'visitas');

	//	$edit->script($script,'modify');
	//	$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );
		$edit->pre_process('delete', '_pre_delete' );

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue =date('Y-m-d');
		$edit->fecha->readonly=true; 
		$edit->fecha->autohide=true; 

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =30;
		$edit->nombre->maxlength =150;
/*
		$edit->apellido = new inputField('Apellido','apellido');
		$edit->apellido->rule='';
		$edit->apellido->size =30;
		$edit->apellido->maxlength =150;
*/
		$edit->empresa = new inputField('Empresa','empresa');
		$edit->empresa->rule='';
		$edit->empresa->size =25;
		$edit->empresa->maxlength =150;

		$edit->dpto = new inputField('Depto','dpto');
		$edit->dpto->rule='';
		$edit->dpto->size =25;
		$edit->dpto->maxlength =150;

		$edit->direcc = new textareaField('Direcc','direcc');
		$edit->direcc->rule='';
		$edit->direcc->cols = 60;
		$edit->direcc->rows = 1;

		$edit->rifci = new inputField('Cedula','rifci');
		$edit->rifci->rule='required';
		$edit->rifci->size =12;
		$edit->rifci->maxlength =10;

		$edit->telefono = new inputField('Telefono','telefono');
		$edit->telefono->rule='';
		$edit->telefono->size =12;
		$edit->telefono->maxlength =50;

		$edit->temp = new inputField('Temperatura','temp');
		$edit->temp->rule='numeric';
		$edit->temp->css_class='inputnum';
		$edit->temp->size =6;
		$edit->temp->maxlength =10;

		$edit->cvisita = new textareaField('Concepto visita','cvisita');
		$edit->cvisita->rule='';
		$edit->cvisita->cols = 60;
		$edit->cvisita->rows = 1;


		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->build();

		$script ='
		<script type="text/javascript" >
		
		</script>';

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			//echo $edit->output;
			$conten['form']  =&  $edit;
			$data['content']  =  $this->load->view('view_visitas', $conten, false);
		}
	}

	// Chequea si ya ha venido antes
	//
	function checkcedula(){
		$rt = array('vino' => 'N', 'nombre' => '', 'cvisita' => '');

		$cedula = $this->input->post('rifci');
		$dbcedula = $this->db->escape($cedula);

		$existe = intval($this->datasis->damerow("SELECT count(*) FROM visitas WHERE rifci = $dbcedula GROUP BY rifci"));
		echo $existe;

		if($existe > 0){
			echo ' ha venido antes';
			
		}else{
			echo ' no ha venido antes';
			
		}
		

	}

	//Trae Visitas Detalladas 
	function traevisitas(){
		$visitas = $this->input->post('rifci');
		//$nombre  = $this->input->post('nombre');
		
		header('Content-Type: application/json');
		if(!empty($visitas)){
			$rt=array();
			//$dbvisitas = $this->db->escape($visitas);
			$mSQL="
				SELECT CONCAT('VI_', id) aidi, fecha, rifci, nombre, cvisita, empresa, direcc 
				FROM visitas
				WHERE rifci like '%${visitas}%' ORDER BY fecha DESC LIMIT 5";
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

	//******************************************************************
	// BUSCA VISITANTE
	//
	function buscavisita(){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qdb  = $this->db->escape('%'.$mid.'%');
		$qmid = $this->db->escape($mid.'%');

		$data = '[]';
		if($mid !== false){
			$sel= 'fecha, rifci, nombre, empresa, telefono, direcc, cvisita';
			$retArray = $retorno = array();

			$mSQL="
			SELECT ${sel}
			FROM visitas 
			WHERE (rifci LIKE ${qdb} OR nombre LIKE ${qdb})
			GROUP BY rifci
			ORDER BY fecha DESC
			LIMIT 5
			";
			
			$query = $this->db->query($mSQL);

			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['rifci'];
					$retArray['label']   = $row['nombre'].' '. $row['rifci'];
					$retArray['cedula']  = $row['rifci'];
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['empresa'] = $this->en_utf8($row['empresa']);
					$retArray['telefono']= $row['telefono'];
					$retArray['direcc']  = $this->en_utf8($row['direcc']);
					$retArray['cvisita'] = $this->en_utf8($row['cvisita']);
					$retArray['fecha']   = $row['fecha'];
					
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
		return true;
	}

	var $autolimit=50; //Limite en el autocomplete;

	//*********************************************
	// BUSCA PROVEEDORES Y COLOCA EL NOMBRE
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
			$mSQL="SELECT id,TRIM(nombre) AS nombre, TRIM(rif) AS rif, proveed, direc1 AS direc, reteiva
				FROM sprv WHERE proveed=${qmid} LIMIT 1";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() == 1){
				$row = $query->row_array();
				$proveed = $this->en_utf8($row['proveed']);
				$retArray['value']   = $proveed;
				$retArray['label']   = $proveed.' ('.$row['rif'].') '.$this->en_utf8($row['nombre']);
				$retArray['rif']     = $row['rif'];
				$retArray['nombre']  = $this->en_utf8($row['nombre']);
				$retArray['proveed'] = $proveed;
				$retArray['direc']   = $this->en_utf8($row['direc']);
				$retArray['reteiva'] = floatval($row['reteiva']);
				$retArray['id']      = intval($row['id']);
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

			$mSQL="SELECT id,TRIM(nombre) AS nombre, TRIM(rif) AS rif, proveed, direc1 AS direc, reteiva
				FROM sprv
				WHERE (rif LIKE ${qdb} OR nombre LIKE ${qdb} OR proveed=${qdbi}) ${ww} ${sologrupo}
				ORDER BY nombre LIMIT ".$this->autolimit;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$proveed = $this->en_utf8($row['nombre']);
					$retArray['value']   = $proveed;
					$retArray['label']   = $proveed.' ('.$row['rif'].') '.$this->en_utf8($row['nombre']);
					$retArray['rif']     = $row['rif'];
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['proveed'] = $proveed;
					$retArray['direc']   = $this->en_utf8($row['direc']);
					$retArray['reteiva'] = floatval($row['reteiva']);
					$retArray['id']      = intval($row['id']);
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

	function en_utf8($str){
		return (preg_match('//u', $str))? $str : utf8_encode($str);
		//if($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1'){
		//	return utf8_encode($str);
		//}else{
		//	return $str;
		//}
	}

	
	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		return true;
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	function instalar(){
		if (!$this->db->table_exists('visitas')) {
			$mSQL="
			CREATE TABLE visitas (
			   id       INT(11)       NOT NULL AUTO_INCREMENT,
			   fecha    DATE          DEFAULT NULL,
			   nombre   VARCHAR(150)  DEFAULT NULL,
			   empresa  VARCHAR(150)  DEFAULT NULL,
			   dpto     VARCHAR(150)  DEFAULT NULL,
			   direcc   TEXT DEFAULT  NULL,
			   rifci    VARCHAR(15)   DEFAULT NULL,
			   cvisita  TEXT          NULL DEFAULT NULL,
			   telefono VARCHAR(50)   DEFAULT NULL,
			   temp     DECIMAL(10,1) DEFAULT NULL,
			   estampa  DATE DEFAULT  NULL,
			  PRIMARY KEY (id)
			) 
			ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('visitas');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
