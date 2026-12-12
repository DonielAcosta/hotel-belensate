<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Cfpcm extends Controller {
	var $mModulo = 'CFPCM';
	var $titp    = 'Configuracion Propuesta Comercial';
	var $tits    = 'Configuracion Propuesta Comercial';
	var $url     = 'ventas/cfpcm/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CFPCM', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'19O','titulo'=>'Conf. Propuesta Comercial','mensaje'=>'Conf. Propuesta Comercial','panel'=>'TRANSACCIONES','ejecutar'=>'ventas/cfpcm','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('CFPCM', 'JQ');
		$param['otros']       = $this->datasis->otros('CFPCM', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('cfpcm', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'cfpcm', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'cfpcm', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('cfpcm', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '510', '550' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '510', '550' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '510', '550' );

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
		
		$grid->addField('codigoa');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));
		
		
		$grid->addField('vehiculo');
		$grid->label('Vehiculo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));
		
		
		$grid->addField('accion');
		$grid->label('Accion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));
		

		$grid->addField('porcinicial');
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


		$grid->addField('setra');
		$grid->label('Setra');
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
		
		
		$grid->addField('titulo');
		$grid->label('Titulo');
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
		


		$grid->addField('porcseguro');
		$grid->label('Seguro');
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
		
		
		$grid->addField('porcadmon');
		$grid->label('Administración');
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


		$grid->addField('porcflat');
		$grid->label('Flat');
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
		
		
		$grid->addField('tasacuotas');
		$grid->label('Cambio de Tasa');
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
		
		
		$grid->addField('tasainteresmin');
		$grid->label('Tasa Interes Min');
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


		$grid->addField('tasainteresmax');
		$grid->label('Tasa Interes Max');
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


		$grid->addField('cobranza');
		$grid->label('Cobranza');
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


		$grid->addField('maxcuotaini');
		$grid->label('Max. Cuotas');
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


		$grid->addField('maxpagos');
		$grid->label('Max. Pagos');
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


		$grid->addField('nrocuotas');
		$grid->label('Nro Cuotas');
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
		$grid->setAdd(    $this->datasis->sidapuede('CFPCM','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('CFPCM','MODIFICA%'));
		//$grid->setDelete( $this->datasis->sidapuede('CFPCM','BORR_REG%'));
		$grid->setDelete(false);
		$grid->setSearch( $this->datasis->sidapuede('CFPCM','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: cfpcmadd, editfunc: cfpcmedit, delfunc: cfpcmdel, viewfunc: cfpcmshow");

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
		$mWHERE = $grid->geneTopWhere('cfpcm');

		$response   = $grid->getData('cfpcm', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM cfpcm WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('cfpcm', $data);
					echo "Registro Agregado";

					logusu('CFPCM',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM cfpcm WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM cfpcm WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE cfpcm SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("cfpcm", $data);
				logusu('CFPCM',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('cfpcm', $data);
				logusu('CFPCM',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM cfpcm WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM cfpcm WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM cfpcm WHERE id=$id ");
				logusu('CFPCM',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'cfpcm');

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
		
		$edit->codigoa = new inputField('Codigo','codigoa');
		$edit->codigoa->rule='required';
		$edit->codigoa->size =15;
		$edit->codigoa->maxlength =15;

		$edit->vehiculo = new inputField('Vehiculo','vehiculo');
		$edit->vehiculo->rule='required';
		$edit->vehiculo->size =50;
		$edit->vehiculo->maxlength =100;
		
		$edit->accion = new dropdownField('Accion', 'accion');
		$edit->accion->option('','Tipo De Cuota');
		$edit->accion->option('V','Venta');
		$edit->accion->option('F','Financiamiento');
		$edit->accion->style = 'width:105px';
		$edit->accion->insertValue = '';
		$edit->accion->rule='required';
		$edit->accion->onchange='changeaccion();';

		$edit->porcinicial = new inputField('Inicial','porcinicial');
		$edit->porcinicial->rule='numeric|required';
		$edit->porcinicial->css_class='inputnum';
		$edit->porcinicial->size =7;
		$edit->porcinicial->maxlength =5;
		$edit->porcinicial->append('%');
		$edit->porcinicial->insertValue = 35;

		$edit->setra = new inputField('Setra','setra');
		$edit->setra->rule='numeric|required';
		$edit->setra->css_class='inputnum';
		$edit->setra->size =12;
		$edit->setra->maxlength =20;
		$edit->setra->append('USD');
		$edit->setra->insertValue = 270;
		
		$edit->titulo = new inputField('Titulo','titulo');
		$edit->titulo->rule='numeric|required';
		$edit->titulo->css_class='inputnum';
		$edit->titulo->size =12;
		$edit->titulo->maxlength =20;
		$edit->titulo->append('USD');
		$edit->titulo->insertValue = 370;

		$edit->porcseguro = new inputField('Seguro','porcseguro');
		$edit->porcseguro->rule='numeric|required';
		$edit->porcseguro->css_class='inputnum';
		$edit->porcseguro->size =7;
		$edit->porcseguro->maxlength =5;
		$edit->porcseguro->append('%');
		$edit->porcseguro->insertValue = 3;
		
		$edit->porcadmon = new inputField('Administración','porcadmon');
		$edit->porcadmon->rule='numeric|required';
		$edit->porcadmon->css_class='inputnum';
		$edit->porcadmon->size =7;
		$edit->porcadmon->maxlength =5;
		$edit->porcadmon->append('%');
		$edit->porcadmon->insertValue = 3;

		$edit->porcflat = new inputField('Flat','porcflat');
		$edit->porcflat->rule='numeric|required';
		$edit->porcflat->css_class='inputnum';
		$edit->porcflat->size =7;
		$edit->porcflat->maxlength =5;
		$edit->porcflat->append('%');
		$edit->porcflat->insertValue = 3;
		
		$edit->tasacuotas = new inputField('Cambio de tasa','tasacuotas');
		$edit->tasacuotas->rule='numeric|required';
		$edit->tasacuotas->css_class='inputnum';
		$edit->tasacuotas->size =7;
		$edit->tasacuotas->maxlength =5;
		$edit->tasacuotas->append('Cantidad limite de cuotas para el cambio de la tasa');
		$edit->tasacuotas->insertValue = 18;

		$edit->tasainteresmax = new inputField('Tasa Interes Max','tasainteresmax');
		$edit->tasainteresmax->rule='numeric|required';
		$edit->tasainteresmax->css_class='inputnum';
		$edit->tasainteresmax->size =7;
		$edit->tasainteresmax->maxlength =5;
		$edit->tasainteresmax->append('%');
		$edit->tasainteresmax->insertValue = 24;
		
		$edit->tasainteresmin = new inputField('Tasa Interes Min','tasainteresmin');
		$edit->tasainteresmin->rule='numeric|required';
		$edit->tasainteresmin->css_class='inputnum';
		$edit->tasainteresmin->size =7;
		$edit->tasainteresmin->maxlength =5;
		$edit->tasainteresmin->append('%');
		$edit->tasainteresmin->insertValue = 18;

		$edit->cobranza = new inputField('Cobranza','cobranza');
		$edit->cobranza->rule='numeric|required';
		$edit->cobranza->css_class='inputnum';
		$edit->cobranza->size =12;
		$edit->cobranza->maxlength =20;
		$edit->cobranza->append('USD');
		$edit->cobranza->insertValue = 250;

		$edit->maxcuotaini = new inputField('Max. Cuotas','maxcuotaini');
		$edit->maxcuotaini->rule='numeric|required';
		$edit->maxcuotaini->css_class='inputnum';
		$edit->maxcuotaini->size =12;
		$edit->maxcuotaini->maxlength =20;
		$edit->maxcuotaini->append('Maximo de cuotas para el tipo de cuota variable');
		$edit->maxcuotaini->insertValue = 5;

		$edit->maxpagos = new inputField('Max. Pagos','maxpagos');
		$edit->maxpagos->rule='numeric|required';
		$edit->maxpagos->css_class='inputnum';
		$edit->maxpagos->size =12;
		$edit->maxpagos->maxlength =20;
		$edit->maxpagos->append('Maximo de cuotas para la el pago de la inicial');
		$edit->maxpagos->insertValue = 9;

		$edit->nrocuotas = new inputField('Nro Cuotas','nrocuotas');
		$edit->nrocuotas->rule='numeric|required';
		$edit->nrocuotas->css_class='inputnum';
		$edit->nrocuotas->size =12;
		$edit->nrocuotas->maxlength =20;
		$edit->nrocuotas->append('Maximo de cuotas a financiar');
		$edit->nrocuotas->insertValue = 36;
		
		$edit->cod_prv = new inputField('Proveedor','cod_prv');
		$edit->cod_prv->rule='required';
		$edit->cod_prv->size =5;
		$edit->cod_prv->maxlength =5;

		$edit->proveed = new inputField('Nombre','proveed');
		$edit->proveed->rule='required';
		$edit->proveed->size =50;
		$edit->proveed->maxlength =100;
		
		$edit->fiscal = new inputField('Fiscal','fiscal');
		$edit->fiscal->rule='required';
		$edit->fiscal->size =2;
		$edit->fiscal->maxlength =2;
		//$edit->fiscal->style = 'font-weight: bold;text-align: center;background: #000000; color: #FFFF00;';
		
		/*
		$edit->tipo = new freeField('Fiscal','tipo');
		$edit->tipo->size =10;
		$edit->tipo->maxlength =10;
		$edit->tipo->style = 'font-weight: bold;text-align: center;background: #000000; color: #FFFF00;';*/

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
			$data['content']  =  $this->load->view('view_cfpcm', $conten, false);
		}
	}

	function _pre_insert($do){
		$codigoa 	= $do->get('codigoa');
		$dbcodigoa 	= $this->db->escape($codigoa);
		
		$mSQL = "SELECT COUNT(*) FROM cfpcm WHERE codigoa=${dbcodigoa}";
		$cana = floatval($this->datasis->dameval($mSQL));
		if($cana>0){
			$do->error_message_ar['pre_ins']='El codigo del vehiculo ya se encuentra registrado';
			return false;	
		}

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
		if (!$this->db->table_exists('cfpcm')) {
			$mSQL="CREATE TABLE `cfpcm` (
			  `codigoa` CHAR(15) NOT NULL DEFAULT '',
			  `vehiculo` CHAR(100) NOT NULL DEFAULT '',
			  `porcinicial` decimal(5,2) NOT NULL DEFAULT 35.00 COMMENT 'Porcentaje inicial',
			  `setra` decimal(20,2) NOT NULL DEFAULT 0.00 COMMENT 'Setra placas',
			  `titulo` decimal(20,2) NOT NULL DEFAULT 0.00 COMMENT 'Titulo',
			  `porcseguro` decimal(5,2) NOT NULL DEFAULT 3.00 COMMENT 'Porcentaje seguro',
			  `porcadmon` DECIMAL(5,2) NOT NULL DEFAULT '3.00' COMMENT 'Porcentaje administracion',
			  `porcflat` decimal(5,2) NOT NULL DEFAULT 3.00 COMMENT 'Porcentaje comision flat',
			  `tasacuotas` INT(11) NOT NULL DEFAULT '18' COMMENT 'Limite de coutas para cambiar la tasa',
			  `tasainteresmax` DECIMAL(5,2) NOT NULL DEFAULT '24.00' COMMENT 'Tasa de interes maxima',
			  `tasainteresmin` DECIMAL(5,2) NOT NULL DEFAULT '18.00' COMMENT 'Tasa de interes minima',
			  `cobranza` decimal(20,2) NOT NULL DEFAULT 250.00,
			  `maxcuotaini` INT(11) NOT NULL DEFAULT '5' COMMENT 'Maximo cuotas inicial',
			  `maxpagos` INT(11) NOT NULL DEFAULT '9' COMMENT 'Maximo de pagos',
			  `nrocuotas` INT(11) NOT NULL DEFAULT '36' COMMENT 'Numero de cuotas',
			  `cod_prv` CHAR(5) NOT NULL DEFAULT '',
			  `proveed` CHAR(50) NOT NULL DEFAULT '',
			  `fiscal` CHAR(1) NOT NULL DEFAULT 'N',
			  `accion` CHAR(1) NOT NULL DEFAULT 'V' COMMENT '(V)Venta (F)Financiamiento',
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`) USING BTREE,
			  UNIQUE INDEX `codigoa` (`codigoa`) USING BTREE
			) ENGINE=Aria DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci PAGE_CHECKSUM=1 COMMENT='Configuracion de propuesta comercial'";
			$this->db->query($mSQL);
		}
		
		$campos=$this->db->list_fields('cfpcm');
		if(!in_array('titulo',$campos))$this->db->query("ALTER TABLE cfpcm ADD COLUMN titulo decimal(20,2) NOT NULL DEFAULT 0.00 COMMENT 'Titulo'");
		if(!in_array('accion',$campos))$this->db->query("ALTER TABLE cfpcm ADD COLUMN `accion` CHAR(1) NOT NULL DEFAULT 'V' COMMENT '(V)Venta (F)Financiamiento'");

		$sql = floatval($this->datasis->dameval('SELECT COUNT(*) FROM cfpcm'));
		if($sql==0){
			$mSQL = "INSERT INTO `cfpcm` (`porcinicial`, `setra`, `porcseguro`, `porcflat`, `tasainteres`, 
			`cobranza`, `maxcuotaini`, `maxpagos`, `nrocuotas`) 
			VALUES (35.00, 270.00, 3.00, 3.00, 24.00, 250.00, 5, 9, 36);";
			//$this->db->query($mSQL);
		}
		
		$sql = floatval($this->datasis->dameval('SELECT COUNT(*) FROM cfpcm WHERE codigoa = "FINANCIA"'));
		if($sql==0){
			$sql = floatval($this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo = "FINANCIA"'));
			if($sql>0){
				$mSQL = "INSERT INTO `cfpcm` (`codigoa`, `vehiculo`, `accion`, `porcinicial`, `setra`, `porcseguro`,
				`porcadmon`, `porcflat`, `tasacuotas`, `tasainteresmax`, `tasainteresmin`, `cobranza`, 
				`maxcuotaini`,`maxpagos`, `nrocuotas`, `cod_prv`, `proveed`, `fiscal`, `titulo`)
				SELECT codigo, descrip, 'F', 0, 0, 0, 2, 3, 18, 24, 18, 100, 5, 9, 36, 'MACK', 'MACK DE VENEZUELA CA', 'E', 0
				FROM sinv
				WHERE codigo = 'FINANCIA'";
				$this->db->query($mSQL);
			}
		}
	}
}

?>
