<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Zonarest extends Controller {
	var $mModulo = 'ZONAREST';
	var $titp    = 'ZONA DE RESTAURANTE';
	var $tits    = 'ZONA DE RESTAURANTE';
	var $url     = 'hospitalidad/zonarest/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'ZONAREST', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'826','titulo'=>'Zonas de restaurante','mensaje'=>'Zonas de restaurante','panel'=>'RESTAURANTE','ejecutar'=>'hospitalidad/zonarest','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('ZONAREST', 'JQ');
		$param['otros']       = $this->datasis->otros('ZONAREST', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('zonarest', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'zonarest', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'zonarest', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('zonarest', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '500' );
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
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('prefijo');
		$grid->label('Prefijo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 30,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

/*
		$grid->addField('deposito');
		$grid->label('Deposito');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));
*/

		$grid->addField('activa');
		$grid->label('Activa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('icocina');
		$grid->label('Icocina');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('ibar');
		$grid->label('Ibar');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('ZONAREST','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('ZONAREST','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('ZONAREST','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('ZONAREST','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: zonarestadd, editfunc: zonarestedit, delfunc: zonarestdel, viewfunc: zonarestshow");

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
		$mWHERE = $grid->geneTopWhere('zonarest');

		$response   = $grid->getData('zonarest', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM zonarest WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('zonarest', $data);
					echo "Registro Agregado";

					logusu('ZONAREST',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM zonarest WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM zonarest WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE zonarest SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("zonarest", $data);
				logusu('ZONAREST',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('zonarest', $data);
				logusu('ZONAREST',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM zonarest WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM zonarest WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM zonarest WHERE id=$id ");
				logusu('ZONAREST',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'zonarest');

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
		$edit->codigo->size =10;
		$edit->codigo->maxlength =8;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =32;
		$edit->nombre->maxlength =30;

		$edit->descrip = new textareaField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->cols = 70;
		$edit->descrip->rows = 4;

		$edit->prefijo = new inputField('Prefijo','prefijo');
		$edit->prefijo->rule='';
		$edit->prefijo->size =3;
		$edit->prefijo->maxlength =1;

		$edit->deposito = new inputField('Deposito','deposito');
		$edit->deposito->rule='';
		$edit->deposito->size =22;
		$edit->deposito->maxlength =20;

		$edit->activa = new checkboxField('Activa','activa', 'S','N');
		$edit->activa->insertValue='S';
		$edit->activa->rule='enum[S,N]';
		$edit->activa->title = 'Zona Activa';

		$edit->icocina = new inputField('Icocina','icocina');
		$edit->icocina->rule='';
		$edit->icocina->size =22;
		$edit->icocina->maxlength =20;

		$edit->ibar = new inputField('Ibar','ibar');
		$edit->ibar->rule='';
		$edit->ibar->size =22;
		$edit->ibar->maxlength =20;

		$edit->comodin = new inputField('Comodin','comodin');
		$edit->comodin->rule='';
		$edit->comodin->size =22;
		$edit->comodin->maxlength =20;

		$edit->cod_gas = new dropDownField('Concepto','cod_gas');
		$edit->cod_gas->rule='required';
		$edit->cod_gas->option('','Seleccione un concepto');
		$edit->cod_gas->options('SELECT cod_gas, CONCAT(descrip,"-",cod_gas) descrip FROM hgas ORDER BY descrip');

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
			//$data['content']  =  $this->load->view('view_zonarest', $conten, false);
		}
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
		if (!$this->db->table_exists('zonarest')) {
			$mSQL="CREATE TABLE `zonarest` (
			   codigo   VARCHAR(8) NOT NULL DEFAULT '',
			   nombre   VARCHAR(30) DEFAULT NULL,
			   descrip  TEXT DEFAULT NULL,
			   prefijo  CHAR(1) NOT NULL COMMENT 'Prefijo de mesas',
			   deposito VARCHAR(20) DEFAULT NULL COMMENT 'Deposito mas cercano',
			   activa   VARCHAR(1) DEFAULT 'S' COMMENT 'Activa Si o No',
			   icocina  VARCHAR(20) DEFAULT NULL COMMENT 'Impresora de Cocina',
			   ibar     VARCHAR(20) DEFAULT NULL COMMENT 'Impresora de Bar',
			   comodin  VARCHAR(15) DEFAULT NULL COMMENT 'Comodin contable',
			   id       INT(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY  (id),
			  UNIQUE KEY codigo (codigo) 
			) 
			ENGINE=MyISAM 
			ROW_FORMAT=DYNAMIC 
			COMMENT='Zonas de Restaurante'";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('zonarest');
		if(!in_array('comodin', $campos)) $this->db->query('ALTER TABLE zonarest ADD COLUMN comodin VARCHAR(15)');

	}
}

?>
