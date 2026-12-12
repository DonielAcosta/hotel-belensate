<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Hres extends Controller {
	var $mModulo = 'HRES';
	var $titp    = 'RESERVACIONES DE HOTEL';
	var $tits    = 'RESERVACIONES DE HOTEL';
	var $url     = 'hospitalidad/hres/';
	var $eurodolar = 'N';
	var $monemas   = 'USD';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'HRES', $ventana=0, $this->titp  );
		$this->monemas    = 'USD';
		$this->eurodolar  = $this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');
		if ($this->eurodolar=='S') $this->monemas = 'EUR';

	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'801','titulo'=>'Reservaciones','mensaje'=>'Reservaciones','panel'=>'HOTEL','ejecutar'=>'hospitalidad/reserva','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"fcheckin",  "img"=>"images/engrana.png",  "alt" => "Checkin", "label"=>"Check In"));
		$grid->wbotonadd(array("id"=>"frcheckou", "img"=>"images/engrana.png",  "alt" => "Reversar Check out", "label"=>"Reversar Checkout"));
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
		$param['listados']    = $this->datasis->listados('HRES', 'JQ');
		$param['otros']       = $this->datasis->otros('HRES', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('hres', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'hres', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'hres', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('hres', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '450', '600' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '
		$("#fcheckin").click( function(){
			var id  = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret  = $("'.$ngrid.'").getRowData(id);
				if (ret.checkin == "0000-00-00"){
					$.post("'.site_url('hospitalidad/hres/checkin/modify/').'/"+id, 
					function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("option", "width", 770 );
						$("#fedita").dialog("option", "height", 550 );
						$("#fedita").dialog("open");
					});
				} else {
					$.prompt("<h1>Esta Reservacion ya tiene entrada (check In) para el dia "+ret.checkin+"</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione una Reservacion</h1>");
			}
		});';

		$bodyscript .= '
		$("#frcheckou").click( function(){
			var id  = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret  = $("'.$ngrid.'").getRowData(id);
				if (ret.checkout != "0000-00-00"){
					$.prompt("<h1>¿Reversar el checkout de la Habitacion "+ret.habit+"?</h1>A nombre de "+ret.nombre+", "+ret.apellido,{
					buttons: { Si: 1, No: 2 },
					submit: function(e,v,m,f){
						if(v == 1){
							$.post("'.site_url('hospitalidad/hres/nocheckout').'/"+id, 
							function(data){
								var json=JSON.parse(data);
								if(json.status=="A"){
									alert(json.mensaje);
									return true;
								}else{
									$.prompt(json.mensaje);
								}
							});
						}
					}})
				} else {
					$.prompt("<h1>Esta Reservacion ya tiene entrada (check In) para el dia "+ret.checkin+"</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione una Reservacion</h1>");
			}
		});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('localiza');
		$grid->label('Localiza');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('habit');
		$grid->label('Habit');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('fecha_in');
		$grid->label('Fecha_in');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('fecha_ou');
		$grid->label('Fecha_ou');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('checkout');
		$grid->label('Checkout');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('checkin');
		$grid->label('Checkin');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('confirma');
		$grid->label('Confirma');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('cedula');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('nacional');
		$grid->label('Nacional');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('apellido');
		$grid->label('Apellido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('dire1');
		$grid->label('Dire1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('dire2');
		$grid->label('Dire2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('telefono');
		$grid->label('Telefono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('vehiculo');
		$grid->label('Vehiculo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:7, maxlength: 7 }',
		));


		$grid->addField('email');
		$grid->label('Email');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('profesion');
		$grid->label('Profesion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('proceden');
		$grid->label('Proceden');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('destino');
		$grid->label('Destino');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('motivo');
		$grid->label('Motivo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('transpor');
		$grid->label('Transpor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('equipaje');
		$grid->label('Equipaje');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('visa');
		$grid->label('Visa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('vencevi');
		$grid->label('Vencevi');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('edad');
		$grid->label('Edad');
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


		$grid->addField('civil');
		$grid->label('Civil');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('acompa');
		$grid->label('Acomp.');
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


		$grid->addField('tipoh');
		$grid->label('Tipoh');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('tarifa');
		$grid->label('Tarifa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('montop');
		$grid->label('Montop');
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


		$grid->addField('cargof');
		$grid->label('Cargof');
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


		$grid->addField('comision');
		$grid->label('Comision');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('limite');
		$grid->label('Limite');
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

		$grid->addField('cod_cli');
		$grid->label('Cod_cli');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('nom_cli');
		$grid->label('Nom_cli');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('imptur');
		$grid->label('Imptur');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('clipaga');
		$grid->label('Clipaga');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

/*
		$grid->addField('observa1');
		$grid->label('Observa1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:55, maxlength: 55 }',
		));


		$grid->addField('observa2');
		$grid->label('Observa2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:55, maxlength: 55 }',
		));
*/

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


		$grid->addField('num_fac');
		$grid->label('Num_fac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

/*
		$grid->addField('codigo1');
		$grid->label('Codigo1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('precio1');
		$grid->label('Precio1');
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


		$grid->addField('codigo2');
		$grid->label('Codigo2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('precio2');
		$grid->label('Precio2');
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


		$grid->addField('codigo3');
		$grid->label('Codigo3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('precio3');
		$grid->label('Precio3');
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


		$grid->addField('codigo4');
		$grid->label('Codigo4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('precio4');
		$grid->label('Precio4');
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


		$grid->addField('codigo5');
		$grid->label('Codigo5');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('precio5');
		$grid->label('Precio5');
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


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('dias');
		$grid->label('Dias');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('function(id){
				if(id){
					var ret = $(gridId1).getRowData(id);
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
					actbotones();
				}
			},
			afterInsertRow:
			function( rid, aData, rowe){
				if(aData.tipo == "E"){
					$(this).jqGrid( "setCell", rid, "tipo","",{color:"#000000", background:"#DCFFB5" });
				}else if(aData.tipo == "A"){
					$(this).jqGrid( "setCell", rid, "tipo","",{color:"#000000", background:"#C90623" });
				}
			}
		');


		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('HRES','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('HRES','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('HRES','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('HRES','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: hresadd, editfunc: hresedit, delfunc: hresdel, viewfunc: hresshow");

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
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('hres');

		$response   = $grid->getData('hres', array(array()), array(), false, $mWHERE, 'id', 'DESC' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM hres WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('hres', $data);
					echo "Registro Agregado";

					logusu('HRES',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM hres WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM hres WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE hres SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("hres", $data);
				logusu('HRES',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('hres', $data);
				logusu('HRES',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM hres WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM hres WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM hres WHERE id=$id ");
				logusu('HRES',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	function bcedula(){
		$scp = '
		$("#cedula").focusout(function() {
			var cedula = $("#cedula").val();
			$.post("'.site_url($this->url.'buscahues').'",{ "cedula":cedula},function(data){
				var json = JSON.parse(data);
				if(json.status == "A"){
					$("#nacional").val(json.nacional);
					$("#nombre").val(json.nombre);
					$("#apellido").val(json.apellido);
					$("#dire1").val(json.dire1);
					$("#dire2").val(json.dire2);
					$("#telefono").val(json.telefono);
					$("#email").val(json.email);
					$("#profesion").val(json.profesion);
					$("#edad").val(json.edad);
					$("#civil").val(json.civil);
					$("#grupo").val(json.grupo);
				}
			})
		})
		';
		return $scp;
		
	}

	//******************************************************************
	// Edicion 
	function dataedit(){
		$this->load->library('validation');
		$fecha    = '';
		$habit    = '';
		$fecha_ou = '';
		$modo     = $this->uri->segment(4);
		if ( $this->uri->total_segments()== 6 && $this->uri->segment(4) == 'create' ){
			$fecha = $this->uri->segment(6);
			$habit = $this->uri->segment(5);
		}
		$this->rapyd->load('dataedit');
		$script = '
		$(function() {';

		if ( $this->uri->segment(4) == 'create' ){
		$script .= '
			$("#fecha_ou").datepicker({dateFormat:"dd/mm/yy"});';
		}

		$script .= '
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
			$("#nacio").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
			$("#cedula").focusout(function(){
				frifrep();
			});
		});
		';

		$script .= '
		function frifrep(){
			rif=$("#cedula").val().toUpperCase();
			$("#cedula").val(rif);
			return true;
		}
		';

		$script .= $this->bcedula();

		$script .= '
			$("#habit").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('hospitalidad/hres/buscadispo').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term, "entrada" : $("#fecha_in").val(), "salida" : $("#fecha_ou").val() },
						success:
							function(data){
								var sugiere = [];
								$("#habit").val("");
								$("#habit_va").text("");
								$("#descriph").text("");
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							},
					})
				},
				minLength: 1,
				select: function( event, ui ) {
					var tdirec;
					$("#habit").attr("readonly", "readonly");
					$("#descriph").text(ui.item.descriph);
					setTimeout(function(){  $("#habit").removeAttr("readonly"); }, 1500);
				}
			});
		';

		$script .= '
			$("#cod_cli").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscascli').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#nom_cli").val("");
									$("#cod_cli").val("");
									$("#direc").val("");
								}else{
									$.each(data,
										function(i, val){
											sugiere.push( val );
										}
									);
									add(sugiere);
								}
							},
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#cod_cli").attr("readonly", "readonly");
					$("#nom_cli").val(ui.item.nombre);
					$("#cod_cli").val(ui.item.cod_cli);
					$("#direc").val(ui.item.direc);
					setTimeout(function() {  $("#cod_cli").removeAttr("readonly"); }, 1500);
				}
			});
		';

		$script .= '
			$("#fecha_ou").change(function(){
				var tarifa = buscatari(this.value);
			});
		';

		$script .= '
			$("#descu").change(function(){
				var tarifa = buscatari($("#fecha_ou").val());
			});
		';

		$script .= '
			$("#desayuno").change(function(){
				var tarifa = buscatari($("#fecha_ou").val());
			});
		';

		$script .= '
			$("#desayunon").change(function(){
				var tarifa = buscatari($("#fecha_ou").val());
			});
		';

		$script .= '
			$("#codesa").change(function(){
				var tarifa = buscatari($("#fecha_ou").val());
			});
		';

		$script .= '
			$("#codesan").change(function(){
				var tarifa = buscatari($("#fecha_ou").val());
			});
		';
		
		$script .= '
			$("#camaad").change(function(){
				var tarifa = buscatari($("#fecha_ou").val());
			});
		';

		$script .= '
			$("#lista").change(function(){
				var tarifa = buscatari($("#fecha_ou").val());
				lista_change();
			});
		';

		$script .= '
		function lista_change(){
			$.post("'.site_url($this->url.'get_tarifa').'",{ 
				lista:$("#lista").val(), tarifa:$("#tarifa").val() },
				function(data){ $("#tarifa").html(data); }
			);
		}';

		$script .= $this->buscatari();
		$edit = new DataEdit('', 'hres');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert', '_post_insert');
		$edit->post_process('update', '_post_update');
		$edit->post_process('delete', '_post_delete');
		$edit->pre_process( 'insert', '_pre_insert' );
		$edit->pre_process( 'update', '_pre_update' );
		$edit->pre_process( 'delete', '_pre_delete' );

		$edit->localiza = new inputField('Localiza','localiza');
		$edit->localiza->size = 10;
		$edit->localiza->mode='autohide';
		$edit->localiza->maxlength=8;
		$edit->localiza->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->localiza->when=array('show','modify');

		$edit->fecha_in = new dateonlyField('Entrada','fecha_in');
		$edit->fecha_in->rule      = 'chfecha';
		$edit->fecha_in->calendar  = false;
		$edit->fecha_in->size      = 10;
		$edit->fecha_in->maxlength = 8;
		$edit->fecha_in->readonly  = true;
		if ( $fecha > 0 ){
			$edit->fecha_in->insertValue = $fecha;
		}else{
			$edit->fecha_in->insertValue = date('Y-m-d');
		}

		$edit->fecha_ou = new dateonlyField('Salida','fecha_ou','d/m/Y');
		$edit->fecha_ou->rule      = 'chfecha';
		$edit->fecha_ou->calendar  = false;
		$edit->fecha_ou->size      = 10;
		$edit->fecha_ou->maxlength = 8;
		//$edit->fecha_ou->rule      = 'required';
		if ( $this->uri->segment(4) == 'modify' ){
			$edit->fecha_ou->readonly = true;
		}

		//$edit->fecha_ou->when      = array('insert','show');

		$edit->dias = new inputField('Dias','dias');
		$edit->dias->rule      = '';
		$edit->dias->size      = 5;
		$edit->dias->maxlength = 3;

		$edit->habit = new inputField('Habitacion ','habit');
		$edit->habit->rule      = '';
		$edit->habit->size      = 6;
		$edit->habit->maxlength = 4;
		if ( $habit != ''){
			$edit->habit->insertValue = $habit;
			$edit->habit->readonly = true;
		}
		$edit->habit->mode='autohide';
		
		$edit->vence = new dateonlyField('Vence','vence');
		$edit->vence->rule='chfecha';
		$edit->vence->calendar=false;
		$edit->vence->size =10;
		$edit->vence->maxlength =8;
		$edit->vence->insertValue = date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")+6, date("Y")));

		$edit->nacio = new dateonlyField('Nacimiento','nacio');
		$edit->nacio->rule='chfecha';
		$edit->nacio->calendar=false;
		$edit->nacio->size =10;
		$edit->nacio->maxlength =8;
		$edit->nacio->insertValue = date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")+6, date("Y")));

		$edit->cedula = new inputField('Cedula','cedula');
		$edit->cedula->rule = 'trim|strtoupper|chci|required';
		$edit->cedula->maxlength =15;
		$edit->cedula->size =12;

		$edit->nacional = new inputField('Nacional','nacional');
		$edit->nacional->rule='';
		$edit->nacional->size =5;
		$edit->nacional->maxlength =3;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule      = 'required';
		$edit->nombre->size      = 28;
		$edit->nombre->maxlength = 40;

		$edit->apellido = new inputField('Apellido','apellido');
		$edit->apellido->rule      = 'required';
		$edit->apellido->size      = 28;
		$edit->apellido->maxlength = 40;

		$edit->telefono = new inputField('Telefono','telefono');
		$edit->telefono->rule      = 'required';
		$edit->telefono->size      = 12;
		$edit->telefono->maxlength = 20;

		$edit->email = new inputField('Email','email');
		$edit->email->rule      = 'required';
		$edit->email->size      = 28;
		$edit->email->maxlength = 40;

		$edit->grupo = new dropdownField('Grupo', 'grupo');
		$edit->grupo->db_name='grupo';
		$edit->grupo->option('','Seleccione un grupo');
		$edit->grupo->options('SELECT TRIM(grupo) AS grupo, CONCAT(grupo," ",gr_desc) gr_desc FROM grcl WHERE publico="S" ORDER BY gr_desc');
		$edit->grupo->rule = 'required';
		$edit->grupo->size = 6;
		$edit->grupo->maxlength = 4;
		$edit->grupo->style = 'width:148px';
		//$edit->grupo->insertValue = $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"');

		$edit->confirma = new checkboxField('Confirmada', 'confirma', 'S','N');
		$edit->confirma->insertValue='N';
		$edit->confirma->rule='enum[S,N]';

		$edit->cod_cli = new inputField('Codigo','cod_cli');
		$edit->cod_cli->rule      = '';
		$edit->cod_cli->size      = 7;
		$edit->cod_cli->maxlength = 5;

		$edit->nom_cli = new inputField('Nombre','nom_cli');
		$edit->nom_cli->rule      = '';
		$edit->nom_cli->size      = 52;
		$edit->nom_cli->maxlength = 50;

		$edit->observa1 = new textareaField('Observa1','observa1');
		$edit->observa1->rule = 'trim';
		$edit->observa1->cols = 55;
		$edit->observa1->rows = 6;

		$edit->lista = new dropDownField('Lista','lista');
		$edit->lista->options('SELECT lista, lista descrip FROM prec GROUP BY lista');
		$edit->lista->style = 'width:100px';
		$edit->lista->rule  = 'required';
		$edit->lista->insertValue='GENERAL';

		$lista=$edit->getval('lista');
		if(empty($lista)) $lista = 'GENERAL';

		$tarifa = $this->datasis->dameval('SELECT a.codigo FROM prec a JOIN habi b ON a.codigo=b.tarifa WHERE a.lista="'.$lista.'" AND b.habit='.$this->db->escape($habit));

		$edit->tarifa = new dropDownField('Tarifa','tarifa');
		$edit->tarifa->options($this->tarifadd($tarifa,$lista));
		$edit->tarifa->style = 'width:140px';
		$edit->tarifa->rule  = 'required';

		$edit->descu = new inputField('Descuento','descu');
		$edit->descu->rule      = 'numeric';
		$edit->descu->css_class = 'inputnum';
		$edit->descu->size      = 10;

		$puedescu = $this->datasis->traevalor('HRESDESCU','Habilitar descuento en las tarifas de habitaciones','HOTEL');
		if( $puedescu == 'N' ){
			$edit->descu->insertValue = 0.00;
			$edit->descu->readonly    = true;
		}

		$edit->acompa = new inputField('Adultos','acompa');
		$edit->acompa->rule        = 'integer';
		$edit->acompa->css_class   = 'inputonlynum';
		$edit->acompa->size        = 4;
		$edit->acompa->maxlength   = 11;
		$edit->acompa->insertValue = '0';

		$edit->ninos = new inputField('Niños','ninos');
		$edit->ninos->rule        = 'integer';
		$edit->ninos->css_class   = 'inputonlynum';
		$edit->ninos->size        = 4;
		$edit->ninos->maxlength   = 11;
		$edit->ninos->insertValue = '0';

		$edit->infantes = new inputField('Infantes','infantes');
		$edit->infantes->rule        = 'integer';
		$edit->infantes->css_class   = 'inputonlynum';
		$edit->infantes->size        = 4;
		$edit->infantes->maxlength   = 11;
		$edit->infantes->insertValue = '0';

		$edit->camaad = new inputField('Cama(s) adicional(es)','camaad');
		$edit->camaad->rule        = 'integer';
		$edit->camaad->css_class   = 'inputonlynum';
		$edit->camaad->size        = 4;
		$edit->camaad->maxlength   = 4;
		$edit->camaad->insertValue = '0';

		$edit->desayuno = new inputField('Desayuno(s) Adultos','desayuno');
		$edit->desayuno->rule        = 'integer';
		$edit->desayuno->css_class   = 'inputonlynum';
		$edit->desayuno->size        = 4;
		$edit->desayuno->maxlength   = 4;
		$edit->desayuno->insertValue = '0';

		$edit->codesa = new dropDownField('Tipo','codesa');
		$edit->codesa->options('SELECT codigo, CONCAT(descrip," ",FORMAT(preciod1,2)) desca FROM sinv WHERE grupo="DEIN"');
		$edit->codesa->style = 'width:250px';
		$edit->codesa->rule  = '';

		$edit->origenrs = new dropDownField('Origen','origenrs');
		$edit->origenrs->options('SELECT origen, descrip FROM horigen ORDER BY descrip');
		$edit->origenrs->style = 'width:100px';
		$edit->origenrs->rule  = '';

		$edit->desayunon = new inputField('Desayuno(s) Infantil','desayunon');
		$edit->desayunon->rule        = 'integer';
		$edit->desayunon->css_class   = 'inputonlynum';
		$edit->desayunon->size        = 4;
		$edit->desayunon->maxlength   = 4;
		$edit->desayunon->insertValue = '0';

		$edit->codesan = new dropDownField('Tipo','codesan');
		$edit->codesan->options('SELECT codigo, CONCAT(descrip," ",FORMAT(preciod1,2)) desca FROM sinv WHERE grupo="DEIN"');
		$edit->codesan->style = 'width:250px';
		$edit->codesan->rule  = '';

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->build();

		if($edit->on_success()){
			$localiza = $this->datasis->dameval('SELECT MID(localiza,2,7) localiza FROM hres WHERE id='.$edit->_dataobject->pk['id']);
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado localizador '.$localiza,
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			//echo $edit->output;
			$conten['form']  =&  $edit;
			$data['content']  =  $this->load->view('view_hres', $conten, false);
		}
	}

	//******************************************************************
	// Sql para dropdown de tarifas
	function tarifadd($tarifa, $lista='GENERAL'){
		$mSQL = '
		SELECT a.codigo, concat(a.codigo, " Precio: ", format(a.precio,2)) desca 
		FROM prec a 
		WHERE a.lista="'.$lista.'" AND a.codigo="'.$tarifa.'" 
		UNION ALL 
		SELECT a.codigo, concat(a.codigo, " Precio: ", format(a.precio,2)) desca 
		FROM prec a 
		WHERE a.lista="'.$lista.'" AND a.codigo<>"'.$tarifa.'" ';
		return $mSQL;
		
	}

	//******************************************************************
	// JS compartidos
	function buscatari(){
		$sale = '
			function buscatari(fechao){
				var monto = 0;
				$.post("'.site_url($this->url.'caltarifa').'",
				{ 
					"fechao"    :fechao, 
					"fechai"    :$("#fecha_in").val(), 
					"lista"     :$("#lista").val(), 
					"tarifa"    :$("#tarifa").val(), 
					"descu"     :$("#descu").val(), 
					"desayuno"  :$("#desayuno").val(), 
					"camaad"    :$("#camaad").val(), 
					"codesa"    :$("#codesa").val(),
					"desayunon" :$("#desayunon").val(), 
					"codesan"   :$("#codesan").val()
				}).done(function(data){ $("#totald").html(data); });
			};
		';
		return $sale;

	}

	//******************************************************************
	// Trae las tarifas
	function get_tarifa(){
		$lista  = $this->input->post('lista');
		$tarifa = $this->input->post('tarifa');
		if (empty($lista)) $lista = 'GENERAL';
		$mSQL = $this->tarifadd($tarifa, $lista);
		
		$query = $this->db->query($mSQL);
		if($query){
			foreach($query->result() AS $fila ){
				echo "<option value='".$fila->codigo."'>".$fila->desca."</option>";
			}
		}
	}


	//******************************************************************
	// Calcula el monto segun los dias
	function caltarifa(){
		$modo = $this->uri->segment(4);
		$id   = 0;
		if( $modo == 'modify'){
			$id      = intval($this->uri->segment(5));
			$hers    = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$id);
			$fechae  = $hres['fecha_in'];
			$montoad = $hres['montod'];
		} else {
			$fechae  = human_to_dbdate($this->input->post('fechai'));
			$montoad = 0;
		}
		$fechas    = human_to_dbdate($this->input->post('fechao'));
		$descu     = floatval($this->input->post('descu'));
		$camaad    = intval($this->input->post('camaad'));
		$desayuno  = intval($this->input->post('desayuno'));
		$codesa	   = $this->input->post('codesa');
		$desayunon = intval($this->input->post('desayunon'));
		$codesan   = $this->input->post('codesan');
		
		$dolar    = $this->datasis->tasafechaeu('','oficial');
		$montoa   = $montoad*$dolar;
		$tarifa   = $this->input->post('tarifa');
		$lista    = $this->input->post('lista');
		// Calcula el monto

		$dias    = $this->datasis->dameval("SELECT DATEDIFF('${fechas}', '${fechae}') dias");
		$montoha = $this->datasis->dameval("SELECT precio FROM prec WHERE lista='${lista}' AND codigo='${tarifa}'");

		$montod   = round($montoha*$dias*(100-$descu)/100,2);
		$monto    = round($montod*$dolar,2);
		$montode  = 0;
		$montoden = 0;
		$montoca  = 0;
		$pdesa    = 0;
		$pdesan   = 0;
		$pcama    = 0;
		$montoad  = 0;

		if ($desayuno > 0 ){
			$pdesa    = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="'.$codesa.'"');
			$montode  = $dias*$desayuno*$pdesa;
			$montoad += $montode;
		}

		if ($desayunon > 0 ){
			$pdesan    = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="'.$codesan.'"');
			$montoden  = $dias*$desayunon*$pdesan;
			$montoad  += $montoden;
		}

		if ($camaad > 0 ){
			$pcama    = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="CAMA"');
			$montoca  = $dias*$camaad*$pcama;
			$montoad += $montoca;
		}

		$totpre = $pcama+$desayuno*$pdesa+$desayunon*$pdesan+$montoha;
		$totmon = $dias*($pcama+$desayuno*$pdesa+$desayunon*$pdesan+$montoha);
		
		$salida = '
		<table style="width:100%;border-collapse:collapse;padding:0px;" border="1">
			<tr style="background:#E5E5E5;">
				<th>Concepto ('.$dias.')<th>Cant.</th></th><th>Precio $</th><th>Total '.$this->monemas.'</th><th>Total Bs</th>
			</tr><tr>
				<td>Cama Adicional</td>
				<td style="text-align:right;">'.$camaad.'</td>
				<td style="text-align:right;">'.nformat($pcama).'</td>
				<td style="color:green;text-align:right;">'.nformat($montoca).'</td>
				<td style="text-align:right;">'.nformat($montoca*$dolar).'</td>
			</tr><tr>
				<td>Desayunos</td>
				<td style="text-align:right;">'.$desayuno.'</td>
				<td style="text-align:right;">'.nformat($pdesa).'</td>
				<td style="color:green;text-align:right;">'.nformat($montode).'</td>
				<td style="text-align:right;">'.nformat($montode*$dolar).'</td>
			</tr><tr>
				<td>Desayuno Infantil</td>
				<td style="text-align:right;">'.$desayunon.'</td>
				<td style="text-align:right;">'.nformat($pdesan).'</td>
				<td style="color:green;text-align:right;">'.nformat($montoden).'</td>
				<td style="text-align:right;">'.nformat($montoden*$dolar).'</td>
			</tr><tr>
				<td>habitacion</td>
				<td style="text-align:right;">'.$dias.'</td>
				<td style="text-align:right;">'.nformat($montoha).'</td>
				<td style="color:green;text-align:right;">'.nformat($montod).'</td>
				<td style="text-align:right;">'.nformat(($montod)*$dolar).'</td>
			</tr><tr>
				<td>Total </td>
				<td style="text-align:right;">&nbsp;</td>
				<td style="text-align:right;">'.nformat($totpre).'</td>
				<td style="color:green;text-align:right;">'.nformat($totmon).'</td>
				<td style="text-align:right;">'.nformat($totmon*$dolar).'</td>
			</tr>
		</table>';

		echo $salida;
	}


	//******************************************************************
	// Check In  
	function walkin($habit='',$fecha='',$status){
		$yaentro = 'N';
		$id      = 0;
		$early   = 'N';
		$fturno  = $this->datasis->dameval('SELECT MAX(fecha) FROM diario'); 
		$fecha   = substr($fecha,0,4).'-'.substr($fecha,4,2).'-'.substr($fecha,6,2);
		$hora    = $this->datasis->dameval('SELECT MID(CURTIME(),1,2)');
		// Busca la hora
		$maxhora = $this->datasis->traevalor('HORAEARLY','Hora de entrada temprana','FRONTD');
		if (empty($maxhora)){ 
			$maxhora = '10';
			$this->datasis->ponevalor('HORAEARLY','10');
		}

		if (intval($hora) < intval($maxhora)){
			$fecha = $fturno;
		} else {
			$fecha = $this->datasis->dameval('SELECT CURDATE()'); 
		}

		// Revisa la habitacion 
		$checkin = $this->datasis->dameval('SELECT count(*) FROM habi WHERE ocupada="N" AND habit='.$this->db->escape($habit));
		if ( $checkin == 0 ){
			echo "<h1>Habitacion Ocupada</h1>";
			return false;	
		}
		// Si esta limpia
		$checkin = $this->datasis->dameval('SELECT count(*) FROM habi WHERE MID(estado,1,1)="L" AND habit='.$this->db->escape($habit));
		if ( $checkin == 0 ){
			echo "<h1>Habitacion Sucia</h1>";
			return false;	
		}
		
		$this->decheckin($habit,$fecha);
	}

	//******************************************************************
	// Check In  
	function checkin(){
		$habit   = '';
		$fecha   = '';
		$yaentro = 'N';
		$id      = 0;
		$early   = 'N';
		
		$fturno  = $this->datasis->dameval('SELECT MAX(fecha) FROM diario'); 
		if ( $this->uri->total_segments()== 6 && $this->uri->segment(4) == 'modify' ){
			$fecha = $this->db->escape($this->uri->segment(6));
			$habit = $this->db->escape($this->uri->segment(5));
			//Busca EL id
			$mSQL = 'SELECT id FROM hres WHERE checkin="0000-00-00" AND habit='.$habit.' AND fecha_in<="'.$fturno.'" AND fecha_ou >='.$fecha;
			memowrite($mSQL,'checkin');
			$id = $this->datasis->dameval($mSQL);
			redirect('hospitalidad/hres/checkin/modify/'.$id);
		}
		$idres = $this->uri->segment($this->uri->total_segments());
		$hres  = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$idres);
		$habit = $hres['habit'];

		// Revisa si ya hizo checkin
		$checkin  = $this->datasis->dameval('SELECT checkin+0  FROM hres WHERE id='.$this->db->escape($idres));
		$fecha_in = $this->datasis->dameval('SELECT fecha_in+0 FROM hres WHERE id='.$this->db->escape($idres));
		if ( $checkin > 0 ){
			$yaentro = 'S';
		} else {
			// Revisa si la fecha de entrada es hoy
			$checkin = $this->datasis->dameval('SELECT count(*) FROM hres WHERE fecha_in="'.$fturno.'" AND id='.$this->db->escape($idres));
			if ( $checkin == 0 ){
				// Revisa si la fecha de entrada es mayor
				$checkin = $this->datasis->dameval('SELECT count(*) FROM hres WHERE fecha_in>"'.$fturno.'" AND id='.$this->db->escape($idres));
				if ( $checkin == 1 ){
					// Early checkin
					if($fecha_in = date('Y-m-d')){
						$early = 'S';
					}else{
						echo "<h1>Fecha de entrada posterior al dia de hoy (${fturno})</h1> ";
						return false;
					}
				} else {
					echo "<h1>Fecha de entrada anterior al dia de hoy (${fturno})</h1>";
					return false;
				}
			}

			// Revisa la habitacion 
			$checkin = $this->datasis->dameval('SELECT count(*) FROM habi WHERE ocupada="N" AND habit='.$this->db->escape($habit));
			if ( $checkin == 0 ){
				echo "<h1>Habitacion Ocupada</h1>";
				return false;	
			}
			$checkin = $this->datasis->dameval('SELECT count(*) FROM habi WHERE MID(estado,1,1)="L" AND habit='.$this->db->escape($habit));
			if ( $checkin == 0 ){
				echo "<h1>Habitacion Sucia</h1>";
				return false;	
			}
		}
		$this->decheckin($habit,$fecha_in);
	}

	//******************************************************************
	// Guarda checkin y walkin
	function decheckin($habit,$fecha=''){
		$fturno  = $this->datasis->dameval('SELECT MAX(fecha) FROM diario'); 
		if(empty($fecha)) $fecha = $fturno;
		
		$this->rapyd->load('dataedit');
		$script = '
		$(function() {
			$("#fecha_ou").datepicker({dateFormat:"dd/mm/yy"});
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
			$("#vencevi").datepicker({dateFormat:"dd/mm/yy"});
			$("#nacio").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");

			$("#cedula").focusout(function(){
				frifrep();
			});
		});
		';

		$script .= '
			$("#habit").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('hospitalidad/hres/buscadispo').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term, "entrada" : $("#fecha_in").val(), "salida" : $("#fecha_ou").val() },
						success:
							function(data){
								var sugiere = [];
								$("#habit").val("");
								$("#habit_va").text("");
								$("#descriph").text("");
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							},
					})
				},
				minLength: 1,
				select: function( event, ui ) {
					var tdirec;
					$("#habit").attr("readonly", "readonly");
					$("#descriph").text(ui.item.descriph);
					setTimeout(function(){  $("#habit").removeAttr("readonly"); }, 1500);
				}
			});
		';

	$script .= '
		function frifrep(){
			rif=$("#cedula").val().toUpperCase();
			$("#cedula").val(rif);
			return true;
		}
		';

		$script .= $this->bcedula();

		$script .= '
			$("#cod_cli").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscascli').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#nom_cli").val("");
									$("#cod_cli").val("");
									$("#direc").val("");
								}else{
									$.each(data,
										function(i, val){
											sugiere.push( val );
										}
									);
									add(sugiere);
								}
							},
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#cod_cli").attr("readonly", "readonly");
					$("#nom_cli").val(ui.item.nombre);
					$("#cod_cli").val(ui.item.cod_cli);
					$("#direc").val(ui.item.direc);
					setTimeout(function() {  $("#cod_cli").removeAttr("readonly"); }, 1500);
				}
			});
		';

		$script .= '
			$("#nacio").change(function(){
				$.post("'.site_url($this->url.'edad').'",{ "nacio": $("#nacio").val()}).done(
					function(data){ 
					$("#edad").text(data); });
			});
		';

		$script .= '
			$("#lista").change(function(){
				var tarifa = buscatari($("#fecha_ou").val());
				lista_change();
			});
		';

		$script .= '
		function lista_change(){
			$.post("'.site_url($this->url.'get_tarifa').'",{ 
				lista:$("#lista").val(), tarifa:$("#tarifa").val() },
				function(data){ $("#tarifa").html(data); }
			);
		}';

		$script .= $this->buscatari();

		$edit = new DataEdit('', 'hres');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_icheck');
		$edit->post_process('update','_post_ucheck');
		$edit->post_process('delete','_post_dcheck');
		$edit->pre_process( 'insert', '_pre_icheck');
		$edit->pre_process( 'update', '_pre_ucheck');
		$edit->pre_process( 'delete', '_pre_dcheck');

		$edit->localiza = new inputField('Localiza ','localiza');
		$edit->localiza->size        = 10;
		$edit->localiza->mode        = 'autohide';
		$edit->localiza->maxlength   = 8;
		$edit->localiza->apply_rules = false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->localiza->when        = array('show','modify');

		$edit->fecha_in = new dateonlyField('Entrada','fecha_in');
		$edit->fecha_in->rule        = 'chfecha';
		$edit->fecha_in->calendar    = false;
		$edit->fecha_in->size        = 10;
		$edit->fecha_in->maxlength   = 8;
		$edit->fecha_in->readonly    = true;
		$edit->fecha_in->insertValue = $fecha;

		$edit->fecha_ou = new dateonlyField('Salida','fecha_ou');
		$edit->fecha_ou->rule        = 'chfecha';
		$edit->fecha_ou->calendar    = false;
		$edit->fecha_ou->size        = 10;
		$edit->fecha_ou->maxlength   = 8;
		if($fecha == $fturno)
			$edit->fecha_ou->insertValue = date("Y-m-d");
		else
			$edit->fecha_ou->insertValue = date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")+1, date("Y")));
		
		$edit->habit = new inputField('Habitacion','habit');
		$edit->habit->size        = 6;
		$edit->habit->maxlength   = 4;
		$edit->habit->readonly    = true;
		$edit->habit->insertValue = $habit;

		$edit->confirma = new checkboxField('Confirmada', 'confirma', 'S','N');
		$edit->confirma->insertValue = 'N';
		$edit->confirma->rule        = 'enum[S,N]';

		$edit->cedula = new inputField('Cedula','cedula');
		$edit->cedula->rule = 'trim|required|strtoupper|chci';
		$edit->cedula->size = 32;
		$edit->cedula->maxlength =20;

		$edit->nacional = new dropdownField('Nacionalidad','nacional');
		$edit->nacional->option('','Ninguno');
		$edit->nacional->options("SELECT codigo, pais FROM nacion ORDER BY pais");
		$edit->nacional->style       = 'width:148px';
		$edit->nacional->updateValue = 'VZL';
		$edit->nacional->rule        = 'require';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule      = 'require';
		$edit->nombre->size      = 32;
		$edit->nombre->maxlength = 40;
		$edit->nombre->rule      = "required";

		$edit->apellido = new inputField('Apellido','apellido');
		$edit->apellido->rule      = '';
		$edit->apellido->size      = 32;
		$edit->apellido->maxlength = 40;
		$edit->apellido->rule      = 'required';

		$edit->dire1 = new textareaField('Direccion:','dire1');
		$edit->dire1->rule = 'trim';
		$edit->dire1->cols = 72;
		$edit->dire1->rows = 3;

		$edit->telefono = new inputField('Telefono','telefono');
		$edit->telefono->rule      = 'require';
		$edit->telefono->size      = 15;
		$edit->telefono->maxlength = 20;

		$edit->email = new inputField('Email','email');
		$edit->email->rule      = 'required';
		$edit->email->size      = 22;
		$edit->email->maxlength = 40;

		$edit->grupo = new dropdownField('Grupo', 'grupo');
		$edit->grupo->db_name='grupo';
		$edit->grupo->option('','Seleccione un grupo');
		$edit->grupo->options('SELECT TRIM(grupo) AS grupo, CONCAT(grupo," ",gr_desc) gr_desc FROM grcl WHERE publico="S" ORDER BY gr_desc');
		$edit->grupo->rule      = 'required';
		$edit->grupo->size      = 6;
		$edit->grupo->maxlength = 4;
		$edit->grupo->style     = 'width:148px';

		$edit->vehiculo = new inputField('Placa','vehiculo');
		$edit->vehiculo->rule      = '';
		$edit->vehiculo->size      = 9;
		$edit->vehiculo->maxlength = 10;

		$edit->profesion = new inputField('Profesion','profesion');
		$edit->profesion->rule      = '';
		$edit->profesion->size      = 22;
		$edit->profesion->maxlength = 20;
		$edit->profesion->rule      = 'required';

		$edit->proceden = new inputField('Procedencia','proceden');
		$edit->proceden->rule      = '';
		$edit->proceden->size      = 22;
		$edit->proceden->maxlength = 20;
		$edit->proceden->rule      = 'required';

		$edit->destino = new inputField('Destino','destino');
		$edit->destino->rule      = '';
		$edit->destino->size      = 22;
		$edit->destino->maxlength = 20;
		$edit->destino->rule      = 'required';

		$edit->motivo = new dropdownField('Motivo','motivo');
		$edit->motivo->option('','Ninguno');
		$edit->motivo->options("SELECT motivo, descrip FROM moti ORDER BY descrip");
		$edit->motivo->style = 'width:148px';

		$edit->transpor = new dropDownField('Transporte','transpor');
		$edit->transpor->option('T','Terrestre');
		$edit->transpor->option('A','Aereo');
		$edit->transpor->option('M','Maritimo');
		$edit->transpor->option('O','Otros');
		$edit->transpor->style = 'width:90px';
		$edit->transpor->rule  = 'required';

		$edit->equipaje = new checkboxField('Equipaje', 'equipaje', 'S','N');
		$edit->equipaje->insertValue = 'S';
		$edit->equipaje->rule        = 'enum[S,N]';

		$edit->visa = new dropDownField('Tipo de Visa','visa');
		$edit->visa->option('T','Turista');
		$edit->visa->option('R','Residente');
		$edit->visa->option('N','Transeunte');
		$edit->visa->option('O','Otros');
		$edit->visa->style = 'width:90px';

		$edit->vencevi = new dateonlyField('Vencevi','vencevi');
		$edit->vencevi->rule      = 'chfecha';
		$edit->vencevi->calendar  = false;
		$edit->vencevi->size      = 10;
		$edit->vencevi->maxlength = 8;

		$edit->origenrs = new dropDownField('Origen','origenrs');
		$edit->origenrs->options('SELECT origen, descrip FROM horigen ORDER BY descrip');
		$edit->origenrs->style = 'width:100px';
		$edit->origenrs->rule  = '';

		$edit->nacio = new dateonlyField('Nacimiento','nacio');
		$edit->nacio->rule='required|chfecha';
		$edit->nacio->calendar    = false;
		$edit->nacio->size        = 10;
		$edit->nacio->maxlength   = 8;
		$edit->nacio->insertValue = date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")+6, date("Y")));

		$edit->edad = new inputField('Edad Actual','edad');
		$edit->edad->rule      = 'integer';
		$edit->edad->css_class = 'inputonlynum';
		$edit->edad->size      = 13;
		$edit->edad->maxlength = 11;

		$edit->ninos = new inputField('Niños','ninos');
		$edit->ninos->rule      = 'integer';
		$edit->ninos->css_class = 'inputonlynum';
		$edit->ninos->size      = 4;
		$edit->ninos->maxlength = 11;

		$edit->infantes = new inputField('Infantes','infantes');
		$edit->infantes->rule      = 'integer';
		$edit->infantes->css_class = 'inputonlynum';
		$edit->infantes->size      = 4;
		$edit->infantes->maxlength = 11;

		$edit->camaad = new inputField('Cama(s) adicional(es)','camaad');
		$edit->camaad->rule        = 'integer';
		$edit->camaad->css_class   = 'inputonlynum';
		$edit->camaad->size        = 4;
		$edit->camaad->maxlength   = 4;
		$edit->camaad->insertValue = '0';

		$edit->desayuno = new inputField('Desayuno(s)','desayuno');
		$edit->desayuno->rule        = 'integer';
		$edit->desayuno->css_class   = 'inputonlynum';
		$edit->desayuno->size        = 4;
		$edit->desayuno->maxlength   = 4;
		$edit->desayuno->insertValue = '0';

		$edit->codesa = new dropDownField('Tipo','codesa');
		$edit->codesa->options('SELECT codigo, CONCAT(descrip," ",FORMAT(preciod1,2)) desca FROM sinv WHERE grupo="DEIN"');
		$edit->codesa->style = 'width:250px';
		$edit->codesa->rule  = '';

		$edit->desayunon = new inputField('Desayuno(s) Infantil','desayunon');
		$edit->desayunon->rule        = 'integer';
		$edit->desayunon->css_class   = 'inputonlynum';
		$edit->desayunon->size        = 4;
		$edit->desayunon->maxlength   = 4;
		$edit->desayunon->insertValue = '0';

		$edit->codesan = new dropDownField('Tipo','codesan');
		$edit->codesan->options('SELECT codigo, CONCAT(descrip," ",FORMAT(preciod1,2)) desca FROM sinv WHERE grupo="DEIN"');
		$edit->codesan->style = 'width:250px';
		$edit->codesan->rule  = '';

		$edit->tipoh = new dropDownField('Huesped tipo','tipoh');
		$edit->tipoh->option('PAR', 'Particular');
		$edit->tipoh->option('AGE', 'Agencia');
		$edit->tipoh->option('COR', 'Corporativo');
		$edit->tipoh->option('RUO', 'Grupo');
		$edit->tipoh->option('GOB', 'Gobierno');
		$edit->tipoh->option('CON', 'Convenio');
		$edit->tipoh->option('FUN', 'Funcionario');
		$edit->tipoh->style = 'width:90px';

		$edit->civil = new dropDownField('Estado Civil','civil');
		$edit->civil->option('S','Soltero');
		$edit->civil->option('C','Casado');
		$edit->civil->option('D', 'Divorciado');
		$edit->civil->option('V', 'Viudo');
		$edit->civil->option('O', 'Otro');
		$edit->civil->style = 'width:90px';
		$edit->civil->rule  = 'required';

		$edit->acompa = new inputField('Acompañantes','acompa');
		$edit->acompa->rule        = 'integer';
		$edit->acompa->css_class   = 'inputonlynum';
		$edit->acompa->size        = 4;
		$edit->acompa->maxlength   = 11;
		$edit->acompa->insertValue = 1;

		$edit->lista = new dropDownField('Lista','lista');
		$edit->lista->options('SELECT lista, lista descrip FROM prec GROUP BY lista');
		$edit->lista->style       = 'width:100px';
		$edit->lista->rule        = 'required';
		$edit->lista->insertValue = 'GENERAL';

		$lista = $edit->getval('lista');
		if(empty($lista)) $lista = 'GENERAL';

		$tarifa = $this->datasis->dameval('SELECT a.codigo FROM prec a JOIN habi b ON a.codigo=b.tarifa WHERE a.lista="'.$lista.'" AND b.habit='.$this->db->escape($habit));
		
		$edit->tarifa = new dropDownField('Tarifa','tarifa');
		$edit->tarifa->options($this->tarifadd($tarifa,$lista));
		$edit->tarifa->style = 'width:140px';
		$edit->tarifa->rule  = 'required';

		$edit->descu = new inputField('Descuento','descu');
		$edit->descu->rule      = 'numeric';
		$edit->descu->css_class = 'inputnum';
		$edit->descu->size      = 6;

		$puedescu = $this->datasis->traevalor('HRESDESCU','Habilitar descuento en las tarifas de habitaciones');
		if( $puedescu == 'N' ){
			$edit->descu->insertValue = 0.00;
			$edit->descu->readonly    = true;
		}

		$edit->comision = new inputField('Comisionista','comision');
		$edit->comision->rule      = '';
		$edit->comision->size      = 7;
		$edit->comision->maxlength = 5;

		$edit->limite = new inputField('Limite de Credito','limite');
		$edit->limite->css_class = 'inputonlynum';
		$edit->limite->rule      = 'integer';
		$edit->limite->size      = 13;
		$edit->limite->maxlength = 11;

		$edit->cod_cli = new inputField('Codigo','cod_cli');
		$edit->cod_cli->rule      = '';
		$edit->cod_cli->size      = 7;
		$edit->cod_cli->maxlength = 5;

		$edit->nom_cli = new inputField('Nombre','nom_cli');
		$edit->nom_cli->rule='';
		$edit->nom_cli->size =52;
		$edit->nom_cli->maxlength =50;

		$edit->credito = new dropDownField('Credito','credito');
		$edit->credito->option('0','SinCredito');
		$edit->credito->option('1','Credito');
		$edit->credito->style = 'width:140px';

		$edit->clipaga = new dropDownField('Paga','clipaga');
		$edit->clipaga->option('T','Todos los Consumos');
		$edit->clipaga->option('H','Solo la Habitacion');
		$edit->clipaga->style = 'width:140px';

		$edit->imptur = new checkboxField('Imp. Turistico','imptur','S','N');
		$edit->imptur->insertValue='N';
		$edit->imptur->rule='enum[S,N]';

		$edit->observa1 = new textareaField('Observa1','observa1');
		$edit->observa1->rule = 'trim';
		$edit->observa1->cols = 82;
		$edit->observa1->rows = 4;

		$edit->formap = new dropDownField('Paga con ','formap');
		$edit->formap->option('A','Abono');
		$edit->formap->option('T','Tarjeta');
		$edit->formap->option('C','Credito');
		$edit->formap->style = 'width:100px';

		$edit->codigo1 = new dropDownField('Cargo 1','codigo1');
		$edit->codigo1->option('','Ninguno');
		$edit->codigo1->options('SELECT cod_gas, descrip FROM hgas WHERE cargo="S" AND fijo="S" ORDER BY descrip');
		$edit->codigo1->style = 'width:180px';

		$edit->precio1 = new inputField('Precio1','precio1');
		$edit->precio1->rule='numeric';
		$edit->precio1->css_class='inputnum';
		$edit->precio1->size =15;
		$edit->precio1->maxlength =15;

		$edit->codigo2 = new dropDownField('Cargo 2','codigo2');
		$edit->codigo2->option('','Ninguno');
		$edit->codigo2->options('SELECT cod_gas, descrip FROM hgas WHERE cargo="S" AND fijo="S" ORDER BY descrip');
		$edit->codigo2->style = 'width:180px';

		$edit->precio2 = new inputField('Precio2','precio2');
		$edit->precio2->rule='numeric';
		$edit->precio2->css_class='inputnum';
		$edit->precio2->size =15;
		$edit->precio2->maxlength =15;

		$edit->codigo3 = new dropDownField('Cargo 3','codigo3');
		$edit->codigo3->option('','Ninguno');
		$edit->codigo3->options('SELECT cod_gas, descrip FROM hgas WHERE cargo="S" AND fijo="S" ORDER BY descrip');
		$edit->codigo3->style = 'width:180px';

		$edit->precio3 = new inputField('Precio3','precio3');
		$edit->precio3->rule='numeric';
		$edit->precio3->css_class='inputnum';
		$edit->precio3->size =15;
		$edit->precio3->maxlength =15;

		$edit->codigo4 = new dropDownField('Cargo 4','codigo4');
		$edit->codigo4->option('','Ninguno');
		$edit->codigo4->options('SELECT cod_gas, descrip FROM hgas WHERE cargo="S" AND fijo="S" ORDER BY descrip');
		$edit->codigo4->style = 'width:180px';

		$edit->precio4 = new inputField('Precio4','precio4');
		$edit->precio4->rule='numeric';
		$edit->precio4->css_class='inputnum';
		$edit->precio4->size =15;
		$edit->precio4->maxlength =15;

		$edit->codigo5 = new dropDownField('Cargo 5','codigo5');
		$edit->codigo5->option('','Ninguno');
		$edit->codigo5->options('SELECT cod_gas, descrip FROM hgas WHERE cargo="S" AND fijo="S" ORDER BY descrip');
		$edit->codigo5->style = 'width:180px';

		$edit->precio5 = new inputField('Precio5','precio5');
		$edit->precio5->rule='numeric';
		$edit->precio5->css_class='inputnum';
		$edit->precio5->size =15;
		$edit->precio5->maxlength =15;

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->acoa1 = new inputField('Acoa1','acoa1');
		$edit->acoa1->rule='';
		$edit->acoa1->size =22;
		$edit->acoa1->maxlength =20;

		$edit->acon1 = new inputField('Acon1','acon1');
		$edit->acon1->rule='';
		$edit->acon1->size =22;
		$edit->acon1->maxlength =20;

		for( $i=1;$i<6;$i++){
			$obj = 'acoc'.$i;
			$edit->$obj = new inputField('Cedula',$obj);
			$edit->$obj->rule='';
			$edit->$obj->size =10;
			$edit->$obj->maxlength =15;

			$obj = 'acon'.$i;
			$edit->$obj = new inputField('Nombre',$obj);
			$edit->$obj->rule='';
			$edit->$obj->size =22;
			$edit->$obj->maxlength =20;

			$obj = 'acoa'.$i;
			$edit->$obj = new inputField('Nombre',$obj);
			$edit->$obj->rule='';
			$edit->$obj->size =22;
			$edit->$obj->maxlength =20;

			$obj = 'acoi'.$i;
			$edit->$obj = new dropdownField('Nacionalidad',$obj);
			$edit->$obj->options("SELECT codigo, pais FROM nacion ORDER BY pais");
			$edit->$obj->style = 'width:148px';
			$edit->$obj->updateValue = 'VZL';

			$obj = 'acov'.$i;
			$edit->$obj = new dropDownField('Tipo de Visa',$obj);
			$edit->$obj->option('T','Turista');             
			$edit->$obj->option('R','Residente');           
			$edit->$obj->option('N','Transeunte');          
			$edit->$obj->option('O','Otros');
			$edit->$obj->style = 'width:70px';

			$obj = 'acoe'.$i;
			$edit->$obj = new inputField('Acoe1',$obj);
			$edit->$obj->rule      = 'integer';
			$edit->$obj->css_class = 'inputonlynum';
			$edit->$obj->size      = 4;
			$edit->$obj->maxlength = 8;
		}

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
			$data['content']  =  $this->load->view('view_checkin', $conten, false);
		}
	}

	//******************************************************************
	// Calcula la edad
	function edad(){
		$nacio  = $this->input->post('nacio');
		$nacio  = substr($nacio,-4).substr($nacio,2,4).substr($nacio,0,2);
		echo trim($this->datasis->edad($nacio,'S'));
	}

	//******************************************************************
	// Cerrar reservacion
	function cerrarr(){
		$hresid = $this->input->post('id');
		$sale   = $this->input->post('sale');
		$nota   = $this->input->post('nota');
		$anom   = 'C';

		if ($sale=='H'){
			$sale = 'N';
			$anom = 'H';
		}

		$asumeigtf = trim($this->datasis->traevalor('ASUMEIGTF','ASUME LA EMPRESA EL PAGO DE IGTF S/N','HRES'));
		$tasa      = $this->datasis->tasafechaeu('','oficial');
		$parcial   = "N";  // Solo factura lo marcado

		// Por si acaso
		$checkin = $this->datasis->dameval('SELECT checkin+0 FROM hres WHERE id="'.$hresid.'"');
		if ( $checkin > 0 ) {
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Esta cuenta tiene checkin',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$checkout = $this->datasis->dameval('SELECT checkout+0 FROM hres WHERE id="'.$hresid.'"');
		if ( $checkout > 0 ) {
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Esta cuenta ya fue Facturada',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$hres       = $this->datasis->damereg("SELECT * FROM hres WHERE id='".$hresid."' ");
		$localiza   = $hres['localiza'];
		$mHABIT     = $hres['habit'];
		$dblocaliza = $this->db->escape($localiza);
		$cedula     = $hres['cedula'];
		$dbcedula   = $this->db->escape($hres['cedula']);

		$esta = $this->datasis->dameval('SELECT count(*) FROM scli WHERE rifci='.$dbcedula);
		if ( $esta > 0 ){
			$cliente = $this->datasis->dameval('SELECT cliente FROM scli WHERE rifci='.$dbcedula);
		} else { 
			$codcli  = $this->datasis->proxcli($cedula);
			if (!empty($codcli)){
				$cliente = $codcli;
				$data    = array();
				$data['cliente']  = $codcli;
				$data['rifci']    = $cedula;
				$data['nombre']   = $hres['nombre'].' '.$hres['apellido'];
				$data['dire11']   = $hres['dire1'];
				$data['telefono'] = $hres['telefono'];
				$data['ciudad1']  = $this->datasis->traevalor('CIUDAD');
				$data['tiva']     = 'N';
				$data['zona']     = $this->datasis->traevalor('ZONAXDEFECTO');
				$data['email']    = $hres['email'];
				$data['tipo']     = '1';
				$data['credito']  = 'N';
				$data['limite']   = '0';
				$data['grupo']    = $hres['grupo'];
				$this->db->insert('scli',$data);
				$this->db->query('UPDATE hres SET cod_cli="'.$codcli.'" WHERE id="'.$hresid.'"');
				$hres = $this->datasis->damereg("SELECT * FROM hres WHERE id='${hresid}' ");
			}
		}

		$cliente = $hres['cod_cli'];
		if (empty($cliente)) $cliente = $hres['cliente'];

		// Si viene indicado que es a nombre del huesped
		if ($anom == 'H') $cliente = '';

		//Elimina los cargos en 0
		$this->db->query('DELETE FROM hcon WHERE tota=0 AND totab=0 AND numa='.$dblocaliza);

		if (!empty($cliente)){
			$dbcliente  = $this->db->escape($cliente);
			$scli       = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$dbcliente);

			if (empty($scli)){
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'Error en la cuenta del cliente, selecciones un cliente valido',
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}

			if (empty($scli)){
				$dbced = $this->db->escape($hres['cedula']);
				$scli  = $this->datasis->damereg('SELECT * FROM scli WHERE rifci='.$dbced);
				if (!empty($scli)){
					$this->db->query('UPDATE hres SET cliente=? WHERE id=?',[$scli['cliente'],$hresid]); 
				}
			}

			if (empty($scli)){
				$rt = array(
					'status'  => 'B',
					'mensaje' => 'Cliente pagador no encontrado, verifique y vuelva a intentar',
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
			$credito   = $scli['credito'];
			$limited   = $scli['limited'];
			$limite    = $scli['limite'];
			$cliente   = $scli['cliente'];
			$dbcliente = $this->db->escape($cliente);
			
			if ( $scli['limdol'] == 'S') $limite = $limited*$tasa;

		} else {
			$dbcliente  = '';
			$scli       = array();
			$credito    = 'N';
			$limited    = 0;
			$limite     = 0;
		}
		$saldoa = 0;

		//Revisa si existe el cliente
		$mSQL = "SELECT count(*) esta 
				 FROM hres a 
				 JOIN scli b ON a.cod_cli=b.cliente 
		         WHERE a.id=".$this->db->escape($hresid);
		$esta = $this->datasis->dameval($mSQL);

		if ($esta==0) {
			$mSQL = "SELECT count(*) esta 
					 FROM hres a 
					 JOIN scli b ON a.cliente = b.cliente 
			         WHERE a.id=".$this->db->escape($hresid);
			$esta = $this->datasis->dameval($mSQL);
			if ($esta == 0) {
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'Cliente no encontrado',
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
		}

		// Para prevenir
		$this->db->query('UPDATE hcon SET totab=tota*dollar WHERE totab=0 AND numa='.$dblocaliza);
		
		// Determina si es parcial
		$marcados = $this->datasis->dameval('SELECT count(*) FROM hcon WHERE marca="S" AND (factura IS NULL OR factura="") AND numa='.$dblocaliza);
		if ( $marcados > 0 && $sale == 'N'){
			$parcial = "S"; 
		}

		// Revisa si tiene valores en custodia 
		if(	$parcial == "S") {
			$custodia = $this->datasis->dameval("SELECT coalesce(sum(tota),0) FROM hcon WHERE codigoa='DEG' AND marca='S' AND numa=".$dblocaliza);
		}else{ 
			$custodia = $this->datasis->dameval("SELECT coalesce(sum(tota),0) FROM hcon WHERE codigoa='DEG' AND numa=".$dblocaliza);
		}
		if ( $custodia <> 0  ) {
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Tiene valores en custodia pendientes por entregar',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		IF ($asumeigtf=='S'){
			$mSQL  = 'SELECT SUM(tota) FROM hcon WHERE (factura="" OR factura IS NULL) AND codigoa<>"IGTF" AND numa='.$dblocaliza;
			$mSQLd = 'SELECT SUM(tota) FROM hcon WHERE (factura="" OR factura IS NULL) AND codigoa<>"ABO" AND codigoa<>"IGTF" AND numa='.$dblocaliza;
		}else{
			$mSQL  = 'SELECT SUM(tota) FROM hcon WHERE (factura="" OR factura IS NULL) AND numa='.$dblocaliza;
			$mSQLd = 'SELECT SUM(tota) FROM hcon WHERE (factura="" OR factura IS NULL) AND codigoa<>"ABO" AND codigoa<>"IGTF" AND numa='.$dblocaliza;
		}			

		if(	$parcial == "S") { 
			$mSQL  = 'SELECT SUM(tota) FROM hcon WHERE marca="S" AND (factura="" OR factura IS NULL) AND numa='.$dblocaliza;
			$mSQLd = 'SELECT SUM(tota) FROM hcon WHERE marca="S" AND (factura="" OR factura IS NULL) AND codigoa<>"ABO" AND numa='.$dblocaliza;
		}

		$saldo  = round($this->datasis->dameval($mSQL),2);
		$saldod = round($this->datasis->dameval($mSQLd),2);

		if ( $saldo < 0 ) { // Saldo a favor
			if(	$parcial == "N") {
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'Tiene saldo a favor, haga un reintegro por '.$saldo,
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
		} 

		if($nota=='N'){
			if ( $saldo > 0  ) { // Saldo deudor
				if ($credito == 'S'){
					// Revisa si tiene credito en el cliente pagador
					$mSQL  = "
					SELECT  SUM(monto*(tipo_doc IN ('FC','GI','ND'))) AS debe, 
							SUM(monto*(tipo_doc IN ('NC','AB','AN'))) AS haber,
							SUM(monto*(tipo_doc IN ('FC','GI','ND')))-
							SUM(monto*(tipo_doc IN ('NC','AB','AN'))) saldo
					FROM smov 
					WHERE cod_cli=${dbcliente}";
					$query = $this->db->query($mSQL);
					if ($query->num_rows() > 0){
						$row    = $query->row();
						$saldoa = $row->saldo;
						$limsal = round(($limite-$saldoa)/$tasa,2);
						if( $limsal < $saldod ){
							$falta = $saldod - $limsal;
							$rt=array(
								'status'  => 'B',
								'mensaje' => 'Limite de credito insuficiente, ('.$cliente.') Cargos: '.$saldod.' Limite:'.$limsal.' Faltan: '.$falta,
								'pk'      => null
							);
							echo json_encode($rt);
							return false;
						} 
					}else{
						$saldoa = 0;
					}
				}else{
					$rt=array(
						'status'  => 'B',
						'mensaje' => 'El cliente no tiene credito suficiente, ('.$cliente.') debe '.$saldo,
						'pk'      => null
					);
					echo json_encode($rt);
					return false;
				}
			}
		} else {
			$sale = 'S';
		}

		// Recalcula los precios segun los abonos
		if(	$parcial == "S") { 
			$mSQL = '
			SELECT COUNT(*) 
			FROM hcon 
			WHERE (factura IS NULL OR factura="") AND 
				  codigoa="ABO" AND
				  marca="S" AND 
				  numa='.$dblocaliza;
		} else {
			$mSQL = '
			SELECT COUNT(*) 
			FROM hcon 
			WHERE (factura IS NULL OR factura="") AND 
				  codigoa="ABO" AND 
				  numa='.$dblocaliza;
		}
		$hayabo = $this->datasis->dameval($mSQL);

		if ( $hayabo > 0 ){
			$mSQL = '
			SELECT 
				ROUND(SUM(totab*(codigoa IN ("ABO")))/SUM(tota*(codigoa IN ("ABO"))),4) factor, 
				SUM((tota) *(codigoa="ABO")) abono, 
				SUM((totab)*(codigoa="ABO")) abonob,
				SUM(tota   *(codigoa="ABO")) total, 
				SUM(totab  *(codigoa="ABO")) totalb,
				ABS(SUM(totab*(codigoa="ABO"))/SUM(totab*(codigoa="ABO"))) rela
			FROM hcon 
			WHERE codigoa<>"DIFC" AND (factura="" OR factura IS NULL) AND numa='.$dblocaliza;

			if(	$parcial == "S") { 
				$mSQL = '
				SELECT 
					ROUND(SUM(totab*(codigoa IN ("ABO")))/SUM(tota*(codigoa IN ("ABO"))),4) factor, 
					SUM((tota) *(codigoa="ABO")) abono, 
					SUM((totab)*(codigoa="ABO")) abonob,
					SUM(tota   *(codigoa="ABO")) total, 
					SUM(totab  *(codigoa="ABO")) totalb,
					ABS(SUM(totab*(codigoa="ABO"))/SUM(totab*(codigoa="ABO"))) rela
				FROM hcon 
				WHERE marca="S" AND (factura="" OR factura IS NULL) AND numa='.$dblocaliza;
			} 
			$totales  = $this->datasis->damereg($mSQL);

			//Cambio promedio de abono
			$cambioab = $totales['factor'];
			$prepaga  = round(abs($totales['abonob']),2);
			$acredito = round(($totales['total']+$totales['abono'])*$tasa,2);
			$montofac = $prepaga+$acredito;
			$factor   = $cambioab;

			// Ajusta hcon 
			if ( $parcial=='N' ){
				$mSQL = 'UPDATE hcon SET totab=tota*"'.$cambioab.'",ivab=iva*"'.$cambioab.'", dollar="'.$cambioab.'" WHERE (factura IS NULL OR factura="") AND codigoa NOT IN ("ABO") AND numa="'.$localiza.'"';
			}else {
				$mSQL = 'UPDATE hcon SET totab=tota*"'.$cambioab.'",ivab=iva*"'.$cambioab.'", dollar="'.$cambioab.'" WHERE (factura IS NULL OR factura="") AND marca="S" AND codigoa NOT IN ("ABO") AND numa="'.$localiza.'"';
			}
		} else {
			if ( $parcial=='N' ){
				$mSQL = 'UPDATE hcon SET totab=tota*"'.$tasa.'",ivab=iva*"'.$tasa.'", dollar="'.$tasa.'" WHERE (factura IS NULL OR factura="") AND codigoa NOT IN ("ABO") AND numa="'.$localiza.'"';
			}else {
				$mSQL = 'UPDATE hcon SET totab=tota*"'.$tasa.'",ivab=iva*"'.$tasa.'", dollar="'.$tasa.'" WHERE (factura IS NULL OR factura="") AND marca="S" AND codigoa NOT IN ("ABO") AND numa="'.$localiza.'"';
			}		
		}
		$this->db->query($mSQL);

		// Carga las NC
		$mSQL = '
			UPDATE hcon
			SET 
				atota  = COALESCE((SELECT SUM(a.tota)  FROM hcon a WHERE a.codigoa="NCRE" AND a.numa="'.$localiza.'" AND hcon.id=a.idrela),0),
				atotab = COALESCE((SELECT SUM(b.totab) FROM hcon b WHERE b.codigoa="NCRE" AND b.numa="'.$localiza.'" AND hcon.id=b.idrela),0)
			WHERE hcon.factura IS NULL AND hcon.numa="'.$localiza.'"';
		$this->db->query($mSQL);

		if ( $parcial=='N' ){
			$mSQL = 'SELECT SUM(a.tota) tota, SUM(totab) totab FROM hcon a WHERE a.codigoa="DIFC" AND (factura IS NULL OR factura="") AND a.numa="'.$localiza.'" ';
		}else {
			$mSQL = 'SELECT SUM(a.tota) tota, SUM(totab) totab FROM hcon a WHERE a.codigoa="DIFC" AND (factura IS NULL OR factura="") AND marca="S" AND a.numa="'.$localiza.'" ';
		}		
		$difc = $this->datasis->damereg($mSQL);
		

		if(!empty($difc)){
			if ($difc['tota'] <> ''){
				$mSQL = '
					UPDATE hcon
					SET atota = atota+'.$difc['tota'].', atotab = atotab+'.$difc['totab'].'
					WHERE (factura IS NULL OR factura="") AND numa="'.$localiza.'"
						AND codigoa NOT IN ("NCRE","ABO","DIFC","IGTF","REI","PROP")
					LIMIT 1';
				$this->db->query($mSQL);
			}
		}
		// Rechequea decimales

		// Genera NE
		$num_fac = $this->csnte($hresid, $parcial, $anom);

		// Si deja la habitacion
		if($sale == 'S'){
			$data = array();
			$data['num_fac']  = $num_fac;
			$data['checkout'] = $this->datasis->dameval('SELECT CURDATE()'); 
			$data['cajero']   = $this->secu->getcajero(); 
			$data['fturno']   = $this->datasis->dameval('SELECT CURDATE()');
			$this->db->where('localiza', $localiza );
			$this->db->update('hres',$data);
			$this->db->query("UPDATE habi SET ocupada='N', estado='S' WHERE habit='".$mHABIT."'");
		}

		// Marca hcon con la NC
		if ( $parcial=='N' )
			$this->db->query('UPDATE hcon SET factura="'.$num_fac.'" WHERE (factura IS NULL OR factura="") AND numa="'.$localiza.'"');
		else {
			// Si le queda saldo a favor lo trata
			if ( $saldo < 0 ) { 
				$mSQL = 'SELECT SUM(totab) FROM hcon WHERE marca="S" AND factura IS NULL AND numa='.$dblocaliza;
				$saldob = round($this->datasis->dameval($mSQL),2);
				$referen = 'INTERNO';

				// Anula la diferencia
				$data = array();
				$data['numa']    = $localiza;
				$data['codigoa'] = 'ABO';
				$data['desca']   = 'AJUSTE POR FACTURA PARCIAL';
				$data['tota']     = -$saldo;
				$data['totab']    = -$saldob;
				$data['fecha']    = date('Y-m-d');
				$data['refe']     = $referen;
				$data['iva']      = 0;
				$data['dollar']   = round($saldob/$saldo);
				$data['precio']  = '';
				$data['cajero']  = $this->secu->getcajero();
				$data['habit']   = $mHABIT;
				$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
				$data['fijo']    = 'N';
				$data['imptur']  = 0;
				$data['fturno']  = date('Y-m-d');
				$data['transac'] = '';
				$data['marca']   = 'S';
				$data['usuario'] = $this->session->userdata('usuario');

				$this->db->insert('hcon', $data);

				// Carga el nuevo
				$data = array();
				$data['numa']     = $localiza;
				$data['codigoa']  = 'ABO';
				$data['desca']    = 'ABONO SALDO FACTURA PARCIAL ';
				$data['tota']     = $saldo;
				$data['totab']    = $saldob;
				$data['fecha']    = date('Y-m-d');
				$data['refe']     = $referen;
				$data['iva']      = 0;
				$data['dollar']   = round($saldob/$saldo);
				$data['precio']   = '';
				$data['cajero']   = $this->secu->getcajero();
				$data['habit']    = $mHABIT;
				$data['hora']     = $this->datasis->dameval('SELECT CURTIME()'); 
				$data['fijo']     = 'N';
				$data['imptur']   = 0;
				$data['fturno']   = date('Y-m-d');
				$data['transac']  = '';
				$data['marca']   = 'N';
				$data['usuario'] = $this->session->userdata('usuario');
				$this->db->insert('hcon', $data);
				
			} elseif ( $saldo > 0 ){
				if ( $hayabo > 0 ){
					$mSQL = 'SELECT SUM(totab) FROM hcon WHERE marca="S" AND factura IS NULL AND numa='.$dblocaliza;
					$saldob = round($this->datasis->dameval($mSQL),2);
					$referen = 'INTERNO';
	
					// Anula la diferencia
					$data = array();
					$data['numa']    = $localiza;
					$data['codigoa'] = 'DIFC';
					$data['desca']   = 'AJUSTE POR FACTURA PARCIAL';
					$data['tota']     = $saldo;
					$data['totab']    = $saldob;
					$data['fecha']    = date('Y-m-d');
					$data['refe']     = $referen;
					$data['iva']      = 0;
					$data['dollar']   = round($saldob/$saldo);
					$data['precio']   = '';
					$data['cajero']   = $this->secu->getcajero();
					$data['habit']    = $mHABIT;
					$data['hora']     = $this->datasis->dameval('SELECT CURTIME()'); 
					$data['fijo']     = 'N';
					$data['imptur']   = 0;
					$data['fturno']   = date('Y-m-d');
					$data['transac']  = '';
					$data['marca']    = 'S';
					$data['usuario']  = $this->session->userdata('usuario');
					$this->db->insert('hcon', $data);
	
					// Carga el nuevo
					$data = array();
					$data['numa']     = $localiza;
					$data['codigoa']  = 'DIFC';
					$data['desca']    = 'ABONO SALDO FACTURA PARCIAL ';
					$data['tota']     = -$saldo;
					$data['totab']    = -$saldob;
					$data['fecha']    = date('Y-m-d');
					$data['refe']     = $referen;
					$data['iva']      = 0;
					$data['dollar']   = round($saldob/$saldo);
					$data['precio']   = '';
					$data['cajero']   = $this->secu->getcajero();
					$data['habit']    = $mHABIT;
					$data['hora']     = $this->datasis->dameval('SELECT CURTIME()'); 
					$data['fijo']     = 'N';
					$data['imptur']   = 0;
					$data['fturno']   = date('Y-m-d');
					$data['transac']  = '';
					$data['marca']   = 'N';
					$data['usuario'] = $this->session->userdata('usuario');
					$this->db->insert('hcon', $data);
				}
			}
			$this->db->query('UPDATE hcon SET factura="'.$num_fac.'" WHERE (factura IS NULL OR factura="") AND marca="S" AND numa="'.$localiza.'"');
		}
		$snteid = $this->datasis->dameval('SELECT id FROM snte WHERE numero="'.$num_fac.'"');

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Cuenta convertida a Nota de Consumo',
			'snte'    => $snteid,
			'pk'      => null
		);
		echo json_encode($rt);
		return false;
	}

	//******************************************************************
	// Eliminar la reservacion
	function eliminar(){
		$hresid  = $this->input->post('hresid');
		$eliobs  = $this->input->post('eliobs');
		$rt=array(
			'status'   => 'B',
			'mensaje'  => 'No se pudo eliminar la reservacion '.$hresid,
			'pk'       => null
		);

		if(!$this->datasis->sidapuede('HRES','BORR_REG%')){
			$rt['mensaje'] = 'No tienes derechos para eliminar';
			echo json_encode($rt);
			return;
		}

		if(empty($eliobs)){
			$rt['mensaje'] = 'Debe colocar un motivo u observacion';
			echo json_encode($rt);
			return;
		}

		$elimina = false;
		$habit    = $this->datasis->dameval('SELECT habit    FROM hres WHERE id='.$hresid);
		$localiza = $this->datasis->dameval('SELECT localiza FROM hres WHERE id='.$hresid);
		if (!empty($localiza)){
			// Revisa si tiene cargos
			$saldo = $this->datasis->dameval('SELECT COUNT(*) FROM hcon WHERE numa="'.$localiza.'"');
			if ($saldo == 0){
				$elimina = true;
			} else {
				// Si tiene abonos y reintegros y el saldo=0 permite eliminar
				$mSQL = 'SELECT sum(tota) 
						FROM hcon 
						WHERE numa="'.$localiza.'" AND codigoa IN ("ABO","REI")';
				$saldo = $this->datasis->dameval($mSQL);
				if ($saldo == 0){
					$elimina = true;
				} else {
					$rt['status']  = 'B';
					$rt['mensaje'] = 'Reservacion con movimiento no se puede eliminar Loc: '.$localiza;
					$elimina = false;
				}
			}
			if ($elimina){
				// Respalda la reservacion
				$mSQL ='
				INSERT INTO hreseli (localiza,habit,fecha_in,fecha_ou,vence,confirma,cedula,nacional,nombre,apellido,dire1,dire2,telefono,vehiculo,email,profesion,proceden,destino,motivo,transpor,equipaje,visa,vencevi,edad,civil,acompa,tipoh,tarifa,montop,cargof,comision,limite,cod_cli,nom_cli,imptur,clipaga,observa1,observa2,checkout,checkin,cajero,num_fac,codigo1,precio1,codigo2,precio2,codigo3,precio3,codigo4,precio4,codigo5,precio5,fecha,hora,dias,acoa1,acon1,acoc1,acoi1,acov1,acoe1,acoa2,acon2,acoc2,acoi2,acov2,acoe2,acoa3,acon3,acoc3,acoi3,acov3,acoe3,acoa4,acon4,acoc4,acoi4,acov4,acoe4,acoa5,acon5,acoc5,acoi5,acov5,acoe5,formap,saldo,deposito,banco,monto,montodo,precio,oferta,garantia,fturno,id,iva10,rebaiva,rebamonto,transac,cliente,descu,nacio,master,ninos,infantes,parcial,usuario,credito,lista,camaad,desayuno,grupo,codesa, eliminada, horaeli)
				SELECT localiza,habit,fecha_in,fecha_ou,vence,confirma,cedula,nacional,nombre,apellido,dire1,dire2,telefono,vehiculo,email,profesion,proceden,destino,motivo,transpor,equipaje,visa,vencevi,edad,civil,acompa,tipoh,tarifa,montop,cargof,comision,limite,cod_cli,nom_cli,imptur,clipaga,observa1,observa2,checkout,checkin,cajero,num_fac,codigo1,precio1,codigo2,precio2,codigo3,precio3,codigo4,precio4,codigo5,precio5,fecha,hora,dias,acoa1,acon1,acoc1,acoi1,acov1,acoe1,acoa2,acon2,acoc2,acoi2,acov2,acoe2,acoa3,acon3,acoc3,acoi3,acov3,acoe3,acoa4,acon4,acoc4,acoi4,acov4,acoe4,acoa5,acon5,acoc5,acoi5,acov5,acoe5,formap,saldo,deposito,banco,monto,montodo,precio,oferta,garantia,fturno,id,iva10,rebaiva,rebamonto,transac,cliente,descu,nacio,master,ninos,infantes,parcial,usuario,credito,lista,camaad,desayuno,grupo,codesa, CURDATE() eliminada, CURTIME() horaeli
				FROM hres
				WHERE localiza="'.$localiza.'"';
				$this->db->query($mSQL);
				// Eliminando la reservacion
				$this->datasis->sincrodel('hres','localiza="'.$localiza.'"');
				$this->db->query('DELETE FROM hres WHERE localiza="'.$localiza.'"');
				$this->datasis->sincrodel('hcon','numa="'.$localiza.'"');
				$this->db->query('DELETE FROM hcon WHERE numa="'.$localiza.'"');
				// Elimina las vinculadas
				$this->db->query('UPDATE hres SET master=NULL WHERE master="'.$localiza.'"');
				$rt['status']  = 'A';
				$rt['mensaje'] = 'Reservacion eliminada Loc: '.$localiza;
				logusu('HRES',"Eliminada reservacion Loc: ${localiza} ");
				hlogusu($localiza,'Reservacion Eliminada: '.$habit,$eliobs);
			}
		}
		echo json_encode($rt);
		return; // saldo
	}


	//******************************************************************
	// Busca Huesped
	function buscahues(){
		$cedula   = trim($this->input->post('cedula'));
		$dbcedula = $this->db->escape($cedula);
		$cuantos  = $this->datasis->dameval('SELECT count(*) FROM hres WHERE cedula='.$dbcedula);
		if ( $cuantos > 0 ){
			$hres = $this->datasis->damereg('SELECT * FROM hres WHERE cedula='.$dbcedula.' ORDER BY id DESC LIMIT 1');
			$rt=array(
				'status'     => 'A',
				'nombre'     => $hres['nombre'],
				'apellido'   => $hres['apellido'],
				'dire1'      => $hres['dire1'],
				'dire2'      => $hres['dire2'],
				'telefono'   => $hres['telefono'],
				'edad'       => $hres['edad'],
				'civil'      => $hres['civil'],
				'nacional'   => $hres['nacional'],
				'visa'       => $hres['visa'],
				'profesion'  => $hres['profesion'],
				'proceden'   => $hres['proceden'],
				'destino'    => $hres['destino'],
				'email'      => $hres['email'],
				'limite'     => $hres['limite'],
				'garantia'   => $hres['garantia'],
				'grupo'      => $hres['grupo']
			);
		} else {
			// Busca en cliente
			$cuantos  = $this->datasis->dameval('SELECT count(*) FROM scli WHERE rifci='.$dbcedula);
			if ( $cuantos > 0 ){
				$hres = $this->datasis->damereg('SELECT * FROM scli WHERE rifci='.$dbcedula.' ORDER BY id DESC LIMIT 1');
				$anom = explode(' ',$hres['nombre']);
				$rt = array(
					'status'    => 'A',
					'nombre'    => $anom[0],
					'apellido'  => $anom[1],
					'dire1'     => $hres['dire11'],
					'dire2'     => $hres['dire12'],
					'telefono'  => $hres['telefono'],
					'edad'      => 0,
					'civil'     => 'S',
					'nacional'  => 'VZL',
					'visa'      => '',
					'profesion' => '',
					'proceden'  => '',
					'destino'   => '',
					'email'     => $hres['email'],
					'limite'    => 0,
					'garantia'  => '',
					'grupo'     => ''
				);
			} else {
				// Busca en el CNE
				$bdatos = $this->datasis->dameval('SHOW DATABASES LIKE "cne"');
				if ( $bdatos ){
					$nac = strtoupper($cedula[0]);
					$ced = substr($cedula,1);
					$bdatos = $this->datasis->dameval('SHOW TABLES FROM cne LIKE "electores"');
					if ( $bdatos ){
						$mSQL="
							SELECT CONCAT_WS(' ',pnombre, snombre)     nombre, 
								   CONCAT_WS(' ',papellido, sapellido) apellido,
								   fecha 
							FROM cne.electores 
							WHERE nacionalidad='${nac}' AND cedula='${ced}'";
						$res = $this->datasis->damereg($mSQL);
						if (!empty($res)){
							$rt = array(
								'status'    => 'A',
								'nombre'    => $res['nombre'],
								'apellido'  => $res['apellido'],
								'dire1'     => '',
								'dire2'     => '',
								'telefono'  => '',
								'edad'      => 0,
								'civil'     => 'S',
								'nacional'  => 'VZL',
								'visa'      => '',
								'profesion' => '',
								'proceden'  => '',
								'destino'   => '',
								'email'     => '',
								'limite'    => 0,
								'garantia'  => '',
								'grupo'     => '',
								'nacio'     => $res['fecha']
							);
						} else {
							$rt=array(
								'status'  => 'B',
								'mensaje' => 'No se encontro esa cedula '.$cedula
							);
						}
					} else {
						$rt['error']=1;
						$rt['msj'] = 'No se encontraron resultados 1';
					}
				} else {
					$rt=array(
						'status'  => 'B',
						'mensaje' => 'SELECT * FROM hres WHERE cedula='.$dbcedula
					);
				}
			}
		}
		echo json_encode($rt);
	}


	//******************************************************************
	// Busca Disponibilidad de habitaciones
	function buscadispo(){
		$mid   = $this->input->post('q');

		$entrada  = substr(human_to_dbdate($this->input->post('entrada')),0,10);
		$salida   = substr(human_to_dbdate($this->input->post('salida')),0,10);

		$dbentrada  = $this->db->escape($entrada);
		$dbsalida   = $this->db->escape($salida);

		$qdb   = $this->db->escape($mid.'%');

		$data = '[{ }]';
		$retArray = $retorno = array();

		$mSQL  = "
		SELECT habit, tipo, descrip, estado 
		FROM habi 
		WHERE status='A' AND habit NOT IN 
		(
			SELECT habit FROM hres  
			WHERE fecha_in < ${dbsalida} AND fecha_ou > ${dbentrada} AND checkout=0 
		) ";

		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			foreach( $query->result_array() as  $row ) {
				$retArray['label']    = $row['habit'].'-'.$row['descrip'].'/'.$row['estado'];
				$retArray['value']    = $row['habit'];
				$retArray['descriph'] = $row['descrip'].'-'.$row['estado'];
				array_push($retorno, $retArray);
			}
			$data = json_encode($retorno);
		}
		echo $data;
	}

	//******************************************************************
	// Preinsertar
	function _pre_insert($do){
		//Revisa que las fecha de checkin sea <= que el checkout
		$fecha_in = $do->get('fecha_in');
		$fecha_ou = $do->get('fecha_ou');
		$vence    = $do->get('vence');
		$habit    = $do->get('habit');

		$dbfecha_in = $this->db->escape($fecha_in);
		$dbfecha_ou = $this->db->escape($fecha_ou);

		if( $fecha_in > $fecha_ou ){
			$do->error_message_ar['pre_ins']='La fecha de salida debe ser mayor que la de entrada ';
			return false;
		}

		if ($vence > $fecha_in ){
			$do->set('vence', $fecha_in);
		}

		if ($vence > $fecha_in ){
			$do->set('vence', $fecha_in);
		}

		// Comprueba que no hay colisiones
		
		/*
		$mSQL = "
		SELECT count(*) cua
			FROM hres AS a JOIN habi AS b ON a.habit = b.habit
			WHERE fecha_in < ${dbfecha_ou} AND 
				  fecha_ou > ${dbfecha_in} AND 
				  checkout=0 
			AND a.habit='${habit}'  ";
		$hay = $this->datasis->dameval($mSQL);
		*/
		$hay = $this->disponibil($habit, $fecha_in, $fecha_ou);
		
		if ( $hay > 0 ){
			$do->error_message_ar['pre_ins']='Para es fecha de salida la habitacion esta ocupada';
			return false;
		} 

		$dbcedula = $this->db->escape($do->get('cedula'));
		// Busca la ultima visita
		$uhres = $this->datasis->damereg('SELECT * FROM hres WHERE cedula='.$dbcedula.' ORDER BY checkout DESC LIMIT 1');
		if ( !empty($uhres)){
			// Se trae los campos del ultimo checkin
			$do->set('profesion', $uhres['profesion']);
			$do->set('proceden',  $uhres['proceden']);
			$do->set('destino',   $uhres['destino']);
			$do->set('motivo',    $uhres['motivo']);
			$do->set('nacio',     $uhres['nacio']);
			$do->set('dire1',     $uhres['dire1']);
		} 
		$do->set('fecha', date('Y-m-d'));
		$localiza = $this->datasis->fprox_numero('localiza');
		$do->set('localiza',$localiza);
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	//******************************************************************
	// Revisa si esta ocupada
	function disponibil($habit, $fecha_in, $fecha_ou){
		$dbfecha_in = $this->db->escape($fecha_in);
		$dbfecha_ou = $this->db->escape($fecha_ou);

		$mSQL = "
			SELECT SUM(cua) cua FROM (
				SELECT count(*) cua
				FROM hres AS a 
				JOIN habi AS b ON a.habit = b.habit
				WHERE fecha_in < ${dbfecha_ou} AND 
					  fecha_ou > ${dbfecha_in} AND 
					  checkout = 0 AND 
					  a.habit  = '${habit}' 
			UNION ALL 
				SELECT count(*) cua
				FROM hres AS a 
				JOIN habi AS b ON a.habit = b.habit
				WHERE fecha_in <= ${dbfecha_ou} AND 
					  fecha_ou >= ${dbfecha_in} AND 
					  checkout  = 0 AND 
					  a.habit   = '${habit}' AND
					  MID(a.localiza,1,1) = 'M'
			) aa";
		return $this->datasis->dameval($mSQL);
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		$localiza = $do->get('localiza');
		if ( substr($localiza,0,1) == 'M')
			return true;
		else
			return false;
	}

	function _post_insert($do){
		$primary  = implode(',',$do->pk);
		$localiza = $do->get('localiza');
		$habit    = $do->get('habit');

		$fecha    = 'IN: '.$do->get('fecha_in')
				.' OUT: '. $do->get('fecha_ou')
				.' Vence '.$do->get('vence');
		$nombre   = 'CI: '.$do->get('vence').' Nombre: '.$do->get('nombre').' '.$do->get('apellido');

		$this->poneadi($primary);
		$detalle  = $fecha.' '.$nombre.' Lista:'.$do->get('lista').' Tarifa: '.$do->get('tarifa').' Monto: '.$do->get('montop');
		hlogusu($localiza,'Reservacion hab: '.$habit,$detalle);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		$this->poneadi($primary);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	function _pre_icheck($do){
		$localiza = $this->datasis->fprox_numero('localiza');
		$do->set('localiza',$localiza);
		$do->set('fecha_in',date('Y-m-d'));
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_ucheck($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_dcheck($do){
		$do->error_message_ar['pre_del']='No se pueden eliminar ';
		return false;
	}

	function _post_icheck($do){
		$primary    = implode(',',$do->pk);
		//Coloca la fecha de salida
		$localiza = $do->get('localiza');
		$this->db->query('UPDATE hres SET walkin="S" WHERE localiza="'.$localiza.'"');
		$do->set('walkin','S');
		$this->_post_ucheck($do);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_ucheck($do){
		$primary    = implode(',',$do->pk);
		$habit      = $do->get('habit');
		$localiza   = $do->get('localiza');
		$fecha_in   = $do->get('fecha_in');
		$dbhabit    = $this->db->escape($habit);
		$dblocaliza = $this->db->escape($localiza);
		$cedula     = $do->get('cedula');
		$descu      = $do->get('descu');
		$lista      = $do->get('lista');
		$dolar      = $this->datasis->tasafechaeu('','oficial');
		$mDESAYUNO  = intval($do->get('desayuno'));
		$mCAMAAD    = intval($do->get('camaad'));
		$codesa     = $do->get('codesa');
		$desayunon  = intval($do->get('desayunon'));
		$codesan    = $do->get('codesan');
		$fturno     = $this->datasis->dameval('SELECT MAX(fecha) FROM diario'); 
		$ocupada    = $this->datasis->dameval('SELECT ocupada FROM habi WHERE habit='.$dbhabit);
		$early      = 'N';

		if ( $ocupada == 'S') {
			logusu($do->table,"Modifico $this->tits $primary ");
			return false;
		}

		$mREG  = $this->datasis->damereg('SELECT precio, alta FROM prec WHERE lista="'.$lista.'" AND codigo='.$this->db->escape($do->get('tarifa')));
		if($this->datasis->traevalor("TEMPORADA")=='ALTA')
			$mPRECIO = $mREG['alta'];
		else
			$mPRECIO = $mREG['precio'];

		if ($descu > 0 ) 
			$mMONTOP = round($mPRECIO*(100-$descu)/100,2);
		else
			$mMONTOP = $mPRECIO;

		$data = array();
		// Revisar si es Early
		if($fecha_in == date('Ymd') && $fturno<$fecha_in) {
			$data['fecha_in'] = $fecha_in; //Early; 
			$early  = 'S';
		} else {
			$data['fecha_in'] = $fturno;   // Normal; 
		}
		$data['checkin']  = $data['fecha_in']; 
		$data['montop']   = $mMONTOP;
		$data['hora']     = $this->datasis->dameval('SELECT CURTIME()'); 
		$this->db->where('localiza', $localiza);
		$this->db->update('hres',    $data);

		// Registra cargos solo si es TIPO='A'
		$mTIPOH = $this->datasis->dameval('SELECT status FROM habi WHERE habit='.$dbhabit);
		if ( $mTIPOH == 'A' ){
			$mREG    = $this->datasis->damereg('SELECT iva, imptur FROM hgas WHERE cod_gas="HABI"');
			$mBASE   = $mMONTOP*100/(100+$mREG['iva']+$mREG['imptur']);
			$mIVA    = round($mBASE*$mREG['iva']/100,2);
			$mIMPTUR = round($mBASE*$mREG['imptur']/100,2);
			$hora    = $this->datasis->dameval('SELECT CURTIME()');
			$fturno  = $this->datasis->dameval('SELECT MAX(fecha) FROM diario');

			// Revisa si ya cargo
			$mSQL = "
				SELECT COUNT(*) 
				FROM hcon 
				WHERE numa='${localiza}' AND 
					  codigoa='HABI'     AND 
					  fecha='${fecha_in}' 
			";

			if ( $this->datasis->dameval($mSQL) == 0){   
				$data = array();
				$data['numa']    = $localiza;
				$data['codigoa'] = 'HABI';
				$data['desca']   = "CARGO DE HABITACION $habit";
				$data['tota']    = $mMONTOP;
				$data['fecha']   = $fecha_in;
				$data['cajero']  = $this->secu->getcajero();
				$data['habit']   = $habit;
				$data['hora']    = $hora;
				$data['fijo']    = 'S';
				$data['iva']     = $mIVA;
				$data['imptur']  = $mIMPTUR;
				$data['fturno']  = $fturno;
				$data['usuario'] = $this->session->userdata('usuario');

				$data['dollar']  = $dolar;
				$data['totab']   = $mMONTOP*$dolar;
				$data['ivab']    = $mIVA*$dolar;

				$this->db->insert('hcon',$data);

				// Si es EARLY
				$eactivo = $this->datasis->traevalor('EARLYCHECK','Si carga Early Checkin automatico? S/N','FRONTD');
				if ($early=='S' && $eactivo=='S'){
					$porcent = $this->datasis->dameval('SELECT porcent FROM hgas WHERE codigo="EACI"');
					if( $porcent > 0){
						$data = array();
						$data['numa']    = $localiza;
						$data['codigoa'] = 'EACI';
						$data['desca']   = "EARLY CHECKIN Hora: ${hora}  Hab: ${habit}";
						$data['tota']    = round($mMONTOP*$porcent/100,2);
						$data['fecha']   = $fecha_in;
						$data['cajero']  = $this->secu->getcajero();
						$data['habit']   = $habit;
						$data['hora']    = $hora; 
						$data['fijo']    = 'S'; 
						$data['iva']     = $mIVA; 
						$data['imptur']  = $mIMPTUR; 
						$data['fturno']  = $fturno; 
						$data['usuario'] = $this->session->userdata('usuario');

						$data['dollar']  = $dolar; 
						$data['totab']   = $mMONTOP*$dolar; 
						$data['ivab']    = $mIVA*$dolar; 

						$this->db->insert('hcon',$data);
					}
				}

				// Guardar cargos fijos al folio
				for ( $i = 1; $i <= 5; $i++ ){
					$mi = $i;
					$mTEMPO   = $this->datasis->dameval("SELECT codigo${i} FROM hres WHERE localiza=${dblocaliza}");
					if ( !empty($mTEMPO) ){
						$mREG     = $this->datasis->damereg("SELECT cod_gas, descrip, iva, imptur FROM hgas WHERE cod_gas='".$mTEMPO."'");
						$mPRECIO  = $this->datasis->dameval("SELECT precio${i} FROM hres WHERE localiza=".$dblocaliza);
						$mDESCRIP = $mREG['descrip'];
		
						// Calcula impuestos
						$mBASE   = $mPRECIO*100/(100+$mREG['iva']+$mREG['imptur']);
						$mIVA    = round($mBASE*$mREG['iva']/100,2);
						$mIMPTUR = round($mBASE*$mREG['imptur']/100,2);
		
						$data = array();
						$data['numa']    = $localiza;
						$data['codigoa'] = $mTEMPO;
						$data['desca']   = $mDESCRIP;
						$data['tota']    = $mPRECIO;
						$data['fecha']   = $fecha_in;
						$data['cajero']  = $this->secu->getcajero(); 
						$data['habit']   = $habit; 
						$data['hora']    = $hora; 
						$data['fijo']    = 'S'; 
						$data['iva']     = $mIVA; 
						$data['imptur']  = $mIMPTUR; 
						$data['fturno']  = $fturno; 
						$data['usuario'] = $this->session->userdata('usuario');

						$data['dollar']  = $dolar; 
						$data['totab']   = $mPRECIO*$dolar; 
						$data['ivab']    = $mIVA*$dolar; 

						$this->db->insert('hcon',$data);
					}
				}

				// Carga Camas y desayunos
				if ($mDESAYUNO > 0){
					$mREG   = $this->datasis->damereg('SELECT * FROM hgas WHERE cod_gas="DESY"');
					$iva    = $mREG['iva'];
					$precio = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="'.$codesa.'"');
					$desca  = $this->datasis->dameval('SELECT descrip  FROM sinv WHERE codigo="'.$codesa.'"');
					$preciot = $precio*$mDESAYUNO;

					$data = array();
					$data['numa']    = $localiza; 
					$data['codigoa'] = 'DESY'; 
					$data['refe']    = $codesa;
					if($mDESAYUNO == 1)
						$data['desca'] = $desca; 
					else
						$data['desca'] = $desca.' ('.$mDESAYUNO.')'; 

					$data['tota']    = $preciot; 
					$data['fecha']   = $fecha_in; 
					$data['cajero']  = $this->secu->getcajero();
					$data['habit']   = $habit; 
					$data['hora']    = $hora;
					$data['usuario'] = $this->session->userdata('usuario');
					$data['fijo']    = 'S';
					$data['iva']     = round($precio*($iva/100),2); 
					$data['imptur']  = $mIMPTUR; 
					$data['fturno']  = $fturno;
					$data['dollar']  = $dolar; 
					$data['totab']   = $preciot*$dolar; 
					$data['ivab']    = round($preciot*($iva/100),2)*$dolar; 
					if ( $preciot > 0) $this->db->insert('hcon',$data);
				}

				if ($desayunon > 0){
					$mREG   = $this->datasis->damereg('SELECT * FROM hgas WHERE cod_gas="DESY"');
					$iva    = $mREG['iva'];
					$precio = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="'.$codesan.'"');
					$desca  = $this->datasis->dameval('SELECT descrip  FROM sinv WHERE codigo="'.$codesan.'"');
					$preciot = $precio*$desayunon;

					$data = array();
					$data['numa']    = $localiza; 
					$data['codigoa'] = 'DESY'; 
					$data['refe']    = $codesan;
					if($desayunon == 1)
						$data['desca'] = $desca; 
					else
						$data['desca'] = $desca.' ('.$desayunon.')'; 

					$data['tota']    = $preciot; 
					$data['fecha']   = $fecha_in; 
					$data['cajero']  = $this->secu->getcajero();
					$data['habit']   = $habit; 
					$data['hora']    = $hora; 
					$data['usuario'] = $this->session->userdata('usuario');
					$data['fijo']    = 'S';
					$data['iva']     = round($precio*($iva/100),2); 
					$data['imptur']  = $mIMPTUR; 
					$data['fturno']  = $fturno; 
					$data['dollar']  = $dolar; 
					$data['totab']   = $preciot*$dolar; 
					$data['ivab']    = round($preciot*($iva/100),2)*$dolar; 
					if ( $preciot > 0) $this->db->insert('hcon',$data);
				}

				if ($mCAMAAD > 0){
					$mREG   = $this->datasis->damereg('SELECT * FROM hgas WHERE cod_gas="CAMA"');
					$iva    = $mREG['iva'];
					$precio = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="CAMA"');
					$preciot = $precio*$mCAMAAD;

					$data = array();
					$data['numa']    = $localiza; 
					$data['codigoa'] = 'CAMA'; 
					if($mCAMAAD == 1)
						$data['desca'] = 'CAMA ADICIONAL';
					else
						$data['desca'] = 'CAMAS ADICIONALES ('.$mCAMAAD.')';
					
					$data['tota']    = $preciot; 
					$data['fecha']   = $fecha_in; 
					$data['cajero']  = $this->secu->getcajero();
					$data['habit']   = $habit; 
					$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
					$data['usuario'] = $this->session->userdata('usuario');
					$data['fijo']    = 'S';
					$data['iva']     = round($preciot*($iva/100),2); 
					$data['imptur']  = $mIMPTUR; 
					$data['fturno']  = $this->datasis->dameval('SELECT CURDATE()'); 
					$data['dollar']  = $dolar; 
					$data['totab']   = $preciot*$dolar; 
					$data['ivab']    = round($preciot*($iva/100),2)*$dolar; 
					if ( $precio > 0) $this->db->insert('hcon',$data);
				}
			}
		}

		$data = array(
					'ocupada' => 'S', 
					'num_fac' => $localiza, 
					'estado'  => 'SUCIA', 
					'ultima'  => date('Ymd')
				);
		$this->db->where('habit', $habit);
		$this->db->update('habi', $data);

		// Guarda en Huespedes
		$mSQL = '
		REPLACE INTO hchk (
				nombre, apellido, dire1, dire2, telefono, civil, cedula, nacional, visa, 
				profesion, proceden, destino, email, limite, fecha, cod_cli, nom_cli )
		SELECT 
		nombre, apellido, dire1, dire2, telefono, civil, cedula, nacional, visa,
		profesion, proceden, destino, email, limite, fecha, cod_cli, nom_cli 
		FROM hres 
		WHERE localiza = '.$this->db->escape($localiza);
		$this->db->query($mSQL);

		// Busca en clientes
		$dbcedula = $this->db->escape($cedula);
		$cliente = '';
		$esta = $this->datasis->dameval('SELECT count(*) FROM scli WHERE rifci='.$dbcedula);
		if ( $esta > 0 ){
			$cliente = $this->datasis->dameval('SELECT cliente FROM scli WHERE rifci='.$dbcedula);
		} else { 
			$codcli  = $this->datasis->proxcli($cedula);
			if (!empty($codcli)){
				$cliente = $codcli;
				$data    = array();
				$data['cliente']  = $codcli;
				$data['rifci']    = $cedula;
				$data['nombre']   = $do->get('nombre').' '.$do->get('apellido');
				$data['grupo']    = $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"');
				$data['dire11']   = $do->get('dire1');
				$data['telefono'] = $do->get('telefono');
				$data['ciudad1']  = $this->datasis->traevalor('CIUDAD');
				$data['tiva']     = 'N';
				$data['zona']     = $this->datasis->traevalor('ZONAXDEFECTO');
				$data['email']    = $do->get('email');
				$data['tipo']     = '1';
				$data['credito']  = 'N';
				$data['limite']   = '0';
				$data['grupo']    = $do->get('grupo');
				$this->db->insert('scli',$data);
			}
		}
		$this->db->query("UPDATE hres SET cliente=".$this->db->escape($cliente).", early='${early}'  WHERE localiza=".$dblocaliza);
		logusu($do->table,"Modifico $this->tits $primary ");
		hlogusu($localiza,'Checkin realizado','');

		return true;
	}

	function _post_dcheck($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	//******************************************************************
	// Coloca los precios de los adicionales
	function poneadi($id){
		$id       = intval($id);
		$hres     = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$id);
		$pcodesa  = 0;
		$pcodesan = 0;
		$pcana    = 0;
		$set      = '';

		// Guarda el precio de la habitacion
		if ($hres['precio'] == 0){
			$mSQL = 'SELECT precio FROM prec WHERE codigo=? AND lista=?';
			$precio = $this->datasis->dameval($mSQL,[$hres['tarifa'],$hres['lista'],$id]);
			if ($precio>0) $set .= ' precio='.$precio.',';
		}
		
		// Coloca los precios de los adicionales
		if( $hres['desayuno'] > 0){
			$codesa  = $hres['codesa'];
			$pcodesa = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="'.$codesa.'"');
			$set  .= ' pcodesa='.$pcodesa.',';
		} else{ 
			$set  .= ' pcodesa=0,';
		}

		if( $hres['desayunon'] > 0){
			$codesan  = $hres['codesan'];
			$pcodesan = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="'.$codesan.'"');
			$set  .= ' pcodesan='.$pcodesan.',';
		} else{ 
			$set  .= ' pcodesan=0,';
		}

		if( $hres['camaad'] > 0){
			$pcama = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="CAMA"');
			$set  .= ' pcamaad='.$pcama;
		} else{ 
			$set  .= ' pcamaad=0 ';
		}

		$mSQL = '
		UPDATE hres 
		SET '.$set.' 
		WHERE id='.$id;
		$this->db->query($mSQL);
	}

	//******************************************************************
	// Fusiona cuentas
	function fusiona(){
		// trae la hab2 a la cuenta de la 1
		$hresid = $this->input->post('idhres');  // cuenta que recibe
		$mhabio = $this->input->post('mhabio');  // cuenta que envia

		// Busca si existe la cuenta
		$mSQL = '
			SELECT COUNT(*) cana
			FROM hres 
			WHERE habit="'.$mhabio.'" AND checkout=0 AND checkin>0
			';

		$hay = $this->datasis->dameval($mSQL);
		if ($hay == 0){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'La habitacion '.$mhabio.' no tiene cuenta ',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$trae = $this->datasis->damereg('SELECT * FROM hres WHERE habit="'.$mhabio.'" AND checkout=0 AND checkin>0');
		$hres = $this->datasis->damereg('SELECT * FROM hres WHERE id="'.$hresid.'" ');

		// Revisa que no sean iguales
		if( $mhabio == $hres['habit']){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'La habitacion destino y origen son la misma.',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}
		
		// Revisa si la que envia pertenece a un grupo
		if (!empty($trae['master'])){
			// Busca si es madre de un grupo
			$hay = $this->datasis->dameval('SELECT COUNT(*) cana FROM hres WHERE master="'.$trae['master'].'" AND localiza<>"'.$trae['master'].'"');
			if ($hay == 0){
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'La habitacion '.$mhabio.' es una habitacion. '.'SELECT COUNT(*) cana FROM hres WHERE master="'.$trae['localiza'].'" ',
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
		} else {
			$hay = $this->datasis->dameval('SELECT COUNT(*) cana FROM hres WHERE master="'.$trae['localiza'].'" ');
			if ($hay > 0){
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'La habitacion '.$mhabio.' es una habitacion principal de un grupo, no se puede fusionar.', 
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
		}

		$this->db->query('UPDATE hcon SET numa="'.$hres['localiza'].'" WHERE numa="'.$trae['localiza'].'"');
		$this->db->query('UPDATE smov SET localiza="'.$hres['localiza'].'" WHERE localiza="'.$trae['localiza'].'"');

		//Elimina la trae
		$this->db->query('UPDATE hres SET checkout=curdate(), observa2="Fusionado con '.$mhabio.'", master=NULL WHERE id='.$trae['id']);
		$this->db->query('UPDATE habi SET num_fac="", ocupada="N", estado="S" WHERE habit="'.$mhabio.'"');

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'La habitaciones fusionadas ',
			'pk'      => null
		);
		$obs = 'Fusionado '.$hres['habit'].' con '.$mhabio.' Loc: '.$trae['localiza'];
		hlogusu($hres['localiza'], $obs, $obs ); // con el loc original
		$obs = 'Fusionado '.$hres['habit'].' con '.$mhabio.' Loc: '.$hres['localiza'];
		hlogusu($trae['localiza'], $obs, $obs);  // con el localizador eliminado
		echo json_encode($rt);
		return true;
	}

	//******************************************************************
	// Hacer Checkout
	function checkout(){
		$hresid = $this->input->post('id');
		$sale   = $this->input->post('sale');
		$nota   = $this->input->post('nota');
		$anom   = 'C';
		
		if ($sale=='H'){
			$sale = 'N';
			$anom = 'H';
		}

		$asumeigtf = trim($this->datasis->traevalor('ASUMEIGTF','ASUME LA EMPRESA EL PAGO DE IGTF S/N'));
		$tasa      = $this->datasis->tasafechaeu('','oficial');
		$parcial   = "N";  // Solo factura lo marcado

		// Por si acaso
		$checkout = $this->datasis->dameval('SELECT checkout+0 FROM hres WHERE id="'.$hresid.'"');
		if ( $checkout > 0 ) {
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Esta cuenta ya fue Facturada',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$hres       = $this->datasis->damereg("SELECT * FROM hres WHERE id='".$hresid."' ");
		$localiza   = $hres['localiza'];
		$mHABIT     = $hres['habit'];
		$dblocaliza = $this->db->escape($localiza);

		$cliente    = $hres['cod_cli'];
		if (empty($cliente)) $cliente = $hres['cliente'];

		// Restaura codigo de cliente
		if (empty($cliente)){
			$cliente = $this->datasis->dameval('SELECT cliente FROM scli WHERE rifci="'.$hres['cedula'].'"');
			if (!empty($cliente)){
				$this->db->query('UPDATE hres SET cliente="'.$cliente.'" WHERE id="'.$hresid.'" ');
				$hres = $this->datasis->damereg("SELECT * FROM hres WHERE id='".$hresid."' ");
			}
		} 


		// Si viene indicado que es a nombre del huesped
		if ($anom == 'H') $cliente = '';

		//Elimina los cargos en 0
		$this->db->query('DELETE FROM hcon WHERE tota=0 AND totab=0 AND numa='.$dblocaliza);

		if (!empty($cliente)){
			$dbcliente  = $this->db->escape($cliente);
			$scli       = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$dbcliente);

			if (empty($scli)){
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'Error en la cuenta del cliente, selecciones un cliente valido',
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}


			if (empty($scli)){
				$dbced = $this->db->escape($hres['cedula']);
				$scli  = $this->datasis->damereg('SELECT * FROM scli WHERE rifci='.$dbced);
				if (!empty($scli)){
					$this->db->query('UPDATE hres SET cliente=? WHERE id=?',[$scli['cliente'],$hresid]); 
				}
			}

			if (empty($scli)){
				$rt = array(
					'status'  => 'B',
					'mensaje' => 'Cliente pagador no encontrado, verifique y vuelva a intentar',
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
			$credito   = $scli['credito'];
			$limited   = $scli['limited'];
			$limite    = $scli['limite'];
			$cliente   = $scli['cliente'];
			$dbcliente = $this->db->escape($cliente);
			
			if ( $scli['limdol'] == 'S') $limite = $limited*$tasa;

		} else {
			$dbcliente  = '';
			$scli       = array();
			$credito    = 'N';
			$limited    = 0;
			$limite     = 0;
		}
		$saldoa = 0;

		//Revisa si existe el cliente
		$mSQL = "SELECT count(*) esta 
				 FROM hres a 
				 JOIN scli b ON a.cod_cli=b.cliente 
		         WHERE a.id=".$this->db->escape($hresid);
		$esta = $this->datasis->dameval($mSQL);

		if ($esta==0) {
			$mSQL = "SELECT count(*) esta 
					 FROM hres a 
					 JOIN scli b ON a.cliente = b.cliente 
			         WHERE a.id=".$this->db->escape($hresid);
			$esta = $this->datasis->dameval($mSQL);
			if ($esta == 0) {
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'Cliente no encontrado',
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
		}

		// Revisa si el dolar esta mal
		$mSQL = '
		UPDATE hcon 
		SET dollar = (
						SELECT monecam.oficial 
						FROM monecam 
						WHERE monecam.moneda="USD" AND 
						      DATE_FORMAT(monecam.fecha,"%Y%m%d")<=hcon.fecha 
						ORDER BY monecam.fecha DESC LIMIT 1
					)
		WHERE dollar=0 AND numa='.$dblocaliza;
		$this->db->query($mSQL);

		// Para prevenir
		$this->db->query('UPDATE hcon SET totab=tota*dollar WHERE totab=0 AND numa='.$dblocaliza);
		
		// Determina si es parcial
		$marcados = $this->datasis->dameval('SELECT count(*) FROM hcon WHERE marca="S" AND (factura IS NULL OR factura="") AND numa='.$dblocaliza);
		if ( $marcados > 0 && $sale == 'N'){
			$parcial = "S"; 
		}

		// Revisa si tiene valores en custodia 
		if(	$parcial == "S") {
			$custodia = $this->datasis->dameval("SELECT coalesce(sum(tota),0) FROM hcon WHERE codigoa='DEG' AND marca='S' AND numa=".$dblocaliza);
		}else{ 
			$custodia = $this->datasis->dameval("SELECT coalesce(sum(tota),0) FROM hcon WHERE codigoa='DEG' AND numa=".$dblocaliza);
		}
		if ( $custodia <> 0  ) {
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Tiene valores en custodia pendientes por entregar',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		IF ($asumeigtf=='S'){
			$mSQL  = 'SELECT SUM(tota) FROM hcon WHERE (factura="" OR factura IS NULL) AND codigoa<>"IGTF" AND numa='.$dblocaliza;
			$mSQLd = 'SELECT SUM(tota) FROM hcon WHERE (factura="" OR factura IS NULL) AND codigoa<>"ABO" AND codigoa<>"IGTF" AND numa='.$dblocaliza;
		}else{
			$mSQL  = 'SELECT SUM(tota) FROM hcon WHERE (factura="" OR factura IS NULL) AND numa='.$dblocaliza;
			$mSQLd = 'SELECT SUM(tota) FROM hcon WHERE (factura="" OR factura IS NULL) AND codigoa<>"ABO" AND codigoa<>"IGTF" AND numa='.$dblocaliza;
		}			

		if(	$parcial == "S") { 
			$mSQL  = 'SELECT SUM(tota) FROM hcon WHERE marca="S" AND (factura="" OR factura IS NULL) AND numa='.$dblocaliza;
			$mSQLd = 'SELECT SUM(tota) FROM hcon WHERE marca="S" AND (factura="" OR factura IS NULL) AND codigoa<>"ABO" AND numa='.$dblocaliza;
		}

		$saldo  = round($this->datasis->dameval($mSQL),2);
		$saldod = round($this->datasis->dameval($mSQLd),2);

		if ( $saldo < 0 ) { // Saldo a favor
			if(	$parcial == "N") {
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'Tiene saldo a favor, haga un reintegro por '.$saldo,
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
		} 

		if($nota=='N'){
			if ( $saldo > 0  ) { // Saldo deudor
				if ($credito == 'S'){
					// Revisa si tiene credito en el cliente pagador
					$mSQL  = "
					SELECT  SUM(monto*(tipo_doc IN ('FC','GI','ND'))) AS debe, 
							SUM(monto*(tipo_doc IN ('NC','AB','AN'))) AS haber,
							SUM(monto*(tipo_doc IN ('FC','GI','ND')))-
							SUM(monto*(tipo_doc IN ('NC','AB','AN'))) saldo
					FROM smov 
					WHERE cod_cli=${dbcliente}";
					$query = $this->db->query($mSQL);
					if ($query->num_rows() > 0){
						$row    = $query->row();
						$saldoa = $row->saldo;
						$limsal = round(($limite-$saldoa)/$tasa,2);
						if( $limsal < $saldod ){
							$falta = $saldod - $limsal;
							$rt=array(
								'status'  => 'B',
								'mensaje' => 'Limite de credito insuficiente, ('.$cliente.') Cargos: '.$saldod.' Limite:'.$limsal.' Faltan: '.$falta,
								'pk'      => null
							);
							echo json_encode($rt);
							return false;
						} 
					}else{
						$saldoa = 0;
					}
				}else{
					$rt=array(
						'status'  => 'B',
						'mensaje' => 'El cliente no tiene credito suficiente, ('.$cliente.') debe '.$saldo,
						'pk'      => null
					);
					echo json_encode($rt);
					return false;
				}
			}
		} else {
			$sale = 'S';
		}

		// Recalcula los precios segun los abonos
		$mSQL = '
		SELECT COUNT(*) 
		FROM hcon 
		WHERE (factura IS NULL OR factura="") AND 
			  codigoa="ABO" AND 
			  numa='.$dblocaliza;

		if(	$parcial == "S") 
			$mSQL .= ' AND marca="S" ';

		$hayabo = $this->datasis->dameval($mSQL);

		if ( $hayabo > 0 ){
			$mSQL = '
			SELECT 
				ROUND(SUM(totab*(codigoa IN ("ABO")))/SUM(tota*(codigoa IN ("ABO"))),4) factor, 
				SUM((tota) *(codigoa="ABO")) abono, 
				SUM((totab)*(codigoa="ABO")) abonob,
				SUM(tota   *(codigoa="ABO")) total, 
				SUM(totab  *(codigoa="ABO")) totalb,
				ABS(SUM(totab*(codigoa="ABO"))/SUM(totab*(codigoa="ABO"))) rela
			FROM hcon 
			WHERE codigoa<>"DIFC" AND (factura="" OR factura IS NULL) AND numa='.$dblocaliza;

			if(	$parcial == "S") { 
				$mSQL = '
				SELECT 
					ROUND(SUM(totab*(codigoa IN ("ABO")))/SUM(tota*(codigoa IN ("ABO"))),4) factor, 
					SUM((tota) *(codigoa="ABO")) abono, 
					SUM((totab)*(codigoa="ABO")) abonob,
					SUM(tota   *(codigoa="ABO")) total, 
					SUM(totab  *(codigoa="ABO")) totalb,
					ABS(SUM(totab*(codigoa="ABO"))/SUM(totab*(codigoa="ABO"))) rela
				FROM hcon 
				WHERE marca="S" AND (factura="" OR factura IS NULL) AND numa='.$dblocaliza;
			} 
			$totales  = $this->datasis->damereg($mSQL);

			//Cambio promedio de abono
			$cambioab = $totales['factor'];
			$prepaga  = round(abs($totales['abonob']),2);
			$acredito = round(($totales['total']+$totales['abono'])*$tasa,2);
			$montofac = $prepaga+$acredito;
			$factor   = $cambioab;

			// Ajusta hcon 
			if ( $parcial=='N' ){
				$mSQL = 'UPDATE hcon SET totab=tota*"'.$cambioab.'",ivab=iva*"'.$cambioab.'", dollar="'.$cambioab.'" WHERE (factura IS NULL OR factura="") AND codigoa NOT IN ("ABO") AND numa="'.$localiza.'"';
			}else {
				$mSQL = 'UPDATE hcon SET totab=tota*"'.$cambioab.'",ivab=iva*"'.$cambioab.'", dollar="'.$cambioab.'" WHERE (factura IS NULL OR factura="") AND marca="S" AND codigoa NOT IN ("ABO") AND numa="'.$localiza.'"';
			}
		} else {
			if ( $parcial=='N' ){
				$mSQL = 'UPDATE hcon SET totab=tota*"'.$tasa.'",ivab=iva*"'.$tasa.'", dollar="'.$tasa.'" WHERE (factura IS NULL OR factura="") AND codigoa NOT IN ("ABO") AND numa="'.$localiza.'"';
			}else {
				$mSQL = 'UPDATE hcon SET totab=tota*"'.$tasa.'",ivab=iva*"'.$tasa.'", dollar="'.$tasa.'" WHERE (factura IS NULL OR factura="") AND marca="S" AND codigoa NOT IN ("ABO") AND numa="'.$localiza.'"';
			}		
		}
		$this->db->query($mSQL);

		// Carga las NC
		$mSQL = '
			UPDATE hcon
			SET 
				atota  = COALESCE((SELECT SUM(a.tota)  FROM hcon a WHERE a.codigoa="NCRE" AND a.numa="'.$localiza.'" AND hcon.id=a.idrela),0),
				atotab = COALESCE((SELECT SUM(b.totab) FROM hcon b WHERE b.codigoa="NCRE" AND b.numa="'.$localiza.'" AND hcon.id=b.idrela),0)
			WHERE hcon.factura IS NULL AND hcon.numa="'.$localiza.'"';
		$this->db->query($mSQL);

		if ( $parcial=='N' ){
			$mSQL = 'SELECT SUM(a.tota) tota, SUM(totab) totab FROM hcon a WHERE a.codigoa="DIFC" AND (factura IS NULL OR factura="") AND a.numa="'.$localiza.'" ';
		}else {
			$mSQL = 'SELECT SUM(a.tota) tota, SUM(totab) totab FROM hcon a WHERE a.codigoa="DIFC" AND (factura IS NULL OR factura="") AND marca="S" AND a.numa="'.$localiza.'" ';
		}		
		$difc = $this->datasis->damereg($mSQL);
		

		if(!empty($difc)){
			if ($difc['tota'] <> ''){
				$mSQL = '
					UPDATE hcon
					SET atota = atota+'.$difc['tota'].', atotab = atotab+'.$difc['totab'].'
					WHERE (factura IS NULL OR factura="") AND numa="'.$localiza.'"
						AND codigoa NOT IN ("NCRE","ABO","DIFC","IGTF","REI","PROP")
					LIMIT 1';
				$this->db->query($mSQL);
			}
		}
		// Rechequea decimales

		// Genera NE
		$num_fac = $this->csnte($hresid, $parcial, $anom);

		// Si deja la habitacion
		if($sale == 'S'){
			$data = array();
			$data['num_fac']  = $num_fac;
			$data['checkout'] = $this->datasis->dameval('SELECT CURDATE()'); 
			$data['cajero']   = $this->secu->getcajero(); 
			$data['fturno']   = $this->datasis->dameval('SELECT CURDATE()');
			$this->db->where('localiza', $localiza );
			$this->db->update('hres',$data);
			$this->db->query("UPDATE habi SET ocupada='N', estado='S' WHERE habit='".$mHABIT."'");
		}

		// Marca hcon con la NC
		if ( $parcial=='N' )
			$this->db->query('UPDATE hcon SET factura="'.$num_fac.'" WHERE (factura IS NULL OR factura="") AND numa="'.$localiza.'"');
		else {
			// Si le queda saldo a favor lo trata
			if ( $saldo < 0 ) { 
				$mSQL = 'SELECT SUM(totab) FROM hcon WHERE marca="S" AND factura IS NULL AND numa='.$dblocaliza;
				$saldob = round($this->datasis->dameval($mSQL),2);
				$referen = 'INTERNO';

				// Anula la diferencia
				$data = array();
				$data['numa']    = $localiza;
				$data['codigoa'] = 'ABO';
				$data['desca']   = 'AJUSTE POR FACTURA PARCIAL';
				$data['tota']     = -$saldo;
				$data['totab']    = -$saldob;
				$data['fecha']    = date('Y-m-d');
				$data['refe']     = $referen;
				$data['iva']      = 0;
				$data['dollar']   = round($saldob/$saldo);
				$data['precio']  = '';
				$data['cajero']  = $this->secu->getcajero();
				$data['habit']   = $mHABIT;
				$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
				$data['fijo']    = 'N';
				$data['imptur']  = 0;
				$data['fturno']  = date('Y-m-d');
				$data['transac'] = '';
				$data['marca']   = 'S';
				$data['usuario'] = $this->session->userdata('usuario');
				$this->db->insert('hcon', $data);

				// Carga el nuevo
				$data = array();
				$data['numa']     = $localiza;
				$data['codigoa']  = 'ABO';
				$data['desca']    = 'ABONO SALDO FACTURA PARCIAL ';
				$data['tota']     = $saldo;
				$data['totab']    = $saldob;
				$data['fecha']    = date('Y-m-d');
				$data['refe']     = $referen;
				$data['iva']      = 0;
				$data['dollar']   = round($saldob/$saldo);
				$data['precio']   = '';
				$data['cajero']   = $this->secu->getcajero();
				$data['habit']    = $mHABIT;
				$data['hora']     = $this->datasis->dameval('SELECT CURTIME()'); 
				$data['fijo']     = 'N';
				$data['imptur']   = 0;
				$data['fturno']   = date('Y-m-d');
				$data['transac']  = '';
				$data['marca']   = 'N';
				$data['usuario'] = $this->session->userdata('usuario');
				$this->db->insert('hcon', $data);
				
			} elseif ( $saldo > 0 ){
				if ( $hayabo > 0 ){
					$mSQL = 'SELECT SUM(totab) FROM hcon WHERE marca="S" AND factura IS NULL AND numa='.$dblocaliza;
					$saldob = round($this->datasis->dameval($mSQL),2);
					$referen = 'INTERNO';
	
					// Anula la diferencia
					$data = array();
					$data['numa']    = $localiza;
					$data['codigoa'] = 'DIFC';
					$data['desca']   = 'AJUSTE POR FACTURA PARCIAL';
					$data['tota']     = $saldo;
					$data['totab']    = $saldob;
					$data['fecha']    = date('Y-m-d');
					$data['refe']     = $referen;
					$data['iva']      = 0;
					$data['dollar']   = round($saldob/$saldo);
					$data['precio']   = '';
					$data['cajero']   = $this->secu->getcajero();
					$data['habit']    = $mHABIT;
					$data['hora']     = $this->datasis->dameval('SELECT CURTIME()'); 
					$data['fijo']     = 'N';
					$data['imptur']   = 0;
					$data['fturno']   = date('Y-m-d');
					$data['transac']  = '';
					$data['marca']    = 'S';
					$data['usuario']  = $this->session->userdata('usuario');
					$this->db->insert('hcon', $data);
	
					// Carga el nuevo
					$data = array();
					$data['numa']     = $localiza;
					$data['codigoa']  = 'DIFC';
					$data['desca']    = 'ABONO SALDO FACTURA PARCIAL ';
					$data['tota']     = -$saldo;
					$data['totab']    = -$saldob;
					$data['fecha']    = date('Y-m-d');
					$data['refe']     = $referen;
					$data['iva']      = 0;
					$data['dollar']   = round($saldob/$saldo);
					$data['precio']   = '';
					$data['cajero']   = $this->secu->getcajero();
					$data['habit']    = $mHABIT;
					$data['hora']     = $this->datasis->dameval('SELECT CURTIME()'); 
					$data['fijo']     = 'N';
					$data['imptur']   = 0;
					$data['fturno']   = date('Y-m-d');
					$data['transac']  = '';
					$data['marca']   = 'N';
					$data['usuario'] = $this->session->userdata('usuario');
					$this->db->insert('hcon', $data);
				}
			}
			$this->db->query('UPDATE hcon SET factura="'.$num_fac.'" WHERE (factura IS NULL OR factura="") AND marca="S" AND numa="'.$localiza.'"');
		}
		$snteid = $this->datasis->dameval('SELECT id FROM snte WHERE numero="'.$num_fac.'"');

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Cuenta convertida a Nota de Consumo',
			'snte'    => $snteid,
			'pk'      => null
		);
		echo json_encode($rt);
		return false;
	}

	//******************************************************************
	// Pasar cuenta a SNTE
	function csnte( $id = 0, $parcial, $anom ){
		$mSQL       = 'SELECT * FROM hres WHERE id='.$this->db->escape($id);
		$hres       = $this->datasis->damereg($mSQL);
		$localiza   = $hres['localiza']; 
		$cod_cli    = $hres['cliente'];
		$observa    = 'TRANSFERENCIA DE HOTEL CUENTA '.$localiza;
		$dbobserva  =  $this->db->escape($observa);

		// Pasa SNTE
		$numero  = $this->datasis->fprox_numero('nsnte');
		$transac = $this->datasis->fprox_numero('ntransa');
		$alma    = $this->secu->getalmacen();
		if (empty($alma)) $alma = '0001';

		// Revisa si tiene cliente pagador
		if ( !empty($hres['cod_cli']) && $anom=='C'){
			$mSQL   = "
			INSERT INTO snte (numero, fecha, vende, cod_cli,almacen,nombre, dir_cli, orden, observa, stotal, impuesto, gtotal, cajero, tipo, peso, estampa, usuario, hora, transac, parcial, stotald, gtotald, impuestod, dolarcambio)
			SELECT '${numero}' numero, curdate() fecha, '01' vende, b.cliente cod_cli, '${alma}' almacen, b.nombre, dire1 dir_cli, 
				a.habit orden, CONCAT(${dbobserva}, COALESCE(observa1,'')) observa, a.montop stotal, 0 impuesto, 0 gtotal, a.cajero, 'E' tipo, 0 peso, 
				curdate() estampa, '".$this->secu->usuario()."' usuario, curtime() hora,  '${transac}' transac, '${parcial}' parcial,
				0 stotald, 0 gtotald, 0 impuestod, 0 dolarcambio  
			FROM hres a 
			JOIN scli b ON a.cod_cli = b.cliente
			WHERE a.id=".$this->db->escape($id);
		} else {
			$mSQL   = "
			INSERT INTO snte (numero, fecha, vende, cod_cli,almacen,nombre, dir_cli, orden, observa, stotal, impuesto, gtotal, cajero, tipo, peso, estampa, usuario, hora, transac, parcial, stotald, gtotald, impuestod, dolarcambio)
			SELECT '${numero}' numero, curdate() fecha, '01' vende, a.cliente cod_cli, '${alma}' almacen, b.nombre, dire1 dir_cli, 
				a.habit orden, CONCAT(${dbobserva}, COALESCE(observa1,'')) observa, a.montop stotal, 0 impuesto, 0 gtotal, a.cajero, 'E' tipo, 0 peso, 
				curdate() estampa, '".$this->secu->usuario()."' usuario, curtime() hora,  '${transac}' transac, '${parcial}' parcial,
				0 stotald, 0 gtotald, 0 impuestod, 0 dolarcambio  
			FROM hres a 
			JOIN scli b ON a.cliente = b.cliente
			WHERE a.id=".$this->db->escape($id);
		}
		$this->db->query($mSQL);

		// Pasa ITSNTE
		$mSQL = "
		INSERT INTO itsnte ( numero, codigo, desca, cana, precio, importe, preciod, imported, iva, mostrado, mostradod, hcon )
		SELECT '${numero}' numero, 
			IF( a.codigoa='HABI', 
				CONCAT('HAB_',f.codigo), 
				IF( a.codigoa='DESY', COALESCE(b.codigo,'DESY') , b.codigo)
			) codigoa, 
			IF( a.codigoa='HABI', 
				CONCAT(a.desca,'  POR ',COUNT(*),' NOCHES'), 
				CONCAT( a.habit,' ',a.desca,' DIA ', a.fecha )
			) desca, 
			1 cana, 
			round(SUM(a.totab+a.atotab)*100/(100+b.iva),2) precio, 
			round(SUM(a.totab+a.atotab)*100/(100+b.iva),2) importe,
			round(SUM(a.tota +a.atota )*100/(100+b.iva),2) preciod, 
			round(SUM(a.tota +a.atota )*100/(100+b.iva),2) imported,
			b.iva, 
			round(SUM(a.totab+a.atotab),2) mostrado, 
			round(SUM(a.tota +a.atota ),2) mostradod,
			a.id hcon
		FROM hcon a 
		JOIN habi d ON a.habit = d.habit
		JOIN hres e ON a.numa=e.localiza
		JOIN prec f ON e.tarifa = f.codigo  AND e.lista=f.lista
		LEFT JOIN sinv b ON b.codigo = IF( a.codigoa='HABI',CONCAT('HAB_',f.codigo),a.codigoa)
		JOIN hgas c ON a.codigoa = c.cod_gas
		";
		
		if($parcial == 'S'){
			$mSQL .= "
			WHERE (a.factura IS NULL OR a.factura='') AND 
					c.cargo='S' AND a.marca='S'       AND 
					a.codigoa NOT IN ('NCRE','DIFC')  AND 
					a.totab+a.atotab>0                AND 
					codigoa<>'IGTF'                   AND 
					a.numa =".$this->db->escape($localiza);
		}else{
			$mSQL .= "
			WHERE  (a.factura IS NULL OR a.factura='') AND 
					c.cargo='S'  AND 
					a.codigoa NOT IN ('NCRE','DIFC') AND 
					a.totab+a.atotab>0 AND 
					codigoa<>'IGTF' AND 
					a.numa =".$this->db->escape($localiza);
			
		}
		$mSQL .= " 
			GROUP BY IF( a.codigoa='HABI', 
				CONCAT('HAB_',f.codigo), 
				IF( a.codigoa='DESY', COALESCE(e.codesa,b.codigo) , b.codigo)
			),  a.habit
		"; 		

		$this->db->query($mSQL);

		// Totaliza SNTE
		$mSQL = "
		SELECT 
		sum(a.importe) stotal, 
		round(sum(a.importe*(100+a.iva)/100),2) gtotal, 
		round(sum(a.importe*(100+a.iva)/100),2) - sum(a.importe) impuesto,
		sum(a.imported) stotald, 
		round(sum(a.imported*(100+a.iva)/100),2) gtotald, 
		round(sum(a.imported*(100+a.iva)/100),2) - sum(a.imported) impuestod
		FROM itsnte a 
		WHERE a.numero = ".$this->db->escape($numero);
		$row = $this->datasis->damereg($mSQL);

		$this->db->where('numero',$numero);
		$data = array();
		$data['stotal']      = $row['stotal'];
		$data['impuesto']    = $row['impuesto'];
		$data['gtotal']      = $row['gtotal'];
		$data['stotald']     = $row['stotald'];
		$data['impuestod']   = $row['impuestod'];
		$data['gtotald']     = $row['gtotald'];
		if ( $row['gtotald'] == 0)
			$data['dolarcambio'] = 1;
		else
			$data['dolarcambio'] = round($row['gtotal']/$row['gtotald'],4);
		
		$data['localiza']    = $localiza;
		
		$this->db->update( 'snte', $data );

		return $numero;
	}

	//******************************************************************
	// Aplica NCRE
	function cargancre($localiza){
		// Aplica las Notas de Credito
		$mSQL ='
		SELECT b.id FROM hcon a
		JOIN hcon b ON a.numa=b.numa AND a.idrela=b.id
		WHERE a.codigoa="NCRE" AND a.numa="'.$localiza.'"';
		$afectadas = $this->datasis->dameareg($mSQL);
		if (!empty($afectadas)){
			foreach( $afectadas AS $afe){
				$tota = $this->datasis->dameval('SELECT SUM(tota) FROM hcon WHERE idrela='.$afe['id']);
				$this->db->query('UPDATE hcon SET atota='.$tota.' WHERE id='.$afe['id']);
				$tota = $this->datasis->dameval('SELECT SUM(totab) FROM hcon WHERE idrela='.$afe['id']);
				$this->db->query('UPDATE hcon SET atotab='.$tota.' WHERE id='.$afe['id']);
			}
		}
		// Aplica los ajustes
		$mSQL ='
		SELECT SUM(-1*tota) tota, SUM(-1*totab) totab FROM hcon 
		WHERE codigoa="DIFC" AND numa="'.$localiza.'"';
		$afe = $this->datasis->damereg($mSQL);
		if (!empty($afe['tota'])){
			// Se lo aplica al mayor
			$cual=$this->datasis->dameval('SELECT a.id FROM hcon a JOIN hgas b ON a.codigoa=cod_gas WHERE b.cargo="S" AND a.numa="'.$localiza.'" ORDER BY (a.tota+a.atota) DESC');
			$this->db->query('UPDATE hcon SET atota=atota+'.$afe['tota'].', atotab=atotab+'.$afe['totab'].' WHERE id='.$cual);
		}
	}

	//******************************************************************
	// Reversar Consumo de restaurante
	function reversfac($snteid){
		$snte   = $this->datasis->damereg('SELECT * FROM snte WHERE id='.$snteid);
		$numero = $snte['prefac'];
		$nsnte  = $snte['numero'];
		// Busca si esta en el respaldo
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM sfach WHERE numero="'.$numero.'"');
		if ($hay > 0){
			// Elimina de snte
			$this->db->query("DELETE FROM itsnte WHERE numero='${nsnte}'");
			$this->db->query("UPDATE  snte SET tipo='A', stotal=0, impuesto=0, gtotal=0, stotald=0, impuestod=0, gtotald=0   WHERE numero='${nsnte}'");
			// Elimina la cuenta de hcon
			$this->db->query("DELETE FROM hcon WHERE refe='${nsnte}'");
			// Inserta en sfac
			$campos   = 'tipo_doc,numero,fecha,vence,vd,cod_cli,sclisucu,rifci,nombre,direc,dire1,orden,referen,iva,inicial,totals,totalg,status,observa,observ1,devolu,cajero,almacen,peso,factura,pedido,usuario,estampa,hora,transac,nfiscal,zona,ciudad,comision,pagada,sepago,dias,fpago,comical,exento,tasa,reducida,sobretasa,montasa,monredu,monadic,notcred,fentrega,fpagom,fdespacha,udespacha,numarma,maqfiscal,dmaqfiscal,nromanual,fmanual,reiva,creiva,freiva,ereiva,vexenta,id,certificado,maestra,entregado,comiadi,upago,manual,reparto,embalada,fembalada,rcobro,descuento,descu1,descu2,descu3,pagacon,basecomi,repcob,bultos,entregable,spre,prepara,imprepa,mandatario,totalcana,renglones,reduiva,rebamonto,fprepa,fimpre,servicio,estado,llevar,tipo,cubierto,cuentas,guia,unidades,envmail,tipofac,snteu,comidoc,ivad,iniciald,totalsd,totalgd,comicald,exentod,tasad,reducidad,sobretasad,montasad,monredud,monadicd,reivad,comiadid,pagacond,basecomid,dolarcambio,fprevisada,moneda,cambio,dolar,zonares,bloquea';
			$this->db->query("INSERT INTO sfac (${campos}) SELECT ${campos} FROM sfach WHERE numero='${numero}'");
			$campos = 'tipoa,numa,codigoa,desca,cana,preca,tota,iva,fecha,vendedor,costo,ultimo,pos,pvp,comision,cajero,mostrado,usuario,estampa,hora,transac,despacha,flote,precio4,detalle,fdespacha,udespacha,id,combo,descuento,descu,lote,bonifica,id_sfac,recurso,upago,contrato,cuenta,servicio,barra,comanda,precad,totad,costod,ultimod,pvpd,mostradod,precio4d,dolarcambio';
			$this->db->query("INSERT INTO sitems (${campos}) SELECT ${campos} FROM sitemsh WHERE numa='${numero}'");
			// Elimina del respaldo
			$this->db->query("DELETE FROM sitemsh WHERE numa  ='${numero}'");
			$this->db->query("DELETE FROM sfach   WHERE numero='${numero}'");
			echo 'Cuenta reversada ';
		} else {
			echo 'Cuenta no respaldada ';
			return;
		}
	}

	//******************************************************************
	// Reversar Checkout
	function nocheckout($hresid){
		// Revisa si tiene checkout
		$checkout = $this->datasis->dameval("SELECT checkout+0 FROM hres WHERE id='".$hresid."' ");
		if ( $checkout == 0 ) {
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Este huesped no ha salido',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$hres       = $this->datasis->damereg("SELECT * FROM hres WHERE id='".$hresid."' ");
		$localiza   = $hres['localiza'];
		$mHABIT     = $hres['habit'];
		$dblocaliza = $this->db->escape($localiza);

		$snte       = $this->datasis->damereg('SELECT * FROM snte WHERE numero="'.$hres['num_fac'].'"');
		$numsnte    = $snte['numero'];
		$dbnumsnte  = $this->db->escape($snte['numero']);

		// Revisa si la habitacion esta desocupada
		$ocupa = $this->datasis->dameval('SELECT ocupada FROM habi WHERE habit="'.$hres['habit'].'"');
		if ( $ocupa == 'S' ) {
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'La habitacion esta ocupada ',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		// Revisa si devolvieron la factura
		$anula = $this->datasis->dameval('SELECT count(*) FROM sfac WHERE tipo_doc="F" AND numero="'.$snte['factura'].'"');
		if ($anula==1){
			$anula = $this->datasis->dameval('SELECT count(*) FROM sfac WHERE tipo_doc="D" AND factura="'.$snte['factura'].'"');
			if ($anula==0){
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'Debe anular o devolver la factura ',
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
		}

		// Anula la Nota de Entrega
		$this->db->query('UPDATE        snte SET tipo="A", localiza="" WHERE numero='.$dbnumsnte);
		$this->db->query('DELETE FROM itsnte WHERE numero='.$dbnumsnte);

		// Revierte hres
		$this->db->query('UPDATE hres SET checkout="0000-00-00", num_fac=NULL WHERE id='.$hresid);

		// Quita la factura de hcon
		if ( empty($numsnte) )
			$this->db->query('UPDATE hcon SET factura=NULL WHERE numa='.$dblocaliza);
		else
			$this->db->query('UPDATE hcon SET factura=NULL WHERE factura='.$dbnumsnte.' AND numa='.$dblocaliza);

		// Ocupa la habitacion
		$this->db->query('UPDATE habi SET ocupada="S", estado="S" WHERE habit="'.$hres['habit'].'"');
		
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Check out revertido',
			'pk'      => null
		);
		echo json_encode($rt);
		return false;
	}


	//******************************************************************
	//  Crea Anticipo pagos y abonos a cuenta
	function anticipo(){
		$tipo        = $this->input->post('tipo');  // Deposito o Efectivo
		$localiza    = $this->input->post('localiza');
		$dblocaliza  = $this->db->escape($localiza);
	
		$referen     = $this->input->post('referen');
		$fecha       = $this->input->post('fecha');
		$montod      = floatval($this->input->post('montod'));
		$montob      = floatval($this->input->post('montob'));
		$tarjeta     = $this->input->post('tarjeta');
		$igtfb       = 0;
		$igtfd       = 0;
		$asumeigtf   = $this->datasis->traevalor('ASUMEIGTF','ASUME LA EMPRESA EL PAGO DE IGTF S/N');

		// Ajusta el tipo segun la forma de pago
		$sfpa = $this->datasis->damereg('SELECT * FROM tarjeta WHERE tipo="'.$tarjeta.'"');
		if ($sfpa['dbanco'] == 'S') $tipo = 'D';

		if ( $tipo == 'E'){
			$cuenta = '';
			$banco  = $this->input->post('banco');
		} else {
			$cuenta = $this->input->post('cuenta');
			$banco  = $this->input->post('cuenta');
		}

		// Revisa si existe el hgas
		$this->db->query('INSERT IGNORE INTO hgas (cod_gas,	descrip, aplica, cargo) VALUE ("IGTF","PERCEPCION DE IGTF","N","S")');

		// Utiliza cuenta ciudad
		$codcli = $this->creacliciu();
		$hres   = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);

		if( $montod <= 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El monto debe ser mayor que 0',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		if( $montob == 0 ){
			$montob = $montod*$this->datasis->tasafechaeu(substr(human_to_dbdate($fecha),0,10),'oficial');
		}

		if ( $tipo == 'E' ){ //Efectivo
			if( $this->datasis->dameval('SELECT COUNT(*) FROM tarjeta WHERE tipo='.$this->db->escape($tarjeta)) == 0 ){
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'La forma de pago no existe',
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
			
			$hay = $this->datasis->dameval('SELECT COUNT(*) FROM tarjeta WHERE nombre LIKE "%EFECTIVO%"  AND tipo="'.$tarjeta.'"');
			if ( $hay == 0){
				if( $this->datasis->dameval('SELECT COUNT(*) FROM tban WHERE cod_banc='.$this->db->escape($banco)) == 0 ){
					$rt=array(
						'status'  => 'B',
						'mensaje' => 'Falta el banco ',
						'pk'      => null
					);
					echo json_encode($rt);
					return false;
				}
			}
			// Revisa si aplica IGTF
			$percep = $this->datasis->dameval('SELECT percepcion FROM tarjeta WHERE efectivo= "S"  AND tipo="'.$tarjeta.'"');
			if ( $percep > 0){
				$igtfb = round($montob-$montob*100/(100+$percep),2);
				$igtfd = round($montod-$montod*100/(100+$percep),2);
			}
		} else {
			if( $this->datasis->dameval('SELECT COUNT(*) FROM banc WHERE codbanc='.$this->db->escape($cuenta)) == 0 ){
				$rt=array(
					'status'  => 'B',
					'mensaje' => 'Falta la cuenta a la cual deposita o transfiere',
					'pk'      => null
				);
				echo json_encode($rt);
				return false;
			}
		}

		// Fin de las validaciones
		if( $montod <= 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El monto debe ser mayor que 0',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		// Guarda en smov
		$numero   = 'H'.$this->datasis->fprox_numero('nchan',-1);
		$transac  = $this->datasis->fprox_numero('ntransa');
		$ningreso = $this->datasis->fprox_numero('ningreso');

		$usuario  = $this->secu->usuario();
		$estampa  = $this->datasis->dameval('SELECT CURDATE()'); 
		$hora     = $this->datasis->dameval('SELECT CURTIME()'); 
		$nombre   = $hres['nombre'].' '.$hres['apellido'];

		$data = array();
		$data['cod_cli']   = $codcli;
		$data['nombre']    = $nombre;
		$data['dire1']     = '';
		$data['dire2']     = '';
		$data['tipo_doc']  = 'AN';
		$data['numero']    = $numero;
		$data['fecha']     = human_to_dbdate($fecha);
		$data['monto']     = $montob;
		$data['montod']    = $montod;

		if($asumeigtf != 'S'){
			$data['monto']  -= $igtfb;
			$data['montod'] -= $igtfd;
		}
		
		$data['impuesto']  = 0;
		$data['abonos']    = 0;
		$data['abonosd']   = 0;
		
		$data['vence']     = human_to_dbdate($fecha);
		$data['tipo_ref']  = '';
		$data['num_ref']   = '';
		$data['observa1']  = 'HOTEL LOCALIZADOR '.$localiza;
		$data['observa2']  = '';
		$data['servicio']  = 0;
		$data['banco']     = $banco;
		$data['tipo_op']   = '';
		$data['fecha_op']  = human_to_dbdate($fecha);
		$data['num_op']    = $referen;
		$data['ppago']     = 0;
		$data['reten']     = 0;
		$data['usuario']   = $usuario;
		$data['estampa']   = $estampa; 
		$data['hora']      = $hora; 
		$data['transac']   = $transac;
		$data['sucursal']  = '';
		$data['ningreso']  = $ningreso;
		$data['reduiva']   = 0;
		$data['rebamonto'] = 0;
		$data['localiza']  = $localiza;
		$this->db->insert('smov', $data);

		$moneda = $this->datasis->dameval('SELECT moneda FROM tarjeta WHERE tipo="'.$tarjeta.'"');

		// Guarda en SFPA
		$data = array();
		$data['tipo_doc']  = 'AN';
		$data['numero']    = $numero;
		$data['tipo']      = $tarjeta;
		$data['montod']    = $montod;
		$data['monto']     = $montob;
		if ($montod <> 0)
			$data['dolarcambio'] = round($montob/$montod,2);
			
		//if( $igtfb > 0){  // $asumeigtf != 'S'
		//	$data['montod']  -= $igtfd;;
		//	$data['monto']   -= $igtfb;;
		//}

		$data['num_ref']   = $referen;
		$data['clave']     = '';
		$data['fecha']     = human_to_dbdate($fecha);
		$data['banco']     = $banco;
		$data['f_factura'] = human_to_dbdate($fecha);
		$data['cod_cli']   = $codcli;
		$data['vendedor']  = $this->secu->getvendedor();
		$data['cobrador']  = $this->secu->getcajero();
		$data['cobro']     = human_to_dbdate($fecha);
		$data['moneda']    = $moneda;
		$data['transac']   = $transac;
		$data['usuario']   = $usuario;
		$data['estampa']   = $estampa;
		$data['hora']      = $hora; 
		$data['igtf']      = $igtfb;
		$this->db->insert('sfpa', $data);

		if( $igtfb > 0){  // $asumeigtf != 'S'
			$data['tipo']    = 'PI';
			$data['montod']  = -$igtfd;
			$data['monto']   = -$igtfb;
			$data['banco']   = '';
			$data['moneda']  = 'VES';
			$data['igtf']    = 0;
			$this->db->insert('sfpa', $data);

			if ($asumeigtf == 'S'){
				$data['tipo']    = 'TX';
				$data['montod']  = $igtfd;
				$data['monto']   = $igtfb;
				$data['banco']   = '';
				$data['moneda']  = 'VES';
				$data['igtf']    = 0;
				$this->db->insert('sfpa', $data);
			}
		}

		// Guarda en HCON
		$data = array();
		$data['numa']    = $localiza;
		$data['codigoa'] = 'ABO';
		$data['desca']   = 'ABONO A CUENTA '.$numero;
		$data['tota']    = -($montod);
		$data['totab']   = -($montob);
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $referen;
		$data['iva']     = 0;
		$data['dollar']  = round($montob/$montod,2);
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $hora; 
		$data['usuario'] = $usuario;
		$data['fijo']    = 'N';
		$data['imptur']  = 0;
		$data['fturno']  = human_to_dbdate($fecha);
		$data['transac'] = $transac;
		$this->db->insert('hcon', $data);
		$pk = $this->db->insert_id();

		$dbcodbanc = $this->db->escape($banco);
		if ( $tipo == 'D'){
			// Crea en bmov el movimiento
			$sql  = 'SELECT tbanco,moneda,banco,saldo,depto,numcuent FROM banc WHERE codbanc='.$dbcodbanc;
			$fila = $this->datasis->damerow($sql);

			$ffecha = human_to_dbdate($fecha);
			$itdbdata=array();
			$itdbdata['codbanc']  = $banco;
			$itdbdata['moneda']   = $fila['moneda'];
			$itdbdata['numcuent'] = $fila['numcuent'];
			$itdbdata['banco']    = $fila['banco'];
			$itdbdata['saldo']    = $ffecha;
			$itdbdata['tipo_op']  = 'NC';
			$itdbdata['numero']   = $referen;
			$itdbdata['fecha']    = $ffecha;
			$itdbdata['clipro']   = 'C';
			$itdbdata['codcp']    = $codcli;
			$itdbdata['nombre']   = $nombre;
			$itdbdata['monto']    = $montob;
			$itdbdata['bruto']    = $montob;
			$itdbdata['montod']   = $montod;
			$itdbdata['concepto'] = 'ANTICIPO HOTEL LOC.'.$localiza;
			$itdbdata['concep2']  = '';
			$itdbdata['status']   = 'P';
			$itdbdata['liable']   = 'S';
			
			$itdbdata['transac']   = $transac;
			$itdbdata['usuario']   = $usuario;
			$itdbdata['estampa']   = $estampa;
			$itdbdata['hora']      = $hora; 

			$itdbdata['negreso']  = '';
			$itdbdata['anulado']  = 'N';
			$mSQL = $this->db->insert_string('bmov', $itdbdata);
			$ban=$this->db->query($mSQL);
			//if($ban==false){ memowrite($mSQL,'hres'); }

			$ffecha = str_replace( '-', '', $ffecha );
			$this->datasis->actusal($banco, $ffecha, $montob);
		}

		if( $igtfb > 0 ){
/*
			$numero   = 'H'.$this->datasis->fprox_numero('nchan',-1);
			$transac  = $this->datasis->fprox_numero('ntransa');
			$ningreso = $this->datasis->fprox_numero('ningreso');
			$nombre   = $hres['nombre'].' '.$hres['apellido'];

			$data = array();
			$data['cod_cli']   = $codcli;
			$data['nombre']    = $nombre;
			$data['dire1']     = '';
			$data['dire2']     = '';
			$data['tipo_doc']  = 'ND';
			$data['numero']    = $numero;
			$data['fecha']     = human_to_dbdate($fecha);
			$data['monto']     = $igtfb;
			$data['montod']    = $igtfd;
			$data['impuesto']  = 0;
			$data['abonos']    = $igtfb;
			$data['abonosd']   = $igtfd;
			$data['vence']     = human_to_dbdate($fecha);
			$data['tipo_ref']  = '';
			$data['num_ref']   = '';
			$data['observa1']  = 'HOTEL LOCALIZADOR '.$localiza;
			$data['observa2']  = '';
			$data['servicio']  = 0;
			$data['banco']     = $cuenta;
			$data['tipo_op']   = '';
			$data['fecha_op']  = human_to_dbdate($fecha);
			$data['num_op']    = $referen;
			$data['ppago']     = 0;
			$data['reten']     = 0;
			$data['usuario']   = $usuario;
			$data['estampa']   = $estampa;
			$data['hora']      = $hora;
			$data['transac']   = $transac;
			$data['sucursal']  = '';
			$data['ningreso']  = $ningreso;
			$data['reduiva']   = 0;
			$data['rebamonto'] = 0;
			$data['localiza']  = $localiza;
			$this->db->insert('smov', $data);
*/

			$data = array();
			$data['numa']    = $localiza;
			$data['codigoa'] = 'IGTF';
			$data['desca']   = 'PERCEPCION IGTF '.$numero;
			$data['tota']    = $igtfd;
			$data['totab']   = $igtfb;
			$data['fecha']   = human_to_dbdate($fecha);
			$data['refe']    = $referen;
			$data['iva']     = 0;
			$data['dollar']  = round($montob/$montod,2);
			$data['precio']  = '';
			$data['cajero']  = $this->secu->getcajero();
			$data['habit']   = $hres['habit'];
			$data['hora']    = $hora; 
			$data['usuario'] = $usuario;
			$data['fijo']    = 'N';
			$data['imptur']  = 0;
			$data['fturno']  = human_to_dbdate($fecha);
			$data['transac'] = $transac;
			$this->db->insert('hcon', $data);

			//Llena pigtf
			$numigtf = $this->datasis->fprox_numero('nigtf');

			$data=array();
			$data['numero']   	= $numigtf;
			$data['fecha']    	= human_to_dbdate($fecha);
			$data['tipo_doc'] 	= 'AN';
			$data['no_doc']   	= $numero;
			$data['cod_cli']  	= $codcli;
			$data['base_imp']  	= $montob-$igtfb;
			$data['tasa']     	= $percep;
			$data['percepcion'] = $igtfb;
			$data['transac']   	= $transac;
			$this->db->insert('pigtf', $data);

			// Genera la cxp
			$xnumero = 'P'.$this->datasis->fprox_numero('npigtf',-1);
			$fechadb = substr(human_to_dbdate($fecha),0,10);
			$data=array();
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $xnumero;
			$data['cod_prv']  = 'PIGTF';
			$data['nombre']   = 'IGTF PERCIBIDO POR ENTERAR';
			$data['fecha']    = $fechadb;
			$data['monto']    = $igtfb;
			$data['impuesto'] = 0;
			$data['vence']    = date('Ymd',mktime(0, 0, 0, substr($fechadb,5,2)+1, 3, substr($fechadb,0,4)));
			$data['observa1'] = 'PIGTF VTAS M.E, FC '.$numero; 
			$data['tipo_op']  = '';
			$data['reten']    = 0 ;
			$data['ppago']    = 0 ;
			$data['control']  = '';
			$data['cambio']   = 0 ;
			$data['mora']     = 0 ;
			$data['abonos']   = 0 ;
			$data['transac']  = $transac;
			$data['usuario']  = $usuario;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$this->db->insert('sprm', $data);
		}

		// Si es reservacion garantiza la Habitacion
		$this->db->query('UPDATE hres SET confirma="S" WHERE localiza="'.$localiza.'"');
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Pago Guardado',
			'pk'      => $pk
		);
		echo json_encode($rt);
	}


	//******************************************************************
	//  Registra Garantia
	function garantia(){
		$localiza   = $this->input->post('localiza');
		$dblocaliza = $this->db->escape($localiza);
		
		$referen = $this->input->post('referen');
		$fecha   = $this->input->post('fecha');
		$montod  = floatval($this->input->post('montod'));
		$montob  = floatval($this->input->post('montob'));
		
		$hres = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);

		if( $montod <= 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El monto debe ser mayor que 0',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}
		
		// Fin de las validaciones
		if( $montob == 0 ){
			$montob = $montod*$this->datasis->tasafechaeu(substr(human_to_dbdate($fecha),0,10),'oficial');
		}
		
		// Revisa si existe el hgas
		$this->db->query('INSERT IGNORE INTO hgas (cod_gas,	descrip, aplica, cargo) VALUE ("DEG","DEPOSITO EN GARANTIA","N","N")');
		$numero = $this->datasis->fprox_numero('ndepg');

		// Guarda en HCON
		$data = array();
		$data['numa']    = $localiza;
		$data['codigoa'] = 'DEG';
		$data['desca']   = 'DEPOSITO EN CUSTODIA '.$referen;
		$data['tota']    = -$montod;
		$data['totab']   = -$montob;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $numero;
		$data['iva']     = 0;
		$data['dollar']  = round($montob/$montod,2);
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['usuario'] = $this->session->userdata('usuario');
		$data['fijo']    = 'N';
		$data['imptur']  = 0;
		$data['fturno']  = human_to_dbdate($fecha);
		$data['transac']   = '';
		$this->db->insert('hcon', $data);
		$pk = $this->db->insert_id();

		// Si es reservacion garantiza la Habitacion
		$this->db->query('UPDATE hres SET confirma="S" WHERE localiza="'.$localiza.'"');
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Garantia en rescuardo',
			'pk'      => $pk
		);
		echo json_encode($rt);
	}


	//******************************************************************
	//  Diferencia por cambio
	function difc(){
		$localiza    = $this->input->post('localiza');
		$dblocaliza  = $this->db->escape($localiza);
		
		$referen     = $this->input->post('referen');
		$fecha       = $this->input->post('fecha');
		$montod      = floatval($this->input->post('montod'));
		$montob      = floatval($this->input->post('montob'));

		$hres = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);

		if( $montod == 0 && $montob ==0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Montos en 0',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}
		// Fin de las validaciones

		
		// Revisa si existe el hgas
		$this->db->query('INSERT IGNORE INTO hgas (cod_gas,	descrip, aplica, cargo) VALUE ("DIFC","DIFERENCIA POR CAMBIO","N","N")');

		$numero   = $this->datasis->fprox_numero('ndifc');

		$cambio = 0;
		if ($montod <> 0) $cambio = round($montob/$montod);
		
		// Guarda en HCON
		$data = array();
		$data['numa']    = $localiza;
		$data['codigoa'] = 'DIFC';
		$data['desca']   = 'AJUSTE POR CAMBIO '.$numero;
		$data['tota']    = $montod;
		$data['totab']   = $montob;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $referen;
		$data['iva']     = 0;
		$data['dollar']  = $cambio;
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['usuario'] = $this->session->userdata('usuario');
		$data['fijo']    = 'N';
		$data['imptur']  = 0;
		$data['fturno']  = human_to_dbdate($fecha);
		$data['transac']   = '';
		$this->db->insert('hcon', $data);

		// Si es reservacion garantiza la Habitacion
		$this->db->query('UPDATE hres SET confirma="S" WHERE localiza="'.$localiza.'"');
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Pago Guardado',
			'pk'      => null
		);
		echo json_encode($rt);
	}


	//******************************************************************
	// Descuento 
	function ncredito(){
		$idhcon     = intval($this->input->post('id'));
		$hcon       = $this->datasis->damereg('SELECT * FROM hcon WHERE id='.$idhcon);

		$localiza   = $hcon['numa'];
		$dblocaliza = $this->db->escape($localiza);
		
		$descrip    = $this->input->post('descrip');
		$fecha      = $this->input->post('fecha');
		$monto      = floatval($this->input->post('monto'));
		$montob     = floatval($this->input->post('montob'));

		if( $monto <= 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El monto debe ser mayor que 0',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		// Verifica monto disponible
		$mSQL = '
		SELECT SUM(tota) tota 
		FROM (
			SELECT tota FROM hcon WHERE id = '.$idhcon.'
			UNION ALL
			SELECT tota FROM hcon WHERE idrela = '.$idhcon.'
		) aa
		';
		$neto = $this->datasis->dameval($mSQL);
		if( $monto > $neto ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El monto debe ser menor que el saldo '.$neto,
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}


		if( $montob == 0 ){
			$montob = round($montod*$hcon['totab']/$hcon['tota'],2);
			//$this->datasis->tasafecha(substr(human_to_dbdate($fecha),0,10),'oficial');
		}

		$hres   = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$numero = $this->datasis->fprox_numero('nnotcred');

		// Guarda en HCON
		$data = array();
		$data['numa']    = $localiza;
		$data['codigoa'] = 'NCRE';
		$data['desca']   = $descrip;
		$data['tota']    = -$monto;
		$data['totab']   = -$montob;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $numero;
		$data['iva']     = 0;
		$data['dollar']  = 0;
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['usuario'] = $this->session->userdata('usuario');
		$data['fijo']    = 'N';
		$data['imptur']  = 0;
		$data['idrela']  = $idhcon;
		
		$data['fturno']  = human_to_dbdate($fecha);
		$this->db->insert('hcon', $data);
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Nota de Credito Guardada',
			'pk'      => null
		);
		echo json_encode($rt);
		
	}

	//******************************************************************
	// Reintegro
	function reintegro(){
		$localiza   = $this->input->post('localiza');
		$dblocaliza = $this->db->escape($localiza);
		
		$descrip = $this->input->post('descrip');
		$fecha   = $this->input->post('fecha');
		$montod  = floatval($this->input->post('monto'));
		$montob  = floatval($this->input->post('montob'));
		//$tipore  = $this->input->post('mtipore');

		if( $montod <= 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El monto debe ser mayor que 0',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		if( $montob == 0 ){
			$montob = $montod*$this->datasis->tasafechaeu(substr(human_to_dbdate($fecha),0,10),'oficial');
		}

		$hres   = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$numero = $this->datasis->fprox_numero('nreinte');

		$usuario = $this->secu->usuario();
		$estampa = $this->datasis->dameval('SELECT CURDATE()'); 
		$hora    = $this->datasis->dameval('SELECT CURTIME()'); 

		// Guarda en smov
/*
		$codcli   = $this->creacliciu();
		$numero   = 'H'.$this->datasis->fprox_numero('nchnd',-1);
		$transac  = $this->datasis->fprox_numero('ntransa');
		$negreso  = $this->datasis->fprox_numero('negreso');
		$nombre   = $hres['nombre'].' '.$hres['apellido'];  //$this->datasis->dameval('SELECT nombre FROM scli WHERE cliente='.$this->db->escape($hres['cliente']));
		$data = array();
		$data['cod_cli']   = $codcli;
		$data['nombre']    = $nombre;
		$data['dire1']     = '';
		$data['dire2']     = '';
		$data['tipo_doc']  = 'ND';
		$data['numero']    = $numero;
		$data['fecha']     = human_to_dbdate($fecha);
		$data['monto']     = $montob;
		$data['montod']    = $montod;
		$data['impuesto']  = 0;
		$data['abonos']    = 0;
		$data['vence']     = human_to_dbdate($fecha);
		$data['tipo_ref']  = '';
		$data['num_ref']   = '';
		$data['observa1']  = 'REINTEGRO HOTEL LOC. '.$localiza;
		$data['observa2']  = '';
		$data['servicio']  = 0;
		$data['banco']     = '';
		$data['tipo_op']   = '';
		$data['fecha_op']  = human_to_dbdate($fecha);
		$data['num_op']    = '';
		$data['ppago']     = 0;
		$data['reten']     = 0;
		$data['usuario']   = $this->secu->usuario();
		$data['estampa']   = $this->datasis->dameval('SELECT CURDATE()'); 
		$data['hora']      = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['transac']   = $transac;
		$data['sucursal']  = '';
		$data['ningreso']  = $negreso;
		$data['reduiva']   = 0;
		$data['rebamonto'] = 0;
		$data['localiza']  = $localiza;
		$this->db->insert('smov', $data);
*/
		if ( $descrip == '' ) $descrip = 'REINTEGRO';
		// Guarda en HCON
		$data = array();
		$data['numa']    = $localiza;
		$data['codigoa'] = 'REI';
		$data['desca']   = $descrip;
		$data['tota']    = $montod;
		$data['totab']   = $montob;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $numero;
		$data['iva']     = 0;
		$data['dollar']  = 0;
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['usuario'] = $this->session->userdata('usuario');
		$data['fijo']    = 'N';
		$data['imptur']  = 0;
		$data['fturno']  = human_to_dbdate($fecha);
		//$data['transac']  = $transac;
		$this->db->insert('hcon', $data);

/*
		if ($tipore == 'S') {
			// Guarda en SPRM
			$numreinte  = $this->datasis->fprox_numero('num_nd');
			$data = array();
			$data['cod_prv']  = 'REINT';
			$data['nombre']   = $nombre;
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $numreinte;
			$data['fecha']    = human_to_dbdate($fecha);
			$data['monto']    = $montob;
			$data['montod']   = $montod;
			
			$data['abonos']   = 0;
			$data['abonosd']  = 0;
			$data['vence']    = human_to_dbdate($fecha);
			$data['observa1'] = 'REINTEGRO HOTEL LOC. '.$localiza;
			$data['impuesto'] = 0;
			$data['tipo_ref'] = 'HO';
			$data['num_ref']  = $numero;

			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$data['usuario']  = $usuario;
			$data['transac']  = $transac;
			$this->db->insert('sprm', $data);
		} else {
			// Guarda en SFPA
			$data = array();
			$data['tipo_doc']  = 'ND';
			$data['numero']    = $numero;
			$data['tipo']      = 'EF';
			$data['montod']    = -$montod;
			$data['monto']     = -$montob;
			$data['num_ref']   = '';
			$data['clave']     = '';
			$data['fecha']     = human_to_dbdate($fecha);
			$data['banco']     = '';
			$data['f_factura'] = human_to_dbdate($fecha);
			$data['cod_cli']   = $codcli;  //$hres['cliente'];
			$data['vendedor']  = $this->secu->getvendedor();
			$data['cobrador']  = $this->secu->getcajero();
			$data['cobro']     = human_to_dbdate($fecha);
			$data['transac']   = $transac;
			$data['usuario']   = $usuario;
			$data['estampa']   = $estampa;
			$data['hora']      = $hora;
			$this->db->insert('sfpa', $data);
		}
*/
		$rt = array(
			'status'  => 'A',
			'mensaje' => 'Reintegro Guardado',
			'pk'      => null
		);
		echo json_encode($rt);
	}

	//******************************************************************
	// Reintegro de garantia
	function rgarantia(){
		$hconid      = intval($this->input->post('hconid'));

		$descrip     = $this->input->post('descrip');
		$fecha       = $this->input->post('fecha');

		$localiza    = $this->datasis->dameval('SELECT numa FROM hcon WHERE id='.$hconid);
		$dblocaliza  = $this->db->escape($localiza);

		// Suma todos reintegros
		$reinte = $this->datasis->damereg('SELECT sum(tota) montod, sum(totab) montob FROM hcon WHERE codigoa="DEG" AND numa='.$dblocaliza);
		$montod = $reinte['montod'];
		$montob = $reinte['montob'];

		if( $montod == 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'No tiene garantias pendientes ',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$hres   = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$numero = $this->datasis->fprox_numero('ndepg');

		if ( $descrip == '' ) $descrip = 'Reintegro de garantia';
		// Guarda en HCON
		$data = array();
		$data['numa']    = $localiza;
		$data['codigoa'] = 'DEG';
		$data['desca']   = $descrip;
		$data['tota']    = -$montod;
		$data['totab']   = -$montob;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $numero;
		$data['iva']     = 0;
		$data['dollar']  = 0;
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['usuario'] = $this->session->userdata('usuario');
		$data['fijo']    = 'N';
		$data['imptur']  = 0;
		$data['fturno']  = human_to_dbdate($fecha);
		$this->db->insert('hcon', $data);
		$pk = $this->db->insert_id();

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Reintegro Guardado',
			'pk'      => $pk
		);
		echo json_encode($rt);
		
	}

	//******************************************************************
	// Elimina la asociacion
	function desasoc(){
		$id      = intval($this->input->post('id'));
		$descrip = $this->input->post('descrip');
		
		$this->db->query('UPDATE hres SET master=NULL WHERE id="'.$id.'"');
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Asociacion eliminada',
			'pk'      => null
		);
		echo json_encode($rt);
	}

	//******************************************************************
	// Elimina ajuste por diferencia
	function rdifc(){
		$hconid      = intval($this->input->post('hconid'));
		$descrip     = $this->input->post('descrip');
		$this->db->query('DELETE FROM hcon WHERE id='.$hconid);
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Diferencia eliminada',
			'pk'      => null
		);
		echo json_encode($rt);
	}

	//******************************************************************
	// Elimina ajuste por diferencia
	function rncre(){
		$hconid      = intval($this->input->post('hconid'));
		$descrip     = $this->input->post('descrip');
		$this->db->query('DELETE FROM hcon WHERE id='.$hconid);
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Nota eliminada',
			'pk'      => null
		);
		echo json_encode($rt);
	
	}


	//******************************************************************
	// Cargo a cuenta 
	function cargo(){
		$localiza    = $this->input->post('localiza');
		$dblocaliza  = $this->db->escape($localiza);

		$cargo       = $this->input->post('cargo');
		$descrip     = $this->input->post('descrip');
		$fecha       = $this->input->post('fecha');
		$monto       = floatval($this->input->post('monto'));
		$montob      = floatval($this->input->post('montob'));

		if ($cargo == '-' ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Elija un cargo',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}
		// Busca si existe el cargo
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM hgas WHERE cod_gas='.$this->db->escape($cargo));
		if ($hay==0){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'No se encontro el cargo, intente de nuevo',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		if( $monto <= 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El monto debe ser mayor que 0',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		if( $montob == 0 ){
			$montob = $montod*$this->datasis->tasafechaeu(substr(human_to_dbdate($fecha),0,10),'oficial');
		}

		$tasa   = $this->datasis->tasafechaeu(substr(human_to_dbdate($fecha),0,10),'oficial');

		$hres   = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$numero = $this->datasis->fprox_numero('ncargo');

		$hgas   = $this->datasis->damereg("SELECT iva, imptur FROM hgas WHERE cod_gas=".$this->db->escape($cargo));
		$mBASE  = $monto*100/(100+$hgas['iva']+$hgas['imptur']);

		// Guarda en HCON
		$data = array();
		$data['numa']    = $localiza;
		$data['codigoa'] = $cargo;
		$data['desca']   = $descrip;
		$data['tota']    = $monto;
		$data['totab']   = $montob;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $numero;
		$data['iva']     = $monto-($mBASE+round($mBASE*$hgas['imptur']/100,2));
		$data['dollar']  = $tasa;
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['usuario'] = $this->session->userdata('usuario');
		$data['fijo']    = 'N';
		$data['imptur']  = round($mBASE*$hgas['imptur']/100,2);
		$data['fturno']  = human_to_dbdate($fecha);
		$this->db->insert('hcon', $data);
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Gasto Guardado',
			'pk'      => null
		);
		echo json_encode($rt);
		
	}

	//******************************************************************
	// Confirma 
	function confirma(){
		$localiza    = $this->input->post('localiza');
		$dblocaliza  = $this->db->escape($localiza);
		$this->db->query('UPDATE hres SET confirma=if(confirma="N","S","N") WHERE localiza='.$dblocaliza);
		$ante        = $this->datasis->dameval('SELECT confirma FROM hres  WHERE localiza='.$dblocaliza);
		if ($ante=='S') $ante = 'SI';
		else $ante = 'NO';
		$rt = array(
			'status'  => 'A',
			'mensaje' => 'Confirmacion cambiada a confirmada '.$ante,
			'pk'      => null
		);
		echo json_encode($rt);

	}
	
	
	//******************************************************************
	// Cargo Diario
	function cargodiario(){
		$mPA      = '';
		$mFECHA   = date('Ymd');
		$mCUENTAS = 0;
		$mMONTO   = 0;
		$mBASE    = 0;
		$mRECO    = 0;
		$mHABIT   = '    ';
		$mTEMPO   = 0;

		if ($this->datasis->dameval('SELECT if(max(fecha)>=CURDATE(), 0, 1) puede FROM diario') == 0){
			echo 'Dia ya cargado, no se permite cargar dias por adelantado';
			return true;		
		}

		if ( $this->datasis->dameval('SELECT count(*) FROM diario ') > 0)
			$mFECHA = $this->datasis->dameval('SELECT DATE_ADD( max(fecha), INTERVAL 1 DAY) FROM diario');

		$this->db->query('UPDATE hres SET checkout=0 WHERE checkout is NULL');
		$this->db->query('UPDATE hres SET checkin=0  WHERE checkin  is NULL');

		// Saca las habitacones en mantenimiento
		$this->db->query('DELETE FROM hres WHERE fecha_ou<"'.$mFECHA.'" AND MID(localiza,1,1)="M"');

		// Arregla la fecha de salida a los que no se han ido
		$this->db->query('UPDATE hres SET fecha_ou="'.$mFECHA.'" WHERE fecha_ou<"'.$mFECHA.'" AND checkout=0 AND MID(localiza,1,1)<>"M"');

		// ARREGLA LAS RESERVACIONES ANTERIORES
		$mSQL = "
			UPDATE hres 
			SET fecha_in='${mFECHA}' 
			WHERE checkin=0 AND 
				  fecha_in<'${mFECHA}' AND 
				  fecha_ou>'${mFECHA}' AND
				  MID(localiza,1,1)<>'M'
			";
		$this->db->query($mSQL);

		// Ajusta los precios en hres
		$mSQL = 'UPDATE hres a 
				 JOIN habi b ON a.habit=b.habit 
				 JOIN prec c ON a.lista=c.lista AND a.tarifa=c.codigo  
				 SET a.montop = c.precio
				 WHERE a.checkin        >=  a.fecha_in AND 
					   a.checkout+0      =  0          AND 
					   b.status          =  "A"        AND
					   MID(localiza,1,1) <> "M"
				 ';
		$this->db->query($mSQL);

		$mSQL = '
		SELECT a.* 
		FROM hres a 
		JOIN habi b ON a.habit=b.habit 
		WHERE a.checkin >= a.fecha_in  AND 
			  a.checkout = 0           AND 
			  b.status   = "A"         AND
			  MID(a.localiza,1,1)!="M" AND
			  b.comodin <> "S"
		';

		$mC = $this->db->query($mSQL);
		if ( $mC->num_rows() > 0 ){
			foreach( $mC->result() AS $row ){
				$mCUENTAS ++;
				$mMONTOP   = $row->montop;
				$mLOCALIZA = $row->localiza;
				$mFECHA_OU = $row->fecha_ou;
				$mHABIT    = $row->habit;
				$mCARGOF   = $row->cargof;
				$mFECHA_IN = $row->checkin;
				$mDESCU    = $row->descu;
				$mCAMAAD   = $row->camaad;
				$mDESAYUNO = $row->desayuno;
				$codesa    = $row->codesa;
				$desayunon = $row->desayunon;
				$codesan   = $row->codesan;

				$mMONTOP = round($mMONTOP*(100-$mDESCU)/100,2);
				$dolar   = $this->datasis->tasafechaeu($mFECHA, 'oficial');

				if ( $mFECHA >= $mFECHA_IN ){
					// BUSCA SI YA CARGO
					$mSQL = '
					SELECT COUNT(*) 
					FROM hcon 
					WHERE numa="'.$mLOCALIZA.'" AND 
						  codigoa="HABI" AND 
						  fecha="'.$mFECHA.'" ';
				} else {
					$mSQL = "SELECT 1";
				}
				if ( $this->datasis->dameval($mSQL) == 0){   
					// CARGA EL DIA
					$mREG    = $this->datasis->damereg("SELECT iva, imptur FROM hgas WHERE cod_gas='HABI'");
					$mBASE   = $mMONTOP; 
					$mIVA    = round($mBASE*$mREG['iva']/100,2);
					$mIMPTUR = round($mBASE*$mREG['imptur']/100,2);

					$data = array();
					$data['numa']    = $mLOCALIZA; 
					$data['codigoa'] = 'HABI'; 
					$data['desca']   = "CARGO DE HABITACION ".$mHABIT ; 
					$data['tota']    = $mMONTOP; 
					$data['fecha']   = $mFECHA; 
					$data['cajero']  = $this->secu->getcajero();
					$data['habit']   = $mHABIT; 
					$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
					$data['usuario'] = $this->session->userdata('usuario');
					$data['fijo']    = 'S';
					$data['iva']     = $mIVA; 
					$data['imptur']  = $mIMPTUR; 
					$data['fturno']  = $this->datasis->dameval('SELECT CURDATE()'); 
					$data['dollar']  = $dolar; 
					$data['totab']   = $mMONTOP*$dolar; 
					$data['ivab']    = $mIVA*$dolar; 

					if ($mMONTOP > 0) $this->db->insert('hcon',$data);

					$this->db->query('UPDATE habi SET estado="S" WHERE habit=?',[$mHABIT]);

					// GUARDAR FOLIO
					if( !empty($row->codigo1) && $row->precio1 ){
						$mREG   = $this->datasis->damereg("SELECT * FROM hgas WHERE cod_gas='".$row->codigo1."'");
						$iva    = $mREG['iva'];
						$precio = $row->precio1;

						$data = array();
						$data['numa']    = $mLOCALIZA; 
						$data['codigoa'] = $row->codigo1; 
						$data['desca']   = $mREG['descrip'] ; 
						$data['tota']    = $precio; 
						$data['fecha']   = $mFECHA; 
						$data['cajero']  = $this->secu->getcajero();
						$data['habit']   = $mHABIT; 
						$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
						$data['usuario'] = $this->session->userdata('usuario');
						$data['fijo']    = 'S';
						$data['iva']     = round($precio*($iva/100),2); 
						$data['imptur']  = 0; 
						$data['fturno']  = $this->datasis->dameval('SELECT CURDATE()'); 
						$data['dollar']  = $dolar; 
						$data['totab']   = $precio*$dolar; 
						$data['ivab']    = round($precio*($iva/100),2)*$dolar;
						
						if ( $precio > 0) $this->db->insert('hcon',$data);
					}

					if( !empty($row->codigo2) && $row->precio2 ){
						$mREG   = $this->datasis->damereg("SELECT * FROM hgas WHERE cod_gas='".$row->codigo2."'");
						$iva    = $mREG['iva'];
						$precio = $row->precio2;

						$data = array();
						$data['numa']    = $mLOCALIZA; 
						$data['codigoa'] = $row->codigo2; 
						$data['desca']   = $mREG['descrip'] ; 
						$data['tota']    = $precio; 
						$data['fecha']   = $mFECHA; 
						$data['cajero']  = $this->secu->getcajero();
						$data['habit']   = $mHABIT; 
						$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
						$data['usuario'] = $this->session->userdata('usuario');
						$data['fijo']    = 'S';
						$data['iva']     = round($precio*($iva/100),2); 
						$data['imptur']  = 0; 
						$data['fturno']  = $this->datasis->dameval('SELECT CURDATE()'); 
						$data['dollar']  = $dolar; 
						$data['totab']   = $precio*$dolar; 
						$data['ivab']    = round($precio*($iva/100),2)*$dolar; 

						if ( $precio > 0) $this->db->insert('hcon',$data);
					}

					if( !empty($row->codigo3) && $row->precio3 ){
						$mREG   = $this->datasis->damereg("SELECT * FROM hgas WHERE cod_gas='".$row->codigo3."'");
						$iva    = $mREG['iva'];
						$precio = $row->precio3;

						$data = array();
						$data['numa']    = $mLOCALIZA; 
						$data['codigoa'] = $row->codigo3; 
						$data['desca']   = $mREG['descrip'] ; 
						$data['tota']    = $precio; 
						$data['fecha']   = $mFECHA; 
						$data['cajero']  = $this->secu->getcajero();
						$data['habit']   = $mHABIT; 
						$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
						$data['usuario'] = $this->session->userdata('usuario');
						$data['fijo']    = 'S';
						$data['iva']     = round($precio*($iva/100),2); 
						$data['imptur']  = 0; 
						$data['fturno']  = $this->datasis->dameval('SELECT CURDATE()'); 
						$data['dollar']  = $dolar; 
						$data['totab']   = $precio*$dolar; 
						$data['ivab']    = round($precio*($iva/100),2)*$dolar; 

						if ( $precio > 0) $this->db->insert('hcon',$data);
					}


					if( !empty($row->codigo4) && $row->precio4 ){
						$mREG   = $this->datasis->damereg("SELECT * FROM hgas WHERE cod_gas='".$row->codigo4."'");
						$iva    = $mREG['iva'];
						$precio = $row->precio4;

						$data = array();
						$data['numa']    = $mLOCALIZA; 
						$data['codigoa'] = $row->codigo4; 
						$data['desca']   = $mREG['descrip'] ; 
						$data['tota']    = $precio; 
						$data['fecha']   = $mFECHA; 
						$data['cajero']  = $this->secu->getcajero();
						$data['habit']   = $mHABIT; 
						$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
						$data['usuario'] = $this->session->userdata('usuario');
						$data['fijo']    = 'S';
						$data['iva']     = round($precio*($iva/100),2); 
						$data['imptur']  = 0; 
						$data['fturno']  = $this->datasis->dameval('SELECT CURDATE()'); 
						$data['dollar']  = $dolar; 
						$data['totab']   = $precio*$dolar; 
						$data['ivab']    = round($precio*($iva/100),2)*$dolar; 
						if ( $precio > 0) $this->db->insert('hcon',$data);
					}

					if ($mDESAYUNO > 0){
						$mREG    = $this->datasis->damereg('SELECT * FROM hgas WHERE cod_gas="DESY"');
						$iva     = $mREG['iva'];
						if (empty($codesa)) $codesa = 'DESY';
						$precio  = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="'.$codesa.'"');
						$desca   = $this->datasis->dameval('SELECT descrip  FROM sinv WHERE codigo="'.$codesa.'"');
						$preciot = $precio*$mDESAYUNO;

						$data = array();
						$data['numa']    = $mLOCALIZA; 
						$data['codigoa'] = 'DESY'; 
						$data['refe']    = $codesa;
						if($mDESAYUNO == 1)
							$data['desca'] = $desca; 
						else
							$data['desca'] = $desca.' ('.$mDESAYUNO.')'; 
						
						$data['tota']    = $preciot; 
						$data['fecha']   = $mFECHA; 
						$data['cajero']  = $this->secu->getcajero();
						$data['habit']   = $mHABIT; 
						$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
						$data['usuario'] = $this->session->userdata('usuario');
						$data['fijo']    = 'S';
						$data['iva']     = round($preciot*($iva/100),2); 
						$data['imptur']  = 0; 
						$data['fturno']  = $this->datasis->dameval('SELECT CURDATE()'); 
						$data['dollar']  = $dolar; 
						$data['totab']   = $preciot*$dolar; 
						$data['ivab']    = round($preciot*($iva/100),2)*$dolar; 
						if ( $precio > 0) $this->db->insert('hcon',$data);
					}


					if ($desayunon > 0){
						$mREG   = $this->datasis->damereg('SELECT * FROM hgas WHERE cod_gas="DESY"');
						$iva    = $mREG['iva'];
						if (empty($codesa)) $codesan = 'DESY';
						$precio = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="'.$codesan.'"');
						$desca  = $this->datasis->dameval('SELECT descrip  FROM sinv WHERE codigo="'.$codesan.'"');
						$preciot = $precio*$desayunon;
	
						$data = array();
						$data['numa']    = $mLOCALIZA; 
						$data['codigoa'] = 'DESY'; 
						$data['refe']    = $codesan;
						if($desayunon == 1)
							$data['desca'] = $desca; 
						else
							$data['desca'] = $desca.' ('.$desayunon.')'; 
	
						$data['tota']    = $preciot; 
						$data['fecha']   = $mFECHA; 
						$data['cajero']  = $this->secu->getcajero();
						$data['habit']   = $mHABIT; 
						$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
						$data['usuario'] = $this->session->userdata('usuario');
						$data['fijo']    = 'S';
						$data['iva']     = round($preciot*($iva/100),2); 
						$data['imptur']  = 0; 
						$data['fturno']  = $this->datasis->dameval('SELECT CURDATE()'); 
						$data['dollar']  = $dolar; 
						$data['totab']   = $preciot*$dolar; 
						$data['ivab']    = round($preciot*($iva/100),2)*$dolar; 
						if ( $preciot > 0) $this->db->insert('hcon',$data);
					}

					if ($mCAMAAD > 0){
						$mREG   = $this->datasis->damereg('SELECT * FROM hgas WHERE cod_gas="CAMA"');
						$iva    = $mREG['iva'];
						$precio = $this->datasis->dameval('SELECT preciod1 FROM sinv WHERE codigo="CAMA"');
						$preciot = $precio*$mCAMAAD;
	
						$data = array();
						$data['numa']    = $mLOCALIZA; 
						$data['codigoa'] = 'CAMA'; 
						if($mCAMAAD == 1)
							$data['desca'] = 'CAMA ADICIONAL' ; 
						else
							$data['desca'] = 'CAMAS ADICIONALES ('.$mCAMAAD.')'; 
						
						$data['tota']    = $preciot; 
						$data['fecha']   = $mFECHA; 
						$data['cajero']  = $this->secu->getcajero();
						$data['habit']   = $mHABIT; 
						$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
						$data['usuario'] = $this->session->userdata('usuario');
						$data['fijo']    = 'S';
						$data['iva']     = round($preciot*($iva/100),2); 
						$data['imptur']  = 0; 
						$data['fturno']  = $this->datasis->dameval('SELECT CURDATE()'); 
						$data['dollar']  = $dolar; 
						$data['totab']   = $preciot*$dolar; 
						$data['ivab']    = round($preciot*($iva/100),2)*$dolar; 
						if ( $precio > 0) $this->db->insert('hcon',$data);
						
					}
				}
			}
		} 
		
		$mOCUPACION = 100*$mCUENTAS/$this->datasis->dameval("SELECT COUNT(*) FROM habi WHERE status='A'");

		$data = array();
		$data['fecha']     = $mFECHA; 
		$data['monto']     = $mMONTO; 
		$data['cuentas']   = $mCUENTAS; 
		$data['ocupacion'] = $mOCUPACION; 
		$data['cajero']    = $this->secu->getcajero(); 
		$data['dia']       = $this->datasis->dameval('SELECT CURDATE()'); ;
		$data['hora']      = $this->datasis->dameval('SELECT CURTIME()'); 
		$this->db->insert('diario',$data);

		$salida = "<table>
		<tr><td>Cuentas Cargadas</td><td>$mCUENTAS</td></tr>
		<tr><td>Ocupacion %</td><td>$mOCUPACION</td></tr>
		</table>";

		$salida = "Cuentas Cargadas $mCUENTAS, Ocupacion % $mOCUPACION";

		echo $salida;

	}

	//******************************************************************
	// Cambio de Fecha de la reservacion
	function limpia($habit = ''){
		if ($habit<>''){
			$this->db->query('UPDATE habi SET estado="L" WHERE habit='.$this->db->escape($habit));
		}
		echo 'Habitacion Limpiada';
	}

	//******************************************************************
	// Cambio de Fecha de la reservacion
	function resefecha(){
		$localiza    = $this->input->post('localiza');
		$dblocaliza  = $this->db->escape($localiza);
		$huesped     = $this->input->post('huesped');
		$socios      = $this->input->post('socios');

		$fechae = $this->input->post('fechae');
		$fechas = $this->input->post('fechas');
		
		$fecha_in = substr(human_to_dbdate($fechae),0,10);
		$fecha_ou = substr(human_to_dbdate($fechas),0,10);
		$observa  = $this->input->post('observa');

		if ( empty($observa) ){
			$rt=array(
				'status' => 'B',
				'mensaje' => 'Debe colocar el motivo en la observacion',
				'pk'=> null
			);
			echo json_encode($rt);
			return false;
		}

		$fe = str_replace('/','',$fecha_in);
		$fs = str_replace('/','',$fecha_ou);
		
		$dbfecha_in = $this->db->escape($fecha_in);
		$dbfecha_ou = $this->db->escape($fecha_ou);

		$hres   = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);

		if ( $fe >= $fs ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'La fecha de salida debe ser mayor o igual a la fecha de entrada',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$hay = $this->estaocupada($fecha_in,$fecha_ou,$hres['habit'], $hres['id']);
		if ( $hay > 0 ){
			$rt=array(
				'status'  => 'B','mensaje' => 'Habitacion no disponible para esa fecha','pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$data = array();
		if ($huesped != 'S') $data['fecha_in'] = $fecha_in;
		$data['fecha_ou'] = $fecha_ou;
		$this->db->where('localiza',$localiza);
		$this->db->update('hres',$data);

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Fechas cambiadas',
			'pk'      => null
		);
		echo json_encode($rt);
		$fecha_ina = substr(dbdate_to_human($hres['fecha_in']),0,10);
		$fecha_oua = substr(dbdate_to_human($hres['fecha_ou']),0,10);

		if ($huesped == 'S') $fecha_ina = $fechae;

		$obs2 = '';
		if ($fecha_ina <> $fechae)
			$obs2  = 'IN: '.$fecha_ina.' al '.$fechae;
		if ($fecha_oua <> $fechas)
			$obs2 .= ' OUT: '.$fecha_oua.' al '.$fechas;

		// Cambia los asociados
		if ($socios == 'S'){
			$soc  = $this->datasis->dameval('SELECT GROUP_CONCAT(id) FROM hres WHERE master<>localiza AND master='.$dblocaliza);
			if(!empty($soc)){
				$asoc = explode(',',$soc);
				foreach( $asoc as $ida ){
					$habit = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$ida);
					$hay   = $this->estaocupada($fecha_in, $fecha_ou, $habit['habit'],$ida);
					if ( $hay > 0 ) continue;
					$data = array();
					if ($huesped != 'S') $data['fecha_in'] = $fecha_in;
					$data['fecha_ou'] = $fecha_ou;
					$data['observa1'] = $observa;
					$this->db->where('localiza',$habit['localiza']);
					$this->db->update('hres',$data);
				}
			}
		}
		logusu('HRES','Cambio de fecha '.$localiza);
		hlogusu($localiza, $obs2, $observa);
	}

	//******************************************************************
	// Esta ocupada
	function estaocupada($fechain, $fechaou, $habit, $id=0){
		$mSQL = "
		SELECT SUM(cua) cua FROM (
			SELECT count(*) cua
			FROM hres AS a JOIN habi AS b ON a.habit = b.habit
			WHERE 
				a.fecha_in < '${fechaou}' AND 
				a.fecha_ou > '${fechain}' AND 
				a.checkout = '0000-00-00' AND 
				a.habit='".$habit."' AND 
				a.id != ".$id."
			UNION ALL
			SELECT count(*) cua
			FROM hres AS a 
			JOIN habi AS b ON a.habit = b.habit
			WHERE 
				a.fecha_in <= '${fechaou}' AND 
				a.fecha_ou >= '${fechain}' AND 
				a.checkout = '0000-00-00' AND 
				a.habit='".$habit."' AND 
				a.id != ".$id." AND
			MID(a.localiza,1,1) = 'M'
		) aa";
			
		$hay = $this->datasis->dameval($mSQL);
		return $hay;
	}

	//******************************************************************
	// Cambio de habitacion de la reservacion
	function resehabi(){
		$localiza = $this->input->post('localiza');
		$habit    = $this->input->post('habit');
		$observa  = $this->input->post('observa');
		$huesped  = $this->input->post('huesped');

		if ( empty($observa) ){
			$rt=array('status' => 'B','mensaje' => 'Debe colocar el motivo en la observacion','pk'=> null);
			echo json_encode($rt);
			return false;
		}

		$dblocaliza  = $this->db->escape($localiza);
	
		$hres     = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$dbhabito = $this->db->escape($hres['habit']);
		$habito   = $this->datasis->damereg('SELECT * FROM habi WHERE habit='.$dbhabito );

		$dbfecha_in = $this->db->escape($hres['fecha_in']);
		$dbfecha_ou = $this->db->escape($hres['fecha_ou']);

		if ( $habit == $hres['habit'] ){
			$rt=array('status'  => 'B','mensaje' => 'Elija una habitacion diferente a la actual','pk' => null);
			echo json_encode($rt);
			return false;
		}

		$hay = $this->disponibil($habit, $hres['fecha_in'], $hres['fecha_ou']);

		if ( $hay > 0 ){
			$rt=array('status' => 'B','mensaje' => 'Habitacion ocupada, elija otra','pk'=> null);
			echo json_encode($rt);
			return false;
		}

		$mSQL = "
			SELECT a.tarifa, b.precio 
			FROM habi a 
			JOIN prec b ON b.lista='".$hres['lista']."' AND a.tarifa=b.codigo 
			WHERE a.habit='${habit}'";

		$habitan = $this->datasis->damereg($mSQL);
		
		$data = array();
		$data['habit']  = $habit;
		//$data['tarifa'] = $habitan['tarifa'];
		//$data['montop'] = $habitan['precio'];
		$this->db->where('localiza',$localiza);
		$this->db->update('hres',$data);
		// Modifica la Habitacion
		if($huesped == "S" ){
			$this->db->query('UPDATE habi SET ocupada="N", estado="S", num_fac=""              WHERE habit='.$this->db->escape($hres['habit']));
			$this->db->query('UPDATE habi SET ocupada="S", estado="S", num_fac="'.$localiza.'" WHERE habit='.$this->db->escape($habit));
		}

		$rt=array('status' => 'A','mensaje' => 'Habitacion cambiada con la misma tarifa.','pk' => null);
		echo json_encode($rt);
		logusu('HRES','Cambio de habitacion '.$localiza.' '.$mSQL);
		hlogusu($localiza,'Habitacion: cambio de '.$hres['habit'].' a '.$habit,$observa);

	}


	//******************************************************************
	// Traslado de consumos
	function trascargo(){
		$localiza = $this->input->post('localiza');
		$habit    = $this->input->post('habit');
		$observa  = $this->input->post('observa');
		$huesped  = $this->input->post('huesped');

		if ( empty($observa) ){
			$rt=array('status' => 'B','mensaje' => 'Debe colocar el motivo en la observacion','pk'=> null);
			echo json_encode($rt);
			return false;
		}

		$dblocaliza  = $this->db->escape($localiza);

		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM hcon WHERE marca="S" AND numa='.$dblocaliza);
		if ( $hay == 0 ){
			$rt=array('status' => 'B','mensaje' => 'Debe seleccionar algun cargo para trasladar','pk'=> null);
			echo json_encode($rt);
			return false;
		}
	
		$hres     = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$dbhabito = $this->db->escape($hres['habit']);
		$habito   = $this->datasis->damereg('SELECT * FROM habi WHERE habit='.$dbhabito );

		if ( $habit == $hres['habit'] ){
			$rt=array('status'  => 'B','mensaje' => 'Elija una habitacion diferente a la actual','pk' => null);
			echo json_encode($rt);
			return false;
		}

		$mSQL = 'SELECT * FROM hres WHERE habit="'.$habit.'" AND checkin>0 AND checkout=0';
		$recibe = $this->datasis->damereg($mSQL);

		if ( empty($recibe)){
			$rt=array('status' => 'B','mensaje' => $mSQL.' Cuenta receptora no apta, elija otra','pk'=> null);
			echo json_encode($rt);
			return false;
		}

		if(empty($recibe['localiza'])){
			$rt=array('status' => 'B','mensaje' => $mSQL.' ','pk'=> null);
			echo json_encode($rt);
			return false;
		}

		$mSQL = '
			UPDATE hcon 
			SET numa="'.$recibe['localiza'].'", marca="N" 
			WHERE numa='.$dblocaliza.' AND marca="S"';
		$this->db->query($mSQL);

		// Busca asociados
		$mSQL = '
			SELECT transac FROM hcon 
			WHERE numa='.$dblocaliza.' AND marca="S" AND transac>0';
		$asoc = $this->datasis->damereg($mSQL);
		if (!empty($asoc)){
			$cambia = implode('","',$asoc);
			$mSQL = 'UPDATE smov SET localiza="'.$recibe['localiza'].'" WHERE transac IN ("'.$cambia.'")';
			$this->db->query($mSQL);
		}

		$rt=array('status' => 'A','mensaje' => 'Cargos trasladados a la habitacion '.$habit,'pk' => null);
		echo json_encode($rt);
		logusu('HRES','Traslado de cargos a la hab: '.$habit.' '.$localiza);
		hlogusu($localiza,'Traslado de cargos a la hab '.$habit.' con '.$recibe['localiza'],$observa);

	}


	//******************************************************************
	// Asocia habitacion ya reservada (Menu de Reservacion)
	function asocia(){
		$localiza = $this->input->post('localiza');
		$lochabit = $this->input->post('habit');
		$observa  = $this->input->post('observa');
		$huesped  = $this->input->post('huesped');
		$rt=array('status' => 'A','mensaje' => 'Habitacion asociada exitosamente, puede asociar otra o salir.','pk' => null);

		if ( empty($observa) ){
			$rt=array('status' => 'B','mensaje' => 'Debe colocar el motivo en la observacion','pk'=> null);
			echo json_encode($rt);
			return false;
		}

		$dblocaliza  = $this->db->escape($localiza);
		$dblochabit  = $this->db->escape($lochabit);

		$hres     = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$dbhabito = $this->db->escape($hres['habit']);
		$habito   = $this->datasis->damereg('SELECT * FROM habi WHERE habit='.$dbhabito );

		$dbfecha_in = $this->db->escape($hres['fecha_in']);
		$dbfecha_ou = $this->db->escape($hres['fecha_ou']);

		// Si se intenta asociar a si misma
		if ( $localiza == $lochabit ){
			$rt=array('status'  => 'B','mensaje' => 'Elija una habitacion diferente a la actual','pk' => null);
			echo json_encode($rt);
			return false;
		}
		
		// Si tiene ya una asociacion
		if ( !empty($hres['master']) ){
			$mahabi = $this->datasis->dameval('SELECT habit FROM hres WHERE localiza="'.$hres['master'].'"');
			$rt=array('status'  => 'B','mensaje' => 'Habitacion ya vinculada con la '.$mahabi,'pk' => null);
			echo json_encode($rt);
			return false;
		}

		// Si tiene habitaciones asociadas
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM hres WHERE localiza='.$dblochabit.' AND master='.$dblocaliza);
		if ( $hay > 0 ){
			$rt=array('status'  => 'B','mensaje' => 'Esta habitacion tiene otras habitaciones asociadas','pk' => null);
			echo json_encode($rt);
			return false;
		}

		$mSQL = "
		SELECT count(*) cua
		FROM hres AS a 
		JOIN habi AS b ON a.habit = b.habit
		WHERE a.localiza=".$dblochabit;

		$hay = $this->datasis->dameval($mSQL);

		if ( $hay > 0 ){
			$mSQL = "
			UPDATE hres AS a JOIN habi AS b ON a.habit = b.habit
			SET master = $dblocaliza
			WHERE a.localiza=".$dblochabit;
			$this->db->query($mSQL);
		} else {
			$rt=array('status' => 'B','mensaje' => 'Habitacion asociada exitosamente, puede asociar otra o salir.','pk' => null);
		}
		logusu('HRES','Asociacion de habitacion '.$localiza.' con '.$lochabit);
		hlogusu($localiza,'Asociacion de Habitacion: '.$hres['habit'].' con '.$lochabit,$observa);
		echo json_encode($rt);

	}

	//******************************************************************
	// Asocia y crea habitacion a reservacion (Menu de Reservacion)
	function creayasocia(){
		$localiza = $this->input->post('localiza');
		$habit    = $this->input->post('habit');
		$observa  = $this->input->post('observa');
		$huesped  = $this->input->post('huesped');
		$rt=array('status' => 'A','mensaje' => 'Habitacion asociada exitosamente, puede asociar otra o salir.','pk' => null);

		if ( empty($observa) ){
			$rt=array('status' => 'B','mensaje' => 'Debe colocar el motivo en la observacion','pk'=> null);
			echo json_encode($rt);
			return false;
		}

		$dblocaliza  = $this->db->escape($localiza);

		$hres     = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$dbhabito = $this->db->escape($hres['habit']);
		$habito   = $this->datasis->damereg('SELECT * FROM habi WHERE habit='.$dbhabito );

		$dbfecha_in = $this->db->escape($hres['fecha_in']);
		$dbfecha_ou = $this->db->escape($hres['fecha_ou']);
/*
		$mSQL = "
		SELECT count(*) cua
		FROM hres AS a 
		JOIN habi AS b ON a.habit = b.habit
		WHERE fecha_in < ${dbfecha_ou} AND fecha_ou > ${dbfecha_in} AND checkout=0 
			AND a.habit=".$this->db->escape($habit);

		$hay = $this->datasis->dameval($mSQL);
*/
		$hay = $this->disponibil($habit, $hres['fecha_in'], $hres['fecha_ou']);


		if ( $hay == 0 ){
			// Crea la reserva y asocia
			$habitan = $this->datasis->damereg("SELECT a.tarifa, b.precio FROM habi a JOIN prec b ON a.tarifa=b.codigo WHERE a.habit='${habit}'");
			$nloca   = $this->datasis->fprox_numero('localiza');
	
			$mSQL = '
			INSERT INTO hres (localiza, habit, fecha_in, fecha_ou, vence, cedula, nacional, nombre, apellido, dire1, dire2, telefono, email, tipoh, tarifa, montop, cod_cli, nom_cli, imptur, observa1, fecha, hora, dias, formap, saldo, cliente, descu, nacio, master, lista)
			SELECT "'.$nloca.'" localiza, "'.$habit.'" habit, a.fecha_in, a.fecha_ou, a.vence, a.cedula, a.nacional, a.nombre, a.apellido, a.dire1, a.dire2, a.telefono, a.email, a.tipoh, b.tarifa, c.precio montop, a.cod_cli, a.nom_cli, a.imptur, a.observa1, a.fecha, a.hora, a.dias, formap, a.saldo, a.cliente, a.descu, a.nacio, '.$dblocaliza.' master, a.lista
			FROM hres a
			JOIN habi b ON b.habit = "'.$habit.'"
			JOIN prec c ON a.lista=c.lista AND b.tarifa  = c.codigo
			WHERE a.localiza = '.$dblocaliza;
			$this->db->query($mSQL);
			$rt = array('status' => 'A','mensaje' => 'Habitacion asociada exitosamente, puede asociar otra o salir.','pk' => null);
		} else {
			$rt = array('status' => 'B','mensaje' => 'Habitacion ocupada','pk'=> null);
			echo json_encode($rt);
			return false;
		}
		logusu('HRES','Duplicada reservacion '.$localiza);
		hlogusu($localiza,'Duplicada Reservacion: '.$hres['habit'].' con '.$habit,$observa);
		echo json_encode($rt);

	}

	//******************************************************************
	// Vincular habitacion ocupada  
	function vincula(){
		$localiza = $this->input->post('localiza');
		$lochabit = $this->input->post('habit');
		$observa  = $this->input->post('observa');
		$huesped  = $this->input->post('huesped');

		if ( empty($observa) ){
			$rt=array('status' => 'B','mensaje' => 'Debe colocar el motivo en la observacion','pk'=> null);
			echo json_encode($rt);
			return false;
		}

		$dblocaliza  = $this->db->escape($localiza);
		$dblochabit  = $this->db->escape($lochabit);
		
		$hres      = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$hresdes   = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblochabit.' AND checkin>0 AND checkout=0');
		
		$habit     = $hresdes['habit'];
		$locades   = $hresdes['localiza'];
		$dblocades = $this->db->escape($hresdes['localiza']);

		if ( empty($hresdes) ){
			$rt=array('status'  => 'B','mensaje' => 'Localizador invalido, intente de nuevo','pk' => null);
			echo json_encode($rt);
			return false;
		}

		if ( !empty($hres['master']) ){
			$mahabi = $this->datasis->dameval('SELECT habit FROM hres WHERE localiza="'.$hres['master'].'"');
			$rt=array('status'  => 'B','mensaje' => 'Habitacion ya vinculada con la '.$mahabi,'pk' => null);
			echo json_encode($rt);
			return false;
		}

		$mSQL = 'UPDATE hres SET master='.$dblocaliza.' WHERE localiza='.$dblocades;
		$this->db->query($mSQL);

		$rt=array('status' => 'A','mensaje' => 'Habitaciones vinculadas exitosamente','pk' => null);
		echo json_encode($rt);
		logusu('HRES','Asociacion de habitacion '.$localiza);
		hlogusu($localiza,'Vinculacion de Habitacion: '.$localiza.' con '.$locades,$observa);
	}

	//******************************************************************
	// Busca las habitaciones asociables (Menu de Reservaciones)
	function asociables($localiza){
		$mSQL = "
		SELECT localiza, CONCAT(MID(localiza,3,6),' ', DATE_FORMAT(fecha_in,'%d/%m/%Y'),' ', nombre,' ', apellido) descrip
		FROM hres
		WHERE checkout=0 AND 
			  fecha_in>=CURDATE() AND
			  (master = '' OR master IS NULL) AND 
			  localiza<>'${localiza}'
		ORDER BY localiza ";
		$habita = $this->datasis->llenaopciones($mSQL, true, 'mhabita1','width:300px;');
		$habita = str_replace('"',"'",$habita);
		echo $habita;
	}


	//******************************************************************
	// Busca las habitaciones asociables (Menu de Huespedes)
	function vinculables($localiza){
		$mSQL = "
		SELECT localiza, CONCAT(habit,' ', fecha_in,' ', nombre,' ', apellido) descrip
		FROM hres
		WHERE checkout=0 AND 
			  checkin>0 AND
			  (master = '' OR master IS NULL) AND 
			  localiza<>'${localiza}'
		ORDER BY habit, fecha_in";
		$habita = $this->datasis->llenaopciones($mSQL, true, 'mhabita1','width:300px;');
		$habita = str_replace('"',"'",$habita);
		echo $habita;
	}


	//******************************************************************
	// Busca las habitaciones dsiponibles para duplicar (Menu de Reservaciones)
	function habides($localiza){
		$hres = $this->datasis->damereg('SELECT fecha_in, fecha_ou FROM hres WHERE localiza="'.$localiza.'"');
		$mSQL = '
			SELECT a.habit, CONCAT(a.habit," ", a.descrip) desca, b.localiza
			FROM habi a
			LEFT JOIN hres b ON a.habit=b.habit 
				AND b.checkout = 0 
				AND b.fecha_in < "'.$hres['fecha_ou'].'" 
				AND b.fecha_ou > "'.$hres['fecha_in'].'" 
			WHERE a.status = "A" AND a.comodin = "N"
			HAVING localiza IS NULL
			ORDER BY habit';
		$habita = $this->datasis->llenaopciones($mSQL, true, 'mhabita2','width:300px;');
		$habita = str_replace('"',"'",$habita);
		echo $habita;
	}

	//******************************************************************
	// Cambio de tarifa
	function tarifa(){
		$id     = intval($this->input->post('id'));
		$dbid   = $this->db->escape($id);
		$tarifa = $this->input->post('tarifa');
		$hres  = $this->datasis->damereg('SELECT * FROM hres WHERE id='.$dbid);

		if ( $id == 0 ){
			$rt=array('status'  => 'B','mensaje' => 'Elija un huesped','pk' => null);
			echo json_encode($rt);
			return false;
		}

		$prec = $this->datasis->damereg('SELECT * FROM prec WHERE lista="'.$hres['lista'].'" AND codigo="'.$tarifa.'"');

		$montop = round($prec['precio']*(100-$hres['descu'])/100,2);

		$data = array();
		$data['tarifa'] = $tarifa;
		$data['montop'] = $montop;
		
		//$data['observa1'] = $observa;
		$this->db->where('id', $id);
		$this->db->update('hres',$data);

		$rt=array('status' => 'A','mensaje' => 'Tarifa cambiada','pk' => null);
		echo json_encode($rt);
	}

	//******************************************************************
	// Crea Cliente ciudad
	function creacliciu(){
		$codcli = 'CCIUD';
		$encon  = $this->datasis->dameval('SELECT COUNT(*) FROM scli WHERE cliente="'.$codcli.'"');
		if ( $encon == 0 ){
			$cliente = $codcli;
			$data    = array();
			$data['cliente']  = $codcli;
			$data['rifci']    = 'V00000000';
			$data['nombre']   = 'CUENTA CIUDAD';
			$data['grupo']    = $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"');
			$data['dire11']   = 'HOTEL';
			$data['telefono'] = '';
			$data['ciudad1']  = $this->datasis->traevalor('CIUDAD');
			$data['tiva']     = 'N';
			$data['zona']     = $this->datasis->traevalor('ZONAXDEFECTO');
			$data['email']    = '';
			$data['tipo']     = '1';
			$data['credito']  = 'N';
			$data['limite']   = '0';
			$this->db->insert('scli',$data);
		}
		return $codcli;
	}

	//******************************************************************
	// Marca hcon
	function marcahcon($id){
		$id = intval($id);
		$actual = $this->datasis->dameval('SELECT marca FROM hcon WHERE id='.$id);
		if ($actual == 'S') 
			$this->db->query('UPDATE hcon SET marca="N" WHERE id='.$id);
		else
			$this->db->query('UPDATE hcon SET marca="S" WHERE id='.$id);
	}

	//******************************************************************
	// Cargos compuestos Lavanderia minibar etc
	function cargocomp($grupo='', $localiza = 0){
		$this->rapyd->load('datagrid','dataform','fields');
		$dbgrupo  = $this->db->escape($grupo);
		$nomgrup = $this->datasis->dameval('SELECT nom_grup FROM grup WHERE grupo='.$dbgrupo);

		function canti($codigo,$fila,$ccana){
			$campo = new inputField2($codigo, $codigo);
			$campo->status   = 'create';
			$campo->size=10;
			$campo->rule='numeric';
			if ( substr($codigo,0,2) == 'ca'){
				$campo->name = $codigo;
				$campo->id   = $codigo;
				$campo->css_class='inputonlynum';
				$campo->size=6;
				$campo->onchange    = 'totaliza('.$fila.', \''.$codigo.'\')';
				$campo->insertValue = 0;
			} else {
				$campo->name = $codigo.$fila;
				$campo->id   = $codigo.$fila;
				if ($codigo == 'tota') 
					$campo->css_class='inputnum';
				else
					$campo->css_class='inputonlynum';
				
				$campo->insertValue=$ccana;
				$campo->readonly = true;
			}
			$campo->build();
			return $campo->output;
		}

		$grid = new DataGrid($nomgrup);
		$grid->table_id = 'gt'.$grupo;
		$grid->db->_escape_char='';
		$grid->db->_protect_identifiers=false;

		$grid->use_function('canti');
		$grid->db->select('codigo, descrip, round(preciod1,2) precio1 , 0 as cana, 0 as tota');
		$grid->db->from('sinv a');
		$grid->db->where('a.grupo',$grupo);
		$grid->db->where('a.activo','S');
		$grid->db->orderby('a.descrip');

		$cana = 0;
		$grid->column('Codigo',  'codigo'   );
		$grid->column('Descrip', 'descrip'  );

		$grid->column('Precio','<canti>precio1|<#dg_row_id#>|<#precio1#></canti>','align=right');
		$grid->column('Cant',  '<canti>ca<#codigo#>|<#dg_row_id#>|<#cana#></canti>','align=right');
		$grid->column('Total', '<canti>tota|<#dg_row_id#>|<#tota#></canti>','align=right');

		$grid->submit('btnsubmit','Continuar');

		$grid->build();

		$data['script']="
		<script type='text/javascript'>
			function nada(){}
		
			function totaliza(idz,codigo){
				var sum=0;
				var precio = Number($('#precio1'+idz).val());
				var cana   = Number($('#'+codigo).val());
				$('#tota'+idz).val(Number(precio*cana).toFixed(2));
				$(\".inputnum\").each(function(){1
					if($(this).val() !== '')
						sum += Number($(this).val());   
				});
				$(\"#total\").html(nformat(sum,2));
			}
		</script>";

		$data['extras']="<div id='preloader' style='display: none;	position:absolute; left:40%; top:40%; font-family:Verdana, Arial, Helvetica, sans-serif;'>
			<center>".image('loading4.gif')."<br>".image('loadingBarra.gif')."<br>
			<b>Generando . . . </b>
			</center>
		</div>";

		$total = nformat(0.00);
		$botones = "
			<table width='100%'>
				<tr>
					<td width='60%'>&nbsp;</td>
					<td>Total Monto:</td>
					<td align='right'><b><div id='total'>${total}</div></b></td>
				</tr>
			</table>
			</form>
		";

		$data['content'] ="<form action='".site_url('hospitalidad/hres/cargocp/'.$grupo.'/'.$localiza)."' method='post' id='df1'>\n";
		$data['content'].= $grid->output;
		$data['content'].= $botones;
		
		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= '<style type="text/css">#gt'.$grupo.' tr:hover { background-color: #ffff99; }</style>';
		$data['head']   .= script('jquery.js');
		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= phpscript('nformat.js');

		$data['title']   = heading($nomgrup);
		$this->load->view('view_ventanas', $data);
	}


	//******************************************************************
	// Cargos compuestos
	function cargocp($grupo, $localiza){
		$dbgrupo  = $this->db->escape($grupo);
		$mdolar = nformat($this->datasis->tasafechaeu('','oficial'));

		$mSQL = 'SELECT codigo, descrip, preciod1, based1, precio1, base1, iva FROM sinv WHERE grupo ="'.$grupo.'"';
		$query = $this->db->query($mSQL);
		$prod      = array();
		$stotal    = 0;
		$impuesto  = 0;
		$gtotal    = 0;
		$stotald   = 0;
		$impuestod = 0;
		$gtotald   = 0;

		if ($query->num_rows() > 0 ){
			foreach( $query->result() as $row ){
				$cana = $this->input->post('ca'.$row->codigo);
				if ( $cana > 0 ){
					$prod[] = array(
						'codigo'   => $row->codigo, 
						'cana'     => $cana, 
						'precio'   => $row->precio1, 
						'importe'  => $row->precio1*$cana, 
						'base'     => $row->base1*$cana, 
						'preciod'  => $row->preciod1, 
						'imported' => $row->preciod1*$cana, 
						'based'    => $row->based1*$cana 
					); 
					$gtotal   += $row->precio1*$cana;
					$stotal   += $row->base1*$cana;
					$gtotald  += $row->preciod1*$cana;
					$stotald  += $row->based1*$cana;
				}
			}
			$impuesto  = $gtotal -$stotal;				
			$impuestod = $gtotald-$stotald;				
		}

		if ( !empty($prod)){
			$numero  = $this->datasis->fprox_numero('nsnte');
			$transac = $this->datasis->fprox_numero('ntransa');
			$alma    = $this->secu->getalmacen();
			if (empty($alma)) $alma = '0001';

			$mSQL      = 'SELECT * FROM hres WHERE localiza='.$this->db->escape($localiza);
			$hres      = $this->datasis->damereg($mSQL);

			$hgas = $this->datasis->damereg('SELECT * FROM hgas WHERE grupo='.$dbgrupo);
			// Guarda en HCON
			$data = array();
			$data['numa']    = $localiza;
			$data['codigoa'] = $hgas['cod_gas'];
			$data['desca']   = $hgas['descrip'];
			$data['tota']    = $gtotald;
			$data['totab']   = $gtotal;
			$data['fecha']   = date('Y-m-d');
			$data['refe']    = $numero;
			$data['iva']     = $impuestod;
			$data['dollar']  = $mdolar;
			$data['precio']  = '';
			$data['cajero']  = $this->secu->getcajero();
			$data['habit']   = $hres['habit'];
			$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
			$data['usuario'] = $this->session->userdata('usuario');
			$data['fijo']    = 'N';
			$data['imptur']  = 0; //round($mBASE*$hgas['imptur']/100,2);
			$data['fturno']  = date('Y-m-d');
			$data['transac'] = $transac;

			$this->db->insert('hcon', $data);
			$hconid = $this->db->insert_id();
			
			$cod_cli   = $hres['cliente'];
			$observa   = 'CONSUMO DE '.$localiza;
			$dbobserva =  $this->db->escape($observa);
			
			// Pasa SNTE
			$mSQL   = "
			INSERT INTO snte (
				numero, fecha, vende, cod_cli, almacen, nombre, dir_cli, orden, observa, stotal, 
				impuesto, gtotal, stotald, impuestod, gtotald, cajero, tipo, peso, estampa, 
				usuario, hora, transac, localiza, parcial)
			SELECT 
				'${numero}' numero, curdate() fecha, '01' vende, a.cliente cod_cli, 
				'${alma}' almacen, b.nombre, dire1 dir_cli, a.habit orden, 
				${dbobserva} observa, 
				${stotal}    stotal, 
				${impuesto}  impuesto, 
				${gtotal}    gtotal, 
				${stotald}   stotald, 
				${impuestod} impuestod, 
				${gtotald}   gtotald, a.cajero, 
				'C' tipo, 0 peso, curdate() estampa, '".$this->secu->usuario()."' usuario, 
				curtime() hora, '${transac}' transac, '${localiza}' localiza, 'N' parcial
			FROM hres a 
			JOIN scli b ON a.cliente = b.cliente
			WHERE a.localiza=".$this->db->escape($localiza);
			$this->db->query($mSQL);
			$id = $this->db->insert_id();

			foreach($prod AS $linea){
				$sinv = $this->datasis->damereg('SELECT * FROM sinv WHERE codigo='.$this->db->escape($linea['codigo']));
				// Pasa ITSNTE
				$data = array(
					'numero'    => $numero, 
					'codigo'    => $sinv['codigo'], 
					'desca'     => $sinv['descrip'], 
					'cana'      => $linea['cana'], 
					'precio'    => $linea['precio'], 
					'importe'   => $linea['importe'], 
					'preciod'   => $linea['preciod'], 
					'imported'  => $linea['imported'], 
					'iva'       => $sinv['iva'],  
					'mostrado'  => $linea['precio'], 
					'mostradod' => $linea['preciod'],  
					'hcon'      => $hconid 
				);
				$this->db->insert('itsnte',$data);
			}
		}

		$script = "<script>
		function imprinco(){
			window.open('".site_url('formatos/ver/SNTE/'.$id.'/N')."', '_blank', 'width=600,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)');
		}</script>";

		$contenido = file_get_contents('http://localhost/'.site_url('formatos/verhtml/SNTE/'.$id.'/N'));


		$data['script'] =$script;
		$link=anchor('formatos/ver/SNTE/'.$id.'/N','Imprimir');

		$data['content'] =   '<h4>'.$link.'</h4>'.$contenido;

		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= script('jquery.js');
		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= phpscript('nformat.js');

		$data['title']   = 'Cargo creado en la habitacion '.$hres['habit'];
		$this->load->view('view_ventanas', $data);

	}

	//******************************************************************
	// Carga el checkout
	function cargacheck(){
		//Carga las Facturas
		$mSQL = '
		INSERT IGNORE INTO smov (
			cod_cli,numero,nombre,dire1,dire2,tipo_doc,fecha,monto,impuesto,
			abonos, montod,vence,tipo_ref,num_ref,usuario,estampa,hora,transac,
			observa1,montasa,monredu,monadic,tasa,reducida,sobretasa,exento,
			vendedor,reduiva,rebamonto,reteiva, preabonod, localiza)
		SELECT
			"CCIUD" cod_cli,
			a.numero,b.nombre,
			b.dire11 AS dire1,
			b.dire12 AS dire2,
			IF(a.tipo_doc="D","NC","FC") AS tipo_doc,
			a.fecha,
			a.totalg AS monto,
			a.iva    AS impuesto,
			0 AS abonos,
			a.totalgd AS montod,
			a.vence,
			IF(a.tipo_doc="D","DV","FC") AS tipo_ref,
			a.numero AS num_ref,
			a.usuario,
			a.estampa,
			a.hora,
			a.transac,
			"PH" AS observa1,
			a.montasa ,a.monredu ,a.monadic ,a.tasa ,a.reducida ,
			a.sobretasa, a.exento,a.vd,
			a.reduiva,a.rebamonto, 
			ROUND(a.iva*a.totalg/100,2) AS reteiva,
			0 preabonod,
			d.localiza
		FROM sfac AS a
		JOIN scli AS b ON a.cod_cli=b.cliente
		JOIN sfpa AS c ON a.transac = c.transac AND c.tipo="PH"
		JOIN snte AS d ON a.numero=d.factura 
		LEFT JOIN (
			SELECT smov.localiza, smov.tipo_doc, smov.numero 
			FROM smov 
			WHERE smov.tipo_doc="AN" AND cod_cli="CCIUD" AND smov.monto<>smov.abonos
			GROUP BY localiza
		) ee ON ee.localiza=d.localiza
		WHERE a.fecha>=20220101 AND a.tipo_doc="F" AND c.monto=a.totalg AND d.localiza>0 AND ee.localiza IS NOT NULL
		';
		$this->db->query($mSQL);

		// Procesa localizador por localizador
		$mSQL = '
		SELECT localiza, fecha
		FROM smov 
		WHERE tipo_doc="FC" AND cod_cli="CCIUD" AND abonos=0 AND localiza>0';
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0) {
			foreach( $query->result() as  $row ) {
				$dblocaliza = $this->db->escape( $row->localiza );
				$mSQL = "
				SELECT SUM(monto) monto 
				FROM smov 
				WHERE cod_cli='CCIUD' AND tipo_doc='AN' AND localiza=${dblocaliza}
				";
				$monto = $this->datasis->dameval($mSQL);
				if ($monto > 0){
					// Abona
					$mSQL = "UPDATE smov SET abonos=if(monto-abonos>=${monto},abonos+${monto},monto) WHERE tipo_doc in ('AN','FC','ND') AND localiza=${dblocaliza}";
					$this->db->query($mSQL);

					// Carga en itccli
					/*
					$data['numero']   = $efe['numero'];
					$data['tipo_doc'] = $efe['tipo'];
					$data['fecha']    = $efe['fecha'];
					$data['monto']    = $efe['monto'];
					$data['abono']    = $saldoapl;
					$data['numccli']  = $apl['numero'];
					$data['tipoccli'] = $apl['tipo'];
					$data['cod_cli']  = $clipro;
					$data['reteiva']  = '';
					$data['nroriva']  = '';
					$data['emiriva']  = '';
					$data['recriva']  = '';
		
					$mSQLs[] = $this->db->insert_string('itccli', $data);
					$mSQLs[] = 'UPDATE smov SET abonos=abonos+'.$data['abono'].' WHERE id='.$this->db->escape($efe['id']);
					*/

				}
			}
		}
	}


	//******************************************************************
	// Anexo a la reservaciones
	function tabla($id=0){
		$id = intval($id);
		if($id==0){
			$id = isset($_REQUEST['id'])  ? intval($_REQUEST['id']) : 0;
		}

		$salida = 'ID = '.$id;
		if($id > 0){
			// Revisa si tiene la CxC
			$this->revisasmov($id);

			$salida = '';
			$mSQL = "
			SELECT a.cod_cli, a.factura, b.fecha, a.transac, a.localiza, b.numero, b.transac tranfac, b.id facid
			FROM snte AS a 
			LEFT JOIN sfac AS b ON a.factura=b.numero AND b.tipo_doc='F' 
			WHERE a.id=${id} 
			LIMIT 1";

			$rowval  = $this->datasis->damerow($mSQL);
			if(empty($rowval)){
				echo $mSQL;
				return '';
			}

			if(!empty($rowval['fecha'])){
				$salida .= '<div style="font-size:10pt;text-align:left;cursor: pointer;background:#246501;color:white;"  onclick="fconsulta('.$rowval['facid'].')" >Factura: <b>'.$rowval['numero'].'</b> el <b>'.dbdate_to_human($rowval['fecha']).'</b></div>';
			}

			if(!empty($rowval['localiza'])){
				$salida .= '<div style="font-size:10pt;text-align:left;cursor:pointer;background:#190258;color:white;" onclick="impriedo(\''.$rowval['localiza'].'\')" >Localizador <b>'.$rowval['localiza'].'</b></div>';
			}

			$factura   = trim($rowval['factura']);
			$cliente   = trim($rowval['cod_cli']);
			$dbcliente = $this->db->escape($cliente);
			$dbfactura = $this->db->escape($factura);
			$transac   = $rowval['transac'];

			$mSQL  = "SELECT cod_cli, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos, transac FROM smov WHERE cod_cli=${dbcliente} AND abonos<>monto AND tipo_doc<>'AB' ORDER BY fecha DESC";
			$query = $this->db->query($mSQL);
			$saldo = 0;
			if($query->num_rows() > 0){
				$salida .= '<table width=\'100%\' border=1>';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td colspan=\'3\'>Movimiento en Cuentas X Cobrar</td></tr>';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Tp</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';

				foreach ($query->result_array() as $row){
					if ( $rowval['transac'] == $row['transac'] ){
						$salida .= '<tr style="background:#FBEC88;">';
					} else {
						$salida .= '<tr>';
					}
					$salida .= '<td>'.$row['tipo_doc'].'</td>';
					$salida .= '<td>'.$row['numero'].'</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']-$row['abonos']).'</td>';
					$salida .= '</tr>';
					if($row['tipo_doc'] == 'FC' || $row['tipo_doc'] == 'ND' || $row['tipo_doc'] == 'GI' )
						$saldo += $row['monto']-$row['abonos'];
					else
						$saldo -= $row['monto']-$row['abonos'];
				}
				$salida .= '<tr bgcolor=\'#d7c3c7\'><td colspan=\'4\' align=\'center\'>Saldo : <b>'.nformat($saldo).'</b></td></tr>';
				$salida .= '</table>';
			}
			$query->free_result();
		}
		echo $salida;
	}


	//******************************************************************
	// Instala
	function instalar(){
		if (!$this->db->table_exists('hres')) {
			$mSQL="
			CREATE TABLE hres (
				localiza  CHAR(8)   NOT NULL DEFAULT '',
				habit     CHAR(4)       NULL DEFAULT NULL,
				fecha_in  DATE          NULL DEFAULT NULL,
				fecha_ou  DATE          NULL DEFAULT NULL,
				vence     DATE          NULL DEFAULT NULL,
				confirma  CHAR(1)       NULL DEFAULT NULL,
				cedula    CHAR(15)      NULL DEFAULT NULL,
				nacional  CHAR(3)       NULL DEFAULT NULL,
				nombre    CHAR(20)      NULL DEFAULT NULL,
				apellido  CHAR(20)      NULL DEFAULT NULL,
				dire1     CHAR(40)      NULL DEFAULT NULL,
				dire2     CHAR(40)      NULL DEFAULT NULL,
				telefono  CHAR(20)      NULL DEFAULT NULL,
				vehiculo  CHAR(7)       NULL DEFAULT NULL,
				email     CHAR(40)      NULL DEFAULT NULL,
				profesion CHAR(20)      NULL DEFAULT NULL,
				proceden  CHAR(20)      NULL DEFAULT NULL,
				destino   CHAR(20)      NULL DEFAULT NULL,
				motivo    CHAR(5)       NULL DEFAULT NULL,
				transpor  CHAR(5)       NULL DEFAULT NULL,
				equipaje  CHAR(1)       NULL DEFAULT NULL,
				visa      CHAR(1)       NULL DEFAULT NULL,
				vencevi   DATE          NULL DEFAULT NULL,
				edad      INT(11)       NULL DEFAULT NULL,
				civil     CHAR(1)       NULL DEFAULT NULL,
				acompa    INT(11)       NULL DEFAULT NULL,
				tipoh     CHAR(3)       NULL DEFAULT NULL,
				tarifa    CHAR(3)       NULL DEFAULT NULL,
				montop    DECIMAL(17,2) NULL DEFAULT '0.00',
				cargof    INT(11)       NULL DEFAULT NULL,
				comision  CHAR(5)       NULL DEFAULT NULL,
				limite    INT(11)       NULL DEFAULT '0',
				cod_cli   CHAR(5)       NULL DEFAULT NULL,
				nom_cli   CHAR(30)      NULL DEFAULT NULL,
				imptur    CHAR(1)       NULL DEFAULT NULL,
				clipaga   CHAR(1)       NULL DEFAULT NULL,
				observa1  TEXT          NULL DEFAULT NULL,
				observa2  CHAR(55)      NULL DEFAULT NULL,
				checkout  DATE          NULL DEFAULT '0000-00-00',
				checkin   DATE          NULL DEFAULT '0000-00-00',
				cajero    CHAR(5)       NULL DEFAULT NULL,
				num_fac   CHAR(8)       NULL DEFAULT NULL,
				codigo1   CHAR(4)       NULL DEFAULT NULL,
				precio1   DECIMAL(15,2) NULL DEFAULT '0.00',
				codigo2   CHAR(4)       NULL DEFAULT NULL,
				precio2   DECIMAL(15,2) NULL DEFAULT '0.00',
				codigo3   CHAR(4)       NULL DEFAULT NULL,
				precio3   DECIMAL(15,2) NULL DEFAULT '0.00',
				codigo4   CHAR(4)       NULL DEFAULT NULL,
				precio4   DECIMAL(15,2) NULL DEFAULT '0.00',
				codigo5   CHAR(4)       NULL DEFAULT NULL,
				precio5   DECIMAL(15,2) NULL DEFAULT '0.00',
				fecha     DATE          NULL DEFAULT NULL,
				hora      CHAR(8)       NULL DEFAULT NULL,
				dias      CHAR(3)       NULL DEFAULT NULL,
				acoa1     CHAR(20)      NULL DEFAULT NULL,
				acon1     CHAR(20)      NULL DEFAULT NULL,
				acoc1     CHAR(15)      NULL DEFAULT NULL,
				acoi1     CHAR(3)       NULL DEFAULT NULL,
				acov1     CHAR(1)       NULL DEFAULT NULL,
				acoe1     INT(11)       NULL DEFAULT NULL,
				acoa2     CHAR(20)      NULL DEFAULT NULL,
				acon2     CHAR(20)      NULL DEFAULT NULL,
				acoc2     CHAR(15)      NULL DEFAULT NULL,
				acoi2     CHAR(3)       NULL DEFAULT NULL,
				acov2     CHAR(1)       NULL DEFAULT NULL,
				acoe2     INT(11)       NULL DEFAULT NULL,
				acoa3     CHAR(20)      NULL DEFAULT NULL,
				acon3     CHAR(20)      NULL DEFAULT NULL,
				acoc3     CHAR(15)      NULL DEFAULT NULL,
				acoi3     CHAR(3)       NULL DEFAULT NULL,
				acov3     CHAR(1)       NULL DEFAULT NULL,
				acoe3     INT(11)       NULL DEFAULT NULL,
				acoa4     CHAR(20)      NULL DEFAULT NULL,
				acon4     CHAR(20)      NULL DEFAULT NULL,
				acoc4     CHAR(15)      NULL DEFAULT NULL,
				acoi4     CHAR(3)       NULL DEFAULT NULL,
				acov4     CHAR(1)       NULL DEFAULT NULL,
				acoe4     INT(11)       NULL DEFAULT NULL,
				acoa5     CHAR(20)      NULL DEFAULT NULL,
				acon5     CHAR(20)      NULL DEFAULT NULL,
				acoc5     CHAR(15)      NULL DEFAULT NULL,
				acoi5     CHAR(3)       NULL DEFAULT NULL,
				acov5     CHAR(1)       NULL DEFAULT NULL,
				acoe5     INT(11)       NULL DEFAULT NULL,
				formap    CHAR(1)       NULL DEFAULT NULL,
				saldo     DECIMAL(17,2) NULL DEFAULT '0.00',
				deposito  DECIMAL(12,2) NULL DEFAULT '0.00',
				banco     CHAR(2)       NULL DEFAULT NULL,
				monto     DECIMAL(12,2) NULL DEFAULT '0.00',
				montodo   DECIMAL(12,2) NULL DEFAULT '0.00',
				precio    DOUBLE(12,2)  NULL DEFAULT '0.00',
				oferta    CHAR(1)       NULL DEFAULT 'N',
				garantia  DECIMAL(12,2) NULL DEFAULT '0.00',
				fturno    DATE          NULL DEFAULT '0000-00-00',
				id        INT(11) NOT   NULL AUTO_INCREMENT,
				iva10     CHAR(1)       NULL DEFAULT 'N',
				rebaiva   DECIMAL(17,2) NULL DEFAULT '0.00',
				rebamonto DECIMAL(17,2) NULL DEFAULT '0.00',
				transac   VARCHAR(8)    NULL DEFAULT NULL,
				cliente   VARCHAR(5)    NULL DEFAULT NULL COMMENT 'Codigo de cliente',
				descu     DECIMAL(10,2) NULL DEFAULT NULL,
				nacio     DATE          NULL DEFAULT NULL,
				master    VARCHAR(8)    NULL DEFAULT NULL,
				ninos     INT(11)       NULL DEFAULT NULL,
				infantes  INT(11)       NULL DEFAULT NULL,
				parcial   CHAR(1)       NULL DEFAULT NULL,
				usuario   VARCHAR(12)   NULL DEFAULT NULL,
				credito   VARCHAR(1)    NULL DEFAULT '0',
				lista     VARCHAR(20)   NULL DEFAULT NULL,
				camaad    INT(11)       NULL DEFAULT NULL,
				desayuno  INT(11)       NULL DEFAULT NULL,
				codesa    VARCHAR(15)   NULL DEFAULT '',
				desayunon INT(11)       NULL DEFAULT NULL,
				codesan   VARCHAR(15)   NULL DEFAULT '',
				grupo     VARCHAR(4)    NULL DEFAULT '',
			PRIMARY KEY (id),
			UNIQUE INDEX localizador (localiza),
			INDEX habitaout (habit, fecha_ou),
			INDEX fecha_in  (fecha_in),
			INDEX checkout  (checkout),
			INDEX factura   (num_fac)
			)
			COMMENT='Reservas'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);
		}

		$campos = $this->db->list_fields('hres');
		if ( !in_array('id', $campos) ) {
			$mSQL = '
			ALTER TABLE hres
				ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER fturno,
				DROP PRIMARY KEY,
				ADD UNIQUE INDEX localizador (localiza),
				ADD PRIMARY KEY (id);';
			$this->db->query($mSQL);
		};

		if(!in_array('transac',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN transac   VARCHAR(8)');
		if(!in_array('descu',     $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN descu     DECIMAL(10,2) NULL DEFAULT "0"');
		if(!in_array('nacio',     $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN nacio     DATE');
		if(!in_array('ninos',     $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN ninos     INT(11)');
		if(!in_array('infantes',  $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN infantes  INT(11)');
		if(!in_array('master',    $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN master    VARCHAR(8)');
		if(!in_array('parcial',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN parcial   CHAR(1)');
		if(!in_array('usuario',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN usuario   VARCHAR(12)');
		if(!in_array('credito',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN credito   VARCHAR(1) ');
		if(!in_array('camaad',    $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN camaad    INT(11)      NULL DEFAULT "0"');
		if(!in_array('desayuno',  $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN desayuno  INT(11)      NULL DEFAULT "0"');
		if(!in_array('codesa',    $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN codesa    VARCHAR(15)  NULL DEFAULT ""');
		if(!in_array('desayunon', $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN desayunon INT(11)      NULL DEFAULT "0"');
		if(!in_array('codesan',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN codesan   VARCHAR(15)  NULL DEFAULT ""');
		if(!in_array('grupo',     $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN grupo     VARCHAR(4)   NULL DEFAULT ""');
		if(!in_array('walkin',    $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN walkin    VARCHAR(1)   NULL DEFAULT "N"');
		if(!in_array('early',     $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN early     VARCHAR(1)   NULL DEFAULT "N"');

		if(!in_array('pcamaad',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN pcamaad  DECIMAL(15,2) NULL DEFAULT "0"');
		if(!in_array('pcodesa',   $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN pcodesa  DECIMAL(15,2) NULL DEFAULT "0"');
		if(!in_array('pcodesan',  $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN pcodesan DECIMAL(15,2) NULL DEFAULT "0"');
		if(!in_array('origenrs',  $campos)) $this->db->query('ALTER TABLE hres ADD COLUMN origenrs varCHAR(2)    NULL DEFAULT "TF"');

		if(!in_array('lista',    $campos)) {
			$this->db->query('ALTER TABLE hres ADD COLUMN lista VARCHAR(20)');
			$this->db->query('UPDATE hres SET lista="GENERAL" WHERE lista IS NULL');
		}

		$this->db->query("INSERT IGNORE INTO hgas SET cod_gas='HABI', descrip='VENTA DE HABITACIONES'");

		if(!in_array('cliente', $campos)) 
			$this->db->query('ALTER TABLE hres ADD COLUMN cliente VARCHAR(5) NULL COMMENT "Codigo de cliente"');
			
		if ( !$this->datasis->iscampo('nacion','id') ) {
			$mSQL = '
			ALTER TABLE nacion
				ADD COLUMN id INT NULL AUTO_INCREMENT AFTER pais,
				DROP PRIMARY KEY,
				ADD UNIQUE INDEX codigop (codigo),
				ADD PRIMARY KEY (id);';
			$this->db->query($mSQL);
		};

		$campos=$this->db->list_fields('hcon');
		if(!in_array('transac', $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN transac VARCHAR(8)');
		if(!in_array('totab',   $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN totab   DECIMAL(17,2)');
		if(!in_array('ivab',    $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN ivab    DECIMAL(17,2)');
		if(!in_array('estampa', $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN estampa DATE NULL DEFAULT CURDATE()');
		if(!in_array('usuario', $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN usuario VARCHAR(12) NULL DEFAULT NULL');
		if(!in_array('factura', $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN factura VARCHAR(8) NULL DEFAULT NULL');
		if(!in_array('idrela',  $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN idrela  INT NULL DEFAULT 0');
		if(!in_array('id',      $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN id      INT NULL AUTO_INCREMENT AFTER factura, ADD PRIMARY KEY (id)');
		if(!in_array('atota',   $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN atota   DECIMAL(17,2) NULL DEFAULT 0');
		if(!in_array('atotab',  $campos)) $this->db->query('ALTER TABLE hcon ADD COLUMN atotab  DECIMAL(17,2) NULL DEFAULT 0');

		$campos = $this->db->list_fields('snte');
		if(!in_array('localiza', $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN localiza VARCHAR(8) NULL DEFAULT NULL COMMENT "LOCALIZADOR DE HOTEL"');

		$campos = $this->db->list_fields('itsnte');
		if(!in_array('hcon',        $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN hcon INT(11) NULL DEFAULT "0" COMMENT "Enlace con el Hotel"');

		if (!$this->db->table_exists('hreseli')) {
			$mSQL="
			CREATE TABLE hreseli (
				localiza  CHAR(8)   NOT NULL DEFAULT '',
				habit     CHAR(4)       NULL DEFAULT NULL,
				fecha_in  DATE          NULL DEFAULT NULL,
				fecha_ou  DATE          NULL DEFAULT NULL,
				vence     DATE          NULL DEFAULT NULL,
				confirma  CHAR(1)       NULL DEFAULT NULL,
				cedula    CHAR(15)      NULL DEFAULT NULL,
				nacional  CHAR(3)       NULL DEFAULT NULL,
				nombre    CHAR(20)      NULL DEFAULT NULL,
				apellido  CHAR(20)      NULL DEFAULT NULL,
				dire1     CHAR(40)      NULL DEFAULT NULL,
				dire2     CHAR(40)      NULL DEFAULT NULL,
				telefono  CHAR(20)      NULL DEFAULT NULL,
				vehiculo  CHAR(7)       NULL DEFAULT NULL,
				email     CHAR(40)      NULL DEFAULT NULL,
				profesion CHAR(20)      NULL DEFAULT NULL,
				proceden  CHAR(20)      NULL DEFAULT NULL,
				destino   CHAR(20)      NULL DEFAULT NULL,
				motivo    CHAR(5)       NULL DEFAULT NULL,
				transpor  CHAR(5)       NULL DEFAULT NULL,
				equipaje  CHAR(1)       NULL DEFAULT NULL,
				visa      CHAR(1)       NULL DEFAULT NULL,
				vencevi   DATE          NULL DEFAULT NULL,
				edad      INT(11)       NULL DEFAULT NULL,
				civil     CHAR(1)       NULL DEFAULT NULL,
				acompa    INT(11)       NULL DEFAULT NULL,
				tipoh     CHAR(3)       NULL DEFAULT NULL,
				tarifa    CHAR(3)       NULL DEFAULT NULL,
				montop    DECIMAL(17,2) NULL DEFAULT '0.00',
				cargof    INT(11)       NULL DEFAULT NULL,
				comision  CHAR(5)       NULL DEFAULT NULL,
				limite    INT(11)       NULL DEFAULT '0',
				cod_cli   CHAR(5)       NULL DEFAULT NULL,
				nom_cli   CHAR(30)      NULL DEFAULT NULL,
				imptur    CHAR(1)       NULL DEFAULT NULL,
				clipaga   CHAR(1)       NULL DEFAULT NULL,
				observa1  TEXT          NULL DEFAULT NULL,
				observa2  CHAR(55)      NULL DEFAULT NULL,
				checkout  DATE          NULL DEFAULT '0000-00-00',
				checkin   DATE          NULL DEFAULT '0000-00-00',
				cajero    CHAR(5)       NULL DEFAULT NULL,
				num_fac   CHAR(8)       NULL DEFAULT NULL,
				codigo1   CHAR(4)       NULL DEFAULT NULL,
				precio1   DECIMAL(15,2) NULL DEFAULT '0.00',
				codigo2   CHAR(4)       NULL DEFAULT NULL,
				precio2   DECIMAL(15,2) NULL DEFAULT '0.00',
				codigo3   CHAR(4)       NULL DEFAULT NULL,
				precio3   DECIMAL(15,2) NULL DEFAULT '0.00',
				codigo4   CHAR(4)       NULL DEFAULT NULL,
				precio4   DECIMAL(15,2) NULL DEFAULT '0.00',
				codigo5   CHAR(4)       NULL DEFAULT NULL,
				precio5   DECIMAL(15,2) NULL DEFAULT '0.00',
				fecha     DATE          NULL DEFAULT NULL,
				hora      CHAR(8)       NULL DEFAULT NULL,
				dias      CHAR(3)       NULL DEFAULT NULL,
				acoa1     CHAR(20)      NULL DEFAULT NULL,
				acon1     CHAR(20)      NULL DEFAULT NULL,
				acoc1     CHAR(15)      NULL DEFAULT NULL,
				acoi1     CHAR(3)       NULL DEFAULT NULL,
				acov1     CHAR(1)       NULL DEFAULT NULL,
				acoe1     INT(11)       NULL DEFAULT NULL,
				acoa2     CHAR(20)      NULL DEFAULT NULL,
				acon2     CHAR(20)      NULL DEFAULT NULL,
				acoc2     CHAR(15)      NULL DEFAULT NULL,
				acoi2     CHAR(3)       NULL DEFAULT NULL,
				acov2     CHAR(1)       NULL DEFAULT NULL,
				acoe2     INT(11)       NULL DEFAULT NULL,
				acoa3     CHAR(20)      NULL DEFAULT NULL,
				acon3     CHAR(20)      NULL DEFAULT NULL,
				acoc3     CHAR(15)      NULL DEFAULT NULL,
				acoi3     CHAR(3)       NULL DEFAULT NULL,
				acov3     CHAR(1)       NULL DEFAULT NULL,
				acoe3     INT(11)       NULL DEFAULT NULL,
				acoa4     CHAR(20)      NULL DEFAULT NULL,
				acon4     CHAR(20)      NULL DEFAULT NULL,
				acoc4     CHAR(15)      NULL DEFAULT NULL,
				acoi4     CHAR(3)       NULL DEFAULT NULL,
				acov4     CHAR(1)       NULL DEFAULT NULL,
				acoe4     INT(11)       NULL DEFAULT NULL,
				acoa5     CHAR(20)      NULL DEFAULT NULL,
				acon5     CHAR(20)      NULL DEFAULT NULL,
				acoc5     CHAR(15)      NULL DEFAULT NULL,
				acoi5     CHAR(3)       NULL DEFAULT NULL,
				acov5     CHAR(1)       NULL DEFAULT NULL,
				acoe5     INT(11)       NULL DEFAULT NULL,
				formap    CHAR(1)       NULL DEFAULT NULL,
				saldo     DECIMAL(17,2) NULL DEFAULT '0.00',
				deposito  DECIMAL(12,2) NULL DEFAULT '0.00',
				banco     CHAR(2)       NULL DEFAULT NULL,
				monto     DECIMAL(12,2) NULL DEFAULT '0.00',
				montodo   DECIMAL(12,2) NULL DEFAULT '0.00',
				precio    DOUBLE(12,2)  NULL DEFAULT '0.00',
				oferta    CHAR(1)       NULL DEFAULT 'N',
				garantia  DECIMAL(12,2) NULL DEFAULT '0.00',
				fturno    DATE          NULL DEFAULT '0000-00-00',
				id        INT(11) NOT   NULL AUTO_INCREMENT,
				iva10     CHAR(1)       NULL DEFAULT 'N',
				rebaiva   DECIMAL(17,2) NULL DEFAULT '0.00',
				rebamonto DECIMAL(17,2) NULL DEFAULT '0.00',
				transac   VARCHAR(8)    NULL DEFAULT NULL,
				cliente   VARCHAR(5)    NULL DEFAULT NULL COMMENT 'Codigo de cliente',
				descu     DECIMAL(10,2) NULL DEFAULT NULL,
				nacio     DATE          NULL DEFAULT NULL,
				master    VARCHAR(8)    NULL DEFAULT NULL,
				ninos     INT(11)       NULL DEFAULT NULL,
				infantes  INT(11)       NULL DEFAULT NULL,
				parcial   CHAR(1)       NULL DEFAULT NULL,
				usuario   VARCHAR(12)   NULL DEFAULT NULL,
				credito   VARCHAR(1)    NULL DEFAULT '0',
				lista     VARCHAR(20)   NULL DEFAULT NULL,
				camaad    INT(11)       NULL DEFAULT NULL,
				desayuno  INT(11)       NULL DEFAULT NULL,
				grupo     VARCHAR(4)    NULL DEFAULT '',
				codesa    VARCHAR(15)   NULL DEFAULT '',
				eliminada DATE          NULL DEFAULT NULL,
				horaeli   CHAR(8)       NULL DEFAULT NULL,
				PRIMARY KEY (id),
				UNIQUE INDEX localizador (localiza),
				INDEX habitaout (habit, fecha_ou),
				INDEX fecha_in  (fecha_in),
				INDEX checkout  (checkout),
				INDEX factura   (num_fac)
			)
			COMMENT='Reservas Eliminadas'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);

		}
		
		// Origenes
		if(!$this->db->table_exists('horigen')){
			$mSQL='
			CREATE TABLE horigen (
				origen   VARCHAR(2)  NULL DEFAULT NULL,
				descrip  VARCHAR(20) NULL DEFAULT NULL,
				id       INT(10) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX iorigen (origen)
			)
			COMMENT= "Origenes de reservaciones "
			ENGINE = MyISAM';
			$this->db->query($mSQL);
			// Agregar por defecto
			$this->db->query("INSERT INTO horigen (origen, descrip) VALUES ('TF' , 'TELEFONO')");
			$this->db->query("INSERT INTO horigen (origen, descrip) VALUES ('WI' , 'WALK IN')");
			$this->db->query("INSERT INTO horigen (origen, descrip) VALUES ('WW' , 'PAGINA WEB')");
			$this->db->query("INSERT INTO horigen (origen, descrip) VALUES ('EM' , 'EMAIL')");
		}

	}
}
/*

SELECT localiza, cod_cli, nombre, tipo_doc, numero, fecha, sum(monto*if(tipo_doc='AN',-1,1)) monto
FROM smov
WHERE fecha>20210100 AND cod_cli='CCIUD' AND MID(localiza,1,1)='0'
GROUP BY localiza
WITH ROLLUP 
#HAVING monto=0
* ;
SELECT * FROM smov WHERE localiza='00006098'

/*
1.- Al cerrar cuenta enviar a cxc la factura y abonar los anticipos
2.- Si queda saldo generar una NC y una ND a CCIU
3.- Reintegro directo en aplicacion de anticipo 
4.- Las formas de pago que vayan a la caja asignada
5.- En hotel generar la cxp de IGTF cuando se abona en $ 
 
 
28/12/2023
1 WALKIN
2 EARLY CHECKIN
3 LATE CHECKOUT  (CAMBIO POR EL CARGO DE HABITACION
4 PAQUETES FERIALES CON DESDE HASTA
5 FORECAST CON GRAFICOS

* 
*/

