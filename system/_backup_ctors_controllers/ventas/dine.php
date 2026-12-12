<?php

class Dine extends Controller {
	var $mModulo = 'DINE';
	var $titp    = 'Modulo DINE';
	var $tits    = 'Modulo DINE';
	var $url     = 'ventas/dine/';

	function Dine(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'DINE', $ventana=0, $this->titp  );
	}

	function index(){
		/*if ( !$this->datasis->iscampo('dine','id') ) {
			$this->db->query('ALTER TABLE dine DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE dine ADD UNIQUE INDEX numero (numero)');
			$this->db->query('ALTER TABLE dine ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};*/
		//$this->datasis->creaintramenu(array('modulo'=>'000','titulo'=>'<#titulo#>','mensaje'=>'<#mensaje#>','panel'=>'<#panal#>','ejecutar'=>'<#ejecuta#>','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//***************************
	//Layout en la Ventana
	//
	//***************************
	function jqdatag(){

		$grid = $this->defgrid();
		$grid->setHeight('185');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('190');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array("id"=>"imprime",  "img"=>"assets/default/images/print.png","alt" => 'Reimprimir', "label"=>"Reimprimir Documento"));
		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = "radicional", $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['script']       = script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('DINE', 'JQ');
		$param['otros']        = $this->datasis->otros('DINE', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);

	}

	//***************************
	//Funciones de los Botones
	//***************************
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '		<script type="text/javascript">';

		$bodyscript .= '
		function dineadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function dineedit(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function dineshow(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function dinedel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Registro eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								apprise("Registro no se puede eliminado");
							}
						}catch(e){
							$("#fborra").html(data);
							$("#fborra").dialog( "open" );
						}
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';
		//Wraper de javascript
		$bodyscript .= '
		$(function() {
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = $("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									apprise("Registro Guardado");
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									'.$this->datasis->jwinopen(site_url('formatos/ver/DINE').'/\'+json.pk.id+\'/id\'').';
									return true;
								} else {
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					})
				},
				"Cancelar": function() {
					$("#fedita").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function() {
				$("#fedita").html("");
				allFields.val( "" ).removeClass( "ui-state-error" );
			}
		});';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fshow").html("");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				$("#fshow").html("");
			}
		});';

		$bodyscript .= '
		$("#fborra").dialog({
			autoOpen: false, height: 300, width: 400, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fborra").html("");
					$("#newapi'.$grid0.'").trigger("reloadGrid");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				$("#newapi'.$grid0.'").trigger("reloadGrid");
				$("#fborra").html("");
			}
		});';

		$bodyscript .= '});'."\n";

		$bodyscript .= "\n</script>\n";
		$bodyscript .= "";
		return $bodyscript;
	}

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgrid( $deployed = false ){
	class Dine extends Controller {
	var $mModulo = 'DINE';
	var $titp    = 'Modulo DINE';
	var $tits    = 'Modulo DINE';
	var $url     = 'ventas/dine/';

	function Dine(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'DINE', $ventana=0, $this->titp  );
	}

	function index(){
		/*if ( !$this->datasis->iscampo('dine','id') ) {
			$this->db->query('ALTER TABLE dine DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE dine ADD UNIQUE INDEX numero (numero)');
			$this->db->query('ALTER TABLE dine ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};*/
		//$this->datasis->creaintramenu(array('modulo'=>'000','titulo'=>'<#titulo#>','mensaje'=>'<#mensaje#>','panel'=>'<#panal#>','ejecutar'=>'<#ejecuta#>','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//***************************
	//Layout en la Ventana
	//
	//***************************
	function jqdatag(){

		$grid = $this->defgrid();
		$grid->setHeight('185');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('190');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array("id"=>"imprime",  "img"=>"assets/default/images/print.png","alt" => 'Reimprimir', "label"=>"Reimprimir Documento"));
		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = "radicional", $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['script']       = script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('DINE', 'JQ');
		$param['otros']        = $this->datasis->otros('DINE', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);

	}

	//***************************
	//Funciones de los Botones
	//***************************
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '		<script type="text/javascript">';

		$bodyscript .= '
		function dineadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function dineedit(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function dineshow(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function dinedel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Registro eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								apprise("Registro no se puede eliminado");
							}
						}catch(e){
							$("#fborra").html(data);
							$("#fborra").dialog( "open" );
						}
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';
		//Wraper de javascript
		$bodyscript .= '
		$(function() {
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = $("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									apprise("Registro Guardado");
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									'.$this->datasis->jwinopen(site_url('formatos/ver/DINE').'/\'+json.pk.id+\'/id\'').';
									return true;
								} else {
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					})
				},
				"Cancelar": function() {
					$("#fedita").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function() {
				$("#fedita").html("");
				allFields.val( "" ).removeClass( "ui-state-error" );
			}
		});';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fshow").html("");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				$("#fshow").html("");
			}
		});';

		$bodyscript .= '
		$("#fborra").dialog({
			autoOpen: false, height: 300, width: 400, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fborra").html("");
					$("#newapi'.$grid0.'").trigger("reloadGrid");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				$("#newapi'.$grid0.'").trigger("reloadGrid");
				$("#fborra").html("");
			}
		});';

		$bodyscript .= '});'."\n";

		$bodyscript .= "\n</script>\n";
		$bodyscript .= "";
		return $bodyscript;
	}

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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


		$grid->addField('caja');
		$grid->label('Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('corte');
		$grid->label('Corte');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('monedas');
		$grid->label('Monedas');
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


		$grid->addField('parcial');
		$grid->label('Parcial');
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


		$grid->addField('trecibe');
		$grid->label('Trecibe');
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


		$grid->addField('recibido');
		$grid->label('Recibido');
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


		$grid->addField('computa');
		$grid->label('Computa');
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


		$grid->addField('diferen');
		$grid->label('Diferen');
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


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('codbanc');
		$grid->label('Codbanc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('fondo');
		$grid->label('Fondo');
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


		$grid->addField('nfiscal');
		$grid->label('Nfiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:38, maxlength: 38 }',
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


		$grid->addField('transac');
		$grid->label('Transac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('observa');
		$grid->label('Observa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('ifiscal');
		$grid->label('Ifiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:38, maxlength: 38 }',
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}'
		);
		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('DINE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('DINE','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('DINE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('DINE','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: dineadd, editfunc: dineedit, delfunc: dinedel, viewfunc: dineshow");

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
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('dine');

		$response   = $grid->getData('dine', array(array()), array(), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData()
	{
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
				$check = $this->datasis->dameval("SELECT count(*) FROM dine WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('dine', $data);
					echo "Registro Agregado";

					logusu('DINE',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM dine WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM dine WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE dine SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("dine", $data);
				logusu('DINE',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('dine', $data);
				logusu('DINE',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM dine WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM dine WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM dine WHERE id=$id ");
				logusu('DINE',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('concepto');
		$grid->label('Concepto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('referen');
		$grid->label('Referen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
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


		$grid->addField('denomi');
		$grid->label('Denomi');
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


		$grid->addField('compuca');
		$grid->label('Compuca');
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


		$grid->addField('compumo');
		$grid->label('Compumo');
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


		$grid->addField('total');
		$grid->label('Total');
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


		$grid->setShrinkToFit('false');
		#Set url
		$grid->setUrlput(site_url($this->url.'setdatait/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if ($deployed) {
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdatait( $id = 0 )
	{
		if ($id === 0 ){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM dine");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM dine WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itdine WHERE numero='$numero' ";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait()
	{
	}

	//***********************************
	// DataEdit  
	//***********************************

	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('dine');

		$do->rel_one_to_many('itdine','itdine','numero');
		$edit = new DataDetails($this->tits, $do );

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

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->cajero = new inputField('Cajero','cajero');
		$edit->cajero->rule='';
		$edit->cajero->size =7;
		$edit->cajero->maxlength =5;

		$edit->caja = new inputField('Caja','caja');
		$edit->caja->rule='';
		$edit->caja->size =5;
		$edit->caja->maxlength =3;

		$edit->corte = new inputField('Corte','corte');
		$edit->corte->rule='';
		$edit->corte->size =3;
		$edit->corte->maxlength =1;

		$edit->monedas = new inputField('Monedas','monedas');
		$edit->monedas->rule='numeric';
		$edit->monedas->css_class='inputnum';
		$edit->monedas->size =17;
		$edit->monedas->maxlength =15;

		$edit->parcial = new inputField('Parcial','parcial');
		$edit->parcial->rule='numeric';
		$edit->parcial->css_class='inputnum';
		$edit->parcial->size =17;
		$edit->parcial->maxlength =15;

		$edit->trecibe = new inputField('Trecibe','trecibe');
		$edit->trecibe->rule='numeric';
		$edit->trecibe->css_class='inputnum';
		$edit->trecibe->size =17;
		$edit->trecibe->maxlength =15;

		$edit->recibido = new inputField('Recibido','recibido');
		$edit->recibido->rule='numeric';
		$edit->recibido->css_class='inputnum';
		$edit->recibido->size =17;
		$edit->recibido->maxlength =15;

		$edit->computa = new inputField('Computa','computa');
		$edit->computa->rule='numeric';
		$edit->computa->css_class='inputnum';
		$edit->computa->size =17;
		$edit->computa->maxlength =15;

		$edit->diferen = new inputField('Diferen','diferen');
		$edit->diferen->rule='numeric';
		$edit->diferen->css_class='inputnum';
		$edit->diferen->size =17;
		$edit->diferen->maxlength =15;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->codbanc = new inputField('Codbanc','codbanc');
		$edit->codbanc->rule='';
		$edit->codbanc->size =4;
		$edit->codbanc->maxlength =2;

		$edit->fondo = new inputField('Fondo','fondo');
		$edit->fondo->rule='numeric';
		$edit->fondo->css_class='inputnum';
		$edit->fondo->size =14;
		$edit->fondo->maxlength =12;

		$edit->nfiscal = new inputField('Nfiscal','nfiscal');
		$edit->nfiscal->rule='';
		$edit->nfiscal->size =40;
		$edit->nfiscal->maxlength =38;

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->transac = new inputField('Transac','transac');
		$edit->transac->rule='';
		$edit->transac->size =10;
		$edit->transac->maxlength =8;

		$edit->observa = new textareaField('Observa','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 70;
		$edit->observa->rows = 4;

		$edit->ifiscal = new inputField('Ifiscal','ifiscal');
		$edit->ifiscal->rule='';
		$edit->ifiscal->size =40;
		$edit->ifiscal->maxlength =38;


		//******************************************************************
		// Detalle 
		$edit->numero = new inputField('Numero','numero_<#i#>');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;
		$edit->numero->rel_id ='itdine';

		$edit->tipo = new inputField('Tipo','tipo_<#i#>');
		$edit->tipo->rule='';
		$edit->tipo->size =4;
		$edit->tipo->maxlength =2;
		$edit->tipo->rel_id ='itdine';

		$edit->concepto = new inputField('Concepto','concepto_<#i#>');
		$edit->concepto->rule='';
		$edit->concepto->size =5;
		$edit->concepto->maxlength =3;
		$edit->concepto->rel_id ='itdine';

		$edit->referen = new inputField('Referen','referen_<#i#>');
		$edit->referen->rule='';
		$edit->referen->size =22;
		$edit->referen->maxlength =20;
		$edit->referen->rel_id ='itdine';

		$edit->cantidad = new inputField('Cantidad','cantidad_<#i#>');
		$edit->cantidad->rule='numeric';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->size =8;
		$edit->cantidad->maxlength =6;
		$edit->cantidad->rel_id ='itdine';

		$edit->denomi = new inputField('Denomi','denomi_<#i#>');
		$edit->denomi->rule='numeric';
		$edit->denomi->css_class='inputnum';
		$edit->denomi->size =12;
		$edit->denomi->maxlength =10;
		$edit->denomi->rel_id ='itdine';

		$edit->compuca = new inputField('Compuca','compuca_<#i#>');
		$edit->compuca->rule='numeric';
		$edit->compuca->css_class='inputnum';
		$edit->compuca->size =7;
		$edit->compuca->maxlength =5;
		$edit->compuca->rel_id ='itdine';

		$edit->compumo = new inputField('Compumo','compumo_<#i#>');
		$edit->compumo->rule='numeric';
		$edit->compumo->css_class='inputnum';
		$edit->compumo->size =17;
		$edit->compumo->maxlength =15;
		$edit->compumo->rel_id ='itdine';

		$edit->total = new inputField('Total','total_<#i#>');
		$edit->total->rule='numeric';
		$edit->total->css_class='inputnum';
		$edit->total->size =17;
		$edit->total->maxlength =15;
		$edit->total->rel_id ='itdine';

		//******************************************************************

		$edit->buttons('add_rel');

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$conten['form']  =& $edit;
			$this->load->view('view_dine', $conten);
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
		if (!$this->db->table_exists('dine')) {
			$mSQL="CREATE TABLE `dine` (
			  `numero` varchar(8) NOT NULL DEFAULT '',
			  `fecha` date DEFAULT NULL,
			  `cajero` varchar(5) DEFAULT NULL,
			  `caja` char(3) DEFAULT NULL,
			  `corte` char(1) DEFAULT NULL,
			  `monedas` decimal(15,2) DEFAULT NULL,
			  `parcial` decimal(15,2) DEFAULT NULL,
			  `trecibe` decimal(15,2) DEFAULT NULL,
			  `recibido` decimal(15,2) DEFAULT NULL,
			  `computa` decimal(15,2) DEFAULT NULL,
			  `diferen` decimal(15,2) DEFAULT NULL,
			  `usuario` varchar(12) DEFAULT NULL,
			  `codbanc` char(2) DEFAULT NULL,
			  `fondo` decimal(12,2) DEFAULT '0.00',
			  `nfiscal` varchar(38) DEFAULT NULL,
			  `estampa` date DEFAULT NULL,
			  `hora` varchar(8) DEFAULT NULL,
			  `transac` varchar(8) DEFAULT NULL,
			  `observa` text,
			  `ifiscal` varchar(38) DEFAULT NULL,
			  PRIMARY KEY (`numero`),
			  KEY `fecha` (`fecha`,`caja`,`cajero`)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('dine');
		//if(!in_array('<#campo#>',$campos)){ }
	}

	function instalar(){
		if (!$this->db->table_exists('itdine')) {
			$mSQL="CREATE TABLE `itdine` (
			  `numero` char(8) DEFAULT NULL,
			  `tipo` char(2) DEFAULT NULL,
			  `concepto` char(3) DEFAULT NULL,
			  `referen` char(20) DEFAULT NULL,
			  `cantidad` decimal(6,0) DEFAULT NULL,
			  `denomi` decimal(10,2) DEFAULT NULL,
			  `compuca` decimal(5,0) DEFAULT '0',
			  `compumo` decimal(15,2) DEFAULT '0.00',
			  `total` decimal(15,2) DEFAULT NULL
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('itdine');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}



//******************************************************************
// View

/*

<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'){
	echo $form->output;
} else {
	$html='<tr id="tr_itstra_<#i#>">';
	$campos=$form->template_details('itdine');
	foreach($campos as $nom=>$nan){
		$pivot=$nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		$html.='<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
}
if($form->_status!='show') {
	$html.='<td class="littletablerow"><a href=# onclick=\'del_itdine(<#i#>);return false;\'>'.img('images/delete.jpg').'</a></td>';
}
$html.='</tr>';
$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){
?>

<script language="javascript" type="text/javascript">
itstra_cont=<?php echo $form->max_rel_count['itdine'] ?>;
$(function(){
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	for(var i=0;i < <?php echo $form->max_rel_count['itdine']; ?>;i++){
		autocod(i.toString());
	}
	$('input[name^="cantidad_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itdine();
			return false;
		}
	});
});
function post_modbus(id){
	//var id      = i.toString();
	var descrip = $('#descrip_'+id).val();
	$('#descrip_'+id+'_val').text(descrip);
	$('#cantidad_'+id).focus();
}
//Agrega el autocomplete
function autocod(id){
	$('#codigo_'+id).autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinvart'); ?>",
				type: 'POST',
				dataType: 'json',
				data: "q="+req.term,
				success:
					function(data){
						var sugiere = [];
						$.each(data,
							function(i, val){
								sugiere.push( val );
							}
						);
						add(sugiere);
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigo_'+id).attr('readonly','readonly');
			$('#codigo_'+id).val(ui.item.codigo);
			$('#descrip_'+id).val(ui.item.descrip);
			post_modbus(id);
			setTimeout(function(){ $('#codigo_'+id).removeAttr('readonly'); }, 1500);
		}
	});
}

function add_itdine(){
	var htm = <?php echo $campos; ?>;
	can = itdine_cont.toString();
	con = (itdine_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__UTPL__").before(htm);
	$("#cantidad_"+can).numeric(".");
	$("#codigo_"+can).focus();
	autocod(can);
	$("#cantidad_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itdine();
			return false;
		}
	});
	itstra_cont=itdine_cont+1;
}
function del_itdine(id){
	id = id.toString();
	$('#tr_itdine_'+id).remove();
}
</script>
<?php } ?>
	<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->cajero->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->cajero->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->caja->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->caja->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->corte->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->corte->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->monedas->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->monedas->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->parcial->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->parcial->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->trecibe->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->trecibe->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->recibido->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->recibido->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->computa->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->computa->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->diferen->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->diferen->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->usuario->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->usuario->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->codbanc->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->codbanc->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->fondo->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->fondo->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->nfiscal->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->nfiscal->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->estampa->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->estampa->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->hora->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->hora->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->transac->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->transac->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->observa->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->observa->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->ifiscal->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->ifiscal->output; ?></td>
		</tr>
		<tr><td>&nbsp;</td></tr>
		<tr>
			<td>
			<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>
			<table width='100%'>
				<tr>
					<td bgcolor='#7098D0' width="80">numero</td>
					<td bgcolor='#7098D0' width="80">tipo</td>
					<td bgcolor='#7098D0' width="80">concepto</td>
					<td bgcolor='#7098D0' width="80">referen</td>
					<td bgcolor='#7098D0' width="80">cantidad</td>
					<td bgcolor='#7098D0' width="80">denomi</td>
					<td bgcolor='#7098D0' width="80">compuca</td>
					<td bgcolor='#7098D0' width="80">compumo</td>
					<td bgcolor='#7098D0' width="80">total</td>
				</tr>
				<?php for($i=0;$i<$form->max_rel_count['itdine'];$i++) {
					$obj1 = "numero_$i";
					$obj2 = "tipo_$i";
					$obj3 = "concepto_$i";
					$obj4 = "referen_$i";
					$obj5 = "cantidad_$i";
					$obj6 = "denomi_$i";
					$obj7 = "compuca_$i";
					$obj8 = "compumo_$i";
					$obj9 = "total_$i";

				?>

				<tr id='tr_itdine_<?php echo $i; ?>'>
					<td class="littletablerow"><?php echo $form->$obj1->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj2->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj3->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj4->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj5->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj6->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj7->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj8->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj9->output ?></td>
					<?php if($form->_status!='show') {?>
						<td class="littletablerow"><a href="#" onclick='del_itdine(<?php echo $i; ?>);return false;'><?php echo img("images/delete.jpg"); ?></a></td>
					<?php } ?>
				</tr>
				<?php } ?>
				<tr id='__UTPL__'>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<?php if($form->_status!='show') {?>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<?php } ?>
				</tr>
			</table>
			</div>
			</td>
		</tr>
	</table>
	</fieldset>
<?php echo $form_end; ?>

*/
	$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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


		$grid->addField('caja');
		$grid->label('Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('corte');
		$grid->label('Corte');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('monedas');
		$grid->label('Monedas');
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


		$grid->addField('parcial');
		$grid->label('Parcial');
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


		$grid->addField('trecibe');
		$grid->label('Trecibe');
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


		$grid->addField('recibido');
		$grid->label('Recibido');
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


		$grid->addField('computa');
		$grid->label('Computa');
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


		$grid->addField('diferen');
		$grid->label('Diferen');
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


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('codbanc');
		$grid->label('Codbanc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('fondo');
		$grid->label('Fondo');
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


		$grid->addField('nfiscal');
		$grid->label('Nfiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:38, maxlength: 38 }',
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


		$grid->addField('transac');
		$grid->label('Transac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('observa');
		$grid->label('Observa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('ifiscal');
		$grid->label('Ifiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:38, maxlength: 38 }',
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}'
		);
		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('DINE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('DINE','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('DINE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('DINE','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: dineadd, editfunc: dineedit, delfunc: dinedel, viewfunc: dineshow");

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
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('dine');

		$response   = $grid->getData('dine', array(array()), array(), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData()
	{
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
				$check = $this->datasis->dameval("SELECT count(*) FROM dine WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('dine', $data);
					echo "Registro Agregado";

					logusu('DINE',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM dine WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM dine WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE dine SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("dine", $data);
				logusu('DINE',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('dine', $data);
				logusu('DINE',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM dine WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM dine WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM dine WHERE id=$id ");
				logusu('DINE',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('concepto');
		$grid->label('Concepto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('referen');
		$grid->label('Referen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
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


		$grid->addField('denomi');
		$grid->label('Denomi');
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


		$grid->addField('compuca');
		$grid->label('Compuca');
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


		$grid->addField('compumo');
		$grid->label('Compumo');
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


		$grid->addField('total');
		$grid->label('Total');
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


		$grid->setShrinkToFit('false');
		#Set url
		$grid->setUrlput(site_url($this->url.'setdatait/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if ($deployed) {
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdatait( $id = 0 )
	{
		if ($id === 0 ){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM dine");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM dine WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itdine WHERE numero='$numero' ";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait()
	{
	}

	//***********************************
	// DataEdit  
	//***********************************

	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('dine');

		$do->rel_one_to_many('itdine','itdine','numero');
		$edit = new DataDetails($this->tits, $do );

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

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->cajero = new inputField('Cajero','cajero');
		$edit->cajero->rule='';
		$edit->cajero->size =7;
		$edit->cajero->maxlength =5;

		$edit->caja = new inputField('Caja','caja');
		$edit->caja->rule='';
		$edit->caja->size =5;
		$edit->caja->maxlength =3;

		$edit->corte = new inputField('Corte','corte');
		$edit->corte->rule='';
		$edit->corte->size =3;
		$edit->corte->maxlength =1;

		$edit->monedas = new inputField('Monedas','monedas');
		$edit->monedas->rule='numeric';
		$edit->monedas->css_class='inputnum';
		$edit->monedas->size =17;
		$edit->monedas->maxlength =15;

		$edit->parcial = new inputField('Parcial','parcial');
		$edit->parcial->rule='numeric';
		$edit->parcial->css_class='inputnum';
		$edit->parcial->size =17;
		$edit->parcial->maxlength =15;

		$edit->trecibe = new inputField('Trecibe','trecibe');
		$edit->trecibe->rule='numeric';
		$edit->trecibe->css_class='inputnum';
		$edit->trecibe->size =17;
		$edit->trecibe->maxlength =15;

		$edit->recibido = new inputField('Recibido','recibido');
		$edit->recibido->rule='numeric';
		$edit->recibido->css_class='inputnum';
		$edit->recibido->size =17;
		$edit->recibido->maxlength =15;

		$edit->computa = new inputField('Computa','computa');
		$edit->computa->rule='numeric';
		$edit->computa->css_class='inputnum';
		$edit->computa->size =17;
		$edit->computa->maxlength =15;

		$edit->diferen = new inputField('Diferen','diferen');
		$edit->diferen->rule='numeric';
		$edit->diferen->css_class='inputnum';
		$edit->diferen->size =17;
		$edit->diferen->maxlength =15;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->codbanc = new inputField('Codbanc','codbanc');
		$edit->codbanc->rule='';
		$edit->codbanc->size =4;
		$edit->codbanc->maxlength =2;

		$edit->fondo = new inputField('Fondo','fondo');
		$edit->fondo->rule='numeric';
		$edit->fondo->css_class='inputnum';
		$edit->fondo->size =14;
		$edit->fondo->maxlength =12;

		$edit->nfiscal = new inputField('Nfiscal','nfiscal');
		$edit->nfiscal->rule='';
		$edit->nfiscal->size =40;
		$edit->nfiscal->maxlength =38;

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->transac = new inputField('Transac','transac');
		$edit->transac->rule='';
		$edit->transac->size =10;
		$edit->transac->maxlength =8;

		$edit->observa = new textareaField('Observa','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 70;
		$edit->observa->rows = 4;

		$edit->ifiscal = new inputField('Ifiscal','ifiscal');
		$edit->ifiscal->rule='';
		$edit->ifiscal->size =40;
		$edit->ifiscal->maxlength =38;


		//******************************************************************
		// Detalle 
		$edit->numero = new inputField('Numero','numero_<#i#>');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;
		$edit->numero->rel_id ='itdine';

		$edit->tipo = new inputField('Tipo','tipo_<#i#>');
		$edit->tipo->rule='';
		$edit->tipo->size =4;
		$edit->tipo->maxlength =2;
		$edit->tipo->rel_id ='itdine';

		$edit->concepto = new inputField('Concepto','concepto_<#i#>');
		$edit->concepto->rule='';
		$edit->concepto->size =5;
		$edit->concepto->maxlength =3;
		$edit->concepto->rel_id ='itdine';

		$edit->referen = new inputField('Referen','referen_<#i#>');
		$edit->referen->rule='';
		$edit->referen->size =22;
		$edit->referen->maxlength =20;
		$edit->referen->rel_id ='itdine';

		$edit->cantidad = new inputField('Cantidad','cantidad_<#i#>');
		$edit->cantidad->rule='numeric';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->size =8;
		$edit->cantidad->maxlength =6;
		$edit->cantidad->rel_id ='itdine';

		$edit->denomi = new inputField('Denomi','denomi_<#i#>');
		$edit->denomi->rule='numeric';
		$edit->denomi->css_class='inputnum';
		$edit->denomi->size =12;
		$edit->denomi->maxlength =10;
		$edit->denomi->rel_id ='itdine';

		$edit->compuca = new inputField('Compuca','compuca_<#i#>');
		$edit->compuca->rule='numeric';
		$edit->compuca->css_class='inputnum';
		$edit->compuca->size =7;
		$edit->compuca->maxlength =5;
		$edit->compuca->rel_id ='itdine';

		$edit->compumo = new inputField('Compumo','compumo_<#i#>');
		$edit->compumo->rule='numeric';
		$edit->compumo->css_class='inputnum';
		$edit->compumo->size =17;
		$edit->compumo->maxlength =15;
		$edit->compumo->rel_id ='itdine';

		$edit->total = new inputField('Total','total_<#i#>');
		$edit->total->rule='numeric';
		$edit->total->css_class='inputnum';
		$edit->total->size =17;
		$edit->total->maxlength =15;
		$edit->total->rel_id ='itdine';

		//******************************************************************

		$edit->buttons('add_rel');

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$conten['form']  =& $edit;
			$this->load->view('view_dine', $conten);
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
		if (!$this->db->table_exists('dine')) {
			$mSQL="CREATE TABLE `dine` (
			  `numero` varchar(8) NOT NULL DEFAULT '',
			  `fecha` date DEFAULT NULL,
			  `cajero` varchar(5) DEFAULT NULL,
			  `caja` char(3) DEFAULT NULL,
			  `corte` char(1) DEFAULT NULL,
			  `monedas` decimal(15,2) DEFAULT NULL,
			  `parcial` decimal(15,2) DEFAULT NULL,
			  `trecibe` decimal(15,2) DEFAULT NULL,
			  `recibido` decimal(15,2) DEFAULT NULL,
			  `computa` decimal(15,2) DEFAULT NULL,
			  `diferen` decimal(15,2) DEFAULT NULL,
			  `usuario` varchar(12) DEFAULT NULL,
			  `codbanc` char(2) DEFAULT NULL,
			  `fondo` decimal(12,2) DEFAULT '0.00',
			  `nfiscal` varchar(38) DEFAULT NULL,
			  `estampa` date DEFAULT NULL,
			  `hora` varchar(8) DEFAULT NULL,
			  `transac` varchar(8) DEFAULT NULL,
			  `observa` text,
			  `ifiscal` varchar(38) DEFAULT NULL,
			  PRIMARY KEY (`numero`),
			  KEY `fecha` (`fecha`,`caja`,`cajero`)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('dine');
		//if(!in_array('<#campo#>',$campos)){ }
	}

	function instalar(){
		if (!$this->db->table_exists('itdine')) {
			$mSQL="CREATE TABLE `itdine` (
			  `numero` char(8) DEFAULT NULL,
			  `tipo` char(2) DEFAULT NULL,
			  `concepto` char(3) DEFAULT NULL,
			  `referen` char(20) DEFAULT NULL,
			  `cantidad` decimal(6,0) DEFAULT NULL,
			  `denomi` decimal(10,2) DEFAULT NULL,
			  `compuca` decimal(5,0) DEFAULT '0',
			  `compumo` decimal(15,2) DEFAULT '0.00',
			  `total` decimal(15,2) DEFAULT NULL
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('itdine');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}



//******************************************************************
// View

/*

<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
if ($form->_status=='delete' || $form->_action=='delete' || $form->_status=='unknow_record'){
	echo $form->output;
} else {
	$html='<tr id="tr_itstra_<#i#>">';
	$campos=$form->template_details('itdine');
	foreach($campos as $nom=>$nan){
		$pivot=$nan['field'];
		$align = (strpos($pivot,'inputnum')) ? 'align="right"' : '';
		$html.='<td class="littletablerow" '.$align.'>'.$pivot.'</td>';
	}
}
if($form->_status!='show') {
	$html.='<td class="littletablerow"><a href=# onclick=\'del_itdine(<#i#>);return false;\'>'.img('images/delete.jpg').'</a></td>';
}
$html.='</tr>';
$campos=$form->js_escape($html);
if(isset($form->error_string)) echo '<div class="alert">'.$form->error_string.'</div>';
echo $form_begin;
if($form->_status!='show'){
?>

<script language="javascript" type="text/javascript">
itstra_cont=<?php echo $form->max_rel_count['itdine'] ?>;
$(function(){
	$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
	$(".inputnum").numeric(".");
	for(var i=0;i < <?php echo $form->max_rel_count['itdine']; ?>;i++){
		autocod(i.toString());
	}
	$('input[name^="cantidad_"]').keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itdine();
			return false;
		}
	});
});
function post_modbus(id){
	//var id      = i.toString();
	var descrip = $('#descrip_'+id).val();
	$('#descrip_'+id+'_val').text(descrip);
	$('#cantidad_'+id).focus();
}
//Agrega el autocomplete
function autocod(id){
	$('#codigo_'+id).autocomplete({
		source: function( req, add){
			$.ajax({
				url:  "<?php echo site_url('ajax/buscasinvart'); ?>",
				type: 'POST',
				dataType: 'json',
				data: "q="+req.term,
				success:
					function(data){
						var sugiere = [];
						$.each(data,
							function(i, val){
								sugiere.push( val );
							}
						);
						add(sugiere);
					},
			})
		},
		minLength: 2,
		select: function( event, ui ) {
			$('#codigo_'+id).attr('readonly','readonly');
			$('#codigo_'+id).val(ui.item.codigo);
			$('#descrip_'+id).val(ui.item.descrip);
			post_modbus(id);
			setTimeout(function(){ $('#codigo_'+id).removeAttr('readonly'); }, 1500);
		}
	});
}

function add_itdine(){
	var htm = <?php echo $campos; ?>;
	can = itdine_cont.toString();
	con = (itdine_cont+1).toString();
	htm = htm.replace(/<#i#>/g,can);
	htm = htm.replace(/<#o#>/g,con);
	$("#__UTPL__").before(htm);
	$("#cantidad_"+can).numeric(".");
	$("#codigo_"+can).focus();
	autocod(can);
	$("#cantidad_"+can).keypress(function(e) {
		if(e.keyCode == 13) {
		    add_itdine();
			return false;
		}
	});
	itstra_cont=itdine_cont+1;
}
function del_itdine(id){
	id = id.toString();
	$('#tr_itdine_'+id).remove();
}
</script>
<?php } ?>
	<fieldset  style='border: 1px outset #FEB404;background: #FFFCE8;'>
	<table width='100%'>
		<tr>
			<td class="littletablerowth"><?php echo $form->numero->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->numero->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->fecha->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->fecha->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->cajero->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->cajero->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->caja->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->caja->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->corte->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->corte->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->monedas->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->monedas->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->parcial->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->parcial->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->trecibe->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->trecibe->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->recibido->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->recibido->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->computa->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->computa->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->diferen->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->diferen->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->usuario->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->usuario->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->codbanc->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->codbanc->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->fondo->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->fondo->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->nfiscal->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->nfiscal->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->estampa->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->estampa->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->hora->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->hora->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->transac->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->transac->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->observa->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->observa->output; ?></td>
		</tr>
		<tr>
			<td class="littletablerowth"><?php echo $form->ifiscal->label;  ?></td>
			<td class="littletablerow"  ><?php echo $form->ifiscal->output; ?></td>
		</tr>
		<tr><td>&nbsp;</td></tr>
		<tr>
			<td>
			<div style='overflow:auto;border: 1px solid #9AC8DA;background: #FAFAFA;height:250px'>
			<table width='100%'>
				<tr>
					<td bgcolor='#7098D0' width="80">numero</td>
					<td bgcolor='#7098D0' width="80">tipo</td>
					<td bgcolor='#7098D0' width="80">concepto</td>
					<td bgcolor='#7098D0' width="80">referen</td>
					<td bgcolor='#7098D0' width="80">cantidad</td>
					<td bgcolor='#7098D0' width="80">denomi</td>
					<td bgcolor='#7098D0' width="80">compuca</td>
					<td bgcolor='#7098D0' width="80">compumo</td>
					<td bgcolor='#7098D0' width="80">total</td>
				</tr>
				<?php for($i=0;$i<$form->max_rel_count['itdine'];$i++) {
					$obj1 = "numero_$i";
					$obj2 = "tipo_$i";
					$obj3 = "concepto_$i";
					$obj4 = "referen_$i";
					$obj5 = "cantidad_$i";
					$obj6 = "denomi_$i";
					$obj7 = "compuca_$i";
					$obj8 = "compumo_$i";
					$obj9 = "total_$i";

				?>

				<tr id='tr_itdine_<?php echo $i; ?>'>
					<td class="littletablerow"><?php echo $form->$obj1->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj2->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj3->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj4->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj5->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj6->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj7->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj8->output ?></td>
					<td class="littletablerow"><?php echo $form->$obj9->output ?></td>
					<?php if($form->_status!='show') {?>
						<td class="littletablerow"><a href="#" onclick='del_itdine(<?php echo $i; ?>);return false;'><?php echo img("images/delete.jpg"); ?></a></td>
					<?php } ?>
				</tr>
				<?php } ?>
				<tr id='__UTPL__'>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<?php if($form->_status!='show') {?>
					<td class="littletablefooterb" align="right">&nbsp;</td>
					<?php } ?>
				</tr>
			</table>
			</div>
			</td>
		</tr>
	</table>
	</fieldset>
<?php echo $form_end; ?>

*/



/* 
class dine extends Controller{
	function dine(){
		parent::Controller();
		$this->load->library("rapyd");
		//$this->datasis->modulo_id(103,1);
	}
		
	function index(){
		redirect("ventas/dine/filteredgrid");	
	}

	function filteredgrid(){
		$this->rapyd->load("datafilter","datagrid");
			
		$filter = new DataFilter("Filtro de Arqueo de Caja",'dine');
					  
		$filter->fechad = new dateonlyField("Desde", "fechad",'d/m/Y');
		$filter->fechah = new dateonlyField("Hasta", "fechah",'d/m/Y');
		$filter->fechad->db_name =$filter->fechah->db_name="fecha";
		$filter->fechad->clause=$filter->fechah->clause="where";
		$filter->fechah->size=$filter->fechad->size=12;		  
		$filter->fechad->operator=">="; 
		$filter->fechah->operator="<=";
		$filter->fechah->group=$filter->fechad->group="Fecha";
		  
		$filter->numero= new inputField("Numero","numero");
		$filter->numero->size=13;
		$filter->numero->maxlength=8;
			
		$filter->cajero = new dropdownField("Cajero", "cajero");
		$filter->cajero->option("","");
		$filter->cajero->options("SELECT cajero,cajero as valor FROM dine GROUP BY cajero ORDER BY cajero");	
		$filter->cajero->style='width:100px;';
		  
		$filter->caja = new dropdownField("Caja", "caja");
		$filter->caja->option("","");
		$filter->caja->options("SELECT caja, caja as valor FROM dine GROUP BY caja ORDER BY caja");
		$filter->caja->style='width:100px;';
		  
		$filter->buttons("reset","search");
		$filter->build();
		  
		$uri = anchor('ventas/dine/dataedit/show/<#numero#>','<#numero#>');
		  
		$grid = new DataGrid("Lista de Arqueo de Caja");
		$grid->per_page=15;
			
		$grid->column("Numero",    $uri);
		$grid->column("Cajero",   "cajero");
		$grid->column("Caja",     "caja");
		$grid->column("Fecha",    "fecha");

		$grid->column("Monedas",     "<number_format><#monedas#>|2</number_format>",   "align=right");
		$grid->column("Recibido",    "<number_format><#recibido#>|2</number_format>",  "align=right");
		$grid->column("Computacion", "<number_format><#computa#>|2</number_format>",   "align=right");
		$grid->column("Diferencia",  "<number_format><#diferen#>|2</number_format>",   "align=right");
			
		//$grid->add("ventas/dine/dataedit/create");
		$grid->build();		  
		   
		$data['content'] = $filter->output.$grid->output; 
		$data['title']   = "<h1>Arqueo de Caja</h1>";        
		$data["head"]    = $this->rapyd->get_head();	    
		$this->load->view('view_ventanas', $data);
    }
    
	function dataedit(){
		$this->rapyd->load("dataedit","datadetalle","fields","datagrid");								
			
		$edit = new DataEdit("Arqueo de Caja","dine");
		$edit->back_url = site_url("ventas/dine/filteredgrid");			
			
		$edit->post_process("delete","_borra_detalle");
		$edit->post_process('delete','_post_delete');
					
		$edit->fecha = new DateonlyField("Fecha", "fecha");
		$edit->fecha->size = 12;
			
		$edit->numero = new inputField("N&uacute;mero", "numero");
		$edit->numero->size = 15;
			
		$edit->caja = new inputField("Caja", "caja");
		$edit->caja->size = 10;
			
		$edit->cajero = new inputField("Cajero", "cajero");
		$edit->cajero->size = 10;
			
		$edit->monedas = new inputField("Monedas","monedas");
		$edit->monedas->size =20;
			
		$edit->recibido = new inputField("Recibido","recibido");
		$edit->recibido->size = 20;
			
		$edit->computa = new inputField("Computador","computa");
		$edit->computa->size = 20;
			
		$edit->diferen = new inputField("Diferencia", "diferen");
		$edit->diferen->size = 20;
			
		$numero=$edit->_dataobject->get('numero');
			
		$detalle = new DataDetalle($edit->_status);
				
		$detalle->db->select('numero,tipo,referen,cantidad,denomi,compuca,compumo,total');
		$detalle->db->from('itdine');
		$detalle->db->where("numero='$numero'");
		
		$detalle->tipo = new inputField("Tipo", "tipo<#i#>");
		$detalle->tipo->size=7;
		$detalle->tipo->db_name='tipo';
		$detalle->tipo->readonly=TRUE;
		
		$detalle->referen = new inputField("Referencia", "referen<#i#>");
		$detalle->referen->size=30;
		$detalle->referen->db_name='referen';
		
		$detalle->cantidad = new inputField("Cantidad", "cantidad<#i#>");
		$detalle->cantidad->size=10;
		$detalle->cantidad->db_name='cantidad';
		
		$detalle->denomi = new inputField("Denominacion","denomi<#i#>");
		$detalle->denomi->size=20;
		$detalle->denomi->db_name='denomi';
		
		$detalle->compuca = new inputField("Cant. Computador","compuca<#i#>");
		$detalle->compuca->size=20;
		$detalle->compuca->db_name='compuca';
		
		$detalle->compumo = new inputField("Monto Computador","compumo<#i#>");
		$detalle->compumo->size=20;
		$detalle->compumo->db_name='compumo';
		
		$detalle->total = new inputField("Total","total<#i#>");
		$detalle->total->size=20;
		$detalle->total->db_name='total';			
		
		//fin de campos para detalle
		
		$detalle->onDelete('totalizar()');
		$detalle->onAdd('totalizar()');
		$detalle->style="width:110px";
			
		//Columnas del detalle
		$detalle->column("Tipo"             , "<#tipo#>");
		$detalle->column("Referencia"       , "<#referen#>");
		$detalle->column("Cantidad"         , "<#cantidad#>");
		$detalle->column("Denominacion"     , "<#denomi#>");
		$detalle->column("Cant. Computador" , "<#compuca#>");
		$detalle->column("Monto Computador" , "<#compumo#>");
		$detalle->column("Total"            , "<#total#>");
			
		$detalle->build();	
		$conten["detalle"] = $detalle->output;
			
		$edit->detalle=new freeField("detalle", 'detalle',$detalle->output);
			
		$edit->buttons("delete", "back");
		$edit->build();
	
		$conten["form"]  =&  $edit;
		$data['content'] = $this->load->view('view_dine', $conten,true);
		$data["head"]    = script("tabber.js").script("prototype.js").$this->rapyd->get_head().script("scriptaculous.js").script("effects.js");
		$data['title']   = '<h1>Arqueo de Caja</h1>';
		$this->load->view('view_ventanas', $data);
	}
	
	function _borra_detalle($do){
		$numero=$do->get('numero');
		$sql = "DELETE FROM itdine WHERE numero='$numero'";
		$this->db->query($sql);
	}

	function _post_delete($do){
		$codigo=$do->get('numero');				
		logusu('dine',"Arqueo de caja '$numero' ELIMINADO");
	}
}*/
?>
