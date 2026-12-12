<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Reglascont extends Controller {
	var $mModulo = 'REGLASCONT';
	var $titp    = 'Reglas de Contabilidad';
	var $tits    = 'Reglas de Contabilidad';
	var $url     = 'contabilidad/reglascont/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'REGLASCONT', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'612','titulo'=>'Editor de Reglas','mensaje'=>'Editor de Reglas','panel'=>'GENERADOR','ejecutar'=>'/contabilidad/reglascont','target'=>'popu','visible'=>'S','pertenece'=>'6','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('REGLASCONT', 'JQ');
		$param['otros']       = $this->datasis->otros('REGLASCONT', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('reglascont', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'reglascont', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'reglascont', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('reglascont', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '550', '700' );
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

		$grid->addField('modulo');
		$grid->label('Modulo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('regla');
		$grid->label('Regla');
		$grid->params(array(
			'search'        => 'true',
			'align'         => '"center"',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('tabla');
		$grid->label('Tabla');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('descripcion');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));


		$grid->addField('comprob');
		$grid->label('Comprob');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));

/*
		$grid->addField('origen');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:400, maxlength: 400 }',
		));
*/

		$grid->addField('condicion');
		$grid->label('Condicion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));


		$grid->addField('agrupar');
		$grid->label('Agrupar');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));


		$grid->addField('cuenta');
		$grid->label('Cuenta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));


		$grid->addField('referen');
		$grid->label('Referen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));


		$grid->addField('concepto');
		$grid->label('Concepto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));


		$grid->addField('debe');
		$grid->label('Debe');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));


		$grid->addField('haber');
		$grid->label('Haber');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));


		$grid->addField('ccosto');
		$grid->label('Ccosto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));


		$grid->addField('sucursal');
		$grid->label('Sucursal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));

/*
		$grid->addField('fuente');
		$grid->label('Fuente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));
*/

		$grid->addField('control');
		$grid->label('Control');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('REGLASCONT','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('REGLASCONT','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('REGLASCONT','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('REGLASCONT','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: reglascontadd, editfunc: reglascontedit, delfunc: reglascontdel, viewfunc: reglascontshow");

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
		$mWHERE = $grid->geneTopWhere('reglascont');

		$response   = $grid->getData('reglascont', array(array()), array(), false, $mWHERE, 'modulo, regla' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM reglascont WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('reglascont', $data);
					echo "Registro Agregado";

					logusu('REGLASCONT',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM reglascont WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM reglascont WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE reglascont SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("reglascont", $data);
				logusu('REGLASCONT',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('reglascont', $data);
				logusu('REGLASCONT',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM reglascont WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM reglascont WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM reglascont WHERE id=$id ");
				logusu('REGLASCONT',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'reglascont');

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

		$edit->modulo = new inputField('M&oacute;dulo', 'modulo');
		//$edit->modulo->value=$modulo;
		$edit->modulo->rule= 'required|trim';
		//$edit->modulo->mode= 'autohide';
		$edit->modulo->maxlength=20;
		$edit->modulo->size=5;

		$edit->regla = new inputField('Regla', 'regla');
		$edit->regla->rule= 'required|numeric';
		//$edit->regla->value=$this->_rdisponible($modulo);
		$edit->regla->maxlength=3;
		$edit->regla->size=4;

		$edit->descripcion = new inputField('Descripci&oacute;n', 'descripcion');
		$edit->descripcion->rule= 'required|trim';
		$edit->descripcion->maxlength=40;

		$edit->tabla = new dropdownField('Tabla', 'tabla');
		$edit->tabla->option('ITCASI','ITCASI');
		$edit->tabla->option('CASI'  ,'CASI');

		$edit->control = new inputField('Control', 'control');
		$edit->control->rule = 'trim';
		$edit->control->append('transac o fecha');
		$edit->control->insertValue ='transac';

		/*$edit->control = new dropdownField('Control', 'control');
		$edit->control->option('transac','transac');
		$edit->control->option('fecha','fecha');*/

		$edit->origen = new textareaField('Tabla Or&iacute;gen', 'origen');
		$edit->origen->rule= 'trim';

		$edit->condicion = new textareaField('Condiciones', 'condicion');
		$edit->condicion->rule= 'trim';

		$edit->agrupar = new textareaField('Agrupar', 'agrupar');
		$edit->agrupar->rule= 'trim';

		$edit->concepto = new textareaField('Conceptos', 'concepto');
		$edit->concepto->rule= 'trim';

		$edit->fecha = new textareaField('Fecha', 'fecha');

		$edit->comprob = new textareaField('Comprobante', 'comprob');
		$edit->comprob->rule= 'trim';
		$edit->origen->cols =$edit->condicion->cols =$edit->agrupar->cols =$edit->concepto->cols =$edit->fecha->cols = $edit->comprob->cols = 90;
		$edit->origen->rows =$edit->condicion->rows =$edit->agrupar->rows =$edit->concepto->rows =$edit->fecha->rows =$edit->comprob->rows = 2;
		$edit->origen->maxlength=$edit->condicion->maxlength=$edit->agrupar->maxlength=$edit->concepto->maxlength=$edit->fecha->maxlength=$edit->comprob->maxlength=255;

		$edit->cuenta = new textareaField('Cuenta', 'cuenta');
		$edit->cuenta->rule= 'trim';
		$edit->cuenta->cols = 90;
		$edit->cuenta->rows = 2;
		$edit->cuenta->maxlength=255;

		$edit->referen = new textareaField('Referencia', 'referen');
		$edit->referen->rule= 'trim';
		$edit->referen->cols = 90;
		$edit->referen->rows = 2;
		$edit->referen->maxlength=255;

		$edit->debe = new textareaField('Debe', 'debe');
		$edit->debe->cols = 90;
		$edit->debe->rows = 2;
		$edit->debe->maxlength=255;

		$edit->haber = new textareaField('Haber', 'haber');
		$edit->haber->cols = 90;
		$edit->haber->rows = 2;
		$edit->haber->maxlength=255;

		$edit->ccosto = new textareaField('Centro de Costo', 'ccosto');
		$edit->ccosto->cols = 90;
		$edit->ccosto->rows = 2;
		$edit->ccosto->maxlength=255;

		$edit->sucursal = new textareaField('Sucursal', 'sucursal');
		$edit->sucursal->cols = 90;
		$edit->sucursal->rows = 2;
		$edit->sucursal->maxlength=255;

/*
		$edit->modulo = new inputField('Modulo','modulo');
		$edit->modulo->rule='';
		$edit->modulo->size =22;
		$edit->modulo->maxlength =20;

		$edit->regla = new inputField('Regla','regla');
		$edit->regla->rule='integer';
		$edit->regla->css_class='inputonlynum';
		$edit->regla->size =5;
		$edit->regla->maxlength =3;

		$edit->tabla = new inputField('Tabla','tabla');
		$edit->tabla->rule='';
		$edit->tabla->size =22;
		$edit->tabla->maxlength =20;

		$edit->descripcion = new inputField('Descripcion','descripcion');
		$edit->descripcion->rule='';
		$edit->descripcion->size =42;
		$edit->descripcion->maxlength =40;

		$edit->fecha = new inputField('Fecha','fecha');
		$edit->fecha->rule='';
		$edit->fecha->size =257;
		$edit->fecha->maxlength =255;

		$edit->comprob = new inputField('Comprob','comprob');
		$edit->comprob->rule='';
		$edit->comprob->size =257;
		$edit->comprob->maxlength =255;

		$edit->origen = new inputField('Origen','origen');
		$edit->origen->rule='';
		$edit->origen->size =402;
		$edit->origen->maxlength =400;

		$edit->condicion = new inputField('Condicion','condicion');
		$edit->condicion->rule='';
		$edit->condicion->size =257;
		$edit->condicion->maxlength =255;

		$edit->agrupar = new inputField('Agrupar','agrupar');
		$edit->agrupar->rule='';
		$edit->agrupar->size =257;
		$edit->agrupar->maxlength =255;

		$edit->cuenta = new inputField('Cuenta','cuenta');
		$edit->cuenta->rule='';
		$edit->cuenta->size =257;
		$edit->cuenta->maxlength =255;

		$edit->referen = new inputField('Referen','referen');
		$edit->referen->rule='';
		$edit->referen->size =257;
		$edit->referen->maxlength =255;

		$edit->concepto = new inputField('Concepto','concepto');
		$edit->concepto->rule='';
		$edit->concepto->size =257;
		$edit->concepto->maxlength =255;

		$edit->debe = new inputField('Debe','debe');
		$edit->debe->rule='';
		$edit->debe->size =257;
		$edit->debe->maxlength =255;

		$edit->haber = new inputField('Haber','haber');
		$edit->haber->rule='';
		$edit->haber->size =257;
		$edit->haber->maxlength =255;

		$edit->ccosto = new inputField('Ccosto','ccosto');
		$edit->ccosto->rule='';
		$edit->ccosto->size =257;
		$edit->ccosto->maxlength =255;

		$edit->sucursal = new inputField('Sucursal','sucursal');
		$edit->sucursal->rule='';
		$edit->sucursal->size =257;
		$edit->sucursal->maxlength =255;

		$edit->fuente = new inputField('Fuente','fuente');
		$edit->fuente->rule='';
		$edit->fuente->size =257;
		$edit->fuente->maxlength =255;

		$edit->control = new inputField('Control','control');
		$edit->control->rule='';
		$edit->control->size =52;
		$edit->control->maxlength =50;
*/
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
			//$data['content']  =  $this->load->view('view_reglascont', $conten, false);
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
		if (!$this->db->table_exists('reglascont')) {
			$mSQL="
			CREATE TABLE reglascont (
				modulo      VARCHAR(20)  NOT NULL DEFAULT '',
				regla       TINYINT(3)   UNSIGNED NOT NULL DEFAULT '0',
				tabla       VARCHAR(20)      NULL DEFAULT NULL,
				descripcion VARCHAR(40)      NULL DEFAULT NULL,
				fecha       VARCHAR(255)     NULL DEFAULT NULL,
				comprob     VARCHAR(255)     NULL DEFAULT NULL,
				origen      VARCHAR(400)     NULL DEFAULT NULL,
				condicion   VARCHAR(255)     NULL DEFAULT NULL,
				agrupar     VARCHAR(255)     NULL DEFAULT NULL,
				cuenta      VARCHAR(255)     NULL DEFAULT NULL,
				referen     VARCHAR(255)     NULL DEFAULT NULL,
				concepto    VARCHAR(255)     NULL DEFAULT NULL,
				debe        VARCHAR(255)     NULL DEFAULT NULL,
				haber       VARCHAR(255)     NULL DEFAULT NULL,
				ccosto      VARCHAR(255)     NULL DEFAULT NULL,
				sucursal    VARCHAR(255) NOT NULL DEFAULT '00',
				fuente      VARCHAR(255)     NULL DEFAULT NULL,
				control     VARCHAR(50)  NOT NULL DEFAULT 'transac' COMMENT 'Campo de Control',
				id          INT(11)      NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX modulo (modulo, regla) 
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
		
		$campos=$this->db->list_fields('reglascont');
		if(!in_array('id',$campos)){ 
			$mSQL = '
			ALTER TABLE reglascont 
			DROP PRIMARY KEY,
			ADD UNIQUE INDEX modulo (modulo, regla)';
			$this->db->query($mSQL);

			$mSQL = '
			ALTER TABLE reglascont
			ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER control,
			ADD PRIMARY KEY (id)';
			$this->db->query($mSQL);
		}
	}
}
?>
