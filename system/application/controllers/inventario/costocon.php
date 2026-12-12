<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Costocon extends Controller {
	var $mModulo = 'COSTOCON';
	var $titp    = 'RELACION DE CONCILIACION';
	var $tits    = 'RELACION DE CONCILIACION';
	var $url     = 'inventario/costocon/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'COSTOCON', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'328','titulo'=>'Relacion de Consignaciones','mensaje'=>'Relacion de consignacion','panel'=>'CONSIGNACIONES','ejecutar'=>'inventario/costocon/','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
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
		//$grid->wbotonadd(array('id'=>'traemov',   'img'=>'images/engrana.png','alt'=>'Traer Movimientos','label'=>'Traer movimeintos'));
		$grid->wbotonadd(array('id'=>'calcucon',  'img'=>'images/engrana.png','alt'=>'Recalcular Saldos','label'=>'Recalcular saldos'));
		$grid->wbotonadd(array('id'=>'calcoventa','img'=>'images/engrana.png','alt'=>'Recalcular Ventas','label'=>'Recalcular Ventas'));
		$grid->wbotonadd(array('id'=>'traeinc',   'img'=>'images/engrana.png','alt'=>'Trae Incrementa',  'label'=>'Trae Incrementa'));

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
		$param['listados']    = $this->datasis->listados('COSTOCON', 'JQ');
		$param['otros']       = $this->datasis->otros('COSTOCON', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('costocon', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'costocon', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'costocon', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('costocon', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '500', '600' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '
		$("#traemov").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var mreca ={
				state0: {
					html: "<h1>Sobreescribir movimientos desde es:</h1><table><tr><td>Fecha:</td><td><input type=\'text\' id=\'mfechac\' name=\'mfechac\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td><tr></table>",
					buttons: { Proceder: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.prompt.goToState(\'state2\');
							$.post("'.site_url('inventario/costocon/traemov').'",{ fecha:f.mfechac }) 
							.done(function(data){
									$(\'#in_prome2\').text(data);
									$.prompt.goToState(\'state1\');
							});
							return false;
						}
					}
				},
				state1: {
					html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
					focus: 1, buttons: { Ok:true },
					submit: function(e,v,m,f){return true;}
				},
				state2: {
					html: "<h1>Recalculando </h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
					buttons: {},
					submit: function(e,v,m,f){ return false; }
				}
			};

			$.prompt(mreca);
			$("#mfechac").datepicker({dateFormat:"dd/mm/yy"});

		});';

		$bodyscript .= '
		$("#traeinc").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var mtraei ={
				state0: {
					html: "<h1>Trae solo movimientos nuevos:</h1><table><tr><td>Fecha:</td><td><input type=\'text\' id=\'mfechac\' name=\'mfechac\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td><tr></table>",
					buttons: { Proceder: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.prompt.goToState(\'state2\');
							$.post("'.site_url('inventario/costocon/traeinc').'",{ fecha:f.mfechac }) 
							.done(function(data){
									$(\'#in_prome2\').text(data);
									$.prompt.goToState(\'state1\');
							});
							return false;
						}
					}
				},
				state1: {
					html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
					focus: 1, buttons: { Ok:true },
					submit: function(e,v,m,f){return true;}
				},
				state2: {
					html: "<h1>Recalculando </h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
					buttons: {},
					submit: function(e,v,m,f){ return false; }
				}
			};
			$.prompt(mtraei);
			$("#mfechac").datepicker({dateFormat:"dd/mm/yy"});
		});';

		$bodyscript .= '
		$("#calcucon").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var mcucon ={
				state0: {
					html: "<h1>Recalcular saldos de conciliacion?</h1>",
					buttons: { Proceder: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.prompt.goToState(\'state2\');
							$.post("'.site_url('inventario/costocon/calcucon').'", 
								function(data){
									$(\'#in_prome2\').text(data);
									$.prompt.goToState(\'state1\');
							});
							return false;
						}
					}
				},
				state1: {
					html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>Calculo concluido...",
					focus: 1, buttons: { Ok:true },
					submit: function(e,v,m,f){return true;}
				},
				state2: {
					html: "<h1>Recalculano </h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
					buttons: {},
					submit: function(e,v,m,f){ return false; }
				}
			};

			$.prompt(mcucon);
		});';

		$bodyscript .= '
		$("#calcoventa").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var mreca ={
				state0: {
					html: "<h1>Recalcular Movimientos de Venta?</h1><table><tr><td>Fecha:</td><td><input type=\'text\' id=\'mfechac\' name=\'mfechac\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td><tr></table>",
					buttons: { Proceder: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.prompt.goToState(\'state2\');
							$.post("'.site_url('inventario/costocon/calcoventa').'",{ fecha:f.mfechac }) 
							.done(function(data){
									$(\'#in_prome2\').text(data);
									$.prompt.goToState(\'state1\');
							});
							return false;
						}
					}
				},
				state1: {
					html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
					focus: 1, buttons: { Ok:true },
					submit: function(e,v,m,f){return true;}
				},
				state2: {
					html: "<h1>Recalculando </h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
					buttons: {},
					submit: function(e,v,m,f){ return false; }
				}
			};

			$.prompt(mreca);
			$("#mfechac").datepicker({dateFormat:"dd/mm/yy"});

		});';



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
			'width'         => 100,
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


		$grid->addField('ubica');
		$grid->label('Ubica');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));



		$grid->addField('origen');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('cantidad');
		$grid->label('Cantidad');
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


		$grid->addField('vcantidad');
		$grid->label('Vcantidad');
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


		$grid->addField('monto');
		$grid->label('Monto');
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


		$grid->addField('salcant');
		$grid->label('Salcant');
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


		$grid->addField('salvcant');
		$grid->label('Salvcant');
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


		$grid->addField('salcantot');
		$grid->label('Salcantot');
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


		$grid->addField('promedio');
		$grid->label('Promedio');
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


		$grid->addField('promdif');
		$grid->label('Promdif');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('anteri');
		$grid->label('Anteri');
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


		$grid->addField('venta');
		$grid->label('Venta');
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


		$grid->addField('salventa');
		$grid->label('Salventa');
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


		$grid->addField('contado');
		$grid->label('Contado');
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


		$grid->addField('cunitario');
		$grid->label('Cunitario');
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


		$grid->addField('ntrans');
		$grid->label('Ntrans');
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

/*
		$grid->addField('centinela');
		$grid->label('Centinela');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));
*/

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
		$grid->setAdd(    $this->datasis->sidapuede('COSTOCON','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('COSTOCON','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('COSTOCON','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('COSTOCON','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: costoconadd, editfunc: costoconedit, delfunc: costocondel, viewfunc: costoconshow");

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
		$mWHERE = $grid->geneTopWhere('costocon');

		$response   = $grid->getData('costocon', array(array()), array(), false, $mWHERE, 'codigo, fecha, origen' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM costocon WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('costocon', $data);
					echo "Registro Agregado";

					logusu('COSTOCON',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM costocon WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM costocon WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE costocon SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("costocon", $data);
				logusu('COSTOCON',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('costocon', $data);
				logusu('COSTOCON',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM costocon WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM costocon WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM costocon WHERE id=$id ");
				logusu('COSTOCON',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Trae movimiento desde la fecha
	function traemov(){
		$mDESDE   = $this->input->post('fecha');

		if( empty($mDESDE)) $mDESDE = '01/01/2020';
		$mDESDE = substr(human_to_dbdate($mDESDE),0,10);

		$this->db->query("DELETE FROM costocon WHERE fecha >= '${mDESDE}'");

		$mSQL = "
			INSERT INTO costocon (fecha, ubica, codigo, origen, cantidad, monto, saldo, salcant, promedio, anteri, venta, cunitario, ntrans, vcantidad)
			SELECT b.fecha, TRIM(b.almacen) AS ubica, TRIM(a.codigo) AS codigo, '1D' AS origen, 
				SUM(a.cana*IF(b.tipod='E',-1,1)) AS cantidad, 
				0 AS monto, 0 AS saldo, 0 AS salcant,
				0 AS promedio, 0 AS anteri, -SUM(a.cana*IF(b.tipod='E',-1,1)) AS venta, 0 AS cunitario, COUNT(DISTINCT b.id) AS ntrans,
				if(b.ajuste='S',-SUM(a.cana*IF(b.tipod='E',-1,1)),0) vcantidad 
			FROM itscon AS a
			JOIN scon AS b ON  a.id_scon=b.id
			WHERE b.ignora='N' AND b.tipod IN ('R')  AND (b.fecha>='${mDESDE}' OR a.codigo IN (SELECT DISTINCT nuevo FROM sinvfusion WHERE ccosto='N' AND fusion='S'))
			GROUP BY b.fecha, a.codigo";
		$this->db->query($mSQL);

		$mSQL = "
			INSERT INTO costocon (fecha, ubica, codigo, origen, cantidad, vcantidad, monto, saldo, salcant, promedio, anteri, venta, cunitario, ntrans)
			SELECT b.fecha, TRIM(b.almacen) AS ubica, TRIM(a.codigo) AS codigo, '2D' AS origen, SUM(a.cana*IF(b.tipod='E',-1,1)) AS cantidad,
				if(b.ajuste='S',0, -SUM(a.cana*IF(b.tipod='E',-1,1))) vcantidad,
				0 AS monto, 0 AS saldo, 0 AS salcant,
				0 AS promedio, 0 AS anteri, 0 AS venta, 0 AS cunitario, COUNT(DISTINCT b.id) AS ntrans
			FROM itscon AS a
			JOIN scon AS b ON  a.id_scon=b.id
			WHERE b.ignora='N' AND b.tipod IN ('E')  AND (b.fecha>='${mDESDE}' OR a.codigo IN (SELECT DISTINCT nuevo FROM sinvfusion WHERE ccosto='N' AND fusion='S'))
			GROUP BY b.fecha, a.codigo";
		$this->db->query($mSQL);

		$mSQL = "
			INSERT INTO costocon (fecha, ubica, codigo, origen, vcantidad, monto, saldo, salcant, cunitario, anteri, venta, salventa, promedio, ntrans)
			SELECT b.fecha, TRIM(b.almacen) AS ubica, TRIM(c.codigo) AS codigo, '4N' origen, 
				SUM(IF(b.tipo='R',1,-1)*a.cana) AS cantidad, 
				sum(a.ultimo*cana) AS monto, 0 AS saldo, 0 AS salcant,
				ROUND(SUM(a.ultimo*a.cana)/SUM(a.cana),2) AS cunitario,0 AS anterio, SUM(a.ultimo*a.cana) AS venta, 0 AS salventa, 0 AS promedio, 
				COUNT(DISTINCT b.numero) AS ntrans
			FROM itsnte a
			JOIN snte b ON a.numero=b.numero
			JOIN sinv c ON a.codigo=c.codigo
			WHERE b.tipo<>'A' AND c.tipo<>'Servicio' AND (b.fecha>='${mDESDE}' OR c.codigo IN (SELECT DISTINCT nuevo FROM sinvfusion WHERE ccosto='N' AND fusion='S'))
			GROUP BY b.fecha, a.codigo";
		$this->db->query($mSQL);

		$mSQL = "
			INSERT INTO costocon (fecha, ubica, codigo, origen, vcantidad, monto, saldo, salcant, cunitario, anteri, venta, salventa, promedio, ntrans)
			SELECT b.fecha, TRIM(b.almacen) AS ubica, TRIM(a.codigoa) AS codigo, '3I' origen,
				SUM(a.cana*IF(b.tipo_doc='F',-1,1))  AS CANA1,
				SUM(a.costo*IF(b.tipo_doc='F',-1,1)) AS monto, 0 AS saldo, 0 AS salcant, ROUND(SUM(a.costo*a.cana)/SUM(a.cana),2) AS cunitario,
				0 AS anteri, SUM(a.tota) AS venta, 0 AS salventa, a.ultimo AS promedio, COUNT(DISTINCT CONCAT(b.tipo_doc,b.numero)) AS ntrans
			FROM sitems a
			JOIN sfac b ON  a.tipoa=b.tipo_doc AND a.numa=b.numero
			JOIN sinv e ON  a.codigoa=e.codigo
			LEFT JOIN snte c ON b.maestra=c.factura AND b.tipo_doc='FX' AND c.tipo<>'A'
			WHERE b.tipo_doc<>'X' AND c.factura IS NULL AND MID(b.numero,1,1)<>'_' AND (b.fecha>='${mDESDE}' OR e.codigo IN (SELECT DISTINCT nuevo FROM sinvfusion WHERE ccosto='N' AND fusion='S')) AND (b.snteu = '' OR b.snteu IS NULL)
			GROUP BY a.codigoa, b.fecha
			HAVING CANA1<>0";
		$this->db->query($mSQL);

		$this->db->query("UPDATE costocon SET centinela = ''");

		//$query = $this->db->query('CALL sp_pasaconci()');
		$this->calcucon();
		echo 'Data actualizada y recalculada ';
		return true;

	}
	//********************************************* 
	// Recalcula solo las ventas 
	function calcoventa(){

		$mDESDE   = $this->input->post('fecha');

		if( empty($mDESDE)) $mDESDE = '01/01/2020';
		$mDESDE = substr(human_to_dbdate($mDESDE),0,10);

		$this->db->query("DELETE FROM costocon WHERE fecha >= '${mDESDE}' AND origen = '3I'");

		$mSQL = "
		INSERT INTO costocon (fecha, ubica, codigo, origen, vcantidad, monto, saldo, salcant, cunitario, anteri, venta, salventa, promedio, ntrans)
		SELECT b.fecha, TRIM(b.almacen) AS ubica, TRIM(a.codigoa) AS codigo, '3I' origen,
			SUM(a.cana*IF(b.tipo_doc='F',-1,1))  AS CANA1,
			SUM(a.costo*IF(b.tipo_doc='F',-1,1)) AS monto, 0 AS saldo, 0 AS salcant, ROUND(SUM(a.costo*a.cana)/SUM(a.cana),2) AS cunitario,
			0 AS anteri, SUM(a.tota) AS venta, 0 AS salventa, a.ultimo AS promedio, COUNT(DISTINCT CONCAT(b.tipo_doc,b.numero)) AS ntrans
		FROM sitems a
		JOIN sfac b ON  a.tipoa=b.tipo_doc AND a.numa=b.numero
		JOIN sinv e ON  a.codigoa=e.codigo
		LEFT JOIN snte c ON b.maestra=c.factura AND b.tipo_doc='FX' AND c.tipo<>'A'
		WHERE b.tipo_doc<>'X' AND c.factura IS NULL AND MID(b.numero,1,1)<>'_' AND (b.fecha>='${mDESDE}' OR e.codigo IN (SELECT DISTINCT nuevo FROM sinvfusion WHERE ccosto='N' AND fusion='S')) AND (b.snteu = '' OR b.snteu IS NULL)
		GROUP BY a.codigoa, b.fecha
		HAVING CANA1<>0";

		$this->db->query($mSQL);

		$this->db->query("UPDATE costocon SET centinela = ''");

		//$query = $this->db->query('CALL sp_pasaconci()');
		$this->calcucon();
		echo 'Data actualizada y recalculada ';
		return true;
	}

	//******************************************************************
	// Trae movimiento desde la fecha
	function traeinc(){
		$mDESDE   = $this->input->post('fecha');

		if( empty($mDESDE)) $mDESDE = '01/01/2020';
		$mDESDE = substr(human_to_dbdate($mDESDE),0,10);


		$mSQL = "
			INSERT IGNORE INTO costocon (fecha, ubica, codigo, origen, cantidad, monto, saldo, salcant, promedio, anteri, venta, cunitario, ntrans, vcantidad)
			SELECT b.fecha, TRIM(b.almacen) AS ubica, TRIM(a.codigo) AS codigo, '1D' AS origen, 
				SUM(a.cana*IF(b.tipod='E',-1,1)) AS cantidad, 
				0 AS monto, 0 AS saldo, 0 AS salcant,
				0 AS promedio, 0 AS anteri, -SUM(a.cana*IF(b.tipod='E',-1,1)) AS venta, 0 AS cunitario, COUNT(DISTINCT b.id) AS ntrans,
				if(b.ajuste='S',-SUM(a.cana*IF(b.tipod='E',-1,1)),0) vcantidad 
			FROM itscon AS a
			JOIN scon AS b ON  a.id_scon=b.id
			WHERE b.ignora='N' AND b.tipod IN ('R')  AND (b.fecha>='${mDESDE}' OR a.codigo IN (SELECT DISTINCT nuevo FROM sinvfusion WHERE ccosto='N' AND fusion='S'))
			GROUP BY b.fecha, a.codigo";
		$this->db->query($mSQL);

		$mSQL = "
			INSERT IGNORE INTO costocon (fecha, ubica, codigo, origen, cantidad, vcantidad, monto, saldo, salcant, promedio, anteri, venta, cunitario, ntrans)
			SELECT b.fecha, TRIM(b.almacen) AS ubica, TRIM(a.codigo) AS codigo, '2D' AS origen, SUM(a.cana*IF(b.tipod='E',-1,1)) AS cantidad,
				if(b.ajuste='S',0, -SUM(a.cana*IF(b.tipod='E',-1,1))) vcantidad,
				0 AS monto, 0 AS saldo, 0 AS salcant,
				0 AS promedio, 0 AS anteri, 0 AS venta, 0 AS cunitario, COUNT(DISTINCT b.id) AS ntrans
			FROM itscon AS a
			JOIN scon AS b ON  a.id_scon=b.id
			WHERE b.ignora='N' AND b.tipod IN ('E')  AND (b.fecha>='${mDESDE}' OR a.codigo IN (SELECT DISTINCT nuevo FROM sinvfusion WHERE ccosto='N' AND fusion='S'))
			GROUP BY b.fecha, a.codigo";
		$this->db->query($mSQL);

		$mSQL = "
			INSERT IGNORE INTO costocon (fecha, ubica, codigo, origen, vcantidad, monto, saldo, salcant, cunitario, anteri, venta, salventa, promedio, ntrans)
			SELECT b.fecha, TRIM(b.almacen) AS ubica, TRIM(c.codigo) AS codigo, '4N' origen, 
				SUM(IF(b.tipo='R',1,-1)*a.cana) AS cantidad, 
				sum(a.ultimo*cana) AS monto, 0 AS saldo, 0 AS salcant,
				ROUND(SUM(a.ultimo*a.cana)/SUM(a.cana),2) AS cunitario,0 AS anterio, SUM(a.ultimo*a.cana) AS venta, 0 AS salventa, 0 AS promedio, 
				COUNT(DISTINCT b.numero) AS ntrans
			FROM itsnte a
			JOIN snte b ON a.numero=b.numero
			JOIN sinv c ON a.codigo=c.codigo
			WHERE b.tipo<>'A' AND MID(c.tipo,1,1)<>'S' AND (b.fecha>='${mDESDE}' OR c.codigo IN (SELECT DISTINCT nuevo FROM sinvfusion WHERE ccosto='N' AND fusion='S'))
			GROUP BY b.fecha, a.codigo";
		$this->db->query($mSQL);

		$mSQL = "
			INSERT IGNORE INTO costocon (fecha, ubica, codigo, origen, vcantidad, monto, saldo, salcant, cunitario, anteri, venta, salventa, promedio, ntrans)
			SELECT b.fecha, TRIM(b.almacen) AS ubica, TRIM(a.codigoa) AS codigo, '3I' origen,
				SUM(a.cana*IF(b.tipo_doc='F',-1,1))  AS CANA1,
				SUM(a.costo*IF(b.tipo_doc='F',-1,1)) AS monto, 0 AS saldo, 0 AS salcant, ROUND(SUM(a.costo*a.cana)/SUM(a.cana),2) AS cunitario,
				0 AS anteri, SUM(a.tota) AS venta, 0 AS salventa, a.ultimo AS promedio, COUNT(DISTINCT CONCAT(b.tipo_doc,b.numero)) AS ntrans
			FROM sitems a
			JOIN sfac b ON  a.tipoa=b.tipo_doc AND a.numa=b.numero
			JOIN sinv e ON  a.codigoa=e.codigo
			LEFT JOIN snte c ON b.maestra=c.factura AND b.tipo_doc='FX' AND c.tipo<>'A'
			WHERE b.tipo_doc<>'X' AND c.factura IS NULL AND MID(b.numero,1,1)<>'_' AND (b.fecha>='${mDESDE}' OR e.codigo IN (SELECT DISTINCT nuevo FROM sinvfusion WHERE ccosto='N' AND fusion='S')) AND (b.snteu = '' OR b.snteu IS NULL)
			AND b.fecha>='${mDESDE}'
			GROUP BY a.codigoa, b.fecha
			HAVING CANA1<>0";
		$this->db->query($mSQL);

		$this->db->query("UPDATE costocon SET centinela = ''");

		//$query = $this->db->query('CALL sp_pasaconci()');
		$this->calcucon();
		echo 'Data actualizada y recalculada ';
		return true;

	}


	//******************************************************************
	// Calcula los totales en costocon
	function calcucon(){
		$this->db->query('UPDATE costocon SET centinela="" ');
		$mSQL = '
		SELECT a.codigo, a.origen, a.fecha, a.id, cantidad, vcantidad 
		FROM costocon a 
		JOIN sinv AS b ON a.codigo=b.codigo 
		ORDER BY a.codigo,a.fecha,a.origen';
		$query = $this->db->query($mSQL);

		$mcodigo = 'AAXAAAAAXAAAAAAXX';
		$mborra  = 0;
		$msaldo  = 0;
		$mvsaldo = 0;
		$mtsaldo = 0;
		$masaldo = 0;

		if ( $query->num_rows() > 0 ){
			foreach( $query->result() AS $row ){
				if( $mcodigo <> $row->codigo ){
					$mborra  = 0;
					$mcodigo = $row->codigo;
					$msaldo  = 0;
					$mvsaldo = 0;
				}

				if ( $mborra == 0 ){
					if( $row->origen == '1D' ){
						$mborra  = 1;
						$msaldo  = $row->cantidad;
						$mvsaldo = $row->vcantidad;
						$mtsaldo = $row->cantidad;
						$this->db->query('UPDATE costocon SET salcant='.$msaldo.', salvcant = '.$mvsaldo.', salcantot='.$mtsaldo.' WHERE id='.$row->id);
					} else {
						$this->db->query('DELETE FROM costocon WHERE id='.$row->id);
					}
				} else {
					$msaldo  = $msaldo  + $row->cantidad;
					$mvsaldo = $mvsaldo + $row->vcantidad;
			
					if ( $row->origen == '1D' && $mtsaldo < 0 ){
						$mtsaldo = $row->cantidad + $masaldo;
					} else {
						if ( $row->origen <> '2D' ){
							if ( $row->cantidad == 0 ){
								$mtsaldo = $mtsaldo + $row->vcantidad;
							} else {
								$mtsaldo = $mtsaldo + $row->cantidad;
							}
						}
					}
					if ( $mtsaldo < 0 && in_array($row->origen, array('3I','4N'))){
						$msaldo  = $msaldo  - $row->cantidad;
						$mvsaldo = $mvsaldo - $masaldo; 
						$this->db->query('UPDATE costocon SET cantidad=0, vcantidad=-'.$masaldo.', monto=monto*(-'.$masaldo.')/cantidad, salcant='.$msaldo.', salvcant='.$mvsaldo.', salcantot=0 WHERE id='.$row->id);
						$masaldo = 0;
					} else {
						if( $row->origen == '2D' ){
							$mtsaldo   = $masaldo;
							$this->db->query('UPDATE costocon SET salcant='.$msaldo.', salvcant='.$mvsaldo.', salcantot='.$mtsaldo.' WHERE id='.$row->id);
						} else {
							$this->db->query('UPDATE costocon SET salcant='.$msaldo.', salvcant='.$mvsaldo.', salcantot='.$mtsaldo.' WHERE id='.$row->id);
							$masaldo   = $mtsaldo;
						}
					}
				}
			}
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
		});
		';

		$edit = new DataEdit('', 'costocon');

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

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;
		$edit->codigo->mode='autohide';

		$edit->ubica = new inputField('Ubica','ubica');
		$edit->ubica->rule='';
		$edit->ubica->size =6;
		$edit->ubica->maxlength =4;

		$edit->origen = new inputField('Origen','origen');
		$edit->origen->rule='';
		$edit->origen->size =4;
		$edit->origen->maxlength =2;

		$edit->cantidad = new inputField('Cantidad','cantidad');
		$edit->cantidad->rule='numeric';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->size =13;
		$edit->cantidad->maxlength =15;

		$edit->vcantidad = new inputField('Vcantidad','vcantidad');
		$edit->vcantidad->rule='numeric';
		$edit->vcantidad->css_class='inputnum';
		$edit->vcantidad->size =13;
		$edit->vcantidad->maxlength =15;

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;

		$edit->saldo = new inputField('Saldo','saldo');
		$edit->saldo->rule='numeric';
		$edit->saldo->css_class='inputnum';
		$edit->saldo->size =19;
		$edit->saldo->maxlength =17;

		$edit->salcant = new inputField('Salcant','salcant');
		$edit->salcant->rule='numeric';
		$edit->salcant->css_class='inputnum';
		$edit->salcant->size =13;
		$edit->salcant->maxlength =15;

		$edit->salvcant = new inputField('Salvcant','salvcant');
		$edit->salvcant->rule='numeric';
		$edit->salvcant->css_class='inputnum';
		$edit->salvcant->size =13;
		$edit->salvcant->maxlength =15;

		$edit->salcantot = new inputField('Salcantot','salcantot');
		$edit->salcantot->rule='numeric';
		$edit->salcantot->css_class='inputnum';
		$edit->salcantot->size =13;
		$edit->salcantot->maxlength =15;

		$edit->promedio = new inputField('Promedio','promedio');
		$edit->promedio->rule='numeric';
		$edit->promedio->css_class='inputnum';
		$edit->promedio->size =19;
		$edit->promedio->maxlength =17;

		$edit->promdif = new inputField('Promdif','promdif');
		$edit->promdif->rule='';
		$edit->promdif->size =24;
		$edit->promdif->maxlength =22;

		$edit->anteri = new inputField('Anteri','anteri');
		$edit->anteri->rule='numeric';
		$edit->anteri->css_class='inputnum';
		$edit->anteri->size =17;
		$edit->anteri->maxlength =15;

		$edit->venta = new inputField('Venta','venta');
		$edit->venta->rule='numeric';
		$edit->venta->css_class='inputnum';
		$edit->venta->size =19;
		$edit->venta->maxlength =17;

		$edit->salventa = new inputField('Salventa','salventa');
		$edit->salventa->rule='numeric';
		$edit->salventa->css_class='inputnum';
		$edit->salventa->size =17;
		$edit->salventa->maxlength =15;

		$edit->contado = new inputField('Contado','contado');
		$edit->contado->rule='numeric';
		$edit->contado->css_class='inputnum';
		$edit->contado->size =17;
		$edit->contado->maxlength =15;

		$edit->cunitario = new inputField('Cunitario','cunitario');
		$edit->cunitario->rule='numeric';
		$edit->cunitario->css_class='inputnum';
		$edit->cunitario->size =20;
		$edit->cunitario->maxlength =18;

		$edit->ntrans = new inputField('Ntrans','ntrans');
		$edit->ntrans->rule='integer';
		$edit->ntrans->css_class='inputonlynum';
		$edit->ntrans->size =13;
		$edit->ntrans->maxlength =11;

		$edit->centinela = new textareaField('Centinela','centinela');
		$edit->centinela->rule='';
		$edit->centinela->cols = 70;
		$edit->centinela->rows = 4;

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
			$data['content']  =  $this->load->view('view_costocon', $conten, false);
		}
	}

	function _pre_insert($do){
		$do->set('editado','S');
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$do->set('editado','S');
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
		if (!$this->db->table_exists('costocon')) {
			$mSQL="
			CREATE TABLE costocon (
				fecha      DATE          NULL DEFAULT '0000-00-00',
				ubica      CHAR(4)       NULL,
				codigo     CHAR(15)      NULL,
				origen     CHAR(2)       NULL DEFAULT '',
				cantidad   DECIMAL(15,3) NULL DEFAULT 0.000,
				vcantidad  DECIMAL(15,3) NULL DEFAULT 0.000,
				monto      DECIMAL(17,2) NULL DEFAULT 0.00,
				saldo      DECIMAL(17,2) NULL DEFAULT 0.00,
				salcant    DECIMAL(15,3) NULL DEFAULT 0.000,
				salvcant   DECIMAL(15,3) NULL DEFAULT 0.000,
				salcantot  DECIMAL(15,3) NULL DEFAULT 0.000,
				promedio   DECIMAL(17,3) NULL DEFAULT 0.000,
				promdif    DECIMAL(17,3) NULL DEFAULT 0,
				anteri     DECIMAL(15,3) NULL DEFAULT 0.000,
				venta      DECIMAL(17,2) NULL DEFAULT 0.00,
				salventa   DECIMAL(15,3) NULL DEFAULT 0.000,
				contado    DECIMAL(15,3) NULL DEFAULT 0.000,
				cunitario  DECIMAL(18,2) NULL DEFAULT 0.00,
				ntrans     INT(11)       NULL DEFAULT 0,
				modificado TIMESTAMP     NULL DEFAULT NULL ON UPDATE current_timestamp(),
				centinela  TEXT          DEFAULT NULL,
				editado    CHAR(1)       DEFAULT NULL DEFAULT 'N',
				id         INT(11)       NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id),
			  UNIQUE KEY codigo (codigo, fecha, origen),
			  KEY fecha (fecha)
			) ENGINE=MyISAM 
			ROW_FORMAT=FIXED";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('costocon');
		if(!in_array('modificado',$campos)) $this->db->query('ALTER TABLE costocon ADD COLUMN modificado TIMESTAMP NULL DEFAULT NULL ON UPDATE current_timestamp()');
		if(!in_array('editado',   $campos)) $this->db->query('ALTER TABLE costocon ADD COLUMN editado    CHAR(1) DEFAULT NULL DEFAULT "N"');
	}
}

?>
