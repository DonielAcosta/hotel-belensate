<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Tasas extends Controller {
	var $mModulo = 'TASAS';
	var $titp    = 'Modulo Tasas Casa de Cambio';
	var $tits    = 'Modulo Tasas Casa de Cambio';
	var $url     = 'ventas/tasas/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'TASAS', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'19X','titulo'=>'Tasas','mensaje'=>'Tasas','panel'=>'CASA CAMBIO','ejecutar'=>'ventas/tasas','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>600,'alto'=>800));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		/*
		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();*/

		$grid = $this->defgrid();
		//$grid->setHeight('185');
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('160');
		$param['grids'][] = $grid1->deploy();

		//Funciones que ejecutan los botones
		/*
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);*/

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		//$grid->wbotonadd(array("id"=>"funcion",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Ejemplo"));

		//Panel Central
		$centerpanel = $grid->centerpanel($id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'],true);

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('TASAS', 'JQ');
		$param['otros']       = $this->datasis->otros('TASAS', 'JQ');
		$param['centerpanel']  = $centerpanel;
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

		$bodyscript .= $this->jqdatagrid->bsshow('tasas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'tasas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'tasas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('tasas', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '
		function itmoneadd(){
			$.post("'.site_url($this->url.'dataeditit/create').'",
			function(data){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").getRowData(id);

						$("#fedita").html(data);
						$("#fedita").dialog("open");

						$("#moneda").val(ret.moneda);
						$("#cambio").focus();
						$("#moneda").change();
				}else{
					$.prompt("<h1>Debe seleccionar una moneda primero</h1>");
				}
			});
		};';

		$bodyscript .= '
		function itmoneedit(){
			
		};';

		$bodyscript .= '
		function itmonedel(){
			
		};';

		$bodyscript .= '
		function itmoneshow(){
			
		};';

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

		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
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


		$grid->addField('activo');
		$grid->label('Activo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('simbolo');
		$grid->label('Simbolo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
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

		$grid->setOnSelectRow('
			function(id){
				if(id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('TASAS','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('TASAS','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('TASAS','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('TASAS','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: tasasadd, editfunc: tasasedit, delfunc: tasasdel, viewfunc: tasasshow");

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
		$mWHERE = $grid->geneTopWhere('tasas');

		$response   = $grid->getData('tasas', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM tasas WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('tasas', $data);
					echo "Registro Agregado";

					logusu('TASAS',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM tasas WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM tasas WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE tasas SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("tasas", $data);
				logusu('TASAS',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('tasas', $data);
				logusu('TASAS',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM tasas WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM tasas WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM tasas WHERE id=$id ");
				logusu('TASAS',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
		));


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
		));

		$grid->addField('tcompbs');
		$grid->label('Compra BS');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));

		$grid->addField('tventbs');
		$grid->label('Venta BS');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));

		/*
		$grid->addField('tventusd');
		$grid->label('Venta $');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));


		$grid->addField('tcompusd');
		$grid->label('Compra $');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));*/

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setShrinkToFit('false');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");


		$grid->setOndblClickRow('');
		$grid->setAdd(    $this->datasis->sidapuede('MONE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('MONE','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('MONE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('MONE','BUSQUEDA%'));

		$grid->setRowNum(100);
		$grid->setBarOptions('addfunc: itmoneadd, editfunc: itmoneedit, delfunc: itmonedel, viewfunc: itmoneshow');

		$grid->setUrlput(site_url($this->url.'setdatait/'));
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait(){

	}

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdatait($id = 0){
		if($id === 0){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM tasas");
		}
		if(empty($id)) return '';
		$moneda   = $this->datasis->dameval("SELECT moneda FROM tasas WHERE id=${id}");
		$dbmoneda = $this->db->escape($moneda);
		$grid     = $this->jqdatagrid;
		$mSQL     = "SELECT * FROM ittasas WHERE moneda=${dbmoneda} ORDER BY fecha DESC";
		$response = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult($response);
		echo $rs;
	}

	//******************************************************************
	// Detalle
	function dataeditit(){
		$this->rapyd->load('dataedit');

		$script= '$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$edit = new DataEdit('', 'ittasas');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_itinsert');
		$edit->post_process('update','_post_itupdate');
		$edit->post_process('delete','_post_itdelete');
		$edit->pre_process( 'insert', '_pre_itinsert');
		$edit->pre_process( 'update', '_pre_itupdate');
		$edit->pre_process( 'delete', '_pre_itdelete');

		$edit->moneda = new dropdownField('Moneda', 'moneda');
		$edit->moneda->style  ='width:140px;';
		$edit->moneda->option('','Seleccionar');
		$edit->moneda->options('SELECT TRIM(moneda) AS c, TRIM(descrip) AS d FROM tasas WHERE activo=\'S\'');
		$edit->moneda->mode = 'autohide';

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->size =8;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue=date('Y-m-d');
		$edit->fecha->calendar = false;

		$edit->tcompbs = new inputField('Tasa Compra BS','tcompbs');
		$edit->tcompbs->rule='required|mayorcero|numeric';
		$edit->tcompbs->css_class='inputnum';
		$edit->tcompbs->size = 20;
		$edit->tcompbs->maxlength = 18;

		$edit->tventbs = new inputField('Tasa Venta Bs','tventbs');
		$edit->tventbs->rule='required|mayorcero|numeric';
		$edit->tventbs->css_class='inputnum';
		$edit->tventbs->size = 20;
		$edit->tventbs->maxlength = 18;

		/*
		$edit->tventusd = new inputField('Tasa Venta $','tventusd');
		$edit->tventusd->rule='required|mayorcero|numeric';
		$edit->tventusd->css_class='inputnum';
		$edit->tventusd->size = 20;
		$edit->tventusd->maxlength = 18;

		$edit->tcompusd = new inputField('Tasa Compra $','tcompusd');
		$edit->tcompusd->rule='required|mayorcero|numeric';
		$edit->tcompusd->css_class='inputnum';
		$edit->tcompusd->size = 20;
		$edit->tcompusd->maxlength = 18;*/

		$edit->usuario = new autoUpdateField('usuario',$this->secu->usuario(),$this->secu->usuario());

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
		}
	}

	function _post_itinsert($do){
		$id		= $do->get('id');
		
		//Llena campo hora
		$hora 	= date('H:i:s');
		$this->db->set('hora', $hora);
		$this->db->where('id', $id);
		$this->db->update('ittasas');
	}

	function _post_itupdate($do){
		
	}

	function _post_itdelete($do){
		
	}

	function _pre_itinsert($do){
		
	}

	function _pre_itupdate($do){
		
	}

	function _pre_itdelete($do){
		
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

		$edit = new DataEdit('', 'tasas');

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

		$edit->moneda = new inputField('Moneda','moneda');
		$edit->moneda->rule='';
		$edit->moneda->size =5;
		$edit->moneda->maxlength =3;

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =22;
		$edit->descrip->maxlength =20;

		$edit->activo = new checkboxField('Activo', 'activo', 'S','N');
		$edit->activo->insertValue='S';
		$edit->activo->rule='enum[S,N]';

		$edit->simbolo = new dropdownField('Simbolo', 'simbolo');
		$edit->simbolo->style='width:100px;';
		$edit->simbolo->option('$','$');
		$edit->simbolo->option('Bs','Bs');
		$edit->simbolo->option('€','€');
		$edit->simbolo->option('R$','R$');
		$edit->simbolo->option('B/.','B/.');
		$edit->simbolo->option('ƒ','ƒ');
		$edit->simbolo->option('S/','S/');
		$edit->simbolo->option('$U','$U');
		$edit->simbolo->option('₲','₲');
		$edit->simbolo->option('Q','Q');
		$edit->simbolo->option('₡','₡');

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
			//$data['content']  =  $this->load->view('view_tasas', $conten, false);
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
		if (!$this->db->table_exists('tasas')) {
			$mSQL="CREATE TABLE `tasas` (
				`moneda` CHAR(3) NOT NULL DEFAULT '' COMMENT 'Codigo de la moneda',
				`descrip` CHAR(20) NOT NULL DEFAULT '' COMMENT 'Descripcion de la moneda',
				`activo` CHAR(1) NOT NULL DEFAULT 'S' COMMENT '(S/N) Moneda activa para ser usada',
				`simbolo` CHAR(3) NOT NULL DEFAULT '' COMMENT 'Simbolo de la moneda',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `moneda` (`moneda`) USING BTREE
			)
			COMMENT='Tasas para casa de cambio'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('ittasas')) {
			$mSQL="CREATE TABLE `ittasas` (
				`moneda` CHAR(3) NOT NULL DEFAULT '' COMMENT 'Codigo de la moneda',
				`tventbs` DECIMAL(19,0) NOT NULL DEFAULT '0' COMMENT 'Tasa Bs para la venta',
				`tcompbs` DECIMAL(19,0) NOT NULL DEFAULT '0' COMMENT 'Tasa BS para la compra',
				`tventusd` DECIMAL(19,0) NOT NULL DEFAULT '0' COMMENT 'Tasa en dolares para la venta',
				`tcompusd` DECIMAL(19,0) NOT NULL DEFAULT '0' COMMENT 'Tasa en dolares para la compra',
				`fecha` DATE NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de la tasa',
				`hora` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'Hora de registro',
				`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `moneda` (`moneda`) USING BTREE
			)
			COMMENT='Detalle de tasas para casa de cambio'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		//Agrega monedas principales
		$mSQL	= "SELECT COUNT(*) FROM tasas";
		$count	= $this->datasis->dameval($mSQL);
		if($count==0){
			$data = array();
			$data['moneda']		= 'USD';
			$data['descrip']	= 'DOLAR AMERICANO';
			$data['activo'] 	= 'S';
			$data['simbolo']	= '$';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'ARS';
			$data['descrip']	= 'PESO ARGENTINO';
			$data['activo'] 	= 'S';
			$data['simbolo']	= '$';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'BOB';
			$data['descrip']	= 'BOLIVIANO';
			$data['activo'] 	= 'S';
			$data['simbolo']	= 'Bs.';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'BRL';
			$data['descrip']	= 'REAL BRASIL';
			$data['activo'] 	= 'S';
			$data['simbolo']	= 'R$';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'CLP';
			$data['descrip']	= 'PESO CHILENO';
			$data['activo'] 	= 'S';
			$data['simbolo']	= '$';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'COP';
			$data['descrip']	= 'PESO COLOMBIANO';
			$data['activo'] 	= 'S';
			$data['simbolo']	= '$';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'CRC';
			$data['descrip']	= 'COLON COSTARICA';
			$data['activo'] 	= 'S';
			$data['simbolo']	= '₡';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'CUP';
			$data['descrip']	= 'PESO CUBANO';
			$data['activo'] 	= 'S';
			$data['simbolo']	= '₡';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'EUR';
			$data['descrip']	= 'EURO';
			$data['activo'] 	= 'S';
			$data['simbolo']	= '€';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'GTQ';
			$data['descrip']	= 'GUATEMALA';
			$data['activo'] 	= 'S';
			$data['simbolo']	= 'Q';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'HNL';
			$data['descrip']	= 'HONDURAS';
			$data['activo'] 	= 'S';
			$data['simbolo']	= 'L';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'JMD';
			$data['descrip']	= 'DOLAR JAMAICA';
			$data['activo'] 	= 'S';
			$data['simbolo']	= '$';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'MXN';
			$data['descrip']	= 'PESO MEXICANO';
			$data['activo'] 	= 'S';
			$data['simbolo']	= '$';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'NIO';
			$data['descrip']	= 'CORDOBA NICARAGUA';
			$data['activo'] 	= 'S';
			$data['simbolo']	= 'C$';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'PAB';
			$data['descrip']	= 'BALBOA PANAMA';
			$data['activo'] 	= 'S';
			$data['simbolo']	= 'B/.';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'PEN';
			$data['descrip']	= 'NUEVO SOL PERO';
			$data['activo'] 	= 'S';
			$data['simbolo']	= 'S/.';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'BIN';
			$data['descrip']	= 'BINANCE';
			$data['activo'] 	= 'S';
			$data['simbolo']	= 'BIN';
			$this->db->insert('tasas', $data);

			$data = array();
			$data['moneda']		= 'PYP';
			$data['descrip']	= 'PAYPAL';
			$data['activo'] 	= 'S';
			$data['simbolo']	= 'PYP';
			$this->db->insert('tasas', $data);
		}
	}
}

?>
