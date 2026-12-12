<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Scst extends Controller {
	var $mModulo = 'SCST';
	var $titp    = 'Compras de Productos';
	var $tits    = 'Compras de Productos';
	var $url     = 'compras/scst/';
	var $genesal = true;
	var $solo    = false;
	Var $tolera  = 0.7; //Tolerancia entre encabezado y detalle

	//******************************************************************
	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->back_dataedit='compras/scst/datafilter';
		$this->datasis->modulo_nombre( 'SCST', $ventana=0, $this->titp );
	}

	//******************************************************************
	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 1000, 750, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$param['grids'][] = $grid1->deploy();

		$readyLayout = $grid->readyLayout2( 212, 200, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);
		$bodyscript  = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$WpAdic = "
		<tr><td>
			<div class=\"anexos\">\n
			<table cellpadding='0' cellspacing='0' style='width:100%;'>
				<tr>
					<td style='vertical-align:center;border:1px solid #AFAFAF;'><div class='tema1 botones'>".img(array('src' =>'assets/default/images/print.png',  'height' => 18, 'alt' => 'Imprimir',  'title' => 'Imprimir', 'border'=>'0'))."</div></td>
					<td style='vertical-align:top;text-align:center;'><div class='tema1 botones'><a style='width:60px;text-align:center;vertical-align:top;' border='0' href='#' id='imprimir'>Compra</a></div></td>
					<td style='vertical-align:top;text-align:center;'><div class='tema1 botones'><a class='tema1 botones' style='width:45px;text-align:center;vertical-align:top;' href='#' id='reteprin'>R.IVA</a></div></td>
					<td style='vertical-align:top;text-align:center;'><div class='tema1 botones'><a class='tema1 botones' style='width:45px;text-align:center;vertical-align:top;' href='#' id='reteislr'>ISLR</a></div></td>
				</tr>
			</table>
			</div>
		</td></tr>
		";

		$grid->setWpAdicional($WpAdic);

		//Botones Panel Izq
		if($this->datasis->traevalor('SCSTCXP','Permite cambiar la CxP en compras (No/Si)')!='N')
			$grid->wbotonadd(array('id'=>'bcmonto' ,'img'=>'images/precio.png' ,'alt' => 'Modificar la CxP'   ,'label'=>'Modificar la CxP'));

		if($this->datasis->traevalor('MOTOS','Sistema para venta de Motos')=='S')
			$grid->wbotonadd(array('id'=>'vehiculo', 'img'=>'images/carro.png',   'alt' => 'Seriales Vehiculares',   'label'=>'Seriales Vehiculares'));

		if($this->datasis->sidapuede('SCSTOTR','actualizar'))
			$grid->wbotonadd(array('id'=>'actualizar','img'=>'images/arrow_up.png',   'alt'=>'Actualizar',    'label'=>'Actualizar'));

		if($this->datasis->sidapuede('SCSTOTR','reversar' )){
			$grid->wbotonadd(array('id'=>'reversar',  'img'=>'images/arrow_down.png', 'alt'=>'Reversar',      'label'=>'Reversar'  ));
			$grid->wbotonadd(array('id'=>'bcorreo',   'img'=>'images/e_mail.png', 'alt'=>'Notificar por Correo',      'label'=>'Notificar'  ));
		}
		$grid->wbotonadd(array('id'=>'recargos',  'img'=>'images/arrow_down.png', 'alt'=>'Recargos',      'label'=>'Recargos'  ));
		if($this->datasis->sidapuede('STRA','INCLUIR%' )){
			$grid->wbotonadd(array('id'=>'transfer',  'img'=>'images/despachoexp2.png', 'alt'=>'Transferencia', 'label'=>'Transferir'));
		}

		if($this->datasis->traevalor('SCSTACXP','Permite actualizar solo las CxP (No/Si)')=='S'){
			$grid->wbotonadd(array('id'=>'actualicxp',  'img'=>'images/despachoexp2.png', 'alt'=>'Cargar CxC', 'label'=>'Cargar en CxP'));
			$grid->wbotonadd(array('id'=>'revercxp',    'img'=>'images/despachoexp2.png', 'alt'=>'Quitar CxC', 'label'=>'Quitar de CxP'));
		}

		if($this->datasis->traevalor('SPRESUCU','(S/N) Enviar a sucursal')=='S'){
			$grid->wbotonadd(array('id'=>'enviaprin',  'img'=>'images/despachoexp2.png', 'alt'=>'Envia a Principal', 'label'=>'Envia a Principal'));
		}

		$grid->wbotonadd(array('id'=>'enviacxp',  'img'=>'images/despachoexp2.png', 'alt'=>'Envia a Principal', 'label'=>'Enviar NE a CxP '));


		$WestPanel = $grid->deploywestp();

		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Panel de pie de forma
		$adic = array(
			array('id'=>'fcompra' , 'title'=>'Compras'),
			array('id'=>'factuali', 'title'=>'Actualizar'),
			array('id'=>'fvehi'   , 'title'=>'Seriales Vehiculares'),
			array('id'=>'fborra'  , 'title'=>'Eliminar Registro'),
			array('id'=>'fcmonto' , 'title'=>'Cambiar los montos que van a CxP'),
			array('id'=>'fshow'   , 'title'=>'Mostrar Compra'),
			array('id'=>'fcprecio', 'title'=>'Cambio de precios'),
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$funciones .= '$("#cprecios").hide();'."\n";
		$funciones .= '$("#actualizar").hide();'."\n";
		$funciones .= '$("#reversar").hide();'."\n";
		$funciones .= '$("#bcmonto").hide();'."\n";
		$funciones .= '$("#transfer").hide();'."\n";
		$funciones .= '$("#recargos").hide();'."\n";
		$funciones .= '$("#actualicxp").hide();'."\n";
		$funciones .= '$("#revercxp").hide();'."\n";

		$param['WestPanel']    = $WestPanel;
		//$param['EastPanel']  = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('SCST', 'JQ');
		$param['otros']        = $this->datasis->otros('SCST', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;
		$param['temas']        = array('proteo','darkness','anexos');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );

		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid      = '#newapi'.$grid0;

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Transaccion invalida</h1>");
			}
		};';

		$bodyscript .= str_replace('dataedit','solo', $this->jqdatagrid->bsshow('scst', $ngrid, $this->url));
		$bodyscript .= $this->jqdatagrid->bsdel( 'scst', $ngrid, $this->url );

		$bodyscript .= '
		function scstadd(){
			xestatus = "add";
			$.post("'.site_url('compras/scst/solo/create').'",
			function(data){
				$("#factuali").html("");
				$("#fvehi").html("");
				$("#fcompra").html(data);
				$("#fcompra").dialog( "open" );
				$("#proveed").focus();
			});
		};';

		$bodyscript .= '
		function scstedit() {
			xestatus = "edit";
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.actuali >= ret.fecha){
					$.prompt("<h1>Documento ya actualizado</h1>Debe reversarlo primero si desea hacer modificaciones");
				}else{
					if(ret.encxp == "S"){
						$.prompt("<h1>Documento ya en CxP</h1>Debe quitar la CxP primero si desea hacer modificaciones");
					} else {
						$.post("'.site_url('compras/scst/solo/modify').'/"+id, function(data){
							$("#factuali").html("");
							$("#fvehi").html("");
							$("#fcompra").html(data);
							$("#fcompra" ).dialog( "open" );
						});
					}
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un documento primero</h1>");
			}
		};';

		$bodyscript .= '
		function itscstedit(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var iid = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
			if(iid){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.actuali >= ret.fecha){
					$.prompt("<h1>Documento ya actualizado</h1>Debe reversarlo primero si desea hacer modificaciones");
				}else{
					$.post("'.site_url('compras/scst/dataeditit/modify').'/"+iid, function(data){
						$("#factuali").html("");
						$("#fvehi").html("");
						$("#fcprecio").html(data);
						$("#fcprecio" ).dialog( "open" );
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un documento primero</h1>");
			}
		};';

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		// Imprime Compra
		$bodyscript .= '
			$("#imprimir").click( function(){
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					'.$this->datasis->jwinopen(site_url('formatos/ver/COMPRA').'/\'+id+"/id"').';
				} else { $.prompt("<h1>Por favor Seleccione un documento primero</h1>");}
			});';

		//Imprime retencion islr
		$tfirma2=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM formatos WHERE nombre=\'SCSTRT\' AND proteo LIKE \'%$sfirma%\''));
		$bodyscript .= '
		$("#reteislr").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(Number(ret.reten) > 0){';
					if($tfirma2>0){
						$bodyscript .= '
						btns={ "Con firma": "S","Sin firma":"N"};

						$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>",{
							buttons: btns,
							submit: function(e,v,m,f){
								if(v=="S"){
									window.open(\''.site_url('formatos/ver/SCSTRT/').'/\'+id+\'/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
								}else{
									window.open(\''.site_url('formatos/ver/SCSTRT/').'/\'+id+\'/N\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
								}
							}
						});';
					}else{
						$bodyscript .= 'window.open(\''.site_url('formatos/ver/SCSTRT/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');';
					}
				$bodyscript .= '
				}else{
					$.prompt("<h1>La compra seleccionada no tiene retenci&oacute;n ISLR</h1>");
				}
			} else { $.prompt("<h1>Por favor Seleccione un registro</h1>");}
		});';

		$tfirma=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM formatos WHERE nombre=\'RIVA\' AND proteo LIKE \'%$sfirma%\''));
		//Imprimir retencion
		$bodyscript .= '
			$("#reteprin").click( function(){
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					if ( ret.actuali >= ret.fecha ) {';
					if($tfirma>0){
						$bodyscript .= '
						btns={ "Con firma": "S","Sin firma":"N"};

						$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>",{
							buttons: btns,
							submit: function(e,v,m,f){
								if(v=="S"){
									'.$this->datasis->jwinopen(site_url($this->url.'printrete').'/\'+id+\'/S\'').';
								}else{
									'.$this->datasis->jwinopen(site_url($this->url.'printrete').'/\'+id+\'/N\'').';
								}
							}
						});';
					}else{
						$bodyscript .= $this->datasis->jwinopen(site_url($this->url.'printrete').'/\'+id').';';
					}
					$bodyscript .= '}else{
						$.prompt("<h1>Debe actualizar el documento para imprimir la retenci&oacute;n.</h1>");
					}
				} else {
					$.prompt("<h1>Por favor Seleccione un documento primero</h1>");
				}
			});';

		$bodyscript .= '
			$("#serie").click( function(){
				var gr = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if( gr != null ){
					$("#newapi'.$grid0.'").jqGrid(\'editGridRow\',gr,
					{
						closeAfterEdit:true,
						mtype: "POST",
						height:200,
						width: 350,
						closeOnEscape: true,
						top: 50,
						left:20,
						recreateForm:true,
						afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},
						reloadAfterSubmit:false
					});
				}else{
					$.prompt("<h1>Por favor Seleccione un documento</h1>");
				}
			});';

		$bodyscript .= '
			$("#vehiculo").click(function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var rt= $.ajax({ type: "POST", url: "'.site_url($this->url.'getvehicular').'/"+id, async: false }).responseText;
					if(rt=="1"){
						var ret    = $("#newapi'.$grid0.'").getRowData(id);
						mId = id;
						$.post("'.site_url('compras/scst/dataeditvehiculo/modify').'/"+id, function(data){
							$("#factuali").html("");
							$("#fcompra").html("");

							$("#fvehi").html(data);
							$("#fvehi").dialog("open");
							$("#fvehi").dialog({title:"Seriales Vehiculares", width: 860, height: 570});
						});
					}else{
						$.prompt("<h1>La compra seleccionada no posee veh&iacute;culos</h1>");
					}
				}else{
					$.prompt("<h1>Por favor seleccione un documento primero</h1>");
				}
			});';

		$bodyscript .= '
			$("#bcmonto").click(function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					if ( ret.actuali >= ret.fecha ) {
						$.prompt("<h1>Compra ya Actualizada</h1>Debe reversarla si desea hacer modificaciones");
					}else{
						var ret    = $("#newapi'.$grid0.'").getRowData(id);
						mId = id;
						$.post("'.site_url('compras/scst/montoscxp/modify').'/"+id, function(data){
							$("#factuali").html("");
							$("#fcompra").html("");
							$("#fcmonto").html(data);
							$("#fcmonto").dialog("open");
						});
					}
				}else{
					$.prompt("<h1>Por favor Seleccione un documento primero</h1>");
				}
			});';

		$bodyscript .= $this->jqdatagrid->bsfshow($height='500', $width='750');

		$bodyscript .= '
			$("#actualizar").click( function(){
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				acturever(id);
			});';

		//Actualizar y Reversar
		$bodyscript .= '
			$("#reversar").click( function(){
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				acturever(id);
			});';

		//Actualiza solo Cxp
		$bodyscript .= '
			$("#actualicxp").click(function() {
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					if ( ret.actuali >= ret.fecha || ret.encxp == "S" ) {
						$.prompt("<h1>Documento ya Actualizado</h1>Debe reversarlo si desea hacer modificaciones");
					} else {
						mId = id;
						$.prompt("<h1>Generar movimientos en CxP</b></h1>",{
							buttons: { Aceptar: 1, Cancelar: 0},
							submit: function(e,v,m,f){
								if ( v == 1 ){
									$.post("'.site_url('compras/scst/actualicxp').'/"+id,
										function(data){ 
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
											alert(data);
										})
									}}
						});
					}
				}else{
					$.prompt("<h1>Por favor seleccione un documento no actualizado primero</h1>");
				}
			});';


		$bodyscript .= '
			$("#revercxp").click(function() {
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					if ( ret.actuali >= ret.fecha || ret.encxp == "N" ) {
						$.prompt("<h1>Documento ya Actualizado</h1>Compra no cargada");
					} else {
						mId = id;
						$.prompt("<h1>Reversar movimientos en CxP</b></h1>",{
							buttons: { Aceptar: 1, Cancelar: 0},
							submit: function(e,v,m,f){
								if ( v == 1 ){
									$.post("'.site_url('compras/scst/revercxp').'/"+id,
										function(data){ 
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
											alert(data);
										})
									}}
						});
					}
				}else{
					$.prompt("<h1>Por favor seleccione un documento no actualizado primero</h1>");
				}
			});';


		//Recargos
		$bodyscript .= '
			$("#recargos").click(function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					$.post("'.site_url($this->url.'recargo').'/"+id+"/create/", function(data){
						$("#factuali").html("");
						$("#fcprecio").html("");
						$("#fvehi").html(data);
						$("#fvehi").dialog("open");
						$("#fvehi").dialog({title:"Recargos", width: 470, height: 570});
					});
				}else{
					$.prompt("<h1>Por favor Seleccione un documento primero</h1>");
				}
			});';

		// Transferencia
		$mSQL  = 'SELECT ubica, CONCAT(ubica, " ", ubides) descrip FROM caub WHERE gasto="N" AND invfis="N" ORDER BY ubica';
		$alma = $this->datasis->llenaopciones($mSQL, true, 'malma');
		$alma = str_replace('"',"'",$alma);

		$bodyscript .= '
			$("#transfer").click( function(){
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					$.prompt("<center>Almacen a transferir: </b>'.$alma.' </center>",{
						buttons: { Aceptar: 1, Salir: 0},
						submit: function(e,v,m,f){
							if ( v == 1 ){
								if ( !f.ali ) { f.ali="N" };
									$.post("'.site_url('inventario/stra/creascst/insert').'",{ almacen: f.malma, mid: id },
									function(data){
										var json = JSON.parse(data);
										if (json.status == "A") {
											alert(json.mensaje);
										} else if (json.status == "B") {
											alert(json.mensaje);
										} else {
											alert("Error Guardando");
										}
								})
							}
						}
					});
					}
			});';

		//Actualizar y Reversar
		$bodyscript .= '
			function acturever(id){
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					if(ret.tipo_doc == "XX"){
						$.prompt( "<h1>Documento Eliminado.</h1>");
					} else {
						mid = id;
						if(ret.actuali<ret.fecha){'."\n";

		if($this->datasis->sidapuede('SCSTOTR','actualizar')){
			//Revisa si puede Actualizar
			$bodyscript .= '
						$.post("'.site_url('compras/scst/actualizar').'/"+ret.control,
						function(data){
							$("#fcompra").html("");
							$("#factuali").html(data);
							$("#factuali").dialog("open");
						});
					';
		}else{
			$bodyscript .= '$.prompt( "<h1>Opci&oacute;n no Autorizada, comuniquese con el supervisor.</h1>");';
		}

		$bodyscript .= '
					} else {
					';

		if($this->datasis->sidapuede('SCSTOTR', 'reversar' )){

		//Revisa si puede Reversar
		$bodyscript .= 'var adver="";
						if(ret.tipo_doc!="NC"){
							adver="<p style=\'color:red;font-weight: bold;text-align: justify;\'>Reversar este documento puede generar productos con existencias negativas en los inventarios";
							if(ret.reteiva>0){
								adver = adver+", tambi&eacute;n es posible que se anule el comprobante de retenci&oacute;n de impuesto al valor agregado";
							}
							adver = adver+".</p>";
						}else{
							adver = "<p style=\'color:red;font-weight: bold;text-align: justify;\'>Reversar este documento puede ocasionar que se anule el comprobante de retenci&oacute;n de impuesto al valor agregado.</p>";
						}
						$.prompt( "<h1>Reversar documento Nro. "+ret.tipo_doc+ret.numero+"?</h1>"+adver, {
							buttons: { Reversar: true, Cancelar: false },
							submit: function(e,v,m,f){
								if(v){
									$.get("'.site_url('compras/scst/reversar').'/"+ret.control,
									function(r){
										try{
											var json = JSON.parse(r);
											if (json.status == "A"){
												$.prompt("Documento reversado");
												grid.trigger("reloadGrid",[{current:true}]);
												grid.jqGrid("setSelection", json.pk.id);

												$("#cprecios").show();
												$("#actualizar").show();
												$("#reversar").hide();
												$("#bcmonto").show();
												$("#transfer").hide();

												return true;
											}else{
												alert(json.mensaje);
												//$.prompt("<div style=\"font-size:16px;font-weight:bold;background:red;color:white\">Error:</div> <h1>"+json.mensaje+"</h1>");
											}
										}catch(e){
											$.prompt("Error en respuesta");
										}
									});
								}
							}
						});
					';
		} else {
			$bodyscript .= '
					$.prompt( "<h1>Opci&oacute;n no Autorizada, comuniquese con el supervisor.</h1>");
					';
		}

		$bodyscript .= '
					}}
				}else{
					$.prompt("<h1>Por favor Seleccione un documento primero</h1>");
				}
			};';

		$bodyscript .= '
			$("#factuali").dialog({
				autoOpen: false, height: 430, width: 450, modal: true,
				buttons: {
					"Actualizar": function() {
						if($("#df1").length > 0){
							var bValid = true;
							var murl = $("#df1").attr("action");
							if ( bValid ) {
								$.ajax({
									type: "POST", dataType: "html", async: false,
									url: murl,
									data: $("#df1").serialize(),
									success: function(r,s,x){
										try{
											var json = JSON.parse(r);
											if(json.status == "A"){
												//$.prompt("Registro Actualizado");
												$( "#factuali" ).dialog("close");
												grid.trigger("reloadGrid",[{current:true}]);
												grid.jqGrid("setSelection", json.pk.id);

												$("#cprecios").hide();
												$("#actualizar").hide();
												$("#reversar").show();
												$("#bcmonto").hide();
												$("#transfer").show();

												'.$this->datasis->jwinopen(site_url('formatos/ver/COMPRA').'/\'+json.pk.id+"/id"').';
												return true;
											}else{
												$.prompt("<div style=\"font-size:16px;font-weight:bold;background:red;color:white\">Error:</div> <h1>"+json.mensaje+"</h1>");
											}
										}catch(e){
											$("#factuali").html(r);
										}
									}
								});
							}
						}else{
							$( this ).dialog( "close" );
							$( "#factuali" ).html("");
						}
					},
					Cancelar: function() {
						$( this ).dialog( "close" );
						$( "#factuali" ).html("");
					}
				},
				close: function() {
					$( "#factuali" ).html("");
				}
			});';

		//Cambiar Precios
		$bodyscript .= '
			$("#cprecios").click(function() {
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					if ( ret.actuali >= ret.fecha ) {
						$.prompt("<h1>Documento ya Actualizado</h1>Debe reversarlo si desea hacer modificaciones");
					} else {
						mId = id;
						$.post("'.site_url('compras/scst/solo/cprecios').'/"+ret.control, function(data){
							$("#factuali").html("");
							$("#fcompra").html(data);
							$("#fcompra").dialog( "open" );
						});
					}
				}else{
					$.prompt("<h1>Por favor seleccione un documento no actualizado primero</h1>");
				}
			});';


		// Envia a sucursal
		$bodyscript .= '
			$("#enviaprin").click(function() {
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					if ( ret.actuali >= ret.fecha ) {
						mId = id;
						$.post("'.site_url('compras/scst/enviaprin').'/"+id, function(data){
							alert(data);
						});
					} else {
						$.prompt("<h1>Documento no Actualizado</h1>Debe actualizarlo si desea enviarlo");
					}
				}else{
					$.prompt("<h1>Por favor seleccione una compra</h1>");
				}
			});';


		// Envia a cxp
		$bodyscript .= '
			$("#enviacxp").click(function() {
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					if ( ret.actuali >= ret.fecha && ret.tipo_doc=="NE") {
						mId = id;
						$.post("'.site_url('compras/scst/enviacxp').'/"+id, function(data){
							alert(data);
						});
					} else {
						if ( ret.tipo_doc=="NE") {
							$.prompt("<h1>Documento no Actualizado</h1>Debe actualizarlo antes de enviarlo");
						}else{
							$.prompt("<h1>No es una Nota de Entrega</h1>Intente de nuevo");
						}
					}
				}else{
					$.prompt("<h1>Por favor seleccione una Nota de Entrega</h1>");
				}
			});';


		$post = '';
		if($this->datasis->sidapuede('SCSTOTR','actualizar')){
			$post.= 'if(confirm("Actualizar Compra?") == true){ acturever(idactual); }else{';
			$post.= $this->datasis->jwinopen(site_url('formatos/ver/COMPRA').'/\'+idactual+\'/id\'').';';
			$post.= '}';
		}
		$post.= ' $("#newapi'.$grid0.'").jqGrid("setSelection",idactual,true);';

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, $height = '580', $width = '880', 'fcompra', $post );

		$bodyscript .= "\n".'
			$( "#fcprecio" ).dialog({
				autoOpen: false, height: 500, width: 850, modal: true,  closeOnEscape: false,
				buttons: {
					"Guardar": function() {
						if($("#df1").length > 0){
							var bValid = true;
							var murl = $("#df1").attr("action");
							if ( bValid ) {
								$.ajax({
									type: "POST", dataType: "html", async: false,
									url: murl,
									data: $("#df1").serialize(),
									success: function(r,s,x){
										try{
											var json = JSON.parse(r);
											if(json.status == "A"){
												$( "#fcprecio" ).dialog( "close" );
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												$("#fcprecio").html("");
												$.prompt("Precios guardados");
												return true;
											} else {
												$.prompt(json.mensaje);
											}
										}catch(e){
											$("#fcprecio").html(r);
										}
									}
								});
							}
						}else{
							$( this ).dialog( "close" );
							$( "#fcprecio" ).html("");
						}
					},
					Cancelar: function() {
						$( this ).dialog( "close" );
						$( "#fcprecio" ).html("");
					}
				},
				close: function() {
					$("#fcprecio").html("");
				}
			});';

		$bodyscript .= "\n".'
			$( "#fcmonto" ).dialog({
				autoOpen: false, height: 350, width: 350, modal: true,  closeOnEscape: false,
				buttons: {
					"Guardar": function() {
						if($("#df1").length > 0){
							var bValid = true;
							var murl = $("#df1").attr("action");
							if(bValid){
								$.ajax({
									type: "POST", dataType: "html", async: false,
									url: murl,
									data: $("#df1").serialize(),
									success: function(r,s,x){
										try{
											var json = JSON.parse(r);
											if(json.status == "A"){
												$( "#fcmonto" ).dialog( "close" );
												$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
												$("#fcmonto").html("");
												$.prompt("Montos Guardado");
												return true;
											} else {
												$.prompt(json.mensaje);
											}
										}catch(e){
											$("#fcmonto").html(r);
										}
									}
								});
							}
						}else{
							$( this ).dialog( "close" );
							$( "#fcmonto" ).html("");
						}
					},
					Cancelar: function() {
						$( this ).dialog( "close" );
						$( "#fcmonto" ).html("");
					}
				},
				close: function() {
					$( "#fcmonto" ).html("");
				}
			});';

		$bodyscript .= '
			$("#fvehi").dialog({
				autoOpen: false, height: 570, width: 860, modal: true,  closeOnEscape: false,
				buttons: {
					"Guardar": function() {
						if($("#df1").length > 0){
							var murl = $("#df1").attr("action");
							$.ajax({
								type: "POST", dataType: "html", async: false,
								url: murl,
								data: $("#df1").serialize(),
								success: function(r,s,x){
									try{
										var json = JSON.parse(r);
										if ( json.status == "A" ) {
											$( "#fvehi" ).dialog( "close" );
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
											$("#fvehi").html("");
											$.prompt("Guardado");
											return true;
										} else {
											$.prompt(json.mensaje);
										}
									}catch(e){
										$("#fvehi").html(r);
									}
								}
							});
						}else{
							$( this ).dialog( "close" );
							$( "#fvehi" ).html("");
						}
					},
					Cancelar: function() {
						$( this ).dialog( "close" );
						$( "#fvehi" ).html("");
					}
				},
				close: function() {
					$( "#fvehi" ).html("");

				},
				beforeClose: function( event, ui ) {
					return confirm("Seguro desea cerrar?");
				}
			});';


		$bodyscript .= '
		$("#bcorreo").click(function(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mgene = {
				state0: {
					html:"<h1>Enviar notificacion por email?</h1>",
					buttons: { Cancelar: false, Aceptar: true },
					focus: 1,
					submit:function(e,v,m,f){
						if(v){
							e.preventDefault();
							$.post(\''.site_url($this->url.'archirete').'/\'+id,
								function( adjunto ){
									$.post("'.site_url('compras/scst/notifica').'",
									{ reg : id, forma : "RETENCION", "adjunto": adjunto }).done(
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
			} else { $.prompt("<h1>Por favor Seleccione un Documento</h1>");}
		});';


		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;

	}

	//******************************************************************
	// Definicion del Grid y la Forma
	function defgrid( $deployed = false ){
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
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));

		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 2 }',
		));

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('serie');
		$grid->label('Serie');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 20 }',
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

		$grid->addField('recep');
		$grid->label('Recepci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Recepcion" }'
		));

		$grid->addField('actuali');
		$grid->label('Actualizada');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Actualizar" }'
		));

		$grid->addField('proveed');
		$grid->label('Proveed');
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
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('depo');
		$grid->label('Almac&eacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 4 }',
		));


		$grid->addField('orden');
		$grid->label('Orden');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('ncont');
		$grid->label('N.Cont');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));


		$grid->addField('montotot');
		$grid->label('Base');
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


		$grid->addField('montoiva');
		$grid->label('Impuesto');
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


		$grid->addField('montonet');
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

		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Vencimiento" }'
		));


		$grid->addField('nfiscal');
		$grid->label('N.Fiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 12 }',
		));

		$grid->addField('control');
		$grid->label('Control');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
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


		$grid->addField('transac');
		$grid->label('Transaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
			'formatter'     => 'ltransac'
		));


		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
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
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));

		$grid->addField('exento');
		$grid->label('Exento');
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

		$grid->addField('sobretasa');
		$grid->label('Iva A.');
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

		$grid->addField('reducida');
		$grid->label('Iva R.');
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

		$grid->addField('tasa');
		$grid->label('Iva G.');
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

		$grid->addField('reteiva');
		$grid->label('Retenci&oacute;n IVA');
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

		$grid->addField('reten');
		$grid->label('Retenci&oacute;n ISLR');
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

		$grid->addField('fafecta');
		$grid->label('Fact.Afectada');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ label:"Factura Afectada", size:10, maxlength: 8 }',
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


		$grid->addField('notae');
		$grid->label('Nota E.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('consigna');
		$grid->label('Consigna');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('reduiva');
		$grid->label('Reb. IVA G.');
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

		$grid->addField('rebamonto');
		$grid->label('R.Monto IVA G.');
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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('encxp');
		$grid->label('CxP');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
		));

		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight('210');
		$grid->setHeight('$(".centro-centro").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
			if (id){
				var ret = $(gridId1).getRowData(id);
				$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
				$(gridId2).trigger("reloadGrid");
				$.ajax({
					url: "'.base_url().$this->url.'tabla/"+id,
					success: function(msg){
						$("#ladicional").html(msg);
					}
				});
				if ( ret.fecha >  ret.actuali ) {
					$("#cprecios").show();
					$("#actualizar").show();
					$("#reversar").hide();
					$("#bcmonto").show();
					$("#transfer").hide();
					if ( ret.encxp == "S" ) {
						$("#actualicxp").hide();
						$("#revercxp").show();
					} else {
						$("#actualicxp").show();
						$("#revercxp").hide();
					}
				} else {
					$("#cprecios").hide();
					$("#actualizar").hide();
					$("#reversar").show();
					$("#bcmonto").hide();
					$("#transfer").show();
					$("#actualicxp").hide();
					$("#revercxp").hide();
				}
				$("#recargos").show();
			}},
			afterInsertRow:
			function( rid, aData, rowe){
				if(aData.fecha >  aData.actuali){
					if(aData.encxp == "S"){
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#BF800E" });
					}else{
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#166D05" });
					}
				
				}
				if(aData.tipo_doc == "XX"){
					$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#C90623" });
				}
			}
		');


		//$grid->setOndblClickRow('');

		$grid->setFormOptionsE('
				       closeAfterEdit:true,
				       mtype: "POST",
				       width: 350,
				       height:200,
				       closeOnEscape: true,
				       top: 50,
				       left:20,
				       recreateForm:true,
				       afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];}
		');

		$grid->setFormOptionsA('-');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('SCST','INCLUIR%'));

		$mod = ($this->datasis->sidapuede('SCST','MODIFICA%') || $this->datasis->sidapuede('SCST','SCSTMODI%'));

		$grid->setEdit( $mod ); //  $this->datasis->sidapuede('SCST','MODIFICA%'));

		$grid->setDelete( $this->datasis->sidapuede('SCST','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SCST','BUSQUEDA%'));

		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: scstadd, editfunc: scstedit, viewfunc: scstshow, delfunc: scstdel');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	function getdata(){
		$grid     = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE   = $grid->geneTopWhere('scst');
		$response = $grid->getData('scst', array(array()), array(), false, $mWHERE, '(tipo_doc="XX"),  (fecha>actuali) desc, fecha', 'desc');
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	function setdata(){
		//$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);

		if($oper == 'add'){
			echo 'Deshabilitado';
		}elseif($oper == 'edit'){

			if(!$this->datasis->sidapuede('SCST','2')){
				echo 'No tiene acceso a modificar';
				return false;
			}

			$posibles=array('serie','fafecta','vence','nfiscal','recep');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}else{
					$data[$ind]=trim($data[$ind]);
				}
			}

			$this->load->library('validation');
			if(!$this->validation->chfecha($data['vence'],'Y-m-d')){
				echo 'Fecha de vencimiento invalida';
				return false;
			}

			if(!$this->validation->chfecha($data['recep'],'Y-m-d')){
				echo 'Fecha de recepcion invalida';
				return false;
			}

			$row = $this->datasis->damerow("SELECT fecha,tipo_doc, TRIM(numero) AS numero,proveed,transac,control,TRIM(nfiscal) AS nfiscal,vence,recep FROM scst WHERE id=${id}");
			if(empty($row)){
				echo 'Registro no encontrado';
				return false;
			}
			$transac = $row['transac'];
			$control = $row['control'];

			if(isset($data['serie'])){
				$data['numero'] = substr($data['serie'],-8);
				if($data['numero'] !== $row['numero']){
					//Chequea si puede cambiar los valores
					$this->db->from('scst');
					$this->db->where('id <>'   ,$id);
					$this->db->where('fecha'   ,$row['fecha']);
					$this->db->where('tipo_doc',$row['tipo_doc']);
					$this->db->where('numero'  ,$data['numero']);
					$this->db->where('proveed' ,$row['proveed']);
					$cana = $this->db->count_all_results();
					if(!empty($cana)){
						echo 'Ya existe un registro con el mismo numero y el mismo proveedor.';
						return false;
					}
				}
			}

			$this->db->where('id'   , $id);
			$this->db->update('scst', $data);

			if($data['numero'] !== $row['numero']){
				//Cambia el detalle
				$this->db->where('control',$control);
				$this->db->update('itscst',array('numero'=>$data['numero']));

				//Cambia la retencion IVA
				$this->db->where('transac',$transac);
				$this->db->update('riva',array('numero'=>$data['numero']));

				//Cambia la retencion ISLR
				$this->db->where('idd'     ,$id);
				$this->db->where('origen'  ,'SCST');
				$this->db->update('gereten',array('numero'=>$data['numero']));

				//Cambia las aplicaciones
				$this->db->where('numero'  ,$row['numero']);
				$this->db->where('tipo_doc',$row['tipo_doc']);
				$this->db->where('cod_prv' ,$row['proveed']);
				$this->db->update('itppro' ,array('numero'=>$data['numero']));

				//Cambia la cuenta por cobrar
				$this->db->where('numero'  ,$row['numero']);
				$this->db->where('tipo_doc',$row['tipo_doc']);
				$this->db->where('cod_prv' ,$row['proveed']);
				$this->db->where('transac' ,$row['transac']);
				$this->db->where('fecha'   ,$row['recep']);
				$this->db->update('sprm'   ,array('numero'=>$data['numero']));
			}

			if($data['nfiscal'] !== $row['nfiscal']){
				//Cambia la retencion de IVA
				$this->db->where('transac',$transac);
				$this->db->update('riva'  ,array('nfiscal'=>$data['nfiscal']));

				//Cambia la CxC
				$this->db->where('transac' ,$transac);
				$this->db->where('tipo_doc',$row['tipo_doc']);
				$this->db->where('fecha'   ,$row['fecha']);
				$this->db->where('cod_prv' ,$row['proveed']);
				$this->db->update('sprm'   ,array('nfiscal'=>$data['nfiscal']));
			}

			if($data['vence'] != $row['vence']){
				$this->db->where('transac' ,$transac);
				$this->db->where('tipo_doc',$row['tipo_doc']);
				$this->db->where('fecha'   ,$row['recep']);
				$this->db->where('cod_prv' ,$row['proveed']);
				$this->db->update('sprm'   ,array('vence'=>$data['vence']));
			}

			if($data['recep'] != $row['recep']){
				// Cambia en sprm todos, en scst actuali, en riva emision, en itppro fecha
				$mSQL = 'UPDATE scst SET recep=?, actuali=? WHERE id=?';
				$this->db->query($mSQL, [$data['recep'],$data['recep'],$id]);
				
				$mSQL = 'UPDATE sprm SET fecha=? WHERE transac=?';
				$this->db->query($mSQL, [$data['recep'],$transac]);

				$mSQL = 'UPDATE itppro SET fecha=? WHERE transac=?';
				$this->db->query($mSQL, [$data['recep'],$transac]);

				$mSQL = 'UPDATE riva SET emision=? WHERE transac=?';
				$this->db->query($mSQL, [$data['recep'],$transac]);
			}

			logusu('scst','Registro control:'.$row['control'].' MODIFICADO, Transac: '.$transac.', '.json_encode($data));
			echo 'Registro Modificado';
		}elseif($oper == 'del'){
			echo 'Deshabilitado';
		}
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('posicion');
		$grid->label('Pos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 15 }',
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

		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 45 }',
		));

		$grid->addField('cantidad');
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

		$grid->addField('importe');
		$grid->label('Importe');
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

		$grid->addField('devcant');
		$grid->label('Faltante');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:5, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); $(elem).select(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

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

		$grid->addField('montoiva');
		$grid->label('Monto IVA');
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

		$grid->addField('control');
		$grid->label('Control');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('ultimo');
		$grid->label('Ultimo');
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


		$grid->addField('precio1');
		$grid->label('Precio1');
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

/*
		$grid->addField('precio2');
		$grid->label('Precio2');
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

		$grid->addField('precio3');
		$grid->label('Precio3');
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

		$grid->addField('precio4');
		$grid->label('Precio4');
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
*/
		$grid->addField('nentrega');
		$grid->label('N.Entrega');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));

		$grid->addField('rmargen');
		$grid->label('R.Margen');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));

		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
		));

		$grid->addField('flote');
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
		$grid->setHeight('170');
		//$grid->setTitle($this->titp);
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){if (id){var ret = $("#titulos").getRowData(id);}},
				cellEdit: true,
				cellsubmit: "remote",
				cellurl: "'.site_url($this->url.'setdatait/').'"
		');

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.nentrega!=""){
					$(this).jqGrid( "setCell", rid, "codigo","", {color:"#FFFFFF", background:"#95ACFE" });
				}
			}
		');

		$grid->setOndblClickRow('
		,ondblClickRow: function(id, row, col, e){
			itscstedit();
		}');

		$grid->setFormOptionsE('');
		$grid->setFormOptionsA('');
		$grid->setAfterSubmit('');

		#show/hide navigations buttons
		$grid->setAdd(true);
		$grid->setEdit(true);
		$grid->setDelete(true);
		$grid->setSearch(true);
		$grid->setRowNum(300);
		$grid->setShrinkToFit('false');

		#Set url
		//$grid->setUrlput(site_url($this->url.'setdata/'));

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
	function getdatait(){
		$id = intval($this->uri->segment(4));
		if($id == false){
			$id = $this->datasis->dameval('SELECT MAX(id) AS v FROM scst');
		}
		if(empty($id)) return '';
		$control = $this->datasis->dameval("SELECT control FROM scst WHERE id=${id}");

		$dbcontrol = $this->db->escape($control);
		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itscst');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itscst WHERE control=${dbcontrol}  ${orderby}";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Coloca la data en el Servidor por json
	function setdatait(){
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

			$posibles=array('devcant');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			$control = $cantidad = $tipo = '';
			$row  = $this->datasis->damerow("SELECT a.control,a.cantidad,b.tipo,a.codigo, a.transac  FROM itscst AS a JOIN sinv AS b ON a.codigo=b.codigo WHERE a.id=${id}");
			if(!empty($row)){
				$control  = $row['control'];
				$dbcontrol= $this->db->escape($control);
				$cantidad = floatval($row['cantidad']);
				$tipo     = trim($row['tipo']);
			}else{
				echo 'No existe el registro';
				return false;
			}

			if($tipo[0]=='S'){
				echo 'No se puede colocar faltante a un servicio';
				return false;
			}

			if(isset($data['devcant'])){
				if(!is_numeric($data['devcant'])){
					echo 'Datos invalidos';
					return false;
				}else{
					$data['devcant']=floatval($data['devcant']);
					if($data['devcant'] > $cantidad){
						echo 'No se puede devolver todo el producto';
						return false;
					}
				}
			}

			$tipo_doc = $numero = $fecha = '';
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scst WHERE control=${dbcontrol} AND (actuali < fecha OR actuali IS NULL)"));
			if($cana>0){
				$rowval = $this->datasis->damerow("SELECT tipo_doc, numero, fecha FROM scst WHERE control=${dbcontrol}");
				$tipo_doc = $rowval['tipo_doc'];
				$numero   = $rowval['numero'];
				$fecha    = $rowval['fecha'];
				if($tipo_doc=='FC'){
					$this->db->where('id'   , $id);
					$this->db->update('itscst', $data);
				}else{
					echo 'Solo se le puede colocar faltantes a las FC';
					return false;
				}
			}else{
				echo 'No se actualizar una compra actualizada';
				return false;
			}

			$opera = '';
			if($tipo_doc=='FC'){
				$opera = 'compra';
			}elseif($tipo_doc=='NC'){
				$opera = 'devolucion';
			}elseif($tipo_doc=='NE'){
				$opera = 'nota de entrega';
			}else{
				$opera = $tipo_doc;
			}

			logusu('scst',"Producto de ${opera} ${tipo_doc} ${numero} MODIFICADA, Fecha: ${fecha}, Transac: $row[transac], Control: ${control}, Codigo: $row[codigo], Cantidad: ${cantidad}, Faltante: $data[devcant]");

		} elseif($oper == 'del') {
			echo 'Deshabilitado';
		};
	}

	//*************************************************
	//  Informacion Adicional
	function tabla() {
		$id  = intval($this->uri->segment($this->uri->total_segments()));
		$mSQL= "SELECT proveed, transac, tipo_doc, numero, (actuali>=fecha) AS actl FROM scst WHERE id=${id}";
		$row = $this->datasis->damerow($mSQL);
		if(!empty($row)){
			$proveed  = $row['proveed'];
			$transac  = $row['transac'];
			$tipo_doc = $row['tipo_doc'];
			$numero   = $row['numero'];
			$actl     = intval($row['actl']);
		}else{
			return false;
		}
		$salida = '';
		$dbproveed = $this->db->escape($proveed);
		$dbtransac = $this->db->escape($transac);
		$dbtipo_doc= $this->db->escape($tipo_doc);
		$dbnumero  = $this->db->escape($numero);

		//Crea la CxP si es neceario
		if($actl>0 && ($tipo_doc=='FC' || $tipo_doc=='NC')){
			$mSQL = "SELECT COUNT(*) AS cana FROM sprm WHERE transac=${dbtransac} AND cod_prv=${dbproveed} AND tipo_doc=${dbtipo_doc} AND numero=${dbnumero}";
			$pasa = $this->datasis->dameval($mSQL);
			$pasa = intval($pasa);
			if($pasa == 0){
				$causado   = $this->datasis->fprox_numero('ncausado');
				$dbcausado = $this->db->escape($causado);
				$mSQL = "INSERT INTO sprm (cod_prv,nombre,tipo_doc,numero,fecha,vence,monto,impuesto,abonos,observa1,reteiva,
					causado,estampa,usuario,hora,transac,montasa,tasa,monadic,sobretasa,monredu,reducida,exento,reduiva,rebamonto)
				SELECT
					a.proveed,b.nombre,a.tipo_doc,a.numero,a.recep,a.vence,a.ctotal,a.cimpuesto,
					a.reteiva+a.reten,IF(a.tipo_doc='FC','FACTURA DE COMPRA',CONCAT('DEVOLUCION A FACTURA ',a.fafecta)),
					a.reteiva, ${dbcausado} AS causado,a.estampa,
					a.usuario,a.hora,a.transac,a.cgenera,a.civagen,a.cadicio,a.civaadi, a.creduci,
					a.civared,a.cexento,reduiva,crebamonto
				FROM scst AS a
				JOIN sprv AS b ON a.proveed=b.proveed
				WHERE a.id=${id} AND a.actuali>=a.fecha AND a.tipo_doc IN ('FC','NC')";
				$ban = $this->db->query($mSQL);
				//if(!$ban){ memowrite($mSQL,'scst');}
				$salida.= '*';
			}
		}

		// Cuentas por Cobrar
		$mSQL = "SELECT cod_prv, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos FROM sprm WHERE cod_prv = ${dbproveed} AND abonos <> monto AND tipo_doc <> 'AB' ORDER BY fecha DESC LIMIT 5";
		$query = $this->db->query($mSQL);
		$saldo = 0;
		if($query->num_rows() > 0){
			$salida .= '<br><table width=\'100%\' border=1>';
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td colspan=\'3\'>Movimiento Pendientes en CxP</td></tr>';
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td>Tp</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';
			$i = 1;
			foreach ($query->result_array() as $row){
				if($i < 6){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['tipo_doc'].'</td>';
					$salida .= '<td>'.$row['numero'].  '</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']-$row['abonos']).'</td>';
					$salida .= '</tr>';
				}
				if($i == 6){
					$salida .= '<tr>';
					$salida .= '<td colspan=\'3\'>Mas......</td>';
					$salida .= '</tr>';
				}
				if($row['tipo_doc'] == 'FC' or $row['tipo_doc'] == 'ND' or $row['tipo_doc'] == 'GI')
					$saldo += $row['monto']-$row['abonos'];
				else
					$saldo -= $row['monto']-$row['abonos'];
				$i ++;
			}
			$salida .= '<tr bgcolor=\'#D7C3C7\'><td colspan=\'4\' align=\'center\'>Saldo : '.nformat($saldo).'</td></tr>';
			$salida .= '</table>';
		}
		$query->free_result();
		echo $salida;
	}

	//******************************************************************
	// DataEdit Principal
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');

		$modbus=array(
			'tabla'   =>'sinv',
			'columnas'=>array(
				'codigo' =>'C&oacute;digo',
				'descrip'=>'Descripci&oacute;n'),
			'filtro'  =>array('codigo' =>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar'=>array(
				'codigo' => 'codigo_<#i#>',
				'descrip'=> 'descrip_<#i#>',
				'pond'   => 'costo_<#i#>',
				'iva'    => 'iva_<#i#>',
				'peso'   => 'sinvpeso_<#i#>',
			),
			'p_uri'=>array(4=>'<#i#>'),
			'script'  => array('post_modbus_sinv(<#i#>)'),
			'titulo'  =>'Buscar Art&iacute;culo',
			'where'   =>'activo = "S"');

		$sprvbus=array(
			'tabla'   =>'sprv',
			'columnas'=>array(
				'proveed' =>'C&oacute;digo Proveedor',
				'nombre'=>'Nombre',
				'rif'=>'RIF'),
			'filtro'  => array('proveed'=>'C&oacute;digo Proveedor','nombre'=>'Nombre'),
			'retornar'=> array('proveed'=>'proveed', 'nombre'=>'nombre'),
			'script'  => array('post_modbus_sprv()'),
			'titulo'  =>'Buscar Proveedor');

		$do = new DataObject('scst');
		$do->rel_one_to_many('itscst'  ,'itscst'  ,'control');
		$do->rel_one_to_many('gereten' ,'gereten' ,array('id'=>'idd'));
		$do->rel_one_to_many('scstordc','scstordc',array('control'=>'compra'));
		$do->pointer('sprv' ,'sprv.proveed=scst.proveed','sprv.nombre AS sprvnombre,sprv.reteiva AS sprvreteiva','left');
		$do->rel_pointer('itscst','sinv','itscst.codigo=sinv.codigo','sinv.descrip AS sinvdescrip, sinv.base1 AS sinvprecio1, sinv.base2 AS sinvprecio2, sinv.base3 AS sinvprecio3, sinv.base4 AS sinvprecio4, sinv.iva AS sinviva, sinv.peso AS sinvpeso,sinv.tipo AS sinvtipo');
		$do->where_rel_one_to_many('gereten',array('gereten.origen','SCST'));
		$do->order_by('itscst','itscst.posicion','desc');

		$edit = new DataDetails('Compras',$do);
		$edit->set_rel_title('itscst','Producto <#o#>');

		$edit->pre_process( 'insert','_pre_insert');
		$edit->pre_process( 'update','_pre_update');
		$edit->pre_process( 'delete','_pre_delete');
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->on_save_redirect=false;

		$edit->fecha = new DateonlyField('Fecha', 'fecha');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size = 12;
		$edit->fecha->rule ='required|chfecha';
		$edit->fecha->calendar=false;

		$edit->feafecta = new DateonlyField('Fecha Fac.Afectada', 'feafecta');
		$edit->feafecta->style ='display:none';
		$edit->feafecta->calendar=false;

		$edit->vence = new DateonlyField('Vence', 'vence');
		$edit->vence->insertValue = date('Y-m-d');
		$edit->vence->size = 12;
		$edit->vence->rule ='required|chfecha';
		$edit->vence->calendar=false;

		$edit->actuali = new DateonlyField('Actualizado', 'actuali');
		$edit->actuali->when=array('show');
		$edit->actuali->size = 10;
		$edit->actuali->mode ='autohide';
		$edit->actuali->calendar=false;

		$edit->recep = new DateonlyField('recibido', 'recibido');
		$edit->recep->size = 10;
		$edit->recep->mode = 'autohide';
		$edit->recep->when=array('show');
		$edit->recep->calendar=false;

		$edit->serie = new inputField('Documento Nro', 'serie');
		$edit->serie->size = 15;
		$edit->serie->autocomplete=false;
		$edit->serie->rule = 'required|callback_chdupli';
		$edit->serie->mode = 'autohide';
		$edit->serie->maxlength=20;

		$edit->fafecta = new inputField('Fact.Afectada', 'fafecta');
		$edit->fafecta->size = 15;
		$edit->fafecta->autocomplete=false;
		$edit->fafecta->rule = 'condi_required|callback_chproveeddev';
		$edit->fafecta->maxlength=10;

		$edit->proveed = new inputField('Proveedor', 'proveed');
		$edit->proveed->size     = 7;
		$edit->proveed->autocomplete=false;
		$edit->proveed->rule     = 'required';
		$edit->proveed->append($this->datasis->modbus($sprvbus));

		$edit->nombre = new hiddenField('Nombre', 'nombre');
		$edit->nombre->size = 50;
		$edit->nombre->maxlength=40;

		$edit->aplrete  = new hiddenField('aplrete', 'aplrete');

		$edit->sprvreteiva = new hiddenField('', 'sprvreteiva');
		$edit->sprvreteiva->pointer=true;
		$contribu= $this->datasis->traevalor('CONTRIBUYENTE');
		$rif     = $this->datasis->traevalor('RIF');
		if($contribu=='ESPECIAL' && strtoupper($rif[0])!='V'){
			$edit->sprvreteiva->insertValue='75';

			$tipo_doc=$edit->get_from_dataobjetct('tipo_doc');
			if($tipo_doc=='NC'){
				$reteiva = floatval($edit->get_from_dataobjetct('reteiva'));
				if($reteiva>0){
					$edit->aplrete->insertValue = '1';
				}else{
					$edit->aplrete->insertValue = '0';
				}
			}else{
				$edit->aplrete->insertValue = '1';
			}
		}else{
			$edit->aplrete->insertValue = '0';
		}

		$edit->cfis = new inputField('Control Fiscal', 'nfiscal');
		$edit->cfis->size = 15;
		$edit->cfis->autocomplete=false;
		//$edit->cfis->rule = 'required';
		$edit->cfis->maxlength=12;

		$edit->almacen = new  dropdownField ('Almac&eacute;n', 'depo');
		$edit->almacen->rule = 'required|existecaub';
		$edit->almacen->style= 'width:100px;';
		$edit->almacen->insertValue=trim($this->datasis->traevalor('ALMACEN'));

		// Si se obliga la compra a un solo almacen
		$alma = trim($this->datasis->traevalor('SCSTALMACEN','Obliga almacen de compras'));
		$malmsql = 'SELECT ubica, CONCAT(ubica," ",ubides) nombre FROM caub WHERE gasto<>"S" AND invfis="N" ORDER BY ubica';
		if( $alma <> '' ){
			$check = $this->datasis->dameval('SELECT COUNT(*) FROM caub WHERE ubica="'.$alma.'" AND gasto<>"S" AND invfis="N"');
			if( $check == 1 ){
				$edit->almacen->insertValue = $alma;
				$malmsql = 'SELECT ubica, CONCAT(ubica," ",ubides) nombre FROM caub WHERE ubica = "'.$alma.'"';
			}
		}
		$edit->almacen->options($malmsql);

		$edit->tipo = new dropdownField('Tipo', 'tipo_doc');
		$edit->tipo->option('FC','Factura a Cr&eacute;dito');
		$edit->tipo->option('NC','Nota de Cr&eacute;dito');
		$edit->tipo->option('NE','Nota de Entrega');
		$edit->tipo->rule    = 'required';
		$edit->tipo->style   = 'width:100px;';
		$edit->tipo->onchange= 'chtipodoc()';

		$edit->moneda = new dropdownField('Moneda', 'moneda');
		$edit->moneda->option('VES','Bolivar');
		$edit->moneda->option('USD','US dolar');
		$edit->moneda->style='width:100px;';
		$edit->moneda->onchange='cmoneda()';

		$edit->peso  = new hiddenField('Peso', 'peso');
		$edit->peso->size = 20;
		$edit->peso->css_class='inputnum';

		$edit->orden  = new inputField('Orden', 'orden');
		$edit->orden->when=array('show');
		$edit->orden->size = 15;

		$edit->credito  = new inputField('Cr&eacute;dito', 'credito');
		$edit->credito->size = 12;
		$edit->credito->css_class='inputnum';
		$edit->credito->when=array('show');

		$edit->montotot  = new inputField('Subtotal', 'montotot');
		$edit->montotot->size = 15;
		$edit->montotot->autocomplete=false;
		$edit->montotot->css_class='inputnum';
		$edit->montotot->db_name  = 'montototr';

		$edit->montoiva  = new inputField('IVA', 'montoiva');
		$edit->montoiva->size = 15;
		$edit->montoiva->autocomplete=false;
		$edit->montoiva->css_class='inputnum';
		$edit->montoiva->db_name  = 'montoivar';

		$edit->montonet  = new hiddenField('Total', 'montonet');
		$edit->montonet->db_name  = 'montonetr';

		$edit->anticipo  = new inputField('Anticipo', 'anticipo');
		$edit->anticipo->size = 12;
		$edit->anticipo->css_class='inputnum';
		$edit->anticipo->when=array('show');

		$edit->inicial  = new inputField('Contado', 'inicial');
		$edit->inicial->size = 12;
		$edit->inicial->css_class='inputnum';
		$edit->inicial->when=array('show');

		$edit->rislr  = new inputField('Retenci&oacute;n ISLR', 'reten');
		$edit->rislr->size = 12;
		$edit->rislr->css_class='inputnum';
		$edit->rislr->when=array('show');

		$edit->riva  = new inputField('Ret. IVA', 'reteiva');
		$edit->riva->size = 11;
		$edit->riva->css_class='inputnum';

		$edit->mdolar  = new inputField('Monto US $', 'mdolar');
		$edit->mdolar->size = 12;
		$edit->mdolar->css_class='inputnum';
		$edit->mdolar->insertValue = '0.00';
		//$edit->mdolar->when=array('show');

		//$cambio = $this->db->dameval('SELECT * FROM mone')

		$edit->cdolar  = new inputField('Cambio', 'cdolar');
		$edit->cdolar->size = 12;
		$edit->cdolar->css_class   = 'inputnum';
		$tasa = $this->datasis->tasafecha('','oficial');
		$edit->cdolar->insertValue = "$tasa";

		$scstpolit = $this->datasis->traevalor('SCSTPPAGOPOLIT','Permite registrar en pronto pago en compras (s/N)');
		if($scstpolit=='S'){
			$edit->ppago  = new inputField('Desc. Pronto Pago', 'ppago');
			$edit->ppago->rule='positive';
		}else{
			$edit->ppago  = new hiddenField('', 'ppago');
			$edit->ppago->insertValue='0';
		}
		
		$edit->ppago->size = 12;
		$edit->ppago->css_class='inputnum';
		$edit->ppago->onkeyup='activadesc()';
		$edit->ppago->title='Este descuento se va a tomar en cuenta para el costo de los productos';

		$edit->observa1 = new textareaField('Observaci&oacute;n', 'observa1');
		$edit->observa1->cols=60;
		$edit->observa1->rows=2;

		$edit->observa2 = new textareaField('Observaci&oacute;n', 'observa2');
		$edit->observa2->when=array('show');
		$edit->observa2->rows=3;

		$edit->observa3 = new textareaField('Observaci&oacute;n', 'observa3');
		$edit->observa3->when=array('show');
		$edit->observa3->rows=3;

		$vreduiva = $this->datasis->traevalor('REDUIVA','Aplica reduccion del iva');
		if($vreduiva=='S'){
			$edit->pelectro = new checkboxField('Rebaja IVA', 'pelectro', 'S','N');
			$edit->pelectro->insertValue  = 'N';
			$edit->pelectro->rule         = 'enum[S,N]';
			$edit->pelectro->onchange     = 'man_reduiva = false; aplivatar(true);';

			$edit->reduiva = new inputField('', 'reduiva');
			$edit->reduiva->type        = 'inputhidden';
			$edit->reduiva->insertValue = '0';
			$edit->reduiva->showformat  = 'integer';

			$edit->rebamonto = new inputField('','rebamonto');
			$edit->rebamonto->type        = 'inputhidden';
			$edit->rebamonto->insertValue = '0';
			$edit->rebamonto->showformat  = 'decimal';
		}

		//**************************************************************
		// Campos para el detalle
		//

		$edit->codigo = new inputField('C&oacute;digo', 'codigo_<#i#>');
		$edit->codigo->size=12;
		$edit->codigo->autocomplete=false;
		$edit->codigo->rule     = 'required|callback_chcodigoa';
		$edit->codigo->db_name  = 'codigo';
		$edit->codigo->rel_id   = 'itscst';

		$edit->posicion = new inputField('Pos', 'posicion_<#i#>');
		$edit->posicion->autocomplete=false;
		$edit->posicion->db_name  = 'posicion';
		$edit->posicion->rel_id   = 'itscst';
		$edit->posicion->style    = 'background:none;border:0;margin:0;text-aling:rigth;font-size:0.7em;padding:0;width:100%';
		$edit->posicion->css_class='inputnum';

		$edit->descrip = new hiddenField('Descripci&oacute;n', 'descrip_<#i#>');
		$edit->descrip->size     =30;
		$edit->descrip->db_name  ='descrip';
		$edit->descrip->maxlength=12;
		$edit->descrip->rel_id  ='itscst';

		$edit->cantidad = new inputField('Cantidad', 'cantidad_<#i#>');
		$edit->cantidad->db_name      = 'cantidad';
		$edit->cantidad->css_class    = 'inputnum';
		$edit->cantidad->rel_id       = 'itscst';
		$edit->cantidad->maxlength    = 10;
		$edit->cantidad->size         =  8;
		$edit->cantidad->autocomplete = false;
		$edit->cantidad->onkeyup      = 'importe(<#i#>);diasinv(<#i#>)';
		$edit->cantidad->rule         = 'required|positive';
		$edit->cantidad->showformat   = 'decimal';

		$edit->costo = new inputField('Costo', 'costo_<#i#>');
		$edit->costo->css_class       = 'inputnum';
		$edit->costo->rule            = 'required|positive';
		$edit->costo->onkeyup         = 'importe(<#i#>)';
		$edit->costo->size            = 11;
		$edit->costo->autocomplete    = false;
		$edit->costo->db_name         = 'costor';
		$edit->costo->rel_id          = 'itscst';
		$edit->costo->showformat      = 'decimal';
		//$edit->costo->style         = 'width:85px;';

		$edit->importe = new inputField('Importe', 'importe_<#i#>');
		$edit->importe->rule          = 'numeric';
		$edit->importe->db_name       = 'importer';
		$edit->importe->size          = 12;
		$edit->importe->rel_id        = 'itscst';
		$edit->importe->autocomplete  = false;
		$edit->importe->onkeyup       = 'costo(<#i#>)';
		$edit->importe->css_class     = 'inputnum';
		$edit->importe->showformat    = 'decimal';

		//**************************************************************
		//Importe dolar
		//
		$edit->endolar = new inputField('Imported', 'endolar_<#i#>');
		$edit->endolar->rule          = 'numeric';
		$edit->endolar->db_name       = 'importerd';
		$edit->endolar->size          = 12;
		$edit->endolar->rel_id        = 'itscst';
		$edit->endolar->autocomplete  = false;
		//$edit->imported->onkeyup       = 'costo(<#i#>)';
		$edit->endolar->css_class     = 'inputnum';
		$edit->endolar->showformat    = 'decimal';
		//
		//**************************************************************

		$edit->marcado = new hiddenField('PVP', 'marcado_<#i#>');
		$edit->marcado->rule          = 'numeric';
		$edit->marcado->db_name       = 'marcado';
		$edit->marcado->size          = 9;
		$edit->marcado->rel_id        = 'itscst';
		$edit->marcado->autocomplete  = false;
		$edit->marcado->css_class     = 'inputnum';
		$edit->marcado->showformat    = 'decimal';

		$edit->sinvpeso = new hiddenField('', 'sinvpeso_<#i#>');
		$edit->sinvpeso->db_name      = 'sinvpeso';
		$edit->sinvpeso->rel_id       = 'itscst';
		$edit->sinvpeso->pointer      = true;

		$edit->sinvtipo = new hiddenField('', 'sinvtipo_<#i#>');
		$edit->sinvtipo->db_name      = 'tipo';
		$edit->sinvtipo->rel_id       = 'itscst';

		$edit->iva = new hiddenField('Impuesto', 'iva_<#i#>');
		$edit->iva->db_name           = 'iva';
		$edit->iva->rel_id            = 'itscst';
		$edit->iva->showformat        = 'decimal';

		$edit->nentrega = new hiddenField('Nota de entrega', 'nentrega_<#i#>');
		$edit->nentrega->autocomplete=false;
		$edit->nentrega->rule     = 'callback_chnentrega[<#i#>]';
		$edit->nentrega->db_name  = 'nentrega';
		$edit->nentrega->rel_id   = 'itscst';

		$edit->aplica = new dropdownField('', 'aplica_<#i#>');
		$edit->aplica->option('M','Monto');
		$edit->aplica->option('P','Peso');
		$edit->aplica->option('N','No costea');
		$edit->aplica->rel_id = 'itscst';
		$edit->aplica->rule   = 'enum[P,M,N]';
		$edit->aplica->style  = 'width:85px;';
		$edit->aplica->insertValue='M';
		$edit->aplica->db_name   = 'aplica';
		$edit->aplica->style='display:none';
		$edit->aplica->title='Si este renglon se costea por monto, peso o no costea';

		$edit->apldesc = new checkboxField('', 'apldesc_<#i#>', 'S','N');
		$edit->apldesc->insertValue = 'S';
		$edit->apldesc->rule        = 'enum[S,N]';
		$edit->apldesc->rel_id      = 'itscst';
		$edit->apldesc->db_name     = 'apldesc';
		$edit->apldesc->style       = 'display:none';
		$edit->apldesc->title       = 'Tildar si el descuento pronto pago afecta este renglón';

		$edit->lote = new hiddenField('Lote', 'lote_<#i#>');
		$edit->lote->size         = 12;
		$edit->lote->autocomplete = false;
		$edit->lote->db_name      = 'lote';
		$edit->lote->rel_id       = 'itscst';

		$edit->flote = new dateOnlyField('Fecha Lote', 'flote_<#i#>','d/m/Y');
		$edit->flote->size     = 12;
		$edit->flote->style    = 'display:none;';
		$edit->flote->rule     = 'chfecha';
		$edit->flote->calendar = false;
		$edit->flote->db_name  = 'flote';
		$edit->flote->rel_id   = 'itscst';

		//fin de campos para detalle

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));


		//**************************************************************
		//Campos para el detalle reten
		//
		$edit->codigorete = new dropdownField('','codigorete_<#i#>');
		$edit->codigorete->option('','Seleccionar');
		$edit->codigorete->options('SELECT TRIM(codigo) AS codigo,TRIM(CONCAT_WS("-",tipo,codigo,activida)) AS activida FROM rete WHERE activo="S" ORDER BY tipo,codigo');
		$edit->codigorete->db_name='codigorete';
		$edit->codigorete->rule   ='max_length[4]';
		$edit->codigorete->style  ='width: 320px';
		$edit->codigorete->rel_id ='gereten';
		$edit->codigorete->onchange='post_codigoreteselec(<#i#>,this.value)';

		$edit->base = new inputField('base','base_<#i#>');
		$edit->base->db_name      = 'base';
		$edit->base->rule         = 'numeric|positive';
		$edit->base->css_class    = 'inputnum';
		$edit->base->size         = 12;
		$edit->base->autocomplete = false;
		$edit->base->rel_id       = 'gereten';
		$edit->base->maxlength    = 17;
		$edit->base->onkeyup      = 'importerete(<#i#>)';
		$edit->base->onfocus      = 'restarete(<#i#>)';
		$edit->base->showformat   = 'decimal';

		$edit->porcen = new inputField('porcen','porcen_<#i#>');
		$edit->porcen->db_name    = 'porcen';
		$edit->porcen->rule       = 'max_length[5]|numeric|positive';
		$edit->porcen->css_class  = 'inputnum';
		$edit->porcen->size       = 7;
		$edit->porcen->rel_id     = 'gereten';
		$edit->porcen->readonly   = true;
		$edit->porcen->maxlength  = 5;
		$edit->porcen->showformat = 'decimal';
		$edit->porcen->type       = 'inputhidden';

		$edit->monto = new inputField('monto','monto_<#i#>');
		$edit->monto->db_name    = 'monto';
		$edit->monto->rule       = 'numeric|positive';
		$edit->monto->css_class  = 'inputnum';
		$edit->monto->rel_id     = 'gereten';
		$edit->monto->size       = 12;
		$edit->monto->readonly   = true;
		$edit->monto->maxlength  = 17;
		$edit->monto->showformat = 'decimal';
		$edit->monto->type       = 'inputhidden';
		//
		//Fin de campos para detalle
		//*****************************

		//*****************************
		//Campos relacionados con ordc
		//
		$edit->ordc = new hiddenField('', 'ordc_<#i#>');
		$edit->ordc->db_name  ='orden';
		$edit->ordc->rel_id   ='scstordc';
		//
		//Fin de campos ordc
		//*****************************

		$recep  = strtotime($edit->get_from_dataobjetct('recep'));
		$fecha  = strtotime($edit->get_from_dataobjetct('fecha'));
		$actuali= strtotime($edit->get_from_dataobjetct('actuali'));

		if($actuali < $fecha){
			$control=$this->rapyd->uri->get_edited_id();
			$accion="javascript:window.location='".site_url('compras/scst/actualizar/'.$control)."'";
			$accio2="javascript:window.location='".site_url('compras/scst/cprecios/'.$control)."'";
			$accio3="javascript:window.location='".site_url('compras/scst/montoscxp/modify/'.$control)."'";

			$edit->button_status('btn_actuali','Actualizar'     ,$accion,'TR','show');
			$edit->button_status('btn_precio' ,'Asignar precios',$accio2,'TR','show');
			$edit->button_status('btn_cxp'    ,'Ajuste CxP'     ,$accio3,'TR','show');
			$edit->buttons('save', 'delete','modify', 'exit','add_rel','add');
		} else {
			$control=$this->rapyd->uri->get_edited_id();
			$accion="javascript:window.location='".site_url('compras/scst/reversar/'.$control)."'";
			$edit->button_status('btn_reversar','Reversar'     ,$accion,'TR','show');
			$edit->buttons('save', 'exit','add_rel');
		}

		if($this->genesal){
			$edit->build();
			$smenu['link']    =  barra_menu('201');
			$data['smenu']    =  $this->load->view('view_sub_menu', $smenu,true);
			$conten['form']   =& $edit;
			$conten['solo']   = $this->solo;
			$conten['tolera'] = $this->tolera;
			$ffecha=$edit->get_from_dataobjetct('fecha');
			$conten['alicuota']=$this->datasis->ivaplica(($ffecha==false)? null : $ffecha);
			if($this->solo){
				$this->load->view('view_compras', $conten);
			} else {
				$data['script']  = script('jquery.js');
				$data['script'] .= script('jquery-ui.js');
				$data['script'] .= script('plugins/jquery.numeric.pack.js');
				$data['script'] .= script('plugins/jquery.floatnumber.js');
				$data['script'] .= script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
				$data['script'] .= phpscript('nformat.js');

				$data['head']    = $this->rapyd->get_head();
				$data['head']   .= style('redmond/jquery-ui-1.8.1.custom.css');

				$data['content'] = $this->load->view('view_compras', $conten, true);
				$data['title']   = heading('Compras');
				$this->load->view('view_ventanas', $data);
			}
		}else{
			$edit->on_save_redirect=false;
			$edit->build();
			if($edit->on_success()){
				$this->claves=$edit->_dataobject->pk;
				$this->claves['control']=$edit->_dataobject->get('control');
				$rt= 'Compra Guardada';
			}elseif($edit->on_error()){
				$rt= html_entity_decode(preg_replace('/<[^>]*>/', '', $edit->error_string));
			}
			return $rt;
		}
	}

	//Obliga el campo segun el tipo
	function chobligatipo($val,$tipo){
		$tipo_doc = $this->input->post('tipo_doc');
		if($tipo_doc==$tipo && $val==''){
			$this->validation->set_message('chobligatipo', "El campo %s es necesario cuando el tipo es ${tipo}");
			return false;
		}
		return true;
	}

	//******************************************************************
	//
	function solo(){
		$this->solo = true;
		$id = $this->uri->segment($this->uri->total_segments());

		//Creando Compra
		if($this->rapyd->uri->is_set('create') || $this->rapyd->uri->is_set('modify')){
			$edit = $this->dataedit();
		}elseif($this->rapyd->uri->is_set('insert') || $this->rapyd->uri->is_set('update') || $this->rapyd->uri->is_set('do_delete')){
			$this->genesal = false;
			$rt = $this->dataedit();
			$id = (isset($this->claves['id']))? $this->claves['id'] :0;
			if(strlen($rt) > 0 ){
				$rtjson=array('id'=> $id,'mensaje'=> utf8_encode(str_replace("\n",'<br />',$rt)));
				if($rt=='Compra Guardada'){
					$rtjson=array(
						'status' => 'A',
						'mensaje'=> utf8_encode(str_replace("\n",'<br />',$rt)),
						'pk'     => array('id' => $id)
					);
				}else{
					$rtjson=array(
						'status' => 'C',
						'mensaje'=> utf8_encode(str_replace("\n",'<br />',$rt)),
						'pk'     => array('id' => $id)
					);
				}
				echo json_encode($rtjson);
			}else{
				$rtjson=array(
					'status' => 'C',
					'mensaje'=> 'Error Desconocido',
					'pk'     => array('id' => $id)
				);
				echo json_encode($rtjson);
			}
		}elseif($id == 'process'){
			$control = $this->uri->segment($this->uri->total_segments()-1);
			$rt = $this->actualizar($control);
			if(strlen($rt[1]) > 0)
				if($rt[0] === false) $p = 'E'; else $p='A';
				$rtjson = array('status'=>$p, 'id'=> $control, 'mensaje'=> $rt[1]);
				echo json_encode($rtjson);
		}else{
			$modo = $this->uri->segment($this->uri->total_segments()-1);

			if($modo == 'actualizar'){
				$this->actualizar($id);
			}elseif( $modo == 'reversar'){
				$rt = $this->reversar($id);
				echo $rt;
			}elseif( $modo == 'cprecios'){
				$rt = $this->cprecios($id);
				echo $rt;
			}else{
				if($modo == 'update') $this->genesal = false;
				$rt = $this->dataedit();

				if($rt == 'Compra Guardada'){
					$p='A';
					$rtjson=array(
						'status' => $p,
						'mensaje'=> $rt,
						'pk'     => array('id' => $id)
					);
					echo json_encode($rtjson);
				}else{
					$p='C';
				}
			}
		}
	}

	//******************************************************************
	// Precios
	function cprecios($control){
		$this->rapyd->uri->keep_persistence();
		$this->rapyd->load('datagrid','fields');

		$error='';
		$msj  ='';

		if($this->input->post('scstp_1') !== false){
			$precio1=$this->input->post('scstp_1');
			$precio2=$this->input->post('scstp_2');
			$precio3=$this->input->post('scstp_3');
			$precio4=$this->input->post('scstp_4');

			foreach(array_keys($precio1) as $ind){
				$pt1 = $precio1[$ind]>=$precio2[$ind] && $precio2[$ind]>=$precio3[$ind] && $precio3[$ind]>=$precio4[$ind];
				$pt2 = $precio1[$ind]>0 && $precio2[$ind]>0 && $precio3[$ind]>0 && $precio4[$ind]>0;
				if($pt1 && $pt2){
					$data=array(
						'precio1'=>$precio1[$ind],
						'precio2'=>$precio2[$ind],
						'precio3'=>$precio3[$ind],
						'precio4'=>$precio4[$ind]
					);

					$where = 'id = '.$this->db->escape($ind);
					$mSQL = $this->db->update_string('itscst',$data,$where);
					$ban=$this->db->simple_query($mSQL);
				}else{
					$error='Los precios deben cumplir esta regla (precio 1 >= precio 2 >= precio 3 >= precio 4) y mayores a cero';
				}
			}
			if(strlen($error)==0){
				$msj='Nuevos Precios guardados';
			}
			if ( $this->solo )
				return '{"status":"C","id":"'.$control.'" ,"mensaje":"'.$msj.$error.'"}';
		}

		if ( $this->solo )
			$ggrid =form_open('/compras/scst/solo/cprecios/'.$control, array("id" => "df1"));
		else
			$ggrid =form_open('/compras/scst/cprecios/'.$control);

		function costo($formcal,$pond,$ultimo,$standard,$existen,$itcana){
			$CI =& get_instance();
			$costo_pond=$CI->_pond($existen,$itcana,$pond,$ultimo);
			return $CI->_costos($formcal,$costo_pond,$ultimo,$standard);
		}

		function margen($formcal,$pond,$ultimo,$standard,$existen,$itcana,$precio,$iva){
			$costo=costo($formcal,$pond,$ultimo,$standard,$existen,$itcana);
			if($precio==0) return 0;
			return round(100-(($costo*100)/($precio/(1+($iva/100)))),2);
		}

		function tcosto($id,$iva,$formcal,$pond,$ultimo,$standard,$existen,$itcana){
			$costo=costo($formcal,$pond,$ultimo,$standard,$existen,$itcana);
			$rt = nformat($costo);
			$rt.= '<input type="hidden" id="costo['.$id.']" name="costo['.$id.']" value="'.$costo.'" />';
			$rt.= '<input type="hidden" id="iva['.$id.']" name="iva['.$id.']" value="'.$iva.'" />';
			return $rt;
		}

		$grid = new DataGrid('Precios de art&iacute;culos');
		$grid->use_function('costo','margen','tcosto');
		$grid->order_by('descrip');
		$select=array('b.codigo','b.descrip','b.formcal','a.costo','b.ultimo','b.pond','b.standard','a.id',
					  'a.precio1 AS scstp_1','a.precio2 AS scstp_2','a.precio3 AS scstp_3','a.precio4 AS scstp_4',
					  'b.precio1 AS sinvp1' ,'b.precio2 AS sinvp2' ,'b.precio3 AS sinvp3' ,'b.precio4 AS sinvp4',
					  'b.formcal','a.cantidad','b.existen','b.iva'
					);
		$grid->db->select($select);
		$grid->db->from('itscst AS a');
		$grid->db->join('sinv AS b','a.codigo=b.codigo');
		$grid->db->where('control' , $control);

		//$grid->column('C&oacute;digo'     , '' );
		$grid->column_orderby('Descripci&oacute;n', '<b><#codigo#></b><br><#descrip#>', 'descrip');

		$ittt=array('sinvp1','sinvp2','sinvp3','sinvp4');
		$itt=array('scstp_1','scstp_2','scstp_3','scstp_4');
		foreach ($itt as $id=>$val){
			$ind = $val;

			$campo = new inputField('Campo', $ind);
			$campo->grid_name = $ind.'[<#id#>]';
			$campo->status    = 'modify';
			$campo->size      = 8;
			$campo->autocomplete = false;
			$campo->css_class = 'inputnum';
			$campo->append('<#'.$ittt[$id].'#>');
			$campo->disable_paste = true;

			$grid->column('Precio '.($id+1) , $campo,'align=\'center\'');
		}

		$itt=array('margen_1','margen_2','margen_3','margen_4');
		foreach ($itt as $id=>$val){
			$ind = $val;

			$campo = new inputField('Campo', $ind);
			$campo->grid_name=$ind.'[<#id#>]';
			$campo->pattern  ='<margen><#formcal#>|<#pond#>|<#costo#>|<#standard#>|<#existen#>|<#cantidad#>|<#scstp_'.($id+1).'#>|<#iva#></margen>';
			$campo->status   ='modify';
			$campo->size     =3;
			$campo->autocomplete=false;
			$campo->css_class='inputnum';
			$campo->disable_paste=true;

			$grid->column('Marg.'.($id+1) , $campo,'align=\'center\'');
		}
		$grid->column('Costo' , '<tcosto><#id#>|<#iva#>|<#formcal#>|<#pond#>|<#costo#>|<#standard#>|<#existen#>|<#cantidad#></tcosto>','align=\'right\'');

		if ( !$this->solo ){
			$action = "javascript:window.location='".site_url('compras/scst/dataedit/show/'.$control)."'";
			$grid->button('btn_regresa', 'Regresar', $action, 'TR');
			$grid->submit('pros', 'Guardar','BR');
		}

		$grid->build();

		$ggrid .= $grid->output;
		$ggrid .= form_close();

		$script='<script language="javascript" type="text/javascript">
		$(function(){
			$(".inputnum").numeric(".");
			$(".inputonlynum").numeric();
			$(\'input[name^="margen_"]\').keyup(function() {
				nom=this.name;
				pos0=this.name.lastIndexOf("_");
				pos1=this.name.lastIndexOf("[");
				pos2=this.name.lastIndexOf("]");
				if(pos0>0 && pos1>0 && pos2>0){
					idp = this.name.substring(pos0+1,pos1);
					ind = this.name.substring(pos1+1,pos2);

					costo  = Number($("#costo\\\["+ind+"\\\]").val());
					iva    = Number($("#iva\\\["+ind+"\\\]").val());
					margen = Number($(this).val());

					precio = roundNumber((costo*100/(100-margen))*(1+(iva/100)),2);
					$("#scstp_"+idp+"\\\["+ind+"\\\]").val(precio);
				}
			});

			$(\'input[name^="scstp_"]\').keyup(function() {
				nom=this.name;
				pos0=this.name.lastIndexOf("_");
				pos1=this.name.lastIndexOf("[");
				pos2=this.name.lastIndexOf("]");
				if(pos0>0 && pos1>0 && pos2>0){
					idp = this.name.substring(pos0+1,pos1);
					ind = this.name.substring(pos1+1,pos2);

					precio = Number($(this).val());
					costo  = Number($("#costo\\\["+ind+"\\\]").val());
					iva    = Number($("#iva\\\["+ind+"\\\]").val());

					margen=roundNumber(100-((costo*100)/(precio/(1+(iva/100)))),2);
					$("#margen_"+idp+"\\\["+ind+"\\\]").val(margen);
				}
			});
		});
		</script>';
		$data['content']  = '<div class="alert">'.$error.'</div>';
		$data['content'] .= '<div>'.$msj.'</div>';
		$data['content'] .= $ggrid;

		if ( $this->solo ){
			$mensaje = "<table><tr><td>Mensaje: ".$msj."</td><td>Error: ".$error."</td></tr></table>\n";
			return $script."\n".$data['content'];
		} else {
			$data['title']    = heading('Cambio de precios');
			$data['script']   = $script;
			$data['script']  .= phpscript('nformat.js');
			$data['head']     = $this->rapyd->get_head();
			$data['head']     = script('jquery.pack.js');
			$data['head']     = script('plugins/jquery.numeric.pack.js');
			$data['head']     = script('plugins/jquery.floatnumber.js');
			$data['head']    .= styledi('estilos.css');
			$this->load->view('view_ventanas', $data);
		}
	}

	//******************************************************************
	function montoscxp(){
		$this->rapyd->load('dataedit');
		$control=$this->rapyd->uri->get_edited_id();

		$edit = new DataEdit('Compras','scst');
		$edit->pre_process('insert' , '_pre_cxp_insert');
		$edit->pre_process('update' , '_pre_cxp_update');
		$edit->pre_process('delete' , '_pre_cxp_delete');
		$edit->post_process('update','_post_cxp_update');
		$edit->on_save_redirect=false;

		$ffecha=$edit->get_from_dataobjetct('fecha');
		$alicuota=$this->datasis->ivaplica(($ffecha==false)? null : $ffecha);

		$vreduiva = $this->datasis->traevalor('REDUIVA','Aplica reduccion del iva');
		if($vreduiva=='S'){
			$edit->reduiva = new inputField('Rebaja IVA', 'reduiva');
			$edit->reduiva->type        = 'inputhidden';
			$edit->reduiva->insertValue = '0';
			$edit->reduiva->showformat  = 'integer';

			$edit->rebamonto = new inputField('','rebamonto');
			$edit->rebamonto->type        = 'inputhidden';
			$edit->rebamonto->db_name     = 'crebamonto';
			$edit->rebamonto->insertValue = '0';
			$edit->rebamonto->showformat  = 'decimal';
		}

		//Para CXP
		$edit->cexento = new inputField('Excento', 'cexento');
		$edit->cexento->size         = 15;
		$edit->cexento->autocomplete = false;
		$edit->cexento->showformat   = 'decimal';
		$edit->cexento->onkeyup      = 'ctotales()';
		$edit->cexento->rule         = 'numeric';
		$edit->cexento->css_class    = 'inputnum';

		$edit->cgenera = new inputField('Base imponible tasa General', 'cgenera');
		$edit->cgenera->size         = 15;
		$edit->cgenera->onkeyup      = 'cal_iva('.$alicuota['tasa'].',\'civagen\',this.value)';
		$edit->cgenera->css_class    = 'inputnum';
		$edit->cgenera->showformat   = 'decimal';
		$edit->cgenera->rule         = 'numeric';
		$edit->cgenera->autocomplete = false;

		$edit->civagen = new inputField('Monto alicuota tasa General', 'civagen');
		$edit->civagen->size         = 10;
		$edit->civagen->autocomplete = false;
		$edit->civagen->showformat   = 'decimal';
		$edit->civagen->onkeyup      = 'cal_base('.$alicuota['tasa'].',\'cgenera\',this.value)';
		$edit->civagen->rule         = 'numeric';
		$edit->civagen->css_class    = 'inputnum';

		$edit->creduci = new inputField('Base imponible tasa Reducida', 'creduci');
		$edit->creduci->size         = 15;
		$edit->creduci->autocomplete = false;
		$edit->creduci->showformat   = 'decimal';
		$edit->creduci->onkeyup      = 'cal_iva('.$alicuota['redutasa'].',\'civared\',this.value)';
		$edit->creduci->rule         = 'numeric';
		$edit->creduci->css_class    = 'inputnum';

		$edit->civared = new inputField('Monto alicuota tasa Reducida', 'civared');
		$edit->civared->size         = 10;
		$edit->civared->autocomplete = false;
		$edit->civared->showformat   = 'decimal';
		$edit->civared->onkeyup      = 'cal_base('.$alicuota['redutasa'].',\'creduci\',this.value)';
		$edit->civared->css_class    = 'inputnum';

		$edit->cadicio = new inputField('Base imponible tasa Adicional', 'cadicio');
		$edit->cadicio->size         = 15;
		$edit->cadicio->autocomplete = false;
		$edit->cadicio->showformat   = 'decimal';
		$edit->cadicio->onkeyup      = 'cal_iva('.$alicuota['sobretasa'].',\'civaadi\',this.value)';
		$edit->cadicio->css_class    = 'inputnum';

		$edit->civaadi = new inputField('Monto alicuota tasa Adicional', 'civaadi');
		$edit->civaadi->size         = 10;
		$edit->civaadi->autocomplete = false;
		$edit->civaadi->showformat   = 'decimal';
		$edit->civaadi->rule         = 'numeric';
		$edit->civaadi->onkeyup      = 'cal_base('.$alicuota['sobretasa'].',\'cadicio\',this.value)';
		$edit->civaadi->css_class    = 'inputnum';

		$edit->cstotal = new inputField('Sub-total', 'cstotal');
		$edit->cstotal->size         = 15;
		$edit->cstotal->rule         = 'numeric';
		$edit->cstotal->css_class    = 'inputnum';
		$edit->cstotal->onkeyup      = 'ctotales()';
		$edit->cstotal->style        = 'display:none;';

		$edit->montotot  = new inputField('Subtotal', 'montotot');
		$edit->montotot->mode       = 'autohide';
		$edit->montotot->showformat = 'decimal';

		$edit->montoiva  = new inputField('IVA', 'montoiva');
		$edit->montoiva->mode       = 'autohide';
		$edit->montoiva->showformat = 'decimal';

		$edit->montonet  = new inputField('Total', 'montonet');
		$edit->montonet->mode       = 'autohide';
		$edit->montonet->showformat = 'decimal';

		$ivaplica=true;
		$edit->riva = new inputField('Retenci&oacute;n IVA', 'reteiva');
		$edit->riva->size         = 10;
		$edit->riva->showformat   = 'decimal';
		$edit->riva->rule         = 'numeric';
		$edit->riva->autocomplete = false;
		$edit->riva->css_class    = 'inputnum';
		$contribu= $this->datasis->traevalor('CONTRIBUYENTE');
		$rif     = $this->datasis->traevalor('RIF');
		if(!($contribu=='ESPECIAL' && strtoupper($rif[0])!='V')){
			$edit->riva->when=array('show');
			$ivaplica=false;
		}

		$edit->cimpuesto = new inputField('Total Impuesto', 'cimpuesto');
		$edit->cimpuesto->size         = 10;
		$edit->cimpuesto->rule         = 'numeric';
		$edit->cimpuesto->autocomplete = false;
		$edit->cimpuesto->css_class    = 'inputnum';
		$edit->cimpuesto->onkeyup      = 'ctotales()';
		$edit->cimpuesto->style        = 'display:none;';

		$edit->ctotal  = new inputField('Total', 'ctotal');
		$edit->ctotal->size         = 15;
		$edit->ctotal->rule         = 'numeric';
		$edit->ctotal->css_class    = 'inputnum';
		$edit->ctotal->onkeyup      = 'ctotales()';
		$edit->ctotal->style        = 'display:none;font-size:1.5em;';

		//Fin de CxP

		$edit->alibre = new checkboxField('Ajuste libre', 'alibre', 'S','N');
		$edit->alibre->insertValue = 'N';
		$edit->alibre->title = 'Para ajustar el monto en facturas cuya suma de sub-total e impuesto no coincide';

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);

			echo json_encode($rt);
		}else{
			$conten['form'] =& $edit;
			$conten['alicuota'] = $alicuota;
			$proveed=$edit->get_from_dataobjetct('proveed');
			if($ivaplica){
				$conten['priva']   = $this->datasis->dameval('SELECT reteiva FROM sprv WHERE proveed='.$this->db->escape($proveed));
				$conten['priva']   = $conten['priva']/100;
			}else{
				$conten['priva']   = 0;
			}
			$data['content']   = $this->load->view('view_compras_cmontos', $conten);
		}
	}

	//******************************************************************
	//Chequea que los registros no esten repetidos en los datos vehiculares
	function chrepetido($valor,$campo){
		$this->db->where($campo,$valor);
		$cana=$this->db->count_all_results('sinvehiculo');
		if($cana>0){
			$this->validation->set_message('chrepetido', "Ya existe un veh&iacute;culo con el mismo ${campo} registrado.");
			return false;
		}
		return true;
	}

	//******************************************************************
	function chdupli($numero){
		$sprv = $this->input->post('proveed');
		$dbsprv   = $this->db->escape($sprv);
		$dbnumero = $this->db->escape(substr($numero,(-1)*$this->datasis->long));

		$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM gser WHERE proveed=${dbsprv} AND numero=${dbnumero} AND tipo_doc <> 'XX'"));
		if($cana>0){
			$this->validation->set_message('chdupli','Ya existe un gasto registrada con el mismo numero y proveedor');
			return false;
		}
		return true;
	}

	//******************************************************************
	function chmargenact($margen){
		$cprecio = $this->input->post('cprecio');
		if($cprecio=='M'){
			$this->validation->set_message('chmargenact', 'Valor invalido para el margen');
			if(is_numeric($margen)){
				$margen = floatval($margen);
				if($margen>0 && $margen<100){
					return true;
				}
				return false;
			}else{
				return false;
			}
		}

		return true;
	}

	//******************************************************************
	function chcodigoa($codigo){
		if(!empty($codigo)){
			$tipo=$this->datasis->dameval('SELECT tipo FROM sinv WHERE codigo='.$this->db->escape($codigo));
			if(empty($tipo)){
				$this->validation->set_message('chcodigoa', 'El campo %s contiene un codigo no v&aacute;lido o inactivo');
				return false;
			}else{
				$tipo_doc = $this->input->post('tipo_doc');
				if($tipo[0]=='S' && $tipo_doc=='NE'){
					$this->validation->set_message('chcodigoa', 'El campo %s contiene un codigo de servicio que solo se puede usar si el doc. es FC o NC');
					return false;
				}
			}
		}
		return true;
	}


	//******************************************************************
	function chproveeddev($serie){
		$tipo_doc = $this->input->post('tipo_doc');
		if($tipo_doc=='NC'){
			$rt = $this->chobligatipo($serie,'NC');
			if(!$rt){
				$this->validation->set_message('chproveeddev', 'El campo %s es necesario si el documento es una NC');
				return false;
			}

			$sprv = $this->input->post('proveed');
			$this->validation->set_message('chproveeddev', 'La factura afectada no parece pertenecer al proveedor '.$sprv);

			if(!empty($sprv)){
				$dbsprv  = $this->db->escape(trim($sprv ));
				$dbserie = $this->db->escape(trim($serie));
				$cana=$this->datasis->dameval('SELECT COUNT(*) AS cana FROM scst WHERE tipo_doc IN ("FC","NE") AND proveed='.$dbsprv.' AND serie='.$dbserie);
				if(empty($cana)){
					$cana=$this->datasis->dameval('SELECT COUNT(*) AS cana FROM scst WHERE tipo_doc IN ("FC","NE") AND proveed='.$dbsprv.' AND numero='.$dbserie);
					if(empty($cana)){
						return false;
					}else{
						return true;
					}
				}
			}
		}
		return true;
	}


	//******************************************************************
	function dpto() {
		$this->rapyd->load("dataform");
		$campo='ccosto'.$this->uri->segment(4);
 		$script='
 		function pasar(){
			if($F("departa")!="-!-"){
				window.opener.document.getElementById("'.$campo.'").value = $F("departa");
				window.close();
			}else{
				alert("Debe elegir un departamento");
			}
		}';

		$form = new DataForm('');
		$form->script($script);
		$form->fdepar = new dropdownField("Departamento", "departa");
		$form->fdepar->option('-!-','Seleccion un departamento');
		$form->fdepar->options("SELECT depto,descrip FROM dpto WHERE tipo='G' ORDER BY descrip");
		$form->fdepar->onchange='pasar()';
		$form->build_form();

		$data['content'] =$form->output;
		$data['head']    =script('prototype.js').$this->rapyd->get_head();
		$data['title']   =heading('Seleccione un departamento');
		$this->load->view('view_detalle', $data);
	}

	//******************************************************************
	function scstserie(){
		$serie      = $this->uri->segment($this->uri->total_segments());
		$control    = $this->uri->segment($this->uri->total_segments()-1);
		$dbserie    = $this->db->escape($serie);
		$dbconstrol = $this->db->escape($control);
		if (!empty($serie)) {
			$this->db->simple_query("UPDATE scst SET serie=$dbserie WHERE control=$dbcontrol");
			echo " con exito ";
		} else {
			echo " NO se guardo ";
		}
		logusu('scst',"Cambia Nro. Serie $control ->  $serie ");
	}

	//******************************************************************
	function autocomplete($campo,$cod=FALSE){
		if($cod!==false){
			$cod=$this->db->escape_like_str($cod);
			$qformato=$this->datasis->formato_cpla();
			$data['control']="SELECT control AS c1,fecha AS c2,numero AS c3,nombre AS c4 FROM scst WHERE control LIKE '$cod%' ORDER BY control DESC LIMIT 10";
			if(isset($data[$campo])){
				$query=$this->db->query($data[$campo]);
				if($query->num_rows() > 0){
					foreach($query->result_array() AS $row){
						echo $row['c1'].'|'.dbdate_to_human($row['c2']).'|'.$row['c3'].'|'.$row['c4']."\n";
					}
				}
			}
		}
	}

	//******************************************************************
	// Actualizar
	function actualizar($control){
		$this->rapyd->load('dataform');
		$dbcontrol = $this->db->escape($control);

		$script = '
		$(function(){
			$(".littletableheader").css("width","200px");
			$(".inputnum").numeric(".");
			$("#fecha").datepicker({ dateFormat: "dd/mm/yy" });
			$("#cprecio").change(function(){
				var cprecio=$("#cprecio").val();
				if(cprecio=="S"){
					$("#advs").show();
					$("#advn").hide();
					$("#advd").hide();
				}else if(cprecio=="N"){
					$("#advs").hide();
					$("#advn").show();
					$("#advd").hide();
				}else{
					$("#advs").hide();
					$("#advn").hide();
					$("#advd").show();
				}
				if(cprecio=="M"){
					$("#tr_margens").show();
				}else{
					$("#tr_margens").hide();
				}
			});
			$("#cprecio").change();
		})';

		$form = new DataForm("compras/scst/actualizar/${control}/process");
		$form->script($script);

		$scstrow = $this->datasis->damerow("SELECT proveed,nombre,fecha,montotot, montoiva,montonet,serie,vence,tipo_doc,recep FROM scst WHERE control=${dbcontrol}");
		if(!empty($scstrow)){
			$htmltabla="<table width='100%' style='background-color:#FBEC88;text-align:center;font-size:12px'>
				<tr>
					<td>Proveedor:</td>
					<td><b>(".htmlspecialchars($scstrow['proveed']).")</b></td>
					<td colspan='4'><b>".htmlspecialchars($scstrow['nombre'])."</b></td>
				</tr><tr>
					<td>Documento:</td>
					<td><b>".htmlspecialchars($scstrow['tipo_doc'].$scstrow['serie'])."</b></td>
					<td>Fecha: </td>
					<td><b>".dbdate_to_human($scstrow['fecha'])."</b></td>
					<td>Vence:</td>
					<td><b>".dbdate_to_human($scstrow['vence'])."</b></td>
				</tr><tr>
					<td>Sub Total:</td>
					<td><b>".nformat($scstrow['montotot'])."</b></td>
					<td> I.V.A.: </td>
					<td><b>".nformat($scstrow['montoiva'])."</b></td>
					<td>Monto: </td>
					<td><b>".nformat($scstrow['montonet'])."</b></td>
				</tr>
			</table>";

			$form->tablafo = new containerField('tablafo',$htmltabla);

			if( in_array($scstrow['tipo_doc'], array('FC','NE') )){
				$opt_arr=array(
					'D' => array('Dejar el precio mayor','Coloca el precio mayor entre el precio en inventario y el nuevo precio seg&uacute;n compra.'),
					'M' => array('Obliga Margen'        ,'Calcula el precio a partir del costo nuevo aplicando el margen suministrado.'),
					'N' => array('No'                   ,'Respeta los precios de los productos en inventario e ignora los provenientes de la compra.'),
					'S' => array('Si'                   ,'Coloca los precios provenientes de la compra reemplazando los del inventario exepto los productos marcados con la opci&oacute;n de repetar margen a los cuales se les calculara el precio sin modificar sus margenes.'),
					'X' => array('No cambiar'           ,'No cambiar precios, costo o margenes')
				);

				$optstr  = $this->datasis->traevalor('SCSTACTUALIOPT','Fija las opciones para actualizar compras Ej SNDM');
				if(!empty($optstr)){
					$opt_val = array_unique(str_split(strtoupper($optstr)));
					$pivo    = array_intersect($opt_val, array_keys($opt_arr));
					if(count($pivo)>0){
						$result  = array();
						foreach($pivo as $val){
							$result[$val]=$opt_arr[$val][0];
						}
					}
				}else{
					foreach($opt_arr as $id=>$val){
						$result[$id]=$opt_arr[$id][0];
					}
				}

				$arr_enum=array();
				$infoview='';
				foreach($result as $id=>$val){
					$arr_enum[]= $id;
					$infoview .= '<li><b>'.$val.'</b>:'.$opt_arr[$id][1].'</li>';
				}
				$opt_arr=$result;

				$form->cprecio = new  dropdownField ('Cambiar precios', 'cprecio');
				$form->cprecio->options($opt_arr);
				$form->cprecio->append(' <sup>1</sup>');
				$form->cprecio->title = 'Ver nota 1';
				$form->cprecio->style = 'width:170px;';
				$form->cprecio->rule  = 'required|enum['.implode(',',$arr_enum).']';

				$htmltabla='
				<div  style="background-color:#9D9FFF;font-size:1.2em">
				<span style="font-size:1.2em"><sup>1</sup> Opciones para <b>cambio de precios</b>:</span>
				<ul style="padding: 0px;margin: 0px 0px 0px 20px;">'.$infoview.'</ul>
				</div>';
			}else{
				$form->cprecio = new hiddenField('Fecha de recepci&oacute;n del documento', 'cprecio');
				$form->cprecio->insertValue = 'N';
				$form->cprecio->in = 'fecha';
				$htmltabla='';
			}

			$form->fecha = new dateonlyField('Fecha de recepci&oacute;n del documento', 'fecha');
			$form->fecha->insertValue = (!empty($scstrow['recep']) && $scstrow['recep']!='0000-00-00')?$scstrow['recep']:date('Y-m-d');
			$form->fecha->rule='required|callback_chddate';
			$form->fecha->calendar = false;
			$form->fecha->title='El sistema asume que esta es la fecha en que la mercanc&iacute;a entra en inventario y de la retenci&oacute;n de IVA si aplica al presente caso';
			$form->fecha->size=12;
			$form->fecha->append(' <sup>1</sup>');

			$canaordc=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM scstordc WHERE compra='.$this->db->escape($control)));
			if($canaordc>0){
				$form->ordc = new  dropdownField ('Cerrar Ordenes de Compra', 'ordc');
				$form->ordc->option('N','No');
				$form->ordc->option('S','Si');
				$form->ordc->rule  = 'required|enum[N,S]';
				$form->ordc->style = 'width:100px;';
				$form->ordc->title = 'Selecionar SI para cerrar las ordenes de compra asociadas o NO para dejarlas en backorder';
			}

			$style='style="background-color:red;border-radius: 5px;color:yellow;padding:3px;font-size:1.2em;"';
			//Advertencia con opcion a cambio de precios S
			if(in_array($scstrow['tipo_doc'], array('FC','NE'))){
				$mSQL = "SELECT GROUP_CONCAT(DISTINCT TRIM(a.codigo)) AS codigos
					FROM itscst AS a
					JOIN sinv AS b ON a.codigo=b.codigo 
					WHERE (
						b.margen1<0 OR b.margen2<0 OR 
						b.margen3<0 OR b.margen4<0) AND 
						a.rmargen='S' AND a.control=${dbcontrol}";
				$codigo1=trim($this->datasis->dameval($mSQL));

				$mSQL = "SELECT GROUP_CONCAT(DISTINCT TRIM(a.codigo)) AS codigos
					FROM itscst a
					JOIN sinv   b ON a.codigo=b.codigo 
					JOIN scst   c ON a.control = c.control 
					WHERE (
						(ROUND(if(c.moneda='USD',a.preciod1,a.precio1)/(1+(b.iva/100)),2)-a.costo)<0 OR
						(ROUND(if(c.moneda='USD',a.preciod2,a.precio2)/(1+(b.iva/100)),2)-a.costo)<0 OR
						(ROUND(if(c.moneda='USD',a.preciod3,a.precio3)/(1+(b.iva/100)),2)-a.costo)<0  
					) AND a.rmargen='N' AND a.control=${dbcontrol}";
				$codigo2=trim($this->datasis->dameval($mSQL));
				$cc = array();
				if(!empty($codigo1)) $cc[]=$codigo1;
				if(!empty($codigo2)) $cc[]=$codigo2;
				$codigos=implode(',',$cc);
				if(!empty($codigos)){
					$form->advs = new containerField('advs','<div id="advs" '.$style.'>Los productos <b>'.$codigos.'</b> van a quedar en perdida si  procede con esta operaci&oacute;n.</div>');
				}
			}
			//Fin precios S

			$form->margens = new inputField('Obligar Margen', 'margens');
			$form->margens->css_class    = 'inputnum';
			$form->margens->size         = 10;
			$form->margens->maxlength    = 6;
			$form->margens->autocomplete = false;
			$form->margens->insertValue  = 30.00;
			$form->margens->rule         = 'condi_required|callback_chmargenact';

			//Advertencia cambio de precios N
			if(in_array($scstrow['tipo_doc'], array('FC','NE'))){
				$mSQL = "
					SELECT GROUP_CONCAT(DISTINCT TRIM(a.codigo)) AS codigos
					FROM itscst a
					JOIN sinv   b ON a.codigo=b.codigo 
					JOIN scst   c ON a.control = c.control 
					WHERE (
						ROUND((b.precio1/if(c.moneda='USD',c.cdolar,1))/(1+(b.iva/100)),2)<a.costo OR
						ROUND((b.precio2/if(c.moneda='USD',c.cdolar,1))/(1+(b.iva/100)),2)<a.costo OR
						ROUND((b.precio3/if(c.moneda='USD',c.cdolar,1))/(1+(b.iva/100)),2)<a.costo OR
						ROUND((b.precio4/if(c.moneda='USD',c.cdolar,1))/(1+(b.iva/100)),2)<a.costo 
					) AND a.rmargen='S' AND a.control=${dbcontrol}";
				$codigos=trim($this->datasis->dameval($mSQL));
				if(!empty($codigos)){
					$form->advn = new containerField('advn','<div id="advn" '.$style.'>Los productos <b>'.$codigos.'</b> van a quedar en perdida si  procede con esta operaci&oacute;n.</div>');
				}
			}
			//Fin de advertencia cambio de precios n

			//Advertencia cambio de precios D
			if(in_array($scstrow['tipo_doc'], array('FC','NE'))){
				$mSQL = "
					SELECT GROUP_CONCAT(DISTINCT TRIM(a.codigo)) AS codigos
					FROM itscst a
					JOIN sinv   b ON a.codigo=b.codigo 
					JOIN scst   c ON a.control = c.control 
					WHERE (
						GREATEST(ROUND((b.precio1/if(c.moneda='USD',c.cdolar,1))/(1+(b.iva/100)),2),ROUND(if(c.moneda='USD',a.preciod1,a.precio1)*if(c.moneda='USD',c.cdolar,1)/(1+(b.iva/100)),2)) < a.costo OR
						GREATEST(ROUND((b.precio2/if(c.moneda='USD',c.cdolar,1))/(1+(b.iva/100)),2),ROUND(if(c.moneda='USD',a.preciod2,a.precio2)*if(c.moneda='USD',c.cdolar,1)/(1+(b.iva/100)),2)) < a.costo OR
						GREATEST(ROUND((b.precio3/if(c.moneda='USD',c.cdolar,1))/(1+(b.iva/100)),2),ROUND(if(c.moneda='USD',a.preciod3,a.precio3)*if(c.moneda='USD',c.cdolar,1)/(1+(b.iva/100)),2)) < a.costo OR
						GREATEST(ROUND((b.precio4/if(c.moneda='USD',c.cdolar,1))/(1+(b.iva/100)),2),ROUND(if(c.moneda='USD',a.preciod4,a.precio4)*if(c.moneda='USD',c.cdolar,1)/(1+(b.iva/100)),2)) < a.costo) 
						AND a.control=${dbcontrol}";
				$codigos=trim($this->datasis->dameval($mSQL));
				if(!empty($codigos)){
					$form->advd = new containerField('advd','<div id="advd" '.$style.'>Los productos <b>'.$codigos.'</b> van a quedar en perdida si procede con esta operaci&oacute;n.</div>');
				}
			}
			//Fin de advertencia cambio de precios D

			$form->container = new containerField('tabafo2',$htmltabla);
			$form->build_form();

			if($form->on_success()){
				$cprecio   = $form->cprecio->newValue;
				$actualiza = $form->fecha->newValue;
				$margens   = intval($form->margens->newValue);
				$cambio    = $cprecio;
				$dbcontrol = $this->db->escape($control);
				$id = $this->datasis->dameval("SELECT id FROM scst WHERE control=${dbcontrol}");

				if($cprecio == 'M'){
					if( $margens <= 0 ){
						$rt=array(
							'status' =>'B',
							'mensaje'=>'El margen debe ser mayor que cero.',
							'pk'     =>array('id'=>intval($id))
						);
						echo json_encode($rt);
						return false;
					}
				}

				//Valida que si cambia los precios estos no esten por debajo del costo
				if($cprecio!='N'){
					$mSQL = "SELECT COUNT(*) AS cana 
					FROM itscst AS a 
					JOIN sinv AS b ON a.codigo=b.codigo 
					JOIN scst   c ON a.control = c.control 
					WHERE (
						a.costo>(if(c.moneda='USD',a.preciod1,a.precio1)/(1+(b.iva/100))) OR
						a.costo>(if(c.moneda='USD',a.preciod2,a.precio2)/(1+(b.iva/100))) OR
						a.costo>(if(c.moneda='USD',a.preciod3,a.precio3)/(1+(b.iva/100)))
					) AND a.rmargen='N' AND a.control=${dbcontrol}";

					$cana = $this->datasis->dameval($mSQL);
					if(!empty($cana)){
						$rt = array(
							'status'  => 'B',
							'mensaje' => 'Existen productos con precios menor al costo de compra, debe arreglar el problema antes de cargar la compra.',
							'pk'      => array('id'=>intval($id))
						);
						echo json_encode($rt);
						return false;
					}
				}
				//Fin de la validacion

				if($canaordc>0){
					$tordc = $form->ordc->newValue;
				} else {
					$tordc=null;
				}

				$rt = $this->_actualizar($id,$cambio,$actualiza,$tordc,$margens);
				if($rt === false){
					$rt=array(
						'status' =>'B',
						'mensaje'=>utf8_encode($this->error_string),
						'pk'     =>array('id'=>intval($id))
					);
					echo json_encode($rt);
				} else {
/*
					$sucursal = $this->datasis->traevalor('SPRESUCU','(S/N) Enviar a sucursal');
					if($sucursal=='S'){
						//Envia
						$this->enviaprin($id);
					}
*/
					$data['content']  = 'Compra actualizada'.br();
					$rt=array(
						'status' =>'A',
						'mensaje'=>'Registro guardado',
						'pk'     =>array('id'=>intval($id))
					);
					echo json_encode($rt);
				}
			} else {
				echo $form->output;
			}
		} else {
			show_error('Registro inexistente');
		}
	}

	//******************************************************************
	// Envia inventario al principal
	function enviaprin($id=null){
		if(!empty($id)){
			$dbid = $this->db->escape($id);
			$mSQL = "SELECT COUNT(*) AS cana FROM scst WHERE id=${dbid}";
			$cana = $this->datasis->dameval($mSQL);
			if($cana <> 1) return '';

			$dbprin = $this->load->database('principal',TRUE);
			$scst   = $this->datasis->damereg("SELECT * FROM scst WHERE id=${dbid}");

			// Numero de transferencia
			$nstraf   = $this->datasis->fprox_numero('nstra',  8,'principal');
			$nstra    = $this->datasis->fprox_numero('nstra');
			$transac  = $scst['transac'];
			$transacf = $this->datasis->fprox_numero('ntransa',8,'principal');

			// Transferencia en la sucursal
			$data = [
				'numero'  => $nstraf,
				'fecha'   => $scst['recep'],
				'envia'   => 'SUCU',
				'recibe'  => '0001',
				'observ1' => 'Compra '.$scst['numero'].' Control '.$scst['control'], 
				'usuario' => $scst['usuario'],
				'estampa' => $scst['estampa'],
				'hora'    => $scst['hora'],
				'transac' => $transacf,
			];
			$dbprin->insert('stra',$data);
			$id_insertf = $dbprin->insert_id();

			// Transferencia en la local
			$data = [
				'numero'  => $nstra,
				'fecha'   => $scst['recep'],
				'envia'   => '0001',
				'recibe'  => 'SUCU',
				'observ1' => 'Compra '.$scst['numero'].' Control '.$scst['control'], 
				'usuario' => $scst['usuario'],
				'estampa' => $scst['estampa'],
				'hora'    => $scst['hora'],
				'transac' => $transac,
			];
			$this->db->insert('stra',$data);
			$id_insert = $this->db->insert_id();

			$mSQL = '
			INSERT INTO itstra (numero, codigo,descrip,cantidad, costo)
				SELECT "'.$nstra.'", a.codigo, b.descrip, a.cantidad, a.costod
				FROM itscst a 
				JOIN sinv   b ON a.codigo=b.codigo 
				WHERE a.control="'.$scst['control'].'"';
			$this->db->query($mSQL);

			$this->db->query('UPDATE scst SET observa3="'.$nstraf.'" WHERE control="'.$scst['control'].'"');

			$query = $this->db->query('SELECT a.* FROM itstra a JOIN stra b ON a.numero=b.numero WHERE b.id='.$id_insert);
			foreach( $query->result() AS $row){
				$data = [
					'numero'   => $nstraf,
					'codigo'   => $row->codigo,
					'descrip'  => $row->descrip,
					'cantidad' => $row->cantidad,
					'costo'    => $row->costo
				];
				$dbprin->insert('itstra',$data);
				$this->datasis->sinvcarga($row->codigo, '0001', -$row->cantidad);
				// Actualiza principal
				$dbprin->query('UPDATE sinv   SET existen=existen+? WHERE codigo=?',                [$row->cantidad,$row->codigo]);
				$dbprin->query('UPDATE itsinv SET existen=existen+? WHERE alma="0001" AND codigo=?',[$row->cantidad,$row->codigo]);
			}

		}else{
			$cana=0;
		}
	}

	//******************************************************************
	// Reversa envio al principal
	function anulaenvia($control){
		$sucursal = $this->datasis->traevalor('SPRESUCU','(S/N) Enviar a sucursal');
		if ($sucursal <> 'S') return;

		if(!empty($control)){
			$dbcontrol = $this->db->escape($control);
			$mSQL      = "SELECT COUNT(*) AS cana FROM scst WHERE control=${dbcontrol}";
			$cana      = $this->datasis->dameval($mSQL);
			if($cana <> 1){
				echo 'Error '.$mSQL;
				return '';
			}
			$dbprin = $this->load->database('principal',TRUE);
			$scst   = $this->datasis->damereg("SELECT * FROM scst WHERE control=${dbcontrol}");

			// Numero sucursal
			$transac = $scst['transac'];
			$nstra   = $this->datasis->dameval('SELECT numero FROM stra WHERE transac="'.$transac.'"');
			
			// Numero principal
			$busca = 'Compra '.$scst['numero'].' Control '.$scst['control'];
			$strap    = $dbprin->query('SELECT numero, transac FROM stra WHERE observ1="'.$busca.'"')->row_array();
			$transacf = $strap['transac'];
			$nstraf   = $strap['numero'];

			// Elimina las stra
			$this->db->query('DELETE FROM stra WHERE numero="'.$nstra.'"');
			$dbprin->query(  'DELETE FROM stra WHERE numero="'.$nstraf.'"');
			$dbprin->query(  'DELETE FROM itstra WHERE numero="'.$nstraf.'"');

			$query = $this->db->query('SELECT * FROM itstra WHERE numero='.$nstra);
			foreach( $query->result() AS $row){
				$this->datasis->sinvcarga($row->codigo, '0001', $row->cantidad);
				$dbprin->query('UPDATE sinv   SET existen=existen-? WHERE codigo=?',                [$row->cantidad,$row->codigo]);
				$dbprin->query('UPDATE itsinv SET existen=existen-? WHERE alma="0001" AND codigo=?',[$row->cantidad,$row->codigo]);
			}
			$this->db->query('DELETE FROM itstra WHERE numero="'.$nstra.'"');

		}else{
			echo 'Error '.$control;
		}
	}

	//******************************************************************
	// Envia NE a CxP
	function enviacxp($id=null){
		if(!empty($id)){
			$dbid = $this->db->escape($id);
			$mSQL = "
				SELECT COUNT(*) AS cana 
				FROM scst 
				WHERE actuali>=fecha AND tipo_doc='NE' AND id=${dbid}";
			$cana = $this->datasis->dameval($mSQL);
			if($cana <> 1) return 'NE no encontrado';
		} else {
			return 'NE no encontrado, id vacio';
		}
		$error = 0;
		$mSQL = '
			SELECT COUNT(*) AS cana 
			FROM scst 
			WHERE tipo_doc="NE" AND actuali>=fecha AND id='.$dbid;
		$pasa  = $this->datasis->dameval($mSQL);
		$pasa  = intval($pasa);
		$adlog = $orcompra = '';

		if($pasa==1){
			$control  = '';
			$montonet = 0;
			$row=$this->datasis->damerow('SELECT control,montonet FROM scst WHERE  id='.$id);
			if(!empty($row)){
				$control = trim($row['control']);
				$montonet= floatval($row['montonet']);
			}else{
				$this->error_string='Error en los datos';
				return false;
			}
			$dbcontrol = $this->db->escape($control);
			if($montonet <= 0){
				$this->error_string='Compra incompleta, faltan completar los datos';
				return false;
			}

			//Convierte a Bs si esta en $
			$this->conviertedolar($control);
			
			$SQL='
			SELECT 
				tipo_doc, transac, depo, proveed, fecha, vence, nombre, nfiscal, fafecta, 
				reteiva, 
				ppago,
				cexento, 
				cgenera, 
				civagen, 
				creduci, 
				civared, 
				cadicio, 
				civaadi, 
				cstotal, 
				ctotal, 
				cimpuesto, 
				numero, 
				reten,
				rivanula, 
				reduiva, 
				rebamonto, 
				crebamonto, 
				fafecta, feafecta
			FROM scst 
			WHERE control=?';
			$query = $this->db->query($SQL,array($control));

			if($query->num_rows()==1){   // Si esta el registro en scst continua
				$estampa   = date('Y-m-d');
				$hora      = date('H:i:s');
				$usuario   = $this->session->userdata('usuario');
				$row       = $query->row_array();
				$numero    = $row['numero'];
				$depo      = $row['depo'];
				$ppago     = floatval($row['ppago']);
				$reduiva   = floatval($row['reduiva']);
				$rebamonto = floatval($row['crebamonto']);
				$transac   = $row['transac'];
				$dbtransac = $this->db->escape($transac);
				$tipo_doc  = trim($row['tipo_doc']);
				$fafecta   = trim($row['fafecta']);
				$feafecta  = $row['feafecta'];

				$dbdepo   = $this->db->escape($depo);

				if($tipo_doc == 'NE'){
					$transac = $row['transac'];
					$proveed = $row['proveed'];
					$fecha   = str_replace('-','',$row['fecha']);
					$vence   = $row['vence'];
					if(empty($row['reteiva'])){
						$reteiva = 0;
					}else{
						$reteiva = floatval($row['reteiva']);
					}
					if(empty($actuali)) $actuali=date('Ymd');

					$dfaltante=0;

					// ******* Comienzan las CXC  *******************
					//Limpia primero la data
					$mSQL = 'DELETE FROM sprm WHERE transac='.$this->db->escape($transac);
					$ban  = $this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'scst'); $error++; }

					//Inicio de la retencion
					$contribu= $this->datasis->traevalor('CONTRIBUYENTE','Tipo de Comtribuyente, NORMAL o ESPECIAL');
					$rif     = $this->datasis->traevalor('RIF','Numero de RIF de la empresa');

					//Carga la CxP
					$sprm = array();
						$causado = $this->datasis->fprox_numero('ncausado');
						$sprm['cod_prv']  = $proveed;
						$sprm['nombre']   = $row['nombre'];
						$sprm['tipo_doc'] = 'ND';
						$sprm['numero']   = $row['numero'];
						$sprm['fecha']    = $actuali;
						$sprm['vence']    = $vence;
						$sprm['monto']    = $row['ctotal']-$row['cimpuesto'];
						$sprm['impuesto'] = 0; 
						$sprm['abonos']   = 0;
						$sprm['observa1'] = 'NOTA DE ENTREGA';
						$sprm['reteiva']  = 0;
						$sprm['causado']  = $causado;
						$sprm['estampa']  = $estampa;
						$sprm['usuario']  = $usuario;
						$sprm['hora']     = $hora;
						$sprm['transac']  = $transac;
						$sprm['montasa']  = 0;
						$sprm['tasa']     = 0;
						$sprm['monadic']  = 0;
						$sprm['sobretasa']= 0;
						$sprm['monredu']  = 0;
						$sprm['reducida'] = 0;
						$sprm['exento']   = $row['ctotal']-$row['cimpuesto'];
						$sprm['reduiva']  = 0;
						$sprm['rebamonto']= 0;
						$sprm['ppago'] = 0;

						if($dfaltante>0){
							$sprm['noabonable']=$dfaltante;
						}
						$mSQL=$this->db->insert_string('sprm', $sprm);
						$ban =$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'scst'); $error++; }
						//Fin de la carga de la CxP

					$mSQL='UPDATE scst SET encxp="S" WHERE control='.$dbcontrol;
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'scst'); $error++; }
				}
				$renglones = $articulos = $faltante = 0;

				if($tipo_doc=='NE') 
					$opera  = 'Nota de entrega';
				elseif($tipo_doc=='FC')
					$opera  ='Compra';
				else 
					$opera  ='Devolucion';

				logusu('scst',"${opera} ${tipo_doc} ${numero} ACTUALIZADO, Control: ${control}, Transac: ${transac}, Renglones: ${renglones}, ${adlog}");
				echo 'Compra actualizada en CxP';
			}else{
				$this->error_string='Compra no existe '.$id;
				echo 'Compra no existe ';
				return false;
			}
		}else{
			$this->error_string='No se puede actualizar una compra que ya fue actualizada';
			echo 'No se puede actualizar una compra que ya fue actualizada';
			return false;
		}
		
	}

	//******************************************************************
	//Proporciona por ajax el dato vehicular
	function getvehicular($id=null){
		//$id  = $this->input->post('id');
		if(!empty($id)){
			$dbid= $this->db->escape($id);
			$mSQL="SELECT COUNT(*) AS cana
				FROM scst   AS a
				JOIN itscst AS b ON a.control=b.control
				JOIN sinv   AS c ON b.codigo=c.codigo
				WHERE c.serial='V' AND a.id=$dbid";
			$cana = $this->datasis->dameval($mSQL);
		}else{
			$cana=0;
		}

		if ($cana > 0){
			echo 1;
		}else{
			echo 0;
		}
	}

	//******************************************************************
	//Permite colocar los seriale a los vehiculos
	function dataeditvehiculo($sta,$id){
		$this->rapyd->load('dataobject','datadetails');

		//Chequea que tenga vehiculos
		$dbid=$this->db->escape($id);
		$cana=$this->datasis->dameval("SELECT COUNT(*) AS cana FROM sinvehiculo WHERE id_scst=$dbid");
		if(empty($cana)){
			$mSQL="SELECT c.codigo,c.descrip,c.peso,b.cantidad AS cana
				FROM scst   AS a
				JOIN itscst AS b ON a.control=b.control
				JOIN sinv   AS c ON b.codigo=c.codigo
				WHERE c.serial='V' AND a.id=$dbid";
			$query = $this->db->query($mSQL);

			if ($query->num_rows() > 0){
				foreach ($query->result() as $row){
					for($i=0;$i<$row->cana;$i++){
						$data=array(
							'codigo_sinv'=>$row->codigo,
							'modelo'     =>$row->descrip,
							'peso'       =>$row->peso,
							'anio'       =>date('Y'),
							'color'      =>'',
							'motor'      =>'',
							'carroceria' =>'',
							'id_scst'    =>$id
						);
						$sql = $this->db->insert_string('sinvehiculo', $data);
						$this->db->simple_query($sql);
					}
				}
			}else{
				echo 'Compra no tiene Veh&iacute;culos.';
				exit();
			}
		}

		$do = new DataObject('scst');
		$do->rel_one_to_many('sinvehiculo', 'sinvehiculo', array('id'=>'id_scst'));
		$do->pointer('sprv' ,'sprv.proveed=scst.proveed','sprv.nombre AS sprvnombre','left');
		$do->order_rel_one_to_many('sinvehiculo','codigo_sinv');
		//$do->rel_pointer('itscst','sinv','itscst.codigo=sinv.codigo','sinv.descrip AS sinvdescrip, sinv.base1 AS sinvprecio1, sinv.base2 AS sinvprecio2, sinv.base3 AS sinvprecio3, sinv.base4 AS sinvprecio4, sinv.iva AS sinviva, sinv.peso AS sinvpeso,sinv.tipo AS sinvtipo');

		$edit = new DataDetails('Compras',$do);
		$edit->set_rel_title('itscst','Producto <#o#>');
		$edit->on_save_redirect=false;

		$edit->pre_process('insert' ,'_pre_vehi_insert');
		$edit->pre_process('update' ,'_pre_vehi_update');
		$edit->pre_process('delete' ,'_pre_vehi_delete');
		$edit->post_process('update','_post_vehi_update');

		$edit->proveed = new inputField('Proveedor', 'proveed');
		$edit->proveed->size     = 7;
		$edit->proveed->maxlength= 5;
		$edit->proveed->autocomplete=false;
		$edit->proveed->mode = 'autohide';
		$edit->proveed->rule = 'required';

		$edit->nombre = new hiddenField('Nombre', 'nombre');
		$edit->nombre->mode = 'autohide';
		$edit->nombre->size = 50;
		$edit->nombre->maxlength=40;

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size = 12;
		$edit->fecha->rule ='required';
		$edit->fecha->calendar=false;
		$edit->fecha->mode = 'autohide';

		$edit->vence = new DateonlyField('Vence', 'vence','d/m/Y');
		$edit->vence->insertValue = date('Y-m-d');
		$edit->vence->size = 12;
		$edit->vence->rule ='required';
		$edit->vence->mode = 'autohide';
		$edit->vence->calendar=false;

		$edit->serie = new inputField('N&uacute;mero', 'serie');
		$edit->serie->size = 15;
		$edit->serie->autocomplete=false;
		$edit->serie->rule = 'required';
		$edit->serie->mode = 'autohide';
		$edit->serie->maxlength=12;

		$edit->cfis = new inputField('N&uacute;mero fiscal', 'nfiscal');
		$edit->cfis->size = 15;
		$edit->cfis->autocomplete=false;
		$edit->cfis->mode = 'autohide';
		$edit->cfis->rule = 'required';
		$edit->cfis->maxlength=12;

		$edit->almacen = new  dropdownField ('Almacen', 'depo');
		$edit->almacen->options('SELECT ubica, CONCAT(ubica,\' \',ubides) nombre FROM caub ORDER BY ubica');
		$edit->almacen->rule = 'required';
		$edit->almacen->mode = 'autohide';
		$edit->almacen->style='width:145px;';
		$alma = $this->datasis->traevalor('ALMACEN', 'Almacen por defecto');
		if(!empty($alma)){
			$edit->almacen->insertValue=$alma;
		}

		$edit->tipo = new dropdownField('Tipo', 'tipo_doc');
		$edit->tipo->option('FC','Factura a Cr&eacute;dito');
		$edit->tipo->option('NC','Nota de Cr&eacute;dito'); //Falta implementar los metodos post para este caso
		//$edit->tipo->option('NE','Nota de Entrega');        //Falta implementar los metodos post para este caso
		$edit->tipo->rule = 'required';
		$edit->tipo->style='width:140px;';

		$edit->observa1 = new textareaField('Observaci&oacute;n', 'observa1');
		$edit->observa1->cols=40;
		$edit->observa1->rows=3;

		$edit->montotot  = new inputField('Subtotal', 'montotot');
		$edit->montotot->onkeyup='cmontotot()';
		$edit->montotot->size = 12;
		$edit->montotot->autocomplete=false;
		$edit->montotot->css_class='inputnum';

		$edit->montoiva  = new inputField('IVA', 'montoiva');
		$edit->montoiva->onkeyup='cmontoiva()';
		$edit->montoiva->size = 12;
		$edit->montoiva->autocomplete=false;
		$edit->montoiva->css_class='inputnum';

		$edit->montonet  = new hiddenField('Total', 'montonet');
		//$edit->montonet->size = 20;
		//$edit->montonet->css_class='inputnum';

		$edit->idrel = new hiddenField('', 'id_<#i#>');
		$edit->idrel->rel_id   = 'sinvehiculo';
		$edit->idrel->size=10;
		$edit->idrel->db_name='id';

		$edit->codigo = new hiddenField('C&oacute;digo', 'codigo_<#i#>');
		$edit->codigo->rel_id   = 'sinvehiculo';
		$edit->codigo->size=10;
		$edit->codigo->db_name='codigo_sinv';
		$edit->codigo->autocomplete=false;
		$edit->codigo->rule     = 'required|callback_chcodigoa';

		$edit->modelo = new hiddenField('Modelo', 'modelo_<#i#>');
		$edit->modelo->rel_id   = 'sinvehiculo';
		$edit->modelo->size     = 30;
		$edit->modelo->db_name  = 'modelo';
		$edit->modelo->group    = 'Datos del veh&iacute;culo';

		$edit->anio = new inputField('A&ntildeo','anio_<#i#>');
		$edit->anio->rel_id   = 'sinvehiculo';
		$edit->anio->rule='exact_length[4]|numeric|required';
		$edit->anio->db_name  = 'anio';
		$edit->anio->size =5;
		$edit->anio->maxlength =4;
		$edit->anio->insertValue=date('Y');
		$edit->anio->autocomplete=false;

		$edit->color = new inputField('Color','color_<#i#>');
		$edit->color->rel_id   = 'sinvehiculo';
		$edit->color->db_name = 'color';
		$edit->color->rule='max_length[50]|strtoupper|required';
		$edit->color->size =10;
		$edit->color->maxlength =50;
		$edit->color->autocomplete=false;

		$edit->motor = new inputField('Serial de Motor','motor_<#i#>');
		$edit->motor->rel_id   = 'sinvehiculo';
		$edit->motor->rule='max_length[50]|strtoupper|callback_chrepetidos[motor]|required';
		$edit->motor->db_name  = 'motor';
		$edit->motor->size =25;
		$edit->motor->maxlength =50;
		$edit->motor->autocomplete=false;

		$edit->carroceria = new inputField('Serial de Carrocer&iacute;a','carroceria_<#i#>');
		$edit->carroceria->rel_id   = 'sinvehiculo';
		$edit->carroceria->rule='max_length[50]|strtoupper|callback_chrepetidos[carroceria]|required';
		$edit->carroceria->db_name  = 'carroceria';
		$edit->carroceria->size =25;
		$edit->carroceria->maxlength =50;
		$edit->carroceria->autocomplete=false;

		$edit->uso = new  dropdownField('Tipo de uso','uso_<#i#>');
		$edit->uso->rel_id   = 'sinvehiculo';
		$edit->uso->db_name  = 'uso';
		$edit->uso->option('P','Particular');
		$edit->uso->option('T','Trabajo');
		$edit->uso->option('C','Carga');
		$edit->uso->style='width:150px;';
		$edit->uso->size = 6;
		$edit->uso->rule='required';

		$edit->tipo = new  dropdownField('Tipo','tipo_<#i#>');
		$edit->tipo->rel_id   = 'sinvehiculo';
		$edit->tipo->db_name  = 'tipo';
		$edit->tipo->option('UTILITARIO'        ,'Utilitario');
		$edit->tipo->option('ENDURO'            ,'Enduro');
		$edit->tipo->option('SCOOTER'           ,'Scooter');
		$edit->tipo->option('MOTOCICLETA'       ,'Motocicleta');
		$edit->tipo->option('RACING'            ,'Racing');
		$edit->tipo->option('CHASIS'            ,'Chasis');
		$edit->tipo->option('CAVA REFRIGERADA'  ,'Cava Refrigerada');
		$edit->tipo->option('CAVA TERMINA'      ,'Cava Termina');
		$edit->tipo->option('CAVA SECA'         ,'Cava Seca');
		$edit->tipo->option('PLATAFORMA'        ,'Plataforma');
		$edit->tipo->option('PLATAFORMA GRUA'   ,'Plataforma Grua');
		$edit->tipo->option('PLATAFORMA BARANDA','Plataforma Barandas');
		$edit->tipo->option('AUTOBUS'           ,'Autobus');
		$edit->tipo->option('VOLTEO'            ,'Volteo');
		$edit->tipo->option('CUADRILLERO'       ,'Cuadrillero');
		$edit->tipo->option('CHUTO'             ,'Chuto');
		$edit->tipo->option('TANQUE'            ,'Tanque');
		$edit->tipo->option('JAULA GANADERA'    ,'Jaula Ganadera');
		$edit->tipo->option('FERRETERO'         ,'Ferretero');
		$edit->tipo->option('AMBULACIA'         ,'Ambulacia');
		$edit->tipo->style='width:150px;';
		$edit->tipo->size = 6;
		$edit->tipo->rule='required';

		$edit->clase = new  dropdownField('Clase','clase_<#i#>');
		$edit->clase->rel_id   = 'sinvehiculo';
		$edit->clase->db_name  = 'clase';
		$edit->clase->option('','Seleccionar');
		$edit->clase->option('AUTOMOVIL','Automovil');
		$edit->clase->option('MOTO'     ,'Moto');
		$edit->clase->option('CAMIONETA','Camioneta');
		$edit->clase->option('CAMION'   ,'Camion');
		$edit->clase->style='width:120px;';
		$edit->clase->size = 6;
		$edit->clase->rule='required';

		$edit->transmision = new  dropdownField('Transmisi&oacute;n','transmision_<#i#>');
		$edit->transmision->rel_id   = 'sinvehiculo';
		$edit->transmision->db_name='transmision';
		$edit->transmision->option('','Seleccionar');
		$edit->transmision->option('AUTOMATICO','Automatico');
		$edit->transmision->option('MANUAL'    ,'Manual');
		$edit->transmision->style='width:120px;';
		$edit->transmision->size = 6;
		$edit->transmision->rule='required';

		$edit->peso = new inputField('Peso Kg.','peso_<#i#>');
		$edit->peso->rel_id   = 'sinvehiculo';
		$edit->peso->db_name  = 'peso';
		$edit->peso->rule='max_length[10]|numeric|required';
		$edit->peso->css_class='inputnum';
		$edit->peso->size =12;
		$edit->peso->maxlength =12;

		$edit->placa = new inputField('Placa','placa_<#i#>');
		$edit->placa->rel_id   = 'sinvehiculo';
		$edit->placa->db_name  = 'placa';
		$edit->placa->rule='max_length[50]|strtoupper|callback_chrepetidos[placa]';
		$edit->placa->size =12;
		$edit->placa->maxlength =50;
		$edit->placa->autocomplete=false;

		$mSQL="SELECT a.costo FROM itscst AS a JOIN scst   AS b ON a.control=b.control WHERE codigo='PLACA' AND b.id=${dbid} GROUP BY a.costo";
		$qquery = $this->db->query($mSQL);
		$edit->precioplaca = new dropdownField('Precio placa.','precioplaca_<#i#>');
		$edit->precioplaca->rel_id   = 'sinvehiculo';
		$edit->precioplaca->db_name  = 'precioplaca';
		$edit->precioplaca->rule='max_length[10]|numeric|required';
		$edit->precioplaca->style='width:100px;';
		if ($qquery->num_rows() > 1){
			$edit->precioplaca->option('','Seleccionar');
		}
		foreach ($qquery->result() as $rrow){
			$edit->precioplaca->option($rrow->costo,nformat($rrow->costo));
		}

		$edit->id_sfac = new hiddenField('','id_sfac_<#i#>');
		$edit->id_sfac->rel_id   = 'sinvehiculo';
		$edit->id_sfac->db_name  = 'id_sfac';

		$recep  =strtotime($edit->get_from_dataobjetct('recep'));
		$fecha  =strtotime($edit->get_from_dataobjetct('fecha'));
		$actuali=strtotime($edit->get_from_dataobjetct('actuali'));

		if($actuali >= $fecha){
			$edit->carroceria->type='inputhidden';
			$edit->motor->type='inputhidden';
		}

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);

			echo json_encode($rt);
		}else{
			$conten['form'] =& $edit;
			$this->load->view('view_seriales_vehi', $conten);
		}
	}

	//******************************************************************
	// Actualizar
	function _actualizar($id, $cprecio, $actuali=null, $tordc=null, $margens = 0){
		$error  = 0;
		$pasa   = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM scst WHERE actuali>=fecha AND id= '.$id);
		$pasa   = intval($pasa);
		$adlog  = $orcompra = '';

		// Dolares
		$tasadolar  = $this->datasis->tasafecha('','oficial');     //Dolar Actual
		$tasaref    = $this->datasis->tasafecha('','referencia');  //Dolar Actual
		$tasacompra = $this->datasis->tasafecha('','referencia');  //Dolar Actual

		if($pasa==0){
			$control  = '';
			$montonet = 0;
			$row = $this->datasis->damerow('SELECT control, montonet, cdolar FROM scst WHERE id='.$id);
			if(!empty($row)){
				$control = trim($row['control']);
				$montonet= floatval($row['montonet']);
			}else{
				$this->error_string='Error en los datos';
				return false;
			}
			$dbcontrol = $this->db->escape($control);
			if($montonet <= 0){
				$this->error_string='Compra incompleta, faltan completar los datos';
				return false;
			}

			//Chequea si tiene vehiculos y estan registrados los seriales
			if($this->db->table_exists('sinvehiculo')){
				$SQL="
					SELECT COUNT(*) AS cana
					FROM itscst AS b
					JOIN sinv   AS c ON b.codigo=c.codigo
					WHERE c.serial='V' AND b.control=${dbcontrol}";
				$cana = $this->datasis->dameval($SQL);
				if($cana>0){
					$SQL   = "SELECT COUNT(*) AS cana FROM sinvehiculo WHERE id_scst=${id} AND (motor IS NULL OR motor='' OR carroceria IS NULL OR carroceria='')";
					$cana  = intval($this->datasis->dameval($SQL));
					$SQL   = "SELECT COUNT(*) AS cana FROM sinvehiculo WHERE id_scst=${id}";
					$cana2 = intval($this->datasis->dameval($SQL));
					if($cana > 0 || $cana2==0){
						$this->error_string='Debe cargar los seriales de los veh&iacute;culos para poder recibir la compra ';
						return false;
					}
				}
			}
			//Fin de la validacion vehicular

			//Convierte a Bs si esta en $
			$this->conviertedolar($control);

			$SQL='
			SELECT	tipo_doc,transac,depo,proveed,fecha,vence,nombre,nfiscal,fafecta,reteiva,ppago,
					cexento,cgenera,civagen,creduci,civared,cadicio,civaadi,cstotal,ctotal,cimpuesto,numero,reten,
					rivanula,reduiva,rebamonto,crebamonto,fafecta,feafecta, encxp, cdolar
			FROM scst WHERE control=?';
			$query = $this->db->query($SQL,array($control));

			if($query->num_rows()==1){
				$estampa    = date('Y-m-d');
				$hora       = date('H:i:s');
				$usuario    = $this->session->userdata('usuario');
				$row        = $query->row_array();
				$numero     = $row['numero'];
				$depo       = $row['depo'];
				$ppago      = floatval($row['ppago']);
				$reduiva    = floatval($row['reduiva']);
				$rebamonto  = floatval($row['crebamonto']);
				$transac    = $row['transac'];
				$dbtransac  = $this->db->escape($transac);
				$tipo_doc   = trim($row['tipo_doc']);
				$fafecta    = trim($row['fafecta']);
				$feafecta   = $row['feafecta'];
				$encxp      = $row['encxp'];
				$cdolar     = $row['cdolar'];
				$tasaref    = $row['cdolar'];
				$tasacompra = $row['cdolar'];
				$mORDENES   = array();
				$qquery = $this->db->query('SELECT orden FROM scstordc WHERE compra=?',array($control));
				if($qquery->num_rows() > 0){
					foreach($qquery->result() as $rrow){
						$mORDENES[] = $rrow->orden;
					}
				}

				$dbactuali= $this->db->escape($actuali);
				$dbdepo   = $this->db->escape($depo);

				if(in_array($tipo_doc, array('FC','NE'))){
					$transac = $row['transac'];
					$proveed = $row['proveed'];
					$fecha   = str_replace('-','',$row['fecha']);
					$vence   = $row['vence'];
					if(empty($row['reteiva'])){
						$reteiva = 0;
					}else{
						$reteiva = floatval($row['reteiva']);
					}
					if(empty($actuali)) $actuali=date('Ymd');

					$dfaltante=0;
					$itdata=array();
					$sql='
					SELECT a.codigo,IF(a.devcant<=a.cantidad, a.cantidad-a.devcant,a.cantidad) AS cantidad, 
						a.importe,
						((a.importe+COALESCE(a.gastoa,0)+COALESCE(a.estima,0))/a.cantidad) AS costo,
						((a.imported+COALESCE(a.gastoa,0)+COALESCE(a.estima,0))/a.cantidad) AS costod,
						a.id, 
						a.cantidad AS orgcana,
						COALESCE(a.precio1,a.precio2,0) precio1,
						a.precio2, a.precio3, a.precio4,
						COALESCE(a.preciod1,a.preciod2,0) preciod1,
						a.preciod2, a.preciod3, a.preciod4,
						b.formcal,
						b.ultimo,
						b.standard,
						b.pond,
						b.ultimod,
						if(b.standardd=0,b.dolar,b.standardd) standardd,
						b.pondd,
						b.existen,
						b.fracci,
						a.rmargen,
						b.margen1, b.margen2, b.margen3, b.margen4,
						a.devcant,
						a.nentrega,
						a.iva,
						b.redecen,
						b.tipo, 
						a.lote, 
						a.flote, 
						b.moneda, 
						a.marcado,
						a.id
					FROM itscst AS a 
					JOIN sinv AS b ON a.codigo=b.codigo 
					WHERE a.control=?';
					$qquery = $this->db->query($sql,array($control));
					if($qquery->num_rows()>0){
						foreach ($qquery->result() as $itrow){
							//Revisa la modalidad de compra por bulto
							if($itrow->tipo[0]!='S'){
								$cbulto = $this->datasis->traevalor('SCSTBULTO','Colocal S para que asuma que TODAS las compras son por bulto');
								if(empty($itrow->fracci)) $itrow->fracci=1;
								if($cbulto=='S' && $itrow->fracci>1){ //1 bulto = cantidad * fracci
									$itrow->cantidad = round($itrow->cantidad*$itrow->fracci,2);
									$itrow->devcant  = round($itrow->devcant*$itrow->fracci,2);
									$itrow->costo    = round($itrow->costo/$itrow->fracci,4);
									$itrow->precio1  = round($itrow->precio1/$itrow->fracci,2);
									$itrow->precio2  = round($itrow->precio2/$itrow->fracci,2);
									$itrow->precio3  = round($itrow->precio3/$itrow->fracci,2);
									$itrow->precio4  = round($itrow->precio4/$itrow->fracci,2);
									$itrow->costod   = round($itrow->costod/$itrow->fracci,4);
									$itrow->preciod1 = round($itrow->preciod1/$itrow->fracci,2);
									$itrow->preciod2 = round($itrow->preciod2/$itrow->fracci,2);
									$itrow->preciod3 = round($itrow->preciod3/$itrow->fracci,2);
									$itrow->preciod4 = round($itrow->preciod4/$itrow->fracci,2);
									
									$data = array(
										'cantidad' => round($itrow->orgcana*$itrow->fracci,2),
										'devcant'  => $itrow->devcant,
										'costo'    => $itrow->costo,
										'precio1'  => $itrow->precio1,
										'precio2'  => $itrow->precio2,
										'precio3'  => $itrow->precio3,
										'precio4'  => $itrow->precio4,
										'costod'   => $itrow->costod,
										'preciod1' => $itrow->preciod1,
										'preciod2' => $itrow->preciod2,
										'preciod3' => $itrow->preciod3,
										'preciod4' => $itrow->preciod4
									);
									$mSQL = $this->db->update_string('itscst', $data, 'id = '.$this->db->escape($itrow->id));
									$ban  = $this->db->simple_query($mSQL);
									if(!$ban){ memowrite($mSQL,'scst'); $error++; }
								}
								//Fin modalidad de bulto
								
								// Usado para poner precios
								$marcado = $itrow->marcado;
								
								$dfaltante += round($itrow->devcant*$itrow->costo*(1+($itrow->iva/100)),2);

								if ( $itrow->moneda == 'USD'){
									$pond     = $this->_pond($itrow->existen,$itrow->cantidad,round($itrow->pondd*$tasaref,2),round($itrow->costod*$tasaref,2));
									$pondd    = $this->_pondd($itrow->existen,$itrow->cantidad,$itrow->pondd,$itrow->costod);
								} else {
									$pond     = $this->_pond($itrow->existen,$itrow->cantidad,$itrow->pond,$itrow->costo);
									$pondd    = $this->_pondd($itrow->existen,$itrow->cantidad,round($itrow->pond/$tasaref,5),round($itrow->costod/$tasaref,5));
								}
								$itcodigo = $itrow->codigo;
								$dbcodigo = $this->db->escape($itcodigo);

								$costo    = $this->_costos($itrow->formcal, $pond, $itrow->costo, $itrow->standard);
								$costod   = $this->_costosd($itrow->formcal, $pondd, $itrow->costod, $itrow->standardd);
								$ud       = $cdolar;
								if( $ud > 0 ) $ud = round($itrow->costo/$cdolar,4);
								//Actualiza el inventario
								$mSQL = 
								'UPDATE sinv SET
									pond     ='.$pond.',
									pondd    ='.$pondd.',';
									
								if ($itrow->costo <> 0){
								$mSQL .= '
									ultimo   ='.$itrow->costo.',
									ultimod  ='.$itrow->costod.',';
								}
									
								$mSQL .= '
									prov3    =prov2, 
									prepro3  =prepro2, 
									pfecha3  =pfecha2, 
									prov2    =prov1, 
									prepro2  =prepro1, 
									pfecha2  =pfecha1,
									prov1    ='.$this->db->escape($proveed).',
									prepro1  ='.$itrow->costo.',
									pfecha1  ='.$this->db->escape($fecha).',
									activo   ="S",
									fechac='.$dbactuali.'
									WHERE codigo='.$dbcodigo;
							
/*									DEBE PREGUNTAR 
									standard ='.$itrow->costo.',
									standardd='.$itrow->costod.',
*/

								$ban = $this->db->simple_query($mSQL);
								if(!$ban){ memowrite($mSQL,'scst'); $error++; }

								//Chequea que no este en inventario fisico antes de cargar cantidades y que no venga de una NE
								$nentrega = trim($itrow->nentrega);
								$mSQL="
								SELECT COUNT(*) AS cana
									FROM stra   AS a
									JOIN itstra AS b ON a.numero=b.numero
									WHERE a.envia='INFI'       AND 
									      a.recibe=${dbdepo}   AND 
									      b.codigo=${dbcodigo} AND 
									      a.fecha>${dbactuali}
								";
								$chinnfis = intval($this->datasis->dameval($mSQL));
								if($chinnfis==0 && empty($nentrega)){
									$this->datasis->sinvcarga($itrow->codigo,$depo, $itrow->cantidad );
								}

								if($itrow->precio1>0 && $itrow->precio2>0 && $itrow->precio3>0 && $itrow->precio4>0){

									//Cambio de precios
									$icontrol = true;

									//Chequea las politicas de sinvcontrol
									$ccpre = $this->datasis->traevalor('SCSTCAMBIAPRECIO','Evita cambiar el precio de los articulos por medio de sinvcontrol (S/N)');
									if($ccpre=='N'){
										$sucursal    = $this->datasis->traevalor('SUCURSAL');
										$dbsucursal  = $this->db->escape($sucursal);
										$sinvcontrol = $this->datasis->dameval("SELECT precio FROM sinvcontrol WHERE sucursal=${dbsucursal} AND codigo=${dbcodigo}");
										if($sinvcontrol!='S'){
											$icontrol=false;
										}
									}
									//Fin de las politicas de sinvcontrol

									if($icontrol){
										if($cprecio=='S'){
											//Respeta el margen
											if($itrow->rmargen == 'S'){
												//Actualiza los margenes y bases
												$mSQL='UPDATE sinv SET
													base1    = ROUND('.$costo.'*100/(100-margen1),2),
													base2    = ROUND('.$costo.'*100/(100-margen2),2),
													base3    = ROUND('.$costo.'*100/(100-margen3),2),
													base4    = ROUND('.$costo.'*100/(100-margen4),2),
													based1   = ROUND('.$costod.'*100/(100-margen1),4),
													based2   = ROUND('.$costod.'*100/(100-margen2),4),
													based3   = ROUND('.$costod.'*100/(100-margen3),4),
													based4   = ROUND('.$costod.'*100/(100-margen4),4),
													precio1  = ROUND(('.$costo.'*100/(100-margen1))*(1+(iva/100)),2),
													precio2  = ROUND(('.$costo.'*100/(100-margen2))*(1+(iva/100)),2),
													precio3  = ROUND(('.$costo.'*100/(100-margen3))*(1+(iva/100)),2),
													precio4  = ROUND(('.$costo.'*100/(100-margen4))*(1+(iva/100)),2),
													preciod1 = ROUND(('.$costod.'*100/(100-margen1))*(1+(iva/100)),4),
													preciod2 = ROUND(('.$costod.'*100/(100-margen2))*(1+(iva/100)),4),
													preciod3 = ROUND(('.$costod.'*100/(100-margen3))*(1+(iva/100)),4),
													preciod4 = ROUND(('.$costod.'*100/(100-margen4))*(1+(iva/100)),4),
													activo="S"
												WHERE codigo='.$dbcodigo;
												
												$ban = $this->db->simple_query($mSQL);
												if(!$ban){ memowrite($mSQL,'scst'); $error++; }
												logusu('scst',"Producto ${itcodigo} ACTUALIZADO desde compra ${tipo_doc} ${numero} respetando el margen, Costo Nuevo:". round($costo,2). " $: ${costod} Transac: ${transac} ");
											}else{
												$txtadd='';
												$data  = array();
												for($i=1;$i<5;$i++){
													$obj  = 'precio'.$i;
													$$obj = floatval($itrow->$obj);
													if($$obj > 0){
														$data[$obj]=round($$obj,2);
														$txtadd .= ", ${obj}: ".$data[$obj];
													}
													$obj  = 'preciod'.$i;
													$$obj = floatval($itrow->$obj);
													if($$obj > 0){
														$data[$obj]=round($$obj,2);
														$txtadd .= ", ${obj}: ".$data[$obj];
													}
												}
												$mSQL = $this->db->update_string('sinv', $data, 'codigo='.$dbcodigo);
												logusu('scst',"Producto ${itcodigo} ACTUALIZADO desde compra ${tipo_doc} ${numero}${txtadd}, Control: ${control}, Transac: ${transac}");

												$ban=$this->db->simple_query($mSQL);
												if(!$ban) { memowrite($mSQL,'scst'); $error++; }
											}

											if($itrow->redecen!='N'){
												$this->datasis->sinvredondear($itrow->codigo);
											}
										}elseif($cprecio=='D'){
											$pps=array('precio1','precio2','precio3','precio4','preciod1','preciod2','preciod3','preciod4');
											foreach($pps as $obj){
												$pp  = round(floatval($itrow->$obj),2);
												$mSQL="UPDATE sinv SET ${obj}=${pp} WHERE ${pp}>${obj} AND codigo=${dbcodigo}";
												$ban =$this->db->simple_query($mSQL);
												if(!$ban){ memowrite($mSQL,'scst'); $error++; }
											}
											logusu('scst',"Producto ${itcodigo} ACTUALIZADO desde compra ${tipo_doc} ${numero} solo si es mayor el precio nuevo, Control: ${control}, Transac: ${transac}");
											if($itrow->redecen!='N'){
												$this->datasis->sinvredondear($itrow->codigo);
											}
										} elseif ($cprecio=='M'){  // Fija un Margen
											$mSQL='UPDATE sinv SET
												margen1='.$margens.',
												margen2='.$margens.',
												margen3='.$margens.',
												margen4='.$margens.'-1,
												base1=ROUND('.$costo.'*100/(100-'.$margens.'),2),
												base2=ROUND('.$costo.'*100/(100-'.$margens.'),2),
												base3=ROUND('.$costo.'*100/(100-'.$margens.'),2),
												base4=ROUND('.$costo.'*100/(101-'.$margens.'),2),
												precio1=ROUND(('.$costo.'*100/(100-'.$margens.'))*(1+(iva/100)),2),
												precio2=ROUND(('.$costo.'*100/(100-'.$margens.'))*(1+(iva/100)),2),
												precio3=ROUND(('.$costo.'*100/(100-'.$margens.'))*(1+(iva/100)),2),
												precio4=ROUND(('.$costo.'*100/(101-'.$margens.'))*(1+(iva/100)),2),
												based1=ROUND('.$costod.'*100/(100-'.$margens.'),4),
												based2=ROUND('.$costod.'*100/(100-'.$margens.'),4),
												based3=ROUND('.$costod.'*100/(100-'.$margens.'),4),
												based4=ROUND('.$costod.'*100/(101-'.$margens.'),4),
												preciod1=ROUND(('.$costod.'*100/(100-'.$margens.'))*(1+(iva/100)),4),
												preciod2=ROUND(('.$costod.'*100/(100-'.$margens.'))*(1+(iva/100)),4),
												preciod3=ROUND(('.$costod.'*100/(100-'.$margens.'))*(1+(iva/100)),4),
												preciod4=ROUND(('.$costod.'*100/(101-'.$margens.'))*(1+(iva/100)),4),
												activo="S"
											WHERE codigo='.$dbcodigo;
											$ban=$this->db->simple_query($mSQL);
											logusu('scst',"Producto ${itcodigo} ACTUALIZADO desde compra ${tipo_doc} ${numero} margen fijo ${margens}%, Control: ${control}, Transac: ${transac}");

											if(!$ban){ memowrite($mSQL,'scst'); $error++; }
											if($itrow->redecen!='N'){
												$this->datasis->sinvredondear($itrow->codigo);
											}
										}
									}
									// Actualiza segun el dolar de referencia
									if ($tasaref > 0){
										$mSQL="
											UPDATE sinv SET
											tasad    = ${tasadolar},
											base1    = ROUND(based1*${tasadolar}, 2),
											base2    = ROUND(based2*${tasadolar}, 2),
											base3    = ROUND(based3*${tasadolar}, 2),
											base4    = ROUND(based4*${tasadolar}, 2),
					
											precio1  = ROUND(preciod1*${tasadolar}, 2),
											precio2  = ROUND(preciod2*${tasadolar}, 2),
											precio3  = ROUND(preciod3*${tasadolar}, 2),
											precio4  = ROUND(preciod4*${tasadolar}, 2),
											
											ultimo     = ROUND(ultimod*${tasadolar},   2),
											pond       = ROUND(pondd*${tasadolar},     2),
											standard   = ROUND(standardd*${tasadolar}, 2),
											cotizacion = ROUND(cotizaciond*${tasadolar},2)";
									
/*										
										$mSQL='
											UPDATE sinv SET
											base1    = ROUND(based1*'.$tasaref.',  2),
											base2    = ROUND(based2*'.$tasaref.',  2),
											base3    = ROUND(based3*'.$tasaref.',  2),
											base4    = ROUND(based4*'.$tasaref.',  2),
											precio1  = ROUND(preciod1*'.$tasaref.',2),
											precio2  = ROUND(preciod2*'.$tasaref.',2),
											precio3  = ROUND(preciod3*'.$tasaref.',2),
											precio4  = ROUND(preciod4*'.$tasaref.',2),
											ultimo   = ROUND(ultimod*'.$tasaref.',  2)
											WHERE moneda="USD" AND codigo='.$dbcodigo;
										$this->db->query($mSQL);
										$mSQL='
											UPDATE sinv SET
											based1    = ROUND(base1/'.$tasaref.',  4),
											based2    = ROUND(base2/'.$tasaref.',  4),
											based3    = ROUND(base3/'.$tasaref.',  4),
											based4    = ROUND(base4/'.$tasaref.',  4),
											preciod1  = ROUND(precio1/'.$tasaref.',4),
											preciod2  = ROUND(precio2/'.$tasaref.',4),
											preciod3  = ROUND(precio3/'.$tasaref.',4),
											preciod4  = ROUND(precio4/'.$tasaref.',4),
											ultimod   = ROUND(ultimo/'.$tasaref.', 4)
											WHERE moneda="VES" AND codigo='.$dbcodigo;
*/
										$this->db->query($mSQL);
									}
									//Fin del cambio de precios
								}


								if($itrow->rmargen!='S' || $cprecio=='N' || $cprecio=='D'){
									//Actualiza los margenes y bases
									$mSQL='UPDATE sinv SET
										base1   = ROUND(precio1*10000/(100+iva))/100,
										base2   = ROUND(precio2*10000/(100+iva))/100,
										base3   = ROUND(precio3*10000/(100+iva))/100,
										base4   = ROUND(precio4*10000/(100+iva))/100,
										margen1 = ROUND(10000-('.$costo.'*10000/base1))/100,
										margen2 = ROUND(10000-('.$costo.'*10000/base2))/100,
										margen3 = ROUND(10000-('.$costo.'*10000/base3))/100,
										margen4 = ROUND(10000-('.$costo.'*10000/base4))/100,
										based1  = ROUND(preciod1*1000000/(100+iva))/10000,
										based2  = ROUND(preciod2*1000000/(100+iva))/10000,
										based3  = ROUND(preciod3*1000000/(100+iva))/10000,
										based4  = ROUND(preciod4*1000000/(100+iva))/10000,
										activo="S", etiqueta="S"
									WHERE codigo='.$dbcodigo;
									$ban=$this->db->simple_query($mSQL);
									if(!$ban){ memowrite($mSQL,'scst'); $error++; }
								}

								// Coloca el precio de venta
								if( $marcado > 0 ){
									$mSQL='UPDATE sinv SET
										base1    = '.$marcado.',
										base2    = '.$marcado.',
										base3    = '.$marcado.',
										base4    = '.$marcado.',
										margen1  = ROUND(10000-('.$costo.'*10000/'.$marcado.'))/100,
										margen2  = ROUND(10000-('.$costo.'*10000/'.$marcado.'))/100,
										margen3  = ROUND(10000-('.$costo.'*10000/'.$marcado.'))/100,
										margen4  = ROUND(10000-('.$costo.'*10000/'.$marcado.'))/100,
										precio1  = ROUND('.$marcado.'*(100+iva)/100,2),
										precio2  = ROUND('.$marcado.'*(100+iva)/100,2),
										precio3  = ROUND('.$marcado.'*(100+iva)/100,2),
										precio4  = ROUND('.$marcado.'*(100+iva)/100,2),
										based1   = ROUND('.$marcado.'/'.$tasaref.',2),
										based2   = ROUND('.$marcado.'/'.$tasaref.',2),
										based3   = ROUND('.$marcado.'/'.$tasaref.',2),
										based4   = ROUND('.$marcado.'/'.$tasaref.',2),
										preciod1 = ROUND(ROUND('.$marcado.'/'.$tasaref.',2)*(100+iva)/100,2),
										preciod2 = ROUND(ROUND('.$marcado.'/'.$tasaref.',2)*(100+iva)/100,2),
										preciod3 = ROUND(ROUND('.$marcado.'/'.$tasaref.',2)*(100+iva)/100,2),
										preciod4 = ROUND(ROUND('.$marcado.'/'.$tasaref.',2)*(100+iva)/100,2),
										activo="S", etiqueta="S"
									WHERE codigo='.$dbcodigo;
									$ban=$this->db->simple_query($mSQL);
									if(!$ban){ memowrite($mSQL,'scst'); $error++; }
								}
								//Fin de la actualizacion de inventario
//die($mSQL);
								// Guarda lotes
								$usalote = $this->datasis->dameval('SELECT lote FROM sinv WHERE codigo='.$dbcodigo);
								if(strlen(trim($itrow->lote)) > 0 && $usalote == 'S'){
								//if ( !empty($itrow->lote) ){
									$dblote = $this->db->escape($itrow->lote);
									$mSQL = "SELECT COUNT(*) FROM lotesinv WHERE codigo=".$dbcodigo." AND lote=".$dblote." AND alma=".$dbdepo;
									if($this->datasis->dameval( $mSQL) == 1){
										$mSQL = "UPDATE lotesinv SET existen=existen+".$itrow->cantidad.", vence='".$itrow->flote."' WHERE codigo=".$dbcodigo." AND lote=".$dblote;
									}else{
										$mSQL = "INSERT INTO lotesinv SET codigo=".$dbcodigo.
										", existen=".$itrow->cantidad.
										", lote=".$dblote.
										", alma=".$dbdepo.
										", precio=".$itrow->precio1.
										", vence='".$itrow->flote."'";
									}
									$ban = $this->db->query($mSQL);
									if(!$ban){ memowrite($mSQL,'scst'); $error++; }
									$mSQL = "INSERT INTO lotesmov SET codigo=".$dbcodigo.
										", cantidad=".$itrow->cantidad.
										", lote=".$dblote.
										", origen='SCST'".
										", alma=".$dbdepo.
										", precio=".$itrow->precio1.
										", vence=".$itrow->flote.
										",transac=".$dbtransac.
										", id_linea=".$itrow->id;
									$ban=$this->db->query($mSQL);
									if(!$ban){ memowrite($mSQL,'scst'); $error++; }
								}
								//Fin de guarde de lotes

								if(count($mORDENES) > 0){
									$mSALDO = floatval($itrow->cantidad);
									foreach($mORDENES as $orden){
										$dbitorden = $this->db->escape($orden);
										$ordcalma  = $this->datasis->dameval('SELECT almacen FROM ordc WHERE numero ='.$dbitorden);
										
										if($mSALDO > 0){
											$mSQL   = "SELECT IF(recibido>cantidad,0,cantidad-recibido) AS tempo  FROM itordc WHERE numero=${dbitorden} AND codigo=${dbcodigo}";
											$mTEMPO = floatval($this->datasis->dameval($mSQL));
											if($mTEMPO > 0){
												if($mSALDO>$mTEMPO){
													$mSALDO=$mTEMPO;
												}
												if($mSALDO<=$mTEMPO){
													$mSQL = "UPDATE itordc SET recibido=recibido+${mSALDO} WHERE numero=${dbitorden} AND codigo=${dbcodigo}";
													$this->db->simple_query($mSQL);
													$mSQL = "UPDATE sinv SET exord=IF(exord>${mSALDO},exord-${mSALDO},0) WHERE codigo=${dbcodigo}";
													$this->db->simple_query($mSQL);
													$mSALDO = 0;
												}else{
													$mSQL = "UPDATE itordc SET recibido=IF(${mTEMPO}>recibido,recibido-${mTEMPO},0) WHERE numero=${dbitorden} AND codigo=${dbcodigo}";
													$this->db->simple_query($mSQL);
													$mSQL = "UPDATE sinv SET exord=IF(exord>${mTEMPO},exord-${mTEMPO},0) WHERE codigo=${dbcodigo}";
													$this->db->simple_query($mSQL);
													$mSALDO -= $mTEMPO;
												}
											}
											// Transfiere los lotes
											$mSQL = "
											INSERT IGNORE INTO lotesinv (codigo, alma, lote, vence, existen, precio)
											SELECT codigo, '".$ordcalma."' alma, lote, vence, cantidad existen, precio 
											FROM ordclote 
											WHERE numero=${dbitorden} AND codigo=${dbcodigo}";
											$this->db->query($mSQL);

										}
									}
								}
							}
						}
					}

					// ******* Comienzan las CXC  ********************** marcado

					//Limpia primero la data
					if ($encxp <> 'S'){
						$mSQL='DELETE FROM sprm WHERE transac='.$this->db->escape($transac);
						$ban=$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'scst'); $error++; }
					}

					//Inicio de la retencion
					$contribu= $this->datasis->traevalor('CONTRIBUYENTE','Tipo de Comtribuyente, NORMAL o ESPECIAL');
					$rif     = $this->datasis->traevalor('RIF','Numero de RIF de la empresa');

					if($tipo_doc=='FC'){
						if ($encxp <> 'S'){  // Si ya esta en cxp no hace esta parte
							if($reteiva>0 && $contribu=='ESPECIAL' && strtoupper($rif[0])!='V'){
								//Crea la nota de credito
								$mnumnc = $this->datasis->fprox_numero('num_nc');
								$sprm               = array();
								$sprm['cod_prv']    = $proveed;
								$sprm['nombre']     = $row['nombre'];
								$sprm['tipo_doc']   = 'NC';
								$sprm['numero']     = $mnumnc;
								$sprm['fecha']      = $actuali;
								$sprm['monto']      = $reteiva;
								$sprm['impuesto']   = 0;
								$sprm['abonos']     = $reteiva;
								$sprm['vence']      = $actuali;
								$sprm['tipo_ref']   = 'FC';
								$sprm['num_ref']    = $row['numero'];
								$sprm['observa1']   = 'RET/IVA CAUSADA A FC'.$row['numero'];
								$sprm['estampa']    = $estampa;
								$sprm['hora']       = $hora;
								$sprm['transac']    = $transac;
								$sprm['usuario']    = $usuario;
								$sprm['codigo']     = 'NOCON';
								$sprm['descrip']    = 'NOTA DE CONTABILIDAD';
								$mSQL = $this->db->insert_string('sprm', $sprm);
								$ban  = $this->db->simple_query($mSQL);
								if(!$ban){ memowrite($mSQL,'scst'); $error++; }
	
								//Aplica la NC a la FC
								$itppro=array();
								$itppro['numppro']    = $mnumnc;
								$itppro['tipoppro']   = 'NC';
								$itppro['cod_prv']    = $proveed;
								$itppro['tipo_doc']   = 'FC';
								$itppro['numero']     = $row['numero'];
								$itppro['fecha']      = $actuali;
								$itppro['monto']      = $reteiva;
								$itppro['abono']      = $reteiva;
								$itppro['ppago']      = 0;
								$itppro['reten']      = 0;
								$itppro['cambio']     = 0;
								$itppro['mora']       = 0;
								$itppro['transac']    = $transac;
								$itppro['estampa']    = $estampa;
								$itppro['hora']       = $hora;
								$itppro['usuario']    = $usuario;
								$itppro['preten']     = 0;
								$itppro['creten']     = 0;
								$itppro['breten']     = 0;
								$itppro['reteiva']    = 0;
								$mSQL = $this->db->insert_string('itppro', $itppro);
								$ban  = $this->db->simple_query($mSQL);
								if(!$ban){ memowrite($mSQL,'scst'); $error++;}
	
								//Crea la nota de debito
								$mnumnd = $this->datasis->fprox_numero('num_nd');
								$sprm=array();
								$sprm['cod_prv']   = 'REIVA';
								$sprm['nombre']    = 'RETENCION DE I.V.A. POR COMPENSAR';
								$sprm['tipo_doc']  = 'ND';
								$sprm['numero']    = $mnumnd;
								$sprm['fecha']     = $actuali;
								$sprm['monto']     = $reteiva;
								$sprm['impuesto']  = 0;
								$sprm['abonos']    = 0;
								$sprm['vence']     = $actuali;
								$sprm['tipo_ref']  = 'FC';
								$sprm['num_ref']   = $row['numero'];
								$sprm['observa1']  = 'RET/IVA DE '.$proveed.' A DOC. FC'.$row['numero'];
								$sprm['estampa']   = $estampa;
								$sprm['hora']      = $hora;
								$sprm['transac']   = $transac;
								$sprm['usuario']   = $usuario;
								$sprm['codigo']    = 'NOCON';
								$sprm['descrip']   = 'NOTA DE CONTABILIDAD';
								$mSQL = $this->db->insert_string('sprm', $sprm);
								$ban=$this->db->simple_query($mSQL);
								if(!$ban){ memowrite($mSQL,'scst'); $error++;}
	
	
								//Chequea si debe devolver la retencion
								$creariva= true;
								$rivagtotal = $row['cstotal']+$row['cimpuesto'];
								$scstret = $this->datasis->traevalor('SCSTNRETIVA','Siempre genera una nueva retencion de iva cuando se reversa la compra o el gasto');
								$ivaplica= $this->datasis->ivaplica($fecha);
								$emision = ($fecha > $actuali) ? $fecha : $actuali;
								if($scstret!='S' && !empty($row['rivanula'])){
									$dbrivanula = $this->db->escape($row['rivanula']);
									$sql = "SELECT tasaredu, tasaadic, tasa, afecta,fecha,nfiscal,numero,
										general, geneimpu, adicional, adicimpu, reducida, reduimpu, reiva,
										stotal, impuesto, gtotal, tipo_doc, emision,clipro,exento,id
									FROM riva
									WHERE transac=${dbrivanula}";
									$rivarow    = $this->datasis->damerow($sql);
	
									if(!empty($rivarow)){
										$chck  = 0;
										$chck += (str_replace('-','',$rivarow['emision']) == str_replace('-','',$emision));
										$chck += (str_replace('-','',$rivarow['fecha'])   == str_replace('-','',$fecha));
	
										$chck += (floatval($rivarow['reiva'])     == $reteiva);
										$chck += (floatval($rivarow['exento'])    == floatval($row['cexento']));
										$chck += (floatval($rivarow['tasa'])      == floatval($ivaplica['tasa']));
										$chck += (floatval($rivarow['tasaadic'])  == floatval($ivaplica['sobretasa']));
										$chck += (floatval($rivarow['tasaredu'])  == floatval($ivaplica['redutasa']));
										$chck += (floatval($rivarow['general'])   == floatval($row['cgenera']));
										$chck += (floatval($rivarow['geneimpu'])  == floatval($row['civagen']));
										$chck += (floatval($rivarow['adicional']) == floatval($row['cadicio']));
										$chck += (floatval($rivarow['adicimpu'])  == floatval($row['civaadi']));
										$chck += (floatval($rivarow['reducida'])  == floatval($row['creduci']));
										$chck += (floatval($rivarow['reduimpu'])  == floatval($row['civared']));
										$chck += (floatval($rivarow['stotal'])    == floatval($row['cstotal']));
										$chck += (floatval($rivarow['impuesto'])  == floatval($row['cimpuesto']));
										$chck += (floatval($rivarow['gtotal'])    == $rivagtotal);
	
										$chck += (trim($rivarow['tipo_doc'])  == $tipo_doc);
										$chck += (trim($rivarow['afecta'])    == trim($row['fafecta']));
										$chck += (trim($rivarow['clipro'])    == trim($proveed));
	
										if($chck==19){
											$ddata = array(
												'transac' => $transac,
												'numero'  => $row['numero'],
												'nfiscal' => $row['nfiscal']
											);
											$mSQL= $this->db->update_string('riva', $ddata, 'id='.$rivarow['id']);
											$ban = $this->db->simple_query($mSQL);
											if(!$ban){ memowrite($mSQL,'scst'); $error++; }
											$creariva=false;
										}
									}
								}
	
								//Crea la retencion
								if($creariva){
									$niva    = $this->datasis->fprox_numero('niva');
	
									$riva['nrocomp']    = $niva;
									$riva['emision']    = $emision;
									$riva['periodo']    = substr($riva['emision'],0,6) ;
									$riva['tipo_doc']   = $tipo_doc;
									$riva['fecha']      = $fecha;
									$riva['numero']     = $row['numero'];
									$riva['nfiscal']    = $row['nfiscal'];
									$riva['afecta']     = $row['fafecta'];
									$riva['clipro']     = $proveed;
									$riva['nombre']     = $row['nombre'];
									$riva['rif']        = $this->datasis->dameval('SELECT rif FROM sprv WHERE proveed='.$this->db->escape($proveed));
									$riva['exento']     = $row['cexento'];
									$riva['tasa']       = $ivaplica['tasa'];
									$riva['tasaadic']   = $ivaplica['sobretasa'];
									$riva['tasaredu']   = $ivaplica['redutasa'];
									$riva['general']    = $row['cgenera'];
									$riva['geneimpu']   = $row['civagen'];
									$riva['adicional']  = $row['cadicio'];
									$riva['adicimpu']   = $row['civaadi'];
									$riva['reducida']   = $row['creduci'];
									$riva['reduimpu']   = $row['civared'];
									$riva['stotal']     = $row['cstotal'];
									$riva['impuesto']   = $row['cimpuesto'];
									$riva['gtotal']     = $rivagtotal;
									$riva['reiva']      = $reteiva;
									$riva['transac']    = $transac;
									$riva['estampa']    = $estampa;
									$riva['hora']       = $hora;
									$riva['usuario']    = $usuario;
									$riva['reduiva']    = $reduiva;
									$riva['rebamonto']  = $rebamonto;
									$mSQL=$this->db->insert_string('riva', $riva);
									$ban =$this->db->simple_query($mSQL);
									if(!$ban){ memowrite($mSQL,'scst'); $error++; }
								}
							}else{
								$reteiva=0;
							}//Fin de la retencion
	
							//Inicio de la retencion ISLR
							$reten=floatval($row['reten']);
							if($reten>0){
								//Crea la nota de credito
								$mnumnc = $this->datasis->fprox_numero('num_nc');
								$sprm=array();
								$sprm['cod_prv']    = $proveed;
								$sprm['nombre']     = $row['nombre'];
								$sprm['tipo_doc']   = 'NC';
								$sprm['numero']     = $mnumnc;
								$sprm['fecha']      = $actuali;
								$sprm['monto']      = $reten;
								$sprm['impuesto']   = 0;
								$sprm['abonos']     = $reten;
								$sprm['vence']      = $actuali;
								$sprm['tipo_ref']   = $tipo_doc;
								$sprm['num_ref']    = $row['numero'];
								$sprm['observa1']   = 'RETENCION DE I.S.L.R. CAUSADA EN';
								$sprm['observa2']   = $tipo_doc.$row['numero'].' DE FECHA '.dbdate_to_human($row['fecha']);
								$sprm['estampa']    = $estampa;
								$sprm['hora']       = $hora;
								$sprm['transac']    = $transac;
								$sprm['usuario']    = $usuario;
								$sprm['codigo']     = 'NOCON';
								$sprm['descrip']    = 'NOTA DE CONTABILIDAD';
								$mSQL = $this->db->insert_string('sprm', $sprm);
								$ban=$this->db->simple_query($mSQL);
								if(!$ban){ memowrite($mSQL,'scst'); $error++; }
	
								//Aplica la NC a la FC
								$itppro=array();
								$itppro['numppro']    = $mnumnc;
								$itppro['tipoppro']   = 'NC';
								$itppro['cod_prv']    = $proveed;
								$itppro['tipo_doc']   = 'FC';
								$itppro['numero']     = $row['numero'];
								$itppro['fecha']      = $actuali;
								$itppro['monto']      = $reten;
								$itppro['abono']      = $reten;
								$itppro['ppago']      = 0;
								$itppro['reten']      = 0;
								$itppro['cambio']     = 0;
								$itppro['mora']       = 0;
								$itppro['transac']    = $transac;
								$itppro['estampa']    = $estampa;
								$itppro['hora']       = $hora;
								$itppro['usuario']    = $usuario;
								$itppro['preten']     = 0;
								$itppro['creten']     = 0;
								$itppro['breten']     = 0;
								$itppro['reteiva']    = 0;
								$mSQL = $this->db->insert_string('itppro', $itppro);
								$ban=$this->db->simple_query($mSQL);
								if(!$ban){ memowrite($mSQL,'scst'); $error++;}
	
								//Crea la nota de debito
								$mnsprm   = $this->datasis->fprox_numero('num_nd');
								$ccontrol = $this->datasis->fprox_numero('nsprm');
	
								$data=array();
								$data['cod_prv']    = 'RETEN';
								$data['nombre']     = 'RETENCIONES POR ENTERAR';
								$data['tipo_doc']   = 'ND';
								$data['numero']     = $mnsprm;
								$data['fecha']      = $actuali;
								$data['monto']      = $reten;
								$data['impuesto']   = 0;
								$data['abonos']     = 0;
								$data['vence']      = $actuali;
								$data['tipo_ref']   = $tipo_doc;
								$data['num_ref']    = $row['numero'];
								$data['observa1']   = 'RETENCION DE I.S.L.R. CAUSADA EN';
								$data['observa2']   = $tipo_doc.$row['numero'].' DE FECHA '.dbdate_to_human($row['fecha']);
								$data['transac']    = $transac;
								$data['estampa']    = $estampa;
								$data['hora']       = $hora;
								$data['usuario']    = $usuario;
								$data['reteiva']    = 0;
								$data['montasa']    = 0;
								$data['monredu']    = 0;
								$data['monadic']    = 0;
								$data['tasa']       = 0;
								$data['reducida']   = 0;
								$data['sobretasa']  = 0;
								$data['exento']     = 0;
								$data['control']    = $ccontrol;
								$data['codigo']     = 'NOCON';
								$data['descrip']    = 'NOTA DE CONTABILIDAD';
	
								$sql=$this->db->insert_string('sprm', $data);
								$ban=$this->db->simple_query($sql);
								if($ban==false){ memowrite($sql,'gser');}
	
							}//Fin de la retencion ISLR
	
							//Carga la CxP
							$sprm=array();
							$causado = $this->datasis->fprox_numero('ncausado');
							$sprm['cod_prv']  = $proveed;
							$sprm['nombre']   = $row['nombre'];
							$sprm['tipo_doc'] = $tipo_doc;
							$sprm['numero']   = $row['numero'];
							$sprm['fecha']    = $actuali;
							$sprm['vence']    = $vence;
							$sprm['monto']    = $row['ctotal'];
							$sprm['impuesto'] = $row['cimpuesto'];
							$sprm['abonos']   = $reteiva+$reten;
							$sprm['observa1'] = 'FACTURA DE COMPRA';
							$sprm['reteiva']  = $reteiva;
							$sprm['causado']  = $causado;
							$sprm['estampa']  = $estampa;
							$sprm['usuario']  = $usuario;
							$sprm['hora']     = $hora;
							$sprm['transac']  = $transac;
							$sprm['montasa']  = $row['cgenera'];
							$sprm['tasa']     = $row['civagen'];
							$sprm['monadic']  = $row['cadicio'];
							$sprm['sobretasa']= $row['civaadi'];
							$sprm['monredu']  = $row['creduci'];
							$sprm['reducida'] = $row['civared'];
							$sprm['exento']   = $row['cexento'];
							$sprm['reduiva']  = $reduiva;
							$sprm['rebamonto']= $rebamonto;
							if($tipo_doc=='FC' && $row['ctotal']>$montonet){
								$sprm['ppago'] = $row['ctotal']-$montonet;
							}else{
								$sprm['ppago'] = 0;
							}
							if($dfaltante>0){
								$sprm['noabonable']=$dfaltante;
							}
							// Dolares
							$sprm['montod']     = round($sprm['monto']/$tasacompra,2);
							$sprm['impuestod']  = round($sprm['impuesto']/$tasacompra,2);
							$sprm['abonosd']    = round($sprm['abonos']/$tasacompra,2);
							$sprm['reteivad']   = round($sprm['reteiva']/$tasacompra,2);
							$sprm['montasad']   = round($sprm['montasa']/$tasacompra,2);
							$sprm['tasad']      = round($sprm['tasa']/$tasacompra,2);
							$sprm['monadicd']   = round($sprm['monadic']/$tasacompra,2);
							$sprm['sobretasad'] = round($sprm['sobretasa']/$tasacompra,2);
							$sprm['monredud']   = round($sprm['monredu']/$tasacompra,2);
							$sprm['reducidad']  = round($sprm['reducida']/$tasacompra,2);
							$sprm['exentod']    = round($sprm['exento']/$tasacompra,2);
							$sprm['reduivad']   = round($sprm['reduiva']/$tasacompra,2);
							$sprm['rebamontod'] = round($sprm['rebamonto']/$tasacompra,2);
							$sprm['ppagod']     = round($sprm['ppago']/$tasacompra,2);
							$sprm['cdolar']     = $cdolar;

							if($dfaltante>0){
								$sprm['noabonable']=$dfaltante;
							}
							
							$mSQL=$this->db->insert_string('sprm', $sprm);
							$ban =$this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'scst'); $error++; }
							//Fin de la carga de la CxP
	
						}
					}

					//Si viene de ordc
					$qquery = $this->db->query('SELECT orden FROM scstordc WHERE compra=?',array($control));
					foreach($qquery->result() as $rrow){
						$orcompra=', Orden de compra: '.$rrow->orden;
						$dborden = $this->db->escape($rrow->orden);
						$ordreci =intval($this->datasis->dameval('SELECT COUNT(*) AS c FROM itordc WHERE recibido>0 AND numero='.$dborden));
						if($ordreci>0){
							if($tordc=='S'){
								$sta='CE';
							}else{
								$ordcana=intval($this->datasis->dameval('SELECT COUNT(*) AS c FROM itordc WHERE cantidad>recibido AND numero='.$dborden));
								if($ordcana>0){
									$sta='BA';
								}else{
									$sta='CE';
								}
							}
							$mSQL = "UPDATE ordc SET status='${sta}' WHERE numero=${dborden}";
							$ban  = $this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'scst'); $error++; }
						}
					}
					//Fin ordc

					$mSQL='UPDATE scst SET actuali=CURDATE(), recep='.$actuali.', rivanula="" WHERE control='.$dbcontrol;
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'scst'); $error++; }

				}elseif($tipo_doc=='NC'){
					//Carga de devoluciones de mercancia
					$transac = $row['transac'];
					$depo    = $row['depo'];
					$proveed = $row['proveed'];
					$fafecta = $row['fafecta'];

					$fecha   = str_replace('-','',$row['fecha']);
					$vence   = $row['vence'];
					if(empty($row['reteiva'])){
						$reteiva = 0;
					}else{
						$reteiva = $row['reteiva'];
					}
					if(empty($actuali)) $actuali=date('Ymd');

					$dbfafecta = $this->db->escape($fafecta);
					$numafecta = $this->datasis->dameval("SELECT serie   FROM scst WHERE proveed='${proveed}' AND numero=${dbfafecta}");
					$traffecta = $this->datasis->dameval("SELECT transac FROM scst WHERE proveed='${proveed}' AND numero=${dbfafecta}");
					$adlog    .= ", Afecta: ${numafecta}";

					//Modifica las cantidades
					$sql='
						SELECT a.codigo,a.cantidad, b.tipo
						FROM itscst AS a 
						JOIN sinv AS b ON a.codigo=b.codigo 
						WHERE a.control=?';
					$qquery=$this->db->query($sql,array($control));

					if($qquery->num_rows()>0){
						foreach ($qquery->result() as $itrow){
							if($itrow->tipo[0]!='S'){
								//Chequea que no este in inventario fisico antes de cargar cantidades
								$dbcodigo = $this->db->escape($itrow->codigo);
								$mSQL="
									SELECT COUNT(*) AS cana
									FROM stra   AS a
									JOIN itstra AS b ON a.numero=b.numero
									WHERE a.envia='INFI' AND a.recibe=${dbdepo} AND b.codigo=${dbcodigo} AND a.fecha>${dbactuali}";
								$chinnfis = intval($this->datasis->dameval($mSQL));
								if($chinnfis==0){
									$this->datasis->sinvcarga($itrow->codigo,$depo,(-1)*$itrow->cantidad);
								}
							}
						}
					}
					//Fin de las cantidades

					//Limpia primero la data
					$mSQL = 'DELETE FROM sprm WHERE transac='.$this->db->escape($transac);
					$ban  = $this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'scst'); $error++; }

					//Inicio de la retencion
					if($reteiva>0){
						//Crea la nota de debito
						$mnumnd = $this->datasis->fprox_numero('num_nd');
						$sprm=array();
						$sprm['cod_prv']    = $proveed;
						$sprm['nombre']     = $row['nombre'];
						$sprm['tipo_doc']   = 'ND';
						$sprm['numero']     = $mnumnd;
						$sprm['fecha']      = $actuali;
						$sprm['monto']      = $reteiva;
						$sprm['impuesto']   = 0;
						$sprm['abonos']     = $reteiva;
						$sprm['vence']      = $actuali;
						$sprm['tipo_ref']   = $tipo_doc;
						$sprm['num_ref']    = $row['numero'];
						$sprm['observa1']   = 'RET/IVA CAUSADA A NC'.$row['numero'];
						$sprm['estampa']    = $estampa;
						$sprm['hora']       = $hora;
						$sprm['transac']    = $transac;
						$sprm['usuario']    = $usuario;
						$sprm['codigo']     = 'NOCON';
						$sprm['descrip']    = 'NOTA DE CONTABILIDAD';
						$mSQL = $this->db->insert_string('sprm', $sprm);
						$ban=$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'scst'); $error++; }

						//Aplica la ND a la NC
						$itppro=array();
						$itppro['numppro']    = $mnumnd;
						$itppro['tipoppro']   = 'ND';
						$itppro['cod_prv']    = $proveed;
						$itppro['tipo_doc']   = 'NC';
						$itppro['numero']     = $row['numero'];
						$itppro['fecha']      = $actuali;
						$itppro['monto']      = $reteiva;
						$itppro['abono']      = $reteiva;
						$itppro['ppago']      = 0;
						$itppro['reten']      = 0;
						$itppro['cambio']     = 0;
						$itppro['mora']       = 0;
						$itppro['transac']    = $transac;
						$itppro['estampa']    = $estampa;
						$itppro['hora']       = $hora;
						$itppro['usuario']    = $usuario;
						$itppro['preten']     = 0;
						$itppro['creten']     = 0;
						$itppro['breten']     = 0;
						$itppro['reteiva']    = 0;
						$mSQL = $this->db->insert_string('itppro', $itppro);
						$ban  = $this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'scst'); $error++;}

						//Crea la nota de credito
						$mnumnc = $this->datasis->fprox_numero('num_nc');
						$sprm=array();
						$sprm['cod_prv']   = 'REIVA';
						$sprm['nombre']    = 'RETENCION DE I.V.A. POR COMPENSAR';
						$sprm['tipo_doc']  = 'NC';
						$sprm['numero']    = $mnumnc;
						$sprm['fecha']     = $actuali;
						$sprm['monto']     = $reteiva;
						$sprm['impuesto']  = 0;
						$sprm['abonos']    = $reteiva;  //0;
						$sprm['vence']     = $actuali;
						$sprm['tipo_ref']  = 'NC';
						$sprm['num_ref']   = $row['numero'];
						$sprm['observa1']  = 'RET/IVA DE '.$proveed.' A DOC. NC'.$row['numero'];
						$sprm['estampa']   = $estampa;
						$sprm['hora']      = $hora;
						$sprm['transac']   = $transac;
						$sprm['usuario']   = $usuario;
						$sprm['codigo']    = 'NOCON';
						$sprm['descrip']   = 'NOTA DE CONTABILIDAD';
						$mSQL = $this->db->insert_string('sprm', $sprm);
						$ban  = $this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'scst'); $error++;}


						// Aplica la retencion a la original

						//Abona la ND original
						$this->db->query("UPDATE sprm SET abonos = abonos+${reteiva} WHERE transac=${traffecta} AND cod_prv='REIVA'");
						$query2	= $this->datasis->damerow("SELECT numero, fecha, monto, abonos FROM sprm WHERE transac=${traffecta} AND cod_prv='REIVA'");
						if (!empty($query2)){
							$data=array();
							$data['numppro']	= $row['numero'];
							$data['tipoppro']	= 'NC';
							$data['cod_prv']	= 'REIVA';
							$data['tipo_doc']	= 'ND';
							$data['numero']		= $query2['numero'];
							$data['fecha']		= $query2['fecha'];
							$data['monto'] 		= $query2['monto'];
							$data['abono'] 		= $reteiva;
							$data['ppago']		= 0;
							$data['reten']		= 0;
							$data['cambio']		= 0;
							$data['mora']		= 0;
							$data['transac']    = $transac;
							$data['usuario']    = $usuario;
							$data['estampa']    = $estampa;
							$data['hora']       = $hora;
							$data['preten']		= 0;
							$data['creten']		= 0;
							$data['breten']		= 0;
							$data['reteiva']	= 0;
							$this->db->insert('itppro', $data);
						}
						//

						//Revisa si puede revivir la retencion
						$creariva= true;
						$scstret = $this->datasis->traevalor('SCSTNRETIVA');

						$ivaplica= $this->datasis->ivaplica($fecha);  // Tasa vigente a la fecha
						if(!empty($feafecta) && $feafecta!='0000-00-00'){
							$ivaplica= $this->datasis->ivaplica($feafecta);
						}
						$emision = ($fecha > $actuali) ? $fecha : $actuali;
						if($scstret!='S' && !empty($row['rivanula'])){
							$dbrivanula = $this->db->escape($row['rivanula']);
							$sql = "
							SELECT tasaredu, tasaadic, tasa, afecta,fecha,nfiscal,numero,
								general, geneimpu, adicional, adicimpu, reducida, reduimpu, reiva,
								stotal, impuesto, gtotal, tipo_doc, emision,clipro,exento,id
							FROM riva
							WHERE transac=${dbrivanula}";
							$rivarow = $this->datasis->damerow($sql);
							if(!empty($rivarow)){
								$chck  = 0;
								$chck += (str_replace('-','',$rivarow['emision']) == str_replace('-','',$emision));
								$chck += (str_replace('-','',$rivarow['fecha'])   == str_replace('-','',$fecha));

								$chck += (floatval($rivarow['reiva'])     == $reteiva);
								$chck += (floatval($rivarow['exento'])    == floatval($row['cexento']));
								$chck += (floatval($rivarow['tasa'])      == floatval($ivaplica['tasa']));
								$chck += (floatval($rivarow['tasaadic'])  == floatval($ivaplica['sobretasa']));
								$chck += (floatval($rivarow['tasaredu'])  == floatval($ivaplica['redutasa']));
								$chck += (floatval($rivarow['general'])   == floatval($row['cgenera']));
								$chck += (floatval($rivarow['geneimpu'])  == floatval($row['civagen']));
								$chck += (floatval($rivarow['adicional']) == floatval($row['cadicio']));
								$chck += (floatval($rivarow['adicimpu'])  == floatval($row['civaadi']));
								$chck += (floatval($rivarow['reducida'])  == floatval($row['creduci']));
								$chck += (floatval($rivarow['reduimpu'])  == floatval($row['civared']));
								$chck += (floatval($rivarow['stotal'])    == floatval($row['cstotal']));
								$chck += (floatval($rivarow['impuesto'])  == floatval($row['cimpuesto']));
								$chck += (floatval($rivarow['gtotal'])    == floatval($row['ctotal']));

								$chck += (trim($rivarow['tipo_doc'])  == $tipo_doc);
								$chck += (trim($rivarow['afecta'])    == trim($row['fafecta']));
								$chck += (trim($rivarow['clipro'])    == trim($proveed));

								if($chck==19){
									$ddata = array(
										'transac' => $transac,
										'numero'  => $row['numero'],
										'nfiscal' => $row['nfiscal']
									);
									$mSQL= $this->db->update_string('riva', $ddata, 'id='.$rivarow['id']);
									$ban = $this->db->simple_query($mSQL);
									if(!$ban){ memowrite($mSQL,'scst'); $error++; }
									$creariva=false;
								}
							}
						}

						//Crea la retencion
						if($creariva){
							$niva    = $this->datasis->fprox_numero('niva');

							$riva['nrocomp']    = $niva;
							$riva['emision']    = $emision;
							$riva['periodo']    = substr($riva['emision'],0,6) ;
							$riva['tipo_doc']   = $tipo_doc;
							$riva['fecha']      = $fecha;
							$riva['numero']     = $row['numero'];
							$riva['nfiscal']    = $row['nfiscal'];
							$riva['afecta']     = $row['fafecta'];
							$riva['clipro']     = $proveed;
							$riva['nombre']     = $row['nombre'];
							$riva['rif']        = $this->datasis->dameval('SELECT rif FROM sprv WHERE proveed='.$this->db->escape($proveed));
							$riva['exento']     = $row['cexento'];
							$riva['tasa']       = $ivaplica['tasa'];
							$riva['tasaadic']   = $ivaplica['sobretasa'];
							$riva['tasaredu']   = $ivaplica['redutasa'];
							$riva['general']    = $row['cgenera'];
							$riva['geneimpu']   = $row['civagen'];
							$riva['adicional']  = $row['cadicio'];
							$riva['adicimpu']   = $row['civaadi'];
							$riva['reducida']   = $row['creduci'];
							$riva['reduimpu']   = $row['civared'];
							$riva['stotal']     = $row['cstotal'];
							$riva['impuesto']   = $row['cimpuesto'];
							$riva['gtotal']     = $row['ctotal'];
							$riva['reiva']      = $reteiva;
							$riva['transac']    = $transac;
							$riva['estampa']    = $estampa;
							$riva['hora']       = $hora;
							$riva['usuario']    = $usuario;
							$riva['rebamonto']  = $rebamonto;
							$mSQL=$this->db->insert_string('riva', $riva);
							$ban =$this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'scst'); $error++; }
						}
					}//Fin de la retencion


					//Inicio de la retencion ISLR
					$reten=floatval($row['reten']);
					if($reten>0){
						//Crea la nota de credito
						$mnumnc = $this->datasis->fprox_numero('num_nd');
						$sprm=array();
						$sprm['cod_prv']    = $proveed;
						$sprm['nombre']     = $row['nombre'];
						$sprm['tipo_doc']   = 'ND';
						$sprm['numero']     = $mnumnc;
						$sprm['fecha']      = $actuali;
						$sprm['monto']      = $reten;
						$sprm['impuesto']   = 0;
						$sprm['abonos']     = $reten;
						$sprm['vence']      = $actuali;
						$sprm['tipo_ref']   = $tipo_doc;
						$sprm['num_ref']    = $row['numero'];
						$sprm['observa1']   = 'RETENCION DE I.S.L.R. CAUSADA EN';
						$sprm['observa2']   = $tipo_doc.$row['numero'].' DE FECHA '.dbdate_to_human($row['fecha']);
						$sprm['estampa']    = $estampa;
						$sprm['hora']       = $hora;
						$sprm['transac']    = $transac;
						$sprm['usuario']    = $usuario;
						$sprm['codigo']     = 'NOCON';
						$sprm['descrip']    = 'NOTA DE CONTABILIDAD';
						$mSQL = $this->db->insert_string('sprm', $sprm);
						$ban=$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'scst'); $error++; }

						//Aplica la NC a la ND
						$itppro=array();
						$itppro['numppro']    = $mnumnc;
						$itppro['tipoppro']   = 'ND';
						$itppro['cod_prv']    = $proveed;
						$itppro['tipo_doc']   = 'NC';
						$itppro['numero']     = $row['numero'];
						$itppro['fecha']      = $actuali;
						$itppro['monto']      = $reten;
						$itppro['abono']      = $reten;
						$itppro['ppago']      = 0;
						$itppro['reten']      = 0;
						$itppro['cambio']     = 0;
						$itppro['mora']       = 0;
						$itppro['transac']    = $transac;
						$itppro['estampa']    = $estampa;
						$itppro['hora']       = $hora;
						$itppro['usuario']    = $usuario;
						$itppro['preten']     = 0;
						$itppro['creten']     = 0;
						$itppro['breten']     = 0;
						$itppro['reteiva']    = 0;
						$mSQL = $this->db->insert_string('itppro', $itppro);
						$ban=$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'scst'); $error++;}

						//Crea la nota de debito
						$mnsprm  = $this->datasis->fprox_numero('num_nc');
						$ccontrol = $this->datasis->fprox_numero('nsprm');

						$data=array();
						$data['cod_prv']    = 'RETEN';
						$data['nombre']     = 'RETENCIONES POR ENTERAR';
						$data['tipo_doc']   = 'NC';
						$data['numero']     = $mnsprm;
						$data['fecha']      = $actuali;
						$data['monto']      = $reten;
						$data['impuesto']   = 0;
						$data['abonos']     = 0;
						$data['vence']      = $actuali;
						$data['tipo_ref']   = $tipo_doc;
						$data['num_ref']    = $row['numero'];
						$data['observa1']   = 'RETENCION DE I.S.L.R. CAUSADA EN';
						$data['observa2']   = $tipo_doc.$row['numero'].' DE FECHA '.dbdate_to_human($row['fecha']);
						$data['transac']    = $transac;
						$data['estampa']    = $estampa;
						$data['hora']       = $hora;
						$data['usuario']    = $usuario;
						$data['reteiva']    = 0;
						$data['montasa']    = 0;
						$data['monredu']    = 0;
						$data['monadic']    = 0;
						$data['tasa']       = 0;
						$data['reducida']   = 0;
						$data['sobretasa']  = 0;
						$data['exento']     = 0;
						$data['control']    = $ccontrol;
						$data['codigo']     = 'NOCON';
						$data['descrip']    = 'NOTA DE CONTABILIDAD';

						$sql=$this->db->insert_string('sprm', $data);
						$ban=$this->db->simple_query($sql);
						if($ban==false){ memowrite($sql,'gser');}

					}//Fin de la retencion ISLR

					//Carga la CxP
					$sprm=array();
					$causado = $this->datasis->fprox_numero('ncausado');
					$sprm['cod_prv']  = $proveed;
					$sprm['nombre']   = $row['nombre'];
					$sprm['tipo_doc'] = $tipo_doc;
					$sprm['numero']   = $row['numero'];
					$sprm['fecha']    = $actuali;
					$sprm['vence']    = $vence;
					$sprm['monto']    = $row['ctotal'];
					$sprm['impuesto'] = $row['cimpuesto'];
					$sprm['abonos']   = $reteiva+$reten;
					$sprm['observa1'] = 'DEVOLUCION A FACTURA '.$fafecta;
					$sprm['reteiva']  = $reteiva;
					$sprm['causado']  = $causado;
					$sprm['estampa']  = $estampa;
					$sprm['usuario']  = $usuario;
					$sprm['hora']     = $hora;
					$sprm['transac']  = $transac;
					$sprm['montasa']  = $row['cgenera'];
					$sprm['tasa']     = $row['civagen'];
					$sprm['monadic']  = $row['cadicio'];
					$sprm['sobretasa']= $row['civaadi'];
					$sprm['monredu']  = $row['creduci'];
					$sprm['reducida'] = $row['civared'];
					$sprm['exento']   = $row['cexento'];

					$mSQL=$this->db->insert_string('sprm', $sprm);
					$ban =$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'scst'); $error++; }
					//Fin de la carga de la CxP

					$mSQL='UPDATE scst SET actuali=CURDATE(), recep='.$actuali.' WHERE control='.$dbcontrol;
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'scst'); $error++; }

					//Intenta abonar la factura
					//$dbfafecta //numero
					//$numafecta //serie
					//$traffecta //transac

					// Revisa si el monto es mayor o igual
					$saldo = $this->datasis->dameval('SELECT monto-abonos FROM sprm WHERE cod_prv="'.$proveed.'" AND numero='.$dbfafecta);

					$abo = $row['ctotal']-$reteiva-$reten;

					if ($saldo >= $abo){
						$this->db->query('UPDATE sprm SET abonos=abonos+'.$abo.' WHERE cod_prv="'.$proveed.'" AND numero='.$dbfafecta);
						$this->db->query('UPDATE sprm SET abonos=abonos+'.$abo.' WHERE cod_prv="'.$proveed.'" AND tipo_doc="NC" AND numero="'.$row['numero'].'"');

						// Genera itppro
						$mmonto = $this->datasis->dameval('SELECT monto FROM sprm WHERE cod_prv="'.$proveed.'" AND numero='.$dbfafecta);

						$itppro=array();
						$itppro['numppro']   = $row['numero'];
						$itppro['tipoppro']  = $tipo_doc;
						$itppro['cod_prv']   = $proveed;
						$itppro['tipo_doc']  = 'FC';
						$itppro['numero']    = $row['fafecta']; //$row['numero'];
						$itppro['fecha']     = $actuali;
						$itppro['monto']     = $mmonto;
						$itppro['abono']     = $abo;
						$itppro['ppago']     = 0;
						$itppro['reten']     = 0;
						$itppro['cambio']    = 0;
						$itppro['mora']      = 0;

						$itppro['transac']   = $transac;
						$itppro['estampa']   = $estampa;
						$itppro['hora']      = $hora;
						$itppro['usuario']   = $usuario;
						$itppro['preten']    = 0;
						$itppro['creten']    = 0;
						$itppro['breten']    = 0;
						$itppro['reteiva']   = 0;

						$mSQL = $this->db->insert_string('itppro', $itppro);
						$ban  = $this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'scst'); $error++;}

					}
				}

				if($cprecio=='M'){
					$adlog.=", Margen fijo: ${margens}";
				}

				$renglones = $articulos = $faltante = 0;
				$rowval = $this->datasis->damerow("SELECT COUNT(*) AS renglones, SUM(cantidad) AS articulos, SUM(COALESCE(devcant,0)) AS faltante FROM itscst WHERE control=${dbcontrol}");
				if(!empty($rowval)){
					$renglones = $rowval['renglones'];
					$articulos = $rowval['articulos'];
					$faltante  = $rowval['faltante'];
				}

				if($tipo_doc=='NE') 
					$opera  = 'Nota de entrega';
				elseif($tipo_doc=='FC')
					$opera  ='Compra';
				else 
					$opera  ='Devolucion';

				logusu('scst',"${opera} ${tipo_doc} ${numero} ACTUALIZADO, Control: ${control}, C.Precio: ${cprecio}, Transac: ${transac}, F.Recep: ${actuali}, Renglones: ${renglones}, Articulos: ${articulos}, Faltante: ${faltante}${orcompra}${adlog}");
			}else{
				$this->error_string='Compra no existe '.$id;
				return false;
			}
		}else{
			$this->error_string='No se puede actualizar una compra que ya fue actualizada';
			return false;
		}
	}
	
	//******************************************************************
	// Reversar
	function reversar($control=null){
		if(empty($control)){
			$rt=array(
				'status' =>'B',
				'mensaje'=>'Parametros invalidos',
				'pk'     =>null
			);
			echo json_encode($rt);
		}else{
			$rt = $this->_reversar($control);
			$dbcontrol=$this->db->escape($control);
			$id = $this->datasis->dameval("SELECT id FROM scst WHERE control=${dbcontrol}");
			if($rt){
				$rt=array(
					'status' =>'A',
					'mensaje'=>'Compra reversada',
					'pk'     =>array('id'=>intval($id))
				);
				echo json_encode($rt);
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>utf8_encode($this->error_string),
					'pk'     =>array('id'=>intval($id))
				);
				echo json_encode($rt);
			}
		}
	}

	//******************************************************************
	// Reversar Factura
	function _reversar($control){
		// Condiciones para reversar
		// Si no tiene transaccion vino por migracion desde otro sistema
		$dbcontrol = $this->db->escape($control);

		$mSQL  = 'SELECT * FROM scst WHERE control='.$dbcontrol;
		$query = $this->db->query($mSQL);

		if($query->num_rows()==0){
			$this->error_string = 'No se encontro la Compra';
			return false;
		}

		$scst     = $query->row_array();
		$mTRANSAC = $scst['transac'];
		// Si esta actualizada
		$mACTUALI = $scst['actuali'];
		$fecha    = $scst['fecha'];
		$tipo_doc = trim($scst['tipo_doc']);
		$numero   = $scst['numero'];
		$montonet = $scst['montonet'];
		$reteiva  = $scst['reteiva'];
		$fafecta  = $scst['fafecta'];
		$anticipo = $scst['anticipo'];
		$proveed  = $scst['proveed'];
		$mALMA    = $scst['depo'];
		$recep    = $scst['recep'];
		$id_scst  = $scst['id'];
		$moneda   = $scst['moneda'];

		//**************************************
		//    Busca si tiene abonos
		//
		$dbproveed = $this->db->escape($proveed);
		$dbfafecta = $this->db->escape($fafecta);
		$dbmTRANSAC= $this->db->escape($mTRANSAC);
		$dbnumero  = $this->db->escape($numero);
		$dbtipo_doc= $this->db->escape($tipo_doc);
		$dbdepo    = $this->db->escape($mALMA);
		$dbrecep   = $this->db->escape($recep);

		// CONDICIONES QUE DEBEN CUMPLIR PARA PODER REVERSAR
		//Si no tiene transaccion
		if(empty($mTRANSAC)){
			$this->error_string= 'Compra sin nro de transaccion, llame a soporte';
			return false;
		}

		//Si esta abonada
		$abonado = 0;
		if($tipo_doc == 'FC'){
			$mSQL  = "SELECT a.abonos -( b.inicial + b.anticipo + b.reten + b.reteiva) ";
			$mSQL .= "FROM sprm a JOIN scst b ON a.transac=b.transac ";
			$mSQL .= "WHERE a.tipo_doc=${dbtipo_doc} AND a.numero=${dbnumero} AND a.cod_prv=b.proveed AND a.numero=b.numero ";
			$mSQL .= "AND a.transac=${dbmTRANSAC}";
			$abonado = $this->datasis->dameval($mSQL);
		}
		
		if($abonado > 0.1){
			$this->error_string = 'Compra abonada, elimine el pago primero!';
			return false;
		}
		
		// Si no esta cargada
		if($mACTUALI < $fecha){
			$this->error_string= 'Factura no ha sido cargada';
			return false;
		}

		//Chequea que no tenga un inventario fisico posterior
		$mSQL="SELECT COUNT(*) AS cana
			FROM stra   AS a
			JOIN itstra AS b ON a.numero=b.numero
			JOIN itscst AS c ON b.codigo=c.codigo
			WHERE a.envia='INFI' AND a.recibe=${dbdepo}
				AND a.fecha>${dbrecep} AND c.control=${dbcontrol}";
		$chinnfis=intval($this->datasis->dameval($mSQL));
		if($chinnfis>0){
			$this->error_string= 'No se puede reversar la compra por tener un inventario fisico posterior a la fecha de recepcion';
			return false;
		}
		//Fin de el chequeo del inventario fisico a posterior

		//Chequea si tiene vehiculos y estan registrados los seriales
		$SQL="SELECT COUNT(*) AS cana
			FROM itscst AS b
			JOIN sinv   AS c ON b.codigo=c.codigo
			WHERE b.control=${dbcontrol}";
		$cana = $this->datasis->dameval($SQL);
		if($cana>0){
			$SQL="SELECT COUNT(*) AS cana
			FROM sinvehiculo AS a
			JOIN sfac AS b ON a.id_sfac=b.id
			WHERE a.id_scst=${id_scst} AND b.tipo_doc<>'X'";
			$cana = $this->datasis->dameval($SQL);
			if($cana > 0){
				$this->error_string= 'Compra con venta vehicular, no se puede reversar';
				return false;
			}else{
				$mSQL = "DELETE FROM sinvehicular WHERE id_scst=${id_scst}";
				$this->db->simple_query($mSQL);
			}
		}
		//Fin de la validacion vehicular

		// ******* Borra de a CxC *******\\
		$mSQL = "DELETE FROM sprm WHERE transac=${dbmTRANSAC}";
		$this->db->simple_query($mSQL);

		if($tipo_doc == 'NC'){
			$mSQL = "UPDATE sprm SET abonos=abonos-(${montonet}-${reteiva}) WHERE numero=${dbfafecta} AND tipo_doc='FC' AND cod_prv=${dbproveed}";
			$this->db->simple_query($mSQL);
			// Desabona la NC REIVA original
			$afectra = $this->datasis->dameval("SELECT transac FROM sprm WHERE numero=${dbfafecta} AND tipo_doc='FC' AND cod_prv=${dbproveed}");
			$this->db->query("UPDATE sprm SET abonos = abonos-${reteiva} WHERE transac='${afectra}' AND cod_prv='REIVA'");
		}

		$mSQL = "DELETE FROM itppro WHERE transac=${dbmTRANSAC}";
		$this->db->simple_query($mSQL);

		// ANULA LA RETENCION SI TIENE
		if($this->datasis->dameval("SELECT COUNT(*) AS val FROM riva WHERE transac=${dbmTRANSAC}") > 0){
			$mTRANULA = '_'.$this->datasis->fprox_numero('rivanula',7);
			$this->db->simple_query("UPDATE riva SET  transac='${mTRANULA}' WHERE transac=${dbmTRANSAC}");
			$this->db->simple_query("UPDATE scst SET rivanula='${mTRANULA}' WHERE control=${dbcontrol}");
		}

		// Busca las Ordenes
		$mORDENES = array();
		$query = $this->db->query("SELECT orden FROM scstordc WHERE compra=${dbcontrol}");
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$mORDENES[] = $row->orden;
			}
		}

		// DESACTUALIZA INVENTARIO
		$sql = "SELECT a.codigo, IF(a.devcant<=a.cantidad, a.cantidad-a.devcant,a.cantidad) AS cantidad,
			a.cantidad AS orgcana,a.id, a.precio1, a.precio2, a.precio3, a.precio4,a.costo,
			b.fracci,a.nentrega, a.devcant, a.id, a.lote
			FROM itscst AS a
			JOIN sinv AS b ON a.codigo=b.codigo
			WHERE control=${dbcontrol}";
		$query   = $this->db->query($sql);
		foreach($query->result() as $row){
			$itdbcodigo= $this->db->escape($row->codigo);
			$mTIPO = $this->datasis->dameval("SELECT MID(tipo,1,1) AS tipo FROM sinv WHERE codigo=${itdbcodigo}");

			//Chequea que no este in inventario fisico antes de cargar cantidades y no tenga NE
			$nentrega  = $row->nentrega;
			$dbcodigo = $this->db->escape($row->codigo);
			$mSQL="SELECT COUNT(*) AS cana
				FROM stra   AS a
				JOIN itstra AS b ON a.numero=b.numero
				WHERE a.envia='INFI' AND a.recibe=${dbdepo} AND b.codigo=${dbcodigo} AND a.fecha>${dbrecep}";
			$chinnfis=intval($this->datasis->dameval($mSQL));

			if($tipo_doc == 'FC' || $tipo_doc =='NE'){

				if($chinnfis==0 && empty($nentrega)){
					$this->datasis->sinvcarga($row->codigo,  $mALMA, (-1)*$row->cantidad);
				}

				// DEBE ARREGLAR EL PROMEDIO BUSCANDO EN KARDEX
				$mSQL = "SELECT promedio FROM costos WHERE codigo=${itdbcodigo} ORDER BY fecha DESC LIMIT 1";
				$mPROM = $this->datasis->dameval($mSQL);
				if(!empty($mPROM)){
					$mSQL = "UPDATE sinv SET pond=${mPROM} WHERE codigo=${itdbcodigo}";
					$this->db->simple_query($mSQL);
				}

				if(count($mORDENES) > 0){
					$mSALDO = floatval($row->cantidad);
					foreach( $mORDENES as $orden){
						$dbitorden = $this->db->escape($orden);
						if($mSALDO > 0){
							$mSQL   = "SELECT recibido  FROM itordc WHERE numero=${dbitorden} AND codigo=${itdbcodigo}";
							$mTEMPO = floatval($this->datasis->dameval($mSQL));
							if($mTEMPO > 0){
								if($mTEMPO >= $mSALDO){
									$mSQL = "UPDATE itordc SET recibido=recibido-${mSALDO} WHERE numero=${dbitorden} AND codigo=${itdbcodigo}";
									$this->db->simple_query($mSQL);
									$mSQL = "UPDATE sinv SET exord=IF(exord>=0,exord+${mSALDO},${mSALDO}) WHERE codigo=${itdbcodigo}";
									$this->db->simple_query($mSQL);
									$mSALDO = 0;
								}elseif($mTEMPO < $mSALDO){
									$mSQL = "UPDATE itordc SET recibido=recibido-${mTEMPO} WHERE numero=${dbitorden} AND codigo=${itdbcodigo}";
									$this->db->simple_query($mSQL);
									$mSQL = "UPDATE sinv SET exord=IF(exord>=0,exord+${mTEMPO},${mTEMPO}) WHERE codigo=${itdbcodigo}";
									$this->db->simple_query($mSQL);
									$mSALDO -= $mTEMPO;
								}
							}
						}
					}
				}
			}else{
				if($chinnfis==0){
					$this->datasis->sinvcarga($row->codigo, $mALMA, $row->cantidad);
				}
			}

			//Revisa la modalidad de compra por bulto
			$cbulto = $this->datasis->traevalor('SCSTBULTO','Colocal S para que asuma que TODAS las compras son por bulto');
			if($row->fracci<=0) $row->fracci=1;
			if($cbulto=='S' && $row->fracci>1){//1 bulto = cantidad * fracci
				$row->cantidad = round($row->cantidad/$row->fracci,2);
				$row->devcant  = round($row->devcant/$row->fracci ,2);
				$row->costo    = round($row->costo*$row->fracci,4);
				$row->precio1  = round($row->precio1*$row->fracci,2);
				$row->precio2  = round($row->precio2*$row->fracci,2);
				$row->precio3  = round($row->precio3*$row->fracci,2);
				$row->precio4  = round($row->precio4*$row->fracci,2);

				$data = array(
					'cantidad'=> round($row->orgcana/$row->fracci,2),
					'devcant' => $row->devcant,
					'costo'   => $row->costo,
					'precio1' => $row->precio1,
					'precio2' => $row->precio2,
					'precio3' => $row->precio3,
					'precio4' => $row->precio4
				);
				$mSQL = $this->db->update_string('itscst', $data, 'id = '.$this->db->escape($row->id));
				$ban=$this->db->simple_query($mSQL);
				if(!$ban){ memowrite($mSQL,'scst'); }

			}
			//Fin modalidad de bulto

			// Quita los lotes
			$dblote = $this->db->escape($row->lote);
			$mSQL = "SELECT COUNT(*) FROM lotesinv WHERE codigo=".$dbcodigo." AND lote=".$dblote;
			if ( $this->datasis->dameval( $mSQL) == 1 ){
				$mSQL = "UPDATE lotesinv SET existen=existen-".$row->cantidad." WHERE codigo=".$dbcodigo." AND lote=".$dblote;
				$ban=$this->db->query($mSQL);
				if(!$ban){ memowrite($mSQL,'scst'); $error++; }
			}
			$mSQL = "DELETE FROM lotesmov WHERE codigo=".$dbcodigo.
				" AND lote=".$dblote.
				" AND origen='SCST'".
				" AND alma=".$dbdepo.
				" AND transac=".$dbmTRANSAC.
				" AND id_linea=".$row->id;
			$ban=$this->db->query($mSQL);
			if(!$ban){ memowrite($mSQL,'scst'); $error++; }
			// Fin de quita lotes
		}

		$mSQL = "UPDATE scst SET actuali=0, encxp='N' WHERE control=${dbcontrol}";
		$this->db->simple_query($mSQL);

		// Carga Ordenes
		if(count($mORDENES) > 0){
			// SUMA A VER SI ESTA COMPLETA
			foreach ( $mORDENES as $orden ) {
				$dbitorden = $this->db->escape($orden);
				$mSQL = "UPDATE itordc SET recibido=0 WHERE numero=${dbitorden} AND recibido<0 ";
				$this->db->simple_query($mSQL);
				$mSQL = "SELECT COUNT(*) FROM itordc WHERE numero=${dbitorden} AND recibido>0";
				if($this->datasis->dameval($mSQL) == 0){
					$mSQL = "UPDATE ordc SET status='PE' WHERE numero=${dbitorden}";
				}else{
					$mSQL = "UPDATE ordc SET status='BA' WHERE numero=${dbitorden}";
				}
				$this->db->simple_query($mSQL);
			}
		}

		$this->revdolar($dbcontrol);

		if($tipo_doc=='NE') 
			$opera  = 'Nota de entrega';
		elseif($tipo_doc=='FC')
			$opera  ='Compra';
		else 
			$opera  ='Devolucion';

		$this->anulaenvia($control);

		logusu('scst',"${opera} ${tipo_doc} ${numero} REVERSADA, Control: ${control}, Transac: ${mTRANSAC}");
		return true;
	}

	//******************************************************************
	// Reversa a dolares
	function revdolar($dbcontrol){
		return;
		$moneda = $this->datasis->dameval('SELECT moneda FROM scst WHERE control='.$dbcontrol);
		if ( $moneda == 'USD' ){
			$mSQL = "
			UPDATE itscst a JOIN scst b ON a.control = b.control
			SET
				a.costo    = a.costod,
				a.importe  = a.imported,
				a.montoiva = a.montoivad,
				a.ultimo   = a.ultimod,
				a.precio1  = a.preciod1,
				a.precio2  = a.preciod2,
				a.precio3  = a.preciod3,
				a.precio4  = a.preciod4,
				a.costor   = a.costord,
				a.importer = a.importerd
			WHERE a.control = ".$dbcontrol;
			$this->db->query($mSQL);
			
			// Convierte a SCST
			$mSQL = "
			UPDATE scst SET
			montotot   = montototd,
			montoiva   = montoivad,
			montonet   = montonetd,
			montototr  = montototrd,
			montoivar  = montoivard,
			montonetr  = montonetrd,
			anticipo   = anticipod,
			inicial    = iniciald,
			credito    = creditod,
			flete      = fleted,
			reten      = retend,
			ppago      = ppagod,
			apagar     = apagard,
			exento     = exentod,
			tasa       = tasad,
			reteiva    = reteivad,
			montasa    = montasad,
			monredu    = monredud,
			monadic    = monadicd,
			cexento    = cexentod,
			cgenera    = cgenerad,
			civagen    = civagend,
			creduci    = creducid,
			civared    = civaredd,
			cadicio    = cadiciod,
			civaadi    = civaadid,
			cstotal    = cstotald,
			ctotal     = ctotald,
			cimpuesto  = cimpuestod,
			crebamonto = crebamontod,
			rebamonto  = rebamontod 
			WHERE control = ".$dbcontrol;
			$this->db->query($mSQL);
		}
	}


	//******************************************************************
	// Actualizacion de CXC Retenciones SIN TOCAR inventario
	function actualicxp($id){
		$error = 0;
		$pasa  = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM scst WHERE actuali>=fecha AND id= '.$id);
		$pasa  = intval($pasa);
		$adlog = $orcompra = '';

		if($pasa==0){
			$control = '';
			$montonet= 0;
			$row=$this->datasis->damerow('SELECT control,montonet FROM scst WHERE  id='.$id);
			if(!empty($row)){
				$control = trim($row['control']);
				$montonet= floatval($row['montonet']);
			}else{
				$this->error_string='Error en los datos';
				return false;
			}
			$dbcontrol = $this->db->escape($control);
			if($montonet <= 0){
				$this->error_string='Compra incompleta, faltan completar los datos';
				return false;
			}

			//Chequea si tiene vehiculos y estan registrados los seriales
			if($this->db->table_exists('sinvehiculo')){
				$SQL="SELECT COUNT(*) AS cana
					FROM itscst AS b
					JOIN sinv   AS c ON b.codigo=c.codigo
					WHERE c.serial='V' AND b.control=${dbcontrol}";
				$cana = $this->datasis->dameval($SQL);
				if($cana>0){
					$SQL   = "SELECT COUNT(*) AS cana FROM sinvehiculo WHERE id_scst=${id} AND (motor IS NULL OR motor='' OR carroceria IS NULL OR carroceria='')";
					$cana  = intval($this->datasis->dameval($SQL));
					$SQL   = "SELECT COUNT(*) AS cana FROM sinvehiculo WHERE id_scst=${id}";
					$cana2 = intval($this->datasis->dameval($SQL));
					if($cana > 0 || $cana2==0){
						$this->error_string='Debe cargar los seriales de los veh&iacute;culos para poder recibir la compra ';
						return false;
					}
				}
			}
			//Fin de la validacion vehicular

			//Convierte a Bs si esta en $
			$this->conviertedolar($control);
			
			$SQL='
			SELECT 
				tipo_doc, transac, depo, proveed, fecha, vence, nombre, nfiscal, fafecta, 
				reteiva, 
				ppago,
				cexento, 
				cgenera, 
				civagen, 
				creduci, 
				civared, 
				cadicio, 
				civaadi, 
				cstotal, 
				ctotal, 
				cimpuesto, numero, reten,
				rivanula, 
				reduiva, 
				rebamonto, 
				crebamonto, 
				fafecta, feafecta
			FROM scst 
			WHERE control=?';
			$query=$this->db->query($SQL,array($control));

			if($query->num_rows()==1){   // Si esta el registro en scst continua
				$estampa   = date('Y-m-d');
				$hora      = date('H:i:s');
				$usuario   = $this->session->userdata('usuario');
				$row       = $query->row_array();
				$numero    = $row['numero'];
				$depo      = $row['depo'];
				$ppago     = floatval($row['ppago']);
				$reduiva   = floatval($row['reduiva']);
				$rebamonto = floatval($row['crebamonto']);
				$transac   = $row['transac'];
				$dbtransac = $this->db->escape($transac);
				$tipo_doc  = trim($row['tipo_doc']);
				$fafecta   = trim($row['fafecta']);
				$feafecta  = $row['feafecta'];

				//$dbactuali= $this->db->escape($actuali);
				$dbdepo   = $this->db->escape($depo);

				if(in_array($tipo_doc, array('FC','NE'))){
					$transac = $row['transac'];
					$proveed = $row['proveed'];
					$fecha   = str_replace('-','',$row['fecha']);
					$vence   = $row['vence'];
					if(empty($row['reteiva'])){
						$reteiva = 0;
					}else{
						$reteiva = floatval($row['reteiva']);
					}
					if(empty($actuali)) $actuali=date('Ymd');

					$dfaltante=0;

					// ******* Comienzan las CXC  *******************
					//Limpia primero la data
					$mSQL='DELETE FROM sprm WHERE transac='.$this->db->escape($transac);
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'scst'); $error++; }

					//Inicio de la retencion
					$contribu= $this->datasis->traevalor('CONTRIBUYENTE','Tipo de Comtribuyente, NORMAL o ESPECIAL');
					$rif     = $this->datasis->traevalor('RIF','Numero de RIF de la empresa');

					if($tipo_doc=='FC'){
						if($reteiva>0 && $contribu=='ESPECIAL' && strtoupper($rif[0])!='V'){
							//Crea la nota de credito
							$mnumnc = $this->datasis->fprox_numero('num_nc');
							$sprm=array();
							$sprm['cod_prv']    = $proveed;
							$sprm['nombre']     = $row['nombre'];
							$sprm['tipo_doc']   = 'NC';
							$sprm['numero']     = $mnumnc;
							$sprm['fecha']      = $actuali;
							$sprm['monto']      = $reteiva;
							$sprm['impuesto']   = 0;
							$sprm['abonos']     = $reteiva;
							$sprm['vence']      = $actuali;
							$sprm['tipo_ref']   = 'FC';
							$sprm['num_ref']    = $row['numero'];
							$sprm['observa1']   = 'RET/IVA CAUSADA A FC'.$row['numero'];
							$sprm['estampa']    = $estampa;
							$sprm['hora']       = $hora;
							$sprm['transac']    = $transac;
							$sprm['usuario']    = $usuario;
							$sprm['codigo']     = 'NOCON';
							$sprm['descrip']    = 'NOTA DE CONTABILIDAD';
							$mSQL = $this->db->insert_string('sprm', $sprm);
							$ban=$this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'scst'); $error++; }

							//Aplica la NC a la FC
							$itppro=array();
							$itppro['numppro']    = $mnumnc;
							$itppro['tipoppro']   = 'NC';
							$itppro['cod_prv']    = $proveed;
							$itppro['tipo_doc']   = 'FC';
							$itppro['numero']     = $row['numero'];
							$itppro['fecha']      = $actuali;
							$itppro['monto']      = $reteiva;
							$itppro['abono']      = $reteiva;
							$itppro['ppago']      = 0;
							$itppro['reten']      = 0;
							$itppro['cambio']     = 0;
							$itppro['mora']       = 0;
							$itppro['transac']    = $transac;
							$itppro['estampa']    = $estampa;
							$itppro['hora']       = $hora;
							$itppro['usuario']    = $usuario;
							$itppro['preten']     = 0;
							$itppro['creten']     = 0;
							$itppro['breten']     = 0;
							$itppro['reteiva']    = 0;
							$mSQL = $this->db->insert_string('itppro', $itppro);
							$ban=$this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'scst'); $error++;}

							//Crea la nota de debito
							$mnumnd = $this->datasis->fprox_numero('num_nd');
							$sprm=array();
							$sprm['cod_prv']   = 'REIVA';
							$sprm['nombre']    = 'RETENCION DE I.V.A. POR COMPENSAR';
							$sprm['tipo_doc']  = 'ND';
							$sprm['numero']    = $mnumnd;
							$sprm['fecha']     = $actuali;
							$sprm['monto']     = $reteiva;
							$sprm['impuesto']  = 0;
							$sprm['abonos']    = 0;
							$sprm['vence']     = $actuali;
							$sprm['tipo_ref']  = 'FC';
							$sprm['num_ref']   = $row['numero'];
							$sprm['observa1']  = 'RET/IVA DE '.$proveed.' A DOC. FC'.$row['numero'];
							$sprm['estampa']   = $estampa;
							$sprm['hora']      = $hora;
							$sprm['transac']   = $transac;
							$sprm['usuario']   = $usuario;
							$sprm['codigo']    = 'NOCON';
							$sprm['descrip']   = 'NOTA DE CONTABILIDAD';
							$mSQL = $this->db->insert_string('sprm', $sprm);
							$ban=$this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'scst'); $error++;}

							//Chequea si debe devolver la retencion
							$creariva= true;
							$rivagtotal = $row['cstotal']+$row['cimpuesto'];
							$scstret = $this->datasis->traevalor('SCSTNRETIVA','Siempre genera una nueva retencion de iva cuando se reversa la compra o el gasto');
							$ivaplica= $this->datasis->ivaplica($fecha);
							$emision = ($fecha > $actuali) ? $fecha : $actuali;
							if($scstret!='S' && !empty($row['rivanula'])){
								$dbrivanula = $this->db->escape($row['rivanula']);
								$sql = "SELECT tasaredu, tasaadic, tasa, afecta,fecha,nfiscal,numero,
									general, geneimpu, adicional, adicimpu, reducida, reduimpu, reiva,
									stotal, impuesto, gtotal, tipo_doc, emision,clipro,exento,id
								FROM riva
								WHERE transac=${dbrivanula}";
								$rivarow    = $this->datasis->damerow($sql);

								if(!empty($rivarow)){
									$chck  = 0;
									$chck += (str_replace('-','',$rivarow['emision']) == str_replace('-','',$emision));
									$chck += (str_replace('-','',$rivarow['fecha'])   == str_replace('-','',$fecha));

									$chck += (floatval($rivarow['reiva'])     == $reteiva);
									$chck += (floatval($rivarow['exento'])    == floatval($row['cexento']));
									$chck += (floatval($rivarow['tasa'])      == floatval($ivaplica['tasa']));
									$chck += (floatval($rivarow['tasaadic'])  == floatval($ivaplica['sobretasa']));
									$chck += (floatval($rivarow['tasaredu'])  == floatval($ivaplica['redutasa']));
									$chck += (floatval($rivarow['general'])   == floatval($row['cgenera']));
									$chck += (floatval($rivarow['geneimpu'])  == floatval($row['civagen']));
									$chck += (floatval($rivarow['adicional']) == floatval($row['cadicio']));
									$chck += (floatval($rivarow['adicimpu'])  == floatval($row['civaadi']));
									$chck += (floatval($rivarow['reducida'])  == floatval($row['creduci']));
									$chck += (floatval($rivarow['reduimpu'])  == floatval($row['civared']));
									$chck += (floatval($rivarow['stotal'])    == floatval($row['cstotal']));
									$chck += (floatval($rivarow['impuesto'])  == floatval($row['cimpuesto']));
									$chck += (floatval($rivarow['gtotal'])    == $rivagtotal);

									$chck += (trim($rivarow['tipo_doc'])  == $tipo_doc);
									$chck += (trim($rivarow['afecta'])    == trim($row['fafecta']));
									$chck += (trim($rivarow['clipro'])    == trim($proveed));

									if($chck==19){
										$ddata = array(
											'transac' => $transac,
											'numero'  => $row['numero'],
											'nfiscal' => $row['nfiscal']
										);
										$mSQL= $this->db->update_string('riva', $ddata, 'id='.$rivarow['id']);
										$ban = $this->db->simple_query($mSQL);
										if(!$ban){ memowrite($mSQL,'scst'); $error++; }
										$creariva=false;
									}
								}
							}

							//Crea la retencion
							if($creariva){
								$niva    = $this->datasis->fprox_numero('niva');

								$riva['nrocomp']    = $niva;
								$riva['emision']    = $emision;
								$riva['periodo']    = substr($riva['emision'],0,6) ;
								$riva['tipo_doc']   = $tipo_doc;
								$riva['fecha']      = $fecha;
								$riva['numero']     = $row['numero'];
								$riva['nfiscal']    = $row['nfiscal'];
								$riva['afecta']     = $row['fafecta'];
								$riva['clipro']     = $proveed;
								$riva['nombre']     = $row['nombre'];
								$riva['rif']        = $this->datasis->dameval('SELECT rif FROM sprv WHERE proveed='.$this->db->escape($proveed));
								$riva['exento']     = $row['cexento'];
								$riva['tasa']       = $ivaplica['tasa'];
								$riva['tasaadic']   = $ivaplica['sobretasa'];
								$riva['tasaredu']   = $ivaplica['redutasa'];
								$riva['general']    = $row['cgenera'];
								$riva['geneimpu']   = $row['civagen'];
								$riva['adicional']  = $row['cadicio'];
								$riva['adicimpu']   = $row['civaadi'];
								$riva['reducida']   = $row['creduci'];
								$riva['reduimpu']   = $row['civared'];
								$riva['stotal']     = $row['cstotal'];
								$riva['impuesto']   = $row['cimpuesto'];
								$riva['gtotal']     = $rivagtotal;
								$riva['reiva']      = $reteiva;
								$riva['transac']    = $transac;
								$riva['estampa']    = $estampa;
								$riva['hora']       = $hora;
								$riva['usuario']    = $usuario;
								$riva['reduiva']    = $reduiva;
								$riva['rebamonto']  = $rebamonto;
								$mSQL=$this->db->insert_string('riva', $riva);
								$ban =$this->db->simple_query($mSQL);
								if(!$ban){ memowrite($mSQL,'scst'); $error++; }
							}
						}else{
							$reteiva=0;
						}//Fin de la retencion

						//Inicio de la retencion ISLR
						$reten=floatval($row['reten']);
						if($reten>0){
							//Crea la nota de credito
							$mnumnc = $this->datasis->fprox_numero('num_nc');
							$sprm=array();
							$sprm['cod_prv']    = $proveed;
							$sprm['nombre']     = $row['nombre'];
							$sprm['tipo_doc']   = 'NC';
							$sprm['numero']     = $mnumnc;
							$sprm['fecha']      = $actuali;
							$sprm['monto']      = $reten;
							$sprm['impuesto']   = 0;
							$sprm['abonos']     = $reten;
							$sprm['vence']      = $actuali;
							$sprm['tipo_ref']   = $tipo_doc;
							$sprm['num_ref']    = $row['numero'];
							$sprm['observa1']   = 'RETENCION DE I.S.L.R. CAUSADA EN';
							$sprm['observa2']   = $tipo_doc.$row['numero'].' DE FECHA '.dbdate_to_human($row['fecha']);
							$sprm['estampa']    = $estampa;
							$sprm['hora']       = $hora;
							$sprm['transac']    = $transac;
							$sprm['usuario']    = $usuario;
							$sprm['codigo']     = 'NOCON';
							$sprm['descrip']    = 'NOTA DE CONTABILIDAD';
							$mSQL = $this->db->insert_string('sprm', $sprm);
							$ban=$this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'scst'); $error++; }

							//Aplica la NC a la FC
							$itppro=array();
							$itppro['numppro']    = $mnumnc;
							$itppro['tipoppro']   = 'NC';
							$itppro['cod_prv']    = $proveed;
							$itppro['tipo_doc']   = 'FC';
							$itppro['numero']     = $row['numero'];
							$itppro['fecha']      = $actuali;
							$itppro['monto']      = $reten;
							$itppro['abono']      = $reten;
							$itppro['ppago']      = 0;
							$itppro['reten']      = 0;
							$itppro['cambio']     = 0;
							$itppro['mora']       = 0;
							$itppro['transac']    = $transac;
							$itppro['estampa']    = $estampa;
							$itppro['hora']       = $hora;
							$itppro['usuario']    = $usuario;
							$itppro['preten']     = 0;
							$itppro['creten']     = 0;
							$itppro['breten']     = 0;
							$itppro['reteiva']    = 0;
							$mSQL = $this->db->insert_string('itppro', $itppro);
							$ban=$this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'scst'); $error++;}

							//Crea la nota de debito
							$mnsprm   = $this->datasis->fprox_numero('num_nd');
							$ccontrol = $this->datasis->fprox_numero('nsprm');

							$data=array();
							$data['cod_prv']    = 'RETEN';
							$data['nombre']     = 'RETENCIONES POR ENTERAR';
							$data['tipo_doc']   = 'ND';
							$data['numero']     = $mnsprm;
							$data['fecha']      = $actuali;
							$data['monto']      = $reten;
							$data['impuesto']   = 0;
							$data['abonos']     = 0;
							$data['vence']      = $actuali;
							$data['tipo_ref']   = $tipo_doc;
							$data['num_ref']    = $row['numero'];
							$data['observa1']   = 'RETENCION DE I.S.L.R. CAUSADA EN';
							$data['observa2']   = $tipo_doc.$row['numero'].' DE FECHA '.dbdate_to_human($row['fecha']);
							$data['transac']    = $transac;
							$data['estampa']    = $estampa;
							$data['hora']       = $hora;
							$data['usuario']    = $usuario;
							$data['reteiva']    = 0;
							$data['montasa']    = 0;
							$data['monredu']    = 0;
							$data['monadic']    = 0;
							$data['tasa']       = 0;
							$data['reducida']   = 0;
							$data['sobretasa']  = 0;
							$data['exento']     = 0;
							$data['control']    = $ccontrol;
							$data['codigo']     = 'NOCON';
							$data['descrip']    = 'NOTA DE CONTABILIDAD';

							$sql=$this->db->insert_string('sprm', $data);
							$ban=$this->db->simple_query($sql);
							if($ban==false){ memowrite($sql,'gser');}

						}//Fin de la retencion ISLR

						//Carga la CxP
						$sprm=array();
						$causado = $this->datasis->fprox_numero('ncausado');
						$sprm['cod_prv']  = $proveed;
						$sprm['nombre']   = $row['nombre'];
						$sprm['tipo_doc'] = $tipo_doc;
						$sprm['numero']   = $row['numero'];
						$sprm['fecha']    = $actuali;
						$sprm['vence']    = $vence;
						$sprm['monto']    = $row['ctotal'];
						$sprm['impuesto'] = $row['cimpuesto'];
						$sprm['abonos']   = $reteiva+$reten;
						$sprm['observa1'] = 'FACTURA DE COMPRA';
						$sprm['reteiva']  = $reteiva;
						$sprm['causado']  = $causado;
						$sprm['estampa']  = $estampa;
						$sprm['usuario']  = $usuario;
						$sprm['hora']     = $hora;
						$sprm['transac']  = $transac;
						$sprm['montasa']  = $row['cgenera'];
						$sprm['tasa']     = $row['civagen'];
						$sprm['monadic']  = $row['cadicio'];
						$sprm['sobretasa']= $row['civaadi'];
						$sprm['monredu']  = $row['creduci'];
						$sprm['reducida'] = $row['civared'];
						$sprm['exento']   = $row['cexento'];
						$sprm['reduiva']  = $reduiva;
						$sprm['rebamonto']= $rebamonto;
						if($tipo_doc=='FC' && $row['ctotal']>$montonet){
							$sprm['ppago'] = $row['ctotal']-$montonet;
						}else{
							$sprm['ppago'] = 0;
						}
						if($dfaltante>0){
							$sprm['noabonable']=$dfaltante;
						}
						$mSQL=$this->db->insert_string('sprm', $sprm);
						$ban =$this->db->simple_query($mSQL);
						if(!$ban){ memowrite($mSQL,'scst'); $error++; }
						//Fin de la carga de la CxP
					}

					$mSQL='UPDATE scst SET encxp="S" WHERE control='.$dbcontrol;
					$ban=$this->db->simple_query($mSQL);
					if(!$ban){ memowrite($mSQL,'scst'); $error++; }
				}
				$renglones = $articulos = $faltante = 0;

				if($tipo_doc=='NE') 
					$opera  = 'Nota de entrega';
				elseif($tipo_doc=='FC')
					$opera  ='Compra';
				else 
					$opera  ='Devolucion';

				logusu('scst',"${opera} ${tipo_doc} ${numero} ACTUALIZADO, Control: ${control}, Transac: ${transac}, Renglones: ${renglones}, ${adlog}");
				echo 'Compra actualizada en CxP';
			}else{
				$this->error_string='Compra no existe '.$id;
				echo 'Compra no existe ';
				return false;
			}
		}else{
			$this->error_string='No se puede actualizar una compra que ya fue actualizada';
			echo 'No se puede actualizar una compra que ya fue actualizada';
			return false;
		}
	}

	//******************************************************************
	// Reversa una factura actualizada solo CxP
	function revercxp($id=0){
		// Condiciones para reversar
		// Si no tiene transaccion vino por migracion desde otro sistema
		$control  = $this->datasis->dameval('SELECT control FROM scst WHERE  id= '.$id);

		$dbcontrol = $this->db->escape($control);

		$mSQL = 'SELECT * FROM scst WHERE control='.$dbcontrol;
		$query=$this->db->query($mSQL);

		if($query->num_rows()==0){
			$this->error_string = 'Compra no encontrada';
			echo 'Compra no encontrada';
			return false;
		}

		$scst     = $query->row_array();
		$mTRANSAC = $scst['transac'];
		// Si esta actualizada
		$mACTUALI = $scst['actuali'];
		$fecha    = $scst['fecha'];
		$tipo_doc = trim($scst['tipo_doc']);
		$numero   = $scst['numero'];
		$montonet = $scst['montonet'];
		$reteiva  = $scst['reteiva'];
		$fafecta  = $scst['fafecta'];
		$anticipo = $scst['anticipo'];
		$proveed  = $scst['proveed'];
		$mALMA    = $scst['depo'];
		$recep    = $scst['recep'];
		$id_scst  = $scst['id'];
		$encxp    = $scst['encxp'];

		
		// Busca si tiene abonos
		$dbproveed = $this->db->escape($proveed);
		$dbfafecta = $this->db->escape($fafecta);
		$dbmTRANSAC= $this->db->escape($mTRANSAC);
		$dbnumero  = $this->db->escape($numero);
		$dbtipo_doc= $this->db->escape($tipo_doc);
		$dbdepo    = $this->db->escape($mALMA);
		$dbrecep   = $this->db->escape($recep);

		// CONDICIONES QUE DEBEN CUMPLIR PARA PODER REVERSAR
		//Si no tiene transaccion
		if(empty($mTRANSAC)){
			$this->error_string= 'Compra sin nro de transaccion, llame a soporte';
			echo 'Compra sin nro de transaccion, llame a soporte';
			return false;
		}

		//Si esta abonada
		$abonado = 0;
		if($tipo_doc == 'FC'){
			$mSQL  = "SELECT a.abonos -( b.inicial + b.anticipo + b.reten + b.reteiva) ";
			$mSQL .= "FROM sprm a JOIN scst b ON a.transac=b.transac ";
			$mSQL .= "WHERE a.tipo_doc=${dbtipo_doc} AND a.numero=${dbnumero} AND a.cod_prv=b.proveed AND a.numero=b.numero ";
			$mSQL .= "AND a.transac=${dbmTRANSAC}";
			$abonado = $this->datasis->dameval($mSQL);
		}
		if($abonado > 0.1){
			$this->error_string = 'Compra abonada, elimine el pago primero!';
			echo 'Compra abonada, elimine el pago primero!';
			return false;
		}
		// Si no esta cargada
		if($mACTUALI < $fecha){
			if ( $encxp == 'N'){
				$this->error_string= 'Factura no ha sido cargada';
				echo 'Factura no ha sido cargada';
				return false;
			}
		} else {
			$this->error_string= 'Factura ya cargada completamente';
			echo 'Factura ya cargada completamente, reversela por REVERSAR';
			return false;
		}

		// ******* Borra de a CxC *******\\
		$mSQL = "DELETE FROM sprm WHERE transac=${dbmTRANSAC}";
		$this->db->simple_query($mSQL);

		$mSQL = "DELETE FROM itppro WHERE transac=${dbmTRANSAC}";
		$this->db->simple_query($mSQL);

		// ANULA LA RETENCION SI TIENE
		if($this->datasis->dameval("SELECT COUNT(*) AS val FROM riva WHERE transac=${dbmTRANSAC}") > 0){
			$mTRANULA = '_'.$this->datasis->fprox_numero('rivanula',7);
			$this->db->simple_query("UPDATE riva SET  transac='${mTRANULA}' WHERE transac=${dbmTRANSAC}");
			$this->db->simple_query("UPDATE scst SET rivanula='${mTRANULA}' WHERE control=${dbcontrol}");
		}

		$mSQL = "UPDATE scst SET actuali=0, encxp='N' WHERE control=${dbcontrol}";
		$this->db->simple_query($mSQL);

		$this->revdolar($dbcontrol);

		if($tipo_doc=='NE') 
			$opera  = 'Nota de entrega';
		elseif($tipo_doc=='FC')
			$opera  ='Compra';
		else 
			$opera  ='Devolucion';

		logusu('scst',"${opera} ${tipo_doc} ${numero} REVERSADA, Control: ${control}, Transac: ${mTRANSAC}");
		echo 'Cuenta por pagar y retenciones reversadas';
		return true;
	}

	//******************************************************************
	// Convierte factura en dolares a Bs para actualizar
	function conviertedolar($control){
		return;
		$dbcontrol = $this->db->escape($control);
		$hay = $this->datasis->dameval('SELECT count(*) FROM scst WHERE moneda="USD" AND control='.$dbcontrol);
		$moneda = $this->datasis->dameval('SELECT moneda FROM scst WHERE control='.$dbcontrol);

		if ( $moneda == 'VES'){
		
		} else {
			$encxp = $this->datasis->dameval('SELECT encxp FROM scst WHERE control='.$dbcontrol);
			if ( $encxp == 'S' ){
				// Conversion ya aplicada
				return;
			}

			// Conviete ITSCST
			$mSQL = "			
			UPDATE itscst a JOIN scst b ON a.control = b.control
			SET
				a.costo    = ROUND(a.costod   * b.cdolar,2),
				a.importe  = ROUND(a.imported * b.cdolar,2),
				a.montoiva = ROUND(a.montoivad* b.cdolar,2),
				a.ultimo   = ROUND(a.ultimod  * b.cdolar,2),
				a.precio1  = ROUND(a.preciod1 * b.cdolar,2),
				a.precio2  = ROUND(a.preciod2 * b.cdolar,2),
				a.precio3  = ROUND(a.preciod3 * b.cdolar,2),
				a.precio4  = ROUND(a.preciod4 * b.cdolar,2),
				a.costor   = ROUND(a.costord  * b.cdolar,2),
				a.importer = ROUND(a.importerd* b.cdolar,2)
			WHERE a.control = ".$dbcontrol;
			$this->db->query($mSQL);
			// Convierte a SCST
			$mSQL = "
			UPDATE scst SET
			montotot   = ROUND(montototd  *cdolar,2),
			montoiva   = ROUND(montoivad  *cdolar,2),
			montonet   = ROUND(montonetd  *cdolar,2),
			montototr  = ROUND(montototrd *cdolar,2),
			montoivar  = ROUND(montoivard *cdolar,2),
			montonetr  = ROUND(montonetrd *cdolar,2),
			anticipo   = ROUND(anticipod  *cdolar,2),
			inicial    = ROUND(iniciald   *cdolar,2),
			credito    = ROUND(creditod   *cdolar,2),
			flete      = ROUND(fleted     *cdolar,2),
			reten      = ROUND(retend     *cdolar,2),
			ppago      = ROUND(ppagod     *cdolar,2),
			apagar     = ROUND(apagard    *cdolar,2),
			exento     = ROUND(exentod    *cdolar,2),
			tasa       = ROUND(tasad      *cdolar,2),
			reteiva    = ROUND(reteivad   *cdolar,2),
			montasa    = ROUND(montasad   *cdolar,2),
			monredu    = ROUND(monredud   *cdolar,2),
			monadic    = ROUND(monadicd   *cdolar,2),
			cexento    = ROUND(cexentod   *cdolar,2),
			cgenera    = ROUND(cgenerad   *cdolar,2),
			civagen    = ROUND(civagend   *cdolar,2),
			creduci    = ROUND(creducid   *cdolar,2),
			civared    = ROUND(civaredd   *cdolar,2),
			cadicio    = ROUND(cadiciod   *cdolar,2),
			civaadi    = ROUND(civaadid   *cdolar,2),
			cstotal    = ROUND(cstotald   *cdolar,2),
			ctotal     = ROUND(ctotald    *cdolar,2),
			cimpuesto  = ROUND(cimpuestod *cdolar,2),
			crebamonto = ROUND(crebamontod*cdolar,2),
			rebamonto  = ROUND(rebamontod *cdolar,2)
			WHERE control = ".$dbcontrol;
			$this->db->query($mSQL);

			// Totaliza los items para redondear
			$mSQL = "
			SELECT sum(importe) importe, sum(montoiva) iva, sum(importe+montoiva) total, sum(importe*(montoiva=0)) exento
			FROM itscst 
			WHERE numero=".$dbcontrol;
			//$ret = $this->datasis->damereg($mSQL);
			
		}
	}


	//******************************************************************
	// Crea Seriales
	function creadseri($cod_prov,$factura){
		$cod_prove=$this->db->escape($cod_prov);
		$facturae =$this->db->escape($factura);
		$control=$this->datasis->fprox_numero('ntemp');
		$control=substr($control,1,7).'_';
		$controle=$this->db->escape($control);

		$query="
		INSERT INTO itscst (`numero`,`proveed`,`codigo`,`descrip`,`cantidad`,`control`,`iva`,`costo`,`importe`)
		SELECT refe2,clipro,b.codigo,b.descrip,SUM(b.cant) cant,$controle,c.iva,c.ultimo,SUM(b.cant)*c.ultimo
		FROM recep a
		JOIN seri b ON a.recep=b.recep
		JOIN sinv c ON b.codigo=c.codigo
		WHERE origen='scst' AND a.refe2=${facturae} AND clipro=${cod_prove}
		GROUP BY b.codigo";

		$this->db->query($query);

		$query="
		INSERT INTO scst (`numero`,`proveed`,`control`,`serie`)
		VALUES (${facturae},${cod_prove},${controle},${facturae})";
		$this->db->query($query);
		redirect("compras/scst/dataedit/modify/$control");
	}

	function _pre_delete($do){
		$recep  =strtotime($do->get('recep'));
		$fecha  =strtotime($do->get('fecha'));
		$actuali=strtotime($do->get('actuali'));

		if ($actuali >= $fecha){
			$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede eliminar una factura cargada, debe reversarla primero';
			return false;
		}
		return true;
	}

	//******************************************************************
	//
	function _pre_insert($do,$act='I'){
		if($act=='I'){
			$do->set('alibre', 'N');
		}

		$do->set('montotot',$do->get('montototr'));
		$do->set('montoiva',$do->get('montoivar'));
		$do->set('montonet',$do->get('montonetr'));

		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$reduiva = floatval($do->get('reduiva'));
		}else{
			$reduiva = 0;
		}

		$control  = $do->get('control');
		$transac  = trim($do->get('transac'));
		$tipo_doc = $do->get('tipo_doc');
		$tolera   = $this->tolera; //Tolerancia entre los items y el encabezado
		$moneda   = $do->get('moneda');
		$cdolar   = $do->get('cdolar');
		
		$do->rm_get('aplrete');

		if($tipo_doc=='FC' || $tipo_doc=='NE'){
			$do->set('fafecta','');
		}

		if(substr($control,7,1)=='_') $control = $this->datasis->fprox_numero('nscst');
		if(empty($control)) $control = $this->datasis->fprox_numero('nscst');
		if(empty($transac)){
			$transac = $this->datasis->fprox_numero('ntransa');
			$do->set('transac',$transac);
		}

		$ppago   = floatval($do->get('ppago'));
		$do->get('ppago',$ppago);
		$serie   = $do->get('serie');
		$fecha   = $do->get('fecha');
		$numero  = substr($serie,-8);
		$usuario = $do->get('usuario');
		$proveed = $do->get('proveed');
		$depo    = $do->get('depo');
		$feafecta= $do->get('feafecta');
		$estampa = date('Ymd');
		$hora    = date('H:i:s');
		$alicuota=$this->datasis->ivaplica($fecha);
		if($tipo_doc=='NC'){
			$alicuota=$this->datasis->ivaplica($feafecta);
		}

		$sprvnombre = trim($this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed='.$this->db->escape($proveed)));
		if(!empty($sprvnombre)){
			$do->set('nombre',$sprvnombre);
		}else{
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Proveedor inexistente';
			return false;
		}

		//Saca la relacion con ordc
		if($tipo_doc=='FC'){
			$ordc_real=0;
			$ordc_cana=$do->count_rel('scstordc');
			for($i=0;$i<$ordc_cana;$i++){
				$numeroordc = $do->get_rel('scstordc','orden',$i);
				if(!empty($numeroordc)) $ordc_real++;
			}
			if($ordc_real<=0){
				$do->unset_rel('scstordc');
			}
		}else{
			$do->unset_rel('scstordc');
		}
		//Fin de la relacion ordc

		//Totaliza la retenciones (exepto la de iva)
		$retemonto=$rete_cana_vacio=$retebase=0;
		$rete_real=0;
		$rete_cana=$do->count_rel('gereten');
		for($i=0;$i<$rete_cana;$i++){
			$codigorete = $do->get_rel('gereten','codigorete',$i);
			if(!empty($codigorete)){
				$importe = $do->get_rel('gereten','base'  ,$i);
				if(!is_numeric($importe)) $importe=0;
				$monto   = $do->get_rel('gereten','monto' ,$i);
				$porcen  = $do->get_rel('gereten','porcen',$i);

				$do->set_rel('gereten','numero' ,$serie  ,$i);
				$do->set_rel('gereten','origen' ,'SCST'  ,$i);
				$do->set_rel('gereten','transac',$transac,$i);
				$do->set_rel('gereten','tercero','N'     ,$i);
				$do->set_rel('gereten','proveed',$proveed,$i);

				$retemonto += $monto;
				$retebase  += $importe;
				$rete_real++;
			}else{
				$mSQL='';
				$do->rel_rm('gereten',$i);
			}
		}
		if($rete_real<=0){
			if($act=='U'){
				$id  =$do->get('id');
				$dbid=intval($id);
				$mSQL="DELETE FROM gereten WHERE origen='SCST' AND idd=${dbid}";
				$this->db->simple_query($mSQL);

			}
			$do->unset_rel('gereten');
		}
		$do->set('reten',$retemonto);
		$do->set('flete',$retebase);
		//Fin de las retenciones exepto iva

		$cbulto           = $this->datasis->traevalor('SCSTBULTO');
		$tart             = false;
		$iva=$stotal      = $tpeso=$soloitems=$nescuen=0;
		$cgenera=$civagen = $creduci=$civared=$cadicio=$civaadi=$cexento=0;
		$cana             = $do->count_rel('itscst');
		for($i=0;$i<$cana;$i++){
			$itcodigo  = $do->get_rel('itscst','codigo'  ,$i);
			$itcana    = floatval($do->get_rel('itscst','cantidad',$i));
			$itiva     = floatval($do->get_rel('itscst','iva'     ,$i));
			$itpvp1    = floatval($do->get_rel('itscst','marcado' ,$i));
			$itprecio  = floatval($do->get_rel('itscst','costor'  ,$i));
			$itimporte = floatval($do->get_rel('itscst','importer',$i));

			$itaplica  = $do->get_rel('itscst','aplica' ,$i);
			$itapldesc = $do->get_rel('itscst','apldesc',$i);

			$iiva      = $itimporte*($itiva/100);

			$mSQL='
				SELECT ultimo,existen,pond,standard,formcal,
					   margen1,margen2,margen3,margen4,
					   precio1,precio2,precio3,precio4,iva,peso,tipo,fracci 
				FROM sinv 
				WHERE codigo='.$this->db->escape($itcodigo);
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$row = $query->row();
				if(($itcana+$row->existen) <> 0){
					$costo_pond=(($row->pond*$row->existen)+($itcana*$itprecio))/($itcana+$row->existen);
				}else{
					$costo_pond=$itprecio;
				}
				$costo_ulti=$itprecio;
				$costo=$this->_costos($row->formcal,$costo_pond,$costo_ulti,$row->standard);

				$do->set_rel('itscst','existen',$row->existen,$i);

				$posicion = $do->get_rel('itscst','posicion',$i);
				if(empty($posicion)){
					$do->set_rel('itscst','posicion',$i+1,$i);
				}

				$do->set_rel('itscst','tipo',$row->tipo,$i);
				if($row->tipo[0]=='S'){
					$itpeso=0;
					if($itapldesc=='N'){
						$nescuen+=$itimporte;
					}
				}else{
					if($cbulto=='S'){
						if(empty($row->fracci)) $row->fracci=1;
						$itpeso=floatval($row->peso)*$itcana*$row->fracci;
					}else{
						$itpeso=floatval($row->peso)*$itcana;
					}

					$do->set_rel('itscst','apldesc','S',$i);
					$tart=true;
					$soloitems+=$itimporte;
				}

				$tpeso+=$itpeso;
				$do->set_rel('itscst','peso'   ,$itpeso,$i);
			}else{
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Producto no encontrado ('.$itcodigo.')';
				return false;
			}

			if($itpvp1 > 0){
				if($itprecio >= $itpvp1){
					$s_itprecio = nformat($itprecio,2);
					$s_itpvp1   = nformat($itpvp1  ,2);

					$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']="El producto ${itcodigo} tiene un precio por debajo de su costo, debe ajustarlo (Costo: ${s_itprecio}, PVP: ${s_itpvp1}).";
					return false;
				}
			}

			$io = 1;
			for($o=$io;$o<5;$o++){
				$obj = 'margen'.$o;
				$pob = 'precio'.$o;

				$cmargen=$row->$obj;
				if($cmargen>=100){
					//Si el margen esta malo intenta calcularlo respetando el precio
					if($row->$pob>0){
						$cmargen=100-($itprecio*(100+$row->iva)/$row->$pob);

						if($cmargen<100){
							//El producto tiene arreglo
							$mSQL="UPDATE sinv SET
								${obj}=ROUND(100-((IF(formcal='U',ultimo,IF(formcal='P',pond,GREATEST(pond,ultimo)))*(100+iva))/${pob}),2)
								WHERE codigo=".$this->db->escape($itcodigo);
							$this->db->simple_query($mSQL);
						}
					}

					//Si no puede hacer nada manda error.
					if($cmargen>=100){
						$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']="El producto ${itcodigo} presenta problema con los márgenes, por favor cambielos por el módulo de maestro de inventario.";
						return false;
					}
				}

				$pp = (($costo*100)/(100-$cmargen))*(1+($itiva/100));
				if($o==1){
					$itpvp1 = $pp;
				}elseif($o==4 && $pp>=$itpvp1){
					$pp= $itpvp1*0.99;
				}elseif($pp >= $itpvp1){
					$pp = $itpvp1;
				}

				$do->set_rel('itscst','precio'.$o ,$pp,$i);
				$do->set_rel('itscst','rmargen' ,'S',$i);
			}

			//$itimporte = $do->get_rel('itscst','importer' ,$i);
			$do->set_rel('itscst','montoiva',$iiva     ,$i);
			$do->set_rel('itscst','ultimo'  ,$row->ultimo,$i);
			$do->set_rel('itscst','fecha'   ,$fecha    ,$i);
			$do->set_rel('itscst','numero'  ,$numero   ,$i);
			$do->set_rel('itscst','proveed' ,$proveed  ,$i);
			$do->set_rel('itscst','depo'    ,$depo     ,$i);
			$do->set_rel('itscst','control' ,$control  ,$i);
			$do->set_rel('itscst','transac' ,$transac  ,$i);
			$do->set_rel('itscst','usuario' ,$usuario  ,$i);
			$do->set_rel('itscst','hora'    ,$hora     ,$i);
			$do->set_rel('itscst','estampa' ,$estampa  ,$i);

			$do->set_rel('itscst','importe',$itimporte,$i);
			$do->set_rel('itscst','costo'  ,$itprecio ,$i);

			if($itiva-$alicuota['tasa']==0){
				$cgenera += $itimporte;
				$civagen += $iiva;
			}elseif($itiva-$alicuota['redutasa']==0){
				$creduci += $itimporte;
				$civared += $iiva;
			}elseif($itiva-$alicuota['sobretasa']==0){
				$cadicio += $itimporte;
				$civaadi += $iiva;
			}elseif($itiva==0){
				$cexento += $itimporte;
			}else{
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Alicuotas no reconocida '.$itiva;
				return false;
			}

			$iva    += $iiva;
			$stotal += $itimporte;
		}
		if($cgenera==0 && $reduiva>0){
			$do->set('reduiva',0);
			$reduiva = 0;
		}

		$rebamonto = round($cgenera*$reduiva/100,2);
		$do->set('rebamonto', $rebamonto);

		if(!$tart){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Debe tener al menos un producto que no sea servicio';
			return false;
		}

		$gtotal=$stotal+$iva-$rebamonto;
		$do->set('numero'   , $numero);
		$do->set('control'  , $control);
		$do->set('estampa'  , $estampa);
		$do->set('hora'     , $hora);
		$do->set('peso'     , $tpeso);

		//$montonet = $do->get('montonet');
		$montotot = $do->get('montotot');
		$montoiva = $do->get('montoiva');
		$cm=false;
		if(abs($montotot-$stotal)<=$tolera){
			$cm     = true;
			$stotal = $montotot;
		}
		if(abs($montoiva-$iva)<=$tolera){
			$cm  = true;
			$iva = $montoiva;
		}
		if($cm){
			$gtotal = $stotal+$iva-$rebamonto;
		}

		if($retebase>$stotal){
			$do->error_message_ar['pre_ins'] = $do->error_message_ar['pre_upd'] = 'El monto base de la retencion es no puede ser mayor que la base de la factura';
			return false;
		}

		//Costeo precio con el descuento
		$aplicado = 0;
		$stotalr  = $stotal-$ppago;
		if($stotalr-$stotal!=0){
			$ivar = 0;
			$cana = $do->count_rel('itscst');
			for($i=0;$i<$cana;$i++){
				$itapldesc = $do->get_rel('itscst','apldesc',$i);

				$itprecio  = floatval($do->get_rel('itscst','costor'  ,$i));
				$itimporte = floatval($do->get_rel('itscst','importer',$i));
				$itcana    = floatval($do->get_rel('itscst','cantidad',$i));
				$itiva     = floatval($do->get_rel('itscst','iva'     ,$i));
				$pparti    = ($itapldesc=='N')?0:$itimporte/($stotal-$nescuen);

				$nitimporte= $itimporte-$ppago*$pparti;
				$nitprecio = $nitimporte/$itcana;

				$aplicado += $nitimporte;

				$iiva      = $nitimporte*($itiva/100);

				$do->set_rel('itscst','importe',$nitimporte,$i);
				$do->set_rel('itscst','costo'  ,$nitprecio ,$i);
				$ivar += $iiva;
			}

			$do->set('montotot' , round($stotalr      ,2));
			$do->set('montoiva' , round($ivar         ,2));
			$do->set('montonet' , round($stotalr+$ivar,2));

		}else{
			$do->set('montotot' , round($stotal ,2));
			$do->set('montonet' , round($gtotal ,2));
			$do->set('montoiva' , round($iva    ,2));
		}
		//Fin del costeo con el descuento

		//Calcula las adiciones
		$adicionesp=$adiciones=0;
		$cana=$do->count_rel('itscst');
		for($i=0;$i<$cana;$i++){
			$ittipo    = $do->get_rel('itscst','tipo'   ,$i);
			if($ittipo[0]!='S'){ continue; }
			$itaplica  = $do->get_rel('itscst','aplica' ,$i);
			$itimporte = floatval($do->get_rel('itscst','importe',$i));

			if($itaplica=='P'){
				$adicionesp+=$itimporte;
			}elseif($itaplica=='M'){
				$adiciones+=$itimporte;
			}
		}
		//Fin del calculo de las adiciones

		//Costeo con adiciones
		if($adiciones>0 || $adicionesp>0){
			$cana=$do->count_rel('itscst');
			for($i=0;$i<$cana;$i++){
				$ittipo    = $do->get_rel('itscst','tipo',$i);
				$itaplica  = $do->get_rel('itscst','aplica' ,$i);
				if($ittipo[0] == 'S'){
					if($itaplica!='N'){
						$do->set_rel('itscst','importe',0 ,$i);
						$do->set_rel('itscst','costo'  ,0 ,$i);
					}
				}else{
					$itprecio  = floatval($do->get_rel('itscst','costor'  ,$i));
					$itimporter= floatval($do->get_rel('itscst','importer',$i));
					$itimporte = floatval($do->get_rel('itscst','importe' ,$i));
					$itcana    = floatval($do->get_rel('itscst','cantidad',$i));
					$itpeso    = floatval($do->get_rel('itscst','peso'    ,$i));
					$pparti    = ($soloitems!=0)? $itimporter/$soloitems : 0;
					$ppartip   = ($tpeso!=0)? $itpeso/$tpeso : 0;

					$nitimporte= $itimporte+($adiciones*$pparti)+($adicionesp*$ppartip);
					$nitprecio = $nitimporte/$itcana;

					$do->set_rel('itscst','importe',$nitimporte,$i);
					$do->set_rel('itscst','costo'  ,$nitprecio ,$i);
				}
			}
		}
		//Fin costeo con adiciones

		$do->set('cgenera'   , round($cgenera,2));
		$do->set('civagen'   , round($civagen,2));
		$do->set('creduci'   , round($creduci,2));
		$do->set('civared'   , round($civared,2));
		$do->set('cadicio'   , round($cadicio,2));
		$do->set('civaadi'   , round($civaadi,2));
		$do->set('cexento'   , round($cexento,2));
		$do->set('ctotal'    , round($gtotal ,2));
		$do->set('cstotal'   , round($stotal ,2));
		$do->set('cimpuesto' , round($iva    ,2));
		$do->set('montasa'   , round($cgenera,2));
		$do->set('monredu'   , round($creduci,2));
		$do->set('monadic'   , round($cadicio,2));
		$do->set('tasa'      , round($civagen,2));
		$do->set('reducida'  , round($civared,2));
		$do->set('sobretasa' , round($civaadi,2));
		$do->set('crebamonto', $rebamonto);

		//Para la retencion de iva si aplica
		$reteiva = 0;
		$contribu= trim($this->datasis->traevalor('CONTRIBUYENTE'));
		$rif     = trim($this->datasis->traevalor('RIF'));
		if($contribu=='ESPECIAL' && strtoupper($rif[0])!='V'){
			$por_rete=$this->datasis->dameval('SELECT reteiva FROM sprv WHERE proveed='.$this->db->escape($proveed));
			if(is_null($por_rete)){
				$por_rete=75;
			}else{
				$por_rete=floatval($por_rete);
			}


			if($por_rete!==100.00 && $por_rete!==0.00){
				$por_rete=0.75;
			}else{
				$por_rete=$por_rete/100;
			}

			if($tipo_doc=='FC'){
				if($gtotal>2140){
					$reteiva = round(($iva-$rebamonto)*$por_rete,2);
					$do->set('reteiva', $reteiva);
				}
			}
		}else{
			$do->set('reteiva', 0);
		}

		if($reteiva > ($iva-$rebamonto)){
			$do->error_message_ar['pre_ins'] = $do->error_message_ar['pre_upd'] = 'El monto la retencion de iva es mayor al total del impuesto';
			return false;
		}

		if($tipo_doc=='NC' && ($iva-$rebamonto)!=0){
			$reteiva = floatval($do->get('reteiva'));
			$porret  = round($reteiva*100/($iva-$rebamonto));
			if($porret!=75 && $porret!=100 && $porret!=0){
				$do->error_message_ar['pre_ins'] = $do->error_message_ar['pre_upd'] = 'Se eta reteniendo un porcentaje invalido '.$porret;
				return false;
			}
		}
		//fin de la retencion

		if(empty($do->get('anticipo'))) $do->set('anticipo', 0);
		if(empty($do->get('credito')))  $do->set('credito',  0);
		if(empty($do->get('inicial')))  $do->set('inicial',  0);
		if(empty($do->get('apagar')))   $do->set('apagar',   0);
		if(empty($do->get('exento')))   $do->set('exento',   0);

		if(empty($do->get('anticipod'))) $do->set('anticipod', 0);
		if(empty($do->get('creditod')))  $do->set('creditod',  0);
		if(empty($do->get('iniciald')))  $do->set('iniciald',  0);
		if(empty($do->get('apagard')))   $do->set('apagard',   0);
		if(empty($do->get('ppago')))     $do->set('ppago',    0);
		if(empty($do->get('exentod')))   $do->set('exentod',   0);
		if(empty($do->get('retend')))    $do->set('retend',    0);

		$do->set('apagar',  round($gtotal-$retemonto-$reteiva-$rebamonto,2));

		// Dolarizacion
		if ($moneda == 'VES'){
			// SCST
			$do->set('montototd',   round($do->get('montotot')  /$cdolar,4));
			$do->set('montoivad',   round($do->get('montoiva')  /$cdolar,4));
			$do->set('montonetd',   round($do->get('montonet')  /$cdolar,4));
			$do->set('montototrd',  round($do->get('montototr') /$cdolar,4));
			$do->set('montoivard',  round($do->get('montoivar') /$cdolar,4));
			$do->set('montonetrd',  round($do->get('montonetr') /$cdolar,4));
			$do->set('anticipod',   round($do->get('anticipo')  /$cdolar,4));
			$do->set('iniciald',    round($do->get('inicial')   /$cdolar,4));
			$do->set('creditod',    round($do->get('credito')   /$cdolar,4));
			$do->set('fleted',      round($do->get('flete')     /$cdolar,4));
			$do->set('retend',      round($do->get('reten')     /$cdolar,4));
			$do->set('ppagod',      round($do->get('ppago')     /$cdolar,4));
			$do->set('apagard',     round($do->get('apagar')    /$cdolar,4));
			$do->set('exentod',     round($do->get('exento')    /$cdolar,4));
			$do->set('tasad',       round($do->get('tasa')      /$cdolar,4));
			$do->set('reteivad',    round($do->get('reteiva')   /$cdolar,4));
			$do->set('montasad',    round($do->get('montasa')   /$cdolar,4));
			$do->set('monredud',    round($do->get('monredu')   /$cdolar,4));
			$do->set('monadicd',    round($do->get('monadic')   /$cdolar,4));
			$do->set('cexentod',    round($do->get('cexento')   /$cdolar,4));
			$do->set('cgenerad',    round($do->get('cgenera')   /$cdolar,4));
			$do->set('civagend',    round($do->get('civagen')   /$cdolar,4));
			$do->set('creducid',    round($do->get('creduci')   /$cdolar,4));
			$do->set('civaredd',    round($do->get('civared')   /$cdolar,4));
			$do->set('cadiciod',    round($do->get('cadicio')   /$cdolar,4));
			$do->set('civaadid',    round($do->get('civaadi')   /$cdolar,4));
			$do->set('cstotald',    round($do->get('cstotal')   /$cdolar,4));
			$do->set('ctotald',     round($do->get('ctotal')    /$cdolar,4));
			$do->set('cimpuestod',  round($do->get('cimpuesto') /$cdolar,4));
			$do->set('crebamontod', round($do->get('crebamonto')/$cdolar,4));
			$do->set('rebamontod',  round($do->get('rebamonto') /$cdolar,4));
			// ITSCST
			$cana=$do->count_rel('itscst');
			for($i=0;$i<$cana;$i++){
				$itcodigo  = $do->get_rel('itscst','codigo'  ,$i);
				$do->set_rel('itscst','costod',    round($do->get_rel('itscst','costo',   $i)/$cdolar,4), $i);
				$do->set_rel('itscst','imported',  round($do->get_rel('itscst','importe', $i)/$cdolar,4), $i);
				$do->set_rel('itscst','montoivad', round($do->get_rel('itscst','montoiva',$i)/$cdolar,4), $i);
				$do->set_rel('itscst','ultimod',   round($do->get_rel('itscst','ultimo',  $i)/$cdolar,4), $i);
				$do->set_rel('itscst','preciod1',  round($do->get_rel('itscst','precio1', $i)/$cdolar,4), $i);
				$do->set_rel('itscst','preciod2',  round($do->get_rel('itscst','precio2', $i)/$cdolar,4), $i);
				$do->set_rel('itscst','preciod3',  round($do->get_rel('itscst','precio3', $i)/$cdolar,4), $i);
				$do->set_rel('itscst','preciod4',  round($do->get_rel('itscst','precio4', $i)/$cdolar,4), $i);
				$do->set_rel('itscst','costord',   round($do->get_rel('itscst','costor',  $i)/$cdolar,4), $i);
				$do->set_rel('itscst','importerd', round($do->get_rel('itscst','importer',$i)/$cdolar,4), $i);
			}
		} elseif ($moneda == 'USD') {
			// SCST
			$do->set('montototd'   , $do->get('montotot'));
			$do->set('montoivad'   , $do->get('montoiva'));
			$do->set('montonetd'   , $do->get('montonet'));
			$do->set('montototrd'  , $do->get('montototr'));
			$do->set('montoivard'  , $do->get('montoivar'));
			$do->set('montonetrd'  , $do->get('montonetr'));
			$do->set('anticipod'   , $do->get('anticipo'));
			$do->set('iniciald'    , $do->get('iniciald'));
			$do->set('creditod'    , $do->get('credito'));
			$do->set('fleted'      , $do->get('flete'));
			$do->set('retend'      , $do->get('reten'));
			$do->set('ppagod'      , $do->get('ppago'));
			$do->set('apagard'     , $do->get('apagar'));
			$do->set('exentod'     , $do->get('exento'));
			$do->set('tasad'       , $do->get('tasa'));
			$do->set('reteivad'    , $do->get('reteiva'));
			$do->set('montasad'    , $do->get('montasa'));
			$do->set('monredud'    , $do->get('monredu'));
			$do->set('monadicd'    , $do->get('monadic'));
			$do->set('cexentod'    , $do->get('cexento'));
			$do->set('cgenerad'    , $do->get('cgenera'));
			$do->set('civagend'    , $do->get('civagen'));
			$do->set('creducid'    , $do->get('creduci'));
			$do->set('civaredd'    , $do->get('civared'));
			$do->set('cadiciod'    , $do->get('cadicio'));
			$do->set('civaadid'    , $do->get('civaadi'));
			$do->set('cstotald'    , $do->get('cstotal'));
			$do->set('ctotald'     , $do->get('ctotal'));
			$do->set('cimpuestod'  , $do->get('cimpuesto'));
			$do->set('crebamontod' , $do->get('crebamonto'));
			$do->set('rebamontod'  , $do->get('rebamonto'));

			$do->set('montotot'   , round($do->get('montotot')*$cdolar, 2));
			$do->set('montoiva'   , round($do->get('montoiva')*$cdolar, 2));
			$do->set('montonet'   , round($do->get('montonet')*$cdolar, 2));
			$do->set('montototr'  , round($do->get('montototr')*$cdolar,2));
			$do->set('montoivar'  , round($do->get('montoivar')*$cdolar,2));
			$do->set('montonetr'  , round($do->get('montonetr')*$cdolar,2));
			$do->set('anticipo'   , round($do->get('anticipo')*$cdolar,2));
			$do->set('inicial'    , round($do->get('inicial')*$cdolar,2));
			$do->set('credito'    , round($do->get('credito')*$cdolar,2));
			$do->set('flete'      , round($do->get('flete')*$cdolar,2));
			$do->set('reten'      , round($do->get('reten')*$cdolar,2));
			$do->set('ppago'      , round($do->get('ppago')*$cdolar,2));
			$do->set('apagar'     , round($do->get('apagar')*$cdolar,2));
			$do->set('exento'     , round($do->get('exento')*$cdolar,2));
			$do->set('tasa'       , round($do->get('tasa')*$cdolar,2));
			$do->set('reteiva'    , round($do->get('reteiva')*$cdolar,2));
			$do->set('montasa'    , round($do->get('montasa')*$cdolar,2));
			$do->set('monredu'    , round($do->get('monredu')*$cdolar,2));
			$do->set('monadic'    , round($do->get('monadic')*$cdolar,2));
			$do->set('cexento'    , round($do->get('cexento')*$cdolar,2));
			$do->set('cgenera'    , round($do->get('cgenera')*$cdolar,2));
			$do->set('civagen'    , round($do->get('civagen')*$cdolar,2));
			$do->set('creduci'    , round($do->get('creduci')*$cdolar,2));
			$do->set('civared'    , round($do->get('civared')*$cdolar,2));
			$do->set('cadicio'    , round($do->get('cadicio')*$cdolar,2));
			$do->set('civaadi'    , round($do->get('civaadi')*$cdolar,2));
			$do->set('cstotal'    , round($do->get('cstotal')*$cdolar,2));
			$do->set('ctotal'     , round($do->get('ctotal')*$cdolar,2));
			$do->set('cimpuesto'  , round($do->get('cimpuesto')*$cdolar,2));
			$do->set('crebamonto' , round($do->get('crebamonto')*$cdolar,2));
			$do->set('rebamonto'  , round($do->get('rebamonto')*$cdolar,2));

			// ITSCST
			$cana=$do->count_rel('itscst');
			for($i=0;$i<$cana;$i++){
				$itcodigo  = $this->db->escape($do->get_rel('itscst','codigo'  ,$i));
				$ret = $this->datasis->damereg('SELECT preciod1, preciod2, preciod3, preciod4, ultimod,precio1, precio2, precio3, precio4, ultimo FROM sinv WHERE codigo='.$itcodigo);
				$do->set_rel('itscst','costod',    $do->get_rel('itscst','costo',    $i), $i);
				$do->set_rel('itscst','imported',  $do->get_rel('itscst','importe',  $i), $i);
				$do->set_rel('itscst','montoivad', $do->get_rel('itscst','montoiva', $i), $i);
				$do->set_rel('itscst','costord',   $do->get_rel('itscst','costor',   $i), $i);
				$do->set_rel('itscst','importerd', $do->get_rel('itscst','importer', $i), $i);
				$do->set_rel('itscst','ultimod',   $ret['ultimod'],  $i);
				$do->set_rel('itscst','preciod1',  $ret['preciod1'], $i);
				$do->set_rel('itscst','preciod2',  $ret['preciod2'], $i);
				$do->set_rel('itscst','preciod3',  $ret['preciod1'], $i);
				$do->set_rel('itscst','preciod4',  $ret['preciod1'], $i);

				$do->set_rel('itscst','costo',    round($do->get_rel('itscst','costo',    $i)*$cdolar,2), $i);
				$do->set_rel('itscst','importe',  round($do->get_rel('itscst','importe',  $i)*$cdolar,2), $i);
				$do->set_rel('itscst','montoiva', round($do->get_rel('itscst','montoiva', $i)*$cdolar,2), $i);
				$do->set_rel('itscst','costor',   round($do->get_rel('itscst','costor',   $i)*$cdolar,2), $i);
				$do->set_rel('itscst','importer', round($do->get_rel('itscst','importer', $i)*$cdolar,2), $i);
				$do->set_rel('itscst','ultimo',   $ret['ultimo'],  $i);
				$do->set_rel('itscst','precio1',  $ret['precio1'], $i);
				$do->set_rel('itscst','precio2',  $ret['precio2'], $i);
				$do->set_rel('itscst','precio3',  $ret['precio1'], $i);
				$do->set_rel('itscst','precio4',  $ret['precio1'], $i);

				if($do->get_rel('itscst', 'marcado', $i) > 0){
					$do->set_rel('itscst','marcado',  round($do->get_rel('itscst','marcado', $i)*$cdolar,2), $i);
				}
			}
		}
		// Fin Dolariazacion
		
		$do->set('actuali', '0000-00-00');

		return true;
	}

	//******************************************************************
	function _post_update($do){
		$id        = $do->get('id');
		$codigo    = $do->get('numero');
		$control   = $do->get('control');
		$tipo_doc  = $do->get('tipo_doc');
		$proveed   = $do->get('proveed');
		$montonetr = $do->get('montonetr');
		$transac   = $do->get('transac');
		$fecha     = $do->get('fecha');
		$reteiva   = $do->get('reteiva');
		$dbcontrol = $this->db->escape($control);

		//Marca la NE como facturada
		$arr_ne    = array();
		$totalcana = 0;
		$cana=$do->count_rel('itscst');
		for($i=0;$i<$cana;$i++){
			$totalcana += floatval($do->get_rel('itscst','cantidad',$i));
			$itnentrega = $do->get_rel('itscst','nentrega',$i);
			if(!empty($itnentrega)){
				if (in_array($itnentrega, $arr_ne)){
					continue;
				}
				$dbnentrega=$this->db->escape($itnentrega);

				$mSQL="
				SELECT aa.codigo, SUM(aa.cana) AS cana FROM (
					SELECT a.codigo,-1*SUM(a.cantidad) AS cana FROM itscst AS a WHERE a.nentrega=${dbnentrega} GROUP BY a.codigo
					UNION ALL
					SELECT a.codigo,   SUM(a.cantidad) AS cana FROM itscst AS a WHERE a.control=${dbnentrega}  GROUP BY a.codigo
				) AS aa
				HAVING cana>0";
				$query = $this->db->query($mSQL);
				if($query->num_rows() == 0){
					$dbcontrol = $this->db->escape($control);
					$sql="UPDATE scst SET factura=${dbcontrol} WHERE control=${dbnentrega}";
					$this->db->simple_query($sql);
				}else{
					$sql="UPDATE scst SET factura=NULL WHERE control=${dbnentrega}";
					$this->db->simple_query($sql);
				}
				$arr_ne[]=$itnentrega;
			}
		}
		//Fin de la marca de la NE

		if($tipo_doc=='FC' || $tipo_doc=='NE'){
			$this->_calco_estirec($id);
		}

		$opera = '';
		if($tipo_doc=='FC'){
			$opera = 'Compra';
		}elseif($tipo_doc=='NC'){
			$opera = 'Devolucion';
		}elseif($tipo_doc=='NE'){
			$opera = 'Nota de entrega';
		}else{
			$opera = $tipo_doc;
		}
		logusu('scst',"${opera} ${tipo_doc} ${codigo} MODIFICADA, Control: ${control}, Prov: ${proveed}, Monto: ${montonetr}, Transac: ${transac}, Fecha: ${fecha}, R.IVA: ${reteiva}, Renglones: ${cana}, Articulos: ${totalcana}");
	}

	//******************************************************************
	function chnentrega($val,$i){
		$tipo_doc  = $this->input->post('tipo_doc');
		if($tipo_doc!='FC'){
			$this->validation->set_message('chnentrega', 'Solo puede recibir notas de entregas en facturas');
			return false;
		}

		$codigo    = $this->input->post('codigo_'.$i);
		$cantidad  = floatval($this->input->post('cantidad_'.$i));
		$id = $this->rapyd->uri->get_edited_id(false);
		$ww='';
		if(is_array($id)){
			$ww = ' AND b.id<>'.intval($id[0]);
		}else{
			$ww = '';
		}

		$dbcodigo  = $this->db->escape($codigo);
		$dbnentrega= $this->db->escape($val);
		$recibido  = floatval($this->datasis->dameval("SELECT SUM(a.cantidad) AS cana FROM itscst AS a JOIN scst AS b ON a.control=b.control WHERE a.codigo=${dbcodigo} AND a.nentrega=${dbnentrega} ${ww}"));
		$puede     = floatval($this->datasis->dameval("SELECT SUM(a.cantidad) AS cana FROM itscst AS a WHERE a.codigo=${dbcodigo} AND a.control=${dbnentrega}"));
		if($cantidad+$recibido>$puede){
			$this->validation->set_message('chnentrega', 'Esta facturando mas productos '.$codigo.' que los que fueron entregados. ('.($puede-$recibido).')');
			return false;
		}
		return true;
	}

	//******************************************************************
	function chddate($fecha){
		$control   = $this->uri->segment($this->uri->total_segments()-1);
		$dbcontrol = $this->db->escape($control);
		$f=$this->datasis->dameval('SELECT fecha FROM scst WHERE control='.$dbcontrol);

		$d1 = DateTime::createFromFormat(RAPYD_DATE_FORMAT, $fecha);              //Fecha de recepcion
		$d2 = new DateTime();                                                     //Fecha de hoy
		$d3 = DateTime::createFromFormat(RAPYD_DATE_FORMAT, dbdate_to_human($f)); //Fecha de la factura

		if($d2>=$d1 && $d1>=$d3){
			return true;
		}elseif($d1<$d3){
			$this->validation->set_message('chddate', 'No se puede recepcionar una compra con fecha superior al la fecha de la factura '.$d3->format(RAPYD_DATE_FORMAT).'.');
		}else{
			$this->validation->set_message('chddate', 'No se puede recepcionar una compra con fecha superior al d&iacute;a de hoy.');
		}
		return false;
	}

	//******************************************************************
	function printrete($id_scst,$firma='N'){
		$sel=array('b.id');
		$this->db->select($sel);
		$this->db->from('scst AS a');
		$this->db->join('riva AS b','a.transac=b.transac');
		$this->db->where('a.id' , $id_scst);
		$mSQL_1 = $this->db->get();

		if ($mSQL_1->num_rows() == 0){ show_error('Retención no encontrada');}

		$row = $mSQL_1->row();
		$id  = $row->id;
		if(!($firma=='N' || $firma=='S')){
			$firma='N';
		}
		redirect("formatos/ver/RIVA/${id}/${firma}");
	}

	//******************************************************************
	function archirete($id_scst,$firma='N'){
		$sel=array('b.id');
		$this->db->select($sel);
		$this->db->from('scst AS a');
		$this->db->join('riva AS b','a.transac=b.transac');
		$this->db->where('a.id' , $id_scst);
		$mSQL_1 = $this->db->get();

		if ($mSQL_1->num_rows() == 0){ show_error('Retención no encontrada');}

		$row = $mSQL_1->row();
		$id  = $row->id;
		if(!($firma=='N' || $firma=='S')){
			$firma='N';
		}
		redirect("formatos/archivo/RIVA/${id}/${firma}");
	}

	//******************************************************************
	function _pond($existen,$itcana,$pond,$ultimo){
		if($itcana+$existen==0 || $existen<0) return $ultimo;
		return (($pond*$existen)+($itcana*$ultimo))/($itcana+$existen);
	}

	//******************************************************************
	function _pondd($existen,$itcana,$pond,$ultimo){
		if($itcana+$existen==0 || $existen<0) return $ultimo;
		return (($pond*$existen)+($itcana*$ultimo))/($itcana+$existen);
	}

	//******************************************************************
	// Calcula costo
	function _costos($formcal,$costo_pond,$costo_ulti,$costo_stan){
		switch($formcal){
			case 'P':
				$costo=$costo_pond;
				break;
			case 'U':
				$costo=$costo_ulti;
				break;
			case 'S':
				$costo=$costo_stan;
				break;
			default:
				$costo=($costo_pond>$costo_ulti) ? $costo_pond : $costo_ulti;
		}
		return $costo;
	}

	//******************************************************************
	function _costosd($formcal,$costo_pond,$costo_ulti,$costo_stan){
		switch($formcal){
			case 'P':
				$costo=$costo_pond;
				break;
			case 'U':
				$costo=$costo_ulti;
				break;
			case 'S':
				$costo=$costo_stan;
				break;
			default:
				$costo=($costo_pond>$costo_ulti) ? $costo_pond : $costo_ulti;
		}
		return $costo;
	}


	//******************************************************************
	function _post_insert($do){
		$codigo   = $do->get('numero');
		$control  = $do->get('control');
		$tipo_doc = $do->get('tipo_doc');
		$proveed  = $do->get('proveed');
		$montonetr= $do->get('montonetr');
		$transac  = $do->get('transac');
		$fecha    = $do->get('fecha');
		$reteiva  = $do->get('reteiva');
		$observa3 = $do->get('observa3');

		if($observa3 != ''){
		    $this->db->query('UPDATE scon SET status = "C" WHERE numero ="'.$observa3.'"');
		}

		//Marca la NE como facturada
		$arr_ne = array();
		$totalcana = 0;
		$cana=$do->count_rel('itscst');
		for($i=0;$i<$cana;$i++){
			$totalcana += floatval($do->get_rel('itscst','cantidad',$i));
			$itnentrega = $do->get_rel('itscst','nentrega',$i);
			if(!empty($itnentrega)){
				if (in_array($itnentrega, $arr_ne)){
					continue;
				}
				$dbnentrega=$this->db->escape($itnentrega);

				$mSQL="SELECT aa.codigo, SUM(aa.cana) AS cana FROM (
					SELECT a.codigo,-1*SUM(a.cantidad*if(c.valor='S',b.fracci,1)) AS cana 
					FROM itscst AS a
					JOIN sinv      b ON a.codigo=b.codigo
					JOIN valores   c ON c.nombre = 'SCSTBULTO' 
					WHERE a.nentrega=${dbnentrega} GROUP BY a.codigo
					UNION ALL
					SELECT a.codigo,   SUM(a.cantidad) AS cana 
					FROM itscst AS a 
					WHERE a.control=${dbnentrega}  GROUP BY a.codigo
				) AS aa
				HAVING cana>0";
				$query = $this->db->query($mSQL);
				if($query->num_rows() == 0){
					$dbcontrol = $this->db->escape($control);
					$sql="UPDATE scst SET factura=${dbcontrol} WHERE control=${dbnentrega}";
					$this->db->simple_query($sql);
				}else{
					$sql="UPDATE scst SET factura=NULL WHERE control=${dbnentrega}";
					$this->db->simple_query($sql);
				}
				$arr_ne[]=$itnentrega;
			}
		}
		//Fin de la marca de la NE

		$opera = '';
		if($tipo_doc=='FC'){
			$opera = 'Compra';
		}elseif($tipo_doc=='NC'){
			$opera = 'Devolucion';
		}elseif($tipo_doc=='NE'){
			$opera = 'Nota de entrega';
		}else{
			$opera = $tipo_doc;
		}

		logusu('scst',"${opera} ${tipo_doc} ${codigo} CREADA, Control: ${control}, Prov: ${proveed}, Monto: ${montonetr}, Transac: ${transac}, Fecha: ${fecha}, R.IVA: ${reteiva}, Renglones: ${cana}, Articulos: ${totalcana}");
	}

	//******************************************************************
	function _post_cxp_update($do){
		$codigo  = $do->get('numero');
		$control = $do->get('control');
		$tipo_doc= $do->get('tipo_doc');
		$alibre  = $do->get('alibre');

		if($tipo_doc=='NE') 
			$opera  = 'Nota de entrega';
		elseif($tipo_doc=='FC')
			$opera  ='Compra';
		else 
			$opera  ='Devolucion';

		logusu('scst',"${opera}: ${codigo}, Control: ${control}, Ajuste libre: ${alibre} CAMBIADO CXP");
	}

	//******************************************************************
	function _pre_cxp_insert($do){
		return false;
	}

	//******************************************************************
	function _pre_cxp_delete($do){
		return false;
	}

	//******************************************************************
	function _pre_cxp_update($do){
		$alibre    = $do->get('alibre');
		$montonet  = floatval($do->get('montonet'));

		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$reduiva   = floatval($do->get('reduiva'));
			$rebamonto = floatval($do->get('crebamonto'));
		}else{
			$reduiva = $rebamonto = 0;
		}


		$cexento   = round($do->get('cexento'),2);
		$cgenera   = round($do->get('cgenera'),2);
		$civagen   = round($do->get('civagen'),2);
		$creduci   = round($do->get('creduci'),2);
		$civared   = round($do->get('civared'),2);
		$cadicio   = round($do->get('cadicio'),2);
		$civaadi   = round($do->get('civaadi'),2);
		$rebamonto = round($rebamonto,2);

		$iva   = $civagen+$civared+$civaadi-$rebamonto;
		$base  = $cgenera+$creduci+$cadicio+$cexento;
		$ctotal= $base+$iva;

		$reteiva = floatval($do->get('reteiva'));
		if($reteiva>$iva){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']="Esta reteniendo un monto mayor al impuesto (${iva} - ${reteiva}).";
			return false;
		}
		$retemonto = floatval($do->get('reten'));
		if($retemonto > $base){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']="Esta reteniendo un monto mayor al  la base (${retemonto} - ${base}).";
			return false;
		}

		if($alibre!='S'){
			$do->set('cimpuesto',$iva+$rebamonto);
			$do->set('cstotal'  ,$base);
			$do->set('ctotal'   ,$ctotal);
		}else{
			$cimpuesto = floatval($do->get('cimpuesto'));
			$cstotal   = floatval($do->get('cstotal'));
			$cctotal   = floatval($do->get('ctotal'));

			if(($cimpuesto > ($iva*1.05)) ||  ($cimpuesto < ($iva*0.95))){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='La diferencia en el impuesto es demaciada para permitirse.';
				return false;
			}

			if(($cstotal > ($base*1.05)) || ($cstotal < ($base*0.95))){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='La diferencia en el subtotal es demaciada para permitirse.';
				return false;
			}

			if(($cctotal > ($ctotal*1.05)) || ($cctotal < ($ctotal*0.95)) ){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='La diferencia en el total es demaciada para permitirse.';
				return false;
			}

			$ctotal = $cctotal;
		}

		$do->set('apagar', $ctotal-$retemonto-$reteiva);
		if($ctotal>0){
			/*if($ctotal > ($montonet*1.5)){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='El monto ajustado esta muy alto para permitirse.';
				return false;
			}*/

			return true;
		}else{
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='La sumatoria de los montos debe ser mayor a cero.';
			return false;
		}
	}

	//******************************************************************
	function _pre_update($do){
		$id= intval($do->get('id'));
		$tipo_doc   = trim($do->get('tipo_doc'));
		$tipo_docsan=trim($this->datasis->dameval("SELECT tipo_doc FROM scst WHERE id=${id}"));
		if($tipo_docsan=='FC' && $tipo_doc=='NE') return true;
		if($tipo_doc!=$tipo_docsan){
			$do->error_message_ar['pre_upd'] = $do->error_message_ar['update']='No puede cambiar el tipo de documento, se debe eliminar y crear otro';
			return false;
		}

		$aactuali = $do->get('actuali');
		if(!empty($aactuali)){
			$actuali= new DateTime($aactuali);
			$fecha  = new DateTime($do->get('fecha'));

			if($actuali >= $fecha){
				$do->error_message_ar['pre_upd'] = $do->error_message_ar['update']='No se puede modificar una compra actualizada, debe reversarla primero.';
				return false;
			}
		}
		return $this->_pre_insert($do,'U');
	}

	//******************************************************************
	function _post_delete($do){
		$codigo   = $do->get('numero');
		$control  = $do->get('control');
		$id       = $do->get('id');
		$dbid     = $this->db->escape($id);
		$tipo_doc = $do->get('tipo_doc');
		$proveed  = $do->get('proveed');
		$montonetr= $do->get('montonetr');
		$transac  = $do->get('transac');
		$fecha    = $do->get('fecha');
		$reteiva  = $do->get('reteiva');

		//Borra los vehiculos
		$this->db->simple_query('DELETE FROM sinvehiculo WHERE id_scst='.$dbid);

		//if($this->db->table_exists('ordi')){
		//	$dbcontrol=$this->db->escape($control);
		//	$this->db->simple_query('UPDATE ordi SET status="A", control=NULL WHERE control='.$dbcontrol);
		//}

		//Marca la NE como disponible
		$arr_ne=array();
		$cana=$do->count_rel('itscst');
		for($i=0;$i<$cana;$i++){
			$itnentrega = $do->get_rel('itscst','nentrega',$i);
			if(!empty($itnentrega)){
				if (in_array($itnentrega, $arr_ne)){
					continue;
				}
				$dbnentrega=$this->db->escape($itnentrega);
				$sql="UPDATE scst SET factura=NULL WHERE control=${dbnentrega}";
				$this->db->simple_query($sql);
				$arr_ne[]=$itnentrega;

			}
		}
		//Fin de la marca de la NE

		$opera = '';
		if($tipo_doc=='FC'){
			$opera = 'Compra';
		}elseif($tipo_doc=='NC'){
			$opera = 'Devolucion';
		}elseif($tipo_doc=='NE'){
			$opera = 'Nota de entrega';
		}else{
			$opera = $tipo_doc;
		}
		logusu('scst',"${opera} ${codigo} control ${control} ELIMINADA, Prov: ${proveed}, Monto: ${montonetr}, Transac: ${transac}, Fecha: ${fecha}, R.IVA: ${reteiva}");
	}

	function _pre_vehi_insert($do){ return false;}
	function _pre_vehi_delete($do){ return false;}

	//******************************************************************
	function _pre_vehi_update($do){
		$rel='sinvehiculo';
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$id_sfac  = $do->get_rel($rel,'id_sfac', $i);
			if(empty($id_sfac)){
				$do->rel_rm_field($rel,'id_sfac',$i);
			}
		}
		return true;
	}

	//******************************************************************
	function _post_vehi_update($do){
		$codigo  = $do->get('numero');
		$control = $do->get('control');
		logusu('scst',"Compra ${codigo} control ${control} SERIALES CAMBIADOS");
	}

	//******************************************************************
	function recargo($id_scst,$status){
		$this->rapyd->load('dataedit');
		$id_scst = intval($id_scst);
		$rowval = $this->datasis->damerow("SELECT a.serie,b.nombre,a.control, a.actuali>=a.fecha AS act FROM scst AS a JOIN sprv AS b ON a.proveed=b.proveed WHERE a.id=${id_scst}");
		if(empty($rowval)){
			echo 'Compra no encontrada id: '.$id_scst;
			return false;
		}
		$act = intval($rowval['act']);

		$do = new DataObject('scstrecargo');
		$do->pointer('scst' ,'scst.id=scstrecargo.id_scst','scst.nombre AS scstnombre, scst.serie AS scstserie, scst.control AS scstcontrol','left');
		$do->pointer('sprv' ,'scst.proveed=sprv.proveed','sprv.nombre AS sprvnombre');
		$do->pointer('gser' ,'gser.id=scstrecargo.id_gser','gser.nombre AS gsernombre, gser.serie AS gserserie, gser.nfiscal AS gsercontrol','left');

		$edit = new DataEdit('', $do);
		$edit->on_save_redirect=false;

		$edit->post_process('insert','_post_recargo_insert');
		$edit->post_process('update','_post_recargo_update');
		$edit->post_process('delete','_post_recargo_delete');
		$edit->pre_process( 'insert','_pre_recargo_insert' );
		$edit->pre_process( 'update','_pre_recargo_update' );
		$edit->pre_process( 'delete','_pre_recargo_delete' );

		$edit->id_scst = new hiddenField('','id_scst');
		$edit->id_scst->rule='integer|required';
		$edit->id_scst->mode='autohide';
		$edit->id_scst->insertValue=$id_scst;

		$edit->scstserie= new inputField('N&uacute;mero','scstserie');
		$edit->scstserie->type='inputhidden';
		$edit->scstserie->pointer=true;
		$edit->scstserie->insertValue=$rowval['serie'];

		$edit->scstnombre= new inputField('C.Nombre','sprvnombre');
		$edit->scstnombre->type='inputhidden';
		$edit->scstnombre->pointer=true;
		$edit->scstnombre->insertValue=$rowval['nombre'];

		$edit->scstcontrol= new inputField('C.Control','scstcontrol');
		$edit->scstcontrol->type='inputhidden';
		$edit->scstcontrol->pointer=true;
		$edit->scstcontrol->insertValue=$rowval['control'];

		$edit->id_gser = new hiddenField('','id_gser');
		$edit->id_gser->rule='integer';
		$edit->id_gser->css_class='inputonlynum';
		$edit->id_gser->size =13;
		$edit->id_gser->maxlength =11;

		$edit->gserserie= new inputField('N&uacute;mero','gserserie');
		$edit->gserserie->size=20;
		//$edit->gserserie->type='inputhidden';
		$edit->gserserie->pointer=true;

		$edit->gsernombre= new inputField('G.Nombre','gsernombre');
		$edit->gsernombre->type='inputhidden';
		$edit->gsernombre->pointer=true;

		$edit->gsercontrol= new inputField('G.Control','gsercontrol');
		$edit->gsercontrol->type='inputhidden';
		$edit->gsercontrol->pointer=true;

		$edit->tipo = new dropdownField('Tipo', 'tipo');
		$edit->tipo->option('G','Gasto');
		if(!$act) $edit->tipo->option('E','Estimaci&oacute;n');
		$edit->tipo->rule = 'required|enum[G,E]';
		$edit->tipo->style= 'width:130px;';
		$edit->tipo->onchange='chtipodoc()';

		$edit->aplica = new dropdownField('Aplica por', 'aplica');
		$edit->aplica->option('M','Monto');
		$edit->aplica->option('P','Peso');
		$edit->aplica->rule = 'required|enum[P,M]';
		$edit->aplica->style= 'width:130px;';

		$edit->base = new inputField('Monto base','base');
		$edit->base->rule='numeric';
		$edit->base->css_class='inputnum';
		$edit->base->size =14;
		$edit->base->type='inputhidden';
		$edit->base->maxlength =12;
		$edit->base->insertValue='0';

		$edit->aplicado = new inputField('Monto aplicado','aplicado');
		$edit->aplicado->rule='numeric';
		$edit->aplicado->css_class='inputnum';
		$edit->aplicado->size =14;
		$edit->aplicado->maxlength =12;
		$edit->aplicado->autocomplete=false;
		$edit->aplicado->rule ='required|mayorcero';

		$edit->porcen = new inputField('Porcentaje %','porcen');
		$edit->porcen->rule='numeric';
		$edit->porcen->css_class='inputnum';
		$edit->porcen->size =7;
		$edit->porcen->autocomplete=false;
		$edit->porcen->maxlength =5;
		$edit->porcen->insertValue='0';
		$edit->porcen->rule ='required|mayorcero';

		$edit->nota = new textareaField('Nota','nota');
		$edit->nota->rule='';
		$edit->nota->style='width:98%';
		$edit->nota->cols = 50;
		$edit->nota->rows = 2;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}

		if($edit->on_error()){
			$rt=array(
				'status' =>'B',
				'mensaje'=>preg_replace('/<[^>]*>/', '', $edit->error_string),
				'pk'     =>null,
			);
			echo json_encode($rt);
		}

		if($edit->on_show()){
			$arr_apl = array();
			$mSQL = "SELECT a.id, a.tipo, b.serie, b.fecha, a.aplicado, a.porcen, a.momento
				FROM scstrecargo AS a
				LEFT JOIN gser AS b ON a.id_gser=b.id
				WHERE a.id_scst=${id_scst}
				ORDER BY a.id DESC";
			$query = $this->db->query($mSQL);
			foreach($query->result_array() as $row){
				if($act){
					if($row->momento=='A'){
						$row['modi']=false;
					}else{
						$row['modi']=true;
					}
				}else{
					$row['modi']=true;
				}
				$arr_apl[] = $row;
			}

			$conten = array();
			$conten['arr_apl'] =  $arr_apl;
			$conten['id_scst'] =  $id_scst;
			$conten['form']    =& $edit;
			$this->load->view('view_scstrecargo', $conten, false);
		}
	}

	//******************************************************************
	function _pre_recargo_insert($do){
		$tipo    = $do->get('tipo');
		$id_scst = intval($do->get('id_scst'));
		$mSQL="SELECT COUNT(*) AS cana, actuali>=fecha AS act FROM scst WHERE id=${id_scst}";
		$rowval = $this->datasis->damerow($mSQL);
		if(empty($rowval)){
			$do->error_message_ar['pre_ins']='Problemas con la compra relacionada';
			return false;
		}
		$cana = intval($rowval['cana']);
		$act  = intval($rowval['act']);
		if($cana==0){
			$do->error_message_ar['pre_ins']='Compra no encontrada';
			return false;
		}

		if($act==1 && $tipo=='E'){
			$do->error_message_ar['pre_ins']='No puede registrar estimaciones en una compra actualizada';
			return false;
		}

		if($tipo=='E'){
			$do->set('id_gser',0);
		}

		if($act){
			$do->set('momento','P');
		}else{
			$do->set('momento','A');
		}

		return true;
	}

	//******************************************************************
	function _pre_recargo_update($do){
		$tipo    = $do->get('tipo');
		$id_scst = intval($do->get('id_scst'));
		$momento = $do->get('momento');
		$mSQL="SELECT COUNT(*) AS cana, actuali>=fecha AS act FROM scst WHERE id=${id_scst}";
		$rowval = $this->datasis->damerow($mSQL);
		if(empty($rowval)){
			$do->error_message_ar['pre_ins']='Problemas con la compra relacionada';
			return false;
		}
		$cana = intval($rowval['cana']);
		$act  = intval($rowval['act']);

		if($act==1 && $momento=='A'){
			$do->error_message_ar['pre_ins']='Debe primero reversar la compra para modificar este recargo';
			return false;
		}

		return true;
	}

	//******************************************************************
	function _pre_recargo_delete($do){
		$tipo    = $do->get('tipo');
		$id_scst = intval($do->get('id_scst'));
		$momento = $do->get('momento');
		$mSQL="SELECT COUNT(*) AS cana, actuali>=fecha AS act FROM scst WHERE id=${id_scst}";
		$rowval = $this->datasis->damerow($mSQL);
		if(empty($rowval)){
			$do->error_message_ar['pre_ins']='Problemas con la compra relacionada';
			return false;
		}
		$cana = intval($rowval['cana']);
		$act  = intval($rowval['act']);

		if($act==1 && $momento=='A'){
			$do->error_message_ar['pre_ins']='Debe primero reversar la compra para eliminar este recargo';
			return false;
		}

		return true;
	}

	//******************************************************************
	function _post_recargo_insert($do){
		$tipo    = $do->get('tipo');
		$aplicado= $do->get('aplicado');

		$texto  = ' Tipo: '.$tipo.' Aplicado '.$aplicado;

		$id_scst = intval($do->get('id_scst'));
		$rowval = $this->datasis->damerow("SELECT control,numero,proveed,nfiscal FROM scst WHERE id=${id_scst}");
		if(empty($rowval)){
			$texto .= ' C.C.Fiscal: '.$rowval['nfiscal'];
			$texto .= ' C.Numero: '.$rowval['numero'];
			$texto .= ' C.Proveed: '.$rowval['proveed'];
			$texto .= ' C.Control: '.$rowval['control'];
		}

		if($tipo=='G'){
			$id_gser = intval($do->get('id_gser'));
			$rowval  = $this->datasis->damerow("SELECT nfiscal,numero,proveed FROM gser WHERE id=${id_gser}");
			if(empty($rowval)){
				$texto .= ' G.C.Fiscal: '.$rowval['nfiscal'];
				$texto .= ' G.Numero: '.$rowval['numero'];
				$texto .= ' G.Proveed: '.$rowval['proveed'];
			}
		}
		$this->_calco_estirec($id_scst);
		$primary =implode(',',$do->pk);
		logusu('scst',"Ingreso recargo ${texto} ");
	}

	//******************************************************************
	function _post_recargo_update($do){
		$tipo    = $do->get('tipo');
		$aplicado= $do->get('aplicado');

		$texto  = ' Tipo: '.$tipo.' Aplicado '.$aplicado;

		$id_scst = intval($do->get('id_scst'));
		$rowval = $this->datasis->damerow("SELECT control,numero,proveed,nfiscal FROM scst WHERE id=${id_scst}");
		if(empty($rowval)){
			$texto .= ' C.C.Fiscal: '.$rowval['nfiscal'];
			$texto .= ' C.Numero: '.$rowval['numero'];
			$texto .= ' C.Proveed: '.$rowval['proveed'];
			$texto .= ' C.Control: '.$rowval['control'];
		}

		if($tipo=='G'){
			$id_gser = intval($do->get('id_gser'));
			$rowval  = $this->datasis->damerow("SELECT nfiscal,numero,proveed FROM gser WHERE id=${id_gser}");
			if(empty($rowval)){
				$texto .= ' G.C.Fiscal: '.$rowval['nfiscal'];
				$texto .= ' G.Numero: '.$rowval['numero'];
				$texto .= ' G.Proveed: '.$rowval['proveed'];
			}
		}
		$this->_calco_estirec($id_scst);
		$primary =implode(',',$do->pk);
		logusu('scst',"Modifico recargo $}texto}");
	}

	//******************************************************************
	function _post_recargo_delete($do){
		$tipo    = $do->get('tipo');
		$aplicado= $do->get('aplicado');

		$texto  = ' Tipo: '.$tipo.' Aplicado '.$aplicado;

		$id_scst = intval($do->get('id_scst'));
		$rowval = $this->datasis->damerow("SELECT control,numero,proveed,nfiscal FROM scst WHERE id=${id_scst}");
		if(empty($rowval)){
			$texto .= ' C.C.Fiscal: '.$rowval['nfiscal'];
			$texto .= ' C.Numero: '.$rowval['numero'];
			$texto .= ' C.Proveed: '.$rowval['proveed'];
			$texto .= ' C.Control: '.$rowval['control'];
		}

		if($tipo=='G'){
			$id_gser = intval($do->get('id_gser'));
			$rowval  = $this->datasis->damerow("SELECT nfiscal,numero,proveed FROM gser WHERE id=${id_gser}");
			if(empty($rowval)){
				$texto .= ' G.C.Fiscal: '.$rowval['nfiscal'];
				$texto .= ' G.Numero: '.$rowval['numero'];
				$texto .= ' G.Proveed: '.$rowval['proveed'];
			}
		}
		$this->_calco_estirec($id_scst);

		$primary =implode(',',$do->pk);
		logusu('scst',"Elimino recargo ${texto}");
	}

	//******************************************************************
	function _calco_estirec($id_scst){
		$sql="SELECT SUM(a.importer) AS importet, SUM(b.peso*a.cantidad) AS pesot FROM itscst AS a JOIN sinv AS b ON a.codigo=b.codigo JOIN scst AS c ON a.control=c.control WHERE MID(b.tipo,1,1)<>'S' AND c.id=${id_scst}";
		$rowval=$this->datasis->damerow($sql);
		if(empty($rowval)){
			return false;
		}
		$importet= floatval($rowval['importet']);
		$pesot   = floatval($rowval['pesot']);

		$sql="SELECT
			SUM(aplicado*(tipo='G' AND momento='A' AND aplica='M')) AS gam,
			SUM(aplicado*(tipo='E' AND momento='A' AND aplica='M')) AS eam,
			SUM(aplicado*(tipo='G' AND momento='A' AND aplica='P')) AS gap,
			SUM(aplicado*(tipo='E' AND momento='A' AND aplica='P')) AS eap,
			SUM(aplicado*(tipo='G' AND momento='P' AND aplica='M')) AS gpm,
			SUM(aplicado*(tipo='G' AND momento='P' AND aplica='P')) AS gpp
		FROM scstrecargo WHERE id_scst=${id_scst}";
		$rowval=$this->datasis->damerow($sql);
		if(empty($rowval)){
			return false;
		}
		$gam = floatval($rowval['gam']);
		$eam = floatval($rowval['eam']);
		$gap = floatval($rowval['gap']);
		$eap = floatval($rowval['eap']);
		$gpm = floatval($rowval['gpm']);
        $gpp = floatval($rowval['gpp']);

		$ppeso=$ppmonto=true;
		if($gap+$eap+$gpp<=0){
			$ppeso=false;
		}

		if($gam+$eam+$gpm<=0){
			$ppmonto=false;
		}

		$sql="SELECT a.id, a.codigo, a.importer, b.peso*a.cantidad AS peso FROM itscst AS a JOIN sinv AS b ON a.codigo=b.codigo JOIN scst AS c ON a.control=c.control WHERE MID(b.tipo,1,1)<>'S' AND c.id=${id_scst}";
		$qquery=$this->db->query($sql);
		if($qquery->num_rows()>0){
			foreach ($qquery->result() as $itrow){
				$itid   = intval($itrow->id);
				$partip = ($ppeso)?   $itrow->peso/$pesot:0;
				$partim = ($ppmonto)? $itrow->importer/$importet:0;

				$itga = $gam*$partim+$gap*$partip;
				$itgp = $gpm*$partim+$gpp*$partip;
				$itea = $eam*$partim+$eap*$partip;

				$mSQL="UPDATE itscst SET gastoa=${itga}, gastop=${itgp}, estima=${itea} WHERE id=${itid}";
				$this->db->simple_query($mSQL);
			}
		}
	}

	//******************************************************************
	function dataeditit(){
		$this->rapyd->load('dataedit','dataobject');
		$id = intval($this->rapyd->uri->get_edited_id());

		$mSQL="SELECT
			a.proveed,a.nombre,a.fecha,a.montotot,a.montoiva,a.montonet,a.serie,a.vence,a.tipo_doc,a.nfiscal,
			ROUND((b.importe+COALESCE(b.gastoa,0)+COALESCE(b.estima,0))/b.cantidad,2) AS costo,
			b.cantidad,b.iva,b.codigo,c.descrip,c.tipo,
			c.pond AS sinvpond,c.existen AS sinvexisten,c.standard AS sinvstandard,c.formcal AS sinvformcal,
			c.margen1,c.margen2,c.margen3,c.margen4,c.ultimo,c.standard
			FROM scst   AS a
			JOIN itscst AS b ON a.control=b.control
			JOIN sinv   AS c ON b.codigo=c.codigo
			WHERE b.id=${id}";
		$scstrow = $this->datasis->damerow($mSQL);

		if($scstrow['tipo'][0]=='S'){
			echo "No se puede ajustar los precios de los servicios.";
			return false;
		}

		if(!empty($scstrow)){
			$formcal = $scstrow['sinvformcal'];
			if($scstrow['sinvexisten']+$scstrow['cantidad']!=0){
				$pon = floatval(($scstrow['sinvpond']*$scstrow['sinvexisten']+$scstrow['costo']*$scstrow['cantidad'])/($scstrow['sinvexisten']+$scstrow['cantidad']));
			}else{
				$pon = $scstrow['costo'];
			}
			if($formcal=='U'){
				$cformcal='&Uacute;ltimo';
				$vcosto  =$scstrow['costo'];
			}elseif($formcal=='P'){
				$cformcal='Ponderado';
				$vcosto=$pon;
			}elseif($formcal=='S'){
				$cformcal='Est&aacute;ndar';
				$vcosto=$scstrow['sinvstandard'];
			}else{
				$cformcal='Mayor';
				$ult=floatval($scstrow['costo']);
				if($ult > $pon){
					$vcosto=$ult;
				}else{
					$vcosto=$pon;
				}
			}

			$script= '
			function calculamar(){
				var costo  = '.$vcosto.';
				var iva    = '.(100+$scstrow['iva']).';
				var precio1= Number($("#precio1").val());
				var precio2= Number($("#precio2").val());
				var precio3= Number($("#precio3").val());
				var precio4= Number($("#precio4").val());

				var margen1=nformat(100-(costo*iva)/precio1,2);
				var margen2=nformat(100-(costo*iva)/precio2,2);
				var margen3=nformat(100-(costo*iva)/precio3,2);
				var margen4=nformat(100-(costo*iva)/precio4,2);

				$("#m1").text(margen1);
				$("#m2").text(margen2);
				$("#m3").text(margen3);
				$("#m4").text(margen4);
			}

			$(function(){
				$(".inputnum").keyup(function(e) { calculamar(); });
				calculamar();
				$(".inputnum").numeric(".");

				$("#rmargen").click(function (){
					var thisCheck = $(this);
					if(!thisCheck.is(":checked")){
						$("#precio1").removeAttr("disabled");
						$("#precio2").removeAttr("disabled");
						$("#precio3").removeAttr("disabled");
						$("#precio4").removeAttr("disabled");
						calculamar();
					}else{
						$("#precio1").attr("disabled", "disabled");
						$("#precio2").attr("disabled", "disabled");
						$("#precio3").attr("disabled", "disabled");
						$("#precio4").attr("disabled", "disabled");
						$("#m1").text("");
						$("#m2").text("");
						$("#m3").text("");
						$("#m4").text("");
					}
				});
				$("#rmargen").click();
				$("#rmargen").click();
			});';

			$htmltabla="<table width='100%' style='background-color:#FBEC88;font-size:12px'>
				<tr>
					<td colspan='6' style='text-align:center;font-size:18px'><b>Detalles del documento</b></td>
				</tr>
				<tr>
					<td>Documento:</td>
					<td><b>".htmlspecialchars($scstrow['tipo_doc'].$scstrow['serie'])."</b></td>
					<td>Proveedor:</td>
					<td><b>(".htmlspecialchars($scstrow['proveed']).") ".htmlspecialchars($scstrow['nombre'])."</b></td>
					<td>Fecha: </td>
					<td><b>".dbdate_to_human($scstrow['fecha'])."</b></td>
				</tr><tr>
					<td>C.Fiscal</td>
					<td>".htmlspecialchars($scstrow['nfiscal'])."</td>
					<td>Producto:</td>
					<td><b>".htmlspecialchars('('.$scstrow['codigo'].') '.$scstrow['descrip'])."</b></td>
					<td>Cantidad: </td>
					<td><b>".snformat($scstrow['cantidad'])."</b></td>
				</tr><tr>
					<td>IVA: </td>
					<td><b>".nformat($scstrow['iva'])."%</b></td>
					<td>Forma de C&aacute;lculo: </td>
					<td><b>".$cformcal."</b></td>
					<td>Costo: </td>
					<td><b>".nformat($scstrow['costo'])."</b></td>
				</tr>
			</table>
			<table width='100%' style='background-color:#7DC2FF;text-align:center;font-size:18px'>
				<tr>
					<td colspan='4'><b>Detalles del producto:</b></td>
				</tr><tr>
					<td title='Costo de la compra en curso'>Costo Actual:   <b style='font-size:1.3em;color:black'>".htmlnformat($scstrow['costo'])."</b></td>
					<td>&Uacute;ltimo:   <b style='font-size:1.3em;color:gray'>".htmlnformat($scstrow['ultimo'])."</b></td>
					<td>Promedio: <b style='font-size:1.3em;color:gray'>".htmlnformat($scstrow['sinvpond'])."</b></td>
					<td>Estandar: <b style='font-size:1.3em;color:gray'>".htmlnformat($scstrow['standard'])."</b></td>
				</tr><tr title='M&aacute;rgenes registrados en inventario'>
					<td>Margen 1: <b style='font-size:1.3em'>".htmlnformat($scstrow['margen1'])."%</b></td>
					<td>Margen 2: <b style='font-size:1.3em'>".htmlnformat($scstrow['margen2'])."%</b></td>
					<td>Margen 3: <b style='font-size:1.3em'>".htmlnformat($scstrow['margen3'])."%</b></td>
					<td>Margen 4: <b style='font-size:1.3em'>".htmlnformat($scstrow['margen4'])."%</b></td>
				</tr>
			</table>";

		}else{
			$htmltabla=$script='';
		}

		$edit = new DataEdit('', 'itscst');

		$edit->script($script,'modify');
		$edit->on_save_redirect=false;

		$edit->post_process('insert','_post_it_insert');
		$edit->post_process('update','_post_it_update');
		$edit->post_process('delete','_post_it_delete');
		$edit->pre_process( 'update', '_pre_it_update');

		$edit->tablafo = new containerField('tablafo',$htmltabla);

		$edit->rmargen = new checkboxField('<span style="font-size:1.5em">Respetar Margen</span>', 'rmargen', 'S','N');
		$edit->rmargen->insertValue = 'S';
		$edit->rmargen->append('<b style="color:red">Si se selecciona esta opci&oacute;n NO se modificaran los margenes al
			momento de actualizar la compra con opci&oacute;n de cambio de precio. En caso contrario se usar&aacute;n los precios
			abajo mostrados si se actualiza con opci&oacute;n de cambio de precio.
			</b>');

		$edit->precio1 = new inputField('<span style="font-size:1.5em">Precio 1</span>','precio1');
		$edit->precio1->rule='numeric';
		$edit->precio1->css_class='inputnum';
		$edit->precio1->size =12;
		$edit->precio1->maxlength =15;
		$edit->precio1->style='font-size: 2em;font-weight:bold;';

		$edit->precio2 = new inputField('<span style="font-size:1.5em">Precio 2</span>','precio2');
		$edit->precio2->rule='numeric';
		$edit->precio2->css_class='inputnum';
		$edit->precio2->size =12;
		$edit->precio2->maxlength =15;
		$edit->precio2->style='font-size: 2em;font-weight:bold;';

		$edit->precio3 = new inputField('<span style="font-size:1.5em">Precio 3</span>','precio3');
		$edit->precio3->rule='numeric';
		$edit->precio3->css_class='inputnum';
		$edit->precio3->size =12;
		$edit->precio3->maxlength =15;
		$edit->precio3->style='font-size: 2em;font-weight:bold;';

		$edit->precio4 = new inputField('<span style="font-size:1.5em">Precio 4</span>','precio4');
		$edit->precio4->rule='numeric';
		$edit->precio4->css_class='inputnum';
		$edit->precio4->size =12;
		$edit->precio4->maxlength =15;
		$edit->precio4->style='font-size: 2em;font-weight:bold;';

		$mtitle='En base al costo '.$cformcal.' por: '.nformat($vcosto);
		$edit->margen1 = new freeField('', 'total','<span style="font-size:1.7em;" id="m1" title="'.$mtitle.'">0,00</span>% (*IVA incluido)');
		$edit->margen1->in='precio1';
		$edit->margen2 = new freeField('', 'total','<span style="font-size:1.7em;" id="m2" title="'.$mtitle.'">0,00</span>% (*IVA incluido)');
		$edit->margen2->in='precio2';
		$edit->margen3 = new freeField('', 'total','<span style="font-size:1.7em;" id="m3" title="'.$mtitle.'">0,00</span>% (*IVA incluido)');
		$edit->margen3->in='precio3';
		$edit->margen4 = new freeField('', 'total','<span style="font-size:1.7em;" id="m4" title="'.$mtitle.'">0,00</span>% (*IVA incluido)');
		$edit->margen4->in='precio4';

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
	function _post_it_update($do){
		$control = $do->get('control');
		$codigo  = $do->get('codigo');
		$precio1 = $do->get('precio1');
		$precio2 = $do->get('precio2');
		$precio3 = $do->get('precio3');
		$precio4 = $do->get('precio4');
		$proveed = $do->get('proveed');

		$serie  = $numero = '';
		$dbcontrol = $this->db->escape($control);
		$rowval    = $this->datasis->damerow("SELECT numero, serie FROM scst WHERE control=${dbcontrol}");
		if(!empty($rowval)){
			$serie  = $rowval['serie'];
			$numero = $rowval['numero'];
		}


		$iprecio1 = $iprecio2 = $iprecio3 = $iprecio4 = 0;
		$dbcodigo = $this->db->escape($codigo);
		$rowval    = $this->datasis->damerow("SELECT precio1,precio2,precio3,precio4 FROM sinv WHERE codigo=${dbcodigo}");
		if(!empty($rowval)){
			$iprecio1 = $rowval['precio1'];
			$iprecio2 = $rowval['precio2'];
			$iprecio3 = $rowval['precio3'];
			$iprecio4 = $rowval['precio4'];
		}

		logusu('scst',"Producto en compra ${codigo} PRECIOS CAMBIADOS, Numero: ${numero}, Serie: ${serie}, Proveed: ${proveed}, Control: ${control}, Precio1: ${precio1}, Precio2: ${precio2}, Precio3: ${precio3}, Precio4: ${precio4}, Inv.Precio1: ${iprecio1}, Inv.Precio2: ${iprecio2}, Inv.Precio3: ${iprecio3}, Inv.Precio4: ${iprecio4}");
	}

	//******************************************************************
	function _pre_it_update($do){
		if(!$this->datasis->sidapuede('SCST','2')){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']="No tiene accesos a modificar.";
			return false;
		}

		//Valida los precios
		for($i=1;$i<5;$i++){
			$prec='precio'.$i;
			$$prec=floatval($do->get($prec)); //obtenemos el precio
		}

		if($precio1>=$precio2 && $precio2>=$precio3 && $precio3>=$precio4){
			$control  = $do->get('control');
			$dbcontrol= $this->db->escape($control);

			$pasa  = $this->datasis->dameval('SELECT COUNT(*) AS cana FROM scst WHERE actuali>=fecha AND control= '.$dbcontrol);
			if($pasa==0){
				return true;
			}else{
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']="No se puede modificar una compra actualizada, debe reversarla primero.";
				return false;
			}
		}else{
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']="Los precios debe estar en orden decreciente comenzando por el precio 1.";
			return false;
		}
		return true;
	}

	function _pre_it_insert($do){ return false; }
	function _pre_it_delete($do){ return false; }


	//******************************************************************
	// Notificar por Correo
	function notifica(){
		$id     = $this->input->post('reg');
		$forma  = $this->input->post('forma');
		$adjunto  = $this->input->post('adjunto');

		$id     = intval($id);
		$mSQL = '
		SELECT a.id, a.numero, b.email correo, a.fecha, a.tipo_doc, a.serie, a.montonet totalg
		FROM scst a
		JOIN sprv b ON a.proveed = b.proveed
		WHERE a.id='.$id;

		if ( $id > 0 ) $this->datasis->mandaemail( $id, $forma, $mSQL, array() ,$adjunto );

	}

	//******************************************************************
	// Crea Compra
	function creafromscon($numero,$status=null){
		$this->_url = $this->url.'solo/create';
		$almacen = $this->input->post('almacen');
		$cbulto = $this->datasis->traevalor('SCSTBULTO','Colocal S para que asuma que TODAS las compras son por bulto');

		if($this->rapyd->uri->is_set('insert')) {
			$this->solo();
			return;
		}

		$sel=array('a.clipro AS proveed','b.nombre','b.rif','b.direc1 AS direc','a.almacen','a.dolar','b.reteiva');
		$this->db->select($sel);
		$this->db->from('scon AS a');
		$this->db->join('sprv AS b','a.clipro=b.proveed');
		$this->db->where('a.numero',$numero);
		$this->db->where('a.tipo','P');
		$query = $this->db->get();

		if($query->num_rows() > 0 ){ //&& $status=='create'){
			$row = $query->row();
			$dolar = $row->dolar;
			if ( $dolar <= 0) $dolar = $this->datasis->tasafecha('','cambio');
			$_POST=array(
				'aplrete'		=> '1',
				'tipo_doc'		=> 'FC',
				'depo'			=> $row->almacen,
				'proveed'		=> $row->proveed,
				'nombre'		=> trim($row->nombre),
				'sprvreteiva'	=> $row->reteiva,
				'fecha'			=> date('d/m/Y'),
				'vence'			=> date('d/m/Y'),
				'nfiscal'		=> '',
				'numero'		=> '',
				'cdolar'		=> $dolar,
				'ppago'			=> '0.00',
				'reteiva'		=> '0',
				'montotot'		=> '0',
				'observa1'	    => 'Consignacion',
				'observa2'	    => '',
				'observa3'	    => $numero,
				'montoiva'		=> '0',
				'montonet'		=> '0',
				'fafecta'	    => '',
				'feafecta'	    => '',
				'lote'	        => '',
				'flote'	        => '',
				'pvp'	        => '',
				'moneda'	    => 'VES',
				'consigna'      => $numero
			);					

			$itsel=array('TRIM(c.codigo) AS codigo','c.descrip','a.cana',
				'a.precio','a.importe','c.iva', 'a.precio ultimo', 'c.tipo',
				'ROUND(c.precio1*100/(100+c.iva),2) AS precio1',
				'ROUND(c.precio2*100/(100+c.iva),2) AS precio2',
				'ROUND(c.precio3*100/(100+c.iva),2) AS precio3',
				'ROUND(c.precio4*100/(100+c.iva),2) AS precio4','c.tipo','c.peso',
				'c.modides','c.maxven','c.minven','c.fracci','c.iva'
			);

			$this->db->select($itsel);
			$this->db->from('itscon AS a');
			$this->db->join('scon   AS b','b.id=a.id_scon');
			$this->db->join('sinv   AS c','a.codigo=c.codigo');
			$this->db->where('a.numero', $numero);
			$this->db->orderby('c.descrip');
			$i=0;
			$qquery = $this->db->get();

			foreach ($qquery->result() as $itrow){
				$_POST["posicion_${i}"] = $i;
				$_POST["codigo_${i}"]   = trim($itrow->codigo);
				$_POST["descrip_${i}"]  = trim($itrow->descrip);

				$_POST["cantidad_${i}"] = $itrow->cana;
				$_POST["costo_${i}"]    = $itrow->ultimo;

				if ( $cbulto=='S' && $itrow->fracci > 0 ){
					$cana = round($itrow->cana/$itrow->fracci,0);
					$_POST["cantidad_${i}"] = $cana;
					$_POST["costo_${i}"]    = $itrow->ultimo*$itrow->fracci;
				}
				$_POST["apldesc_${i}"]  = 'N';
				$_POST["aplica_${i}"]   = 'M';

				$_POST["importe_${i}"]  = round($itrow->ultimo*$itrow->cana,2);
				$_POST["sinvpeso_${i}"]	= '0.000';
				$_POST["sinvtipo_${i}"]	= $itrow->tipo;
				$_POST["iva_${i}"]       = $itrow->iva;
				$_POST["nentrega_${i}"]	= '';
				$_POST["lote_${i}"]     = '';
				$_POST["flote_${i}"]    = '';
				$_POST["marcado_${i}"]	= '0.00';
				$i++;
			}
			$i=0;
			$this->solo();
		}else{
			echo 'Pedido cerrado o ya fue facturado';
		}
	}

	//******************************************************************
	//Llena campos en dolares
	//
	function dolarizacampos($transac){
		$tasa	   = $this->datasis->tasafecha();
		$decimales = $this->datasis->decimalesdolar();

		//Llena scst
		$mSQL="
			UPDATE scst
			SET
			montototd   = ROUND(IF(montotot=0,0,montotot/$tasa),$decimales),
			montoivad   = ROUND(IF(montoiva=0,0,montoiva/$tasa),$decimales),
			montonetd   = ROUND(IF(montonet=0,0,montonet/$tasa),$decimales),
			montototrd  = ROUND(IF(montototr=0,0,montototr/$tasa),$decimales),
			montoivard  = ROUND(IF(montoivar=0,0,montoivar/$tasa),$decimales),
			montonetrd  = ROUND(IF(montonetr=0,0,montonetr/$tasa),$decimales),
			anticipod   = ROUND(IF(anticipo=0,0,anticipo/$tasa),$decimales),
			iniciald    = ROUND(IF(iniciald=0,0,iniciald/$tasa),$decimales),
			creditod    = ROUND(IF(credito=0,0,credito/$tasa),$decimales),
			fleted      = ROUND(IF(flete=0,0,flete/$tasa),$decimales),
			retend      = ROUND(IF(reten=0,0,reten/$tasa),$decimales),
			ppagod      = ROUND(IF(ppago=0,0,ppago/$tasa),$decimales),
			apagard     = ROUND(IF(apagar=0,0,apagar/$tasa),$decimales),
			exentod     = ROUND(IF(exento=0,0,exento/$tasa),$decimales),
			tasad       = ROUND(IF(tasa=0,0,tasa/$tasa),$decimales),
			reteivad    = ROUND(IF(reteiva=0,0,reteiva/$tasa),$decimales),
			montasad    = ROUND(IF(montasa=0,0,montasa/$tasa),$decimales),
			monredud    = ROUND(IF(monredu=0,0,monredu/$tasa),$decimales),
			monadicd    = ROUND(IF(monadic=0,0,monadic/$tasa),$decimales),
			cexentod    = ROUND(IF(cexento=0,0,cexento/$tasa),$decimales),
			cgenerad    = ROUND(IF(cgenera=0,0,cgenera/$tasa),$decimales),
			civagend    = ROUND(IF(civagen=0,0,civagen/$tasa),$decimales),
			creducid    = ROUND(IF(creduci=0,0,creduci/$tasa),$decimales),
			civaredd    = ROUND(IF(civared=0,0,civared/$tasa),$decimales),
			cadiciod    = ROUND(IF(cadicio=0,0,cadiciod/$tasa),$decimales),
			civaadid    = ROUND(IF(civaadi=0,0,civaadi/$tasa),$decimales),
			cstotald    = ROUND(IF(cstotal=0,0,cstotal/$tasa),$decimales),
			ctotald     = ROUND(IF(ctotal=0,0,ctotal/$tasa),$decimales),
			cimpuestod  = ROUND(IF(cimpuesto=0,0,cimpuesto/$tasa),$decimales),
			crebamontod = ROUND(IF(crebamonto=0,0,crebamonto/$tasa),$decimales),
			rebamontod  = ROUND(IF(rebamonto=0,0,rebamonto/$tasa),$decimales),
			Cdolar      = $tasa
			WHERE transac='$transac'";
			
			$this->db->query($mSQL);
		
		//Llena itscst
		$mSQL="
			UPDATE itscst
			SET
			costod    = ROUND(IF(costo=0,0,costo/$tasa),$decimales),
			imported  = ROUND(IF(importe=0,0,importe/$tasa),$decimales),
			montoivad = ROUND(IF(montoiva=0,0,montoiva/$tasa),$decimales),
			ultimod   = ROUND(IF(ultimo=0,0,ultimo/$tasa),$decimales),
			preciod1  = ROUND(IF(precio1=0,0,precio1/$tasa),$decimales),
			preciod2  = ROUND(IF(precio2=0,0,precio2/$tasa),$decimales),
			preciod3  = ROUND(IF(precio3=0,0,precio3/$tasa),$decimales),
			preciod4  = ROUND(IF(precio4=0,0,precio4/$tasa),$decimales),
			costord   = ROUND(IF(costor=0,0,costor/$tasa),$decimales),
			importerd = ROUND(IF(importer=0,0,importer/$tasa),$decimales),
			cdolar    = $tasa
			WHERE transac='$transac'";
			
			$this->db->query($mSQL);

		//Llena sprm
		$mSQL="
			UPDATE sprm
			SET
			montod      = ROUND(IF(monto=0,0,monto/$tasa),$decimales),
			impuestod   = ROUND(IF(impuesto=0,0,impuesto/$tasa),$decimales),
			abonosd     = ROUND(IF(abonos=0,0,abonos/$tasa),$decimales),
			ppagod      = ROUND(IF(abonos=0,0,abonos/$tasa),$decimales),
			reteivad    = ROUND(IF(reteiva=0,0,reteiva/$tasa),$decimales),
			noabonabled = ROUND(IF(noabonable=0,0,noabonable/$tasa),$decimales),
			montasad    = ROUND(IF(montasa=0,0,montasa/$tasa),$decimales),
			monredud    = ROUND(IF(monredu=0,0,monredu/$tasa),$decimales),
			monadicd    = ROUND(IF(monadic=0,0,monadic/$tasa),$decimales),
			tasad       = ROUND(IF(tasa=0,0,tasa/$tasa),$decimales),
			reducidad   = ROUND(IF(reducida=0,0,reducida/$tasa),$decimales),
			sobretasad  = ROUND(IF(sobretasa=0,0,sobretasa/$tasa),$decimales),
			exentod     = ROUND(IF(exento=0,0,exento/$tasa),$decimales),
			preabonod   = ROUND(IF(preabono=0,0,preabono/$tasa),$decimales),
			preppagod   = ROUND(IF(preppago=0,0,preppago/$tasa),$decimales),
			reduivad    = ROUND(IF(reduiva=0,0,reduiva/$tasa),$decimales),
			rebamontod  = ROUND(IF(rebamonto=0,0,rebamonto/$tasa),$decimales),
			cdolar      = $tasa
			WHERE transac='$transac'";
			
			$this->db->query($mSQL);
		
		//Llena gereten
		$mSQL="
			UPDATE gereten
			SET
			based  = ROUND(IF(base=0,0,base/$tasa),$decimales),
			montod = ROUND(IF(monto=0,0,monto/$tasa),$decimales),
			cdolar = $tasa
			WHERE transac='$transac'";
			
			$this->db->query($mSQL);
	}


	//******************************************************************
	// Instalar
	function instalar(){
		// Crea los accesos en tmenus
		if($this->datasis->dameval("SELECT COUNT(*) FROM tmenus WHERE modulo='SCSTOTR' AND proteo='actualizar'") == 0) {
			$this->db->query("INSERT INTO tmenus SET modulo='SCSTOTR',secu=1,titulo='Actualizar',proteo='actualizar' ");
		}
		if($this->datasis->dameval("SELECT COUNT(*) FROM tmenus WHERE modulo='SCSTOTR' AND proteo='reversar'") == 0) {
			$this->db->query("INSERT INTO tmenus SET modulo='SCSTOTR',secu=2,titulo='Reversar',proteo='reversar' ");
		}

		if (!$this->db->table_exists('sinvehiculo')) {
			$mSQL='CREATE TABLE `sinvehiculo` (
				id               INT(10)   NOT NULL AUTO_INCREMENT,
				id_sfac          INT(10)       NULL DEFAULT NULL,
				id_scst          INT(10)       NULL DEFAULT NULL,
				codigo_sinv      VARCHAR(15)   NULL DEFAULT NULL,
				modelo           VARCHAR(50)   NULL DEFAULT NULL,
				color            VARCHAR(50)   NULL DEFAULT NULL,
				motor            VARCHAR(50)   NULL DEFAULT NULL,
				carroceria       VARCHAR(50)   NULL DEFAULT NULL,
				uso              VARCHAR(50)   NULL DEFAULT NULL,
				tipo             VARCHAR(50)   NULL DEFAULT NULL,
				clase            VARCHAR(50)   NULL DEFAULT NULL,
				anio             VARCHAR(50)   NULL DEFAULT NULL,
				peso             DECIMAL(10,2) NULL DEFAULT "0.00",
				transmision      VARCHAR(50)   NULL DEFAULT NULL,
				placa            VARCHAR(10)   NULL DEFAULT NULL,
				precioplaca      DECIMAL(10,2) NULL DEFAULT NULL,
				tasa             DECIMAL(10,2) NULL DEFAULT NULL,
				nombre           VARCHAR(200)  NULL DEFAULT NULL,
				casa             VARCHAR(100)  NULL DEFAULT NULL,
				calle            VARCHAR(100)  NULL DEFAULT NULL,
				urb              VARCHAR(100)  NULL DEFAULT NULL,
				ciudad           VARCHAR(100)  NULL DEFAULT NULL,
				municipio        VARCHAR(100)  NULL DEFAULT NULL,
				estado           VARCHAR(100)  NULL DEFAULT NULL,
				cpostal          VARCHAR(10)   NULL DEFAULT NULL,
				ctelefono1       VARCHAR(4)    NULL DEFAULT NULL,
				telefono1        VARCHAR(8)    NULL DEFAULT NULL,
				ctelefono2       VARCHAR(4)    NULL DEFAULT NULL,
				telefono2        VARCHAR(8)    NULL DEFAULT NULL,
				distrito         VARCHAR(100)  NULL DEFAULT NULL,
				aseguradora      VARCHAR(200)  NULL DEFAULT NULL,
				vence            DATE          NULL DEFAULT NULL,
				nomban           VARCHAR(200)  NULL DEFAULT NULL,
				banrif           VARCHAR(20)   NULL DEFAULT NULL,
				representante    VARCHAR(100)  NULL DEFAULT NULL,
				concesionario    VARCHAR(100)  NULL DEFAULT NULL,
				concesionariorif VARCHAR(20)   NULL DEFAULT NULL,
				poliza           VARCHAR(50)   NULL DEFAULT NULL,
				neumaticos       INT(11)       NULL DEFAULT NULL,
				tipo_neumatico   VARCHAR(50)   NULL DEFAULT NULL,
				distanciaeje     FLOAT         NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)
			COMMENT="Vehiculos a la venta"
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('scst');
		if(!in_array('id', $campos)){
			$this->db->query('ALTER TABLE scst DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE scst ADD UNIQUE INDEX control (control)');
			$this->db->query('ALTER TABLE scst ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
			$this->db->query('UPDATE tmenus SET secu=1 WHERE titulo="Incluye"');
			$this->db->query('UPDATE tmenus SET secu=2 WHERE titulo="Modifica"');
			$this->db->query('UPDATE tmenus SET secu=3 WHERE titulo="Prox"');
			$this->db->query('UPDATE tmenus SET secu=4 WHERE titulo="Ante"');
			$this->db->query('UPDATE tmenus SET secu=5 WHERE titulo="Elimina"');
			$this->db->query('UPDATE tmenus SET secu=6 WHERE titulo="Busca"');
			$this->db->query('UPDATE tmenus SET secu=7 WHERE titulo="Tabla"');
			$this->db->query('UPDATE tmenus SET secu=8 WHERE titulo="Lista"');
			$this->db->query('UPDATE tmenus SET secu=9 WHERE titulo="Otros"');
		}

		if(!in_array('montototr', $campos)){
			$sql='ALTER TABLE scst
			ADD COLUMN montototr DECIMAL(17,2) NULL DEFAULT NULL AFTER montonet,
			ADD COLUMN montoivar DECIMAL(17,2) NULL DEFAULT NULL AFTER montototr,
			ADD COLUMN montonetr DECIMAL(17,2) NULL DEFAULT NULL AFTER montoivar';
			$this->db->query($sql);
			$this->db->query('UPDATE scst SET montototr=montotot, montoivar=montoiva, montonetr=montonet ');
		}

		if(!in_array('feafecta', $campos)){
			$sql='ALTER TABLE scst ADD COLUMN feafecta DATE NULL DEFAULT NULL AFTER `fafecta`';
			$this->db->query($sql);
			$sql='UPDATE scst AS a JOIN scst AS b ON  a.fafecta=b.numero AND a.proveed=b.proveed SET a.feafecta=b.fecha WHERE a.tipo_doc="NC"';
			$this->db->query($sql);
		}

		if(!in_array('margens',   $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN margens    DECIMAL(10,2) NULL DEFAULT "0.00" COMMENT "Margen Sugerido" AFTER cimpuesto');
		if(!in_array('alibre',    $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN alibre     CHAR(1)       NULL DEFAULT NULL   COMMENT "Indica si el ajuste del monto enviado a CxP fue alterado libremente" AFTER `consigna`');
		if(!in_array('rivanula',  $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN rivanula   VARCHAR(8)    NULL DEFAULT NULL AFTER alibre');
		if(!in_array('reduiva',   $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN reduiva    DECIMAL(10,2) NULL DEFAULT "0.00"');
		if(!in_array('pelectro',  $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN pelectro   CHAR(1)       NULL DEFAULT "N"    COMMENT "Pago Electronico"');
		if(!in_array('rebamonto', $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN rebamonto  DECIMAL(17,2) NULL DEFAULT "0.00" AFTER `reduiva`');
		if(!in_array('crebamonto',$campos)) $this->db->query('ALTER TABLE scst ADD COLUMN crebamonto DECIMAL(17,2) NULL DEFAULT "0.00" AFTER `cimpuesto`');
		if(!in_array('encxp',     $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN encxp      CHAR(1)       NULL DEFAULT "N"    COMMENT "Solo enviado a CxP"');
		if(!in_array('mdolar',    $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN mdolar     DECIMAL(17,2) NULL DEFAULT "N"    COMMENT "Monto en dolares"');
		if(!in_array('cdolar',    $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN cdolar     DECIMAL(17,2) NULL DEFAULT "0.00" COMMENT "Cambio asignado a la factura"');
		if(!in_array('consigna',  $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN consigna   VARCHAR(8)    NULL DEFAULT NULL   COMMENT "Nro. Consignacion"');
		if(!in_array('moneda',    $campos)) $this->db->query('ALTER TABLE scst ADD COLUMN moneda     VARCHAR(3) NOT NULL DEFAULT "VES" COMMENT "Moneda"');

		$campos=$this->db->list_fields('itscst');
		if(!in_array('id'      , $campos)) $this->db->query('ALTER TABLE itscst ADD COLUMN id       INT(11)       NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		if(!in_array('rmargen' , $campos)) $this->db->query('ALTER TABLE itscst ADD COLUMN rmargen  CHAR(1)       NULL DEFAULT "N"  COMMENT "Respeta el margen al actualizar" AFTER usuario');
		if(!in_array('nentrega', $campos)) $this->db->query('ALTER TABLE itscst ADD COLUMN nentrega CHAR(8)       NULL DEFAULT NULL COMMENT "Nota de entrega" AFTER `usuario`');
		if(!in_array('existen' , $campos)) $this->db->query('ALTER TABLE itscst ADD COLUMN existen  DECIMAL(13,2) NULL DEFAULT NULL AFTER usuario');
		if(!in_array('posicion', $campos)) $this->db->query('ALTER TABLE itscst ADD COLUMN posicion INT(11)       NULL DEFAULT NULL AFTER existen');
		if(!in_array('flote',    $campos)) $this->db->query('ALTER TABLE itscst ADD COLUMN flote    DATE          NULL DEFAULT NULL AFTER silicor');
		if(!in_array('lote',     $campos)) $this->db->query('ALTER TABLE itscst ADD COLUMN lote     VARCHAR(12)   NULL DEFAULT NULL AFTER flote');
		if(!in_array('marcado',  $campos)) $this->db->query('ALTER TABLE itscst ADD COLUMN marcado  DECIMAL(12,2) NULL DEFAULT "0.00" COMMENT "Precio marcado"');

		if(!in_array('costor'  ,$campos)){
			$mSQL='ALTER TABLE `itscst`
				ADD COLUMN `costor` DECIMAL(17,2) NULL DEFAULT NULL,
				ADD COLUMN `importer` DECIMAL(17,2) NULL DEFAULT NULL';
			$this->db->query($mSQL);
			$this->db->simple_query('UPDATE itscst SET costor=costo, importer=importe');
		}
		if(!in_array('tipo',$campos)){
			$this->db->query('ALTER TABLE itscst ADD COLUMN tipo VARCHAR(8) NULL DEFAULT NULL AFTER importer');
			$this->db->query('UPDATE itscst SET tipo="Articulo"');
		}
		if(!in_array('gastoa',$campos)){
			$mSQL = 'ALTER TABLE itscst
				ADD COLUMN gastoa DECIMAL(10,2) NULL DEFAULT "0" AFTER `tipo`,
				ADD COLUMN gastop DECIMAL(10,2) NULL DEFAULT "0" AFTER `gastoa`,
				ADD COLUMN estima DECIMAL(10,2) NULL DEFAULT "0" AFTER `gastop`';
			$this->db->query($mSQL);
		}
		if(!in_array('aplica',$campos)){
			$mSQL='ALTER TABLE itscst
				ADD COLUMN aplica  CHAR(1) NULL DEFAULT "M" COMMENT "Aplica el servicio por Monto, Peso, No costeo" AFTER estima,
				ADD COLUMN apldesc CHAR(1) NULL DEFAULT "N" COMMENT "Aplica el descuento" AFTER aplica';
			$this->db->query($mSQL);
		}
		if(!in_array('peso',$campos)){
			$mSQL='ALTER TABLE itscst ADD COLUMN peso DECIMAL(12,2) NULL DEFAULT "0" AFTER apldesc';
			$this->db->query($mSQL);
		}

		//Para islr
		if(!$this->db->table_exists('gereten')){
			$mSQL='CREATE TABLE gereten (
				id         INT(10)       NOT NULL AUTO_INCREMENT,
				idd        INT(11)       NULL DEFAULT NULL,
				origen     CHAR(4)       NULL DEFAULT NULL,
				numero     VARCHAR(25)   NULL DEFAULT NULL,
				codigorete VARCHAR(4)    NULL DEFAULT NULL,
				actividad  VARCHAR(45)   NULL DEFAULT NULL,
				base       DECIMAL(10,2) NULL DEFAULT NULL,
				porcen     DECIMAL(5,2)  NULL DEFAULT NULL,
				monto      DECIMAL(10,2) NULL DEFAULT NULL,
				transac    VARCHAR(8)    NULL DEFAULT NULL,
				PRIMARY KEY (id),
				INDEX transac (transac)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}
		$gcampos = $this->db->list_fields('gereten');
		if(!in_array('transac',$gcampos)){
			$query='ALTER TABLE gereten ADD COLUMN transac VARCHAR(8) NULL DEFAULT NULL AFTER monto';
			$this->db->query($query);
			$query='ALTER TABLE gereten ADD INDEX transac (transac)';
			$this->db->query($query);
		}

		if(!in_array('proveed',$gcampos)){
			$query='ALTER TABLE gereten ADD COLUMN proveed VARCHAR(5) NULL DEFAULT NULL AFTER transac';
			$this->db->simple_query($query);
			$query='ALTER TABLE gereten ADD INDEX idd (idd)';
			$this->db->simple_query($query);
		}

		$gcampos = $this->db->list_fields('sinv');
		if(!in_array('etiqueta',$gcampos)) {
			$mSQL='ALTER TABLE sinv ADD COLUMN etiqueta CHAR(1) NULL DEFAULT "N" COMMENT "Emitir Etiqueta"';
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('scstrecargo')){
			$mSQL='CREATE TABLE scstrecargo (
				 id        INT(11)   NOT NULL AUTO_INCREMENT,
				 id_scst   INT(11)       NULL DEFAULT NULL,
				 id_gser   INT(11)       NULL DEFAULT NULL,
				 tipo      CHAR(1)       NULL DEFAULT NULL COMMENT "Gasto o Estimacion",
				 aplica    CHAR(1)       NULL DEFAULT NULL COMMENT "Peso o Monto",
				 momento   CHAR(1)       NULL DEFAULT NULL COMMENT "Anterior o Posterior a la compra",
				 base      DECIMAL(12,2) NULL DEFAULT NULL,
				 aplicado  DECIMAL(12,2) NULL DEFAULT NULL,
				 porcen    DECIMAL(6,3)  NULL DEFAULT NULL,
				 nota      TEXT          NULL,
				 usuario   VARCHAR(12)   NULL DEFAULT NULL,
				 estampa   DATE          NULL DEFAULT NULL,
				PRIMARY KEY (id),
				INDEX id_scst_id_gser (id_scst, id_gser)
			)
			COMMENT="Recargs en compras"
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('riva');
		if(!in_array('entrega',  $campos)) $this->db->query('ALTER TABLE riva ADD COLUMN entrega   DATE          NULL DEFAULT NULL');
		if(!in_array('reduiva',  $campos)) $this->db->query('ALTER TABLE riva ADD COLUMN reduiva   DECIMAL(10,2) NULL DEFAULT NULL AFTER `entrega`');
		if(!in_array('rebamonto',$campos)) $this->db->query('ALTER TABLE riva ADD COLUMN rebamonto DECIMAL(15,2) NULL DEFAULT NULL AFTER `reduiva`');

		if(!$this->db->table_exists('lotesmov')){
			$mSQL='
				CREATE TABLE lotesmov (
					codigo   VARCHAR(15) NOT NULL DEFAULT "",
					lote     VARCHAR(12) NOT NULL DEFAULT "",
					origen   VARCHAR(10) NOT NULL,
					alma     VARCHAR(4)  NOT NULL,
					vence    DATE        NOT NULL,
					transac  VARCHAR(8)  NOT NULL,
					id_linea INT(11)     NOT NULL DEFAULT "0",
					cantidad DECIMAL(13,3)   NULL DEFAULT "0.000",
					precio   DECIMAL(17,2)   NULL DEFAULT "0.00",
					id       INT(11)     NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX codigolote (codigo, lote, transac)
				)
				ENGINE=MyISAM;';
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('lotesinv')){
			$mSQL='
				CREATE TABLE lotesinv (
					codigo  VARCHAR(15)   NOT NULL DEFAULT "",
					alma    VARCHAR(4)    NOT NULL DEFAULT "",
					lote    VARCHAR(12)   NOT NULL DEFAULT "",
					vence   DATE          NULL DEFAULT "0000-00-00",
					existen DECIMAL(13,3) NULL DEFAULT "0.00",
					precio  DECIMAL(17,2) NULL DEFAULT "0.00",
					PRIMARY KEY (codigo, alma, lote)
				)
				ENGINE=MyISAM;';
			$this->db->query($mSQL);
		}
		
		//Dolarizacion de factura
		$this->datasis->traevalor('SCSTDOLARIZADA','(S/N)Muestra modulo de compras con campos dolarizados');
		$this->datasis->traevalor('DOLARDECIMAL','CANTIDAD DE DECIMALES EN CAMPOS DOLARIZADOS, MAXIMO 4');
		$this->db->query('UPDATE valores SET valor=if(valor="","S",valor) WHERE nombre="SCSTDOLARIZADA"');

		//Creacion de campos dolarizados en scst
		$campos = $this->db->list_fields('scst');
		if(!in_array('montototd',   $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN montototd   DECIMAL(19,4) NULL COMMENT 'Monto dolar'");
		if(!in_array('montoivad',   $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN montoivad   DECIMAL(19,4) NULL COMMENT 'IVA dolar'");
		if(!in_array('montonetd',   $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN montonetd   DECIMAL(19,4) NULL COMMENT 'Monto neto dolar'");
		if(!in_array('montototrd',  $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN montototrd  DECIMAL(19,4) NULL COMMENT 'Monto dolar'");
		if(!in_array('montoivard',  $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN montoivard  DECIMAL(19,4) NULL COMMENT 'IVA dolar'");
		if(!in_array('montonetrd',  $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN montonetrd  DECIMAL(19,4) NULL COMMENT 'Monto neto dolar'");
		if(!in_array('anticipod',   $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN anticipod   DECIMAL(19,4) NULL COMMENT 'Anticipo dolar'");
		if(!in_array('iniciald',    $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN iniciald    DECIMAL(19,4) NULL COMMENT 'Inicial dolar'");
		if(!in_array('creditod',    $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN creditod    DECIMAL(19,4) NULL COMMENT 'Credito dolar'");
		if(!in_array('fleted',      $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN fleted      DECIMAL(19,4) NULL COMMENT 'Flete dolar'");
		if(!in_array('retend',      $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN retend      DECIMAL(19,4) NULL COMMENT 'Retencion dolar'");
		if(!in_array('ppagod',      $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN ppagod      DECIMAL(19,4) NULL COMMENT 'Pronto pago dolar'");
		if(!in_array('apagard',     $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN apagard     DECIMAL(19,4) NULL COMMENT 'A pagar dolar'");
		if(!in_array('exentod',     $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN exentod     DECIMAL(19,4) NULL COMMENT 'Exento dolar'");
		if(!in_array('tasad',     	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN tasad       DECIMAL(19,4) NULL COMMENT 'Tasa dolar'");
		if(!in_array('reteivad',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN reteivad    DECIMAL(19,4) NULL COMMENT 'Retencion IVA dolar'");
		if(!in_array('montasad',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN montasad    DECIMAL(19,4) NULL COMMENT 'Montasa dolar'");
		if(!in_array('monredud',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN monredud    DECIMAL(19,4) NULL COMMENT 'Montasa dolar'");
		if(!in_array('monadicd',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN monadicd    DECIMAL(19,4) NULL COMMENT 'Montasa adicional dolar'");
		if(!in_array('cexentod',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN cexentod    DECIMAL(19,4) NULL COMMENT 'Exento dolar'");
		if(!in_array('cgenerad',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN cgenerad    DECIMAL(19,4) NULL COMMENT 'Generado dolar'");
		if(!in_array('civagend',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN civagend    DECIMAL(19,4) NULL COMMENT 'IVA dolar'");
		if(!in_array('creducid',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN creducid    DECIMAL(19,4) NULL COMMENT 'Redicida dolar'");
		if(!in_array('civaredd',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN civaredd    DECIMAL(19,4) NULL COMMENT 'IVA dolar'");
		if(!in_array('cadiciod',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN cadiciod    DECIMAL(19,4) NULL COMMENT 'Adicional dolar'");
		if(!in_array('civaadid',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN civaadid    DECIMAL(19,4) NULL COMMENT 'IVA adicional dolar'");
		if(!in_array('cstotald',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN cstotald    DECIMAL(19,4) NULL COMMENT 'Subtotal dolar'");
		if(!in_array('ctotald',   	$campos)) $this->db->query("ALTER TABLE scst ADD COLUMN ctotald     DECIMAL(19,4) NULL COMMENT 'Total dolar'");
		if(!in_array('cimpuestod',  $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN cimpuestod  DECIMAL(19,4) NULL COMMENT 'Impuesto dolar'");
		if(!in_array('crebamontod', $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN crebamontod DECIMAL(19,4) NULL COMMENT 'Crebamonto dolar'");
		if(!in_array('rebamontod',  $campos)) $this->db->query("ALTER TABLE scst ADD COLUMN rebamontod  DECIMAL(19,4) NULL COMMENT 'Rebamonto dolar'");
		
		//Creacion de campos dolarizados en itscst
		$campos = $this->db->list_fields('itscst');
		if(!in_array('costod',   	$campos)) $this->db->query("ALTER TABLE itscst ADD COLUMN costod      DECIMAL(19,4) NULL DEFAULT '0.00' COMMENT 'Costo dolar'");
		if(!in_array('imported',   	$campos)) $this->db->query("ALTER TABLE itscst ADD COLUMN imported    DECIMAL(19,4) NULL DEFAULT '0.00' COMMENT 'Importe dolar'");
		if(!in_array('montoivad',  	$campos)) $this->db->query("ALTER TABLE itscst ADD COLUMN montoivad   DECIMAL(19,4) NULL DEFAULT '0.00' COMMENT 'IVA dolar'");
		if(!in_array('ultimod',  	$campos)) $this->db->query("ALTER TABLE itscst ADD COLUMN ultimod     DECIMAL(19,4) NULL DEFAULT '0.00' COMMENT 'Costo ultimo dolar'");
		if(!in_array('preciod1',  	$campos)) $this->db->query("ALTER TABLE itscst ADD COLUMN preciod1    DECIMAL(19,4) NULL DEFAULT '0.00' COMMENT 'Precio1 dolar'");
		if(!in_array('preciod2',  	$campos)) $this->db->query("ALTER TABLE itscst ADD COLUMN preciod2    DECIMAL(19,4) NULL DEFAULT '0.00' COMMENT 'Precio2 dolar'");
		if(!in_array('preciod3',  	$campos)) $this->db->query("ALTER TABLE itscst ADD COLUMN preciod3    DECIMAL(19,4) NULL DEFAULT '0.00' COMMENT 'Precio3 dolar'");
		if(!in_array('preciod4',  	$campos)) $this->db->query("ALTER TABLE itscst ADD COLUMN preciod4    DECIMAL(19,4) NULL DEFAULT '0.00' COMMENT 'Precio4 dolar'");
		if(!in_array('costord',  	$campos)) $this->db->query("ALTER TABLE itscst ADD COLUMN costord     DECIMAL(19,4) NULL DEFAULT '0.00' COMMENT 'Costor dolar'");
		if(!in_array('importerd',  	$campos)) $this->db->query("ALTER TABLE itscst ADD COLUMN importerd   DECIMAL(19,4) NULL DEFAULT '0.00' COMMENT 'Importer dolar'");
		
		//Creacion de campos dolarizados en sprm
		$campos = $this->db->list_fields('sprm');
		if(!in_array('cdolar',      $campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN cdolar      DECIMAL(17,2) NULL DEFAULT "0.00" COMMENT "Cambio en USD asignado"');
		if(!in_array('montod',   	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN montod      DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Monto dolar"');
		if(!in_array('impuestod',  	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN impuestod   DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Impuesto dolar"');
		if(!in_array('abonosd',  	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN abonosd     DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Abonos dolar"');
		if(!in_array('ppagod',  	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN ppagod      DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Ppago dolar"');
		if(!in_array('reteivad',  	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN reteivad    DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Retencion IVA dolar"');
		if(!in_array('noabonabled',	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN noabonabled DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "No abonable dolar"');
		if(!in_array('montasad',	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN montasad    DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "No abonable dolar"');
		if(!in_array('monredud',	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN monredud    DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Reducida dolar"');
		if(!in_array('monadicd',	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN monadicd    DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Adicional dolar"');
		if(!in_array('tasad',		$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN tasad       DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Tasa dolar"');
		if(!in_array('reducidad',	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN reducidad   DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Reducida dolar"');
		if(!in_array('sobretasad',	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN sobretasad  DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Sobre tasa dolar"');
		if(!in_array('exentod',		$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN exentod     DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Sobre tasa dolar"');
		if(!in_array('preabonod',	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN preabonod   DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Preabono dolar"');
		if(!in_array('preppagod',	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN preppagod   DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Prepago dolar"');
		if(!in_array('reduivad',	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN reduivad    DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "ReduIVA dolar"');
		if(!in_array('rebamontod',	$campos)) $this->db->query('ALTER TABLE sprm ADD COLUMN rebamontod  DECIMAL(19,4) NULL DEFAULT "0.00" COMMENT "Rebamonto dolar"');
		
		//Creacion de campos dolarizados en gereten
		$campos = $this->db->list_fields('gereten');
		if(!in_array('based',  	    $campos)) $this->db->query("ALTER TABLE gereten ADD COLUMN based       DECIMAL(19,4) NULL COMMENT 'Base dolar'");
		if(!in_array('montod',  	$campos)) $this->db->query("ALTER TABLE gereten ADD COLUMN montod      DECIMAL(19,4) NULL COMMENT 'Monto dolar'");
		
		//Creacion de campos dolarizados en itppro
		$campos = $this->db->list_fields('itppro');
		if(!in_array('montod',      $campos)) $this->db->query("ALTER TABLE itppro ADD COLUMN montod      DECIMAL(19,4) NULL COMMENT 'Monto dolar'");
		if(!in_array('abonod',      $campos)) $this->db->query("ALTER TABLE itppro ADD COLUMN abonod      DECIMAL(19,4) NULL COMMENT 'Abono dolar'");

	}
}
