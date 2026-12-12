<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Afdeta extends Controller {
	var $mModulo = 'AFDETA';
	var $titp    = 'ACTIVOS FIJOS';
	var $tits    = 'ACTIVOS FIJOS';
	var $url     = 'afijos/afdeta/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'AFDETA', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'620','titulo'=>'Activos Fijos','mensaje'=>'Activos Fijos','panel'=>'Activos Fijos','ejecutar'=>'afijos/afdeta','target'=>'popu','visible'=>'S','pertenece'=>'6','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 900, 700, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array("id"=>"fgrupo",   "img"=>"images/engrana.png",  "alt" => "Grupos de Activos",  "label"=>"Grupos",      'tema'=>'proteo'));
		$grid->wbotonadd(array("id"=>"ffami",    "img"=>"images/engrana.png",  "alt" => "Familia de Activos", "label"=>"Familias",    'tema'=>'proteo'));
		$grid->wbotonadd(array("id"=>"fubica",   "img"=>"images/engrana.png",  "alt" => "Ubicaciones",        "label"=>"Ubicaciones", 'tema'=>'proteo'));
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
		$param['listados']    = $this->datasis->listados('AFDETA', 'JQ');
		$param['otros']       = $this->datasis->otros('AFDETA', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones    A-000351  A-000351
	//
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('afdeta', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'afdeta', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'afdeta', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('afdeta', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '560', '800' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';


		// Forma de Grupos
		$bodyscript .= '
		$("#fgrupo").click(function(){
			$.post("'.site_url('afijos/afdeta/fgrupoform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog({height: 450, width: 510, title: "fgrupo"});
				$("#fshow").dialog( "open" );
			});
		});';


		// Forma de Familia
		$bodyscript .= '
		$("#ffami").click(function(){
			$.post("'.site_url('afijos/afdeta/ffamiform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog({height: 450, width: 510, title: "ffami"});
				$("#fshow").dialog( "open" );
			});
		});';

		// Forma de Ubicaciones
		$bodyscript .= '
		$("#fubica").click(function(){
			$.post("'.site_url('afijos/afdeta/fubicaform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog({height: 450, width: 510, title: "fubica"});
				$("#fshow").dialog( "open" );
			});
		});';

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
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('fcompra');
		$grid->label('F.Compra');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('ncompra');
		$grid->label('Nro. Compra');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('incorpora');
		$grid->label('Incorporacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('vidautil');
		$grid->label('Vida Util');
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


		$grid->addField('residual');
		$grid->label('V. Residual');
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


		$grid->addField('costo');
		$grid->label('Costo');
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


		$grid->addField('depacum');
		$grid->label('Dep.Acum');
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


		$grid->addField('valorl');
		$grid->label('Valor Libro');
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


		$grid->addField('valora');
		$grid->label('Valor Actual');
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


		$grid->addField('afectacont');
		$grid->label('Afecta Cont');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('ubicacion');
		$grid->label('Ubicacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('ficha');
		$grid->label('Ficha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));

		$grid->addField('marca');
		$grid->label('Marca');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('modelo');
		$grid->label('Modelo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('serial1');
		$grid->label('Serial1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('serial2');
		$grid->label('Serial2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('serial3');
		$grid->label('Serial3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('matricula');
		$grid->label('Matricula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('responsable');
		$grid->label('Responsable');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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


		$grid->addField('origen');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('retiro');
		$grid->label('Fecha de Retiro');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('motivo');
		$grid->label('Motivo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('grupo');
		$grid->label('Grupo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));

		$grid->addField('familia');
		$grid->label('Familia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));

		$grid->addField('cuentaa');
		$grid->label('Cuentaa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('cuentad');
		$grid->label('Cuentad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('cuentac');
		$grid->label('Cuentac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'true'
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit ("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('AFDETA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('AFDETA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('AFDETA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('AFDETA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: afdetaadd, editfunc: afdetaedit, delfunc: afdetadel, viewfunc: afdetashow");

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
		$mWHERE = $grid->geneTopWhere('view_afdeta');

		$response   = $grid->getData('view_afdeta', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM afdeta WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('afdeta', $data);
					echo "Registro Agregado";

					logusu('AFDETA',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM afdeta WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM afdeta WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE afdeta SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("afdeta", $data);
				logusu('AFDETA',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('afdeta', $data);
				logusu('AFDETA',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM afdeta WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM afdeta WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM afdeta WHERE id=$id ");
				logusu('AFDETA',"Registro ????? ELIMINADO");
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
			$("#fcompra").datepicker({dateFormat:"dd/mm/yy"});
			$("#incorpora").datepicker({dateFormat:"dd/mm/yy"});
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#retiro").datepicker({dateFormat:"dd/mm/yy"});
			$("#udepre").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'afdeta');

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
		$edit->codigo->size =18;
		$edit->codigo->maxlength =20;
		$edit->codigo->mode = 'autohide';

		$edit->descrip = new inputField('Descrip.','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =42;
		$edit->descrip->maxlength =100;

		$edit->ficha = new textareaField('Ficha','ficha');
		$edit->ficha->rule='';
		$edit->ficha->cols = 39;
		$edit->ficha->rows = 2;

		$edit->fcompra = new dateonlyField('F.Compra','fcompra');
		$edit->fcompra->rule='chfecha';
		$edit->fcompra->calendar=false;
		$edit->fcompra->size =10;
		$edit->fcompra->maxlength =8;

		$edit->ncompra = new inputField('No Compra','ncompra');
		$edit->ncompra->rule='';
		$edit->ncompra->size =16;
		$edit->ncompra->maxlength =20;

		$edit->incorpora = new dateonlyField('Incorporado','incorpora');
		$edit->incorpora->rule='chfecha';
		$edit->incorpora->calendar=false;
		$edit->incorpora->size =10;
		$edit->incorpora->maxlength =8;

		$edit->vidautil = new inputField('Vida util','vidautil');
		$edit->vidautil->rule='integer';
		$edit->vidautil->css_class='inputonlynum';
		$edit->vidautil->size =8;
		$edit->vidautil->maxlength =8;

		$edit->idgr = new dropdownField('Grupo','descrip');
		$edit->idgr->style='width:150px;white-space:nowrap;';
		$edit->idgr->option('','Grupos');
		$edit->idgr->options('SELECT id, descrip FROM afgr ORDER BY descrip');
		$edit->idgr->rule ='required';


		$edit->idfami = new dropdownField('Familia','idfami');
		$edit->idfami->style='width:150px;white-space:nowrap;';
		$edit->idfami->option('','Familias');
		$edit->idfami->options('SELECT id, nombre FROM afami ORDER BY nombre');

		$edit->ubica = new dropdownField('Ubicacion','ubica');
		$edit->ubica->style='width:150px;white-space:nowrap;';
		$edit->ubica->option('','Ubicaciones');
		$edit->ubica->options('SELECT id, ubicacion FROM afubica ORDER BY ubicacion');

		$edit->origen = new dropdownField('Origen','origen');
		$edit->origen->option('G','Gasto');
		$edit->origen->option('O','Produccion');
		$edit->origen->option('M','Inventario');
		$edit->origen->style='width:150px;';
		$edit->origen->rule='required';

		$edit->udepre = new dateonlyField('Ultima Depreciacion','udepre');
		$edit->udepre->rule='chfecha';
		$edit->udepre->calendar=false;
		$edit->udepre->size =10;
		$edit->udepre->maxlength =8;


		$edit->residual = new inputField('Valor Residual %','residual');
		$edit->residual->rule='numeric';
		$edit->residual->css_class='inputnum';
		$edit->residual->size =10;
		$edit->residual->maxlength =10;

		$edit->costo = new inputField('Costo Bs.','costo');
		$edit->costo->rule='numeric';
		$edit->costo->css_class='inputnum';
		$edit->costo->size =19;
		$edit->costo->maxlength =22;

		$edit->costous = new inputField('Costo US$','costous');
		$edit->costous->rule='numeric';
		$edit->costous->css_class='inputnum';
		$edit->costous->size =19;
		$edit->costous->maxlength =22;

		$edit->depacum = new inputField('Dep. Acumulada','depacum');
		$edit->depacum->rule='numeric';
		$edit->depacum->css_class='inputnum';
		$edit->depacum->size =19;
		$edit->depacum->maxlength =22;

		$edit->valorl = new inputField('Valor segun Libro','valorl');
		$edit->valorl->rule='numeric';
		$edit->valorl->css_class='inputnum';
		$edit->valorl->size =19;
		$edit->valorl->maxlength =22;

		$edit->valora = new inputField('Valor Actualizado','valora');
		$edit->valora->rule='numeric';
		$edit->valora->css_class='inputnum';
		$edit->valora->size =19;
		$edit->valora->maxlength =22;

		$edit->afectacont = new checkboxField("Afecta Contab.", "afectacont", "N","S");

		$edit->afectacont->rule='';
		$edit->afectacont->size =4;
		$edit->afectacont->maxlength =30;

/*
		$edit->cuentaa = new inputField('Cta Activo','cuentaa');
		$edit->cuentaa->size =15;
		$edit->cuentaa->maxlength =15;
		$edit->cuentaa->rule = 'trim|existecpla';

		$edit->cuentad = new inputField('Cta Dep.','cuentad');
		$edit->cuentad->rule='';
		$edit->cuentad->size =15;
		$edit->cuentad->maxlength =15;

		$edit->cuentac = new inputField('Cta Dep Acum','cuentac');
		$edit->cuentac->rule='';
		$edit->cuentac->size =15;
		$edit->cuentac->maxlength =30;
*/

		$edit->serial1 = new inputField('Serial1','serial1');
		$edit->serial1->rule='';
		$edit->serial1->size =32;
		$edit->serial1->maxlength =30;

		$edit->serial2 = new inputField('Serial2','serial2');
		$edit->serial2->rule='';
		$edit->serial2->size =32;
		$edit->serial2->maxlength =30;

		$edit->serial3 = new inputField('Serial3','serial3');
		$edit->serial3->rule='';
		$edit->serial3->size =32;
		$edit->serial3->maxlength =30;

		$edit->matricula = new inputField('Matricula','matricula');
		$edit->matricula->rule='';
		$edit->matricula->size =17;
		$edit->matricula->maxlength =15;

		$edit->marca = new inputField('Marca','marca');
		$edit->marca->rule='';
		$edit->marca->size =30;
		$edit->marca->maxlength =30;

		$edit->modelo = new inputField('Modelo','modelo');
		$edit->modelo->rule='';
		$edit->modelo->size =30;
		$edit->modelo->maxlength =30;

		$edit->responsable = new inputField('Responsable','responsable');
		$edit->responsable->rule='';
		$edit->responsable->size =52;
		$edit->responsable->maxlength =50;

		$edit->status = new  dropdownField('Status','status');
		$edit->status->option('D','Disponible');
		$edit->status->option('O','Ocupado');
		$edit->status->option('M','En Mantenimiento');
		$edit->status->option('I','Inactivo');
		$edit->status->style='width:100px;';
		$edit->status->rule='required';

		$edit->retiro = new dateonlyField('Retiro','retiro');
		$edit->retiro->rule='chfecha';
		$edit->retiro->calendar=false;
		$edit->retiro->size =10;
		$edit->retiro->maxlength =8;

		$edit->motivo = new textareaField('Motivo','motivo');
		$edit->motivo->rule='';
		$edit->motivo->cols = 39;
		$edit->motivo->rows = 1;

		$edit->metodo = new  dropdownField('Metodo','metodo');
		$edit->metodo->option('L','Linea Recta');
		$edit->metodo->option('C','Saldos Crecientes');
		$edit->metodo->option('D','Saldos Decrecientes');
		$edit->metodo->option('U','Unidades de Produccion');
		$edit->metodo->style='width:100px;';
		$edit->metodo->rule='required';

		$edit->ano = new inputField('Año','ano');
		$edit->ano->rule='numeric';
		$edit->ano->css_class='inputnum';
		$edit->ano->size =12;
		$edit->ano->maxlength =12;

		$edit->oregistro = new inputField('Oficina de Registro','oregistro');
		$edit->oregistro->rule='';
		$edit->oregistro->size =65;
		$edit->oregistro->maxlength =100;
		
		$edit->nregistro = new inputField('Nro Documento','nregistro');
		$edit->nregistro->rule      = '';
		$edit->nregistro->size      = 10;
		$edit->nregistro->maxlength = 10;

		$edit->tregistro = new inputField('Tomo','tregistro');
		$edit->tregistro->rule      = '';
		$edit->tregistro->size      = 10;
		$edit->tregistro->maxlength = 10;

		$edit->pregistro = new inputField('Protocolo','pregistro');
		$edit->pregistro->rule      = '';
		$edit->pregistro->size      = 10;
		$edit->pregistro->maxlength = 10;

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
			$data['content']  =  $this->load->view('view_afdeta', $conten, false);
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


	//******************************************************************
	// Forma de Grupos
	//
	function fgrupoform(){
		$grid  = new $this->jqdatagrid;
		$editar = 'true';


		$tipo = '{"T": "Tangible", "I": "Intangible", "A":"Amortizable"}';
		
		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'false',
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		$grid->addField('descrip');
		$grid->label('Nombre del Grupo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->addField('tipo');
		$grid->label('Activo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ value: '.$tipo.',  style:"width:70px"}',
			'stype'         => "'text'",
			'formatter'     => "fgtipo"
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('490');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('afijos/afdeta/fgrupoget'));
		$grid->setUrlput(site_url('afijos/afdeta/fgruposet'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida  .= '
		function fgtipo(cv, op, ro ){
			var aftipos = '.$tipo.';
			return aftipos[cv];
		}';


		$msalida .= '</script>';
		$msalida .= '<div class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}
			
	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function fgrupoget(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('afgr');
		$response   = $grid->getData('afgr', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

			
	//******************************************************************
	// Guarda los cambios
	//
	function fgruposet(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'descrip';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM afgr WHERE descrip=".$this->db->escape('descrip')));
				if($check == 0){
					$this->db->insert('afgr', $data);
					echo 'Registro Agregado';

					logusu('AFDETA','Registro '.$data['descrip'].' INCLUIDO');
				}else{
					echo "Ya existe un cargo con ese codigo";
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id<=0){
				return false;
			}
			$nuevo  = $data[$mcodp];
			unset($data[$mcodp]);
			$this->db->where('id', $id);
			$this->db->update('afgr', $data);

			logusu('AFDETA','Grupo '.$nuevo.' MODIFICADO');
			echo $nuevo." Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			$this->db->delete('afgr', array('id'=>$id));

			logusu('AFDETA',"Grupo ELIMINADO");
			echo 'Registro Eliminado';
		}
	}


	//******************************************************************
	// Forma de Familia
	//
	function ffamiform(){
		$grid  = new $this->jqdatagrid;
		$editar = 'true';

		$mSQL  = "SELECT id, descrip FROM afgr ORDER BY descrip";
		$grupo = $this->datasis->llenajqselect($mSQL, true );

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'false',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->addField('grupo');
		$grid->label('Grupo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ value: '.$grupo.',  style:"width:70px"}',
			'stype'         => "'text'",
			'formatter'     => "forgrupo"
		));


		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('490');
		$grid->setHeight('280');
	

		$grid->setUrlget(site_url('afijos/afdeta/ffamiget'));
		$grid->setUrlput(site_url('afijos/afdeta/ffamiset'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida  .= '
		function forgrupo(cv, op, ro ){
			var agrupos = '.$grupo.';
			return agrupos[cv];
		}';

		$msalida .= '</script>';
		$msalida .= '<div class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}
			
	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function ffamiget(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('afami');
		$response   = $grid->getData('afami', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

			
	//******************************************************************
	// Guarda los cambios
	//
	function ffamiset(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'nombre';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM afami WHERE nombre=".$this->db->escape($data['nombre'])));
				if($check == 0){
					$this->db->insert('afami', $data);
					echo 'Registro Agregado';

					logusu('AFDETA','Registro '.$data['nombre'].' INCLUIDO');
				}else{
					echo "Ya existe una Familia con ese nombre";
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id<=0){
				return false;
			}
			$nuevo  = $data[$mcodp];
			unset($data[$mcodp]);
			$this->db->where('id', $id);
			$this->db->update('afami', $data);

			logusu('AFDETA','Familia '.$nuevo.' MODIFICADO');
			echo $nuevo." Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			//$this->db->where('id', $id);
			$this->db->delete('afami', array('id'=>$id));

			logusu('AFDETA',"Familia ELIMINADO");
			echo 'Registro Eliminado';
		}
	}
			
	//******************************************************************
	// Forma de Ubicaciones
	//
	function fubicaform(){
		$grid  = new $this->jqdatagrid;
		$editar = 'true';

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'false',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		
		$grid->addField('ubicacion');
		$grid->label('Ubicacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('490');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('afijos/afdeta/ffubicaget'));
		$grid->setUrlput(site_url('afijos/afdeta/ffubicaset'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

/*
		$msalida  .= '
		function forgrupo(cv, op, ro ){
			var agrupos = '.$grupo.';
			return agrupos[cv];
		}';
*/

		$msalida .= '</script>';
		$msalida .= '<div class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}
			
	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function ffubicaget(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('afubica');
		$response   = $grid->getData('afubica', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

			
	//******************************************************************
	// Guarda los cambios
	//
	function ffubicaset(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'ubicacion';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM afubica WHERE ubicacion=".$this->db->escape($data['ubicacion'])));
				if($check == 0){
					$this->db->insert('afubica', $data);
					echo 'Registro Agregado afubica';
					logusu('AFUBICA','Registro '.$data['ubicacion'].' INCLUIDO');
				}else{
					echo "Ya existe es Ubicacion";
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id<=0){
				return false;
			}
			$nuevo  = $data[$mcodp];
			//unset($data[$mcodp]);
			$this->db->where('id', $id);
			$this->db->update('afubica', $data);

			logusu('AFDETA','Familia '.$nuevo.' MODIFICADO');
			echo $nuevo." Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			//$this->db->where('id', $id);
			$this->db->delete('afubica', array('id'=>$id));

			logusu('AFDETA',"Ubicacion ELIMINADO");
			echo 'Registro Eliminado';
		}
	}
			


	function instalar(){
		if (!$this->db->table_exists('afdeta')) {
			$mSQL="CREATE TABLE `afdeta` (
			  `codigo`      VARCHAR(20)    DEFAULT NULL COMMENT 'Codigo',
			  `descrip`     VARCHAR(100)   DEFAULT NULL COMMENT 'Descripcion',
			  `fcompra`     DATE           DEFAULT NULL COMMENT 'Fecha de compra',
			  `ncompra`     VARCHAR(20)    DEFAULT NULL COMMENT 'Numero de Compra',
			  `incorpora`   DATE           DEFAULT NULL COMMENT 'fecha de incorporacion',
			  `vidautil`    INT(11)        DEFAULT NULL COMMENT 'vida en meses',
			  `residual`    DECIMAL(14,2)  DEFAULT NULL COMMENT 'valor residual',
			  `costo`       DECIMAL(14,2)  DEFAULT NULL COMMENT 'costo de adquisicion',
			  `udepre`      DATE           DEFAULT NULL COMMENT 'Fecha de ultima depreciacion',
			  `depacum`     DECIMAL(14,2)  DEFAULT NULL COMMENT 'depresiacion acumulada',
			  `valorl`      DECIMAL(14,2)  DEFAULT NULL COMMENT 'valor segun libro',
			  `valora`      DECIMAL(14,2)  DEFAULT NULL COMMENT 'valor ajustado x inflacion',
			  `ubica`       VARCHAR(30)    DEFAULT NULL COMMENT 'ubicacion',
			  `ficha`       TEXT                        COMMENT 'ficha tecnica',
			  `serial1`     VARCHAR(30)    DEFAULT NULL COMMENT 'serial1',
			  `serial2`     VARCHAR(30)    DEFAULT NULL COMMENT 'serial2',
			  `serial3`     VARCHAR(30)    DEFAULT NULL COMMENT 'serial3',
			  `matricula`   VARCHAR(15)    DEFAULT NULL COMMENT 'placa del vehiculo',
			  `responsable` VARCHAR(50)    DEFAULT NULL COMMENT 'persona responsable',
			  `status`      CHAR(1)        DEFAULT NULL COMMENT 'status  Disponible, Ocupado, Inactivo',
			  `origen`      CHAR(1)        DEFAULT NULL COMMENT 'Origen: Gasto, Produccion, Inventario',
			  `retiro`      DATE           DEFAULT NULL COMMENT 'fecha de retiro',
			  `motivo`      VARCHAR(200)   DEFAULT NULL COMMENT 'Motivo del retiro',
			  `idgr`        INT(11)        DEFAULT NULL COMMENT 'Id Grupo',
			  `idfami`      INT(11)        DEFAULT NULL COMMENT 'Id Familia',
			  `id`          INT(11)        NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE INDEX `codigo` (`codigo`)
			) 
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('afdeta');
		if(!in_array('udepre',   $campos)) $this->db->query("ALTER TABLE afdeta ADD COLUMN udepre DATE          NULL DEFAULT NULL  COMMENT 'Fecha de ultima depreciacion' ");
		if(!in_array('costous',   $campos)) $this->db->query("ALTER TABLE afdeta ADD COLUMN costous DECIMAL(14,2)          NULL DEFAULT NULL  COMMENT 'Costo en Dolares' ");
		if(!in_array('marca',   $campos)) $this->db->query("ALTER TABLE afdeta ADD COLUMN marca varchar(100)          NULL DEFAULT NULL  COMMENT 'Marca' ");
		if(!in_array('modelo',   $campos)) $this->db->query("ALTER TABLE afdeta ADD COLUMN modelo varchar(100)          NULL DEFAULT NULL  COMMENT 'Modelo' ");
		
		$query="SHOW INDEX FROM afdeta";
	    $existe= $this->datasis->damereg($query);
		
		if(empty($exist)){
			$query="ALTER TABLE `afdeta` ADD UNIQUE INDEX `codigo` (`codigo`)";
			var_dump($this->db->simple_query($query));
		}
		
		if (!$this->db->table_exists('afami')) {
			$mSQL="
			CREATE TABLE afami (
					id     INT(11)      NOT NULL AUTO_INCREMENT,
					nombre VARCHAR(100) NULL DEFAULT NULL,
					grupo  INT(11)      NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)
			COMMENT='Familias de Activos Fijos'
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC ";
			$this->db->query($mSQL);
		}

//			DEFINER=`datasis`@`%` 
		if (!$this->db->table_exists('view_afdeta')){
			$mSQL="CREATE 
			ALGORITHM=UNDEFINED 
			SQL SECURITY INVOKER 
			VIEW `view_afdeta` AS 
			SELECT
				`a`.`codigo` AS `codigo`,
				`a`.`descrip` AS `descrip`,
				`a`.`fcompra` AS `fcompra`,
				`a`.`ncompra` AS `ncompra`,
				`a`.`incorpora` AS `incorpora`,
				`a`.`vidautil` AS `vidautil`,
				`a`.`residual` AS `residual`,
				`a`.`costo` AS `costo`,
				`a`.`costous` AS `costous`,
				`a`.`depacum` AS `depacum`,
				`a`.`valorl` AS `valorl`,
				`a`.`valora` AS `valora`,
				`a`.`ficha` AS `ficha`,
				`a`.`marca` AS `marca`,
				`a`.`modelo` AS `modelo`,
				`c`.`ubicacion` AS `ubicacion`,
				`a`.`serial1` AS `serial1`,
				`a`.`serial2` AS `serial2`,
				`a`.`serial3` AS `serial3`,
				`a`.`matricula` AS `matricula`,
				`a`.`responsable` AS `responsable`,
				`a`.`status` AS `status`,
				`a`.`origen` AS `origen`,
				`a`.`retiro` AS `retiro`,
				`a`.`motivo` AS `motivo`,
				`e`.`descrip` AS `grupo`,
				`d`.`nombre` AS `familia`,
				`a`.`id` AS `id`
			FROM afdeta a
			LEFT JOIN afubica c ON a.ubica = c.id
			LEFT JOIN afami   d ON a.idfami = d.id
				JOIN afgr    e ON a.idgr=e.id AND d.grupo=e.id
			";
			$this->db->query($mSQL);
		}
	
	}
}

?>
