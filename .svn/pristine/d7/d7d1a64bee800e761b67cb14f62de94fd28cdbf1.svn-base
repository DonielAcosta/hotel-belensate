<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Prmo extends Controller {
	var $mModulo = 'PRMO';
	var $titp    = 'Otros Movimientos';
	var $tits    = 'Otros Movimientos';
	var $url     = 'finanzas/prmo/';

	function Prmo(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PRMO', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'52C','titulo'=>'Otros Movimientos','mensaje'=>'Otros Movimientos','panel'=>'TESORERIA','ejecutar'=>'finanzas/prmo','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>900,'alto'=>600));
		//$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$grid->setHeight('230');

		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		$readyLayout = $grid->readyLayout2( 212	, 115, $param['grids'][0]['gridname']);

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'imprime','img'=>'assets/default/images/print.png','alt' => 'Reimprimir',         'label'=>'Reimprimir Documento'));
		if($this->datasis->sidapuede('PRMO','INCLUIR%')){
			$grid->wbotonadd(array('id'=>'prmo1'  ,'img'=>'images/mano.png',          'alt' => '1-Prestamo Otorgado',        'label'=>'Prestamo Otorgado',     'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'prmo2'  ,'img'=>'images/check.png',         'alt' => '2-Prestamo Recibido',        'label'=>'Prestamo Recibido',     'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'prmo3'  ,'img'=>'images/face-sad.png',      'alt' => '3-Cheq Devuelto Cliente',    'label'=>'Cheq Devuelto Cliente', 'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'prmo4'  ,'img'=>'images/face-surprise.png', 'alt' => '4-Cheq Devuelto Proveed',    'label'=>'Cheq Devuelto Proveed', 'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'prmo5'  ,'img'=>'images/dinero.png',        'alt' => '5-Deposito por Analizar',    'label'=>'Deposito por Analizar', 'tema'=>'anexos'));
			$grid->wbotonadd(array('id'=>'prmo6'  ,'img'=>'images/retencion.gif',     'alt' => '6-Cargos Indebidos en Banco','label'=>'Cargos Indebidos',      'tema'=>'anexos'));
		}
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'] );

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['centerpanel'] = $centerpanel;
		$param['readyLayout'] = $readyLayout;
		$param['listados']    = $this->datasis->listados('PRMO', 'JQ');
		$param['otros']       = $this->datasis->otros('PRMO', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1','blitzer');
		$param['bodyscript']  = $bodyscript;
		$param['funciones']   = $funciones;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript($grid0){
		$bodyscript = '		<script type="text/javascript">';

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Transaccion invalida</h1>");
			}
		};';

		$bodyscript .= '
		function prmoadd(){
			$.prompt("<h1>Opcion no disponible</h1>");
		};';

		$bodyscript .= '
		function prmoedit(){
			$.prompt("<h1>Opcion no disponible</h1>");
		};';

		$bodyscript .= '
		function prmoshow(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret   = $("#newapi'.$grid0.'").getRowData(id);
				var tipop = $(ret.tipop).attr("data-tipop");
				$.post("'.site_url($this->url).'/deprmo"+tipop+"/show/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog("open");
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function prmodel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'deprmodel/do_delete').'/"+id, function(data){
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

	// Prestamo Otorgado CxC
	$bodyscript .= '
	$("#prmo1").click( function() {
		$.post("'.site_url($this->url.'deprmo1/create').'",
		function(data){
			
			$("#fedita").dialog( {height: 570, width: 560, title: "Prestamo Otorgado"} );
			$("#fedita").html(data);
			$("#fedita").dialog({
							open: function(event, ui) {
								
								$(".ui-dialog-content").css("border-radius", "25px");
							
								$(".ui-dialog-titlebar").css("border-radius", "25px");
								$(".ui-resizable").css("border-radius", "10px");
								$(".ui-dialog-titlebar-close").css("border-radius", "10px");
							
								
								$(".ui-dialog-titlebar").css("background", "#012061");
							}
						});
						$("#fedita").dialog("open");
		})
	});';
	// Prestamo Recibido
$bodyscript .= '
$("#prmo2").click( function() {
	$.post("'.site_url($this->url.'deprmo2/create').'",
	function(data){
		$("#fedita").dialog( {height: 560, width: 560, title: "Prestamo Recibido"}  );
		$("#fedita").html(data);
		$("#fedita").dialog({
			open: function(event, ui) {
				
				$(".ui-dialog-content").css("border-radius", "25px");
			
				$(".ui-dialog-titlebar").css("border-radius", "25px");
				$(".ui-resizable").css("border-radius", "10px");
				$(".ui-dialog-titlebar-close").css("border-radius", "10px");
				
				
				$(".ui-dialog-titlebar").css("background", "#388E3C");
			}
		});
		$("#fedita").dialog("open");
		
	})
});';

		// Cheque devuelto de Cliente
		$bodyscript .= '
		$("#prmo3").click( function() {
			$.post("'.site_url($this->url.'deprmo3/create').'",
			function(data){
				$("#fedita").dialog( {height: 400, width: 610, title: "Cheque devuelto de Cliente"} );
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		});';

		// Cheque devuelto de Proveedor
		$bodyscript .= '
		$("#prmo4").click( function() {
			$.post("'.site_url($this->url.'deprmo4/create').'",
			function(data){
				$("#fedita").dialog( {height: 400, width: 610, title: "Cheque devuelto de Proveedor"} );
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		});';

	// Depositos por Analizar
	$bodyscript .= '
	$("#prmo5").click( function() {
		$.post("'.site_url($this->url.'deprmo5/create').'",
		function(data){
			$("#fedita").dialog( {height: 420, width: 501, title: "Depositos por Analizar"} );
			$("#fedita").html(data);
			$("#fedita").dialog({
				open: function(event, ui) {
					
					$(".ui-dialog-content").css("border-radius", "25px");
				
					$(".ui-dialog-titlebar").css("border-radius", "25px");
					$(".ui-resizable").css("border-radius", "10px");
					$(".ui-dialog-titlebar-close").css("border-radius", "10px");
					
					
					$(".ui-dialog-titlebar").css("background", "#E65100");
				}
			});
			$("#fedita").dialog( "open" );
		})
	});';

		// Cargos Indebidos
		$bodyscript .= '
		$("#prmo6").click( function() {
			$.post("'.site_url($this->url.'deprmo6/create').'",
			function(data){
				$("#fedita").dialog( {height: 400, width: 610, title: "Cargos indebidos"} );
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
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
									$.prompt("Registro Guardado");
									$("#fedita").dialog( "close" );
									grid.trigger("reloadGrid");
									window.open(\''.site_url($this->url.'prmoprint').'/\'+json.pk.id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
									return true;
								} else {
									$.prompt(json.mensaje);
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

		$bodyscript .= '
			$("#imprime").click( function(){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					window.open(\''.site_url($this->url.'prmoprint').'/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
				}else{
					$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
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

		$grid->addField('tipop');
		$grid->label('Tip.Op');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.tipop !== undefined){
					if(aData.tipop=="1"){
						tips = "Prestamo otrogado";
					}else if(aData.tipop=="2"){
						tips = "Prestamo recibido";
					}else if(aData.tipop=="3"){
						tips = "Cheq Devuelto cliente";
					}else if(aData.tipop=="4"){
						tips = "Cheq Devuelto proveedor";
					}else if(aData.tipop=="5"){
						tips = "Deposito por analizar";
					}else if(aData.tipop=="6"){
						tips = "Cargos indebidos Banco";
					}else{
						tips = aData.tipo_doc;
					}
				}
				return \'title="\'+tips+\'"\';
			}',
			'formatter'     => 'function(el, val, opts){
				var rt="";
				if(el!==undefined){
					     if(el == "1") rt=\'<div data-tipop="\'+el+\'"><img src="'.base_url().'images/mano.png"          width="12" border="0" /> <b>\'+el+\'</b></div>\';
					else if(el == "2") rt=\'<div data-tipop="\'+el+\'"><img src="'.base_url().'images/check.png"         width="12" border="0" /> <b>\'+el+\'</b></div>\';
					else if(el == "3") rt=\'<div data-tipop="\'+el+\'"><img src="'.base_url().'images/face-sad.png"      width="12" border="0" /> <b>\'+el+\'</b></div>\';
					else if(el == "4") rt=\'<div data-tipop="\'+el+\'"><img src="'.base_url().'images/face-surprise.png" width="12" border="0" /> <b>\'+el+\'</b></div>\';
					else if(el == "5") rt=\'<div data-tipop="\'+el+\'"><img src="'.base_url().'images/dinero.png"        width="12" border="0" /> <b>\'+el+\'</b></div>\';
					else if(el == "6") rt=\'<div data-tipop="\'+el+\'"><img src="'.base_url().'images/retencion.gif"     width="12" border="0" /> <b>\'+el+\'</b></div>\';
					             else  rt=\'<div data-tipop="\'+el+\'" ><b>\'+el+\'</b></div>\';
				}
				return rt;
			}'
		));
		$grid->addField('codban');
		$grid->label('C.Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));

		$grid->addField('banco');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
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

	

		$grid->addField('numche');
		$grid->label('Num.Ref.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));



		$grid->addField('clipro');
		$grid->label('Cli/Pro');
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
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('docum');
		$grid->label('Documento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('banco');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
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


		$grid->addField('montod');
		$grid->label('Monto $');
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

		$grid->addField('cuotas');
		$grid->label('Cuotas');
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


		$grid->addField('observa1');
		$grid->label('Observaci&oacute;n 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('observa2');
		$grid->label('Observaci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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
			'formatter'     => 'ltransac',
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


		$grid->addField('cadano');
		$grid->label('Cadano');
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


		$grid->addField('apartir');
		$grid->label('Apartir');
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


		$grid->addField('negreso');
		$grid->label('N.Egreso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('ningreso');
		$grid->label('N.Ingreso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('retencion');
		$grid->label('Retenci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:14, maxlength: 14 }',
		));


		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('remision');
		$grid->label('Remisi&oacute;n');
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
		$grid->setHeight('200');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    false);
		$grid->setEdit(   false);
		$grid->setDelete( $this->datasis->sidapuede('PRMO','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PRMO','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: prmoadd, editfunc: prmoedit, delfunc: prmodel, viewfunc: prmoshow');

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
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('prmo');

		$response   = $grid->getData('prmo', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
		$mcodp  = '??????';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'Deshabilitado';
		} elseif($oper == 'edit') {
			//$nuevo  = $data[$mcodp];
			//$anterior = $this->datasis->dameval("SELECT $mcodp FROM prmo WHERE id=$id");
			//if ( $nuevo <> $anterior ){
			//	//si no son iguales borra el que existe y cambia
			//	$this->db->query("DELETE FROM prmo WHERE $mcodp=?", array($mcodp));
			//	$this->db->query("UPDATE prmo SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
			//	$this->db->where("id", $id);
			//	$this->db->update("prmo", $data);
			//	logusu('PRMO',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
			//	echo "Grupo Cambiado/Fusionado en clientes";
			//} else {
			//	unset($data[$mcodp]);
			//	$this->db->where("id", $id);
			//	$this->db->update('prmo', $data);
			//	logusu('PRMO',"Grupo de Cliente  ".$nuevo." MODIFICADO");
			//	echo "$mcodp Modificado";
			//}
			echo 'Deshabilitado';
		} elseif($oper == 'del') {
			echo 'Deshabilitado';
		}
	}

	function chenlacepers($cuotas){
		$clipro  = $this->input->post('clipro');
		$dbclipro= $this->db->escape($clipro);

		$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM pers WHERE enlace=${dbclipro}"));
		if($check==0){
			$this->validation->set_message('chenlacepers', 'No existe un trabajador enlazado al cliente '.$clipro.', no es posible descontar por nomina');
			return false;
		}
		return true;
	}

	function chdocum($numche){
		$cod_cli  = $this->input->post('clipro');
		$dbcod_cli= $this->db->escape($cod_cli);

		$pnumche  = str_replace('\'','',$numche);
		$pnumche  = str_replace('"','',$pnumche);
		$pnumche  = str_replace('`','',$pnumche);
		$pnumche  = preg_quote($pnumche);
		$dbnumche = preg_replace('/^0+/', '',trim($pnumche));

		$mSQL="SELECT COUNT(*) AS cana
			FROM sfpa AS a
		WHERE a.cod_cli=${dbcod_cli} AND a.tipo IN ('CH','DE') AND
		TRIM(a.num_ref) REGEXP '^0*${dbnumche} *$'";
		$cana = $this->datasis->dameval($mSQL);
		if($cana>0){
			return true;
		}
		$this->validation->set_message('chdocum', 'No existe el cheque '.$numche.' relacionado al cliente');
		//return false;
		return true;
	}


	function prmoprint($id){
		$dbid    = $this->db->escape($id);
		$tipo    = $this->datasis->dameval('SELECT tipop   FROM prmo WHERE id='.$dbid);
		$transac = $this->datasis->dameval('SELECT transac FROM prmo WHERE id='.$dbid);

		switch($tipo){
			case '1':
				//Prestamo otrogado
				redirect('formatos/descargar/PRMOOD/'.$id);
				break;
			case '2':
				//Prestamo recibido
				redirect('formatos/descargar/PRMOR/'.$id);
				break;
			case '3':
				//Cheq Devuelto cliente
				$hay = $this->datasis->dameval('SELECT count(*) FROM otin WHERE tipo_doc="ND" AND transac="'.$transac.'"');
				if ( $hay == 1 ){
					$idot = $this->datasis->dameval('SELECT id FROM otin WHERE transac="'.$transac.'"');
					redirect('ventas/otin/dataprint/modify/'.$idot);
				} else
					redirect('formatos/descargar/PRMOCC/'.$id);


				break;
			case '4':
				//Cheq Devuelto proveedor
				redirect('formatos/descargar/PRMOCP/'.$id);
				break;
			case '5':
				//Deposito por analizar
				redirect('formatos/descargar/PRMODA/'.$id);
				break;
			case '6':
				//Cargos indebidos Banco
				redirect('formatos/descargar/PRMOCI/'.$id);
				break;
			default:
				echo 'Formato no definido';
		}
	}

	//******************************************************************
	// Dataedit para Todos
	//
	function deprmo(){
		$this->rapyd->load('dataedit');

		$script = '
		$(function(){
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
			$("#fecha1c").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$edit = new DataEdit('', 'prmo');

		$edit->on_save_redirect=false;
		$edit->back_url = '';

		$edit->script($script,'create');
		$edit->script($script,'modify');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );


		// Campos Ocultos
		$edit->tipop = new hiddenField('Tipop','tipop');
		$edit->tipop->insertValue = '1';
		$edit->numero = new hiddenField('Numero','numero');

		$edit->clipro = new inputField('Cliente','clipro');
		$edit->clipro->size =7;
		$edit->clipro->rule  = 'required';
		$edit->clipro->maxlength =15;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =40;
		$edit->nombre->maxlength =40;
		$edit->nombre->readonly = true;
		$edit->nombre->type  = 'inputhidden';

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->size =12;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue=date('Y-m-d');
		$edit->fecha->calendar = false;
		$edit->fecha->onchange = 'fechadocu();';

		$edit->codban = new dropdownField('Caja o Banco','codban');
		$edit->codban->option('','Seleccionar');
		$edit->codban->options("SELECT codbanc, CONCAT_WS('-',codbanc,banco) AS label FROM banc WHERE activo='S' AND codbanc>'00' ORDER BY tbanco='CAJ' , codbanc");
		$edit->codban->rule  = 'required';
		$edit->codban->style = 'width:230px;';
		$edit->codban->onchange = 'tipoopera2();';

		$edit->numche = new inputField('N&uacute;mero','numche');
		$edit->numche->rule='';
		$edit->numche->size =13;
		$edit->numche->maxlength =12;

		$edit->benefi = new inputField('Beneficiario','benefi');
		$edit->benefi->rule='';
		$edit->benefi->size =32;
		$edit->benefi->maxlength =30;

		$edit->comprob = new inputField('Comprobante','comprob');
		$edit->comprob->rule='';
		$edit->comprob->size =8;
		$edit->comprob->maxlength =6;

		$edit->docum = new inputField('Documento','docum');
		$edit->docum->rule='';
		$edit->docum->size =13;
		$edit->docum->maxlength =12;

		$edit->banco = new inputField('Banco','banco');
		$edit->banco->rule='';
		$edit->banco->size =12;
		$edit->banco->maxlength =10;

		$edit->moneda = new inputField('Moneda','moneda');
		$edit->moneda->rule='';
		$edit->moneda->size =12;
		$edit->moneda->maxlength =10;

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='required|numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =15;
		$edit->monto->maxlength =13;
		$edit->monto->onkeyup = 'fechadocu();';
		$edit->monto->insertValue = '0.00';

		$edit->montod = new hiddenField('Monto$','montod');
		$edit->montod->rule='required|numeric';
		$edit->montod->css_class='inputnum';
		$edit->montod->size =15;
		$edit->montod->maxlength =13;
		$edit->montod->insertValue = '0.00';

		$edit->cuotas = new inputField('Nro. de Cuotas','cuotas');
		$edit->cuotas->rule='integer|callback_chenlacepers';
		$edit->cuotas->css_class='inputonlynum';
		$edit->cuotas->size =4;
		$edit->cuotas->maxlength =2;

		$edit->mcuota = new inputField('Forzar','mcuota');
		$edit->mcuota->rule='numeric';
		$edit->mcuota->css_class='inputnum';
		$edit->mcuota->size =10;
		$edit->mcuota->maxlength =13;

		$edit->cflat = new inputField('Comision Flat','cflat');
		$edit->cflat->rule='numeric';
		$edit->cflat->css_class='inputnum';
		$edit->cflat->size =10;
		$edit->cflat->maxlength =13;

		$edit->interes = new inputField('Interes mensual%','interes');
		$edit->interes->rule='numeric';
		$edit->interes->css_class='inputnum';
		$edit->interes->size =10;
		$edit->interes->maxlength =13;

		$edit->monto1i = new inputField('Monto 1era cuota','monto1i');
		$edit->monto1i->rule='numeric';
		$edit->monto1i->css_class='inputnum';
		$edit->monto1i->size =10;
		$edit->monto1i->maxlength =13;

		$edit->fecha1c = new dateonlyField('Fecha 1era Cuota','fecha1c');
		$edit->fecha1c->rule        = 'chfecha';
		$edit->fecha1c->size        = 12;
		$edit->fecha1c->maxlength   =  8;
		$edit->fecha1c->calendar    = false;
		$edit->fecha1c->insertValue =  date('Y-m-d',mktime(0, 0, 0, date('m'), date('d')+30, date('Y')));

		$edit->vence = new dateonlyField('Fecha de Vencimiento','vence');
		$edit->vence->rule        = 'chfecha';
		$edit->vence->size        = 12;
		$edit->vence->maxlength   =  8;
		$edit->vence->calendar    = false;
		$edit->vence->insertValue =  date('Y-m-d',mktime(0, 0, 0, date('m'), date('d')+30, date('Y')));

		$edit->observa1 = new inputField('Observaciones','observa1');
		$edit->observa1->rule='';
		$edit->observa1->size =52;
		$edit->observa1->maxlength =50;
		$edit->observa1->style ='border-radius:5px; margin-top:5px;';

		$edit->observa2 = new inputField('','observa2');
		$edit->observa2->rule='';
		$edit->observa2->size =52;
		$edit->observa2->maxlength =50;
		$edit->observa2->style ='border-radius:5px; margin-top:5px;';

		$edit->transac = new inputField('Transac','transac');
		$edit->transac->rule='';
		$edit->transac->size =10;
		$edit->transac->maxlength =8;

		$edit->cadano = new inputField('Cadano','cadano');
		$edit->cadano->rule='integer';
		$edit->cadano->css_class='inputonlynum';
		$edit->cadano->size =8;
		$edit->cadano->maxlength =6;

		$edit->apartir = new inputField('Apartir','apartir');
		$edit->apartir->rule='integer';
		$edit->apartir->css_class='inputonlynum';
		$edit->apartir->size =8;
		$edit->apartir->maxlength =6;

		$edit->negreso = new inputField('Negreso','negreso');
		$edit->negreso->rule='';
		$edit->negreso->size =10;
		$edit->negreso->maxlength =8;

		$edit->ningreso = new inputField('Ningreso','ningreso');
		$edit->ningreso->rule='';
		$edit->ningreso->size =10;
		$edit->ningreso->maxlength =8;

		$edit->retencion = new inputField('Retenci&oacute;n','retencion');
		$edit->retencion->rule='';
		$edit->retencion->size =16;
		$edit->retencion->maxlength =14;

		$edit->factura = new inputField('Factura','factura');
		$edit->factura->rule='';
		$edit->factura->size =14;
		$edit->factura->maxlength =12;

		$edit->remision = new dateonlyField('Remision','remision');
		$edit->remision->rule='chfecha';
		$edit->remision->size =10;
		$edit->remision->maxlength =8;

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		return $edit;
	}

	function deprmodel(){
		$this->rapyd->load('dataedit');
		$edit = $this->deprmo();
		$this->dataedit($edit);
	}

	//******************************************************************
	// Dataedit para Prestamo Otorgado
	//
	function deprmo1(){

		$this->rapyd->load('dataedit');
		$edit = $this->deprmo();

		// script para buscar cheque
		$script= '
		$("#numche").change( function() {
			$("#observa2").val("BANCO/CAJA ("+$("#codban").val()+") "+$("#tipo").val()+" "+$("#numche").val() );
		});
		$("#clipro").change( function() {
			$("#observa1").val("PRESTAMO OTORGADO A ("+$("#clipro").val()+") "+$("#nombre").val() );
		});

		$("#cuotas").keyup(
		function(e) {
			var monto  = Number($("#monto").val());
			var cuotas = Number($("#cuotas").val());
			var calculo = 0;
			if ( cuotas > 0 && monto > 0){
				calculo = roundNumber(monto/cuotas,2);
				$("#moncuo").text(" "+nformat(calculo,2));
			} else {
				$("#moncuo").text("");
			}
		});
		$("#cuotas").keyup();
		';

		$edit->script($this->scriptscli().$script,'modify');
		$edit->script($this->scriptscli().$script,'create');

		$edit->tipop = new hiddenField('Tipo','tipop');
		$edit->tipop->insertValue = '1';

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->option('ND','Nota Debito');
		$edit->tipo->option('CH','Cheque');  // solo si es banco
		$edit->tipo->style = 'width:120px';

		$edit->clipro = new inputField('Cliente','clipro');
		$edit->clipro->rule='';
		$edit->clipro->size =7;
		$edit->clipro->maxlength =15;
		$edit->clipro->rule  = 'required|existescli';

		$this->dataedit($edit);
	}

	//******************************************************************
	// Dataedit para Prestamo Recibido
	//
	function deprmo2(){

		$this->rapyd->load('dataedit');
		$edit = $this->deprmo();

		// script para buscar cheque
		$script= '
		$("#numche").change( function() {
			$("#observa2").val("BANCO/CAJA ("+$("#codban").val()+") "+$("#tipo").val()+" "+$("#numche").val() );
		});
		$("#clipro").change( function() {
			$("#observa1").val("PRESTAMO RECIBIDO DE ("+$("#clipro").val()+") "+$("#nombre").val() );
		});
		$("#cuotas").change( function() {
			monto = Number($("#monto").val());
			ncuotas = Number($("#cuotas").val());
			montoc = roundNumber(monto/ncuotas,2);
			$("#mcuota").val(montoc);
		});

		$("#interes").change( function() {
			monto   = Number($("#monto").val());
			interes = Number($("#interes").val());
			montoc = roundNumber(monto*interes/100,2);
			$("#monto1i").val(montoc);
		});

		';

		$edit->script($this->scriptsprv().$script,'modify');
		$edit->script($this->scriptsprv().$script,'create');

		$edit->tipop = new hiddenField('Tipop','tipop');
		$edit->tipop->insertValue = '2';

		$edit->clipro = new inputField('Proveedor','clipro');
		$edit->clipro->rule  = 'required';
		$edit->clipro->size  = 7;
		$edit->clipro->maxlength =15;
		$edit->clipro->rule  = 'required|existesprv';

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->option('NC','Nota Credito');  // solo si es banco
		$edit->tipo->option('DE','Deposito');
		$edit->tipo->style = 'width:120px';

		$edit->cuotas = new inputField('Nro. de Cuotas','cuotas');
		$edit->cuotas->rule='integer';
		$edit->cuotas->css_class='inputonlynum';
		$edit->cuotas->size =4;
		$edit->cuotas->maxlength =2;

		$edit->mcuota = new inputField('Monto de la cuota','mcuota');
		$edit->mcuota->rule='numeric';
		$edit->mcuota->css_class='inputnum';
		$edit->mcuota->size =10;
		$edit->mcuota->maxlength =13;

		$edit->moneda = new inputField('Moneda','moneda');
		$edit->moneda->rule='';
		$edit->moneda->size =12;
		$edit->moneda->maxlength =10;

		$this->dataedit($edit);
	}


	//******************************************************************
	// Dataedit para Cheque devuelto de Cliente
	//
	function deprmo3(){

		// script para buscar cheque
		$script= '
		$(function(){
			$("#docum").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
				$.ajax({
					url:  "'.site_url('ajax/buscachequecli').'",
					type: "POST",
					dataType: "json",
					data: { q: req.term, cod_cli: $("#clipro").val() },
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$("#monto").val("");
								$("#tipoch").val("");
								$("#tipoch_val").text("");
								$("#codban").val("");
								showhide();
							}else{
								if(data.length==1){
									$("#docum").data("ui-autocomplete")._trigger("select", "autocompleteselect", {item : data[0]});
									$("#docum").autocomplete("close");
								}else{
									$.each(data, function(i, val){ sugiere.push( val );});
								}
							}
							add(sugiere);
						},
				})
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#docum").attr("readonly", "readonly");
					//$("#monto").attr("readonly", "readonly");
					$("#monto").val(ui.item.monto);
					$("#docum").val(ui.item.num_ref);
					$("#tipoch").val(ui.item.tipo);
					$("#tipoch_val").text(ui.item.tipo);
					if(ui.item.tipo=="DE"){
						$("#codban").val(ui.item.banco);
					}
					showhide();
					setTimeout(function(){  $("#docum").removeAttr("readonly"); }, 1500);
				}
			});
			$("#clipro").change( function() {
				$("#observa1").val("CHEQUE DEVUELTO ("+$("#clipro").val()+") "+$("#nombre").val() );
			});

			showhide();
		});

		function showhide(){
			var tipo = $("#tipoch").val();
			if(tipo=="DE"){
				$("#banco").show();
				$("#nchdep").show();
			}else{
				$("#banco").hide();
				$("#nchdep").hide();
			}
		}
		';


		$this->rapyd->load('dataedit');
		$edit = $this->deprmo();

		$edit->script($this->scriptscli().$script,'modify');
		$edit->script($this->scriptscli().$script,'create');

		$edit->tipop = new hiddenField('Tipop','tipop');
		$edit->tipop->insertValue = '3';

		$edit->clipro = new inputField('Cliente','clipro');
		$edit->clipro->rule  = 'required|existescli';
		$edit->clipro->size =7;
		$edit->clipro->maxlength =15;

		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'ND';

		$edit->numche->label  = 'Nota D&eacute;bito';
		$edit->numche->title  = 'N&uacute;mero de la Nota D&eacute;bito en el banco';
		$edit->docum->label   = 'Cheque/Deposito';
		$edit->docum->rule    = 'required|trim|callback_chdocum';
		$edit->docum->title  = 'N&uacute;mero del cheque o del deposito que contenia el cheque';

		$edit->codban = new dropdownField('Depositado en','codban');
		$edit->codban->option('','Seleccionar');
		$edit->codban->options("SELECT codbanc, CONCAT_WS('-',codbanc,banco) AS label FROM banc WHERE activo='S' AND codbanc>'00' AND tbanco!='CAJ' ORDER BY codbanc");
		$edit->codban->style = 'width:230px;';
		$edit->codban->rule  = 'required';

		$edit->tipoch = new inputField('Tipo Doc','tipoch');
		//$edit->tipoch->readonly  = true;
		$edit->tipoch->type      = 'inputhidden';
		$edit->tipoch->size      = 2;
		$edit->tipoch->maxlength = 2;

		$edit->gastoadm = new inputField('Cargo por Gastos Administrativos ','gastoadm');
		$edit->gastoadm->rule='numeric';
		$edit->gastoadm->css_class='inputnum';
		$edit->gastoadm->size =10;
		$edit->gastoadm->maxlength =13;

		$edit->banco = new dropdownField('Banco', 'banco');
		$edit->banco->option('','Banco del cheque');
		$edit->banco->options('SELECT cod_banc,nomb_banc FROM tban WHERE cod_banc<>\'CAJ\' AND activo=\'S\'');
		$edit->banco->style  ='width:150px;';
		$edit->docum->title  ='Banco al que pertenece el cheque';
		$edit->banco->rule   ='condi_required|callback_chtipo[<#i#>]';

		$edit->nchdep = new inputField('N&uacute;mero cheque','nchdep');
		$edit->nchdep->rule='';
		$edit->nchdep->size =20;
		$edit->nchdep->maxlength =20;
		$edit->nchdep->title  = 'N&uacute;mero del cheque que fue depositado';
		$edit->nchdep->placeholder= 'N&uacute;mero de cheque';

		$this->dataedit($edit);
	}


	//******************************************************************
	// Dataedit para Cheque devuelto a Proveedor
	//
	function deprmo4(){

		$this->rapyd->load('dataedit');
		$edit = $this->deprmo();

		// script para buscar cheque
		$script= '
		$("#docum").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
			$.ajax({
				url:  "'.site_url('ajax/buscachequeprv').'",
				type: "POST",
				dataType: "json",
				data: { q: req.term, cod_prv: $("#clipro").val(), codbanc: $("#codban").val() },
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$("#docum").val("");
						}else{
							$.each(data, function(i, val){ sugiere.push( val );});
						}
						add(sugiere);
					},
			})},
			minLength: 2,
			select: function( event, ui ) {
				$("#docum").attr("readonly", "readonly");
				$("#monto").attr("readonly", "readonly");
				$("#monto").val(ui.item.monto);
				$("#docum").val(ui.item.num_ref);
				setTimeout(function() {  $("#docum").removeAttr("readonly"); }, 1500);
			}
		});
		$("#docum").keyup( function() {
			$("#observa1").val("CHEQUE DEVUELTO DE PROVEEDOR # "+$("#docum").val() );
			$("#observa2").val($("#codban").val() );
		});';


		$edit->script($this->scriptsprv().$script,'modify');
		$edit->script($this->scriptsprv().$script,'create');

		$edit->tipop = new hiddenField('Tipop','tipop');
		$edit->tipop->insertValue = '4';

		$edit->clipro = new inputField('Proveedor','clipro');
		$edit->clipro->rule  = 'required|existesprv';
		$edit->clipro->size =7;
		$edit->clipro->maxlength =15;

		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'NC';

		$edit->numche->label  = 'Nota Credito';
		$edit->docum->label   = 'Nro de Cheque';

		$edit->codban = new dropdownField('Banco','codban');
		$edit->codban->option('','Seleccionar');
		$edit->codban->options("SELECT codbanc, CONCAT_WS('-',codbanc,banco) AS label FROM banc WHERE activo='S' AND codbanc>'00' AND tbanco!='CAJ' ORDER BY codbanc");
		$edit->codban->style = 'width:210px;';

		$edit->moneda = new inputField('Moneda','moneda');
		$edit->moneda->rule='';
		$edit->moneda->size =12;
		$edit->moneda->maxlength =10;
		$this->dataedit($edit);
	}

	//******************************************************************
	// Dataedit para Deposito por Analizar
	//
	function deprmo5(){

		$this->rapyd->load('dataedit');
		$edit = $this->deprmo();

		// script para la observacion
		$script= '

		$("#clipro").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
				$.ajax({
					url:  "'.site_url('ajax/buscasprv').'",
					type: "POST",
					dataType: "json",
					data: { "q" : req.term },
					success:
						function(data){
							$("#nombre").val("");
							$("#nombre_val").text("");

							var sugiere = [];
							if(data.length==0){
								$("#nombre").val("");
								$("#nombre_val").text("");
							}else if(data.length==1){
								$("#clipro").data("ui-autocomplete")._trigger("select", "autocompleteselect", {item : data[0]});
								$("#clipro").autocomplete("close");
							}else{
								$.each(data, function(i, val){ sugiere.push( val );});
							}
							add(sugiere);
						},
				})
			},
			minLength: 2,
			select: function( event, ui ) {
				$("#clipro").attr("readonly", "readonly");
				$("#nombre").val(ui.item.nombre);
				$("#nombre_val").text(ui.item.nombre);
				$("#clipro").val(ui.item.proveed);
				setTimeout(function() {  $("#clipro").removeAttr("readonly"); }, 1500);
			}
		});

		$("#numche").change( function(){
			$("#observa1").val("DEPOSITO NO APLICADO # "+$("#numche").val()+" DEL BANCO "+$("#codban").val() );
		});
		';

		$edit->script($script,'modify');
		$edit->script($script,'create');

		$edit->tipop = new hiddenField('Tipop','tipop');
		$edit->tipop->insertValue = '5';

		$edit->clipro = new inputField('Proveedor','clipro');
				$edit->clipro->rule  = 'required|existesprv';
		$edit->clipro->size =7;
		$edit->clipro->maxlength =15;

		//$edit->clipro->insertValue = '';
		//$edit->clipro->rule  = '';

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->option('DE','Deposito');
		$edit->tipo->option('NC','Nota Credito');  // solo si es banco
		$edit->tipo->style = 'width:100px';

		$edit->codban = new dropdownField('Banco','codban');
		$edit->codban->option('','Seleccionar');
		$edit->codban->options("SELECT codbanc, CONCAT_WS('-',codbanc,banco) AS label FROM banc WHERE activo='S' AND codbanc>'00' AND tbanco!='CAJ' ORDER BY codbanc");
		$edit->codban->style = "width:210px;";
		$edit->codban->onchange = 'tipoopera2();';

		$edit->docum->rule  = '';

		$this->dataedit($edit);
	}

	//******************************************************************
	// Dataedit para Cargos Indebidos en Banco
	//
	function deprmo6(){

		$this->rapyd->load('dataedit');
		$edit = $this->deprmo();

		// script para la observacion
		$script= '
		$("#numche").change( function() {
			$("#observa1").val("CARGO INDEBIDO # "+$("#numche").val()+" DEL BANCO "+$("#codban").val() );
		});
		';

		$edit->script($this->scriptscli().$script,'modify');
		$edit->script($this->scriptscli().$script,'create');

		$edit->tipop = new hiddenField('Tipop','tipop');
		$edit->tipop->insertValue = '6';

		$edit->clipro = new inputField('Cliente','clipro');
		$edit->clipro->rule  = 'required|existescli';
		$edit->clipro->size =7;
		$edit->clipro->maxlength =15;

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->option('ND','Nota Debito');
		$edit->tipo->option('CH','Cheque');  // solo si es banco
		$edit->tipo->style = 'width:110px';


		$this->dataedit($edit);
	}

	//******************************************************************
	// Dataedit para todos
	//
	function dataedit($edit){
		$this->rapyd->load('dataedit');

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$conten['form'] =&  $edit;
			$this->load->view('view_prmo', $conten);
		}
	}


	function _pre_insert($do){
		$numche  = $do->get('numche');

		$moneda = $do->get('moneda');

		if($moneda!='VES'){

			$montod = $do->get('monto');
			$monto = $do->get('montod');

			
		}else{

			$monto =  $do->get('monto');
			$montod = $do->get('montod');
			
		}
		$tipop   = $do->get('tipop');
		$docum   = $do->get('docum');
		$codban  = trim($do->get('codban'));

		$dbcodban= $this->db->escape($codban);

		$escaja = $this->datasis->dameval("SELECT tbanco FROM banc WHERE codbanc=".$dbcodban);

		$atipop = array('1','2','3','4','5','6');
		if(!in_array($tipop, $atipop)){
			$do->error_message_ar['pre_ins']='Tipo de Movimiento errado';
			return false;
		}

		if($monto <= 0){
			$do->error_message_ar['pre_ins']='Falta colocar el Monto';
			return false;
		}

		if(empty($escaja)){
			$do->error_message_ar['pre_ins']='Error con el banco o la caja, reintente...';
			return false;
		}

		//Validaciones PRESTAMO OTORGADO
		if($tipop == '1'){
			if($escaja == 'CAJ'){
				$numche = $this->datasis->banprox($codban);
			}else{
				if(empty($numche)){
					$do->error_message_ar['pre_ins']='Falta colocar el Numero de Documento';
					return false;
				}
				// Busca si ya esta en bmov
				$numche = str_pad($numche,12,'0',STR_PAD_LEFT);
				$esta   = $this->bmovrepe($do->get('codban'), $do->get('tipo'), $numche);

				if(!empty($esta)){
					$do->error_message_ar['pre_ins']='Movimiento ya existe en bancos ('.$esta.')';
					return false;
				}
			}

			$numero  = $this->datasis->fprox_numero('nprmo');
			$transac = $this->datasis->fprox_numero('ntransa');
			$negreso = $this->datasis->fprox_numero('negreso');
			$numche = str_pad($numche,12,'0',STR_PAD_LEFT);

			$do->set('numero', $numero);
			$do->set('transac',$transac);
			$do->set('negreso',$negreso);
			$do->set('numche', $numche);

		//Validaciones PRESTAMO RECIBIDO
		}elseif($tipop == '2'){
			if($escaja == 'CAJ'){
				$numche = $this->datasis->banprox($codban);
			}else{
				if(empty($numche)){
					$do->error_message_ar['pre_ins']='Falta colocar el Numero de Documento';
					return false;
				}
				// Busca si ya esta en bmov
				$numche = str_pad($numche,12,'0',STR_PAD_LEFT);
				$esta   = $this->bmovrepe($do->get('codban'), $do->get('tipo'), $numche);

				if(!empty($esta)){
					$do->error_message_ar['pre_ins']='Movimiento ya existe en bancos ('.$esta.')';
					return false;
				}
			}
			$numero   = $this->datasis->fprox_numero('nprmo');
			$transac  = $this->datasis->fprox_numero('ntransa');
			$ningreso = $this->datasis->fprox_numero('ningreso');
			$numche   = str_pad($numche,12,'0',STR_PAD_LEFT);

			$do->set('numero',   $numero  );
			$do->set('transac',  $transac );
			$do->set('ningreso', $ningreso);
			$do->set('numche',   $numche  );
			$do->set('cadano',   1 );
			$do->set('apartir',  $do->get('fecha')  );
			$do->set('remision', 0 );


		//Validaciones CHEQUE DEVUELTO CLIENTE
		}elseif($tipop == '3'){
			$cod_cli   = $do->get('clipro');
			$tipoch    = $do->get('tipoch');
			$dbtipoch  = $this->db->escape($tipoch);
			$dbcod_cli = $this->db->escape($cod_cli);
			$dbdocum   = $this->db->escape($docum);

			if($tipoch=='CH'){
				$sql   = "SELECT banco FROM sfpa WHERE tipo='CH' AND cod_cli=${dbcod_cli} AND num_ref=${dbdocum}";
				$banco = $this->datasis->dameval($sql);
				$do->set('banco',$banco);
			}

			if ( $this->datasis->traevalor('PRMODEV','OBLIGAR QUE EL CHEQUE DEVUELTO EXISTA') != 'N' ){
				$sql    = "SELECT monto FROM sfpa WHERE cod_cli=${dbcod_cli} AND num_ref=${dbdocum} AND tipo=${dbtipoch}";
				$retmon = $this->datasis->dameval($sql);
				$retmon = floatval($retmon);
				if($monto>$retmon){
					if($retmon==0){
						$do->error_message_ar['pre_ins']='No se encontro un cheque/deposito con el numero '.$docum.' del cliente '.$cod_cli.' registrado en el sistema';
					}else{
						$do->error_message_ar['pre_ins']='EL monto registrado ('.nformat($monto).') es mayor al del efecto ('.nformat($retmon).')';
					}
					return false;
				}
			}


			if($escaja == 'CAJ'){
				$numche = $this->datasis->banprox($codban);
			}else{
				if(empty($numche)){
					$do->error_message_ar['pre_ins']='Falta colocar el N&uacute;mero de nota de d&eacute;bito';
					return false;
				}
				// Busca si ya esta en bmov
				$numche = str_pad($numche,12,'0',STR_PAD_LEFT);
				$esta   = $this->bmovrepe($do->get('codban'), $do->get('tipo'), $numche);
				if(!empty($esta)){
					$do->error_message_ar['pre_ins']='Movimiento ya existe en bancos ('.$esta.')';
					return false;
				}
			}
			$numero  = $this->datasis->fprox_numero('nprmo');
			$transac = $this->datasis->fprox_numero('ntransa');
			$numche = str_pad($numche,12,'0',STR_PAD_LEFT);

			$do->set('vence',  $do->get('fecha'));
			$do->set('numche', $numche);
			$do->set('numero', $numero);
			$do->set('transac',$transac);
		//Validaciones CHEQUE DEVUELTO PROVEEDOR
		}elseif($tipop == '4'){

			if(empty($numche)){
				$numche  = $this->datasis->fprox_numero('nprmocd');
			}

			if(empty($docum)){
				$do->error_message_ar['pre_ins']='Falta colocar el Numero de Documento';
				return false;
			}
			// Busca si ya esta en bmov
			$numche = str_pad($numche,12,'0',STR_PAD_LEFT);

			$esta = $this->bmovrepe($do->get('codban'), $do->get('tipo'), $numche);
			if(!empty($esta)){
				$do->error_message_ar['pre_ins']='Movimiento ya existe en bancos ('.$esta.')';
				return false;
			}

			$numero  = $this->datasis->fprox_numero('nprmo');
			$transac = $this->datasis->fprox_numero('ntransa');
			$numche = str_pad($numche,12,'0',STR_PAD_LEFT);

			$do->set('vence'  , $do->get('fecha'));
			$do->set('numche' , $numche);
			$do->set('numero' , $numero);
			$do->set('transac', $transac);

		//Validaciones DEPOSITO POR ANALIZAR
		}elseif($tipop == '5'){

			if(empty($numche)){
				$do->error_message_ar['pre_ins']='Falta colocar el Numero del Deposito';
				return false;
			}

			// Busca si ya esta en bmov
			$numche = str_pad($numche,12,'0',STR_PAD_LEFT);

			$esta   = $this->bmovrepe($do->get('codban'), $do->get('tipo'), $numche);
			if(!empty($esta)){
				$do->error_message_ar['pre_ins']='Movimiento ya existe en bancos ('.$esta.')';
				return false;
			}

			// revisa si el bco tiene proveedor
			$clipro = $do->get('clipro');
			$nombre = '';
			if(empty($clipro)){
				$clipro = $this->datasis->dameval("SELECT a.codprv FROM banc a JOIN sprv b ON a.codprv=b.proveed WHERE a.codbanc=".$dbcodban);
				if(empty($clipro)){
					$do->error_message_ar['pre_ins']='El Banco no tiene asignado proveedor';
					return false;
				}
				$nombre = $this->datasis->dameval("SELECT b.nombre FROM banc a JOIN sprv b ON a.codprv=b.proveed WHERE a.codbanc=".$dbcodban);
				$do->set('clipro' , $clipro);
				$do->set('nombre' , $nombre);
			}else{
				$dbclipro = $this->db->escape($clipro);
				$nombre   = $this->datasis->dameval("SELECT TRIM(b.nombre) AS n FROM sprv b WHERE b.proveed=".$dbclipro);
			}
			$do->set('nombre' , $nombre);

			$numero  = $this->datasis->fprox_numero('nprmo');
			$transac = $this->datasis->fprox_numero('ntransa');
			$numche  = str_pad($numche,12,'0',STR_PAD_LEFT);


			$do->set('vence'  , $do->get('fecha'));
			$do->set('numche' , $numche);
			$do->set('numero' , $numero);
			$do->set('transac', $transac);

		//Validaciones CARGOS INDEBIDOS EN BANCOS
		}elseif($tipop == '6'){

			if(empty($numche)){
				$do->error_message_ar['pre_ins']='Falta colocar el Numero de Documento';
				return false;
			}
			// Busca si ya esta en bmov
			$numche = str_pad($numche,12,'0',STR_PAD_LEFT);

			$esta   = $this->bmovrepe($do->get('codban'), $do->get('tipo'), $numche);
				if(!empty($esta)){
				$do->error_message_ar['pre_ins']='Movimiento ya existe en bancos ('.$esta.')';
				return false;
			}

			$numero  = $this->datasis->fprox_numero('nprmo');
			$transac = $this->datasis->fprox_numero('ntransa');
			$numche  = str_pad($numche,12,'0',STR_PAD_LEFT);

			$do->set('vence',  $do->get('fecha'));
			$do->set('numche', $numche);
			$do->set('numero', $numero);
			$do->set('transac',$transac);
		}

		return true;
	}

	function bmovrepe($codbanc, $tipo_op, $numero){
		$dbcodbanc = $this->db->escape($codbanc );
		$dbtipo_op = $this->db->escape($tipo_op );
		$dbnumero  = $this->db->escape($numero  );
		$mSQL  = "SELECT COUNT(*) AS val
			FROM bmov
			WHERE codbanc=${dbcodbanc}
			AND tipo_op=${dbtipo_op} AND numero=${dbnumero} AND anulado<>'S'";

		$esta = intval($this->datasis->dameval($mSQL));
		if($esta > 0){
			$mSQL  = "SELECT CONCAT_WS(' ',fecha, tipo_op , numero, nombre) jojo
				FROM bmov
				WHERE codbanc=${dbcodbanc}
				AND tipo_op=${dbtipo_op} AND numero=${dbnumero}  AND anulado<>'S'";
			$esta  = $this->datasis->dameval($mSQL);
			$do->error_message_ar['pre_ins']='Documento ya existe ('.$esta.')';
			return 'Documento ya existe ('.$esta.')';
		}
		return '';
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='Opcion no disponible';
		return false;
	}

	function _pre_delete($do){
		$transac   = $do->get('transac');
		$numero    = $do->get('numero');
		$transacdb = $this->db->escape($transac);

		if ( $this->datasis->traevalor('CPLAESTRICTO','Permite modificar asi este contabilizado') <> 'N' ) {
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM casi WHERE comprob=${transacdb}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='El efecto ya esta en contabilidad, no puede ser modificado ni eliminado (Asiento '.$transac.').';
				return false;
			}
		}

		$mSQL = "SELECT COUNT(*) AS cana FROM sprm WHERE transac=${transacdb} AND abonos>0";
		$cana = intval($this->datasis->dameval($mSQL));
		if($cana > 0){
			$do->error_message_ar['pre_del'] = 'Registros relacionados tienen movimientos posteriores (CxP)';
			return false;
		}

		$mSQL = "SELECT COUNT(*) AS cana FROM smov WHERE transac=${transacdb} AND abonos>0";
		$cana = intval($this->datasis->dameval($mSQL));
		if($cana > 0){
			$do->error_message_ar['pre_del'] = 'Registros relacionados tienen ;movimientos posteriores (CxC)';
			return false;
		}

		return true;
	}

	function _post_insert($do){
		$primary  = implode(',',$do->pk);

		$tipop    = $do->get('tipop');
		$codban   = $do->get('codban');
		$moneda   = $do->get('moneda');
		$fecha    = $do->get('fecha');
		$negreso  = $do->get('negreso');
		$tipo     = $do->get('tipo');
		$docum    = $do->get('docum');
		$numero   = $do->get('numero');
		$transac  = $do->get('transac');
		$usuario  = $do->get('usuario');
		$estampa  = $do->get('estampa');
		$hora     = $do->get('hora');
		$gastoadm = $do->get('gastoadm');
		$clipro   = $do->get('clipro');
		$id       = $do->get('id');

		$dbcodban= $this->db->escape($codban);
		$dbdocum = $this->db->escape($docum);

		if($moneda!='VES'){

			$montod = $do->get('monto');
			$monto = $do->get('montod');

			
		}else{

			$monto =  $do->get('monto');
			$montod = $do->get('montod');
			
		}
		//GUARDA PRESTAMO OTORGADO
		if($tipop == '1'){
			// Crea bmov egreso
			$this->datasis->actusal($codban,  $fecha, -1*$monto );

			$mREG = $this->datasis->damereg("SELECT numcuent, banco, saldo, tbanco,saldod FROM banc WHERE codbanc=${dbcodban}");

			$mCUENTA  = $mREG['numcuent'];
			$mBANCO   = $mREG['banco'];
			$mSALDO   = $mREG['saldo'];
			$mSALDOD   = $mREG['saldod'];
			$mTBANCO  = $mREG['tbanco'];
			if($mTBANCO == 'CAJ') $tipo = 'ND';

			$data = array();
			$data['codbanc']  = $codban;
			$data['moneda']  = $moneda;
			$data['numcuent'] = $mCUENTA;
			$data['banco']    = $mBANCO;
			$data['saldo']    = $mSALDO;
			$data['saldod']    = $mSALDOD;
			$data['fecha']    = $fecha;
			$data['tipo_op']  = $tipo;
			$data['numero']   = $do->get('numche');
			$data['concepto'] = 'PRESTAMO OTORGADO '.$do->get('numero');
			$data['clipro']   = 'C';
			$data['concep2']  = $do->get('observa1');
			$data['concep3']  = $do->get('observa2');
			
			$data['codcp']    = $do->get('clipro');
			$data['nombre']   = $do->get('nombre');
			$data['benefi']   = $do->get('benefi');
			$data['monto']    = $monto;
			$data['montod']   = $montod;
			//$data['comprob']= $COMPROB;
			$data['negreso']  = $do->get('negreso');
			$data['posdata']  = $fecha;
			$data['liable']   = 'S';
			$data['usuario']  = $usuario;
			$data['transac']  = $transac;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;

			$mSQL = $this->db->insert_string('bmov', $data);
			$ban = $this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'bmov');}

			$this->datasis->cargaidb($codban, $fecha, $monto, $do->get('numche'), $do->get('transac'), $do->get('benefi'));

			// Crea smov el pasivo
			//$mNUMERO   = $this->datasis->fprox_numero('ndcli');
			$cana    = 1;
			$mNUMERO = 'P'.str_pad(substr($do->get('numero'),(-1)*($this->datasis->long-1)), $this->datasis->long-1, '0', STR_PAD_LEFT);
			while($cana > 0){
				$dbmNUMERO = $this->db->escape($mNUMERO);
				$mSQL      = "SELECT COUNT(*) AS cana FROM smov WHERE tipo_doc='ND' AND numero=${dbmNUMERO}";
				$cana      = intval($this->datasis->dameval($mSQL));
				if($cana==0) break;
				$mNUMERO   = $this->datasis->fprox_numero('ndprmo');
				$mNUMERO   = 'P'.substr($mNUMERO,1);
			}

			$data = array();
			$data['cod_cli']  = $do->get('clipro');
			$data['nombre']   = $do->get('nombre');
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $fecha;
			$data['monto']    = $monto;
			$data['impuesto'] = 0;
			$data['vence']    = $do->get('vence');
			$data['tipo_ref'] = 'PR';
			$data['num_ref']  = $do->get('numero');
			$data['observa1'] = $do->get('observa1');
			$data['observa2'] = $do->get('observa2');
			$data['banco']    = $do->get('codban');
			$data['fecha_op'] = $do->get('fecha');
			$data['num_op']   = $do->get('numche');
			$data['tipo_op']  = $do->get('tipo');
			$data['montod']   = $montod;
			$data['usuario']  = $usuario;
			$data['transac']  = $transac;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;

			$mSQL = $this->db->insert_string('smov', $data);
			$ban = $this->db->simple_query($mSQL);
			if( $ban == false ){ memowrite($mSQL,'smov');}

			// Si es empleado lo pasa a pres
			$cuotas = intval($do->get('cuotas'));
			if($cuotas > 0){
				$dbclipro = $this->db->escape($do->get('clipro'));
				// Asegura que el cliente es un empleado
				$m = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM pers WHERE enlace=${dbclipro}"));
				if($m == 1){
					$codigo = $this->datasis->dameval("SELECT codigo FROM pers WHERE enlace=${dbclipro}");
					$data = array();
					$data['cod_cli']  = $do->get('clipro');
					$data['tipo_doc'] = 'ND';
					$data['numero']   = $mNUMERO;
					$data['fecha']    = $fecha;
					$data['codigo']   = $codigo;
					$data['nombre']   = $do->get('nombre');
					$data['monto']    = $do->get('monto');
					$data['nroctas']  = $do->get('cuotas');
					$forzar = intval($do->get('forzar') );
					if($forzar > 0){
						$data['cuota'] = $forzar;
					}else{
						$data['cuota'] = $do->get('monto')/$do->get('cuotas');
					}

					$data['apartir']  = $fecha;
					$data['cadano']   = '1';
					$data['observ1']  = $do->get('observa1');
					$data['oberv2']   = $do->get('observa2');
					$mSQL = $this->db->insert_string('pres', $data);
					$ban  = $this->db->simple_query($mSQL);
					if($ban == false){ memowrite($mSQL,'pres');}
				}
			}
			if($moneda!='VES'){
				
				$this->db->simple_query("UPDATE prmo SET monto=montod, montod=$montod WHERE  transac=$transac");
			}


		//GUARDA PRESTAMO RECIBIDO
		} elseif ( $tipop == '2' ){
			$COMPROB = $do->get('comprob');
			// Crea bmov ingreso
			$this->datasis->actusal($codban, $fecha, $monto );

			$mREG = $this->datasis->damereg("SELECT numcuent, banco, saldo, tbanco,saldod FROM banc WHERE codbanc=${dbcodban}");
			$mCUENTA  = $mREG['numcuent'];
			$mBANCO   = $mREG['banco'];
			$mSALDO   = $mREG['saldo'];
			$mSALDOD   = $mREG['saldod'];
			$mTBANCO  = $mREG['tbanco'];
			if ( $mTBANCO == 'CAJ' ) $tipo = 'NC';

			$data = array();
			$data['codbanc']  = $codban;
			$data['numcuent'] = $mCUENTA;
			$data['banco']    = $mBANCO;
			$data['saldo']    = $mSALDO;
			$data['saldod']    = $mSALDOD;
			$data['fecha']    = $fecha;
			$data['tipo_op']  = $tipo;
			$data['numero']   = $do->get('numche');
			$data['concepto'] = 'PRESTAMO RECIBIDO '.$do->get('numero');
			$data['clipro']   = 'P';
			$data['concep2']  = $do->get('observa1');
			$data['concep3']  = $do->get('observa2');
			$data['monto']    = $monto;
			$data['montod']   = $montod;
			$data['codcp']    = $do->get('clipro');
			$data['nombre']   = $do->get('nombre');
			$data['benefi']   = $do->get('benefi');
			$data['comprob']  = $COMPROB;
			$data['negreso']  = $do->get('ningreso');
			$data['posdata']  = $fecha;
			$data['usuario']  = $usuario;
			$data['transac']  = $transac;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$data['moneda']     = $moneda;
			$mSQL = $this->db->insert_string('bmov', $data);
			$ban  = $this->db->simple_query($mSQL);
			if( $ban == false ){ memowrite($mSQL,'bmov');}

			// Crea sprm CxP
			$cana = 1;
			while($cana > 0){
				$mNUMERO  = $this->datasis->fprox_numero('num_nd');
				$mSQL = "SELECT COUNT(*) AS cana FROM sprm WHERE tipo_doc='ND' AND numero='".$mNUMERO."' ";
				$cana = intval($this->datasis->dameval($mSQL));
			}

			$data = array();
			$data['cod_prv']  = $do->get('clipro');
 			$data['nombre']   = $do->get('nombre');
			$data['tipo_doc'] = 'ND';
 			$data['numero']   = $mNUMERO;
   			$data['fecha']    = $fecha;
   			$data['monto']    = $monto;
			$data['montod']    = $montod;
			$data['impuesto'] = 0;
   			$data['vence']    = $do->get('vence');
			$data['tipo_ref'] = 'PR';
			$data['num_ref']  = $do->get('numero');
			$data['observa1'] = $do->get('observa1');
			$data['observa2'] = $do->get('observa2');
   			$data['banco']    = $do->get('codban');
			$data['numche']   = $do->get('numche');
 			$data['tipo_op']  = $do->get('tipo');
			$data['benefi']   = $do->get('benefi');
			$data['usuario']  = $usuario;
			$data['transac']  = $transac;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;

			$mSQL = $this->db->insert_string('sprm', $data);
			$ban = $this->db->simple_query($mSQL);
			if( $ban == false ){ memowrite($mSQL,'sprm');}

			// Si tiene completo los datos del prestamo genera las cuotas
			$cuotas = intval($do->get('cuotas'));
			if ( $cuotas > 0 ){
				$interes = floatval($do->get('interes'));
				$mcuota  = floatval($do->get('mcuota'));
				if ( $mcuota == 0 ) $mcuota = round($do->get('monto')/$cuotas,2);
				$monto1i = floatval($do->get('monto1i'));
				$cflat   = floatval($do->get('cflat'));
				$fecha1c = $do->get('fecha1c');
				// Llena la tabla
				if ($monto1i > 0){ // Crea la primera cuota
					$data = array();
					$data['fecha']   = $fecha1c;
					$data['capital'] = 0;
					$data['interes'] = $monto1i;
					$data['seguro']  = 0;
					$data['otros']   = 0;
					$data['transac'] = $transac;
					$data['id_prmo'] = $do->get('id');
					$mSQL = $this->db->insert_string('prmobc', $data);
					$res  = $this->db->simple_query($mSQL);
					if( $res == false ){ memowrite($mSQL,'prmobc');}
				}
				// Crea el resto de las cuotas
				for ( $i=1;$i<=$cuotas;$i++){
					$fcuota = new DateTime($fecha1c);
					$fcuota->add(new DateInterval('P'.$i.'M'));
					$data = array();
					$data['fecha']   = $fcuota->format('Y-m-d');
					$data['capital'] = $mcuota;
					$data['interes'] = 0;
					$data['seguro']  = 0;
					$data['otros']   = 0;
					$data['transac'] = $transac;
					$data['id_prmo'] = $id;
					$mSQL = $this->db->insert_string('prmobc', $data);
					$res  = $this->db->simple_query($mSQL);
				}

			}
			if($moneda!='VES'){
				
				$this->db->simple_query("UPDATE prmo SET monto=montod, montod=$montod WHERE  transac=$transac");
			}


		//CHEQUE DEVUELTO CLIENTE
		}elseif($tipop == '3'){

			// Crea bmov egreso
			$this->datasis->actusal($codban, $fecha, -1*$monto);

			$mREG = $this->datasis->damerow("SELECT numcuent, banco, saldo, tbanco FROM banc WHERE codbanc=${dbcodban}");

			$mCUENTA  = $mREG['numcuent'];
			$mBANCO   = $mREG['banco'];
			$mSALDO   = $mREG['saldo'];
			$mTBANCO  = $mREG['tbanco'];
			$COMPROB  = $this->datasis->fprox_numero('ncomprob');

			$data = array();
			$data['codbanc']  = $codban;
			$data['numcuent'] = $mCUENTA;
			$data['banco']    = $mBANCO;
			$data['saldo']    = $mSALDO;
			$data['fecha']    = $fecha;
			$data['tipo_op']  = $do->get('tipo');
			$data['numero']   = $do->get('numche');
			$data['concepto'] = 'CHEQUE DEVUELTO CLIENTE '.$do->get('docum');
			$data['clipro']   = 'C';
			$data['concep2']  = $do->get('observa1');
			$data['concep3']  = $do->get('observa2');
			$data['monto']    = $monto;
			$data['codcp']    = $do->get('clipro');
			$data['nombre']   = $do->get('nombre');
			$data['benefi']   = $do->get('benefi');
			$data['comprob']  = $COMPROB;
			$data['negreso']  = '';
			$data['posdata']  = $fecha;
			$data['liable']   = 'S';
			$data['usuario']  = $usuario;
			$data['transac']  = $transac;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;

			$mSQL = $this->db->insert_string('bmov', $data);
			$ban = $this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'bmov');}

			// Crea smov CxC
			//$mNUMERO  = $this->datasis->fprox_numero('ndcli');
			$cana    = 1;
			$mNUMERO = 'P'.str_pad(substr($do->get('numero'),(-1)*($this->datasis->long-1)), $this->datasis->long-1, '0', STR_PAD_LEFT);
			while($cana > 0){
				$dbmNUMERO = $this->db->escape($mNUMERO);
				$mSQL      = "SELECT COUNT(*) AS cana FROM smov WHERE tipo_doc='ND' AND numero=${dbmNUMERO}";
				$cana      = intval($this->datasis->dameval($mSQL));
				if($cana==0) break;
				$mNUMERO   = $this->datasis->fprox_numero('ndprmo');
				$mNUMERO   = 'P'.substr($mNUMERO,1);
			}

			$data = array();
			$data['cod_cli']  = $do->get('clipro');
			$data['nombre']   = $do->get('nombre');
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $fecha;
			$data['monto']    = $do->get('monto');
			$data['impuesto'] = 0;
			$data['vence']    = $do->get('vence');
			$data['tipo_ref'] = 'PR';
			$data['num_ref']  = $do->get('numero');
			$data['observa1'] = $do->get('observa1');
			$data['observa2'] = $do->get('observa2');
			$data['banco']    = $do->get('codban');
			$data['fecha_op'] = $do->get('fecha');
			$data['num_op']   = $do->get('numche');
			$data['tipo_op']  = $do->get('tipo');
			$data['usuario']  = $usuario;
			$data['transac']  = $transac;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;

			$mSQL = $this->db->insert_string('smov', $data);
			$ban  = $this->db->simple_query($mSQL);
			if($ban == false){ memowrite($mSQL,'smov');}

			//Relaciona el cheque con las facturas para las comisiones
			$tipoch   = $do->get('tipoch');
			$clipro   = $do->get('clipro');
			$dbtipoch = $this->db->escape($tipoch);
			$dbclipro = $this->db->escape($clipro);
			$arr_afec = array();

			$sql   = "SELECT transac, tipo_doc, numero FROM sfpa WHERE cod_cli=${dbclipro} AND num_ref=${dbdocum} AND tipo=${dbtipoch}";
			$rowval= $this->datasis->damerow($sql);
			if(!empty($rowval)){
				$relnumero     = $rowval['numero'];
				$reltransac    = $rowval['transac'];
				$reltipo_doc   = $rowval['tipo_doc'];
				$dbrelnumero   = $this->db->escape($relnumero);
				$dbreltransac  = $this->db->escape($reltransac);
				$dbreltipo_doc = $this->db->escape($reltipo_doc);

				if($reltipo_doc=='FE'){
					$pivot = array(
							'tipo_doc'=>'F',
							'numero'  =>$relnumero,
							'monto'   =>$monto,
							'iditccli'=>0,
							'idprmo'  =>$primary
						);
					$arr_afec[]=$pivot;
				}elseif($reltipo_doc=='AB'){
					$mSQL="SELECT a.id, a.tipo_doc, a.numero, a.abono-COALESCE(b.monto,0) AS mabono
						FROM itccli AS a
						LEFT JOIN itchrel AS b ON a.id=b.iditccli
						WHERE a.transac=${dbreltransac} AND a.numccli=${dbrelnumero} AND a.tipoccli='AB' AND a.cod_cli=${dbclipro} AND (a.abono-COALESCE(b.monto,0))>0
						ORDER BY (mabono=${monto}) DESC, a.fecha ASC";

					$resta = $monto;
					$query = $this->db->query($mSQL);
					foreach($query->result_array() as $efecto){
						$itsaldo = floatval($efecto['mabono']);
						$abonar  = ($itsaldo > $resta)? $resta : $itsaldo;
						$resta   = $resta-$abonar;
						$pivot   = array(
							'tipo_doc'=>substr($efecto['tipo_doc'],0,1)=='F'? 'F':$efecto['tipo_doc'],
							'numero'  =>$efecto['numero'],
							'monto'   =>$abonar,
							'iditccli'=>$efecto['id'],
							'idprmo'  =>$primary
						);
						$arr_afec[]=$pivot;

						if($resta<=0) break;
					}
				}

				foreach($arr_afec as $efec){
					$mSQL = $this->db->insert_string('itchrel', $efec);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'PRMO'); }
				}
			}
			//Fin de la relacion del cheque con las facturas

			// Crea Otro Ingreso por cargo adm
			if($gastoadm > 0){
				$con = $this->datasis->ivaplica();
				$t = $con['tasa'];

				// Encabezado en Otin
				$nmrond = $this->datasis->fprox_numero('ndcli');
				$cli = $this->datasis->damereg('SELECT rifci, nombre, dire11, dire12 FROM scli WHERE cliente='.$this->db->escape($do->get('clipro')));

				$data=array();
				$data['tipo_doc'] = 'ND';
				$data['numero']   = $nmrond;
				$data['fecha']    = $fecha;
				$data['vence']    = $do->get('vence');
				$data['orden']    = '';
				$data['cod_cli']  = $do->get('clipro');

				$data['rifci']    = $cli['rifci'];
				$data['nombre']   = $cli['nombre'];
				$data['direc']    = $cli['dire11'];
				$data['dire1']    = $cli['dire12'];

				$data['totals']   = $gastoadm;
				$data['iva']      = round($gastoadm*$t/100,2);
				$data['totalg']   = $gastoadm+round($gastoadm*$t/100,2);

				$data['observa1'] = $do->get('observa1');
				$data['observa2'] = $do->get('observa2');

				$data['estampa']    = $estampa;
				$data['hora']       = $hora;
				$data['transac']    = $transac;
				$data['usuario']    = $usuario;

				//$data['nfiscal']    =
				//$data['maqfiscal']  =
				//$data['afecta']     =
				//$data['fafecta']    =

				$data['montasa']    = $gastoadm;
				$data['monredu']    = 0;
				$data['monadic']    = 0;
				$data['tasa']       = $data['iva'];
				$data['reducida']   = 0;
				$data['sobretasa']  = 0;
				$data['exento']     = 0;
				$data['sucu']       = '';
				$data['libro']      = 'S';

				$mSQL = $this->db->insert_string('otin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'PRMO'); }

				$nbanco = $this->datasis->dameval('SELECT banco FROM banc WHERE codbanc='.$this->db->escape($do->get('codban')));
				// Detalle de ITOTIN
				$data=array();
				$data['tipo_doc'] = 'ND';
				$data['numero']   = $nmrond;
				$data['codigo']   = 'CCHDC';
				$data['descrip']  = 'GASTOS ADMINISTRATIVOS POR COBRANZA'.
				$data['precio']   = $gastoadm;
				$data['impuesto'] = round($gastoadm*$t/100,2);
				$data['importe']  = $gastoadm+round($gastoadm*$t/100,2);

				$data['estampa']  = $estampa;
				$data['hora']     = $hora;
				$data['transac']  = $transac;
				$data['usuario']  = $usuario;

				$data['cantidad'] = 1;
				$data['larga']    = $nbanco.'('.$do->get('codban').') CHEQUE: '.$do->get('docum');

				$mSQL = $this->db->insert_string('itotin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'PRMO'); }

				//Crea la CxC
				$data=array();
				$data['cod_cli']  = $do->get('clipro');
				$data['nombre']   = $do->get('nombre');
				$data['tipo_doc'] = 'ND';
				$data['numero']   = $nmrond;
				$data['fecha']    = $fecha;
				$data['monto']    = $gastoadm+round($gastoadm*$t/100,2);
				$data['impuesto'] = round($gastoadm*$t/100,2);
				$data['abonos']   = 0;
				$data['vence']    = $do->get('vence');
				$data['tipo_ref'] = '';
				$data['num_ref']  = '';
				$data['observa1'] = 'Gasto Administrativo';
				$data['observa2'] = $do->get('observa1');
				$data['estampa']  = $estampa;
				$data['hora']     = $hora;
				$data['transac']  = $transac;
				$data['usuario']  = $usuario;
				$data['codigo']   = '';
				$data['descrip']  = '';
				$data['montasa']  = $gastoadm;
				$data['tasa']     = round($gastoadm*$t/100,2);

				$mSQL = $this->db->insert_string('smov', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'PRMO'); }
			}

		//GUARDA CHEQUE DEVUELTO A PROVEEDOR
		} elseif ( $tipop == '4' ){

			// Crea bmov egreso
			$this->datasis->actusal($codban, $fecha, $monto );

			$mREG = $this->datasis->damereg("SELECT numcuent, banco, saldo, tbanco FROM banc WHERE codbanc=${dbcodban}");
			$mCUENTA  = $mREG['numcuent'];
			$mBANCO   = $mREG['banco'];
			$mSALDO   = $mREG['saldo'];
			$mTBANCO  = $mREG['tbanco'];

			$data = array();
			$data['codbanc']  = $codban;
			$data['numcuent'] = $mCUENTA;
			$data['banco']    = $mBANCO;
			$data['saldo']    = $mSALDO;
			$data['fecha']    = $fecha;
			$data['tipo_op']  = $do->get('tipo');
			$data['numero']   = $do->get('numche');
			$data['concepto'] = 'CHEQUE O NOTA DEVUELTO DE PROVEEDOR '.$do->get('numero');
			$data['clipro']   = 'P';
			$data['concep2']  = $do->get('observa1');
			$data['concep3']  = $do->get('observa2');
			$data['monto']    = $monto;
			$data['codcp']    = $do->get('clipro');
			$data['nombre']   = $do->get('nombre');
			$data['benefi']   = $do->get('benefi');
			//$data['comprob']  = $COMPROB;
			$data['posdata']  = $fecha;
			$data['negreso']  = '';
			$data['posdata']  = $fecha;
			$data['liable']   = 'N';
			$data['usuario']  = $usuario;
			$data['transac']  = $transac;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;

			$mSQL = $this->db->insert_string('bmov', $data);
			$ban  = $this->db->simple_query($mSQL);
			if( $ban == false ){ memowrite($mSQL,'bmov');}

			// Crea sprm CxP
			$cana = 1;
			while($cana > 0){
				$mNUMERO  = $this->datasis->fprox_numero('num_nd');
				$mSQL = "SELECT COUNT(*) AS cana FROM sprm WHERE tipo_doc='ND' AND numero='${mNUMERO}'";
				$cana = intval($this->datasis->dameval($mSQL));
			}

			$data = array();
			$data['cod_prv']  = $do->get('clipro');
 			$data['nombre']   = $do->get('nombre');
			$data['tipo_doc'] = 'ND';
 			$data['numero']   = $mNUMERO;
   			$data['fecha']    = $fecha;
   			$data['monto']    = $do->get('monto');
			$data['impuesto'] = 0;
   			$data['vence']    = $do->get('vence');
			$data['tipo_ref'] = 'PR';
			$data['num_ref']  = $do->get('numero');
			$data['observa1'] = $do->get('observa1');
			$data['observa2'] = $do->get('observa2');
   			$data['banco']    = $do->get('codban');
			$data['numche']   = $do->get('docum');
 			$data['tipo_op']  = $do->get('tipo');
			$data['benefi']   = $do->get('benefi');
			$data['usuario']  = $usuario;
			$data['transac']  = $transac;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;

			$mSQL = $this->db->insert_string('sprm', $data);
			$ban = $this->db->simple_query($mSQL);
			if( $ban == false ){ memowrite($mSQL,'sprm');}

			$mTRAN = $this->datasis->dameval("SELECT transac FROM bmov WHERE tipo_op='CH' AND numero=${dbdocum} AND codbanc=${dbcodban}");
			$this->db->simple_query("UPDATE bmov SET liable='N' WHERE tipo_op='CH' AND numero=${dbdocum} AND codbanc=${dbcodban}");


			//Revisa si tiene idb
			$bmovortransac  = $this->datasis->dameval("SELECT transac FROM bmov WHERE tipo_op='CH' AND numero=${dbdocum} AND codbanc=${dbcodban} LIMIT 1");
			$dbbmovortransac= $this->db->escape($bmovortransac);
			$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM bmov WHERE codbanc=${dbcodban} AND transac=${dbbmovortransac} AND numero LIKE 'IDB%'");
			$cana = intval($cana);
			if($cana>0){
				$dbidbnum= $this->db->escape('IDB'.substr($docum,3));
				$rowval  = $this->datasis->damerow("SELECT monto FROM bmov WHERE tipo_op='ND' AND numero=${dbidbnum} AND codbanc=${dbcodban} AND transac=${dbbmovortransac}");
				if(!empty($rowval)){

					$ndnumero = 'O'.$this->datasis->fprox_numero('notinf',-1);
					$this->db->simple_query("UPDATE bmov SET liable='N' WHERE tipo_op='ND' AND numero=${dbidbnum} AND codbanc=${dbcodban} AND transac=${dbbmovortransac}");

					$data=array();
					$data['tipo_doc']  = 'FE';
					$data['numero']    = $ndnumero;
					$data['fecha']     = $fecha;
					$data['orden']     = '';
					$data['cod_cli']   = 'IDB';
					$data['rifci']     = '';
					$data['nombre']    = 'IDB RECUPERADO';
					$data['direc']     = '';
					$data['dire1']     = '';
					$data['totals']    = $rowval['monto'];
					$data['iva']       = 0;
					$data['totalg']    = $rowval['monto'];
					$data['vence']     = $fecha;
					$data['observa1']  = 'REVERSO DE IDB POR CHEQUE DEVU';
					$data['observa2']  = 'EMITIDO A PROVEEDOR REF# '.$numero;
					$data['transac']   = $transac;
					$data['usuario']   = $usuario;
					$data['estampa']   = $estampa;
					$data['hora']      = $hora;
					$data['nfiscal']   = '';
					$data['maqfiscal'] = '';
					$data['afecta']    = '';
					$data['sucu']      = $this->secu->getsucursal();
					$data['depto']     = '';
					$data['libro']     = 'S';
					$mSQL = $this->db->insert_string('otin', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'PRMO'); }

					$data=array();
					$data['tipo_doc'] = 'FE';
					$data['numero']   = $ndnumero;
					$data['codigo']   = 'IDB';
					$data['descrip']  = 'IDB RECUPERADO';
					$data['transac']  = $transac;
					$data['usuario']  = $usuario;
					$data['estampa']  = $estampa;
					$data['hora']     = $hora;
					$data['cantidad'] = 1;
					$data['larga']    = '';
					$data['precio']   = $rowval['monto'];
					$data['impuesto'] = 0;
					$data['importe']  = $rowval['monto'];
					$mSQL = $this->db->insert_string('itotin', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'PRMO'); }

					$data=array();
					$data['tipo_doc'] = 'NC';
					$data['numero']   = $ndnumero;
					$data['tipo']     = 'NC';
					$data['monto']    = $rowval['monto'];
					$data['num_ref']  = $numero;
					$data['clave']    = '';
					$data['fecha']    = $fecha;
					$data['banco']    = $codban;
					$data['f_factura']= $fecha;
					$data['cod_cli']  = 'REINT';
					$data['vendedor'] = '';
					$data['cobrador'] = '';
					$data['status']   = '';
					$data['cobro']    = '';
					$data['cambio']   = 0;
					$data['almacen']  = '';
					$data['transac']  = $transac;
					$data['usuario']  = $usuario;
					$data['estampa']  = $estampa;
					$data['hora']     = $hora;
					$mSQL = $this->db->insert_string('sfpa', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'PRMO'); }
				}
			}

		//GUARDA DEPOSITO POR ANALIZAR
		} elseif ( $tipop == '5' ){

			// Crea bmov ingreso
			$this->datasis->actusal($codban, $fecha, $monto );

			$mREG = $this->datasis->damereg("SELECT numcuent, banco, saldo, tbanco,saldod FROM banc WHERE codbanc=${dbcodban}");
			$mCUENTA  = $mREG['numcuent'];
			$mBANCO   = $mREG['banco'];
			$mSALDO   = $mREG['saldo'];
			$mSALDOD   = $mREG['saldod'];
			$mTBANCO  = $mREG['tbanco'];

			$data = array();
			$data['codbanc']  = $codban;
			$data['numcuent'] = $mCUENTA;
			$data['banco']    = $mBANCO;
			$data['saldo']    = $mSALDO;
			$data['saldod']    = $mSALDOD;
			$data['fecha']    = $fecha;
			$data['tipo_op']  = $do->get('tipo');
			$data['numero']   = $do->get('numche');
			$data['concepto'] = 'DEPOSITO POR ANALIZAR '.$do->get('numero');
			$data['clipro']   = 'P';
			$data['concep2']  = $do->get('observa1');
			$data['concep3']  = $do->get('observa2');
			$data['monto']    = $monto;
			$data['montod']   = $montod;
			$data['codcp']    = $do->get('clipro');
			$data['nombre']   = $do->get('nombre');
			$data['benefi']   = $do->get('benefi');
			$data['posdata']  = $fecha;
			$data['negreso']  = '';
			$data['posdata']  = $fecha;
			$data['liable']   = 'S';
			$data['usuario']  = $do->get('usuario');
			$data['transac']  = $do->get('transac');
			$data['estampa']  = $do->get('estampa');
			$data['hora']     = $do->get('hora');
			$data['moneda']   = $moneda;
			$mSQL = $this->db->insert_string('bmov', $data);
			$ban  = $this->db->simple_query($mSQL);
			if( $ban == false ){ memowrite($mSQL,'bmov');}

			// Crea sprm CxP
			$cana = 1;
			while($cana > 0){
				$mNUMERO  = $this->datasis->fprox_numero('num_nd');
				$mSQL = "SELECT COUNT(*) AS cana FROM sprm WHERE tipo_doc='ND' AND numero='".$mNUMERO."' ";
				$cana = intval($this->datasis->dameval($mSQL));
			}

			$data = array();
			$data['cod_prv']  = $do->get('clipro');
 			$data['nombre']   = $do->get('nombre');
			$data['tipo_doc'] = 'ND';
 			$data['numero']   = $mNUMERO;
   			$data['fecha']    = $fecha;
   			$data['monto']    = $monto;
			$data['montod']   = $montod;
			$data['impuesto'] = 0;
   			$data['vence']    = $do->get('vence');
			$data['tipo_ref'] = 'PR';
			$data['num_ref']  = $do->get('numero');
			$data['observa1'] = $do->get('observa1');
			$data['observa2'] = $do->get('observa2');
   			$data['banco']    = $do->get('codban');
			$data['numche']   = $do->get('numche');
 			$data['tipo_op']  = $do->get('tipo');
			//$data['benefi']   = $do->get('benefi');
			$data['usuario']  = $do->get('usuario');
			$data['transac']  = $do->get('transac');
			$data['estampa']  = $do->get('estampa');
			$data['hora']     = $do->get('hora');

			$mSQL = $this->db->insert_string('sprm', $data);
			$ban = $this->db->simple_query($mSQL);
			if( $ban == false ){ memowrite($mSQL,'sprm');}
			if($moneda!='VES'){
				
				$this->db->simple_query("UPDATE prmo SET monto=montod, montod=$montod WHERE  transac=$transac");
			}
		//GUARDAR CARGOS INDEBIDOS
		}elseif( $tipop == '6' ){

			// Crea bmov egreso
			$this->datasis->actusal($codban, $fecha, -1*$monto );

			$mREG = $this->datasis->damereg("SELECT numcuent, banco, saldo, tbanco FROM banc WHERE codbanc=${dbcodban}");
			$mCUENTA  = $mREG['numcuent'];
			$mBANCO   = $mREG['banco'];
			$mSALDO   = $mREG['saldo'];
			$mTBANCO  = $mREG['tbanco'];

			$data = array();
			$data['codbanc']  = $codban;
			$data['numcuent'] = $mCUENTA;
			$data['banco']    = $mBANCO;
			$data['saldo']    = $mSALDO;
			$data['fecha']    = $fecha;
			$data['tipo_op']  = $do->get('tipo');
			$data['numero']   = $do->get('numche');
			$data['concepto'] = 'CARGOS INDEBIDOS DEL BANCO  '.$do->get('numero');
			$data['clipro']   = 'C';
			$data['concep2']  = $do->get('observa1');
			$data['concep3']  = $do->get('observa2');
			$data['monto']    = $monto;
			$data['codcp']    = $do->get('clipro');
			$data['nombre']   = $do->get('nombre');
			$data['benefi']   = $do->get('benefi');
			$data['posdata']  = $fecha;
			$data['negreso']  = '';
			$data['posdata']  = $fecha;
			$data['liable']   = 'S';
			$data['usuario']  = $do->get('usuario');
			$data['transac']  = $do->get('transac');
			$data['estampa']  = $do->get('estampa');
			$data['hora']     = $do->get('hora');

			$mSQL = $this->db->insert_string('bmov', $data);
			$ban  = $this->db->simple_query($mSQL);
			if( $ban == false ){ memowrite($mSQL,'bmov');}

			//$mNUMERO  = $this->datasis->fprox_numero('ndcli');
			$cana    = 1;
			$mNUMERO = 'P'.str_pad(substr($do->get('numero'),(-1)*($this->datasis->long-1)), $this->datasis->long-1, '0', STR_PAD_LEFT);
			while($cana > 0){
				$dbmNUMERO = $this->db->escape($mNUMERO);
				$mSQL      = "SELECT COUNT(*) AS cana FROM smov WHERE tipo_doc='ND' AND numero=${dbmNUMERO}";
				$cana      = intval($this->datasis->dameval($mSQL));
				if($cana==0) break;
				$mNUMERO   = $this->datasis->fprox_numero('ndprmo');
				$mNUMERO   = 'P'.substr($mNUMERO,1);
			}

			$data = array();
			$data['cod_cli']  = $do->get('clipro');
			$data['nombre']   = $do->get('nombre');
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $fecha;
			$data['monto']    = $do->get('monto');
			$data['impuesto'] = 0;
			$data['vence']    = $do->get('vence');
			$data['tipo_ref'] = 'PR';
			$data['num_ref']  = $do->get('numero');
			$data['observa1'] = $do->get('observa1');
			$data['observa2'] = $do->get('observa2');
			$data['banco']    = $do->get('codban');
			$data['fecha_op'] = $do->get('fecha');
			$data['num_op']   = $do->get('numche');
			$data['tipo_op']  = $do->get('tipo');
			$data['usuario']  = $do->get('usuario');
			$data['transac']  = $do->get('transac');
			$data['estampa']  = $do->get('estampa');
			$data['hora']     = $do->get('hora');

			$mSQL = $this->db->insert_string('smov', $data);
			$ban = $this->db->simple_query($mSQL);
			if( $ban == false ){ memowrite($mSQL,'smov');}

		}

		logusu($do->table,"Otros movimientos ${numero} CREADO tipo: $tipop, id: ${primary}, transac: ${transac}, clipro: ${clipro}, monto: ${monto} documento: ${docum}");

		$ptrigger = $this->datasis->traevalor('POSTTIGGER');
		if($ptrigger=='S'){
			$trigger = $this->datasis->dameval("SELECT `accion` FROM `eventos` WHERE `trigger`='post_prmo' AND activo='S' LIMIT 1");
			if(!empty($trigger)){
				$id = $do->get('id');
				eval($trigger);
			}
		}
	}

	function _post_update($do){
		$numero    = $do->get('numero');
		$docum     = $do->get('docum');
		$monto     = floatval($do->get('monto'));

		$primary =implode(',',$do->pk);
		logusu($do->table,"Otro movimiento ${numero} MODIFICADO id: ${primary}, documento: ${docum}, monto: ${monto}");
	}

	function _post_delete($do){
		$transac   = $do->get('transac');
		$tipop     = $do->get('tipop');
		$clipro    = $do->get('clipro');
		$fecha     = $do->get('fecha');
		$tipo      = $do->get('tipo');
		$codban    = $do->get('codban');
		$numero    = $do->get('numero');
		$docum     = $do->get('docum');
		$monto     = floatval($do->get('monto'));

		$dbclipro  = $this->db->escape($clipro);
		$transacdb = $this->db->escape($transac);
		$codbancdb = $this->db->escape($codban);

		$mTBANCO = $this->datasis->dameval("SELECT tbanco FROM banc WHERE codbanc=${codbancdb}");

		// SIEMPRE HACE BANCOS GUARDA EN BANCO
		if($tipo  == 'CH' || $tipo  == 'ND'){
			$this->datasis->actusal($codban, $fecha, $monto);
		}else{
			$this->datasis->actusal($codban, $fecha, (-1)*$monto);
		}

		$mSQL = "DELETE FROM bmov WHERE transac=${transacdb}";
		$this->db->query($mSQL);

		if($tipop == '4'){   // CHEQUE DEVUELTO A PROVEEDOR
			$dbdocum=$this->db->escape($docum);
			$mSQL  = "SELECT transac FROM bmov WHERE tipo_op='CH' AND numero=${dbdocum} AND codbanc=${codbancdb}";
			$mTRAN = $this->datasis->dameval($mSQL);

			$mSQL = "UPDATE bmov SET liable='S' WHERE tipo_op='CH' AND numero=${dbdocum} AND codbanc=${codbancdb}";
			$this->db->query($mSQL);

			//$dbidbnum= $this->db->escape('IDB'.substr($docum,3));
			//$mSQL = "UPDATE bmov SET liable='S' WHERE tipo_op='ND' AND numero=${dbidbnum} AND codbanc=${codbancdb}";
			//$this->db->query($mSQL);

			if(!empty($mTRAN)){
				$dbmTRAN=$this->db->escape($mTRAN);
				$mSQL = "UPDATE bmov SET liable='S' WHERE transac=${dbmTRAN}";
				$this->db->query($mSQL);
				$mSQL = "SELECT monto FROM bmov WHERE transac=${dbmTRAN} AND MID(numero,1,3)='IDB'";
				$mIDB = $this->datasis->dameval($mSQL);
				$mIDB = floatval($mIDB);
				// DEVUELVE EL IDB
				if($mIDB <> 0){
					//BORRA EN OTIN
					$mSQL = "DELETE FROM otin   WHERE transac=${transacdb}";
					$this->db->query($mSQL);
					$mSQL = "DELETE FROM itotin WHERE transac=${transacdb}";
					$this->db->query($mSQL);
					$this->datasis->actusal($codban, $fecha, -1*$mIDB );
					$mSQL = "DELETE FROM bmov WHERE transac=${transacdb}";
					$this->db->query($mSQL);
					$mSQL = "DELETE FROM sfpa WHERE transac=${transacdb}";
					$this->db->query($mSQL);
				}
			}
		}

		// DEBITO BANCARIO
		if($mTBANCO != 'CAJ' && $tipop == '1'){
			// QUITA IDB
			$mSQL = "DELETE FROM gser WHERE transac=${transacdb}";
			$this->db->query($mSQL);
			$mSQL = "DELETE FROM gitser WHERE transac=${transacdb}";
			$this->db->query($mSQL);
			$this->datasis->actusal($codban, $fecha, (-1)*$monto);
		}

		if(strpos('245', $tipop) !== false){
			// GENERA SPRM UNA ND
			$mSQL = "DELETE FROM sprm WHERE cod_prv=${dbclipro} AND transac=${transacdb}";
			$this->db->query($mSQL);
			$mSQL = "DELETE FROM prmobc WHERE transac=${transacdb}";
			$this->db->query($mSQL);
		}

		if(strpos('136', $tipop) !== false){
			$mSQL = "DELETE FROM smov WHERE cod_cli=${dbclipro} AND transac=${transacdb}";
			$this->db->query($mSQL);
			$mSQL = "DELETE FROM otin WHERE transac=${transacdb}";
			$this->db->query($mSQL);
			$mSQL = "DELETE FROM itotin WHERE transac=${transacdb}";
			$this->db->query($mSQL);
		}
		logusu( 'prmo', "Otro movimiento tipo: ${tipop} numero: ${numero} ELIMINADO monto: ${monto}, clipro: ${clipro}, transac: ${transac}, documento: ${docum}");
	}

	//******************************************************************
	// Busca cliente
	function scriptscli(){
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
		});

		$("#clipro").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
			$.ajax({
				url:  "'.site_url('ajax/buscascli').'",
				type: "POST",
				dataType: "json",
				data: { "q" : req.term },
				success:
					function(data){
						$("#nombre").val("");
						$("#nombre_val").text("");

						var sugiere = [];

						if(data.length==0){
							$("#nombre").val("");
							$("#nombre_val").text("");
						}else if(data.length==1){
							$("#clipro").data("ui-autocomplete")._trigger("select", "autocompleteselect", {item : data[0]});
							$("#clipro").autocomplete("close");
						}else{
							$.each(data, function(i, val){ sugiere.push( val );});
						}
						add(sugiere);
					},
			})
			},
			minLength: 2,
			select: function( event, ui ) {
				$("#clipro").attr("readonly", "readonly");
				$("#nombre").val(ui.item.nombre);
				$("#nombre_val").text(ui.item.nombre);
				$("#clipro").val(ui.item.cod_cli);
				setTimeout(function() {  $("#clipro").removeAttr("readonly"); }, 1500);
			}
		});
		';

		return $script;
	}
	
	#CAP-Modificado para fivegalo
	//Para Cambio Monetario
	function consigue(){ 
		$data			= array();
		$codbanc		= $this->input->post('banco');
		$dbcodbanc		= $this->db->escape($codbanc);
		$data['proxch'] = '';
		$smovf			= $this->datasis->traevalor('SMOVFINANCIA','(S/N)Para financiadora');

		$rows = $this->datasis->damerow("SELECT moneda, proxch,tbanco,banco
		FROM banc 
		WHERE  codbanc = ${dbcodbanc}");
	  
		$data['moneda'] = $rows['moneda'];
		$data['tbanco'] = $rows['tbanco'];
		$data['banco'] = $rows['banco'];
		
		if($smovf == 'S'){
			$data['proxch'] = $this->datasis->banproxin($codbanc);
		}
		
		echo json_encode($data);
	  }
	 //******************************************************************
	// Busca proveedor
	function scriptsprv(){
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
		});

		$("#clipro").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
				$.ajax({
					url:  "'.site_url('ajax/buscasprv').'",
					type: "POST",
					dataType: "json",
					data: { "q" : req.term },
					success:
						function(data){
							$("#nombre").val("");
							$("#nombre_val").text("");

							var sugiere = [];
							if(data.length==0){
								$("#nombre").val("");
								$("#nombre_val").text("");
							}else if(data.length==1){
								$("#clipro").data("ui-autocomplete")._trigger("select", "autocompleteselect", {item : data[0]});
								$("#clipro").autocomplete("close");
							}else{
								$.each(data, function(i, val){ sugiere.push( val );});
							}
							add(sugiere);
						},
				})
			},
			minLength: 2,
			select: function( event, ui ) {
				$("#clipro").attr("readonly", "readonly");
				$("#nombre").val(ui.item.nombre);
				$("#nombre_val").text(ui.item.nombre);
				$("#clipro").val(ui.item.proveed);
				setTimeout(function() {  $("#clipro").removeAttr("readonly"); }, 1500);
			}
		});';
		return $script;

	}

	//******************************************************************
	// Guarda cheques devueltos en PRMO
	//
	function prmochdev(){
		$id   = $this->uri->segment($this->uri->total_segments());
		$dbid = intval($id);

		if($dbid){
			$mSQL = 'SELECT a.cod_cli, a.num_ref, a.cod_cli, a.deposito, a.banco, a.monto, a.tipo, b.recibe AS codban
				FROM sfpa AS a
				JOIN bcaj AS b ON a.deposito=b.numero
				WHERE a.tipo="CH" AND a.id='.$dbid;
			$reg  = $this->datasis->damerow($mSQL);
			if(empty($reg)) return false;

			$XTIPO     = 'ND';
			$XCODBAN   = $reg['codban'];
			$dbXCODBAN = $this->db->escape($reg['codban']);
			$dbnum_ref = $this->db->escape($reg['num_ref']);
			$dbclipro  = $this->db->escape($reg['cod_cli']);

			//Validaciones
			if($reg['tipo'] != 'CH'){
				echo 'El efecto no es un cheque';
				return false;
			}

			$mSQL = "SELECT COUNT(*) AS v FROM prmo WHERE numche=${dbnum_ref} AND clipro=${dbclipro} AND tipop='3' AND tipo='ND'";
			$cana = $this->datasis->dameval($mSQL);
			$cana = intval($cana);
			if($cana > 0){
				echo 'Cheque ya devuelto';
				return false;
			}
			//Fin validaciones

			$hora      = date('H:i:s');
			$XNUMERO   = $this->datasis->fprox_numero('nprmo');
			$transac   = $this->datasis->fprox_numero('ntransa');
			$mTBANCO   = $this->datasis->dameval("SELECT tbanco FROM banc WHERE codbanc=${dbXCODBAN}");
			$XNOMBRE   = $this->datasis->dameval("SELECT nombre FROM scli WHERE cliente=${dbclipro}");

			$XVENCE = $XFECHA = $estampa = date('Y-m-d');
			$XNEGRESO  = $XNINGRESO = '';

			// Guarda en PRMO
			$aLISTA = array();
			$aLISTA['tipop']    = '3';
			$aLISTA['numero']   = $XNUMERO;
			$aLISTA['fecha']    = $XFECHA;
			$aLISTA['codban']   = $XCODBAN;
			$aLISTA['tipo']     = 'ND';
			$aLISTA['numche']   = $reg['num_ref'];
			$aLISTA['benefi']   = '';
			$aLISTA['comprob']  = '';
			$aLISTA['clipro']   = $reg['cod_cli'];
			$aLISTA['nombre']   = $XNOMBRE ;
			$aLISTA['docum']    = $reg['deposito'];
			$aLISTA['banco']    = $reg['banco'] ;
			$aLISTA['monto']    = $reg['monto'] ;
			$aLISTA['cuotas']   = 1 ;
			$aLISTA['vence']    = $XVENCE ;
			$aLISTA['observa1'] = 'CHEQUE DEVUELTO';
			$aLISTA['observa2'] = '';
			$aLISTA['cadano']   = 1;
			$aLISTA['apartir']  = $XFECHA;

			$aLISTA['usuario']  = $this->secu->usuario();
			$aLISTA['transac']  = $transac;
			$aLISTA['estampa']  = $estampa;
			$aLISTA['hora']     = $hora   ;

			$this->db->insert('prmo', $aLISTA);

			// GUARDA EN BANCO
			$mREG = $this->datasis->damereg("SELECT numcuent, banco, saldo, tbanco FROM banc WHERE codbanc=${dbXCODBAN}");

			$mCUENTA   = $mREG['numcuent'];
			$mBANCO    = $mREG['banco'];
			$mSALDO    = $mREG['saldo'];
			$mTBANCO   = $mREG['tbanco'];
			$XCOMPROB  = $this->datasis->fprox_numero('ncomprob');

			$aLISTA = array();
			$aLISTA['codbanc']  = $XCODBAN;
			$aLISTA['numcuent'] = $mCUENTA;
			$aLISTA['banco']    = $mBANCO;
			$aLISTA['saldo']    = $mSALDO;
			$aLISTA['fecha']    = $XFECHA;
			$aLISTA['tipo_op']  = 'ND';
			$aLISTA['numero']   = $reg['num_ref'];
			$aLISTA['concepto'] = "CHEQUE DEVUELTO CLIENTE ".$XNUMERO;
			$aLISTA['clipro']   = 'C';
			$aLISTA['liable']   = 'S';
			$aLISTA['concep2']  = "CHEQUE DEVUELTO CLIENTE ".$reg['cod_cli'];
			$aLISTA['concep3']  = '';
			$aLISTA['monto']    = $reg['monto'];
			$aLISTA['codcp']    = $reg['cod_cli'];
			$aLISTA['nombre']   = $XNOMBRE;
			$aLISTA['comprob']  = $XCOMPROB;
			$aLISTA['posdata']  = $XFECHA;

			$aLISTA['usuario']   = $this->secu->usuario() ;
			$aLISTA['transac']   = $transac;
			$aLISTA['estampa']   = $estampa;
			$aLISTA['hora']      = $hora   ;

			$this->db->insert('bmov', $aLISTA);
			$this->datasis->actusal($XCODBAN, $XFECHA,(-1)*$reg['monto']);
			//FIN GUARDA BANCO

			$i = 1;
			while($i > 0){
				$mNUMERO = $this->datasis->fprox_numero('ndprmo');
				$mNUMERO = 'P'.substr($mNUMERO,1);
				$mSQL    = "SELECT COUNT(*) AS v FROM smov WHERE tipo_doc='ND' AND numero='${mNUMERO}' ";
				$i       = $this->datasis->dameval($mSQL);
				$i       = intval($i);
			}

			$aLISTA = array();
			$aLISTA['cod_cli']   = $reg['cod_cli'];
			$aLISTA['nombre']    = $XNOMBRE ;
			$aLISTA['tipo_doc']  = 'ND';
			$aLISTA['numero']    = $mNUMERO;
			$aLISTA['fecha']     = $XFECHA;
			$aLISTA['monto']     = $reg['monto'];
			$aLISTA['impuesto']  = 0;
			$aLISTA['vence']     = $XVENCE;
			$aLISTA['tipo_ref']  = 'PR';
			$aLISTA['num_ref']   = $XNUMERO;
			$aLISTA['observa1']  = 'CHEQUE DEVUELTO CLIENTE '.$XNUMERO;
			$aLISTA['observa2']  = 'CHEQUE DEVUELTO CLIENTE '.$reg['cod_cli'];
			$aLISTA['banco']     = $XCODBAN;
			$aLISTA['fecha_op']  = $XFECHA;
			$aLISTA['num_op']    = $reg['num_ref'];
			$aLISTA['tipo_op']   = 'ND';
			$aLISTA['usuario']   = $this->secu->usuario() ;
			$aLISTA['transac']   = $transac ;
			$aLISTA['estampa']   = date('Y/m/d') ;
			$aLISTA['hora']      = date('H:i:s') ;
			$this->db->insert('smov', $aLISTA);
			$this->db->simple_query("UPDATE sfpa SET tipo='CD' WHERE id=${id}");

			logusu('prmo',"Creado cheque devuelto desde bcaj numero ${XNUMERO}, transac ${transac}");
			echo 'Cheque Devuelto';
		}
	}

	function instalar(){
		if(!$this->db->table_exists('prmo')){
			$mSQL="
			CREATE TABLE prmo (
					tipop     CHAR(1)       NULL DEFAULT NULL,
					numero    VARCHAR(8)    NULL DEFAULT '',
					fecha     DATE          NULL DEFAULT NULL,
					codban    CHAR(2)       NULL DEFAULT NULL,
					tipo      CHAR(2)       NULL DEFAULT NULL,
					numche    VARCHAR(12)   NULL DEFAULT NULL,
					benefi    VARCHAR(30)   NULL DEFAULT NULL,
					comprob   VARCHAR(6)    NULL DEFAULT NULL,
					clipro    VARCHAR(5)    NULL DEFAULT NULL,
					nombre    VARCHAR(30)   NULL DEFAULT NULL,
					docum     VARCHAR(12)   NULL DEFAULT NULL,
					banco     VARCHAR(10)   NULL DEFAULT NULL,
					monto     DECIMAL(13,2) NULL DEFAULT NULL,
					cuotas    INT(2)        NULL DEFAULT NULL,
					vence     DATE          NULL DEFAULT NULL,
					observa1  VARCHAR(50)   NULL DEFAULT NULL,
					observa2  VARCHAR(50)   NULL DEFAULT NULL,
					transac   VARCHAR(8)    NULL DEFAULT NULL,
					estampa   DATE          NULL DEFAULT NULL,
					hora      VARCHAR(8)    NULL DEFAULT NULL,
					usuario   VARCHAR(12)   NULL DEFAULT NULL,
					cadano    INT(6)        NULL DEFAULT NULL,
					apartir   INT(6)        NULL DEFAULT NULL,
					negreso   CHAR(8)       NULL DEFAULT NULL,
					ningreso  CHAR(8)       NULL DEFAULT NULL,
					retencion CHAR(14)      NULL DEFAULT NULL,
					factura   CHAR(12)      NULL DEFAULT NULL,
					remision  DATE          NULL DEFAULT NULL,
					id        INT(11)       NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX numero (numero),
				INDEX transaccion (transac)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('prmo');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE prmo DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE prmo ADD UNIQUE INDEX numero (numero)');
			$this->db->simple_query('ALTER TABLE prmo ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}
		if(!in_array('mcuota',  $campos)) $this->db->query('ALTER TABLE prmo ADD mcuota   DECIMAL(12,2) NULL DEFAULT 0  AFTER cuotas ');
		if(!in_array('tipoch',  $campos)) $this->db->query('ALTER TABLE prmo ADD tipoch   CHAR(2)       NULL DEFAULT "" AFTER mcuota ');
		if(!in_array('gastoadm',$campos)) $this->db->query('ALTER TABLE prmo ADD gastoadm DECIMAL(12,2) NULL DEFAULT 0  AFTER tipoch ');
		if(!in_array('nchdep',  $campos)) $this->db->query('ALTER TABLE `prmo` ADD COLUMN `nchdep` VARCHAR(20) NULL DEFAULT NULL COMMENT \'Numero de cheque depositado\' AFTER `remision`');
		if(!in_array('montod',  $campos)) $this->db->query('ALTER TABLE  prmo ADD montod DECIMAL(20,4) NULL DEFAULT 0 AFTER monto ');
		if(!in_array('interes', $campos)) $this->db->query('ALTER TABLE prmo ADD COLUMN interes DECIMAL(12,2) NULL DEFAULT NULL COMMENT \'Interes menusal \' AFTER `mcuota`');
		if(!in_array('cflat',   $campos)) $this->db->query('ALTER TABLE prmo ADD COLUMN cflat   DECIMAL(12,2) NULL DEFAULT NULL COMMENT \'Comision Flat \' AFTER `interes`');
		if(!in_array('monto1i', $campos)) $this->db->query('ALTER TABLE prmo ADD COLUMN monto1i DECIMAL(12,2) NULL DEFAULT NULL COMMENT \'Monto de la primera cuota \' AFTER `cflat`');
		if(!in_array('fecha1c', $campos)) $this->db->query('ALTER TABLE prmo ADD COLUMN fecha1c DATE          NULL DEFAULT NULL COMMENT \'Fecha de la Primera Cuota\' AFTER `monto1i`');
		if(!in_array('moneda',  $campos)) $this->db->query('ALTER TABLE prmo ADD moneda   CHAR(3)    NULL DEFAULT NULL COLLATE   AFTER id ');
		if(!in_array('mdivisa',  $campos)) $this->db->query('ALTER TABLE prmo ADD mdivisa   CHAR(3)    NULL DEFAULT NULL COLLATE   AFTER factura ');


		if(!$this->db->table_exists('itchrel')){
			$mSQL="CREATE TABLE `itchrel` (
				`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				`tipo_doc` CHAR(2) NULL DEFAULT NULL,
				`numero` VARCHAR(8) NULL DEFAULT NULL,
				`monto` DECIMAL(12,2) NULL DEFAULT NULL,
				`iditccli` INT(11) UNSIGNED NULL DEFAULT NULL,
				`idprmo` INT(11) UNSIGNED NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				INDEX `tipo_doc_numero` (`tipo_doc`, `numero`),
				INDEX `iditccli` (`iditccli`),
				INDEX `idprmo` (`idprmo`)
			)
			COMMENT='Relacion de cheques'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		// Detalle de prestamo a cuotas
		if(!$this->db->table_exists('prmobc')){
			$mSQL="
				CREATE TABLE prmobc (
					fecha     DATE NULL DEFAULT NULL            COMMENT 'Fecha de la cuota',
					capital   DECIMAL(13,2) NULL DEFAULT NULL   COMMENT 'Capital',
					interes   DECIMAL(12,2) NULL DEFAULT '0.00' COMMENT 'Interes',
					seguro    DECIMAL(12,2) NULL DEFAULT '0.00' COMMENT 'Seguro',
					otros     DECIMAL(12,2) NULL DEFAULT '0.00' COMMENT 'Otros',
					transac   VARCHAR(8) NULL DEFAULT '0.00'    COMMENT 'Transaccion en',
					id_prmo   INT(11) NOT NULL DEFAULT '0'      COMMENT 'Id de PRMO',
					id        INT(11) NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (`id`),
					INDEX `transaccion` (`transac`)
				)
				COMMENT='Prestamos Bancarios'
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC
				";
			$this->db->simple_query($mSQL);
		}


	}
}
