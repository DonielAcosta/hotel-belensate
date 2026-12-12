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

	function Hres(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'HRES', $ventana=0, $this->titp  );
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

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '600' );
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
		$grid->label('Acompa');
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

/*
		$grid->addField('acoa1');
		$grid->label('Acoa1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('acon1');
		$grid->label('Acon1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('acoc1');
		$grid->label('Acoc1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('acoi1');
		$grid->label('Acoi1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('acov1');
		$grid->label('Acov1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('acoe1');
		$grid->label('Acoe1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('acoa2');
		$grid->label('Acoa2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('acon2');
		$grid->label('Acon2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('acoc2');
		$grid->label('Acoc2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('acoi2');
		$grid->label('Acoi2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('acov2');
		$grid->label('Acov2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('acoe2');
		$grid->label('Acoe2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('acoa3');
		$grid->label('Acoa3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('acon3');
		$grid->label('Acon3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('acoc3');
		$grid->label('Acoc3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('acoi3');
		$grid->label('Acoi3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('acov3');
		$grid->label('Acov3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('acoe3');
		$grid->label('Acoe3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('acoa4');
		$grid->label('Acoa4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('acon4');
		$grid->label('Acon4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('acoc4');
		$grid->label('Acoc4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('acoi4');
		$grid->label('Acoi4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('acov4');
		$grid->label('Acov4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('acoe4');
		$grid->label('Acoe4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('acoa5');
		$grid->label('Acoa5');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('acon5');
		$grid->label('Acon5');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('acoc5');
		$grid->label('Acoc5');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('acoi5');
		$grid->label('Acoi5');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('acov5');
		$grid->label('Acov5');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('acoe5');
		$grid->label('Acoe5');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('formap');
		$grid->label('Formap');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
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


		$grid->addField('deposito');
		$grid->label('Deposito');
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


		$grid->addField('banco');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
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


		$grid->addField('montodo');
		$grid->label('Montodo');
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


		$grid->addField('precio');
		$grid->label('Precio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('oferta');
		$grid->label('Oferta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('garantia');
		$grid->label('Garantia');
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


		$grid->addField('fturno');
		$grid->label('Fturno');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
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
	//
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
		$fecha = '';
		$habit = '';
		if ( $this->uri->total_segments()== 6 && $this->uri->segment(4) == 'create' ){
			$fecha = $this->uri->segment(6);
			$habit = $this->uri->segment(5);
		}
		$this->rapyd->load('dataedit');
		$script = '
		$(function() {';
		if ( $fecha == '' )
			$script .= '$("#fecha_in").datepicker({dateFormat:"dd/mm/yy"});';
			
		$script .= '
			$("#fecha_ou").datepicker({dateFormat:"dd/mm/yy"});
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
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


		$edit = new DataEdit('', 'hres');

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

		$edit->localiza = new inputField('Localiza','localiza');
		$edit->localiza->size = 10;
		$edit->localiza->mode='autohide';
		$edit->localiza->maxlength=8;
		$edit->localiza->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->localiza->when=array('show','modify');

		$edit->fecha_in = new dateonlyField('Entrada','fecha_in');
		$edit->fecha_in->rule='chfecha';
		$edit->fecha_in->calendar=false;
		$edit->fecha_in->size =10;
		$edit->fecha_in->maxlength =8;
		$edit->fecha_in->mode='autohide';
		if ( $fecha > 0 ){
			$edit->fecha_in->insertValue = $fecha;
			$edit->fecha_in->readonly = true;
		}else
			$edit->fecha_in->insertValue = date('Y-m-d');

		$edit->fecha_ou = new dateonlyField('Salida','fecha_ou');
		$edit->fecha_ou->rule='chfecha';
		$edit->fecha_ou->calendar=false;
		$edit->fecha_ou->size =10;
		$edit->fecha_ou->maxlength =8;
		$edit->fecha_ou->rule = "required";
		$edit->fecha_ou->insertValue = date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")+1, date("Y")));
		$edit->fecha_ou->mode='autohide';

		$edit->dias = new inputField('Dias','dias');
		$edit->dias->rule='';
		$edit->dias->size =5;
		$edit->dias->maxlength =3;

		$edit->habit = new inputField('Habitacion '.$habit,'habit');
		$edit->habit->rule='';
		$edit->habit->size =6;
		$edit->habit->maxlength =4;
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

		$edit->cedula = new inputField('Cedula','cedula');
		$edit->cedula->rule = 'trim|strtoupper|chci';
		$edit->cedula->maxlength =15;
		$edit->cedula->size =15;

		$edit->nacional = new inputField('Nacional','nacional');
		$edit->nacional->rule='';
		$edit->nacional->size =5;
		$edit->nacional->maxlength =3;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =32;
		$edit->nombre->maxlength =40;

		$edit->apellido = new inputField('Apellido','apellido');
		$edit->apellido->rule='';
		$edit->apellido->size =32;
		$edit->apellido->maxlength =40;

		$edit->telefono = new inputField('Telefono','telefono');
		$edit->telefono->rule='';
		$edit->telefono->size =22;
		$edit->telefono->maxlength =20;

		$edit->email = new inputField('Email','email');
		$edit->email->rule='';
		$edit->email->size =22;
		$edit->email->maxlength =40;

		$edit->confirma = new checkboxField('Confirmada', 'confirma', 'S','N');
		$edit->confirma->insertValue='N';
		$edit->confirma->rule='enum[S,N]';

		$edit->cod_cli = new inputField('Codigo','cod_cli');
		$edit->cod_cli->rule='';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =5;

		$edit->nom_cli = new inputField('Nombre','nom_cli');
		$edit->nom_cli->rule='';
		$edit->nom_cli->size =52;
		$edit->nom_cli->maxlength =50;

		$edit->observa1 = new textareaField('Observa1','observa1');
		$edit->observa1->rule = 'trim';
		$edit->observa1->cols = 72;
		$edit->observa1->rows = 2;

		$edit->observa2 = new inputField('Observa2','observa2');
		$edit->observa2->rule='';
		$edit->observa2->size =57;
		$edit->observa2->maxlength =55;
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
			$data['content']  =  $this->load->view('view_hres', $conten, false);
		}
	}



	//******************************************************************
	// Edicion 
	function checkin(){
		$fecha = '';
		$habit = '';
		$id = 0;
		if ( $this->uri->total_segments()== 6 && $this->uri->segment(4) == 'modify' ){
			$fecha = $this->db->escape($this->uri->segment(6));
			$habit = $this->db->escape($this->uri->segment(5));
			//BUSCA EL id
			$mSQL = 'SELECT id FROM hres WHERE checkin = "0000-00-00" AND habit='.$habit.' AND fecha_in<=curdate() AND fecha_ou >='.$fecha;
			memowrite($mSQL);
			$id = $this->datasis->dameval($mSQL);
			redirect('hospitalidad/hres/checkin/modify/'.$id);
		}
		$idres = $this->uri->segment($this->uri->total_segments());

		//Busca si ya hizo checkin
		$checkin = $this->datasis->dameval('SELECT checkin+0 FROM hres WHERE id='.$this->db->escape($idres));
		if ( $checkin > 0 ){
			echo "<h1>Entrada ya registrada (check In)</h1> ";
			return false;	
		}

		$this->rapyd->load('dataedit');
		$script = '
		$(function() {
			$("#fecha_in").datepicker({dateFormat:"dd/mm/yy"});
			$("#fecha_ou").datepicker({dateFormat:"dd/mm/yy"});
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
			$("#vencevi").datepicker({dateFormat:"dd/mm/yy"});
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


		$edit = new DataEdit('', 'hres');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_icheck');
		$edit->post_process('update','_post_ucheck');
		$edit->post_process('delete','_post_dcheck');
		$edit->pre_process('insert', '_pre_icheck' );
		$edit->pre_process('update', '_pre_ucheck' );
		$edit->pre_process('delete', '_pre_dcheck' );

		$edit->localiza = new inputField('Localiza ','localiza');
		$edit->localiza->size = 10;
		$edit->localiza->mode='autohide';
		$edit->localiza->maxlength=8;
		$edit->localiza->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->localiza->when=array('show','modify');

		$edit->fecha_in = new dateonlyField('Entrada','fecha_in');
		$edit->fecha_in->rule='chfecha';
		$edit->fecha_in->calendar=false;
		$edit->fecha_in->size =10;
		$edit->fecha_in->maxlength =8;
		$edit->fecha_in->insertValue = date('Y-m-d');
		//$edit->fecha_in->readonly = true;

		$edit->fecha_ou = new dateonlyField('Salida','fecha_ou');
		$edit->fecha_ou->rule='chfecha';
		$edit->fecha_ou->calendar=false;
		$edit->fecha_ou->size =10;
		$edit->fecha_ou->maxlength =8;
		$edit->fecha_ou->insertValue = date("Y-m-d",mktime(0, 0, 0, date("m"), date("d")+1, date("Y")));
		//$edit->fecha_ou->readonly = true;

		$edit->habit = new inputField('Habitacion','habit');

		$edit->habit->size =6;
		$edit->habit->maxlength =4;
		$edit->habit->readonly = true;

		$edit->confirma = new checkboxField('Confirmada', 'confirma', 'S','N');
		$edit->confirma->insertValue='N';
		$edit->confirma->rule='enum[S,N]';
		//$edit->confirma->readonly = true;

		$edit->cedula = new inputField('Cedula','cedula');
		$edit->cedula->rule = 'trim|required|strtoupper|chci';
		$edit->cedula->size = 32;
		$edit->cedula->maxlength =20;

		$edit->nacional = new dropdownField('Nacionalidad','nacional');
		$edit->nacional->option('','Ninguno');
		$edit->nacional->options("SELECT codigo, pais FROM nacion ORDER BY pais");
		$edit->nacional->style = 'width:148px';
		$edit->nacional->updateValue = 'VZL';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =32;
		$edit->nombre->maxlength =40;
		$edit->nombre->rule = "required";

		$edit->apellido = new inputField('Apellido','apellido');
		$edit->apellido->rule='';
		$edit->apellido->size =32;
		$edit->apellido->maxlength =40;
		$edit->apellido->rule = "required";

		$edit->dire1 = new textareaField('Direccion:','dire1');
		$edit->dire1->rule = 'trim';
		$edit->dire1->cols = 42;
		$edit->dire1->rows = 3;

		$edit->dire2 = new inputField('Dire2','dire2');
		$edit->dire2->rule='';
		$edit->dire2->size =42;
		$edit->dire2->maxlength =40;

		$edit->telefono = new inputField('Telefono','telefono');
		$edit->telefono->rule='';
		$edit->telefono->size =22;
		$edit->telefono->maxlength =20;

		$edit->email = new inputField('Email','email');
		$edit->email->rule='';
		$edit->email->size =22;
		$edit->email->maxlength =40;

		$edit->vehiculo = new inputField('Vehiculo','vehiculo');
		$edit->vehiculo->rule='';
		$edit->vehiculo->size =9;
		$edit->vehiculo->maxlength =10;

		$edit->profesion = new inputField('Profesion','profesion');
		$edit->profesion->rule='';
		$edit->profesion->size =22;
		$edit->profesion->maxlength =20;
		$edit->profesion->rule = 'required';

		$edit->proceden = new inputField('Procedencia','proceden');
		$edit->proceden->rule='';
		$edit->proceden->size =32;
		$edit->proceden->maxlength =20;
		$edit->proceden->rule = 'required';

		$edit->destino = new inputField('Destino','destino');
		$edit->destino->rule='';
		$edit->destino->size =32;
		$edit->destino->maxlength =20;
		$edit->destino->rule = 'required';

		$edit->motivo = new dropdownField('Motivo','motivo');
		$edit->motivo->option('','Ninguno');
		$edit->motivo->options("SELECT motivo, descrip FROM moti ORDER BY descrip");
		$edit->motivo->style = 'width:148px';

		$edit->transpor = new dropDownField('Transporte','transpor');
		$edit->transpor->option('T','Terrestre');
		$edit->transpor->option('A','Aereo');
		$edit->transpor->option('M','Maritimo');
		$edit->transpor->option('O','Otros');
		$edit->transpor->style = 'width:200px';
		$edit->transpor->rule  = 'required';

		$edit->equipaje = new checkboxField('Equipaje', 'equipaje', 'S','N');
		$edit->equipaje->insertValue = 'S';
		$edit->equipaje->rule='enum[S,N]';

		$edit->visa = new dropDownField('Tipo de Visa','visa');
		$edit->visa->option('T','Turista');
		$edit->visa->option('R','Residente');
		$edit->visa->option('N','Transeunte');
		$edit->visa->option('O','Otros');
		$edit->visa->style = 'width:90px';

		$edit->vencevi = new dateonlyField('Vencevi','vencevi');
		$edit->vencevi->rule='chfecha';
		$edit->vencevi->calendar=false;
		$edit->vencevi->size =10;
		$edit->vencevi->maxlength =8;

		$edit->edad = new inputField('Edad Actual','edad');
		$edit->edad->rule='integer';
		$edit->edad->css_class='inputonlynum';
		$edit->edad->size =13;
		$edit->edad->maxlength =11;
		$edit->edad->rule = 'required';

		$edit->acompa = new inputField('Acompa','acompa');
		$edit->acompa->rule='integer';
		$edit->acompa->css_class='inputonlynum';
		$edit->acompa->size =4;
		$edit->acompa->maxlength =11;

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
		$edit->civil->style = 'width:90px';
		$edit->civil->rule  = 'required';

		$edit->acompa = new inputField('Nro. Personas','acompa');
		$edit->acompa->rule='integer';
		$edit->acompa->css_class='inputonlynum';
		$edit->acompa->size =4;
		$edit->acompa->maxlength =11;

		$habita = $this->datasis->dameval('SELECT habit FROM hres WHERE id='.$this->db->escape($idres));
		$edit->tarifa = new dropDownField('Tarifa','tarifa');
		//$edit->tarifa->option('','Ninguno');
		$edit->tarifa->options('SELECT a.codigo, concat("Cod. ",a.codigo, " Precio: ", format(a.precio,2)) desca FROM prec a JOIN habi b ON a.tipo=MID(b.tipo,1,1) WHERE b.habit='.$this->db->escape($habita));
		$edit->tarifa->style = 'width:160px';
		$edit->tarifa->rule='require';

		$edit->comision = new inputField('Comisionista','comision');
		$edit->comision->rule='';
		$edit->comision->size =7;
		$edit->comision->maxlength =5;

		$edit->limite = new inputField('Limite de Credito','limite');
		$edit->limite->rule='integer';
		$edit->limite->css_class='inputonlynum';
		$edit->limite->size =13;
		$edit->limite->maxlength =11;

		$edit->cod_cli = new inputField('Codigo','cod_cli');
		$edit->cod_cli->rule='';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =5;

		$edit->nom_cli = new inputField('Nombre','nom_cli');
		$edit->nom_cli->rule='';
		$edit->nom_cli->size =52;
		$edit->nom_cli->maxlength =50;

		$edit->clipaga = new dropDownField('Paga','clipaga');
		$edit->clipaga->option('T','Todos los Consumos');
		$edit->clipaga->option('H','Solo la Habitacion');
		$edit->clipaga->style = 'width:140px';

		$edit->imptur = new checkboxField('Imp. Turistico','imptur','S','S');
		$edit->imptur->insertValue='N';
		$edit->imptur->rule='enum[S,N]';

		$edit->observa1 = new textareaField('Observa1','observa1');
		$edit->observa1->rule = 'trim';
		$edit->observa1->cols = 72;
		$edit->observa1->rows = 2;

		$edit->observa2 = new inputField('Observa2','observa2');
		$edit->observa2->rule='';
		$edit->observa2->size =57;
		$edit->observa2->maxlength =55;

		$edit->formap = new dropDownField('Paga con ','formap');
		$edit->formap->option('A','Abono');
		$edit->formap->option('T','Tarjeta');
		$edit->formap->option('C','Credito');
		$edit->formap->style = 'width:120px';

		$edit->codigo1 = new dropDownField('Cargo 1','codigo1');
		$edit->codigo1->option('','Ninguno');
		$edit->codigo1->options('SELECT cod_gas, descrip FROM hgas ORDER BY descrip');
		$edit->codigo1->style = 'width:180px';

		$edit->precio1 = new inputField('Precio1','precio1');
		$edit->precio1->rule='numeric';
		$edit->precio1->css_class='inputnum';
		$edit->precio1->size =15;
		$edit->precio1->maxlength =15;

		$edit->codigo2 = new dropDownField('Cargo 2','codigo2');
		$edit->codigo2->option('','Ninguno');
		$edit->codigo2->options('SELECT cod_gas, descrip FROM hgas ORDER BY descrip');
		$edit->codigo2->style = 'width:180px';

		$edit->precio2 = new inputField('Precio2','precio2');
		$edit->precio2->rule='numeric';
		$edit->precio2->css_class='inputnum';
		$edit->precio2->size =15;
		$edit->precio2->maxlength =15;

		$edit->codigo3 = new dropDownField('Cargo 3','codigo3');
		$edit->codigo3->option('','Ninguno');
		$edit->codigo3->options('SELECT cod_gas, descrip FROM hgas ORDER BY descrip');
		$edit->codigo3->style = 'width:180px';

		$edit->precio3 = new inputField('Precio3','precio3');
		$edit->precio3->rule='numeric';
		$edit->precio3->css_class='inputnum';
		$edit->precio3->size =15;
		$edit->precio3->maxlength =15;

		$edit->codigo4 = new dropDownField('Cargo 4','codigo4');
		$edit->codigo4->option('','Ninguno');
		$edit->codigo4->options('SELECT cod_gas, descrip FROM hgas ORDER BY descrip');
		$edit->codigo4->style = 'width:180px';

		$edit->precio4 = new inputField('Precio4','precio4');
		$edit->precio4->rule='numeric';
		$edit->precio4->css_class='inputnum';
		$edit->precio4->size =15;
		$edit->precio4->maxlength =15;

		$edit->codigo5 = new dropDownField('Cargo 5','codigo5');
		$edit->codigo5->option('','Ninguno');
		$edit->codigo5->options('SELECT cod_gas, descrip FROM hgas ORDER BY descrip');
		$edit->codigo5->style = 'width:180px';

		$edit->precio5 = new inputField('Precio5','precio5');
		$edit->precio5->rule='numeric';
		$edit->precio5->css_class='inputnum';
		$edit->precio5->size =15;
		$edit->precio5->maxlength =15;

/*
		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
*/

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->acoa1 = new inputField('Acoa1','acoa1');
		$edit->acoa1->rule='';
		$edit->acoa1->size =22;
		$edit->acoa1->maxlength =20;

		$edit->acon1 = new inputField('Acon1','acon1');
		$edit->acon1->rule='';
		$edit->acon1->size =22;
		$edit->acon1->maxlength =20;

		$edit->acoc1 = new inputField('Acoc1','acoc1');
		$edit->acoc1->rule='';
		$edit->acoc1->size =17;
		$edit->acoc1->maxlength =15;

		$edit->acoi1 = new dropdownField('Nacionalidad','acoi1');
		$edit->acoi1->options("SELECT codigo, pais FROM nacion ORDER BY pais");
		$edit->acoi1->style = 'width:148px';
		$edit->acoi1->updateValue = 'VZL';

		$edit->acov1 = new dropDownField('Tipo de Visa','acov1');
		$edit->acov1->option('T','Turista');             
		$edit->acov1->option('R','Residente');           
		$edit->acov1->option('N','Transeunte');          
		$edit->acov1->option('O','Otros');
		$edit->acov1->style = 'width:90px';

		$edit->acoe1 = new dateonlyField('Acoe1','acoe1');
		$edit->acoe1->rule='chfecha';
		$edit->acoe1->calendar=false;
		$edit->acoe1->size =10;
		$edit->acoe1->maxlength =8;

		$edit->acoa2 = new inputField('Acoa2','acoa2');
		$edit->acoa2->rule='';
		$edit->acoa2->size =22;
		$edit->acoa2->maxlength =20;

		$edit->acon2 = new inputField('Acon2','acon2');
		$edit->acon2->rule='';
		$edit->acon2->size =22;
		$edit->acon2->maxlength =20;

		$edit->acoc2 = new inputField('Acoc2','acoc2');
		$edit->acoc2->rule='';
		$edit->acoc2->size =17;
		$edit->acoc2->maxlength =15;

		$edit->acoi2 = new dropdownField('Nacionalidad','acoi2');
		$edit->acoi2->options("SELECT codigo, pais FROM nacion ORDER BY pais");
		$edit->acoi2->style = 'width:148px';
		$edit->acoi2->updateValue = 'VZL';

		$edit->acov2 = new dropDownField('Tipo de Visa','acov2');
		$edit->acov2->option('T','Turista');             
		$edit->acov2->option('R','Residente');           
		$edit->acov2->option('N','Transeunte');          
		$edit->acov2->option('O','Otros');
		$edit->acov2->style = 'width:90px';

		$edit->acoe2 = new dateonlyField('Acoe2','acoe2');
		$edit->acoe2->rule='chfecha';
		$edit->acoe2->calendar=false;
		$edit->acoe2->size =10;
		$edit->acoe2->maxlength =8;

		$edit->acoa3 = new inputField('Acoa3','acoa3');
		$edit->acoa3->rule='';
		$edit->acoa3->size =22;
		$edit->acoa3->maxlength =20;

		$edit->acon3 = new inputField('Acon3','acon3');
		$edit->acon3->rule='';
		$edit->acon3->size =22;
		$edit->acon3->maxlength =20;

		$edit->acoc3 = new inputField('Acoc3','acoc3');
		$edit->acoc3->rule='';
		$edit->acoc3->size =17;
		$edit->acoc3->maxlength =15;

		$edit->acoi3 = new dropdownField('Nacionalidad','acoi3');
		$edit->acoi3->options("SELECT codigo, pais FROM nacion ORDER BY pais");
		$edit->acoi3->style = 'width:148px';
		$edit->acoi3->updateValue = 'VZL';

		$edit->acov3 = new dropDownField('Tipo de Visa','acov3');
		$edit->acov3->option('T','Turista');             
		$edit->acov3->option('R','Residente');           
		$edit->acov3->option('N','Transeunte');          
		$edit->acov3->option('O','Otros');
		$edit->acov3->style = 'width:90px';

		$edit->acoe3 = new dateonlyField('Acoe3','acoe3');
		$edit->acoe3->rule='chfecha';
		$edit->acoe3->calendar=false;
		$edit->acoe3->size =10;
		$edit->acoe3->maxlength =8;

		$edit->acoa4 = new inputField('Acoa4','acoa4');
		$edit->acoa4->rule='';
		$edit->acoa4->size =22;
		$edit->acoa4->maxlength =20;

		$edit->acon4 = new inputField('Acon4','acon4');
		$edit->acon4->rule='';
		$edit->acon4->size =22;
		$edit->acon4->maxlength =20;

		$edit->acoc4 = new inputField('Acoc4','acoc4');
		$edit->acoc4->rule='';
		$edit->acoc4->size =17;
		$edit->acoc4->maxlength =15;

		$edit->acoi4 = new dropdownField('Nacionalidad','acoi4');
		$edit->acoi4->options("SELECT codigo, pais FROM nacion ORDER BY pais");
		$edit->acoi4->style = 'width:148px';
		$edit->acoi4->updateValue = 'VZL';

		$edit->acov4 = new dropDownField('Tipo de Visa','acov4');
		$edit->acov4->option('T','Turista');             
		$edit->acov4->option('R','Residente');           
		$edit->acov4->option('N','Transeunte');          
		$edit->acov4->option('O','Otros');
		$edit->acov4->style = 'width:90px';

		$edit->acoe4 = new dateonlyField('Acoe4','acoe4');
		$edit->acoe4->rule='chfecha';
		$edit->acoe4->calendar=false;
		$edit->acoe4->size =10;
		$edit->acoe4->maxlength =8;

		$edit->acoa5 = new inputField('Acoa5','acoa5');
		$edit->acoa5->rule='';
		$edit->acoa5->size =22;
		$edit->acoa5->maxlength =20;

		$edit->acon5 = new inputField('Acon5','acon5');
		$edit->acon5->rule='';
		$edit->acon5->size =22;
		$edit->acon5->maxlength =20;

		$edit->acoc5 = new inputField('Acoc5','acoc5');
		$edit->acoc5->rule='';
		$edit->acoc5->size =17;
		$edit->acoc5->maxlength =15;

		$edit->acoi5 = new dropdownField('Nacionalidad','acoi5');
		$edit->acoi5->options("SELECT codigo, pais FROM nacion ORDER BY pais");
		$edit->acoi5->style = 'width:148px';
		$edit->acoi5->updateValue = 'VZL';

		$edit->acov5 = new dropDownField('Tipo de Visa','acov5');
		$edit->acov5->option('T','Turista');             
		$edit->acov5->option('R','Residente');           
		$edit->acov5->option('N','Transeunte');          
		$edit->acov5->option('O','Otros');
		$edit->acov5->style = 'width:90px';

		$edit->acoe5 = new dateonlyField('Acoe5','acoe5');
		$edit->acoe5->rule='chfecha';
		$edit->acoe5->calendar=false;
		$edit->acoe5->size =10;
		$edit->acoe5->maxlength =8;

/*
		$edit->saldo = new inputField('Saldo','saldo');
		$edit->saldo->rule='numeric';
		$edit->saldo->css_class='inputnum';
		$edit->saldo->size =19;
		$edit->saldo->maxlength =17;

		$edit->deposito = new inputField('Deposito','deposito');
		$edit->deposito->rule='numeric';
		$edit->deposito->css_class='inputnum';
		$edit->deposito->size =14;
		$edit->deposito->maxlength =12;

		$edit->banco = new inputField('Banco','banco');
		$edit->banco->rule='';
		$edit->banco->size =4;
		$edit->banco->maxlength =2;

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =14;
		$edit->monto->maxlength =12;

		$edit->montodo = new inputField('Montodo','montodo');
		$edit->montodo->rule='numeric';
		$edit->montodo->css_class='inputnum';
		$edit->montodo->size =14;
		$edit->montodo->maxlength =12;

		$edit->precio = new inputField('Precio','precio');
		$edit->precio->rule='';
		$edit->precio->size =14;
		$edit->precio->maxlength =12;

		$edit->oferta = new inputField('Oferta','oferta');
		$edit->oferta->rule='';
		$edit->oferta->size =3;
		$edit->oferta->maxlength =1;

		$edit->garantia = new inputField('Garantia','garantia');
		$edit->garantia->rule='numeric';
		$edit->garantia->css_class='inputnum';
		$edit->garantia->size =14;
		$edit->garantia->maxlength =12;

		$edit->fturno = new dateonlyField('Fturno','fturno');
		$edit->fturno->rule='chfecha';
		$edit->fturno->calendar=false;
		$edit->fturno->size =10;
		$edit->fturno->maxlength =8;
*/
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
	// Busca Huesped
	function buscahues(){
		$cedula  = trim($this->input->post('cedula'));
		$dbcedula = $this->db->escape($cedula);
		$cuantos = $this->datasis->dameval('SELECT count(*) FROM hchk WHERE cedula='.$dbcedula);
		if ( $cuantos == 1 ){
			$hres = $this->datasis->damereg('SELECT * FROM hchk WHERE cedula='.$dbcedula);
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
				'garantia'   => $hres['garantia']
			);
		} else {
			$rt=array(
				'status'  => 'B'
			);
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
		SELECT habit, tipo, descrip, estado FROM habi WHERE status = 'A' AND habit NOT IN 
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

	function _pre_insert($do){
		//PROX_SQL("localiza")
		$localiza = '_'.$this->datasis->fprox_numero('localiza',7);
		$do->set('localiza',$localiza);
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

	function _pre_icheck($do){
		//PROX_SQL("localiza")
		$localiza = '_'.$this->datasis->fprox_numero('localiza',7);
		$do->set('localiza',$localiza);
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
		
		$mREG  = $this->datasis->damereg('SELECT precio, alta FROM prec WHERE codigo='.$this->db->escape($do->get('tarifa')));
		if($this->datasis->traevalor("TEMPORADA")=='ALTA')
			$mPRECIO = $mREG['alta'];
		else
			$mPRECIO = $mREG['precio'];

		$mMONTOP = $mPRECIO;

		$data = array();
		$data['fecha_in'] = $this->datasis->dameval('SELECT CURDATE()'); 
		$data['checkin']  = $this->datasis->dameval('SELECT CURDATE()'); 
		$data['montop']   = $mMONTOP;
		$data['hora']     = $this->datasis->dameval('SELECT CURTIME()'); 


		$this->db->where('localiza', $localiza);
		$this->db->update('hres',$data);

		// REGISTRA CARGOS SOLO SI ES TIPO='A'
		$mTIPOH = $this->datasis->dameval('SELECT status FROM habi WHERE habit='.$dbhabit);
		if ( $mTIPOH == 'A' ){
			$mREG    = $this->datasis->damereg("SELECT iva, imptur FROM hgas WHERE cod_gas='HABI'");
			$mBASE   = $mMONTOP*100/(100+$mREG['iva']+$mREG['imptur']);
			$mIVA    = round($mBASE*$mREG['iva']/100,2);
			$mIMPTUR = round($mBASE*$mREG['imptur']/100,2);

			$data = array();
			$data['numa']    = $localiza;
			$data['codigoa'] = 'HABI';
			$data['desca']   = "CARGO DE HABITACION $habit";
			$data['tota']    = $mMONTOP;
			$data['fecha']   = $fecha_in;
			$data['cajero']  = $this->secu->getcajero();
			$data['habit']   = $habit;
			$data['hora']    = $this->datasis->dameval('SELECT curtime()'); 
			$data['fijo']    = 'S'; 
			$data['iva']     = $mIVA; 
			$data['imptur']  = $mIMPTUR; 
			$data['fturno']  = $this->datasis->dameval('SELECT curdate()'); 
			
			$this->db->insert('hcon',$data);

			// GUARDAR FOLIO
			for ( $i = 1; $i <= 5; $i++ ){

				$mi = $i;
				$mTEMPO   = $this->datasis->dameval("SELECT codigo${i} FROM hres WHERE localiza=".$dblocaliza);
				if ( !empty($mTEMPO) ){
					$mREG     = $this->datasis->damereg("SELECT cod_gas, descrip, iva, imptur FROM hgas WHERE cod_gas='".$mTEMPO."'");
					$mPRECIO  = $this->datasis->dameval("SELECT precio${i} FROM hres WHERE localiza=".$dblocaliza);
					$mDESCRIP = $mREG['descrip'];
	
					// CALCULA IMPUESTOS
					$mBASE   = $mPRECIO*100/(100+$mREG['iva']+$mREG['imptur']);
					$mIVA    = round($mBASE*$mREG['iva']/100,2);
					$mIMPTUR = round($mBASE*$mREG['imotur']/100,2);
	
					$data = array();
					$data['numa']    = $localiza;
					$data['codigoa'] = $mTEMPO;
					$data['desca']   = $mDESCRIP;
					$data['tota']    = $mPRECIO;
					$data['fecha']   = $fecha_in;
					$data['cajero']  = $this->secu->getcajero(); 
					$data['habit']   = $habit; 
					$data['hora']    = $this->datasis->dameval('SELECT curtime()'); 
					$data['fijo']    = 'S'; 
					$data['iva']     = $mIVA; 
					$data['imptur']  = $mIMPTUR; 
					$data['fturno']  = $this->datasis->dameval('SELECT curdate()'); 
					$this->db->insert('hcon',$data);
	
				}
			}
		}

		$data = array('ocupada'=>'S', 'num_fac'=>$localiza, 'estado'=>'SUCIA', 'ultima'=>date('Ymd'));
		$this->db->where('habit',$habit);
		$this->db->update('habi', $data);

		// Guarda en Huespedes
		$mSQL = '
		REPLACE INTO hchk (nombre, apellido, dire1, dire2, telefono, civil, cedula, nacional, visa, profesion, proceden, destino, email, limite, fecha, cod_cli, nom_cli )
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
		} else {   // GENERA CODIGO DE CLIENTE
			do{
				$codcli  = $this->datasis->numatri();
				$dbcodcli= $this->db->escape($codcli );
				$mSQL = "SELECT COUNT(*) AS cana FROM scli WHERE cliente=${dbcodcli}";
				$cana = intval($this->datasis->dameval($mSQL));
				if($cana==0){
					$encon = true;
					break;
				}
				$i++;
			} while ($i<1000);
			if ($encon ){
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
				$this->db->insert('scli',$data);
			}
		}
		$this->db->query("UPDATE hres SET cliente=".$this->db->escape($cliente)."  WHERE localiza=".$dblocaliza);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_dcheck($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	//*************************************
	//  Hacer Checkout
	function checkout(){
		$hresid      = $this->input->post('id');

		// POR SI ACASO
		$checkout = $this->datasis->dameval("SELECT checkout+0 FROM hres WHERE id='".$hresid."' ");
		if ( $checkout > 0 ) {
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'Esta cuenta ya fue Facturada',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}
		$hres = $this->datasis->damereg("SELECT * FROM hres WHERE id='".$hresid."' ");
		$localiza = $hres['localiza'];
		$mHABIT =  $hres['habit'];
		$dblocaliza  = $this->db->escape($localiza);

		//$id = $this->datasis->dameval("SELECT id FROM hres WHERE localiza=".$dblocaliza." ");
		$num_fac = $this->csnte($hresid);
		
		$data = array();
		$data['num_fac']  = $num_fac;
		$data['checkout'] = $this->datasis->dameval('SELECT CURDATE()');; 
		$data['cajero']   = $this->secu->getcajero(); 
		$data['fturno']   = $this->datasis->dameval('SELECT CURDATE()');; 

		$this->db->where('localiza', $localiza );
		$this->db->update('hres',$data);

		$this->db->query("UPDATE habi SET ocupada='N', estado='SUCIA' WHERE habit='".$mHABIT."'");

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Cuenta convertida a Nota de Consumo',
			'pk'      => null
		);
		echo json_encode($rt);
		return false;
		
	}

	//******************************************************************
	// Pasar cuenta a SNTE
	function csnte( $id = 0 ){
		$mSQL       = 'SELECT * FROM hres WHERE id='.$this->db->escape($id);
		$hres       = $this->datasis->damereg($mSQL);
		$localiza   = $hres['localiza']; 
		$cod_cli    = $hres['cliente'];
		$observa = 'TRANSFERENCIA DE HOTEL CUENTA '.$localiza;
		$dbobserva =  $this->db->escape($observa);

		// Pasa SNTE
		$numero = $this->datasis->fprox_numero('nsnte');
		$transac = $this->datasis->fprox_numero('ntransa');
		$alma = $this->secu->getalmacen();
		if (empty($alma)) $alma = '0001';
		$mSQL   = "
		INSERT INTO snte (numero, fecha, vende, cod_cli,almacen,nombre, dir_cli, orden, observa, stotal, impuesto, gtotal, cajero, tipo, peso, estampa, usuario, hora, transac)
		SELECT '${numero}' numero, curdate() fecha, '01' vende, a.cliente cod_cli, '${alma}' almacen, b.nombre, dire1 dir_cli, 
			a.habit orden, CONCAT(${dbobserva}, COALESCE(observa1,'')) observa, a.montop stotal, 0 impuesto, 0 gtotal, a.cajero, 'E' tipo, 0 peso, 
			curdate() estampa, '".$this->secu->usuario()."' usuario, curtime() hora,  '${transac}' transac 
		FROM hres a JOIN scli b ON a.cliente = b.cliente
		WHERE a.id=".$this->db->escape($id);
		$this->db->query($mSQL);
		//echo $mSQL;

		// Pasa ITSNTE
		$mSQL = "
		INSERT INTO itsnte ( numero, codigo, desca, cana, precio, importe, iva, mostrado )
		SELECT '${numero}' numero, 'HABI' codigoa, 
			IF( a.codigoa='HABI', a.desca, CONCAT( a.habit,' ',a.desca,' DIA ', a.fecha )) desca, 
			1 cana, round(a.tota*100/(100+b.iva),2) precio, round(a.tota*100/(100+b.iva),2) importe, 
			b.iva, a.tota mostrado
		FROM hcon a JOIN sinv b ON a.codigoa = b.codigo 
		WHERE a.codigoa NOT IN ('ABO') AND a.numa =".$this->db->escape($localiza);
		$this->db->query($mSQL);

		// Totaliza SNTE
		$mSQL = "
		SELECT sum(round(a.tota*100/(100+b.iva),2)) stotal, sum(a.tota) gtotal, round(sum(a.tota) - sum(round(a.tota*100/(100+b.iva),2)),2) impuesto
		FROM hcon a JOIN sinv b ON a.codigoa = b.codigo 
		WHERE numa = ".$this->db->escape($localiza);
		$row = $this->datasis->damereg($mSQL);

		$this->db->where('numero',$numero);
		$data = array();
		$data['stotal']    = $row['stotal'];
		$data['impuesto']  = $row['impuesto'];
		$data['gtotal']    = $row['gtotal'];
		$this->db->update( 'snte', $data );

	}

	//******************************************************************
	//  Crea Anticipo a cuenta
	function anticipo(){
		$tipo        = $this->input->post('tipo');  // Deposito o Efectivo
		$localiza    = $this->input->post('localiza');
		$dblocaliza  = $this->db->escape($localiza);
		
		$referen     = $this->input->post('referen');
		$fecha       = $this->input->post('fecha');
		$monto       = floatval($this->input->post('monto'));
		if ( $tipo = 'E'){
			$cuenta      = '';
			$tarjeta     = $this->input->post('tarjeta');
			$banco       = $this->input->post('banco');
		} else {
			$cuenta      = $this->input->post('cuenta');
			$tarjeta     = $this->input->post('tarjeta');;
			$banco       = $this->input->post('cuenta');
		}
		// Valida si tiene cliente
		$hres = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		if ( empty($hres['cliente']) ){
			//INTENTA BUSCARLO
			$cliente = $this->datasis->dameval('SELECT cliente FROM scli WHERE rifci='.$this->db->escape($hres['cedula']));
			if ( empty($cliente)){
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Reservacion sin cliente asignado',
					'pk'     =>null
				);
				echo json_encode($rt);
				return false;
			} else {
				// Asigna el cliente automaticamente
				$this->db->where('localiza',$localiza);
				$this->db->update('hres',array('cliente'=>$cliente));
				$hres['cliente'] = $cliente;
			}
		}
		// Busca el cliente
		if($this->datasis->dameval('SELECT COUNT(*) FROM scli WHERE cliente='.$this->db->escape($hres['cliente'])) == 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El cliente de la reservacion no esta registrado',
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
			if ( $tarjeta <> 'EF'){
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
		} else {
			if( $this->datasis->dameval('SELECT COUNT(*) FROM banc WHERE codban='.$this->db->escape($cuenta) == 0 )){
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
		
		// Guarda en smov
		$numero   = $this->datasis->fprox_numero('nancli');
		$transac  = $this->datasis->fprox_numero('ntransa');
		$ningreso = $this->datasis->fprox_numero('ningreso');
		$nombre   = $this->datasis->dameval('SELECT nombre FROM scli WHERE cliente='.$this->db->escape($hres['cliente']));
		$data = array();
		$data['cod_cli']   = $hres['cliente'];
		$data['nombre']    = $nombre;
		$data['dire1']     = '';
		$data['dire2']     = '';
		$data['tipo_doc']  = 'AN';
		$data['numero']    = $numero;
		$data['fecha']     = human_to_dbdate($fecha);
		$data['monto']     = $monto;
		$data['impuesto']  = 0;
		$data['abonos']    = 0;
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
		$data['usuario']   = $this->secu->usuario();
		$data['estampa']   = $this->datasis->dameval('SELECT CURDATE()'); 
		$data['hora']      = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['transac']   = $transac;
		$data['sucursal']  = '';
		$data['ningreso']  = $ningreso;
		$data['reduiva']   = 0;
		$data['rebamonto'] = 0;
		$this->db->insert('smov', $data);

		// Guarda en SFPA
		$data = array();
		$data['tipo_doc']  = 'AN';
		$data['numero']    = $numero;
		$data['tipo']      = $tarjeta;
		$data['monto']     = $monto;
		$data['num_ref']   = $referen;
		$data['clave']     = '';
		$data['fecha']     = human_to_dbdate($fecha);
		$data['banco']     = $banco;
		$data['f_factura'] = human_to_dbdate($fecha);
		$data['cod_cli']   = $hres['cliente'];
		$data['vendedor']  = $this->secu->getvendedor();
		$data['cobrador']  = $this->secu->getcajero();
		$data['cobro']     = human_to_dbdate($fecha);
		$data['transac']   = $transac;
		$data['usuario']   = $this->secu->usuario();
		$data['estampa']   = $this->datasis->dameval('SELECT CURDATE()'); 
		$data['hora']      = $this->datasis->dameval('SELECT CURTIME()'); 
		$this->db->insert('sfpa', $data);

		// Guarda en HCON
		$data = array();
		$data['numa']    = $localiza;
		$data['codigoa'] = 'ABO';
		$data['desca']   = 'ANTICIPO '.$numero;
		$data['tota']    = -$monto;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $referen;
		$data['iva']     = 0;
		$data['dollar']  = 0;
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['fijo']    = 'N';
		$data['imptur']  = 0;
		$data['fturno']  = human_to_dbdate($fecha);
		$data['transac']   = $transac;
		$this->db->insert('hcon', $data);

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Anticipo Guardado',
			'pk'      => null
		);
		echo json_encode($rt);
		

	}

	//******************************************************************
	// Descuento 
	function ncredito(){
		$localiza    = $this->input->post('localiza');
		$dblocaliza  = $this->db->escape($localiza);
		
		$descrip     = $this->input->post('descrip');
		$fecha       = $this->input->post('fecha');
		$monto       = floatval($this->input->post('monto'));

		if( $monto <= 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El monto debe ser mayor que 0',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$hres   = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$numero = $this->datasis->fprox_numero('nnotcred');

		// Guarda en HCON
		$data = array();
		$data['numa']    = $localiza;
		$data['codigoa'] = 'NCRE';
		$data['desca']   = $descrip;
		$data['tota']    = -$monto;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $numero;
		$data['iva']     = 0;
		$data['dollar']  = 0;
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['fijo']    = 'N';
		$data['imptur']  = 0;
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
		$localiza    = $this->input->post('localiza');
		$dblocaliza  = $this->db->escape($localiza);
		
		$descrip     = $this->input->post('descrip');
		$fecha       = $this->input->post('fecha');
		$monto       = floatval($this->input->post('monto'));

		if( $monto <= 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El monto debe ser mayor que 0',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$hres   = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$numero = $this->datasis->fprox_numero('nreinte');

		if ( $descrip == '' ) $descrip = 'REINTEGRO';
		// Guarda en HCON
		$data = array();
		$data['numa']    = $localiza;
		$data['codigoa'] = 'REI';
		$data['desca']   = $descrip;
		$data['tota']    = $monto;
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $numero;
		$data['iva']     = 0;
		$data['dollar']  = 0;
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
		$data['fijo']    = 'N';
		$data['imptur']  = 0;
		$data['fturno']  = human_to_dbdate($fecha);
		$this->db->insert('hcon', $data);
		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Reintegro Guardado',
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

		if( $monto <= 0 ){
			$rt=array(
				'status'  => 'B',
				'mensaje' => 'El monto debe ser mayor que 0',
				'pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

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
		$data['fecha']   = human_to_dbdate($fecha);
		$data['refe']    = $numero;
		$data['iva']     = $monto-($mBASE+round($mBASE*$hgas['imptur']/100,2));
		$data['dollar']  = 0;
		$data['precio']  = '';
		$data['cajero']  = $this->secu->getcajero();
		$data['habit']   = $hres['habit'];
		$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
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

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Confirmacion cambiada',
			'pk'      => null
		);
		echo json_encode($rt);

	}
	
	
	//******************************************************************
	//  CARGO DIARIO
	//
	function cargodiario(){
		$mPA      = '';
		$mFECHA   = date('Ymd');
		$mCUENTAS = 0;
		$mMONTO   = 0;
		$mBASE    = 0;
		$mRECO    = 0;
		$mHABIT   = '    ';
		$mTEMPO   = 0;
		$mIVA10   = 'S';

		if ($this->datasis->dameval("SELECT if(max(fecha) >= curdate(), 0, 1) puede FROM diario ") == 0){
			echo 'No puede cargar fechas adelantadas';
			return true;		
		}

		$mFECHA = date('Ymd');
		if ( $this->datasis->dameval("SELECT count(*) FROM diario ") > 0)
			$mFECHA = $this->datasis->dameval("SELECT DATE_ADD( max(fecha), INTERVAL 1 DAY) FROM diario ");

		$this->db->query("UPDATE hres SET checkout=0 WHERE checkout is null");
		$this->db->query("UPDATE hres SET checkin=0  WHERE checkin is null");

		// Arregla la fecha de salida a los que no se han ido
		$this->db->query('UPDATE hres SET fecha_ou="'.$mFECHA.'" WHERE fecha_ou < "'.$mFECHA.'"');

		// ARREGLA LAS RESERVACIONES ANTERIORES
		$mSQL = "UPDATE hres SET fecha_in='${mFECHA}' WHERE checkin=0 AND fecha_in<'${mFECHA}' AND fecha_ou>'${mFECHA}'";
		$this->db->query($mSQL);

		//ajusta los precios en hres
		$mSQL = "UPDATE hres a 
				 JOIN habi b ON a.habit=b.habit 
				 JOIN prec c ON a.tarifa=c.codigo  
				 SET a.montop = c.precio
				 WHERE a.checkin >= a.fecha_in AND a.checkout+0=0 AND b.status='A'";
		$this->db->query($mSQL);
		
		$mC = $this->db->query("SELECT a.* FROM hres a JOIN habi b ON a.habit=b.habit WHERE a.checkin >= a.fecha_in AND a.checkout=0 AND b.status='A'");
		if ( $mC->num_rows() > 0 ){
			foreach( $mC->result() AS $row ){
				$mCUENTAS ++;
				$mMONTOP   = $row->montop;
				$mLOCALIZA = $row->localiza;
				$mFECHA_OU = $row->fecha_ou;
				$mHABIT    = $row->habit;
				$mCARGOF   = $row->cargof;
				$mIVA10    = $row->iva10;
				$mFECHA_IN = $row->fecha_in;

				if ( $mFECHA >= $mFECHA_IN ){
					// BUSCA SI YA CARGO
					$mSQL = "
					SELECT COUNT(*) FROM hcon 
					WHERE numa='".$mLOCALIZA."' AND codigoa='HABI' AND fecha='".$mFECHA."' ";
				} else
					$mSQL = "SELECT 1";
					
				if ( $this->datasis->DAMEVAL($mSQL) == 0){   
					// CARGA EL DIA
					$mREG    = $this->datasis->damereg("SELECT iva, imptur FROM hgas WHERE cod_gas='HABI'");
					$mBASE   = $mMONTOP*100/(100+$mREG['iva']+$mREG['imptur']);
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
					$data['fijo']    = 'S';
					$data['iva']     = $mIVA; 
					$data['imptur']  = $mIMPTUR; 
					$data['fturno']  = $this->datasis->dameval('SELECT CURDATE()'); 
					$this->db->insert('hcon',$data);
		
					// GUARDAR FOLIO
					/*
					IF mCARGOF > 0
						FOR i := 1 TO mCARGOF
						NEXT
					ENDIF
					*/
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
	// Cambio de Fecha de la reervacion
	function resefecha(){
		$localiza    = $this->input->post('localiza');
		$dblocaliza  = $this->db->escape($localiza);
		
		$fecha_in = human_to_dbdate($this->input->post('fechae'));
		$fecha_ou = human_to_dbdate($this->input->post('fechas'));
		$observa  = $this->input->post('observa');

		$fe       = str_replace('/','',$fecha_in);
		$fs       = str_replace('/','',$fecha_ou);
		$dbfecha_in = $this->db->escape(human_to_dbdate($this->input->post('fechae')));
		$dbfecha_ou = $this->db->escape(human_to_dbdate($this->input->post('fechas')));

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
		
		$mSQL = "
		SELECT count(*) cua
			FROM hres AS a JOIN habi AS b ON a.habit = b.habit
			WHERE fecha_in < ${dbfecha_ou} AND fecha_ou > ${dbfecha_in} AND checkout=0 
			AND a.habit='".$hres['habit']."' AND a.id != ".$hres['id'];

		$hay = $this->datasis->dameval($mSQL);

		if ( $hay > 0 ){
			$rt=array(
				'status'  => 'B','mensaje' => 'Hay otra habitacon reservada para esa fecha','pk'      => null
			);
			echo json_encode($rt);
			return false;
		}

		$data = array();
		$data['fecha_in'] = $fecha_in;
		$data['fecha_ou'] = $fecha_ou;
		$data['observa1'] = $observa;
		$this->db->where('localiza',$localiza);
		$this->db->update('hres',$data);

		$rt=array(
			'status'  => 'A',
			'mensaje' => 'Fechas cambiadas',
			'pk'      => null
		);
		echo json_encode($rt);

	}

	//******************************************************************
	// Cambio de habitacion de la reervacion
	function resehabi(){
		//die('aaa bbb ccc ddd');
		$localiza    = $this->input->post('localiza');
		$dblocaliza  = $this->db->escape($localiza);
		$habit       = $this->input->post('habit');
	
		$hres    = $this->datasis->damereg('SELECT * FROM hres WHERE localiza='.$dblocaliza);
		$observa = $this->input->post('observa');
		$dbhabito = $this->db->escape($hres['habit']);
		$habito  =  $this->datasis->damereg('SELECT * FROM habi WHERE habit='.$dbhabito );

		$dbfecha_in = $this->db->escape(human_to_dbdate($hres['fecha_in']));
		$dbfecha_ou = $this->db->escape(human_to_dbdate($hres['fecha_ou']));

		if ( $habit == $hres['habit'] ){
			$rt=array('status'  => 'B','mensaje' => 'Elija una habitacion diferente a la actual','pk' => null);
			echo json_encode($rt);
			return false;
		}
		$observa      = $this->input->post('observa');
		
		$mSQL = "
		SELECT count(*) cua
			FROM hres AS a JOIN habi AS b ON a.habit = b.habit
			WHERE fecha_in < ${dbfecha_ou} AND fecha_ou > ${dbfecha_in} AND checkout=0 
			AND a.habit=".$this->db->escape($habit);

		$hay = $this->datasis->dameval($mSQL);

		if ( $hay > 0 ){
			$rt=array('status' => 'B','mensaje' => 'Habitacion ocupada, elija otra','pk'=> null);
			echo json_encode($rt);
			return false;
		}

		$data = array();
		$data['habit'] = $habit;
		$data['observa1'] = $observa;
		$this->db->where('localiza',$localiza);
		$this->db->update('hres',$data);
		// Modifica la Habitacio
		$this->db->query('UPDATE habi SET ocupada="N" AND num_fac="" WHERE id='.$habito['id']);
		$this->db->query('UPDATE habi SET ocupada="'.$habito['ocupada'].'" AND num_fac="'.$habito['num_fac'].'" WHERE habit='.$this->db->escape($habit));


		$rt=array('status' => 'A','mensaje' => 'Habitacion cambiada','pk' => null);
		echo json_encode($rt);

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
		
		$data = array();
		$data['tarifa'] = $tarifa;
		//$data['observa1'] = $observa;
		$this->db->where('id', $id);
		$this->db->update('hres',$data);

		$rt=array('status' => 'A','mensaje' => 'Tarifa cambiada','pk' => null);
		echo json_encode($rt);

	}



	//******************************************************************
	// Instala
	function instalar(){
		if (!$this->db->table_exists('hres')) {
			$mSQL="
			CREATE TABLE `hres` (
				`localiza`  CHAR(8) NOT NULL DEFAULT '',
				`habit`     CHAR(4) NULL DEFAULT NULL,
				`fecha_in`  DATE NULL DEFAULT NULL,
				`fecha_ou`  DATE NULL DEFAULT NULL,
				`vence`     DATE NULL DEFAULT NULL,
				`confirma`  CHAR(1)  NULL DEFAULT NULL,
				`cedula`    CHAR(15) NULL DEFAULT NULL,
				`nacional`  CHAR(3)  NULL DEFAULT NULL,
				`nombre`    CHAR(20) NULL DEFAULT NULL,
				`apellido`  CHAR(20) NULL DEFAULT NULL,
				`dire1`     CHAR(40) NULL DEFAULT NULL,
				`dire2`     CHAR(40) NULL DEFAULT NULL,
				`telefono`  CHAR(20) NULL DEFAULT NULL,
				`vehiculo`  CHAR(7)  NULL DEFAULT NULL,
				`email`     CHAR(40) NULL DEFAULT NULL,
				`profesion` CHAR(20) NULL DEFAULT NULL,
				`proceden`  CHAR(20) NULL DEFAULT NULL,
				`destino`   CHAR(20) NULL DEFAULT NULL,
				`motivo`    CHAR(5)  NULL DEFAULT NULL,
				`transpor`  CHAR(5)  NULL DEFAULT NULL,
				`equipaje`  CHAR(1)  NULL DEFAULT NULL,
				`visa`      CHAR(1)  NULL DEFAULT NULL,
				`vencevi`   DATE     NULL DEFAULT NULL,
				`edad`      INT(11)  NULL DEFAULT NULL,
				`civil`     CHAR(1)  NULL DEFAULT NULL,
				`acompa`    INT(11)  NULL DEFAULT NULL,
				`tipoh`     CHAR(3)  NULL DEFAULT NULL,
				`tarifa`    CHAR(3)  NULL DEFAULT NULL,
				`montop`    DECIMAL(17,2) NULL DEFAULT '0.00',
				`cargof`    INT(11)  NULL DEFAULT NULL,
				`comision`  CHAR(5)  NULL DEFAULT NULL,
				`limite`    INT(11)  NULL DEFAULT '0',
				`cod_cli`   CHAR(5)  NULL DEFAULT NULL,
				`nom_cli`   CHAR(30) NULL DEFAULT NULL,
				`imptur`    CHAR(1)  NULL DEFAULT NULL,
				`clipaga`   CHAR(1)  NULL DEFAULT NULL,
				`observa1`  CHAR(55) NULL DEFAULT NULL,
				`observa2`  CHAR(55) NULL DEFAULT NULL,
				`checkout`  DATE     NULL DEFAULT '0000-00-00',
				`checkin`   DATE     NULL DEFAULT '0000-00-00',
				`cajero`    CHAR(5)  NULL DEFAULT NULL,
				`num_fac`   CHAR(8)  NULL DEFAULT NULL,
				`codigo1`   CHAR(4)  NULL DEFAULT NULL,
				`precio1`   DECIMAL(15,2) NULL DEFAULT '0.00',
				`codigo2`   CHAR(4)  NULL DEFAULT NULL,
				`precio2`   DECIMAL(15,2) NULL DEFAULT '0.00',
				`codigo3`   CHAR(4)  NULL DEFAULT NULL,
				`precio3`   DECIMAL(15,2) NULL DEFAULT '0.00',
				`codigo4`   CHAR(4)  NULL DEFAULT NULL,
				`precio4`   DECIMAL(15,2) NULL DEFAULT '0.00',
				`codigo5`   CHAR(4)  NULL DEFAULT NULL,
				`precio5`   DECIMAL(15,2) NULL DEFAULT '0.00',
				`fecha`     DATE     NULL DEFAULT NULL,
				`hora`      CHAR(8)  NULL DEFAULT NULL,
				`dias`      CHAR(3)  NULL DEFAULT NULL,
				`acoa1`     CHAR(20) NULL DEFAULT NULL,
				`acon1`     CHAR(20) NULL DEFAULT NULL,
				`acoc1`     CHAR(15) NULL DEFAULT NULL,
				`acoi1`     CHAR(3)  NULL DEFAULT NULL,
				`acov1`     CHAR(1)  NULL DEFAULT NULL,
				`acoe1`     DATE     NULL DEFAULT NULL,
				`acoa2`     CHAR(20) NULL DEFAULT NULL,
				`acon2`     CHAR(20) NULL DEFAULT NULL,
				`acoc2`     CHAR(15) NULL DEFAULT NULL,
				`acoi2`     CHAR(3)  NULL DEFAULT NULL,
				`acov2`     CHAR(1)  NULL DEFAULT NULL,
				`acoe2`     DATE     NULL DEFAULT NULL,
				`acoa3`     CHAR(20) NULL DEFAULT NULL,
				`acon3`     CHAR(20) NULL DEFAULT NULL,
				`acoc3`     CHAR(15) NULL DEFAULT NULL,
				`acoi3`     CHAR(3)  NULL DEFAULT NULL,
				`acov3`     CHAR(1)  NULL DEFAULT NULL,
				`acoe3`     DATE     NULL DEFAULT NULL,
				`acoa4`     CHAR(20) NULL DEFAULT NULL,
				`acon4`     CHAR(20) NULL DEFAULT NULL,
				`acoc4`     CHAR(15) NULL DEFAULT NULL,
				`acoi4`     CHAR(3)  NULL DEFAULT NULL,
				`acov4`     CHAR(1)  NULL DEFAULT NULL,
				`acoe4`     DATE     NULL DEFAULT NULL,
				`acoa5`     CHAR(20) NULL DEFAULT NULL,
				`acon5`     CHAR(20) NULL DEFAULT NULL,
				`acoc5`     CHAR(15) NULL DEFAULT NULL,
				`acoi5`     CHAR(3)  NULL DEFAULT NULL,
				`acov5`     CHAR(1)  NULL DEFAULT NULL,
				`acoe5`     DATE     NULL DEFAULT NULL,
				`formap`    CHAR(1)  NULL DEFAULT NULL,
				`saldo`     DECIMAL(17,2) NULL DEFAULT '0.00',
				`deposito`  DECIMAL(12,2) NULL DEFAULT '0.00',
				`banco`     CHAR(2)  NULL DEFAULT NULL,
				`monto`     DECIMAL(12,2) NULL DEFAULT '0.00',
				`montodo`   DECIMAL(12,2) NULL DEFAULT '0.00',
				`precio`    DOUBLE(12,2) NULL DEFAULT '0.00',
				`oferta`    CHAR(1)  NULL DEFAULT 'N',
				`garantia`  DECIMAL(12,2) NULL DEFAULT '0.00',
				`fturno`    DATE     NULL DEFAULT '0000-00-00',
				`cliente`   VARCHAR(5)    NULL DEFAULT NULL COMMENT 'Codigo de cliente',
				`id`        INT(11) NOT NULL AUTO_INCREMENT,
				`iva10`     CHAR(1)  NULL DEFAULT 'N',
				`rebaiva`   DECIMAL(17,2) NULL DEFAULT '0.00',
				`rebamonto` DECIMAL(17,2) NULL DEFAULT '0.00',
				PRIMARY KEY (id),
				UNIQUE INDEX localizador (localiza),
				INDEX habitaout (habit, fecha_ou),
				INDEX fecha_in (fecha_in),
				INDEX checkout (checkout),
				INDEX factura  (num_fac)
			)
			COMMENT='Reservaciones'
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('hres');
		if ( !in_array('id', $campos) ) {
			$mSQL = '
			ALTER TABLE hres
				ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER fturno,
				DROP PRIMARY KEY,
				ADD UNIQUE INDEX localizador (localiza),
				ADD PRIMARY KEY (id);';
			$this->db->query($mSQL);
		};
		if(!in_array('transac',$campos))
			$this->db->simple_query('ALTER TABLE hres ADD COLUMN transac VARCHAR(8)');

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
		if(!in_array('transac',$campos))
			$this->db->simple_query('ALTER TABLE hcon ADD COLUMN transac VARCHAR(8)');

	}
}
?>
