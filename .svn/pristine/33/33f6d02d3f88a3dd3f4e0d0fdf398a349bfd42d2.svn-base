<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

class Snin extends Controller {
	var $mModulo='SNIN';
	var $titp='Solicitud de Productos';
	var $tits='Solicitud de Productos';
	var $url ='ventas/snin/';
	var $_url='';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SNIN', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 900, 600, substr($this->url,0,-1) );
		$this->datasis->creaintramenu(array('modulo'=>'725','titulo'=>'Solicitud de Productos','mensaje'=>'Solicitud de Productos','panel'=>'SOLICITUDES','ejecutar'=>'ventas/snin','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>900,'alto'=>700));
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	//
	function jqdatag(){
		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$param['grids'][] = $grid1->deploy();

		$readyLayout = $grid->readyLayout2( 220, 192, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'imprimir' ,'img'=>'assets/default/images/print.png','alt' => 'Reimprimir', 'tema'=>'anexos', 'label'=>'Reimprimir Solicitud'));

		$sidaincluir = $this->datasis->sidapuede('SNTE','INCLUIR%');
		if($sidaincluir){
			$grid->wbotonadd(array('id'=>'bffact', 'img'=>'images/RedoGreen.png', 'alt' => 'Aprobar' , 'label'=>'Aprobar'));
			$grid->wbotonadd(array('id'=>'bprepara', 'img'=>'images/caja-abierta.png', 'alt' => 'Preparar' , 'label'=>'Preparar'));
		}
		$grid->wbotonadd(array('id'=>'bactual', 'img'=>'images/aprecios.gif', 'alt' => 'Actualizar Precios', 'tema'=>'anexos', 'label'=>'Actualizar Precios'));

		$WestPanel = $grid->deploywestp();
		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'ffact' , 'title'=>'Convertir en factura'),
			array('id'=>'fedita', 'title'=>'Agregar/Editar registro'),
			array('id'=>'fborra', 'title'=>'Eliminar registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar registro')
		);

		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']    = $WestPanel;
		//$param['EastPanel']  = $EastPanel;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('SNIN', 'JQ');
		$param['otros']        = $this->datasis->otros('SNIN', 'JQ');
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['readyLayout']  = $readyLayout;
		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;

		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0, $grid1 ){

		$this->datasis->creaentmenus( 'SNINOTR', 'mpedido', 'Permite pedir mas de 2',  'Permite pedir mas de dos productos');

		$bodyscript ='<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Transacci&oacute;n invalida</h1>");
			}
		};
		
		$("#bprepara").click(function(){
			window.open(\''.site_url('ventas/prepasnin/').'/\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';

		$bodyscript .= '
		function sninadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog("open");
				$("#cod_cli").focus();
			})
		};';

		$bodyscript .= '
		function sninedit(){
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					if(ret.tipo == "E" && ret.factura.trim()==""){
						$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
							$("#fedita").html(data);
							$("#fedita").dialog("open");
						});
					}else{
						$.prompt("<h1>Orden no modificable, esta cerrada o en back order");
					}
				}else{
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
		};';

		$bodyscript .= '
		function sninshow(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				$.post("'.site_url($this->url.'dataedit/show').'/"+id,
					function(data){
						$("#fshow").html(data);
						$("#fshow").dialog( "open" );
					});
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		};';

		$bodyscript .= '
		function snindel(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if(json.status == "A"){
								apprise("Registro eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								apprise("Registro no se puede eliminado");
							}
						}catch(e){
							$("#fborra").html(data);
							$("#fborra").dialog("open");
						}
					});
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		};';

		$bodyscript .= '
		function bloqueo(){
			$("#addlink").hide();
			$(\'a[onclick^="del_sitems"]\').hide();
			$(\'input[id^="cana_"]\').attr("readonly","readonly");
			$(\'input[id^="codigoa_"]\').attr("readonly","readonly");
		};';

		$bodyscript .= '
		function actbotones(){
			var cana=0;
			var factstring = "";
			s = $("#newapi'.$grid0.'").getGridParam(\'selarrrow\');
			$("#bcerrar").hide();

			cana = s.length;
			var fac=true;
			var ret;
			var cod_cli=status=null;
			for(var i = 0; i < cana; i++){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',s[i]);
				if(cod_cli==null) cod_cli = ret.cod_cli;
				if(status==null)  status  = ret.tipo;
				factstring = ret.factura.trim();

				if(cana==1 && ret.tipo!="A" && ret.tipo!="C" && factstring==""){
					$("#bcerrar").show();
					$("#bactual").show();
				}

				if(cod_cli!=ret.cod_cli){
					fac=false;
					break;
				}

				if(factstring != ""){
					fac=false;
					break;
				}

				if(ret.tipo=="A" || ret.tipo=="C"){
					fac=false;
					break;
				}
			}
			if(fac){
				$("#bffact").show();
				$("#bactual").show();
				$("#bccont").show();
			}else{
				$("#bffact").hide();
				$("#bactual").hide();
				$("#bccont").hide();
			}
		}';

		//Wraper de javascript
		$bodyscript .= '
		$(function() {
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = jQuery("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');

			$("#bffact").hide();
			$("#bcerrar").hide();
			$("#bactual").hide();
			$("#bccont").hide();
		';

		$bodyscript .= '
		$("#bcerrar").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(id.length>0){
				$.post("'.site_url($this->url.'cierrasnin/').'/"+id,
				function(data){
					try{
						var json = JSON.parse(data);
						if(json.status == "A"){
							$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
						}else{
							apprise("Registro no se puede cambiar");
						}
					}catch(e){
						apprise("Registro no se puede cambiar");
					}
					grid.trigger("reloadGrid",[{current:true}]);
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una nota de entrega</h1>");
			}
		});';

		// Actualiza precios al dia
		$bodyscript .= '
		$("#bactual").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(id.length>0){
				$.prompt("<h1>Actualizar los precios al inventario? </h1>",{
					buttons: { "Proceder": true, "Cancelar": false },
					submit: function(e,v,m,f){
						if(v){
							$.post("'.site_url($this->url.'actualizar/').'/"+id.join("-"),
							function(data){
								try{
									var json = JSON.parse(data);
									if(json.status == "A"){
										$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										apprise("Mensaje:  "+json.msj);
									}else{
										apprise("Error: "+json.msj);
									}
								}catch(e){
									apprise("Error no se pudo cambiar "+json.msj);
								}
							});
						}
					}});

			}else{
				$.prompt("<h1>Por favor Seleccione una nota de entrega</h1>");
			}

		});';


		// Cambia cliente de notas de entrega
		$bodyscript .= '
		$("#bccont").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(id.length>0){
				var i;
				var ret;
				var cod_cli=null;
				for(i=0; i < id.length; ++i){
					ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id[i]);
					if(cod_cli==null) cod_cli=ret.cod_cli;
					if(ret.factura != null && ret.factura != false){
						$.prompt("<h1>La nota de entrega "+ret.numero+" ya esta facturada</h1>");
						return false;
					}
					if(cod_cli!=ret.cod_cli){
						$.prompt("<h1>La nota de entrega seleccionadas no son de un mismo cliente</h1>");
						return false;
					}
				}

				$.prompt( "<h1>Cambio de cliente para facturar:</h1><br/><div id=\'tono\'>Cliente Nuevo: <input type=\'text\' name=\'mcliente\' value=\'\' id=\'mcliente\' class=\'input\' size=\'20\' autocomplete=\'off\' /></div><div id=\'mnombrec\'></div><br/><input id=\'mid\' name=\'mid\'  type=\'hidden\'>", {
					buttons:  {Aplicar: true, Cancelar: false},
					position: {width: 450, arrow: \'lm\'},
					submit: function(e,v,m,f){
						if(v){
							$.ajax({
								url:  "'.site_url($this->url.'camcli').'",
								type: "POST",dataType: "json",
								data: {"idscli":f.mid ,"ids":id},
								success: function(data){
									if(data.status=="A"){
										var scrollPosition = $("#newapi'.$grid0.'").closest(".ui-jqgrid-bdiv").scrollTop();
										$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										$("#newapi'.$grid0.'").closest(".ui-jqgrid-bdiv").scrollTop(scrollPosition);
									}else{

									}
								}
							});
						}
					},
					loaded: function(e){

						$("#mcliente").autocomplete({
							appendTo: "#tono",	delay: 600, autoFocus: true,
							source: function(req, add){
								$.ajax({
									url:  "'.site_url('ventas/snin/buscascli').'",
									type: "POST",dataType: "json",
									data: {"q":req.term},
									success:
										function(data){
											var sugiere = [];
											if(data.length==0){
												$("#mnombrec").text("");
												$("#mid").val("");
											}else{
												$.each(data,function(i,val){sugiere.push(val);});
											}
											add(sugiere);
										},
								});
							},
							minLength: 2,
							select: function(event, ui){
								var tdirec;
								$("#cod_cli").attr("readonly", "readonly");
								$("#mnombrec").text(ui.item.nombre);
								$("#mid").val(ui.item.id);
								setTimeout(function(){  $("#cod_cli").removeAttr("readonly"); }, 1500);
							}
						});
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una nota de entrega</h1>");
			}
		});';

		$bodyscript .= '
		$("#bffact").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(id.length>0){
				var i;
				var ret;
				var cod_cli=null;
				for(i = 0; i < id.length; ++i){
					ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id[i]);
					if(cod_cli==null) cod_cli=ret.cod_cli;
					if(ret.factura != null && ret.factura != false){
						$.prompt("<h1>La solicitud "+ret.numero+" ya esta entregada</h1>");
						return false;
					}
					if(cod_cli!=ret.cod_cli){
						$.prompt("<h1>Las solicitudes seleccionadas no son de un mismo cliente</h1>");
						return false;
					}
				}

				$.post("'.site_url('ventas/snte/creafromsnin/').'/"+id.join("-")+"/create",
				function(data){
					$("#ffact").html(data);
					$("#ffact").dialog( "open" );
					bloqueo();
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una nota de entrega</h1>");
			}
		});';

		$ccana = $this->datasis->dameval("SELECT (LENGTH(COALESCE(txt,''))) AS v FROM formatos WHERE nombre='SNIN'");
		$ccana = intval($ccana);
		$bodyscript .='
		$("#imprimir").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				btns={ "Imprimir": true, "Cancelar": false };
				$.prompt("<h2>Imprimir?</h2>",{
					buttons: btns,
					submit: function(e,v,m,f){
						if(v){
							window.open(\''.site_url('formatos/ver/SNIN').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una Solicitud</h1>");
			}
		});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 550, width: 750, modal: true, closeOnEscape: false,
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/SNIN').'/\'+res.id+\'/id\'').';
									return true;
								} else {
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
								bloqueo();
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

		//Convierte Factura
		$bodyscript .= '
			$("#ffact").dialog({
				autoOpen: false, height: 600, width: 870, modal: true,
				buttons: {
					"Guardar": function() {
						var bValid = true;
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
									if ( json.status == "A" ) {
										$.post("'.site_url($this->url.'dataedit/S/create').'",
										function(data){
											$("#ffact").html(data);
										})
										$("#ffact").dialog( "close" );
										$("#newapi'.$grid0.'").trigger("reloadGrid");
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
						$( this ).dialog( "close" );
						$("#newapi'.$grid0.'").trigger("reloadGrid");
					}
				},
				close: function() {
					$("#ffact").html("");
				}
			});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';
		$grid  = new $this->jqdatagrid;

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 45,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.tipo !== undefined){
					if(aData.tipo=="C"){
						tips = "Cerrada";
					}else if(aData.tipo=="E"){
						tips = "Entregada";
					}else if(aData.tipo=="A"){
						tips = "Anulada";
					}else{
						tips = aData.referen;
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('prepara');
		$grid->label('Prep');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: {"S":"Preparado","N":"No Preparado"},  style:"width:120px"}',
			'editrules'     => '{ required:true}',
			'stype'         => "'text'",
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.prepara !== undefined){
					if(aData.prepara=="S"){
						tips = "Preparado";
					}else{
						tips = "No Preparado";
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
			'width'         => 70,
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


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Hora" }'
		));

/*
		$grid->addField('vende');
		$grid->label('Vendedor');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

*/

		$grid->addField('cod_cli');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('almacen');
		$grid->label('Almac&eacute;n');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));

		$grid->addField('stotal');
		$grid->label('Subtotal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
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
			'width'         => 90,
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
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

/*
		$grid->addField('dir_cli');
		$grid->label('Dir_cli');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));

		$grid->addField('dir_cl1');
		$grid->label('Dir_cl1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));
*/

		$grid->addField('orden');
		$grid->label('Orden');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));
/*
		$grid->addField('observa');
		$grid->label('Observaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 205 }',
		));
*/

		$grid->addField('observa');
		$grid->label('Observaci&oacute;n 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 200,
			'edittype'      => "'textarea'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ cols:27, rows:2, maxlength: 500 }',
			'formoptions'   => '{ label:"Observacion 1" }'
		));

		$grid->addField('cajero');
		$grid->label('Cajero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));

		$grid->addField('fechafac');
		$grid->label('Fecha Fac.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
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
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 4 }',
		));

/*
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
*/
		$grid->addField('transac');
		$grid->label('Transaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
			'formatter'     => 'ltransac'
		));

		$grid->addField('modificado');
		$grid->label('Modificado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight('190');
		$grid->setHeight('$(".centro-centro").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setMultiSelect(true);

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
					$.ajax({
						url: "'.site_url('ventas/scli/ressnin/').'/"+id,
						success: function(msg){
							$("#ladicional").append(msg);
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
					//$(this).jqGrid( "setRowData", rid, "tipo",{color:"#000000", background:"#C90623" });
					$(this).jqGrid( "setCell", rid, "tipo","",{color:"#000000", background:"#C90623" });
				}
			}
		');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setEdit(  $this->datasis->sidapuede('SNIN','MODIFICA%'));
		$grid->setAdd(   $this->datasis->sidapuede('SNIN','INCLUIR%' ));
		$grid->setDelete($this->datasis->sidapuede('SNIN','BORR_REG%'));
		$grid->setSearch($this->datasis->sidapuede('SNIN','BUSQUEDA%'));

		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		$grid->setBarOptions('addfunc: sninadd, editfunc: sninedit, delfunc: snindel, viewfunc: sninshow');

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


	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('snin');

		$response   = $grid->getData('snin', array(array()), array(), false, $mWHERE, 'tipo DESC, fecha', 'desc' );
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
		$mcodp  = 'id';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){

		}elseif($oper == 'edit'){
			unset($data[$mcodp]);

			$posibles=array('factura', 'observa');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			// Solo puede cambiar si empieza por _
			$mnumero  = $this->datasis->dameval("SELECT numero  FROM snin WHERE id=${id}");
			if(isset($data['factura'])){
				$mFactura = $this->datasis->dameval("SELECT TRIM(factura) AS v FROM snin WHERE id=${id}");
				if(strlen($mFactura)==0){
					unset($data['factura']);
				}elseif($mFactura[0] != '_'){
					unset($data['factura']);
				}
			}

			$this->db->where('id', $id);
			$this->db->update('snin', $data);
			logusu('snin',"Nro. de Factura Cambiado ${mFactura} en la orden ${numero} MODIFICADO");
			echo "Orden ${mnumero} Cambiada";
		}elseif($oper == 'del'){
			echo 'Deshabilitado';
		}
	}

	//******************************************************************
	// Cambio del Cliente
	function camcli(){
		$ids    = $this->input->post('ids');
		$idscli = $this->input->post('idscli');
		$rt     = array('status'=>'B', 'msj'=>'');

		if($ids!==false && $idscli!==false){
			if(!empty($idscli) && count($ids)>0){
				$i=0;
				$mSQL = 'SELECT cliente cod_cli, nombre, dire11 dir_cli, dire12 dir_cl1 FROM scli WHERE id='.$this->db->escape($idscli);
				$sclirow = $this->datasis->damerow($mSQL);
				if(!empty($sclirow)){
					foreach($ids as $id){
						$i++;
						$this->db->where('id',$id);
						$this->db->update('snin',$sclirow);
					}

					$rt['status'] = 'A';
					$rt['msj']    = 'Notas cambiadas: '.$i;
				}else{
					$rt['msj'] = 'Cliente no encontrado';
				}
			}else{
				$rt['msj'] = 'Faltan parametros';
			}
		}
		echo json_encode($rt);
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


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

		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('desca');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 28 }',
		));


		$grid->addField('cana');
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

/*
		$grid->addField('mostrado');
		$grid->label('Mostrado');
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

		$grid->addField('entregado');
		$grid->label('Entregado');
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


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));


		/*$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));*/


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


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('160');
		//$grid->setTitle($this->titp);
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(true);
		$grid->setDelete(true);
		$grid->setSearch(true);
		$grid->setRowNum(1000);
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
	function getdatait(){
		$id = $this->uri->segment(4);
		if ($id == false ){
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM snin');
		}
		if(empty($id)) return '';
		$dbid = intval($id);

		$numero   = $this->datasis->dameval("SELECT numero FROM snin WHERE id=${dbid}");
		$dbnumero = $this->db->escape($numero);

		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itsnin');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid     = $this->jqdatagrid;
		$mSQL     = "SELECT * FROM itsnin WHERE numero=${dbnumero} ${orderby}";
		$response = $grid->getDataSimple($mSQL);

		$rs = $grid->jsonresult( $response);
		echo $rs;

	}

	//******************************************************************
	// Guarda la Informacion
	//
	function setDatait(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = '??????';
		$check  = 0;
	}

	//******************************************************************
	// DataEdit
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$usu  = $this->input->post('usu');

		$do = new DataObject('snin');
		$do->rel_one_to_many('itsnin', 'itsnin', 'numero');
		$do->pointer('scli' ,'scli.cliente=snin.cod_cli','scli.tipo AS sclitipo','left');
		$do->rel_pointer('itsnin','sinv','itsnin.codigo=sinv.codigo',
		'sinv.descrip AS sinvdescrip, 
		sinv.base1 AS sinvprecio1, 
		sinv.base2 AS sinvprecio2, 
		sinv.base3 AS sinvprecio3, 
		sinv.base4 AS sinvprecio4, 
		sinv.iva AS sinviva, 
		sinv.peso AS sinvpeso,
		sinv.tipo AS sinvtipo,
		sinv.pond AS sinvpond,
		sinv.ultimo AS sinvultimo,
		sinv.standard AS sinvstantard,
		sinv.dolar AS sinvdolar');

		$edit = new DataDetails('Solicitud e Productos', $do);
		$edit->on_save_redirect=false;
		$edit->set_rel_title('itsnin','Producto <#o#>');

		$edit->pre_process( 'insert','_pre_insert');
		$edit->pre_process( 'update','_pre_update');
		$edit->pre_process( 'delete','_pre_delete');
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'required';
		$edit->fecha->mode = 'autohide';
		$edit->fecha->calendar = false;
		$edit->fecha->size = 10;
		$edit->fecha->readonly  = true;

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode='autohide';
		$edit->numero->maxlength=8;
		$edit->numero->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when=array('show','modify');

		$edit->cliente = new inputField('Trabajador','cod_cli');
		$edit->cliente->size = 6;
		$edit->cliente->rule = 'required';

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->size = 25;
		$edit->nombre->type='inputhidden';
		$edit->nombre->maxlength=40;
		$edit->nombre->autocomplete=false;

		// Busca en nomina si tiene codigo de trabajador
		$usuario = $this->session->userdata('usuario');
		$dbusuario = $this->db->escape($usuario);
		$mSQL = '
		SELECT c.cliente, c.nombre FROM scli c 
		WHERE c.rifci = (SELECT a.cedula FROM usuario a WHERE us_codigo='.$dbusuario.')';
		$scli = $this->datasis->damereg($mSQL);
		if( count($scli) > 0  ){
			$edit->cliente->insertValue = $scli['cliente'];
			$edit->nombre->insertValue  = $scli['nombre'];
		}
		if( $usu==1 ){
			$edit->cliente->readonly  = true;
		}

		$edit->factura = new inputField('Factura', 'factura');
		$edit->factura->size = 10;
		$edit->factura->when=array('show');

		$edit->almacen = new  dropdownField ('Almac&eacute;n', 'almacen');
		$edit->almacen->rule = 'required|existecaub';
		$edit->almacen->style= 'width:100px;';
		$edit->almacen->option('','Seleccionar');
		$alma = $this->secu->getalmacen();
		if(empty($alma)){
			$alma = $this->datasis->traevalor('ALMACEN');
			$edit->almacen->options('SELECT TRIM(ubica) AS c, CONCAT(ubica,\' \',ubides) nombre FROM caub WHERE gasto<>"S" AND invfis="N" ORDER BY ubica');
		}else{
			$dbalma = $this->db->escape($alma);
			$edit->almacen->options("SELECT TRIM(ubica) AS c, CONCAT(ubica,' ',ubides) nombre FROM caub WHERE ubica=${dbalma} ORDER BY ubica");
			$edit->almacen->insertValue=$alma;
		}

		$edit->orden = new inputField('Orden', 'orden');
		$edit->orden->size = 10;

		$edit->observa       = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->cols = 50;
		$edit->observa->rows = 1;

		$edit->dir_cli = new inputField('Direcci&oacute;n','dir_cli');
		$edit->dir_cli->type='inputhidden';
		$edit->dir_cli->size = 37;

		//Para saber que precio se le va a dar al cliente
		$edit->sclitipo = new hiddenField('', 'sclitipo');
		$edit->sclitipo->db_name     = 'sclitipo';
		$edit->sclitipo->pointer     = true;
		$edit->sclitipo->insertValue = 1;

		//Campos para el detalle
		$edit->codigo = new inputField('C&oacute;digo <#o#>', 'codigo_<#i#>');
		$edit->codigo->size     = 8;
		$edit->codigo->db_name  = 'codigo';
		$edit->codigo->rel_id   = 'itsnin';
		$edit->codigo->rule     = 'required';
		$edit->codigo->style    = 'width:80%';

		$edit->lote = new inputField('Lote <#o#>', 'lote_<#i#>');
		$edit->lote->db_name  = 'lote';
		$edit->lote->css_class= 'inputnum';
		$edit->lote->rel_id   = 'itsnin';
		$edit->lote->maxlength= 5;
		$edit->lote->size     = 4;
		$edit->lote->autocomplete=false;
		$edit->lote->disable_paste=true;

		$edit->desca = new inputField('Descripci&oacute;n <#o#>', 'desca_<#i#>');
		$edit->desca->size=36;
		$edit->desca->db_name='desca';
		$edit->desca->maxlength=40;
		$edit->desca->readonly  = true;
		$edit->desca->rel_id='itsnin';
		$edit->desca->style ='width:98%';

		$edit->cana = new inputField('Cantidad <#o#>', 'cana_<#i#>');
		$edit->cana->db_name  = 'cana';
		$edit->cana->css_class= 'inputnum';
		$edit->cana->rel_id   = 'itsnin';
		$edit->cana->maxlength= 10;
		$edit->cana->size     = 6;
		$edit->cana->rule     = 'required|positive|callback_chcananeg[<#i#>]';
		$edit->cana->autocomplete=false;
		$edit->cana->onkeyup  ='importe(<#i#>)';
		$edit->cana->style    = 'width:98%';

		$edit->precio = new inputField('Precio <#o#>', 'precio_<#i#>');
		$edit->precio->db_name   = 'precio';
		$edit->precio->css_class = 'inputnum';
		$edit->precio->rel_id    = 'itsnin';
		$edit->precio->size      = 10;
		$edit->precio->rule      = 'required|positive|callback_chpreca[<#i#>]';
		$edit->precio->readonly  = true;
		$edit->precio->style    = 'width:98%';

		$edit->importe = new inputField('Importe <#o#>', 'importe_<#i#>');
		$edit->importe->db_name='importe';
		$edit->importe->size=10;
		$edit->importe->css_class='inputnum';
		$edit->importe->rel_id   ='itsnin';
		$edit->importe->style    ='width:98%';
		$edit->importe->type     ='inputhidden';

		for($i=1;$i<=4;$i++){
			$obj='precio'.$i;
			$edit->$obj = new hiddenField('Precio <#o#>', $obj.'_<#i#>');
			$edit->$obj->db_name   = 'sinv'.$obj;
			$edit->$obj->rel_id    = 'itsnin';
			$edit->$obj->pointer   = true;
		}

		$edit->itiva = new hiddenField('', 'itiva_<#i#>');
		$edit->itiva->db_name  = 'iva';
		$edit->itiva->rel_id   = 'itsnin';

		$edit->sinvpeso = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpeso->db_name   = 'sinvpeso';
		$edit->sinvpeso->rel_id    = 'itsnin';
		$edit->sinvpeso->pointer   = true;

		$edit->sinvtipo = new hiddenField('', 'sinvtipo_<#i#>');
		$edit->sinvtipo->db_name   = 'sinvtipo';
		$edit->sinvtipo->rel_id    = 'itsnin';
		$edit->sinvtipo->pointer   = true;

		$edit->sinvpond = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpond->db_name   = 'sinvpeso';
		$edit->sinvpond->rel_id    = 'itsnin';
		$edit->sinvpond->pointer   = true;

		$edit->sinvultimo = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvultimo->db_name   = 'sinvpeso';
		$edit->sinvultimo->rel_id    = 'itsnin';
		$edit->sinvultimo->pointer   = true;

		$edit->sinvstandard = new hiddenField('', 'sinvstandard_<#i#>');
		$edit->sinvstandard->db_name   = 'sinvstandard';
		$edit->sinvstandard->rel_id    = 'itsnin';
		$edit->sinvstandard->pointer   = true;

		$edit->sinvdolar = new hiddenField('', 'sinvdolar_<#i#>');
		$edit->sinvdolar->db_name   = 'sinvdolar';
		$edit->sinvdolar->rel_id    = 'itsnin';
		$edit->sinvdolar->pointer   = true;
		//fin de campos para detalle

		$edit->impuesto  = new hiddenField('Impuesto', 'impuesto');
		$edit->impuesto->size = 20;
		$edit->impuesto->css_class='inputnum';

		$edit->stotal  = new hiddenField('Sub.Total', 'stotal');
		$edit->stotal->size = 20;
		$edit->stotal->css_class='inputnum';

		$edit->gtotal  = new hiddenField('Total', 'gtotal');
		$edit->gtotal->size = 20;
		$edit->gtotal->css_class='inputnum';

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		if(!empty($this->_url)) $edit->_process_uri=$this->_url; //Necesario cuando se crea desde presupuesto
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
			$this->load->view('view_snin', $conten);
		}
	}

	//******************************************************************
	// Cierre de Nota de Entrega
	function cierrasnin($id){
		$id = intval($id);
		$rt = array('status'=>'B','msj'=>'');
		if($this->datasis->sidapuede('SNIN','MODIFICA%') || $this->datasis->sidapuede('SNIN','SNINMODI%')){
			if($id>0){
				$rowval = $this->datasis->damerow("SELECT TRIM(factura) AS factura, tipo FROM snin WHERE id=${id}");
				if(!empty($rowval)){
					if(empty($rowval['factura']) && $rowval['tipo']!='A' && $rowval['tipo']!='C'){
						$mSQL = "UPDATE snin SET tipo='C' WHERE id=${id}";
						$ban=$this->db->simple_query($mSQL);
						if($ban===false){
							memowrite($mSQL,'snin');
							$rt['msj'] = 'No se pudo cambiar';
						}else{
							$rt['status'] = 'A';
							$rt['msj'] = 'Cambio exitoso';
						}
					}
				}
			}
		}else{
			$rt['msj'] = 'Privilegios insuficientes.';
		}
		echo json_encode($rt);
	}

	//******************************************************************
	// Actualizar precios con el inventario
	function actualizar($ida){
		$ids = explode('-',$ida);
		$rt = array('status'=>'B','msj'=>'Id no encontrada '.$ida);
		foreach( $ids AS $id){
			$id = intval($id);
			if( $id > 0 ){
				$this->datasis->actuasnte($id);
				$rt['status'] = 'A';
				$rt['msj'] = 'Precios Cambiados';
			}
		}
		echo json_encode($rt);
	}

	//******************************************************************
	// Anexo a la Solicitud
	function tabla($id=0){
		$id = intval($id);
		if($id==0){
			$id = isset($_REQUEST['id'])  ? intval($_REQUEST['id']) : 0;
		}

		$salida = '';
		if($id>0){
			$rowval  = $this->datasis->damerow("SELECT a.cod_cli, a.factura, b.fecha, a.tipo FROM snin AS a LEFT JOIN sfac AS b ON a.factura=b.numero AND b.tipo_doc='F' WHERE a.id=${id} LIMIT 1");
			if(empty($rowval)){
				return '';
			}

			// Revisa si tiene la CxC y la quita
			if( $rowval['tipo'] == 'E'){
				$this->revisasmov($id);
			}

			if(!empty($rowval['fecha'])){
				$salida .= '<div style="text-align:center">Facturado el <b>'.dbdate_to_human($rowval['fecha']).'</b></div>';
			}

			$factura  = trim($rowval['factura']);
			$cliente  = trim($rowval['cod_cli']);
			$dbcliente= $this->db->escape($cliente);
			$dbfactura= $this->db->escape($factura);

			$mSQL  = "SELECT cod_cli, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos FROM smov WHERE cod_cli=${dbcliente} AND abonos<>monto AND tipo_doc<>'AB' ORDER BY fecha DESC";
			$query = $this->db->query($mSQL);
			$saldo = 0;
			if($query->num_rows() > 0){
				$salida .= '<table width=\'100%\' border=1>';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td colspan=\'3\'>Movimiento en Cuentas X Cobrar</td></tr>';
				$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Tp</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';

				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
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
	//
	function revisasmov($id){
		if (empty($id)) return true;
		$id = intval($id);
		$dbid = $this->db->escape($id);
		
		$espersonal = $this->datasis->dameval('SELECT count(*) FROM snin a JOIN pers b ON a.cod_cli=b.enlace WHERE a.id='.$dbid);
		$espersonal = $this->datasis->dameval('SELECT count(*) FROM snin a JOIN pers b ON a.cod_cli=b.enlace WHERE a.id='.$dbid);

		$snin = $this->datasis->damereg('SELECT * FROM snin WHERE id='.$id);
		$hay  = $this->datasis->dameval('SELECT count(*) FROM snte WHERE orden="'.$snin['numero'].'" AND cod_cli='.$this->db->escape($snin['cod_cli']));
		if ( $hay > 0){
			$this->db->query('UPDATE snin SET tipo="C" WHERE id='.$id);
		}
	}

	// 
	function sninfactura(){
		$factura = $this->uri->segment($this->uri->total_segments());
		$numero  = $this->uri->segment($this->uri->total_segments()-1);
		$dbnumero= $this->db->escape($numero);
		$cod_cli = $this->datasis->dameval("SELECT cod_cli FROM snin WHERE numero=${dbnumero}");
		$fecha   = $this->datasis->dameval("SELECT fecha   FROM snin WHERE numero=${dbnumero}");

		//revisa si elimina el nro
		if($factura == 0){
			$this->db->simple_query("UPDATE snin SET factura='', fechafac=0 WHERE numero='$numero'");
			logusu('snin',"Quita Nro. Factura ${numero}");
			echo 'Nro de Factura eliminado';
		}else{
			$dbcod_cli = $this->db->escape($cod_cli);
			$dbfactura = $this->db->escape($factura);
			$cfact = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE tipo_doc='F' AND numero=${dbfactura} AND cod_cli=${dbcod_cli}");
			$cfact = intval($cfact);
			if($cfact==1){
				$fechafac   = $this->datasis->dameval("SELECT fecha FROM sfac WHERE tipo_doc='F' AND numero=${dbfactura} AND cod_cli=${dbcod_cli}");
				$dbfechafac = $this->db->escape($fechafac);
				$this->db->simple_query("UPDATE snin SET factura=${dbfactura}, fechafac=${dbfechafac} WHERE numero=${dbnumero}");
				logusu('snin',"Cambia Nro. Factura ${numero} -> ${factura}");
				echo 'Nro de Factura Cambiado';
			}else{
				echo 'Esa Factura no corresponde';
			}
		}
	}

	function _pre_insert($do){
		$fecha   = $do->get('fecha');
		$vende   = $do->get('vende');
		$usuario = $do->get('usuario');
		$estampa = $do->get('estampa');
		$hora    = $do->get('hora');
		$codcli  = $do->get('cod_cli');

		$dbcodcli = $this->db->escape($codcli);
		$nombre   = $this->datasis->dameval("SELECT nombre FROM scli WHERE cliente=${dbcodcli}");
		$do->set('nombre',$nombre);

		$iva=$stotal=0;
		$cana=$do->count_rel('itsnin');
		for($i=0;$i<$cana;$i++){
			$codigo    = $this->db->escape($do->get_rel('itsnin','codigo',$i));
			$itcana    = $do->get_rel('itsnin','cana',$i);
			$itprecio  = $do->get_rel('itsnin','precio',$i);
			$itiva     = $do->get_rel('itsnin','iva',$i);
			$itimporte = $itprecio*$itcana;
			$iiva      = $itimporte*($itiva/100);

			$do->set_rel('itsnin','importe'  ,$itimporte,$i);
			$do->set_rel('itsnin','mostrado' ,$itimporte+$iiva,$i);

			$sinv = $this->datasis->damereg('SELECT pond, ultimo, standard, dolar, origen FROM sinv WHERE codigo='.$codigo);

			$do->set_rel('itsnin','pond',     $sinv['pond'],$i);
			$do->set_rel('itsnin','ultimo',   $sinv['ultimo'],$i);
			$do->set_rel('itsnin','standard', $sinv['standard'],$i);
			$do->set_rel('itsnin','dolar',    $sinv['dolar'],$i);

			$iva    += $iiva ;
			$stotal += $itimporte;

	
		}
		$gtotal = $stotal+$iva;


		$saldo = floatval($this->datasis->dameval("
			SELECT b.limite-coalesce(SUM(a.monto*IF(a.tipo_doc IN ('FC','ND','GI'),1,-1)),0) saldo  
			FROM smov a JOIN scli b ON a.cod_cli = b.cliente
			WHERE a.cod_cli=".$dbcodcli));

		if ($stotal>$saldo){
			$do->error_message_ar['pre_ins']='Limite de credito insuficiente Monto: '.nformat($stotal).' Saldo: '.nformat($saldo);
			return false;
		}

		$numero  = $this->datasis->fprox_numero('nsnin');
		$transac = $this->datasis->fprox_numero('ntransa');
		$do->set('tipo',     'E');
		$do->set('transac',  $transac);
		$do->set('stotal',   round($stotal,2));
		$do->set('gtotal',   round($gtotal,2));
		$do->set('impuesto', round($iva   ,2));
		$do->set('numero',   $numero);
		$do->set('estampa',  date('Y-m-d'));
		$do->set('hora',     date('h:i:s'));
		return true;
	}

	function _post_insert($do){
		$numero = $do->get('numero');
		logusu('snin',"Nota Pendiente ${numero} CREADA");
	}

	//Chequea si puede o no vender negativo
	function chcananeg($val,$i){
		$almacen = $this->input->post('almacen');
		if(empty($almacen)){
			$this->validation->set_message('chcananeg', 'Falta el almacen');
			return false;
		}

		$codigo   = $this->input->post('codigo_'.$i);
		$cana     = $this->input->post('cana_'.$i);
		$dbcodigo = $this->db->escape($codigo);
		$rowval   = $this->datasis->damerow("SELECT tipo, vnega, fracci, enlace, maxven, minven FROM sinv WHERE codigo=${dbcodigo}");
		$existen   = $this->datasis->dameval("SELECT existen FROM itsinv WHERE alma = '0001' AND codigo=${dbcodigo}");

		if(empty($rowval)){
			$this->validation->set_message('chcananeg', 'El art&iacute;culo '.htmlspecialchars($codigo).' no fue encontrado');
			return false;
		}

		if(!$this->datasis->sidapuede('SNINOTR','mpedido%')){
			if($cana > 2){
				$this->validation->set_message('chcananeg', 'No se puede pedir mas de dos del producto '.htmlspecialchars($codigo));
				return false;
			}
		}

		if($cana > $existen){
			$this->validation->set_message('chcananeg', 'No se puede pedir una cantidad superior a la existencia del producto '.htmlspecialchars($codigo). ' Existencia actual '.$existen);
			return false;
		}

		$maxven = floatval($rowval['maxven']);
		$minven = floatval($rowval['minven']);

		if($maxven>0 && $val>$maxven){
			$this->validation->set_message('chcananeg', 'No puede entregar mas de '.$maxven.' unidades del art&iacute;culo '.htmlspecialchars($codigo));
			return false;
		}

		if($minven>0 && $val<$minven){
			$this->validation->set_message('chcananeg', 'No puede entregar mmenos de '.$minven.' unidades del art&iacute;culo '.htmlspecialchars($codigo));
			return false;
		}

		return true;
	}

	function chpreca($preca,$ind){
		$codigo  = $this->input->post('codigo_'.$ind);
		$dbcodigo= $this->db->escape($codigo);
		return true;

		$row = $this->datasis->damerow('SELECT ultimo,ROUND(precio4*100/(100+iva),2) AS base4,ROUND(precio3*100/(100+iva),2) AS base3,ROUND(precio2*100/(100+iva),2) AS base2,ROUND(precio1*100/(100+iva),2) AS base1,premin FROM sinv WHERE codigo='.$dbcodigo);
		if(empty($row)){
			$this->validation->set_message('chpreca', 'El art&iacute;culo '.$codigo.' no existe');
			return false;
		}
		$precio4= 0;
		$costo  = floatval($row['ultimo']);

		if(preg_match('/^[1234]$/',$row['premin'])){
			$ind = 'base'.$row['premin'];
			$precio4 = floatval($row[$ind]);
		}else{
			$arr_prec= array(floatval($row['base4']), floatval($row['base3']), floatval($row['base2']), floatval($row['base1']));
			sort($arr_prec);
			$precio4 = round($arr_prec[0],2); //Ahora toma el menor de los precios
		}

		if($precio4<0) $precio4=0;

		if($preca-$precio4 > -0.01){
			return true;
		}else{
			$this->validation->set_message('chpreca', 'El art&iacute;culo "'.$codigo.'" debe tener un precio de al menos '.nformat($precio4));
			$regalar = $this->datasis->traevalor('REGALAR','Permite facturar mercancia por debajo del costo');
			if($costo>$preca && $regalar!='S' && $this->datasis->puede_proteo('sfacautoriza')){
				return false;
			}
			if($this->datasis->puede_proteo('sfacautoriza')){
				return true;
			}
			return false;
		}
	}

	function traeinfo(){
		echo 'hola';
	}

	function _pre_delete($do){
		$tipo     = $do->get('tipo');
		$transac  = $do->get('transac');
		$numero   = $do->get('numero');
		$fecha    = $do->get('fecha');
		$almacen  = $do->get('almacen');
		$cod_cli  = $do->get('cod_cli');
		$monto    = $do->get('gtotal');
		$factura  = trim($do->get('factura'));
		$dbtransac= $this->db->escape($transac);
		$dbnumero = $this->db->escape($numero);
		$dbalmacen= $this->db->escape($almacen);

		if($tipo=='C'){
			$do->error_message_ar['pre_del']='La solicitud esta cerrada, no se puede anular';
			return false;
		}

		if($tipo=='A'){
			$do->error_message_ar['pre_del']='La solicitud ya fue anulada';
			return false;
		}

		if($tipo=='E'){
			if(!empty($factura)){
				$dbfactura= $this->db->escape($factura);
				$mSQL = "SELECT COUNT(*) AS cana FROM sfac WHERE (factura=${dbfactura} OR maestra=${dbfactura}) AND tipo_doc='F'";
				$cana = intval($this->datasis->dameval($mSQL));
				if($cana>0){
					$do->error_message_ar['pre_del']='No puede anular la solicitud ya que esta entregada.';
					return false;
				}
			}
			$abonos = $this->datasis->dameval('SELECT abonos FROM smov WHERE transac='.$dbtransac);
			if($abonos > 0){
				$do->error_message_ar['pre_del']='La nota de debito relacionada a esta nota esta abonada, debe primero reversar el pago.';
				return false;
			}

			$mSQL='UPDATE sinv
			JOIN itsnin ON sinv.codigo=itsnin.codigo
			SET sinv.existen=sinv.existen+itsnin.cana
			WHERE itsnin.numero='.$dbnumero;
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'snin'); }

			$mSQL='UPDATE itsinv
			JOIN itsnin ON itsinv.codigo=itsnin.codigo
			SET itsinv.existen=itsinv.existen+itsnin.cana
			WHERE itsnin.numero='.$dbnumero.' AND itsinv.alma='.$dbalmacen;
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'snin'); }

			$mSQL ="UPDATE snin SET tipo='A' WHERE numero = ${dbnumero}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'snin'); }

			//Borra movimiento en smov si lo hay
			$this->db->query('DELETE FROM smov WHERE transac='.$dbtransac);

			$totalcana=0;
			$cana=$do->count_rel('itsnin');
			for($i=0;$i<$cana;$i++){
				$totalcana = $do->get_rel('itsnin','cana',$i);
			}

			logusu('snin',"Nota de entrega ${numero} ANULADA, Fecha: ${fecha}, Cliente: ${cod_cli}, Almacen: ${almacen}, Monto: ${monto}, Transac: ${transac}, Articulos: ${totalcana}, Renglones: ${cana}");

			$do->error_message_ar['pre_del']='La solicitud fue anulada';
			return false;
		}

		$do->error_message_ar['pre_del']='Accion no valida';
		return false;
	}

	function _pre_update($do){
		$tipo = $do->get('tipo');
		if($tipo=='A'){
			$do->error_message_ar['pre_del']='La solicitud ya fue anulada';
			return false;
		}
		if($tipo=='C'){
			$do->error_message_ar['pre_del']='La solicitud ya fue cerrada';
			return false;
		}
		//$do->error_message_ar['pre_upd']='No se puede cambiar una solicitud';
		return true;
	}

	function _post_update($do){
		$numero = $do->get('numero');
		logusu('spre',"Presupuesto ${numero} modificado");
	}

	function _post_delete($do){
		$codigo=$do->get('numero');
		logusu('snin',"Solicitud ${codigo} ELIMINADA");
	}

	function sclibu(){
		$numero = $this->uri->segment(4);
		$id = $this->datasis->dameval("SELECT b.id FROM snin a JOIN scli b ON a.cod_cli=b.cliente WHERE numero='$numero'");
		redirect('ventas/scli/dataedit/show/'.$id);
	}

	function sfacprint($factura){
		$dbnumero=$this->db->escape($factura);
		$mSQL='SELECT a.id FROM sfac AS a WHERE a.tipo_doc="F" AND a.numero='.$dbnumero;
		$sfac_id=$this->datasis->dameval($mSQL);
		if(!empty($sfac_id)){
			redirect('ventas/sfac/dataprint/modify/'.$sfac_id);
		}else{
			echo 'Entrega no encontrada';
		}
	}

	//******************************************************************
	// Crea una Nota de entrega desde un presupuesto
	//
	function creafromspre($numero, $status=null){
		$this->_url= $this->url.'dataedit/insert';

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.totals','a.iva','a.totalg', 'a.observa');
		$this->db->select($sel);
		$this->db->from('spre AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			$row = $query->row();
			$_POST=array(
				'btn_submit' => 'Guardar',
				'almacen'    => $this->secu->getalmacen(),
				'cod_cli'    => $row->cod_cli,
				'nombre'     => rtrim($row->nombre),
				'dir_cli'    => rtrim($row->direc),
				'factura'    => '',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'stotal'     => $row->totals,
				'impuesto'   => $row->iva,
				'gtotal'     => $row->totalg,
				'observa'    => $row->observa,
				'orden'      => '',
				'peso'       => 0,
				'vende'      => $this->secu->getvendedor(),
				'sclitipo'   => $row->tipo
			);

			$itsel=array('a.codigo','b.descrip AS desca','a.cana','a.preca','a.importe AS tota','b.iva',
			'b.precio1','b.precio2','b.precio3','b.precio4','b.tipo','b.peso');
			$this->db->select($itsel);
			$this->db->from('itspre AS a');
			$this->db->join('sinv AS b','b.codigo=a.codigo');
			$this->db->where('a.numero',$numero);
			$this->db->where('a.cana >','0');
			$qquery = $this->db->get();
			$i=0;
			foreach ($qquery->result() as $itrow){
				$_POST["codigo_${i}"]   = rtrim($itrow->codigo);
				$_POST["desca_${i}"]    = rtrim($itrow->desca);
				$_POST["cana_${i}"]     = $itrow->cana;
				$_POST["precio_${i}"]   = $itrow->preca;
				$_POST["importe_${i}"]  = $itrow->tota;
				$_POST["precio1_${i}"]  = $itrow->precio1;
				$_POST["precio2_${i}"]  = $itrow->precio2;
				$_POST["precio3_${i}"]  = $itrow->precio3;
				$_POST["precio4_${i}"]  = $itrow->precio4;
				$_POST["itiva_${i}"]    = $itrow->iva;
				$_POST["sinvpeso_${i}"] = $itrow->peso;
				$_POST["sinvtipo_${i}"] = $itrow->tipo;
				$i++;
			}
			ob_start();
				$this->dataedit();
				$rt = ob_get_contents();
			@ob_end_clean();
			$id=0;
			$getdata=json_decode($rt,true);
			echo $rt;
		}else{
			echo 'Orden no existe';
		}
	}

	//******************************************************************
	// Crea una Nota de entrega desde un pedido
	//
	function creafrompfac($numero, $status=null){
		$this->_url= $this->url.'dataedit/insert';

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.totals','a.iva','a.totalg', 'a.observa');
		$this->db->select($sel);
		$this->db->from('pfac AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();

		if($query->num_rows() > 0){  //&& $status=='insert'){
			$row = $query->row();
			$_POST=array(
				'btn_submit' => 'Guardar',
				'almacen'    => $this->secu->getalmacen(),
				'cod_cli'    => $row->cod_cli,
				'nombre'     => rtrim($row->nombre),
				'dir_cli'    => rtrim($row->direc),
				'factura'    => '',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'stotal'     => $row->totals,
				'impuesto'   => $row->iva,
				'gtotal'     => $row->totalg,
				'observa'    => $row->observa,
				'orden'      => '',
				'peso'       => 0,
				'vende'      => $this->secu->getvendedor(),
				'sclitipo'   => $row->tipo
			);

			$itsel=array('a.codigoa codigo','b.descrip AS desca','a.cana','a.preca','a.tota AS tota','b.iva',
			'b.precio1','b.precio2','b.precio3','b.precio4','b.tipo','b.peso');
			$this->db->select($itsel);
			$this->db->from('itpfac AS a');
			$this->db->join('sinv AS b','b.codigo=a.codigoa');
			$this->db->where('a.numa',$numero);
			$this->db->where('a.cana >','0');
			$qquery = $this->db->get();
			$i=0;
			foreach ($qquery->result() as $itrow){
				$_POST["codigo_${i}"]   = rtrim($itrow->codigo);
				$_POST["desca_${i}"]    = rtrim($itrow->desca);
				$_POST["cana_${i}"]     = $itrow->cana;
				$_POST["precio_${i}"]   = $itrow->preca;
				$_POST["importe_${i}"]  = $itrow->tota;
				$_POST["precio1_${i}"]  = $itrow->precio1;
				$_POST["precio2_${i}"]  = $itrow->precio2;
				$_POST["precio3_${i}"]  = $itrow->precio3;
				$_POST["precio4_${i}"]  = $itrow->precio4;
				$_POST["itiva_${i}"]    = $itrow->iva;
				$_POST["sinvpeso_${i}"] = $itrow->peso;
				$_POST["sinvtipo_${i}"] = $itrow->tipo;
				$i++;
			}
			ob_start();
				$this->dataedit();
				$rt = ob_get_contents();
			@ob_end_clean();
			$id=0;
			$getdata=json_decode($rt,true);
			echo $rt;

		}else{
			echo 'Pedido no existe'.$numero;
		}
	}


	//******************************************************************
	//  BUSCA LOS CLIENTES
	function buscascli(){
		$comodin = $this->datasis->traevalor('COMODIN');
		$mid     = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}

		$qmid = $this->db->escape($mid);
		$qdb  = $this->db->escape('%'.$mid.'%');

		$wactivo  = ' AND a.tipo<>0';
		$wactivo .= ' AND a.grupo>"090" ';

		$sale = '[]';
		//$data = array();
		if($mid !== false){
			$retArray = $retorno = array();
			$sel ='
				a.id, TRIM(a.nombre) AS nombre, TRIM(a.rifci) AS rifci, a.cliente, a.tipo,
				CONCAT(TRIM(COALESCE(a.dire11,""))," ",COALESCE(a.dire12,"")) AS direc, CONCAT(TRIM(a.telefono)," ",
				a.telefon2) telefono, a.mmargen, a.ciudad1, b.entidad estado, a.vendedor, a.observa,
				a.grupo, a.contacto, "" empleado,a.tiva, a.formap';

			//Mira si existe el codigo
			$mSQL="
			SELECT ${sel}
			FROM scli a
			LEFT JOIN estado b ON a.estado=b.codigo
			WHERE a.cliente=${qmid} ${wactivo}";

			// DEBE SER ACTIVO
			$query = $this->db->query($mSQL);
			if ($query->num_rows() == 1){
				$row = $query->row_array();
				$retArray['value']   = $row['cliente'];
				$retArray['label']   = $row['rifci'].' '.$this->en_utf8(trim($row['nombre'])).' Edo.'.$this->en_utf8($row['estado']);
				$retArray['rifci']   = $row['rifci'];
				$retArray['nombre']  = $this->en_utf8($row['nombre']);
				$retArray['cod_cli'] = $row['cliente'];
				$retArray['tipo']    = $row['tipo'];
				$retArray['telef']   = $this->en_utf8($row['telefono']);
				$retArray['direc']   = $this->en_utf8($row['direc']);
				$retArray['desc']    = floatval($row['mmargen']);
				$retArray['telefono']= $this->en_utf8($row['telefono']);
				$retArray['ciudad']  = $this->en_utf8($row['ciudad1']);
				$retArray['estado']  = $this->en_utf8($row['estado']);
				$retArray['vendedor']= $row['vendedor'];
				$retArray['observa'] = $this->en_utf8($row['observa']);
				$retArray['contacto']= $this->en_utf8($row['contacto']);
				$retArray['grupo']   = $row['grupo'];
				$retArray['empleado']= $row['empleado'];
				$retArray['tiva']    = trim($row['tiva']);
				$retArray['dias']    = $row['formap'];
				$retArray['id']      = $row['id'];
				array_push($retorno, $retArray);
				$ww=" AND cliente<>${qmid}";
			}else{
				$ww='';
			}

			$mSQL="
			SELECT ${sel}
			FROM scli a
			LEFT JOIN estado b ON a.estado=b.codigo
			WHERE (a.cliente LIKE ${qdb} OR a.rifci LIKE ${qdb} OR a.nombre LIKE ${qdb}) ${wactivo} ${ww}
			ORDER BY a.nombre LIMIT 50";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['cliente'];
					$retArray['label']   = $row['rifci'].' '.$this->datasis->en_utf8(trim($row['nombre'])).' Edo.'.$this->datasis->en_utf8($row['estado']);
					$retArray['rifci']   = $row['rifci'];
					$retArray['nombre']  = $this->datasis->en_utf8($row['nombre']);
					$retArray['cod_cli'] = $row['cliente'];
					$retArray['tipo']    = $row['tipo'];
					$retArray['telef']   = $this->datasis->en_utf8($row['telefono']);
					$retArray['direc']   = $this->datasis->en_utf8($row['direc']);
					$retArray['desc']    = floatval($row['mmargen']);
					$retArray['telefono']= $this->datasis->en_utf8($row['telefono']);
					$retArray['ciudad']  = $this->datasis->en_utf8($row['ciudad1']);
					$retArray['estado']  = $this->datasis->en_utf8($row['estado']);
					$retArray['vendedor']= $row['vendedor'];
					$retArray['observa'] = $this->datasis->en_utf8($row['observa']);
					$retArray['contacto']= $this->datasis->en_utf8($row['contacto']);
					$retArray['grupo']   = $row['grupo'];
					$retArray['empleado']= $row['empleado'];
					$retArray['tiva']    = $row['tiva'];
					$retArray['dias']    = $row['formap'];
					$retArray['id']      = $row['id'];
					array_push($retorno, $retArray);
				}
			}
			if(count($retorno)>0)
				$sale = json_encode($retorno);
		}
		echo $sale;
		return true;
	}


	function instalar(){
		if(!$this->db->table_exists('snin')){
			$mSQL="
			CREATE TABLE snin (
				numero   VARCHAR(8) NOT NULL DEFAULT '',
				fecha    DATE NULL DEFAULT NULL,
				prepara  VARCHAR(1) NULL DEFAULT 'N' COLLATE 'utf8_general_ci',
				vende    VARCHAR(5) NULL DEFAULT NULL,
				factura  VARCHAR(8) NULL DEFAULT NULL,
				cod_cli  VARCHAR(5) NULL DEFAULT NULL,
				almacen  VARCHAR(4) NULL DEFAULT NULL,
				nombre   VARCHAR(40) NULL DEFAULT NULL,
				dir_cli  VARCHAR(40) NULL DEFAULT NULL,
				dir_cl1  VARCHAR(40) NULL DEFAULT NULL,
				orden    VARCHAR(12) NULL DEFAULT NULL,
				observa  TINYTEXT NULL DEFAULT NULL,
				stotal   DECIMAL(12,2) NULL DEFAULT NULL,
				impuesto DECIMAL(12,2) NULL DEFAULT NULL,
				gtotal   DECIMAL(12,2) NULL DEFAULT NULL,
				cajero   VARCHAR(5) NULL DEFAULT NULL,
				fprepa   DATETIME NULL DEFAULT NULL,
				tipo     CHAR(1) NULL DEFAULT NULL,
				peso     DECIMAL(15,3) NULL DEFAULT NULL,
				transac  INT(11) NULL DEFAULT NULL,
				estampa  DATE NULL DEFAULT NULL,
				usuario  VARCHAR(20) NULL DEFAULT NULL,
				hora     VARCHAR(8) NULL DEFAULT NULL,
				id       INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX numero (`numero`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('itsnin')){
			$mSQL="
			CREATE TABLE itsnin (
				numero    VARCHAR(8)    NULL DEFAULT NULL,
				codigo    VARCHAR(15)   NULL DEFAULT NULL,
				desca     VARCHAR(28)   NULL DEFAULT NULL,
				cana      INT(5)        NULL DEFAULT NULL,
				precio    DECIMAL(12,2) NULL DEFAULT NULL,
				importe   DECIMAL(12,2) NULL DEFAULT NULL,
				iva       DECIMAL(6,2)  NULL DEFAULT NULL,
				tipo      CHAR(1)       NULL DEFAULT NULL,
				mostrado  DECIMAL(12,2) NULL DEFAULT NULL,
				lote      VARCHAR(12)   NULL DEFAULT '',
				pond      DECIMAL(17,2) NULL DEFAULT '0',
				ultimo    DECIMAL(17,2) NULL DEFAULT '0',
				standard  DECIMAL(17,2) NULL DEFAULT '0',
				dolar     DECIMAL(17,4) NULL DEFAULT '0',
				id        INT(11)   NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX numero (numero)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		$campos2 = $this->db->list_fields('snin');
		if(!in_array('prepara',       $campos2)) $this->db->query("ALTER TABLE snin ADD COLUMN `prepara` VARCHAR(1) NULL DEFAULT 'N' COMMENT 'Estatus de Preparacion'");
		if(!in_array('fprepa',      $campos2)) $this->db->query("ALTER TABLE snin ADD COLUMN fprepa	    DATETIME   NULL DEFAULT NULL  COMMENT 'Fecha de Preparacion'");

		$campos = $this->db->list_fields('smov');
		if(!in_array('orden',       $campos)) $this->db->query("ALTER TABLE smov ADD COLUMN orden	    VARCHAR(12) NULL DEFAULT NULL  COMMENT 'Numero de orden'");


	}
}
