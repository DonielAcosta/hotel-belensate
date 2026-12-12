<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Tardet extends Controller {
	var $mModulo = 'TARDET';
	var $titp    = 'Modulo TARDET';
	var $tits    = 'Modulo TARDET';
	var $url     = 'finanzas/tardet/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'TARDET', $ventana=0, $this->titp  );
	}

	function index(){
		if ( !$this->datasis->iscampo('tardet','id') ) {
			$mSQL = "
				ALTER TABLE tardet
					ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER fechaini,
					DROP PRIMARY KEY,
					ADD UNIQUE INDEX `principal` (`tarjeta`, `concepto`),
					ADD PRIMARY KEY (id);
			";
			$this->db->query($mSQL);
		};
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
		$param['listados']    = $this->datasis->listados('TARDET', 'JQ');
		$param['otros']       = $this->datasis->otros('TARDET', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('tardet', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'tardet', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'tardet', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('tardet', $ngrid, $this->url );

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

		$grid->addField('tarjeta');
		$grid->label('Tarjeta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));

		$grid->addField('concepto');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 3 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 20 }',
		));

/*
		$grid->addField('pdmoncja');
		$grid->label('Pdmoncja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('pdcancja');
		$grid->label('Pdcancja');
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


		$grid->addField('pdmoncje');
		$grid->label('Pdmoncje');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('pdcancje');
		$grid->label('Pdcancje');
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


		$grid->addField('pdcoform');
		$grid->label('Pdcoform');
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


		$grid->addField('inicial');
		$grid->label('Inicial');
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

		$grid->addField('saldo');
		$grid->label('Saldo');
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
*/
		$grid->addField('enlace');
		$grid->label('Enlace');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));

		$grid->addField('fechaini');
		$grid->label('Fechaini');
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
		$grid->setAdd(    $this->datasis->sidapuede('TARDET','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('TARDET','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('TARDET','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('TARDET','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: tardetadd, editfunc: tardetedit, delfunc: tardetdel, viewfunc: tardetshow");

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
		$mWHERE = $grid->geneTopWhere('tardet');

		$response   = $grid->getData('tardet', array(array()), array(), false, $mWHERE, 'tarjeta,concepto' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM tardet WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('tardet', $data);
					echo "Registro Agregado";

					logusu('TARDET',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM tardet WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM tardet WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE tardet SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("tardet", $data);
				logusu('TARDET',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('tardet', $data);
				logusu('TARDET',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM tardet WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM tardet WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM tardet WHERE id=$id ");
				logusu('TARDET',"Registro ????? ELIMINADO");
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
			$("#fechaini").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'tardet');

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

		$edit->concepto = new inputField('Concepto','concepto');
		$edit->concepto->rule='';
		$edit->concepto->size =5;
		$edit->concepto->maxlength =3;

		$edit->concepto = new inputField("Concepto", "concepto");
		$edit->concepto->rule = "required|callback_chexiste";
		$edit->concepto->mode="autohide";
		$edit->concepto->size =5;
		$edit->concepto->maxlength=3;

		$edit->descrip = new inputField("Descripci&oacute;n","descrip");
		$edit->descrip->size =30;
		$edit->descrip->maxlength=20;
		$edit->descrip->rule = "required|strtoupper";

		$edit->tarjeta = new dropdownField("Tarjeta","tarjeta");
		$edit->tarjeta->options("SELECT tipo, CONCAT(tipo,' ', nombre) nombre FROM tarjeta ORDER BY tipo");
		$edit->tarjeta->style="width:180px";
		$edit->tarjeta->rule = "required";

		$edit->pdcoform = new inputField("Pdcoform","pdcoform");
		$edit->pdcoform->size =14;
		$edit->pdcoform->maxlength=11;
		$edit->pdcoform->css_class='inputnum';
		$edit->pdcoform->rule='integer';

		$edit->pdmoncje = new inputField("Pdmoncje","pdmoncje");
		$edit->pdmoncje->size =14;
		$edit->pdmoncje->maxlength=11;
		$edit->pdmoncje->css_class='inputnum';
		$edit->pdmoncje->rule='integer';

		$edit->pdcancje = new inputField("Pdcancje","pdcancje");
		$edit->pdcancje->size =14;
		$edit->pdcancje->maxlength=11;
		$edit->pdcancje->css_class='inputnum';
		$edit->pdcancje->rule='integer';

		$edit->inicial = new inputField("Inicial","inicial");
		$edit->inicial->size = 20;
		$edit->inicial->maxlength=17;
		$edit->inicial->css_class='inputnum';
		$edit->inicial->rule='numeric';

		$edit->saldo = new inputField("Saldo","saldo");
		$edit->saldo->size = 20;
		$edit->saldo->maxlength=17;
		$edit->saldo->css_class='inputnum';
		$edit->saldo->rule='numeric';

		$edit->enlace = new inputField("Enlace","enlace");
		$edit->enlace->size =7;
		$edit->enlace->maxlength=5;

		$edit->fechaini = new DateonlyField("Fecha","fechaini");
		$edit->fechaini->size = 12;

/*
		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =22;
		$edit->descrip->maxlength =20;

		$edit->pdmoncja = new inputField('Pdmoncja','pdmoncja');
		$edit->pdmoncja->rule='';
		$edit->pdmoncja->size =10;
		$edit->pdmoncja->maxlength =8;

		$edit->pdcancja = new inputField('Pdcancja','pdcancja');
		$edit->pdcancja->rule='integer';
		$edit->pdcancja->css_class='inputonlynum';
		$edit->pdcancja->size =13;
		$edit->pdcancja->maxlength =11;

		$edit->pdmoncje = new inputField('Pdmoncje','pdmoncje');
		$edit->pdmoncje->rule='';
		$edit->pdmoncje->size =10;
		$edit->pdmoncje->maxlength =8;

		$edit->pdcancje = new inputField('Pdcancje','pdcancje');
		$edit->pdcancje->rule='integer';
		$edit->pdcancje->css_class='inputonlynum';
		$edit->pdcancje->size =13;
		$edit->pdcancje->maxlength =11;

		$edit->pdcoform = new inputField('Pdcoform','pdcoform');
		$edit->pdcoform->rule='integer';
		$edit->pdcoform->css_class='inputonlynum';
		$edit->pdcoform->size =13;
		$edit->pdcoform->maxlength =11;

		$edit->tarjeta = new inputField('Tarjeta','tarjeta');
		$edit->tarjeta->rule='';
		$edit->tarjeta->size =4;
		$edit->tarjeta->maxlength =2;

		$edit->inicial = new inputField('Inicial','inicial');
		$edit->inicial->rule='numeric';
		$edit->inicial->css_class='inputnum';
		$edit->inicial->size =19;
		$edit->inicial->maxlength =17;

		$edit->saldo = new inputField('Saldo','saldo');
		$edit->saldo->rule='numeric';
		$edit->saldo->css_class='inputnum';
		$edit->saldo->size =19;
		$edit->saldo->maxlength =17;

		$edit->enlace = new inputField('Enlace','enlace');
		$edit->enlace->rule='';
		$edit->enlace->size =7;
		$edit->enlace->maxlength =5;
*/
		$edit->fechaini = new dateonlyField('Fechaini','fechaini');
		$edit->fechaini->rule='chfecha';
		$edit->fechaini->calendar=false;
		$edit->fechaini->size =10;
		$edit->fechaini->maxlength =8;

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
			$data['content']  =  $this->load->view('view_tardet', $conten, false);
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
		if (!$this->db->table_exists('tardet')) {
			$mSQL="CREATE TABLE `tardet` (
				concepto  CHAR(3)  NOT NULL DEFAULT '',
				descrip   CHAR(20) DEFAULT NULL,
				pdmoncja  DOUBLE   DEFAULT NULL,
				pdcancja  INT(11)  DEFAULT NULL,
				pdmoncje  DOUBLE   DEFAULT NULL,
				pdcancje  INT(11)  DEFAULT NULL,
				pdcoform  INT(11)  DEFAULT NULL,
				tarjeta   CHAR(2)  NOT NULL DEFAULT '',
				inicial   DECIMAL(17,2) DEFAULT '0.00',
				saldo     DECIMAL(17,2) DEFAULT '0.00',
				enlace    CHAR(5) DEFAULT NULL,
				fechaini  DATE DEFAULT NULL,
			  PRIMARY KEY (tarjeta,concepto)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('tardet');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

/*
class Tardet extends Controller {


	//******************************************************************
	//Layout en la Ventana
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
		$param['listados']    = $this->datasis->listados('TARDET', 'JQ');
		$param['otros']       = $this->datasis->otros('TARDET', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('tardet', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'tardet', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'tardet', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('tardet', $ngrid, $this->url );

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
	//Definicion del Grid y la Forma
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('concepto');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 3 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 20 }',
		));


		$grid->addField('pdmoncja');
		$grid->label('Pdmoncja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('pdcancja');
		$grid->label('Pdcancja');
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


		$grid->addField('pdmoncje');
		$grid->label('Pdmoncje');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('pdcancje');
		$grid->label('Pdcancje');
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


		$grid->addField('pdcoform');
		$grid->label('Pdcoform');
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

		$grid->addField('tarjeta');
		$grid->label('Tarjeta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));

		$grid->addField('inicial');
		$grid->label('Inicial');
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

		$grid->addField('saldo');
		$grid->label('Saldo');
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

		$grid->addField('enlace');
		$grid->label('Enlace');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));

		$grid->addField('fechaini');
		$grid->label('Fechaini');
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

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('TARDET','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('TARDET','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('TARDET','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('TARDET','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: tardetadd, editfunc: tardetedit, delfunc: tardetdel, viewfunc: tardetshow");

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
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('tardet');

		$response   = $grid->getData('tardet', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	//
	function setData()
	{
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$this->db->insert('tardet', $data);
				echo "Registro Agregado";

				logusu('TARDET',"Registro ????? INCLUIDO");
			} else
			echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			//unset($data['ubica']);
			$this->db->where('id', $id);
			$this->db->update('tardet', $data);
			logusu('TARDET',"Registro ????? MODIFICADO");
			echo "Registro Modificado";

		}elseif($oper == 'del') {
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM tardet WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			}else{
				$this->db->simple_query("DELETE FROM tardet WHERE id=$id ");
				logusu('TARDET',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		}
	}

  	function dataedit(){
		$this->rapyd->load('dataedit');

		$script ='
		$(function() {
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'tardet');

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

		$edit->concepto = new inputField("Concepto", "concepto");
		$edit->concepto->rule = "required|callback_chexiste";
		$edit->concepto->mode="autohide";
		$edit->concepto->size =5;
		$edit->concepto->maxlength=3;

		$edit->descripcion = new inputField("Descripci&oacute;n","descrip");
		$edit->descripcion->size =30;
		$edit->descripcion->maxlength=20;
		$edit->descripcion->rule = "required|strtoupper";

		$edit->tarjeta = new dropdownField("Tarjeta","tarjeta");
		$edit->tarjeta->options("SELECT tipo, nombre FROM tarjeta");
		$edit->tarjeta->style="width:180px";
		$edit->tarjeta->rule = "required";

		$edit->pdcoform = new inputField("Pdcoform","pdcoform");
		$edit->pdcoform->size =14;
		$edit->pdcoform->maxlength=11;
		$edit->pdcoform->css_class='inputnum';
		$edit->pdcoform->rule='integer';

		$edit->pdmoncje = new inputField("Pdmoncje","pdmoncje");
		$edit->pdmoncje->size =14;
		$edit->pdmoncje->maxlength=11;
		$edit->pdmoncje->css_class='inputnum';
		$edit->pdmoncje->rule='integer';

		$edit->pdcancje = new inputField("Pdcancje","pdcancje");
		$edit->pdcancje->size =14;
		$edit->pdcancje->maxlength=11;
		$edit->pdcancje->css_class='inputnum';
		$edit->pdcancje->rule='integer';

		$edit->inicial = new inputField("Inicial","inicial");
		$edit->inicial->size = 20;
		$edit->inicial->maxlength=17;
		$edit->inicial->css_class='inputnum';
		$edit->inicial->rule='numeric';

		$edit->saldo = new inputField("Saldo","saldo");
		$edit->saldo->size = 20;
		$edit->saldo->maxlength=17;
		$edit->saldo->css_class='inputnum';
		$edit->saldo->rule='numeric';

		$edit->enlace = new inputField("Enlace","enlace");
		$edit->enlace->size =7;
		$edit->enlace->maxlength=5;

		$edit->fechaini = new DateonlyField("Fecha","fechaini");
		$edit->fechaini->size = 12;

		//$edit->buttons("modify", "save", "undo", "delete", "back");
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
			//$data['content']  =  $this->load->view('view_tardet', $conten, false);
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
		$codigo=$do->get('concepto');
		$nombre=$do->get('descrip');
		logusu('tardet',"CODIGO $codigo $nombre CREADO");
	}

	function _post_update($do){
		$codigo=$do->get('concepto');
		$nombre=$do->get('descrip');
		logusu('tardet',"CODIGO $codigo $nombre  MODIFICADO");
	}

	function _post_delete($do){
		$codigo=$do->get('concepto');
		$nombre=$do->get('descrip');
		logusu('tardet',"CODIGO $codigo $nombre  ELIMINADO");
	}

	function chexiste($codigo){
		$codigo=$this->input->post('concepto');
		$check=$this->datasis->dameval("SELECT COUNT(*) FROM tardet WHERE concepto='$codigo'");
		if($check > 0){
			$tardet=$this->datasis->dameval("SELECT descrip FROM tardet WHERE concepto='$codigo'");
			$this->validation->set_message('chexiste',"El codigo $codigo ya existe para  $tardet");
			return FALSE;
		}else {
  		return TRUE;
		}
	} 
}*/
