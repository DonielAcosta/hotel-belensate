<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Reparto extends Controller {
	var $mModulo = 'REPARTO';
	var $titp    = 'Reparto al cliente';
	var $tits    = 'Reparto al cliente';
	var $url     = 'ventas/reparto/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		//$this->datasis->modulo_nombre( 'REPARTO', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'151','titulo'=>'Reparto','mensaje'=>'Reparto a Domicilio','panel'=>'DESPACHO','ejecutar'=>'ventas/reparto','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		$this->db->query('UPDATE sfac SET reparto=0 WHERE reparto IS NULL');
		$this->datasis->modulo_nombre( 'REPARTO', $ventana=0 );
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
		$grid->wbotonadd(array('id'=>'imprime', 'img'=>'assets/default/images/print.png','alt'         => 'Reimprimir', 'label'=>'Imprimir Reparto'));
		$grid->wbotonadd(array('id'=>'buscar',  'img'=>'assets/default/images/system-search.png','alt' => 'Buscar Facturas', 'label'=>'Buscar Facturas'));
		$grid->wbotonadd(array('id'=>'preparar','img'=>'images/engrana.png',   'alt'=>'Preparar Reparto',    'label'=>'Preparar Reparto',     'tema'=>'anexos'));
		$sidaincluir = $this->datasis->sidapuede('REPARTO','INCLUIR%');
		if($sidaincluir)
		$grid->wbotonadd(array('id'=>'agregaf', 'img'=>'images/databaseadd.png', 'alt'=>'Gestionar Factura',    'label'=>'Gestionar Facturas',   'tema'=>'anexos'));


		$grid->wbotonadd(array('id'=>'reclamo', 'img'=>'images/databaseadd.png', 'alt'=>'Agregar Reclamo', 'label'=>'Agregar Reclamo', 'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'docfi',   'img'=>'images/databaseadd.png', 'alt'=>'Agregar  Doc Finan.', 'label'=>'Agregar Doc Finan.', 'tema'=>'anexos'));
	
		$grid->wbotonadd(array('id'=>'cargard', 'img'=>'images/camion.png',      'alt'=>'Cargar Vehiculo',      'label'=>'Cargar Vehiculo',      'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'entrega', 'img'=>'images/acuerdo.png',     'alt'=>'Entregado al Cliente', 'label'=>'Entregado al Cliente', 'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'cerrard', 'img'=>'images/candado.png',     'alt'=>'Cerrar Despacho',      'label'=>'Cerrar Despacho',      'tema'=>'anexos'));
		if($this->datasis->sidapuede('REPARTO','BORR_REG%')){
			$grid->wbotonadd(array('id'=>'anulard', 'img'=>'images/delete.png',      'alt'=>'Anular',      'label'=>'Anular Reparto',      'tema'=>'anexos'));
		}
		$grid->wbotonadd(array('id'=>'cobrard', 'img'=>'images/ventafon.png',    'alt'=>'Cobrar Reparto', 'label'=>'Cobrar Reparto',  'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'finalid', 'img'=>'images/recalcular.jpg',  'alt'=>'Liquidar CH/MI', 'label'=>'Liquidar CH/MI',  'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'transbor','img'=>'images/container.png',   'alt'=>'Transbordar',    'label'=>'Transbordar',     'tema'=>'anexos'));
		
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
			array('id'=>'fsfac' , 'title'=>'Mostrar factura'),
			array('id'=>'ftrans', 'title'=>'Transbordo')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones  = '$("#agregaf").hide();';
		$funciones  = '$("#reclamo").hide();';
		$funciones  = '$("#docfi").hide();';
		$funciones .= '$("#cargard").hide();';
		$funciones .= '$("#entrega").hide();';
		$funciones .= '$("#cerrard").hide();';
		$funciones .= '$("#cobrard").hide();';
		$funciones .= '$("#finalid").hide();';
		$funciones .= '$("#anulard").hide();';
		$funciones .= '$("#preparar").hide();';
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

		$bodyscript .= 'function msfac(id){
			$.post("'.site_url($this->url.'ajaxsfac').'/"+id, function(data){
				$("#fsfac").html(data);
				$("#fsfac").dialog( "open" );
			});
		}';

		$pdreparto=$this->datasis->traevalor('DESINREPARTO');
		$bodyscript .= 'function cpanel(id,tipo){
			$("#leliminados").remove();
			$("#ladicional").text("");
			if(tipo == \'Z\' ){
				$("#preparar").show();
				$("#agregaf").show();
				$("#reclamo").show();
				$("#docfi").show();;
				$("#cargard").hide();
				$("#entrega").hide();
				$("#cerrard").hide();
				$("#cobrard").hide();
				$("#finalid").hide();
				$("#transbor").hide();
				$("#anulard").hide();
			}
			if(tipo == \'P\' ){
				$("#preparar").hide();
				$("#agregaf").show();
				$("#reclamo").show();
				$("#docfi").show();;
				$("#cargard").show();
				$("#entrega").hide();
				$("#cerrard").hide();
				$("#cobrard").hide();
				$("#finalid").hide();
				$("#transbor").hide();
				$("#anulard").show();
			}else if(tipo == \'C\'){
				$("#preparar").hide();
				$("#agregaf").hide();
				$("#reclamo").hide();
				$("#docfi").hide();;
				$("#cargard").hide();
				$("#entrega").show();
				$("#cerrard").hide();
				$("#cobrard").show();
				$("#finalid").show();
				$("#anulard").show();
				$("#transbor").show();
				$("#ladicional").text("'.(($pdreparto!='N')? 'Para desincorporar una factura no entregada haga doble click sobre la factura a eliminar.':'').'");
				$.post("'.site_url($this->url.'eliminadas').'/"+id, function(data){
					$("#ladicional").after(data);
				});
			}else if(tipo == \'E\'){
				$("#preparar").hide();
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
				$("#preparar").hide();
				$("#agregaf").hide();
				$("#reclamo").hide();
				$("#docfi").hide();;
				$("#cargard").hide();
				$("#entrega").hide();
				$("#cerrard").hide();
				$("#anulard").hide();
				$("#transbor").hide();

				if(tipo == \'F\'){
					$("#preparar").hide();
					$("#cobrard").show();
					$("#finalid").show();
				}else{
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					$("#ladicional").text("Obs: "+ret.razon);
					$("#cobrard").hide();
					$("#finalid").hide();
					$("#preparar").hide();
				}
			}
		}';


		$morden = "<select id=\'morden\' name=\'morden\' ><option value=\'1\'>Nro. Factura</option><option value=\'2\'>Nro. Pedido</option><option value=\'3\'>Cliente</option></select>";

		$bodyscript .= '
		$("#imprime").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				$.prompt("<h1>Ordenada por?</h1> '.$morden.'",{
					buttons: { "Aceptar": 1, "Salir": 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
							window.open(\''.site_url('formatos/ver/REPARTO').'/\'+id+\'/\'+f.morden,\'_blank\',\'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
						}}
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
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
				if(confirm("Gestion rapida (por codigo de barras)")==1 ){
					var mcome1 = "<h1>Factura</h1><table align=\'center\'><tr>"+
						"<td>Numero: </td>"+
						"<td><input id=\'mnumfac\' name=\'mnumfac\' size=\'10\'  value=\'\'></td></tr>"+
						"<tr><td colspan=\'2\'><span id=\'in_prome3\'></span></td></table>";
					var mprepanom =
					{
						state0: {
							html: mcome1,
							buttons: { Agregar: true, Salir: false },
							submit: function(e,v,m,f){
								if (v) {
									$.post("'.site_url('ventas/reparto/agrefac').'/", { numero: f.mnumfac, mid: id, oper: \'factura\' },
										function(data){
											try{
												var json = JSON.parse(data);
												if(json.status == "A"){
													$.prompt.goToState(\'state0\');
													$(\'#in_prome3\').text(json.msj);
													$(\'#mnumfac\').val(\'\');
													$(\'#mnumfac\').focus();
													cpanel(id,json.tipo);
												}else{
													$.prompt.goToState(\'state0\');
													$(\'#mnumfac\').val(\'\');
													$(\'#mnumfac\').focus();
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
				} else {	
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
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';


		// Reclamo
		$bodyscript .= '
		$("#reclamo").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var mcome1 = "<h1>Anexar Reclamo</h1><table align=\'center\'><tr>"+
					"<td>Numero: </td>"+
					"<td><input id=\'mrecla\' name=\'mrecla\' size=\'10\'  value=\'\'></td></tr></table>";
				var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Anexar: true, Cancelar: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.post("'.site_url('ventas/reparto/reclamo').'/", { numero: f.mrecla, mid: id, oper: \'reclamo\' },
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

			} else { $.prompt("<h1>Por favor Seleccione un Reparto</h1>");}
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
					"<tr><td colspan=\'2\'><span id=\'in_prome3\'></span></td>"+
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
								$.post("'.site_url('ventas/reparto/docfin').'/", { numero: f.mrecla, tipo: f.mtipo, mid: id, oper: "docfi" },
									function(data){
										try{
											var json = JSON.parse(data);
											if(json.status == "A"){
												$.prompt.goToState(\'state0\');
												$(\'#in_prome3\').text(json.msj);
												$(\'#mrecla\').val(\'\');
												$(\'#mrecla\').focus();
												cpanel(id,json.tipo);
											}else{
												$.prompt.goToState("state0");
												$(\'#mrecla\').val(\'\');
												$(\'#mrecla\').focus();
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

		// Buscar
		$bodyscript .= '
		$("#buscar").click( function(){
				var mcome1 = "<h1>Factura o Pedido</h1><table align=\'center\'><tr>"+
					"<td>Numero: </td>"+
					"<td><input id=\'mrecla\' name=\'mrecla\' size=\'10\'  value=\'\'></td></tr></table>";
				var numfac = "";
				var operv  = "";
				var mprepbusca =
				{
					state0: {
						html: mcome1,
						buttons: { Factura: 1, Pedido: 2, Cancelar: 0 },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							operv  = v;
							if (v >= 1) {
								//if (v == 1) {
									numfac = f.mrecla;
								//}
								$.post("'.site_url('ventas/reparto/buscar').'/", { numero: f.mrecla, oper: v },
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
					buttons: { Marcar: 1, Buscar: 2, Salir: 0 },
					submit: function(e,v,m,f){
						if (v == 1) {
							$.post("'.site_url('ventas/reparto/actufac').'/", { numero: numfac, opr: operv },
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
								$.post("'.site_url('ventas/reparto/cambiatipo').'/", { fecha: f.mfecha, mid: id, oper: \'carga\' },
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



	// Prepara el reparto
	$bodyscript .= '
	$("#preparar").click( function(){
		var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
		if(id){
			var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
			var mcome1 = "<h1>Preparar el reparto para Chequeo</h1><table align=\'center\'><tr>"+
				"<td>¿Desea preparar este reparto para chequear los bultos? </td></tr></table>";
			var mprepanom =
			{
				state0: {
					html: mcome1,
					buttons: { Si: true, Cancelar: false },
					submit: function(e,v,m,f){
						mfecha = f.mfecha;
						if (v) {
							$.post("'.site_url('ventas/reparto/prepararep').'/", { fecha: f.mfecha, mid: id, oper: \'preparado\' },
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
								$.post("'.site_url('ventas/reparto/cambiatipo').'/", { fecha: f.mfecha, mid: id, oper: \'cierre\' },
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
								$.post("'.site_url('ventas/reparto/cambiatipo').'/", { mid: id, oper: \'anular\',razon: razon },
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
								$.post("'.site_url('ventas/reparto/cambiatipo').'/", { fecha: f.mfecha, mid: id, oper: \'entrega\' },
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
				if(ret.tipo == "P" || ret.tipo == "Z"){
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

		$bodyscript .= '$("#fsfac").dialog({ autoOpen: false, height: 350, width: 440, modal: true });';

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
							//data: {monto: $("#monto").val(), idsfac: $("#tcobro").jqGrid("getGridParam","selarrrow") },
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
	// Marca la factura como lista para carga
	function actufac(){
		$numero  = $this->input->post('numero');
		$oper    = $this->input->post('opr');
		$numero  = str_pad($numero, 8, '0', STR_PAD_LEFT);
		// El numero es del pedido
		if ($oper == '2'){
			$pedido = $numero;
			$numero = $this->datasis->dameval('SELECT factura FROM pfac WHERE numero="'.$pedido.'"');
			if ( empty($numero)){
				echo "No se encontro la Factura";
				return true;
			}
		}
		$dbnumero = $this->db->escape($numero);
		$embalada = $this->datasis->dameval('SELECT embalada FROM sfac WHERE tipo_doc="F" AND numero='.$dbnumero);
		if ( $embalada != 'S'){
			$mSQL='UPDATE sfac SET embalada="S", fembalada=now() WHERE tipo_doc="F" AND numero='.$dbnumero;
			$this->db->query($mSQL);
			echo 'Factura '.$numero.' Marcada como lista para cargar';
		} else {
			echo 'La factura '.$numero.' Ya estaba marcada';
		}
	}
		
	function rmapa($reparto=null){
		if(empty($reparto)) return false;
		$dbreparto = $this->db->escape($reparto);

		$width = 740;
		$arr_lista=array();
		$sql = "SELECT COUNT(DISTINCT numero) AS fact,b.nombre, CONCAT(b.dire11,b.dire12) AS direc,
			b.telefono,a.pos,b.latitud,b.longitud,a.pos
			FROM sclitrut AS a
			JOIN scli     AS b ON a.cliente=b.cliente
			JOIN sfac     AS c ON b.cliente=c.cod_cli
			WHERE c.reparto=${dbreparto}
			GROUP BY b.cliente
			ORDER BY a.pos";
		$markplace='';
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$ii = 0;
			foreach ($query->result() as $row){
				$ii++;
				$lat   = floatval($row->latitud);
				$lon   = floatval($row->longitud);
				$pos   = $row->pos;
				$desc  = addcslashes($row->nombre,"'");
				if($ii<0 && $ii>100){
					$icon  = '';
				}else{
					$icon  = 'icon:\''.$this->config->slash_item('base_url').'/images/mapicon/number_'.$ii.'.png'.'\',';
				}

				if($lat*$lon!=0){
					$stl = '';
					$markplace.="
					marker = new google.maps.Marker({
						map: map,
						${icon}
						position: new google.maps.LatLng(${lat},${lon})
					});

					bounds.extend(marker.position);

					infowindow = new google.maps.InfoWindow({
						content: '${desc}'
					});
					//infowindow.open(map,marker);
					markers.push(marker);";
					$clat = $lat;
					$clon = $lon;
					$zoon = 15;
				}else{
					$stl = 'style="color:red"';
				}
				$arr_lista[] = "<b ${stl}>".$ii.'</b> Doc. <b>'.$row->fact.'</b>'.' <span style="font-size:0.6em"><b>'.$row->nombre.'</b> '.$row->direc.'</span>';
			}

			$clat = 6.795535025719518;
			$clon = -66.1376953125;
			$zoon = 6;

			$mapscript=<<<MAPGO
			<script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false"></script>
			<div style="overflow:hidden;height:500px;width:${width}px;">
				<div id="gmap_canvas" style="height:500px;width:${width}px;"></div>
				<style>#gmap_canvas img{max-width:none!important;background:none!important}</style>

			</div>
			<script type="text/javascript">
			var markers = [];

			function init_map(){
				var bounds = new google.maps.LatLngBounds();
				var myOptions = {
					zoom:${zoon},
					center:new google.maps.LatLng(${clat},${clon}),
					mapTypeId: google.maps.MapTypeId.ROADMAP,
					mapTypeControl:false,
					scaleControl:true,
					streetViewControl:false,
				};

				map = new google.maps.Map(document.getElementById("gmap_canvas"), myOptions);
				map.set('styles', [
					{
						featureType: 'landscape',
						elementType: 'geometry',
						stylers: [
						{ hue: '#ffff00' },
						{ gamma: 1.4 },
						{ saturation: 82 },
						{ lightness: 96 }
						]
					}
				]);

				google.maps.event.addListener(map, 'click', function(event) {
					placeMarker(event.latLng);
				});

				${markplace}

				map.fitBounds(bounds);
			}

			google.maps.event.addDomListener(window, 'load', init_map);
			</script>
MAPGO;
		}else{
			$mapscript = '';
			$arr_lista = array('No hay cliente asignados a este dia.');
		}
		$sreparto = str_pad($reparto, 8, '0', STR_PAD_LEFT);
		$data = array();
		$data['content'] = $mapscript.'<p style="font-size:0.8em;width:'.$width.'px">'.ul($arr_lista).'</p>';
		$data['title']   = "<table style='margin:0;padding:0;width:${width}px'><tr><td><span style='font-size:1.3em'>Mapa del reparto: <b>${sreparto}</b> ".'</b></span></td>';
		if(!empty($mapscript))
			$data['title']  .= '<td align="right"><form><input type="button" value="Imprimir" onClick="window.print()" class="no-print"></form></td></tr></table>';
		$data['head']    = script('jquery.js');
		$data['head']   .= '<style type="text/css">
		@media print{
			.no-print, .no-print *{
				display: none !important;
			}
		}
		</style>';
		$this->load->view('view_ventanas_sola', $data);
	}

	//******************************************************************
	// Buscar
	//
	function buscar(){
		$numero   = intval($this->input->post('numero'));
		$rt     = array('status'=>'A','msj'=>$numero,'tipo'=>'');
		if ( $numero > 0){
			$numero   = str_pad($numero, 8, '0', STR_PAD_LEFT);
			$oper   = intval($this->input->post('oper'));
			$resul  = $this->_buscafac($numero, $oper, 'normal');
			$rt['msj'] = $resul;
		}
		echo json_encode($rt);
	}

	//******************************************************************
	// Buscar rutina interna
	//
	function _buscafac($numero,$oper,$destino){
		$dbnumero = $this->db->escape($numero);
		$factura  = '';
		$msj      = '';
		if ($oper == 2){
			$factura = $this->datasis->dameval('SELECT factura FROM pfac WHERE numero='.$dbnumero);
			if (empty($factura)){
				$msj = '<p>Pedido no encontrado o no facturado </p>';
				return $msj;
			} else {
				$dbnumero = $this->db->escape($factura);
			}
		} else {
			$factura = $numero;
		}
		$reparto = $this->datasis->dameval('SELECT reparto FROM sfac WHERE numero='.$dbnumero);
		if (empty($reparto)){
			$msj = '<p>Factura no encontrada o no tiene reparto '.$numero.' </p>';
		} else {
			$sfac = $this->datasis->damereg('SELECT * FROM sfac WHERE tipo_doc="F" AND numero='.$dbnumero);
			$repa = $this->datasis->damereg('SELECT * FROM reparto WHERE id='.$reparto);
			$scli = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$this->db->escape($sfac['cod_cli']));
			
			//$bultos = $sfac['bultos'];
			//$msj  = '<table  style="background:#ADD8E6;width:100%;border:1px solid;">';
			if ( $destino == 'mobil'){

			$msj .= '
<div class="ui-grid-solo">
';

			if ( $sfac['embalada'] == 'S')
				$msj .= '<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:20px;text-align:center;background:#2DAB17;color:white;">FACTURA YA EMBALADA!!!</div></div>';
			else
				$msj .= '<div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:20px;text-align:center;background:#2C456A;color:white;">FACTURA</div></div>';

			$msj .= '
</div>
<div class="ui-grid-a">
    <div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Nro: '.$sfac['numero'].'</div></div>
    <div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Fecha: '.dbdate_to_human($sfac['fecha']).'</div></div>
    <div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:30px;font-size:0.8em;">Cliente: '.$sfac['cod_cli'].'</div></div>
    <div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:30px;font-size:0.8em;">'.$this->datasis->us_ascii2html($sfac['nombre']).'</div></div>
</div>
<div class="ui-grid-solo">
    <div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:30px;font-size:0.8em;">'.$this->datasis->us_ascii2html($scli['dire11']).'<br>'.$this->datasis->us_ascii2html($scli['ciudad1']).'</div></div>
</div>
<input type="button" value="Marcar Factura" onclick=\'marcar("'.$sfac['numero'].'")\'>
';

				$msj .= '
<div class="ui-grid-solo">
    <div class="ui-block-a"><div class="ui-bar ui-bar-a" style="height:20px;text-align:center;background:#2C456A;color:white;">PEDIDO</div></div>
</div>
<div class="ui-grid-a">
    <div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Numero: '.$reparto.'</div></div>
    <div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Fecha: '.dbdate_to_human($repa['fecha']).'</div></div>
    <div class="ui-block-a" style="width:40%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">Bultos: '.$sfac['bultos'].'</div></div>
    <div class="ui-block-b" style="width:60%;"><div class="ui-bar ui-bar-a" style="height:20px;font-size:0.8em;">'.$this->datasis->us_ascii2html($repa['observa']).'</div></div>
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
				<td><b>'.$sfac['bultos'].'</b></td>
				<td>'.$this->datasis->us_ascii2html($repa['observa']).'</td>
			</tr>
			</tbody>
		</table>';

			//$msj .= '<table data-role="table" id="factura" data-mode="reflow" class="ui-responsive">';

			$msj .= '
		<table  style="border-collapse:collapse;padding:0px;background:#F5F5F5;width:100%;border:1px solid;">
			<thead>
			<tr>
				';
			if ( $sfac['embalada'] == 'S')
				$msj .= '<th colspan="3" style="text-align:center;background:#2DAB17;color:white;font-weight:bold;">FACTURA YA EMBALADA!!!</th>';
			else
				$msj .= '<th colspan="3" style="text-align:center;background:#2C456A;color:white;font-weight:bold;">FACTURA</th>';
			$msj .= '
			</tr>
			</thead>
			<tbody>
			<tr>
				<td>Numero:</td>
				<td>'.$sfac['numero'].'</td>
				<td>Fecha:
				'.dbdate_to_human($sfac['fecha']).'</td>
			</tr><tr>
				<td>Cliente: </td>
				<td>'.$sfac['cod_cli'].'</td>
				<td ><b>'.$this->datasis->us_ascii2html($sfac['nombre']).'</b></td>
			</tr>';
			$msj .= '
			<tr>
				<td colspan="3" style="font-size:7pt;">'.$this->datasis->us_ascii2html($scli['dire11']).'<br>'.$this->datasis->us_ascii2html($scli['ciudad1']).'</td>
			</tr>
			</tbody>
		';
			$msj .= '</table>';
			}
		}
		return $msj; 
		
	}

	//******************************************************************
	// Busca version movil
	//
	function buscarmb(){
		$numero   = $this->input->post('numero');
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

		$out  = '<table style="border-collapse:collapse;padding:0px;"><tr><td align="right">'.form_open('ventas/reparto/buscabulto');
		$out .= 'Etiqueta:  </td><td>'.form_input($fpedido).'</td>';
		$out .= '<td>'.form_submit('btnsubmit','Enviar').'</td></table>'.form_close();

		$out .= '<div id="detalle" name="detalle"></div>';

		$contenido = $out;

		$mSalida = '';
		if(!empty($pedido)){
			// Busca la etiqueta
			$dbpedido = $this->db->escape($pedido);
			$dbbulto  = $this->db->escape($bulto);
			$hay = $this->datasis->dameval('SELECT count(*) FROM repabulto a WHERE pedido='.$dbpedido.' AND bulto='.$dbbulto);
			$tipo='';
			$reparto=0;
			if ($hay >= 1){
				$mensaje = 'Bulto ya registrado';
			} else {
				//Busca en reparto
				$reparto = $this->datasis->dameval('SELECT reparto FROM sfac aa WHERE tipo_doc="F" AND numero = (SELECT factura FROM pfac a WHERE a.numero = '.$dbpedido.')');
				if ($reparto<>''){
					$tipo = $this -> datasis->dameval('SELECT tipo from reparto where id='.$reparto);
				}
				if ($reparto == 0 || $tipo =='Z'){
					$mensaje = 'Ese bulto no esta en ningun REPARTO';
				} else {
					//Revisa si corresponde con los bultos de la factura
					$factura   = $this->datasis->damereg('SELECT aa.numero, aa.bultos FROM sfac aa WHERE tipo_doc="F" AND numero = (SELECT factura FROM pfac a WHERE a.numero = '.$dbpedido.')');
					$hay = $this->datasis->dameval('SELECT count(*) FROM repabulto a WHERE pedido='.$dbpedido);

					if ($hay >= $factura['bultos']){
						$mensaje = 'Bultos completos para esta factura';
					}else{
						// Introduce el bulto en la tabla
						$data = array(
							'fecha'     => date('Y-m-d'),
							'reparto'   => $reparto,
							'pedido'    => $pedido,
							'factura'   => $factura['numero'],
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
			SELECT numero, fecha, chofer, vehiculo, observa, procesado, bultos, bultos-procesado faltan, round(procesado*100/bultos,2) porcen
			FROM (
				SELECT a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
				(SELECT COUNT(*)    FROM repabulto WHERE repabulto.reparto = a.id) procesado,
				(SELECT sum(COALESCE(sfac.bultos,0)*(sfac.numero=sfac.maestra)) FROM sfac WHERE sfac.reparto=a.id) bultos
				FROM reparto a
				WHERE tipo = "P"
			) aa
			HAVING bultos > 0
			ORDER BY procesado DESC
		';
		$pendiente = '';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$pendiente .= '<table style="font-size:10pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente .= '
			<tr style="background:#2C456E;color:white;">
				<th>Observa</th>
				<th>Numero</th>
				<th>Fecha</th>
				<th>Chofer</th>
				<th>Carro</th>
				<th>Bultos</th>
				<th>Proc.</th>
				<th>Faltan</th>
				<th>%</th>
			</tr>';

			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->bultos == $row->procesado ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';
					
				//$cana = $this->datasis->dameval('SELECT sum(cana+COALESCE(bonifica,0)) FROM itpfac WHERE numa="'.$row->numero.'"');
				$pendiente .= '
				<tr '.$estilo.'>
					<td>'.$row->observa.'</td>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td>'.dbdate_to_human($row->fecha).'</td>
					<td>'.$row->chofer.'</td>
					<td>'.$row->vehiculo.'</td>
					<td style="text-align:right;">'.nformat($row->bultos,0).'</td>
					<td style="text-align:right;">'.nformat($row->procesado,0).'</td>
					<td style="text-align:right;">'.nformat($row->faltan,0).'</td>
					<td style="text-align:right;"><b>'.nformat($row->porcen).'</b></td>
				</tr>';
			}
			$pendiente   .= '</table>';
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
			$.post("'.site_url('ventas/reparto/detabulto').'/", { pedido: numero }).done(
				function(data){
					$("#detalle").html(data);
			});
			//alert(numero);
		}
		';

		$script.="\n".'</script>';

		$data['title']   = '<b style="font-size:16pt;">Revision de salida de Bultos</b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		$data['content'] = '<table style="width:100%;">
								<tr>
									<td style="background:#BFD9E1;width:25%;" valign="top">'.$contenido.'<p style="font-size:18pt;color:red">'.$mensaje.'</p></td>
									<td valign="top">'.$mSalida.'</td>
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
		if ( strlen($etiqueta) != 10){
			$etiqueta = '';
			$pedido   = '';
			$bulto    = '';
			$mensaje = 'Error de lectura';
		} else {
			$pedido = substr($etiqueta,0,8);
			$bulto  = substr($etiqueta,-2);
		}


		$fpedido = array(
			'name'      => 'numero',
			'id'        => 'numero',
			'value'     => '',
			'size'      => '10',
		);

		$out  = '<table style="border-collapse:collapse;padding:0px;"><tr><td align="right">'.form_open('ventas/reparto/buscacarga');
		$out .= 'Etiqueta:  </td><td>'.form_input($fpedido).'</td>';
		$out .= '<td>'.form_submit('btnsubmit','Enviar').'</td></table>'.form_close();

		$out .= '<div id="detalle" name="detalle"></div>';

		$contenido = $out;

		$mSalida = '';
		if(!empty($pedido)){
			// Busca la etiqueta
			$dbpedido = $this->db->escape($pedido);
			$dbbulto  = $this->db->escape($bulto);
			$hay = $this->datasis->dameval('SELECT count(*) FROM repabulto a WHERE pedido='.$dbpedido.' AND bulto='.$dbbulto.' AND usuario2 IS NOT NULL');
			if ($hay >= 1){
				$mensaje = 'Bulto ya registrado';
			} else {
				$hay = $this->datasis->dameval('SELECT count(*) FROM repabulto a WHERE pedido='.$dbpedido.' AND bulto='.$dbbulto);
				if( $hay == 0 ){
					$mensaje = 'Bulto no rechequeado'.'SELECT count(*) FROM repabulto a WHERE pedido='.$dbpedido.' AND bulto='.$dbbulto;
				}else{
					$repabulto = $this->datasis->damereg('SELECT * FROM repabulto a WHERE pedido='.$dbpedido.' AND bulto='.$dbbulto);
					// Revisa si esta al 100% el reparto
					$mSQL = '
					SELECT   
					(SELECT COUNT(*) FROM repabulto WHERE repabulto.reparto = a.id) -
					(SELECT sum(COALESCE(sfac.bultos,0)*(sfac.numero=sfac.maestra)) FROM sfac WHERE sfac.reparto=a.id) bultos
					FROM reparto   a
					WHERE a.tipo="P" AND id ='.$repabulto['pedido'];
					$completo = $this->datasis->dameval($mSQL);
					//if ( $completo == 0){
						// Guarda
						$data = array(
							'camion'   => date('Y-m-d H:i:s'),
							'usuario2' => $this->session->userdata('usuario')
						);
						$this->db->where('id',$repabulto['id']);
						$this->db->update('repabulto',$data);
						$mensaje = 'Registro actualizado';
					//} else {
					//	$mensaje = 'Reparto incompleto';
					//}
				}
			}
		}

		$mSQL = 'SELECT a.fecha, a.pedido, a.factura, a.bulto FROM repabulto a WHERE camion <> "0000-00-00 00:00:00"  ORDER BY a.camion DESC LIMIT 20';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$mSalida .= '<table style="font-size:10pt;border-collapse:collapse;padding:0px;width:100%">';
			$mSalida .= '
			<tr style="background:#000000;color:#FFFFFF;">
				<th>Fecha</th>
				<th>Pedido</th>
				<th>Factura</th>
				<th>Bulto</th>
			</tr>';
			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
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
		SELECT numero, fecha, chofer, vehiculo, observa, procesado, camion, bultos, bultos-camion faltan, round(camion*100/bultos,2) porcen
		FROM 
		(
			SELECT a.id numero, a.fecha, a.chofer, a.vehiculo, a.observa, 
					(SELECT COUNT(*) FROM repabulto WHERE repabulto.reparto = a.id) procesado,
					(SELECT COUNT(*) FROM repabulto WHERE repabulto.reparto = a.id AND usuario2 IS NOT NULL) camion,
					(SELECT sum(COALESCE(sfac.bultos,0)*(sfac.numero=sfac.maestra)) FROM sfac WHERE sfac.reparto=a.id) bultos
			FROM reparto a
						WHERE tipo = "P"
		) aa
		HAVING bultos > 0 AND procesado = bultos
		ORDER BY camion DESC
		';
		$pendiente = '';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$pendiente .= '<table style="font-size:10pt;width:100%;border-collapse:collapse;padding:0px;">';
			$pendiente .= '
			<tr style="background:#2C456E;color:white;">
				<th>Observa</th>
				<th>Numero</th>
				<th>Fecha</th>
				<th>Chofer</th>
				<th>Carro</th>
				<th>Bultos</th>
				<th>Proc.</th>
				<th>Faltan</th>
				<th>%</th>
			</tr>';

			foreach ($query->result() as $row){
				$estilo = '';
				$estilo = '';// style="color:#FFFFFF;"';
				if ( $row->bultos == $row->camion ) 
				$estilo = 'style="color:#157D13;background:#A4F4A2;"';
			

				$pendiente .= '
				<tr '.$estilo.'>
					<td>'.$row->observa.'</td>
					<td><a href="#" onclick="consulta(\''.$row->numero.'\')">'.$row->numero.'</a></td>
					<td>'.dbdate_to_human($row->fecha).'</td>
					<td>'.$row->chofer.'</td>
					<td>'.$row->vehiculo.'</td>
					<td style="text-align:right;">'.nformat($row->bultos,0).'</td>
					<td style="text-align:right;">'.nformat($row->camion,0).'</td>
					<td style="text-align:right;">'.nformat($row->faltan,0).'</td>
					<td style="text-align:right;"><b>'.nformat($row->porcen).'</b></td>
				</tr>';
			}
			$pendiente   .= '</table>';
		}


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
			$.post("'.site_url('ventas/reparto/detabulto').'/", { pedido: numero }).done(
				function(data){
					$("#detalle").html(data);
			});
			//alert(numero);
		}
		';

		$script.="\n".'</script>';

		$data['title']   = '<b style="font-size:16pt;">Revision de carga y transporte</b></td><td width="60" align="right"><img src="'.site_url("supervisor/logo/traera/").'/logo250x60.png" height="40" />';
		$data['content'] = '<table style="width:100%;">
								<tr>
									<td style="background:#17647C;width:25%;" valign="top">'.$contenido.'<p style="font-size:18pt;color:red">'.$mensaje.'</p></td>
									<td valign="top">'.$mSalida.'</td>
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
	// Anexar Reclamo
	//
	function reclamo(){
		$id     = intval($this->input->post('mid'));
		$inumero = $this->input->post('numero');

		$tipo   = strtoupper(trim($this->datasis->dameval("SELECT tipo   FROM reparto WHERE id=${id}")));
		//$numero = strtoupper(trim($this->datasis->dameval("SELECT  FROM reparto WHERE id=${id}")));

		$rt     = array('status'=>'B','msj'=>'','tipo'=>'');
		$oper  = trim($this->input->post('oper'));

		$dbinumero = $this->db->escape($inumero);
		$mSQL = 'SELECT COUNT(*) FROM recla WHERE numero='.$dbinumero;
		if ( $this->datasis->dameval($mSQL) == 1 ){
			if($tipo == 'P' || $tipo == 'Z'){
				$this->db->where('numero', $inumero);
				$this->db->update('recla', array( 'reparto' => $id ));
				$rt['status']='A';
				$rt['msj']='Guardada';
				logusu('reclamo',"Reclamo ${inumero} MODIFICADO asignado reparto ${id}");
			}else{
				$rt['msj']='El Reparto no esta Pendiente';
			}
		} else {
			$rt['msj']='Reclamo no encontrado ';
		}
		echo json_encode($rt);
	}

	
	
	
	//******************************************************************
	// Anexar Factura modo rapido
	//
	function agrefac(){
		$id     = intval($this->input->post('mid'));
		$inumero = $this->input->post('numero');
		$inumero = substr($inumero,-8);
		$tipo   = strtoupper(trim($this->datasis->dameval("SELECT tipo FROM reparto WHERE id=${id}")));

		$rt     = array('status'=>'B','msj'=>'','tipo'=>'');
		$oper  = trim($this->input->post('oper'));

		$dbinumero = $this->db->escape($inumero);
		$mSQL = 'SELECT COUNT(*) FROM sfac WHERE tipo_doc="F" AND numero='.$dbinumero.' AND reparto=0';
		if ( $this->datasis->dameval($mSQL) == 1 ){
			if($tipo == 'P' || $tipo == 'Z'){
				$idfac = $this->datasis->dameval('SELECT id FROM sfac WHERE tipo_doc="F" AND numero='.$dbinumero);
				$this->agregaf($id, $idfac,0);
				$rt['status']='A';
				$rt['msj']='Factura '.$inumero.' Agregada al reparto '.$id;
				logusu('reparto',"Factura ${inumero} MODIFICADO asignada al reparto ${id}");
			}else{
				$rt['msj']='El Reparto no esta Pendiente';
			}
		} else {
			$rt['msj']='Factura no encontrada o esta ya asignada';
		}
		echo json_encode($rt);
	}

	//******************************************************************
	// Anexar Documento Financiero
	//
	function docfin(){
		$id       = intval($this->input->post('mid'));
		$inumero  = $this->input->post('numero');
		$inumero = substr($inumero,-8);
		$tipo_doc = $this->input->post('tipo');

		$tipo    = strtoupper(trim($this->datasis->dameval("SELECT tipo FROM reparto WHERE id=${id}")));

		$rt     = array('status'=>'B','msj'=>'','tipo'=>'');
		$oper  = trim($this->input->post('oper'));

		$dbinumero = $this->db->escape($inumero);
		$dbtipo    = $this->db->escape($tipo_doc);
		$mSQL = 'SELECT COUNT(*) FROM smov WHERE tipo_doc='.$dbtipo.' AND numero='.$dbinumero;
		if ( $this->datasis->dameval($mSQL) == 1 ){
			if($tipo == 'P' || $tipo == 'Z'){
				$this->db->where('tipo_doc', $tipo_doc);
				$this->db->where('numero',   $inumero);
				$repa = $this->datasis->dameval('SELECT reparto FROM smov WHERE tipo_doc='.$dbtipo.' AND numero='.$dbinumero);
				$rt['msj']='Anexada al reparto '.$tipo_doc.$inumero;
				if ( $repa > 0 ){
					$this->db->update('smov', array( 'reparto' => 0 ));
					$rt['msj']='Eliminada del reparto '.$tipo_doc.$inumero;
				} else {
					$this->db->update('smov', array( 'reparto' => $id ));
				}
				$rt['status']='A';
				logusu('smov',"Documento ${tipo_doc} ${inumero} MODIFICADO asignado reparto ${id}");
			}else{
				$rt['msj']='El Reparto no esta Pendiente';
			}
		} else {
			$rt['msj']='Documento no encontrado ';
		}
		echo json_encode($rt);
	}

	//******************************************************************
	// Prepara el Reparto
	function prepararep(){
		$id     = intval($this->input->post('mid'));
		$oper  = trim($this->input->post('oper'));
		$rt     = array('status'=>'B','msj'=>'','tipo'=>'');
		$this->db->where('id', $id);
		$this->db->update('reparto', array('tipo' => 'P'));
		$rt['status']='A';
		$rt['tipo']  ='P';
		$rt['msj']='Reparto preparado para el chequeo de sus bultos y/o documentos';
		logusu('reparto',"Reparto ${id} estatus MODIFICADO ${oper}");
		echo json_encode($rt);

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
					$cana1=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM sfac WHERE reparto='.$id));
					$cana2=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM smov WHERE reparto='.$id));
					$cana3=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM  recla WHERE reparto='.$id));
					$cana=$cana1+$cana2+$cana3;
					if($cana>0){
						$rep = $this->datasis->dameval('SELECT GROUP_CONCAT(id) FROM sfac WHERE reparto='.$id);
						$this->db->where('id', $id);
						$this->db->update('reparto', array( 'tipo' => 'C', 'carga' => $fecha, 'eliminadas' => $rep, 'tcarga' => date('Y-m-d H:i:s')));
						$rt['status']='A';
						$rt['tipo']  ='C';
						$rt['msj']='Guardada';

						$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sfac WHERE reparto=${id} AND tipo_doc='F'");
						// Envia notificacion; por ser tantos debe estar en un cron
						//$this->mailnoti($id);   
						logusu('reparto',"Reparto ${id} estatus MODIFICADO ${oper}, F.Carga: ${fecha}, Facturas: ${canafac}");
					}else{
						$rt['msj']='No puede cargar un reparto sin Documentos asociadas';
					}
				}
			}else{
				$rt['msj']='No esta Pendiente';
			}
		}elseif($oper == 'entrega'){
			if($tipo == 'C'){
				if($fc>$hoy){
					$rt['msj']='No puede entregar a una fecha futura';
				}else{
					$dbentrega = $this->db->escape($fecha);
					$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE reparto=${id} AND fecha>${dbentrega}");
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

						$this->db->query("UPDATE sfac SET entregado=${dbtentregado} WHERE reparto=${id} AND COALESCE(repcob,'') NOT IN ('EF','MI','CH','FP')");
						$affected=$this->db->affected_rows();

						$cfven='N';
						$sfacfentre=$this->datasis->traevalor('SFACFENTRE','Cambiar la fecha de vencimiento segun la fecha de entrega (s/N)');
						if($sfacfentre== 'S'){
							$mSQL = "UPDATE smov a
							JOIN sfac b ON a.transac = b.transac AND a.numero = b.numero AND a.tipo_doc = 'FC' AND b.tipo_doc='F'
							SET a.vence = COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence, b.fecha) DAY), b.vence)
							WHERE a.monto<>a.abonos AND b.entregado IS NOT NULL AND b.reparto=${id}";
							$this->db->simple_query($mSQL);
							$affec = $this->db->affected_rows();
							if($affec>0) $cfven='S';
						}

						$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sfac WHERE reparto=${id} AND tipo_doc='F'");
						logusu('reparto',"Reparto ${id} estatus MODIFICADO ${oper}, F.Entregado: ${fecha}, Facturas: ${canafac}, Facturas Afectadas: ${affected}");
					}else{
						$femin = $this->datasis->dameval("SELECT MAX(fecha) AS f FROM sfac WHERE reparto=${id}");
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
					$pend = $this->datasis->dameval("SELECT SUM(a.monto-a.abonos) AS saldo FROM smov AS a JOIN sfac AS b ON a.numero=b.numero AND a.cod_cli=b.cod_cli AND a.tipo_doc='FC' AND a.fecha=b.fecha AND a.transac=b.transac WHERE b.tipo_doc='F' AND b.reparto=${id}");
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

						$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sfac WHERE reparto=${id} AND tipo_doc='F'");
						logusu('reparto',"Reparto ${id} estatus MODIFICADO ${oper}, Facturas: ${canafac}");
					}
				}
			}else{
				$rt['msj']='Reparto no esta Entregado';
			}
		}elseif($oper == 'anular'){
			if($tipo != 'F'){
				$razon = $this->input->post('razon');
				$mSQL  = "SELECT COUNT(*) AS cana FROM sfac WHERE reparto=${id} AND repcob IN ('EF','MI','CH','FP')";
				$cana  = intval($this->datasis->dameval($mSQL));
				if($cana == 0){
					$upd = array('tipo' => 'A');
					if($razon!==false){
						$upd['razon'] = $razon;
					}

					$this->db->where('id', $id);
					$this->db->update('reparto', $upd);
					$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sfac WHERE reparto=${id} AND tipo_doc='F'");

					$this->db->query("UPDATE sfac SET entregado=0, reparto=0 WHERE reparto=${id}");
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
				$pend = $this->datasis->dameval("SELECT SUM(a.monto-a.abonos) AS saldo FROM smov AS a JOIN sfac AS b ON a.numero=b.numero AND a.cod_cli=b.cod_cli AND a.tipo_doc='FC' AND a.fecha=b.fecha AND a.transac=b.transac WHERE b.tipo_doc='F' AND b.reparto=${id}");
				$pend = floatval($pend);

				if($pend!=0){
					$rt['msj']='Reparto no se puede finalizar por tener facturas con saldo pendientes';
				}else{
					$this->db->where('id', $id);
					$this->db->update('reparto', array('tipo' => 'I'));
					$rt['tipo']  ='I';
					$rt['status']='A';
					$rt['msj']='Reparto Finalizado';

					$canafac = $this->datasis->dameval("SELECT COUNT(*) AS c FROM sfac WHERE reparto=${id} AND tipo_doc='F'");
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
	// Formato de la ventana
	//
	function factuforma($id = 0){
		$id  = intval($id);
		$reg = $this->datasis->damereg("SELECT b.descrip, b.capacidad, b.volumen, b.paradas, b.placa FROM reparto a JOIN flota b ON a.vehiculo=b.codigo WHERE a.id=${id}");
		if(empty($reg)){
			echo 'Reparto inexistente';
			return false;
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
			colNames:[\'id\', \'N&uacute;mero\',\'Fecha\', \'Cliente\',\'Vend.\', \'Zona\', \'Rep\', \'Peso\',\'Nombre\'],
			colModel:[
				{name:\'id\',      index:\'id\',      width: 10, hidden:true},
				{name:\'numero\',  index:\'numero\',  width: 50, editable:false, search: true,
					cellattr: function(rowId, tv, aData, cm, rdata){
						return "onclick=\'msfac("+aData.id+")\'";
					}
				},
				{name:\'facfecha\',index:\'fecha\',   width: 60, editable:false, search: true, align:\'center\', searchoptions: {size: 10, maxlengh: 10, dataInit: function(element){ $(element).datepicker({dateFormat: \'yy-mm-dd\',changeMonth: true,changeYear: true,yearRange: \'1983:2023\',onSelect: function(){ setTimeout(function(){ $("#bpos1")[0].triggerToolbar(); },50); } })}}},
				{name:\'cod_cli\', index:\'cod_cli\', width: 40, editable:false, search: true },
				{name:\'vd\',      index:\'vd\',      width: 35, editable:false, search: true },
				{name:\'zona\',    index:\'zona\',    width: 30, editable:false, search: true, align:\'center\' },
				{name:\'reparto\', index:\'reparto\', width: 25, editable:false, search: false, formatter: fsele,align:\'center\' },
				{name:\'peso\',    index:\'peso\',    width: 40, editable:false, search: true, formatter:\'number\',formatoptions:{decimalSeparator:".",thousandsSeparator:",",decimalPlaces:2}, align:\'right\' },
				{name:\'nombre\',  index:\'nombre\',  width: 85, editable:false, search: true,hidden:false },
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

		$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada,SUM(totalg) AS monto, SUM(COALESCE(bultos,0)*(numero=maestra)) bultos FROM sfac WHERE reparto=${dbreparto}");
		$peso    = floatval($row['peso']);
		$paradas = floatval($row['parada']);
		$cana    = floatval($row['cana']);
		$monto   = floatval($row['monto']);
		$bultos  = floatval($row['bultos']);

		$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
		FROM sfac   AS a
		JOIN sitems AS b ON a.id=b.id_sfac
		JOIN sinv   AS c ON b.codigoa=c.codigo
		WHERE a.reparto=${dbreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

		//Toma devoluciones para restarlas
		$row = $this->datasis->damereg("SELECT SUM(COALESCE(a.peso,0)) peso, COUNT(a.totals=b.totals) cana, 0 AS parada,SUM(a.totalg) AS monto, SUM(COALESCE(a.bultos,0)) bultos FROM sfac AS a JOIN sfac AS b ON a.factura=b.numero AND b.tipo_doc='F' WHERE b.reparto=${dbreparto} AND a.tipo_doc='D'");
		$dpeso    = floatval($row['peso']);
		$dparadas = floatval($row['parada']);
		$dcana    = floatval($row['cana']);
		$dmonto   = floatval($row['monto']);
		$dbultos  = floatval($row['bultos']);

		$dvolumen = floatval($this->datasis->dameval("
		SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
		FROM sfac   AS a
		JOIN sfac   AS d ON d.factura=a.numero AND a.tipo_doc='F'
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
	function agregaf($reparto, $factura, $xmensa=1){
		$dbfactura = $this->db->escape($factura);
		$dbreparto = $this->db->escape($reparto);
		$actual    = intval($this->datasis->dameval("SELECT reparto FROM sfac WHERE id=${dbfactura}"));
		if($actual == 0){
			$mSQL = "UPDATE sfac SET reparto=${dbreparto} WHERE id=${dbfactura}";
			$this->db->query($mSQL);
			$msj = 'Factura Agregada';
		}elseif($actual!=$reparto){
			$msj = 'Factura Agregada en otro despacho';
		}else{
			$mSQL = "UPDATE sfac SET reparto=0 WHERE id=${dbfactura}";
			$this->db->query($mSQL);
			$nfac = $this->datasis->dameval("SELECT numero FROM sfac WHERE id=${dbfactura}");
			// Elimina el rechequo
			$mSQL = "DELETE FROM repabulto WHERE factura='${nfac}'";
			$this->db->query($mSQL);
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
		if ( $xmensa == 1)
			echo json_encode($rt);
	}

	function autollenar($id){
		$id=intval($id);
		if($id>0){
			$zona = $this->input->post('zona');
			$vd   = $this->input->post('vd');

			if($zona!==false || $vd!==false){
				$this->_autollenar($id,$vd,$zona);

				$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfac WHERE reparto=${id}");
				$peso    = floatval($row['peso']);
				$paradas = floatval($row['parada']);
				$cana    = floatval($row['cana']);

				$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
				FROM sfac   AS a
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

		$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfac WHERE reparto=${dbreparto}");
		$peso    = floatval($row['peso']);
		$paradas = floatval($row['parada']);
		$cana    = floatval($row['cana']);
		$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
		FROM sfac   AS a
		JOIN sitems AS b ON a.id=b.id_sfac
		JOIN sinv   AS c ON b.codigoa=c.codigo
		WHERE a.reparto=${dbreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

		$sel=array('a.cod_cli','SUM(b.cana*c.alto*c.ancho*c.largo) AS volumen','SUM(COALESCE(c.peso,0)*b.cana) peso','a.id');
		$this->db->select($sel);
		$this->db->from('sfac   AS a');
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
				$canapar   = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE reparto=${dbreparto} AND cod_cli=${dbcod_cli}"));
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
					$mSQL="UPDATE sfac SET reparto=${dbreparto} WHERE tipo_doc='F' AND id=${itid}";
					$ban = $this->db->simple_query($mSQL);

					//Busca las del mismo cliente otras rutas
					$this->db->select($sel);
					$this->db->from('sfac   AS a');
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
								$mSQL="UPDATE sfac SET reparto=${dbreparto} WHERE tipo_doc='F' AND id=${iitid}";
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

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sfac');
		$mWHERE[] = array('', 'reparto', array($id,'0'), '' );
		$mWHERE[] = array('', 'tipo_doc !='       , 'X', '' );
		$mWHERE[] = array('', 'MID(numero,1,1) !=', '_', '' );
		$mWHERE[] = array('', 'entregable'        , 'S', '' );

		$response   = $grid->getData('sfac', array(array()), array('id', 'numero','fecha AS facfecha', 'cod_cli','zona', 'vd', 'reparto', 'peso','nombre'), false, $mWHERE, 'id','desc' );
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






		$grid->addField('tipo');
		$grid->label('Tipo');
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

		$grid->addField('bultos');
		$grid->label('Bultos');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 70,
			'editable'      => 'false',
			'search'        => 'true'
		));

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

		$grid->addFeld('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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
		$grid->label('Entrega/Reparto');
		$grid->params(array(
			'hidden'        => 'false',
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 120,
			'edittype'      => "'text'",
		));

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
				if(aData.tipo == "P"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#008B00" });
				}else if(aData.tipo =="E"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#2F3CAD" });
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
	//
	function defgridit($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;
		$grid->setRowNum(1000);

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
			'editable'      => 'false',
			'width'         => 85,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false, date:true}',
			'formoptions'   => '{ label:"Fecha de Entrega" }'
		));

		$grid->addField('repcob');
		$grid->label('T.Cobro');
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



			}'
		);

		$pdreparto=$this->datasis->traevalor('DESINREPARTO','Permite la desincorporacion de facturas en el reparto (S/n)');
		if($pdreparto!='N'){
			$grid->setOndblClickRow('
				,ondblClickRow: function(id){
					var mid = $(gridId1).jqGrid(\'getGridParam\',\'selrow\');
					if(mid){ // ID del Reparto
						var id = $(gridId2).jqGrid(\'getGridParam\',\'selrow\');
						if(id){ // ID de la factura
							var ret = $(gridId1).getRowData(mid);
							if(ret.tipo == "C"){
								var itret = $(gridId2).getRowData(id);
								$.prompt(\'<span style="font-size:1.4em;">Excluir Factura <b>\'+itret.numero+\'</b> del reparto</span>\', 
								{
								buttons: { "Quitar": true, "Cancelar": false },
								submit: function(e,v,m,f){
									if(v){
										$.post("'.site_url($this->url.'quita').'/"+id, function(data){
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
						$row=$this->datasis->damerow('SELECT numero,reparto FROM sfac WHERE id='.$iid);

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
	// QUITA FACTURAS NO ENTREGADAS
	//
	function quita($id){
		$pdreparto=$this->datasis->traevalor('DESINREPARTO');
		if($pdreparto=='N'){
			return false;
		}
		echo $this->revisatrans($id);
	}

	function revisatrans($id){
		$rt=array('status'=>'B','msj'=>'');
		$dbid = intval($id);
		$numero   = $this->datasis->dameval("SELECT numero FROM sfac WHERE id=${dbid}");
		$transac   = $this->datasis->dameval("SELECT transac FROM sfac WHERE id=${dbid}");
		$this->transcerca=$this->load->database('transcerca',TRUE);
		$existe = $this->transcerca->query("SELECT COUNT(*) FROM sfacrep WHERE transac='".$transac."' AND numero='".$numero."'");
		$rr = $existe->row_array();
		$aa = each($rr);
		if($aa[1] > 0){

			$rt['msj'] = 'No podemos desincorporar un documento recibido por TRANSCERCA';
			return json_encode($rt);
		}	
			echo $this->_quita($id);

	}


	function _quita($id){
		$dbid = intval($id);
		$rt=array('status'=>'B','msj'=>'');
		if($dbid>0){
			$rowval   = $this->datasis->damerow("SELECT reparto, entregable, numero, tipo_doc, repcob FROM sfac WHERE id=${dbid}");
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
			if($tipo == 'C' && $entrega != 'N'){
				

				$this->db->where('id',$dbid);
				$this->db->update('sfac',array('reparto' => 0));
				$this->db->query("UPDATE reparto SET eliminadas=CONCAT_WS(',',TRIM(eliminadas),${dbid}) WHERE id=${dbreparto}");

				// Elimina del chequeo
				$this->db->query("DELETE FROM repabulto WHERE factura='".$rowval['numero']."'");

				$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfac WHERE reparto=${dbreparto}");
				$peso    = floatval($row['peso']);
				$paradas = floatval($row['parada']);
				$cana    = floatval($row['cana']);
				

				$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
				FROM sfac   AS a
				JOIN sitems AS b ON a.id=b.id_sfac
				JOIN sinv   AS c ON b.codigoa=c.codigo
				WHERE a.reparto=${dbreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

				$this->db->where('id',$reparto);
				$this->db->update('reparto',array('peso'=>$peso, 'facturas'=>$cana, 'volumen'=>$volumen, 'paradas'=>$paradas ));

				$fnumero=$rowval['tipo_doc'].' '.$rowval['numero'];
				logusu('reparto',"Retiro factura ${fnumero} id: ${id} reparto ${reparto}");
				$rt['msj'] = 'Factura Retirada';
				return json_encode($rt);



/*
				//Elimina de transcerca
				$existetrans =	$this->transcerca->query("SELECT COUNT(*) FROM sfacrep WHERE numero='".$rowval['numero']."'");
				if($existetrans>=0 ){
				$rt['msj'] = 'Eliminada de Transcerca';
				$this->transcerca=$this->load->database('caracas',TRUE);
				$this->transcerca->query("DELETE FROM sfacrep WHERE numero='".$rowval['numero']."'");
				return json_encode($rt);
				}
*/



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
	function incorporar($idreparto,$idsfac){
		$idsfac   = intval($idsfac);
		$idreparto= intval($idreparto);
		$row      = $this->datasis->damerow("SELECT tipo,eliminadas FROM reparto WHERE id=${idreparto}");
		if(empty($row)){
			return false;
		}
		$repartoesta=intval($this->datasis->dameval("SELECT reparto FROM sfac WHERE id=${idsfac}"));
		if($repartoesta!=0){
			echo "La factura ya fue incorpoada en otro reparto (${repartoesta})";
			return false;
		}
		$pos=strpos($row['eliminadas'],"${idsfac}");
		if($row['tipo'] == 'C' && $pos!==false){
			$this->db->where('id',$idsfac);
			$this->db->update('sfac',array('reparto' => $idreparto));

			$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfac WHERE reparto=${idreparto}");
			$peso    = floatval($row['peso']);
			$paradas = floatval($row['parada']);
			$cana    = floatval($row['cana']);

			$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
			FROM sfac   AS a
			JOIN sitems AS b ON a.id=b.id_sfac
			JOIN sinv   AS c ON b.codigoa=c.codigo
			WHERE a.reparto=${idreparto} AND c.alto IS NOT NULL AND c.ancho IS NOT NULL AND c.largo IS NOT NULL"));

			$this->db->where('id',$idreparto);
			$this->db->update('reparto',array('peso'=>$peso, 'facturas'=>$cana , 'paradas'=>$paradas, 'volumen'=>$volumen));

			logusu('reparto',"Incorporacion factura id: ${idsfac} reparto ${idreparto}");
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
				'tipo_doc', 'numero', 'fecha', 'zona', 'peso', 'cod_cli', 'bultos',
				'nombre', 'vd', 'totalg', 'almacen', 'entregado', 'repcob', 'id'
			);

			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}
/*
		$mSQL     = "
		UPDATE reparto 
		SET bultos = (SELECT sum(COALESCE(bultos,0)*(numero=maestra)) FROM sfac WHERE reparto=${dbid}) 
		WHERE reparto.id = ${dbid}";
		$this->db->query($mSQL);
*/
		$mSQL  = "
		SELECT a.tipo_doc, a.numero, a.fecha, a.zona, c.ruta, a.peso, a.cod_cli, a.nombre, a.vd, a.totalg, a.almacen, a.entregado, a.repcob, a.bultos, a.prepara, a.id, b.numero pedido 
		FROM sfac a
		LEFT JOIN pfac b ON a.numero = b.factura  
		LEFT JOIN sclitrut c ON a.cod_cli = c.cliente
		WHERE a.reparto=${dbid} ${orderby}
		";

		$mSQL  .= "
		UNION ALL 
		SELECT a.tipo_doc, a.numero, a.fecha, b.zona, c.ruta, 0 peso, a.cod_cli, a.nombre, b.vendedor vd, a.monto totalg, '' almacen, '' entregado, '' repcob, 0 bultos, 'N' prepara, a.id, '' pedido 
		FROM smov a
		JOIN scli b ON a.cod_cli = b.cliente
		LEFT JOIN sclitrut c ON b.cliente = c.cliente
		WHERE a.reparto=${dbid} ${orderby}
		";

		$mSQL  .= "
		UNION ALL 
		SELECT 'RE' tipo_doc, a.numero, a.fecha, b.zona, c.ruta, 0 peso, a.cod_cli, a.nombre, b.vendedor vd, 0 totalg, '' almacen, '' entregado, '' repcob, 0 bultos, 'N' prepara, a.id, '' pedido 
		FROM recla a
		JOIN scli b ON a.cod_cli = b.cliente
		LEFT JOIN sclitrut c ON b.cliente = c.cliente
		WHERE a.reparto=${dbid} ${orderby}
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

			$posibles=array('bultos');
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

			$this->db->where('id'   , $id);
			$this->db->update('sfac', $data);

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
		$mSQL="SELECT IF(SUM(b.id IS NOT NULL)=0,0,1)  AS orde, a.codigo, CONCAT_WS(' ',codigo,descrip,capacidad,placa) AS descrip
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
		$edit->vehiculo = new dropdownField('Veh&iacute;culo','vehiculo');
		$edit->vehiculo->option('','Seleccionar');
		$edit->vehiculo->options($arr_vehi);
		//$edit->vehiculo->options("SELECT codigo, CONCAT_WS(' ',codigo,descrip,capacidad,placa) AS v FROM flota WHERE activo='S' ORDER BY descrip");
		$edit->vehiculo->rule='required';
		$edit->vehiculo->style = 'width:300px;';
		
		$edit->transbordo = new dropdownField('Transbordo','transbordo');
		$edit->transbordo->option('','Seleccionar');
		$edit->transbordo->options($arr_vehi);
		$edit->transbordo->style = 'width:300px;';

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

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->insertValue = date('Ymd');
		$edit->fecha->size =12;
		$edit->fecha->maxlength =8;
		$edit->fecha->calendar=false;

		$edit->ayudante1 = new dropdownField('Primer Ayudante','ayudante1');
		$edit->ayudante1->option('','Ninguno');
		$edit->ayudante1->options($arr_ayud);
		$edit->ayudante1->style='width:300px;';

		$edit->ayudante2 = new dropdownField('Segundo Ayudante','ayudante2');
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
		$do->set('tipo','Z');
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

		$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE reparto=${id}"));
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
			FROM sfac AS a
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
	function ajaxsfac($id){
		$dbid=intval($id);
		$row=$this->datasis->damerow("SELECT b.nombre,b.rifci,a.fecha FROM sfac AS a JOIN scli AS b ON a.cod_cli=b.cliente WHERE a.id=${dbid}");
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
		//	FROM sfac   AS a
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
			FROM sfac   AS a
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
		$mSQL = "SELECT a.id, a.tipo_doc, a.numero, a.peso, a.fecha FROM sfac AS a WHERE a.tipo_doc='F' AND a.reparto=${id} AND (a.repcob='' OR a.repcob IS NULL) ORDER BY numero";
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

		$mSQL = "SELECT COUNT(*) AS cana, COUNT(DISTINCT cod_cli) AS paradas, SUM(peso) AS peso FROM sfac WHERE id IN (${ids}) AND reparto=${idreparto}";
		$rowval= $this->datasis->damerow($mSQL);
		if(!empty($rowval)){
			$facturas= $rowval['cana'];
			$paradas = $rowval['paradas'];
			$peso    = $rowval['peso'];
			$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
			FROM sfac   AS a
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

		$mSQL = "UPDATE sfac SET reparto=${id} WHERE id IN (${ids}) AND reparto=${idreparto}";
		$this->db->simple_query($mSQL);

		//Ajusta los valores del reparto anterior
		$row = $this->datasis->damereg("SELECT SUM(COALESCE(peso,0)) peso, COUNT(*) cana, COUNT(DISTINCT cod_cli) AS parada FROM sfac WHERE reparto=${idreparto}");
		$peso    = floatval($row['peso']);
		$paradas = floatval($row['parada']);
		$cana    = floatval($row['cana']);

		$volumen = floatval($this->datasis->dameval("SELECT SUM(b.cana*c.alto*c.ancho*c.largo) AS cana
		FROM sfac   AS a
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

	//******************************************************************
	// Notificar por Correo
	function mailnoti($id){
		$puede = $this->datasis->traevalor('REPARMAIL','Activa el envio de correos al facturar');
		if ( $puede != 'S' ) return;

		$titulo = $this->datasis->traevalor('TITULO1');
		$reparto  = $this->datasis->damereg('SELECT * FROM reparto WHERE id='.$id);
		$query    = $this->db->query('SELECT a.*, b.email, b.zona FROM sfac a JOIN scli b ON a.cod_cli=b.cliente WHERE a.reparto='.$id);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$email  = $row->email;
				if(!empty($email)){
					$salida = $this->datasis->formato('REPARMAIL',$row->id);
					$zona = $this->datasis->damereg('SELECT * FROM zona WHERE codigo='.$this->db->escape($row->zona));
					if (empty($zona)){
						//echo $salida;
						$ret = $this->datasis->correo( $email, $titulo.' factura cargada', $salida, $tipo='html' );	
					} else {
						$user   = trim($zona['correo']);
						$from   = 'Zona '.$zona['nombre'].' <'.$user.'>';
						$pass   = trim($zona['clave']);
						//echo $salida;
						$ret = $this->datasis->correoenv( $from, $user, $pass, $email, $titulo.' Factura cargada para Envio', $salida, $tipo='html' );	
					}
				}
			}
		}
	}

	//******************************************************************
	//
	function instalar(){
		if(!$this->db->table_exists('reparto')){
			$mSQL="CREATE TABLE `reparto` (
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
				estampa    DATETIME      NULL DEFAULT NULL,
				usuario    CHAR(12)      NULL DEFAULT NULL,
				hora       CHAR(8)       NULL DEFAULT NULL,
				eliminadas VARCHAR(200)  NULL DEFAULT '',
				volumen    DECIMAL(10,2) NULL DEFAULT '0.00',
				paradas    INT(11)  NULL DEFAULT '0',
				tcierre    DATETIME NULL DEFAULT NULL,
				monto      DECIMAL(12,2) NULL DEFAULT '0.00' COMMENT 'Monto recibido',
				razon      TEXT NULL COMMENT 'razon por la que se anulo',
				PRIMARY KEY (id)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			AUTO_INCREMENT=1";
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
			$mSQL="ALTER TABLE reparto ADD COLUMN bultos INT(11) NULL DEFAULT '0' COMMENT 'Monto recibido' ";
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

		if(!in_array('transbordo',$campos)){
			$mSQL="ALTER TABLE `reparto` ADD COLUMN `transbordo` VARCHAR(10) NULL DEFAULT NULL AFTER `vehiculo`";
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
			ADD INDEX `chofer` (`chofer`),
			ADD INDEX `vehiculo` (`vehiculo`)";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('orgidreparto',$campos)){
			$mSQL="ALTER TABLE `reparto`
			ADD COLUMN `orgidreparto` INT(11) NULL DEFAULT NULL COMMENT 'Reparto originario' AFTER `idreparto`;";
			$this->db->simple_query($mSQL);
		}

		//Campos en sfac
		$campos=$this->db->list_fields('sfac');
		if(!in_array('reparto',  $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN reparto   INT(11)       NULL DEFAULT 0 AFTER manual");
		if(!in_array('embalada', $campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN embalada  CHAR(1)       NULL DEFAULT 'N' AFTER reparto");
		if(!in_array('fembalada',$campos)) $this->db->query("ALTER TABLE sfac ADD COLUMN fembalada DATETIME NULL DEFAULT NULL AFTER embalada");

		//Campos en flota
		$campos=$this->db->list_fields('flota');
		if(!in_array('volumen',$campos)){
			$mSQL="ALTER TABLE `flota`
			ADD COLUMN `volumen` DECIMAL(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Capacidad volumetrica' AFTER `capacidad`,
			ADD COLUMN `paradas` INT NOT NULL DEFAULT '0.00' COMMENT 'Cantidad de paradas por reparto' AFTER `volumen`";
			$this->db->simple_query($mSQL);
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
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC;
			";
			$this->db->simple_query($mSQL);
		}
	}
}
