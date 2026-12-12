<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Stra extends Controller {
	var $mModulo = 'STRA';
	var $titp    = 'Transferencias de Inventario';
	var $tits    = 'Transferencias de Inventario';
	var $url     = 'inventario/stra/';
	var $chrepetidos=array();
	var $genesal=true;

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'STRA', $ventana=0 );
		$this->chrepetidos=array();
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 165, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$grid->setUrlput(site_url($this->url.'setdata/'));

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'boton1','img'=>'assets/default/images/print.png','alt'=> 'Imprimir transferencia', 'label'=>'Reimprimir'));

		if($this->datasis->sidapuede('STRAOTR', 'STRARMA()')){
			$grid->wbotonadd(array('id'=>'brma'  ,'img'=>'images/caja-cerrada.png','alt'=> 'Movimiento por RMA', 'label'=>'Traslado por RMA'));
		}

		if($this->datasis->sidapuede('STRA','INCLUIR%' )){
			$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM caub WHERE ubica='PROD'"));
			if($cana>0){
				$grid->wbotonadd(array('id'=>'bprodu','img'=>'images/caja-cerrada.png','alt'=> 'Cargar Produccion' , 'label'=>'Cargar Produccion'));
			}

			$grid->wbotonadd(array('id'=>'btmas' ,'img'=>'images/caja-cerrada.png','alt'=> 'Transferencias por Lotes', 'label'=>'Transf X Lote'));
			$grid->wbotonadd(array('id'=>'bexhi' ,'img'=>'images/caja-cerrada.png','alt'=> 'Reabastecer Exhibidores',  'label'=>'Exhibidores'));

			$hap = $this->datasis->dameval('SELECT COUNT(*) FROM caub WHERE ptransfer > 0');
			if ($hap){
				$grid->wbotonadd(array('id'=>'bvacia','img'=>'images/caja-cerrada.png','alt'=> 'Transferir todo el almacen',  'label'=>'Vaciar Almacen'));
				$grid->wbotonadd(array('id'=>'btrans','img'=>'images/caja-cerrada.png','alt'=> 'Distribuir segun %',  'label'=>'Distribuir'));
			}
		}

		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita', 'title'=>'Agregar Transferencia'),
			array('id'=>'fshow' , 'title'=>'Ver Transferencia'),
			array('id'=>'fmass' , 'title'=>'Transferencia en Lote')
		);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		//$param['EastPanel']  = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('STRA', 'JQ');
		$param['otros']        = $this->datasis->otros('STRA', 'JQ');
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
	// Funciones de los Botones
	//
	function bodyscript( $grid0 ){

		$btguardar ='
			"Guardar": function() {
				if($("#scliexp").dialog( "isOpen" )===true) {
					$("#scliexp").dialog("close");
				}
				var murl = $("#df1").attr("action");
				$.ajax({
					type: "POST", dataType: "html", async: false,
					url: murl,
					data: $("#df1").serialize(),
					success: function(r,s,x){
						try{
							var json = JSON.parse(r);
							if (json.status == "A"){
								$( "#fedita" ).dialog( "close" );
								grid.trigger("reloadGrid");
								impstra(id);
								return true;
							} else {
								alert(json.mensaje);
							}
						} catch(e) { $("#fedita").html(r);}
					}
				})
			},
		';

		$btduplicar = '
			"Duplicar": function() {
				if($("#scliexp").dialog( "isOpen" )===true) {
					$("#scliexp").dialog("close");
				}
				var bValid = true;
				var murl = $("#df1").attr("action");
				var m = 0;
				murl = murl.replace("update","insert");
				m = murl.indexOf("insert")+6;
				if ( m > 6){murl = murl.substring(0,m);}
				$.ajax({
					type: "POST", dataType: "html", async: false,
					url: murl,
					data: $("#df1").serialize(),
					success: function(r,s,x){
						try{
							var json = JSON.parse(r);
							if (json.status == "A"){
								$( "#fedita" ).dialog( "close" );
								grid.trigger("reloadGrid");
								impstra(id);
								return true;
							} else {
								alert(json.mensaje);
							}
						}catch(e){
							$("#fedita").html(r);
						}
					}
				})
			},
		';

		$btcancelar = '
		"Cancelar": function() {
				$("#fedita").html("");
				$( this ).dialog( "close" );
			}
		';

		$btcerrar = '
			close: function() {
				if($("#scliexp").dialog( "isOpen" )===true) {
					$("#scliexp").dialog("close");
				}
				$("#fedita").html("");
			}
		';


		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Transacci&oacute;n invalida</h1>");
			}
		};';


		$bodyscript .= '
		function straadd() {
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var favo = "N";
			var ruta = "'.site_url('inventario/stra/dataedit/create').'";
			var grid = $("#newapi'.$grid0.'");

			if( id ){
				if ( confirm("Duplicar Transferencia?") ){
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					favo = "S";
					ruta = "'.site_url('inventario/stra/dataedit/modify/').'/"+id;
				}
			}

			$.post(ruta,
			function(data){
				if (favo == "N"){  // Guardar y Cancelar
					$("#fedita").dialog({
						buttons: {
							'.$btguardar.'
							'.$btcancelar.'
						},
						'.$btcerrar.'
					});
				} else { // Solo Duplicar
					$("#fedita").dialog({
						buttons: {
							'.$btduplicar.'
							'.$btcancelar.'
						},
						'.$btcerrar.'
					});
				};
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};
		';

		$bodyscript .= '
		function strashow() {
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

		//Borrar
		$bodyscript .= '
		function stradel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Registro eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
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


		$bodyscript .= '
		function straedit() {
			$.prompt("No se pueden modificar, debe hacer un reverso!");
		};';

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
			';

		$bodyscript .= '
		$("#brma").click( function(){
			$.post("'.site_url('inventario/stra/dataeditrma/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			});
		});';

		// Ventas a Produccion
		$desde = date('d/m/Y');
		$hasta = date('d/m/Y');

		$bodyscript .= '
		$("#bprodu").click(function(){
			var mcome1 = "<h1>Generar produccion desde la Venta</h1>"+
				"<table align=\'center\'>"+
				"<tr><td style=\'font-weight: bold;\'>Fecha desde: </td><td><input id=\'mdesde\' name=\'mdesde\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr>"+
				"<tr><td style=\'font-weight: bold;\'>hasta:  </td><td><input id=\'mhasta\' name=\'mhasta\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr>"+
				"</table>";

			var mgene = {
			state0: {
				html: mcome1,
				buttons: { Cancelar: false, Aceptar: true },
				focus: 1,
				submit:function(e,v,m,f){
					if(v){
						e.preventDefault();
						$.ajax({
							url: \''.site_url('inventario/stra/creaprod/insert').'\',
							global: false,
							type: "POST",
							data: ({ desde: f.mdesde, hasta: f.mhasta} ),
							dataType: "text",
							async: false,
							success: function(sino) {
								var json = JSON.parse(sino);
								if (json.status == "A") {
									grid.trigger("reloadGrid");
									$.prompt.goToState("state1");
								} else {
									$.prompt.close();
								}
							},
							error: function(h,t,e) { alert("Error.. ",e) }
						});
						return false;
					}
				}
			},
			state1: {
				html:"<h1>Transferencia de produccion creada!</h1>",
				buttons: { Salir: 0 },
				focus: 1,
				submit:function(e,v,m,f){
					e.preventDefault();
					$.prompt.close();
				}}
			};
			$.prompt(mgene);
			$("#mdesde").datepicker({dateFormat:"dd/mm/yy"});
			$("#mhasta").datepicker({dateFormat:"dd/mm/yy"});
		});';

		$bodyscript .= '
		$("#btmas").click( function(){
			$.post("'.site_url('inventario/stra/stramas/create').'",
			function(data){
				$("#fmass").html(data);
				$("#fmass").dialog( { title:"Transferencias masivas", width: 790, height: 500 } );
				$("#fmass").dialog( "open" );
			});
		});';

		//Para mover inventario sin que pase por compras o ventas
		$adicional = $this->datasis->traevalor('CAUBNEGRO','Permite usar un almacen de gasto para agregar y quitar productos');
		$mSQL   = "
			SELECT ubica, concat(ubica,' ',ubides) nombre FROM caub 
			WHERE gasto='N'"; 
		if ( $adicional != '') $mSQL .= " OR ubica = ".$this->db->escape($adicional);
		$mSQL   .= " ORDER BY ubica ";

		$envia  = $this->datasis->llenaopciones($mSQL, true, 'menvia');
		$envia = str_replace('"',"'",$envia);

		$mSQL   = "
			SELECT ubica, concat(ubica,' ',ubides) nombre FROM caub 
			WHERE gasto='N' ";
		if ( $adicional != '') $mSQL .= " OR ubica = ".$this->db->escape($adicional);
		$mSQL   .= " ORDER BY ubica ";

		$recibe = $this->datasis->llenaopciones($mSQL, false, 'mrecibe');
		$recibe = str_replace('"',"'",$recibe);

		$bodyscript .= '
		$("#bexhi").click( function(){
				$.prompt( "<h1>Transferencia para surtir exhibidores:</h1><center><table><tr><td>Exhibidor que recibe</td><td>'.$recibe.'</td></tr><tr><td>Almacen que envia:</td><td>'.$envia.'</td></tr><tr><td>Descripcion</td><td><input type=\'text\' id=\'mdesca\' name=\'mdesca\' value=\'\' size=\'27\' ></td></tr></table></center>",
				{
					buttons: { Continuar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							window.open(\''.site_url('inventario/stra/exhsurtir').'/\'+f.menvia+\'/\'+f.mrecibe+\'/\'+encodeURI(f.mdesca), \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}
					}
				});
		});';

		$mSQL   = "SELECT ubica, concat(ubica,' ',ubides) nombre FROM caub WHERE gasto='N' AND ptransfer>0 ";
		$mSQL   .= " UNION ALL SELECT 'TODOS' ubica, 'TODOS' nombre  ORDER BY ubica";
		
		$envia  = $this->datasis->llenaopciones($mSQL, false, 'menvia');
		$envia = str_replace('"',"'",$envia);

		$mSQL   = "SELECT ubica, concat(ubica,' ',ubides) nombre FROM caub WHERE gasto='N' AND ptransfer=0 ORDER BY ubica";
		$recibe = $this->datasis->llenaopciones($mSQL, false, 'mrecibe');
		$recibe = str_replace('"',"'",$recibe);
		
		$bodyscript .= '
		$("#bvacia").click( function(){
				$.prompt( "<h1>Enviar toda la existencia de un almacen a otro:</h1><center><table><tr><td>Almacen que recibe</td><td>'.$recibe.'</td></tr><tr><td>Almacen que se vacia</td><td>'.$envia.'</td></tr><tr><td>Descripcion</td><td><input type=\'text\' id=\'mdesca\' name=\'mdesca\' value=\'\' size=\'27\' ></td></tr></table></center>",
				{
					buttons: { Vaciar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							$.post("'.site_url('inventario/stra/vacialma/insert').'",
							{ envia:f.menvia, recibe:f.mrecibe, desca: f.mdesca },
							function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							})
						}
					}
				});
		});';

		$bodyscript .= '
		$("#btrans").click( function(){
				$.prompt( "<h1>Distribuye la existencia de un almacen en otros segun el % de traslado:</h1><center><table><tr><td>Almacen que envia</td><td>'.$recibe.'</td></tr><tr><td>Descripcion</td><td><input type=\'text\' id=\'mdesca\' name=\'mdesca\' value=\'\' size=\'27\' ></td></tr></table></center>",
				{
					buttons: { Distribuir: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							$.post("'.site_url('inventario/stra/distribu/insert').'",
							{ envia:f.mrecibe, desca: f.mdesca },
							function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							})
						}
					}
				});
		});';

		$bodyscript .= '
		$("#boton1").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				impstra(id);
			} else {
				$.prompt("<h1>Por favor Seleccione una tranferencia</h1>");
			}
		});';

		$bodyscript .= '
		function impstra(id){
			$.prompt("<h1>Formato de Salida</h1>",{
				buttons: { PDF: 1, Texto: 2 },
				submit: function(e,v,m,f){
					if(v == 1){
						window.open(\''.site_url('formatos/ver/STRA').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
					} else {
						window.open(\''.site_url('formatos/descargartxt/STRA').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');

					}
				}
			});
		};';


		$bodyscript .= '
		$("#fmass").dialog({
			autoOpen: false, height: 500, width: 700, modal: true, closeOnEscape: false,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
					$.ajax({
						type: "POST", dataType: "text", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							act=valida();
							if(act){
								try{
									var json = JSON.parse(r);
									if (json.status == "A"){
										$( "#fmass" ).dialog( "close" );
										grid.trigger("reloadGrid");
										return true;
									}else{
										var caub="";
										apprise(json.mensaje);
										for(var ele in json.caub){
											caub=json.caub[ele];
											if($("#c"+caub).is(":checked")){
												$("#c"+caub).click();
												$("#c"+caub).prop("checked", false);
											}
										}
									}
								}catch(e){
									$("#fedita").html(r);
								}
							}else{
								apprise("No hay cantidad suficiente para algunos productos");
							}
						}
					})
				},
				"Cancelar": function() {
					$("#fmass").html("");
					$(this).dialog("close");
				}
			},
			close: function() {
				$("#fmass").html("");
				allFields.val( "" ).removeClass( "ui-state-error" );
			}
		});';


		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 700, modal: true, closeOnEscape: false,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
					$.ajax({
						type: "POST", dataType: "text", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									impstra(id);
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
				autoOpen: false, height: 500, width: 700, modal: true,
				buttons: {
					"Aceptar": function() {
						$("#fshow").html("");
						$(this).dialog( "close" );
					},
				},
				close: function() {
					$("#fshow").html("");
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
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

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


		$grid->addField('envia');
		$grid->label('Env&iacute;a');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('recibe');
		$grid->label('Recibe');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));

		$grid->addField('cliente');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('observ1');
		$grid->label('Observaciones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('observ2');
		$grid->label('Observaciones 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('totalg');
		$grid->label('Monto total');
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


		$grid->addField('gasto');
		$grid->label('Gasto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('ordp');
		$grid->label('O.Prod.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('esta');
		$grid->label('Estaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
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
			'hidden'   => 'true',
			'align'    => "'center'",
			'width'    => 60,
			'editable' => 'false',
			'search'   => 'false',
			'hidden'   => 'true'
		));

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('192');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('STRA','INCLUIR%' ));
		$grid->setEdit(   false );  //  $this->datasis->sidapuede('STRA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('STRA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('STRA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: straadd,editfunc: straedit,viewfunc: strashow, delfunc: stradel');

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
		$mWHERE = $grid->geneTopWhere('stra');

		$response   = $grid->getData('stra', array(array()), array(), false, $mWHERE, 'fecha desc, numero', 'desc' );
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
		$mcodp  = "numero";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);

		if($oper == 'edit'){
			$numero = $data['numero'];
			unset($data['numero']);
			$this->db->where("id", $id);
			$this->db->update('stra', $data);
			logusu('STRA',"Transferencias  ".$numero." MODIFICADO");
			echo "Transferencia Modificada";
		} elseif ($oper == 'del'){
			$numero = $this->datasis->dameval('SELECT numero FROM stra WHERE id='.$id);
			//Borra la Transferencia
			$this->db->where("id", $id);
			$this->db->delete('stra');
			//Borra los Items
			$this->db->query("DELETE FROM itstra WHERE numero=".$this->db->escape($numero));


			echo "Transferencia Eliminada";
		};

	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));

		$grid->addField('cantidad');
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

		$grid->addField('anteri');
		$grid->label('Anterior');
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

		$grid->showpager( true );
		$grid->setWidth('');
		$grid->setHeight('140');
		$grid->setfilterToolbar( false );
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd( false );    // $this->datasis->sidapuede('ITSTRA','INCLUIR%' ));
		$grid->setEdit(false );    // $this->datasis->sidapuede('ITSTRA','MODIFICA%'));
		$grid->setDelete(false );  // $this->datasis->sidapuede('ITSTRA','BORR_REG%'));
		$grid->setSearch( false ); // $this->datasis->sidapuede('ITSTRA','BUSQUEDA%'));
		$grid->setRowNum(9000);
		$grid->setShrinkToFit('false');

		//$grid->setBarOptions("\t\taddfunc: itstraadd,\n\t\teditfunc: itstraedit");

		#Set url
		//$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if($deployed){
			return $grid->deploy();
		} else {
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdatait($id = 0){
		if($id == 0){
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM stra');
		}
		$dbid = intval($id);
		if(empty($id)) return '';
		$numero   = $this->datasis->dameval("SELECT numero FROM stra WHERE id=${dbid}");
		$dbnumero = $this->db->escape($numero);

		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itstra');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itstra WHERE numero=${dbnumero} ${orderby}";
		$response= $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	//******************************************************************
	function setDatait(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = 'codigo';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'Deshabilitado';
		} elseif($oper == 'edit') {
			echo 'Deshabilitado';
		} elseif($oper == 'del') {
			echo 'Deshabilitado';
		}
	}

	function _post_update($do){
		$envia  = $do->get('envia');
		$recibe = $do->get('recibe');
		$fecha  = $do->get('fecha');
		$codigo = $do->get('numero');
		$cana   = $do->count_rel('itstra');

		logusu('stra',"Transferencia ${codigo} MODIFICADA, Envia: ${envia}, Recibe: ${recibe}, Fecha: ${fecha}, Renglones: ${cana}");
	}

	function _post_delete($do){
		$this->_post_insert($do,'ELIMINADO');
	}

	//******************************************************************
	//
	//
	function dataedit( $status='', $id='' ){
		$this->rapyd->load('dataobject','datadetails');
		$modbus=array(
			'tabla'    => 'sinv',
			'columnas' => array(
				'codigo'  => 'C&oacute;digo',
				'descrip' => 'Descripci&oacute;n',
				'precio1' => 'Precio 1',
				'precio2' => 'Precio 2',
				'precio3' => 'Precio 3',
				'existen' => 'Existencia',
				'peso'=>'Peso'
			),
			'filtro'  =>array('codigo' => 'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar'=>array('codigo' => 'codigo_<#i#>','descrip'=>'descrip_<#i#>'),
			'where'   =>'activo = "S" AND tipo="Articulo"',
			'script'  =>array('post_modbus("<#i#>")'),
			'p_uri'   =>array(4 => '<#i#>'),
			'titulo'  =>'Busqueda de producto en inventario');
		$btn=$this->datasis->p_modbus($modbus,'<#i#>');

		$script='
		function post_add_itstra(id){
			$("#cantidad_"+id).numeric(".");
			return true;
		}';

		$do = new DataObject('stra');
		$do->rel_one_to_many('itstra', 'itstra', 'numero');
		//$do->rel_pointer('itstra','sinv','itstra.codigo=sinv.codigo','sinv.descrip as sinvdescrip');

		if($status=='create' && !empty($id)){
			$do->load($id);
		}

		$edit = new DataDetails('Transferencia', $do);
		$edit->set_rel_title('itstra','Producto <#o#>');
		$edit->on_save_redirect=false;

		$edit->script($script,'create');
		$edit->script($script,'modify');

		$edit->pre_process('insert' ,'_pre_insert');
		$edit->pre_process('update' ,'_pre_update');
		$edit->pre_process('delete' ,'_pre_delete');
		$edit->post_process('insert','_post_insert');
		$edit->post_process('delete','_post_delete');
		$edit->post_process('update','_post_update');

		$edit->numero= new inputField('N&uacute;mero', 'numero');
		$edit->numero->mode='autohide';
		$edit->numero->size=10;
		$edit->numero->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when=array('show','modify');

		$edit->fecha = new  dateonlyField('Fecha', 'fecha');
		$edit->fecha->rule='required|chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size =12;

		$ww='';
		if($edit->_status != 'show'){
			$stragas = $this->datasis->traevalor('STRAGAS','Permitir transferencias a almacenes de gastos');
			if($stragas=='N') $ww =' AND gasto<>"S" ';
		}

		$edit->envia = new dropdownField('Env&iacute;a', 'envia');
		$edit->envia->option('','Seleccionar');
		$edit->envia->options('SELECT ubica, CONCAT(ubides," (",ubica,")") FROM caub WHERE invfis<>"S" '.$ww.' ORDER BY ubides');
		$edit->envia->rule ='required|callback_chalma';
		$edit->envia->style='width:230px;';

		$edit->recibe = new dropdownField('Recibe', 'recibe');
		$edit->recibe->option('','Seleccionar');
		$edit->recibe->options('SELECT ubica, CONCAT(ubides," (",ubica,")") FROM caub WHERE invfis<>"S" '.$ww.' ORDER BY ubides');
		$edit->recibe->rule ='required|callback_chrecibe|callback_chalma';
		$edit->recibe->style='width:230px;';

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='max_length[60]|trim';
		$edit->cliente->size =32;
		$edit->cliente->maxlength =30;

		$edit->observ1 = new textareaField('Observaciones','observ1');
		$edit->observ1->cols = 50;
		$edit->observ1->rows = 4;
		$edit->observ1->style='width:100%;';
		
		$edit->ordp= new inputField('O. Prod', 'ordp');
		$edit->ordp->mode='autohide';
		$edit->ordp->size=10;
		$edit->ordp->when=array('show','modify');


		//**************************************************************
		// Comienza el Detalle
		$edit->codigo = new inputField('C&oacute;digo <#o#>', 'codigo_<#i#>');
		$edit->codigo->db_name='codigo';
		$edit->codigo->append($btn);
		$edit->codigo->rule = 'callback_chrepe|trim|required';
		$edit->codigo->rel_id='itstra';
		$edit->codigo->maxlength=15;
		$edit->codigo->size     =15;

		$edit->descrip = new inputField('Descripci&oacute;n', 'descrip_<#i#>');
		$edit->descrip->db_name  = 'descrip';
		$edit->descrip->rel_id   = 'itstra';
		$edit->descrip->type     = 'inputhidden';
		$edit->descrip->maxlength= 45;
		$edit->descrip->size     = 40;

		$edit->cantidad = new inputField('Cantidad', 'cantidad_<#i#>');
		$edit->cantidad->db_name  ='cantidad';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->rel_id   ='itstra';
		$edit->cantidad->rule     ='numeric|callback_chcananeg[<#i#>]|mayorcero|required';
		$edit->cantidad->maxlength=10;
		$edit->cantidad->autocomplete=false;
		$edit->cantidad->size     =10;

		$edit->lote = new inputField('Lote', 'lote_<#i#>');
		$edit->lote->db_name  ='lote';
		$edit->lote->rel_id   ='itstra';
		$edit->cantidad->rule ='callback_chloteex[<#i#>]required';
		$edit->lote->maxlength=10;
		$edit->lote->size     =10;

		//Fin del detalle

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd')  , date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'    ,date('H:i:s'), date('H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		//$edit->buttons('save', 'undo', 'add','back','add_rel');

		$edit->on_save_redirect=false;
		$edit->build();

		if($this->genesal){
			if($edit->on_success()){
				$rt=array(
					'status' =>'A',
					'mensaje'=>'Registro guardado',
					'pk'     =>$edit->_dataobject->pk
				);
				echo json_encode($rt);
				return true;
			}

			if($edit->on_error()){
				$rt=array(
					'status' =>'B',
					'mensaje'=>preg_replace('/<[^>]*>/', '', $edit->error_string),
					'pk'     =>$edit->_dataobject->pk
				);
				echo json_encode($rt);
				return false;
			}

			if($edit->on_show()){
				$conten['form'] =& $edit;
				$data['content'] = $this->load->view('view_stra', $conten, false);
			}
		} else {
			if($edit->on_success()){
				$rt= 'Transferencia Guardada';
			}elseif($edit->on_error()){
				$rt= html_entity_decode(preg_replace('/<[^>]*>/', '', $edit->error_string));
			}else{
				$rt= 'Error en la tranasferencia';
			}
			return $rt;
		}
	}

	function dataeditrma(){
		$this->rapyd->load('dataobject','datadetails');
		$modbus=array(
			'tabla'   =>'sinv',
			'columnas'=>array(
				'codigo'  => 'C&oacute;digo',
				'descrip' => 'Descripci&oacute;n',
				'precio1' => 'Precio 1',
				'precio2' => 'Precio 2',
				'precio3' => 'Precio 3',
				'existen' => 'Existencia',
				'peso'    => 'Peso'),
			'filtro'  =>array('codigo' =>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar'=>array('codigo'=>'codigo_<#i#>','descrip'=>'descrip_<#i#>'),
			'where'   =>'activo = "S" AND tipo="Articulo"',
			'script'  =>array('post_modbus("<#i#>")'),
			'p_uri'=>array(4=>'<#i#>'),
			'titulo'  =>'Busqueda de producto en inventario');
		$btn=$this->datasis->p_modbus($modbus,'<#i#>');

		$script="
		function post_add_itstra(id){
			$('#cantidad_'+id).numeric('.');
			return true;
		}";

		$do = new DataObject('stra');
		$do->pointer('sprv' ,'sprv.proveed=stra.proveed','sprv.nombre AS sprvnombre','left');
		$do->rel_one_to_many('itstra', 'itstra', 'numero');
		//$do->rel_pointer('itstra','sinv','itstra.codigo=sinv.codigo','sinv.descrip as sinvdescrip');

		$edit = new DataDetails('Transferencia', $do);
		//$edit->back_url = $this->back_dataedit;
		$edit->set_rel_title('itstra','Producto <#o#>');

		$edit->script($script,'create');
		$edit->script($script,'modify');

		$edit->pre_process('insert','_pre_insert');
		$edit->pre_process('update','_pre_update');
		$edit->pre_process('delete','_pre_delete');
		$edit->post_process('insert','_post_insert');

		$edit->numero= new inputField('N&uacute;mero', 'numero');
		$edit->numero->mode='autohide';
		$edit->numero->size=10;
		$edit->numero->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when=array('show','modify');

		$edit->proveed = new inputField('Proveedor', 'proveed');
		$edit->proveed->rule     = 'trim|required|existesprv';
		$edit->proveed->size     = 8;
		$edit->proveed->autocomplete=false;
		$edit->proveed->rule     = 'required';

		$edit->nombre = new inputField('', 'sprvnombre');
		$edit->nombre->db_name  = 'sprvnombre';
		$edit->nombre->pointer  = true;
		$edit->nombre->type     = 'inputhidden';
		$edit->nombre->rule     = 'required';

		$edit->fecha = new  dateonlyField('Fecha', 'fecha');
		$edit->fecha->rule='required|chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size =14;

		$edit->envia = new dropdownField('Env&iacute;a', 'envia');
		$edit->envia->option('','Seleccionar');
		$edit->envia->options('SELECT ubica, CONCAT(ubides," (",ubica,")") FROM caub WHERE invfis<>"S" ORDER BY ubides');
		$edit->envia->rule ='required|callback_crma';
		$edit->envia->style='width:180px;';

		$edit->recibe = new dropdownField('Recibe', 'recibe');
		$edit->recibe->option('','Seleccionar');
		$edit->recibe->options('SELECT ubica, CONCAT(ubides," (",ubica,")") FROM caub WHERE invfis<>"S" ORDER BY ubides');
		$edit->recibe->rule ='required|callback_chrecibe|callback_crma';
		$edit->recibe->style='width:180px;';

		$edit->condiciones = new textareaField('Condiciones:','condiciones');
		$edit->condiciones->rule  = 'trim|required';
		$edit->condiciones->style = 'width:98%;';
		$edit->condiciones->cols = 70;
		$edit->condiciones->rows = 3;

		//**************************************************************
		// Comienza el Detalle
		$edit->codigo = new inputField('C&oacute;digo <#o#>', 'codigo_<#i#>');
		$edit->codigo->db_name='codigo';
		$edit->codigo->append($btn);
		$edit->codigo->rule = 'trim|required';
		$edit->codigo->rel_id='itstra';
		$edit->codigo->maxlength=15;
		$edit->codigo->size     =15;

		$edit->descrip = new inputField('Descripci&oacute;n', 'descrip_<#i#>');
		$edit->descrip->db_name  = 'descrip';
		$edit->descrip->rel_id   = 'itstra';
		$edit->descrip->type     = 'inputhidden';
		$edit->descrip->maxlength= 45;
		$edit->descrip->size     = 40;

		$edit->cantidad = new inputField('Cantidad', 'cantidad_<#i#>');
		$edit->cantidad->db_name  ='cantidad';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->rel_id   ='itstra';
		$edit->cantidad->rule     ='numeric|callback_chcananeg[<#i#>]|mayorcero|required';
		$edit->cantidad->maxlength=10;
		$edit->cantidad->autocomplete=false;
		$edit->cantidad->size     =10;
		//Fin del detalle

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		//$edit->buttons('save', 'undo', 'add','back','add_rel');

		if($this->genesal){
			$edit->on_save_redirect=false;
			$edit->build();

			if($edit->on_success()){
				$rt=array(
						'status' =>'A',
						'mensaje'=>'Registro guardado',
						'pk'     =>$edit->_dataobject->pk
					);

				echo json_encode($rt);
			}else{
				$conten['form']  =& $edit;
				$data['content'] = $this->load->view('view_strarma', $conten, false);
			}
		}else{
			$edit->on_save_redirect=false;
			$edit->build();
			if($edit->on_success()){
				$rt= 'Transferencia Guardada';
			}elseif($edit->on_error()){
				$rt= html_entity_decode(preg_replace('/<[^>]*>/', '', $edit->error_string));
			}
			return $rt;
		}
	}


	//******************************************************************
	//  Aparta Mercancia en Ordenes de Produccion
	//
	function dataeditordp($numero,$esta){
		if(!isset($_POST['codigo_0'])){
			//SELECT c.codigo
			//,COALESCE(b.cantidad*IF(tipoordp='E',-1,1),0) AS tracana
			//,c.cantidad
			//FROM stra AS a
			//JOIN itstra AS b ON a.numero=b.numero
			//RIGHT JOIN ordpitem AS c ON a.ordp=c.numero AND b.codigo=c.codigo
			//WHERE c.numero='00000019'
		}
		$id_ordp=$this->datasis->dameval('SELECT id FROM ordp WHERE numero='.$this->db->escape($numero));
		$this->back_dataedit='inventario/ordp/dataedit/show/'.$id_ordp;
		$this->rapyd->load('dataobject','datadetails');
		$modbus=array(
			'tabla'   =>'sinv',
			'columnas'=>array(
				'codigo' =>'C&oacute;digo',
				'descrip'=>'Descripci&oacute;n',
				'precio1'=>'Precio 1',
				'precio2'=>'Precio 2',
				'precio3'=>'Precio 3',
				'existen'=>'Existencia',
				'peso'=>'Peso'),
			'filtro'  =>array('codigo' =>'C&oacute;digo','descrip'=>'Descripci&oacute;n'),
			'retornar'=>array('codigo'=>'codigo_<#i#>','descrip'=>'descrip_<#i#>'),
			'where'   =>'activo = "S" AND tipo="Articulo"',
			'script'  =>array('post_modbus("<#i#>")'),
			'p_uri'=>array(4=>'<#i#>'),
			'titulo'  =>'Busqueda de producto en inventario');
		$btn=$this->datasis->p_modbus($modbus,'<#i#>');

		$script="
		function post_add_itstra(id){
			$('#cantidad_'+id).numeric('.');
			return true;
		}";

		$do = new DataObject('stra');
		$do->rel_one_to_many('itstra', 'itstra', 'numero');
		//$do->rel_pointer('itstra','sinv','itstra.codigo=sinv.codigo','sinv.descrip as sinvdescrip');

		$edit = new DataDetails('Transferencia', $do);
		$edit->back_url = $this->back_dataedit;
		$edit->set_rel_title('itstra','Producto <#o#>');

		$edit->script($script,'create');
		$edit->script($script,'modify');

		$edit->pre_process('insert','_pre_ordp_insert');
		$edit->pre_process('update','_pre_update');
		$edit->pre_process('delete','_pre_delete');
		$edit->post_process('insert','_post_insert');

		$edit->numero= new inputField('N&uacute;mero', 'numero');
		$edit->numero->mode='autohide';
		$edit->numero->size=10;
		$edit->numero->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when=array('show','modify');

		$edit->ordp= new inputField('Orden de producci&oacute;n', 'ordp');
		$edit->ordp->mode='autohide';
		$edit->ordp->size=10;
		$edit->ordp->rule='required|callback_chordp';
		$edit->ordp->insertValue=$numero;
		$edit->ordp->when=array('show','modify');

		$edit->fecha = new  dateonlyField('Fecha', 'fecha');
		$edit->fecha->rule='required|chfecha';
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size =12;

		$edit->esta = new  dropdownField('Estaci&oacute;n', 'esta');
		$edit->esta->option('','Seleccionar');
		$edit->esta->options('SELECT estacion,CONCAT(estacion,\'-\',nombre) AS lab FROM esta ORDER BY estacion');
		$edit->esta->rule   = 'required';
		$edit->esta->insertValue=$esta;
		$edit->esta->style  = 'width:150px;';

		$edit->tipoordp = new  dropdownField('Tipo de movimiento', 'tipoordp');
		$edit->tipoordp->option('','Seleccionar');
		$edit->tipoordp->option('E','Entrega');
		$edit->tipoordp->option('R','Retiro' );
		$edit->tipoordp->rule   = 'required|enum[E,R]';
		$edit->tipoordp->style  = 'width:150px;';

		$edit->observ1 = new textareaField('Observaci&oacute;n','observ1');
		$edit->observ1->cols = 40;
		$edit->observ1->rows = 2;

		//comienza el detalle
		$edit->codigo = new inputField('C&oacute;digo <#o#>', 'codigo_<#i#>');
		$edit->codigo->db_name='codigo';
		$edit->codigo->append($btn);
		$edit->codigo->rule = 'trim|required|sinvexiste';
		$edit->codigo->rel_id='itstra';
		$edit->codigo->maxlength=15;
		$edit->codigo->size     =15;

		$edit->descrip = new inputField('Descripci&oacute;n', 'descrip_<#i#>');
		$edit->descrip->db_name  = 'descrip';
		$edit->descrip->type     = 'inputhidden';
		$edit->descrip->rel_id   = 'itstra';
		$edit->descrip->maxlength= 45;
		$edit->descrip->size     = 40;

		$edit->cantidad = new inputField('Cantidad', 'cantidad_<#i#>');
		$edit->cantidad->db_name  ='cantidad';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->rel_id   ='itstra';
		$edit->cantidad->rule     ='numeric|mayorcero|required';
		$edit->cantidad->maxlength=10;
		$edit->cantidad->autocomplete=false;
		$edit->cantidad->size     =10;
		//Fin del detalle

		$edit->estampa = new autoUpdateField('estampa',date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$accion="javascript:buscaprod()";
		$edit->button_status('btn_terminar','Traer insumos',$accion,'TR','create');

		$edit->buttons('save', 'undo', 'back','add_rel');

		if($this->genesal){
			$edit->build();
			$conten['form']  =& $edit;
			$data['content'] = $this->load->view('view_stra_ordp', $conten,true);
			$data['style']   = style('redmond/jquery-ui.css');

			$data['script']  = script('jquery.js');
			$data['script'] .= script('jquery-ui.js');
			$data['script'] .= script("jquery-impromptu.js");
			$data['script'] .= script('plugins/jquery.numeric.pack.js');
			$data['script'] .= script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
			$data['script'] .= script('plugins/jquery.floatnumber.js');
			$data['script'] .= phpscript('nformat.js');
			$data['content'] = $this->load->view('view_stra_ordp', $conten,true);
			$data['head']    = $this->rapyd->get_head();
			$data['title']   = heading('Transferencias de inventario para producci&oacute;n');
			$this->load->view('view_ventanas', $data);
		}else{
			$edit->on_save_redirect=false;
			$edit->build();

			if($edit->on_success()){
				$rt= 'Transferencia Guardada';
			}elseif($edit->on_error()){
				$rt= html_entity_decode(preg_replace('/<[^>]*>/', '', $edit->error_string));
			}
			return $rt;
		}
	}

	function chrepe($cod){
		if(array_search($cod, $this->chrepetidos, true)===false){
			$this->chrepetidos[]=$cod;
			return true;
		}else{
			$this->validation->set_message('chrepe', 'El producto '.$cod.' esta repetido');
			return false;
		}
	}

	function chordp($numero){
		$this->db->from('ordp');
		$this->db->where('status <>','T');
		$this->db->where('numero',$numero);
		$cana=$this->db->count_all_results();
		if($cana>0){
			return true;
		}
		$this->validation->set_message('chordp','No existe una orden de producci&oacute;n abierta con el n&uacute;mero '.$numero);
		return false;
	}

	//******************************************************************
	// Hace la consolidacion del cierre de los productos lacteos
	//
	function consolidar($id=null){
		if(empty($id)){
			$rt=array(
				'status' =>'B',
				'mensaje'=> utf8_encode('Faltan parametros.'),
				'pk'     =>''
			);
			echo json_encode($rt);
			return false;
		}
		$dbid = $this->db->escape($id);
		$error= 0;
		$lcierre_cana=$this->datasis->dameval('SELECT COUNT(*) FROM lcierre WHERE status=\'A\' AND id='.$dbid);
		if($lcierre_cana>0){

			$it_cana  = $this->datasis->dameval('SELECT COUNT(*) FROM itlcierre WHERE peso >0 AND id_lcierre='.$dbid);
			if(empty($it_cana)){
				$rt=array(
					'status' =>'B',
					'mensaje'=> 'No puede cerrar el día sin producción.',
					'pk'     =>''
				);
				echo json_encode($rt);
				return false;
			}

			$fecha    = $this->datasis->dameval('SELECT fecha FROM lcierre WHERE id='.$dbid);
			$dbfecha  = $this->db->escape($fecha);
			$sinvlec  = $this->datasis->damerow('SELECT codigo,descrip FROM sinv WHERE descrip LIKE \'%LECHE%CRUDA%\' LIMIT 1');
			$almacen  = $this->datasis->traevalor('ALMACEN','Almacen principal');

			$inventario= $this->datasis->dameval("SELECT SUM(inventario)        AS val FROM lprod WHERE fecha=$dbfecha"); //Litros usado de inventario
			$recibido  = $this->datasis->dameval("SELECT SUM(litros)            AS val FROM lrece WHERE fecha=$dbfecha"); //Litros recibidos
			$producido = $this->datasis->dameval("SELECT SUM(litros-inventario) AS val FROM lprod WHERE fecha=$dbfecha"); //Litros recibidos usados en produccion

			$enfria = $recibido-$producido; //Litros que quedan para enfriar

			$this->genesal=false;
			$mSQL="INSERT IGNORE INTO caub  (ubica,ubides,gasto) VALUES ('PROD','ALMACEN DE PRODUCCION','S')";
			$this->db->simple_query($mSQL);

			//Saca los productos realizados
			$_POST=array(
				'btn_submit' => 'Guardar',
				'envia'      => 'PROD',
				'fecha'      => date('d/m/Y'),
				'recibe'     => $almacen,
				'observ1'    => 'PRODUCCION DE LACTEOS '.$id
			);

			$sel=array('a.codigo','b.descrip','a.peso');
			$this->db->select($sel);
			$this->db->from('itlcierre AS a');
			$this->db->join('sinv AS b','a.codigo=b.codigo');
			$this->db->where('a.id_lcierre' , $id);
			$this->db->where('a.peso >' , 0);
			$mSQL_2 = $this->db->get();
			$row =$mSQL_2->result();

			foreach ($row as $ind=>$itrow){
				$iind='codigo_'.$ind;
				$_POST[$iind] = $itrow->codigo;
				$iind='descrip_'.$ind;
				$_POST[$iind] = $itrow->descrip;
				$iind='cantidad_'.$ind;
				$_POST[$iind] = $itrow->peso;
			}
			//Mete la leche sobrante del dia a inventario
			if($enfria > 0){
				$ind++;
				$iind='codigo_'.$ind;
				$_POST[$iind] = $sinvlec['codigo'];
				$iind='descrip_'.$ind;
				$_POST[$iind] = $sinvlec['descrip'];
				$iind='cantidad_'.$ind;
				$_POST[$iind] = $enfria ;
			}
			//Fin de la leche sobrante

			$rt=$this->dataedit();
			if(strripos($rt,'Guardada')){
				$data = array('status' => 'C');
				$this->db->where('id', $id);
				$this->db->update('lcierre', $data);
			}else{
				$error++;
			}
			//fin de los productos realizados

			//Limpia las validaciones
			$this->validation->_error_array    = array();
			$this->validation->_rules          = array();
			$this->validation->_fields         = array();
			$this->validation->_error_messages = array();
			//Fin de la limpieza de validaciones

			//Consume la leche usada de inventario
			if($inventario>0){
				$_POST=array(
					'btn_submit' => 'Guardar',
					'envia'      => 'PROD',
					'fecha'      => date('d/m/Y'),
					'recibe'     => $almacen,
					'observ1'    => 'PRODUCCION DE LACTEOS '.$id.' CONSUMO DE LECHE'
				);

				$ind=0;
				$iind='codigo_'.$ind;
				$_POST[$iind] = $sinvlec['codigo'];
				$iind='descrip_'.$ind;
				$_POST[$iind] = $sinvlec['descrip'];
				$iind='cantidad_'.$ind;
				$_POST[$iind] = $inventario;

				$rt=$this->dataedit();
				if(!strripos($rt,'Guardada')){
					$error++;
				}
			}
			//Fin de la leche usada en inventario

			if($error==0){
				$rt=array(
					'status' =>'A',
					'mensaje'=> utf8_encode('Cierre realizado.'),
					'pk'     =>''
				);
				echo json_encode($rt);
				return true;
			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=> utf8_encode('Hubo problema al realizar el cierre.'),
					'pk'     =>''
				);
				echo json_encode($rt);
				return true;
			}
		}else{
			$rt=array(
				'status' =>'B',
				'mensaje'=> utf8_encode('Registro no encontrado o día ya fue cerrado.'),
				'pk'     =>''
			);
			echo json_encode($rt);
			return false;
		}
	}


	//******************************************************************
	// Hace la reservacion del material para una orden de produccion
	//
	function creadordp($id_ordp){
		$url='inventario/ordp/dataedit/show/'.$id_ordp;
		$this->rapyd->uri->keep_persistence();
		$persistence = $this->rapyd->session->get_persistence($url, $this->rapyd->uri->gfid);
		$back= (isset($persistence['back_uri'])) ? $persistence['back_uri'] : $url;

		$this->genesal=false;
		$mSQL="INSERT IGNORE INTO caub  (ubica,ubides,gasto) VALUES ('APRO','APARTADO DE PRODUCCION','N')";
		$this->db->simple_query($mSQL);
		$mSQL="INSERT IGNORE INTO caub  (ubica,ubides,gasto) VALUES ('PROD','ALMACEN DE PRODUCCION','S')";
		$this->db->simple_query($mSQL);

		$sel=array('a.fecha','a.almacen','a.numero','a.status','a.cana','a.reserva');
		$this->db->select($sel);
		$this->db->from('ordp AS a');
		$this->db->join('sinv AS b','a.codigo=b.codigo');
		$this->db->where('a.id' , $id_ordp);
		$mSQL_1 = $this->db->get();

		if($mSQL_1->num_rows() > 0){
			$row = $mSQL_1->row();
			$cana= $row->cana;
			if($row->reserva=='N'){
				$_POST=array(
					'btn_submit' => 'Guardar',
					'envia'      => $row->almacen,
					'fecha'      => dbdate_to_human($row->fecha),
					'recibe'     => 'APRO',
					'observ1'    => 'ORDEN DE PRODUCCION '.$row->numero
				);

				$sel=array('a.codigo','b.descrip','a.cantidad');
				$this->db->select($sel);
				$this->db->from('ordpitem AS a');
				$this->db->join('sinv AS b','a.codigo=b.codigo');
				$this->db->where('a.id_ordp' , $id_ordp);
				$mSQL_2 = $this->db->get();
				$ordpitem_row =$mSQL_2->result();

				foreach ($ordpitem_row as $id=>$itrow){
					$ind='codigo_'.$id;
					$_POST[$ind] = $itrow->codigo;
					$ind='descrip_'.$id;
					$_POST[$ind] = $itrow->descrip;
					$ind='cantidad_'.$id;
					$_POST[$ind] = $itrow->cantidad*$cana;
				}
				$rt = $this->dataedit();
				if(strripos($rt,'Guardada')){
					$data = array('status' => 'P','reserva'=>'S');
					$this->db->where('id', $id_ordp);
					$this->db->update('ordp', $data);
				}

				echo $rt.' '.anchor($back,'regresar');
			}else{
				redirect($back);
			}
		}else{
			exit();
		}
	}

	//******************************************************************
	// Termina la produccion
	//
	function creadordpt($id_ordp){
		$error=0;
		$url='inventario/ordp/dataedit/show/'.$id_ordp;
		$this->rapyd->uri->keep_persistence();
		$persistence = $this->rapyd->session->get_persistence($url, $this->rapyd->uri->gfid);
		$back= (isset($persistence['back_uri'])) ? $persistence['back_uri'] : $url;

		$this->genesal=false;
		$mSQL="INSERT IGNORE INTO caub (ubica,ubides,gasto) VALUES ('APRO','APARTADO DE PRODUCCION','N')";
		$this->db->simple_query($mSQL);
		$mSQL="INSERT IGNORE INTO caub (ubica,ubides,gasto) VALUES ('PROD','ALMACEN DE PRODUCCION','S')";
		$this->db->simple_query($mSQL);

		$sel=array('a.fecha','a.almacen','a.numero','a.status','a.cana','a.codigo','b.descrip');
		$this->db->select($sel);
		$this->db->from('ordp AS a');
		$this->db->join('sinv AS b','a.codigo=b.codigo');
		$this->db->where('a.id' , $id_ordp);
		$mSQL_1 = $this->db->get();

		if($mSQL_1->num_rows() > 0){
			$row = $mSQL_1->row();
			$codigo = $row->codigo;
			$cana   = $row->cana;
			if($row->status=='C'){
				//Hace la transferencia de lo producido al almacen
				$_POST=array(
					'btn_submit' => 'Guardar',
					'envia'      => 'PROD',
					'fecha'      => dbdate_to_human($row->fecha),
					'recibe'     => $row->almacen,
					'observ1'    => 'FIN ORDEN DE PROD. '.$row->numero
				);

				$id='1';
				$ind='codigo_'.$id;   $_POST[$ind] = $codigo;
				$ind='descrip_'.$id;  $_POST[$ind] = $row->descrip;
				$ind='cantidad_'.$id; $_POST[$ind] = $cana;

				$rt=$this->dataedit();
				if(strripos($rt,'Guardada')){
					$data = array('status' => 'T');
					$this->db->where('id', $id_ordp);
					$this->db->update('ordp', $data);
				}

				//Calcula los costos
				$itcosto=0;
				$sel=array('a.cantidad','a.costo','a.fijo');
				$this->db->select($sel);
				$this->db->from('ordpitem AS a');
				$this->db->join('sinv AS b','a.codigo=b.codigo');
				$this->db->where('a.id_ordp' , $id_ordp);
				$mSQL_2 = $this->db->get();
				$ordpitem_row =$mSQL_2->result();

				foreach ($ordpitem_row as $itrow){
					$itcosto+=($itrow->fijo=='S')? $itrow->costo : $itrow->costo*$itrow->cantidad;
				}

				$sel=array('a.porcentaje','a.tipo');
				$this->db->select($sel);
				$this->db->from('ordpindi AS a');
				$this->db->where('a.id_ordp' , $id_ordp);
				$mSQL_4 = $this->db->get();
				$ordpindi_row =$mSQL_4->result();
				$costo=$itcosto;
				foreach ($ordpindi_row as $itrow){
					$costo += ($itrow->tipo=='M')? $itrow->porcentaje/$cana :$itrow->porcentaje*$itcosto/100;
				}
				$costo=round($costo,2);

				$data = array('ultimo' => $costo,'formcal'=>'U');
				$this->db->where('codigo', $codigo);
				$this->db->update('sinv', $data);
				$dbcodigo=$this->db->escape($codigo);

				$mSQL="UPDATE sinv SET
				pond   = IF(existen IS NULL,${costo},(existen*pond+${costo}*${cana})/(existen+${cana})),
				base1  = ${costo}*100/(100-margen1),
				base2  = ${costo}*100/(100-margen2),
				base3  = ${costo}*100/(100-margen3),
				base4  = ${costo}*100/(100-margen4),
				precio1= ${costo}*100*(1+(iva/100))/(100-margen1),
				precio2= ${costo}*100*(1+(iva/100))/(100-margen2),
				precio3= ${costo}*100*(1+(iva/100))/(100-margen3),
				precio4= ${costo}*100*(1+(iva/100))/(100-margen4)
				WHERE codigo=${dbcodigo}";

				$ban=$this->db->simple_query($mSQL);
				if(!$ban){ memowrite($mSQL,'straordp'); $error++; }

				echo $rt.' '.anchor($back,'regresar');
			}else{
				redirect($back);
			}
		}else{
			exit();
		}
	}

	//******************************************************************
	// Stra masivo
	function stramas(){
		$data = array();
		$this->load->view('view_stramas', $data);
	}

	//******************************************************************
	// Carga los ingredientes
	//
	function creaprdo( $status, $id_prdo, $alma ){
		$url='inventario/prdo/dataedit/show/'.$id_prdo;

		$dbalma = $this->db->escape($alma);
		$hay = $this->datasis->dameval("SELECT COUNT(*) FROM caub WHERE gasto='N' AND ubica=".$dbalma);
		if ( $hay == 0){
			$rt['status']  = 'X';
			$rt['mensaje'] = 'Almacen no existe';
			echo json_encode($rt);
			return;

		}
		$this->rapyd->uri->keep_persistence();
		$persistence = $this->rapyd->session->get_persistence($url, $this->rapyd->uri->gfid);
		$back= $url;

		$this->genesal = true;

		// Por si falta el Almacen
		$mSQL="INSERT IGNORE INTO caub  (ubica,ubides,gasto) VALUES ('PROD','PRODUCCION','S')";
		$this->db->simple_query($mSQL);

		$this->db->select(array('a.fecha','a.almacen','a.numero','a.status'));
		$this->db->from('prdo AS a');
		$this->db->where('a.id' , $id_prdo);
		$this->db->where('a.status' , 'A');
		$mSQL_1 = $this->db->get();

		if($mSQL_1->num_rows() == 1 ){
			$row = $mSQL_1->row();
			$_POST=array(
				'btn_submit' => 'Guardar',
				'envia'      => $alma,
				'fecha'      => dbdate_to_human( $row->fecha ),
				'recibe'     => 'PROD',
				'observ1'    => 'INGREDIENTES OP NRO.'.$row->numero,
				'ordp'       => $row->numero
			);

			$mSQL = "SELECT c.codigo, c.descrip, SUM(a.ordenado * c.cantidad) cantidad
				FROM itprdo    a
				JOIN sinv      b ON a.codigo=b.codigo
				JOIN sinvpitem c ON a.codigo = c.producto
				WHERE a.numero = '".$row->numero."'
				GROUP BY c.codigo";

			$mSQL_2 = $this->db->query($mSQL);
			$items  = $mSQL_2->result();

			foreach ( $items as $id => $itrow ){
				$ind='codigo_'.$id;
				$_POST[$ind] = $itrow->codigo;
				$ind='descrip_'.$id;
				$_POST[$ind] = $itrow->descrip;
				$ind='cantidad_'.$id;
				$_POST[$ind] = $itrow->cantidad;
			}
			ob_start();
				$this->dataedit();
				$sal = ob_get_contents();
			@ob_end_clean();
			$jsal=json_decode($sal);
			if($jsal->status=='B'){
				$rt['status']  = 'B';
				$rt['mensaje'] = 'Problema al descontar: '.$jsal->mensaje;
			}else{
				$data = array('status' => 'I','aingre' => $alma );
				$this->db->where('id', $id_prdo);
				$this->db->update('prdo', $data);
				$rt['status']  = 'A';
				$rt['mensaje'] = 'Ingredientes descontados: '.$jsal->mensaje;
			}
			echo json_encode($rt);;
		} else{
			$rt['status']  = 'X';
			$rt['mensaje'] = 'Orden esta apta';
			echo json_encode($rt);;
		}
	}

	//******************************************************************
	// Carga los productos terminados
	//
	function creaprdoc($status,$id_prdo){
		$url='inventario/prdo/dataedit/show/'.$id_prdo;

		$this->rapyd->uri->keep_persistence();
		$persistence = $this->rapyd->session->get_persistence($url, $this->rapyd->uri->gfid);
		$back = $url;

		$this->genesal = true;

		// Por si falta el Almacen
		$mSQL="INSERT IGNORE INTO caub  (ubica,ubides,gasto) VALUES ('PROD','PRODUCCION','S')";
		$this->db->simple_query($mSQL);
		
		$this->db->select(array('CURDATE() as fecha','a.almacen','a.numero','a.status','a.aingre'));
		$this->db->from('prdo AS a');
		$this->db->where('a.status' , 'I');
		$this->db->where('a.id' , $id_prdo);
		$mSQL_1 = $this->db->get();

		if($mSQL_1->num_rows() == 1 ){
			$row = $mSQL_1->row();
			$_POST=array(
				'btn_submit' => 'Guardar',
				'recibe'     => $row->almacen,
				'fecha'      => dbdate_to_human($row->fecha),
				'envia'      => 'PROD',
				'observ1'    => 'TERMINADOS OP NRO.'.$row->numero,
				'ordp'       => $row->numero
			);

			$alma = $row->aingre;
			$mSQL = "SELECT a.codigo, b.descrip, a.producido cantidad
				FROM itprdop   a
				JOIN sinv      b ON a.codigo = b.codigo
				WHERE a.numero = '".$row->numero."'";

			$mSQL_2 = $this->db->query($mSQL);
			$items  = $mSQL_2->result();

			foreach ( $items as $id => $itrow ){
				$ind='codigo_'.$id;
				$_POST[$ind] = $itrow->codigo;
				$ind='descrip_'.$id;
				$_POST[$ind] = $itrow->descrip;
				$ind='cantidad_'.$id;
				$_POST[$ind] = $itrow->cantidad;
			}
			ob_start();
				$this->dataedit();
				$sal = ob_get_contents();
			@ob_end_clean();
			$jsal=json_decode($sal);

			if($jsal->status=='B'){
				$rt['status']  = 'B';
				$rt['mensaje'] = 'Problema al descontar: '.$jsal->mensaje;
			}else{
				$data = array('status' => 'C');
				$this->db->where('id', $id_prdo);
				$this->db->update('prdo', $data);
				$rt['status']  = 'C';
				$rt['mensaje'] = 'Produccion cargada : '.$jsal->mensaje;

				$this->db->select(array('a.fecha','a.almacen','a.numero','a.status'));
				$this->db->from('prdo AS a');
				$this->db->where('a.id' , $id_prdo);
				//$this->db->where('a.status' , 'C');
				$mSQL_1 = $this->db->get();

				//Inserta la cantidad producida con su lote en lotesinv
				$lote = "
				INSERT INTO lotesinv (codigo, alma, lote, vence, existen, precio)
				SELECT codigo, b.almacen alma,lote,vence,producido existen, 0 precio
				FROM itprdop a
				JOIN prdo b ON a.numero = b.numero
				WHERE b.id= $id_prdo";
				$this->db->query($lote);


				if($mSQL_1->num_rows() == 1 ){
					$row = $mSQL_1->row();
					$_POST=array(
						'btn_submit' => 'Guardar',
						'envia'      => 'PROD',
						'fecha'      => dbdate_to_human($row->fecha),
						'recibe'     => $alma,
						'observ1'    => 'INGREDIENTES SOBRANTE OP NRO.'.$row->numero,
						'ordp'       => $row->numero
					);

					$mSQL = "SELECT c.codigo, c.descrip, SUM((a.ordenado-a.producido) * c.cantidad) cantidad
						FROM itprdop    a
						JOIN sinv      b ON a.codigo = b.codigo
						JOIN sinvpitem c ON a.codigo = c.producto
						WHERE a.numero = '".$row->numero."'
						GROUP BY c.codigo
						HAVING cantidad > 0";

					$mSQL_2 = $this->db->query($mSQL);
					$items  = $mSQL_2->result();

					foreach ( $items as $id => $itrow ){
						$ind='codigo_'.$id;
						$_POST[$ind] = $itrow->codigo;
						$ind='descrip_'.$id;
						$_POST[$ind] = $itrow->descrip;
						$ind='cantidad_'.$id;
						$_POST[$ind] = $itrow->cantidad;
					}
					ob_start();
						$this->dataedit();
						$sal1 = ob_get_contents();
					@ob_end_clean();
				}
			}
			echo json_encode($rt);;
		}else{
			$rt['status']  = 'X';
			$rt['mensaje'] = 'Orden esta apta';
			echo json_encode($rt);;
		}
	}


	//******************************************************************
	// Chequea si tiene existencia
	function chcananeg($val,$i){
		$almacen  = $this->input->post('envia');
		$codigo   = $this->input->post('codigo_'.$i);
		$dbcodigo = $this->db->escape($codigo);
		$dbalmacen= $this->db->escape($almacen);
		$tipo     = trim($this->datasis->dameval("SELECT tipo FROM sinv WHERE codigo=${dbcodigo}"));
		if(empty($tipo)){
			$this->validation->set_message('chcananeg', 'El producto '.htmlspecialchars($codigo).' no tiene existe');
			return false;
		}

		if($tipo[0]=='A' || $tipo[0]=='F'){
			$gasto=trim($this->datasis->dameval('SELECT gasto FROM caub WHERE ubica='.$dbalmacen));
			if($gasto=='S'){
				return true;
			}

			$straneg = $this->datasis->traevalor('STRANEGATIVO', 'Permite la transferencia en negativo (S/N)');
			if($straneg=='S'){
				return true;
			}

			$mSQL    = "SELECT SUM(a.existen) AS cana FROM itsinv AS a JOIN caub AS b ON a.alma=b.ubica WHERE a.codigo=${dbcodigo} AND b.ubica=${dbalmacen}";
			$existen = floatval($this->datasis->dameval($mSQL));
			$val     = floatval($val);
			if($val>$existen){
				$this->validation->set_message('chcananeg', 'El producto '.htmlspecialchars($codigo).' no tiene cantidad suficiente para transferirse ('.nformat($existen).')');
				return false;
			}
		}else{
			$this->validation->set_message('chcananeg', 'El producto '.htmlspecialchars($codigo).' no se puede transferir por el tipo, solo se permite articulo y fraccion');
			return false;
		}
		return true;
	}

	//*************************************************************
	//Chequea si el lote tiene existencias suficientes
	function chloteex($val, $i){
		$almacen   = $this->input->post('envia');
		$codigo    = $this->input->post('codigo_'.$i);
		$lote      = $this->input->post('lote_'.$i);
		$dbcodigo  = $this->db->escape($codigo);
		$dbalmacen = $this->db->escape($almacen);

		if($lote != ''){
			$mSQL = "SELECT existen FROM lotesinv WHERE lote='".$lote."' AND codigo=".$dbcodigo." AND alma =".$dbalmacen;
			$existen = floatval($this->datasis->dameval($mSQL));
			$val     = floatval($val);
			if($val > $existen){
				$this->validation->set_message('chloteex', 'El lote '.htmlspecialchars($lote).' del producto '.htmlspecialchars($codigo).' no tiene cantidad suficiente para transferirse ('.nformat($existen).')');
				return false;
			}	
		}
	}

	//******************************************************************
	function chalma($val){
		$dbalma=$this->db->escape($val);
		$invfis=$this->datasis->dameval('SELECT invfis FROM caub WHERE ubica='.$dbalma);
		if($invfis=='S'){
			$this->validation->set_message('chalma','El almacen en el campo %s no puede ser tipo inventario');
			return false;
		}
		return true;
	}

	//******************************************************************
	function chrecibe($recibe){
		$envia=$this->input->post('envia');
		if($recibe!=$envia){
			return true;
		}
		$this->validation->set_message('chrecibe','El almacen que envia no puede ser igual a que recibe');
		return false;
	}

	function _pre_ordp_insert($do){
		if($do->get('tipoordp')=='E'){
			$do->set('envia' ,'APRO');
			$do->set('recibe','PROD');
		}else{
			$do->set('envia' ,'PROD');
			$do->set('recibe','APRO');
		}
		$this->_pre_insert($do);
	}

	function _pre_insert($do){
		$envia   = $do->get('envia');
		if($envia=='INFI'){
			$do->error_message_ar['pre_ins']='No se puede crear un inventario fisico desde este modulo';
			return false;
		}

		$cana = $do->count_rel('itstra');
		for($i = 0;$i < $cana;$i++){
			$itcodigo  = $do->get_rel('itstra', 'codigo', $i);
			$dbitcodigo=$this->db->escape($itcodigo);
			$sinvrow=$this->datasis->damerow('SELECT iva,precio1,precio2,precio3,precio4,ultimo,pond,descrip FROM sinv WHERE codigo='.$dbitcodigo);
			if(empty($sinvrow)){
				$do->error_message_ar['pre_ins']='Producto ('.$i.')'.$itcodigo.' no valido';
				return false;
			}
			$do->set_rel('itstra', 'precio1',  $sinvrow['precio1'], $i);
			$do->set_rel('itstra', 'precio2',  $sinvrow['precio2'], $i);
			$do->set_rel('itstra', 'precio3',  $sinvrow['precio3'], $i);
			$do->set_rel('itstra', 'precio4',  $sinvrow['precio4'], $i);
			$do->set_rel('itstra', 'iva'    ,  $sinvrow['iva']    , $i);
			$do->set_rel('itstra', 'costo'  ,  $sinvrow['pond']   , $i);
			$do->set_rel('itstra', 'descrip',  trim($sinvrow['descrip']), $i);
		}

		$numero  = $this->datasis->fprox_numero('nstra');
		$transac = $this->datasis->fprox_numero('ntransa');
		$do->set('numero' , $numero );
		$do->set('transac', $transac);

		return true;
	}

	function _post_insert($do,$accion='CREADO'){
		$envia   = $do->get('envia');
		$recibe  = $do->get('recibe');
		$fecha   = $do->get('fecha');
		$numero  = $do->get('numero');
		$dbenvia = $this->db->escape($envia);
		$dbrecibe= $this->db->escape($recibe);
		$dbfecha = $this->db->escape($fecha);

		$totalcana = 0;
		$factor = ($accion=='CREADO') ? 1:-1;
		$egasto=$this->datasis->dameval('SELECT gasto FROM caub WHERE ubica='.$dbenvia);
		$rgasto=$this->datasis->dameval('SELECT gasto FROM caub WHERE ubica='.$dbrecibe);
		$cana = $do->count_rel('itstra'); $error=0;
		for($i = 0;$i < $cana;$i++){
			$totalcana+= $do->get_rel('itstra', 'cantidad',$i);
			$itcana    = $factor*floatval($do->get_rel('itstra', 'cantidad',$i));
			$itcodigo  = $do->get_rel('itstra', 'codigo'  ,$i);
			$itlote    = $do->get_rel('itstra', 'lote'  ,$i);


			//Chaquea si existe el lote 
			$mSQL = "SELECT * FROM lotesinv WHERE lote ='".$itlote."' AND codigo ='".$itcodigo."'";
			$query = $this->db->query($mSQL);

			if($query->num_rows() > 0){
				$mSQL3  = "SELECT * FROM lotesinv WHERE lote ='".$itlote."' AND codigo ='".$itcodigo."' AND alma ='".$envia."'";
				$query3 = $this->db->query($mSQL3);
				
				//Si la cantidad transferida es igual a la existencia modifica el registro existente, en caso de ser menor, crea un nuevo registro y resta al registro ya existente la cantidad transferida
				if($query3->num_rows > 0){
					$datos  = $this->datasis->damereg($mSQL3);
					if($itcana == $datos['existen']){
						$mSQL2  = "SELECT * FROM lotesinv WHERE lote ='".$itlote."' AND codigo ='".$itcodigo."' AND alma ='".$recibe."'";
						$query2 = $this->db->query($mSQL2);
						if($query2->num_rows() > 0){
							$datos2 = $this->datasis->damereg($mSQL2);
							$this->db->where('codigo',$itcodigo);
							$this->db->where('lote',$itlote);
							$this->db->where('alma',$envia);
							$this->db->update('lotesinv',array('existen'=>0));

							$this->db->where('codigo',$itcodigo);
							$this->db->where('lote',$itlote);
							$this->db->where('alma',$recibe);
							$this->db->update('lotesinv',array('existen'=>$datos2['existen']+$itcana));
							
						}else{
							$this->db->where('codigo',$itcodigo);
							$this->db->where('lote',$itlote);
							$this->db->where('alma',$envia);
							$this->db->update('lotesinv',array('alma'=>$recibe));
		
						}
					}elseif($itcana < $datos['existen']){
						$mSQL2  = "SELECT * FROM lotesinv WHERE lote ='".$itlote."' AND codigo ='".$itcodigo."' AND alma ='".$recibe."'";
						$query2 = $this->db->query($mSQL2);

						if($query2->num_rows() > 0){
							$this->db->where('codigo',$itcodigo);
							$this->db->where('lote',$itlote);
							$this->db->where('alma',$recibe);
							$this->db->update('lotesinv',array('existen'=>$itcana));
								

						}else{
							$this->db->insert('lotesinv',array('alma'=>$recibe, 'codigo'=>$itcodigo, 'lote'=> $itlote, 'vence'=>$datos['vence'], 'existen'=>$itcana, 'consig'=>'S'));
		
						}

						$this->db->where('codigo',$itcodigo);
						$this->db->where('lote',$itlote);
						$this->db->where('alma',$envia);
						$this->db->update('lotesinv',array('existen'=>$datos['existen']-$itcana));


					}
				}
			}

			$dbitcodigo=$this->db->escape($itcodigo);

			$strapfac = $this->datasis->dameval('SELECT observ1 FROM stra WHERE numero='.$numero);
			$stpedd = substr($strapfac, 0, 8);

			if($egasto!='S'){
				//Chequea que no este in inventario fisico antes de cargar cantidades
				$mSQL="SELECT COUNT(*) AS cana
					FROM stra   AS a
					JOIN itstra AS b ON a.numero=b.numero
					WHERE a.envia='INFI' AND a.recibe=${dbenvia} AND b.codigo=${dbitcodigo} AND a.fecha>${dbfecha}";
				$chinnfis=intval($this->datasis->dameval($mSQL));
				if($chinnfis==0){
					//Chequea si la transferencia viene de un pedido
					if(!is_numeric($stpedd)){
					$this->datasis->sinvcarga($itcodigo,$envia, -1*$itcana);
					}else{
						//Valida si tiene existencias en el almacen a enviar para recibepfac()
						$hayitsinv = $this->datasis->dameval("SELECT c.existen FROM itpfac b LEFT JOIN itsinv c ON b.codigoa=c.codigo WHERE b.numa=".$stpedd." AND c.alma=".$dbrecibe);
					}
				}
			}

			if($rgasto!='S'){
				//Chequea que no este in inventario fisico antes de cargar cantidades
				$mSQL="SELECT COUNT(*) AS cana
					FROM stra   AS a
					JOIN itstra AS b ON a.numero=b.numero
					WHERE a.envia='INFI' AND a.recibe=${dbrecibe} AND b.codigo=${dbitcodigo} AND a.fecha>${dbfecha}";
				$chinnfis=intval($this->datasis->dameval($mSQL));
				if($chinnfis==0){
					$this->datasis->sinvcarga($itcodigo,$recibe, $itcana);
				}
			}
		}


		if(is_numeric($stpedd)){
			$ped = $this->datasis->dameval('SELECT status FROM pfac WHERE numero='.$stpedd);
			if($ped<>'C'){
				$this->db->query("UPDATE pfac SET status = 'C' WHERE numero =".$this->db->escape($stpedd));
			}
		}

			

		$codigo=$do->get('numero');
		logusu('stra',"Transferencia ${codigo} ${accion}, Envia: ${envia}, Recibe: ${recibe}, Fecha: ${fecha}, Renglones: ${cana}, Articulos: ${totalcana}");
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='No se pueden modificar las tranferencias.';
		return false;
	}

	function _pre_delete($do){
		if($this->secu->essuper()) return true;
		$envia = $do->get('envia');
		if($envia == 'INFI'){
			$do->error_message_ar['pre_del']='No se puede anular un inventario fisico';
			return false;
		}
		return true;
	}

	//******************************************************************
	// Crea una produccion a partir de la venta
	//
	function creaprod(){
		$mdesde = $this->input->post('desde');
		$mhasta = $this->input->post('hasta');
		$fecha  = $mhasta;

		$mdesde = substr(human_to_dbdate($mdesde),0,10);
		$mhasta = substr(human_to_dbdate($mhasta),0,10);

		$dbmdesde = $this->db->escape($mdesde);
		$dbmhasta = $this->db->escape($mhasta);

		$this->_url= $this->url.'dataedit/insert';

		$_POST=array(
			'btn_submit' => 'Guardar',
			'fecha'      =>  $fecha,  //inputDateFromTimestamp(mktime(0,0,0)),
			'envia'      => 'PROD',
			'recibe'     => '0001',
			'observ1'    => 'PRODUCCION  '.$mdesde.' AL '.$mhasta
		);

		$mSQL = 'SELECT a.codigoa, b.descrip, SUM(a.cana*IF(a.tipoa="F",1,-1)) cana, b.existen,
				SUM(a.cana*IF(a.tipoa="F",1,-1)) + b.existen monto,
				SUM(a.cana*IF(a.tipoa="F",1,-1)) - (SUM(a.cana*IF(a.tipoa="F",1,-1)) + b.existen)  monto1
		FROM sitems AS a
		JOIN sinv AS b ON b.codigo=a.codigoa
		AND a.fecha >= '.$dbmdesde.'
		AND a.fecha <= '.$dbmhasta.' AND tipoa <> "X" AND MID(b.tipo,1,1) IN ("A","F","L")
		GROUP BY a.codigoa
		HAVING cana > 0 AND b.existen < 0 ';

		$i = 0;
		$qquery = $this->db->query($mSQL);
		foreach ($qquery->result() as $itrow){
			$_POST["codigo_${i}"]   = rtrim($itrow->codigoa);
			$_POST["descrip_${i}"]  = rtrim($itrow->descrip);
			$_POST["cantidad_${i}"] = $itrow->monto1;
			$i++;
		}
		//print_r($_POST); die();
		$this->dataedit();
	}

	//******************************************************************
	// Crea una produccion a partir de una compra
	function creascst(){
		$mrecibe  = $this->input->post('almacen');
		$mid      = intval($this->input->post('mid'));
		$fecha    = dbdate_to_human(date('Y-m-d'));

		$mSQL      = "SELECT transac,control,depo,numero,proveed FROM scst WHERE id=".$this->db->escape($mid);
		$compra    = $this->datasis->damereg($mSQL);
		$transac   = $compra['transac'];
		$dbcontrol = $this->db->escape($compra['control']);

		$this->_url = site_url('inventario/stra/dataedit/insert');
		$_POST=array(
			'btn_submit' => 'Guardar',
			'fecha'      => $fecha,
			'envia'      => $compra['depo'],
			'recibe'     => $mrecibe,
			'observ1'    => "DE LA COMPRA NRO: ".$compra['numero'].' PRV: '.$compra['proveed']
		);

		$mSQL = 'SELECT a.codigo, b.descrip, SUM(a.cantidad) cana, b.existen
		FROM itscst AS a JOIN sinv AS b ON b.codigo=a.codigo
		WHERE a.control = '.$dbcontrol.'
		GROUP BY a.codigo';
		//memowrite($mSQL, 'STRA_SCST');

		$qquery = $this->db->query($mSQL);
		$i = 0;
		foreach ($qquery->result() as $itrow){
			$_POST["codigo_${i}"]   = rtrim($itrow->codigo);
			$_POST["descrip_${i}"]  = rtrim($itrow->descrip);
			$_POST["cantidad_${i}"] = $itrow->cana;
			$i++;
		}
		$this->dataedit();
	}

	//******************************************************************
	// Realiza las transferencias masivas
	function masspros(){
		//$this->genesal=false;
		$rt=array('status'=>'B','mensaje'=>'','caub'=>array());

		$propos = $_POST;
		$arrind = array();

		if(!$this->datasis->sidapuede('STRA','INCLUIR%' )){
			$rt['mensaje']='No tiene privilegios para realizar esta operacion';
			echo json_encode($rt);
			return false;
		}

		if(isset($propos['caub'])){
			if(!is_array($propos['caub']) && count($propos['caub'])>0){
				$rt['mensaje']='No ha seleccionado almacenes';
				echo json_encode($rt);
				return false;
			}
		}else{
			$rt['mensaje']='No ha seleccionado almacenes';
			echo json_encode($rt);
			return false;
		}

		$can = 0;
		$keys=array_keys($propos);
		foreach($keys as $val){
			if(preg_match('/^codigo_(?P<ind>\d+)/',$val,$matches)){
				if(!empty($propos[$val])){
					$arrind[]=$matches['ind'];
					$can++;
				}
			}
		}

		if($can == 0){
			$rt['mensaje']='No hay productos';
			echo json_encode($rt);
			return false;
		}

		$rt['status']= 'A';
		$fecha = dbdate_to_human(date('Y-m-d'));
		foreach($propos['caub'] as $recibe){
			$_POST=array();
			$_POST['envia']   = $propos['envia'];
			$_POST['fecha']   = $fecha;
			$_POST['observ1'] = 'Transferencia en lotes';
			$_POST['recibe']  = $recibe;

			$can = 0;
			foreach($arrind as $i){
				$cnd = "${recibe}_${i}";
				$ind = "codigo_${i}";
				if(isset($propos[$ind]) && isset($propos[$cnd])){
					$cana=  floatval($propos[$cnd]);
					if(!empty($propos[$ind]) && $cana>0){
						$_POST[$ind] = $propos[$ind];
						$ind = 'cantidad_'.$i;
						$_POST[$ind] = $cana;
						$ind = 'descrip_'.$i;
						if(isset($propos[$ind])){
							$_POST[$ind] = $propos[$ind];
						}
						$can++;
					}
				}
			}
			if($can>0){
				ob_start();
					$this->dataedit();
					$sal=ob_get_contents();
				@ob_end_clean();
				$jsal=json_decode($sal);
				if($jsal->status=='B'){
					$rt['status']  = 'B';
					$rt['mensaje'].= 'Problemas al transferir al almacen '.$recibe.': '.$jsal->mensaje;
				}else{
					$rt['caub'][] = $recibe;
				}
				$this->chrepetidos=array();
				$this->validation->clean();
			}
		}
		echo json_encode($rt);
		return true;
	}


	//******************************************************************
	// Surtir Exhibicion
	function exhsurtir(){
		$envia  = $this->uri->segment($this->uri->total_segments()-2);
		$recibe = $this->uri->segment($this->uri->total_segments()-1);
		$desca  = $this->uri->segment($this->uri->total_segments());

		//echo 'Envia='.$envia.' Recibe='.$recibe;
		$mSQL = '
		SELECT a.codigo, b.descrip, a.alma, COALESCE(a.existen,0) existen, b.exhimin, b.exhimax,
		LEAST(b.exhimax - a.existen, c.existen) sugerido, c.existen disponible
		FROM sinv   b
		LEFT JOIN itsinv a ON a.codigo=b.codigo AND a.alma=b.exhalma AND a.alma = "'.$recibe.'"
		JOIN itsinv c ON a.codigo=c.codigo AND c.alma="'.$envia.'"
		WHERE c.existen > 0  AND b.activo="S" ';


		$mSQL = '
		SELECT
		b.codigo, b.descrip, "'.$recibe.'" alma, COALESCE(a.existen,0) existen, b.exhimin, b.exhimax,
		LEAST(b.exhimax - coalesce(a.existen,0), c.existen) sugerido, c.existen disponible
		FROM sinv b
		JOIN itsinv c      ON c.codigo=b.codigo AND c.alma = "'.$envia.'"
		LEFT JOIN itsinv a ON a.codigo=b.codigo AND a.alma = "'.$recibe.'"
		WHERE c.existen > 0
		AND b.activo = "S" ';
		if ( !empty($desca) ) $mSQL .= ' AND b.descrip LIKE '.$this->db->escape(trim($desca).'%');
		$mSQL .= '
		HAVING sugerido > 0
		ORDER BY b.descrip

		';

		$query  = $this->db->query($mSQL);
		$i = 0;
		$c = 0;
		$tabla = "<div id='encabe'>
<table width='98%'>
	<tr>
		<td>".heading('Resurtir Exhibicion')."</td>
	</tr>
</table>
</div>";

		$tabla .= "<input name='envia'  id='envia'  type='hidden' value='".$envia."' >\n";
		$tabla .= "<input name='recibe' id='recibe' type='hidden' value='".$recibe."' >\n";

		if ($query->num_rows() > 0){
			$tabla .= '<table class="tc" width="95%" align="center">';
			$tabla .= "\n<thead>\n";
			$tabla .= "<tr style='background:#1A1A1A;color:FFFFFF;'>\n";
			$tabla .= "	<th>Codigo</th>\n";
			$tabla .= "	<th>Descripcion</th>\n";
			$tabla .= "	<th>Alamcen</th>\n";
			$tabla .= "	<th>Existencia</th>\n";
			$tabla .= "	<th>Minimo</th>\n";
			$tabla .= "	<th>Maximo</th>\n";
			$tabla .= "	<th>Sugerido</th>\n";
			$tabla .= "	<th>Disponible</th>\n";
			$tabla .= "	<th>Transferir</th>\n";

			$tabla .= "</tr>\n";
			$tabla .= "</thead>\n";
			$tabla .= "<tbody>\n";
			foreach ($query->result() as $row){
				$tabla .= "<tr>\n";
				$tabla .= "	<td>".$row->codigo;
				$tabla .= "<input name='codigo_$i' id='codigo_$i' type='hidden' value='".$row->codigo."' >\n";
				$tabla .= "</td>\n";

				$tabla .= "	<td>".$row->descrip."</td>\n";
				$tabla .= "	<td>".$row->alma."</td>\n";
				$tabla .= "	<td align='right'>".$row->existen."</td>\n";

				$tabla .= "	<td align='right'>";
				$tabla .= "<input class='inputnum' name='exhimin_$i' id='exhimin_$i' size='4' onkeyUp='' value='".$row->exhimin."'>";
				$tabla .= "</td>\n";

				$tabla .= "	<td align='right'>";
				$tabla .= "<input class='inputnum' name='exhimax_$i' id='exhimax_$i' size='4' onkeyUp='' value='".$row->exhimax."'>";
				$tabla .= "</td>\n";

				$tabla .= "	<td align='right'>".$row->sugerido."</td>\n";
				$tabla .= "<td align='right'>".$row->disponible."</td>\n";

				$tabla .= "	<td align='right'>";
				$tabla .= "<input class='inputnum' name='cana_$i' id='cana_$i' size='4' onkeyUp='' value='0'>\n";
				$tabla .= "</td>\n";

				$tabla .= "</tr>\n";
				$i++;
			}
			$tabla .= "<tbody>\n";
			$tabla .= "</table>\n";
		}
		$tabla .= "<br>\n";
		$tabla .= "<br>\n";

		$title = "
<div id='encabe'>
<table width='98%'>
	<tr>
		<td>".heading('Resurtir Exhibicion')."</td>
	</tr>
</table>
</div>
";


		// Esto debe hacerse por dataform
		$styles  = "\n<!-- Estilos -->\n";
		$styles .= styledi('rapyd.css');
		$styles .= styledi('ventanas.css');
		$styles .= style('themes/proteo/proteo.css');
		$styles .= style("themes/ui.jqgrid.css");
		$styles .= style("themes/ui.multiselect.css");
		$styles .= style('layout1.css');
		$styles .= '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/elements/proteo/css/rapyd_components.css" type="text/css" />'."\n";

		$styles .= '
<style type="text/css">
	p {font-size:1em; margin: 1ex 0;}
	p.buttons {text-align:center;line-height:2.5em;}
	button {line-height: normal;}
	.hidden {display: none;}
	ul {z-index:100000;margin:1ex 0;padding:0;list-style:none;cursor:pointer;border:1px solid Black;width:15ex;position:	relative;}
	ul li {background-color: #EEE;padding: 0.15em 1em 0.3em 5px;}
	ul ul {display:none;position:absolute;width:100%;left:-1px;bottom:0;margin:0;margin-bottom: 1.55em;}
	.ui-layout-north ul ul {bottom:auto;margin:0;margin-top:1.45em;}
	ul ul li { padding: 3px 1em 3px 5px; }
	ul ul li:hover { background-color: #FF9; }
	ul li:hover ul { display:block; background-color: #EEE; }

	#feedback { font-size: 0.8em; }
	#tablas .ui-selecting { background: #FECA40; }
	#tablas .ui-selected { background: #F39814; color: white; }
	#tablas { list-style-type: none; margin: 0; padding: 0; width: 90%; }
	#tablas li { margin: 1px; padding: 0em; font-size: 0.8em; height: 14px; }

	table.tc td.header {padding-right: 1px;padding-left: 1px;font-weight: bold;font-size: 8pt;color: navy;background-color: #f4edd5;text-align:center;}
	table.tc td.title{padding-right: 1px;padding-left: 1px;font-weight: bold;font-size: 8pt;color:navy;text-align:center;background-color: #fdffdf;}
	table.tc td.resalte{border-left:solid 1px #daac00;border-top:solid 1px #daac00;text-align:center;font-weight: bold;}
	table.tc td{ border-left:solid 1px #DAAC00;border-TOP:solid  1px #DAAC00;}
	table.tc {border-right: #daac00 1px solid;padding-right: 0px;border-top: medium none;padding-left: 0px;padding-bottom: 0px;border-left: medium none;border-bottom:  #daac00 1px solid;font-family: verdana;font-size:8pt;cellspacing: 0px}
	table.tc td.sin_borde{border-left:solid 1px #DAAC00;border-TOP:solid 1px #DAAC00;text-align:center;border-right:solid 5px #f6f6f6;border-bottom:solid 5px #f6f6f6;}

	.custom-combobox {position: relative;display: inline-block;}
	.custom-combobox-toggle {position: absolute;top: 0;bottom: 0;margin-left: -1px;padding: 0;}
	.custom-combobox-input {margin: 0;padding: 5px 10px;}

</style>
';

		$tabla  = form_open('inventario/stra/guardaexh/insert').$tabla;
		$tabla .= form_submit('mguardar','Guardar Transferencia');
		$tabla .= form_close();

		$data['content'] = $tabla;
		$data['title']   = $title;
		$data['head']    = $styles;
		//$data['head']   .= $script;
		$this->load->view('view_ventanas_lite',$data);

	}

	//******************************************************************
	//
	function guardaexh(){
		$rt=array('status'=>'B','mensaje'=>'','caub'=>array());

		$propos = $_POST;
		$arrind = array();
		$envia  = $this->input->post('envia');
		$recibe = $this->input->post('recibe');;

		if(!$this->datasis->sidapuede('STRA','INCLUIR%' )){
			echo 'No tiene privilegios para realizar esta operacion';
			return false;
		}

		$can   = 0;
		$i     = 0;
		$item  = array();
		$fecha = dbdate_to_human(date('Y-m-d'));
		$item  = array();
		$item['envia']   = $envia;
		$item['fecha']   = $fecha;
		$item['observ1'] = 'Surtir exhibicion';
		$item['recibe']  = $recibe;
		while ( $this->input->post('codigo_'.$i)){
			$cana =  floatval($this->input->post('cana_'.$i));
			if ( $cana > 0 ){
				$item['codigo_'.$i]   = $this->input->post('codigo_'.$i);
				$item['cantidad_'.$i] = $cana;
				$item['descrip_'.$i]  = $this->datasis->dameval('SELECT descrip FROM sinv WHERE codigo='.$this->db->escape($this->input->post('codigo_'.$i)));
				$can++;
			}
			$i++;
		}

		$_POST = $item;
		if($can == 0){
			echo 'No hay productos con cantidades';
			echo '<input type="button" value="Cerrar" style="background-color:#245f91; color:#fff;font-weight:bold;" onclick="window.close();">';
			return false;
		}
		$rt['status']= 'A';

		if($can>0){
			ob_start();
				$this->dataedit();
				$sal=ob_get_contents();
			@ob_end_clean();
			$jsal = json_decode($sal);
			if($jsal->status=='B'){
				$rt['status']   = 'B';
				$rt['mensaje'] .= 'Problemas al transferir al almacen '.$recibe.': '.$jsal->mensaje;
			}
			$this->chrepetidos=array();
			$this->validation->clean();
		}
		echo $rt['mensaje'];
		echo '<input type="button" value="Cerrar" style="background-color:#245f91; color:#fff;font-weight:bold;" onclick="window.close();">';
		return true;

	}

	//******************************************************************
	// Vacia un almacen
	//
	function vacialma(){
		$rt=array('status'=>'B','mensaje'=>'','caub'=>array());

		if(!$this->datasis->sidapuede('STRA','INCLUIR%' )){
			echo 'No tiene privilegios para realizar esta operacion';
			return false;
		}

		$envia  = $this->input->post('envia');
		$recibe = $this->input->post('recibe');
		$desca  = $this->input->post('desca');
		$fecha = dbdate_to_human(date('Y-m-d'));

		// Opcion para vaciar todos los almacenes
		if ( $envia == 'TODOS' ){
			$atodos = $this->datasis->dameareg('SELECT ubica FROM caub WHERE gasto="N" AND ptransfer>0');
			foreach( $atodos AS $enviar ){
				$envia = $enviar['ubica'];
				$rt['mensaje'] .= ' '.$envia.' ';
				$can   = 0;
				$i     = 0;
				$item  = array();
				$item  = array();
	
				$item['btn_submit'] = 'Guardar';
				$item['envia']      = $envia;
				$item['fecha']      = $fecha;
				$item['observ1']    = 'Vaciar Almacen '.$envia;
				$item['recibe']     = $recibe;

				$mSQL = "SELECT a.codigo, b.descrip, a.existen FROM itsinv a JOIN sinv b ON a.codigo=b.codigo WHERE a.alma='${envia}' AND a.existen>0 "; 
				$query = $this->db->query($mSQL);
				if($query->num_rows() > 0){
					foreach($query->result() as $row){
						$item['codigo_'.$i]   = $row->codigo;
						$item['cantidad_'.$i] = $row->existen;
						$item['descrip_'.$i]  = $row->descrip;
						$i++;
						$can++;
					}
				} else {
					echo 'No hay productos con cantidades';
					return false;
					$rt['status']= 'A';
				}
				$_POST = $item;
				if($can>0){
					$this->_url = site_url('inventario/stra/dataedit/insert');
					ob_start();
						$this->dataedit();
						$sal=ob_get_contents();
					@ob_end_clean();
	
					$jsal = json_decode($sal);
					if($jsal->status=='B'){
						$rt['status']   = 'B';
						$rt['mensaje'] .= 'Problemas al transferir al almacen '.$recibe.': '.$jsal->mensaje;
					}
	
					$this->chrepetidos=array();
					$this->validation->clean();
				}
			}
			$rt['mensaje'] = 'Almacenes Vaciados: '.$rt['mensaje'];
		} else {
			$can   = 0;
			$i     = 0;
			$item  = array();
			$fecha = dbdate_to_human(date('Y-m-d'));
			$item  = array();

			$item['btn_submit'] = 'Guardar';
			$item['envia']      = $envia;
			$item['fecha']      = $fecha;
			$item['observ1']    = 'Vaciar Almacen '.$envia;
			$item['recibe']     = $recibe;

			$mSQL = "SELECT a.codigo, b.descrip, a.existen FROM itsinv a JOIN sinv b ON a.codigo=b.codigo WHERE a.alma='${envia}' AND a.existen>0 "; 
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$item['codigo_'.$i]   = $row->codigo;
					$item['cantidad_'.$i] = $row->existen;
					$item['descrip_'.$i]  = $row->descrip;
					$i++;
					$can++;
				}
			} else {
				echo 'No hay productos con cantidades';
				return false;
				$rt['status']= 'A';
			}
			$_POST = $item;
			if($can>0){
				$this->_url = site_url('inventario/stra/dataedit/insert');
				ob_start();
					$this->dataedit();
					$sal=ob_get_contents();
				@ob_end_clean();

				$jsal = json_decode($sal);
				if($jsal->status=='B'){
					$rt['status']   = 'B';
					$rt['mensaje'] .= 'Problemas al transferir al almacen '.$recibe.': '.$jsal->mensaje;
				}

				$this->chrepetidos=array();
				$this->validation->clean();
			}
		}

		if (empty($rt['mensaje'])) $rt['mensaje'] = 'Almacen vaciado';
		echo $rt['mensaje'];
		return true;
	}

	//******************************************************************
	// Distribuye segun porcentaje
	//
	function distribu(){
		$rt=array('status'=>'B','mensaje'=>'','caub'=>array());

		$envia  = $this->input->post('envia');
		$desca  = $this->input->post('desca');
		$this->_url = site_url('inventario/stra/dataedit/insert');

		if(!$this->datasis->sidapuede('STRA','INCLUIR%' )){
			echo 'No tiene privilegios para realizar esta operacion';
			return false;
		}

		$mSQL ='
		SELECT a.codigo, descrip, b.ubica, b.ptransfer, truncate(a.existen*b.ptransfer/100,0) tran
		FROM itsinv a
		JOIN caub b ON b.ptransfer > 0
		JOIN sinv c ON a.codigo=c.codigo
		WHERE a.alma = '.$this->db->escape($envia).' AND a.existen > 0
		HAVING tran > 0
		ORDER BY ubica, codigo
		';
		$fecha = dbdate_to_human(date('Y-m-d'));
		$item['envia']   = $envia;
		$item['fecha']   = $fecha;
		$ubica = 'ZXZXZXZXZXZX';
		$can   = 0;

		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				if ( $ubica <> $row->ubica ){
					// Guarda la transferencia
					if($can>0){
						$_POST = $item;
						ob_start();
							$this->dataedit();
							$sal=ob_get_contents();
						@ob_end_clean();
						$jsal = json_decode($sal);
						if($jsal->status=='B'){
							$rt['status']   = 'B';
							$rt['mensaje'] .= 'Problemas al transferir al almacen '.$ubica.': '.$jsal->mensaje;
						}
						$this->chrepetidos=array();
						$this->validation->clean();
					}
					// Reinicia los contadores
					$can   = 0;
					$i     = 0;
					$item  = array();
					$item['envia']   = $envia;
					$item['fecha']   = $fecha;
					$item['observ1'] = 'Distribucion del '.$row->ptransfer.' desde '.$envia.' => '.$row->ubica;
					$item['recibe']  = $row->ubica;
					$ubica  = $row->ubica;

				}
				// revisa si la cantidad es suficiente
				$mSQL = 'SELECT existen FROM itsinv WHERE codigo='.$this->db->escape($row->codigo).' AND alma='.$this->db->escape($envia);
				$cana = $this->datasis->dameval($mSQL);
				if ( $cana >= $row->tran ){
					$item['codigo_'.$i]   = $row->codigo;
					$item['cantidad_'.$i] = $row->tran;
					$item['descrip_'.$i]  = $row->descrip;
					$i++;
					$can++;
				}
			}
			// El ultimo
			if($can>0){
				$_POST = $item;
				ob_start();
					$this->dataedit();
					$sal=ob_get_contents();
				@ob_end_clean();
				$jsal = json_decode($sal);
				if($jsal->status=='B'){
					$rt['status']   = 'B';
					$rt['mensaje'] .= 'Problemas al transferir al almacen '.$ubica.': '.$jsal->mensaje;
				}
				$this->chrepetidos=array();
				$this->validation->clean();
			}
			
		} else {
			echo 'No hay productos con cantidades';
			//echo '<input type="button" value="Cerrar" style="background-color:#245f91; color:#fff;font-weight:bold;" onclick="window.close();">';
			return false;
			$rt['status']= 'A';
		}

		if (empty($rt['mensaje'])) $rt['mensaje'] = 'Distribucion realizada';
		echo $rt['mensaje'];
		return true;
	}

	//******************************************************************
	// Convierte pedido a transferencia
	function recibepfac($status='insert') {
		$this->_url = $this->url.'dataedit/insert';
		$id     = $this->input->post('mid');
		$numero = $this->input->post('pnum');
		$alma = $this->input->post('alma');
		$cod_cli =  $this->input->post('ccli');

		$sel=array('a.numero','a.fecha','a.vence','a.cod_cli','a.rifci','a.nombre','a.direc','a.dire1','a.unidades',
		'a.totals','a.iva','a.totalg','a.status','a.factura','a.usuario','a.estampa','a.transac','a.zona','a.bultos');
		$this->db->select($sel);
		$this->db->from('pfac AS a');
		$this->db->where('a.numero IN('.$numero.')');
		$query = $this->db->get();

		if($query->num_rows()>0 && $status=='N'){
			$row = $query->row();
			// En proceso no se debe facturar
			$_POST=array(
				'btn_submit' => 'Guardar',
				'fecha'      => inputDateFromTimestamp(mktime(0,0,0)),
				'envia'      => '0001',
				'recibe'     => $alma,
				'observ1'    => $numero.' Desde el pedido ',
				'cliente'	 => $cod_cli
			);

			$itsel=array('a.codigoa','a.desca','a.cana','a.preca','a.tota','a.lote','a.costo','a.usuario','a.transac');
			$this->db->select($itsel);
			$this->db->from('itpfac AS a');
			$this->db->where('a.numa = "'.$numero.'"');
			$qquery = $this->db->get();
			$i=0;
			foreach ($qquery->result() as $itrow){
				$_POST["codigo_${i}"]   = rtrim($itrow->codigoa);
				$_POST["descrip_${i}"]  = rtrim($itrow->desca);
				$_POST["cantidad_${i}"] = $itrow->cana;				
				$_POST["precio1_${i}"]  = $itrow->tota;
				$_POST["precio2_${i}"]  = $itrow->tota;
				$_POST["precio3_${i}"]  = $itrow->tota;
				$_POST["precio4_${i}"]  = $itrow->tota;
				$_POST["lote_${i}"]     = $itrow->lote;
				$_POST["iva_${i}"]      = 0;
				$i++;
			}

			/*$data = array(
				'numero' => $numero
			);	

			echo json_encode($data);*/

		    $this->_modifica = true;
			$this->dataedit();

		}
	}


	//******************************************************************
	// Instalador
	function instalar(){
		$campos=$this->db->list_fields('stra');

		if(!in_array('id',$campos)){
			$this->db->query('ALTER TABLE stra DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE stra ADD UNIQUE INDEX numero (numero)');
			$this->db->query('ALTER TABLE stra ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if(!in_array('proveed',    $campos)) $this->db->query('ALTER TABLE stra ADD COLUMN proveed  VARCHAR(5) NULL DEFAULT NULL COMMENT "Para el caso de las transferencias por RMS"');
		if(!in_array('cliente',    $campos)) $this->db->query('ALTER TABLE stra ADD COLUMN cliente  VARCHAR(5) NULL DEFAULT NULL');
		if(!in_array('ordp',       $campos)) $this->db->query('ALTER TABLE stra ADD COLUMN ordp     VARCHAR(8) NULL DEFAULT NULL');
		if(!in_array('esta',       $campos)) $this->db->query('ALTER TABLE stra ADD COLUMN esta     VARCHAR(5) NULL DEFAULT NULL ');
		if(!in_array('tipoordp',   $campos)) $this->db->query('ALTER TABLE stra ADD COLUMN tipoordp CHAR(1) NULL DEFAULT NULL COMMENT "Si es entrega a estacion o retiro de estacion"');
		if(!in_array('condiciones',$campos)) $this->db->query('ALTER TABLE stra ADD COLUMN condiciones TEXT NULL DEFAULT NULL');

		$esta = intval($this->datasis->dameval('SELECT count(*) AS cana FROM tmenus WHERE modulo="STRA" AND secu=5 '));
		if( $esta == 0 ){
			$mSQL="INSERT INTO tmenus (modulo, secu, titulo, mensaje, ejecutar) VALUES ('STRA',5,'Eliminar','Eliminar Registro', 'BORR_REG()')";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('itstra');
		if(!in_array('id',$campos)){
			$this->db->query("ALTER TABLE itstra ADD COLUMN id INT(11) NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)");
			$this->db->query("ALTER TABLE itstra ADD UNIQUE INDEX numero_codigo (numero, codigo)");
		}
		if(!in_array('lote',  $campos)) $this->db->query('ALTER TABLE itstra ADD lote VARCHAR(12) NULL DEFAULT "" ');
	}
}
