<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Fpcm extends Controller {
	var $mModulo = 'FPCM';
	var $titp    = 'Propuesta Comercial';
	var $tits    = 'Propuesta Comercial';
	var $url     = 'ventas/fpcm/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'FPCM', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'19Y','titulo'=>'Propuesta Comercial','mensaje'=>'Propuesta Comercial','panel'=>'TRANSACCIONES','ejecutar'=>'ventas/fpcm','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"fimprime",   "img"=>"assets/default/images/print.png",	"alt" => "Imprimir", 		"label"=>"Imprimir"));
		$grid->wbotonadd(array("id"=>"fimprimp",   "img"=>"assets/default/images/print.png",	"alt" => "Amortizacion", 	"label"=>"Amortización"));
		$grid->wbotonadd(array("id"=>"ffactura",   "img"=>"images/RedoGreen.png", 			"alt" => "Convertir en FC",	"label"=>"Convertir en FC"));
		$grid->wbotonadd(array("id"=>"fctipo",    "img"=>"images/editar.png", 				"alt" => "Cambiar Tipo", 	"label"=>"Cambiar Tipo"));
		$grid->wbotonadd(array("id"=>"fplaca",    "img"=>"images/camion.png", 				"alt" => "Asignar Placa", 	"label"=>"Asignar Placa"));
		if($this->datasis->sidapuede('FPCMOTR','autoriza%')){
			$grid->wbotonadd(array("id"=>"fautoriza", "img"=>"assets/default/images/check.png",	"alt" => "Autoriza sin interés", "label"=>"Autoriza sin interés"));
		}
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'ffact'  ,  'title'=>'Convertir en factura'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro'),
			array('id'=>'scliexp', 'title'=>'Ficha de Cliente' )
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('FPCM', 'JQ');
		$param['otros']       = $this->datasis->otros('FPCM', 'JQ');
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

		/*
		$bodyscript .= $this->jqdatagrid->bsshow('fpcm', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'fpcm', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'fpcm', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('fpcm', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '550', '780' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '550', '780' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		*/
		
		//Wraper de javascript
		//$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);
		
		$bodyscript .= '
		function fpcmadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';
		
		$bodyscript .= '
		function fpcmedit(){
			var id     = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.estatus=="P"){
					mId = id;
					$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
						$("#flag3").text(1);
					});
				}else if(ret.estatus=="F"){
					apprise("La propuesta no se puede modificar porque ya fue facturada.");
				}else if(ret.estatus=="C"){
					apprise("La propuesta no se puede modificar porque ya fue cerrada.");
				}else{
					apprise("La propuesta no se puede modificar porque se encuentra bloqueada..");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';
		
		$bodyscript .= '
		function fpcmshow(){
			var id     = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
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
		function fpcmdel(){
			var id  = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret = $("#newapi'.$grid0.'").getRowData(id);
			if (id)	{
				if(ret.estatus=="P"){
					if(confirm(" Seguro desea eliminar el registro?")){
						$.post("'.site_url($this->url.'validadel').'/"+ret.estatus+"/"+ret.factura, function(data){
							var json = JSON.parse(data);
							if(json.msj!="A"){
								apprise(json.msj);
							}else{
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
						})
					}
				}else if(ret.estatus=="F"){
					apprise("La propuesta no se puede eliminar porque ya fue facturada.");
				}else if(ret.estatus=="C"){
					apprise("La propuesta no se puede eliminar porque ya fue cerrada.");
				}else{
					apprise("La propuesta no se puede eliminar porque se encuentra bloqueada..");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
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
			';
			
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
								$("#nombre").val(r.data.nombre);
								$("#rifci").val(r.data.rifci);
								$("#contrib").val(r.data.tiva);
								$("#direc").val(r.data.direc);
								abreform("C");
								colorscli();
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
		
		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 550, width: 780, modal: true,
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
			autoOpen: false, height: 550, width: 780, modal: true,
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
			autoOpen: false, height: 550, width: 780, modal: true,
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

		//Convertir Factura
		$bodyscript .= '
			$("#ffact").dialog({
				autoOpen: false, height: 550, width: 870, modal: true,  closeOnEscape: false,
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
									if(json.status == "A" ){
										$("#ffact").dialog( "close" );
										$("#newapi'.$grid0.'").trigger("reloadGrid");

										if(x_tipo=="SFAC"){
											window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
										}else if(x_tipo=="SNTE"){
											window.open(\''.site_url('formatos/ver/SNTE').'/\'+json.pk.id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}else if(x_tipo=="SNTERM"){
											window.open(\''.site_url('formatos/ver/SNTERM').'/\'+json.pk.id+"/S", \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
										}

										return true;
									} else {
										apprise(json.mensaje);
									}
								}catch(e){
									$("#ffact").html(r);
								}
							}
						})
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
		$("#ffactura").click(function(){
			x_tipo = "SFAC";
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$("#ffact").dialog({\'title\':"Convertir a Factura"});
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.factura==="" && ret.estatus=="P"){
					if(ret.placa == "" && ret.accion != "F"){
						$.prompt("<h1>El vehiculo de la propuesta no tiene placa</h1>");
					}else{
						$.prompt("<h1>Facturar Presupuesto Nro: <b>"+ret.numero+"</b> </h1>Cliente: <b>"+ret.nombre+"</b><br> ",{
						buttons: { Facturar: 1, "Modificar y Facturar": 2 , Salir: 0},
						submit: function(e,v,m,f){
								if(v == 1){  // Contado
									$.post("'.site_url('ventas/sfac/insertfromsprep/N').'/"+ret.numero+"/create",
									function(data){ // Credito
										$("#ffact").html(data);
										$("#ffact").dialog( "open" );
									});
								}else if(v == 2){
									$.post("'.site_url('ventas/sfac/creafromsprep/N').'/"+ret.numero+"/create",
									function(data){
										$("#ffact").html(data);
										$("#ffact").dialog( "open" );
									});
								}
							}
						});
					}
				}else{
					$.prompt("<h1>La propuesta comercial no se puede facturar</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione una Propuesta Comercial</h1>");
			}
		});';

		$bodyscript .= '
		$("#fimprime").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);

			if (id)	{
				$.post("'.site_url($this->url.'revisavalores').'/"+id+"/"+ret.numero, function(data){
					var json = JSON.parse(data);
					if (json.msj!="A"){
						apprise(json.msj);
					}else{
						'.$this->datasis->jwinopen(site_url('formatos/ver/FPCM/').'/\'+ret.id+\'/id\'').';
					}
				})		
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';
		
		$bodyscript .= '
		$("#fimprimp").click( function(){
			var id	= $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
			var t	= "";
			if (id)	{
				if (confirm("¿Desea ver sólo lo pendiente?")) {
					t = "P";
				} else {
					t = "T"
				}
				$.post("'.site_url($this->url.'revisavalores').'/"+id+"/"+ret.numero, function(data){
					var json = JSON.parse(data);
					if (json.msj!="A"){
						apprise(json.msj);
					}else{
						'.$this->datasis->jwinopen(site_url('formatos/ver/FPCMP/').'/\'+ret.id+\'/id/\'+t+\'\'').';
					}
				})		
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';
		
		//Cambiar status
		$options = array(
			'0' => 'No cambiar',
			'1' => 'Colocar Pendiente',
			'2' => 'Colocar Candado',
			'3' => 'Cerrar Propuesta'
		);
		$flote = form_dropdown('mlote', $options, '0', 'id="mlote"');
		$flote = addslashes($flote);
		$flote = str_replace("\n",'',$flote);
		$bodyscript .= '
		$("#fctipo").click( function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var est = ret.estatus;
				$.prompt(
					"<h1 style=\'text-align: center\'>Actualizaci&oacute;n del estado de la propuesta</h1><br/><div style=\'text-align: center\'>Selecciona el nuevo estado:<br/>'.$flote.'<br/><br/>Clave de Aprobacion: <br/><input type=\'password\' id=\'mclave\' name=\'mclave\' value=\'\' maxlengh=\'20\' size=\'15\' autocomplete=\'off\'></div>",
					{
						buttons: { "Actualizar":true, "Cancelar": false }, focus: 1,
						submit: function(e,v,m,f){
							if(v){
								$.ajax({
									type: "POST",
									url: "'.site_url('ventas/fpcm/actustatus').'",
									dataType: "json",
									data: { nstatus: f.mlote, clave: f.mclave, id: id , eactual: est},
									success: 
									function(data){
										var msj = data.msj;
										alert(msj);
										$("#newapi'.$grid0.'").trigger("reloadGrid");
									}
								});
							}
						}
					}
				);
				
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';
		
		$bodyscript .= '
		$("#fplaca").click( function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var est = ret.estatus;
				$.prompt(
					"<h1 style=\'text-align: center\'>Asignacion de Placa</h1><br/><div style=\'text-align: center\'><br/>Numero de Placa: <br/><input type=\'text\' id=\'mplaca\' name=\'mplaca\' value=\'\' maxlengh=\'10\' size=\'15\' autocomplete=\'off\'></div>",
					{
						buttons: { "Actualizar":true, "Cancelar": false }, focus: 1,
						submit: function(e,v,m,f){
							if(v){
								$.ajax({
									type: "POST",
									url: "'.site_url('ventas/fpcm/asigplaca').'",
									dataType: "json",
									data: { placa: f.mplaca, id: id},
									success: 
									function(data){
										var msj = data.msj;
										alert(msj);
										$("#newapi'.$grid0.'").trigger("reloadGrid");
									}
								});
							}
						}
					}
				);
				
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';
		
		$bodyscript .= '
		$("#fautoriza").click( function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var est = ret.estatus;
				var nro = ret.numero;
				var aut = ret.autoriza;
				
				if(aut == "S"){
					if(confirm("La propuesta ya se encuentra autorizada, ¿Seguro desea desautorizar el registro?")){
						$.prompt(
							"<h1 style=\'text-align: center\'>Autorizar Propuesta Sin Intereses</h1><br/><div style=\'text-align: center\'>Motivo:<br/><textarea id=\'mmotivo\' name=\'mmotivo\' value=\'\' rows=\'2\' cols=\'30\' autocomplete=\'off\'></textarea><br/>Clave de Aprobacion: <br/><input type=\'password\' id=\'mclave\' name=\'mclave\' value=\'\' maxlengh=\'20\' size=\'15\' autocomplete=\'off\'></div>",
							{
								buttons: { "Autorizar":true, "Cancelar": false }, focus: 1,
								submit: function(e,v,m,f){
									if(v){
										$.ajax({
											type: "POST",
											url: "'.site_url('ventas/fpcm/desautorizar').'",
											dataType: "json",
											data: { clave: f.mclave, id: id, numero: nro, motivo: f.mmotivo },
											success: 
											function(data){
												var msj = data.msj;
												alert(msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid");
											}
										});
									}
								}
							}
						);
					}
				}else if(est == "P"){
					$.prompt(
						"<h1 style=\'text-align: center\'>Autorizar Propuesta Sin Intereses</h1><br/><div style=\'text-align: center\'>Motivo:<br/><textarea id=\'mmotivo\' name=\'mmotivo\' value=\'\' rows=\'2\' cols=\'30\' autocomplete=\'off\'></textarea><br/>Clave de Aprobacion: <br/><input type=\'password\' id=\'mclave\' name=\'mclave\' value=\'\' maxlengh=\'20\' size=\'15\' autocomplete=\'off\'></div>",
						{
							buttons: { "Autorizar":true, "Cancelar": false }, focus: 1,
							submit: function(e,v,m,f){
								if(v){
									$.ajax({
										type: "POST",
										url: "'.site_url('ventas/fpcm/autorizar').'",
										dataType: "json",
										data: { clave: f.mclave, id: id, numero: nro, motivo: f.mmotivo },
										success: 
										function(data){
											var msj = data.msj;
											alert(msj);
											$("#newapi'.$grid0.'").trigger("reloadGrid");
										}
									});
								}
							}
						}
					);
				}else{
					$.prompt("<h1>La propuesta debe estar pendiente</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}
	
	//******************************************************************
	// Desautorizar sin interés
	function desautorizar(){
		# Parametros
		$data	= array();
		$id		= intval($this->input->post('id'));
		$clave	= trim($this->input->post('clave'));
		$numero	= trim($this->input->post('numero'));
		$motivo	= trim($this->input->post('motivo'));
		
		# Variables escapadas
		$dbclave = $this->db->escape($clave);
		$dbnumero= $this->db->escape($numero);
		
		# Validaciones
		$mSQL	= 'SELECT valor FROM valores WHERE nombre = "FPCMAUTORIZA"';
		$vclave	= $this->datasis->dameval($mSQL);
		
		if(empty($motivo) || $motivo === ''){
			$data['msj'] = 'El motivo no puede estar vacío.';
		}else if(empty($numero) || $numero === ''){
			$data['msj'] = 'Ocurrió un error interno, contacte a soporte.';
		}else if(empty($vclave) || $vclave === ''){
			$data['msj'] = 'No existe una clave definida en valores. Contacte a soporte.';
		}else if(empty($clave) || $clave === ''){
			$data['msj'] = 'La clave no puede estar vacía.';
		}else if($vclave != $clave){
			$data['msj'] = 'Clave invalida.';
		}else{
			# Revisa que nro exista en fpcma
			$mSQL	= "SELECT COUNT(*) FROM fpcma WHERE numero = ${dbnumero}";
			$hay	= floatval($this->datasis->dameval($mSQL));
			
			if($hay == 0){
				$data['msj'] = 'Ocurrió un error interno, contacte a soporte.';
			}else{
				# Elimina en fpcma
				$mSQL = "DELETE FROM fpcma WHERE numero = ${numero} AND tipo = 'A'";
				$this->db->query($mSQL);
				
				# Desmarca autoriza en fpcm
				$this->db->set('autoriza', 'N');
				$this->db->where('numero', $numero);
				$this->db->update('fpcm');
				
				# Llena tabla fpcma
				$dATA = [
					'numero'	=> trim($numero),
					'motivo'	=> trim($motivo),
					'usuario'	=> $this->session->userdata('usuario'),
					'fecha'		=> date('Y/m/d'),
					'hora'		=> date('H:i:s'),
					'tipo'		=> 'X'
				];
				
				$this->db->insert('fpcma', $dATA);
				
				$data['msj'] = 'Propuesta desautorizada exitosamente.';
			}
		}
		
		# Retorna json
		echo json_encode($data);
	}
	
	//******************************************************************
	// Autoriza sin interés
	function autorizar(){
		# Parametros
		$data	= array();
		$id		= intval($this->input->post('id'));
		$clave	= trim($this->input->post('clave'));
		$numero	= trim($this->input->post('numero'));
		$motivo	= trim($this->input->post('motivo'));
		
		# Variables escapadas
		$dbclave = $this->db->escape($clave);
		$dbnumero= $this->db->escape($numero);
		
		# Validaciones
		$mSQL	= 'SELECT valor FROM valores WHERE nombre = "FPCMAUTORIZA"';
		$vclave	= $this->datasis->dameval($mSQL);
		
		if(empty($motivo) || $motivo === ''){
			$data['msj'] = 'El motivo no puede estar vacío.';
		}else if(empty($numero) || $numero === ''){
			$data['msj'] = 'Ocurrió un error interno, contacte a soporte.';
		}else if(empty($vclave) || $vclave === ''){
			$data['msj'] = 'No existe una clave definida en valores. Contacte a soporte.';
		}else if(empty($clave) || $clave === ''){
			$data['msj'] = 'La clave no puede estar vacía.';
		}else if($vclave != $clave){
			$data['msj'] = 'Clave invalida.';
		}else{
			# Revisa que no esté repetido el registro
			$mSQL	= "SELECT COUNT(*) FROM fpcma WHERE numero = ${dbnumero} AND tipo = 'A'";
			$hay	= floatval($this->datasis->dameval($mSQL));
			
			if($hay > 0){
				$data['msj'] = 'La propuesta ya se encuentra autorizada.';
			}else{
				# Elimina en fpcma
				$mSQL = "DELETE FROM fpcma WHERE numero = ${numero} AND tipo = 'X'";
				$this->db->query($mSQL);
				
				# Llena tabla fpcma
				$dATA = [
					'numero'	=> trim($numero),
					'motivo'	=> trim($motivo),
					'usuario'	=> $this->session->userdata('usuario'),
					'fecha'		=> date('Y/m/d'),
					'hora'		=> date('H:i:s')
				];
				
				$this->db->insert('fpcma', $dATA);
				
				# Marca como autorizado en fpcm
				$this->db->set('autoriza', 'S');
				$this->db->where('numero', $numero);
				$this->db->update('fpcm');
				
				$data['msj'] = 'Propuesta autorizada exitosamente.';
			}
		}
		
		# Retorna json
		echo json_encode($data);
	}
	
	//******************************************************************
	//Asigna placa
	function asigplaca(){
		#Parametros
		$data	= array();
		$id		= intval($this->input->post('id'));
		$placa	= trim($this->input->post('placa'));
		
		#Validaciones
		if(empty($placa)){
			$data['msj'] = 'Placa vacia';
		}else{
			#Valida placa duplicada
			$this->db->where('placa', $placa);
			$filas = $this->db->count_all_results('fpcm');
			if($filas == 0){
				#Asigna placa
				$this->db->set('placa', $placa);
				$this->db->where('id', $id);
				$this->db->update('fpcm');
				$data['msj'] = 'Placa asignada con exito';
			}else{
				$data['msj'] = 'La placa ya existe';
			}
		}
		
		#Retorna json
		echo json_encode($data);
	}
	
	//******************************************************************
	// Actualiza status
	function actustatus(){
		#Parametros
		$data	=array();
		$id		= intval($this->input->post('id'));
		$nstatus= trim($this->input->post('nstatus'));
		$clave	= trim($this->input->post('clave'));
		$eactual= trim($this->input->post('eactual'));
		$coduser= $this->session->userdata('usuario');
		
		#Validaciones
		$data['msj'] = 'Hubo un problema interno. Por favor, solicita soporte técnico.';
		if($nstatus=='0'){
			$data['msj'] = 'Ningún cambio fue aplicado';
		}elseif(empty($clave)){
			$data['msj'] = 'No ingresaste tu clave de aprobación. Por favor, repite la operación e introdúcela para procesar el cambio.';
		}elseif(empty($coduser)){
			$data['msj'] = 'Hubo un problema con el código de usuario. Por favor, solicita soporte técnico.';
		}else{
			$this->db->select('*');
			$this->db->from('fpcmc');
			$this->db->where('coduser',$coduser);
			$this->db->where('clave',$clave);
			$query = $this->db->get();
			
			if($query->num_rows() > 0){
				#Valida permisos y aplica el cambio
				$row 		= $query->row_array();
				$pendiente	= trim($row['pendiente']);
				$candado	= trim($row['candado']);
				$cerrar		= trim($row['cerrar']);
				
				if($nstatus=='1'){
					if($pendiente=='S'){
						#Validaciones para convertir en pendiente
						if($eactual=='F'){
							$data['msj'] = 'El cambio no puede ser procesado. La propuesta ya ha sido facturada.';
						}elseif($eactual=='P'){
							$data['msj'] = 'El cambio no puede ser procesado debido a que la propuesta se encuentra en estado pendiente.';
						}else{
							#Convierte en pendiente
							$this->db->set('estatus', 'P');
							$this->db->where('id', $id);
							$this->db->update('fpcm');
							
							$data['msj'] = 'Los cambios han sido aplicados con éxito.';
						}
					}else{
						$data['msj'] = 'No estás autorizado para realizar esta acción. Contacta a un administrador para obtener permiso.';
					}
				}elseif($nstatus=='2'){
					if($candado=='S'){
						#Validaciones para convertir en candado
						if($eactual=='F'){
							$data['msj'] = 'El cambio no puede ser procesado. La propuesta ya ha sido facturada.';
						}elseif($eactual=='D'){
							$data['msj'] = 'El cambio no puede ser procesado debido a que la propuesta se encuentra en estado candado.';
						}else{
							#Convierte en pendiente
							$this->db->set('estatus', 'D');
							$this->db->where('id', $id);
							$this->db->update('fpcm');
							
							$data['msj'] = 'Los cambios han sido aplicados con éxito.';
						}
					}else{
						$data['msj'] = 'No estás autorizado para realizar esta acción. Contacta a un administrador para obtener permiso.';
					}
				}elseif($nstatus=='3'){
					if($cerrar=='S'){
						if($eactual=='C'){
							$data['msj'] = 'El cambio no puede ser procesado debido a que la propuesta se encuentra cerrada.';
						}else{
							#Convierte en pendiente
							$this->db->set('estatus', 'C');
							$this->db->where('id', $id);
							$this->db->update('fpcm');
							
							$data['msj'] = 'Los cambios han sido aplicados con éxito.';
						}
					}else{
						$data['msj'] = 'No estás autorizado para realizar esta acción. Contacta a un administrador para obtener permiso.';
					}
				}else{
					$data['msj'] = 'Hubo un problema interno. Por favor, solicita soporte técnico.';
				}
			}else{
				$data['msj'] = 'La clave proporcionada no es válida para este usuario.';
			}
		}
		
		#Retorna json
		echo json_encode($data);
	}
	
	//******************************************************************
	// Valida antes de eliminar
	function validadel($tipo,$factura=''){
		$data		= array();
		$tipo 		= trim($tipo);
		$factura	= trim($factura);
		
		if(!empty($factura)){
			$data['msj']= 'La propuesta comercial se encuentra facturada';
		}elseif($tipo=='F'){
			$data['msj']= 'La propuesta comercial tiene estatus facturada';
		}elseif($tipo=='C'){
			$data['msj']= 'La propuesta comercial se encuentra cerrada';
		}else{
			$data['msj']= 'A';
		}
		
		echo json_encode($data);
	}

	//******************************************************************
	// Imprimir Propuesta
	function revisavalores($id,$numero){
		$data		= array();
		$data['msj']= 'A';
		$dbid 		= $this->db->escape($id);
		$dbnumero 	= $this->db->escape($numero);
		
		echo json_encode($data);
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;
		
		$grid->addField('estatus');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));
		
		
		$grid->addField('autoriza');
		$grid->label('Autoriza');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));
		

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


		$grid->addField('vend');
		$grid->label('Vend');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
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


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:45, maxlength: 45 }',
		));


		$grid->addField('rifci');
		$grid->label('Rifci');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 130,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:13, maxlength: 13 }',
		));


		$grid->addField('contrib');
		$grid->label('Contrib');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('vehiculo');
		$grid->label('Vehiculo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('placa');
		$grid->label('Placa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('inicial');
		$grid->label('Inicial');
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


		$grid->addField('importe1');
		$grid->label('Importe1');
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


		$grid->addField('ingreso1');
		$grid->label('Ingreso1');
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


		$grid->addField('pago1');
		$grid->label('Pago1');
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


		$grid->addField('financia1');
		$grid->label('Financia1');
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


		$grid->addField('factmack');
		$grid->label('Factmack');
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


		$grid->addField('setra');
		$grid->label('Setra');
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


		$grid->addField('ingreso2');
		$grid->label('Ingreso2');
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


		$grid->addField('pago2');
		$grid->label('Pago2');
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


		$grid->addField('financia2');
		$grid->label('Financia2');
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


		$grid->addField('subtota');
		$grid->label('Subtota');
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


		$grid->addField('iva1');
		$grid->label('Iva1');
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


		$grid->addField('impuesto1');
		$grid->label('Impuesto1');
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


		$grid->addField('ingreso3');
		$grid->label('Ingreso3');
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


		$grid->addField('pago3');
		$grid->label('Pago3');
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


		$grid->addField('financia3');
		$grid->label('Financia3');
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


		$grid->addField('totafacmack');
		$grid->label('Totafacmack');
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


		$grid->addField('netomack');
		$grid->label('Netomack');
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


		$grid->addField('igt');
		$grid->label('Igt');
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


		$grid->addField('montoigt');
		$grid->label('Montoigt');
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


		$grid->addField('ingreso4');
		$grid->label('Ingreso4');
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


		$grid->addField('pago4');
		$grid->label('Pago4');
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


		$grid->addField('financia4');
		$grid->label('Financia4');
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


		$grid->addField('totpaga1');
		$grid->label('Totpaga1');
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


		$grid->addField('facgastos');
		$grid->label('Facgastos');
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


		$grid->addField('iva2');
		$grid->label('Iva2');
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


		$grid->addField('impuesto2');
		$grid->label('Impuesto2');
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


		$grid->addField('totdft');
		$grid->label('Totdft');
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


		$grid->addField('ingreso5');
		$grid->label('Ingreso5');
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


		$grid->addField('pago5');
		$grid->label('Pago5');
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


		$grid->addField('financia5');
		$grid->label('Financia5');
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


		$grid->addField('reteislr');
		$grid->label('Reteislr');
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


		$grid->addField('montoislr');
		$grid->label('Montoislr');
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


		$grid->addField('reteiva');
		$grid->label('Reteiva');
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


		$grid->addField('montoreteiva');
		$grid->label('Montoreteiva');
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


		$grid->addField('totpaga2');
		$grid->label('Totpaga2');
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


		$grid->addField('seguro');
		$grid->label('Seguro');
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


		$grid->addField('mseguro');
		$grid->label('Mseguro');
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


		$grid->addField('ingreso6');
		$grid->label('Ingreso6');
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


		$grid->addField('pago6');
		$grid->label('Pago6');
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


		$grid->addField('financia6');
		$grid->label('Financia6');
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


		$grid->addField('titulo');
		$grid->label('Titulo');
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


		$grid->addField('ingreso7');
		$grid->label('Ingreso7');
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


		$grid->addField('pago7');
		$grid->label('Pago7');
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


		$grid->addField('financia7');
		$grid->label('Financia7');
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


		$grid->addField('flat');
		$grid->label('Flat');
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


		$grid->addField('mflat');
		$grid->label('Mflat');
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


		$grid->addField('ingreso8');
		$grid->label('Ingreso8');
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


		$grid->addField('pago8');
		$grid->label('Pago8');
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


		$grid->addField('financia8');
		$grid->label('Financia8');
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


		$grid->addField('fprestamo');
		$grid->label('Fprestamo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('nrocuotas');
		$grid->label('Nrocuotas');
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


		$grid->addField('frecuencia');
		$grid->label('Frecuencia');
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


		$grid->addField('cargocobra');
		$grid->label('Cargocobra');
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


		$grid->addField('tasainte');
		$grid->label('Tasainte');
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


		$grid->addField('cuota');
		$grid->label('Cuota');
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


		$grid->addField('totagiro');
		$grid->label('Totagiro');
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
		
		
		$grid->addField('accion');
		$grid->label('Accion');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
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
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		/*
		$grid->setAdd(    $this->datasis->sidapuede('FPCM','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('FPCM','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('FPCM','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('FPCM','BUSQUEDA%'));
		*/
		$grid->setAdd(   true);
		$grid->setEdit(  true);
		$grid->setDelete(true);
		$grid->setSearch(true);
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		
		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.id !== undefined){
					if(aData.estatus == "P"){
						$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#579557" });
					}
					if(aData.estatus == "C"){
						$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#AB5858" });
					}
					if(aData.estatus == "F"){
						$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#567696" });
					}
					if(aData.estatus == "D"){
						$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#C7963C" });
					}
					
					if(aData.autoriza == "N"){
						$(this).jqGrid( "setCell", rid, "autoriza","", {color:"#FFFFFF", background:"#A52A2A" });
					}
					if(aData.autoriza == "S"){
						$(this).jqGrid( "setCell", rid, "autoriza","", {color:"#FFFFFF", background:"#579557" });
					}
				}
			}
		');

		$grid->setBarOptions('addfunc: fpcmadd, editfunc: fpcmedit, delfunc: fpcmdel, viewfunc: fpcmshow');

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
		$mWHERE = $grid->geneTopWhere('fpcm');

		$response   = $grid->getData('fpcm', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM fpcm WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('fpcm', $data);
					echo "Registro Agregado";

					logusu('FPCM',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM fpcm WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM fpcm WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE fpcm SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("fpcm", $data);
				logusu('FPCM',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('fpcm', $data);
				logusu('FPCM',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM fpcm WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM fpcm WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM fpcm WHERE id=$id ");
				logusu('FPCM',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		//$this->rapyd->load('dataedit');
		$this->rapyd->load('dataedit','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
			$("#fprestamo").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		/*
		$edit = new DataEdit('', 'fpcm');
		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');
		*/

		$do = new DataObject('fpcm');
		$do->rel_one_to_many('itfpcm', 'itfpcm', array('numero'=>'numero'));
		$do->rel_one_to_many('fpcmv',  'fpcmv',  'numero');
		$do->rel_one_to_many('itfpcma','itfpcma',array('numero'=>'numero'));

		$edit = new DataDetails('Propuesta', $do);
		$edit->set_rel_title('itfpcm','Amortizacion <#o#>');
		$edit->set_rel_title('fpcmv','Cuotas Variables <#o#>');
		$edit->set_rel_title('itfpcma','Accesorios <#o#>');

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
		
		$edit->accion = new dropdownField('Acci&oacute;n', 'accion');
		$edit->accion->option('V','Venta');
		$edit->accion->option('F','Financiamiento');
		$edit->accion->style = 'width:100px';
		$edit->accion->insertValue = 'V';
		$edit->accion->onchange = 'changeaccion();';

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->style='text-align: center;';

		$vende=$this->secu->getvendedor();
		$edit->vend = new  dropdownField ('Vendedor', 'vend');
		$edit->vend->options('SELECT vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend WHERE tipo!="I" ORDER BY vendedor');
		$edit->vend->style='width:110px;font-size: 5pt;';
		$edit->vend->insertValue=$vende;
		$edit->vend->size = 5;

		/*
		$edit->vend = new inputField('Vend','vend');
		$edit->vend->rule='';
		$edit->vend->size =7;
		$edit->vend->maxlength =5;
		*/

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->rule='required';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='required';
		$edit->nombre->size =42;
		$edit->nombre->maxlength =45;

		$edit->rifci = new inputField('Rifci','rifci');
		$edit->rifci->rule='required';
		$edit->rifci->size =15;
		$edit->rifci->maxlength =13;

		$edit->contrib = new inputField('T.P.','contrib');
		$edit->contrib->rule='required';
		$edit->contrib->style='text-align: center;';
		$edit->contrib->size =2;
		$edit->contrib->maxlength =1;
		
		#***************************************************************
		#SE MODIFICO EL CAMPO DE INPUT A DROP, PARA VOLVER AL INPUT
		#SE DEBE DESCOMENTAR EL INPUT Y COMENTAR EL DROP
		
		/*
		$edit->codigoa = new inputField('Codigo','codigoa');
		$edit->codigoa->rule='required';
		$edit->codigoa->size =15;
		$edit->codigoa->maxlength =15;
		*/
		
		$edit->codigoa = new  dropdownField ('Codigo', 'codigoa');
		$edit->codigoa->option('', 'Selecciones un vehiculo');
		$edit->codigoa->options('SELECT TRIM(codigoa) AS codigoa, CONCAT(codigoa,\' \',vehiculo) vehiculo FROM cfpcm WHERE codigoa != "FINANCIA" ORDER BY codigoa');
		$edit->codigoa->style='width:170px;font-size:0.9em';
		//$edit->codigoa->rule='required';
		$edit->codigoa->onchange = 'cambiavehiculo()';
		
		#FIN MODIFICACION
		#***************************************************************

		$edit->vehiculo = new inputField('Vehiculo','vehiculo');
		$edit->vehiculo->rule='required';
		$edit->vehiculo->size =42;
		$edit->vehiculo->maxlength =100;

		$edit->placa = new inputField('Placa','placa');
		//$edit->placa->rule='required';
		$edit->placa->size =7;
		$edit->placa->maxlength =10;

		$edit->anho = new inputField('Año','anho');
		$edit->anho->rule='';
		$edit->anho->size =4;
		$edit->anho->maxlength =4;

		$edit->color = new inputField('Color','color');
		$edit->color->rule='';
		$edit->color->size =7;
		$edit->color->maxlength =10;
		
		$edit->negocia = new dropdownField('Negociación', 'negocia');
		$edit->negocia->option('','Tipo De Cuota');
		$edit->negocia->option('CONTADO','CONTADO');
		$edit->negocia->option('CREDITO','CREDITO');
		$edit->negocia->style = 'width:100px';
		$edit->negocia->insertValue = '';
		$edit->negocia->onchange='cambianegocia();';

		$edit->inicial = new inputField('Inicial','inicial');
		$edit->inicial->rule='numeric';
		$edit->inicial->css_class='inputnum';
		$edit->inicial->size =7;
		$edit->inicial->maxlength =5;
		$edit->inicial->append('%');
		$edit->inicial->onkeyup = 'calpago1();';

		$edit->importe1 = new inputField('Importe1','importe1');
		$edit->importe1->rule='numeric';
		$edit->importe1->css_class='inputnum';
		$edit->importe1->size =12;
		$edit->importe1->maxlength =20;
		$edit->importe1->onkeyup = 'changeimporte1();';

		$edit->ingreso1 = new inputField('Ingreso1','ingreso1');
		$edit->ingreso1->rule='numeric';
		$edit->ingreso1->css_class='inputnum';
		$edit->ingreso1->size =12;
		$edit->ingreso1->maxlength =20;
		$edit->ingreso1->onkeyup = 'changeingreso1();';

		$edit->pago1 = new inputField('Pago1','pago1');
		$edit->pago1->rule='numeric';
		$edit->pago1->css_class='inputnum';
		$edit->pago1->size =12;
		$edit->pago1->maxlength =20;
		$edit->pago1->onkeyup = 'changepago1();';

		$edit->financia1 = new inputField('Financia1','financia1');
		$edit->financia1->rule='numeric';
		$edit->financia1->css_class='inputnum';
		$edit->financia1->size =12;
		$edit->financia1->maxlength =20;

		$edit->factmack = new inputField('Facturacion Vehiculo','factmack');
		$edit->factmack->rule='numeric';
		$edit->factmack->css_class='inputnum';
		$edit->factmack->size =12;
		$edit->factmack->maxlength =20;
		$edit->factmack->onkeyup = 'calpago2();';
		$edit->factmack->onchange = 'pierdefoco();';

		$edit->setra = new inputField('SETRA (PLACAS)','setra');
		$edit->setra->rule='numeric';
		$edit->setra->css_class='inputnum';
		$edit->setra->size =12;
		$edit->setra->maxlength =20;
		$edit->setra->onkeyup = 'calpago2();';

		$edit->ingreso2 = new inputField('Ingreso2','ingreso2');
		$edit->ingreso2->rule='numeric';
		$edit->ingreso2->css_class='inputnum';
		$edit->ingreso2->size =12;
		$edit->ingreso2->maxlength =20;
		$edit->ingreso2->onclick='clickcorreige1();';

		$edit->pago2 = new inputField('Pago2','pago2');
		$edit->pago2->rule='numeric';
		$edit->pago2->css_class='inputnum';
		$edit->pago2->size =12;
		$edit->pago2->maxlength =20;
		$edit->pago2->onclick='click1();';

		$edit->financia2 = new inputField('Financia2','financia2');
		$edit->financia2->rule='numeric';
		$edit->financia2->css_class='inputnum';
		$edit->financia2->size =12;
		$edit->financia2->maxlength =20;
		$edit->financia2->onclick='click2();';

		$edit->subtota = new inputField('Subtotal Factura','subtota');
		$edit->subtota->rule='numeric';
		$edit->subtota->css_class='inputnum';
		$edit->subtota->size =12;
		$edit->subtota->maxlength =20;

		/*
		$edit->iva1 = new inputField('IVA','iva1');
		$edit->iva1->rule='numeric';
		$edit->iva1->css_class='inputnum';
		$edit->iva1->size =2;
		$edit->iva1->maxlength =5;
		$edit->iva1->insertValue = $this->datasis->dameval('SELECT tasa FROM civa ORDER BY fecha DESC LIMIT 1');
		$edit->iva1->append('%');
		*/

		$ivas=$this->datasis->ivaplica();
		$edit->iva1 = new dropdownField('IVA %', 'iva1');
		foreach($ivas as $tasa=>$ivamonto){
			$edit->iva1->option($ivamonto,nformat($ivamonto));
		}
		$edit->iva1->style='width:50px;';
		$edit->iva1->insertValue=$ivas['tasa'];
		$edit->iva1->onchange='calpago3();';
		//$edit->iva1->append('%');

		$edit->impuesto1 = new inputField('Impuesto1','impuesto1');
		$edit->impuesto1->rule='numeric';
		$edit->impuesto1->css_class='inputnum';
		$edit->impuesto1->size =12;
		$edit->impuesto1->maxlength =20;

		$edit->ingreso3 = new inputField('Ingreso3','ingreso3');
		$edit->ingreso3->rule='numeric';
		$edit->ingreso3->css_class='inputnum';
		$edit->ingreso3->size =12;
		$edit->ingreso3->maxlength =20;
		$edit->ingreso3->onclick='clickcorreige2();';

		$edit->pago3 = new inputField('Pago3','pago3');
		$edit->pago3->rule='numeric';
		$edit->pago3->css_class='inputnum';
		$edit->pago3->size =12;
		$edit->pago3->maxlength =20;
		$edit->pago3->onclick='click3();';

		$edit->financia3 = new inputField('Financia3','financia3');
		$edit->financia3->rule='numeric';
		$edit->financia3->css_class='inputnum';
		$edit->financia3->size =12;
		$edit->financia3->maxlength =20;
		$edit->financia3->onclick='click4();';

		$edit->totafacmack = new inputField('Total Facturacion Mack','totafacmack');
		$edit->totafacmack->rule='numeric';
		$edit->totafacmack->css_class='inputnum';
		$edit->totafacmack->size =12;
		$edit->totafacmack->maxlength =20;

		$edit->reteiva2 = new inputField('Retencion IVA','reteiva2');
		$edit->reteiva2->rule='numeric';
		$edit->reteiva2->css_class='inputnum';
		$edit->reteiva2->size =5;
		$edit->reteiva2->maxlength =5;
		$edit->reteiva2->insertValue=0;
		$edit->reteiva2->append('%');
		$edit->reteiva2->onkeyup = 'changeriva();';

		$edit->montoreteiva2 = new inputField('Montoreteiva','montoreteiva2');
		$edit->montoreteiva2->rule='numeric';
		$edit->montoreteiva2->css_class='inputnum';
		$edit->montoreteiva2->size =12;
		$edit->montoreteiva2->maxlength =20;

		$edit->netomack = new inputField('Neto Mack','netomack');
		$edit->netomack->rule='numeric';
		$edit->netomack->css_class='inputnum';
		$edit->netomack->size =12;
		$edit->netomack->maxlength =20;
		
		$edit->baseigt1 = new inputField('Baseigt','baseigt1');
		$edit->baseigt1->rule='numeric';
		$edit->baseigt1->css_class='inputnum';
		$edit->baseigt1->size =7;
		$edit->baseigt1->maxlength =20;
		$edit->baseigt1->style = 'background: #C6EFCE; border-style: none; color: #008000;';
		$edit->baseigt1->onkeyup = 'changebaseigt1();';
		$edit->baseigt1->onchange = 'validachange1();';

		$edit->igt = new inputField('Percepcion IGT','igt');
		$edit->igt->rule='numeric';
		$edit->igt->css_class='inputnum';
		$edit->igt->size =5;
		$edit->igt->maxlength =5;
		$edit->igt->insertValue=3;
		$edit->igt->append('%');
		$edit->igt->onkeyup = 'changeigt();';
		$edit->igt->onchange = 'validachange1();';

		$edit->montoigt = new inputField('Montoigt','montoigt');
		$edit->montoigt->rule='numeric';
		$edit->montoigt->css_class='inputnum';
		$edit->montoigt->size =12;
		$edit->montoigt->maxlength =20;
		$edit->montoigt->onkeyup = 'changemontoigt();';
		$edit->montoigt->onchange = 'validachange1();';

		$edit->ingreso4 = new inputField('Ingreso4','ingreso4');
		$edit->ingreso4->rule='numeric';
		$edit->ingreso4->css_class='inputnum';
		$edit->ingreso4->size =12;
		$edit->ingreso4->maxlength =20;
		$edit->ingreso4->onclick='clickcorreige3();';

		$edit->pago4 = new inputField('Pago4','pago4');
		$edit->pago4->rule='numeric';
		$edit->pago4->css_class='inputnum';
		$edit->pago4->size =12;
		$edit->pago4->maxlength =20;
		$edit->pago4->onclick='click5();';

		$edit->financia4 = new inputField('Financia4','financia4');
		$edit->financia4->rule='numeric';
		$edit->financia4->css_class='inputnum';
		$edit->financia4->size =12;
		$edit->financia4->maxlength =20;
		$edit->financia4->onclick='click6();';

		$edit->totpaga1 = new inputField('Total a Pagar','totpaga1');
		$edit->totpaga1->rule='numeric';
		$edit->totpaga1->css_class='inputnum';
		$edit->totpaga1->size =12;
		$edit->totpaga1->maxlength =20;
		$edit->totpaga1->style='font-weight: bold;';

		$edit->facgastos = new inputField('Facturacion Gastos Administrativos','facgastos');
		$edit->facgastos->rule='numeric';
		$edit->facgastos->css_class='inputnum';
		$edit->facgastos->size =12;
		$edit->facgastos->maxlength =20;
		$edit->facgastos->onkeyup = 'changefacgastos();';
		$edit->facgastos->onchange = 'validachange2();';

		/*
		$edit->iva2 = new inputField('IVA','iva2');
		$edit->iva2->rule='numeric';
		$edit->iva2->css_class='inputnum';
		$edit->iva2->size =5;
		$edit->iva2->maxlength =20;
		*/

		$ivas=$this->datasis->ivaplica();
		$edit->iva2 = new dropdownField('IVA %', 'iva2');
		foreach($ivas as $tasa=>$ivamonto){
			$edit->iva2->option($ivamonto,nformat($ivamonto));
		}
		$edit->iva2->style='width:50px;';
		$edit->iva2->insertValue=$ivas['tasa'];
		$edit->iva2->onchange='calpago10();';
		//$edit->iva2->append('%');

		$edit->impuesto2 = new inputField('Impuesto2','impuesto2');
		$edit->impuesto2->rule='numeric';
		$edit->impuesto2->css_class='inputnum';
		$edit->impuesto2->size =12;
		$edit->impuesto2->maxlength =20;

		$edit->totdft = new inputField('Total Gasto ADM','totdft');
		$edit->totdft->rule='numeric';
		$edit->totdft->css_class='inputnum';
		$edit->totdft->size =12;
		$edit->totdft->maxlength =20;
		$edit->totdft->onkeyup = 'changetotdft();';

		$edit->ingreso5 = new inputField('Ingreso5','ingreso5');
		$edit->ingreso5->rule='numeric';
		$edit->ingreso5->css_class='inputnum';
		$edit->ingreso5->size =12;
		$edit->ingreso5->maxlength =20;
		$edit->ingreso5->onclick='clickcorreige4();';
		$edit->ingreso5->style='font-weight: bold;';
		$edit->ingreso5->onkeyup = 'changedft();';

		$edit->pago5 = new inputField('Pago5','pago5');
		$edit->pago5->rule='numeric';
		$edit->pago5->css_class='inputnum';
		$edit->pago5->size =12;
		$edit->pago5->maxlength =20;
		$edit->pago5->style='font-weight: bold;';
		$edit->pago5->onclick='click7();';
		$edit->pago5->onkeyup = 'changedft();';

		$edit->financia5 = new inputField('Financia5','financia5');
		$edit->financia5->rule='numeric';
		$edit->financia5->css_class='inputnum';
		$edit->financia5->size =12;
		$edit->financia5->maxlength =20;
		$edit->financia5->style='font-weight: bold;';
		$edit->financia5->onclick='click8();';
		$edit->financia5->onkeyup = 'changedft();';

		$edit->reteislr = new inputField('Retencion ISLR','reteislr');
		$edit->reteislr->rule='numeric';
		$edit->reteislr->css_class='inputnum';
		$edit->reteislr->size =5;
		$edit->reteislr->maxlength =5;
		$edit->reteislr->insertValue=2;
		$edit->reteislr->append('%');
		$edit->reteislr->onkeyup = 'changeislr();';

		$edit->montoislr = new inputField('Montoislr','montoislr');
		$edit->montoislr->rule='numeric';
		$edit->montoislr->css_class='inputnum';
		$edit->montoislr->size =12;
		$edit->montoislr->maxlength =20;

		$edit->reteiva = new inputField('Retencion IVA','reteiva');
		$edit->reteiva->rule='numeric';
		$edit->reteiva->css_class='inputnum';
		$edit->reteiva->size =5;
		$edit->reteiva->maxlength =5;
		$edit->reteiva->append('%');
		$edit->reteiva->onkeyup = 'changeriva2();';

		$edit->montoreteiva = new inputField('Montoreteiva','montoreteiva');
		$edit->montoreteiva->rule='numeric';
		$edit->montoreteiva->css_class='inputnum';
		$edit->montoreteiva->size =12;
		$edit->montoreteiva->maxlength =20;
		
		$edit->baseigt2 = new inputField('Baseigt','baseigt2');
		$edit->baseigt2->rule='numeric';
		$edit->baseigt2->css_class='inputnum';
		$edit->baseigt2->size =7;
		$edit->baseigt2->maxlength =20;
		$edit->baseigt2->style = 'background: #C6EFCE; border-style: none; color: #008000;';
		$edit->baseigt2->onkeyup = 'changebaseigt2();';
		$edit->baseigt2->onchange = 'validachange3();';
		
		$pfiscal = trim($this->datasis->dameval('SELECT fiscal FROM sprv WHERE proveed="DFT"'));
		$edit->igt2 = new inputField('Percepcion IGT','igt2');
		$edit->igt2->rule='numeric';
		$edit->igt2->css_class='inputnum';
		$edit->igt2->size =5;
		$edit->igt2->maxlength =5;
		if($pfiscal=='E'){
			$edit->igt2->insertValue=3;
		}else{
			$edit->igt2->insertValue=0;
		}
		$edit->igt2->append('%');
		$edit->igt2->style = 'color: #2F5597;';
		$edit->igt2->onkeyup = 'changeigt2();';
		$edit->igt2->onchange = 'validachange3();';

		$edit->montoigt2 = new inputField('Montoigt','montoigt2');
		$edit->montoigt2->rule='numeric';
		$edit->montoigt2->css_class='inputnum';
		$edit->montoigt2->size =12;
		$edit->montoigt2->maxlength =20;
		$edit->montoigt2->onkeyup = 'changemontoigt2();';
		$edit->montoigt2->onchange = 'validachange3();';

		$edit->totpaga2 = new inputField('Total a Pagar','totpaga2');
		$edit->totpaga2->rule='numeric';
		$edit->totpaga2->css_class='inputnum';
		$edit->totpaga2->size =12;
		$edit->totpaga2->maxlength =20;
		$edit->totpaga2->style='font-weight: bold;';
		
		$edit->valorseguro = new inputField('Valoracion','valorseguro');
		$edit->valorseguro->rule='numeric';
		$edit->valorseguro->css_class='inputnum';
		$edit->valorseguro->size =7;
		$edit->valorseguro->maxlength =20;
		$edit->valorseguro->style = 'background: #C6EFCE; border-style: none; color: #008000;';
		$edit->valorseguro->onkeyup = 'changevseguro();';
		$edit->valorseguro->onchange = 'validachange4();';

		$edit->seguro = new inputField('SEGURO','seguro');
		$edit->seguro->rule='numeric';
		$edit->seguro->css_class='inputnum';
		$edit->seguro->size =5;
		$edit->seguro->maxlength =5;
		$edit->seguro->append('%');
		$edit->seguro->onkeyup = 'changeseguro();';
		$edit->seguro->onchange = 'validachange4();';

		$edit->mseguro = new inputField('Mseguro','mseguro');
		$edit->mseguro->rule='numeric';
		$edit->mseguro->css_class='inputnum';
		$edit->mseguro->size =12;
		$edit->mseguro->maxlength =20;
		$edit->mseguro->onkeyup = 'changemseguro();';
		$edit->mseguro->onchange = 'validachange4();';

		$edit->ingreso6 = new inputField('Ingreso6','ingreso6');
		$edit->ingreso6->rule='numeric';
		$edit->ingreso6->css_class='inputnum';
		$edit->ingreso6->size =12;
		$edit->ingreso6->maxlength =20;
		$edit->ingreso6->onclick='clickcorreige5();';

		$edit->pago6 = new inputField('Pago6','pago6');
		$edit->pago6->rule='numeric';
		$edit->pago6->css_class='inputnum';
		$edit->pago6->size =12;
		$edit->pago6->maxlength =20;
		$edit->pago6->onclick='click9();';

		$edit->financia6 = new inputField('Financia6','financia6');
		$edit->financia6->rule='numeric';
		$edit->financia6->css_class='inputnum';
		$edit->financia6->size =12;
		$edit->financia6->maxlength =20;
		$edit->financia6->onclick='click10();';

		$edit->titulo = new inputField('TITULO','titulo');
		$edit->titulo->rule='numeric';
		$edit->titulo->css_class='inputnum';
		$edit->titulo->size =12;
		$edit->titulo->maxlength =20;
		$edit->titulo->onkeyup = 'calpago16();';

		$edit->ingreso7 = new inputField('Ingreso7','ingreso7');
		$edit->ingreso7->rule='numeric';
		$edit->ingreso7->css_class='inputnum';
		$edit->ingreso7->size =12;
		$edit->ingreso7->maxlength =20;
		$edit->ingreso7->onclick='clickcorreige6();';

		$edit->pago7 = new inputField('Pago7','pago7');
		$edit->pago7->rule='numeric';
		$edit->pago7->css_class='inputnum';
		$edit->pago7->size =12;
		$edit->pago7->maxlength =20;
		$edit->pago7->onclick='click11();';

		$edit->financia7 = new inputField('Financia7','financia7');
		$edit->financia7->rule='numeric';
		$edit->financia7->css_class='inputnum';
		$edit->financia7->size =12;
		$edit->financia7->maxlength =20;
		$edit->financia7->onclick='click12();';

		$edit->accesorios = new inputField('ACCESORIOS','accesorios');
		$edit->accesorios->rule='numeric';
		$edit->accesorios->css_class='inputnum';
		$edit->accesorios->size =12;
		$edit->accesorios->maxlength =20;
		$edit->accesorios->onkeyup = 'calpago17();';
		
		$edit->accescodigo = new inputField('Codigo','accescodigo');
		$edit->accescodigo->rule='';
		$edit->accescodigo->css_class='';
		$edit->accescodigo->size =8;
		$edit->accescodigo->maxlength =15;
		$edit->accescodigo->style = 'font-size: 6pt;';
		
		$edit->accesdescrip = new inputField('ACCESORIOS','accesdescrip');
		$edit->accesdescrip->rule='';
		$edit->accesdescrip->css_class='';
		$edit->accesdescrip->size =29;
		$edit->accesdescrip->maxlength =99;
		$edit->accesdescrip->style = 'font-size: 6pt;';

		$edit->ingreso9 = new inputField('Ingreso9','ingreso9');
		$edit->ingreso9->rule='numeric';
		$edit->ingreso9->css_class='inputnum';
		$edit->ingreso9->size =12;
		$edit->ingreso9->maxlength =20;
		$edit->ingreso9->onclick='clickcorreige7();';

		$edit->pago9 = new inputField('Pago9','pago9');
		$edit->pago9->rule='numeric';
		$edit->pago9->css_class='inputnum';
		$edit->pago9->size =12;
		$edit->pago9->maxlength =20;
		$edit->pago9->onclick='click13();';

		$edit->financia9 = new inputField('Financia9','financia9');
		$edit->financia9->rule='numeric';
		$edit->financia9->css_class='inputnum';
		$edit->financia9->size =12;
		$edit->financia9->maxlength =20;
		$edit->financia9->onclick='click14();';

		$edit->otro = new inputField('Otros','otro');
		$edit->otro->rule='numeric';
		$edit->otro->css_class='inputnum';
		$edit->otro->size =12;
		$edit->otro->maxlength =20;
		$edit->otro->onkeyup = 'calpago18();';

		$edit->ingreso10 = new inputField('Ingreso10','ingreso10');
		$edit->ingreso10->rule='numeric';
		$edit->ingreso10->css_class='inputnum';
		$edit->ingreso10->size =12;
		$edit->ingreso10->maxlength =20;
		$edit->ingreso10->onclick='clickcorreige8();';

		$edit->pago10 = new inputField('Pago10','pago10');
		$edit->pago10->rule='numeric';
		$edit->pago10->css_class='inputnum';
		$edit->pago10->size =12;
		$edit->pago10->maxlength =20;
		$edit->pago10->onclick='click15();';

		$edit->financia10 = new inputField('Financia10','financia10');
		$edit->financia10->rule='numeric';
		$edit->financia10->css_class='inputnum';
		$edit->financia10->size =12;
		$edit->financia10->maxlength =20;
		$edit->financia10->onclick='click16();';
		
		$edit->baseflat = new inputField('Baseflat','baseflat');
		$edit->baseflat->rule='numeric';
		$edit->baseflat->css_class='inputnum';
		$edit->baseflat->size =7;
		$edit->baseflat->maxlength =20;
		$edit->baseflat->style = 'background: #C6EFCE; border-style: none; color: #008000;';
		$edit->baseflat->onkeyup = 'changebaseflat();';
		$edit->baseflat->onchange = 'validachange5();';

		$edit->flat = new inputField('Comision Flat','flat');
		$edit->flat->rule='numeric';
		$edit->flat->css_class='inputnum';
		$edit->flat->size =5;
		$edit->flat->maxlength =5;
		$edit->flat->append('%');
		$edit->flat->onkeyup = 'changecflat();';
		$edit->flat->onchange = 'validachange5();';

		$edit->mflat = new inputField('Mflat','mflat');
		$edit->mflat->rule='numeric';
		$edit->mflat->css_class='inputnum';
		$edit->mflat->size =12;
		$edit->mflat->maxlength =20;
		$edit->mflat->onkeyup = 'changemflat();';
		$edit->mflat->onchange = 'validachange5();';

		$edit->ingreso8 = new inputField('Ingreso8','ingreso8');
		$edit->ingreso8->rule='numeric';
		$edit->ingreso8->css_class='inputnum';
		$edit->ingreso8->size =12;
		$edit->ingreso8->maxlength =20;
		$edit->ingreso8->onclick='clickcorreige9();';

		$edit->pago8 = new inputField('Pago8','pago8');
		$edit->pago8->rule='numeric';
		$edit->pago8->css_class='inputnum';
		$edit->pago8->size =12;
		$edit->pago8->maxlength =20;
		$edit->pago8->onclick='click17();';

		$edit->financia8 = new inputField('Financia8','financia8');
		$edit->financia8->rule='numeric';
		$edit->financia8->css_class='inputnum';
		$edit->financia8->size =12;
		$edit->financia8->maxlength =20;
		$edit->financia8->onclick='click18();';

		$edit->tipocuota = new dropdownField('Tipo Cuota', 'tipocuota');
		$edit->tipocuota->option('','Tipo De Cuota');
		/*
		$edit->tipocuota->option('C','CONTADO');
		$edit->tipocuota->option('F','FIJA');
		$edit->tipocuota->option('V','VARIABLE');
		$edit->tipocuota->option('S','SIN FINANCIAMIENTO');
		*/
		$edit->tipocuota->style = 'width:130px';
		$edit->tipocuota->insertValue = '';
		$edit->tipocuota->onchange='cambiatipo();';

		$edit->nrocuotas1 = new dropdownField('Nro Cuotas', 'nrocuotas1');
		$edit->nrocuotas1->option('0','0');
		$edit->nrocuotas1->style = 'width:40px';
		$edit->nrocuotas1->insertValue = 0;
		$edit->nrocuotas1->onchange='cambiatipo();';

		$edit->fprestamo = new DateonlyField('F. Prestamo', 'fprestamo','d/m/Y');
		$edit->fprestamo->insertValue = date('Y-m-d');
		$edit->fprestamo->rule = 'required';
		$edit->fprestamo->mode = 'autohide';
		$edit->fprestamo->calendar = false;
		$edit->fprestamo->size = 10;
		$edit->fprestamo->maxlength =10;
		$edit->fprestamo->style = 'text-align: center';

		$fecha_actual = date("Y-m-d");
		//$nueva_fecha = date("Y-m-d", strtotime("+1 month", strtotime($fecha_actual))); // Suma un mes a la fecha actual
		$edit->vence = new DateonlyField('Fecha del Prestamo', 'vence','d/m/Y');
		$edit->vence->insertValue = $fecha_actual;
		$edit->vence->rule = 'required';
		//$edit->vence->mode = 'autohide';
		$edit->vence->calendar = false;
		$edit->vence->size = 10;
		$edit->vence->maxlength =10;
		$edit->vence->style = 'text-align: center';
		$edit->vence->onchange = 'fechgiro();';

		$edit->frecuencia = new dropdownField('Frecuencia', 'frecuencia');
		//$edit->frecuencia->option('15','15');
		$edit->frecuencia->option('30','30');
		$edit->frecuencia->option('0','Otro');
		$edit->frecuencia->style = 'width:40px';
		$edit->frecuencia->insertValue = '30';
		$edit->frecuencia->append('Dias');
		$edit->frecuencia->onchange = 'fechgiro();';

		$edit->tasa1 = new inputField('Tasa','tasa1');
		$edit->tasa1->rule='numeric';
		$edit->tasa1->css_class='inputnum';
		$edit->tasa1->size =8;
		$edit->tasa1->maxlength =5;
		$edit->tasa1->append('%');

		$edit->negociado1 = new inputField('Negociado1','negociado1');
		$edit->negociado1->rule='numeric';
		$edit->negociado1->css_class='inputnum';
		$edit->negociado1->size =12;
		$edit->negociado1->maxlength =20;

		$edit->contado1 = new inputField('Contado1','contado1');
		$edit->contado1->rule='numeric|required';
		$edit->contado1->css_class='inputnum';
		$edit->contado1->size =12;
		$edit->contado1->maxlength =20;
		$edit->contado1->onkeyup = 'calpago19();';

		$edit->prestamo1 = new inputField('Prestamo1','prestamo1');
		$edit->prestamo1->rule='numeric';
		$edit->prestamo1->css_class='inputnum';
		$edit->prestamo1->size =12;
		$edit->prestamo1->maxlength =20;

		$edit->canapagos = new dropdownField('Pagos', 'canapagos');
		$edit->canapagos->option('0','0');
		$edit->canapagos->style = 'width:40px';
		$edit->canapagos->insertValue = 0;

		$edit->montopagos = new inputField('montopagos','montopagos');
		$edit->montopagos->rule='numeric';
		$edit->montopagos->css_class='inputnum';
		$edit->montopagos->size =12;
		$edit->montopagos->maxlength =20;

		$edit->totacuotaini = new inputField('totacuotaini','totacuotaini');
		$edit->totacuotaini->rule='numeric';
		$edit->totacuotaini->css_class='inputnum';
		$edit->totacuotaini->size =12;
		$edit->totacuotaini->maxlength =20;

		$edit->negociado2 = new inputField('Negociado2','negociado2');
		$edit->negociado2->rule='numeric';
		$edit->negociado2->css_class='inputnum';
		$edit->negociado2->size =12;
		$edit->negociado2->maxlength =20;

		$edit->contado2 = new inputField('Contado2','contado2');
		$edit->contado2->rule='numeric';
		$edit->contado2->css_class='inputnum';
		$edit->contado2->size =12;
		$edit->contado2->maxlength =20;

		$edit->prestamo2 = new inputField('Prestamo2','prestamo2');
		$edit->prestamo2->rule='numeric';
		$edit->prestamo2->css_class='inputnum';
		$edit->prestamo2->size =12;
		$edit->prestamo2->maxlength =20;

		$edit->nrocuotas2 = new dropdownField('No. Cuotas', 'nrocuotas2');
		$edit->nrocuotas2->option('0','0');
		$edit->nrocuotas2->style = 'width:40px';
		$edit->nrocuotas2->insertValue = 0;
		$edit->nrocuotas2->onchange = 'cambiacuota2();';

		$edit->tasa2 = new inputField('Tasa2','tasa2');
		$edit->tasa2->rule='numeric';
		$edit->tasa2->css_class='inputnum';
		$edit->tasa2->size =12;
		$edit->tasa2->maxlength =20;

		$edit->totacuotacredi = new inputField('Totacuotacredi','totacuotacredi');
		$edit->totacuotacredi->rule='numeric';
		$edit->totacuotacredi->css_class='inputnum';
		$edit->totacuotacredi->size =12;
		$edit->totacuotacredi->maxlength =20;

		$edit->negociado3 = new inputField('Negociado3','negociado3');
		$edit->negociado3->rule='numeric';
		$edit->negociado3->css_class='inputnum';
		$edit->negociado3->size =12;
		$edit->negociado3->maxlength =20;

		$edit->contado3 = new inputField('Contado3','contado3');
		$edit->contado3->rule='numeric';
		$edit->contado3->css_class='inputnum';
		$edit->contado3->size =12;
		$edit->contado3->maxlength =20;

		$edit->prestamo3 = new inputField('Prestamo3','prestamo3');
		$edit->prestamo3->rule='numeric';
		$edit->prestamo3->css_class='inputnum';
		$edit->prestamo3->size =12;
		$edit->prestamo3->maxlength =20;

		$edit->ccobranza = new inputField('C. Cobranza','ccobranza');
		$edit->ccobranza->rule='numeric';
		$edit->ccobranza->css_class='inputnum';
		$edit->ccobranza->size =12;
		$edit->ccobranza->maxlength =20;

		$edit->totinteres = new inputField('Totinteres','totinteres');
		$edit->totinteres->rule='numeric';
		$edit->totinteres->css_class='inputnum';
		$edit->totinteres->size =12;
		$edit->totinteres->maxlength =20;
		
		//**************************************************************
		//Inicio detalle de accesorios
		//
		$edit->codigo = new inputField('C&oacute;digo <#o#>', 'codigo_<#i#>');
		$edit->codigo->rule='';
		$edit->codigo->css_class='';
		$edit->codigo->size =8;
		$edit->codigo->maxlength =15;
		$edit->codigo->style = 'font-size: 6pt;';
		$edit->codigo->db_name  = 'codigo';
		$edit->codigo->rel_id   = 'itfpcma';
		
		$edit->desca = new inputField('Descripci&oacute;n <#o#>', 'desca_<#i#>');
		$edit->desca->rule='';
		$edit->desca->css_class='';
		$edit->desca->size =29;
		$edit->desca->maxlength =99;
		$edit->desca->style = 'font-size: 6pt;';
		$edit->desca->db_name  = 'desca';
		$edit->desca->rel_id   = 'itfpcma';
		
		$edit->precio = new inputField('Precio <#o#>', 'precio_<#i#>');
		$edit->precio->rule='numeric';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =8;
		$edit->precio->maxlength =20;
		$edit->precio->db_name  = 'precio';
		$edit->precio->rel_id   = 'itfpcma';
		$edit->precio->onkeyup  ='importe(<#i#>)';
		
		$edit->cana = new inputField('Cantidad <#o#>', 'cana_<#i#>');
		$edit->cana->rule='numeric';
		$edit->cana->css_class='inputnum';
		$edit->cana->size =6;
		$edit->cana->maxlength =20;
		$edit->cana->db_name  = 'cana';
		$edit->cana->rel_id   = 'itfpcma';
		$edit->cana->onkeyup  ='importe(<#i#>)';
		
		$edit->importe = new inputField('Importe <#o#>', 'importe_<#i#>');
		$edit->importe->rule='numeric';
		$edit->importe->css_class='inputnum';
		$edit->importe->size =8;
		$edit->importe->maxlength =20;
		$edit->importe->db_name  = 'importe';
		$edit->importe->rel_id   = 'itfpcma';
		
		$edit->ingreso = new inputField('Ingreso <#o#>', 'ingreso_<#i#>');
		$edit->ingreso->rule='numeric';
		$edit->ingreso->css_class='inputnum';
		$edit->ingreso->size =8;
		$edit->ingreso->maxlength =20;
		$edit->ingreso->db_name  = 'ingreso';
		$edit->ingreso->rel_id   = 'itfpcma';
		
		$edit->pago = new inputField('Pago <#o#>', 'pago_<#i#>');
		$edit->pago->rule='numeric';
		$edit->pago->css_class='inputnum';
		$edit->pago->size =8;
		$edit->pago->maxlength =20;
		$edit->pago->db_name  = 'pago';
		$edit->pago->rel_id   = 'itfpcma';
		$edit->pago->onclick='clickaccpago(<#i#>);';
		
		$edit->financia = new inputField('Financia <#o#>', 'financia_<#i#>');
		$edit->financia->rule='numeric';
		$edit->financia->css_class='inputnum';
		$edit->financia->size =8;
		$edit->financia->maxlength =20;
		$edit->financia->db_name  = 'financia';
		$edit->financia->rel_id   = 'itfpcma';
		$edit->financia->onclick='clickaccfinancia(<#i#>);';
		//
		//Fin detalle de accesorios
		//**************************************************************

		//**************************************************************
		//Inicio detalle de amortizacion
		//
		$edit->nrocuota = new inputField('NRO <#o#>', 'nrocuota_<#i#>');
		$edit->nrocuota->css_class 	= 'inputnum';
		$edit->nrocuota->readonly  	= true;
		$edit->nrocuota->size      	= 3;
		$edit->nrocuota->db_name	= 'nrocuota';
		$edit->nrocuota->rel_id 	= 'itfpcm';

		/*
		$edit->fcuota = new inputField('CUOTA <#o#>', 'fcuota_<#i#>');
		$edit->fcuota->css_class 	= 'inputnum';
		$edit->fcuota->readonly  	= true;
		$edit->fcuota->size      	= 10;
		$edit->fcuota->db_name		= 'fcuota';
		$edit->fcuota->rel_id 		= 'itfpcm';
		*/

		$edit->fcuota = new dateonlyField('CUOTA <#o#>','fcuota_<#i#>');
		$edit->fcuota->rule='chfecha';
		$edit->fcuota->calendar=false;
		$edit->fcuota->size =10;
		$edit->fcuota->maxlength =8;
		$edit->fcuota->insertValue = date('Y-m-d');
		$edit->fcuota->readonly  = true;
		$edit->fcuota->db_name	= 'fcuota';
		$edit->fcuota->rel_id 	= 'itfpcm';
		$edit->fcuota->style='text-align: center;';

		$edit->cuotafija = new inputField('CUOTA FIJA <#o#>', 'cuotafija_<#i#>');
		$edit->cuotafija->css_class = 'inputnum';
		$edit->cuotafija->readonly  = true;
		$edit->cuotafija->size      = 10;
		$edit->cuotafija->db_name	= 'cuotafija';
		$edit->cuotafija->rel_id 	= 'itfpcm';

		$edit->especial = new inputField('ESPECIAL <#o#>', 'especial_<#i#>');
		$edit->especial->css_class  = 'inputnum';
		$edit->especial->readonly   = true;
		$edit->especial->size       = 10;
		$edit->especial->db_name	= 'especial';
		$edit->especial->rel_id 	= 'itfpcm';

		$edit->totcuota = new inputField('TOTAL CUOTA <#o#>', 'totcuota_<#i#>');
		$edit->totcuota->css_class  = 'inputnum';
		$edit->totcuota->readonly   = true;
		$edit->totcuota->size       = 10;
		$edit->totcuota->db_name	= 'totcuota';
		$edit->totcuota->rel_id 	= 'itfpcm';

		$edit->girocobro = new inputField('GASTOS COBRO <#o#>', 'girocobro_<#i#>');
		$edit->girocobro->css_class = 'inputnum';
		$edit->girocobro->readonly  = true;
		$edit->girocobro->size      = 10;
		$edit->girocobro->db_name	= 'girocobro';
		$edit->girocobro->rel_id 	= 'itfpcm';

		$edit->interes = new inputField('INTERESES <#o#>', 'interes_<#i#>');
		$edit->interes->css_class 	= 'inputnum';
		$edit->interes->readonly  	= true;
		$edit->interes->size      	= 10;
		$edit->interes->db_name		= 'interes';
		$edit->interes->rel_id 		= 'itfpcm';

		$edit->amortizacion = new inputField('AMORTIZACION <#o#>', 'amortizacion_<#i#>');
		$edit->amortizacion->css_class 	= 'inputnum';
		$edit->amortizacion->readonly  	= true;
		$edit->amortizacion->size      	= 10;
		$edit->amortizacion->db_name	= 'amortizacion';
		$edit->amortizacion->rel_id 	= 'itfpcm';

		$edit->saldo = new inputField('SALDO <#o#>', 'saldo_<#i#>');
		$edit->saldo->css_class 	= 'inputnum';
		$edit->saldo->readonly  	= true;
		$edit->saldo->size      	= 10;
		$edit->saldo->db_name		= 'saldo';
		$edit->saldo->rel_id 		= 'itfpcm';
		//**************************************************************
		//Fin detalle de amortizacion
		//

		//**************************************************************
		//Inicio detalle de cuotas fijas
		//
		$edit->nrocuotav = new inputField('NRO <#o#>', 'nrocuotav_<#i#>');
		$edit->nrocuotav->css_class 	= 'inputnum';
		//$edit->nrocuotav->readonly  	= true;
		$edit->nrocuotav->size      	= 3;
		$edit->nrocuotav->db_name		= 'nrocuotav';
		$edit->nrocuotav->rel_id 		= 'fpcmv';
		$edit->nrocuotav->onkeyup = 'cambiostablav();';

		$edit->pagov = new inputField('PAGO <#o#>', 'pagov_<#i#>');
		$edit->pagov->css_class = 'inputnum';
		//$edit->pagov->readonly  = true;
		$edit->pagov->size      = 10;
		$edit->pagov->db_name	= 'pagov';
		$edit->pagov->rel_id 	= 'fpcmv';
		$edit->pagov->onkeyup 	= 'cambiostablav();';

		$edit->saldov = new inputField('SALDO <#o#>', 'saldov_<#i#>');
		$edit->saldov->css_class 	= 'inputnum';
		$edit->saldov->readonly  	= true;
		$edit->saldov->size      	= 10;
		$edit->saldov->db_name		= 'saldov';
		$edit->saldov->rel_id 		= 'fpcmv';

		$edit->interesv = new inputField('INTERES <#o#>', 'interesv_<#i#>');
		$edit->interesv->css_class 	= 'inputnum';
		$edit->interesv->readonly  	= true;
		$edit->interesv->size      	= 10;
		$edit->interesv->db_name	= 'interesv';
		$edit->interesv->rel_id 	= 'fpcmv';

		$edit->totalv = new inputField('TOTAL <#o#>', 'totalv_<#i#>');
		$edit->totalv->css_class 	= 'inputnum';
		$edit->totalv->readonly  	= true;
		$edit->totalv->size      	= 10;
		$edit->totalv->db_name		= 'totalv';
		$edit->totalv->rel_id 		= 'fpcmv';
		//**************************************************************
		//Fin detalle de cuotas fijas
		//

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
			$conten['form']	=&  $edit;
			$data['content']=  $this->load->view('view_fpcm', $conten, false);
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
		return true;
	}

	function _post_insert($do){
		$id = $do->get('id');

		$numero = $this->datasis->fprox_numero('nfpcm');
		$this->db->set('numero', $numero);
		$this->db->where('id', $id);
		$this->db->update('fpcm');

		$this->db->set('numero', $numero);
		$this->db->where('numero', '');
		$this->db->update('itfpcm');
		
		$this->db->set('numero', $numero);
		$this->db->where('numero', '');
		$this->db->update('itfpcma');
		
		$this->db->where('numero', '');
		$this->db->delete('itfpcma');

		/*
		$cana 	= $do->count_rel('itfpcm');
		for($i=0;$i<$cana;$i++){
			$do->set_rel('itfpcm','numero' ,$numero,$i);
		}*/

		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$id = $do->get('id');
		
		$this->db->set('autoriza', 'N');
		$this->db->where('id', $id);
		$this->db->update('fpcm');
		
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}
	
	//Valida codigo del vehiculo en cfpcm
	function validacfpcm(){
		$data 	= array();
		$codigo	= $this->input->post('codigoa');
		
		$this->db->select('*');
		$this->db->from('cfpcm');
		$this->db->where('codigoa',$codigo);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			$row = $query->row_array();
			$data['porcinicial']	= floatval($row['porcinicial']);
			$data['setra']			= floatval($row['setra']);
			$data['titulo']			= floatval($row['titulo']);
			$data['porcseguro']		= floatval($row['porcseguro']);
			$data['porcadmon']		= floatval($row['porcadmon']);
			$data['porcflat']		= floatval($row['porcflat']);	
			$data['tasacuotas']		= floatval($row['tasacuotas']);
			$data['tasainteresmax']	= floatval($row['tasainteresmax']);
			$data['tasainteresmin']	= floatval($row['tasainteresmin']);	
			$data['cobranza']		= floatval($row['cobranza']);
			$data['maxcuotaini']	= floatval($row['maxcuotaini']);
			$data['maxpagos']		= floatval($row['maxpagos']);
			$data['nrocuotas']		= floatval($row['nrocuotas']);
			$data['cod_prv']		= trim($row['cod_prv']);
			$data['proveed']		= trim($row['proveed']);
			$data['fiscal']			= trim($row['fiscal']);
			
			$data['existe'] = 'S'; 
		}else{
			$data['existe'] = 'N'; 
		}
		
		echo json_encode($data);
	}
	
	#Ubica vehiculo
	function buscasinv(){
		$data	= array();
		$codigo = $this->input->post('codigo');
		
		$this->db->select('descrip,precio1,alto');
		$this->db->from('sinv');
		$this->db->where('codigo',$codigo);
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			$row = $query->row_array();
			$data['descrip']= trim($row['descrip']);
			$data['precio1']= floatval($row['precio1']);
			$data['alto'] 	= intval($row['alto']);
			
			$data['existe'] = 'S'; 
		}else{
			$data['existe'] = 'N'; 
		}
		
		echo json_encode($data);
	}
	
	#Otros detalles
	function otrosdetalles(){
		$data		= array();
		$data['msj']= 'A';
		$numero		= $this->input->post('numero');
		
		if($numero != '' && !empty($numero)){
			$sel = array('nrocuotas2', 'tipocuota', 'canapagos', 'autoriza');
			$this->db->select($sel);
			$this->db->from('fpcm');
			$this->db->where('numero',$numero);
			$query = $this->db->get();
		
			if($query->num_rows() > 0){
				$row = $query->row_array();
				$data['nrocuotas2'] = floatval($row['nrocuotas2']);
				$data['tipocuota']	= trim($row['tipocuota']);
				$data['canapagos']	= floatval($row['canapagos']);
				$data['autoriza']	= trim($row['autoriza']);
			}
		}else{
			$data['msj'] = 'B';
		}
		
		echo json_encode($data);
	}
	
	//Returns vehicles
	function getvehicles(){
		$data	= array();
		$mSQL	= 'SELECT TRIM(codigoa) AS codigoa, CONCAT(codigoa,\' \',vehiculo) vehiculo FROM cfpcm WHERE accion != "F" ORDER BY codigoa';
		$sql	= $this->db->query($mSQL);
		$data['rows'] = $sql->result_array();
		echo json_encode($data);
	}
	
	//Returns Financia
	function getfinancia(){
		$data	= array();
		$mSQL	= 'SELECT TRIM(codigoa) AS codigoa, CONCAT(codigoa,\' \',vehiculo) vehiculo FROM cfpcm WHERE accion = "F" ORDER BY codigoa';
		$sql	= $this->db->query($mSQL);
		$data['rows'] = $sql->result_array();
		echo json_encode($data);
	}
	
	function instalar(){
		# Crea acceso para autorizacion sin interes
		$this->db->where('ejecutar', 'autoriza');
		$filas = $this->db->count_all_results('tmenus');
		
		if($filas == 0){
			$data = [
				'modulo'	=> 'FPCMOTR',
				'secu'		=> 1,
				'titulo'	=> 'Autoriza sin interes',
				'mensaje'	=> 'Autoriza sin interes',
				'ejecutar'	=> 'autoriza'
			];
			
			$this->db->insert('tmenus', $data);
		}
		
		# Crea la clave para autorizacion sin interes
		$this->datasis->traevalor('FPCMAUTORIZA','Clave autoriza sin interes');
		
		if (!$this->db->table_exists('fpcma')) {
			$mSQL="CREATE TABLE `fpcma` (
				`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				`tipo` CHAR(1) NOT NULL DEFAULT 'A',
				`numero` CHAR(8) NOT NULL DEFAULT '',
				`motivo` TEXT NOT NULL,
				`usuario` CHAR(12) NOT NULL DEFAULT '',
				`fecha` DATE NOT NULL DEFAULT '0000-00-00',
				`hora` TIME NOT NULL DEFAULT '00:00:00',
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `numero` (`numero`) USING BTREE
				)
				COMMENT='Autorizaciones Propuesta Comercial'
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('fpcmv')) {
			$mSQL="CREATE TABLE `fpcmv` (
				`numero` CHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`nrocuotav` INT(11) NOT NULL DEFAULT '0',
				`pagov` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`saldov` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`interesv` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`totalv` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE)
				COMMENT='Propuesta comercial cuotas variables'
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('itfpcm')) {
			$mSQL="CREATE TABLE `itfpcm` (
				`numero` CHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`nrocuota` INT(11) NOT NULL DEFAULT '0',
				`fcuota` DATE NOT NULL DEFAULT '0000-00-00',
				`cuotafija` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`especial` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`totcuota` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`girocobro` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`interes` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`amortizacion` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`saldo` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `numero` (`numero`, `nrocuota`, `fcuota`) USING BTREE)
				COMMENT='Detalles de propuesta comercial'
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('nfpcm')) {
			$mSQL="CREATE TABLE `nfpcm` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`numero`) USING BTREE)
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('fpcm')) {
			$mSQL="CREATE TABLE `fpcm` (
			  `numero` char(8) NOT NULL DEFAULT '',
			  `estatus` CHAR(1) NOT NULL DEFAULT 'P' COMMENT '(P)Pendiente, (C)Cerrado, (F)Facturado',
			  `factura` CHAR(8) NULL DEFAULT NULL,
			  `fecha` date NOT NULL DEFAULT '0000-00-00',
			  `vend` char(5) DEFAULT NULL,
			  `cod_cli` char(5) DEFAULT NULL,
			  `nombre` char(45) DEFAULT NULL,
			  `rifci` char(13) DEFAULT NULL,
			  `contrib` char(1) DEFAULT NULL,
			  `codigoa` CHAR(15) DEFAULT NULL,
			  `vehiculo` char(100) DEFAULT NULL,
			  `placa` char(10) DEFAULT NULL,
			  `anho` CHAR(4) NULL DEFAULT NULL,
			  `color` CHAR(20) NULL DEFAULT NULL,
			  `inicial` decimal(5,2) NOT NULL DEFAULT 0.00,
			  `importe1` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `ingreso1` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `pago1` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `financia1` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `factmack` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `setra` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `codigo1` CHAR(15) NULL DEFAULT 'SETRA',
			  `ingreso2` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `pago2` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `financia2` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `subtota` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `iva1` decimal(5,2) NOT NULL DEFAULT 0.00,
			  `impuesto1` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `ingreso3` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `pago3` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `financia3` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `totafacmack` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `reteiva2` decimal(5,2) NOT NULL DEFAULT 0.00,
			  `montoreteiva2` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `netomack` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `igt` decimal(5,2) NOT NULL DEFAULT 0.00,
			  `montoigt` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `ingreso4` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `pago4` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `financia4` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `totpaga1` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `facgastos` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `iva2` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `impuesto2` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `totdft` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `ingreso5` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `pago5` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `financia5` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `reteislr` decimal(5,2) NOT NULL DEFAULT 0.00,
			  `montoislr` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `reteiva` decimal(5,2) NOT NULL DEFAULT 0.00,
			  `montoreteiva` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `totpaga2` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `seguro` decimal(5,2) NOT NULL DEFAULT 0.00,
			  `codigo2` CHAR(15) NULL DEFAULT 'SEGVH',
			  `mseguro` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `ingreso6` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `pago6` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `financia6` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `titulo` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `codigo3` CHAR(15) NULL DEFAULT 'TITU',
			  `ingreso7` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `pago7` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `financia7` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `accesorios` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `ingreso9` DECIMAL(5,2) NOT NULL DEFAULT '0.00',
			  `pago9` DECIMAL(5,2) NOT NULL DEFAULT '0.00',
			  `financia9` DECIMAL(5,2) NOT NULL DEFAULT '0.00',
			  `otro` DECIMAL(5,2) NOT NULL DEFAULT '0.00',
			  `ingreso10` DECIMAL(5,2) NOT NULL DEFAULT '0.00',
			  `pago10` DECIMAL(5,2) NOT NULL DEFAULT '0.00',
			  `financia10` DECIMAL(5,2) NOT NULL DEFAULT '0.00',
			  `baseflat` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `flat` decimal(5,2) NOT NULL DEFAULT 0.00,
			  `mflat` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `codigo5` CHAR(15) NULL DEFAULT 'COMFLA',
			  `ingreso8` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `pago8` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `financia8` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `tipocuota` CHAR(1) NULL DEFAULT NULL COMMENT '(C)Contado (F)Fija (V)Variable' COLLATE 'latin1_swedish_ci',
			  `nrocuotas1` INT(11) NOT NULL DEFAULT '0',
			  `fprestamo` DATE NOT NULL DEFAULT '0000-00-00',
			  `vence` DATE NOT NULL DEFAULT '0000-00-00',
			  `frecuencia` INT(11) NOT NULL DEFAULT '30',
			  `tasa1` DECIMAL(5,2) NOT NULL DEFAULT '0.00',
			  `negociado1` DECIMAL(20,2) NOT NULL DEFAULT '0',
			  `contado1` DECIMAL(20,2) NOT NULL DEFAULT '0',
			  `prestamo1` DECIMAL(20,2) NOT NULL DEFAULT '0',
			  `canapagos` INT(11) NOT NULL DEFAULT '0',
			  `montopagos` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `totacuotaini` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `negociado2` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `contado2` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `prestamo2` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `nrocuotas2` INT(11) NOT NULL DEFAULT '0',
			  `tasa2` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `totacuotacredi` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `negociado3` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `contado3` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `prestamo3` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `ccobranza` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `codigo6` CHAR(15) NULL DEFAULT 'GACO',
			  `totinteres` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `codigo4` CHAR(15) NULL DEFAULT 'INT',
			  `baseigt1` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `baseigt2` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `igt2` DECIMAL(5,2) NOT NULL DEFAULT '0.00',
			  `montoigt2` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `valorseguro` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `accescodigo` CHAR(15) NULL DEFAULT NULL,
			  `accesdescrip` CHAR(100) NULL DEFAULT NULL,
			  `negocia` CHAR(10) NULL DEFAULT NULL,
			  `autoriza` CHAR(1) NOT NULL DEFAULT 'N',
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `numero` (`numero`),
			  UNIQUE KEY `placa` (`placa`)
			) ENGINE=Aria DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci PAGE_CHECKSUM=1 COMMENT='Propuesta comercial financiadora'";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('fpcmc')) {
			$mSQL="CREATE TABLE `fpcmc` (
				`coduser` CHAR(15) NOT NULL DEFAULT '',
				`pendiente` CHAR(1) NOT NULL DEFAULT 'N',
				`candado` CHAR(1) NOT NULL DEFAULT 'N',
				`cerrar` CHAR(1) NOT NULL DEFAULT 'N',
				`clave` CHAR(20) NULL DEFAULT NULL,
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `coduser` (`coduser`) USING BTREE)
				COMMENT='Claves cambios de estatus financiadora'
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('itfpcma')) {
			$mSQL="CREATE TABLE `itfpcma` (
				`numero` CHAR(8) NOT NULL DEFAULT '' COLLATE 'utf8mb4_general_ci',
				`codigo` CHAR(15) NOT NULL DEFAULT '' COLLATE 'utf8mb4_general_ci',
				`desca` CHAR(45) NOT NULL DEFAULT '' COLLATE 'utf8mb4_general_ci',
				`precio` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`cana` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`importe` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`ingreso` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`pago` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`financia` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `numero` (`numero`, `codigo`) USING BTREE
				)
				COMMENT='Detalles de accesorios'
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria";
			$this->db->query($mSQL);
		}
			  
		$campos=$this->db->list_fields('fpcm');
		if(!in_array('estatus',		$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN estatus CHAR(1) NOT NULL DEFAULT 'P' COMMENT '(P)Pendiente, (C)Cerrado, (F)Facturado, (D)Candado'");
		if(!in_array('baseigt1',	$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN baseigt1 decimal(20,2) NOT NULL DEFAULT 0.00");
		if(!in_array('baseigt2',	$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN baseigt2 decimal(20,2) NOT NULL DEFAULT 0.00");
		if(!in_array('igt2',		$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN igt2 decimal(5,2) NOT NULL DEFAULT 0.00");
		if(!in_array('montoigt2',	$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN montoigt2 decimal(20,2) NOT NULL DEFAULT 0.00");
		if(!in_array('valorseguro',	$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN valorseguro DECIMAL(20,2) NOT NULL DEFAULT '0.00'");
		if(!in_array('accesdescrip',$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN accesdescrip CHAR(100) NULL DEFAULT NULL");
		if(!in_array('accescodigo', $campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN accescodigo CHAR(15) NULL DEFAULT NULL");
		if(!in_array('baseflat', 	$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN baseflat DECIMAL(20,2) NOT NULL DEFAULT '0.00'");
		if(!in_array('negocia', 	$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN negocia CHAR(10) NULL DEFAULT NULL");
		if(!in_array('accion',		$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN accion CHAR(1) NOT NULL DEFAULT 'V' COMMENT '(V)Venta, (F)Financiamiento'");
		if(!in_array('autoriza',	$campos))$this->db->query("ALTER TABLE fpcm ADD COLUMN autoriza CHAR(1) NOT NULL DEFAULT 'N'");
		

		//Agrega en sinv los items necesarios
		if(floatval($this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE codigo = 'SETRA'"))==0){
			$data = array();
			$data['codigo'] = 'SETRA';
			$data['grupo']	= '0001';
			$data['descrip']= 'SETRA (PLACAS)';
			$data['unidad']	= 'UNID.';
			$data['tipo']	= 'Articulo';
			$data['activo']	= 'S';
			$data['marca']	= 'GENERICA';
			$data['linea']	= '50';
			$data['depto']	= '5';
			$data['margen1']= 1;
			$data['margen2']= 1;
			$data['margen3']= 1;
			$data['margen4']= 1;
			$data['base1']	= 1;
			$data['base2']	= 1;
			$data['base3']	= 1;
			$data['base4']	= 1;
			$data['based1']	= 1;
			$data['based2']	= 1;
			$data['based3']	= 1;
			$data['based4']	= 1;
			$data['precio1']= 1;
			$data['precio2']= 1;
			$data['precio3']= 1;
			$data['precio4']= 1;
			$this->db->insert('sinv',$data);

			$data = array();
			$data['codigo'] 	= 'SETRA';
			$data['alma'] 	    = '0001';
			$data['existen']    = 0;
			$this->db->insert('itsinv',$data);
		}

		if(floatval($this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE codigo = 'SEGVH'"))==0){
			$data = array();
			$data['codigo'] = 'SEGVH';
			$data['grupo']	= '0001';
			$data['descrip']= 'SEGURO DEL VEHICULO';
			$data['unidad']	= 'UNID.';
			$data['tipo']	= 'Articulo';
			$data['activo']	= 'S';
			$data['marca']	= 'GENERICA';
			$data['linea']	= '50';
			$data['depto']	= '5';
			$data['margen1']= 1;
			$data['margen2']= 1;
			$data['margen3']= 1;
			$data['margen4']= 1;
			$data['base1']	= 1;
			$data['base2']	= 1;
			$data['base3']	= 1;
			$data['base4']	= 1;
			$data['based1']	= 1;
			$data['based2']	= 1;
			$data['based3']	= 1;
			$data['based4']	= 1;
			$data['precio1']= 1;
			$data['precio2']= 1;
			$data['precio3']= 1;
			$data['precio4']= 1;
			$this->db->insert('sinv',$data);

			$data = array();
			$data['codigo'] 	= 'SEGVH';
			$data['alma'] 	    = '0001';
			$data['existen']    = 0;
			$this->db->insert('itsinv',$data);
		}

		if(floatval($this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE codigo = 'TITU'"))==0){
			$data = array();
			$data['codigo'] = 'TITU';
			$data['grupo']	= '0001';
			$data['descrip']= 'TITULO';
			$data['unidad']	= 'UNID.';
			$data['tipo']	= 'Articulo';
			$data['activo']	= 'S';
			$data['marca']	= 'GENERICA';
			$data['linea']	= '50';
			$data['depto']	= '5';
			$data['margen1']= 1;
			$data['margen2']= 1;
			$data['margen3']= 1;
			$data['margen4']= 1;
			$data['base1']	= 1;
			$data['base2']	= 1;
			$data['base3']	= 1;
			$data['base4']	= 1;
			$data['based1']	= 1;
			$data['based2']	= 1;
			$data['based3']	= 1;
			$data['based4']	= 1;
			$data['precio1']= 1;
			$data['precio2']= 1;
			$data['precio3']= 1;
			$data['precio4']= 1;
			$this->db->insert('sinv',$data);

			$data = array();
			$data['codigo'] 	= 'TITU';
			$data['alma'] 	    = '0001';
			$data['existen']    = 0;
			$this->db->insert('itsinv',$data);
		}

		if(floatval($this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE codigo = 'INT'"))==0){
			$data = array();
			$data['codigo'] = 'INT';
			$data['grupo']	= '0001';
			$data['descrip']= 'TOTAL INTERESES DE FINANCIAMIENTO';
			$data['unidad']	= 'UNID.';
			$data['tipo']	= 'Servicio';
			$data['activo']	= 'S';
			$data['marca']	= 'GENERICA';
			$data['linea']	= '50';
			$data['depto']	= '5';
			$this->db->insert('sinv',$data);
		}

		if(floatval($this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE codigo = 'COMFLA'"))==0){
			$data = array();
			$data['codigo'] = 'COMFLA';
			$data['grupo']	= '0001';
			$data['descrip']= 'COMISION FLAT 3%';
			$data['unidad']	= 'UNID.';
			$data['tipo']	= 'Servicio';
			$data['activo']	= 'S';
			$data['marca']	= 'GENERICA';
			$data['linea']	= '50';
			$data['depto']	= '5';
			$this->db->insert('sinv',$data);
		}

		if(floatval($this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE codigo = 'GACO'"))==0){
			$data = array();
			$data['codigo'] = 'GACO';
			$data['grupo']	= '0001';
			$data['descrip']= 'C. COBRANZA';
			$data['unidad']	= 'UNID.';
			$data['tipo']	= 'Servicio';
			$data['activo']	= 'S';
			$data['marca']	= 'GENERICA';
			$data['linea']	= '50';
			$data['depto']	= '5';
			$this->db->insert('sinv',$data);
		}
		
		if(floatval($this->datasis->dameval("SELECT COUNT(*) FROM sinv WHERE codigo = 'FINANCIA'"))==0){
			$data = array();
			$data['codigo'] = 'FINANCIA';
			$data['grupo']	= '0001';
			$data['descrip']= 'Cesion de Credito Mack de Venezuela';
			$data['unidad']	= 'UNID.';
			$data['tipo']	= 'Servicio';
			$data['activo']	= 'S';
			$data['marca']	= 'FINANZAS';
			$data['linea']	= '50';
			$data['depto']	= '5';
			$this->db->insert('sinv',$data);
		}
		
		//Arregla status en data existente
		$this->db->query('UPDATE fpcm SET estatus = "P" WHERE (factura IS NULL OR factura="") AND estatus!="C"');
		$this->db->query('UPDATE fpcm SET estatus = "F" WHERE factura IS NOT NULL AND factura!="" AND estatus!="C"');
		
		//Crea clase X
		$this->db->where('codigo', 'X');
		$filas = $this->db->count_all_results('sinvclase');
		
		if($filas == 0){
			$data = [
				'codigo' => 'X',
				'descrip'=> 'ACCESORIOS'
			];
			
			$this->db->insert('sinvclase', $data);
		}
	}
}

?>
