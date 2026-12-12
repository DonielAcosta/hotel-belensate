<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
//ordenservicio
class Ords extends Controller {
	var $mModulo = 'ORDS';
	var $titp    = 'Ordenes de servicio';
	var $tits    = 'Ordenes de servicio';
	var $url     = 'finanzas/ords/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'ORDS', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 900, 650, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	function jqdatag(){

		$grid = $this->defgrid();
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('190');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'imprime',  'img'=>'assets/default/images/print.png','alt' => 'Reimprimir', 'label'=>'Reimprimir Documento'));
		$grid->wbotonadd(array('id'=>'bcorreo',  'img'=>'assets/default/images/mail_btn.png','alt' => 'Enviar Notificación', 'tema'=>'anexos', 'label'=>'Enviar Notificacion'));
		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']    = $WestPanel;
		$param['script']       = '';
		//$param['EastPanel']  = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('ORDS', 'JQ');
		$param['otros']        = $this->datasis->otros('ORDS', 'JQ');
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
	//Funciones de los Botones
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function tconsulta(transac){
			if (transac)	{
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Transaccion invalida</h1>");
			}
		};';

		$bodyscript .= '
		function ordsadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function ordsedit(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function ordsshow(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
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
		function ordsdel() {
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Registro eliminado");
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
		$("#imprime").click( function(){
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				'.$this->datasis->jwinopen(site_url('formatos/ver/ORDS').'/\'+id+\'/id\'').';
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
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
							$.post(\''.site_url('formatos/archivo/ORDS').'/\'+id,
								function( adjunto ){
									$.post("'.site_url('finanzas/ords/notifica').'",
									{ reg : id, forma : "ORDS", "adjunto": adjunto }).done(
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
			} else { $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
		});';


		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 520, width: 800, modal: true,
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/ORDS').'/\'+json.pk.id+\'/id\'').';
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


		$grid->addField('proveed');
		$grid->label('Proveedor');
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
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('totpre');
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


		$grid->addField('totiva');
		$grid->label('IVA');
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


		$grid->addField('totbruto');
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


		$grid->addField('saldo');
		$grid->label('Saldo');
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


		$grid->addField('codban');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('tipo_op');
		$grid->label('Tipo Op.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('cheque');
		$grid->label('Cheque');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

/*
		$grid->addField('comprob');
		$grid->label('Comprob');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
		));
*/

		$grid->addField('anticipo');
		$grid->label('Anticipo');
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

		$grid->addField('benefi');
		$grid->label('Beneficiario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));

		$grid->addField('condi');
		$grid->label('Condiciones');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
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

/*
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
*/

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

		$grid->setOnSelectRow('
			function(id){
				if (id){
					jQuery(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					jQuery(gridId2).trigger("reloadGrid");
				}
			}'
		);


		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setOndblClickRow('');
		$grid->setAdd(    $this->datasis->sidapuede('ORDS','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('ORDS','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('ORDS','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('ORDS','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');


		$grid->setBarOptions('addfunc: ordsadd, editfunc: ordsedit, delfunc: ordsdel, viewfunc: ordsshow');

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
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('ords');

		$response   = $grid->getData('ords', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	function setdata(){
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

/*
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


		$grid->addField('proveed');
		$grid->label('Proveed');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
*/

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('precio');
		$grid->label('Precio');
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


		$grid->addField('iva');
		$grid->label('Iva');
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


		$grid->addField('importe');
		$grid->label('Importe');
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

/*
		$grid->addField('unidades');
		$grid->label('Unidades');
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


		$grid->addField('fraccion');
		$grid->label('Fraccion');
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
*/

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


		$grid->addField('sucursal');
		$grid->label('Sucursal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('departa');
		$grid->label('Departamento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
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

/*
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
*/

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('190');
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(30);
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

	/**
	* Busca la data en el Servidor por json
	*/
	function getdatait( $id = 0 ){
		if ($id === 0 ){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM ords");
		}
		if(empty($id)) return '';
		$dbid    = $this->db->escape($id);
		$numero  = $this->datasis->dameval("SELECT numero FROM ords WHERE id=${dbid}");
		$dbnumero= $this->db->escape($numero);

		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itords');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itords WHERE numero=${dbnumero} ${orderby}";
		$response= $grid->getDataSimple($mSQL);
		$rs      = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setdatait(){
	}


	//
	//DataEdit
	//
	function dataedit(){
		$this->rapyd->load('datadetails','dataobject');

		$do = new DataObject('ords');
		$do->rel_one_to_many('itords' ,'itords' ,array('numero'));

		$edit = new DataDetails('', $do);
		$edit->on_save_redirect=false;

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );

		$edit->fecha = new DateonlyField('Fecha', 'fecha');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->mode='autohide';
		$edit->fecha->size = 10;
		$edit->fecha->calendar=false;

		$edit->vence = new DateonlyField('Vence', 'vence');
		$edit->vence->insertValue = date('Y-m-d');
		$edit->vence->mode='autohide';
		$edit->vence->size = 10;
		$edit->vence->calendar=false;

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode='autohide';
		$edit->numero->when=array('show','modify');

		$edit->proveed = new inputField('Proveedor', 'proveed');
		$edit->proveed->size = 6;
		$edit->proveed->rule='required|existesprv';

		$edit->nombre = new inputField('Nombre', 'nombre');
		$edit->nombre->type='inputhidden';
		$edit->nombre->size = 30;
		$edit->nombre->maxlength=30;

		$edit->dolar = new inputField('Cambio $', 'dolar');
		$edit->dolar->css_class = 'inputnum';
		$edit->dolar->size   = 10;
		$edit->dolar->insertValue  = round($this->datasis->tasafecha('','cambio'),2);
		$edit->dolar->onchange  ='totalizar()';

		//Campos para el anticipo
		$edit->codban = new dropdownField('Banco','codban');
		$edit->codban->option('','Seleccionar');
		$edit->codban->options("SELECT codbanc, CONCAT_WS('-',codbanc,banco) AS label FROM banc WHERE activo='S' ORDER BY codbanc");
		$edit->codban->rule='max_length[5]';
		$edit->codban->style='width:200px;';

		$edit->tipo = new dropdownField('Tipo', 'tipo_op');
		$edit->tipo->option('CH','Cheque');
		$edit->tipo->option('ND','Nota de debito');
		$edit->tipo->size = 10;
		$edit->tipo->style='width:150px;';

		$edit->cheque = new inputField('N&uacute;mero', 'cheque');
		$edit->cheque->size = 10;
		//$edit->cheque->rule='required';
		$edit->cheque->mode='autohide';

		$edit->comprob  = new inputField2('Comprobante', 'comprob');
		$edit->comprob->size = 20;

		$edit->benefi  = new inputField('Beneficiario', 'benefi');
		$edit->benefi->size = 30;
		//Fin de los campos anticipos

		$edit->condi  = new textareaField('Condiciones', 'condi');
		$edit->condi->cols = 40;
		$edit->condi->rows = 2;
		$edit->condi->size = 35;

		$edit->anticipo  = new inputField('Anticipo', 'anticipo');
		$edit->anticipo->size = 20;
		$edit->anticipo->css_class='inputnum';

		$edit->totiva  = new inputField('Impuesto', 'totiva');
		$edit->totiva->type='inputhidden';
		$edit->totiva->size = 10;
		$edit->totiva->css_class='inputnum';

		$edit->totbruto  = new inputField('Total', 'totbruto');
		$edit->totbruto->type='inputhidden';
		$edit->totbruto->size = 20;
		$edit->totbruto->css_class='inputnum';

		$edit->totpre  = new inputField('SubTotal', 'totpre');
		$edit->totpre->type='inputhidden';
		$edit->totpre->size = 10;
		$edit->totpre->css_class='inputnum';

		//Campos para el detalle
		$edit->codigo = new inputField('C&oacute;digo', 'codigo_<#i#>');
		$edit->codigo->size=7;
		$edit->codigo->db_name='codigo';
		//$edit->codigo->append($this->datasis->p_modbus($modbus,'<#i#>'));
		$edit->codigo->rel_id ='itords';

		$edit->descrip = new inputField('Descripci&oacute;n', 'descrip_<#i#>');
		$edit->descrip->size=25;
		$edit->descrip->db_name='descrip';
		$edit->descrip->maxlength=30;
		$edit->descrip->rel_id ='itords';

		$ivas=$this->datasis->ivaplica();
		$edit->tasaiva =  new dropdownField('IVA <#o#>', 'tasaiva_<#i#>');
		$edit->tasaiva->option($ivas['tasa']     ,$ivas['tasa'].'%');
		$edit->tasaiva->option($ivas['redutasa'] ,$ivas['redutasa'].'%');
		$edit->tasaiva->option($ivas['sobretasa'],$ivas['sobretasa'].'%');
		$edit->tasaiva->option('0','0.00%');
		$edit->tasaiva->db_name='tasaiva';
		$edit->tasaiva->rule='positive';
		$edit->tasaiva->style="30px";
		$edit->tasaiva->rel_id   ='itords';
		$edit->tasaiva->onchange ='importe(<#i#>)';

		$edit->iva = new inputField('Impuesto', 'iva_<#i#>');
		$edit->iva->size=10;
		$edit->iva->db_name='iva';
		$edit->iva->maxlength=8;
		$edit->iva->css_class='inputnum';
        $edit->iva->rel_id ='itords';
        $edit->iva->showformat ='decimal';
        $edit->iva->type='inputhidden';

		$edit->precio = new inputField('Precio', 'precio_<#i#>');
		$edit->precio->css_class='inputnum';
		$edit->precio->onkeyup='importe(<#i#>)';
		$edit->precio->size=9;
		$edit->precio->db_name='precio';
        $edit->precio->rel_id ='itords';

		$edit->importe = new inputField('Importe', 'importe_<#i#>');
		$edit->importe->db_name='importe';
		$edit->importe->css_class='inputnum';
		$edit->importe->size=9;
		$edit->importe->rel_id ='itords';
		$edit->importe->showformat ='decimal';
		$edit->importe->type='inputhidden';

		$edit->departa =  new dropdownField('Departamento <#o#>', 'departa_<#i#>');
		$edit->departa->option('','Seleccionar');
		$edit->departa->options("SELECT TRIM(depto) AS codigo, CONCAT_WS('-',depto,TRIM(descrip)) AS label FROM dpto WHERE tipo='G' ORDER BY depto");
		$edit->departa->db_name= 'departa';
		$edit->departa->rule   = 'required';
		$edit->departa->style  = 'width:70px';
		$edit->departa->rel_id = 'itords';
		$edit->departa->onchange="gdeparta(this.value)";

		$edit->sucursal =  new dropdownField('Sucursal <#o#>', 'sucursal_<#i#>');
		$edit->sucursal->options("SELECT codigo,CONCAT(codigo,'-', sucursal) AS sucursal FROM sucu ORDER BY codigo");
		$edit->sucursal->db_name= 'sucursal';
		$edit->sucursal->rule   = 'required';
		$edit->sucursal->style  = 'width:50px';
		$edit->sucursal->rel_id = 'itords';
		$edit->sucursal->onchange="gsucursal(this.value)";

		//fin de campos para detalle

		$edit->usuario = new autoUpdateField('usuario',$this->secu->usuario(),$this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa',date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'   ,date('H:i:s'), date('H:i:s'));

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
			$this->load->view('view_ords', $conten);
		}
	}


	function _pre_insert($do){
		$proveed = $do->get('proveed');
		$fecha   = $do->get('fecha');
		$numero  = $this->datasis->fprox_numero('nords');
		$transac = $this->datasis->fprox_numero('ntransa');
		$total=$ivat=$subt=0;

		$cana=$do->count_rel('itords');
		for($i=0;$i<$cana;$i++){
			$codigo = $do->get_rel('itords','codigo' ,$i);
			$auxt   = $do->get_rel('itords','tasaiva',$i);
			$precio = $do->get_rel('itords','precio' ,$i);
			$iva    = $precio*($auxt/100);

			$importe=$iva+$precio;
			$total+=$importe;
			$ivat +=$iva;
			$subt +=$precio;

			$do->set_rel('itords','iva'    ,$iva    ,$i);
			$do->set_rel('itords','importe',$importe,$i);
			$do->set_rel('itords','proveed',$proveed,$i);
			$do->set_rel('itords','numero' ,$numero ,$i);
			$do->set_rel('itords','fecha'  ,$fecha  ,$i);

			$do->rel_rm_field('itords','tasaiva',$i);//elimina el campo comodin
		}


		$do->set('numero' , $numero);
		$do->set('transac', $transac);
		/*$do->set('estampa', 'CURDATE()', false);
		$do->set('hora'   , 'CURRENT_TIME()', false);
		$do->set('usuario', $this->session->userdata('usuario'));*/
	}

	function _pre_update($do){
		
		$proveed = $do->get('proveed');
		$fecha   = $do->get('fecha');
		$numero   = $do->get('numero');
		$transac= $do->get('transac');
		$total=$ivat=$subt=0;

		$cana=$do->count_rel('itords');
		for($i=0;$i<$cana;$i++){
			$codigo = $do->get_rel('itords','codigo' ,$i);
			$auxt   = $do->get_rel('itords','tasaiva',$i);
			$precio = $do->get_rel('itords','precio' ,$i);
			$iva    = $precio*($auxt/100);

			$importe=$iva+$precio;
			$total+=$importe;
			$ivat +=$iva;
			$subt +=$precio;

			$do->set_rel('itords','iva'    ,$iva    ,$i);
			$do->set_rel('itords','importe',$importe,$i);
			$do->set_rel('itords','proveed',$proveed,$i);
			$do->set_rel('itords','numero' ,$numero ,$i);
			$do->set_rel('itords','fecha'  ,$fecha  ,$i);

			$do->rel_rm_field('itords','tasaiva',$i);//elimina el campo comodin
		}


		//$do->set('numero' , $numero);
		//$do->set('transac', $transac);
		/*$do->set('estampa', 'CURDATE()', false);
		$do->set('hora'   , 'CURRENT_TIME()', false);
		$do->set('usuario', $this->session->userdata('usuario'));*/



		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='No se puede eliminar una orden de servicio';
		return false;
	}

	function _post_insert($do){
		$numero  = $do->get('numero');
		$transac = $do->get('transac');
		$proveed = $do->get('proveed');
		$fecha   = $do->get('fecha');
		$totbruto= $do->get('totbruto');
		$cana    = $do->count_rel('itords');
		logusu('ords',"Orden de servicio ${numero} CREADA, Transac: ${transac}, Proveed: ${proveed}, Fecha: ${fecha}, Totbruto: ${totbruto}, Renglones: ${cana}");
	}

	function _post_update($do){
		$numero  = $do->get('numero');
		$transac = $do->get('transac');
		$proveed = $do->get('proveed');
		$fecha   = $do->get('fecha');
		$totbruto= $do->get('totbruto');
		$cana    = $do->count_rel('itords');
		logusu('ords',"Orden de servicio ${numero} MODIFICADA, Transac: ${transac}, Proveed: ${proveed}, Fecha: ${fecha}, Totbruto: ${totbruto}, Renglones: ${cana}");
	}

	function _post_delete($do){
		$numero  = $do->get('numero');
		$transac = $do->get('transac');
		$proveed = $do->get('proveed');
		$fecha   = $do->get('fecha');
		$totbruto= $do->get('totbruto');
		$cana    = $do->count_rel('itords');
		logusu('ords',"Orden de servicio ${numero} ELIMINADA, Transac: ${transac}, Proveed: ${proveed}, Fecha: ${fecha}, Totbruto: ${totbruto}, Renglones: ${cana}");
	}

	//******************************************************************
	// Notificar por Correo
	function notifica(){
		$id     = $this->input->post('reg');
		$forma  = $this->input->post('forma');
		$adjunto  = $this->input->post('adjunto');

		$id     = intval($id);
		$mSQL = '
		SELECT a.id, a.numero, b.email correo, a.fecha, a.totbruto
		FROM ords a
		JOIN sprv b ON a.proveed = b.proveed
		WHERE a.id='.$id;

		if ( $id > 0 ) 
			$this->datasis->mandaemail( $id, $forma, $mSQL, array() ,$adjunto, true );

	}

	function instalar(){
		$campos = $this->db->list_fields('ords');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE ords DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE ords ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id) ');
			$this->db->simple_query('ALTER TABLE ords ADD UNIQUE INDEX numero (numero)');
		}
		//Creacion de campos dolarizados en scst
		if(!in_array('dolar',     $campos)) $this->db->query('ALTER TABLE ords ADD COLUMN dolar     DECIMAL(17,4) NULL DEFAULT "0" COMMENT "Tasa del dolar"');
		if(!in_array('totpred',   $campos)) $this->db->query('ALTER TABLE ords ADD COLUMN totpred   DECIMAL(19,4) NOT NULL COMMENT "Monto en dolares"');
		if(!in_array('totbrutod', $campos)) $this->db->query('ALTER TABLE ords ADD COLUMN totbrutod DECIMAL(19,4) NOT NULL COMMENT "Monto neto dolar"');
		if(!in_array('totivad',   $campos)) $this->db->query('ALTER TABLE ords ADD COLUMN totivad   DECIMAL(19,4) NOT NULL COMMENT "IVA dolar"');

		$campos = $this->db->list_fields('itords');
		//Creacion de campos dolarizados en itordc
		if(!in_array('preciod',  $campos)) $this->db->query('ALTER TABLE itords ADD COLUMN preciod  DECIMAL(19,4) NOT NULL COMMENT "Precio dolar"');
		if(!in_array('imported', $campos)) $this->db->query('ALTER TABLE itords ADD COLUMN imported DECIMAL(19,4) NOT NULL COMMENT "Importe dolar"');
		if(!in_array('ivad',     $campos)) $this->db->query('ALTER TABLE itords ADD COLUMN ivad     DECIMAL(19,4) NOT NULL COMMENT "IVA dolar"');
		
	}
}
