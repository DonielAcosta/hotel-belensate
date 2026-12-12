<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
require_once(BASEPATH.'application/controllers/ventas/sfac.php');

class Sfacrest extends Sfac {
	var $titp  = 'Facturaci&oacute;n de Restaurante';
	var $tits  = 'Facturaci&oacute;n de Restaurante';
	var $vista = 'view_sfacrest';
	var $url   = 'hospitalidad/sfacrest/';

	//******************************************************************
	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SFAC', 0, 'Facturacion' );
		$this->vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA','Permite la venta negativa de productos (Si / No / Codicional segun inventario)')));
	}

	//******************************************************************
	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 1000, 800, $this->url );
		// Revisa si tiene cajero abierto
		$cajero = $this->secu->getcajero();
		if ( empty($cajero) ){
			echo '<h1>Este usuario NO tiene asignado el cajero '.$cajero.'</h1>Utilice un usuario que tenga asignado un cajero o hable con su supervisor';
		} else {
			//Revisa si esta abierto
			$estatus = $this->datasis->dameval('SELECT status FROM scaj WHERE cajero='.$this->db->escape($cajero));
			if ( $estatus == 'A' ){
				redirect($this->url.'jqdatag');
			} else {
				$script = '';
				redirect('ventas/scaj/apertura');
			}
		}
	}

	//******************************************************************
	// Botones de Restaurante
	function wpadicional(){
		$cabeza  = "<td href='#' style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' ";
		$cabeza1 = "<td href='#' style='vertical-align:top;'><div class='botones'><a style='text-align:left;vertical-align:top;' ";
		$WpAdic = "
			<tr>
				<td style='text-align:center;background:#2E4B77;color:white;font-size:12pt;width:100%'>Tasa: ".$this->datasis->tasafechaeu('','oficial')."</td>
			</tr>\n
			<tr><td>
			<div class=\"anexos\">
				<table cellpadding='0' cellspacing='0'>
					<tr>
						${cabeza} title='Agregar servicio de precio variable o propina' id='bpropi'>".img(array('src' =>'images/dinero.png',  'height' => 15, 'alt' => 'Estado de Cuenta',          'title' => 'Agregar servicio Variable',          'border'=>'0'))." Serv.</a></div></td>
						${cabeza} title='Convertir a Nota de Consumo para pasar a habitacion o a cuenta funcionario' id='bsnte'>". img(array('src' =>'images/mano.png', 'height'=>15, 'alt'=>'Convertir a Nota de Consumo',  'border'=>'0'))." N/Con.</a></div></td>
					</tr><tr>
						${cabeza} title='Asigna un cliente con credito a la cuenta' id='bccli' >".img(array('src' =>'images/cliente.jpg', 'height' => 15, 'alt'=>'Asigan Cliente',            'border'=>'0'))." Cr&eacute;dito</a></div></td>
						${cabeza} title='Selecciona un cliente para personalizar la cuenta' id='bccont'>".img(array('src' =>'images/cliente.jpg', 'height' => 15, 'alt'=>'Cambio de Clave.',  'border'=>'0'))." Cliente</a></div></td>
					</tr><tr>
						${cabeza} title='Crear un clientes nuevo' id='bscliadd'>".img(array('src' =>'images/cliente.jpg',  'height' => 15, 'alt'=>'Crear Clientes',                 'border'=>'0'))." Nuevo</a></div></td>
						${cabeza} title='Fusionar las cuentas de 2 mesas en una sola' id='bfusion'>". img(array('src' =>'images/fusionar.png', 'height' => 15, 'width'  => 10, 'alt'=>'Cambio de Clave.',  'border'=>'0'))." Fusiona</a></div></td>
					</tr><tr>
						${cabeza} title='Enviar productos a otra cuenta' id='enviarit'>".img(array('src' =>'images/cliente.jpg',  'height' => 15, 'alt'=>'Enviar a otra cuenta o mesa',  'border'=>'0'))." Enviar</a></div></td>
						";

		if($this->datasis->traevalor('RESTBORRAIT','Permite borrar items desde la caja')=='S')
			$WpAdic .= "	${cabeza} title='Eliminar grupo de productos'    id='borrait'>".img(array('src' =>'images/delete.png',   'height' => 15, 'alt'=>'Eliminar grupo de productos',  'border'=>'0'))." Borrar</a></div></td>";
		else
			$WpAdic .= "	<td>&nbsp;</td>";

		$WpAdic .= "
					</tr>
				</table>
				</div>
			</td></tr>\n
			";
		return $WpAdic;
	}
	
	//******************************************************************
	// Botones de Restaurante
	function botonesresta(){
		$botones = array();
		$botones[] = array('id'=>'cobro',  'img'=>'images/dinero.png', 'alt' => 'Cobro a cliente',  'tema'=>'anexos', 'label'=>'Cuenta X Cobrar');
		$botones[] = array('id'=>'bbono',  'img'=>'images/dinero.png', 'alt' => 'Bono',             'tema'=>'anexos', 'label'=>'Bonos');
		return $botones;
	}

	//******************************************************************
	// Funciones de restaurante
	function bodysrest($ngrid,$grid0,$ngrid1){
		$mSQL = "
		SELECT habit, concat(habit,' ',nombre,' ',apellido) desca 
		FROM hres 
		WHERE checkin>0 AND checkout=0 AND credito=1
		ORDER BY habit";
		
		$habita = $this->datasis->llenaopciones($mSQL, true, 'mhabita');
		$habita = str_replace('"',"'",$habita);

		// Pasa a NE
		$bodys = '
		$("#bsnte").click( function(){
			var id  = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mhtml = "<h1>Enviar Cuenta </h1>"+
					"<table width=\'100%\'>"+
					"	<tr style=\'background:#ADD5DC;\'><td><b>FUNCIONARIO</b></td><td>Envia la cuenta a una nota de consumo a nombre del funcionario o empleado .</td></tr>"+
					"	<tr style=\'background:#F7F7F7;\'><td><b>HABITACION</b></td><td>Selecciona y envia la cuenta a una habitaci&oacute;n con credito activo.</td></tr>"+
					"	<tr style=\'background:#ADD5DC;\'><td><b>CANCELAR</b></td><td>Regresar.</td></tr>"+
					"</table>";

				var mforma1 = "<h1>Convertir cuenta a Nota de Consumo</h1>"+
							 "Observaciones:<br><textarea id=\'mdescrip1\' name=\'mdescrip1\' rows=\'3\' cols=\'40\'></textarea><br>";

				var mforma2 = "<h1>Cargar cuenta a Hotel</h1>"+
							 "Observaciones:<br><textarea id=\'mdescrip2\' name=\'mdescrip2\' rows=\'1\' cols=\'50\'></textarea><br>"+
							 "<br>Habitacion: '.$habita.'<br>";

				var mrege =
				{
					state0: {
						html : mhtml, 
						position: { width: 500 },
						buttons: { "Funcionario": 1, "Habitacion":2, "Cancelar": 0 },
						focus: 1,
						submit: function(e,v,m,f){
							if ( v == 0){
								$.prompt.goToState(\'state3\');
								$.prompt.getState(\'state3\').find(\'#in_prome2\').text(\'Hasta pronto!\');
							} else if (v==1) {
								e.preventDefault();
								$.prompt.goToState(\'state1\');
							} else if (v==2){
								e.preventDefault();
								$.prompt.goToState(\'state2\');
							}
						}
					},
					state1: {
						html: mforma1,
						buttons: { Convertir: true, Cancelar: false },
						submit: function(e,v,m,f){
							e.preventDefault();
							if(v){
								$.post("'.site_url($this->url.'csnte').'/"+id,
								{ observa: f.mdescrip1, habit:"" },
									function(data){
										if(data.length<10){
										';
		if($this->datasis->traevalor('RESTIMPSNTE','Imprimir envio de cuenta a nota de consumo')=='S')
		$bodys .= '											window.open(\''.site_url('formatos/descargartxt/SNTE').'/\'+data+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');';

		$bodys .= '
											$.prompt.getState(\'state3\').find(\'#in_prome2\').text(\'Cuenta convertida a Nota de Consumo\');
										} else {
											$.prompt.getState(\'state3\').find(\'#in_prome2\').text(data);
										}
										$.prompt.goToState(\'state3\');
									}
								);
								$("'.$ngrid.'").trigger("reloadGrid");
								return true;
							} else {
								$.prompt.goToState(\'state3\');
								$.prompt.getState(\'state3\').find(\'#in_prome2\').text(\'Hasta pronto!\');
							}
						}
					},
					state2: {
						html: mforma2,
						buttons: { Convertir: true, Cancelar: false },
						submit: function(e,v,m,f){
							e.preventDefault();
							if(v){
								$.post("'.site_url($this->url.'csnte').'/"+id,
								{ observa: f.mdescrip2, habit:f.mhabita },
									function(data){
										if(data.length<10){
											window.open(\''.site_url('formatos/descargartxt/SNTE').'/\'+data+"/N", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
											$.prompt.getState(\'state3\').find(\'#in_prome2\').text(\'Cuenta convertida a Nota de Consumo\');
										} else {
											$.prompt.getState(\'state3\').find(\'#in_prome2\').text(data);
										}
										$.prompt.goToState(\'state3\');
									}
								);
								$("'.$ngrid.'").trigger("reloadGrid");
								return true;
							} else {
								$.prompt.goToState(\'state3\');
								$.prompt.getState(\'state3\').find(\'#in_prome2\').text(\'Hasta pronto!\');
							}
						}
					},
					state3: {
						html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
						focus: 1,
						buttons: { Ok:true }
					}
				};
				$.prompt(mrege);
			}
		}
		);';

		$mSQL = "SELECT id, descrip FROM sinv WHERE modides='S' AND activo='S' ORDER BY codigo";
		$editable = $this->datasis->llenaopciones($mSQL, true, 'mcodigo');
		$editable = str_replace('"',"'",$editable);
		$bodys .= '
		$("#bpropi").click( function(){
			var id  = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt( "<h1>Agregar linea de precio variable:</h1><br/><center>'.$editable.'</center><br/><center><input class=\'inputnum\' type=\'text\' id=\'mpropina\' name=\'mpropina\' value=\'0.00\' maxlengh=\'10\' size=\'10\' ></center><br/>", {
					buttons: { Agregar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							$.ajax({ url: "'.site_url($this->url.'/propina').'/"+id,
							type: "POST",
							data: { "propina" : f.mpropina, "codigo" : f.mcodigo },
								success: function(data){
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}
							});
						}
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';


		$mSQL = "
			SELECT b.id, CONCAT(b.nombre,'-',a.cod_cli,' Consumos: ',count(*)) nombre 
			FROM snte a JOIN scli b ON a.cod_cli = b.cliente 
			WHERE a.tipo='E' AND (factura = '' OR MID(factura,1,1)='_' ) 
			GROUP BY cod_cli";
		$clientes = $this->datasis->llenaopciones($mSQL, true, 'mcliente');
		$clientes = str_replace('"',"'",$clientes);
		$bodys .= '
		$("#bcsnte").click( function(){
			var id  = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				var estados = {
				state0: {
					html : "<h1>Facturar Notas de Consumo:</h1><br/><center>'.$clientes.'<br><input type=\'checkbox\' id=\'actua\' name=\'actua\' value=\'N\'><label>No actualizar Precios</label></center><br/><div style=\'height:200px\' id=\'ccnntt\'>Notas de consumo por facturar<br><br><br></div>", 
					position: { width: 550, arrow: \'lm\' },
					buttons: { Seguir: true, Cancelar: false },
					focus: 1,
					submit: function(e,v,m,f){
						if (v) {
							e.preventDefault();
							$.post( "'.site_url($this->url.'traene').'/"+f.mcliente+"/"+f.actua,
								function(data){
									$.prompt.getState(\'state1\').find(\'#in_prome1\').html(data);
									$.prompt.goToState(\'state1\');
							});
						}
					}
				},
				state1: {
					html: "<div style=\'height:400px;overflow:auto;\' id=\'in_prome1\'></div>",
					buttons: { Facturar: 1, Volver: -1, Salir: 0  },
					submit: function(e,v,m,f){
						if ( v == 0){ 
							$.prompt.close();
						} else if ( v == 1 ){
							$.prompt.close();
							$.post("'.site_url('ventas/sfac/creafromsntes/N').'/"+$("#incs").val()+"/create",
							function(data){
								$("#fedita").html(data);
								$("#fedita").dialog( "open" );
								bloqueo();
							});
						} else 
							$.prompt.goToState("state0");
						e.preventDefault();
					}
				}};
				$.prompt(estados);
		});';


		// Cambia cliente de factura pendiente a credito
		$bodys .= '
		$("#bccli").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").getRowData(id);
				$.prompt( "<h1>Cambio de cliente para facturar a credito:</h1><br/><div id=\'tono\'>Cliente: <input type=\'text\' name=\'mcliente\' value=\'\' id=\'mcliente\' class=\'input\' size=\'20\' autocomplete=\'off\' /></div><div id=\'mnombrec\'></div><br/><input id=\'mid\' name=\'mid\'  type=\'hidden\'>", {
					buttons: { Aplicar: true, Cancelar: false },
					position: { width: 450, arrow: \'lm\' },
					submit: function(e,v,m,f){
						if (v) {
							$.ajax({ url: "'.site_url($this->url.'camcli').'/"+id+"/"+f.mid,
								success: function(data){
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}
							});
						}
					}
				});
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
								}
						})
					},
					minLength: 2,
					select: function( event, ui ) {
						var tdirec;
						$("#cod_cli").attr("readonly", "readonly");
						$("#mnombrec").text(ui.item.nombre);
						$("#mid").val(ui.item.id);
						setTimeout(function(){  $("#cod_cli").removeAttr("readonly"); }, 1500);
					}
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';


		// Cambia cliente al contado
		$bodys .= '
		$("#bccont").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").getRowData(id);
				$.prompt( "<h1>Cambio de cliente para facturar:</h1><br/><div id=\'tono\'>Cliente: <input type=\'text\' name=\'mcliente\' value=\'\' id=\'mcliente\' class=\'input\' size=\'20\' autocomplete=\'off\' /></div><div id=\'mnombrec\'></div><br/><input id=\'mid\' name=\'mid\'  type=\'hidden\'>", {
					buttons: { Aplicar: true, Cancelar: false },
					position: { width: 450, arrow: \'lm\' },
					submit: function(e,v,m,f){
						if (v) {
							$.ajax({ url: "'.site_url($this->url.'camcli').'/"+id+"/"+f.mid,
								success: function(data){
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}
							});
						}
					}
				});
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
								}
						})
					},
					minLength: 2,
					select: function( event, ui ) {
						var tdirec;
						$("#cod_cli").attr("readonly", "readonly");
						$("#mnombrec").text(ui.item.nombre);
						$("#mid").val(ui.item.id);
						setTimeout(function(){  $("#cod_cli").removeAttr("readonly"); }, 1500);
					}
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';


		$mSQL = "SELECT codigo, nombre FROM zonarest WHERE activa='S' ORDER BY nombre";
		$zonar = $this->datasis->llenaopciones($mSQL, false, 'mzonar');
		$zonar = str_replace('"',"'",$zonar);

		$bodys .= '
		$("#bfusion").click( function(){
			var id  = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt( "<h1>Fusionar Cuenta o cambiar Mesa:</h1><br/>Si la mesa destino esta ocupada fusiona las 2 cuentas en una sola, de lo contrario cambia la mesa.<br> <center>Destino: <input class=\'input\' type=\'text\' id=\'mdestino\' name=\'mdestino\' value=\'\' maxlengh=\'10\' size=\'10\' ></center><br/><center>Zona: '.$zonar.'</center>", {
					buttons: { Aceptar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							$.ajax({ url: "'.site_url($this->url.'/fusiona').'/"+id,
							type: "POST",
							data: { "destino" : f.mdestino, "zonar":f.mzonar },
								success: function(data){
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}
							});
						}
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';


		// Evia productos a otra mesa
		$bodys .= ' 
		$("#enviarit").click( function(){
			var sid  = $("'.$ngrid1.'").jqGrid(\'getGridParam\',\'selarrrow\');
			var id  = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret = $("'.$ngrid.'").getRowData(id);
			if(ret.orden[0]=="9"){
				$.prompt("<h1>No se pueden enviar productos desde esta mesa!</h1h1>");
			} else {			
				$.post("'.site_url($this->url).'/enviaramesa/", { ids: sid })
				.done(function( data ) {
					$("#fsfacau").html(data);
					$("#fsfacau").dialog({height: 400, width: 420});
					$("#fsfacau").dialog("open");
				})
			}
		})';

		// Borra productos de la mesa
		$bodys .= ' 
		$("#borrait").click( function(){
			var sid  = $("'.$ngrid1.'").jqGrid(\'getGridParam\',\'selarrrow\');
			$.post("'.site_url($this->url).'/borrait/", { ids: sid })
			.done(function( data ) {
				$("#fsfacau").html(data);
				$("#fsfacau").dialog({height: 400, width: 420});
				$("#fsfacau").dialog("open");
			})
		})';
		$bodys .= '
		$("#bscliadd").click( function(){
			$.post("'.site_url('ventas/scli/dataeditdialog/create').'", 
			function(data){
				$("#scliexp").html(data);
				$("#scliexp").dialog("open");
			});
		});';

		$bodys .= '
		$("#cobro").click( function(){
			$.post("'.site_url('finanzas/smov/selscli/').'",
				function(data){
					$("#fsclisel").html(data);
					$("#fsclisel").dialog("open");
				}
			);
		});';

		$bodys .= '
		$("#bbono").click( function(){
			var id  = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt( "<h1>Coloque el numero del bono de descuento</h1><br><div style=\'background-color:#F5C3C3;font-size:10pt;font-weight: 900;\'>NOTA: Para desaplicar el bono a una cuenta escriba el numero del mismo y presione aceptar.</div><br/> <center>Numero de Bono: <input class=\'input\' type=\'text\' id=\'mnumbono\' name=\'mnumbono\' value=\'\' maxlengh=\'10\' size=\'10\' ></center>", {
					buttons: { Aceptar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							$.ajax({ url: "'.site_url($this->url.'/bono').'/"+id,
							type: "POST",
							data: { "nbono" : f.mnumbono },
								success: function(data){
									$("#newapi'.$grid0.'").trigger("reloadGrid");
									alert(data);
								}
							});
						}
					}
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		$bodys .= '
			$("#fsclisel").dialog({
				autoOpen: false, height: 430, width: 520, modal: true,
				buttons: {
					"Seleccionar": function() {
						var id_scli=$("#id_scli").val();
						if(id_scli){
							var ddata;
							if($("#cajero").length>=1){
								if($("#cajero").val()==""){
									$("#cajero").css("border","2px solid #f00");
									return false;
								}
								ddata = { desde: $("#desde").val(), hasta: $("#hasta").val(), "cajero" : $("#cajero").val() };
							}else{
								ddata = { desde: $("#desde").val(), hasta: $("#hasta").val() };
							}

							$.post("'.site_url('finanzas/smov/ccli').'"+"/"+$("#id_scli").val()+"/create", ddata, function(data) {
								$("#fedsmov").html(data);
								$("#fedsmov").dialog("open");
								$("#fedsmov").dialog("option", "width", 750 );
								$("#fedsmov").dialog("option", "height", 550 );
								$("#fsclisel").html("");
								$("#fsclisel").dialog("close");
							});
						}else{
							apprise("<b>Debe seleccionar un cliente primero.</b>");
						}
					},
					Cancel: function() {
						$("#fcobroser").html("");
						$("#fsclisel").dialog( "close" );
					}
				},
				close: function() {
					$("#fsclisel").html("");
				}
			});';

		$bodys .= '
			$("#fedsmov").dialog({
				autoOpen: false, height: 500, width: 800, modal: true,
				buttons: {
					"Guardar": function(){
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
									if(json.status == "A"){
										var esapan = $("#clipro").length;
										$("#fedsmov").dialog("close");
										if(!esapan){
											window.open(\''.site_url('finanzas/smov/smovprint').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
										}
										return true;
									}else{
										apprise(json.mensaje);
									}
								}catch(e){
									$("#fedsmov").html(r);
								}
							}
						})
					},
					"Cancelar": function() {
						$("#fedsmov").html("");
						$( this ).dialog( "close" );
					}
				},
				close: function(){
					$("#fedsmov").html("");
				}
			});';


		$bodys .= ' 
		$("#bsnte").hide();
		$("#bccli").hide(); 
		$("#bccred").hide(); 
		$("#bpropi").hide(); 
		$("#bccont").hide(); 
		$("#bfusion").hide();
		$("#bbono").hide();
		';
		
		return $bodys;
	}


	//******************************************************************
	// Trea NE pendientes
	function traene( $cliente = '', $actua = 'S'){
		if ( empty($cliente) ) {
			echo 'Cliente vacio';
			return;
		}
		$dbcliente = $this->db->escape($cliente);

		// Actualiza precios de las NE
		if ( $actua != 'N' ){
			$mSQL = "
			SELECT a.id FROM snte a JOIN scli b ON a.cod_cli = b.cliente 
			WHERE a.tipo='E' AND (a.factura = '' OR MID(a.factura,1,1)='_' ) AND b.id = ${dbcliente} 
			ORDER BY fecha";
			$query = $this->datasis->dameareg($mSQL);
			foreach( $query AS $ite ){
				$this->datasis->actuasnte($ite['id']);
			}
		}

		$mSQL = "
		SELECT a.id, a.numero, a.fecha, format(a.gtotal,2) ftotal, gtotal 
		FROM snte a
		JOIN scli b ON a.cod_cli = b.cliente 
		WHERE a.tipo='E' AND (factura = '' OR factura IS NULL ) AND b.id = ${dbcliente} 
		ORDER BY fecha";
		$query = $this->datasis->dameareg($mSQL);
		$manda  = '
		<script>
			function fparcial(cual){ 
				var monto;
				var saldo;
				var incs = $("#incs").val();
				saldo = Number($("#iacumu").val());
				monto = Number($("#t"+cual).val());
				if ($("#m"+cual).is(":checked")){
					saldo = saldo+monto;
					incs  = incs+"m"+cual; 
				}else{
					saldo = saldo-monto;
					incs = incs.replace("m"+cual,"");
				}
				$("#incs").val(incs);
				$("#iacumu").val(saldo);
				$("#iparcial").html("Monto Bs: "+nformat(saldo,2));
			};
		
		</script>';
		$manda .= '<h1>Consumos Pendietes</h1>';
		$manda .= '<table><tr><td><table>';
		$manda .= '<tr style="background:#ABABAB;">';
		$manda .= '<th width="40" align="center"></th>';
		$manda .= '<th width="80" align="center">Numero</th>';
		$manda .= '<th width="80" align="center">Fecha</th>';
		$manda .= '<th width="80" align="center">Total</th>';
		$manda .= '</tr>';
		$total = $this->datasis->dameval("SELECT format(sum(a.gtotal),2) total 
		FROM snte a JOIN scli b ON a.cod_cli = b.cliente 
		WHERE a.tipo='E' AND (a.factura = '' OR MID(a.factura,1,1)='_' ) AND b.id = ${dbcliente} 
		ORDER BY fecha");
		foreach( $query AS $ite ){
			$manda .= '<tr>';
			$manda .= '<td align="center"><input type="checkbox" id="m'.$ite['id'].'" onchange="fparcial('.$ite['id'].')"></td>';
			$manda .= '<td align="center">'.$ite['numero'].'</td>';
			$manda .= '<td align="center">'.$ite['fecha'].'</td>';
			$manda .= '<td align="right">'.$ite['ftotal'].'<input type="hidden" value="'.$ite['gtotal'].'" id="t'.$ite['id'].'"></td>';
			$manda .= '</tr>';
		}
		$manda .= '<tr style="background:#ABABAB;">';
		$manda .= '<td  colspan="3" align="right">TOTAL</td>';
		$manda .= '<td align="right">'.$total.'</td>';
		$manda .= '</tr>';
		$manda .= '</table></td><td align="center">';
		$manda .= '<div id="iparcial" style="font-size:14pt;font-weight:bold;">Monto Parcial: </div>';
		$manda .= '<input type="hidden" id="iacumu" value="0.00"><input type="hidden" id="incs" value="">';
		$manda .= '</td></tr></table>';
		echo $manda;

	}


	//******************************************************************
	// Agrega la Propina
	function propina($id = 0){
		$propina = floatval($this->input->post('propina'));
		$invid   = intval($this->input->post('codigo'));
		$dbinvid = $this->db->escape($invid);

		$mSQL = 'SELECT codigo, descrip FROM sinv WHERE id='.$dbinvid;
		$sinv  = $this->datasis->damereg($mSQL);


		$mSQL = 'SELECT * FROM sfac WHERE id='.$this->db->escape($id);
		$sfac  = $this->datasis->damereg($mSQL);

		$numero   = $sfac['numero'];
		$codigo   = $sinv['codigo'];
		$dbnumero = $this->db->escape($numero);
		$dbcodigo = $this->db->escape($codigo);

		if ( $propina <=0){
			$query = $this->db->query("DELETE FROM sitems WHERE numa=${dbnumero} AND codigoa = ${dbcodigo}");
			$query = $this->db->query("SELECT sum(tota) base, sum(round(tota*(100+iva)/100,2)) total, sum( ROUND(tota*(100+iva)/100,2) - tota) impuesto, SUM(tota*(iva=0)) exento FROM sitems WHERE numa=${dbnumero}");
			if($query->num_rows() > 0){
				$row = $query->row();
				$asfac['iva']      = $row->impuesto;
				$asfac['totals']   = $row->base;
				$asfac['totalg']   = $row->total;
				$asfac['montasa']  = $row->base;
				$asfac['tasa']     = $row->impuesto;
				$asfac['exento']   = $row->exento;
				$mSQL = $this->db->update_string('sfac',$asfac,"numero=${dbnumero}");
				$this->db->query($mSQL);
			}
			return;
		}

		$data=$asfac=array();
		$data['tipoa']   = 'F';
		$data['numa']    = $numero;
		$data['codigoa'] = $codigo;
		$data['cana']    = 1;
		$data['hora']    = date('H:i:s');

		$query = $this->db->query("DELETE FROM sitems WHERE numa=${dbnumero} AND codigoa = ${dbcodigo}");
		$data['cajero']    = $sfac['cajero'];
		$data['cuenta']    = $sfac['cuentas'];
		$data['recurso']   = $sfac['mesonero'];
		$data['fecha']     = $sfac['fecha'];
		$data['id_sfac']   = $id;
		$asfac['servicio'] = $sfac['servicio'];

		$query = $this->db->query("SELECT descrip descri1, iva impuesto, 10 servicio, grupo, depto departa, base1 base, precio1 precio, ubica, base1 base FROM sinv WHERE codigo=${dbcodigo}");
		if($query->num_rows() > 0){
			$row = $query->row();
			$data['desca']      = $row->descri1;
			$data['iva']        = $row->impuesto;
			$data['preca']      = $propina;
			$data['tota']       = $propina;
			$data['servicio']   = 0;
		}
		$mSQL=$this->db->insert_string('sitems',$data);
		$this->db->query($mSQL);

		// Totaliza la factura
		$this->totalizasfac($numero);

		echo 'id='.$id.' producto='.$dbinvid.' propina='.$propina.' Codigo='.$codigo;
	}

	//******************************************************************
	// Totaliza factura
	function totalizasfac($numero){
		// Totaliza la factura
		$dbnumero = $this->db->escape($numero);
		$asfac = array();
		$query = $this->db->query("SELECT sum(tota) base, round(sum(tota+tota*iva/100),2) total,  round(sum(tota+tota*iva/100),2)-sum(tota) impuesto, SUM(tota*(iva=0)) exento FROM sitems WHERE tipoa='F' AND numa=${dbnumero}");
		if($query->num_rows() > 0){
			$row = $query->row();
			$asfac['iva']      = $row->impuesto;
			$asfac['totals']   = $row->base;
			$asfac['totalg']   = $row->total;
			$asfac['montasa']  = $row->base;
			$asfac['tasa']     = $row->impuesto;
			$asfac['exento']   = $row->exento;
		
			$mSQL=$this->db->update_string('sfac',$asfac,"numero=${dbnumero} AND tipo_doc='F'");
			$this->db->query($mSQL);
		}
	}

	//******************************************************************
	// Totaliza factura
	function dolarizasfac($numero){
		// Totaliza la factura
		$dbnumero = $this->db->escape($numero);
		$asfac = array();
		$tasa  = $this->datasis->tasafechaeu('','oficial');
		$query = $this->db->query("SELECT sum(tota) base, round(sum(tota+tota*iva/100),2) total,  round(sum(tota+tota*iva/100),2)-sum(tota) impuesto, SUM(tota*(iva=0)) exento FROM sitems WHERE tipoa='F' AND numa=${dbnumero}");
		if($query->num_rows() > 0){
			$row = $query->row();
			$asfac['iva']      = $row->impuesto;
			$asfac['totals']   = $row->base;
			$asfac['totalg']   = $row->total;
			$asfac['montasa']  = $row->base;
			$asfac['tasa']     = $row->impuesto;
			$asfac['exento']   = $row->exento;
		
			$mSQL=$this->db->update_string('sfac',$asfac,"numero=${dbnumero} AND tipo_doc='F'");
			$this->db->query($mSQL);
		}
	}

	//******************************************************************
	// Convierte a NE
	function csnte($id = 0){
		if ($id==0){
			echo 'Error en el id de la factura '.$id;
			return false;
		}
		$mSQL       = 'SELECT numero, cod_cli FROM sfac WHERE id='.$this->db->escape($id);
		$sfac       = $this->datasis->damereg($mSQL);
		$prefactura = $sfac['numero']; 
		$cod_cli    = $sfac['cod_cli'];
		$observa    = $this->input->post('observa');
		$habit      = $this->input->post('habit');
		$localiza   = '';
		$zonares    = '';
		$cod_gas    = '';
		$dbid = $this->db->escape($id);
		if($habit=='-') $habit='';

		if(!empty($habit)){
			//Busca si existe la habitacion
			$esta = $this->datasis->dameval('SELECT count(*) FROM hres WHERE checkin>0 AND checkout=0 AND habit="'.$habit.'"');
			if ($esta <> 1){
				echo 'Habitacion no encontrada ['.$habit.']';
				return false;
			} else {
				$localiza = $this->datasis->dameval('SELECT localiza FROM hres WHERE checkin>0 AND checkout=0 AND habit="'.$habit.'"');
				$observa .= ' Localizador: '.$localiza; 
			}
		}
		$dbcliente = $this->db->escape($sfac['cod_cli']);
		$grupo     = $this->datasis->dameval('SELECT grupo FROM scli WHERE cliente='.$dbcliente);

		if(empty($habit)){
			if ($grupo != '9999'){
				// Valida que el cliente tenga Credito
				$tiene = $this->datasis->damereg('SELECT credito, limite FROM scli WHERE cliente='.$this->db->escape($cod_cli));
				if ( $tiene['credito'] != 'S' ){
					echo 'El cliente no tiene credito 1 '.$habit;
					return true;
				}
				if ( $tiene['limite'] <= 0 ){
					echo 'El cliente no tiene credito 2 '.$habit;
					return true;
				}
			}
		} else {
			// Busca credito por la habitacion
			$hres = $this->datasis->damereg('SELECT * FROM hres WHERE localiza="'.$localiza.'"');
			// Coloca el cliente en la factura
			if (!empty($hres['cod_cli'])){
				$this->db->query('UPDATE sfac SET cod_cli='.$this->db->escape($hres['cod_cli']).', nombre='.$this->db->escape($hres['nom_cli']).' WHERE id='.$dbid);
			} else {  // Coloca el huesped
				$cliente = $this->datasis->dameval('SELECT cliente FROM scli WHERE rifci="'.$hres['cedula'].'"');
				$this->db->query('UPDATE sfac SET cod_cli='.$this->db->escape($cliente).', nombre='.$this->db->escape($hres['nombre'].' '.$hres['apellido'] ).' WHERE id='.$dbid);
			}
		}

		$this->arreglarest($sfac['numero']);

		$observa = '(Cta: '.$prefactura.') '.$observa;
		$dbobserva =  $this->db->escape($observa);

		// Pasa SNTE
		$numero = $this->datasis->fprox_numero('nsnte');
		$mSQL   = "
		INSERT INTO snte (numero, fecha, vende, cod_cli,almacen,nombre, dir_cli, dir_cl1, orden, observa, stotal, impuesto, gtotal, cajero, tipo, peso, estampa, usuario, hora, transac, stotald, impuestod, gtotald, localiza, prefac, zonares)
		SELECT 	'${numero}' numero, fecha, vd vende, cod_cli,almacen, nombre,direc dir_cli, dire1 dir_cl1, 
				orden, CONCAT(${dbobserva}, COALESCE(observa,'') ) observa, 
				totals stotal, iva impuesto, totalg gtotal, 
				cajero, 'E' tipo, peso, estampa, usuario, hora, transac, totalsd stotald, 
				ivad impuestod, totalgd gtotald, '${localiza}' localiza, '${prefactura}' prefac, zonares
				FROM sfac a
				WHERE id=".$dbid;
		$this->db->query($mSQL);
		$idsnte = $this->db->insert_id();

		// Pasa ITSNTE
		$mSQL = "
		INSERT INTO itsnte ( numero, codigo, desca, cana, precio, importe, iva, mostrado, preciod, imported, id_sitems )
		SELECT 	'${numero}' numero, codigoa, desca, cana, preca precio, tota importe, iva, mostrado, 
				precad preciod, totad imported, id id_sitems
		FROM sitems a WHERE numa=".$this->db->escape($prefactura);
		$this->db->query($mSQL);

		if(!empty($localiza)){
			$zonares = $this->datasis->dameval('SELECT zonares FROM sfac    WHERE id='.$dbid);
			$cod_gas = $this->datasis->dameval("SELECT cod_gas FROM zonarest WHERE codigo='${zonares}'");
			$sfac    = $this->datasis->damereg('SELECT * FROM sfac WHERE id='.$dbid);
			$mdolar  = $this->datasis->tasafechaeu('','oficial');
			// Carga a la habitacion
			// Guarda en HCON
			$data = array();
			$data['numa']    = $localiza;
			$data['codigoa'] = $cod_gas;
			$data['desca']   = 'RESTAURANTE '.$zonares;
			$data['tota']    = round($sfac['totalg']/$mdolar,2);
			$data['totab']   = $sfac['totalg'];
			$data['fecha']   = date('Y-m-d');
			$data['refe']    = $numero;
			$data['iva']     = round($sfac['iva']/$mdolar,2);
			$data['dollar']  = $mdolar;
			$data['precio']  = '';
			$data['cajero']  = $this->secu->getcajero();
			$data['habit']   = $habit;
			$data['hora']    = $this->datasis->dameval('SELECT CURTIME()'); 
			$data['usuario'] = $this->session->userdata('usuario');
			$data['fijo']    = 'N';
			$data['imptur']  = 0; //round($mBASE*$hgas['imptur']/100,2);
			$data['fturno']  = date('Y-m-d');
			$data['transac'] = $sfac['transac'];

			$this->db->insert('hcon', $data);
			$hconid = $this->db->insert_id();

			// Cierra la NE
			$this->db->query('UPDATE snte SET tipo="C" WHERE numero="'.$numero.'"');
		}

		// Respaldar 
		if (!$this->db->table_exists('sfach')) {
			$this->db->query('CREATE TABLE sfach SELECT * FROM sfac WHERE numero="0"');
		}
		
		if (!$this->db->table_exists('sitemsh')) {
			$this->db->query('CREATE TABLE sitemsh SELECT * FROM sitems WHERE numa="0"');
		}
		
		$dbprefac = $this->db->escape($prefactura);
		$campos   = 'tipo_doc,numero,fecha,vence,vd,cod_cli,sclisucu,rifci,nombre,direc,dire1,orden,referen,iva,inicial,totals,totalg,status,observa,observ1,devolu,cajero,almacen,peso,factura,pedido,usuario,estampa,hora,transac,nfiscal,zona,ciudad,comision,pagada,sepago,dias,fpago,comical,exento,tasa,reducida,sobretasa,montasa,monredu,monadic,notcred,fentrega,fpagom,fdespacha,udespacha,maqfiscal,dmaqfiscal,nromanual,fmanual,reiva,creiva,freiva,ereiva,vexenta,id,certificado,maestra,entregado,comiadi,upago,manual,reparto,embalada,fembalada,rcobro,descuento,descu1,descu2,descu3,pagacon,basecomi,repcob,bultos,entregable,spre,prepara,imprepa,mandatario,totalcana,renglones,reduiva,rebamonto,fprepa,fimpre,servicio,estado,llevar,tipo,cubierto,cuentas,guia,unidades,envmail,tipofac,snteu,comidoc,ivad,iniciald,totalsd,totalgd,comicald,exentod,tasad,reducidad,sobretasad,montasad,monredud,monadicd,reivad,comiadid,pagacond,basecomid,dolarcambio,fprevisada,moneda,cambio,dolar,zonares,bloquea';
		$this->db->query("INSERT INTO sfach (${campos}) SELECT ${campos} FROM sfac WHERE numero=${dbprefac}");
		$campos = 'tipoa,numa,codigoa,desca,cana,preca,tota,iva,fecha,vendedor,costo,ultimo,pos,pvp,comision,cajero,mostrado,usuario,estampa,hora,transac,despacha,flote,precio4,detalle,fdespacha,udespacha,id,combo,descuento,descu,lote,bonifica,id_sfac,recurso,upago,contrato,cuenta,servicio,barra,comanda,precad,totad,costod,ultimod,pvpd,mostradod,precio4d,dolarcambio';
		$this->db->query("INSERT INTO sitemsh (${campos}) SELECT ${campos} FROM sitems WHERE numa=${dbprefac}");

		// Elimina la cuenta
		$this->db->query("DELETE FROM sitems WHERE numa  =".$dbprefac);
		$this->db->query("DELETE FROM sfac   WHERE numero=".$dbprefac);

		echo $idsnte;
	}

	//******************************************************************
	// Cambio del Cliente
	function camcli($id = 0, $idcli = 0 ){
		$mSQL = 'SELECT cliente cod_cli, rifci, nombre, dire11 direc, dire12 dire1 FROM scli WHERE id='.$this->db->escape($idcli);
		$scli = $this->datasis->damereg($mSQL);
		$this->db->where('id',$id);
		$this->db->update('sfac',$scli);
		
		echo 'Cambio de Cliente '.$id;
	}

	//******************************************************************
	// Fusionar Cuentas 
	function fusiona( $id = 0 ){
		$destino = strtoupper(trim($this->input->post('destino')));
		$zonar   = $this->input->post('zonar');
		$dbid    = $this->db->escape($id);
		$dbzonar = $this->db->escape($zonar);

		$mSQL   = '
			SELECT numero, orden, zonares, id 
			FROM sfac 
			WHERE id='.$dbid;
		$origen = $this->datasis->damereg($mSQL); 

		if ( $origen['orden'] == $destino && $origen['zonares'] == $zonar ){
			echo 'Las mesas destino y origen son la misma '.$origen['orden'].'/'.$destino.'  '.$origen['zonares'].'/'.$zonar;
			return true;
		} 
		// Busca si la mesa destino esta abierta
		$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sfac WHERE orden="'.$destino.'" AND mid(numero,1,1)="_" AND zonares='.$dbzonar);
		if ( $esta == 0 ){
			$mSQL = '
				UPDATE sfac 
				SET orden="'.$destino.'", zonares='.$dbzonar.' 
				WHERE tipo_doc="F" AND numero='.$this->db->escape($origen['numero']);
				
			$this->db->query($mSQL);
			logusu('SFAC',"Cambio de mesa ".$destino.'/'.$zonar.' Cuenta origen: '.$origen['numero'].' Mesa '.$origen['orden'].'/'.$origen['zonares']);
		} else {
			// Repalda la fusionada
			if (!$this->db->table_exists('sfach')) 
				$this->db->query('CREATE TABLE sfach SELECT * FROM sfac WHERE numero="0"');

			if (!$this->db->table_exists('sitemsh')) 
				$this->db->query('CREATE TABLE sitemsh SELECT * FROM sitems WHERE numa="0"');

			$prefac = $this->datasis->dameval('SELECT numero FROM sfac WHERE id=?',$origen['id']);
			$campos = 'tipo_doc,numero,fecha,vence,vd,cod_cli,sclisucu,rifci,nombre,direc,dire1,orden,referen,iva,inicial,totals,totalg,status,observa,observ1,devolu,cajero,almacen,peso,factura,pedido,usuario,estampa,hora,transac,nfiscal,zona,ciudad,comision,pagada,sepago,dias,fpago,comical,exento,tasa,reducida,sobretasa,montasa,monredu,monadic,notcred,fentrega,fpagom,fdespacha,udespacha,maqfiscal,dmaqfiscal,nromanual,fmanual,reiva,creiva,freiva,ereiva,vexenta,id,certificado,maestra,entregado,comiadi,upago,manual,reparto,embalada,fembalada,rcobro,descuento,descu1,descu2,descu3,pagacon,basecomi,repcob,bultos,entregable,spre,prepara,imprepa,mandatario,totalcana,renglones,reduiva,rebamonto,fprepa,fimpre,servicio,estado,llevar,tipo,cubierto,cuentas,guia,unidades,envmail,tipofac,snteu,comidoc,ivad,iniciald,totalsd,totalgd,comicald,exentod,tasad,reducidad,sobretasad,montasad,monredud,monadicd,reivad,comiadid,pagacond,basecomid,dolarcambio,fprevisada,moneda,cambio,dolar,zonares,bloquea';
			$this->db->query("INSERT INTO sfach (${campos}) SELECT ${campos} FROM sfac WHERE tipo_doc='F' AND numero=?",$prefac);
			$campos = 'tipoa,numa,codigoa,desca,cana,preca,tota,iva,fecha,vendedor,costo,ultimo,pos,pvp,comision,cajero,mostrado,usuario,estampa,hora,transac,despacha,flote,precio4,detalle,fdespacha,udespacha,id,combo,descuento,descu,lote,bonifica,id_sfac,recurso,upago,contrato,cuenta,servicio,barra,comanda,precad,totad,costod,ultimod,pvpd,mostradod,precio4d,dolarcambio';
			$this->db->query("INSERT INTO sitemsh (${campos}) SELECT ${campos} FROM sitems WHERE tipoa='F' AND numa=?",$prefac);

			$dest = $this->datasis->damereg('SELECT id, numero FROM sfac WHERE tipo_doc="F" AND orden="'.$destino.'" AND mid(numero,1,1)="_" AND zonares='.$dbzonar);
			$mSQL = '
				UPDATE sitems 
				SET numa = "'.$dest['numero'].'", id_sfac='.$dest['id'].' 
				WHERE tipoa="F" AND numa='.$this->db->escape($origen['numero']);

			$this->db->query($mSQL);
			$this->db->query('DELETE FROM sfac WHERE id='.$this->db->escape($origen['id'])); 
			$this->totalizasfac($dest['numero']);
			logusu('SFAC',"Fusion mesa ".$destino.'/'.$zonar.' Cuenta origen: '.$origen['numero'].' Mesa '.$origen['orden'].'/'.$origen['zonares']);
		}
		echo 'Cambio de Mesa exitoso '.$destino;
	}

	//******************************************************************
	// Fusionar Cuentas 
	function bono( $id = 0 ){
		$nbono   = strtoupper(trim($this->input->post('nbono')));
		$dbid    = $this->db->escape($id);

		$mSQL   = '
			SELECT numero, orden, zonares, aplicadesc, id
			FROM sfac 
			WHERE MID(numero,1,1)="_" AND id='.$dbid;
		$origen = $this->datasis->damereg($mSQL); 

		if ( empty($origen) ){
			echo 'El bono no es aplicable a la factura';
			return true;
		}

		if ( $origen['aplicadesc']  ){
			echo 'Bono ya aplicado, no se puede cambiar nada';
			return true;
		}

		$fbono = $this->datasis->damereg('SELECT * FROM restbono WHERE factura="'.$origen['numero'].'" AND numero!='.$nbono);
		if (!empty($fbono)){
			echo 'El bono ('.$nbono.') no esta aplicado a la factura '.$origen['numero'];
			return true;
		}

		//Busca si quiere desligar el bonos
		$bono = $this->datasis->damereg('SELECT * FROM restbono WHERE factura="'.$origen['numero'].'" AND numero='.$nbono);
		if (!empty($bono)){
			// Desasocia el bono a la cuenta
			$this->db->query('UPDATE restbono SET factura="" WHERE id='.$bono['id']);
			$this->db->query('UPDATE sfac SET descutot=0, aplicadesc=0  WHERE id='.$origen['id']);
			echo 'El bono ('.$nbono.') se desaplico de la cuenta ('.$origen['numero'].')';
			return true;
		}

		//Busca el bono en la tabla de bonos
		$bono = $this->datasis->damereg('SELECT * FROM restbono WHERE factura="" AND numero='.$nbono);
		if ( empty($bono) ){
			echo 'El bono no se encontro o ya fue utilizado';
			return true;
		}

		//Busca el bono en la tabla de bonos
		$tiene = $this->datasis->damereg('SELECT * FROM restbono WHERE factura="'.$origen['numero'].'" AND numero='.$nbono);

		if ( !empty($tiene) ){
			echo 'Esa cuenta ya tiene asociado el bono '.$tiene['numero'];
			return true;
		}

		// Asocia el bono a la cuenta
		$this->db->query('UPDATE restbono SET factura="'.$origen['numero'].'" WHERE id='.$bono['id']);
		
		// Actualiza la cuenta
		$montob = $bono['montod']*$this->datasis->tasafecha('','oficial');;
		$this->db->query('UPDATE sfac SET descutot="'.$montob.'" WHERE id='.$origen['id']);

		echo 'Bono '.$nbono.' asociado a la cuenta '.$origen['numero'];
	}



	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false, $xmes = 'true' ){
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
			'editoptions'   => '{ size:3, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.numero !== undefined){
					if(aData.tipo_doc=="X"){
						tips = "Documento Anulada";
					}else if(aData.numero.substr(0, 1) == "_" && aData.tipo_doc=="F"){
						if(aData.bloquea=="S"){
							tips = "Mesa en proceso de cobro";
						}else{
							tips = "Mesa Abierta";
						}
					}else if(aData.numero.substr(0, 1) == "_" && aData.tipo_doc=="D"){
						tips = "Devolucion Pendiente";
					}else if(aData.tipo_doc=="D"){
						tips = "Devolucion";
					}else if(aData.tipo_doc=="F"){
						tips = "Factura guardada";
					}else{
						tips = aData.tipo_doc;
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 65,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('zonares');
		$grid->label('Zona Rest');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'stype'         => "'text'",
		));


		$grid->addField('orden');
		$grid->label('Mesa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 10 }',
		));

		$mSQL = "SELECT vendedor, concat( vendedor, ' ',TRIM(nombre)) nombre FROM vend WHERE tipo!='I' ORDER BY nombre ";
		$avende  = $this->datasis->llenajqselect($mSQL, true );

		$grid->addField('vd');
		$grid->label('Mesero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,   //$xmes,
			'width'         => 50,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ value: '.$avende.',  style:"width:200px"}',
			'stype'         => "'text'",
		));

		$grid->addField('estado');
		$grid->label('Estado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 65,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 12 }',
		));

		$sfacfecha=$this->datasis->traevalor('SFACAMBFECHA','Permitir cambiar la Fecha de facturas a Credito (S/N)');
		if( $sfacfecha == 'S' ){
			$grid->addField('fecha');
			$grid->label('Fecha');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 75,
				'align'         => "'center'",
				'edittype'      => "'text'",
				'editrules'     => '{ required:true,date:true}',
				'formoptions'   => '{ label:"Fecha" }',
			));

		} else {
			$grid->addField('fecha');
			$grid->label('Fecha');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'width'         => 75,
				'align'         => "'center'",
				'edittype'      => "'text'",
				'editrules'     => '{ required:true,date:true}',
				'formoptions'   => '{ label:"Fecha" }',
			));
		}

		$grid->addField('nfiscal');
		$grid->label('No.Fiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 65,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 12 }',
		));

		$grid->addField('totalg');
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

		$grid->addField('cod_cli');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 170,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));

		$grid->addField('referen');
		$grid->label('Ref.');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.referen !== undefined){
					if(aData.referen=="P"){
						tips = "Pendiente";
					}else if(aData.referen=="E"){
						tips = "Contado en Efectivo";
					}else if(aData.referen=="M"){
						tips = "Mixto";
					}else{
						tips = aData.referen;
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('totals');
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

		$grid->addField('iva');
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


		$grid->addField('almacen');
		$grid->label('Almac&eacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 4 }',
		));

/*
		$grid->addField('exento');
		$grid->label('Exento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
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
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

*/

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
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));


		$grid->addField('transac');
		$grid->label('Transacci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
			'formatter'     => 'ltransac'
		));


/*
		$grid->addField('entregado');
		$grid->label('Entregado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $xmes,
			'width'         => 75,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false, date:true}',
			'formoptions'   => '{ label:"Fecha de Entrega" }'
		));

		$grid->addField('manual');
		$grid->label('Manual');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

*/
		$grid->addField('maqfiscal');
		$grid->label('Maq.Fiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,  //$xmes,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 20 }',
		));

		$grid->addField('dmaqfiscal');
		$grid->label('Devolu.M.Fiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,  //$xmes,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:15, maxlength: 20 }',
		));

		$grid->addField('bloquea');
		$grid->label('Bloquear');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ value: {"S":"Bloquear", "N":"Liberar"}, style:"width:100px"}',
			'stype'         => "'text'",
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

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('285');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if(id){
					var ret = $(gridId1).jqGrid(\'getRowData\',id);
					if(ret.tipo_doc=="F" && ret.referen!="P"){
						$("#bdevolu").show();
						$("#nccob").show();
					}else{
						$("#bdevolu").hide();
						$("#nccob").hide();
					}
				
					if(ret.referen=="P" && ret.numero.substr(0,1)=="_"){
						$("#bcobro").show();
						$("#bsnte").show();
						$("#bccli").show();
						$("#bccred").show();
						$("#bpropi").show();
						$("#bccont").show(); 
						$("#bfusion").show(); 
						$("#bbono").show();
					}else{
						$("#bcobro").hide();
						$("#bsnte").hide();
						$("#bccli").hide();
						$("#bccred").hide();
						$("#bpropi").hide();
						$("#bccont").hide(); 
						$("#bfusion").hide(); 
						$("#bbono").hide();
					}
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							if ( msg.substring(0,5) == "email" ){
								$("#bcorreo").show();
							} else {
								$("#bcorreo").hide();
							}
							$("#ladicional").html(msg);
						}
					});
				}
			}
		');

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.numero !== undefined){
					if(aData.tipo_doc == "X"){
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#C90623" });
					}else if(aData.numero.substr(0, 1) == "_"){
						if(aData.bloquea == "S"){
							$(this).jqGrid( "setCell", rid, "tipo_doc","", { background:"#2BFF00" });
						}else{
							$(this).jqGrid( "setCell", rid, "tipo_doc","", { background:"#FFDD00" });
						}
						$(this).jqGrid( "setCell", rid, "orden","", {color:"#FFFFFF", background:"#0C630C", "font-weight":"bold" });
					}else if(aData.numero.substr(0, 1) == "M"){
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#B43104" });
					}
				}
				if(aData.nfiscal !== undefined && aData.nfiscal !== null) {
					var nfiscal = aData.nfiscal.trim();
					if( nfiscal=="" && aData.numero.substr(0, 1)!="_" ) {
						$(this).jqGrid( "setCell", rid, "numero","", {color:"#0808F8" });
					}
				}
			}
		');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width:450, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width:450, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons

		//$grid->setEdit(  true);
		$grid->setEdit(  $this->datasis->sidapuede('SFAC','MODIFICA%') || $this->datasis->sidapuede('SFAC','SFACMODI%'));
		$grid->setAdd(   $this->datasis->sidapuede('SFAC','INCLUIR%' ));
		$grid->setDelete($this->datasis->sidapuede('SFAC','BORR_REG%') || $this->datasis->sidapuede('SFAC','SFACANU%'));
		$grid->setSearch($this->datasis->sidapuede('SFAC','BUSQUEDA%'));

		$grid->setRowNum(30);
		$grid->setBarOptions('addfunc: sfacadd, editfunc: sfacedit, delfunc: sfacdel, viewfunc: sfacshow');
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
	// Guarda la Informacion
	function setData(){
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$check  = 0;
		$fecha  = '';

		unset($data['oper']);
		unset($data['id']);
		if($id>0){
			if($oper == 'edit'){
				$this->load->library('validation');

				$row = $this->datasis->damerow("SELECT tipo_doc, numero, vd, transac, cod_cli AS cliente, fecha, nfiscal, referen, factura, totals, referen, entregado FROM sfac WHERE id=${id}");
				if(empty($row)){
					echo 'Registro no encontrado';
					return false;
				}

				$referen    = trim($row['referen']);
				$tipo_doc   = trim($row['tipo_doc']);
				if($tipo_doc=='X'){
					echo 'Registro anulado, no se puede modificar';
					return false;
				}

				$dbtipo_doc = $this->db->escape($tipo_doc);
				$dbnumero   = $this->db->escape($row['numero']);
				$dbtransac  = $this->db->escape($row['transac']);

				$posibles=array('nfiscal','bloquea');

				$fechavalida = false;

				foreach($data as $ind=>$val){
					if(!in_array($ind,$posibles)){
						echo 'Campo no permitido ('.$ind.')';
						return false;
					}
				}

				if($referen=='P'){
					if(isset($data['nfiscal']))    $data['nfiscal']   = '';
					if(isset($data['maqfiscal']))  $data['maqfiscal'] = '';
					if(isset($data['dmaqfiscal'])) $data['dmaqfiscal']= '';
				}

				$this->db->where('id', $id);
				$this->db->update('sfac', $data);

				$numero  = $row['numero'];
				$vd      = $data['vd'];
				$doc     = ($tipo_doc=='D')? 'Devolucion' : 'Factura';
				$totneto = $row['totals'];

				$control = (isset($data['nfiscal']))? $data['nfiscal'] : '';


				logusu('sfac',"${doc} ${tipo_doc}${numero} MODIFICADA, Control: ${control}, Subtotal: ${totneto}, id=${id}");
				echo 'Registro Modificado';
			}elseif($oper == 'del'){
				echo 'Deshabilitado';
			}
		}
	}


	//******************************************************************
	//Definicion del Grid y la Forma
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('Doc.');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'editable'      => "'false'",
			'width'         => 65,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('codigoa');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 15 }',
		));


		$grid->addField('desca');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 40 }',
		));


		$grid->addField('cana');
		$grid->label('Cantidad');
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
			'width'         => 85,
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
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));
/*
		$grid->addField('costo');
		$grid->label('Costo');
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
*/
		$grid->addField('iva');
		$grid->label('IVA');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


/*
		$grid->addField('despacha');
		$grid->label('Despacha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));


		$grid->addField('pvp');
		$grid->label('Precio 1');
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
		$grid->label('Precio 4');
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

		$grid->addField('detalle');
		$grid->label('Instrucciones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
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
		$grid->setHeight('190');
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');
		$grid->setMultiSelect(true);

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(1000);
		$grid->setShrinkToFit('false');

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				var preca   = Number(aData.preca);
				var precio4 = Number(aData.precio4)*100/(100+Number(aData.iva));
				var costo   = Number(aData.costo);

				if(costo > preca){
					$(this).jqGrid( "setCell", rid, "preca","", {color:"#FFFFFF", background:"#C90623" });
				}else if(precio4-preca>0.02 && preca>costo){
					$(this).jqGrid( "setCell", rid, "preca","", {color:"#000000", background:"#FFDD00" });
				}
			}
		');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdatait/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	function getdata(){
		$grid = $this->jqdatagrid;
		// Saca la zona del mesonero
		$mesonero = $this->secu->getvendedor();
		$zonares = $this->datasis->dameval('SELECT zonares FROM vend WHERE vendedor="'.$mesonero.'"');

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sfac');
		
		$dia = $this->datasis->dameval('SELECT MAX(fecha) FROM sfac ');

		if (empty($zonares)){
			$mWHERE[] = array('<>', 'zonares', '', '' );
		} else {
			$mWHERE[] = array('=', 'zonares', $zonares, $zonares );
		}

		$response   = $grid->getData('sfac', array(array()), array(), false, $mWHERE, 'MID(numero,1,1) desc, zonares, orden', 'ASC' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Enviar productos a otra mesa
	function borrait(){
		$this->rapyd->load('dataform');
		$ids  = $this->input->post('ids');
		$edit = new DataForm($this->url.'borrait/process');

		$htmltabla = "";
		$idfac     = 0;

		if( empty($_POST)){ 
			echo '<p style="text-align:center"><h1>Seleccione los productos que desea borrar.</h1>'.$edit->_status.'</p>';
			return false;
		}

		$idst = '';
		$i    = 0;
		if(is_array($ids)){
			$idst = implode(',',$ids);
			$this->rapyd->load('dataform');
			$sql="
				SELECT c.id, a.id id_sitems,
					b.codigo,b.descrip AS desca,a.detalle,a.preca,a.cana,c.numero, c.tipo_doc, 
					c.referen, c.id, c.orden, c.zonares
				FROM sitems AS a
				JOIN sinv   AS b ON a.codigoa=codigo
				JOIN sfac   AS c ON a.id_sfac=c.id
				JOIN scli   AS d ON c.cod_cli=d.cliente
				WHERE a.cana>0 AND a.id IN (${idst})";

			$rowval = $this->datasis->dameareg($sql);

			if(empty($rowval)){
				echo '<p style="text-align:center">Los registros no estan disponibles.</p>';
				return false;
			}

			if($rowval[0]['referen']!='P'){
				echo '<p style="text-align:center">Cuenta ya cobrada.</p>';
				return false;
			}

			if($rowval[0]['cana'] < 0){
				echo '<p style="text-align:center">La cantidad es negativa.</p>';
				return false;
			}

			$htmltabla="
			<table width='100%' style='background-color:#FBEC88;text-align:left;font-size:12px;'>
				<caption style='font-size:16pt;'>Mesa: ".$rowval[0]['orden'].' Zona: '.$rowval[0]['zonares']."</b></caption>
				<tr style='background:#A52A2A;color:white;'>
					<th style='width:60pt;'>C&oacute;digo</th>
					<th>Descripcion</th>
					<th style='width:60pt;'>Cantidad</th>
				</tr>
			";

			$numa = $this->datasis->dameval('SELECT numa FROM sitems WHERE id IN ('.$idst.') LIMIT 1');
			$i    = 0;
			$mSQL = 'SELECT codigoa, sum(cana) cana FROM sitems WHERE numa="'.$numa.'" GROUP BY codigoa';
			$hai  = $this->datasis->dameareg($mSQL);
			$hay  = [];
			foreach($hai AS $meco){
				$hay[$meco['codigoa']] = $meco['cana'];
			}
			//var_dump($hay);die();
			$idst = '';
			foreach($rowval as $row){
				// Revisa si puede devolver
				if ($hay[$row['codigo']] >= $row['cana']){
					$htmltabla .= "
					<tr>
						<td><b>".htmlspecialchars($row['codigo'])."</b></td>
						<td>".htmlspecialchars($row['desca'].' '.$row['detalle'])."</b></td>
						<td align='right'><b>".nformat($row['cana'])."</b></td>
					</tr>";
					if ($i==0)
						$idst .= $row['id_sitems'];
					else
						$idst .= ','.$row['id_sitems'];
					$i++;
					$hay[$row['codigo']] = $hay[$row['codigo']]-1;
				} 
			}

			$htmltabla .= "
			</table>";
			$idfac = $rowval[0]['id'];

			if($i==0){
				echo '<h1>No hay productos para devolver</h1>';
				return false;
			}
		}

		$edit->tablafo = new containerField('tablafo',$htmltabla);

		$edit->lineas = new hiddenfield('', 'lineas');
		$edit->lineas->insertValue=$idst;

		$edit->build_form();

		if($edit->on_success()){
			$msj   = '';
			$rt    = false;
			$items = $edit->lineas->newValue;

			if(!empty($items) ){
				//REVERSAR LAS LINEAS Y LAS COMANDAS
				$mSQL = '
					SELECT a.*, b.zonares, b.orden mesa 
					FROM sitems a 
					JOIN sfac b ON a.numa=b.numero AND a.tipoa=b.tipo_doc 
					WHERE a.id IN ('.$items.')';

				$devolu = $this->datasis->dameareg($mSQL);
				foreach($devolu AS $data){
					$data['cana']    = -1*$data['cana']; 
					$data['tota']    = -1*$data['tota']; 
					$data['totad']   = -1*$data['totad']; 
					$data['cajero']  = $this->secu->getcajero();
					$data['usuario'] = $this->session->userdata('usuario');
					$data['estampa'] = Date('Ymd'); 
					$data['hora']    = Date('H:i:s');
					$data['comanda'] = '0'; 

					$zr   = $data['zonares']; 
					$mesa = $data['mesa']; 

					unset($data['zonares']); 
					unset($data['mesa']); 
					unset($data['id']); 
					$this->db->insert('sitems',$data);
					$id_sitems = $this->db->insert_id();

					// Crea la comanda
					$coma = [];
					$coma['numa']      = $data['numa']; 
					$coma['codigoa']   = $data['codigoa'];
					$coma['desca']     = $data['desca'];
					$coma['cana']      = $data['cana'];
					$coma['preca']     = $data['preca'];
					$coma['tota']      = $data['tota'];
					$coma['iva']       = $data['iva'];
					$coma['fecha']     = $data['fecha'];
					$coma['vendedor']  = $data['vendedor'];
					$coma['cajero']    = $data['cajero'];
					$coma['estampa']   = $data['estampa'];
					$coma['hora']      = $data['hora'];
					$coma['detalle']   = $data['detalle'];
					$coma['recurso']   = $data['recurso'];
					$coma['servicio']  = $data['servicio'];
					$coma['cuenta']    = $data['cuenta'];
					$coma['comanda']   = $data['comanda'];
					$coma['precad']    = $data['precad'];
					$coma['totad']     = $data['totad'];
					$coma['zonares']   = $zr;
					$coma['mesa']      = $mesa;
					$coma['id_sfac']   = $data['id_sfac'];
					$coma['id_sitems'] = $id_sitems;
					$this->db->insert('comandas',$coma);
				}

				$rt=array(
					'status' => 'A',
					'mensaje'=> 'Consumos eliminados ',
					'pk'     => null
				);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Error',
					'pk'     =>null
				);
			}
			echo json_encode($rt);
			return true;
		} else {
			//echo $edit->_status;
			if($edit->on_show()) echo $edit->output;
		}
	}


	//******************************************************************
	// Enviar productos a otra mesa
	function enviaramesa(){
		$this->rapyd->load('dataform');
		$ids  = $this->input->post('ids');
		$edit = new DataForm($this->url.'enviaramesa/process');

		$htmltabla = "";
		$idfac     = 0;

		if( empty($_POST)){ //$edit->_status == 'create'){
			echo '<p style="text-align:center"><h1>Seleccione los productos a enviar.</h1>'.$edit->_status.'</p>';
			return false;
		}

		$idst = '';
		if(is_array($ids)){
			$idst = implode(',',$ids);
			$this->rapyd->load('dataform');
			$sql="
				SELECT c.id, a.id id_sitems,
					b.codigo,b.descrip AS desca,a.detalle,a.preca,a.cana,c.numero, c.tipo_doc, 
					c.referen, c.id, c.orden, c.zonares
				FROM sitems AS a
				JOIN sinv   AS b ON a.codigoa=codigo
				JOIN sfac   AS c ON a.id_sfac=c.id
				JOIN scli   AS d ON c.cod_cli=d.cliente
				WHERE a.id IN (${idst})";

			$rowval = $this->datasis->dameareg($sql);

			if(empty($rowval)){
				echo '<p style="text-align:center">Los registros no estan disponibles.</p>';
				return false;
			}

			if($rowval[0]['referen']!='P'){
				echo '<p style="text-align:center">Cuenta ya cobrada.</p>';
				return false;
			}

			if($rowval[0]['cana'] < 0){
				echo '<p style="text-align:center">La cantidad es negativa.</p>';
				return false;
			}

			$htmltabla="
			<table width='100%' style='background-color:#FBEC88;text-align:left;font-size:12px;'>
				<caption style='font-size:16pt;'>Mesa origen: ".$rowval[0]['orden'].' Zona: '.$rowval[0]['zonares']."</b></caption>
				<tr style='background:#A52A2A;color:white;'>
					<th style='width:60pt;'>C&oacute;digo</th>
					<th>Descripcion</th>
					<th style='width:60pt;'>Cantidad</th>
				</tr>
			";

			$numa = $this->datasis->dameval('SELECT numa FROM sitems WHERE id IN ('.$idst.') LIMIT 1');
			$i    = 0;
			$mSQL = 'SELECT codigoa, sum(cana) cana FROM sitems WHERE numa="'.$numa.'" GROUP BY codigoa';
			$hai  = $this->datasis->dameareg($mSQL);
			$hay  = [];
			foreach($hai AS $meco){
				$hay[$meco['codigoa']] = $meco['cana'];
			}
			//var_dump($hay);die();
			$idst = '';
			foreach($rowval as $row){
				// Revisa si puede devolver
				if ($hay[$row['codigo']] >= $row['cana']){
					$htmltabla .= "
					<tr>
						<td><b>".htmlspecialchars($row['codigo'])."</b></td>
						<td>".htmlspecialchars($row['desca'].' '.$row['detalle'])."</b></td>
						<td align='right'><b>".nformat($row['cana'])."</b></td>
					</tr>";
					if ($i==0)
						$idst .= $row['id_sitems'];
					else
						$idst .= ','.$row['id_sitems'];
					$i++;
					$hay[$row['codigo']] = $hay[$row['codigo']]-1;
				} 
			}

			$htmltabla .= "
			</table>";
			$idfac = $rowval[0]['id'];
			if($i==0){
				echo '<h1>No hay productos para enviar</h1>';
				return false;
			}
		}

		$edit->tablafo = new containerField('tablafo',$htmltabla);
			
		$edit->mesa = new dropdownField('Enviar a la mesa', 'mesa');
		$edit->mesa->option('','Seleccionar');
		$edit->mesa->options('SELECT id, CONCAT(zonares," ",orden) nombre FROM sfac WHERE MID(numero,1,1)="_" AND tipo_doc="F" AND id <> '.$idfac.' ORDER BY zonares,orden');
		$edit->mesa->style='width:150px;white-space:nowrap;';

		$edit->lineas = new hiddenfield('', 'lineas');
		$edit->lineas->insertValue=$idst;

		$edit->build_form();

		if($edit->on_success()){
			$msj   = '';
			$rt    = false;
			$mesa  = $edit->mesa->newValue;
			$items = $edit->lineas->newValue;

			if(!empty($mesa) ){
				// Traer los datos de la mesa nueva
				$destino = $this->datasis->dameval('SELECT numero FROM sfac WHERE id='.$mesa);
				$mSQL = 'UPDATE sitems SET numa="'.$destino.'", id_sfac='.$mesa.' WHERE id IN ('.$items.')';
				$this->db->query($mSQL);
				$rt=array(
					'status' => 'A',
					'mensaje'=> 'Cansumos trasladados '.$mSQL,
					'pk'     => null
				);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Error',
					'pk'     =>null
				);
			}
			echo json_encode($rt);
			return true;
		} else {
			if($edit->on_show()) echo $edit->output;
		}
	}

	//******************************************************************
	//
	function instalar(){
		parent::__construct();
		// Arregla la longitud de la orden
		//$this->db->query('ALTER TABLE comandas CHANGE COLUMN mesa mesa VARCHAR(10) AFTER zonares');
/*
		$campos = $this->db->field_data('sfac');
		foreach ($campos as $campo){
			if ($campo->name = 'orden')
		} 
*/
	}
/*
* Arreglar precios cuando cambian en medio de la jornada
SELECT  b.base1, a.* FROM 
sitems a JOIN sinv b ON a.codigoa = b.codigo 
#SET a.preca = b.base1, a.tota = b.base1*a.cana
WHERE MID(numa,1,1) = '_' AND a.preca < b.base1

*/
}
?>
