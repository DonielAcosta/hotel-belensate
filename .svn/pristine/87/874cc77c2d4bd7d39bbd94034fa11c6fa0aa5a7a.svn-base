<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
require_once(BASEPATH.'application/controllers/validaciones.php');
class Ordc extends Controller {
	var $mModulo = 'ORDC';
	var $titp    = 'Orden de Compras';
	var $tits    = 'Orden de Compras';
	var $url     = 'compras/ordc/';
	var $chrepetidos = array();

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'ORDC', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 1100, 750, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//*****************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$param['grids'][] = $grid1->deploy();

		$readyLayout = $grid->readyLayout2( 212, 232, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'imprime', 'img'=>'assets/default/images/print.png',  'alt' => 'Reimprimir Documento', 'tema'=>'anexos', 'label'=>'Imprimir Orden'));
		//Imprimir recibo
		if($this->datasis->sidapuede('ORDCOTR','ORDCTICKET%')){
			$grid->wbotonadd(array('id'=>'imprimirt' ,'img'=>'assets/default/images/print.jpeg','alt' => 'Reimprimir', 'tema'=>'anexos', 'label'=>'Reimprimir Recibo'));
		}
		$grid->wbotonadd(array('id'=>'bcorreo', 'img'=>'assets/default/images/mail_btn.png','alt' => 'Reimprimir Documento','tema'=>'anexos', 'label'=>'Enviar Notificacion'));

		if($this->datasis->sidapuede('ORDC','MODIFICA%') || $this->datasis->sidapuede('ORDC','ORDCMODI%')){
			$grid->wbotonadd(array('id'=>'cstatus', 'img'=>'assets/default/images/cerrar.png', 'alt' => 'Cerrar Orden', 'label'=>'Cerrar Orden'));
		}

		include(APPPATH.'config/database'.EXT);
		if(isset($db['farmax'])){
			$grid->wbotonadd(array('id'=>'efarmasis', 'img'=>'images/arrow_up.png', 'alt' => 'Enviar orden a FarmaSIS', 'label'=>'Enviar a FarmaSIS'));
		}
		//$grid->wbotonadd(array('id'=>'agregar',  'img'=>'images/agrega4.png' , 'alt' => 'Agregar'    , 'label'=>'Agregar Orden'       ));
		//$grid->wbotonadd(array('id'=>'modifica', 'img'=>'images/editar.png'  , 'alt' => 'Modificar'  , 'label'=>'Modificar Orden'    ));
		$WestPanel = $grid->deploywestp();

		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		//$param['EastPanel']  = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('ORDC', 'JQ');
		$param['otros']        = $this->datasis->otros('ORDC', 'JQ');
		$param['centerpanel']  = $centerpanel;
		//$param['funciones']    = $funciones;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	function bodyscript($grid0, $grid1){
		$bodyscript ='<script type="text/javascript">';

		$bodyscript .= '
		function ordcadd(){
			var id   = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var ruta = "'.site_url($this->url.'dataedit/create').'";
			//if(id){
			//	var ret = $("#newapi'.$grid0.'").getRowData(id);
			//	favo = "S";
			//	ruta = "'.site_url($this->url.'dataedit/modify/').'/"+id;
			//}
			$.post(ruta,
			function(data){
				$("#fedita").dialog( {height: 640, width: 1000, title: "Agregar"} );
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function ordcedit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").dialog( {height: 640, width: 1000, title: "Editar"} );
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function ordcshow(){
			var id     = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").dialog( {height: 550, width: 870, title: "Mostrar Registro"} );
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		if($this->datasis->sidapuede('SCST','TODOS')){
			$bodyscript .= '
			function scstshow(id){
				$.post("'.site_url('compras/scst/solo/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog("open");
				});
			};';
		}else{
			$bodyscript .= '
			function scstshow(id){
				$.prompt("<h1>No tiene acceso a compras</h1>");
			};';
		}

		$bodyscript .= '
		$("#bcorreo").click(function(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mgene = {
				state0: {
					html:"<h1>Enviar notificacion por email?</h1>",
					buttons: { Cancelar: false, Aceptar: true },
					focus: 1,
					submit:function(e,v,m,f){
						if(v){
							e.preventDefault();
							$.post(\''.site_url('formatos/archivo/ORDC').'/\'+id,
								function( adjunto ){
									$.post("'.site_url('compras/ordc/notifica').'",
									{ reg : id, forma : "ORDENC", "adjunto": adjunto }).done(
										function(data){
											$.prompt.goToState("state1");
									});
								});
							return false;
						}
					}
				},
				state1: {
					html:"<h2>Envio efectuado!</h2> ",
					buttons: { Salir: 0 },
					focus: 1,
					submit:function(e,v,m,f){
						$.prompt.close();
					}
				}};
				$.prompt(mgene);
			} else { $.prompt("<h1>Por favor Seleccione una Orden</h1>");}
		});';


		$bodyscript .= '
		function ordcdel() {
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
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
		$(function(){
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = jQuery("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');

			$("#cstatus").hide();

		';

		$bodyscript .= '
		$("#cstatus").click(function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				if(ret.status!="CE"){
					$.post("'.site_url($this->url.'cstatus').'/"+id, function(data){
						jQuery("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
						$("#cstatus").hide();
					});
				}else{
					$.prompt("<h1>Orden ya cerrada</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione una orden</h1>");
			}
		});';

		$bodyscript .='
		$("#efarmasis").click(function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				var url = "'.site_url($this->url.'enviafarmasis').'/"+ret.numero;
				$.get(url, function(data){
					$.prompt("<h1>"+data+"</h1>");
					$("#newapi'.$grid0.'").trigger("reloadGrid");
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		$bodyscript .='
		$("#imprime").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);

				btns = { "Con precios": "N","Sin precios":"S", "Recepcion":"R", "Cancelar":"C"};

				$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2><input type=\'checkbox\' id=\'impspend\' value=\'S\'> <label for=\'impspend\'>Solo pendientes</label>",{
					buttons: btns,
					submit: function(e,v,m,f){
						var pend=\'N\';
						if($(\'#impspend\').is(\':checked\')){
							pend=\'S\';
						}
						if(v=="S"){
							window.open(\''.site_url('formatos/ver/ORDC').'/\'+id+"/S/"+pend, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v=="N"){
							window.open(\''.site_url('formatos/ver/ORDC').'/\'+id+"/N/"+pend, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v=="R"){
							window.open(\''.site_url('formatos/ver/ORDCREC').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}
					}
				});

			}else{
				$.prompt("<h1>Por favor Seleccione una orden</h1>");
			}
		});';
		
		//Imprimir recibo
		$bodyscript .='
		$("#imprimirt").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);

				btns = { "Con precios": "N","Sin precios":"S", "Recepcion":"R", "Cancelar":"C"};

				$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2><input type=\'checkbox\' id=\'impspend\' value=\'S\'> <label for=\'impspend\'>Solo pendientes</label>",{
					buttons: btns,
					submit: function(e,v,m,f){
						var pend=\'N\';
						if($(\'#impspend\').is(\':checked\')){
							pend=\'S\';
						}
						if(v=="S"){
							window.open(\''.site_url('formatos/descargartxt/ORDCRECIBO').'/\'+id+"/S/"+pend, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v=="N"){
							window.open(\''.site_url('formatos/descargartxt/ORDCRECIBO').'/\'+id+"/N/"+pend, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v=="R"){
							window.open(\''.site_url('formatos/descargartxt/ORDCRECREC').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}
					}
				});

			}else{
				$.prompt("<h1>Por favor Seleccione una orden</h1>");
			}
		});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 520, width: 870, modal: true,
			buttons: {
				"Guardar": function(){
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
					var bValid = true;
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						error: function (xhr, ajaxOptions, thrownError) {
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
						},
						success: function(r,s,x){
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
							try{
								var json = JSON.parse(r);
								if(json.status == "A"){
									apprise("Registro Guardado");
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									'.$this->datasis->jwinopen(site_url('formatos/ver/ORDC').'/\'+json.pk.id+\'/id\'').';
									if(typeof(bus_sug)=="object") bus_sug.close();
									return true;
								} else {
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					});
				},
				"Cancelar": function() {
					if(typeof(bus_sug)=="object") bus_sug.close();
					$("#fedita").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function(){
				$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
				if(typeof(bus_sug)=="object") bus_sug.close();
				$("#fedita").html("");
				allFields.val( "" ).removeClass( "ui-state-error" );
			},
			open: function(){
				$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
			},
			beforeClose: function(event, ui){
				return confirm("Seguro desea cerrar?");
			}
		});';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 1200, width: 1200, modal: true,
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

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 45,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.status !== undefined){
					if(aData.status=="PE"){
						tips = "Pendiente";
					}else if(aData.status=="CE"){
						tips = "Cerrado";
					}else if(aData.status=="BA"){
						tips = "BackOrder";
					}else{
						tips = "Factura Guardada";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));

		$grid->addField('recibida');
		$grid->label('Recib');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 45,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.status !== undefined){
					if(aData.recibida=="N"){
						tips = "No recibida";
					}else if(aData.recibida=="P"){
						tips = "Recibida Parcialmente";
					}else if(aData.recibida=="S"){
						tips = "Recibida";
					}else{
						tips = "Indeterminado";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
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

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('proveed');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));

		$grid->addField('nombre');
		$grid->label('Nombre Proveedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));
		$grid->addField('dolar');
		$grid->label('Tasa $');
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


		$grid->addField('montotot');
		$grid->label('Sub Total');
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


		$grid->addField('montoiva');
		$grid->label('I.V.A.');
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

		$grid->addField('montonet');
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

		$grid->addField('montonetd');
		$grid->label('Total $');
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


/*
		$grid->addField('montofac');
		$grid->label('Montofac');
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

		$grid->addField('condi');
		$grid->label('Condiciones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('codban');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));


		$grid->addField('tipo_op');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));


		$grid->addField('cheque');
		$grid->label('Cheque');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));


		$grid->addField('comprob');
		$grid->label('Comprobante');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 6 }',
		));

		$grid->addField('anticipo');
		$grid->label('Anticipo');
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


		$grid->addField('fechafac');
		$grid->label('Fechafac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('arribo');
		$grid->label('Arribo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('mdolar');
		$grid->label('Mdolar');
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

		$grid->addField('peso');
		$grid->label('Peso');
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

/*
		$grid->addField('benefi');
		$grid->label('Benefi');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));

		$grid->addField('condi1');
		$grid->label('Condiciones 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));


		$grid->addField('condi2');
		$grid->label('Condiciones 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));


		$grid->addField('condi3');
		$grid->label('Condiciones 3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));
*/

		$grid->addField('transac');
		$grid->label('Transaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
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


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('modificado');
		$grid->label('Modificado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));
/*
		$grid->addField('cliente');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));
*/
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
		$grid->setHeight('200');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('function(id){
				if(id){
					var ret = jQuery(gridId1).getRowData(id);
					if(ret.status!="CE"){ $("#cstatus").show(); }else{ $("#cstatus").hide(); }
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			},
			afterInsertRow:
			function( rid, aData, rowe){
				if ( aData.status == "PE"  ){
					$(this).jqGrid( "setCell", rid, "status", "", {color:"#FFFFFF", background:"#166D05" });
				} else if ( aData.status == "BA" ){
					$(this).jqGrid( "setCell", rid, "status", "", {color:"#000000", background:"#FCE40C" });
				} else {
					$(this).jqGrid( "setCell", rid, "status", "", {color:"#FFFFFF", background:"#06276B" });
				}
				
				if ( aData.recibida == "P"  ){
					$(this).jqGrid( "setCell", rid, "recibida", "", {background:"#FCFCAA" });
				} else if ( aData.recibida == "S" ){
					$(this).jqGrid( "setCell", rid, "recibida", "", {background:"#B3F7B3" });
				}
				
				
			}
		');

		$grid->setOndblClickRow('');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 460, height:280, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 460, height:280, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		$grid->setBarOptions('addfunc: ordcadd, editfunc: ordcedit, delfunc: ordcdel, viewfunc: ordcshow');

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('ORDC','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('ORDC','MODIFICA%') || $this->datasis->sidapuede('ORDC','ORDCMODI%'));
		$grid->setDelete( $this->datasis->sidapuede('ORDC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('ORDC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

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
	// Notificar por Correo
	function notifica(){
		$id       = $this->input->post('reg');
		$forma    = $this->input->post('forma');
		$adjunto  = $this->input->post('adjunto');

		$id     = intval($id);
		$mSQL = '
		SELECT a.id, a.numero, b.email correo, a.fecha, a.montonet
		FROM ordc a
		JOIN sprv b ON a.proveed = b.proveed
		WHERE a.id='.$id;

		if($id>0) $this->datasis->mandaemail( $id, $forma, $mSQL, array() ,$adjunto );

	}


	function cstatus($id){
		$id = intval($id);
		if($id>0){
			$drow  = $this->datasis->damerow('SELECT status,numero FROM ordc WHERE id='.$id);
			if(!empty($drow)){
				if($drow['status']!='CE'){
					$dbnumero = $this->db->escape($drow['numero']);

					$mSQL="SELECT codigo,cantidad,recibido FROM itordc WHERE numero=${dbnumero}";
					$query = $this->db->query($mSQL);
					if ($query->num_rows() > 0){
						foreach ($query->result() as $row){
							$itcodigo   = $row->codigo;
							$itcana     = floatval($row->cantidad);
							$itrecibido = floatval($row->recibido);
							$itsaldo    = $itcana-$itrecibido;
							if($itsaldo>=0){
								$mSQL = "UPDATE sinv SET exord=IF(${itsaldo}>exord,0, exord-${itsaldo}) WHERE codigo=".$this->db->escape($itcodigo);
								$ban  = $this->db->simple_query($mSQL);
								if($ban==false){ memowrite($mSQL,'ordc'); }
							}
						}
					}
					$ban = $this->db->simple_query("UPDATE ordc SET status='CE' WHERE id=${id}");
					if($ban==false){ memowrite($mSQL,'ordc'); }
					logusu('ordc','O.Compra '.$drow['numero'].' CERRADA');
				}
			}
		}
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('ordc');

		$response   = $grid->getData('ordc', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData(){
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 15 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 45 }',
		));


		$grid->addField('cantidad');
		$grid->label('Cantidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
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
			'width'         => 70,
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

		
		$grid->addField('costod');
		$grid->label('Costo $');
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

		$grid->addField('descu');
		$grid->label('Descuento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('importe');
		$grid->label('Importe');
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

		$grid->addField('imported');
		$grid->label('Importe $');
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

		$grid->addField('codprv');
		$grid->label('C.Proveedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('iva');
		$grid->label('IVA');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('montoiva');
		$grid->label('Impuesto G.');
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

/*
		$grid->addField('control');
		$grid->label('Control');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));
*/

		$grid->addField('garantia');
		$grid->label('Garant&iacute;a');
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

/*
		$grid->addField('ultimo');
		$grid->label('Ultimo');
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


		$grid->addField('transac');
		$grid->label('Transac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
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
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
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


		$grid->addField('modificado');
		$grid->label('Modificado');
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
		$grid->setHeight('170');
		//$grid->setTitle($this->titp);
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){if (id){var ret = $("#titulos").getRowData(id);}},
			cellEdit: true,
			cellsubmit: "remote",
			cellurl: "'.site_url($this->url.'setdatait/').'"
		');
		$grid->setOndblClickRow('');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		$grid->setRowNum(100);
		$grid->setShrinkToFit('false');

		#Set url
		//$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if($deployed){
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdatait(){
		$id = $this->uri->segment(4);
		if($id == false){
			$id = $this->datasis->dameval("SELECT MAX(id) AS id FROM ordc");
		}
		$dbid=intval($id);
		$numero  = $this->datasis->dameval("SELECT numero FROM ordc WHERE id=${dbid}");
		$dbnumero= $this->db->escape($numero);
		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itordc');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itordc WHERE numero=${dbnumero} ${orderby}";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;

	}

	function filteredgrid(){
		echo 'Opcion Eliminada';
	}

	//******************************************************************
	// Dataedit
	function dataedit($status=''){
		$this->rapyd->load('dataobject','datadetails');

		$sprvbus=array(
			'tabla'   =>'sprv',
			'columnas'=>array(
				'proveed' =>'C&oacute;digo Proveedor',
				'nombre'=>'Nombre',
				'rif'=>'RIF'),
			'filtro'  => array('proveed'=>'C&oacute;digo Proveedor','nombre'=>'Nombre'),
			'retornar'=> array('proveed'=>'proveed', 'nombre'=>'nombre'),
			'script'  => array('post_modbus_sprv()'),
			'titulo'  =>'Buscar Proveedor');


		//$btn=$this->datasis->p_modbus($modbus,'<#i#>');

		$do = new DataObject('ordc');
		$do->rel_one_to_many('itordc', 'itordc', 'numero');
		$do->pointer('sprv' ,'sprv.proveed=ordc.proveed','sprv.nombre AS sprvnombre','left');
		$do->rel_pointer('itordc','sinv','itordc.codigo=sinv.codigo','sinv.descrip AS sinvdescrip, sinv.base1 AS sinvprecio1, sinv.base2 AS sinvprecio2, sinv.base3 AS sinvprecio3, sinv.base4 AS sinvprecio4, sinv.iva AS sinviva, sinv.peso AS sinvpeso,sinv.tipo AS sinvtipo');

		$edit = new DataDetails('Orden de Compra', $do);
		$edit->on_save_redirect=false;
		$edit->back_url = site_url('compras/ordc/filteredgrid');
		$edit->set_rel_title('itordc','Producto <#o#>');

		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'required';
		$edit->fecha->mode = 'autohide';
		$edit->fecha->size = 12;
		$edit->fecha->calendar = false;

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode='autohide';
		$edit->numero->maxlength=8;
		$edit->numero->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when=array('show','modify');

		$edit->moneda = new dropdownField('Moneda', 'moneda');
		$edit->moneda->option('VES','Bolivar');
		$edit->moneda->option('USD','US dolar');
		$edit->moneda->style='width:100px;';
		$edit->moneda->onchange='cmoneda()';

		$edit->peso = new inputField('Peso', 'peso');
		$edit->peso->css_class = 'inputnum';
		$edit->peso->type      = 'inputhidden';
		$edit->peso->readonly  = true;
		$edit->peso->size      = 10;

		$edit->proveed = new inputField('Proveedor', 'proveed');
		$edit->proveed->size     = 7;
		$edit->proveed->autocomplete=false;
		$edit->proveed->rule     = 'required';
		$edit->proveed->append($this->datasis->modbus($sprvbus));

		$edit->dolar  = new inputField('Cambio', 'dolar');
		$edit->dolar->size = 7;
		$edit->dolar->css_class   = 'inputnum';
		$tasa = $this->datasis->tasafecha('','oficial');
		$edit->dolar->insertValue = "$tasa";

		$edit->nombre = new hiddenField('Nombre', 'nombre');
		$edit->nombre->size = 50;
		$edit->nombre->maxlength=40;

		$edit->status = new  dropdownField ('Estatus', 'status');
		$edit->status->option('','');
		$edit->status->option('PE','Pendiente');
		$edit->status->option('CE','Cerrado');
		$edit->status->option('BA','BackOrder');
		$edit->status->style='width:100px;';
		$edit->status->when=array('show');

		$edit->almacen = new  dropdownField ('Almac&eacute;n', 'almacen');
		$edit->almacen->options('SELECT ubica, CONCAT(ubica," ",ubides) nombre FROM caub WHERE gasto<>"S" AND invfis="N" ORDER BY ubica');
		$edit->almacen->rule = 'required';
		//$edit->almacen->mode = 'autohide';
		$edit->almacen->style='width:130px;';
		$alma = $this->datasis->traevalor('ALMACEN');
		if(!empty($alma)){
			$edit->almacen->insertValue=$alma;
		}

		$edit->arribo = new DateonlyField('Fecha de Arribo', 'arribo','d/m/Y');
		$edit->arribo->insertValue = date('Y-m-d');
		$edit->arribo->rule = 'required';
		$edit->arribo->mode = 'autohide';
		$edit->arribo->size = 12;
		$edit->arribo->calendar = false;

		$edit->fechafac = new DateonlyField('Fecha Factura', 'fechafac','d/m/Y');
		$edit->fechafac->insertValue = date('Y-m-d');
		$edit->fechafac->rule = 'required';
		$edit->fechafac->mode = 'autohide';
		$edit->fechafac->size = 12;
		$edit->fechafac->calendar = false;
		$edit->fechafac->when=array('show');

		//**************************************************************
		//  Campos para el detalle
		//
		$edit->codigo = new inputField('C&oacute;digo', 'codigo_<#i#>');
		$edit->codigo->size=15;
		$edit->codigo->db_name='codigo';
		$edit->codigo->autocomplete=false;
		$edit->codigo->db_name  = 'codigo';
		$edit->codigo->rule     = 'required|callback_chcodigoa|callback_chrepetidos';
		$edit->codigo->rel_id   = 'itordc';

		$edit->descrip = new inputField('Descripci&oacute;n <#o#>', 'descrip_<#i#>');
		$edit->descrip->size=70;
		$edit->descrip->db_name='descrip';
		$edit->descrip->type = 'inputhidden';
		$edit->descrip->maxlength=50;
		$edit->descrip->readonly  = true;
		$edit->descrip->rel_id='itordc';

		$edit->cantidad = new inputField('Cantidad', 'cantidad_<#i#>');
		$edit->cantidad->db_name      = 'cantidad';
		$edit->cantidad->css_class    = 'inputnum';
		$edit->cantidad->rel_id       = 'itordc';
		$edit->cantidad->maxlength    = 10;
		$edit->cantidad->size         =  8;
		$edit->cantidad->autocomplete = false;
		$edit->cantidad->onkeyup      = 'importe(<#i#>);diasinv(<#i#>);';
		$edit->cantidad->rule         = 'required|positive';
		$edit->cantidad->showformat   = 'decimal';

		$edit->costo = new inputField('Costo', 'costo_<#i#>');
		$edit->costo->css_class       = 'inputnum';
		$edit->costo->rule            = 'required|positive';
		$edit->costo->onkeyup         = 'importe(<#i#>)';
		$edit->costo->size            = 10;
		$edit->costo->autocomplete    = false;
		$edit->costo->db_name         = 'costo';
		$edit->costo->rel_id          = 'itordc';
		$edit->costo->showformat      = 'decimal';

		$edit->descu = new inputField('descu', 'descu_<#i#>');
		$edit->descu->css_class       = 'inputnum';
		$edit->descu->rule            = 'positive';
		$edit->descu->onkeyup         = 'importe(<#i#>)';
		$edit->descu->size            = 10;
		$edit->descu->autocomplete    = false;
		$edit->descu->db_name         = 'descu';
		$edit->descu->rel_id          = 'itordc';
		$edit->descu->showformat      = 'decimal';

		$edit->importe = new inputField('Importe', 'importe_<#i#>');
		$edit->importe->db_name       = 'importe';
		$edit->importe->size          = 12;
		$edit->importe->rel_id        = 'itordc';
		$edit->importe->autocomplete  = false;
		$edit->importe->onkeyup       = 'costo(<#i#>)';
		$edit->importe->css_class     = 'inputnum';
		$edit->importe->showformat    = 'decimal';
		$edit->importe->readonly      = true;

		$edit->costod = new inputField('Costod', 'costod_<#i#>');
		$edit->costod->css_class       = 'inputnum';
		$edit->costod->rule            = 'positive';
		$edit->costod->onkeyup         = 'importe(<#i#>)';
		$edit->costod->size            = 10;
		$edit->costod->autocomplete    = false;
		$edit->costod->db_name         = 'costod';
		$edit->costod->rel_id          = 'itordc';
		$edit->costod->showformat      = 'decimal';

		$edit->imported = new inputField('Imported', 'imported_<#i#>');
		$edit->imported->db_name       = 'imported';
		$edit->imported->size          = 12;
		$edit->imported->rel_id        = 'itordc';
		$edit->imported->autocomplete  = false;
		$edit->imported->onkeyup       = 'costo(<#i#>)';
		$edit->imported->css_class     = 'inputnum';
		$edit->imported->showformat    = 'decimal';
		$edit->imported->readonly      = true;

		$edit->sinvpeso = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpeso->db_name      = 'sinvpeso';
		$edit->sinvpeso->rel_id       = 'itordc';
		$edit->sinvpeso->pointer      = true;
		$edit->sinvpeso->showformat   = 'decimal';

		$edit->recibido = new hiddenField('', 'recibido_<#i#>');
		$edit->recibido->db_name      = 'recibido';
		$edit->recibido->rel_id       = 'itordc';
		$edit->recibido->insertValue  = '0';

		$edit->iva = new hiddenField('Impuesto', 'iva_<#i#>');
		$edit->iva->db_name           = 'iva';
		$edit->iva->rel_id            = 'itordc';
		$edit->iva->showformat        = 'decimal';

		for($i=1;$i<=4;$i++){
			$obj='precio'.$i;
			$edit->$obj = new hiddenField('Precio <#o#>', $obj.'_<#i#>');
			$edit->$obj->db_name   = 'sinv'.$obj;
			$edit->$obj->rel_id    = 'itordc';
			$edit->$obj->pointer   = true;
		}

		$edit->ultimo = new hiddenField('', 'ultimo_<#i#>');
		$edit->ultimo->db_name   = 'ultimo';
		$edit->ultimo->rel_id    = 'itordc';
		$edit->ultimo->pointer   = true;

		$edit->pond = new hiddenField('', 'pond_<#i#>');
		$edit->pond->db_name='pond';
		$edit->pond->rel_id ='itordc';
		$edit->pond->pointer= true;

		$edit->codprv = new hiddenField('C.Proveed', 'codprv_<#i#>');
		$edit->codprv->db_name='codprv';
		$edit->codprv->rel_id ='itordc';
		$edit->codprv->pointer= true;
		
		//**************************************************************
		//fin de campos para detalle
		//
		$edit->condi1 = new inputField('Condiciones', 'condi1');
		$edit->condi1->size      = 30;
		$edit->condi1->maxlength = 40;

		$edit->condi2 = new inputField('Condiciones', 'condi2');
		$edit->condi2->size      = 30;
		$edit->condi2->maxlength = 40;

		$edit->condi3 = new inputField('Condiciones', 'condi3');
		$edit->condi3->size      = 30;
		$edit->condi3->maxlength = 40;

		$edit->dolar = new inputField('Cambio $', 'dolar');
		$edit->dolar->css_class = 'inputnum';
		$edit->dolar->size   = 10;
		$edit->dolar->insertValue  = round($this->datasis->tasadolar('cambio'),2);
		$edit->dolar->onchange  ='totalizar()';

		$edit->montoiva = new inputField('Impuesto', 'montoiva');
		$edit->montoiva->css_class ='inputnum';
		$edit->montoiva->type='inputhidden';
		$edit->montoiva->readonly  =true;
		$edit->montoiva->size      = 10;

		$edit->montotot = new inputField('Sub-Total', 'montotot');
		$edit->montotot->css_class ='inputnum';
		$edit->montotot->type='inputhidden';
		$edit->montotot->readonly  =true;
		$edit->montotot->size      = 10;

		$edit->montonet = new inputField('Monto Total', 'montonet');
		$edit->montonet->css_class = 'inputnum';
		$edit->montonet->type      = 'inputhidden';
		$edit->montonet->readonly  = true;
		$edit->montonet->size      = 10;

		
		$edit->montoivad = new inputField('Impuesto $', 'montoivad');
		$edit->montoivad->css_class ='inputnum';
		$edit->montoivad->type='inputhidden';
		$edit->montoivad->readonly  =true;
		$edit->montoivad->size      = 10;

		$edit->montototd = new inputField('Sub-Total $', 'montototd');
		$edit->montototd->css_class ='inputnum';
		$edit->montototd->type='inputhidden';
		$edit->montototd->readonly  =true;
		$edit->montototd->size      = 10;

		$edit->montonetd = new inputField('Monto Total $', 'montonetd');
		$edit->montonetd->css_class = 'inputnum';
		$edit->montonetd->type      = 'inputhidden';
		$edit->montonetd->readonly  = true;
		$edit->montonetd->size      = 10;


		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		//$edit->buttons('add_rel');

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
			$this->load->view('view_ordc', $conten);
		}
	}

	function chcodigoa($codigo){
		$cana=$this->datasis->dameval('SELECT COUNT(*) AS cana FROM sinv WHERE codigo='.$this->db->escape($codigo));
		if(empty($cana) || $cana==0){
			$this->validation->set_message('chcodigoa', 'El campo %s contiene un codigo no v&aacute;lido o inactivo');
			return false;
		}
		return true;
	}

	function chrepetidos($cod){
		if(array_search($cod, $this->chrepetidos)===false){
			$this->chrepetidos[]=$cod;
			return true;
		}else{
			$this->validation->set_message('chrepetidos', 'El producto '.$cod.' esta repetido');
			return false;
		}
	}

	//******************************************************************
	// Sugeridos
	function bussug(){
		$this->rapyd->load('datagrid','datafilter2','fields');

		$mSPRV = array(
			'tabla'   =>'sprv',
			'columnas'=>array(
				'proveed'  => 'Código',
				'nombre'   => 'Nombre',
				'contacto' => 'Contacto'),
			'filtro'       => array('proveed'=>'Código','nombre'=>'Nombre'),
			'retornar'     => array('proveed'=>'proveed'),
			'titulo'       => 'Buscar Proveedor'
		);
		$bSPRV  = $this->datasis->modbus($mSPRV);

		$script = '
		var vals = new Array();
		$(function(){
			$(".inputnum").numeric(".");
			$(\'input[name^="campo"]\').focus(function() {
				obj  = $(this);
				obj.select();
			});
			marcacod();
		});

		function marcacod(){
		return;
			vals = window.opener.$(\'input[name^="codigo_"]\').map(function(){return $(this).val().replace(/^\s+/g,\'\').replace(/\s+$/g,\'\'); }).get();
			var arr=$(".articulo");
			$.each(arr, function(){
				codigo=$(this).text();
				$(this).css("color" ,"");
				$(this).attr("title","Haga click para agregarlo a la lista.");
				for (key in vals){
					if(vals[key] == codigo){
						$(this).css("color","red");
						$(this).attr("title", "Producto ya esta en la lista.");
						break;
					}
				}
			});
		}

		function oselect(codigo, descrip, iva, ultimod,  cantidad, idd){
			var sug = Number($("#campo_"+idd).val());
			if(sug>0){
				if(window.opener !== null){
					var id=window.opener.add_itordc();
					window.opener.document.getElementById("codigo_"+id).value   = codigo;
					window.opener.document.getElementById("descrip_"+id).value  = descrip;
					window.opener.document.getElementById("iva_"+id).value      = iva;
					window.opener.document.getElementById("costod_"+id).value   = ultimod;
					window.opener.document.getElementById("cantidad_"+id).value = sug;
					window.opener.post_modbus_sinv(id);
					window.opener.importe(id);
					window.opener.totalizar();
					marcacod("Sug:"+sug);
				}else{
					alert("Ventana de destino no existe");
				}
			}else{
				alert("La cantidad sugerida ("+sug+") debe ser mayor a cero");
			}
			return false;
		}

		function detalle(id){
			$.get(\''.site_url('compras/ordc/detalle').'/\'+id,
				function(data){
					$("#itsinv").html(data);
			});
		}
		';

		function jse($string){
			$string = str_replace("\r",'',$string);
			$string = str_replace("\n",'',$string);
			$string = preg_replace('/\s\s+/', ' ', $string);
			$string = addslashes($string);
			$string = str_replace('<','\<',$string);
			$string = str_replace('>','\>',$string);
			$string = str_replace(';','\;',$string);
			$string = str_replace('\\"',"'+String.fromCharCode(34)+'",$string);
			$string = '\''.$string.'\'';
			return $string;
		}

		function divi($dividendo,$divisor){
			if($divisor>0){
				return ceil($dividendo/$divisor);
			}else{
				return 0;
			}
		}

		$filter = new DataFilter2('');
		$filter->script($script);

		$filter->db->select(
			array(
				'a.id', 
				'a.grupo', 
				'a.codigo',
				'a.alterno',
				'a.descrip',
				'a.exmax',
				'a.exmin',
				'a.existen',
				'a.ultimo',
				'a.ultimod',
				'a.dolar',
				'a.standard',
				'round(if(a.existen >= b.sug, 0, b.sug - a.existen ),0) AS sugi',
				'round(b.sug,0) sug',
				'a.pfecha1',
				'a.prvreg', 
				'a.peso',
				'a.iva',
				'a.activo',
				'a.exord', 
				'a.exdes',
				'round(0,2) AS exminc'
			)
		);
		$filter->db->from('sinv AS a');
		//$filter->db->join('fechadeventa AS b ', 'a.codigo = b.codigoa', 'left');
		$filter->db->join('scst_sugerido AS b', 'a.codigo = b.codigo');
		$filter->db->join('grup AS c', 'a.grupo = c.grupo','left');
		$filter->db->where('a.tipo','Articulo');
		$filter->db->groupby('a.codigo');

		$filter->sprv = new inputField('Proveedor','proveed');
		$filter->sprv->size       = 8;
		$filter->sprv->maxlength  = 15;
		$filter->sprv->db_name    = 'a.prvreg';
		$filter->sprv->append($bSPRV);
		$filter->sprv->db_name    = 'a.prvreg';

		$filter->clase = new dropdownField("Clase", "clase");
		$filter->clase->option(null, "Seleccione una clase");
		$filter->clase->options("SELECT DISTINCT sinv.clase AS identifier, sinv.clase FROM sinv WHERE sinv.clase != ' ' ORDER BY sinv.clase");
		$filter->clase->db_name = 'a.clase';

		$filter->activo = new dropdownField("Activo", "activo");
		$filter->activo->option(null, "Todos");
		$filter->activo->options("SELECT DISTINCT sinv.activo AS identifier, IF(sinv.activo = 'S', 'Sí', 'No') AS activo FROM sinv ORDER BY sinv.activo DESC");
		$filter->activo->db_name = 'a.activo';
/*
		$filter->departamento = new dropdownField("Departamento", "depart");
		$filter->departamento->option(null, "Seleccione un departamento");
		$filter->departamento->options("SELECT depto, CONCAT(TRIM(depto), ' - ', TRIM(descrip)) AS descrip FROM dpto WHERE tipo = \"I\" ORDER BY descrip ASC");
		$filter->departamento->db_name = 'a.depto';

		$filter->linea = new dropdownField("L&iacute;nea", "linea");
		$filter->linea->option(null, "Primero seleccione el departamento");
		$filter->linea->db_name = 'a.linea';

		$filter->grupo = new dropdownField("Grupo", "grupo");
		$filter->grupo->option(null ,"Primero seleccione el departamento");
		$filter->grupo->db_name = 'a.grupo';
*/

		$filter->marca = new dropdownField("Marca", "marca");
		$filter->marca->option(null, "Seleccione una marca");
		$filter->marca->options("SELECT DISTINCT marca AS identifier, marca FROM marc ORDER BY marca");
		$filter->marca->db_name = 'a.marca';

		$filter->ubica = new dropdownField("Ubicación", "ubicacion");
		$filter->ubica->option(null, "Seleccione una ubicación");
		$filter->ubica->options("SELECT DISTINCT sinv.ubica AS identifier, sinv.ubica FROM sinv WHERE sinv.ubica IS NOT NULL AND sinv.ubica != \" \" ORDER BY sinv.ubica");
		$filter->ubica->db_name = 'a.ubica';

/*
		$filter->rota = new dropdownField("Rotación", "rota");
		$filter->rota->option(null, "Todos");
		$filter->rota->option("S", "Si");
		$filter->rota->option("N", "No");
		$filter->rota->db_name = "b.roto"; 
*/
		$filter->buttons('reset', 'search');
		$filter->build();

		$grid = new DataGrid('');
		$grid->use_function('jse','divi');

		$grid->order_by('codigo','desc');
		$grid->per_page = 23;
		$grid->table_id = 'susu';

		$campo = new inputField('Campo', 'sug');
		$campo->grid_name     = 'campo_<#id#>';
		$campo->status        = 'modify';
		$campo->size          = 6;
		$campo->autocomplete  = false;
		$campo->css_class     ='inputnum';
		$campo->disable_paste = true;
		$campo->showformat    = 'integer';

		$uri  = '<a tabindex="-1" href="javascript:void(0);" class="articulo cod" 
					onclick="oselect(
								<jse><#codigo#></jse>,
								<jse><#descrip#></jse>,
								<jse><#iva#></jse>,
								<jse><#ultimod#></jse>,
								<jse><#sug#></jse>,
								<#id#>)">
								<#codigo#>
				</a>';
		$uri1 = '<a tabindex="-1" href="javascript:void(0);" class="articulo link" onmouseup="detalle(<#id#>)"><#descrip#></a>';

		//$grid->column_orderby('Grpo', 'grupo', 'grupo');
		$grid->column_orderby('C&oacute;digo',      $uri,  'codigo');
		$grid->column_orderby('Alterno',  'alterno',  'alterno');
		$grid->column_orderby('Descripci&oacute;n', $uri1, 'descrip');
		$grid->column(        'M&aacute;x-Min',     '<nformat><#exmax#>|0</nformat><b>-</b><nformat><#exmin#>|0</nformat>', "align='center'");
		$grid->column_orderby('Actual',             '<nformat><#existen#>|0</nformat>' ,'existen' , "align='center'");
		$grid->column_orderby('Ordenado',           '<nformat><#exord#>|0</nformat>' ,'exord' , "align='center'");
		$grid->column_orderby('Comprar', 'sug', 'sug',"align='center'"); // cambio aqui nuevo
		$grid->column(        'Sugerido',            $campo , "align='right'");
		$grid->column(        'costo $', '<nformat><#ultimod#></nformat>', "align='right'");

		//$grid->column(        '&Uacute;ltimo costo', '<nformat><#ultimo#></nformat>', "align='right'");
		//$grid->column_orderby('Comprar Min', 'exminc', 'exminc',"align='center'"); // cambio aqui nuevo
		//$grid->column('Sugerido','<b><nformat><#sug#>|0</nformat></b>'   , "align='right'");
		//$grid->column(        '&Uacute;ltima compra','<dbdate_to_human><#pfecha1#></dbdate_to_human> <#prvreg#>');
		//$grid->column('Ventas S.','<nformat><divi><#venta#>|4</divi>|0</nformat>', "align='right'");
		//$grid->column('Ventas Q.','<nformat><divi><#venta#>|2</divi>|0</nformat>', "align='right'");
		//$grid->column('Ventas M.','<nformat><#venta#>|0</nformat>', "align='right'");

		$grid->build();

		$data['filtro']  = $filter->output;
		$data['content'] = $grid->output;
		$data['title']   = heading('Productos sugueridos');
		$data['head']    = script('jquery.js');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= script('plugins/jquery.floatnumber.js');

		$this->load->view('view_ocsugerido', $data);
	}

	//******************************************************************
	//Manda una tabla para la consulta
	function detalle($id = 0){
		$dbid   = intval($id);

		$codigo  = $tipo    = null;
		$existen = $itexist = 0;
		$row     = $this->datasis->damerow("SELECT codigo,existen,tipo FROM sinv WHERE id=${dbid}");
		if(!empty($row)){
			$codigo  = $row['codigo'];
			$existen = floatval($row['existen']);
			$tipo    = substr($row['tipo'],0,1);
		}
		$salida = '<table cellpadding=1 cellspacing=0><tr>';
		$mCOD   = $codigo;

		if(!empty($codigo) && $tipo!='S'){
			$dbcodigo = $this->db->escape($codigo);
			$mSQL  = '
				SELECT a.codigo, a.alma, a.existen, IF(b.ubides IS NULL,"SIN ALMACEN",b.ubides) AS nombre 
				FROM itsinv AS a 
				LEFT JOIN caub as b ON a.alma=b.ubica 
				WHERE a.existen<>0 AND codigo='.$dbcodigo;
			$query = $this->db->query($mSQL);

			if($query->num_rows()>0) {
				$salida  = "
				<td>
					<table style='font-family: Lucida Grande, Verdana, Sans-serif; color: #4F5155; margin-top: 2px; border: 1px solid #7799BE; background-color: #F7F7F7;'>
					<tr class='tableheader'>
						<th colspan='3'>Existencia</th>
					</tr>";
				$i = 0;
				foreach($query->result() as $row){
						$salida .= '<tr><td style="font-size:0.8em;">';
						$salida .= $row->alma;
						$salida .= "</td><td style='font-size:0.8em;'>";
						$salida .= $row->nombre;
						$salida .= "</td><td style='text-align: right;font-size:0.8em;'>";
						$salida .= nformat($row->existen);
						$salida .= "</td></tr>\n";
						$itexist+= $row->existen;
						$i++;
				}

				$myQuery = '
				SELECT 
					Dias_Inventario6, 
					Dias_Inventario3, 
					Dias_Sin_Inventario6, 
					Dias_Sin_Inventario3,
					rotacion_6, 
					rotacion_12 
				FROM indicadores_ventas;
				';
				$myQuery = $this->db->query($myQuery);
				$myQuery = $myQuery->row();
				
				$salida .= "
					<td></td>
				<tr style='font-size:10pt;'>
					<td colspan='2' ><b>Días De Inventario&NewLine;(6 meses)</b></td>
					<td  style='font-size:0.8em;text-align:right;'><b>".$myQuery->Dias_Inventario6."</b></td>
				</tr><tr>
					<td colspan='2'><b>Días Sin Inventario&NewLine;(6 meses)</b></td>
					<td style='font-size:0.8em;text-align:right;'><b>".$myQuery->Dias_Sin_Inventario6."</b></td>
				</tr><tr>
					<td colspan='2' style='font-size:0.8em;'><b>Días De Inventario&NewLine;(3 meses)</b></td>
					<td style='font-size:0.8em;text-align:right;'><b>".$myQuery->Dias_Inventario3."</b></td>
				</tr><tr>
					<td colspan='2'><b>Días Sin Inventario&NewLine;(3 meses)</b></td>
					<td style='font-size:0.8em;text-align:right;'><b>".$myQuery->Dias_Sin_Inventario3."</b></td>
				</tr><tr class='tableheader'>
					<td colspan='4' style=';text-align:center;'><b>Rotación</b></td>
				</tr><tr style='text-align:center;'>
					<th style='text-align:center;'>6 Meses</th>
					<th style='text-align:right;'>12Meses</th>
				</tr><tr>
					<td colspan='1' align='center' >".$myQuery->rotacion_6."</td>
					<td colspan='3'  style='text-align:center;'>".$myQuery->rotacion_12."</td>
				</tr>";

				$sql="
					SELECT a.fecha, b.anteri+b.cantidad AS cana, recibe
					FROM stra AS a
					JOIN itstra AS b ON a.numero=b.numero
					WHERE b.codigo=${dbcodigo} AND a.envia='INFI'
					ORDER BY a.fecha DESC LIMIT 1";
				$arr_ult=$this->datasis->damerow($sql);
				if(!empty($arr_ult)){
					$salida .= "<tr class='littletablerow'><td colspan='3' style='text-align:center;font-size: 1em;'>";
					$salida .= 'Conteo '.$arr_ult['recibe'].' '.dbdate_to_human($arr_ult['fecha']).' <b>'.nformat($arr_ult['cana']).'</b>';
					$salida .= "</td></tr>\n";
				}
				$salida .= '</table></td>';
				$salida = str_replace('itexist', nformat($itexist), $salida);
			} else {
				$myQuery = "
				SELECT 
					Dias_Inventario6, Dias_Inventario3, 
					Dias_Sin_Inventario6, Dias_Sin_Inventario3,
					rotacion_6, rotacion_12 
				FROM indicadores_ventas;
				";
				$myQuery = $this->db->query($myQuery);
				$myQuery = $myQuery->row();

				$salida  = "
				<td>
					<table style='font-family: Lucida Grande, Verdana, Sans-serif; color: #4F5155; margin-top: 2px; border: 1px solid #7799BE; background-color: #F7F7F7;'>
					<tr class='tableheader'>
						<th colspan='3'>Existencia</th>
					</tr><tr>
						<td colspan='2' style='font-size:0.8em;'><b>Días De Inventario&NewLine;(6 meses)</b></td>
						<td  style='font-size:0.8em;text-align:right;'><b>".$myQuery->Dias_Inventario6."</b></td>
					</tr><tr>
						<td colspan='2' style='font-size:0.8em;'><b>Días Sin Inventario&NewLine;(6 meses)</b></td>
						<td style='font-size:0.8em;text-align:right;'><b>".$myQuery->Dias_Sin_Inventario6."</b></td>
					</tr><tr>
						<td colspan='2' style='font-size:0.8em;'><b>Días De Inventario&NewLine;(3 meses)</b></td>
						<td style='font-size:0.8em;text-align:right;'><b>".$myQuery->Dias_Inventario3."</b></td>
					</tr><tr>
						<td colspan='2' style='font-size:0.8em;'><b>Días Sin Inventario&NewLine;(3 meses)</b></td>
						<td style='font-size:0.8em;text-align:right;'><b>".$myQuery->Dias_Sin_Inventario3."</b></td>
					</tr><tr class='tableheader'>
						<td colspan='3' style='font-size:12px;text-align:center;'><b>Rotación</b></td>
					</tr><tr>
						<th style='font-size:0.8em;text-align:center;'>6 Meses</th>
						<th style='font-size:0.8em;text-align:right;'>12 Meses</th>
					</tr><tr>
						<td align='center' style='font-size: 0.8em;'>&nbsp;".$myQuery->rotacion_6."&nbsp;</td>
						<td colspan='3'  style='font-size:0.8em;text-align:center;'>".$myQuery->rotacion_12."</td>
					</tr>
					</table>
				</td>";
			}
		}

		if($itexist != $existen){
			$sql="UPDATE sinv SET existen=${itexist} WHERE id=${dbid}";
			$this->db->simple_query($sql);
		}

		//*************************
		$mRET    = 0;
		$mSQL    = '';
		$mVSEMA  = 0;
		$mVMES   = 0;
		$mV3MES  = 0;
		$mV6MES  = 0;
		$mFRACCI = 0;
		$orden = $this->input->post('orden');

		if ($mCOD == '') $mCOD = $this->input->post('mCOD');

		$mCODIGO = $this->db->escape($mCOD);

		$rrow= $this->datasis->damerow("SELECT fracci,exmin,exmax,exord,exdes FROM sinv WHERE codigo=${mCODIGO}");
		if(!empty($rrow)){
			$mFRACCI = $rrow['fracci'];
			$mPEDIDO = $rrow['exord'];
		}else{
			return false;
		}

		$rrow['exmin'] = round($rrow['exmin'] ,2);
		$rrow['exmax'] = round($rrow['exmax'] ,2);
		$rrow['exdes'] = round($rrow['exdes'] ,2);
		$rrow['exord'] = round($rrow['exord'] ,2);

		//$salida .= "C&oacute;d.: <b>${mCOD}</b>";

		$salida .= "
		<td>&nbsp;</td>
		<td>
			<table class='bordetabla' stile='font=size:0.8em;'>
				<tr class='tableheader'>
					<th colspan='3'>Valores</th>
				</tr><tr>
					<td style='font-size:0.8em;'>M&iacute;n</td>
					<td style='font-size:0.8em;' align='right' width='50'>$rrow[exmin]</td>
				</tr><tr>
					<td style='font-size:0.8em;'>M&aacute;x</td>
					<td style='font-size:0.8em;' align='right'>$rrow[exmax]</td>
				</tr><tr>
					<td style='font-size:0.8em;'>Pedidos de cliente</td>
					<td style='font-size:0.8em;' align='right'> $rrow[exdes]</td>
				</tr>";


		if ($rrow['exord'] > 0) {
		    $salida .= "
		    <tr style='font-weight: bold; background-color:#ffff00;'>
		        <td style='font-size:0.8em;'>Ordenado al proveedor</td>
		    	<td style='font-size:0.8em;' align='right'> $rrow[exord]</td>
		    </tr>\n";
		} else {
		    $salida .= "
		    <tr>
		        <td style='font-size:0.8em;'>Ordenado al proveedor</td>
		    	<td style='font-size:0.8em;' align='right'> $rrow[exord]</td>
		    </tr>\n";
		}

		$salida .= "
		        <tr>
					<td style='font-size:0.8em;'>UxCaja</td>
					<td style='font-size:0.8em;' align='right'> ${mFRACCI}</td>
				</tr>
			</table>
		</td>
		<td>&nbsp;</td>";

		$mSQL = "
		SELECT a.proveed AS cod, b.nombre AS proveed,
			   DATE_FORMAT(a.fecha, '%d-%m-%Y') AS fecha, a.cantidad, c.dolar
		FROM itscst AS a 
		JOIN sprv AS b ON a.proveed = b.proveed
		JOIN sinv AS c ON a.codigo = c.codigo
		WHERE a.codigo = ${mCODIGO}
		ORDER BY a.fecha DESC
		LIMIT 4;
		";
		$query = $this->db->query($mSQL);
		$costoDolar;

		if ($query->num_rows() > 0){
			$salida .= "
			<td>&nbsp;</td>
			<td>
				<table class='bordetabla'>
					<thead class='tableheader'>
					<tr style='font-size:10pt;'>
						<th>&nbsp;Código&nbsp;</th>
						<th>&nbsp;Proveedor&nbsp;</th>
						<th>&nbsp;Fecha&nbsp;</th>
						<th>&nbsp;Cantidad&nbsp;</th>
					</tr>
					</thead>
					<tbody>";

			foreach( $query->result() as  $row ){
				$salida .= "<tr style='font-size: 10px;'>\n";
				$salida .= "<td align='center'>&nbsp;<b>".$row->cod."</b></td>\n";
				$salida .= "<td align='center' style='font-size: 10px;'>&nbsp;<b>".$row->proveed."</b>&nbsp;</td>\n";
				$salida .= "<td align='left'  >&nbsp;".$row->fecha."&nbsp;</td>\n";
				$salida .= "<td align='center'>&nbsp;".round($row->cantidad)."&nbsp;</td>\n";
				$salida .= "\t</tr>\n";
				$costoDolar = $row->dolar;
			}
			$salida .= "</tbody>\n";
			$salida .= "
			<tfoot>\n
				<tr>\n
					<th align='center' style='font-size:1em;' colspan='4'>&nbsp;Costo ".round($costoDolar, 2)." USD &nbsp;</th>\n
				</tr>\n
			</tfoot>\n";
			$salida .= "</table></td>\n";
			$salida .= "<td>&nbsp;</td>\n";
		}

		$mSQL = "
		SELECT COALESCE((SUM(cana) / 3), 0) AS promedio
		FROM sfacnte
		WHERE fecha BETWEEN 
		    IF(MONTH(ADDDATE(CURDATE(), INTERVAL -3 MONTH)) = 2, 
		        IF(DAYOFMONTH(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH))) = 28, ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH)), INTERVAL -27 DAY), ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH)), INTERVAL -28 DAY)), 
		        IF(DAYOFMONTH(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH))) = 30, ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH)), INTERVAL -29 DAY), ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -3 MONTH)), INTERVAL -30 DAY))) AND 
		        LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH))	 
		    AND codigo = ${mCODIGO};
		";
		$promedioUltimos3Mes = $this->datasis->dameval($mSQL);

		$mSQL = "
		SELECT COALESCE(SUM(cana), 0) AS cantidad
		FROM sfacnte
		WHERE fecha BETWEEN 
		    IF(MONTH(ADDDATE(CURDATE(), INTERVAL -1 MONTH)) = 2, 
		        IF(DAYOFMONTH(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH))) = 28, ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH)), INTERVAL -27 DAY), ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH)), INTERVAL -28 DAY)), 
		        IF(DAYOFMONTH(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH))) = 30, ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH)), INTERVAL -29 DAY), ADDDATE(LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH)), INTERVAL -30 DAY))) AND 
		        LAST_DAY(ADDDATE(CURDATE(), INTERVAL -1 MONTH))
		    AND codigo = ${mCODIGO};
		";
		$ventaMesAnterior = $this->datasis->dameval($mSQL);

		$mSQL = "
		SELECT COALESCE(SUM(cana), 0) AS cantidad
		FROM sfacnte
		WHERE fecha BETWEEN IF(MONTH(CURDATE()) = 2, 
		    IF(DAYOFMONTH(LAST_DAY(CURDATE())) = 28, ADDDATE(LAST_DAY(CURDATE()), INTERVAL -27 DAY), ADDDATE(LAST_DAY(CURDATE()), INTERVAL -28 DAY)), 
		    IF(DAYOFMONTH(LAST_DAY(CURDATE())) = 30, ADDDATE(LAST_DAY(CURDATE()), INTERVAL -29 DAY), ADDDATE(LAST_DAY(CURDATE()), INTERVAL -30 DAY))) AND 
		    LAST_DAY(CURDATE())
		    AND codigo = ${mCODIGO};
		";
		$ventaMesActual = $this->datasis->dameval($mSQL);

		$mSQL = "
		SELECT DATE_FORMAT(fecha, '%d-%m-%Y') 
		FROM sfacnte
		WHERE codigo = ${mCODIGO}
		ORDER BY fecha DESC
		LIMIT 1;
		";
		$ventaUltimaFecha =  $this->datasis->dameval($mSQL);

		$mSQL= "
		SELECT Promedio6 as Promedio6 FROM indicadores_ventas WHERE codigo=${mCODIGO};
		";
		$promedioseismeses =  $this->datasis->dameval($mSQL);
		if (empty($promedioseismeses)) $promedioseismeses =0;

		$mSQL = "

		SELECT margen1,base1,precio1,preciod1 FROM sinv WHERE codigo=${mCODIGO};
		";
		$query = $this->db->query($mSQL);
		foreach( $query->result() as  $row ){

			$margen= $row->margen1; 
			$base= $row->base1;
			$precio= $row->precio1;  
			$preciod= $row->preciod1; 
		}

		$salida .= "
		<td>&nbsp;</td>\n
		<td>
			<table style='font-family: Lucida Grande, Verdana, Sans-serif; color: #4F5155; margin-top: 2px; border: 1px solid #7799BE; background-color: #F7F7F7;width: 288px;'>
				<tr class='tableheader'>
					<th colspan='2'>Historial de ventas</th>
				</tr><tr>
					<td style='font-size:0.8em;'><b>Promedio de los últimos seis meses</b></td>
					<td style='font-size:0.8em;' align='right' width='50' id='cutMeanSix'><b>".round($promedioseismeses, 2)."</b></td>
				</tr><tr>
					<td style='font-size:0.8em;'><b>Promedio de los últimos tres meses</b></td>
					<td style='font-size:0.8em;' align='right'><b>".round($promedioUltimos3Mes, 2)."</b></td>
				</tr><tr>
					<td style='font-size:0.8em;'><b>Mes anterior</b></td>
					<td style='font-size:0.8em;' align='right'><b>".round($ventaMesAnterior, 2)." und.</b></td>
				</tr><tr>
					<td style='font-size:0.8em;'><b>Mes actual</b></td>
					<td style='font-size:0.8em;' align='right'><b>".round($ventaMesActual, 2)." und.</b></td>
				</tr><tr>
					<td style='font-size:0.8em;'><b>Fecha de la última venta</b></td>
					<td style='font-size:0.8em;' align='right'><b>".$ventaUltimaFecha."</b></td>
				</tr>
			</table>
			<table style='font-family: Lucida Grande, Verdana, Sans-serif; color: #4F5155; margin-top: 2px; border: 1px solid #7799BE; background-color: #F7F7F7; width: 288px;'>
			<thead class='tableheader'>
			<tr class='tableheader'>
			<th tyle='font-size:0.7em;' colspan='4'>Precio De Venta</th>
			</thead>
			</tr>
			
					<tr>
						<th style='font-size:0.7em;'>&nbsp;%&nbsp;</th>
						<th style='font-size:0.7em;'>&nbsp;Base&nbsp;</th>
						<th style='font-size:0.7em;'>&nbsp;Precio&nbsp;</th>
						<th style='font-size:0.7em;'>&nbsp;Precio$&nbsp;</th>\n
					</tr>
					
			<tr>
				<td align='center'style='font-size: 0.7em;'>&nbsp;".$margen."&nbsp;</td>\n
				<td align='center'style='font-size: 0.7em;'>&nbsp;".$base."&nbsp;</td>\n
				<td align='center'style='font-size: 0.7em;'>&nbsp;".$precio."&nbsp;</td>\n
				<td align='center'style='font-size: 0.7em;'>&nbsp;".round($preciod,2)."&nbsp;</td>\n
			</tr>

			</table>
		</td>
		<td>&nbsp;</td>\n";

		$igraf = '';
		$meses = 7;
		$this->load->library('Graphsvg');
		$this->load->helper('date');
		$settings = array(
		    'back_colour'           => '#FFF',
		    'stroke_colour'         => '#FFF',
		    'back_stroke_width'     => 0,
		    'back_stroke_colour'    => '#eee',
		    'show_grid'             => false,
		    'show_axis_h'           => false,
		    'bar_space'             => 0,
		    'show_axis_text_h'      => false,
		    'show_axis_text_v'      => false,
		    'axis_colour'           => '#000',
		    'axis_overlap'          => 0,
		    'axis_font'             => 'Georgia',
		    'axis_font_size'        => 9,
		    'axis_text_angle_h'     => -90,
		    'axis_text_angle_v'     => -45,
		    'grid_colour'           => '#E4E4E4',
		    'label_colour'          => '#000',
		    'link_base'             => '/',
		    'fill_under'            => array(false, false, false),
		    'show_data_labels'      => true,
		    'data_label_back_colour'=> array('#FFFFFF'),
		    'marker_size'           => 3,
		    'guideline_colour'      => '#000',
		    'grid_subdivision_dash' => '1',
		    'grid_dash_h'           => '8,5',
		    'grid_dash_v'           => '0',
		    'graph_title'           => "Venta de los últimos ${meses} meses",
		    //'pad_right'             => 0,
		    //'pad_left'              => 0,
		    //'pad_top'               => 0,
		);

		$selectv  = $values = array();
		for ($i=0; $i<$meses; $i++) {
			$mk     = mktime(0, 0, 0, date('n')-$i,1);
			$udia   = days_in_month(date('m',$mk),date('Y',$mk));
			$sqdesde= date('Y-m-d',$mk);
			$sqhasta= date('Y-m-' ,$mk).$udia;
			$etiq   = date('m'    ,$mk);
			$selectv[]="COALESCE(SUM((cana) * (fecha BETWEEN '${sqdesde}' AND '${sqhasta}')), 0) AS '${etiq}'
			";
		}
		$mSQL = "SELECT ";
		$mSQL.= implode(',',$selectv);
		$mSQL.= " FROM sfacnte AS a WHERE codigo = ${dbcodigo} AND fecha BETWEEN '${sqdesde}' AND CURDATE()";
		$query = $this->db->query($mSQL);
		$rrow  = $query->row_array();
		$tot   = array_sum(array_values($rrow));
		if ($tot > 0) {
		    $values[]=$rrow;
		    $graph = $this->graphsvg->instance(200,130,$settings);
		    $graph->colours = array(array('#4dffff','#66ffff'));
		    $graph->Values($values);
		    $igraf=$graph->Fetch('HorizontalBarGraph', false);
		}

		if ($tot > 0) {
			$salida .= "
			<td>&nbsp;&nbsp;</td>\n
			<td>
				<table class='bordetabla' cellpadding=1 cellspacing=0>
					<tr class='tableheader'>
						<th>Gráfico</th>
					</tr>
					<tr>
						<td>${igraf}</td>
					</tr>
				</table>
			</td>\n
			<td>&nbsp;</td>\n
			";
		}

		
		/*$mSQL   = "
		SELECT SUM(cantidad)
		FROM costos
		WHERE origen='3I' AND codigo=${mCODIGO} AND fecha >= ADDDATE(CURDATE(),-365)";
		$mV6MES = $this->datasis->dameval($mSQL)/2;

		$mSQL   = "
		SELECT SUM(cantidad)
		FROM costos
		WHERE origen='3I' AND codigo=${mCODIGO} AND fecha >= ADDDATE(CURDATE(),-180)";
		$mV3MES = $this->datasis->dameval($mSQL)/2;

		$mSQL   = "
		SELECT SUM(cantidad)
		FROM costos
		WHERE origen='3I' AND codigo=${mCODIGO} AND fecha >=ADDDATE(CURDATE(),-90)";
		$mVMES  = $this->datasis->dameval($mSQL)/3;

		$mSQL   = "
		SELECT SUM(cantidad)
		FROM costos
		WHERE origen='3I' AND codigo=${mCODIGO} AND fecha >= ADDDATE(CURDATE(),-60)";
		$mVSEMA = $this->datasis->dameval($mSQL)/8;


		$salida .= "
		<td>
			<table class='bordetabla' stile='font=size:0.8em;'>
				<tr class='tableheader'>
					<th colspan='2'>Historial</th>
				</tr><tr>
					<td style='font-size:0.8em;'>Venta por Semana</td>
					<td style='font-size:0.8em;' align='right' width='50'>".round($mVSEMA,2)."</td>
				</tr><tr>
					<td style='font-size:0.8em;'>Venta por Mes    </td>
					<td style='font-size:0.8em;' align='right'>".round($mVMES,2)."</td>
				</tr><tr>
					<td style='font-size:0.8em;'>Venta por 3 Meses</td>
					<td style='font-size:0.8em;' align='right'>".round($mV3MES,2)."</td>
				</tr><tr>
					<td style='font-size:0.8em;'>Venta por 6 Meses</td>
					<td style='font-size:0.8em;' align='right'>".round($mV6MES,2)."</td>
				</tr>
			</tabla>
		</td>";*/

/*
		$mSQL = "SELECT alma, existen FROM itsinv WHERE existen<>0 AND  codigo=${mCODIGO}";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$total = 0;
			$salida .= "<table id='texiste' style='border-collapse:collapse;padding:0px;width:100%;' >\n";
			$salida .= "<thead style='background:#CFCFCF;border-bottom: 1px solid black;'>\n";
			$salida .= "\t<tr>\n";
			$salida .= "<th>Almac&eacute;n</th>\n";
			$salida .= "<th>Existencia</th>\n";
			$salida .= "\t</tr>\n";
			$salida .= "</thead>\n";
			$salida .= "<tbody>\n";
			foreach( $query->result() as  $row ){
				$cana = floatval($row->existen);
				$total += $cana;
				$salida .= "\t<tr style='background:#EFEFEF;'>\n";
				$salida .= "<td align='center'>".$row->alma."   </td>\n";
				$salida .= "<td align='right' >".$row->existen."</td>\n";
				$salida .= "\t</tr>\n";
			}
			$salida .= "</tbody>\n";
			$salida .= "<tfoot style='background:#AAAAAA;'><tr><td>Total</td><td  align='right'><b>${total}</b></td></tr></tfoot>\n";
			$salida .= "</table>\n";
		}

		$mSQL = "SELECT DATE_FORMAT(b.fecha,'%d/%c/%Y') fecha, b.numero, b.status, b.proveed, cantidad-recibido saldo FROM itordc a JOIN ordc b ON a.numero=b.numero AND a.codigo=${mCODIGO} AND b.status IN ('PE','BA') ";
		if($orden!==false){
			$mSQL .= ' WHERE  b.numero<> '.$this->db->escape($orden);
		}
		$mSQL .= " ORDER BY a.numero DESC LIMIT 2";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$salida .= "<table id='texiste' style='border-collapse:collapse;padding:0px;width:100%;background:#74DF00;' >\n";
			$salida .= "<thead style='background:#CFCFCF;border-bottom: 1px solid black;'>\n";
			$salida .= "\t<tr>\n";
			$salida .= "<th colspan='4'>TOTAL PEDIDOS ".$mPEDIDO."</th>\n";
			$salida .= "\t</tr><tr>\n";
			$salida .= "<th>Prov/</th>\n";
			$salida .= "<th>Fecha</th>\n";
			$salida .= "<th>Cant.</th>\n";
			$salida .= "\t</tr>\n";
			$salida .= "</thead>\n";
			$salida .= "<tbody>\n";
			foreach( $query->result() as  $row ){
				$salida .= "\t<tr style='background:#EFEFEF;'>\n";
				$salida .= "<td align='center'>".$row->proveed."</td>\n";
				$salida .= "<td align='right' >".$row->fecha."</td>\n";
				$salida .= "<td align='right' >".$row->saldo."</td>\n";
				$salida .= "\t</tr>\n";
			}
			$salida .= "</tbody>\n";
			$salida .= "</table>\n";
		}
*/
		
		echo $salida;
		
	}

	function _pre_insert($do){
		$fecha  = $do->get('fecha');
		$proveed= $do->get('proveed');
		$almacen= $do->get('almacen');
		$usuario= $do->get('usuario');
		$estampa= date('Ymd');
		$hora   = date('H:i:s');
		$numero = $this->datasis->fprox_numero('nordc');
		$transac= $this->datasis->fprox_numero('ntransa');
		$moneda   = $do->get('moneda');
		$cdolar   = $do->get('dolar');

		$iva=$totals=$tpeso=$ivad=0;
		$cana=$do->count_rel('itordc');
		for($i=0;$i<$cana;$i++){
			$itcodigo  = $do->get_rel('itordc','codigo', $i);
			$itcodprv  = $_POST['codprv_'.$i];   //do->get_rel('itordc', 'codprv',$i);
			$itcana    = floatval($do->get_rel('itordc','cantidad',$i));
			$itpreca   = floatval($do->get_rel('itordc','costo',$i));
			$itprecad   = floatval($do->get_rel('itordc','costod',$i));
			$itiva     = floatval($do->get_rel('itordc','iva',$i));
			$itimporte = $itpreca*$itcana;
			$itimported = $itprecad*$itcana;
			$do->set_rel('itordc', 'importe', $itimporte, $i);
			$do->set_rel('itordc', 'codprv',  $itcodprv,  $i);

			//echo 'CodPRV: '.$itcodprv;die();

			$rowval = $this->datasis->damerow('SELECT base1,base2,base3,base4,peso,existen,descrip FROM sinv WHERE codigo='.$this->db->escape($itcodigo));
			if(empty($rowval)){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Producto no encontrado ('.$itcodigo.')';
				return false;
			}

			$do->set_rel('itordc','descrip' , $rowval['descrip'] ,$i);
			$do->set_rel('itordc','existen' , $rowval['existen'] ,$i);
			$do->set_rel('itordc','precio1' , $rowval['base1']   ,$i);
			$do->set_rel('itordc','precio2' , $rowval['base2']   ,$i);
			$do->set_rel('itordc','precio3' , $rowval['base3']   ,$i);
			$do->set_rel('itordc','precio4' , $rowval['base4']   ,$i);

			$iva    += $itimporte*($itiva/100);
			$ivad   += $itimported*($itiva/100);
			$totals += $itimporte;
			$tpeso  += floatval($rowval['peso'])*$itcana;

			$do->set_rel('itordc','montoiva' ,round($iva,2),$i);
			$do->set_rel('itordc','montoivad' ,round($ivad,2),$i);
			$do->set_rel('itordc','fecha'    ,$fecha  , $i);
			$do->set_rel('itordc','proveed'  ,$proveed, $i);
			$do->set_rel('itordc','depo'     ,$almacen, $i);
			$do->set_rel('itordc','recibido' ,0       , $i);
			$do->set_rel('itordc','estampa'  ,$estampa, $i);
			$do->set_rel('itordc','hora'     ,$hora   , $i);
			$do->set_rel('itordc','transac'  ,$transac, $i);
			$do->set_rel('itordc','usuario'  ,$usuario, $i);
		}
		$totalg = $totals+$iva;

// Dolarizacion
if ($moneda == 'VES') {
    // ORDC
    $do->set('montototd', round($do->get('montotot') / $cdolar, 2));
    $do->set('montoivad', round($do->get('montoiva') / $cdolar, 2));
    $do->set('montonetd', round($do->get('montonet') / $cdolar, 2));

    // ITORDC
    $cana = $do->count_rel('itordc');
    for ($i = 0; $i < $cana; $i++) {
        $itcodigo  = $do->get_rel('itordc', 'codigo', $i);
        $descuento = $do->get_rel('itordc', 'descu', $i);

        $costo   = $do->get_rel('itordc', 'costo', $i);
        $importe = $do->get_rel('itordc', 'importe', $i);
        $montoiva = $do->get_rel('itordc', 'montoiva', $i);

		if($descuento>0){
			// Aplica el descuento al importe
			$importe = $importe - ($importe * $descuento / 100);
		}


        $do->set_rel('itordc', 'costod', round($costo / $cdolar, 2), $i);
        $do->set_rel('itordc', 'imported', round($importe / $cdolar, 2), $i);
        $do->set_rel('itordc', 'montoivad', round($montoiva / $cdolar, 2), $i);
    }
} elseif ($moneda == 'USD') {
    // ORDC
    $do->set('montototd', $do->get('montotot'));
    $do->set('montoivad', $do->get('montoiva'));
    $do->set('montonetd', $do->get('montonet'));
    $do->set('montotot', round($do->get('montotot') * $cdolar, 2));
    $do->set('montoiva', round($do->get('montoiva') * $cdolar, 2));
    $do->set('montonet', round($do->get('montonet') * $cdolar, 2));

    // ITORDC
    $cana = $do->count_rel('itordc');
    for ($i = 0; $i < $cana; $i++) {
        $itcodigo  = $this->db->escape($do->get_rel('itordc', 'codigo', $i));
        $descuento = $do->get_rel('itordc', 'descu', $i);

        $costo   = $do->get_rel('itordc', 'costo', $i);
        $importe = $do->get_rel('itordc', 'importe', $i);
        $montoiva = $do->get_rel('itordc', 'montoiva', $i);

        // Aplica el descuento al importe
        $importe = $importe - ($importe * $descuento / 100);

        $ret = $this->datasis->damereg('SELECT preciod1, preciod2, preciod3, preciod4, ultimod, precio1, precio2, precio3, precio4, ultimo FROM sinv WHERE codigo=' . $itcodigo);

        $do->set_rel('itordc', 'costod', $costo, $i);
        $do->set_rel('itordc', 'imported', $importe, $i);
        $do->set_rel('itordc', 'montoivad', $montoiva, $i);
        $do->set_rel('itordc', 'costo', round($costo * $cdolar, 2), $i);
        $do->set_rel('itordc', 'importe', round($importe * $cdolar, 2), $i);
        $do->set_rel('itordc', 'montoiva', round($montoiva * $cdolar, 2), $i);
        $do->set_rel('itordc', 'ultimo', $ret['ultimo'], $i);
        $do->set_rel('itordc', 'precio1', $ret['precio1'], $i);
        $do->set_rel('itordc', 'precio2', $ret['precio2'], $i);
        $do->set_rel('itordc', 'precio3', $ret['precio3'], $i);
        $do->set_rel('itordc', 'precio4', $ret['precio4'], $i);
    }
}
// Fin Dolarizacion



		$do->set('peso'     ,round($tpeso  ,2));
		$do->set('montonet' ,round($totalg ,2));
		$do->set('montotot' ,round($totals ,2));
		$do->set('montoiva' ,round($iva    ,2));
		$do->set('montoivad' ,round($ivad    ,2));
		$do->set('status'   ,'PE');
		$do->set('estampa'  ,$estampa);
		$do->set('hora'     ,$hora);
		$do->set('numero'   ,$numero);
		$do->set('transac'  ,$transac);

		return true;
	}

	function _pre_update($do){
		$status   = $do->get('status');
		if($status=='CE'){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='No se puede modificar una orden cerrada';
			return false;
		}
		$fecha  = $do->get('fecha');
		$proveed= $do->get('proveed');
		$almacen= $do->get('almacen');
		$usuario= $do->get('usuario');
		$transac= $do->get('transac');
		$estampa= date('Ymd');
		$hora   = date('H:i:s');

		$numero   = $do->get('numero');
		$iva  = $totals=$ivad=0;
		$cana = $do->count_rel('itordc');
		for($i=0;$i<$cana;$i++){
			$itrecibido= floatval($do->get_rel('itordc','recibido',$i));
			$itcana    = floatval($do->get_rel('itordc','cantidad',$i));

/* 			$itcodigo  = $do->get_rel('itordc','codigo'  ,$i);
			$itcodprv  = $_POST['codprv_'.$i];   //do->get_rel('itordc', 'codprv',$i);
			$itpreca   = $do->get_rel('itordc','costo'   ,$i);
			$itprecad  = $do->get_rel('itordc','costod'   ,$i);
			$itiva     = intval($do->get_rel('itordc','iva'     ,$i));
			$itimporte = $itpreca*$itcana;
			$itimported = $itprecad*$itcana; 
			$do->set_rel('itordc','importe', $itimporte, $i);
			$do->set_rel('itordc', 'codprv', $itcodprv,  $i);

			$iva    += $itimporte*($itiva/100);
			$ivad   += $itimported*($itiva/100);
			$totals += $itimporte;



			$do->set_rel('itordc','fecha'    ,$fecha,   $i);
			$do->set_rel('itordc','montoivad'    ,round($ivad,2),   $i);
			$do->set_rel('itordc','proveed'  ,$proveed, $i);
			$do->set_rel('itordc','depo'     ,$almacen, $i);
			$do->set_rel('itordc','estampa'  ,$estampa, $i);
			$do->set_rel('itordc','hora'     ,$hora,    $i);
			$do->set_rel('itordc','transac'  ,$transac, $i);
			$do->set_rel('itordc','usuario'  ,$usuario, $i);*/
			if($itrecibido>$itcana){
				$do->set_rel('itordc','recibido',$itcana,$i);
			}

		}
		$totalg = $totals+$iva;

		$do->set('montonet' ,round($totalg ,2));
		$do->set('montotot' ,round($totals ,2));
		$do->set('montoiva' ,round($iva    ,2));
		$do->set('montoivad' ,round($ivad    ,2));

		$dbnumero = $this->db->escape($numero);
		$query = $this->db->query('SELECT cantidad-recibido AS cana, codigo FROM itordc WHERE numero='.$dbnumero);
		foreach ($query->result() as $row){
			$itcana   = floatval($row->cana);
			if($itcana>0){
				$itcodigo = $row->codigo;
				$mSQL = "UPDATE sinv SET exord=IF(${itcana}>exord,0, exord-${itcana}) WHERE codigo=".$this->db->escape($itcodigo);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ordc'); }
			}
		}
		return $this->_pre_insert($do,'U');
	}

	function _pre_delete($do){

		return true;
	}

	function _post_update($do){
		$codigo=$do->get('numero');
		$transac = $do->get('transac');
		$proveed = $do->get('proveed');
		$fecha   = $do->get('fecha');
		$montonet= $do->get('montonet');
		$status  = $do->get('status');
		$almacen = $do->get('almacen');

		$totalcana = 0;
		$cana = $do->count_rel('itordc');
		for($i = 0;$i < $cana;$i++){
			$itcodigo  = $do->get_rel('itordc', 'codigo'  ,$i);
			$itcodprv  = $do->get_rel('itordc', 'codprv'  ,$i);
			$itcana    = floatval($do->get_rel('itordc', 'cantidad',$i));
			$itrecibido= floatval($do->get_rel('itordc','recibido',$i));
			$saldo     = ($itcana>$itrecibido)? $itcana-$itrecibido:0;
			$dbcodigo  = $this->db->escape($itcodigo);
			//echo 'CodPRV: '.$itcodprv;die();

			$mSQL = "UPDATE sinv SET exord=IF(exord<0,0,exord)+${saldo} WHERE codigo=".$this->db->escape($itcodigo);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'ordc'); }
			$totalcana += $itcana;
			// Codigo de Proveedor
			if ( !empty($itcodprv) ){
				$hay = $this->datasis->dameval('SELECT COUNT(*) FROM sinvprov WHERE proveed="'.$proveed.'" AND codigo='.$dbcodigo);
				if ( $hay == 0){
					$this->db->insert('sinvprov', array('proveed'=>$proveed,'codigo'=>$itcodigo,'codigop'=>$itcodprv));
				}else{
					$this->db->replace('sinvprov', array('proveed'=>$proveed,'codigo'=>$itcodigo,'codigop'=>$itcodprv));
				}
			}
			
		}

		//actualiza pesos cuando modifica orden aqui 
		$rowval = $this->datasis->dameval('SELECT sum(a.peso*b.cantidad) AS peso FROM sinv AS a	JOIN itordc AS b ON a.codigo=b.codigo
		WHERE  b.numero='.$codigo);
		
			$mSQL = "UPDATE ordc AS a SET a.peso = $rowval WHERE a.numero=${codigo}";
			$ban=$this->db->simple_query($mSQL);
		logusu('ordc',"Orden de compra ${codigo} MODIFICADA, Status: ${status}, Almacen: ${almacen}, Transac: ${transac}, Proveed: ${proveed}, Fecha: ${fecha}, Montonet: ${montonet}, Renglones: ${cana}, Articulos: ${totalcana}");
	}

	function _post_delete($do){
		$codigo  = $do->get('numero');
		$transac = $do->get('transac');
		$proveed = $do->get('proveed');
		$fecha   = $do->get('fecha');
		$montonet= $do->get('montonet');
		$status  = $do->get('status');
		$almacen = $do->get('almacen');

		$totalcana = 0;
		$cana = $do->count_rel('itordc');
		for($i = 0;$i < $cana;$i++){
			$itcodigo   = $do->get_rel('itordc', 'codigo'  ,$i);
			$itcana     = $do->get_rel('itordc', 'cantidad',$i);
			$itrecibido = $do->get_rel('itordc', 'recibido',$i);
			$itsaldo    = $itcana-$itrecibido;
			if($itsaldo>=0){
				$mSQL = "UPDATE sinv SET exord=IF(${itsaldo}>exord,0, exord-${itsaldo}) WHERE codigo=".$this->db->escape($itcodigo);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ordc'); }
				$totalcana += $itcana;
			}
		}
		logusu('ordc',"Orden de compra ${codigo} ELIMINADA, Status: ${status}, Almacen: ${almacen}, Transac: ${transac}, Proveed: ${proveed}, Fecha: ${fecha}, Montonet: ${montonet}, Renglones: ${cana}, Articulos: ${totalcana}");
	}

	function _post_insert($do){
		$numero  = $do->get('numero');
		$transac = $do->get('transac');
		$proveed = $do->get('proveed');
		$fecha   = $do->get('fecha');
		$montonet= $do->get('montonet');
		$status  = $do->get('status');
		$almacen = $do->get('almacen');

		$totalcana = 0;
		$cana = $do->count_rel('itordc');
		for($i = 0;$i < $cana;$i++){
			$itcodigo = $do->get_rel('itordc', 'codigo'  ,$i);
			$itcodprv = $do->get_rel('itordc', 'codprv'  ,$i);
			$itcodprv = $do->get_rel('itordc', 'codprv'  ,$i);
			$itcana   = $do->get_rel('itordc', 'cantidad',$i);
			$dbcodigo = $this->db->escape($itcodigo);


			$mSQL = "UPDATE sinv SET exord=IF(exord<0,0,exord)+${itcana} WHERE codigo=".$this->db->escape($itcodigo);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'ordc'); }
			$totalcana += $itcana;
			// Codigo de Proveedor
			if ( !empty($itcodprv) ){
				$hay = $this->datasis->dameval('SELECT COUNT(*) FROM sinvprov WHERE proveed="'.$proveed.'" AND codigo='.$dbcodigo);
				if ( $hay == 0){
					$this->db->insert('sinvprov', array('proveed'=>$proveed,'codigo'=>$itcodigo,'codigop'=>$itcodprv));
				}else{
					$this->db->replace('sinvprov', array('proveed'=>$proveed,'codigo'=>$itcodigo,'codigop'=>$itcodprv));
				}
			}
		}
		logusu('ordc',"Orden de compra ${numero} CREADA, Status: ${status}, Almacen: ${almacen}, Transac: ${transac}, Proveed: ${proveed}, Fecha: ${fecha}, Montonet: ${montonet}, Renglones: ${cana}, Articulos: ${totalcana}");
	}

	function tabla(){
		$id      = $this->uri->segment($this->uri->total_segments());
		$dbid    = intval($id);
		$row     = $this->datasis->damerow("SELECT numero,transac  FROM ordc WHERE id=${dbid}");
		if(empty($row)){
			echo 'Registro no encontrado';
			return '';
		}
		$numero   = $row['numero'];
		$transac  = $row['transac'];
		$dbtransac= $this->db->escape($transac);

		$mSQL = "SELECT cod_prv, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos FROM sprm WHERE transac=${dbtransac} ORDER BY cod_prv";
		$query = $this->db->query($mSQL);
		$codprv = '';
		$salida = '';
		$saldo = 0;
		if($query->num_rows() > 0 ){
			$salida = '<br><table width=\'100%\' border=\'1\'>';
			$salida .= "<tr bgcolor='#e7e3e7'><td>Tp</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td></tr>";
			foreach($query->result_array() as $row){
				if($codprv != $row['cod_prv']){
					$codprv = $row['cod_prv'];
					$salida .= '<tr bgcolor=\'#c7d3c7\'>';
					$salida .= '<td colspan=\'4\'>'.trim($row['nombre']).'</td>';
					$salida .= '</tr>';
				}
				if($row['tipo_doc'] == 'FC'){
					$saldo = $row['monto']-$row['abonos'];
				}
				$salida .= '<tr>';
				$salida .= '<td>'.$row['tipo_doc'].'</td>';
				$salida .= '<td>'.$row['numero'].  '</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '<tr bgcolor=\'#D7C3C7\'><td colspan=\'4\' align=\'center\'>Saldo : '.nformat($saldo).'</td></tr>';
			$salida .= '</table>';
		}

		$dbnumero = $this->db->escape($numero);
		$mSQL = "SELECT b.serie,b.fecha,b.tipo_doc,b.montonet AS monto,b.id FROM scstordc AS a JOIN scst AS b ON a.compra=b.control WHERE a.orden=${dbnumero} ORDER BY b.numero";
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$salida  = '<br><table width=\'100%\' border=\'1\'>';
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td align=\'center\' colspan=\'3\'><b>Compras relacionadas</b></td></tr>';
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td>N&uacute;mero</td><td align=\'center\'>Fecha</td><td align=\'right\'>Monto</td></tr>';
			foreach($query->result_array() as $row){
				$salida .= '<tr>';
				$salida .= '<td><a href="javascript:scstshow(\''.$row['id'].'\')">'.$row['tipo_doc'].$row['serie'].'</a></td>';
				$salida .= '<td align=\'center\'>'.dbdate_to_human($row['fecha']).'</td>';
				$salida .= '<td align=\'right\' >'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '</table>';
		}

		echo $salida;
	}

	function _farmaurl($opt='farmax'){
		return Pedidos::_farmaurl($opt);
	}

	function enviafarmasis($numero){
		$dbnumero=str_pad(intval($numero), 8, '0', STR_PAD_LEFT);
		$status  = $this->datasis->dameval("SELECT status FROM ordc WHERE numero =${dbnumero}");
		//if($status!='PE'){
		//	echo 'La orden ya fue procesada.';
		//	return;
		//}
		require_once(APPPATH.'/controllers/farmacia/pedidos.php');

		$columnas = array('a.codigo', 'd.barras', 'b.descrip AS desca','a.cantidad AS pedir');
		$this->db->select($columnas);
		$this->db->from('itordc     AS a');
		$this->db->join('sinv       AS b','a.codigo=b.codigo');
		$this->db->join('farmaxasig AS d','a.codigo=d.abarras');
		$this->db->where('a.numero =',$dbnumero);
		$this->db->groupby('a.codigo');
		$this->db->distinct();
		$sql = $this->db->get();

		$_POST['apedir']=array();
		if($sql->num_rows() > 0){
			foreach ($sql->result() as $row){
				$_POST['apedir'][]=$row->barras.'#'.ceil($row->pedir);
			}
		}else{
			echo 'No existen productos';
		}

		$rt=Pedidos::_guardapedido();
		if($rt['error']==0){
			$this->db->simple_query("UPDATE ordc SET status='CE' WHERE numero =${dbnumero}");
			echo $rt['msj'];
		}else{
			echo $rt['msj'].' '.$rt['error'];
		}
	}

	//******************************************************************
	function grafico($id){
		$mSQL = "
			SELECT codigo,descrip,activo,tipo,ultimo,precio1,precio2,precio3,precio4 
			FROM sinv 
			WHERE id=${id}";

		$rowval = $this->datasis->damerow($mSQL);

		if(empty($rowval)){ return false;}
		$codigo   = trim($rowval['codigo']);
		$tipo     = trim($rowval['tipo']);
		$descrip  = trim($rowval['descrip']);
		$activo   = trim($rowval['activo']);
		$dbcodigo = $this->db->escape($codigo);

		if($tipo[0]!='S'){
			$existen  = $this->datasis->dameval('SELECT SUM(a.existen) AS cana FROM itsinv AS a WHERE a.existen<>0 AND a.codigo='.$dbcodigo);
			$existen  = floatval($existen);
		}else{
			$existen  = 0;
		}

		$this->load->library('Graphsvg');
		$this->load->helper('date');

		$settings = array(
			'back_colour'            => '#FFF',    'stroke_colour'      => '#FFF',
			'back_stroke_width'      => 0,         'back_stroke_colour' => '#eee',
			'axis_colour'            => '#784016', 'axis_overlap'       => 2,
			'axis_font'              => 'Georgia', 'axis_font_size'     => 11,
			'grid_colour'            => '#F5E1AA', 'label_colour'       => '#000',
			'pad_right'              => 5,         'pad_left'           => 0,
			'pad_top'                => 20,
			'fill_under'             => array(false, false,false,false),
			'legend_entries'         => array('Venta','Compra','Inv.','Tran.'),
			'legend_position'        => 'top left -25 -42',
			'legend_round'           => 0,
			'legend_stroke_width'    => 0,
			'legend_shadow_opacity'  => 0,
			'legend_title'           => '',
			'legend_stroke_width'    => 0,
			'legend_shadow_opacity'  => 0,
			'legend_columns'         => 4,
			'line_dataset'           => 2,
			'axis_text_angle_h'      => -45,
			'axis_text_angle_v'      => 0,
			'guideline_colour'       => '#784016',
			'grid_subdivision_dash'  => '0',
			'grid_dash_h'            => '8,5',
			'grid_dash_v'            => '0',
			'grid_straight'          => true,
			'axis_text_colour'       => '#000',
			'axis_text_space'        => 10,
			'division_size'          => 5,
			'show_grid_v'            => false,
			'graph_title'            => ' ',
			'graph_title_font_weight'=> 'bold',
			'graph_title_colour'     => '#143457',
			'graph_title_font_size'  => 18,
			'marker_size'            => 6,
			'show_data_labels'       => true,
			'marker_type'            => array('square','circle','triangle','x'),
			'line_dash'              => array('18,6', '12,6','6,6','1,90000')
			//'show_grid' => false
		);

		$hoy     = date('m/y');
		$selectv = $selectc = $values = $invs = array();
		for($i=0;$i<12;$i++){
			$mk      = mktime(0, 0, 0, date('n')-$i,1);
			$udia    = days_in_month(date('m',$mk),date('Y',$mk));
			$sqdesde = date('Y-m-d',$mk);
			$sqhasta = date('Y-m-' ,$mk).$udia;
			$etiq    = date('m/y'  ,$mk);
			$selectv[]="COALESCE(SUM(a.cana*IF(a.tipoa='D',-1,1)*(a.fecha BETWEEN '${sqdesde}' AND '${sqhasta}')),0) AS '${etiq}'";

			if($tipo[0]!='S'){
				if($hoy==$etiq){
					$invs[$etiq] = ($existen>0)? $existen : 0;
				}else{
					$mSQL  = "
						SELECT SUM(bb.salcant) AS monto FROM (
							SELECT a.codigo, b.descrip,
								MAX(a.fecha) fecha, a.ubica,
								(SELECT MAX(costoint.origen) FROM costos AS costoint WHERE a.codigo=costoint.codigo AND MAX(a.fecha)=costoint.fecha AND a.ubica=costoint.ubica ) origen
							FROM costos AS a
							LEFT JOIN sinv AS b ON a.codigo=b.codigo
							WHERE a.fecha<='${sqhasta}' AND a.codigo=${dbcodigo}
							GROUP BY a.codigo,a.ubica ) AS aa
						JOIN costos AS bb ON
							aa.codigo = bb.codigo AND
							aa.fecha=bb.fecha     AND
							aa.origen=bb.origen   AND
							aa.ubica=bb.ubica     AND
							bb.salcant!=0
						GROUP BY bb.codigo";

					$canainv     = $this->datasis->dameval($mSQL);
					$canainv     = floatval($canainv);
					$invs[$etiq] = ($canainv>0)? $canainv : 0;
				}

				$selectc[]="COALESCE(SUM(a.cantidad*IF(b.tipo_doc='NC',-1,1)*(b.recep BETWEEN '${sqdesde}' AND '${sqhasta}')),0) AS '${etiq}'";
			}
		}

		$mSQL = "SELECT ";
		$mSQL.= implode(',',$selectv);
		$mSQL.= " FROM sitems AS a WHERE a.codigoa=${dbcodigo} AND a.fecha BETWEEN '${sqhasta}' AND CURDATE()";
		$query = $this->db->query($mSQL);
		$row   = $query->row_array();
		$values[]=array_reverse($row);

		if($tipo[0]!='S'){
			$mSQL = "SELECT ";
			$mSQL.= implode(',',$selectc);
			$mSQL.= " FROM itscst AS a JOIN scst AS b ON a.control=b.control ";
			$mSQL.= "WHERE a.codigo=${dbcodigo} AND b.recep BETWEEN '${sqhasta}' AND CURDATE()";
			$query = $this->db->query($mSQL);
			$row   = $query->row_array();
			$values[]=array_reverse($row);
		}

		$vtota = $cana = 0;
		foreach($values[0] as $etiq=>$venta){
			if(isset($invs[$etiq])){
				if($venta>0 || ($venta==0 && $invs[$etiq]>0)){
					$vtota += $venta;
					$cana++;
				}
			}else{
				$vtota += $venta;
				$cana++;
			}
		}
		if($cana>0){
			$prom = $vtota/$cana;
			$settings['guideline'] = array($prom,'promedio');
		}else{
			$prom = 0;
		}

		$colours = array(array('#6bc575:0.5','#6bc575:0.5'),array('#9466A3:0.5','#9466A3:0.5'),array('#6a8ef0:0.5','#6a8ef0:0.5'),array('#000000:0.5','#000000:0.5'));
		$graph = $this->graphsvg->instance(550,300,$settings);
		$graph->colours = $colours;

		$graph->Values($values);

		$diasinv = 0;
		if($prom > 0 && $existen > 0){
			$diasinv = ceil($existen*30/$prom);
		}

		$content  = '<div align="center"><h2>ROTACI&Oacute;N ('.addslashes(strtoupper($codigo)).') '.strtoupper($descrip).'</h2></div>';
		$content .= '<table><tr><td>';
		$content .= $graph->Fetch('GroupedBarGraph', false).$graph->FetchJavascript();
		$content .= '</td><td><table>';
		$content .= '<tr style="font-size:1.2em;text-align:center"><td colspan="2">'.(($activo=='S')?'<b style="color:green">**ACTIVO**</b>':'<b style="color:red">**INACTIVO**</b>').'</td></tr>';
		$content .= '<tr style="color:#84512B"><td>Promedio Venta:</td><td style="text-align:right"><b>'.nformat($prom).'</b></td></tr>';
		$content .= '<tr style="color:black"><td>D&iacute;as de Inv.:</td><td style="text-align:right"><b>'.$diasinv.'</b></td></tr>';
		$content .= '<tr><td>&Uacute;ltimo Costo:</td><td style="text-align:right"><b>'.nformat($rowval['ultimo']).'</b></td></tr>';
		$content .= '<tr style="color:navy"><td> Precio 1:</td><td style="text-align:right"><b>'.nformat($rowval['precio1']).'</b></td></tr>';
		$content .= '<tr style="color:navy"><td> Precio 2:</td><td style="text-align:right"><b>'.nformat($rowval['precio2']).'</b></td></tr>';
		$content .= '<tr style="color:navy"><td> Precio 3:</td><td style="text-align:right"><b>'.nformat($rowval['precio3']).'</b></td></tr>';
		$content .= '<tr style="color:navy"><td> Precio 4:</td><td style="text-align:right"><b>'.nformat($rowval['precio4']).'</b></td></tr>';
		$content .= '<tr style="color:black"><td>Existencia:</td><td style="text-align:right"><b>'.nformat($existen).'</b></td></tr>';
		$content .= '</table></td><tr>';
		$content .= '</table>';
		echo $content;
	}

	function instalar(){
		//Crea acceso en tmenus para imprimir por impresora de ticket
		$sql = $this->datasis->dameval('SELECT COUNT(*) FROM tmenus WHERE ejecutar="ORDCTICKET()" AND modulo="ORDCOTR"');
		if($sql==0){
			$data=array();
			$data['modulo']    = 'ORDCOTR';
			$data['secu']      = '0';
			$data['titulo']    = 'IMP TICKET';
			$data['mensaje']   = 'IMP TICKET';
			$data['ejecutar']  = 'ORDCTICKET()';
			$data['wejecutar'] = 'ORDCTICKET()';
			$this->db->insert('tmenus',$data);
		}
		
		$campos=$this->db->list_fields('ordc');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE ordc DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE ordc ADD UNIQUE INDEX numero (numero)');
			$this->db->simple_query('ALTER TABLE ordc ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		$itcampos=$this->db->list_fields('ordc');
		if(!in_array('recibida',  $itcampos)) $this->db->query("ALTER TABLE ordc ADD COLUMN recibida CHAR(1) NULL DEFAULT 'N' AFTER cliente");
		if(!in_array('recfecha',  $itcampos)) $this->db->query("ALTER TABLE ordc ADD COLUMN recfecha DATE    NULL DEFAULT NULL AFTER recibida");
		if(!in_array('montototd', $itcampos)) $this->db->query("ALTER TABLE ordc ADD COLUMN montototd  DECIMAL(14,2)    NULL DEFAULT '0'  AFTER mdolar");
        if(!in_array('montonetd', $itcampos)) $this->db->query("ALTER TABLE ordc ADD COLUMN montonetd  DECIMAL(14,2)    NULL DEFAULT '0'  AFTER montototd");
		if(!in_array('montoivad', $itcampos)) $this->db->query("ALTER TABLE ordc ADD COLUMN montoivad  DECIMAL(14,2)    NULL DEFAULT '0'  AFTER montototd");
		if(!in_array('geneauto',  $itcampos)) $this->db->query("ALTER TABLE ordc ADD COLUMN geneauto  CHAR(1)   NULL DEFAULT 'N' COMMENT 'Margen Sugerido'");

		$itcampos=$this->db->list_fields('itordc');
		if(!in_array('existen', $itcampos)) $this->db->query("ALTER TABLE itordc ADD COLUMN existen DECIMAL(13,3) NULL DEFAULT '0'  AFTER montoiva");
		if(!in_array('recalma', $itcampos)) $this->db->query("ALTER TABLE itordc ADD COLUMN recalma DECIMAL(13,3) NULL DEFAULT '0'  AFTER existen");
		if(!in_array('codprv',  $itcampos)) $this->db->query("ALTER TABLE itordc ADD COLUMN codprv  VARCHAR(20)   NULL DEFAULT NULL AFTER recalma");
        if(!in_array('costod',  $itcampos)) $this->db->query("ALTER TABLE itordc ADD COLUMN costod  DECIMAL(14,2)    NULL DEFAULT '0'  AFTER recalma");
        if(!in_array('imported',  $itcampos)) $this->db->query("ALTER TABLE itordc ADD COLUMN imported  DECIMAL(14,2)    NULL DEFAULT '0'  AFTER costod");
        if(!in_array('montoivad',  $itcampos)) $this->db->query("ALTER TABLE itordc ADD COLUMN montoivad  DECIMAL(14,2)    NULL DEFAULT '0'  AFTER imported");
        
		$this->db->query('UPDATE sinv SET exmax=0 WHERE exmax IS NULL');
		$this->db->query('UPDATE sinv SET exmin=0 WHERE exmin IS NULL');
		$this->db->query('UPDATE sinv SET exord=0 WHERE exord IS NULL');
		$this->db->query('UPDATE sinv SET exdes=0 WHERE exdes IS NULL');

	}


}
