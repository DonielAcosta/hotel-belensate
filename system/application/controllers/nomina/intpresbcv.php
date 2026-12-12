<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Intpresbcv extends Controller {
	var $mModulo = 'INTPRESBCV';
	var $titp    = 'Tasa Interés BCV para prestaciones sociales';
	var $tits    = 'Tasa Interés BCV para prestaciones sociales';
	var $url     = '/nomina/intpresbcv/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre('INTPRESBCV', $ventana=0, $this->titp);
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu(800, 600, substr($this->url,0,-1));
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

		//$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('INTERESBCV', 'JQ');
		$param['otros']       = $this->datasis->otros('INTERESBCV', 'JQ');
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
	function bodyscript($grid0){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('intpresbcv', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'intpresbcv', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'intpresbcv', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('intpresbcv', $ngrid, $this->url );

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
	function defgrid($deployed = false){
		$editar = 'false';
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false',
			'hidden'        => 'true'
		));


		$grid->addField('anio');
		$grid->label('A&ntilde;o');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:"", thousandsSeparator: "", decimalPlaces: 0 }'
		));


		$grid->addField('mes');
		$grid->label('Mes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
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


		$grid->addField('promedio');
		$grid->label('Tasa Prom.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('activa');
		$grid->label('Tasa Act.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('gaceta');
		$grid->label('Gaceta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('fechag');
		$grid->label('Gac.Fecha');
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
		$grid->setHeight('$("#RightPane").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('INTERESBCV','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('INTERESBCV','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('INTERESBCV','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('INTERESBCV','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: intpresbcvadd, editfunc: intpresbcvedit, delfunc: intpresbcvdel, viewfunc: intpresbcvshow');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('intpresbcv');

		$response = $grid->getData('intpresbcv', array(array()), array(), false, $mWHERE);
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
		$mcodp  = '';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'edit') {


		}
	}

	//******************************************************************
	// Edicion

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$edit = new DataEdit('', 'intpresbcv');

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

		$edit->anio = new inputField('A&ntilde;o','anio');
		$edit->anio->rule='integer';
		$edit->anio->css_class='inputonlynum';
		$edit->anio->size =13;
		$edit->anio->insertValue=date('Y');
		$edit->anio->maxlength =11;

		$edit->mes = new inputField('Mes','mes');
		$edit->mes->rule='required|enum[01,02,03,04,05,06,07,08,09,10,11,12]';
		$edit->mes->size =4;
		$edit->mes->maxlength =2;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='required|chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->promedio = new inputField('Tasa Promedio %','promedio');
		$edit->promedio->rule='required|numeric';
		$edit->promedio->css_class='inputnum';
		$edit->promedio->size =12;
		$edit->promedio->maxlength =10;

		$edit->activa = new inputField('Tasa Activa %','activa');
		$edit->activa->rule='required|numeric';
		$edit->activa->css_class='inputnum';
		$edit->activa->size =12;
		$edit->activa->maxlength =10;

		$edit->gaceta = new inputField('N&uacute;mero','gaceta');
		$edit->gaceta->rule='';
		$edit->gaceta->size =22;
		$edit->gaceta->maxlength =20;
		$edit->gaceta->group = 'Gaceta';

		$edit->fechag = new dateonlyField('Fecha','fechag');
		$edit->fechag->rule='chfecha';
		$edit->fechag->calendar=false;
		$edit->fechag->size =10;
		$edit->fechag->maxlength =8;
		$edit->fechag->group = 'Gaceta';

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
			//$data['content']  =  $this->load->view('view_intpresbcv', $conten, false);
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
		$anio    = $do->get('anio');
		$mes     = $do->get('mes');
		$promedio= $do->get('promedio');
		$activa  = $do->get('activa');
		$primary =implode(',',$do->pk);
		logusu('intpresbcv',"Tasa de interes ${primary} CREADA, Promedio: ${promedio}, Activa: ${activa}, Anio: ${anio}, Mes: ${mes}");
	}

	function _post_update($do){
		$anio    = $do->get('anio');
		$mes     = $do->get('mes');
		$promedio= $do->get('promedio');
		$activa  = $do->get('activa');
		$primary =implode(',',$do->pk);
		logusu('intpresbcv',"Tasa de interes ${primary} MODIFICADO, Promedio: ${promedio}, Activa: ${activa}, Anio: ${anio}, Mes: ${mes}");
	}

	function _post_delete($do){
		$anio    = $do->get('anio');
		$mes     = $do->get('mes');
		$promedio= $do->get('promedio');
		$activa  = $do->get('activa');
		$primary =implode(',',$do->pk);
		logusu('intpresbcv',"Tasa de interes ${primary} ELIMINADO, Promedio: ${promedio}, Activa: ${activa}, Anio: ${anio}, Mes: ${mes}");
	}

	function instalar(){
		$this->datasis->creaintramenu(array('modulo'=>'718','titulo'=>'Tasa Interés BCV','mensaje'=>'Tasa Interés BCV','panel'=>'REGISTROS','ejecutar'=>'nomina/intpresbcv','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>600,'alto'=>500));
		if(!$this->db->table_exists('intpresbcv')){
			$mSQL="CREATE TABLE `intpresbcv` (
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `anio` int(11) DEFAULT NULL,
			  `mes` char(2) DEFAULT NULL,
			  `fecha` date DEFAULT NULL,
			  `promedio` decimal(10,2) DEFAULT NULL,
			  `activa` decimal(10,2) DEFAULT NULL,
			  `gaceta` varchar(20) DEFAULT NULL,
			  `fechag` date DEFAULT NULL,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `anio_mes` (`anio`,`mes`)
			) ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1990, '05', '1990-05-31', 24.40, 24.40, '34.493', '1990-06-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1990, '06', '1990-06-30', 27.01, 27.01, '34.509', '1990-07-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1990, '07', '1990-07-31', 32.21, 32.21, '34.534', '1990-08-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1990, '08', '1990-08-31', 33.99, 33.99, '34.555', '1990-09-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1990, '09', '1990-09-30', 31.46, 31.46, '34.573', '1990-10-15')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1990, '10', '1990-10-31', 22.21, 22.21, '34.603', '1990-11-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1990, '11', '1990-11-30', 22.44, 22.44, '34.618', '1990-12-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1990, '12', '1990-12-31', 25.25, 25.25, '34.635', '1991-01-15')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '01', '1991-01-31', 26.33, 26.33, '34.659', '1991-02-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '02', '1991-02-28', 29.14, 29.14, '34.687', '1991-04-04')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '03', '1991-03-31', 31.73, 31.73, '34.695', '1991-04-16')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '04', '1991-04-30', 31.56, 31.56, '34.716', '1991-05-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '05', '1991-05-31', 31.52, 31.52, '34.739', '1991-06-19')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '06', '1991-06-30', 32.76, 32.76, '34.756', '1991-07-16')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '07', '1991-07-31', 32.57, 32.57, '34.779', '1991-08-19')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '08', '1991-08-31', 32.22, 32.22, '34.801', '1991-09-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '09', '1991-09-30', 32.50, 32.50, '34.821', '1991-10-16')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '10', '1991-10-31', 31.74, 31.74, '34.844', '1991-11-19')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '11', '1991-11-30', 32.72, 32.72, '34.868', '1991-12-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1991, '12', '1991-12-31', 31.03, 31.03, '34.881', '1992-01-14')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '01', '1992-01-31', 28.20, 28.20, '34.907', '1992-02-19')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '02', '1992-02-29', 31.23, 31.23, '34.927', '1992-03-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '03', '1992-03-31', 34.29, 34.29, '34.945', '1992-04-15')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '04', '1992-04-30', 36.22, 36.22, '34.962', '1992-05-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '05', '1992-05-31', 36.54, 36.54, '34.986', '1992-06-16')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '06', '1992-06-30', 36.14, 36.14, '35.008', '1992-07-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '07', '1992-07-31', 35.46, 35.46, '35.031', '1992-08-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '08', '1992-08-31', 33.29, 33.29, '35.067', '1992-10-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '09', '1992-09-30', 31.50, 31.50, '35.127', '1993-01-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '10', '1992-10-31', 35.10, 35.10, '35.099', '1992-11-25')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '11', '1992-11-30', 42.95, 42.95, '35.122', '1992-12-30')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1992, '12', '1992-12-31', 43.80, 43.80, '35.136', '1993-01-21')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '01', '1993-01-31', 45.30, 45.30, '35.161', '1993-03-01')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '02', '1993-02-28', 45.75, 45.75, '35.176', '1993-03-22')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '03', '1993-03-31', 46.47, 46.47, '35.198', '1993-04-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '04', '1993-04-30', 63.05, 63.05, '35.218', '1993-05-25')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '05', '1993-05-31', 53.21, 53.21, '35.236', '1993-06-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '06', '1993-06-30', 54.15, 54.15, '35.263', '1993-07-29')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '07', '1993-07-31', 46.07, 46.07, '35.284', '1993-08-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '08', '1993-08-31', 46.50, 46.50, '35.299', '1993-09-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '09', '1993-09-30', 58.99, 58.99, '35.320', '1993-10-19')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '10', '1993-10-31', 61.59, 61.59, '35.350', '1993-11-30')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '11', '1993-11-30', 64.11, 64.11, '35.370', '1993-12-29')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1993, '12', '1993-12-31', 69.15, 69.15, '35.386', '1994-01-21')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '01', '1994-01-31', 60.13, 60.13, '35.408', '1994-02-24')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '02', '1994-02-28', 51.75, 51.75, '35.425', '1994-03-21')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '03', '1994-03-31', 45.16, 45.16, '35.439', '1994-04-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '04', '1994-04-30', 44.85, 44.85, '35.472', '1994-05-31')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '05', '1994-05-31', 46.65, 46.65, '35.485', '1994-06-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '06', '1994-06-30', 51.22, 51.22, '35.508', '1994-07-22')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '07', '1994-07-31', 49.76, 49.76, '35.531', '1994-08-24')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '08', '1994-08-31', 42.75, 42.75, '35.553', '1994-09-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '09', '1994-09-30', 25.99, 25.99, '35.593', '1994-11-22')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '10', '1994-10-31', 23.19, 23.19, '35.589', '1994-11-16')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '11', '1994-11-30', 23.29, 23.29, '35.616', '1994-12-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1994, '12', '1994-12-31', 25.96, 25.96, '35.638', '1995-01-24')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '01', '1995-01-31', 24.28, 24.28, '35.658', '1995-02-21')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '02', '1995-02-28', 22.23, 22.23, '35.689', '1995-04-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '03', '1995-03-31', 17.86, 17.86, '35.699', '1995-04-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '04', '1995-04-30', 18.22, 18.22, '35.715', '1995-05-22')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '05', '1995-05-31', 22.61, 22.61, '35.741', '1995-06-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '06', '1995-06-30', 24.96, 24.96, '35.761', '1995-07-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '07', '1995-07-31', 24.97, 24.97, '35.783', '1995-08-28')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '08', '1995-08-31', 27.35, 27.35, '35.805', '1995-09-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '09', '1995-09-30', 28.65, 28.65, '35.820', '1995-10-19')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '10', '1995-10-31', 29.17, 29.17, '35.844', '1995-11-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '11', '1995-11-30', 30.02, 30.02, '35.863', '1995-12-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1995, '12', '1995-12-31', 31.07, 31.07, '35.882', '1996-01-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '01', '1996-01-31', 30.56, 30.56, '35.908', '1996-02-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '02', '1996-02-29', 27.80, 27.80, '35.929', '1996-03-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '03', '1996-03-31', 27.81, 27.81, '35.942', '1996-04-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '04', '1996-04-30', 41.12, 41.12, '35.958', '1996-05-14')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '05', '1996-05-31', 41.87, 41.87, '35.985', '1996-06-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '06', '1996-06-30', 27.94, 27.94, '36.003', '1996-07-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '07', '1996-07-31', 24.33, 24.33, '36.030', '1996-08-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '08', '1996-08-31', 19.66, 19.66, '36.047', '1996-09-19')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '09', '1996-09-30', 23.71, 23.71, '36.068', '1996-10-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '10', '1996-10-31', 22.19, 22.19, '36.092', '1996-11-22')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '11', '1996-11-30', 20.18, 20.18, '36.113', '1996-12-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1996, '12', '1996-12-31', 14.32, 14.32, '36.132', '1997-01-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1997, '07', '1997-07-31', 19.43, 23.73, '36.276', '1997-08-25')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1997, '08', '1997-08-31', 19.86, 24.16, '36.301', '1997-09-29')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1997, '09', '1997-09-30', 18.73, 22.11, '36.321', '1997-10-28')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1997, '10', '1997-10-31', 18.34, 21.80, '36.340', '1997-11-24')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1997, '11', '1997-11-30', 18.72, 21.76, '36.360', '1997-12-22')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1997, '12', '1997-12-31', 21.14, 25.24, '36.377', '1998-01-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '01', '1998-01-31', 21.51, 24.15, '36.400', '1998-02-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '02', '1998-02-28', 29.46, 34.86, '36.420', '1998-03-24')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '03', '1998-03-31', 30.84, 35.79, '36.440', '1998-04-24')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '04', '1998-04-30', 32.27, 36.03, '36.459', '1998-05-22')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '05', '1998-05-31', 38.18, 41.42, '36.475', '1998-06-15')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '06', '1998-06-30', 38.79, 42.22, '36.503', '1998-07-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '07', '1998-07-31', 53.25, 60.92, '36.522', '1998-08-21')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '08', '1998-08-31', 51.28, 56.78, '36.549', '1998-09-29')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '09', '1998-09-30', 63.84, 72.23, '36.567', '1998-10-26')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '10', '1998-10-31', 47.07, 49.61, '36.581', '1998-11-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '11', '1998-11-30', 42.71, 44.95, '36.614', '1999-01-05')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1998, '12', '1998-12-31', 39.72, 44.10, '36.624', '1999-01-19')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '01', '1999-01-31', 36.73, 38.96, '36.652', '1999-03-02')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '02', '1999-02-28', 35.07, 39.73, '36.670', '1999-03-26')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '03', '1999-03-31', 30.55, 34.38, '36.682', '1999-04-16')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '04', '1999-04-30', 27.26, 30.28, '36.703', '1999-05-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '05', '1999-05-31', 24.80, 28.20, '36.726', '1999-06-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '06', '1999-06-30', 24.84, 31.03, '36.749', '1999-07-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '07', '1999-07-31', 23.00, 30.19, '36.770', '1999-08-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '08', '1999-08-31', 21.03, 29.33, '36.793', '1999-09-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '09', '1999-09-30', 21.12, 28.70, '36.812', '1999-10-21')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '10', '1999-10-31', 21.74, 29.00, '36.837', '1999-11-25')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '11', '1999-11-30', 22.95, 28.14, '36.857', '1999-12-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (1999, '12', '1999-12-31', 22.69, 28.13, '36.871', '2000-01-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '01', '2000-01-31', 23.76, 29.15, '36.898', '2000-02-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '02', '2000-02-29', 22.10, 28.97, '36.916', '2000-03-22')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '03', '2000-03-31', 19.78, 25.14, '36.939', '2000-04-27')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '04', '2000-04-30', 20.49, 25.98, '36.952', '2000-05-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '05', '2000-05-31', 19.04, 23.06, '36.976', '2000-06-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '06', '2000-06-30', 21.31, 26.19, '36.996', '2000-07-19')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '07', '2000-07-31', 18.81, 23.42, '37.020', '2000-08-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '08', '2000-08-31', 19.28, 23.69, '37.040', '2000-09-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '09', '2000-09-30', 18.84, 23.69, '37.064', '2000-10-26')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '10', '2000-10-31', 17.43, 21.09, '37.084', '2000-11-23')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '11', '2000-11-30', 17.70, 21.67, '37.114', '2001-01-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2000, '12', '2000-12-31', 17.76, 21.98, '37.121', '2001-01-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '01', '2001-01-31', 17.34, 22.43, '37.142', '2001-02-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '02', '2001-02-28', 16.17, 21.14, '37.160', '2001-03-16')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '03', '2001-03-31', 16.17, 21.07, '37.180', '2001-04-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '04', '2001-04-30', 16.05, 20.02, '37.200', '2001-05-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '05', '2001-05-31', 16.56, 20.82, '37.221', '2001-06-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '06', '2001-06-30', 18.50, 23.37, '37.240', '2001-07-16')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '07', '2001-07-31', 18.54, 22.76, '37.265', '2001-08-21')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '08', '2001-08-31', 19.69, 24.87, '37.287', '2001-09-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '09', '2001-09-30', 27.62, 35.86, '37.307', '2001-10-19')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '10', '2001-10-31', 25.59, 31.31, '37.330', '2001-11-22')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '11', '2001-11-30', 21.51, 26.75, '37.347', '2001-12-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2001, '12', '2001-12-31', 23.57, 27.66, '37.369', '2002-01-22')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '01', '2002-01-31', 28.91, 35.35, '37.388', '2002-02-20')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '02', '2002-02-28', 39.10, 53.56, '37.405', '2002-03-15')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '03', '2002-03-31', 50.10, 55.84, '37.420', '2002-04-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '04', '2002-04-30', 43.59, 48.46, '37.440', '2002-05-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '05', '2002-05-31', 36.20, 38.49, '37.463', '2002-06-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '06', '2002-06-30', 31.64, 35.15, '37.481', '2002-07-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '07', '2002-07-31', 29.90, 32.80, '37.504', '2002-08-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '08', '2002-08-31', 26.92, 30.89, '37.527', '2002-09-14')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '09', '2002-09-30', 26.92, 30.68, '37.547', '2002-10-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '10', '2002-10-31', 29.44, 32.72, '38.141', '2005-03-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '11', '2002-11-30', 30.47, 33.08, '37.589', '2002-12-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2002, '12', '2002-12-31', 29.99, 33.86, '37.607', '2003-01-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '01', '2003-01-31', 31.63, 36.96, '37.630', '2003-02-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '02', '2003-02-28', 29.12, 33.55, '37.647', '2003-03-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '03', '2003-03-31', 25.05, 31.80, '37.667', '2003-04-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '04', '2003-04-30', 24.52, 29.01, '37.685', '2003-05-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '05', '2003-05-31', 20.12, 25.50, '37.709', '2003-06-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '06', '2003-06-30', 18.33, 23.17, '37.728', '2003-07-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '07', '2003-07-31', 18.49, 22.09, '37.748', '2003-08-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '08', '2003-08-31', 18.74, 23.29, '37.771', '2003-09-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '09', '2003-09-30', 19.99, 22.37, '37.793', '2003-10-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '10', '2003-10-31', 16.87, 21.13, '37.815', '2003-11-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '11', '2003-11-30', 17.67, 19.82, '37.835', '2003-12-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2003, '12', '2003-12-31', 16.83, 19.48, '37.856', '2004-01-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '01', '2004-01-31', 15.09, 18.38, '37.876', '2004-02-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '02', '2004-02-29', 14.46, 18.08, '37.895', '2004-03-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '03', '2004-03-31', 15.20, 17.56, '37.916', '2004-04-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '04', '2004-04-30', 15.22, 17.97, '37.935', '2004-05-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '05', '2004-05-31', 15.40, 17.68, '37.955', '2004-06-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '06', '2004-06-30', 14.92, 17.08, '37.975', '2004-07-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '07', '2004-07-31', 14.45, 17.22, '37.998', '2004-08-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '08', '2004-08-31', 15.01, 17.58, '38.017', '2004-09-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '09', '2004-09-30', 15.20, 16.92, '38.039', '2004-10-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '10', '2004-10-31', 15.02, 17.01, '38.061', '2004-11-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '11', '2004-11-30', 14.51, 16.11, '38.083', '2004-12-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2004, '12', '2004-12-31', 15.25, 16.00, '38.104', '2005-01-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '01', '2005-01-31', 14.93, 16.30, '38.124', '2005-02-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '02', '2005-02-28', 14.21, 16.04, '38.143', '2005-03-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '03', '2005-03-31', 14.44, 16.48, '38.164', '2005-04-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '04', '2005-04-30', 13.96, 15.45, '38.183', '2005-05-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '05', '2005-05-31', 14.02, 16.37, '38.205', '2005-06-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '06', '2005-06-30', 13.47, 15.25, '38.226', '2005-07-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '07', '2005-07-31', 13.53, 15.82, '38.247', '2005-08-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '08', '2005-08-31', 13.33, 15.85, '38.268', '2005-09-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '09', '2005-09-30', 12.71, 14.68, '38.291', '2005-10-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '10', '2005-10-31', 13.18, 15.26, '38.309', '2005-11-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '11', '2005-11-30', 12.95, 15.07, '38.332', '2005-12-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2005, '12', '2005-12-31', 12.79, 14.40, '38.354', '2006-01-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '01', '2006-01-31', 12.71, 14.93, '38.376', '2006-02-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '02', '2006-02-28', 12.76, 15.04, '38.394', '2006-03-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '03', '2006-03-31', 12.31, 14.55, '38.414', '2006-04-06')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '04', '2006-04-30', 12.11, 14.16, '38.429', '2006-05-04')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '05', '2006-05-31', 12.15, 14.17, '38.452', '2006-06-06')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '06', '2006-06-30', 11.94, 13.83, '38.476', '2006-07-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '07', '2006-07-31', 12.29, 14.50, '38.495', '2006-08-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '08', '2006-08-31', 12.43, 14.79, '38.517', '2006-09-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '09', '2006-09-30', 12.32, 14.42, '38.537', '2006-10-05')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '10', '2006-10-31', 12.46, 14.87, '38.560', '2006-11-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '11', '2006-11-30', 12.63, 15.20, '38.580', '2006-12-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2006, '12', '2006-12-31', 12.64, 15.23, '38.600', '2007-01-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '01', '2007-01-31', 12.92, 15.78, '38.622', '2007-02-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '02', '2007-02-28', 12.82, 15.50, '38.640', '2007-03-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '03', '2007-03-31', 12.53, 14.94, '38.660', '2007-04-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '04', '2007-04-30', 13.05, 15.99, '38.680', '2007-05-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '05', '2007-05-31', 13.03, 15.94, '38.700', '2007-06-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '06', '2007-06-30', 12.53, 14.91, '38.722', '2007-07-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '07', '2007-07-31', 13.51, 16.17, '38.743', '2007-08-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '08', '2007-08-31', 13.86, 16.59, '38.766', '2007-09-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '09', '2007-09-30', 13.79, 16.53, '38.783', '2007-10-04')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '10', '2007-10-31', 14.00, 16.96, '38.806', '2007-11-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '11', '2007-11-30', 15.75, 19.91, '38.826', '2007-12-06')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2007, '12', '2007-12-31', 16.44, 21.73, '38.847', '2008-01-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '01', '2008-01-31', 18.53, 24.14, '38.869', '2008-02-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '02', '2008-02-29', 17.56, 22.68, '38.885', '2008-03-06')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '03', '2008-03-31', 18.17, 22.24, '38.905', '2008-04-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '04', '2008-04-30', 18.35, 22.62, '38.926', '2008-05-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '05', '2008-05-31', 20.85, 24.00, '38.946', '2008-06-05')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '06', '2008-06-30', 20.09, 22.38, '38.968', '2008-07-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '07', '2008-07-31', 20.30, 23.47, '38.989', '2008-08-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '08', '2008-08-31', 20.09, 22.83, '39.009', '2008-09-04')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '09', '2008-09-30', 19.68, 22.31, '39.034', '2008-10-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '10', '2008-10-31', 19.82, 22.62, '39.053', '2008-11-06')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '11', '2008-11-30', 20.24, 23.18, '39.073', '2008-12-04')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2008, '12', '2008-12-31', 19.65, 21.67, '39.097', '0000-00-00')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '01', '2009-01-31', 19.76, 22.38, '39.114', '2009-02-05')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '02', '2009-02-28', 19.98, 22.89, '39.135', '2009-03-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '03', '2009-03-31', 19.74, 22.37, '39.155', '2009-04-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '04', '2009-04-30', 18.77, 21.46, '39.174', '2009-05-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '05', '2009-05-31', 18.77, 21.54, '39.193', '2009-06-04')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '06', '2009-06-30', 17.56, 20.41, '39.217', '2009-07-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '07', '2009-07-31', 17.26, 20.01, '39.239', '2009-08-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '08', '2009-08-31', 17.04, 19.56, '39.259', '2009-09-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '09', '2009-09-30', 16.58, 18.62, '39.281', '2009-10-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '10', '2009-10-31', 17.62, 20.35, '39.300', '2009-11-05')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '11', '2009-11-30', 17.05, 18.84, '39.323', '2009-12-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2009, '12', '2009-12-31', 16.97, 18.94, '39.344', '2010-01-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '01', '2010-01-31', 16.74, 18.96, '39.362', '2010-02-05')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '02', '2010-02-01', 16.65, 18.55, '39.380', '2010-03-05')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '03', '2010-03-31', 16.44, 18.36, '39.402', '2010-04-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '04', '2010-04-30', 16.23, 17.95, '39.420', '2010-05-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '05', '2010-05-31', 16.40, 17.93, '39.441', '2010-06-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '06', '2010-06-30', 16.10, 17.65, '39.461', '2010-07-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '07', '2010-07-31', 16.34, 17.73, '39.484', '2010-08-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '08', '2010-08-31', 16.28, 17.97, '39.504', '2010-09-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '09', '2010-09-30', 16.10, 17.43, '39.526', '2010-10-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '10', '2010-10-31', 16.38, 17.70, '39.548', '2010-11-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '11', '2010-11-30', 16.25, 17.76, '39.570', '2010-12-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2010, '12', '2010-12-31', 16.45, 17.89, '39.591', '2011-01-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '01', '2011-01-31', 16.29, 17.53, '39.611', '2011-02-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '02', '2011-02-28', 16.37, 17.85, '39.631', '2011-03-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '03', '2011-03-31', 16.00, 17.13, '39.651', '2011-04-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '04', '2011-04-30', 16.37, 17.69, '39.670', '2011-05-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '05', '2011-05-31', 16.64, 18.17, '39.692', '2011-06-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '06', '2011-06-30', 16.09, 17.41, '39.711', '2011-07-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '07', '2011-07-31', 16.52, 18.51, '39.731', '2011-08-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '08', '2011-08-31', 15.94, 17.37, '39.753', '2011-09-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '09', '2011-09-30', 16.00, 17.50, '39.776', '2011-10-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '10', '2011-10-31', 16.39, 18.28, '39.797', '2011-11-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '11', '2011-11-30', 15.43, 16.35, '39.817', '2011-12-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2011, '12', '2011-12-31', 15.03, 15.55, '39.839', '2012-01-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '01', '2012-01-31', 15.70, 16.90, '39.863', '2012-02-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '02', '2012-02-28', 15.18, 15.65, '39.879', '2012-03-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '03', '2012-03-31', 14.97, 15.43, '39.902', '2012-04-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '04', '2012-04-30', 15.41, 16.31, '39.914', '2012-05-03')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '05', '2012-05-31', 15.63, 16.75, '39.943', '2012-06-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '06', '2012-06-30', 15.38, 16.25, '39.961', '2012-07-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '07', '2012-07-30', 15.35, 16.20, '39.980', '2012-08-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '08', '2012-08-31', 15.57, 16.51, '40.005', '2012-09-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '09', '2012-09-30', 15.65, 16.80, '40.025', '2012-10-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '10', '2012-10-30', 15.50, 16.49, '40.047', '2012-11-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '11', '2012-11-30', 15.29, 15.94, '40.069', '2012-12-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2012, '12', '2012-12-31', 15.06, 15.57, '40.088', '2013-01-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '01', '2013-01-31', 14.66, 14.82, '40.108', '2013-02-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '02', '2013-02-28', 15.47, 16.43, '40.127', '2013-03-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '03', '2013-03-31', 14.89, 15.27, '40.143', '2013-04-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '04', '2013-04-30', 15.09, 15.67, '40.163', '2013-05-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '05', '2013-05-31', 15.07, 15.63, '40.187', '2013-06-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '06', '2013-06-30', 14.88, 15.26, '40.203', '2013-07-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '07', '2013-07-31', 14.97, 15.43, '40.224', '2013-08-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '08', '2013-08-31', 15.53, 16.56, '40.247', '2013-09-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '09', '2013-09-30', 15.13, 15.76, '40.267', '2013-10-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '10', '2013-10-31', 14.99, 15.47, '40.292', '2013-11-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '11', '2013-11-30', 14.93, 15.36, '40.312', '2013-12-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2013, '12', '2013-12-31', 15.15, 15.57, '40.333', '2014-01-14')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '01', '2014-01-31', 15.12, 15.73, '40.353', '2014-02-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '02', '2014-02-28', 15.54, 16.27, '40.371', '2014-03-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '03', '2014-03-31', 15.05, 15.59, '40.389', '2014-04-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '04', '2014-04-30', 15.44, 16.38, '40.413', '2014-05-16')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '05', '2014-05-31', 15.54, 16.57, '40.431', '2014-06-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '06', '2014-06-30', 15.56, 16.56, '40.450', '2014-07-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '07', '2014-07-31', 15.86, 17.15, '40.470', '2014-08-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '08', '2014-08-31', 16.23, 17.94, '40.495', '2014-09-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '09', '2014-09-30', 16.16, 17.76, '40.516', '2014-10-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '10', '2014-10-31', 16.65, 18.39, '40.549', '2014-11-26')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '11', '2014-11-30', 16.96, 19.27, '40.565', '2014-12-18')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2014, '12', '2014-12-31', 16.85, 19.17, '40.579', '2015-01-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '01', '2015-01-31', 16.76, 18.70, '40.601', '2015-02-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '02', '2015-02-28', 16.65, 18.76, '40.617', '2015-03-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '03', '2015-03-31', 16.71, 18.87, '40.636', '2015-04-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '04', '2015-04-30', 17.22, 19.51, '40.659', '2015-05-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '05', '2015-05-31', 16.99, 19.46, '40.678', '2015-06-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '06', '2015-06-30', 17.10, 19.68, '40.700', '2015-07-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '07', '2015-07-31', 17.38, 19.83, '40.724', '2015-08-14')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '08', '2015-08-31', 17.49, 20.37, '40.790', '2015-11-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '09', '2015-09-30', 17.86, 20.89, '40.766', '2015-10-14')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '10', '2015-10-31', 18.13, 21.35, '40.787', '2015-11-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '11', '2015-11-30', 18.16, 21.33, '40.808', '2015-12-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2015, '12', '2015-12-31', 18.05, 21.03, '40.827', '2016-01-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '01', '2016-01-31', 17.86, 20.61, '40.846', '2016-02-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '02', '2016-02-29', 17.05, 19.54, '40.865', '2016-03-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '03', '2016-03-31', 17.93, 21.09, '40.882', '2016-04-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '04', '2016-04-30', 17.88, 21.07, '40.901', '2016-05-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '05', '2016-05-31', 18.36, 21.36, '40.923', '2016-06-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '06', '2016-06-30', 18.12, 21.70, '40.943', '2016-07-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '07', '2016-07-31', 18.07, 21.54, '40.963', '2016-08-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '08', '2016-08-31', 18.54, 21.99, '40.985', '2016-09-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '09', '2016-09-30', 18.25, 21.73, '41.008', '2016-10-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '10', '2016-10-31', 18.69, 22.37, '41.028', '2016-11-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '11', '2016-11-30', 18.60, 22.48, '41.048', '2016-12-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2016, '12', '2016-12-31', 18.71, 22.49, '41.072', '2017-01-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '01', '2017-01-31', 17.76, 20.76, '41.093', '2017-02-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '02', '2017-02-28', 18.33, 21.78, '41.110', '2017-03-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '03', '2017-03-31', 18.29, 22.01, '41.132', '2017-04-17')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '04', '2017-04-30', 18.08, 21.46, '41.146', '2017-05-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '05', '2017-05-31', 18.11, 21.56, '41.168', '2017-06-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '06', '2017-06-30', 18.27, 21.92, '41.192', '2017-07-13')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '07', '2017-07-31', 18.00, 21.30, '41.209', '2017-08-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '08', '2017-08-31', 18.09, 21.46, '41.231', '2017-09-07')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '09', '2017-09-30', 18.09, 21.53, '41.254', '2017-10-10')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '10', '2017-10-31', 18.05, 21.53, '41.275', '2017-11-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '11', '2017-11-30', 18.07, 21.25, '41.298', '2017-12-12')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2017, '12', '2017-12-31', 18.14, 21.77, '41.316', '2018-01-09')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2018, '01', '2018-01-31', 17.85, 21.19, '41.340', '2018-02-14')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2018, '02', '2018-02-28', 18.55, 22.58, '41.356', '2018-03-08')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2018, '03', '2018-03-31', 18.10, 21.70, '41.375', '2018-04-11')");
		$this->db->simple_query("REPLACE INTO `intpresbcv` (`anio`, `mes`, `fecha`, `promedio`, `activa`, `gaceta`, `fechag`) VALUES (2018, '04', '2018-04-30', 18.26, 21.93, '41.397', '2018-05-15')");

		//$campos=$this->db->list_fields('intpresbcv');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}
