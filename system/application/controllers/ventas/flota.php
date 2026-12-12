<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Flota extends Controller {
	var $mModulo = 'FLOTA';
	var $titp    = 'Flota Vehícular';
	var $tits    = 'Flota Vehicular';
	var $url     = 'ventas/flota/';
	var $rinac   = '';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre('FLOTA', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'150','titulo'=>'Flota','mensaje'=>'Flota','panel'=>'DESPACHO','ejecutar'=>'ventas/flota','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu(900, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$grid->setHeight('185');
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('135');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'imprime', 'img'=>'assets/default/images/print.png', 'alt' => 'Ficha', 'label' => 'Ficha res&uacute;men'));
		//$grid->wbotonadd(array('id'=>'inciden', 'img'=>'images/camion.png', 'alt' => 'Incidentes', 'label' => 'Incidentes'));
		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'],true);

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['script']       = script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		$param['script']      .= script('RGraph/RGraph.svg.common.core.js');
		$param['script']      .= script('RGraph/RGraph.svg.line.js');
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('FLOTA', 'JQ');
		$param['otros']        = $this->datasis->otros('FLOTA', 'JQ');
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
	function bodyscript($grid0, $grid1){
		$bodyscript = '<script type="text/javascript">
			var iitflota=0;
			var nngrid  = "#newapi'.$grid0.'";
			var nngrid1 = "#newapi'.$grid1.'";
		';

		$bodyscript .= '
		function itflotaadd(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.post("'.site_url($this->url.'dataeditit').'/"+id+"/create",
				function(data){
					$("#fedita").html(data);
					$("#fedita").dialog("open");
					$("#id_flota").val(id);
					if(iitflota>0){
						var ret = $("#newapi'.$grid1.'").getRowData(iitflota);
						$("#itflota").val(iitflota);
						$("#tipo").val(ret.tipo);
						$("#tipo").change();
						$("#descrip").val(ret.descrip);
						$("#nota").focus();
						$("#brevision").prop("checked", true);
						$("#brevision").change();

						iitflota=0;
					}
				});
			}else{
				$.prompt("<h1>Debe seleccionar un veh&iacute;culo de la flota primero</h1>");
			}
		};';

		$bodyscript .= '
		function itflotaedit(){
			var id_flota = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id_flota){
				var id = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid1.'").getRowData(id);
					$.post("'.site_url($this->url.'dataeditit').'/"+id_flota+"/modify/"+id, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("open");
					});
				}else{
					$.prompt("<h1>Por favor Seleccione un Registro</h1>");
				}
			}else{
				$.prompt("<h1>Debe seleccionar un veh&iacute;culo de la flota y luego el servicio a editar</h1>");
			}
		};';

		$bodyscript .= '
		function itflotashow(){
			var id = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid1.'").getRowData(id);
				$.post("'.site_url($this->url.'dataeditit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog("open");
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function itflotadel(){
			var id = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret = $("#newapi'.$grid1.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataeditit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Registro eliminado");
								$("#newapi'.$grid1.'").trigger("reloadGrid");
							}else{
								apprise("Registro no se puede eliminado");
							}
						}catch(e){
							$("#fborra").html(data);
							$("#fborra").dialog("open");
						}
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function flotaadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog("open");
			});
		};';

		$bodyscript .= '
		function flotaedit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog("open");
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function flotashow(){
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
		function flotadel(){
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
							$("#fborra").dialog("open");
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
			var grid  = $("#newapi'.$grid0.'");
			var grid1 = $("#newapi'.$grid1.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		$bodyscript.= '
		$("#imprime").click( function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = jQuery("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url('formatos/ver/FLOTA/').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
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
								if(json.status == "A"){
									$("#fedita").dialog("close");
									grid1.trigger("reloadGrid",[{current:true}]);
									grid.trigger("reloadGrid",[{current:true}]);
									return true;
								}else{
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					})
				},
				"Cancelar": function(){
					$("#fedita").html("");
					$(this).dialog("close");
				}
			},
			close: function() {
				$("#fedita").html("");
				allFields.val("").removeClass( "ui-state-error" );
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

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgrid($deployed = false){
		$editar = 'false';
		$grid   = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('C&oacute;d.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 180,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		/*
		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 25,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));
		*/

		$grid->addField('placa');
		$grid->label('Placa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('marca');
		$grid->label('Marca');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('modelo');
		$grid->label('Modelo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('ano');
		$grid->label('A&ntilde;o');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: "", decimalPlaces: 0 }'
		));


		$grid->addField('capacidad');
		$grid->label('Max. Carga');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('volumen');
		$grid->label('Max. Vol&uacute;men');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('paradas');
		$grid->label('Max. Paradas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 0 }'
		));


		$grid->addField('kestimado');
		$grid->label('Kilometraje');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 0 }'
		));


		$grid->addField('serialc');
		$grid->label('Serial Carroc.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('serialm');
		$grid->label('Serial Motor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('cargo');
		$grid->label('Cargo Adm.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('color');
		$grid->label('Color');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('propia');
		$grid->label('Und.Propia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 50,
			'edittype'      => "'text'",
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));

		$grid->addField('propietario');
		$grid->label('Propietario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('cedula');
		$grid->label('C&eacute;dula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'center'",
			'width'         => 50,
			'edittype'      => "'text'",
			'hidden'        => 'true'
		));


		$grid->addField('activo');
		$grid->label('Activo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'center'",
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('nrev');
		$grid->label('nrev');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false',
			'hidden'        => 'true'
		));


		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false',
			'hidden'        => 'true'
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if(id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");

					$.ajax({url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			}'
		);

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				if(aData.activo == "N"){
					$(this).jqGrid( "setCell", rid, "codigo","", {color:"#000000", background:"#FF5454"},{title:"Activo: No"});
				}else if(aData.activo == "S"){
					var bb="normal";
					var tt="";
					if(aData.propia=="S"){
						bb="bold";
						tt=" ,Propia: Si"
					}
					$(this).jqGrid( "setCell", rid, "codigo","", {color:"#000000", background:"#5BDB5B", \'font-weight\':bb},{title:"Activo: Si"+tt});
				}

				if(aData.nrev==1){
					$(this).jqGrid( "setCell", rid, "descrip","", {color:\'#EA0000\',\'font-weight\':\'bold\'},{title:"Vehículo necesita revisión"});
				}
			}'
		);

		$grid->setOndblClickRow('');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setAdd(   $this->datasis->sidapuede('FLOTA','INCLUIR%' ));
		$grid->setEdit(  $this->datasis->sidapuede('FLOTA','MODIFICA%'));
		$grid->setDelete($this->datasis->sidapuede('FLOTA','BORR_REG%'));
		$grid->setSearch($this->datasis->sidapuede('FLOTA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: flotaadd, editfunc: flotaedit, delfunc: flotadel, viewfunc: flotashow');

		$grid->setUrlput(site_url($this->url.'setdata/'));
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid = $this->jqdatagrid;

		$hoy  = date('Ymd');
		$ca = '(0) AS nrev';
		$mSQL="SELECT
			GROUP_CONCAT( DISTINCT a.id) AS ids
			FROM flota   AS a
			JOIN itflota AS b ON a.id=b.id_flota
			WHERE b.brevision='S' AND b.id_itflota=0 AND
				(IF(COALESCE(b.kilorev,0)>0,a.kestimado>=(b.kilorev+b.kilometraje),0) OR IF(b.revision>'0000-00-00',${hoy}>=b.revision,0))";
		$val = $this->datasis->dameval($mSQL);
		if(!empty($val)){ $ca = "(id IN (${val})) AS nrev"; }

		$select = array(
			'codigo', 'descrip', 'tipo', 'placa', 'marca', 'modelo','kestimado', $ca,
			'ano', 'capacidad', 'volumen', 'paradas', 'serialc', 'serialm', 'propia',
			'color', 'propietario', 'cedula', 'activo', 'id', '(activo<>\'S\') AS od'
		);

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('flota');

		$response   = $grid->getData('flota', array(array()), $select, false, $mWHERE, 'od, id','asc' );
		$rs = $grid->jsonresult($response);
		echo $rs;
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit($deployed = false){
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false',
			'hidden'        => 'true'
		));


		$grid->addField('id_flota');
		$grid->label('Id_flota');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); } }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }',
			'hidden'        => 'true'
		));


		/*$grid->addField('id_serflota');
		$grid->label('Id_serflota');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }',
			'hidden'        => 'true'
		));*/


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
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


		$grid->addField('kilometraje');
		$grid->label('Kilometraje');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 0 }'
		));


		$grid->addField('estado');
		$grid->label('Estado');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('nota');
		$grid->label('Nota');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 300,
			'edittype'      => "'text'",
		));


		$grid->addField('cantidad');
		$grid->label('Cant.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('revision');
		$grid->label('Prox.Revisi&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha revisi&oacute;n" }'
		));


		$grid->addField('krev');
		$grid->label('Kilo.Revisi&oacute;n');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			//'formatter'     => "'number'",
			//'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 0 }'
		));


		$grid->addField('aplrev');
		$grid->label('aplrev');
		$grid->params(array(
			'editable'      => 'false',
			'width'         => 100,
			'hidden'        => 'true'
		));


		$grid->addField('brevision');
		$grid->label('Apl.Rev');
		$grid->params(array(
			'editable'      => 'false',
			'width'         => 100,
			'hidden'        => 'true'
		));


		$grid->addField('id_itflota');
		$grid->label('Id_itflota');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'hidden'        => 'true'
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setfilterToolbar(true);
		$grid->setShrinkToFit('false');
		//$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				if(aData.tipo == "I"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#FFBB00"},{title:"Inventario"});
				}else if(aData.tipo == "S"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#5BDB5B"},{title:"Servicio/Recambio"});
				}else if(aData.tipo == "R"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#8595FB"},{title:"Revisión"});
				}else if(aData.tipo == "N"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#F60B0B"},{title:"Revisión"});
					$(this).jqGrid( "setCell", rid, "descrip","", {color:"#FFFFFF", background:"#F60B0B"},{title:"Revisión"});
				}

				var ccolor="";
				if(aData.estado==1){ ccolor = "#FF0000";
				}else if(aData.estado==2){ ccolor = "#FF8000";
				}else if(aData.estado==3){ ccolor = "#EDCB00";
				}else if(aData.estado==4){ ccolor = "#80FF00";
				}else{ ccolor = "#00FF00"; }

				$(this).jqGrid( "setCell", rid, "estado","", {color:ccolor, background:"#E4E4E4"});

				if(aData.aplrev==0){
					$(this).jqGrid( "setCell", rid, "descrip","", {color:\'#EA0000\',\'font-weight\':\'bold\'},{title:"Doble click para atender la revisión"});
				}

				if(aData.brevision=="N"){
					$(this).jqGrid("setCell", rid, "krev"    ,"~");
					$(this).jqGrid("setCell", rid, "revision","~");
				}else{
					$(this).jqGrid("setCell", rid, "krev"    , nformat(aData.krev,2));
				}
			}'
		);

		$padd = $this->datasis->sidapuede('FLOTA','INCLUIR%');
		if($padd){
			$grid->setOndblClickRow(',ondblClickRow:
				function(id){
					var ret = $(nngrid1).getRowData(id);
					if(ret.aplrev==0){
						iitflota = id;
						itflotaadd();
					}
				}'
			);
		}else{
			$grid->setOndblClickRow('');
		}

		$grid->setAdd($padd);
		$grid->setEdit(  $this->datasis->sidapuede('FLOTA','MODIFICA%'));
		$grid->setDelete($this->datasis->sidapuede('FLOTA','BORR_REG%'));
		$grid->setSearch($this->datasis->sidapuede('FLOTA','BUSQUEDA%'));

		$grid->setBarOptions('addfunc: itflotaadd, editfunc: itflotaedit, delfunc: itflotadel, viewfunc: itflotashow');

		$grid->setUrlput(site_url($this->url.'setdatait/'));
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	function getdatait($id = 0){
		$id = intval($id);
		if($id==0) return false;
		$grid = $this->jqdatagrid;

		$kilo = $this->datasis->dameval("SELECT kestimado FROM flota WHERE id=${id}");
		$kilo = floatval($kilo);
		$hoy  = date('Ymd');
		$kiloc= intval($kilo);

		$select = array('id','id_flota','id_serflota','tipo','estado',
			'cantidad','costo','fecha','descrip','nota','kilometraje',
			'brevision','kilorev','revision','id_itflota','estampa','COALESCE(ROUND(kilometraje+kilorev),0) AS krev',
			"ABS((COALESCE(brevision,'N')='S')*(IF(COALESCE(kilorev,0)>0,${kiloc}>=kilometraje+kilorev,0) OR IF(revision>'0000-00-00',${hoy}>=revision,0))*(id_itflota IS NULL OR id_itflota=0)-1) AS aplrev"
		);

		$mWHERE = $grid->geneTopWhere('itflota');
		$mWHERE[] = array('=', 'id_flota', $id, '');

		$response = $grid->getData('itflota', array(array()), $select, false, $mWHERE,'aplrev,fecha' , 'desc');
		$rs = $grid->jsonresult($response);
		echo $rs;
	}

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function(){
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#marca").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url($this->url.'ajaxmarca').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:function(data){
							var sugiere = [];
							$.each(data, function(i, val){ sugiere.push(val);});
							add(sugiere);
						},
					});
				},
				minLength: 2,
				select: function(event, ui){
					$("#marca").attr("readonly", "readonly");
					$("#marca").val(ui.item.value);
					setTimeout(function(){ $("#marca").removeAttr("readonly"); }, 1500);
				}
			});
			$("#activo").change(function (){
				if($("#activo").is(":checked")){
					$("#tr_rinac").hide();
				}else{
					$("#tr_rinac").show();
				}
			});
			$("#activo").change();
		});';

		$edit = new DataEdit('', 'flota');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert', '_pre_insert');
		$edit->pre_process( 'update', '_pre_update');
		$edit->pre_process( 'delete', '_pre_delete');

		$edit->codigo = new inputField('C&oacute;digo','codigo');
		$edit->codigo->rule='required|alpha_numeric|unique';
		$edit->codigo->mode = 'autohide';
		$edit->codigo->size =12;
		$edit->codigo->maxlength =10;

		$edit->activo = new checkboxField('Activo', 'activo', 'S','N');
		$edit->activo->insertValue='S';
		$edit->activo->rule='enum[S,N]';

		$edit->rinac = new textareaField('Raz&oacute;n de la inactividad','rinac');
		$edit->rinac->rule='condi_required|callback_chrinac';
		$edit->rinac->cols = 70;
		$edit->rinac->rows = 2;

		$edit->descrip = new inputField('Descripci&oacute;n','descrip');
		$edit->descrip->rule='required';
		$edit->descrip->size =32;
		$edit->descrip->maxlength =30;

		$edit->propia = new checkboxField('Unidad Propia','propia','S','N');
		$edit->propia->rule='enum[S,N]';

		$edit->reparto = new checkboxField('Disponible para repartos', 'reparto', 'S','N');
		$edit->reparto->insertValue='S';
		$edit->reparto->rule='enum[S,N]';

		$edit->placa = new inputField('Placa','placa');
		$edit->placa->rule='';
		$edit->placa->size =12;
		$edit->placa->maxlength =10;

		$edit->marca = new inputField('Marca','marca');
		$edit->marca->rule='';
		$edit->marca->size =22;
		$edit->marca->maxlength =20;

		$edit->modelo = new inputField('Modelo','modelo');
		$edit->modelo->rule='';
		$edit->modelo->size =42;
		$edit->modelo->maxlength =40;

		$edit->ano = new inputField('A&ntilde;o','ano');
		$edit->ano->rule='integer';
		$edit->ano->css_class='inputonlynum';
		$edit->ano->size =13;
		$edit->ano->maxlength =11;

		$edit->capacidad = new inputField('M&aacute;xima carga','capacidad');
		$edit->capacidad->rule='numeric';
		$edit->capacidad->css_class='inputnum';
		$edit->capacidad->size =12;
		$edit->capacidad->maxlength =10;
		$edit->capacidad->append('Kg.');
		$edit->capacidad->group='Capacidades';

		$edit->volumen = new inputField('M&aacute;ximo vol&uacute;men','volumen');
		$edit->volumen->rule='numeric';
		$edit->volumen->css_class='inputnum';
		$edit->volumen->size =12;
		$edit->volumen->maxlength =10;
		$edit->volumen->append('cm<sup>3</sup>.');
		$edit->volumen->group='Capacidades';

		$edit->paradas = new inputField('M&aacute;ximo de paradas','paradas');
		$edit->paradas->rule='numeric';
		$edit->paradas->css_class='inputnum';
		$edit->paradas->size =12;
		$edit->paradas->maxlength =10;
		$edit->paradas->append('N&uacute;mero m&aacute;ximo de paradas que puede realizar por cada reparto.');
		$edit->paradas->group='Capacidades';

		$edit->serialc = new inputField('Serial de Carroceria','serialc');
		$edit->serialc->rule='';
		$edit->serialc->size =52;
		$edit->serialc->maxlength =50;

		$edit->serialm = new inputField('Serial de Motor','serialm');
		$edit->serialm->rule='';
		$edit->serialm->size =52;
		$edit->serialm->maxlength =50;

		$edit->color = new inputField('Color','color');
		$edit->color->rule='';
		$edit->color->size =20;
		$edit->color->maxlength =50;

		$edit->instrucciones = new textareaField('Instrucciones de mantenimiento','instrucciones');
		$edit->instrucciones->rule='';
		$edit->instrucciones->cols = 70;
		$edit->instrucciones->rows = 3;
		$edit->instrucciones->append('Informaci&oacute;n importante para el manteimiento como por ejemplo: tipo de aceite, tipo de refrigerante usado, modelo de filtro de aceiteo gasolina entre otros.');

		$edit->propietario = new inputField('Nombre','propietario');
		$edit->propietario->rule='';
		$edit->propietario->size =52;
		$edit->propietario->maxlength =50;
		$edit->propietario->group='Propietario';

		$edit->cedula = new inputField('C&eacute;dula','cedula');
		$edit->cedula->rule='chci';
		$edit->cedula->size =17;
		$edit->cedula->maxlength =15;
		$edit->cedula->group='Propietario';

		$edit->cargo =  new dropdownField('Cargo Administrativo', 'cargo');
		$edit->cargo->option( '', 'Ninguno' );
		$edit->cargo->options("SELECT id, CONCAT(codigo,' ',nombre) nombre FROM usol WHERE activo='S' ORDER BY codigo");
		$edit->cargo->style = 'width:150px';
		$edit->cargo->title = 'Cargo administrativo';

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

	function dataeditit($id_flota=0){
		$this->rapyd->load('dataedit');
		$script= '
		$(function(){
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#revision").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
			$("#fecha").change(function (){
				$("#kexplica").text("Kilometraje a la fecha: "+$("#fecha").val());

				$.ajax({
					url:  "'.site_url($this->url.'ajaxkilomet').'",
					type: "POST",
					dataType: "json",
					data: {"fecha":$("#fecha").val(), "id_flota":$("#id_flota").val()},
					success:function(data){
						var kilo=Number(roundNumber(data,0));
						if(kilo>0) $("#kilometraje").val(kilo);
					},
				});
			});
			$("#tipo").change(function (){
				var tipo = $("#tipo").val();
				if(tipo=="I"){
					$("#tr_cantidad").show();
				}else{
					$("#tr_cantidad").hide();
				}

				/*if(tipo=="R"){
					$("#tr_nota").hide();
				}else{
					$("#tr_nota").show();
				}*/

				if(tipo==""){
					$("#descrip").prop("disabled",true);
				}else{
					$("#descrip").prop("disabled",false);
				}

				if(tipo == "I"){
					$("#tipo").css("background-color","#FFBB00");
				}else if(tipo == "S"){
					$("#tipo").css("background-color","#5BDB5B");
				}else if(tipo == "R"){
					$("#tipo").css("background-color","#8595FB");
				}else{
					$("#tipo").css("background-color","");
				}

				$("#descrip").focus();
			});

			$("#brevision").change(function (){
				if($("#brevision").is(":checked")){
					$("#tr_revision").show();
					$("#tr_kilorev").show();
				}else{
					$("#tr_revision").hide();
					$("#tr_kilorev").hide();
				}
			});

			$("#descrip").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url($this->url.'ajaxdescrip').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term, "tipo":$("#tipo").val()},
						success:function(data){
							var sugiere = [];
							$.each(data, function(i, val){ sugiere.push(val);});
							add(sugiere);
						},
					});
				},
				minLength: 2,
				select: function(event, ui){
					$("#descrip").attr("readonly", "readonly");
					$("#descrip").val(ui.item.value);
					$("#fecha").change();
					setTimeout(function(){ $("#descrip").removeAttr("readonly"); }, 1500);
				}
			});

			$("#brevision").change();
			$("#tipo").change();
			$("#fecha").change();
		});';

		$edit = new DataEdit('', 'itflota');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_itpost_insert');
		$edit->post_process('update','_itpost_update');
		$edit->post_process('delete','_itpost_delete');
		$edit->pre_process( 'insert','_itpre_insert' );
		$edit->pre_process( 'update','_itpre_update' );
		$edit->pre_process( 'delete','_itpre_delete' );

		if(is_numeric($id_flota) && $id_flota>0){
			$dbidflota = intval($id_flota);
			$rowval = $this->datasis->damerow("SELECT descrip,instrucciones,marca,placa,ano,modelo,codigo FROM flota WHERE id=${dbidflota}");
			if(!empty($rowval)){
				$info = '('.$rowval['codigo'].') '.$rowval['descrip'].' '.$rowval['marca'].' '.$rowval['modelo'].' '.$rowval['ano'].' '.$rowval['placa'];
				$htmltabla="<table width='100%' style='background-color:#FBEC88;text-align:center;font-size:12px'>
					<tr>
						<td><b>".htmlspecialchars((preg_match('//u', $info))? $info : utf8_encode($info))."</b></td>
					</tr><tr>
						<td>".htmlspecialchars((preg_match('//u', $rowval['instrucciones']))? $rowval['instrucciones'] : utf8_encode($rowval['instrucciones']))."</td>
				</table>";
				$edit->tablafo = new containerField('tablafo',$htmltabla);
			}
		}

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->style='width:150px;';
		$edit->tipo->option('' ,'Seleccionar');
		$edit->tipo->option('S','Servicio/Recambio');
		$edit->tipo->option('R','Revision');
		$edit->tipo->option('I','Inventario');
		$edit->tipo->option('N','Incidente');
		$edit->tipo->rule='required|enum[S,R,I,N]';

		$edit->descrip = new inputField('Descripci&oacute;n','descrip');
		$edit->descrip->rule='required|trim|ucfirst';
		$edit->descrip->size = 50;
		$edit->descrip->maxlength =100;
		$edit->descrip->mode = 'autohide';

		/*$edit->id_serflota = new inputField('Id_serflota','id_serflota');
		$edit->id_serflota->rule='integer';
		$edit->id_serflota->css_class='inputonlynum';
		$edit->id_serflota->size =13;
		$edit->id_serflota->maxlength =11;*/

		$edit->id_flota = new hiddenField('id_flota','id_flota');
		$edit->id_flota->mode = 'autohide';
		$edit->id_flota->rule = 'integer';
		$edit->id_flota->in   = 'tipo';

		$edit->itflota = new hiddenField('itflota','itflota');
		$edit->itflota->in   = 'tipo';

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha|chfechafut|required';
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->calendar = false;
		$edit->fecha->insertValue=date('Y-m-d');

		$edit->nota = new textareaField('Nota','nota');
		$edit->nota->rule='';
		$edit->nota->cols = 70;
		$edit->nota->rows = 4;

		$edit->costo = new inputField('Costo','costo');
		$edit->costo->rule='numeric|positive';
		$edit->costo->css_class='inputnum';
		$edit->costo->size =14;
		$edit->costo->maxlength =12;

		$edit->cantidad = new inputField('Cantidad','cantidad');
		$edit->cantidad->rule='condi_required|callback_chitcantidad';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->size =14;
		$edit->cantidad->maxlength =12;

		$edit->estado = new radiogroupField('Estado', 'estado', array('1'=>'Deplorable','2'=>'Malo','3'=>'Regular','4'=>'Bueno','5'=>'Excelente'));
		$edit->estado->rule='required|enum[1,2,3,4,5]';

		$edit->kilometraje = new inputField('Kilometraje','kilometraje');
		$edit->kilometraje->rule='condi_required|callback_chkilometraje';
		$edit->kilometraje->css_class='inputnum';
		$edit->kilometraje->size =14;
		$edit->kilometraje->maxlength =12;
		$edit->kilometraje->append('<span id=\'kexplica\'></span>');

		$edit->brevision = new checkboxField('Programar Revisi&oacute;n', 'brevision', 'S','N');
		$edit->brevision->insertValue='N';
		$edit->brevision->rule='enum[S,N]';
		$edit->brevision->group = 'Prox. Revisi&oacute;n';

		$edit->revision = new dateonlyField('Fecha Revisi&oacute;n','revision');
		$edit->revision->rule='chfecha|callback_chfechasfut';
		$edit->revision->size =10;
		$edit->revision->maxlength =8;
		$edit->revision->calendar = false;
		$edit->revision->group = 'Prox. Revisi&oacute;n';

		$edit->kilorev = new inputField('Kilometros','kilorev');
		$edit->kilorev->rule='condi_required|callback_chrev';
		$edit->kilorev->css_class='inputnum';
		$edit->kilorev->size =14;
		$edit->kilorev->maxlength =12;
		$edit->kilorev->group = 'Prox. Revisi&oacute;n';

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

	function chrev($val){
		$brevision = $this->input->post('brevision');
		$revision  = $this->input->post('revision');
		if($brevision=='S' && empty($revision) && empty($val)){
			$this->validation->set_message('chrev', 'El campo %s es necesario cuando programa una revisión');
			return false;
		}
		return true;
	}

	function chfechasfut($fecha){
		$d1 = DateTime::createFromFormat(RAPYD_DATE_FORMAT, $fecha); //Fecha de recepcion
		$d2 = new DateTime();                                        //Fecha de hoy

		if($d2>$d1){
			$this->validation->set_message('chfechasfut', 'La fecha introducida en el campo <b>%s</b> debe ser futura');
			return false;
		}
		return true;
	}

	function chitcantidad($val){
		$tipo = $this->input->post('tipo');
		if($tipo=='I'){
			if(empty($val)){
				$this->validation->set_message('chitcantidad','Es necesaria la cantidad cuando el tipo es inventario');
				return false;
			}else{
				if(!is_numeric($val)){
					$this->validation->set_message('chitcantidad','La cantidad debe ser un valor numerico');
					return false;
				}

				if($val==0){
					$this->validation->set_message('chitcantidad','La cantidad debe ser un valor diferente a cero');
					return false;
				}

			}
		}
		return true;
	}

	function chkilometraje($val){
		$tipo = $this->input->post('tipo');
		if($tipo!='I'){
			if(empty($val)){
				$this->validation->set_message('chkilometraje','El %s es obligatorio');
				return false;
			}else{
				if(!is_numeric($val)){
					$this->validation->set_message('chkilometraje','El kilometraje debe ser un valor numerico');
					return false;
				}

				if($val<0){
					$this->validation->set_message('chkilometraje','El kilometraje debe ser un valor positivo');
					return false;
				}
			}
		}
		return true;
	}

	function chrinac($val){
		$activo = $this->input->post('activo');
		if(($activo=='N' || $activo===false) && empty($val)){
			$this->validation->set_message('chrinac','El campo %s es obligatorio');
			return false;
		}

		return true;
	}

	function __rinac($do){
		if(!empty($this->rinac)){
			$data=array();
			$data['id_flota'] = $do->get('id');
			$data['activo']   = $do->get('activo');
			$data['estampa']  = date('Y-m-d H:i:s');
			$data['observa']  = $this->rinac;

			$mSQL = $this->db->insert_string('flotactiva', $data);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'flota');}
		}
	}

	function __anio($anio){
		if(strlen($anio)==2){
			$aanio = intval($anio);
			$act   = intval(date('y'));
			if($aanio>$act){
				return '19'.$anio;
			}elseif($aanio<=$act){
				return '20'.$anio;
			}
		}
		return $anio;
	}

	function _pre_insert($do){
		$activo = $do->get('activo');
		if($activo=='N'){
			$this->rinac = $this->input->post('rinac');
		}else{
			$this->rinac = '';
		}
		$do->rm_get('rinac'); //Elimina campo comodin
		$anio = $do->get('ano');
		$anio = $this->__anio($anio);
		$do->set('ano',$anio);
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$activo = $do->get('activo');
		if($activo=='N'){
			$this->rinac = $this->input->post('rinac');
		}else{
			$this->rinac = '';
		}
		$do->rm_get('rinac'); //Elimina campo comodin
		$anio = $do->get('ano');
		$anio = $this->__anio($anio);
		$do->set('ano',$anio);
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$codigo  = $do->get('codigo');
		$dbcodigo= $this->db->escape($codigo);

		$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM reparto WHERE vehiculo=${dbcodigo}"));
		if($check){
			$do->error_message_ar['pre_del']='No se puede eliminar un vehiculo con repartos asociados';
			return false;
		}
		return true;
	}

	function _post_insert($do){
		$id     = $do->get('id');
		$placa  = $do->get('placa');
		$codigo = $do->get('codigo');
		$descrip= $do->get('descrip');
		$activo = $do->get('activo');

		if($activo=='N'){ $this->__rinac($do); }

		$primary =implode(',',$do->pk);
		logusu($do->table,"Flota vehicular ${codigo} CREADO, Codigo: ${codigo}, Placa: ${placa}, Descripcion: ${descrip}, Activo: ${activo}, id: ${primary}");
	}

	function _post_update($do){
		$id      = intval($do->get('id'));
		$codigo  = $do->get('codigo');
		$placa   = $do->get('placa');
		$descrip = $do->get('descrip');
		$activo  = $do->get('activo');

		$mSQL    = "SELECT bb.activo FROM (SELECT MAX(id) AS id FROM flotactiva WHERE id_flota=${id}) AS aa JOIN flotactiva AS bb ON aa.id=bb.id";
		$aactivo = $this->datasis->dameval($mSQL);
		if($aactivo!=$activo || $activo=='N'){ $this->__rinac($do); }

		$primary =implode(',',$do->pk);
		logusu($do->table,"Flota vehicular ${codigo} MODIFICADO, Codigo: ${codigo}, Placa: ${placa}, Descripcion: ${descrip}, Activo: ${activo}, id: ${primary}");
	}

	function _post_delete($do){
		$id      = $do->get('id');
		$codigo  = $do->get('codigo');
		$placa   = $do->get('placa');
		$descrip = $do->get('descrip');
		$activo  = $do->get('activo');

		$mSQL = "DELETE FROM itflota WHERE id_flota=${id}";
		$this->db->simple_query($mSQL);

		$primary =implode(',',$do->pk);
		logusu($do->table,"Flota vehicular ${codigo} ELIMINADO, Codigo: ${codigo}, Placa: ${placa}, Descripcion: ${descrip}, Activo: ${activo}, id: ${primary}");
	}

	function _itpre_inserup($do){
		$id_flota= $do->get('id_flota');
		$tipo    = $do->get('tipo');
		$descrip = $do->get('descrip');
		$cana    = floatval($do->get('cantidad'));
		if($tipo=='I' && $cana<0){
			$enco     = mb_detect_encoding($descrip);
			$ddescrip = ($enco=='UTF-8' && $this->db->char_set=='latin1')? utf8_decode($descrip) : $descrip;

			$dbid_flota= intval($id_flota);
			$dbdescrip = $this->db->escape($ddescrip);
			$existe = $this->datasis->dameval("SELECT SUM(cantidad) AS c FROM itflota WHERE tipo='I' AND id_flota=${dbid_flota} AND descrip=${dbdescrip}");
			$existe = floatval($existe);
			if($existe+$cana<0){
				$scana = abs($cana);
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']="No puede extraer ${scana} unidades de: ${descrip}  (Max.: ${existe})";
				return false;
			}
		}

		return true;
	}

	function _itpre_update($do){
		$rt = $this->_itpre_inserup($do);
		if(!$rt) return false;

		$estampa = $do->get('estampa');
		//$d1 = DateTime::createFromFormat($estampa);
		$d1 = new DateTime($estampa);
		$d2 = new DateTime();
		$interval = date_diff($d1, $d2);
		$horas=$interval->format('%h');

		if($horas > 72){
			$do->error_message_ar['pre_upd']='No se peude editar este registro introducido hace mas de 72 horas';
			return false;
		}

		return true;
	}

	function _itpre_insert($do){
		$rt = $this->_itpre_inserup($do);
		if(!$rt) return false;
		$do->set('id_itflota',0);
		$this->itflota = intval($this->input->post('itflota'));
		$do->rm_get('itflota');

		$tipo      = $do->get('tipo');
		$descrip   = $do->get('descrip');
		$id_flota  = $do->get('id_flota');
		$fecha     = $do->get('fecha');
		$ddescrip  = (preg_match('//u', $descrip) && $this->db->char_set=='latin1')? utf8_decode($descrip) : $descrip;

		$dbid_flota= intval($id_flota);
		$dbtipo    = $this->db->escape($tipo);
		$dbfecha   = $this->db->escape($fecha);
		$dbdescrip = $this->db->escape($ddescrip);

		$existe = $this->datasis->dameval("SELECT COUNT(*) FROM itflota WHERE tipo=${dbtipo} AND id_flota=${dbid_flota} AND descrip=${dbdescrip} AND fecha=${dbfecha}");
		$existe = intval($existe);

		if($existe>0){
			$do->error_message_ar['pre_ins']="No puede registrar el mismo servicio para el mismo d&iacute;a.";
			return false;
		}

		return true;
	}

	function _itpre_delete($do){
		$estampa = $do->get('estampa');
		$d1 = new DateTime($estampa);
		$d2 = new DateTime();
		$interval = date_diff($d1, $d2);
		$horas=$interval->format('%h');

		if($horas > 72){
			$do->error_message_ar['pre_del']='No se peude eliminar este registro introducido hace mas de 72 horas';
			return false;
		}

		return true;
	}

	function _itpost_insert($do){
		$id          = $do->get('id');
		$id_flota    = $do->get('id_flota');
		$kilometraje = $do->get('kilometraje');
		$descrip     = $do->get('descrip');
		$estado      = $do->get('estado');
		$tipo        = $do->get('tipo');
		$fecha       = $do->get('fecha');

		$dbid_flota  = $this->db->escape($id_flota);
		$damerow = $this->datasis->damerow("SELECT codigo, placa FROM flota WHERE id=${dbid_flota}");
		$codigo=$placa='';
		if(!empty($damerow)){
			$codigo = $damerow['codigo'];
			$placa  = $damerow['placa'];
		}

		if($this->itflota>0){
			$mSQL = "UPDATE itflota SET id_itflota=${id} WHERE id=".$this->itflota;
			$this->db->simple_query($mSQL);
		}

		$primary =implode(',',$do->pk);
		logusu($do->table,"Flota vehicular detalle ${codigo} CREADO, Codigo: ${codigo}, Placa: ${placa}, Kilometraje: ${kilometraje}, Descrip: ${descrip}, Estado: ${estado}, Tipo: ${tipo}, Fecha: ${fecha}, id: ${primary}");
	}

	function _itpost_update($do){
		$id_flota    = $do->get('id_flota');
		$kilometraje = $do->get('kilometraje');
		$descrip     = $do->get('descrip');
		$estado      = $do->get('estado');
		$tipo        = $do->get('tipo');
		$fecha       = $do->get('fecha');

		$dbid_flota= $this->db->escape($id_flota);
		$damerow  = $this->datasis->damerow("SELECT codigo, placa FROM flota WHERE id=${dbid_flota}");
		$codigo=$placa='';
		if(!empty($damerow)){
			$codigo = $damerow['codigo'];
			$placa  = $damerow['placa'];
		}

		$primary =implode(',',$do->pk);
		logusu($do->table,"Flota vehicular detalle ${codigo} MODIFICADO, Codigo: ${codigo}, Placa: ${placa}, Kilometraje: ${kilometraje}, Descrip: ${descrip}, Estado: ${estado}, Tipo: ${tipo}, Fecha: ${fecha}, id: ${primary}");
	}

	function _itpost_delete($do){
		$id          = $do->get('id');
		$id_flota    = $do->get('id_flota');
		$kilometraje = $do->get('kilometraje');
		$descrip     = $do->get('descrip');
		$estado      = $do->get('estado');
		$tipo        = $do->get('tipo');
		$fecha       = $do->get('fecha');

		$dbid_flota= $this->db->escape($id_flota);
		$damerow  = $this->datasis->damerow("SELECT codigo, placa FROM flota WHERE id=${dbid_flota}");
		$codigo=$placa='';
		if(!empty($damerow)){
			$codigo = $damerow['codigo'];
			$placa  = $damerow['placa'];
		}

		$sql = "UPDATE itflota SET id_itflota=0 WHERE id_itflota=${id}";
		$this->db->simple_query($sql);

		$primary =implode(',',$do->pk);
		logusu($do->table,"Flota vehicular detalle ${codigo} ELIMINADO, Codigo: ${codigo}, Placa: ${placa}, Kilometraje: ${kilometraje}, Descrip: ${descrip}, Estado: ${estado},Tipo: ${tipo}, Fecha: ${fecha}, id: ${primary}");
	}

	function tabla($id=0){
		$id=intval($id);
		if($id>0){
			$rowval = $this->datasis->damerow("SELECT codigo,activo FROM flota WHERE id=${id}");
			if(empty($rowval)){ return false; }
			$activo   = $rowval['activo'];
			$codigo   = $rowval['codigo'];
			$dbcodigo = $this->db->escape($codigo);

			$mSQL = "SELECT b.codigo, b.nombre, b.telefono, MAX(a.fecha) AS ff
			FROM reparto AS a JOIN chofer AS b ON a.chofer=b.codigo
			WHERE a.vehiculo=${dbcodigo}
			GROUP BY b.codigo ORDER BY ff DESC LIMIT 5";

			$i = 0;
			$salida = '';
			$query  = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$salida .= '<table width=\'100%\' border=\'1\'>';
				$salida .= '<tr bgcolor=\'#E7E3E7\'><th colspan=\'2\'>Choferes</th></tr>';
				$salida .= '<tr bgcolor=\'#E7E3E7\'><td>Nombre</td><td align=\'center\'>Telef.</td></tr>';
				foreach ($query->result_array() as $row){
					$color=$coment='';
					if($i==0){
						$dbfecha = $this->db->escape($row['ff']);
						$dbchofer= $this->db->escape($row['codigo']);
						$sql     = "SELECT COUNT(*) AS v FROM reparto WHERE vehiculo=${dbcodigo} AND chofer=${dbchofer} AND fecha=${dbfecha} AND tipo='C'";
						$carga   = $this->datasis->dameval($sql);
						$carga   = intval($carga);
						if($carga>0){
							$coment= ' CARGADO';
							$color = '#FFDD00';
						}else{
							$sql     = "SELECT COUNT(*) AS v FROM reparto WHERE vehiculo=${dbcodigo} AND chofer=${dbchofer} AND fecha=${dbfecha} AND tipo='P'";
							$carga   = $this->datasis->dameval($sql);
							$carga   = intval($carga);
							if($carga>0){
								$coment= ' PENDIENTE';
								$color = '#5BDB5B';
							}
						}
						$i=2;
					}
					$fecha  = dbdate_to_human($row['ff']);
					$nombre = ucwords(mb_strtolower($row['nombre']));
					$nombre = (preg_match('//u', $row['nombre'])? $nombre : utf8_encode($nombre));
					$salida .= '<tr'.(!empty($color)? ' style="background-color:'.$color.'"':'').'>';
					$salida .= '<td style="font-size:0.8em;" title="Fecha: '.$fecha.$coment.'">'.$nombre.'</td>';
					$salida .= '<td style="text-align:center">'.(empty($row['telefono'])? '--':$row['telefono']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table>';
			}

			$maxmuestra = 40;
			$pesop=$parap=$cana=0;
			$mSQL = "SELECT COUNT(*) AS cana,AVG(aa.peso) AS peso, AVG(aa.paradas) AS para FROM (
				SELECT COALESCE(a.peso,0) AS peso, COALESCE(a.paradas,0) AS paradas
				FROM reparto AS a
				WHERE tipo NOT IN ('A','P') AND (a.paradas>0 OR a.peso>0) AND vehiculo=${dbcodigo}
				ORDER BY a.fecha DESC
				LIMIT ${maxmuestra}
				) AS aa";
			$rowval = $this->datasis->damerow($mSQL);
			if(!empty($rowval)){
				$pesop = round($rowval['peso']);
				$parap = round($rowval['para']);
				$cana  = $rowval['cana'];
			}

			if($pesop>0 || $parap>0){
				$salida .= '<table width=\'100%\' border=\'1\'>';
				$salida .= '<tr bgcolor=\'#E7E3E7\'><th colspan=\'2\'>Carga prom. (Muestra '.$cana.')</th></tr>';
				$salida .= '<tr>';
				$salida .= '<td style="font-size:0.8em;">Peso</td>';
				$salida .= '<td style="text-align:center">'.snformat($pesop).'</td>';
				$salida .= '</tr><tr>';
				$salida .= '<td style="font-size:0.8em;">Paradas</td>';
				$salida .= '<td style="text-align:center">'.snformat($parap).'</td>';
				$salida .= '</tr>';
				$salida .= '</table>';
			}

			if($activo=='N'){
				$sql   = "SELECT bb.observa,bb.estampa FROM (SELECT MAX(id) AS id FROM flotactiva WHERE id_flota=${id}) AS aa JOIN flotactiva AS bb ON aa.id=bb.id";
				$rowval= $this->datasis->damerow($sql);
				if(!empty($rowval)){
					$salida .= '<span style="color:#FF282C">Inactivo desde el <b>'.dbdate_to_human($rowval['estampa']).'</b> por: <b>'.$rowval['observa'].'</b></span>';
				}
			}else{
				$salida .= '<div style="width: 100%; height: 200px" id="chart-container"></div>';

				$mkhoy = mktime(0, 0, 0);
				$mkdes = mktime(0, 0, 0, date('n')-6,1);
				$desde = date('Ymd',$mkdes);
				$datos = $kiloarr = array();

				$mSQL = "SELECT UNIX_TIMESTAMP(fecha) AS ufecha, AVG(kilometraje) AS kilometraje FROM itflota WHERE kilometraje>0 AND id_flota=${id} AND fecha>=${desde} GROUP BY ufecha";
				$query = $this->db->query($mSQL);
				if($query->num_rows()>0){
					foreach($query->result() as $row){
						$datos[$row->ufecha] = floatval($row->kilometraje);
					}
				}

				if(count($datos)>3){
					$this->load->library('CubicSplines');
					$this->cubicsplines->setInitCoords($datos, 86400,$mkdes,$mkhoy);
					//$this->cubicsplines->setInitCoords($datos, 86400);
					$fac=-1;
					//$kiloarr = $this->cubicsplines->processCoords();

					for($i=1;$i<=6;$i++){
						$mk = mktime(0, 0, 0, date('n')-5+$i,0);
						$la = date('m/y',$mk);
						$kl = $this->cubicsplines->funcInterp($mk);
						if($fac<0){
							$cif = strlen(round($kl));
							$fac = ($cif>2)? $cif-2:0;
						}
						$kiloarr[$la] = round($kl/pow(10,$fac));
					}
					$jlabels = json_encode(array_keys($kiloarr));
					$jdata   = json_encode(array_values($kiloarr));

					$salida .= "<script type=\"text/javascript\">
						new RGraph.SVG.Line({
							id: 'chart-container',
							data: ${jdata},
							options: {
								backgroundGridVlines: false,
								backgroundGridBorder: false,
								gutterTop: 30,
								linewidth: 1,
								hmargin: 0,
								title: 'Kilometraje ".((pow(10,$fac)>1)?' x'.snformat(pow(10,$fac),0):'')."',
								gutterLeft: 30,
								gutterRight: 15,
								gutterBottom: 50,
								yaxisDecimals: 0,
								tickmarksStyle: 'endcircle',
								tickmarksFill: 'white',
								tickmarksLinewidth: 2,
								tickmarksSize: 2,
								textSize: 5,
								spline: true,
								xaxis: false,
								yaxis: false,
								noaxes: true,
								xaxisLabels: ${jlabels},
								shadow: true
							}
						}).trace();
					</script>";
				}
			}
			echo $salida;
		}
	}

	function ajaxmarca(){
		$mid = $this->input->post('q');
		$data = '[{ }]';
		if($mid !== false){
			$arr_marcas = array(
				'Acura', 'Alfa Romeo', 'Aston Martin',
				'Audi', 'Autogago', 'Blue Bird', 'BMW', 'BYD',
				'Buick', 'Cadillac', 'Chana',
				'Changhe', 'Chery', 'Chevrolet',
				'Chrysler', 'Citroën', 'Corvette',
				'Daewoo', 'Dodge', 'Dongfeng', 'Encava',
				'Ferrari', 'Fiat', 'Ford',
				'Geely', 'Great Wall', 'Hafei',
				'Haima', 'Honda', 'Hummer',
				'Hyundai', 'Infiniti', 'Isuzu',
				'Iveco', 'JMC', 'Jaguar',
				'Jeep', 'Kia', 'Lada',
				'Land Rover', 'Lexus', 'Lifan',
				'Lincoln', 'Mark','Maserati', 'Mazda',
				'Mercedes Benz', 'Mercury',
				'Mini', 'Mitsubishi', 'Nissan', 'Pegaso',
				'Peugeot', 'Pontiac', 'Porsche',
				'Renault', 'Saic Wuling', 'Scania', 'Scion',
				'Seat', 'Skoda', 'Smart',
				'Subaru', 'Suzuki', 'Tata',
				'Toyota', 'Tyanye', 'Volkswagen','Volvo',
				'Zhongxing', 'Zotye');

			$retArray = $retorno = array();
			$qdb  = $this->db->escape('%'.$mid.'%');
			$mSQL = "SELECT marca FROM flota WHERE marca LIKE ${qdb} GROUP BY marca ORDER BY marca";
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach($query->result_array() as $row){
					$arr_marcas[] = ucwords(mb_strtolower($row['marca']));
				}
			}
			$arr_marcas = array_unique($arr_marcas);
			sort($arr_marcas);

			foreach($arr_marcas as $marca){
				if(stristr($marca, $mid)){
					$retArray['value'] = $retArray['label'] = (preg_match('//u', $marca))? $marca : utf8_encode($marca);
					array_push($retorno, $retArray);
				}
			}

			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	function ajaxdescrip(){
		$mid  = $this->input->post('q');
		$qdb  = $this->db->escape('%'.$mid.'%');
		$tipo = $this->input->post('tipo');
		$data = '[{ }]';
		if($mid !== false){
			$ww='';
			if($tipo=='I'){
				$ww .= "AND tipo='I'";
			}elseif($tipo=='R'){
				$ww .= "AND tipo IN ('I','R')";
			}elseif($tipo=='S'){
				$ww .= "AND tipo IN ('S')";
			}

			$retArray = $retorno = array();
			$mSQL  = "SELECT descrip
			FROM itflota
			WHERE descrip LIKE ${qdb} ${ww}
			GROUP BY descrip
			ORDER BY descrip
			LIMIT 200";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach( $query->result_array() as $row){
					$retArray['value'] = $retArray['label'] = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	function ajaxkilomet(){
		$fecha      = $this->input->post('fecha');
		$id_flota   = $this->input->post('id_flota');
		$kilo = 0;
		if($fecha !== false && $id_flota !== false){
			$dbfecha    = $this->db->escape(human_to_dbdate($fecha));
			$dbid_flota = intval($id_flota);

			$sql = "SELECT AVG(kilometraje) FROM itflota WHERE fecha=${dbfecha} AND id_flota=${dbid_flota} AND kilometraje>0";
			$kilo= $this->datasis->dameval($sql);

		}
		echo $kilo;
		return true;
	}

	function kestimado(){
		$this->load->library('CubicSplines');

		$d = date('j');
		$h = date('H');
		if($h>=17) $d = $d+1;
		$hoy  = mktime(0, 0, 0, date('n'),$d);

		$mSQL = "SELECT a.id FROM flota AS a JOIN itflota AS b ON a.id=b.id_flota WHERE activo='S' GROUP BY a.id";
		$qq   = $this->db->query($mSQL);
		if($qq->num_rows()>0){
			foreach($qq->result() as $rr){
				$estimado=0;
				$datos = array();
				$id_flota = intval($rr->id);

				$mSQL = "SELECT UNIX_TIMESTAMP(fecha) AS ufecha, AVG(kilometraje) AS kilometraje FROM itflota WHERE kilometraje>0 AND id_flota=${id_flota} GROUP BY ufecha LIMIT 40";
				$query = $this->db->query($mSQL);
				if($query->num_rows()>0){
					foreach($query->result() as $row){
						$datos[$row->ufecha] = floatval($row->kilometraje);
					}
				}

				if(count($datos)>3){
					$this->cubicsplines->setInitCoords($datos, 86400,-1,$hoy);
					//$r = $this->cubicsplines->processCoords();
					$estimado = round($this->cubicsplines->funcInterp($hoy));
				}

				if($estimado >0){
					$dhoy = date('Ymd',$hoy);
					$sql="UPDATE flota SET kestimado=${estimado}, festimado=${dhoy} WHERE id=${id_flota}";
					$this->db->simple_query($sql);
				}
			}
		}
	}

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

			$posibles=array('kilometraje');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			if(isset($data['kilometraje'])){
				if(!is_numeric($data['kilometraje'])){
					echo 'Datos invalidos';
					return false;
				}
			}

			$this->db->where('id'   , $id);
			$this->db->update('itflota', $data);

		}elseif($oper == 'del'){
			echo 'Deshabilitado';
		}
	}

	function instalar(){
		if(!$this->db->table_exists('flota')){
			$mSQL="CREATE TABLE `flota` (
				`codigo` VARCHAR(10) NOT NULL DEFAULT '' COMMENT 'Cod de Autobus',
				`descrip` VARCHAR(30) NOT NULL DEFAULT '' COMMENT 'Accionista -> tbaccio',
				`tipo` VARCHAR(10) NOT NULL DEFAULT '' COMMENT 'Tipo de unidad ->tbmodbus',
				`placa` VARCHAR(10) NOT NULL DEFAULT '' COMMENT 'Nro Matricula',
				`marca` VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'Marca',
				`modelo` VARCHAR(40) NOT NULL DEFAULT '' COMMENT 'Modelo',
				`ano` INT(11) NOT NULL DEFAULT '2001' COMMENT 'Anno',
				`capacidad` DECIMAL(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Capacidad de carga',
				`volumen` DECIMAL(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Capacidad volumetrica',
				`paradas` INT(11) NOT NULL DEFAULT '0' COMMENT 'Cantidad de paradas por reparto',
				`serialc` VARCHAR(50) NOT NULL DEFAULT '' COMMENT 'Serial Carroceria',
				`serialm` VARCHAR(50) NOT NULL DEFAULT '' COMMENT 'Serial Motor',
				`color` VARCHAR(50) NOT NULL DEFAULT '' COMMENT 'Color del vehiculo',
				`propietario` VARCHAR(50) NOT NULL DEFAULT '' COMMENT 'Propietario',
				`cedula` VARCHAR(15) NOT NULL DEFAULT '' COMMENT 'C.I.',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `codigo` (`codigo`)
			)
			COMMENT='Flota '
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC
			AUTO_INCREMENT=1";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('flota');
		if(!in_array('volumen',$campos)){
			$mSQL="ALTER TABLE `flota`
			ADD COLUMN `volumen` DECIMAL(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Capacidad volumetrica' AFTER `capacidad`,
			ADD COLUMN `paradas` INT NOT NULL DEFAULT '0.00' COMMENT 'Cantidad de paradas por reparto' AFTER `volumen`";
			$this->db->query($mSQL);
		}

		if(!in_array('activo',$campos)){
			$mSQL="ALTER TABLE flota ADD COLUMN activo CHAR(1) NOT NULL DEFAULT 'S' AFTER `cedula`";
			$this->db->query($mSQL);
		}

		if(!in_array('cargo',$campos)){
			$mSQL="ALTER TABLE flota ADD COLUMN cargo INT(11) NOT NULL COMMENT 'Cargo administrativo' AFTER activo";
			$this->db->query($mSQL);
		}

		if(!in_array('propia',$campos)){
			$mSQL="ALTER TABLE `flota` ADD COLUMN `propia` CHAR(1) NOT NULL DEFAULT '' AFTER `activo`";
			$this->db->query($mSQL);

			$mSQL="UPDATE flota SET propia=IF(tipo='P','N','S')";
			$this->db->query($mSQL);
		}

		if(!in_array('instrucciones',$campos)){
			$mSQL = "ALTER TABLE `flota` ADD COLUMN `instrucciones` TINYTEXT NOT NULL DEFAULT '' AFTER `propia`";
			$this->db->query($mSQL);
		}

		if(!in_array('kestimado',$campos)){
			$mSQL ="ALTER TABLE `flota` ADD COLUMN `kestimado` INT NOT NULL DEFAULT '0' AFTER `instrucciones`";
			$this->db->query($mSQL);
		}

		if(!in_array('festimado',$campos)){
			$mSQL = "ALTER TABLE `flota` ADD COLUMN `festimado` DATETIME NOT NULL AFTER `kestimado`";
			$this->db->query($mSQL);
		}

		$mSQL="UPDATE `flota` SET activo='S' WHERE activo<>'N' OR activo IS NULL";
		$this->db->query($mSQL);

		if(!in_array('reparto',$campos)){
			$mSQL="ALTER TABLE `flota` ADD COLUMN `reparto` CHAR(1) NOT NULL DEFAULT 'S' COMMENT 'Disponible para repartos' AFTER `propia`";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('itflota')){
			$mSQL="CREATE TABLE `itflota` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`id_flota` INT(11) NULL DEFAULT NULL,
				`id_serflota` INT(11) NULL DEFAULT NULL,
				`tipo` CHAR(1) NULL DEFAULT NULL,
				`estado` CHAR(1) NULL DEFAULT NULL COMMENT 'malo....excelente',
				`cantidad` DECIMAL(10,2) NULL DEFAULT NULL,
				`costo` DECIMAL(18,2) NULL DEFAULT NULL,
				`fecha` DATE NULL DEFAULT NULL,
				`descrip` VARCHAR(100) NULL DEFAULT NULL,
				`nota` TINYTEXT NULL,
				`kilometraje` DECIMAL(12,2) NULL DEFAULT NULL,
				`brevision` CHAR(1) NULL DEFAULT NULL,
				`kilorev` DECIMAL(12,2) NULL DEFAULT NULL,
				`revision` DATE NULL DEFAULT NULL,
				`id_itflota` INT(11) NULL DEFAULT NULL,
				`estampa` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (`id`),
				INDEX `id_flota` (`id_flota`)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('flotactiva')){
			$mSQL = "CREATE TABLE `flotactiva` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`id_flota` INT(11) NOT NULL,
				`activo` CHAR(1) NOT NULL,
				`estampa` DATETIME NOT NULL,
				`observa` TEXT NOT NULL,
				PRIMARY KEY (`id`),
				INDEX `id_flota` (`id_flota`)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);

			$mSQL="UPDATE flota SET cedula=CONCAT('V',REPLACE(cedula,'','.')) WHERE cedula NOT REGEXP '^[EVP]' AND LENGTH(cedula)>0";
			$this->db->simple_query($mSQL);

			$this->db->query("INSERT INTO intrarepo (`nombre`, `modulo`, `titulo`, `mensaje`) VALUES ('FLOTA', 'FLOTA', 'Listado de flota', 'Listado de flota')");
			$this->db->query("INSERT INTO reportes  (`nombre`) VALUES ('FLOTA')");
			$this->db->query("INSERT INTO intrarepo (`nombre`, `modulo`, `titulo`, `mensaje`) VALUES ('FLOTAIT', 'FLOTA', 'Servicios de flota', 'Servicios de flota')");
			$this->db->query("INSERT INTO reportes  (`nombre`) VALUES ('FLOTAIT')");
		}

	}
}
