<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Cruc extends Controller {
	var $mModulo = 'CRUC';
	var $titp    = 'Cruce de Cuentas';
	var $tits    = 'Cruce de Cuentas';
	var $url     = 'finanzas/cruc/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CRUC', $ventana=0 );
	}

	function index(){
		$this->instalar();
		//$this->datasis->creaintramenu(array('modulo'=>'000','titulo'=>'<#titulo#>','mensaje'=>'<#mensaje#>','panel'=>'<#panal#>','ejecutar'=>'<#ejecuta#>','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		//$grid->setHeight('185');
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('140');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 172, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'imprime','img'=>'assets/default/images/print.png','alt' => 'Imprimir',          'label'=>'Imprimir Documento', 'tema'=>'tema1'));
		$grid->wbotonadd(array('id'=>'fcc',    'img'=>'images/cruce.png','alt' => 'Cliente->Cliente',    'label'=>'Cliente->Cliente',     'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'fcp',    'img'=>'images/crucealto.png','alt' => 'Cliente->Proveedor',  'label'=>'Cliente->Proveedor',   'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'fpc',    'img'=>'images/cruce.png','alt' => 'Proveedor->Cliente',  'label'=>'Proveedor->Cliente',   'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'fpp',    'img'=>'images/crucebajo.png','alt' => 'Proveedor->Proveedor','label'=>'Proveedor->Proveedor', 'tema'=>'anexos'));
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
			var meco=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return meco;
		};
		';

		$param['WestPanel']    = $WestPanel;
		$param['script']       = '';
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['funciones']    = $funciones;
		$param['listados']     = $this->datasis->listados('CRUC', 'JQ');
		$param['otros']        = $this->datasis->otros('CRUC', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);

	}

	//******************************************************************
	//Funciones de los Botones
	//
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Transaccion invalida</h1>");
			}
		};
		';

		$bodyscript .= '
		function crucshow(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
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
		function crucdel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								$("#newapi'.$grid0.'").trigger("reloadGrid");
								apprise("Registro eliminado");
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
		$("#imprime").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url('formatos/descargar/CRUCDE').'/\'+id, \'_blank\', \'width=300,height=200,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
			} else { $.prompt("<h1>Por favor Seleccione una Factura</h1>");}
		});';

		// Cruce Cliente Cliente
		$bodyscript .= '
		$("#fcc").click( function() {
			$.post("'.site_url($this->url.'declicli/create').'",
			function(data){
				$("#fedita").dialog( {height: 520, width: 620, title: "Cruce Cliente Cliente"} );
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		});';

		// Cruce Cliente Proveedor
		$bodyscript .= '
		$("#fcp").click( function() {
			$.post("'.site_url($this->url.'declipro/create').'",
			function(data){
				$("#fedita").dialog( {height: 570, width: 620, title: "Cruce Cliente Proveedor"} );
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		});';

		// Cruce Proveedor Proveedor
		$bodyscript .= '
		$("#fpp").click( function() {
			$.post("'.site_url($this->url.'depropro/create').'",
			function(data){
				$("#fedita").dialog( {height: 520, width: 620, title: "Cruce Proveedor Proveedor"} );
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		});';


		// Cruce Proveedor Cliente
		$bodyscript .= '
		$("#fpc").click( function() {
			$.post("'.site_url($this->url.'deprocli/create').'",
			function(data){
				$("#fedita").dialog( {height: 570, width: 620, title: "Cruce Proveedor Cliente"} );
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 590, width: 600, modal: true,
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
									'.$this->datasis->jwinopen(site_url('formatos/descargar/CRUCDE').'/\'+json.pk.id+\'/id\'').';
									return true;
								} else {
									$.prompt(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
				})},
				"Cancelar": function() {
					$("#fedita").html("");
					$( this ).dialog( "close" );
			}},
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
	//Definicion del Grid y la Forma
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


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('proveed');
		$grid->label('Envia');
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


		$grid->addField('saldoa');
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


		$grid->addField('cliente');
		$grid->label('Recibe');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('nomcli');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('saldod');
		$grid->label('Saldo D.');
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


		$grid->addField('concept1');
		$grid->label('Concepto 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('concept2');
		$grid->label('Concepto 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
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
		$grid->setHeight('230');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}'
		);

		$grid->setFormOptionsE(''); //'closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA(''); //'closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(   false );  // $this->datasis->sidapuede('CRUC','INCLUIR%' ));
		$grid->setEdit(  false );  // $this->datasis->sidapuede('CRUC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('CRUC','BORR_REG%'));
		$grid->setSearch( true ); //$this->datasis->sidapuede('CRUC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		//$grid->setBarOptions("addfunc: crucadd, editfunc: crucedit, delfunc: crucdel, viewfunc: crucshow");
		$grid->setBarOptions('delfunc: crucdel, viewfunc: crucshow');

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
		$mWHERE = $grid->geneTopWhere('cruc');

		$response   = $grid->getData('cruc', array(array()), array(), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setData(){
		echo 'inabilitado';
	}

	//******************************************************************
	//Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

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


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('onumero');
		$grid->label('O.N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('ofecha');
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


		$grid->addField('oregist');
		$grid->label('O.Registro');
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


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));


		$grid->setShrinkToFit('false');
		$grid->setRowNum(2000);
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

	function chsaldo($val,$i){
		$val  =floatval($val);
		$saldo=floatval($this->input->post('itpsaldo_'.$i));
		if($val > $saldo){
			$this->validation->set_message('chsaldo', 'No puede abonar al documento mas que el saldo disponible');
			return false;
		}
		return true;
	}

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdatait( $id = 0 ){
		if($id === 0 ){
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM cruc');
		}
		$dbid=intval($id);
		if(empty($dbid)) return '';
		$numero   = $this->datasis->dameval("SELECT numero FROM cruc WHERE id=${dbid}");
		$dbnumero = $this->db->escape($numero);

		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itcruc');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itcruc WHERE numero=${dbnumero} ${orderby}";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setDatait(){
		
	}

	//******************************************************************
	// Comodin para todos
	//
	function dataedit(){
		$this->rapyd->load('dataedit');
		$edit = $this->_decruc();
		$edit->tipo = new hiddenField('Tipo','tipo');

		$edit->proveed->label = 'Acreedor';
		$edit->cliente->label = 'Deudor';

		$this->_dataedit($edit);
	}

	//******************************************************************
	// Cruce Cliente Proveedor
	//
	function declipro(){
		$this->rapyd->load('dataedit');
		$edit = $this->_decruc();

		$script= '
		$(function(){
			$("#proveed").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url: "'.site_url('ajax/buscascli').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){

									$("#nombre").val("");
									$("#nombre_val").text("");

									$("#saldo_val").text("");
									truncate();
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
				select: function(event, ui){
					$("#proveed").attr("readonly", "readonly");

					$("#nombre").val(ui.item.nombre);
					$("#nombre_val").text(ui.item.nombre);

					$("#proveed").val(ui.item.value);

					post_prv();
				}
			});

			$("#cliente").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscasprv').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									//$("#cliente").val("");

									$("#nomcli").val("");
									$("#nomcli_val").text("");

									$("#saldo_val").text("");
									truncateapa();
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
				select: function( event, ui ) {
					$("#cliente").attr("readonly", "readonly");

					$("#nomcli").val(ui.item.nombre);
					$("#nomcli_val").text(ui.item.nombre);

					$("#cliente").val(ui.item.value);

					post_cli();
					setTimeout(function() { $("#cliente").removeAttr("readonly"); }, 1500);
					coment();
				}
			});
		});

		function post_prv(){
			var ccli  = $("#proveed").val();
			var saldo = Number($.ajax({ type: "POST", url: "'.site_url('ajax/ajaxsaldoscli').'", async: false, data: {clipro: ccli } }).responseText);
			$("#saldoa").val(roundNumber(saldo,2));
			$("#saldoa_val").text(nformat(saldo,2));
			coment();

			//setTimeout(function(){ $("#proveed").removeAttr("readonly"); }, 1500);

			var pcont = "<table align=\'center\'>";
			pcont += "<tr><td style=\'font-weight: bold;\'>Fecha inicial: </td><td><input type=\'text\' id=\'mfechad\' name=\'mfechad\' size=\'10\' class=\'input\' value=\''.date('d/m/Y', strtotime( date("Y-m-d"). ' - 2 month')).'\'></td></tr>";
			pcont += "<tr><td style=\'font-weight: bold;\'>Fecha final:   </td><td><input type=\'text\' id=\'mfechah\' name=\'mfechah\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr>";
			pcont += "</table>";
			$.prompt(pcont,{
				title: "<span style=\'font-weight: bold;font-size:1.5em\'>Rango de fecha</span>",
				buttons: { "Aceptar": true, "Cancelar": false },
				loaded: function (e){
					$("#mfechad").datepicker({dateFormat:"dd/mm/yy"});
					$("#mfechah").datepicker({dateFormat:"dd/mm/yy"});
				},
				close: function (e){
					$("#proveed").removeAttr("readonly");
				},
				submit: function(e,v,m,f){
					var datapos="";
					if(v){
						datapos = {"scli" : ccli, "desde" : $("#mfechad").val() , "hasta" : $("#mfechah").val() };
					}else{
						datapos = {"scli" : ccli};
					}
					$("#proveed").removeAttr("readonly");

					$.ajax({
						url: "'.site_url('ajax/buscasmov').'",
						dataType: "json",
						type: "POST",
						data: datapos,
						success: function(data){
							truncate();
							$.each(data, function(id, val){
								can=add_itcruc();

								$("#itonumero_"+can).val(val.tipo_doc+val.numero);
								$("#itofecha_"+can ).val(val.fecha);
								$("#itpmonto_"+can  ).val(val.monto);
								$("#itpsaldo_"+can  ).val(val.saldo);
								$("#itajustado_"+can).val(val.ajustado);
								$("#ittipo_"+can ).val("ADE");
								$("#itmonto_"+can ).val("0");

								$("#itonumero_"+can+"_val").text(val.tipo_doc+val.numero);
								$("#itofecha_"+can+"_val" ).text(val.fecha);
								$("#itpmonto_"+can+"_val"  ).text(nformat(val.monto,2));
								$("#itpsaldo_"+can+"_val"  ).text(nformat(val.saldo,2));
								$("#itajustado_"+can+"_val" ).text(nformat(val.ajustado,2));

								$("#itmonto_"+can ).focus(function(){
									var valor = $(this).val();
									if(valor=="" || valor=="0" || valor=="0.0" || valor=="0.00"){
										$(this).val(val.saldo);
										totaliza();
									}
								});
							});
						},
					});
				}
			});
		}

		function post_cli(){
			var ssprv=$("#cliente").val();
			$.ajax({
				url: "'.site_url('ajax/buscasprm').'",
				dataType: "json",
				type: "POST",
				data: {"sprv" : ssprv},
				success: function(data){
					truncateapa();
					$.each(data, function(id, val){
						can=add_itcrucapa();

						$("#itonumero_"+can).val(val.tipo_doc+val.numero);
						$("#itofecha_"+can ).val(val.fecha);
						$("#itpmonto_"+can  ).val(val.monto);
						$("#itpsaldo_"+can  ).val(val.saldo);
						$("#itajustado_"+can).val(val.saldo);
						$("#ittipo_"+can ).val("APA");
						$("#itmonto_"+can ).val("0");

						$("#itonumero_"+can+"_val").text(val.tipo_doc+val.numero);
						$("#itofecha_"+can+"_val" ).text(val.fecha);
						$("#itpmonto_"+can+"_val"  ).text(nformat(val.monto,2));
						$("#itpsaldo_"+can+"_val"  ).text(nformat(val.saldo,2));
						$("#itajustado_"+can+"_val" ).text(nformat(val.saldo,2));

						$("#itmonto_"+can ).focus(function(){
							var monto   = Number($("#monto").val());
							var montoapa= totalizaapa();
							var valor   = $(this).val();
							var aplsaldo= roundNumber(monto-montoapa,2);

							if(aplsaldo>0){
								if(valor=="" || valor=="0" || valor=="0.0" || valor=="0.00"){
									pos=this.name.lastIndexOf("_");
									if(pos>0){
										ind   = this.name.substring(pos+1);
										saldo = Number($("#itpsaldo_"+ind).val());

										if(aplsaldo>saldo){
											$(this).val(saldo);
										}else{
											$(this).val(aplsaldo);
										}
										montoapa=totalizaapa();
										colofdiff();
									}
								}
							}
						});
					});
				},
			});

			var saldo= Number($.ajax({ type: "POST", url: "'.site_url('ajax/ajaxsaldosprv').'", async: false, data: {clipro: ssprv }}).responseText);
			$("#saldod").val(roundNumber(saldo,2));
			$("#saldod_val").text(nformat(saldo,2));
		}

		';


		$edit->script($script,'modify');
		$edit->script($script,'create');

		$edit->proveed->label = 'Cliente que cede la deuda';
		$edit->proveed->rule  = 'trim|required|existescli';

		$edit->cliente->label = 'Proveedor que asume la deuda';
		$edit->cliente->rule  = 'trim|required|existesprv';

		$edit->tipo = new autoUpdateField('tipo','C-P','C-P');

		$this->_dataedit($edit);

	}

	//******************************************************************
	// Cruce Cliente Cliente
	//
	function declicli(){

		$this->rapyd->load('dataedit');
		$edit = $this->_decruc();

		$script= '
		$(function() {
			$("#proveed").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscascli').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									//$("#proveed").val("");

									$("#nombre").val("");
									$("#nombre_val").text("");

									$("#saldo_val").text("");
									truncate();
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
				select: function( event, ui ) {
					$("#proveed").attr("readonly", "readonly");

					$("#nombre").val(ui.item.nombre);
					$("#nombre_val").text(ui.item.nombre);

					$("#proveed").val(ui.item.value);

					//setTimeout(function() {  $("#proveed").removeAttr("readonly"); }, 1500);

					var saldo= Number($.ajax({ type: "POST", url: "'.site_url('ajax/ajaxsaldoscli').'", async: false, data: {clipro: ui.item.value } }).responseText);
					$("#saldoa").val(roundNumber(saldo,2));
					$("#saldoa_val").text(nformat(saldo,2));
					coment();

					var pcont = "<table align=\'center\'>";
					pcont += "<tr><td style=\'font-weight: bold;\'>Fecha inicial: </td><td><input type=\'text\' id=\'mfechad\' name=\'mfechad\' size=\'10\' class=\'input\' value=\''.date('d/m/Y', strtotime( date("Y-m-d"). ' - 2 month')).'\'></td></tr>";
					pcont += "<tr><td style=\'font-weight: bold;\'>Fecha final:   </td><td><input type=\'text\' id=\'mfechah\' name=\'mfechah\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr>";
					pcont += "</table>";
					$.prompt(pcont,{
						title: "<span style=\'font-weight: bold;font-size:1.5em\'>Rango de fecha</span>",
						buttons: { "Aceptar": true, "Cancelar": false },
						loaded: function (e){
							$("#mfechad").datepicker({dateFormat:"dd/mm/yy"});
							$("#mfechah").datepicker({dateFormat:"dd/mm/yy"});
						},
						close: function (e){
							$("#proveed").removeAttr("readonly");
						},
						submit: function(e,v,m,f){
							var datapos="";
							if(v){
								datapos = {"scli" : ui.item.value, "desde" : $("#mfechad").val() , "hasta" : $("#mfechah").val() };
							}else{
								datapos = {"scli" : ui.item.value};
							}
							$("#proveed").removeAttr("readonly");

							$.ajax({
								url: "'.site_url('ajax/buscasmov').'",
								dataType: "json",
								type: "POST",
								data: datapos,
								success: function(data){
									truncate();
									$.each(data,
										function(id, val){
											can=add_itcruc();
											$("#itonumero_"+can ).val(val.tipo_doc+val.numero);
											$("#itofecha_"+can  ).val(val.fecha);
											$("#itpmonto_"+can  ).val(val.monto);
											$("#itpsaldo_"+can  ).val(val.saldo);
											$("#itajustado_"+can).val(val.ajustado);
											$("#ittipo_"+can    ).val("ADE");
											$("#itmonto_"+can   ).val("0");

											$("#itonumero_"+can+"_val").text(val.tipo_doc+val.numero);
											$("#itofecha_" +can+"_val").text(val.fecha);
											$("#itpmonto_" +can+"_val").text(nformat(val.monto,2));
											$("#itpsaldo_" +can+"_val").text(nformat(val.saldo,2));
											$("#itajustado_"+can+"_val" ).text(nformat(val.ajustado,2));

											$("#itmonto_"+can ).focus(function(){
												var valor = $(this).val();
												if(valor=="" || valor=="0" || valor=="0.0" || valor=="0.00"){
													$(this).val(val.saldo);
													totaliza();
												}
											});
										}
									);
								},
							});
						}
					});
				}
			});

			$("#cliente").autocomplete({
				delay: 600,
				autoFocus: true,
				response: function(event,ui){
					if(ui.content.length == 1){
						ui.item = ui.content[0];
						var ee = $.Event( "keypress", { which: 13 } );
						$(this).data("ui-autocomplete")._trigger("select", ee, ui);
						$(this).autocomplete("close");
					}
				},
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscascli').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#cliente").val("");

									$("#nomcli").val("");
									$("#nomcli_val").text("");

									$("#saldo_val").text("");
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
				select: function( event, ui ) {
					$("#cliente").attr("readonly", "readonly");

					$("#nomcli").val(ui.item.nombre);
					$("#nomcli_val").text(ui.item.nombre);

					$("#cliente").val(ui.item.value);

					setTimeout(function() {  $("#cliente").removeAttr("readonly"); }, 1500);

					var saldo= Number($.ajax({ type: "POST", url: "'.site_url('ajax/ajaxsaldoscli').'", async: false, data: {clipro: ui.item.value } }).responseText);
					$("#saldod").val(roundNumber(saldo,2));
					$("#saldod_val").text(nformat(saldo,2));
					coment();
				}
			});
		});';

		$edit->script($script,'modify');
		$edit->script($script,'create');

		$edit->proveed->label = 'Cliente que cede la deuda';
		$edit->proveed->rule  = 'trim|required|existescli';

		$edit->cliente->label = 'Cliente que asume la deuda';
		$edit->cliente->rule  = 'trim|required|existescli';

		$edit->tipo = new autoUpdateField('tipo','C-C','C-C');

		$this->_dataedit($edit);

	}


	//******************************************************************
	// Cruce Proveedor Proveedor
	//
	function depropro(){

		$this->rapyd->load('dataedit');
		$edit = $this->_decruc();

		$script= '
		$(function() {
			$("#proveed").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscasprv').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									//$("#proveed").val("");

									$("#nombre").val("");
									$("#nombre_val").text("");

									$("#saldo_val").text("");
									truncate();
								}else{
									$.each(data,
										function(i, val){
											sugiere.push( val );
										}
									);
								}
								add(sugiere);
							},
					});
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#proveed").attr("readonly", "readonly");

					$("#nombre").val(ui.item.nombre);
					$("#nombre_val").text(ui.item.nombre);

					$("#proveed").val(ui.item.value);

					//setTimeout(function(){ $("#proveed").removeAttr("readonly"); }, 1500);

					var saldo= Number($.ajax({ type: "POST", url: "'.site_url('ajax/ajaxsaldosprv').'", async: false, data: {clipro: ui.item.value } }).responseText);
					$("#saldoa").val(roundNumber(saldo,2));
					$("#saldoa_val").text(nformat(saldo,2));
					coment();

					var pcont = "<table align=\'center\'>";
					pcont += "<tr><td style=\'font-weight: bold;\'>Fecha inicial: </td><td><input type=\'text\' id=\'mfechad\' name=\'mfechad\' size=\'10\' class=\'input\' value=\''.date('d/m/Y', strtotime( date("Y-m-d"). ' - 2 month')).'\'></td></tr>";
					pcont += "<tr><td style=\'font-weight: bold;\'>Fecha final:   </td><td><input type=\'text\' id=\'mfechah\' name=\'mfechah\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr>";
					pcont += "</table>";
					$.prompt(pcont,{
						title: "<span style=\'font-weight: bold;font-size:1.5em\'>Rango de fecha</span>",
						buttons: { "Aceptar": true, "Cancelar": false },
						loaded: function (e){
							$("#mfechad").datepicker({dateFormat:"dd/mm/yy"});
							$("#mfechah").datepicker({dateFormat:"dd/mm/yy"});
						},
						close: function (e){
							$("#proveed").removeAttr("readonly");
						},
						submit: function(e,v,m,f){
							var datapos="";
							if(v){
								datapos = {"sprv" : ui.item.value, "desde" : $("#mfechad").val() , "hasta" : $("#mfechah").val() };
							}else{
								datapos = {"sprv" : ui.item.value};
							}
							$("#proveed").removeAttr("readonly");

							$.ajax({
								url: "'.site_url('ajax/buscasprm').'",
								dataType: "json",
								type: "POST",
								data: datapos,
								success: function(data){
									truncate();
									$.each(data, function(id, val){
										can=add_itcruc();

										$("#itonumero_"+can ).val(val.tipo_doc+val.numero);
										$("#itofecha_"+can  ).val(val.fecha);
										$("#itpmonto_"+can  ).val(val.monto);
										$("#itpsaldo_"+can  ).val(val.saldo);
										$("#itajustado_"+can).val(val.saldo);
										$("#ittipo_"+can    ).val("ADE");
										$("#itmonto_"+can   ).val("0");

										$("#itonumero_"+can+"_val" ).text(val.tipo_doc+val.numero);
										$("#itofecha_"+can+"_val"  ).text(val.fecha);
										$("#itpmonto_"+can+"_val"  ).text(nformat(val.monto,2));
										$("#itpsaldo_"+can+"_val"  ).text(nformat(val.saldo,2));
										$("#itajustado_"+can+"_val").text(nformat(val.saldo,2));

										$("#itmonto_"+can ).focus(function(){
											var valor = $(this).val();
											if(valor=="" || valor=="0" || valor=="0.0" || valor=="0.00"){
												$(this).val(val.saldo);
												totaliza();
											}
										});
									});
								},
							});
						}
					});

				}
			});

			$("#cliente").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscasprv').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									//$("#cliente").val("");

									$("#nomcli").val("");
									$("#nomcli_val").text("");

									$("#saldo_val").text("");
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
				select: function( event, ui ) {
					$("#cliente").attr("readonly", "readonly");

					$("#nomcli").val(ui.item.nombre);
					$("#nomcli_val").text(ui.item.nombre);

					$("#cliente").val(ui.item.value);

					setTimeout(function() {  $("#cliente").removeAttr("readonly"); }, 1500);

					var saldo= Number($.ajax({ type: "POST", url: "'.site_url('ajax/ajaxsaldosprv').'", async: false, data: {clipro: ui.item.value } }).responseText);
					$("#saldod").val(roundNumber(saldo,2));
					$("#saldod_val").text(nformat(saldo,2));
					coment();
				}
			});
		});';

		$edit->script($script,'modify');
		$edit->script($script,'create');

		$edit->proveed->label = 'Proveedor que cede la deuda';
		$edit->proveed->rule  = 'trim|required|existesprv';

		$edit->cliente->label = 'Proveedor que asume la deuda';
		$edit->cliente->rule  = 'trim|required|existesprv';

		$edit->tipo = new autoUpdateField('tipo','P-P','P-P');

		$this->_dataedit($edit);

	}

	//******************************************************************
	// Cruce Proveedor Cliente
	//
	function deprocli(){
		$this->rapyd->load('dataedit');
		$edit = $this->_decruc();

		$script= '
		$(function() {
			$("#proveed").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscasprv').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:function(data){
							var sugiere = [];
							if(data.length==0){
								//$("#proveed").val("");

								$("#nombre").val("");
								$("#nombre_val").text("");

								$("#saldo_val").text("");
								truncate();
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
				select: function( event, ui ) {
					$("#proveed").attr("readonly", "readonly");

					$("#nombre").val(ui.item.nombre);
					$("#nombre_val").text(ui.item.nombre);

					$("#proveed").val(ui.item.value);

					//setTimeout(function() {  $("#proveed").removeAttr("readonly"); }, 1500);

					var saldo= Number($.ajax({ type: "POST", url: "'.site_url('ajax/ajaxsaldosprv').'", async: false, data: {clipro: ui.item.value } }).responseText);
					$("#saldoa").val(roundNumber(saldo,2));
					$("#saldoa_val").text(nformat(saldo,2));
					coment();

					var pcont = "<table align=\'center\'>";
					pcont += "<tr><td style=\'font-weight: bold;\'>Fecha inicial: </td><td><input type=\'text\' id=\'mfechad\' name=\'mfechad\' size=\'10\' class=\'input\' value=\''.date('d/m/Y', strtotime( date("Y-m-d"). ' - 2 month')).'\'></td></tr>";
					pcont += "<tr><td style=\'font-weight: bold;\'>Fecha final:   </td><td><input type=\'text\' id=\'mfechah\' name=\'mfechah\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr>";
					pcont += "</table>";
					$.prompt(pcont,{
						title: "<span style=\'font-weight: bold;font-size:1.5em\'>Rango de fecha</span>",
						buttons: { "Aceptar": true, "Cancelar": false },
						loaded: function (e){
							$("#mfechad").datepicker({dateFormat:"dd/mm/yy"});
							$("#mfechah").datepicker({dateFormat:"dd/mm/yy"});
						},
						close: function (e){
							$("#proveed").removeAttr("readonly");
						},
						submit: function(e,v,m,f){
							var datapos="";
							if(v){
								datapos = {"sprv" : ui.item.value, "desde" : $("#mfechad").val() , "hasta" : $("#mfechah").val() };
							}else{
								datapos = {"sprv" : ui.item.value};
							}
							$("#proveed").removeAttr("readonly");

							$.ajax({
								url: "'.site_url('ajax/buscasprm').'",
								dataType: "json",
								type: "POST",
								data: datapos,
								success: function(data){
									truncate();
									$.each(data, function(id, val){
										can=add_itcruc();

										$("#itonumero_"+can).val(val.tipo_doc+val.numero);
										$("#itofecha_"+can ).val(val.fecha);
										$("#itpmonto_"+can ).val(val.monto);
										$("#itpsaldo_"+can ).val(val.saldo);
										$("#itajustado_"+can).val(val.saldo);
										$("#ittipo_"+can   ).val("ADE");
										$("#itmonto_"+can  ).val("0");

										$("#itonumero_"+can+"_val").attr("title","Referencia: "+val.numche);
										$("#itonumero_"+can+"_val").text(val.tipo_doc+val.numero);
										$("#itofecha_"+can+"_val" ).text(val.fecha);
										$("#itpmonto_"+can+"_val" ).text(nformat(val.monto,2));
										$("#itpsaldo_"+can+"_val" ).text(nformat(val.saldo,2));
										$("#itajustado_"+can+"_val" ).text(nformat(val.saldo,2));

										$("#itmonto_"+can ).focus(function(){
											var valor = $(this).val();
											if(valor=="" || valor=="0" || valor=="0.0" || valor=="0.00"){
												$(this).val(val.saldo);
												totaliza();
											}
										});
									});
								},
							});
						}
					});

				}
			});

			$("#cliente").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscascli').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success: function(data){
							var sugiere = [];
							if(data.length==0){
								//$("#cliente").val("");

								$("#nomcli").val("");
								$("#nomcli_val").text("");

								$("#saldo_val").text("");
								truncateapa();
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
				select: function( event, ui ) {
					$("#cliente").attr("readonly", "readonly");

					$("#nomcli").val(ui.item.nombre);
					$("#nomcli_val").text(ui.item.nombre);

					$("#cliente").val(ui.item.value);


					$.ajax({
						url: "'.site_url('ajax/buscasmov').'",
						dataType: "json",
						type: "POST",
						data: {"scli" : ui.item.value},
						success: function(data){
								truncateapa();
								$.each(data, function(id, val){
									can=add_itcrucapa();

									$("#itonumero_"+can).val(val.tipo_doc+val.numero);
									$("#itofecha_"+can ).val(val.fecha);
									$("#itpmonto_"+can  ).val(val.monto);
									$("#itpsaldo_"+can  ).val(val.saldo);
									$("#itajustado_"+can).val(val.ajustado);
									$("#ittipo_"+can ).val("APA");
									$("#itmonto_"+can ).val("0");

									$("#itonumero_"+can+"_val").text(val.tipo_doc+val.numero);
									$("#itofecha_"+can+"_val" ).text(val.fecha);
									$("#itpmonto_"+can+"_val" ).text(nformat(val.monto,2));
									$("#itpsaldo_"+can+"_val" ).text(nformat(val.saldo,2));
									$("#itajustado_"+can+"_val" ).text(nformat(val.ajustado,2));

									$("#itmonto_"+can ).focus(function(){
										var monto   = Number($("#monto").val());
										var montoapa= totalizaapa();
										var valor   = $(this).val();
										var aplsaldo= roundNumber(monto-montoapa,2);

										if(aplsaldo>0){
											if(valor=="" || valor=="0" || valor=="0.0" || valor=="0.00"){
												pos=this.name.lastIndexOf("_");
												if(pos>0){
													ind   = this.name.substring(pos+1);
													saldo = Number($("#itpsaldo_"+ind).val());

													if(aplsaldo>saldo){
														$(this).val(saldo);
													}else{
														$(this).val(aplsaldo);
													}
													montoapa=totalizaapa();
													colofdiff();
												}
											}
										}
									});
								});
							},
					});

					setTimeout(function() {  $("#cliente").removeAttr("readonly"); }, 1500);

					var saldo= Number($.ajax({ type: "POST", url: "'.site_url('ajax/ajaxsaldoscli').'", async: false, data: {clipro: ui.item.value } }).responseText);
					$("#saldod").val(roundNumber(saldo,2));
					$("#saldod_val").text(nformat(saldo,2));
					coment();
				}
			});
		});';


		$edit->script($script,'modify');
		$edit->script($script,'create');

		$edit->proveed->label = 'Proveedor que cede la deuda';
		$edit->proveed->rule  = 'trim|required|existesprv';

		$edit->cliente->label = 'Cliente que recibe la deuda';
		$edit->cliente->rule  = 'trim|required|existescli';

		$edit->tipo = new autoUpdateField('tipo','P-C','P-C');

		$this->_dataedit($edit);
	}


	//******************************************************************
	//   Dataedit Todos
	//
	function _decruc(){
		$this->rapyd->load('dataobject','datadetails');

		$do = new DataObject('cruc');
		$do->rel_one_to_many('itcruc', 'itcruc','numero');

		$edit = new DataDetails($this->tits, $do);
		$edit->on_save_redirect=false;

		$edit->post_process('insert', '_post_insert');
		$edit->post_process('update', '_post_update');
		$edit->post_process('delete', '_post_delete');
		$edit->pre_process( 'insert', '_pre_insert' );
		$edit->pre_process( 'update', '_pre_update' );
		$edit->pre_process( 'delete', '_pre_delete' );

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule      = '';
		$edit->numero->size      = 10;
		$edit->numero->maxlength =  8;
		$edit->numero->when      = array('show');

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->size       = 10;
		$edit->fecha->maxlength  =  8;
		$edit->fecha->calendar   = false;
		$edit->fecha->rule       = 'required|chfecha|chfechafut';
		$edit->fecha->insertValue= date('Y-m-d');

		$edit->proveed = new inputField('Proveedor','proveed');
		$edit->proveed->size      =  10;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->type      = 'inputhidden';
		$edit->nombre->rule      = '';
		$edit->nombre->size      = 35;
		$edit->nombre->maxlength = 40;

		$edit->saldoa = new inputField('Saldo Acreedor','saldoa');
		$edit->saldoa->rule      = 'numeric';
		$edit->saldoa->css_class = 'inputnum';
		$edit->saldoa->size      = 10;
		$edit->saldoa->maxlength = 16;
		$edit->saldoa->type      = 'inputhidden';
		$edit->saldoa->insertValue= '0';
		$edit->saldoa->showformat = 'decimal';

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->size      = 10;

		$edit->nomcli = new inputField('Nomcli','nomcli');
		$edit->nomcli->type      = 'inputhidden';
		$edit->nomcli->rule      = '';
		$edit->nomcli->size      = 35;
		$edit->nomcli->maxlength = 40;

		$edit->saldod = new inputField('Saldo Deudor','saldod');
		$edit->saldod->rule      = 'numeric';
		$edit->saldod->css_class = 'inputnum';
		$edit->saldod->size      = 10;
		$edit->saldod->maxlength = 16;
		$edit->saldod->type      = 'inputhidden';
		$edit->saldod->insertValue= '0';
		$edit->saldod->showformat = 'decimal';

		$edit->monto = new inputField('Monto Cruzado','monto');
		$edit->monto->rule       = 'numeric|positive';
		$edit->monto->css_class  = 'inputnum';
		$edit->monto->size       = 12;
		$edit->monto->maxlength  = 16;
		$edit->monto->showformat = 'decimal';
		$edit->monto->type      = 'inputhidden';

		$edit->concept1 = new textareaField('Concepto','concept1');
		$edit->concept1->rule ='trim';
		$edit->concept1->cols = 42;
		$edit->concept1->rows = 2;

		$edit->difcam = new checkboxField('Generar diferencia en Cambio', 'difcam', 'S','N');
		$edit->difcam->insertValue='N';
		$edit->difcam->rule='enum[S,N]';

		//inicio del detalle
		$edit->itonumero = new inputField('Numero','itonumero_<#i#>');
		$edit->itonumero->rule      = 'max_length[10]';
		$edit->itonumero->db_name   = 'onumero';
		$edit->itonumero->type      = 'inputhidden';
		$edit->itonumero->size      = 13;
		$edit->itonumero->maxlength = 10;
		$edit->itonumero->rel_id='itcruc';

		$edit->itofecha = new inputField('Fecha','itofecha_<#i#>');
		//$edit->itofecha->rule     = 'chfecha';
		$edit->itofecha->db_name  = 'ofecha';
		$edit->itofecha->type     = 'inputhidden';
		$edit->itofecha->size     = 10;
		$edit->itofecha->maxlength= 8;
		$edit->itofecha->rel_id='itcruc';

		$edit->itmonto = new inputField('Monto','itmonto_<#i#>');
		$edit->itmonto->rule      = 'max_length[17]|numeric|positive|callback_chsaldo[<#i#>]';
		$edit->itmonto->css_class = 'inputnum';
		$edit->itmonto->db_name   = 'monto';
		$edit->itmonto->rel_id    = 'itcruc';
		$edit->itmonto->size      = 19;
		$edit->itmonto->maxlength = 17;

		$edit->ittipo = new hiddenField('','ittipo_<#i#>');
		$edit->ittipo->db_name  = 'tipo';
		$edit->ittipo->rel_id='itcruc';

		//Campos comodines
		$edit->itpmonto = new inputField('','itpmonto_<#i#>');
		$edit->itpmonto->db_name  = 'pmonto';
		$edit->itpmonto->type     = 'inputhidden';
		$edit->itpmonto->rel_id='itcruc';

		$edit->itpsaldo = new inputField('','itpsaldo_<#i#>');
		$edit->itpsaldo->db_name  = 'psaldo';
		$edit->itpsaldo->type     = 'inputhidden';
		$edit->itpsaldo->rel_id='itcruc';

		$edit->itajustado = new inputField('','itajustado_<#i#>');
		$edit->itajustado->db_name  = 'ajustado';
		$edit->itajustado->type     = 'inputhidden';
		$edit->itajustado->rel_id='itcruc';

		//fin campos comodines, fin del detalle

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		return $edit;
	}


	//******************************************************************
	// Dataedit para todos
	//
	function _dataedit($edit){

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
			$this->load->view('view_cruc', $conten);
		}
	}

	//******************************************************************
	//
	function _pre_insert($do){
		$tipo    = $do->get('tipo');
		$cliente = $do->get('cliente');
		$proveed = $do->get('proveed');
		$fecha   = substr(human_to_dbdate($_POST['fecha']),0,10);
		$difcam  = $this->input->post('difcam');  // Si aplica Dif en cambio
		if(empty($difcam)) $difcam = 'N';
		$tnd = 0;                     // Total para la ND
		$efectos = array();           // Detalle para pasar a la ND por dif
		
		$iultimo = 0;

		$dbcliente = $this->db->escape($cliente);
		$dbproveed = $this->db->escape($proveed);

		if(empty($tipo)){
			return false;
		}

		if($tipo=='C-C' || $tipo=='P-P'){
			if(strtoupper($cliente) == strtoupper($proveed)){
				$do->error_message_ar['pre_ins']='Cruce entre el mismo no es util';
				return false;
			}
		}

		$citcruc=$apatot=$adetot=0;

		$cana = $do->count_rel('itcruc');
		for($i=0;$i<$cana;$i++){
			$onumero = $do->get_rel('itcruc','onumero',       $i);
			$monto   = floatval($do->get_rel('itcruc','monto',$i));
			$ittipo  = $do->get_rel('itcruc','tipo',          $i);
			$itofecha= $do->get_rel('itcruc','ofecha',        $i);

			$ittipo_doc=substr($onumero,0,2);
			$itnumero  =substr($onumero,2);

			$dbittipo_doc= $this->db->escape($ittipo_doc);
			$dbitnumero  = $this->db->escape($itnumero  );
			$dbitofecha  = $this->db->escape($itofecha  );

			// Elimina los que no se guardan
			$do->rel_rm_field('itcruc','psaldo',  $i);
			$do->rel_rm_field('itcruc','pmonto',  $i);
			$do->rel_rm_field('itcruc','ajustado',$i);

			if($monto == 0){
				$do->rel_rm('itcruc',$i);
				continue;
			}

			if($ittipo=='APA'){
				$apatot += $monto;
			}else{
				$adetot += $monto;
			}

			if($tipo=='C-C' || $tipo=='C-P'){
				if($ittipo=='ADE'){
					$adech=trim($this->datasis->dameval("SELECT cod_cli FROM smov WHERE tipo_doc=${dbittipo_doc} AND numero=${dbitnumero} AND fecha=${dbitofecha} AND cod_cli=${dbproveed}" ));
					if(strtoupper($proveed) != strtoupper($adech)){
						$do->error_message_ar['pre_ins']='El efecto '.$onumero.' no pertenece al deudor '.$proveed;
						return false;
					}
				}
				if($ittipo=='APA'){
					$adech=trim($this->datasis->dameval("SELECT cod_prv FROM sprm WHERE tipo_doc=${dbittipo_doc} AND numero=${dbitnumero} AND fecha=${dbitofecha} AND cod_prv=${dbcliente}"));
					if(strtoupper($cliente) != strtoupper($adech)){
						$do->error_message_ar['pre_ins']='El efecto '.$onumero.' no pertenece al acreedor '.$cliente;
						return false;
					}
				}

				if ($difcam == 'S'){
					//die($ittipo.' == ADE && '.$monto.' > 0');
					if($ittipo == 'ADE' && $monto > 0){
						$mSQL    = "SELECT id FROM smov WHERE tipo_doc='".substr($onumero,0,2)."' AND numero='".substr($onumero,2)."' AND cod_cli=${dbproveed}";
						$idsmov  = $this->datasis->dameval($mSQL);
						$razon   = $this->datasis->razoncli($idsmov);
						$tnd    += round($monto*$razon,2) - $monto;
						$efectos[] = array('idsmov'=>$idsmov, 'preabono'=>$monto );
					}
				}

			}elseif($tipo=='P-P' || $tipo=='P-C'){

				if($ittipo=='ADE'){
					$adech=trim($this->datasis->dameval("SELECT cod_prv FROM sprm WHERE tipo_doc=${dbittipo_doc} AND numero=${dbitnumero} AND fecha=${dbitofecha} AND cod_prv=${dbproveed} "));
					if(strtoupper($proveed) != strtoupper($adech)){
						$do->error_message_ar['pre_ins']='El efecto '.$onumero.' no pertenece al acreedor '.$proveed;
						return false;
					}
				}
				if($ittipo=='APA'){
					$adech=trim($this->datasis->dameval("SELECT cod_cli FROM smov WHERE tipo_doc=${dbittipo_doc} AND numero=${dbitnumero} AND fecha=${dbitofecha} AND cod_cli=${dbcliente}"));
					if(strtoupper($cliente) != strtoupper($adech)){
						$do->error_message_ar['pre_ins']='El efecto '.$onumero.' no pertenece al deudor '.$cliente;
						return false;
					}
				}
			}

			$citcruc++;
		}

		if($citcruc==0){
			$do->error_message_ar['pre_ins']='No selecciono efectos para cruzar';
			return false;
		}

		$this->_apatot = $apatot;
		$this->_adetot = $adetot;

		if($tipo=='C-P' || $tipo=='P-C'){
			$dife = round($apatot - $adetot,2);
			if($apatot>0){
				if($dife <> 0){
					$do->error_message_ar['pre_ins']='El monto adeudado no coincide con el monto acreedor '.$apatot.' != '.$adetot;
					return false;
				}
			}
		}
		$do->set('monto',round($adetot,2));

		$numero = 'C'.substr($this->datasis->fprox_numero('ncruc'),1);
		$trans  = $this->datasis->fprox_numero('ntransa');

		$do->set('transac',$trans );
		$do->set('numero' ,$numero);

		// Crea la ND por diferencia en cambio
		if ( $tnd > 0 ){
			$idnd = $this->datasis->creand($proveed, $fecha, $tnd, $numero, $trans, $efectos );

			// Agrega la ND al detalle del cruce
			$otin = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$idnd);

			$do->set_rel('itcruc', 'onumero',  $otin['tipo_doc'].$otin['numero'], $iultimo);
			$do->set_rel('itcruc', 'ofecha',   $otin['fecha'],                    $iultimo);
			$do->set_rel('itcruc', 'ajustado', 0,                                 $iultimo);
			$do->set_rel('itcruc', 'monto',    $otin['monto'],                    $iultimo);
			$do->set_rel('itcruc', 'tipo',     'ADE',                             $iultimo);

			$do->set('monto',round($adetot,2)+$otin['monto']);

		}

		$cana = $do->count_rel('itcruc');
		for($i=0;$i<$cana;$i++){
			$monto   = floatval($do->get_rel('itcruc','monto',$i));
			// Elimina los que no se guardan
			$do->rel_rm_field('itcruc','psaldo',  $i);
			$do->rel_rm_field('itcruc','pmonto',  $i);
			$do->rel_rm_field('itcruc','ajustado',$i);
			if($monto <= 0){
				$do->rel_rm('itcruc',$i);
			}
		}

		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='Los cruces no se pueden editar, debe borrarlos y volverlos a procesar';
		return false;
	}

	function _pre_delete($do){
		$tipo      = $do->get('tipo');
		$transac   = $do->get('transac');
		$dbtransac = $this->db->escape($transac);
		$recibe    = $this->db->escape($do->get('cliente'));
		$envia     = $this->db->escape($do->get('proveed'));

		if($this->datasis->traevalor('CPLAESTRICTO') <> 'N'){
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM casi WHERE comprob=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='El efecto ya esta en contabilidad, no puede ser modificado ni eliminado (Asiento '.$transac.').';
				return false;
			}
		}

		$apatot=$adetot=0;
		$cana = $do->count_rel('itcruc');
		for($i=0;$i<$cana;$i++){
			$monto  = floatval($do->get_rel('itcruc','monto',$i));
			$ittipo = $do->get_rel('itcruc','tipo',$i);

			if($ittipo=='APA'){
				$apatot += $monto;
			}else{
				$adetot += $monto;
			}
		}

		if($tipo == 'P-C'){
			$abonos=floatval($this->datasis->dameval("SELECT abonos-${apatot} AS sal FROM smov WHERE tipo_doc='NC' AND transac=${dbtransac}"));
		}elseif($tipo == 'C-P'){
			$abonos=floatval($this->datasis->dameval("SELECT abonos-${apatot} AS sal FROM sprm WHERE tipo_doc='NC' AND transac=${dbtransac}"));
		}elseif($tipo == 'C-C'){
			$abonos=floatval($this->datasis->dameval("SELECT abonos FROM smov WHERE tipo_doc='ND' AND cod_cli=${recibe} AND transac=${dbtransac}"));
		}elseif($tipo == 'P-P'){
			$abonos=floatval($this->datasis->dameval("SELECT abonos FROM sprm WHERE tipo_doc='ND' AND transac=${dbtransac}"));
		}else{
			$do->error_message_ar['pre_del']='El cruce no se puede anular';
			return false;
		}
		if($abonos>0){
			$do->error_message_ar['pre_del']='El cruce tiene efectos aplicados';
			return false;
		}

		return true;
	}

	//******************************************************************
	// Post Insert
	function _post_insert($do){
		$primary = implode(',',$do->pk);
		
		$tipo      = $do->get('tipo');
		$cliente   = $do->get('cliente');
		$proveed   = $do->get('proveed');
		$numero    = $do->get('numero');
		$difcam    = $do->get('difcam');
		$dbcliente = $this->db->escape($cliente);
		$dbproveed = $this->db->escape($proveed);
		$tnd       = 0;

		if($tipo == 'P-C'){
			// PROVEEDOR ----> CLIENTE
			//$mNUMERO = $this->datasis->fprox_numero('nccli');
			$mNUMERO = 'C'.str_pad(substr($do->get('numero'),(-1)*($this->datasis->long-1)), $this->datasis->long-1, '0', STR_PAD_LEFT);
			$data = array();
			$data['cod_cli']  = $cliente;
			$data['nombre']   = $do->get('nomcli');
			$data['tipo_doc'] = 'NC';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $do->get('fecha');
			$data['monto']    = $do->get('monto');
			$data['abonos']   = $this->_apatot;       //$do->get('monto');
			$data['impuesto'] = 0;
			$data['vence']    = $do->get('fecha');
			$data['observa1'] = $do->get('concept1');
			//$data['observa2'] = $do->get('concept2');
			$data['tipo_ref'] = 'CR';
			$data['num_ref']  = $do->get('numero');
			$data['codigo']   = 'NOCON';               //  CAMBIO # DE NC

			$data['estampa']  = $do->get('estampa');
			$data['hora']     = $do->get('hora');
			$data['transac']  = $do->get('transac');
			$data['usuario']  = $do->get('usuario');

			$this->db->insert('smov', $data);

			// DEBE ABONAR A DESDE
			if($this->_apatot>0){
				$cana = $do->count_rel('itcruc');
				for( $i = 0; $i < $cana; $i++ ){
					$onumero = $do->get_rel('itcruc', 'onumero', $i);
					$montoit = $do->get_rel('itcruc', 'monto',   $i);
					$fechait = $do->get_rel('itcruc', 'ofecha',  $i);
					$tipoit  = $do->get_rel('itcruc', 'tipo',    $i);

					if($tipoit == 'APA'){
						$dbfechait=$this->db->escape($fechait);
						$mSQL = "UPDATE smov SET abonos=abonos+".$montoit." WHERE tipo_doc='".substr($onumero,0,2)."'
								AND numero='".substr($onumero,2)."'
								AND fecha=${dbfechait} AND cod_cli=${dbcliente}";
						$this->db->query($mSQL);
					}
				}
			}

			//$mNUMERO = $this->datasis->fprox_numero('num_nc');

			$data = array();
			$data['cod_prv']  = $proveed;
			$data['nombre']   = $do->get('nombre');
			$data['tipo_doc'] = 'NC';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $do->get('fecha');
			$data['monto']    = $do->get('monto');
			$data['impuesto'] = 0;
			$data['abonos']   = $do->get('monto');
			$data['vence']    = $do->get('fecha');
			$data['observa1'] = $do->get('concept1');
			//$data['observa2'] = $do->get('concept2');
			$data['tipo_ref'] = 'CR';
			$data['num_ref']  = $do->get('numero');

			$data['estampa'] = $do->get('estampa');
			$data['hora']    = $do->get('hora');
			$data['transac'] = $do->get('transac');
			$data['usuario'] = $do->get('usuario');

			$this->db->insert('sprm', $data);

			// DEBE ABONAR A DESDE
			$cana = $do->count_rel('itcruc');
			for( $i = 0; $i < $cana; $i++ ){
				$onumero = $do->get_rel('itcruc', 'onumero', $i);
				$montoit = $do->get_rel('itcruc', 'monto',   $i);
				$fechait = $do->get_rel('itcruc', 'ofecha',  $i);
				$tipoit  = $do->get_rel('itcruc', 'tipo',    $i);

				if($tipoit == 'ADE'){
					$mSQL = "UPDATE sprm SET abonos=abonos+".$montoit." WHERE tipo_doc='".substr($onumero,0,2)."'
					         AND numero='".substr($onumero,2)."'
					         AND cod_prv=${dbproveed}";
					$this->db->query($mSQL);
				}
			}

		}elseif($tipo == 'C-P'){
			// CLIENTE ----> PROVEEDOR
			//$mNUMERO = $this->datasis->fprox_numero('num_nc');
			$mNUMERO = 'C'.str_pad(substr($do->get('numero'),(-1)*($this->datasis->long-1)), $this->datasis->long-1, '0', STR_PAD_LEFT);

			$data['cod_prv']  = $cliente;
			$data['nombre']   = $do->get('nomcli');
			$data['tipo_doc'] = 'NC';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $do->get('fecha');
			$data['monto']    = $do->get('monto');
			$data['impuesto'] = 0;
			$data['abonos']   = $this->_apatot;
			$data['vence']    = $do->get('fecha');
			$data['observa1'] = $do->get('concept1');
			//$data['observa2'] = $do->get('concept2');
			$data['tipo_ref'] = 'CR';
			$data['num_ref']  = $do->get('numero');

			$data['estampa'] = $do->get('estampa');
			$data['hora']    = $do->get('hora');
			$data['transac'] = $do->get('transac');
			$data['usuario'] = $do->get('usuario');

			$this->db->insert('sprm', $data);


			// DEBE ABONAR A DESDE
			if($this->_apatot>0){
				$cana = $do->count_rel('itcruc');
				for( $i = 0; $i < $cana; $i++ ){
					$onumero = $do->get_rel('itcruc', 'onumero', $i);
					$montoit = $do->get_rel('itcruc', 'monto',   $i);
					$fechait = $do->get_rel('itcruc', 'ofecha',  $i);
					$tipoit  = $do->get_rel('itcruc', 'tipo',    $i);
					if($tipoit == 'APA'){
						$mSQL = "UPDATE sprm SET abonos=abonos+".$montoit." WHERE tipo_doc='".substr($onumero,0,2)."'
								AND numero='".substr($onumero,2)."'
								AND cod_prv=${dbcliente}";
						$this->db->query($mSQL);
					}
				}
			}

			//$mNUMERO = $this->datasis->fprox_numero('nccli');
			$data = array();
			$data['cod_cli']  = $proveed;
			$data['nombre']   = $do->get('nombre');
			$data['tipo_doc'] = 'NC';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $do->get('fecha');
			$data['monto']    = $do->get('monto');
			$data['abonos']   = $do->get('monto');
			$data['impuesto'] = 0;
			$data['vence']    = $do->get('fecha');
			$data['observa1'] = $do->get('concept1');
			//$data['observa2'] = $do->get('concept2');
			$data['tipo_ref'] = 'CR';
			$data['num_ref']  = $do->get('numero');
			$data['codigo']   = 'NOCON';                    //  CAMBIO # DE NC

			$data['estampa']  = $do->get('estampa');
			$data['hora']     = $do->get('hora');
			$data['transac']  = $do->get('transac');
			$data['usuario']  = $do->get('usuario');

			$this->db->insert('smov', $data);

			// DEBE ABONAR A DESDE
			$cana = $do->count_rel('itcruc');
			for( $i = 0; $i < $cana; $i++ ){
				$onumero = $do->get_rel('itcruc', 'onumero', $i);
				$montoit = $do->get_rel('itcruc', 'monto'  , $i);
				$fechait = $do->get_rel('itcruc', 'ofecha' , $i);
				$tipoit  = $do->get_rel('itcruc', 'tipo'   , $i);

				if($tipoit == 'ADE'){
					$mSQL = "UPDATE smov SET abonos=abonos+".$montoit." WHERE tipo_doc='".substr($onumero,0,2)."'
					         AND numero='".substr($onumero,2)."'
					         AND cod_cli=${dbproveed}";
					$this->db->query($mSQL);
				}
			}

		}elseif($tipo == 'C-C'){
			// CLIENTE ----> CLIENTE
			//$mNUMERO = $this->datasis->fprox_numero('nccli');

			$cana = $do->count_rel('itcruc');
			for( $i = 0; $i < $cana; $i++ ){
				$onumero = $do->get_rel('itcruc', 'onumero', $i);
				$montoit = $do->get_rel('itcruc', 'monto',   $i);
				$fechait = $do->get_rel('itcruc', 'ofecha',  $i);
				$tipoit  = $do->get_rel('itcruc', 'tipo',    $i);
				$mSQL    = "SELECT id FROM smov WHERE tipo_doc='".substr($onumero,0,2)."' AND numero='".substr($onumero,2)."' AND cod_cli=${dbproveed}";
				$idsmov  = $this->datasis->dameval($mSQL);

				if($tipoit == 'ADE'){
					$mSQL = "UPDATE smov SET abonos=abonos+".$montoit." WHERE tipo_doc='".substr($onumero,0,2)."'
					         AND numero='".substr($onumero,2)."'
					         AND cod_cli=${dbproveed}";

					$this->db->query($mSQL);
				}
			}
			
			$mNUMERO = 'C'.str_pad(substr($do->get('numero'),(-1)*($this->datasis->long-1)), $this->datasis->long-1, '0', STR_PAD_LEFT);
			$data = array();
			$data['cod_cli']  = $proveed;
			$data['nombre']   = $do->get('nombre');
			$data['tipo_doc'] = 'NC';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $do->get('fecha');
			$data['monto']    = $do->get('monto');
			$data['abonos']   = $do->get('monto');
			$data['impuesto'] = 0;
			$data['vence']    = $do->get('fecha');
			$data['observa1'] = $do->get('concept1');
			//$data['observa2'] = $do->get('concept2');
			$data['tipo_ref'] = 'CR';
			$data['num_ref']  = $do->get('numero');
			$data['codigo']   = 'NOCON';                    //  CAMBIO # DE NC

			$data['estampa']  = $do->get('estampa');
			$data['hora']     = $do->get('hora');
			$data['transac']  = $do->get('transac');
			$data['usuario']  = $do->get('usuario');

			$this->db->insert('smov', $data);

			//$mNUMERO = $this->datasis->fprox_numero('ndcli');
			$data = array();

			$data['cod_cli']  = $cliente;
			$data['nombre']   = $do->get('nomcli');
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $do->get('fecha');
			$data['monto']    = $do->get('monto');
			$data['abonos']   = 0;
			$data['vence']    = $do->get('fecha');
			$data['observa1'] = $do->get('concept1');
			$data['observa2'] = $do->get('concept1');
			$data['impuesto'] = 0;
			$data['tipo_ref'] = 'CR';
			$data['num_ref']  = $do->get('numero');
			$data['codigo']   = 'NOCON';                    //  CAMBIO # DE NC

			$data['estampa']  = $do->get('estampa');
			$data['hora']     = $do->get('hora');
			$data['transac']  = $do->get('transac');
			$data['usuario']  = $do->get('usuario');

			$this->db->insert('smov', $data);

		}elseif($tipo == 'P-P'){
			// PROVEEDOR ----> PROVEEDOR
			// $mNUMERO = $this->datasis->fprox_numero('num_nc');

			$mNUMERO = 'C'.str_pad(substr($do->get('numero'),(-1)*($this->datasis->long-1)), $this->datasis->long-1, '0', STR_PAD_LEFT);
			$data['cod_prv']  = $proveed;
			$data['nombre']   = $do->get('nombre');
			$data['tipo_doc'] = 'NC';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $do->get('fecha');
			$data['monto']    = $do->get('monto');
			$data['impuesto'] = 0;
			$data['abonos']   = $do->get('monto');
			$data['vence']    = $do->get('fecha');
			$data['observa1'] = $do->get('concept1');
			//$data['observa2'] = $do->get('concept2');
			$data['tipo_ref'] = 'CR';
			$data['num_ref']  = $do->get('numero');

			$data['estampa']  = $do->get('estampa');
			$data['hora']     = $do->get('hora');
			$data['transac']  = $do->get('transac');
			$data['usuario']  = $do->get('usuario');

			$this->db->insert('sprm', $data);

			// DEBE ABONAR A DESDE
			$cana = $do->count_rel('itcruc');
			for($i=0; $i < $cana; $i++){
				$onumero = $do->get_rel('itcruc', 'onumero', $i);
				$montoit = $do->get_rel('itcruc', 'monto',   $i);
				$fechait = $do->get_rel('itcruc', 'ofecha',  $i);
				$tipoit  = $do->get_rel('itcruc', 'tipo',    $i);
				if($tipoit == 'ADE'){
					$mSQL = "UPDATE sprm SET abonos=abonos+".$montoit." WHERE tipo_doc='".substr($onumero,0,2)."'
					         AND numero='".substr($onumero,2,8)."'
					         AND cod_prv=${dbproveed}";
					$this->db->query($mSQL);
				}
			}


			//$mNUMERO = $this->datasis->fprox_numero('num_nd');
			$data = array();
			$data['cod_prv']  = $cliente;
			$data['nombre']   = $do->get('nomcli');
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $mNUMERO;
			$data['fecha']    = $do->get('fecha');
			$data['monto']    = $do->get('monto');
			$data['impuesto'] = 0;
			$data['abonos']   = 0;
			$data['vence']    = $do->get('fecha');
			$data['observa1'] = $do->get('concept1');
			//$data['observa2'] = $do->get('concept2');
			$data['tipo_ref'] = 'CR';
			$data['num_ref']  = $do->get('numero');

			$data['estampa'] = $do->get('estampa');
			$data['hora']    = $do->get('hora');
			$data['transac'] = $do->get('transac');
			$data['usuario'] = $do->get('usuario');

			$this->db->insert('sprm', $data);
		}

		$transac = $do->get('transac');
		$monto   = $do->get('monto');
		logusu($do->table,"Cruce de cuenta ${numero} CREADO, Tipo: ${tipo}, Cli.: ${cliente}, Prov.: ${proveed}, Transac: ${transac}, Monto: ${monto}");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		$numero  = $do->get('numero');
		logusu($do->table,"Cruce de cuenta ${numero} MODIFICADO");
	}

	function _post_delete($do){
		$primary = implode(',',$do->pk);
		$numero  = $do->get('numero');
		$tipo    = $do->get('tipo');
		$transac = $do->get('transac');
		$cliente = $do->get('cliente');
		$proveed = $do->get('proveed');
		$monto   = $do->get('monto');
		$dbcliente=$this->db->escape($cliente);
		$dbproveed=$this->db->escape($proveed);

		if($tipo == 'P-C'){
			// PROVEEDOR ----> CLIENTE
			$w = array(
				'transac' =>$transac,
				'tipo_doc'=>'NC',
				'cod_cli' =>$cliente
			);
			$this->db->where($w);
			$this->db->delete('smov');

			$cana = $do->count_rel('itcruc');
			for( $i = 0; $i < $cana; $i++ ){
				$onumero   = $do->get_rel('itcruc', 'onumero', $i);
				$montoit   = floatval($do->get_rel('itcruc', 'monto',   $i));
				$fechait   = $do->get_rel('itcruc', 'ofecha',  $i);
				$tipoit    = $do->get_rel('itcruc', 'tipo',    $i);
				$dbfechait = $this->db->escape($fechait);

				if($tipoit == 'APA'){
					$mSQL = "UPDATE smov SET abonos=abonos-${montoit} WHERE tipo_doc='".substr($onumero,0,2)."'
					         AND numero='".substr($onumero,2,8)."'
					         AND fecha=${dbfechait} AND cod_cli=${dbcliente}";
					$this->db->query($mSQL);
				}
			}

			$w = array(
				'transac' =>$transac,
				'tipo_doc'=>'NC',
				'cod_prv' =>$proveed
			);
			$this->db->where($w);
			$this->db->delete('sprm');

			$cana = $do->count_rel('itcruc');
			for( $i = 0; $i < $cana; $i++ ){
				$onumero = $do->get_rel('itcruc', 'onumero', $i);
				$montoit = floatval($do->get_rel('itcruc', 'monto',   $i));
				$fechait = $do->get_rel('itcruc', 'ofecha',  $i);
				$tipoit  = $do->get_rel('itcruc', 'tipo',    $i);

				if($tipoit == 'ADE'){
					$mSQL = "UPDATE sprm SET abonos=abonos-${montoit} WHERE tipo_doc='".substr($onumero,0,2)."'
					         AND numero='".substr($onumero,2,8)."'
					         AND cod_prv=${dbproveed}";
					$this->db->query($mSQL);
				}
			}

		}elseif($tipo == 'C-P'){
			// CLIENTE ----> PROVEEDOR

			$w = array(
				'transac' =>$transac,
				'tipo_doc'=>'NC',
				'cod_prv' =>$cliente
			);
			$this->db->where($w);
			$this->db->delete('sprm');

			// DEBE ABONAR A DESDE
			$cana = $do->count_rel('itcruc');
			for( $i = 0; $i < $cana; $i++ ){
				$onumero = $do->get_rel('itcruc', 'onumero', $i);
				$montoit = floatval($do->get_rel('itcruc', 'monto',   $i));
				$fechait = $do->get_rel('itcruc', 'ofecha',  $i);
				$tipoit  = $do->get_rel('itcruc', 'tipo',    $i);
				if($tipoit == 'APA'){
					$mSQL = "UPDATE sprm SET abonos=abonos-".$montoit." WHERE tipo_doc='".substr($onumero,0,2)."'
					         AND numero='".substr($onumero,2,8)."'
					         AND cod_prv=${dbcliente}";
					$this->db->query($mSQL);
				}
			}

			$w = array(
				'transac' =>$transac,
				'tipo_doc'=>'NC',
				'cod_cli' =>$proveed
			);
			$this->db->where($w);
			$this->db->delete('smov');

			// DEBE ABONAR A DESDE
			$cana = $do->count_rel('itcruc');
			for( $i = 0; $i < $cana; $i++ ){
				$onumero = $do->get_rel('itcruc', 'onumero', $i);
				$montoit = floatval($do->get_rel('itcruc', 'monto',   $i));
				$fechait = $do->get_rel('itcruc', 'ofecha',  $i);
				$tipoit  = $do->get_rel('itcruc', 'tipo',    $i);

				if($tipoit == 'ADE'){
					$mSQL = "UPDATE smov SET abonos=abonos-${montoit} WHERE tipo_doc='".substr($onumero,0,2)."'
					         AND numero='".substr($onumero,2,8)."'
					         AND cod_cli=${dbproveed}";
					$this->db->query($mSQL);
				}
			}

		}elseif($tipo == 'C-C'){
			// CLIENTE ----> CLIENTE

			$w = array(
				'transac' =>$transac,
				'tipo_doc'=>'NC',
				'cod_cli' =>$proveed
			);
			$this->db->where($w);
			$this->db->delete('smov');

			// DEBE ABONAR A DESDE
			$cana = $do->count_rel('itcruc');
			for( $i = 0; $i < $cana; $i++ ){
				$onumero = $do->get_rel('itcruc', 'onumero', $i);
				$montoit = floatval($do->get_rel('itcruc', 'monto',   $i));
				$fechait = $do->get_rel('itcruc', 'ofecha',  $i);
				$tipoit  = $do->get_rel('itcruc', 'tipo',    $i);

				if($tipoit == 'ADE'){
					$mSQL = "UPDATE smov SET abonos=abonos-${montoit} WHERE tipo_doc='".substr($onumero,0,2)."'
					         AND numero='".substr($onumero,2,8)."'
					         AND cod_cli=${dbproveed}";

					$this->db->query($mSQL);
				}
			}

			$w = array(
				'transac' =>$transac,
				'tipo_doc'=>'ND',
				'cod_cli' =>$cliente
			);
			$this->db->where($w);
			$this->db->delete('smov');

			$data = array();

		}elseif($tipo == 'P-P'){
			// PROVEEDOR ----> PROVEEDOR

			$w = array(
				'transac' =>$transac,
				'tipo_doc'=>'NC',
				'cod_prv' =>$proveed
			);
			$this->db->where($w);
			$this->db->delete('sprm');

			// DEBE ABONAR A DESDE
			$cana = $do->count_rel('itcruc');
			for($i=0; $i < $cana; $i++){
				$onumero = $do->get_rel('itcruc', 'onumero', $i);
				$montoit = floatval($do->get_rel('itcruc', 'monto',   $i));
				$fechait = $do->get_rel('itcruc', 'ofecha',  $i);
				$tipoit  = $do->get_rel('itcruc', 'tipo',    $i);
				if($tipoit == 'ADE'){
					$mSQL = "UPDATE sprm SET abonos=abonos-${montoit} WHERE tipo_doc='".substr($onumero,0,2)."'
					         AND numero='".substr($onumero,2,8)."'
					         AND cod_prv=${dbproveed}";
					$this->db->query($mSQL);
				}
			}

			$w = array(
				'transac' =>$transac,
				'tipo_doc'=>'ND',
				'cod_prv' =>$cliente
			);
			$this->db->where($w);
			$this->db->delete('sprm');
		}

		logusu($do->table,"Cruce de cuenta ${numero} ELIMINADO, Tipo: ${tipo}, Cli.: ${cliente}, Prov.: ${proveed}, Transac: ${transac}, Monto: ${monto}");
	}

	//******************************************************************
	//Genera ND por diferencia en cambio
	function creand($cliente, $fecha, $tnd, $ncruc, $transac, $efectos){
		$idnd = 0;
		if( $tnd > 0 ){
			$botrcod   = 'DFCAC';
			$dbbotrcod = $this->db->escape($botrcod);
			$botrdes   = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
			$dbcliente = $this->db->escape($cliente);
			$scli      = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$dbcliente);
			
			$ndnumero  = $this->datasis->fprox_numero('ndcli');
			$fcvend    = $scli['vendedor'];
			$itotin    = array();
			$impuesto  = 0;
			$exento    = 0;
			$tasa      = 0;
			$reducida  = 0;
			$sobretasa = 0;
			$montasa   = 0;
			$monredu   = 0;
			$monadic   = 0;
			$monto     = 0;
			foreach( $efectos AS $deta ){
				$razon      = $this->datasis->razoncli($deta['idsmov']);
				$smov       = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$deta['idsmov']);
				$rz         = $deta['preabono']/$smov['monto'];
				$impuesto  += round($razon*$smov['impuesto'] *$rz,2) - round($smov['impuesto'] *$rz,2);
				$exento    += round($razon*$smov['exento']   *$rz,2) - round($smov['exento']   *$rz,2);
				$tasa      += round($razon*$smov['tasa']     *$rz,2) - round($smov['tasa']     *$rz,2);
				$reducida  += round($razon*$smov['reducida'] *$rz,2) - round($smov['reducida'] *$rz,2);
				$sobretasa += round($razon*$smov['sobretasa']*$rz,2) - round($smov['sobretasa']*$rz,2);
				$montasa   += round($razon*$smov['montasa']  *$rz,2) - round($smov['montasa']  *$rz,2);
				$monredu   += round($razon*$smov['monredu']  *$rz,2) - round($smov['monredu']  *$rz,2);
				$monadic   += round($razon*$smov['monadic']  *$rz,2) - round($smov['monadic']  *$rz,2);
			} 
		
			$data=array();
			$data['cod_cli']   = $scli['cliente'];
			$data['nombre']    = $scli['nombre'];
			$data['dire1']     = $scli['dire11'];
			$data['dire2']     = $scli['dire12'];
			$data['tipo_doc']  = 'ND';
			$data['numero']    = $ndnumero;
			$data['fecha']     = $fecha;
			$data['monto']     = $tnd;
			$data['impuesto']  = $impuesto;
			$data['abonos']    = 0; //$tnd;
			$data['vence']     = $fecha;
			$data['tipo_ref']  = 'CR';
			$data['num_ref']   = $ncruc;
			$data['vendedor']  = $scli['vendedor'];
			$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA: '.$smov['tipo_doc'].$smov['numero'];
			$data['observa2']  = '';
			$data['fecha_op']  = date('Y-m-d');
			$data['transac']   = $transac;
			$data['usuario']   = $this->session->userdata('usuario');
			$data['estampa']   = date('Ymd');
			$data['hora']      = date('H:i:s');
			$data['codigo']    = $botrcod;
			$data['descrip']   = $botrdes;
		
			$data['exento']    = $exento;
			$data['tasa']      = $tasa;
			$data['reducida']  = $reducida;
			$data['sobretasa'] = $sobretasa;
			$data['montasa']   = $montasa;
			$data['monredu']   = $monredu;
			$data['monadic']   = $monadic;
			$data['reduiva']   = 0;
			$data['rebamonto'] = 0;
		
			$mSQL = $this->db->insert_string('smov', $data);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'ccli'); }
			$idnd = $this->db->insert_id();
		
			$data=array();
			$data['tipo_doc']  = 'ND';
			$data['numero']    = $ndnumero;
			$data['fecha']     = $fecha;
			$data['orden']     = '';
			$data['cod_cli']   = $scli['cliente'];
			$data['rifci']     = $scli['rifci'];
			$data['nombre']    = $scli['nombre'];
			$data['direc']     = $scli['dire11'];
			$data['dire1']     = $scli['dire12'];
			$data['totals']    = $tnd - $impuesto;
			$data['iva']       = $impuesto;
			$data['totalg']    = $tnd;
			$data['vence']     = $fecha;
			$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA '.$smov['tipo_doc'].$smov['numero'];
			$data['observa2']  = '';
			$data['transac']   = $transac;
			$data['usuario']   = $this->session->userdata('usuario');
			$data['estampa']   = date('Ymd');
			$data['hora']      = date('H:i:s');
			$data['nfiscal']   = '';
			$data['maqfiscal'] = '';
			$data['afecta']    = $smov['numero'];
			$data['fafecta']   = $smov['fecha'];
			$data['montasa']   = $montasa;
			$data['monredu']   = $monredu;
			$data['monadic']   = $monadic;
			$data['tasa']      = $tasa;
			$data['reducida']  = $reducida;
			$data['sobretasa'] = $sobretasa;
			$data['exento']    = $exento;
			$data['sucu']      = $this->secu->getsucursal();
			$data['depto']     = '';
			$data['libro']     = 'S';
			$data['reduiva']   = 0;
			$data['rebamonto'] = 0;
		
			$mSQL = $this->db->insert_string('otin', $data);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'ccli'); }

		
			$data=array();
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $ndnumero;
			$data['codigo']   = $botrcod;
			$data['descrip']  = $botrdes;
		
			$data['transac']   = $transac;
			$data['usuario']   = $this->session->userdata('usuario');
			$data['estampa']   = date('Ymd');
			$data['hora']      = date('H:i:s');
		
			$data['cantidad'] = 1;
			$data['larga']    = 'DIFERENCIA EN CAMBIO '.$smov['tipo_doc'].$smov['numero'];
			if($montasa>0){
				$data['precio']   = $montasa;
				$data['impuesto'] = $tasa;
				$data['importe']  = $montasa+$tasa;
			
				$mSQL = $this->db->insert_string('itotin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
			}
		
			// Divide segun el IVA
			if($monadic>0){
				$data['precio']   = $monadic;
				$data['impuesto'] = $adicional;
				$data['importe']  = $monadic+$adicional;
				$mSQL = $this->db->insert_string('itotin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
			}
		
			if($monredu>0){
				$data['precio']   = $monredu;
				$data['impuesto'] = $educida;
				$data['importe']  = $monredu+$educida;
				$mSQL = $this->db->insert_string('itotin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
			}
		
			if($exento>0){
				$data['precio']   = $exento;
				$data['impuesto'] = 0;
				$data['importe']  = $exento;
				$mSQL = $this->db->insert_string('itotin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
			}
		}
		return $idnd;
	}


	function instalar(){

		if(!$this->datasis->iscampo('cruc','id')){
			$this->db->simple_query('ALTER TABLE cruc DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE cruc ADD UNIQUE INDEX numero (numero)');
			$this->db->simple_query('ALTER TABLE cruc ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}
		$campos=$this->db->list_fields('cruc');
		if(!in_array('difcam',  $campos)) $this->db->query('ALTER TABLE cruc ADD COLUMN difcam VARCHAR(1) NULL DEFAULT "N"');

		$campos=$this->db->list_fields('itcruc');
		if(!in_array('ajustado',  $campos)) $this->db->query('ALTER TABLE itcruc ADD COLUMN ajustado DECIMAL(15,2) NULL DEFAULT "0"');


	}
}
