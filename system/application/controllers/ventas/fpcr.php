<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Fpcr extends Controller {
	var $mModulo = 'FPCR';
	var $titp    = 'Reestructuración de crédito';
	var $tits    = 'Reestructuración de crédito';
	var $url     = 'ventas/fpcr/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'FPCR', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'19V','titulo'=>'Reestructuracion de credito','mensaje'=>'Reestructuracion de credito','panel'=>'TRANSACCIONES','ejecutar'=>'ventas/fpcr','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		//$grid->wbotonadd(array("id"=>"funcion",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Ejemplo"));
		
		$grid->wbotonadd(array("id"=>"fimprime", "img"=>"assets/default/images/print.png", "alt" => "Imprimir", "label"=>"Imprimir"));
		
		if($this->datasis->sidapuede('FPCROTR','actualizar%')){
			$grid->wbotonadd(array("id"=>"factualiza", "img"=>"images/face-smile.png", "alt" => "Actualizar", "label"=>"Actualizar"));
			$grid->wbotonadd(array("id"=>"freversa", "img"=>"images/face-surprise.png", "alt" => "Reversar", "label"=>"Reversar"));
		}
		
		if($this->datasis->sidapuede('FPCR','BORR_REG%')){
			$grid->wbotonadd(array("id"=>"felimina", "img"=>"images/face-crying.png", "alt" => "Eliminar", "label"=>"Eliminar"));
		}
		
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro'),
			array('id'=>'fformap',  'title'=>'Formas de pago')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);
		
		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('FPCR', 'JQ');
		$param['otros']       = $this->datasis->otros('FPCR', 'JQ');
		$param['funciones']   = $funciones;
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
		$bodyscript .= $this->jqdatagrid->bsshow('fpcr', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'fpcr', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'fpcr', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('fpcr', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		*/
		
		$bodyscript .= '
		function tconsulta(transac){
			if (transac)	{
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Transaccion invalida</h1>");
			}
		};';
		
		$bodyscript .= '
		function fpcradd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';
		
		$bodyscript .= '
		function fpcredit(){
			var id     = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if (ret.estatus=="P") {
					$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog( "open" );
					});
				} else {
					$.prompt("<h1>La reestructuración no se puede modificar porque ya fue cobrada.</h1>");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';
		
		$bodyscript .= '
		function fpcrdel(){
			var id  = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				if(confirm(" Seguro desea eliminar el registro?")){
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
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		};';

		$bodyscript .= '
		function fpcrshow(){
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
			autoOpen: false, height: 550, width: 780, modal: true,
			buttons: {
				"Guardar": function() {
					$("#accion").prop("disabled", false);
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
		
		$bodyscript .= '
		$("#fformap").dialog({
			autoOpen: false, height: 550, width: 780, modal: true,
			buttons: {
				"Cancelar": function() {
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
		$("#factualiza").click( function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var est = ret.estatus;
				if(est == "P"){
					if(confirm("¿Está seguro de querer actualizar?")){
						$.post("'.site_url($this->url.'ccli').'/"+ret.id+"/"+ret.cod_cli+"/"+ret.importe_amortiza, { cliente: ret.cliente }, function(data){
							$("#fformap").html(data);
							$("#fformap").dialog( "open" );
						});
					}
				}else{
					$.prompt("<h1>El registro ya se encuentra actualizado</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';
		
		$bodyscript .= '
		$("#freversa").click( function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var est = ret.estatus;
				if(est == "A"){
					if(confirm("¿Está seguro de querer reversar?")){
						$.post("'.site_url($this->url.'reversar').'/"+ret.id, function(data){
							var json = JSON.parse(data);
							if(json.msj == "A"){
								apprise("Registro reversado.");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								apprise(json.msj);
							}
						});
					}
				}else{
					$.prompt("<h1>El registro se encuentra pendiente</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';
		
		$bodyscript .= '
		$("#felimina").click( function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var est = ret.estatus;
				if(est == "P"){
					if(confirm("¿Está seguro de querer eliminar el registro?")){
						$.post("'.site_url($this->url.'eliminar').'/"+ret.id, function(data){
							var json = JSON.parse(data);
							if(json.msj == "A"){
								apprise("Registro eliminado.");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								apprise(json.msj);
							}
						});
					}
				}else{
					$.prompt("<h1>El registro se encuentra actualizado</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';
		
		$bodyscript .= '
		$("#fimprime").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);

			if (id)	{
				if (ret.accion == "B") {
					'.$this->datasis->jwinopen(site_url('formatos/ver/FPCRB/').'/\'+ret.id').';
				} else {
					'.$this->datasis->jwinopen(site_url('formatos/ver/FPCRD/').'/\'+ret.id').';
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		
		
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
		
		
		$grid->addField('accion');
		$grid->label('Accion');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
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


		$grid->addField('propuesta');
		$grid->label('Propuesta');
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


		$grid->addField('cliente');
		$grid->label('Cliente');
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

		
		$grid->addField('transac');
		$grid->label('Transaci&oacute;n');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
			'edittype'      => "'text'",
			'formatter'     => 'ltransac'
		));


		$grid->addField('importe_amortiza');
		$grid->label('Importe_amortiza');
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


		$grid->addField('cuotas_pend');
		$grid->label('Cuotas_pend');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('tasa');
		$grid->label('Tasa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('cobranza');
		$grid->label('Cobranza');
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


		$grid->addField('monto_cuotas');
		$grid->label('Monto_cuotas');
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


		$grid->addField('deuda_pend');
		$grid->label('Deuda_pend');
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


		$grid->addField('intereses_giros');
		$grid->label('Intereses_giros');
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


		$grid->addField('comi_giros');
		$grid->label('Comi_giros');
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


		$grid->addField('saldo_presta');
		$grid->label('Saldo_presta');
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


		$grid->addField('saldo_capital');
		$grid->label('Saldo_capital');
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


		$grid->addField('nro_cuotas_recal');
		$grid->label('Nro_cuotas_recal');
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
		$grid->setAdd(    $this->datasis->sidapuede('FPCR','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('FPCR','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('FPCR','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('FPCR','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		*/
		
		$grid->setAdd(   true);
		$grid->setEdit(  true);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		
		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.id !== undefined){
					if(aData.estatus == "P"){
						$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#579557" });
					}
					if(aData.estatus == "A"){
						$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#526C85" });
					}
					if(aData.accion == "B"){
						$(this).jqGrid( "setCell", rid, "accion","", {color:"#FFFFFF", background:"#9C2F9C" });
					}
					if(aData.accion == "D"){
						$(this).jqGrid( "setCell", rid, "accion","", {color:"#FFFFFF", background:"#FFA500" });
					}
				}
			}
		');

		$grid->setBarOptions("addfunc: fpcradd, editfunc: fpcredit, delfunc: fpcrdel, viewfunc: fpcrshow");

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
		$mWHERE = $grid->geneTopWhere('fpcr');

		$response   = $grid->getData('fpcr', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM fpcr WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('fpcr', $data);
					echo "Registro Agregado";

					logusu('FPCR',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM fpcr WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM fpcr WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE fpcr SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("fpcr", $data);
				logusu('FPCR',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('fpcr', $data);
				logusu('FPCR',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM fpcr WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM fpcr WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM fpcr WHERE id=$id ");
				logusu('FPCR',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit','datadetails');
		
		$script = '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';
		
		$do = new DataObject('fpcr');
		$do->rel_one_to_many('itfpcr', 'itfpcr', array('numero'=>'numero'));
		$do->rel_one_to_many('fpcrp', 'fpcrp', array('numero'=>'numero'));
		$do->rel_one_to_many('fpcrc', 'fpcrc', array('numero'=>'numero'));
		$do->order_rel_one_to_many('itfpcr','nrocuota');
		$do->order_rel_one_to_many('fpcrp','nro');
		$do->order_rel_one_to_many('fpcrc','nro');
	
		$edit = new DataDetails('Propuesta', $do);
		$edit->set_rel_title('itfpcr','Amortizacion <#o#>');
		$edit->set_rel_title('fpcrp','Vista Previa <#o#>');
		$edit->set_rel_title('fpcrc','Vista Posterior <#o#>');
		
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
	
		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;
	
		$edit->propuesta = new inputField('Propuesta','propuesta');
		$edit->propuesta->rule='';
		$edit->propuesta->size =10;
		$edit->propuesta->maxlength =8;
	
		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha|required';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue = date('Y-m-d');
	
		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->rule='required';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =5;
	
		$edit->cliente = new inputField('Nombre','cliente');
		$edit->cliente->rule='';
		$edit->cliente->size =47;
		$edit->cliente->maxlength =45;
	
		$edit->rifci = new inputField('Rifci','rifci');
		$edit->rifci->rule='';
		$edit->rifci->size =15;
		$edit->rifci->maxlength =13;
		
		$edit->accion = new dropdownField('Acci&oacute;n', 'accion');
		$edit->accion->option('','Tipo De Cuota');
		$edit->accion->option('D','Disminuci&oacute;n de cuotas');
		$edit->accion->option('B','Bajar montos');
		$edit->accion->style = 'width:130px';
	
		$edit->importe_amortiza = new inputField('Importe de Amortizaci&oacute;n USD','importe_amortiza');
		$edit->importe_amortiza->rule='numeric';
		$edit->importe_amortiza->css_class='inputnum';
		$edit->importe_amortiza->size =15;
		$edit->importe_amortiza->maxlength =20;
	
		$edit->cuotas_pend = new inputField('Cuotas Pendientes','cuotas_pend');
		$edit->cuotas_pend->rule='integer';
		$edit->cuotas_pend->css_class='inputnum';
		$edit->cuotas_pend->size =6;
		$edit->cuotas_pend->maxlength =4;
	
		$edit->tasa = new inputField('Tasa de Interés','tasa');
		$edit->tasa->rule='integer';
		$edit->tasa->css_class='inputnum';
		$edit->tasa->size =6;
		$edit->tasa->maxlength =4;
	
		$edit->cobranza = new inputField('C. Cobranza','cobranza');
		$edit->cobranza->rule='numeric';
		$edit->cobranza->css_class='inputnum';
		$edit->cobranza->size =10;
		$edit->cobranza->maxlength =20;
	
		$edit->monto_cuotas = new inputField('Monto Cuotas','monto_cuotas');
		$edit->monto_cuotas->rule='numeric';
		$edit->monto_cuotas->css_class='inputnum';
		$edit->monto_cuotas->size =10;
		$edit->monto_cuotas->maxlength =20;
	
		$edit->deuda_pend = new inputField('Deuda Pendiente','deuda_pend');
		$edit->deuda_pend->rule='numeric';
		$edit->deuda_pend->css_class='inputnum';
		$edit->deuda_pend->size =10;
		$edit->deuda_pend->maxlength =20;
	
		$edit->intereses_giros = new inputField('Intereses en Giros','intereses_giros');
		$edit->intereses_giros->rule='numeric';
		$edit->intereses_giros->css_class='inputnum';
		$edit->intereses_giros->size =10;
		$edit->intereses_giros->maxlength =20;
	
		$edit->comi_giros = new inputField('Comisi&oacute;n en Giros','comi_giros');
		$edit->comi_giros->rule='numeric';
		$edit->comi_giros->css_class='inputnum';
		$edit->comi_giros->size =10;
		$edit->comi_giros->maxlength =20;
	
		$edit->saldo_presta = new inputField('Saldo del pr&eacute;stamo','saldo_presta');
		$edit->saldo_presta->rule='numeric';
		$edit->saldo_presta->css_class='inputnum';
		$edit->saldo_presta->size =10;
		$edit->saldo_presta->maxlength =20;
	
		$edit->saldo_capital = new inputField('Saldo Capital despu&eacute;s de la amortizaci&oacute;n','saldo_capital');
		$edit->saldo_capital->rule='numeric';
		$edit->saldo_capital->css_class='inputnum';
		$edit->saldo_capital->size =10;
		$edit->saldo_capital->maxlength =20;
	
		$edit->nro_cuotas_recal = new inputField('Nro. de Cuotas Recalculadas','nro_cuotas_recal');
		$edit->nro_cuotas_recal->rule='numeric';
		$edit->nro_cuotas_recal->css_class='inputnum';
		$edit->nro_cuotas_recal->size =10;
		$edit->nro_cuotas_recal->maxlength =20;
		
		$edit->total_giros_calc = new inputField('Total de Giros Recalculado','total_giros_calc');
		$edit->total_giros_calc->rule='numeric';
		$edit->total_giros_calc->css_class='inputnum';
		$edit->total_giros_calc->size =10;
		$edit->total_giros_calc->maxlength =20;
		
		$edit->tot1 = new inputField('tot1','tot1');
		$edit->tot1->rule = 'numeric';
		$edit->tot1->css_class = 'inputnum';
		$edit->tot1->size = 8;
		$edit->tot1->maxlength = 15;
		$edit->tot1->readonly = true;
		$edit->tot1->style = 'font-weight: bold;';
		
		$edit->tot2 = new inputField('tot2','tot2');
		$edit->tot2->rule = 'numeric';
		$edit->tot2->css_class = 'inputnum';
		$edit->tot2->size = 8;
		$edit->tot2->maxlength = 15;
		$edit->tot2->readonly = true;
		$edit->tot2->style = 'font-weight: bold;';
		
		$edit->tot3 = new inputField('tot3','tot3');
		$edit->tot3->rule = 'numeric';
		$edit->tot3->css_class = 'inputnum';
		$edit->tot3->size = 8;
		$edit->tot3->maxlength = 15;
		$edit->tot3->readonly = true;
		$edit->tot3->style = 'font-weight: bold;';
		
		$edit->tot4 = new inputField('tot4','tot4');
		$edit->tot4->rule = 'numeric';
		$edit->tot4->css_class = 'inputnum';
		$edit->tot4->size = 8;
		$edit->tot4->maxlength = 15;
		$edit->tot4->readonly = true;
		$edit->tot4->style = 'font-weight: bold;';
		
		$edit->tot5 = new inputField('tot5','tot5');
		$edit->tot5->rule = 'numeric';
		$edit->tot5->css_class = 'inputnum';
		$edit->tot5->size = 8;
		$edit->tot5->maxlength = 15;
		$edit->tot5->readonly = true;
		$edit->tot5->style = 'font-weight: bold;';
		
		$edit->tot6 = new inputField('tot6','tot6');
		$edit->tot6->rule = 'numeric';
		$edit->tot6->css_class = 'inputnum';
		$edit->tot6->size = 8;
		$edit->tot6->maxlength = 15;
		$edit->tot6->readonly = true;
		$edit->tot6->style = 'font-weight: bold;';
		
		$edit->tot7 = new inputField('tot7','tot7');
		$edit->tot7->rule = 'numeric';
		$edit->tot7->css_class = 'inputnum';
		$edit->tot7->size = 8;
		$edit->tot7->maxlength = 15;
		$edit->tot7->readonly = true;
		$edit->tot7->style = 'font-weight: bold;';
		
		$edit->tot8 = new inputField('tot8','tot8');
		$edit->tot8->rule = 'numeric';
		$edit->tot8->css_class = 'inputnum';
		$edit->tot8->size = 8;
		$edit->tot8->maxlength = 15;
		$edit->tot8->readonly = true;
		$edit->tot8->style = 'font-weight: bold;';
		
		$edit->tot9 = new inputField('tot9','tot9');
		$edit->tot9->rule = 'numeric';
		$edit->tot9->css_class = 'inputnum';
		$edit->tot9->size = 8;
		$edit->tot9->maxlength = 15;
		$edit->tot9->readonly = true;
		$edit->tot9->style = 'font-weight: bold;';
		
		$edit->tot10 = new inputField('tot10','tot10');
		$edit->tot10->rule = 'numeric';
		$edit->tot10->css_class = 'inputnum';
		$edit->tot10->size = 8;
		$edit->tot10->maxlength = 15;
		$edit->tot10->readonly = true;
		$edit->tot10->style = 'font-weight: bold;';
		
		$edit->tot11 = new inputField('tot11','tot11');
		$edit->tot11->rule = 'numeric';
		$edit->tot11->css_class = 'inputnum';
		$edit->tot11->size = 8;
		$edit->tot11->maxlength = 15;
		$edit->tot11->readonly = true;
		$edit->tot11->style = 'font-weight: bold;';
		
		$edit->tot12 = new inputField('tot12','tot12');
		$edit->tot12->rule = 'numeric';
		$edit->tot12->css_class = 'inputnum';
		$edit->tot12->size = 8;
		$edit->tot12->maxlength = 15;
		$edit->tot12->readonly = true;
		$edit->tot12->style = 'font-weight: bold;';
		
		$edit->tot13 = new inputField('tot13','tot13');
		$edit->tot13->rule = 'numeric';
		$edit->tot13->css_class = 'inputnum';
		$edit->tot13->size = 8;
		$edit->tot13->maxlength = 15;
		$edit->tot13->readonly = true;
		$edit->tot13->style = 'font-weight: bold;';
		
		$edit->ptot1 = new inputField('ptot1','ptot1');
		$edit->ptot1->rule = 'numeric';
		$edit->ptot1->css_class = 'inputnum';
		$edit->ptot1->size = 8;
		$edit->ptot1->maxlength = 15;
		$edit->ptot1->readonly = true;
		$edit->ptot1->style = 'font-weight: bold;';
		
		$edit->ptot2 = new inputField('ptot2','ptot2');
		$edit->ptot2->rule = 'numeric';
		$edit->ptot2->css_class = 'inputnum';
		$edit->ptot2->size = 8;
		$edit->ptot2->maxlength = 15;
		$edit->ptot2->readonly = true;
		$edit->ptot2->style = 'font-weight: bold;';
		
		$edit->ptot3 = new inputField('ptot3','ptot3');
		$edit->ptot3->rule = 'numeric';
		$edit->ptot3->css_class = 'inputnum';
		$edit->ptot3->size = 8;
		$edit->ptot3->maxlength = 15;
		$edit->ptot3->readonly = true;
		$edit->ptot3->style = 'font-weight: bold;';
		
		$edit->ptot4 = new inputField('ptot4','ptot4');
		$edit->ptot4->rule = 'numeric';
		$edit->ptot4->css_class = 'inputnum';
		$edit->ptot4->size = 8;
		$edit->ptot4->maxlength = 15;
		$edit->ptot4->readonly = true;
		$edit->ptot4->style = 'font-weight: bold;';
		
		$edit->ctot1 = new inputField('ctot1','ctot1');
		$edit->ctot1->rule = 'numeric';
		$edit->ctot1->css_class = 'inputnum';
		$edit->ctot1->size = 8;
		$edit->ctot1->maxlength = 15;
		$edit->ctot1->readonly = true;
		$edit->ctot1->style = 'font-weight: bold;';
		
		$edit->ctot2 = new inputField('ctot2','ctot2');
		$edit->ctot2->rule = 'numeric';
		$edit->ctot2->css_class = 'inputnum';
		$edit->ctot2->size = 8;
		$edit->ctot2->maxlength = 15;
		$edit->ctot2->readonly = true;
		$edit->ctot2->style = 'font-weight: bold;';
		
		$edit->ctot3 = new inputField('ctot3','ctot3');
		$edit->ctot3->rule = 'numeric';
		$edit->ctot3->css_class = 'inputnum';
		$edit->ctot3->size = 8;
		$edit->ctot3->maxlength = 15;
		$edit->ctot3->readonly = true;
		$edit->ctot3->style = 'font-weight: bold;';
		
		$edit->ctot4 = new inputField('ctot4','ctot4');
		$edit->ctot4->rule = 'numeric';
		$edit->ctot4->css_class = 'inputnum';
		$edit->ctot4->size = 8;
		$edit->ctot4->maxlength = 15;
		$edit->ctot4->readonly = true;
		$edit->ctot4->style = 'font-weight: bold;';
		
		$edit->ctot5 = new inputField('ctot5','ctot5');
		$edit->ctot5->rule = 'numeric';
		$edit->ctot5->css_class = 'inputnum';
		$edit->ctot5->size = 8;
		$edit->ctot5->maxlength = 15;
		$edit->ctot5->readonly = true;
		$edit->ctot5->style = 'font-weight: bold;';
		
		#***************************************************************
		#Inicio de detalle reestructuracion
		$edit->nrocuota = new inputField('NRO <#o#>', 'nrocuota_<#i#>');
		$edit->nrocuota->css_class = 'inputnum';
		$edit->nrocuota->readonly = true;
		$edit->nrocuota->size = 3;
		$edit->nrocuota->db_name = 'nrocuota';
		$edit->nrocuota->rel_id = 'itfpcr';
		
		$edit->nrogiro = new inputField('NROGIRO <#o#>', 'nrogiro_<#i#>');
		$edit->nrogiro->css_class = 'inputnum';
		$edit->nrogiro->readonly = true;
		$edit->nrogiro->size = 8;
		$edit->nrogiro->db_name	= 'nrogiro';
		$edit->nrogiro->rel_id = 'itfpcr';
		
		$edit->capital_inicial = new inputField('capital_inicial <#o#>', 'capital_inicial_<#i#>');
		$edit->capital_inicial->rule='';
		$edit->capital_inicial->css_class='inputnum';
		$edit->capital_inicial->size =8;
		$edit->capital_inicial->maxlength =15;
		$edit->capital_inicial->db_name = 'capital_inicial';
		$edit->capital_inicial->rel_id = 'itfpcr';
		$edit->capital_inicial->readonly = true;
		
		$edit->cuota = new inputField('cuota <#o#>', 'cuota_<#i#>');
		$edit->cuota->rule='';
		$edit->cuota->css_class='inputnum';
		$edit->cuota->size =8;
		$edit->cuota->maxlength =15;
		$edit->cuota->db_name = 'cuota';
		$edit->cuota->rel_id = 'itfpcr';
		$edit->cuota->readonly = true;
		
		$edit->interes = new inputField('interes <#o#>', 'interes_<#i#>');
		$edit->interes->rule='';
		$edit->interes->css_class='inputnum';
		$edit->interes->size =8;
		$edit->interes->maxlength =15;
		$edit->interes->db_name = 'interes';
		$edit->interes->rel_id = 'itfpcr';
		$edit->interes->readonly = true;
		
		$edit->amortiza = new inputField('amortiza <#o#>', 'amortiza_<#i#>');
		$edit->amortiza->rule='';
		$edit->amortiza->css_class='inputnum';
		$edit->amortiza->size =8;
		$edit->amortiza->maxlength =15;
		$edit->amortiza->db_name = 'amortiza';
		$edit->amortiza->rel_id = 'itfpcr';
		$edit->amortiza->readonly = true;
		
		$edit->capital_final = new inputField('capital_final <#o#>', 'capital_final_<#i#>');
		$edit->capital_final->rule='';
		$edit->capital_final->css_class='inputnum';
		$edit->capital_final->size =8;
		$edit->capital_final->maxlength =15;
		$edit->capital_final->db_name = 'capital_final';
		$edit->capital_final->rel_id = 'itfpcr';
		$edit->capital_final->readonly = true;
		
		$edit->giro_cobro = new inputField('giro_cobro <#o#>', 'giro_cobro_<#i#>');
		$edit->giro_cobro->rule='';
		$edit->giro_cobro->css_class='inputnum';
		$edit->giro_cobro->size =8;
		$edit->giro_cobro->maxlength =15;
		$edit->giro_cobro->db_name = 'giro_cobro';
		$edit->giro_cobro->rel_id = 'itfpcr';
		$edit->giro_cobro->readonly = true;
		
		$edit->abono = new inputField('abono <#o#>', 'abono_<#i#>');
		$edit->abono->rule='';
		$edit->abono->css_class='inputnum';
		$edit->abono->size =8;
		$edit->abono->maxlength =15;
		$edit->abono->db_name = 'abono';
		$edit->abono->rel_id = 'itfpcr';
		$edit->abono->readonly = true;
		
		$edit->a_interes = new inputField('a_interes <#o#>', 'a_interes_<#i#>');
		$edit->a_interes->rule='';
		$edit->a_interes->css_class='inputnum';
		$edit->a_interes->size =8;
		$edit->a_interes->maxlength =15;
		$edit->a_interes->db_name = 'a_interes';
		$edit->a_interes->rel_id = 'itfpcr';
		$edit->a_interes->readonly = true;
		
		$edit->intereses_mora = new inputField('intereses_mora <#o#>', 'intereses_mora_<#i#>');
		$edit->intereses_mora->rule='';
		$edit->intereses_mora->css_class='inputnum';
		$edit->intereses_mora->size =8;
		$edit->intereses_mora->maxlength =15;
		$edit->intereses_mora->db_name = 'intereses_mora';
		$edit->intereses_mora->rel_id = 'itfpcr';
		$edit->intereses_mora->readonly = true;
		
		$edit->a_capital_1 = new inputField('a_capital_1 <#o#>', 'a_capital_1_<#i#>');
		$edit->a_capital_1->rule='';
		$edit->a_capital_1->css_class='inputnum';
		$edit->a_capital_1->size =8;
		$edit->a_capital_1->maxlength =15;
		$edit->a_capital_1->db_name = 'a_capital_1';
		$edit->a_capital_1->rel_id = 'itfpcr';
		$edit->a_capital_1->readonly = true;
		
		$edit->a_capital_2 = new inputField('a_capital_2 <#o#>', 'a_capital_2_<#i#>');
		$edit->a_capital_2->rule='';
		$edit->a_capital_2->css_class='inputnum';
		$edit->a_capital_2->size =8;
		$edit->a_capital_2->maxlength =15;
		$edit->a_capital_2->db_name = 'a_capital_2';
		$edit->a_capital_2->rel_id = 'itfpcr';
		$edit->a_capital_2->readonly = true;
		
		$edit->nc_contra_gi_ab = new inputField('nc_contra_gi_ab <#o#>', 'nc_contra_gi_ab_<#i#>');
		$edit->nc_contra_gi_ab->rule='';
		$edit->nc_contra_gi_ab->css_class='inputnum';
		$edit->nc_contra_gi_ab->size =8;
		$edit->nc_contra_gi_ab->maxlength =15;
		$edit->nc_contra_gi_ab->db_name = 'nc_contra_gi_ab';
		$edit->nc_contra_gi_ab->rel_id = 'itfpcr';
		$edit->nc_contra_gi_ab->readonly = true;
		
		$edit->dcto_pronto_pago = new inputField('dcto_pronto_pago <#o#>', 'dcto_pronto_pago_<#i#>');
		$edit->dcto_pronto_pago->rule='';
		$edit->dcto_pronto_pago->css_class='inputnum';
		$edit->dcto_pronto_pago->size =8;
		$edit->dcto_pronto_pago->maxlength =15;
		$edit->dcto_pronto_pago->db_name = 'dcto_pronto_pago';
		$edit->dcto_pronto_pago->rel_id = 'itfpcr';
		$edit->dcto_pronto_pago->readonly = true;
		#Fin de detalle
		#***************************************************************
		
		#***************************************************************
		#Inicio de detalle cxc previa
		$edit->pnro = new inputField('NRO <#o#>', 'pnro_<#i#>');
		$edit->pnro->css_class = 'inputnum';
		$edit->pnro->readonly = true;
		$edit->pnro->size = 3;
		$edit->pnro->db_name = 'nro';
		$edit->pnro->rel_id = 'fpcrp';
		
		$edit->pnumero = new inputField('NUMERO <#o#>', 'pnumero_<#i#>');
		$edit->pnumero->css_class = 'inputnum';
		$edit->pnumero->readonly = true;
		$edit->pnumero->size = 10;
		$edit->pnumero->db_name	= 'numero';
		$edit->pnumero->rel_id = 'fpcrp';
		
		$edit->pdocumento = new inputField('DOCUMENTO <#o#>', 'pdocumento_<#i#>');
		$edit->pdocumento->css_class = 'inputnum';
		$edit->pdocumento->readonly = true;
		$edit->pdocumento->size = 10;
		$edit->pdocumento->db_name = 'documento';
		$edit->pdocumento->rel_id = 'fpcrp';
		
		$edit->pfecha = new inputField('FECHA <#o#>', 'pfecha_<#i#>');
		$edit->pfecha->css_class = '';
		$edit->pfecha->readonly = true;
		$edit->pfecha->size = 10;
		$edit->pfecha->db_name = 'fecha';
		$edit->pfecha->rel_id = 'fpcrp';
		
		$edit->pvence = new inputField('VENCE <#o#>', 'pvence_<#i#>');
		$edit->pvence->css_class = '';
		$edit->pvence->readonly = true;
		$edit->pvence->size = 10;
		$edit->pvence->db_name = 'vence';
		$edit->pvence->rel_id = 'fpcrp';
		
		$edit->pmonto = new inputField('MONTO <#o#>', 'pmonto_<#i#>');
		$edit->pmonto->css_class = 'inputnum';
		$edit->pmonto->readonly = true;
		$edit->pmonto->size = 10;
		$edit->pmonto->db_name = 'monto';
		$edit->pmonto->rel_id = 'fpcrp';
		
		$edit->pabonos = new inputField('ABONOS <#o#>', 'pabonos_<#i#>');
		$edit->pabonos->css_class = 'inputnum';
		$edit->pabonos->readonly = true;
		$edit->pabonos->size = 10;
		$edit->pabonos->db_name = 'abonos';
		$edit->pabonos->rel_id = 'fpcrp';
		
		$edit->pppago = new inputField('PPAGO <#o#>', 'pppago_<#i#>');
		$edit->pppago->css_class = 'inputnum';
		$edit->pppago->readonly = true;
		$edit->pppago->size = 10;
		$edit->pppago->db_name = 'ppago';
		$edit->pppago->rel_id = 'fpcrp';
		
		$edit->pmora = new inputField('MORA <#o#>', 'pmora_<#i#>');
		$edit->pmora->css_class = 'inputnum';
		$edit->pmora->readonly = true;
		$edit->pmora->size = 10;
		$edit->pmora->db_name = 'mora';
		$edit->pmora->rel_id = 'fpcrp';
		#Fin de detalle
		#***************************************************************
		
		#***************************************************************
		#Inicio de detalle cxc posterior
		$edit->cnro = new inputField('NRO <#o#>', 'cnro_<#i#>');
		$edit->cnro->css_class = 'inputnum';
		$edit->cnro->readonly = true;
		$edit->cnro->size = 3;
		$edit->cnro->db_name = 'nro';
		$edit->cnro->rel_id = 'fpcrc';
		
		$edit->cnumero = new inputField('NUMERO <#o#>', 'cnumero_<#i#>');
		$edit->cnumero->css_class = 'inputnum';
		$edit->cnumero->readonly = true;
		$edit->cnumero->size = 10;
		$edit->cnumero->db_name	= 'numero';
		$edit->cnumero->rel_id = 'fpcrc';
		
		$edit->cdocumento = new inputField('DOCUMENTO <#o#>', 'cdocumento_<#i#>');
		$edit->cdocumento->css_class = 'inputnum';
		$edit->cdocumento->readonly = true;
		$edit->cdocumento->size = 10;
		$edit->cdocumento->db_name = 'documento';
		$edit->cdocumento->rel_id = 'fpcrc';
		
		$edit->cvence = new inputField('VENCE <#o#>', 'cvence_<#i#>');
		$edit->cvence->css_class = '';
		$edit->cvence->readonly = true;
		$edit->cvence->size = 10;
		$edit->cvence->db_name = 'vence';
		$edit->cvence->rel_id = 'fpcrc';
		
		$edit->csaldo = new inputField('SALDO <#o#>', 'csaldo_<#i#>');
		$edit->csaldo->css_class = 'inputnum';
		$edit->csaldo->readonly = true;
		$edit->csaldo->size = 10;
		$edit->csaldo->db_name = 'saldo';
		$edit->csaldo->rel_id = 'fpcrc';
		
		$edit->cabonar = new inputField('ABONAR <#o#>', 'cabonar_<#i#>');
		$edit->cabonar->css_class = 'inputnum';
		$edit->cabonar->readonly = true;
		$edit->cabonar->size = 10;
		$edit->cabonar->db_name = 'abonar';
		$edit->cabonar->rel_id = 'fpcrc';
		
		$edit->cadmon = new inputField('ADMON <#o#>', 'cadmon_<#i#>');
		$edit->cadmon->css_class = 'inputnum';
		$edit->cadmon->readonly = true;
		$edit->cadmon->size = 10;
		$edit->cadmon->db_name = 'admon';
		$edit->cadmon->rel_id = 'fpcrc';
		
		$edit->cdcto = new inputField('DCTO <#o#>', 'cdcto_<#i#>');
		$edit->cdcto->css_class = 'inputnum';
		$edit->cdcto->readonly = true;
		$edit->cdcto->size = 10;
		$edit->cdcto->db_name = 'dcto';
		$edit->cdcto->rel_id = 'fpcrc';
		
		$edit->cneto = new inputField('NETO <#o#>', 'cneto_<#i#>');
		$edit->cneto->css_class = 'inputnum';
		$edit->cneto->readonly = true;
		$edit->cneto->size = 10;
		$edit->cneto->db_name = 'neto';
		$edit->cneto->rel_id = 'fpcrc';
		#Fin de detalle
		#***************************************************************
		
		$edit->build();
	
		if($edit->on_success()){
			$rt = array(
				'status'  => 'A',
				'mensaje' => 'Registro guardado',
				'pk'      => $edit->_dataobject->pk
			);
			echo json_encode($rt);
		} else {
			$conten['form'] =& $edit;
			$data['content'] = $this->load->view('view_fpcr', $conten, false);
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
		return false;
	}

	function _post_insert($do){
		$id = $do->get('id');

		$numero = $this->datasis->fprox_numero('nfpcr');
		$this->db->set('numero', $numero);
		$this->db->where('id', $id);
		$this->db->update('fpcr');
		
		$this->db->set('numero', $numero);
		$this->db->where('numero', '');
		$this->db->update('itfpcr');
		
		$this->db->set('numero', $numero);
		$this->db->where('numero', '');
		$this->db->update('fpcrp');
		
		$this->db->set('numero', $numero);
		$this->db->where('numero', '');
		$this->db->update('fpcrc');
		
		$primary =implode(',',$do->pk);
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
	
	//******************************************************************
	// Devuelve datos de smov
	//
	function damesmov(){
		$data	= array();
		$numero	= $this->input->post('numero');
		
		$sel = array('c.numero','c.fecha','c.vence','c.monto','c.abonos','c.ppago','c.mora');
		$this->db->select($sel);
		$this->db->from('fpcm a');
		$this->db->join('sfac b','a.factura = b.numero');
		$this->db->join('smov c','b.transac = c.transac');
		$this->db->where('a.numero',$numero);
		$this->db->where('c.tipo_doc','GI');
		$this->db->where('(c.monto - c.abonos) >', 0, FALSE);
		$query	= $this->db->get();
		
		if($query->num_rows() > 0){
			$data = $query->result_array();
		}
		
		echo json_encode($data);
	}
	
	//******************************************************************
	// Actualiza en smov desde la tabla fpcrc
	//
	function actualizar(){
		#Parametros 
		$id			= intval($this->input->post('idfpcr'));
		$sFPA		= $this->input->post('formasp');
		$data		= array();
		$data['msj']= 'A';
		$creadocs	= $this->_creadocs($id,$sFPA); #Crea los documentos necesarios
		
		#Revisa si hubo error en la creacion de documentos
		if($creadocs != 'A'){
			$data['msj'] = $creadocs; 
		}else{
			#Actualiza el estatus
			$this->db->set('estatus', 'A');
			$this->db->where('id', $id);
			$this->db->update('fpcr');
			
			$data['msj'] = $creadocs; 
		}
		
		#Devuelve json
		echo json_encode($data);
	}
	
	//******************************************************************
	// Formas de pago
	//
	function ccli($id_fpcr,$cod_cli,$importe){
		$id_fpcr 	= intval($id_fpcr);
		$cod_cli 	= trim($cod_cli);
		$cliente 	= trim($cliente = $this->input->post('cliente'));
		$importe 	= floatval($importe);
		?>
		<script language='javascript' type='text/javascript'>
			var ind = 1;
			
			function add_sfpa(){
				console.log('add_sfpa');
				
				$.ajax({
					type: "POST",
					dataType: 'json',
					url:  '<?php echo site_url('/ventas/fpcr/damefp'); ?>',
					data: {},
					success: function(data){
						if (data && data.formas) {
							const importeTotal = <?php echo $importe; ?>;
							var resta = restante(importeTotal);
							
							// 1. Empezamos a armar la fila
							var nuevaFila = '<tr id="fila_' + ind + '">';
							
							// Celda del SELECT
							nuevaFila += '<td align="center" class="littletablerow" style="background: #F1EDE4; height:5%; text-align:center;border: 1px outset #000000;">';
							nuevaFila += '<select style="border-color:transparent; font-size:8pt;" class="littletablerow" onchange="cambiatipo(' + ind + ');" name="fptipo_' + ind + '" id="fptipo_' + ind + '">';
							nuevaFila += '<option value="">Seleccione...</option>'; // Opción por defecto opcional
							
							// 2. Iteramos DIRECTAMENTE sobre lo que viene del servidor (data.formas)
							$.each(data.formas, function(i, val){
								nuevaFila += '<option value="' + val.tipo + '">' + val.nombre + '</option>';
							});
							
							nuevaFila += '</select></td>';
							
							// Banco
							nuevaFila += '<td align="center" class="littletablerow" style="background: #F1EDE4; height:5%; text-align:center;border: 1px outset #000000;">';
							nuevaFila += '<select style="width: 100%;border-color:transparent; font-size:8pt;" class="littletablerow" onchange="selectbanc(' + ind + ');" name="fpbanco_' + ind + '" id="fpbanco_' + ind + '">';
							nuevaFila += '<option value="">Seleccione un banco...</option>';
							nuevaFila += '</select>';
							nuevaFila += '</td>';
							
							// Celdas de inputs restantes
							nuevaFila += '<td><input type="text" id="fpnumero_' + ind + '" style="width: 100%; box-sizing: border-box;"></td>';
							nuevaFila += '<td><input type="text" id="fpmonto_' + ind + '" value="' + resta + '" oninput="this.value = this.value.replace(/[^0-9.]/g, \'\').replace(/(\\..*?)\\..*/g, \'$1\'); restante(<?php echo $importe; ?>);" style="width: 100%; box-sizing: border-box; text-align: right;"></td>';
							nuevaFila += '<td align="center"><button type="button" class="btn-eliminar" title="Eliminar fila" style="color: red; cursor: pointer; font-weight: bold;">Eliminar</button></td>';
							nuevaFila += '</tr>';
							
							// 3. Insertamos la fila en la tabla cuando ya está completamente construida
							$('#tablefp').append(nuevaFila);
							
							// 4. Incrementamos el índice global
							ind++;
							restante(<?php echo $importe; ?>);
						} else {
							console.warn("No se encontraron formas de pago en la respuesta.");
						}
					},
					error: function(xhr, status, error) {
						console.error("Error en la petición AJAX:", error);
						console.log("Respuesta del servidor:", xhr.responseText);
					}
				});
			}

			$(document).on('click', '.btn-eliminar', function() {
				$(this).closest('tr').remove();
				restante(<?php echo $importe; ?>);
			});
			
			function cambiatipo(ind){
				var id = ind.toString();
				var tipo = $("#fptipo_"+id).val();
				console.log('cambiatipo: '+tipo);
				
				if(tipo=='DE' || tipo=='NC'){
					$.ajax({
						type: "POST",
						dataType: 'json',
						url:  '<?php echo site_url('/ventas/fpcr/damebanc'); ?>',
						data: {},
						success: function(data){
							if (data && data.bancos) {
								$("#fpbanco_"+id).empty();
								$("#fpbanco_"+id).append('<option value="">Seleccione un banco...</option>');
								
								$.each(data.bancos, function(index, value){
									var optionText = value.banco;
									var optionValue= value.codbanc;
									
									$('#fpbanco_'+id).append($('<option>').val(optionValue).text(optionText));
								});
							} else {
								console.warn("No se encontraron bancos en la respuesta.");
							}
						},
						error: function(xhr, status, error) {
							console.error("Error en la petición AJAX:", error);
							console.log("Respuesta del servidor:", xhr.responseText);
						}
					});
				}else{
					$("#fpbanco_"+id).empty();
					$("#fpbanco_"+id).append('<option value="">Seleccione un banco...</option>');
				}
			}
			
			function restante(importe){
				var importe     = Number(importe);
				var arr         = $('input[id^="fpmonto_"]');
				var totalSuma   = 0;
				var monto       = 0;
				var diff        = 0;
				
				jQuery.each(arr, function() {
					var idActual = this.id; 
					var pos = idActual.lastIndexOf('_');
					
					if(pos > 0){
						monto = Number($(this).val()) || 0;
						totalSuma += monto;
					}
				});
				
				diff = Number(roundNumber(importe - totalSuma, 2));
				
				// Esto se queda aquí porque ahora se ejecuta en tiempo real "oninput"
				if (typeof nformat === 'function') {
					$('#resdiff').text(nformat(diff, 2));
				} else {
					$('#resdiff').text(diff.toFixed(2));
				}
				
				return diff;
			}
			
			function selectbanc(ind){
				var id = ind.toString();
				var banco = $("#fpbanco_" + id).val();

				if(!banco) return;
			
				console.log('Consultando próximo número para el banco: ' + banco);
			
				$.ajax({
					type: "POST",
					dataType: 'json',
					url: '<?php echo site_url('/ventas/fpcr/dameproxin'); ?>',
					data: { codbanc: banco },
					success: function(data){
						if (data && data.proxn !== undefined) {
							var proxn = data.proxn;
							console.log('selectbanc -> Banco: ' + banco + ' | Proxn: ' + proxn);
							$("#fpnumero_" + id).val(proxn);
							
						} else {
							console.warn("No se pudo obtener el próximo número.");
						}
					},
					error: function(xhr, status, error) {
						console.error("Error al traer el próximo número:", error);
					}
				});
			}
			
			function procesar() {
				console.log('procesar');
				var arr 		= $('input[id^="fpmonto_"]');
				const importe 	= <?php echo $importe; ?>;
				var i			= 0;
				var tipo 		= '';
				var banco		= '';
				var j			= 0;
				var numero		= 0;
				var k			= 0;
				var l			= 0;
				var m			= 0;
				var suma		= 0;
				const valores	= [];
				
				// Validaciones
				$('#maviso').empty();
				valores.length = 0;
				jQuery.each(arr, function() {
					var idActual = this.id; 
					var pos = idActual.lastIndexOf('_');
					
					if(pos > 0){
						i++;
						
						var ind = idActual.substring(pos + 1);
						
						tipo = $("#fptipo_"+ind).val();
						console.log('procesar: ' + 'tipo: ' + tipo);
						if(tipo=='DE' || tipo=='NC'){
							banco	= $("#fpbanco_"+ind).val();
							numero	= $("#fpnumero_"+ind).val();
							console.log('procesar: ' + 'banco: ' + banco);
							if(banco === ''){
								j++;
							}
							
							if(numero === ''){
								k++;
							}
						}
						
						if(tipo === ''){
							l++;
						}
						
						monto = Number($("#fpmonto_"+ind).val());
						if(monto == 0 || monto === ''){
							m++;
						}
						
						suma = roundNumber(monto+suma,2);
						
						valores.push({
							tipo: tipo,
							banco: banco,
							numero: numero,
							monto: monto
						});
					}
				});
				
				if(i == 0){
					var aviso = $('<div style="' +
						'background-color: #fff3cd; ' +
						'color: #856404; ' +
						'border: 1px solid #ffeeba; ' +
						'padding: 12px 20px; ' +
						'border-radius: 6px; ' +
						'font-weight: bold; ' +
						'text-align: center; ' +
						'margin-top: 15px; ' + // Separación sutil del botón
						'font-size: 11pt; ' +
						'box-shadow: 0 2px 4px rgba(0,0,0,0.05); ' +
						'width: 100%; ' + // Fuerza el estiramiento horizontal
						'box-sizing: border-box;' +
						'">⚠️ Por favor, agregue al menos una forma de pago para continuar.</div>');
				
					$('#maviso').append(aviso);
					return false;
				}
				
				if(j > 0){
					var aviso = $('<div style="' +
						'background-color: #fff3cd; ' +
						'color: #856404; ' +
						'border: 1px solid #ffeeba; ' +
						'padding: 12px 20px; ' +
						'border-radius: 6px; ' +
						'font-weight: bold; ' +
						'text-align: center; ' +
						'margin-top: 15px; ' + // Separación sutil del botón
						'font-size: 11pt; ' +
						'box-shadow: 0 2px 4px rgba(0,0,0,0.05); ' +
						'width: 100%; ' + // Fuerza el estiramiento horizontal
						'box-sizing: border-box;' +
						'">⚠️ Por favor, seleccione un banco para continuar.</div>');
				
					$('#maviso').append(aviso);
					return false;
				}
				
				if(k > 0){
					var aviso = $('<div style="' +
						'background-color: #fff3cd; ' +
						'color: #856404; ' +
						'border: 1px solid #ffeeba; ' +
						'padding: 12px 20px; ' +
						'border-radius: 6px; ' +
						'font-weight: bold; ' +
						'text-align: center; ' +
						'margin-top: 15px; ' + // Separación sutil del botón
						'font-size: 11pt; ' +
						'box-shadow: 0 2px 4px rgba(0,0,0,0.05); ' +
						'width: 100%; ' + // Fuerza el estiramiento horizontal
						'box-sizing: border-box;' +
						'">⚠️ Por favor, introduzca un n&uacute;mero para continuar.</div>');
				
					$('#maviso').append(aviso);
					return false;
				}
				
				if(l > 0){
					var aviso = $('<div style="' +
						'background-color: #fff3cd; ' +
						'color: #856404; ' +
						'border: 1px solid #ffeeba; ' +
						'padding: 12px 20px; ' +
						'border-radius: 6px; ' +
						'font-weight: bold; ' +
						'text-align: center; ' +
						'margin-top: 15px; ' + // Separación sutil del botón
						'font-size: 11pt; ' +
						'box-shadow: 0 2px 4px rgba(0,0,0,0.05); ' +
						'width: 100%; ' + // Fuerza el estiramiento horizontal
						'box-sizing: border-box;' +
						'">⚠️ Por favor, seleccione el tipo para continuar.</div>');
				
					$('#maviso').append(aviso);
					return false;
				}
				
				if(m > 0){
					var aviso = $('<div style="' +
						'background-color: #fff3cd; ' +
						'color: #856404; ' +
						'border: 1px solid #ffeeba; ' +
						'padding: 12px 20px; ' +
						'border-radius: 6px; ' +
						'font-weight: bold; ' +
						'text-align: center; ' +
						'margin-top: 15px; ' + // Separación sutil del botón
						'font-size: 11pt; ' +
						'box-shadow: 0 2px 4px rgba(0,0,0,0.05); ' +
						'width: 100%; ' + // Fuerza el estiramiento horizontal
						'box-sizing: border-box;' +
						'">⚠️ No puede haber campos en cero.</div>');
				
					$('#maviso').append(aviso);
					return false;
				}
				
				if(suma != importe){
					var aviso = $('<div style="' +
						'background-color: #fff3cd; ' +
						'color: #856404; ' +
						'border: 1px solid #ffeeba; ' +
						'padding: 12px 20px; ' +
						'border-radius: 6px; ' +
						'font-weight: bold; ' +
						'text-align: center; ' +
						'margin-top: 15px; ' + // Separación sutil del botón
						'font-size: 11pt; ' +
						'box-shadow: 0 2px 4px rgba(0,0,0,0.05); ' +
						'width: 100%; ' + // Fuerza el estiramiento horizontal
						'box-sizing: border-box;' +
						'">⚠️ El monto no coincide con el importe.</div>');
				
					$('#maviso').append(aviso);
					return false;
				}
				
				if(valores.length == 0){
					var aviso = $('<div style="' +
						'background-color: #fff3cd; ' +
						'color: #856404; ' +
						'border: 1px solid #ffeeba; ' +
						'padding: 12px 20px; ' +
						'border-radius: 6px; ' +
						'font-weight: bold; ' +
						'text-align: center; ' +
						'margin-top: 15px; ' + // Separación sutil del botón
						'font-size: 11pt; ' +
						'box-shadow: 0 2px 4px rgba(0,0,0,0.05); ' +
						'width: 100%; ' + // Fuerza el estiramiento horizontal
						'box-sizing: border-box;' +
						'">⚠️ Ocurri&oacute; un error interno, contacte a soporte.</div>');
				
					$('#maviso').append(aviso);
					return false;
				}
				// Fin de validaciones
				
				const idfpcr = <?php echo $id_fpcr; ?>;
				$.ajax({
					type: "POST",
					dataType: 'json',
					url: '<?php echo site_url('/ventas/fpcr/actualizar'); ?>',
					data: { formasp: valores, idfpcr: idfpcr },
					success: function(data){
						if(data.msj == 'A'){
							alert('Guardado con éxito');
							location.reload();
						}else{
							alert(data.msj);
						}
					},
					error: function(xhr, status, error) {
						console.error("Error al crear documentos:", error);
					}
				});
			}
		</script>
		
		<html>
			<fieldset style='border: 1px outset #FEB404; background: #FFFCE8;'>
				<table width='100%' cellspacing='3' cellpadding='3'>
					<tr>
						<td colspan = '6' style='border: 0px outset #FEB404; font-weight: bold; font-size: 14pt; text-align: center; background: #F1EDD5;' class="littletablerowth">Detalles de la Reestructuraci&oacute;n</td>
					</tr>
					<tr>
						<td class="littletablerowth">Cliente:</td>
						<td class="littletablerow"><?php echo $cod_cli; ?></td>
						<td class="littletablerowth">Nombre:</td>
						<td class="littletablerow"><?php echo $cliente; ?></td>
						<td class="littletablerowth">Importe:</td>
						<td class="littletablerow"><?php echo nformat($importe,2); ?></td>
					</tr>
				</table>
			</fieldset>
			<br>
			<fieldset style='border: 1px outset #FEB404; background: #FFFCE8;'>
				<div style="max-height: 200px; overflow-y: auto; overflow-x: hidden;">
					<table width='100%' cellspacing='3' cellpadding='3' id='tablefp'>
						<tr style="position: sticky; top: 0; background: #FFFCE8; z-index: 10;">
							<td colspan='5' style='border: 0px outset #FEB404; font-weight: bold; font-size: 14pt; text-align: center; background: #F1EDD5;' class="littletablerowth">Formas de Pago</td>
						</tr>
						<tr style="position: sticky; top: 30px; background: #FFFCE8; z-index: 10;">
							<td class="littletablerowth" style='font-size:8pt; width:12%; border: 0px outset #000000;background: #F1EDD5;' align='center'>TIPO</td>
							<td class="littletablerowth" style='font-size:8pt; width:42%; border: 0px outset #000000;background: #F1EDD5;' align='center'>BANCO</td>
							<td class="littletablerowth" style='font-size:8pt; width:22%; border: 0px outset #000000;background: #F1EDD5;' align='center'>N&Uacute;MERO</td>
							<td class="littletablerowth" style='font-size:8pt; width:15%; border: 0px outset #000000;background: #F1EDD5;' align='center'>MONTO</td>
							<td style="font-size:8pt; width:9%; border: 0px outset #000000;background: #F1EDD5;" align="center">
								<button type="button" title="Agregar otra forma de pago" onclick="add_sfpa()" style="cursor: pointer; font-weight: bold; color: green;">Agregar</button>
							</td>
						</tr>
					</table>
				</div>
			</fieldset>
			<br>
			<fieldset style='border: 1px outset #FEB404; background: #FFFCE8;'>
				<table width='100%' cellspacing='3' cellpadding='3'>
					<tr>
						<td style = 'width:20%;'></td>
						<td style = 'width:20%;'></td>
						<td style = 'width:20%;'></td>
						<td style = 'width:20%;text-align: right;font-size:12pt;' class="littletablerowth">Restante:</td>
						<td style = 'width:20%;text-align: center;font-size:12pt;' class="littletablerowth" id = 'resdiff'><?php echo nformat($importe,2); ?></td>
					</tr>
					<tr><td colspan="5" align="right" style="padding-top: 15px;">
						<button type="button" 
								class="btn-procesar-pago"
								style="
									background-color: #28a745; 
									color: white; 
									font-size: 13pt; 
									font-weight: bold; 
									padding: 12px 30px; 
									border: none; 
									border-radius: 6px; 
									cursor: pointer; 
									box-shadow: 0 4px 6px rgba(0,0,0,0.1);
									transition: all 0.2s ease;
									width: auto;
									min-width: 200px;
								"
								onmouseover="this.style.backgroundColor='#218838'; this.style.transform='translateY(-1px)';"
								onmouseout="this.style.backgroundColor='#28a745'; this.style.transform='translateY(0)';"
								onmousedown="this.style.transform='translateY(1px)';"
						onclick="procesar()">
							💰 Procesar Pago
						</button>
					</td></tr>
					<tr><td style = 'width:100%;' colspan = '5' id = 'maviso'></td></tr>
				</table>
			</fieldset>
		</html>
		<?php
	}
	
	//******************************************************************
	// Devuelve proximo numero del banco
	//
	function dameproxin() {
		$banco = $this->input->post('codbanc');
		$proxn = $this->datasis->banproxin($banco);
		echo json_encode(array('proxn' => $proxn));
	}
	
	//******************************************************************
	// Devuelve formas de pago
	//
	function damefp(){
		$data 	= array();
		$mSQL 	= "SELECT tipo,nombre FROM tarjeta WHERE activo='S'";
		$sql	= $this->db->query($mSQL);
		$data['formas'] = $sql->result_array();
		echo json_encode($data);
	}
	
	//******************************************************************
	// Devuelve bancos
	//
	function damebanc(){
		$data 	= array();
		$mSQL 	= "SELECT codbanc,banco FROM banc WHERE activo='S'";
		$sql	= $this->db->query($mSQL);
		$data['bancos'] = $sql->result_array();
		echo json_encode($data);
	}
	
	//******************************************************************
	// Crea los documentos necesarios
	//
	function _creadocs($id,$sFPA){
		#Parametros 
		$id	= intval($id);
		$msj= 'A';
		
		#Query para itccli
		/*
		$sel = array('a.cod_cli','b.documento','c.fecha','b.abonar','b.dcto','b.saldo','b.neto');
		$this->db->select($sel);
		$this->db->from('fpcr a');
		$this->db->join('fpcrc b','a.numero = b.numero');
		$this->db->join('fpcm c','a.propuesta = c.numero');
		$this->db->where('a.id', $id);
		$this->db->where('b.neto >', 0); # Para caso D
		$this->db->order_by('b.nro','ASC');
		$query = $this->db->get();*/ //Original
		
		#Adaptada para que funcione tipo B y D
		$subquery = "(SELECT d.dcto_pronto_pago FROM itfpcr d WHERE d.numero = a.numero LIMIT 1) AS dcto_pronto_pago";
		$sel = array(
			'a.numero AS nnumero',
			'a.accion',
			'a.cod_cli',
			'b.documento',
			'c.fecha',
			'b.abonar',
			'b.dcto',
			'b.saldo',
			'b.neto',
			$subquery
		);
		
		$this->db->select($sel, FALSE);
		$this->db->from('fpcr a');
		$this->db->join('fpcrc b', 'a.numero = b.numero');
		$this->db->join('fpcm c', 'a.propuesta = c.numero');
		$this->db->where('a.id', $id);
		//$this->db->where('b.neto >', 0);
		$this->db->where('b.abonar >', 0);
		$this->db->order_by('b.nro', 'ASC');
		
		$query = $this->db->get(); 
		
		if($query->num_rows() > 0){
			$result = $query->result_array(); #Almacena los resultados en un array
			$this->consolelog($result); #Muestra en console.log
			$abnum	= $this->datasis->fprox_numero('nabcli'); #Crea nro de abono
			$transac= $this->datasis->fprox_numero('ntransa');#Crea nro de transac
			$ncnum 	= $this->datasis->fprox_numero('nccli'); #Crea nro de NC
			$usuario= $this->session->userdata('usuario'); #Usuario del sistema
			$tasa	= $this->datasis->tasadolar(); #Tasa del dia
			
			foreach ($result as $row) {
				if (floatval($row['dcto_pronto_pago']) > 0) {
					$ncnum2 = $this->datasis->fprox_numero('nccli'); #Crea nro de NC2
					break;
				}
			}
			
			#Llana itccli AB
			foreach ($result as $row){
				$dATA = [
					'numccli'	=> $abnum,
					'tipoccli'	=> 'AB',
					'cod_cli'	=> trim($row['cod_cli']),
					'tipo_doc'	=> 'GI',
					'numero'	=> trim($row['documento']),
					'fecha'		=> trim($row['fecha']),
					'monto'		=> floatval($row['saldo']),
					'abono'		=> floatval($row['neto']),
					'ppago'		=> floatval($row['dcto_pronto_pago']),
					'reten'		=> 0,
					'cambio'	=> 0,
					'mora'		=> floatval($row['dcto']),
					'transac'	=> $transac,
					'estampa'	=> date('Y-m-d'),
					'hora'		=> date('H:i:s'),
					'usuario'	=> $usuario,
					'reteiva'	=> 0,
					'abonod'	=> floatval($row['neto']*$tasa)
				];
				
				$sql = $this->db->insert('itccli', $dATA);
				if(!$sql)$msj = 'Ocurrió un error interno, contacte a soporte.';
			}
			
			#Llana itccli NC
			foreach ($result as $row){
				$dATA = [
					'numccli'	=> $ncnum,
					'tipoccli'	=> 'NC',
					'cod_cli'	=> trim($row['cod_cli']),
					'tipo_doc'	=> 'GI',
					'numero'	=> trim($row['documento']),
					'fecha'		=> trim($row['fecha']),
					'monto'		=> floatval($row['saldo']),
					'abono'		=> floatval($row['dcto']),
					'ppago'		=> 0,
					'reten'		=> 0,
					'cambio'	=> 0,
					'mora'		=> 0,
					'transac'	=> $transac,
					'estampa'	=> date('Y-m-d'),
					'hora'		=> date('H:i:s'),
					'usuario'	=> $usuario,
					'reteiva'	=> 0,
					'abonod'	=> floatval($row['neto']*$tasa)
				];
				
				$sql = $this->db->insert('itccli', $dATA);
				if(!$sql)$msj = 'Ocurrió un error interno, contacte a soporte.';
			}
			
			#Llana itccli NC por pronto pago
			foreach ($result as $row){
				if (floatval($row['dcto_pronto_pago']) > 0) {
					$dATA = [
						'numccli'	=> $ncnum2,
						'tipoccli'	=> 'NC',
						'cod_cli'	=> trim($row['cod_cli']),
						'tipo_doc'	=> 'GI',
						'numero'	=> trim($row['documento']),
						'fecha'		=> trim($row['fecha']),
						'monto'		=> floatval($row['saldo']),
						'abono'		=> floatval($row['dcto_pronto_pago']),
						/*
						'ppago'		=> 0,
						'reten'		=> 0,
						'cambio'	=> floatval($row['dcto_pronto_pago']),
						*/
						'ppago'		=> floatval($row['dcto_pronto_pago']),
						'reten'		=> 0,
						'cambio'	=> 0,
						'mora'		=> 0,
						'transac'	=> $transac,
						'estampa'	=> date('Y-m-d'),
						'hora'		=> date('H:i:s'),
						'usuario'	=> $usuario,
						'reteiva'	=> 0,
						'abonod'	=> floatval($row['neto']*$tasa)
					];
					
					$sql = $this->db->insert('itccli', $dATA);
					if(!$sql)$msj = 'Ocurrió un error interno, contacte a soporte.';
				}
			}
		}else{
			$msj = 'Ocurrió un error interno, contacte a soporte.';
		}
		
		#Query para bmov, sfpa y smov
		$subquery = "(SELECT SUM(dcto) FROM fpcrc WHERE fpcrc.numero = a.numero) AS total_dcto";
		$subquery2 = "(SELECT SUM(dcto_pronto_pago) FROM itfpcr WHERE itfpcr.numero = a.numero) AS total_dcto_pronto_pago";
		$sel = array(
			'a.numero',
			'a.importe_amortiza',
			'a.cod_cli',
			'a.cliente',
			'b.dire11',
			$subquery,
			$subquery2
		);
		
		$this->db->select($sel, FALSE);
		$this->db->from('fpcr a');
		$this->db->join('scli b', 'a.cod_cli = b.cliente');
		$this->db->where('a.id', $id);
		$this->db->limit(1);
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			$row = $query->row_array();
			$nroch = str_pad($this->datasis->banprox('ZD'), 12,'0', STR_PAD_LEFT);
			$codcli= trim($row['cod_cli']);
			$client= trim($row['cliente']);
			
			/*
			$dATA = [
				'codbanc'	=> 'ZD',
				'moneda'	=> 'USD',
				'numcuent'	=> 'DFTPAGOS@GMAIL.COM',
				'banco'		=> 'ZELLE DFT',
				'saldo'		=> $saldoactual + floatval($row['importe_amortiza']),
				'tipo_op'	=> 'NC',
				'numero'	=> $nroch,
				'fecha'		=> date('Y-m-d'),
				'clipro'	=> 'C',
				'codcp'		=> trim($row['cod_cli']),
				'nombre'	=> trim($row['cliente']),
				'monto'		=> floatval($row['importe_amortiza']),
				'concepto'	=> 'INGRESO POR COBRANZA',
				'concilia'	=> '0000-00-00',
				'liable'	=> 'S',
				'transac'	=> $transac,
				'estampa'	=> date('Y-m-d'),
				'hora'		=> date('H:i:s'),
				'usuario'	=> $usuario,
				'anulado'	=> 'N',
				'montod'	=> floatval($row['importe_amortiza']*$tasa)
			];
			
			$sql = $this->db->insert('bmov', $dATA);
			if(!$sql)$msj = 'Ocurrió un error interno, contacte a soporte.';
			
			
			$dATA = [
				'tipo_doc'	=> 'AB',
				'numero'	=> $abnum,
				'tipo'		=> 'NC',
				'monto'		=> floatval($row['importe_amortiza']),
				'num_ref'	=> $nroch,
				'fecha'		=> date('Y-m-d'),
				'banco'		=> 'ZD',
				'f_factura'	=> date('Y-m-d'),
				'cod_cli'	=> trim($row['cod_cli']),
				'cobrador'	=> '01',
				'cobro'		=> date('Y-m-d'),
				'cambio'	=> 1,
				'almacen'	=> '0001',
				'transac'	=> $transac,
				'estampa'	=> date('Y-m-d'),
				'hora'		=> date('H:i:s'),
				'usuario'	=> $usuario,
				'moneda'	=> 'USD',
				'montod'	=> floatval($row['importe_amortiza']*$tasa),
				'requerido'	=> floatval($row['importe_amortiza']),
				'itmonto2'	=> floatval($row['importe_amortiza'])
			];
			
			$sql = $this->db->insert('sfpa', $dATA);
			if(!$sql)$msj = 'Ocurrió un error interno, contacte a soporte.';
			*/
			
			#Crea el AB en smov
			$dATA = [
				'cod_cli'		=> trim($row['cod_cli']),
				'nombre'		=> trim($row['cliente']),
				'dire1'			=> trim($row['dire11']),
				'tipo_doc'		=> 'AB',
				'numero'		=> $abnum,
				'fecha'			=> date('Y-m-d'),
				'monto'			=> floatval($row['importe_amortiza']),
				'vence'			=> date('Y-m-d'),
				'tipo_ref'		=> 'RC',
				'num_ref'		=> trim($row['numero']),
				'observa1'		=> 'AMORTIZACION CAPITAL S/R 000001 REDUCIENDO MONTO DE CUOTA',
				'transac'		=> $transac,
				'estampa'		=> date('Y-m-d'),
				'hora'			=> date('H:i:s'),
				'usuario'		=> $usuario,
				'vendedor'		=> '01',
				'control'		=> $this->datasis->fprox_numero('nsmov'),
				'mora'			=> floatval($row['total_dcto']),
				'dolarcambio' 	=> 1
			];
			
			$sql = $this->db->insert('smov', $dATA);
			if(!$sql)$msj = 'Ocurrió un error interno, contacte a soporte.';
			
			#Crea el NC en smov
			$dATA = [
				'cod_cli'	=> trim($row['cod_cli']),
				'nombre'	=> trim($row['cliente']),
				'dire1'		=> trim($row['dire11']),
				'tipo_doc'	=> 'NC',
				'numero'	=> $ncnum,
				'fecha'		=> date('Y-m-d'),
				'monto'		=> floatval($row['total_dcto']),
				'abonos'	=> floatval($row['total_dcto']),
				'vence'		=> date('Y-m-d'),
				'tipo_ref'	=> 'RC',
				'num_ref'	=> trim($row['numero']),
				'observa1'	=> 'DCTO POR PAGO EN AMORTIZACION  0001 REDUCIENDO MONTO DE CUOTA',
				'codigo'	=> 'DGACO',
				'descrip'	=> 'DCTO GTOS COBRANZAS',
				'transac'	=> $transac,
				'estampa'	=> date('Y-m-d'),
				'hora'		=> date('H:i:s'),
				'usuario'	=> $usuario,
				'vendedor'	=> '01',
				'mora'		=> 0
			];
			
			$sql = $this->db->insert('smov', $dATA);
			if(!$sql)$msj = 'Ocurrió un error interno, contacte a soporte.';
			
			if (floatval($row['total_dcto_pronto_pago']) > 0) {
				#Crea el NC en smov
				$dATA = [
					'cod_cli'	=> trim($row['cod_cli']),
					'nombre'	=> trim($row['cliente']),
					'dire1'		=> trim($row['dire11']),
					'tipo_doc'	=> 'NC',
					'numero'	=> $ncnum2,
					'fecha'		=> date('Y-m-d'),
					'monto'		=> floatval($row['total_dcto_pronto_pago']),
					'abonos'	=> floatval($row['total_dcto_pronto_pago']),
					'vence'		=> date('Y-m-d'),
					'tipo_ref'	=> 'RC',
					'num_ref'	=> trim($row['numero']),
					'observa1'	=> 'DCTO INTERESES POR AMORTIZACION  0001 REDUCIENDO MONTO DE CUOTA',
					'codigo'	=> 'IFNRF',
					'descrip'	=> 'INTERESES FACT. NO REALIZADOS',
					'transac'	=> $transac,
					'estampa'	=> date('Y-m-d'),
					'hora'		=> date('H:i:s'),
					'usuario'	=> $usuario,
					'vendedor'	=> '01',
					'mora'		=> 0
				];
				
				$sql = $this->db->insert('smov', $dATA);
				if(!$sql)$msj = 'Ocurrió un error interno, contacte a soporte.';
			}
		}else{
			$msj = 'Ocurrió un error interno, contacte a soporte.';
		}
		
		#Crea sfpa y bmov
		if(!empty($sFPA)){
			foreach($sFPA as $row){
				#Crea sfpa
				$dATA = [
					'tipo_doc'	=> 'AB',
					'numero'	=> $abnum,
					'tipo'		=> 'NC',
					'monto'		=> floatval($row['monto']),
					'num_ref'	=> trim($row['numero']),
					'fecha'		=> date('Y-m-d'),
					'banco'		=> trim($row['banco']),
					'f_factura'	=> date('Y-m-d'),
					'cod_cli'	=> $codcli,
					'cobrador'	=> '01',
					'cobro'		=> date('Y-m-d'),
					'cambio'	=> 1,
					'almacen'	=> '0001',
					'transac'	=> $transac,
					'estampa'	=> date('Y-m-d'),
					'hora'		=> date('H:i:s'),
					'usuario'	=> $usuario,
					'moneda'	=> 'USD',
					'montod'	=> floatval($row['monto']*$tasa),
					'requerido'	=> floatval($row['monto']),
					'itmonto2'	=> floatval($row['monto'])
				];
			
				$sql = $this->db->insert('sfpa', $dATA);
				if(!$sql)$msj = 'Ocurrió un error interno, contacte a soporte.';
				
				#crea bmov
				$dbbanco	= $this->db->escape($row['banco']);
				$saldoactual= floatval($this->datasis->dameval("SELECT saldo FROM bmov WHERE codbanc = ${dbbanco} ORDER BY id DESC LIMIT 1"));
				$rowsbanc	= $this->datasis->damerow("SELECT numcuent,banco FROM banc WHERE codbanc = ${dbbanco}"); 
				
				$dATA = [
					'codbanc'	=> trim($row['banco']),
					'moneda'	=> 'USD',
					'numcuent'	=> trim($rowsbanc['numcuent']),
					'banco'		=> trim($rowsbanc['banco']),
					'saldo'		=> $saldoactual + floatval($row['monto']),
					'tipo_op'	=> 'NC',
					'numero'	=> trim($row['numero']),
					'fecha'		=> date('Y-m-d'),
					'clipro'	=> 'C',
					'codcp'		=> $codcli,
					'nombre'	=> $client,
					'monto'		=> floatval($row['monto']),
					'concepto'	=> 'INGRESO POR COBRANZA',
					'concilia'	=> '0000-00-00',
					'liable'	=> 'S',
					'transac'	=> $transac,
					'estampa'	=> date('Y-m-d'),
					'hora'		=> date('H:i:s'),
					'usuario'	=> $usuario,
					'anulado'	=> 'N',
					'montod'	=> floatval($row['monto']*$tasa)
				];
				
				$sql = $this->db->insert('bmov', $dATA);
				if(!$sql)$msj = 'Ocurrió un error interno, contacte a soporte.';
			}
		}else{
			$msj = 'Ocurrió un error interno, contacte a soporte.';
		}
		
		#Modifica los GI en smov aprovechando el primer query
		foreach ($result as $row){
			$documento	= trim($row['documento']);
			
			if ($row['accion'] == 'B') {
				//$abono = floatval($row['neto']);
				$abono = floatval($row['abonar']);
			} else {
				$abono = floatval($row['abonar']);
			}
			
			
			#Nuevo abonado
			$this->db->set('abonos', 'abonos + ' . (float)$abono, FALSE);
			$this->db->where('numero', $documento);
			$this->db->where('tipo_doc', 'GI');
			$this->db->update('smov');
			
			#Reempaza mora
			/* Viejo método
			$dbnumero = $this->db->escape($documento);
			$mSQL = "UPDATE smov aa JOIN
				(
					SELECT a.documento, b.numero, a.dcto, b.mora, ROUND(mora-dcto,2) nmora
					FROM fpcrc a
					JOIN smov b ON a.documento = b.numero
					WHERE b.tipo_doc = 'GI' AND a.documento = ${dbnumero}
				) bb
				ON aa.numero = bb.numero AND aa.tipo_doc = 'GI'
				SET aa.mora = bb.nmora;";
				
			$this->db->query($mSQL);
			*/
		}

		// Método nuevo que reeamplaza mora
		$dbid = $this->db->escape($id);
		$nnumero = $this->datasis->dameval("SELECT numero FROM fpcr WHERE id = ${dbid}");
		$dbnnumero = $this->db->escape($nnumero);
		$mSQL = "UPDATE smov aa JOIN
			(
				SELECT nrogiro, intereses_mora
				FROM itfpcr
				WHERE numero = $dbnnumero
			) bb
			ON aa.numero = bb.nrogiro AND aa.tipo_doc = 'GI'
			SET aa.mora = bb.intereses_mora;";
				
		$this->db->query($mSQL);
		
		#Actualiza transac en fpcr
		$this->db->set('transac', $transac);
		$this->db->where('id', $id);
		$this->db->update('fpcr');
		
		return $msj;
	}
	
	//******************************************************************
	// Reversa la actualizacion y todos los documentos afectados
	//
	function reversar($id){
		#Parametros
		$id		= intval($id);
		$dbid	= $this->db->escape($id);
		$rowfpcr= $this->datasis->damerow("SELECT accion,numero,transac FROM fpcr WHERE id = ${dbid}");
		$numero = trim($rowfpcr['numero']);
		$transac= trim($rowfpcr['transac']);
		$data	= array();
		$data['msj'] = 'A';
		
		#Validaciones
		if (!empty($transac)) {
			#Documentos involucrados
			$sel = array('documento','neto','admon','dcto','abonar');
			$this->db->select($sel);
			$this->db->from('fpcrc');
			$this->db->where('numero',$numero);
			$query = $this->db->get();
			
			if ($query->num_rows() > 0) {
				#Reversa abonado y mora
				foreach($query->result_array() as $row) {
					$dbnumero 	= $this->db->escape($row['documento']);
					$documento	= trim($row['documento']);
					$dbnnumero	= $this->db->escape($numero);
					
					if ($rowfpcr['accion'] == 'B') {
						//$abono = $row['neto'];
						$abono = $row['abonar'];
					} else {
						$abono = $row['abonar'];
						//$abono = floatval($row['neto'] - $row['admon'] - $row['dcto']);
					}
					
					#Reversa abonado
					$this->db->set('abonos', 'abonos - ' . (float)$abono, FALSE);
					$this->db->where('numero', $documento);
					$this->db->where('tipo_doc', 'GI');
					$this->db->update('smov');
			
					#Reversa mora
					/* Método anterior
					$mSQL = "UPDATE smov aa JOIN
						(
							SELECT a.documento, b.numero, a.dcto, b.mora, ROUND(mora+dcto,2) nmora
							FROM fpcrc a
							JOIN smov b ON a.documento = b.numero
							WHERE b.tipo_doc = 'GI' AND a.documento = ${dbnumero}
						) bb
						ON aa.numero = bb.numero AND aa.tipo_doc = 'GI'
						SET aa.mora = bb.nmora;";
						
					$this->db->query($mSQL);
					*/

					//Método nuevo
					$mSQL = "UPDATE smov aa JOIN
						(
							SELECT documento, mora
							FROM fpcrp
							WHERE documento = ${dbnumero}
							AND numero = ${dbnnumero}
						) bb
						ON aa.numero = bb.documento AND aa.tipo_doc = 'GI'
						SET aa.mora = bb.mora;";
						
					$this->db->query($mSQL);
				}
				
				#Elimina los documentos creados
				$tables = array('bmov', 'itccli', 'sfpa', 'smov');
				$this->db->where('transac', $transac);
				$this->db->delete($tables);
				
				#Elimina transac en fpcr
				$this->db->set('transac', '');
				$this->db->where('id', $id);
				$this->db->update('fpcr');
				
				#Actualiza el estatus
				$this->db->set('estatus', 'P');
				$this->db->where('id', $id);
				$this->db->update('fpcr');
			} else {
				$data['msj'] = 'Hubo un problema con los documentos, contacte a soporte.';
			}
		} else {
			$data['msj'] = 'Hubo un problema con la transac, contacte a soporte.';
		}
		
		#Retorna json
		echo json_encode($data);
	}
	
	//******************************************************************
	// Elimina reestructuracion
	//
	function eliminar($id){
		#Parametros
		$id		= intval($id);
		$dbid	= $this->db->escape($id);
		$numero	= trim($this->datasis->dameval("SELECT numero FROM fpcr WHERE id = ${dbid}"));
		$data	= array();
		$data['msj'] = 'A';
		
		#Elimina los documentos creados
		$tables = array('fpcr', 'fpcrc', 'fpcrp', 'itfpcr');
		$this->db->where('numero', $numero);
		$this->db->delete($tables);
		
		#Retorna json
		echo json_encode($data);
	}
	
	//******************************************************************
	// Muestra en console.log en carpeta raiz, archivo: debug_php.txt
	//
	function consolelog($mi_array){
		//$output = print_r($mi_array, true);
		//file_put_contents(FCPATH . 'debug_php.txt', $output);
	}
	
	//******************************************************************
	// Devuelve fpcrp
	//
	function damefpcrp(){
		$data	= array();
		$numero = $this->input->post('numero');
		
		$this->db->select('*');
		$this->db->from('fpcrp');
		$this->db->where('numero', $numero);
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			$data = $query->result_array();
		}
		
		echo json_encode($data);
	}

	function instalar(){
		# Crea acceso para actualizar
		$this->db->where('ejecutar', 'actualizar');
		$filas = $this->db->count_all_results('tmenus');
		
		if($filas == 0){
			$data = [
				'modulo'	=> 'FPCROTR',
				'secu'		=> 1,
				'titulo'	=> 'Actualizar',
				'mensaje'	=> 'Actualizar',
				'ejecutar'	=> 'actualizar'
			];
			
			$this->db->insert('tmenus', $data);
		}
		
		if (!$this->db->table_exists('fpcr')) {
			$mSQL="CREATE TABLE `fpcr` (
			  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
			  `estatus` CHAR(1) NOT NULL DEFAULT 'P' COMMENT '(P)pendiente (A)actualizado',
			  `numero` varchar(8) NOT NULL DEFAULT '',
			  `nrocuota` TINYINT(4) NOT NULL DEFAULT 0,
			  `propuesta` varchar(8) NOT NULL DEFAULT '',
			  `fecha` date NOT NULL DEFAULT '0000-00-00',
			  `cod_cli` varchar(5) NOT NULL DEFAULT '',
			  `cliente` varchar(45) NOT NULL DEFAULT '',
			  `rifci` varchar(13) NOT NULL DEFAULT '',
			  `accion` char(1) NOT NULL DEFAULT 'D' COMMENT '(D)Disminuir nro de cuotas, (B)Bajar montos de cuotas',
			  `transac` VARCHAR(8) NOT NULL DEFAULT '',
			  `importe_amortiza` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `cuotas_pend` tinyint(4) NOT NULL DEFAULT 0,
			  `tasa` tinyint(4) NOT NULL DEFAULT 0,
			  `cobranza` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `monto_cuotas` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `deuda_pend` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `intereses_giros` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `comi_giros` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `saldo_presta` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `saldo_capital` decimal(20,2) NOT NULL DEFAULT 0.00,
			  `nro_cuotas_recal` TINYINT(4) NOT NULL DEFAULT 0,
			  `total_giros_calc` DECIMAL(20,6) NOT NULL DEFAULT 0.00,
			  `tot1` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot2` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot3` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot4` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot5` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot6` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot7` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot8` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot9` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot10` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot11` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot12` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `tot13` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `ptot1` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `ptot2` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `ptot3` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  `ptot4` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `numero` (`numero`,`propuesta`)
			) ENGINE=Aria DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci PAGE_CHECKSUM=1 COMMENT='Reestructuracion de credito por Amortizacion a Capital '";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('fpcr');
		//if(!in_array('<#campo#>',$campos)){ }
		
		if (!$this->db->table_exists('itfpcr')) {
			$mSQL="CREATE TABLE `itfpcr` (
				`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				`numero` VARCHAR(8) NOT NULL DEFAULT '',
				`nrocuota` TINYINT(4) NOT NULL DEFAULT 0,
				`nrogiro` VARCHAR(8) NOT NULL DEFAULT '',
				`capital_inicial` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`cuota` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`interes` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`amortiza` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`capital_final` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`giro_cobro` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`abono` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`a_interes` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`intereses_mora` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`a_capital_1` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`a_capital_2` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`nc_contra_gi_ab` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`dcto_pronto_pago` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				PRIMARY KEY (`id`) USING BTREE
			)
			COMMENT='Detalle de reestruturacion de credito propuesta comercial'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('nfpcr')) {
			$mSQL="CREATE TABLE `nfpcr` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`numero`) USING BTREE)
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('fpcrp')) {
			$mSQL="CREATE TABLE `fpcrp` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`nro` TINYINT(4) NOT NULL DEFAULT '0',
				`numero` VARCHAR(8) NOT NULL DEFAULT '',
				`documento` VARCHAR(8) NOT NULL DEFAULT '',
				`fecha` DATE NOT NULL DEFAULT '0000-00-00',
				`vence` DATE NOT NULL DEFAULT '0000-00-00',
				`monto` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`abonos` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`ppago` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`mora` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				PRIMARY KEY (`id`) USING BTREE
				)
				COMMENT='Detalle vista previa reestructuracion'
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('fpcrc')) {
			$mSQL="CREATE TABLE `fpcrc` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`nro` TINYINT(4) NOT NULL DEFAULT '0',
				`numero` VARCHAR(8) NOT NULL DEFAULT '',
				`documento` VARCHAR(8) NOT NULL DEFAULT '',
				`vence` DATE NOT NULL DEFAULT '0000-00-00',
				`saldo` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`abonar` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`admon` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`dcto` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				`neto` DECIMAL(20,2) NOT NULL DEFAULT '0.00',
				PRIMARY KEY (`id`) USING BTREE
				)
				COMMENT='Detalle vista posterior reestructuracion'
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria";
			$this->db->query($mSQL);
		}
	}
}

?>
