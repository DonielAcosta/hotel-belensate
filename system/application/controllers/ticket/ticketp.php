<?php
/**
* ProteoERP
*
* @autor    Carlos Pina
* @license  GNU GPL v3
*/
class Ticketp extends Controller {
	var $mModulo = 'TICKETP';
	var $titp    = 'Modulo Puestos de Turnos Clientes';
	var $tits    = 'Modulo TICKETP';
	var $url     = 'ticket/ticketp/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'TICKETP', $ventana=0, $this->titp  );
	}

	function index(){
		/*if ( !$this->datasis->iscampo('ticketp','id') ) {
			$this->db->query('ALTER TABLE ticketp DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE ticketp ADD UNIQUE INDEX numero (numero)');
			$this->db->query('ALTER TABLE ticketp ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};*/
		//$this->datasis->creaintramenu(array('modulo'=>'000','titulo'=>'<#titulo#>','mensaje'=>'<#mensaje#>','panel'=>'<#panal#>','ejecutar'=>'<#ejecuta#>','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('TICKETP', 'JQ');
		$param['otros']       = $this->datasis->otros('TICKETP', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('ticketp', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'ticketp', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'ticketp', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('ticketp', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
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

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('codusuario');
		$grid->label('Codusuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('status');
		$grid->label('Status');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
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


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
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
		$grid->setAdd(    $this->datasis->sidapuede('TICKETP','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('TICKETP','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('TICKETP','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('TICKETP','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: ticketpadd, editfunc: ticketpedit, delfunc: ticketpdel, viewfunc: ticketpshow");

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
		$mWHERE = $grid->geneTopWhere('ticketp');

		$response   = $grid->getData('ticketp', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM ticketp WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('ticketp', $data);
					echo "Registro Agregado";

					logusu('TICKETP',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM ticketp WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM ticketp WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE ticketp SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("ticketp", $data);
				logusu('TICKETP',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('ticketp', $data);
				logusu('TICKETP',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM ticketp WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM ticketp WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM ticketp WHERE id=$id ");
				logusu('TICKETP',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'ticketp');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );
		$edit->pre_process('delete', '_pre_delete' );

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =4;
		$edit->codigo->maxlength =2;

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =22;
		$edit->descrip->maxlength =20;

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->style='width:100px;';
		$edit->tipo->option('F' ,'Facturador');
		$edit->tipo->option('C' ,'Caja');
		$edit->tipo->rule='';

		$edit->codusuario = new dropdownField('Cod. suario','codusuario');
		$edit->codusuario->style='width:200px;';
		$edit->codusuario->options('SELECT us_codigo, CONCAT(us_codigo,\'-\',us_nombre) descrip FROM usuario ORDER BY us_codigo');
		$edit->codusuario->rule='';

		$edit->status = new dropdownField('Status','status');
		$edit->status->style='width:190px;';
		$edit->status->option('T' ,'Atencion Total Con Preferencial');
		$edit->status->option('Z' ,'Atencion Total Sin Preferencial');
		$edit->status->option('P' ,'Solo Atencion Preferencial');
		$edit->status->option('F' ,'Fuera de Servicio');
		$edit->status->option('S' ,'Solo Precios');
		$edit->status->option('C' ,'Solo Presupuestos');
		$edit->status->rule='';

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			echo $edit->output;
			//$conten['form']  =&  $edit;
			//$data['content']  =  $this->load->view('view_ticketp', $conten, false);
		}
	}

	function _pre_insert($do){
		$codusuario = $do->get('codusuario');
		
		$otrotiene = $this->datasis->dameval('SELECT COUNT(*) FROM ticketp WHERE codusuario = "'.$codusuario.'"');
		if($otrotiene>0){
			$do->error_message_ar['pre_ins']='Otro puesto ya tiene asignado ese usuario';
			return false;
		}

		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		return false;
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
		if (!$this->db->table_exists('ticketp')) {
			$mSQL="CREATE TABLE `ticketp` (
			`codigo` VARCHAR(2) NOT NULL DEFAULT '' COMMENT 'CODIGO DEL PUESTO' COLLATE 'utf8mb4_general_ci',
			`descrip` VARCHAR(20) NULL DEFAULT NULL COMMENT 'DESCRIPCION DEL PUESTO' COLLATE 'utf8mb4_general_ci',
			`tipo` VARCHAR(1) NULL DEFAULT 'F' COMMENT '(F)FACTURADOR (C)CAJA' COLLATE 'utf8mb4_general_ci',
			`codusuario` VARCHAR(12) NULL DEFAULT NULL COMMENT 'CODIGO DEL USUARIO' COLLATE 'utf8mb4_general_ci',
			`status` VARCHAR(1) NULL DEFAULT 'T' COMMENT '(T)TOTAL ATENCION CON PREFERENCIAL (Z)TOTAL SIN PREFERENCIAL (P)PREFERENCIAL (F)FUERA DE SERVICIO (S)SOLO PRECIOS (C)COTIZACIONES (J)DIRECTO A CAJA' COLLATE 'utf8mb4_general_ci',
			`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'FECHA Y HORA DE MODIFICACION',
			`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'ID PRINCIPAL',
			PRIMARY KEY (`id`) USING BTREE,
			UNIQUE INDEX `codigo` (`codigo`, `codusuario`) USING BTREE)
			COMMENT='Maestra de puestos para atencon de turnos'
			COLLATE='utf8mb4_general_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('ticketph')) {
			$mSQL="CREATE TABLE `ticketph` (
			`codusu` VARCHAR(12) NULL DEFAULT NULL COMMENT 'CODIGO DE USUARIO' COLLATE 'utf8mb4_general_ci',
			`fecha` DATE NOT NULL DEFAULT '0000-00-00' COMMENT 'FECHA DEL MOVIMIENTO',
			`hora` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'HORA DEL MOVIMIENTO',
			`comenta` TEXT NULL DEFAULT NULL COMMENT 'DESCRIPCION DEL MOVIMIENTO' COLLATE 'utf8mb4_general_ci',
			`id` INT(11) NOT NULL AUTO_INCREMENT COMMENT 'ID PRINCIPAL',
			PRIMARY KEY (`id`) USING BTREE,
			INDEX `codusu` (`codusu`) USING BTREE)
			COMMENT='Historico de cambios de status'
			COLLATE='utf8mb4_general_ci'
			ENGINE=Aria
			";
			$this->db->query($mSQL);
		}
		
		
		//$campos=$this->db->list_fields('ticketp');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
