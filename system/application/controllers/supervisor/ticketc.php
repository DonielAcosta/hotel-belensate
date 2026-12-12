<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

include(BASEPATH.'application/controllers/sincro/notifica.php');
class Ticketc extends Notifica {
	var $mModulo='TICKET';
	var $titp='Tickets de Servicio';
	var $tits='Tickets de Servicio';
	var $url ='supervisor/ticketc/';
	var $chrepetidos=array();

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		if(!$this->secu->es_shell()){
			$this->datasis->modulo_id(914,1);
		}
		//$this->datasis->modulo_nombre( $modulo, $ventana=0 );
	}

	function index(){
		//$this->datasis->modintramenu( 1024, 500, 'supervisor/ticketc' );
		$this->instalar();
		redirect($this->url.'jqdatag');
	}

	//***************************
	//Layout en la Ventana
	//
	//***************************
	function jqdatag(){

		$grid = $this->defgrid();
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridIt();
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 120, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		$WestPanel = '
		<div id="LeftPane" class="ui-layout-west ui-widget ui-widget-content">
		<div class="otros">
		<table id="west-grid" align="center">
			<tr>
				<td><div class="tema1"><table id="listados"></table></div></td>
			</tr>
			<tr>
				<td><div class="tema1"><table id="otros"></table></div></td>
			</tr>
		</table>

		<table id="west-grid" align="center">
			<tr style="background:#CCCCDD;">
				<td colspan="2" style="text-align:center;">
				<table style="width:100%;border-spacing: 0;border-collapse: collapse;padding:0;margin:0;">
					<tr>
						<td rowspan="2"><div class="tema1" style="float:left;"><a href="#" id="subep">'.img(array('src' => 'images/arrow_up.png'  , 'alt' => 'Subir',  'title' => 'Subir prioridad', 'border'=>'0')).'</a></div></td>
						<td>
							<img src="'.base_url().'images/circulorojo.png"     width="12" height="12" border="0" title="Muy Alta" />
							<img src="'.base_url().'images/circulonaranja.png"  width="12" height="12" border="0" title="Alta"     />
							<img src="'.base_url().'images/circuloamarillo.png" width="12" height="12" border="0" title="Media"    />
							<img src="'.base_url().'images/circuloazul.png"     width="12" height="12" border="0" title="Baja"     />
							<img src="'.base_url().'images/circuloverde.png"    width="12" height="12" border="0" title="Muy Baja" />
						</td>
						<td rowspan="2" style="text-align:right;"><div class="tema1"><a href="#" id="bajap">'.img(array('src' => 'images/arrow_down.png', 'alt' => 'Bajar',  'title' => 'Bajar prioridad', 'border'=>'0')).'</a></div></td>
					</tr><tr>
						<td style="font-size:0.3em;font-weight: bold;">Prioridad</td>
					</tr>
				</table>
				</td>
			</tr>
			<tr style="background:#CCDDCC;">
				<td><img src="'.base_url().'images/face-crying.png" alt="N" width="20" height="18" border="0" style="cursor:pointer" onclick="asignaestado(\'N\');" />Nuevo</td>
				<td><img src="'.base_url().'images/face-tired.png"  alt="P" width="20" height="18" border="0" style="cursor:pointer" onclick="asignaestado(\'P\');" />Pendiente</td>
			</tr>
			<tr style="background:#CCDDCC;">
				<td><img src="'.base_url().'images/face-cool.png"  alt="C" width="20" height="18" border="0" style="cursor:pointer" onclick="asignaestado(\'C\');"  />Cerrado</td>
				<td><img src="'.base_url().'images/face-smile.png" alt="R" width="20" height="18" border="0" style="cursor:pointer" onclick="asignaestado(\'R\');"  />Resuelto</td>
			</tr>
			<tr style="background:#CCDDCC;">
				<td><img src="'.base_url().'images/face-rocking.png"  alt="A" width="20" height="18" border="0" style="cursor:pointer" onclick="asignaestado(\'A\');"  />Aprobado</td>
				<td><img src="'.base_url().'images/dinero.png"        alt="F" width="20" height="18" border="0" style="cursor:pointer" onclick="asignaestado(\'F\');"  />Facturado</td>
			</tr>
			<tr style="background:#CCDDCC;">
				<td><img src="'.base_url().'images/megaphone2-40px.png"  alt="O" width="20" height="18" border="0" style="cursor:pointer" onclick="asignaestado(\'O\');"  />Notificado</td>
				<td><img src="'.base_url().'images/elimina4.png"         alt="D" width="20" height="18" border="0" style="cursor:pointer" onclick="asignaestado(\'D\');"  />Desaprobado</td>
			</tr>
			<tr>
				<td><div class="tema1"><a style="width:94px" href="#" id="cnotifica">Notificar</a></div></td>
				<td><div class="tema1"><a style="width:94px" href="#" id="caprobado">Aprobados</a></div></td>
			</tr>';

		$sidaincluir = $this->datasis->sidapuede('SFAC','INCLUIR%');
		if($sidaincluir){
			$WestPanel.= '<tr><td colspan="2" style="text-align:center;border-width:1px;border-style:solid;border-color:#CCCCCC;"><spam id="bffact" style="font-size:1.3em;font-weight:bold;cursor: pointer;">Facturar</spam></td></tr>';
		}

		$WestPanel.= '<tr>
					<td colspan="2" id="ladicional" ><div class="tema1"></td>
				</tr>
			</table>
			</div>
		</div> <!-- #LeftPane -->';


		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar conversacion'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro'),
			array('id'=>'ffact',   'title'=>'Facturar tickets'),
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$readyscript = "\tvar master = -1;\n";

		$funciones = '
	function festado(el, val, opts){
		var meco=\'<div><img src="'.base_url().'images/face-devilish.png" width="18" height="18" border="0" /></div>\';
		if ( el == "N" ){
			meco=\'<div><img src="'.base_url().'images/face-crying.png" width="20" height="18" border="0" /></div>\';
		} else if (el == "C") {
			meco=\'<div><img src="'.base_url().'images/face-cool.png" width="20" height="18" border="0" /></div>\';
		} else if (el == "R") {
			meco=\'<div><img src="'.base_url().'images/face-smile.png" width="20" height="20" border="0" /></div>\';
		} else if (el == "P") {
			meco=\'<div><img src="'.base_url().'images/face-tired.png" width="20" height="20" border="0" /></div>\';
		} else if (el == "A") {
			meco=\'<div><img src="'.base_url().'images/face-rocking.png" width="20" height="20" border="0" /></div>\';
		} else if (el == "F") {
			meco=\'<div><img src="'.base_url().'images/dinero.png" width="20" height="20" border="0" /></div>\';
		} else if (el == "O") {
			meco=\'<div><img src="'.base_url().'images/megaphone2-40px.png" width="20" height="20" border="0" /></div>\';
		} else if (el == "D") {
			meco=\'<div><img src="'.base_url().'images/elimina4.png" width="20" height="20" border="0" /></div>\';
		}
		return meco;
	};
	function fprioridad(el, val, opts){
		var meco=\'<div><img src="'.base_url().'images/circuloverde.png" width="20" height="18" border="0" /></div>\';
		if(el == "5"){
			meco=\'<div><img src="'.base_url().'images/circulorojo.png" width="20" height="18" border="0" /></div>\';
		}else if(el == "4"){
			meco=\'<div><img src="'.base_url().'images/circulonaranja.png" width="20" height="18" border="0" /></div>\';
		}else if(el == "3"){
			meco=\'<div><img src="'.base_url().'images/circuloamarillo.png" width="20" height="20" border="0" /></div>\';
		}else if(el == "2"){
			meco=\'<div><img src="'.base_url().'images/circuloazul.png" width="20" height="20" border="0" /></div>\';
		}else if(el == "1"){
			meco=\'<div><img src="'.base_url().'images/circuloverde.png" width="20" height="20" border="0" /></div>\';
		}
		return meco;
	}
';

		$param['WestPanel']  = $WestPanel;
		$param['funciones']  = $funciones;

		$param['readyLayout']  = $readyLayout;
		$param['readyscript']  = $readyscript;

		//$param['EastPanel']  = $EastPanel;
		$param['listados']   = $this->datasis->listados('BCAJ', 'JQ');
		$param['otros']      = $this->datasis->otros('BCAJ', 'JQ');
		//$param['funciones']  = $funciones;

		$param['centerpanel'] = $centerpanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['temas']       = array('proteo','darkness','anexos1');

		//$param['tema']     = 'bootstrap';
		$param['bodyscript'] = $bodyscript;
		$param['tabs']       = false;
		$param['encabeza']   = $this->titp;
		$param['tamano']     = $this->datasis->getintramenu( substr($this->url,0,-1) );

		$param['LayoutStyle']=  '.ui-jqgrid tr.jqgrow td { white-space:nowrap; }';

		$this->load->view('jqgrid/crud2',$param);
	}


	//******************************************************************
	//Funciones de los Botones
	//
	function bodyscript($grid0, $grid1){

		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function masterval(){ return master; };

		function asignacli(idcli){
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				$.post("'.site_url($this->url.'asignacli').'/"+idcli+"/"+ret.id,
					function(data){
						jQuery("#newapi'. $grid0.'").trigger("reloadGrid",[{current:true}]);
					}
				);
			}
		}

		function asignatcli(idscli,las){
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				$.each(idscli, function(i,idcli){
					$.post("'.site_url($this->url.'asignacli').'/"+idcli+"/"+ret.id,
						function(data){
							if(idcli==las){
								jQuery("#newapi'. $grid0.'").trigger("reloadGrid",[{current:true}]);
							}
						}
					);
				});
			}
		}

		function eliminacli(id){
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				$.post("'.site_url($this->url.'eliminacli').'/"+ret.tid,
					function(data){
						jQuery("#newapi'. $grid0.'").trigger("reloadGrid",[{current:true}]);
					}
				);
			}
		}

		function asignaestado(estado){
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				if(estado=="F" || estado=="A"){
					var adds = "<input type=\'hidden\' value=\'\' name=\'fofactura\' id=\'fofactura\'>";
					var btns;
					if(estado=="F"){
						btns = {"Elejido":"-", "Notificados":"O", "Aprobados":"A"};
						adds = " Factura: <input type=\'text\' name=\'fofactura\' id=\'fofactura\' size=\'14\'>";
					}else if(estado=="A"){
						btns = {"Elejido":"-", "Notificados":"O"};
					}

					$.prompt("<h2>Que tickets desea marcar?</h2>"+adds,{
						buttons: btns,
						submit: function(e,v,m,f){
							var uurl;
							if(v=="-"){
								uurl = "'.site_url($this->url.'asignaestado').'/"+estado+"/"+ret.id;
							}else{
								uurl = "'.site_url($this->url.'asignaestado').'/"+estado+"/"+ret.id+"/"+v;
							}

							$.post(uurl,{"fact":$("#fofactura").val()} ,function(data){ jQuery("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);});
						}
					});
				}else{
					$.post("'.site_url($this->url.'asignaestado').'/"+estado+"/"+ret.id,
						function(data){
							jQuery("#newapi'. $grid0.'").trigger("reloadGrid",[{current:true}]);
							if(estado=="R"){
								jQuery("#newapi'. $grid0.'").editGridRow(id);
							}
						}
					);
				}
			}
		}

		$(function(){
			$( "input:submit, a, button", ".otros" ).button();
		});
		';

		$bodyscript .= '
		$("#subep").click(function() {
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				$.get("'.base_url().'supervisor/ticketc/subep/"+id,
				function(data){
					jQuery("#newapi'. $grid0.'").trigger("reloadGrid",[{current:true}]);
				});
			} else { $.prompt("<h1>Por favor Seleccione un Ticket</h1>");}
		});
		';

		$bodyscript .= '
		$("#identifi").click(function(){
			$.post("'.site_url($this->url.'identifi').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"Identificadores", width: 340, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';

		$bodyscript .= '
		$("#bajap").click(function() {
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = jQuery("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				$.get("'.base_url().'supervisor/ticketc/bajap/"+id,
				function(data){
					jQuery("#newapi'. $grid0.'").trigger("reloadGrid",[{current:true}]);
				});
			} else { $.prompt("<h1>Por favor Seleccione un Ticket</h1>");}
		});
		';

		$bodyscript .= '
		jQuery("#cestado").click( function(){
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'. $grid1.'").jqGrid(\'getRowData\',id);
				$.prompt(
					"<h1>Cambiar Estado del Ticket "+id+"</h1>",
					{
						buttons: {"Cer.":1,  "Res.":2, "Pen.":3, "Apro.":4, "Fact.":5 }, focus: 0,
						submit: function(e,v,m,f){
							if(v != 0){
								$.get("'.base_url().'supervisor/ticketc/cestado/"+id+"/"+v, function(data){ $("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]); });
							}
						}
					}
				);
			}else{
				$.prompt("<h1>Por favor Seleccione un Ticket</h1>");
			}
		});
		';

		$bodyscript .= '
		jQuery("#cnotifica").click( function(){
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);

				$.post("'.site_url($this->url.'ticketres').'/"+ret.tid,
					function(data){
						$("#fedita").html(data);
						//$("#fedita").dialog( { title:"Identificadores", width: 340, height: 400, modal: true } );
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
					}
				);

			}else{
				$.prompt("<h1>Por favor Seleccione un Ticket</h1>");
			}
		});';

		$bodyscript .= '
		jQuery("#caprobado").click( function(){
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);

				$.post("'.site_url($this->url.'ticketres').'/"+ret.tid+"/A",
					function(data){
						$("#fedita").html(data);
						//$("#fedita").dialog( { title:"Identificadores", width: 340, height: 400, modal: true } );
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
					}
				);

			}else{
				$.prompt("<h1>Por favor Seleccione un Ticket</h1>");
			}
		});';

		$bodyscript .= '
		jQuery("#bffact").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret  = $("#newapi'.$grid0.'").getRowData(id);
				var uurl = "'.site_url('ventas/sfactickets/creafromticket/N').'/"+ret.tid+"/create";
				$.post(uurl).done(
				function(data){
					$("#ffact").html(data);
					$("#ffact").dialog("open");
				});
			}
		});';

		$bodyscript .= '
		jQuery("#a1").click( function(){
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = jQuery("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.base_url().'formatos/ver/TICKETC/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
			} else { $.prompt("<h1>Por favor Seleccione un Movimiento</h1>");}
		});
		';


		$bodyscript .= '
		function tiketadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").dialog({title:"Agregar un nuevo ticket"});
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function tiketedit(){
			var id     = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				$.post("'.site_url($this->url.'dataedit/modify').'/"+ret.numero, function(data){
				$("#fedita").dialog({title:"Agregar resuesta a ticket "+id});
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function tiketshow(){
			var id     = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				$.post("'.site_url($this->url.'mostrar').'/"+ret.numero, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function tiketdel() {
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+ret.numero, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								jQuery("#newapi'.$grid0.'").trigger("reloadGrid");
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
			';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 450, width: 700, modal: true,
			buttons: {
				"Guardar": function() {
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
								if (json.status == "A"){
									selid = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid",[{current:true}]);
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
				"Cancelar": function(){
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
					selid = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
					$("#fedita").html("");
					$( this ).dialog( "close" );
					if(selid){
						jQuery("#newapi'.$grid0.'").jqGrid("setSelection",selid);
					}
				}
			},
			close: function() {
				$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
				selid = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				$("#fedita").html("");
				if(selid){
					jQuery("#newapi'.$grid0.'").jqGrid("setSelection",selid);
				}
			}
		});';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 450, width: 700, modal: true,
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

		//Convierte Factura
		$bodyscript .= '
			$("#ffact").dialog({
				autoOpen: false, height: 580, width: 870, modal: true,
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
										window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
										$("#ffact").dialog("close");
										jQuery("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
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

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'true';

		$estado    = array('N'=>'Nuevo','P'=>'Pendiente','R'=>'Resueltos','C'=>'Cerrado');
		$prioridad = array('1'=>'Muy Alta','2'=>'Alta','3'=>'Media','4'=>'Baja','5'=>'Muy baja');

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('N&uacute;m.');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 50,
			'editable'      => 'false',
			'search'        => 'true',
			'editoptions'   => '{ readonly: "readonly", size:8 }'
		));

		$grid->addField('prioridad');
		$grid->label('Prioridad');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 60,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"1":"1 Muy Alta","2":" 2 Alta","3":" 3 Media","4":" 4 Baja","5":"5 Muy baja" } }',
			'formatter'     => 'fprioridad'
		));

		$grid->addField('estado');
		$grid->label('Estado');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
			'formatter'     => 'festado'
		));

		$grid->addField('estampa');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 130,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('cliente');
		$grid->label('C.Cliente');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
		));


		$grid->addField('sclinom');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
		));

		$grid->addField('asunto');
		$grid->label('Asunto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
		));

/*
		$grid->addField('actualizado');
		$grid->label('Actualizado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 120,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 50 }'
		));
*/

		$grid->addField('contenido');
		$grid->label('Contenido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 400,
			'edittype'      => "'textarea'",
			'editoptions'   => "{ rows:24, cols:80}",
			'formoptions'   => '{ label:"Cont." }'
		));

		$grid->addField('hora');
		$grid->label('Horas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); $(elem).focus(function (){ $(elem).select(); }); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('nombre');
		$grid->label('Solicitante');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 120,
			'edittype'      => "'text'",
		));

		$grid->addField('email');
		$grid->label('E-Mail');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 180,
			'edittype'      => "'text'",
		));

		$grid->addField('notificado');
		$grid->label('F.Notificaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 130,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('cnotifica');
		$grid->label('Notificaciones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 65,
			'editrules'     => '{ required:true }',
			//'formatter'     => "'number'",
		));

		$grid->addField('montohora');
		$grid->label('Monto/Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
		));

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
		));

		$grid->addField('monto');
		$grid->label('Monto/Esp.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'formatter'     => "'number'",
		));

		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
		));

		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ label:"Factura", size:10, maxlength: 8 }',
		));

		$grid->addField('asignaco');
		$grid->label('Asignado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
		));

		$grid->addField('messageid');
		$grid->label('MessageID');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
		));

/*
		$grid->addField('padre');
		$grid->label('Padre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));


		$grid->addField('pertenece');
		$grid->label('Pertenece');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
		));
*/

		$grid->addField('id');
		$grid->label('id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 50,
			'hidden'        => 'true',
			'search'        => 'false',
			'editoptions'   => '{ readonly: "readonly", size:8 }'
		));

		$grid->addField('tid');
		$grid->label('tid');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 50,
			'hidden'        => 'true',
			'search'        => 'false',
			'editoptions'   => '{ readonly: "readonly", size:8 }'
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('170');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		//$grid->setOndblClickRow(',ondblClickRow: function(rid){ $(gridId1).jqGrid("viewGridRow", rid, {closeOnEscape:true}); }');

		$grid->setOnSelectRow(' function(id){
				if (id){
					var ret = $("#titulos").getRowData(id);
					jQuery(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					jQuery(gridId2).trigger("reloadGrid");
					master = id;
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			}'
		);

		$grid->setFormOptionsE('
			closeAfterEdit:true,
			mtype: "POST",
			width: 620,
			height:400,
			closeOnEscape: true,
			top: 50,
			left:20,
			recreateForm:true,
			afterSubmit: function(a,b){
				if (a.responseText.length > 0)
					$.prompt(a.responseText);
					return [true, a ];
				}
		');

		$grid->setFormOptionsA('
			closeAfterAdd:true,
			mtype: "POST",
			width: 620,
			height:400,
			closeOnEscape: true,
			top: 50,
			left:20,
			recreateForm:true,
			afterSubmit: function(a,b){
				if (a.responseText.length > 0)
					$.prompt(a.responseText);
				return [true, a ];
			}
		');


		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		$grid->setAfterPager(
'		{beforeShowForm: function ($form) {
			$form.css({"max-height":0.50*screen.height+"px","width": "680px"});
			$form.find("td.DataTD").each(function () {
				var $this = $(this), html = $this.html();
				if (html.substr(0, 6) === "&nbsp;") {
					$(this).html(html.substr(6));
				}
				$this.children("span").css({
					overflow: "auto",
					"text-align": "inherit",
					display: "inline-block",
					"max-height": "350px",
					"width": "590px"
				});
			});
			$form.find("td.CaptionTD").each(function () {
				var $this = $(this), html = $this.html();
				$this.removeAttr("width");
				$this.attr("width","80");


			});
			},
			width: 700}');


		#show/hide navigations buttons   td.DataTD
		$grid->setAdd(true);
		$grid->setEdit(true);
		$grid->setDelete(true);
		$grid->setSearch(true);
		$grid->setRowNum(20);
		$grid->setShrinkToFit('false');

		//$grid->setOndblClickRow('');

		$grid->setBarOptions('addfunc: tiketadd, editfunc: tiketedit, delfunc: tiketdel, viewfunc: tiketshow');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('view_ticketc');
		$mWHERE[] = array( '','padre','S','' );

		$response   = $grid->getData('view_ticketc', array(array()), array(), false, $mWHERE,'view_ticketc.tid', 'desc' );

		$rs = $grid->jsonresult( $response);
		echo $rs;

	}


	//******************************************************************
	// Guarda la Informacion
	//
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;
		$arr_id = explode('.',$id);
		$id     = intval($arr_id[1]);

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){

		}elseif($oper == 'edit'){

			$row = $this->datasis->damerow("SELECT estado FROM ticketitcli WHERE id=${id}");
			if(empty($row)){
				echo 'Registro no encontrado';
				return false;
			}
			$estado = $row['estado'];
			if($estado=='A' || $estado=='F'){
				if(isset($data['hora']))      unset($data['hora']);
				if(isset($data['montohora'])) unset($data['montohora']);
			}

			$posibles=array('hora','prioridad','factura','montohora');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			$this->db->where('id',$id);
			$this->db->update('ticketitcli',$data);
			echo 'Registro guardado';
			logusu('ticketc',"Ticket ${id} MODIFICADO");
		} elseif($oper == 'del') {
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM tiket WHERE id='$id' ");
			if($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			}else{
				$this->db->simple_query("DELETE FROM ticketc WHERE id=$id ");
				logusu('TICKETC',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		}
	}

	function settData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));

		$data   = $_POST;
		$mcodp  = 'id';
		$check  = 0;

		if($id==0) return;
		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			//if(false == empty($data)){
			//	$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM ticketcidt WHERE `${mcodp}`=".$this->db->escape($data[$mcodp])));
			//	if($check == 0){
			//		$this->db->insert('ticketcidt', $data);
			//		echo 'Registro Agregado';
			//		logusu('TICKETCIDT',"Registro ????? INCLUIDO");
			//	}else{
			//		echo "Ya existe un registro con ese $mcodp";
			//	}
			//}else{
			//	echo "Fallo Agregado!!!";
			//}
		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM ticketcidt WHERE id=${id}");
			if($nuevo <> $anterior){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM ticketcidt WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE ticketcidt SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("ticketcidt", $data);
				logusu('TICKETCIDT',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo 'Registros cambiados';
			}else{
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('ticketcidt', $data);
				logusu('ticketc',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		}elseif($oper == 'del'){
			//$meco = $this->datasis->dameval("SELECT $mcodp FROM ticketcidt WHERE id=${id}");
			$check =  intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM ticketcidt WHERE id=${id}"));
			if($check>0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			}else{
				$this->db->query("DELETE FROM ticketcidt WHERE id=$id ");
				logusu('ticketc',"Registro ????? ELIMINADO");
				echo 'Registro Eliminado';
			}
		}
	}

	function chrepe($cod){
		if(empty($cod)) return true;
		if(array_search($cod, $this->chrepetidos)===false){
			$this->chrepetidos[]=$cod;
			return true;
		}else{
			$this->validation->set_message('chrepe', 'El cliente '.$cod.' esta repetido');
			return false;
		}
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridIt( $deployed = false ){
		$i      = 1;
		$editar = 'true';

		$estado    = array('N'=>'Nuevo','P'=>'Pendiente','R'=>'Resueltos','C'=>'Cerrado','A'=>'Aprobado','F'=>'Facturado');
		$prioridad = array('1'=>'Muy Alta','2'=>'Alta','3'=>'Media','4'=>'Baja','5'=>'Muy baja');

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 50,
			'hidden'        => 'true',
			'search'        => 'false',
			'editoptions'   => '{ readonly: "readonly", size:8 }'
		));

		$grid->addField('estampa');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 130,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('pertenece');
		$grid->label('Pertenece');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 50,
			'edittype'      => "'text'",
			'hidden'        => "true",
			'editrules'     => "{ edithidden:true,  }",
			'editoptions'   => '{ readonly: "readonly", size:8, value: masterval }'
		));

/*
		$grid->addField('actualizado');
		$grid->label('Actualizado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 90,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));
*/
		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 50 }'
		));

		$grid->addField('contenido');
		$grid->label('Contenido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 550,
			'edittype'      => "'textarea'",
			'editoptions'   => "{ rows:20, cols:80}",
			'formoptions'   => '{ label:"Cont." }'
		));
/*
		$grid->addField('prioridad');
		$grid->label('Prioridad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
		));

		$grid->addField('estado');
		$grid->label('Estado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));
*/

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('90');
		//$grid->setTitle($this->titp);
		//$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setOndblClickRow(',ondblClickRow: function(rid){ $(gridId2).jqGrid("viewGridRow", rid, {closeOnEscape:true}); }');

		//$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 680, height:500, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setFormOptionsA('
			closeAfterAdd:true,
			mtype: "POST",
			width: 680,
			height:500,
			closeOnEscape: true,
			top: 50, left:20,
			recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},
			beforeInitData: function(){
				if ( master > 0 ){
					return true;
				} else {
					$.prompt("<h1>Seleecione un Ticket</h1>");
					return false;
				}
			}
       ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		$grid->setAfterPager(
'		{beforeShowForm: function ($form) {
			$form.css({"max-height":0.50*screen.height+"px","width": "680px"});
			$form.find("td.DataTD").each(function () {
				var $this = $(this), html = $this.html();
				if (html.substr(0, 6) === "&nbsp;") {
					$(this).html(html.substr(6));
				}
				$this.children("span").css({
					overflow: "auto",
					"text-align": "inherit",
					display: "inline-block",
					"max-height": "350px",
					"width": "590px"
				});
			});
			$form.find("td.CaptionTD").each(function () {
				var $this = $(this), html = $this.html();
				$this.removeAttr("width");
				$this.attr("width","80");
			});
			},
                width: 700}');



		#show/hide navigations buttons
		$grid->setAdd(true);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdataIt/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdataIt/'));

		if ($deployed) {
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdataIt() {
		$id = $this->uri->segment(4);
		if($id == false ){
			$id = $this->datasis->dameval("SELECT MAX(id) AS v FROM view_ticketc WHERE padre='S' AND estado NOT IN ('C','R')");
		}
		$arr_id = explode('.',$id);
		$id = intval($arr_id[0]);

		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('view_ticketc');
		$mWHERE[] = array( '','padre','N','' );
		$mWHERE[] = array( '','pertenece',$id,'' );

		$response   = $grid->getData('view_ticketc', array(array()), array(), false, $mWHERE, 'view_ticketc.numero', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	//
	function setDataIt(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$data['usuario'] = $this->secu->usuario();
				$data['estampa'] = date('Y-m-d H:i:s');
				$data['estado']  = 'N';
				$data['padre']   = 'N';
				$this->db->insert('ticketc', $data);
				$id = $this->db->insert_id();

				// Modifica El Padre
				$this->db->where('id', $data['pertenece']);
				$this->db->update('ticketc',array('estado'=>'P'));
				echo 'Registro Agregado';
				logusu('TICKETC',"Registro Numero $id Pertenece ".$data['pertenece']." INCLUIDO");
			} else
				echo "Fallo Agregado!!!";

		}elseif($oper == 'edit'){
			//unset($data['ubica']);
			//$this->db->where('id', $id);
			//$this->db->update('tiket', $data);
			//logusu('TIKET',"Registro ????? MODIFICADO");
			echo "Registro Modificado";

		}elseif($oper == 'del'){
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM tiket WHERE id='$id' ");
			if($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			}else{
				$this->db->simple_query("DELETE FROM ticketc WHERE id=$id ");
				logusu('TICKETC',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		}
	}



	//******************************************************************
	// Baja la Prioridad
	//
	function bajap(){
		$id     = $this->uri->segment($this->uri->total_segments());
		$arr_id = explode('.',$id);
		if(count($arr_id)<=1) return false;
		$id     = intval($arr_id[1]);
		if($id>0){
			$prioridad = $this->datasis->dameval("SELECT prioridad FROM ticketitcli WHERE id=${id}");
			if($prioridad<=1){
				echo 'No puede Bajarla del Minimo';
			}else{
				$prioridad = $prioridad - 1;
				$this->db->where('id', $id);
				$this->db->update('ticketitcli', array('prioridad'=>$prioridad));
				echo 'Prioridad Disminuida';
			}
		}else{
			echo 'Error de seleccion';
		}
	}


	//******************************************************************
	// Baja la Prioridad
	//
	function subep(){
		$id     = $this->uri->segment($this->uri->total_segments());
		$arr_id = explode('.',$id);
		if(count($arr_id)<=1) return false;
		$id = intval($arr_id[1]);
		if($id>0){
			$prioridad  = $this->datasis->dameval("SELECT prioridad FROM ticketitcli WHERE id=${id}");
			if($prioridad>=5){
				echo 'No puede Subirla mas del Maximo';
			}else{
				$prioridad = $prioridad + 1;
				$this->db->where('id', $id);
				$this->db->update('ticketitcli', array('prioridad'=>$prioridad));
				echo 'Prioridad Aumentada';
			}
		}else{
			echo 'Error de seleccion';
		}
	}

	function shellnotic(){
		if($this->secu->es_shell()){
			$sql = 'SELECT MAX(c.id) AS id,TRIM(b.email) AS email, TRIM(b.emailnoti) AS emailnoti, SUM(c.hora) AS horas, SUM(COALESCE(c.monto,0)) AS monto
				FROM ticketitcli AS c JOIN scli AS b ON c.cliente=b.cliente
				WHERE c.estado IN ("R","O") AND (LENGTH(TRIM(b.email))>0 OR LENGTH(TRIM(b.emailnoti))>0) AND c.cnotifica<=4
				GROUP BY b.cliente HAVING horas>0 OR monto>0';
			$query = $this->db->query($sql);
			if($query->num_rows()>0){
				foreach($query->result() as $row){
					$email = empty($row->emailnoti)?$row->email:$row->emailnoti;
					if(empty($email)) continue;
					$this->ticketres($row->id,'P',$email);
				}
			}
		}
	}

	function ajustehora(){ //Ajusta precio por montos de la epoca a tickets viejos
		$minyear = $this->datasis->dameval('SELECT YEAR(MIN(a.estampa)) FROM ticketc AS a JOIN ticketitcli AS b ON a.id=b.id_ticketc WHERE b.estado="R" AND (b.montohora<=0 OR b.montohora IS NULL)');
		if(empty($minyear)) return false;

		$ticcod = $this->datasis->traevalor('SINVTICKET');
		if(empty($ticcod)) return false;
		$dbticcod = $this->db->escape($ticcod);

		$sql = "CREATE TEMPORARY TABLE listprecio SELECT
		a.fecha, ROUND(AVG(a.preca*(1+b.iva/100)),2) AS precio1
		FROM sitems AS a
		JOIN sinv   AS b ON a.codigoa=b.codigo
		WHERE a.codigoa=${dbticcod}  AND a.fecha>=${minyear}0101
		GROUP BY a.fecha";
		$ban = $this->db->simple_query($sql);
		if($ban==false){ exit('No se pudo crear la tabla temporal'); }

		$aft = 0;
		$sql = 'SELECT DATE_FORMAT(b.estampa,"%Y%m%d") AS fecha
			FROM ticketitcli AS c JOIN ticketc AS b ON b.id=c.id_ticketc
			WHERE c.estado="R" AND (c.montohora<=0 OR c.montohora IS NULL) AND b.estampa<= DATE_SUB(CURDATE(),INTERVAL 2 MONTH)
			GROUP BY fecha';
		$query = $this->db->query($sql);
		if($query->num_rows()>0){
			foreach($query->result() as $row){
				$fecha   = $row->fecha;
				$dbfecha = $this->db->escape($row->fecha);
				$precio  = $this->datasis->dameval("SELECT precio1 FROM listprecio WHERE fecha<=${dbfecha} ORDER BY fecha DESC LIMIT 1");
				$precio  = floatval($precio);
				if($precio>0){
					$sql = "UPDATE ticketitcli AS a JOIN ticketc AS b ON a.id_ticketc=b.id SET a.montohora=${precio} WHERE a.estado='R' AND b.estampa BETWEEN '${fecha}000000' AND '${fecha}235959'";
					$ban = $this->db->simple_query($sql);
					if($ban==false){ echo $sql; }
					$affec= $this->db->affected_rows();
					$aft += $affec;
				}
			}
			echo "Tickets afectados: ${aft}";
		}
	}

	function ticketres($id=0,$aprob='P',$eemail=false){
		$this->config->load('notifica');
		$this->embededimage = array();
		$dbid  = intval($id);
		if($dbid<=0){
			echo 'No hay asignacion de cliente';
			return false;
		}
		$tabla = '';
		$sql   = 'SELECT b.cliente,TRIM(b.emailnoti) AS emailnoti,
			b.nombre, TRIM(b.email) AS email
			FROM ticketc     AS a
			JOIN ticketitcli AS c ON a.id=c.id_ticketc
			JOIN scli        AS b ON c.cliente=b.cliente
			WHERE c.id='.$dbid;
		$rrow  = $this->datasis->damerow($sql);
		if(!empty($rrow)){
			$email   = (empty($eemail))? $this->input->post('email'):$eemail;
			$cliente = trim($rrow['cliente']);
			$nombre  = trim($rrow['nombre']);

			if($email===false){
				$email   = ($aprob=='A')? '' : empty($rrow['emailnoti'])?$rrow['email']:$rrow['emailnoti'];
				$tabla  .= "<h3>(${cliente}) ${nombre}</h3>";

				$url   = site_url($this->url.'ticketres/'.$id.'/'.$aprob);
				$tabla.= $this->_ticketres($cliente,($aprob=='A'));
				$tabla.= "<p style='text-align:center;'><form id='df1' action='${url}'>";
				$tabla.= '<label for="email">E-mail:</label> <input type="text" name="email" style="width:100%" value="'.$email.'">';
				$tabla.= '</form></p>';
			}else{
				$email= trim($email);
				$sta  = array('status' =>'B','mensaje'=>'');
				$this->load->library('form_validation');

				if(!$this->form_validation->valid_email($email)){
					$sta['mensaje'] = 'E-mail invalido';
				}else{
					$nbody = $this->_ticketres($cliente,($aprob=='A'));
					if(!empty($nbody)){
						$body = "Estimado cliente ${nombre},<br><br>";
						if($aprob=='A'){
							$body .= 'Han sido marcado como aprobados los siguientes tickets y/o servicio especiales: <p><div style="border-radius:8px;background:#F2F2FF;padding:0.8em;">'.$nbody.'</div></p>';
							$body .= 'Se va a proceder a realizar la factura respectiva<br><br>';
							$body .= '<p>Gracias de antemano.<br>';
							$body .= '<b style="font-size:0.8em">Equipo de Soporte.</b></p>';
						}else{
							//Gestiona la notificacion
							$dbcliente=$this->db->escape($cliente);
							$hash =''; $cananot=1;$id_tnoti=0;
							$mSQL  = "SELECT id, hash FROM ticketnoti WHERE status='A' AND cliente=${dbcliente} LIMIT 1";
							$rowval= $this->datasis->damerow($mSQL);
							if(!empty($rowval)){
								$id_tnoti = intval($rowval['id']);
								if($id_tnoti>0){
									$mSQL     = "SELECT COUNT(*) AS v FROM ticketitcli AS a LEFT JOIN ticketitnoti AS b ON b.id_ticketitcli=a.id AND b.id_ticketnoti=${id_tnoti} WHERE  a.estado IN ('O','R') AND a.cliente=${dbcliente} AND b.id_ticketitcli IS NULL";
									$cananot  = $this->datasis->dameval($mSQL);
									$cananot  = intval($cananot);

									$dbemail = $this->db->escape($email);
									$sql = "UPDATE ticketnoti SET email=${dbemail} WHERE id=${id_tnoti}";
									$ban = $this->db->simple_query($sql);
								}
							}

							if($cananot==0){
								$hash   = $rowval['hash'];
							}else{
								$mSQL = "UPDATE ticketnoti SET status='V' WHERE cliente=${dbcliente} AND status='A'";
								$ban=$this->db->simple_query($mSQL); //Vence la notificacion anterior

								$data = array();
								$data['email']   = $email;
								$data['cliente'] = $cliente;
								$data['status']  = 'A';
								$data['estampa'] = date('Y-m-d H:i:s');
								$data['usuario'] = $this->secu->usuario();

								$mSQL=$this->db->insert_string('ticketnoti', $data);
								$ban=$this->db->simple_query($mSQL);
								$id_ticketnoti=$this->db->insert_id();

								$mSQL="INSERT INTO ticketitnoti (id_ticketitcli,id_ticketnoti)
									SELECT b.id,${id_ticketnoti} FROM ticketitcli AS b JOIN ticketc AS a ON b.id_ticketc=a.id WHERE b.cliente=${dbcliente} AND b.estado IN ('O','R') AND a.padre='S'";
								$ban=$this->db->simple_query($mSQL);
								if($ban==false){ memowrite($mSQL,'ticketc'); }

								$ct = intval($this->datasis->dameval("SELECT COUNT(*) AS v FROM ticketitnoti WHERE id_ticketnoti=${id_ticketnoti}"));
								$hash = $id_ticketnoti.str_pad($ct,3,'0',STR_PAD_LEFT);
								do{
									$hash = md5($hash);
									$dbhash=$this->db->escape($hash);
									$cana = $this->datasis->dameval("SELECT COUNT(*) AS v FROM ticketnoti WHERE hash=${dbhash}");
									$cana = intval($cana);
								}while($cana>0);

								$mSQL = "UPDATE ticketnoti SET hash=${dbhash} WHERE id=${id_ticketnoti}";
								$ban=$this->db->simple_query($mSQL);
							}
							//Fin de la gestion de la notificacion


							$body .= 'Hasta el momento se han marcado como resuelto los siguientes tickets y/o servicio especiales: <p><div style="border-radius:8px;background:#F2F2FF;padding:0.8em;">'.$nbody.'</div></p>';
							$body .= 'Si esta conforme con el servicio haga click en el siguiente bot&oacute;n: ';
							$body .= "<p style='text-indent: 15px'><a href='http://www.proteoerp.org/gticket/${hash}/A' style='-webkit-border-radius: 4px;-moz-border-radius: 4px;border-radius: 4px;border: solid 1px #20538D;text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.4);-webkit-box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 1px rgba(0, 0, 0, 0.2);-moz-box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 1px rgba(0, 0, 0, 0.2);box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 1px rgba(0, 0, 0, 0.2);background: #00AD00;color: #FFF;padding: 8px 12px;text-decoration: none;'>S&iacute; estoy de acuerdo con la totalidad del servicio</a></p>";
							$body .= '<br />En caso de no estar conforme con el servicio o tiene alguna objeci&oacute;n con alg&uacute;n ticket haga click en el siguiente bot&oacute;n: ';
							$body .= "<p style='text-indent: 15px'><a href='http://www.proteoerp.org/gticket/${hash}/D' style='-webkit-border-radius: 4px;-moz-border-radius: 4px;border-radius: 4px;border: solid 1px #20538D;text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.4);-webkit-box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 1px rgba(0, 0, 0, 0.2);-moz-box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 1px rgba(0, 0, 0, 0.2);box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 1px rgba(0, 0, 0, 0.2);background: #F05841;color: #FFF;padding: 8px 12px;text-decoration: none;'>No estoy de acuerdo con la totalidad del servicio</a></p>";
							$body .= '<br />Para nuevas solicitudes o dudas favor escribir al correo: <b>canal-soporte@proteoerp.org</b>.';
							//$body .= 'Por favor manifieste su conformidad al correo <b>soporte@proteoerp.org</b> para proceder a realizar la facturaci&oacute;n del servicio. <br><br>';
							$body .= '<p>Gracias de antemano.<br />';
							$body .= '<b style="font-size:0.8em">Equipo de Soporte.</b></p>';
						}

						$this->nmonit= false;
						$this->tipo  = 'html';
						$rt = $this->_mail($email,'Total acumulado de servicio '.date('d/m/Y'),$body,array('soporte@proteoerp.org','Soporte ProteoERP'));

						if($rt){
							$sta['status'] = 'A';
							$dbcliente= $this->db->escape($cliente);
							if($aprob!='A'){
								$precio = $this->datasis->dameval("SELECT precio1 FROM sinv WHERE codigo='HORAT'");
								$precio = floatval($precio);

								$sql = "UPDATE ticketitcli AS b JOIN ticketc AS a ON b.id_ticketc=a.id SET
									b.estado     = 'O',
									b.cnotifica  = COALESCE(b.cnotifica,0)+1,
									b.notificado = NOW(),
									b.montohora  = IF(b.montohora IS NOT NULL AND b.montohora>0,b.montohora,${precio})
								WHERE b.cliente=${dbcliente} AND b.estado IN ('R','O') AND a.padre='S'";
								$ban=$this->db->simple_query($sql);
							}
						}else{
							$sta['mensaje'] = 'E-mail no se pudo enviar: '.$this->error;
						}
					}else{
						$sta['mensaje'] = 'No hay tickets pendientes';
					}
				}

				$tabla = json_encode($sta);
			}
		}
		echo $tabla;
	}

	function _ticketres($cliente,$aprob=false){
		$dbcliente= $this->db->escape($cliente);
		$sal    = '';
		$precio = $this->datasis->dameval("SELECT precio1 FROM sinv WHERE codigo='HORAT'");
		$precio = floatval($precio);

		if($aprob){
			$wwestado="'A'";
		}else{
			$wwestado="'R','O'";
		}

		$canatick=$tmonto=$monto=0;
		$sespecial=array();
		$mSQL="SELECT a.id,a.estampa,a.nombre,a.contenido,b.hora,b.estado,b.monto,b.descrip,c.codigo,
			IF(b.montohora IS NOT NULL AND b.montohora>0,b.montohora,${precio})*b.hora AS costo
			FROM ticketc     AS a
			JOIN ticketitcli AS b ON b.id_ticketc=a.id
			LEFT JOIN sinv   AS c ON c.codigo=b.codigo
			WHERE b.cliente=${dbcliente} AND b.estado IN (${wwestado}) AND a.padre='S'
			ORDER BY nombre, estampa";
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$horas = $tmonto = 0;
			$sal .= '<table style="width:100%;border-radius:8px"><tr><th colspan=\'5\'>Servicios tickets horas</th></tr>';
			$sal .= '<tr style="background:#E7E7E7;"><th>N&uacute;mero</th><th>Fecha</th><th>Solcitante</th><th>Contenido</th><th>Horas invertidas</th><th>Costo</th></tr>';
			foreach($query->result() as $row){
				if(!empty($row->codigo)){
					$sespecial[] = $row;
					continue;
				}
				$tmonto += floatval($row->costo);
				$stcolor = ($row->estado=='O')? 'navy' : 'black';

				$sal .= '<tr>';
				$sal .= '<td style=\'color:'.$stcolor.';\'>'.$row->id.'</td>';
				$sal .= '<td>'.dbdate_to_human($row->estampa).'</td>';
				$sal .= '<td>'.$row->nombre.'</td>';
				$sal .= '<td style=\'font-size:0.7em;\'>'.$row->contenido.'</td>';
				$sal .= '<td style=\'font-size:1.1em;color:blue;text-align:right;font-weight:bold;\'>'.nformat($row->hora).'</td>';
				$sal .= '<td style=\'font-size:1em;color:blue;text-align:right;font-weight:bold;\'>'.nformat($row->costo).'</td>';
				$sal .= '</tr>';
				$horas += $row->hora;
				$canatick++;
			}

			if($horas>0){
				//$tmonto= $precio*$horas;
				$sal .= '<tr>';
				$sal .= "<td colspan='5' style='text-align:center;'>Total por servicio de tickets Bs: <b>".nformat($tmonto)."</b></td>";
				$sal .= '<td style=\'font-size:1.3em;color:green;text-align:right;font-weight: bold;background:#E7E7E7;\'>'.nformat($horas).'</td>';
				$sal .= '</tr>';
			}
			$sal .= '</table>';

			if($canatick==0) $sal = '';
			if(count($sespecial)>0){
				$monto = 0;
				$sal .= '<table style="width:100%;border-radius:8px"><tr><th colspan=\'5\'>Servicios especiales</th></tr>';
				$sal .= '<tr style="background:#E7E7E7;"><th>Ticket</th><th>Fecha</th><th>Solcitante</th><th>Descripci&oacute;n</th><th>Monto Bs.</th></tr>';
				foreach($sespecial as $row){
					$stcolor = ($row->estado=='O')? 'navy' : 'black';

					$sal .= '<tr>';
					$sal .= '<td style=\'color:'.$stcolor.';\'>'.$row->id.'</td>';
					$sal .= '<td>'.dbdate_to_human($row->estampa).'</td>';
					$sal .= '<td>'.$row->nombre.'</td>';
					$sal .= '<td style=\'font-size:0.7em;\'>'.$row->descrip.'</td>';
					$sal .= '<td style=\'font-size:1.1em;color:blue;text-align:right;font-weight:bold;\'>'.nformat($row->monto).'</td>';
					$sal .= '</tr>';
					$monto += $row->monto;
				}

				$sal .= '<tr>';
				$sal .= '<td colspan=\'4\' style=\'text-align:right;\'>Total servicios especiales Bs:</td>';
				$sal .= '<td style=\'text-align:right;font-weight: bold\'>'.nformat($monto).'</td>';
				$sal .= '</tr>';

				$sal .= '<tr>';
				$sal .= '<td colspan=\'4\' style=\'text-align:right;\'>Total monto a pagar Bs:</td>';
				$sal .= '<td style=\'font-size:1.3em;color:green;text-align:right;font-weight: bold;background:#E7E7E7;\'>'.nformat($tmonto+$monto).'</td>';
				$sal .= '</tr>';

				$sal .= '</table>';
			}
		}

		return $sal;
	}

	//******************************************************************
	// Baja la Prioridad
	//
	function cestado(){
		$id     = $this->uri->segment($this->uri->total_segments()-1);
		$arr_id = explode('.',$id);
		$id     = intval($arr_id[1]);
		$edo    = intval($this->uri->segment($this->uri->total_segments()));
		if($id>0 && $edo>0){
			if($edo == 1){
				$estado = 'C';
			}elseif($edo == 2){
				$estado = 'R';
			}elseif($edo == 3){
				$estado = 'P';
			}elseif($edo == 4){
				$estado = 'A';
			}elseif($edo == 5){
				$estado = 'F';
			}

			$this->db->where('id', $id);
			$this->db->update('ticketitcli', array('estado'=>$estado));
			echo 'Estado Cambiado';
		}else{
			echo 'Error de seleccion';
		}
	}



	//******************************************************************
	// DataEdit
	//
	function dataedit(){

		$this->rapyd->load('datadetails');

		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");

			var arr=$(\'input[name^="itcliente_"]\');
			jQuery.each(arr, function() {
				nom=this.name
				pos=this.name.lastIndexOf(\'_\');
				if(pos>0){
					ind     = this.name.substring(pos+1);
					autocod(ind);
				}
			});

		});

		function autocod(id){
			$("#itcliente_"+id).autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscascli').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#itsclinombre_"+id).val("");
									$("#itsclinombre_"+id+"_val").text("");

									$("#itsclirifci_"+id).val("");
									$("#itsclirifci_"+id+"_val").text("");
								}else{
									$.each(data,
										function(i, val){
											sugiere.push( val );
										}
									);
								}
								add(sugiere);
							},
					})
				},
				minLength: 2,
				select: function( event, ui ){
					$("#itcliente_"+id).attr("readonly", "readonly");

					$("#itsclinombre_"+id).val(ui.item.nombre);
					$("#itsclinombre_"+id+"_val").text(ui.item.nombre);

					$("#itsclirifci_"+id).val(ui.item.rifci);
					$("#itsclirifci_"+id+"_val").text(ui.item.rifci);

					setTimeout(function(){  $("#itcliente_"+id).removeAttr("readonly"); }, 1500);
				}
			});


			$("#itcodigo_"+id).autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscasinv').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term.trim()},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#itcodigo_" +id).val("");
									$("#itdescrip_"+id).val("");
									$("#itmonto_"+id).val("");
								}else{
									var ccana=Number(data[0].cana);
									if(data.length==1 && ccana>0){
										$("#itcodigo_"+id).data("ui-autocomplete")._trigger("select", "autocompleteselect", {item : data[0]});
										$("#itcodigo_"+id).autocomplete("close");
									}else{
										$.each(data,
											function(i, val){
												sugiere.push( val );
											}
										);
										add(sugiere);
									}
								}
							},
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#itcodigo_"+id).attr("readonly", "readonly");

					$("#itcodigo_"+id).val(ui.item.codigo);
					$("#itdescrip_"+id).val(ui.item.descrip);
					$("#itmonto_"+id).val(roundNumber(ui.item.base1*(1+(ui.item.iva/100)),2));

					setTimeout(function() {  $("#itcodigo_"+id).removeAttr("readonly"); }, 1500);
				},
				open: function() { $("#itcodigo_"+id).autocomplete("widget").width(420) }
			});
		}

		function post_add_ticketitcli(can){
			autocod(can);
		}';

		$do = new DataObject('ticketc');
		//$do->pointer('scli' ,'scli.cliente=ticketc.cliente','scli.nombre AS sclinombre,scli.rifci AS sclirifci','left');
		$do->rel_one_to_many('ticketitcli', 'ticketitcli', array('id'=>'id_ticketc'));
		$do->rel_pointer('ticketitcli','scli','ticketitcli.cliente=scli.cliente','scli.nombre AS itsclinombre, scli.rifci AS itsclirifci','left');

		$edit = new DataDetails('', $do);
		$edit->on_save_redirect=false;
		$edit->script($script,'create');
		$edit->script($script,'modify');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );

		//$edit->cliente  = new inputField('Cliente', 'cliente');
		//$edit->cliente->size =7;
		//$edit->cliente->rule ='trim|existescli';
        //
		//$edit->rifci = new inputField('Rif/CI','rifci');
		//$edit->rifci->pointer=true;
		//$edit->rifci->dbname ='sclirifci';
		//$edit->rifci->in='cliente';
		//$edit->rifci->type='inputhidden';
        //
		//$edit->sclinombre = new inputField('Nombre','sclinombre');
		//$edit->sclinombre->pointer=true;
		//$edit->sclinombre->dbname ='sclinombre';
		//$edit->sclinombre->type='inputhidden';
		//$edit->sclinombre->in = 'cliente';

		$edit->asunto = new inputField('Asunto','asunto');
		$edit->asunto->rule='required';
		$edit->asunto->style='width:70%';

		$edit->prioridad = new dropdownField('Prioridad', 'prioridad');
		$edit->prioridad->options(array('1'=>'Muy Alta','2'=>'Alta','3'=>'Media','4'=>'Baja','5'=>'Muy baja'));
		$edit->prioridad->insertValue=5;
		$edit->prioridad->style='width:100px';
		$edit->prioridad->in = 'asunto';

		$edit->contenido = new textareaField('Contenido','contenido');
		$edit->contenido->rule = '';
		//$edit->contenido->cols = 60;
		$edit->contenido->rows = 11;
		$edit->contenido->style='width:100%';

		$edit->nombre = new inputField('Solicitante','nombre');
		$edit->nombre->rule = 'required';

		$edit->email = new inputField('Correo','email');
		$edit->email->rule = 'valid_email';

		//comienza el detalle
		$edit->itcliente = new inputField('Cliente', 'itcliente_<#i#>');
		$edit->itcliente->db_name   = 'cliente';
		$edit->itcliente->rule      = 'trim|scliexiste|callback_chrepe';
		$edit->itcliente->rel_id    = 'ticketitcli';
		//$edit->itcliente->maxlength = 5;
		$edit->itcliente->size      = 10;
		//$edit->itcliente->append($btn);

		$edit->itsclirifci = new inputField('Rif/CI','itsclirifci_<#i#>');
		$edit->itsclirifci->pointer = true;
		$edit->itsclirifci->rel_id  = 'ticketitcli';
		$edit->itsclirifci->db_name = 'itsclirifci';
		$edit->itsclirifci->type    = 'inputhidden';
		$edit->itsclirifci->in      = 'itcliente_<#i#>';

		$edit->itsclinombre = new inputField('Nombre','itsclinombre_<#i#>');
		$edit->itsclinombre->pointer = true;
		$edit->itsclinombre->rel_id  = 'ticketitcli';
		$edit->itsclinombre->db_name = 'itsclinombre';
		$edit->itsclinombre->type    = 'inputhidden';
		$edit->itsclinombre->in      = 'itcliente_<#i#>';

		$edit->ithora = new hiddenField('Hora','ithora_<#i#>');
		$edit->ithora->rel_id  = 'ticketitcli';
		$edit->ithora->db_name = 'hora';
		$edit->ithora->in      = 'itcliente_<#i#>';

		$edit->itestado = new hiddenField('Estado','itestado_<#i#>');
		$edit->itestado->rel_id  = 'ticketitcli';
		$edit->itestado->db_name = 'estado';
		$edit->itestado->in      = 'itcliente_<#i#>';

		$edit->itprioridad = new hiddenField('Prioridad','itprioridad_<#i#>');
		$edit->itprioridad->rel_id  = 'ticketitcli';
		$edit->itprioridad->db_name = 'prioridad';
		$edit->itprioridad->in      = 'itcliente_<#i#>';

		$edit->itcodigo = new inputField('C&oacute;digo', 'itcodigo_<#i#>');
		$edit->itcodigo->size     = 12;
		$edit->itcodigo->db_name  = 'codigo';
		$edit->itcodigo->rel_id   = 'ticketitcli';
		$edit->itcodigo->rule     = 'existesinv';

		$edit->itmonto = new inputField('Monto', 'itmonto_<#i#>');
		$edit->itmonto->db_name   = 'monto';
		$edit->itmonto->css_class = 'inputnum';
		$edit->itmonto->rel_id    = 'ticketitcli';
		$edit->itmonto->maxlength = 12;
		$edit->itmonto->size      = 15;
		$edit->itmonto->autocomplete=false;
		$edit->itmonto->in = 'itcodigo_<#i#>';

		$edit->itdescrip = new textareaField('Descripci&oacute;n <#o#>', 'itdescrip_<#i#>');
		$edit->itdescrip->db_name= 'descrip';
		$edit->itdescrip->rel_id = 'ticketitcli';
		$edit->itdescrip->cols   = 40;
		$edit->itdescrip->rows   = 2;
		//fin del detalle

/*
		$edit->actualizado = new inputField('Actualizado','actualizado');
		$edit->actualizado->rule      = '';
		$edit->actualizado->size      = 10;
		$edit->actualizado->maxlength = 8;

		$edit->estado = new inputField('Estado','estado');
		$edit->estado->rule  = '';
		$edit->estado->size  = 3;
		$edit->estado->maxlength =1;
*/
		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		//$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		//$edit->estado = new autoUpdateField('estado','N', 'N');
		//$edit->padre  = new autoUpdateField('padre' ,'S', 'S');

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
			echo $edit->output;
		}
	}


	//******************************************************************
	// DataEdit
	//
	function datadeta(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$do = new DataObject('ticketc');
		$do->pointer('scli' ,'scli.cliente=ticketc.cliente','scli.nombre AS sclinombre,scli.rifci AS sclirifci','left');

		$edit = new DataEdit('', $do);
		$edit->on_save_redirect=false;
		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->script($script,'create');
		$edit->script($script,'modify');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );


		$edit->pertenece = new inputField('Pertenece','pertenece');
		$edit->pertenece->rule='integer';
		$edit->pertenece->css_class='inputonlynum';
		$edit->pertenece->size =12;
		$edit->pertenece->maxlength =20;
		$edit->pertenece->insertValue = $id;
		$edit->pertenece->readonly = true;

		$edit->prioridad = new dropdownField('Prioridad', 'prioridad');
		$edit->prioridad->options(array('1'=>'Muy Alta','2'=>'Alta','3'=>'Media','4'=>'Baja','5'=>'Muy baja'));
		$edit->prioridad->insertValue=5;

		$edit->contenido = new textareaField('Contenido','contenido');
		$edit->contenido->rule = '';
		$edit->contenido->cols = 60;
		$edit->contenido->rows = 11;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		//$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->estado = new autoUpdateField('estado','N', 'N');
		$edit->padre  = new autoUpdateField('padre' ,'N', 'N');

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			echo $edit->output;
		}
	}

	function identifi(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
			)
		);

		$grid->addField('cliente');
		$grid->label('Cliente');
		$grid->params(array(
			'width'     => 180,
			'editable'  => 'true',
			'edittype'  => "'text'",
			'editrules' => '{required:true}',
			'editoptions' => '{size:18}'
			)
		);

		$grid->addField('fromreg');
		$grid->label('E.Reg');
		$grid->params(array(
			'width'     => 180,
			'editable'  => 'true',
			'edittype'  => "'text'",
			'editrules' => '{required:true}',
			'editoptions' => '{size:40}'
			)
		);

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('320');
		$grid->setHeight('240');

		$grid->setUrlget(site_url($this->url.'/gettdata/'));
		$grid->setUrlput(site_url($this->url.'/settdata/'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= '</script>';
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;
	}

	//******************************************************************
	// Muestra la conversacion
	//
	function mostrar(){
		$id = $this->uri->segment($this->uri->total_segments());
		$id = intval($id);
		if($id==0) return false;
		$msalida = '';

		$mSQL = 'SELECT DATE(a.estampa) fecha, TIME(a.estampa) hora , a.usuario, b.us_nombre, a.contenido
			FROM ticketc a
			LEFT JOIN usuario b ON a.usuario=b.us_codigo
			WHERE a.id='.$id;
		$trae = $this->datasis->damereg($mSQL);

		$msalida .= '<table width="98%" align="center" cellspacing="0" cellpadding="0">';

		$msalida .= '<tr style="font-size:1.5em;background:#CCCCCC;border-bottom:1px solid;"><td>Ticket: <b>'.$id.'</b></td><td>Fecha: <b>'.dbdate_to_human($trae['fecha']).'</b></td><td>Hora: <b>'.$trae['hora'].'</b></td><td> Usuario: <b>'.$trae['us_nombre'].'</b></td></tr>';
		$contenido = str_replace("\n",'<br>',$trae['contenido']);
		$msalida .= '<tr><td colspan="4">'.$contenido.'</tdtd></tr>';

		$msalida .= '</table>';

		$mSQL = 'SELECT a.cliente, b.nombre, a.hora, c.codigo, a.monto,a.estado, e.observa, d.aprobado
			FROM ticketitcli AS a
			JOIN scli AS b ON a.cliente=b.cliente
			LEFT JOIN sinv AS c ON a.codigo=c.codigo
			LEFT JOIN ticketitnoti AS d ON d.id_ticketitcli=a.id
			LEFT JOIN ticketnoti   AS e ON d.id_ticketnoti=e.id AND e.status="C"

			WHERE a.id_ticketc='.$id.' ORDER BY cliente';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			foreach($query->result() as $row){
				$msalida .= '<p>Cliente: <b>('.$row->cliente.') ';
				$msalida .= $row->nombre.'</b>';
				$msalida .= (empty($row->codigo))? ' Hora: <b>'.nformat($row->hora).'</b> ': 'Monto: <b>'.nformat($row->monto).'</b> <br />';
				if(!empty($row->observa)){
					$msalida .= '<span style="font-size:0.8em"><b>'.$row->aprobado.'</b> '.$row->observa.'</span>';
				}
				$msalida .= '</p>';
			}
		}

		echo $msalida;
	}

	function _pre_insert($do){
		$do->set('padre' ,'S');
		//$do->set('estado','N');

		$cana=$do->count_rel('ticketitcli');
		for($i=0;$i<$cana;$i++){
			$itcliente = $do->get_rel('ticketitcli','cliente',$i);
			if(empty($itcliente)){
				$do->rel_rm('ticketitcli',$i);
				continue;
			}

			$do->set_rel('ticketitcli','hora'     ,0   ,$i);
			$do->set_rel('ticketitcli','prioridad','1' ,$i);
			$do->set_rel('ticketitcli','estado'   ,'N' ,$i);
		}

		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$email = trim($do->get('email'));

		$cana=$do->count_rel('ticketitcli');
		for($i=0;$i<$cana;$i++){
			$itcliente = $do->get_rel('ticketitcli','cliente',$i);
			if(empty($itcliente)){
				$do->rel_rm('ticketitcli',$i);
				continue;
			}
			$ithora = $do->get_rel('ticketitcli','hora',$i);
			if(empty($ithora)) $do->set_rel('ticketitcli','hora',0 ,$i);
			$itprioridad = $do->get_rel('ticketitcli','prioridad',$i);
			if(empty($itprioridad)) $do->set_rel('ticketitcli','prioridad','1' ,$i);
			$itestado = $do->get_rel('ticketitcli','estado',$i);
			if(empty($itestado)) $do->set_rel('ticketitcli','estado','N',$i);

			$dbitcliente = $this->db->escape($itcliente);
			$emailnoti = $this->datasis->dameval("SELECT TRIM(emailnoti) AS v FROM scli WHERE cliente=${dbitcliente}");
			if(empty($emailnoti) && !empty($email)){
				$dbemail = $this->db->escape($email);
				$this->db->simple_query("UPDATE scli SET emailnoti=${dbemail} WHERE cliente=${dbitcliente}");
			}
		}

		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$id  = intval($do->get('id'));
		$sql = "SELECT COUNT(*) AS v
			FROM ticketc      AS a
			JOIN ticketitcli  AS b ON a.id=b.id_ticketc
			JOIN ticketitnoti AS c ON b.id=c.id_ticketitcli
			WHERE a.id=${id}";
		$cana = $this->datasis->dameval($sql);
		$cana = intval($cana);

		if($cana>0){
			$do->error_message_ar['pre_del']='Ticket ya fue notificado';
			return false;
		}
		return true;
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Ticket ${primary} CREADO");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Ticket ${primary} MODIFICADO");
	}

	function _post_delete($do){
		$id = $do->get('id');
		$mSQL = "DELETE FROM ticketitcli WHERE it_ticketc=${id}";
		$this->db->simple_query($mSQL);

		$primary =implode(',',$do->pk);
		logusu($do->table,"Ticket ${primary} ELIMINADO");
	}

	function tabla($id=0){
		$arr_id = explode('.',$id);
		$id     = intval($arr_id[0]);
		if(count($arr_id)>1){
			$tid = intval($arr_id[1]);
		}else{
			$tid = 0;
		}
		$precio = $this->datasis->dameval("SELECT base1 FROM sinv WHERE codigo='HORAT'");
		$precio = floatval($precio);
		$salida = '';
		if($id>0){
			if($tid>0){
				$sql = "SELECT a.email,b.cliente
					FROM ticketc AS a
					LEFT JOIN ticketitcli AS b ON a.id=b.id_ticketc
				WHERE b.id=${tid}";
			}else{
				$sql = "SELECT a.email,'' AS cliente
					FROM ticketc AS a
				WHERE a.id=${id}";
			}
			$row = $this->datasis->damerow($sql);
			if(empty($row)) return false;
			$email    = trim($row['email']);
			$cliente  = trim($row['cliente']);
			$dbcliente= $this->db->escape($cliente);

			$salida .= '<table style="width:100%">';

			$noid = array();
			$mSQL = "SELECT c.id,b.cliente,b.nombre,c.hora,b.id AS scliid,c.estado, c.descrip, c.monto, d.codigo
				FROM ticketc     AS a
				JOIN ticketitcli AS c ON a.id=c.id_ticketc
				JOIN scli        AS b ON c.cliente=b.cliente
				LEFT JOIN sinv   AS d ON c.codigo=d.codigo
				WHERE a.id=${id}";
			$query   = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$noid[]  = $row->scliid;
					$hora    = floatval($row->hora);
					$descrip = addslashes($row->descrip);
					$salida .= '<tr style=\'background-color:#B9D7FF;\' title=\''.$descrip.' - '.nformat($row->monto).'\'><td><span style="cursor:pointer" onclick="eliminacli('.$row->id.')">'.$row->cliente.'</span></td><td style="font-size:0.6em">('.$row->estado.')'.$row->nombre.'</td><td align="right">'.$hora.'</td></tr>';
				}

			}

			if(!empty($email)){
				$siid= array();
				$las = 0;
				$ww  = (count($noid)>0)? 'AND b.id NOT IN ('.implode(',',$noid).')' : '';
				$dbemail = $this->db->escape($email);
				$mSQL    = "SELECT b.id,b.cliente,b.nombre
					FROM ticketc     AS a
					JOIN ticketitcli AS c ON a.id=c.id_ticketc
					JOIN scli        AS b ON c.cliente=b.cliente
					WHERE (a.email=${dbemail} OR b.email=${dbemail} OR b.emailnoti=${dbemail}) ${ww}
					GROUP BY b.id";
				$query   = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					foreach($query->result() as $row){
						$las     = intval($row->id);
						$siid[]  = $las;
						$salida .= '<tr><td><span style="cursor:pointer" onclick="asignacli('.$row->id.')">'.$row->cliente.'</span></td><td style="font-size:0.6em">'.$row->nombre.'</td><td></td></tr>';
					}
				}
				if(count($siid)>1){
					$salida .= '<tr><td colspan="3" style="text-align:center"><span style="cursor:pointer;font-size:0.6em" onclick="asignatcli('.json_encode($siid).','.$las.')"><b>Asignar a Todos</b></span></td></tr>';
				}
			}
			$salida .= '</table>';

			$rowval = $this->datasis->damerow("SELECT SUM(COALESCE(a.hora,0)) AS horas, SUM(IF(a.montohora IS NOT NULL AND a.montohora>0,a.montohora,${precio})*a.hora) AS monto FROM ticketitcli AS a JOIN ticketc AS b ON a.id_ticketc=b.id WHERE a.cliente=${dbcliente} AND a.estado IN ('R','O')");
			$vtotal = floatval($rowval['horas']);
			$mtotal = floatval($rowval['monto']);

			$rowval = $this->datasis->damerow("SELECT SUM(COALESCE(a.hora,0)) AS horas, SUM(IF(a.montohora IS NOT NULL AND a.montohora>0,a.montohora,${precio})*a.hora) AS monto FROM ticketitcli AS a JOIN ticketc AS b ON a.id_ticketc=b.id WHERE a.cliente=${dbcliente} AND a.estado='O'");
			$vnotif = floatval($rowval['horas']);
			$mnotif = floatval($rowval['monto']);

			$this->db->select_sum('a.monto*IF(tipo_doc IN ("FC","ND","GI"),1,-1)','saldo');
			$this->db->from('smov AS a');
			$this->db->where('a.cod_cli',$cliente);
			$q=$this->db->get();
			$row   = $q->row_array();
			$saldo = (empty($row['saldo']))? 0: $row['saldo'];

			$salida .= '<p>Cliente '.$cliente.' Horas: '.nformat($vtotal).' Bs.: <b style="font-weight: bold;color:navy">'.nformat($mtotal).'</b></p>';
			$salida .= '<p>Deuda: <b>'.nformat($saldo).'</b> Bs. Notif.: <b>'.nformat($mnotif).'</b> horas.</p>';

			$mSQL="SELECT
				AVG(DATEDIFF(a.fecha,c.vence)) AS dven,
				AVG(DATEDIFF(a.fecha,c.fecha)) AS dias
			FROM smov   AS a
			JOIN itccli AS b ON a.cod_cli=b.cod_cli AND a.tipo_doc=b.tipoccli AND a.numero=b.numccli
			JOIN smov   AS c ON b.cod_cli=c.cod_cli AND b.tipo_doc=c.tipo_doc AND b.numero=c.numero
			WHERE a.cod_cli=${dbcliente} AND
				a.tipo_doc='AB' LIMIT 10";
			$rowval = $this->datasis->damerow($mSQL);
			if(!empty($rowval)){
				$salida .= '<p>Tardanza en pagos: <b style="color:red">'.ceil($rowval['dias']).'/'.ceil($rowval['dven']).'</b> <br>Precio Hora: <b>'.nformat($precio).'</b></p>';
			}

		}
		$rowval = $this->datasis->damerow("SELECT SUM(COALESCE(a.hora,0)) AS horas, SUM(IF(a.montohora IS NOT NULL AND a.montohora>0,a.montohora,${precio})*a.hora) AS monto FROM ticketitcli AS a JOIN ticketc AS b ON a.id_ticketc=b.id WHERE a.estado IN ('R','O')");
		$vtotal = floatval($rowval['horas']);
		$mtotal = floatval($rowval['monto']);

		$salida .= '<p>Totales Horas: '.nformat($vtotal).' Bs.: <b style="font-weight: bold;">'.nformat($mtotal).'</b></p>';

		$mSQL="SELECT a.cliente,c.nombre,SUM(COALESCE(a.hora,0)) AS horas, SUM(IF(a.montohora IS NOT NULL AND a.montohora>0,a.montohora,${precio})*a.hora) AS monto
			FROM ticketitcli AS a
			JOIN ticketc     AS b ON a.id_ticketc=b.id
			JOIN scli        AS c ON a.cliente=c.cliente
		WHERE a.estado IN ('R','O')
		GROUP BY a.cliente
		ORDER BY monto DESC";
		$query   = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$i =0;
			$salida .= '<table>';
			$salida .= '<tr><th colspan="2"><b>Top: 4</b></th></tr>';
			foreach ($query->result() as $row){
				$nombre = $row->cliente.'-'.$row->nombre;
				$monto  = nformat($row->monto);
				$salida .= "<tr><td style='font-size:0.6em'>${nombre}</td><td align='rigth'>${monto}</td></tr>";
				$i++;
				if($i>=4) break;
			}
			$salida .= '</table>';
		}

		echo $salida;
	}

	function eliminacli($id){
		$id = intval($id);
		if($id>0){
			$mSQL="DELETE FROM ticketitcli WHERE id=${id}";
			echo $this->db->simple_query($mSQL);
		}
	}

	function asignacli($idscli,$id){
		$idscli = intval($idscli);
		$id     = intval($id);
		if($idscli>0 && $id>0){
			$codcli  = $this->datasis->dameval("SELECT cliente FROM scli WHERE id=${idscli}");
			$dbcodcli= $this->db->escape($codcli);
			$mSQL="INSERT IGNORE INTO ticketitcli (cliente,id_ticketc,hora,estado,prioridad) VALUES (${dbcodcli},${id},0,'N','1')";
			echo $this->db->simple_query($mSQL);

			$email     = $this->datasis->dameval("SELECT TRIM(email) AS v FROM ticketc WHERE id=${id}");
			$emailnoti = $this->datasis->dameval("SELECT TRIM(emailnoti) AS v FROM scli WHERE cliente=${dbcodcli}");
			if(empty($emailnoti) && !empty($email)){
				$dbemail = $this->db->escape($email);
				$this->db->simple_query("UPDATE scli SET emailnoti=${dbemail} WHERE cliente=${dbcodcli}");
			}
		}
	}

	function asignaestado($estado,$id,$testado=null){
		$estado = trim($estado);
		$arr_id = explode('.',$id);
		$id     = intval($arr_id[1]);
		if($id>0){
			if($estado=='F'){
				$fact  = $this->input->post('fact');
				$upd   = ($fact!==false)?', factura='.$this->db->escape($fact):'';
			}else{
				$upd   = '';
			}
			$dbestado = $this->db->escape($estado);
			$mSQL="UPDATE ticketitcli SET estado=${dbestado} $upd  WHERE id=${id}";
			echo $this->db->simple_query($mSQL);
			if(!empty($testado) && ($estado=='F' || $estado=='A')){
				$dbtestado = $this->db->escape($testado);
				$cliente   = $this->datasis->dameval("SELECT cliente FROM ticketitcli WHERE id=${id}");
				if(!empty($cliente)){

					$dbcliente = $this->db->escape($cliente);
					$mSQL="UPDATE ticketitcli SET estado=${dbestado} ${upd} WHERE cliente=${dbcliente} AND estado=${dbtestado}";
					$this->db->simple_query($mSQL);
				}
			}
		}
	}

	function instalar(){
		if(!$this->db->table_exists('ticketc')){
			$mSQL="CREATE TABLE `ticketc` (
				`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
				`sucursal` INT(11) UNSIGNED NULL DEFAULT NULL,
				`asignacion` CHAR(20) NULL DEFAULT NULL,
				`idt` INT(11) UNSIGNED NULL DEFAULT NULL,
				`padre` CHAR(1) NULL DEFAULT NULL,
				`pertenece` BIGINT(20) UNSIGNED NULL DEFAULT NULL,
				`prioridad` SMALLINT(5) UNSIGNED NULL DEFAULT NULL,
				`usuario` VARCHAR(50) NULL DEFAULT NULL,
				`contenido` TEXT NULL,
				`estampa` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				`actualizado` TIMESTAMP NULL DEFAULT NULL,
				`estado` CHAR(1) NULL DEFAULT 'N',
				`catalogado` VARCHAR(50) NULL DEFAULT NULL,
				`hora` DECIMAL(10,2) NULL DEFAULT NULL,
				`monto` DECIMAL(12,2) NULL DEFAULT NULL,
				`minutos` INT(11) NULL DEFAULT NULL,
				`messageid` VARCHAR(50) NULL DEFAULT NULL,
				`email` VARCHAR(250) NULL DEFAULT NULL,
				`cliente` CHAR(5) NULL DEFAULT NULL,
				`nombre` VARCHAR(200) NULL DEFAULT NULL,
				`asunto` VARCHAR(200) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `sucursal` (`sucursal`, `idt`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		/*$campos=$this->db->list_fields('ticketc');
		if (!in_array('horas',$campos)){
			$mSQL="ALTER TABLE `ticketc` ADD COLUMN `horas` DECIMAL(10,2) NULL DEFAULT NULL";
			$this->db->simple_query($mSQL);
		}*/

		if(!$this->db->table_exists('ticketitcli')){
			$mSQL="CREATE TABLE `ticketitcli` (
				`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
				`id_ticketc` BIGINT(20) UNSIGNED NOT NULL DEFAULT '0',
				`cliente` CHAR(5) NOT NULL DEFAULT '0',
				`hora` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
				`estado` CHAR(1) NOT NULL DEFAULT 'N',
				`prioridad` SMALLINT(6) NOT NULL DEFAULT '1',
				`codigo` VARCHAR(15) NULL DEFAULT NULL,
				`monto` DOUBLE(12,2) NOT NULL DEFAULT '0.00',
				`descrip` TEXT NULL,
				`factura` VARCHAR(12) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `id_ticketc_cliente` (`id_ticketc`, `cliente`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);

			$mSQL="INSERT IGNORE INTO ticketitcli (id_ticketc, cliente, hora , estado, prioridad)
			SELECT a.id AS id_ticketc,a.cliente,a.hora ,a.estado,a.prioridad
			FROM ticketc AS a
			JOIN scli    AS b ON a.cliente=b.cliente
			LEFT JOIN ticketitcli AS c ON a.id=c.id_ticketc
			WHERE c.id IS NULL";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('ticketitcli');
		if(!in_array('codigo',$campos)){
			$mSQL="ALTER TABLE `ticketitcli`
			ADD COLUMN `codigo` VARCHAR(15) NULL DEFAULT NULL AFTER `prioridad`,
			ADD COLUMN `monto` DOUBLE(12,2) NOT NULL DEFAULT '0' AFTER `codigo`,
			ADD COLUMN `descrip` TEXT NULL DEFAULT NULL AFTER `monto`";
			$this->db->simple_query($mSQL);
		}
		if(!in_array('factura',$campos)){
			$mSQL="ALTER TABLE `ticketitcli` ADD COLUMN `factura` VARCHAR(12) NULL AFTER `descrip`";
			$this->db->simple_query($mSQL);
			$this->db->simple_query("DROP VIEW `view_ticketc`");
		}
		if(!in_array('notificado',$campos)){
			$mSQL="ALTER TABLE `ticketitcli`
				ADD COLUMN `notificado` DATETIME NULL DEFAULT NULL COMMENT 'Fecha de la ultima notificacion' AFTER `factura`,
				ADD COLUMN `cnotifica` INT NULL DEFAULT '0' COMMENT 'Cantidad de veces que fue notificado' AFTER `notificado`,
				ADD COLUMN `montohora` DECIMAL(12,2) NULL DEFAULT NULL AFTER `cnotifica`";
			$this->db->simple_query($mSQL);
			$this->db->simple_query("DROP VIEW `view_ticketc`");
		}

		if(!$this->db->table_exists('ticketnoti')){
			$mSQL="CREATE TABLE `ticketnoti` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`email` VARCHAR(200) NOT NULL,
				`cliente` VARCHAR(10) NOT NULL,
				`hash` VARCHAR(50) NOT NULL,
				`status` CHAR(1) NOT NULL COMMENT 'Activo, Cerrado, Vencido',
				`usuario` VARCHAR(50) NOT NULL,
				`estampa` DATETIME NOT NULL,
				`califica1` INT(11) NOT NULL COMMENT 'Calificacion 1-5',
				`califica2` INT(11) UNSIGNED COMMENT 'Calificacion 1-5',
				`califica3` INT(11) NOT NULL COMMENT 'Calificacion 1-5',
				`fcliente` DATETIME NOT NULL COMMENT 'Fecha en que el clientes gestiono',
				`observa` TEXT NOT NULL,
				PRIMARY KEY (`id`),
				INDEX `hash` (`hash`),
				INDEX `cliente` (`cliente`)
			)
			COMMENT='Notificaciones enviadas'";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('ticketitnoti')){
			$mSQL="CREATE TABLE `ticketitnoti` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`id_ticketnoti` INT(11) NOT NULL DEFAULT '0',
				`id_ticketitcli` INT(11) NOT NULL DEFAULT '0',
				`aprobado` CHAR(1) NOT NULL,
				`comentario` TEXT NOT NULL,
				PRIMARY KEY (`id`),
				INDEX `id_ticketnoti` (`id_ticketnoti`),
				INDEX `id_ticketitcli` (`id_ticketitcli`)
			)";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('view_ticketc')){
			$mSQL="CREATE ALGORITHM=UNDEFINED DEFINER=`".$this->db->username."`@`".$this->db->hostname."` SQL SECURITY DEFINER VIEW `view_ticketc` AS select `a`.`id` AS `numero`,`b`.`id` AS `tid`,concat_ws('.',`a`.`id`,`b`.`id`) AS `id`,`a`.`estampa` AS `estampa`,`a`.`asunto` AS `asunto`,`a`.`usuario` AS `usuario`,`b`.`prioridad` AS `prioridad`,`b`.`estado` AS `estado`,`c`.`cliente` AS `cliente`,`c`.`nombre` AS `sclinom`,`c`.`rifci` AS `rifci`,`a`.`padre` AS `padre`,`a`.`pertenece` AS `pertenece`,`a`.`contenido` AS `contenido`,`a`.`nombre` AS `nombre`,`a`.`email` AS `email`,`a`.`messageid` AS `messageid`,`b`.`hora` AS `hora`,`b`.`factura` AS `factura`, `b`.`notificado` AS `notificado`, `b`.`cnotifica` AS `cnotifica`, `b`.`montohora` AS `montohora`, `b`.`codigo` AS `codigo`, `b`.`monto` AS `monto`, `a`.`asignacion` AS `asignacion`, `b`.`descrip` AS `descrip` from `ticketc` `a` left join `ticketitcli` `b` on `a`.`id` = `b`.`id_ticketc` left join `scli` `c` on `b`.`cliente` = `c`.`cliente`";
			$this->db->simple_query($mSQL);
		}
	}
}
