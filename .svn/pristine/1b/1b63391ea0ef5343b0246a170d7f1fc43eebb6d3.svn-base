<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
//Ordenes de entrega
class Snte extends Controller {
	var $mModulo='SNTE';
	var $titp='Orden de Entrega/Consumo';
	var $tits='Orden de Entrega/Consumo';
	var $url ='ventas/snte/';
	var $_url='';

	var	$sntend    = 'S';
	var	$snteem    = 'S';
	var	$sntedolar = 'S'; 
	var $smovnean  = 'S';
	var	$snteorden = 'S';
	
	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SNTE', $ventana=0 );
		$this->vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
		if(empty($this->vnega)) $this->vnega='N';

		$this->sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las ordenes de entrega');
		$this->snteem = $this->datasis->traevalor('SNTENDEM','Crea la cuenta por cobrar solo a empleados a costo');
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 900, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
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
		$grid->wbotonadd(array('id'=>'imprimir' ,'img'=>'assets/default/images/print.png','alt' => 'Reimprimir', 'tema'=>'anexos', 'label'=>'Reimprimir Orden'));

		$sidaincluir = $this->datasis->sidapuede('SFAC','INCLUIR%');
		if($sidaincluir){
			$grid->wbotonadd(array('id'=>'bffact', 'img'=>'images/RedoGreen.png', 'alt' => 'Facturar' , 'label'=>'Facturar'));
			$grid->wbotonadd(array('id'=>'bccont', 'img'=>'images/cliente.jpg',  'alt' => 'Cambiar Cliente', 'tema'=>'anexos', 'label'=>'Cambiar Cliente'));
		}

		if($this->datasis->sidapuede('SNTE','MODIFICA%') || $this->datasis->sidapuede('SNTE','SNTEMODI%')){
			//$grid->wbotonadd(array('id'=>'bcerrar', 'img'=>'images/circulorojo.png', 'alt' => 'Cerrar' , 'label'=>'Cerrar Orden'));
		}
		$grid->wbotonadd(array('id'=>'bactual', 'img'=>'images/aprecios.gif', 'alt' => 'Actualizar Precios', 'tema'=>'anexos', 'label'=>'Actualizar Precios'));
		$grid->wbotonadd(array('id'=>'bdevolu', 'img'=>'images/regresar.jpg', 'alt' => 'Devolver NE',   'label'=>'Devolver', 'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'bcargar', 'img'=>'images/engrana.png',  'alt' => 'Cargar de Excel', 'label'=>'Cargar de Excel'));

		$WestPanel = $grid->deploywestp();
		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );
		
		$tasa = $this->datasis->tasafechaeu();
		$adic = array(
			array('id'=>'ffact' , 'title'=>'Convertir en factura'),
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro/ Tasa $ '.nformat($tasa).''),
			array('id'=>'fborra', 'title'=>'Eliminar registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar registro'),
			array('id'=>'scliexp', 'title'=>'Ficha de Cliente' )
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
		$param['listados']     = $this->datasis->listados('SNTE', 'JQ');
		$param['otros']        = $this->datasis->otros('SNTE', 'JQ');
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
		$bodyscript ='<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Transacci&oacute;n invalida</h1>");
			}
		};';


		// Muestra factura
		$bodyscript .= '
		function fconsulta(sfacid){
			window.open(\''.site_url('ventas/sfac/dataedit/show').'/\'+sfacid, \'_blank\', \'width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		}';


		// Muestra Edo de Cuenta Hotel
		$bodyscript .= '
		function impriedo(localiza){
			window.open("'.site_url('reportes/ver/HCONEDO').'/"+localiza, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
		}';

		$bodyscript .= '
		function snteadd(){
			$.post("'.site_url($this->url.'tasaactual').'", function(data){
				var json = JSON.parse(data);
				if (json.tasa == 0 && json.dolar == "S"){
					alert("No existe ninguna tasa registrada en moneda USD, Por favor registre una tasa en moneda USD en el modulo de monedas");
				}else{
					$.post("'.site_url($this->url.'dataedit/create').'",
					function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("open");
						$("#cod_cli").focus();
					})
				}
			})
		};';

		$bodyscript .= '
		function snteedit(){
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
		function snteshow(){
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
		function sntedel(){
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
		function bloqueo(total = true){
			if (total){ 
				$(\'a[onclick^="del_sitems"]\').hide();
				$(\'input[id^="cana_"]\').attr("readonly","readonly");
			}
			$("#addlink").hide();
			$(\'input[id^="codigoa_"]\').attr("readonly","readonly");
		};';

		$bodyscript .= '
		function actbotones(){
			var cana=0;
			var factstring = "";
			s = $("#newapi'.$grid0.'").getGridParam(\'selarrrow\');
			$("#bcerrar").hide();
			$("#imprimir").show();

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
					$("#imprimir").show();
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
			$("#imprimir").show();
		';

		$bodyscript .= '
		$("#bcerrar").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(id.length>0){
				$.post("'.site_url($this->url.'cierrasnte/').'/"+id,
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
				$.prompt("<h1>Por favor Seleccione una orden de entrega</h1>");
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
				$.prompt("<h1>Por favor Seleccione una orden de entrega</h1>");
			}

		});';


		// Cambia cliente de ordenes de entrega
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
						$.prompt("<h1>La orden de entrega "+ret.numero+" ya esta facturada</h1>");
						return false;
					}
					if(cod_cli!=ret.cod_cli){
						$.prompt("<h1>La orden de entrega seleccionadas no son de un mismo cliente</h1>");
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
									url:  "'.site_url('ajax/buscascli').'",
									type: "POST",dataType: "json",
									data: {"q":req.term, "solo":"T"},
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
				$.prompt("<h1>Por favor Seleccione una orden de entrega</h1>");
			}

		});';

		$bodyscript .= '
		$("#bdevolu").click( function() {
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").getRowData(id);
				if(ret.numero.substr(0,1)=="_"){
					alert("Debe seleccionar una NE.");
					return false;
				}
				if(ret.tipo_doc!="NE"){
					alert("Debe seleccionar una NE.");
					return false;
				}
				$.post("'.site_url($this->url.'dataedit').'"+"/N/create", function(data){
					$("#fimpser").html("");
					$("#fedita").dialog({ title:"Agregar Devolucion Fecha '.date('d/m/Y').'" });
					$("#fedita").html(data);
					$("#fedita").dialog("open");
					$("#notae").val(ret.numero);
					$("#tipo_doc").val("NR");
					itdevolver(ret.numero);
				});
			}
		});';

		$bodyscript .= '
		$("#bffact").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(id.length>0){
				var i = 0;
				var ret;
				var cod_cli = null;
				var proced;
				for(i = 0; i < id.length; ++i){
					ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id[i]);
					if(cod_cli==null) cod_cli=ret.cod_cli;
					if(ret.factura != null && ret.factura != false){
						$.prompt("<h1>La orden de entrega "+ret.numero+" ya esta facturada</h1>");
						return false;
					} else if ( ret.tipo_doc == "NR"){
						$.prompt("<h1>Las ordeness de recepcion "+ret.numero+" no se facturan</h1>");
						return false;
					}
					if(cod_cli!=ret.cod_cli){
						$.prompt("<h1>La orden de entrega seleccionadas no son de un mismo cliente</h1>");
						return false;
					}
				}
				if(id.length==1){
					proced = "'.site_url('ventas/sfac/creafromsnte/N').'/"+id[0]+"/create";
					blq = false;
				} else {
					proced = "'.site_url('ventas/sfac/creafromsntes/N').'/"+id.join("-")+"/create";
					blq = true;
				}
				$.post(proced,
				function(data){
					$("#ffact").html(data);
					$("#ffact").dialog( "open" );
					bloqueo(blq);
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una orden de entrega</h1>");
			}
		});';


		// Cargar de Excel
		$bodyscript .= '
		$("#bcargar").click( function(){
			window.open(\''.site_url('ventas/snte/cargar').'\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';

		$ccana = $this->datasis->dameval('SELECT (LENGTH(COALESCE(txt,""))) AS v FROM formatos WHERE nombre="SNTE"');
		$ccana = intval($ccana);

		// Impresion
		$forma = $this->datasis->dameval("SELECT proteo FROM formatos WHERE nombre='SNTE'");
		$tiene = preg_match('/\/\*\-(?<forma>(.*\n)*)\-\*\//', $forma, $susform);

		if($tiene > 0){
			$bodyscript .= '
			$("#imprimir").click( function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					var url = "'.site_url('formatos/ver/SNTE').'";
					'.$susform['forma'].'
				}else{
					$.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");
				}
			});';
		}else{
/*
if(ret.factura != null && ret.factura != false){
	btns={ "Con precios": "N","Sin precios":"S", "Factura": "F", "Cancelar":"C" };
	}else{
	btns={ "Con precios": "N","Sin precios":"S", "Cancelar":"C"};
}
*/
			$bodyscript .='
			$("#imprimir").click( function(){
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					var btns= { };
					if(ret.factura != null && ret.factura != false){
						btns={ "Orden de Entrega":"S", "Factura": "F", "Cancelar":"C" };
					}else{
						btns={ "Orden de Entrega":"S", "Cancelar":"C"};
					}
					$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>",{
						buttons: btns,
						submit: function(e,v,m,f){
							if (typeof f.ctexto !== \'undefined\'){
								datapos = f.ctexto;
							}else{
								datapos = "N";
							}
							if(v=="F"){
								window.open(\''.site_url($this->url.'sfacprint').'/\'+ret.factura, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
							}else if(v=="S"){
								if(datapos=="N"){
									window.open(\''.site_url('formatos/ver/SNTE').'/\'+id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
								}else{
									window.open(\''.site_url('formatos/descargartxt/SNTE').'/\'+id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
								}
							}else{
								if (typeof f.dtexto !== \'undefined\'){
									if(datapos=="N"){
										window.open(\''.site_url('formatos/ver/SNTE').'/\'+id+"/D"+"/", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
									}else{
										window.open(\''.site_url('formatos/descargartxt/SNTE').'/\'+id+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
									}
								}else{
									if(datapos=="N"){
										window.open(\''.site_url('formatos/ver/SNTE').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
									}else{
										window.open(\''.site_url('formatos/descargartxt/SNTE').'/\'+id+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
									}
								}
							}
						}
					});
				}else{
					$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
				}
			});';
		}

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 550, width: 800, modal: true, closeOnEscape: false,
			buttons: {
				"Guardar": function() {
				if($("#scliexp").dialog( "isOpen" )===true) {
					$("#scliexp").dialog("close");
				}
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/SNTE').'/\'+res.id+\'/id\'').';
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
				if($("#scliexp").dialog( "isOpen" )===true) {
					$("#scliexp").dialog("close");
				}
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
										if ( json.manual == "N" ) {
											$( "#ffact" ).dialog( "close" );
											$("#newapi'.$grid0.'").trigger("reloadGrid");
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
											return true;
										}else{
											$.post("'.site_url($this->url.'dataedit/S/create').'",
											function(data){
												$("#ffact").html(data);
											})
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
											return true;
										}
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

		$bodyscript .= '
		$("#scliexp").dialog({
			autoOpen:false, modal:true, width:500, height:350,
			buttons: {
				"Guardar": function(){
					var murl = $("#sclidialog").attr("action");
					$.ajax({
						type: "POST", dataType: "json", async: false,
						url: murl,
						data: $("#sclidialog").serialize(),
						success: function(r,s,x){
							if(r.status=="B"){
								$("#sclidialog").find(".alert").html(r.mensaje);
							}else{
								$("#scliexp").dialog( "close" );
								$("#cod_cli").val(r.data.cliente);
								$("#sclitipo").val(r.data.tipo);
								$("#nombre_val").text(r.data.nombre);
								$("#rifci_val").text(r.data.rifci);
								$("#dir_cli_val").text(r.data.direc);
								return true;
							}
						}
					});
				},
				"Cancelar": function(){
					$("#scliexp").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#scliexp").html("");
			}
		});';


		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	//Verifica si la orden esta abonada
	//
	function cxc_abona($id){
		if($this->smovnean<>'S'){
			$dbnumero = $this->datasis->dameval("SELECT numero FROM snte WHERE id=${id}");
			$mSQL     = $this->datasis->dameval("SELECT count(*) FROM smov WHERE num_ref=${dbnumero} AND abonos>0");
			if(empty($mSQL)){
				$cxc = 'N';
			}else{
				$cxc = 'S';
			}
		}else{
			$cxc = 'N';
		}
		$data  = array();
		$data['cxc'] = $cxc;
		echo json_encode($data);
	}
	
	//******************************************************************
	//Devuelve tasa actual
	//
	function tasaactual(){
		$data=array();
		if($this->sntedolar=='S'){
			$tasa = $this->datasis->tasafechaeu();
			$data['tasa']  = $tasa;
			$data['dolar'] = 'S';
		}else{
			$data['tasa']  = 0;
			$data['dolar'] = 'N';
		}
		echo json_encode($data);
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('tipo_doc');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 1 }'
		));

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
		
		$grid->addField('orden');
		$grid->label('Orden');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('vende');
		$grid->label('Vende');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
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

		$grid->addField('gtotald');
		$grid->label('Divisa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 4 }'
		));
			
		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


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



		$grid->addField('zonares');
		$grid->label('Zona');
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


		$grid->addField('localiza');
		$grid->label('Localizador');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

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
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setEdit(false);
		$grid->setAdd(   $this->datasis->sidapuede('SNTE','INCLUIR%' ));
		$grid->setDelete($this->datasis->sidapuede('SNTE','BORR_REG%'));
		$grid->setSearch($this->datasis->sidapuede('SNTE','BUSQUEDA%'));

		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		$grid->setBarOptions('addfunc: snteadd, editfunc: snteedit, delfunc: sntedel, viewfunc: snteshow');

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
	// Revisa en smov
	function revisasmov($id){
		if (empty($id)) return true;
		$id   = intval($id);
		$dbid = $this->db->escape($id);

		$snte = $this->datasis->damereg('SELECT * FROM snte WHERE id='.$dbid);
		if (empty($snte)) return true;
		// Revisa si esta
		$mSQL = '
			SELECT count(*) hay 
			FROM snte a 
			JOIN smov b ON a.transac=b.transac 
			WHERE a.id = '.$dbid;
		$esta  = $this->datasis->dameval($mSQL);
		if ( $esta > 0 ) {
			if ($snte['tipo'] == 'A'){
				$this->db->query('DELETE FROM snte WHERE transac="'.$snte['transac'].'"');
			}
			return true;
		}

		if ($snte['tipo'] == 'A') return true;

		$mSQL = 'SELECT tipo_doc FROM snte WHERE id='.$dbid;
		$esta = $this->datasis->dameval($mSQL);
		if ( empty($esta) ) {
			$mSQL = 'UPDATE snte SET tipo_doc="NE" WHERE tipo_doc="" OR tipo_doc IS NULL ';
			$this->db->query($mSQL);
		}
		// Si tiene habilitado empleados
		if( $this->snteem == 'S' ) $this->sntend = 'S';
		if( $this->sntend == 'S' ){
			$espersonal = $this->datasis->dameval('SELECT count(*) FROM snte a JOIN pers b ON a.cod_cli=b.enlace WHERE a.id='.$dbid);
			$mnumnd     = 'I'.$this->datasis->fprox_numero('ndint',-1);
			if ( $espersonal == 1 ){  //Es empleado
				$mSQL = '
				INSERT IGNORE INTO smov (cod_cli, nombre, tipo_doc, fecha, impuesto, abonos, vence, tipo_ref, num_ref, estampa, hora, transac, usuario, codigo, descrip, nroriva, emiriva, numero, observa1, monto )
				SELECT b.cod_cli, b.nombre, "ND" tipo_doc, fecha, b.monto, 0 impuesto, 0 abonos, vence, "NE" tipo_ref, b.numero num_ref, b.estampa, b.hora, b.transac, b.usuario, "NOCON" codigo, "NOTA DE CONTABILIDAD" descrip, 
					   "" nroriva, "" emiriva, "'.$mnumnd.'" numero, "ENTREGA A PERSONAL" observa1, SUM(IF(a.precio>a.ultimo AND a.ultimo>0,a.ultimo, a.precio)*a.cana) monto
				FROM itsnte a
				JOIN snte   b ON a.numero = b.numero
				JOIN pers   c ON c.enlace = b.cod_cli
				WHERE a.ultimo > 0 AND b.tipo <> "A" AND b.id ='.$dbid;
				$this->db->query($mSQL);
			} else {
				if( $snte['cxc'] == 'S' && $snte['tipo_doc'] == 'NE' ){
					$data = [];
					//
					// Guarda orden en smov
					//
					$data['cod_cli']    = $snte['cod_cli'];
					$data['nombre']     = $snte['nombre'];
					$data['tipo_doc']   = 'ND';
					$data['fecha']      = $snte['fecha'];

					// Montos Bs
					$data['monto']      = $snte['stotal'];
					$data['impuesto']   = 0; //$snte['impuesto'];
					$data['abonos']     = 0;
					// Montos $
					$data['montod']     = $snte['stotald'];
					$data['impuestod']  = 0; //$snte['impuestod'];
					$data['abonosd']    = 0;
					
					$data['vence']      = $snte['fecha'];
					$data['tipo_ref']   = 'NE';
					$data['num_ref']    = $snte['numero'];
					$data['estampa']    = $snte['estampa'];
					$data['hora']       = $snte['hora'];
					$data['transac']    = $snte['transac'];
					$data['usuario']    = $snte['usuario'];
					$data['codigo']     = 'NOCON';
					$data['descrip']    = 'NOTA DE CONTABILIDAD';
					$data['nroriva']    = '';
					$data['emiriva']    = '';
					$data['orden']      = $snte['orden'];
					$data['numero']     = $mnumnd;
					$data['observa1']   = 'ORDEN DE ENTREGA POR COBRAR';
					$mSQL = $this->db->insert('smov', $data);
				}
			}
		}
	}
	

	//******************************************************************
	// Busca la data en el Servidor por json
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('snte');

		$response   = $grid->getData('snte', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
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
			$mnumero  = $this->datasis->dameval("SELECT numero  FROM snte WHERE id=${id}");
			if(isset($data['factura'])){
				$mFactura = $this->datasis->dameval("SELECT TRIM(factura) AS v FROM snte WHERE id=${id}");
				if(strlen($mFactura)==0){
					unset($data['factura']);
				}elseif($mFactura[0] != '_'){
					unset($data['factura']);
				}
			}

			$this->db->where('id', $id);
			$this->db->update('snte', $data);
			logusu('snte',"Nro. de Factura Cambiado ${mFactura} en la orden ${numero} MODIFICADO");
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
						$this->db->update('snte',$sclirow);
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
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM snte');
		}
		if(empty($id)) return '';
		$dbid = intval($id);

		$numero   = $this->datasis->dameval("SELECT numero FROM snte WHERE id=${dbid}");
		$dbnumero = $this->db->escape($numero);

		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itsnte');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid     = $this->jqdatagrid;
		$mSQL     = "SELECT * FROM itsnte WHERE numero=${dbnumero} ${orderby}";
		$response = $grid->getDataSimple($mSQL);

		$rs = $grid->jsonresult( $response);
		echo $rs;

	}

	//******************************************************************
	// Guarda la Informacion
	function setDatait(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = '??????';
		$check  = 0;
	}

	//******************************************************************
	// Dataedit
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');

		$modbus=array(
		'tabla'   =>'sinv',
		'columnas'=>array(
				'codigo'  =>'C&oacute;digo',
				'descrip' =>'Descripci&oacute;n',
				'precio1' =>'Precio 1',
				'precio2' =>'Precio 2',
				'precio3' =>'Precio 3',
				'existen' =>'Existencia',
				),
		'filtro'  =>array('codigo' =>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
		'retornar'=>array(
			'codigo' =>'codigo_<#i#>',
			'descrip'=>'desca_<#i#>',
			'base1'  =>'precio1_<#i#>',
			'base2'  =>'precio2_<#i#>',
			'base3'  =>'precio3_<#i#>',
			'base4'  =>'precio4_<#i#>',
			'iva'    =>'itiva_<#i#>',
			'peso'   =>'sinvpeso_<#i#>',
			'tipo'   =>'sinvtipo_<#i#>',
		),
		'p_uri'=>array(4=>'<#i#>'),
		'where'   => '`activo` = "S" AND `tipo` = "Articulo"',
		'script'  => array('post_modbus_sinv(<#i#>)'),
		'titulo'  =>'Buscar Articulo');
		$btn=$this->datasis->p_modbus($modbus,'<#i#>');

		$mSCLId=array(
		'tabla'   =>'scli',
		'columnas'=>array(
			'cliente' =>'C&oacute;digo Cliente',
			'nombre'=>'Nombre',
			'cirepre'=>'Rif/Cedula',
			'dire11'=>'Direcci&oacute;n',
			'tipo'=>'Tipo'),
		'filtro'  =>array('cliente'=>'C&oacute;digo Cliente','nombre'=>'Nombre'),
		'retornar'=>array('cliente'=>'cod_cli','nombre'=>'nombre',
						  'dire11' =>'dir_cli','tipo'  =>'sclitipo'),
		'titulo'  =>'Buscar Cliente',
		'script'  => array('post_modbus_scli()'));
		$btnc =$this->datasis->modbus($mSCLId);

		$do = new DataObject('snte');
		$do->rel_one_to_many('itsnte', 'itsnte', 'numero');
		$do->pointer('scli' ,'scli.cliente=snte.cod_cli','scli.tipo AS sclitipo','left');
		$do->rel_pointer('itsnte','sinv','itsnte.codigo=sinv.codigo',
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

		$edit = new DataDetails('Orden de entrega', $do);
		$edit->on_save_redirect=false;
		$edit->set_rel_title('itsnte','Producto <#o#>');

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

		$edit->vence = new DateonlyField('Vence', 'vence','d/m/Y');
		$edit->vence->insertValue = date('Y-m-d');
		$edit->vence->size = 12;
		$edit->vence->calendar = false;

		$edit->vende = new  dropdownField ('Vendedor', 'vende');
		$edit->vende->options('SELECT vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend ORDER BY vendedor');
		$edit->vende->style='width:150px;';
		$edit->vende->size = 5;

		$edit->moneda = new  dropdownField ('Moneda', 'moneda');
		$edit->moneda->rule = 'required';
		$edit->moneda->style= 'width:100px;';
		$edit->moneda->options('SELECT moneda, CONCAT(moneda," ",descrip) descrip FROM mone WHERE activo="S" ORDER BY moneda');
		$edit->moneda->insertValue = 'VES';
		$edit->moneda->onchange   = 'selectmascara()';

		$edit->tipo_doc = new  dropdownField ('Tipo', 'tipo_doc');
		$edit->tipo_doc->rule = '';
		$edit->tipo_doc->style= 'width:100px;';
		$edit->tipo_doc->option('NE','Orden de Entrega');
		$edit->tipo_doc->option('NR','Orden de Recepcion');

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode='autohide';
		$edit->numero->maxlength=8;
		$edit->numero->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when=array('show','modify');

		$edit->peso = new inputField('Peso', 'peso');
		$edit->peso->css_class = 'inputnum';
		$edit->peso->readonly  = true;
		$edit->peso->type      = 'inputhidden' ;
		$edit->peso->size      = 10;

		$edit->cliente = new inputField('Cliente','cod_cli');
		$edit->cliente->size = 6;
		//$edit->cliente->maxlength=5;
		$edit->cliente->rule = 'required';
		$edit->cliente->append($btnc);

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->size = 25;
		$edit->nombre->type='inputhidden';
		$edit->nombre->maxlength=40;
		$edit->nombre->autocomplete=false;

		$edit->factura = new inputField('Factura', 'factura');
		$edit->factura->size = 10;
		$edit->factura->when=array('show');

		$edit->almacen = new  dropdownField ('Almac&eacute;n', 'almacen');
		$edit->almacen->rule = 'required|existecaub';
		$edit->almacen->style= 'width:100px;';
		$edit->almacen->option('','Seleccionar');
		$alma = $this->secu->getalmacen();
		if(empty($alma)){
			$alma = $this->datasis->traevalor('ALMACEN','Almacen por defecto');
			$edit->almacen->options('SELECT TRIM(ubica) AS c, CONCAT(ubica,\' \',ubides) nombre FROM caub WHERE gasto<>"S" AND invfis="N" ORDER BY ubica');
		}else{
			$dbalma = $this->db->escape($alma);
			$edit->almacen->options("SELECT TRIM(ubica) AS c, CONCAT(ubica,' ',ubides) nombre FROM caub WHERE ubica=${dbalma} ORDER BY ubica");
			$edit->almacen->insertValue=$alma;
		}

		$edit->orden = new inputField('Orden', 'orden');
		$edit->orden->size = 10;

		//Opcion de pasar a cxc
		$sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las ordenes de entrega');
		$edit->cxc = new checkboxField('Pasar a CXC', 'cxc', 'S','N');
		if($this->sntend=='S')
			$edit->cxc->insertValue='S';
		else
			$edit->cxc->insertValue='N';

		$edit->cxc->rule='enum[S,N]';

		$edit->observa       = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->cols = 50;
		$edit->observa->rows = 2;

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
		$edit->codigo->rel_id   = 'itsnte';
		$edit->codigo->rule     = 'required';
		//$edit->codigo->append($btn);
		$edit->codigo->style    = 'width:80%';

		$edit->lote = new inputField('Lote <#o#>', 'lote_<#i#>');
		$edit->lote->db_name   = 'lote';
		$edit->lote->rel_id    = 'itsnte';
		$edit->lote->maxlength = 20;
		$edit->lote->size      = 5;
		$edit->lote->rule      = 'callback_chloteex[<#i#>]required';

		$edit->desca = new inputField('Descripci&oacute;n <#o#>', 'desca_<#i#>');
		$edit->desca->size=36;
		$edit->desca->db_name='desca';
		$edit->desca->maxlength=40;
		$edit->desca->readonly  = true;
		$edit->desca->rel_id='itsnte';
		$edit->desca->style ='width:98%';

		$edit->cana = new inputField('Cantidad <#o#>', 'cana_<#i#>');
		$edit->cana->db_name  = 'cana';
		$edit->cana->css_class= 'inputnum';
		$edit->cana->rel_id   = 'itsnte';
		$edit->cana->maxlength= 10;
		$edit->cana->size     = 6;
		$edit->cana->rule     = 'required|positive|callback_chcananeg[<#i#>]';
		$edit->cana->autocomplete=false;
		$edit->cana->onkeyup  ='importe(<#i#>)';
		$edit->cana->style    = 'width:98%';

		$edit->precio = new inputField('Precio <#o#>', 'precio_<#i#>');
		$edit->precio->db_name   = 'precio';
		$edit->precio->css_class = 'inputnum';
		$edit->precio->rel_id    = 'itsnte';
		$edit->precio->size      = 10;
		$edit->precio->rule      = 'required|positive|callback_chpreca[<#i#>]';
		$edit->precio->readonly  = true;
		$edit->precio->style    = 'width:98%';

		$edit->importe = new inputField('Importe <#o#>', 'importe_<#i#>');
		$edit->importe->db_name='importe';
		$edit->importe->size=10;
		$edit->importe->css_class='inputnum';
		$edit->importe->rel_id   ='itsnte';
		$edit->importe->style    ='width:98%';
		$edit->importe->type     ='inputhidden';
		
		//**************************************************************
		//Importe en dolares
		//
		//$sntedolar= 'S'; //$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de ordenes de entrega con campos dolarizados');
		if($this->sntedolar=='S'){
		$edit->imported = new inputField('Importe <#o#>', 'imported_<#i#>');
		$edit->imported->db_name='imported';
		$edit->imported->type      ='inputhidden';
		$edit->imported->size=10;
		$edit->imported->css_class='inputnum';
		$edit->imported->rel_id   ='itsnte';
		$edit->imported->showformat ='decimal';
		}
		//
		//**************************************************************

		for($i=1;$i<=4;$i++){
			$obj='precio'.$i;
			$edit->$obj = new hiddenField('Precio <#o#>', $obj.'_<#i#>');
			$edit->$obj->db_name   = 'sinv'.$obj;
			$edit->$obj->rel_id    = 'itsnte';
			$edit->$obj->pointer   = true;
		}

		$edit->itiva = new hiddenField('', 'itiva_<#i#>');
		$edit->itiva->db_name  = 'iva';
		$edit->itiva->rel_id   = 'itsnte';

		$edit->sinvpeso = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpeso->db_name   = 'sinvpeso';
		$edit->sinvpeso->rel_id    = 'itsnte';
		$edit->sinvpeso->pointer   = true;

		$edit->sinvtipo = new hiddenField('', 'sinvtipo_<#i#>');
		$edit->sinvtipo->db_name   = 'sinvtipo';
		$edit->sinvtipo->rel_id    = 'itsnte';
		$edit->sinvtipo->pointer   = true;

		$edit->sinvpond = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpond->db_name   = 'sinvpeso';
		$edit->sinvpond->rel_id    = 'itsnte';
		$edit->sinvpond->pointer   = true;

		$edit->sinvultimo = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvultimo->db_name   = 'sinvpeso';
		$edit->sinvultimo->rel_id    = 'itsnte';
		$edit->sinvultimo->pointer   = true;

		$edit->sinvstandard = new hiddenField('', 'sinvstandard_<#i#>');
		$edit->sinvstandard->db_name   = 'sinvstandard';
		$edit->sinvstandard->rel_id    = 'itsnte';
		$edit->sinvstandard->pointer   = true;

		$edit->sinvdolar = new hiddenField('', 'sinvdolar_<#i#>');
		$edit->sinvdolar->db_name   = 'sinvdolar';
		$edit->sinvdolar->rel_id    = 'itsnte';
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

		$edit->impuestod  = new hiddenField('Impuesto $', 'impuestod');
		$edit->impuestod->size = 20;
		$edit->impuestod->css_class='inputnum';

		$edit->stotald  = new hiddenField('Sub.Total $', 'stotald');
		$edit->stotald->size = 20;
		$edit->stotald->css_class='inputnum';

		$edit->gtotald  = new hiddenField('Total $', 'gtotald');
		$edit->gtotald->size = 20;
		$edit->gtotald->css_class='inputnum';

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
			$this->load->view('view_snte', $conten);
		}
	}

	//*************************************************************
	//Chequea si el lote tiene existencias suficientes
	function chloteex($val, $i){
		$almacen   = $this->input->post('almacen');
		$codigo    = $this->input->post('codigo_'.$i);
		$lote      = $this->input->post('lote_'.$i);
		$dbcodigo  = $this->db->escape($codigo);
		$dbalmacen = $this->db->escape($almacen);
		$val       = $this->input->post('cantidad_'.$i);
		
		if(!empty($lote)){
			$mSQL = "SELECT existen FROM lotesinv WHERE lote='".$lote."' AND codigo=".$dbcodigo." AND alma =".$dbalmacen;
			$existen = $this->datasis->dameval($mSQL);
			$val     = $val;
	
			if( $val > $existen){
				$this->validation->set_message('chloteex', 'El lote '.htmlspecialchars($lote).' del producto '.htmlspecialchars($codigo).' no tiene cantidad suficiente para transferirse '.$val.'>'.nformat($existen,0).')');
				return false;
			}	
		}
	}

	//******************************************************************
	// Cierre de Orden de Entrega
	function cierrasnte($id){
		$id = intval($id);
		$rt = array('status'=>'B','msj'=>'');
		if($this->datasis->sidapuede('SNTE','MODIFICA%') || $this->datasis->sidapuede('SNTE','SNTEMODI%')){
			if($id>0){
				$rowval = $this->datasis->damerow("SELECT TRIM(factura) AS factura, tipo FROM snte WHERE id=${id}");
				if(!empty($rowval)){
					if(empty($rowval['factura']) && $rowval['tipo']!='A' && $rowval['tipo']!='C'){
						$mSQL = "UPDATE snte SET tipo='C' WHERE id=${id}";
						$ban=$this->db->simple_query($mSQL);
						if($ban===false){
							memowrite($mSQL,'snte');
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
	// Anexo a la NE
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
	// Factura Orden
	function sntefactura(){
		$factura = $this->uri->segment($this->uri->total_segments());
		$numero  = $this->uri->segment($this->uri->total_segments()-1);
		$dbnumero= $this->db->escape($numero);
		$mSQL    = "FROM snte WHERE numero=${dbnumero}";
		$cod_cli = $this->datasis->dameval("SELECT cod_cli ".$mSQL);
		$fecha   = $this->datasis->dameval("SELECT fecha   ".$mSQL);

		//revisa si elimina el nro
		if($factura == 0){
			$mSQL = "UPDATE snte SET factura='', fechafac=0 WHERE numero='$numero'";
			$this->db->simple_query($mSQL);
			logusu('snte',"Quita Nro. Factura ${numero}");
			echo 'Nro de Factura eliminado';
		}else{
			$dbcod_cli = $this->db->escape($cod_cli);
			$dbfactura = $this->db->escape($factura);
			$mSQL  = "
				SELECT COUNT(*) AS cana 
				FROM sfac 
				WHERE tipo_doc='F' AND numero=${dbfactura} AND cod_cli=${dbcod_cli}
			";
			$cfact = $this->datasis->dameval($mSQL);
			$cfact = intval($cfact);
			if($cfact==1){
				$mSQL = "
					SELECT fecha 
					FROM sfac 
					WHERE tipo_doc='F' AND numero=${dbfactura} AND cod_cli=${dbcod_cli}
				";
				$fechafac   = $this->datasis->dameval($mSQL);
				$dbfechafac = $this->db->escape($fechafac);
				$mSQL = "
					UPDATE snte 
					SET factura=${dbfactura}, fechafac=${dbfechafac} 
					WHERE numero=${dbnumero}
				";
				$this->db->simple_query($mSQL);
				logusu('snte',"Cambia Nro. Factura ${numero} -> ${factura}");
				echo 'Nro de Factura Cambiado';
			}else{
				echo 'Esa Factura no corresponde';
			}
		}
	}

	//******************************************************************
	//
	function _pre_insert($do){
		$numero  = $this->datasis->fprox_numero('nsnte');
		$transac = $this->datasis->fprox_numero('ntransa');
		$fecha   = $do->get('fecha');
		$vende   = $do->get('vende');
		$usuario = $do->get('usuario');
		$estampa = $do->get('estampa');
		$hora    = $do->get('hora');
		$tipo    = $this->input->post('tipo_doc');
		$codcli  = $do->get('cod_cli');

		$dbcodcli = $this->db->escape($codcli);
		$nombre   = $this->datasis->dameval("SELECT nombre FROM scli WHERE cliente=${dbcodcli}");
		$do->set('nombre',$nombre);

		$iva = $stotal = 0;
		$cana = $do->count_rel('itsnte');
		for($i=0;$i<$cana;$i++){
			$codigo    = $this->db->escape($do->get_rel('itsnte','codigo',$i));
			$itcana    = $do->get_rel('itsnte','cana',$i);
			$itprecio  = $do->get_rel('itsnte','precio',$i);
			$itiva     = $do->get_rel('itsnte','iva',$i);
			$itimporte = $itprecio*$itcana;
			$iiva      = $itimporte*($itiva/100);
			$do->set_rel('itsnte','transac',  $transac,$i);

			$do->set_rel('itsnte','importe'  ,$itimporte,$i);
			$do->set_rel('itsnte','mostrado' ,$itimporte+$iiva,$i);
			
			$sinv = $this->datasis->damereg('SELECT pond, ultimo,standard, dolar, tdecimal FROM sinv WHERE codigo='.$codigo);
			$do->set_rel('itsnte','pond',     $sinv['pond'],$i);
			$do->set_rel('itsnte','ultimo',   $sinv['ultimo'],$i);
			$do->set_rel('itsnte','standard', $sinv['standard'],$i);
			$do->set_rel('itsnte','dolar',    $sinv['dolar'],$i);

			// Revisa si tiene decimales
			if ($sinv['tdecimal'] == 'N'){
				if( fmod($itcana, 1) > 0 ){
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Error: El producto '.$codigo.' no acepta decimales';
					return false;
				}
			}

			$iva    +=$iiva ;
			$stotal +=$itimporte;
		}
		$gtotal=$stotal+$iva;
		$do->set('transac' ,$transac);
		$do->set('tipo'     ,'E');

		if($tipo == 'NR'){
			$do->set('cxc','N');
		}else{
			$do->set('stotal'  ,round($stotal,2));
			$do->set('gtotal'  ,round($gtotal,2));
			$do->set('impuesto',round($iva   ,2));
		}
		$do->set('numero'  ,$numero);
		return true;
	}

	function _post_insert($do){
		$numero   = $do->get('numero');
		$almacen  = $do->get('almacen');
		$fecha    = $do->get('fecha');
		$cod_cli  = $do->get('cod_cli');
		$nombre   = $do->get('nombre');
		$monto    = $do->get('gtotal');
		$estampa  = $do->get('estampa');
		$hora     = $do->get('hora');
		$transac  = $do->get('transac');
		$usuario  = $do->get('usuario');
		$orden    = $do->get('orden');
		$cxc      = $do->get('cxc');
		$tipo_doc = $do->get('tipo_doc');

		$totalcana= 0;
		
		$totstandard = 0;
		$totultimo   = 0;
		$totpond     = 0;
		$totdolar    = 0;

		$dbnumero = $this->db->escape($numero);
		$dbalmacen= $this->db->escape($almacen);

		$cana=$do->count_rel('itsnte');
		for($i=0;$i<$cana;$i++){
			$itcodigo   = $do->get_rel('itsnte','codigo',$i);
			$itcana     = $do->get_rel('itsnte','cana'  ,$i);
			$lote       = trim($do->get_rel('itsnte','lote'  ,$i));
			$preca      = $do->get_rel('itsnte','precio' ,$i);
			$dbtransac  = $this->db->escape($transac);
			$dbcodigoa  = $this->db->escape($itcodigo);
			$totalcana += $itcana;

			$sinv       = $this->datasis->damereg('SELECT ultimo, pond, standard, dolar, origen FROM sinv WHERE codigo='.$dbcodigoa);

			$ultimo     = $sinv['ultimo'];
			$origen     = $sinv['origen'];
			$pond       = $sinv['pond'];
			$standard   = $sinv['standard'];
			$dolar      = $sinv['dolar'];

			$totstandard += $standard*$itcana;

			if ( $origen == 'N')
				$totultimo   += $ultimo*$itcana;
			else
				$totultimo   += $standard*$itcana;

			$totdolar    += $dolar*$itcana;
			$totpond     += $pond*$itcana;

			if ($tipo_doc == 'NE')
				$this->datasis->sinvcarga($itcodigo, $almacen, (-1)*$itcana);
			else
				$this->datasis->sinvcarga($itcodigo, $almacen, $itcana);
				

			// Carga lotes
			$usalote   = $this->datasis->dameval('SELECT lote FROM sinv WHERE codigo='.$dbcodigoa);
			if(strlen($lote) > 0 && $usalote == 'S'){
				// Busca el lote y trae vencimiento
				$dblote    = $this->db->escape($lote);
				$dbtransac = $this->db->escape($transac);
				$dbdepo    = $this->db->escape($almacen);
				$canti     = (-1)*$itcana;
				$flote     = $this->datasis->dameval("SELECT vence FROM lotesinv WHERE codigo=${dbcodigoa} AND lote=${dblote}");
				$dbflote   = $this->db->escape($flote);
				//$preca     = $do->get_rel('sitems','preca',$i);
				$mSQL = "SELECT COUNT(*) AS a FROM lotesinv WHERE codigo=${dbcodigoa} AND lote=${dblote}";
				if($this->datasis->dameval($mSQL) == 1){
					$mSQL = "UPDATE lotesinv SET existen=existen+${canti} WHERE codigo=${dbcodigoa} AND lote=${dblote}";
					$ban=$this->db->query($mSQL);
					if(!$ban){ memowrite($mSQL,'sitems'); $error++; }
				}
				$mSQL = "INSERT INTO lotesmov SET codigo=".$dbcodigoa.
					", cantidad=".$canti.
					", lote=".$dblote.
					", origen='SNTE'".
					", alma=".$dbdepo.
					", precio=".$preca.
					", vence=".$dbflote.
					", transac=".$dbtransac.
					", id_linea=".$do->get_rel('itsnte','id',$i);
				$ban=$this->db->query($mSQL);
				if(!$ban){ memowrite($mSQL,'sitems'); $error++; }
			}
		}
		$codigo=$do->get('numero');
		
		if( $cxc == 'S' AND $tipo_doc == 'NE'){
			$data=array();
			//**********************************************************
			// Guarda orden en smov
			//
			$data['cod_cli']    = $cod_cli;
			$data['nombre']     = $nombre;
			$data['tipo_doc']   = 'ND';
			$data['fecha']      = $fecha;
			$data['impuesto']   = 0;
			$data['abonos']     = 0;
			$data['vence']      = $fecha;
			$data['tipo_ref']   = 'NE';
			$data['num_ref']    = $numero;
			$data['estampa']    = $estampa;
			$data['hora']       = $hora;
			$data['transac']    = $transac;
			$data['usuario']    = $usuario;
			$data['codigo']     = 'NOCON';
			$data['descrip']    = 'NOTA DE CONTABILIDAD';
			$data['nroriva']    = '';
			$data['emiriva']    = '';
			if(!empty($orden)) $data['orden'] = $orden;

			$espersonal  = $this->datasis->dameval('SELECT count(*) FROM snte a JOIN pers b ON a.cod_cli=b.enlace WHERE a.numero='.$dbnumero);
			$espersonal += $this->datasis->dameval('SELECT count(*) FROM snte a JOIN scli b ON a.cod_cli=b.cliente WHERE b.grupo IN ("099","098") AND a.numero='.$dbnumero);

			$mnumnd = 'I'.$this->datasis->fprox_numero('ndint',-1);
			$data['numero']     = $mnumnd;
			$data['observa1']   = 'ORDEN DE ENTREGA POR COBRAR';
			$data['monto']      = $do->get('stotal'); //$monto;
			if ( $espersonal > 0 ) {
				$data['observa1']   = 'ORDEN DE ENTREGA POR COBRAR';
				$data['monto']      = $totultimo;  
			}
			$mSQL = $this->db->insert('smov', $data);
		}
		
		// Revisa si viene de pfac
		if (!empty($orden)){
			$hay = $this->datasis->dameval('SELECT count(*) FROM pfac WHERE cod_cli='.$this->db->escape($cod_cli).' AND numero='.$this->db->escape($orden));
			if ($hay == 1){
				$mSQL = 'UPDATE pfac SET status="C", observ1="Orden de Entrega '.$numero.'" WHERE numero='.$this->db->escape($orden);
				$ban=$this->db->query($mSQL);
				if(!$ban){ memowrite($mSQL,'snte'); $error++; }
			}
		}
		
		logusu('snte',"Orden de entrega ${numero} CREADA, Fecha: ${fecha}, Cliente: ${cod_cli}, Almacen: ${almacen}, Monto: ${monto}, Transac: ${transac}, Articulos: ${totalcana}, Renglones: ${cana}");
		
		$mascara = 'VES';
		
		//**************************************************************
		//Proceso de dolarizacion de campos
		//
		$tasa = $this->datasis->tasafechaeu();
		if($tasa>0){
			$transac = $do->get('transac');
			$this->dolarizacampos($transac,'VES');
		}
		//
		//**************************************************************


		// Trigger 
		$trigger = $this->datasis->dameval("SELECT accion FROM eventos WHERE `trigger`='post_snte' AND activo='S' LIMIT 1");
		if(!empty($trigger)){
			$id = $do->get('id');
			eval($trigger);
		}

	}

	//******************************************************************
	//Chequea si puede o no vender negativo
	function chcananeg($val,$i){
		$almacen = $this->input->post('almacen');
		if(empty($almacen)){
			$this->validation->set_message('chcananeg', 'Falta el almacen');
			return false;
		}

		$codigo   = $this->input->post('codigo_'.$i);
		$dbcodigo = $this->db->escape($codigo);
		$rowval   = $this->datasis->damerow("SELECT tipo, vnega, fracci, enlace, maxven, minven FROM sinv WHERE codigo=${dbcodigo}");
		if(empty($rowval)){
			$this->validation->set_message('chcananeg', 'El art&iacute;culo '.htmlspecialchars($codigo).' no fue encontrado');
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

		if($this->vnega == 'N' || $this->vnega=='C'){
			$dbalmacen= $this->db->escape($almacen);
			$tipo     = trim($rowval['tipo']);

			$vnega  = strtoupper(trim($rowval['vnega']));
			if(!empty($tipo)){
				if($tipo[0]=='S' || ($vnega=='S' && $this->vnega=='C')) return true;
			}

			$mSQL    = "SELECT SUM(a.existen) AS cana FROM itsinv AS a JOIN caub AS b ON a.alma=b.ubica AND b.tipo='S' WHERE a.codigo=${dbcodigo} AND b.ubica=${dbalmacen}";
			$existen = floatval($this->datasis->dameval($mSQL));
			$val     = floatval($val);
			if($val>$existen){
				$this->validation->set_message('chcananeg', 'El art&iacute;culo '.$codigo.' no tiene cantidad suficiente ('.snformat($existen).')');
				return false;
			}
		}
		return true;
	}

	//******************************************************************
	//
	function chpreca($preca,$ind){
		$codigo  = $this->input->post('codigo_'.$ind);
		$dbcodigo= $this->db->escape($codigo);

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

	function _pre_delete($do){
		$tipo     = $do->get('tipo');
		$transac  = $do->get('transac');
		$numero   = $do->get('numero');
		$fecha    = $do->get('fecha');
		$almacen  = $do->get('almacen');
		$cod_cli  = $do->get('cod_cli');
		$monto    = $do->get('gtotal');
		$tipo_doc = $do->get('tipo_doc');

		$factura  = trim($do->get('factura'));
		$dbtransac= $this->db->escape($transac);
		$dbnumero = $this->db->escape($numero);
		$dbalmacen= $this->db->escape($almacen);

		if($tipo=='C'){
			$do->error_message_ar['pre_del']='La orden de entrega esta cerrada, no se puede anular';
			return false;
		}

		if($tipo=='A'){
			$do->error_message_ar['pre_del']='La orden de entrega ya fue anulada';
			return false;
		}

		if($tipo=='E'){
			if(!empty($factura)){
				$dbfactura= $this->db->escape($factura);
				$mSQL = "SELECT COUNT(*) AS cana FROM sfac WHERE (factura=${dbfactura} OR maestra=${dbfactura}) AND tipo_doc='F'";
				$cana = intval($this->datasis->dameval($mSQL));
				if($cana>0){
					$do->error_message_ar['pre_del']='No puede anular la orden ya que esta facturada.';
					return false;
				}
			}
			$abonos = $this->datasis->dameval('SELECT abonos FROM smov WHERE transac='.$dbtransac);
			if($abonos > 0){
				$do->error_message_ar['pre_del']='La orden de debito relacionada a esta orden esta abonada, debe primero reversar el pago.';
				return false;
			}

			if ($tipo_doc=='NE'){
				$mSQL='UPDATE sinv
				JOIN itsnte ON sinv.codigo=itsnte.codigo
				SET sinv.existen=sinv.existen+itsnte.cana
				WHERE itsnte.numero='.$dbnumero;
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'snte'); }
	
				$mSQL='UPDATE itsinv
				JOIN itsnte ON itsinv.codigo=itsnte.codigo
				SET itsinv.existen=itsinv.existen+itsnte.cana
				WHERE itsnte.numero='.$dbnumero.' AND itsinv.alma='.$dbalmacen;
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'snte'); }
			} else {
				$mSQL='UPDATE sinv
				JOIN itsnte ON sinv.codigo=itsnte.codigo
				SET sinv.existen=sinv.existen-itsnte.cana
				WHERE itsnte.numero='.$dbnumero;
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'snte'); }
	
				$mSQL='UPDATE itsinv
				JOIN itsnte ON itsinv.codigo=itsnte.codigo
				SET itsinv.existen=itsinv.existen-itsnte.cana
				WHERE itsnte.numero='.$dbnumero.' AND itsinv.alma='.$dbalmacen;
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'snte'); }
			}

			$mSQL ="UPDATE snte SET tipo='A' WHERE numero = ${dbnumero}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'snte'); }

			//Borra movimiento en smov si lo hay
			$this->db->query('DELETE FROM smov WHERE transac='.$dbtransac);

			// Libera movimiento en hcon hotel
			if($this->db->table_exists('hcon')){
				$this->db->query('UPDATE hcon SET factura=NULL WHERE factura="'.$numero.'"');
			}

			$totalcana=0;
			$cana=$do->count_rel('itsnte');
			for($i=0;$i<$cana;$i++){
				$totalcana = $do->get_rel('itsnte','cana',$i);
			}

			logusu('snte',"Documento ${tipo_doc}${numero} ANULADA, Fecha: ${fecha}, Cliente: ${cod_cli}, Almacen: ${almacen}, Monto: ${monto}, Transac: ${transac}, Articulos: ${totalcana}, Renglones: ${cana}");

			$do->error_message_ar['pre_del']="Documento ${tipo_doc}${numero} anulada";
			return false;
		}

		$do->error_message_ar['pre_del']='Accion no valida';
		return false;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='No se puede cambiar una orden de entrega';
		return false;
	}

	function _post_delete($do){
		$codigo=$do->get('numero');
		logusu('snte',"Orden de entrega ${codigo} ELIMINADA");
	}

	function sclibu(){
		$numero = $this->uri->segment(4);
		$id = $this->datasis->dameval("SELECT b.id FROM snte a JOIN scli b ON a.cod_cli=b.cliente WHERE numero='$numero'");
		redirect('ventas/scli/dataedit/show/'.$id);
	}

	function sfacprint($factura){
		$dbnumero=$this->db->escape($factura);
		$mSQL='SELECT a.id FROM sfac AS a WHERE a.tipo_doc="F" AND a.numero='.$dbnumero;
		$sfac_id=$this->datasis->dameval($mSQL);
		if(!empty($sfac_id)){
			redirect('ventas/sfac/dataprint/modify/'.$sfac_id);
		}else{
			echo 'Factura no encontrada';
		}
	}

	//******************************************************************
	// Crea una Orden de entrega desde una Orden de Mercado Libre
	//
	function creafromspreml( $numero, $status=null ){
		$this->_url= $this->url.'dataedit/insert';

		$this->db->from('spreml AS a');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();
		if ($query->num_rows() <> 1 ){
			echo 'Orden no existe '.$numero;
			return false;
		}

		// Crea Cliente si no existe
		$spreml   = $query->row();
		$rifci    = $spreml->rifci;
		$mSQL = 'SELECT count(*) FROM scli WHERE rifci='.$this->db->escape($rifci);
		$hay = $this->datasis->dameval($mSQL);
		if ($hay == 0 ){
			//CREA EL CLIENTE
			$cod_cli = $this->datasis->proxcli($spreml->rifci);
			$data = array (
				'cliente'    => $cod_cli,
				'rifci'      => $spreml->rifci,
				'nombre'     => $spreml->nombre,
				'nomfis'     => $spreml->nombre,
				'mercalib'   => $spreml->mercalib,
				'estado'     => $spreml->estado,
				'tipo'       => '1',
				'tiva'       => 'N',
				'zona'       => $this->datasis->traevalor('ZONAXDEFECTO'),
				'grupo'      => $this->datasis->dameval('SELECT grupo FROM grcl WHERE gr_desc like "%CONSUMIDOR%" OR gr_desc like "%FINAL%" OR gr_desc like "%PARTICULAR%"'),
				'socio'      => $row->estado,
				'dire11'     => substr($spreml->direccion,0,40),
				'dire12'     => substr($spreml->direccion,40,40),
				'ciudad1'    => $spreml->ciudad,
				'telefono'   => $spreml->telefono,
				'fb'         => '',
				'pin'        => '',
				'email'      => $spreml->email,
				'twitter'    => '',
				'cuenta'     => $this->datasis->dameval('SELECT cuenta FROM grcl WHERE gr_desc like "CONSUMIDOR FINAL%"'),
				'observa'    => ''
				);
				$this->db->insert('scli',$data);
		}else{
			$mSQL    = 'SELECT cliente FROM scli WHERE rifci='.$this->db->escape($rifci);
			$cod_cli = $this->datasis->dameval($mSQL);
		}
		// Coloca el cliente en spre
		$this->db->where('numero',$numero);
		$this->db->update('spre',array('cod_cli'=>$cod_cli));

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.totals','a.iva','a.totalg', 'a.observa');
		$this->db->select($sel);
		$this->db->from('spre AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();

		if ($query->num_rows() > 0 && $status=='insert'){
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
			if($getdata['status']=='A'){
				$id = $getdata['pk']['id'];
				$transac = $this->datasis->dameval("SELECT transac FROM snte WHERE id=".$id);
				$this->db->where('numero',$numero);
				$this->db->update("spreml",array( 'status'=>'N', 'transac'=>$transac));

				echo $rt;
			}else{
				echo $rt;
			}
		}else{
			echo 'Orden no existe';
		}
	}


	//******************************************************************
	// Crea una Orden de entrega desde un presupuesto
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
	// Crea una Orden de entrega desde una solicitud
	//
	function creafromsnin($id, $status=null){
		$this->_url= $this->url.'dataedit/insert';
		$id   = intval($id);

		// Revisa si ya fue procesado
		$snin = $this->datasis->damereg('SELECT * FROM snin WHERE id='.$id);
		$hay  = $this->datasis->dameval('SELECT count(*) FROM snte WHERE orden="'.$snin['numero'].'" AND cod_cli='.$this->db->escape($snin['cod_cli']));

		if ( $hay > 0){
			$this->db->query('UPDATE snin SET tipo="C" WHERE id='.$id);
			echo '<h1>Solicitud Ya entregada</h1>';
			return true;
		}

		// Coloca cantidades rechequeadas
		$this->db->query('UPDATE itsnin a JOIN itprepasnin b on a.numero = b.numa and a.codigo = b.codigoa SET a.cana = b.cana  WHERE a.numero='.$snin['numero']);
		// Recalcula la solicitud
		$mSQL = "
		UPDATE itsnin  a 
		JOIN sinv      b ON a.codigo = b.codigo 
		JOIN snin      c ON a.numero=c.numero 
		JOIN itsinv    d ON a.codigo=d.codigo AND c.almacen = d.alma 
		SET a.precio  = if(b.origen='N',b.ultimo,b.standard), 
			a.importe = if(b.origen='N',b.ultimo,b.standard)*if(d.existen>a.cana,a.cana,d.existen),
			a.cana    = if(d.existen>a.cana,a.cana,d.existen)
		WHERE a.numero = ".$this->db->escape($snin['numero']);
		$this->db->query($mSQL);

		// Elimina los que no tienen existencia
		$mSQL = "
		DELETE FROM itsnin 
		WHERE cana <=0 AND numero = ".$this->db->escape($snin['numero']);
		$this->db->query($mSQL);

		// Calcula los totales
		$mSQL = "
		SELECT SUM(a.importe) stotal, SUM(round(a.importe*(100+a.iva)/100,2)) gtotal, SUM(round(a.importe*(100+a.iva)/100,2)) - SUM(a.importe) impuesto
		FROM itsnin      a 
		JOIN sinv   b ON a.codigo = b.codigo 
		WHERE a.numero = ".$this->db->escape($snin['numero']);
		$totales=$this->datasis->damereg($mSQL);
		$this->db->where('id',$id);
		$this->db->update('snin',$totales);
		
		// Si Elimino todo sale
		$hay = $this->datasis->dameval('SELECT count(*) FROM itsnin WHERE numero="'.$snin['numero'].'" ');
		if ( $hay == 0){
			echo 'No hay productos para facturar';
			return true;
		}

		// Revisa el saldo
		$dbcod_cli = $this->db->escape($this->datasis->dameval('SELECT cod_cli FROM snin WHERE id='.$id));
		$saldo     = floatval($this->datasis->dameval("
			SELECT SUM(monto*IF(tipo_doc IN ('FC','ND','GI'),1,-1)) saldo 
			FROM smov 
			WHERE cod_cli=${dbcod_cli}"));

		$sel=array('a.numero','a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.stotal totals','a.impuesto iva','a.gtotal totalg', 'a.observa','b.limite');
		$this->db->select($sel);
		$this->db->from('snin AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.id',$id);
		$query = $this->db->get();
		if($query->num_rows() > 0){  //&& $status=='insert'){
			$row = $query->row();
			$numero = $row->numero;
			$saldodis = $row->limite - $saldo;
			if ( $row->totals > $saldodis ){
				echo '<h1>Saldo insuficiente</h1>';
				echo 'Saldo Disponible: '.nformat($saldodis).'<br>Monto Solicitado: '.nformat($row->totals).'<br>Deficit: '.nformat($row->totals-$saldodis);
				die();
			}
			$_POST=array(
				'btn_submit' => 'Guardar',
				'tipo_doc'   => 'NE',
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
				'orden'      => $numero,
				'peso'       => 0,
				'vende'      => $this->secu->getvendedor(),
				'sclitipo'   => $row->tipo,
				'moneda'     => 'VES',
				'cxc'        => 'S',
			);
			$itsel=array('a.codigo','b.descrip AS desca','a.cana','a.precio preca','a.importe AS tota','a.iva','a.lote',
			'b.precio1','b.precio2','b.precio3','b.precio4','b.tipo','b.peso');
			$this->db->select($itsel);
			$this->db->from('itsnin AS a');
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
				$_POST["lote_${i}"] = $itrow->lote;
				$i++;
			}
			ob_start();
				$this->dataedit();
				$rt = ob_get_contents();
			@ob_end_clean();
			$id=0;
			$getdata=json_decode($rt,true);
			echo $rt;
			// Marca la solicitud
			$hay = $this->datasis->dameval('SELECT count(*) FROM snte WHERE orden="'.$snin['numero'].'" AND cod_cli='.$this->db->escape($snin['cod_cli']));
			if ( $hay > 0){
				// Arregla
				$this->db->query('UPDATE snin SET tipo="C" WHERE id='.$id);
			}
		}else{
			echo 'No se encontro la solicitud';
		}
	}


	//******************************************************************
	// Crea una Orden de entrega desde un pedido
	//
	function creafrompfac($numero, $status=null){
		$this->_url= $this->url.'dataedit/insert';

		$sel=array( 'a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc','a.totals',
					'a.iva','a.totalg', 'a.observa','a.vd vendedor');
		$this->db->select($sel);
		$this->db->from('pfac AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();

		if($query->num_rows() > 0){  //&& $status=='insert'){
			$row = $query->row();
			$vd  = $row->vendedor;
			if(!empty($this->secu->getvendedor())) $vd = $this->secu->getvendedor();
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
				'orden'      => $numero,
				'peso'       => 0,
				'vende'      => $vd,
				'sclitipo'   => $row->tipo
			);

			$itsel=array('a.codigoa codigo','b.descrip AS desca','a.cana','a.preca','a.tota AS tota','b.iva',
			'b.precio1','b.precio2','b.precio3','b.precio4','b.tipo','b.peso','a.lote');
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
				$_POST["lote_${i}"]     = $itrow->lote;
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
	//Llena campos en dolares
	function dolarizacampos($transac,$mascara){
		if($mascara=='VES') $tasa = $this->datasis->tasafechaeu();
		if($mascara=='COP') $tasa = $this->datasis->tasafecha('','','COP');
		if($mascara=='EUR') $tasa = $this->datasis->tasafecha('','','EUR');
		if($mascara=='USD') $tasa = $this->datasis->tasafechaeu();
		$decimales = $this->datasis->decimalesdolar();

		//Llena snte
		$mSQL="
			UPDATE snte
			SET
			stotald     = ROUND(IF(stotal=0,0,stotal/${tasa}),2),
			impuestod   = ROUND(IF(impuesto=0,0,impuesto/${tasa}),2),
			gtotald     = ROUND(IF(gtotal=0,0,gtotal/${tasa}),2),
			dolarcambio = ${tasa}
			WHERE transac='${transac}'";
			
			$this->db->query($mSQL);
		
		//Llena itsnte
		$mSQL="
			UPDATE itsnte
			SET
			preciod     = ROUND(IF(precio=0,0,precio/${tasa}),2),
			imported    = ROUND(IF(importe=0,0,importe/${tasa}),2),
			mostradod   = ROUND(IF(mostrado=0,0,mostrado/${tasa}),2),
			pondd   	= ROUND(IF(pond=0,0,pond/${tasa}),2),
			ultimod   	= ROUND(IF(ultimo=0,0,ultimo/${tasa}),2),
			mascara		= '${mascara}',
			dolarcambio = ${tasa}
			WHERE transac='${transac}'";
			
			$this->db->query($mSQL);
		
		//**************************************************************
		//Llena smov
		//
		//$sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las ordenes de entrega');
		//$snteem = $this->datasis->traevalor('SNTENDEM','Crea la cuenta por cobrar solo a empleados a costo');
		if($this->sntend=='S' || $this->snteem='S'){
			$mSQL="
				UPDATE smov
				SET
				montod      = ROUND(IF(monto=0,0,monto/$tasa),$decimales),
				impuestod   = ROUND(IF(impuesto=0,0,impuesto/$tasa),$decimales),
				abonosd     = ROUND(IF(abonos=0,0,abonos/$tasa),$decimales),
				cambiod     = ROUND(IF(cambio=0,0,cambio/$tasa),$decimales),
				reteivad    = ROUND(IF(reteiva=0,0,reteiva/$tasa),$decimales),
				montasad    = ROUND(IF(montasa=0,0,montasa/$tasa),$decimales),
				monredud    = ROUND(IF(monredu=0,0,monredu/$tasa),$decimales),
				monadicd    = ROUND(IF(monadic=0,0,monadic/$tasa),$decimales),
				tasad       = ROUND(IF(tasa=0,0,tasa/$tasa),$decimales),
				reducidad   = ROUND(IF(reducida=0,0,reducida/$tasa),$decimales),
				sobretasad  = ROUND(IF(sobretasa=0,0,sobretasa/$tasa),$decimales),
				exentod     = ROUND(IF(exento=0,0,exento/$tasa),$decimales),
				rebamontod  = ROUND(IF(rebamonto=0,0,rebamonto/$tasa),$decimales),
				mascara		= '$mascara',
				dolarcambio = $tasa
				WHERE transac='$transac'";
				
				$this->db->query($mSQL);
		}
	}

	//******************************************************************
	// Carga desde excell
	function cargar(){
		$this->load->library('path');
		$this->load->helper('html');
		$path = new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'cargar/process');
		$form->title('Importar Archivos');
		$form->explica1  = new containerField('',"<p style='color:blue;background-color:C6DAF6;align:center'>Para cargar un nuevo archivo de data seleccionelo en el el bot&oacute;n Examinar y luego presione enviar.</p>");
		$form->container = new containerField('adver','Solo archivos en formato EXCEL, asegurese de que la informaci&oacute;n que desea importar este en la hoja 1.');
		$form->archivo   = new uploadField('Archivo','archivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'xlsx';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		$form->archivo->append('Solo archivos en formato xls/xlsx');

		$form->cod_cli = new inputField('Cliente', 'cod_cli');
		$form->cod_cli->size = 6;
		$form->cod_cli->rule = 'required';
		$form->cod_cli->autocomplete=false;


		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$arch = '/tmp/'.$form->archivo->upload_data['file_name'];
			$rt   = $this->_xlsread($arch);
			$rti  = $repe.$rt;
		}

		$listaul = '';
		$lista   = '';

		$script = "
<script>
$(function(){
			$('#cod_cli').autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  '".site_url('ajax/buscascli')."',
						type: 'POST',
						dataType: 'json',
						data: {'q':req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$('#nombre').val('');
									$('#cod_cli').val('');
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
					$('#cod_cli').attr('readonly', 'readonly');
					$('#nombre').val(ui.item.nombre);
					$('#cod_cli').val(ui.item.cod_cli);
					//$.ajax({data:{cli:ui.item.cod_cli},url:'valcli',type:'post',success: function(r){ if (r!=''){ $.prompt(r); } } }); 
					setTimeout(function() {  $('#cod_cli').removeAttr('readonly');}, 1500);
				}
			});
			$('#fecha').datepicker({ dateFormat: 'dd/mm/yy' });
})
</script>";

		$data['script']  = $script;
		$data['content'] = $rti.$form->output.$listaul;
		$data['title']   = heading('Carga de corte desde excell');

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
	// 
	function _xlsread($arch){
		$pinfo   = pathinfo($arch);
		$estampa = date('Y-m-d H:i:s');
		$cana    = $error=$c=$f=0;
		$prov1   = '';
		if(strtolower($pinfo['extension'])=='xlsx'){
			$this->load->library('Excelreader');
			$this->excelreader->load($arch);
			$sheetNames = $this->excelreader->getSheetNames();
			if(count($sheetNames)>0){
				$this->db->query('TRUNCATE sntefac');

				$sheet = $this->excelreader->getSheet($sheetNames[1]);
				$ddata = $sheet->getData();
				foreach($ddata as $row){
					if( isset($row[0]) ){
						if( $row[0]=='Numero') continue;
					}
					if( isset($row[5]) ){
						if ( $row[5] > 0 ){
							$data = [
								'numero'    => $row[0],
								'codigo'    => $row[1],
								'desca'     => $row[2],
								'cana'      => $row[3],
								'precio'    => $row[4],
								'cancorte'  => $row[5],
								'precorte'  => $row[6]
							];
						$this->db->insert('sntefac',$data);
						}
					}
				}
			}
		}else{
			return '<p style="font-size:1.3em;color:red;">La extension del libreo de excel debe ser <b>.xlsx</b></p>';
		}
		if(file_exists($arch)) unlink($arch);
	}


	//******************************************************************
	// 
	function instalar(){
		//Determina si separa el boton de cobro de N.E. y crea anticipo
		$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');
		
		//Crea campo cxc
		//if($this->sntend=='S'){
			$campos = $this->db->list_fields('snte');
			if(!in_array('cxc', $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN cxc	VARCHAR(1) NULL DEFAULT "N"  COMMENT "Paso a cxc"');
		//}

		//Pasar numero de orden a cxc
		$this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');

		//Dolarizacion de orden de entrega
		$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de ordenes de entrega con campos dolarizados');
		$this->datasis->traevalor('DOLARDECIMAL','CANTIDAD DE DECIMALES EN CAMPOS DOLARIZADOS, MAXIMO 4');
		
		$campos = $this->db->list_fields('snte');
		if(!in_array('tipo_doc', 	$campos)) $this->db->query('ALTER TABLE snte ADD COLUMN tipo_doc    VARCHAR(2)    NULL DEFAULT "NE" COMMENT "Tipo de orden "');

		//Creacion de campos dolarizados en snte
		if(!in_array('stotald', 	$campos)) $this->db->query('ALTER TABLE snte ADD COLUMN stotald	    DECIMAL(19,4) NOT NULL COMMENT "Subtoal dolar"');
		if(!in_array('impuestod', 	$campos)) $this->db->query('ALTER TABLE snte ADD COLUMN impuestod   DECIMAL(19,4) NOT NULL COMMENT "IVA dolar"');
		if(!in_array('gtotald', 	$campos)) $this->db->query('ALTER TABLE snte ADD COLUMN gtotald	    DECIMAL(19,4) NOT NULL COMMENT "Total dolar"');
		if(!in_array('dolarcambio', $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN dolarcambio DECIMAL(19,4) NOT NULL COMMENT "Tasa dolar"');
		if(!in_array('mascara', 	$campos)) $this->db->query('ALTER TABLE snte ADD COLUMN mascara 	VARCHAR(3)    NULL DEFAULT "VES" COMMENT "Moneda de mascara"');
		if(!in_array('moneda',      $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN moneda 	    VARCHAR(3)    NULL DEFAULT "VES" COMMENT "Moneda"');
	
		//Creacion de campos dolarizados en itsnte
		$campos = $this->db->list_fields('itsnte');
		if(!in_array('preciod', 	$campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN preciod     DECIMAL(19,4) NULL DEFAULT "0"   COMMENT "Precio dolar"');
		if(!in_array('imported', 	$campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN imported    DECIMAL(19,4) NULL DEFAULT "0"   COMMENT "Importe dolar"');
		if(!in_array('mostradod', 	$campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN mostradod   DECIMAL(19,4) NULL DEFAULT "0"   COMMENT "Mostrado dolar"');
		if(!in_array('pondd', 		$campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN pondd	      DECIMAL(19,4) NULL DEFAULT "0"   COMMENT "Costo promedio dolar"');
		if(!in_array('ultimod', 	$campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN ultimod     DECIMAL(19,4) NULL DEFAULT "0"   COMMENT "Costo ultimo dolar"');
		if(!in_array('dolarcambio', $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN dolarcambio DECIMAL(19,4) NULL DEFAULT "0"   COMMENT "Tasa dolar"');
		if(!in_array('transac', 	$campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN transac	  VARCHAR(8)    NULL DEFAULT NULL  COMMENT "Numero de transaccion"');
		if(!in_array('mascara', 	$campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN mascara 	  VARCHAR(3)    NULL DEFAULT "VES" COMMENT "Moneda de mascara"');
		if(!in_array('hcon',        $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN hcon        INT(11)       NULL DEFAULT "0"   COMMENT "Enlace con el Hotel"');
		
		//Creacion de campos dolarizados en smov
		$campos = $this->db->list_fields('smov');
		if(!in_array('montod', 	    $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN montod      DECIMAL(19,4) NOT NULL COMMENT "Monto dolar"');
		if(!in_array('impuestod', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN impuestod   DECIMAL(19,4) NOT NULL COMMENT "IVA dolar"');
		if(!in_array('abonosd', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN abonosd     DECIMAL(19,4) NOT NULL COMMENT "Abonos dolar"');
		if(!in_array('cambiod', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN cambiod     DECIMAL(19,4) NOT NULL COMMENT "Cambio dolar"');
		if(!in_array('reteivad', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN reteivad    DECIMAL(19,4) NOT NULL COMMENT "Retencion IVA dolar"');
		if(!in_array('montasad', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN montasad    DECIMAL(19,4) NOT NULL COMMENT "Montasa dolar"');
		if(!in_array('monredud', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN monredud    DECIMAL(19,4) NOT NULL COMMENT "Monredu dolar"');
		if(!in_array('monadicd', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN monadicd    DECIMAL(19,4) NOT NULL COMMENT "Monadic dolar"');
		if(!in_array('tasad', 	    $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN tasad 	    DECIMAL(19,4) NOT NULL COMMENT "Tasa impuesto dolar"');
		if(!in_array('reducidad', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN reducidad   DECIMAL(19,4) NOT NULL COMMENT "Reducida dolar"');
		if(!in_array('sobretasad', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN sobretasad  DECIMAL(19,4) NOT NULL COMMENT "Sobretasa dolar"');
		if(!in_array('exentod', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN exentod     DECIMAL(19,4) NOT NULL COMMENT "Exento dolar"');
		if(!in_array('rebamontod', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN rebamontod  DECIMAL(19,4) NOT NULL COMMENT "Rebamonto dolar"');
		if(!in_array('preabonod', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN preabonod   DECIMAL(19,4) NOT NULL COMMENT "Preabono dolar"');
		if(!in_array('dolarcambio', $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN dolarcambio DECIMAL(19,4) NOT NULL COMMENT "Tasa dolar"');
		if(!in_array('mascara', 	$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN mascara 	VARCHAR(3)  NULL DEFAULT "VES" COMMENT "Moneda de mascara"');
		if(!in_array('orden',       $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN orden	    VARCHAR(12) NULL DEFAULT NULL  COMMENT "Numero de orden"');

		$campos = $this->db->list_fields('itccli');
		if(!in_array('orden', $campos)) $this->db->query('ALTER TABLE itccli ADD COLUMN orden VARCHAR(12) NULL DEFAULT NULL COMMENT "Numero de orden"');
		
		$campos = $this->db->list_fields('snte');
		if(!in_array('id',  $campos)){
			$this->db->simple_query('ALTER TABLE snte DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE snte ADD UNIQUE INDEX numero (numero)');
			$this->db->simple_query('ALTER TABLE snte ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}
		
		if(!in_array('reparto',  $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN reparto  INT(11)     NULL DEFAULT 0');
		if(!in_array('localiza', $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN localiza VARCHAR(8)  NULL DEFAULT NULL COMMENT "Localizador de Hotel"');
		if(!in_array('parcial',  $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN parcial  CHAR(1)     NULL DEFAULT "N"');
		if(!in_array('prefac',   $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN prefac   VARCHAR(8)  NULL DEFAULT NULL COMMENT "Numero de prefactura"');
		if(!in_array('guia',     $campos)) $this->db->query('ALTER TABLE snte ADD COLUMN guia     VARCHAR(50) NULL DEFAULT NULL COMMENT "Guia de traslado"');

		$campos = $this->db->list_fields('itsnte');
		if(!in_array('lote',     $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN lote     VARCHAR(12)   NULL DEFAULT ""  ');
		if(!in_array('pond',     $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN pond     DECIMAL(17,2) NULL DEFAULT "0" ');
		if(!in_array('ultimo',   $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN ultimo   DECIMAL(17,2) NULL DEFAULT "0" ');
		if(!in_array('standard', $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN standard DECIMAL(17,2) NULL DEFAULT "0" ');
		if(!in_array('dolar',    $campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN dolar    DECIMAL(17,4) NULL DEFAULT "0" ');
		if(!in_array('id_sitems',$campos)) $this->db->query('ALTER TABLE itsnte ADD COLUMN id_sitems INT(11)     NULL DEFAULT "0" ');

		// Tabla de relacion muchos a muchos con sitems
		if(!$this->db->table_exists('sntesite')){
			$mSQL='
			CREATE TABLE sntesite (
				numero  VARCHAR(8)    NULL DEFAULT NULL COMMENT "Numero de pedido",
				factura VARCHAR(8)    NULL DEFAULT NULL COMMENT "Numero de factura",
				codigo  VARCHAR(15)   NULL DEFAULT NULL,
				cana    DECIMAL(10,3) NULL DEFAULT NULL,
				id      INT(11) NOT   NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX numero  (numero),
				INDEX factura (factura)
			)
			ENGINE=MyISAM
			';
			$this->db->query($mSQL);
		}

		// Tabla para leer cortes de consignaciones
		if(!$this->db->table_exists('sntefac')){
			$mSQL='
			CREATE TABLE sntefac (
				numero   VARCHAR(8)      NULL DEFAULT NULL,
				codigo   VARCHAR(15)     NULL DEFAULT NULL,
				desca    VARCHAR(45) NOT NULL DEFAULT "",
				cana     DECIMAL(10,3)   NULL DEFAULT NULL,
				precio   DECIMAL(19,2)   NULL DEFAULT NULL,
				cancorte DECIMAL(10,3)   NULL DEFAULT NULL,
				precorte DECIMAL(19,2)   NULL DEFAULT NULL
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}
	}

}
