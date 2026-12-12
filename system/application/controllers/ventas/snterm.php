<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3a
*/
//notaentrega
class Snterm extends Controller {
	var $mModulo='SNTERM';
	var $titp='Remision';
	var $tits='Remision';
	var $url ='ventas/snterm/';
	var $_url='';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SNTERM', $ventana=0 );
		$this->vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
		if(empty($this->vnega)) $this->vnega='N';
		$this->rm = $this->load->database('remision',TRUE);
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'19V','titulo'=>'Remision','mensaje'=>'Remision','panel'=>'TRANSACCIONES','ejecutar'=>'ventas/snterm','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>1000,'alto'=>600));
		$this->datasis->modintramenu( 900, 600, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array('id'=>'imprimir' ,'img'=>'assets/default/images/print.png','alt' => 'Reimprimir', 'tema'=>'anexos', 'label'=>'Reimprimir Nota'));
		$grid->wbotonadd(array('id'=>'impguia' ,'img'=>'assets/default/images/print.png','alt' => 'Imp. Guia', 'tema'=>'anexos', 'label'=>'Imp. Guia'));
		$grid->wbotonadd(array('id'=>'guiamov' ,'img'=>'images/camion.png','alt' => 'Guia Mov.', 'tema'=>'anexos', 'label'=>'Guia Mov.'));
		
		
		//Imprimir por imp ticket
		$snteticket = $this->datasis->sidapuede('SNTEOTR','SNTETICKET%');
		if($snteticket){
			$grid->wbotonadd(array('id'=>'imprimirt' ,'img'=>'assets/default/images/print.jpeg','alt' => 'Reimprimir', 'tema'=>'anexos', 'label'=>'Reimprimir Recibo'));
		}

		$sidaincluir = $this->datasis->sidapuede('SFAC','INCLUIR%');
		if($sidaincluir){
		
			$grid->wbotonadd(array('id'=>'bccont', 'img'=>'images/cliente.jpg',  'alt' => 'Cambiar Cliente', 'tema'=>'anexos', 'label'=>'Cambiar Cliente'));
		}

		$borra=$this->datasis->sidapuede('SNTE','BORR_REG%');
		if($borra){
			$grid->wbotonadd(array('id'=>'bborra', 'img'=>'images/delete.jpg', 'alt' => 'Anular' , 'tema'=>'anexos', 'label'=>'Anular'));
		}

		$sidadevolu = $this->datasis->sidapuede('SNTEOTR','SNTEDEVOLU%');
		if($sidadevolu){
			$grid->wbotonadd(array('id'=>'bdevolu', 'img'=>'images/regresar.jpg', 'alt' => 'Devolver' , 'tema'=>'anexos', 'label'=>'Devolver'));
		}

		if($this->datasis->sidapuede('SNTE','MODIFICA%') || $this->datasis->sidapuede('SNTE','SNTEMODI%')){
			$grid->wbotonadd(array('id'=>'bcerrar', 'img'=>'images/circulorojo.png', 'alt' => 'Cerrar' , 'tema'=>'anexos', 'label'=>'Cerrar Nota'));
		}
		$grid->wbotonadd(array('id'=>'bactual', 'img'=>'images/aprecios.gif', 'alt' => 'Actualizar Precios', 'tema'=>'anexos', 'label'=>'Actualizar Precios'));
		//$grid->wbotonadd(array('id'=>'bespecial', 'img'=>'images/aprecios.gif', 'alt' => 'Actualizar Tasa', 'tema'=>'anexos', 'label'=>'Actualizar Tasa'));
		$sidaotras = $this->datasis->sidapuede('SNTEOTR','SNTEOTRASF%');
		if($sidaotras){
			$grid->wbotonadd(array('id'=>'botros',  'img'=>'images/repara.png',   'alt' => 'Otras Funciones',      'tema'=>'anexos', 'label'=>'Otras Funciones'));
		}

		//Botones cobro izquierda
		$izqmarca = $this->datasis->sidapuede('SNTEOTR','SNTEMARCAIZQ%');
		if($izqmarca){
			$grid->wbotonadd(array('id'=>'bmarca',  'img'=>'images/acuerdo.png',   'alt' => 'Marcar Para Cobro',      'tema'=>'anexos', 'label'=>'Marcar Para Cobro'));
		}
		$izqpuede = $this->datasis->sidapuede('SNTEOTR','SNTEIZQUIERDA%');
		if($izqpuede){
			$grid->wbotonadd(array('id'=>'bcobro',  'img'=>'images/dinero.png',   'alt' => 'Cobrar NE',      'tema'=>'anexos', 'label'=>'Cobrar NE'));
		}
		/*$grid->wbotonadd(array('id'=>'fimpfac' ,'img'=>'assets/default/images/RD.png','alt' => 'Imp Fac', 'tema'=>'anexos', 'label'=>'Imp Fac'));*/
		$WestPanel = $grid->deploywestp();
		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$sntedolar=$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de notas de entrega con campos dolarizados');
		if($sntedolar<>'S'){
			$adic = array(
				array('id'=>'ffact' , 'title'=>'Convertir en factura'),
				array('id'=>'fedita', 'title'=>'Agregar/Editar registro'),
				array('id'=>'fborra', 'title'=>'Eliminar registro'),
				array('id'=>'fshow' , 'title'=>'Mostrar registro')
			);
		}else{
			$tasa = $this->datasis->tasadolar();
			$adic = array(
				array('id'=>'ffact' , 'title'=>'Convertir en factura'),
				array('id'=>'fedita', 'title'=>'Agregar/Editar Registro/ Tasa $ '.nformat($tasa).''),
				array('id'=>'fborra', 'title'=>'Eliminar registro'),
				array('id'=>'fshow' , 'title'=>'Mostrar registro')
			);
		}

		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';


		$param['WestPanel']    = $WestPanel;
		//$param['EastPanel']  = $EastPanel;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('SNTERM', 'JQ');
		$param['otros']        = $this->datasis->otros('SNTERM', 'JQ');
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

		//Para el uso de agencias
		$agencias = $this->datasis->traevalor('AGENCIAS','Permite el uso de agencias');
		$agcodusu = $this->rm->escape($this->session->userdata('usuario'));
		$usucod	  = $this->session->userdata('usuario');
		if($agencias != 'S'){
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
		}else{
			$bodyscript .= '
			function snteadd(){
				$.post("'.site_url($this->url.'validaagencia').'", function(data){
					var json = JSON.parse(data);
					if (json.canavend == 0 && json.canaalma == 0){
						alert("El usuario '.$usucod.' no tiene almacenes y/o vendedores registrados en alguna agencia");
					}else{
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
					}
				})
			};';

		}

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
			$("#imprimir").hide();
			$("#fimpfac").hide();
			$("#impguia").hide();
			$("#imprimirt").hide();
			$("#bborra").hide();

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
					$("#fimpfac").show();
					$("#impguia").show();
					$("#imprimirt").show();
					$("#bborra").show();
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
				$("#guiamov").show();
				$("#bactual").show();
				$("#bccont").show();
				$("#botros").show();
				$("#bcobro").show();
				$("#bmarca").show();
				$("#bdevolu").show();
			}else{
				$("#bffact").hide();
				$("#guiamov").hide();
				$("#bactual").hide();
				$("#bccont").hide();
				$("#botros").hide();
				$("#bcobro").hide();
				$("#bmarca").hide();
				$("#bdevolu").hide();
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
			$("#guiamov").hide();
			$("#bcerrar").hide();
			$("#bactual").hide();
			$("#bccont").hide();
			$("#imprimir").hide();
			$("#fimpfac").hide();
			$("#impguia").hide();
			$("#imprimirt").hide();
			$("#bborra").hide();
			$("#botros").hide();
			$("#bcobro").hide();
			$("#bmarca").hide();
			$("#bdevolu").hide();
		';

		$bodyscript .= '
		$("#bborra").click(function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				xestatus = "del";
				if(confirm(" Seguro desea anular la nota?")){
					var ret    = $("'.$ngrid.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'eliminar').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								$.prompt("Registro eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								apprise(json.mensaje);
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
		});';

		$bodyscript .= '
		$("#bcerrar").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(id.length>0){
				var r = confirm("Esta operacion es irreversible, Seguro desea cerrar la nota?");
				if(r == true){
					$.post("'.site_url($this->url.'cierrasnte/').'/"+id,
					function(data){
						try{
							var json = JSON.parse(data);
							if(json.status == "A"){
								$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
							}else if(json.status == "C"){
								apprise("La nota tiene abonos, no pudo ser cerrada");
							}else{
								apprise("Registro no se puede cambiar");
							}
						}catch(e){
							apprise("Registro no se puede cambiar");
						}
						grid.trigger("reloadGrid",[{current:true}]);
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione una nota de entrega</h1>");
			}
		});';

		// Actualiza precios al dia
		/*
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
		*/

		// Cambia los precios segun el valor del dolar
		$tasahoy = $this->datasis->tasadolar();
		$fechah  = date('Y-m-d');
		$bodyscript .= '

		$("#bactual").click(function(){

			var ids = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			$.prompt( "<h1>Modificar precios seg&uacute;n tasa de Cambio:</h1><center><table><tr><td>Fecha:</td><td><div style=\'text-align: left\'><input class=\'inputnum\' type=\'date\' id=\'mfecha\' name=\'mfecha\' value='.$fechah.' maxlengh=\'10\' size=\'15\' autocomplete=\'off\'></div></td><td>Tasa Dolar:</td><td><div style=\'text-align: center\'><input class=\'inputnum\' type=\'text\' id=\'mtasa\' name=\'mtasa\' value='.$tasahoy.' maxlengh=\'10\' size=\'15\' autocomplete=\'off\'></div></td></tr></table></center>",
			{
				buttons: { "Aplicar": true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						if(f.mcambio==1){
							apprise("Para una tasa de 1 no es necesario hacer nada!!");
						}else if(f.mcambio == 0){
							apprise("<h1>Cancelado</h1>Tasa = 0 ");
						}else{


										$.ajax({
											url: "'.site_url('ajax/actualizabs2/').'",
											type: "POST",
											dataType: "json",
											async: false,
											data: {id: ids, fecha: f.mfecha},
											success:
											function(data){
												location.reload();
											}
										});
						}
					}
				}
			});
			$("#mcambio").focus();

			$("#mfecha").change(function(){
				var texto  = $("#mfecha").val();
				var fecdoc = texto.split("/").reverse().join("-");

				$.ajax({
					url: "'.site_url('ventas/snterm/tasafechasgser/').'",
					dataType: "json",
					type: "POST",
					data: {"fecha": fecdoc},
					success: function(data){
						dolar = data.dolar;
						euro  = data.euro;
						peso  = data.peso;
						$("#mtasa").val(dolar);

					}
				});
			});

		});
		';

		// Cambia los precios segun el aumento de tasa
		$tasahoy = $this->datasis->tasadolar();
		$fechah  = date('Y-m-d');
		$bodyscript .= '

		$("#bespecial").click(function(){

			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');

			$.prompt( "<h1>Modificar precios seg&uacute;n tasa de Cambio:</h1><center><table><tr></div></td><td>Tasa Dolar:</td><td><div style=\'text-align: center\'><input class=\'inputnum\' type=\'text\' id=\'mtasa\' name=\'mtasa\' value='.$tasahoy.' maxlengh=\'10\' size=\'15\' autocomplete=\'off\'></div></td></tr></table></center>",
			{
				buttons: { "Aplicar": true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						if(f.mcambio==1){
							apprise("Para una tasa de 1 no es necesario hacer nada!!");
						}else if(f.mcambio == 0){
							apprise("<h1>Cancelado</h1>Tasa = 0 ");
						}else{


										$.ajax({
											url: "'.site_url('ajax/actualizabs3/').'",
											type: "POST",
											dataType: "json",
											async: false,
											data: {id: id, tasa: f.mtasa},
											success:
											function(data){
												location.reload();
											}
										});
						}
					}
				}
			});
			$("#mcambio").focus();

			$("#mfecha").change(function(){
				var texto  = $("#mfecha").val();
				var fecdoc = texto.split("/").reverse().join("-");

				$.ajax({
					url: "'.site_url('ventas/snterm/tasafechasgser/').'",
					dataType: "json",
					type: "POST",
					data: {"fecha": fecdoc},
					success: function(data){
						dolar = data.dolar;
						euro  = data.euro;
						peso  = data.peso;
						$("#mtasa").val(dolar);

					}
				});
			});

		});
		';

		//Marca NE para guia de movilizacion
		$bodyscript .= '
		$("#guiamov").click( function(){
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

				$.prompt("<h1>Marcar Notas Para Guia de Movilizacion? </h1>",{
					buttons: { "Proceder": true, "Cancelar": false },
					submit: function(e,v,m,f){
						if(v){
							$.ajax({
								url:  "'.site_url($this->url.'marcaguiamov').'",
								type: "POST",dataType: "json",
								data: {"ids":id},
								success: function(data){
									alert(data.msj);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}
							});
						}
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione una nota de entrega</h1>");
			}
		});';

		// Marca NE para cobro izquierda
		$bodyscript .= '
		$("#bmarca").click( function(){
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

				$.prompt("<h1>Marcar Notas Para Cobro? </h1>",{
					buttons: { "Proceder": true, "Cancelar": false },
					submit: function(e,v,m,f){
						if(v){
							$.ajax({
								url:  "'.site_url($this->url.'marcarne').'",
								type: "POST",dataType: "json",
								data: {"ids":id},
								success: function(data){
									alert(data.msj);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}
							});
						}
					}
				});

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
									url:  "'.site_url('ajax/buscascli').'",
									type: "POST",dataType: "json",
									data: {"q":req.term, "solo":"C"},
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
						$.prompt("<h1>La nota de entrega "+ret.numero+" ya esta facturada</h1>");
						return false;
					}
					if(cod_cli!=ret.cod_cli){
						$.prompt("<h1>La nota de entrega seleccionadas no son de un mismo cliente</h1>");
						return false;
					}
					if(ret.cxcizq == "S"){
						$.prompt("<h1>La nota de entrega seleccionadas no son facturables</h1>");
						return false;
					}




					/*Funcion para verficiar si estan actualizados los precios aqui*/
					$.post("'.site_url($this->url.'cxc_abona').'/"+id[i]+"", function(data){
						var json = JSON.parse(data);
						if (json.cxc == "S"){
							alert("La N.E. posee abonos, la misma no puede ser facturada");
						}else{
							/*verifica si los precios estan actualizados aqui*/
							if (json.prec == "S"){
							$.post("'.site_url('ventas/sfac/creafromsnters/N').'/"+id.join("-")+"/create",
							function(data){
								$("#ffact").html(data);
								$("#ffact").dialog( "open" );
								bloqueo();
							});
						}else{


							if(confirm("La Nota No tiene Los Precios Actualizados,Desea Continuar?")){
								$.post("'.site_url('ventas/sfac/creafromsnters/N').'/"+id.join("-")+"/create",
								function(data){
									$("#ffact").html(data);
									$("#ffact").dialog( "open" );
									bloqueo();
								});

							}




						}
						}
					});


				}







			}else{
				$.prompt("<h1>Por favor Seleccione una nota de entrega</h1>");
			}
		});';
		
		//Print FC
		$bodyscript .='
		$("#fimpfac").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				if(confirm(" Seguro desea imprimir la facturar?")){
					$.ajax({
						type: "POST",
						dataType: "json",
						url: "'.base_url().$this->url.'facturarnota",
						data: {"id": id},
						success: function(data){
							if(data.msj=="A"){
								var idsfac = data.idsfac;
								if(confirm("Desea imprimir en PDF?")){
									'.$this->datasis->jwinopen(site_url('formatos/descargar/FACRMPDF').'/\'+idsfac').';
								}else{
									'.$this->datasis->jwinopen(site_url('formatos/descargartxt/FACTURARM').'/\'+idsfac').';
								}
							}else{
								apprise(data.msj);
							}
						}
					});
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';

		//Imprime Guia Movilizacion
		$bodyscript .='
		$("#impguia").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(id.length>0){
				var ret;
				ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(ret.guiamov == null || ret.guiamov == ""){
					$.prompt("<h1>La nota de entrega "+ret.numero+" no tiene guia</h1>");
					return false;
				}else{
					window.open(\''.site_url('formatos/ver/SNTEGUIAR').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
				}
			}else{
				$.prompt("<h1>Por favor Seleccione una nota de entrega</h1>");
			}
		});';

		$ccana = $this->datasis->dameval("SELECT (LENGTH(COALESCE(txt,''))) AS v FROM formatos WHERE nombre='SNTE'");
		$ccana = intval($ccana);
		$sntedolar=$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de notas de entrega con campos dolarizados');

		//Impresion en Bolivares
		if($sntedolar<>'S'){
			$bodyscript .='
			$("#imprimir").click( function(){
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					var btns= { };
					var addi = '.(($ccana>0)? "'<p style=\'text-align:center;font-size:1.4em\'>Formato texto: <input type=\'checkbox\' name=\'ctexto\' value=\'S\' title=\'Selecciona formato texto para imprimir en matriz de puntos\'></p>'": "''").';

					if(ret.factura != null && ret.factura != false){
						btns={ "Con precios": "N","Sin precios":"S", Factura: "F" };
					}else{
						btns={ "Con precios": "N","Sin precios":"S"};
					}

					$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>"+addi,{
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
										window.open(\''.site_url('formatos/ver/SNTERM').'/\'+id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
								}else{
										window.open(\''.site_url('formatos/descargartxt/SNTERM').'/\'+id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
								}
							}else{
								if(datapos=="N"){
									window.open(\''.site_url('formatos/ver/SNTERM').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
								}else{
									window.open(\''.site_url('formatos/descargartxt/SNTERM').'/\'+id+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
								}
							}
						}
					});

				}else{
					$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
				}
			});';
		}

		//Impresion en Dolares
		if($sntedolar=='S'){
			$cana=$this->datasis->decimalesdolar();
			$bodyscript .='
			$("#imprimir").click( function(){
				var civa = confirm("Desea imprimir la nota con IVA?");
				if(civa==false){
					var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
						var btns= { };
						var addi = '.(($ccana>0)? "'<p style=\'text-align:center;font-size:1.4em\'>Formato texto: <input type=\'checkbox\' name=\'ctexto\' value=\'S\' title=\'Selecciona formato texto para imprimir en matriz de puntos\'></p>'": "''").';
						var addd = '.(($ccana>0)? "'<p style=\'text-align:center;font-size:1.4em\'>Dolares: <input type=\'checkbox\' name=\'dtexto\' value=\'S\' title=\'Selecciona para imprimir en dolares\'></p>'": "''").';
						var add  = addi+addd;
						if(ret.factura != null && ret.factura != false){
							btns={ "Con precios": "N","Sin precios":"S", Factura: "F" };
						}else{
							btns={ "Con precios": "N","Sin precios":"S"};
						}

						$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>"+add,{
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
											window.open(\''.site_url('formatos/ver/SNTERM').'/\'+id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
									}else{
											window.open(\''.site_url('formatos/descargartxt/SNTERM').'/\'+id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
									}
								}else{
									if (typeof f.dtexto !== \'undefined\'){
										if(datapos=="N"){
											var cana = '.$cana.';
											window.open(\''.site_url('formatos/ver/SNTERM').'/\'+id+"/D"+"/"+cana+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}else{
											window.open(\''.site_url('formatos/descargartxt/SNTERM').'/\'+id+"/D"+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}
									}else{
										if(datapos=="N"){
										var cana = '.$cana.';
											window.open(\''.site_url('formatos/ver/SNTERM').'/\'+id+"/B"+"/"+cana+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}else{
											window.open(\''.site_url('formatos/descargartxt/SNTERM').'/\'+id+"/B"+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}
									}
								}
							}
						});

					}else{
						$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
					}
				}else{
					var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
						var btns= { };
						var addi = '.(($ccana>0)? "'<p style=\'text-align:center;font-size:1.4em\'>Formato texto: <input type=\'checkbox\' name=\'ctexto\' value=\'S\' title=\'Selecciona formato texto para imprimir en matriz de puntos\'></p>'": "''").';
						var addd = '.(($ccana>0)? "'<p style=\'text-align:center;font-size:1.4em\'>Dolares: <input type=\'checkbox\' name=\'dtexto\' value=\'S\' title=\'Selecciona para imprimir en dolares\'></p>'": "''").';
						var add  = addi+addd;
						if(ret.factura != null && ret.factura != false){
							btns={ "Con precios": "N","Sin precios":"S", Factura: "F" };
						}else{
							btns={ "Con precios": "N","Sin precios":"S"};
						}

						$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>"+add,{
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
											window.open(\''.site_url('formatos/ver/SNTERM').'/\'+id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
									}else{
											window.open(\''.site_url('formatos/descargartxt/SNTERM').'/\'+id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
									}
								}else{
									if (typeof f.dtexto !== \'undefined\'){
										if(datapos=="N"){
											var cana = '.$cana.';
											window.open(\''.site_url('formatos/ver/SNTERM').'/\'+id+"/D"+"/"+cana+"/I", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}else{
											window.open(\''.site_url('formatos/descargartxt/SNTERM').'/\'+id+"/D"+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}
									}else{
										if(datapos=="N"){
										var cana = '.$cana.';
											window.open(\''.site_url('formatos/ver/SNTERM').'/\'+id+"/B"+"/"+cana+"/I", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}else{
											window.open(\''.site_url('formatos/descargartxt/SNTERM').'/\'+id+"/B"+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}
									}
								}
							}
						});

					}else{
						$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
					}
				}
			});';
		}

		//Imprime recibo
		$bodyscript .= '
		$("#imprimirt").click(function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = jQuery("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var civa = confirm("Desea imprimir en Dolares?");
				if(civa==false){
					'.$this->datasis->jwinopen(site_url('formatos/descargartxt/SNTERECIBO').'/\'+id+\'/N\'+\'/B\'').';
				}else{
					'.$this->datasis->jwinopen(site_url('formatos/descargartxt/SNTERECIBO').'/\'+id+\'/N\'+\'/D\'').';
				}
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 580, width: 800, modal: true, closeOnEscape: false,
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/SNTERM').'/\'+res.id+\'/id\'').';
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

		// Otras funciones
		/*
		$bodyscript .= '
		$("#botros").click( function(){
			var idd= $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(idd){
				$.post("'.site_url($this->url.'otrasfunciones').'/"+id+"",
					function(data){
						$("#fshow").dialog( {height: 310, width: 500, title: "Otras Funciones"} );
						$("#fshow").html(data);
						$("#fshow").dialog( "open" );

				})
			}else{
				$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
			}

		});'; */

		$bodyscript .= '
		$("#botros").click( function(){
			var idd= $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(idd){
				$.post("'.site_url($this->url.'othersfunctions').'/"+id+"",
					function(data){
						$("#fshow").dialog( {height: 550, width: 750, title: "Otras Funciones"} );
						$("#fshow").html(data);
						$("#fshow").dialog( "open" );

				})
			}else{
				$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
			}

		});';

		// Cobro de NE
		$bodyscript .= '
		$("#bcobro").click( function(){
			var idd= $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(idd){
				$.post("'.site_url($this->url.'cobrodene').'/"+id+"",
					function(data){
						$("#fshow").dialog( {height: 590, width: 800, title: "Cobro de NE"} );
						$("#fshow").html(data);
						$("#fshow").dialog( "open" );

				})
			}else{
				$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
			}
		});';

		// Cobro de NE
		$bodyscript .= '
		$("#bdevolu").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.post("'.site_url($this->url.'validadev').'/"+id+"", function(data){
					var json = JSON.parse(data);

					if(json.tipo=="D"){
						alert("No puede devolver una devolucion");
						return false;
					}

					if(json.dev=="S"){
						alert("La nota se encuentra ya devuelta en su totalidad");
						return false;
					}

					if(json.factura=="S"){
						alert("La nota se encuentra facturada");
						return false;
					}

					if(json.smov=="S"){
						alert("La nota se encuentra en smov, no puede ser devuelta");
						return false;
					}

					if(json.abizq=="S"){
						alert("La nota presenta abonos");
						return false;
					}

					if(json.smovizq!="S"){
						alert("La nota no se encuentra en cxc");
						return false;
					}

					var ret = $("'.$ngrid.'").getRowData(id);
					$.post("'.site_url($this->url.'dataedit').'/"+id+"/D"+"/create",
						function(data){
							$("#fedita").dialog( {height: 590, width: 800, title: "Cobro de NE"} );
							$("#fedita").html(data);
							$("#fedita").dialog( "open" );
							itdevolver(ret.numero);
						})
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
			}
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}
	
	//Print FC false
	function facturarnota(){
		$mSQL = "TRUNCATE TABLE remision.sfac";
		$this->rm->query($mSQL);
		
		$mSQL = "TRUNCATE TABLE remision.sitems";
		$this->rm->query($mSQL);
		
		$data = array();
		$data['msj'] = 'A';
		
		//Get values
		$id 	= $this->input->post('id');
		$dbid	= $this->db->escape($id);
		
		//Get number
		$mSQL 	= "SELECT numero, cod_cli FROM snte WHERE id = ${dbid}";
		$rows	= $this->datasis->damerowr($mSQL);
		$numero = trim($rows['numero']);
		$codcli = trim($rows['cod_cli']);
		
		//Get client data
		$dbcodcli	= $this->db->escape($codcli);
		$mSQL		= "SELECT rifci, zona FROM scli WHERE cliente = ${dbcodcli}";
		$rowscli	= $this->datasis->damerow($mSQL);
		$rifci		= trim($rowscli['rifci']);
		$zona		= trim($rowscli['zona']);
		
		//Get itsnte data
		$dbnumero 	= $this->db->escape($numero);
		$mSQL		= "SELECT SUM(cana) AS canaitems, COUNT(*) AS items FROM itsnte WHERE numero = ${dbnumero}";
		$rowsitems	= $this->datasis->damerow($mSQL);
		$canaitems	= floatval($rowsitems['canaitems']);
		$items		= floatval($rowsitems['items']);
		
		//Check if tables exist
		if(!$this->rm->table_exists('sfac')){
			$mSQL = "CREATE TABLE `sfac` (
				`tipo_doc` CHAR(1) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`numero` VARCHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`fecha` DATE NOT NULL DEFAULT '0000-00-00',
				`vence` DATE NULL DEFAULT NULL,
				`vd` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`cod_cli` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`sclisucu` INT(11) NULL DEFAULT NULL,
				`rifci` VARCHAR(13) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`nombre` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`direc` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`dire1` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`orden` VARCHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`referen` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`iva` DECIMAL(12,2) NULL DEFAULT NULL,
				`inicial` DECIMAL(12,2) NULL DEFAULT NULL,
				`totals` DECIMAL(22,2) NULL DEFAULT NULL,
				`totalg` DECIMAL(22,2) NULL DEFAULT NULL,
				`status` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`observa` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`observ1` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`devolu` DECIMAL(17,2) NULL DEFAULT NULL,
				`cajero` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`almacen` VARCHAR(4) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`peso` DECIMAL(17,2) NULL DEFAULT NULL,
				`factura` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`pedido` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`estampa` DATE NULL DEFAULT NULL,
				`hora` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`nfiscal` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`zona` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`ciudad` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`comision` DECIMAL(17,2) NULL DEFAULT NULL,
				`pagada` DATE NULL DEFAULT NULL,
				`sepago` CHAR(1) NOT NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`dias` DECIMAL(8,2) NULL DEFAULT '0.00',
				`fpago` DATE NULL DEFAULT '0000-00-00',
				`comical` DECIMAL(17,2) NOT NULL DEFAULT '0.00',
				`exento` DECIMAL(19,2) NULL DEFAULT NULL,
				`tasa` DECIMAL(19,2) NULL DEFAULT NULL,
				`reducida` DECIMAL(19,2) NULL DEFAULT NULL,
				`sobretasa` DECIMAL(17,2) NULL DEFAULT NULL,
				`montasa` DECIMAL(17,2) NULL DEFAULT NULL,
				`monredu` DECIMAL(17,2) NULL DEFAULT NULL,
				`monadic` DECIMAL(17,2) NULL DEFAULT NULL,
				`notcred` DECIMAL(17,2) NULL DEFAULT NULL,
				`fentrega` DATE NULL DEFAULT NULL,
				`fpagom` DATE NULL DEFAULT NULL,
				`fdespacha` DATE NULL DEFAULT NULL,
				`udespacha` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`numarma` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`maqfiscal` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`dmaqfiscal` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`nromanual` VARCHAR(14) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fmanual` DATE NULL DEFAULT NULL,
				`modificado` TIMESTAMP NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`reiva` DECIMAL(17,2) NULL DEFAULT NULL,
				`creiva` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`freiva` DATE NULL DEFAULT NULL,
				`ereiva` DATE NULL DEFAULT NULL,
				`vexenta` CHAR(1) NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`certificado` VARCHAR(32) NULL DEFAULT NULL COMMENT 'Certificado de exencion de IVA' COLLATE 'latin1_swedish_ci',
				`maestra` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`sprv` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`entregado` DATE NULL DEFAULT NULL,
				`comiadi` DECIMAL(10,2) NULL DEFAULT '0.00',
				`upago` INT(10) NULL DEFAULT NULL,
				`manual` CHAR(50) NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`reparto` INT(11) NULL DEFAULT '0',
				`embalada` CHAR(1) NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`fembalada` DATETIME NULL DEFAULT NULL,
				`rcobro` INT(11) NULL DEFAULT '0',
				`descuento` DECIMAL(10,2) NULL DEFAULT '0.00',
				`descu1` DECIMAL(10,2) NULL DEFAULT '0.00',
				`descu2` DECIMAL(10,2) NULL DEFAULT '0.00',
				`descu3` DECIMAL(10,2) NULL DEFAULT '0.00',
				`pagacon` DECIMAL(10,2) NULL DEFAULT '0.00',
				`basecomi` DECIMAL(17,2) NULL DEFAULT '0.00',
				`repcob` CHAR(2) NULL DEFAULT NULL COMMENT 'Cobro en reparto' COLLATE 'latin1_swedish_ci',
				`bultos` INT(10) NULL DEFAULT '0',
				`entregable` CHAR(1) NULL DEFAULT 'S' COMMENT 'Si la factura se puede entregar o repartir' COLLATE 'latin1_swedish_ci',
				`spre` VARCHAR(8) NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`prepara` VARCHAR(1) NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`imprepa` VARCHAR(1) NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`totalcana` DECIMAL(13,3) NULL DEFAULT '0.000',
				`renglones` INT(11) NULL DEFAULT '0',
				`reduiva` DECIMAL(10,2) NULL DEFAULT '0.00',
				`redumonto` DECIMAL(10,2) NULL DEFAULT '0.00',
				`rebamonto` DECIMAL(19,2) NULL DEFAULT NULL,
				`cambio` DECIMAL(18,2) NULL DEFAULT NULL,
				`fprepa` DATETIME NULL DEFAULT NULL COMMENT 'Hora de Preparacion',
				`fimpre` DATETIME NULL DEFAULT NULL COMMENT 'Hora de impresion de hoja de picking',
				`moneda` VARCHAR(3) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`dolar` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`dolarcambio` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`aprobado` VARCHAR(1) NULL DEFAULT NULL COMMENT '(N)No aprobado, (S)Si aprobado' COLLATE 'latin1_swedish_ci',
				`crediaprueba` VARCHAR(1) NULL DEFAULT NULL COMMENT '(N)No aprobado, (S)Si aprobado' COLLATE 'latin1_swedish_ci',
				`ivad` DECIMAL(19,4) NOT NULL COMMENT 'IVA dolar',
				`iniciald` DECIMAL(19,4) NOT NULL COMMENT 'Inicial dolar',
				`totalsd` DECIMAL(19,4) NOT NULL COMMENT 'Subtotal dolar',
				`totalgd` DECIMAL(19,4) NOT NULL COMMENT 'Total dolar',
				`comicald` DECIMAL(19,4) NOT NULL COMMENT 'Comision dolar',
				`exentod` DECIMAL(19,4) NOT NULL COMMENT 'Exento dolar',
				`tasad` DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar',
				`reducidad` DECIMAL(19,4) NOT NULL COMMENT 'Reducida dolar',
				`sobretasad` DECIMAL(19,4) NOT NULL COMMENT 'Sobre tasa dolar',
				`montasad` DECIMAL(19,4) NOT NULL COMMENT 'Montasa dolar',
				`monredud` DECIMAL(19,4) NOT NULL COMMENT 'Monredu dolar',
				`monadicd` DECIMAL(19,4) NOT NULL COMMENT 'Monadic dolar',
				`reivad` DECIMAL(19,4) NOT NULL COMMENT 'Retencion IVA dolar',
				`comiadid` DECIMAL(19,4) NOT NULL COMMENT 'Comision adicional dolar',
				`pagacond` DECIMAL(19,4) NOT NULL COMMENT 'Pagacon dolar',
				`basecomid` DECIMAL(19,4) NOT NULL COMMENT 'Base comision dolar',
				`guia` VARCHAR(50) NULL DEFAULT NULL COMMENT 'Guia de traslado' COLLATE 'latin1_swedish_ci',
				`unidades` INT(11) NULL DEFAULT '0' COMMENT 'Cantidad de unidades',
				`envmail` CHAR(1) NULL DEFAULT 'N' COMMENT 'Si se envio por email' COLLATE 'latin1_swedish_ci',
				`tipofac` CHAR(1) NULL DEFAULT 'I' COMMENT 'Tipo de factura Inv, Serv, Mix' COLLATE 'latin1_swedish_ci',
				`mandatario` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`percepcion` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`igtf` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`aumento` DECIMAL(10,2) NULL DEFAULT '0.00',
				`descpagodivi` CHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Aplica descuento con divisa' COLLATE 'latin1_swedish_ci',
				`origen` CHAR(10) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`numorigen` CHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `numero` (`tipo_doc`, `numero`) USING BTREE,
				INDEX `fecha` (`fecha`) USING BTREE,
				INDEX `cliente` (`cod_cli`) USING BTREE,
				INDEX `factura` (`numero`) USING BTREE,
				INDEX `transaccion` (`transac`) USING BTREE,
				INDEX `pedido` (`pedido`) USING BTREE,
				INDEX `sepago` (`sepago`) USING BTREE,
				INDEX `modificado` (`modificado`) USING BTREE,
				INDEX `afectado` (`factura`) USING BTREE,
				INDEX `maestra` (`maestra`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			
			$this->rm->query($mSQL);
		}
		
		if(!$this->rm->table_exists('sitems')){
			$mSQL = "CREATE TABLE `sitems` (
				`tipoa` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`numa` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`codigoa` CHAR(15) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`desca` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`cana` DECIMAL(12,3) NULL DEFAULT NULL,
				`preca` DECIMAL(18,2) NULL DEFAULT NULL,
				`tota` DECIMAL(18,2) NULL DEFAULT NULL,
				`iva` DECIMAL(6,2) NULL DEFAULT NULL,
				`fecha` DATE NULL DEFAULT NULL,
				`vendedor` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`costo` DECIMAL(18,2) NULL DEFAULT NULL,
				`ultimo` DECIMAL(18,2) NULL DEFAULT NULL,
				`pos` INT(3) NULL DEFAULT NULL,
				`pvp` DECIMAL(18,2) NULL DEFAULT NULL,
				`comision` DECIMAL(5,2) NULL DEFAULT NULL,
				`cajero` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`mostrado` DECIMAL(18,2) NULL DEFAULT NULL,
				`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`estampa` DATE NULL DEFAULT NULL,
				`hora` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`despacha` CHAR(1) NULL DEFAULT 'S' COLLATE 'latin1_swedish_ci',
				`flote` DATE NULL DEFAULT '0000-00-00',
				`precio4` DECIMAL(18,2) NULL DEFAULT '0.00',
				`detalle` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fdespacha` DATE NULL DEFAULT NULL,
				`udespacha` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				`combo` CHAR(15) NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`descuento` CHAR(12) NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`descu` DECIMAL(10,2) NULL DEFAULT '0.00',
				`lote` INT(11) NULL DEFAULT '0',
				`bonifica` DECIMAL(15,3) NULL DEFAULT '0.000',
				`modificado` TIMESTAMP NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id_sfac` INT(11) NULL DEFAULT NULL,
				`recurso` VARCHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`upago` DATE NULL DEFAULT NULL,
				`contrato` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`barra` VARCHAR(15) NULL DEFAULT NULL COMMENT 'Cod de barras por el que paso el producto en el POS' COLLATE 'latin1_swedish_ci',
				`clase` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`comanda` INT(11) NULL DEFAULT '0' COMMENT 'Numero de comanda a la cocina',
				`precad` DECIMAL(18,4) NULL DEFAULT '0.0000' COMMENT 'Preca dolar',
				`totad` DECIMAL(18,4) NULL DEFAULT '0.0000' COMMENT 'Total dolar',
				`costod` DECIMAL(18,4) NULL DEFAULT '0.0000' COMMENT 'Costo dolar',
				`dolarcambio` DECIMAL(20,6) NULL DEFAULT '0.000000',
				`ultimod` DECIMAL(19,4) NOT NULL COMMENT 'Ultimo precio compra dolar',
				`pvpd` DECIMAL(19,4) NOT NULL COMMENT 'PVP dolar',
				`mostradod` DECIMAL(19,4) NOT NULL COMMENT 'Precio umostrado dolar',
				`precio4d` DECIMAL(19,4) NOT NULL COMMENT 'Precio4 dolar',
				`despost` VARCHAR(1) NULL DEFAULT NULL COMMENT '(E)Entregado, (P)Posterior' COLLATE 'latin1_swedish_ci',
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`tipoa`, `numa`) USING BTREE,
				INDEX `codigo` (`codigoa`) USING BTREE,
				INDEX `fecha` (`fecha`) USING BTREE,
				INDEX `transac` (`transac`) USING BTREE,
				INDEX `despacha` (`despacha`) USING BTREE,
				INDEX `modificado` (`modificado`) USING BTREE,
				INDEX `numa` (`numa`) USING BTREE,
				INDEX `sfac` (`id_sfac`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
		}
		
		//Fill table sfac
		$dbname = $this->db->database;
		//$mSQL = "SELECT MAX(numero) FROM $dbname.nsfac";
		//$nmfc = $this->datasis->dameval($mSQL);
		$nmfc   = $this->datasis->fprox_numero('ntramp');
		$nmfc   = str_pad($nmfc, 8,'0', STR_PAD_LEFT);
		
		$mSQL = "INSERT INTO remision.sfac (tipo_doc, numero, fecha, vence, vd, cod_cli, rifci, nombre, direc, referen, iva, totals, totalg, cajero,
		almacen, peso, usuario, estampa, hora, transac, zona, sepago, exento, tasa, reducida, sobretasa, montasa, monredu, monadic, vexenta,
		maestra, manual, entregable, prepara, imprepa, totalcana, renglones, dolarcambio, ivad, totalsd, totalgd, exentod, tasad,  
		reducidad, sobretasad, montasad, monredud, monadicd, unidades, envmail, tipofac, inicial, reiva, upago)
		SELECT 'F', '$nmfc', fecha, fecha, vende, cod_cli, '$rifci', nombre, dir_cli, 'C', impuesto, stotal, gtotal, cajero, almacen,
		peso, usuario, estampa, hora, transac, '$zona', 'N', 0, impuesto, 0, 0, stotal, 0, 0, 'N', '$nmfc', 'N', 'S', 'N', 'N', '$canaitems',
		'$items', dolarcambio, impuestod, stotald, gtotald, 0, impuestod, 0, 0, stotald, 0, 0, '$canaitems', 'N', 'I', 0, 0, 0
		FROM snte
		WHERE id = ${dbid}
		";
		
		$this->rm->query($mSQL);
		
		//Fill table sitems
		$dbnmfc = $this->db->escape($nmfc);
		
		$mSQL = "INSERT INTO remision.sitems (tipoa, numa, codigoa, desca, cana, preca, tota, iva, fecha, vendedor, costo, ultimo, pvp, usuario, estampa, hora,
		transac, despacha, precio4, id_sfac, precad, totad, costod, ultimod, pvpd, mostradod, precio4d, dolarcambio)
		SELECT 'F', '$nmfc', a.codigo, a.desca, a.cana, a.precio, a.importe, a.iva, b.fecha, b.vende, a.ultimo, a.ultimo, c.precio1, b.usuario, 
		b.estampa, b.hora, a.transac, 'N', c.precio4, d.id, a.preciod, a.imported, a.ultimod, a.ultimod, c.preciod1, a.imported, c.preciod4, 
		b.dolarcambio
		FROM itsnte AS a
		JOIN snte AS b ON a.numero = b.numero
		JOIN $dbname.sinv AS c ON a.codigo = c.codigo
		JOIN sfac AS d ON d.numero = $nmfc
		WHERE a.numero = ${dbnumero}
		";
		
		$this->rm->query($mSQL);
		
		$mSQL 	= "SELECT id FROM remision.sfac WHERE numero = ${dbnmfc}";
		$id		= $this->datasis->damevalr($mSQL);
		
		$data['idsfac'] = $id;
		
		echo json_encode($data);
	}

	//Busca la tasa
	function buscatasa(){
		$fecha = $this->input->post('fecha');
		$data = array();
		$data['tasa'] = $this->datasis->tasadolarfecha($fecha);
		echo json_encode($data);
	}

	//fecha cambio dolar
	function tasafechasgser(){
		// Array paso json
		$data  = array();

		//Valores
		$fecharecibida = $this->input->post('fecha');
		//$dbfecha = $this->rm->escape($fecharecibida);


		//Formatea fecha
		//$date=date_create("$fecharecibida");
		//$fecha = date_format($date,"Y-m-d");
		$fecha = $fecharecibida;

		//Query
		$mSQL = "SELECT
			IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'USD' LIMIT 1) IS NULL,
			(SELECT cambio FROM monecam WHERE fecha < '$fecha' AND moneda = 'USD' ORDER BY fecha DESC LIMIT 1),
			(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'USD' LIMIT 1)) AS cambio
			FROM monecam
			LIMIT 1
		";

		$cambiod = $this->datasis->dameval($mSQL);
		if(empty($cambiod))$cambiod = 0;



		$data['dolar'] = $cambiod;


		echo json_encode($data);
	}

	//******************************************************************
	// VALIDA QUE EL USUARIO ESTE EN ALGUNA AGENCIA
	//
	function validaagencia(){
		$agcodusu = $this->rm->escape($this->session->userdata('usuario'));

		//Consulta vendedores
		$mSQL = '
		SELECT COUNT(*) FROM vend AS a
		JOIN agenciasvend AS b ON a.vendedor = b.codvend
		JOIN agenciasusu AS c ON c.codagen = b.codagen
		WHERE tipo!="I" AND c.codusu = '.$agcodusu.'
		ORDER BY vendedor
		';
		$canavend = $this->datasis->dameval($mSQL);

		//Consulta almacenes
		$mSQL = '
		SELECT COUNT(*) FROM caub AS a
		JOIN agenciasalma AS b ON a.ubica = b.codalma
		JOIN agenciasusu AS c ON c.codagen = b.codagen
		WHERE gasto<>"S" AND invfis="N" AND c.codusu = '.$agcodusu.'
		ORDER BY ubica
		';
		$canaalma = $this->datasis->dameval($mSQL);

		//Devuelve datos al json
		$data = array();
		$data['canavend'] = $canavend;
		$data['canaalma'] = $canaalma;
		echo json_encode($data);
	}

	//******************************************************************
	//Validacion previa a devolver NE
	//
	function validadev($id){
		//Valores
		$dbid   = $this->rm->escape($id);
		$dbtipo = $this->datasis->damevalr('SELECT tipo FROM snte WHERE id='.$dbid);
		$dbnum  = $this->rm->escape($this->datasis->damevalr('SELECT numero FROM snte WHERE id='.$dbid));

		//Array
		$data = array();

		//Verifica el tipo
		if($dbtipo=='D'){
			$data['tipo'] = 'D';
		}else{
			$data['tipo'] = 'E';
		}

		//Verifica que no este facturada
		$mSQL = 'SELECT factura FROM snte WHERE id='.$dbid;
		$dbfc = $this->datasis->damevalr($mSQL);
		if(!empty($dbfc) && $dbfc!=NULL){
			$data['factura'] = 'S';
		}else{
			$data['factura'] = 'N';
		}

		//Verifica que no este en smov
		$mSQL 	= 'SELECT COUNT(*) FROM smov WHERE num_ref='.$dbnum.' AND tipo_ref="NE"';
		$existe = $this->datasis->damevalr($mSQL);
		if($existe>0){
			$data['smov'] = 'S';
		}else{
			$data['smov'] = 'N';
		}

		//Verifica que no tenga ab en smovizq
		if($this->rm->table_exists('smovizq')){
			$mSQL    = 'SELECT abonosd FROM smovizq WHERE numero='.$dbnum.' AND tipo_doc="NE"';
			$dbabizq = $this->datasis->damevalr($mSQL);
			if($dbabizq>0){
				$data['abizq'] = 'S';
			}else{
				$data['abizq'] = 'N';
			}
		}else{
			$data['abizq'] = 'N';
		}

		//Verifica que no este ya toda devuelta
		$mSQL ='
		SELECT SUM(b.cana) AS devueltas,
		(SELECT SUM(b.cana) AS cana
		FROM snte AS a
		JOIN itsnte AS b
		ON a.numero = b.numero
		WHERE a.numero = '.$dbnum.') AS origen
		FROM snte AS a
		JOIN itsnte AS b
		ON a.numero = b.numero
		WHERE devuelve = '.$dbnum;
		$dbrow = $this->datasis->damerowr($mSQL);
		$dbdev = $dbrow['devueltas'];
		$dbori = $dbrow['origen'];
		if($dbdev!=NULL && $dbdev>0){
			if($dbdev==$dbori){
				$data['dev'] = 'S';
			}else{
				$data['dev'] = 'N';
			}
		}else{
			$data['dev'] = 'N';
		}

		//Verifica que sea de izq
		$mSQL 	= 'SELECT cxcizq FROM snte WHERE numero='.$dbnum.' AND tipo="E"';
		$izq	= $this->datasis->damevalr($mSQL);
		if($izq=='S'){
			$data['smovizq'] = 'S';
		}else{
			$data['smovizq'] = 'N';
		}

		echo json_encode($data);
	}

	//******************************************************************
	//
	//
	function cobrodene($id){
		$dbid     = $this->rm->escape($id);
		$codcli   = $this->datasis->dameval('SELECT cod_cli FROM remision.snte WHERE id='.$dbid);
		$dbcodcli = $this->rm->escape($codcli);

		/*
		$sql = '
		SELECT
		IF(a.numero=b.numero,
		ROUND(a.impuestod-b.dolares,2),
		ROUND(a.impuestod,2)
		) AS impuestod,
		IF(a.numero=b.numero,
		a.impuesto-b.bolivares,
		a.impuesto
		) AS impuesto,
		a.numero,a.fecha,
		ROUND(a.montod,2) AS montod,a.monto,
		IF(a.numero=b.numero,
		(a.monto-a.abonos)-b.bolivares,
		a.monto-a.abonos) AS saldo,
		IF(a.numero=b.numero,
		ROUND(((a.montod-a.abonosd))-b.dolares,2),
		ROUND((a.montod-a.abonosd),2)) AS saldod,
		IF(a.numero=b.numero,descporc,0) AS descporc
		FROM smovizq AS a
		LEFT JOIN descuizq AS b
		ON a.numero = b.numero
		WHERE abonosd<montod AND cod_cli=
		'.$dbcodcli.' AND tipo_doc="NE"';*/

		$sql = '
		SELECT
		IF(a.numero=b.numero,
		ROUND(a.impuestod-b.dolares,2),
		ROUND(a.impuestod,2)
		) AS impuestod,
		IF(a.numero=b.numero,
		a.impuesto-b.bolivares,
		a.impuesto
		) AS impuesto,
		a.numero,a.fecha,
		ROUND(a.montod,2) AS montod,a.monto,
		IF(a.numero=b.numero,
		(a.monto-a.abonos)-0,
		a.monto-a.abonos) AS saldo,
		IF(a.numero=b.numero,
		ROUND(((a.montod-a.abonosd))-0,2),
		ROUND((a.montod-a.abonosd),2)) AS saldod,
		IF(a.numero=b.numero,descporc,0) AS descporc
		FROM smovizq AS a
		LEFT JOIN descuizq AS b
		ON a.numero = b.numero
		WHERE abonosd<montod AND cod_cli=
		'.$dbcodcli.' AND tipo_doc="NE"';

		$mSQL     = $this->rm->query($sql);
		?>
		<script language='javascript' type='text/javascript' src='../system/jquery/jquery-3.3.1.min.js'></script>
		<script>
			function totalizando(){
				var arr    = $('input[id^="abono_"]');
				var sum    = 0;
				var sumiva = 0;
				var subtota= 0;
				var sumdesc= 0;
				var descu  = 0;
				var monto  = 0;
				var decimal= 0;
				var descubs= 0;
				var total  = 0;
				$.each(arr, function(){
					nom    = this.id;
					pos    = this.id.lastIndexOf('_');
					ind    = this.id.substring(pos+1);
					num    = Number(this.value);
					sum    = sum+num;
					if(num>0){
						iva    = Number($('#ivabs_'+ind).text());
						sumiva = sumiva+iva;
						subtota= sum-sumiva;

						descu   = Number($('#descu_'+ind).val());
						monto   = Number($('#ivabs_'+ind).text());
						decimal = descu/100;
						descubs = monto*decimal;
						sumdesc = descubs+sumdesc;
					}
				});

				$('#subtotal_val').text(nformat(subtota,2));
				$('#descu_val').text(nformat(sumdesc,2));
				$('#iva_val').text(nformat(sumiva,2));
				$('#total_val').text(nformat(sum-sumdesc,2));
				$('#sumtotal').text(nformat(sum,2));

				total = sum-sumdesc;
				return {
					subtota,
					sumiva,
					total
				};
			}

			function abonar(id){
				id          = id.toString();
				var numero	= $('#numdoc_'+id).text();
				var saldod  = Number($('#saldod_'+id).text());
				$('#abono_'+id).val(saldod);

				$.ajax({
					url: "<?php echo site_url('ventas/snterm/buscappago'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'numero': numero},
					success: function(data){
						$('#descu_'+id).val(data.dolar);
						totalizando();
					}
				});

				
			}

			function abonarescribe(id){
				id          = id.toString();
				var monto   = Number($('#abono_'+id).val());
				var saldod  = Number($('#saldod_'+id).text());
				if(monto>saldod){
					alert('El monto del abono supera el monto del saldo');
					$('#abono_'+id).val(saldod);
				}
				totalizando();
			}

			function descuescribe(id){
				id          = id.toString();
				var monto   = Number($('#descu_'+id).val());
				var abono   = Number($('#abono_'+id).val());
				if(monto>100){
					alert('El descuento no puede ser mayor al 100%');
					$('#descu_'+id).val(0);
				}
				if(abono!='' && abono>0){
					totalizando();
				}else{
					alert('No puede aplicar un descuento si el campo abono esta vacio o en cero');
					$('#descu_'+id).val(0);
				}
			}

			function add_sfpa(){
				var arr   = $('input[id^="abono_"]');
				var num   = 0;
				var sum   = 0;
				var dif   = 0;
				var descu = 0;
				var boliv = 0;
				var resta = 0;
				var mone  = '';
				var tasa  = Number($('#tasad').val());
				$.each(arr, function(){
					num = Number(this.value);
					sum = num+sum;
				});

				if(sum>0){
					$.ajax({
						url: "<?php echo site_url('ventas/snterm/buscaizq'); ?>",
						dataType: 'json',
						type: 'POST',
						data: {},
						success: function(data){
							var arr    = $('input[id^="montobd_"]');
							var cuenta = 0;
							$.each(arr, function(){
								cuenta = cuenta+1;
							});

							mone = data.moneda;

							var event_data = '';

							event_data += '<tr id=tr_'+cuenta+'>';
							event_data += '<td align="center" style="background-color:#EEE7B5;font-weight:bold;font-size:12px;" id="nro_"'+cuenta+'>'+cuenta+'</td>';
							event_data += '<td align="center" style="background-color:#EEE7B5;"><select style="font-size:10px;" onchange="cambiatipo('+cuenta+');" name="idtarjeta_'+cuenta+'" id="idtarjeta_'+cuenta+'">';
							$.each(data.tarjeta, function(index, value){
								event_data += '<option value="'+value.tipo+'">'+value.nombre+'</option>';
							});
							event_data += '</select></td>';
							event_data += '<td align="center" style="background-color:#EEE7B5;font-weight:bold;font-size:12px;" id="moneda_'+cuenta+'">'+mone+'</td>';
							event_data += '<td align="center" style="background-color:#EEE7B5;font-weight:bold;font-size:12px;text-align:right;"><input style="font-size:10px;text-align:right;" type="text" id="montobd_'+cuenta+'" onkeyup="modifbs('+cuenta+');" name="montobs" size="10" value="0"></td>';
							event_data += '<td align="center" style="background-color:#EEE7B5;font-weight:bold;font-size:12px;text-align:right;"><input style="font-size:10px;text-align:right;" type="text" id="montodv_'+cuenta+'" onkeyup="modifdv('+cuenta+');" name="montodv" size="10" value="0"></td>';
							event_data += '<td align="center" style="background-color:#EEE7B5;font-weight:bold;font-size:12px;text-align:right;"><input style="font-size:10px;text-align:right;" type="text" id="numero_"'+cuenta+'  name="mumero"  size="10" value=""></td>';
							event_data += '<td align="center" style="background-color:#EEE7B5;"><select style="font-size:10px;" onchange="llenaquery();" name="banc_'+cuenta+'" id="banc_'+cuenta+'">';
							$.each(data.banco, function(index, value){
								event_data += '<option value="'+value.codbanc+'">'+value.banco+'</option>';
							});
							event_data += '</select></td>';
							event_data += '<td align="center" style="background-color:#EEE7B5;font-weight:bold;font-size:12px;"><a href=# onclick="delete_sfpa('+cuenta+');"><?php echo img(array("src" =>"images/delete.png", "height" => 18, "alt"=>"Agregar", "title" => "Eliminar forma de pago", "border"=>"0")); ?></a></td>';
							event_data += '</tr>';

							$('#formasp').append(event_data);

							dif   = diferencia();
							descu = descuiva();
							resta = dif-descu;
							boliv = roundNumber((resta)*tasa,2);

							$('#montodv_'+cuenta).val(roundNumber(resta,2));
							$('#montobd_'+cuenta).val(boliv);

							if(resta<=0){
								alert('El monto total ya esta cubierto');
								delete_sfpa(cuenta);
								return false;
							}

							bloqueo();
						}
					});
				}else{
					alert('No tiene abonos seleccionados');
				}
			}

			function cambiatipo(id){
				id 		   = id.toString();
				var tasad  = Number($('#tasad').val());
				var tasae  = Number($('#tasae').val());
				var tasap  = Number($('#tasap').val());
				var tipo   = $('#idtarjeta_'+id).val();
				var montob = $('#montobd_'+id).val();
				var montod = $('#montodv_'+id).val();
				var monto  = 0;
				$.ajax({
					url: "<?php echo site_url('ventas/snterm/buscamone'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'tipo': tipo},
					success: function(data){
						mone = data.moneda;
						$('#moneda_'+id).text(mone);
						if(mone=='VES'){
							monto = roundNumber(montob/tasad,2);
							$('#montodv_'+id).val(monto);
						}
						if(mone=='USD'){
							monto = roundNumber(montob/tasad,2);
							$('#montodv_'+id).val(monto);
						}
						if(mone=='EUR'){
							monto = roundNumber(montob/tasae,2);
							$('#montodv_'+id).val(monto);
						}
						if(mone=='COP'){
							monto = roundNumber(montob*tasap,2);
							$('#montodv_'+id).val(monto);
						}
					}
				});
			}

			function bloqueo(){
				var arr = $('input[id^="abono_"]');
				$.each(arr, function(){
					nom = this.id;
					pos = this.id.lastIndexOf('_');
					ind = this.id.substring(pos+1);
					$('#descu_'+ind).prop('disabled', true);
					$('#abono_'+ind).prop('disabled', true);
				});
			}

			function desbloqueo(){
				var arr = $('input[id^="abono_"]');
				$.each(arr, function(){
					nom = this.id;
					pos = this.id.lastIndexOf('_');
					ind = this.id.substring(pos+1);
					$('#descu_'+ind).prop('disabled', false);
					$('#abono_'+ind).prop('disabled', false);
				});
			}

			function delete_sfpa(id){
				id = id.toString();
				$('#tr_'+id).remove();

				var arr    = $('input[id^="montobd_"]');
				var cuenta = 0;
				$.each(arr, function(){
					cuenta = cuenta+1;
				});

				if(cuenta==0){
					desbloqueo();
				}
			}

			function modifbs(id){
				id 		    = id.toString();
				var tasad   = Number($('#tasad').val());
				var tasae   = Number($('#tasae').val());
				var tasap   = Number($('#tasap').val());
				var montobs = Number($('#montobd_'+id).val());
				var moneda  = $('#moneda_'+id).text();

				if(moneda=='VES'){
					var monto   = roundNumber(montobs/tasad,2);
					$('#montodv_'+id).val(monto);
				}
				if(moneda=='USD'){
					var monto   = roundNumber(montobs/tasad,2);
					$('#montodv_'+id).val(monto);
				}
				if(moneda=='EUR'){
					var monto   = roundNumber(montobs/tasae,2);
					$('#montodv_'+id).val(monto);
				}
				if(moneda=='COP'){
					var monto   = roundNumber(montobs*tasap,2);
					$('#montodv_'+id).val(monto);
				}
			}

			function modifdv(id){
				id 		    = id.toString();
				var tasad   = Number($('#tasad').val());
				var tasae   = Number($('#tasae').val());
				var tasap   = Number($('#tasap').val());
				var montodv = Number($('#montodv_'+id).val());
				var moneda  = $('#moneda_'+id).text();

				if(moneda=='VES'){
					var monto   = roundNumber(montodv*tasad,2);
					$('#montobd_'+id).val(monto);
				}
				if(moneda=='USD'){
					var monto   = roundNumber(montodv*tasad,2);
					$('#montobd_'+id).val(monto);
				}
				if(moneda=='EUR'){
					var monto   = roundNumber(montodv*tasae,2);
					$('#montobd_'+id).val(monto);
				}
				if(moneda=='COP'){
					var monto   = roundNumber(montodv/tasap,2);
					$('#montobd_'+id).val(monto);
				}
			}

			function diferencia(){
				var arr   = $('input[id^="abono_"]');
				var num   = 0;
				var sumab = 0;
				$.each(arr, function(){
					num   = Number(this.value);
					sumab = num+sumab;
				});

				var arr    = $('input[id^="montodv"]');
				var fp     = 0;
				var sumfp  = 0;
				$.each(arr, function(){
					fp    = Number(this.value);
					sumfp = fp+sumfp;
				});

				var dif = sumab-sumfp;
				return dif;
			}

			function descuiva(){
				var arr    = $('input[id^="abono_"]');
				var sum    = 0;
				var sumiva = 0;
				var subtota= 0;
				var sumdesc= 0;
				var descu  = 0;
				var monto  = 0;
				var decimal= 0;
				var descubs= 0;
				$.each(arr, function(){
					nom    = this.id;
					pos    = this.id.lastIndexOf('_');
					ind    = this.id.substring(pos+1);
					num    = Number(this.value);
					sum    = sum+num;
					if(num>0){
						iva    = Number($('#ivabs_'+ind).text());
						sumiva = sumiva+iva;
						subtota= sum-sumiva;

						descu   = Number($('#descu_'+ind).val());
						monto   = Number($('#ivabs_'+ind).text());
						decimal = descu/100;
						descubs = monto*decimal;
						sumdesc = descubs+sumdesc;
					}
				});

				return sumdesc;
			}

			function add_banc(){
				var valor = prompt('Introduzca Nombre a Agregar');
				var para  = valor.toUpperCase();
				if(para!='' && para!=null){
					$.ajax({
						url: "<?php echo site_url('ventas/snterm/guardapara'); ?>",
						dataType: 'json',
						type: 'POST',
						data: {'para': para},
						success: function(data){
							msj = data.msj;
							alert(msj);
							/*borrabanc();*/
							recargabanc();
						}
					});
				}
			}

			function borrabanc(){
				var arr 	   = $('input[id^="montodv_"]');
				var event_data = '';
				$.each(arr, function(){
					nom  = this.id;
					pos  = this.id.lastIndexOf('_');
					ind  = this.id.substring(pos+1);
					var arrr = $('option[id^="banc_"]');
					$.each(arrr, function(){
						$(this).remove(0);
					});
				});
			}

			function recargabanc(){
				var arr = $('input[id^="montodv_"]');
				$.ajax({
					url: "<?php echo site_url('ventas/snterm/bancultimo'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {},
					success: function(data){
						$.each(arr, function(){
							nom  = this.id;
							pos  = this.id.lastIndexOf('_');
							ind  = this.id.substring(pos+1);
							$("#banc_"+ind).html(data.dbpara);$("#banc_0").val(data.dbid);
						});
					}
				});
			}

			function guardarcobrone(){
				var grid  	    = document.getElementById("tablanotas");
				var abono 	    = 0;
				var index       = 0;
				var descu       = 0;
				var numdoc      = '';
				var validadupli = '';
				var {subtota, sumiva, total} = totalizando();
				var suma		= 0;
				var numsnte		=[];
				var abonosnte	=[];
				var tasad   	= Number($('#tasad').val());
				var tasae   	= Number($('#tasae').val());
				var tasap   	= Number($('#tasap').val());
				var descuento   = 0;
				var fecha		= '';
				var iva			= 0;
				var montobd		= 0;
				var montodv		= 0;
				var tipo		= '';
				var moneda		= '';
				var numsfpa		= '';
				var para		= '';

				var arr    = $('input[id^="montobd_"]');
				var cuenta = 0;
				$.each(arr, function(){
					cuenta = cuenta+1;
				});
				if(cuenta==0){
					alert('Debe agregar al menos una forma de pago');
					return false;
				}

				for(var i = 0, row; row = grid.rows[i]; i++){
					abono = Number($('#abono_'+index).val());
					if(isNaN(abono)){
						abono = 0;
					}
					suma  = abono+suma;
					index++;
				}

				if(suma==0){
					alert('Debe seleccionar al menos un abono');
					return false;
				}

				index = 0;
				for(var i = 0, row; row = grid.rows[i]; i++){
					abono = Number($('#abono_'+index).val());
					descu = Number($('#descu_'+index).val());
					if(abono>0 && descu>0){
						numdoc = $('#numdoc_'+index).text();
						validadupli = duplicadescuizq(numdoc);
						if(validadupli=='S'){
							alert('El documento Nro : '+numdoc+' Ya tenia un descuento aplicado');
							$('#descu_'+index).val(0);
							totalizando();
							return false;
						}
					}
					index++;
				}

				index = 0;
				for(var i = 0, row; row = grid.rows[i]; i++){
					abono = Number($('#abono_'+index).val());
					descu = Number($('#descu_'+index).val());
					fecha = Number($('#fecha_'+index).val());
					iva   = Number($('#ivabs_'+index).text());
					if(abono>0 && descu>0){
						numdoc = $('#numdoc_'+index).text();
						guardadescuizq(abono,descu,numdoc,iva);
					}
					if(abono>0){
						numdoc = $('#numdoc_'+index).text();
						numsnte.push(numdoc);
						descuento = ((descu/100)*abono)-abono;
						abonosnte.push(descuento);
						abonasnte(numdoc,abono);
					}
					index++;
				}

				/*aumentanumeradores();*/

				guardasmovizq(numsnte,abonosnte,subtota,sumiva,total,tasad);

				index = 0;
				for(var i = 0, row; row = grid.rows[i]; i++){
					abono = Number($('#abono_'+index).val());
					if(abono>0){
						numdoc = $('#numdoc_'+index).text();
						descu  = Number($('#descu_'+index).val());
						fecha  = $('#fecha_'+index).text();
						iva    = Number($('#ivabs_'+index).text());
						if(descu>0){
							descuento = ((descu/100)*iva);
						}else{
							descuento = 0;
						}
						descuento = 0;
						guardaitccliizq(numdoc,descuento,abono,fecha,iva);
					}
					index++;
				}

				index = 0;
				$.each(arr, function(){
					montobd = Number($('#montobd_'+index).val());
					montodv = Number($('#montodv_'+index).val());
					tipo	= $('#idtarjeta_'+index).val();
					moneda  = $('#moneda_'+index).text();
					numsfpa = $('#numero_'+index).val();
					para    = $('#banc_'+index).val();
					codc	= $('#codc').text();
					guardasfpaizq(montobd,montodv,tipo,moneda,numsfpa,numdoc,para,tasad,tasae,tasap,codc);
					index++;
				});

				index = 0;
				for(var i = 0, row; row = grid.rows[i]; i++){
					abono = Number($('#abono_'+index).val());
					if(abono>0){
						numdoc = $('#numdoc_'+index).text();
						bajasaldosizq(numdoc,tasad,abono);
					}
					index++;
				}

				alert('Guardado Con Exito!!!');
				location.reload();
				/*$("#fshow").dialog( "close" );*/
			}

			function aumentanumeradores(){
				$.ajax({
					url: "<?php echo site_url('ventas/snterm/aumentanumeradores'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {},
					success: function(data){

					}
				});
			}

			function abonasnte(numdoc,abono){
				$.ajax({
					url: "<?php echo site_url('ventas/snterm/abonasnte'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'numdoc': numdoc, 'abono': abono},
					success: function(data){

					}
				});
			}

			function bajasaldosizq(numdoc,tasad,abono){
				$.ajax({
					url: "<?php echo site_url('ventas/snterm/bajasaldosizq'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'numdoc': numdoc, 'tasad': tasad, 'abono': abono},
					success: function(data){

					}
				});
			}

			function guardasfpaizq(montobd,montodv,tipo,moneda,numsfpa,numdoc,para,tasad,tasae,tasap,codc){
				$.ajax({
					url: "<?php echo site_url('ventas/snterm/guardasfpaizq'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'montobd': montobd,'montodv': montodv,'tipo': tipo,'moneda': moneda,'numsfpa': numsfpa, 'numdoc': numdoc, 'para': para, 'tasad': tasad, 'tasae': tasae, 'tasap': tasap, 'codc': codc},
					success: function(data){

					}
				});
			}

			function guardasmovizq(numsnte,abonosnte,subtota,sumiva,total,tasad){
				$.ajax({
					url: "<?php echo site_url('ventas/snterm/guardasmovizq'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'numsnte': numsnte, 'abonosnte': abonosnte,'subtota': subtota, 'sumiva': sumiva, 'total': total, 'tasad': tasad},
					success: function(data){

					}
				});
			}

			function guardaitccliizq(numdoc,descuento,abono,fecha,iva){
				$.ajax({
					url: "<?php echo site_url('ventas/snterm/guardaitccliizq'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'numdoc': numdoc, 'descuento': descuento, 'abono': abono, 'fecha': fecha, 'iva': iva},
					success: function(data){

					}
				});
			}

			function guardadescuizq(abono,descu,numdoc,iva){
				var descumonto  = 0;
				var tasa		= $('#tasad').val();
				var descumontod = 0;
				var descumontob = 0;

				descumontod = ((descu/100)*iva);
				descumontob = descumontod*tasa;

				$.ajax({
					url: "<?php echo site_url('ventas/snterm/guardadescuizq'); ?>",
					dataType: 'json',
					type: 'POST',
					data: {'numero': numdoc, 'descporc': descu, 'dolares': descumontod, 'bolivares': descumontob, 'tasa': tasa},
					success: function(data){}
				});
			}

			function duplicadescuizq(numdoc){
				var existe = '';

				$.ajax({
					url: "<?php echo site_url('ventas/snterm/validadescuizq'); ?>",
					dataType: 'json',
					async: false,
					type: 'POST',
					data: {'numdoc': numdoc},
					success: function(data){
						existe = data.existe;
					}
				});

				return existe;
			}
		</script>
		<html>
			<body>
				<table style='width:100%;'>
					<tr>
						<td align='center' style='vertical-align:top;height:80px;border:0px outset #000000;'>
							<table style='width:100%;'>
								<tr>
									<td style='text-align:center;height:15px;border:1px outset #000000;background-color:#285887;font-weight:bold;font-size:14px;color:#FFFFFF;'>
										Detalles del Cliente
									</td>
								</tr>
								<tr>
									<td>
										<table>
											<tr>
												<td id = 'codc'><?php echo $codcli; ?></td>
												<td>- Nombre: <?php echo $this->datasis->dameval('SELECT nombre FROM scli WHERE cliente = '.$dbcodcli); ?></td>
											</tr>
										</table>
									</td>
								</tr>
								<tr>
									<td style='text-align:center;height:15px;border:1px outset #000000;background-color:#285887;font-weight:bold;font-size:14px;color:#FFFFFF;'>
										Valor de las Tasas
									</td>
								</tr>
								<tr>
									<td align='center' style='text-align:center;height:50px;border:0px outset #000000;'>
										<table style='width:100%;'>
											<tr>
												<td style='width:50px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Dolar</td>
												<td style='width:50px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Euro</td>
												<td style='width:50px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Peso</td>
											</tr>
											<tr>
												<td style='width:50px;border:1px outset #000000;'><input style='text-align:right;' type='text' id='tasad' name='tasad' size='15' value="<?php echo $this->datasis->tasadolar(); ?>"></td>
												<td style='width:50px;border:1px outset #000000;'><input style='text-align:right;' type='text' id='tasae' name='tasae' size='15' value="<?php echo $this->datasis->tasaeuro();  ?>"></td>
												<td style='width:50px;border:1px outset #000000;'><input style='text-align:right;' type='text' id='tasap' name='tasap' size='15' value="<?php echo $this->datasis->tasapeso();  ?>"></td>
											</tr>
										</table>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td style='height:50px;border:0px outset #000000;'>
							<table style='width:100%;'>
								<tr>
									<td colspan='10' style='text-align:center;height:15px;border:1px outset #000000;background-color:#285887;font-weight:bold;font-size:14px;color:#FFFFFF;'>
										Detalles de las Notas de Entrega
									</td>
								</tr>
								<tr>
									<td>
										<table id='tablanotas' style='width:100%;overflow-y: auto;overflow-x: hidden;display: block;height: 130px;'>
											<tr>
												<td style='text-align:center;width:85px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Numero    </td>
												<td style='text-align:center;width:80px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Fecha     </td>
												<td style='text-align:center;width:50px;font-weight:bold;background-color:#A52A2A;border:1px outset #000000;color:#FFFFFF'>Dias      </td>

<!--
												<td style='text-align:center;width:50px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Total Bs  </td>
												<td style='text-align:center;width:50px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Saldo Bs  </td>
-->
												<td colspan='2' style='text-align:center;width:90px;font-weight:bold;background-color:#007070;border:1px outset #000000;color:#FFFFFF'>Total $   </td>
												<td colspan='2' style='text-align:center;width:90px;font-weight:bold;background-color:#007070;border:1px outset #000000;color:#FFFFFF'>Saldo $   </td>
												<td style='text-align:center;width:80px;font-weight:bold;background-color:#FFFF00;border:1px outset #000000;color:#000000'>-%IVA     </td>
												<td style='text-align:center;width:40px;font-weight:bold;background-color:#FFFF00;border:1px outset #000000;color:#000000'>Desc.%    </td>
												<td style='text-align:center;width:80px;font-weight:bold;background-color:#007070;border:1px outset #000000;color:#FFFFFF'>IVA $     </td>
												<td style='text-align:center;width:80px;font-weight:bold;background-color:#007070;border:1px outset #000000;color:#FFFFFF'>Abono     </td>
											</tr>



								<?php
								//Inicializa sumadores y contadores
								$i 			= 0;
								$sumgtotal  = 0;
								$sumgtotald = 0;
								$sumsaldobs = 0;
								$sumsaldod  = 0;
								$sumiva     = 0;
								foreach($mSQL->result() as $row){
									//Asigna valores a variables para mostrar
									$dbsaldod  = $row->saldod;
									if($dbsaldod >0){
									$dbnumero  = $row->numero;
									$dbfecha   = $row->fecha;
									$dbgtotald = $row->montod;
									$dbgtotal  = $row->monto;
									$dbsaldobs = $row->saldo;

									$dbiva     = $row->impuestod;
									$descporc  = $row->descporc;
									//Suma valores para totales
									$sumgtotal  = $dbgtotal+$sumgtotal;
									$sumgtotald = $dbgtotald+$sumgtotald;
									$sumsaldobs = $dbsaldobs+$sumsaldobs;
									$sumsaldod  = $dbsaldod+$sumsaldod;
									$sumiva     = $dbiva+$sumiva;
									//Calcula dias de vencimiento
									$hoy = date("Y-m-d");
									$dias = (strtotime($dbfecha)-strtotime($hoy))/86400;
									$dias = abs($dias); $dias = floor($dias);
									$diasvence = $dias;
									?>
									<tr>
										<td style='text-align:center;font-weight:bold;background-color:#D9EAF4;' id="numdoc_<?php echo $i; ?>"><?php echo $dbnumero; ?></td>
										<td style='text-align:center;font-weight:bold;background-color:#D9EAF4;' id="fecha_<?php echo $i; ?>"><?php echo $dbfecha;  ?></td>
										<td style='text-align:center;font-weight:bold;background-color:#ECC4C4;'><?php echo $diasvence;?></td>
<!--
										<td style='text-align:right;font-weight:bold;background-color:#D9EAF4;'> <?php //echo $dbgtotal; ?></td>
										<td style='text-align:right;font-weight:bold;background-color:#D9EAF4;' id="saldobs_<?php //echo $i; ?>"> <?php //echo $dbsaldobs;?></td>
-->
										<td colspan='2' style='text-align:right;font-weight:bold;background-color:#A7DFC0;'> <?php echo $dbgtotald;?></td>
										<td colspan='2' style='text-align:right;font-weight:bold;background-color:#A7DFC0;' id="saldod_<?php echo $i; ?>"> <?php echo $dbsaldod; ?></td>
										<td style='text-align:right;font-weight:bold;background-color:#EEEE94;'> <input style='text-align:right;' type='text' id="descu_<?php echo $i; ?>" name='descu' size='3' value='' onkeyup="descuescribe(<?php echo $i; ?>);"></td>
										<td style='text-align:right;font-weight:bold;background-color:#EEEE94;' id="descuporc_<?php echo $i; ?>"> <?php echo $descporc;    ?></td>
										<td style='text-align:right;font-weight:bold;background-color:#A7DFC0;' id="ivabs_<?php echo $i; ?>"> <?php echo $dbiva;       ?></td>
										<td style='text-align:right;font-weight:bold;background-color:#D9EAF4;'> <input style='text-align:right;' type='text' id="abono_<?php echo $i; ?>" name="abono" size='15' value='' onclick="abonar(<?php echo $i; ?>);" onkeyup="abonarescribe(<?php echo $i; ?>);"></td>
									</tr> <?php
									$i++;
									}
								}


								//Muestra totales
								?>
								<tr>
									<td colspan=3 style='text-align:right;font-weight:bold;background-color:#007070;color:#FFFFFF'>Totales.........</td>
<!--
									<td style='text-align:right;font-weight:bold;background-color:#719BC4;color:#FFFFFF'><?php //echo $sumgtotal;  ?></td>
									<td style='text-align:right;font-weight:bold;background-color:#719BC4;color:#FFFFFF'><?php //echo $sumsaldobs; ?></td>
-->
									<td colspan='2' style='text-align:right;font-weight:bold;background-color:#006F6F;color:#FFFFFF'><?php echo $sumgtotald; ?></td>
									<td colspan='2' style='text-align:right;font-weight:bold;background-color:#006F6F;color:#FFFFFF'><?php echo $sumsaldod;  ?></td>
									<td style='text-align:right;font-weight:bold;background-color:#006F6F;color:#FFFFFF'> </td>
									<td style='text-align:right;font-weight:bold;background-color:#006F6F;color:#FFFFFF'> </td>
									<td style='text-align:right;font-weight:bold;background-color:#006F6F;color:#FFFFFF'><?php echo $sumiva;     ?></td>
									<td style='text-align:right;font-weight:bold;background-color:#007070;color:#FFFFFF' id='sumtotal'> </td>
								</tr>


								</table>
								</td>
								</tr>


							</table>
						</td>
					</tr>
					<tr>
						<td style='height:50px;border:0px outset #000000;'>
							<table style='width:100%' >
								<tr>
									<td colspan='10' style='text-align:center;height:15px;border:1px outset #000000;background-color:#285887;font-weight:bold;font-size:14px;color:#FFFFFF;'>
										Totales
									</td>
								</tr>
								<tr>
									<td colspan=2></td>
									<td style='font-weight:bold;font-size:12px;'>Sub_Total_$:</td>
									<td style='font-weight:bold;text-align:right;font-size:12px;' id='subtotal_val'>0</td>
									<td style='font-weight:bold;font-size:12px;'>Dscu._$:</td>
									<td style='font-weight:bold;text-align:right;font-size:12px;' id='descu_val'>0</td>
									<td style='font-weight:bold;font-size:12px;'>IVA_$:</td>
									<td style='font-weight:bold;text-align:right;font-size:12px;' id='iva_val'>0</td>
									<td style='font-weight:bold;font-size:16px;'>Total_$:</td>
									<td style='font-weight:bold;text-align:right;font-size:16px;' id='total_val'>0</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td style='height:50px;border:0px outset #000000;'>
							<table style='width:100%' >
								<tr>
									<td colspan='10' style='text-align:center;height:15px;border:1px outset #000000;background-color:#285887;font-weight:bold;font-size:14px;color:#FFFFFF;'>
										Formas de Pago
									</td>
								</tr>
								<tr>
									<td>
										<table id='formasp' style='width:100%;overflow-y: auto;overflow-x: hidden;display: block;height: 130px;'>
											<tr>
												<td style='text-align:center;width:40px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF;'>Nro         </td>
												<td style='text-align:center;width:95px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF;'>Tipo        </td>
												<td style='text-align:center;width:95px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF;'>Moneda      </td>
												<td style='text-align:center;width:95px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF;'>Monto Bs    </td>
												<td style='text-align:center;width:95px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF;'>Monto Divisa</td>
												<td style='text-align:center;width:95px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF;'>Numero      </td>
												<td style='text-align:center;width:140px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF;cursor: pointer' onclick="add_banc();" title='Agregar Banco'>Para</td>
												<td style='text-align:center;width:95px;font-weight:bold;background-color:#FFFFFF;border:0px outset #000000;color:#FFFFFF;'><a href=# onclick="add_sfpa();"><?php echo img(array('src' =>'images/agrega4.png', 'height' => 18, 'alt'=>'Agregar', 'title' => 'Agregar otra forma de pago', 'border'=>'0')); ?></a></td>
											</tr>
										</table>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td align='right'><button type="button" onclick="guardarcobrone();">Guardar Cobranza</button></td>
					</tr>
				</table>
			</body>
		</html>
		<?php
	}

	//******************************************************************
	//Marca el abono en snte
	//
	function abonasnte(){
		// Recibe valores
		$numdoc = $this->input->post('numdoc');
		$abono  = $this->input->post('abono');

		// Query
		$mSQL = "UPDATE snte SET abonosd = abonosd+$abono WHERE numero = '$numdoc'";
		$this->rm->query($mSQL);
	}

	//******************************************************************
	//Baja saldos izquierda
	//
	function bajasaldosizq(){
		// Recibe valores
		$numdoc = $this->input->post('numdoc');
		$tasa   = $this->input->post('tasad');
		$abono  = $this->input->post('abono');

		$mSQL = 'UPDATE smovizq SET abonosd=abonosd+'.$abono.' WHERE numero='.$this->rm->escape($numdoc).' AND tipo_doc="NE"';
		$this->rm->query($mSQL);
		$mSQL = 'UPDATE smovizq SET abonos=abonos+'.($abono*$tasa).' WHERE numero='.$this->rm->escape($numdoc).' AND tipo_doc="NE"';
		$this->rm->query($mSQL);

		// Descuentos
		//$dbdescurow = $this->datasis->damerow('SELECT dolares, bolivares FROM descuizq WHERE numero = '.$this->rm->escape($numdoc));

		/* Hace el abono
		if(!empty($dbdescurow)){
			$mSQL = 'UPDATE smovizq SET abonosd=abonosd+'.($abono+$dbdescurow['dolares']).' WHERE numero='.$numdoc.' AND tipo_doc="NE"';
			$this->rm->query($mSQL);
			$mSQL = 'UPDATE smovizq SET abonos=abonos+'.(($abono+$dbdescurow['bolivares'])*$tasa).' WHERE numero='.$numdoc.' AND tipo_doc="NE"';
			$this->rm->query($mSQL);
		}else{
			$mSQL = 'UPDATE smovizq SET abonosd=abonosd+'.$abono.' WHERE numero='.$numdoc.' AND tipo_doc="NE"';
			$this->rm->query($mSQL);
			$mSQL = 'UPDATE smovizq SET abonos=abonos+'.($abono*$tasa).' WHERE numero='.$numdoc.' AND tipo_doc="NE"';
			$this->rm->query($mSQL);
		}*/

	}

	//******************************************************************
	//Guarda en sfpa izquierda
	//
	function guardasfpaizq(){
		// Recibe valores
		$montobd = $this->input->post('montobd');
		$montodv = $this->input->post('montodv');
		$tipo	 = $this->input->post('tipo');
		$moneda	 = $this->input->post('moneda');
		$numsfpa = $this->input->post('numsfpa');
		$numdoc	 = $this->input->post('numdoc');
		$para	 = $this->input->post('para');
		$tasad	 = $this->input->post('tasad');
		$tasae	 = $this->input->post('tasae');
		$tasap	 = $this->input->post('tasap');
		$codc	 = $this->input->post('codc');

		// Otros valores
		$mSQL   =
			'SELECT numero,cod_cli,transac
			FROM smovizq
			WHERE numero='.$this->rm->escape($numdoc).'
			AND tipo_doc="NE"
			ORDER BY id DESC LIMIT 1';
		$dbsmov = $this->datasis->damerowr($mSQL);

		/*
		if(empty($dbsmov['numero'])){
			$mSQL = 'SELECT numero FROM nabcliizq ORDER BY numero DESC LIMIT 1';
			$dbnum= $this->datasis->dameval($mSQL);
			$dbnum=str_pad($dbnum, 8,'0', STR_PAD_LEFT);
		}else{
			$dbnum = $dbsmov['numero'];
		}*/

		$dbnota  = $this->rm->escape($dbsmov['numero']);
		//$dbnum   = $this->datasis->dameval("SELECT numccli FROM itccliizq WHERE numero = ${dbnota} AND tipo_doc = 'NE'");
		$dbnum   = str_pad($this->datasis->damevalr("SELECT numero FROM remision.nabcliizq ORDER BY numero DESC LIMIT 1"), 8,'0', STR_PAD_LEFT);

		// Ordena y inserta
		$data = array();
		$data['tipo_doc']    = 'AB';
		$data['numero']      = $dbnum;
		$data['tipo']        = $tipo;
		$data['monto']       = $montobd;
		$data['num_ref']     = $numsfpa;
		$data['fecha']       = date('Y-m-d');
		$data['banco']       = $para;
		$data['cod_cli']     = $codc;
		$data['cobro']       = date('Y-m-d');
		$tra = $this->datasis->damevalr('SELECT numero FROM ntransaizq ORDER BY numero DESC LIMIT 1');
		$data['transac']     = str_pad($tra, 8,'0', STR_PAD_LEFT);
		$data['usuario']     = $this->session->userdata('usuario');
		$data['estampa']     = date('Y-m-d');
		$data['hora']        = date('H:i:s');
		$data['moneda']      = $moneda;
		$data['montod']      = $montodv;
		if($moneda=='VES')$data['dolarcambio'] = $tasad;
		if($moneda=='USD')$data['dolarcambio'] = $tasad;
		if($moneda=='EUR')$data['dolarcambio'] = $tasae;
		if($moneda=='COP')$data['dolarcambio'] = $tasap;

		$this->rm->insert('sfpaizq',$data);
	}

	//******************************************************************
	//Guarda en itccliizq
	//
	function guardaitccliizq(){
		// Recibe valores
		$numdoc    = $this->input->post('numdoc');
		$descuento = $this->input->post('descuento');
		$abono     = $this->input->post('abono');
		$fecha     = $this->input->post('fecha');
		$iva       = $this->input->post('iva');

		// Otros valores
		$dbnum  = $this->datasis->damevalr('SELECT numero FROM remision.nabcliizq ORDER BY numero DESC LIMIT 1');

		/*
		$mSQL   =
			'SELECT numero,tipo_doc,cod_cli,transac
			FROM smovizq
			WHERE numero='.$dbnum.'
			AND tipo_doc="AB"
			ORDER BY id DESC LIMIT 1';
		$dbsmov = $this->datasis->damerow($mSQL);*/

		$dbsnte  = $this->datasis->damerowr("SELECT cod_cli,nombre FROM remision.snte WHERE numero='$numdoc'");
		$fecha   = date('Y-m-d');
		/*
		$numcli  = $this->datasis->dameval('SELECT numero FROM nabcliizq  ORDER BY numero DESC LIMIT 1');
		$transa  = $this->datasis->dameval('SELECT numero FROM ntransaizq ORDER BY numero DESC LIMIT 1');
		* */

		//$numcli  = $this->datasis->dameval('SELECT numero FROM smovizq WHERE tipo_doc = "AB" ORDER BY numero DESC LIMIT 1');
		//$transa  = $this->datasis->dameval('SELECT numero FROM smovizq WHERE tipo_doc = "AB" ORDER BY numero DESC LIMIT 1');
		$numcli  = $this->datasis->damevalr('SELECT numero FROM remision.nabcliizq ORDER BY numero DESC LIMIT 1');
		$transa  = $this->datasis->damevalr('SELECT numero FROM remision.ntransaizq ORDER BY numero DESC LIMIT 1');

		$mSQL   =
		'SELECT
		IF(a.numero = b.numero,
		a.monto-b.bolivares,
		a.monto
		) AS monto,
		IF(a.numero = b.numero,
		a.montod-b.dolares,
		a.montod
		) AS montod
		FROM smovizq AS a
		LEFT JOIN descuizq AS b
		ON a.numero = b.numero
		WHERE a.numero=
		'.$this->rm->escape($numdoc);
		$dbdescu = $this->datasis->damerowr($mSQL);

		// Ordena y inserta
		$data = array();
		$data['numccli']  = str_pad($numcli, 8,'0', STR_PAD_LEFT);
		$data['tipoccli'] = 'AB';
		$data['cod_cli']  = $dbsnte['cod_cli'];
		$data['tipo_doc'] = 'NE';
		$data['numero']   = $numdoc;
		$data['fecha']    = $fecha;
		$data['monto']    = $dbdescu['montod'];
		if($descuento>0){
			$data['abono']= $abono-$descuento;
		}else{
			$data['abono']= $abono;
		}
		$data['transac']  = str_pad($transa, 8,'0', STR_PAD_LEFT);
		$data['estampa']  = date('Y-m-d');
		$data['hora']     = date('H:i:s');
		$data['usuario']  = $this->session->userdata('usuario');

		$this->rm->insert('itccliizq',$data);
	}

	//******************************************************************
	//Aumenta numeradores
	//
	function aumentanumeradores(){
		$this->datasis->fprox_numeror('nabcliizq');
		$this->datasis->fprox_numeror('ntransaizq');
	}

	//******************************************************************
	//Guarda smovizq
	//
	function guardasmovizq(){
		$this->datasis->fprox_numeror('nabcliizq');
		$this->datasis->fprox_numeror('ntransaizq');

		// Recibe valores
		$arrnum  = $this->input->post('numsnte');
		$numeros = '';
		foreach($arrnum as $num){
			$numero   = $num;
			$numeros .= 'NE'.$num.',';
		}
		$arrabonos 	= $this->input->post('abonosnte');
		$subtota 	= $this->input->post('subtota');
		$iva     	= $this->input->post('sumiva');
		$total   	= $this->input->post('total');
		$tasa    	= $this->input->post('tasad');

		// Otros valores
		$dbsnte  = $this->datasis->damerow("SELECT cod_cli,nombre,dir_cli,dir_cl1,vende FROM remision.snte WHERE numero='$numero'");
		//$numab   = $this->datasis->fprox_numero('nabcliizq');
		$numab   = $this->datasis->dameval('SELECT numero FROM remision.nabcliizq ORDER BY numero DESC LIMIT 1');
		$fecha   = date('Y-m-d');
		//$transac = $this->datasis->fprox_numero('ntransaizq');
		$transac = $this->datasis->dameval('SELECT numero FROM remision.ntransaizq ORDER BY numero DESC LIMIT 1');

		// Ordena y inserta
		$data = array();
		$data['cod_cli']     = $dbsnte['cod_cli'];
		$data['nombre']      = $dbsnte['nombre'];
		$data['dire1']       = $dbsnte['dir_cli'];
		$data['dire2']       = $dbsnte['dir_cl1'];
		$data['tipo_doc']    = 'AB';
		$data['numero']	     = str_pad($numab, 8,'0', STR_PAD_LEFT);
		$data['fecha']	     = $fecha;
		$data['monto']	     = $total*$tasa;
		$data['impuesto']    = $iva*$tasa;
		$data['abonos']	     = 0;
		$data['vence']	     = $fecha;
		$data['observa1']    = 'PAGA: '.$numeros;
		$data['fecha_op']	 = date('Y-m-d');
		$data['usuario']     = $this->session->userdata('usuario');
		$data['estampa']     = date('Y-m-d');
		$data['hora']        = date('H:i:s');
		$data['transac']     = str_pad($transac, 8,'0', STR_PAD_LEFT);
		$data['vendedor']	 = $dbsnte['vende'];
		$data['dolarcambio'] = $tasa;
		$data['montod']	     = $total;
		$data['impuestod']   = $iva;

		$this->rm->insert('smovizq',$data);
	}

	//******************************************************************
	//Guarda en tabla descuizq
	//
	function guardadescuizq(){
		// Recibe valores
		$numero    = $this->input->post('numero');
		$descporc  = $this->input->post('descporc');
		$dolares   = $this->input->post('dolares');
		$bolivares = $this->input->post('bolivares');
		$tasa 	   = $this->input->post('tasa');

		// Guarda en tabla descuizq
		$data = array();
		$data['numero'] 	= $numero;
		$data['descporc'] 	= $descporc;
		$data['dolares'] 	= $dolares;
		$data['bolivares'] 	= $bolivares;
		$data['tasa'] 		= $tasa;

		$this->rm->insert('descuizq',$data);
	}

	//******************************************************************
	//Valida que el numero no este en descuizq
	//
	function validadescuizq(){
		// Array paso json
		$data = array();

		// Valores recibidos
		$dbnumdoc = $this->rm->escape($this->input->post('numdoc'));

		// Query
		$mSQL = 'SELECT COUNT(*) FROM remision.descuizq WHERE numero='.$dbnumdoc;
		$cana = $this->datasis->dameval($mSQL);
		if($cana>0){
			$data['existe'] = 'S';
		}else{
			$data['existe'] = 'N';
		}

		// Devuelve json
		echo json_encode($data);
	}

	//******************************************************************
	//Busca ultimo banco izquierda
	//
	function bancultimo(){
		$dbbanc = $this->datasis->damerow('SELECT para,id FROM remision.bancizq ORDER BY id DESC LIMIT 1');
		$data   = array();
		$data['dbpara'] = $dbbanc['para'];
		$data['dbid']   = $dbbanc['id'];
		echo json_encode($data);
	}

	//******************************************************************
	//Guarda para banco izquierda
	//
	function guardapara(){
		// Array paso json
		$data = array();

		// Valores recibidos
		$para = $this->input->post('para');

		// Valida que no este duplicado
		$mSQL = "SELECT COUNT(*) FROM remision.bancizq WHERE para='$para'";
		$cana = $this->datasis->dameval($mSQL);
		if($cana>0){
			$data['msj'] = 'Registro Duplicado!!!';
		}else{
			$arr = array();
			$arr['para'] = $para;
			$this->rm->insert('bancizq', $arr);
			$data['msj'] = 'Registro Guardado Con Exito!!!';
		}

		// Devuelve json
		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve moneda
	//
	function buscamone(){
		// Array paso json
		$data = array();

		// Valores recibidos
		$dbtipo = $this->rm->escape($this->input->post('tipo'));

		// Query
		$mSQL 	  = 'SELECT moneda FROM tarjeta WHERE tipo='.$dbtipo;
		$dbmoneda = $this->datasis->dameval($mSQL);

		// Devuelve json
		$data['moneda'] = $dbmoneda;
		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve porcentaje descuento iva
	//
	function buscappago(){
		$data 	= array();
		$dbnum 	= $this->rm->escape($this->input->post('numero'));
		$mSQL	= "SELECT dolar FROM snte WHERE numero = ${dbnum}";
		$data['dolar'] = floatval($this->datasis->damevalr($mSQL));
		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve busquedas para cobroizq
	//
	function buscaizq(){
		// Array paso json
		$data = array();

		// Query trae tarjetas
		$mSQL    = 'SELECT tipo,nombre FROM tarjeta WHERE activo="S"';
		$query   = $this->db->query($mSQL);
		$tarjeta = $query->result();

		/* Query trae bancos
		$mSQL   = 'SELECT codbanc,banco FROM banc WHERE activo="S" AND tipocta="C"';
		$query  = $this->rm->query($mSQL);
		$banco  = $query->result(); */

		// Query trae bancos
		$mSQL   = 'SELECT id as codbanc,para as banco FROM bancizq';
		$query  = $this->rm->query($mSQL);
		$banco  = $query->result();

		// Query trae primero de tarjetas para moneda
		$mSQL    = 'SELECT moneda FROM tarjeta WHERE activo="S" LIMIT 1';
		$moneda  = $this->datasis->dameval($mSQL);

		// Devuelve json
		$data['tarjeta']  = $tarjeta;
		$data['banco']    = $banco;
		$data['moneda']   = $moneda;
		echo json_encode($data);
	}

	//******************************************************************
	//Others Functions
	//
	function othersfunctions($id){
		$dbid 	 = $this->rm->escape($id);
		$mSQL	 = 'SELECT a.numero,a.fecha,a.vende,a.cod_cli, b.nombre,b.rifci,
					CONCAT(b.dire11,b.dire12) AS direccion,a.stotald,a.impuestod,a.gtotald
					FROM remision.snte AS a
					LEFT JOIN scli AS b
					ON a.cod_cli = b.cliente
					WHERE a.id='.$dbid;
		$rowsnte = $this->datasis->damerow($mSQL);

		?>
		<style type='text/css'>
			.boton:hover{
				opacity: 0.6;
				text-decoration:none;
			}
			.boton:focus{
				opacity: 0.6;
				text-decoration:none;
			}
		</style>
		<script language='javascript' type='text/javascript' src='../system/jquery/jquery-3.3.1.min.js'></script>
		<script>
			$(function() {
				$('#botones1').hide();
				$('#botones2').hide();
				var id = <?php echo $id; ?>;

				$.ajax({
					url:  '<?php echo site_url('/ventas/snterm/cargasmovizq'); ?>',
					type: 'POST',
					dataType: 'json',
					data: {'id': id},
					success: function(data){
						var event_data = '';

						if(data.lugar!='NO'){
							$.each(data.sql, function(index, value){
								event_data += '<tr>';
								event_data += '<td style="border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000"><input type="checkbox" id="check_'+index+'" name="check_'+index+'" value="" onclick="moviclick();"></td>';
								event_data += '<td style="border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000">'+value.tipo_doc+'</td>';
								event_data += '<td style="border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000">'+value.numero+'</td>';
								event_data += '<td style="border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000">'+value.fecha+'</td>';
								event_data += '<td style="border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000">'+value.monto+'</td>';
								event_data += '<td style="border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000">'+value.impuesto+'</td>';
								event_data += '<td style="border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000">'+value.abonos+'</td>';
								event_data += '</tr>';
							});

							$('#tabla_snte').append(event_data);
						}else{
							event_data += '<tr>';
							event_data += '<td colspan="7" style="font-weight:bold;border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#792626;color:#FFFFFF">NOTA NO MARCADA PARA SER COBRADA</td>';
							event_data += '</tr>';

							$('#tabla_snte').append(event_data);
						}
					}
				});
			});

			function detalleclick(){
				var valor = $('#check').attr("checked");
				if(valor=='checked'){
					$('#botones1').show();
				}else{
					$('#botones1').hide();
				}
			}

			function moviclick(){
				var grid 		= document.getElementById("tabla_snte");
				var checkBoxes 	= grid.getElementsByTagName("INPUT");
				var index 		= 0;

				for(var i = 0; i < checkBoxes.length; i++){
					if (checkBoxes[i].checked){
						var row = checkBoxes[i].parentNode.parentNode;
						numero  = row.cells[2].innerHTML;
						index++;
					}
				}

				if(index>0){
					$('#botones2').show();
				}else{
					$('#botones2').hide();
				}
			}

			function cxcsiniva(){
				var numero = $('#num_detalle').text();
				var r = confirm('Desea enviar la nota Nro:'+numero+' a CxC sin el IVA?');
				if(r==true){
					$.ajax({
						url:  '<?php echo site_url('/ventas/snterm/pasacxcsiniva'); ?>',
						type: 'POST',
						dataType: 'json',
						data: {'numero': numero},
						success: function(data){
							existe = data.existe;
							if(existe=='S'){
								alert('La nota Nro '+numero+' ya existe en CxC');
							}else if(existe=='Z'){
								alert('La nota Nro '+numero+' ya existe en CxC Izquierda');
							}else{
								alert('Nota Nro '+numero+' pasada a CxC con exito!!!');
								location.reload();
							}
						}
					});
				}
			}

			function cxcconiva(){
				var numero = $('#num_detalle').text();
				var r = confirm('Desea enviar la nota Nro:'+numero+' a CxC con el IVA?');
				if(r==true){
					$.ajax({
						url:  '<?php echo site_url('/ventas/snterm/pasacxcconiva'); ?>',
						type: 'POST',
						dataType: 'json',
						data: {'numero': numero},
						success: function(data){
							existe = data.existe;
							if(existe=='S'){
								alert('La nota Nro '+numero+' ya existe en CxC');
							}else if(existe=='Z'){
								alert('La nota Nro '+numero+' ya existe en CxC Izquierda');
							}else{
								alert('Nota Nro '+numero+' pasada a CxC con exito!!!');
								location.reload();
							}
						}
					});
				}
			}

			function cambiostatus(){
				var numero = $('#num_detalle').text();
				var r = confirm('Desea cambiar el estatus del IVA a la nota Nro:'+numero+' ?');
				if(r==true){
					$.ajax({
						url:  '<?php echo site_url('/ventas/snterm/cambiacxciva'); ?>',
						type: 'POST',
						dataType: 'json',
						data: {'numero': numero},
						success: function(data){
							existe = data.existe;
							abonos = data.abonos;
							if(existe=='N'){
								alert('La nota Nro '+numero+' no existe en CxC');
							}else if(abonos=='S'){
								alert('La nota Nro '+numero+' presenta abonos, no se puede cambiar el estatus, debe reversar los abonos');
							}else{
								alert('Nota Nro '+numero+' fue cambiada con exito!!!');
								location.reload();
							}
						}
					});
				}
			}

			function quitarizq(){
				var numero = $('#num_detalle').text();
				var r = confirm('Desea quitar la nota Nro:'+numero+' de CxC de Izquierda?');
				if(r==true){
					$.ajax({
						url:  '<?php echo site_url('/ventas/snterm/quitarizq'); ?>',
						type: 'POST',
						dataType: 'json',
						data: {'numero': numero},
						success: function(data){
							existe = data.existe;
							abonos = data.abonos;
							if(existe=='N'){
								alert('La nota Nro '+numero+' no existe en CxC de izquierda');
							}else if(abonos=='S'){
								alert('La nota Nro '+numero+' presenta abonos, no se puede cambiar el estatus, debe reversar los abonos');
							}else{
								alert('Nota Nro '+numero+' fue cambiada con exito!!!');
								location.reload();
							}
						}
					});
				}
			}

			function quitarcxc(){
				var numero = $('#num_detalle').text();
				var r = confirm('Desea quitar la nota Nro:'+numero+' a CxC?');
				if(r==true){
					$.ajax({
						url:  '<?php echo site_url('/ventas/snterm/quitarcxc'); ?>',
						type: 'POST',
						dataType: 'json',
						data: {'numero': numero},
						success: function(data){
							existe = data.existe;
							abonos = data.abonos;
							if(existe=='N'){
								alert('La nota Nro '+numero+' no existe en CxC');
							}else if(abonos=='S'){
								alert('La nota Nro '+numero+' presenta abonos, no se puede cambiar el estatus, debe reversar los abonos');
							}else{
								alert('Nota Nro '+numero+' fue cambiada con exito!!!');
								location.reload();
							}
						}
					});
				}
			}

			function anulaab(){
				var grid 		= document.getElementById("tabla_snte");
				var checkBoxes 	= grid.getElementsByTagName("INPUT");
				var index 		= 0;
				var numero		= '';
				var tipo		= '';

				for(var i = 0; i < checkBoxes.length; i++){
					if (checkBoxes[i].checked){
						var row = checkBoxes[i].parentNode.parentNode;
						numero  = row.cells[2].innerHTML;
						tipo    = row.cells[1].innerHTML;
						var r = confirm('Desea anular el documento Nro;'+numero+' ?');
						if(r==true){
							$.ajax({
								url:  '<?php echo site_url('/ventas/snterm/anulaab'); ?>',
								type: 'POST',
								dataType: 'json',
								data: {'numero': numero, 'tipo': tipo},
								success: function(data){
									alert('Movimiento anulado!!!');
									location.reload();
								}
							});
						}
						index++;
					}
				}

				if(index==0){
					alert('Debe seleccionar al menos un movimiento');
				}
			}
		</script>
		<html>
			<body>
				<table style='width:100%;'>
					<tr>
						<td align='center' style='vertical-align:top;height:80px;border:0px outset #000000;'>
							<table style='width:100%;border:1px outset #000000;'>
								<tr>
									<td style='font-family:Arial;text-align:center;height:15px;border:1px outset #000000;background-color:#285887;font-weight:bold;font-size:12px;color:#FFFFFF;'>
										Detalles del Cliente
									</td>
								</tr>
								<tr>
									<td align='center' style='text-align:center;height:40px;border:0px outset #000000;'>
										<table style='width:100%;border:0px outset #000000;'>
											<tr>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:30px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Cod. Cliente</td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:85px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Nombre      </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:30px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Rif/Ci      </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:85px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Direccion   </td>
											</tr>
											<tr>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000'><?php echo $rowsnte['cod_cli'];   ?></td>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000'><?php echo $rowsnte['nombre'];    ?></td>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000'><?php echo $rowsnte['rifci'];     ?></td>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000'><?php echo $rowsnte['direccion']; ?></td>
											</tr>
										</table>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td align='center' style='vertical-align:top;height:80px;border:0px outset #000000;'>
							<table style='width:100%;border:1px outset #000000;'>
								<tr>
									<td style='font-family:Arial;text-align:center;height:15px;border:1px outset #000000;background-color:#285887;font-weight:bold;font-size:12px;color:#FFFFFF;'>
										Detalles de la Nota
									</td>
								</tr>
								<tr>
									<td align='center' style='text-align:center;height:40px;border:0px outset #000000;'>
										<table style='width:100%;border:0px outset #000000;'>
											<tr>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:45px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>X	     </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:45px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Numero   </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:45px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Fecha    </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:45px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Vendedor </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:85px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>SubTotal </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:85px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>I.V.A.   </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:85px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Total    </td>
											</tr>
											<tr>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000'><input onclick="detalleclick();" type="checkbox" id="check" name="check" value=""></td>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000' id='num_detalle'><?php echo $rowsnte['numero'];    ?></td>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000'><?php echo $rowsnte['fecha'];     ?></td>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000'><?php echo $rowsnte['vende'];     ?></td>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000'><?php echo $rowsnte['stotald'];   ?></td>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000'><?php echo $rowsnte['impuestod']; ?></td>
												<td style='border:1px outset #000000;font-family:Arial;font-size:10px;text-align:center;background-color:#FFFFFF;color:#000000'><?php echo $rowsnte['gtotald'];   ?></td>
											</tr>
											<tr>
												<table id='botones1'>
													<!--<td onclick='cxcsiniva();'    class='boton' title='Pasar a CxC Sin IVA' 		   style='cursor: pointer;background-color:#DFD6D6;border:1px outset #000000;'><img src='../../images/acuerdo.png'   		width='40px' height='40px'/></td>
													<td onclick='cxcconiva();'    class='boton' title='Pasar a CxC Con IVA' 		   style='cursor: pointer;background-color:#DFD6D6;border:1px outset #000000;'><img src='../../images/contador.png'      	width='40px' height='40px'/></td>
													<td onclick='cambiostatus();' class='boton' title='Cambiar Estatus de IVA en CxC'  style='cursor: pointer;background-color:#DFD6D6;border:1px outset #000000;'><img src='../../images/fusionar.png'  		width='40px' height='40px'/></td>-->
													<td onclick='quitarizq();'    class='boton' title='Quitar N.E. de Cobro Izq.'	   style='cursor: pointer;background-color:#DFD6D6;border:1px outset #000000;'><img src='../../images/face-surprise.png'  	width='40px' height='40px'/></td>
													<!--<td onclick='quitarcxc();'    class='boton' title='Quitar N.E. de Cobro'		   style='cursor: pointer;background-color:#DFD6D6;border:1px outset #000000;'><img src='../../images/face-sad.png'			width='40px' height='40px'/></td>-->
												</table>
											</tr>
										</table>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td align='center' style='vertical-align:top;height:80px;border:0px outset #000000;'>
							<table style='width:100%;border:1px outset #000000;'>
								<tr>
									<td style='font-family:Arial;text-align:center;height:15px;border:1px outset #000000;background-color:#285887;font-weight:bold;font-size:12px;color:#FFFFFF;'>
										Cobranza de Notas
									</td>
								</tr>
								<tr>
									<td align='center' style='text-align:center;height:40px;border:0px outset #000000;'>
										<table style='width:100%;border:0px outset #000000;' id='tabla_snte'>
											<tr>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:10px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>X        </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:30px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Tipo     </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:30px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Numero   </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:30px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Fecha    </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:85px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Monto    </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:85px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>I.V.A.   </td>
												<td style='font-family:Arial;font-size:10px;text-align:center;width:85px;font-weight:bold;background-color:#719BC4;border:1px outset #000000;color:#FFFFFF'>Abonos   </td>
											</tr>
											<tr>
												<table id='botones2'>
													<td onclick='anulaab();' class='boton' title='Anular Movimiento' style='cursor: pointer;background-color:#DFD6D6;border:1px outset #000000;'><img src='../../images/elimina4.png' width='40px' height='40px'/></td>
												</table>
											</tr>
										</table>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</body>
		</html>
		<?php
	}

	//******************************************************************
	//Anula el documento de abonos
	//
	function anulaab(){
		// Valores recibidos
		$dbnumero = $this->rm->escape($this->input->post('numero'));
		$numabono = $this->input->post('numero');
		$dbtipo   = $this->input->post('tipo');

		// Query
		if($dbtipo=='AB'){
			$mSQL 	= 'SELECT numero FROM itccliizq WHERE numccli = '.$dbnumero.' AND tipoccli="AB"';
			$sql  	= $this->rm->query($mSQL);
			$dbtasa	= $this->datasis->dameval('SELECT dolarcambio FROM remision.smovizq   WHERE numero = '.$dbnumero.' AND tipo_doc = "AB"');

			foreach($sql->result() as $row){
				$dbnumnota 	= $row->numero;
				$dbdescurow = $this->datasis->damerowr('SELECT dolares, bolivares FROM descuizq WHERE numero = '.$this->rm->escape($dbnumnota));
				$dbabonod  	= $this->datasis->damevalr('SELECT abono FROM itccliizq WHERE numero = '.$this->rm->escape($dbnumnota).' AND numccli = '.$dbnumero);
				$dbabonobs 	= $dbabonod*$dbtasa;
				$dbdescurow = '';

				if(!empty($dbdescurow)){
					$desbs 		= $dbdescurow['bolivares'];
					$desdo 		= $dbdescurow['dolares'];
					$mSQL 		= "UPDATE smovizq SET abonos = abonos - ($dbabonobs+$desbs), abonosd = abonosd - ($dbabonod+$desdo) WHERE numero = '$dbnumnota' AND tipo_doc = 'NE'";
					$this->rm->query($mSQL);

					$mSQL 		= "UPDATE snte SET abonosd = abonosd - ($dbabonod+$desdo) WHERE numero = '$dbnumnota'";
					$this->rm->query($mSQL);
				}else{
					$mSQL 		= "UPDATE smovizq SET abonos = abonos - $dbabonobs, abonosd = abonosd - $dbabonod WHERE numero = '$dbnumnota' AND tipo_doc = 'NE'";
					$this->rm->query($mSQL);

					$mSQL 		= "UPDATE snte SET abonosd = abonosd - $dbabonod WHERE numero = '$dbnumnota'";
					$this->rm->query($mSQL);
				}

				//$this->rm->query("DELETE FROM descuizq WHERE numero = '$dbnumnota'");
			}

			$mSQL = 'DELETE FROM itccliizq WHERE numccli = '.$dbnumero.' AND tipoccli="AB"';
			$this->rm->query($mSQL);

			$mSQL = 'DELETE FROM sfpaizq WHERE numero = '.$dbnumero.' AND tipo_doc = "AB"';
			$this->rm->query($mSQL);

			$mSQL = 'DELETE FROM smovizq WHERE numero = '.$dbnumero.' AND tipo_doc = "AB"';
			$this->rm->query($mSQL);

			foreach($sql->result() as $row){
				$dbnumnota 	= $row->numero;
				$mSQL = 'DELETE FROM descuizq WHERE numero = '.$this->rm->escape($dbnumnota);
				$this->rm->query($mSQL);
			}


		}

		if($dbtipo=='AN'){
			$mSQL     = 'SELECT abonod,numero FROM itccli WHERE numccli='.$dbnumero.' AND tipoccli="AN"';
			$dbrow    = $this->datasis->damerowr($mSQL);
			$dbabonod = floatval($dbrow['abonod']);
			$numero   = $dbrow['numero'];

			$mSQL     = 'SELECT dolarcambio FROM smov WHERE numero='.$dbnumero.' AND tipo_doc="AN"';
			$dbtasa   = floatval($this->datasis->damevalr($mSQL));
			$dbabonob = round($dbabonod*$dbtasa,2);

			$mSQL = 'DELETE FROM smov WHERE numero='.$dbnumero.' AND tipo_doc="AN"';
			$this->rm->query($mSQL);

			$mSQL = 'DELETE FROM itccli WHERE numccli='.$dbnumero.' AND tipoccli="AN"';
			$this->rm->query($mSQL);

			$mSQL = 'DELETE FROM sfpa WHERE numero='.$dbnumero;
			$this->rm->query($mSQL);

			$mSQL = 'UPDATE smov SET abonosd = abonosd-'.$dbabonod.', abonos = abonos-'.$dbabonob.' WHERE numero = '.$this->rm->escape($numero).' AND tipo_doc="ND"';
			$this->rm->query($mSQL);

			$mSQL = 'UPDATE snte SET abonosd = abonosd-'.$dbabonod.' WHERE numero = '.$this->rm->escape($numero);
			$this->rm->query($mSQL);

			$mSQL = 'DELETE FROM sfpa WHERE numero='.$dbnumero;
			$this->rm->query($mSQL);
		}

		if($dbtipo=='NC'){
			$rows 	= $this->datasis->damerowr("SELECT abonos, abonosd, num_ref FROM smovizq WHERE numero=${dbnumero}");
			$abbs 	= floatval($rows['abonos']);
			$abdo 	= floatval($rows['abonosd']);
			$dbrefn = $this->rm->escape($rows['num_ref']);
			$this->rm->query("UPDATE snte SET abonosd=abonosd-$abdo WHERE numero=${dbrefn} AND tipo='E'");
			$this->rm->query("UPDATE smovizq SET abonos=abonos-$abbs, abonosd=abonosd-$abdo WHERE numero=${dbrefn} AND tipo_doc='NE'");

			$mSQL = "DELETE FROM smovizq WHERE numero=${dbnumero}";
			$this->rm->query($mSQL);

			$mSQL = "SELECT a.codigo, a.cana, b.almacen
					FROM itsnte AS a
					JOIN snte AS b ON b.numero=a.numero
					WHERE a.numero=${dbnumero}";

			$sql = $this->rm->query($mSQL);
			foreach($sql->result() as $row){
				$itcodigo	= $row->codigo;
				$almacen	= $row->almacen;
				$itcana		= $row->cana;

				$this->datasis->sinvcarga($itcodigo, $almacen, $itcana);
			}

			$mSQL = "DELETE FROM snte WHERE numero=${dbnumero}";
			$this->rm->query($mSQL);

			$mSQL = "DELETE FROM itsnte WHERE numero=${dbnumero}";
			$this->rm->query($mSQL);
		}
	}

	//******************************************************************
	//Carga smovizq mov de la nota
	//
	function cargasmovizq(){
		// Array paso json
		$data = array();

		// Valores recibidos
		$dbid = $this->rm->escape($this->input->post('id'));

		// Determina donde esta la cobranza
		$mSQL  = '
			SELECT IF(cxcizq="S","IZQ",IF(cxc="S","DER","NO")) AS lugar
			FROM remision.snte
			WHERE id='.$dbid;

		$lugar = $this->datasis->dameval($mSQL);

		if($lugar!='NO'){
			$dbnum = $this->datasis->dameval('SELECT numero FROM remision.snte WHERE id='.$dbid);
			if($lugar=='IZQ'){
				$mSQL = '
				SELECT tipo_doc,numero,fecha,montod AS monto,impuestod AS impuesto,abonosd AS abonos
				FROM smovizq
				WHERE observa1 LIKE "%'.$dbnum.'%"
				AND tipo_doc = "AB"
				UNION ALL
				SELECT tipo_doc,numero,fecha,montod AS monto,impuestod AS impuesto,abonosd AS abonos
				FROM smovizq
				WHERE num_ref='.$dbnum.' AND tipo_doc="NC"';
				$data['lugar'] = 'IZQ';

			}else{
				$dbnumnd = $this->datasis->dameval('SELECT numero FROM smov WHERE num_ref='.$dbnum.' AND tipo_ref="NE"');
				$mSQL = '
				SELECT tipo_doc,numero,fecha,montod AS monto,impuestod AS impuesto,abonosd AS abonos
				FROM smov
				WHERE observa1 LIKE "%'.$dbnumnd.'%"
				AND tipo_doc = "AN"
				';
				$data['lugar'] = 'DER';
			}
			$query = $this->rm->query($mSQL);
			$sql   = $query->result();
			$data['sql'] = $sql;
		}else{
			$data['lugar'] = 'NO';
		}

		// Devuelve
		echo json_encode($data);
	}

	//******************************************************************
	//Otras funciones
	//
	function otrasfunciones($id){
		$row = $this->datasis->damerow("SELECT numero,gtotald,gtotal,cxciva FROM snte WHERE id = $id");
		$dbnumero  = $row['numero'];
		$dbgtotald = $row['gtotald'];
		$dbgtotal  = $row['gtotal'];
		$dbcxciva  = $row['cxciva'];
		?>
		<script language='javascript' type='text/javascript' src='../system/jquery/jquery-3.3.1.min.js'></script>
		<script>
			function aplica(){
				var valor  = $('#select').val();
				var numero = Number($('#num').text());

				if(valor=='value1'){
					$.ajax({
						url:  '<?php echo site_url('/ventas/snterm/pasacxcsiniva'); ?>',
						type: 'POST',
						dataType: 'json',
						data: {'numero': numero},
						success: function(data){
							existe = data.existe;
							if(existe=='S'){
								alert('La nota Nro '+numero+' ya existe en CxC');
							}else{
								alert('Nota Nro '+numero+' pasada a CxC con exito!!!');
								location.reload();
							}
						}

					});
				}

				if(valor=='value2'){
					$.ajax({
						url:  '<?php echo site_url('/ventas/snterm/pasacxcconiva'); ?>',
						type: 'POST',
						dataType: 'json',
						data: {'numero': numero},
						success: function(data){
							existe = data.existe;
							if(existe=='S'){
								alert('La nota Nro '+numero+' ya existe en CxC');
							}else{
								alert('Nota Nro '+numero+' pasada a CxC con exito!!!');
								location.reload();
							}
						}

					});
				}

				if(valor=='value3'){
					$.ajax({
						url:  '<?php echo site_url('/ventas/snterm/cambiacxciva'); ?>',
						type: 'POST',
						dataType: 'json',
						data: {'numero': numero},
						success: function(data){
							existe = data.existe;
							if(existe=='N'){
								alert('La nota Nro '+numero+' no existe en CxC');
							}else{
								alert('Nota Nro '+numero+' fue cambiada con exito!!!');
								location.reload();
							}
						}

					});
				}

				if(valor=='value4'){
					$.ajax({
						url:  '<?php echo site_url('/ventas/snterm/quitacobroizq'); ?>',
						type: 'POST',
						dataType: 'json',
						data: {'numero': numero},
						success: function(data){
							existe = data.existe;
							if(existe=='N'){
								alert('La nota Nro '+numero+' no existe en CxC Izq');
							}else if(existe=='S'){
								alert('Nota Nro '+numero+' fue quitada con exito!!!');
								location.reload();
							}else{
								alert('Nota Nro '+numero+' contiene abonos, no se puede eliminar de CxC Izq.');
							}
						}

					});
				}
			}
		</script>
		<html>
			<body>
				<table style='width:100%;'>
					<tr>
						<td style='height:15px;border:2px outset #7F7F7F;background-color:#D0DAE4;font-weight:bold;font-size:14px;color:#000000;font-family:Arial;text-align:center;'>
							Datos de la Nota
						</td>
					</tr>
					<tr>
						<td>
							<table style='width:100%;border:1px outset #7F7F7F;height: 10px;'>
								<tr>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:200px'>
										Nro de Nota
									</td>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:200px'>
										Total$
									</td>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:200px'>
										Total
									</td>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:100px'>
										CxC IVA
									</td>
								</tr>
								<tr>
									<td id='num' style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:200px'>
										<?php echo $dbnumero; ?>
									</td>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:200px'>
										<?php echo $dbgtotald; ?>
									</td>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:200px'>
										<?php echo nformat($dbgtotal, 2, ',', '.'); ?>
									</td>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:100px'>
										<?php echo $dbcxciva; ?>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td style='height:15px;border:2px outset #7F7F7F;background-color:#D0DAE4;font-weight:bold;font-size:14px;color:#000000;font-family:Arial;text-align:center;'>
							Funciones Aplicables
						</td>
					</tr>
					<tr>
						<td>
							<table style='width:100%;border:1px outset #7F7F7F;height: 10px;'>
								<tr>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:200px'>
										Funcion
									</td>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:50px'>
										Aceptar
									</td>
								</tr>
								<tr>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:200px'>
										<select name='select' id='select' style="width:280px;border:1px solid #04467E;background-color:#DDFFFF;color:#2D4167;font-size:14px">
											<option value='value1'>Pasar a Cuentas por Cobrar Sin IVA</option>
											<option value='value2'>Pasar a Cuentas por Cobrar Con IVA</option>
											<option value='value3'>Cambiar Estatus de IVA en CxC</option>
											<?php
											$izqmarca = $this->datasis->sidapuede('SNTEOTR','SNTEMARCAIZQ%');
											if($izqmarca){ ?>
												<option value='value4'>Quitar N.E. de Cobro Izq.</option> <?php
											}
											?>
										</select>
									</td>
									<td style='text-align:center;border:1px outset #7F7F7F;font-family:Arial;font-size:10px;width:50px'>
										<button type="button" onclick='aplica();'>Aplicar</button>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</body>
		</html>
		<?php
	}

	//******************************************************************
	//Quita NE de cobro por izquierda
	//
	function quitacobroizq(){
		// Array paso json
		$data  = array();

		//Valores
		$numero = $this->input->post('numero');

		//Comprueba que exista en smovizq
		$mSQL = "SELECT COUNT(*) FROM smovizq WHERE numero= $numero AND tipo_doc = 'NE'";
		$sql  = $this->datasis->dameval($mSQL);

		if($sql==0){
			$data['existe'] = 'N';
		}else{
			$mSQL = "SELECT abonos FROM smovizq WHERE numero=$numero AND tipo_doc = 'NE'";
			$dbabonos = $this->datasis->dameval($mSQL);
			if($dbabonos>0){
				$data['existe'] = 'M';
			}else{
				$this->rm->query("DELETE FROM smovizq WHERE numero=$numero");
				$this->rm->query("UPDATE snte SET cxcizq='N' WHERE numero=$numero");
				$data['existe'] = 'S';
			}
		}

		//Devuelve valores
		echo json_encode($data);
	}

	//******************************************************************
	//Quitar NE de cxc
	//
	function quitarcxc(){
		// Array paso json
		$data  = array();

		//Valores
		$numero = $this->input->post('numero');

		//Comprueba que exista en smovizq
		$mSQL = "SELECT COUNT(*) FROM smov WHERE num_ref = $numero AND tipo_ref = 'NE'";
		$sql  = $this->datasis->dameval($mSQL);

		if($sql==0){
			$data['existe'] = 'N';
		}else{
			$data['existe'] = 'S';
			$abonos = $this->datasis->dameval("SELECT abonos FROM smov WHERE num_ref = $numero AND tipo_ref = 'NE'");
			if($abonos==0){
				$data['abonos'] = 'N';
				$mSQL = "DELETE FROM smov WHERE num_ref = $numero AND tipo_ref = 'NE'";
				$this->rm->query($mSQL);
				$mSQL = "UPDATE snte SET cxciva = 'N' WHERE numero = $numero";
				$this->rm->query($mSQL);
				$mSQL = "UPDATE snte SET cxc = 'N' WHERE numero = $numero";
				$this->rm->query($mSQL);
			}else{
				$data['abonos'] = 'S';
			}
		}

		//Devuelve valores
		echo json_encode($data);
	}

	//******************************************************************
	//Quitar NE de izq
	//
	function quitarizq(){
		// Array paso json
		$data  = array();

		//Valores
		$numero = $this->input->post('numero');

		//Comprueba que exista en smovizq
		$mSQL = "SELECT COUNT(*) FROM smovizq WHERE numero = $numero AND tipo_doc = 'NE'";
		$sql  = $this->datasis->damevalr($mSQL);

		if($sql==0){
			$data['existe'] = 'N';
		}else{
			$data['existe'] = 'S';
			$abonos = $this->datasis->damevalr("SELECT abonosd FROM smovizq WHERE numero = $numero AND tipo_doc = 'NE'");
			if($abonos==0){
				$data['abonos'] = 'N';
				$mSQL = "DELETE FROM smovizq WHERE numero = $numero AND tipo_doc = 'NE'";
				$this->rm->query($mSQL);
				$mSQL = "UPDATE snte SET cxcizq = 'N' WHERE numero = $numero";
				$this->rm->query($mSQL);
			}else{
				$data['abonos'] = 'S';
			}
		}

		//Devuelve valores
		echo json_encode($data);
	}

	//******************************************************************
	//Cambia IVA en cxc
	//
	function cambiacxciva(){
		// Array paso json
		$data  = array();

		//Valores
		$numero = $this->input->post('numero');

		//Comprueba que exista en smov
		$mSQL = "SELECT COUNT(*) FROM smov WHERE num_ref = $numero AND tipo_ref = 'NE'";
		$sql  = $this->datasis->dameval($mSQL);

		if($sql==0){
			$data['existe'] = 'N';
		}else{
			$data['existe'] = 'S';
			$cxciva = $this->datasis->dameval("SELECT cxciva FROM snte WHERE numero = $numero");
			$abonos = $this->datasis->dameval("SELECT abonos FROM smov WHERE num_ref = $numero AND tipo_ref = 'NE'");
			if($abonos==0){
				$data['abonos'] = 'N';
				$dbsnte   = $this->datasis->damerow("SELECT stotal,impuesto,gtotal,stotald,impuestod,gtotald FROM snte WHERE numero = $numero");
				$dbmonto  = $dbsnte['gtotal'];
				$dbsubto  = $dbsnte['stotal'];
				$dbiva    = $dbsnte['impuesto'];
				$dbmontod = $dbsnte['gtotald'];
				$dbsubtod = $dbsnte['stotald'];
				$dbivad   = $dbsnte['impuestod'];
				if($cxciva=='N'){
					$mSQL = "UPDATE smov SET monto = $dbmonto, impuesto = $dbiva, montod = $dbmontod, impuestod = $dbivad WHERE num_ref = $numero AND tipo_ref = 'NE'";
					$this->rm->query($mSQL);
					$mSQL = "UPDATE snte SET cxciva = 'S' WHERE numero = $numero";
					$this->rm->query($mSQL);
				}else{
					$mSQL = "UPDATE smov SET monto = $dbsubto, impuesto = 0, montod = $dbsubtod, impuestod = 0 WHERE num_ref = $numero AND tipo_ref = 'NE'";
					$this->rm->query($mSQL);
					$mSQL = "UPDATE snte SET cxciva = 'N' WHERE numero = $numero";
					$this->rm->query($mSQL);
				}
			}else{
				$data['abonos'] = 'S';
			}
		}

		//Devuelve valores
		echo json_encode($data);
	}

	//******************************************************************
	//Pasa la nota a cxc
	//
	function pasacxcconiva(){
		// Array paso json
		$data  = array();

		//Valores
		$numero = $this->input->post('numero');

		//Comprueba que no exista en smov
		$mSQL = "SELECT COUNT(*) FROM smov WHERE num_ref = $numero AND tipo_ref = 'NE'";
		$sql  = $this->datasis->dameval($mSQL);

		//Comprueba que no este en smovizq
		$mSQL = "SELECT COUNT(*) FROM smovizq WHERE numero = $numero";
		$smovizq = $this->datasis->dameval($mSQL);

		if($sql>0){
			$data['existe'] = 'S';
		}elseif($smovizq>0){
			$data['existe'] = 'Z';
		}else{
			$data['existe'] = 'N';
			$mnumnd = 'I'.$this->datasis->fprox_numero('ndint',-1);
			$mSQL = "INSERT IGNORE INTO smov (cod_cli,nombre,dire1,dire2,tipo_doc,numero,fecha,monto,impuesto,
										abonos,tipo_ref,num_ref,observa1,codigo,descrip,usuario,hora,
										transac,vendedor,moneref,dolarcambio,montod,impuestod,abonosd,mascara)
					SELECT cod_cli,nombre,dir_cli,dir_cl1,'ND','$mnumnd',fecha,gtotal,impuesto,'0','NE',
							LPAD('$numero',8,'0'),'NOTA DE ENTREGA POR COBRAR','NOCON','NOTA DE CONTABILIDAD',usuario,
							hora,transac,vende,'VES',dolarcambio,gtotald,impuestod,'0','VES'
					FROM snte
					WHERE numero = $numero
					";
			$this->rm->query($mSQL);

			$mSQL = "UPDATE snte SET cxciva = 'S' WHERE numero = $numero";
			$this->rm->query($mSQL);

			$mSQL = "UPDATE snte SET cxc = 'S' WHERE numero = $numero";
			$this->rm->query($mSQL);
		}

		//Devuelve valores
		echo json_encode($data);
	}

	//******************************************************************
	//Pasa la nota a cxc
	//
	function pasacxcsiniva(){
		// Array paso json
		$data  = array();

		//Valores
		$numero = $this->input->post('numero');

		//Comprueba que no exista en smov
		$mSQL = "SELECT COUNT(*) FROM smov WHERE num_ref = $numero AND tipo_ref = 'NE'";
		$sql  = $this->datasis->dameval($mSQL);

		//Comprueba que no este en smovizq
		$mSQL = "SELECT COUNT(*) FROM smovizq WHERE numero = $numero";
		$smovizq = $this->datasis->dameval($mSQL);

		if($sql>0){
			$data['existe'] = 'S';
		}elseif($smovizq>0){
			$data['existe'] = 'Z';
		}else{
			$data['existe'] = 'N';
			$mnumnd = 'I'.$this->datasis->fprox_numero('ndint',-1);
			$mSQL = "INSERT IGNORE INTO smov (cod_cli,nombre,dire1,dire2,tipo_doc,numero,fecha,monto,impuesto,
										abonos,tipo_ref,num_ref,observa1,codigo,descrip,usuario,hora,
										transac,vendedor,moneref,dolarcambio,montod,impuestod,abonosd,mascara)
					SELECT cod_cli,nombre,dir_cli,dir_cl1,'ND','$mnumnd',fecha,stotal,'0','0','NE',
							LPAD('$numero',8,'0'),'NOTA DE ENTREGA POR COBRAR','NOCON','NOTA DE CONTABILIDAD',usuario,
							hora,transac,vende,'VES',dolarcambio,stotald,'0','0','VES'
					FROM snte
					WHERE numero = $numero
					";
			$this->rm->query($mSQL);

			$mSQL = "UPDATE snte SET cxciva = 'N' WHERE numero = $numero";
			$this->rm->query($mSQL);

			$mSQL = "UPDATE snte SET cxc = 'S' WHERE numero = $numero";
			$this->rm->query($mSQL);
		}

		//Devuelve valores
		echo json_encode($data);
	}

	//******************************************************************
	//Verifica si la nota esta abonada y si estan actualizados los precios aqui
	//
	function cxc_abona($id){
		$smovnean=$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');
		if($smovnean<>'S'){
			$dbnumero=$this->datasis->dameval("SELECT numero FROM snte WHERE id=$id");
			//$mSQL=$this->datasis->dameval("SELECT count(*) FROM smov WHERE num_ref='$dbnumero' AND abonos>0 AND abonos<monto");
			$mSQL=$this->datasis->dameval("SELECT count(*) FROM smov WHERE num_ref='$dbnumero' AND abonos>0");
			if(empty($mSQL)){
				$cxc='N';
			}else{
				$cxc='S';
			}
		}else{
			$cxc='N';
		}

		//Buscas si los precios esta actualizados aqui
		$preciosn=$this->datasis->dameval("SELECT if(b.base1=a.precio,'S','N') AS facturasino
		from snte AS c
		join itsnte AS a on a.numero=c.numero
		join sinv AS b on b.codigo=a.codigo
		where c.id=$id
		GROUP BY a.numero
		");
			if($preciosn=='S'){
				$prec='S';
			}else{
				$prec='N';
			}

		$data=array();
		$data['cxc'] =$cxc;
		$data['prec'] =$prec;
		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve tasa actual
	//
	function tasaactual(){
		$data=array();
		$sntedolar=$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de notas de entrega con campos dolarizados');
		if($sntedolar=='S'){
			$tasa=$this->datasis->tasadolar();
			$data['tasa'] =$tasa;
			$data['dolar']='S';
		}else{
			$data['tasa'] =0;
			$data['dolar']='N';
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

		//Muestra numero de orden
		$grid->addField('orden');
		$grid->label('NE Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 60,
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


		$mSQL = "SELECT vendedor, concat( vendedor, ' ',TRIM(nombre)) nombre FROM vend ORDER BY nombre ";
		$avende  = $this->datasis->llenajqselect($mSQL, true );

		$grid->addField('vende');
		$grid->label('Vendedor');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ value: '.$avende.',  style:"width:200px"}',
			'stype'         => "'text'",
		));


		//Mostrar total del documento en divisa
		$sntemasca=$this->datasis->traevalor('SNTEMASCARAD','(S/N)Mascara de N.E. en dolares');
		$sntedolar=$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de notas de entrega con campos dolarizados');
		if($sntedolar=='S' || $sntemasca=='S'){
			$grid->addField('gtotald');
			$grid->label('Divisa');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 50,
				'editrules'     => '{ required:true }',
				'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
			));

			$grid->addField('mascara');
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
		}


		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('guiamov');
		$grid->label('Guia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('devuelve');
		$grid->label('Dev.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$izqmarca = $this->datasis->sidapuede('SNTEOTR','SNTEMARCAIZQ%');
		if($izqmarca){
			$grid->addField('cxcizq');
			$grid->label('CxCizq');
			$grid->params(array(
				'align'         => "'center'",
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 40,
				'edittype'      => "'text'",
				'editrules'     => '{ required:false}',
				'editoptions'   => '{ size:8, maxlength: 8 }',
			));
		}

		$grid->addField('cxc');
		$grid->label('CxC');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('cxciva');
		$grid->label('CxCiva');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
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

		$grid->addField('abonosd');
		$grid->label('Abonos$');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 4 }'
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

		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight('190');
		$grid->setHeight('$(".centro-centro").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setMultiSelect(true);

		//Colores para cxc derecha
		$cxcdcolor = $this->datasis->traevalor('SNTECOLORESCXC','(S/N)Muestra colores de estatus de cxc derecha');
		if($cxcdcolor != 'S'){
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
						//$(this).jqGrid( "setRowData", rid, "tipo",{color:"#000000", background:"#C90623" });
						$(this).jqGrid( "setCell", rid, "tipo","",{color:"#000000", background:"#C90623" });
					}else if(aData.tipo == "D"){
						//$(this).jqGrid( "setRowData", rid, "tipo",{color:"#000000", background:"#C90623" });
						$(this).jqGrid( "setCell", rid, "tipo","",{color:"#000000", background:"#E2E278" });
					}

					if(aData.cxcizq == "S"){
						var gtotald = roundNumber(Number(aData.gtotald),2);

						if(aData.abonosd < gtotald){
							console.log(gtotald);
							$(this).jqGrid( "setCell", rid, "cxcizq","",{color:"#FFFFFF", background:"#BF1F1F" });
						}
						if(aData.abonosd >= gtotald){
							$(this).jqGrid( "setCell", rid, "cxcizq","",{color:"#FFFFFF", background:"#173552" });
						}
					}
					if(aData.factura != ""){
						$(this).jqGrid( "setCell", rid, "factura","",{color:"#000000", background:"#FFAC94" });
					}
				}
			');
		}else{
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
						//$(this).jqGrid( "setRowData", rid, "tipo",{color:"#000000", background:"#C90623" });
						$(this).jqGrid( "setCell", rid, "tipo","",{color:"#000000", background:"#C90623" });
					}else if(aData.tipo == "D"){
						//$(this).jqGrid( "setRowData", rid, "tipo",{color:"#000000", background:"#C90623" });
						$(this).jqGrid( "setCell", rid, "tipo","",{color:"#000000", background:"#E2E278" });
					}

					if(aData.cxcizq == "S"){
						if(aData.abonosd < aData.gtotald){
							$(this).jqGrid( "setCell", rid, "cxcizq","",{color:"#FFFFFF", background:"#BF1F1F" });
						}
						if(aData.abonosd >= aData.gtotald){
							$(this).jqGrid( "setCell", rid, "cxcizq","",{color:"#FFFFFF", background:"#173552" });
						}
					}

					if(aData.cxc == "S" || aData.cxciz == "S"){
						var debe = "";
						$.ajax({
							url: "'.base_url().$this->url.'colorcxc",
							type: "POST",dataType: "json",
							async: false,
							data: {"numero": aData.numero},
							success:
							function(data){
								debe = data.debe;
							}
						});
						if(debe=="S"){
							$(this).jqGrid( "setCell", rid, "cxc","",{color:"#FFFFFF", background:"#BF1F1F" });
						}else{
							$(this).jqGrid( "setCell", rid, "cxc","",{color:"#FFFFFF", background:"#173552" });
						}
					}
					if(aData.factura != ""){
						$(this).jqGrid( "setCell", rid, "factura","",{color:"#000000", background:"#FFAC94" });
					}
				}
			');
		}

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setEdit(false);
		if($this->datasis->traevalor('RM','(S/N)')=='S'){
			$grid->setAdd(   $this->datasis->sidapuede('SNTE','INCLUIR%' ));
		}else{
			$grid->setAdd(false);
		}
		
		//$grid->setDelete($this->datasis->sidapuede('SNTE','BORR_REG%'));
		$grid->setDelete(false);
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

	function colorcxc(){
		// Array paso json
		$data = array();

		// Valores
		$dbnum = $this->input->post('numero');

		// Query
		$mSQL    = 'SELECT montod-abonosd as saldo FROM smov WHERE num_ref='.$dbnum.' AND tipo_ref="NE"';
		$dbsaldo = $this->datasis->dameval($mSQL);

		if($dbsaldo==0){
			$data['debe'] = 'N';
		}else{
			$data['debe'] = 'S';
		}

		echo json_encode($data);
	}

	//******************************************************************
	//
	function revisasmov($id){
		if (empty($id)) return true;
		$id = intval($id);
		$dbid = $this->rm->escape($id);

		$mSQL = "SELECT count(*) desde
				FROM snte a
				JOIN smov b ON a.transac = b.transac
				WHERE a.id = ".$dbid;
		$esta  = $this->datasis->dameval($mSQL);
		if ( $esta > 0 ) return true;

		$sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
		$snteem = $this->datasis->traevalor('SNTENDEM','Crea la cuenta por cobrar solo a empleados a costo');
		if ( $snteem == 'S' ) $sntend = 'S';
		if( $sntend=='S' ){
			$espersonal = $this->datasis->dameval('SELECT count(*) FROM snte a JOIN pers b ON a.cod_cli=b.enlace WHERE a.id='.$dbid);
			if( $snteem=='S' ){
				$espersonal = $this->datasis->dameval('SELECT count(*) FROM snte a JOIN pers b ON a.cod_cli=b.enlace WHERE a.id='.$dbid);
				if ( $espersonal==1 ){  //Es empleado
					$mnumnd = 'I'.$this->datasis->fprox_numero('ndint',-1);
					$mSQL = "
						INSERT IGNORE INTO smov (cod_cli, nombre, tipo_doc, fecha, impuesto, abonos, vence, tipo_ref, num_ref, estampa, hora, transac, usuario, codigo, descrip, nroriva, emiriva, numero, observa1, monto)
						SELECT b.cod_cli, b.nombre, 'ND' tipo_doc, fecha, 0 impuesto, 0 abonos, vence, 'NE' tipo_ref, b.numero num_ref, b.estampa, b.hora, b.transac, b.usuario, 'NOCON' codigo, 'NOTA DE CONTABILIDAD' descrip, '' nroriva, '' emiriva, '${mnumnd}' numero, 'ENTREGA A PERSONAL' observa1, b.stotal as  monto
						FROM itsnte a
						JOIN snte   b ON a.numero = b.numero
						JOIN pers   c ON c.enlace = b.cod_cli
						WHERE a.ultimo > 0 AND b.tipo <> 'A' AND b.id = $dbid";
					$this->rm->query($mSQL);
				}
			}
		}
	}


	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('remision.snte');

		$response   = $grid->getData('remision.snte', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper     = $this->input->post('oper');
		$id       = $this->input->post('id');

		//$autoriza = strtoupper($this->input->post('autoriza'));
		$vende   = $this->input->post('vende');
		$numero   = $this->input->post('numero');
		$data   = $_POST;
		$mcodp  = 'numero';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);

		if ($oper == 'edit') {
			
			$this->db->where("id", $id);
			$this->db->update('remision.snte', $data);
			logusu('snte',"VEndedor. de Remision ID ${id} codigo ${vende} MODIFICADO");
			//logusu('SNTE',"VENDEDOR ".$vende." De REMISION ".$numero." MODIFICADO");
			echo "Pedido Modificado";
		}


		// $this->load->library('jqdatagrid');
		// $oper   = $this->input->post('oper');
		// $id     = $this->input->post('id');
		// $data   = $_POST;
		// $mcodp  = 'id';
		// $check  = 0;

		// unset($data['oper']);
		// unset($data['id']);
		// if($oper == 'add'){
		// 	/*
		// 	if(false == empty($data)){
		// 		$check = $this->datasis->dameval("SELECT count(*) FROM snte WHERE $mcodp=".$this->rm->escape($data[$mcodp]));
		// 		if ( $check == 0 ){
		// 			$this->rm->insert('snte', $data);
		// 			echo "Registro Agregado";

		// 			logusu('SNTE',"Registro ????? INCLUIDO");
		// 		} else
		// 			echo "Ya existe un registro con ese $mcodp";
		// 	} else
		// 		echo "Fallo Agregado!!!";
		// 	*/

		// }elseif($oper == 'edit'){
		// 	unset($data[$mcodp]);

		// 	$posibles=array('factura', 'observa');
		// 	foreach($data as $ind=>$val){
		// 		if(!in_array($ind,$posibles)){
		// 			echo 'Campo no permitido ('.$ind.')';
		// 			return false;
		// 		}
		// 	}

		// 	// Solo puede cambiar si empieza por _
		// 	$mnumero  = $this->datasis->dameval("SELECT numero  FROM snte WHERE id=${id}");
		// 	if(isset($data['factura'])){
		// 		$mFactura = $this->datasis->dameval("SELECT TRIM(factura) AS v FROM snte WHERE id=${id}");
		// 		if(strlen($mFactura)==0){
		// 			unset($data['factura']);
		// 		}elseif($mFactura[0] != '_'){
		// 			unset($data['factura']);
		// 		}
		// 	}

		// 	$this->rm->where('id', $id);
		// 	$this->rm->update('snte', $data);
		// 	logusu('snte',"Nro. de Factura Cambiado ${mFactura} en la orden ${numero} MODIFICADO");
		// 	echo "Orden ${mnumero} Cambiada";
		// }elseif($oper == 'del'){
		// 	echo 'Deshabilitado';
		// }
	}

	//******************************************************************
	// Marca Nota Para Guia de Movilizacion
	function marcaguiamov(){
		$rt  = array();
		$ids = $this->input->post('ids');

		if($ids!==false){
			foreach($ids as $id){
				$dbid	= $this->rm->escape("$id");
				$mSQL	= "SELECT numero, guiamov FROM snte WHERE id=${dbid}";
				$rows	= $this->datasis->damerowr("$mSQL");

				if(empty($rows['guiamov'])){
					$numero = $this->datasis->fprox_numeror('nguiane');
					$dbnum	= $this->rm->escape($numero);
					$mSQL	= "UPDATE snte SET guiamov=${dbnum} WHERE id=${dbid}";
					$this->rm->query($mSQL);
				}else{
					$rt['msj'] = 'La Nota Nro: '.$rows['guiamov'].' ya tiene guia de movilizacion';
					echo json_encode($rt);
					return false;
				}
			}
		}

		$rt['msj'] = 'Notas Marcadas Con Exito!!!';
		echo json_encode($rt);
	}

	//******************************************************************
	// Marca Nota Para Cobro Izquierda
	function marcarne(){
		//Defina array y recibe ids
		$rt  = array();
		$ids = $this->input->post('ids');
		//Valida que ids no este vacio
		if($ids!==false){
			//Valida que existan las tablas de izquierda
			if(!$this->rm->table_exists('smovizq')){
				$rt['msj'] = 'No existe la tabla smovizq, por favor solicite soporte';
			}elseif(!$this->rm->table_exists('sfpaizq')){
				$rt['msj'] = 'No existe la tabla sfpaizq, por favor solicite soporte';
			}else{
				//Validaciones antes de insertar
				foreach($ids as $id){
					$dbnum  = $this->datasis->damevalr('SELECT numero FROM snte WHERE id='.$this->rm->escape($id));
					//Valida que no pase 2 veces
					$mSQL   = 'SELECT COUNT(*) FROM smovizq WHERE tipo_doc = "NE" AND numero='.$this->rm->escape($dbnum);
					$rowizq = $this->datasis->damevalr($mSQL);
					if($rowizq>0){
						$rt['msj'] = 'La N.E. Nro: '.$dbnum.' Ya se encuentra marcada';
						echo json_encode($rt);
						return false;
					}
					//Valida que no exista en smov del real
					$mSQL   = 'SELECT COUNT(*) FROM smov WHERE tipo_ref="NE" AND num_ref='.$this->rm->escape($dbnum);
					$rowizq = $this->datasis->damevalr($mSQL);
					if($rowizq>0){
						$rt['msj'] = 'La N.E. Nro: '.$dbnum.' Se encuentra en cuentas por cobrar del sistema real, si desea cobrarla por aca debe eliminarla primero de cuentas por cobrar';
						echo json_encode($rt);
						return false;
					}
				}
				//Inserta notas en smovizq
				foreach($ids as $id){
					//Busca campos a pasar a smovizq
					$mSQL    = 'SELECT * FROM snte WHERE id='.$this->rm->escape($id);
					$rowsnte = $this->datasis->damerowr($mSQL);
					//Inserta notas en smovizq
					$data = array();
					$data['cod_cli']     = $rowsnte['cod_cli'];
					$data['nombre']      = $rowsnte['nombre'];
					$data['dire1']       = $rowsnte['dir_cli'];
					$data['dire2']       = $rowsnte['dir_cl1'];
					$data['tipo_doc']    = 'NE';
					$data['numero']      = $rowsnte['numero'];
					$data['fecha']       = $rowsnte['fecha'];
					$data['monto']       = $rowsnte['gtotal'];
					$data['impuesto']    = $rowsnte['impuesto'];
					$data['abonos']      = 0;
					$data['vence']       = $rowsnte['fecha'];
					$data['observa1']    = $rowsnte['observa'];
					$data['fecha_op']    = date('Y-m-d');
					$data['usuario']     = $this->session->userdata('usuario');
					$data['estampa']     = date('Y-m-d');
					$data['hora']        = date('H:i:s');
					$data['transac']     = $rowsnte['transac'];
					$data['vendedor']    = $rowsnte['vende'];
					$data['moneref']     = 'VES';
					$data['dolarcambio'] = $rowsnte['dolarcambio'];
					$data['montod']      = $rowsnte['gtotald'];
					$data['impuestod']   = $rowsnte['impuestod'];
					$data['mascara']     = 'VES';

					$this->rm->insert('smovizq', $data);

					//Marca la NE en snte del real
					$mSQL = 'UPDATE snte SET cxcizq="S" WHERE id='.$this->rm->escape($id);
					$this->rm->query($mSQL);
				}
			}
		}
		$rt['msj'] = 'Notas Marcadas Con Exito!!!';
		echo json_encode($rt);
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
				$mSQL = 'SELECT cliente cod_cli, nombre, dire11 dir_cli, dire12 dir_cl1 FROM scli WHERE id='.$this->rm->escape($idscli);
				$sclirow = $this->datasis->damerow($mSQL);
				if(!empty($sclirow)){
					foreach($ids as $id){
						$i++;
						$this->rm->where('id',$id);
						$this->rm->update('snte',$sclirow);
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
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM snte');
		}
		if(empty($id)) return '';
		$dbid = intval($id);

		$numero   = $this->datasis->dameval("SELECT numero FROM remision.snte WHERE id=${dbid}");
		$dbnumero = $this->rm->escape($numero);

		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->rm->list_fields('remision.itsnte');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid     = $this->jqdatagrid;
		$mSQL     = "SELECT * FROM remision.itsnte WHERE numero=${dbnumero} ${orderby}";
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


	function dataedit($id='',$tipo='',$create=''){
		$this->rapyd->load('dataobject','datadetails');
		//echo '1: '.$create.' 2: '.$id.' 3: '.$tipo;

		//Para el uso de agencias
		$agencias = $this->datasis->traevalor('AGENCIAS','Permite el uso de agencias');
		$agcodusu = $this->rm->escape($this->session->userdata('usuario'));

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

		//$do = new DataObject('snte');
		//$do->rel_one_to_many('itsnte', 'itsnte', 'numero');
		//$do->pointer('scli' ,'scli.cliente=snte.cod_cli','scli.tipo AS sclitipo','left');
		//$do->rel_pointer('itsnte','sinv','itsnte.codigo=sinv.codigo',
		//'sinv.descrip AS sinvdescrip,
		//sinv.base1 AS sinvprecio1,
		//sinv.base2 AS sinvprecio2,
		//sinv.base3 AS sinvprecio3,
		//sinv.base4 AS sinvprecio4,
		//sinv.iva AS sinviva,
		//sinv.peso AS sinvpeso,
		//sinv.tipo AS sinvtipo,
		//sinv.pond AS sinvpond,
		//sinv.ultimo AS sinvultimo,
		//sinv.standard AS sinvstantard,
		//sinv.dolar AS sinvdolar');

		//$edit = new DataDetails('Nota de entrega', $do);
		//$edit->on_save_redirect=false;
		//$edit->set_rel_title('itsnte','Producto <#o#>');

		$do = new DataObject('remision.snte');
		$do->rel_one_to_many('itsnte', 'remision.`itsnte', 'numero');
		$do->pointer('scli' ,'scli.cliente=snte.cod_cli','scli.tipo AS sclitipo','left');
		$do->rel_pointer('remision.itsnte','sinv','remision.itsnte.codigo=sinv.codigo',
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

		$edit = new DataDetails('Nota de entrega', $do);
		$edit->on_save_redirect=false;
		$edit->set_rel_title('remision.itsnte','Producto <#o#>');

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
		$edit->fecha->onchange = 'selectmascara()';

		if($agencias == 'S'){
			$edit->vende = new  dropdownField ('Vendedor', 'vende');
			$edit->vende->options('SELECT vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend AS a JOIN agenciasvend AS b ON a.vendedor = b.codvend JOIN agenciasusu AS c ON c.codagen = b.codagen WHERE tipo!="I" AND c.codusu = '.$agcodusu.' ORDER BY vendedor');
			$edit->vende->style='width:200px;';
			$edit->vende->size = 5;
		}else{
			$vend=$this->secu->getvendedor();
			$edit->vende = new  dropdownField ('Vendedor', 'vende');
			$edit->vende->options('SELECT vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend WHERE tipo!="I" ORDER BY vendedor');
			$edit->vende->style='width:200px;';
			$edit->vende->insertValue=$vend;
			$edit->vende->size = 5;
		}

		//Mascara de N.E. en dolares
		$mascara=$this->datasis->traevalor('SNTEMASCARAD','(S/N)Mascara de N.E. en dolares');
		if($mascara=='S'){
			$edit->mascara = new  dropdownField ('Moneda', 'mascara');
			$edit->mascara->rule = 'required';
			$edit->mascara->style= 'width:120px;';
			$edit->mascara->options('SELECT moneda, CONCAT(moneda,\' \',descrip) descrip FROM mone WHERE mascara="S" ORDER BY moneda');
			$edit->mascara->insertValue = 'VES';
			$edit->mascara->onchange    = 'selectmascara()';
		}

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

		//Tasa Dolar
		$edit->dolarcambio = new inputField('Tasa','dolarcambio');
		$edit->dolarcambio->rule = 'required';
		$edit->dolarcambio->style= 'width:110px;text-align:right;color:#000000;background-color:#FFFFFF;border-width: 1px;border-style: rige;';
		$edit->dolarcambio->insertValue=number_format($this->datasis->tasadolar(), 2, '.', '');
		$edit->dolarcambio->size = 20;
		$edit->dolarcambio->maxlength = 28;
		$edit->dolarcambio->onchange = 'selectmascara()';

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

		if($agencias == 'S'){
			$edit->almacen = new  dropdownField ('Almac&eacute;n', 'almacen');
			$edit->almacen->rule = 'required|existecaub';
			$edit->almacen->style= 'width:200px;';
			$edit->almacen->option('','Seleccionar');
			$edit->almacen->options('SELECT TRIM(ubica) AS c, CONCAT(ubica,\' \',ubides) nombre FROM caub AS a JOIN agenciasalma AS b ON a.ubica = b.codalma JOIN agenciasusu AS c ON c.codagen = b.codagen WHERE gasto<>"S" AND invfis="N" AND c.codusu = '.$agcodusu.' ORDER BY ubica');
		}else{
			$edit->almacen = new  dropdownField ('Almac&eacute;n', 'almacen');
			$edit->almacen->rule = 'required|existecaub';
			$edit->almacen->style= 'width:200px;';
			$edit->almacen->option('','Seleccionar');
			$alma = $this->secu->getalmacen();
			if(empty($alma)){
				$alma = $this->datasis->traevalor('ALMACEN');
				$edit->almacen->options('SELECT TRIM(ubica) AS c, CONCAT(ubica,\' \',ubides) nombre FROM caub WHERE gasto<>"S" AND invfis="N" ORDER BY ubica');
			}else{
				$dbalma = $this->rm->escape($alma);
				$edit->almacen->options("SELECT TRIM(ubica) AS c, CONCAT(ubica,' ',ubides) nombre FROM caub WHERE ubica=${dbalma} ORDER BY ubica");
				$edit->almacen->insertValue=$alma;
			}
		}

		$edit->orden = new inputField('Orden', 'orden');
		$edit->orden->size = 10;

		//Opcion de pasar a cxc
		$sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
		if($sntend=='S'){
			$edit->cxc = new  dropdownField ('Pasar a CXC', 'cxc');
			$edit->cxc->rule = 'required';
			$edit->cxc->style= 'width:50px;';
			//$edit->cxc->option('S','SI');
			$edit->cxc->option('N','NO');
			$edit->cxc->insertValue = 'N';
			$limitecxcno = $this->datasis->traevalor('SNTELIMITENOCXC','(S/N)Pide limite de credito cuando NO va a cxc');
			if($limitecxcno == 'S')$edit->cxc->onchange   = 'cxclimite()';

			$edit->cxciva = new  dropdownField ('Pasar Con IVA', 'cxciva');
			$edit->cxciva->rule = 'required';
			$edit->cxciva->style= 'width:50px;';
			$edit->cxciva->option('S','SI');
			$edit->cxciva->option('N','NO');
			$edit->cxciva->insertValue = 'N';
			//$edit->cxciva->onchange   = 'cxclimite()';
		}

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
		$edit->lote->db_name  = 'lote';
		$edit->lote->css_class= 'inputnum';
		$edit->lote->rel_id   = 'itsnte';
		$edit->lote->maxlength= 5;
		$edit->lote->size     = 4;
		$edit->lote->autocomplete=false;
		$edit->lote->disable_paste=true;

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
		//$edit->precio->rule      = 'required|positive|callback_chpreca[<#i#>]';
		$edit->precio->rule      = 'required|positive';
		$edit->precio->readonly  = true;
		$edit->precio->style    = 'width:98%';

		$edit->importe = new inputField('Importe <#o#>', 'importe_<#i#>');
		$edit->importe->db_name='importe';
		$edit->importe->size=10;
		$edit->importe->css_class='inputnum';
		$edit->importe->rel_id   ='itsnte';
		$edit->importe->style    ='width:98%';
		$edit->importe->type     ='inputhidden';

		//Importe en dolares
		$sntedolar=$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de notas de entrega con campos dolarizados');
		if($sntedolar=='S'){
		$edit->imported = new inputField('Importe <#o#>', 'imported_<#i#>');
		$edit->imported->db_name='imported';
		$edit->imported->type      ='inputhidden';
		$edit->imported->size=10;
		$edit->imported->css_class='inputnum';
		$edit->imported->rel_id   ='itsnte';
		$edit->imported->showformat ='decimal';
		}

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

		//Diferencia devolucion de nota
		$edit->tipo_doc = new inputField('Tipo', 'tipo_doc');
		$edit->tipo_doc->size = 5;
		$edit->tipo_doc->type='inputhidden';
		$edit->tipo_doc->maxlength=5;

		if($tipo=='D'){
			$edit->tipo_doc->insertValue = 'D';
			//Numero de NE devuelta
			$dbnum = $this->datasis->damevalr("SELECT numero FROM snte WHERE id = ${id}");
			$edit->devuelve = new inputField('Dev', 'devuelve');
			$edit->devuelve->size = 10;
			$edit->devuelve->type='inputhidden';
			$edit->devuelve->maxlength=10;
			$edit->devuelve->insertValue = "$dbnum";
		}else{
			$edit->tipo_doc->insertValue = 'E';
		}

		$edit->precioso  = new hiddenField('precioso', 'precioso');
		$edit->precioso->size = 20;
		$edit->precioso->css_class='inputnum';

		$edit->origen  = new hiddenField('origen', 'origen');
		$edit->origen->size = 20;
		$edit->origen->css_class='inputnum';

		$edit->movido  = new inputField('movido', 'movido');
		$edit->movido->size = 1;
		$edit->movido->css_class='inputnum';
		$edit->movido->insertValue = 'N';

		$edit->dolar = new inputField('dolar', 'dolar');
		$edit->dolar->css_class= 'inputnum';
		$edit->dolar->maxlength= 5;
		$edit->dolar->size     = 5;
		$edit->dolar->rule     = 'required|positive|callback_chcananeg[<#i#>]';
		$edit->dolar->insertValue = '0.00';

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
			$this->load->view('view_snterm', $conten);
		}
	}

	//******************************************************************
	// Cierre de Nota de Entrega
	function cierrasnte($id){
		$id = intval($id);
		$rt = array('status'=>'B','msj'=>'');
		if($this->datasis->sidapuede('SNTE','MODIFICA%') || $this->datasis->sidapuede('SNTE','SNTEMODI%')){
			if($id>0){
				$dbnumero= $this->datasis->dameval("SELECT numero FROM snte WHERE id=${id}");
				$rowsmov = $this->datasis->dameval("SELECT abonos FROM smov WHERE num_ref=${dbnumero} AND tipo_ref='NE'");
				if($rowsmov <=0){
					$rowval  = $this->datasis->damerow("SELECT TRIM(factura) AS factura, tipo FROM snte WHERE id=${id}");
					if(!empty($rowval)){
						if(empty($rowval['factura']) && $rowval['tipo']!='A' && $rowval['tipo']!='C'){
							$mSQL = "UPDATE snte SET tipo='C' WHERE id=${id}";
							$ban=$this->rm->simple_query($mSQL);
							if($ban===false){
								memowrite($mSQL,'snte');
								$rt['msj'] = 'No se pudo cambiar';
							}else{
								$rt['status'] = 'A';
								$rt['msj'] = 'Cambio exitoso';
								$rowsmov = $this->datasis->dameval("SELECT COUNT(*) FROM smov WHERE num_ref=${dbnumero} AND tipo_ref='NE'");
								if($rowsmov > 0){
									$mSQL = "DELETE FROM smov WHERE num_ref=${dbnumero} AND tipo_ref='NE'";
									$this->rm->query($mSQL);
								}
							}
						}
					}
				}else{
					$rt['status'] = 'C';
					$rt['msj'] = 'La nota tiene abonos, no se pudo ser cerrada';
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
	// Anexo a la NN
	function tabla($id=0){
		$id = intval($id);
		if($id==0){
			$id = isset($_REQUEST['id'])  ? intval($_REQUEST['id']) : 0;
		}
		// Revisa si tiene la CxC
		$this->revisasmov($id);

		$salida = '';
		if($id>0){
			$rowval  = $this->datasis->damerow("SELECT a.cod_cli, a.factura, b.fecha FROM snte AS a LEFT JOIN sfac AS b ON a.factura=b.numero AND b.tipo_doc='F' WHERE a.id=${id} LIMIT 1");
			if(empty($rowval)){
				return '';
			}

			if(!empty($rowval['fecha'])){
				$salida .= '<div style="text-align:center">Facturado el <b>'.dbdate_to_human($rowval['fecha']).'</b></div>';
			}

			$factura  = trim($rowval['factura']);
			$cliente  = trim($rowval['cod_cli']);
			$dbcliente= $this->rm->escape($cliente);
			$dbfactura= $this->rm->escape($factura);

			$mSQL  = "SELECT cod_cli, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos FROM smov WHERE cod_cli=${dbcliente} AND abonos<>monto AND tipo_doc<>'AB' ORDER BY fecha DESC";
			$query = $this->rm->query($mSQL);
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

	function sntefactura(){
		$factura = $this->uri->segment($this->uri->total_segments());
		$numero  = $this->uri->segment($this->uri->total_segments()-1);
		$dbnumero= $this->rm->escape($numero);
		$cod_cli = $this->datasis->dameval("SELECT cod_cli FROM snte WHERE numero=${dbnumero}");
		$fecha   = $this->datasis->dameval("SELECT fecha FROM snte WHERE numero=${dbnumero}");

		//revisa si elimina el nro
		if($factura == 0){
			$this->rm->simple_query("UPDATE snte SET factura='', fechafac=0 WHERE numero='$numero'");
			logusu('snte',"Quita Nro. Factura ${numero}");
			echo 'Nro de Factura eliminado';
		}else{
			$dbcod_cli = $this->rm->escape($cod_cli);
			$dbfactura = $this->rm->escape($factura);
			$cfact = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE tipo_doc='F' AND numero=${dbfactura} AND cod_cli=${dbcod_cli}");
			$cfact = intval($cfact);
			if($cfact==1){
				$fechafac   = $this->datasis->dameval("SELECT fecha FROM sfac WHERE tipo_doc='F' AND numero=${dbfactura} AND cod_cli=${dbcod_cli}");
				$dbfechafac = $this->rm->escape($fechafac);
				$this->rm->simple_query("UPDATE snte SET factura=${dbfactura}, fechafac=${dbfechafac} WHERE numero=${dbnumero}");
				logusu('snte',"Cambia Nro. Factura ${numero} -> ${factura}");
				echo 'Nro de Factura Cambiado';
			}else{
				echo 'Esa Factura no corresponde';
			}
		}
	}

	function _pre_insert($do){
		$tipo_doc   = $do->get('tipo_doc');
		if($tipo_doc=='D'){
			$numero  = 'D'.$this->datasis->fprox_numeror('nncizq',-1);
			$transac = 'D'.$this->datasis->fprox_numeror('ntransaizq',-1);
		}else{
			$numero  = $this->datasis->fprox_numeror('nsnte');
			$transac = $this->datasis->fprox_numeror('ntransa');
		}
		$fecha   	= $do->get('fecha');
		$vende   	= $do->get('vende');
		$usuario 	= $do->get('usuario');
		$estampa 	= $do->get('estampa');
		$hora    	= $do->get('hora');
		$codcli  	= $do->get('cod_cli');
		$tasaaplica = $do->get('dolarcambio');
		$totalg  	= $do->get('gtotal');

		//Pide limite de credito cuando NO va a cxc
		if($tipo_doc=='E'){
			if($this->datasis->traevalor('SNTELIMITENOCXC','(S/N)Pide limite de credito cuando NO va a cxc') == 'S'){
				$limite  = $this->datasis->dameval("SELECT limite  FROM scli WHERE cliente='$codcli'");
				$credito = $this->datasis->dameval("SELECT credito FROM scli WHERE cliente='$codcli'");
				if($limite>0 && $credito=='S'){
					$saldo = $this->datasis->dameval("SELECT SUM(monto-abonos) AS saldo FROM smov WHERE cod_cli='$codcli'");
					$suma  = $saldo+$totalg;
					$resta = $limite-$suma;
					if($resta<=0){
						$aprueba = 'N';
					}else{
						$aprueba = 'S';
					}

				}else{
					$aprueba = 'N';
				}
				if($aprueba=='N'){
					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='El cliente no posee suficiente limite de credito';
					return false;
				}
			}
		}

		$dbcodcli = $this->rm->escape($codcli);
		$nombre   = $this->datasis->dameval("SELECT nombre FROM scli WHERE cliente=${dbcodcli}");
		$do->set('nombre',$nombre);

		$iva=$stotal=0;
		$cana=$do->count_rel('itsnte');
		for($i=0;$i<$cana;$i++){
			$codigo    = $this->rm->escape($do->get_rel('itsnte','codigo',$i));
			$itcana    = $do->get_rel('itsnte','cana',$i);
			$itprecio  = $do->get_rel('itsnte','precio',$i);
			$itiva     = $do->get_rel('itsnte','iva',$i);
			$itimporte = $itprecio*$itcana;
			$iiva      = $itimporte*($itiva/100);
			$do->set_rel('itsnte','transac',  $transac,$i);

			$do->set_rel('itsnte','importe'  ,$itimporte,$i);
			$do->set_rel('itsnte','mostrado' ,$itimporte+$iiva,$i);
			$do->set_rel('itsnte','dolarcambio' ,$tasaaplica,$i);

			$sinv = $this->datasis->damereg('SELECT pond, ultimo,standard, dolar FROM sinv WHERE codigo='.$codigo);
			$do->set_rel('itsnte','pond',     	 $sinv['pond'],$i);
			$do->set_rel('itsnte','ultimo',   	 $sinv['ultimo'],$i);
			$do->set_rel('itsnte','standard', 	 $sinv['standard'],$i);
			$do->set_rel('itsnte','dolar',    	 $sinv['dolar'],$i);

			$iva    +=$iiva ;
			$stotal +=$itimporte;
		}
		$gtotal=$stotal+$iva;
		$do->set('tipo'        ,'E');
		$do->set('transac' 	   ,$transac);
		$do->set('stotal'  	   ,round($stotal,2));
		$do->set('gtotal'  	   ,round($gtotal,2));
		$do->set('impuesto'	   ,round($iva   ,2));
		$do->set('numero'  	   ,$numero);
		$do->set('dolarcambio' ,round($tasaaplica,2));
		$do->set('tipo_doc'    ,$tipo_doc);

		return true;
	}

	//Crea NC en smovizq por devolucion
	function nc_smovizq($transac,$numero){
		$dbtransac 	= $this->rm->escape($transac);
		$numdevu	= $this->datasis->damevalr("SELECT devuelve FROM snte WHERE transac=${dbtransac}");
		$dbnumdevu	= $this->rm->escape($numdevu);
		$mSQL 		= "SELECT cod_cli, nombre, dir_cli, dir_cl1, fecha, stotal, impuesto, gtotal, numero, estampa,
						hora, usuario, dolarcambio, vende, stotald, impuestod, gtotald
						FROM snte WHERE transac=${dbtransac}";
		$snterows 	= $this->datasis->damerowr($mSQL);
		/*
		$numero		= $this->datasis->fprox_numero('nncizq');
		$numero		= str_pad($numero, 8, '0', STR_PAD_LEFT);
		$transacizq	= $this->datasis->fprox_numero('ntransaizq');
		$transacizq	= str_pad($transacizq, 8, '0', STR_PAD_LEFT);*/

		$data=array();
		$data['cod_cli']    = $snterows['cod_cli'];
		$data['nombre']     = $snterows['nombre'];
		$data['dire1']      = $snterows['dir_cli'];
		$data['dire2']      = $snterows['dir_cl1'];
		$data['tipo_doc']   = 'NC';
		$data['numero']     = $numero;
		$data['fecha']      = $snterows['fecha'];
		$data['monto']      = floatval($snterows['gtotal']);
		$data['impuesto']   = floatval($snterows['impuesto']);
		$data['abonos']     = floatval($snterows['gtotal']);
		$data['vence']      = $snterows['fecha'];
		$data['tipo_ref']   = 'NE';
		$data['num_ref']    = $numdevu;
		$data['observa1']   = 'POR DEVOLUCION DE NE'.$numdevu;
		$data['estampa']    = $snterows['estampa'];
		$data['hora']       = $snterows['hora'];
		$data['transac']    = $transac;
		$data['usuario']    = $snterows['usuario'];
		$data['codigo']     = '';
		$data['descrip']    = '';
		$data['montasa']    = floatval($snterows['stotal']);
		$data['monredu']    = 0;
		$data['monadic']    = 0;
		$data['tasa']       = floatval($snterows['impuesto']);
		$data['reducida']   = 0;
		$data['sobretasa']  = 0;
		$data['exento']     = 0;
		$data['vendedor']   = $snterows['vende'];
		$data['reduiva']    = 0;
		$data['rebamonto']  = 0;
		$data['dolarcambio']= floatval($snterows['dolarcambio']);
		$data['montod']     = floatval($snterows['gtotald']);
		$data['impuestod']  = floatval($snterows['impuestod']);
		$data['abonosd']    = floatval($snterows['gtotald']);
		$data['montasad']   = floatval($snterows['stotald']);
		$data['monredud']   = 0;
		$data['monadicd']   = 0;
		$data['tasad']      = floatval($snterows['impuestod']);
		$data['reducidad']  = 0;
		$data['sobretasad'] = 0;
		$data['exentod']    = 0;

		$this->rm->insert('smovizq', $data);

		//Abona NE
		$mont 	 = floatval($snterows['gtotal']);
		$montd 	 = floatval($snterows['gtotald']);
		$mSQL	 = "UPDATE smovizq SET abonos=abonos+$mont, abonosd=abonosd+$montd WHERE numero=${dbnumdevu} AND tipo_doc='NE'";
		$this->rm->query($mSQL);
		$mSQL	 = "UPDATE snte SET abonosd=abonosd+$montd WHERE numero=${dbnumdevu} AND tipo_doc='E'";
		$this->rm->query($mSQL);

		$dbnumero = $this->rm->escape($numero);
		//Cambia el tipo en snte
		$mSQL = "UPDATE snte SET tipo='D' WHERE numero=${dbnumero}";
		$this->rm->query($mSQL);
		//Inserta numero de nota devuelta
		$numven = str_pad($numdevu, 8, "0", STR_PAD_LEFT);
		$mSQL   = "UPDATE snte SET devuelve = '$numdevu' WHERE numero = ${dbnumero}";
		$this->rm->query($mSQL);
		//Coloca las cantidades negativas
		$mSQL = "UPDATE itsnte SET cana=(-1)*cana WHERE numero = ${dbnumero}";
		$this->rm->query($mSQL);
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
		$smonto   = $do->get('stotal');
		$iva      = $do->get('impuesto');
		$cxc 	  = $do->get('cxc');
		$cxciva   = $do->get('cxciva');
		$tipo_doc = $do->get('tipo_doc');
		$vende    = $do->get('vende');
		$orden    = $do->get('orden');
		$ppago	  = $do->get('ppago');

		$totalcana= 0;

		$totstandard = 0;
		$totultimo   = 0;
		$totpond     = 0;
		$totdolar    = 0;

		$dbnumero = $this->rm->escape($numero);
		$dbalmacen= $this->rm->escape($almacen);

		$cana=$do->count_rel('itsnte');
		for($i=0;$i<$cana;$i++){
			$itcodigo   = $do->get_rel('itsnte','codigo',$i);
			$itcana     = $do->get_rel('itsnte','cana'  ,$i);
			$lote       = trim($do->get_rel('itsnte','lote'  ,$i));
			$preca      = $do->get_rel('itsnte','precio' ,$i);
			$dbtransac  = $this->rm->escape($transac);
			$dbcodigoa  = $this->rm->escape($itcodigo);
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

			if($tipo_doc=='D'){
				//Devuelve cantidades en sinv
				$this->datasis->sinvcarga($itcodigo, $almacen, $itcana);
			}else{
				$this->datasis->sinvcarga($itcodigo, $almacen, (-1)*$itcana);
			}

			// Carga lotes
			$usalote   = $this->datasis->dameval('SELECT lote FROM sinv WHERE codigo='.$dbcodigoa);
			if(strlen($lote) > 0 && $usalote == 'S'){
				// Busca el lote y trae vencimiento
				$dblote    = $this->rm->escape($lote);
				$dbtransac = $this->rm->escape($transac);
				$dbdepo    = $this->rm->escape($almacen);
				$canti     = (-1)*$itcana;
				$flote     = $this->datasis->dameval("SELECT vence FROM lotesinv WHERE codigo=${dbcodigoa} AND lote=${dblote}");
				$dbflote   = $this->rm->escape($flote);
				//$preca     = $do->get_rel('sitems','preca',$i);
				$mSQL = "SELECT COUNT(*) AS a FROM lotesinv WHERE codigo=${dbcodigoa} AND lote=${dblote}";
				if($this->datasis->dameval($mSQL) == 1){
					$mSQL = "UPDATE lotesinv SET existen=existen+${canti} WHERE codigo=${dbcodigoa} AND lote=${dblote}";
					$ban=$this->rm->query($mSQL);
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
				$ban=$this->rm->query($mSQL);
				if(!$ban){ memowrite($mSQL,'sitems'); $error++; }
			}
		}

		$codigo=$do->get('numero');

		$snteorden = $this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
		$sntend    = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
		$snteem    = $this->datasis->traevalor('SNTENDEM','Crea la cuenta por cobrar solo a empleados a costo');
		if( $sntend=='S')
		if ( $snteem == 'S' ) $sntend = 'S';
		if( $sntend=='S' && $cxc=='S'){
			$data=array();
			//**********************************************************
			//Graba orden en smov
			//
			if($snteorden=='S'){
				if(!empty($orden)){
					$data['orden'] = $orden;
				}
			}
			//
			//**********************************************************
			$data['cod_cli']    = $cod_cli;
			$data['nombre']     = $nombre;
			$data['tipo_doc']   = 'ND';
			$data['fecha']      = $fecha;
			if($cxciva=='N'){
				$data['impuesto']   = 0;
			}else{
				$data['impuesto']   = $iva;
			}
			$data['vendedor']   = $vende;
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
			$espersonal = $this->datasis->dameval('SELECT count(*) FROM snte a JOIN pers b ON a.cod_cli=b.enlace WHERE a.numero='.$dbnumero);
			if( $snteem=='S' ){
				$espersonal  = $this->datasis->dameval('SELECT count(*) FROM snte a JOIN pers b ON a.cod_cli=b.enlace WHERE a.numero='.$dbnumero);
				$espersonal += $this->datasis->dameval('SELECT count(*) FROM snte a JOIN scli b ON a.cod_cli=b.cliente WHERE b.grupo IN ("099","098") AND a.numero='.$dbnumero);
				if ( $espersonal > 0 ){  //Es empleado
					$mnumnd = 'I'.$this->datasis->fprox_numero('ndint',-1);
					$data['numero']     = $mnumnd;
					$data['observa1']   = 'ENTREGA A PERSONAL';
					if($cxciva=='N'){
						$data['monto']      = $smonto; //$totultimo;
					}else{
						$data['monto']      = $totultimo; //$totultimo;
					}
					$mSQL = $this->rm->insert_string('smov', $data);
					$ban=$this->rm->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'snte'); }
				}
			} else {
				$mnumnd = 'I'.$this->datasis->fprox_numero('ndint',-1);
				$data['numero']     = $mnumnd;
				$data['observa1']   = 'NOTA DE ENTREGA POR COBRAR';
				if($cxciva=='N'){
					$data['monto']      = $smonto; //$monto;
				}else{
					$data['monto']      = $monto; //$monto;
				}
				$mSQL = $this->rm->insert_string('smov', $data);
				$ban=$this->rm->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'snte'); }
			}
		}

		// Revisa si viene de pfac
		//cambios aqui para pedidos clientes
		if (!empty($orden)){
			//Descuenta lo entregado
		$cana = $do->count_rel('itsnte');
		$pfacnum = $this->db->escape($orden);
		for($i=0;$i<$cana;$i++){
			$itcana    = floatval($do->get_rel('remision.itsnte','cana',$i));
			$itcodigoa = $do->get_rel('remision.itsnte','codigo',$i);
			$dbcodigoa = $this->db->escape($itcodigoa);
			
			if(!isset($ent_saldos[$itcodigoa])){
				$ent_saldos[$itcodigoa] = $itcana;
			}else{
				$ent_saldos[$itcodigoa]+= $itcana;
			}

			$drow=$this->datasis->damerow("SELECT entregado,cana FROM itpfac WHERE numa=${pfacnum} AND codigoa=${dbcodigoa}");
			if(!empty($drow)){
				$drow['cana']      = floatval($drow['cana']     );
				$drow['entregado'] = floatval($drow['entregado']);
				if($drow['entregado']< 0) $drow['entregado']=0;

				if($ent_saldos[$itcodigoa]+$drow['entregado'] > $drow['cana']){
					$itent=$drow['cana']-$drow['entregado'];
				}else{
					$itent=$ent_saldos[$itcodigoa];
				}
				$ent_saldos[$itcodigoa] = $ent_saldos[$itcodigoa]-$itent;

				$sql= "UPDATE itpfac SET entregado=IF(entregado+${itent}>cana,cana,entregado+${itent}) WHERE numa=${pfacnum} AND codigoa=${dbcodigoa}";
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'snterm'); $error++;}
			}
		}
			$hay = $this->datasis->dameval('SELECT count(*) FROM pfac WHERE cod_cli='.$this->rm->escape($cod_cli).' AND numero='.$this->rm->escape($orden));
			if ($hay == 1){
				$mSQL = 'UPDATE itpfac as c
				JOIN sinv as d on d.codigo=c.codigoa
				JOIN pfac as a on c.numa=a.numero
				SET a.status="C", observ1="Nota de Entrega '.$numero.'", d.exdes=IF(d.exdes>c.entregado,d.exdes-c.entregado,0),snte='.$this->db->escape($numero).'
				WHERE numero='.$this->rm->escape($orden);
				$ban=$this->db->query($mSQL);
				if(!$ban){ memowrite($mSQL,'snte'); $error++; }
			}
		}

		//Graba mascara en itsnte
		$dbtransac	 = $this->rm->escape($transac);
		$mascara	 = $this->datasis->dameval("SELECT mascara FROM snte WHERE transac = ${dbtransac}");
		if(empty($mascara)){
			$mascara = 'VES';
		}

		//Proceso de dolarizacion de campos
		$tasa=$this->datasis->tasadolar();
		if($tasa>0){
			$transac = $do->get('transac');
			$dolarcambio = $do->get('dolarcambio');
			$moneda = $do->get('mascara');
			
			$movido = $do->get('movido');

			if($movido=='N'){
				$this->dolarizacampos($transac,$mascara,$dolarcambio,$orden,$moneda);
			}else{
				$this->dolarizacamposm($transac,$mascara,$dolarcambio,$orden,$moneda);
			}
		}

		//Crea la NC en smovizq
		if($tipo_doc=='D')$this->nc_smovizq($transac,$numero);

		if($tipo_doc=='D'){
			logusu('snte',"Nota de entrega ${numero} Fecha: ${fecha}, Cliente: ${cod_cli}, Almacen: ${almacen}, Monto: ${monto}, Transac: ${transac}, Articulos: ${totalcana}, Renglones: ${cana}");
		}else{
			logusu('snte',"Nota de entrega ${numero} CREADA, Fecha: ${fecha}, Cliente: ${cod_cli}, Almacen: ${almacen}, Monto: ${monto}, Transac: ${transac}, Articulos: ${totalcana}, Renglones: ${cana}");
		}

	}

	//Chequea si puede o no vender negativo
	function chcananeg($val,$i){
		$almacen = $this->input->post('almacen');
		if(empty($almacen)){
			$this->validation->set_message('chcananeg', 'Falta el almacen');
			return false;
		}

		$codigo   = $this->input->post('codigo_'.$i);
		$dbcodigo = $this->rm->escape($codigo);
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
			$dbalmacen= $this->rm->escape($almacen);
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

	function chpreca($preca,$ind){
		$codigo  = $this->input->post('codigo_'.$ind);
		$dbcodigo= $this->rm->escape($codigo);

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

	//*************************
	// Anula Nota
	//
	function eliminar($id){
		$data = array();
		$data['status'] = 'A';
		$dbid = $this->rm->escape($id);
		$mSQL = "SELECT tipo,transac,numero,fecha,almacen,cod_cli,gtotal,factura FROM snte WHERE id=${dbid}";
		$rows = $this->datasis->damerowr($mSQL);

		if(!empty($rows)){
			$tipo     = $rows['tipo'];
			$transac  = $rows['transac'];
			$numero   = $rows['numero'];
			$fecha    = $rows['fecha'];
			$almacen  = $rows['almacen'];
			$cod_cli  = $rows['cod_cli'];
			$monto    = $rows['gtotal'];
			$factura  = trim($rows['factura']);
			$dbtransac= $this->rm->escape($transac);
			$dbnumero = $this->rm->escape($numero);
			$dbalmacen= $this->rm->escape($almacen);

			if($tipo=='C'){
				$data['mensaje']='La nota de entrega esta cerrada, no se puede anular';
				$data['status'] = 'B';
			}

			if($tipo=='A'){
				$data['mensaje']='La nota de entrega ya fue anulada';
				$data['status'] = 'B';
			}

			if($tipo=='E'){
				if(!empty($factura)){
					$data['mensaje']='No puede anular la nota ya que esta facturada.';
					$data['status'] = 'B';
				}else{
					$mSQL='UPDATE sinv
					JOIN remision.itsnte ON sinv.codigo=remision.itsnte.codigo
					SET sinv.existen=sinv.existen+remision.itsnte.cana
					WHERE remision.itsnte.numero='.$dbnumero;
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'snte'); }

					$mSQL='UPDATE itsinv
					JOIN remision.itsnte ON itsinv.codigo=remision.itsnte.codigo
					SET itsinv.existen=itsinv.existen+remision.itsnte.cana
					WHERE remision.itsnte.numero='.$dbnumero.' AND itsinv.alma='.$dbalmacen;
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'snte'); }

					$mSQL ="UPDATE snte SET tipo='A' WHERE numero = ${dbnumero}";
					$ban=$this->rm->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'snte'); }

					//Borra movimiento en smov si lo hay
					$this->rm->query('DELETE FROM smovizq WHERE transac='.$dbtransac);
					
				}
			}
		}else{
			$data['mensaje']='Ocurrio un error al intentar anular la nota, consulte con soporte';
			$data['status'] = 'B';
		}

		echo json_encode($data);
	}

	//*************************
	// Anula Nota
	//
	function eliminar_old($id){
		$data = array();
		$data['status'] = 'A';
		$dbid = $this->rm->escape($id);
		$mSQL = "SELECT tipo,transac,numero,fecha,almacen,cod_cli,gtotal,factura FROM snte WHERE id=${dbid}";
		$rows = $this->rm->damerow($mSQL);

		$tipo     = $rows['tipo'];
		$transac  = $rows['transac'];
		$numero   = $rows['numero'];
		$fecha    = $rows['fecha'];
		$almacen  = $rows['almacen'];
		$cod_cli  = $rows['cod_cli'];
		$monto    = $rows['gtotal'];
		$factura  = trim($rows['factura']);
		$dbtransac= $this->rm->escape($transac);
		$dbnumero = $this->rm->escape($numero);
		$dbalmacen= $this->rm->escape($almacen);

		if($tipo=='C'){
			$data['mensaje']='La nota de entrega esta cerrada, no se puede anular';
			return false;
		}

		if($tipo=='A'){
			$data['mensaje']='La nota de entrega ya fue anulada';
			return false;
		}

		if($tipo=='E'){
			if(!empty($factura)){
				$dbfactura= $this->rm->escape($factura);
				$mSQL = "SELECT COUNT(*) AS cana FROM sfac WHERE (factura=${dbfactura} OR maestra=${dbfactura}) AND tipo_doc='F'";
				$cana = intval($this->datasis->damevalr($mSQL));
				if($cana>0){
					$data['mensaje']='No puede anular la nota ya que esta facturada.';
					return false;
				}
			}
			$abonos = $this->datasis->damevalr('SELECT abonosd FROM smovizq WHERE transac='.$dbtransac);
			if($abonos > 0){
				$data['mensaje']='La nota de debito relacionada a esta nota esta abonada, debe primero reversar el pago.';
				return false;
			}

			$mSQL='UPDATE sinv
			JOIN remision.itsnte ON sinv.codigo=remision.itsnte.codigo
			SET sinv.existen=sinv.existen+remision.itsnte.cana
			WHERE remision.itsnte.numero='.$dbnumero;
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'snte'); }

			$mSQL='UPDATE itsinv
			JOIN remision.itsnte ON itsinv.codigo=remision.itsnte.codigo
			SET itsinv.existen=itsinv.existen+remision.itsnte.cana
			WHERE remision.itsnte.numero='.$dbnumero.' AND itsinv.alma='.$dbalmacen;
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'snte'); }

			$mSQL ="UPDATE snte SET tipo='A' WHERE numero = ${dbnumero}";
			$ban=$this->rm->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'snte'); }

			//Borra movimiento en smov si lo hay
			$this->rm->query('DELETE FROM smovizq WHERE transac='.$dbtransac);

			$totalcana=0;
			$cana=$do->count_rel('itsnte');
			for($i=0;$i<$cana;$i++){
				$totalcana = $do->get_rel('remision.itsnte','cana',$i);
			}

			logusu('snte',"Nota de entrega ${numero} ANULADA, Fecha: ${fecha}, Cliente: ${cod_cli}, Almacen: ${almacen}, Monto: ${monto}, Transac: ${transac}, Articulos: ${totalcana}, Renglones: ${cana}");

			$data['mensaje']='La nota de entrega fue anulada';
			echo json_encode($data);
			return false;
		}

		$data['mensaje']='Accion no valida';
		return false;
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
		$dbtransac= $this->rm->escape($transac);
		$dbnumero = $this->rm->escape($numero);
		$dbalmacen= $this->rm->escape($almacen);

		if($tipo=='C'){
			$do->error_message_ar['pre_del']='La nota de entrega esta cerrada, no se puede anular';
			return false;
		}

		if($tipo=='A'){
			$do->error_message_ar['pre_del']='La nota de entrega ya fue anulada';
			return false;
		}

		if($tipo=='E'){
			if(!empty($factura)){
				$dbfactura= $this->rm->escape($factura);
				$mSQL = "SELECT COUNT(*) AS cana FROM sfac WHERE (factura=${dbfactura} OR maestra=${dbfactura}) AND tipo_doc='F'";
				$cana = intval($this->datasis->dameval($mSQL));
				if($cana>0){
					$do->error_message_ar['pre_del']='No puede anular la nota ya que esta facturada.';
					return false;
				}
			}

			//Revis si tiene inventario fisico 
			$fechasin= str_replace("-", "", $fecha);
			$inv =  $this->datasis->dameval("SELECT count(a.codigo) as codigo
			FROM itstra AS a
			JOIN stra AS b ON a.numero = b.numero
			WHERE b.envia = 'INFI'
			  AND b.estampa >= $fechasin
			  AND a.codigo IN (SELECT codigo
			 FROM itsnte  AS a 
			 LEFT JOIN snte AS b ON  a.numero=b.numero
			 WHERE fecha = $fechasin)");

				if($inv > 0){
					$do->error_message_ar['pre_del']='Existe un inventario fisico despues de la fecha de emision de la nota';
					return false;
				}
				
			$abonos = $this->datasis->damevalr('SELECT abonosd FROM smovizq WHERE transac='.$dbtransac);
			if($abonos > 0){
				$do->error_message_ar['pre_del']='La nota de debito relacionada a esta nota esta abonada, debe primero reversar el pago.';
				return false;
			}

			$mSQL='UPDATE sinv
			JOIN remision.itsnte ON sinv.codigo=remision.itsnte.codigo
			SET sinv.existen=sinv.existen+remision.itsnte.cana
			WHERE remision.itsnte.numero='.$dbnumero;
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'snte'); }

			$mSQL='UPDATE itsinv
			JOIN remision.itsnte ON itsinv.codigo=remision.itsnte.codigo
			SET itsinv.existen=itsinv.existen+remision.itsnte.cana
			WHERE remision.itsnte.numero='.$dbnumero.' AND itsinv.alma='.$dbalmacen;
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'snte'); }

			$mSQL ="UPDATE snte SET tipo='A' WHERE numero = ${dbnumero}";
			$ban=$this->rm->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'snte'); }

			//Borra movimiento en smov si lo hay
			$this->rm->query('DELETE FROM smovizq WHERE transac='.$dbtransac);

			$totalcana=0;
			$cana=$do->count_rel('itsnte');
			for($i=0;$i<$cana;$i++){
				$totalcana = $do->get_rel('remision.itsnte','cana',$i);
			}

			logusu('snte',"Nota de entrega ${numero} ANULADA, Fecha: ${fecha}, Cliente: ${cod_cli}, Almacen: ${almacen}, Monto: ${monto}, Transac: ${transac}, Articulos: ${totalcana}, Renglones: ${cana}");

			$do->error_message_ar['pre_del']='La nota de entrega fue anulada';
			return false;
		}

		$do->error_message_ar['pre_del']='Accion no valida';
		return false;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='No se puede cambiar una nota de entrega';
		return false;
	}

	function _post_delete($do){
		$codigo=$do->get('numero');
		logusu('snte',"Nota de entrega ${codigo} ELIMINADA");
	}

	function sclibu(){
		$numero = $this->uri->segment(4);
		$id = $this->datasis->dameval("SELECT b.id FROM snte a JOIN scli b ON a.cod_cli=b.cliente WHERE numero='$numero'");
		redirect('ventas/scli/dataedit/show/'.$id);
	}

	function sfacprint($factura){
		$dbnumero=$this->rm->escape($factura);
		$mSQL='SELECT a.id FROM sfac AS a WHERE a.tipo_doc="F" AND a.numero='.$dbnumero;
		$sfac_id=$this->datasis->dameval($mSQL);
		if(!empty($sfac_id)){
			redirect('ventas/sfac/dataprint/modify/'.$sfac_id);
		}else{
			echo 'Factura no encontrada';
		}
	}

	//******************************************************************
	// Crea una Nota de entrega desde una Orden de Mercado Libre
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
		$mSQL = 'SELECT count(*) FROM scli WHERE rifci='.$this->rm->escape($rifci);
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
				$this->rm->insert('scli',$data);
		}else{
			$mSQL    = 'SELECT cliente FROM scli WHERE rifci='.$this->rm->escape($rifci);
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
	// Crea una Nota de entrega desde un presupuesto
	//
	function creafromspre($numero, $status=null){
		$this->_url= $this->url.'dataedit/insert';

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.totals','a.iva','a.totalg', 'a.observa','a.vd');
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
				'vende'      => $row->vd,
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
	// Crea una Nota de entrega desde un presupuesto
	//
	function creafromsnin($id, $status=null){
		$this->_url= $this->url.'dataedit/insert';
		$id   = intval($id);

		// Revisa si ya fue procesado
		$snin = $this->datasis->damereg('SELECT * FROM snin WHERE id='.$id);
		$hay  = $this->datasis->dameval('SELECT count(*) FROM snte WHERE orden="'.$snin['numero'].'" AND cod_cli='.$this->rm->escape($snin['cod_cli']));
		if ( $hay > 0){
			$this->rm->query('UPDATE snin SET tipo="C" WHERE id='.$id);
			echo '<h1>Solicitud Ya entregada</h1>';
			return true;
		}
		// Recalcula la solicitud
		$mSQL = "
		UPDATE itsnin  a
		JOIN sinv      b ON a.codigo = b.codigo
		JOIN snin      c ON a.numero=c.numero
		JOIN itsinv    d ON a.codigo=d.codigo AND c.almacen = d.alma
		SET a.precio  = if(b.origen='N',b.ultimo,b.standard),
			a.importe = if(b.origen='N',b.ultimo,b.standard)*if(d.existen>a.cana,a.cana,d.existen),
			a.cana    = if(d.existen>a.cana,a.cana,d.existen)
		WHERE a.numero = ".$this->rm->escape($snin['numero']);
		$this->rm->query($mSQL);

		// Elimina los que no tienen existencia
		$mSQL = "
		DELETE FROM itsnin
		WHERE cana <=0 AND numero = ".$this->rm->escape($snin['numero']);
		$this->rm->query($mSQL);

		// Calcula los totales
		$mSQL = "
		SELECT SUM(a.importe) stotal, SUM(round(a.importe*(100+a.iva)/100,2)) gtotal, SUM(round(a.importe*(100+a.iva)/100,2)) - SUM(a.importe) impuesto
		FROM itsnin      a
		JOIN sinv   b ON a.codigo = b.codigo
		WHERE a.numero = ".$this->rm->escape($snin['numero']);
		$totales=$this->datasis->damereg($mSQL);
		$this->rm->where('id',$id);
		$this->rm->update('snin',$totales);

		// Si Eliminto todo sale
		$hay = $this->datasis->dameval('SELECT count(*) FROM itsnin WHERE numero="'.$snin['numero'].'" ');
		if ( $hay == 0){
			echo 'No hay productos para facturar';
			return true;
		}

		// Revisa el saldo
		$dbcod_cli = $this->rm->escape($this->datasis->dameval('SELECT cod_cli FROM snin WHERE id='.$id));
		$saldo     = floatval($this->datasis->dameval("
			SELECT SUM(monto*IF(tipo_doc IN ('FC','ND','GI'),1,-1)) saldo
			FROM smov
			WHERE cod_cli=${dbcod_cli}"));

		$sel=array('a.numero','a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.stotal totals','a.impuesto iva','a.gtotal totalg', 'a.observa','b.limite');
		$this->rm->select($sel);
		$this->rm->from('snin AS a');
		$this->rm->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->rm->where('a.id',$id);
		$query = $this->rm->get();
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
				'sclitipo'   => $row->tipo
			);
			$itsel=array('a.codigo','b.descrip AS desca','a.cana','a.precio preca','a.importe AS tota','a.iva','a.lote',
			'b.precio1','b.precio2','b.precio3','b.precio4','b.tipo','b.peso');
			$this->rm->select($itsel);
			$this->rm->from('itsnin AS a');
			$this->rm->join('sinv AS b','b.codigo=a.codigo');
			$this->rm->where('a.numero',$numero);
			$this->rm->where('a.cana >','0');
			$qquery = $this->rm->get();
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
			$hay = $this->datasis->dameval('SELECT count(*) FROM snte WHERE orden="'.$snin['numero'].'" AND cod_cli='.$this->rm->escape($snin['cod_cli']));
			if ( $hay > 0){
				// Arregla
				$this->rm->query('UPDATE snin SET tipo="C" WHERE id='.$id);
			}
		}else{
			echo 'No se encontro la solicitud';
		}
	}


	//******************************************************************
	// Crea una Nota de entrega desde un pedido
	//
	function creafrompfac($numero, $vd, $status=null){
		$cerixd = $this->datasis->traevalor('CERIXDOLAR','(S/N)Mostrar en Cerix precio dolarizados');
		$tasad  = $this->datasis->tasadolar();
		$this->_url= $this->url.'dataedit/insert';
		$cprecio = $this->input->post('cprecio');
		if ( $cprecio <> 'S' ) $cprecio = 'N';

		$sel=array('a.cod_cli','b.nombre','b.tipo','b.rifci','b.dire11 AS direc'
		,'a.totals','a.iva','a.totalg', 'a.observa','a.moneda');
		$this->db->select($sel);
		$this->db->from('pfac AS a');
		$this->db->join('scli AS b','a.cod_cli=b.cliente','left');
		$this->db->where('a.numero',$numero);
		$query = $this->db->get();

		if($query->num_rows() > 0){  //&& $status=='insert'){
			$row 	= $query->row();
			$moneda	= $row->moneda;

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
				'vende'      => $this->secu->getvendedor(),
				'sclitipo'   => $row->tipo,
				'vende'		 => $vd,
				'mascara'	 => $moneda,
				'precioso'	 => $cprecio,
				'origen'	 => 'PFAC'
			);

			$itsel=array('a.codigoa codigo','b.descrip AS desca','a.cana','a.preca','a.tota AS tota','b.iva',
			'b.precio1','b.precio2','b.precio3','b.precio4','b.tipo','b.peso',
			'b.preciod1','b.preciod2','b.preciod3','b.preciod4');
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
				/*
				if($cerixd=='N'){
					$_POST["precio_${i}"]   = $itrow->preca;
					$_POST["importe_${i}"]  = $itrow->tota;
				}else{
					$_POST["precio_${i}"]   = $itrow->preca*$tasad;
					$_POST["importe_${i}"]  = $itrow->tota*$tasad;
				}
				*/

				$_POST["precio_${i}"]   = $itrow->preca;
				$_POST["importe_${i}"]  = $itrow->tota;

				if($moneda!='USD'){
					$_POST["imported_${i}"] = $itrow->tota/$tasad;
				}else{
					$_POST["imported_${i}"] = $itrow->tota*$tasad;
				}
				$_POST["itiva_${i}"]    = $itrow->iva;
				$_POST["sinvpeso_${i}"] = $itrow->peso;
				$_POST["sinvtipo_${i}"] = $itrow->tipo;
				$_POST["vende_${i}"]    = $vd;

				$_POST["precio1_${i}"]  = $itrow->precio1;
				$_POST["precio2_${i}"]  = $itrow->precio2;
				$_POST["precio3_${i}"]  = $itrow->precio3;
				$_POST["precio4_${i}"]  = $itrow->precio4;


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
	//
	function dolarizacamposm($transac,$mascara,$dolarcambio,$orden,$moneda){
		$decimales 	= $this->datasis->decimalesdolar();
		$tasa 		= $dolarcambio;
		$dborden 	= $this->db->escape($orden);
		$mSQL		= "SELECT COUNT(*) FROM pfac WHERE numero=${dborden}";
		$origenpfac = $this->datasis->dameval($mSQL);

		//Llena snte
		$mSQL="
		UPDATE snte
		SET

		stotald     = stotal,
		impuestod   = impuesto,
		gtotald     = gtotal,

		dolarcambio = $tasa

		WHERE transac='$transac'";

		$this->rm->query($mSQL);

		$mSQL="
		UPDATE snte
		SET

		stotal     = IF(stotal=0,0,stotal*$tasa),
		impuesto   = IF(impuesto=0,0,impuesto*$tasa),
		gtotal     = IF(gtotal=0,0,gtotal*$tasa),

		dolarcambio = $tasa

		WHERE transac='$transac'";

		$this->rm->query($mSQL);

		//Llena itsnte
		$mSQL="
		UPDATE itsnte
		SET

		preciod     = precio,
		imported    = importe,
		mostradod   = mostrado,
		pondd   	= pond,
		ultimod   	= ultimo,
		mascara		= '$mascara',

		dolarcambio = $tasa

		WHERE transac='$transac'";

		$this->rm->query($mSQL);


		$mSQL="
		UPDATE itsnte
		SET

		precio      = IF(precio=0,0,precio*$tasa),
		importe     = IF(importe=0,0,importe*$tasa),
		mostrado    = IF(mostrado=0,0,mostrado*$tasa),
		pond	   	= IF(pond=0,0,pond*$tasa),
		ultimo   	= IF(ultimo=0,0,ultimo*$tasa),
		mascara		= '$mascara',

		dolarcambio = $tasa

		WHERE transac='$transac'";

		$this->rm->query($mSQL);

		//Llena smov
		$sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
		$snteem = $this->datasis->traevalor('SNTENDEM','Crea la cuenta por cobrar solo a empleados a costo');
		if($sntend=='S' || $snteem='S'){
			$mSQL="
			UPDATE smov
			SET

			montod      = monto,
			impuestod   = impuesto,
			abonosd     = abonos,
			cambiod     = cambio,
			reteivad    = reteiva,
			montasad    = montasa,
			monredud    = monredu,
			monadicd    = monadic,
			tasad       = tasa,
			reducidad   = reducida,
			sobretasad  = sobretasa,
			exentod     = exento,
			rebamontod  = rebamonto,
			mascara		= '$mascara',
			dolarcambio = $tasa

			WHERE transac='$transac'";

			$this->rm->query($mSQL);

			$mSQL="
			UPDATE smov
			SET

			monto       = IF(monto=0,0,monto*$tasa),
			impuesto    = IF(impuesto=0,0,impuesto*$tasa),
			abonos      = IF(abonos=0,0,abonos*$tasa),
			cambio      = IF(cambio=0,0,cambio*$tasa),
			reteiva     = IF(reteiva=0,0,reteiva*$tasa),
			montasa     = IF(montasa=0,0,montasa*$tasa),
			monredu     = IF(monredu=0,0,monredu*$tasa),
			monadic     = IF(monadic=0,0,monadic*$tasa),
			tasad       = IF(tasa=0,0,tasa*$tasa),
			reducida    = IF(reducida=0,0,reducida*$tasa),
			sobretasa   = IF(sobretasa=0,0,sobretasa*$tasa),
			exento      = IF(exento=0,0,exento*$tasa),
			rebamonto   = IF(rebamonto=0,0,rebamonto*$tasa),
			mascara		= '$mascara',
			dolarcambio = $tasa

			WHERE transac='$transac'";

			$this->rm->query($mSQL);
		}
	}

	//******************************************************************
	//Llena campos en dolares
	//
	function dolarizacampos($transac,$mascara,$dolarcambio,$orden,$moneda){
		$decimales 	= $this->datasis->decimalesdolar();
		$tasa 		= $dolarcambio;
		$dborden 	= $this->db->escape($orden);
		$mSQL		= "SELECT COUNT(*) FROM pfac WHERE numero=${dborden}";
		$origenpfac = $this->datasis->dameval($mSQL);

		if($origenpfac > 0 && $moneda=='USD'){
			//Llena snte
			$mSQL="
			UPDATE snte
			SET

			stotald     = stotal,
			impuestod   = impuesto,
			gtotald     = gtotal,

			dolarcambio = $tasa

			WHERE transac='$transac'";

			$this->rm->query($mSQL);

			$mSQL="
			UPDATE snte
			SET

			stotal     = IF(stotal=0,0,stotal*$tasa),
			impuesto   = IF(impuesto=0,0,impuesto*$tasa),
			gtotal     = IF(gtotal=0,0,gtotal*$tasa),

			dolarcambio = $tasa

			WHERE transac='$transac'";

			$this->rm->query($mSQL);

			//Llena itsnte
			$mSQL="
			UPDATE itsnte
			SET

			preciod     = precio,
			imported    = importe,
			mostradod   = mostrado,
			pondd   	= pond,
			ultimod   	= ultimo,
			mascara		= '$mascara',

			dolarcambio = $tasa

			WHERE transac='$transac'";

			$this->rm->query($mSQL);


			$mSQL="
			UPDATE itsnte
			SET

			precio      = IF(precio=0,0,precio*$tasa),
			importe     = IF(importe=0,0,importe*$tasa),
			mostrado    = IF(mostrado=0,0,mostrado*$tasa),
			pond	   	= IF(pond=0,0,pond*$tasa),
			ultimo   	= IF(ultimo=0,0,ultimo*$tasa),
			mascara		= '$mascara',

			dolarcambio = $tasa

			WHERE transac='$transac'";

			$this->rm->query($mSQL);

			//Llena smov
			$sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
			$snteem = $this->datasis->traevalor('SNTENDEM','Crea la cuenta por cobrar solo a empleados a costo');
			if($sntend=='S' || $snteem='S'){
				$mSQL="
				UPDATE smov
				SET

				montod      = monto,
				impuestod   = impuesto,
				abonosd     = abonos,
				cambiod     = cambio,
				reteivad    = reteiva,
				montasad    = montasa,
				monredud    = monredu,
				monadicd    = monadic,
				tasad       = tasa,
				reducidad   = reducida,
				sobretasad  = sobretasa,
				exentod     = exento,
				rebamontod  = rebamonto,
				mascara		= '$mascara',
				dolarcambio = $tasa

				WHERE transac='$transac'";

				$this->rm->query($mSQL);
	
				$mSQL="
				UPDATE smov
				SET

				monto       = IF(monto=0,0,monto*$tasa),
				impuesto    = IF(impuesto=0,0,impuesto*$tasa),
				abonos      = IF(abonos=0,0,abonos*$tasa),
				cambio      = IF(cambio=0,0,cambio*$tasa),
				reteiva     = IF(reteiva=0,0,reteiva*$tasa),
				montasa     = IF(montasa=0,0,montasa*$tasa),
				monredu     = IF(monredu=0,0,monredu*$tasa),
				monadic     = IF(monadic=0,0,monadic*$tasa),
				tasad       = IF(tasa=0,0,tasa*$tasa),
				reducida    = IF(reducida=0,0,reducida*$tasa),
				sobretasa   = IF(sobretasa=0,0,sobretasa*$tasa),
				exento      = IF(exento=0,0,exento*$tasa),
				rebamonto   = IF(rebamonto=0,0,rebamonto*$tasa),
				mascara		= '$mascara',
				dolarcambio = $tasa

				WHERE transac='$transac'";

				$this->rm->query($mSQL);
			}
		}

		if($origenpfac > 0 && $moneda=='VES'){
			//Llena snte
			$mSQL="
			UPDATE snte
			SET

			stotald     = stotal/$tasa,
			impuestod   = impuesto/$tasa,
			gtotald     = gtotal/$tasa,

			dolarcambio = $tasa

			WHERE transac='$transac'";

			$this->rm->query($mSQL);

			//Llena itsnte
			$mSQL="
			UPDATE itsnte
			SET

			preciod     = precio/$tasa,
			imported    = importe/$tasa,
			mostradod   = mostrado/$tasa,
			pondd   	= pond/$tasa,
			ultimod   	= ultimo/$tasa,
			mascara		= '$mascara',

			dolarcambio = $tasa

			WHERE transac='$transac'";

			$this->rm->query($mSQL);

			//Llena smov
			$sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
			$snteem = $this->datasis->traevalor('SNTENDEM','Crea la cuenta por cobrar solo a empleados a costo');
			if($sntend=='S' || $snteem='S'){
				$mSQL="
				UPDATE smov
				SET

				montod      = monto/$tasa,
				impuestod   = impuesto/$tasa,
				abonosd     = abonos/$tasa,
				cambiod     = cambio/$tasa,
				reteivad    = reteiva/$tasa,
				montasad    = montasa/$tasa,
				monredud    = monredu/$tasa,
				monadicd    = monadic/$tasa,
				tasad       = tasa/$tasa,
				reducidad   = reducida/$tasa,
				sobretasad  = sobretasa/$tasa,
				exentod     = exento/$tasa,
				rebamontod  = rebamonto/$tasa,
				mascara		= '$mascara',
				dolarcambio = $tasa

				WHERE transac='$transac'";

				$this->rm->query($mSQL);
			}
		}

		if($origenpfac == 0 && $moneda=='USD'){
			//Llena snte
			$mSQL="
				UPDATE snte
				SET
				
				stotald     = stotal/$tasa,
				impuestod   = impuesto/$tasa,
				gtotald     = gtotal/$tasa,
				
				dolarcambio = $tasa
				
				WHERE transac='$transac'";
				
				$this->rm->query($mSQL);

			//Llena itsnte
			$mSQL="
				UPDATE itsnte
				SET
				
				preciod     = precio/$tasa,
				imported    = importe/$tasa,
				mostradod   = mostrado/$tasa,
				pondd   	= pond/$tasa,
				ultimod   	= ultimo/$tasa,
				mascara		= '$mascara',
				
				dolarcambio = $tasa
				
				WHERE transac='$transac'";
				
				$this->rm->query($mSQL);
				
			//Llena smov
			$mSQL="
				UPDATE smov
				SET
				
				montod      = monto/$tasa,
				impuestod   = impuesto/$tasa,
				abonosd     = abonos/$tasa,
				cambiod     = cambio/$tasa,
				reteivad    = reteiva/$tasa,
				montasad    = montasa/$tasa,
				monredud    = monredu/$tasa,
				monadicd    = monadic/$tasa,
				tasad       = tasa/$tasa,
				reducidad   = reducida/$tasa,
				sobretasad  = sobretasa/$tasa,
				exentod     = exento/$tasa,
				rebamontod  = rebamonto/$tasa,
				mascara		= '$mascara',
				dolarcambio = $tasa
				
				WHERE transac='$transac'";
				
				$this->rm->query($mSQL);
		}

		if($origenpfac == 0 && $moneda=='VES'){
			//Llena snte
			$mSQL="
				UPDATE snte
				SET
				
				stotald     = stotal/$tasa,
				impuestod   = impuesto/$tasa,
				gtotald     = gtotal/$tasa,
				
				dolarcambio = $tasa
				
				WHERE transac='$transac'";
				
				$this->rm->query($mSQL);

			//Llena itsnte
			$mSQL="
				UPDATE itsnte
				SET
				
				preciod     = precio/$tasa,
				imported    = importe/$tasa,
				mostradod   = mostrado/$tasa,
				pondd   	= pond/$tasa,
				ultimod   	= ultimo/$tasa,
				mascara		= '$mascara',
				
				dolarcambio = $tasa
				
				WHERE transac='$transac'";
				
				$this->rm->query($mSQL);
				
			//Llena smov
			$mSQL="
				UPDATE smov
				SET
				
				montod      = monto/$tasa,
				impuestod   = impuesto/$tasa,
				abonosd     = abonos/$tasa,
				cambiod     = cambio/$tasa,
				reteivad    = reteiva/$tasa,
				montasad    = montasa/$tasa,
				monredud    = monredu/$tasa,
				monadicd    = monadic/$tasa,
				tasad       = tasa/$tasa,
				reducidad   = reducida/$tasa,
				sobretasad  = sobretasa/$tasa,
				exentod     = exento/$tasa,
				rebamontod  = rebamonto/$tasa,
				mascara		= '$mascara',
				dolarcambio = $tasa
				
				WHERE transac='$transac'";
				
				$this->rm->query($mSQL);
		}
	}

	//******************************************************************
	//Llena campos en dolares
	//
	function dolarizacampos_old($transac,$mascara,$dolarcambio,$orden,$moneda){
		$tasa 		= $dolarcambio;
		$decimales 	= $this->datasis->decimalesdolar();
		$dborden 	= $this->rm->escape($orden);
		$mSQL		= "SELECT COUNT(*) FROM pfac WHERE numero=${dborden}";
		$origenpfac = $this->datasis->dameval($mSQL);

		if($origenpfac > 0 && $moneda=='USD'){
			//Llena snte
			$mSQL="
				UPDATE snte
				SET

				stotald     = stotal,
				impuestod   = impuesto,
				gtotald     = gtotal,

				dolarcambio = $tasa

				WHERE transac='$transac'";

				$this->rm->query($mSQL);

			$mSQL="
				UPDATE snte
				SET

				stotal     = IF(stotal=0,0,stotal*$tasa),
				impuesto   = IF(impuesto=0,0,impuesto*$tasa),
				gtotal     = IF(gtotal=0,0,gtotal*$tasa),

				dolarcambio = $tasa

				WHERE transac='$transac'";

				$this->rm->query($mSQL);

			//Llena itsnte
			$mSQL="
				UPDATE itsnte
				SET

				preciod     = precio,
				imported    = importe,
				mostradod   = mostrado,
				pondd   	= pond,
				ultimod   	= ultimo,
				mascara		= '$mascara',

				dolarcambio = $tasa

				WHERE transac='$transac'";

				$this->rm->query($mSQL);


			$mSQL="
				UPDATE itsnte
				SET

				precio      = IF(precio=0,0,precio*$tasa),
				importe     = IF(importe=0,0,importe*$tasa),
				mostrado    = IF(mostrado=0,0,mostrado*$tasa),
				pond	   	= IF(pond=0,0,pond*$tasa),
				ultimo   	= IF(ultimo=0,0,ultimo*$tasa),
				mascara		= '$mascara',

				dolarcambio = $tasa

				WHERE transac='$transac'";

				$this->rm->query($mSQL);

			//Llena smov
			$sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
			$snteem = $this->datasis->traevalor('SNTENDEM','Crea la cuenta por cobrar solo a empleados a costo');
			if($sntend=='S' || $snteem='S'){
				$mSQL="
					UPDATE smov
					SET

					montod      = monto,
					impuestod   = impuesto,
					abonosd     = abonos,
					cambiod     = cambio,
					reteivad    = reteiva,
					montasad    = montasa,
					monredud    = monredu,
					monadicd    = monadic,
					tasad       = tasa,
					reducidad   = reducida,
					sobretasad  = sobretasa,
					exentod     = exento,
					rebamontod  = rebamonto,
					mascara		= '$mascara',
					dolarcambio = $tasa

					WHERE transac='$transac'";

					$this->rm->query($mSQL);

				$mSQL="
					UPDATE smov
					SET

					monto       = IF(monto=0,0,monto*$tasa),
					impuesto    = IF(impuesto=0,0,impuesto*$tasa),
					abonos      = IF(abonos=0,0,abonos*$tasa),
					cambio      = IF(cambio=0,0,cambio*$tasa),
					reteiva     = IF(reteiva=0,0,reteiva*$tasa),
					montasa     = IF(montasa=0,0,montasa*$tasa),
					monredu     = IF(monredu=0,0,monredu*$tasa),
					monadic     = IF(monadic=0,0,monadic*$tasa),
					tasad       = IF(tasa=0,0,tasa*$tasa),
					reducida    = IF(reducida=0,0,reducida*$tasa),
					sobretasa   = IF(sobretasa=0,0,sobretasa*$tasa),
					exento      = IF(exento=0,0,exento*$tasa),
					rebamonto   = IF(rebamonto=0,0,rebamonto*$tasa),
					mascara		= '$mascara',
					dolarcambio = $tasa

					WHERE transac='$transac'";

					$this->rm->query($mSQL);
			}
		}else{
			//Llena snte
			$mSQL="
				UPDATE snte
				SET

				stotald     = ROUND(IF(stotal=0,0,stotal/$tasa),$decimales),
				impuestod   = ROUND(IF(impuesto=0,0,impuesto/$tasa),$decimales),
				gtotald     = ROUND(IF(gtotal=0,0,gtotal/$tasa),$decimales),

				dolarcambio = $tasa

				WHERE transac='$transac'";

				$this->rm->query($mSQL);

			//Llena itsnte
			$mSQL="
				UPDATE itsnte
				SET

				preciod     = ROUND(IF(precio=0,0,precio/$tasa),$decimales),
				imported    = ROUND(IF(importe=0,0,importe/$tasa),$decimales),
				mostradod   = ROUND(IF(mostrado=0,0,mostrado/$tasa),$decimales),
				pondd   	= ROUND(IF(pond=0,0,pond/$tasa),$decimales),
				ultimod   	= ROUND(IF(ultimo=0,0,ultimo/$tasa),$decimales),
				mascara		= '$mascara',

				dolarcambio = $tasa

				WHERE transac='$transac'";

				$this->rm->query($mSQL);

			//Llena smov
			$sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
			$snteem = $this->datasis->traevalor('SNTENDEM','Crea la cuenta por cobrar solo a empleados a costo');
			if($sntend=='S' || $snteem='S'){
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

					$this->rm->query($mSQL);
			}
		}
	}

	//******************************************************************
	//Devuelve valores de snte para devolucion
	//
	function buscasntedev(){
		// Array paso json
		$data  = array();

		// Valores
		$numero = $this->input->post('numero');
		$dbnum  = $this->db->escape($numero);

		// Query
		$mSQL = "SELECT vende,mascara,fecha,peso,dolarcambio,cod_cli,nombre,dir_cli,almacen
				 FROM snte WHERE numero = ${dbnum}";
		$row  = $this->datasis->damerowr($mSQL);

		// Arma arreglo
		$data['vende'] 		= $row['vende'];
		$data['moneda'] 	= $row['mascara'];
		$data['fecha'] 		= $row['fecha'];
		$data['peso'] 		= $row['peso'];
		$data['tasa'] 		= $row['dolarcambio'];
		$data['cod_cli'] 	= $row['cod_cli'];
		$data['nombre'] 	= htmlspecialchars($row['nombre']);
		$data['direccion'] 	= $row['dir_cli'];
		$data['alma']	 	= $row['almacen'];

		// Devuelve valores
		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve valores de itsnte para devolucion
	//
	function buscaitsntedev(){
		$retArray = $retorno = array();

		// Valores
		$numero = $this->input->post('numero');
		$dbnum  = $this->db->escape($numero);

		// Query
		$mSQL  = "SELECT a.codigo,a.desca,a.cana,a.precio,a.mostrado,a.preciod,a.mostradod,b.base1,b.base2,b.base3,b.base4,b.iva,
		(SELECT d.cana FROM remision.snte AS c JOIN remision.itsnte AS d ON c.numero=d.numero AND d.codigo=d.codigo WHERE c.devuelve = ${dbnum} LIMIT 1) AS canad
		FROM remision.itsnte AS a
		JOIN sinv AS b ON a.codigo = b.codigo
		WHERE numero = ${dbnum}";
		$query = $this->db->query($mSQL);

		if($query->num_rows() > 0){
			foreach( $query->result_array() as  $id=>$row ){
				$canad = $row['canad'];
				$cana  = $row['cana'];
				if($canad==null || $canad=='')$canad=0;
				if(floatval($cana)-floatval($canad)>0){
					$retArray['codigo']   = $row['codigo'];
					$retArray['desca']    = $row['desca'];
					$retArray['cana']     = floatval($row['cana'])+floatval($canad);
					$retArray['precio1']  = $row['base1'];
					$retArray['precio2']  = $row['base2'];
					$retArray['precio3']  = $row['base3'];
					$retArray['precio4']  = $row['base4'];
					$retArray['iva']      = $row['iva'];
					array_push($retorno, $retArray);
				}
			}
			$data = json_encode($retorno);
		}

		// Devuelve valores
		echo $data;
	}

	//MIGRACION ITALO (SNTE DEUDAS)
	function migra_italo_snte(){
		//Valida tablas
		if(!$this->rm->table_exists('excel')){
			echo 'No existe tabla origen';
			return false;
		}

		if(!$this->rm->table_exists('snte')){
			echo 'No existe tabla snte';
			return false;
		}

		if(!$this->rm->table_exists('itsnte')){
			echo 'No existe tabla itsnte';
			return false;
		}

		if(!$this->rm->table_exists('smov')){
			echo 'No existe tabla smov';
			return false;
		}
		//Fin Validacion de tablas

		//Valida que tabla origen tenga inf.
		$mSQL	= 'SELECT COUNT(*) FROM excel';
		$cana	= $this->datasis->dameval($mSQL);
		if($cana==0){
			echo 'Tabla origen vacia';
			return false;
		}
		//Fin validacion

		//Migra
		$mSQL	= 'SELECT * FROM excel';
		$sql	= $this->rm->query($mSQL);

		foreach($sql->result() as $row){
			//Llena snte
			$dbcodcli= $this->rm->escape($row->codcli);
			$rowscli = $this->datasis->damerow("SELECT nombre, dire11 FROM scli WHERE cliente=${dbcodcli}");
			$tasad	 = $this->datasis->tasadolarfecha($row->fecha);
			if(empty($tasad) || $tasad==0){
				$tasad = 1;
			}

			if(!empty($rowscli)){
				$numero  = $this->datasis->fprox_numero('nsnte');
				$numero  = str_pad($numero, 8, '0', STR_PAD_LEFT);
				$transac = $this->datasis->fprox_numero('ntransa');
				$transac = str_pad($transac, 8, '0', STR_PAD_LEFT);
			}

			if(!empty($rowscli)){
				$data = array();
				$data['numero'] 	= $numero;
				$data['fecha']		= $row->fecha;
				$data['vende'] 		= '03';
				$data['cod_cli'] 	= $row->codcli;
				$data['almacen'] 	= '0001';
				$data['nombre'] 	= $rowscli['nombre'];
				$data['dir_cli'] 	= $rowscli['dire11'];
				$data['stotal'] 	= ($row->monto/1.16)*$tasad;
				$data['impuesto'] 	= (($row->monto)-($row->monto/1.16))*$tasad;
				$data['gtotal'] 	= $row->monto*$tasad;
				$data['tipo'] 		= 'E';
				$data['estampa'] 	= date('Y-m-d');
				$data['usuario'] 	= '321';
				$data['hora'] 		= date('h:i:s');
				$data['transac'] 	= $transac;
				$data['dolarcambio']= $tasad;
				$data['stotald'] 	= $row->monto/1.16;
				$data['impuestod'] 	= ($row->monto)-($row->monto/1.16);
				$data['gtotald'] 	= $row->monto;
				$data['cxc'] 		= 'S';
				$data['cxciva'] 	= 'S';
				$data['mascara'] 	= 'VES';
				$data['tipo_doc'] 	= 'E';
				$data['cxcizq'] 	= 'N';
				$data['abonosd'] 	= '0';

				$this->rm->insert('snte', $data);
			}

			//Llena itsnte
			$mSQL	  	= "SELECT dolar, ultimo, standard, pond, pondd, ultimod FROM sinv WHERE codigo='000001'";
			$rowsinv	= $this->datasis->damerow($mSQL);

			if(!empty($rowscli)){
				$data = array();
				$data['numero'] 	= $numero;
				$data['codigo'] 	= '000001';
				$data['desca']		= $row->descrip;
				$data['cana']		= '1';
				$data['precio'] 	= ($row->monto/1.16)*$tasad;
				$data['importe']	= ($row->monto/1.16)*$tasad;
				$data['iva']		= '16';
				$data['mostrado']	= $row->monto;
				$data['modificado'] = date('Y-m-d');
				$data['dolar']		= $rowsinv['dolar'];
				$data['ultimo']		= $rowsinv['ultimo'];
				$data['standard']	= $rowsinv['standard'];
				$data['pond']		= $rowsinv['pond'];
				$data['preciod']	= $row->monto/1.16;
				$data['imported']	= $row->monto/1.16;
				$data['mostradod']	= $row->monto;
				$data['pondd']		= $rowsinv['pondd'];
				$data['ultimod']	= $rowsinv['ultimod'];
				$data['dolarcambio']= $tasad;
				$data['transac'] 	= $transac;
				$data['mascara'] 	= 'VES';

				$this->rm->insert('itsnte', $data);
			}

			//Llena smov
			if(!empty($rowscli)){
				$mnumnd = 'I'.$this->datasis->fprox_numero('ndint',-1);
				$mnumnd  = str_pad($mnumnd, 8, '0', STR_PAD_LEFT);

				$data = array();
				$data['cod_cli']	= $row->codcli;
				$data['nombre']		= $rowscli['nombre'];
				$data['dire1']		= $rowscli['dire11'];
				$data['tipo_doc']	= 'ND';
				$data['numero']		= $mnumnd;
				$data['fecha']		= $row->fecha;
				$data['monto']		= $row->monto*$tasad;
				$data['impuesto'] 	= (($row->monto)-($row->monto/1.16))*$tasad;
				$data['vence']		= $row->fecha;
				$data['tipo_ref']	= 'NE';
				$data['num_ref']	= $numero;
				$data['observa1']	= 'NOTA DE ENTREGA POR COBRAR';
				$data['codigo']		= 'NOCON';
				$data['descrip']	= 'NOTA DE CONTABILIDAD';
				$data['usuario'] 	= '321';
				$data['hora'] 		= date('h:i:s');
				$data['transac'] 	= $transac;
				$data['estampa'] 	= date('Y-m-d');
				$data['vendedor'] 	= '03';
				$data['moneref']	= 'VES';
				$data['dolarcambio']= $tasad;
				$data['montod']		= $row->monto;
				$data['impuestod'] 	= ($row->monto)-($row->monto/1.16);
				$data['mascara']	= 'VES';

				$this->rm->insert('smov', $data);
			}
		}
		//Fin migracion
	}
	
	function dameclave(){
		$data	= array();
		$codigo = $this->input->post('codigo');
		$dbcod	= $this->db->escape($codigo);
		$clave	= $this->datasis->dameval("SELECT clave FROM sinv WHERE codigo = ${dbcod}");
		
		$data['clave'] = $clave;
		echo json_encode($data);
	}

	function instalar(){
		$this->datasis->traevalor('RM','(S/N)');
		if (!$this->db->table_exists('ntramp')) {
			$mSQL="CREATE TABLE `ntramp` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`numero`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		//Crea tablas principales
		if(!$this->rm->table_exists('snte')){
			$mSQL = "
			CREATE TABLE `snte` (
				`numero` VARCHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`fecha` DATE NULL DEFAULT NULL,
				`vende` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`factura` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`pedido` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`cod_cli` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`almacen` VARCHAR(4) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`nombre` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`dir_cli` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`dir_cl1` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`orden` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`observa` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`stotal` DECIMAL(18,2) NULL DEFAULT NULL,
				`impuesto` DECIMAL(18,2) NULL DEFAULT NULL,
				`gtotal` DECIMAL(18,2) NULL DEFAULT NULL,
				`cajero` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fechafac` DATE NULL DEFAULT NULL,
				`tipo` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`peso` DECIMAL(15,3) NULL DEFAULT NULL,
				`estampa` DATE NULL DEFAULT NULL,
				`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`hora` VARCHAR(4) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`modificado` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`reparto` INT(11) NULL DEFAULT '0',
				`dolar` DECIMAL(30,0) NULL DEFAULT '0',
				`dolarcambio` DECIMAL(28,4) NULL DEFAULT '0.0000',
				`comision` DECIMAL(27,2) NULL DEFAULT NULL,
				`basecomi` DECIMAL(27,2) NULL DEFAULT '0.00',
				`referen` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`sepago` CHAR(1) NOT NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`pagada` DATE NULL DEFAULT NULL,
				`dias` DECIMAL(8,2) NULL DEFAULT '0.00',
				`penaporc` DECIMAL(8,2) NULL DEFAULT '0.00' COMMENT 'Porcentaje penalizado',
				`penabs` DECIMAL(18,2) NULL DEFAULT '0.00' COMMENT 'Bs penalizado',
				`origen` VARCHAR(8) NULL DEFAULT NULL COMMENT 'Numero de nota devuelta' COLLATE 'latin1_swedish_ci',
				`entregado` DATE NULL DEFAULT NULL,
				`stotald` DECIMAL(29,4) NOT NULL COMMENT 'Subtoal dolar',
				`impuestod` DECIMAL(29,4) NOT NULL COMMENT 'IVA dolar',
				`gtotald` DECIMAL(29,4) NOT NULL COMMENT 'Total dolar',
				`cxc` VARCHAR(1) NULL DEFAULT 'N' COMMENT 'Paso a cxc' COLLATE 'latin1_swedish_ci',
				`cxciva` VARCHAR(1) NULL DEFAULT 'N' COMMENT 'Paso a cxc con o sin IVA' COLLATE 'latin1_swedish_ci',
				`mascara` VARCHAR(3) NULL DEFAULT 'VES' COMMENT 'Moneda de mascara' COLLATE 'latin1_swedish_ci',
				`devuelve` CHAR(10) NULL DEFAULT NULL COMMENT 'Numero de nota devuelta' COLLATE 'latin1_swedish_ci',
				`tipo_doc` CHAR(1) NULL DEFAULT NULL COMMENT 'Tipo de documento' COLLATE 'latin1_swedish_ci',
				`cxcizq` CHAR(1) NULL DEFAULT 'N' COMMENT 'Paso a smovizq' COLLATE 'latin1_swedish_ci',
				`abonosd` DECIMAL(19,4) NOT NULL COMMENT 'Abonos',
				`dolarcambio2` DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar 2',
				`guiamov` CHAR(8) NOT NULL DEFAULT '' COMMENT 'Numero de guia movilizacion' COLLATE 'latin1_swedish_ci',
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `numero` (`numero`) USING BTREE,
				INDEX `factura` (`factura`) USING BTREE,
				INDEX `modificado` (`modificado`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";

			$this->rm->query($mSQL);
		}

		if(!$this->rm->table_exists('itsnte')){
			$mSQL = "
			CREATE TABLE `itsnte` (
				`numero` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`codigo` VARCHAR(15) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`desca` VARCHAR(28) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`cana` DECIMAL(12,3) NULL DEFAULT '0.000',
				`precio` DECIMAL(12,2) NULL DEFAULT NULL,
				`importe` DECIMAL(12,2) NULL DEFAULT NULL,
				`iva` DECIMAL(6,2) NULL DEFAULT NULL,
				`mostrado` DECIMAL(17,2) NULL DEFAULT NULL,
				`entregado` DECIMAL(12,3) NULL DEFAULT NULL,
				`tipo` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				`modificado` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`lote` VARCHAR(12) NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`costodolar` DECIMAL(12,2) NULL DEFAULT NULL,
				`preciodolar` DECIMAL(12,2) NULL DEFAULT NULL,
				`dolar` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`ultimo` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`standard` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`pond` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`preciod` DECIMAL(19,4) NOT NULL COMMENT 'Precio dolar',
				`imported` DECIMAL(19,4) NOT NULL COMMENT 'Importe dolar',
				`mostradod` DECIMAL(19,4) NOT NULL COMMENT 'Mostrado dolar',
				`pondd` DECIMAL(19,4) NOT NULL COMMENT 'Costo promedio dolar',
				`ultimod` DECIMAL(19,4) NOT NULL COMMENT 'Costo ultimo dolar',
				`dolarcambio` DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar',
				`transac` VARCHAR(8) NULL DEFAULT NULL COMMENT 'Numero de transaccion' COLLATE 'latin1_swedish_ci',
				`mascara` VARCHAR(3) NULL DEFAULT 'VES' COMMENT 'Moneda de mascara' COLLATE 'latin1_swedish_ci',
				`dolarcambio2` DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar 2',
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE,
				INDEX `codigo` (`codigo`) USING BTREE,
				INDEX `modificado` (`modificado`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";

			$this->rm->query($mSQL);
		}

		if(!$this->rm->table_exists('nsnte')){
			$mSQL = "
			CREATE TABLE `nsnte` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`numero`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";

			$this->rm->query($mSQL);
		}

		if(!$this->rm->table_exists('sfac')){
			$mSQL = "
			CREATE TABLE `sfac` (
				`tipo_doc` CHAR(1) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`numero` VARCHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`fecha` DATE NOT NULL DEFAULT '0000-00-00',
				`vence` DATE NULL DEFAULT NULL,
				`vd` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`cod_cli` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`sclisucu` INT(11) NULL DEFAULT NULL,
				`rifci` VARCHAR(13) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`nombre` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`direc` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`dire1` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`orden` VARCHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`referen` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`iva` DECIMAL(12,2) NULL DEFAULT NULL,
				`inicial` DECIMAL(12,2) NULL DEFAULT NULL,
				`totals` DECIMAL(22,2) NULL DEFAULT NULL,
				`totalg` DECIMAL(22,2) NULL DEFAULT NULL,
				`status` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`observa` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`observ1` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`devolu` DECIMAL(17,2) NULL DEFAULT NULL,
				`cajero` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`almacen` VARCHAR(4) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`peso` DECIMAL(17,2) NULL DEFAULT NULL,
				`factura` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`pedido` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`estampa` DATE NULL DEFAULT NULL,
				`hora` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`nfiscal` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`zona` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`ciudad` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`comision` DECIMAL(17,2) NULL DEFAULT NULL,
				`pagada` DATE NULL DEFAULT NULL,
				`sepago` CHAR(1) NOT NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`dias` DECIMAL(8,2) NULL DEFAULT '0.00',
				`fpago` DATE NULL DEFAULT '0000-00-00',
				`comical` DECIMAL(17,2) NOT NULL DEFAULT '0.00',
				`exento` DECIMAL(19,2) NULL DEFAULT NULL,
				`tasa` DECIMAL(19,2) NULL DEFAULT NULL,
				`reducida` DECIMAL(19,2) NULL DEFAULT NULL,
				`sobretasa` DECIMAL(17,2) NULL DEFAULT NULL,
				`montasa` DECIMAL(17,2) NULL DEFAULT NULL,
				`monredu` DECIMAL(17,2) NULL DEFAULT NULL,
				`monadic` DECIMAL(17,2) NULL DEFAULT NULL,
				`notcred` DECIMAL(17,2) NULL DEFAULT NULL,
				`fentrega` DATE NULL DEFAULT NULL,
				`fpagom` DATE NULL DEFAULT NULL,
				`fdespacha` DATE NULL DEFAULT NULL,
				`udespacha` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`numarma` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`maqfiscal` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`dmaqfiscal` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`nromanual` VARCHAR(14) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fmanual` DATE NULL DEFAULT NULL,
				`modificado` TIMESTAMP NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`reiva` DECIMAL(17,2) NULL DEFAULT NULL,
				`creiva` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`freiva` DATE NULL DEFAULT NULL,
				`ereiva` DATE NULL DEFAULT NULL,
				`vexenta` CHAR(1) NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`certificado` VARCHAR(32) NULL DEFAULT NULL COMMENT 'Certificado de exencion de IVA' COLLATE 'latin1_swedish_ci',
				`maestra` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`sprv` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`entregado` DATE NULL DEFAULT NULL,
				`comiadi` DECIMAL(10,2) NULL DEFAULT '0.00',
				`upago` INT(10) NULL DEFAULT NULL,
				`manual` CHAR(50) NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`reparto` INT(11) NULL DEFAULT '0',
				`embalada` CHAR(1) NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`fembalada` DATETIME NULL DEFAULT NULL,
				`rcobro` INT(11) NULL DEFAULT '0',
				`descuento` DECIMAL(10,2) NULL DEFAULT '0.00',
				`descu1` DECIMAL(10,2) NULL DEFAULT '0.00',
				`descu2` DECIMAL(10,2) NULL DEFAULT '0.00',
				`descu3` DECIMAL(10,2) NULL DEFAULT '0.00',
				`pagacon` DECIMAL(10,2) NULL DEFAULT '0.00',
				`basecomi` DECIMAL(17,2) NULL DEFAULT '0.00',
				`repcob` CHAR(2) NULL DEFAULT NULL COMMENT 'Cobro en reparto' COLLATE 'latin1_swedish_ci',
				`bultos` INT(10) NULL DEFAULT '0',
				`entregable` CHAR(1) NULL DEFAULT 'S' COMMENT 'Si la factura se puede entregar o repartir' COLLATE 'latin1_swedish_ci',
				`spre` VARCHAR(8) NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`prepara` VARCHAR(1) NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`imprepa` VARCHAR(1) NULL DEFAULT 'N' COLLATE 'latin1_swedish_ci',
				`totalcana` DECIMAL(13,3) NULL DEFAULT '0.000',
				`renglones` INT(11) NULL DEFAULT '0',
				`reduiva` DECIMAL(10,2) NULL DEFAULT '0.00',
				`redumonto` DECIMAL(10,2) NULL DEFAULT '0.00',
				`rebamonto` DECIMAL(19,2) NULL DEFAULT NULL,
				`cambio` DECIMAL(18,2) NULL DEFAULT NULL,
				`fprepa` DATETIME NULL DEFAULT NULL COMMENT 'Hora de Preparacion',
				`fimpre` DATETIME NULL DEFAULT NULL COMMENT 'Hora de impresion de hoja de picking',
				`moneda` VARCHAR(3) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`dolar` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`dolarcambio` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`aprobado` VARCHAR(1) NULL DEFAULT NULL COMMENT '(N)No aprobado, (S)Si aprobado' COLLATE 'latin1_swedish_ci',
				`crediaprueba` VARCHAR(1) NULL DEFAULT NULL COMMENT '(N)No aprobado, (S)Si aprobado' COLLATE 'latin1_swedish_ci',
				`ivad` DECIMAL(19,4) NOT NULL COMMENT 'IVA dolar',
				`iniciald` DECIMAL(19,4) NOT NULL COMMENT 'Inicial dolar',
				`totalsd` DECIMAL(19,4) NOT NULL COMMENT 'Subtotal dolar',
				`totalgd` DECIMAL(19,4) NOT NULL COMMENT 'Total dolar',
				`comicald` DECIMAL(19,4) NOT NULL COMMENT 'Comision dolar',
				`exentod` DECIMAL(19,4) NOT NULL COMMENT 'Exento dolar',
				`tasad` DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar',
				`reducidad` DECIMAL(19,4) NOT NULL COMMENT 'Reducida dolar',
				`sobretasad` DECIMAL(19,4) NOT NULL COMMENT 'Sobre tasa dolar',
				`montasad` DECIMAL(19,4) NOT NULL COMMENT 'Montasa dolar',
				`monredud` DECIMAL(19,4) NOT NULL COMMENT 'Monredu dolar',
				`monadicd` DECIMAL(19,4) NOT NULL COMMENT 'Monadic dolar',
				`reivad` DECIMAL(19,4) NOT NULL COMMENT 'Retencion IVA dolar',
				`comiadid` DECIMAL(19,4) NOT NULL COMMENT 'Comision adicional dolar',
				`pagacond` DECIMAL(19,4) NOT NULL COMMENT 'Pagacon dolar',
				`basecomid` DECIMAL(19,4) NOT NULL COMMENT 'Base comision dolar',
				`guia` VARCHAR(50) NULL DEFAULT NULL COMMENT 'Guia de traslado' COLLATE 'latin1_swedish_ci',
				`unidades` INT(11) NULL DEFAULT '0' COMMENT 'Cantidad de unidades',
				`envmail` CHAR(1) NULL DEFAULT 'N' COMMENT 'Si se envio por email' COLLATE 'latin1_swedish_ci',
				`tipofac` CHAR(1) NULL DEFAULT 'I' COMMENT 'Tipo de factura Inv, Serv, Mix' COLLATE 'latin1_swedish_ci',
				`mandatario` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`percepcion` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`igtf` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`aumento` DECIMAL(10,2) NULL DEFAULT '0.00',
				`descpagodivi` CHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Aplica descuento con divisa' COLLATE 'latin1_swedish_ci',
				`origen` CHAR(10) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`numorigen` CHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `numero` (`tipo_doc`, `numero`) USING BTREE,
				INDEX `fecha` (`fecha`) USING BTREE,
				INDEX `cliente` (`cod_cli`) USING BTREE,
				INDEX `factura` (`numero`) USING BTREE,
				INDEX `transaccion` (`transac`) USING BTREE,
				INDEX `pedido` (`pedido`) USING BTREE,
				INDEX `sepago` (`sepago`) USING BTREE,
				INDEX `modificado` (`modificado`) USING BTREE,
				INDEX `afectado` (`factura`) USING BTREE,
				INDEX `maestra` (`maestra`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";

			$this->rm->query($mSQL);
		}

		if(!$this->rm->table_exists('sitems')){
			$mSQL = "
			CREATE TABLE `sitems` (
				`tipoa` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`numa` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`codigoa` CHAR(15) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`desca` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`cana` DECIMAL(12,3) NULL DEFAULT NULL,
				`preca` DECIMAL(18,2) NULL DEFAULT NULL,
				`tota` DECIMAL(18,2) NULL DEFAULT NULL,
				`iva` DECIMAL(6,2) NULL DEFAULT NULL,
				`fecha` DATE NULL DEFAULT NULL,
				`vendedor` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`costo` DECIMAL(18,2) NULL DEFAULT NULL,
				`ultimo` DECIMAL(18,2) NULL DEFAULT NULL,
				`pos` INT(3) NULL DEFAULT NULL,
				`pvp` DECIMAL(18,2) NULL DEFAULT NULL,
				`comision` DECIMAL(5,2) NULL DEFAULT NULL,
				`cajero` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`mostrado` DECIMAL(18,2) NULL DEFAULT NULL,
				`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`estampa` DATE NULL DEFAULT NULL,
				`hora` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`despacha` CHAR(1) NULL DEFAULT 'S' COLLATE 'latin1_swedish_ci',
				`flote` DATE NULL DEFAULT '0000-00-00',
				`precio4` DECIMAL(18,2) NULL DEFAULT '0.00',
				`detalle` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fdespacha` DATE NULL DEFAULT NULL,
				`udespacha` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				`combo` CHAR(15) NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`descuento` CHAR(12) NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`descu` DECIMAL(10,2) NULL DEFAULT '0.00',
				`lote` INT(11) NULL DEFAULT '0',
				`bonifica` DECIMAL(15,3) NULL DEFAULT '0.000',
				`modificado` TIMESTAMP NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id_sfac` INT(11) NULL DEFAULT NULL,
				`recurso` VARCHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`upago` DATE NULL DEFAULT NULL,
				`contrato` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`barra` VARCHAR(15) NULL DEFAULT NULL COMMENT 'Cod de barras por el que paso el producto en el POS' COLLATE 'latin1_swedish_ci',
				`clase` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`comanda` INT(11) NULL DEFAULT '0' COMMENT 'Numero de comanda a la cocina',
				`precad` DECIMAL(18,4) NULL DEFAULT '0.0000' COMMENT 'Preca dolar',
				`totad` DECIMAL(18,4) NULL DEFAULT '0.0000' COMMENT 'Total dolar',
				`costod` DECIMAL(18,4) NULL DEFAULT '0.0000' COMMENT 'Costo dolar',
				`dolarcambio` DECIMAL(20,6) NULL DEFAULT '0.000000',
				`ultimod` DECIMAL(19,4) NOT NULL COMMENT 'Ultimo precio compra dolar',
				`pvpd` DECIMAL(19,4) NOT NULL COMMENT 'PVP dolar',
				`mostradod` DECIMAL(19,4) NOT NULL COMMENT 'Precio umostrado dolar',
				`precio4d` DECIMAL(19,4) NOT NULL COMMENT 'Precio4 dolar',
				`despost` VARCHAR(1) NULL DEFAULT NULL COMMENT '(E)Entregado, (P)Posterior' COLLATE 'latin1_swedish_ci',
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`tipoa`, `numa`) USING BTREE,
				INDEX `codigo` (`codigoa`) USING BTREE,
				INDEX `fecha` (`fecha`) USING BTREE,
				INDEX `transac` (`transac`) USING BTREE,
				INDEX `despacha` (`despacha`) USING BTREE,
				INDEX `modificado` (`modificado`) USING BTREE,
				INDEX `numa` (`numa`) USING BTREE,
				INDEX `sfac` (`id_sfac`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";

			$this->rm->query($mSQL);
		}

		if(!$this->rm->table_exists('smov')){
			$mSQL = "
			CREATE TABLE `smov` (
				`cod_cli` CHAR(5) NOT NULL COLLATE 'latin1_swedish_ci',
				`nombre` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`dire1` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`dire2` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`tipo_doc` CHAR(2) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`numero` VARCHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`fecha` DATE NOT NULL DEFAULT '0000-00-00',
				`monto` DECIMAL(22,2) NULL DEFAULT NULL,
				`impuesto` DECIMAL(22,2) NOT NULL DEFAULT '0.00',
				`abonos` DECIMAL(22,2) NOT NULL DEFAULT '0.00',
				`vence` DATE NULL DEFAULT NULL,
				`tipo_ref` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`num_ref` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`observa1` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`observa2` TEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`servicio` DECIMAL(17,2) NULL DEFAULT NULL,
				`banco` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`tipo_op` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fecha_op` DATE NULL DEFAULT NULL,
				`num_op` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`ppago` DECIMAL(17,2) NULL DEFAULT NULL,
				`reten` DECIMAL(17,2) NULL DEFAULT NULL,
				`codigo` VARCHAR(6) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`descrip` VARCHAR(30) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`control` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`estampa` DATE NULL DEFAULT NULL,
				`hora` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`origen` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`cambio` DECIMAL(17,2) NULL DEFAULT NULL,
				`mora` DECIMAL(17,2) NULL DEFAULT NULL,
				`reteiva` DECIMAL(18,2) NOT NULL DEFAULT '0.00',
				`vendedor` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`nfiscal` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`montasa` DECIMAL(17,2) NULL DEFAULT NULL,
				`monredu` DECIMAL(17,2) NULL DEFAULT NULL,
				`monadic` DECIMAL(17,2) NULL DEFAULT NULL,
				`tasa` DECIMAL(17,2) NULL DEFAULT NULL,
				`reducida` DECIMAL(17,2) NULL DEFAULT NULL,
				`sobretasa` DECIMAL(17,2) NULL DEFAULT NULL,
				`exento` DECIMAL(17,2) NULL DEFAULT NULL,
				`fecdoc` DATE NULL DEFAULT NULL,
				`nroriva` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`sclisucu` INT(11) NULL DEFAULT NULL,
				`emiriva` DATE NULL DEFAULT NULL,
				`codcp` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`depto` CHAR(3) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`sucursal` VARCHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`maqfiscal` CHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`modificado` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`ningreso` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`ncredito` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`nroex` CHAR(15) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`reduiva` DECIMAL(10,2) NULL DEFAULT '0.00',
				`rebamonto` DECIMAL(17,2) NULL DEFAULT '0.00',
				`nromanual` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`moneref` CHAR(3) NULL DEFAULT 'VES' COLLATE 'latin1_swedish_ci',
				`dolar` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`dolarcambio` DECIMAL(18,4) NULL DEFAULT '0.0000',
				`montod` DECIMAL(19,4) NOT NULL COMMENT 'Monto dolar',
				`impuestod` DECIMAL(19,4) NOT NULL COMMENT 'IVA dolar',
				`abonosd` DECIMAL(19,4) NOT NULL COMMENT 'Abonos dolar',
				`cambiod` DECIMAL(19,4) NOT NULL COMMENT 'Cambio dolar',
				`reteivad` DECIMAL(19,4) NOT NULL COMMENT 'Retencion IVA dolar',
				`montasad` DECIMAL(19,4) NOT NULL COMMENT 'Montasa dolar',
				`monredud` DECIMAL(19,4) NOT NULL COMMENT 'Monredu dolar',
				`monadicd` DECIMAL(19,4) NOT NULL COMMENT 'Monadic dolar',
				`tasad` DECIMAL(19,4) NOT NULL COMMENT 'Tasa impuesto dolar',
				`reducidad` DECIMAL(19,4) NOT NULL COMMENT 'Reducida dolar',
				`sobretasad` DECIMAL(19,4) NOT NULL COMMENT 'Sobretasa dolar',
				`exentod` DECIMAL(19,4) NOT NULL COMMENT 'Exento dolar',
				`rebamontod` DECIMAL(19,4) NOT NULL COMMENT 'Rebamonto dolar',
				`preabonod` DECIMAL(19,4) NOT NULL COMMENT 'Preabono dolar',
				`mascara` VARCHAR(3) NULL DEFAULT 'VES' COMMENT 'Moneda de mascara' COLLATE 'latin1_swedish_ci',
				`bruto` DECIMAL(17,2) NULL DEFAULT NULL,
				`montobs` DECIMAL(17,2) NOT NULL DEFAULT '0.00',
				`igtfp` DECIMAL(17,2) NOT NULL DEFAULT '0.00',
				`montoprv` DECIMAL(17,2) NOT NULL DEFAULT '0.00',
				`dolarcambio2` DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar 2',
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `cod_cli` (`cod_cli`, `tipo_doc`, `numero`, `fecha`) USING BTREE,
				INDEX `transaccion` (`transac`) USING BTREE,
				INDEX `numero` (`tipo_doc`, `numero`) USING BTREE,
				INDEX `modificado` (`modificado`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";

			$this->rm->query($mSQL);
		}

		//Crea contador guia movilizacion
		if(!$this->rm->table_exists('nguiane')){
			$mSQL = "
			CREATE TABLE `nguiane` (
			`numero` INT(11) NOT NULL AUTO_INCREMENT,
			`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			PRIMARY KEY (`numero`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->rm->query($mSQL);
		}

		/*agrega campo aumento en sfac*/
		$campos = $this->rm->list_fields('sfac');
		if(!in_array('aumento', 		$campos)) $this->rm->query("ALTER TABLE sfac ADD COLUMN aumento  DECIMAL(10,2) NULL DEFAULT '0.00'");

		//Pide limite de credito cuando NO va a cxc
		$this->datasis->traevalor('SNTELIMITENOCXC','(S/N)Pide limite de credito cuando NO va a cxc');

		//Colores para cxc derecha
		$this->datasis->traevalor('SNTECOLORESCXC','(S/N)Muestra colores de estatus de cxc derecha');

		//Crea tabla itccli izquierda
		if(!$this->rm->table_exists('itccliizq')){
			$mSQL = "
			CREATE TABLE `itccliizq` (
			`numccli` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`tipoccli` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`cod_cli` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`tipo_doc` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`numero` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`fecha` DATE NULL DEFAULT NULL,
			`monto` DECIMAL(18,2) NULL DEFAULT NULL,
			`abono` DECIMAL(18,2) NULL DEFAULT NULL,
			`ppago` DECIMAL(18,2) NULL DEFAULT NULL,
			`reten` DECIMAL(18,2) NULL DEFAULT NULL,
			`cambio` DECIMAL(18,2) NULL DEFAULT NULL,
			`mora` DECIMAL(18,2) NULL DEFAULT NULL,
			`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`estampa` DATE NULL DEFAULT NULL,
			`hora` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`reteiva` DECIMAL(18,2) NOT NULL DEFAULT '0.00',
			`nroriva` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`emiriva` DATE NULL DEFAULT NULL,
			`recriva` DATE NULL DEFAULT NULL,
			`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			`abonod` DECIMAL(18,4) NULL DEFAULT '0.0000',
			`num_ref` CHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			PRIMARY KEY (`id`) USING BTREE,
			INDEX `transaccion` (`transac`) USING BTREE,
			INDEX `maestro` (`cod_cli`, `tipoccli`, `numccli`) USING BTREE,
			INDEX `detalle` (`cod_cli`, `tipo_doc`, `numero`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->rm->query($mSQL);
		}

		//Crea contador transacciones izquierda
		if(!$this->rm->table_exists('ntransaizq')){
			$mSQL = "
			CREATE TABLE `ntransaizq` (
			`numero` INT(11) NOT NULL AUTO_INCREMENT,
			`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			PRIMARY KEY (`numero`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->rm->query($mSQL);
		}

		//Crea contador abonos izquierda
		if(!$this->rm->table_exists('nabcliizq')){
			$mSQL = "
			CREATE TABLE `nabcliizq` (
			`numero` INT(11) NOT NULL AUTO_INCREMENT,
			`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			PRIMARY KEY (`numero`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->rm->query($mSQL);
		}

		//Crea contador NC izquierda
		if(!$this->rm->table_exists('nncizq')){
			$mSQL = "
			CREATE TABLE `nncizq` (
			`numero` INT(11) NOT NULL AUTO_INCREMENT,
			`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			PRIMARY KEY (`numero`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->rm->query($mSQL);
		}

		//Crea tabla para descuentos izquierda
		if(!$this->rm->table_exists('descuizq')){
			$mSQL = "
			CREATE TABLE `descuizq` (
			`numero` CHAR(8) NOT NULL DEFAULT '' COMMENT 'Numero de la NE' COLLATE 'utf8mb4_general_ci',
			`descporc` DECIMAL(5,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT 'Porcentaje de descuento',
			`dolares` DECIMAL(20,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT 'Monto del descuento en dolares',
			`bolivares` DECIMAL(20,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT 'Monto del descuento en bs',
			`tasa` DECIMAL(20,2) UNSIGNED NOT NULL DEFAULT '0.00' COMMENT 'Tasa de cambio',
			`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (`id`) USING BTREE,
			UNIQUE INDEX `numero` (`numero`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->rm->query($mSQL);
		}

		//Crea tabla para bancos de izquierda
		if(!$this->rm->table_exists('bancizq')){
			$mSQL = "
			CREATE TABLE `bancizq` (
			`para` CHAR(50) NULL DEFAULT NULL COMMENT 'Nombre del banco' COLLATE 'utf8mb4_general_ci',
			`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (`id`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->rm->query($mSQL);
		}

		//Crea tabla para sfpa de izquierda
		if(!$this->rm->table_exists('sfpaizq')){
			$mSQL = "
			CREATE TABLE `sfpaizq` (
			`tipo_doc` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`numero` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`tipo` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`monto` DECIMAL(18,2) NULL DEFAULT NULL,
			`num_ref` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`clave` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`fecha` DATE NULL DEFAULT NULL,
			`banco` CHAR(3) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`f_factura` DATE NULL DEFAULT NULL,
			`cod_cli` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`vendedor` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`cobrador` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`status` CHAR(1) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`cobro` DATE NULL DEFAULT NULL,
			`cambio` DECIMAL(8,2) NULL DEFAULT NULL,
			`almacen` VARCHAR(4) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`estampa` DATE NULL DEFAULT NULL,
			`hora` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`cierre` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`id` INT(11) NOT NULL AUTO_INCREMENT,
			`deposito` CHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`cuentach` CHAR(22) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`moneda` CHAR(3) NULL DEFAULT 'VES' COLLATE 'latin1_swedish_ci',
			`montodiv` DECIMAL(18,2) NULL DEFAULT NULL,
			`montod` DECIMAL(19,4) NOT NULL COMMENT 'Monto dolar',
			`cambiod` DECIMAL(19,4) NOT NULL COMMENT 'Cambiod dolar',
			`montodivd` DECIMAL(19,4) NOT NULL COMMENT 'Montodiv dolar',
			`dolarcambio` DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar',
			`requerido` DECIMAL(19,0) NULL DEFAULT '0',
			PRIMARY KEY (`id`) USING BTREE,
			INDEX `transac` (`transac`) USING BTREE,
			INDEX `numero` (`tipo_doc`, `numero`) USING BTREE,
			INDEX `fechafac` (`fecha`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->rm->query($mSQL);
		}

		//Crea tabla para smov de izquierda
		if(!$this->rm->table_exists('smovizq')){
			$mSQL = "
			CREATE TABLE `smovizq` (
			`cod_cli` CHAR(5) NOT NULL COLLATE 'latin1_swedish_ci',
			`nombre` VARCHAR(70) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`dire1` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`dire2` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`tipo_doc` CHAR(2) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
			`numero` VARCHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
			`fecha` DATE NOT NULL DEFAULT '0000-00-00',
			`monto` DECIMAL(17,2) NULL DEFAULT NULL,
			`impuesto` DECIMAL(17,2) NOT NULL DEFAULT '0.00',
			`abonos` DECIMAL(17,2) NOT NULL DEFAULT '0.00',
			`vence` DATE NULL DEFAULT NULL,
			`tipo_ref` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`num_ref` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`observa1` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`observa2` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`servicio` DECIMAL(17,2) NULL DEFAULT NULL,
			`banco` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`tipo_op` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`fecha_op` DATE NULL DEFAULT NULL,
			`num_op` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`ppago` DECIMAL(17,2) NULL DEFAULT NULL,
			`reten` DECIMAL(17,2) NULL DEFAULT NULL,
			`codigo` VARCHAR(6) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`descrip` VARCHAR(30) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`control` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`estampa` DATE NULL DEFAULT NULL,
			`hora` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`origen` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`cambio` DECIMAL(17,2) NULL DEFAULT NULL,
			`mora` DECIMAL(17,2) NULL DEFAULT NULL,
			`reteiva` DECIMAL(18,2) NOT NULL DEFAULT '0.00',
			`vendedor` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`nfiscal` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`montasa` DECIMAL(17,2) NULL DEFAULT NULL,
			`monredu` DECIMAL(17,2) NULL DEFAULT NULL,
			`monadic` DECIMAL(17,2) NULL DEFAULT NULL,
			`tasa` DECIMAL(17,2) NULL DEFAULT NULL,
			`reducida` DECIMAL(17,2) NULL DEFAULT NULL,
			`sobretasa` DECIMAL(17,2) NULL DEFAULT NULL,
			`exento` DECIMAL(17,2) NULL DEFAULT NULL,
			`fecdoc` DATE NULL DEFAULT NULL,
			`nroriva` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`sclisucu` INT(11) NULL DEFAULT NULL,
			`emiriva` DATE NULL DEFAULT NULL,
			`codcp` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`depto` CHAR(3) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`sucursal` VARCHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`maqfiscal` CHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`ningreso` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`ncredito` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`nroex` CHAR(15) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`id` INT(11) NOT NULL AUTO_INCREMENT,
			`reduiva` DECIMAL(10,2) NULL DEFAULT '0.00',
			`rebamonto` DECIMAL(17,2) NULL DEFAULT '0.00',
			`nromanual` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
			`moneref` CHAR(3) NULL DEFAULT 'VES' COLLATE 'latin1_swedish_ci',
			`dolar` DECIMAL(18,4) NULL DEFAULT '0.0000',
			`dolarcambio` DECIMAL(18,4) NULL DEFAULT '0.0000',
			`montod` DECIMAL(19,4) NOT NULL COMMENT 'Monto dolar',
			`impuestod` DECIMAL(19,4) NOT NULL COMMENT 'IVA dolar',
			`abonosd` DECIMAL(19,4) NOT NULL COMMENT 'Abonos dolar',
			`cambiod` DECIMAL(19,4) NOT NULL COMMENT 'Cambio dolar',
			`reteivad` DECIMAL(19,4) NOT NULL COMMENT 'Retencion IVA dolar',
			`montasad` DECIMAL(19,4) NOT NULL COMMENT 'Montasa dolar',
			`monredud` DECIMAL(19,4) NOT NULL COMMENT 'Monredu dolar',
			`monadicd` DECIMAL(19,4) NOT NULL COMMENT 'Monadic dolar',
			`tasad` DECIMAL(19,4) NOT NULL COMMENT 'Tasa impuesto dolar',
			`reducidad` DECIMAL(19,4) NOT NULL COMMENT 'Reducida dolar',
			`sobretasad` DECIMAL(19,4) NOT NULL COMMENT 'Sobretasa dolar',
			`exentod` DECIMAL(19,4) NOT NULL COMMENT 'Exento dolar',
			`rebamontod` DECIMAL(19,4) NOT NULL COMMENT 'Rebamonto dolar',
			`preabonod` DECIMAL(19,4) NOT NULL COMMENT 'Preabono dolar',
			`reparto` INT(11) NULL DEFAULT '0',
			`mascara` VARCHAR(3) NULL DEFAULT 'VES' COMMENT 'Moneda de mascara' COLLATE 'latin1_swedish_ci',
			`docorigen` CHAR(2) NULL DEFAULT NULL COMMENT 'Tipo de documento origen' COLLATE 'latin1_swedish_ci',
			`numorigen` CHAR(12) NULL DEFAULT NULL COMMENT 'Numero del documento origen' COLLATE 'latin1_swedish_ci',
			`usuariopica` CHAR(12) NULL DEFAULT NULL COMMENT 'Usuario que hizo la picada' COLLATE 'latin1_swedish_ci',
			PRIMARY KEY (`id`) USING BTREE,
			UNIQUE INDEX `cod_cli_tipo_doc_numero_fecha` (`cod_cli`, `tipo_doc`, `numero`, `fecha`) USING BTREE,
			INDEX `transaccion` (`transac`) USING BTREE,
			INDEX `numero` (`tipo_doc`, `numero`) USING BTREE)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			";
			$this->rm->query($mSQL);
		}

		//Crea acceso en tmenus para imprimir por impresora de ticket
		$sql = $this->datasis->dameval('SELECT COUNT(*) FROM tmenus WHERE ejecutar="SNTETICKET()" AND modulo="SNTEOTR"');
		if($sql==0){
			$data=array();
			$data['modulo']    = 'SNTEOTR';
			$data['secu']      = '0';
			$data['titulo']    = 'IMP TICKET';
			$data['mensaje']   = 'IMP TICKET';
			$data['ejecutar']  = 'SNTETICKET()';
			$data['wejecutar'] = 'SNTETICKET()';
			$this->rm->insert('tmenus',$data);
		}

		//Crea acceso en tmenus para devolver NE
		$sql = $this->datasis->dameval('SELECT COUNT(*) FROM tmenus WHERE ejecutar="SNTEDEVOLU()" AND modulo="SNTEOTR"');
		if($sql==0){
			$data=array();
			$data['modulo']    = 'SNTEOTR';
			$data['secu']      = '0';
			$data['titulo']    = 'DEVOLVER NE';
			$data['mensaje']   = 'DEVOLVER NE';
			$data['ejecutar']  = 'SNTEDEVOLU()';
			$data['wejecutar'] = 'SNTEDEVOLU()';
			$this->rm->insert('tmenus',$data);
		}

		//Crea acceso en tmenus para marcar NE izquierda
		$sql = $this->datasis->dameval('SELECT COUNT(*) FROM tmenus WHERE ejecutar="SNTEMARCAIZQ()" AND modulo="SNTEOTR"');
		if($sql==0){
			$data=array();
			$data['modulo']    = 'SNTEOTR';
			$data['secu']      = '0';
			$data['titulo']    = 'MARCAR NE IZQ';
			$data['mensaje']   = 'MARCAR NE IZQ';
			$data['ejecutar']  = 'SNTEMARCAIZQ()';
			$data['wejecutar'] = 'SNTEMARCAIZQ()';
			$this->rm->insert('tmenus',$data);
		}

		//Crea acceso en tmenus para cobro de NE izquierda
		$sql = $this->datasis->dameval('SELECT COUNT(*) FROM tmenus WHERE ejecutar="SNTEIZQUIERDA()" AND modulo="SNTEOTR"');
		if($sql==0){
			$data=array();
			$data['modulo']    = 'SNTEOTR';
			$data['secu']      = '0';
			$data['titulo']    = 'COBRO NE IZQ';
			$data['mensaje']   = 'COBRO NE IZQ';
			$data['ejecutar']  = 'SNTEIZQUIERDA()';
			$data['wejecutar'] = 'SNTEIZQUIERDA()';
			$this->rm->insert('tmenus',$data);
		}

		//Crea acceso en tmenus para otras funciones
		$sql = $this->datasis->dameval('SELECT COUNT(*) FROM tmenus WHERE ejecutar="SNTEOTRASF()" AND modulo="SNTEOTR"');
		if($sql==0){
			$data=array();
			$data['modulo']    = 'SNTEOTR';
			$data['secu']      = '0';
			$data['titulo']    = 'OTRAS FUNCIONES';
			$data['mensaje']   = 'OTRAS FUNCIONES';
			$data['ejecutar']  = 'SNTEOTRASF()';
			$data['wejecutar'] = 'SNTEOTRASF()';
			$this->rm->insert('tmenus',$data);
		}

		//Permite cambiar tasa en nota
		$this->datasis->traevalor('SNTETASA','(S/N)Permite cambiar tasa en nota');

		//Nota mascara en $
		$this->datasis->traevalor('SNTEMASCARAD','(S/N)Mascara de N.E. en dolares');

		//Determina si separa el boton de cobro de N.E. y crea anticipo
		$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');

		//Crea campo cxc y cxciva
		//
		$sntend = $this->datasis->traevalor('SNTEND',  'Crea la cuenta por cobrar para las notas de entrega');
		if($sntend=='S'){
			$campos = $this->rm->list_fields('snte');
			if(!in_array('cxc',    $campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN cxc	    VARCHAR(1) NULL DEFAULT 'N'  COMMENT 'Paso a cxc'");
			if(!in_array('cxciva', $campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN cxciva	VARCHAR(1) NULL DEFAULT 'N'  COMMENT 'Paso a cxc con o sin IVA'");
		}

		//Pasar numero de orden a cxc
		$this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');

		//Dolarizacion de nota de entrega
		$this->datasis->traevalor('SNTEDOLARIZADA','(S/N)Muestra modulo de notas de entrega con campos dolarizados');
		$this->datasis->traevalor('DOLARDECIMAL','CANTIDAD DE DECIMALES EN CAMPOS DOLARIZADOS, MAXIMO 4');

		//Creacion de campos dolarizados en snte
		$campos = $this->rm->list_fields('snte');
		if(!in_array('movido', 	    $campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN movido   	CHAR(1) NOT NULL DEFAULT 'N'");
		if(!in_array('guiamov', 	$campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN guiamov 	CHAR(8) NOT NULL DEFAULT '' COMMENT 'Numero de guia movilizacion'");
		if(!in_array('stotald', 	$campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN stotald	    DECIMAL(19,4) NOT NULL COMMENT 'Subtoal dolar'");
		if(!in_array('impuestod', 	$campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN impuestod   DECIMAL(19,4) NOT NULL COMMENT 'IVA dolar'");
		if(!in_array('gtotald', 	$campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN gtotald	    DECIMAL(19,4) NOT NULL COMMENT 'Total dolar'");
		if(!in_array('dolarcambio', $campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN dolarcambio DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar'");
		if(!in_array('dolarcambio2', $campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN dolarcambio2 DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar 2'");
		if(!in_array('mascara', 	$campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN mascara 	VARCHAR(3) NULL DEFAULT 'VES' COMMENT 'Moneda de mascara'");
		if(!in_array('devuelve', 	$campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN devuelve 	CHAR(10) NULL DEFAULT NULL COMMENT 'Numero de nota devuelta'");
		if(!in_array('tipo_doc', 	$campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN tipo_doc 	CHAR(1) NULL DEFAULT NULL COMMENT 'Tipo de documento'");
		//Crea campo identifica la nota en smovizq
		if(!in_array('cxcizq',      $campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN cxcizq	    CHAR(1)    NULL DEFAULT 'N'  COMMENT 'Paso a smovizq'");
		//Abonos $ izq
		if(!in_array('abonosd', 	$campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN abonosd	    DECIMAL(19,4) NOT NULL COMMENT 'Abonos'");

		//Creacion de campos dolarizados en itsnte
		$campos = $this->rm->list_fields('itsnte');
		if(!in_array('preciod', 	$campos)) $this->rm->query("ALTER TABLE itsnte ADD COLUMN preciod     DECIMAL(19,4) NOT NULL 	   COMMENT 'Precio dolar'");
		if(!in_array('imported', 	$campos)) $this->rm->query("ALTER TABLE itsnte ADD COLUMN imported    DECIMAL(19,4) NOT NULL 	   COMMENT 'Importe dolar'");
		if(!in_array('mostradod', 	$campos)) $this->rm->query("ALTER TABLE itsnte ADD COLUMN mostradod   DECIMAL(19,4) NOT NULL 	   COMMENT 'Mostrado dolar'");
		if(!in_array('pondd', 		$campos)) $this->rm->query("ALTER TABLE itsnte ADD COLUMN pondd	      DECIMAL(19,4) NOT NULL 	   COMMENT 'Costo promedio dolar'");
		if(!in_array('ultimod', 	$campos)) $this->rm->query("ALTER TABLE itsnte ADD COLUMN ultimod     DECIMAL(19,4) NOT NULL 	   COMMENT 'Costo ultimo dolar'");
		if(!in_array('dolarcambio', $campos)) $this->rm->query("ALTER TABLE itsnte ADD COLUMN dolarcambio DECIMAL(19,4) NOT NULL 	   COMMENT 'Tasa dolar'");
		if(!in_array('dolarcambio2', $campos)) $this->rm->query("ALTER TABLE itsnte ADD COLUMN dolarcambio2 DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar 2'");
		if(!in_array('transac', 	$campos)) $this->rm->query("ALTER TABLE itsnte ADD COLUMN transac	  VARCHAR(8) NULL DEFAULT NULL COMMENT 'Numero de transaccion'");
		if(!in_array('mascara', 	$campos)) $this->rm->query("ALTER TABLE itsnte ADD COLUMN mascara 	  VARCHAR(3) NULL DEFAULT 'VES' COMMENT 'Moneda de mascara'");

		//Creacion de campos dolarizados en smov
		$campos = $this->rm->list_fields('smov');
		if(!in_array('montod', 	    $campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN montod      DECIMAL(19,4) NOT NULL COMMENT 'Monto dolar'");
		if(!in_array('impuestod', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN impuestod   DECIMAL(19,4) NOT NULL COMMENT 'IVA dolar'");
		if(!in_array('abonosd', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN abonosd     DECIMAL(19,4) NOT NULL COMMENT 'Abonos dolar'");
		if(!in_array('cambiod', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN cambiod     DECIMAL(19,4) NOT NULL COMMENT 'Cambio dolar'");
		if(!in_array('reteivad', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN reteivad    DECIMAL(19,4) NOT NULL COMMENT 'Retencion IVA dolar'");
		if(!in_array('montasad', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN montasad    DECIMAL(19,4) NOT NULL COMMENT 'Montasa dolar'");
		if(!in_array('monredud', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN monredud    DECIMAL(19,4) NOT NULL COMMENT 'Monredu dolar'");
		if(!in_array('monadicd', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN monadicd    DECIMAL(19,4) NOT NULL COMMENT 'Monadic dolar'");
		if(!in_array('tasad', 	    $campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN tasad 	    DECIMAL(19,4) NOT NULL COMMENT 'Tasa impuesto dolar'");
		if(!in_array('reducidad', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN reducidad   DECIMAL(19,4) NOT NULL COMMENT 'Reducida dolar'");
		if(!in_array('sobretasad', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN sobretasad  DECIMAL(19,4) NOT NULL COMMENT 'Sobretasa dolar'");
		if(!in_array('exentod', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN exentod     DECIMAL(19,4) NOT NULL COMMENT 'Exento dolar'");
		if(!in_array('rebamontod', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN rebamontod  DECIMAL(19,4) NOT NULL COMMENT 'Rebamonto dolar'");
		if(!in_array('preabonod', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN preabonod   DECIMAL(19,4) NOT NULL COMMENT 'Preabono dolar'");
		if(!in_array('dolarcambio', $campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN dolarcambio DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar'");
		if(!in_array('dolarcambio2', $campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN dolarcambio2 DECIMAL(19,4) NOT NULL COMMENT 'Tasa dolar 2'");
		if(!in_array('mascara', 	$campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN mascara 	VARCHAR(3) NULL DEFAULT 'VES' COMMENT 'Moneda de mascara'");

		//Crea campo orden en smov
		$orden=$this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
		if($orden=='S'){
			$campos = $this->rm->list_fields('smov');
			if(!in_array('orden', $campos)) $this->rm->query("ALTER TABLE smov ADD COLUMN orden	VARCHAR(12) NULL DEFAULT NULL COMMENT 'Numero de orden'");
		}

		//Crea campo orden en itccli
		$orden=$this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
		if($orden=='S'){
			$campos = $this->rm->list_fields('itccli');
			if(!in_array('orden', $campos)) $this->rm->query("ALTER TABLE itccli ADD COLUMN orden	VARCHAR(12) NULL DEFAULT NULL COMMENT 'Numero de orden'");
		}

		//$campos=$this->rm->list_fields('usuario');
		//if(!in_array('aumento',  $campos)) $this->rm->query("ALTER TABLE usuario ADD COLUMN aumento VARCHAR(2) NULL DEFAULT 'N'");


		$campos = $this->rm->list_fields('snte');
		if(!in_array('id',  $campos)){
			$this->rm->simple_query('ALTER TABLE snte DROP PRIMARY KEY');
			$this->rm->simple_query('ALTER TABLE snte ADD UNIQUE INDEX numero (numero)');
			$this->rm->simple_query('ALTER TABLE snte ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if(!in_array('reparto',  $campos)) $this->rm->query("ALTER TABLE snte ADD COLUMN reparto INT(11) NULL DEFAULT 0");

		$campos = $this->rm->list_fields('itsnte');
		if(!in_array('lote',     $campos)) $this->rm->query("ALTER TABLE itsnte ADD lote     VARCHAR(12) NULL DEFAULT '' ");
		if(!in_array('pond',     $campos)) $this->rm->query("ALTER TABLE itsnte ADD pond     DECIMAL(17,2) NULL DEFAULT '0' ");
		if(!in_array('ultimo',   $campos)) $this->rm->query("ALTER TABLE itsnte ADD ultimo   DECIMAL(17,2) NULL DEFAULT '0' ");
		if(!in_array('standard', $campos)) $this->rm->query("ALTER TABLE itsnte ADD standard DECIMAL(17,2) NULL DEFAULT '0' ");
		if(!in_array('dolar',    $campos)) $this->rm->query("ALTER TABLE itsnte ADD dolar    DECIMAL(17,4) NULL DEFAULT '0' ");
	}
}
