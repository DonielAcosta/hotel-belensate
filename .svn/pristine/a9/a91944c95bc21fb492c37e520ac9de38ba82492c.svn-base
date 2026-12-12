<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Bcaj extends Controller {
	var $titp='Depositos Transferencias y Remesas';
	var $tits='Depositos Transferencias y Remesas';
	var $url ='finanzas/bcaj/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->helper('file');
		$this->load->library('jqdatagrid');
		if ( read_file('./system/application/config/datasis.php')) {
			$this->config->load('datasis');
		} else {
			$this->config->set_item('cajas', array('cobranzas'=>'99','efectivo'=>'99', 'valores'=>'99', 'tarjetas'=>'99', 'gastos'=>'99'));
		}
		$this->guitipo=array('DE'=>'Deposito','TR'=>'Transferencia');
		$this->bcajnumero='';
	}

	function index(){
		$this->instalar();
		redirect($this->url.'jqdatag');
	}


	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){
		if (!$this->datasis->sidapuede('BCAJ', 'TODOS')) {
			redirect('/bienvenido/noautorizado');
		}

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 200, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		$grid->wbotonadd(array('id'=>'impbtn',    'img'=>'assets/default/images/print.png',   'alt'=>'Imprimir documento', 'label'=>'Imprimir Doc.' ));
		$grid->wbotonadd(array('id'=>'princheque','img'=>'assets/default/images/print.png','alt' => 'Imprimir cheque', 'label'=>'Imprimir Cheque'));

		$pinclu = $this->datasis->sidapuede('BCAJ','INCLUIR%');
		if($pinclu){
			$grid->wbotonadd(array('id'=>'prinlote',   'img'=>'assets/default/images/print.png',   'alt' => 'Imprimir Lote',           'label'=>'Imprimir Lote'));
			$grid->wbotonadd(array('id'=>'consigpele', 'img'=>'assets/default/images/monedas.png', 'alt'=>'Efectivo Transito',         'label'=>'Pago Electrónico',   'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'btndefectiv','img'=>'images/arrow_right.png',            'alt'=>'Envio Directo',             'label'=>'Depósito Bancario',  'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'cerrardpt',  'img'=>'images/candado.png',                'alt'=>'Cerrar Deposito',           'label'=>'Cerrar Deposito',    		 'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'dtarjeta',   'img'=>'images/tarjetas.jpg',               'alt'=>'Depositar Tarjetas',        'label'=>'Tarjetas', 		  		 'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'dauto', 'img'=>'images/rendicion.jpg', 'alt'=>'Deposito Lotes', 'label'=>'Deposito Lotes', 'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'transferen', 'img'=>'images/fusionar.png',               'alt'=>'Transferencias',            'label'=>'Transferencias',     		 'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'reintegros', 'img'=>'assets/default/images/rein.png',    'alt'=>'Redondeos',                 'label'=>'Reintegro Sobrantes',       'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'dcambio', 'img'=>'assets/default/images/divisacambio.png', 'alt'=>'Cambio', 'label'=>'Cambio Monetario', 'tema'=>'anexos'));
		}

		if($this->datasis->sidapuede('BCAJ','BORR_REG%')){
			$grid->wbotonadd(array('id'=>'borrar',    'img'=>'images/delete.png', 'alt'=>'Eliminar Movimiento', 'label'=>'Eliminar Mov.', 'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'borrarl',   'img'=>'images/borrar.jpg', 'alt'=>'Eliminar Lote', 'label'=>'Eliminar Lote', 'tema'=>'anexos'));
		}

		if($this->datasis->sidapuede('PRMO','INCLUIR%')){
			$grid->wbotonadd(array('id'=>'chdevo',    'img'=>'images/face-sad.png',               'alt'=>'Cheque de cliente devuelto',  'label'=>'Devolver CH.', 'tema'=>'anexos'));
		}

		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'forma1', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var meco=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return meco;
		};';

		$param['WestPanel']    = $WestPanel;
		$param['readyLayout']  = $readyLayout;

		//$param['EastPanel']  = $EastPanel;
		$param['listados']     = $this->datasis->listados('BCAJ', 'JQ');
		$param['otros']        = $this->datasis->otros('BCAJ', 'JQ');
		$param['funciones']    = $funciones;

		$param['centerpanel']  = $centerpanel;
		$param['SouthPanel']   = $SouthPanel;
		$param['temas']        = array('proteo','darkness','anexos1');

		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;

		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function tconsulta(transac){
			if (transac)	{
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Transaccion invalida</h1>");
			}
		};';

		$mSQL  = "SELECT codbanc, CONCAT(codbanc, ' ', TRIM(banco), IF(tbanco='CAJ',' ',numcuent) ) banco FROM banc WHERE tbanco='CAJ' AND activo='S' AND codbanc<>'00' ORDER BY codbanc ";
		$efcaja = $this->datasis->llenaopciones($mSQL, true, 'efcaja');

		$mSQL   = "SELECT codbanc, CONCAT(codbanc, ' ', TRIM(banco),' ', IF(tbanco='CAJ',' ',numcuent) ) banco FROM banc WHERE tbanco<>'CAJ' AND activo='S' ORDER BY codbanc ";
		$efbanco = $this->datasis->llenaopciones($mSQL, true, 'efbanco');


		//Cierre de Deposito
		$bodyscript .= '
		$(function() {
			$("#cerrardpt").hide();
			$("#chdevo").hide();
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var fnumero  = $("#fnumero");
			var ffecha   = $("#ffecha");
			var grid     = jQuery("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( fnumero ).add( ffecha );
			var tips = $( ".validateTips" );

			s = grid.getGridParam(\'selarrrow\');
			$( "input:submit, a, button", ".otros" ).button();

			var fnombre = $("#name" ),
				email = $( "#email" ),
				password = $( "#password" ),
				allFields = $( [] ).add( name ).add( email ).add( password ),
				tips = $( ".validateTips" );';


		// Pago Electronico
		$bodyscript .= '
			$("#consigpele").click( function(){
				$.post("'.site_url($this->url.'consigpele').'",
					function(data){
						$("#fedita").dialog( {height: 300, width: 500} );
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
				})

			});';

		// Pago Reintegro Sobrantes
		$bodyscript .= '
			$("#reintegros").click( function(){
				$.post("'.site_url($this->url.'reintegros').'",
					function(data){
						$("#fedita").dialog( {height: 590, width: 800} );
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
				})
			});';

		$bodyscript .= '
			$("#efectivo-form").dialog({
				autoOpen: false,
				height: 300,
				width: 420,
				modal: true,
				buttons: {
					"Guardar": function() {
						var bValid = true;
						//allFields.removeClass( "ui-state-error" );
						bValid = bValid && probar( efcaja,  "Caja" );
						bValid = bValid && probar( efbanco, "Banco" );
						bValid = bValid && probar( efmonto, "Monto" );
						if ( bValid ) {
							$.ajax({
								type: "POST",
								url:"'.site_url('finanzas/sfpach/efectivo').'",
								processData: true,
								data: "caja="+escape(efcaja.val())+"&banco="+escape(efbanco.val())+"&monto="+escape(efmonto.val()),
								success: function(a){
									var res = $.parseJSON(a);
									$.prompt(res.mensaje,
										{ submit: function(e,v,m,f){
											window.open(\''.base_url().'formatos/ver/BANCAJA/\'+res.numero, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
											}
										}
									);
									return [true, a ];
									}
							})
							$( this ).dialog( "close" );
						}
					},
					Cancelar: function() {$( this ).dialog( "close" );}
				},
				close: function() {allFields.val( "" ).removeClass( "ui-state-error" );}
			});';

		//Cheque Devuelto
		$bodyscript .= '
			$("#chdevo").click( function(){
				var id = jQuery("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid1.'").jqGrid(\'getRowData\',id);
					$.prompt(
						"<h1>Cheque Devuelto </h1><table width=\"100%\"><tr><td>Número: "+ret.num_ref+"</td><td>Fecha: "+ret.fecha+"</td></tr><tr><td>Banco: "+ret.banco+"</td><td>Monto: "+nformat(ret.monto,2)+"</td></tr></table>",
						{
							buttons: { "Devolver":true, "Cancelar": false }, focus: 1,
							submit: function(e,v,m,f){
								if(v){
									$.post("'.site_url('finanzas/prmo/prmochdev').'/"+id, function(data){ alert(data); });
								}
							}
						}
					);
				}else{
					$.prompt("<h1>Por favor Seleccione un Movimiento.</h1>");
				}
			});';

		// Imprimir lote
		$bodyscript .= '
			$("#prinlote").click( function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					btns = { "PDF": "S","Texto":"N"};
					$.prompt("<h2>Qué modalidad desea imprimir?</h2>",{
						buttons: btns,
						submit: function(e,v,m,f){
							if(v=="S"){
								window.open(\''.site_url($this->url.'bcajprintl').'/\'+id+\'/\'+v, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
							}else{
								window.open(\''.site_url($this->url.'bcajprintl').'/\'+id+\'/\'+v, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
							}
						}
					})
				} else { $.prompt("<h1>Por favor Seleccione un Movimiento</h1>");}
			});';

		// Imprimir
		$bodyscript .= '
			$("#impbtn").click( function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					btns = { "PDF": "S","Texto":"N"};
					$.prompt("<h2>Qué modalidad desea imprimir?</h2>",{
						buttons: btns,
						submit: function(e,v,m,f){
							if(v=="S"){
								window.open(\''.site_url($this->url.'bcajprint').'/\'+id+\'/\'+v, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
							}else{
								window.open(\''.site_url($this->url.'bcajprint').'/\'+id+\'/\'+v, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
							}
						}
					})
				} else { $.prompt("<h1>Por favor Seleccione un Movimiento</h1>");}
			});';


/*
					$.prompt("",
						window.open(\''.site_url($this->url.'bcajprint').'/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
						window.open(\''.site_url($this->url.'bcajprint').'/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');

					)

*/

		$bodyscript .= '
			$("#princheque").click( function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					window.open(\''.site_url($this->url.'impcheque').'/\'+id, \'_blank\', \'width=300,height=400,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-200), screeny=((screen.availWidth/2)-150)\');
				} else { $.prompt("<h1>Por favor Seleccione un Egreso</h1>");}
			});';


		//Deposito Bancario
		$bodyscript .= '
			$("#btndefectiv").click( function(){
				$.post("'.site_url($this->url.'depositoefe/create').'",
					function(data){
						$("#fedita").dialog( {height: 350, width: 500} );
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
				})

			});';

		//Transferencia
		$bodyscript .= '
			$("#transferen").click( function(){
				$.post("'.site_url($this->url.'transferencia/create').'",
					function(data){
						$("#fedita").dialog( {height: 440, width: 410,title: "Transferencias"} );
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
				})

			});';

		//Deposito de Tarjetas
		$bodyscript .= '
			$("#dtarjeta").click( function(){
				$.post("'.site_url($this->url.'depositotar/create').'",
				function(data){
					$("#fedita").dialog( {height: 350, width: 650, title: "Movimiento de caja"} );
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				})
			});';

		//Deposito Automatico
		$bodyscript .= '
			$("#dauto").click( function(){
				$.post("'.site_url($this->url.'depositoauto/create').'",
				function(data){
					$("#fshow").dialog( {height: 380, width: 580, title: "Deposito Automatico"} );
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				})
			});';

					//Deposito CAmbios
		$bodyscript .= '
		$("#dcambio").click( function(){
			$.post("'.site_url($this->url.'depositocambio/create').'",
			function(data){
				$("#fedita").dialog( {height: 500, width: 700, title: "Cambio Monetario"} );
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		});';

		$bodyscript .= '
			$("#cerrardpt").click(function() {
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret    = $("#newapi'. $grid0.'").getRowData(id);
					mId = id;
					$.post("'.base_url().'finanzas/bcaj/formacierre/"+id, function(data){
						$("#forma1").html(data);
					});
					if ( ret["status"] == "P" ){
						$( "#forma1" ).dialog( "open" );
					} else {
						$.prompt("<h1>Movimiento no esta Pendiente</h1>");
					}
				} else { $.prompt("<h1>Por favor Seleccione un Deposito</h1>");}
			});';

		$bodyscript .= '
			$("#borrar").click(function() {
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				var m = "";
				if (id)	{
					$.prompt( "Eliminar Registro? ",{
							buttons: { Borrar:true, Cancelar:false},
							submit: function(e,v,m,f){
								if (v == true) {
									$.get("'.site_url($this->url.'bcajborra').'/"+id,
									function(data){
										var res = $.parseJSON(data);
										if ( res.status == "A"){
											$("#newapi'. $grid0.'").trigger("reloadGrid");
											apprise("Movimiento Eliminado");
										} else {
											apprise(res.mensaje);
										}
									});
								}
							}
						}
					);
				} else {
					$.prompt("<h2>Por favor Seleccione un Movimiento</h2>");
				}
			});';

		//BORRAR EN LOTE
		$bodyscript .= '
			$("#borrarl").click(function() {
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				var m = "";
				if (id)	{
					$.prompt( "<h1><font color=red>Advertencia: Eliminar este registro elimina todos los registros del lote</font></h1><br><h3><b><font color=green>La Operacion Tardara Unos Segundos, Por Favor Esperar Una Vez Haga Clic En Borrar</font></b></h3><br><h3>Seguro Desea Eliminar Registros Del Lote Seleccionado?</h3>",{
							buttons: { Borrar:true, Cancelar:false},
							submit: function(e,v,m,f){
								if (v == true) {
									$.get("'.site_url($this->url.'bcajborral').'/"+id,
									function(data){
										var res = $.parseJSON(data);
										if ( res.status == "A"){
											$("#newapi'. $grid0.'").trigger("reloadGrid");
											apprise("Movimiento Eliminado Del Lote: "+res.lote);
										} else {
											apprise(res.mensaje);
										}
									});
								}
							}
						}
					);
				} else {
					$.prompt("<h2>Por favor Seleccione un Movimiento</h2>");
				}
			});';

		$bodyscript .= '
			$("#forma1").dialog({
				autoOpen: false, height: 470, width: 550, modal: true,
				buttons: {
					"Cerrar Deposito": function() {
						var bValid = true;
						allFields.removeClass( "ui-state-error" );
						if(bValid){
							$.ajax({
								type: "POST",
								dataType: "html",
								url:"'.site_url('finanzas/bcaj/cerrardpt').'",
								async: false,
								data: $("#cierreforma").serialize(),
								success: function(r,s,x){
									var res = $.parseJSON(r);
									if(res.status == "E"){
										alert("Error: "+res.mensaje);
									}else{
										alert(res.mensaje);
										grid.trigger("reloadGrid");
										$( "#forma1" ).dialog( "close" );
										return true;
									}
								}
							});
						}
					},
					Cancel: function() {
						$( this ).dialog( "close" );
					}
				},
				close: function() {
					allFields.val( "" ).removeClass( "ui-state-error" );
				}
			});';

		$bodyscript .= '
			$("#fedita").dialog({
				autoOpen: false, height: 500, width: 700, modal: true,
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
										'.$this->datasis->jwinopen(site_url($this->url.'bcajprint').'/\'+json.pk+\'/id\'').';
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

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	//IMPRESION DP LOTE
	//
	function bcajprintl($id){
		$dbid = $this->db->escape($id);
		$mSQL = "SELECT nrlote FROM bcaj WHERE id=${dbid}";
		$lote = $this->datasis->dameval($mSQL);
		if($lote==0 || $lote==''){
			echo 'El documento no contiene lote';
		}else{
			redirect('formatos/descargar/BANCAJAL/'.$lote);
		}
	}

	//******************************************************************
	//GUARDA DP AUTOMATICOS
	//
	function guardadpauto(){
		$dbid  = $this->db->escape($this->input->post('id'));
		$lote  = $this->input->post('lote');
		$recibe= $this->input->post('banco');
		$numero= $this->input->post('numero');
		$monto = $this->input->post('monto');
		$fecha = $this->input->post('fecha');
		$envia = $this->input->post('mcaj');
		$tipo  = $this->input->post('tipo');
		$tasa  = $this->datasis->tasadolarfecha($fecha);
		$montod= round($monto/$tasa,2);
		$cheque= 0;
		//verifica lote no se repita
		$rt=$this->_transferendepefelote($fecha,$monto,$cheque,$envia,$recibe,$numero,$lote,$tipo);

		$mSQL = "UPDATE sfpa SET dpauto = 'S' WHERE id = ${dbid}";
		$this->db->query($mSQL);

		if($rt){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     => $this->bcaj_id
			);
			echo json_encode($rt);
		}else{
			$rt=array(
				'status' =>'B',
				'mensaje'=>'Problemas al guardar el registro',
				'pk'     =>null
			);
			echo json_encode($rt);
		}
	}

	//******************************************************************
	//DEVUELVE PROX NUMERO DE LOTE
	//
	function getlotedp(){
		$data = array();
		$lote = $this->datasis->fprox_numero('ndplote');
		$data['lote'] = $lote;
		echo json_encode($data);
	}

	###################################
	# GUARDADO DEPOSITO EN BANCO LOTE #
	###################################
	function _transferendepefelote($fecha, $efectivo, $cheque, $envia, $recibe, $numeror, $bucle, $tipo, $moneda='Bs'){
		$monto=$efectivo+$cheque;
		if($monto<=0) return true;
		if(empty($numeror)){
            $numero = $this->datasis->fprox_numero('nbcaj');
		}else{
            $numero = $numeror;
		}
		if($bucle==1){
			$lote 	= $this->datasis->fprox_numero('ndplote');
			$lote 	= str_pad($lote, 8, '0', STR_PAD_LEFT);
			$dblote = $this->db->escape($lote);
		}else{
			$lote	= $this->datasis->dameval("SELECT numero FROM ndplote ORDER BY numero DESC LIMIT 1");
			$lote 	= str_pad($lote, 8, '0', STR_PAD_LEFT);
			$dblote = $this->db->escape($lote);
		}

		$transac= $this->datasis->fprox_numero('ntransa');
		$numeroe= $this->datasis->banprox($envia);
		$numeroe = str_pad($numeroe, 12, '0', STR_PAD_LEFT);
		$usuario = $this->secu->usuario();
		$estampa = date('Y-m-d');
		$hora    = date('H:i:s');
		$benefi  = trim($this->datasis->traevalor('TITULO1'));

		$sp_fecha= str_replace('-','',$fecha);
		$error  = 0;
		$this->bcajnumero=$numero;

		$mSQL='SELECT codbanc,numcuent,tbanco,banco,saldo FROM banc WHERE codbanc IN ('.$this->db->escape($envia).','.$this->db->escape($recibe).')';
		$query = $this->db->query($mSQL);
		$infbanc=array();
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$infbanc[$row->codbanc]['numcuent']=$row->numcuent;
				$infbanc[$row->codbanc]['tbanco']  =$row->tbanco;
				$infbanc[$row->codbanc]['banco']   =$row->banco;
				$infbanc[$row->codbanc]['saldo']   =$row->saldo;
			}
		}

		//Asigna lote a sfpa
		$dbnumero	= $this->db->escape($numeror);
		$mSQL		= "UPDATE sfpa SET nrlote = ${dblote} WHERE num_ref = ${dbnumero}";
		$this->db->query($mSQL);

		$data=array(
			'tipo'    => 'DE',
			'fecha'   => $fecha,
			'numero'  => $this->datasis->fprox_numero('nbcaj'), //str_pad($numero, 12, '0', STR_PAD_LEFT),
			'transac' => $transac,
			'usuario' => $usuario,
			'envia'   => $envia,
			'tipoe'   => 'ND',
			'numeroe' => $numeroe,
			'bancoe'  => $infbanc[$envia]['banco'],
			'recibe'  => $recibe,
			'tipor'   => 'NC',
			'numeror' => str_pad($numeror, 12, '0', STR_PAD_LEFT), //$numeror,
			'bancor'  => $infbanc[$recibe]['banco'],
			'concepto'=> 'DEPOSITO DE CAJA '.$envia.' A BANCO '.$recibe,
			'concep2' => '',
			'benefi'  => $benefi,
			'boleta'  => '',
			'precinto'=> '',
			'comprob' => '',
			'totcant' => '',
			'status'  => 'C',
			'estampa' => $estampa,
			'hora'    => $hora,
			'deldia'  => $fecha,
			'tarjeta' => 0,
			'tdebito' => 0,
			'cheques' => $cheque,
			'efectivo'=> $efectivo,
			'comision'=> 0,
			'islr'    => 0,
			'monto'   => $monto,
			'nrlote'  => $lote,
		);

		$sql=$this->db->insert_string('bcaj', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }else{ $this->bcaj_id=$this->db->insert_id(); }

		//Crea el egreso en el banco
		$this->datasis->actusal($envia,$sp_fecha, (-1)*$monto);

		$data=array();
		$data['codbanc']  = $envia;
		$data['numcuent'] = $infbanc[$envia]['numcuent'];
		$data['banco']    = $infbanc[$envia]['banco'];
		$data['saldo']    = $infbanc[$envia]['saldo'];
		$data['tipo_op']  = 'ND';
		$data['numero']   = $numeroe;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'CAJAS';
		$data['nombre']   = 'DEPOSITO DESDE CAJA';
		$data['monto']    = $monto;
		$data['concepto'] = 'DEPOSITO DE CAJA '.$envia.' A BANCO '.$recibe;
		$data['concep2']  = '';
		$data['transac']  = $transac;
		$data['usuario']  = $usuario;
		$data['estampa']  = $estampa;
		$data['hora']     = $hora;
		$data['benefi']   = '-';
		$data['comprob']  = $numero;
		$data['moneda']   = $moneda;
		$data['nrlote']   = $lote;

		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }

		//Crea el ingreso la otra caja
		$this->datasis->actusal($recibe,$sp_fecha, $monto);

		$data=array();
		$data['codbanc']  = $recibe;
		$data['numcuent'] = $infbanc[$recibe]['numcuent'];
		$data['banco']    = $infbanc[$recibe]['banco'];
		$data['saldo']    = $infbanc[$recibe]['saldo'];
		$data['tipo_op']  = $tipo;
		//$data['numero']   = $numeror;
		$data['numero']   = str_pad($numeror, 12, '0', STR_PAD_LEFT);;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['bruto']    = 0;
		$data['comision'] = 0;
		$data['impuesto'] = 0;
		$data['codcp']    = 'CAJAS';
		$data['nombre']   = 'DEPOSITO DESDE CAJA';
		$data['monto']    = $monto;
		$data['concepto'] = 'DEPOSITO DE CAJA '.$envia.' A BANCO '.$recibe;
		$data['concep2']  = '';
		$data['transac']  = $transac;
		$data['usuario']  = $usuario;
		$data['estampa']  = $estampa;
		$data['hora']     = $hora;
		$data['benefi']   = '-';
		$data['documen']  = $numero;
		$data['comprob']  = $numero;
		$data['moneda']   = $moneda;
		$data['nrlote']   = $lote;
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }
		logusu('bcaj',"Transferencia de caja ${numero} creada");
		return ($error==0) ? true : false;
	}

	//******************************************************************
	//REINTEGRO DE SOBRANTES
	//
	function reintegros(){
		$this->rapyd->load('dataform');
		$edit = new DataForm('finanzas/bcaj/reintegros/process');
		$edit->title('Reintegro De Sobrantes a Clientes');
		$link  = site_url('finanzas/bcaj/get_trrecibe');
		$script='
		$(function(){
			$(".inputnum").numeric(".");
			$("#envia").change(function (){
				concepto();
			});
			$("#recibe").change(function (){
				concepto();
			});
		});

		function concepto(){
			var envia  = $("#envia").val();
			var recibe = $("#recibe").val();
			var cadena="REINTEGRO DE SOBRANTE A CLIENTE";

			if(envia!="" && recibe!=""){
				$("#concepto").val(cadena.replace("<#envia#>", envia).replace("<#recibe#>", recibe));
			}
		}

		function get_trrecibe(){
			var venvi = $("#envia").val();
			var vreci = $("#recibe").val();
			if(venvi.length>0){
				$.post("'.$link.'",{ envia: $("#envia").val()}, function(data){
					$("#recibe").html(data);
					if(vreci.length>0){
						$("#recibe").val(vreci);
					}
				});
			}
		}';

		$edit->script($script);

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size = 10;
		$edit->fecha->calendar = false;

		$edit->envia = new dropdownField('Banco','envia');
		$edit->envia->option('','Seleccionar');
		$edit->envia->style = 'width:220px';
		$descri='CONCAT_WS(\'-\',codbanc,banco) AS descri';
		$edit->envia->options("SELECT TRIM(codbanc) AS codbanc,$descri FROM banc WHERE codbanc<>'DF'");

		$edit->recibe = new dropdownField('Banco/Caja que recibe','recibe');
		$edit->recibe->style = 'width:220px';
		$descri='CONCAT_WS(\'-\',codbanc,banco) AS descri';
		$edit->recibe->options("SELECT TRIM(codbanc) AS codbanc,$descri FROM banc WHERE codbanc='DF'");

		$edit->numeroe = new inputField('Número de envío', 'numeroe');
		$edit->numeroe->in='envia';
	 	$edit->numeroe->rule='condi_required|callback_chnumeroee';
	 	$edit->numeroe->size=15;
		 $edit->numeroe->append('Solo si el que envía es bancos');

		$edit->tipoe = new dropdownField('Tipo','tipoe');
		$edit->tipoe->option('ND','Nota de debito');
		$edit->tipoe->option('CH','Cheque');
		$edit->tipoe->rule='condi_required|callback_chtipoe';
		$edit->tipoe->style  = 'width:120px';
		$edit->tipoe->onchange = 'tipoenvia();';

		$edit->tipor = new dropdownField('Documento Recibido','tipor');
		$edit->tipor->option('NC','Nota de Credito');
		$edit->tipor->rule='condi_required|callback_chtipoe';
		$edit->tipor->style  = 'width:120px';

	 	$edit->concepto = new inputField('Concepto', 'concepto');
		$edit->concepto->size = 41;
	 	$edit->concepto->rule='trim';
	 	$edit->concepto->autocomplete=false;

	 	$edit->benefi = new inputField('Beneficiario','benefi');
		$edit->benefi->size = 41;
	 	$edit->benefi->maxlength=50;
		$edit->benefi->rule   = 'required';

		$edit->total = new inputField('Monto Total:', 'total');
	  	$edit->total->css_class = 'inputnum';
		$edit->total->size      = 10;

		$edit->total->showformat= 'decimal';
		$edit->total->autocomplete= false;
		$edit->total->rule   = 'required';
	    //aqui
		$edit->comision = new inputField('Comision', 'comision');
		$edit->comision->css_class = 'inputnum';
	  	$edit->comision->size      = 10;
		$edit->comision->showformat= 'decimal';
	  	$edit->comision->autocomplete= false;
	  	$edit->comision->rule   = 'required';
	 	//
	 	$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'RS';

		$edit->build_form();

	 	if($edit->on_success()){
 			$fecha   = $edit->fecha->newValue;
			$envia   = $edit->envia->newValue;
 		    $recibe  = $edit->recibe->newValue;
	 		$monto   = $edit->total->newValue;

			//$montod  = $edit->montod->newValue;
			$numeroe  = $edit->numeroe->newValue;
			$tipoe    = $edit->tipoe->newValue;
			$tipor    = $edit->tipor->newValue;
			$comision = $edit->comision->newValue; //aqui
			$concepto = trim($edit->concepto->newValue);
			$benefi   = trim($edit->benefi->newValue);
			$tipo     = $edit->tipo->newValue;
			$rt=$this->_reintegros($fecha,$envia,$recibe,$monto,$numeroe,$tipoe,$tipor,$concepto,$benefi,$tipo,$comision); //aqui

			if($rt){
				$rt=array(
					'status' =>'A',
					'mensaje'=>'Registro guardado',
					'pk'     => $this->bcaj_id
				);
				$this->db->query("TRUNCATE TABLE anexos");
				echo json_encode($rt);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Problemas al guardar el registro',
					'pk'     =>null
				);
				$this->db->query("TRUNCATE TABLE anexos");
			}
			return true;
		}

		$conten['form'] =&  $edit;
		//$conten2['form2'] =&  $edit2;
		$this->load->view('view_bcaj', $conten);
	}


	//******************************************************************
	//guarda reintegro sobrantes
	//
	function _reintegros($fecha,$envia,$recibe,$monto,$numeroe=null,$tipoe,$tipor,$concepto,$benefi,$tipo,$comision){
		$monto=$monto;
		$transac= $this->datasis->fprox_numero('ntransa');
		$negreso= $this->datasis->fprox_numero('negreso');

		$_numeroe= $this->datasis->banprox($envia);


		if (empty($numeroe))
			$numeroe=($_numeroe===false)? str_pad($numeroe, 12, '0', STR_PAD_LEFT): $_numeroe;
		else
			$numeroe = str_pad($numeroe, 12, '0', STR_PAD_LEFT);

		$numeror = $this->datasis->banprox($recibe);
		$numero  = $this->datasis->fprox_numero('nbcaj');
		$usuario = $this->secu->usuario();
		$estampa = date('Y-m-d');
		$hora    = date('H:i:s');
		$tasa = $this->datasis->tasadolar(); //AQUI



		$sp_fecha= str_replace('-','',$fecha);

	 	$error  = 0;

	 	$this->bcajnumero=$numero;
		//CAMBIOS AQUI
	 	$mSQL='SELECT codbanc,numcuent,tbanco,banco,saldo,moneda,gastocom,depto,codprv FROM banc WHERE codbanc IN ('.$this->db->escape($envia).','.$this->db->escape($recibe).')';
		$query = $this->db->query($mSQL);
		$infbanc=array();

		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$infbanc[$row->codbanc]['numcuent']=$row->numcuent;
				$infbanc[$row->codbanc]['tbanco']  =$row->tbanco;
				$infbanc[$row->codbanc]['banco']   =$row->banco;
				$infbanc[$row->codbanc]['saldo']   =$row->saldo;
				$infbanc[$row->codbanc]['codprv']   =$row->codprv;
				$infbanc[$row->codbanc]['moneda']  =$row->moneda;
				$infbanc[$row->codbanc]['gastocom'] =$row->gastocom;
				$infbanc[$row->codbanc]['depto']    =$row->depto;

			}
	 	}

		//actualiza sfpa numero bcaj AQUI
		$mSQL = "UPDATE sfpa JOIN anexos ON sfpa.numero = anexos.numero	SET numero_bcaj = ${numero}	WHERE tipo= 'RD' AND monto < 0";
		$ban=$this->db->query($mSQL);

		$data=array(
			'tipo'    => 'RS',
			'fecha'   => $fecha,
	 		'numero'  => $numero,
			'transac' => $transac,
			'usuario' => $usuario,
			'envia'   => $envia,
			'tipoe'   => $tipoe,
	 		'numeroe' => $numeroe,
			'bancoe'  => $infbanc[$envia]['banco'],
	 		'recibe'  => $recibe,
	 		'tipor'   => $tipor,
			'numeror' => $numeror,
	  		'bancor'  => $infbanc[$recibe]['banco'],
	 		'concepto'=> $concepto,
	  		'concep2' => '',
	  		'benefi'  => $benefi,
	 		'boleta'  => '',
	 		'precinto'=> '',
	  		'comprob' => '',
	  		'totcant' => '',
	  		'status'  => 'C',
	  		'estampa' => $estampa,
	  		'hora'    => $hora,
	  		'deldia'  => $fecha,
	  		'tarjeta' => 0,
	 		'tdebito' => 0,
	 		'cheques' => 0,
	 		'efectivo'=> 0,
	  		'comision'=> 0,
	  		'islr'    => 0,
	  		'monto'   => $monto,
	  		'montod'  => round($monto/$tasa,2) //AQUI


		);

	  	$sql=$this->db->insert_string('bcaj', $data);
	  	$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }else{ $this->bcaj_id=$this->db->insert_id(); }
		$this->datasis->cargaidb( $envia, $fecha, $monto, $numeroe, $transac, $benefi);
  		//Crea el egreso en el banco
  		$this->datasis->actusal($envia,$sp_fecha, (-1)*$monto);

	  	$data=array();
	  	$data['codbanc']  = $envia;
	  	$data['numcuent'] = $infbanc[$envia]['numcuent'];
	  	$data['banco']    = $infbanc[$envia]['banco'];
	  	$data['saldo']    = $infbanc[$envia]['saldo'];
	  	$data['tipo_op']  = $tipoe;
	  	$data['numero']   = $numeroe;
		$data['fecha']    = $fecha;
	  	$data['clipro']   = 'O';
	  	$data['codcp']    = 'REINT';
	  	$data['nombre']   = 'REINTEGRO SOBRANTE A CLIENTE';
	  	$data['monto']    = $monto;
	  	$data['mdivisa']  = '';
		$data['saldod']    = round($infbanc[$envia]['saldo']/$tasa,2);
		$data['montod'] =	 round($monto/$tasa,2);
	  	$data['concepto'] = $concepto;
	 	$data['concep2']  = '';
	  	$data['transac']  = $transac;
	 	$data['usuario']  = $usuario;
	    $data['estampa']  = $estampa;
	  	$data['hora']     = $hora;
	  	$data['benefi']   = $benefi;
	  	$data['comprob']  = '';
		$data['negreso']  = $negreso;
	  	$data['moneda']   = $infbanc[$envia]['moneda'];

	  	$sql=$this->db->insert_string('bmov', $data);
	  	$ban=$this->db->simple_query($sql);
	  	//if($ban==false){ memowrite($sql,'bcaj'); $error++; }else{ $this->bcaj_id=$this->db->insert_id(); }


		//Crea el ingreso la otra caja
		$this->datasis->actusal($recibe,$sp_fecha, $monto);

		$data=array();
		$data['codbanc']  = $recibe;
		$data['numcuent'] = $infbanc[$recibe]['numcuent'];
		$data['banco']    = $infbanc[$recibe]['banco'];
		$data['saldo']    = $infbanc[$recibe]['saldo'];
		$data['tipo_op']  = $tipor;
		$data['numero']   = $numeror;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['bruto']    = 0;
		$data['comision'] = 0;
		$data['impuesto'] = 0;
		$data['codcp']    = 'CAJAS';
		$data['nombre']   = 'REINTEGRO DE BANCO A CLIENTE';
		$data['monto']    = $monto;
		$data['mdivisa']  = 0.00;
		$data['saldod']    = round($infbanc[$envia]['saldo']/$tasa,2);
		$data['montod'] =	 round($monto/$tasa,2);
		$data['concepto'] = $concepto;
		$data['concep2']  = 'REINTEGRO DE SOBRANTE A CLIENTES';
		$data['transac']  = $transac;
		$data['usuario']  = $usuario;
		$data['estampa']  = $estampa;
		$data['hora']     = $hora;
		$data['benefi']   = '-';
		$data['documen']  = '';
		$data['comprob']  = '';
		$data['moneda']   = $infbanc[$recibe]['moneda'];
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);


		if($ban==false){ memowrite($sql,'bcaj'); $error++; }

		//CREA GASTO DE COMISION EN GSER Y GITSER AQUI
		if($comision>0){
			//Crea el gasto(egreso) en el DF
			$this->datasis->actusal($recibe,$sp_fecha, (-1)*$comision);
			$numeroc = $this->datasis->banprox($recibe);
			$numerore = $this->datasis->fprox_numero('ngser');

			$data=array();
			$data['codbanc']  = $recibe;
			$data['numcuent'] = $infbanc[$recibe]['numcuent'];
			$data['banco']    = $infbanc[$recibe]['banco'];
			$data['saldo']    = $infbanc[$recibe]['saldo'];
			$data['tipo_op']  = 'ND';
			$data['numero']   = $numeroc;
			$data['fecha']    = $fecha;
			$data['clipro']   = 'O';
			$data['codcp']    = 'CAJAS';
			$data['comision'] = $comision;
			$data['impuesto'] = 0;
			$data['monto']    = $comision;
			$data['saldod']    = round($infbanc[$recibe]['saldo']/$tasa,2);
			$data['montod'] =	 round($comision/$tasa,2);
			$data['nombre']   = 'COMISION POR REINTEGROS A CLIENTES';
			$data['concepto'] = 'COMISION POR REINTEGROS A CLIENTES';
			$data['concep2']  = '';
			$data['bruto']    = 0;
			$data['documen']  = $numero;
			$data['transac']  = $transac;
			$data['usuario']  = $usuario;
			$data['estampa']  = $estampa;
			$data['comprob']  = '';
			$data['hora']     = $hora;
			$data['moneda']   = $infbanc[$recibe]['moneda'];
			$sql=$this->db->insert_string('bmov', $data);
			$ban=$this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'bcaj'); $error++; }

			$data=array();
				$data['fecha']    = $fecha;
				$data['numero']   = $numerore;
				$data['proveed']  = $infbanc[$envia]['codprv'];
				$data['nombre']   = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$this->db->escape($infbanc[$envia]['codprv']));
				$data['vence']    = $fecha;
				$data['totpre']   = $comision;
				$data['totiva']   = 0;
				$data['totbruto'] = $comision;
				$data['reten']    = 0;
				$data['totneto']  = $comision;
				$data['codb1']    = $envia;
				$data['cheque1']  = $numeroc;
				$data['tipo1']    = '';
				$data['monto1']   = $comision;
				$data['codb2']    = '';
				$data['tipo2']    = '';
				$data['cheque2']  = '';
				$data['comprob2'] = '';
				$data['monto2']   = 0;
				$data['codb3']    = '';
				$data['tipo3']    = '';
				$data['cheque3']  = '';
				$data['comprob3'] = '';
				$data['monto3']   = 0;
				$data['credito']  = 0;
				$data['anticipo'] = 0;
				$data['orden']    = '';
				$data['cdolar']    = $tasa;
				$data['totpred']   = round($comision/$tasa,2);
				$data['totbrutod'] = round($comision/$tasa,2);
				$data['totnetod']  = round($comision/$tasa,2);
				$data['tipo_doc'] = 'RE';
				$data['transac']  = $transac;
				$data['usuario']  = $usuario;
				$data['estampa']  = $estampa;
				$data['hora']     = $hora;
				$sql=$this->db->insert_string('gser', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'bcaj'); $error++; }

				$data=array();
				$data['fecha']    = $fecha;
				$data['numero']   = $numerore;
				$data['proveed']  = $infbanc[$envia]['codprv'];
				$data['codigo']   = $infbanc[$envia]['gastocom'];
				$data['descrip']  = 'COMISION POR TRANSFERENCIA A REINTEGROS '.$infbanc[$envia]['banco'];
				$data['precio']   = $comision;
				$data['iva']      = 0;
				$data['importe']  = $comision;
				$data['unidades'] = 0;
				$data['fraccion'] = 0;
				$data['almacen']  = '';
				$data['departa']  = $infbanc[$envia]['depto'];
				$data['preciod']   = round($comision/$tasa,2);

				$data['imported']  = round($comision/$tasa,2);
				$data['sucursal'] = ' ';

				$data['transac']  = $transac;
				$data['usuario']  = $usuario;
				$data['estampa']  = $estampa;

				$data['hora']     = $hora;
				$sql=$this->db->insert_string('gitser', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'bcaj'); $error++; }

			}

		logusu('bcaj',"Transferencia de caja ${numero} creada");
		return ($error==0) ? true : false;

		//crea el bmov en gser
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'true'
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{value: {"DE":"Deposito","TR":"Transferencia","RM":"Remesas" }, readonly: "readonly" }',
			'formoptions'   => '{ rowpos:"1", colpos: "1" }'
		));

		$grid->addField('formaca');
		$grid->label('Cálculo');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'select'",
			'formoptions'   => '{ label:"Cálculo" }',
			'formoptions'   => '{ rowpos:"1", colpos: "1" }'
		));

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true }',
			'formoptions'   => '{ label:"Fecha" }',
			//'formatoptions' => '{formatter:\'date\'}',
			'formatter'     => "'date'",
		));

		$grid->addField('numero');
		$grid->label('Número');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 70,
			'edittype'      => "'text'",
			'editoptions'   => '{ size:"10", readonly: "readonly" }',
			'formoptions'   => '{ rowpos:"1", colpos: "2" }'

		));

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
			'editoptions' => '{ readonly: "readonly" }'
		));

		$grid->addField('monto');
		$grid->label('Total');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, readonly: "readonly" }',
			'formatter'     => "'number'",
			'formatoptions' => '{ decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:"6", colpos: "2" }'
		));

		$grid->addField('envia');
		$grid->label('Envía');
		$grid->params(array(
			'align'    => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
		));

		$grid->addField('bancoe');
		$grid->label('Banco/Caja Envia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
		));

		$grid->addField('nrlote');
		$grid->label('Lote');
		$grid->params(array(
			'align'    => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));


		$grid->addField('tipoe');
		$grid->label('Tipo');
		$grid->params(array(
			'align'    => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('numeroe');
		$grid->label('Número');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
		));


		$grid->addField('recibe');
		$grid->label('Recibe');
		$grid->params(array(
			'align'    => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('bancor');
		$grid->label('Banco/Caja Recibe');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 140,
			'edittype'      => "'text'",
		));

		$grid->addField('tipor');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
		));

		$grid->addField('numeror');
		$grid->label('Número R.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 100,
			'edittype'      => "'text'",
		));


		$grid->addField('montod');
		$grid->label('Divisa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, readonly: "readonly" }',
			'formatter'     => "'number'",
			'formatoptions' => '{ decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:"6", colpos: "2" }'
		));
		$grid->addField('tarjeta');
		$grid->label('Monto T.C.');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'true',
			'align'         => "'right'",
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, readonly: "readonly" }',
			'formatter'     => "'number'",
			'formatoptions' => '{ decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:"2", colpos: "1" }'
		));

		$grid->addField('tdebito');
		$grid->label('Monto T.D.');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, readonly: "readonly" }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:"2", colpos: "2" }'
		));

		$grid->addField('cheques');
		$grid->label('Monto CH');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10 }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:"3", colpos: "1" }'
		));

		$grid->addField('efectivo');
		$grid->label('Efectivo');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10 }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:"3", colpos: "2" }'
		));

		$grid->addField('comision');
		$grid->label('Comisión');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, readonly: "readonly" }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:"4", colpos: "1" }'
		));

		$grid->addField('islr');
		$grid->label('ISLR');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, readonly: "readonly" }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }',
			'formoptions'   => '{ rowpos:"4", colpos: "2" }'
		));

		$grid->addField('concepto');
		$grid->label('Concepto 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 140,
			'edittype'      => "'text'",
		));

		$grid->addField('concep2');
		$grid->label('Concepto 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 140,
			'edittype'      => "'text'",
		));

		$grid->addField('benefi');
		$grid->label('Beneficiario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 140,
			'edittype'      => "'text'",
		));

		$grid->addField('Boleta');
		$grid->label('boleta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'edittype'      => "'text'",
		));

		$grid->addField('precinto');
		$grid->label('Precinto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'edittype'      => "'text'",
		));

		$grid->addField('comprob');
		$grid->label('Comprobante');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
		));

		$grid->addField('totcant');
		$grid->label('Cantidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10 }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('transac');
		$grid->label('Transación');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'edittype'      => "'text'",
			'formatter'     => 'ltransac'
		));

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
		));

		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'align'         => "'center'",
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
		));

		$grid->addField('deldia');
		$grid->label('Día Cierre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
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
			'editable'      => 'false',
			'width'         => 100,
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
		$grid->setOndblClickRow('');

		$grid->setAfterInsertRow('
				function( rid, aData, rowe){
					if(aData.formaca !== undefined){
						if(aData.formaca == "NETO"){
							$(this).jqGrid( "setCell", rid, "formaca","", {color:"#FFFFFF", background:"#BAD3EC"});
						}
						if(aData.formaca == "BRUTO"){
							$(this).jqGrid( "setCell", rid, "formaca","", {color:"#FFFFFF", background:"#DCA8A8"});
						}
						if(aData.formaca == "SEMI"){
							$(this).jqGrid( "setCell", rid, "formaca","", {color:"#FFFFFF", background:"#E1E1B5"});
						}
					}
				}
			');

		$grid->setOnSelectRow(' function(id){
				if(id){
					var ret = $(gridId1).getRowData(id);
					if(ret.status=="P"){
						$("#cerrardpt").show();
					}else{
						$("#cerrardpt").hide();
					}
					$("#chdevo").hide();

					jQuery(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					jQuery(gridId2).trigger("reloadGrid");

					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){

							$("#ladicional").html(msg);
						}
					});
				}
			},afterInsertRow:
			function( rid, aData, rowe){
				if(aData.status =="P"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#166D05" });
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 500, height:250, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 500, height:250, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) {var res = $.parseJSON(a.responseText);
					$.prompt(res.mensaje,{
						submit: function(e,v,m,f){
							window.open(\''.base_url().'formatos/ver/BCAJ/\'+res.id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
					}
					});
					return [true, a ];}}
					');

		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(30);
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

	############################
	# CONSIG. PAGO ELECTRONICO #
	############################
	function consigpele(){
		$this->rapyd->load('dataform');

		$edit = new DataForm('finanzas/bcaj/consigpele/process');
		$edit->title('Deposito en caja de tarjetas');

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size = 10;
		$edit->fecha->rule = 'chfecha|required';
		$edit->fecha->calendar = false;

		$edit->envia = new dropdownField('Caja','envia');
		$edit->envia->option('','Seleccionar');
		$desca='CONCAT_WS(\'-\',codbanc,banco) AS desca';
		$edit->envia->options( "SELECT TRIM(codbanc) AS codbanc,$desca FROM banc WHERE tbanco='CAJ'");
		$edit->envia->rule   = 'required';
		$edit->envia->style  = 'width:180px';
		$edit->envia->onchange = 'enviarecibe();';

		$edit->recibe = new dropdownField('Banco que recibe','recibe');
		$edit->recibe->option('','Seleccionar');
		$edit->recibe->style = 'width:220px';
		$desca='CONCAT_WS(\'-\',codbanc,banco) AS desca';
		$edit->recibe->options("SELECT TRIM(codbanc) AS codbanc,${desca} FROM banc WHERE tbanco<>'CAJ'");
		$edit->recibe->rule= 'callback_chmismo|required';

		$edit->numeroe = new inputField('Número de envío', 'numeroe');
		$edit->numeroe->in='envia';
		$edit->numeroe->rule='condi_required|callback_chnumeroe';
		$edit->numeroe->size=15;
		$edit->numeroe->append('Solo si el que envía es bancos');

		$edit->numeror = new inputField('Número de Nota de Crédito', 'numeror');
		$edit->numeror->in='recibe';
		//$edit->numeror->rule='callback_chnumeror';
		$edit->numeror->rule='callback_chnumeroepelect';
		$edit->numeror->size=15;
		//$edit->numeror->append('Solo si el que recibe es un banco');

		$edit->concepto = new inputField('Concepto', 'concepto');
		$edit->concepto->rule='trim';
		$edit->concepto->autocomplete=false;

		$edit->benefi = new inputField('Beneficiario','benefi');
		$edit->benefi->size = 41;
		$edit->benefi->maxlength=50;

		$edit->monto = new inputField('Monto Consignado: ', 'monto');
		$edit->monto->css_class='inputnum';
		$edit->monto->rule='trim|numeric|required';
		$edit->monto->maxlength =15;
		$edit->monto->size = 20;
		$edit->monto->group = 'Montos';
		$edit->monto->autocomplete=false;
		$edit->monto->insertValue = '0.00';
		$edit->monto->onkeyup = 'dolares();';

		$edit->montod = new inputField('Monto Consignado : ', 'montod');
		$edit->montod->css_class='inputnum';
		//$edit->montod->rule='trim|numeric|required';
		$edit->montod->rule='trim|numeric';
		$edit->montod->maxlength =15;
		$edit->montod->size = 20;
		$edit->montod->group = 'Montos';
		$edit->montod->autocomplete=false;
		$edit->montod->insertValue = '0.00';
		$edit->montod->style = 'color:green;font-weight:bold;';
		$edit->montod->onkeyup = 'bolivar();';

		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'DE';

		$edit->tipoe = new hiddenField('Tipoe','tipoe');
		$edit->tipoe->insertValue = 'ND';

		$edit->build_form();

		if($edit->on_success()){
			$fecha   = $edit->fecha->newValue;
			$envia   = $edit->envia->newValue;
			$recibe  = $edit->recibe->newValue;
			$monto   = $edit->monto->newValue;
			$montod  = $edit->montod->newValue;
			$numeror = $edit->numeror->newValue;
			$numeroe = $edit->numeroe->newValue;
			$tipoe   = $edit->tipoe->newValue;
			//$moneda  = $edit->moneda->newValue;
			$concepto= trim($edit->concepto->newValue);
			$benefi  = trim($edit->benefi->newValue);
			$tipo    = $edit->tipo->newValue;
			$rt=$this->_consigpele($fecha,$monto,$montod,$envia,$recibe,$numeror,$numeroe,$tipoe,$concepto,$benefi,$tipo);

			if($rt){
				$rt=array(
					'status' =>'A',
					'mensaje'=>'Registro guardado',
					'pk'     => $this->bcaj_id
				);
				echo json_encode($rt);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Problemas al guardar el registro',
					'pk'     =>null
				);
				echo json_encode($rt);
			}
			return true;
		}

		$conten['form'] =&  $edit;
		$this->load->view('view_bcaj', $conten);
	}

	#############################################
	# GUARDADO DE CONSIGNACION PAGO ELECTRONICO #
	#############################################
	function _consigpele($fecha,$monto,$montod,$envia,$recibe,$numeror,$numeroe,$tipoe,$concepto,$benefi,$tipo,$moneda='Bs'){
		$monto=$monto;
		if($monto<=0) return true;
		//$numero = $this->datasis->fprox_numero('nbcaj');
		$transac= $this->datasis->fprox_numero('ntransa');
		$numeroe= $this->datasis->banprox($envia);
		$numeroe = str_pad($numeroe, 12, '0', STR_PAD_LEFT);
		//$numeror = $this->datasis->banprox($recibe);
		$usuario = $this->secu->usuario();
		$estampa = date('Y-m-d');
		$hora    = date('H:i:s');
		$benefi  = trim($this->datasis->traevalor('TITULO1'));
		$numero = $this->datasis->fprox_numero('nbcaj');
		/*
		if(empty($numeror)){
            $numero = $this->datasis->fprox_numero('nbcaj');
		}else{
            $numero = str_pad($numeror, 12, '0', STR_PAD_LEFT);
		}*/

		$sp_fecha= str_replace('-','',$fecha);
		$error  = 0;
		$this->bcajnumero=$numero;

		$mSQL='SELECT codbanc,numcuent,tbanco,banco,saldo,moneda FROM banc WHERE codbanc IN ('.$this->db->escape($envia).','.$this->db->escape($recibe).')';
		$query = $this->db->query($mSQL);
		$infbanc=array();
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$infbanc[$row->codbanc]['numcuent']=$row->numcuent;
				$infbanc[$row->codbanc]['tbanco']  =$row->tbanco;
				$infbanc[$row->codbanc]['banco']   =$row->banco;
				$infbanc[$row->codbanc]['saldo']   =$row->saldo;
				$infbanc[$row->codbanc]['moneda']  =$row->moneda;
			}
		}

		$data=array(
			'tipo'    => 'DE',
			'fecha'   => $fecha,
			'numero'  => $numero,
			'transac' => $transac,
			'usuario' => $usuario,
			'envia'   => $envia,
			'tipoe'   => 'ND',
			'numeroe' => $numeroe,
			'bancoe'  => $infbanc[$envia]['banco'],
			'recibe'  => $recibe,
			'tipor'   => 'NC',
			'numeror' => str_pad($numeror, 12, '0', STR_PAD_LEFT), //$numeror,
			'bancor'  => $infbanc[$recibe]['banco'],
			'concepto'=> 'DEPOSITO DE CAJA '.$envia.' A BANCO '.$recibe,
			'concep2' => 'TRANSFERENCIA DE CLIENTES',
			'benefi'  => $benefi,
			'boleta'  => '',
			'precinto'=> '',
			'comprob' => '',
			'totcant' => '',
			'status'  => 'C',
			'estampa' => $estampa,
			'hora'    => $hora,
			'deldia'  => $fecha,
			'tarjeta' => 0,
			'tdebito' => 0,
			'cheques' => 0,
			'efectivo'=> 0,
			'comision'=> 0,
			'islr'    => 0,
			'monto'   => $monto,
			'montod'  => $montod,
		);

		$sql=$this->db->insert_string('bcaj', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }else{ $this->bcaj_id=$this->db->insert_id(); }

		//Crea el egreso en el banco
		$this->datasis->actusal($envia,$sp_fecha, (-1)*$monto);

		$data=array();
		$data['codbanc']  = $envia;
		$data['numcuent'] = $infbanc[$envia]['numcuent'];
		$data['banco']    = $infbanc[$envia]['banco'];
		$data['saldo']    = $infbanc[$envia]['saldo'];
		$data['tipo_op']  = 'ND';
		//$data['numero']   = $numeroe;
		//$data['numero']   = $numero;
		$data['numero']   = str_pad($numero, 12, '0', STR_PAD_LEFT);
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'CAJAS';
		$data['nombre']   = 'DEPOSITO DESDE CAJA';
		$data['monto']    = $monto;
		$data['montod']  = $montod;
		$data['concepto'] = 'DEPOSITO DE CAJA '.$envia.' A BANCO '.$recibe;
		$data['concep2']  = '';
		$data['transac']  = $transac;
		$data['usuario']  = $usuario;
		$data['estampa']  = $estampa;
		$data['hora']     = $hora;
		$data['benefi']   = '-';
		$data['comprob']  = $numero;
		$data['moneda']   = $infbanc[$recibe]['moneda'];

		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }else{ $this->bcaj_id=$this->db->insert_id(); }

		//Crea el ingreso la otra caja
		$this->datasis->actusal($recibe,$sp_fecha, $monto);

		$data=array();
		$data['codbanc']  = $recibe;
		$data['numcuent'] = $infbanc[$recibe]['numcuent'];
		$data['banco']    = $infbanc[$recibe]['banco'];
		$data['saldo']    = $infbanc[$recibe]['saldo'];
		$data['tipo_op']  = 'NC';
		$data['numero']   = str_pad($numeror, 12, '0', STR_PAD_LEFT);
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['bruto']    = 0;
		$data['comision'] = 0;
		$data['impuesto'] = 0;
		$data['codcp']    = 'CAJAS';
		$data['nombre']   = 'DEPOSITO DESDE CAJA';
		$data['monto']    = $monto;
		$data['montod']  = $montod;
		$data['concepto'] = 'DEPOSITO DE CAJA '.$envia.' A BANCO '.$recibe;
		$data['concep2']  = 'RGTO TRANSFERENCIAS DE CLIENTES';
		$data['transac']  = $transac;
		$data['usuario']  = $usuario;
		$data['estampa']  = $estampa;
		$data['hora']     = $hora;
		$data['benefi']   = '-';
		$data['documen']  = $numero;
		$data['comprob']  = $numero;
		$data['moneda']   = $infbanc[$recibe]['moneda'];
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }
		logusu('bcaj',"Transferencia de caja ${numero} creada");
		return ($error==0) ? true : false;
	}

	function impcheque($id_gser){
		$dbid = $this->db->escape($id_gser);
		$fila = $this->datasis->damerow('SELECT * FROM bcaj AS a WHERE a.id='.$dbid);
		$fila['benefi'] = trim($fila['benefi']);

		$banco = $fila['envia'];
		$tipo  = trim($fila['tipoe']);

		if($banco!='CAJ' && $tipo=='CH'){
			if ( !empty($fila['benefi']) ){
				$this->load->library('cheques');
				$nombre = $fila['benefi'];
				$monto  = $fila['monto'];
				$fecha  = date('Y-m-d');
				$banco  = $banco;
				//echo "( ${nombre}, ${monto},${banco}, ${fecha}, true ) ";
				$this->cheques->genera($nombre,$monto,$banco,$fecha,true);
			} else {
				echo 'Falta nombre del beneficiario';
			}
		}else{
				echo 'Movimiento no fue pagado con Cheque';
		}
	}



	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		//$filters = $this->input->get_post('filters');
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('bcaj');

		$response   = $grid->getData('bcaj', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				//$this->db->insert('caub', $data);
			}
			echo 'No se puede agregar';

		} elseif($oper == 'edit') {
			if ( $data['islr']+$data['comision'] == 0 ){
				$data['monto'] = $data['cheques']+$data['efectivo']+$data['tarjeta']+$data['tdebito']-$data['comision']-$data['islr'];
				unset($data['comision']);
				unset($data['islr']);
				unset($data['numero']);
				unset($data['tarjeta']);
				unset($data['tdebito']);
				unset($data['tipo']);
				$data['monto']=floatval($data['monto']);
				$this->db->where('id', $id);
				$this->db->update('bcaj', $data);


				$row = $this->datasis->damerow("SELECT transac,monto,envia,recibe,fecha FROM bcaj WHERE id=${id}");
				if(!empty($row)){
					$transac = $row['transac'];
					$monto   = floatval($row['monto']);
					$envia   = $row['envia'];
					$recibe  = $row['recibe'];
					$fecha   = $row['fecha'];
				}else{
					echo 'Registro no encontrado';
					return false;
				}

				$this->datasis->actusal($envia,  $fecha,   $monto);
				$this->datasis->actusal($recibe, $fecha,-1*$monto);

				$this->datasis->actusal($envia,  $fecha,-1*$data['monto']);
				$this->datasis->actusal($recibe, $fecha,   $data['monto']);

				$dbtransac = $this->db->escape($transac);
				$mSQL = "UPDATE bmov SET monto=".$data['monto']." WHERE transac=${dbtransac}";
				$this->db->simple_query($mSQL);
				echo 'Registro Modificado';
			} else {
				echo 'No se puede modificar si tiene comision o ISLR';
			}

		} elseif($oper == 'del') {
			echo 'Inhabilitado';
		}
	}


	//******************************************************************
	// Definicion del Grid de las Formas de Pago
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

/*
		$grid->addField('tipo_doc');
		$grid->label('Tipo_doc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));


		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));
*/

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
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

		$grid->addField('banco');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 3 }',
		));

		$grid->addField('num_ref');
		$grid->label('Num.Ref');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));

		$grid->addField('monto');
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

		$grid->addField('vendedor');
		$grid->label('Vendedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 5 }',
		));

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));

		$grid->addField('deposito');
		$grid->label('Deposito');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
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

		$grid->addField('cuentach');
		$grid->label('Cuenta.CH');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 22 }',
		));

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('150');
		$grid->setTitle('Detalle del Deposito');
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');
		$grid->setOndblClickRow('');

		$grid->setOnSelectRow(' function(id){
				if(id){
					var ret = $(gridId2).getRowData(id);
					if(ret.tipo=="CH"){
						$("#chdevo").show();
					}else{
						$("#chdevo").hide();
					}
				}
			}'
		);

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if ($deployed) {
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdatait(){
		$id = intval($this->uri->segment(4));
		if($id == 0){
			$id = intval($this->datasis->dameval("SELECT MAX(id) AS id FROM bcaj"));
		}
		$deposito = $this->db->escape($this->datasis->dameval("SELECT numero FROM bcaj WHERE id=${id}"));
		$grid     = $this->jqdatagrid;
		$mSQL     = "SELECT * FROM sfpa WHERE deposito=${deposito}";

		$response = $grid->getDataSimple($mSQL);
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
				$this->db->insert('sfpa', $data);
				echo "Registro Agregado";

				logusu('SFPA',"Registro ????? INCLUIDO");
			} else
			echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			//unset($data['ubica']);
			$this->db->where('id', $id);
			$this->db->update('sfpa', $data);
			logusu('SFPA',"Registro ????? MODIFICADO");
			echo "Registro Modificado";

		} elseif($oper == 'del') {
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM sfpa WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				//$this->db->simple_query("DELETE FROM sfpa WHERE id=$id ");
				logusu('SFPA',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		}
	}

	//******************************************************************
	// Cierra el Deposito
	//
	function cerrardpt(){
		// Genera el deposito pendiente
		$deposito = $this->input->get_post('fdeposito'); //Nro deposito
		$fecha    = $this->input->get_post('ffecha');
		$tipo     = $this->input->get_post('ftipo');
		$monto    = floatval($this->input->get_post('fmonto'));
		$cheques  = substr(trim($this->input->get_post('fsele')),0,-1);
		$caja     = $codbanc  = $mensaje  = '';
		$ctransito= '00';

		//Inicio validaciones
		$check = 0;
		$id    = intval($this->input->get_post('fid'));
		if($id<=0){
			$check   += 1;
			$mensaje .= 'ID en 0 ';
		}

		$this->load->library('validation');
		if(!$this->validation->chfecha($fecha,'d/m/Y')){
			$check   += 1;
			$mensaje .= 'Fecha invalida';
		}

		if($tipo=='C' && preg_match("/^[1-9][0-9]*( *, *[1-9][0-9]*)*$/",$cheques)==0){
			$check   += 1;
			$mensaje .= 'Lista de cheques invalida ';
		}

		$depoch=true;
		if(empty($deposito)){
			$depoch = false;
			$check += 1;
			$mensaje .= 'Falta: Numero de Deposito ';
		}else{
			$deposito=str_pad($deposito, 12,'0', STR_PAD_LEFT);
		}
		$dbdeposito = $this->db->escape($deposito);

		$reg = $this->datasis->damerow("SELECT codbanc,envia,status,monto,numero FROM bcaj WHERE id=${id}");
		if(empty($reg)){
			$check   += 1;
			$mensaje .= 'Registro no encontrado ';
		}else{
			if($reg['status']<>'P'){
				$check += 1 ;
				$mensaje .= 'Deposito no Pendiente ';
			}

			if(empty($reg['codbanc'])){
				$check += 1;
				$mensaje .= 'No esta definido el banco receptor ';
			}

			if($depoch){
				$dbcodbanc = $this->db->escape($reg['codbanc']);

				$mSQL = "SELECT COUNT(*) AS c FROM bmov WHERE codbanc=${dbcodbanc} AND tipo_op='NC' AND numero=${dbdeposito}";
				$cana = $this->datasis->dameval($mSQL);
				$cana = intval($cana);
				if($cana>0){
					$check += 1;
					$mensaje .= 'Ya existe un deposito con el mismo numero ';
				}
			}
		}

		if(empty($monto)){
			$check += 1;
			$mensaje .= 'Debe colocar el monto ';
		}else{
			if($monto <= 0){
				$check += 1;
				$mensaje .= 'El monto debe ser > 0 ';
			}
		}

		if($check > 0){
			echo '{"status":"E","numero":"'.$id.'","mensaje":"'.$mensaje.'"}';
			return false;
		}
		//Fin validaciones

		$codbanc   = $reg['codbanc'];
		$caja      = $reg['envia'];
		$numbcaj   = $reg['numero'];
		$dbcaja    = $this->db->escape($caja);
		$dbcodbanc = $this->db->escape($codbanc);
		$dbnumbcaj = $this->db->escape($numbcaj);
		$fecha     = preg_replace('/[^0-9]*/','',substr(human_to_dbdate($fecha),0,10));

		$transac = $this->datasis->fprox_numero('ntransa');
		$numeroe = $this->datasis->banprox($ctransito);
		$hora    = date('H:i:s');

		$rt=array('status'=>'G','numero'=>'','mensaje'=>'');
		if($tipo=='C'){
			$mMdepo = $this->datasis->dameval("SELECT SUM(monto) AS m FROM sfpa WHERE id IN (${cheques})");
			$monto  = $this->datasis->dameval("SELECT SUM(monto) AS m FROM sfpa WHERE deposito=${dbnumbcaj}");
			$mMdepo = floatval($mMdepo);
			$monto  = floatval($monto);

			//Busca Proximo Numero
			$i = 0;
			while($i==0){
				$numero = $this->datasis->fprox_numero('nbcaj');
				$cana   = $this->datasis->dameval("SELECT COUNT(*) AS c FROM bcaj WHERE numero='${numero}'");
				$cana   = intval($cana);
				if($cana==0){
					$i = 1;
				}
			}

			//Guarda en BCAJ
			$data = array();
			$data['fecha']      = $fecha;
			$data['numero']     = $numero;
			$data['tipo']       = 'DE';
			$data['tarjeta']    = 0;
			$data['tdebito']    = 0;
			$data['cheques']    = $mMdepo;
			$data['efectivo']   = 0;
			$data['comision']   = 0;
			$data['islr']       = 0;
			$data['monto']      = $mMdepo;
			$data['envia']      = $ctransito;
			$data['bancoe']     = 'DEPOSITO EN TRANSITO';
			$data['tipoe']      = 'ND';
			$data['numeroe']    = $numeroe;
			$data['codbanc']    = $caja;  //de donde vino
			$data['recibe']     = $codbanc;
			$data['bancor']     = $this->datasis->dameval("SELECT banco FROM banc WHERE codbanc=${dbcodbanc}");
			$data['tipor']      = 'DE';
			$data['numeror']    = $deposito;
			$data['concepto']   = "CIERRE DE DEPOSITO DE TRANSITO A BANCO ${codbanc}";
			$data['concep2']    = 'CHEQUES';
			$data['status']     = 'C';  // Pendiente/Cerrado/Anulado
			$data['usuario']    = $this->secu->usuario();
			$data['estampa']    = $fecha;
			$data['hora']       = $hora;
			$data['comprob']    = $numbcaj;
			$data['transac']    = $transac;
			$this->db->insert('bcaj', $data);

			$mSQL = "UPDATE sfpa SET deposito='${numero}', status='C' WHERE id IN (${cheques})";
			$this->db->simple_query($mSQL);

			//GUARDA EN BMOV LA SALIDA DE CAJA
			$data = array();
			$data['codbanc']  = $ctransito;
			$data['numcuent'] = $this->datasis->dameval("SELECT numcuent FROM banc WHERE codbanc='${ctransito}'");
			$data['banco']    = $this->datasis->dameval("SELECT banco    FROM banc WHERE codbanc='${ctransito}'");
			$data['saldo']    = $this->datasis->dameval("SELECT saldo    FROM banc WHERE codbanc='${ctransito}'");
			$data['tipo_op']  = 'ND';
			$data['numero']   = $numeroe;
			$data['fecha']    = $fecha;
			$data['clipro']   = 'O';
			$data['codcp']    = 'CAJAS';
			$data['nombre']   = 'DEPOSITO DESDE CAJA';
			$data['monto']    = $monto; // Saca el monto completo
			$data['concepto'] = "CIERRE DEPOSITO EN TRANSITO BANCO ${codbanc}";
			$data['concep2']  = '';
			$data['benefi']   = '';
			$data['usuario']  = $this->secu->usuario();
			$data['estampa']  = $fecha;
			$data['hora']     = $hora;
			$data['transac']  = $transac;
			$this->db->insert('bmov', $data);
			$this->datasis->actusal($ctransito, $fecha, (-1)*$monto);

			$data = array();
			$data['codbanc']  = $codbanc;
			$data['numcuent'] = $this->datasis->dameval("SELECT numcuent FROM banc WHERE codbanc=${dbcodbanc}");
			$data['banco']    = $this->datasis->dameval("SELECT banco    FROM banc WHERE codbanc=${dbcodbanc}");
			$data['saldo']    = $this->datasis->dameval("SELECT saldo    FROM banc WHERE codbanc=${dbcodbanc}");
			$data['tipo_op']  = 'NC';
			$data['numero']   = $deposito;
			$data['fecha']    = $fecha;
			$data['clipro']   = 'O';
			$data['codcp']    = 'CAJAS';
			$data['nombre']   = 'DEPOSITO DESDE CAJA';
			$data['monto']    = $mMdepo;
			$data['concepto'] = "DEPOSITO CONCILIADO BANCO ${codbanc}";
			$data['concep2']  = '';
			$data['benefi']   = '';
			$data['usuario']  = $this->secu->usuario();
			$data['estampa']  = $fecha;
			$data['hora']     = $hora;
			$data['transac']  = $transac;
			$this->db->insert('bmov', $data);
			$this->datasis->actusal($codbanc, $fecha, $mMdepo);

			//Si los montos son diferentes genera la devolucion
			///devuelve las cheques no depositados
			if($monto>$mMdepo){
				$numero  = $this->datasis->fprox_numero('nbcaj');
				$numeror = $this->datasis->banprox($caja);
				$diff    = $monto-$mMdepo;

				//Guarda en BCAJ
				$data = array();
				$data['fecha']      = $fecha;
				$data['numero']     = $numero;
				$data['tipo']       = 'DE';
				$data['tarjeta']    = 0;
				$data['tdebito']    = 0;
				$data['cheques']    = $diff;
				$data['efectivo']   = 0;
				$data['comision']   = 0;
				$data['islr']       = 0;
				$data['monto']      = $diff;
				$data['envia']      = $ctransito;
				$data['bancoe']     = 'DEPOSITO EN TRANSITO';
				$data['tipoe']      = 'ND';
				$data['numeroe']    = $numeroe;
				$data['codbanc']    = $caja;  //de donde vino
				$data['recibe']     = $caja;
				$data['bancor']     = $this->datasis->dameval("SELECT banco FROM banc WHERE codbanc=${dbcaja}");
				$data['tipor']      = 'DE';
				$data['numeror']    = $numeror;
				$data['concepto']   = "CHEQUES RECHAZADOS DEPOSITO BANCO ${codbanc}";
				$data['concep2']    = 'CHEQUES';
				$data['status']     = 'C';  // Pendiente/Cerrado/Anulado
				$data['usuario']    = $this->secu->usuario();
				$data['comprob']    = $numbcaj;
				$data['estampa']    = $fecha;
				$data['hora']       = $hora;
				$data['transac']    = $transac;
				$this->db->insert('bcaj', $data);

				$data = array();
				$data['codbanc']  = $caja;
				$data['numcuent'] = $this->datasis->dameval("SELECT numcuent FROM banc WHERE codbanc=${dbcodbanc}");
				$data['banco']    = $this->datasis->dameval("SELECT banco    FROM banc WHERE codbanc=${dbcodbanc}");
				$data['saldo']    = $this->datasis->dameval("SELECT saldo    FROM banc WHERE codbanc=${dbcodbanc}");
				$data['tipo_op']  = 'NC';
				$data['numero']   = $numeror;
				$data['fecha']    = $fecha;
				$data['clipro']   = 'O';
				$data['codcp']    = 'CAJAS';
				$data['nombre']   = 'CHEQUES NO DEPOSITADOS';
				$data['monto']    = $diff;
				$data['concepto'] = "CHEQUES RECHAZADOS DEPOSITO (${ctransito} => ${caja})";
				$data['concep2']  = '';
				$data['benefi']   = '';
				$data['usuario']  = $this->secu->usuario();
				$data['estampa']  = $fecha;
				$data['hora']     = $hora;
				$data['transac']  = $transac;
				$this->db->insert('bmov', $data);
				$this->datasis->actusal($caja, $fecha, $diff);

				$mSQL = "UPDATE sfpa SET status='' WHERE status='P' AND deposito=${dbnumbcaj}";
				$this->db->simple_query($mSQL);
			}

			//cierra el deposito incial
			$mSQL = "UPDATE bcaj SET status='C' WHERE numero=${dbnumbcaj}";
			$this->db->query($mSQL);

			logusu('bcaj',"Cierre de Deposito de cheques de caja Nro. ${numero} creada");

			$rt['numero']  = $numero;
			$rt['mensaje'] = "Deposito Cerrado ${numero}";
			echo json_encode($rt);
		}elseif($tipo=='E'){
			$mMdepo  = floatval($reg['monto']);
			$numeror = $this->datasis->banprox($codbanc);

			//Busca Proximo Numero
			$i = 0;
			while($i==0){
				$numero = $this->datasis->fprox_numero('nbcaj');
				if($this->datasis->dameval("SELECT COUNT(*) AS c FROM bcaj WHERE numero='${numero}'") == 0 ){
					$i = 1;
				}
			}

			// GUARDA EN BCAJ
			$data = array();
			$data['fecha']      = $fecha;
			$data['numero']     = $numero;
			$data['tipo']       = 'DE';
			$data['tarjeta']    = 0;
			$data['tdebito']    = 0;
			$data['cheques']    = 0;
			$data['efectivo']   = $mMdepo;
			$data['comision']   = 0;
			$data['islr']       = 0;
			$data['monto']      = $mMdepo;
			$data['envia']      = $ctransito;
			$data['bancoe']     = 'DEPOSITO EN TRANSITO';
			$data['tipoe']      = 'ND';
			$data['numeroe']    = $numeroe;
			$data['codbanc']    = $caja;  //de donde vino
			$data['recibe']     = $codbanc;
			$data['bancor']     = $this->datasis->dameval("SELECT banco FROM banc WHERE codbanc=${dbcodbanc}");
			$data['tipor']      = 'DE';
			$data['numeror']    = $numeror;
			$data['concepto']   = "CIERRE DE DEPOSITO DE TRANSITO A BANCO ${codbanc}";
			$data['concep2']    = 'CHEQUES';
			$data['status']     = 'C';  // Pendiente/Cerrado/Anulado
			$data['usuario']    = $this->secu->usuario();
			$data['estampa']    = $fecha;
			$data['hora']       = $hora;
			$data['comprob']    = $numbcaj;
			$data['transac']    = $transac;
			$this->db->insert('bcaj', $data);

			$mSQL = "UPDATE sfpa SET deposito='${numero}', status='C' WHERE id IN (${cheques})";
			$this->db->simple_query($mSQL);

			//GUARDA EN BMOV LA SALIDA DE CAJA
			$data = array();
			$data['codbanc']  = $ctransito;
			$data['numcuent'] = $this->datasis->dameval("SELECT numcuent FROM banc WHERE codbanc='00'");
			$data['banco']    = $this->datasis->dameval("SELECT banco    FROM banc WHERE codbanc='00'");
			$data['saldo']    = $this->datasis->dameval("SELECT saldo    FROM banc WHERE codbanc='00'");
			$data['tipo_op']  = 'ND';
			$data['numero']   = $numeroe;
			$data['fecha']    = $fecha;
			$data['clipro']   = 'O';
			$data['codcp']    = 'CAJAS';
			$data['nombre']   = 'DEPOSITO DESDE CAJA';
			$data['monto']    = $mMdepo; // Saca el monto completo
			$data['concepto'] = "CIERRE DEPOSITO EN TRANSITO BANCO ${codbanc}";
			$data['concep2']  = '';
			$data['benefi']   = '';
			$data['usuario']  = $this->secu->usuario();
			$data['estampa']  = $fecha;
			$data['hora']     = $hora;
			$data['transac']  = $transac;
			$this->db->insert('bmov', $data);
			$this->datasis->actusal($ctransito, $fecha, (-1)*$mMdepo);

			$data = array();
			$data['codbanc']  = $codbanc;
			$data['numcuent'] = $this->datasis->dameval("SELECT numcuent FROM banc WHERE codbanc=${dbcodbanc}");
			$data['banco']    = $this->datasis->dameval("SELECT banco    FROM banc WHERE codbanc=${dbcodbanc}");
			$data['saldo']    = $this->datasis->dameval("SELECT saldo    FROM banc WHERE codbanc=${dbcodbanc}");
			$data['tipo_op']  = 'NC';
			$data['numero']   = $numeror;
			$data['fecha']    = $fecha;
			$data['clipro']   = 'O';
			$data['codcp']    = 'CAJAS';
			$data['nombre']   = 'DEPOSITO DESDE CAJA';
			$data['monto']    = $mMdepo;
			$data['concepto'] = "DEPOSITO CONCILIADO BANCO ${codbanc}";
			$data['concep2']  = '';
			$data['benefi']   = '';
			$data['usuario']  = $this->secu->usuario();
			$data['estampa']  = $fecha;
			$data['hora']     = $hora;
			$data['transac']  = $transac;
			$this->db->insert('bmov', $data);
			$this->datasis->actusal($codbanc, $fecha, $mMdepo);

			//cierra el deposito incial
			$mSQL = "UPDATE bcaj SET status='C' WHERE numero='${numbcaj}'";
			$this->db->simple_query($mSQL);

			logusu('bcaj',"Cierre de Deposito en Efectivo Nro. ${numero} creada");

			$rt['numero']  = $numero;
			$rt['mensaje'] = "Deposito Cerrado ${numero}";
			echo json_encode($rt);
		}
		return true;
	}

	//******************************************************************
	// Elimina Movimiento En Lote
	//
	function bcajborral(){
		$id   = $this->uri->segment($this->uri->total_segments());
		$dbid = intval($id);

		if($dbid>0){
			//Revisa si tiene lote
			$mSQL = "SELECT nrlote FROM bcaj WHERE id = ${dbid}";
			$lote = $this->datasis->dameval($mSQL);
			if($lote==0 || $lote==''){
				$rt=array('status' => 'B', 'mensaje' => 'Movimiento sin lote.', 'pk' => null);
				echo json_encode($rt);
				return true;
			}else{
				$dblote = $this->db->escape($lote);
				$sql    = $this->db->query("SELECT transac,status,numero,comprob,`status`,tipo,envia,recibe,fecha,monto,id FROM bcaj WHERE nrlote = ${dblote}");
				foreach($sql->result() as $row){
					$transac 	= $row->transac;
					$status		= $row->status;
					$numero		= $row->numero;
					$comprob	= $row->comprob;
					$tipo		= $row->tipo;
					$envia		= $row->envia;
					$recibe		= $row->recibe;
					$fecha		= $row->fecha;
					$monto		= $row->monto;
					$idd		= $row->id;

					$this->_eliminalote($transac,$status,$numero,$comprob,$tipo,$envia,$recibe,$fecha,$monto,$idd,$lote);
				}
				$rt=array('status' =>'A', 'mensaje'=>'Movimiento del lote: '.$lote. 'eliminado','pk' => null, 'lote'=>$lote);
				echo json_encode($rt);
			}
		}else{
			$rt=array('status' => 'B', 'mensaje' => 'Movimiento no encontrado.', 'pk' => null);
			echo json_encode($rt);
			return true;
		}
	}

	//******************************************************************
	// Elimina Movimiento en lote
	//
	function _eliminalote($transac,$status,$numero,$comprob,$tipo,$envia,$recibe,$fecha,$monto,$id,$lote){
		$dbtransac = $this->db->escape($transac);
		$dbtipo    = $this->db->escape($tipo);
		$dbnumero  = $this->db->escape($numero);

		// Evalua si puede eliminarse
		if($recibe=='00'){
			$mSQL = "SELECT COUNT(*) AS cana FROM bcaj WHERE comprob=${dbnumero} AND tipo=${dbtipo} AND envia='00'";
			$cana = $this->datasis->dameval($mSQL);
			$cana = intval($cana);
			if($cana > 0){
				$rnumero = $this->datasis->dameval("SELECT numero FROM bcaj WHERE comprob=${dbnumero} AND tipo=${dbtipo} AND envia='00'");
				$rt=array('status' => 'B','mensaje' => "Movimiento relacionado con el ${tipo} numero ${rnumero}, debe eliminar este primero",'pk' => null);
				echo json_encode($rt);
				return true;
			}
		}

		$mSQL = 'SELECT COUNT(*) AS cana FROM bmov WHERE liable="S" AND concilia>=fecha AND transac='.$dbtransac;
		$cana = $this->datasis->dameval($mSQL);
		$cana = intval($cana);
		if($cana > 0){
			$rt=array('status' => 'B','mensaje' => 'Movimiento ya fue conciliado.','pk' => null);
			echo json_encode($rt);
			return true;
		}

		$cana = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM smov WHERE abonos>0 AND transac='.$dbtransac);
		$cana = intval($cana);
		if($cana>0){
			$rt=array('status' => 'B', 'mensaje' => 'Movimiento tiene efectos abonados.', 'pk' => null);
			echo json_encode($rt);
			return true;
		}
		// Termina la evaluacion

		$cana = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM bmov WHERE transac='.$dbtransac);
		$cana = intval($cana);
		if($cana > 0){
			$mSQL = 'SELECT codbanc, fecha, monto*IF(tipo_op IN (\'CH\',\'ND\'),1,-1) monto FROM bmov WHERE transac='.$dbtransac;
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$this->datasis->actusal($row->codbanc, $row->fecha, $row->monto);
				}
			}
		}

		//Desmarca lote en sfpa
				$mSQL		= "SELECT documen FROM bmov WHERE transac=${dbtransac} AND documen IS NOT NULL";
		$documen	= $this->datasis->dameval($mSQL);
		$dbfactura	= $this->db->escape($documen);
		$mSQL		= "UPDATE sfpa SET nrlote = '0', dpauto = 'N' WHERE num_ref = ${dbfactura}";/*aqui*/
		$this->db->query($mSQL);

		$this->db->query("DELETE FROM bcaj   WHERE transac=${dbtransac}");
		$this->db->query("DELETE FROM bmov   WHERE transac=${dbtransac}");
		$this->db->query("DELETE FROM gser   WHERE transac=${dbtransac}");
		$this->db->query("DELETE FROM smov   WHERE transac=${dbtransac}");
		$this->db->query("DELETE FROM itccli WHERE transac=${dbtransac}");
		$this->db->query("DELETE FROM gitser WHERE transac=${dbtransac}");

		//Elimina de sfpa depositos reintegro aqui
		$this->db->query("UPDATE sfpa SET deposito = NULL WHERE deposito=${dbtransac}");

		//ELIMINA DE SFPA ESTADO Y NUMERO BCAJ aqui

		$this->db->query("UPDATE sfpa SET numero_bcaj = NULL WHERE numero_bcaj=${numero}");

		if($status != 'P'){
			// LIBERA LOS CHEQUES SI ES DEPOSITO
			$this->db->query('UPDATE sfpa SET status=\'P\', deposito=? WHERE deposito=?', array($comprob, $numero));
			// Cambia el estatus del original
			$this->db->query('UPDATE bcaj SET status=\'P\' WHERE numero=?', array($comprob));
		}else{
			$this->db->query('UPDATE sfpa SET status=NULL, deposito=NULL WHERE tipo="CH" AND deposito=?', array($numero));
		}

		logusu('bcaj',"Movimiento de caja ${numero} ELIMINADO, Lote: ${lote}, Transac: ${transac}, Tipo: ${tipo}, Envia: ${envia}, Recibe: ${recibe}, Numero: ${numero}, Fecha: ${fecha}, Estatus: ${status}, Monto: ${monto}");
	}

	//******************************************************************
	// Elimina Movimiento
	//
	function bcajborra(){
		$id   = $this->uri->segment($this->uri->total_segments());
		$dbid = intval($id);
		if($dbid>0){
			$drow = $this->datasis->damerow('SELECT transac,status,numero,comprob,`status`,tipo,envia,recibe,fecha,monto FROM bcaj WHERE id='.$dbid);
			if(empty($drow)){
				$rt=array('status' => 'B', 'mensaje' => 'Movimiento no encontrado.', 'pk' => null);
				echo json_encode($rt);
				return true;
			}

			$status    = $drow['status'];
			$transac   = $drow['transac'];
			$numero    = $drow['numero'];
			$comprob   = $drow['comprob'];
			$tipo      = $drow['tipo'];
			$envia     = $drow['envia'];
			$recibe    = $drow['recibe'];
			$fecha     = $drow['fecha'];
			$monto     = $drow['monto'];
			$dbtransac = $this->db->escape($transac);
			$dbtipo    = $this->db->escape($tipo);
			$dbnumero  = $this->db->escape($numero);

			// Evalua si puede eliminarse
			if($recibe=='00'){
				$mSQL = "SELECT COUNT(*) AS cana FROM bcaj WHERE comprob=${dbnumero} AND tipo=${dbtipo} AND envia='00'";
				$cana = $this->datasis->dameval($mSQL);
				$cana = intval($cana);
				if($cana > 0){
					$rnumero = $this->datasis->dameval("SELECT numero FROM bcaj WHERE comprob=${dbnumero} AND tipo=${dbtipo} AND envia='00'");
					$rt=array('status' => 'B','mensaje' => "Movimiento relacionado con el ${tipo} numero ${rnumero}, debe eliminar este primero",'pk' => null);
					echo json_encode($rt);
					return true;
				}
			}

			$mSQL = 'SELECT COUNT(*) AS cana FROM bmov WHERE liable="S" AND concilia>=fecha AND transac='.$dbtransac;
			$cana = $this->datasis->dameval($mSQL);
			$cana = intval($cana);
			if($cana > 0){
				$rt=array('status' => 'B','mensaje' => 'Movimiento ya fue conciliado.','pk' => null);
				echo json_encode($rt);
				return true;
			}

			$cana = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM smov WHERE abonos>0 AND transac='.$dbtransac);
			$cana = intval($cana);
			if($cana>0){
				$rt=array('status' => 'B', 'mensaje' => 'Movimiento tiene efectos abonados.', 'pk' => null);
				echo json_encode($rt);
				return true;
			}
			// Termina la evaluacion

			$cana = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM bmov WHERE transac='.$dbtransac);
			$cana = intval($cana);
			if($cana > 0){
				$mSQL = 'SELECT codbanc, fecha, monto*IF(tipo_op IN (\'CH\',\'ND\'),1,-1) monto FROM bmov WHERE transac='.$dbtransac;
				$query = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					foreach($query->result() as $row){
						$this->datasis->actusal($row->codbanc, $row->fecha, $row->monto);
					}
				}
			}

			//Desmarca lote en sfpa
			$mSQL		= "SELECT documen FROM bmov WHERE transac=${dbtransac} AND documen IS NOT NULL";
			$documen	= $this->datasis->dameval($mSQL);
			$dbfactura	= $this->db->escape($documen);
			$mSQL		= "UPDATE sfpa SET nrlote = '0', dpauto = 'N' WHERE numero = ${dbfactura}";
			$this->db->query($mSQL);

			$this->db->query("DELETE FROM bcaj   WHERE transac=${dbtransac}");
			$this->db->query("DELETE FROM bmov   WHERE transac=${dbtransac}");
			$this->db->query("DELETE FROM gser   WHERE transac=${dbtransac}");
			$this->db->query("DELETE FROM otin   WHERE transac=${dbtransac}");
			$this->db->query("DELETE FROM itotin   WHERE transac=${dbtransac}");
			$this->db->query("DELETE FROM smov   WHERE transac=${dbtransac}");
			$this->db->query("DELETE FROM itccli WHERE transac=${dbtransac}");
			$this->db->query("DELETE FROM gitser WHERE transac=${dbtransac}");

			//Elimina de sfpa depositos reintegro aqui
			$this->db->query("UPDATE sfpa SET deposito = NULL WHERE deposito=${dbtransac}");

			//ELIMINA DE SFPA ESTADO Y NUMERO BCAJ aqui

			$this->db->query("UPDATE sfpa SET numero_bcaj = NULL WHERE numero_bcaj=${numero}");

			if($status != 'P'){
				// LIBERA LOS CHEQUES SI ES DEPOSITO
				$this->db->query('UPDATE sfpa SET status=\'P\', deposito=? WHERE deposito=?', array($comprob, $numero));
				// Cambia el estatus del original
				$this->db->query('UPDATE bcaj SET status=\'P\' WHERE numero=?', array($comprob));
			}else{
				$this->db->query('UPDATE sfpa SET status=NULL, deposito=NULL WHERE tipo="CH" AND deposito=?', array($numero));
			}

			logusu('bcaj',"Movimiento de caja ${numero} ELIMINADO, Transac: ${transac}, Tipo: ${tipo}, Envia: ${envia}, Recibe: ${recibe}, Numero: ${numero}, Fecha: ${fecha}, Estatus: ${status}, Monto: ${monto}");

			$rt=array('status' =>'A', 'mensaje'=>'Movimiento eliminado','pk' => null);

			echo json_encode($rt);
		}
	}

	//******************************************************************
	// Elimina Movimiento
	//
	function bcajdevo(){
		$id = $this->uri->segment($this->uri->total_segments());

		$transac = $this->datasis->dameval("SELECT transac FROM sfpa WHERE id=$id");
		$status  = $this->datasis->dameval("SELECT status  FROM sfpa WHERE id=$id");
		$numero  = $this->datasis->dameval("SELECT numero  FROM sfpa WHERE id=$id");
/*
		if ( $this->datasis->dameval("SELECT COUNT(*) FROM bmov WHERE transac='$transac' ") > 0 ){
			$mSQL = "SELECT codbanc, fecha, monto*if(tipo_op IN ('CH','ND'),1,-1) monto FROM bmov WHERE transac='$transac'";
			$query = $this->db->query($mSQL);
			if ( $query->num_rows() > 0 ) {
				foreach( $query->result() as $row ) {
					$this->datasis->actusal($row->codbanc, $row->fecha, $row->monto);
				}
			}
		}

		$this->db->simple_query("DELETE FROM bcaj   WHERE transac=?", array($transac));
		$this->db->simple_query("DELETE FROM bmov   WHERE transac=?", array($transac));
		$this->db->simple_query("DELETE FROM gser   WHERE transac=?", array($transac));
		$this->db->simple_query("DELETE FROM smov   WHERE transac=?", array($transac));
		$this->db->simple_query("DELETE FROM itccli WHERE transac=?", array($transac));
		$this->db->simple_query("DELETE FROM gitser WHERE transac=?", array($transac));

		// LIBERA LOS CHEQUES SI ES DE
		$this->db->simple_query("UPDATE sfpa SET status='' AND deposito='' WHERE deposito=?", array($numero));
		logusu('bcaj',"MOVIMIENTO DE CAJA $numero ELIMINADO");
*/
		echo "Cheque Devuelto ";
	}

	function formato($numero){
		$formato=$this->_formato($numero);
		$url='formatos/ver/'.$formato.'/'.$numero;
		redirect($url);
	}


	function agregar(){
		$data['content'] = '<table align="center">';
/*
		$data['content'].= '<tr><td><img src="'.base_url().'images/dinero.jpg'.'" height="100px"></td><td bgcolor="#ddeedd">';
		$data['content'].= '<p>'.anchor('finanzas/bcaj/depositoefe'  ,'Deposito de efectivo: ');
		$data['content'].= 'Esta opción se utiliza para depositar lo recaudado en efectivo desde
		                    las cajas para los bancos, debe tener a mano el número del deposito.</p>';

		$data['content'].= '</td></tr><tr><td><img src="'.base_url().'images/tarjetas.jpg'.'" height="100px"></td><td>';
		$data['content'].= '<p>'.anchor('finanzas/bcaj/depositotar'  ,'Deposito de tarjetas: ');
		$data['content'].= 'Para registrar lo recaudado mediante tarjetas electrónicas (Crédito, Debito, Cesta Ticket)
		                    según los valores impresos en los cierres diarios de los puntos de venta electrónicos.</p>';

		$data['content'].= '</td></tr><tr><td><img src="'.base_url().'images/transfer.jpg'.'" height="100px" ></td><td bgcolor="#ddeedd">';
		$data['content'].= '<p>'.anchor('finanzas/bcaj/transferencia','Transferencias: ');
		$data['content'].= 'Puede hacer transferencias entre cajas o entre cuentas bancarias, las que correspondan a
		                    cuentas bancarias pueden realizarce mediante cheque-deposito (manual) o NC-ND por transferencia
		                    electrónica, en cualquier caso debe tener los números de documentos correspondientes.</p>';
*/

		$data['content'].= '</td></tr><tr><td><img src="'.base_url().'images/caja_activa.gif'.'" height="100px" ></td><td>';
		$data['content'].= '<p>'.anchor('finanzas/bcaj/autotranfer','Transferencia de Cierre de Caja: ');
		$data['content'].= 'Si por política de la empresa se quiere descargar la caja de recaudación todos los días, esta
		                    opción facilita el proceso ya que puede hacer varias transferencias en una sola operación, por lo
		                    que se recomienda hacerla despues de cerrar todas la cajas.</p>';

		$data['content'].= '</td></tr><tr><td><img src="'.base_url().'images/blindado.gif'.'" height="60px" ></td><td bgcolor="#ddeedd">';
		$data['content'].= '<p>'.anchor('finanzas/bcaj/remesa','Remesas: ');
		$data['content'].= 'Cuando se entrega la relación de cesta tickets a la empresa de valores de parte del Banco.</p>';

		$data['content'].= '</td></tr><tr><td colspan=2 align="center">'.anchor('finanzas/bcaj/index'        ,'Regresar').br();
		$data['content'].= '</td></tr></table>'.br();

		$data['title']   = heading('Selecciona la operación que desea realizar');
		$data['head']    = $this->rapyd->get_head();  //.phpscript('nformat.js');
		$this->load->view('view_ventanas', $data);
	}

	function remesa(){
		$this->rapyd->load('dataform');

		$edit = new DataForm('finanzas/bcaj/depositoefe/process');
		$edit->title('Remesa de Valores');

		$edit->numero = new inputField2('Número', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode='autohide';
		$edit->numero->maxlength=8;
		$edit->numero->readonly=TRUE;

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size = 10;
		$edit->fecha->rule = 'chfecha|required';

		$edit->envia = new dropdownField('Caja','envia');
		$edit->envia->option('','Seleccionar');
		$desca='CONCAT_WS(\'-\',codbanc,banco) AS desca';
		$edit->envia->options( "SELECT TRIM(codbanc) AS codbanc,$desca FROM banc WHERE tbanco='CAJ'");
		$edit->envia->rule   = 'required';
		$edit->envia->style  = 'width:180px';

		$edit->boleta = new inputField('Nro de Boleta', 'boleta');
		$edit->boleta->rule='required';
		$edit->boleta->size=20;

		$edit->precinto = new inputField('Nro de Precinto', 'precinto');
		$edit->precinto->rule='required';
		$edit->precinto->size=20;

		$edit->comprob = new inputField('Comp. de Servicio', 'comprob');
		$edit->comprob->rule='required';
		$edit->comprob->size=20;

		$script='
			function totaliza(){
				if($("#efectivo").val().length>0) efectivo=parseFloat($("#efectivo").val()); else efectivo=0;
				if($("#cheques").val().length>0)  cheques =parseFloat($("#cheques").val());  else cheques =0;
				monto   =efectivo+cheques;
				$("#monto").val(roundNumber(monto,2));
			}';

		$script='';

		$edit->monto = new inputField('Monto Bruto: ', 'monto');
		$edit->monto->css_class='inputnum';
		$edit->monto->rule='trim|numeric';
		$edit->monto->maxlength =15;
		$edit->monto->size = 20;
		$edit->monto->group = 'Montos';
		$edit->monto->autocomplete=false;

		$back_url = site_url('finanzas/bcaj/agregar');
		$edit->button('btn_undo', 'Regresar', "javascript:window.location='${back_url}'", 'TR');

		$edit->submit('btnsubmit','Guardar');
		$edit->build_form();

		//  Guarda el efecto
		if ($edit->on_success()){
			$fecha   = $edit->fecha->newValue;
			$envia   = $edit->envia->newValue;
			$recibe  = $edit->recibe->newValue;
			$numeror = $edit->numeror->newValue;
			$efectivo= $edit->efectivo->newValue;
			$cheque  = $edit->cheques->newValue;

			$rt=$this->_transferendepefe($fecha,$efectivo,$cheque,$envia,$recibe,$numeror);
			if($rt){
				redirect('finanzas/bcaj/listo/n/'.$this->bcajnumero);
			}else{
				redirect('finanzas/bcaj/listo/s');
			}
		}

		$data['content'] = $edit->output;
		$data['title']   = heading('Deposito');
		$data['head']    = $this->rapyd->get_head().phpscript('nformat.js');
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	//  Transferencia
	function transferencia(){
		$this->db->query('TRUNCATE TABLE anexos');
		$this->rapyd->load('dataform');

		$edit = new DataForm('finanzas/bcaj/transferencia/process');
		$edit->title='Deposito en caja';
		$link  = site_url('finanzas/bcaj/get_trrecibe');
		$script='
		$(function(){
			$(".inputnum").numeric(".");
			$("#envia").change(function (){
				concepto();
			});
			$("#recibe").change(function (){
				concepto();
			});
		});

		function concepto(){
			var envia  = $("#envia").val();
			var recibe = $("#recibe").val();



			const checkbox = document.getElementById("miCheckbox");

			if (checkbox.checked) {
				var cadena="RETIRO EFECTIVO DESDE <#envia#> HASTA <#recibe#>";
			}else{
				var cadena="TRANSFERENCIA DESDE <#envia#> HASTA <#recibe#>";
			}
			if(envia!="" && recibe!=""){
				$("#concepto").val(cadena.replace("<#envia#>", envia).replace("<#recibe#>", recibe));
			}
		}

		function get_trrecibe(){
			var venvi = $("#envia").val();
			var vreci = $("#recibe").val();
			if(venvi.length>0){
				$.post("'.$link.'",{ envia: $("#envia").val()}, function(data){
					$("#recibe").html(data);
					if(vreci.length>0){
						$("#recibe").val(vreci);
					}
				});
			}
		}';
		$edit->script($script);

		$edit->back_url = site_url('finanzas/bcaj/index');

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'chfecha|required';
		$edit->fecha->calendar = false;
		$edit->fecha->size=12;

		$edit->envia = new dropdownField('Banco/Caja que Envia','envia');
		$edit->envia->option('','Seleccionar');

		$edit->numeroe = new inputField('Número de envío', 'numeroe');
		$edit->numeroe->in='envia';
		$edit->numeroe->rule='condi_required|callback_chnumeroe';
		$edit->numeroe->size=15;
		//$edit->numeroe->append('Solo si el que envía es bancos');

		$env=$this->input->post('envia');
		$edit->recibe = new dropdownField('Banco/Caja que recibe','recibe');
		$edit->recibe->option('','Seleccionar');
		if($env!==false){
			$tipo  = $this->_traetipo($env);
			$ww    = ($tipo=='CAJ') ? 'AND tbanco="CAJ"' : '';
			$desca = 'CONCAT_WS(\'-\',TRIM(codbanc),TRIM(banco)) AS desca';
			//$edit->recibe->options("SELECT TRIM(codbanc) AS c,${desca} FROM banc WHERE  codbanc<>".$this->db->escape($env)." ${ww} ORDER BY banco");
			$edit->recibe->options("SELECT TRIM(codbanc) AS c,${desca} FROM banc WHERE codbanc<>".$this->db->escape($env)." ${ww} ORDER BY banco");
		}

		$edit->numeror = new inputField('Número de recepción', 'numeror');
		$edit->numeror->in='recibe';
		$edit->numeror->rule='condi_required|callback_chnumeror';
		$edit->numeror->size=15;
		//$edit->numeror->append('Solo si el que recibe es un banco');

		$desca='CONCAT_WS(\'-\',TRIM(codbanc),TRIM(banco)) AS desca';
		//$edit->envia->options("SELECT TRIM(codbanc) AS c,${desca} FROM banc  WHERE moneda='VES' ORDER BY banco" );
		$edit->envia->options("SELECT TRIM(codbanc) AS c,${desca} FROM banc ORDER BY banco");
		$edit->envia->onchange = 'get_trrecibe();';
		$edit->envia->rule     = 'required';
		$edit->envia->onchange = 'tipoenvia2();';

		$desca='CONCAT_WS(\'-\',TRIM(codbanc),TRIM(banco)) AS desca';
		$edit->recibe->options("SELECT TRIM(codbanc) AS c,${desca} FROM banc ORDER BY banco");
		$edit->recibe->onchange = 'get_trrecibe();';
		$edit->recibe->rule     = 'required';

		$edit->tipoe = new dropdownField('Tipo de Documento','tipoe');
		$edit->tipoe->option('ND','Nota de debito');
		$edit->tipoe->option('CH','Cheque');
		$edit->tipoe->rule='condi_required|callback_chtipoe';
		$edit->tipoe->style  = 'width:120px';
		$edit->tipoe->onchange = 'tipoenvia();';

		$edit->tipor = new dropdownField('Documento Recibido','tipor');
		$edit->tipor->option('NC','Nota de Credito');
		$edit->tipor->rule='condi_required|callback_chtipoe';
		$edit->tipor->style  = 'width:120px';

		$edit->moneda = new hiddenField('Moneda','moneda');
		$edit->moneda->options('SELECT moneda,descrip FROM mone ORDER BY descrip');
		$edit->moneda->style  = 'width:180px';

		$edit->monto = new inputField('Monto', 'monto');
		$edit->monto->css_class='inputnum';
		$edit->monto->rule='trim|numeric|required';
		$edit->monto->maxlength =15;
		$edit->monto->size = 12;
		$edit->monto->autocomplete=false;
		$edit->monto->onkeyup = 'montocambia();';

		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'TF';

		$edit->concepto = new inputField('Concepto', 'concepto');
		$edit->concepto->rule='trim';
		$edit->concepto->style  = 'width:220px';
		$edit->concepto->autocomplete=false;

		$edit->benefi = new inputField('Beneficiario','benefi');
		$edit->benefi->size = 41;
		$edit->benefi->maxlength=50;

		$edit->envia->rule   = 'required';
		$edit->envia->style  = 'width:220px';
		$edit->recibe->style = 'width:220px';

		$edit->build_form();

		if($edit->on_success()){
			$fecha   = $edit->fecha->newValue;
			$monto   = $edit->monto->newValue;
			$envia   = $edit->envia->newValue;
			$recibe  = $edit->recibe->newValue;
			$numeror = $edit->numeror->newValue;
			$numeroe = $edit->numeroe->newValue;
			$tipoe   = $edit->tipoe->newValue;
			$moneda  = $edit->moneda->newValue;
			$concepto= trim($edit->concepto->newValue);
			$benefi  = trim($edit->benefi->newValue);
			$tipor   = $edit->tipor->newValue;
			$rt=$this->_transferencaj($fecha,$monto,$envia,$recibe,false,$numeror,$numeroe,$tipoe,$moneda,$concepto,$benefi,$tipor,$numeror);

			if($rt){
				$rt=array(
					'status' =>'A',
					'mensaje'=>'Registro guardado',
					'pk'     => $this->bcaj_id
				);
				echo json_encode($rt);


			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Problemas al guardar el registro',
					'pk'     =>null
				);
				echo json_encode($rt);
			}
			return true;
		}

		$conten['form'] =&  $edit;
		$this->load->view('view_bcaj', $conten);
	}

	function chmismo($recibe){
		$envia = $this->input->post('envia');
		if($envia!=$recibe){
			return true;
		}else{
			$this->validation->set_message('chmismo', 'El que envia no puede ser igual que el que recibe');
			return false;
		}
	}

	#############################
	# CONSIG. DEPOSITO BANCARIO #
	#############################
	function depositoefe(){
		$this->rapyd->load('dataform');

		$edit = new DataForm('finanzas/bcaj/depositoefe/process');
		$edit->title('Deposito en caja de tarjetas');

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size = 10;
		$edit->fecha->rule = 'chfecha|required';
		$edit->fecha->calendar = false;

		$edit->envia = new dropdownField('Caja','envia');
		$edit->envia->option('','Seleccionar');
		$desca='CONCAT_WS(\'-\',codbanc,banco) AS desca';
		$edit->envia->options( "SELECT TRIM(codbanc) AS codbanc,$desca FROM banc WHERE tbanco='CAJ'");
		$edit->envia->rule   = 'required';
		$edit->envia->style  = 'width:180px';
		$edit->envia->onchange = 'enviarecibe();';


		$edit->recibe = new dropdownField('Banco que recibe','recibe');
		$edit->recibe->option('','Seleccionar');
		$edit->recibe->style = 'width:220px';
		$desca='CONCAT_WS(\'-\',codbanc,banco) AS desca';
		$edit->recibe->options("SELECT TRIM(codbanc) AS codbanc,${desca} FROM banc WHERE tbanco<>'CAJ'");
		$edit->recibe->rule= 'callback_chmismo|required';
		//$edit->recibe->onchange = 'tipoopera();';
		//$edit->recibe->onfocus = 'comisiontc();';

		$edit->numeror = new inputField('Número de Depósito', 'numeror');
		$edit->numeror->rule='callback_chnumdepefe';
		$edit->numeror->size=20;
		$edit->numeror->maxlength =12;
		//$edit->numeror->onkeyup = 'validarepetido();';

		$edit->efectivo = new inputField('Efectivo: ', 'efectivo');
		$edit->efectivo->css_class='inputnum';
		$edit->efectivo->rule='trim|numeric';
		$edit->efectivo->maxlength =15;
		$edit->efectivo->size = 20;
		$edit->efectivo->group = 'Montos';
		$edit->efectivo->autocomplete=false;
		$edit->efectivo->onkeyup = 'totamonto();';
		$edit->efectivo->insertValue = '0.00';

		$edit->cheques = new inputField('Cheques: ', 'cheques');
		$edit->cheques->css_class='inputnum';
		$edit->cheques->rule='trim|numeric';
		$edit->cheques->maxlength =15;
		$edit->cheques->size = 20;
		$edit->cheques->group = 'Montos';
		$edit->cheques->autocomplete=false;
		$edit->cheques->onkeyup = 'totamonto();';
		$edit->cheques->insertValue = '0.00';


		$edit->efectivod = new inputField('Efectivo: ', 'efectivod');
		$edit->efectivod->css_class='inputnum';
		$edit->efectivod->rule='trim|numeric';
		$edit->efectivod->maxlength =15;
		$edit->efectivod->size = 20;
		//$edit->efectivod->group = 'Montos';
		$edit->efectivod->autocomplete=false;
		$edit->efectivod->onkeyup = 'totamonto();';
		$edit->efectivod->insertValue = '0.00';

		$edit->chequesd = new inputField('Cheques: ', 'chequesd');
		$edit->chequesd->css_class='inputnum';
		$edit->chequesd->rule='trim|numeric';
		$edit->chequesd->maxlength =15;
		$edit->chequesd->size = 20;
		//$edit->chequesd->group = 'Montos';
		$edit->chequesd->autocomplete=false;
		$edit->chequesd->onkeyup = 'totamonto();';
		$edit->chequesd->insertValue = '0.00';

		$edit->total = new hiddenField('Total: ', 'total');
		$edit->total->css_class ='inputnum';
		$edit->total->readonly  =true;
		$edit->total->size      = 22;
		$edit->total->insertValue = '0.00';

		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'RR';

		$edit->build_form();


		//Guarda el efecto
		if($edit->on_success()){
			$fecha   = $edit->fecha->newValue;
			$envia   = $edit->envia->newValue;
			$recibe  = $edit->recibe->newValue;
			$numeror = $edit->numeror->newValue;
			$efectivo= $edit->efectivo->newValue;
			$cheque  = $edit->cheques->newValue;
			$efectivod = $edit->efectivod->newValue;
			$chequesd = $edit->chequesd->newValue;

			if($efectivo+$cheque>0){
				$rt=$this->_transferendepefe($fecha,$efectivo,$cheque,$efectivod,$chequesd,$envia,$recibe,$numeror);

			}else{
				$rt=false;
			}

			if($rt){

				$rt=array(
					'status' =>'A',
					'mensaje'=>'Registro guardado',
					'pk'     => $this->bcaj_id
				);
				echo json_encode($rt);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Problemas al guardar el registro',
					'pk'     =>null
				);
				echo json_encode($rt);
			}
			return true;
		}

		$conten['form'] =&  $edit;
		$this->load->view('view_bcaj', $conten);
	}

	//******************************************************************
	//Valida que el numero no este repetido en bcaj
	//
	function validarepetido(){
		$data  = array();
		$numero = $this->db->escape($this->input->post('numero'));
		$recibe = $this->db->escape($this->input->post('recibe'));
		$mSQL = 'SELECT COUNT(*) FROM bcaj WHERE numeror='.$numero.' AND recibe='.$recibe;
		$query = $this->datasis->dameval($mSQL);
		if($query>0)$data['existe']='S';
		if($query==0)$data['existe']='N';
		echo json_encode($data);
	}

	function chnumeroepelect($val){
		$dbcodban = $this->db->escape($this->input->post('recibe'));
		$pnumche  = str_replace('\'','',$val);
		$pnumche  = str_replace('"','',$pnumche);
		$pnumche  = str_replace('`','',$pnumche);
		$pnumche  = preg_quote($pnumche);
		$dbnumche = preg_replace('/^0+/', '',trim($pnumche));

		$mSQL = "SELECT COUNT(*) AS cana FROM bmov WHERE tipo_op='NC' AND numero REGEXP '^0*${dbnumche} *$' AND codbanc=${dbcodban}";
		$cana = $this->datasis->dameval($mSQL);
		$cana = intval($cana);

		if($cana>0){
			$this->validation->set_message('chnumeroepelect', 'Ya existe un pago electronico con los mismos datos ');
			return false;
		}
	}

	function chnumdepefe($val){
		$dbcodban = $this->db->escape($this->input->post('recibe'));
		$pnumche  = str_replace('\'','',$val);
		$pnumche  = str_replace('"','',$pnumche);
		$pnumche  = str_replace('`','',$pnumche);
		$pnumche  = preg_quote($pnumche);
		$dbnumche = preg_replace('/^0+/', '',trim($pnumche));

		$mSQL = "SELECT COUNT(*) AS cana FROM bmov WHERE tipo_op='DE' AND numero REGEXP '^0*${dbnumche} *$' AND codbanc=${dbcodban}";
		$cana = $this->datasis->dameval($mSQL);
		$cana = intval($cana);

		if($cana>0){
			$this->validation->set_message('chnumdepefe', 'Ya existe un pago registrado con los mismos datos ');
			return false;
		}
	}

	//******************************************************************
	//  Lista de Cheques
	//
	function chequelist(){
		$recibe=$this->input->post('recibe');
		if(!empty($recibe)){
			$dbrecibe=$this->db->escape($recibe);

			$this->db->select(array('a.id','a.tipo_doc','a.numero','a.monto','a.tipo','b.nomb_banc','c.nombre'));
			$this->db->from('sfpa AS a');
			$this->db->join('tban AS b','a.banco=cod_banc');
			$this->db->join('scli AS c','a.cod_cli=c.cliente');
			$this->db->join('banc AS d',"a.banco=d.tbanco AND d.codbanc=${dbrecibe}",'left');
			$this->db->where('a.tipo','CH');
			$this->db->where('status IS NULL');
			$this->db->order_by('d.codbanc IS NULL');
			$this->db->order_by('a.banco');
			$query = $this->db->get();
			//echo $this->db->last_query();

			echo '<table>';
			foreach ($query->result() as $row){
				echo '<tr>';
				echo '<td>'.form_checkbox('CC['.$row->id.']', 'accept').'</td>';
				echo '<td>'.$row->tipo_doc.$row->numero.'</td>';
				echo "<td>$row->nombre</td>";
				echo "<td>$row->nomb_banc</td>";
				echo '<td align=\'right\'>'.nformat($row->monto).'</td>';
				echo '</tr>';
			}
			echo '</table>';
		}else{
			echo 'Debe seleccionar un receptor.';
		}
	}

	function chbmovrep($numref){
		$tipo = $this->input->post('tipor');
		$codban = $this->input->post('recibe');
		$numero = str_pad(trim($numref), 12,'0', STR_PAD_LEFT);
		$numero = substr($numero,0,12);

		$dbnumero = $this->db->escape($numero);
		$dbcodban = $this->db->escape($codban);

		$mSQL = "SELECT COUNT(*) AS cana FROM bmov WHERE tipo_op='NC' AND numero=${dbnumero} AND codbanc=${dbcodban}";
		$cana = intval($this->datasis->dameval($mSQL));
		if($cana>0){
			$this->validation->set_message('chbmovrep', 'Ya existe un movimiento en banco con las mismas caracteristicas dadas previamente registrado.');
			return false;
		}else{
			return true;
		}
	}

	//******************************************************************
	// DEPOSITO AUTOMATICO
	function depositoauto(){
		$this->rapyd->load('dataform');

		$edit = new DataForm('finanzas/bcaj/depositoauto/process');
		$edit->title('Deposito Automatico');

		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'AU';

		$edit->build_form();

		if($edit->on_success()){
			$tipo    	= $edit->tipoo->newValue;
			//$rt=$this->_transferauto();

			if($rt){
				$rt=array(
					'status' =>'A',
					'mensaje'=>'Registro guardado',
					'pk'     => $this->bcaj_id
				);
				echo json_encode($rt);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Problemas al guardar el registro',
					'pk'     =>null
				);
				echo json_encode($rt);
			}
			return true;
		}

		$conten['form'] =&  $edit;
		$this->load->view('view_bcaj', $conten);
	}
	//******************************************************************
	// DEPOSITO CAMBIO 
	function depositocambio(){
		$this->rapyd->load('dataform');

		$edit = new DataForm('finanzas/bcaj/depositocambio/process');
		$edit->title('Deposito Cambio');

		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'CA';

		$edit->back_url = site_url('finanzas/bcaj/index');

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'chfecha|required';
		$edit->fecha->calendar = false;
		$edit->fecha->size=12;
		$edit->fecha->style = 'width:80%;';
		$edit->fecha->onchange = 'fechadocu();';

		$edit->opera = new dropdownField('Tipo','opera');
		$edit->opera->option('CM','COMPRA');
		$edit->opera->option('VT','VENTA');
		$edit->opera->style = 'width:100%;';
		$edit->opera->onchange = 'cambiamone();';

		$edit->moneda = new dropdownField('Moneda','moneda');
		$edit->moneda->options("SELECT moneda, descrip
		FROM mone
		WHERE activo='S'
		ORDER BY CASE WHEN moneda = 'USD' THEN 0 ELSE 1 END, moneda DESC;");
		$edit->moneda->style  = 'width:80px';
		$edit->moneda->onchange = 'tipoopera3();';

		$edit->monedae = new dropdownField('Moneda','monedae');
		$edit->monedae->options("SELECT moneda, descrip
		FROM mone
		WHERE activo='S'
		ORDER BY CASE WHEN moneda ='VES' THEN 0 ELSE 1 END, moneda DESC;");
		$edit->monedae->style  = 'width:80px';
		$edit->monedae->onchange = 'tipoopera1();';

		$edit->recibe = new dropdownField('Banco o Caja','recibe');
		 $edit->recibe->option('','Seleccionar');

		$edit->recibe->style = 'background:#F2F2F2';
		$desca='CONCAT_WS(\'-\',codbanc,banco) AS desca';
		$edit->recibe->options("SELECT TRIM(a.codbanc) AS codbanc,CONCAT_WS('-',codbanc,banco) AS desca FROM banc AS a WHERE a.moneda='USD' AND a.activo='S'");
		$edit->recibe->onchange = 'tipoopera4();';

		$edit->recibe->style = 'width:80%;';

		$edit->envia = new dropdownField('Banco o Caja','envia');
		$edit->envia->option('','Seleccionar');
		$desca='CONCAT_WS(\'-\',TRIM(codbanc),TRIM(banco)) AS desca';
		$edit->envia->options("SELECT TRIM(codbanc) AS c,${desca} FROM banc  ORDER BY banco");
		$edit->envia->onchange = 'consiguemone();';

		$edit->envia->style = 'width:80%;';
		$edit->tipor = new dropdownField('Tipo Doc','tipor');
		$edit->tipor->option('NC','NC');
		$edit->tipor->option('DE','DE');
		$edit->tipor->rule='condi_required|callback_chtipoe';
		$edit->tipor->style  = 'width:80px';

		$edit->numeror = new inputField('Número', 'numeror');
		$edit->numeror->in='recibe';
		$edit->numeror->rule='condi_required|callback_chnumeror';
		$edit->numeror->size=15;
		$edit->numeror->style  = 'width:80px';
		$edit->numeror->onclick = 'tipoopera2();';

		$edit->montoc = new inputField('Monto Cambio', 'montoc');
		$edit->montoc->css_class='inputnum';
		$edit->montoc->rule='trim|numeric|required';
		$edit->montoc->autocomplete=false;
		$edit->montoc->style  = 'width:80px';
		$edit->montoc->onkeyup = 'sugeridor();';

		$edit->montoeq = new hiddenField('Cambio BCV', 'montoeq');
		$edit->montoeq->css_class='inputnum';
		$edit->montoeq->rule='trim|numeric|required';
		$edit->montoeq->maxlength =15;
		$edit->montoeq->size = 12;
		$edit->montoeq->autocomplete=false;
		$edit->montoeq->style  = 'width:100px; border: none; border-bottom: 1px solid #ccc; padding: 0px 0; font-size: 12px;  outline: none;background-color:#d8d9d6;';

		$edit->difcambio = new hiddenField('Diferencia', 'difcambio');
		$edit->difcambio->css_class='inputnum';
		$edit->difcambio->rule='trim|numeric|required';
		$edit->difcambio->maxlength =15;
		$edit->difcambio->size = 12;
		$edit->difcambio->autocomplete=false;
		$edit->difcambio->style  = 'width:100px; border: none; border-bottom: 1px solid #ccc; padding: 0px 0; font-size: 12px; color: red;font-weight: bold; outline: none;background-color:#d8d9d6;';

		$edit->difcambiobs = new hiddenField('Diferencia En Cambio', 'difcambiobs');
		$edit->difcambiobs->css_class='inputnum';
		//$edit->difcambiobs->rule='trim|numeric|required';
		$edit->difcambiobs->maxlength =15;
		$edit->difcambiobs->size = 12;
		$edit->difcambiobs->autocomplete=false;
		$edit->difcambiobs->style  = 'width:100px; border: none; border-bottom: 1px solid #ccc; padding: 0px 0; font-size: 12px; color: red;font-weight: bold; outline: none;background-color:#d8d9d6;';

		$edit->cambista = new inputField('Cambista', 'cambista');
		$edit->cambista->rule       = 'condi_required|callback_chtipo';
		$edit->cambista->style  = 'width:180px; border: none; border-bottom: 1px solid #ccc; padding: 0px 0; font-size: 12px;  outline: none;background-color:#d8d9d6;';

		$edit->rifci = new inputField('Cedula/Rif','rifci');
		$edit->rifci->mode='autohide';
		$edit->rifci->size=15;
		$edit->rifci->style  = 'width:100px; border: none; border-bottom: 1px solid #ccc; padding: 0px 0; font-size: 12px; outline: none;background-color:#d8d9d6;';

		$edit->montodc = new inputField('Monto Cambio', 'montodc');
		$edit->montodc->css_class='inputnum';
		$edit->montodc->rule='trim|numeric';
		$edit->montodc->maxlength =15;
		$edit->montodc->size = 12;
		$edit->montodc->autocomplete=false;
		$edit->montodc->style  = 'width:80px';

		$edit->numeroe = new inputField('Número', 'numeroe');
		$edit->numeroe->in='envia';
		$edit->numeroe->rule='condi_required|callback_chnumeroe';
		$edit->numeroe->size=15;
		$edit->numeroe->style  = 'width:80px';

		$edit->tipoe = new dropdownField('Tipo Doc','tipoe');
		$edit->tipoe->option('ND','ND');
		$edit->tipoe->option('CH','CH');
		$edit->tipoe->rule='condi_required|callback_chtipoe';
		$edit->tipoe->style  = 'width:80px';
		$edit->tipoe->onchange = 'tipoenvia();';

		$edit->monto = new inputField('Monto', 'monto');
		$edit->monto->css_class='inputnum';
		$edit->monto->rule='trim|numeric|required';
		$edit->monto->maxlength =15;
		$edit->monto->size = 12;
		$edit->monto->autocomplete=false;
		$edit->monto->style  = 'width:80px';
		$edit->monto->onkeyup = 'sugeridoe();';

		$edit->concepto = new inputField('Concepto', 'concepto');
		$edit->concepto->rule='trim';
		$edit->concepto->rule     = 'required';
		$edit->concepto->autocomplete=false;
		$edit->concepto->onclick = 'conceptoauto();' ;
		$edit->concepto->style  = 'width:80%';

		$edit->tasa = new hiddenField('Tasa', 'tasa');
		$edit->tasa->rule='trim';
		$edit->tasa->autocomplete=false;
		$edit->tasa->style  = 'width:80%';

		$edit->montobe = new hiddenField('monte', 'montobe');
		$edit->montobe->rule='trim';
		$edit->montobe->autocomplete=false;
		$edit->montobe->style  = 'width:80%';
		
		$edit->montobr = new hiddenField('montr', 'montobr');
		$edit->montobr->rule='trim';
	    $edit->montobr->autocomplete=false;
		$edit->montobr->style  = 'width:80%';

		$edit->build_form();

		if($edit->on_success()){
			$fecha    = $edit->fecha->newValue;
			$monto    = $edit->monto->newValue;
			$montoc   = $edit->montoc->newValue;
			$montobr  = $edit->montobr->newValue;
			$montobe  = $edit->montobe->newValue;
			$montodc  = $edit->montodc->newValue;
			$envia    = $edit->envia->newValue;
			$recibe   = $edit->recibe->newValue;
			$numeror  = $edit->numeror->newValue;
			$numeroe  = $edit->numeroe->newValue;
			$tipoe    = $edit->tipoe->newValue;
			$moneda   = $edit->moneda->newValue;
			$monedae  = $edit->moneda->newValue;
			$concepto = trim($edit->concepto->newValue);
			$opera    = $edit->opera->newValue;
			$montoeq  = $edit->montoeq->newValue;

			$difcambiobs = $edit->difcambiobs->newValue;
			$difcambio   = $edit->difcambio->newValue;
			$cambista    = strtoupper($edit->cambista->newValue);
			$rifci = $edit->rifci->newValue;

			$tipor   = $edit->tipor->newValue;
			$tasa   = $edit->tasa->newValue;
			$rt=$this->_depositocambio($fecha,$monto,$montoc,$montodc,$montobr,$montobe,$envia,$recibe,$numeror,$numeroe,$tipoe,$moneda,$monedae,$concepto,$tipor,$opera,$tasa,$montoeq,$difcambiobs,$difcambio,$cambista,$rifci);

			if($rt){
				$rt=array(
					'status' =>'A',
					'mensaje'=>'Registro guardado',
					'pk'     => $this->bcaj_id
				);
				echo json_encode($rt);


			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Problemas al guardar el registro',
					'pk'     =>null
				);
				echo json_encode($rt);
			}
			return true;
		}

		$conten['form'] =&  $edit;
		$this->load->view('view_bcaj', $conten);
	}

	//******************************************************************
	// BUSCA MOVIMIENTOS DEP AUTOMATICO
	function buscarmovi(){
		$data	 = array();
		$dbfecha = $this->db->escape($this->input->post('fecha'));


		$mSQL = "SELECT DISTINCT a.id, a.numero, a.banco, a.num_ref, a.monto, a.cod_cli, b.lotetipo
				FROM sfpa AS a
				JOIN tarjeta AS b ON a.tipo=b.lotetipo AND b.lotedp = 'S'
				WHERE a.fecha=${dbfecha} AND a.tipo IN ('NC','DE') AND a.dpauto = 'N'";
		$sql = $this->db->query($mSQL);
		$data['sfpa'] = $sql->result();

		$mSQL2 = "SELECT COUNT(*) FROM sfpa WHERE fecha=${dbfecha} AND tipo = 'NC'";
		$sql2  = $this->datasis->dameval($mSQL2);
		$data['cana'] = $sql2;

		echo json_encode($data);
	}

	//******************************************************************
	// BUSCA DATOS DE SFPA
	function buscasfpa(){
		$data = array();
		$dbid = $this->db->escape($this->input->post('id'));
		$mSQL = "SELECT banco FROM sfpa WHERE id = ${dbid}";
		$data['banco'] = $this->datasis->dameval($mSQL);
		$mSQL = "SELECT num_ref FROM sfpa WHERE id = ${dbid}";
		$data['num_ref'] = $this->datasis->dameval($mSQL);
		$mSQL = "SELECT codbanc, banco FROM banc ORDER BY codbanc";
		$sql = $this->db->query($mSQL);
		$data['bancos'] = $sql->result();
		$mSQL = "SELECT tipo FROM sfpa WHERE id = ${dbid}";
		$data['tipo'] = $this->datasis->dameval($mSQL);

		$mSQL = "SELECT lotetipo FROM tarjeta GROUP BY lotetipo";
		$sql = $this->db->query($mSQL);
		$data['tipos'] = $sql->result();
		echo json_encode($data);
	}

	//******************************************************************
	// CONSIGNACION PAGO TARJETA
	function depositotar(){
		$this->rapyd->load('dataform');

		$edit = new DataForm('finanzas/bcaj/depositotar/process');
		$edit->title('Deposito en caja de tarjetas');

		$edit->comprob = new inputField('Lote: ', 'comprob');
		$edit->comprob->css_class='inputnum';
		$edit->comprob->rule='trim';
		$edit->comprob->disable_paste= true;
		$edit->comprob->maxlength =20;
		$edit->comprob->size = 20;
		$edit->comprob->autocomplete=false;

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size = 12;
		$edit->fecha->rule = 'chfecha|required';
		$edit->fecha->calendar = false;

		$edit->envia = new dropdownField('Caja','envia');
		$edit->envia->option('','Seleccionar');
		$desca='CONCAT_WS(\'-\',codbanc,banco) AS desca';
		$edit->envia->options( "SELECT TRIM(codbanc) AS codbanc,$desca FROM banc WHERE tbanco='CAJ'");
		$edit->envia->rule   = 'required';
		$edit->envia->style  = 'width:180px';

		$edit->recibe = new dropdownField('Banco que recibe','recibe');
		$edit->recibe->option('','Seleccionar');
		$edit->recibe->style = 'width:180px';
		$desca='CONCAT_WS(\'-\',codbanc,banco) AS desca';
		$edit->recibe->options("SELECT TRIM(a.codbanc) AS codbanc,$desca
								FROM banc AS a
								JOIN tban AS b
								ON a.tbanco=b.cod_banc
								WHERE a.tbanco<>'CAJ'
								AND a.moneda='VES'
								AND b.tarjeta='S'
								AND a.activo='S'");
		$edit->recibe->rule= 'callback_chmismo|required';
		$edit->recibe->onchange = 'tipoopera();';

		$edit->formaca = new hiddenField('Forma de Cálculo', 'formaca');
		$edit->formaca->rule='callback_chnumdepefe';
		$edit->formaca->size=5;
		$edit->formaca->maxlength =15;

		$edit->tipoo = new hiddenField('Tipo de Operación', 'tipoo');
		$edit->tipoo->rule='callback_chnumdepefe';
		$edit->tipoo->size=5;
		$edit->tipoo->maxlength =15;

		$edit->monto = new inputField('Monto Tajeta de Credito: ', 'monto');
		$edit->monto->css_class='inputnum';
		$edit->monto->rule='trim|numeric|required';
		$edit->monto->showformat = 'decimal';
		$edit->monto->disable_paste= true;
		$edit->monto->maxlength =18;
		$edit->monto->size = 18;
		$edit->monto->group = 'Montos';
		$edit->monto->autocomplete=false;
		$edit->monto->insertValue = '0.00';
		$edit->monto->onkeyup = 'comisiontc();';

		$edit->tccomi = new inputField('Comision Tarjeta de Credito: ', 'tccomi');
		$edit->tccomi->css_class='inputnum';
		$edit->tccomi->rule='trim|numeric|required';
		$edit->tccomi->maxlength =15;
		$edit->tccomi->size = 15;
		$edit->tccomi->group = 'Montos';
		$edit->tccomi->autocomplete=false;
		//$edit->tccomi->onfocus = 'comisiontc();';
		$edit->tccomi->insertValue = '0.00';
		$edit->tccomi->readonly = 'readonly';

		$edit->islr = new inputField('ISLR: ', 'islr');
		$edit->islr->css_class='inputnum';
		$edit->islr->rule='trim|numeric|required';
		$edit->islr->showformat   = 'decimal';
		$edit->islr->maxlength =15;
		$edit->islr->size = 15;
		$edit->islr->group = 'Montos';
		$edit->islr->autocomplete=false;
		$edit->islr->insertValue = '0.00';
		//$edit->islr->readonly = 'readonly';

		$edit->neto = new inputField('Neto', 'neto');
		$edit->neto->css_class='inputnum';
		$edit->neto->rule='trim|numeric|required';
		$edit->neto->maxlength =18;
		$edit->neto->size = 18;
		$edit->neto->group = 'Montos';
		$edit->neto->autocomplete=false;
		$edit->neto->insertValue = '0.00';
		$edit->neto->readonly = 'readonly';

		$edit->monto2 = new inputField('Monto Tajeta de Debito: ', 'monto2');
		$edit->monto2->css_class='inputnum';
		$edit->monto2->rule='max_length[20]|numeric|positive|required';
		$edit->monto2->disable_paste= true;
		$edit->monto2->showformat   = 'decimal';
		$edit->monto2->maxlength =18;
		$edit->monto2->size = 18;
		$edit->monto2->group = 'Montos';
		$edit->monto2->autocomplete=false;
		$edit->monto2->insertValue = '0.00';
		$edit->monto2->onkeyup = 'comisiontd();';

		$edit->tdcomi = new inputField('Comision Tarjeta de Debito: ', 'tdcomi');
		$edit->tdcomi->css_class='inputnum';
		$edit->tdcomi->rule='trim|numeric|required';
		$edit->tdcomi->maxlength =15;
		$edit->tdcomi->size = 15;
		$edit->tdcomi->group = 'Montos';
		$edit->tdcomi->autocomplete=false;
		//$edit->tdcomi->onfocus = 'comisiontd();';
		$edit->tdcomi->insertValue = '0.00';
		$edit->tdcomi->readonly = 'readonly';

		$edit->islr2 = new inputField('ISLR: ', 'islr2');
		$edit->islr2->css_class='inputnum';
		$edit->islr2->rule='trim|numeric|required';
		$edit->islr2->showformat   = 'decimal';
		$edit->islr2->maxlength =15;
		$edit->islr2->size = 15;
		$edit->islr2->group = 'Montos';
		$edit->islr2->autocomplete=false;
		$edit->islr2->insertValue = '0.00';
		$edit->islr2->readonly = 'readonly';
		$edit->islr2->style = 'background-color:#AADEAA';

		$edit->neto2 = new inputField('Neto', 'neto2');
		$edit->neto2->css_class='inputnum';
		$edit->neto2->rule='trim|numeric|required';
		$edit->neto2->maxlength =18;
		$edit->neto2->size = 18;
		$edit->neto2->group = 'Montos';
		$edit->neto2->autocomplete=false;
		$edit->neto2->insertValue = '0.00';
		$edit->neto2->readonly = 'readonly';


		$edit->totamonto = new hiddenField('Total Monto Consignado: ', 'totamonto');
		$edit->totamonto->css_class ='inputnum';
		$edit->totamonto->readonly  =true;
		$edit->totamonto->size      = 22;
		$edit->totamonto->insertValue = '0.00';

		$edit->totacomi = new hiddenField('Total Monto Comision: ', 'totacomi');
		$edit->totacomi->css_class ='inputnum';
		$edit->totacomi->readonly  =true;
		$edit->totacomi->size      = 22;
		$edit->totacomi->insertValue = '0.00';

		$edit->totaislr = new hiddenField('Total Monto ISLR: ', 'totaislr');
		$edit->totaislr->css_class ='inputnum';
		$edit->totaislr->readonly  =true;
		$edit->totaislr->size      = 22;
		$edit->totaislr->insertValue = '0.00';

		$edit->totaneto = new hiddenField('Total Monto Neto: ', 'totaneto');
		$edit->totaneto->css_class ='inputnum';
		$edit->totaneto->readonly  =true;
		$edit->totaneto->size      = 22;
		$edit->totaneto->insertValue = '0.00';

		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'TR';

		$edit->build_form();

		if($edit->on_success()){
			$fecha   	= $edit->fecha->newValue;
			$envia   	= $edit->envia->newValue;
			$recibe  	= $edit->recibe->newValue;
			//$numeror 	= $edit->numeror->newValue;
			$monto   	= $edit->monto->newValue;
			$tccomi  	= $edit->tccomi->newValue;
			$islr    	= $edit->islr->newValue;
			$neto    	= $edit->neto->newValue;
			$monto2  	= $edit->monto2->newValue;
			$tdcomi  	= $edit->tdcomi->newValue;
			$islr2   	= $edit->islr2->newValue;
			$neto2   	= $edit->neto2->newValue;
			$totamonto  = $edit->totamonto->newValue;
			$totacomi   = $edit->totacomi->newValue;
			$totaislr   = $edit->totaislr->newValue;
			$totaneto   = $edit->totaneto->newValue;
			$numeroe 	= $edit->envia->newValue;
			$comprob 	= $edit->comprob->newValue;
			$formaca	= $edit->formaca->newValue;

			$tipoe   	= '';
			$moneda  	= '';
			$concepto	= '';
			$benefi  	= '';
			$tipo    	= $edit->tipoo->newValue;
			$rt=$this->_transferendeptar($fecha,$envia,$recibe,$monto,$tccomi,$islr,$neto,$monto2,
			$tdcomi,$islr2,$neto2,$totamonto,$totacomi,$totaislr,$totaneto,$numeroe,$tipoe,$moneda,$concepto,
			$benefi,$tipo,$comprob,$formaca);

			if($rt){
				$rt=array(
					'status' =>'A',
					'mensaje'=>'Registro guardado',
					'pk'     => $this->bcaj_id
				);
				echo json_encode($rt);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'Problemas al guardar el registro',
					'pk'     =>null
				);
				echo json_encode($rt);
			}
			return true;
		}

		$conten['form'] =&  $edit;
		$this->load->view('view_bcaj', $conten);
	}

	//******************************************************************
	// Auto transferencia
	//
	function autotranfer(){
		$this->rapyd->load('dataform');
		$edit = new DataForm('finanzas/bcaj/autotranfer/process');
		$edit->title='Transferencia automatica entre cajas';

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'chfecha|required';
		$edit->fecha->dbformat='Y-m-d';
		$edit->fecha->size=10;

		$back_url=site_url('finanzas/bcaj/agregar');
		$edit->button('btn_undo','Regresar',"javascript:window.location='$back_url'",'BL');
		$edit->submit('btnsubmit','Siguiente');
		$edit->build_form();
		if ($edit->on_success()){
			$fecha=$edit->fecha->newValue;
			redirect('finanzas/bcaj/autotranfer2/'.$fecha);
		}

		$data['content'] = $edit->output;
		$data['title']   = heading('Conciliación de cierre');
		$data['head']    = $this->rapyd->get_head().phpscript('nformat.js');
		$this->load->view('view_ventanas', $data);
	}

	function autotranfer2($fecha=null){
		//***************************
		$this->cajas=$this->config->item('cajas');
		foreach($this->cajas AS $inv=>$val){
			$codban=$this->db->escape($val);
			$cana=$this->datasis->dameval("SELECT COUNT(*) AS cana FROM banc WHERE codbanc=${codban}");
			if($cana==0){
				show_error('La caja '.$val.' no esta registrada en el sistema, debe registrarla por el modulo de bancos o ajustar la configuracion en config/datasis.php');
			}
		}
		//***************************

		$this->rapyd->load('dataform');
		$this->load->library('validation');
		$val=$this->validation->chfecha($fecha,'Y-m-d');
		if($val){
			$montosis=$this->_montoautotranf($this->cajas['cobranzas'],$fecha);
			if($montosis>0){

				$script='
					function totaliza(){
						if($("#tarjeta").val().length>0)  tarjeta =parseFloat($("#tarjeta").val());  else tarjeta =0;
						if($("#efectivo").val().length>0) efectivo=parseFloat($("#efectivo").val()); else efectivo=0;
						if($("#gastos").val().length>0)   gastos  =parseFloat($("#gastos").val());   else gastos  =0;
						if($("#valores").val().length>0)  valores =parseFloat($("#valores").val());  else valores =0;
						monto=tarjeta+gastos+efectivo+valores;
						$("#monto").val(roundNumber(monto,2));
					}';

				$edit = new DataForm("finanzas/bcaj/autotranfer2/$fecha/process");
				$edit->title='Transferencia automatica entre cajas';
				$edit->script($script);

				//$edit->back_url = site_url('finanzas/bcaj/index');


				$campos=array(
					'efectivo'=>'Efectivo caja: '.$this->cajas['efectivo'],
					'tarjeta' =>'Tarjeta de Débito y Crédito caja: '.$this->cajas['tarjetas'],
					'gastos'  =>'Gastos por Justificar caja: '.$this->cajas['gastos'],
					'valores' =>'Valores, Cesta Tickes y Cheques caja: '.$this->cajas['valores'],
					'monto'   =>'Monto total');

				foreach($campos AS $obj=>$titulo){
					$edit->$obj = new inputField($titulo, $obj);
					$edit->$obj->css_class='inputnum';
					$edit->$obj->rule='trim|numeric';
					$edit->$obj->maxlength =15;
					$edit->$obj->size = 20;
					$edit->$obj->group = 'Montos';
					$edit->$obj->autocomplete=false;
				}
				$edit->$obj->rule='trim|numeric|callback_chtotal|required';
				$edit->$obj->readonly=true;

				$back_url=site_url('finanzas/bcaj/index');
				$edit->button('btn_undo','Regresar',"javascript:window.location='$back_url'",'BL');
				$edit->submit('btnsubmit','Guardar');
				$edit->build_form();

				$salida  = 'El monto total a tranferir para la fecha <b id="ffecha">'.dbdate_to_human($fecha).'</b> debe ser de: <b id="mmonto">'.nformat($montosis).'</b>';
				if ($edit->on_success()){
					//$fecha=$edit->fecha->newValue;
					foreach($campos AS $obj=>$titulo){
						$$obj=$edit->$obj->newValue;
					}
					if( round($montosis,2) == round($efectivo+$tarjeta+$gastos+$valores,2)) {
						$rt=$this->_autotranfer($fecha,$efectivo,$tarjeta,$gastos,$valores);
						if($rt){
							redirect('/finanzas/bcaj/listo/n/'.$this->bcajnumero);
						}else{
							redirect('/finanzas/bcaj/listo/s');
						}
					}else{
						$edit->error_string='El monto total a transferir debe ser de :<b>'.nformat($montosis).'</b>, faltan '.nformat($montosis-$efectivo-$tarjeta-$gastos-$valores);
						$edit->build_form();
						//$salida .= $edit->output;
					}
				}
				$salida .= $edit->output;

				$url=site_url('finanzas/bcaj/ajaxmonto');
				$this->rapyd->jquery[]='$(".inputnum").numeric(".");';
				$this->rapyd->jquery[]='$(".inputnum").bind("keyup",function() { totaliza(); });';
				$this->rapyd->jquery[]='$("td").removeAttr("style");';
				$this->rapyd->jquery[]='$("input[name=\'traesaldo\']").click(function() {
					fecha=$("#fecha").val();
					if(fecha.length > 0){
						$.post("'.$url.'", { fecha: $("#fecha").val() },
							function(data){
								$("#mmonto").html(nformat(data));
								$("#ffecha").html($("#fecha").val());
								$(".alert").hide("slow");
							});
					}else{
						alert("Debe introducir una fecha");
					}
					});';

			}else{
				$dbfecha=$this->db->escape($fecha);
				$mSQL = "SELECT COUNT(*) AS cana FROM bcaj WHERE concep2='AUTOTRANFER' AND fecha=$dbfecha";
				$cana = $this->datasis->dameval($mSQL);
				if($cana>0){
					$salida = 'Ya fue hecha una tranferencias para la fecha dada, si desea puede reversarla haciendo click '.anchor('finanzas/bcaj/reverautotranfer/'.$fecha,'aqui').' ';
					$salida.= ' o puede '.anchor('finanzas/bcaj/index','regresar').' al inicio.';
				}else{
					$salida = 'No hay monto disponible para transferir '.anchor('finanzas/bcaj/autotranfer','Regresar');
				}
			}
		}else{
			show_error('Falta el parametro fecha');
		}

		$data['content'] = $salida;
		$data['title']   = '<h1>Conciliación de cierre </h1>';
		$data['head']    = $this->rapyd->get_head().phpscript('nformat.js');
		$this->load->view('view_ventanas', $data);
	}

	function ajaxmonto(){
		$fecha=$this->input->post('fecha');
		if($fecha!==false){
			$fecha=human_to_dbdate($fecha);
			$monto=$this->_montoautotranf($this->cajas['cobranzas'],$fecha);
		}else{
			$monto=0;
		}
		echo $monto;
	}

	function bcajprint($id, $modo = 'S'){
		$dbid = $this->db->escape($id);
		$tipo = $this->datasis->dameval('SELECT tipo FROM bcaj WHERE id='.$dbid);
		$formaca = $this->datasis->dameval('SELECT formaca FROM bcaj WHERE id='.$dbid);
		switch($tipo){
			case 'TR':
				redirect('formatos/descargar/BTRANCI/'.$id);
				break;
				case 'CM':
					redirect('formatos/descargar/BCAJCM/'.$id);
					break;
					case 'RT':
						redirect('formatos/descargar/BTRANCI/'.$id);
						break;
			case 'DE':
				if ( $modo == 'S')
					if(empty($formaca))
					redirect('formatos/ver/BANCAJA/'.$id);
					else
					redirect('formatos/descargar/BANCAJATD/'.$id);
				else
					redirect('formatos/descargartxt/BANCAJA/'.$id);

				break;
			case 'RS':
				redirect('formatos/descargar/BREINTCLI/'.$id);
			break;

			default:
				echo 'Formato no definido';
		}
	}


	function dataprint($st,$uid){
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('Imprimir Cambio Monetario', 'bcaj');
		$tipo     = $edit->get_from_dataobjetct('tipo');
		//$id=$edit->get_from_dataobjetct('id');

		$multiforma=$this->datasis->traevalor('MULTIFORMATO','Da la posibilidad de que el usuario elija PDF o TXT al momento de imprimri una factura,si es S su valor FORMATOSFAC es irrelevante.');

		$sfacforma = $this->datasis->traevalor('FORMATOSFAC','Especifica el metodo a ejecutar para descarga de formato de factura en Proteo Ej. descargartxt...');
		if(empty($sfacforma)) $sfacforma='descargar';

			$url = site_url('formatos/descargar/BCAJCM/'.$uid);
			//redirect('formatos/descargartxt/OTINNC/'.$id);




		if(isset($this->back_url))
			$edit->back_url = site_url($this->back_url);
		else
			$edit->back_url = site_url('ajax/reccierraventana/N');

		$edit->back_save   = true;
		$edit->back_delete = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;
		//$edit->on_save_redirect   = false;

		$edit->post_process('update','_post_print_update');
		$edit->pre_process( 'insert','_pre_print_insert');
		$edit->pre_process( 'delete','_pre_print_delete');

		if($multiforma != 'S')
		$edit->container = new containerField('impresion','La descarga se realizara en algunos segundos, en caso de no hacerlo haga click '.anchor('formatos/'.$sfacforma.'/OTINND/'.$uid,'aqui'));
	else
	if($tipo=='CM'){
		$edit->container = new containerField('impresion','Elija el formato:
			'.anchor('formatos/descargar/BCAJCM/'.$uid,'PDF').'
			');

	}



				$edit->documen = new dropdownField('Cobrador','documen');
				$edit->documen->option('','Seleccione cobrador');
				$edit->documen->option('OMEGA','OMEGA DIAZ');
				$edit->documen->options('SELECT TRIM(vendedor) AS vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend WHERE tipo NOT IN ("V","I") ORDER BY vendedor');
				$edit->documen->style='width:200px;';



		$edit->tipo = new inputField('Tipo Documento','tipo');
		$edit->tipo->mode='autohide';

		$edit->numero = new inputField('Número','numero');
		$edit->numero->mode='autohide';
		$edit->numero->in='tipo_doc';

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->mode = 'autohide';


		$total   = $edit->get_from_dataobjetct('monto');
		$totald   = $edit->get_from_dataobjetct('montod');
		$edit->totalg = new freeField('<b>Monto  Bs</b>','monto','<b id="vh_monto" style="font-size:2em">'.nformat($total).'</b>');
		$edit->totalgd = new freeField('<b>Monto  $</b>','montod','<b id="vh_monto" style="font-size:2em">'.nformat($totald).'</b>');
		$edit->buttons('save', 'undo');
		$edit->build();

		if($st=='modify' && $multiforma != 'S'){
			$script= '<script type="text/javascript" >
			$(function(){
				setTimeout(\'window.location="'.$url.'"\',100);
			});
			</script>';
		}else{

			$script='';
		}

		$data['content'] = $edit->output;
		$data['head']    = $this->rapyd->get_head();
		$data['script']  = script('jquery.js');
		$data['script'] .= script('plugins/jquery.numeric.pack.js');
		$data['script'] .= script('plugins/jquery.floatnumber.js');
		$data['script'] .= $script;
		$data['title']   = heading($this->tits);

		$this->load->view('view_ventanas', $data);
	}


	function _pre_print_insert($do){ return false;}
	function _pre_print_delete($do){ return false;}

	//Metodo que reversa las tranferencias automaticas
	function reverautotranfer($fecha){
		$this->load->library('validation');
		$val  = $this->validation->chfecha($fecha,'Y-m-d');
		$error= 0;
		if($val){
			$rt=$this->_reverautotranfer($fecha);
			if($rt)
				redirect('finanzas/bcaj/listo/n');
			else
				redirect('finanzas/bcaj/listo/s');
		}
	}

	function _reverautotranfer($fecha){
		$dbfecha=$this->db->escape($fecha);
		$sp_fecha= str_replace('-','',$fecha);
		$mSQL="SELECT transac,monto,envia,recibe FROM bcaj WHERE fecha=$dbfecha AND concep2='AUTOTRANFER'";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$transac=$this->db->escape($row->transac);
				$sql="DELETE FROM bmov WHERE transac=$transac";
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'bcaj'); $error++; }
				$monto=$row->monto;
				$this->datasis->actusal($row->envia,$sp_fecha, $monto);
				$this->datasis->actusal($row->recibe,$sp_fecha, (-1)*$monto);
			}
		}
		$sql="DELETE FROM bcaj WHERE fecha=$dbfecha AND concep2='AUTOTRANFER'";
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }
		return ($error==0)? true : false;
	}


	###########################################
    # DEVUELVE TASA DE FECHA BCAJ SELECCIONADA #
    ############################################
    function tasafechas(){
		// Array paso json
		$data  = array();

		//Valores
		$fecharecibida = $this->input->post('fecha');
		//$dbfecha = $this->db->escape($fecharecibida);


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

		$mSQL = "SELECT
			IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'EUR' LIMIT 1) IS NULL,
			(SELECT cambio FROM monecam WHERE fecha < '$fecha' AND moneda = 'EUR' ORDER BY fecha DESC LIMIT 1),
			(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'EUR' LIMIT 1)) AS cambio
			FROM monecam
			LIMIT 1
		";

		$cambioe = $this->datasis->dameval($mSQL);
		if(empty($cambioe))$cambioe = 0;

		$mSQL = "SELECT
			IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'COP' LIMIT 1) IS NULL,
			(SELECT cambio FROM monecam WHERE fecha < '$fecha' AND moneda = 'COP' ORDER BY fecha DESC LIMIT 1),
			(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'COP' LIMIT 1)) AS cambio
			FROM monecam
			LIMIT 1
		";

		$cambiop = $this->datasis->dameval($mSQL);
		if(empty($cambiop))$cambiop = 0;

		$data['dolar'] = $cambiod;
		$data['euro']  = $cambioe;
		$data['peso']  = $cambiop;

		echo json_encode($data);
	}


	function _autotranfer($fecha,$efectivo=0,$tarjeta=0,$gastos=0,$valores=0){
		//$cajas=$this->config->item('cajas');
		$envia=$this->cajas['cobranzas'];
		$arr=array(
			'efectivo'=>$this->cajas['efectivo'],
			'tarjeta' =>$this->cajas['tarjetas'],
			'gastos'  =>$this->cajas['gastos'],
			'valores' =>$this->cajas['valores']
		);
		$rt=true;
		foreach($arr as $monto=>$recibe){
			if(!$this->_transferencaj($fecha,$$monto,$envia,$recibe,true))
				$rt=false;
		}
		return $rt;
	}

	function _depositocambio($fecha,$monto,$montoc,$montodc,$montobr,$montobe,$envia,$recibe,$numeror=null,$numeroe=null,$tipoe='ND',$moneda,$monedae,$concepto=null,$tipor='NC',$opera,$tasa,$montoeq,$difcambiobs,$difcambio,$cambista,$rifci)
	{

		if($monto<=0) return true;
		$numero  = $this->datasis->fprox_numero('nbcaj');
		$transac = $this->datasis->fprox_numero('ntransa');

		$_numeroe= $this->datasis->banprox($envia);
		$_numeror= $this->datasis->banprox($recibe);


		if (empty($numeroe))
			$numeroe=($_numeroe===false)? str_pad($numeroe, 12, '0', STR_PAD_LEFT): $_numeroe;
		else
			$numeroe = str_pad($numeroe, 12, '0', STR_PAD_LEFT);


		if (empty($numeror)){
			$numeror = ($_numeror===false)? str_pad($numeror, 12, '0', STR_PAD_LEFT): $_numeror;
		}else{
			$numeror = str_pad($numeror, 12, '0', STR_PAD_LEFT);
		}

		$sp_fecha= str_replace('-','',$fecha);

		//$tipor   = ($tipoe=='ND') ? 'NC': 'DE';
		$error   = 0;
		$this->bcajnumero=$numero;

		$mSQL='SELECT codbanc,numcuent,tbanco,banco,saldo FROM banc WHERE codbanc IN ('.$this->db->escape($envia).','.$this->db->escape($recibe).')';
		$query = $this->db->query($mSQL);
		$infbanc=array();
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$infbanc[$row->codbanc]['numcuent']=$row->numcuent;
				$infbanc[$row->codbanc]['tbanco']  =$row->tbanco;
				$infbanc[$row->codbanc]['banco']   =$row->banco;
				$infbanc[$row->codbanc]['saldo']   =$row->banco;
			}
		}

		$monedae = $this->datasis->dameval("SELECT moneda FROM banc WHERE codbanc='$envia'");
		$monedar = $this->datasis->dameval("SELECT moneda FROM banc WHERE codbanc='$recibe'");
		$tasa   = $this->datasis->tasadolar();
		$tasap	   = $this->datasis->tasapeso();
		$tasae   = $this->datasis->tasaeuro();
		//$montousd= $montoc;
		//$montobs = $monto;


		$montousd2= 0;
		$montobs2 = 0;


		if($opera=='CM'){

			if($monedar=='USD' && $monedae=='VES'){
				$montousd= $montoc;
				$montobs = $monto;
				$difcambio = $difcambio/$tasa;
				$montoe= $montoc;
				$montor= $montoc;
			}else if($monedar=='USD' && $monedae=='COP'){
				$montobs= $montoc*$tasa;
				$montodc= $montoc;
				$montousd= $monto;
				$montoe= $monto;
				$montor=$montoc;
			}else if($monedar=='USD' && $monedae=='EUR'){
				$montousd= $monto;
				$montobs= $montoc*$tasa;
				$montodc= $montoc;
				$montoe= $monto;
				$montor=$montoc;
			}else if($monedar=='COP' && $monedae=='VES'){
			$montousd= $montoc;
				$montodc= $montoc/$tasap/$tasa;
				$montobs = $montoc/$tasap;
				$montod = $montoc;
				$difcambio = $difcambio/$tasa;
				$montoe= $montoc;
				$montor= $montoc;

			}else if($monedar=='COP' && $monedae=='USD'){
				$montodc= $montoc;
				$montousd= $monto;
				$montobs = $monto*$tasa;

				$montoe= $monto;
				$montor=$montoc;
			}else if($monedar=='COP' && $monedae=='EUR'){
				$montodc= $montoc;
				$montousd= $monto;
				$montobs = $monto*$tasae;
				$montoe= $monto;
				$montor=$montoc;
			}else if($monedar=='EUR' && $monedae=='VES'){
				$montodc= $montoc;
				$montousd= $montoc;
				$montobs = $monto;
				$difcambio = $difcambio/$tasae;
				$montoe= $montoc;
				$montor= $montoc;
			}else if($monedar=='EUR' && $monedae=='USD'){
				$montodc= $montoc;
				$montousd= $monto;
				$montobs = $monto*$tasa;
				$montoe= $monto;
				$montor=$montoc;
			}else if($monedar=='EUR' && $monedae=='COP'){
				$montodc= $montoc;
				$montobs= $montoc*$tasae;
				$montousd= $montobs*$tasa;
				$montoe= $monto;
				$montor=$montoc;
			}
		}else{
			if($monedae=='USD' && $monedar=='VES'){
				$montousd= $monto;
				$montobs = $montoc;
				$montoe= $monto;
				$montor= $montoc/$tasa;
			}else if($monedae=='USD' && $monedar=='COP'){
				$montousd= $monto;
				$montobs= $monto*$tasa;
				$montodc= $montoc;
				$montoe= $monto;
				$montor=$montoc;
			}else if($monedae=='USD' && $monedar=='EUR'){
				$montousd= $monto;
				$montobs= $monto*$tasa;
				$montodc= $monto;
				$montoe= $monto;
				$montor=$montoc;
			}else if($monedae=='COP' && $monedar=='VES'){
				$montousd= $monto;
				$montodc= $monto;
				$montobs = $monto/$tasap;
				$montod = $montobs/$tasa;
				$montoe= $monto;
				$montor= $montoc*$tasap;
			}else if($monedae=='COP' && $monedar=='USD'){
				$montodc= $monto;
				$montousd= $montoc;
				$montobs = $montoc*$tasa;
				$montoe= $monto;
				$montor=$montoc;
			}else if($monedae=='COP' && $monedar=='EUR'){
				$montodc= $monto;
				$montousd= $montoc;
				$montobs = $montoc*$tasae;
				$montoe= $monto;
				$montor=$montoc;
			}else if($monedae=='EUR' && $monedar=='VES'){
				$montousd= $monto;
				$montobs = $montoc;

				$montoe= $monto;
				$montor= $montoc/$tasae;
			}else if($monedae=='EUR' && $monedar=='USD'){
				$montodc= $montoc;
				$montousd= $monto;
				$montobs = $monto*$tasae;
				$montoe= $monto;
				$montor=$montoc;
			}else if($monedae=='EUR' && $monedar=='COP'){
				$montodc= $montoc;
				$montobs= $montoc*$tasae;
				$montousd= $montobs*$tasa;
				$montoe= $monto;
				$montor=$montoc;
			}

		}


		$difcambiobs = floatval($difcambiobs);
		if($difcambiobs<0){
			$cambiobcaj= $difcambiobs*-1;
		}else{
			$cambiobcaj= $difcambiobs;
		}
		//var_dump($montobc);
		$montodc = floatval($montodc);
		$data=array(
			'tipo'    => 'CM',
			'fecha'   => $fecha,
			'numero'  => $numero,
			'transac' => $transac,
			'usuario' => $this->session->userdata('usuario'),
			'envia'   => $envia,
			'tipoe'   => $tipoe,
			'numeroe' => $numeroe,
			'bancoe'  => $infbanc[$envia]['banco'],
			'recibe'  => $recibe,
			'tipor'   => $tipor,
			'numeror' => $numeror,
			'bancor'  => $infbanc[$recibe]['banco'],
			'concepto'=> $concepto,
			'concep2' => '',
			'benefi'  => $cambista,
			'boleta'  => '',
			'precinto'=> '',
			'comprob' => $opera,
			'totcant' => '',
			'status'  => '',
			'estampa' => date('Ymd'),
			'hora'    => date('H:i:s'),
			'deldia'  => $fecha,
			'tarjeta' => 0,
			'tdebito' => 0,
			'cheques' => 0,
			'efectivo'=> 0,
			'comision'=> 0,
			'islr'    => 0,
			'documen'=> $rifci,
			'monto'   => $montobe,
			'montod'   => $montousd,
			'tipor'   => $tipor,
			'montodc' => $montodc,
			'dfcambio' => $cambiobcaj
		);

		$sql=$this->db->insert_string('bcaj', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }else{ $this->bcaj_id=$this->db->insert_id(); }

		//Crea el egreso en el banco
		$this->datasis->actusal($envia,$sp_fecha, (-1)*$montobs);

		//Saldos de bancos
		$saldobanco = $this->datasis->dameval("SELECT saldo FROM banc WHERE codbanc='$envia'");

		$data=array();
		$data['codbanc']  = $envia;
		$data['numcuent'] = $infbanc[$envia]['numcuent'];
		$data['banco']    = $infbanc[$envia]['banco'];
		//$data['saldo']    = $infbanc[$envia]['saldo'];
		$data['saldo']    = $saldobanco;
		$data['tipo_op']  = $tipoe;
		$data['numero']   = $numeroe;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'TRANS';
		//$data['monto']    = $montobs;
		//$data['montodc']  = $montodc;

		$data['monto']    =$montobe;
		$data['montod']  = $montoe;
		$data['montodc']  = $montodc;

		if($monedae=='COP'){
			$data['mdivisa']  = $montoe;
		}
		$data['concepto'] = $concepto;
		$data['concep2']  = '';
		$data['transac']  = $transac;
		//$data['montod']  = $montousd;
		$data['usuario']  = $this->session->userdata('usuario');
		$data['estampa']  = date('Ymd');
		$data['hora']     = date('H:i:s');
		$data['benefi']   = '-';
		if($tipoe == 'CH') $data['benefi'] = '';
		$data['moneda']   = $monedae;
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }

		//Crea el ingreso la otra caja
		$this->datasis->actusal($recibe,$sp_fecha, $montobs);

		//Saldos de bancos
		$saldobanco = $this->datasis->dameval("SELECT saldo FROM banc WHERE codbanc='$recibe'");

		$data=array();
		$data['codbanc']  = $recibe;
		$data['numcuent'] = $infbanc[$recibe]['numcuent'];
		$data['banco']    = $infbanc[$recibe]['banco'];
		//$data['saldo']    = $infbanc[$recibe]['saldo'];
		$data['saldo']    = $saldobanco;
		$data['tipo_op']  = $tipor;
		$data['numero']   = $numeror;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'TRANS';

		$data['monto']    = $montobr;
		$data['montod']  = $montor;
		$data['montodc']  = $montodc;
		if($monedar=='COP'){
			$data['mdivisa']  = $montor;
		}



		$data['concepto'] = $concepto;
		$data['concep2']  = '';
		$data['transac']  = $transac;

		//$data['montodc']  = $montodc;
		$data['usuario']  = $this->session->userdata('usuario');
		$data['estampa']  = date('Ymd');
		$data['hora']     = date('H:i:s');
		$data['benefi']   = '-';
		if($tipor == 'CH') $data['benefi'] = '';
		$data['moneda']   = $monedar;
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }
		$ndnumero  = 'CM'.$this->datasis->fprox_numero('num_nd',-2);
		//var_dump($difcambio);

		if($opera=='CM'){

			//Crea Movimiento en Bmov Por diferencia Cambiaria
			//Crea el egreso en el banco
				$this->datasis->actusal($envia,$sp_fecha, (-1)*$montobs);

				//Saldos de bancos
				$saldobanco = $this->datasis->dameval("SELECT saldo FROM banc WHERE codbanc='$envia'");



				if($difcambiobs<0){
					$valor = (is_null($numeror) ? 0 : $numeror) + 1;
					$resultado = str_pad($valor, 12, '0', STR_PAD_LEFT);

					$mSQL  = "UPDATE bmov SET /*monto=monto+$difcambiobs, */ comision=$difcambiobs*-1,enlace='PERDIDA' WHERE codbanc='$envia' AND transac=$transac";
					$this->db->query($mSQL);


					//Graba en gser
					$data=array();
					$data['fecha']      = $fecha;
					$data['numero']     = $ndnumero;
					$data['proveed']    = 'CM';
					$data['nombre']     = 'CAMBIO MONETARIO';
					$data['vence']      = $fecha;
					$data['totpre']     = $difcambiobs*(-1);
					$data['totiva']     = 0;
					$data['totbruto']   = $difcambiobs*(-1);
					$data['reten']      = 0;
					$data['totneto']    = $difcambiobs*(-1);
					$data['codb1']      = $envia;
					$data['tipo1']      = 'D';
					$data['monto1']      = $montobe;
					$data['cheque1']    = '';
					$data['credito']    = 0;
					$data['tipo_doc']   = 'RE';
					$data['orden']      = '';
					$data['anticipo']   = 0;
					$data['benefi']     = $cambista;
					$data['mdolar']     = 0;
					$data['usuario']    = $this->session->userdata('usuario');
					$data['estampa']    = date('Y-m-d');
					$data['hora']       = date('H:i:s');
					$data['transac']    = $transac;
					$data['preten']     = '';
					$data['creten']     = '';
					$data['breten']     = '';
					$data['huerfano']   = '';
					$data['reteiva']    = 0;
					$data['nfiscal']    = 0;
					$data['afecta']     = '';
					$data['fafecta']    = '';
					$data['ffactura']   = '';
					$data['cajachi']    = 'N';
					$data['montasa']    = 0;
					$data['monredu']    = 0;
					$data['monadic']    = 0;
					$data['totpred']     = $difcambio*(-1);
					$data['totivad']     = 0;
					$data['totbrutod']   = $difcambio*(-1);
					$data['retend']      = 0;
					$data['totnetod']    = $difcambio*(-1);
					$data['tasa']       = 0;
					$data['reducida']   = 0;
					$data['sobretasa']  = 0;
					$data['exento']     = 0;
					$data['compra']     = '';
					$data['serie']      = $ndnumero;
					$data['reteica']    = 0;
					$data['retesimple'] = 0;
					$data['negreso']    = 0;
					$data['ncausado']   = $ndnumero;
					$data['tipo_or']    = '';
					$data['cargaidb']   = 'N';

					$this->db->insert('gser', $data);

					//Graba en gitser
					$data=array();
					$data['fecha']      = $fecha;
					$data['numero']     = $ndnumero;
					$data['proveed']    = 'CM';
					$data['codigo']     = 'GFDCFI';
					$data['descrip']    = 'DIFERENCIA / CAMBIO FINANCIERA';
					$data['precio']     = $difcambiobs*(-1);
					$data['iva']        = 0;
					$data['importe']    = $difcambiobs*(-1);
					$data['unidades']   = '';
					$data['fraccion']   = '';
					$data['almacen']    = '';
					$data['sucursal']   = '01';
					$data['departa']    = '98';
					$data['transac']    = $transac;
					$data['usuario']    = $this->session->userdata('usuario');
					$data['estampa']    = date('Y-m-d');
					$data['hora']       = date('H:i:s');
					$data['huerfano']   = '';
					$data['rif']        = '';
					$data['proveedor']  = '';
					$data['numfac']     = '';
					$data['fechafac']   = $fecha;
					$data['nfiscal']    = '';
					$data['feprox']     = '';
					$data['dacum']      = '';
					$data['residual']   = '';
					$data['vidau']      = '';
					$data['preciod']     = $difcambio*(-1);
					$data['ivad']        = 0;
					$data['imported']    = $difcambio*(-1);
					$data['montasa']    = '';
					$data['monredu']    = '';
					$data['monadic']    = '';
					$data['tasa']       = '';
					$data['reducida']   = '';
					$data['sobretasa']  = '';
					$data['exento']     = 0;
					$data['reteica']    = 0;

					$this->db->insert('gitser', $data);
					$mSQL  = "UPDATE banc SET proxch=LPAD(COALESCE(proxch,0)+1,12,'0') WHERE codbanc='$recibe'";
						$this->db->query($mSQL);
				}else if($difcambiobs>0){

					$ncnumero = $this->datasis->fprox_numero('num_nc',7);
					$numerot = $this->datasis->fprox_numero('notiot');
					$valor = (is_null($numeror) ? 0 : $numeror) + 1;
					$resultado = str_pad($valor, 12, '0', STR_PAD_LEFT);
				$mSQL  = "UPDATE bmov SET /*monto=monto+$difcambiobs,*/ comision=$difcambiobs,enlace='GANANCIA' WHERE codbanc='$envia'  AND transac=$transac";
					$this->db->query($mSQL);



					$data=array();
						$data['tipo_doc']  = 'OT';
						//$data['tipo_doc']  = $tipodocu;
						$data['numero']    = $numerot;
						$data['fecha']     = $fecha;
						$data['orden']     = '';
						$data['cod_cli']   = 'CM';
						$data['rifci']     = 'V00000';
						$data['nombre']    = 'CAMBIO MONETARIO';
						$data['direc']     = '';
						$data['dire1']     ='';
						$data['totals']    = $difcambiobs;
						$data['iva']       = 0;
						$data['totalg']    = $difcambiobs;
						$data['vence']     = $fecha;
						$data['observa1']  = 'DIFERENCIA CAMBIO/ACT FINANCI.';
						$data['observa2']  = '';
						$data['transac']   = $transac;
						$data['usuario']   = $this->session->userdata('usuario');
						$data['estampa']   =  date('Y-m-d');
						$data['hora']      =  date('H:i:s');
						$data['nfiscal']   = '';
						$data['maqfiscal'] = '';

						$data['montasa']   = 0;
						$data['monredu']   = 0;
						$data['monadic']   = 0;
						$data['tasa']      = 0;
						$data['reducida']  = 0;
						$data['sobretasa'] = 0;
						$data['exento']    = 0;
						$data['sucu']      = '';
						$data['depto']     = '';
						$data['libro']     = 'S';
						$data['reduiva']   = 0;
						$data['rebamonto'] = 0;

						$this->db->insert('otin', $data);


						$data=array();
						$data['tipo_doc'] = 'OT';
						$data['numero']   = $numerot;
						$data['codigo']   = 'DIFCA';
						$data['descrip']  = 'DIFERENCIA CAMBIO/ACT FINANCI';
						$data['transac']  = $transac;
						$data['usuario']   = $this->session->userdata('usuario');
						$data['estampa']   =  date('Y-m-d');
						$data['hora']      =  date('H:i:s');
						$data['cantidad'] = 1;
						$data['larga']    = '';

						$data['precio']   = $difcambiobs;
						$data['impuesto'] = 0;
						$data['importe']  = $difcambiobs;

						$this->db->insert('itotin', $data);

						$mSQL  = "UPDATE banc SET proxch=LPAD(COALESCE(proxch,0)+1,12,'0') WHERE codbanc='$recibe'";
						$this->db->query($mSQL);

				}


		}else{
			$saldobanco = $this->datasis->dameval("SELECT saldo FROM banc WHERE codbanc='$envia'");
			$numerot = $this->datasis->fprox_numero('notiot');
			if($difcambiobs>0){
			$mSQL  = "UPDATE bmov SET /*monto=monto+$difcambiobs,*/ comision=$difcambiobs,enlace='GANANCIA' WHERE codbanc='$envia' AND transac=$transac";
				$this->db->query($mSQL);

					$data=array();
						$data['tipo_doc']  = 'OT';
						//$data['tipo_doc']  = $tipodocu;
						$data['numero']    = $numerot;
						$data['fecha']     = $fecha;
						$data['orden']     = '';
						$data['cod_cli']   = 'DIFCA';
						$data['rifci']     = $rifci;
						$data['nombre']    = 'DIFERENCIA CAMBIO/ACT FINANCI.';
						$data['direc']     = '';
						$data['dire1']     ='';
						$data['totals']    = $difcambiobs;
						$data['iva']       = 0;
						$data['totalg']    = $difcambiobs;
						$data['vence']     = $fecha;
						$data['observa1']  = 'DIFERENCIA EN CAMBIO';
						$data['observa2']  = '';
						$data['transac']   = $transac;
						$data['usuario']   = $this->session->userdata('usuario');
						$data['estampa']   =  date('Y-m-d');
						$data['hora']      =  date('H:i:s');
						$data['nfiscal']   = '';
						$data['maqfiscal'] = '';

						$data['montasa']   = 0;
						$data['monredu']   = 0;
						$data['monadic']   = 0;
						$data['tasa']      = 0;
						$data['reducida']  = 0;
						$data['sobretasa'] = 0;
						$data['exento']    = 0;
						$data['sucu']      = '';
						$data['depto']     = '';
						$data['libro']     = 'S';
						$data['reduiva']   = 0;
						$data['rebamonto'] = 0;

						$this->db->insert('otin', $data);


						$data=array();
						$data['tipo_doc'] = 'OT';
						$data['numero']   = $numerot;
						$data['codigo']   = 'DIFCA';
						$data['descrip']  = 'DIFERENCIA CAMBIO/ACT FINANCI.';
						$data['transac']  = $transac;
						$data['usuario']   = $this->session->userdata('usuario');
						$data['estampa']   =  date('Y-m-d');
						$data['hora']      =  date('H:i:s');
						$data['cantidad'] = 1;
						$data['larga']    = '';

						$data['precio']   = $difcambiobs;
						$data['impuesto'] = 0;
						$data['importe']  = $difcambiobs;

						$this->db->insert('itotin', $data);

						$mSQL  = "UPDATE banc SET proxch=LPAD(COALESCE(proxch,0)+1,12,'0') WHERE codbanc='$envia'";
						$this->db->query($mSQL);
			}else if($difcambiobs<0){
					$valor = (is_null($numeroe) ? 0 : $numeroe) + 1;
					$resultado = str_pad($valor, 12, '0', STR_PAD_LEFT);

							$mSQL  = "UPDATE bmov SET /*monto=monto+$difcambiobs,*/ comision=$difcambiobs*-1,enlace='PERDIDA' WHERE codbanc='$envia' AND transac=$transac";
					$this->db->query($mSQL);



					//Graba en gser
					$data=array();
					$data['fecha']      = $fecha;
					$data['numero']     = $ndnumero;
					$data['proveed']    = 'CM';
					$data['nombre']     = 'CAMBIO MONETARIO';
					$data['vence']      = $fecha;
					$data['totpre']     = $difcambiobs*(-1);
					$data['totiva']     = 0;
					$data['totbruto']   = $difcambiobs*(-1);
					$data['reten']      = 0;
					$data['totneto']    = $difcambiobs*(-1);
					$data['codb1']      = $envia;
					$data['tipo1']      = $tipoe;
					$data['monto1']    = $montobe;
					$data['credito']    = 0;
					$data['tipo_doc']   = 'RE';
					$data['orden']      = '';
					$data['anticipo']   = 0;
					$data['benefi']     = $cambista;
					$data['mdolar']     = 0;
					$data['usuario']    = $this->session->userdata('usuario');
					$data['estampa']    = date('Y-m-d');
					$data['hora']       = date('H:i:s');
					$data['transac']    = $transac;
					$data['preten']     = '';
					$data['creten']     = '';
					$data['breten']     = '';
					$data['huerfano']   = '';
					$data['reteiva']    = 0;
					$data['nfiscal']    = 0;
					$data['afecta']     = '';
					$data['fafecta']    = '';
					$data['ffactura']   = '';
					$data['cajachi']    = 'N';
					$data['montasa']    = 0;
					$data['monredu']    = 0;
					$data['monadic']    = 0;
					$data['tasa']       = 0;
					$data['reducida']   = 0;
					$data['sobretasa']  = 0;
					$data['exento']     = 0;
					$data['compra']     = '';
					$data['serie']      = $ndnumero;
					$data['reteica']    = 0;
					$data['retesimple'] = 0;
					$data['negreso']    = 0;
					$data['ncausado']   = $ndnumero;
					$data['tipo_or']    = '';
					$data['cargaidb']   = 'N';

					$this->db->insert('gser', $data);

					//Graba en gitser
					$data=array();
					$data['fecha']      = $fecha;
					$data['numero']     = $ndnumero;
					$data['proveed']    = 'CM';
					$data['codigo']     = 'GFDCFI';
					$data['descrip']    = 'DIFERENCIA / CAMBIO FINANCIERA';
					$data['precio']     = $difcambiobs*(-1);
					$data['iva']        = 0;
					$data['importe']    = $difcambiobs*(-1);
					$data['unidades']   = '';
					$data['fraccion']   = '';
					$data['almacen']    = '';
					$data['sucursal']   = '01';
					$data['departa']    = '98';
					$data['transac']    = $transac;
					$data['usuario']    = $this->session->userdata('usuario');
					$data['estampa']    = date('Y-m-d');
					$data['hora']       = date('H:i:s');
					$data['huerfano']   = '';
					$data['rif']        = '';
					$data['proveedor']  = '';
					$data['numfac']     = '';
					$data['fechafac']   = $fecha;
					$data['nfiscal']    = '';
					$data['feprox']     = '';
					$data['dacum']      = '';
					$data['residual']   = '';
					$data['vidau']      = '';
					$data['montasa']    = '';
					$data['monredu']    = '';
					$data['monadic']    = '';
					$data['tasa']       = '';
					$data['reducida']   = '';
					$data['sobretasa']  = '';
					$data['exento']     = 0;
					$data['reteica']    = 0;

					$this->db->insert('gitser', $data);
					$mSQL  = "UPDATE banc SET proxch=LPAD(COALESCE(proxch,0)+1,12,'0') WHERE codbanc='$envia'";
						$this->db->query($mSQL);
			}
		}






		logusu('bcaj',"Camvio Monetari de caja ${numero} creada");



		return ($error==0) ? true : false;
	}


	function _transferencaj($fecha,$monto,$envia,$recibe,$auto=false,$numeror=null,$numeroe=null,$tipoe='ND',$moneda,$concepto=null, $benefi=null,$tipor){
		if($monto<=0) return true;

		$numero  = $this->datasis->fprox_numero('nbcaj');
		$transac = $this->datasis->fprox_numero('ntransa');

		$_numeroe= $this->datasis->banprox($envia);
		$_numeror= $this->datasis->banprox($recibe);

		if (empty($numeroe))
			$numeroe=($_numeroe===false)? str_pad($numeroe, 12, '0', STR_PAD_LEFT): $_numeroe;
		else
			$numeroe = str_pad($numeroe, 12, '0', STR_PAD_LEFT);


		if (empty($numeror)){
			$numeror = ($_numeror===false)? str_pad($numeror, 12, '0', STR_PAD_LEFT): $_numeror;
		}else{
			$numeror = str_pad($numeror, 12, '0', STR_PAD_LEFT);
		}
		$montod=0;
		$dolarhoy = $this->datasis->tasadolarfecha($fecha);
		if($moneda=='USD'){

			$montobs = $monto*$dolarhoy;
			$montod=$monto;
		}else{

			$montobs=$monto;
			$montod=$monto/$dolarhoy;
		}
		$sp_fecha= str_replace('-','',$fecha);
		if(empty($concepto))
			$concepto= 'TRANSFERENCIAS ENTRE CAJA '.$envia.' A '.$recibe;
		$tipor   = ($tipoe=='ND') ? 'NC': 'DE';
		$error   = 0;
		$this->bcajnumero=$numero;

		$mSQL='SELECT codbanc,numcuent,tbanco,banco,saldo FROM banc WHERE codbanc IN ('.$this->db->escape($envia).','.$this->db->escape($recibe).')';
		$query = $this->db->query($mSQL);
		$infbanc=array();
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$infbanc[$row->codbanc]['numcuent']=$row->numcuent;
				$infbanc[$row->codbanc]['tbanco']  =$row->tbanco;
				$infbanc[$row->codbanc]['banco']   =$row->banco;
				$infbanc[$row->codbanc]['saldo']   =$row->banco;
			}
		}

		$data=array(
			'tipo'    => 'TR',
			'fecha'   => $fecha,
			'numero'  => $numero,
			'transac' => $transac,
			'usuario' => $this->session->userdata('usuario'),
			'envia'   => $envia,
			'tipoe'   => $tipoe,
			'numeroe' => $numeroe,
			'bancoe'  => $infbanc[$envia]['banco'],
			'recibe'  => $recibe,
			'tipor'   => $tipor,
			'numeror' => $numeror,
			'bancor'  => $infbanc[$recibe]['banco'],
			'concepto'=> $concepto,
			'concep2' => ($auto)? 'AUTOTRANFER' : '',
			'benefi'  => $benefi,
			'boleta'  => '',
			'precinto'=> '',
			'comprob' => '',
			'totcant' => '',
			'status'  => '',
			'estampa' => date('Ymd'),
			'hora'    => date('H:i:s'),
			'deldia'  => $fecha,
			'tarjeta' => 0,
			'tdebito' => 0,
			'cheques' => 0,
			'efectivo'=> $montobs,
			'comision'=> 0,
			'islr'    => 0,
			'monto'   => $montobs,
			'montod'   => $montod,
			'tipor'   => $tipor,
		);

		$sql=$this->db->insert_string('bcaj', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }else{ $this->bcaj_id=$this->db->insert_id(); }

		//Crea el egreso en el banco
		$this->datasis->actusal($envia,$sp_fecha, (-1)*$monto);

		//Saldos de bancos
		$saldobanco = $this->datasis->dameval("SELECT saldo FROM banc WHERE codbanc='$envia'");

		$data=array();
		$data['codbanc']  = $envia;
		$data['numcuent'] = $infbanc[$envia]['numcuent'];
		$data['banco']    = $infbanc[$envia]['banco'];
		//$data['saldo']    = $infbanc[$envia]['saldo'];
		$data['saldo']    = $saldobanco;
		$data['tipo_op']  = $tipoe;
		$data['numero']   = $numeroe;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'TRANS';
		$data['monto']    = $montobs;
		$data['montod']    = $montod;
		$data['concepto'] = $concepto;
		$data['concep2']  = '';
		$data['transac']  = $transac;
		$data['usuario']  = $this->session->userdata('usuario');
		$data['estampa']  = date('Ymd');
		$data['hora']     = date('H:i:s');
		$data['benefi']   = '-';
		if($tipoe == 'CH') $data['benefi'] = $benefi;
		$data['moneda']   = $moneda;
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }

		//Crea el ingreso la otra caja
		$this->datasis->actusal($recibe,$sp_fecha, $monto);

		//Saldos de bancos
		$saldobanco = $this->datasis->dameval("SELECT saldo FROM banc WHERE codbanc='$recibe'");

		$data=array();
		$data['codbanc']  = $recibe;
		$data['numcuent'] = $infbanc[$recibe]['numcuent'];
		$data['banco']    = $infbanc[$recibe]['banco'];
		//$data['saldo']    = $infbanc[$recibe]['saldo'];
		$data['saldo']    = $saldobanco;
		$data['tipo_op']  = $tipor;
		$data['numero']   = $numeror;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'TRANS';
		$data['monto']    = $montobs;
		$data['montod']    = $montod;
		$data['concepto'] = $concepto;
		$data['concep2']  = '';
		$data['transac']  = $transac;
		$data['usuario']  = $this->session->userdata('usuario');
		$data['estampa']  = date('Ymd');
		$data['hora']     = date('H:i:s');
		$data['benefi']   = '-';
		if($tipor == 'CH') $data['benefi'] = $benefi;
		$data['moneda']   = $moneda;
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }
		logusu('bcaj',"Transferencia de caja ${numero} creada");

		//**************************************************
		//Para anexos
		//
		$mSQL = "
		UPDATE sfpa aa JOIN
		(
			SELECT a.numero
			FROM anexos AS a JOIN sfpa AS b ON a.numero=b.numero
		) bb
		ON aa.numero=bb.numero
		SET aa.deposito='$transac'
		WHERE aa.tipo = 'RD'
		";
		$this->db->query($mSQL);



		//actualiza tipo retiro efectivo
		$mSQL1 = "UPDATE bcaj SET  tipo = 'RT' WHERE concepto LIKE '%RETIRO EFECTIVO%' AND transac= '$transac'";
		$this->db->query($mSQL1);

		//
		//**************************************************

		return ($error==0) ? true : false;
	}

	##############################
	# GUARDADO DEPOSITO EN BANCO #
	##############################
		function _transferendepefe($fecha, $efectivo, $cheque,$efectivod,$chequesd, $envia, $recibe, $numeror){
		$monto=$efectivo+$cheque;
		$montod=$efectivod+$chequesd;

		if($monto<=0) return true;
		if(empty($numeror)){
            $numero = $this->datasis->fprox_numero('nbcaj');
		}else{
            $numero = $numeror;
		}
		$transac= $this->datasis->fprox_numero('ntransa');
		$numeroe= $this->datasis->banprox($envia);
		$numeroe = str_pad($numeroe, 12, '0', STR_PAD_LEFT);
		$usuario = $this->secu->usuario();
		$estampa = date('Y-m-d');
		$hora    = date('H:i:s');
		$benefi  = trim($this->datasis->traevalor('TITULO1'));

		$sp_fecha= str_replace('-','',$fecha);
		$error  = 0;
		$this->bcajnumero=$numero;

		$mSQL='SELECT codbanc,numcuent,tbanco,banco,saldo,moneda FROM banc WHERE codbanc IN ('.$this->db->escape($envia).','.$this->db->escape($recibe).')';
		$query = $this->db->query($mSQL);
		$infbanc=array();
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$infbanc[$row->codbanc]['numcuent']=$row->numcuent;
				$infbanc[$row->codbanc]['tbanco']  =$row->tbanco;
				$infbanc[$row->codbanc]['banco']   =$row->banco;
				$infbanc[$row->codbanc]['saldo']   =$row->saldo;
				$infbanc[$row->codbanc]['moneda']   =$row->moneda;
			}
		}

		$data=array(
			'tipo'    => 'DE',
			'fecha'   => $fecha,
			'numero'  => $this->datasis->fprox_numero('nbcaj'), //str_pad($numero, 12, '0', STR_PAD_LEFT),
			'transac' => $transac,
			'usuario' => $usuario,
			'envia'   => $envia,
			'tipoe'   => 'ND',
			'numeroe' => $numeroe,
			'bancoe'  => $infbanc[$envia]['banco'],
			'recibe'  => $recibe,
			'tipor'   => 'DE',
			'numeror' => str_pad($numeror, 12, '0', STR_PAD_LEFT), //$numeror,
			'bancor'  => $infbanc[$recibe]['banco'],
			'concepto'=> 'DEPOSITO DE CAJA '.$envia.' A BANCO '.$recibe,
			'concep2' => '',
			'benefi'  => $benefi,
			'boleta'  => '',
			'precinto'=> '',
			'comprob' => '',
			'totcant' => '',
			'status'  => 'C',
			'estampa' => $estampa,
			'hora'    => $hora,
			'deldia'  => $fecha,
			'tarjeta' => 0,
			'tdebito' => 0,
			'cheques' => $cheque,
			'efectivo'=> $efectivo,
			'comision'=> 0,
			'islr'    => 0,
			'monto'   => $monto,
			'montod'   => $montod,
		);

		$sql=$this->db->insert_string('bcaj', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }else{ $this->bcaj_id=$this->db->insert_id(); }

		//Crea el egreso en el banco
		$this->datasis->actusal($envia,$sp_fecha, (-1)*$monto);

		$data=array();
		$data['codbanc']  = $envia;
		$data['numcuent'] = $infbanc[$envia]['numcuent'];
		$data['banco']    = $infbanc[$envia]['banco'];
		$data['saldo']    = $infbanc[$envia]['saldo'];
		$data['tipo_op']  = 'ND';
		$data['numero']   = $numeroe;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'CAJAS';
		$data['nombre']   = 'DEPOSITO DESDE CAJA';
		$data['monto']    = $monto;
		$data['concepto'] = 'DEPOSITO DE CAJA '.$envia.' A BANCO '.$recibe;
		$data['concep2']  = '';
		$data['transac']  = $transac;
		$data['usuario']  = $usuario;
		$data['estampa']  = $estampa;
		$data['hora']     = $hora;
		$data['benefi']   = '-';
		$data['comprob']  = $numero;
			$data['moneda']   = $infbanc[$envia]['moneda'];
		$data['montod']    = $montod;

		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }

		//Crea el ingreso la otra caja
		$this->datasis->actusal($recibe,$sp_fecha, $monto);

		$data=array();
		$data['codbanc']  = $recibe;
		$data['numcuent'] = $infbanc[$recibe]['numcuent'];
		$data['banco']    = $infbanc[$recibe]['banco'];
		$data['saldo']    = $infbanc[$recibe]['saldo'];
		$data['tipo_op']  = 'DE';
		//$data['numero']   = $numeror;
		$data['numero']   = str_pad($numeror, 12, '0', STR_PAD_LEFT);;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['bruto']    = 0;
		$data['comision'] = 0;
		$data['impuesto'] = 0;
		$data['codcp']    = 'CAJAS';
		$data['nombre']   = 'DEPOSITO DESDE CAJA';
		$data['monto']    = $monto;
		$data['montod']    = $montod;

		$data['concepto'] = 'DEPOSITO DE CAJA '.$envia.' A BANCO '.$recibe;
		$data['concep2']  = '';
		$data['transac']  = $transac;
		$data['usuario']  = $usuario;
		$data['estampa']  = $estampa;
		$data['hora']     = $hora;
		$data['benefi']   = '-';
		$data['documen']  = $numero;
		$data['comprob']  = $numero;
			$data['moneda']   = $infbanc[$recibe]['moneda'];
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }
		logusu('bcaj',"Transferencia de caja ${numero} creada");
		return ($error==0) ? true : false;
	}

	#########################################
	# GUARDADO DE CONSIGNACION PAGO TARJETA #
	#########################################
	function _transferendeptar($fecha,$envia,$recibe,$monto,$tccomi,$islr,$neto,$monto2,$tdcomi,$islr2,$neto2,$totamonto,$totacomi,$totaislr,$totaneto,$numeroe,$tipoe,$moneda,$concepto,$benefi,$tipo,$comprob,$formaca){

		$tarjeta = floatval($monto);
		$tdebito = floatval($monto2);
		$monto=$monto+$monto2;
		if($monto<=0) return true;
		$mess    = date("m");
		$anoo    = date("Y");

		$numeros = $anoo.$mess.$this->datasis->fprox_numero('nbcaj2',-4);
		$numeror = str_pad($numeros, 12,'0', STR_PAD_RIGHT);
		$numero  = $this->datasis->fprox_numero('nbcaj');
		$transac = $this->datasis->fprox_numero('ntransa');
		$numeroe = $this->datasis->banprox($envia);
		$dbrecibe= $this->db->escape($recibe);
		$sp_fecha= str_replace('-','',$fecha);
		$usuario = $this->secu->usuario();
		$estampa = date('Y-m-d');
		$hora    = date('H:i:s');
		$error   = 0;
		$this->bcajnumero=$numero;
		$moneda  = 'VES';

		$rowtban = $this->datasis->damerow("SELECT b.formaca, b.tipotra, b.debito, b.cod_banc FROM banc AS a JOIN tban AS b ON a.tbanco=b.cod_banc WHERE a.codbanc = ${dbrecibe}");
		$formaca 		= $rowtban['formaca'];
		$tipotra 		= $rowtban['tipotra'];
		$idbbanc 		= $rowtban['debito'];
		$tbancod_banc 	= $rowtban['cod_banc'];

		$mSQL='SELECT codbanc,numcuent,tbanco,banco,saldo,codprv,gastocom,depto,moneda FROM banc WHERE codbanc IN ('.$this->db->escape($envia).','.$this->db->escape($recibe).')';
		$query = $this->db->query($mSQL);
		$infbanc=array();
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$infbanc[$row->codbanc]['numcuent' ]=$row->numcuent;
				$infbanc[$row->codbanc]['tbanco']   =$row->tbanco;
				$infbanc[$row->codbanc]['banco']    =$row->banco;
				$infbanc[$row->codbanc]['saldo']    =$row->saldo;
				$infbanc[$row->codbanc]['codprv']   =$row->codprv;
				$infbanc[$row->codbanc]['gastocom'] =$row->gastocom;
				$infbanc[$row->codbanc]['depto']    =$row->depto;
				$infbanc[$row->codbanc]['moneda']   =$row->moneda;
			}
		}

		if($idbbanc > 0 && $tccomi+$tdcomi > 0){
			//$this->datasis->cargaidb($tbancod_banc, $fecha, $monto, $mnumche='', $transac, $benefi = '');
			$this->datasis->cargaidb_bcaj($recibe, $fecha, $tccomi+$tdcomi, $numeroe, $transac, $benefi);
		}

		$data=array(
			'tipo'    => 'DE',
			'fecha'   => $fecha,
			'numero'  => $numero,
			'transac' => $transac,
			'envia'   => $envia,
			'tipoe'   => 'ND',
			'numeroe' => $numeroe,
			'bancoe'  => $infbanc[$envia]['banco'],
			'recibe'  => $recibe,
			//'tipor'   => $tipo,
			'tipor'   => $tipotra,
			'numeror' => $numeror,
			'bancor'  => $infbanc[$recibe]['banco'],
			'concepto'=> 'DEP/TARJETAS DE CAJA '.$envia.' A BANCO '.$recibe,
			'concep2' => '',
			'benefi'  => $this->datasis->traevalor('TITULO1'),
			'boleta'  => '',
			'precinto'=> '',
			'comprob' => '',
			'totcant' => 0,
			'status'  => 'C',
			'usuario' => $usuario,
			'estampa' => $estampa,
			'hora'    => $hora,
			'deldia'  => $fecha,
			'tarjeta' => $tarjeta,
			'tdebito' => $tdebito,
			'comprob' => $comprob,
			'cheques' => 0,
			'efectivo'=> 0,
			'comision'=> $tccomi+$tdcomi,
			'islr'    => $islr+$islr2,
			'monto'   => $tarjeta+$tdebito-$tccomi-$tdcomi-$islr,
			'formaca' => $formaca
		);
		$sql=$this->db->insert_string('bcaj', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }else{ $this->bcaj_id=$this->db->insert_id(); }

		//Crea el egreso en el banco
		$data=array();
		$data['codbanc']  = $envia;
		$data['numcuent'] = $infbanc[$envia]['numcuent'];
		$data['banco']    = $infbanc[$envia]['banco'];
		$data['saldo']    = $infbanc[$envia]['saldo'];
		$data['tipo_op']  = 'ND';
		$data['numero']   = $numeroe;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'CAJAS';
		$data['nombre']   = 'DEPOSITO DESDE CAJA';
		$data['monto']    = $tarjeta+$tdebito;
		$data['concepto'] = 'DEP/TARJETAS DE CAJA '.$envia.' A BANCO '.$recibe;
		$data['concep2']  = '';
		$data['comprob']  = $numero;
		$data['transac']  = $transac;
		$data['usuario']  = $usuario;
		$data['comprob']  = $comprob;
		$data['estampa']  = $estampa;
		$data['hora']     = $hora;
		$data['moneda']   = $infbanc[$envia]['moneda'];
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }

		$this->datasis->actusal($envia,$sp_fecha, (-1)*$data['monto']);

		//Crea el ingreso la otra caja

		$data=array();
		$data['codbanc']  = $recibe;
		$data['numcuent'] = $infbanc[$recibe]['numcuent'];
		$data['banco']    = $infbanc[$recibe]['banco'];
		$data['saldo']    = $infbanc[$recibe]['saldo'];
		$data['tipo_op']  = 'NC';
		$data['numero']   = $numeror;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'CAJAS';
		$data['comision'] = $tccomi+$tdcomi;
		$data['impuesto'] = $islr;
		if($formaca=='SEMI'){
			$data['monto']    = ($tarjeta+$tdebito)-$islr;
		}else{
			$data['monto']    = ($formaca=='NETO')?  $tarjeta+$tdebito-$islr-$tccomi-$tdcomi : $tarjeta+$tdebito ;
		}
		$data['nombre']   = 'DEPOSITO DESDE CAJA';
		$data['concepto'] = 'DEP/TARJETAS DE CAJA '.$envia.' A BANCO '.$recibe;;
		$data['concep2']  = '';
		$data['bruto']    = $tarjeta;
		$data['comprob']  = $numero;
		$data['documen']  = $numero;
		$data['transac']  = $transac;
		$data['usuario']  = $usuario;
		$data['estampa']  = $estampa;
		$data['comprob']  = $comprob;
		$data['hora']     = $hora;
		$data['moneda']   = $infbanc[$recibe]['moneda'];
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }

		$this->datasis->actusal($recibe,$sp_fecha, $data['monto']);
		//$mSQL='CALL sp_actusal('.$this->db->escape($recibe).",'$sp_fecha',$data[monto])";
		//$ban=$this->db->simple_query($mSQL);
		//if($ban==false){ memowrite($mSQL,'bcaj'); $error++; }

		if($tccomi+$tdcomi>0){
			if($formaca=='BRUTO'){
				$data=array();
				$data['codbanc']  = $recibe;
				$data['numcuent'] = $infbanc[$recibe]['numcuent'];
				$data['banco']    = $infbanc[$recibe]['banco'];
				$data['saldo']    = $infbanc[$recibe]['saldo'];
				$data['tipo_op']  = 'ND';
				$data['numero']   = 'C'.substr($numeror,1);
				$data['fecha']    = $fecha;
				$data['clipro']   = 'O';
				$data['codcp']    = 'CAJAS';
				$data['comision'] = $tccomi+$tdcomi;
				$data['impuesto'] = $islr;
				$data['monto']    = $tccomi+$tdcomi;
				$data['nombre']   = 'COMISION POR TC/TD';
				$data['concepto'] = 'COMISION POR TC/TD';
				$data['concep2']  = '';
				$data['bruto']    = $tarjeta;
				$data['comprob']  = $numero;
				$data['documen']  = $numero;
				$data['transac']  = $transac;
				$data['usuario']  = $usuario;
				$data['estampa']  = $estampa;
				$data['comprob']  = $comprob;
				$data['hora']     = $hora;
				$data['moneda']   = $infbanc[$recibe]['moneda'];
				$sql=$this->db->insert_string('bmov', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'bcaj'); $error++; }
			}

			if($formaca=='SEMI'){
				$data=array();
				$data['codbanc']  = $recibe;
				$data['numcuent'] = $infbanc[$recibe]['numcuent'];
				$data['banco']    = $infbanc[$recibe]['banco'];
				$data['saldo']    = $infbanc[$recibe]['saldo'];
				$data['tipo_op']  = 'ND';
				$data['numero']   = 'C'.substr($numeror,1);
				$data['fecha']    = $fecha;
				$data['clipro']   = 'O';
				$data['codcp']    = 'CAJAS';
				$data['comision'] = $tccomi+$tdcomi;
				$data['impuesto'] = $islr;
				$data['monto']    = $tccomi+$tdcomi;
				$data['nombre']   = 'COMISION POR TARJETAS '.$infbanc[$recibe]['banco'];
				$data['concepto'] = 'COMISION POR TARJETAS '.$infbanc[$recibe]['banco'];
				$data['concep2']  = '';
				$data['bruto']    = $tarjeta;
				$data['comprob']  = $numero;
				$data['documen']  = $numero;
				$data['transac']  = $transac;
				$data['usuario']  = $usuario;
				$data['estampa']  = $estampa;
				$data['comprob']  = $comprob;
				$data['hora']     = $hora;
				$data['moneda']   = $infbanc[$recibe]['moneda'];
				$sql=$this->db->insert_string('bmov', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'bcaj'); $error++; }
			}

			$data=array();
			$data['fecha']    = $fecha;
			$data['numero']   = 'CTC'.substr($numero,-5);
			$data['proveed']  = $infbanc[$recibe]['codprv'];
			$data['nombre']   = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$this->db->escape($infbanc[$recibe]['codprv']));
			$data['vence']    = $fecha;
			$data['totpre']   = $tdcomi+$tccomi;
			$data['totiva']   = 0;
			$data['totbruto'] = $tdcomi+$tccomi;
			$data['reten']    = 0;
			$data['totneto']  = $tdcomi+$tccomi;
			$data['codb1']    = $envia;
			$data['cheque1']  = $numeroe;
			$data['tipo1']    = 'D';
			$data['monto1']   = $tdcomi+$tccomi;
			$data['codb2']    = '';
			$data['tipo2']    = '';
			$data['cheque2']  = '';
			$data['comprob2'] = '';
			$data['monto2']   = 0;
			$data['codb3']    = '';
			$data['tipo3']    = '';
			$data['cheque3']  = '';
			$data['comprob3'] = '';
			$data['monto3']   = 0;
			$data['credito']  = 0;
			$data['anticipo'] = 0;
			$data['orden']    = '';
			$data['tipo_doc'] = 'RE';
			$data['transac']  = $transac;
			$data['usuario']  = $usuario;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$sql=$this->db->insert_string('gser', $data);
			$ban=$this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'bcaj'); $error++; }

			$data=array();
			$data['fecha']    = $fecha;
			$data['numero']   = 'CTC'.substr($numero,-5);
			$data['proveed']  = $infbanc[$recibe]['codprv'];
			$data['codigo']   = $infbanc[$recibe]['gastocom'];
			$data['descrip']  = 'COMISION POR TARJETAS '.$infbanc[$recibe]['banco'];
			$data['precio']   = $tdcomi+$tccomi;
			$data['iva']      = 0;
			$data['importe']  = $tdcomi+$tccomi;
			$data['unidades'] = 0;
			$data['fraccion'] = 0;
			$data['almacen']  = '';
			$data['departa']  = $infbanc[$recibe]['depto'];
			$data['sucursal'] = ' ';
			$data['transac']  = $transac;
			$data['usuario']  = $usuario;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$sql=$this->db->insert_string('gitser', $data);
			$ban=$this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'bcaj'); $error++; }
		}

		if($islr>0){
			if($formaca=='BRUTO'){
				$data=array();
				$data['codbanc']  = $recibe;
				$data['numcuent'] = $infbanc[$recibe]['numcuent'];
				$data['banco']    = $infbanc[$recibe]['banco'];
				$data['saldo']    = $infbanc[$recibe]['saldo'];
				$data['tipo_op']  = 'ND';
				$data['numero']   = 'R'.substr($numeror,1);
				$data['fecha']    = $fecha;
				$data['clipro']   = 'O';
				$data['codcp']    = 'CAJAS';
				$data['comision'] = $tdcomi+$tccomi;
				$data['impuesto'] = $islr;
				$data['monto']    = $islr;
				$data['nombre']   = 'RETENCION DE ISLR POR TC';
				$data['concepto'] = 'RETENCION DE ISLR POR TC';
				$data['concep2']  = '';
				$data['bruto']    = $tarjeta;
				$data['comprob']  = $numero;
				$data['documen']  = $numero;
				$data['transac']  = $transac;
				$data['usuario']  = $usuario;
				$data['estampa']  = $estampa;
				$data['hora']     = $hora;
				$data['moneda']   = $infbanc[$recibe]['moneda'];
				$sql=$this->db->insert_string('bmov', $data);
				$ban=$this->db->simple_query($sql);
				if($ban==false){ memowrite($sql,'bcaj'); $error++; }
			}
			$nccli = 'I'.$this->datasis->fprox_numero('ncint',-1); //$this->datasis->fprox_numero('nccli');
			$nsmov = $this->datasis->fprox_numero('nsmov');
			$ff    = str_replace('-','',$fecha);
			$udia  = days_in_month(substr($ff,0,4),substr($ff,4,2));

			$data=array();
			$data['cod_cli']  = 'RETED';
			$data['nombre']   = 'RETENCION I.S.L.R. TDC/BANCOS';
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $nccli;
			$data['fecha']    = $fecha;
			$data['monto']    = $islr;
			$data['impuesto'] = 0;
			$data['vence']    = substr($ff,0,6).$udia;
			$data['tipo_ref'] = 'DC';
			$data['num_ref']  = '';
			$data['observa1'] = 'RET/ISLR TC POR DEP '.$infbanc[$recibe]['banco'];
			$data['observa2'] = '';
			$data['control']  = $nsmov;
			$data['transac']  = $transac;
			$data['usuario']  = $usuario;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$sql=$this->db->insert_string('smov', $data);
			$ban=$this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'bcaj'); $error++; }
		}

		logusu('bcaj',"Transferencia de caja ${numero} creada");
		return ($error==0) ? true : false;
	}


	//Metodo para las tranferencias por deposito
	function _transferendep($fecha,$tarjeta,$tdebito,$cheque,$efectivo,$comision,$islr,$envia,$recibe,$moneda='Bs'){
		if($monto<=0) return true;
		$numero  = $this->datasis->fprox_numero('nbcaj');
		$transac = $this->datasis->fprox_numero('ntransa');
		$numeroe = $this->datasis->banprox($envia);
		$numeror = $this->datasis->banprox($recibe);
		$sp_fecha= str_replace('-','',$fecha);
		$error   = 0;
		$this->bcajnumero=$numero;

		$mSQL='SELECT codbanc,numcuent,tbanco,banco,saldo FROM banc WHERE codbanc IN ('.$this->db->escape($envia).','.$this->db->escape($recibe).')';
		$query = $this->db->query($mSQL);
		$infbanc=array();
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$infbanc[$row->codbanc]['numcuent']=$row->numcuent;
				$infbanc[$row->codbanc]['tbanco']  =$row->tbanco;
				$infbanc[$row->codbanc]['banco']   =$row->banco;
				$infbanc[$row->codbanc]['saldo']   =$row->banco;
			}
		}

		$monto = $tarjeta+$tdebito+$cheques-$comision-$islr;
		$data=array(
			'tipo'    => 'DE',
			'fecha'   => $fecha,
			'numero'  => $numero,
			'transac' => $transac,
			'usuario' => $this->session->userdata('usuario'),
			'envia'   => $edit->envia->newValue,
			'tipoe'   => 'ND',
			'numeroe' => $numeroe,
			'bancoe'  => $infbanc[$envia]['banco'],
			'recibe'  => $edit->recibe->newValue,
			'tipor'   => 'DE',
			'numeror' => $numeror,
			'bancor'  => $infbanc[$recibe]['banco'],
			'concepto'=> 'DEPOSITO ENTRE '.$envia.' A '.$recibe,
			'concep2' => '',
			'benefi'  => '',
			'boleta'  => '',
			'precinto'=> '',
			'comprob' => '',
			'totcant' => '',
			'status'  => 'C',
			'deldia'  => $fecha,
			'tarjeta' => $edit->tarjeta->newValue,
			'tdebito' => $edit->tdebito->newValue,
			'cheques' => $edit->cheques->newValue,
			'efectivo'=> $edit->efectivo->newValue,
			'comision'=> $edit->comision->newValue,
			'islr'    => $edit->islr->newValue,
			'monto'   => $monto,
			'estampa' => date('Ymd'),
			'hora'    => date('H:i:s'),
		);

		$sql=$this->db->insert_string('bcaj', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }else{ $this->bcaj_id=$this->db->insert_id(); }

		//Crea el egreso en el banco

		$this->datasis->actusal($envia,$sp_fecha, (-1)*$monto);

		$data=array();
		$data['codbanc']  = $envia;
		$data['numcuent'] = $infbanc[$envia]['numcuent'];
		$data['banco']    = $infbanc[$envia]['banco'];
		$data['saldo']    = $infbanc[$envia]['saldo'];
		$data['tipo_op']  = 'ND';
		$data['numero']   = $numeroe;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'CAJAS';
		$data['monto']    = $monto;
		$data['concepto'] = 'DEPOSITO ENTRE CAJA '.$envia.' A '.$recibe;
		$data['concep2']  = '';
		$data['transac']  = $transac;
		$data['usuario']  = $this->session->userdata('usuario');
		$data['estampa']  = date('Ymd');
		$data['hora']     = date('H:i:s');
		$data['benefi']   = '-';
		$data['moneda']   = $moneda;
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }

		//Crea el ingreso la otra caja
		$this->datasis->actusal($recibe,$sp_fecha, $monto);

		$data=array();
		$data['codbanc']  = $recibe;
		$data['numcuent'] = $infbanc[$recibe]['numcuent'];
		$data['banco']    = $infbanc[$recibe]['banco'];
		$data['saldo']    = $infbanc[$recibe]['saldo'];
		$data['tipo_op']  = 'DE';
		$data['numero']   = $numeror;
		$data['fecha']    = $fecha;
		$data['clipro']   = 'O';
		$data['codcp']    = 'CAJAS';
		$data['monto']    = $monto;
		$data['concepto'] = 'DEPOSITO ENTRE CAJA '.$envia.' A '.$recibe;
		$data['concep2']  = '';
		$data['transac']  = $transac;
		$data['usuario']  = $this->session->userdata('usuario');
		$data['estampa']  = date('Ymd');
		$data['hora']     = date('H:i:s');
		$data['benefi']   = '-';
		$data['moneda']   = $moneda;
		$sql=$this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){ memowrite($sql,'bcaj'); $error++; }
		return ($error==0) ? true : false;
	}

	function _montoautotranf($caja,$fecha){
		$dbfecha=$this->db->escape($fecha);
		$dbcaja =$this->db->escape($caja);
		$mSQL="SELECT SUM(IF(tipo_op IN ('NC','DE'),1,-1)*monto) AS monto FROM bmov WHERE codbanc=${dbcaja} AND fecha=${dbfecha} AND anulado='N'";
		$monto=$this->datasis->dameval($mSQL);
		return (empty($monto))? 0 : $monto;
	}

	function chnumeror($numero){
		$dbcodban=$this->db->escape($this->input->post('recibe'));
		$tipo=$this->datasis->dameval("SELECT TRIM(tbanco) AS v FROM banc WHERE codbanc=${dbcodban}");
		$tipor=$this->db->escape($this->input->post('tipoe'));

		if($tipo!='CAJ' && $tipor=='CH'){
			if(empty($numero)){
				$this->validation->set_message('chnumeror', 'Cuando el que recibe es un banco es obligatorio el número de deposito');
				return false;
			}

			$dbtipor = $this->db->escape($this->input->post('tipor'));

			$pnumche  = str_replace('\'','',$numero);
			$pnumche  = str_replace('"','',$pnumche);
			$pnumche  = str_replace('`','',$pnumche);
			$pnumche  = preg_quote($pnumche);
			$dbnumche = preg_replace('/^0+/', '',trim($pnumche));

			$mSQL = "SELECT COUNT(*) AS cana FROM bmov WHERE tipo_op=${dbtipor} AND numero REGEXP '^0*${dbnumche} *$' AND codbanc=${dbcodban}";
			$cana = $this->datasis->dameval($mSQL);
			$cana = intval($cana);

			if($cana>0){
				$this->validation->set_message('chnumeror', 'Ya existe un pago registrado con los mismos datos ');
				return false;
			}

			return true;
		}
		return true;
	}

	function chnumeroe($numero){
		$dbcodban=$this->db->escape($this->input->post('envia'));
		$tipo=$this->datasis->dameval("SELECT tbanco FROM banc WHERE codbanc=${dbcodban}");

		if($tipo!='CAJ' && empty($numero)){
			$this->validation->set_message('chnumeroe', 'Cuando el que envía es un banco es obligatorio el número de deposito');
			return false;
		}elseif($tipo=='CAJ'){
			return true;
		}else{
			$dbtipoe = $this->db->escape($this->input->post('tipoe'));

			$pnumche  = str_replace('\'','',$numero);
			$pnumche  = str_replace('"','',$pnumche);
			$pnumche  = str_replace('`','',$pnumche);
			$pnumche  = preg_quote($pnumche);
			$dbnumche = preg_replace('/^0+/', '',trim($pnumche));

			$mSQL = "SELECT COUNT(*) AS cana FROM bmov WHERE tipo_op=${dbtipoe} AND numero REGEXP '^0*${dbnumche} *$' AND codbanc=${dbcodban}";
			$cana = $this->datasis->dameval($mSQL);
			$cana = intval($cana);

			if($cana>0){
				$this->validation->set_message('chnumeroe', 'Ya existe un pago registrado con los mismos datos ');
				return false;
			}

			return true;
		}
	}

	function chtipoe($tipoe){
		$eenvia = $this->input->post('envia');
		$envia  = $this->_traetipo($eenvia);

		//if($envia=='CAJ' && $tipoe!='ND'){
		//	$this->validation->set_message('chtipoe', 'Cuando el que envía es una caja la emisión debe ser por nota de débito');
		//	return false;
		//}else{
		//	return true;
		//}
	}

	function chtotal($monto){
		$monto =0;
		$monto+=floatval($this->input->post('efectivo'));
		$monto+=floatval($this->input->post('tarjeta' ));
		$monto+=floatval($this->input->post('gastos'  ));
		$monto+=floatval($this->input->post('valores' ));

		if($monto>0){
			return true;
		}else{
			$this->validation->set_message('chtotal', 'No puede guardar una transferencia en 0');
			return false;
		}
	}

	//Transferencia entre cajas
	function tranferencaj(){
		$this->rapyd->load('dataform');
		$desca='CONCAT_WS(\'-\',codbanc,banco) AS desca';

		$edit = new DataForm('finanzas/bcaj/tranferencaj/process');
		$edit->title='Transferencia entre cajas';

		$edit->back_url = site_url('finanzas/bcaj/index');

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'chfecha|required';
		$edit->fecha->dbformat='Y-m-d';
		$edit->fecha->size=10;

		$edit->envia = new dropdownField('Envia','envia');
		$edit->envia->option('','Seleccionar');
		$edit->envia->options("SELECT  codbanc,${desca} FROM banc WHERE tbanco='CAJ'");
		$edit->envia->style = 'width:180px';
		$edit->envia->rule  = 'required';

		$edit->recibe = new dropdownField('Recibe','recibe');
		$edit->recibe->option('','Seleccionar');
		$edit->recibe->options("SELECT  codbanc,${desca} FROM banc WHERE tbanco='CAJ'");
		$edit->recibe->style = 'width:180px';
		$edit->recibe->rule  = 'required';

		$edit->monto = new inputField('Monto', 'monto');
		$edit->monto->css_class='inputnum';
		$edit->monto->rule='trim|numeric|required';
		$edit->monto->maxlength =15;
		$edit->monto->size = 20;
		$edit->monto->autocomplete=false;

		$edit->submit('btnsubmit','Guardar');
		$edit->build_form();
		$salida=$edit->output;

		if ($edit->on_success()){
			$fecha  = $edit->fecha->newValue;
			$monto  = $edit->monto->newValue;
			$envia  = $edit->envia->newValue;
			$recibe = $edit->recibe->newValue;
			$rt=$this->_transferencaj($fecha,$monto,$envia,$recibe);
			if($rt){
				redirect('finanzas/bcaj/listo/n/'.$this->bcajnumero);
			}else{
				redirect('finanzas/bcaj/listo/s');
			}
		}

		$data=array();
		$this->rapyd->jquery[]='$(".inputnum").numeric(".");';
		$data['content'] = $salida;
		$data['title']   = '<h1>Transferencias entre cajas</h1>';
		$data['head']    = $this->rapyd->get_head().phpscript('nformat.js');
		$this->load->view('view_ventanas', $data);
	}

	function _formato($numero){
		$dbnumero=$this->db->escape($numero);
		$mSQL  = "SELECT a.tipo,a.tipoe,a.tipor,TRIM(b.tbanco) AS envia, TRIM(c.tbanco) AS recibe FROM bcaj AS a JOIN banc AS b ON a.envia=b.codbanc JOIN banc AS c ON a.recibe=c.codbanc WHERE a.numero = $dbnumero";

		$query = $this->db->query($mSQL);
		$row   = $query->first_row();
		if ($query->num_rows() > 0){
			if($row->tipo=='DE'){
				$formato='BANCAJA';
			}elseif($row->tipo=='TR' && $row->recibe=='CAJ' && $row->envia=='CAJ'){
				$formato='BTRANCJ';
			}elseif($row->recibe!='CAJ' && $row->envia!='CAJ' && $row->tipoe=='ND' && $row->tipor=='NC'){
				$formato='BTRANND';
			}elseif($row->recibe!='CAJ' && $row->envia!='CAJ' && $row->tipoe=='CH' && $row->tipor=='DE'){
				$formato='BTRANCH';
			}
			return $formato;
		}
		return '';
	}

	function _imprimir($numero,$tipo){
		//Deposito BANCAJA
		//Transferencia entre cajas BTRANCJ
		//Transferencia con ND BTRANND
		//Transferencia con cheque BTRANCH
		$formato=$this->_formato($numero);
		return (!empty($formato))? site_url('formatos/'.$tipo.'/'.$formato.'/'.$numero) : '';
	}

	function listo($error, $numero=null){
		if($error=='n'){
			$data['content'] = 'Transacción completada ';
			if(!empty($numero)){
				$url=$this->_imprimir($numero,'ver');
				//$data['content'] .= ', puede <a href="#" onclick="fordi.print();">imprimirla</a>';
				$data['content'] .= ' '.anchor('finanzas/bcaj/agregar','Regresar');
				$data['content'] .= br()."<iframe name='fordi' src ='$url' width='10' height='10' style='display:none;'><p>Tu navegador no soporta iframes.</p></iframe>";
			}else{
				$data['content'] .= anchor('finanzas/bcaj/index','Regresar');
			}
		}else{
			$data['content'] = 'Lo siento pero hubo algún error en la transacción, se genero un centinela '.anchor('finanzas/bcaj/index','Regresar');
		}
		$data['title']   = '<h1>Transferencias entre cajas</h1>';
		$data['head']    = $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function get_trrecibe(){
		$codigo=$this->input->post('envia');
		echo "<option value=''>Seleccionar</option>";

		if($codigo!==false){
			$tipo= $this->_traetipo($codigo);

			if(!empty($tipo)){
				$ww=($tipo=='CAJ') ? 'AND tbanco="CAJ"' : '';
				$desca='CONCAT_WS(\'-\',codbanc,banco) AS desca';
				$mSQL=$this->db->query("SELECT codbanc,$desca FROM banc WHERE codbanc<>".$this->db->escape($codigo)." $ww ORDER BY banco");
				if($mSQL){
					foreach($mSQL->result() AS $fila )
						echo "<option value='".$fila->codbanc."'>".$fila->desca."</option>";
				}
			}
		}
	}

	function _traetipo($codigo){
		$sql='SELECT tbanco FROM banc WHERE codbanc='.$this->db->escape($codigo);
		return $this->datasis->dameval($sql);
	}

	//******************************************************************
	//
	function tabla(){
		$id  = $this->uri->segment($this->uri->total_segments());
		$dbid= $this->db->escape($id);
		$row = $this->datasis->damerow("SELECT a.tipo,
				a.numero,
				a.fecha,
				a.tarjeta,
				a.tdebito,
				a.cheques,
				a.efectivo,
				a.comision,
				a.islr,
				a.monto,
				a.envia,
				TRIM(a.bancoe) AS bancoe,
				a.tipoe,
				a.numeroe,
				a.recibe,
				TRIM(a.bancor) AS bancor,
				a.tipor,
				a.numeror,
				CONCAT_WS('', TRIM(a.concepto), TRIM(a.concep2)) AS concepto,
				TRIM(a.benefi) AS benefi,
				a.transac,
				b.numcuent AS bnumcuent,
				c.numcuent AS cnumcuent,
				a.montod,
				IF(a.comprob = 'CM', 'Compra', 'Venta') AS opera,
				a.documen
			FROM bcaj AS a
			LEFT JOIN banc AS b ON a.envia = b.codbanc
			LEFT JOIN banc AS c ON a.recibe = c.codbanc
		WHERE a.id=${dbid} and a.tipo='CM'");
		if(empty($row)){
			return false;
		}


		$tipo       = $row['tipo'];
			$numero     = $row['numero'];
			$fecha      = $row['fecha'];
			$tarjeta    = $row['tarjeta'];
			$tdebito    = $row['tdebito'];
			$cheques    = $row['cheques'];
			$efectivo   = $row['efectivo'];
			$comision   = floatval($row['comision']);
			$islr       = $row['islr'];
			$monto      = floatval($row['monto']);
			$envia      = $row['envia'];
			$bancoe     = $row['bancoe'];
			$tipoe      = $row['tipoe'];
			$numeroe    = $row['numeroe'];
			$recibe     = $row['recibe'];
			$bancor     = $row['bancor'];
			$tipor      = $row['tipor'];
			$numeror    = $row['numeror'];
			$concepto   = $row['concepto'];
			$benefi     = $row['benefi'];
			$transac    = $row['transac'];
			$bnumcuent  = $row['bnumcuent'];
			$cnumcuent  = $row['cnumcuent'];
			$montod     = floatval($row['montod']);
			$opera      = $row['opera'];
			$documen    = $row['documen'];



		if(empty($transac)){
			return false; //Proveniente de migracion
		}

		//$dbcliente = $this->db->escape($cliente);
		$dbtransac = $this->db->escape($transac);
		$dbtipo_doc= $this->db->escape($tipo);
		$dbnumero  = $this->db->escape($numero);
		$dbfecha   = $this->db->escape($fecha);

		$salida = '';
		$salida .= '<br>';

			$salida .= '<table width=\'100%\' border=\'1\'>';
			$pago  = 0;
			$encab = false;
			//Revisa formas de pago sfpa
			$mSQL = "SELECT   IF(c.comprob='CM', 'COMPRA','VENTA') AS op,
					IF(tipo_op = 'NC', 'recibido', 'entregado') AS transa,
					b.descrip AS tipo,
					a.banco,
					a.moneda,
					IF(a.moneda <> 'VES', a.montod, a.monto) AS importe, c.comprob
					FROM bmov AS a
					JOIN mone AS b ON a.moneda = b.moneda
					LEFT JOIN bcaj AS c ON a.transac=c.transac
 					WHERE a.transac=${dbtransac} AND c.numero=${dbnumero} AND a.monto<>0";
			$query = $this->db->query($mSQL);




			if ($query->num_rows() > 0) {
    $firstRow = $query->row_array();

    // Mostrar encabezado con tipo de cambio
   $salida .= '<h3 style="color:#00000; font-weight:bold; text-decoration:underline; margin-bottom:10px;">';
$salida .= 'CAMBIO MONETARIO: ' . htmlspecialchars($firstRow['op']);
$salida .= '</h3>';
    // Separar registros en recibidos y entregados
    $recibido = [];
    $entregado = [];
    foreach ($query->result_array() as $row) {
        if ($row['transa'] === 'recibido') {
            $recibido[] = $row;
        } elseif ($row['transa'] === 'entregado') {
            $entregado[] = $row;
        }
    }
		$salida .= '<style>
		td.banco {
		max-width: 70px;
		white-space: normal;
		overflow: hidden;
		text-overflow: ellipsis;
		}
		</style>';
    // Función para generar tabla HTML simplificada
    function generarTabla($titulo, $datos) {
        $tabla = '<table width="100%" cellspacing="0" >';
        $tabla .= '<tr bgcolor="#E7E3E7"><td colspan="4">' . htmlspecialchars($titulo) . '</td></tr>';
        $tabla .= '<tr bgcolor="#E7E3E7">

                    <th>Banco</th>
                    <th align="center">Moneda</th>
                    <th>Monto</th>
                  </tr>';
        if (count($datos) === 0) {
            $tabla .= '<tr><td colspan="4" align="center">No hay registros</td></tr>';
        } else {
            foreach ($datos as $fila) {
                $tabla .= '<tr>';

                $tabla .= '<td class="banco">' . htmlspecialchars($fila['banco']) . '</td>';
                $tabla .= '<td align="center">' . htmlspecialchars($fila['moneda']) . '</td>';
                $tabla .= '<td align="right">' . nformat($fila['importe'], 2) . '</td>';
                $tabla .= '</tr>';
            }
        }
        $tabla .= '</table><br>';
        return $tabla;
    }

		 // Construir salida con ambas tablas
    $salida .= generarTabla('Divisas Recibidas', $recibido);
    $salida .= generarTabla('Divisas Entregadas', $entregado);



		echo $salida;
	}

}
	function _post_print_update($do){

		$numero   = $do->get('numero');
		$tipo_doc = $do->get('tipo');
		$documen  = $do->get('documen');

			$transac  = $do->get('transac');
			$dbttipo  = $this->db->escape($tipo_doc);
			$dbdocumen= $this->db->escape($documen);
			$dbnumero = $this->db->escape($numero);
			$dbtransac= $this->db->escape($transac);

			//$data  = array('tipo' => $dbdocumen);
			//$where = "transac=${dbtransac}";
			//$sql   = $this->db->update_string('bcaj', $data, $where);
			//$this->db->simple_query($sql);

			$this->db->query("UPDATE bmov SET documen = $dbdocumen WHERE transac=$dbtransac ");
		logusu('bcaj',"Cobrador Cambio Monetario  ACTUALIZADO, documen: ${dbdocumen}");
	}
	// forma de cierre de deposito
	function formacierre(){
		$id  = intval($this->uri->segment($this->uri->total_segments()));
		if($id==0){
			echo 'No ha seleccionado registro';
			return false;
		}

		$sql = "SELECT a.numero, a.fecha, a.monto, a.codbanc, a.envia, b.banco, a.efectivo, a.cheques FROM bcaj a JOIN banc b ON a.codbanc=b.codbanc WHERE a.id=${id}";
		$reg = $this->datasis->damereg($sql);
		$salida = '';

		if(empty($reg)){
			echo "Error Leyendo Tabla :: ${sql}";
			return;
		}

		$dbnumero = $this->db->escape($reg['numero']);
		if($reg['cheques']>0){

		$salida = '
<script type="text/javascript">
	jQuery("#aceptados").jqGrid({
		datatype: "local",
		height: 190,
		colNames:["id","Banco","Número","Cuenta", "Monto"],
		colModel:[
			{name:"id",     index:"id",     width:10, hidden:true},
			{name:"banco",  index:"banco",  width:40},
			{name:"numero", index:"numero", width:90},
			{name:"cuenta", index:"cuenta", width:150},
			{name:"monto",  index:"monto",  width:80, align:"right"},
		],
		multiselect: true,
		onSelectRow: sumadepo,
		onSelectAll: sumadepo
	});

	var mcheques = [
';
		$mSQL = "SELECT id, banco, num_ref, cuentach, monto FROM sfpa WHERE deposito=${dbnumero}";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0 ){
			foreach( $query->result() as $row ){
				$salida .= '{id:"'.$row->id.'",';
				$salida .= 'banco:"'.$row->banco.'",';
				$salida .= 'numero:"'.$row->num_ref.'",';
				$salida .= 'cuenta:"'.$row->cuentach.'",';
				$salida .= 'monto:"'.$row->monto.'"},';
			}
		}
		$salida .= '
	];
	for(var i=0;i<=mcheques.length;i++) jQuery("#aceptados").jqGrid(\'addRowData\',i+1,mcheques[i]);

	$("#ffecha").datepicker({dateFormat:"dd/mm/yy"});

	function sumadepo(){
		var grid = jQuery("#aceptados");
		var s;
		var total = 0;
		var meco = "";
		var rowcells=new Array();
		s = grid.getGridParam(\'selarrrow\');
		$("#fsele").html("");
		if(s.length){
			for(var i=0; i<s.length; i++){
				var entirerow = grid.jqGrid(\'getRowData\',s[i]);
				total += Number(entirerow["monto"]);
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
	<p class="validateTips"></p>
	<h1 style="text-align:center">Cierre de Deposito Nro. '.$reg['numero'].'</h1>
	<p style="text-align:center;font-size:12px;">Fecha: <b>'.dbdate_to_human($reg['fecha']).'</b> Banco: <b>'.$reg['codbanc'].' '.$reg['banco'].'</b></p>
	<form id="cierreforma">
	<table width="80%" align="center"><tr>
		<td  class="CaptionTD" align="right">Número</td>
		<td><input type="text" name="fdeposito" id="fdeposito" class="text ui-widget-content ui-corner-all" maxlength="12" size="20" value="" /></td>
		<td  class="CaptionTD"  align="right">Fecha</td>
		<td> <input name="ffecha" id="ffecha" type="text" value="'.dbdate_to_human(date('Y-m-d')).'" maxlength="10" size="12"  /></td>
	</tr></table>
	<input id="fmonto"   name="fmonto"   type="hidden">
	<input id="fsele"    name="fsele"    type="hidden">
	<input id="fnumbcaj" name="fnumbcaj" type="hidden" value="'.$reg['numero'].'">
	<input id="fid"      name="fid"      type="hidden" value="'.$id.'">
	<input id="ftipo"    name="ftipo"    type="hidden" value="C">
	</form>
	<br>
	<center><table id="aceptados"><table></center>
	<table width="80%">
	<td>Monto en Transito: <div style="font-size:20px;font-weight:bold">'.nformat($reg['monto']).'</div></td><td style="text-align:right">
	Depositado:<div id="grantotal" style="font-size:20px;font-weight:bold">0,00</div>
	</td></table>

	';

		} elseif ( $reg['efectivo'] > 0) {
//////////////////////////////////////////////////////////////////
//           DEPOSITOS EFECTIVO
//
		$salida = '
<script type="text/javascript">
	$("#ffecha").datepicker({dateFormat:"dd/mm/yy"});
</script>
	<p class="validateTips"></p>
	<h1 style="text-align:center">Cierre de Deposito Nro. '.$reg['numero'].'</h1>
	<p style="text-align:center;font-size:12px;">Fecha: '.$reg['fecha'].' Banco: '.$reg['codbanc'].' '.$reg['banco'].'</p>
	<form id="cierreforma">
	<table width="80%" align="center">
	<tr>
		<td  class="CaptionTD" align="right">Número</td>
		<td><input type="text" name="fdeposito" id="fdeposito" class="text ui-widget-content ui-corner-all" maxlength="12" size="20" value="" /></td>
		<td  class="CaptionTD"  align="right">Fecha</td>
		<td> <input name="ffecha" id="ffecha" type="text" value="'.dbdate_to_human(date('Y-m-d')).'" maxlength="10" size="12"  /></td>
	</tr>
	</table>
	<input id="fmonto"   name="fmonto"   type="hidden" value="'.$reg['monto'].'">
	<input id="fnumbcaj" name="fnumbcaj" type="hidden" value="'.$reg['numero'].'">
	<input id="fsele"    name="fsele"    type="hidden" valus="">
	<input id="fid"      name="fid"      type="hidden" value="'.$id.'">
	<input id="ftipo"    name="ftipo"    type="hidden" value="E">
	</form>
	<br>
	<table width="80%">
		<tr>
		<td align="right">Monto en Efectivo: </td><td style="font-size:20px;font-weight:bold">'.nformat($reg['monto']).'</td>
		</tr>
	</table>';

		}
		echo $salida;
	}

	function instalar(){
		//CREA CONTADOR PARA DEPOSITOS EN LOTE
		if(!$this->db->table_exists('ndplote')){
			$this->db->query("
			CREATE TABLE ndplote (
			 numero  INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'Numero del movimiento',
			 usuario VARCHAR(10) NULL			   	   			 COMMENT 'Usuario del sistema',
			 fecha 	 DATE NOT NULL DEFAULT '0000-00-00'          COMMENT 'Fecha del movimiento'
			)
			ENGINE  =  MyISAM
			COMMENT = 'Conteo de depositos en lote'");
		}

		$campos=$this->db->list_fields('sfpa');

		//CAMPOS NUEVOS PARA SFPA AQUI
		if(!in_array('nrlote',$campos)){
			$this->db->query('ALTER TABLE sfpa ADD COLUMN nrlote CHAR(8) NOT NULL DEFAULT "0"');
		}
		if(!in_array('dpauto',$campos)){
			$this->db->query('ALTER TABLE sfpa ADD COLUMN dpauto CHAR(1) NOT NULL DEFAULT "N"');
		}
		if(!in_array('estado',$campos)){
			$this->db->query('ALTER TABLE sfpa ADD COLUMN estado CHAR(12) NULL DEFAULT NULL');
		}
		if(!in_array('numero_bcaj',$campos)){
			$this->db->query('ALTER TABLE sfpa ADD COLUMN numero_bcaj INT(12) NULL DEFAULT NULL');
		}
		if(!in_array('fechap',$campos)){
			$this->db->query('ALTER TABLE sfpa ADD COLUMN fechap DATE NULL DEFAULT NULL');
		}if(!in_array('nconfirmacion',$campos)){
			$this->db->query('ALTER TABLE sfpa ADD COLUMN nconfirmacion VARCHAR(15) NULL DEFAULT NULL');
		}
		//
		$campos=$this->db->list_fields('bmov');
		if(!in_array('nrlote',$campos)){
			$this->db->query('ALTER TABLE bmov ADD COLUMN nrlote CHAR(8) NOT NULL DEFAULT "0"');
		}
		if(!in_array('mdivisa', 	    $campos)) $this->db->query("ALTER TABLE bmov ADD COLUMN mdivisa      DECIMAL(19,4) NOT NULL COMMENT 'Monto dolar'");
		if(!in_array('montodc', 	    $campos)) $this->db->query("ALTER TABLE bmov ADD COLUMN montodc      DECIMAL(19,4) NOT NULL COMMENT 'Monto dolar Divisa'");


		$campos=$this->db->list_fields('bcaj');
		if(!in_array('nrlote',$campos)){
			$this->db->query('ALTER TABLE bcaj ADD COLUMN nrlote CHAR(8) NOT NULL DEFAULT "0"');
		}

		if(!in_array('dfcambio', 	    $campos)) $this->db->query("ALTER TABLE bcaj ADD COLUMN dfcambio      DECIMAL(19,4) NOT NULL COMMENT 'Monto Diferencia Cambio' AFTER islr");
		//agrega campos aqui
		if(!in_array('formaca',		$campos)) $this->db->query('ALTER TABLE bcaj ADD COLUMN formaca CHAR(5) NULL DEFAULT NULL ');
		if(!in_array('montod', 	    $campos)) $this->db->query("ALTER TABLE bcaj ADD COLUMN montod      DECIMAL(19,4) NOT NULL COMMENT 'Monto dolar'");
		if(!in_array('documen', 	    $campos)) $this->db->query("ALTER TABLE bcaj ADD COLUMN documen    VARCHAR(8) NULL DEFAULT NULL");
		if(!in_array('modificado', 	$campos)) $this->db->query('ALTER TABLE bcaj ADD COLUMN modificado  TIMESTAMP NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(), ADD INDEX modificado (modificado)');
		if(!in_array('montodc', 	    $campos)) $this->db->query("ALTER TABLE bcaj ADD COLUMN montodc      DECIMAL(19,4) NOT NULL COMMENT 'Monto dolar Divisa'");
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE bcaj DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE bcaj ADD UNIQUE INDEX numero (numero)');
			$this->db->simple_query('ALTER TABLE bcaj ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if (!in_array('codbanc',$campos)){
			$this->db->query('ALTER TABLE bcaj ADD COLUMN codbanc CHAR(2) NULL DEFAULT NULL ');
		};

		$campos=$this->db->list_fields('sfpa');
		if(!in_array('deposito',$campos)){
			$this->db->query('ALTER TABLE sfpa ADD COLUMN deposito CHAR(12) NULL DEFAULT NULL');
		}

		if(!$this->db->table_exists('nbcaj2')){
			$this->db->query("
			CREATE TABLE nbcaj2 (
			 numero  INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'Numero del movimiento',
			 usuario VARCHAR(10) NULL			   	   			 COMMENT 'Usuario del sistema',
			 fecha 	 DATE NOT NULL DEFAULT '0000-00-00'          COMMENT 'Fecha del movimiento'
			)
			ENGINE  =  MyISAM
			COMMENT = 'Conteo de bcaj2'");
		}

		if(!$this->db->table_exists('anexos')){
			$mSQL = "
			CREATE TABLE anexos (
			 numero VARCHAR(50) NULL DEFAULT NULL,
			 id     INT(11) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT,
			 fecha  DATE NULL DEFAULT '0000-00-00',
			PRIMARY KEY (id)
			)
			ENGINE=MyISAM
			";

			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('cheques')){

			$mSQL="
			CREATE TABLE cheques (
				foto1   VARCHAR(100) NULL DEFAULT NULL,
				factura VARCHAR(8)   NULL DEFAULT NULL,
				foto2   VARCHAR(100) NULL DEFAULT NULL,
				cli     VARCHAR(5)   NULL DEFAULT NULL,
				rif     VARCHAR(13)  NULL DEFAULT NULL,
				nombre  VARCHAR(40)  NULL DEFAULT NULL,
				cheque  VARCHAR(40)  NULL DEFAULT NULL,
				banco   VARCHAR(30)  NULL DEFAULT NULL,
				usuario VARCHAR(12)  NULL DEFAULT NULL,
				fecha   VARCHAR(15)  NULL DEFAULT NULL,
				hora    VARCHAR(15)  NULL DEFAULT NULL
			)
			ENGINE=MyISAM
			; ";
			$this->db->simple_query($mSQL);
		}

		// AMBIA TBAN
		$campos=$this->db->list_fields('tban');
		if(!in_array('tarjeta',$campos)){
			$mSQL="ALTER TABLE `tban` ADD COLUMN tarjeta CHAR(1) NULL DEFAULT 'S' COMMENT 'Usa comision tarjeta' AFTER formato";
			$this->db->query($mSQL);
			$mSQL="UPDATE tban SET tarjeta='N' WHERE tarjeta<>'N' ";
			$this->db->query($mSQL);
		}
	}
}

