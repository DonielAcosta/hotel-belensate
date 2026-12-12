<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/

class Mone extends Controller {
	var $mModulo = 'MONE';
	var $titp    = 'Modulo Monedas';
	var $tits    = 'Modulo Monedas';
	var $url     = 'finanzas/mone/';

	function Mone(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre('MONE', $ventana=0, $this->titp);
	}

	function index(){
		$this->instalar();
		//**************************************************************
		//Asegura que las mascaras por omision sean Bs y $
		//
		$data = array();
		$data['mascara'] = 'S';
		$this->db->where('moneda', 'VES');
		$this->db->or_where('moneda', 'USD');
		$this->db->update('mone', $data);
		//
		//**************************************************************
		$this->datasis->creaintramenu(array('modulo'=>'531','titulo'=>'Monedas','mensaje'=>'Monedas','panel'=>'TESORERIA','ejecutar'=>'finanzas/mone','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>650,'alto'=>600));
		$this->datasis->modintramenu( 650, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//***************************
	//Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		//$grid->setHeight('185');
		$grid->setHeight('$(".centro-centro").height()-100');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('160');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'bactual', 'img'=>'images/dinero.png', 'alt' => 'Consultar Tasa', 'tema'=>'anexos', 'label'=>'Consultar Tasa'));
		$WestPanel = $grid->deploywestp();
		//$grid->wbotonadd(array('id'=>'imprime',  'img'=>'assets/default/images/print.png','alt' => 'Reimprimir', 'label'=>'Reimprimir Documento'));
		//$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel($id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'],true);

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
		$param['listados']     = $this->datasis->listados('MONE', 'JQ');
		$param['otros']        = $this->datasis->otros('MONE', 'JQ');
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
		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function moneadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog("open");
			})
		};';

		$bodyscript .= '
		function moneedit(){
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
		function moneshow(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog("open");
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function monedel(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret = $("#newapi'.$grid0.'").getRowData(id);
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


		$omone = $this->datasis->dameval("SELECT TRIM(moneda) AS v FROM mone WHERE omision='S' LIMIT 1");
		$bodyscript .= '
		function itmoneadd(){
			$.post("'.site_url($this->url.'dataeditit/create').'",
			function(data){
				var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var omone = "'.$omone.'";
					var ret = $("#newapi'.$grid0.'").getRowData(id);

					if(omone!=ret.moneda){
						$("#fedita").html(data);
						$("#fedita").dialog("open");

						$("#moneda").val(ret.moneda);
						$("#cambio").focus();
						$("#moneda").change();
					}else{
						$.prompt("<h1>No puede seleccionar la moneda por omisi&oacute;n</h1>");
					}
				}else{
					$.prompt("<h1>Debe seleccionar una moneda primero</h1>");
				}
			});
		};';

		
		$bodyscript .= '
		function itmoneedit(){
			$.post("'.site_url($this->url.'tasaactual').'", function(data){
				var id = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
				var json = JSON.parse(data);
				if (json.dbid == id){
					alert("No puede modificar esta tasa, ya que la misma es la que se encuentra en uso actualmente");
				}else{
					var id = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret = $("#newapi'.$grid1.'").getRowData(id);
						mId = id;
						$.post("'.site_url($this->url.'dataeditit/modify').'/"+id, function(data){
							$("#fedita").html(data);
							$("#fedita").dialog("open");
						});
					}else{
						$.prompt("<h1>Por favor Seleccione un Registro</h1>");
					}
				}
			});
		};';

		$bodyscript .= '
		function itmoneshow(){
			var id = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid1.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataeditit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog("open");
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';


		// Cambia los precios segun el valor del dolar
		$tasahoy = $this->datasis->tasadolar();
		$fechah  = date('Y-m-d');
		$bodyscript .= '

		$("#bactual").click(function(){

			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');

			$.prompt( "<h1>Consulta Tasa Segun Fecha:</h1><center><table><tr><td>Fecha:</td><td><div style=\'text-align: left\'><input class=\'inputnum\' type=\'date\' id=\'mfecha\' name=\'mfecha\' value='.$fechah.' maxlengh=\'10\' size=\'15\' autocomplete=\'off\'></div></td><td>Tasa Dolar:</td><td><div style=\'text-align: center\'><input class=\'inputnum\' type=\'text\' id=\'mtasa\' name=\'mtasa\' value='.$tasahoy.' maxlengh=\'10\' size=\'15\' autocomplete=\'off\'readonly=\'true\' ></div></td></tr></table></center>",
			{

			});


			$("#mfecha").change(function(){
				var texto  = $("#mfecha").val();
				var fecdoc = texto.split("/").reverse().join("-");

				$.ajax({
					url: "'.site_url('finanzas/mone/traetasa/').'",
					dataType: "json",
					type: "POST",
					data: {"fecha": fecdoc},
					success: function(data){
						dolar = data.dolar;
						euro  = data.euro;
						peso  = data.peso;
						$("#mtasa").val(dolar);

					}
				});
			});

		});
		';

		$bodyscript .= '
		function itmonedel(){
			$.post("'.site_url($this->url.'tasaactual').'", function(data){
				var id = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
				var json = JSON.parse(data);
				if (json.dbid == id){
					alert("No puede eliminar esta tasa, ya que la misma es la que se encuentra en uso actualmente");
				}else{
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
				}
			});
		};';

		//Wraper de javascript
		$bodyscript .= '
		$(function(){
			$("#dialog:ui-dialog").dialog("destroy");
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = $("#newapi'.$grid0.'");
			var grid2= $("#newapi'.$grid1.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 400, width: 400, modal: true,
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
									apprise("Registro Guardado");
									$("#fedita").dialog("close");

									var id = grid.jqGrid(\'getGridParam\',\'selrow\');
									if(id){
										grid2.jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
										grid2.trigger("reloadGrid");
									}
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
				"Cancelar": function() {
					$("#fedita").html("");
					$(this).dialog("close");
				}
			},
			close: function() {
				$("#fedita").html("");
				allFields.val("").removeClass("ui-state-error");
			}
		});';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fshow").html("");
					$(this).dialog("close");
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
	//Verifica si el items seleccionado corresponde a la tasa actual usada
	//
	function tasaactual(){
		$data=array();
		$dbid=$this->datasis->dameval("SELECT id FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1");
		$data['dbid']=$dbid;
		echo json_encode($data);
	}

	//******************************************************************
	//Definicion del Grid y la Forma
	//
	function defgrid($deployed = false){
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		//$grid->addField('base');
		//$grid->label('Base');
		//$grid->params(array(
		//	'search'        => 'true',
		//	'editable'      => $editar,
		//	'width'         => 40,
		//	'edittype'      => "'text'",
		//	'editrules'     => '{ required:true}',
		//	'editoptions'   => '{ size:1, maxlength: 1 }',
		//));


		$grid->addField('cambio');
		$grid->label('Cambio');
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


		//$grid->addField('cambiobs');
		//$grid->label('Cambio');
		//$grid->params(array(
		//	'search'        => 'true',
		//	'editable'      => $editar,
		//	'align'         => "'right'",
		//	'edittype'      => "'text'",
		//	'width'         => 100,
		//	'editrules'     => '{ required:true }',
		//	'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
		//	'formatter'     => "'number'",
		//	'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		//));


		//$grid->addField('fechacot');
		//$grid->label('Fechacot');
		//$grid->params(array(
		//	'search'        => 'true',
		//	'editable'      => $editar,
		//	'width'         => 80,
		//	'align'         => "'center'",
		//	'edittype'      => "'text'",
		//	'editrules'     => '{ required:true,date:true}',
		//	'formoptions'   => '{ label:"Fecha" }'
		//));


		$grid->addField('activo');
		$grid->label('Activo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('simbolo');
		$grid->label('S&iacute;mbolo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('omision');
		$grid->label('Omisi&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('funcional');
		$grid->label('Funcional');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));
		
		$grid->addField('mascara');
		$grid->label('Mascara');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		//$grid->addField('redondeo');
		//$grid->label('Redondeo');
		//$grid->params(array(
		//	'search'        => 'true',
		//	'editable'      => $editar,
		//	'width'         => 40,
		//	'edittype'      => "'text'",
		//	'editrules'     => '{ required:true}',
		//	'editoptions'   => '{ size:1, maxlength: 1 }',
		//));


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
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if(id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}'
		);

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				if(aData.activo == "S" && aData.omision == "N"){
					$(this).jqGrid( "setCell", rid, "moneda","", {color:"#000000", background:"#5BDB5B"},{title:"Activo"});
				}
				if(aData.omision == "S"){
					$(this).jqGrid( "setCell", rid, "moneda" ,"", {color:"#000000", background:"#39B939"},{title:"Omisión"});
					$(this).jqGrid( "setCell", rid, "omision","", {color:"#FFFFFF", background:"navy"},{title:"Si"});
				}
				if(aData.funcional == "S"){
					$(this).jqGrid( "setCell", rid, "funcional","", {color:"#FFFFFF", background:"#9D9D16"},{title:"Si"});
				}
				if(aData.mascara == "S"){
					$(this).jqGrid( "setCell", rid, "mascara","", {color:"#FFFFFF", background:"#9C199C"},{title:"Si"});
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(   $this->datasis->sidapuede('MONE','INCLUIR%' ));
		$grid->setEdit(  $this->datasis->sidapuede('MONE','MODIFICA%'));
		$grid->setDelete($this->datasis->sidapuede('MONE','BORR_REG%'));
		$grid->setSearch(false);
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: moneadd, editfunc: moneedit, delfunc: monedel, viewfunc: moneshow');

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

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('mone');

		$response = $grid->getData('mone', array(array()), array(), false, $mWHERE, 'IF(omision=\'S\',0,IF(activo=\'S\',1,2))','asc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){

		}elseif($oper == 'edit'){

		}elseif($oper == 'del'){

		}
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'        => 'true',
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
		));


		$grid->addField('moneorg');
		$grid->label('Mo.Org');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'hidden'        => 'true',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('cambio');
		$grid->label('C.Trabajo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));


		$grid->addField('oficial');
		$grid->label('C.Oficial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));

		$grid->addField('referencia');
		$grid->label('C.Ref.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));

		$grid->addField('mercado1');
		$grid->label('Mercado 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));

		$grid->addField('mercado2');
		$grid->label('Mercado 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));
		
		$grid->addField('mercado3');
		$grid->label('Mercado 3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));

		$grid->addField('mercado4');
		$grid->label('Mercado 4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 5 }'
		));


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setShrinkToFit('false');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");


		$grid->setOndblClickRow('');
		$grid->setAdd(    $this->datasis->sidapuede('MONE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('MONE','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('MONE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('MONE','BUSQUEDA%'));

		$grid->setRowNum(100);
		$grid->setBarOptions('addfunc: itmoneadd, editfunc: itmoneedit, delfunc: itmonedel, viewfunc: itmoneshow');

		$grid->setUrlput(site_url($this->url.'setdatait/'));
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdatait($id = 0){
		if($id === 0){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM mone");
		}
		if(empty($id)) return '';
		$moneda   = $this->datasis->dameval("SELECT moneda FROM mone WHERE id=${id}");
		$dbmoneda = $this->db->escape($moneda);
		$grid     = $this->jqdatagrid;
		$mSQL     = "SELECT * FROM monecam WHERE moneda=${dbmoneda} ORDER BY fecha DESC";
		$response = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult($response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait(){
	}

	//******************************************************************
	// DataEdit
	//
	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '$(function(){
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$edit = new DataEdit('', 'mone');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );

		$edit->moneda = new inputField('C&oacute;digo','moneda');
		$edit->moneda->rule='required|unique|max_size[3]';
		$edit->moneda->size = 6;
		$edit->moneda->maxlength = 3;
		$edit->moneda->mode = 'autohide';

		$edit->descrip = new inputField('Descripci&oacute;n','descrip');
		$edit->descrip->rule='required|max_size[20]';
		$edit->descrip->size =30;
		$edit->descrip->maxlength =20;

		$edit->simbolo = new inputField('S&iacute;mbolo','simbolo');
		$edit->simbolo->rule='required|max_size[5]';
		$edit->simbolo->size = 5;
		$edit->simbolo->maxlength =5;

		$edit->activo = new checkboxField('Activo', 'activo', 'S','N');
		$edit->activo->insertValue='S';
		$edit->activo->rule='enum[S,N]';

		$edit->omision = new checkboxField('Omisi&oacute;n', 'omision', 'S','N');
		$edit->omision->insertValue='N';
		$edit->omision->rule='enum[S,N]';
		
		$edit->mascara = new checkboxField('Mascara', 'mascara', 'S','N');
		$edit->mascara->insertValue='N';
		$edit->mascara->rule='enum[S,N]';

		$edit->funcional = new checkboxField('Funcional', 'funcional', 'S','N');
		$edit->funcional->insertValue='N';
		$edit->funcional->rule='enum[S,N]';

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

	function _getcambio($moneda,$moneorg){
		$ret = array('cambio'=>0, 'referencia'=>0, 'oficial'=>0);
		if(!empty($moneda) && !empty($moneorg)){
			$dbmoneda = $this->db->escape($moneda);
			$dbmoneorg= $this->db->escape($moneorg);
			$mSQL= "SELECT cambio,referencia,oficial FROM monecam WHERE moneorg=${dbmoneorg} AND moneda=${dbmoneda} ORDER BY fecha DESC LIMIT 1";
			$rowval = $this->datasis->damerow($mSQL);
			if(!empty($rowval)){
				$ret['cambio']     = floatval($rowval['cambio']);
				$ret['referencia'] = floatval($rowval['referencia']);
				$ret['oficial']    = floatval($rowval['oficial']);
			}
		}

		return $ret;
	}

	function getcambio(){
		$moneda  = $this->input->post('moneda');
		$moneorg = $this->input->post('moneorg');

		$ret = $this->_getcambio($moneda,$moneorg);
		echo json_encode($ret);
	}
	//******************************************************************
	// Detalle
	function dataeditit(){
		$this->rapyd->load('dataedit');
		$script= '$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
			$("#moneda").change(function (){
				$.ajax({
					url:  "'.site_url($this->url.'getcambio').'",
					type: "POST",
					dataType: "json",
					data: {"moneda":$("#moneda").val(), "moneorg":$("#moneorg").val() },
					success: function(data){
						var voficial=Number($("#oficial").val());
						if(data.oficial>0 && voficial==0){
							$("#oficial").val(data.oficial);
							$("#cambio").val(data.cambio);
							$("#referencia").val(data.referencia);
						}
					},
				});
			});
		});';

		$edit = new DataEdit('', 'monecam');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_itinsert');
		$edit->post_process('update','_post_itupdate');
		$edit->post_process('delete','_post_itdelete');
		$edit->pre_process( 'insert', '_pre_itinsert');
		$edit->pre_process( 'update', '_pre_itupdate');
		$edit->pre_process( 'delete', '_pre_itdelete');

		$descrip= '';
		$rowval = $this->datasis->damerow("SELECT moneda, descrip FROM mone WHERE omision='S' LIMIT 1");
		$edit->moneorg = new inputField('Org.Moneda','moneorg');
		if(!empty($rowval)){
			$edit->moneorg->insertValue=$rowval['moneda'];
		}
		$edit->moneorg->type='inputhidden';
		$value=$edit->getval('moneorg');
		if($value!==false){
			$dbvalue=$this->db->escape($value);
			$descrip = $this->datasis->dameval("SELECT TRIM(descrip) v FROM mone WHERE moneda=${dbvalue}");
		}else{
			$descrip = trim($rowval['descrip']);
		}
		$edit->moneorg->append('<b style="color:black;">'.$descrip.'</b> ');

		$edit->moneda = new dropdownField('Moneda', 'moneda');
		$edit->moneda->style  ='width:100px;';
		$edit->moneda->option('','Seleccionar');
		$edit->moneda->options('SELECT TRIM(moneda) AS c, TRIM(descrip) AS d FROM mone WHERE activo=\'S\' AND omision=\'N\'');
		$edit->moneda->mode = 'autohide';

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->size =20;
		$edit->fecha->maxlength =20;
		$edit->fecha->insertValue=date('Y-m-d');
		$edit->fecha->calendar = false;

		$edit->cambio = new inputField('<b>Mercado</b>','cambio');
		$edit->cambio->rule='required|mayorcero|numeric';
		$edit->cambio->css_class='inputnum';
		$edit->cambio->size = 20;
		$edit->cambio->maxlength = 18;
		$edit->cambio->group = 'Cambio';

		$edit->oficial = new inputField('Oficial','oficial');
		$edit->oficial->rule='required|mayorcero|numeric';
		$edit->oficial->css_class='inputnum';
		$edit->oficial->size = 20;
		$edit->oficial->maxlength = 18;
		$edit->oficial->group = 'Cambio';

		$edit->referencia = new inputField('Referencia','referencia');
		$edit->referencia->rule='required|mayorcero|numeric';
		$edit->referencia->css_class='inputnum';
		$edit->referencia->size = 20;
		$edit->referencia->maxlength = 18;
		$edit->referencia->group = 'Cambio';

		$edit->mercado1 = new inputField('Cotizacion 1','mercado1');
		$edit->mercado1->rule='numeric';
		$edit->mercado1->css_class='inputnum';
		$edit->mercado1->size = 20;
		$edit->mercado1->maxlength = 18;
		$edit->mercado1->group = 'Mercado';

		$edit->mercado2 = new inputField('Cotizacion 2','mercado2');
		$edit->mercado2->rule='numeric';
		$edit->mercado2->css_class='inputnum';
		$edit->mercado2->size = 20;
		$edit->mercado2->maxlength = 18;
		$edit->mercado2->group = 'Mercado';

		$edit->mercado3 = new inputField('Cotizacion 3','mercado3');
		$edit->mercado3->rule='numeric';
		$edit->mercado3->css_class='inputnum';
		$edit->mercado3->size = 20;
		$edit->mercado3->maxlength = 18;
		$edit->mercado3->group = 'Mercado';

		$edit->mercado4 = new inputField('Cotizacion 4','mercado4');
		$edit->mercado4->rule='numeric';
		$edit->mercado4->css_class='inputnum';
		$edit->mercado4->size = 20;
		$edit->mercado4->maxlength = 18;
		$edit->mercado4->group = 'Mercado';


		$edit->usuario = new autoUpdateField('usuario',$this->secu->usuario(),$this->secu->usuario());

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

	function _pre_itinsert($do){
		$fecha     = date('Y-m-d H:i:s');
		$moneda    = $do->get('moneda');
		$moneorg   = $do->get('moneorg');

		$cambio    = floatval($do->get('cambio'));
		$oficial   = floatval($do->get('oficial'));
		$referencia= floatval($do->get('referencia'));

		$ret = $this->_getcambio($moneda,$moneorg);
		if($ret['cambio'] == $cambio && $ret['oficial'] == $oficial && $ret['referencia'] == $referencia){
			$do->error_message_ar['pre_ins']='No puede colocar los valores iguales al cambio anterior';
			return false;
		}

		$do->set('estampa',$fecha);
		
		//**************************************************************
		//Inserta fecha y hora de hoy o fecha y hora dependiendo de la fecha seleccionada
		//
		$fechaselect = $do->get('fecha');
		$fechainsert = substr($fechaselect, 0, -9);
		$fechahoy    = date('Y-m-d');
		if($fechainsert==$fechahoy){
			$do->set('fecha',date('Y-m-d H:i:s'));
		}else{
			$tiempo = date('H:i:s');
			$fech   = $fechainsert.' '.$tiempo;
			$do->set('fecha',$fech);
		}
		//
		//**************************************************************
		
		return true;
	}

	function _pre_itupdel($do){
		$estampa  = $do->get('estampa');
		$d1 	  = new DateTime($estampa);
		$d2 	  = new DateTime();
		$interval = date_diff($d1,$d2);
		$horas    = $interval->format('%h');
		//**************************************************************
		//Actualiza registro conservando fecha y hora del mismo
		//
		$id 	  = $do->get('id');
		$fecha    = $this->datasis->dameval("SELECT fecha FROM monecam WHERE id=$id");
		$fechahoy = date('Y-m-d H:i:s');
		$do->set('estampa',$fechahoy);
		$do->set('fecha'  ,$fecha);
		//
		//**************************************************************
		if($horas > 12){
			//$do->error_message_ar['pre_upd']='No se puede modificar este registro';
			//$do->error_message_ar['pre_del']='No se puede eliminar este registro';
			//return false;
		}
		return true;
	}

	function _pre_itupdate($do){
		$ret = $this->_pre_itupdel($do);
		return $ret;
	}

	function _pre_itdelete($do){
		$ret = $this->_pre_itupdel($do);
		return $ret;
	}

	function _post_itinsert($do){
		$moneda    = $do->get('moneda');
		$moneorg   = $do->get('moneorg');
		$cambio    = $do->get('cambio');
		$oficial   = $do->get('oficial');
		$referencia= $do->get('referencia');
		
		//**************************************************************
		//Cambiar precios en sinv
		//
		$mSQL=$this->datasis->dameval("SELECT fecha FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1");
		$dbfecha=substr($mSQL, 0, -9); //Fecha de la tasa usada actualmente
		$fechainsert=$do->get('fecha'); //Fecha del registro nuevo
		if($fechainsert>=$dbfecha && $moneda=='USD'){ //Si la fecha que nuevo es mayor o igual a la ultima tasa usada
			$tasa=$cambio;
			$this->sinvprecios($tasa); //Recalcula precios en sinv
		}
		//
		//**************************************************************

		$primary = implode(',',$do->pk);
		logusu('mone',"Moneda ${moneda} CREADA, Moneda: ${moneda}, Moneorg: ${moneorg}, Cambio: ${cambio}, Oficial: ${oficial}, Referencia: ${referencia}, Id: ${primary}");
	}

	function _post_itupdate($do){
		$moneda    = $do->get('moneda');
		$moneorg   = $do->get('moneorg');
		$cambio    = $do->get('cambio');
		$oficial   = $do->get('oficial');
		$referencia= $do->get('referencia');

		$primary = implode(',',$do->pk);
		logusu('mone',"Moneda ${moneda} MODIFICADA, Moneda: ${moneda}, Moneorg: ${moneorg}, Cambio: ${cambio}, Oficial: ${oficial}, Referencia: ${referencia}, Id: ${primary}");
	}

	function _post_itdelete($do){
		$moneda    = $do->get('moneda');
		$moneorg   = $do->get('moneorg');
		$cambio    = $do->get('cambio');
		$oficial   = $do->get('oficial');
		$referencia= $do->get('referencia');

		$primary = implode(',',$do->pk);
		logusu('mone',"Moneda ${moneda} ELIMINADA, Moneda: ${moneda}, Moneorg: ${moneorg}, Cambio: ${cambio}, Oficial: ${oficial}, Referencia: ${referencia}, Id: ${primary}");
	}

	function _inserup($do){
		$moneorg = trim($do->get('moneorg'));
		$moneda  = trim($do->get('moneda'));

		if($moneorg==$moneda){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='La moneda de origen y destino no pueden ser las misma';
			return false;
		}

		$omision = $do->get('omision');
		if($omision=='S'){
			$dbmoneda = $this->db->escape($moneda);
			$mSQL = "UPDATE mone SET omision='N' WHERE moneda<>${dbmoneda}";
			$ban = $this->db->simple_query($mSQL);
		}
		return true;
	}

	function _pre_insert($do){
		$funcional = trim($do->get('funcional'));
		if($funcional=='S'){
			$mSQL = $this->datasis->dameval('SELECT COUNT(*) FROM mone WHERE funcional="S"');
			if($mSQL>0){
				$do->error_message_ar['pre_del']='Ya existe una moneda funcional';
				return false;
			}
		}

		$rt = $this->_inserup($do);
		return $rt;
	}

	function _pre_update($do){
		$funcional = trim($do->get('funcional'));
		if($funcional=='S'){
			$mSQL = $this->datasis->dameval('SELECT COUNT(*) FROM mone WHERE funcional="S"');
			if($mSQL>0){
				$do->error_message_ar['pre_del']='Ya existe una moneda funcional';
				return false;
			}
		}

		$rt = $this->_inserup($do);
		return $rt;
	}

	function _pre_delete($do){
		$omision = $do->get('omision');
		if($omision=='S'){
			$do->error_message_ar['pre_del']='No puede eliminar la moneda por omision';
			return false;
		}
		return true;
	}

	function _post_insert($do){
		$descrip = $do->get('descrip');
		$moneda  = $do->get('moneda');
		$omision = $do->get('omision');
		$activo  = $do->get('activo');
		$simbolo = $do->get('simbolo');
		$primary = implode(',',$do->pk);
		logusu('mone',"Moneda ${moneda} CREADA, Descrip: ${descrip}, Activo: ${activo}, Simbolo: ${simbolo}, Omision: ${omision}, Id: ${primary}");
	}

	function _post_update($do){
		$descrip = $do->get('descrip');
		$moneda  = $do->get('moneda');
		$omision = $do->get('omision');
		$activo  = $do->get('activo');
		$simbolo = $do->get('simbolo');
		$primary = implode(',',$do->pk);
		logusu('mone',"Moneda ${moneda} MODIFICADA, Descrip: ${descrip}, Activo: ${activo}, Simbolo: ${simbolo}, Omision: ${omision}, Id: ${primary}");
	}

	function _post_delete($do){
		$descrip = $do->get('descrip');
		$moneda  = $do->get('moneda');
		$omision = $do->get('omision');
		$activo  = $do->get('activo');
		$simbolo = $do->get('simbolo');
		$primary = implode(',',$do->pk);
		logusu('mone',"Moneda ${moneda} ELIMINADA, Descrip: ${descrip}, Activo: ${activo}, Simbolo: ${simbolo}, Omision: ${omision}, Id: ${primary}");
	}
	function traetasa(){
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



		$data['dolar'] = $cambiod;


		echo json_encode($data);
	}
	
	//******************************************************************
	//Cambia precios en sinv
	//
	function sinvprecios($tasa){
		//Cambia precios basados en moneda dolar
		if($tasa>0){
			$cantidad=$this->datasis->dameval("SELECT COUNT(*) AS a FROM sinv WHERE moneda='D'");
			if($cantidad>0){
				$mSQL="
					UPDATE sinv
					SET
					
					tasad=$tasa,
					
					base1=ROUND(IF(based1=0,0,based1*$tasa),2),
					base2=ROUND(IF(based2=0,0,based2*$tasa),2),
					base3=ROUND(IF(based3=0,0,based3*$tasa),2),
					base4=ROUND(IF(based4=0,0,based4*$tasa),2),
					
					precio1=ROUND(IF(preciod1=0,0,preciod1*$tasa),2),
					precio2=ROUND(IF(preciod2=0,0,preciod2*$tasa),2),
					precio3=ROUND(IF(preciod3=0,0,preciod3*$tasa),2),
					precio4=ROUND(IF(preciod4=0,0,preciod4*$tasa),2),
					
					standard  =ROUND(IF(dolar=0,0,dolar*$tasa),2),
					cotizacion=ROUND(IF(cotizaciond=0,0,cotizaciond*$tasa),2)
					
					WHERE moneda='D'";
				$this->db->query($mSQL);
			}
			$cantidad=$this->datasis->dameval("SELECT COUNT(*) AS a FROM sinv WHERE moneda='B'");
			if($cantidad>0){
				$mSQL="
					UPDATE sinv
					SET
					
					tasad=$tasa,
					
					based1=ROUND(IF(base1=0,0,base1/$tasa),4),
					based2=ROUND(IF(base2=0,0,base2/$tasa),4),
					based3=ROUND(IF(base3=0,0,base3/$tasa),4),
					based4=ROUND(IF(base4=0,0,base4/$tasa),4),
					
					preciod1=ROUND(IF(precio1=0,0,precio1/$tasa),4),
					preciod2=ROUND(IF(precio2=0,0,precio2/$tasa),4),
					preciod3=ROUND(IF(precio3=0,0,precio3/$tasa),4),
					preciod4=ROUND(IF(precio4=0,0,precio4/$tasa),4),
					
					dolar      =ROUND(IF(standard=0,0,standard/$tasa),4),
					cotizaciond=ROUND(IF(cotizacion=0,0,cotizacion/$tasa),4)
					
					WHERE moneda='B'";
				$this->db->query($mSQL);
			}
		}
	}

	function instalar(){
		if(!$this->db->table_exists('mone')){
			$mSQL="CREATE TABLE `mone` (
				`moneda` CHAR(3) NOT NULL DEFAULT '',
				`descrip` VARCHAR(20) NULL DEFAULT NULL,
				`base` CHAR(1) NULL DEFAULT NULL,
				`cambio` DECIMAL(12,6) NULL DEFAULT NULL,
				`cambiobs` DECIMAL(13,6) NULL DEFAULT NULL,
				`fechacot` DATE NULL DEFAULT NULL,
				`activo` CHAR(1) NULL DEFAULT 'S',
				`simbolo` VARCHAR(5) NULL DEFAULT NULL,
				`omision` CHAR(1) NULL DEFAULT 'N',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `moneda` (`moneda`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		if(!$this->db->table_exists('monecam')){
			$mSQL="CREATE TABLE `monecam` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`fecha` DATETIME NULL DEFAULT NULL,
				`moneorg` CHAR(3) NULL DEFAULT NULL,
				`moneda` CHAR(3) NULL DEFAULT NULL,
				`cambio` DECIMAL(18,5) NULL DEFAULT NULL,
				`oficial` DECIMAL(18,5) NULL DEFAULT NULL,
				`referencia` DECIMAL(18,5) NULL DEFAULT NULL,
				`usuario` CHAR(12) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `fecha_moneorg_moneda` (`fecha`, `moneorg`, `moneda`)
			)
			COLLATE='utf8_general_ci'";
			$this->db->query($mSQL);
		}


		$campos=$this->db->list_fields('monecam');
		if(!in_array('oficial',   $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN oficial DECIMAL(18,5)    NULL DEFAULT NULL AFTER cambio");
		if(!in_array('referencia',$campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN referencia DECIMAL(18,5) NULL DEFAULT NULL AFTER oficial");
		if(!in_array('estampa',   $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN estampa DATETIME         NULL DEFAULT CURRENT_TIMESTAMP AFTER usuario");
		if(!in_array('mercado1',  $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN mercado1 DECIMAL(18,5) NULL DEFAULT NULL AFTER referencia");
		if(!in_array('mercado2',  $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN mercado2 DECIMAL(18,5) NULL DEFAULT NULL AFTER mercado1");
		if(!in_array('mercado3',  $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN mercado3 DECIMAL(18,5) NULL DEFAULT NULL AFTER mercado2");
		if(!in_array('mercado4',  $campos)) $this->db->query("ALTER TABLE monecam ADD COLUMN mercado4 DECIMAL(18,5) NULL DEFAULT NULL AFTER mercado3");

		$campos=$this->db->list_fields('mone');
		if(!in_array('activo' ,  $campos)) $this->db->query("ALTER TABLE `mone` ADD COLUMN `activo`    CHAR(1) NULL DEFAULT 'S' AFTER `fechacot`");
		if(!in_array('simbolo',  $campos)) $this->db->query("ALTER TABLE `mone` ADD COLUMN `simbolo`   VARCHAR(5) NULL DEFAULT NULL AFTER `activo`");
		if(!in_array('omision',  $campos)) $this->db->query("ALTER TABLE `mone` ADD COLUMN `omision`   CHAR(1) NULL DEFAULT 'N'");
		if(!in_array('mascara',  $campos)) $this->db->query("ALTER TABLE `mone` ADD COLUMN `mascara`   VARCHAR(1) NULL DEFAULT 'N'");
		if(!in_array('funcional',$campos)) $this->db->query("ALTER TABLE `mone` ADD COLUMN `funcional` CHAR(1) NULL DEFAULT 'N'");

		//**************************************************************
		//Modificacion de decimales
		//
		$this->db->query("ALTER TABLE monecam MODIFY cambio	 	DECIMAL(18,5) NULL DEFAULT NULL");
		$this->db->query("ALTER TABLE monecam MODIFY oficial 	DECIMAL(18,5) NULL DEFAULT NULL AFTER cambio");
		$this->db->query("ALTER TABLE monecam MODIFY referencia DECIMAL(18,5) NULL DEFAULT NULL AFTER oficial");
		//$this->db->query("ALTER TABLE monecam MODIFY estampa 	DATETIME      NULL DEFAULT CURRENT_TIMESTAMP AFTER usuario");
		$this->db->query("ALTER TABLE monecam MODIFY mercado1 	DECIMAL(18,5) NULL DEFAULT NULL AFTER referencia");
		$this->db->query("ALTER TABLE monecam MODIFY mercado2 	DECIMAL(18,5) NULL DEFAULT NULL AFTER mercado1");
		$this->db->query("ALTER TABLE monecam MODIFY mercado3 	DECIMAL(18,5) NULL DEFAULT NULL AFTER mercado2");
		$this->db->query("ALTER TABLE monecam MODIFY mercado4 	DECIMAL(18,5) NULL DEFAULT NULL AFTER mercado3");
		//
		//**************************************************************
		
		
		if(!in_array('id',$campos)){
			foreach(array('banc','bmov','bres','bsal','gseragr','gserchi') as $table){
				$this->db->query("ALTER TABLE `${table}` CHANGE COLUMN `moneda` `moneda` CHAR(3) NULL DEFAULT NULL");
				$this->db->query("UPDATE `${table}` SET moneda='USD' WHERE moneda='U$'");
				$this->db->query("UPDATE `${table}` SET moneda='VES' WHERE moneda='Bs'");
				$this->db->query("UPDATE `${table}` SET moneda='ESP' WHERE moneda='PE'");
			}

			$this->db->query("ALTER TABLE `mone` CHANGE COLUMN `moneda` `moneda` CHAR(3) NOT NULL DEFAULT '' FIRST");
			$this->db->simple_query('ALTER TABLE `mone` DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE `mone` ADD UNIQUE INDEX moneda (moneda)');
			$this->db->query('ALTER TABLE `mone` ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');

			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('VES', 'Bolivares'      , 'S','Bs','S','S')");
			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('USD', 'US Dollar'      , 'S','$' ,'S','N')");
			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('COP', 'Peso Colombiano', 'S','$' ,'S','N')");
			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('EUR', 'Euro'           , 'S','€' ,'N','N')");
			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('BRL', 'Real brasilero' , 'S','R$','N','N')");
			$this->db->query("INSERT IGNORE INTO `mone` (`moneda`, `descrip`, `base`,`simbolo`,`activo`, `omision`) VALUES ('ESP', 'Peseta'         , 'S','Pt','N','N')");
			$this->db->query("DELETE FROM `mone` WHERE  `moneda` IN ('PE','U$','Bs')");
		}



		$campos=$this->db->list_fields('sfpa');
		if(!in_array('moneda',$campos)){
			$this->db->query("ALTER TABLE `sfpa` ADD COLUMN `moneda` CHAR(3) NULL DEFAULT 'VES' AFTER `cuentach`, ADD COLUMN `montodiv` DECIMAL(18,2) NULL AFTER `moneda`");
		}

		//En caso de no existir moneda funcional asigna el USD
		$mSQL = $this->datasis->dameval('SELECT COUNT(*) FROM mone WHERE funcional="S"');
		if($mSQL==0){
			$sql = 'UPDATE mone SET funcional = "S" WHERE moneda = "USD"';
			$this->db->query($sql);
		}
		if($mSQL>1){
			$sql = 'UPDATE mone SET funcional = "N" WHERE funcional = "S"';
			$this->db->query($sql);
			$sql = 'UPDATE mone SET funcional = "S" WHERE moneda = "USD"';
			$this->db->query($sql);
		}
	}
}
