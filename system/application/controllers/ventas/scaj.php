<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

class Scaj extends Controller {
	var $mModulo = 'SCAJ';
	var $titp    = 'Cajeros';
	var $tits    = 'Cajeros';
	var $url     = 'ventas/scaj/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SCAJ', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 700, 550, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		//Botones Panel Izq
		//$grid->wbotonadd(array('id'=>"edocta",   "img"=>"images/pdf_logo.gif",  "alt" => "Formato PDF", "label"=>"Ejemplo"));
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
		$param['listados']    = $this->datasis->listados('SCAJ', 'JQ');
		$param['otros']       = $this->datasis->otros('SCAJ', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	//Funciones de los Botones
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('scaj', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'scaj', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'scaj', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('scaj', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '580' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '450', '700' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '600' );

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('cajero');
		$grid->label('Cajero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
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

/*
		$grid->addField('clave');
		$grid->label('Clave');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
		));
*/

		$grid->addField('fechaa');
		$grid->label('Fecha Apertura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('horaa');
		$grid->label('Hora Apertura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('apertura');
		$grid->label('Apertura');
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


		$grid->addField('fechac');
		$grid->label('Fecha Cierre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('horac');
		$grid->label('Hora Cierre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('cierre');
		$grid->label('Cierre');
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


		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

/*
		$grid->addField('directo');
		$grid->label('Directo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:60, maxlength: 60 }',
		));
*/
		$grid->addField('zonares');
		$grid->label('Zona');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:60, maxlength: 60 }',
		));

/*
		$grid->addField('mesai');
		$grid->label('Mesa Inicial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('mesaf');
		$grid->label('Mesa Final');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('horai');
		$grid->label('Hora Inicial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('horaf');
		$grid->label('Hora Final');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
*/

		$grid->addField('caja');
		$grid->label('Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));

/*
		$grid->addField('almacen');
		$grid->label('Almac&eacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('vendedor');
		$grid->label('Vendedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
*/

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'        => 'true',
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

		$grid->setOnSelectRow('
			function(id){
				if(id){
					$.ajax({url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			}'
		);

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('SCAJ','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SCAJ','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SCAJ','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SCAJ','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: scajadd, editfunc: scajedit, delfunc: scajdel, viewfunc: scajshow");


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

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('scaj');

		$response   = $grid->getData('scaj', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData(){
		echo 'Deshabilitado';
	}

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script ='
		$(function() {
			$(".inputnum").numeric(".");
			$("#fechaa").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechac").datepicker({dateFormat:"dd/mm/yy"});
		});';

		$edit = new DataEdit('', 'scaj');
		$edit->on_save_redirect=false;
		$edit->script($script, 'create');
		$edit->script($script, 'modify');

		$edit->pre_process( 'insert','_pre_inserup');
		$edit->pre_process( 'update','_pre_inserup');
		$edit->pre_process( 'delete','_pre_delete' );
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$edit->cajero = new inputField('C&oacute;digo', 'cajero');
		$edit->cajero->rule = 'trim|strtoupper|required|callback_chexiste|alpha_numeric';
		$edit->cajero->mode = 'autohide';
		$edit->cajero->maxlength=5;
		$edit->cajero->autocomplete=false;
		$edit->cajero->size = 6;

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->maxlength=30;
		$edit->nombre->autocomplete=false;
		$edit->nombre->rule='trim|strtoupper|required';
		$edit->nombre->size =30;

		$edit->clave = new inputField('Clave', 'clave');
		$edit->clave->maxlength=6;
		$edit->clave->autocomplete=false;
		$edit->clave->rule='trim|required';
		$edit->clave->size = 7;

		$edit->status = new dropdownField('Estatus', 'status');
		$edit->status->rule = 'required|enum[A,C]';
		$edit->status->options(array('C'=> 'Cerrado','A'=>'Abierto'));
		$edit->status->style='width:110px';

		$edit->almacen = new dropdownField('Almac&eacute;n', 'almacen');
		$edit->almacen->option('','Seleccionar');
		$edit->almacen->options("SELECT ubica, ubides FROM caub WHERE gasto='N' ORDER BY ubides");
		$edit->almacen->rule ='required';
		$edit->almacen->style='width:150px';

		$edit->caja = new dropdownField('Caja', 'caja');
		$edit->caja->option('','Seleccionar');
		$edit->caja->options("SELECT codbanc, concat(codbanc,' ',banco) banco FROM banc WHERE tbanco='CAJ' ORDER BY codbanc");
		$edit->caja->rule ='required';
		$edit->caja->style='width:190px';


		$edit->directo = new inputField('Directorio','directo');
		$edit->directo->size=55;
		$edit->directo->rule='trim';
		$edit->directo->maxlength=60;

		$edit->mesai = new inputField('Mesa desde', 'mesai');
		$edit->mesai->maxlength=4;
		$edit->mesai->size=6;
		$edit->mesai->rule='trim';
		$edit->mesai->group='Mesas';

		$edit->mesaf  = new inputField('Mesa hasta', 'mesaf');
		$edit->mesaf->maxlength=4;
		$edit->mesaf->size=6;
		$edit->mesaf->rule='trim';
		$edit->mesaf->group='Mesas';

		$edit->horai  = new inputField('Desde', 'horai');
		$edit->horai->maxlength=8;
		$edit->horai->size=10;
		$edit->horai->rule='trim|callback_chhora';
		$edit->horai->append('hh:mm:ss');
		$edit->horai->group="Hora feliz";

		$edit->horaf  = new inputField('Hasta', 'horaf');
		$edit->horaf->maxlength=8;
		$edit->horaf->size=10;
		$edit->horaf->rule='trim|callback_chhora';
		$edit->horaf->append('hh:mm:ss');
		$edit->horaf->group='Hora feliz';

		$edit->fechaa = new dateonlyfield('Fecha', 'fechaa');
		$edit->fechaa->maxlength=12;
		$edit->fechaa->size=11;
		$edit->fechaa->rule='chfecha';
		$edit->fechaa->group='Apertura';
		$edit->fechaa->calendar=false;

		$edit->horaa  = new inputField('Hora', 'horaa');
		$edit->horaa->maxlength=12;
		$edit->horaa->size=11;
		$edit->horaa->rule='trim|callback_chhora';
		$edit->horaa->append('hh:mm:ss');
		$edit->horaa->group='Apertura';

		$edit->apertura =new inputField('Monto', 'apertura');
		$edit->apertura->maxlength=12;
		$edit->apertura->size=11;
		$edit->apertura->group='Apertura';
		$edit->apertura->css_class='inputnum';
		$edit->apertura->rule='numeric';

		$edit->fechac = new dateonlyfield('Fecha', 'fechac');
		$edit->fechac->maxlength=12;
		$edit->fechac->size=11;
		$edit->fechac->rule='chfecha';
		$edit->fechac->group='Apertura';
		$edit->fechac->calendar=false;

		$edit->horac  = new inputField('Hora', 'horac');
		$edit->horac->maxlength=8;
		$edit->horac->size=11;
		$edit->horac->rule='trim|callback_chhora';
		$edit->horac->append('hh:mm:ss');
		$edit->horac->group='Apertura';

		$edit->cierre   =new inputField('Monto', 'cierre');
		$edit->cierre->maxlength=12;
		$edit->cierre->size=11;
		$edit->cierre->group='Apertura';
		$edit->cierre->css_class='inputnum';
		$edit->cierre->rule='trim|numeric';

		$edit->zonares = new dropdownField('Zona de ventas', 'zonares');
		$edit->zonares->db_name='zonares';
		$edit->zonares->option('','Seleccionar');
		$edit->zonares->options("SELECT codigo, CONCAT( codigo, '-',nombre) descrip FROM zonarest WHERE activa='S' ORDER BY codigo");

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$conten['form']  =&  $edit;
			$data['content'] = $this->load->view('view_scaj', $conten );
		}
	}

	function _pre_inserup($do){
		$status = $do->get('status');
		$cajero = $do->get('cajero');

/*
		if($status=='A'){
			$dbcajero = $this->db->escape($cajero);
			$dbfecha  = $this->db->escape(date('Y-m-d'));
			$cant     = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM rcaj WHERE cajero=${dbcajero} AND fecha=${dbfecha}"));

			if($cant>0){
				$do->error_message_ar['pre_upd']=$do->error_message_ar['pre_ins']='Este cajero tiene un procedimiento de cierre, no puede abrirse a menos que se reverse el cierre primero.';
				return false;
			}
		}
*/
		return true;
	}

	function _pre_delete($do) {
		$codigo=$this->db->escape($do->get('cajero'));
		$tables = $this->db->list_tables();
		$sum=0;
		if(in_array('vieite',$tables)) $sum+=$this->datasis->dameval("SELECT COUNT(*) FROM vieite WHERE cajero=${codigo}");
		if(in_array('fmay'  ,$tables)) $sum+=$this->datasis->dameval("SELECT COUNT(*) FROM fmay   WHERE cajero=${codigo}");
		if(in_array('sfac'  ,$tables)) $sum+=$this->datasis->dameval("SELECT COUNT(*) FROM sfac   WHERE cajero=${codigo}");

		if($sum != 0){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede borrar un cajero con ventas';
			return false;
		}else
			return true;
	}

	function _post_insert($do){
		$codigo=$do->get('cajero');
		$nombre=$do->get('nombre');
		$status=$do->get('status');
		logusu('scaj',"Cajero ${codigo} CREADO, Nombre: ${nombre}, Status: ${status}");
	}

	function _post_update($do){
		$codigo=$do->get('cajero');
		$nombre=$do->get('nombre');
		$status=$do->get('status');
		logusu('scaj',"Cajero ${codigo} nombre ${nombre} status ${status} MODIFICADO");
	}

	function _post_delete($do){
		$codigo=$do->get('cajero');
		$nombre=$do->get('nombre');
		$status=$do->get('status');
		logusu('scaj',"Cajero ${codigo} nombre ${nombre} status ${status} ELIMINADO");
	}

	//VALIDACIONES
	function chexiste($codigo){
		$codigo  =$this->input->post('cajero');
		$dbcodigo=$this->db->escape($codigo);
		$check=$this->datasis->dameval("SELECT COUNT(*) FROM scaj WHERE cajero=$dbcodigo");
		if ($check > 0){
			$nombre=$this->datasis->dameval("SELECT nombre FROM scaj WHERE cajero=$dbcodigo");
			$this->validation->set_message('chexiste',"El codigo ${codigo} ya existe para el cajero ${nombre}");
			return false;
		}else {
		return true;
		}
	}

	function ccaja($caja){
		$dbcaja=$this->db->escape($caja);
		$cant  =$this->datasis->dameval("SELECT COUNT(*) AS cana FROM banc WHERE codbanc=${dbcaja}");
		if($cant==0){
			$this->validation->set_message('ccaja',"El codigo de caja '${caja}' no existe");
			return false;
		}
		return true;
	}


	//******************************************************************
	// INTRODUCE CONTEO POR CODIGO
	function apertura(){
		$this->rapyd->load('dataform');

		$cajero   = $this->secu->getcajero();
		$dbcajero = $this->db->escape($cajero);
		$scaj   = $this->datasis->damereg('SELECT * FROM scaj WHERE cajero='.$dbcajero);

		$form = new DataForm("ventas/scaj/apertura/process");

		$form->cajero = new inputField("Cajero", "cajero");
		$form->cajero->rule = "trim|required|max_length[15]";
		$form->cajero->size=15;
		$form->cajero->insertValue = $scaj['cajero'];
		$form->cajero->mode='readonly';

		$form->nombre = new inputField('Nombre','nombre');
		$form->nombre->size=30;
		$form->nombre->css_class='inputonlynum';
		$form->nombre->insertValue = $scaj['nombre'] ;
		$form->nombre->mode='readonly';

		$form->fondo = new inputField('Fondo de caja','fondo');
		$form->fondo->size=8;
		$form->fondo->css_class='inputonlynum';
		$form->fondo->insertValue= $scaj['apertura'];


		$form->submit("btnsubmit","Aceptar");
		$form->build_form();

		$form->submit = new submitField("aceptar","btn_submit");
		$form->build();

		if ($form->on_success()){
			$cajero = $this->secu->getcajero();
			$fondo  = floatval($form->fondo->newValue);
			$nombre = $form->nombre->newValue;
			$mSQL  = 'UPDATE scaj SET status="A", fechaa=curdate(),horaa=curtime(), apertura='.$fondo;
			$mSQL .= ' WHERE cajero='.$dbcajero;
			$this->db->query($mSQL);
			echo '<!DOCTYPE html><html>';
			echo $this->rapyd->get_head();
			echo '<body>';
			echo '<h1>Bienvenido '.$nombre.'</h1>';
			echo 'Cierre esta ventana y prosiga normalmente';
			echo '</body></html>';
		} else {
			echo '<!DOCTYPE html><html>';
			echo $this->rapyd->get_head();
			echo '<body>';
			echo '<h1>Apertura de caja</h1>';
			echo $form->output;
			echo '</body></html>';
		}
	}

	function tabla($id=0){
		$id=intval($id);
		if($id>0){
			$codigo   = $this->datasis->dameval("SELECT cajero FROM scaj WHERE id=${id}");
			if(empty($codigo)) return false;
			$dbcodigo = $this->db->escape($codigo);

			$salida = '';
			$mSQL  = "SELECT tipo,fecha, numero, caja, ingreso FROM rcaj WHERE cajero=${dbcodigo} ORDER BY fecha DESC LIMIT 10";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$salida .= '<table width=\'100%\' border=\'1\'>';
				$salida .= '<tr bgcolor=\'#E7E3E7\'><th colspan=\'2\'>&Uacute;ltimos cierres</th></tr>';
				$salida .= '<tr bgcolor=\'#E7E3E7\'><td>Fecha</td><td align=\'center\'>Ingreso</td></tr>';
				foreach ($query->result_array() as $row){
					 $style = '';
					if($row['tipo']=='T') $style="style='background-color:#FBEC88'";
					$fecha  = dbdate_to_human($row['fecha']);
					$salida .= '<tr '. $style.'>';
					$salida .= '<td style="font-size:0.8em;" title="N&uacute;mero: '.$row['numero'].', Caja: '.$row['caja'].'">'.$fecha.'</td>';
					$salida .= '<td style="text-align:right">'.nformat($row['ingreso']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table>';

				$mSQL   = "SELECT COUNT(*) AS cana, MAX(fecha) AS fecha FROM rcaj WHERE cajero=${dbcodigo} AND tipo='T'";
				$rowval = $this->datasis->damerow($mSQL);
				if(!empty($rowval)){
					$cana = intval($rowval['fecha']);
					if($cana>0){
						$fecha  = dbdate_to_human($rowval['fecha']);
						$salida .= "Cajero con Pre-Cierre de fecha: <b>${fecha}</b>";
					}
				}
			}
			echo $salida;
		}
	}

	function instalar(){
		$this->db->simple_query('UPDATE scaj SET cajero=TRIM(cajero)');
		$campos=$this->db->list_fields('scaj');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE scaj DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE scaj ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id) ');
			$this->db->simple_query('ALTER TABLE scaj ADD UNIQUE INDEX cajero (cajero)');
		}
		if(!in_array('zonares',$campos)) $this->db->query('ALTER TABLE scaj ADD COLUMN zonares VARCHAR(8)   NULL DEFAULT NULL COMMENT "Zona de Ventas"');


	}
}
