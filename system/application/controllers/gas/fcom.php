<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Fcom extends Controller {
	var $mModulo = 'FCOM';
	var $titp    = 'COMPRAS DE GAS';
	var $tits    = 'COMPRAS DE GAS';
	var $url     = 'gas/fcom/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'FCOM', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'245','titulo'=>'Compras de Gas','mensaje'=>'Compras de Gas','panel'=>'GAS','ejecutar'=>'gas/fcom','target'=>'popu','visible'=>'S','pertenece'=>'2','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('FCOM', 'JQ');
		$param['otros']       = $this->datasis->otros('FCOM', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('fcom', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'fcom', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'fcom', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('fcom', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '350', '550' );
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

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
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


		$grid->addField('chofer');
		$grid->label('Chofer');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('vehiculo');
		$grid->label('Vehiculo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('llenadoi');
		$grid->label('Llenado I');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('llenadof');
		$grid->label('Llenadof');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('tempi');
		$grid->label('Tempi');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('tempf');
		$grid->label('Tempf');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('presioni');
		$grid->label('Presioni');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('presionf');
		$grid->label('Presionf');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('lecturai');
		$grid->label('Lecturai');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('lecturaf');
		$grid->label('Lecturaf');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('litros');
		$grid->label('Litros');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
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
		$grid->setAdd(    $this->datasis->sidapuede('FCOM','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('FCOM','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('FCOM','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('FCOM','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: fcomadd, editfunc: fcomedit, delfunc: fcomdel, viewfunc: fcomshow");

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
		$mWHERE = $grid->geneTopWhere('fcom');

		$response   = $grid->getData('fcom', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM fcom WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('fcom', $data);
					echo "Registro Agregado";

					logusu('FCOM',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM fcom WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM fcom WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE fcom SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("fcom", $data);
				logusu('FCOM',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('fcom', $data);
				logusu('FCOM',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM fcom WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM fcom WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM fcom WHERE id=$id ");
				logusu('FCOM',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'fcom');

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

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =17;
		$edit->numero->maxlength =15;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue = date('Y-m-d');
		
		$edit->planta = new dropdownField('Planta','planta');
		$edit->planta->option('','Seleccione');
		$edit->planta->options('SELECT  id, CONCAT(nombre," RIF: ",rif) nombre FROM sprv WHERE grupo=11 ORDER BY nombre');
		$edit->planta->rule  = 'required';
		$edit->planta->style = 'width:320px';

		$edit->chofer = new dropdownField('Chofer','chofer');
		$edit->chofer->option('','Seleccione');
		$edit->chofer->options('SELECT  id, CONCAT(nombre," C.I.: ",cedula," Telf: ",telefono) nombre FROM chofer ORDER BY nombre');
		$edit->chofer->rule  = 'required';
		$edit->chofer->style = 'width:320px';

		$edit->vehiculo = new dropdownField('Vehiculo','vehiculo');
		$edit->vehiculo->option('','Ninguno');
		$edit->vehiculo->options('SELECT  id, CONCAT(codigo," ",placa," ",descrip) carro FROM flota ORDER BY codigo');
		$edit->vehiculo->rule  = 'required';
		$edit->vehiculo->style = 'width:320px';

		$edit->llenadoi = new inputField('Llenadoi','llenadoi');
		$edit->llenadoi->rule='numeric';
		$edit->llenadoi->css_class='inputonlynum';
		$edit->llenadoi->size =7;
		$edit->llenadoi->maxlength =11;

		$edit->llenadof = new inputField('Llenadof','llenadof');
		$edit->llenadof->rule='numeric';
		$edit->llenadof->css_class='inputonlynum';
		$edit->llenadof->size =7;
		$edit->llenadof->maxlength =11;

		$edit->llenadoi1 = new inputField('Llenadoi','llenadoi1');
		$edit->llenadoi1->rule='numeric';
		$edit->llenadoi1->css_class='inputonlynum';
		$edit->llenadoi1->size =7;
		$edit->llenadoi1->maxlength =11;

		$edit->llenadof1 = new inputField('Llenadof','llenadof1');
		$edit->llenadof1->rule='numeric';
		$edit->llenadof1->css_class='inputonlynum';
		$edit->llenadof1->size =7;
		$edit->llenadof1->maxlength =11;

		$edit->tempi = new inputField('Tempi','tempi');
		$edit->tempi->rule='numeric';
		$edit->tempi->css_class='inputonlynum';
		$edit->tempi->size =7;
		$edit->tempi->maxlength =11;

		$edit->tempf = new inputField('Tempf','tempf');
		$edit->tempf->rule='numeric';
		$edit->tempf->css_class='inputonlynum';
		$edit->tempf->size =7;
		$edit->tempf->maxlength =11;

		$edit->tempi1 = new inputField('Tempi','tempi1');
		$edit->tempi1->rule='numeric';
		$edit->tempi1->css_class='inputonlynum';
		$edit->tempi1->size =7;
		$edit->tempi1->maxlength =11;

		$edit->tempf1 = new inputField('Tempf','tempf1');
		$edit->tempf1->rule='numeric';
		$edit->tempf1->css_class='inputonlynum';
		$edit->tempf1->size =7;
		$edit->tempf1->maxlength =11;

		$edit->presioni = new inputField('Presioni','presioni');
		$edit->presioni->rule='numeric';
		$edit->presioni->css_class='inputonlynum';
		$edit->presioni->size =7;
		$edit->presioni->maxlength =11;

		$edit->presionf = new inputField('Presionf','presionf');
		$edit->presionf->rule='numeric';
		$edit->presionf->css_class='inputonlynum';
		$edit->presionf->size =7;
		$edit->presionf->maxlength =11;

		$edit->presioni1 = new inputField('Presioni','presioni1');
		$edit->presioni1->rule='numeric';
		$edit->presioni1->css_class='inputonlynum';
		$edit->presioni1->size =7;
		$edit->presioni1->maxlength =11;

		$edit->presionf1 = new inputField('Presionf','presionf1');
		$edit->presionf1->rule='numeric';
		$edit->presionf1->css_class='inputonlynum';
		$edit->presionf1->size =7;
		$edit->presionf1->maxlength =11;

		$edit->lecturai = new inputField('Lecturai','lecturai');
		$edit->lecturai->rule='numeric';
		$edit->lecturai->css_class='inputonlynum';
		$edit->lecturai->size =7;
		$edit->lecturai->maxlength =11;

		$edit->lecturaf = new inputField('Lecturaf','lecturaf');
		$edit->lecturaf->rule='numeric';
		$edit->lecturaf->css_class='inputonlynum';
		$edit->lecturaf->size =7;
		$edit->lecturaf->maxlength =11;

		$edit->lecturai1 = new inputField('Lecturai','lecturai1');
		$edit->lecturai1->rule='numeric';
		$edit->lecturai1->css_class='inputonlynum';
		$edit->lecturai1->size =7;
		$edit->lecturai1->maxlength =11;

		$edit->lecturaf1 = new inputField('Lecturaf','lecturaf1');
		$edit->lecturaf1->rule='numeric';
		$edit->lecturaf1->css_class='inputonlynum';
		$edit->lecturaf1->size =7;
		$edit->lecturaf1->maxlength =11;

		$edit->litros = new inputField('Total Litros','litros');
		$edit->litros->rule='numeric';
		$edit->litros->css_class='inputonlynum';
		$edit->litros->size =7;
		$edit->litros->maxlength =11;

		$edit->build();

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
			$data['content']  =  $this->load->view('view_fcom', $conten, false);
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
		if (!$this->db->table_exists('fcom')) {
			$mSQL='
			CREATE TABLE fcom (
				numero    VARCHAR(15) NULL DEFAULT NULL,
				fecha     DATE NULL DEFAULT NULL,
				planta    INT(11) NULL DEFAULT NULL,
				chofer    INT(11) NULL DEFAULT NULL,
				vehiculo  INT(11) NULL DEFAULT NULL,
				llenadoi  DECIMAL(20,4) NULL DEFAULT 0,
				llenadof  DECIMAL(20,4) NULL DEFAULT 0,
				tempi     DECIMAL(20,4) NULL DEFAULT 0,
				tempf     DECIMAL(20,4) NULL DEFAULT 0,
				presioni  DECIMAL(20,4) NULL DEFAULT 0,
				presionf  DECIMAL(20,4) NULL DEFAULT 0,
				lecturai  DECIMAL(20,4) NULL DEFAULT 0,
				lecturaf  DECIMAL(20,4) NULL DEFAULT 0,
				litros    INT(11) NULL DEFAULT NULL,
				id        INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX itanque (numero)
			)
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC
		';
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('fcom');
		if(!in_array('llenadoi1',$campos)) $this->db->query('ALTER TABLE fcom ADD COLUMN llenadoi1 DECIMAL(20,4) NULL DEFAULT 0');
		if(!in_array('llenadof1',$campos)) $this->db->query('ALTER TABLE fcom ADD COLUMN llenadof1 DECIMAL(20,4) NULL DEFAULT 0');
		if(!in_array('tempi1',   $campos)) $this->db->query('ALTER TABLE fcom ADD COLUMN tempi1    DECIMAL(20,4) NULL DEFAULT 0');
		if(!in_array('tempf1',   $campos)) $this->db->query('ALTER TABLE fcom ADD COLUMN tempf1    DECIMAL(20,4) NULL DEFAULT 0');
		if(!in_array('presioni1',$campos)) $this->db->query('ALTER TABLE fcom ADD COLUMN presioni1 DECIMAL(20,4) NULL DEFAULT 0');
		if(!in_array('presionf1',$campos)) $this->db->query('ALTER TABLE fcom ADD COLUMN presionf1 DECIMAL(20,4) NULL DEFAULT 0');
		if(!in_array('lecturai1',$campos)) $this->db->query('ALTER TABLE fcom ADD COLUMN lecturai1 DECIMAL(20,4) NULL DEFAULT 0');
		if(!in_array('lecturaf1',$campos)) $this->db->query('ALTER TABLE fcom ADD COLUMN lecturaf1 DECIMAL(20,4) NULL DEFAULT 0');


	}
}

?>
