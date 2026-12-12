<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

class Repaliado extends Controller {
	var $mModulo = 'REPALIADO';
	var $titp    = 'Reparto de Aliados';
	var $tits    = 'Reparto de Aliados';
	var $url     = 'ventas/repaliado/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'REPALIADO', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'152','titulo'=>'Reparto Aliados','mensaje'=>'Reparto Aliados','panel'=>'DESPACHO','ejecutar'=>'ventas/repaliado','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		$this->datasis->modulo_nombre('REPALIADO', $ventana=0 );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){
		$grid = $this->defgrid();
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('160');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 225, 190, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'imprime',  'img'=>'assets/default/images/print.png',        'alt'=>'Reimprimir',       'label'=>'Imprimir Reparto'));
		$grid->wbotonadd(array('id'=>'guiatrans','img'=>'assets/default/images/print.png',        'alt'=>'Guia Transbordo',  'label'=>'Guia Transbordo'));
		$grid->wbotonadd(array('id'=>'buscar',   'img'=>'assets/default/images/system-search.png','alt'=>'Buscar Facturas',  'label'=>'Buscar Facturas'));
		$grid->wbotonadd(array('id'=>'buscarc',  'img'=>'assets/default/images/system-search.png','alt' => 'Buscar por Cliente', 'label'=>'Buscar por Cliente'));
		$grid->wbotonadd(array('id'=>'cobser',   'img'=>'images/engrana.png',                     'alt'=>'Crear Observacion','label'=>'Crear Observacion'));
		$grid->wbotonadd(array('id'=>'bcorreo', 'img'=>'assets/default/images/mail_btn.png', 'alt'=>'Notificacion por email', 'label'=>'Notificacion email', 'tema'=>'anexos'));

		$sidaincluir = $this->datasis->sidapuede('REPARTO','INCLUIR%');
		if($sidaincluir)
		$grid->wbotonadd(array('id'=>'recibir',   'img'=>'images/agregatodo4.png', 'alt'=>'Recibir Reparto',     'label'=>'Recibir Reparto',         'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'interno',   'img'=>'images/agregatodo4.png', 'alt'=>'Reparto Interno',     'label'=>'Reparto Interno',         'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'agregaf',   'img'=>'images/databaseadd.png', 'alt'=>'Gestionar Factura',   'label'=>'Gest. Facturas Aliados',  'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'cargard',   'img'=>'images/camion.png',      'alt'=>'Cargar Vehiculo',     'label'=>'Cargar Vehiculo',         'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'entrega',   'img'=>'images/acuerdo.png',     'alt'=>'Entregado al Cliente','label'=>'Entregado al Cliente',    'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'cerrard',   'img'=>'images/candado.png',     'alt'=>'Cerrar Despacho',     'label'=>'Cerrar Despacho',         'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'enviarf',   'img'=>'images/arrow_up.png',    'alt'=>'Reportar Entregas',   'label'=>'Reportar Entregas',       'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'devolverc', 'img'=>'images/mecanica.png',    'alt'=>'Devolver Carga',      'label'=>'Devolver Carga',          'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'devolvert', 'img'=>'images/despachoexp2.png','alt'=>'Devolver Transbordo', 'label'=>'Devolver Reparto Interno','tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'achofer',   'img'=>'images/despachoexp2.png','alt'=>'Asignacion de Ruta',  'label'=>'Asignacion de Ruta',      'tema'=>'anexos'));


		if($this->datasis->sidapuede('REPARTO','BORR_REG%')){
			$grid->wbotonadd(array('id'=>'anulard', 'img'=>'images/delete.png',      'alt'=>'Anular',      'label'=>'Anular Reparto',      'tema'=>'anexos'));
		}
		$grid->wbotonadd(array('id'=>'cobrard', 'img'=>'images/ventafon.png',   'alt'=>'Cobrar Reparto', 'label'=>'Cobrar Reparto',  'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'finalid', 'img'=>'images/recalcular.jpg', 'alt'=>'Liquidar CH/MI', 'label'=>'Liquidar CH/MI',  'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'transbor','img'=>'images/container.png',  'alt'=>'Transbordar',    'label'=>'Transbordar',     'tema'=>'anexos'));

		$WpAdic = "
		<tr><td><div class=\"anexos\">
			<table cellpadding='0' cellspacing='0'>
				<tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:193px;text-align:center;vertical-align:top;' href='#' id='galiados'>".img(array('src' =>'images/cruce.png',  'height' => 19, 'alt' => 'Crear Aliados',    'title' => 'Crear Aliados',   'border'=>'0'))."<b>+Aliados</b></a></div></td>
				</tr>";

		/*if($this->datasis->traevalor('SUNDECOP') == 'S'){
			$WpAdic .= "
				<tr>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='sundecop'>".img(array('src'=>'images/sundecop.jpeg', 'height'=>15, 'alt'=>'Composicion Farmaceutica', 'title'=>'Composicion Farmaceutica', 'border'=>'0'))."Comp.</a></div></td>
					<td style='vertical-align:top;'><div class='botones'><a style='width:94px;text-align:left;vertical-align:top;' href='#' id='bpactivo'>".img(array('src'=>'images/lab.png',       'height'=>15, 'alt'=>'Crear Unidades',           'title'=>'Crear Unidades',           'border'=>'0'))."P.Activo</a></div></td>
				</tr>";
		}*/

		$WpAdic .= "
			</table>
			</div>
		</td></tr>\n
		";

		$grid->setWpAdicional($WpAdic);

		$WestPanel = $grid->deploywestp();

		$WestPanel=substr($WestPanel,0,strripos($WestPanel, '</div>'));

		$WestPanel .= '<div>';
		ob_start();
			$this->ajaxcholeyen();
			$chof = ob_get_contents();
		@ob_end_clean();
		if(empty($chof)){
			$WestPanel .= 'Debe primero registrar choferes.';
		}else{
			$WestPanel .= $chof;
		}
		$WestPanel .= '</div></div> <!-- #LeftPane -->';


		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro'),
			array('id'=>'fcobro', 'title'=>'Cobrar reparto'),
			array('id'=>'fliqui', 'title'=>'Liquidar CH/MI'),
			array('id'=>'fsfacrep' , 'title'=>'Mostrar factura'),
			array('id'=>'ftrans', 'title'=>'Transbordo')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones  = '$("#agregaf").hide();';
		$funciones  = '$("#reclamo").hide();';
		$funciones  = '$("#docfi").hide();';
		$funciones .= '$("#cargard").hide();';
		$funciones .= '$("#devolverc").hide();';
		$funciones .= '$("#devolvert").hide();';
		$funciones .= '$("#entrega").hide();';
		$funciones .= '$("#cerrard").hide();';
		$funciones .= '$("#cobrard").hide();';
		$funciones .= '$("#finalid").hide();';
		$funciones .= '$("#anulard").hide();';
		$funciones .= '$("#transbor").hide();';

		$param['funciones']    = $funciones;
		$param['WestPanel']    = $WestPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('REPARTO', 'JQ');
		$param['otros']        = $this->datasis->otros('REPARTO', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['temas']        = array('proteo','darkness','anexos');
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
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= 'function msfacrep(id){
			$.post("'.site_url($this->url.'ajaxsfacrep').'/"+id, function(data){
				$("#fsfacrep").html(data);
				$("#fsfacrep").dialog( "open" );
			});
		}';

		// Aliados
		$bodyscript .= '
		$("#galiados").click(function(){
			$.post("'.site_url('ventas/repaliado/aliadosagg').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"ALIADOS", width: 590, height: 420, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';
		

		$bodyscript .= '
		$("#cobser").click(function(){
			$.post("'.site_url('ventas/repaliado/dataobser').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"Observaciones", width: 340, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';

		$bodyscript .= '
		$("#guiatrans").click(function(){
			$.post("'.site_url('ventas/repaliado/guiatrans').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"Imprimir Guia Transbordo", width: 340, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';

		$pdreparto=$this->datasis->traevalor('DESINREPARTO');
		$bodyscript .= 'function cpanel(id,tipo){
			$("#leliminados").remove();
			$("#ladicional").text("");
			if(tipo == \'P\' ){
				$("#enviarf").hide();
				$("#agregaf").show();
				$("#reclamo").show();
				$("#docfi").show();;
				$("#cargard").show();
				$("#devolverc").show();
				$("#entrega").hide();
				$("#cerrard").hide();
				$("#cobrard").hide();
				$("#finalid").hide();
				$("#transbor").hide();
				$("#anulard").show();
			}else if(tipo == \'C\'){
				$("#enviarf").show();
				$("#agregaf").hide();
				$("#reclamo").hide();
				$("#docfi").hide();;
				$("#cargard").hide();
				$("#devolverc").show();
				$("#devolvert").show();
				$("#entrega").show();
				$("#cerrard").hide();
				$("#cobrard").show();
				$("#finalid").show();
				$("#anulard").show();
				$("#transbor").show();
				$("#ladicional").text("'.(($pdreparto!='N')? 'Para desincorporar o devolver una factura no entregada haga doble click sobre la misma.':'').'");
				$.post("'.site_url($this->url.'eliminadas').'/"+id, function(data){
					$("#ladicional").after(data);
				});
			}else if(tipo == \'E\'){
				$("#enviarf").show();
				$("#devolverc").hide();
				$("#agregaf").hide();
				$("#reclamo").hide();
				$("#docfi").hide();;
				$("#cargard").hide();
				$("#entrega").hide();
				$("#cerrard").show();
				$("#cobrard").show();
				$("#anulard").show();
				$("#finalid").show();
				$("#transbor").hide();

			}else if(tipo == \'F\' || tipo == \'A\'){
				$("#enviarf").show();
				$("#devolverc").hide();
				$("#agregaf").hide();
				$("#reclamo").hide();
				$("#docfi").hide();;
				$("#cargard").hide();
				$("#entrega").hide();
				$("#cerrard").hide();
				$("#anulard").hide();
				$("#transbor").hide();


				if(tipo == \'F\'){
					$("#cobrard").show();
					$("#finalid").show();
				}else{
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					$("#ladicional").text("Obs: "+ret.razon);
					$("#cobrard").hide();
					$("#finalid").hide();
					$("#entrega").hide();

				}
			} else if(tipo == \'R\'){
				$("#entrega").show();
			}
		}';

		$morden = '<select id=\'morden\' name=\'morden\' ><option value=\'1\'>Nro. Factura</option><option value=\'2\'>Nro. Pedido</option><option value=\'3\'>Cliente</option></select>';

		$bodyscript .= '
		$("#imprime").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url('formatos/ver/REPARTO2').'/\'+id,\'_blank\',\'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
			} else { $.prompt("<h1>Por favor Seleccione un Movimiento</h1>");}
		});';

		$bodyscript .= '
		$("#transbor").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(ret.tipo=="C"){
					$.post("'.site_url($this->url.'formatrans').'/"+id, function(data){
						$("#ftrans").html(data);
						$("#ftrans").dialog("open");
					});
				}else{
					$.prompt("<h1>Solo se pueden transbordar repartos cargados</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';
		
		$bodyscript .= '
		$("#agregaf").click(function(){	
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.post("'.site_url($this->url.'factuforma').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( { title:"AGREGAR/QUITAR FACTURAS", width: 790, height: 490 } );
					$("#fshow").dialog("open");
					$("#fshow").on("dialogclose", function(event){
						$(gridId2).trigger("reloadGrid");
						$("#fshow").off("dialogclose");
						$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
					});
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		// Recibir Reparto

		// Grupo de aliados extraidos de scli
		$mSQL="
			SELECT a.cliente, CONCAT(a.cliente,' ', a.nombre) AS descrip
			FROM scli AS a
			WHERE a.cliente IN ('00001','00054','000PP') 
			ORDER BY a.cliente";
			
		$clientep = $this->datasis->llenaopciones($mSQL, false, 'cliente');
		$clientep = str_replace('"',"'",$clientep);
	
		$bodyscript .= '
		$("#recibir").click( function(){
				var mcome1 = "<h1>Recibir Reparto de Aliados</h1><table align=\'center\'><tr>"+
					"<td>Crear Repartos </td>"+
					"<td><input type=checkbox checked id=\'crearep\' name=\'crearep\' size=\'6\'></td></tr>"+
					"<tr><td>Cliente:</td>"+
					"<td>'.$clientep.'</td></tr>"+
					"<tr><td>Reparto: </td>"+
					"<td><input id=\'mrecla\' name=\'mrecla\' size=\'6\'  value=\'\'></td></tr></table>";
					var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Recibir: true, Cancelar: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.blockUI({message: "<h1>Recibiendo reparto</h1><img  src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
								$.post("'.site_url('ventas/repaliado/recibir').'/", { numero: f.mrecla, cliente: f.cliente, creareparto: f.crearep, },
									function(data){
										try{
											var json = JSON.parse(data);
											$.unblockUI();
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
											}
										}catch(e){
											$.unblockUI();
											$.prompt.goToState(\'state1\');
											$(\'#in_prome3\').text(data);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										}
								});
								return false;
							}
						}
					},
					state1: {html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, buttons: {Ok:true},
					submit: function(e,v,m,f){
						if (v) {
							var url = "'.site_url('ventas/repaliado').'";
							window.open(url, "_self");	
						}
					}
				}
			};$.prompt(mprepanom);		
		});';

		$mSQL="
		SELECT codigo, nombre 
		FROM chofer AS a
		WHERE a.tipo IN ('B','C')
		ORDER BY codigo";
		
		$chofer = $this->datasis->llenaopciones($mSQL, false, 'chofer');
		$chofer = str_replace('"',"'",$chofer);

		$chofer2 = $this->datasis->llenaopciones($mSQL, false, 'chofer2');
		$chofer2 = str_replace('"',"'",$chofer2);

		$bodyscript .= '
		$("#achofer").click( function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				
					if(id){
					var mcome1 = "<h1>Cambiar el reparto "+id+" de chofer</h1><table align=\'center\'><tr>"+
						"<td>Chofer:</td>"+
						"<td>'.$chofer.'</td></tr>"+
						"<tr><td>Chofer 2:</td><td>'.$chofer2.'</td></tr>"+"</table>";
						var mprepanom =
					{
						state0: {
							html: mcome1,
							buttons: { Cambiar: true, Cancelar: false },
							submit: function(e,v,m,f){
								if (v) {
									$.blockUI({message: "<h1>Cambiando chofer</h1><img  src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
									$.post("'.site_url('ventas/repaliado/cambiar').'/", { reparto: id, chofer: f.chofer, chofer2: f.chofer2 },
										function(data){
											try{
												var json = JSON.parse(data);
												$.unblockUI();
												if(json.status == "A"){
													$.prompt.goToState(\'state1\');
													$(\'#in_prome3\').html(json.msj);
													$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												}else{
													$.prompt.goToState(\'state1\');
													$(\'#in_prome3\').html(json.msj);
												}
											}catch(e){
												$.unblockUI();
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(data);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
											}
									});
									return false;
								}
							}
						},
						state1: {html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, buttons: {Ok:true},
						submit: function(e,v,m,f){
							if (v) {
								var url = "'.site_url('ventas/repaliado').'";
								window.open(url, "_self");	
							}
						}
					}
				};$.prompt(mprepanom);
			}else{
				$.prompt("Seleccione un reparto");
			}
		});';



	/////////////// Recibir Reparto Interno//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		//Sucursales
		$optinterno='<select id=\"orginterno\" name=\"orginterno\"><option  value=\"\" disabled selected>Seleccione</option><option value=\"01\">Merida</option><option value=\"02\">Caracas</option><option value=\"03\">Oriente</option></select>';
		
		$bodyscript .= '
		$("#interno").click( function(){
				var mcome1 = "<h1>Recibir Reparto Interno</h1><table align=\'center\'><tr>"+
					"<tr><td>Destino:</td>"+
					"<td>'.$optinterno.'</td></tr>"+
					"<tr><td>Reparto: </td>"+
					"<td><input id=\'mrecla\' name=\'mrecla\' size=\'6\'  value=\'\'></td></tr></table>";
					var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Recibir: true, Cancelar: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.blockUI({message: "<h1>Recibiendo reparto interno</h1><img  src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
								$.post("'.site_url('ventas/repaliado/rinterno').'/", { inumero: f.mrecla, repinter: f.orginterno, icreareparto: f.crearep, },
									function(data){
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
											}
										}catch(e){
											$.unblockUI();
											$.prompt.goToState(\'state1\');
											$(\'#in_prome3\').text(data);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										}
								});
								return false;
							}
						}
					},
						state1: {html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, buttons: { Ok:true}},
			};$.prompt(mprepanom);		
		});';
	


		// Documento Financiero
		$tipos = "<select id='mtipo' name='mtipo' ><option value='NC'>Nota Credito</option><option value='ND'>Nota Debito</option><option value='FC'>Factura</option></select>";
		$bodyscript .= '
		$("#docfi").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>Anexar Documento Financiero</h1><table align=\'center\'>"+
					"<tr><td>Tipo: </td><td>'.$tipos.'</td></tr>"+
					"<tr><td>Numero: </td>"+
					"<td><input id=\'mrecla\' name=\'mrecla\' size=\'10\' value=\'\'></td></tr>"+
					"</table>";';

		$bodyscript .= '
				var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Anexar: true, Cancelar: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.post("'.site_url('ventas/repaliado/docfin').'/", { numero: f.mrecla, tipo: f.mtipo, mid: id, oper: "docfi" },
									function(data){
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState("state1");
												$("#in_prome3").text(json.msj);
											}
										}catch(e){
											$.prompt.goToState("state1");
											$(\'#in_prome3\').text(data);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										}
								});
								return false;
							}
						}
					},
					state1: {html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, buttons: { Ok:true }}
				};';

		$bodyscript .= '
				$.prompt(mprepanom);
			} else { $.prompt("<h1>Por favor Seleccione un Reparto</h1>");}

		});';

////////// Buscar
		$opsede='<select id=\"orgsede\" name=\"orgsede\"><option  value=\"\" disabled selected>Seleccione</option><option value=\"01\">Merida</option><option value=\"02\">Caracas</option><option value=\"03\">Oriente</option></select>';
		$optipo='<select id=\"mtipo\" name=\"mtipo\"><option  value=\"\" disabled selected>Seleccione</option><option value=\"F\">Factura</option><option value=\"P\">Pedido</option><option value=\"E\">Encomienda</option><option value=\"D\">Devolucion</option><option value=\"NC\">Nota de Credito</option><option value=\"ND\">Nota de Debito</option><option value=\"RE\">Reclamo</option></select>';

		$bodyscript .= '
		$("#buscar").click( function(){
				var mcome1 = "<h1>Factura o Pedido</h1><table align=\'center\'><tr>"+
					"<tr><td>Sucursal:</td>"+
					"<td>'.$opsede.'</td></tr>"+
					"<tr><td>Tipo Doc:</td>"+
					"<td>'.$optipo.'</td></tr>"+
					"<tr><td>Numero: </td>"+
					"<td><input id=\'mrecla\' name=\'mrecla\' size=\'12\'  value=\'\'></td></tr></table>";
				var numfac = "";
				var sedef = "";
				var tipod = "";
				var operv  = "";
				var mprepbusca =
				{
					state0: {
						html: mcome1,
						buttons: { Buscar: 2, Cancelar: 0 },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							operv  = v;
							if (v >= 1) {
									numfac = f.mrecla;
									sedef  = f.orgsede;
									tipod = f.mtipo
								$.post("'.site_url('ventas/repaliado/buscarf').'/", { numero: f.mrecla, fsede: f.orgsede, ftipo: f.mtipo, oper: v },
									function(data){
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').html(json.msj);
											}else{
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').html(json.msj);
											}
										}catch(e){
											$.prompt.goToState(\'state1\');
											$(\'#in_prome3\').html(\'Error: \'+data);
										}
								});
								return false;
							}
						}
					},
					state1: {html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, 
					buttons: {Buscar: 1, Salir: 0 },
					submit: function(e,v,m,f){
						if (v == 2) {
							$.post("'.site_url('ventas/repaliado/buscarf').'/", { numero: numfac,fsede: sedef, ftipo: tipod, opr: operv },
								function(data){
									try{
										alert(data);
									}catch(e){
										alert(\'Error: \'+data);
									}
									$.prompt.goToState(\'state0\');
							});
							return false;
						} else if (v==0){ 
							return true;
						} else {
							$.prompt.goToState(\'state0\');
							return false;
						}
					}
				}}
				$.prompt(mprepbusca);
		});';

		////////// Buscar facturas o encomiendas por cliente
		$bodyscript .= '
		$("#buscarc").click( function(){
				var clie = "";
				var operv  = "";
				var auto    = {
					loaded: function(e){
						$("#ecli").autocomplete({
							appendTo: "#etono",	delay: 600, autoFocus: true,
							source: function(req, add){
								$.ajax({
									url:  "'.site_url('ajax/buscascli').'",
									type: "POST",dataType: "json",
									data: {"q":req.term, "tipo":"T"},
									success:
										function(data){
											var sugiere = [];
											if(data.length==0){
												$("#enombrec").text("");
												$("#eid").val("");
											}else{
												$.each(data,function(i,val){sugiere.push(val);});
											}
											add(sugiere);
										},
								});
							},
							minLength: 2,
							select: function(event, ui){
								$("#ecli").attr("readonly", "readonly");
								$("#enombrec").text(ui.item.nombre);
								$("#eid").val(ui.item.id);
								setTimeout(function(){  $("#ecli").removeAttr("readonly"); }, 1500);
							}
						});

						$("#mcli").autocomplete({
							appendTo: "#tono",	delay: 600, autoFocus: true,
							source: function(req, add){
								$.ajax({
									url:  "'.site_url('ajax/buscacdest').'",
									type: "POST",dataType: "json",
									data: {"q":req.term, "tipo":"T"},
									success:
										function(data){
											var sugiere = [];
											if(data.length==0){
												$("#enombrec").text("");
												$("#eid").val("");
											}else{
												$.each(data,function(i,val){sugiere.push(val);});
											}
											add(sugiere);
										},
								});
							},
							minLength: 2,
							select: function(event, ui){
								$("#mcli").attr("readonly", "readonly");
								$("#enombrec").text(ui.item.nombre);
								$("#mid").val(ui.item.id);
								setTimeout(function(){  $("#mcli").removeAttr("readonly"); }, 1500);
							}
						});
					}
	
				}

				var content =
				{
					state0: {
						html:"<h1>Desea buscar encomiendas o facturas?</h1>",
						buttons: {Encomiendas: 2, Facturas: 1, Cancelar: 0 },
						focus: 1,
						submit:function(e,v,m,f){
							if(v==1){
									$.prompt.goToState(\'state1\');
								return false;
							} else if(v==2){
								$.prompt.goToState(\'state3\');
								return false;
							} else if (v==0){ 
								return true;
							} else {
								$.prompt.goToState(\'state0\');
								return false;
							}
						}
					},
					state1: {
						html:"<h1>Facturas por cliente:</h1><br/><center><div id=\'tono\'>Cliente: <input  type=\'text\' id=\'mcli\' name=\'mcli\' value=\'\' maxlengh=\'9\' size=\'10\' ><br></div><div id=\'mnombrec\'></div><input id=\'mid\' name=\'mid\'  type=\'hidden\'></center><br/>",
						buttons: {Atras: 2, Buscar: 1,  Cancelar: 0 },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							operv  = v;
							if (v == 1) {
									clie = f.mcli;
								$.post("'.site_url('ventas/repaliado/buscarfc').'/"+f.mid, { mclie: f.mcli, oper: v },
									function(data){
										console.log(data);
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												console.log(data);
												$.prompt.goToState(\'state2\');
												$(\'#in_prome3\').html(json.msj);
											}else{
												console.log(data);
												$.prompt.goToState(\'state2\');
												$(\'#in_prome3\').html(json.msj);
											}
										}catch(e){
											$.prompt.goToState(\'state2\');
											$(\'#in_prome3\').html(\'Error: \'+data);
										}
								});
								return false;
							} else if(v==2) {
								$.prompt.goToState(\'state0\');
								return false;
							} else {
								return true;
							}
						}
					},
					state2: {
					html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, 
					buttons: { Buscar: 2, Salir: 0 },
					submit: function(e,v,m,f){
						if (v == 1) {
							$.post("'.site_url('ventas/repaliado/scarfc').'/", { mclie: clie, oper: operv },
								function(data){
									try{
										alert(data);
										console.log(data);
									}catch(e){
										alert(\'Error: \'+data);
									}
									$.prompt.goToState(\'state1\');
							});
							return false;
						} else if (v==0){ 
							return true;
						} else {
							$.prompt.goToState(\'state1\');
							return false;
						}
					}
				},
				state3: {
					html:"<h1>Encomiendas por cliente:</h1><br/><center><div id=\'etono\'>Cliente: <input  type=\'text\' id=\'ecli\' name=\'ecli\' value=\'\' maxlengh=\'9\' size=\'10\' ><br></div><div id=\'enombrec\'></div><input id=\'eid\' name=\'eid\'  type=\'hidden\'></center><br/>",
					buttons: {Atras: 2, Buscar: 1,  Cancelar: 0 },
					submit: function(e,v,m,f){
						mfecha = f.mfecha;
						operv  = v;
						if (v == 1) {
								clie = f.ecli;
							$.post("'.site_url('ventas/repaliado/buscarenc').'/"+f.eid, { eclie: f.ecli, oper: v },
								function(data){

									try{
										console.log(data);
										var json = JSON.parse(data);
										if(json.status == "A"){
											$.prompt.goToState(\'state4\');
											$(\'#in_prome4\').html(json.msj);
										} else{
											$.prompt.goToState(\'state4\');
											$(\'#in_prome4\').html(json.msj);
										}
									}catch(e){
										$.prompt.goToState(\'state4\');
										$(\'#in_prome4\').html(\'Error: \'+e);
										console.log(data);
										console.log(status);
										console.log(e);
									}
							});
							return false;
						} else if(v==2) {
							$.prompt.goToState(\'state0\');
							return false;
						}
					}
				},
				state4: {
					html: "<h1>Resultado</h1><span id=\'in_prome4\'></span>", focus:1, 
					buttons: { Buscar: 2, Salir: 0 },
					submit: function(e,v,m,f){
						if (v == 1) {
							$.post("'.site_url('ventas/repaliado/srfc').'/", { eclie: clie, oper: operv },
								function(data){
									try{
										alert(data);
										console.log(data);
									}catch(e){
										alert(\'Error: \'+e);
										console.log(data);
									}
									$.prompt.goToState(\'state3\');
							});
							return false;
						} else if (v==0){ 
							return true;
						} else {
							$.prompt.goToState(\'state3\');
							return false;
						}
					}
				}
			}
				$.prompt(content, auto);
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
							$.prompt.goToState(\'state2\');
							$.post("'.site_url($this->url.'mailnoti').'/"+id,
								function(data){
									console.log(data);
									var json = JSON.parse(data);
									$.prompt.getState("state1").find("#in_prome1").html("correos enviados");
									$.prompt.goToState("state1");
							});
							return false;
						}
					}
				},
				state1: {
					html:"<h2>Envio efectuado!</h2><div id=\'in_prome1\'></div>",
					buttons: { Salir: 0 },
					focus: 1,
					submit:function(e,v,m,f){
						$.prompt.close();
					}
				},
				state2:{
					html: "<h1>Enviando Correos </h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
					buttons: {},
					submit: function(e,v,m,f){ return false; }
				}};
				$.prompt(mgene);
			} else { 
				$.prompt("<h1>Por favor Seleccione un Reparto</h1>");
			}
		});';

		// Carga en el vehiculo
		$bodyscript .= '
		$("#cargard").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>Fecha de Carga</h1><table align=\'center\'><tr>"+
					"<td>Fecha de Carga: </td>"+
					"<td><input id=\'mfecha\' name=\'mfecha\' size=\'10\'  value=\''.date('d/m/Y').'\'></td></tr></table>";
				var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Guardar: true, Cancelar: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.post("'.site_url('ventas/repaliado/cambiatipo').'/", { fecha: f.mfecha, mid: id, oper: \'carga\' },
									function(data){
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome2\').text(json.msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState(\'state1\');
												$(\'#in_prome2\').text(json.msj);
											}
										}catch(e){
											$.prompt.goToState(\'state1\');
											$(\'#in_prome2\').text(data);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										}
									});
								return false;
							}
						}
					},
					state1: {html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>", focus:1, buttons: { Ok:true }}
				};
				$.prompt(mprepanom);
				$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});

			} else { $.prompt("<h1>Por favor Seleccione un Reparto</h1>");}
		});';


		//devuelve carga para ser chequeada nuevamente

		$bodyscript .= '
		$("#devolverc").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>Devolver Carga</h1><table align=\'center\'><tr>"+
					"<td>Esta opcion reversara la carga de este reparto y debera volver a rechequearla al momento de cargar ¿esta seguro?</td>"+
					"</tr></table>";
				var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Si: true, No: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.post("'.site_url('ventas/repaliado/devuelvecarga').'/", { mid: id, oper: \'carga\' },
									function(data){
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome2\').text(json.msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState(\'state1\');
												$(\'#in_prome2\').text(json.msj);
											}
										}catch(e){
											$.prompt.goToState(\'state1\');
											$(\'#in_prome2\').text(data);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										}
									});
								return false;
							}
						}
					},
					state1: {html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>", focus:1, buttons: { Ok:true }}
				};
				$.prompt(mprepanom);
			} else { $.prompt("<h1>Por favor Seleccione un Reparto</h1>");}
		});';

		//Devuelve carga de repa para ser chequeada nuevamente

		$bodyscript .= '
		$("#devolvert").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>Devolver Transbordo</h1><table align=\'center\'><tr>"+
					"<td>Esta opcion reversara la carga de este reparto y debera volver a rechequearla al momento de cargar ¿esta seguro?</td>"+
					"</tr></table>";
				var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Si: true, No: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.post("'.site_url('ventas/repaliado/devuelvetrans').'/", { mid: id, oper: \'carga\' },
									function(data){
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome2\').text(json.msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState(\'state1\');
												$(\'#in_prome2\').text(json.msj);
											}
										}catch(e){
											$.unblockUI();
											$.prompt.goToState(\'state1\');
											$(\'#in_prome2\').text(data);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										}
									});
								return false;
							}
						}
					},
					state1: {html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>", focus:1, buttons: { Ok:true }}
				};
				$.prompt(mprepanom);
			} else { $.prompt("<h1>Por favor Seleccione un Reparto</h1>");}
		});';


		$bodyscript .= '
		$("#enviarf").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>Reportar entregas</h1><table align=\'center\'><tr>"+
					"<td>Esta opcion enviara las fechas de entrega de las facturas a los aliados. Tome en cuenta que esta operacion es irreversible ¿esta seguro?</td>"+
					"</tr></table>";
				var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Si: true, No: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.post("'.site_url('ventas/repaliado/enviafechas').'/", { mid: id, oper: \'carga\' },
									function(data){
										try{
											var json = JSON.parse(data);
											$.prompt.goToState(\'state2\');
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome2\').text(json.msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState(\'state1\');
												$(\'#in_prome2\').text(json.msj);
											}
										}catch(e){
											$.prompt.goToState(\'state1\');
											$(\'#in_prome2\').text(data);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										}
									});
								return false;
							}
						}
					},
					state1: {
						html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>", focus:1, buttons: { Ok:true }
					},
					state2: {
						html: "<h1>Enviando Correos </h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
						buttons: {},
						submit: function(e,v,m,f){ return false; }
					}
				};
				$.prompt(mprepanom);
			} else { $.prompt("<h1>Por favor Seleccione un Reparto</h1>");}
		});';

		// Cierre
		$bodyscript .= '
		$("#cerrard").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>Fecha de Cierre</h1><table align=\'center\'><tr>"+
					"<td>Fecha de Cierre: </td>"+
					"<td><input id=\'mfecha\' name=\'mfecha\' size=\'10\'  value=\''.date('d/m/Y').'\'></td></tr></table>";
				var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Guardar: true, Cancelar: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.post("'.site_url('ventas/repaliado/cambiatipo').'/", { fecha: f.mfecha, mid: id, oper: \'cierre\' },
									function(data){
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
											}
										}catch(e){
											$.prompt.goToState(\'state1\');
											$(\'#in_prome3\').text(data);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										}
								});
								return false;
							}
						}
					},
					state1: {html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, buttons: { Ok:true }}
				};
				$.prompt(mprepanom);
				$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});

			} else { $.prompt("<h1>Por favor Seleccione un Reparto</h1>");}
		});';

		// Cierre
		$bodyscript .= '
		$("#anulard").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>Anular Reparto?</h1>"+
					"<table align=\'center\'><tr>"+
					"<td>Anular Reparto y desmarcar las facturas?</td>"+
					"</tr><tr><td><label for=\'razon\'>Raz&oacute;n por la cual anula el despacho: </label><br><textarea id=\'razon\' name=\'razon\'  rows=\'2\' cols=\'30\'></textarea></td></tr></table>";
				var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Anular: true, Cancelar: false },
						submit: function(e,v,m,f){
							if(v){
								var razon = $(\'#razon\').val();
								//if(razon!=\'\'){}
								$.post("'.site_url('ventas/repaliado/cambiatipo').'/", { mid: id, oper: \'anular\',razon: razon },
									function(data){
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
											}
										}catch(e){
											$.prompt.goToState(\'state1\');
											$(\'#in_prome3\').text(data);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										}
								});
								return false;
							}
						}
					},
					state1: {html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, buttons: { Ok:true }}
				};
				$.prompt(mprepanom);
				$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});

			}else{ $.prompt("<h1>Por favor Seleccione un Reparto</h1>");}
		});';


		// Entrega
		$bodyscript .= '
		$("#entrega").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>Fecha de Entrega</h1><table align=\'center\'><tr>"+
					"<td>Fecha de Entrega: </td>"+
					"<td><input id=\'mfecha\' name=\'mfecha\' size=\'10\'  value=\''.date('d/m/Y').'\'></td></tr></table>";
				var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Guardar: true, Cancelar: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.post("'.site_url('ventas/repaliado/cambiatipo').'/", { fecha: f.mfecha, mid: id, oper: \'entrega\' },
									function(data){
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState(\'state1\');
												$(\'#in_prome3\').text(json.msj);
											}
										}catch(e){
											$.prompt.goToState(\'state1\');
											$(\'#in_prome3\').text(data);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
										}
								});
								return false;
							}
						}
					},
					state1: {
						html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, buttons: { Ok:true }
					},
					state2: {
						html: "<h1>Enviando Correos </h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
						buttons: {},
						submit: function(e,v,m,f){ return false; }
					}
				};
				$.prompt(mprepanom);
				$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});

			} else { $.prompt("<h1>Por favor Seleccione un Reparto</h1>");}
		});';

		$bodyscript .= '
		$("#cobrard").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.tipo=="P"){
					$.prompt("<h1>No se puede cobrar un reparto pendiente.</h1>");
				}else{
					$.post("'.site_url('finanzas/smov/cobrorep').'/"+id, function(data){
						$("#fcobro").html(data);
						$("#fcobro").dialog("open");
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';


		$bodyscript .= '
		$("#finalid").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.status=="C"){
					$.prompt("<h1>No se puede modificar un reparto cargado.</h1>");
				}else{
					mId = id;
					$.post("'.site_url($this->url.'ccobro').'/"+id, function(data){
						$("#fliqui").html(data);
						$("#fliqui").dialog("open");
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';


		// Agregar
		$bodyscript .= $this->jqdatagrid->bsadd( 'reparto', $ngrid, $this->url );  //Por Defecto

		//Editar
		//$bodyscript .= $this->jqdatagrid->bsedit( 'reparto', $ngrid ,$this->url );  //Por Defecto

		$bodyscript .= '
		function repartoedit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.tipo == "P"){
					mId = id;
					$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("open");
					});
				}else{
					$.prompt("<h1>No puede modificar un Reparto ya Cargado</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function incorporar(id,iid){
			if(id>0 && iid>0){
				$.post("'.site_url($this->url.'incorporar/').'/"+id+"/"+iid, function(data){
					$.prompt(data);
					$(gridId2).trigger("reloadGrid");
					$(gridId1).jqGrid("setSelection",id,true);
				});
			}
		};';

		// Mostrar
		$bodyscript .= $this->jqdatagrid->bsshow( 'reparto', $ngrid, $this->url );  //Por Defecto

		// Borrar
		$bodyscript .= $this->jqdatagrid->bsdel( 'reparto', $ngrid, $this->url );  //Por Defecto

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);  //Por Defecto

		// Dialogo fedita
		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '320', '550' );  //Por Defecto

		// Dialogo fshow
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '500' );  //Por Defecto

		// Dialogo fborra
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );  //Por Defecto

		//$bodyscript .= '$("#fsfacrep").dialog({ autoOpen: false, height: 350, width: 440, modal: true });';

		$bodyscript .= '
		$("#fcobro").dialog({
			autoOpen: false, height: 520, width: 740, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");
					if(confirm("Confirma realizar la cobranza efectivo?")){
						$.ajax({
							type: "POST", dataType: "html", async: false,
							url: murl,
							//data: {monto: $("#monto").val(), idsfacrep: $("#tcobro").jqGrid("getGridParam","selarrrow") },
							data: $("#df1").serialize(),
							success: function(r,s,x){
								try{
									var json = JSON.parse(r);
									if(json.status == "A"){
										apprise("Registro Guardado");
										$( "#fcobro" ).dialog( "close" );
										grid.trigger("reloadGrid",[{current:true}]);
										//'.$this->datasis->jwinopen(site_url('formatos/ver/ORDC').'/\'+json.pk.id+\'/id\'').';
										return true;
									} else {
										apprise(json.mensaje);
									}
								}catch(e){
									$("#fcobro").html(r);
								}
							}
						});
					}
				},
				"Cancelar": function() {
					$("#fcobro").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function() {
				$("#fcobro").html("");
			}
		});';

		$bodyscript .= '
		$("#fliqui").dialog({
			autoOpen: false, height: 520, width: 730, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					if($("#df1").length >0){
						var murl = $("#df1").attr("action");
						if(confirm("Confirma realizar la cobranza?")){
							$.ajax({
								type: "POST", dataType: "html", async: false,
								url: murl,
								data: $("#df1").serialize(),
								success: function(r,s,x){
									try{
										var json = JSON.parse(r);
										if(json.status == "A"){
											//$( "#fliqui" ).dialog( "close" );
											$("#fsclisel").html("");
											grid.trigger("reloadGrid",[{current:true}]);
											var ssel=$("#sselcli").val();
											$("#"+ssel).remove();
											return true;
										} else {
											apprise(json.mensaje);
										}
									}catch(e){
										$("#fsclisel").html(r);
									}
								}
							});
						}
					}else{
						alert("No ha seleccionado ningun efecto para cobrar");
					}
				},
				"Cancelar": function() {
					$("#fcobro").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function() {
				$("#fcobro").html("");
			}
		});';

		$bodyscript .='
		$("#ftrans").dialog({
			autoOpen: false,
			height: 470,
			width: 550,
			modal: true,
			buttons: {
				"Transbordar": function(){
					var bValid = true;
					//allFields.removeClass( "ui-state-error" );
					if(bValid){
						$.ajax({
							type: "POST",
							dataType: "html",
							url:"'.site_url($this->url.'creatransbor').'",
							async: false,
							data: $("#transforma").serialize(),
							success: function(r,s,x){
								var res = $.parseJSON(r);
								if(res.status == "E"){
									apprise("<h2>Error:</h2> <h1>"+res.mensaje+"</h1>");
								}else{
									apprise("<h1>"+res.mensaje+"</h1>");
									grid.trigger("reloadGrid");
									$("#ftrans").dialog("close");
									return true;
								}
							}
						});
					}
				},
				Cancel: function(){
					$("#ftrans").html("");
					$(this).dialog("close");
				}
			}
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}



	//******************************************************************
	// Buscar
	//
	function buscarf(){
		$numero   = $this->input->post('numero');
		$fsede	=   $this->input->post('fsede');
		$ftipo  =   $this->input->post('ftipo');
		$rt     = array('status'=>'A','msj'=>array($fsede,$ftipo,$numero), 'tipo'=>'');
		if (strlen($numero) > 0 ){
			$numero   = $numero;
			$fsede    = $fsede;
			$ftipo	  = $ftipo;
			$oper   = intval($this->input->post('oper'));
			$resul  = $this->_buscafac($numero,$oper,$fsede,$ftipo,$rt, 'normal');
			$rt['msj'] = $resul;
		}
		echo json_encode($rt);
	}

	//******************************************************************
	// Buscar Facturas por cliente
	//
	function buscarfc(){
		$cliente = $this->input->post('mclie');
		$rt     = array('status'=>'A','msj'=>$cliente, 'tipo'=>'');

		if (!empty($cliente)){
			$cliente = $cliente;
			$oper = $this->input->post('oper');
			$resul = $this->_buscafc($cliente, $oper,  'normal');
			$rt['msj'] = $resul;
		}

		echo json_encode($rt);
	}

	///////************************************************************************************************************************
	// Buscar Encomiendas por cliente
	//
	function buscarenc(){
		$encliente = $this->input->post('eclie');
		$rtt     = array('status'=>'A','msj'=>$encliente, 'tipo'=>'');

		if (!empty($encliente)){
			$oper = $this->input->post('oper');
			$resul = $this->_buscaen($encliente, $oper,  'normal');
			$rtt['msj'] = $resul;
		}
		echo json_encode($rtt);
	}

	function cambiar() {
		$id = $this->input->post('reparto');
		$chofer  = $this->input->post('chofer');
		$chofer2 = $this->input->post('chofer2');
		$rt = array('status' => '', 'msj' => '');

		if(!empty($id) && !empty($chofer)){
			$this->db->where('id', $id);

			if($chofer2 !== '00'){
				$this->db->update('reparto', array('chofer' => $chofer, 'ayudante1' => $chofer2));

				$rt['status'] = 'A';
				$rt['msj']    = 'Chofer 1 y Chofer 2 actualizados';
	
			}else{
				$this->db->update('reparto', array('chofer' => $chofer));
				$rt['msj']    = 'Chofer actualizado';
			}
			

		
			echo json_encode($rt);
		
		}else{

			$rt['status'] = 'E';
			$rt['msj']    = 'Chofer o reparto invalidos';
		}
	}


	// Recibir reparto
	//
	function recibir(){
		$this->oriente  = $this->load->database('oriente', TRUE);
		$this->caracas  = $this->load->database('caracas', TRUE);
		$this->drocerca = $this->load->database('drocerca',TRUE);

		//Verificamos si el reparto ya fue cargado
		$crearepartos = $this->input->post('creareparto');
		$inumero      = $this->input->post('numero');
		$dbinumero    = $this->db->escape($inumero);
		$icliente     = $this->input->post('cliente');
		$dbcliente    = $this->db->escape($icliente);
		
		//Verificamos el estado del reparto solicitado. debe estar Cargado en la empresa de origen para poder ser recibido
		switch($icliente){
			case '00001':
				$estado_orig=$this->datasis->dameval('SELECT tipo from datasis.reparto where id='.$dbinumero);
				$sucursal='01';
				$dbsucursal = $this->db->escape($sucursal);
				$cuentarecla = $this->datasis->dameval('SELECT COUNT(*) from datasis.recla where reparto='.$dbinumero);
				$cuentadoc = $this->datasis->dameval('SELECT COUNT(*) from datasis.smov where reparto='.$dbinumero);
				$cuentafac = $this->datasis->dameval('SELECT COUNT(*) from datasis.sfac where reparto='.$dbinumero);
				$cuenta = ($cuentarecla + $cuentadoc + $cuentafac);
				break;
			case '00017':
				$estado_orig=$this->datasis->dameval('SELECT tipo from lya.reparto where id='.$dbinumero);
				$sucursal='merida';
				$dbsucursal = $this->db->escape($sucursal);
				$cuentarecla = $this->datasis->dameval('SELECT COUNT(*) from lya.recla where reparto='.$dbinumero);
				$cuentadoc = $this->datasis->dameval('SELECT COUNT(*) from lya.smov where reparto='.$dbinumero);
				$cuentafac = $this->datasis->dameval('SELECT COUNT(*) from lya.sfac where reparto='.$dbinumero);
				$cuenta = ($cuentarecla + $cuentadoc + $cuentafac);
				break;
			case '00054':
				$qq=$this->caracas->query('SELECT tipo from reparto where id='.$dbinumero);
				$rr= $qq->row_array();
				if(!empty($rr)){
					$aa          = each($rr);
					$estado_orig = $aa[1];
					$sucursal    = '02';
					$dbsucursal  = $this->caracas->escape($sucursal);
					$recla       = $this->caracas->query('SELECT COUNT(*) from recla where reparto='.$dbinumero);
					$recla2      = $recla->row_array();
					$cuentarecla = each($recla2);
					$fac         = $this->caracas->query('SELECT COUNT(*) from sfac where reparto='.$dbinumero);
					$fac2        = $fac->row_array();
					$cuentafac   = each($fac2);
					$doc         = $this->caracas->query('SELECT COUNT(*) from smov where reparto='.$dbinumero);
					$doc2        = $doc->row_array();
					$cuentadoc   = each($doc2);
					$cuenta      = ($cuentarecla[1] + $cuentadoc[1] + $cuentafac[1]);
				}
				break;
			case '000PP':
				$qq=$this->oriente->query('SELECT tipo FROM reparto WHERE id='.$dbinumero);
				$rr= $qq->row_array();
				if(!empty($rr)){
					$aa          = each($rr);
					$estado_orig = $aa[1];
					$sucursal    = '03';
					$dbsucursal  = $this->oriente->escape($sucursal);
					$recla       = $this->oriente->query('SELECT COUNT(*) FROM recla WHERE reparto='.$dbinumero);
					$recla2      = $recla->row_array();
					$cuentarecla = each($recla2);
					$fac         = $this->oriente->query('SELECT COUNT(*) FROM sfac WHERE reparto='.$dbinumero);
					$fac2        = $fac->row_array();
					$cuentafac   = each($fac2);
					$doc         = $this->oriente->query('SELECT COUNT(*) FROM smov WHERE reparto='.$dbinumero);
					$doc2        = $doc->row_array();
					$cuentadoc   = each($doc2);
					$cuenta      = ($cuentarecla[1] + $cuentadoc[1] + $cuentafac[1]);
					break;	
				}
		}
		
		$rep_orig= $this->datasis->dameval('SELECT COUNT(*) FROM sfacrep WHERE rep_orig='.$dbinumero.' AND aliado='.$dbcliente );
		
		if ($cuenta == $rep_orig){
			echo ('Este reparto ya fue cargado, No se realizó ningún cambio ');
		}else{
			$dbsucursal  = '';
			$cuentarecla = 0;
			$cuentadoc   = 0;
			$cuentafac   = 0;
			$cuenta      = 0;
			$usuario     = $this->session->userdata('usuario');
			$dbusuario   = $this->db->escape($usuario);
			$nomcli      = $this->datasis->dameval('SELECT nombre FROM scli WHERE cliente='.$dbcliente);
			$dbnomcli    = $this->db->escape($nomcli);
			//Actualizar CDEST de transcerca
			//Fecha de la ultima factura cargada en reparto
			$ultimafecha   = $this->datasis->dameval('SELECT max(fecha) FROM sfacrep WHERE aliado='.$dbcliente);
			$dbultimafecha = $this->db->escape($ultimafecha);
			//Incluimos clientes nuevos
			
			//Verificamos el estado del reparto solicitado. debe estar Cargado en la empresa de origen para poder ser recibido
			switch($icliente){
				case '00001':
					$estado_orig=$this->datasis->dameval('SELECT tipo from datasis.reparto where id='.$dbinumero);
					$sucursal    = '01';
					$dbsucursal  = $this->db->escape($sucursal);
					$cuentarecla = $this->datasis->dameval('SELECT COUNT(*) from datasis.recla where reparto='.$dbinumero);
					$cuentadoc   = $this->datasis->dameval('SELECT COUNT(*) from datasis.smov where reparto='.$dbinumero);
					$cuentafac   = $this->datasis->dameval('SELECT COUNT(*) from datasis.sfac where reparto='.$dbinumero);
					$cuenta      = ($cuentarecla + $cuentadoc + $cuentafac);
					break;
				case '00017':
					$estado_orig=$this->datasis->dameval('SELECT tipo from lya.reparto where id='.$dbinumero);
					$sucursal    = 'merida';
					$dbsucursal  = $this->db->escape($sucursal);
					$cuentarecla = $this->datasis->dameval('SELECT COUNT(*) from lya.recla where reparto='.$dbinumero);
					$cuentadoc   = $this->datasis->dameval('SELECT COUNT(*) from lya.smov where reparto='.$dbinumero);
					$cuentafac   = $this->datasis->dameval('SELECT COUNT(*) from lya.sfac where reparto='.$dbinumero);
					$cuenta      = ($cuentarecla + $cuentadoc + $cuentafac);
					break;
				case '00054':
					$qq = $this->caracas->query('SELECT tipo from reparto where id='.$dbinumero);
					$rr = $qq->row_array();
					if(!empty($rr)){
						$aa          = each($rr);
						$estado_orig = $aa[1];
						$sucursal    = '02';
						$dbsucursal  = $this->caracas->escape($sucursal);
						$recla       = $this->caracas->query('SELECT COUNT(*) from recla where reparto='.$dbinumero);
						$recla2      = $recla->row_array();
						$cuentarecla = each($recla2);
						$fac         = $this->caracas->query('SELECT COUNT(*) from sfac where reparto='.$dbinumero);
						$fac2        = $fac->row_array();
						$cuentafac   = each($fac2);
						$doc         = $this->caracas->query('SELECT COUNT(*) from smov where reparto='.$dbinumero);
						$doc2        = $doc->row_array();
						$cuentadoc   = each($doc2);
						$cuenta      = ($cuentarecla[1] + $cuentadoc[1] + $cuentafac[1]);
						break;
					}
				case '000PP':
					$qq=$this->oriente->query('SELECT tipo from reparto where id='.$dbinumero);
					$rr= $qq->row_array();
					if(!empty($rr)){
						$aa          = each($rr);
						$estado_orig = $aa[1];
						$sucursal    = '03';
						$dbsucursal  = $this->oriente->escape($sucursal);
						$recla       = $this->oriente->query('SELECT COUNT(*) from recla where reparto='.$dbinumero);
						$recla2      = $recla->row_array();
						$cuentarecla = each($recla2);
						$fac         = $this->oriente->query('SELECT COUNT(*) from sfac where reparto='.$dbinumero);
						$fac2        = $fac->row_array();
						$cuentafac   = each($fac2);
						$doc         = $this->oriente->query('SELECT COUNT(*) from smov where reparto='.$dbinumero);
						$doc2        = $doc->row_array();
						$cuentadoc   = each($doc2);
						$cuenta      = ($cuentarecla[1] + $cuentadoc[1] + $cuentafac[1]);
						break;
					}	
			}
	
			$mSQL9= 'INSERT IGNORE INTO cdest 
			SELECT DISTINCT 0 id, a.cliente, a.nombre, a.contacto, a.telefono, if(a.ciudad2 IS NULL OR a.ciudad2="",a.ciudad1,a.ciudad2), a.rifci, a.dire11,a.dire21,a.estado,c.ruta
			FROM datasis.sfac b
			JOIN datasis.scli a ON a.cliente=b.cod_cli
			LEFT JOIN datasis.sclitrut c ON a.cliente=c.cliente
			WHERE b.fecha>='.$dbultimafecha;
				
			//Actualizamos rutas con los clientes de DROCERCA
			$mSQL10='UPDATE cdest aa
			JOIN(SELECT a.cliente,b.rifci,a.ruta
			FROM datasis.sclitrut a
			JOIN datasis.scli b ON a.cliente=b.cliente)bb
			ON aa.codigo=bb.cliente AND aa.rif=bb.rifci
			SET aa.ruta=bb.ruta
			WHERE aa.rif=bb.rifci AND aa.codigo=bb.cliente';

			//Creamos el reparto solo si no hay un reparto para esa ruta.
			$mSQL3 = 'INSERT IGNORE INTO reparto (tipo,fecha,retorno,chofer,ayudante1,ayudante2,vehiculo,transbordo,observa,peso,facturas,carga,entregado,estampa,usuario,hora,eliminadas,volumen,paradas,tcierre,monto,razon,tcarga,tentregado,idreparto,orgidreparto,guiam,bultos,ruta,sucursal,tipocarga) 
			SELECT DISTINCT "P", CURDATE(), NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, CURDATE(),'.$dbusuario.', 
			(SELECT DATE_FORMAT(NOW(), "%H:%i:%S")), NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL,  NULL,t1.ruta,t1.sucursal,"B"
			FROM sfacrep t1
			LEFT JOIN reparto t2
			ON t2.ruta = t1.ruta AND t2.tipo="P" AND t1.sucursal=t2.sucursal
			WHERE rep_orig='.$dbinumero.' AND t2.ruta IS NULL AND t1.ruta IS NOT NULL';

			//Asignamos el reparto a las facturas
			$mSQL4 = 'UPDATE sfacrep a
			JOIN reparto b ON a.ruta=b.ruta AND a.sucursal=b.sucursal
			SET a.reparto=b.id
			where rep_orig='.$dbinumero.'AND (reparto=0 OR reparto IS NULL) AND tipo="P" and b.sucursal='.$dbsucursal.'';

			//Recontamos los bultos y actualizamos el reparto
			$mSQL5 = 'UPDATE reparto aa
			JOIN (SELECT a.id,a.bultos bultoshoy,(SELECT SUM(bultos) FROM sfacrep WHERE reparto=a.id AND numero=maestra)bultos FROM reparto a
			JOIN sfacrep b ON a.id=b.reparto
			GROUP BY a.id) bb
			SET aa.bultos=bb.bultos
			WHERE aa.sucursal='.$dbsucursal.'AND aa.id=bb.id';

			//Recontamos las facturas y actualizamos el reparto
			$mSQL6='UPDATE reparto aa
			JOIN(SELECT a.id,facturas facturashoy,(SELECT COUNT(*) 
			FROM sfacrep WHERE reparto=a.id)facturas FROM reparto a
			JOIN sfacrep b ON a.id=b.reparto
			GROUP BY a.id)bb
			SET aa.facturas=bb.facturas
			WHERE aa.sucursal='.$dbsucursal.'AND aa.id=bb.id';

			//Asignamos el nombre de la ruta en observaciones si observa esta nulo
			$mSQL7='UPDATE reparto a
			JOIN sclirut b ON a.ruta=b.ruta
			SET a.observa=b.descrip
			WHERE a.fecha=CURDATE() AND (a.observa IS NULL OR a.observa="")';

			$mSQL8='UPDATE reparto aa 
			JOIN(SELECT a.id,cod_cli nclienteshoy,(SELECT COUNT(DISTINCT(cod_cli)) 
			FROM sfacrep WHERE reparto=a.id)numcli FROM reparto a
			JOIN sfacrep b ON a.id=b.reparto
			GROUP BY a.id) bb
			SET aa.numcli=bb.numcli
			WHERE aa.sucursal='.$dbsucursal.' AND aa.id=bb.id';

			//Actualizamos el campo barras a sfacrep
			$mSQL11='UPDATE sfacrep
			SET barras=concat(sucursal,if(tipo_doc = "FC","F",tipo_doc),numero)
			WHERE rep_orig='.$dbinumero; 

			//Actualizamos el monto de los repartos
			$mSQL12='UPDATE reparto aa
			JOIN(SELECT a.id, SUM(b.totalg) monto
			FROM reparto a
			JOIN sfacrep b ON a.id=b.reparto
			GROUP BY a.id)bb
			SET aa.monto=bb.monto
			WHERE aa.sucursal='.$dbsucursal.'AND aa.id=bb.id';

			$seleccion="SELECT a.tipo_doc,$dbcliente,a.numero,a.fecha,a.vence,a.vd,a.cod_cli,
			a.sclisucu,a.rifci,a.nombre,a.direc,a.dire1,a.orden,a.referen,a.iva,a.inicial,
			a.totals,a.totalg,a.status,a.observa,a.observ1,a.devolu,a.cajero,a.almacen,
			a.peso,a.factura,e.numero pedido,a.usuario,a.estampa,a.hora,a.transac,a.nfiscal,
			a.zona,a.ciudad,a.comision,a.pagada,a.sepago,a.dias,a.fpago,a.comical,
			a.exento,a.tasa,a.reducida,a.sobretasa,a.montasa,a.monredu,a.monadic,
			a.notcred,a.fentrega,a.fpagom,a.fdespacha,a.udespacha,a.numarma,a.maqfiscal,
			a.dmaqfiscal,a.nromanual,a.fmanual,a.reiva,a.creiva,a.freiva,a.ereiva,
			a.vexenta,0,a.certificado,a.maestra,a.entregado,a.comiadi,
			a.upago,a.manual,NULL reparto,a.embalada,a.fembalada,a.rcobro,a.descuento,
			a.descu1,a.descu2,a.descu3,a.pagacon,a.sprv,a.basecomi,a.repcob,a.bultos,
			a.entregable,a.spre,a.prepara,a.imprepa,a.totalcana,a.renglones,a.reduiva,
			a.rebamonto,a.fprepa,a.fimpre,a.moneda,a.cambio,a.dolar,a.dolarcambio,
			a.guia,a.unidades,a.envmail,a.tipofac,a.snteu,a.comidoc,a.ivad,a.iniciald,
			a.totalsd,a.totalgd,a.comicald,a.exentod,a.tasad,a.reducidad,a.sobretasad,
			a.montasad,a.monredud,a.monadicd,a.reivad,a.comiadid,a.pagacond,
			a.basecomid,a.fprevisada,a.reparto,b.ruta,${dbsucursal},NULL,NULL
			FROM sfac a
			LEFT JOIN pfac e ON a.numero = e.factura 
			LEFT JOIN cdest b ON a.rifci=b.rif AND a.cod_cli=b.codigo
			WHERE a.reparto=$dbinumero
			UNION ALL
			SELECT a.tipo_doc,$dbcliente, a.numero, a.fecha, a.vence,
			b.vendedor vd,a.cod_cli, 0 sclisucu, b.rifci,b.nombre,b.dire11,b.dire12, 
			NULL orden,NULL referen,a.impuesto iva, NULL inicial,(a.monto-a.impuesto) totals,
			a.monto totalg, NULL STATUS,NULL observa, NULL observ1, NULL devolu, NULL cajero,
			NULL almacen,0 peso, NULL factura, NULL pedido, NULL usuario,a.estampa, NULL hora,
			a.transac, NULL nfiscal,b.zona,b.ciudad, NULL comision, NULL pagada, NULL sepago, 
			NULL dias, NULL fpago, NULL comical,a.exento, NULL tasa, NULL reducida, NULL sobretasa, 
			NULL montasa, NULL monredu, NULL monadic, NULL notcred, NULL fentrega, NULL fpagom, 
			NULL fdespacha, NULL udespacha, NULL numarma, NULL maqfiscal, NULL dmaqfiscal, 
			NULL nromanual, NULL fmanual, NULL reiva, NULL creiva, NULL freiva, NULL ereiva, 
			NULL vexenta, NULL id, NULL certificado, NULL maestra, NULL entregado, NULL comiadi, 
			NULL upago, NULL manual, NULL reparto, NULL embalada, NULL fembalada, NULL rcobro, 
			NULL descuento, NULL descu1, NULL descu2, NULL descu3, NULL pagacon, NULL sprv, 
			NULL basecomi, NULL repcob, NULL bultos, 'S' entregable, NULL spre, NULL prepara, 
			NULL imprepa, NULL totalcana, NULL renglones, NULL reduiva, NULL rebamonto, NULL fprepa, 
			NULL fimpre, NULL moneda, NULL cambio, NULL dolar, NULL dolarcambio, NULL guia, 
			NULL unidades, NULL envmail, NULL tipofac, NULL snteu, NULL comidoc, NULL ivad, 
			NULL iniciald, NULL totalsd, NULL totalgd, NULL comicald, NULL exentod, NULL tasad, 
			NULL reducidad, NULL sobretasad, NULL montasad, NULL monredud, NULL monadicd, 
			NULL reivad, NULL comiadid, NULL pagacond, NULL basecomid, NULL fprevisada, 
			a.reparto,c.ruta,$dbsucursal,NULL,NULL
			FROM smov a
			JOIN scli b ON a.cod_cli = b.cliente
			LEFT JOIN cdest c ON b.rifci=c.rif AND a.cod_cli=c.codigo
			WHERE a.reparto=$dbinumero
			UNION ALL
			SELECT 'RE' tipo_doc,$dbcliente, a.numero, a.fecha, NULL vence,b.vendedor vd,
			a.cod_cli, 0 sclisucu, b.rifci,b.nombre,b.dire11,b.dire12, NULL orden,NULL referen,
			a.impuesto iva, NULL inicial,0 totals,0 totalg, NULL STATUS,NULL observa, 
			NULL observ1, NULL devolu, NULL cajero, NULL almacen,0 peso, NULL factura, 
			NULL pedido, NULL usuario,a.estampa, NULL hora,a.transac, NULL nfiscal,b.zona,
			b.ciudad, NULL comision, NULL pagada, NULL sepago, NULL dias, NULL fpago, 
			NULL comical,a.exento, NULL tasa, NULL reducida, NULL sobretasa, NULL montasa,
			NULL monredu, NULL monadic, NULL notcred, NULL fentrega, NULL fpagom, 
			NULL fdespacha, NULL udespacha, NULL numarma, NULL maqfiscal, NULL dmaqfiscal, 
			NULL nromanual, NULL fmanual, NULL reiva, NULL creiva, NULL freiva, NULL ereiva, 
			NULL vexenta, NULL id, NULL certificado, NULL maestra, NULL entregado, NULL comiadi,                 NULL upago, NULL manual, NULL reparto, NULL embalada, NULL fembalada, NULL rcobro,
			NULL descuento, NULL descu1, NULL descu2, NULL descu3, NULL pagacon, NULL sprv, 
			NULL basecomi, NULL repcob, NULL bultos, 'S' entregable, NULL spre, NULL prepara, 
			NULL imprepa, NULL totalcana, NULL renglones, NULL reduiva, NULL rebamonto, 
			NULL fprepa, NULL fimpre, NULL moneda, NULL cambio, NULL dolar, NULL dolarcambio, 
			NULL guia, NULL unidades, NULL envmail, NULL tipofac, NULL snteu, NULL comidoc, 
			NULL ivad, NULL iniciald, NULL totalsd, NULL totalgd, NULL comicald, NULL exentod, 
			NULL tasad, NULL reducidad, NULL sobretasad, NULL montasad, NULL monredud, 
			NULL monadicd, NULL reivad, NULL comiadid, NULL pagacond, NULL basecomid, 
			NULL fprevisada, a.reparto,c.ruta,$dbsucursal,NULL,NULL
			FROM recla a
			JOIN scli b ON a.cod_cli = b.cliente
			LEFT JOIN cdest c ON b.rifci=c.rif AND a.cod_cli=c.codigo
			WHERE a.reparto=$dbinumero";



			if (is_numeric($inumero) && $cuenta>0){
				switch($estado_orig){
					case ($estado_orig=='P' || $estado_orig=='A'):
						echo('El Reparto '.$inumero.' de  '.$nomcli.' aún no está esta listo para ser despachado');
						break;
					case ($estado_orig=='E'):
						echo('El Reparto '.$inumero.' de  '.$nomcli.' ya fue entregado');
						break;
					case ($estado_orig=='C' && $sucursal=='01'):
						$this->drocerca->query($mSQL9);//Ingreso en CDEST clientes de Facturacion
						$this->drocerca->query($mSQL10);//actualizo rutas de clientes en CDEST
						$this->db->query($mSQL9);//Ingreso en CDEST clientes de Facturacion
						$this->db->query($mSQL10);//actualizo rutas de clientes en CDEST
						//$this->db->query($mSQL2);//recibimos las facturas

						$vamos = $this->drocerca->query($seleccion);
						$i=0;
						foreach ( $vamos->result() as $row){
							IF ($row->tipo_doc=="FC"){
								$tipo="F";
							}else{
								$tipo=$row->tipo_doc;
							}
							$data2 = array(
								'tipo_doc'  	=> $row->tipo_doc,
								'aliado'  		=> $icliente,
								'numero'		=> $row->numero,
								'fecha'			=> $row->fecha,
								'vence'			=> $row->vence,
								'vd'			=> $row->vd,
								'cod_cli'		=> $row->cod_cli,
								'sclisucu'		=> $row->sclisucu,
								'rifci'			=> $row->rifci,
								'nombre'		=> $row->nombre,
								'direc'			=> $row->direc,
								'dire1'			=> $row->dire1,
								'orden'			=> $row->orden,
								'referen'		=> $row->referen,
								'iva'			=> $row->iva,
								'inicial'		=> $row->inicial,
								'totals'		=> $row->totals,
								'totalg'		=> $row->totalg,
								'status'		=> $row->status,
								'observa'		=> $row->observa,
								'observ1'		=> $row->observ1,
								'devolu'		=> $row->devolu,
								'cajero'		=> $row->cajero,
								'almacen'		=> $row->almacen,
								'peso'			=> $row->peso,
								'factura'		=> $row->factura,
								'pedido'		=> $row->pedido,
								'usuario'		=> $row->usuario,
								'estampa'		=> $row->estampa,
								'hora'			=> $row->hora,
								'transac'		=> $row->transac,
								'nfiscal'		=> $row->nfiscal,
								'zona'			=> $row->zona,
								'ciudad'		=> $row->ciudad,
								'comision'		=> $row->comision,
								'pagada'		=> $row->pagada,
								'sepago'		=> $row->sepago,
								'dias'			=> $row->dias,
								'fpago'			=> $row->fpago,
								'comical'		=> $row->comical,
								'exento'		=> $row->exento,
								'tasa'			=> $row->tasa,
								'reducida'		=> $row->reducida,
								'sobretasa'		=> $row->sobretasa,
								'montasa'		=> $row->montasa,
								'monredu'		=> $row->monredu,
								'monadic'		=> $row->monadic,
								'notcred'		=> $row->notcred,
								'fentrega'		=> $row->fentrega,
								'fpagom'		=> $row->fpagom,
								'fdespacha'		=> $row->fdespacha,
								'udespacha'		=> $row->udespacha,
								'numarma'		=> $row->numarma,
								'maqfiscal'		=> $row->maqfiscal,
								'dmaqfiscal'	=> $row->dmaqfiscal,
								'nromanual'		=> $row->nromanual,
								'fmanual'		=> $row->fmanual,
								'reiva'			=> $row->reiva,
								'creiva'		=> $row->creiva,
								'freiva'		=> $row->freiva,
								'ereiva'		=> $row->ereiva,
								'vexenta'		=> $row->vexenta,
								'certificado'	=> $row->certificado,
								'maestra'		=> $row->maestra,
								'entregado'		=> $row->entregado,
								'comiadi'		=> $row->comiadi,
								'upago'			=> $row->upago,
								'manual'		=> $row->manual,
								'reparto'		=> NULL,
								'embalada'		=> $row->embalada,
								'fembalada'		=> $row->fembalada,
								'rcobro'		=> $row->rcobro,
								'descuento'		=> $row->descuento,
								'descu1'		=> $row->descu1,
								'descu2'		=> $row->descu2,
								'descu3'		=> $row->descu3,
								'pagacon'		=> $row->pagacon,
								'sprv'			=> $row->sprv,
								'basecomi'		=> $row->basecomi,
								'repcob'		=> $row->repcob,
								'bultos'		=> $row->bultos,
								'entregable'	=> $row->entregable,
								'spre'			=> $row->spre,
								'prepara'		=> $row->prepara,
								'imprepa'		=> $row->imprepa,
								'totalcana'		=> $row->totalcana,
								'renglones'		=> $row->renglones,
								'reduiva'		=> $row->reduiva,
								'rebamonto'		=> $row->rebamonto,
								'fprepa'		=> $row->fprepa,
								'fimpre'		=> $row->fimpre,
								'moneda'		=> $row->moneda,
								'cambio'		=> $row->cambio,
								'dolar'			=> $row->dolar,
								'dolarcambio'	=> $row->dolarcambio,
								'guia'			=> $row->guia,
								'unidades'		=> $row->unidades,
								'envmail'		=> $row->envmail,
								'tipofac'		=> $row->tipofac,
								'snteu'			=> $row->snteu,
								'comidoc'		=> $row->comidoc,
								'ivad'			=> $row->ivad,
								'iniciald'		=> $row->iniciald,
								'totalsd'		=> $row->totalsd,
								'totalgd'		=> $row->totalgd,
								'comicald'		=> $row->comicald,
								'exentod'		=> $row->exentod,
								'tasad'			=> $row->tasad,
								'reducidad'		=> $row->reducidad,
								'sobretasad'	=> $row->sobretasad,
								'montasad'		=> $row->montasad,
								'monredud'		=> $row->monredud,
								'monadicd'		=> $row->monadicd,
								'reivad'		=> $row->reivad,
								'comiadid'		=> $row->comiadid,
								'pagacond'		=> $row->pagacond,
								'basecomid'		=> $row->basecomid,
								'fprevisada'	=> $row->fprevisada,
								'rep_orig'		=> $row->reparto,
								'ruta'			=> $row->ruta,
								'sucursal'		=> $sucursal,
								'barras'		=> $sucursal.$tipo.$row->numero,
								'codigo'		=> NULL
							);
							$str = $this->db->insert_string('sfacrep',$data2);
							$str = str_replace('INSERT','INSERT IGNORE',$str);
							$this->db->query($str);
							$i++;
						}
	
						$cuentareparto=$this->datasis->dameval('SELECT COUNT(DISTINCT ruta) FROM sfacrep where rep_orig='.$dbinumero);
						if($crearepartos=='on'){
							$this->db->query($mSQL3);//Creamos el reparto si no hay un reparto para esa ruta.
							$repartos_creados=$this->db->affected_rows();
							$this->db->query($mSQL4);//Asignamos el reparto a las facturas
							$this->db->query($mSQL5);//Recontamos los bultos y actualizamos el reparto
							$this->db->query($mSQL6);//Recontamos las facturas y actualizamos el reparto
							$this->db->query($mSQL7);//Asignamos el nombre de la ruta en observaciones si observa esta nulo
							$this->db->query($mSQL8);//Recontamos los clientes y actualizamos el reparto
							$this->db->query($mSQL11);//Actualizamos el campo barras a sfacrep
							$this->db->query($mSQL12);//Actualizamos el monto de los repartos

							if($cuentareparto==1){
								echo ('Reparto '.$inumero.' de  '.$nomcli.' recibido con éxito. Se recibieron ('.$i.') documentos de ('.$cuenta.') esperados y se creó '.$cuentareparto.' reparto ');
							}else{
								echo ('Reparto '.$inumero.' de  '.$nomcli.' recibido con éxito.'."\n");
								echo ('Se recibieron ('.$i.') documentos de ('.$cuenta.') esperados, Se crearon '.$repartos_creados.' repartos nuevos y se actualizaron '.$cuentareparto.'');
							}
						}else{
							$this->db->query($mSQL6);//Recontamos las facturas y actualizamos el reparto
							$this->db->query($mSQL7);//Asignamos el nombre de la ruta en observaciones si observa esta nulo
							$this->db->query($mSQL8);//Recontamos los clientes y actualizamos el reparto
							$this->db->query($mSQL11);//Actualizamos el campo barras a sfacrep
							$this->db->query($mSQL12);//Actualizamos el monto de los repartos
							echo ('Reparto '.$inumero.' de  '.$nomcli.' recibido con éxito. Se recibieron ('.$cuenta.') documentos ');
						}
						break;
					
					case ($estado_orig=='C' && $sucursal=='02'):
						$this->caracas->query($mSQL9);//Ingreso en CDEST clientes de Facturacion
						$this->caracas->query($mSQL10);//actualizo rutas de clientes en CDEST

						$vamos = $this->caracas->query($seleccion);
						$i=0;
						foreach ( $vamos->result() as $row){
							IF ($row->tipo_doc=="FC"){
								$tipo="F";
							}else{
								$tipo=$row->tipo_doc;
							}
							$data2 = array(
								'tipo_doc'  	=> $row->tipo_doc,
								'aliado'  		=> $icliente,
								'numero'		=> $row->numero,
								'fecha'			=> $row->fecha,
								'vence'			=> $row->vence,
								'vd'			=> $row->vd,
								'cod_cli'		=> $row->cod_cli,
								'sclisucu'		=> $row->sclisucu,
								'rifci'			=> $row->rifci,
								'nombre'		=> $row->nombre,
								'direc'			=> $row->direc,
								'dire1'			=> $row->dire1,
								'orden'			=> $row->orden,
								'referen'		=> $row->referen,
								'iva'			=> $row->iva,
								'inicial'		=> $row->inicial,
								'totals'		=> $row->totals,
								'totalg'		=> $row->totalg,
								'status'		=> $row->status,
								'observa'		=> $row->observa,
								'observ1'		=> $row->observ1,
								'devolu'		=> $row->devolu,
								'cajero'		=> $row->cajero,
								'almacen'		=> $row->almacen,
								'peso'			=> $row->peso,
								'factura'		=> $row->factura,
								'pedido'		=> $row->pedido,
								'usuario'		=> $row->usuario,
								'estampa'		=> $row->estampa,
								'hora'			=> $row->hora,
								'transac'		=> $row->transac,
								'nfiscal'		=> $row->nfiscal,
								'zona'			=> $row->zona,
								'ciudad'		=> $row->ciudad,
								'comision'		=> $row->comision,
								'pagada'		=> $row->pagada,
								'sepago'		=> $row->sepago,
								'dias'			=> $row->dias,
								'fpago'			=> $row->fpago,
								'comical'		=> $row->comical,
								'exento'		=> $row->exento,
								'tasa'			=> $row->tasa,
								'reducida'		=> $row->reducida,
								'sobretasa'		=> $row->sobretasa,
								'montasa'		=> $row->montasa,
								'monredu'		=> $row->monredu,
								'monadic'		=> $row->monadic,
								'notcred'		=> $row->notcred,
								'fentrega'		=> $row->fentrega,
								'fpagom'		=> $row->fpagom,
								'fdespacha'		=> $row->fdespacha,
								'udespacha'		=> $row->udespacha,
								'numarma'		=> $row->numarma,
								'maqfiscal'		=> $row->maqfiscal,
								'dmaqfiscal'	=> $row->dmaqfiscal,
								'nromanual'		=> $row->nromanual,
								'fmanual'		=> $row->fmanual,
								'reiva'			=> $row->reiva,
								'creiva'		=> $row->creiva,
								'freiva'		=> $row->freiva,
								'ereiva'		=> $row->ereiva,
								'vexenta'		=> $row->vexenta,
								'certificado'	=> $row->certificado,
								'maestra'		=> $row->maestra,
								'entregado'		=> $row->entregado,
								'comiadi'		=> $row->comiadi,
								'upago'			=> $row->upago,
								'manual'		=> $row->manual,
								'reparto'		=> NULL,
								'embalada'		=> $row->embalada,
								'fembalada'		=> $row->fembalada,
								'rcobro'		=> $row->rcobro,
								'descuento'		=> $row->descuento,
								'descu1'		=> $row->descu1,
								'descu2'		=> $row->descu2,
								'descu3'		=> $row->descu3,
								'pagacon'		=> $row->pagacon,
								'sprv'			=> $row->sprv,
								'basecomi'		=> $row->basecomi,
								'repcob'		=> $row->repcob,
								'bultos'		=> $row->bultos,
								'entregable'	=> $row->entregable,
								'spre'			=> $row->spre,
								'prepara'		=> $row->prepara,
								'imprepa'		=> $row->imprepa,
								'totalcana'		=> $row->totalcana,
								'renglones'		=> $row->renglones,
								'reduiva'		=> $row->reduiva,
								'rebamonto'		=> $row->rebamonto,
								'fprepa'		=> $row->fprepa,
								'fimpre'		=> $row->fimpre,
								'moneda'		=> $row->moneda,
								'cambio'		=> $row->cambio,
								'dolar'			=> $row->dolar,
								'dolarcambio'	=> $row->dolarcambio,
								'guia'			=> $row->guia,
								'unidades'		=> $row->unidades,
								'envmail'		=> $row->envmail,
								'tipofac'		=> $row->tipofac,
								'snteu'			=> $row->snteu,
								'comidoc'		=> $row->comidoc,
								'ivad'			=> $row->ivad,
								'iniciald'		=> $row->iniciald,
								'totalsd'		=> $row->totalsd,
								'totalgd'		=> $row->totalgd,
								'comicald'		=> $row->comicald,
								'exentod'		=> $row->exentod,
								'tasad'			=> $row->tasad,
								'reducidad'		=> $row->reducidad,
								'sobretasad'	=> $row->sobretasad,
								'montasad'		=> $row->montasad,
								'monredud'		=> $row->monredud,
								'monadicd'		=> $row->monadicd,
								'reivad'		=> $row->reivad,
								'comiadid'		=> $row->comiadid,
								'pagacond'		=> $row->pagacond,
								'basecomid'		=> $row->basecomid,
								'fprevisada'	=> $row->fprevisada,
								'rep_orig'		=> $row->reparto,
								'ruta'			=> $row->ruta,
								'sucursal'		=> $sucursal,
								'barras'		=> $sucursal.$tipo.$row->numero,
								'codigo'		=> NULL
							);
							$str = $this->db->insert_string('sfacrep',$data2);
							$str = str_replace('INSERT','INSERT IGNORE',$str);
							$this->db->query($str);
							$i++;
						}
						
						if($crearepartos=='on'){
							$this->db->query($mSQL3);//Creamos el reparto si no hay un reparto para esa ruta.
							$repartos_creados=$this->db->affected_rows();
							$cuentareparto=$this->datasis->dameval('SELECT COUNT(DISTINCT ruta) FROM sfacrep where rep_orig='.$dbinumero.' AND sucursal='.$dbsucursal);
							$this->db->query($mSQL4);//Asignamos el reparto a las facturas
							$this->db->query($mSQL5);//Recontamos los bultos y actualizamos el reparto
							$this->db->query($mSQL6);//Recontamos las facturas y actualizamos el reparto
							$this->db->query($mSQL7);//Asignamos el nombre de la ruta en observaciones si observa esta nulo
							$this->db->query($mSQL8);//Recontamos los clientes y actualizamos el reparto
							$this->db->query($mSQL11);//Actualizamos el campo barras a sfacrep
							if($cuentareparto==1){
								echo ('Reparto '.$inumero.' de  '.$nomcli.' recibido con éxito. Se recibieron ('.$i.') documentos de ('.$cuenta.') esperados y se creó '.$cuentareparto.' reparto ');
							}else{
								echo ('Reparto '.$inumero.' de  '.$nomcli.' recibido con éxito.'."\n");
								echo ('Se recibieron ('.$i.') documentos de ('.$cuenta.') esperados, Se crearon '.$repartos_creados.' repartos nuevos y se actualizaron '.$cuentareparto.'');
							}
						}else{
							$this->db->query($mSQL6);//Recontamos las facturas y actualizamos el reparto
							$this->db->query($mSQL7);//Asignamos el nombre de la ruta en observaciones si observa esta nulo
							$this->db->query($mSQL8);//Recontamos los clientes y actualizamos el reparto
							$this->db->query($mSQL11);//Actualizamos el campo barras a sfacrep
							echo ('Reparto '.$inumero.' de  '.$nomcli.' recibido con éxito. Se recibieron ('.$cuenta.') documentos ');
						}
						break;

					case ($estado_orig=='C' && $sucursal=='03'):
						$this->oriente->query($mSQL9);//Ingreso en CDEST clientes de Facturacion
						$this->oriente->query($mSQL10);//actualizo rutas de clientes en CDEST

						$vamos = $this->oriente->query($seleccion);
						$i=0;
						foreach ( $vamos->result() as $row){
							if ($row->tipo_doc=="FC")
								$tipo="F";
							else
								$tipo=$row->tipo_doc;
							
							$data2 = array(
								'tipo_doc'  	=> $row->tipo_doc,
								'aliado'  		=> $icliente,
								'numero'		=> $row->numero,
								'fecha'			=> $row->fecha,
								'vence'			=> $row->vence,
								'vd'			=> $row->vd,
								'cod_cli'		=> $row->cod_cli,
								'sclisucu'		=> $row->sclisucu,
								'rifci'			=> $row->rifci,
								'nombre'		=> $row->nombre,
								'direc'			=> $row->direc,
								'dire1'			=> $row->dire1,
								'orden'			=> $row->orden,
								'referen'		=> $row->referen,
								'iva'			=> $row->iva,
								'inicial'		=> $row->inicial,
								'totals'		=> $row->totals,
								'totalg'		=> $row->totalg,
								'status'		=> $row->status,
								'observa'		=> $row->observa,
								'observ1'		=> $row->observ1,
								'devolu'		=> $row->devolu,
								'cajero'		=> $row->cajero,
								'almacen'		=> $row->almacen,
								'peso'			=> $row->peso,
								'factura'		=> $row->factura,
								'pedido'		=> $row->pedido,
								'usuario'		=> $row->usuario,
								'estampa'		=> $row->estampa,
								'hora'			=> $row->hora,
								'transac'		=> $row->transac,
								'nfiscal'		=> $row->nfiscal,
								'zona'			=> $row->zona,
								'ciudad'		=> $row->ciudad,
								'comision'		=> $row->comision,
								'pagada'		=> $row->pagada,
								'sepago'		=> $row->sepago,
								'dias'			=> $row->dias,
								'fpago'			=> $row->fpago,
								'comical'		=> $row->comical,
								'exento'		=> $row->exento,
								'tasa'			=> $row->tasa,
								'reducida'		=> $row->reducida,
								'sobretasa'		=> $row->sobretasa,
								'montasa'		=> $row->montasa,
								'monredu'		=> $row->monredu,
								'monadic'		=> $row->monadic,
								'notcred'		=> $row->notcred,
								'fentrega'		=> $row->fentrega,
								'fpagom'		=> $row->fpagom,
								'fdespacha'		=> $row->fdespacha,
								'udespacha'		=> $row->udespacha,
								'numarma'		=> $row->numarma,
								'maqfiscal'		=> $row->maqfiscal,
								'dmaqfiscal'	=> $row->dmaqfiscal,
								'nromanual'		=> $row->nromanual,
								'fmanual'		=> $row->fmanual,
								'reiva'			=> $row->reiva,
								'creiva'		=> $row->creiva,
								'freiva'		=> $row->freiva,
								'ereiva'		=> $row->ereiva,
								'vexenta'		=> $row->vexenta,
								'certificado'	=> $row->certificado,
								'maestra'		=> $row->maestra,
								'entregado'		=> $row->entregado,
								'comiadi'		=> $row->comiadi,
								'upago'			=> $row->upago,
								'manual'		=> $row->manual,
								'reparto'		=> NULL,
								'embalada'		=> $row->embalada,
								'fembalada'		=> $row->fembalada,
								'rcobro'		=> $row->rcobro,
								'descuento'		=> $row->descuento,
								'descu1'		=> $row->descu1,
								'descu2'		=> $row->descu2,
								'descu3'		=> $row->descu3,
								'pagacon'		=> $row->pagacon,
								'sprv'			=> $row->sprv,
								'basecomi'		=> $row->basecomi,
								'repcob'		=> $row->repcob,
								'bultos'		=> $row->bultos,
								'entregable'	=> $row->entregable,
								'spre'			=> $row->spre,
								'prepara'		=> $row->prepara,
								'imprepa'		=> $row->imprepa,
								'totalcana'		=> $row->totalcana,
								'renglones'		=> $row->renglones,
								'reduiva'		=> $row->reduiva,
								'rebamonto'		=> $row->rebamonto,
								'fprepa'		=> $row->fprepa,
								'fimpre'		=> $row->fimpre,
								'moneda'		=> $row->moneda,
								'cambio'		=> $row->cambio,
								'dolar'			=> $row->dolar,
								'dolarcambio'	=> $row->dolarcambio,
								'guia'			=> $row->guia,
								'unidades'		=> $row->unidades,
								'envmail'		=> $row->envmail,
								'tipofac'		=> $row->tipofac,
								'snteu'			=> $row->snteu,
								'comidoc'		=> $row->comidoc,
								'ivad'			=> $row->ivad,
								'iniciald'		=> $row->iniciald,
								'totalsd'		=> $row->totalsd,
								'totalgd'		=> $row->totalgd,
								'comicald'		=> $row->comicald,
								'exentod'		=> $row->exentod,
								'tasad'			=> $row->tasad,
								'reducidad'		=> $row->reducidad,
								'sobretasad'	=> $row->sobretasad,
								'montasad'		=> $row->montasad,
								'monredud'		=> $row->monredud,
								'monadicd'		=> $row->monadicd,
								'reivad'		=> $row->reivad,
								'comiadid'		=> $row->comiadid,
								'pagacond'		=> $row->pagacond,
								'basecomid'		=> $row->basecomid,
								'fprevisada'	=> $row->fprevisada,
								'rep_orig'		=> $row->reparto,
								'ruta'			=> $row->ruta,
								'sucursal'		=> $sucursal,
								'barras'		=> $sucursal.$tipo.$row->numero,
								'codigo'		=> NULL
							);
							$str = $this->db->insert_string('sfacrep',$data2);
							$str = str_replace('INSERT','INSERT IGNORE',$str);
							$this->db->query($str);
							$i++;
						}

					if($crearepartos=='on'){
						$this->db->query($mSQL3);//Creamos el reparto si no hay un reparto para esa ruta.
						$repartos_creados=$this->db->affected_rows();
						$cuentareparto=$this->datasis->dameval('SELECT COUNT(DISTINCT ruta) FROM sfacrep where rep_orig='.$dbinumero.' AND sucursal='.$dbsucursal);
						$this->db->query($mSQL4);//Asignamos el reparto a las facturas
						$this->db->query($mSQL5);//Recontamos los bultos y actualizamos el reparto
						$this->db->query($mSQL6);//Recontamos las facturas y actualizamos el reparto
						$this->db->query($mSQL7);//Asignamos el nombre de la ruta en observaciones si observa esta nulo
						$this->db->query($mSQL8);//Recontamos los clientes y actualizamos el reparto
						$this->db->query($mSQL11);//Actualizamos el campo barras a sfacrep
						if($cuentareparto==1){
							echo ('Reparto '.$inumero.' de  '.$nomcli.' recibido con éxito. Se recibieron ('.$i.') documentos de ('.$cuenta.') esperados y se creó '.$cuentareparto.' reparto ');
						}else{
							echo ('Reparto '.$inumero.' de  '.$nomcli.' recibido con éxito.'."\n");
							echo ('Se recibieron ('.$i.') documentos de ('.$cuenta.') esperados, Se crearon '.$repartos_creados.' repartos nuevos y se actualizaron '.$cuentareparto.'');
						}
					}else{
						$this->db->query($mSQL6);//Recontamos las facturas y actualizamos el reparto
						$this->db->query($mSQL7);//Asignamos el nombre de la ruta en observaciones si observa esta nulo
						$this->db->query($mSQL8);//Recontamos los clientes y actualizamos el reparto
						$this->db->query($mSQL11);//Actualizamos el campo barras a sfacrep
						echo ('Reparto '.$inumero.' de  '.$nomcli.' recibido con éxito. Se recibieron ('.$cuenta.') documentos ');
					}
					break;
				}
			}else{
				echo ('No existe el reparto '.$inumero.' de '.$nomcli);
				echo (' No se cargo ningún reparto');
			}
		}
	}

	//******************************************************************
	// Recibir Reparto Interno
	//
	function rinterno(){
	/*	$this->oriente = $this->load->database('oriente',TRUE);
		$this->caracas = $this->load->database('caracas',TRUE);
		$this->drocerca = $this->load->database('drocerca',TRUE);*/

		//Verificamos si el reparto ya fue cargado
		$crearepartos = $this->input->post('creareparto');
		$repnumero = $this->input->post('inumero');
		$dbrepnumero = $this->db->escape($repnumero);
		$repsede = $this->input->post('repinter');
		$dbsede = $this->db->escape($repsede);

		$rowval = $this->db->query("SELECT id,sucursal,interno,tipo,fecha,transbordo,facturas,carga,entregado,estampa,hora,tcarga,tentregado,bultos,ruta FROM reparto WHERE id=".$dbrepnumero)->result_array();
		$cuentarep = $this->datasis->dameval('SELECT COUNT(*) FROM reparto WHERE id='.$dbrepnumero);

		if($cuentarep>0) {
			foreach ($rowval as $data) {
				$sede_org = $this->db->escape($data['sucursal']);
				$interno = $data['interno'];
				$tipo_org = $data['tipo'];

				if ($tipo_org != 'C') {
					echo('No esta cargado');
				} else if ($dbsede == $sede_org) {
					if ($sede_org=="'01'") {
						$sede_org='Merida';
					} else if ($sede_org=="'02'") {
						$sede_org='Centro';
					}else {
						$sede_org='Oriente';
					}
					echo('No se puede enviar a precarga un reparto a la misma sede de origen: '.$sede_org);
				} else if ($interno <> "") {
					echo('Este reparto ya esta en precarga');
				} else if ($tipo_org == 'C' && $dbsede != $sede_org && $interno == '') {
					$this->db->query('UPDATE reparto SET interno='.$dbsede.' WHERE id='.$dbrepnumero);
					if ($dbsede=="'01'") {
						$dbsede='Merida';
					} else if ($dbsede=="'02'") {
						$dbsede='Centro';
					}else {
						$dbsede='Oriente';
					}
					echo('Reparto enviado a precarga en: '.$dbsede);
				}
			}
		} else {
			echo('El reparto ingresado no existe');
		}
	}


	//******************************************************************
	// Buscar rutina interna
	//
	function _buscafac($numero,$oper,$fsede,$ftipo,$destino) {
		$dbnumero = $this->db->escape($numero);
		$dbsede   = $this->db->escape($fsede);
		$dbtipo   = $this->db->escape($ftipo);
		$sucursal = '';
		$tipod    = '';
		$factura  = '';
		$msj      = '';

		if ($oper == 2){
			if($ftipo=='P'){
				$factura =  $this->datasis->dameval('SELECT numero FROM sfacrep WHERE pedido='.$dbnumero);
			} else if ($ftipo == 'E') {
				$factura = $this->datasis->dameval('SELECT id FROM encom WHERE id='.$dbnumero);
			}else {
				$factura =  $this->datasis->dameval('SELECT numero FROM sfacrep WHERE numero='.$dbnumero);
			}
			if (empty($factura)){
				$msj = '<p>Pedido no encontrado o no facturado</p>';
				return $msj;
			} else {
				$dbnumero = $this->db->escape($factura);
			}
		} else {
			$factura = $numero;
		}

				if($ftipo=='E'){
					$numencom = $this->datasis->dameval('SELECT id FROM encom WHERE id='.$dbnumero.' AND sucursal='.$dbsede);
						if(empty($numencom)) {
							$msj.='<p>Encomienda '.$numero.' no encontrada</p>';
						} else {
							$encom = $this->datasis->damereg('SELECT * FROM encom WHERE sucursal='.$dbsede.' AND id='.$dbnumero);

							$codcli_org = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$this->db->escape($encom['codcli_org']));
							$codcli_des = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$this->db->escape($encom['codcli_des']));
								
					/*	if ( $destino == 'mobil'){
							$msj .= '
				<div class="ui-grid-solo">
				';
				
							if ( $encom['entregado'] <> '' OR $encom['entregado'] <> NULL)
								$msj .= '<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:20px;text-align:center;background:#2dc74b;color:black;">ENCOMIENDA YA ENTREGADA!!!</div></div>';
							else
								$msj .= '<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:20px;text-align:center;background:#2C456A;color:white;">ENCOMIENDA</div></div>';
				
							$msj .= '
				</div>
				<div class="ui-grid-a">
					<div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">cliorg: '.$encom['codcli_org'].'</div></div>
					<div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">'.this->datasis->us_ascii2html($encom['nomcli_org']).'</div></div>
					<div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:30px;font-size:0.8em;">clides: '.$encom['codcli_des'].'</div></div>
					<div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:30px;font-size:0.8em;">'.$this->datasis->us_ascii2html($encom['nomcli_des']).'</div></div>
				</div>
				<div class="ui-grid-solo">
					<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:30px;font-size:0.8em;">'.$this->datasis->us_ascii2html($encom['dirdes']).'<br></div></div>
				</div>
				';
				
								$msj .= '
				<div class="ui-grid-solo">
					<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:20px;text-align:center;background:#2C456A;color:white;">ENCOMIENDA</div></div>
				</div>
				<div class="ui-grid-a">
					<div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Numero: '.$encom['id'].'</div></div>
					<div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Reparto: '.$encom['reparto'].'</div></div>
					<div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Fecha: '.dbdate_to_human($encom['fecha']).'</div></div>
					<div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Bultos: '.$encom['cant'].'</div></div>
					<div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Ruta:'.$this->datasis->us_ascii2html($repa['ruta']).'</div></div>
				</div>
				';
				
							
							} else {*/
								$msj  = '
						<table  style="border-collapse:collapse;padding:0px;background:#F5F5F5;width:100%;border:1px solid;">
							<thead>
							<tr>
								<th colspan="3" style="text-align:center;background:#2C456A;color:white;font-weight:bold;">ENCOMIENDA</th>
							</tr>
							</thead>
							<tbody>
							<tr>
								<td>Numero:</td>
								<td>'.$encom['id'].'</td>
								<td style="text-align:left;">Fecha: 
								'.dbdate_to_human($encom['fecha']).'</td>
							</tr><tr>
								<td>Bultos:</td>
								<td><b>'.$encom['cant'].'</b></td>
								<td style="text-align:left;">Ruta: 
								'.$this->datasis->us_ascii2html($encom['ruta']).'</td>
							</tr>
							</tbody>
						</table>';
							
							$msj .= '
						<table  style="border-collapse:collapse;padding:0px;background:#F5F5F5;width:100%;border:1px solid;">
							<thead>
							<tr>
								';
								if ( $encom['entregado'] == '' OR $encom['entregado'] == NULL )
								$msj .= '<th colspan="3" style="text-align:center;background:#dc3333;color:white;font-weight:bold;">ENCOMIENDA SIN Entregar </th>';
							else
							$msj .= '<th colspan="3" style="text-align:center;background:#2C456A;color:white;font-weight:bold;">ENCOMIENDA YA Entregada!!!</th>';
							$msj .= '
							</tr>
							</thead>
							<tbody>
							<tr>
								<td>Numero:</td>
								<td>'.$encom['id'].'</td>
								<td>Fecha:
								'.dbdate_to_human($encom['fecha']).'</td>
							</tr><tr>
							<tr>
							<td>Reparto:</td>
							<td>'.$encom['reparto'].'</td>
							<td>Entregado:
							'.dbdate_to_human($encom['entregado']).'</td>
							</tr><tr>
								<td>Cliente Origen: </td>
								<td>'.$encom['codcli_org'].'</td>
								<td ><b>'.$this->datasis->us_ascii2html($encom['nomcli_org']).'</b></td>
							</tr><tr>
							<td>Cliente Destino: </td>
							<td>'.$encom['codcli_des'].'</td>
							<td ><b>'.$this->datasis->us_ascii2html($encom['nomcli_des']).'</b></td>
						</tr>';
							$msj .= '
							<tr>
								<td colspan="3" style="font-size:7pt;">'.$this->datasis->us_ascii2html($encom['dirdes']).'<br>'.$this->datasis->us_ascii2html($encom['tipo']).'</td>
							</tr>
							</tbody>
						';
							$msj .= '</table>';
							}
				} else {
				if ($ftipo=='F'){
					$reparto = $this->datasis->dameval('SELECT reparto FROM sfacrep WHERE sucursal='.$dbsede.' AND tipo_doc IN("F","FC")AND numero='.$dbnumero); 
				} else if ($ftipo=='P') {
					$reparto = $this->datasis->dameval('SELECT reparto FROM sfacrep WHERE sucursal='.$dbsede.' AND pedido='.$dbnumero); 
				}  else {
					$reparto = $this->datasis->dameval('SELECT reparto FROM sfacrep WHERE sucursal='.$dbsede.' AND tipo_doc='.$dbtipo.' AND numero='.$dbnumero);
				}
		
		if (empty($reparto)){
					$msj .= '<p>Factura no encontrada o no tiene reparto '.$numero.'</p>';
		} else {
				if($ftipo=='F'){
					$sfacrep = $this->datasis->damereg('SELECT * FROM sfacrep WHERE sucursal='.$dbsede.' AND tipo_doc IN("F","FC") AND numero='.$dbnumero);
				}else if($ftipo== 'P'){
					$sfacrep = $this->datasis->damereg('SELECT * FROM sfacrep WHERE sucursal='.$dbsede.' AND pedido='.$numero);
				} else {
					$sfacrep = $this->datasis->damereg('SELECT * FROM sfacrep WHERE sucursal='.$dbsede.' AND tipo_doc='.$dbtipo.' AND numero='.$dbnumero);
				}
					$repa = $this->datasis->damereg('SELECT * FROM reparto WHERE id='.$reparto);
					$scli = $this->datasis->damereg('SELECT * FROM cdest WHERE codigo='.$this->db->escape($sfacrep['cod_cli']));
			
			if ( $destino == 'mobil'){
							$msj .= '
				<div class="ui-grid-solo">
				';
				
				if ( $sfacrep['embalada'] == 'S')
					$msj .= '<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:20px;text-align:center;background:#2DAB17;color:white;">FACTURA YA EMBALADA!!!</div></div>';
				else
					$msj .= '<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:20px;text-align:center;background:#2C456A;color:white;">FACTURA</div></div>';

				$msj .= '
				</div>
				<div class="ui-grid-a">
					<div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Nro: '.$sfacrep['numero'].'</div></div>
					<div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Fecha: '.dbdate_to_human($sfacrep['fecha']).'</div></div>
					<div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:30px;font-size:0.8em;">Cliente: '.$sfacrep['cod_cli'].'</div></div>
					<div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:30px;font-size:0.8em;">'.$this->datasis->us_ascii2html($sfacrep['nombre']).'</div></div>
				</div>
				<div class="ui-grid-solo">
					<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:30px;font-size:0.8em;">'.$this->datasis->us_ascii2html($scli['direccion']).'<br>'.$this->datasis->us_ascii2html($scli['ciudad']).'</div></div>
				</div>
				<input type="button" value="Marcar Factura" onclick=\'marcar("'.$sfacrep['numero'].'")\'>
				';

				$msj .= '
				<div class="ui-grid-solo">
					<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:20px;text-align:center;background:#2C456A;color:white;">PEDIDO</div></div>
				</div>
				<div class="ui-grid-a">
					<div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Numero: '.$reparto.'</div></div>
					<div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Fecha: '.dbdate_to_human($repa['fecha']).'</div></div>
					<div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Bultos: '.$sfacrep['bultos'].'</div></div>
					<div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">'.$this->datasis->us_ascii2html($repa['ruta']).'</div></div>
				</div>
				';		
			} else {
				$msj  = '
				<table  style="border-collapse:collapse;padding:0px;background:#F5F5F5;width:100%;border:1px solid;">
					<thead>
					<tr>
						<th colspan="3" style="text-align:center;background:#2C456A;color:white;font-weight:bold;">REPARTO</th>
					</tr>
					</thead>
					<tbody>
					<tr>
						<td>Numero:</td>
						<td>'.$reparto.'</td>
						<td style="text-align:left;">Fecha: 
						'.dbdate_to_human($repa['fecha']).'</td>
					</tr><tr>
						<td>Bultos:</td>
						<td><b>'.$sfacrep['bultos'].'</b></td>
						<td style="text-align:left;">Ruta: 
						'.$this->datasis->us_ascii2html($repa['ruta']).'</td>
					</tr>
					</tbody>
				</table>';

			$msj .= '
		<table  style="border-collapse:collapse;padding:0px;background:#F5F5F5;width:100%;border:1px solid;">
			<thead>
			<tr>
				';
				if ( $sfacrep['entregado'] == '' OR $sfacrep['entregado'] == NULL )
				$msj .= '<th colspan="3" style="text-align:center;background:RED;color:white;font-weight:bold;">FACTURA sin Entregar </th>';
			else
				$msj .= '<th colspan="3" style="text-align:center;background:#2C456A;color:white;font-weight:bold;">FACTURA YA Entregada!!!</th>';
				$msj .= '
					</tr>
					</thead>
					<tbody>
						<tr>
							<td>Numero:</td>
							<td>'.$sfacrep['numero'].'</td>
							<td>Fecha:
							'.dbdate_to_human($sfacrep['fecha']).'</td>
						</tr><tr>
					<tr>
							<td>Pedido:</td>
							<td>'.$sfacrep['pedido'].'</td>
					<td>Entregado:
					'.dbdate_to_human($sfacrep['entregado']).'</td>
						</tr><tr>
							<td>Cliente: </td>
							<td>'.$sfacrep['cod_cli'].'</td>
							<td ><b>'.$this->datasis->us_ascii2html($sfacrep['nombre']).'</b></td>
					</tr>';
					$msj .= '
					<tr>
							<td colspan="3" style="font-size:7pt;">'.$this->datasis->us_ascii2html($sfacrep['direc']).'</td>
						</tr>
					</tbody>
				';
					$msj .= '</table>';
					}
			}
		}
		return $msj; 
		
	}

	//******************************************************************
	// Buscar facturas de un cliente
	//
	function _buscafc($cliente,$oper,$destino){
		$dbcli = $this->db->escape($cliente);
		$msj	= '';
		$cli	= '';	

		if($oper == 1) {
			$clifac = $this->datasis->dameval('SELECT codigo FROM cdest WHERE codigo='.$dbcli);
			if (empty($clifac)){
				$msj = '<p>Cliente no encontado</p>';
				return $msj;
			} else {
				$dbcli	= $this->db->escape($clifac);
			}
		} else {
			$clifac = $cliente;
 		}
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM sfacrep WHERE cod_cli='.$dbcli);
		if(empty($hay)) {
			$msj = '<p>Este cliente '.$cliente.' no tiene facturas</p>';
			return $msj;
		} else {
			$sfacrep = $this->db->query('SELECT * FROM sfacrep WHERE cod_cli='.$dbcli);
			$cli	= $this->datasis->damereg('SELECT * FROM cdest WHERE codigo='.$dbcli);
				$msj .= '
				<style>
					.container {
						height: 300px;
						overflow-y:scroll;
					}
				</style>

				<div class="container">
				<table style="border-collapse:collapse;padding:0px;background:#F5F5F5;width:100%;border:1px solid;">
					<thead>
					<tr>
						<th colspan="3" style="text-align:center;background:#2C456A;color:white;font-weight:bold;">CLIENTE</th>
					</tr>
					</thead>
					<tbody>
					<tr>
					<td>Codigo:</td>
					<td>'.$cli['codigo'].'</td>
					<td style="text-align:left;">Ciudad: 
					'.$cli['ciudad'].'</td>
						</tr><tr>
					<td>Nombre:</td>
					<td><b>'.$this->datasis->us_ascii2html($cli['nombre']).'</b></td>
					<td style="text-align:left;">Direccion: 
					'.$this->datasis->us_ascii2html($cli['direccion']).'</td>
						</tr>
					</tbody>
				</table>
				';

				
				$msj .= '
				<table style="border-collapse:collapse;padding:0px;background:#F5F5F5;width:100%;border:1px solid;">
				<tr>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Numero</th>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Fecha</th>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Pedido</th>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Reparto</th>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Entregado</th>
				</tr>';

			foreach ($sfacrep->result() as $row) {
				if ($destino == 'mobil') {
					$msj.= '
					<tr>
					<td style="text-align:left;">'.$row->numero.'</td>
					<td style="text-align:left;">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:left;">'.($row->pedido).'</td>
					<td style="text-align:left;">'.($row->reparto).'</td>
					<td style="text-align:left;">'.dbdate_to_human($row->fecha).'</td>
					</tr>
					';
				} else {
					$msj.= '
					<tr>
					<td style="text-align:left;">'.$row->numero.'</td>
					<td style="text-align:left;">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:left;">'.($row->pedido).'</td>
					<td style="text-align:left;">'.($row->reparto).'</td>
					<td style="text-align:left;">'.dbdate_to_human($row->entregado).'</td>
					</tr>
					';
			}
		}
		}

		

		return $msj; 
	}
	///////********************************************************************************************************************************************************
	// Buscar Encomiendas de un cliente
	///////
	function _buscaen($encliente,$oper,$destino){
		$dbcli = $this->db->escape($encliente);
		$msj	= '';
		$cli	= '';	
		
		if($oper == 1) {
			$clien = $this->datasis->dameval('SELECT cliente FROM scli WHERE cliente='.$dbcli);
			if (empty($clien)){
				$msj = '<p>Cliente no encontado</p>';
				return $msj;
			} else {
				$dbcli	= $this->db->escape($clien);
			}
		} else {
			$clien = $encliente;
 		}
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM encom WHERE codcli_org='.$dbcli);
		if(empty($hay)) {
			$msj = '<p>Este cliente '.$encliente.' no tiene encomiendas</p>';
			return $msj;
		} else {
			$encom = $this->db->query('SELECT * FROM encom WHERE codcli_org='.$dbcli);
			$cli	= $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$dbcli);
				$msj .= '
				<style>
					.container {
						height: 300px;
						overflow-y:scroll;
					}
				</style>

				<div class="container">
				<table style="border-collapse:collapse;padding:0px;background:#F5F5F5;width:100%;border:1px solid;">
					<thead>
					<tr>
						<th colspan="3" style="text-align:center;background:#2C456A;color:white;font-weight:bold;">CLIENTE:</th>
					</tr>
					</thead>
					<tbody>
					<tr>
					<td>Codigo:</td>
					<td>'.$clien.'</td>
					<td style="text-align:left;">Ciudad: 
					'.$cli['ciudad1'].'</td>
				</tr><tr>
					<td>Nombre:</td>
					<td><b>'.$this->datasis->us_ascii2html($cli['nombre']).'</b></td>
					<td style="text-align:left;">Direccion: 
					'.$this->datasis->us_ascii2html($cli['dire11']).'</td>
				</tr>
					</tbody>
				</table>
				';

				
				$msj .= '
				<table style="border-collapse:collapse;padding:0px;background:#F5F5F5;width:100%;border:1px solid;">
				<tr>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Numero</th>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Fecha</th>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Ruta</th>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Reparto</th>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Sucursal</th>
				<th style="text-align:left;background:#2C456A;color:white;font-weight:bold;">Entregado</th>
				</tr>';

			foreach ($encom->result() as $row) {
				if ($destino == 'mobil') {
					$msj.= '
					<tr>
					<td style="text-align:left;">'.$row->id.'</td>
					<td style="text-align:left;">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.($row->ruta).'</td>
					<td style="text-align:left;">'.($row->reparto).'</td>
					<td style="text-align:center;">'.($row->sucursal).'</td>
					<td style="text-align:left;">'.dbdate_to_human($row->entregado).'</td>
					</tr>
					';
				} else {
					$msj.= '
					<tr>
					<td style="text-align:left;">'.$row->id.'</td>
					<td style="text-align:left;">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.($row->ruta).'</td>
					<td style="text-align:left;">'.($row->reparto).'</td>
					<td style="text-align:center;">'.($row->sucursal).'</td>
					<td style="text-align:left;">'.dbdate_to_human($row->entregado).'</td>
					</tr>
					';
				}
			}
		}
		return $msj;
	}

	//******************************************************************
	// Busca version movil
	//
	function buscarmb(){
		$numero   = $this->input->post('numero');
		$cliente = $this->input->post('mclie');
		$encliente = $this->input->post('eclie');
		$bulto    = '';
		$oper     = intval($this->input->post('oper'));
		if ( strlen($numero) == 10 ){
			// Lee por codigo de barras los ultimos 2 con el bulto
			$numero = substr($numero,0,8);
			$bulto  = substr($numero,-2);
			$oper   = 2;
		} else {
			$numero = str_pad(intval($numero), 8, '0', STR_PAD_LEFT);
		}
		$view            = $data=array();
		$view['header']  = '';
		$view['title']   = 'VERIFICADOR';
		$view['content'] = '';

		if ( !empty($oper) && $numero > 0 ){
			$view['content'] = $this->_buscafac($numero, $oper, 'mobil'); //$this->_getcategorias();
		}
		$data['content'] = $this->load->view('view_reparto_buscarmb', $view, true);
		$data['footer']  = '';
		$data['script']  = '';
		$data['panel']   = '';
		$data['title']   = heading('Busca Facturas');
		$this->load->view('view_ventanasjqm', $data);

	}


	//******************************************************************
	// Busca para rechequeo
	//
	function buscabulto(){
		$this->datasis->modulo_nombre( 'REPALIADO', $ventana=0 );
		$this->rapyd->load('dataform','datatable');
		$etiqueta   = $this->input->post('numero');
		$mensaje = '';
		if ( strlen($etiqueta) != 12){
			$etiqueta = '';
			$pedido   = '';
			$bulto    = '';
			$sucur	  = '';
			$mensaje  = 'Error de lectura';
		} else {
			$sucur  = substr($etiqueta,0,2);
			$pedido = substr($etiqueta,2,8);
			$bulto  = substr($etiqueta,-2);
		}

		$fpedido = array(
			'name'       => 'numero',
			'id'         => 'numero',
			'value'      => '',
			'size'       => '6',
			'placeholder'=>'Bulto',
		);

		$out  = '<table style="border-collapse:collapse;padding:0px;"><tr><td align="right">'.form_open('ventas/repaliado/buscabulto');
		$out .= '<b>Etiqueta:</b>'.form_input($fpedido).'</td>';
		$out .= '<td style="width:1px;">'.form_submit('btnsubmit','Enviar').'</td></table>'.form_close();
		
		$out .= '<div id="detalle" name="detalle"></div>';

		$contenido = $out;

		$mSalida = '';
		if(!empty($pedido)){
			// Busca la etiqueta
			$dbpedido = $this->db->escape($pedido);
			$dbbulto  = $this->db->escape($bulto);
			$dbsucur  = $this->db->escape($sucur);
			$hay = $this->datasis->dameval('SELECT count(*) FROM repabulto a WHERE pedido='.$dbpedido.' AND sucursal='.$dbsucur.' AND bulto='.$dbbulto);
			if ($hay >= 1){
				$mensaje = 'Bulto ya registrado';
			} else {
				//Busca en reparto
				$reparto = $this->datasis->dameval('SELECT reparto FROM sfacrep aa WHERE  sucursal='.$dbsucur.' AND pedido = '.$dbpedido.'');
				$repartoen = $this->datasis->dameval('SELECT reparto FROM encom a WHERE  sucursal='.$dbsucur.' AND CONCAT("E",LPAD(id,7,0))='.$dbpedido);
				if ($reparto == 0 && $repartoen == 0){
					$mensaje = 'Ese bulto no esta en ningun REPARTO';
				} else {
					//Revisa si corresponde con los bultos de la factura
					$facturaen   = $this->datasis->damereg('SELECT aa.sucursal,aa.id, aa.cant FROM encom aa WHERE sucursal='.$dbsucur.' AND CONCAT("E",LPAD(id,7,0))= '.$dbpedido.'');
					$factura   = $this->datasis->damereg('SELECT aa.sucursal,aa.numero, aa.bultos FROM sfacrep aa WHERE sucursal='.$dbsucur.' AND pedido = '.$dbpedido.'');
					$hay = $this->datasis->dameval('SELECT count(*) FROM repabulto a WHERE sucursal='.$dbsucur.' AND pedido='.$dbpedido);
					if(isset($factura['bultos'])){
						if ($hay >= $factura['bultos']){
							$mensaje = 'Bultos completos para esta factura';
						}else{
							// Introduce el bulto del pedido en la tabla
							$data = array(
								'fecha'     => date('Y-m-d'),
								'reparto'   => $reparto,
								'pedido'    => $pedido,
								'factura'   => $factura['numero'],
								'sucursal'  => $factura['sucursal'],
								'bulto'     => $bulto,
								'preparada' => date('Y-m-d H:i:s'),
								'usuario1'  => $this->session->userdata('usuario')
							);
							$this->db->insert('repabulto',$data);
							$mensaje = 'Registro insertado';
						}

					}else{
						if ($hay >= $facturaen['cant']){
							$mensaje = 'Bultos completos para esta factura';
						}else{
							// Introduce el bulto de la encomienda en la tabla
							$data = array(
								'fecha'     => date('Y-m-d'),
								'reparto'   => $repartoen,
								'pedido'    => $pedido,
								'factura'   => $facturaen['id'],
								'sucursal'  => $facturaen['sucursal'],
								'bulto'     => $bulto,
								'preparada' => date('Y-m-d H:i:s'),
								'usuario1'  => $this->session->userdata('usuario')
							);
							$this->db->insert('repabulto',$data);
							$mensaje = 'Registro insertado';
						}
					}
				}
			}
		}
		
		$mSQL  = 'SELECT a.fecha, a.pedido, a.factura, a.bulto FROM repabulto a ORDER BY a.id DESC LIMIT 20';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$mSalida .= '<table style="font-size:10pt;border-collapse:collapse;padding:0px;width:100%;">';
			$mSalida .= '<tr style="background:#BFBFBF;"><th>Fecha</th><th>Pedido</th><th>Factura</th><th>Bulto</th></tr>';
			foreach ($query->result() as $row){
				$estilo = '';
				//if ( $row->cana > 0 && $row->cana <> $row->canfac ) {
					$estilo = '';// style="color:#FFFFFF;"';
				//}
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$mSalida .= '
				<tr '.$estilo.'>
					<td>'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:left;">'.$row->pedido.'</td>
					<td style="text-align:left;">'.$row->factura.'</td>
					<td style="text-align:center;">'.$row->bulto.'</td>
				</tr>';
			}
			$mSalida   .= '</table>';
		}

		$mSQL  = '
		SELECT ruta rutacod, CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas, IF(bultos2 IS NOT NULL, bultos2,0)bultos2,fecha, chofer, vehiculo, observa, procesado,IF(procesado2 IS NOT NULL,procesado2,0)procesado2,IF(bultos1 IS NULL,0,bultos1)bultos, (bultos1)-procesado faltan, 
		IF(bultos2 IS NOT NULL AND bultos1 IS NOT NULL ,round((procesado+procesado2)*100/(bultos1+bultos2),2),IF(bultos2 IS NULL AND bultos1 IS NOT NULL,round((procesado)*100/(bultos1),2),round((procesado2)*100/(bultos2),2))) porcen,docproc
		FROM (
			SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
			(SELECT COUNT(documento)  FROM repabulto WHERE repabulto.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
			(SELECT COUNT(*)    FROM repabulto WHERE repabulto.reparto = a.id and documento IS NULL AND MID(pedido,1,1)<>"E") procesado,
			(SELECT COUNT(*)    FROM repabulto WHERE repabulto.reparto = a.id and documento IS NULL AND MID(pedido,1,1)="E") procesado2,
			(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos1,
			(SELECT sum(COALESCE(encom.cant,0)) FROM encom WHERE encom.reparto=a.id) bultos2
			FROM reparto a
			JOIN sclirut b ON a.ruta=b.ruta
			WHERE a.tipo = "P" and a.sucursal="01" 
		) aa
		HAVING (bultos > 0 OR bultos2>0) AND ruta<>"E ENTRANSITO" AND ruta<>"DC DROCERCA MERIDA"
		ORDER BY procesado DESC';

		$mSQL2  = '
		SELECT ruta rutacod, CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas, IF(bultos2 IS NOT NULL, bultos2,0)bultos2,fecha, chofer, vehiculo, observa, procesado,IF(procesado2 IS NOT NULL,procesado2,0)procesado2,IF(bultos1 IS NULL,0,bultos1)bultos, (bultos1)-procesado faltan, 
		IF(bultos2 IS NOT NULL AND bultos1 IS NOT NULL ,round((procesado+procesado2)*100/(bultos1+bultos2),2),IF(bultos2 IS NULL AND bultos1 IS NOT NULL,round((procesado)*100/(bultos1),2),round((procesado2)*100/(bultos2),2))) porcen,docproc
		FROM (
			SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
			(SELECT COUNT(documento)  FROM repabulto WHERE repabulto.sucursal="02" AND repabulto.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
			(SELECT COUNT(*)    FROM repabulto WHERE repabulto.sucursal="02" AND repabulto.reparto = a.id and documento IS NULL AND MID(pedido,1,1)<>"E") procesado,
			(SELECT COUNT(*)    FROM repabulto WHERE repabulto.reparto = a.id and documento IS NULL AND MID(pedido,1,1)="E") procesado2,
			(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos1,
			(SELECT sum(COALESCE(encom.cant,0)) FROM encom WHERE encom.reparto=a.id) bultos2
			FROM reparto a
			JOIN sclirut b ON a.ruta=b.ruta
			WHERE a.tipo = "P" and a.sucursal="02"
		) aa
		HAVING (bultos > 0 OR bultos2>0) AND ruta<>"E ENTRANSITO" AND ruta<>"DCC DROCERCA CENTRO"
		ORDER BY procesado DESC';

		$mSQL3  = '
		SELECT ruta rutacod, CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas, IF(bultos2 IS NOT NULL, bultos2,0)bultos2,fecha, chofer, vehiculo, observa, procesado,IF(procesado2 IS NOT NULL,procesado2,0)procesado2,IF(bultos1 IS NULL,0,bultos1)bultos, (bultos1)-procesado faltan, 
		IF(bultos2 IS NOT NULL AND bultos1 IS NOT NULL ,round((procesado+procesado2)*100/(bultos1+bultos2),2),IF(bultos2 IS NULL AND bultos1 IS NOT NULL,round((procesado)*100/(bultos1),2),round((procesado2)*100/(bultos2),2))) porcen,docproc
		FROM (
			SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
			(SELECT COUNT(documento)  FROM repabulto WHERE repabulto.sucursal="03" AND repabulto.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
			(SELECT COUNT(*)    FROM repabulto WHERE repabulto.sucursal="03" AND repabulto.reparto = a.id and documento IS NULL AND MID(pedido,1,1)<>"E") procesado,
			(SELECT COUNT(*)    FROM repabulto WHERE repabulto.reparto = a.id and documento IS NULL AND MID(pedido,1,1)="E") procesado2,
			(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos1,
			(SELECT sum(COALESCE(encom.cant,0)) FROM encom WHERE encom.reparto=a.id) bultos2
			FROM reparto a
			JOIN sclirut b ON a.ruta=b.ruta
			WHERE a.tipo = "P" and a.sucursal="03"
		) aa
		HAVING (bultos > 0 OR bultos2>0) AND ruta<>"E ENTRANSITO" AND ruta<>"DCC DROCERCA CENTRO"
		ORDER BY procesado DESC';


		$pendiente = '';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$pendiente .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente .= '
			<tr style="background:#2C456E;color:white;">
				<th>Reparto</th>
				<th>Ruta</th>
				<th>Carro</th>
				<th>Fecha</th>
				<th>Bultos</th>
				<th>Encom</th>
				<th>%</th>
			</tr>';
			$totalfacturas    = 0;
			$totalbultos      = 0;
			$totalprocesados  = 0;
			$totalprocesados2 = 0;
			$totalfaltan      = 0;
			$totalporcen      = 0;
			$totalfactproc    = 0;
			$totalbultos2     = 0;
			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->porcen == 100.00 ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';
					
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->bultos,0).'</td>
					<td style="text-align:center;">'.nformat($row->procesado2,0).'/'.nformat($row->bultos2,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';

				//TOTALES
				$totalbultos      += $row->bultos;
				$totalprocesados  += $row->procesado;
				$totalprocesados2 += $row->procesado2;
				$totalfaltan      += $row->faltan;
				$totalfacturas    += $row->facturas;
				$totalfactproc    += $row->docproc;
				$totalbultos2     += $row->bultos2;
				if($totalbultos==0){
					$totalporcen=0;
				}else{
					$totalporcen=(($totalprocesados+$totalprocesados2)*100)/($totalbultos+$totalbultos2);
				}
			}
			$pendiente   .= '
				<tr '.$estilo.'>
					<td></td>
					<td></td>
					<td></td>
					<td style="text-align:center"><b>TOTAL:</b></td>
					<td style="text-align:center;">'.nformat($totalprocesados,0).'/'.nformat($totalbultos,0).'</td>
					<td style="text-align:center;">'.nformat($totalprocesados2,0).'/'.nformat($totalbultos2,0).'</td>
					<td style="text-align:center;">'.nformat($totalporcen,2).'</td>
				</tr>
			</table>';
		}

		$pendiente2 = '';
		$query2 = $this->db->query($mSQL2);
		if($query2->num_rows()>0){
			$pendiente2 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente2 .= '
			<tr style="background:#2C456E;color:white;">
				<th>Reparto</th>
				<th>Ruta</th>
				<th>Carro</th>
				<th>Fecha</th>
				<th>Bultos</th>
				<th>Encom</th>
				<th>%</th>
			</tr>';
			$totalfacturas=0;
			$totalbultos      = 0;
			$totalprocesados  = 0;
			$totalprocesados2 = 0;
			$totalfaltan      = 0;
			$totalporcen      = 0;
			$totalfactproc    = 0;
			$totalbultos2     = 0;
			foreach ($query2->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->porcen == 100.00 ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';

					
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente2 .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->bultos,0).'</td>
					<td style="text-align:center;">'.nformat($row->procesado2,0).'/'.nformat($row->bultos2,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totalbultos      += $row->bultos;
				$totalprocesados  += $row->procesado;
				$totalprocesados2 += $row->procesado2;
				$totalfaltan      += $row->faltan;
				$totalfacturas    += $row->facturas;
				$totalfactproc    += $row->docproc;
				$totalbultos2     += $row->bultos2;
				if($totalbultos==0){
					$totalporcen=0;
				}else{
					$totalporcen=(($totalprocesados+$totalprocesados2)*100)/($totalbultos+$totalbultos2);
				}
			}
			$pendiente2   .= '
			<tr '.$estilo.'>
				<td></td>
				<td></td>
				<td></td>
				<td style="text-align:center"><b>TOTAL:</b></td>
				<td style="text-align:center;">'.nformat($totalprocesados,0).'/'.nformat($totalbultos,0).'</td>
				<td style="text-align:center;">'.nformat($totalprocesados2,0).'/'.nformat($totalbultos2,0).'</td>
				<td style="text-align:center;">'.nformat($totalporcen,2).'</td>
			</tr>
			
			</table>';
		}
		
		$pendiente3 = '';
		$query = $this->db->query($mSQL3);
		if($query->num_rows()>0){
			$pendiente3 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente3 .= '
			<tr style="background:#2C456E;color:white;">
				<th>Reparto</th>
				<th>Ruta</th>
				<th>Carro</th>
				<th>Fecha</th>
				<th>Bultos</th>
				<th>Encom</th>
				<th>%</th>
			</tr>';
			$totalfacturas    = 0;
			$totalbultos      = 0;
			$totalprocesados  = 0;
			$totalprocesados2 = 0;
			$totalfaltan      = 0;
			$totalporcen      = 0;
			$totalfactproc    = 0;
			$totalbultos2     = 0;
			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->porcen == 100.00 ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';
					
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente3 .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->bultos,0).'</td>
					<td style="text-align:center;">'.nformat($row->procesado2,0).'/'.nformat($row->bultos2,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totalbultos      += $row->bultos;
				$totalprocesados  += $row->procesado;
				$totalprocesados2 += $row->procesado2;
				$totalfaltan      += $row->faltan;
				$totalfacturas    += $row->facturas;
				$totalfactproc    += $row->docproc;
				$totalbultos2     += $row->bultos2;
				if($totalbultos==0 && $totalbultos2 == 0){
					$totalporcen=0;
				}else{
					$totalporcen=(($totalprocesados+$totalprocesados2)*100)/($totalbultos+$totalbultos2);
				}
			}
			$pendiente3   .= '
			<tr '.$estilo.'>
			<td></td>
			<td></td>
			<td></td>
			<td style="text-align:center"><b>TOTAL:</b></td>
			<td style="text-align:center;">'.nformat($totalprocesados,0).'/'.nformat($totalbultos,0).'</td>
			<td style="text-align:center;">'.nformat($totalprocesados2,0).'/'.nformat($totalbultos2,0).'</td>
			<td style="text-align:center;">'.nformat($totalporcen,2).'</td>
			</tr>
			</table>';
		}
		
		$script="\n".'<script>
		$(document).ready(function() {
			$("#numero").attr("value", "");
			$("#numero").focus();'."\n";
			if ( $mensaje == 'Registro insertado' )
				$script.='new Audio("'.site_url('/images/sonidos').'/RegistroInsertado.mp3").play();';
			elseif ($mensaje == 'Bultos completos para esta factura')
				$script.='new Audio("'.site_url('/images/sonidos').'/BultosCompletos.mp3").play();';
			elseif ($mensaje == 'Ese bulto no esta en ningun REPARTO')
				$script.='new Audio("'.site_url('/images/sonidos').'/BultoSinReparto.mp3").play();';
			elseif ($mensaje == 'Bulto ya registrado')
				$script.='new Audio("'.site_url('/images/sonidos').'/BultoYaRegistrado.mp3").play();';
			elseif ($mensaje == 'Error de lectura')
				$script.='new Audio("'.site_url('/images/sonidos').'/ErrorDeLectura.mp3").play();';
		$script.='
		});
		function dbuscar(){
			$("form").submit();
		}
		
		function consulta(numero){

			window.open("'.site_url('reportes/ver/BULTOSF').'/"+numero);
			//alert(numero);
		}
		';

		$script.="\n".'</script>';

		$data['title']   = '<b style="font-size:16pt;">Revisión de salida de Bultos</b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		$data['content'] = '<table style="width:100%;">
								<tr>
								<td style="background:#BFD9E1;" valign="top">'.$contenido.'</td>
								<td style="background:#BFD9E1;font-size:18pt;color:red;margin:0px;text-align:center" valign="top"><b>'.$mensaje.'</b></td>
								<td style="background:#BFD9E1;text-align:center" valign="top"></td>
								</tr>
								<tr>
								<td style="font-size:10pt;background:#1C819F;color:white;text-align:center" valign="top";><b>Oriente</b></td>
								<td style="font-size:10pt;background:#92BF20;color:white;text-align:center" valign="top"><b>Centro</b></td>
								<td style="font-size:10pt;background:#1F377E;color:white;text-align:center" valign="top";><b>Mérida</b></td>
								</tr>
								<tr>
								<td style="background:#E9F8EB;" valign="top">'.$pendiente3.'</td>
								<td style="background:#E9F8EB;" valign="top">'.$pendiente2.'</td>
								<td style="background:#E9F8EB;" valign="top">'.$pendiente.'</td>
								</tr>
							</table>';
		$data['head']    = script('jquery.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= styledi('estilos.css');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= $script;
		$this->load->view('view_ventanas', $data);
	}
	

	//******************************************************************
	// Busca para rechequeo
	//
	function buscatrans(){
		$this->datasis->modulo_nombre( 'REPALIADO', $ventana=0 );
		$this->rapyd->load('dataform','datatable');
		$etiqueta   = $this->input->post('numero');
		$mensaje = '';
		if ( strlen($etiqueta) != 12){
			$etiqueta = '';
			$pedido   = '';
			$bulto    = '';
			$sucur	  = '';
			$mensaje = 'Error de lectura';
		} else {
			$sucur = substr($etiqueta,0,2);
			$pedido = substr($etiqueta,2,8);
			$bulto  = substr($etiqueta,-2);
		}

		$fpedido = array(
			'name'      => 'numero',
			'id'        => 'numero',
			'value'     => '',
			'size'      => '6',
			'placeholder'=>'Bulto',
		);

		$out  = '<table style="border-collapse:collapse;padding:0px;"><tr><td align="right">'.form_open('ventas/repaliado/buscatrans');
		$out .= ''.form_input($fpedido).'</td>';
		$out .= '<td style="width:1px;">'.form_submit('btnsubmit','Enviar').'</td></table>'.form_close();
		$out .= '<div id="detalle" name="detalle"></div>';
		$contenido = $out;

		$mSalida = '';
		if(!empty($pedido)){
			// Busca la etiqueta
			$dbpedido = $this->db->escape($pedido);
			$dbbulto  = $this->db->escape($bulto);
			$dbsucur  = $this->db->escape($sucur);
			$hay = $this->datasis->dameval('SELECT count(*) FROM repatrans a WHERE pedido='.$dbpedido.' AND sucursal='.$dbsucur.' AND bulto='.$dbbulto);
			if ($hay >= 1){
				$mensaje = 'Bulto ya registrado';
			} else {
				//Busca en reparto
				$reparto = $this->datasis->dameval('SELECT reparto FROM repabulto aa WHERE  sucursal='.$dbsucur.' AND pedido = '.$dbpedido.'');
				///$repartoen = $this->datasis->dameval('SELECT reparto FROM encom a WHERE  sucursal='.$dbsucur.' AND CONCAT("E",LPAD(id,7,0))='.$dbpedido);
				if ($reparto == 0 ){
					$mensaje = 'Ese bulto no esta en ningun REPARTO';
				} else {
					//Revisa si corresponde con los bultos de la factura
					//$facturaen   = $this->datasis->damereg('SELECT aa.sucursal,aa.id, aa.cant FROM encom aa WHERE sucursal='.$dbsucur.' AND CONCAT("E",LPAD(id,7,0))= '.$dbpedido.'');
					$factura   = $this->datasis->damereg("SELECT aa.sucursal,aa.factura, COUNT(*) bultos FROM repabulto aa WHERE sucursal=".$dbsucur." AND pedido = ".$dbpedido." GROUP BY aa.factura");
					$hay = $this->datasis->dameval('SELECT count(*) FROM repatrans a WHERE sucursal='.$dbsucur.' AND pedido='.$dbpedido);
					if(isset($factura['bultos'])){
						if ($hay >= $factura['bultos']){
							$mensaje = 'Bultos completos para esta factura';
						}else{
							// Introduce el bulto del pedido en la tabla
							$data = array(
								'fecha'     => date('Y-m-d'),
								'reparto'   => $reparto,
								'pedido'    => $pedido,
								'factura'   => $factura['factura'],
								'sucursal'   => $factura['sucursal'],
								'bulto'     => $bulto,
								'preparada' => date('Y-m-d H:i:s'),
								'usuario1'  => $this->session->userdata('usuario')
							);
							$this->db->insert('repatrans',$data);
							$mensaje = 'Registro insertado';
						}

					}
				}
			}
		}
		
		$mSQL = 'SELECT a.fecha, a.pedido, a.factura, a.bulto FROM repabulto a ORDER BY a.id DESC LIMIT 20';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$mSalida .= '<table style="font-size:10pt;border-collapse:collapse;padding:0px;width:100%;">';
			$mSalida .= '<tr style="background:#BFBFBF;"><th>Fecha</th><th>Pedido</th><th>Factura</th><th>Bulto</th></tr>';
			foreach ($query->result() as $row){
				$estilo = '';
				//if ( $row->cana > 0 && $row->cana <> $row->canfac ) {
					$estilo = '';// style="color:#FFFFFF;"';
				//}
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$mSalida .= '
				<tr '.$estilo.'>
					<td>'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:left;">'.$row->pedido.'</td>
					<td style="text-align:left;">'.$row->factura.'</td>
					<td style="text-align:center;">'.$row->bulto.'</td>
				</tr>';
			}
			$mSalida   .= '</table>';
		}

		$mSQL  = '
		SELECT ruta rutacod, CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas,interno,sedeorg, IF(bultos2 IS NOT NULL, bultos2,0)bultos2,
		fecha, chofer, vehiculo, observa, procesado,IF(procesado2 IS NOT NULL,procesado2,0)procesado2,preparada,
		IF(bultos1 IS NULL,0,bultos1)bultos, (bultos1)-procesado faltan, 
		IF(bultos2 IS NOT NULL AND bultos1 IS NOT NULL ,round((procesado+procesado2)*100/(bultos1+bultos2),2),
		IF(bultos2 IS NULL AND bultos1 IS NOT NULL,round((procesado)*100/(bultos1),2),round((procesado2)*100/(bultos2),2))) porcen,docproc
		FROM (
		SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha,a.sucursal AS sedeorg, a.chofer, a.vehiculo, a.observa,a.interno, 
		(SELECT COUNT(documento)  FROM repatrans WHERE repatrans.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
		(SELECT COUNT(*)    FROM repatrans WHERE repatrans.reparto = a.id and documento IS NULL AND MID(pedido,1,1)<>"E") procesado,
		(SELECT COUNT(*)    FROM repatrans WHERE repatrans.reparto = a.id and documento IS NULL AND MID(pedido,1,1)="E") procesado2,
		(SELECT MAX(preparada) FROM repatrans WHERE repatrans.reparto = a.id) preparada, 
		(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos1,
		(SELECT sum(COALESCE(encom.cant,0)) FROM encom WHERE encom.reparto=a.id) bultos2
		FROM reparto a
		JOIN sclirut b ON a.ruta=b.ruta
		WHERE a.tipo = "C" and a.interno="01"
		) aa
		HAVING (bultos > 0 OR bultos2>0) AND interno <> "" 
		ORDER BY procesado DESC;';

		$mSQL2  = '
		SELECT ruta rutacod, CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas,interno,sedeorg, IF(bultos2 IS NOT NULL, bultos2,0)bultos2,
		fecha, chofer, vehiculo, observa, procesado,IF(procesado2 IS NOT NULL,procesado2,0)procesado2,preparada,
		IF(bultos1 IS NULL,0,bultos1)bultos, (bultos1)-procesado faltan, 
		IF(bultos2 IS NOT NULL AND bultos1 IS NOT NULL ,round((procesado+procesado2)*100/(bultos1+bultos2),2),
		IF(bultos2 IS NULL AND bultos1 IS NOT NULL,round((procesado)*100/(bultos1),2),round((procesado2)*100/(bultos2),2))) porcen,docproc
		FROM (
		SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha,a.sucursal AS sedeorg, a.chofer, a.vehiculo, a.observa,a.interno,
		(SELECT COUNT(documento)  FROM repatrans WHERE repatrans.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
		(SELECT COUNT(*)    FROM repatrans WHERE repatrans.reparto = a.id and documento IS NULL AND MID(pedido,1,1)<>"E") procesado,
		(SELECT COUNT(*)    FROM repatrans WHERE repatrans.reparto = a.id and documento IS NULL AND MID(pedido,1,1)="E") procesado2,
		(SELECT MAX(preparada) FROM repatrans WHERE repatrans.reparto = a.id) preparada, 
		(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos1,
		(SELECT sum(COALESCE(encom.cant,0)) FROM encom WHERE encom.reparto=a.id) bultos2
		FROM reparto a
		JOIN sclirut b ON a.ruta=b.ruta
		WHERE a.tipo = "C" and a.interno="02"
		) aa
		HAVING (bultos > 0 OR bultos2>0) AND interno <>"" AND ruta<>"E ENTRANSITO"
		ORDER BY procesado DESC;';
	
		$mSQL3  = '
		SELECT ruta rutacod, CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas,interno,sedeorg, IF(bultos2 IS NOT NULL, bultos2,0)bultos2,
		fecha, chofer, vehiculo, observa, procesado,IF(procesado2 IS NOT NULL,procesado2,0)procesado2,preparada,
		IF(bultos1 IS NULL,0,bultos1)bultos, (bultos1)-procesado faltan, 
		IF(bultos2 IS NOT NULL AND bultos1 IS NOT NULL ,round((procesado+procesado2)*100/(bultos1+bultos2),2),
		IF(bultos2 IS NULL AND bultos1 IS NOT NULL,round((procesado)*100/(bultos1),2),round((procesado2)*100/(bultos2),2))) porcen,docproc
		FROM (
		SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha,a.sucursal AS sedeorg, a.chofer, a.vehiculo, a.observa,a.interno,
		(SELECT COUNT(documento)  FROM repatrans WHERE repatrans.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
		(SELECT COUNT(*)    FROM repatrans WHERE repatrans.reparto = a.id and documento IS NULL AND MID(pedido,1,1)<>"E") procesado,
		(SELECT COUNT(*)    FROM repatrans WHERE repatrans.reparto = a.id and documento IS NULL AND MID(pedido,1,1)="E") procesado2,
		(SELECT MAX(preparada) FROM repatrans WHERE repatrans.reparto = a.id) preparada, 
		(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos1,
		(SELECT sum(COALESCE(encom.cant,0)) FROM encom WHERE encom.reparto=a.id) bultos2
		FROM reparto a
		JOIN sclirut b ON a.ruta=b.ruta
		WHERE a.tipo = "C" and a.interno="03"
		) aa
		HAVING (bultos > 0 OR bultos2>0) AND ruta<>"E ENTRANSITO" AND interno<>"" 
		ORDER BY procesado DESC;';

		$pendiente = '';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$pendiente .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente .= '
			<tr style="background:#2C456E;color:white;">
				<th>Reparto</th>
				<th>Ruta</th>
				<th>Carro</th>
				<th>Fecha</th>
				<th>Bultos</th>
				<th>Encom</th>
				<th>%</th>
			</tr>';
			$totalfacturas    = 0;
			$totalbultos      = 0;
			$totalprocesados  = 0;
			$totalprocesados2 = 0;
			$totalfaltan      = 0;
			$totalporcen      = 0;
			$totalfactproc    = 0;
			$totalbultos2     = 0;
			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->porcen == 100.00 ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';
					
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->bultos,0).'</td>
					<td style="text-align:center;">'.nformat($row->procesado2,0).'/'.nformat($row->bultos2,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totalbultos      += $row->bultos;
				$totalprocesados  += $row->procesado;
				$totalprocesados2 += $row->procesado2;
				$totalfaltan      += $row->faltan;
				$totalfacturas    += $row->facturas;
				$totalfactproc    += $row->docproc;
				$totalbultos2     += $row->bultos2;
				if($totalbultos==0){
					$totalporcen=0;
				}else{
					$totalporcen=(($totalprocesados+$totalprocesados2)*100)/($totalbultos+$totalbultos2);
				}
			}
			$pendiente   .= '
				<tr '.$estilo.'>
					<td></td>
					<td></td>
					<td></td>
					<td style="text-align:center"><b>TOTAL:</b></td>
					<td style="text-align:center;">'.nformat($totalprocesados,0).'/'.nformat($totalbultos,0).'</td>
					<td style="text-align:center;">'.nformat($totalprocesados2,0).'/'.nformat($totalbultos2,0).'</td>
					<td style="text-align:center;">'.nformat($totalporcen,2).'</td>
				</tr>
			</table>';
		}


		$pendiente2 = '';
		$query2 = $this->db->query($mSQL2);
		if($query2->num_rows()>0){
			$pendiente2 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente2 .= '
			<tr style="background:#2C456E;color:white;">
			<th>Reparto</th>
			<th>Ruta</th>
			<th>Carro</th>
			<th>Fecha</th>
			<th>Bultos</th>
			<th>Encom</th>
			<th>%</th>
			</tr>';
			$totalfacturas    = 0;
			$totalbultos      = 0;
			$totalprocesados  = 0;
			$totalprocesados2 = 0;
			$totalfaltan      = 0;
			$totalporcen      = 0;
			$totalfactproc    = 0;
			$totalbultos2     = 0;
			foreach ($query2->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->porcen == 100.00 ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';

				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente2 .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->bultos,0).'</td>
					<td style="text-align:center;">'.nformat($row->procesado2,0).'/'.nformat($row->bultos2,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totalbultos      += $row->bultos;
				$totalprocesados  += $row->procesado;
				$totalprocesados2 += $row->procesado2;
				$totalfaltan      += $row->faltan;
				$totalfacturas    += $row->facturas;
				$totalfactproc    += $row->docproc;
				$totalbultos2     += $row->bultos2;
				if($totalbultos==0){
					$totalporcen=0;
				}else{
					$totalporcen2=(($totalprocesados+$totalprocesados2)*100)/($totalbultos+$totalbultos2);
				}
			}
			$pendiente2   .= '
				<tr '.$estilo.'>
					<td></td>
					<td></td>
					<td></td>
					<td style="text-align:center"><b>TOTAL:</b></td>
					<td style="text-align:center;">'.nformat($totalprocesados,0).'/'.nformat($totalbultos,0).'</td>
					<td style="text-align:center;">'.nformat($totalprocesados2,0).'/'.nformat($totalbultos2,0).'</td>
					<td style="text-align:center;">'.nformat($totalporcen2,2).'</td>
				</tr>
			</table>';
		}

		$pendiente3 = '';
		$query2 = $this->db->query($mSQL3);
		if($query2->num_rows()>0){
			$pendiente3 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente3 .= '
			<tr style="background:#2C456E;color:white;">
			<th>Reparto</th>
			<th>Ruta</th>
			<th>Carro</th>
			<th>Fecha</th>
			<th>Bultos</th>
			<th>Encom</th>
			<th>%</th>
			</tr>';
			$totalfacturas   = 0;
			$totalbultos     = 0;
			$totalprocesados = 0;
			$totalprocesados2= 0;
			$totalfaltan     = 0;
			$totalporcen     = 0;
			$totalfactproc   = 0;
			$totalbultos2=0;
			foreach ($query2->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->porcen == 100.00 ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';

				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente3 .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->bultos,0).'</td>
					<td style="text-align:center;">'.nformat($row->procesado2,0).'/'.nformat($row->bultos2,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totalbultos      += $row->bultos;
				$totalprocesados  += $row->procesado;
				$totalprocesados2 += $row->procesado2;
				$totalfaltan      += $row->faltan;
				$totalfacturas    += $row->facturas;
				$totalfactproc    += $row->docproc;
				$totalbultos2     += $row->bultos2;
				if($totalbultos==0){
					$totalporcen=0;
				}else{
					$totalporcen2=(($totalprocesados+$totalprocesados2)*100)/($totalbultos+$totalbultos2);
				}
			}

			$pendiente3   .= '
			<tr '.$estilo.'>
			<td></td>
			<td></td>
			<td></td>
			<td style="text-align:center"><b>TOTAL:</b></td>
			<td style="text-align:center;">'.nformat($totalprocesados,0).'/'.nformat($totalbultos,0).'</td>
			<td style="text-align:center;">'.nformat($totalprocesados2,0).'/'.nformat($totalbultos2,0).'</td>
			<td style="text-align:center;">'.nformat($totalporcen2,2).'</td>
			</tr>
			
			</table>';
		}

		$script="\n".'<script>
		$(document).ready(function() {
			$("#numero").attr("value", "");
			$("#numero").focus();'."\n";
			if ( $mensaje == 'Registro insertado' )
				$script.='new Audio("'.site_url('/images/sonidos').'/RegistroInsertado.mp3").play();';
			elseif ($mensaje == 'Bultos completos para esta factura')
				$script.='new Audio("'.site_url('/images/sonidos').'/BultosCompletos.mp3").play();';
			elseif ($mensaje == 'Ese bulto no esta en ningun REPARTO')
				$script.='new Audio("'.site_url('/images/sonidos').'/BultoSinReparto.mp3").play();';
			elseif ($mensaje == 'Bulto ya registrado')
				$script.='new Audio("'.site_url('/images/sonidos').'/BultoYaRegistrado.mp3").play();';
			elseif ($mensaje == 'Error de lectura')
				$script.='new Audio("'.site_url('/images/sonidos').'/ErrorDeLectura.mp3").play();';
		$script.='
		});
		function dbuscar(){
			$("form").submit();
		}
		
		function consulta(numero){

			window.open("'.site_url('reportes/ver/BULTOSFT').'/"+numero);
			//alert(numero);
		}
		';

		$script.="\n".'</script>';

		$data['title']   = '<b style="font-size:16pt;">Revisión de repartos internos(Precarga) </b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		$data['content'] = '<table style="width:100%;">
								<tr>
								<td style="background:#BFD9E1;" valign="top">'.$contenido.'</td>
								<td style="background:#BFD9E1;font-size:18pt;color:red;margin:0px;text-align:center" valign="top"><b>'.$mensaje.'</b></td>
								<td style="background:#BFD9E1;text-align:center" valign="top"></td>
								</tr><tr>
								<td style="font-size:10pt;background:#1C819F;color:white;text-align:center" valign="top"><b>Repartos internos por rechequear(Oriente)</b></td>
								<td style="font-size:10pt;background:#92BF20;color:white;text-align:center" valign="top";><b>Repartos internos por rechequear(Centro)</b></td>
								<td style="font-size:10pt;background:#1F377E;color:white;text-align:center" valign="top";><b>Repartos internos por rechequear(Mérida)</b></td>
								</tr>
								<tr>
									<td style="background:#E9F8EB;" valign="top">'.$pendiente3.'</td>
									<td style="background:#E9F8EB;" valign="top">'.$pendiente2.'</td>
									<td style="background:#E9F8EB;" valign="top">'.$pendiente.'</td>
								</tr>
							</table>';
		$data['head']    = script('jquery.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= styledi('estilos.css');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= $script;
		$this->load->view('view_ventanas', $data);
	}


	//******************************************************************
	// Rechequeo de Documentos
	//
	function buscadoc(){
		$this->datasis->modulo_nombre( 'REPALIADO', $ventana=0 );
		$this->rapyd->load('dataform','datatable');
		$documento  = $this->input->post('fnumero');
		$tipo ='';
		$mensaje = '';

		if ( strlen($documento) == 11 || strlen($documento) == 12){
			$documento = $documento;
		}else {
			$documento = '';
			$mensaje = 'Error de lectura';
		}
		$fdocumento = array(
			'name'      => 'fnumero',
			'id'        => 'fnumero',
			'value'     => '',
			'size'      => '12',
			'placeholder'=>'Documento',
		);

		$out  = '<table style="border-collapse:collapse;padding:0px;"><tr><td align="right">'.form_open('ventas/repaliado/buscadoc');
		$out .= 'Fact. o Doc. Financiero  '.form_input($fdocumento).'</td>';
		$out .= '<td style="width:1px;">'.form_submit('btnsubmit','Enviar').'</td></table>'.form_close();
		$out .= '<div id="detalle" name="detalle"></div>';

		$contenido = $out;

		$mSalida = '';
		if(!empty($documento)){
			// Busca el documento
			$dbdocumento = $this->db->escape($documento);
			$hay = $this->datasis->dameval('SELECT count(*) FROM repadoc a WHERE barras='.$dbdocumento);
			if ($hay >= 1){
				$mensaje = 'Documento ya registrado';
			} else {
				//Busca en reparto
				$reparto = $this->datasis->dameval('SELECT reparto FROM sfacrep aa WHERE barras = '.$dbdocumento.'');
				if ($reparto == 0){
					$mensaje = 'Ese documento no esta en ningun REPARTO';
				} else {
					// Introduce el documento en la tabla
					if(strlen($documento) == 11){
						$tipo=substr($documento,-9,1);
					}elseif(strlen($documento) == 12){
						$tipo=substr($documento,-10,2);
					}
					$data = array(
						'fecha'     => date('Y-m-d'),
						'reparto'   => $reparto,
						'sucur'		=> substr($documento,0,2),
						'tipo_doc'	=> $tipo,
						'documento' => substr($documento,-8),
						'preparada' => date('Y-m-d H:i:s'),
						'usuario1'  => $this->session->userdata('usuario')
					);
					$this->db->insert('repadoc',$data);
					$mensaje = 'Registro insertado';
				}
			}
		}

		$mSQL = 'SELECT a.fecha, a.reparto, a.documento FROM repadoc a ORDER BY a.id DESC LIMIT 20';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$mSalida .= '<table style="font-size:10pt;border-collapse:collapse;padding:0px;width:100%;">';
			$mSalida .= '<tr style="background:#BFBFBF;"><th>Fecha</th><th>Pedido</th><th>Factura</th><th>Bulto</th></tr>';
			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				$mSalida .= '
				<tr '.$estilo.'>
					<td>'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:left;">'.$row->reparto.'</td>
					<td style="text-align:left;">'.$row->documento.'</td>
				</tr>';
			}
			$mSalida   .= '</table>';
		}

		$mSQL  = '
			SELECT CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas, fecha, chofer, vehiculo, observa, procesado, documentos, documentos-procesado faltan, round(procesado*100/documentos,2) porcen,docproc
			FROM (
				SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
				(SELECT COUNT(documento)  FROM repabulto WHERE repabulto.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
				(SELECT COUNT(*)    FROM repadoc WHERE repadoc.reparto = a.id) procesado,
				(SELECT COUNT(*)  FROM sfacrep WHERE reparto = a.id) documentos
				FROM reparto a
				JOIN sclirut b ON a.ruta=b.ruta
				WHERE a.tipo = "P" and a.sucursal="01"
			) aa
			HAVING documentos > 0
			ORDER BY procesado DESC
		';

		$mSQL2  = '
			SELECT CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas, fecha, chofer, vehiculo, observa, procesado, documentos, documentos-procesado faltan, round(procesado*100/documentos,2) porcen,docproc
			FROM (
				SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
				(SELECT COUNT(documento)  FROM repabulto WHERE repabulto.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
				(SELECT COUNT(*)    FROM repadoc WHERE repadoc.reparto = a.id) procesado,
				(SELECT COUNT(*)  FROM sfacrep WHERE reparto = a.id) documentos
				FROM reparto a
				JOIN sclirut b ON a.ruta=b.ruta
				WHERE a.tipo = "P" and a.sucursal="02"
			) aa
			HAVING documentos > 0
			ORDER BY procesado DESC
		';

		$mSQL3  = '
		SELECT CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas, fecha, chofer, vehiculo, observa, procesado, documentos, documentos-procesado faltan, round(procesado*100/documentos,2) porcen,docproc
		FROM (
			SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
			(SELECT COUNT(documento)  FROM repabulto WHERE repabulto.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
			(SELECT COUNT(*)    FROM repadoc WHERE repadoc.reparto = a.id) procesado,
			(SELECT COUNT(*)  FROM sfacrep WHERE reparto = a.id) documentos
			FROM reparto a
			JOIN sclirut b ON a.ruta=b.ruta
			WHERE a.tipo = "P" and a.sucursal="03"
		) aa
		HAVING documentos > 0
		ORDER BY procesado DESC';

		$pendiente = '';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$pendiente .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente .= '
			<tr style="background:#2C456E;color:white;">
				<th>Reparto</th>
				<th>Ruta</th>
				<th>Carro</th>
				<th>Fecha</th>
				<th>Documentos</th>
				<th>%</th>
			</tr>';
			$totalfacturas  = 0;
			$totaldocumentos= 0;
			$totalprocesados= 0;
			$totalfaltan    = 0;
			$totalporcen    = 0;
			$totalfactproc  = 0;
			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->documentos == $row->procesado ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';
					
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->documentos,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totaldocumentos += $row->documentos;
				$totalprocesados += $row->procesado;
				$totalfaltan     += $row->faltan;
				$totalfacturas   += $row->facturas;
				$totalfactproc   += $row->docproc;

				if($totaldocumentos==0){
					$totalporcen=0;
				}else{
					$totalporcen=($totalprocesados*100)/$totaldocumentos;
				}
			}

			$pendiente   .= '
			<tr '.$estilo.'>
			<td></td>
			<td></td>
			<td></td>
			<td style="text-align:center"><b>TOTAL:</b></td>
			<td style="text-align:center;">'.nformat($totalprocesados,0).'/'.nformat($totaldocumentos,0).'</td>
			<td style="text-align:center;">'.nformat($totalporcen,2).'</td>
			</tr>
			</table>';
		}

		$pendiente2 = '';
		$query2 = $this->db->query($mSQL2);
		if($query2->num_rows()>0){
			$pendiente2 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente2 .= '
			<tr style="background:#2C456E;color:white;">
				<th>Reparto</th>
				<th>Ruta</th>
				<th>Carro</th>
				<th>Fecha</th>
				<th>Documentos</th>
				<th>%</th>
			</tr>';
			$totalfactproc2   = 0;
			$totalfacturas2   = 0;
			$totaldocumentos2 = 0;
			$totalprocesados2 = 0;
			$totalfaltan2     = 0;
			$totalporcen2     = 0;
			foreach ($query2->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->documentos == $row->procesado ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';
					
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente2 .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->documentos,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totaldocumentos2 += $row->documentos;
				$totalprocesados2 += $row->procesado;
				$totalfaltan2     += $row->faltan;
				$totalfacturas2   += $row->facturas;
				$totalfactproc2   += $row->docproc;

				if($totaldocumentos2==0){
					$totalporcen2=0;
				}else{
					$totalporcen2=($totalprocesados2*100)/$totaldocumentos2;
				}
			}

			$pendiente2   .= '
			<tr '.$estilo.'>
			<td></td>
			<td></td>
			<td></td>
			<td style="text-align:center"><b>TOTAL:</b></td>
			<td style="text-align:center;">'.nformat($totalprocesados2,0).'/'.nformat($totaldocumentos2,0).'</td>
			<td style="text-align:center;">'.nformat($totalporcen2,2).'</td>
			</tr>
			</table>';
		}

		$pendiente3 = '';
		$query2 = $this->db->query($mSQL3);
		if($query2->num_rows()>0){
			$pendiente3 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente3 .= '
			<tr style="background:#2C456E;color:white;">
				<th>Reparto</th>
				<th>Ruta</th>
				<th>Carro</th>
				<th>Fecha</th>
				<th>Documentos</th>
				<th>%</th>
			</tr>';
			$totalfactproc2   = 0;
			$totalfacturas2   = 0;
			$totaldocumentos2 = 0;
			$totalprocesados2 = 0;
			$totalfaltan2     = 0;
			$totalporcen2     = 0;
			foreach ($query2->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->documentos == $row->procesado ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';
					
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente3 .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->documentos,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totaldocumentos2 += $row->documentos;
				$totalprocesados2 += $row->procesado;
				$totalfaltan2     += $row->faltan;
				$totalfacturas2   += $row->facturas;
				$totalfactproc2   += $row->docproc;

				if($totaldocumentos2==0){
					$totalporcen2=0;
				}else{
					$totalporcen2=($totalprocesados2*100)/$totaldocumentos2;
				}
			}
			$pendiente3   .= '
				<tr '.$estilo.'>
					<td></td>
					<td></td>
					<td></td>
					<td style="text-align:center"><b>TOTAL:</b></td>
					<td style="text-align:center;">'.nformat($totalprocesados2,0).'/'.nformat($totaldocumentos2,0).'</td>
					<td style="text-align:center;">'.nformat($totalporcen2,2).'</td>
				</tr>
			</table>';
		}

		$script="\n".'<script>
		$(document).ready(function() {
			$("#fnumero").attr("value", "");
			$("#fnumero").focus();'."\n";
			if ( $mensaje == 'Registro insertado' )
				$script.='new Audio("'.site_url('/images/sonidos').'/RegistroInsertado.mp3").play();';
			elseif ($mensaje == 'Bultos completos para esta factura')
				$script.='new Audio("'.site_url('/images/sonidos').'/BultosCompletos.mp3").play();';
			elseif ($mensaje == 'Ese bulto no esta en ningun REPARTO')
				$script.='new Audio("'.site_url('/images/sonidos').'/BultoSinReparto.mp3").play();';
			elseif ($mensaje == 'Bulto ya registrado')
				$script.='new Audio("'.site_url('/images/sonidos').'/BultoYaRegistrado.mp3").play();';
			elseif ($mensaje == 'Error de lectura')
				$script.='new Audio("'.site_url('/images/sonidos').'/ErrorDeLectura.mp3").play();';
			elseif ($mensaje == 'Documento ya registrado')
				$script.='new Audio("'.site_url('/images/sonidos').'/yaregistrado.mp3").play();';
		$script.='
		});
		function dbuscar(){
			$("form").submit();
		}
		
		function consulta(numero){
			window.open("'.site_url('reportes/ver/DOCFCAR').'/"+numero);
			//alert(numero);
		}
		';

		$script.="\n".'</script>';

		$data['title']   = '<b style="font-size:16pt;">Revisión de salida de Documentos</b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		$data['content'] = '<table style="width:100%;">
								<tr>
								<td style="background:#BFD9E1;" valign="top">'.$contenido.'</td>
								<td style="background:#BFD9E1;font-size:18pt;color:red;margin:0px;text-align:center" valign="top"><b>'.$mensaje.'</b></td>
								<td style="background:#BFD9E1;text-align:center" valign="top"></td>
								</tr>
								<td style="font-size:10pt;background:#1C819F;color:white;text-align:center" valign="top";><b>Oriente</b></td>
								<td style="font-size:10pt;background:#92BF20;color:white;text-align:center" valign="top"><b>Centro</b></td>
								<td style="font-size:10pt;background:#1F377E;color:white;text-align:center" valign="top";><b>Mérida</b></td>
								</tr>
								<tr>
									<td style="background:#E9F8EB;" valign="top">'.$pendiente3.'</td>
									<td style="background:#E9F8EB;" valign="top">'.$pendiente2.'</td>
									<!--<td valign="top">'.$mSalida.'</td>-->
									<td style="background:#E9F8EB;" valign="top">'.$pendiente.'</td>
								</tr>
							</table>';
		$data['head']    = script('jquery.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= styledi('estilos.css');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= $script;
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Rechequeo para carga
	//
	function buscacarga(){
		$this->datasis->modulo_nombre( 'REPARTO', $ventana=0 );
		$this->rapyd->load('dataform','datatable');
		$etiqueta   = $this->input->post('numero');
		$mensaje = '';
		if ( strlen($etiqueta) != 12){
			$etiqueta = '';
			$pedido   = '';
			$bulto    = '';
			$sucur	  = '';
			$mensaje = 'Error de lectura';
		} else {
			$sucur = substr($etiqueta,0,2);
			$pedido = substr($etiqueta,2,8);
			$bulto  = substr($etiqueta,-2);
		}

		$fpedido = array(
			'name'      => 'numero',
			'id'        => 'numero',
			'value'     => '',
			'size'      => '10',
		);

		$out  = '<table style="border-collapse:collapse;padding:0px;"><tr><td align="right">'.form_open('ventas/repaliado/buscacarga');
		$out .= 'Pedido o Bulto:  </td><td>'.form_input($fpedido).'</td>';
		$out .= '<td style="width:1px;">'.form_submit('btnsubmit','Enviar').'</td></table>'.form_close();

		$out .= '<div id="detalle" name="detalle"></div>';

		$contenido = $out;

		$mSalida = '';
		if(!empty($pedido)){
			// Busca la etiqueta
			$dbpedido = $this->db->escape($pedido);
			$dbbulto  = $this->db->escape($bulto);
			$dbsucur  = $this->db->escape($sucur);
			$hay = $this->datasis->dameval('SELECT count(*) FROM repabulto a WHERE sucursal='.$dbsucur.' AND pedido='.$dbpedido.' AND bulto='.$dbbulto.' AND usuario2 IS NOT NULL');
			if ($hay >= 1){
				$mensaje = 'Bulto ya registrado';
			} else {
				$hay = $this->datasis->dameval('SELECT count(*) FROM repabulto a WHERE sucursal='.$dbsucur.' AND pedido='.$dbpedido.' AND bulto='.$dbbulto);
				if( $hay == 0 ){
					$mensaje = 'Bulto no rechequeado';
				}else{
					$repabulto = $this->datasis->damereg('SELECT * FROM repabulto a WHERE sucursal='.$dbsucur.' AND  pedido='.$dbpedido.' AND bulto='.$dbbulto);					
					// Revisa si esta al 100% el reparto
					$mSQL = '
					SELECT   
					(SELECT COUNT(*) FROM repabulto WHERE repabulto.reparto = a.id) -
					(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos
					FROM reparto   a
					WHERE sucursal='.$dbsucur.' AND a.tipo="P" AND id ='.$repabulto['pedido'];		
					// Guarda
					$data = array(
						'camion'   => date('Y-m-d H:i:s'),
						'usuario2' => $this->session->userdata('usuario')
					);
					$this->db->where('id',$repabulto['id']);
					$this->db->where('sucursal',$repabulto['sucursal']);
					$this->db->update('repabulto',$data);
					$mensaje = 'Registro actualizado';
				}
			}
		}


		$mSQL  = '
		SELECT bultose, numero, fecha, chofer, vehiculo, observa, procesado, camion, if (bultos IS NULL,0,bultos)bultos, ((if (bultos IS NULL,0,bultos)+bultose)-camion) faltan, round(camion*100/((if (bultos IS NULL,0,bultos))+bultose),2) porcen
		FROM 
		(
			SELECT a.id numero, a.fecha, a.chofer, a.vehiculo, b.descrip observa, 
					(SELECT COUNT(*) FROM repabulto WHERE repabulto.reparto = a.id) procesado,
					(SELECT COUNT(*) FROM repabulto WHERE repabulto.reparto = a.id AND usuario2 IS NOT NULL) camion,
					(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos,
					(SELECT IF(encom.cant IS NULL,0,sum(encom.cant)) FROM encom WHERE encom.reparto=a.id) bultose
			

					FROM reparto a
			join sclirut b on a.ruta=b.ruta
						WHERE a.tipo = "P" and a.sucursal="01"
		) aa
		HAVING (if(bultos IS NULL, 0, bultos) OR if(bultose IS NULL, 0, bultose) > 0) AND procesado=if(bultos IS NULL, 0, bultos)+if(bultose IS NULL, 0, bultose)
		ORDER BY camion DESC
		';


		$mSQL2  = '
		SELECT bultose, numero, fecha, chofer, vehiculo, observa, procesado, camion, if (bultos IS NULL,0,bultos)bultos, ((if (bultos IS NULL,0,bultos)+bultose)-camion) faltan, round(camion*100/((if (bultos IS NULL,0,bultos))+bultose),2) porcen
		FROM 
		(
			SELECT a.id numero, a.fecha, a.chofer, a.vehiculo, b.descrip observa, 
					(SELECT COUNT(*) FROM repabulto WHERE repabulto.reparto = a.id) procesado,
					(SELECT COUNT(*) FROM repabulto WHERE repabulto.reparto = a.id AND usuario2 IS NOT NULL) camion,
					(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos,
					(SELECT IF(encom.cant IS NULL,0,sum(encom.cant)) FROM encom WHERE encom.reparto=a.id) bultose
			FROM reparto a
			JOIN sclirut b on a.ruta=b.ruta
			WHERE a.tipo = "P" and a.sucursal="02"
		) aa
		HAVING (if(bultos IS NULL, 0, bultos) OR if(bultose IS NULL, 0, bultose) > 0) AND procesado=if(bultos IS NULL, 0, bultos)+if(bultose IS NULL, 0, bultose)
		ORDER BY camion DESC
		';

		$mSQL3  = '
		SELECT bultose, numero, fecha, chofer, vehiculo, observa, procesado, camion, if (bultos IS NULL,0,bultos)bultos, ((if (bultos IS NULL,0,bultos)+bultose)-camion) faltan, round(camion*100/((if (bultos IS NULL,0,bultos))+bultose),2) porcen
		FROM 
		(
			SELECT a.id numero, a.fecha, a.chofer, a.vehiculo, b.descrip observa, 
					(SELECT COUNT(*) FROM repabulto WHERE repabulto.reparto = a.id) procesado,
					(SELECT COUNT(*) FROM repabulto WHERE repabulto.reparto = a.id AND usuario2 IS NOT NULL) camion,
					(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos,
					(SELECT IF(encom.cant IS NULL,0,sum(encom.cant)) FROM encom WHERE encom.reparto=a.id) bultose
			FROM reparto a
			JOIN sclirut b on a.ruta=b.ruta
			WHERE a.tipo = "P" and a.sucursal="03"
		) aa
		HAVING (if(bultos IS NULL, 0, bultos) OR if(bultose IS NULL, 0, bultose) > 0) AND procesado=if(bultos IS NULL, 0, bultos)+if(bultose IS NULL, 0, bultose)
		ORDER BY camion DESC
		';

		$pendiente = '';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$pendiente .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente .= '
			<tr style="background:#2C456E;color:white;">
				<th>Ruta</th>
				<th>Numero</th>
				<th>Fecha</th>
				<th>Chofer</th>
				<th>Carro</th>
				<th>Bultos</th>
				<th>Encom</th>
				<th>Proc.</th>
				<th>Faltan</th>
				<th>%</th>
			</tr>';
			
			$totalbultos3    = 0;
			$totalprocesados3= 0;
			$totalfaltan3    = 0;
			$totalporcen3    = 0;
			$totalfactproc3  = 0;
			$totalencom      = 0;

			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';

				if ( $row->porcen > 0.00 AND $row->porcen < 100.00) 
					$estilo = 'style="color:black;background:#C0C0C0;"';
				elseif ( $row->porcen == 100.00 ) 
					$estilo = 'style="color:#157D13;background:#A4F4A2;"';
			
				$pendiente .= '
				<tr '.$estilo.'>
					<td>'.$row->observa.'</td>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td>'.dbdate_to_human($row->fecha).'</td>
					<td>'.$row->chofer.'</td>
					<td>'.$row->vehiculo.'</td>
					<td style="text-align:center;">'.nformat($row->bultos,0).'</td>
					<td style="text-align:center;">'.nformat($row->bultose,0).'</td>
					<td style="text-align:center;">'.nformat($row->camion,0).'</td>
					<td style="text-align:center;">'.nformat($row->faltan,0).'</td>
					<td style="text-align:center;"><b>'.nformat($row->porcen).'</b></td>
				</tr>';
				
				//TOTALES
				$totalencom       += $row->bultose;
				$totalbultos3     += $row->bultos;
				$totalprocesados3 += $row->camion;
				$totalfaltan3     += $row->faltan;
				
				if($totalbultos3==0 && $totalencom==0)
					$totalporcen3=0;
				elseif($totalbultos3==0 && $totalencom<>0)
					$totalporcen3=($totalprocesados3*100)/($totalencom);
				elseif($totalbultos3<>0 && $totalencom==0)
				    $totalporcen3=($totalprocesados3*100)/($totalbultos3);
				elseif($totalbultos3<>0 && $totalencom<>0)
					$totalporcen3=($totalprocesados3*100)/($totalbultos3+$totalencom);

			}
		}
		$pendiente   .= '
			<tr '.$estilo.'>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td style="text-align:center"><b>TOTAL:</b></td>
				<td style="text-align:center;">'.nformat($totalbultos3,2).'</td>
				<td style="text-align:center;">'.nformat($totalencom).'</td>
				<td style="text-align:center;">'.nformat($totalprocesados3,2).'</td>
				<td style="text-align:center;">'.nformat($totalfaltan3,2).'</td>
				<td style="text-align:center;">'.nformat($totalporcen3,2).'</td>
			</tr>
		</table>';
	
		$pendiente2 = '';
		$query = $this->db->query($mSQL2);
			
		$pendiente2 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
		$pendiente2 .= '
		<tr style="background:#2C456E;color:white;">
			<th>Ruta</th>
			<th>Numero</th>
			<th>Fecha</th>
			<th>Chofer</th>
			<th>Carro</th>
			<th>Bultos</th>
			<th>Encom</th>
			<th>Proc.</th>
			<th>Faltan</th>
			<th>%</th>
		</tr>';
	
		$totalbultos3=0;
		$totalprocesados3=0;
		$totalfaltan3=0;
		$totalporcen3=0;
		$totalfactproc3=0;
		$totalencom=0;
	
		foreach ($query->result() as $row){
			$estilo = '';
			$estilo = '';// style="color:#FFFFFF;"';
			if ($row->porcen > 0.00 AND $row->porcen < 100.00) 
				$estilo = 'style="color:black;background:#C0C0C0;"';
			elseif ( $row->porcen == 100.00 ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';
	
			$pendiente2 .= '
			<tr '.$estilo.'>
				<td>'.$row->observa.'</td>
				<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
				<td>'.dbdate_to_human($row->fecha).'</td>
				<td>'.$row->chofer.'</td>
				<td>'.$row->vehiculo.'</td>
				<td style="text-align:center;">'.nformat($row->bultos,0).'</td>
				<td style="text-align:center;">'.nformat($row->bultose,0).'</td>
				<td style="text-align:center;">'.nformat($row->camion,0).'</td>
				<td style="text-align:center;">'.nformat($row->faltan,0).'</td>
				<td style="text-align:center;"><b>'.nformat($row->porcen).'</b></td>
			</tr>';
			
			//TOTALES
			$totalencom       += $row->bultose;
			$totalbultos3     += $row->bultos;
			$totalprocesados3 += $row->camion;
			$totalfaltan3     += $row->faltan;
			
			if($totalbultos3==0 && $totalencom==0)
				$totalporcen3 = 0;
			elseif($totalbultos3==0 && $totalencom<>0)
				$totalporcen3 = ($totalprocesados3*100)/($totalencom);
			elseif($totalbultos3<>0 && $totalencom==0)
				$totalporcen3 = ($totalprocesados3*100)/($totalbultos3);
			elseif($totalbultos3<>0 && $totalencom<>0)
				$totalporcen3 = ($totalprocesados3*100)/($totalbultos3+$totalencom);
				
		}
					
		$pendiente2   .= '
		<tr '.$estilo.'>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td style="text-align:center"><b>TOTAL:</b></td>
		<td style="text-align:center;">'.nformat($totalbultos3,2).'</td>
		<td style="text-align:center;">'.nformat($totalencom).'</td>
		<td style="text-align:center;">'.nformat($totalprocesados3,2).'</td>
		<td style="text-align:center;">'.nformat($totalfaltan3,2).'</td>
		<td style="text-align:center;">'.nformat($totalporcen3,2).'</td>
		</tr>
		
		</table>';


		$pendiente3 = '';
		$query = $this->db->query($mSQL3);
		
		$pendiente3 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
		$pendiente3 .= '
		<tr style="background:#2C456E;color:white;">
			<th>Ruta</th>
			<th>Numero</th>
			<th>Fecha</th>
			<th>Chofer</th>
			<th>Carro</th>
			<th>Bultos</th>
			<th>Encom</th>
			<th>Proc.</th>
			<th>Faltan</th>
			<th>%</th>
		</tr>';
	
		$totalbultos3     = 0;
		$totalprocesados3 = 0;
		$totalfaltan3     = 0;
		$totalporcen3     = 0;
		$totalfactproc3   = 0;
		$totalencom       = 0;
	
		foreach ($query->result() as $row){
			$estilo = '';
			$estilo = '';// style="color:#FFFFFF;"';
			if ($row->porcen > 0.00 AND $row->porcen < 100.00) 
				$estilo = 'style="color:black;background:#C0C0C0;"';
			elseif ( $row->porcen == 100.00 ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';

			$pendiente3 .= '
			<tr '.$estilo.'>
				<td>'.$row->observa.'</td>
				<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
				<td>'.dbdate_to_human($row->fecha).'</td>
				<td>'.$row->chofer.'</td>
				<td>'.$row->vehiculo.'</td>
				<td style="text-align:center;">'.nformat($row->bultos,0).'</td>
				<td style="text-align:center;">'.nformat($row->bultose,0).'</td>
				<td style="text-align:center;">'.nformat($row->camion,0).'</td>
				<td style="text-align:center;">'.nformat($row->faltan,0).'</td>
				<td style="text-align:center;"><b>'.nformat($row->porcen).'</b></td>
			</tr>';
			
			//TOTALES
			$totalencom       += $row->bultose;
			$totalbultos3     += $row->bultos;
			$totalprocesados3 += $row->camion;
			$totalfaltan3     += $row->faltan;
			
			if($totalbultos3==0 && $totalencom==0)
				$totalporcen3=0;
			elseif($totalbultos3==0 && $totalencom<>0)
				$totalporcen3 = ($totalprocesados3*100)/($totalencom);
			elseif($totalbultos3<>0 && $totalencom==0)
				$totalporcen3 = ($totalprocesados3*100)/($totalbultos3);
			elseif($totalbultos3<>0 && $totalencom<>0)
				$totalporcen3 = ($totalprocesados3*100)/($totalbultos3+$totalencom);
		}

			
		$pendiente3   .= '
		<tr '.$estilo.'>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td style="text-align:center"><b>TOTAL:</b></td>
			<td style="text-align:center;">'.nformat($totalbultos3,2).'</td>
			<td style="text-align:center;">'.nformat($totalencom).'</td>
			<td style="text-align:center;">'.nformat($totalprocesados3,2).'</td>
			<td style="text-align:center;">'.nformat($totalfaltan3,2).'</td>
			<td style="text-align:center;">'.nformat($totalporcen3,2).'</td>
		</tr>
					
		</table>';
					
		$script="\n".'<script>
		$(document).ready(function() {
			$("#numero").attr("value", "");
			$("#numero").focus();'."\n";
			
		if ( $mensaje == 'Registro actualizado' )
			$script.='new Audio("'.site_url('/images/sonidos').'/RegistroInsertado.mp3").play();';
		elseif ($mensaje == 'Bultos completos para esta factura')
			$script.='new Audio("'.site_url('/images/sonidos').'/BultosCompletos.mp3").play();';
		elseif ($mensaje == 'Ese bulto no esta en ningun REPARTO')
			$script.='new Audio("'.site_url('/images/sonidos').'/BultoSinReparto.mp3").play();';
		elseif ($mensaje == 'Bulto ya registrado')
			$script.='new Audio("'.site_url('/images/sonidos').'/BultoYaRegistrado.mp3").play();';
		elseif ($mensaje == 'Error de lectura')
			$script.='new Audio("'.site_url('/images/sonidos').'/ErrorDeLectura.mp3").play();';

		$script.='
		});
		function dbuscar(){
			$("form").submit();
		}

		function consulta(numero){
			window.open("'.site_url('reportes/ver/BULTOSFCAR').'/"+numero);
		}
		';

		$script.="\n".'</script>';

		$data['title']   = '<b style="font-size:16pt;">Revisión de salida de Documentos</b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		$data['content'] = '
		<table style="width:100%;">
			<tr>
				<td style="background:#BFD9E1;text-align:center" valign="top"><b>'.$contenido.'</b></td>
				<td style="background:#BFD9E1;font-size:18pt;color:red;margin:0px;text-align:center" valign="top"><b>'.$mensaje.'</b></td>
				<td style="background:#BFD9E1;text-align:center" valign="top"></td>
			</tr>
			<tr>
				<td style="font-size:10pt;background:#1C819F;color:white;text-align:center" valign="top";><b>Oriente</b></td>
				<td style="font-size:10pt;background:#92BF20;color:white;text-align:center" valign="top"><b>Centro</b></td>
				<td style="font-size:10pt;background:#1F377E;color:white;text-align:center" valign="top";><b>Mérida</b></td>
			</tr>
			<tr>
				<td style="background:#F3E8B1;" valign="top">'.$pendiente3.'</td>
				<td style="background:#F3E8B1;" valign="top">'.$pendiente2.'</td>
				<td style="background:#F3E8B1;" valign="top">'.$pendiente.'</td>
			</tr>
		</table>';

		$data['head']    = script('jquery.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= styledi('estilos.css');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= $script;
		$this->load->view('view_ventanas', $data);

	}

	//******************************************************************
	// Rechequeo para carga
	//
	function cargatrans(){
		$this->datasis->modulo_nombre( 'REPARTO', $ventana=0 );
		$this->rapyd->load('dataform','datatable');
		$etiqueta   = $this->input->post('numero');
		$mensaje = '';
		if ( strlen($etiqueta) != 12){
			$etiqueta = '';
			$pedido   = '';
			$bulto    = '';
			$sucur	  = '';
			$mensaje  = 'Error de lectura';
		} else {
			$sucur  = substr($etiqueta,0,2);
			$pedido = substr($etiqueta,2,8);
			$bulto  = substr($etiqueta,-2);
		}

		$fpedido = array(
			'name'  => 'numero',
			'id'    => 'numero',
			'value' => '',
			'size'  => '10',
		);

		$out  = '<table style="border-collapse:collapse;padding:0px;"><tr><td align="right">'.form_open('ventas/repaliado/cargatrans');
		$out .= 'Pedido o Bulto:  </td><td>'.form_input($fpedido).'</td>';
		$out .= '<td>'.form_submit('btnsubmit','Enviar').'</td></table>'.form_close();
		$out .= '<div id="detalle" name="detalle"></div>';
		$contenido = $out;

		$mSalida = '';
		if(!empty($pedido)){
			// Busca la etiqueta
			$dbpedido = $this->db->escape($pedido);
			$dbbulto  = $this->db->escape($bulto);
			$dbsucur  = $this->db->escape($sucur);
			$hay = $this->datasis->dameval('SELECT count(*) FROM repatrans a WHERE sucursal='.$dbsucur.' AND pedido='.$dbpedido.' AND bulto='.$dbbulto.' AND usuario2 IS NOT NULL');
			if ($hay >= 1){
				$mensaje = 'Bulto ya registrado';
			} else {
				$hay = $this->datasis->dameval('SELECT count(*) FROM repatrans a WHERE sucursal='.$dbsucur.' AND pedido='.$dbpedido.' AND bulto='.$dbbulto);
				if( $hay == 0 ){
					$mensaje = 'Bulto no rechequeado';
				}else{
					$repabulto = $this->datasis->damereg('SELECT * FROM repatrans a WHERE sucursal='.$dbsucur.' AND  pedido='.$dbpedido.' AND bulto='.$dbbulto);					
					// Revisa si esta al 100% el reparto
					$mSQL = '
					SELECT   
					(SELECT COUNT(*) FROM repatrans WHERE repatrans.reparto = a.id) -
					(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos
					FROM reparto   a
					WHERE sucursal='.$dbsucur.' AND a.tipo="C" AND id ='.$repabulto['pedido'];		
					// Guarda
					$data = array(
						'camion'   => date('Y-m-d H:i:s'),
						'usuario2' => $this->session->userdata('usuario')
					);
					$this->db->where('id',$repabulto['id']);
					$this->db->where('sucursal',$repabulto['sucursal']);
					$this->db->update('repatrans',$data);
					$mensaje = 'Registro actualizado';
				}
			}
		}

		$mSQL  = '
		SELECT bultose, numero, fecha, chofer, vehiculo, observa, procesado,interno, 
			camion, if (bultos IS NULL,0,bultos)bultos,
			((if (bultos IS NULL,0,bultos)+bultose)-camion) faltan,
			round(camion*100/((if (bultos IS NULL,0,bultos))+bultose),2) porcen, fcamion
		FROM 
		(
			SELECT a.id numero, a.fecha, a.chofer, a.vehiculo, b.descrip observa,a.interno,
				(SELECT COUNT(*) FROM repatrans WHERE repatrans.reparto = a.id) procesado,
				(SELECT COUNT(*) FROM repatrans WHERE repatrans.reparto = a.id AND usuario2 IS NOT NULL) camion,
				COALESCE((SELECT MAX(camion) FROM repatrans WHERE repatrans.reparto = a.id AND usuario2 IS NOT NULL),0) fcamion,
				(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos,
				(SELECT IF(encom.cant IS NULL,0,sum(encom.cant)) FROM encom WHERE encom.reparto=a.id) bultose
			FROM reparto a
			JOIN sclirut b ON a.ruta=b.ruta
			WHERE a.tipo = "C" and a.interno="01"
		) aa
		HAVING (if(bultos IS NULL, 0, bultos) OR if(bultose IS NULL, 0, bultose) > 0) AND procesado=if(bultos IS NULL, 0, bultos)+if(bultose IS NULL, 0, bultose) #AND if(porcen = 100, if(DATE(fcamion) > 0, DATE(fcamion) >= CURDATE(), CURDATE()), porcen <> 100) 
		ORDER BY camion DESC
		';


		$mSQL2  = '
		SELECT bultose, numero, fecha, chofer, vehiculo, observa, procesado,interno, camion, if (bultos IS NULL,0,bultos)bultos,
		((if (bultos IS NULL,0,bultos)+bultose)-camion) faltan,
		round(camion*100/((if (bultos IS NULL,0,bultos))+bultose),2) porcen, fcamion
		FROM 
		(
			SELECT a.id numero, a.fecha, a.chofer, a.vehiculo, b.descrip observa,a.interno, 
				(SELECT COUNT(*) FROM repatrans WHERE repatrans.reparto = a.id) procesado,
				(SELECT COUNT(*) FROM repatrans WHERE repatrans.reparto = a.id AND usuario2 IS NOT NULL) camion,
				COALESCE((SELECT MAX(camion) FROM repatrans WHERE repatrans.reparto = a.id AND usuario2 IS NOT NULL),0) fcamion,
				(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos,
				(SELECT IF(encom.cant IS NULL,0,sum(encom.cant)) FROM encom WHERE encom.reparto=a.id) bultose
			FROM reparto a
			JOIN sclirut b on a.ruta=b.ruta
			WHERE a.tipo = "C" and a.interno="02"
		) aa
		HAVING (if(bultos IS NULL, 0, bultos) OR if(bultose IS NULL, 0, bultose) > 0) AND procesado=if(bultos IS NULL, 0, bultos)+if(bultose IS NULL, 0, bultose) #AND if(porcen = 100, if(DATE(fcamion) > 0, DATE(fcamion) >= CURDATE(), CURDATE()), porcen <> 100) 
		ORDER BY camion DESC
		';

		$mSQL3  = '
		SELECT bultose, numero, fecha, chofer, vehiculo, observa, procesado,interno, camion, if (bultos IS NULL,0,bultos)bultos,
		((if (bultos IS NULL,0,bultos)+bultose)-camion) faltan,
		round(camion*100/((if (bultos IS NULL,0,bultos))+bultose),2) porcen, fcamion
		FROM 
		(
			SELECT a.id numero, a.fecha, a.chofer, a.vehiculo, b.descrip observa,a.interno, 
				(SELECT COUNT(*) FROM repatrans WHERE repatrans.reparto = a.id) procesado,
				(SELECT COUNT(*) FROM repatrans WHERE repatrans.reparto = a.id AND usuario2 IS NOT NULL) camion,
				COALESCE((SELECT MAX(camion) FROM repatrans WHERE repatrans.reparto = a.id AND usuario2 IS NOT NULL),0) fcamion,
				(SELECT sum(COALESCE(sfacrep.bultos,0)*(sfacrep.numero=sfacrep.maestra)) FROM sfacrep WHERE sfacrep.reparto=a.id) bultos,
				(SELECT IF(encom.cant IS NULL,0,sum(encom.cant)) FROM encom WHERE encom.reparto=a.id) bultose
			FROM reparto a
			JOIN sclirut b on a.ruta=b.ruta
			WHERE a.tipo = "C" and a.interno="03"
		) aa
		HAVING (if(bultos IS NULL, 0, bultos) OR if(bultose IS NULL, 0, bultose) > 0) AND procesado=if(bultos IS NULL, 0, bultos)+if(bultose IS NULL, 0, bultose) #AND if(porcen = 100, if(DATE(fcamion) > 0, DATE(fcamion) >= CURDATE(), CURDATE()), porcen <> 100) 
		ORDER BY camion DESC';

		$pendiente = '';
		$query = $this->db->query($mSQL);
		$pendiente .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
		$pendiente .= '
		<tr style="background:#2C456E;color:white;">
			<th>Ruta</th>
			<th>Numero</th>
			<th>Fecha</th>
			<th>Chofer</th>
			<th>Carro</th>
			<th>Bultos</th>
			<th>Encom</th>
			<th>Proc.</th>
			<th>Faltan</th>
			<th>%</th>
		</tr>';

		$estilo = '';
			
		$totalbultos3     = 0;
		$totalprocesados3 = 0;
		$totalfaltan3     = 0;
		$totalporcen3     = 0;
		$totalfactproc3   = 0;
		$totalencom       = 0;

		foreach ($query->result() as $row){
			$estilo = '';
			$estilo = '';// style="color:#FFFFFF;"';
			if ( $row->porcen > 0.00 AND $row->porcen < 100.00) 
			$estilo = 'style="color:black;background:#C0C0C0;"';
			elseif ( $row->porcen == 100.00 ) 
			$estilo = 'style="color:#157D13;background:#A4F4A2;"'		
			;
		
			$totalbultos3     = 0;
			$totalprocesados3 = 0;
			$totalfaltan3     = 0;
			$totalporcen3     = 0;
			$totalfactproc3   = 0;
			$totalencom       = 0;
		
			$pendiente .= '
			<tr '.$estilo.'>
				<td>'.$row->observa.'</td>
				<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
				<td>'.dbdate_to_human($row->fecha).'</td>
				<td>'.$row->chofer.'</td>
				<td>'.$row->vehiculo.'</td>
				<td style="text-align:center;">'.nformat($row->bultos,0).'</td>
				<td style="text-align:center;">'.nformat($row->bultose,0).'</td>
				<td style="text-align:center;">'.nformat($row->camion,0).'</td>
				<td style="text-align:center;">'.nformat($row->faltan,0).'</td>
				<td style="text-align:center;"><b>'.nformat($row->porcen).'</b></td>
			</tr>';
			
			//TOTALES
			$totalencom       += $row->bultose;
			$totalbultos3     += $row->bultos;
			$totalprocesados3 += $row->camion;
			$totalfaltan3     += $row->faltan;
			
			if($totalbultos3==0 && $totalencom==0)
				$totalporcen3=0;
			elseif($totalbultos3==0 && $totalencom<>0)
				$totalporcen3=($totalprocesados3*100)/($totalencom);
			elseif($totalbultos3<>0 && $totalencom==0)
			    $totalporcen3=($totalprocesados3*100)/($totalbultos3);
			elseif($totalbultos3<>0 && $totalencom<>0)
				$totalporcen3=($totalprocesados3*100)/($totalbultos3+$totalencom);
		}
							
		$pendiente   .= '
			<tr '.$estilo.'>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td style="text-align:center"><b>TOTAL:</b></td>
				<td style="text-align:center;">'.nformat($totalbultos3,2).'</td>
				<td style="text-align:center;">'.nformat($totalencom).'</td>
				<td style="text-align:center;">'.nformat($totalprocesados3,2).'</td>
				<td style="text-align:center;">'.nformat($totalfaltan3,2).'</td>
				<td style="text-align:center;">'.nformat($totalporcen3,2).'</td>
			</tr>
		</table>';
	
		$pendiente2 = '';
		$query = $this->db->query($mSQL2);

		$pendiente2 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
		$pendiente2 .= '
		<tr style="background:#2C456E;color:white;">
			<th>Ruta</th>
			<th>Numero</th>
			<th>Fecha</th>
			<th>Chofer</th>
			<th>Carro</th>
			<th>Bultos</th>
			<th>Encom</th>
			<th>Proc.</th>
			<th>Faltan</th>
			<th>%</th>
		</tr>';

		$totalbultos3     = 0;
		$totalprocesados3 = 0;
		$totalfaltan3     = 0;
		$totalporcen3     = 0;
		$totalfactproc3   = 0;
		$totalencom       = 0;

		foreach ($query->result() as $row){
			$estilo = '';
			$estilo = '';// style="color:#FFFFFF;"';
		
			if ($row->porcen > 0.00 AND $row->porcen < 100.00) 
				$estilo = 'style="color:black;background:#C0C0C0;"';
			elseif ( $row->porcen == 100.00 ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';
		
			$pendiente2 .= '
			<tr '.$estilo.'>
				<td>'.$row->observa.'</td>
				<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
				<td>'.dbdate_to_human($row->fecha).'</td>
				<td>'.$row->chofer.'</td>
				<td>'.$row->vehiculo.'</td>
				<td style="text-align:center;">'.nformat($row->bultos,0).'</td>
				<td style="text-align:center;">'.nformat($row->bultose,0).'</td>
				<td style="text-align:center;">'.nformat($row->camion,0).'</td>
				<td style="text-align:center;">'.nformat($row->faltan,0).'</td>
				<td style="text-align:center;"><b>'.nformat($row->porcen).'</b></td>
			</tr>';
			
			//TOTALES
			$totalencom       += $row->bultose;
			$totalbultos3     += $row->bultos;
			$totalprocesados3 += $row->camion;
			$totalfaltan3     += $row->faltan;
			
			if($totalbultos3==0 && $totalencom==0)
				$totalporcen3=0;
			elseif($totalbultos3==0 && $totalencom<>0)
				$totalporcen3=($totalprocesados3*100)/($totalencom);
			elseif($totalbultos3<>0 && $totalencom==0)
				$totalporcen3=($totalprocesados3*100)/($totalbultos3);
			elseif($totalbultos3<>0 && $totalencom<>0)
				$totalporcen3=($totalprocesados3*100)/($totalbultos3+$totalencom);
		}
				
		$pendiente2   .= '
			<tr '.$estilo.'>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td style="text-align:center"><b>TOTAL:</b></td>
				<td style="text-align:center;">'.nformat($totalbultos3,2).'</td>
				<td style="text-align:center;">'.nformat($totalencom).'</td>
				<td style="text-align:center;">'.nformat($totalprocesados3,2).'</td>
				<td style="text-align:center;">'.nformat($totalfaltan3,2).'</td>
				<td style="text-align:center;">'.nformat($totalporcen3,2).'</td>
			</tr>
		</table>';

		$pendiente3 = '';

		$query = $this->db->query($mSQL3);
		$pendiente3 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
		$pendiente3 .= '
		<tr style="background:#2C456E;color:white;">
			<th>Ruta</th>
			<th>Numero</th>
			<th>Fecha</th>
			<th>Chofer</th>
			<th>Carro</th>
			<th>Bultos</th>
			<th>Encom</th>
			<th>Proc.</th>
			<th>Faltan</th>
			<th>%</th>
		</tr>';

		$totalbultos3     = 0;
		$totalprocesados3 = 0;
		$totalfaltan3     = 0;
		$totalporcen3     = 0;
		$totalfactproc3   = 0;
		$totalencom       = 0;
	
		foreach ($query->result() as $row){
			$estilo = '';
			$estilo = '';// style="color:#FFFFFF;"';
			if ($row->porcen > 0.00 AND $row->porcen < 100.00) 
				$estilo = 'style="color:black;background:#C0C0C0;"';
			elseif ( $row->porcen == 100.00 ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';

			$pendiente3 .= '
			<tr '.$estilo.'>
				<td>'.$row->observa.'</td>
				<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
				<td>'.dbdate_to_human($row->fecha).'</td>
				<td>'.$row->chofer.'</td>
				<td>'.$row->vehiculo.'</td>
				<td style="text-align:center;">'.nformat($row->bultos,0).'</td>
				<td style="text-align:center;">'.nformat($row->bultose,0).'</td>
				<td style="text-align:center;">'.nformat($row->camion,0).'</td>
				<td style="text-align:center;">'.nformat($row->faltan,0).'</td>
				<td style="text-align:center;"><b>'.nformat($row->porcen).'</b></td>
			</tr>';
			
			//TOTALES
			$totalencom       += $row->bultose;
			$totalbultos3     += $row->bultos;
			$totalprocesados3 += $row->camion;
			$totalfaltan3     += $row->faltan;

			if($totalbultos3==0 && $totalencom==0)
				$totalporcen3=0;
			elseif($totalbultos3==0 && $totalencom<>0)
				$totalporcen3=($totalprocesados3*100)/($totalencom);
			elseif($totalbultos3<>0 && $totalencom==0)
				$totalporcen3=($totalprocesados3*100)/($totalbultos3);
			elseif($totalbultos3<>0 && $totalencom<>0)
				$totalporcen3=($totalprocesados3*100)/($totalbultos3+$totalencom);
		}
					
		$pendiente3   .= '
			<tr '.$estilo.'>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td style="text-align:center"><b>TOTAL:</b></td>
				<td style="text-align:center;">'.nformat($totalbultos3,2).'</td>
				<td style="text-align:center;">'.nformat($totalencom).'</td>
				<td style="text-align:center;">'.nformat($totalprocesados3,2).'</td>
				<td style="text-align:center;">'.nformat($totalfaltan3,2).'</td>
				<td style="text-align:center;">'.nformat($totalporcen3,2).'</td>
			</tr>
		</table>';
		
		$script="\n".'<script>
		$(document).ready(function() {
			$("#numero").attr("value", "");
			$("#numero").focus();'."\n";
		if ( $mensaje == 'Registro actualizado' )
			$script.='new Audio("'.site_url('/images/sonidos').'/RegistroInsertado.mp3").play();';
		elseif ($mensaje == 'Bultos completos para esta factura')
			$script.='new Audio("'.site_url('/images/sonidos').'/BultosCompletos.mp3").play();';
		elseif ($mensaje == 'Ese bulto no esta en ningun REPARTO')
			$script.='new Audio("'.site_url('/images/sonidos').'/BultoSinReparto.mp3").play();';
		elseif ($mensaje == 'Bulto ya registrado')
			$script.='new Audio("'.site_url('/images/sonidos').'/BultoYaRegistrado.mp3").play();';
		elseif ($mensaje == 'Error de lectura')
			$script.='new Audio("'.site_url('/images/sonidos').'/ErrorDeLectura.mp3").play();';
		
		$script.='
		});
		function dbuscar(){
			$("form").submit();
		}
		
		function consulta(numero){
			window.open("'.site_url('reportes/ver/BULTOSFTR').'/"+numero);
		}';

		$script.="\n".'</script>';

		$data['title']   = '<b style="font-size:16pt;">Revisión de repartos internos(Carga) </b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		$data['content'] = '<table style="width:100%;">
								<tr>
									<td style="background:#BFD9E1;" valign="top">'.$contenido.'</td>
									<td style="background:#BFD9E1;font-size:18pt;color:red;margin:0px;text-align:center" valign="top"><b>'.$mensaje.'</b></td>
									<td style="background:#BFD9E1;text-align:center" valign="top"></td>
								</tr>
								<tr>
								<td style="font-size:10pt;background:#1C819F;color:white;text-align:center" valign="top"><b>Repartos internos por rechequear(Oriente)</b></td>
								<td style="font-size:10pt;background:#92BF20;color:white;text-align:center" valign="top";><b>Repartos internos por rechequear(Centro)</b></td>
								<td style="font-size:10pt;background:#1F377E;color:white;text-align:center" valign="top";><b>Repartos internos por rechequear(Mérida)</b></td>
								</tr>
								<tr>
									<td style="background:#F3E8B1;" valign="top">'.$pendiente3.'</td>
									<td style="background:#F3E8B1;" valign="top">'.$pendiente2.'</td>
									<td style="background:#F3E8B1;" valign="top">'.$pendiente.'</td>
								</tr>
							</table>';


		$data['head']    = script('jquery.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= styledi('estilos.css');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= $script;
		$this->load->view('view_ventanas', $data);

	}

	//******************************************************************
	//
	function detabulto(){
		$pedido = $this->input->post('pedido');
		
	}

	//******************************************************************
	// Rechequeo para documentos
	//
	function cargadoc(){
		$this->datasis->modulo_nombre( 'REPALIADO', $ventana=0 );
		$this->rapyd->load('dataform','datatable');
		$documento  = $this->input->post('fnumero');
		$mensaje = '';

		if ( strlen($documento) < 11){
			$documento = '';
			$mensaje = 'Error de lectura';
		} elseif ( strlen($documento) > 12){
			$documento = '';
			$mensaje = 'Error de lectura';
		}	else {
			$documento = $documento;
		}
		$fdocumento = array(
			'name'      => 'fnumero',
			'id'        => 'fnumero',
			'value'     => '',
			'size'      => '12',
			'placeholder'=>'Documento',
		);

		$out  = '<table style="border-collapse:collapse;padding:0px;"><tr><td align="right">'.form_open('ventas/repaliado/cargadoc');
		$out .= 'Etiqueta:  </td><td>'.form_input($fdocumento).'</td>';
		$out .= '<td>'.form_submit('btnsubmit','Enviar').'</td></table>'.form_close();

		$out .= '<div id="detalle" name="detalle"></div>';

		$contenido = $out;

		$mSalida = '';
		if(!empty($documento)){
			// Busca la etiqueta
			$dbdocumento = $this->db->escape($documento);
			$hay = $this->datasis->dameval('SELECT count(*) FROM repadoc a WHERE CONCAT(sucur,tipo_doc,documento)='.$dbdocumento.' AND usuario2 IS NOT NULL');
			if ($hay >= 1){
				$mensaje = 'Documento ya Cargado';
			} else {
				$hay = $this->datasis->dameval('SELECT count(*) FROM repadoc a WHERE CONCAT(sucur,tipo_doc,documento)='.$dbdocumento);
				if( $hay == 0 ){
					$mensaje = 'Documento no rechequeado';
				}else{
					$repadoc = $this->datasis->damereg('SELECT * FROM repadoc a WHERE CONCAT(sucur,tipo_doc,documento)='.$dbdocumento);
					// Revisa si esta al 100% el reparto
					$mSQL = '
					SELECT   
					(SELECT COUNT(*) FROM repadoc WHERE repadoc.reparto = a.id) 
					FROM reparto   a
					WHERE a.tipo="P" AND id ='.$repadoc['reparto'];
					$completo = $this->datasis->dameval($mSQL);
					// Guarda
					$data = array(
						'camion'   => date('Y-m-d H:i:s'),
						'usuario2' => $this->session->userdata('usuario')
					);
					$this->db->where('id',$repadoc['id']);
					$this->db->update('repadoc',$data);
					$mensaje = 'Registro actualizado';
				}
			}
		}

		$mSQL = 'SELECT a.fecha, a.documento,a.reparto FROM repadoc a WHERE camion <> "0000-00-00 00:00:00"  ORDER BY a.camion DESC LIMIT 20';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$mSalida .= '<table style="font-size:10pt;border-collapse:collapse;padding:0px;width:100%">';
			$mSalida .= '
			<tr style="background:#000000;color:#FFFFFF;">
				<th>Fecha</th>
				<th>Reparto</th>
				<th>Documento</th>
			</tr>';
			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				$mSalida .= '
				<tr '.$estilo.'>
					<td>'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.$row->reparto.'</td>
					<td style="text-align:right;">'.$row->documento.'</td>
				</tr>';
			}
			$mSalida   .= '</table>';
		}

		$mSQL  = '
		SELECT CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas, fecha, chofer, vehiculo, observa, procesado, documentos, documentos-procesado faltan, round(procesado*100/documentos,2) porcen,docproc
		FROM (
			SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
			(SELECT COUNT(documento)  FROM repabulto WHERE repabulto.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
			(SELECT COUNT(*)    FROM repadoc WHERE repadoc.reparto = a.id and repadoc.usuario2 IS NOT NULL) procesado,
			(SELECT COUNT(*)  FROM sfacrep WHERE reparto = a.id) documentos
			FROM reparto a
			JOIN sclirut b ON a.ruta=b.ruta
			WHERE a.tipo = "P" and a.sucursal="01"
		) aa
		HAVING documentos > 0
		ORDER BY procesado DESC
		';


		$mSQL2  = '
		SELECT CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas, fecha, chofer, vehiculo, observa, procesado, documentos, documentos-procesado faltan, round(procesado*100/documentos,2) porcen,docproc
		FROM (
			SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
			(SELECT COUNT(documento)  FROM repabulto WHERE repabulto.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
			(SELECT COUNT(*)    FROM repadoc WHERE repadoc.reparto = a.id and repadoc.usuario2 IS NOT NULL) procesado,
			(SELECT COUNT(*)  FROM sfacrep WHERE reparto = a.id) documentos
			FROM reparto a
			JOIN sclirut b ON a.ruta=b.ruta
			WHERE a.tipo = "P" and a.sucursal="02"
		) aa
		HAVING documentos > 0
		ORDER BY procesado DESC';

		$mSQL3  = '
		SELECT CONCAT_WS(" ",ruta,descrip) ruta,numero,facturas, fecha, chofer, vehiculo, observa, procesado, documentos, documentos-procesado faltan, round(procesado*100/documentos,2) porcen,docproc
		FROM (
			SELECT a.facturas,b.descrip,a.ruta,a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
			(SELECT COUNT(documento)  FROM repabulto WHERE repabulto.reparto = a.id and (documento IS NOT NULL and documento<>"")) docproc,
			(SELECT COUNT(*)    FROM repadoc WHERE repadoc.reparto = a.id and repadoc.usuario2 IS NOT NULL) procesado,
			(SELECT COUNT(*)  FROM sfacrep WHERE reparto = a.id) documentos
			FROM reparto a
			JOIN sclirut b ON a.ruta=b.ruta
			WHERE a.tipo = "P" and a.sucursal="03"
		) aa
		HAVING documentos > 0
		ORDER BY procesado DESC
		';


		$pendiente = '';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$pendiente .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente .= '
			<tr style="background:#2C456E;color:white;">
				<th>Reparto</th>
				<th>Ruta</th>
				<th>Carro</th>
				<th>Fecha</th>
				<th>Documentos</th>
				<th>%</th>
			</tr>';

		
			$totalfacturas   = 0;
			$totaldocumentos = 0;
			$totalprocesados = 0;
			$totalfaltan     = 0;
			$totalporcen     = 0;
			$totalfactproc   = 0;

			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->porcen > 0.00 AND $row->porcen < 100.00) 
					$estilo = 'style="color:black;background:#C0C0C0;"';
				elseif ( $row->porcen == 100.00 ) 
					$estilo = 'style="color:#157D13;background:#A4F4A2;"';

				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->documentos,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totaldocumentos += $row->documentos;
				$totalprocesados += $row->procesado;
				$totalfaltan     += $row->faltan;
				$totalfacturas   += $row->facturas;
				$totalfactproc   += $row->docproc;
				if($totaldocumentos==0){
					$totalporcen=0;
				}else{
					$totalporcen=($totalprocesados*100)/$totaldocumentos;
				}
			}
			$pendiente   .= '
			<tr '.$estilo.'>
			<td></td>
			<td></td>
			<td></td>
			<td style="text-align:center"><b>TOTAL:</b></td>
			<td style="text-align:center;">'.nformat($totalprocesados,0).'/'.nformat($totaldocumentos,0).'</td>
			<td style="text-align:center;">'.nformat($totalporcen,2).'</td>
			</tr>		
			</table>';
		}

		$pendiente2 = '';
		$query = $this->db->query($mSQL2);
		if($query->num_rows()>0){
			$pendiente2 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente2 .= '
			<tr style="background:#2C456E;color:white;">
				<th>Reparto</th>
				<th>Ruta</th>
				<th>Carro</th>
				<th>Fecha</th>
				<th>Documentos</th>
				<th>%</th>
			</tr>';
		
			$totalfacturas   = 0;
			$totaldocumentos = 0;
			$totalprocesados = 0;
			$totalfaltan     = 0;
			$totalporcen     = 0;
			$totalfactproc   = 0;
		
			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->porcen > 0.00 AND $row->porcen < 100.00) 
					$estilo = 'style="color:black;background:#C0C0C0;"';
				elseif ( $row->porcen == 100.00 ) 
					$estilo = 'style="color:#157D13;background:#A4F4A2;"';
		
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente2 .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->documentos,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totaldocumentos += $row->documentos;
				$totalprocesados += $row->procesado;
				$totalfaltan     += $row->faltan;
				$totalfacturas   += $row->facturas;
				$totalfactproc   += $row->docproc;
				if($totaldocumentos==0){
					$totalporcen=0;
				}else{
					$totalporcen=($totalprocesados*100)/$totaldocumentos;
				}
			}
			
			$pendiente2   .= '
			<tr '.$estilo.'>
			<td></td>
			<td></td>
			<td></td>
			<td style="text-align:center"><b>TOTAL:</b></td>
			<td style="text-align:center;">'.nformat($totalprocesados,0).'/'.nformat($totaldocumentos,0).'</td>
			<td style="text-align:center;">'.nformat($totalporcen,2).'</td>
			</tr>
			</table>';
		}
		
		/************ */
		$pendiente3 = '';
		$query      = $this->db->query($mSQL3);
		if($query->num_rows()>0){
			$pendiente3 .= '<table style="font-size:8pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente3 .= '
			<tr style="background:#2C456E;color:white;">
				<th>Reparto</th>
				<th>Ruta</th>
				<th>Carro</th>
				<th>Fecha</th>
				<th>Documentos</th>
				<th>%</th>
			</tr>';
			
			$totalfacturas   = 0;
			$totaldocumentos = 0;
			$totalprocesados = 0;
			$totalfaltan     = 0;
			$totalporcen     = 0;
			$totalfactproc   = 0;
		
			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->porcen > 0.00 AND $row->porcen < 100.00) 
					$estilo = 'style="color:black;background:#C0C0C0;"';
				elseif ( $row->porcen == 100.00 ) 
					$estilo = 'style="color:#157D13;background:#A4F4A2;"';
					
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente3 .= '
				<tr '.$estilo.'>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td style="text-align:left">'.$row->ruta.'</td>
					<td style="text-align:left">'.$row->vehiculo.'</td>
					<td style="text-align:center">'.dbdate_to_human($row->fecha).'</td>
					<td style="text-align:center;">'.nformat($row->procesado,0).'/'.nformat($row->documentos,0).'</td>
					<td style="text-align:center;">'.nformat($row->porcen).'</td>
				</tr>';
				//TOTALES
				$totaldocumentos += $row->documentos;
				$totalprocesados += $row->procesado;
				$totalfaltan     += $row->faltan;
				$totalfacturas   += $row->facturas;
				$totalfactproc   += $row->docproc;
				if($totaldocumentos==0){
					$totalporcen=0;
				}else{
					$totalporcen=($totalprocesados*100)/$totaldocumentos;
				}
			}
			$pendiente3   .= '
				<tr '.$estilo.'>
					<td></td>
					<td></td>
					<td></td>
					<td style="text-align:center"><b>TOTAL:</b></td>
					<td style="text-align:center;">'.nformat($totalprocesados,0).'/'.nformat($totaldocumentos,0).'</td>
					<td style="text-align:center;">'.nformat($totalporcen,2).'</td>
				</tr>
			</table>';
		}
	
		$script="\n".'<script>
		$(document).ready(function() {
			$("#fnumero").attr("value", "");
			$("#fnumero").focus();'."\n";
		if ( $mensaje == 'Registro actualizado' )
			$script.='new Audio("'.site_url('/images/sonidos').'/RegistroInsertado.mp3").play();';
		elseif ($mensaje == 'Bultos completos para esta factura')
			$script.='new Audio("'.site_url('/images/sonidos').'/BultosCompletos.mp3").play();';
		elseif ($mensaje == 'Documento no rechequeado')
			$script.='new Audio("'.site_url('/images/sonidos').'/sinreparto.mp3").play();';
		elseif ($mensaje == 'Documento ya Cargado')
			$script.='new Audio("'.site_url('/images/sonidos').'/yaregistrado.mp3").play();';
		elseif ($mensaje == 'Error de lectura')
			$script.='new Audio("'.site_url('/images/sonidos').'/ErrorDeLectura.mp3").play();';

		$script.='
		});
		function dbuscar(){
			$("form").submit();
		}
		
		function consulta(numero){
			window.open("'.site_url('reportes/ver/DOCFAR2').'/"+numero);
		}';

		$script.="\n".'</script>';

		$data['title']   = '<b style="font-size:16pt;">Revision de Documentos para Carga</b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		$data['content'] = '<table style="width:100%;">
								<tr>
								<td style="background:#BFD9E1;" valign="top">'.$contenido.'</td>
								<td style="background:#BFD9E1;font-size:18pt;color:red;margin:0px;text-align:center" valign="top"><b>'.$mensaje.'</b></td>
								<td style="background:#BFD9E1;text-align:center" valign="top"></td>
								</tr>
								<tr>
									<td style="font-size:10pt;background:#1C819F;color:white;text-align:center" valign="top";><b>Oriente</b></td>
									<td style="font-size:10pt;background:#92BF20;color:white;text-align:center" valign="top"><b>Centro</b></td>
									<td style="font-size:10pt;background:#1F377E;color:white;text-align:center" valign="top";><b>Mérida</b></td>
								</tr>
								<tr>
									<td style="background:#F3E8B1;" valign="top">'.$pendiente3.'</td>
									<td style="background:#F3E8B1;" valign="top">'.$pendiente2.'</td>
									<td style="background:#F3E8B1;" valign="top">'.$pendiente.'</td>
								</tr>
							</table>';
		$data['head']    = script('jquery.js');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= styledi('estilos.css');
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= $script;
		$this->load->view('view_ventanas', $data);

	}

	//******************************************************************
	// Envio de fechas de repartos entregados parcialmente
	//
	function enviafechas(){
		$id     = intval($this->input->post('mid'));
		$sucu 	= $this->datasis->dameval("SELECT sucursal FROM reparto WHERE id=${id}");
		if($sucu=='01'){//Reporto a merida
			//Actualizo sfac en datasis con la fecha de entrega siempre y cuando en DROCERCA no hayan puesto fecha
			$this->db->query("UPDATE datasis.sfac a
			JOIN sfacrep b ON a.transac=b.transac AND a.numero=b.numero  
			SET a.entregado=b.entregado 
			WHERE b.reparto=${id}  AND (a.entregado IS NULL) AND (b.entregado IS NOT NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')");
			$affected=$this->db->affected_rows();
			$rt['msj']='Notificada la fecha de entrega de '.$affected.' facturas';

			//Actualizo smov en datasis con la fecha de entrega
			$cfven='N';
			//$sfacrepfentre=$this->datasis->traevalor('sfacrepFENTRE','Cambiar la fecha de vencimiento segun la fecha de entrega (s/N)');
			$sfacrepfentre='S';
			if($sfacrepfentre== 'S'){
				$mSQL = "UPDATE datasis.smov a
				JOIN sfacrep b ON a.transac = b.transac AND a.numero = b.numero AND b.tipo_doc = IF(a.tipo_doc='FC','F',a.tipo_doc)
				SET a.vence = DATE_FORMAT(COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence, b.fecha) DAY),b.vence),'%Y-%m-%d')
				WHERE a.monto<>a.abonos AND b.entregado IS NOT NULL AND b.reparto=${id}";
				$this->db->query($mSQL);
				$affec = $this->db->affected_rows();
				if($affec>0) $cfven='S';
			}
			logusu('reparto',"Reparto ${id} enviado parcialmente, facturas: ${affected}");
			$this->mailnoti($id);
			echo json_encode($rt);
	
	
		}elseif($sucu =='02'){
			$this->caracas = $this->load->database('caracas',TRUE);

			$ss="SELECT * from  sfacrep b  
			WHERE b.reparto=${id} AND (b.entregado IS NOT NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')";
		
			$actualizamos = $this->db->query($ss);
			foreach ( $actualizamos->result() as $row){
				IF ($row->tipo_doc=="FC"){
					$tipo_doc="F";
				}else{
					$tipo_doc=$row->tipo_doc;
				}
				$numero=$row->numero;
				$transac=$row->transac;
				$data3 = array(
					'entregado'  	=> $row->entregado
				);
				$this->caracas->where('tipo_doc', $tipo_doc);
				$this->caracas->where('numero', $numero);
				$this->caracas->where('transac', $transac);
				$this->caracas->where('entregado', NULL);
				$this->caracas->update('sfac', $data3);
				$affected=$this->caracas->affected_rows();
			}



			$qq="SELECT b.*, 
			DATE_FORMAT(COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence, b.fecha) DAY),b.vence),'%Y-%m-%d')vencemov 
			from  sfacrep b  
			WHERE b.reparto=${id} AND (b.entregado IS NOT NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')";
			$actualizamos2 = $this->db->query($qq);
			IF($actualizamos2->num_rows()>0){	
				foreach ( $actualizamos2->result() as $row){
					IF ($row->tipo_doc=="F"){
						$tipo_doc="FC";
					}else{
						$tipo_doc=$row->tipo_doc;
					}
					$numero=$row->numero;
					$transac=$row->transac;
					$data4 = array(
						'vence'  	=> $row->vencemov
					);
					$this->caracas->where('tipo_doc', $tipo_doc);
					$this->caracas->where('numero', $numero);
					$this->caracas->where('transac', $transac);
					$this->caracas->update('smov', $data4);
				}
			}
			logusu('reparto',"Reparto ${id} enviado parcialmente");
			$rt['msj']='Notificada la fecha de entrega de las facturas en el reparto';
			$this->mailnoti($id);
			echo json_encode($rt);
			

		}elseif($sucu =='03'){
			$this->oriente = $this->load->database('oriente',TRUE);

			$ss="SELECT * from  sfacrep b  
			WHERE b.reparto=${id} AND (b.entregado IS NOT NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')";

		
			$actualizamos = $this->db->query($ss);
			foreach ( $actualizamos->result() as $row){
				IF ($row->tipo_doc=="FC"){
					$tipo_doc="F";
				}else{
					$tipo_doc=$row->tipo_doc;
				}
				$numero=$row->numero;
				$transac=$row->transac;
				$data3 = array(
					'entregado'  	=> $row->entregado
				);
				$this->oriente->where('tipo_doc', $tipo_doc);
				$this->oriente->where('numero', $numero);
				$this->oriente->where('transac', $transac);
				$this->oriente->where('entregado', NULL);
				$this->oriente->update('sfac', $data3);
			}



			$qq="SELECT b.*, 
			DATE_FORMAT(COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence, b.fecha) DAY),b.vence),'%Y-%m-%d')vencemov 
			from  sfacrep b  
			WHERE b.reparto=${id} AND (b.entregado IS NOT NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')";
			$actualizamos2 = $this->db->query($qq);
			IF($actualizamos2->num_rows()>0){	
				foreach ( $actualizamos2->result() as $row){
					IF ($row->tipo_doc=="F"){
						$tipo_doc="FC";
					}else{
						$tipo_doc=$row->tipo_doc;
					}
					$numero=$row->numero;
					$transac=$row->transac;
					$data4 = array(
						'vence'  	=> $row->vencemov
					);
					$this->oriente->where('tipo_doc', $tipo_doc);
					$this->oriente->where('numero', $numero);
					$this->oriente->where('transac', $transac);
					$this->oriente->update('smov', $data4);
				}
			}
			logusu('reparto',"Reparto ${id} enviado parcialmente");
			$rt['msj']='Notificada la fecha de entrega de las facturas en el reparto';
			$this->mailnoti($id);
			echo json_encode($rt);

		}
	}

	//******************************************************************
	// Envio de fechas de repartos entregados parcialmente
	//
	function enviafechas2(){	
		$datos     = $this->db->query("SELECT id, sucursal as sucu FROM reparto a WHERE a.tipo IN ('F','E') AND a.fecha >= ADDDATE(CURDATE(), INTERVAL -7 DAY)");
		
		if($datos->num_rows() > 0){
			foreach($datos->result_array() as $row2){
				$id = $row2['id'];
				if($row2['sucu']=='01'){//Reporto a merida
					//Actualizo sfac en datasis con la fecha de entrega siempre y cuando en DROCERCA no hayan puesto fecha
					$this->db->query("UPDATE datasis.sfac a
					JOIN sfacrep b ON a.transac=b.transac AND a.numero=b.numero  
					SET a.entregado=b.entregado 
					WHERE b.reparto=${id}  AND (a.entregado IS NULL) AND (b.entregado IS NOT NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')");
					$affected=$this->db->affected_rows();
					$rt['msj']='Notificada la fecha de entrega de '.$affected.' facturas';
		
					//Actualizo smov en datasis con la fecha de entrega
					$cfven='N';
					//$sfacrepfentre=$this->datasis->traevalor('sfacrepFENTRE','Cambiar la fecha de vencimiento segun la fecha de entrega (s/N)');
					$sfacrepfentre='S'; 
					if($sfacrepfentre== 'S'){
						$mSQL = "UPDATE datasis.smov a
						JOIN sfacrep b ON a.transac = b.transac AND a.numero = b.numero AND b.tipo_doc = IF(a.tipo_doc='FC','F',a.tipo_doc)
						SET a.vence = DATE_FORMAT(COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence, b.fecha) DAY),b.vence),'%Y-%m-%d')
						WHERE a.monto<>a.abonos AND b.entregado IS NOT NULL AND b.reparto=${id}";
						$this->db->query($mSQL);
						$affec = $this->db->affected_rows();
						if($affec>0) $cfven='S';
					}
					logusu('reparto',"Reparto ${id} enviado parcialmente, facturas: ${affected}");
					$this->mailnoti($id);
					echo json_encode($rt);
			
			
				}elseif($row2['sucu'] =='02'){
					$this->caracas = $this->load->database('caracas',TRUE);
		
					$ss="SELECT * from  sfacrep b  
					WHERE b.reparto=${id} AND (b.entregado IS NOT NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')";
				 
					$actualizamos = $this->db->query($ss);
					foreach ( $actualizamos->result() as $row){
						IF ($row->tipo_doc=="FC"){
							$tipo_doc="F";
						}else{
							$tipo_doc=$row->tipo_doc;
						}
						$numero=$row->numero;
						$transac=$row->transac;
						$data3 = array(
							'entregado'  	=> $row->entregado
						);
						$this->caracas->where('tipo_doc', $tipo_doc);
						$this->caracas->where('numero', $numero);
						$this->caracas->where('transac', $transac);
						$this->caracas->where('entregado', NULL);
						$this->caracas->update('sfac', $data3);
						$affected=$this->caracas->affected_rows();
					}
		
		
		
					$qq="SELECT b.*, 
					DATE_FORMAT(COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence, b.fecha) DAY),b.vence),'%Y-%m-%d')vencemov 
					from  sfacrep b  
					WHERE b.reparto=${id} AND (b.entregado IS NOT NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')";
					$actualizamos2 = $this->db->query($qq);
					IF($actualizamos2->num_rows()>0){	
						foreach ( $actualizamos2->result() as $row){
							IF ($row->tipo_doc=="F"){
								$tipo_doc="FC";
							}else{
								$tipo_doc=$row->tipo_doc;
							}
							$numero=$row->numero;
							$transac=$row->transac;
							$data4 = array(
								'vence'  	=> $row->vencemov
							);
							$this->caracas->where('tipo_doc', $tipo_doc);
							$this->caracas->where('numero', $numero);
							$this->caracas->where('transac', $transac);
							$this->caracas->update('smov', $data4);
						}
					}
					logusu('reparto',"Reparto ${id} enviado parcialmente");
					$rt['msj']='Notificada la fecha de entrega de las facturas en el reparto';
					$this->mailnoti($id);
					echo json_encode($rt);
					
		
				}elseif($row2['sucu'] =='03'){
					$this->oriente = $this->load->database('oriente',TRUE);
		
					$ss="SELECT * from  sfacrep b  
					WHERE b.reparto=${id} AND (b.entregado IS NOT NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')";
		
				
					$actualizamos = $this->db->query($ss);
					foreach ( $actualizamos->result() as $row){
						IF ($row->tipo_doc=="FC"){
							$tipo_doc="F";
						}else{
							$tipo_doc=$row->tipo_doc;
						}
						$numero=$row->numero;
						$transac=$row->transac;
						$data3 = array(
							'entregado'  	=> $row->entregado
						);
						$this->oriente->where('tipo_doc', $tipo_doc);
						$this->oriente->where('numero', $numero);
						$this->oriente->where('transac', $transac);
						$this->oriente->where('entregado', NULL);
						$this->oriente->update('sfac', $data3);
					}
		
		
		
					$qq="SELECT b.*, 
					DATE_FORMAT(COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence, b.fecha) DAY),b.vence),'%Y-%m-%d')vencemov 
					from  sfacrep b  
					WHERE b.reparto=${id} AND (b.entregado IS NOT NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')";
					$actualizamos2 = $this->db->query($qq);
					IF($actualizamos2->num_rows()>0){	
						foreach ( $actualizamos2->result() as $row){
							IF ($row->tipo_doc=="F"){
								$tipo_doc="FC";
							}else{
								$tipo_doc=$row->tipo_doc;
							}
							$numero=$row->numero;
							$transac=$row->transac;
							$data4 = array(
								'vence'  	=> $row->vencemov
							);
							$this->oriente->where('tipo_doc', $tipo_doc);
							$this->oriente->where('numero', $numero);
							$this->oriente->where('transac', $transac);
							$this->oriente->update('smov', $data4);
						}
					}
					logusu('reparto',"Reparto ${id} enviado parcialmente");
					$rt['msj']='Notificada la fecha de entrega de las facturas en el reparto';
					$this->mailnoti($id);
					echo json_encode($rt);
		
				}	
			}
		}

	}


	
	//******************************************************************
	// Cambia Tipo de Reparto
	//
	function cambiatipo(){
		$id     = intval($this->input->post('mid'));
		$ifecha = $this->input->post('fecha');
		$fecha  = human_to_dbdate($ifecha);
		$hoy    = intval(date('Ymd'));
		$fc     = intval(str_replace('-','',$fecha));
		$tipo   = strtoupper(trim($this->datasis->dameval("SELECT tipo FROM reparto WHERE id=${id}")));
		$rt     = array('status'=>'B','msj'=>'','tipo'=>'');

		$oper  = trim($this->input->post('oper'));
		if($oper == 'carga'){
			if($tipo == 'P'){
				if($fc>$hoy){
					$rt['msj']='No puede cargar a una fecha futura';
				}else{
					$cana=intval($this->datasis->dameval('SELECT SUM(cana) FROM
					(SELECT COUNT(*) AS cana FROM sfacrep WHERE reparto='.$id.' UNION ALL SELECT COUNT(*) AS cana FROM encom WHERE reparto='.$id.')C1'));
					if($cana>0){
						$rep = $this->datasis->dameval('SELECT GROUP_CONCAT(id) FROM sfacrep WHERE reparto='.$id);
						$this->db->where('id', $id);
						$this->db->update('reparto', array( 'tipo' => 'C', 'carga' => $fecha, 'eliminadas' => NULL, 'tcarga' => date('Y-m-d H:i:s')));
						$rt['status']='A';
						$rt['tipo']  ='C';
						$rt['msj']='Guardada';

						$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sfacrep WHERE reparto=${id} AND tipo_doc='F'");
						logusu('reparto',"Reparto ${id} estatus MODIFICADO ${oper}, F.Carga: ${fecha}, Facturas: ${canafac}");
					}else{
						$rt['msj']='No puede cargar un reparto sin facturas asociadas';
					}
				}
			}else{
				$rt['msj']='No esta Pendiente';
			}
		}elseif($oper == 'entrega'){
			if($tipo == 'C' || $tipo == 'R'){
				if($fc>$hoy){
					$rt['msj']='No puede entregar a una fecha futura';
				}else{
					$dbentrega = $this->db->escape($fecha);
					$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfacrep WHERE reparto=${id} AND fecha>${dbentrega}");
					$cana = intval($cana);
					if($cana==0){
						$tentregado = date('Y-m-d H:i:s');
						$this->db->where('id', $id);
						$this->db->update('reparto', array('tipo' => 'E', 'entregado' => $fecha, 'tentregado' => $tentregado));
						$rt['status']='A';
						$rt['tipo']  ='E';
						$rt['msj']   ='Guardada';

						$dbtentregado= $this->db->escape($fecha);  
						#$this->db->escape($tentregado);

						//Actualizo sfacrep con la fecha de entrega
						$this->db->query("UPDATE sfacrep SET entregado=${dbtentregado} WHERE reparto=${id} AND entregado IS NULL AND COALESCE(repcob,'') NOT IN ('EF','MI','CH','FP')");
						$affected=$this->db->affected_rows();

						$this->enviafechas();

						//Actualizo sfac en datasis con la fecha de entrega siempre y cuando en DROCERCA no hayan puesto fecha
						/*$this->db->query("UPDATE prueba.sfac a
						JOIN sfacrep b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero  
						SET a.entregado=b.entregado 
						WHERE b.reparto=${id}  AND (a.entregado IS NULL) AND COALESCE(b.repcob,'') NOT IN ('EF','MI','CH','FP')");
						$affected=$this->db->affected_rows();*/

						//Actualizo smov en datasis con la fecha de entrega
						$cfven='N';
						//$sfacrepfentre=$this->datasis->traevalor('sfacrepFENTRE','Cambiar la fecha de vencimiento segun la fecha de entrega (s/N)');
						$sfacrepfentre='S';
						/*if($sfacrepfentre== 'S'){￼
							$mSQL = "UPDATE datasis.smov a
							JOIN sfacrep b ON a.transac = b.transac AND a.numero = b.numero AND a.tipo_doc = 'FC' AND b.tipo_doc='F'
							SET a.vence = COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence, b.fecha) DAY), b.vence)
							WHERE a.monto<>a.abonos AND b.entregado IS NOT NULL AND b.reparto=${id}";
							$this->db->simple_query($mSQL);
							$affec = $this->db->affected_rows();
							if($affec>0) $cfven='S';
						}*/

						$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sfacrep WHERE reparto=${id} AND tipo_doc='F'");
						logusu('reparto',"Reparto ${id} estatus MODIFICADO ${oper}, F.Entregado: ${fecha}, Facturas: ${canafac}, Facturas Afectadas: ${affected}");
						$this->mailnoti($id);
					}else{
						$femin = $this->datasis->dameval("SELECT MAX(fecha) AS f FROM sfacrep WHERE reparto=${id}");
						$rt['msj']="Existen documentos en este reparto cuya fecha de emisión es superior a la fecha de entrega que esta marcando (${ifecha})";
						if(!empty($femin)) $rt['msj'] .= ', la fecha miníma que puede colocar es '.dbdate_to_human($femin);
					}
				}
			}else{
				$rt['msj']='No esta Cargada';
			}
		}elseif($oper == 'cierre'){
			if($tipo == 'E'){

				$cieban  = trim(strtoupper($this->datasis->traevalor('REPARTOCIEPEN','Permte el cierre de repartos con facturas pendientes (N/s)')));
				if( $cieban == 'N' ){
					$pend = $this->datasis->dameval("SELECT SUM(a.monto-a.abonos) AS saldo FROM smov AS a JOIN sfacrep AS b ON a.numero=b.numero AND a.cod_cli=b.cod_cli AND a.tipo_doc='FC' AND a.fecha=b.fecha AND a.transac=b.transac WHERE b.tipo_doc='F' AND b.reparto=${id}");
					$pend = floatval($pend);
				}else{
					$pend = 0;
				}

				if($pend!=0){
					$rt['msj']='Reparto no se puede cerrar por tener facturas con saldos pendientes';
				}else{
					if($fc>$hoy){
						$rt['msj']='No puede cierre a una fecha futura';
					}else{
						$this->db->where('id', $id);
						$this->db->update('reparto', array('tipo' => 'F', 'retorno' => $fecha, 'tcierre'=>date('Y-m-d H:i:s')));

						$rt['status']='A';
						$rt['tipo']  ='F';
						$rt['msj']='Guardada';

						$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sfacrep WHERE reparto=${id} AND tipo_doc='F'");
						logusu('reparto',"Reparto ${id} estatus MODIFICADO ${oper}, Facturas: ${canafac}");
					}
				}
			}else{
				$rt['msj']='Reparto no esta Entregado';
			}
		}elseif($oper == 'anular'){
			if($tipo != 'F'){
				$razon = $this->input->post('razon');
				$mSQL  = "SELECT COUNT(*) AS cana FROM sfacrep WHERE reparto=${id} AND repcob IN ('EF','MI','CH','FP')";
				$cana  = intval($this->datasis->dameval($mSQL));
				if($cana == 0){
					$upd = array('tipo' => 'A');
					if($razon!==false){
						$upd['razon'] = $razon;
					}

					$this->db->where('id', $id);
					$this->db->update('reparto', $upd);
					$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sfacrep WHERE reparto=${id} AND tipo_doc='F'");

					$this->db->query("UPDATE sfacrep SET entregado=0, reparto=0 WHERE reparto=${id}");
					$rt['status']='A';
					$rt['tipo']  ='A';
					$rt['msj']='Reparto Anulado';
					logusu('reparto',"Reparto ${id} ANULADO, Facturas: ${canafac}");
				}else{
					$rt['msj']='No se puede anular el reparto por tener efectos cobrados';
				}
			}else{
				$rt['msj']='Reparto ya fue cerrado o finalizado, no se puede anular';
			}
		}elseif($oper == 'finalizar'){
			if($tipo == 'F'){
				$pend = $this->datasis->dameval("SELECT SUM(a.monto-a.abonos) AS saldo FROM smov AS a JOIN sfacrep AS b ON a.numero=b.numero AND a.cod_cli=b.cod_cli AND a.tipo_doc='FC' AND a.fecha=b.fecha AND a.transac=b.transac WHERE b.tipo_doc='F' AND b.reparto=${id}");
				$pend = floatval($pend);

				if($pend!=0){
					$rt['msj']='Reparto no se puede finalizar por tener facturas con saldo pendientes';
				}else{
					$this->db->where('id', $id);
					$this->db->update('reparto', array('tipo' => 'I'));
					$rt['tipo']  ='I';
					$rt['status']='A';
					$rt['msj']='Reparto Finalizado';

					$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sfacrep WHERE reparto=${id} AND tipo_doc='F'");
					logusu('reparto',"Reparto ${id} estatus MODIFICADO ${oper}, Facturas: ${canafac}");
				}
			}else{
				$rt['msj']='Reparto no se puede finalizar';
			}
		}else{
			$rt['msj']='Operacion invalidad '.$oper;
		}

		echo json_encode($rt);
	}

	
	
	//******************************************************************
	// Devuelve la carga para ser chequeada nuevamente
	//
	function devuelvecarga(){
		$id     = intval($this->input->post('mid'));
		$tipo   = strtoupper(trim($this->datasis->dameval("SELECT tipo FROM reparto WHERE id=${id}")));
		$cuenta = $this->datasis->dameval("SELECT COUNT(*) AS c FROM repabulto WHERE reparto=${id} AND usuario2 IS NOT NULL AND (camion <> '0000-00-00 00:00:00' OR camion IS NOT NULL)");
		if($cuenta>0){
			if($tipo == 'P'){
				$this->db->query('UPDATE repabulto set camion=NULL,usuario2=NULL where reparto='.$id);
				$this->db->query('UPDATE repadoc set camion=NULL,usuario2=NULL where reparto='.$id);
				$afectados = ($this->db->affected_rows());
				$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM repabulto WHERE reparto=${id}");
				logusu('reparto',"Reparto ${id} estatus DEVUELTO, bultos: ${canafac}");
				echo('Se devolvieron '.$afectados.' bultos');
			}elseif($tipo == 'C'){
				$this->db->query('UPDATE reparto set tipo="P"  where id='.$id);
				$this->db->query('UPDATE repabulto set camion=NULL,usuario2=NULL,carga=NULL,eliminadas=NULL,tcarga=NULL where reparto='.$id);
				$this->db->query('UPDATE repadoc set camion=NULL,usuario2=NULL where reparto='.$id);
				$afectados = ($this->db->affected_rows());
				$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM repabulto WHERE reparto=${id}");
				logusu('reparto',"Reparto ${id} estatus DEVUELTO, bultos: ${canafac}");
				echo('Se devolvieron '.$afectados.' bultos y ahora el estado del reparto'.$id.' es P');
			}
		}else{
			echo("Este reparto no ha sido chequeado");
		}
	}

		//******************************************************************
	// Devuelve el transbordo para ser chequeado nuevamente
	//
	function devuelvetrans(){
		$id     = intval($this->input->post('mid'));
		$tipo   = strtoupper(trim($this->datasis->dameval("SELECT tipo FROM reparto WHERE id=${id}")));
		$cuenta = $this->datasis->dameval("SELECT COUNT(*) AS c FROM repatrans a WHERE reparto=${id} /*AND usuario2 IS NOT NULL AND (camion <> '0000-00-00 00:00:00' OR camion IS NOT NULL) AND (preparada IS NOT NULL OR preparada <> '0000-00-00 00:00:00')*/");
		if($cuenta==0){
			if($tipo == 'C'){
				$this->db->query('UPDATE reparto set interno=""  where id='.$id);
				//$this->db->query('UPDATE repatrans set camion=NULL,usuario2=NULL,preparada=NULL where reparto='.$id);
				//$this->db->query('UPDATE repadoc set camion=NULL,usuario2=NULL where reparto='.$id);
				$afectados = ($this->db->affected_rows());
				$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM repatrans WHERE reparto=${id}");
				logusu('reparto',"Reparto ${id} estatus DEVUELTO, bultos: ${canafac}");
				echo('Se devolvieron '.$afectados.' bultos del reparto: '.$id.'');
			}
		}else{
			echo("Este reparto ya esta en rechequeo no se puede recibir nuevamente");
		}
	}


	//******************************************************************
	// Formato de la ventana
	//
	function factuforma($id = 0){
		$id  = intval($id);
		$reg = $this->datasis->damereg("SELECT b.descrip, b.capacidad, b.volumen, b.paradas, b.placa FROM reparto a JOIN flota b ON a.vehiculo=b.codigo WHERE a.id=${id}");
		
		if(empty($reg)){
			echo 'Por favor recuerde completar la información del reparto (Vehículo, chofer etc.)';
			$reg=array("descrip" => "Indeteerminado","capacidad" => 0,"volumen" => 0,"paradas" => 0,"placa" => "");
			/*
			echo 'Por favor complete la información del reparto antes de Gestionar las Facturas';
			return false;
			*/
		}
		$msalida = '<script type="text/javascript">'."\n";
		$msalida .= 'var mid='.$id.";\n";

		$msalida .= '
		$("#bpos1").jqGrid({
			ajaxGridOptions: { type: "POST"},
			jsonReader: { root: "data", repeatitems: false},
			ondblClickRow: pasa,
			url:\''.site_url($this->url.'facturas').'/\'+mid,
			editurl: \''.site_url($this->url.'facturasw').'/\'+mid,
			datatype: "json",
			rowNum:12,

			height: 300,
			pager: \'#pbpos1\',
			rowList:[],
			toolbar: [false],

			width:  440,
			hiddengrid: false,
			postdata: { tboficiid: "wapi"},
			colNames:[\'id\', \'N&uacute;mero\',\'Fecha\', \'Cliente\', \'Nombre\', \'Ruta\', \'Rep\'],
			colModel:[
				{name:\'id\',      index:\'id\',      width: 10, hidden:true},
				{name:\'numero\',  index:\'numero\',  width: 50, editable:false, search: true,
					cellattr: function(rowId, tv, aData, cm, rdata){
						return "onclick=\'msfacrep("+aData.id+")\'";
					}
				},
				{name:\'facfecha\',index:\'fecha\',   width: 60, editable:false, search: true, align:\'center\', searchoptions: {size: 10, maxlengh: 10, dataInit: function(element){ $(element).datepicker({dateFormat: \'yy-mm-dd\',changeMonth: true,changeYear: true,yearRange: \'1983:2023\',onSelect: function(){ setTimeout(function(){ $("#bpos1")[0].triggerToolbar(); },50); } })}}},
				{name:\'cod_cli\', index:\'cod_cli\', width: 40, editable:false, search: true },
				{name:\'nombre\',  index:\'nombre\',  width: 85, editable:false, search: true,hidden:false },
				{name:\'ruta\',    index:\'ruta\',    width: 30, editable:false, search: true, align:\'center\' },
				{name:\'reparto\', index:\'reparto\', width: 25, editable:false, search: false, formatter: fsele,align:\'center\' },
				
			],
		});
		$("#bpos1").jqGrid(\'navGrid\',"#pbpos1",{edit:false, add:false, del:false, search: true });
		$("#bpos1").jqGrid(\'filterToolbar\');
		$("#gbox_bpos1").find(".clearsearchclass").remove();

		function fsele(el, val, opts){
			var meco=\'<div><img src="'.base_url().'images/circuloverde.png" border="0" /></div>\';
			if(el == "0"){
				meco=\'<div>&nbsp;</div>\';
			}
			return meco;
		}

		function _showval(json){
			var capacidad='.floatval($reg['capacidad']).';
			var volumen  ='.floatval($reg['volumen']).';
			var paradas  ='.floatval($reg['paradas']).';

			$("#totcana").text(json.cantidad);

			//Volumen
			$("#totvolu").text(nformat(json.volumen ,2).replace(",00", ""));
			if(json.volumen>volumen){
				$("#sobrevolu").text(nformat(json.volumen-volumen,2).replace(",00", ""));
				$("#sobrevolu").css("color","#FF2C14");
			}else{
				$("#sobrevolu").text(nformat(0,2).replace(",00", ""));
				$("#sobrevolu").css("color","black");
			}

			//Paradas
			$("#totpara").text(json.paradas);
			if(json.paradas>paradas){
				$("#sobrepara").text(nformat(json.paradas-paradas,2).replace(",00", ""));
				$("#sobrepara").css("color","#FF2C14");
			}else{
				$("#sobrepara").text(nformat(0,2).replace(",00", ""));
				$("#sobrepara").css("color","black");
			}

			//Peso
			$("#totpeso").text(nformat(json.peso,2).replace(",00", ""));
			if(json.peso>capacidad){
				$("#sobrepeso").text(nformat(json.peso-capacidad,2).replace(",00", ""));
				$("#sobrepeso").css("color","#FF2C14");
			}else{
				$("#sobrepeso").text(nformat(0,2).replace(",00", ""));
				$("#sobrepeso").css("color","black");
			}

			//monto
			$("#monto").text(nformat(json.monto,2).replace(",00", ""));
		}

		function auto(){
			var vd   = $("#gs_vd").val();
			var zona = $("#gs_zona").val();
			if(vd!="" || zona!=""){
				var postdata    = {vd : vd, zona : zona};
				$.post("'.site_url($this->url.'autollenar/'.$id).'/", postdata,function(data){
					var json = JSON.parse(data);
					_showval(json);
					$("#bpos1").trigger("reloadGrid");
				});
			}else{
				alert("Debe filtar por al menos una zona o un vendedor");
			}
		}

		function pasa(){
			var id = $("#bpos1").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.post("'.site_url($this->url.'agregaf').'/"+mid+"/"+id, function(data){
					var json = JSON.parse(data);
					_showval(json);
					$("#bpos1").trigger("reloadGrid");
				});
			}
		}';
		$msalida .= '</script>';

		$vals = $this->_repavalores($id);
		$peso    = $vals['peso'];
		$paradas = $vals['paradas'];
		$cana    = $vals['cana'];
		$volumen = $vals['volumen'];
		$monto   = $vals['monto'];

		$capacidad= floatval($reg['capacidad']);
		$cvolumen = floatval($reg['volumen']);
		$cparadas = floatval($reg['paradas']);

		$sobrepeso=($peso>$capacidad)?   $peso-$capacidad:0;
		$sobrecolo=($peso>$capacidad)?   '#FF2C14':'black';
		$sobrevolu=($volumen>$cvolumen)? $volumen-$cvolumen:0;
		$sobrecolv=($volumen>$cvolumen)? '#FF2C14':'black';
		$sobrepara=($paradas>$cparadas)? $paradas-$cparadas:0;
		$sobrecolp=($paradas>$cparadas)? '#FF2C14':'black';

		$show_capacidad    = str_replace(',00','',nformat($capacidad));
		$show_sobrepeso    = str_replace(',00','',nformat($sobrepeso));

		$show_volumen      = str_replace(',00','',nformat($cvolumen ));
		$show_sobrevolumen = str_replace(',00','',nformat($sobrevolu));

		ob_start();
			$this->ajaxpen();
			$resuven = ob_get_contents();
		@ob_end_clean();
		if(empty($resuven )) $resuven = 'No hay pendientes';

		$msalida .= "<table width='100%'><tr><td>
		<div class=\"tema1\"><table id=\"bpos1\"></table></div>
		<div id='pbpos1'></div>
		</td><td align='center' valign='top' style='font-size:0.9em'>
		<p style='background:#ABE278;font-size:10pt;text-align:center;padding:0;margin:0'>Para agregar o quitar facturas haga doble click sobre las mismas</p>\n
		<table style='border-spacing: 0;border-collapse: collapse;width:100%' align='center'>
			<tr>
				<td colspan='3' bgcolor='#DFDFDF'>VEH&Iacute;CULO</td>
			</tr><tr>
				<td colspan='3' style='font-weight:bold;'>".$reg['descrip'].' '.$reg['placa']."</td>
			</tr><tr style='font-size:1.1em;font-weight:bold'>
				<td style='text-align:center;'><b >Peso Kg.</b></td>
				<td style='text-align:center;background-color:#E3DCB2'><b>Vol&uacute;men.</b></td>
				<td style='text-align:center;'><b>Paradas.</b></td>
			</tr><tr>
				<td colspan='3' bgcolor='#DFDFDF'>CAPACIDAD DE VEH&Iacute;CULO</td>
			</tr><tr style='font-size:1.5em'>
				<td style='text-align: center;'>
					${show_capacidad}<p id='sobrepeso' title='Sobrepeso' style='text-align:center;font-size:0.7em;color:${sobrecolo};margin:0px'>${show_sobrepeso}</p>
				</td><td style='text-align: center;background-color:#E3DCB2'>
					${show_volumen}  <p id='sobrevolu' title='Sobrevolumen' style='text-align:center;font-size:0.7em;color:${sobrecolv};margin:0px'>${show_sobrevolumen}</p>
				</td><td style='text-align: center;'>
					${cparadas} <p id='sobrepara' title='Sobrrparadas' style='text-align:center;font-size:0.7em;color:${sobrecolp};margin:0px'>${sobrepara}</p>
				</td>
			</tr><tr>
				<td colspan='3' bgcolor='#DFDFDF'>TOTAL SELECCI&Oacute;N</td>
			</tr><tr style='font-size:1.6em'>
				<td style='text-align: center;'>
					<span id='totpeso'>".str_replace(',00','',nformat($peso))."</span>
				</td><td style='text-align: center;background-color:#E3DCB2'>
					<span id='totvolu'>".str_replace(',00','',nformat($volumen))."</span>
				</td><td style='text-align: center;'>
					<span id='totpara'>${paradas}</span>
				</td>
			</tr><tr>
				<td colspan='3' bgcolor='#DFDFDF'>TOTAL FACT.</td>
			</tr><tr>
				<td colspan='2' ><button style='padding: .5em 1em;' title='Selecciona automaticamente las facturas hasta completar las capacidades' class='ui-state-default ui-corner-all ui-corner-bl' onclick='auto()'>Auto-Completar</button></td>
				<td align='center' style='font-size:1.4em;font-weight:bold;'><span id='totcana'>".str_replace(',00','',nformat($cana))."</span></td>
			</tr><tr>
				<td colspan='3' style='text-align:center;font-size:1.2em'>Total: <span id='monto'>".str_replace(',00','',nformat($monto))."</span></td>
			</tr><tr>
				<td colspan='3'>
				<div id='resuven' style='width:300px;height:115px;text-align:center;' >
					${resuven}
				</div>
				</td>
			</tr>
		</table>
		</td></tr>
		</table>";

		echo $msalida;
	}

	function _repavalores($id){
		$dbreparto=$this->db->escape($id);

		$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada,SUM(totalg) AS monto, SUM(COALESCE(bultos,0)*(numero=maestra)) bultos FROM sfacrep WHERE reparto=${dbreparto}");
		$peso    = floatval($row['peso']);
		$paradas = floatval($row['parada']);
		$cana    = floatval($row['cana']);
		$monto   = floatval($row['monto']);
		$bultos  = floatval($row['bultos']);

		$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
		FROM sfacrep   AS a
		JOIN sitems AS b ON a.id=b.id_sfac
		JOIN sinv   AS c ON b.codigoa=c.codigo
		WHERE a.reparto=${dbreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

		//Toma devoluciones para restarlas
		$row = $this->datasis->damereg("SELECT SUM(COALESCE(a.peso,0)) peso, COUNT(a.totals=b.totals) cana, 0 AS parada,SUM(a.totalg) AS monto, SUM(COALESCE(a.bultos,0)) bultos FROM sfacrep AS a JOIN sfacrep AS b ON a.factura=b.numero AND b.tipo_doc='F' WHERE b.reparto=${dbreparto} AND a.tipo_doc='D'");
		$dpeso    = floatval($row['peso']);
		$dparadas = floatval($row['parada']);
		$dcana    = floatval($row['cana']);
		$dmonto   = floatval($row['monto']);
		$dbultos  = floatval($row['bultos']);

		$dvolumen = floatval($this->datasis->dameval("
		SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
		FROM sfacrep   AS a
		JOIN sfacrep   AS d ON d.factura=a.numero AND a.tipo_doc='F'
		JOIN sitems AS b ON d.tipo_doc=b.tipoa AND d.numero=b.numa
		JOIN sinv   AS c ON b.codigoa=c.codigo
		WHERE a.reparto=${dbreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));
		//Fin de las devoluciones

		$rt = array(
			'peso'    => $peso    - $dpeso,
			'paradas' => $paradas - $dparadas,
			'cana'    => $cana    - $dcana,
			'volumen' => $volumen - $dvolumen,
			'monto'   => $monto   - $dmonto,
			'bultos'  => $bultos  - $dbultos,
		);

		return $rt;
	}

	//******************************************************************
	// Agrega Factura
	//
	function agregaf($reparto, $factura){
		$dbfactura = $this->db->escape($factura);
		$dbreparto = $this->db->escape($reparto);
		$actual    = intval($this->datasis->dameval("SELECT reparto FROM sfacrep WHERE id=${dbfactura}"));
		if($actual == 0){
			$mSQL = "UPDATE sfacrep SET reparto=${dbreparto} WHERE id=${dbfactura}";
			$this->db->query($mSQL);
			$msj = 'Factura Agregada';
		}elseif($actual!=$reparto){
			$msj = 'Factura Agregada en otro despacho';
		}else{
			$mSQL = "UPDATE sfacrep SET reparto=0 WHERE id=${dbfactura}";
			$this->db->query($mSQL);
			$nfac = $this->datasis->dameval("SELECT numero FROM sfacrep WHERE id=${dbfactura}");
			// Elimina el rechequo
			$mSQL  = "DELETE FROM repabulto WHERE factura='${nfac}'";
			$mSQL2 = "DELETE FROM repadoc   WHERE documento='${nfac}'";
			$this->db->query($mSQL);
			$this->db->query($mSQL2);
			$msj = 'Factura Desmarcada';
		}
		$vals    = $this->_repavalores($reparto);
		$peso    = $vals['peso'];
		$paradas = $vals['paradas'];
		$cana    = $vals['cana'];
		$volumen = $vals['volumen'];
		$monto   = $vals['monto'];
		$bultos  = $vals['bultos'];

		$mSQL = "UPDATE reparto SET bultos=${bultos} WHERE id=${dbreparto}";
		$this->db->query($mSQL);

		$this->db->where('id',$reparto);
		$this->db->update('reparto',array('peso'=>$peso, 'facturas'=>$cana, 'volumen' =>$volumen, 'paradas'=>$paradas, 'monto'=>$monto));
		$rt=array(
			'mensaje' =>$msj,
			'peso'    =>$peso,
			'cantidad'=>$cana,
			'volumen' =>$volumen,
			'paradas' =>$paradas,
			'monto'   =>$monto,
			'bultos'  =>$bultos
		);
		echo json_encode($rt);
	}

	function autollenar($id){
		$id=intval($id);
		if($id>0){
			$zona = $this->input->post('zona');
			$vd   = $this->input->post('vd');

			if($zona!==false || $vd!==false){
				$this->_autollenar($id,$vd,$zona);

				$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfacrep WHERE reparto=${id}");
				$peso    = floatval($row['peso']);
				$paradas = floatval($row['parada']);
				$cana    = floatval($row['cana']);

				$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
				FROM sfacrep   AS a
				JOIN sitems AS b ON a.id=b.id_sfac
				JOIN sinv   AS c ON b.codigoa=c.codigo
				WHERE a.reparto=${id} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

				$rt=array(
					'mensaje' =>'Completado',
					'peso'    =>$peso,
					'cantidad'=>$cana,
					'volumen' =>$volumen,
					'paradas' =>$paradas,
				);
				echo json_encode($rt);
			}
		}
	}

	function _autollenar($id,$vd,$zona){
		$dbreparto= intval($id);

		$reg = $this->datasis->damereg("SELECT b.capacidad, b.volumen, b.paradas FROM reparto a JOIN flota b ON a.vehiculo=b.codigo WHERE a.id=${dbreparto}");
		if(empty($reg)){
			echo 'Reparto inexistente';
			return false;
		}

		$cpeso    = floatval($reg['capacidad']);
		$cvolumen = floatval($reg['volumen']);
		$cparadas = floatval($reg['paradas']);

		if($cpeso+$cvolumen+$cparadas==0){
			echo 'No existen limites defindos en la unidad';
			return false;
		}

		$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfacrep WHERE reparto=${dbreparto}");
		$peso    = floatval($row['peso']);
		$paradas = floatval($row['parada']);
		$cana    = floatval($row['cana']);
		$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
		FROM sfacrep   AS a
		JOIN sitems AS b ON a.id=b.id_sfac
		JOIN sinv   AS c ON b.codigoa=c.codigo
		WHERE a.reparto=${dbreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

		$sel=array('a.cod_cli','SUM(b.cana*c.alto*c.ancho*c.largo) AS volumen','SUM(COALESCE(c.peso,0)*b.cana) peso','a.id');
		$this->db->select($sel);
		$this->db->from('sfacrep   AS a');
		$this->db->join('sitems AS b','a.numero=b.numa AND a.tipo_doc=b.tipoa');
		$this->db->join('sinv   AS c','b.codigoa=c.codigo');
		$this->db->where('a.reparto',0);
		$this->db->where('a.tipo_doc','F');
		$this->db->orderby('a.fecha','desc');
		$this->db->groupby('a.id');
		if($cparadas>0) $this->db->limit($cparadas*10); else $this->db->limit(100);

		if(!empty($vd)){   $this->db->where('a.vd'  ,$vd);   }
		if(!empty($zona)){ $this->db->where('a.zona',$zona); }

		$arr_not=array();
		$query = $this->db->get();
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$itid      = intval($row->id);
				if(in_array($itid, $arr_not)){ continue; }

				$dbcod_cli = $this->db->escape($row->cod_cli);
				$canapar   = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfacrep WHERE reparto=${dbreparto} AND cod_cli=${dbcod_cli}"));
				if($canapar<=0){
					$itparadas=1;
				}else{
					$itparadas=0;
				}
				$peso    += floatval($row->peso);
				$volumen += floatval($row->volumen);
				$paradas += $itparadas;

				if( (($cpeso>0)?$peso>$cpeso:false) || (($cvolumen>0)?$volumen>$cvolumen:false) || (($cparadas>0)?$paradas>$cparadas:false) ){
					$peso    -= floatval($row->peso);
					$volumen -= floatval($row->volumen);
					$paradas -= $itparadas;
				}else{
					$mSQL="UPDATE sfacrep SET reparto=${dbreparto} WHERE tipo_doc='F' AND id=${itid}";
					$ban = $this->db->simple_query($mSQL);

					//Busca las del mismo cliente otras rutas
					$this->db->select($sel);
					$this->db->from('sfacrep   AS a');
					$this->db->join('sitems AS b','a.numero=b.numa AND a.tipo_doc=b.tipoa');
					$this->db->join('sinv   AS c','b.codigoa=c.codigo');
					$this->db->where('a.reparto',0);
					$this->db->where('a.tipo_doc','F');
					$this->db->orderby('a.fecha','desc');
					$this->db->groupby('a.id');
					$this->db->where('a.cod_cli',$row->cod_cli);
					if($cparadas>0) $this->db->limit($cparadas*10); else $this->db->limit(100);
					$qquery = $this->db->get();
					if($qquery->num_rows() > 0){
						foreach ($qquery->result() as $rrow){
							$iitid = intval($rrow->id);
							$arr_not[]=$iitid;

							$peso    += floatval($rrow->peso);
							$volumen += floatval($rrow->volumen);

							if( (($cpeso>0)?$peso>$cpeso:false) || (($cvolumen>0)?$volumen>$cvolumen:false) || (($cparadas>0)?$paradas>$cparadas:false) ){
								$peso    -= floatval($row->peso);
								$volumen -= floatval($row->volumen);
							}else{
								$mSQL="UPDATE sfacrep SET reparto=${dbreparto} WHERE tipo_doc='F' AND id=${iitid}";
								$ban = $this->db->simple_query($mSQL);
							}
						}
					}
					//Fin de la busqueda del mismo cliente
				}
			}
		}
		return true;
	}

	//******************************************************************
	// Factura
	//
	function facturas($id = 0){
		$this->load->library('jqdatagrid');
		$grid = $this->jqdatagrid;
		$sucu=$this->datasis->dameval('SELECT sucursal from reparto where id='.$id.'');
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sfacrep');
		$mWHERE[] = array('', 'reparto', array($id,'0'), '' );
		$mWHERE[] = array('', 'tipo_doc !='       , 'X', '' );
		$mWHERE[] = array('', 'MID(numero,1,1) !=', '_', '' );
		$mWHERE[] = array('', 'entregable'        , 'S', '' );
		$mWHERE[] = array('', 'sucursal'        , $sucu, '' );
		$response   = $grid->getData('sfacrep', array(array()), array('id', 'numero','fecha AS facfecha', 'cod_cli','zona', 'vd', 'reparto', 'peso','nombre','ruta'), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 70,
			'editable'      => 'false',
			'search'        => 'true'
		));


		$grid->addField('sucursal');
		$grid->label('Empresa');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
	


		$grid->addField('tipocarga');
		$grid->label('Carga');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.tipo !== undefined){
					if(aData.tipocarga=="D"){
						tips = "Documentos";
					}else if(aData.tipocarga=="B"){
						tips = "Bultos";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));




		$grid->addField('tipo');
		$grid->label('Estatus');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.tipo !== undefined){
					if(aData.tipo=="P"){
						tips = "Pendiente";
					}else if(aData.tipo=="E"){
						tips = "Entregado";
					}else if(aData.tipo=="C"){
						tips = "Cargado";
					}else if(aData.tipo=="F"){
						tips = "Cerrado/Finalizado";
					}else if(aData.tipo=="A"){
						tips = "Anulado";
					}else{
						tips = "Otro";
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
			'formoptions'   => '{ label:"Fecha",size:12 }'
		));

		$grid->addField('ruta');
		$grid->label('Ruta');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('chofer');
		$grid->label('Chofer');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('vehiculo');
		$grid->label('Veh&iacute;culo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));
		
		$grid->addField('transbordo');
		$grid->label('Transbordo');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'false',
			'width'         => 80,
			'editable'      => 'false',
			'search'        => 'true'
		));

		$grid->addField('interno');
		$grid->label('Interno');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'false',
			'width'         => 80,
			'editable'      => 'false',
			'search'        => 'true'
		));


		$grid->addField('observa');
		$grid->label('Observaciones');
		$grid->params(array(
			'align'         => "'left'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 120 }',
		));
/*
		$grid->addField('retorno');
		$grid->label('Retorno');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha",size:12 }'
		));

		$grid->addField('guiam');
		$grid->label('Guia/Mov');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));
*/
		$grid->addField('bultos');
		$grid->label('Bultos');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 70,
			'editable'      => 'false',
			'search'        => 'true'
		));
/*
		$grid->addField('peso');
		$grid->label('Peso');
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
*/
		$grid->addField('facturas');
		$grid->label('#Fact.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('numcli');
		$grid->label('N.Clientes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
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



		$grid->addField('razon');
		$grid->label('Raz&oacute;n');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
		));

		$grid->addField('tcarga');
		$grid->label('Fech.Cargado');
		$grid->params(array(
			'hidden'        => 'false',
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 120,
			'edittype'      => "'text'",
		));

		$grid->addField('tentregado');
		$grid->label('Reparto Entregados');
		$grid->params(array(
			'hidden'        => 'false',
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 120,
			'edittype'      => "'text'",
		));
/*
		$grid->addField('entregado');
		$grid->label('Entrega/Cliente');
		$grid->params(array(
			'hidden'        => 'false',
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 120,
			'edittype'      => "'text'",
		));

		$grid->addField('tcierre');
		$grid->label('Fech.Finalizado');
		$grid->params(array(
			'hidden'        => 'false',
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 120,
			'edittype'      => "'text'",
		));
*/

		$grid->addField('monto');
		$grid->label('Monto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'formatter'     => "'number'",
		));



		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('codigo');
		$grid->label('usercodigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));



		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				$("#leliminados").remove();
				$("#ladicional").text("");
				if (id){
					var ret = $(gridId1).getRowData(id);
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					cpanel(id,ret.tipo);
				}
			},
			afterInsertRow:	
			function( rid, aData, rowe){

				if(aData.tipocarga == "D"){
					$(this).jqGrid( "setCell", rid, "tipocarga","", {color:"#000000", background:"#DAF7A6" });
				}else if(aData.tipocarga == "B"){
					$(this).jqGrid( "setCell", rid, "tipocarga","", {color:"#000000", background:"#7DFFF1" });
				}


				if(aData.tipo == "P"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#2F3CAD" });
				}else if(aData.tipo =="E"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#008B00" });
				}else if(aData.tipo =="C"){
				
					var now = new Date();
					var arregloFechao = aData.tcarga.split(" ");
					var arregloFecha = arregloFechao[0].split("-");
					var anio = arregloFecha[0];
					var mes = arregloFecha[1] - 1;
					var dia = arregloFecha[2];
					var fecha = new Date(anio, mes, dia); 
					var dif = now - fecha;
					var dias = Math.floor(dif / (1000 * 60 * 60 * 24));
					console.log(dias);
					if(dias>=5){	
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#FF8000" });
					}else{
						$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#FFDD00" });
					}
				
				}else if(aData.tipo =="A"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#FF2C14" });
				} else if(aData.tipo =="N"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#F94A25" });
				} else if(aData.tipo =="R"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#BBFF33" });
				} 
				var trans = Number(aData.idreparto);
				if(trans>0){
					$(this).jqGrid( "setCell", rid, "id","", {color:"#000000", background:"#B34EE9" },{title:"Transbordo: "+aData.idreparto});
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('REPARTO','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('REPARTO','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('REPARTO','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('REPARTO','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		$grid->setOndblClickRow('');

		$grid->setBarOptions('addfunc: repartoadd, editfunc: repartoedit, delfunc: repartodel, viewfunc: repartoshow');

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
		$grid = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('reparto');

		$response   = $grid->getData('reparto', array(array()), array(), false, $mWHERE, 'id','desc' );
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

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'deshabilitado';
		}elseif($oper == 'edit') {
			echo 'deshabilitado';
		}elseif($oper == 'del') {
			echo 'deshabilitado';
		}
	}

	//******************************************************************
	//Definicion del Grid y la Forma
	//Detalles del reparto
	function defgridit($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;
		$grid->setRowNum(1000);

/*
		$grid->addField('prepara');
		$grid->label('Prep');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));
*/
		$grid->addField('tipo_doc');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.status !== undefined){
					if(aData.status==""||aData.status==null || aData.status=="P"){
						tips = "Pendiente";
					}else if(aData.status=="E"){
						tips = "Entregado";
					}else if(aData.status=="T"){
						tips = "Transbordado";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('pedido');
		$grid->label('Pedido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('ruta');
		$grid->label('Ruta');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 40,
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
/*
		$grid->addField('zona');
		$grid->label('Zona');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('ruta');
		$grid->label('Ruta');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('peso');
		$grid->label('Peso');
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
*/
		$grid->addField('totalg');
		$grid->label('Monto');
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
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:5, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); $(elem).select(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('cod_cli');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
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

		$grid->addField('vd');
		$grid->label('Vendedor');
		$grid->params(array(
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

		$grid->addField('entregado');
		$grid->label('Entregado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 85,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true, date:true}',
			'formatter'     => "'date'",
			'formoptions'   => '{ label:"Fecha de Entrega" }'
		));

		$grid->addField('codigo');
		$grid->label('Usuario APP');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 100 }',
		));

		$grid->addField('observ');
		$grid->label('Observacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 75,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false, date:true}',
		));


		$grid->addField('googlemap');
		$grid->label('Localizacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 75,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false, date:true}',
			'formoptions'   => '{ label:"Forma de pago" }'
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

		$grid->setOnSelectRow('
			function(id){ },
				cellEdit: true,
				cellsubmit: "remote",
				cellurl: "'.site_url($this->url.'setdatait/').'"
		');

		$grid->setAfterInsertRow('
		function(rid, aData, rowe){
			if(aData.repcob == ""){
				$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#008B00" });
			}else{
				$(this).jqGrid( "setCell", rid, "tipo_doc","", {},{title:"Factura marcada como cobrada por reparto"});
			}

			if(aData.prepara == "S"){
				$(this).jqGrid( "setCell", rid, "prepara","", {background:"#37F809"},{title:"Empacada"});
			}else if(aData.prepara == "P") {
				$(this).jqGrid( "setCell", rid, "prepara","", {background:"#FAFA91"},{title:"En Proceso"});
			}

			if(aData.status=="" || aData.status==null || aData.status=="P"){
				$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#2F3CAD" });
			}else if(aData.status =="E"){
				$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#008B00" });
			} else if(aData.status =="T"){
				$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#BBFF33" });
			} else if(aData.tipo =="V"){
				$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#A38E27" });
			} 

		}'
		);

		$usuario = $this->secu->usuario();
		$pdreparto=$this->datasis->traevalor('DESINREPARTO','Permite la desincorporacion de facturas en el reparto (S/n)');
		if($pdreparto!='N'){
			$grid->setOndblClickRow('
				,ondblClickRow: function(id){
					var mid = $(gridId1).jqGrid(\'getGridParam\',\'selrow\');
					if(mid){ // ID del Reparto
						var id = $(gridId2).jqGrid(\'getGridParam\',\'selrow\');
						if(id){ // ID de la factura
							var ret = $(gridId1).getRowData(mid);
							if(ret.tipo == "C" || ret.tipo == "P"){
								var itret = $(gridId2).getRowData(id);
								
								$.prompt( "<h1>Desincorporar/Devolver Facturas</h1><div><b>Desincorporar: </b> Saca la factura del reparto y la deja libre para incluirla en otro desde el modulo de Gestion de Facturas</div><div style=font-size:10px><b>Devolver: </b>Use esta opcion para devolver completamente la factura a la empresa aliada <span style=color:red>(Esta operación es irreversible).</span></div></br><table><td>Usuario:</td><td>"+"'.$usuario.'"+"</td><tr><td>Documento:</td><td>"+itret.tipo_doc+"-"+itret.numero+"</td></tr></table><div id=\'tono\'>Clave Autorizada:  <input type=\'password\' name=\'mcliente\' value=\'\' id=\'mcliente\' class=\'input\' size=\'10\' autocomplete=\'off\' /></div><div id=\'mnombrec\'></div><br/><input id=\'mid\' name=\'mid\'  type=\'hidden\'>", 
								{	
								buttons: { "Desincorporar": 1, "Devolver": 2, "Cancelar": 3 },
								submit: function(e,v,m,f){
									if(v==2){
										$.post("'.site_url($this->url.'quita').'/"+id, { clave: f.mcliente, },
										function(data){
											try{
												var json = JSON.parse(data);
												if(json.status == "B"){
													$.prompt(\'<p id="qmsj" style="color:red">\'+json.msj+\'</p>\');
												}else{
													$(gridId1).jqGrid("setSelection",mid,true);
												}
											}catch(e){
												$(gridId1).jqGrid("setSelection",mid,true);
											}
										});
									}else if( v == 1){
									
										$.post("'.site_url($this->url.'desincorpora').'/"+id, { clave: f.mcliente, },
										function(data){
											try{
												var json = JSON.parse(data);
												if(json.status == "B"){
													$.prompt(\'<p id="qmsj" style="color:red">\'+json.msj+\'</p>\');
												}else{
													$(gridId1).jqGrid("setSelection",mid,true);
												}
											}catch(e){
												$(gridId1).jqGrid("setSelection",mid,true);
											}
										});
									
									
									
									}
									
								}});
							}
						}
					}
				}
			');
		}else{
			$grid->setOndblClickRow('');
		}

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

	function eliminadas($id){
		$id=intval($id);
		if($id>0){
			$elim  = $this->datasis->dameval('SELECT eliminadas FROM reparto WHERE id='.$id);
			$real  = 0;
			$arr_e = explode(',',$elim);
			$arr_e = array_unique($arr_e);
			if(count($arr_e)>0){
				$rt = '<table id="leliminados" border="1" align="center">';
				$rt.= '<tr><th colspan="2">Facturas Desincorporadas</th></tr>';
				$rt.= '<tr><th>N&uacute;mero</th><th>Reparto</th></tr>';
				foreach($arr_e as $iid){
					$iid=intval($iid);
					if($iid>0){
						$row=$this->datasis->damerow('SELECT numero,reparto FROM sfacrep WHERE id='.$iid);

						if(!empty($row) && intval($row['reparto'])!=$id){ $real++;
							$rep = (intval($row['reparto'])>0)? $row['reparto'] : "<a href='#' onclick='incorporar(${id},${iid});'>Reincorporar</aa>";
							$rt .= '<tr><td>'.$row['numero'].'</td><td style="text-align:right;">'.$rep.'</td></tr>';
						}
					}
				}
				$rt.= '</table>';
				if($real>0) echo $rt;
			}
		}
	}

	//******************************************************************
	// Devuelve Facturas
	//
	function quita($id){
		$pdreparto=$this->datasis->traevalor('DESINREPARTO');
		if($pdreparto=='N'){
			return false;
		}		
		echo $this->_quita($id);
	}

	function _quita($id){
		$enviada= $this->input->post('clave');
		$autoriza=$this->datasis->traevalor('DEVUELVEFACT');
		$dbid = intval($id);
		$rt=array('status'=>'B','msj'=>'');
		if($dbid>0){
			if($enviada==$autoriza){
				$rowval   = $this->datasis->damerow("SELECT reparto,rep_orig, entregable, numero, tipo_doc, repcob,sucursal FROM sfacrep WHERE id=${dbid}");
				$reparto  = $rowval['reparto'];
				$numero	  = $rowval['numero'];
				$tipo_doc = $rowval['tipo_doc'];
				$sucursal = $rowval['sucursal'];
				$rep_orig = $rowval['rep_orig'];
				$usuario = $this->secu->usuario();
				$entrega  = trim($rowval['entregable']);
				$dbreparto= intval($reparto);
				$tipo     = strtoupper(trim($this->datasis->dameval("SELECT tipo FROM reparto WHERE id=${dbreparto}")));
				if($tipo == 'C' || $tipo == 'P'){
					$this->db->where('id', $dbid);
					$this->db->delete('sfacrep');
	
					// Elimina del chequeo
					$this->db->query("DELETE FROM repabulto WHERE factura='".$rowval['numero']."'");
					$this->db->query("DELETE FROM repadoc WHERE documento='".$rowval['numero']."'");

					$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfacrep WHERE reparto=${dbreparto}");
					$peso    = floatval($row['peso']);
					$paradas = floatval($row['parada']);
					$cana    = floatval($row['cana']);

					$this->db->where('id',$reparto);
					$this->db->update('reparto',array('peso'=>$peso, 'facturas'=>$cana, 'volumen'=>0, 'paradas'=>$paradas ));
					$fnumero=$rowval['tipo_doc'].' '.$rowval['numero'];
					logusu('reparto',"Retiro factura ${fnumero} id: ${id} reparto ${reparto}");
					
					$devuelta = array(
						'documento' => $numero,
						'tipo_doc' => $tipo_doc,
						'usuario' => $usuario,
						'estampa' => date("Y-m-d H:i:s"),
						'empresa' => $sucursal,
						'rep_orig' => $rep_orig,
						'reparto' => $reparto
				);
				
				$this->db->insert('devu', $devuelta);
					
					$rt['msj'] = 'Documento Devuelto';
					return json_encode($rt);
				}else{
					$rt['msj'] = 'No se puede desincorporar esta factura.';
				}
			}elseif(empty($enviada)) {
				$rt['msj'] = 'Debe introducir la clave autorizada';
			}else{
				$rt['msj'] = 'Clave Incorrecta';
			}
		}else{
			$rt['msj'] = 'Parametro Invalido';
		}
		return json_encode($rt);
	}




		//******************************************************************
	// Desincorpora Facturas
	//
	function desincorpora($id){
		$pdreparto=$this->datasis->traevalor('DESINREPARTO');
		if($pdreparto=='N'){
			return false;
		}	
		echo $this->_desincorpora($id);
	}

	function _desincorpora($id){
		$dbid = intval($id);
		$rt=array('status'=>'B','msj'=>'');
		if($dbid>0){
			$rowval   = $this->datasis->damerow("SELECT reparto, entregable, numero, tipo_doc, repcob FROM sfacrep WHERE id=${dbid}");
			if(empty($rowval)){
				$rt['msj'] = 'Factura no existe';
				return json_encode($rt);
			}
			$repcob   = $rowval['repcob'];
			if(!empty($repcob)){
				$rt['msj'] ='La factura no se puede desincorporar ya que fue procesada en cobranzas ('.$repcob.')';
				return json_encode($rt);
			}
			$reparto  = $rowval['reparto'];
			$entrega  = trim($rowval['entregable']);
			$dbreparto= intval($reparto);
			$tipo     = strtoupper(trim($this->datasis->dameval("SELECT tipo FROM reparto WHERE id=${dbreparto}")));
			if($tipo == 'C' || $tipo == 'P'){
				
				$this->db->where('id',$dbid);
				$this->db->update('sfacrep',array('reparto' => 0));
				$this->db->query("UPDATE reparto SET eliminadas=CONCAT_WS(',',TRIM(eliminadas),${dbid}) WHERE id=${dbreparto}");
						
	
	
				
				// Elimina del chequeo
				$this->db->query("DELETE FROM repabulto WHERE factura='".$rowval['numero']."'");
				$this->db->query("DELETE FROM repadoc WHERE documento='".$rowval['numero']."'");

				$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfacrep WHERE reparto=${dbreparto}");
				$peso    = floatval($row['peso']);
				$paradas = floatval($row['parada']);
				$cana    = floatval($row['cana']);

				$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
				FROM sfacrep   AS a
				JOIN sitems AS b ON a.id=b.id_sfac
				JOIN sinv   AS c ON b.codigoa=c.codigo
				WHERE a.reparto=${dbreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

				$this->db->where('id',$reparto);
				$this->db->update('reparto',array('peso'=>$peso, 'facturas'=>$cana, 'volumen'=>$volumen, 'paradas'=>$paradas ));

				$fnumero=$rowval['tipo_doc'].' '.$rowval['numero'];
				logusu('reparto',"Retiro factura ${fnumero} id: ${id} reparto ${reparto}");
				$rt['msj'] = 'Factura Desincorporada del reparto';
				return json_encode($rt);

			}else{
				$rt['msj'] = 'No se puede desincorporar esta factura.';
			}
		}else{
			$rt['msj'] = 'Parametro no valido.';
		}
		return json_encode($rt);
	}



	//******************************************************************
	// INCORPORA FACTURAS QUITADAS
	//
	function incorporar($idreparto,$idsfacrep){
		$idsfacrep   = intval($idsfacrep);
		$idreparto= intval($idreparto);
		$row      = $this->datasis->damerow("SELECT tipo,eliminadas FROM reparto WHERE id=${idreparto}");
		if(empty($row)){
			return false;
		}
		$repartoesta=intval($this->datasis->dameval("SELECT reparto FROM sfacrep WHERE id=${idsfacrep}"));
		if($repartoesta!=0){
			echo "La factura ya fue incorpoada en otro reparto (${repartoesta})";
			return false;
		}
		$pos=strpos($row['eliminadas'],"${idsfacrep}");
		if($row['tipo'] == 'C' && $pos!==false){
			$this->db->where('id',$idsfacrep);
			$this->db->update('sfacrep',array('reparto' => $idreparto));

			$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfacrep WHERE reparto=${idreparto}");
			$peso    = floatval($row['peso']);
			$paradas = floatval($row['parada']);
			$cana    = floatval($row['cana']);

			$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
			FROM sfacrep   AS a
			JOIN sitems AS b ON a.id=b.id_sfac
			JOIN sinv   AS c ON b.codigoa=c.codigo
			WHERE a.reparto=${idreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

			$this->db->where('id',$idreparto);
			$this->db->update('reparto',array('peso'=>$peso, 'facturas'=>$cana , 'paradas'=>$paradas, 'volumen'=>$volumen));

			logusu('reparto',"Incorporacion factura id: ${idsfacrep} reparto ${idreparto}");
			echo 'Factura incorporada';
		}else{
			echo 'Factura no incorporada en el reparto '.$row['eliminadas'].'--'.$idreparto;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdatait($id = 0){
		if($id === 0){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM reparto");
		}
		if(empty($id)) return '';
		$dbid = $this->db->escape($id);
		$grid     = $this->jqdatagrid;

		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos   = array(
				'tipo_doc', 'numero', 'fecha',  'peso', 'cod_cli', 'bultos',
				'nombre', 'vd', 'totalg', 'almacen', 'entregado', 'repcob', 'id'
			);

			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$mSQL  = "
		SELECT a.tipo_doc,a.ruta, a.numero, a.fecha,  a.peso, a.cod_cli, a.nombre, a.vd, a.totalg, a.almacen, a.entregado, a.repcob, a.bultos, a.prepara, a.id, a.pedido, b.fentrega, c.nombre codigo,
		b.link googlemap, d.nom observ
		FROM sfacrep a
		LEFT JOIN repabulto b ON a.numero = b.factura AND a.sucursal = b.sucursal
		LEFT JOIN chofer    c ON b.codigo = c.codigo
		LEFT JOIN obserent  d ON b.observ = d.id
		WHERE a.reparto=${dbid}
		GROUP BY a.numero
		${orderby}

		UNION ALL

		SELECT 'E',  a.ruta,a.nrofact numero,a.fecha,  a.peso, a.codcli_des, a.nomcli_des, NULL vd, a.total, NULL almacen, a.entregado, NULL repcob, a.cant, NULL prepara, NULL id, NULL pedido, b.fentrega,  c.nombre codigo,
		b.link googlemap, d.nom observ
		FROM encom a
		LEFT JOIN repabulto b ON a.id = b.factura
		LEFT JOIN chofer    c ON b.codigo = c.codigo
		LEFT JOIN obserent  d ON b.observ = d.id
		WHERE a.reparto=${dbid}
		GROUP BY a.id
		${orderby}

		";

		//echo $mSQL;die();

		$response = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$check  = 0;
		if(empty($id)) return false;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'Deshabilitado';
		}elseif($oper == 'edit'){

			$posibles=array('bultos','entregado');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			if(isset($data['bultos'])){
				if(!is_numeric($data['bultos'])){
					echo 'Datos invalidos';
					return false;
				}
			}

			if(strtotime($data['entregado'])<=strtotime(date('Y-m-d'))) {
	    $this->db->where('id'   , $id);
	    $this->db->update('sfacrep', $data); 
	    } else {
		echo 'La fecha de entrega debe ser menor o igual a la fecha actual';
		return false;
	    }

		}elseif($oper == 'del'){
			echo 'Deshabilitado';
		}
	}

	//******************************************************************
	// DataEdit
	//
	function dataedit(){
		$this->rapyd->load('dataedit');
		$edit = new DataEdit('', 'reparto');

		$script= '$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#retorno").datepicker({dateFormat:"dd/mm/yy"});
			$("#vehiculo").change(function (){
				var id_flota = $("#vehiculo").val();
				if(id_flota>0){
					$.ajax({
						url: "'.site_url('ajax/flotastatus').'",
						dataType: \'json\',
						type: \'POST\',
						data: {"id_flota":$("#vehiculo").val()},
						success: function(data){
							if(data.sta==1){
								$("#infoflota").text("La unidad necesita atención: "+data.nota);
								$("#vehiculo").css("background-color","red");
							}else{
								$("#vehiculo").css("background-color","");
								$("#infoflota").text("");
							}
						}
					});
				}
				actautoriza();
			});
			$("#chofer").change(function(){ actautoriza(); });

			$("#vehiculo").change();
		});

		function chchofer(){

		}

		function actautoriza(){
			var vehi = $("#vehiculo").val();
			var chof = $("#chofer").val();
			if(vehi!="" && chof!=""){
				$("#aut").show(1);
			}else{
				$("#aut").hide();
			}
		}

		function autoriza(){
			var url = \''.site_url('formatos/ver/CHOFERAUT').'/\';
			var w = window.open("'.site_url('ajax/dummy').'","ctrabajo", \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
			var fform  = document.createElement("form");
			fform.setAttribute("target", "ctrabajo");
			fform.setAttribute("method", "post");
			fform.setAttribute("action", url);

			var iinput = document.createElement("input");
			iinput.setAttribute("type", "hidden");
			iinput.setAttribute("name", "chofer");
			iinput.setAttribute("value",$("#chofer").val());
			fform.appendChild(iinput);

			var iinput2 = document.createElement("input");
			iinput2.setAttribute("type", "hidden");
			iinput2.setAttribute("name", "flota");
			iinput2.setAttribute("value",$("#vehiculo").val());
			fform.appendChild(iinput2);

			var cuerpo = document.getElementsByTagName("body")[0];
			cuerpo.appendChild(fform);
			fform.submit();
			w.focus();
			cuerpo.removeChild(fform);
		}';

		$sscript= '
		function autoriza(){
			var url = \''.site_url('formatos/ver/CHOFERAUT').'/\';
			var w = window.open("'.site_url('ajax/dummy').'","ctrabajo", \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
			var fform  = document.createElement("form");
			fform.setAttribute("target", "ctrabajo");
			fform.setAttribute("method", "post");
			fform.setAttribute("action", url);

			var iinput = document.createElement("input");
			iinput.setAttribute("type", "hidden");
			iinput.setAttribute("name", "chofer");
			iinput.setAttribute("value","'.$edit->getval('chofer').'");
			fform.appendChild(iinput);

			var iinput2 = document.createElement("input");
			iinput2.setAttribute("type", "hidden");
			iinput2.setAttribute("name", "flota");
			iinput2.setAttribute("value","'.$edit->getval('vehiculo').'");
			fform.appendChild(iinput2);

			var cuerpo = document.getElementsByTagName("body")[0];
			cuerpo.appendChild(fform);
			fform.submit();
			w.focus();
			cuerpo.removeChild(fform);
		}';

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->script($sscript,'show');
		$edit->on_save_redirect=false;
		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );

		$edit->tablafo = new containerField('tablafo','<div id="infoflota" style="font-size:1.2em;font-weight: bold;"></div>');

		$dprom  = $this->datasis->dameval('SELECT CEIL(AVG(DATEDIFF(a.entregado,a.fecha))) AS v FROM reparto AS a WHERE a.tipo="E" AND a.entregado IS NOT NULL AND a.fecha >= CURDATE() - INTERVAL 60 DAY');
		$dprom  = intval($dprom);
		if($dprom<=0) $dprom=5;
		$fdesde = date('Ymd',mktime(0, 0, 0, date('n'), date('j')-$dprom));
		$hoy    = date('Ymd');
		$arr_vehi=array();
		$mSQL="SELECT IF(SUM(b.id IS NOT NULL)=0,0,1)  AS orde, a.codigo, CONCAT_WS(' ',a.codigo,descrip,capacidad,placa) AS descrip
			FROM flota  AS a
			LEFT JOIN reparto AS b ON b.vehiculo=a.codigo AND b.tipo IN ('P','C') AND b.fecha BETWEEN ${fdesde} AND ${hoy}
			WHERE a.activo='S'
			GROUP BY a.codigo
			ORDER BY orde, descrip";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			if($row->orde==0){
				$arr_vehi['Disponibles'][$row->codigo] = (preg_match('//u', $row->descrip)? $row->descrip : utf8_encode($row->descrip));
			}else{
				$arr_vehi['Ocupados'][$row->codigo] = (preg_match('//u', $row->descrip)? $row->descrip : utf8_encode($row->descrip));
			}
		}

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->insertValue = date('Ymd');
		$edit->fecha->size =12;
		$edit->fecha->maxlength =8;
		$edit->fecha->calendar=false;


		$edit->sucursal = new dropdownField('Empresa','sucursal');
		$edit->sucursal->option('','Seleccionar');
		$edit->sucursal->option('01','Drocerca Mérida');
		$edit->sucursal->option('02','Drocerca Centro');
		$edit->sucursal->option('03','Drocerca Oriente');
		$edit->sucursal->rule='required';
		$edit->sucursal->style = 'width:300px;';


		$edit->tipocarga = new dropdownField('Tipo de Carga','tipocarga');
		$edit->tipocarga->option('','Seleccionar');
		$edit->tipocarga->option('D','Documentos');
		$edit->tipocarga->option('B','Bultos');
		$edit->tipocarga->rule='required';
		$edit->tipocarga->style = 'width:300px;';


		$edit->ruta = new dropdownField('Ruta','ruta');
		$edit->ruta->option('','Seleccionar');
		$edit->ruta->options("SELECT ruta, CONCAT_WS(' ',ruta,descrip) AS v FROM sclirut ORDER BY descrip");
		$edit->ruta->rule='required';
		$edit->ruta->style = 'width:300px;';


		$edit->vehiculo = new dropdownField('UDT en Ruta','vehiculo');
		$edit->vehiculo->option('','Seleccionar');
		$edit->vehiculo->options($arr_vehi);
		//$edit->vehiculo->options("SELECT codigo, CONCAT_WS(' ',codigo,descrip,capacidad,placa) AS v FROM flota WHERE activo='S' ORDER BY descrip");
		$edit->vehiculo->rule='required';
		$edit->vehiculo->style = 'width:300px;';


		$arr_chofer=$arr_ayud=array();
		$mSQL="SELECT SUM(b.id IS NOT NULL)  AS orde, a.codigo, TRIM(a.nombre) AS nombre, a.tipo
			FROM chofer  AS a
			LEFT JOIN reparto AS b ON a.codigo IN (b.chofer,COALESCE(b.ayudante1,b.ayudante2)) AND b.tipo IN ('P','C') AND b.fecha BETWEEN ${fdesde} AND ${hoy}
			WHERE a.tipo<>'I'
			GROUP BY a.codigo
			ORDER BY orde, a.nombre";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			if($row->tipo=='C' || $row->tipo=='B'){
				if($row->orde==0){
					$arr_chofer['Disponibles'][$row->codigo] = (preg_match('//u', $row->nombre)? $row->nombre : utf8_encode($row->nombre));
				}else{
					$arr_chofer['Ocupados'][$row->codigo] = (preg_match('//u', $row->nombre)? $row->nombre : utf8_encode($row->nombre));
				}
			}

			if($row->tipo=='A' || $row->tipo=='B'){
				if($row->orde==0){
					$arr_ayud['Disponibles'][$row->codigo] = (preg_match('//u', $row->nombre)? $row->nombre : utf8_encode($row->nombre));
				}else{
					$arr_ayud['Ocupados'][$row->codigo] = (preg_match('//u', $row->nombre)? $row->nombre : utf8_encode($row->nombre));
				}
			}
		}
		$edit->chofer = new dropdownField('Chofer '.image('listado.png','Crear autorizaci&oacute;n',array('style' => 'width:14px;cursor:pointer;','onclick'=>'autoriza();','id'=>'aut')),'chofer');
		$edit->chofer->option('','Seleccionar');
		$edit->chofer->options($arr_chofer);
		$edit->chofer->rule='required';
		$edit->chofer->style = 'width:300px;';

		$edit->ayudante1 = new dropdownField('Ayudante Chofer','ayudante1');
		$edit->ayudante1->option('','Ninguno');
		$edit->ayudante1->options($arr_ayud);
		$edit->ayudante1->style='width:300px;';

		$edit->transbordo2 = new dropdownField('UDT de Transbordo','transbordo2');
		$edit->transbordo2->option('','Seleccionar');
		$edit->transbordo2->options($arr_vehi);
		$edit->transbordo2->style = 'width:300px;';
		
		$edit->transbordo = new dropdownField('Chofer Transbordo','transbordo');
		$edit->transbordo->option('','Seleccionar');
		$edit->transbordo->options($arr_chofer);
		$edit->transbordo->style = 'width:300px;';

		$edit->ayudante2 = new dropdownField('Ayudante Transbordo','ayudante2');
		$edit->ayudante2->option('','Ninguno');
		$edit->ayudante2->options($arr_ayud);
		$edit->ayudante2->style='width:300px;';


		$edit->observa = new textareaField('Observaci&oacute;n','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 40;
		$edit->observa->rows = 2;

		$edit->estampa = new autoUpdateField('estampa' ,date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->hora    = new autoUpdateField('hora',   date('H:i:s'), date('H:i:s'));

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

	function _pre_insert($do){
		$ayudante1=$do->get('ayudante1');
		$ayudante2=$do->get('ayudante2');
		if((!empty($ayudante1) && !empty($ayudante2)) && $ayudante1==$ayudante2){
			$do->error_message_ar['pre_ins']='El primer y segundo ayudante deben ser personas diferentes';
			return false;
		}

		// Coloca por defecto el tipo
		$do->set('tipo','P');
		return true;
	}

	function _pre_update($do){
		$ayudante1=$do->get('ayudante1');
		$ayudante2=$do->get('ayudante2');
		if((!empty($ayudante1) && !empty($ayudante2)) && $ayudante1==$ayudante2){
			$do->error_message_ar['pre_upd']='El primer y segundo ayudante deben ser personas diferentes';
			return false;
		}
		return true;
	}

	function _pre_delete($do){
		$id   = intval($do->get('id'));
		$tipo = $do->get('tipo');

		$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfacrep WHERE reparto=${id}"));
		if($tipo == 'P' && $cana == 0){
			return true;
		}

		$do->error_message_ar['pre_del']='Solo puede eliminar un reparto cuando esta pendiente y no tiene facturas asociadas.';
		return false;
	}

	function _post_insert($do){
		$chofer  = $do->get('chofer');
		$vehiculo= $do->get('vehiculo');
		$fecha   = $do->get('fecha');

		$primary = implode(',',$do->pk);
		logusu($do->table,"Reparto ${primary} CREADO, Chofer: ${chofer}, Vehiculo: ${vehiculo}, Fecha: ${fecha}");
	}

	function _post_update($do){
		$chofer  = $do->get('chofer');
		$vehiculo= $do->get('vehiculo');
		$fecha   = $do->get('fecha');

		$primary =implode(',',$do->pk);
		logusu($do->table,"Reparto ${primary} MODIFICADO, Chofer: ${chofer}, Vehiculo: ${vehiculo}, Fecha: ${fecha}");
	}

	function _post_delete($do){
		$chofer  = $do->get('chofer');
		$vehiculo= $do->get('vehiculo');
		$fecha   = $do->get('fecha');

		$primary =implode(',',$do->pk);
		logusu($do->table,"Reparto ${primary} ELIMINADO, Chofer: ${chofer}, Vehiculo: ${vehiculo}, Fecha: ${fecha}");
	}

	//******************************************************************
	// C.Cobro
	//
	function ccobro($id){
		$id=intval($id);
		if($id<=0) return false;
		$tipo = $this->datasis->dameval("SELECT tipo FROM reparto WHERE id=${id}");
		if($tipo != 'F' && $tipo != 'C' && $tipo != 'E'){ echo 'Reparto no se puede cobrar con tipo '.$tipo; return false; }

		$mixto=$cheque=array();
		$mSQL="SELECT c.id, a.numero, c.tipo_doc AS tipo, a.fecha, c.monto-c.abonos AS monto,b.nombre, a.repcob,b.cliente,b.id AS sclid
			FROM sfacrep AS a
			JOIN scli AS b ON a.cod_cli=b.cliente
			JOIN smov AS c ON a.numero=c.numero AND a.transac=c.transac
			WHERE reparto=${id} AND c.monto-c.abonos>0 AND a.tipo_doc='F' AND a.repcob IN ('CH','MI')
			ORDER BY numero";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach( $query->result_array() as $row){
				$cliente =trim($row['cliente']);
				$numero  =trim($row['numero']);
				$smovid  =$row['id'];
				$tipo_doc=trim($row['tipo']);
				$sclid   =$row['sclid'];
				$repcob  =strtoupper($row['repcob']);

				$btn="<button id='b${tipo_doc}${numero}' onclick=\"selcli('${sclid}','${numero}','${tipo_doc}','${repcob}')\" class='ui-state-default ui-corner-all'>".$tipo_doc.$numero.'</button>';
				if($row['repcob']=='MI'){
					$mixto[] = $btn;
				}else{
					$cheque[]= $btn;
				}
			}
		}
		$conten = array('mixto'=>$mixto,'cheque'=>$cheque,'id'=>$id);
		$this->load->view('view_repartocc', $conten);
	}

	//Contenido de la factura
	function ajaxsfacrep($id){
		$dbid=intval($id);
		$row=$this->datasis->damerow("SELECT b.nombre,b.rifci,a.fecha FROM sfacrep AS a JOIN scli AS b ON a.cod_cli=b.cliente WHERE a.id=${dbid}");
		if(empty($row)) return false;

		echo '<p style="text-align:center"><b>Nombre</b>: ('.$row['rifci'].')  '.htmlentities(ucwords(strtolower($row['nombre']))).' <b>Fecha</b>: '.dbdate_to_human($row['fecha']).'</p>';

		if($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1'){
			$encod='ISO-8859-1';
		}else{
			$encod='UTF-8';
		}
		$mSQL="SELECT codigoa,desca,cana,b.peso*a.cana AS peso
		FROM sitems AS a
		JOIN sinv AS b ON a.codigoa=b.codigo WHERE id_sfac=${dbid} ORDER BY codigoa";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$peso=$cana=0;
			echo '<table style="font-size:1em;" align="center">';
			echo '<tr><th>C&oacute;digo</th><th>Descripci&oacute;n</th><th>Cantidad</th><th>Peso</th></tr>';
			foreach ($query->result() as $i=>$row){
				echo '<tr>';
				echo '<td style="text-align:center;background-color:#C8DAFF;font-weight:bold">'.$row->codigoa.'</td>';
				echo '<td style="text-align:left" >'.htmlentities(ucwords(strtolower($row->desca)), ENT_COMPAT | ENT_HTML401,$encod).'</td>';
				echo '<td style="text-align:right">'.nformat($row->cana).'</td>';
				echo '<td style="text-align:right">'.nformat($row->peso).'</td>';
				echo '</tr>';
				$peso += $row->peso;
				$cana += $row->cana;
			}

			echo '<tr>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td style="text-align:right">'.nformat($cana).'</td>';
			echo '<td style="text-align:right">'.nformat($peso).'</td>';
			echo '</tr>';
			echo '</table>';
		}
	}

	//Agregar Alidos
	function aliadosagg() {
		$editar = "true";

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Numero');
		$grid->params(array(
			'width'     => 15,
			'editable'  => 'false',
			'edittype'  => "'number'",
			'editrules' => '{required:true}'
			)
		);

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 15,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:7, maxlength: 20 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
//			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'left'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:54, maxlength: 80 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('570');
		$grid->setHeight('250');


		$grid->setUrlget(site_url('ventas/aliados/getdata/'));
		$grid->setUrlput(site_url('ventas/aliados/setdata/'));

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

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;
	}


	//Leyenda de choferes
	function ajaxcholeyen(){
		$mSQL="SELECT a.codigo,LOWER(a.nombre) AS nombre, 0 AS canarep FROM chofer AS a WHERE a.tipo IN ('C','B') ORDER BY a.codigo";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			echo '<table style="font-size:1em;" align="center">';
			echo '<tr><th colspan="2">Lista de Choferes</th></tr>';
			echo '<tr><th>C&oacute;digo</th><th>Nombre</th></tr>';
			foreach ($query->result() as $i=>$row){
				$ccss   = ($row->canarep>0)?'font-weight:bold':'';
				$nombre = (preg_match('//u', $row->nombre))? $row->nombre : utf8_encode($row->nombre);
				echo '<tr>';
				echo '<td style="text-align:center;background-color:#C8DAFF;font-weight:bold">'.$row->codigo.'</td>';
				echo '<td style="text-align:left;'.$ccss.'">'.htmlentities(ucwords(strtolower($nombre))).'</td>';
				echo '</tr>';
			}
			echo '</table>';
		}
	}

	//Monto pendiente
	function ajaxpen(){
		//$mSQL="SELECT a.vd ,
		//	SUM(IF(a.tipo_doc='D',-1,1)*b.cana*c.peso) AS peso,
		//	COUNT(DISTINCT a.numero) AS cana,
		//	SUM(IF(a.tipo_doc='D',-1,1)*b.tota*(1+(b.iva/100))) AS monto
		//	FROM sfacrep   AS a
		//	JOIN sitems AS b ON a.numero=b.numa AND a.tipo_doc=b.tipoa
		//	JOIN sinv   AS c ON b.codigoa=c.codigo
		//	JOIN vend   AS d ON d.vendedor=a.vd
		//	WHERE a.reparto=0 AND a.tipo_doc<>'X' AND a.entregable='S'
		//		AND a.tipo_doc='F' AND a.referen<>'P'
		//	GROUP BY a.vd";

		$mSQL="SELECT a.vd ,
			SUM(IF(a.tipo_doc='D',-1,1)*a.peso) AS peso,
			COUNT(DISTINCT a.numero) AS cana,
			SUM(IF(a.tipo_doc='D',-1,1)*a.totalg) AS monto
			FROM sfacrep   AS a
			JOIN vend   AS d ON d.vendedor=a.vd
			WHERE a.reparto=0 AND a.tipo_doc<>'X' AND a.entregable='S'
				AND a.tipo_doc='F' AND a.referen<>'P'
			GROUP BY a.vd";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			echo '<table style="font-size:1em;" align="center">';
			echo '<tr><th>Vend.</th><th>Monto</th><th>Peso</th><th>#Fac.</th>';
			if($query->num_rows() >1){
				echo '<th>Vend.</th><th>Monto</th><th>Peso</th><th>#Fac.</th>';
			}
			echo '</tr>';
			foreach ($query->result() as $i=>$row){
				$cana = intval($row->cana);
				$peso = floatval($row->peso);
				$monto= floatval($row->monto);
				if($peso<0) $peso=0;
				if($cana<0) $cana=0;
				if(!$i%2) echo '<tr>';
				echo '<td style="text-align:center;background-color:#C8DAFF;font-weight:bold">'.$row->vd.'</td>';
				echo '<td style="text-align:right">'.nformat($monto).'</td>';
				echo '<td style="text-align:right;color:#2E8B57">'.nformat($peso).'</td>';
				echo '<td style="text-align:right">'.$cana.'</td>';
				if($i%2) echo '</tr>';
			}
			if(!$i%2) echo '</tr>';
			echo '</table>';
		}
	}

	// forma de cierre de deposito
	function formatrans($id){
		$id  = intval($id);
		$reg = $this->datasis->damerow("SELECT a.chofer, a.fecha, a.peso, a.facturas, b.nombre, c.codigo, c.descrip, c.placa, a.vehiculo, a.idreparto FROM reparto AS a JOIN chofer AS b ON a.chofer=b.codigo JOIN flota AS c ON a.vehiculo=c.codigo WHERE a.tipo='C' AND a.id=${id}");
		if(empty($reg)){
			echo 'Registro no valido';
			return false;
		}
		//$idreparto= intval($reg['idreparto']);
		$dbchofer = $this->db->escape($reg['chofer']);
		$dbvehicu = $this->db->escape($reg['vehiculo']);

		$data = array(''=>'Seleccionar chofer');
		$mSQL = "SELECT codigo AS c, nombre AS v FROM chofer WHERE tipo IN ('C','B') AND codigo<>${dbchofer} ORDER BY nombre";
		$qq   = $this->db->query($mSQL);
		foreach($qq->result() as $row){
			$ind = trim($row->c);
			$data[$ind] = (preg_match('//u', $row->v))? $row->v : utf8_encode($row->v);
		}
		$fchofer = form_dropdown('chofer',$data,'','style="width:250px"');

		$data = array(''=>'Seleccionar vehiculo');
		$mSQL = "SELECT codigo AS c, CONCAT_WS(' ',codigo,descrip,capacidad,placa) AS v FROM flota WHERE codigo<>${dbvehicu} ORDER BY descrip";
		$qq   = $this->db->query($mSQL);
		foreach($qq->result() as $row){
			$ind = trim($row->c);
			$data[$ind] = (preg_match('//u', $row->v))? $row->v : utf8_encode($row->v);;
		}
		$fvehi = form_dropdown('vehiculo',$data,'','style="width:250px"');

		$data = array(''=>'Seleccionar ayudante');
		$mSQL = 'SELECT codigo AS c, nombre AS v FROM chofer WHERE tipo IN (\'A\',\'B\') ORDER BY nombre';
		$qq   = $this->db->query($mSQL);
		foreach($qq->result() as $row){
			$ind = trim($row->c);
			$data[$ind] = (preg_match('//u', $row->v))? $row->v : utf8_encode($row->v);;
		}
		$fay1 = form_dropdown('ayudante1',$data,'','style="width:250px"');
		$fay2 = form_dropdown('ayudante2',$data,'','style="width:250px"');

		$salida = '
			<script type="text/javascript">
				$("#aceptados").jqGrid({
					datatype: "local",
					height: 190,
					colNames:["id","Tipo","Numero","Fecha", "Peso"],
					colModel:[
						{name:"id",       index:"id",       width:10, hidden:true},
						{name:"tipo_doc", index:"tipo_doc", width:40},
						{name:"numero",   index:"numero",   width:90},
						{name:"fecha",    index:"fecha",    width:90},
						{name:"peso",     index:"peso",     width:80, align:"right"},
					],
					multiselect: true,
					gridComplete: function() {
						$(".cbox").trigger("click");
					},
					onSelectRow: sumadepo,
					onSelectAll: sumadepo
				});

				var mlista =';
		$mSQL = "SELECT a.id, a.tipo_doc, a.numero, a.peso, a.fecha FROM sfacrep AS a WHERE a.tipo_doc='F' AND a.reparto=${id} AND (a.repcob='' OR a.repcob IS NULL) ORDER BY numero";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$data=array();
			foreach($query->result() as $row){
				$data[]=$row;
			}
			$salida .= json_encode($data).";\n";
		}else{
			$salida .= "[];\n";
		}
		$salida .= '
			for(var i=0;i<=mlista.length;i++) $("#aceptados").jqGrid(\'addRowData\',i+1,mlista[i]);

			$("#ffecha").datepicker({dateFormat:"dd/mm/yy"});

			function sumadepo(){
				var grid = $("#aceptados");
				var s;
				var total = 0;
				var meco = "";
				var rowcells=new Array();
				s = grid.getGridParam(\'selarrrow\');
				$("#fsele").html("");
				if(s.length){
					for(var i=0; i<s.length; i++){
						var entirerow = grid.jqGrid(\'getRowData\',s[i]);
						total += Number(entirerow["peso"]);
						meco = meco+entirerow["id"]+",";
					}
					total = Math.round(total*100)/100;
					$("#grantotal").html(nformat(total,2));
					$("input#fsele").val(meco);
					$("input#fmonto").val(total);
					montotal = total;
				}else{
					total = 0;
					$("#grantotal").html(" "+nformat(total,2));
					$("input#fsele").val("");
					$("input#fmonto").val(total);
					montotal = total;
				}

			};
		</script>

		<h1 style="text-align:center;margin:0;padding:0">Transbordo del reparto Nro. '.$id.' de fecha '.dbdate_to_human($reg['fecha']).'</h1>
		<p style="text-align:center;font-size:12px;">Chofer: <b>'.$reg['chofer'].'-'.$reg['nombre'].'</b></p>
		<form id="transforma">
			'.$fchofer.$fvehi.'<br />'.$fay1.$fay2.'
			<input id="fsele"      name="fsele"      type="hidden" />
			<input id="fidreparto" name="fidreparto" type="hidden" value="'.$id.'" />
		</form>
		<br>
		<center><table id="aceptados"><table></center>
		<table width="80%">
		<td>Peso total: <div style="font-size:20px;font-weight:bold">'.nformat($reg['peso']).'</div></td>
		<td style="text-align:right">Peso transbordado:<div id="grantotal" style="font-size:20px;font-weight:bold">0.00</div>
		</td></table>';
		echo $salida;
	}

	function creatransbor(){
		$chofer = $this->input->post('chofer');
		$vehic  = $this->input->post('vehiculo');
		$ayud1  = $this->input->post('ayudante1');
		$ayud2  = $this->input->post('ayudante2');
		$ids    = $this->input->post('fsele');
		$idreparto = intval($this->input->post('fidreparto'));
		$dbchofer  = $this->db->escape($chofer);
		$dbvehic   = $this->db->escape($vehic);

		$rt = array('status'=>'E','numero'=>'','mensaje'=>'');
		if(empty($chofer) || empty($vehic) || $idreparto<=0){
			$rt['mensaje']= 'Faltan campos obligatorios';
			echo json_encode($rt);
			return false;
		}

		$c = $this->datasis->dameval("SELECT COUNT(*) AS v FROM reparto WHERE id=${idreparto}");
		$c = intval($c);
		if($c<=0){
			$rt['mensaje']= 'Reparto no valido';
			echo json_encode($rt);
			return false;
		}

		$c = $this->datasis->dameval("SELECT COUNT(*) AS v FROM chofer WHERE codigo=${dbchofer}");
		$c = intval($c);
		if($c<=0){
			$rt['mensaje']= 'Chofer no valido';
			echo json_encode($rt);
			return false;
		}

		$c = $this->datasis->dameval("SELECT COUNT(*) AS v FROM flota WHERE codigo=${dbvehic}");
		$c = intval($c);
		if($c<=0){
			$rt['mensaje']= 'Vehiculo no valido';
			echo json_encode($rt);
			return false;
		}

		if(preg_match("/^([0-9]+,?)+$/", $ids)>0){
			if(substr($ids,-1)==','){ $ids = substr($ids,0,-1); }
		}else{
			$rt['mensaje']= 'Debe seleccionar algunas facturas';
			echo json_encode($rt);
			return false;
		}

		//Determina el reparto origen
		$orgreparto = $this->datasis->dameval("SELECT orgidreparto FROM reparto WHERE id=${idreparto}");
		$orgreparto = intval($orgreparto);
		if($orgreparto<=0){
			$orgreparto=$idreparto;
			for($i=0; $i<=10; $i++){
				$idrep = $this->datasis->dameval("SELECT idreparto FROM reparto WHERE id=${orgreparto}");
				$idrep = intval($idrep);
				if($idrep==0){
					break;
				}
				$orgreparto=$idrep;
			}
		}

		$estampa = date('Ymd');
		$hora    = date('H:i:s');
		$usuario = $this->secu->usuario();

		$mSQL = "SELECT COUNT(*) AS cana, COUNT(DISTINCT cod_cli) AS paradas, SUM(peso) AS peso FROM sfacrep WHERE id IN (${ids}) AND reparto=${idreparto}";
		$rowval= $this->datasis->damerow($mSQL);
		if(!empty($rowval)){
			$facturas= $rowval['cana'];
			$paradas = $rowval['paradas'];
			$peso    = $rowval['peso'];
			$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
			FROM sfacrep   AS a
			JOIN sitems AS b ON a.id=b.id_sfac
			JOIN sinv   AS c ON b.codigoa=c.codigo
			WHERE a.reparto=${idreparto} AND a.id IN (${ids}) AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));
		}else{
			$rt['mensaje']= 'Debe seleccionar facturas validas';
			echo json_encode($rt);
			return false;
		}

		$fecha = date('Y-m-d');
		$data=array();
		$data['tipo']       ='C';
		$data['fecha']      =$fecha;
		$data['chofer']     =$chofer;
		$data['ayudante1']  =$ayud1;
		$data['ayudante2']  =$ayud2;
		$data['vehiculo']   =$vehic;
		$data['observa']    ='Transbordo del reparto '.$idreparto;
		$data['peso']       =$peso;
		$data['facturas']   =$facturas;
		$data['paradas']    =$paradas;
		$data['carga']      =$fecha;
		$data['volumen']    =$volumen;
		$data['tcarga']     ="${fecha} ${hora}";
		$data['estampa']    =$estampa;
		$data['usuario']    =$usuario;
		$data['hora']       =$hora;
		$data['idreparto']  =$idreparto;
		$data['orgidreparto']=$orgreparto;
		$this->db->insert('reparto',$data);
		$id = $this->db->insert_id();

		$mSQL = "UPDATE sfacrep SET reparto=${id} WHERE id IN (${ids}) AND reparto=${idreparto}";
		$this->db->simple_query($mSQL);

		//Ajusta los valores del reparto anterior
		$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfacrep WHERE reparto=${idreparto}");
		$peso    = floatval($row['peso']);
		$paradas = floatval($row['parada']);
		$cana    = floatval($row['cana']);

		$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
		FROM sfacrep   AS a
		JOIN sitems AS b ON a.id=b.id_sfac
		JOIN sinv   AS c ON b.codigoa=c.codigo
		WHERE a.reparto=${idreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

		$this->db->where('id',$idreparto);
		$this->db->update('reparto',array('peso'=>$peso, 'facturas'=>$cana, 'volumen'=>$volumen, 'paradas'=>$paradas));
		//Fin del ajuste

		$rt['status'] = 'G';
		$rt['mensaje']= 'Transbordo realizado';
		echo json_encode($rt);
		logusu('reparto',"Transbordo ${id} creado del reparto ${idreparto}, reparto origen: ${orgreparto}, facturas: ${facturas}, peso: ${peso}");
		return true;
	}

	function dataobser(){
		$this->instalar();
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('ID');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false',
			'hidden' => 'true'
		));

		$grid->addField('nom');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('300');
		$grid->setHeight('240');

		$grid->setUrlget(site_url('ventas/repaliado/getdataobser/'));
		$grid->setUrlput(site_url('ventas/repaliado/setdataobser/'));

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
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'",{edit:true, add:true});
		/*$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');*/
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	function getdataobser(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('obserent');

		$response   = $grid->getData('obserent', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	function setdataobser(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM obserent WHERE id=".$this->db->escape($id));
				if ( $check == 0 ){
					$this->db->insert('obserent', $data);
					echo "Registro Agregado";

					logusu('obserent',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {

			$posibles=array('nom');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}
			$this->db->where('id', $id);
			$this->db->update('obserent', $data);
			logusu('obserent',"parametro id:${id} MODIFICADO");
			echo "Parametro Modificado";

		} elseif($oper == 'del') {
			//$meco = $this->datasis->dameval("SELECT $mcodp FROM gudt WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM gudt WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM obserent WHERE id=$id ");
				logusu('obserent',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	function guiatrans() { 
		$html='<head><link rel="stylesheet" href="../../assets/css/w3.css?2"><script src="../../assets/js/sweetalert.min.js"> </script></head><div class="w3-center"><br>';
		$bd=$this->db->query("SELECT codigo, nombre FROm chofer ORDER BY nombre")->result();

		$html.='
		<table class="w3-table-all w3-hoverable w3-center">
		<tr>
		<td class="w3-barras">Chofer:</td>
		<td><select class="w3-select" id="guiatrans_chofer">
		<option value="" daisabled selected>Seleccione</option>';
		foreach ($bd as $dt) { $html.='<option value="'.$dt->codigo.'">'.$dt->nombre.'</option>'; }
		$html.='</select></td>
		</tr>
		</table><br>
		<input type="submit" onclick="guiatrans()" class="w3-button w3-green w3-hover-white w3-border w3-border-green w3-round-xxlarge" value="Imprimir">
		<script>
		function guiatrans(){
			var chofer=document.getElementById(\'guiatrans_chofer\').value;
			if(chofer==\'\' || chofer==null){ swal(\';(\',\'Seleccione al Chofer\',\'error\'); return false; }
			window.open(\''.site_url('formatos/ver/GUIATRANS').'/\'+chofer,\'_blank\',\'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
		}
		</script>
		';

		echo $html;
		
	}
	//******************************************************************
	// Notificar por Correo
	function mailnoti($id){
		$rt = array(
			'status' => 'B',
			'msj'=> 'Error'
		);
		$forma    = 'ENTREGA';

		if(!empty($id)){
			$vforma = $this->datasis->damereg('SELECT * FROM fcorreo WHERE nombre='.$this->db->escape($forma));
			if (empty($vforma)){
				$rt['msj'] = 'Formato de correo no encontrado '.$forma;
				echo json_encode($rt);
				return;
			}
			$mSQL = $vforma['consulta1'];
			$mSQL = str_replace('<#id#>', $id ,$mSQL);
		}else{
			$mSQL = '
			SELECT a.id
			FROM sfacrep a
			JOIN scli b ON a.aliado = b.cliente
			WHERE b.email<>"" 
			AND b.email IS NOT NULL 
			AND a.entregado >= DATE_ADD(CURDATE(), INTERVAL -3 DAY)
			AND a.envmail = "N"';
		}

		$query = $this->db->query($mSQL);
		//$i = $query->num_rows();
		$i = 0;
		if($query->num_rows() > 0){
			$mSQL = $vforma['consulta2'];
			foreach($query->result() as $row){
				$i++;
				$this->datasis->mandaemail( $row->id, $forma, $mSQL, array() );
				$this->db->query('UPDATE sfacrep SET envmail="S" WHERE id IN ('.$row->id.')');
				$this->db->query('UPDATE encom   SET envmail="S" WHERE id IN ('.$row->id.')');
			}
			$rt = array('status'=>'A','msj'=>'Correos enviados, total: '.$i);

		} else{
			$rt['msj'] = 'No hay entregas por notificar';
		}
		return json_encode($rt);
	}

	//******************************************************************
	//
	function instalar(){
		$this->db->query('UPDATE sfacrep SET reparto=0 WHERE reparto IS NULL');

		if(!$this->db->table_exists('sfacrep')){
			$mSQL="
			CREATE TABLE sfacrep (
				 tipo_doc    VARCHAR(2) NOT NULL DEFAULT '',
				 aliado      VARCHAR(5) NOT NULL DEFAULT '0',
				 numero      VARCHAR(8) NOT NULL DEFAULT '',
				 fecha       DATE       NOT NULL DEFAULT '0000-00-00',
				 vence       DATE           NULL DEFAULT NULL,
				 vd          VARCHAR(5)     NULL DEFAULT NULL,
				 cod_cli     VARCHAR(5)     NULL DEFAULT NULL,
				 sclisucu    INT(11)        NULL DEFAULT NULL,
				 rifci       VARCHAR(13)    NULL DEFAULT NULL,
				 nombre      VARCHAR(40)    NULL DEFAULT NULL,
				 direc       VARCHAR(40)    NULL DEFAULT NULL,
				 dire1       VARCHAR(40)    NULL DEFAULT NULL,
				 orden       VARCHAR(10)    NULL DEFAULT NULL,
				 referen     CHAR(1)        NULL DEFAULT NULL,
				 iva         DECIMAL(19,2)  NULL DEFAULT NULL,
				 inicial     DECIMAL(19,2)  NULL DEFAULT NULL,
				 totals      DECIMAL(19,2)  NULL DEFAULT NULL,
				 totalg      DECIMAL(19,2)  NULL DEFAULT NULL,
				 status      CHAR(1)        NULL DEFAULT NULL,
				 observa     VARCHAR(50)    NULL DEFAULT NULL,
				 observ1     VARCHAR(50)    NULL DEFAULT NULL,
				 devolu      DECIMAL(19,2)  NULL DEFAULT NULL,
				 cajero      VARCHAR(5)     NULL DEFAULT NULL,
				 almacen     VARCHAR(4)     NULL DEFAULT NULL,
				 peso        DECIMAL(19,2)  NULL DEFAULT NULL,
				 factura     VARCHAR(8)     NULL DEFAULT NULL,
				 pedido      VARCHAR(8)     NULL DEFAULT NULL,
				 usuario     VARCHAR(12)    NULL DEFAULT NULL,
				 estampa     DATE           NULL DEFAULT NULL,
				 hora        VARCHAR(5)     NULL DEFAULT NULL,
				 transac     VARCHAR(8)     NULL DEFAULT NULL,
				 nfiscal     VARCHAR(50)    NULL DEFAULT NULL,
				 zona        VARCHAR(8)     NULL DEFAULT NULL,
				 ciudad      VARCHAR(40)    NULL DEFAULT NULL,
				 comision    DECIMAL(19,2)  NULL DEFAULT NULL,
				 pagada      DATE           NULL DEFAULT NULL,
				 sepago      CHAR(1)    NOT NULL DEFAULT 'N',
				 dias        DECIMAL(8,2)   NULL DEFAULT '0.00',
				 fpago       DATE           NULL DEFAULT '0000-00-00',
				 comical     DECIMAL(19,2)  NULL DEFAULT '0.00',
				 exento      DECIMAL(19,2)  NULL DEFAULT NULL,
				 tasa        DECIMAL(19,2)  NULL DEFAULT NULL,
				 reducida    DECIMAL(19,2)  NULL DEFAULT NULL,
				 sobretasa   DECIMAL(19,2)  NULL DEFAULT NULL,
				 montasa     DECIMAL(19,2)  NULL DEFAULT NULL,
				 monredu     DECIMAL(19,2)  NULL DEFAULT NULL,
				 monadic     DECIMAL(19,2)  NULL DEFAULT NULL,
				 notcred     DECIMAL(19,2)  NULL DEFAULT NULL,
				 fentrega    DATE           NULL DEFAULT NULL,
				 fpagom      DATE           NULL DEFAULT NULL,
				 fdespacha   DATE           NULL DEFAULT NULL,
				 udespacha   VARCHAR(12)    NULL DEFAULT NULL,
				 numarma     VARCHAR(8)     NULL DEFAULT NULL,
				 maqfiscal   VARCHAR(20)    NULL DEFAULT NULL,
				 dmaqfiscal  VARCHAR(20)    NULL DEFAULT NULL,
				 nromanual   VARCHAR(14)    NULL DEFAULT NULL,
				 fmanual     DATE           NULL DEFAULT NULL,
				 reiva       DECIMAL(19,2)  NULL DEFAULT NULL,
				 creiva      VARCHAR(20)    NULL DEFAULT NULL,
				 freiva      DATE           NULL DEFAULT NULL,
				 ereiva      DATE           NULL DEFAULT NULL,
				 vexenta     CHAR(1)        NULL DEFAULT 'N',
				 id          INT(11)    NOT NULL AUTO_INCREMENT,
				 certificado VARCHAR(32)    NULL DEFAULT NULL COMMENT 'Certificado de exencion de IVA',
				 maestra     CHAR(8)        NULL DEFAULT NULL,
				 entregado   DATETIME       NULL DEFAULT NULL,
				 comiadi     DECIMAL(10,2)  NULL DEFAULT '0.00',
				 upago       INT(10)        NULL DEFAULT NULL,
				 manual      VARCHAR(50)    NULL DEFAULT 'N',
				 reparto     INT(11)        NULL DEFAULT NULL,
				 embalada    CHAR(1)        NULL DEFAULT 'N',
				 fembalada   DATETIME       NULL DEFAULT NULL,
				 rcobro      INT(11)        NULL DEFAULT '0',
				 descuento   DECIMAL(10,2)  NULL DEFAULT '0.00',
				 descu1      DECIMAL(10,2)  NULL DEFAULT '0.00',
				 descu2      DECIMAL(10,2)  NULL DEFAULT '0.00',
				 descu3      DECIMAL(10,2)  NULL DEFAULT '0.00',
				 pagacon     DECIMAL(10,2)  NULL DEFAULT '0.00',
				 sprv        VARCHAR(5)     NULL DEFAULT NULL,
				 basecomi    DECIMAL(17,2)  NULL DEFAULT '0.00',
				 repcob      CHAR(2)        NULL DEFAULT NULL COMMENT 'Cobro en reparto',
				 bultos      INT(10)        NULL DEFAULT '1',
				 entregable  CHAR(1)        NULL DEFAULT 'S' COMMENT 'Si la factura se puede entregar o repartir',
				 spre        VARCHAR(8)     NULL DEFAULT '',
				 prepara     VARCHAR(1)     NULL DEFAULT 'N',
				 imprepa     VARCHAR(1)     NULL DEFAULT 'N',
				 totalcana   DECIMAL(13,3)  NULL DEFAULT '0.000',
				 renglones   INT(11)        NULL DEFAULT '0',
				 reduiva     DECIMAL(19,2)  NULL DEFAULT '0.00',
				 rebamonto   DECIMAL(17,2)  NULL DEFAULT '0.00',
				 fprepa      DATETIME       NULL DEFAULT NULL COMMENT 'Hora de Preparacion',
				 fimpre      DATETIME       NULL DEFAULT NULL COMMENT 'Hora de impresion de hoja de picking',
				 moneda      VARCHAR(3)     NULL DEFAULT NULL,
				 cambio      DECIMAL(18,2)  NULL DEFAULT NULL,
				 dolar       DECIMAL(18,4)  NULL DEFAULT '0.0000',
				 dolarcambio DECIMAL(18,4)  NULL DEFAULT '0.0000',
				 guia       VARCHAR(50)     NULL DEFAULT NULL COMMENT 'Guia de traslado',
				 unidades   INT(11)         NULL DEFAULT '0' COMMENT 'Cantidad de unidades',
				 envmail    CHAR(1)         NULL DEFAULT 'N' COMMENT 'Si se envio por email',
				 tipofac    CHAR(1)         NULL DEFAULT 'I' COMMENT 'Tipo de factura Inv, Serv, Mix',
				 snteu      VARCHAR(8)      NULL DEFAULT NULL COMMENT 'Numero de NE parcial o unica',
				 comidoc    VARCHAR(8)      NULL DEFAULT NULL COMMENT 'Relacion de Pago de Comisiones',
				 ivad       DECIMAL(19,4)   NULL COMMENT 'IVA dolar',
				 iniciald   DECIMAL(19,4)   NULL COMMENT 'Inicial dolar',
				 totalsd    DECIMAL(19,4)   NULL COMMENT 'Subtotal dolar',
				 totalgd    DECIMAL(19,4)   NULL COMMENT 'Total dolar',
				 comicald   DECIMAL(19,4)   NULL COMMENT 'Comision dolar',
				 exentod    DECIMAL(19,4)   NULL COMMENT 'Exento dolar',
				 tasad      DECIMAL(19,4)   NULL COMMENT 'Tasa dolar',
				 reducidad  DECIMAL(19,4)   NULL COMMENT 'Reducida dolar',
				 sobretasad DECIMAL(19,4)   NULL COMMENT 'Sobre tasa dolar',
				 montasad   DECIMAL(19,4)   NULL COMMENT 'Montasa dolar',
				 monredud   DECIMAL(19,4)   NULL COMMENT 'Monredu dolar',
				 monadicd   DECIMAL(19,4)   NULL COMMENT 'Monadic dolar',
				 reivad     DECIMAL(19,4)   NULL COMMENT 'Retencion IVA dolar',
				 comiadid   DECIMAL(19,4)   NULL COMMENT 'Comision adicional dolar',
				 pagacond   DECIMAL(19,4)   NULL COMMENT 'Pagacon dolar',
				 basecomid  DECIMAL(19,4)   NULL COMMENT 'Base comision dolar',
				 fprevisada CHAR(1)         NULL DEFAULT 'N',
				 rep_orig   INT(11)         NULL DEFAULT NULL,
				 ruta       VARCHAR(5)      NULL DEFAULT NULL,
				PRIMARY KEY (id),
				UNIQUE INDEX numero (tipo_doc, numero, aliado),
				INDEX fecha (fecha),
				INDEX cliente (cod_cli),
				INDEX transaccion (`transac),
				INDEX pedido (pedido),
				INDEX sepago (sepago),
				INDEX maestra (maestra),
				INDEX factura (factura),
				INDEX reparto (reparto),
				INDEX snte (snteu)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
		
		$campos=$this->db->list_fields('sfacrep');
		if(!in_array('sucursal',$campos)){
			$mSQL="ALTER TABLE `sfacrep` ADD COLUMN `sucursal` varchar(20) NULL DEFAULT ''";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('reparto')){
			$mSQL="CREATE TABLE reparto (
				id         INT(11) NOT   NULL AUTO_INCREMENT,
				tipo       CHAR(1) NOT   NULL              COMMENT 'Tipo Pendiente, Cargado, Despachado, Finalizado, Anulado',
				fecha      DATE          NULL DEFAULT NULL COMMENT 'Fecha de Despacho',
				retorno    DATE          NULL DEFAULT NULL COMMENT 'Fecha que regresa',
				chofer     CHAR(5)       NULL DEFAULT NULL COMMENT 'Chofer tabla chofer',
				vehiculo   CHAR(10)      NULL DEFAULT NULL COMMENT 'Vehiculo => flota',
				observa    TEXT          NULL,
				peso       DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Peso total',
				factura    INT(11)       NULL DEFAULT NULL COMMENT 'Nro de Faturas',
				carga      DATE          NULL DEFAULT NULL COMMENT 'Carga el Reparto',
				entregado  DATE          NULL DEFAULT NULL COMMENT 'Entregado al Cliente',
				facturas   INT(11)       NULL DEFAULT NULL COMMENT 'Nro de Faturas',
				bultos   INT(11)         NULL DEFAULT 		'0'	COMMENT 'Bultos Totales',
				numcli   INT(11)         NULL DEFAULT NULL COMMENT 'Total Clientes',
				estampa    DATETIME      NULL DEFAULT NULL,
				usuario    CHAR(12)      NULL DEFAULT NULL,
				hora       CHAR(8)       NULL DEFAULT NULL,
				eliminadas VARCHAR(200)  NULL DEFAULT '',
				volumen    DECIMAL(10,2) NULL DEFAULT '0.00',
				paradas    INT(11)  NULL DEFAULT '0',
				tcierre    DATETIME NULL DEFAULT NULL,
				monto      DECIMAL(20,2) NULL DEFAULT '0.00' COMMENT 'Monto recibido',
				razon      TEXT NULL COMMENT 'razon por la que se anulo',
				PRIMARY KEY (id)
			)
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('reparto');
		if(!in_array('tcierre',$campos)){
			$mSQL="ALTER TABLE `reparto` CHANGE COLUMN `estampa` `estampa` DATETIME NULL DEFAULT NULL AFTER `entregado`;";
			$this->db->simple_query($mSQL);
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `tcierre` DATETIME NULL DEFAULT NULL";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('eliminadas',$campos)){
			$mSQL="ALTER TABLE reparto ADD COLUMN eliminadas varchar(200) NULL DEFAULT ''";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('ruta',$campos)){
			$mSQL="ALTER TABLE reparto ADD COLUMN ruta varchar(5) NULL DEFAULT ''";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('ayudante3',$campos)){
			$mSQL="ALTER TABLE reparto ADD COLUMN ayudante3 char(5) NULL DEFAULT ''";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('razon',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `razon` TEXT NULL DEFAULT NULL COMMENT 'razon por la que se anulo'";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('volumen',$campos)){
			$mSQL="ALTER TABLE `reparto`
			ADD COLUMN `volumen` DECIMAL(10,2) NULL DEFAULT '0' AFTER `eliminadas`,
			ADD COLUMN `paradas` INT(11) NULL DEFAULT '0' AFTER `volumen`";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('monto',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `monto` DECIMAL(12,2) NULL DEFAULT '0' COMMENT 'Monto recibido' AFTER `tcierre`";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('bultos',$campos)){
			$mSQL="ALTER TABLE reparto ADD COLUMN bultos INT(11) NULL DEFAULT '0' COMMENT 'Bultos Totales' ";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('entregado',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `entregado` DATE NULL DEFAULT NULL AFTER `carga`;";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('carga',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `carga` DATE NULL DEFAULT NULL AFTER `facturas`";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('tcarga',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `tcarga` DATETIME NULL DEFAULT NULL";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('tentregado',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `tentregado` DATETIME NULL DEFAULT NULL AFTER `tcarga`";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('interno',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `interno` INT(10) NULL DEFAULT NULL COMMET";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('transbordo',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `transbordo` VARCHAR(10) NULL DEFAULT NULL AFTER `vehiculo`";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('transbordo2',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `transbordo2` VARCHAR(10) NULL DEFAULT NULL AFTER `transbordo`";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('ayudante1',$campos)){
			$mSQL="ALTER TABLE `reparto`
				ADD COLUMN `ayudante1` CHAR(5) NULL DEFAULT NULL AFTER `chofer`,
				ADD COLUMN `ayudante2` CHAR(5) NULL DEFAULT NULL AFTER `ayudante1`";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('guiam',$campos)){
			$mSQL="ALTER TABLE reparto ADD COLUMN guiam VARCHAR(50) NULL DEFAULT NULL";
			$this->db->simple_query($mSQL);
		}
		
		if(!in_array('idreparto',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `idreparto` INT(11) NULL DEFAULT NULL COMMENT 'Transbordo' AFTER `tcarga`,
			ADD INDEX chofer (chofer),
			ADD INDEX vehiculo (vehiculo)";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('orgidreparto',$campos)){
			$mSQL="ALTER TABLE `reparto`
			ADD COLUMN `orgidreparto` INT(11) NULL DEFAULT NULL COMMENT 'Reparto originario' AFTER `idreparto`;";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('reparto');
		if(!in_array('sucursal',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `sucursal` varchar(20) NULL DEFAULT ''";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('tipocarga',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `tipocarga` char(1) NULL DEFAULT NULL COMMENT 'Tipo de Reparto D solo Documentos B con Bultos'";
			$this->db->simple_query($mSQL);
		}

		
		//Campos en flota
		$campos=$this->db->list_fields('flota');
		if(!in_array('volumen',$campos)){
			$mSQL="ALTER TABLE `flota`
			ADD COLUMN `volumen` DECIMAL(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Capacidad volumetrica' AFTER `capacidad`,
			ADD COLUMN `paradas` INT NOT NULL DEFAULT '0.00' COMMENT 'Cantidad de paradas por reparto' AFTER `volumen`";
			$this->db->query($mSQL);
		}


		if(!$this->db->table_exists('repabulto')){
			$mSQL="
			CREATE TABLE repabulto (
				id        INT(11) NOT NULL AUTO_INCREMENT,
				fecha     DATE        NULL DEFAULT NULL COMMENT 'Fecha de Despacho',
				reparto   INT(11)     NULL DEFAULT NULL COMMENT 'Reparto',
				pedido    VARCHAR(8)  NULL DEFAULT NULL COMMENT 'Nro Pedido',
				factura   VARCHAR(8)  NULL DEFAULT NULL COMMENT 'Nro de Faturas',
				bulto     VARCHAR(2)  NULL DEFAULT NULL COMMENT 'Nro de Bulto',
				preparada DATETIME    NULL DEFAULT NULL COMMENT 'Momento de registro',
				camion    DATETIME    NULL DEFAULT NULL COMMENT 'Momento de montada al camion',
				usuario1  CHAR(12)    NULL DEFAULT NULL COMMENT 'Usuario prepara',
				usuario2  CHAR(12)    NULL DEFAULT NULL COMMENT 'Usuario de Camion',
				PRIMARY KEY   (id),
				INDEX fecha   (fecha),
				INDEX reparto (reparto),
				INDEX pedido  (pedido),
				INDEX factura (factura)
			)
			ENGINE=MyISAM;";
			$this->db->query($mSQL);
		}

		//Campos en repabulto
		$campos=$this->db->list_fields('repabulto');
		if(!in_array('documento',$campos)) $this->db->query("ALTER TABLE repabulto ADD COLUMN documento VARCHAR(10) NULL DEFAULT NULL COMMENT 'Numero de Documento' AFTER usuario2");
		if(!in_array('sucursal', $campos)) $this->db->query("ALTER TABLE repabulto ADD COLUMN sucursal  VARCHAR(2)  NULL DEFAULT NULL COMMENT 'Sucursal' AFTER reparto");

		if(!$this->db->table_exists('repadoc')){
			$mSQL="
			CREATE TABLE repadoc (
				id         INT(11) NOT NULL AUTO_INCREMENT,
				fecha      DATE        NULL DEFAULT NULL,
				reparto    INT(11)     NULL DEFAULT '0',
				documento  VARCHAR(8)  NULL DEFAULT NULL,
				preparada  DATETIME    NULL DEFAULT NULL,
				usuario1   VARCHAR(12) NULL DEFAULT NULL,
				UNIQUE INDEX id (id)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('repatrans')){
			$mSQL="
			CREATE TABLE repatrans (
				id         INT(11)  NOT NULL AUTO_INCREMENT,
				fecha      DATE         NULL DEFAULT NULL COMMENT 'Fecha de Despacho',
				reparto    INT(11)      NULL DEFAULT NULL COMMENT 'Reparto',
				sucursal   VARCHAR(2)   NULL DEFAULT NULL COMMENT 'Sucursal',
				pedido     VARCHAR(8)   NULL DEFAULT NULL COMMENT 'Nro Pedido',
				factura    VARCHAR(8)   NULL DEFAULT NULL COMMENT 'Nro de Faturas',
				bulto      VARCHAR(2)   NULL DEFAULT NULL COMMENT 'Nro de Bulto',
				preparada  DATETIME     NULL DEFAULT NULL COMMENT 'Momento de registro',
				camion     DATETIME     NULL DEFAULT NULL COMMENT 'Momento de montada al camion',
				usuario1   CHAR(12)     NULL DEFAULT NULL COMMENT 'Usuario prepara',
				usuario2   CHAR(12)     NULL DEFAULT NULL COMMENT 'Usuario de Camion',
				documento  VARCHAR(10)  NULL DEFAULT NULL COMMENT 'Numero de Documento',
				fentrega   DATETIME     NULL DEFAULT NULL,
				codigo     VARCHAR(15)  NULL DEFAULT NULL,
				googlemap  VARCHAR(100) NULL DEFAULT NULL,
				transbordo DATETIME     NULL DEFAULT NULL,
				codigotras VARCHAR(15)  NULL DEFAULT NULL,
				conting    CHAR(1)      NULL DEFAULT NULL,
				observ     VARCHAR(100) NULL DEFAULT NULL,
			PRIMARY KEY   (id),
			INDEX fecha   (fecha),
			INDEX reparto (reparto),
			INDEX pedido  (pedido),
			INDEX factura (factura)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		//Campos en repadoc
		$campos=$this->db->list_fields('repadoc');
		if(!in_array('camion',  $campos)) $this->db->query("ALTER TABLE repadoc ADD COLUMN camion   DATETIME   NULL DEFAULT NULL COMMENT 'Momento de montada al camion' AFTER preparada");
		if(!in_array('usuario2',$campos)) $this->db->query("ALTER TABLE repadoc ADD COLUMN usuario2 CHAR(12)   NULL DEFAULT NULL COMMENT 'Usuario de Camion' AFTER usuario1");
		if(!in_array('sucur',   $campos)) $this->db->query("ALTER TABLE repadoc ADD COLUMN sucur    CHAR(2)    NULL DEFAULT NULL COMMENT 'Sucursal traida de valores' AFTER reparto");
		if(!in_array('tipo_doc',$campos)) $this->db->query("ALTER TABLE repadoc ADD COLUMN tipo_doc VARCHAR(2) NULL DEFAULT NULL COMMENT 'Tipo de Documento' AFTER sucur");
			
		if(!$this->db->table_exists('prep')){
			$mSQL="
			CREATE TABLE prep (
				 numero     VARCHAR(8) NOT NULL DEFAULT '',
				 fecha      DATE           NULL DEFAULT '0000-00-00',
				 vence      DATE           NULL DEFAULT NULL,
				 vd         CHAR(5)        NULL DEFAULT NULL,
				 cod_cli    CHAR(5)        NULL DEFAULT NULL,
				 rifci      VARCHAR(13)    NULL DEFAULT NULL,
				 nombre     VARCHAR(40)    NULL DEFAULT NULL,
				 direc      VARCHAR(40)    NULL DEFAULT NULL,
				 dire1      VARCHAR(40)    NULL DEFAULT NULL,
				 referen    VARCHAR(12)    NULL DEFAULT NULL,
				 totals     DECIMAL(18,2)  NULL DEFAULT NULL,
				 iva        DECIMAL(18,2)  NULL DEFAULT NULL,
				 totalg     DECIMAL(18,2)  NULL DEFAULT NULL,
				 status     CHAR(1)   NOT  NULL DEFAULT 'T',
				 observa    VARCHAR(50)    NULL DEFAULT NULL,
				 observ1    VARCHAR(50)    NULL DEFAULT NULL,
				 cajero     CHAR(5)        NULL DEFAULT NULL,
				 peso       DECIMAL(17,2)  NULL DEFAULT NULL,
				 factura    VARCHAR(8)     NULL DEFAULT NULL,
				 snte       VARCHAR(8)     NULL DEFAULT NULL,
				 usuario    VARCHAR(12)    NULL DEFAULT NULL,
				 estampa    DATE           NULL DEFAULT NULL,
				 hora       VARCHAR(5)     NULL DEFAULT NULL,
				 transac    CHAR(8)        NULL DEFAULT NULL,
				 zona       CHAR(8)        NULL DEFAULT NULL,
				 ciudad     CHAR(40)       NULL DEFAULT NULL,
				 presup     CHAR(8)        NULL DEFAULT NULL,
				 anticipo   DECIMAL(17,2)  NULL DEFAULT '0.00',
				 entregar   DATE           NULL DEFAULT '0000-00-00',
				 numant     CHAR(8)        NULL DEFAULT NULL,
				 ftoma      DATE           NULL DEFAULT '0000-00-00',
				 fenvia     DATE           NULL DEFAULT '0000-00-00' COMMENT 'fecha en que el vendedor termino el pedido',
				 faplica    DATE           NULL DEFAULT '0000-00-00' COMMENT 'fecha en que se aplicaron los descuentos',
				 reserva    CHAR(1)    NOT NULL DEFAULT 'N',
				 id         INT(11)    NOT NULL AUTO_INCREMENT,
				 bultos     INT(10)        NULL DEFAULT '1',
				 autoriza   CHAR(1)    NOT NULL DEFAULT 'N',
				 producir   CHAR(1)    NOT NULL DEFAULT 'N' COMMENT 'Enviar a Produccion',
				 ordprod    VARCHAR(8) NOT NULL DEFAULT ''  COMMENT 'Nro de orden de Produccion',
				 impresa    VARCHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Si fue impresa',
				 lat        FLOAT          NULL DEFAULT NULL,
				 lon        FLOAT          NULL DEFAULT NULL,
				 acc        FLOAT          NULL DEFAULT NULL,
				 cprecio    CHAR(1)        NULL DEFAULT 'N',
				 prepara    VARCHAR(1)     NULL DEFAULT 'N',
				 imprepa    VARCHAR(1)     NULL DEFAULT 'N',
				 fprepa     DATETIME       NULL DEFAULT NULL COMMENT 'Hora de Preparacion',
				 fimpre     DATETIME       NULL DEFAULT NULL COMMENT 'Hora de impresion de hoja de picking',
				 impfis     VARCHAR(1)     NULL DEFAULT 'N'  COMMENT 'Si esta en fisico',
				 preparador INT(11)        NULL DEFAULT NULL COMMENT 'Preparador de Pedidos',
				 errores    INT(11)        NULL DEFAULT NULL COMMENT 'Preparador de Pedidos',
				 piquero    VARCHAR(20)    NULL DEFAULT NULL COMMENT 'Usuario piquero',
				 piqini     DATETIME       NULL DEFAULT NULL COMMENT 'inicio de pique',
				 piqfin     DATETIME       NULL DEFAULT NULL COMMENT 'fin de pique',
				 descuento  DECIMAL(10,2)  NULL DEFAULT '0.00',
				 aprobado   VARCHAR(1)     NULL DEFAULT 'N'  COMMENT 'Aprobado por supervisor',
				 tomado     VARCHAR(1)     NULL DEFAULT 'N',
				 hautoriza  DATETIME       NULL DEFAULT NULL COMMENT 'Hora de autorizacion',
				 promotor   VARCHAR(5)     NULL DEFAULT NULL COMMENT 'Promotor',
				 unidades   DECIMAL(10,2)  NULL DEFAULT '0.00',
				 prepago    CHAR(1)        NULL DEFAULT 'N'  COMMENT 'Solo prepago',
				 nanticipo  VARCHAR(8)     NULL DEFAULT NULL COMMENT 'Nro de Anticipo',
				PRIMARY KEY (id),
				UNIQUE INDEX numero (numero),
				INDEX factura (factura),
				INDEX cliente (cod_cli)
			)
			ENGINE=MyISAM
			";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('devu')){
			$mSQL="
			CREATE TABLE devu (
				id        INT(11) NOT NULL AUTO_INCREMENT,
				documento VARCHAR(8)  NULL DEFAULT NULL,
				tipo_doc  VARCHAR(2)  NULL DEFAULT NULL,
				usuario   VARCHAR(12) NULL DEFAULT NULL,
				estampa   DATETIME    NULL DEFAULT NULL,
				empresa   VARCHAR(2)  NULL DEFAULT NULL,
				rep_orig  INT(11)     NULL DEFAULT NULL,
				reparto   INT(11)     NULL DEFAULT NULL,
				PRIMARY KEY (id) 
			)
			COMMENT='Guarda las facturas devueltas a los aliados'
			ENGINE=MyISAM	
			";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('obserent')) {
			$mSQL="		
			CREATE TABLE obserent (
				id  INT(10)    NOT NULL AUTO_INCREMENT,
				nom VARCHAR(100)   NOT NULL COLLATE 'utf8mb4_general_ci',
				PRIMARY KEY (id) 
			)
			COLLATE='utf8mb4_general_ci'
			ENGINE=MyISAM;		
			";
			$this->db->query($mSQL);
		}

		$campos2 = $this->db->list_fields('reparto');

		if(!in_array('codigo',$campos2)){
			$mSQL = "ALTER TABLE reparto  ADD COLUMN `codigo` varchar(15) NULL";
			$this->db->query($mSQL);
		}

		$campos3 = $this->db->list_fields('sfacrep');

		if(!in_array('codigo',$campos3)){
			$mSQL = "ALTER TABLE sfacrep  ADD COLUMN `codigo` varchar(15) NULL";
			$this->db->query($mSQL);
			}

		if(!in_array('observ',$campos3)){
			$mSQL = "ALTER TABLE sfacrep  ADD COLUMN `observ` varchar(100) NULL";
			$this->db->query($mSQL);
		}

		$campos4 = $this->db->list_fields('encom');

		if(!in_array('status',$campos4)){
			$mSQL = "ALTER TABLE encom  ADD COLUMN `status` char(1) NULL";
			$this->db->query($mSQL);
		}

		if(!in_array('envmail',$campos4)){
			$mSQL = "ALTER TABLE encom  ADD COLUMN `envmail` varchar(1) NULL DEFAULT 'N'";
			$this->db->query($mSQL);
		}


		if(!in_array('observ',$campos4)){
			$mSQL = "ALTER TABLE `encom`  ADD COLUMN `observ` varchar(100) NULL";
			$this->db->query($mSQL);
		}
	}

}
