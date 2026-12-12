<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Scon extends Controller {
	var $mModulo = 'SCON';
	var $titp    = 'Consignación de Inventario';
	var $tits    = 'Consignación de Inventario';
	var $url     = 'inventario/scon/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SCON', $ventana=0 );
	}

	function index(){
		$this->instalar();
		//$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	function _urllinkfact($ban=true){
		$sfacforma =$this->datasis->traevalor('FORMATOSFAC','Especifica el metodo a ejecutar para descarga de formato de factura en Proteo Ej. descargartxt...');
		if(empty($sfacforma)) $sfacforma='descargar';
		$_url = 'formatos/'.$sfacforma.'/FACTURA';
		if($ban)
			return site_url($_url);
		else
			return $_url;
	}

	//******************************************************************
	//Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		//$grid->setHeight('185');
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('190');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'imprime',  'img'=>'assets/default/images/print.png','alt' => 'Reimprimir', 'label'=>'Reimprimir Documento'));
		$grid->wbotonadd(array('id'=>'bconcilia','img'=>'images/repara.png','alt'               => 'Generar',    'label'=>'Generar Conciliacion'));
		if($this->datasis->sidapuede('SCON','INCLUIR%')){
			$grid->wbotonadd(array('id'=>'addscli', 'img'=>'images/agrega4.png'     ,'alt' => 'Consignaci&oacute;n a cliente'  , 'label'=>'Consignaci&oacute;n a Cliente'));
			$grid->wbotonadd(array('id'=>'addsprv', 'img'=>'images/agregatodo4.png' ,'alt' => 'Consignaci&oacute;n a proveedor', 'label'=>'Consignaci&oacute;n a Prov.'));
		}

		$grid->wbotonadd(array('id'=>'scargar',  'img'=>'assets/default/images/folder_database.png','alt' => 'Cargar de Excel', 'label'=>'Cargar de Excel'));

		//$grid->wbotonadd(array('id'=>'recalcu',  'img'=>'images/engrana.png', 'alt' => 'Recalcular Saldos', 'label'=>'Recalcular saldos'));

		$sidaincluir = $this->datasis->sidapuede('SFAC','INCLUIR%');
		if($sidaincluir){
			$grid->wbotonadd(array('id'=>'bffact' , 'img'=>'images/RedoGreen.png'   ,'alt' => 'Facturar',   'label'=>'Facturar'));
		}

		$sidaincluir = $this->datasis->sidapuede('SCST','INCLUIR%');
		if($sidaincluir){
			$grid->wbotonadd(array('id'=>'bscst' , 'img'=>'images/RedoGreen.png'   ,'alt' => 'Facturar',   'label'=>'Convertir a Compra'));
		}

		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro'),
			array('id'=>'ffact' , 'title'=>'Generar Factura'),
			array('id'=>'fscst' , 'title'=>'Generar Compra')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['script']       = '';
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('SCON', 'JQ');
		$param['otros']        = $this->datasis->otros('SCON', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);

	}

	//******************************************************************
	//Funciones de los Botones
	//
	function bodyscript($grid0, $grid1){
		$bodyscript = '<script type="text/javascript">';
		$ngrid      = '#newapi'.$grid0;

		$bodyscript .= '
		$("#scargar").click( function(){
			window.open(\''.site_url('inventario/scon/cargar').'\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';


		$bodyscript .= '
		function sconaddscli(){
			$.post("'.site_url($this->url.'dataedit/C/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function sconaddsprv(){
			$.post("'.site_url($this->url.'dataedit/P/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function sconedit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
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
		function sconshow(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit').'/"+ret.tipo+"/show/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog("open");
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function scondel() {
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

			$("#bffact").hide();
			$("#bscst").hide();';

		$bodyscript .= '
		$("#bffact").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.tipo=="C"){
					var cpend = Number(JSON.parse($.ajax({ type: "POST", url: "'.site_url($this->url.'sconspen').'",data: {"clipro":ret.clipro}, dataType: "json",async: false }).responseText));
					if(cpend>0){
						var uurl = "'.site_url('inventario/sfacscon/creafromscon').'/"+ret.numero+"/create";
						$.prompt("<h1>Usar los precios de la consignación o del inventario?</h1>", {
							buttons: { Inventario: 2 ,Consignación: 1, Salir: 0},
							submit: function(e,v,m,f){
								if(v == 1){
									$.post(uurl, { cprecio: "N", almacen: ret.almacen }).done(
									function(data){
										$("#ffact").html(data);
										$("#ffact").dialog( "open" );
									});
								}else if( v == 2 ){
									$.post(uurl, { cprecio: "S", almacen: ret.almacen }).done(
									function(data){
										$("#ffact").html(data);
										$("#ffact").dialog("open");
									});
								}
							}
						});
					}else{
						$.prompt("<h1>Cliente no tiene productos pendientes</h1>");
					}
				}else{
					$.prompt("<h1>Por favor Seleccione alguna consignaci&oacute;n a cliente</h1>");
				}
			}else{ $.prompt("<h1>Por favor Seleccione alguna consignaci&oacute;n a cliente</h1>");}
		});';


		$bodyscript .= '
		$("#bscst").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.tipo=="P"){
					var uurl = "'.site_url('compras/scst/creafromscon').'/"+ret.numero+"/create";
					$.prompt("<h1>Generar compra?</h1>", {
						buttons: { Generar: 1, Salir: 0},
						submit: function(e,v,m,f){
							if(v == 1){
								$.post(uurl, { almacen: ret.almacen }).done(
								function(data){
									$("#fscst").html(data);
									$("#fscst").dialog( "open" );
								});
							}
						}
					});
				}else{
					$.prompt("<h1>Por favor Seleccione alguna consignaci&oacute;n a proveedor</h1>");
				}
			}else{ $.prompt("<h1>Por favor Seleccione alguna consignaci&oacute;n a proveedor</h1>");}
		});';

		$bodyscript .= '
		$("#imprime").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url('formatos/ver/SCON/').'/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
			} else { $.prompt("<h1>Por favor Seleccione una Registro</h1>");}
		});';


		$bodyscript .= '
		$("#recalcu").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var mreca ={
				state0: {
					html: "<h1>Recalcular Kardex de conciliacion?</h1>",
					buttons: { Proceder: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.prompt.goToState(\'state2\');
							$.post("'.site_url('inventario/scon/recalcu').'", 
								function(data){
									$(\'#in_prome2\').html(data);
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
					html: "<h1>Recalculano </h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
					buttons: {},
					submit: function(e,v,m,f){ return false; }
				}
			};

			$.prompt(mreca);
		});';

		$mSQL = "SELECT numero, CONCAT(numero,' ', titulo) titulo FROM listaprv ORDER BY numero";

		$concilia = $this->datasis->llenaopciones($mSQL, true, 'concilia');
		$concilia = str_replace('"',"'",$concilia);
		$concilia = str_replace('Seleccione',"Ninguno",$concilia);

		$bodyscript .= '
		$("#bconcilia").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var mreca ={
				state0: {
					html: "<h1>Generar conciliaciones de la semana?</h1> <table><tr><td>Fecha:</td><td><input type=\'text\' id=\'mfechac\' name=\'mfechac\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr><tr><td>Lista:</td><td>'.$concilia.'</td></tr></table>",
					buttons: { Proceder: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.prompt.goToState(\'state2\');
							$.post("'.site_url('inventario/scon/gconcilia').'", { lista: f.concilia, fecha: f.mfechac}, 
								function(data){
									$(\'#in_prome2\').html(data);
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
					html: "<h1>Generando </h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
					buttons: {},
					submit: function(e,v,m,f){ return false; }
				}
			};

			$.prompt(mreca);
			$("#mfechac").datepicker({dateFormat:"dd/mm/yy"});

		});';





		$bodyscript .= '$("#addscli").click( function (){ sconaddscli();});';

		$bodyscript .= '$("#addsprv").click( function (){ sconaddsprv();});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 900, modal: true,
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
									if(json.tieneorden == "S"){
										if(confirm("Cerrar Orden?")==true){
											cierraorden(json.pk.id);
										}
									}
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									'.$this->datasis->jwinopen(site_url('formatos/ver/SCON').'/\'+json.pk.id+\'/id\'').';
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
					$("#fedita").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function() {
				$("#fedita").html("");
				allFields.val( "" ).removeClass( "ui-state-error" );
				allFields.val( "" ).removeClass( "ui-state-error" );
			}
		});';

		$bodyscript .= '
		function cierraorden(idc){
			$.post("'.site_url('inventario/scon/cierraordc').'/"+idc, function(data){
					alert(data);
			})
		}

	';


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

		$sfacimpven = $this->datasis->traevalor('SFACIMPVEN');
		$sfacimpven = trim($sfacimpven);
		if($sfacimpven == 'N'){
			$url=$this->_urllinkfact();
			$link_sfac='window.location = "'.$url.'/"+id;';
		}else{
			$link_sfac='window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');';
		}

		//Convierte Factura
		$bodyscript .= '
			$("#ffact").dialog({
				autoOpen: false, height: 570, width: 870, modal: true,
				buttons: {
					"Guardar": function() {
						var murl = $("#df1").attr("action");
						$.ajax({
							type: "POST",
							dataType: "html",
							async: false,
							url: murl,
							data: $("#df1").serialize(),
							success: function(r,s,x){
								try{
									var json = JSON.parse(r);
									if(json.status == "A" ){
										if(json.manual == "N"){
											var id = json.pk.id;
											if(json.numero.substring(0,1) != "_" ){
												'.$link_sfac.'
											}
											grid.trigger("reloadGrid",[{current:true}]);
										}else{
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
										}
										$("#ffact").dialog("close");
										return true;
									}else{
										apprise(json.mensaje);
									}
								}catch(e){
									$("#ffact").html(r);
								}
							}
						});
					},
					"Cancelar": function() {
						$("#ffact").html("");
						$(this).dialog("close");
					}
				},
				close: function() {
					$("#ffact").html("");
				}
			});';

		//Convierte Factura
		$post= ' $("#newapi'.$grid0.'").jqGrid("setSelection",idactual,true);';
		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, $height = '580', $width = '880', 'fscst', $post );

/*
		$bodyscript .= '
			$("#fscst").dialog({
				autoOpen: false, height: 570, width: 870, modal: true,
				buttons: {
					"Guardar": function() {
						var murl = $("#df1").attr("action");
						$.ajax({
							type: "POST",
							dataType: "html",
							async: false,
							url: murl,
							data: $("#df1").serialize(),
							success: function(r,s,x){
								try{
									var json = JSON.parse(r);
									if(json.status == "A" ){
										if(json.manual == "N"){
											var id = json.pk.id;
											if(json.numero.substring(0,1) != "_" ){
												'.$link_sfac.'
											}
											grid.trigger("reloadGrid",[{current:true}]);
										}else{
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
										}
										$("#fscst").dialog("close");
										return true;
									}else{
										apprise(json.mensaje);
									}
								}catch(e){
									$("#fscst").html(r);
								}
							}
						});
					},
					"Cancelar": function() {
						$("#fscst").html("");
						$(this).dialog("close");
					}
				},
				close: function() {
					$("#fscst").html("");
				}
			});';
*/
		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('ajuste');
		$grid->label('AJ.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ value: { "N":"No","S":"Si"},  style:"width:200px"}',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.ajuste !== undefined){
					if(aData.ajuste=="N"){
						tips = "Por Facturar Compra";
					}else if(aData.ajuste=="S"){
						tips = "De Ajuste";
					}else{
						tips = aData.ajuste;
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('ignora');
		$grid->label('Ignora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ value: { "N":"No","S":"Si"},  style:"width:200px"}',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.ignora !== undefined){
					if(aData.ignora=="N"){
						tips = "Incluye en el Calculo";
					}else if(aData.ignora=="S"){
						tips = "Saca de la relacion a proveedor";
					}else{
						tips = aData.ignora;
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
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


		$grid->addField('tipod');
		$grid->label('Mov.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.tipod !== undefined){
					if(aData.tipod=="E"){
						tips = "Enviado";
					}else if(aData.tipod=="R"){
						tips = "Recibido";
					}else{
						tips = aData.tipod;
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));


		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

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

		$grid->addField('asociado');
		$grid->label('Nro.Asociado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.tipo !== undefined){
					if(aData.tipo=="C"){
						tips = "Cliente";
					}else if(aData.tipo == "P"){
						tips = "Proveedor";
					}else{
						tips = aData.tipo;
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('clipro');
		$grid->label('Cli/Pro');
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
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('direc1');
		$grid->label('Direci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('direc2');
		$grid->label('Direci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('observ1');
		$grid->label('Observaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:33, maxlength: 33 }',
		));


		$grid->addField('observ2');
		$grid->label('Observaci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:33, maxlength: 33 }',
		));


		$grid->addField('stotal');
		$grid->label('SubTotal');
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


		$grid->addField('impuesto');
		$grid->label('Impuesto');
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


		$grid->addField('gtotal');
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
		//$grid->setHeight('290');
		$grid->setHeight('$(".centro-centro").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		if(!$this->datasis->sidapuede('SCON','MODIFICA%')){
			$grid->setOndblClickRow('');
		}

		$grid->setOnSelectRow('
			function(id){
				if(id){
					var ret = $(gridId1).jqGrid(\'getRowData\',id);
					if(ret.tipo=="C"){
						$("#bffact").show();
						$("#bscst").hide();
					}else{
						$("#bffact").hide();
						$("#bscst").show();
					}
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}'
		);

		$grid->setafterInsertRow('
			function(rid, aData, rowe){
				if(aData.tipo == "C"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#47D93D" });
				}else{
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#0000EC" });
				}

				if(aData.tipod == "R"){
					$(this).jqGrid( "setCell", rid, "tipod","", {color:"#FFFFFF", background:"#5BDB5B" });
				}else{
					$(this).jqGrid( "setCell", rid, "tipod","", {color:"#FFFFFF", background:"#FF5454" });
				}
			}
		');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete( $this->datasis->sidapuede('SCON','BORR_REG%'));
		//$grid->setDelete(false);
		$grid->setSearch( $this->datasis->sidapuede('SCON','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: sconaddscli, editfunc: sconedit, delfunc: scondel, viewfunc: sconshow');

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
		$grid = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('scon');

		$response = $grid->getData('scon', array(array()), array(), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = 'codigo';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'No disponible';
		}elseif($oper == 'edit'){
			if(!$this->datasis->sidapuede('SCON','MODIFICA%')){
				echo 'Falta de permisos';
				return false;
			}

			$posibles=array('asociado','ajuste','ignora');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			$row = $this->datasis->damerow("SELECT numero, tipo, clipro FROM scon WHERE id=${id}");
			if(empty($row)){
				echo 'Registro no encontrado';
				return false;
			}
			$numero  = $row['numero'];
			$tipo    = $row['tipo'];
			$clipro  = trim($row['clipro']);

			$this->db->where('id', $id);
			$this->db->update('scon', $data);
			logusu('scon',"Consignacion ${tipo} ${numero} MODIFICADA, CliPro: ${clipro}, Tipo: ${tipo}, Id: ${id}");
			echo 'Consignacion Modificada';
		}elseif($oper == 'del'){
			echo 'No disponible';
		}
	}

	//******************************************************************
	//Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('desca');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));

		$grid->addField('cana');
		$grid->label('Cantidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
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
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('lote');
		$grid->label('Lote');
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
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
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

		$grid->addField('iva');
		$grid->label('Iva');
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

		$grid->setOndblClickRow('');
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

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdatait($id = 0){
		if($id === 0 ){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM scon");
		}
		if(empty($id)) return '';
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itscon WHERE id_scon=${id}";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	//
	function setDatait(){
	}

	//***********************************
	// DataEdit
	function dataedit($opttipo){
		$opt_key = array_search($opttipo,array('C','P','do_delete'));
		if($opt_key===false){
			show_404('');
		}
		$this->rapyd->load('dataobject','datadetails');

		$modbus=array(
		'tabla'   =>'sinv',
		'columnas'=>array(
				'codigo'  =>'C&oacute;digo',
				'descrip' =>'Descripci&oacute;n',
				'precio1' =>'Precio 1',				'precio2' =>'Precio 2',
				'precio3' =>'Precio 3',
				'existen' =>'Existencia',
				),
		'filtro'  =>array('codigo' =>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
		'p_uri'   =>array(4=>'<#i#>'),
		'where'   => '`activo` = "S" AND `tipo` = "Articulo"',
		'script'  => array('post_modbus_sinv(<#i#>)'),
		'titulo'  =>'Buscar Art&iacute;culo');

		if($opttipo=='C'){
			$mCLIPRO=array(
			'tabla'   =>'scli',
			'columnas'=>array(
				'cliente' =>'C&oacute;digo Cliente',
				'nombre'=>'Nombre',
				'cirepre'=>'Rif/Cedula',
				'dire11'=>'Direcci&oacute;n',
				'tipo'=>'Tipo'),
			'filtro'  =>array('cliente'=>'C&oacute;digo Cliente','nombre'=>'Nombre'),
			'retornar'=>array('cliente'=>'clipro','nombre'=>'nombre',
							'dire11'=>'direc1','tipo'=>'cliprotipo'),
			'titulo'  =>'Buscar Cliente',
			'script'  => array('post_modbus_scli()'));

			$modbus['retornar']=array(
				'codigo' =>'codigo_<#i#>',
				'descrip'=>'desca_<#i#>',
				'base1'  =>'precio1_<#i#>',
				'base2'  =>'precio2_<#i#>',
				'base3'  =>'precio3_<#i#>',
				'base4'  =>'precio4_<#i#>',
				'iva'    =>'itiva_<#i#>',
				'peso'   =>'sinvpeso_<#i#>',
				'tipo'   =>'sinvtipo_<#i#>',
			);
		}else{
			$mCLIPRO=array(
			'tabla'   =>'sprv',
			'columnas'=>array(
				'proveed' =>'C&oacute;digo Proveedor',
				'nombre'=>'Nombre',
				'direc1'=>'Direcci&oacute;n',
				'rif'=>'RIF'),
			'filtro'  =>array('proveed'=>'C&oacute;digo Proveedor','nombre'=>'Nombre'),
			'retornar'=>array('proveed'=>'clipro','nombre'=>'nombre',
							'direc1'=>'direc1'),
			'titulo'  =>'Buscar Proveedor');

			$modbus['retornar']=array(
				'codigo' =>'codigo_<#i#>',
				'descrip'=>'desca_<#i#>',
				'base1'  =>'precio1_<#i#>',
				'base2'  =>'precio2_<#i#>',
				'base3'  =>'precio3_<#i#>',
				'base4'  =>'precio4_<#i#>',
				'iva'    =>'itiva_<#i#>',
				'peso'   =>'sinvpeso_<#i#>',
				'tipo'   =>'sinvtipo_<#i#>',
			);
		}
		$btnc =$this->datasis->modbus($mCLIPRO);
		$btn  =$this->datasis->p_modbus($modbus,'<#i#>');

		$do = new DataObject('scon');
		$do->rel_one_to_many('itscon', 'itscon', array('id'=>'id_scon'));
		if($opttipo=='C'){
			$do->pointer('scli' ,'scli.cliente=scon.clipro','scli.tipo AS cliprotipo','left');
			$do->rel_pointer('itscon','sinv','itscon.codigo=sinv.codigo','sinv.descrip AS sinvdescrip, sinv.base1 AS sinvprecio1, sinv.base2 AS sinvprecio2, sinv.base3 AS sinvprecio3, sinv.base4 AS sinvprecio4, sinv.iva AS sinviva, sinv.peso AS sinvpeso,sinv.tipo AS sinvtipo');
		}else{
			$do->rel_pointer('itscon','sinv','itscon.codigo=sinv.codigo','sinv.descrip AS sinvdescrip, sinv.ultimo AS sinvprecio1, sinv.ultimo AS sinvprecio2, sinv.ultimo AS sinvprecio3, sinv.ultimo AS sinvprecio4, sinv.iva AS sinviva, sinv.peso AS sinvpeso,sinv.tipo AS sinvtipo');
		}

		$edit = new DataDetails('Inventario a consignaci&oacute;n', $do);
		$edit->on_save_redirect=false;
		$edit->set_rel_title('itscon','Producto <#o#>');

		$edit->pre_process( 'insert' ,'_pre_insert');
		$edit->post_process('insert','_post_insert');

		$edit->pre_process('update' ,'_pre_update');

		$edit->pre_process('delete' ,'_pre_delete');
		$edit->post_process('delete','_post_delete');

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'required|chfecha';
		$edit->fecha->size = 12;
		$edit->fecha->calendar=false;

		$edit->tipod = new dropdownField('Tipo', 'tipod');
		$edit->tipod->option('' ,'Seleccionar');
		$edit->tipod->option('E','Enviado');
		$edit->tipod->option('R','Recibido');
		$edit->tipod->rule ='required|enum(E,R)';
		$edit->tipod->style='width:90px';

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 12;
		$edit->numero->mode='autohide';
		$edit->numero->maxlength=8;
		$edit->numero->when=array('show','modify');

		$edit->peso = new inputField('Peso', 'peso');
		$edit->peso->css_class = 'inputnum';
		$edit->peso->readonly  = true;
		$edit->peso->size      = 10;
		$edit->peso->type ='inputhidden';

		$edit->dolar = new inputField('Cambio $', 'dolar');
		$edit->dolar->css_class = 'inputnum';
		$edit->dolar->size   = 10;
		$edit->dolar->insertValue  = round($this->datasis->tasadolar('cambio'),2);
		$edit->dolar->onchange  ='totalizar()';

		$edit->clipro = new inputField(($opttipo=='C') ? 'Cliente':'Proveedor','clipro');
		$edit->clipro->size = 8;
		$edit->clipro->rule = 'required';
		//$edit->clipro->append($btnc);

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->size = 25;
		$edit->nombre->maxlength=40;
		$edit->nombre->type ='inputhidden';
		$edit->nombre->autocomplete=false;

		$edit->dir_clipro = new inputField('Direcci&oacute;n','direc1');
		$edit->dir_clipro->size = 37;
		$edit->dir_clipro->type ='inputhidden';

		$edit->asociado = new inputField('Nro.Asociado', 'asociado');
		$edit->asociado->mode      = 'autohide';
		$edit->asociado->maxlength = 8;
		$edit->asociado->size      = 10;

		$edit->ordenc = new inputField('Orden', 'ordenc');
		$edit->ordenc->size      = 10;
		$edit->ordenc->readonly  = true;
		$edit->ordenc->maxlength = 8;

		$alma = $this->secu->getalmacen();
		$edit->almacen = new  dropdownField ('Almac&eacute;n', 'almacen');
		$edit->almacen->option('','Seleccionar');
		$edit->almacen->options('SELECT TRIM(ubica) AS c, CONCAT(ubica," ",ubides) AS v FROM caub WHERE gasto<>"S" AND tipo="S" AND invfis="N" ORDER BY ubica');
		$edit->almacen->rule = 'required|existecaub';
		$edit->almacen->style= 'width:200px;';
		if(!empty($alma)){
			$edit->almacen->insertValue = $alma;
		}

		$edit->observ1       = new textareaField('Observaci&oacute;n', 'observ1');
		$edit->observ1->cols = 40;
		$edit->observ1->rows = 1;

		//Para saber que precio se le va a dar al cliente
		$edit->cliprotipo = new hiddenField('', 'cliprotipo');
		$edit->cliprotipo->db_name     = 'cliprotipo';
		$edit->cliprotipo->pointer     = true;
		$edit->cliprotipo->insertValue = 1;

		//**************************************************************
		// Campos para el detalle
		//
		$edit->codigo = new inputField('C&oacute;digo <#o#>', 'codigo_<#i#>');
		$edit->codigo->size     = 12;
		$edit->codigo->db_name  = 'codigo';
		//$edit->codigo->onkeyup   = 'OnEnter(event,<#i#>)';
		$edit->codigo->autocomplete=false;
		$edit->codigo->rel_id   = 'itscon';
		$edit->codigo->rule     = 'required|exitesinv';
		//$edit->codigo->append($btn);

		$edit->desca = new inputField('Descripci&oacute;n <#o#>', 'desca_<#i#>');
		$edit->desca->size=45;
		$edit->desca->db_name='desca';
		$edit->desca->maxlength=50;
		$edit->desca->readonly  = true;
		$edit->desca->rel_id='itscon';
		//$edit->desca->type ='inputhidden';

		$edit->cana = new inputField('Cantidad <#o#>', 'cana_<#i#>');
		$edit->cana->db_name  = 'cana';
		$edit->cana->css_class= 'inputnum';
		$edit->cana->rel_id   = 'itscon';
		$edit->cana->maxlength= 10;
		$edit->cana->size     = 6;
		$edit->cana->rule     = 'required|positive';
		$edit->cana->autocomplete=false;
		$edit->cana->onkeyup  ='importe(<#i#>)';

		$edit->descu = new inputField('Descu <#o#>', 'descu_<#i#>');
		$edit->descu->db_name   = 'descu';
		$edit->descu->css_class = 'inputnum';
		$edit->descu->rel_id    = 'itscon';
		$edit->descu->style     = 'color:blue;';
		$edit->descu->size      = 5;
		$edit->descu->readonly  = true;
		$edit->descu->insertValue = 0;

		$edit->precio = new inputField('Precio <#o#>', 'precio_<#i#>');
		$edit->precio->db_name   = 'precio';
		$edit->precio->css_class = 'inputnum';
		$edit->precio->rel_id    = 'itscon';
		$edit->precio->size      = 10;
		if($opttipo=='C'){
			$edit->precio->rule      = 'required|positive|callback_chpreca[<#i#>]';
			$edit->precio->readonly  = true;
		}else{
			$edit->precio->rule      = 'required|positive';
		}

		$edit->importe = new inputField('Importe <#o#>', 'importe_<#i#>');
		$edit->importe->db_name='importe';
		$edit->importe->size=10;
		$edit->importe->css_class='inputnum';
		$edit->importe->rel_id   ='itscon';
		$edit->importe->type ='inputhidden';

		for($i=1;$i<=4;$i++){
			$obj='precio'.$i;
			$edit->$obj = new hiddenField('Precio <#o#>', $obj.'_<#i#>');
			$edit->$obj->db_name   = 'sinv'.$obj;
			$edit->$obj->rel_id    = 'itscon';
			$edit->$obj->pointer   = true;
		}
		$edit->itiva = new hiddenField('', 'itiva_<#i#>');
		$edit->itiva->db_name  = 'iva';
		$edit->itiva->rel_id   = 'itscon';

		$edit->sinvpeso = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpeso->db_name  = 'sinvpeso';
		$edit->sinvpeso->rel_id   = 'itscon';
		$edit->sinvpeso->pointer  = true;

		$edit->sinvtipo = new hiddenField('', 'sinvtipo_<#i#>');
		$edit->sinvtipo->db_name  = 'sinvtipo';
		$edit->sinvtipo->rel_id   = 'itscon';
		$edit->sinvtipo->pointer  = true;

		$edit->lote = new hiddenField('Lote', 'lote_<#i#>');
		$edit->lote->size=12;
		$edit->lote->autocomplete=false;
		$edit->lote->db_name  = 'lote';
		$edit->lote->rel_id   = 'itscon';
		$edit->lote->style    = 'display:none;';

		$edit->flote = new hiddenField('Fecha Lote', 'flote_<#i#>');
		$edit->flote->size     = 12;
		$edit->flote->style    = 'display:none;';
		$edit->flote->rule     = 'chfecha';
		$edit->flote->calendar = false;
		$edit->flote->db_name  = 'flote';
		$edit->flote->rel_id   = 'itscon';

		$edit->pvp = new hiddenField('PVP ', 'pvp_<#i#>');
		$edit->pvp->rule      = 'numeric';
		$edit->pvp->db_name   = 'pvp';
		$edit->pvp->size      = 10;
		$edit->pvp->css_class = 'inputnum';
		$edit->pvp->rel_id    = 'itscon';
		//$edit->pvp->type ='inputhidden';
		$edit->pvp->style    = 'display:none;';
		//fin de campos para detalle

		$edit->impuesto  = new inputField('Impuesto', 'impuesto');
		$edit->impuesto->size = 20;
		$edit->impuesto->css_class='inputnum';
		$edit->impuesto->type ='inputhidden';

		$edit->stotal  = new inputField('Sub-Total', 'stotal');
		$edit->stotal->size = 20;
		$edit->stotal->css_class='inputnum';
		$edit->stotal->type ='inputhidden';

		$edit->gtotal  = new inputField('Total', 'gtotal');
		$edit->gtotal->size = 20;
		$edit->gtotal->css_class='inputnum';
		$edit->gtotal->type ='inputhidden';

		$edit->tipo    = new autoUpdateField('tipo',   $opttipo,$opttipo);
		$edit->estampa = new autoUpdateField('estampa',date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',   date('H:i:s'), date('H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->secu->usuario(),$this->secu->usuario());

		//$edit->buttons('save', 'undo', 'back','add_rel');
		$edit->build();

		$inven=array();
		if($opttipo=='C'){
			$titulo='Consignaci&oacute;n de Cliente';
			$edit->tipo  = new autoUpdateField('tipo','C','C');
		}else{
			$titulo='Consignaci&oacute;n de Proveedor';
			$edit->tipo  = new autoUpdateField('tipo','R','R');
		}

		if($edit->on_success()){

			$tieneorden = 'N';
			if($edit->ordenc->newValue !== ''){
				$tieneorden = 'S';
			}

			$rt=array(
				'status'    =>'A',
				'mensaje'   =>'Registro guardado',
				'tieneorden'=>$tieneorden,
				'pk'        =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$conten['opttipo']= $opttipo;
			$conten['form']   =& $edit;
			$this->load->view('view_scon', $conten);
		}
	}

	function _pre_insert($do){
		$tipo  = $do->get('tipo');
		$do->set('fecha' ,date('Ymd'));
		$clipro = $do->get('clipro');
		$cbulto = $this->datasis->traevalor('SCSTBULTO','Colocal S para que asuma que TODAS las compras son por bulto');

		if($tipo=='C'){
			$numero = $this->datasis->fprox_numero('nsconc');
		}else{
			$numero = $this->datasis->fprox_numero('nsconp');
		}

		$transac = $this->datasis->fprox_numero('ntransa');
		$do->set('transac',$transac);

		$fecha  = $do->get('fecha');
		$ifecha = intval(substr(preg_replace('/[^0-9]+/','',trim($fecha)),0,8));

		$d2 = date('Ymd');
		if($ifecha>$d2){
			$do->error_message_ar['pre_ins'] =  'La fecha introducida no puede ser futura';
			return false;
		}

		if($this->db->table_exists('costosprece')){
			$ifecha = intval(substr(preg_replace('/[^0-9]+/','',trim($fecha)),0,8));
			$cpkar  = $this->datasis->dameval("SELECT COALESCE(MAX(fecha),0) AS v FROM costos WHERE contado=0 AND origen='CP'");
			$icpkar = intval(substr(preg_replace('/[^0-9]+/','',trim($cpkar)),0,8));
			if($icpkar>$ifecha){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='No se puede agregar un movimiento posterior al ultimo control del kardex';
				return false;
			}
		}

		$iva=$stotal=0;
		$itimporte = 0;
		$cana=$do->count_rel('itscon');
		for($i=0;$i<$cana;$i++){
			$itcodigo  = trim($do->get_rel('itscon','codigo',$i));
			$dbcodigo  = $this->db->escape($itcodigo);
			$itcana    = $do->get_rel('itscon','cana'  ,$i);
			$itprecio  = $do->get_rel('itscon','precio',$i);
			$itiva     = $do->get_rel('itscon','iva'   ,$i);
			$itlote    = $do->get_rel('itscon','lote',  $i);
			if ( empty($itiva)) $itiva = 0;
			$itflote = $do->get_rel('itscon','flote', $i);
			$itflote = human_to_dbdate($itflote);

			// Modalidad por Bultos
			$sinv   = $this->datasis->damereg('SELECT * FROM sinv WHERE codigo='.$dbcodigo);
			if(empty($sinv['fracci'])) $sinv['fracci']=1;
			if($cbulto=='S' && $sinv['fracci']>1){ //1 bulto = cantidad * fracci
				$itcana = round($itcana*$sinv['fracci'],2);
				$do->set_rel('itscon','cana', $itcana, $i);
				$itprecio  = round($itprecio/$sinv['fracci'],2);
				$do->set_rel('itscon','precio', $itprecio, $i);
			}
			//Fin modalidad de bulto

			$itpvp   = $do->get_rel('itscon','pvp',   $i);

			$itimporte = $itprecio*$itcana;
			$iiva      = $itimporte*($itiva/100);

			$rowval = $this->datasis->damerow('SELECT pond,ROUND(precio4*100/(100+iva),2) AS base4,ROUND(precio3*100/(100+iva),2) AS base3,ROUND(precio2*100/(100+iva),2) AS base2,ROUND(precio1*100/(100+iva),2) AS base1,peso,descrip,premin,precio4,modides,tipo,ultimo FROM sinv WHERE codigo='.$this->db->escape($itcodigo));
			if(empty($rowval)){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Producto no encontrado ('.$itcodigo.') '.$cana;
				return false;
			}
			if($rowval['tipo'][0]=='S'){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='No se puede consignar servicio ('.$itcodigo.')';
				return false;
			}

			$do->set_rel('itscon', 'importe', $itimporte, $i);
			$do->set_rel('itscon', 'numero',  $numero,    $i);
			$do->set_rel('itscon', 'flote',   $itflote,   $i);

			$iva    += $iiva ;
			$stotal += $itimporte;
		}

		$gtotal=$stotal+$iva;
		$do->set('numero'  ,$numero);
		$do->set('stotal'  ,round($stotal,2));
		$do->set('gtotal'  ,round($gtotal,2));
		$do->set('impuesto',round($iva   ,2));
		$do->set('status'  ,'T');

		return true;
	}

	function cierraordc(){
		$ids = $this->uri->segment(4);
		$orden = $this->datasis->dameval('SELECT ordenc FROM scon where id ='.$ids);

		if($orden !== ''){
			$this->db->where('numero',$orden);
			$this->db->update('ordc',array('status'=>'CE'));	
			echo 'Orden numero '.$orden. ' Cerrada';
		}
		
	}

	function _post_insert($do){
		$tipod   = $do->get('tipod');
		$codigo  = $do->get('numero');
		$id      = $do->get('id');
		$almacen = $do->get('almacen');
		$tipo    = $do->get('tipo');
		$fecha   = $do->get('fecha');
		$transac = $do->get('transac');
		$fact    = ($tipod=='E') ? -1 : 1;
		$numero  = $do->get('numero');
		$clipro  = $do->get('clipro');
		$numcon  = substr($do->get('observ1'),0,8);
		$numcon1 = substr($do->get('observ1'),0,8).'%';
		$ordenc  = $do->get('ordenc');

		// Si hay orden y recepcion actualiza los lotes
		if (!empty($ordenc)){
			$dbordenc = $this->db->escape($ordenc);
			$hay = $this->datasis->dameval('SELECT COUNT(*) cuanto FROM ordc WHERE numero='.$dbordenc);
			if ( $hay == 1){
				$mSQL = '
				INSERT INTO lotesinv (codigo, alma, lote, vence, existen) 
				SELECT codigo, "0001" alma, lote, vence, cantidad existen
				FROM ordclote 
				WHERE numero = '.$dbordenc.'
				ON DUPLICATE KEY UPDATE existen=existen+VALUES(existen) ;
				';
				$this->db->query($mSQL);
			
				// Pone las cantidades recibidas
				$cana = $do->count_rel('itscon');
				for($i=0;$i<$cana;$i++){
					$itcodigo = $do->get_rel('itscon','codigo',$i);
					$dbcodigo  = $this->db->escape($itcodigo);
					$itcana    = $do->get_rel('itscon','cana', $i);
					$this->db->query('UPDATE itordc SET recibido=COALESCE(recibido,0)+'.$itcana.' WHERE numero='.$dbordenc.' AND codigo='.$dbcodigo);
				}
				// Cierra la ordenc
				$tota = $this->datasis->dameval('SELECT sum(ABS(cantidad-recibido)) tota FROM itordc WHERE numero='.$dbordenc);
				$this->db->where('numero',$ordenc);
				$status = 'BA'; 
				if ($tota == 0) $status = 'CE';
				$this->db->update('ordc',array('status'=>$status));
			}
		}

		$canasum=0;
		$cana=$do->count_rel('itscon');
		for($i=0;$i<$cana;$i++){
			$itcodigoa = $do->get_rel('itscon','codigo',$i);
			$dbcodigo  = $this->db->escape($itcodigoa);
			$itcana    = $do->get_rel('itscon','cana'  ,$i);
			$this->datasis->sinvcarga($itcodigoa, $almacen, $fact*$itcana);
			if ( $fact > 0)
				$this->db->query('UPDATE sinv SET fechac="'.$fecha.'" WHERE codigo='.$dbcodigo);
			if ( $tipo == 'P')
				$this->db->query('UPDATE sinv SET prov1="'.$clipro.'" WHERE codigo='.$dbcodigo);
			
			$canasum += $itcana;
		}
		$status    = $do->get('status');
		$primary   = implode(',',$do->pk);
		$dbdepo    = $this->db->escape($almacen);
		$dbtransac = $this->db->escape($transac);
		$sql='
		SELECT a.*, b.precio1
		FROM itscon AS a 
		JOIN sinv AS b ON a.codigo=b.codigo 
		WHERE a.numero=?';
		$qquery=$this->db->query($sql,array($numero));
		if($qquery->num_rows()>0){
			foreach ($qquery->result() as $itrow){
				$itcodigo = $itrow->codigo;
				$dbcodigo = $this->db->escape($itcodigo);
				// Guarda lotes
				$usalote = $this->datasis->dameval('SELECT lote FROM sinv WHERE codigo='.$dbcodigo);
				if(strlen(trim($itrow->lote)) > 0 && $usalote == 'S'){
					$dblote = $this->db->escape($itrow->lote);
					$mSQL = "SELECT COUNT(*) FROM lotesinv WHERE codigo=".$dbcodigo." AND lote=".$dblote;
					if($this->datasis->dameval( $mSQL) == 1){
						if($tipod == 'R')
							$mSQL = "UPDATE lotesinv SET existen=existen+".$itrow->cana.", vence='".$itrow->flote."' WHERE codigo=".$dbcodigo." AND lote=".$dblote;
						else
							$mSQL = "UPDATE lotesinv SET existen=existen-".$itrow->cana." WHERE codigo=".$dbcodigo." AND lote=".$dblote;
					}else{
						if($tipod == 'R'){
							$mSQL = "INSERT INTO lotesinv SET codigo=".$dbcodigo.
							", existen=".$itrow->cana.
							", lote=".$dblote.
							", alma=".$dbdepo.
							", precio=".$itrow->precio1.
							", vence='".$itrow->flote."'";
						}
					}
					$ban=$this->db->query($mSQL);
					if(!$ban){ memowrite($mSQL,'scon'); $error++; }
					if($tipod=='R')
						$cana = $itrow->cana;
					else
						$cana = -$itrow->cana;
					$mSQL = "
						INSERT INTO lotesmov SET codigo=".$dbcodigo.
						", cantidad=".$cana.
						", lote=".$dblote.
						", origen='SCON'".
						", alma=".$dbdepo.
						", precio=".$itrow->precio1.
						", vence='".$itrow->flote."'".
						",transac=".$dbtransac.
						", id_linea=".$itrow->id;

					$ban=$this->db->query($mSQL);
					if(!$ban){ memowrite($mSQL,'scst'); $error++; }
				}
				//Fin de guarde de lotes
			}
		}

		//Chequea si la consignacion que viene de la conciliacion esta vacia o queda algun producto de estar vacia cambia el estatus a R en la conciliacion 

		if($numcon !== ''){
			$mSQL1 = "SELECT a.codigo, a.descrip desca, a.venta cana, a.ultimo precio, round(a.ultimo*a.venta) importe, b.iva, IF(b.fracci=0,1,b.fracci) fracci,
			(SELECT SUM(cana) FROM itscon aa join scon bb ON aa.numero = bb.numero WHERE  bb.observ1 LIKE '${numcon1}' AND aa.codigo = a.codigo) llevado,
			a.venta -(SELECT SUM(cana) FROM itscon aa join scon bb ON aa.numero = bb.numero WHERE  bb.observ1 LIKE '${numcon1}' AND aa.codigo = a.codigo) restante
			FROM sconcon a
			JOIN sinv    b ON a.codigo = b.codigo
			WHERE numero = ${numcon}  AND a.venta > 0 AND a.codigo 
			HAVING restante > 0 OR restante is null";

			$query2 = $this->db->query($mSQL1);

			if ($query2->num_rows() == 0) {
				$this->db->where('numero',$numcon);
				$this->db->update('sconc',array('tipo'=>'R'));	
			}
		}
		
		$mSQL = 'UPDATE sinv a
				JOIN itscon b ON a.codigo = b.codigo
				JOIN scon   c ON b.numero = c.numero
				SET a.prov1 = c.clipro 
				WHERE (a.prov1="" OR a.prov1 IS NULL) AND a.codigo IS NOT NULL';
		$this->db->query($mSQL);
		logusu('scon',"Consignacion de inventario ${tipo} ${numero} CREADO, Almacen: ${almacen}, Status: ${status}, CliProv: ${clipro}, Tipo.Mov: ${tipod}, Renglones: ${cana}, CanaTota: ${canasum}, Fecha: ${fecha}, id: ${primary}");
	}

	//******************************************************************
	// Cargar Orden desde excel
	//
	function cargar(){
		$this->load->library('path');
		$this->load->helper('html');
		$usuario = $this->session->userdata('usuario');

		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'cargar/process');
		$form->explica1  = new containerField('',"<p style='color:blue;background-color:C6DAF6;align:center'>Para cargar un nuevo archivo de data seleccionelo en el el bot&oacute;n Examinar y luego presione enviar.</p>");
		$form->container = new containerField('adver','Solo archivos en formato EXCEL, asegurese de que la informaci&oacute;n que desea importar este en la hoja 1.');
		
		$proveed = $this->datasis->dameval('SELECT clipro FROM usuario WHERE us_codigo = "'.$usuario.'"');
		$form->cod_prv = new inputField('Proveedor', 'cod_prv');
		$form->cod_prv->size = 6;
		$form->cod_prv->rule = 'required';
		$form->cod_prv->insertValue = $proveed;
		if(!empty($proveed)){
			$form->cod_prv->readonly=true;
		}

		$form->moneda = new dropdownField('Moneda', 'moneda');
		$form->moneda->option('B','Bs. S');
		$form->moneda->option('D','Dolar');
		$form->moneda->rule ='required|enum(B,D)';
		$form->moneda->style='width:90px';
	
		$form->title('Importar Archivos');
		$form->archivo   = new uploadField('Archivo','archivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'xlsx';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		$form->archivo->append('Solo archivos en formato xls/xlsx');

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$arch    = '/tmp/'.$form->archivo->upload_data['file_name'];
			$cod_prv = $form->cod_prv->newValue;
			$moneda  = $form->moneda->newValue;
			$rt      = $this->_xlsread($arch, $cod_prv, $moneda);
			$rti     = $repe."<p>${rt}</p>";
		}

		$listaul = '';
		$lista   = '';

		$script = "
<script>
$(function(){
			$('#cod_prv').autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  '".site_url('ajax/buscasprv')."',
						type: 'POST',
						dataType: 'json',
						data: {'q':req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$('#nombre').val('');
									$('#cod_prv').val('');
								}else{
									$.each(data,
										function(i, val){sugiere.push( val );}
									);
									add(sugiere);
								}
							},
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$('#cod_prv').attr('readonly', 'readonly');
					$('#nombre').val(ui.item.nombre);
					$('#cod_prv').val(ui.item.cod_cli);
					setTimeout(function() {  $('#cod_prv').removeAttr('readonly'); }, 1500);
				}
			});
			$('#fecha').datepicker({ dateFormat: 'dd/mm/yy' });
})
</script>";


		$data['script']  = $script;
		$data['content'] = $rti.$form->output.$listaul;
		$data['title']   = heading('Importaci&oacute;n de data desde archivos');

		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= script('jquery-impromptu.js');
		$data['head']   .= style('jquery.ui.selectmenu.css');
		$data['head']   .= style('jquery.timeentry.css');
		$data['head']   .= style('themes/ui.jqgrid.css');
		$data['head']   .= style('rapyd.css');
		$data['head']   .= style('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Lee hoja de excel
	function _xlsread($arch,$cod_prv,$moneda,$alma='0001'){
		$pinfo   = pathinfo($arch);
		$estampa = date('Y-m-d H:i:s');
		$numero  = $this->datasis->fprox_numero('nscont');
		$cana    = $error=$c=$f=0;
		$msj     = '';
		$subtotal= 0;
		$iva     = 0;
		$total   = 0;
		$usuario = $this->session->userdata('usuario');
		$msj ='';

		if(strtolower($pinfo['extension'])=='xlsx'){
			$this->load->library('Excelreader');
			$this->excelreader->load($arch);
			$sheetNames = $this->excelreader->getSheetNames();
			if(count($sheetNames)>0){
				$montotot = 0;
				$montonet = 0;
				$sheet = $this->excelreader->getSheet($sheetNames[1]);
				$ddata = $sheet->getData();
				$sconc = array();

				foreach($ddata as $row){
					if( $row[5] > 0  ){
						$fecha    = $row[9];
						$dbcodigo = $this->db->escape($row[0]);
						$ultimo   = $this->datasis->dameval("SELECT ultimo  
						FROM sinvdiario aa  
						WHERE aa.codigo = ".$dbcodigo." AND aa.fecha = ADDDATE(DATE((SELECT fecha  FROM sconc WHERE proveed = ".$cod_prv." AND tipo = 'P')), INTERVAL -4 DAY)");
						//$standard = $this->datasis->dameval('SELECT standardd FROM sinvdiario aa  WHERE aa.codigo = '.$dbcodigo.' AND aa.fecha = ADDDATE(DATE('.date('Ymd', strtotime('last Monday')).'), INTERVAL -3 DAY)');

						if( $row[4] > 0  ){
							if(!empty($row[7])){
								$subtotal += $row[4]*$row[3];
								
								$data = array();
								$data['numero']  = $numero;
								$data['proveed'] = $cod_prv;
								$data['factura'] = $row[7];
								$data['control'] = $row[8];
								$data['fecha']   = $fecha;
								$data['vence']   = $row[10];
								$data['depo']    = $alma;
								$data['codigo']  = $row[0];
								$data['descrip'] = $row[2];
								$data['cantidad']= $row[3];
								$data['costo']   = $row[4];
								$data['iva']     = $this->datasis->dameval('SELECT iva FROM sinv WHERE codigo ='.$dbcodigo);
								$data['importe'] = $row[4]*$row[3];
								$data['codprv']  = $row[1];
								$data['venta']   = $row[5];
								$data['descu']   = $row[11];
								$data['usuario'] = $usuario;
								if ( isset($row[6]))
									$data['barras']  = $row[6]; 

								if($ultimo != $row[4]){
									$msj .= '<b style = "color:red "> Precio distinto a ultima lista<br> '. $row[2].' lista: '.$ultimo.' factura: '.$row[4].'</b><br>';
									
								}

							
								/*if(!empty($row[1])){
									$query = $this->db->query('SELECT * FROM sinvprov WHERE proveed ='.$cod_prv.' AND codigop ="'.$row[1].'" AND codigo ='.$row[0]);

									if($query->num_rows() == 0){
										$this->db->insert('sinvprov', array('proveed'=>$cod_prv,'codigo'=>$row[0],'codigop'=>$row[1]));
									}	
								}*/
								
								$this->db->insert('itscontmp',$data);
								$cana++;
							}else{
								$msj = '<b>Falta numero de factura</b>';
								return $msj;
							}
						}
						$f++;
					}
				}
				$total = $subtotal;

				// Agregar codigos internos
				$mSQL = '
				UPDATE itscontmp a
				JOIN sinvprov  b ON a.codprv = b.codigop AND a.proveed = b.proveed
				SET a.codigo = b.codigo ';
				$this->db->query($mSQL);

				$mSQL = "SELECT * FROM itscontmp WHERE numero = '".$numero."' GROUP BY factura";
				$query = $this->db->query($mSQL);

				if($query->num_rows() > 0){
					foreach($query->result() as $row3){
						
						$hay     = $this->datasis->dameval('SELECT COUNT(*) FROM itscontmp WHERE (codigo="" OR codigo IS NULL) AND numero="'.$numero.'" AND factura = "'.$row3->factura.'"');
						$control = $this->datasis->dameval('SELECT control  FROM itscontmp WHERE numero ="'.$numero.'" AND factura ="'.$row3->factura.'" GROUP BY numero');
						$factura = $this->datasis->dameval('SELECT factura  FROM itscontmp WHERE numero ="'.$numero.'" AND factura ="'.$row3->factura.'" GROUP BY numero');
						$iva     = $this->datasis->dameval('SELECT iva      FROM itscontmp WHERE numero ="'.$numero.'" AND factura ="'.$row3->factura.'" GROUP BY numero');
						$fecha   = $this->datasis->dameval('SELECT fecha    FROM itscontmp WHERE numero ="'.$numero.'" AND factura ="'.$row3->factura.'" GROUP BY numero');
						$vence   = $this->datasis->dameval('SELECT vence    FROM itscontmp WHERE numero ="'.$numero.'" AND factura ="'.$row3->factura.'" GROUP BY numero');
						$sconc   = $this->datasis->dameval('SELECT numero   FROM sconc     WHERE tipo = "P" AND proveed ="'.$cod_prv.'" ORDER BY numero DESC LIMIT 1');
						$demas   = $this->datasis->damereg("SELECT GROUP_CONCAT(descrip, ' Solicitado: ', ROUND(cantidad), ' Facturado: ', venta,' <br>' ) a, cantidad, venta FROM itscontmp a WHERE cantidad <> venta AND numero ='".$numero."' GROUP BY numero");
						$facturas= $this->datasis->dameval("SELECT CONCAT(GROUP_CONCAT(DISTINCT factura), ' Monto: ', SUM(importe), ' Unidades: ', SUM(cantidad)) a FROM itscontmp a WHERE cantidad <> venta AND numero ='".$numero."' GROUP BY numero");

						if(empty($demas)){
							if( $hay == 0 ){
								$numscon  = $this->datasis->fprox_numero('nsconp');
								$transac = $this->datasis->fprox_numero('ntransa');
								$tiempo  = $this->datasis->damereg('SELECT curdate() estampa, curtime() hora');
			
								$data = array();
								// Guarda el Encabezado
								$data['emision']  = $fecha;
								$data['fecha']    = date('Y-m-d');
								$data['vence']    = $vence;
								$data['numero']   = $numscon;
								$data['tipo']     = 'P';
								$data['tipod']    = 'E';
								$data['almacen']  = '0001';
								$data['clipro']   = $cod_prv;
								$data['nombre']   = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$this->db->escape($cod_prv));
								$data['direc1']   = $this->datasis->dameval('SELECT direc1 FROM sprv WHERE proveed='.$this->db->escape($cod_prv));
								$data['dolar']    = $this->datasis->tasadolar('cambio');
								$data['observ1']  = $sconc.' Conciliacion consignacion';
								$data['observ2']  = 'Carga de Excel Factura numero '.$factura;
								$data['factura']  = $factura;
								$data['control']  = $control;
								$data['stotal']   = $subtotal;
								if($iva > 0){
									$data['impuesto'] = $subtotal*$iva/100;	
								}else{
									$data['impuesto'] = 0;	
								}
								
								$data['gtotal']   = $total;
			
			
								$data['transac']  = $transac;
								$data['estampa']  = $tiempo['estampa'];
								$data['usuario']  = $usuario;
								$data['hora']     = $tiempo['hora'];
								$this->db->insert( 'scon', $data );
								
								// Detalle
								$query = $this->db->query('SELECT a.*, b.ultimo, b.iva, b.existen, b.precio1, b.precio2, b.precio3, b.precio4 FROM itscontmp a JOIN sinv b ON a.codigo=b.codigo WHERE numero="'.$numero.'" AND factura ="'.$factura.'"');
								$id_scon = $this->datasis->dameval('SELECT id FROM scon WHERE numero ='.$numscon);
			
								if ($query->num_rows() > 0){
									$montotot = 0;
									$montonet = 0;
									foreach ($query->result() as $row){
			
										$data = array();
										$data['numero']   = $numscon;
										$data['codigo']   = $row->codigo;
										$data['desca']    = $row->descrip;
										$data['cana']     = $row->cantidad;
										$data['precio']   = $row->costo;
										$data['importe']  = $row->importe;
										$data['iva']      = $row->iva;
										$data['id_scon']  = $id_scon;
										$data['descu']    = $row->descu;
										$data['venta']    = $row->venta;
			
			
			
										$this->db->insert( 'itscon', $data );
									}
								}
								if(!empty($demas)){
									$msj .= 'Se cargaro correctamente las facturas '. $facturas. ' Total: '.$total.'<br><br>Cantidad distinta de factura que de venta de los siguientes productos: <br><b style = "color:red">'.$demas['a'].'</b>';	
								}else{
									$msj .= 'Se cargaro correctamente las facturas '. $facturas. ' Total: '.$total;
								}

								if($sconc !== ''){
									$mSQL1 = "SELECT a.codigo, a.descrip desca, a.venta cana, a.ultimo precio, round(a.ultimo*a.venta) importe, b.iva, IF(b.fracci=0,1,b.fracci) fracci,
									(SELECT SUM(cana) FROM itscon aa join scon bb ON aa.numero = bb.numero WHERE  bb.observ1 LIKE '${sconc}%' AND aa.codigo = a.codigo) llevado,
									a.venta -(SELECT SUM(cana) FROM itscon aa join scon bb ON aa.numero = bb.numero WHERE  bb.observ1 LIKE '${sconc}%' AND aa.codigo = a.codigo) restante
									FROM sconcon a
									JOIN sinv    b ON a.codigo = b.codigo
									WHERE numero = ${sconc}  AND a.venta > 0 AND a.codigo 
									HAVING restante > 0 OR restante is null";
						
									$query2 = $this->db->query($mSQL1);
						
									if ($query2->num_rows() == 0) {
										$this->db->where('numero',$sconc);
										$this->db->update('sconc',array('tipo'=>'R'));	
									}
								}
						
								
							} else {
								$msj .= "<p style='font-size:1.3em;color:red;'>Hay productos sin codigo interno</p>";
								$msj .= '<table>';
								$sin = $this->datasis->dameareg('SELECT codprv, descrip FROM itscontmp WHERE (codigo="" OR codigo IS NULL) AND numero="'.$numero.'"');
								foreach( $sin AS $faltan ){
									$msj .= '<tr><td>'.$faltan['codprv'].'</td><td>'.$faltan['descrip'].'</td><tr>';
								}
								$msj .= '<table>';
							}
						}else{
							$msj .= 'Cantidad distinta de factura que de venta de los siguientes productos: <br><b style = "color:red">'.$demas['a'].'<br> No se cargaron facturas</b>';	
						}
					}	
				}
			}
		}
		// POR SI SE COLEO ALGUNO
		//$this->db->query('DELETE FROM sconcon WHERE venta=0 AND numero="'.$numero.'"');
		if(file_exists($arch)) unlink($arch);
		if($error>0){
			return 'Se detectaron errores, revisar centinelas.';
		}else{
			return $msj;
		}
	}



	//******************************************************************
	//
	function traeitordc2(){
		header('Content-Type: application/json');
		$factura = '';
		$ids     = $this->input->post('ids');
		$dolar   = $this->datasis->tasadolar('cambio');
		if(is_array($ids)){
			$rt = array();
			$ids_ords=$ids_scst=array();
			foreach($ids as $val){
				if(preg_match('/^(?P<tipo>(OC|NE))_(?P<id>[0-9]+)$/', $val, $matches)>0){
					if($matches['tipo']=='NE'){
						$ids_scst[]=$matches['id'];
					}elseif($matches['tipo']=='OC'){
						$ids_ords[]=$matches['id'];
					}
				}
			}

			if( count($ids_ords) > 0 ){
/*
				// Asegura el cambio $
				$mSQL = '
				UPDATE ordc 
				SET montotot, montoiva, montonet 
				WHERE dolar>0 AND id IN ('.implode(',',$ids_ords).')';
				$this->db->query($mSQL);
*/
				
				$sel=array('a.numero', 'TRIM(c.descrip) AS descrip', 'TRIM(c.codigo) AS codigo', 'c.precio1', 'c.precio2', 'c.precio3', 'c.precio4','TRIM(c.ubica) AS ubica',
					'c.iva','c.existen','c.tipo','c.peso','b.costo AS ultimo', 'b.costo AS pond','c.activo','SUM(b.cantidad-b.recibido) AS cantidad', 'COALESCE(recalma-recibido,0) verificado',
					'');
				$this->db->select($sel);
				$this->db->from('ordc   AS a');
				$this->db->join('itordc AS b','a.numero=b.numero');
				$this->db->join('sinv   AS c','b.codigo=c.codigo');
				$this->db->having('verificado > 0');
				$this->db->where_in('a.id',$ids_ords);
				$this->db->group_by('c.codigo');
				$this->db->where_in('a.status',array('PE', 'BA'));

				$query = $this->db->get();
				if($query->num_rows() > 0){
					foreach ($query->result_array() as $row){
						$row['cantidad'] = floatval($row['cantidad']);
						if($row['cantidad']<=0) continue;
						$row['control']=null;
						$row['descrip']=$this->en_utf8($row['descrip']);
						$row['marcado']=0;
						$row['verificado']=floatval($row['verificado']);
						if (floatval($row['verificado']) == 0)
							$row['verificado']=floatval($row['cantidad']);
						
						$rt[]=$row;
					}
				}
			}

			if(count($ids_scst)>0){
				$canexis=array();
				$sel=array('a.id','a.numero','TRIM(b.codigo) AS codigo','SUM(b.cantidad) AS cantidad','a.control');
				$this->db->select($sel);
				$this->db->from('scst   AS a');
				$this->db->join('itscst AS b','a.control=b.nentrega');
				$this->db->where_in('a.id',$ids_scst);
				$this->db->where('a.tipo_doc','NE');
				$this->db->groupby('a.id,b.codigo');
				$this->db->orderby('a.control');
				$query = $this->db->get();
				$factura = '';
				if($query->num_rows() > 0){
					foreach ($query->result() as $row){
						if ($factura == '') $factura = $row->numero;
						$canexis[$row->id][$row->codigo]=floatval($row->cantidad);
					}
				}

				$sel=array('a.id','TRIM(c.descrip) AS descrip', 'TRIM(c.codigo) AS codigo', 'c.precio1', 'c.precio2', 'c.precio3', 'c.precio4','TRIM(c.ubica) AS ubica',
					'c.iva','c.existen','c.tipo','c.peso','c.ultimo', 'c.pond','c.activo','SUM(b.cantidad) AS cantidad','a.control');
				$this->db->select($sel);
				$this->db->from('scst   AS a');
				$this->db->join('itscst AS b','a.control=b.control');
				$this->db->join('sinv   AS c','b.codigo=c.codigo');
				$this->db->where_in('a.id',$ids_scst);
				$this->db->where('a.tipo_doc','NE');
				$this->db->groupby('a.id,b.codigo');
				$this->db->orderby('a.control');

				$query = $this->db->get();
				if($query->num_rows() > 0){
					foreach ($query->result_array() as $row){
						$row['cantidad']=floatval($row['cantidad']);
						$rid=$row['id'];
						$rco=$row['codigo'];
						if(isset($canexis[$rid][$rco])){
							$row['cantidad'] = $row['cantidad']-$canexis[$rid][$rco];
							if($row['cantidad']<=0) continue;
						}
						$row['descrip']=$this->en_utf8($row['descrip']);
						if ( $row['cantidad'] > 0 )
							$rt[]=$row;
					}
				}
				
				// Actualiza la NE
				if(count($ids_scst) == 1){
					if(count($rt)==0){
						$mSQL = 'UPDATE scst SET factura='.$this->db->escape($factura).' WHERE id='.reset($ids_scst);
						$this->db->query($mSQL);
					}
				}
			}
			// Elimina si no tiene nada
			if(count($rt)>0){
				// Si estan activados los bultos
				$cbulto = $this->datasis->traevalor('SCSTBULTO','Colocal S para que asuma que TODAS las compras son por bulto');
				if ( $cbulto == 'S' ){
					$i = 0;
					foreach($rt as $val){
						$dbcodigo = $this->db->escape($val['codigo']);
						$fracci = $this->datasis->dameval('SELECT fracci FROM sinv WHERE codigo='.$dbcodigo);
						if($fracci > 1 ){
							$rt[$i]['cantidad'] = intval($val['cantidad']/$fracci);
							$rt[$i]['ultimo']   = $val['ultimo']*$fracci;
							$rt[$i]['pond']     = $val['pond']*$fracci;
						}
						$i++;
					}
				}
				echo json_encode($rt);
			}else{
				echo json_encode(null);
			}

		}else{
			echo json_encode(null);
		}
	}

	

	function en_utf8($str){
		return (preg_match('//u', $str))? $str : utf8_encode($str);
		//if($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1'){
		//	return utf8_encode($str);
		//}else{
		//	return $str;
		//}
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='Deshabilitado';
		return false;
	}

	function _pre_delete($do){
		$almacen = $do->get('almacen');
		$fecha   = $do->get('fecha');

/*
		if($this->db->table_exists('costosprece')){
			$ifecha = intval(substr(preg_replace('/[^0-9]+/','',trim($fecha)),0,8));
			$cpkar  = $this->datasis->dameval("SELECT COALESCE(MAX(fecha),0) AS v FROM costos WHERE contado=0 AND origen='CP'");
			$icpkar = intval(substr(preg_replace('/[^0-9]+/','',trim($cpkar)),0,8));
			if($icpkar>$ifecha){
				$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede eliminar un movimiento posterior al ultimo control del kardex';
				return false;
			}
		}
*/

		$dbfecha   = $this->db->escape($fecha);
		$dbalmacen = $this->db->escape($almacen);

		$cana=$do->count_rel('itscon');
		for($i=0;$i<$cana;$i++){
			$itcodigoa = $do->get_rel('itscon','codigo',$i);
			$itcana    = $do->get_rel('itscon','cana'  ,$i);

			$dbcodigo = $this->db->escape($itcodigoa);
			$mSQL="SELECT COUNT(*) AS cana
				FROM stra   AS a
				JOIN itstra AS b ON a.numero=b.numero
				WHERE a.envia='INFI' AND a.recibe=${dbalmacen} AND b.codigo=${dbcodigo} AND a.fecha>${dbfecha}";
			$chinnfis=intval($this->datasis->dameval($mSQL));
			if($chinnfis>0){
				$do->error_message_ar['pre_del']='Existen un inventario físico posterior a la fecha de esta consignación, no puede anularla.';
				return false;
			}
		}
		return true;
	}

	function sconaddscli(){
		echo 'hola';
	}


	function _post_update($do){
		$numero  = $do->get('numero');
		$tipo    = $do->get('tipo');
		$tipod   = $do->get('tipod');
		$clipro  = $do->get('clipro');
		$status  = $do->get('status');
		$almacen = $do->get('almacen');
		$fecha   = $do->get('fecha');
		$primary = implode(',',$do->pk);

		$canasum=0;
		$cana=$do->count_rel('itscon');
		for($i=0;$i<$cana;$i++){
			$itcodigoa = $do->get_rel('itscon','codigo',$i);
			$itcana    = $do->get_rel('itscon','cana'  ,$i);
			$canasum += $itcana;
		}

		logusu('scon',"Consignacion de inventario ${tipo} ${numero} MODIFICADA, Almacen: ${almacen}, Status: ${status}, CliProv: ${clipro}, Tipo.Mov: ${tipod}, Renglones: ${cana}, CanaTota: ${canasum}, Fecha: ${fecha}, id: ${primary}");
	}

	function _post_delete($do){
		$numero  = $do->get('numero');
		$tipo    = $do->get('tipo');
		$tipod   = $do->get('tipod');
		$clipro  = $do->get('clipro');
		$status  = $do->get('status');
		$almacen = $do->get('almacen');
		$fecha   = $do->get('fecha');
		$primary = implode(',',$do->pk);
		$fact    = ($tipod=='E') ? 1 : -1;

		$canasum=0;
		$cana=$do->count_rel('itscon');
		//echo 'Cantidad '.$cana;die();
		for($i=0;$i<$cana;$i++){
			$itcodigoa = $do->get_rel('itscon', 'codigo', $i);
			$itcana    = $do->get_rel('itscon', 'cana',   $i);
			$this->datasis->sinvcarga($itcodigoa, $almacen, $fact*$itcana);
			$canasum += $itcana;
		}

		logusu('scon',"Consignacion de inventario ${tipo} ${numero} ELIMINADA, Almacen: ${almacen}, Status: ${status}, CliProv: ${clipro}, Tipo.Mov: ${tipod}, Renglones: ${cana}, CanaTota: ${canasum}, Fecha: ${fecha}, id: ${primary}");
	}

	function chpreca($preca,$ind){
		$codigo  = $this->input->post('codigo_'.$ind);
		$precio4 = $this->datasis->dameval('SELECT base4 FROM sinv WHERE codigo='.$this->db->escape($codigo));
		if($precio4<0) $precio4=0;

		if($preca<$precio4){
			$this->validation->set_message('chpreca', 'El art&iacute;culo '.$codigo.' debe contener un precio de al menos '.nformat($precio4));
			return false;
		}else{
			return true;
		}
	}

	function sconspen(){
		$cana = 0;
		$clipro = $this->input->post('clipro');
		if($clipro!==false){
			$dbclipro = $this->db->escape($clipro);
			$mSQL="SELECT TRIM(b.codigo) AS codigo, SUM(b.cana*IF(a.tipod='E',-1, 1)) AS cana
				FROM itscon AS b JOIN scon   AS a ON a.id=b.id_scon
				WHERE a.tipod IN ('E', 'R') AND tipo='C' AND clipro=${dbclipro}
				GROUP BY b.codigo
				HAVING cana<0";
			$query = $this->db->query($mSQL);
			echo $query->num_rows();
		}else{
			echo $cana;
		}
	}

	// Detalles
	function tabla(){
		$id  = intval($this->uri->segment($this->uri->total_segments()));
		$mSQL= "SELECT proveed, transac, tipo_doc, numero, (actuali>=fecha) AS actl FROM scst WHERE id=${id}";
		$row = $this->datasis->damerow($mSQL);
		if(!empty($row)){
			$proveed  = $row['proveed'];
			$transac  = $row['transac'];
			$tipo_doc = $row['tipo_doc'];
			$numero   = $row['numero'];
			$actl     = intval($row['actl']);
		}else{
			return false;
		}
		$salida = '';
		$dbproveed = $this->db->escape($proveed);
		$dbtransac = $this->db->escape($transac);
		$dbtipo_doc= $this->db->escape($tipo_doc);
		$dbnumero  = $this->db->escape($numero);

		//Crea la CxP si es neceario
		if($actl>0 && ($tipo_doc=='FC' || $tipo_doc=='NC')){
			$mSQL = "SELECT COUNT(*) AS cana FROM sprm WHERE transac=${dbtransac} AND cod_prv=${dbproveed} AND tipo_doc=${dbtipo_doc} AND numero=${dbnumero}";
			$pasa = $this->datasis->dameval($mSQL);
			$pasa = intval($pasa);
			if($pasa == 0){
				$causado   = $this->datasis->fprox_numero('ncausado');
				$dbcausado = $this->db->escape($causado);
				$mSQL = "INSERT INTO sprm (cod_prv,nombre,tipo_doc,numero,fecha,vence,monto,impuesto,abonos,observa1,reteiva,
					causado,estampa,usuario,hora,transac,montasa,tasa,monadic,sobretasa,monredu,reducida,exento,reduiva,rebamonto)
				SELECT
					a.proveed,b.nombre,a.tipo_doc,a.numero,a.recep,a.vence,a.ctotal,a.cimpuesto,
					a.reteiva+a.reten,IF(a.tipo_doc='FC','FACTURA DE COMPRA',CONCAT('DEVOLUCION A FACTURA ',a.fafecta)),
					a.reteiva, ${dbcausado} AS causado,a.estampa,
					a.usuario,a.hora,a.transac,a.cgenera,a.civagen,a.cadicio,a.civaadi, a.creduci,
					a.civared,a.cexento,reduiva,crebamonto
				FROM scst AS a
				JOIN sprv AS b ON a.proveed=b.proveed
				WHERE a.id=${id} AND a.actuali>=a.fecha AND a.tipo_doc IN ('FC','NC')";
				$ban = $this->db->simple_query($mSQL);
				if(!$ban){ memowrite($mSQL,'scst');}
				$salida.= '*';
			}
		}

		// Cuentas por Cobrar
		$mSQL = "SELECT cod_prv, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos FROM sprm WHERE cod_prv = ${dbproveed} AND abonos <> monto AND tipo_doc <> 'AB' ORDER BY fecha DESC LIMIT 5";
		$query = $this->db->query($mSQL);
		$saldo = 0;
		if($query->num_rows() > 0){
			$salida .= '<br><table width=\'100%\' border=1>';
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td colspan=\'3\'>Movimiento Pendientes en CxP</td></tr>';
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td>Tp</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';
			$i = 1;
			foreach ($query->result_array() as $row){
				if($i < 6){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['tipo_doc'].'</td>';
					$salida .= '<td>'.$row['numero'].  '</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']-$row['abonos']).'</td>';
					$salida .= '</tr>';
				}
				if($i == 6){
					$salida .= '<tr>';
					$salida .= '<td colspan=\'3\'>Mas......</td>';
					$salida .= '</tr>';
				}
				if($row['tipo_doc'] == 'FC' or $row['tipo_doc'] == 'ND' or $row['tipo_doc'] == 'GI')
					$saldo += $row['monto']-$row['abonos'];
				else
					$saldo -= $row['monto']-$row['abonos'];
				$i ++;
			}
			$salida .= '<tr bgcolor=\'#D7C3C7\'><td colspan=\'4\' align=\'center\'>Saldo : '.nformat($saldo).'</td></tr>';
			$salida .= '</table>';
		}
		$query->free_result();
		echo $salida;

	}

	//******************************************************************
	// Recalcula los saldos por documento
	//
	function recalcu(){
		$query = $this->db->query('CALL sp_pasaconci()');
		echo 'Calculo Concluido';
		return true;

		$this->db->query('UPDATE itscon SET entrega = 0');
		$mSQL = "
			SELECT b.fecha, b.clipro, b.tipod, b.tipo, a.numero, a.codigo, a.cana, a.id
			FROM itscon a 
			JOIN scon   b ON a.numero=b.numero
			WHERE b.fecha>=20200101 AND b.tipo='P' AND b.tipod='R'
			ORDER BY  codigo, fecha, clipro
		";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$codigoa  = '';
			$cliproa  = '';
			$clipro   = 'X';
			$codigo   = 'X';
			$tcana    = 0; 
			foreach ($query->result() as $row){
				if ( $cliproa <> $row->clipro || $codigoa <> $row->codigo ){
					$cliproa  = $row->clipro;
					$clipro   = $row->clipro;
					$dbclipro = $this->db->escape($clipro);
					$fecha    = $row->fecha;
					$codigoa  = $row->codigo;
					$codigo   = $row->codigo;
					$dbcodigo = $this->db->escape($codigo);
					$mSQL = '
					SELECT SUM(a.cana) cana
					FROM itscon a 
					JOIN scon b ON a.numero=b.numero
					WHERE b.fecha>="'.$fecha.'" AND a.codigo='.$dbcodigo.' 
						AND b.tipo="P" AND b.tipod="E" AND b.clipro='.$dbclipro  ;
					$tcana = $this->datasis->dameval($mSQL); 
					if (empty($tcana)) $tcana = 0;
				}
				if ($tcana > 0){
					if ( $tcana >= $row->cana ){
						$this->db->query('UPDATE itscon SET entrega=cana WHERE id='.$row->id);
						$tcana = $tcana - $row->cana;
					} else {
						$this->db->query('UPDATE itscon SET entrega='.$tcana.' WHERE id='.$row->id);
						$tcana = 0; 
					}
				}
			}
		}


		echo 'Recalculo concluido';
	}

	//******************************************************************
	// Genera los registros de conciliacion en base a la lista de proveedores
	function gconcilia(){
		$lista = $this->input->post('lista');
		$fecha = $this->input->post('fecha');

		$fecha = substr(human_to_dbdate($fecha),0,10);

		if($lista == '-'){ 
			echo 'Debe seleccionar una lista';
			return false;
		}

		$mSQL  = '';
		$prv   = $this->db->query('SELECT proveed, nombre, alias FROM itlistaprv WHERE numero ="'.$lista.'"');
		
		$query = $this->db->query('SELECT proteo FROM formatos WHERE nombre="LFACTURA"');
		$row   = $query->row();
		if (isset($row)){ 
			if( !empty($row->proteo) ) $mSQL = $row->proteo;
		}
		$tiempo = 'Inicio: '.date('h:i:s');
		foreach($prv->result() as $det){
			//echo $det->alias.' ';

			$mSQL2 = str_replace(array('<#proveed#>','<#fecha#>'), array($this->db->escape($det->proveed),$this->db->escape($fecha)),$mSQL);
			//$mSQL2 = str_replace('<#fecha#>',   $this->db->escape($fecha),$mSQL);
			$query = $this->db->query($mSQL2);
			$conci = $this->datasis->damereg("SELECT COUNT(*) as conta, proveed FROM sconc WHERE proveed ='".$det->proveed."' AND tipo = 'P'");
	
			if($conci['conta'] == 0){
				$numsconc= $this->datasis->fprox_numero('nsconcon');
				foreach($query->result() as $row){
					if( $row->vcana > 0  ){
						$dbcodigo = $this->db->escape($row->codigo);
						$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$dbcodigo);
						if ( $esta > 0 ){
							$sinv = $this->datasis->damereg('SELECT * FROM sinv WHERE codigo='.$dbcodigo);
							$data = array();
							$data['numero']  = $numsconc;
							$data['proveed'] = $sinv['prov1'];
							$data['fecha']   = $row->hoy;
							$data['codigo']  = $row->codigo;
							$data['descrip'] = $row->descrip;
							$data['venta']   = $row->vcana;
							$data['inventa'] = $row->ultimo3;
							$data['saldo']   = $row->saldo;
							$data['ultimo']  = $row->ultimo2;
							if ( isset($data['codprv']))
								$data['codprv']  = $row->codigop;
		
							$data['usuario'] = 'XGENE';
							$this->db->insert('sconcon',$data);
						}
					}
				}
				$mSQL3 = "
				INSERT IGNORE INTO sconc
				SELECT 'P' tipo, sconcon.numero, sconcon.fecha, sconcon.proveed, sprv.nombre,   
						sum(sconcon.venta) venta, sum(sconcon.inventa) inventa,
						sum(sconcon.saldo) saldo, sconcon.ultimo, sconcon.usuario, 0 id 
				FROM sconcon JOIN sprv  ON sconcon.proveed = sprv.proveed
				WHERE sconcon.numero = '${numsconc}'
				GROUP BY sconcon.numero ";
				$this->db->query($mSQL3);
			}else{
				//echo 'Hay conciliaciones pendientes del proveedor '.$conci['proveed'].' ';
			}

			$listac = $this->datasis->traevalor('LISTAPRV','Cambia la lista que se usara para la generacion de la factura de proveedor');
			$fechac = $this->datasis->traevalor('FECHAPRV','Cambia la fecha que se usara para la generacion de la factura de proveedor');

			$this->db->where('nombre','LISTAPRV');
			$this->db->update('valores',array('valor' => $lista));
			
			$this->db->where('nombre','FECHAPRV');
			$this->db->update('valores',array('valor' => $fecha));

		}
		$tiempo .= '  Final: '.date('h:i:s');

		echo 'Generacion concluida '.$tiempo;
	}


	//******************************************************************
	// Crea una factura desde un pedido
	//
	function creafromscon($numero){
		$this->_url = $this->url.'dataedit/create';
		$dbnumero = $this->db->escape($numero);
		
		$cbulto = $this->datasis->traevalor('SCSTBULTO','Colocal S para que asuma que TODAS las compras son por bulto');

		if($this->rapyd->uri->is_set('insert')) {
			$this->dataedit('P');
			return;
		}

		$mSQL =" 
		SELECT a.proveed, c.nombre, c.direc1, c.direc2,
			sum(a.venta*a.ultimo) totals,  
			sum(round(a.venta*a.ultimo*((100+b.iva)/100),2)) totalg,
			sum(round(a.venta*a.ultimo*((100+b.iva)/100),2))-sum(a.venta*a.ultimo) iva
		FROM sconcon a
		JOIN sinv    b ON a.codigo = b.codigo
		JOIN sprv    c ON a.proveed = c.proveed
		WHERE numero = ${dbnumero} ";
		$query = $this->db->query($mSQL);

		if( $query->num_rows() > 0 ){   //&& ($status=='create' || $status=='insert'))
			$row = $query->row();
			// En proceso no se debe facturar
			$_POST=array(
				'btn_submit' => 'Guardar',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'tipo'       => 'P',
				'tipod'      => 'E',
				'status'     => 'T',
				'clipro'     => $row->proveed,
				'almacen'    => '0001',
				'nombre'     => $row->nombre,
				'direc1'     => $row->direc1,
				'direc2'     => $row->direc2,
				'observ1'    => $numero.' Conciliacion consignacion',
				'observ2'    => $numero,
				'stotal'     => $row->totals,
				'gtotal'     => $row->totalg,
				'impuesto'   => $row->iva,
			);

			if($this->db->table_exists('sinvdiario')){
				
				if($row->proveed == '00582'){
					$mSQL = "
					SELECT a.codigo, a.descrip desca, a.venta cana, ROUND((SELECT aa.ultimo FROM sinvdiario aa WHERE aa.codigo = a.codigo AND aa.fecha = ADDDATE(DATE(a.fecha), INTERVAL -11 DAY)),2) precio, 
					(SELECT IF(aa.fhasta >= ADDDATE(DATE(a.fecha), INTERVAL -11 DAY),aa.pescala1,0) pescala1 FROM sinvdiario aa  WHERE aa.codigo = a.codigo AND aa.fecha = ADDDATE(DATE(a.fecha), INTERVAL -4 DAY)) pescala1,
					round((SELECT aa.ultimo FROM sinvdiario aa WHERE aa.codigo = a.codigo AND aa.fecha = ADDDATE(DATE(a.fecha), INTERVAL -11 DAY))*a.venta,2) importe, b.iva, IF(b.fracci=0,1,b.fracci) fracci,
					(SELECT SUM(cana) FROM itscon aa join scon bb ON aa.numero = bb.numero WHERE  bb.observ1 LIKE '${numero}%' AND aa.codigo = a.codigo) llevado,
					a.venta -(SELECT SUM(cana) FROM itscon aa join scon bb ON aa.numero = bb.numero WHERE  bb.observ1 LIKE '${numero}%' AND aa.codigo = a.codigo) restante
					FROM sconcon a
					JOIN sinv    b ON a.codigo = b.codigo
					WHERE numero = ${dbnumero} AND a.venta > 0 
					HAVING restante > 0 OR restante IS NULL
					ORDER BY desca";
						
				}else{

					$mSQL = "
					SELECT a.codigo, a.descrip desca, a.venta cana, ROUND((SELECT aa.ultimo FROM sinvdiario aa WHERE aa.codigo = a.codigo AND aa.fecha = ADDDATE(DATE(a.fecha), INTERVAL -4 DAY)),2) precio, 
					(SELECT IF(aa.fhasta >= ADDDATE(DATE(a.fecha), INTERVAL -4 DAY),aa.pescala1,0) pescala1 FROM sinvdiario aa  WHERE aa.codigo = a.codigo AND aa.fecha = ADDDATE(DATE(a.fecha), INTERVAL -4 DAY)) pescala1,
					round((SELECT aa.ultimo FROM sinvdiario aa WHERE aa.codigo = a.codigo AND aa.fecha = ADDDATE(DATE(a.fecha), INTERVAL -4 DAY))*a.venta,2) importe, b.iva, IF(b.fracci=0,1,b.fracci) fracci,
					(SELECT SUM(cana) FROM itscon aa join scon bb ON aa.numero = bb.numero WHERE  bb.observ1 LIKE '${numero}%' AND aa.codigo = a.codigo) llevado,
					a.venta -(SELECT SUM(cana) FROM itscon aa join scon bb ON aa.numero = bb.numero WHERE  bb.observ1 LIKE '${numero}%' AND aa.codigo = a.codigo) restante
					FROM sconcon a
					JOIN sinv    b ON a.codigo = b.codigo
					WHERE numero = ${dbnumero} AND a.venta > 0 
					HAVING restante > 0 OR restante IS NULL
					ORDER BY desca";
				}

			}else{
				echo 'no existe sinvdiario';
				$mSQL = "
				SELECT a.codigo, a.descrip desca, a.venta cana, ROUND(b.ultimo) precio, 0 as pescala1, round(b.ultimo*a.venta,2) importe, b.iva, IF(b.fracci=0,1,b.fracci) fracci,
				(SELECT SUM(cana) FROM itscon aa join scon bb ON aa.numero = bb.numero WHERE  bb.observ1 LIKE '${numero}%' AND aa.codigo = a.codigo) llevado,
				a.venta -(SELECT SUM(cana) FROM itscon aa join scon bb ON aa.numero = bb.numero WHERE  bb.observ1 LIKE '${numero}%' AND aa.codigo = a.codigo) restante
				FROM sconcon a
				JOIN sinv    b ON a.codigo = b.codigo
				WHERE numero = ${dbnumero} AND a.venta > 0 
				HAVING restante > 0 OR restante IS NULL
				ORDER BY desca";

			}
			//$query = $this->db->query($mSQL);
			$i=0;
			$qquery = $this->db->query($mSQL);
			$stotal   = 0;
			$gtotal   = 0;
			$impuesto = 0;
			foreach ($qquery->result() as $itrow){
				if (round($itrow->cana/$itrow->fracci,0)>0){
					$_POST["codigo_${i}"]  = rtrim($itrow->codigo);
					$_POST["desca_${i}"]   = rtrim($itrow->desca);
					$_POST["cana_${i}"]    = $itrow->cana;
					$_POST["precio_${i}"]  = $itrow->precio;
					$_POST["descu_${i}"]   = $itrow->pescala1;
					if ( $cbulto=='S' && $itrow->fracci > 0 && $itrow->cana > 0){
						$cana = round($itrow->cana/$itrow->fracci,0);
						$llevado = round($itrow->llevado/$itrow->fracci,0);
						$_POST["cana_${i}"]    = $cana -$llevado;
						$_POST["precio_${i}"]  = round($itrow->importe/$cana,2);
					}
					$_POST["importe_${i}"] = $itrow->importe;
					$_POST["itiva_${i}"]     = $itrow->iva;
					$stotal += $itrow->importe;
					$gtotal += round($itrow->importe*(100+$itrow->iva)/100,2);
					$i++;
				}
			}
			$_POST['stotal']   = $stotal;
			$_POST['gtotal']   = $gtotal;
			$_POST['impuesto'] = $gtotal-$stotal;

			$this->dataedit('P');
		}
	}
	
	//******************************************************************
	// Instalar
	function instalar(){
		$this->datasis->creaintramenu(array('modulo'=>'320','titulo'=>'Consignaciones','mensaje'=>'Inventario a consignación','panel'=>'TRANSACCIONES','ejecutar'=>'inventario/scon','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
		if(!$this->db->table_exists('scon')){
			$mSQL="CREATE TABLE scon (
				numero   CHAR(8)       DEFAULT NULL,
				fecha    DATE          DEFAULT NULL,
				emision  DATE          DEFAULT NULL,
				tipo     CHAR(1)       DEFAULT NULL,
				tipod    CHAR(1)       DEFAULT NULL,
				status   CHAR(1)       DEFAULT 'T',
				asociado CHAR(8)       DEFAULT NULL,
				clipro   CHAR(5)       DEFAULT NULL,
				almacen  CHAR(4)       DEFAULT NULL,
				nombre   CHAR(40)      DEFAULT NULL,
				direc1   CHAR(40)      DEFAULT NULL,
				direc2   CHAR(40)      DEFAULT NULL,
				observ1  CHAR(33)      DEFAULT NULL,
				observ2  CHAR(33)      DEFAULT NULL,
				stotal   DECIMAL(12,2) DEFAULT NULL,
				impuesto DECIMAL(12,2) DEFAULT NULL,
				gtotal   DECIMAL(12,2) DEFAULT NULL,
				peso     DECIMAL(10,3) DEFAULT NULL,
				origen   CHAR(1) NOT NULL DEFAULT 'L',
				id       INT(15) UNSIGNED NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id),
			  UNIQUE KEY numero (numero,tipo)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('scon');
		if(!in_array('emision',   $campos)) $this->db->query("ALTER TABLE scon ADD emision  DATE DEFAULT NULL");

		if(!$this->db->table_exists('itscontmp')){
			$mSQL='
				CREATE TABLE itscontmp (
					fecha    DATE          NULL DEFAULT NULL,
					numero   CHAR(8)       NULL DEFAULT NULL,
					proveed  CHAR(5)       NULL DEFAULT NULL,
					depo     CHAR(4)       NULL DEFAULT NULL,
					codprv   VARCHAR(200)  NULL DEFAULT NULL,
					codigo   CHAR(15)      NULL DEFAULT NULL,
					descrip  CHAR(45)      NULL DEFAULT NULL,
					cantidad DECIMAL(10,3) NULL DEFAULT NULL,
					costo    DECIMAL(17,2) NULL DEFAULT NULL,
					iva      DECIMAL(17,2) NULL DEFAULT NULL,
					importe  DECIMAL(17,2) NULL DEFAULT NULL,
					barras   CHAR(15)      NULL DEFAULT NULL,
					factura  VARCHAR(200)  NULL DEFAULT NULL,
					control  VARCHAR(200)  NULL DEFAULT NULL,
					venta    INT(20)       NULL DEFAULT NULL,
					id       INT(11)       UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX numero (numero)
				)
				COLLATE="utf8_general_ci"
				ENGINE=MyISAM;';

			$this->db->query($mSQL);

		}

		$campos=$this->db->list_fields('itscontmp');
		if(!in_array('usuario',   $campos)) $this->db->query("ALTER TABLE itscontmp ADD usuario    VARCHAR(50) NULL DEFAULT NULL");
		if(!in_array('vence',     $campos)) $this->db->query("ALTER TABLE itscontmp ADD vence      DATE        NULL DEFAULT NULL");
		if(!in_array('descu',     $campos)) $this->db->query("ALTER TABLE itscontmp ADD descu      INT(10)     NULL DEFAULT 0");





		if(!$this->db->table_exists('itscon')){
			$mSQL="
			CREATE TABLE itscon (
				numero   CHAR(8)       DEFAULT NULL,
				codigo   VARCHAR(15)   DEFAULT NULL,
				desca    VARCHAR(40)   DEFAULT NULL,
				cana     DECIMAL(5,0)  DEFAULT NULL,
				recibido DECIMAL(5,0)  DEFAULT NULL,
				precio   DECIMAL(12,2) DEFAULT NULL,
				importe  DECIMAL(12,2) DEFAULT NULL,
				iva      DECIMAL(8,2)  DEFAULT NULL,
				id_scon  INT(15)   UNSIGNED NOT NULL,
				id       INT(15)   UNSIGNED NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id),
			  KEY id_scon (id_scon)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('scon');
		if(!in_array('origen',$campos)){
			$mSQL="ALTER TABLE scon ADD COLUMN origen CHAR(1) NOT NULL DEFAULT 'L' AFTER peso";
			$this->db->simple_query($mSQL);
		}
		if(!in_array('dolar',   $campos)) $this->db->query("ALTER TABLE scon ADD dolar    DECIMAL(17,4) NULL DEFAULT '0' COMMENT 'Tasa del dolar'");
		if(!in_array('ajuste',  $campos)) $this->db->query("ALTER TABLE scon ADD ajuste   VARCHAR(1)    NULL DEFAULT 'N' ");
		if(!in_array('ordenc',  $campos)) $this->db->query("ALTER TABLE scon ADD ordenc   VARCHAR(8)    NULL DEFAULT NULL COMMENT 'Orden de Compra'");
		if(!in_array('cierrav', $campos)) $this->db->query("ALTER TABLE scon ADD cierrav  VARCHAR(1)    NULL DEFAULT 'N'  COMMENT 'Cierra Verificacion'");
		if(!in_array('ignora',  $campos)) $this->db->query("ALTER TABLE scon ADD ignora   VARCHAR(1)    NULL DEFAULT 'N'  COMMENT 'Ignora para calculo de consignacionproveedor'");
		if(!in_array('factura', $campos)) $this->db->query("ALTER TABLE scon ADD factura  VARCHAR(200)  NULL DEFAULT NULL COMMENT 'Numero de Factura Del Proveedor'");
		if(!in_array('control', $campos)) $this->db->query("ALTER TABLE scon ADD control  VARCHAR(200)  NULL DEFAULT NULL COMMENT 'Numero de Control De Factura Del proveedor'");
		if(!in_array('vence',   $campos)) $this->db->query("ALTER TABLE scon ADD vence    DATE          NULL DEFAULT NULL COMMENT 'Fecha de vencimiento de la factura de compras'");



		if(!in_array('estampa',$campos)){
			$mSQL="ALTER TABLE scon
			ADD COLUMN estampa DATE        NOT NULL,
			ADD COLUMN hora    VARCHAR(8)  NOT NULL AFTER estampa,
			ADD COLUMN usuario VARCHAR(20) NOT NULL AFTER hora";
			$this->db->simple_query($mSQL);
		}
		if(!in_array('transac', $campos)) $this->db->query("ALTER TABLE scon ADD transac VARCHAR(8) NULL DEFAULT '' AFTER usuario");

		$campos=$this->db->list_fields('sinvprov');


		$campos=$this->db->list_fields('itscon');
		if(!in_array('lote',    $campos)) $this->db->query("ALTER TABLE itscon ADD COLUMN lote    VARCHAR(12)   NULL DEFAULT '' NOT NULL COMMENT 'Numero de Lote'");
		if(!in_array('flote',   $campos)) $this->db->query("ALTER TABLE itscon ADD COLUMN flote   DATE          NULL DEFAULT NULL        COMMENT 'Fecha de Lote' ");
		if(!in_array('pvp',     $campos)) $this->db->query("ALTER TABLE itscon ADD COLUMN pvp     DECIMAL(12,2) NULL DEFAULT '0.00'      COMMENT 'Precio marcado'");
		if(!in_array('venta',   $campos)) $this->db->query("ALTER TABLE itscon ADD COLUMN venta   DECIMAL(12,2) NULL DEFAULT '0.00'      COMMENT 'Vendido'");
		if(!in_array('entrega', $campos)) $this->db->query("ALTER TABLE itscon ADD COLUMN entrega DECIMAL(12,2) NULL DEFAULT '0.00'      COMMENT 'Entregado'");
		if(!in_array('descu',   $campos)) $this->db->query("ALTER TABLE itscon ADD COLUMN descu   INT(3)        NULL DEFAULT '0'      COMMENT 'Descuento Otorgado en venta'");

		if(!$this->db->table_exists('sconcon')){
			$mSQL="
				CREATE TABLE sconcon (
					numero   VARCHAR(8)    NOT NULL DEFAULT '',
					proveed  VARCHAR(5)    NOT NULL DEFAULT '',
					fecha    DATETIME          NULL DEFAULT NULL,
					codigo   VARCHAR(15)   NOT NULL DEFAULT '',
					descrip  VARCHAR(50)   NOT NULL DEFAULT '',
					venta    DECIMAL(12,3) NOT NULL DEFAULT '0',
					ultimo   DECIMAL(17,2) NOT NULL DEFAULT '0',
					usuario  VARCHAR(50)   NOT NULL DEFAULT '0.00',
					id       INT(11) NOT       NULL AUTO_INCREMENT,
					PRIMARY KEY (id), 
					UNIQUE INDEX codigo (codigo)
				)
				ENGINE=MyISAM
				ROW_FORMAT=FIXED
			";
		}
	}
}
