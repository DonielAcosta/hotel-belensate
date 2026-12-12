<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Pfac extends Controller {
	var $mModulo = 'PFAC';
	var $titp    = 'Pedidos de Clientes';
	var $tits    = 'Pedidos de Clientes';
	var $url     = 'ventas/pfac/';
	var $_url    = '';
	var $genesal = true;

	function Pfac(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PFAC', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 900, 650, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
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
		$grid->wbotonadd(array('id'=>'imprime', 'img'=>'assets/default/images/print.png','alt' => 'Reimprimir', 'label'=>'Reimprimir'));
		$grid->wbotonadd(array('id'=>'bcorreo', 'img'=>'assets/default/images/mail_btn.png','alt' => 'Enviar Notificacion','tema'=>'anexos', 'label'=>'Enviar Notificacion'));

		$sidaincluir = $this->datasis->sidapuede('SFAC','INCLUIR%');
		if($sidaincluir){
			$grid->wbotonadd(array('id'=>'bffact' , 'img'=>'images/RedoGreen.png'           ,'alt' => 'Facturar',   'label'=>'Facturar'));
		}

		$snteincluir = $this->datasis->sidapuede('SNTE','INCLUIR%');
		if($snteincluir){
			$grid->wbotonadd(array('id'=>'bsnte', 'img'=>'images/RedoBlue.png', 'alt' => 'Nota de entrega', 'label'=>'Nota de entrega'));
		}

		$sntermincluir = $this->datasis->sidapuede('SNTERM','INCLUIR%');
		if($sntermincluir){
			if($this->datasis->traevalor('RM','(S/N)')=='S'){
				$grid->wbotonadd(array('id'=>'bsnterm', 'img'=>'images/RedoRed.png', 'alt' => 'Remision', 'label'=>'Remision'));
			}			
		}

		$grid->wbotonadd(array('id'=>'bajuste', 'img'=>'images/engrana.png'             ,'alt' => 'Ajustar',    'label'=>'Ajustar Cantidad'));
		$grid->wbotonadd(array('id'=>'bfusion', 'img'=>'images/engrana.png'             ,'alt' => 'Fusionar',   'label'=>'Fusionar Pedidos'));

		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'ffact' , 'title'=>'Convertir en factura'),
			array('id'=>'fedita', 'title'=>'Agregar/Editar Pedido'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']    = $WestPanel;
		//$param['script']       = script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		//$param['EastPanel']  = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('PFAC', 'JQ');
		$param['otros']        = $this->datasis->otros('PFAC', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;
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
	function bodyscript($grid0,$grid1){
		$bodyscript = '<script type="text/javascript">';
		$bodyscript.= ' var _oimp=true; ';

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Transacci&oacute;n invalida</h1>");
			}
		};';

		$bodyscript .='
	function calselec() {
		var ids = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			var ret; var id; var strout=""; var cscli=false; var scli="";
			var speso =0; var smonto=0; var mpivot=0;
			var dpeso = 0;
	
		if (ids.length > 0) {
			for(var i=0;i<ids.length;i++){
				id = ids[i];
				ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(scli=="") scli=ret.cod_cli;
				if(scli!=ret.cod_cli) cscli=true;

				mpivot=Number(ret.peso);
				if(!isNaN(mpivot)){
					speso = speso+mpivot;
				}

				mpivot=Number(ret.totalg);
				if(!isNaN(mpivot)){
					smonto = smonto+mpivot;
				}			
			
			var promesas = ids.map(function(id) {
				return new Promise(function(resolve, reject) {
					$.post("'.site_url('ventas/pfac/pesodisponible').'/"+id, function(data){
						var obj = JSON.parse(data);
						var dpeso = parseFloat(obj.pesodis);
						resolve(dpeso); 
					}).fail(function(error) {
						reject(error);
					});
				});
			});
		
			// Aquí puedes manejar las promesas, por ejemplo, sumando los valores obtenidos en las respuestas
			Promise.all(promesas).then(function(values) {
				var totalPesoDisponible = values.reduce(function(acc, value) {
					return acc + value;
				}, 0);

				strout = "<div class=\'calcusel\'><p style=\'text-align:center;margin-bottom:0;font-size:1.1em;font-weight:bold;\'>Selecci&oacute;n:</p>Monto $: <b>" + nformat(smonto, 2) + "</b><br> <b style=\'background-color: yellow; \'> Peso Ped.(Kg):" + nformat(speso, 2) + "</b><br> Peso Inv. (Kg): <b>" + nformat(totalPesoDisponible, 2) + "</b></div>";
			
				if ($(".calcusel").length > 0) {
					$(".calcusel").html(strout);
				} else {
					$("#ladicional").after(strout);
				}
				console.log(totalPesoDisponible); // Imprime el total acumulado de peso disponible
			}).catch(function(error) {
				console.error("Error al obtener el peso disponible:", error);
			});
		}
	 	} else {
			$(".calcusel").html(\'\');
		}
		actbotones(cscli);
	}
	
	';

		$bodyscript .= '
		function pfacadd(){
			_oimp=true;
			$.post("'.site_url('ventas/pfac/dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			});
		}';

		$bodyscript .= '
		function pfacedit(){
			_oimp=true;
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.status == "P" || ret.status == "A"){
					mId = id;
					$.post("'.site_url('ventas/pfac/dataedit/modify').'/"+id, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
					});
				}else{
					$.prompt("<h1>Por favor Seleccione un Registro con estatus P o A</h1>");
				}
			}
		}';

		$bodyscript .= '
		function pfacdel(){
			var ids = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(ids.length>0){
				var relim=0;
				var pross=0;
				if(confirm(" Seguro desea eliminar todos los registro selectos ("+ids.length+")?")){
					for(var i=0;i<ids.length;i++){
						var id  = ids[i];
						var ret = $("#newapi'.$grid0.'").getRowData(id);
						$.post("'.site_url($this->url.'dataeditnsal/do_delete').'/"+id, function(data){
							pross++;
							try{
								var json = JSON.parse(data);
								if(json.status == "A"){
									relim++;
								}
								if(pross>=ids.length){
									$("#newapi'.$grid0.'").trigger("reloadGrid");
									apprise("Fueron eliminados "+relim+" registros");
								}
							}catch(e){
								$("#fborra").html(data);
								$("#fborra").dialog("open");
							}
						});
					}
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		}';

		$bodyscript .= '
		function pfacshow(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		}';

		$bodyscript .= '
		function _imprimir(id,act){
			var mboton = { "Pedido PDF": 1, "Pedido TXT": 2, Cancelar: false  };

			if(act && id.search("-")<0){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(ret.factura != null && ret.factura != false){
					mboton = { "Pedido PDF": 1, "Pedido TXT": 2, "Factura": 3, "Cancelar": false };
				}

				if(ret.snte != null && ret.snte != false){
					mboton = { "Pedido PDF": 1, "Pedido TXT": 2, "N. Entrega": 4, "Cancelar": false };
				}
			}

			var mgene = {
			state0: {
				html:"<h1>Imprimir Documento?</h1>Reimprimir sin precios ?<input type=\"checkbox\" name=\"sinprecio\" value=\"S\">",
				buttons: mboton,
				focus: 0,
				submit:function(e,v,m,f){
					psp = "";
					if(f.sinprecio == "S"){ psp = "/S"};
					if(v == 1){
						e.preventDefault();
						window.open(\''.site_url('formatos/ver/PFAC/').'/\'+id+psp, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
						$.prompt.goToState("state1");
					}else if(v == 2){
						e.preventDefault();
						window.open(\''.site_url('formatos/descargartxt/PFAC/').'/\'+id+psp, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
						$.prompt.goToState("state1");
					}else if(v == 3){
						e.preventDefault();
						if(act){
							window.open(\''.site_url($this->url.'sfacprint').'/\'+ret.factura, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
						}
						$.prompt.goToState("state1");
					}else if(v == 4){
						e.preventDefault();
						window.open(\''.site_url($this->url.'snteprint').'/\'+ret.snte, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
						$.prompt.goToState("state1");
					}else{
						$.prompt.close();
					}
				}
			},
			state1: {
				html:"<h2>Documento enviado a Impresi&oacute;n</h2> ",
				buttons: { Volver:1, Salir: 0 },
				focus: 1,
				submit:function(e,v,m,f){
					if(v == 1){
						e.preventDefault();
						$.prompt.goToState("state0");
					} else {
						$.prompt.close();
					}
				}
			}};
			$.prompt(mgene);
		}';

		$bodyscript .= '
		function actbotones(cscli){
			var s = $("#newapi'.$grid0.'").getGridParam("selarrrow");
			var cana = s.length;
			if(cana==0){
				$("#imprime").hide();
				$("#bcorreo").hide();
				$("#bffact" ).hide();
				$("#bsnte"  ).hide();
				$("#bsnterm"  ).hide();
				$("#bajuste").hide();
				$("#bfusion").hide();
			}else if(cana == 1){
				$("#imprime").show();
				$("#bcorreo").show();

				var id = $("#newapi'.$grid0.'").jqGrid("getGridParam","selrow");
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid("getRowData",id);
					if(ret.status=="P" || ret.status=="A" || ret.status=="B"){
						$("#bffact").show();
						$("#bsnte" ).show();
						$("#bsnterm" ).show();
					}else{
						$("#bffact").hide();
						$("#bsnte"  ).hide();
						$("#bsnterm"  ).hide();
					}
				}else{
					$("#bffact").hide();
					$("#bsnte"  ).hide();
					$("#bsnterm"  ).hide();
				}

				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid("getRowData",id);
					if(ret.status=="P" || ret.status=="A"){
						$("#bajuste").show();
					}else{
						$("#bajuste").hide();
					}
				}else{
					$("#bajuste").hide();
				}
				$("#bfusion").hide();
			}else{
				$("#imprime").show();
				$("#bcorreo").hide();
				$("#bffact" ).hide();
				$("#bsnte"  ).hide();
				$("#bsnterm"  ).hide();
				$("#bajuste").show();/*aqui*/
				if(cscli)
					$("#bfusion").hide();
				else
					$("#bfusion").show();
			}
		}';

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
			actbotones(false);
			';

		$bodyscript .= '
		$(".cbox").change(function(){
			calselec();
		});';

		$bodyscript .= '
		$("#imprime").click( function(){
			var ss = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if(ss.length > 0){
				id = ss.join("-");
				_imprimir(id,true);
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		});';

		$bodyscript .= '
		$("#bajuste").click(function() {
			var ids = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if (ids.length > 0) {
				$.prompt("<h1>Ajustar cantidades a lo disponible?</h1> ", {
					buttons: { Aceptar: 1, Salir: 0 },
					submit: function(e, v, m, f) {
						for(var i=0;i<ids.length;i++){
							var id  = ids[i];
							if (v == 1) {
								console.log(ids);
								console.log(id)
								$.post("' . site_url($this->url . 'ajusta') . '/"+id,
									function(data) {
										location.reload();	
									});
							}
						}
					   
					}
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		});';
	

		$bodyscript .= '
		$("#bcorreo").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mgene = {
				state0: {
					html:"<h1>Enviar notificacion por email?</h1>",
					buttons: { Cancelar: false, Aceptar: true },
					focus: 1,
					submit:function(e,v,m,f){
						if(v){
							e.preventDefault();
							$.post(\''.site_url('formatos/archivo/PFAC').'/\'+id,
								function( adjunto ){
									$.post("'.site_url('ventas/pfac/notifica').'",
									{ reg : id, forma : "PEDIDO", "adjunto": adjunto }).done(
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
			} else { $.prompt("<h1>Por favor Seleccione un Pedido</h1>");}
		});';

		$bodyscript .= '
		$("#bffact").click(function(){
			_oimp=true;
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				var colores = JSON.parse($.ajax({ type: "POST", url: "'.site_url($this->url.'getcolor').'/"+id ,dataType: "json",async: false }).responseText);
				var uurl = "'.site_url('ventas/sfac/creafrompfac/N').'/"+ret.numero+"/create";
				/*if(colores.length<=0){*/
					$.prompt("<h1>Usar los precios del pedido o del inventario?</h1>", {
					buttons: { Pedido: 1, Inventario: 2, Salir: 0},
					submit: function(e,v,m,f){
						if(v == 1){
							$.post(uurl, { cprecio: "N" }).done(
							function(data){
								$("#ffact").html(data);
								$("#ffact").dialog("open");
							});
						} else if(v == 2){
							$.post(uurl, {cprecio: "S"}).done(
							function(data){
								$("#ffact").html(data);
								$("#ffact").dialog("open");
							});
						}
					}
					});
				/*}else{
					var btns = {};
					for(var i=0;i<colores.length;i++){
						//btns["<div style=\'width:1.7em;height:1.7em;background-color:#"+colores[i]+"\'> o</div>"]= colores[i];
						btns[colores[i]]= colores[i];
					}
					btns["Todos"]   ="T";
					btns["Cancelar"]="C";

					$.prompt("<h2>Separa por color?</h2> Si lo desea puede facturar cada color por separado",{
						buttons: btns,
						loaded:function(event){
							for(var i=0;i<colores.length;i++){
								col=colores[i];
								$("button[name=jqi_state0_button"+col+"]").css("color","#"+col);
								$("button[name=jqi_state0_button"+col+"]").css("backgrund-color","#"+col);

							}
						},
						submit: function(e,v,m,f){
							var uurl="'.site_url('ventas/sfac/creafrompfac/N').'/"+ret.numero+"/create";
							if(v=="T"){
								$.post(uurl,
								function(data){
									$("#ffact").html(data);
									$("#ffact").dialog( "open" );
								});
							}else if(v!="C"){
								$.ajax({
									type: "POST",
									url: uurl,
									data: {color:v},
									success: function(data){
										$("#ffact").html(data);
										$("#ffact").dialog( "open" );
									}
								});
							}
						}
					});
				}*/
			} else { $.prompt("<h1>Por favor Seleccione un pedido</h1>");}
		});';

		$bodyscript .= '
		$("#bsnte").click(function(){
			_oimp=false;
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret  = $("#newapi'.$grid0.'").getRowData(id);
				var uurl = "'.site_url('ventas/snte/creafrompfac').'/"+ret.numero+"/"+ret.vd+"/create";

				$.prompt("<h1>Usar los precios del pedido o del inventario?</h1>", {
					buttons: { Pedido: 1, Inventario: 2, Salir: 0},
					submit: function(e,v,m,f){
						if(v == 1){
							$.post(uurl, { cprecio: "N" }).done(
							function(data){
								$("#fedita").html(data);
								$("#fedita").dialog("open");
							});
						} else if(v == 2){
							$.post(uurl, {cprecio: "S"}).done(
							function(data){
								$("#fedita").html(data);
								$("#fedita").dialog("open");
							});
						}
					}
				});
			} else { $.prompt("<h1>Por favor Seleccione un pedido</h1>");}
		});';

		$bodyscript .= '
		$("#bsnterm").click(function(){
			_oimp=false;
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret  = $("#newapi'.$grid0.'").getRowData(id);
				var uurl = "'.site_url('ventas/snterm/creafrompfac').'/"+ret.numero+"/"+ret.vd+"/create";

				$.prompt("<h1>Usar los precios del pedido o del inventario?</h1>", {
					buttons: { Pedido: 1, Inventario: 2, Salir: 0},
					submit: function(e,v,m,f){
						if(v == 1){
							$.post(uurl, { cprecio: "N" }).done(
							function(data){
								$("#fedita").html(data);
								$("#fedita").dialog("open");
							});
						} else if(v == 2){
							$.post(uurl, {cprecio: "S"}).done(
							function(data){
								$("#fedita").html(data);
								$("#fedita").dialog("open");
							});
						}
					}
				});
			} else { $.prompt("<h1>Por favor Seleccione un pedido</h1>");}
		});';

		$bodyscript .= '
		$("#bfusion").click( function(){
			var ss = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selarrrow\');
			if( ss.length > 1 ){
				$.prompt("<h1>Fusionar los Pedidos Seleccionados?</h1>", {
					buttons: { Fusionar: 1, Cancelar: 2 },
					submit: function(e,v,m,f){
						if(v==1){
							$.ajax({
								type: "POST",
								data: { ids : ss },
								url: "'.site_url($this->url.'fusionar').'/insert",
								success: function(r,s,x){
									try{
										var json = JSON.parse(r);
										if (json.status == "A"){
											$.ajax({ type: "POST", data: { ids : ss },
												url: "'.site_url($this->url.'fusiofin').'",
												success: function(r,s,x){grid.trigger("reloadGrid");}});
											alert("Pedido Guardado");
											return true;
										} else {
											alert(json.mensaje);
										}
									}catch(e){
										alert(r);
									}
								}
							});
						}else if( v == 2){
							return;
						}
					}
				});
			}else{
				alert("Seleccione al menos dos pedidos");
			}
		});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 550, width: 850, modal: true,
			buttons: {
				"Guardar": function() {
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if(json.status == "A"){
									grid.setSelection(json.pk.id, true);
									grid.jqGrid("setSelection", json.pk.id);
									grid.trigger("reloadGrid",[{current:true}]);
									//apprise("Registro Guardado");
									$( "#fedita" ).dialog("close");
									if(_oimp){
										_imprimir(json.pk.id,false);
									}

									return true;
								}else{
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
					jQuery("#newapi'.$grid0.'").trigger("reloadGrid");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				jQuery("#newapi'.$grid0.'").trigger("reloadGrid");
				$("#fborra").html("");
			}
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Notificar por Correo
	function notifica(){
		$id       = $this->input->post('reg');
		$forma    = $this->input->post('forma');
		$adjunto  = $this->input->post('adjunto');

		$id     = intval($id);
		$mSQL = '
		SELECT a.id, a.numero, b.email correo, a.fecha, a.totalg
		FROM pfac a
		JOIN scli b ON a.cod_cli = b.cliente
		WHERE a.id='.$id;

		if ( $id > 0 ) $this->datasis->mandaemail( $id, $forma, $mSQL, array() ,$adjunto );

	}

	//******************************************************************
	// Fusionar Pedidos
	//
	function fusionar(){
		$ids  = $this->input->post('ids');
		if(is_array($ids)){
			// Revisa si tienen el mismo cliente y son todos tipo P
			$sele = '';
			foreach($ids as $id) {
				$id = intval($id);
				if($id <= 0) {
					$rt=array(
						'status' => 'E',
						'mensaje'=> 'Seleccion con errores',
						'pk'     => 0
					);
					echo json_encode($rt);
					return;
				}
				$id1 = $id;
			}
			$aa = '('.implode(',',$ids).')';

			$mSQL  = 'SELECT COUNT(*) AS cana FROM pfac WHERE id IN '.$aa.' AND status NOT IN ("P","A")';
			$check = $this->datasis->dameval($mSQL);
			$check = intval($check);
			if ( $check > 0 ) {
					$rt=array(
						'status' => 'E',
						'mensaje'=> 'Los pedidos deben tener estatus de A o P',
						'pk'     => 0
					);
					echo json_encode($rt);
				return;
			}

			$mSQL  = 'SELECT COUNT(*) AS cana FROM pfac WHERE id IN '.$aa.' GROUP BY cod_cli';
			$check = $this->datasis->dameval($mSQL) - count($ids) ;
			if ( $check != 0 ) {
				$rt=array(
					'status' => 'E',
					'mensaje'=> 'Los pedidos deben tener todos el mismo cliente',
					'pk'     => 0
				);
				echo json_encode($rt);
				return;
			}

			$mSQL  = 'SELECT COUNT(*) AS cana FROM pfac WHERE id IN '.$aa.' GROUP BY vd';
			$check = $this->datasis->dameval($mSQL) - count($ids) ;
			if ( $check != 0 ) {
				$rt=array(
					'status' => 'E',
					'mensaje'=> 'Los pedidos deben tener todos el mismo vendedor',
					'pk'     => 0
				);
				echo json_encode($rt);
				return;
			}

			// totaliza y lleva todo a 1 solo pedido

			$this->_url = $this->url.'dataedit/insert';

			$this->db->select('*');
			$this->db->from('pfac AS a');
			$this->db->join('scli AS b','a.cod_cli = b.cliente');
			$this->db->where('a.id',$id1);
			$query = $this->db->get();

			if ($query->num_rows() > 0 ){
				$row = $query->row();
				if(empty($row->factura) || $row->status=='B'){
					$_POST=array(
						'btn_submit' => 'Guardar',
						'cod_cli'    => $row->cod_cli,
						'nombre'     => rtrim($row->nombre),
						'direc'      => rtrim($row->direc),
						'bultos'     => '',
						'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
						'mmargen'    => '',
						'observ1'    => 'Fusionado '.implode(',',$ids),
						'observ2'    => '',
						'rifci'      => $row->rifci,
						'totals'     => $row->totals,
						'iva'        => $row->iva,
						'totalg'     => $row->totalg,
						'peso'       => 0,
						'producir'   => 'N',
						'sclitipo'   => (intval($row->tipo)>4)? 4 : (intval($row->tipo)==0)? 1 : $row->tipo,
						'vd'        => $row->vd
					);

					$itsel=array('a.codigoa', 'a.desca', 'SUM(a.cana) cana', 'c.peso', 'c.tipo', 'c.pond',
					'ROUND(SUM(a.tota)/sum(a.cana),2) preca', 'SUM(a.tota) tota', 'c.precio1', 'c.precio2',
					'a.iva', 'a.costo', 'a.pvp', 'c.precio3', 'c.precio4', 'c.ultimo');

					$this->db->select($itsel);
					$this->db->from('itpfac AS a');
					$this->db->join('pfac   AS b','a.numa   = b.numero');
					$this->db->join('sinv   AS c','c.codigo = a.codigoa');
					$this->db->where('a.cana >',0);
					$this->db->where_in('b.id', $ids);
					$this->db->groupby('a.codigoa');

					$qquery = $this->db->get();
					$i      = 0;
					$iva    = 0;
					$totals = 0;

					foreach ($qquery->result() as $itrow){
						$_POST["codigoa_${i}"]  = rtrim($itrow->codigoa);
						$_POST["desca_${i}"]    = rtrim($itrow->desca);
						$_POST["cana_${i}"]     = $itrow->cana;
						$_POST["preca_${i}"]    = $itrow->preca;
						$_POST["tota_${i}"]     = $itrow->tota;

						$_POST["itcosto_${i}"]  = $itrow->costo;
						$_POST["itiva_${i}"]    = $itrow->iva;
						$_POST["itpvp_${i}"]    = $itrow->pvp;
						$_POST["pond_${i}"]     = $itrow->pond;

						$_POST["precio1_${i}"]  = $itrow->precio1;
						$_POST["precio2_${i}"]  = $itrow->precio2;
						$_POST["precio3_${i}"]  = $itrow->precio3;
						$_POST["precio4_${i}"]  = $itrow->precio4;
						$_POST["precat_${i}"]   = '';
						$_POST["formcal_${i}"]  = '';
						$_POST["mmargen_${i}"]  = 0;

						$_POST["sinvpeso_${i}"] = $itrow->peso;
						$_POST["sinvtipo_${i}"] = $itrow->tipo;
						$_POST["ultimo_${i}"]   = $itrow->ultimo;
						$_POST["pm_${i}"]       = '';

						$iva    += round($itrow->tota * ($itrow->iva/100),2);
						$totals += $itrow->tota;

						$i++;
					}

					$this->dataedit();
				}else{
					echo 'Pedido ya facturado';
				}
			}else{
				echo 'No se econtro ningun Pedido ';
			}
		}

	}

	//******************************************************************
	// Elimina Pedidos
	//
	function fusiofin(){
		$ids  = $this->input->post('ids');
		if(is_array($ids)){
			// Revisa si tienen el mismo cliete y son todos tipo P
			$sele = '';
			foreach($ids as $id) {
				$id = intval($id);
				if($id <= 0) {
					$rt=array('status' => 'E','mensaje'=> 'Seleccon con errores', 'pk'=> 0);
					echo json_encode($rt);
					return;
				}
				$id1 = $id;
			}
			$aa = '('.implode(',',$ids).')';

			$mSQL  = 'SELECT COUNT(*) FROM pfac WHERE id IN '.$aa.' AND status NOT IN ("P","A")';
			$check = $this->datasis->dameval($mSQL);
			if ( $check > 0 ) {
				$rt=array('status' => 'E','mensaje'=> 'Los pedidos deben tener estatus de A o P','pk'=> 0);
				echo json_encode($rt);
				return;
			}

			$mSQL  = 'SELECT COUNT(*) FROM pfac WHERE id IN '.$aa.' GROUP BY cod_cli';
			$check = $this->datasis->dameval($mSQL) - count($ids) ;
			if ( $check != 0 ) {
				$rt=array('status' => 'E','mensaje'=> 'Los pedidos deben tener todos el mismo cliente','pk' => 0);
				echo json_encode($rt);
				return;
			}

			// Elimina los pedidos
			$mSQL = 'DELETE FROM itpfac WHERE numa IN (SELECT numero FROM pfac WHERE id IN '.$aa.')';
			$this->db->query($mSQL);

			$mSQL = 'DELETE FROM pfac WHERE id IN '.$aa;
			$this->db->query($mSQL);

		}
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;
		
		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 45,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.status !== undefined){
					if(aData.status=="F"){
						tips = "Facturado";
					}else if(aData.status=="B"){
						tips = "BackOrder";
					}else if(aData.status=="C"){
						tips = "Cerrado";
					}else if(aData.status=="T"){
						tips = "Temporal";
					}else if(aData.status=="P"){
						tips = "Pendiente";
					}else if(aData.status=="A"){
						tips = "Internet";
					}else if(aData.status=="X"){
						tips = "Anulado";
					}else{
						tips = "Interno";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('autoriza');
		$grid->label('*');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: {"S":"Autorizar","N":"No Autorizar"},  style:"width:120px"}',
			'editrules'     => '{ required:true}',
			'stype'         => "'text'",
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.autoriza !== undefined){
					if(aData.autoriza=="S"){
						tips = "Autorizado";
					}else{
						tips = "No autorizado";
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
			'width'         => 60,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('vd');
		$grid->label('Vende');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('cod_cli');
		$grid->label('Cliente');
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

		$grid->addField('totalg');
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
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces:2 }'
		));

		$grid->addField('totals');
		$grid->label('Base');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2}'
		));


		$grid->addField('iva');
		$grid->label('IVA');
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


		$grid->addField('bultos');
		$grid->label('Bultos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('observa');
		$grid->label('Observaci&oacute;n 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'", 
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('observ1');
		$grid->label('Observaci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->addField('referen');
		$grid->label('Referencia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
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


		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('snte');
		$grid->label('Not.Entrega');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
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

		$grid->addField('zona');
		$grid->label('Zona');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('ciudad');
		$grid->label('Ciudad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('presup');
		$grid->label('Presupuesto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('anticipo');
		$grid->label('Anticipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('entregar');
		$grid->label('Entregar');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));


		$grid->addField('impresa');
		$grid->label('Impresa');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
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
		$grid->setMultiSelect(true);

		$grid->setOnSelectRow('
			function(id){
				if(typeof id === "string"){
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					var ret = $(this).getRowData(id);
					$.ajax({
						url: "'.site_url('ventas/scli/respfac/').'/"+id,
						success: function(msg){
							$("#ladicional").html(ret.observa+ret.observ1+msg);
						}
					});
				}
				calselec();
			}
		');

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.status == "P"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#008B00" });
				}else if(aData.status =="F"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#2F3CAD" });
				}else if(aData.status =="B"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#FFDD00" });
				}else if(aData.status =="C"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#000000", background:"#F0FFFF" });
				}else if(aData.status =="X"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#C90623" });
				}else if(aData.status =="T"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#D5D1CF" });
				}else if(aData.status =="A"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#1EA961" });
				}else{
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#660088" });
				}
				if(aData.impresa == "S"){
					$(this).jqGrid( "setCell", rid, "numero","", {"border-right":"5px solid", "border-color":"#B97809" });
				}else{
					$(this).jqGrid( "setCell", rid, "numero","", {"border-right":"",          "border-color":"" });
				}
				
				if(aData.moneda == "USD"){
					$(this).jqGrid( "setCell", rid, "moneda","", {color:"#FFFFFF", background:"#008000" });
				}
				if(aData.observa=="."){
				$(this).jqGrid( "setCell", rid, "observa","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "fecha","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "moneda","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "numero","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "autoriza","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "vd","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "cod_cli","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "nombre","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "totals","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "totalg","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "iva","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "bultos","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "peso","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "factura","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "snte","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "observ1","", {color:"#FFFFFF", background:"#4ab3c66f" });
				$(this).jqGrid( "setCell", rid, "referen","", {color:"#FFFFFF", background:"#4ab3c66f" });
				
				}
			}'
		);


		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('PFAC','INCLUIR%') || $this->datasis->sidapuede('PFAC','PFACINCLU%'));
		$grid->setEdit(   $this->datasis->sidapuede('PFAC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PFAC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PFAC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		//$grid->setOndblClickRow('');

		$grid->setBarOptions('addfunc: pfacadd, editfunc: pfacedit, delfunc: pfacdel, viewfunc: pfacshow');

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
		$grid = $this->jqdatagrid;

		$is_sta=false;
		$mWHERE = $grid->geneTopWhere('pfac');
		foreach($mWHERE as $ww){
			if($ww[1]=='status'){
				$is_sta=true;
				break;
			}
		}
		if(!$is_sta){ $mWHERE[] = array('<>', 'status', 'T', '' ); }

		$response   = $grid->getData('pfac', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}
	/*
	function getdata(){
		$grid = $this->jqdatagrid;
	
		$is_sta = false;
		$mWHERE = $grid->geneTopWhere('pfac');
		
		if(!$is_sta) {
			$mWHERE[] = array('=', 'status', 'P');
		}
	
		$response   = $grid->getData('pfac', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}*/

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper     = $this->input->post('oper');
		$id       = $this->input->post('id');

		$autoriza = strtoupper($this->input->post('autoriza'));
		$bultos   = $this->input->post('bultos');

		$data   = $_POST;
		$mcodp  = 'numero';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);

		if ($oper == 'edit') {
			if ( $autoriza != 'S' ) $data['autoriza'] == 'N';
			$this->db->where("id", $id);
			$this->db->update('pfac', $data);
			logusu('INVRESU',"Pedido Autorizado  ".$id." MODIFICADO");
			echo "Pedido Modificado";
		}
	}


	//******************************************************************
	//  Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('numa');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('codigoa');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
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
		$grid->label('Cant.');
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

		$grid->addField('existen');
		$grid->label('Actual');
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

		$grid->addField('disponible');
		$grid->label('Disp.');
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


		$grid->addField('preca');
		$grid->label('Precio');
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

		$grid->addField('tota');
		$grid->label('Total');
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

		$grid->addField('iva');
		$grid->label('Tasa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('vendedor');
		$grid->label('Vendedor');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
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

		$grid->addField('pvp');
		$grid->label('PVP');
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

		$grid->addField('ultimo');
		$grid->label('C.Ultimo');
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

		$grid->addField('utilidad');
		$grid->label('Utilidad');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('porcen');
		$grid->label('Margen%');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 77,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		/*
		$grid->addField('diasinv');
		$grid->label('D.Inv');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		*/

		$grid->addField('activo');
		$grid->label('Activo');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('base1');
		$grid->label('Base 1');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		
		$grid->addField('base2');
		$grid->label('Base 2');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('base3');
		$grid->label('Base 3');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('base4');
		$grid->label('Base 4');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('based1');
		$grid->label('BaseD 1');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		$grid->addField('based2');
		$grid->label('BaseD 2');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		$grid->addField('based3');
		$grid->label('BaseD 3');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('based4');
		$grid->label('BaseD 4');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'right'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.activo !== undefined){
					if(aData.status !== "C"){
						if(aData.activo == "N"){
							$(this).jqGrid( "setCell", rid, "codigoa","", { "text-decoration":"line-through", background:"#AFEFCF" });
						}else{
							$(this).jqGrid( "setCell", rid, "codigoa","", { "text-decoration":"", background:"" });
						}

						ddd = aData.disponible;
						ccc = aData.cana;
						ddd = ddd.replace(",","");
						ccc = ccc.replace(",","");
						dispon = parseFloat(ddd);
						cantid = parseFloat(ccc);

						if(dispon < cantid){
							$(this).jqGrid( "setCell", rid, "cana","", {color:"#FFFFFF", background:"#C90623" });
						}else if( dispon == cantid ) {
							$(this).jqGrid( "setCell", rid, "cana","", {color:"#000000", background:"#FFA500" });
						}else {
							$(this).jqGrid( "setCell", rid, "cana","", {color:"", background:"" });
						}

						if(aData.preca-aData.based1!=0 && aData.preca-aData.based2!=0 && aData.preca-aData.based3!=0 && aData.preca-aData.based4!=0){
							$(this).jqGrid( "setCell", rid, "preca","", {color:"#000000", background:"#FFDD00" });
						}
					}
				}
			}
		');

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('190');
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(2000);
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
	function pesodisponible($id){
		$data = array();
		//Valores
		//$id = $this->input->post('id');
		$pesodis = $this->datasis->dameval("SELECT sum(c.peso*c.existen) AS pesodis
		FROM itpfac AS a 
		left JOIN pfac AS d ON a.numa=d.numero
		LEFT JOIN sinv AS c ON a.codigoa=c.codigo
		WHERE d.id='$id'");

		$data['pesodis'] = $pesodis;
		echo json_encode($data);
	}

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdatait($id=0){
		if($id === 0 ){
			$id = $this->datasis->dameval('SELECT MAX(id) AS val FROM pfac');
		}
		if(empty($id)) return '';
		$id  = intval($id);
		$row = $this->datasis->damerow("SELECT numero,status FROM pfac WHERE id=${id}");
		if(empty($row)) return '';

		$numero   = $row['numero'];
		$status   = $row['status'];
		$dbnumero = $this->db->escape($numero);

		$orderby=' ORDER BY a.codigoa ';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itpfac');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}


		/*if($this->db->table_exists('scststatis')){
			$meses   = 6;
			$mktimh  = mktime(0, 0, 0, date('n')-1);
			$mktimd  = mktime(0, 0, 0, date('n')-($meses));
			$mddesde = date('Ym',$mktimd);
			$mdhasta = date('Ym',$mktimh);

			$mSQL="SELECT
				AVG(f.vendido) AS prom
			LEFT JOIN scststatis AS f ON d.id=f.id_sinv AND (f.comprado>0 OR f.existen>0) AND f.mes BETWEEN ${mddesde} AND ${mdhasta}";
			$prom = floatval($this->datasis->dameval($mSQL));
		}else{
			$prom = 0;
		}*/

		if($status != 'C'){
			$mSQL    = "
				SELECT a.id, a.numa, a.codigoa, a.desca, a.cana, SUM(COALESCE(b.existen,0)) existen, a.preca, a.tota, a.iva, a.entregado, a.pvp, d.activo, e.status,
				SUM(COALESCE(b.existen,0)) - (COALESCE((
					SELECT SUM(IF(bb.cana-bb.entregado>0,bb.cana-bb.entregado,0)) saldo
					FROM pfac AS aa JOIN itpfac AS bb ON aa.numero=bb.numa
					WHERE aa.status<>'C' AND bb.codigoa=a.codigoa AND aa.numero<>${dbnumero}),0)
				) AS disponible, e.status, d.base1, d.base2, d.base3, d.base4, d.ultimo, 
				(a.preca-d.ultimo)*cana AS utilidad,((a.preca*100/d.ultimo)-100) AS porcen,
				round(d.based1,2) AS based1,round(d.based2,2) AS based2,round(d.based3,2) AS based3,
				round(d.based4,2) AS based4
				FROM itpfac a
				LEFT JOIN itsinv b ON a.codigoa = b.codigo
				LEFT JOIN caub   c ON b.alma    = c.ubica AND c.tipo='S'
				JOIN sinv  d ON a.codigoa = d.codigo
				JOIN pfac  e ON e.numero  = a.numa
				WHERE a.numa=${dbnumero} AND a.cana>0
				GROUP BY a.codigoa ${orderby}";
		}else{
			$mSQL    = "
				SELECT a.id, a.numa, a.codigoa, a.desca, a.cana, SUM(COALESCE(b.existen,0)) existen, a.preca, a.tota, a.iva, a.entregado, a.pvp, d.activo, 0 disponible, e.status,
					d.base1, d.base2, d.base3, d.base4, d.ultimo, (a.preca-d.ultimo)*cana AS utilidad,((a.preca*100/d.ultimo)-100) AS porcen
				FROM itpfac a
				LEFT JOIN itsinv b ON a.codigoa = b.codigo
				LEFT JOIN caub   c ON b.alma    = c.ubica AND c.tipo='S'
				JOIN sinv  d ON a.codigoa = d.codigo
				JOIN pfac  e ON e.numero  = a.numa
				WHERE a.numa=${dbnumero} AND a.cana>0
				GROUP BY a.codigoa ${orderby}";
		}

		$grid    = $this->jqdatagrid;
		$response= $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Ajusta el pedido aqui
	//
	function ajusta($id){
		if (!is_array($id)) {
			
			$id = array($id);
		}
	
	
		$aa = '('.implode(',', $id).')';		
		$rowval = $this->datasis->damerow('SELECT numero,cod_cli,status FROM pfac WHERE id IN '.$aa);
		if(!empty($rowval)){
			$status   = trim($rowval['status']);
			$cod_cli  = trim($rowval['cod_cli']);
			$numero   = trim($rowval['numero']);
			$dbnumero = $this->db->escape($numero);

			if(!in_array($status,array('P','A','T'))){
				echo 'Solo se pueden ajustar pedidos pendientes';
				return false;
			}

			if(in_array($status,array('P','B','A'))){
				$mSQL='UPDATE sinv JOIN itpfac ON sinv.codigo=itpfac.codigoa 
				SET sinv.exdes=IF(sinv.exdes>(itpfac.cana-COALESCE(itpfac.entregado,0)),
				sinv.exdes-(itpfac.cana-COALESCE(itpfac.entregado,0)),0) WHERE itpfac.numa='.$dbnumero;
				$ban=$this->db->simple_query($mSQL);
			}

			$mSQL     = "
				SELECT a.id, a.numa, a.codigoa, a.desca, a.cana, 
				if(SUM(b.existen) IS NULL,0,SUM(b.existen)) existen, 
				a.preca, a.tota, a.iva, a.entregado, a.pvp, d.activo, 
				e.status,
				if(SUM(b.existen) - (COALESCE((SELECT SUM(IF(
					bb.cana-bb.entregado>0,bb.cana-bb.entregado,0))	saldo
					FROM pfac AS aa
					JOIN itpfac AS bb ON aa.numero=bb.numa
					WHERE aa.status NOT IN ('C','T') 
					AND bb.codigoa=a.codigoa 
					AND aa.numero<>${dbnumero} ),0)) IS NULL,0,SUM(b.existen) - (COALESCE((
					SELECT SUM(IF(bb.cana-bb.entregado>0,bb.cana-bb.entregado,0))
					saldo
					FROM pfac AS aa
					JOIN itpfac AS bb ON aa.numero=bb.numa
					WHERE aa.status NOT IN ('C','T') AND bb.codigoa=a.codigoa 
					AND aa.numero<>${dbnumero} ),0))) AS disponible
				FROM itpfac a
				LEFT JOIN itsinv b ON a.codigoa = b.codigo
				LEFT JOIN caub   c ON b.alma    = c.ubica
				JOIN sinv   d ON a.codigoa = d.codigo
				JOIN pfac   e ON e.numero  = a.numa
				WHERE a.numa=${dbnumero} AND a.cana>0  AND (c.tipo = 'S' OR NOT EXISTS (SELECT 1 FROM caub c2 WHERE c2.ubica = c.ubica AND c2.tipo IS NOT NULL)) GROUP BY a.codigoa";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$disponible= floatval($row->disponible);
					$entregado = floatval($row->entregado);
					$cana      = floatval($row->cana);
					$itcodigo  = trim($row->codigoa);
					$dbitcodigo= $this->db->escape($itcodigo);

					if($cana>$disponible){
						if($disponible > 0){
							// Cambia la cantidad
							$this->db->query('UPDATE itpfac SET cana='.$disponible.', tota=ROUND(preca*'.$disponible.',2) WHERE id='.$row->id);
							if($disponible>$entregado && in_array($status,array('P','B','A'))){
								$ccana= $disponible-$entregado;
								$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes<0,${ccana},exdes+${ccana}) WHERE codigo=${dbitcodigo}";
								$ban  = $this->db->escape($mSQL);
							}
						}else{
							// Elimina no hay disponibilidad
							//Crea tabla temporal 
							$this->db->query('CREATE TABLE IF NOT EXISTS pfacelim (id INT,	codigoa CHAR(15), numa CHAR(8), cana DECIMAL(12,3)  NULL DEFAULT NULL,preca DECIMAL(12,4) NULL DEFAULT NULL,fecha DATE NULL DEFAULT NULL)');
							$this->db->query('INSERT INTO pfacelim
							SELECT id,codigoa,numa,cana,preca,fecha
							FROM itpfac
							WHERE  id='.$row->id);
							$this->db->query('DELETE FROM itpfac WHERE id='.$row->id);
						}
					}else{
						if(in_array($status,array('P','B','A'))){
							$ccana = $cana-$entregado;
							if($ccana>0){
								$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes<0,${ccana},exdes+${ccana}) WHERE codigo=${dbitcodigo}";
								$ban  = $this->db->escape($mSQL);
							}
						}
					}
					if($cana==$disponible){
						$this->db->query('CREATE TABLE IF NOT EXISTS pfacelim (id INT,	codigoa CHAR(15),numa CHAR(8),cana DECIMAL(12,3) NULL DEFAULT NULL,preca DECIMAL(12,4) NULL DEFAULT NULL,fecha DATE NULL DEFAULT NULL)');
						$this->db->query('INSERT INTO pfacelim
							SELECT id, codigoa,numa,cana,preca,fecha
							FROM itpfac
							WHERE  id='.$row->id);
					}
				}
				// Actualiza PFAC
				$totalg = $canasum = $renglones = 0;
				$mSQL = "SELECT
				COUNT(*) AS renglones,
				SUM(a.cana) AS canasum,
				SUM(a.tota) totals,
				SUM(
					a.tota + ROUND(a.tota * a.iva / 100, 2)
				)- SUM(tota) iva,
				SUM(
					a.tota + ROUND(a.tota * a.iva / 100, 2)
				) totalg, SUM(b.peso*a.cana) AS peso
			FROM
				itpfac AS a 
				LEFT JOIN sinv AS b  ON a.codigoa=b.codigo
			WHERE
				a.numa=${dbnumero}";
				$mREG = $this->datasis->damerow($mSQL);
				if(!empty($mREG)){
					$totals    = floatval($mREG['totals']);
					$iva       = floatval($mREG['iva']);
					$totalg    = floatval($mREG['totalg']);
					$peso    = 	 floatval($mREG['peso']);
					$canasum   = floatval($mREG['canasum']);
					$renglones = intval($mREG['renglones']);

					$mSQL = "UPDATE pfac SET totals=${totals}, iva=${iva}, totalg=${totalg}, peso=${peso} WHERE numero=${dbnumero}";
					$ban  = $this->db->simple_query($mSQL);
				}

				logusu('pfac', "Pedido ${numero} AJUSTADO CANTIDADES, Renglones: ${renglones}, Cliente: ${cod_cli}, TotalG: ${totalg}, Status: ${status}, Totalcana: ${canasum}");
			}
		}else{
			echo 'Pedido no encontrado';
		}
	}



	/*******************************************************************
	* Guarda la Informacion
	*/
	function setdatait(){

	}


	/*******************************************************************
	*  Dataedit
	*/
	function dataedit(){
		$this->rapyd->load('dataobject', 'datadetails');

		$modbus = array(
			'tabla' => 'sinv',
			'columnas'=>array(
				'codigo'  =>'C&oacute;digo',
				'descrip' =>'Descripci&oacute;n',
				'precio1' =>'Precio 1',
				'precio2' =>'Precio 2',
				'precio3' =>'Precio 3',
				'existen' =>'Existencia',
			),
			'filtro' => array('codigo' => 'C&oacute;digo', 'descrip' => 'Descripci&oacute;n'),
			'retornar'  => array(
				'codigo'  => 'codigoa_<#i#>',
				'descrip' => 'desca_<#i#>',
				'base1'   => 'precio1_<#i#>',
				'base2'   => 'precio2_<#i#>',
				'base3'   => 'precio3_<#i#>',
				'base4'   => 'precio4_<#i#>',
				'iva'     => 'itiva_<#i#>',
				'tipo'    => 'sinvtipo_<#i#>',
				'peso'    => 'sinvpeso_<#i#>',
				'base1'   => 'itpvp_<#i#>',
				'pond'    => 'itcosto_<#i#>',
				'pond'    => 'pond_<#i#>',
				'mmargen' => 'mmargen_<#i#>',
				'formcal' => 'formcal_<#i#>',
				'ultimo'  => 'ultimo_<#i#>',
				'pm'      => 'pm_<#i#>',
			),
			'p_uri' => array(4 => '<#i#>'),
			'titulo' => 'Buscar Articulo',
			'where' => '`activo` = "S"',
			'script' => array('post_modbus_sinv(<#i#>)')
		);
		$btn = $this->datasis->p_modbus($modbus, '<#i#>');

		$mSCLId = array(
			'tabla'    => 'scli',
			'columnas' => array(
				'cliente' => 'C&oacute;digo Cliente',
				'nombre'  => 'Nombre',
				'cirepre' => 'Rif/Cedula',
				'dire11'  => 'Direcci&oacute;n',
				'tipo' => 'Tipo'),
			'filtro'   => array('cliente' => 'C&oacute;digo Cliente', 'nombre' => 'Nombre'),
			'retornar' => array('cliente' => 'cod_cli', 'nombre' => 'nombre', 'rifci' => 'rifci',
				'dire11' => 'direc', 'tipo' => 'sclitipo','mmargen'=>'mmargen'),
			'titulo' => 'Buscar Cliente',
			'script' => array('post_modbus_scli()'));
		$boton = $this->datasis->modbus($mSCLId);

		$do = new DataObject('pfac');
		$do->rel_one_to_many('itpfac', 'itpfac', array('numero' => 'numa'));
		$do->pointer('scli' , 'scli.cliente=pfac.cod_cli', 'scli.tipo AS sclitipo', 'left');
		$do->rel_pointer('itpfac', 'sinv', 'itpfac.codigoa=sinv.codigo', 'sinv.descrip AS sinvdescrip, sinv.base1 AS sinvprecio1, sinv.base2 AS sinvprecio2, sinv.base3 AS sinvprecio3, sinv.base4 AS sinvprecio4, sinv.iva AS sinviva, sinv.peso AS sinvpeso,sinv.tipo AS sinvtipo,sinv.pond AS sinvpond,sinv.mmargen as sinvmmargen,sinv.ultimo sinvultimo,sinv.formcal sinvformcal,sinv.pm sinvpm,itpfac.preca precat');

		$edit = new DataDetails('Pedidos', $do);
		$edit->on_save_redirect=false;
		$edit->back_url = site_url('ventas/pfac/filteredgrid');
		$edit->set_rel_title('itpfac', 'Producto <#o#>');

		$edit->pre_process( 'insert', '_pre_insert');
		$edit->pre_process( 'update', '_pre_update');
		$edit->pre_process( 'delete', '_pre_delete');
		$edit->post_process('insert', '_post_insert');
		$edit->post_process('update', '_post_update');
		$edit->post_process('delete', '_post_delete');

		$fenvia  = strtotime($edit->get_from_dataobjetct('fenvia'));
		$faplica = strtotime($edit->get_from_dataobjetct('faplica'));
		$hoy     = strtotime(date('Y-m-d'));

		$edit->fecha = new DateonlyField('Fecha', 'fecha', 'd/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'required|chfecha|chfechafut';
		$edit->fecha->mode = 'autohide';
		$edit->fecha->size = 12;
		$edit->fecha->calendar=false;

		$edit->status= new dropdownField ('Estatus', 'status');
		$edit->status->options(array(
			'P'=>'Pendiente',
			'C'=>'Cerrado',
			'A'=>'Internet',
			'B'=>'BackOrder',
			'X'=>'Anulado',
			'T'=>'Temporal',
			'V'=>'V.Externo',//Estatus locales de vendores ambulantes (Enviado)
			'U'=>'V.Externo',//Estatus locales de vendores ambulantes (Por enviar)
		));
		$edit->status->style = 'width:200px;';
		$edit->status->when = array('show');
		$edit->status->rule='enum[P,I]';

		$vend=$this->secu->getvendedor();
		$edit->vd = new  dropdownField ('Vendedor', 'vd');
		$edit->vd->options('SELECT vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend WHERE tipo!="I" ORDER BY vendedor');
		$edit->vd->style='width:200px;';
		$edit->vd->insertValue=$vend;
		$edit->vd->size = 5;
		$edit->mmargen = new inputField('mmargen', 'mmargen');

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode = 'autohide';
		$edit->numero->maxlength = 8;
		$edit->numero->apply_rules = false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when = array('show', 'modify');

		$edit->peso = new inputField('Peso', 'peso');
		$edit->peso->css_class = 'inputnum';
		$edit->peso->readonly = true;
		$edit->peso->size = 10;
		$edit->peso->type ='inputhidden';

		$edit->bultos = new inputField('Bultos', 'bultos');
		$edit->bultos->css_class = 'inputnum';
		$edit->bultos->size      = 10;

		$edit->cliente = new inputField('Cliente', 'cod_cli');
		$edit->cliente->size = 6;
		$edit->cliente->rule = 'required';
		if(!($faplica < $fenvia)) $edit->cliente->append($boton);
		$edit->cliente->autocomplete=false;

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->size = 30;
		$edit->nombre->maxlength = 40;
		$edit->nombre->rule = 'required';
		$edit->nombre->type ='inputhidden';

		$edit->rifci = new inputField('RIF/CI', 'rifci');
		$edit->rifci->autocomplete = false;
		$edit->rifci->size = 15;
		$edit->rifci->type ='inputhidden';

		$edit->direc = new hiddenField('Direcci&oacute;n', 'direc');
		$edit->direc->size = 40;
		//$edit->direc->type ='inputhidden';

		$edit->observa       = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->cols = 90;
		$edit->observa->rows = 2;

		//$edit->observ1 = new inputField('Observaciones', 'observ1');
		//$edit->observ1->size = 40;

		// Para saber que precio se le va a dar al cliente
		$edit->sclitipo = new hiddenField('', 'sclitipo');
		$edit->sclitipo->db_name = 'sclitipo';
		$edit->sclitipo->pointer = true;
		$edit->sclitipo->insertValue = 1;

		// Campos para el detalle
		$edit->codigoa = new inputField('Cod. <#o#>', 'codigoa_<#i#>');
		$edit->codigoa->size = 12;
		$edit->codigoa->db_name = 'codigoa';
		$edit->codigoa->rel_id = 'itpfac';
		$edit->codigoa->rule = 'required|callback_chcodigoa';
		//$edit->codigoa->onkeyup = 'OnEnter(event,<#i#>)';
		if(!($faplica < $fenvia))
		//$edit->codigoa->append($btn);

		$edit->desca = new inputField('Descripci&oacute;n <#o#>', 'desca_<#i#>');
		$edit->desca->size = 32;
		$edit->desca->db_name = 'desca';
		$edit->desca->maxlength = 50;
		$edit->desca->readonly = true;
		$edit->desca->rel_id = 'itpfac';
		$edit->desca->type='inputhidden';

		$edit->cana = new inputField('Cantidad <#o#>', 'cana_<#i#>');
		$edit->cana->db_name = 'cana';
		$edit->cana->css_class = 'inputnum';
		$edit->cana->rel_id = 'itpfac';
		$edit->cana->maxlength = 10;
		$edit->cana->size = 5;
		$edit->cana->rule = 'required|positive';
		$edit->cana->autocomplete = false;
		$edit->cana->onkeyup = 'importe(<#i#>)';

		$edit->preca = new inputField('Precio <#o#>', 'preca_<#i#>');
		$edit->preca->db_name = 'preca';
		$edit->preca->css_class = 'inputnum';
		$edit->preca->rel_id = 'itpfac';
		$edit->preca->size = 10;
		$edit->preca->rule = 'required|positive|callback_chpreca[<#i#>]';
		$edit->preca->readonly = true;

		$edit->tota = new inputField('importe <#o#>', 'tota_<#i#>');
		$edit->tota->db_name = 'tota';
		$edit->tota->size = 8;
		$edit->tota->css_class = 'inputnum';
		$edit->tota->rel_id = 'itpfac';
		$edit->tota->type='inputhidden';

		$edit->producir = new checkboxField('Producir','producir', 'S','N');
		$edit->producir->insertValue='S';
		$edit->producir->rule='enum[S,N]';
		$edit->producir->title = 'Producir este pedido';


		for($i = 1;$i <= 4;$i++){
			$obj = 'precio' . $i;
			$edit->$obj = new hiddenField('Precio <#o#>', $obj . '_<#i#>');
			$edit->$obj->db_name = 'sinv' . $obj;
			$edit->$obj->rel_id = 'itpfac';
			$edit->$obj->pointer = true;
		}

		$edit->itiva = new hiddenField('', 'itiva_<#i#>');
		$edit->itiva->db_name = 'iva';
		$edit->itiva->rel_id = 'itpfac';

		$edit->itpvp = new hiddenField('', 'itpvp_<#i#>');
		$edit->itpvp->db_name = 'pvp';
		$edit->itpvp->rel_id = 'itpfac';

		$edit->itcosto = new hiddenField('', 'itcosto_<#i#>');
		$edit->itcosto->db_name = 'costo';
		$edit->itcosto->rel_id = 'itpfac';

		$edit->sinvpeso = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpeso->db_name = 'sinvpeso';
		$edit->sinvpeso->rel_id = 'itpfac';
		$edit->sinvpeso->pointer = true;

		$edit->sinvtipo = new hiddenField('', 'sinvtipo_<#i#>');
		$edit->sinvtipo->db_name = 'sinvtipo';
		$edit->sinvtipo->rel_id = 'itpfac';
		$edit->sinvtipo->pointer = true;

		$edit->itmmargen = new hiddenField('', 'mmargen_<#i#>');
		$edit->itmmargen->db_name = 'sinvmmargen';
		$edit->itmmargen->rel_id = 'itpfac';
		$edit->itmmargen->pointer = true;

		$edit->itpond = new hiddenField('', 'pond_<#i#>');
		$edit->itpond->db_name = 'sinvpond';
		$edit->itpond->rel_id  = 'itpfac';
		$edit->itpond->pointer = true;

		$edit->itultimo = new hiddenField('', 'ultimo_<#i#>');
		$edit->itultimo->db_name = 'sinvultimo';
		$edit->itultimo->rel_id  = 'itpfac';
		$edit->itultimo->pointer = true;

		$edit->itformcal = new hiddenField('', 'formcal_<#i#>');
		$edit->itformcal->db_name = 'sinvformcal';
		$edit->itformcal->rel_id  = 'itpfac';
		$edit->itformcal->pointer = true;

		$edit->itpm = new hiddenField('', 'pm_<#i#>');
		$edit->itpm->db_name = 'sinvpm';
		$edit->itpm->rel_id  = 'itpfac';
		$edit->itpm->pointer = true;

		$edit->precat = new hiddenField('', 'precat_<#i#>');
		$edit->precat->db_name = 'precat';
		$edit->precat->rel_id  = 'itpfac';
		$edit->precat->pointer = true;
		// fin de campos para detalle

		$edit->ivat = new hiddenField('Impuesto', 'iva');
		$edit->ivat->css_class = 'inputnum';
		$edit->ivat->readonly = true;
		$edit->ivat->size = 10;

		$edit->totals = new hiddenField('Sub-Total', 'totals');
		$edit->totals->css_class = 'inputnum';
		$edit->totals->readonly = true;
		$edit->totals->size = 10;

		$edit->totalg = new hiddenField('Monto Total', 'totalg');
		$edit->totalg->css_class = 'inputnum';
		$edit->totalg->readonly = true;
		$edit->totalg->size = 10;
		
		$edit->moneda = new dropdownField('Moneda', 'moneda');
		$edit->moneda->option('USD','US dolar');
		$edit->moneda->option('VES','Bolivar');
		$edit->moneda->style='width:80px;';
		$edit->moneda->onchange='cmoneda()';

		$edit->usuario = new autoUpdateField('usuario', $this->secu->usuario(), $this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa', date('Ymd')  , date('Ymd')  );
		$edit->hora    = new autoUpdateField('hora'   , date('H:i:s'), date('H:i:s'));

		if(!empty($this->_url)) $edit->_process_uri=$this->_url; //Necesario cuando se crea desde presupuesto

		$control=$this->rapyd->uri->get_edited_id();
		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' => 'A',
				'mensaje'=> 'Registro guardado',
				'pk'     => $edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			if($this->genesal){
				$conten['form']    =& $edit;
				$conten['hoy']     = $hoy;
				$conten['fenvia']  = $fenvia;
				$conten['faplica'] = $faplica;
				$data['content']   = $this->load->view('view_pfac', $conten);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=> utf8_encode(html_entity_decode(preg_replace('/<[^>]*>/', '', $edit->error_string))),
					'pk'     =>''
				);
				echo json_encode($rt);
			}
		}
	}

	function creapfac(){
		foreach($_POST as $ind=>$val){
			$matches = array();
			$_POST['fecha'] = date('d/m/Y');

			if(preg_match('/codigoa_(?P<id>\d+)/', $ind, $matches) > 0){
				$id     = $matches['id'];
				$precio = $_POST['precio_'.$id];
				$iva    = $_POST['itiva_'.$id];
				$_POST['preca_'.$id] = round($precio*100/(100+$iva),2);
			}
		}
		//print_r($_POST);
		$this->genesal=false;
		$rt=$this->dataedit();
		echo $rt;
	}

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
				'cod_cli'    => $row->cod_cli,
				'rifci'      => $row->rifci,
				'nombre'     => rtrim($row->nombre),
				'sclitipo'   => $row->tipo,
				'direc'      => rtrim($row->direc),
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'totals'     => $row->totals,
				'iva'        => $row->iva,
				'totalg'     => $row->totalg,
				'observa'    => $row->observa." Presupuesto: ${numero}",
				'peso'       => 0,
				'vd'         => (empty($row->vd))? $this->secu->getvendedor(): $row->vd,
				'producir'   => 'N',
				'bultos'     => '',
				'mmargen'    => '',
			);

			$itsel=array('a.codigo','b.descrip AS desca','a.cana','a.precad as preca','a.imported AS tota','b.iva',
			'ROUND(b.precio1*100/(100+b.iva),2) AS precio1', 'ROUND(b.precio2*100/(100+b.iva),2) AS precio2',
			'ROUND(b.precio3*100/(100+b.iva),2) AS precio3', 'ROUND(b.precio4*100/(100+b.iva),2) AS precio4',
			'b.tipo','b.peso','b.pond AS pond','b.ultimo as ultimo','b.formcal');
			$this->db->select($itsel);
			$this->db->from('itspre AS a');
			$this->db->join('sinv AS b','b.codigo=a.codigo');
			$this->db->where('a.numero',$numero);
			$this->db->where('a.cana >','0');
			$qquery = $this->db->get();
			$i=0;

			foreach ($qquery->result() as $itrow){
				$_POST["codigoa_${i}"]   = rtrim($itrow->codigo);
				$_POST["desca_${i}"]    = rtrim($itrow->desca);
				$_POST["cana_${i}"]     = $itrow->cana;
				$_POST["preca_${i}"]    = $itrow->preca;
				$_POST["tota_${i}"]     = $itrow->tota;
				$_POST["precio1_${i}"]  = $itrow->precio1;
				$_POST["precio2_${i}"]  = $itrow->precio2;
				$_POST["precio3_${i}"]  = $itrow->precio3;
				$_POST["precio4_${i}"]  = $itrow->precio4;
				$_POST["itiva_${i}"]    = $itrow->iva;
				$_POST["sinvpeso_${i}"] = $itrow->peso;
				$_POST["sinvtipo_${i}"] = $itrow->tipo;
				$_POST["pond_${i}"]     = $itrow->pond;
				$_POST["ultimo_${i}"]   = $itrow->ultimo;
				$_POST["formcal_${i}"]  = $itrow->formcal;
				$_POST["itcosto_${i}"]  = $itrow->pond;
				$_POST["itpvp_${i}"]    = $itrow->precio1;
				$_POST["mmargen_${i}"]  = '';
				$_POST["pm_${i}"]       = '';
				$_POST["precat_${i}"]   = '';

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
			echo 'Pedido no existe';
		}
	}


	function _pre_insert($do){
		$status  = $do->get('status');
		if(empty($status)){
			$do->set('status' , 'P');
		}
		$modoiva = $this->datasis->traevalor('MODOIVA');
		$estampa = $do->get('estampa');
		$usuario = $do->get('usuario');
		$hora    = $do->get('hora');

		$fecha = $do->get('fecha');
		$vd    = $do->get('vd');

		$cod_cli  = $do->get('cod_cli');
		$dbcod_cli= $this->db->escape($cod_cli);
		$scli     = $this->datasis->damerow("SELECT rifci,nombre,CONCAT(TRIM(dire11),' ',TRIM(dire12)) direc,CONCAT(TRIM(dire21),' ',TRIM(dire22)) dire1,zona,ciudad1 AS ciudad FROM scli WHERE cliente=${dbcod_cli}");
		if(empty($scli)){
			$do->error_message_ar['pre_ins']='Cliente inexistente.';
			return false;
		}
		$do->set('rifci' ,$scli['rifci'] );
		$do->set('nombre',$scli['nombre']);
		$do->set('direc' ,$scli['direc'] );
		$do->set('dire1' ,$scli['dire1'] );
		$do->set('zona'  ,trim($scli['zona']));
		$do->set('ciudad',trim($scli['ciudad']));

		$numero  = $this->datasis->fprox_numero('npfac');
		$do->set('numero', $numero);

		$iva = $totals = $tpeso = 0;
		$cana = $do->count_rel('itpfac');
		for($i = 0;$i < $cana;$i++){
			$itcodigo= $do->get_rel('itpfac', 'codigoa' ,$i);
			$itcana  = floatval($do->get_rel('itpfac', 'cana' ,$i));
			$itpreca = floatval($do->get_rel('itpfac', 'preca',$i));
			$itiva   = floatval($do->get_rel('itpfac', 'iva'  ,$i));

			$rowval = $this->datasis->damerow('SELECT pond, base1,precio4,peso,descrip FROM sinv WHERE codigo='.$this->db->escape($itcodigo));
			if(!empty($rowval)){
				$do->set_rel('itpfac','desca',$rowval['descrip'] ,$i);
				$tpeso +=  $rowval['peso'] * $itcana;
			}

			$ittota  = $itpreca * $itcana;
			$do->set_rel('itpfac','tota'    ,$ittota ,$i);
			$do->set_rel('itpfac','fecha'   ,$fecha  ,$i);
			$do->set_rel('itpfac','vendedor',$vd     ,$i);
			$do->set_rel('itpfac','usuario' ,$usuario,$i);
			$do->set_rel('itpfac','estampa' ,$estampa,$i);
			$do->set_rel('itpfac','hora'    ,$hora   ,$i);

			$iva    += $ittota * ($itiva / 100);
			$totals += $ittota;

			if($modoiva=='N'){
				$mostrado= $itpreca;
			}else{
				$mostrado= round($itpreca*(100+$itiva)/100,2);
			}

			$do->set_rel('itpfac', 'mostrado', $mostrado, $i);
		}
		$totalg = $totals + $iva;

		$transac = $this->datasis->fprox_numero('ntransa');
		$do->set('transac', $transac);

		$do->set('peso'   , $tpeso);
		$do->set('totals' , $totals);
		$do->set('totalg' , $totalg );
		$do->set('iva'    , $iva);
		return true;
	}

	function _pre_update($do){
		$error='';
		$status  = $do->get('status');
		if($status!='P' && $status!='A'){
			$do->error_message_ar['pre_upd']='El pedido debe estar tener estatus P o A para ser modificado ('.$status.')';
			return false;
		}

		if($status == 'A'){
			$do->set('status' , 'P');
		}

		$modoiva = $this->datasis->traevalor('MODOIVA');
		$codigo = $do->get('numero');
		$fecha  = $do->get('fecha');
		$vd     = $do->get('vd');
		$fenvia = $do->get('fenvia');
		$faplica= $do->get('faplica');
		$estampa= $do->get('estampa');
		$usuario= $do->get('usuario');
		$hora   = $do->get('hora');

		$iva = $totals = 0;
		$cana = $do->count_rel('itpfac');
		for($i = 0;$i < $cana;$i++){
			$codigoa = trim($do->get_rel('itpfac', 'codigoa', $i));

			if(empty($codigoa)){
				$do->rel_rm('itpfac',$i);
				continue;
			}

			$rowval = $this->datasis->damerow('SELECT pond, base1,precio4,peso,descrip FROM sinv WHERE codigo='.$this->db->escape($codigoa));
			if(!empty($rowval)){
				$do->set_rel('itpfac','desca',$rowval['descrip'] ,$i);
			}else{
				$do->rel_rm('itpfac',$i);
				continue;
			}

			$itcana  = $do->get_rel('itpfac', 'cana'   , $i);
			$itpreca = $do->get_rel('itpfac', 'preca'  , $i);
			$itiva   = $do->get_rel('itpfac', 'iva'    , $i);

			if(($faplica < $fenvia)){
				$itdxapli = $do->get_rel('itpfac', 'dxapli', $i);
				$itprecat = $this->input->post("precat_$i");
				if(!$itdxapli) $itdxapli=' ';

				$itpreca  = $this->cal_dxapli($itprecat,$itdxapli);
				if(1*$itpreca>0){
					$do->set_rel('itpfac', 'preca'  , $itpreca, $i);
					$do->set('faplica',date('Y-m-d'));
				}else{
					$error.="Error. El descuento por aplicar es incorrecto para el codigo ${codigoa}</br>";
				}
			}

			$ittota  = $itpreca * $itcana;
			$do->set_rel('itpfac', 'tota'    ,$ittota ,$i);
			$do->set_rel('itpfac', 'fecha'   ,$fecha  ,$i);
			$do->set_rel('itpfac', 'vendedor',$vd     ,$i);
			$do->set_rel('itpfac','usuario'  ,$usuario,$i);
			$do->set_rel('itpfac','estampa'  ,$estampa,$i);
			$do->set_rel('itpfac','hora'     ,$hora   ,$i);

			$iva    += $ittota*$itiva/100;
			$totals += $ittota;

			if($modoiva=='N'){
				$mostrado= $itpreca;
			}else{
				$mostrado= round($itpreca*(100+$itiva)/100,2);
			}
			$do->set_rel('itpfac', 'mostrado', $mostrado, $i);

			//$do->set_rel('itpfac', 'mostrado', $iva + $ittota, $i);
		}
		$totalg = $totals + $iva;

		$do->set('totals' , $totals);
		$do->set('totalg' , $totalg);
		$do->set('iva'    , $iva);

		$dbnuma=$this->db->escape($codigo);
		$mSQL  ="UPDATE itpfac AS c JOIN sinv   AS d ON d.codigo=c.codigoa
			SET d.exdes=IF(d.exdes IS NULL OR c.cana>=d.exdes OR d.exdes<0, 0, d.exdes-c.cana)
			WHERE c.numa = ${dbnuma}";

		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'pfac'); }

		if(!empty($error)){
			$do->error_message_ar['pre_ins']=$error;
			$do->error_message_ar['pre_upd']=$error;
			return false;
		}
		return true;
	}

	function chcodigoa($codigo){
		$puede = $this->datasis->puede_proteo('pfacinactivo');

		$ww = ($puede)? '':' AND activo=\'S\'';
		$cana=intval($this->datasis->dameval('SELECT COUNT(*) AS val FROM sinv WHERE codigo='.$this->db->escape($codigo).$ww));
		if(empty($cana) || $cana==0){
			$err = 'El campo %s ('.$codigo.') contiene un producto inutilizable';
			if(!$puede){
				$err .= ' o inactivo';
			}
			$this->validation->set_message('chcodigoa', $err);
			return false;
		}
		return true;
	}

	function _post_insert($do){
		$id		 = $do->get('id');
		$numero	 = $do->get('numero');
		$cod_cli = $do->get('cod_cli');
		$vd      = $do->get('vd');
		$totalg  = $do->get('totalg');
		$status  = $do->get('status');
		$observa = $do->get('observa');
		$dbnumero= $this->db->escape($do->get('numero'));

		$totalcana = 0;
		$cana = $do->count_rel('itpfac');
		for($i = 0;$i < $cana;$i++){
			$itcodigo= $do->get_rel('itpfac', 'codigoa',$i);
			$itcana  = floatval($do->get_rel('itpfac','cana',$i));
			$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes<0,${itcana},exdes+${itcana}) WHERE codigo=".$this->db->escape($itcodigo);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'pfac'); }
			$totalcana += $itcana;
		}
		
		if($status=='P' || $status=='A'){
			$cerix = $this->datasis->traevalor('CERIXDOLAR','(S/N)Mostrar en Cerix precio dolarizados');
			if((strpos($observa, 'Cerix') !== false)){
				if($cerix=='S'){
					$mSQL = "UPDATE pfac SET moneda='USD' WHERE numero=${dbnumero}";
				}else{
					$mSQL = "UPDATE pfac SET moneda='VES' WHERE numero=${dbnumero}";
				}
				$this->db->query($mSQL);
			}
			
			###################################################
			### PARA EL CAFE 								###
			### E- ENTREGADO, GENERA UNA FC AUTOMATICAMENTE ###
			### P- PENDIENTE, EL USUARIO DECIDE 			###
			### G- GRUPO, GENERA UNA N.E. AUTOMATICAMENTE	### 
			###################################################
			
			#Variables
			$cafe		= $this->datasis->traevalor('CERIXCAFE','(S/N)Activa mecanismo para el cafe');
			$dolar		= $this->datasis->tasadolar();
			$rowsnte	= [];
			$itsnte		= [];
			$rowsfac	= [];
			$itsfac 	= [];
			$renglones	= 0;
			$totcana	= 0;
			$rowsmov	= [];
			$diff		= 0;
			
			if($cafe == 'S'){
				$ref = substr($observa, 0, 2);
				
				if($ref == 'E-'){
					#Query para emcabezado de sfac
					$sel = array('a.numero','a.fecha','a.vd','a.cod_cli','b.almacen','a.nombre','a.direc','a.observa',
					'a.numero','a.peso','a.estampa','a.hora','a.usuario','a.hora','a.moneda','c.rifci','a.dire1','c.zona',
					"IF(a.moneda='USD',a.totals*$dolar,a.totals) AS totals",
					"IF(a.moneda='USD',a.iva*$dolar,a.iva) AS iva",
					"IF(a.moneda='USD',a.totalg*$dolar,a.totalg) AS totalg",
					"IF(a.moneda='USD',a.totals,a.totals/$dolar) AS totalsd",
					"IF(a.moneda='USD',a.iva,a.iva/$dolar) AS ivad",
					"IF(a.moneda='USD',a.totalg,a.totalg/$dolar) AS totalgd");
					$this->db->select($sel);
					$this->db->from('pfac AS a');
					$this->db->join('vend AS b','a.vd=b.vendedor');
					$this->db->join('scli AS c','a.cod_cli=c.cliente');
					$this->db->where('numero',$numero);
					$query = $this->db->get();
					
					if($query->num_rows() > 0){
						$row = $query->row_array();
						$rowsfac['fecha']		= trim($row['fecha']);
						$rowsfac['vende']		= trim($row['vd']);
						$rowsfac['pedido']		= trim($row['numero']);
						$rowsfac['cod_cli']		= trim($row['cod_cli']);
						$rowsfac['almacen']		= trim($row['almacen']);
						$rowsfac['nombre']		= trim($row['nombre']);
						$rowsfac['rifci']		= trim($row['rifci']);
						$rowsfac['dir_cli']		= trim($row['direc']);
						$rowsfac['dir_cl2']		= trim($row['dire1']);
						$rowsfac['observa']		= trim($row['observa']);
						$rowsfac['orden']		= trim($row['numero']);
						$rowsfac['stotal']		= floatval($row['totals']);
						$rowsfac['impuesto']	= floatval($row['iva']);
						$rowsfac['gtotal']		= floatval($row['totalg']);
						$rowsfac['stotald']		= floatval($row['totalsd']);
						$rowsfac['impuestod']	= floatval($row['ivad']);
						$rowsfac['gtotald']		= floatval($row['totalgd']);
						$rowsfac['peso']		= floatval($row['peso']);
						$rowsfac['estampa']		= trim($row['estampa']);
						$rowsfac['hora']		= trim($row['hora']);
						$rowsfac['usuario']		= trim($row['usuario']);
						$rowsfac['moneda']		= trim($row['moneda']);
						$rowsfac['zona']		= trim($row['zona']);
						
						if($row['iva'] == 0){
							#Todo exento
							$rowsfac['exento']	= floatval($row['totals']);
							$rowsfac['tasa']	= 0;
							$rowsfac['montasa']	= 0;
							
							$rowsfac['exentod']	= floatval($row['totalsd']);
							$rowsfac['tasad']	= 0;
							$rowsfac['montasad']= 0;
						}else{
							#calcula IVA
							$iva = floatval(round($row['totals']*0.16,2));
							
							#Revisa si hay exento
							$resta	= floatval(round($row['totalg']-$row['totals'],2));
							$diff	= floatval(round($iva-$resta,2));
							
							if($diff > 2){
								#Hay exento
								$rowsfac['exento']	= $diff;
								$rowsfac['tasa']	= floatval($row['iva']);
								$rowsfac['montasa']	= floatval(round($row['totalg']-($diff)-$row['iva'],2));
								
								$rowsfac['exentod']	= floatval(round($diff/$dolar,2));
								$rowsfac['tasad']	= floatval($row['ivad']);
								$rowsfac['montasad']= floatval(round($row['totalgd']-($diff/$dolar)-$row['ivad'],2));
							}else{
								#No hay exento
								$rowsfac['exento']  = 0;
								$rowsfac['tasa']	= floatval($row['iva']);
								$rowsfac['montasa']	= floatval($row['totals']);
								
								$rowsfac['exentod']	= 0;
								$rowsfac['tasad']	= floatval($row['ivad']);
								$rowsfac['montasad']= floatval($row['totalsd']);
							}
						}
					}
					
					#Query para items de sfac
					$sel = array('a.codigoa','a.desca','a.cana','b.ultimo',
					'b.standard','b.pond','b.pondd','b.ultimod','b.precio4','b.preciod4',
					"IF(c.moneda='USD',a.preca*$dolar,a.preca) AS preca",
					"IF(c.moneda='USD',a.tota*$dolar,a.tota) AS tota",
					"IF(c.moneda='USD',a.iva*$dolar,a.iva) AS iva",
					"IF(c.moneda='USD',a.mostrado*$dolar,a.mostrado) AS mostrado",
					"IF(c.moneda='USD',a.preca,a.preca/$dolar) AS precad",
					"IF(c.moneda='USD',a.tota,a.tota/$dolar) AS totad",
					"IF(c.moneda='USD',a.mostrado,a.mostrado/$dolar) AS mostradod");
					$this->db->select($sel);
					$this->db->from('itpfac AS a');
					$this->db->join('sinv AS b','a.codigoa=b.codigo');
					$this->db->join('pfac AS c','a.numa=c.numero');
					$this->db->where('numa',$numero);
					$query = $this->db->get();
		
					if($query->num_rows() > 0){
						foreach($query->result() as $row){
							$itsfac['codigo'][]		= trim($row->codigoa);
							$itsfac['desca'][]		= trim($row->desca);
							$itsfac['cana'][]		= floatval($row->cana);
							$itsfac['precio'][]		= floatval($row->preca);
							$itsfac['importe'][]	= floatval($row->tota);
							$itsfac['iva'][]		= floatval($row->iva);
							$itsfac['mostrado'][]	= floatval($row->mostrado);
							$itsfac['dolar'][]		= $dolar;
							$itsfac['ultimo'][]		= floatval($row->ultimo);
							$itsfac['standard'][]	= floatval($row->standard);
							$itsfac['pond'][]		= floatval($row->pond);
							$itsfac['preciod'][]	= floatval($row->precad);
							$itsfac['imported'][]	= floatval($row->totad);
							$itsfac['mostradod'][]	= floatval($row->mostradod);
							$itsfac['pondd'][]		= floatval($row->pondd);
							$itsfac['ultimod'][]	= floatval($row->ultimod);
							$itsfac['dolarcambio'][]= $dolar;
							$itsfac['costo'][]		= floatval($row->pond);
							$itsfac['precio4'][]	= floatval($row->precio4);
							$itsfac['preciod4'][]	= floatval($row->preciod4);
							$itsfac['costod'][]		= floatval($row->pondd);
							
							$totcana = floatval($totcana+$row->cana);
						}
						
						$renglones = $query->num_rows();
					}
					
					//Procede a llenar sfac e sitems
					if(!empty($rowsfac) && !empty($itsfac)){
						$nnumero  = $this->datasis->fprox_numero('nsfac');
						$ntransac = $this->datasis->fprox_numero('ntransa');
						
						//Llena sfac
						$datasfac = [
							'tipo_doc'		=> 'F',
							'numero'		=> $nnumero,
							'fecha'			=> $rowsfac['fecha'],
							'vence'			=> $rowsfac['fecha'],
							'vd'			=> $rowsfac['vende'],
							'cod_cli'		=> $rowsfac['cod_cli'],
							'rifci'			=> $rowsfac['rifci'],
							'nombre'		=> $rowsfac['nombre'],
							'direc'			=> $rowsfac['dir_cli'],
							'dire1'			=> $rowsfac['dir_cl2'],
							'orden'			=> $rowsfac['pedido'],
							'referen'		=> 'C',
							'iva'			=> $rowsfac['impuesto'],
							'inicial'		=> 0,
							'totals'		=> $rowsfac['stotal'],
							'totalg'		=> $rowsfac['gtotal'],
							'observa'		=> 'Diff: '.$diff,
							'almacen'		=> $rowsfac['almacen'],
							'peso'			=> $rowsfac['peso'],
							'estampa'		=> $rowsfac['estampa'],
							'usuario'		=> $rowsfac['usuario'],
							'hora'			=> $rowsfac['hora'],
							'transac'		=> $ntransac,
							'zona'			=> $rowsfac['zona'],
							'sepago'		=> 'N',
							'comical'		=> 0,
							'exento'		=> $rowsfac['exento'],
							'tasa'			=> $rowsfac['tasa'],
							'reducida'		=> 0,
							'sobretasa'		=> 0,
							'montasa'		=> $rowsfac['montasa'],
							'monredu'		=> 0,
							'monadic'		=> 0,
							'reiva'			=> 0,
							'vexenta'		=> 'N',
							'maestra'		=> $nnumero,
							'comiadi'		=> 0,
							'upago'			=> 0,
							'manual'		=> 'N',
							'reparto'		=> 0,
							'embalada'		=> 'N',
							'rcobro'		=> 0,
							'descuento'		=> 0,
							'descu1'		=> 0,
							'descu2'		=> 0,
							'descu3'		=> 0,
							'reduiva'		=> 0,
							'rebamonto'		=> 0,
							'pagacon'		=> 0,
							'basecomi'		=> $rowsfac['gtotal'],
							'bultos'		=> 0,
							'entregable'	=> 'S',
							'prepara'		=> 'N',
							'imprepa'		=> 'N',
							'renglones'		=> floatval($renglones),
							'totalcana'		=> $totcana,
							'unidades'		=> $totcana,
							'fprevisada'	=> 'N',
							'envmail'		=> 'N',
							'tipofac'		=> 'I',
							'ivad'			=> $rowsfac['impuestod'],
							'iniciald'		=> 0,
							'totalsd'		=> $rowsfac['stotald'],
							'totalgd'		=> $rowsfac['gtotald'],
							'comicald'		=> 0,
							'exentod'		=> $rowsfac['exentod'],
							'tasad'			=> $rowsfac['tasad'],
							'reducidad'		=> 0,
							'sobretasad'	=> 0,
							'montasad'		=> $rowsfac['montasad'],
							'monredud'		=> 0,
							'monadicd'		=> 0,
							'reivad'		=> 0,
							'comiadid'		=> 0,
							'pagacond'		=> 0,
							'basecomid'		=> $rowsfac['gtotald'],
							'dolarcambio'	=> $dolar,
							'dolar'			=> 0,
							'redumonto'		=> 0,
							'aumento'		=> 0,
							'descpagodivi'	=> 'N',
							'percepcion'	=> 0,
							'igtf'			=> 0
						];
						
						$this->db->insert('sfac', $datasfac);
						
						//Llena sitems
						$num_elementos = count($itsfac['codigo']);
						for ($i = 0; $i < $num_elementos; $i++) {
							$dataitsfac = [
								'tipoa'			=> 'F',
								'numa'			=> $nnumero,
								'codigoa'		=> $itsfac['codigo'][$i],
								'desca'			=> $itsfac['desca'][$i],
								'cana'			=> $itsfac['cana'][$i],
								'preca'			=> $itsfac['precio'][$i],
								'tota'			=> $itsfac['importe'][$i],
								'iva'			=> $itsfac['iva'][$i],
								'fecha'			=> $rowsfac['fecha'],
								'vendedor'		=> $rowsfac['vende'],
								'costo'			=> $itsfac['costo'][$i],
								'ultimo'		=> $itsfac['ultimo'][$i],
								'pvp'			=> $itsfac['costo'][$i],
								'mostrado'		=> 0,
								'estampa'		=> $rowsfac['estampa'],
								'usuario'		=> $rowsfac['usuario'],
								'hora'			=> $rowsfac['hora'],
								'transac'		=> $ntransac,
								'despacha'		=> 'N',
								'precio4'		=> $itsfac['precio4'][$i],
								'descu'			=> 0,
								'lote'			=> 0,
								'bonifica'		=> 0,
								'comanda'		=> 0,
								'precad'		=> $itsfac['preciod'][$i],
								'totad'			=> $itsfac['imported'][$i],
								'costod'		=> $itsfac['costod'][$i],
								'ultimod'		=> $itsfac['ultimod'][$i],
								'pvpd'			=> $itsfac['costod'][$i],
								'mostradod'		=> 0,
								'precio4d'		=> $itsfac['preciod4'][$i],
								'dolarcambio'	=> $dolar,
							];
							
							$this->db->insert('sitems', $dataitsfac);
						}
						
						#Query para crear smov
						$sel = array('cod_cli','nombre','direc','dire1','numero','fecha','totalg','vence','observa','usuario',
						'estampa','hora','transac','vd','montasa','tasa','exento','dolarcambio','totalgd','ivad','montasad',
						'tasad','exentod','iva');
						$this->db->select($sel);
						$this->db->from('sfac');
						$this->db->where('numero',$nnumero);
						$this->db->where('tipo_doc', 'F');
						$query = $this->db->get();
		
						if($query->num_rows() > 0){
							$row = $query->row_array();
							$rowsmov['cod_cli']		= trim($row['cod_cli']);
							$rowsmov['nombre']		= trim($row['nombre']);
							$rowsmov['dire1']		= trim($row['direc']);
							$rowsmov['dire2']		= trim($row['dire1']);
							$rowsmov['tipo_doc']	= 'FC';
							$rowsmov['numero']		= trim($row['numero']);
							$rowsmov['fecha']		= trim($row['fecha']);
							$rowsmov['monto']		= floatval($row['totalg']);
							$rowsmov['impuesto']	= floatval($row['iva']);
							$rowsmov['abonos']		= 0;
							$rowsmov['vence']		= trim($row['vence']);
							$rowsmov['observa1']	= trim($row['observa']);
							$rowsmov['usuario']		= trim($row['usuario']);
							$rowsmov['estampa']		= trim($row['estampa']);
							$rowsmov['hora']		= trim($row['hora']);
							$rowsmov['transac']		= trim($row['transac']);
							$rowsmov['reteiva']		= 0;
							$rowsmov['vendedor']	= trim($row['vd']);
							$rowsmov['montasa']		= floatval($row['montasa']);
							$rowsmov['monredu']		= 0;
							$rowsmov['monadic']		= 0;
							$rowsmov['tasa']		= floatval($row['tasa']);
							$rowsmov['reducida']	= 0;
							$rowsmov['sobretasa']	= 0;
							$rowsmov['exento']		= floatval($row['exento']);
							$rowsmov['reduiva']		= 0;
							$rowsmov['rebamonto']	= 0;
							$rowsmov['moneref']		= 'VES';
							$rowsmov['dolar']		= 0;
							$rowsmov['dolarcambio']	= floatval($row['dolarcambio']);
							$rowsmov['montod']		= floatval($row['totalgd']);
							$rowsmov['impuestod']	= floatval($row['ivad']);
							$rowsmov['abonosd']		= 0;
							$rowsmov['reteivad']	= 0;
							$rowsmov['montasad']	= floatval($row['montasad']);
							$rowsmov['monredud']	= 0;
							$rowsmov['monadicd']	= 0;
							$rowsmov['tasad']		= floatval($row['tasad']);
							$rowsmov['reducidad']	= 0;
							$rowsmov['sobretasad']	= 0;
							$rowsmov['exentod']		= floatval($row['exentod']);
							$rowsmov['rebamontod']	= 0;
							$rowsmov['preabonod']	= 0;
							$rowsmov['mascara']		= 'VES';
							$rowsmov['preabono']	= 0;
							$rowsmov['reparto']		= 0;
							$rowsmov['montobs']		= 0;
							$rowsmov['igtfp']		= 0;
							$rowsmov['montoprv']	= 0;
							$rowsmov['dolarcambio2']= 0;
						}
						
						if(!empty($rowsmov)){
							#Llena smov
							$datasmov = [
								'cod_cli'		=> $rowsmov['cod_cli'],
								'nombre'		=> $rowsmov['nombre'],
								'dire1'			=> $rowsmov['dire1'],
								'dire2'			=> $rowsmov['dire2'],
								'tipo_doc'		=> $rowsmov['tipo_doc'],
								'numero'		=> $rowsmov['numero'],
								'fecha'			=> $rowsmov['fecha'],
								'monto'			=> $rowsmov['monto'],
								'impuesto'		=> $rowsmov['impuesto'],
								'abonos'		=> $rowsmov['abonos'],
								'vence'			=> $rowsmov['vence'],
								'tipo_ref'		=> '',
								'observa1'		=> $rowsmov['observa1'],
								'usuario'		=> $rowsmov['usuario'],
								'estampa'		=> $rowsmov['estampa'],
								'hora'			=> $rowsmov['hora'],
								'transac'		=> $rowsmov['transac'],
								'reteiva'		=> $rowsmov['reteiva'],
								'vendedor'		=> $rowsmov['vendedor'],
								'montasa'		=> $rowsmov['montasa'],
								'monredu'		=> $rowsmov['monredu'],
								'monadic'		=> $rowsmov['monadic'],
								'tasa'			=> $rowsmov['tasa'],
								'reducida'		=> $rowsmov['reducida'],
								'sobretasa'		=> $rowsmov['sobretasa'],
								'exento'		=> $rowsmov['exento'],
								'reduiva'		=> $rowsmov['reduiva'],
								'rebamonto'		=> $rowsmov['rebamonto'],
								'moneref'		=> $rowsmov['moneref'],
								'dolar'			=> $rowsmov['dolar'],
								'dolarcambio'	=> $rowsmov['dolarcambio'],
								'montod'		=> $rowsmov['montod'],
								'impuestod'		=> $rowsmov['impuestod'],
								'abonosd'		=> $rowsmov['abonosd'],
								'reteivad'		=> $rowsmov['reteivad'],
								'montasad'		=> $rowsmov['montasad'],
								'monredud'		=> $rowsmov['monredud'],
								'monadicd'		=> $rowsmov['monadicd'],
								'tasad'			=> $rowsmov['tasad'],
								'reducidad'		=> $rowsmov['reducidad'],
								'sobretasad'	=> $rowsmov['sobretasad'],
								'exentod'		=> $rowsmov['exentod'],
								'rebamontod'	=> $rowsmov['rebamontod'],
								'preabonod'		=> $rowsmov['preabonod'],
								'mascara'		=> $rowsmov['mascara'],
								'preabono'		=> $rowsmov['preabono'],
								'reparto'		=> $rowsmov['reparto'],
								'montobs'		=> $rowsmov['montobs'],
								'igtfp'			=> $rowsmov['igtfp'],
								'montoprv'		=> $rowsmov['montoprv'],
								'dolarcambio2'	=> $rowsmov['dolarcambio2']
							];
							
							$this->db->insert('smov', $datasmov);
						}
						
						#Asigna Nro de FC al pedido y lo cierra
						$this->db->set('status', 'C');
						$this->db->set('factura', $nnumero);
						$this->db->where('numero', $numero);
						$this->db->where('status', 'A');
						$this->db->or_where('status', 'P');
						$this->db->update('pfac');
					}
				}elseif($ref == 'P-'){
					
				}elseif($ref === 'G-'){
					#Query para emcabezado de snte
					$sel = array('a.numero','a.fecha','a.vd','a.cod_cli','b.almacen','a.nombre','a.direc','a.observa',
					'a.numero','a.peso','a.estampa','a.hora','a.usuario','a.hora','a.moneda',
					"IF(a.moneda='USD',a.totals*$dolar,a.totals) AS totals",
					"IF(a.moneda='USD',a.iva*$dolar,a.iva) AS iva",
					"IF(a.moneda='USD',a.totalg*$dolar,a.totalg) AS totalg",
					"IF(a.moneda='USD',a.totals,a.totals/$dolar) AS totalsd",
					"IF(a.moneda='USD',a.iva,a.iva/$dolar) AS ivad",
					"IF(a.moneda='USD',a.totalg,a.totalg/$dolar) AS totalgd");
					$this->db->select($sel);
					$this->db->from('pfac AS a');
					$this->db->join('vend AS b','a.vd=b.vendedor');
					$this->db->where('numero',$numero);
					$query = $this->db->get();
		
					if($query->num_rows() > 0){
						$row = $query->row_array();
						$rowsnte['fecha']		= trim($row['fecha']);
						$rowsnte['vende']		= trim($row['vd']);
						$rowsnte['pedido']		= trim($row['numero']);
						$rowsnte['cod_cli']		= trim($row['cod_cli']);
						$rowsnte['almacen']		= trim($row['almacen']);
						$rowsnte['nombre']		= trim($row['nombre']);
						$rowsnte['dir_cli']		= trim($row['direc']);
						$rowsnte['observa']		= trim($row['observa']);
						$rowsnte['orden']		= trim($row['numero']);
						$rowsnte['stotal']		= floatval($row['totals']);
						$rowsnte['impuesto']	= floatval($row['iva']);
						$rowsnte['gtotal']		= floatval($row['totalg']);
						$rowsnte['peso']		= floatval($row['peso']);
						$rowsnte['estampa']		= trim($row['estampa']);
						$rowsnte['hora']		= trim($row['hora']);
						$rowsnte['usuario']		= trim($row['usuario']);
						$rowsnte['stotald']		= floatval($row['totalsd']);
						$rowsnte['impuestod']	= floatval($row['ivad']);
						$rowsnte['gtotald']		= floatval($row['totalgd']);
						$rowsnte['moneda']		= trim($row['moneda']);
					}
					
					#Query para items de snte
					$sel = array('a.codigoa','a.desca','a.cana','b.ultimo',
					'b.standard','b.pond','b.pondd','b.ultimod',
					"IF(c.moneda='USD',a.preca*$dolar,a.preca) AS preca",
					"IF(c.moneda='USD',a.tota*$dolar,a.tota) AS tota",
					"IF(c.moneda='USD',a.iva*$dolar,a.iva) AS iva",
					"IF(c.moneda='USD',a.mostrado*$dolar,a.mostrado) AS mostrado",
					"IF(c.moneda='USD',a.preca,a.preca/$dolar) AS precad",
					"IF(c.moneda='USD',a.tota,a.tota/$dolar) AS totad",
					"IF(c.moneda='USD',a.mostrado,a.mostrado/$dolar) AS mostradod");
					$this->db->select($sel);
					$this->db->from('itpfac AS a');
					$this->db->join('sinv AS b','a.codigoa=b.codigo');
					$this->db->join('pfac AS c','a.numa=c.numero');
					$this->db->where('numa',$numero);
					$query = $this->db->get();
		
					if($query->num_rows() > 0){
						foreach($query->result() as $row){
							$itsnte['codigo'][]		= trim($row->codigoa);
							$itsnte['desca'][]		= trim($row->desca);
							$itsnte['cana'][]		= floatval($row->cana);
							$itsnte['precio'][]		= floatval($row->preca);
							$itsnte['importe'][]	= floatval($row->tota);
							$itsnte['iva'][]		= floatval($row->iva);
							$itsnte['mostrado'][]	= floatval($row->mostrado);
							$itsnte['dolar'][]		= $dolar;
							$itsnte['ultimo'][]		= floatval($row->ultimo);
							$itsnte['standard'][]	= floatval($row->standard);
							$itsnte['pond'][]		= floatval($row->pond);
							$itsnte['preciod'][]	= floatval($row->precad);
							$itsnte['imported'][]	= floatval($row->totad);
							$itsnte['mostradod'][]	= floatval($row->mostradod);
							$itsnte['pondd'][]		= floatval($row->pondd);
							$itsnte['ultimod'][]	= floatval($row->ultimod);
							$itsnte['dolarcambio'][]= $dolar;
						}
					}
					
					//Procede a llenar snte e itsnte
					if(!empty($rowsnte) && !empty($itsnte)){
						$nnumero  = $this->datasis->fprox_numero('nsnte');
						$ntransac = $this->datasis->fprox_numero('ntransa');
						
						//Llena snte
						$datasnte = [
							'numero'		=> $nnumero,
							'fecha'			=> $rowsnte['fecha'],
							'vende'			=> $rowsnte['vende'],
							'pedido'		=> $rowsnte['pedido'],
							'cod_cli'		=> $rowsnte['cod_cli'],
							'almacen'		=> $rowsnte['almacen'],
							'nombre'		=> $rowsnte['nombre'],
							'dir_cli'		=> $rowsnte['dir_cli'],
							'observa'		=> $rowsnte['observa'],
							'stotal'		=> $rowsnte['stotal'],
							'impuesto'		=> $rowsnte['impuesto'],
							'gtotal'		=> $rowsnte['gtotal'],
							'tipo'			=> 'E',
							'peso'			=> $rowsnte['peso'],
							'estampa'		=> $rowsnte['estampa'],
							'usuario'		=> $rowsnte['usuario'],
							'hora'			=> $rowsnte['hora'],
							'transac'		=> $ntransac,
							'stotald'		=> $rowsnte['stotald'],
							'impuestod'		=> $rowsnte['impuestod'],
							'gtotald'		=> $rowsnte['gtotald'],
							'dolarcambio'	=> $dolar,
							'mascara'		=> 'VES',
							'moneda'		=> $rowsnte['moneda'],
							'cxc'			=> 'N',
							'vence'			=> $rowsnte['fecha'],
							'movido'		=> 'N'
						];
						
						$this->db->insert('snte', $datasnte);
						
						//Llena itsnte
						$num_elementos = count($itsnte['codigo']);
						for ($i = 0; $i < $num_elementos; $i++) {
							$dataitsnte = [
								'numero'		=> $nnumero,
								'codigo'		=> $itsnte['codigo'][$i],
								'desca'			=> $itsnte['desca'][$i],
								'cana'			=> $itsnte['cana'][$i],
								'precio'		=> $itsnte['precio'][$i],
								'importe'		=> $itsnte['importe'][$i],
								'iva'			=> $itsnte['iva'][$i],
								'mostrado'		=> $itsnte['mostrado'][$i],
								'preciod'		=> $itsnte['preciod'][$i],
								'imported'		=> $itsnte['imported'][$i],
								'mostradod'		=> $itsnte['mostradod'][$i],
								'pondd'			=> $itsnte['pondd'][$i],
								'ultimod'		=> $itsnte['ultimod'][$i],
								'dolarcambio'	=> $dolar,
								'transac'		=> $ntransac,
								'mascara'		=> 'VES',
								'pond'			=> $itsnte['pond'][$i],
								'ultimo'		=> $itsnte['ultimo'][$i],
								'standard'		=> $itsnte['standard'][$i],
								'dolar'			=> $dolar
							];
							
							$this->db->insert('itsnte', $dataitsnte);
						}
							
						#Cierra el pedido
						$this->db->set('status', 'C');
						$this->db->set('snte', $nnumero);
						$this->db->where('numero', $numero);
						$this->db->where('status', 'A');
						$this->db->or_where('status', 'P');
						$this->db->update('pfac');
					}
				}else{
					
				}
				
				//$this->db->set('observ1', $ref);
				//$this->db->where('id', $id);
				//$this->db->update('pfac');
			}
			#FIN PARA EL CAFE
		}

		$codigo = $do->get('numero');
		$this->insert_numero=$codigo;
		logusu('pfac', "Pedido ${codigo} CREADO, Cliente: ${cod_cli}, Vend: ${vd}, TotalG: ${totalg}, Renglones: ${cana}, Articulos: ${totalcana}");
	}

	function codesta(){
		$codigo  = trim($this->input->post('mCOD'));
		$orden   = $this->input->post('orden');
		$dbcodigo= $this->db->escape($codigo);

		$rowval  = $this->datasis->damerow("SELECT activo, id, fracci, clase, pfecha1 FROM sinv WHERE codigo=${dbcodigo}");
		if(empty($rowval)) return false;
		$id     = $rowval['id'];
		$activo = $rowval['activo'];
		$fracci = floatval($rowval['fracci']);
		$clase  = trim($rowval['clase']);
		$fcompra= dbdate_to_human($rowval['pfecha1']);

		$prom = 0;
		if($this->db->table_exists('scststatis')){
			$meses   = 6;
			$mktimh  = mktime(0, 0, 0, date('n')-1);
			$mktimd  = mktime(0, 0, 0, date('n')-($meses));
			$mddesde = date('Ym',$mktimd);
			$mdhasta = date('Ym',$mktimh);

			$mSQL="SELECT
				AVG(vendido) AS prom
			FROM scststatis
			WHERE id_sinv=${id} AND (comprado>0 OR existen>0) AND mes BETWEEN ${mddesde} AND ${mdhasta}";
			$prom = floatval($this->datasis->dameval($mSQL));
		}else{
			$prom = 0;
		}

		//$existen = floatval($this->datasis->dameval("SELECT SUM(existen) AS cana FROM itsinv WHERE codigo=${dbcodigo}"));
		if(!empty($orden)){
			$actual = floatval($this->datasis->dameval("SELECT SUM(IF(b.cana-b.entregado>0,b.cana-b.entregado,0)) saldo FROM pfac AS a JOIN itpfac AS b ON a.numero=b.numa WHERE a.status<>'C' AND b.codigoa=${dbcodigo} AND a.numero=".$this->db->escape($orden)));
		}else{
			$actual = 0;
		}
		$pedido = floatval($this->datasis->dameval("SELECT SUM(IF(b.cana-b.entregado>0,b.cana-b.entregado,0)) saldo FROM pfac AS a JOIN itpfac AS b ON a.numero=b.numa WHERE a.status<>'C' AND b.codigoa=${dbcodigo}"));
		$prefac = floatval($this->datasis->dameval("SELECT SUM(IF(tipoa='F',1,-1)*cana) AS cana FROM sitems WHERE fecha=CURDATE() AND codigoa=${dbcodigo} AND MID(numa,1,1)='_'"));
		$sprefac= snformat($prefac);
		//Toma lo que esta en prefactura
		$pedido = $pedido+$prefac;

		$salida = '';

		$total = 0;
		$mSQL  = "SELECT a.alma, a.existen FROM itsinv a JOIN caub b ON a.alma=b.ubica WHERE b.tipo='S' AND a.existen <> 0 AND codigo=${dbcodigo}";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= "
			<table id='texiste' style='border-collapse:collapse;padding:0px;width:100%;' >
				<thead style='background:#CFCFCF;border-bottom: 1px solid black;'>
				<tr>
					<th>Almac&eacute;n</th>
					<th>Existencia</th>
				</tr>
				</thead>
				<tbody>";
			foreach($query->result() as $row){
				$cana = floatval($row->existen);

				$total += $cana;
				$salida .= "\t<tr style='background:#EFEFEF;'>\n";
				$salida .= "<td align='center'>".$row->alma."</td>\n";
				$salida .= "<td align='right' >".snformat($row->existen)."</td>\n";
				$salida .= "\t</tr>\n";
			}
			$stotal = snformat($total);
			$salida .= "</tbody>\n";
			$salida .= "<tfoot style='background:#AAAAAA;'><tr><td>Total</td><td  align='right'><b>${stotal}</b></td></tr></tfoot>\n";
			$salida .= "</table>\n";
		}


		$disp     = ($total > $pedido)? '<b style="color:blue;font-size:1.2em">'.snformat($total-$pedido).'</b>' : '<b style="color:red;font-size:1.2em">'.snformat($total-$pedido).'</b>';
		$tsalida  = "<div id='diasinv' style='font-size:1.5em;font-weight: bold;'></div><table style='width:100%;'>";
		if($activo=='N') $tsalida .= "<tr><td colspan='4' style='color:red'>**INACTIVO**</td></tr>";


		if($prom>0){
			$existen = ($total > ($pedido-$actual))? $total-($pedido-$actual):0;
			$desp = 30*$existen/$prom;
			$pend = 30/$prom;
			$prop = "data-desp='${desp}' data-pend='${pend}'";
		}else{
			$prop = '';
		}

		$tsalida .= "<tr>
			<td width='50'>C&oacute;digo</td>
			<td align='left' colspan='3'><b id='_codesta' data-id='${id}' data-existen='${total}' data-pedido='${pedido}' ${prop}>${codigo}</b></td>
		</tr><tr>
			<td width='50'>Empaque</td>
			<td align='left'><b>${fracci}</b></td>
			<td align='right'>Pre-Fac.</td>
			<td align='right'><b>${sprefac}</b></td>
		</tr><tr>
			<td>P.Cliente</td>
			<td align='right'><b id='_pedido'>${pedido}</b></td>
			<td align='right'>Disp.</td>
			<td align='right' id='_disponible'>${disp}</td>
		</tr><tr>
			<td>Clase</td>
			<td align='left'><b>${clase}</b></td>
			<td align='right'>F.Comp.</td>
			<td align='right'><b>${fcompra}</b></td>
		</tr>
		</table>";

		echo $tsalida.$salida;

	}

	function chpreca($preca,$ind){
		$codigo  = $this->input->post('codigoa_' . $ind);
		$precio4 = $this->datasis->dameval('SELECT ROUND(precio4*100/(100+iva),2) AS base4 FROM sinv WHERE codigo='.$this->db->escape($codigo));
		$precio4 = floatval($precio4);
		$preca   = floatval($preca);
		if($precio4 < 0) $precio4 = 0;

		$sfacauto = $this->datasis->puede_proteo('sfacautoriza');
		$pfacauto = $this->datasis->traevalor('PFACBAJAPRECIO','Permite bajar precio de pedido');
		if($preca < $precio4){
			if($sfacauto){
				return true;
			}
			if($pfacauto != 'S'){
				$this->validation->set_message('chpreca', 'El producto '.$codigo.' debe contener un precio de al menos '.nformat($precio4));
				return false;
			}else{
				return true;
			}
		}else{
			return true;
		}
	}

	function enviar($id,$dir='pfac'){
		$ide=$this->db->escape($id);
		$this->db->query("UPDATE pfac SET fenvia=CURDATE() WHERE id=${ide}");
		redirect("ventas/${dir}/dataedit/show/${id}");
	}

	function aplicar($numero){

	}

	function _urllinkfact($ban=true){
		$sfacforma = $this->datasis->traevalor('FORMATOSFAC');
		if(empty($sfacforma)) $sfacforma='descargar';
		$_url = 'formatos/'.$sfacforma.'/FACTURA';
		if($ban)
			return site_url($_url);
		else
			return $_url;
	}

	function _post_update($do){
		$cod_cli = $do->get('cod_cli');
		$vd      = $do->get('vd');
		$totalg  = $do->get('totalg');
		$status  = $do->get('status');

		$totalcana = 0;
		$cana = $do->count_rel('itpfac');
		for($i=0;$i<$cana;$i++){
			$itcodigo= $do->get_rel('itpfac','codigoa',$i);
			$itcana  = floatval($do->get_rel('itpfac','cana',$i));
			$mSQL = "UPDATE sinv SET exdes=IF(exdes IS NULL OR exdes<0,${itcana},exdes+${itcana}) WHERE codigo=".$this->db->escape($itcodigo);

			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'pfac'); }
		}
		$codigo = $do->get('numero');
		logusu('pfac', "Pedido ${codigo} MODIFICADO, Cliente: ${cod_cli}, Vend: ${vd}, TotalG: ${totalg}, Renglones: ${cana}, Articulos: ${totalcana}, Status: ${status}");
	}

	function cal_dxapli($preca=null,$dxapli=null){
		$p=null;
		if(!($preca && $dxapli)){
			$preca =$this->input->post('preca');
			$dxapli=$this->input->post('dxapli');
			$p=true;
		}

		$desc  =explode('+',$dxapli);
		$error='';

		$precio=$preca;
		foreach($desc as $value){
			if(strlen(trim($value))>0){

				if( $value>0)
				$precio=$precio-($precio*$value/100);
				else
				$error='_||_';
			}
		}

		if($p){
			if(empty($error) && 1*$precio>0)
				echo round($precio);
			else
				echo '_||_';
		}else{
			if(empty($error) && 1*$precio>0)
			return $precio;
		}
	}

	function getcolor($id=0){
		$dbid=intval($id);
		if($dbid>0){
			$colores=array();
			$numa   = $this->datasis->dameval("SELECT numero FROM pfac WHERE id=${dbid}");
			$dbnuma = $this->db->escape($numa);
			$mSQL="SELECT b.color
			FROM itpfac AS a
			JOIN sinv   AS b ON a.codigoa=b.codigo
			WHERE numa=${dbnuma}
			GROUP BY b.color";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach ($query->result() as $row){
					if(!empty($row->color))
						$colores[]=$row->color;
				}
			}
			echo json_encode($colores);
		}
	}

	function _pre_delete($do){
		$codigo = $do->get('numero');
		$status = $do->get('status');

		if($status!='C'){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede elimnar este pedido';
			$mSQL='UPDATE sinv JOIN itpfac ON sinv.codigo=itpfac.codigoa SET sinv.exdes=IF(sinv.exdes>(itpfac.cana-itpfac.entregado),sinv.exdes-(itpfac.cana-itpfac.entregado),0) WHERE itpfac.numa='.$this->db->escape($codigo);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'pfac'); }
		}

		return true;
	}

	function _post_delete($do){
		$cod_cli = $do->get('cod_cli');
		$vd      = $do->get('vd');
		$totalg  = $do->get('totalg');
		$codigo  = $do->get('numero');
		$status  = $do->get('status');
		$cana    = $do->count_rel('itpfac');
		$totalcana = 0;
		for($i = 0;$i < $cana;$i++){
			$itcana  = floatval($do->get_rel('itpfac','cana',$i));
			$totalcana += $itcana;
		}

		logusu('pfac', "Pedido ${codigo} ELIMINADO, Cliente: ${cod_cli}, Vend: ${vd}, TotalG: ${totalg}, Renglones: ${cana}, Articulos: ${totalcana}, Status: ${status}");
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

	function snteprint($snte){
		$dbnumero=$this->db->escape($snte);
		$mSQL='SELECT a.id FROM snte AS a WHERE a.numero='.$dbnumero;
		$id=$this->datasis->dameval($mSQL);
		if(!empty($id)){
			redirect("formatos/descargar/SNTE/${id}");
		}else{
			echo 'Nota de entrega no encontrada';
		}
	}

	function dataeditnsal(){
		$this->genesal = false;
		$this->dataedit();
	}

	function sclibu(){
		$numero  = $this->uri->segment(4);
		$dbnumero= $this->db->escape($numero);
		$id = $this->datasis->dameval("SELECT b.id FROM pfac a JOIN scli b ON a.cod_cli=b.cliente WHERE numero=${dbnumero}");
		redirect('ventas/scli/dataedit/show/'.$id);
	}


	function instalar(){
		//Para el cafe
		$this->datasis->traevalor('CERIXCAFE','(S/N)Activa mecanismo para el cafe');
		
		//Para cerix dolarizado
		$this->datasis->traevalor('CERIXDOLAR','(S/N)Mostrar en Cerix precio dolarizados');
		$this->datasis->traevalor('RM','(S/N)');

		$campos=$this->db->list_fields('pfac');

		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE pfac DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE pfac ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id) ');
			$this->db->simple_query('ALTER TABLE pfac ADD UNIQUE INDEX numero (numero)');
		}

		if(!in_array('fenvia',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN fenvia   DATE NULL DEFAULT '0000-00-00' COMMENT 'fecha en que el vendedor termino el pedido'");
		if(!in_array('faplica', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN faplica  DATE NULL DEFAULT '0000-00-00' COMMENT 'fecha en que se aplicaron los descuentos'");
		if(!in_array('reserva', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN reserva  CHAR(1) NOT NULL DEFAULT 'N'");
		if(!in_array('bultos',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN bultos   INT(10) NULL DEFAULT '0' ");
		if(!in_array('autoriza',$campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN autoriza CHAR(1) NOT NULL DEFAULT 'N'    COMMENT 'Autoriza facturar'");
		if(!in_array('producir',$campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN producir CHAR(1) NOT NULL DEFAULT 'N'    COMMENT 'Enviar a Produccion'");
		if(!in_array('ordprod', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN ordprod  VARCHAR(8) NOT NULL DEFAULT ''  COMMENT 'Nro de orden de Produccion'");
		if(!in_array('impresa', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN impresa  VARCHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Si fue impresa'");
		if(!in_array('lat'    , $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN lat FLOAT NULL DEFAULT NULL AFTER `impresa`, ADD COLUMN `lon` FLOAT NULL DEFAULT NULL AFTER `lat`, ADD COLUMN `acc` FLOAT NULL DEFAULT NULL AFTER `lon`");
		if(!in_array('cprecio', $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN cprecio  CHAR(1) NULL DEFAULT 'N'");
		if(!in_array('moneda',  $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN moneda CHAR(3) NOT NULL DEFAULT 'VES'");
		if(!in_array('snte'   , $campos)) $this->db->query("ALTER TABLE pfac ADD COLUMN snte     CHAR(8) NULL DEFAULT NULL AFTER factura");


		$itcampos=$this->db->list_fields('itpfac');
		if(!in_array('dxapli',$itcampos))    $this->db->query("ALTER TABLE itpfac ADD COLUMN dxapli    VARCHAR(20)   NULL DEFAULT '0' COMMENT 'descuento por aplicar'");
		if(!in_array('producido',$itcampos)) $this->db->query("ALTER TABLE itpfac ADD COLUMN producido DECIMAL(12,3) NULL DEFAULT '0' COMMENT 'Cantidad producida'");

		$campos = $this->db->list_fields('sitems');
		if(!in_array('ultimo',  $campos)) $this->db->query('ALTER TABLE sitems ADD COLUMN `ultimo` DECIMAL(18,2) NULL DEFAULT NULL AFTER `costo`');
		if(!in_array('barra',   $campos)) $this->db->query('ALTER TABLE `sitems` ADD COLUMN `barra` VARCHAR(15) NULL DEFAULT NULL COMMENT \'Cod de barras por el que paso el producto en el POS\'');


		$campos = $this->db->list_fields('sfac');
		if(!in_array('sclisucu' ,$campos)){
			$this->db->simple_query('ALTER TABLE `sfac` ADD COLUMN `sclisucu` INT(11) NULL DEFAULT NULL AFTER `cod_cli`');
			$this->db->simple_query('ALTER TABLE `smov` ADD COLUMN `sclisucu` INT(11) NULL DEFAULT NULL AFTER `nroriva`');

			$mSQL="CREATE TABLE IF NOT EXISTS `sclisucu` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`cliente` CHAR(5) NULL DEFAULT NULL,
				`nombre` VARCHAR(100) NULL DEFAULT NULL,
				`direc` TEXT NULL,
				`telefono` VARCHAR(50) NULL DEFAULT NULL,
				`ciudad` VARCHAR(40) NULL DEFAULT NULL,
				`estado` INT(11) NULL DEFAULT NULL,
				`vendedor` VARCHAR(5) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				INDEX `cliente` (`cliente`)
			)
			COMMENT='Sucursal de clientes'";
			$this->db->simple_query($mSQL);
		}
		if(!in_array('renglones',$campos)){
			$this->db->query("ALTER TABLE sfac ADD COLUMN renglones INT NULL DEFAULT '0' AFTER `totalcana`");
			$sql = "UPDATE  sfac AS a
				JOIN (SELECT numa, tipoa,COUNT(*) AS cana FROM sitems GROUP BY numa, tipoa) AS b ON a.numero=b.numa AND a.tipo_doc=b.tipoa
				SET a.renglones=b.cana WHERE a.renglones<=0";
			$this->db->query($sql);
		}

		$this->datasis->traevalor('PFACRECARGO','(S/N) Aplica recago en pedidos');
	}
}

/*
Modulo de Requisiciones a obras del material
Los materiales deben ir a solicitud de presupuesto
donde se coloca los precios del proveedor y se hace la orden de pedido
*/
