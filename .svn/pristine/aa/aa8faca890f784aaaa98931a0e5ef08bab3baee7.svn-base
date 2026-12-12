<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Reclp extends Controller {
	var $mModulo = 'RECLP';
	var $titp    = 'Reclamos a Proveedores';
	var $tits    = 'Reclamos a Proveedores';
	var $url     = 'compras/reclp/';

	function Reclp(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'RECLP', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'240','titulo'=>'Reclamos','mensaje'=>'Reclamos a Proveedroes','panel'=>'TRANSACCIONES','ejecutar'=>'compras/reclp','target'=>'popu','visible'=>'S','pertenece'=>'2','ancho'=>1000,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$grid->setHeight('185');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('190');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array("id"=>"imprime", "img"=>"assets/default/images/print.png","alt" => 'Reimprimir', "label"=>"Reimprimir Documento"));
		$grid->wbotonadd(array("id"=>"motivos",  "img"=>"images/rendicion.jpg","alt" => 'Motivo de devolucion', "label"=>"Motivos Desv."));

		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = "radicional", $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['script']       = script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('RECLP', 'JQ');
		$param['otros']        = $this->datasis->otros('RECLP', 'JQ');
		$param['centerpanel']  = $centerpanel;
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
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '		<script type="text/javascript">';

		$bodyscript .= '
		function reclpadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function reclpedit(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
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
		function reclpshow(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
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

		$bodyscript .= '
		function reclpdel() {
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
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 780, modal: true,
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
									//apprise("Registro Guardado");
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									'.$this->datasis->jwinopen(site_url('formatos/ver/RECLP').'/\'+json.pk.id+\'/id\'').';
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

		// Boton de Motivos
		$bodyscript .= '
		$("#motivos").click(function(){
			$.post("'.site_url('ventas/reclp/motivoform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog({height: 440, width: 335, title: "Motivos"});
				$("#fshow").dialog( "open" );
			});
		});';

		// Imprime 
		$bodyscript .= '
		$("#imprime").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				'.$this->datasis->jwinopen(site_url('formatos/ver/RECLP').'/\'+id').';
			} else { $.prompt("<h1>Por favor Seleccione un reclamo primero</h1>");}
		});';

		$bodyscript .= '});'."\n";

		$bodyscript .= "\n</script>\n";
		$bodyscript .= "";
		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('operacion');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'center'",
			'width'         => 20,
			'edittype'      => "'select'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ value: { "A":"Abiero","C":"Cerrado"},  style:"width:100px"}',
			'formoptions'   => '{label:"Estatus"}',
		));

/*
			$grid->addField('activo');
			$grid->label('*');
			$grid->params(array(
				'align'        => '"center"',
				'search'        => 'false',
				'editable'      => 'false',
				'width'         => 20,
				'edittype'      => "'select'",
				'editrules'     => '{ required:true}',
				'editoptions'   => '{ value: { "N":"No","S":"Si"},  style:"width:100px"}',
				'formoptions'   => '{label:"Activo"}',
				'formatter'     => 'factivo'
			));
*/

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
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));

/*
		$grid->addField('tasa');
		$grid->label('Tasa');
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


		$grid->addField('general');
		$grid->label('General');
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


		$grid->addField('geneimpu');
		$grid->label('Geneimpu');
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


		$grid->addField('tasaadic');
		$grid->label('Tasaadic');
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


		$grid->addField('adicional');
		$grid->label('Adicional');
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


		$grid->addField('adicimpu');
		$grid->label('Adicimpu');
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


		$grid->addField('tasaredu');
		$grid->label('Tasaredu');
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


		$grid->addField('reducida');
		$grid->label('Reducida');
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


		$grid->addField('reduimpu');
		$grid->label('Reduimpu');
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
*/

		$grid->addField('stotal');
		$grid->label('SubTotal');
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


		$grid->addField('impuesto');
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


		$grid->addField('gtotal');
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

		$grid->addField('exento');
		$grid->label('Exento');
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


		$grid->addField('transac');
		$grid->label('Transac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

*/


		$grid->addField('anulado');
		$grid->label('Anulado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('observa');
		$grid->label('Observaciones');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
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
					var ret = $(gridId1).jqGrid(\'getRowData\',id);
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					$("#ladicional").html("<p><b><i>OBSERVACIONES:</i></b> "+ret.observa+"</p>");
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('RECLP','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('RECLP','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('RECLP','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('RECLP','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: reclpadd, editfunc: reclpedit, delfunc: reclpdel, viewfunc: reclpshow");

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

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('reclp');

		$response   = $grid->getData('reclp', array(array()), array(), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData()
	{
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = "??????";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo "Deshabilitado!!!";

		} elseif($oper == 'edit') {

			if(!$this->datasis->sidapuede('RECLP','MODIFICA%')){
				echo 'No tiene acceso a modificar';
				return false;
			}

			$posibles=array('operacion');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			$row = $this->datasis->damerow("SELECT numero FROM reclp WHERE id=${id}");
			if(empty($row)){
				echo 'Registro no encontrado';
				return false;
			}

			$this->db->where('id',     $id);
			$this->db->update('reclp', $data);

			logusu('RECLP','Reclamo '.$row['numero'].' MODIFICADO');
			echo 'Registro Modificado';

		} elseif($oper == 'del') {
			echo "Deshabilitado!!!";
		};
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));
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
			'hidden'        => 'false',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));
*/

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('cantidad');
		$grid->label('Cant');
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


		$grid->addField('costo');
		$grid->label('Costo');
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


		$grid->addField('tota');
		$grid->label('Tota');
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


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));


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

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdatait( $id = 0 )
	{
		if ($id === 0 ){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM reclp");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM reclp WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itreclp WHERE numero='$numero' ";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait()
	{
	}

	//******************************************************************
	// DataEdit  
	//
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('reclp');
		$do->rel_one_to_many('itreclp','itreclp','numero');
		$edit = new DataDetails($this->tits, $do );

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

		$edit->proveed = new inputField('Proveedor','proveed');
		$edit->proveed->rule='';
		$edit->proveed->size =7;
		$edit->proveed->maxlength =15;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =52;
		$edit->nombre->maxlength =200;

		$edit->observa = new textareaField('Observacion', 'observa');
		$edit->observa->rule = 'trim';
		$edit->observa->cols = 55;
		$edit->observa->rows =  2;
		$edit->observa->maxlength =200;

		$edit->exento = new inputField('Exento','exento');
		$edit->exento->rule='numeric';
		$edit->exento->css_class='inputnum';
		$edit->exento->size =17;
		$edit->exento->maxlength =15;

		$edit->stotal = new inputField('Subtotal','stotal');
		$edit->stotal->rule='numeric';
		$edit->stotal->css_class='inputnum';
		$edit->stotal->size =17;
		$edit->stotal->maxlength =15;

		$edit->impuesto = new inputField('Impuesto','impuesto');
		$edit->impuesto->rule='numeric';
		$edit->impuesto->css_class='inputnum';
		$edit->impuesto->size =17;
		$edit->impuesto->maxlength =15;

		$edit->gtotal = new inputField('Total','gtotal');
		$edit->gtotal->rule='numeric';
		$edit->gtotal->css_class='inputnum';
		$edit->gtotal->size =17;
		$edit->gtotal->maxlength =15;

		$edit->prvobser = new textareaField('Argumento del Proveedor', 'prvobser');
		$edit->prvobser->rule = 'trim';
		$edit->prvobser->cols = 55;
		$edit->prvobser->rows =  2;
		$edit->prvobser->maxlength =200;

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));


		//******************************************************************
		// Detalle 
		$edit->factura = new inputField('Factura','factura_<#i#>');
		$edit->factura->rule      = '';
		$edit->factura->size      = 8;
		$edit->factura->maxlength = 8;
		$edit->factura->rel_id    = 'itreclp';
		$edit->factura->db_name   = 'factura';

		$edit->codigo = new inputField('Codigo','codigo_<#i#>');
		$edit->codigo->rule      = '';
		$edit->codigo->size      = 13;
		$edit->codigo->maxlength = 15;
		$edit->codigo->rel_id    = 'itreclp';
		$edit->codigo->db_name  = 'codigo';
		$edit->codigo->readonly  = true;

		$edit->descrip = new inputField('Descripcion','descrip_<#i#>');
		$edit->descrip->rule      = '';
		$edit->descrip->size      = 35;
		$edit->descrip->maxlength = 50;
		$edit->descrip->rel_id    = 'itreclp';
		$edit->descrip->db_name   = 'descrip';
		$edit->descrip->readonly  = true;

		$edit->cantidad = new inputField('Cant','cantidad_<#i#>');
		$edit->cantidad->rule       = 'numeric';
		$edit->cantidad->css_class  = 'inputnum';
		$edit->cantidad->size       = 6;
		$edit->cantidad->maxlength  = 10;
		$edit->cantidad->rel_id     = 'itreclp';
		$edit->cantidad->db_name    = 'cantidad';

		$edit->costo = new inputField('Costo','costo_<#i#>');
		$edit->costo->rule='numeric';
		$edit->costo->css_class = 'inputnum';
		$edit->costo->size      = 10;
		$edit->costo->maxlength = 15;
		$edit->costo->rel_id    = 'itreclp';
		$edit->costo->db_name   = 'costo';
		$edit->costo->readonly  = true;

		$edit->importe = new inputField('Importe','importe_<#i#>');
		$edit->importe->rule      = 'numeric';
		$edit->importe->css_class = 'inputnum';
		$edit->importe->size      = 10;
		$edit->importe->maxlength = 15;
		$edit->importe->rel_id    = 'itreclp';
		$edit->importe->readonly  = true;
		$edit->importe->db_name   = 'importe';

		$edit->motivo = new dropdownField('Motivo','motivo_<#i#>');
		$edit->motivo->options('SELECT id, motivo FROM reclamot  ORDER BY motivo');
		$edit->motivo->style     = 'width:80px;';
		$edit->motivo->maxlength = 15;
		$edit->motivo->rel_id    = 'itreclp';
		$edit->motivo->db_name   = 'motivo';

		//**************************************************************
		//$edit->buttons('add_rel');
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
			$this->load->view('view_reclp', $conten);
		}
	}

	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		$proveed   = $do->get('proveed');
		$dbproveed = $this->db->escape($proveed);

		// Valida que exista la factura y el preducto y que no haya sido devuleto 2 veces
		$cana = $do->count_rel('itreclp');
		for($i = 0;$i < $cana;$i++){
			$itcodigo    = $do->get_rel('itreclp', 'codigo', $i);
			$itfactura   = $do->get_rel('itreclp', 'factura', $i);
			$dbitfactura = $this->db->escape($itfactura);
			$sinvrow=$this->datasis->dameval('SELECT count(*) FROM scst WHERE proveed='.$dbproveed.' AND numero='.$dbitfactura);
			if( $sinvrow <> 1){
				$do->error_message_ar['pre_ins']='Factura ('.$i.')'.$itfactura.' no valido';
				return false;
			}
		}

		$numero  = $this->datasis->fprox_numero('nreclp');
		$do->set('numero' , $numero );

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
	// Metodos para autocomplete
	//
	function buscafac(){
		session_write_close();
		$mid   = trim($this->input->post('q'));
		$sprv  = $this->input->post('sprv');
		$sprvdb= $this->db->escape($sprv);

		$data = '{}';
		if(empty($sprv)){
			$retArray[0]['label']   = 'Debe seleccionar un proveedor primero';
			$retArray[0]['value']   = '';
			$retArray[0]['numero']  = 0;
			$retArray[0]['codigo']  = 0;
			$retArray[0]['descrip'] = 0;
			$retArray[0]['costo']   = 0;
			$data = json_encode($retArray);
			echo $data;
			return;
		}
		if($mid !== false){
			$retArray = $retorno = array();
			//Busca primero si es un codigo
			$mSQL = 
			"SELECT count(*) cant FROM itscst a 
			WHERE a.proveed = ${sprvdb} AND a.codigo = '${mid}' 
			ORDER BY fecha DESC LIMIT 20";
			$hay = $this->datasis->dameval($mSQL);
			if ( $hay > 0 ){
				$mSQL = 
				"SELECT a.numero, b.codigo, b.descrip, b.costo, a.fecha, b.cantidad
				FROM scst a JOIN itscst b ON a.transac = b.transac
				WHERE a.proveed = ${sprvdb} AND b.codigo = '${mid}' 
				ORDER BY a.fecha DESC
				LIMIT 20";
				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$retArray['label']    = $row['numero'];
						$retArray['label']   .= ' Cod: '.dbdate_to_human($row['fecha']).' '.$row['cantidad'];
						$retArray['value']    = $row['numero'];
						$retArray['factura']  = $row['numero'];
						$retArray['codigo']   = $row['codigo'];
						$retArray['descrip']  = $row['descrip'];
						$retArray['costo']    = $row['costo'];
						array_push($retorno, $retArray);
					}
					$data = json_encode($retorno);
				}
			}else{
				$mSQL = 
				"SELECT a.numero, b.codigo, b.descrip, b.costo
				FROM scst a JOIN itscst b ON a.transac = b.transac
				WHERE a.proveed = ${sprvdb} AND a.numero LIKE '${mid}%' 
				ORDER BY a.fecha DESC
				LIMIT 50";

				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$retArray['label']    = $row['numero'];
						$retArray['label']   .= ' Cod: '.$row['codigo'].' '.$row['descrip'];
						$retArray['value']    = $row['numero'];
						$retArray['factura']  = $row['numero'];
						$retArray['codigo']   = $row['codigo'];
						$retArray['descrip']  = $row['descrip'];
						$retArray['costo']    = $row['costo'];
						array_push($retorno, $retArray);
					}
					$data = json_encode($retorno);
				}
			}
		}
		echo $data;
	}

	//******************************************************************
	// MOTIVOS
	//
	function motivoform( $id = 0 ){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('ID');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('motivo');
		$grid->label('Motivo');
		$grid->params(array(
			'width'       => 150,
			'editable'    => 'true',
			'edittype'    => "'text'",
			'editrules'   => '{required:true}'
		));

		#show paginator
		$grid->showpager(true);
		$grid->setViewRecords(true);
		$grid->setWidth('300');
		$grid->setHeight('300');

		$grid->setUrlget(site_url('ventas/recl/getmotivo'));
		$grid->setUrlput(site_url('ventas/recl/setmotivo'));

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
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}


	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getmotivo(){
		$grid       = $this->jqdatagrid;
		$mWHERE = $grid->geneTopWhere('reclamot');
		$response   = $grid->getData('reclamot', array(array()), array(), false, $mWHERE, 'motivo' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Guarda la Informacion
	//
	function setmotivo(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check  = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM reclamot WHERE motivo=".$this->db->escape($data['motivo'])));
				if ( $check == 0 ){
					$this->db->insert('reclamot', $data);
					logusu('RECLAMOT',"Motivo  ".$data['motivo']."' INCLUIDA");
					echo 'Motivo agregado';
				} else
					echo 'Ya existe un registro con ese motivo';
			} else
				echo 'Fallo Agregado!!!';

		} elseif($oper == 'edit') {
			$check = $this->datasis->dameval("SELECT count(*) FROM reclamot WHERE id <> $id AND motivo=".$this->db->escape($data['motivo']));
			if ( $check == 0 ){
				$this->db->where("id", $id);
				$this->db->update('reclamot', $data);
				logusu('RECLAMOT',"Motivo ".$data['motivo']." MODIFICADO");
				echo $data['motivo']." Modificado";
			} else
				echo 'Fallo Agregado!!!';

		} elseif($oper == 'del') {
			$this->db->query("DELETE FROM reclamot WHERE id=$id ");
			logusu('RECLAMOT',"Motivo $id ELIMINADA");
			echo "Motivo Eliminada";
		};
	}


	function instalar(){
		if (!$this->db->table_exists('reclp')) {
			$mSQL="
				CREATE TABLE `reclp` (
					`numero` VARCHAR(8) NOT NULL DEFAULT '',
					`fecha` DATE NULL DEFAULT NULL,
					`proveed` VARCHAR(5) NULL DEFAULT NULL,
					`nombre` VARCHAR(200) NULL DEFAULT NULL,
					`observa` TEXT NULL DEFAULT NULL,
					`exento` DECIMAL(15,2) NULL DEFAULT NULL,
					`tasa` DECIMAL(5,2) NULL DEFAULT NULL,
					`general` DECIMAL(15,2) NULL DEFAULT NULL,
					`geneimpu` DECIMAL(15,2) NULL DEFAULT NULL,
					`tasaadic` DECIMAL(5,2) NULL DEFAULT NULL,
					`adicional` DECIMAL(15,2) NULL DEFAULT NULL,
					`adicimpu` DECIMAL(15,2) NULL DEFAULT NULL,
					`tasaredu` DECIMAL(5,2) NULL DEFAULT NULL,
					`reducida` DECIMAL(15,2) NULL DEFAULT NULL,
					`reduimpu` DECIMAL(15,2) NULL DEFAULT NULL,
					`stotal` DECIMAL(15,2) NULL DEFAULT NULL,
					`impuesto` DECIMAL(15,2) NULL DEFAULT NULL,
					`gtotal` DECIMAL(15,2) NULL DEFAULT NULL,
					`estampa` DATE NULL DEFAULT NULL,
					`hora` CHAR(8) NULL DEFAULT NULL,
					`usuario` VARCHAR(12) NULL DEFAULT NULL,
					`modificado` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
					`transac` VARCHAR(8) NULL DEFAULT NULL,
					`operacion` CHAR(1) NOT NULL DEFAULT 'A' COMMENT 'Abierto, Cerrado',
					`anulado` CHAR(1) NULL DEFAULT 'N',
					`id` INT(6) NOT NULL AUTO_INCREMENT,
					`prvobser` TEXT NULL DEFAULT NULL,
					PRIMARY KEY (`id`),
					INDEX `modificado` (`modificado`),
					INDEX `nrocomp_cod_cli` (`numero`, `proveed`)
				)
				COLLATE='latin1_swedish_ci'
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC
			";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('reclp');
		if(!in_array('prvobser',$campos)) $this->db->query("ALTER TABLE reclp ADD COLUMN prvobser TEXT NULL DEFAULT '' ");

		if (!$this->db->table_exists('itreclp')) {
			$mSQL="
			CREATE TABLE `itreclp` (
				`numero` VARCHAR(8) NULL DEFAULT NULL,
				`factura` VARCHAR(8) NULL DEFAULT NULL,
				`codigo` VARCHAR(15) NULL DEFAULT NULL,
				`descrip` VARCHAR(50) NULL DEFAULT NULL,
				`cantidad` DECIMAL(10,2) NULL DEFAULT NULL,
				`costo` DECIMAL(15,2) NULL DEFAULT NULL,
				`importe` DECIMAL(15,2) NULL DEFAULT NULL,
				`motivo` INT(11) NULL DEFAULT NULL,
				`iva` DECIMAL(5,2) NULL DEFAULT NULL,
				`transac` CHAR(8) NULL DEFAULT NULL,
				`estampa` DATE NULL DEFAULT NULL,
				`hora` CHAR(8) NULL DEFAULT NULL,
				`usuario` CHAR(12) NULL DEFAULT NULL,
				`idrecla` INT(6) NULL DEFAULT NULL,
				`id` INT(6) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`),
				INDEX `Numero` (`numero`),
				INDEX `factura` (`factura`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			ROW_FORMAT=FIXED
			";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('itreclp');
		//if(!in_array('<#campo#>',$campos)){ }

		if (!$this->db->table_exists('reclamot')) {
			$mSQL="
			CREATE TABLE `reclamot` (
				motivo VARCHAR(50) NOT NULL DEFAULT '',
				id     INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX imotivo (motivo)
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM
			ROW_FORMAT=FIXED;";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('reclamot');
		//if(!in_array('<#campo#>',$campos)){ }

	}
}
