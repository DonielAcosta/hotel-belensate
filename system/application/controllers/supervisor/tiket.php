<?php
class Tiket extends Controller {
	var $mModulo='TIKET';
	var $titp='Tickets de Servicio';
	var $tits='Tickets de Servicio';
	var $url ='supervisor/tiket/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		//$this->datasis->modulo_nombre( $modulo, $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 1024, 500, 'supervisor/tiket' );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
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
	<tr>
		<td colspan="2" style="text-align:center;border-width:1px;border-style:solid;border-color:#CCCCCC;"><spam style="font-size:16px;font-weight:bold;">Prioridades</spam></td>
	</tr>
	<tr>
		<td><div class="tema1"><a style="width:90px" href="#" id="subep">Subir'.img(array('src' => 'images/arrow_up.png'  , 'alt' => 'Bajar',  'title' => 'Bajar', 'border'=>'0')).'</a></div></td>
		<td><div class="tema1"><a style="width:90px" href="#" id="bajap">Bajar'.img(array('src' => 'images/arrow_down.png', 'alt' => 'Subir',  'title' => 'Subir', 'border'=>'0')).'</a></div></td>
	</tr>
	<tr style="background:#CCCCDD;">
		<td><img src="'.base_url().'images/circulorojo.png" width="20" height="18" border="0" />Muy Alta</td>
		<td><img src="'.base_url().'images/circulonaranja.png" width="20" height="18" border="0" />Alta</td>
	</tr>
	<tr style="background:#CCCCDD;">
		<td><img src="'.base_url().'images/circuloamarillo.png" width="20" height="18" border="0" />Media</td>
		<td><img src="'.base_url().'images/circuloazul.png" width="20" height="18" border="0" />Baja</td>
	</tr>
	<tr style="background:#CCCCDD;">
		<td colspan="2"><img src="'.base_url().'images/circuloverde.png" width="20" height="18" border="0" />Muy Baja</td>
	</tr>
	<tr>
		<td colspan="2" style="text-align:center;border-width:1px;border-style:solid;border-color:#CCCCCC;"><spam style="font-size:16px;font-weight:bold;">Estados</spam></td>
	</tr>
	<tr>
		<td colspan="2"><div class="tema1"><a style="width:190px" href="#" id="cestado">Cambio de Estado'.img(array('src' => 'images/face-smile.png', 'alt' => 'Estado',  'title' => 'Estado', 'border'=>'0')).'</a></div></td>
	</tr>

	<tr style="background:#CCDDCC;">
		<td><img src="'.base_url().'images/face-crying.png" width="20" height="18" border="0" />Nuevo</td>
		<td><img src="'.base_url().'images/face-tired.png"  width="20" height="18" border="0" />Pendiente</td>
	</tr>
	<tr style="background:#CCDDCC;">
		<td><img src="'.base_url().'images/face-cool.png" width="20" height="18" border="0" />Cerrado</td>
		<td><img src="'.base_url().'images/face-smile.png" width="20" height="18" border="0" />Resuelto</td>
	</tr>
	<tr>
	<td colspan="2" style="text-align:center;border-width:1px;border-style:solid;border-color:#CCCCCC;"><spam style="font-size:16px;font-weight:bold;">Tecnicos/Empresas</spam></td>
	</tr>
	<tr>
	<td colspan="2"><div class="tema1"><a style="width:190px" href="#" id="atecnico">Asignar Tecnico</a></div></td>
</tr>
<tr>
<td colspan="2"><div class="tema1"><a style="width:190px" href="#" id="ctecnico">Cambiar Tecnico</a></div></td>
</tr>
<tr>
<td colspan="2"><div class="tema1"><a style="width:190px" href="#" id="tecn">Tecnicos</a></div></td>
</tr>
<tr>
<td colspan="2"><div class="tema1"><a style="width:190px" href="#" id="emp">Empresas</a></div></td>
</tr>
</table>
</div>
</div> <!-- #LeftPane -->
';


		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar conversacion'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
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
		}
		return el;
	};
	function fprioridad(el, val, opts){
		var meco=\'<div><img src="'.base_url().'images/circuloverde.png" width="20" height="18" border="0" /></div>\';
		if ( el == "1" ){
			meco=\'<div><img src="'.base_url().'images/circulorojo.png" width="20" height="18" border="0" /></div>\';
		} else if (el == "2") {
			meco=\'<div><img src="'.base_url().'images/circulonaranja.png" width="20" height="18" border="0" /></div>\';
		} else if (el == "3") {
			meco=\'<div><img src="'.base_url().'images/circuloamarillo.png" width="20" height="20" border="0" /></div>\';
		} else if (el == "4") {
			meco=\'<div><img src="'.base_url().'images/circuloazul.png" width="20" height="20" border="0" /></div>\';
		} else if (el == "5") {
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

		$this->load->view('jqgrid/crud2',$param);
	}


	//******************************************************************
	//Funciones de los Botones
	//
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function masterval() { return master; };

		$(function() {
			$( "input:submit, a, button", ".otros" ).button();
		});
		';


		$bodyscript .= 'function cpanel(id,tecnico,estado){
			if(estado == "C"){
				$("#ctecnico").hide();
				$("#atecnico").hide();
				$("#cestado").hide();
				
			}else {
				if (tecnico > 0){
					$("#ctecnico").show();
					$("#atecnico").hide();
					$("#cestado").show();
				}else{
					$("#ctecnico").hide();
					$("#atecnico").show();
					$("#cestado").show();
				}
			}
		}';


		$bodyscript .= '
		$( "#subep" ).click(function() {
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				$.get("'.base_url().'supervisor/tiket/subep/"+id,
				function(data){
					alert(data);
					$("#newapi'. $grid0.'").trigger("reloadGrid");
				});
			} else { $.prompt("<h1>Por favor Seleccione un Ticket</h1>");}
		});
		';



		$bodyscript .= '
		$( "#bajap" ).click(function() {
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				$.get("'.base_url().'supervisor/tiket/bajap/"+id,
				function(data){
					alert(data);
					$("#newapi'. $grid0.'").trigger("reloadGrid");
				});
			} else { $.prompt("<h1>Por favor Seleccione un Ticket</h1>");}
		});
		';

		$bodyscript .= '
		$("#cestado").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'. $grid1.'").jqGrid(\'getRowData\',id);

				$.prompt("<h1>Cambiar Estado del Tiket "+id+"</h1>",{
						buttons: { "Cerrado":1,  "Resuelto":2, "Pendiente":3, "Cancelar": 0 }, 
						submit: function(e,v,m,f){
							if (v) {
								$.post("'.site_url('supervisor/tiket/cestado/').'/"+id+"/"+v, { mid: id, },
								function(data){ alert(data); });
							}
						}
					}
				);
			} else { $.prompt("<h1>Por favor Seleccione un Ticket</h1>");}
		});
		';

		$mSQL="SELECT id, tecnico FROM tikett where estado='A' ORDER BY tecnico";
		$tecnicop = $this->datasis->llenaopciones($mSQL, false, 'tecnico');
		$tecnicop = str_replace('"',"'",$tecnicop);
	

		
		$bodyscript .= '
		$("#atecnico").click( function(){
				var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				
				if (id)	{
				var mcome1 = "<h1>Asignar Tecnico</h1><table align=\'center\'><tr>"+
					"<td>'.$tecnicop.'</td></tr>"+
					"<tr>"+
					"</tr></table>";
					var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Asignar: true, Cancelar: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.post("'.site_url('supervisor/tiket/asignatecnico').'/", { numero: f.mrecla, tecnico: f.tecnico, mid: id, estado: f.estado, },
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
					state1: {html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, buttons: {Ok:true},
				}
			};$.prompt(mprepanom);		
		} else { $.prompt("<h1>Por favor Seleccione un Ticket</h1>");}
		});';




		$bodyscript .= '
		$("#ctecnico").click( function(){
				var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				
				if (id)	{
				var mcome1 = "<h1>Cambiar Tecnico</h1><table align=\'center\'><tr>"+
					"<td>Tecnico Nuevo:</td>"+
					"<td>'.$tecnicop.'</td></tr>"+
					"<tr>"+
					"<td>Motivo del cambio:</td>"+
					"<td><textarea id=\'mrecla\' name=\'mrecla\' size=\'6\'  value=\'\'></textarea></td></tr></table>";
					var mprepanom =
				{
					state0: {
						html: mcome1,
						buttons: { Cambiar: true, Cancelar: false },
						submit: function(e,v,m,f){
							mfecha = f.mfecha;
							if (v) {
								$.post("'.site_url('supervisor/tiket/cambiatecnico').'/", { numero: f.mrecla, tecnico: f.tecnico, mid: id, creareparto: f.crearep, },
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
					state1: {html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>", focus:1, buttons: {Ok:true},
				}
			};$.prompt(mprepanom);		
		} else { $.prompt("<h1>Por favor Seleccione un Ticket</h1>");}
		});';




		
		$bodyscript .= '
		$("#a1").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.base_url().'formatos/ver/TIKET/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
			} else { $.prompt("<h1>Por favor Seleccione un Movimiento</h1>");}
		});
		';


		$bodyscript .= '
		$("#tecn").click( function(){
			$.post("'.site_url('supervisor/tiket/gsalform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"Tecnicos Proteo", width: 410, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});
		';

		$bodyscript .= '
		$("#emp").click( function(){
			$.post("'.site_url('supervisor/tiket/empform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"Tecnicos Proteo", width: 410, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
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
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'datadeta/create').'/"+id, function(data){
				$("#fedita").dialog({title:"Agregar respuesta a ticket "+id});
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function tiketshow(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'mostrar').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		







		$bodyscript .= '
		function tiketdel() {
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
		//Wraper de javascript
		$bodyscript .= '
		$(function(){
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
		$("#fedita").dialog({
			autoOpen: false, height: 400, width: 600, modal: true,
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/TIKET').'/\'+res.id+\'/id\'').';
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
					$("#newapi'.$grid0.'").trigger("reloadGrid");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				$("#newapi'.$grid0.'").trigger("reloadGrid");
				$("#fborra").html("");
			}
		});';



		$bodyscript .= '});'."\n";
		$bodyscript .= "\n</script>\n";

		return $bodyscript;
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid(  $deployed = false, $xmes = 'true'){
		$i      = 1;
		$editar = "true";

		$estado    = array('N'=>'Nuevo','P'=>'Pendiente','R'=>'Resueltos','C'=>'Cerrado');
		$prioridad = array('1'=>'Muy Alta','2'=>'Alta','3'=>'Media','4'=>'Baja','5'=>'Muy baja');

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 50,
			'editable'      => 'false',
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
*/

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

		$grid->addField('contenido');
		$grid->label('Contenido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 400,
			'edittype'      => "'textarea'",
			'editoptions'   => "{ rows:24, cols:80}",
			'formoptions'   => '{ label:"Cont." }'
		));

		$grid->addField('prioridad');
		$grid->label('Prioridad');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 40,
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




$grid->addField('tecnico');
$grid->label('Tecnico');
$grid->params(array(
	'align'         => "'center'",
	'search'        => 'true',
	'editable'      => true,
	'width'         => 40,
	'edittype'      => "'select'",
	'editrules'     => '{ required:false}',
	'editoptions'   => '{ size:30, maxlength: 50 }',
	'stype'         => "'text'",
));



		$grid->addField('asignado');
		$grid->label('Asignado');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 50 }'
		));

		$grid->addField('fcierre');
		$grid->label('F. Cierre');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 50 }'
		));


		$grid->addField('empresa');
		$grid->label('Empresa');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 50 }'
		));

		$grid->addField('departamento');
		$grid->label('Departamento');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 50 }'
		));

		$grid->addField('solicitante');
		$grid->label('Solicitante');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 50 }'
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('170');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setOndblClickRow(',ondblClickRow: function(rid){ $(gridId1).jqGrid("viewGridRow", rid, {closeOnEscape:true}); }');

		$grid->setOnSelectRow(' function(id){
				if (id){
					var reti = $(gridId1).getRowData(id);
					var ret = $("#titulos").getRowData(id);
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					master = id;
					cpanel(id,reti.tecnico,reti.estado);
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
		$grid->setDelete(false);
		$grid->setSearch(false);
		$grid->setRowNum(20);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: tiketadd, editfunc: tiketedit, delfunc: tiketdel, viewfunc: tiketshow");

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
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('tiket');
		$mWHERE[] = array( '','padre','S','' );

		$response   = $grid->getData('tiket', array(array()), array(), false, $mWHERE, 'tiket.id desc, tiket.estampa ', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	//
	function setData()
	{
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
				$data['padre']   = 'S';

				$this->db->insert('tiket', $data);
				echo "Registro Agregado";

				logusu('TIKET',"Registro Numero $id INCLUIDO");
			} else
			echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			//echo "Registro No Modificable";

		} elseif($oper == 'del') {
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM tiket WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->simple_query("DELETE FROM tiket WHERE id=$id ");
				logusu('TIKET',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridIt( $deployed = false ){
		$i      = 1;
		$editar = "true";

		$estado    = array("N"=>"Nuevo","P"=>"Pendiente","R"=>"Resueltos","C"=>"Cerrado");
		$prioridad = array("1"=>"Muy Alta","2"=>"Alta","3"=>"Media","4"=>"Baja","5"=>"Muy baja");

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Numero');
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
		if ($id == false ){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM tiket WHERE padre='S' AND estado NOT IN ('C','R')");
		}

		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('tiket');
		$mWHERE[] = array( '','padre','N','' );
		$mWHERE[] = array( '','pertenece',$id,'' );

		$response   = $grid->getData('tiket', array(array()), array(), false, $mWHERE, 'tiket.id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	//
	function setDataIt()
	{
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
				$this->db->insert('tiket', $data);
				$id = $this->db->insert_id();

				// Modifica El Padre
				$this->db->where('id', $data['pertenece']);
				$this->db->update('tiket',array("estado"=>"P"));
				echo "Registro Agregado";
				logusu('TIKET',"Registro Numero $id Pertenece ".$data['pertenece']." INCLUIDO");
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			//unset($data['ubica']);
			//$this->db->where('id', $id);
			//$this->db->update('tiket', $data);
			//logusu('TIKET',"Registro ????? MODIFICADO");
			echo "Registro Modificado";

		} elseif($oper == 'del') {
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM tiket WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->simple_query("DELETE FROM tiket WHERE id=$id ");
				logusu('TIKET',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}



	//******************************************************************
	// Baja la Prioridad
	//
	function bajap(){
		$id = $this->uri->segment($this->uri->total_segments());
		if ( $id > 0 ){
			$prioridad  = $this->datasis->dameval("SELECT prioridad FROM tiket WHERE id=$id");
			if ( $prioridad <= 1 ){
				echo "No puede Bajarla del Minimo";
			} else {
				$prioridad = $prioridad - 1;
				$this->db->where('id', $id);
				$this->db->update('tiket', array("prioridad"=>$prioridad));
				echo "Prioridad Disminuida";
			}
		} else {
			echo "Error de seleccion ";
		}
	}


	//******************************************************************
	// Baja la Prioridad
	//
	function subep(){
		$id = $this->uri->segment($this->uri->total_segments());
		if ( $id > 0 ){
			$prioridad  = $this->datasis->dameval("SELECT prioridad FROM tiket WHERE id=$id");
			if ( $prioridad >= 5  ){
				echo "No puede Subirla mas del Maximo";
			} else {
				$prioridad = $prioridad + 1;
				$this->db->where('id', $id);
				$this->db->update('tiket', array("prioridad"=>$prioridad));
				echo "Prioridad Aumentada";
			}
		} else {
			echo "Error de seleccion ";
		}
	}

	//******************************************************************
	// Cambia Estado
	//
	function cestado(){
		$id_actual     = $this->input->post('mid');
		$id  = $this->uri->segment($this->uri->total_segments()-1);
		$edo_actual    =$this->datasis->dameval("SELECT estado FROM tiket WHERE id=$id_actual");
		$edo = $this->uri->segment($this->uri->total_segments());


			$fcierre=date("Y-m-d H:i:s");
			if ( $id > 0 && $edo > 0 ){
				if ( $edo == 1 ){
					$estado = "C";
					$data = array(
						'estado' => $estado,
						'fcierre' => $fcierre,
					);	
					$this->db->where('id', $id);
					$this->db->update('tiket', $data);}
				elseif ( $edo == 2){
					$estado = "R";
					$data = array(
						'estado' => $estado,
						'fcierre' => $fcierre,
					);	
					$this->db->where('id', $id);
					$this->db->update('tiket', $data);}
				else{
					$estado = "P";
					$data = array(
						'estado' => $estado,
						'fcierre' => NULL,
					);	
					$this->db->where('id', $id);
					$this->db->update('tiket', $data);}

					echo "Cambio de Estado Realizado";
			
			} else {
				echo "Error de seleccion ";
				}
			} 


//******************************************************************
// Asigna tecnico
//
	function asignatecnico(){
		$id     = $this->input->post('mid');
		$tecnico     = $this->input->post('tecnico');
		if ( $id > 0 ){
			$actual  = $this->datasis->dameval("SELECT tecnico FROM tiket WHERE id=$id");
			$data = array(
				'tecnico' => $tecnico,
				'asignado' => date("Y-m-d H:i:s"),
			);	
			if ( $actual ==''  ){
				$this->db->where('id', $id);
				$this->db->update('tiket', $data);
				echo "Tecnico Asignado";
			}
		} else {
			echo "Error de seleccion ";
		}
	}



//******************************************************************
// Cambia tecnico
//
function cambiatecnico(){
	$id     = $this->input->post('mid');
	$contenido     = $this->input->post('numero');
	$tecnico     = $this->input->post('tecnico');
	if ( $id > 0 ){
		//Detalles de la actualizacion
		$data = array(
			'pertenece' => $id,
			'estado' => 'N',
			'padre' => 'N',
			'contenido' => $contenido,
			'usuario' => $this->session->userdata('usuario'),
		);	

		//Actualiza principal
		$data2 = array(
			'tecnico' => $tecnico,
			'asignado' => date("Y-m-d H:i:s"),
		);
		//Ejecuta Detalles de la actualizacion
		$this->db->insert('tiket', $data);
		//Ejecuta Actualiza principal	
		$this->db->where('id', $id);
		$this->db->update('tiket', $data2);



		echo "Cambio de Tecnico procesado con exito";
	} else {
		echo "Error de seleccion ";
	}
}






	//******************************************************************
	// DataEdit
	//
	function dataedit(){

		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'tiket');

		$edit->on_save_redirect=false;
		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->script($script,'create');
		$edit->script($script,'modify');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );
		$edit->pre_process('delete', '_pre_delete' );

		$edit->prioridad = new dropdownField('Prioridad', 'prioridad');
		$edit->prioridad->options(array("1"=>'Muy Alta',"2"=>"Alta","3"=>"Media","4"=>"Baja","5"=>"Muy baja"));
		$edit->prioridad->insertValue=5;
		$edit->prioridad->style='width:150px;font-size:0.9em';
		$edit->prioridad->rule='required';

		$edit->tipo = new dropdownField('Tipo de Solicitud', 'tipo');
		$edit->tipo->option('', 'Seleccione el tipo de solicitud');
		$edit->tipo->options(array("1"=>'Reporte (Nuevo)',"2"=>"Modulo (Nuevo)","3"=>"Reporte (Arreglo)","4"=>"Modulo (Arreglo)","5"=>"Otro"));
		$edit->tipo->style='width:150px;font-size:0.9em';
		$edit->tipo->rule='required';

		$edit->empresa = new  dropdownField ('Empresa', 'empresa');
		$edit->empresa->option('', 'Seleccione una empresa');
		$edit->empresa->options("SELECT id, empresa FROM tikete ORDER BY empresa");
		$edit->empresa->style='width:150px;font-size:0.9em';
		$edit->empresa->rule='required';

		$edit->departamento = new  dropdownField ('Departamento', 'departamento');
		$edit->departamento ->option('', 'Seleccione un Departamento');
		$edit->departamento ->options("SELECT departa, depadesc FROM depa ORDER BY depadesc");
		$edit->departamento ->style='width:150px;font-size:0.9em';
		$edit->departamento ->rule='required';


		$edit->contenido = new textareaField('Contenido','contenido');
		$edit->contenido->rule = '';
		$edit->contenido->cols = 60;
		$edit->contenido->rows = 11;
		$edit->contenido->rule='required';


		$edit->solicitante = new  dropdownField ('Solicitante', 'solicitante');
		$edit->solicitante ->option('', 'Seleccione un Usuario');
		$edit->solicitante ->options("SELECT us_codigo, us_nombre FROM usuario where activo='S' ORDER BY us_nombre");
		$edit->solicitante ->style='width:150px;font-size:0.9em';
		$edit->solicitante ->rule='required';


		$edit->tecnico = new  dropdownField ('Tecnico', 'tecnico');
		$edit->tecnico->option('', 'Seleccione un tecnico');
		$edit->tecnico->options("SELECT id, tecnico FROM tikett where estado='A' ORDER BY tecnico");
		$edit->tecnico->style='width:150px;font-size:0.9em';
		//$edit->tecnico->rule='required';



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

		$edit->estado = new autoUpdateField('estado','N', 'N');
		$edit->padre  = new autoUpdateField('padre' ,'S', 'S');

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

		$id  = $this->uri->segment($this->uri->total_segments());

		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'tiket');

		$edit->on_save_redirect=false;
		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->script($script,'create');
		$edit->script($script,'modify');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );
		$edit->pre_process('delete', '_pre_delete' );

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

/*
		$edit->tecnico = new  dropdownField ('Tecnico', 'tecnico');
		$edit->tecnico->option('', 'Seleccione un tecnico');
		$edit->tecnico->options("SELECT codigo, concat( nombre, ' ',TRIM(apellido)) nombre FROM pers where cargo='100' ORDER BY nombre");
		$edit->tecnico->style='width:150px;font-size:0.9em';
		$edit->tecnico->rule='required';
*/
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









	//******************************************************************
	// Forma de Tecnicos
	//
	function gsalform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'false',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 40,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));
		
		$grid->addField('tecnico');
		$grid->label('Tecnico');
		$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 100,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('estado');
		$grid->label('Estado (Activo/Inactivo)');
		$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 100,
				'edittype'      => "'checkbox'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ value:"A:I" }',
		));


		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('390');
		$grid->setHeight('220');

		$grid->setUrlget(site_url('supervisor/tiket/getgsal/'));
		$grid->setUrlput(site_url('supervisor/tiket/setgsal/'));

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


	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getgsal(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('tikett');
		$response   = $grid->getData('tikett', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setgsal(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = "id";
		$check  = 0;
	
		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM tikett WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
						$this->db->insert('tikett', $data);
						echo "Registro Agregado";
				
						logusu('GSAL',"Registro ????? INCLUIDO");
				} else
						echo "Ya existe un registro con ese $mcodp";
			} else
			echo "Fallo Agregado!!!";
	
		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM tikett WHERE id=$id");
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('tikett', $data);
				//logusu('GSAL',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			//}
			
		} elseif($oper == 'del') {
				$this->db->query("DELETE FROM tikett WHERE id=$id ");
				//logusu('GSAL',"Registro ${id} ELIMINADO");
				echo "Registro Eliminado";
		};
	}







//******************************************************************
	// Forma de Empresas
	//
	function empform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'   => 'false',
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 40,
			'editable' => 'false',
			'search'   => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));
		
		$grid->addField('empresa');
		$grid->label('Empresa');
		$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 100,
				'edittype'      => "'text'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('estado');
		$grid->label('Estado (Activo/Inactivo)');
		$grid->params(array(
				'search'        => 'true',
				'editable'      => 'true',
				'width'         => 100,
				'edittype'      => "'checkbox'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ value:"A:I" }',
		));




		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('390');
		$grid->setHeight('220');

		$grid->setUrlget(site_url('supervisor/tiket/getemp/'));
		$grid->setUrlput(site_url('supervisor/tiket/setemp/'));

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


	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getemp(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('tikete');
		$response   = $grid->getData('tikete', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setemp(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = "id";
		$check  = 0;
	
		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM tikete WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
						$this->db->insert('tikete', $data);
						echo "Registro Agregado";
				
						//logusu('GSAL',"Registro ????? INCLUIDO");
				} else
						echo "Ya existe un registro con ese $mcodp";
			} else
			echo "Fallo Agregado!!!";
	
		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM tikete WHERE id=$id");
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('tikete', $data);
				//logusu('GSAL',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			//}
			
		} elseif($oper == 'del') {
				$this->db->query("DELETE FROM tikete WHERE id=$id ");
				//logusu('GSAL',"Registro ${id} ELIMINADO");
				echo "Registro Eliminado";
		};
	}








	//******************************************************************
	// Muestra la conversacion
	//
	function mostrar(){
		$id  = $this->uri->segment($this->uri->total_segments());
		$msalida = '';

		$mSQL = 'SELECT date(a.estampa) fecha, time(a.estampa) hora , a.usuario, b.us_nombre, a.contenido FROM tiket a LEFT JOIN usuario b ON a.usuario=b.us_codigo WHERE a.id='.$id ;
		$trae = $this->datasis->damereg($mSQL);

		//$msalida .= '<h2>Planteamiento</h2>';
		$msalida .= '<table width="98%" align="center" cellspacing="0" cellpadding="0">';

		$msalida .= '<tr style="font-size:1.5em;background:#CCCCCC;border-bottom:1px solid;"><td>Fecha: '.$trae['fecha'].'</td><td>Hora: '.$trae['hora'].'</td><td> Usuario: '.$trae['us_nombre'].'</td></tr>';
		$contenido = str_replace("\n","<br>",$trae['contenido']);
		$msalida .= '<tr><td colspan="3">'.$contenido.'</tdtd></tr>';

		$mSQL = 'SELECT date(a.estampa) fecha, time(a.estampa) hora , a.usuario, b.us_nombre, a.contenido FROM tiket a LEFT JOIN usuario b ON a.usuario=b.us_codigo WHERE a.pertenece='.$id.' ORDER BY estampa';

		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$msalida .= '<tr style="font-size:1.5em;background:#CCCCCC;border-bottom:1px solid;"><td>Fecha: '.$row->fecha.'</td><td>Hora: '.$row->hora.'</td><td> Usuario: '.$row->us_nombre.'</td></tr>';
				$contenido = str_replace("\n","<br>",$row->contenido );
				$msalida .= '<tr><td colspan="3">'.$contenido.'</tdtd></tr>';
			}
		}
		$msalida .= '</table>';

		echo $msalida;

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
		return false;
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		$id = $do->get('id');
		$tecnico= $this->datasis->dameval("SELECT tecnico FROM tiket WHERE id=$id");
		if(!empty($tecnico)){
			$data = array(
				'asignado' => date("Y-m-d H:i:s"),
			);	
			$this->db->where('id', $id);
			$this->db->update('tiket', $data);
		
		}
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	function instalar(){

		if (!$this->db->table_exists('tiket')) {
			$mSQL="CREATE TABLE `tiket` (
			  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			  `padre` char(1) DEFAULT NULL,
			  `pertenece` bigint(20) unsigned DEFAULT NULL,
			  `prioridad` smallint(5) unsigned DEFAULT NULL,
			  `usuario` varchar(50) DEFAULT NULL,
			  `contenido` text,
			  `estampa` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			  `actualizado` timestamp NULL DEFAULT NULL,
			  `estado` char(1) DEFAULT 'N',
			  PRIMARY KEY (`id`),
			  KEY `id` (`id`)
			) ENGINE=MyISAM AUTO_INCREMENT=51 DEFAULT CHARSET=latin1";
			$this->db->simple_query($mSQL);
		}

		$campos=$this->db->list_fields('tiket');
		if(!in_array('tecnico',  $campos)) $this->db->query("ALTER TABLE tiket ADD COLUMN tecnico VARCHAR(100) NULL DEFAULT NULL COMMENT 'Tecnico Asignado'");
        if(!in_array('asignado',  $campos)) $this->db->query("ALTER TABLE tiket ADD COLUMN asignado timestamp NULL DEFAULT NULL COMMENT 'Fecha de Asignacion'");
		if(!in_array('empresa',  $campos)) $this->db->query("ALTER TABLE tiket ADD COLUMN empresa VARCHAR(100) NULL DEFAULT NULL COMMENT 'Empresa solicitante'");
		if(!in_array('departamento',  $campos)) $this->db->query("ALTER TABLE tiket ADD COLUMN departamento VARCHAR(100) NULL DEFAULT NULL COMMENT 'departamento solicitante'");
		if(!in_array('solicitante',  $campos)) $this->db->query("ALTER TABLE tiket ADD COLUMN solicitante VARCHAR(100) NULL DEFAULT NULL COMMENT 'usuario solicitante'");
		if(!in_array('tipo',  $campos)) $this->db->query("ALTER TABLE tiket ADD COLUMN tipo VARCHAR(100) NULL DEFAULT NULL COMMENT 'Tipo de Solicitud'");
		if(!in_array('fcierre',  $campos)) $this->db->query("ALTER TABLE tiket ADD COLUMN fcierre timestamp NULL DEFAULT NULL COMMENT 'Fecha de Cierre'");
	
		if (!$this->db->table_exists('tikete')) {
		$mSQL="CREATE TABLE `tikete` (
			`id` INT(11) NOT NULL AUTO_INCREMENT,
			`empresa` VARCHAR(15) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
			`estado` CHAR(1) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
			PRIMARY KEY (`id`) USING BTREE
		)
		COLLATE='utf8mb4_general_ci'
		ENGINE=MyISAM";
		$this->db->simple_query($mSQL);
	}


	
	if (!$this->db->table_exists('tikett')) {
		$mSQL="CREATE TABLE `tikett` (
			`id` INT(11) NOT NULL AUTO_INCREMENT,
			`tecnico` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
			`estado` CHAR(1) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
			PRIMARY KEY (`id`) USING BTREE
		)
		COLLATE='utf8mb4_general_ci'
		ENGINE=MyISAM";
		$this->db->simple_query($mSQL);
	}







}

}

?>