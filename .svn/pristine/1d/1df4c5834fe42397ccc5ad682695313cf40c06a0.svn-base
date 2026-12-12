<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Cpor extends Controller {
	var $mModulo = 'CPOR';
	var $titp    = 'Modulo Porcentajes';
	var $tits    = 'Modulo Porcentajes';
	var $url     = 'ventas/cpor/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CPOR', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'19Y','titulo'=>'Porcentajes','mensaje'=>'Porcentajes','panel'=>'CASA CAMBIO','ejecutar'=>'ventas/cpor','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>640,'alto'=>840));
		$this->datasis->modintramenu( 840, 640, substr($this->url,0,-1) );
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
		$param['listados']    = $this->datasis->listados('CPOR', 'JQ');
		$param['otros']       = $this->datasis->otros('CPOR', 'JQ');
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
	function bodyscript( $grid0,$grid1 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('cpor', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'cpor', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'cpor', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('cpor', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '360', '380' );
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

						$("#codigo").val(ret.codigo);
						$("#codigo").focus();
						$("#codigo").change();
				}else{
					$.prompt("<h1>Debe seleccionar una moneda primero</h1>");
				}
			});
		};';

		$bodyscript .= '
		function itmoneedit(){
			var id = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
			$.post("'.site_url($this->url.'dataeditit/modify').'/"+id,
			function(data){
				if(id){
					var ret = $("#newapi'.$grid1.'").getRowData(id);

					$("#fedita").html(data);
					$("#fedita").dialog("open");
				}else{
					$.prompt("<h1>Debe seleccionar una moneda primero</h1>");
				}
			});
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

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('CPOR','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('CPOR','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('CPOR','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('CPOR','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: cporadd, editfunc: cporedit, delfunc: cpordel, viewfunc: cporshow");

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
		$mWHERE = $grid->geneTopWhere('cpor');

		$response   = $grid->getData('cpor', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM cpor WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('cpor', $data);
					echo "Registro Agregado";

					logusu('CPOR',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM cpor WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM cpor WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE cpor SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("cpor", $data);
				logusu('CPOR',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('cpor', $data);
				logusu('CPOR',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM cpor WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM cpor WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM cpor WHERE id=$id ");
				logusu('CPOR',"Registro ????? ELIMINADO");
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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));

		$grid->addField('epais');
		$grid->label('Env.Pais');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));

		$grid->addField('emone');
		$grid->label('Env.Mone');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));

		$grid->addField('rpais');
		$grid->label('Rev.Pais');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));

		$grid->addField('rmone');
		$grid->label('Rev.Mone');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));

		$grid->addField('porc');
		$grid->label('%');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));

		$grid->addField('desde');
		$grid->label('Desde');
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

		$grid->addField('hasta');
		$grid->label('Hasta');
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
		$moneda   = $this->datasis->dameval("SELECT codigo FROM cpor WHERE id=${id}");
		$dbmoneda = $this->db->escape($moneda);
		$grid     = $this->jqdatagrid;
		$mSQL     = "SELECT * FROM itcpor WHERE codigo=${dbmoneda} ORDER BY id ASC";
		$response = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult($response);
		echo $rs;
	}

	//******************************************************************
	// Detalle
	function dataeditit(){
		$this->rapyd->load('dataedit');

		$script= '$(function() {
			$(".inputnum").numeric(".");
		});';

		$edit = new DataEdit('', 'itcpor');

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

		$edit->codigo = new dropdownField('Codigo', 'codigo');
		$edit->codigo->style='width:140px;';
		$edit->codigo->rule	='required';
		$edit->codigo->option('','Seleccionar');
		$edit->codigo->options('SELECT TRIM(codigo) AS c, TRIM(descrip) AS d FROM cpor');
		$edit->codigo->mode = 'autohide';

		$edit->epais = new dropdownField('Pais que Envia', 'epais');
		$edit->epais->style  ='width:140px;';
		$edit->epais->option('','Seleccionar');
		$edit->epais->options('SELECT TRIM(codigo) AS c, TRIM(nombre) AS d FROM pais');
		$edit->epais->mode = 'autohide';

		$edit->emone = new dropdownField('Moneda que Envia', 'emone');
		$edit->emone->style ='width:140px;';
		$edit->emone->rule	='required';
		$edit->emone->option('','Seleccionar');
		$edit->emone->option('VES','BOLIVARES');
		$edit->emone->options('SELECT TRIM(moneda) AS c, TRIM(descrip) AS d FROM tasas WHERE activo=\'S\'');
		$edit->emone->mode = 'autohide';

		$edit->rpais = new dropdownField('Pais que Recibe', 'rpais');
		$edit->rpais->style  ='width:140px;';
		$edit->rpais->option('','Seleccionar');
		$edit->rpais->options('SELECT TRIM(codigo) AS c, TRIM(nombre) AS d FROM pais');
		$edit->rpais->mode = 'autohide';

		$edit->rmone = new dropdownField('Moneda que Recibe', 'rmone');
		$edit->rmone->style ='width:140px;';
		$edit->rmone->style	='required';
		$edit->rmone->option('','Seleccionar');
		$edit->rmone->option('VES','BOLIVARES');
		$edit->rmone->options('SELECT TRIM(moneda) AS c, TRIM(descrip) AS d FROM tasas WHERE activo=\'S\'');
		$edit->rmone->mode = 'autohide';

		$edit->porc = new inputField('Porcentaje %','porc');
		$edit->porc->rule='required|mayorcero|numeric';
		$edit->porc->css_class='inputnum';
		$edit->porc->size = 5;
		$edit->porc->maxlength = 5;

		$edit->desde = new inputField('Monto Mayor a','desde');
		$edit->desde->rule='required|mayorcero|numeric';
		$edit->desde->css_class='inputnum';
		$edit->desde->size = 20;
		$edit->desde->maxlength = 18;

		$edit->hasta = new inputField('Monto Menor a','hasta');
		$edit->hasta->rule='required|mayorcero|numeric';
		$edit->hasta->css_class='inputnum';
		$edit->hasta->size = 20;
		$edit->hasta->maxlength = 18;

		$edit->base = new  dropdownField ('Base de Calculo', 'base');
		$edit->base->rule = 'required';
		$edit->base->style= 'width:100px;';
		$edit->base->option('M','MONTO');
		$edit->base->option('T','TASA');
		$edit->base->insertValue = 'N';

		$edit->direcc = new  dropdownField ('Direccion de Calculo', 'direcc');
		$edit->direcc->rule = 'required';
		$edit->direcc->style= 'width:100px;';
		$edit->direcc->option('A','ARRIBA DE LA TASA');
		$edit->direcc->option('D','DEBAJO DE LA TASA');
		$edit->direcc->option('N','NINGUNA');
		$edit->direcc->insertValue = 'N';

		//$edit->usuario = new autoUpdateField('usuario',$this->secu->usuario(),$this->secu->usuario());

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

		$edit = new DataEdit('', 'cpor');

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
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =52;
		$edit->descrip->maxlength =50;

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
			//$data['content']  =  $this->load->view('view_cpor', $conten, false);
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
		if (!$this->db->table_exists('cpor')) {
			$mSQL="CREATE TABLE `itcpor` (
				`codigo` CHAR(15) NOT NULL DEFAULT '' COMMENT 'codigo de tabla cpor' COLLATE 'utf8mb4_general_ci',
				`epais` CHAR(5) NOT NULL DEFAULT '' COMMENT 'pais que envia' COLLATE 'latin1_swedish_ci',
				`emone` CHAR(3) NOT NULL DEFAULT '' COMMENT 'moneda que envia' COLLATE 'latin1_swedish_ci',
				`rpais` CHAR(5) NOT NULL DEFAULT '' COMMENT 'pais que recibe' COLLATE 'latin1_swedish_ci',
				`rmone` CHAR(3) NOT NULL DEFAULT '' COMMENT 'moneda que recibe' COLLATE 'latin1_swedish_ci',
				`porc` DECIMAL(19,2) NOT NULL DEFAULT '0.00' COMMENT 'recibe porcentaje',
				`desde` DECIMAL(19,2) NOT NULL DEFAULT '0.00' COMMENT 'envia a partir de',
				`hasta` DECIMAL(19,2) NOT NULL DEFAULT '0.00' COMMENT 'envia hasta',
				`base` CHAR(1) NOT NULL DEFAULT 'M' COMMENT 'base del porcentaje (M)monto, (T)tasa' COLLATE 'utf8mb4_general_ci',
				`direcc` CHAR(1) NOT NULL DEFAULT 'N' COMMENT '(A)por arriba de la tasa, (D)debajo de la tasa,(N)nada' COLLATE 'utf8mb4_general_ci',
				`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `codigo` (`codigo`) USING BTREE
			)
			COMMENT='Detalles de porcentajes casa de cambio'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('cpor');
		//if(!in_array('<#campo#>',$campos)){ }

		//Agrega monedas principales
		$mSQL	= "SELECT COUNT(*) FROM cpor";
		$count	= $this->datasis->dameval($mSQL);
		if($count==0){
			$data = array();
			$data['codigo'] = 'ZE-PM-BN';
			$data['descrip']= 'DOLARES, USA (ZELLE), PANAMA Y BINANCE';
			$this->db->insert('cpor', $data);

			$data = array();
			$data['codigo'] = 'PAYPAL';
			$data['descrip']= 'DOALRES PAYPAL';
			$this->db->insert('cpor', $data);

			$data = array();
			$data['codigo'] = 'ECUADOR';
			$data['descrip']= 'TASA ECUADOR';
			$this->db->insert('cpor', $data);

			$data = array();
			$data['codigo'] = 'COLOMBIA';
			$data['descrip']= 'TASA COLOMBIA';
			$this->db->insert('cpor', $data);

			$data = array();
			$data['codigo'] = 'CHILE';
			$data['descrip']= 'TASA CHILE';
			$this->db->insert('cpor', $data);

			$data = array();
			$data['codigo'] = 'ESPANA';
			$data['descrip']= 'TASA ESPANA';
			$this->db->insert('cpor', $data);

			$mSQL = 'TRUNCATE TABLE itcpor';
			$this->db->query($mSQL);
			
			//De USD a USD
			$data = array();
			$data['codigo']	= 'ZE-PM-BN';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 7;
			$data['desde']	= 20;
			$data['hasta']	= 99;
			$this->db->insert('itcpor', $data);

			$data = array();
			$data['codigo']	= 'ZE-PM-BN';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 5;
			$data['desde']	= 100;
			$data['hasta']	= 499;
			$this->db->insert('itcpor', $data);

			$data = array();
			$data['codigo']	= 'ZE-PM-BN';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 4;
			$data['desde']	= 500;
			$data['hasta']	= 999;
			$this->db->insert('itcpor', $data);

			$data = array();
			$data['codigo']	= 'ZE-PM-BN';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 3;
			$data['desde']	= 1000;
			$data['hasta']	= 1000000;
			$this->db->insert('itcpor', $data);

			//De USD a USD
			$data = array();
			$data['codigo']	= 'PAYPAL';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 13;
			$data['desde']	= 20;
			$data['hasta']	= 99;
			$this->db->insert('itcpor', $data);

			$data = array();
			$data['codigo']	= 'PAYPAL';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 12;
			$data['desde']	= 100;
			$data['hasta']	= 499;
			$this->db->insert('itcpor', $data);

			$data = array();
			$data['codigo']	= 'PAYPAL';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 11;
			$data['desde']	= 500;
			$data['hasta']	= 1000000;
			$this->db->insert('itcpor', $data);

			//De USD a USD
			$data = array();
			$data['codigo']	= 'ECUADOR';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 10;
			$data['desde']	= 1;
			$data['hasta']	= 1000000;
			$this->db->insert('itcpor', $data);

			//De COP a COP
			$data = array();
			$data['codigo']	= 'COLOMBIA';
			$data['epais']	= '';
			$data['emone']	= 'COP';
			$data['rpais']	= '';
			$data['rmone']	= 'COP';
			$data['porc']	= 5;
			$data['desde']	= 1;
			$data['hasta']	= 100000000;
			$this->db->insert('itcpor', $data);

			//De COP a USD
			$data = array();
			$data['codigo']	= 'COLOMBIA';
			$data['epais']	= '';
			$data['emone']	= 'COP';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 5;
			$data['desde']	= 1;
			$data['hasta']	= 100000000;
			$data['base']	= 'T';
			$data['direcc']	= 'A';
			$this->db->insert('itcpor', $data);

			//De USD a COP
			$data = array();
			$data['codigo']	= 'COLOMBIA';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'COP';
			$data['porc']	= 5;
			$data['desde']	= 1;
			$data['hasta']	= 100000000;
			$data['base']	= 'T';
			$data['direcc']	= 'D';
			$this->db->insert('itcpor', $data);

			//De CLP a USD
			$data = array();
			$data['codigo']	= 'CHILE';
			$data['epais']	= '';
			$data['emone']	= 'CLP';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 10;
			$data['desde']	= 1;
			$data['hasta']	= 100000000;
			$data['base']	= 'T';
			$data['direcc']	= 'A';
			$this->db->insert('itcpor', $data);

			//De USD a CLP
			$data = array();
			$data['codigo']	= 'CHILE';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'CLP';
			$data['porc']	= 10;
			$data['desde']	= 1;
			$data['hasta']	= 100000000;
			$data['base']	= 'T';
			$data['direcc']	= 'D';
			$this->db->insert('itcpor', $data);

			//De EUR a USD
			$data = array();
			$data['codigo']	= 'ESPANA';
			$data['epais']	= '';
			$data['emone']	= 'EUR';
			$data['rpais']	= '';
			$data['rmone']	= 'USD';
			$data['porc']	= 3;
			$data['desde']	= 1;
			$data['hasta']	= 1000000;
			$this->db->insert('itcpor', $data);

			//De USD a EUR
			$data = array();
			$data['codigo']	= 'ESPANA';
			$data['epais']	= '';
			$data['emone']	= 'USD';
			$data['rpais']	= '';
			$data['rmone']	= 'EUR';
			$data['porc']	= 5;
			$data['desde']	= 1;
			$data['hasta']	= 1000000;
			$this->db->insert('itcpor', $data);
		}
	}
}

?>