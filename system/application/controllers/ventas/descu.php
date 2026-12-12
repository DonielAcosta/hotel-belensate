<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Descu extends Controller {
	var $mModulo = 'DESCU';
	var $titp    = 'Condicion de Descuentos';
	var $tits    = 'Condicion de Descuentos';
	var $url     = 'ventas/descu/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'DESCU', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'19Z','titulo'=>'Condicion de Descuentos','mensaje'=>'Condicion de Descuentos','panel'=>'REGISTROS','ejecutar'=>'ventas/descu','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>600,'alto'=>800));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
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
		//$grid->wbotonadd(array("id"=>"funcion",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Ejemplo"));
		$WestPanel = $grid->deploywestp();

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
		$param['listados']     = $this->datasis->listados('DESCU', 'JQ');
		$param['otros']        = $this->datasis->otros('DESCU', 'JQ');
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
	function bodyscript($grid0, $grid1){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;
		
		/*
		$bodyscript .= $this->jqdatagrid->bsshow('descu', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'descu', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'descu', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('descu', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		*/

		$bodyscript .= '
		function descuadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog("open");
			})
		};';

		$bodyscript .= '
		function descuedit(){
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
		function descushow(){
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
		function descudel(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				xestatus = "del";
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("'.$ngrid.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								$.prompt("Registro eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								$.prompt("Registro no se puede eliminado");
							}
						}catch(e){
							$("#fborra").html(data);
							$("#fborra").dialog( "open" );
						}
					});
					$("#newapi'.$grid0.'").trigger("reloadGrid");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function itmoneadd(){
			$.post("'.site_url($this->url.'dataeditit/create').'",
			function(data){
				var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(id){
					$("#fedita").html(data);
					$("#fedita").dialog("open");
					$("#tipofp").val(ret.tipo);
					$("#moneda").val(ret.moneda);
					/*$("#tipofp").prop("disabled", true);*/
					/*$("#fecha").prop("disabled", true);*/
					$("#descu").focus();
				}else{
					$.prompt("<h1>Debe seleccionar una forma de pago primero</h1>");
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
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('activo');
		$grid->label('Activo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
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
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				if(aData.moneda == "USD"){
					$(this).jqGrid( "setCell", rid, "moneda","", {color:"#000000", background:"#B1DCB1"},{title:"Activo"});
				}
				if(aData.moneda == "EUR"){
					$(this).jqGrid( "setCell", rid, "moneda","", {color:"#000000", background:"#CBDAE8"},{title:"Activo"});
				}
				if(aData.moneda == "COP"){
					$(this).jqGrid( "setCell", rid, "moneda","", {color:"#000000", background:"#DDD0B8"},{title:"Activo"});
				}
				if(aData.activo == "N"){
					$(this).jqGrid( "setCell", rid, "activo","", {color:"#000000", background:"#E51919"},{title:"Activo"});
				}
			}'
		);

		$grid->setOnSelectRow('
			function(id){
				if(id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('DESCU','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('DESCU','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('DESCU','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('DESCU','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: descuadd, editfunc: descuedit, delfunc: descudel, viewfunc: descushow");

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
		$mWHERE = $grid->geneTopWhere('descu');

		$response   = $grid->getData('descu', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM descu WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('descu', $data);
					echo "Registro Agregado";

					logusu('DESCU',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM descu WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM descu WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE descu SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("descu", $data);
				logusu('DESCU',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('descu', $data);
				logusu('DESCU',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM descu WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM descu WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM descu WHERE id=$id ");
				logusu('DESCU',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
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


		$grid->addField('tipofp');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('descu');
		$grid->label('Descuento %');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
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


		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setShrinkToFit('false');

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				if(aData.moneda == "USD"){
					$(this).jqGrid( "setCell", rid, "moneda","", {color:"#000000", background:"#B1DCB1"},{title:"Activo"});
				}
				if(aData.moneda == "EUR"){
					$(this).jqGrid( "setCell", rid, "moneda","", {color:"#000000", background:"#CBDAE8"},{title:"Activo"});
				}
				if(aData.moneda == "COP"){
					$(this).jqGrid( "setCell", rid, "moneda","", {color:"#000000", background:"#DDD0B8"},{title:"Activo"});
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");


		$grid->setOndblClickRow('');
		$grid->setAdd(    $this->datasis->sidapuede('DESCU','INCLUIR%' ));
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(false);
		/*
		$grid->setEdit(   $this->datasis->sidapuede('DESCU','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('DESCU','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('DESCU','BUSQUEDA%'));
		*/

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
			$id = $this->datasis->dameval("SELECT MAX(id) FROM descu");
		}
		if(empty($id)) return '';
		$moneda   = $this->datasis->dameval("SELECT tipo FROM descu WHERE id=${id}");
		$dbmoneda = $this->db->escape($moneda);
		$grid     = $this->jqdatagrid;
		$mSQL     = "SELECT * FROM itdescu WHERE tipofp=${dbmoneda} ORDER BY fecha DESC";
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
	// Edicion Detalle

	function dataeditit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'itdescu');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insertit');
		$edit->post_process('update','_post_updateit');
		$edit->post_process('delete','_post_deleteit');
		$edit->pre_process('insert', '_pre_insertit' );
		$edit->pre_process('update', '_pre_updateit' );
		$edit->pre_process('delete', '_pre_deleteit' );

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->size =20;
		$edit->fecha->maxlength =20;
		$edit->fecha->insertValue=date('Y-m-d H:i:s');
		$edit->fecha->calendar = false;
		
		$edit->tipofp = new inputField('Tipo','tipofp');
		$edit->tipofp->rule='';
		$edit->tipofp->size =4;
		$edit->tipofp->maxlength =2;

		$edit->descu = new inputField('<b>Descuento</b>','descu');
		$edit->descu->rule='required|mayorcero|numeric';
		$edit->descu->css_class='inputnum';
		$edit->descu->size = 6;
		$edit->descu->maxlength = 6;
		$edit->descu->append('%');
		$edit->descu->group = 'Descuento';

		$edit->moneda = new inputField('Moneda','moneda');
		$edit->moneda->rule='';
		$edit->moneda->size =4;
		$edit->moneda->maxlength =3;

		$edit->usuario = new autoUpdateField('usuario',$this->secu->usuario(),$this->secu->usuario());

		//$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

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
			//$conten['form']  =&  $edit;
			//$data['content']  =  $this->load->view('view_descu', $conten, false);
		}
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'descu');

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

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->option('','Ninguno');
		$edit->tipo->options('SELECT tipo, nombre FROM tarjeta WHERE activo=\'S\' ORDER BY nombre');
		$edit->tipo->style    = 'width:160px;';
		$edit->tipo->onchange= 'btipo();';

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =22;
		$edit->descrip->maxlength =20;

		$edit->moneda = new inputField('Moneda','moneda');
		$edit->moneda->rule='';
		$edit->moneda->size =4;
		$edit->moneda->maxlength =3;

		$edit->activo = new checkboxField('Activo', 'activo', 'S','N');
		$edit->activo->insertValue='S';
		$edit->activo->rule='enum[S,N]';

		$edit->usuario = new autoUpdateField('usuario',$this->secu->usuario(),$this->secu->usuario());

		//$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			//echo $edit->output;
			$conten['form']  =&  $edit;
			$data['content']  =  $this->load->view('view_descu', $conten, false);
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
		$id 	= $do->get('id');
		$tipo 	= $do->get('tipo');
		$dbtipo	= $this->db->escape($tipo);

		$mSQL	= "SELECT COUNT(*) FROM itdescu WHERE tipofp=$dbtipo";
		$cana	= floatval($this->datasis->dameval($mSQL));
		if($cana>0){
			$do->error_message_ar['pre_del']='La forma de pago contiene historico de porcentaje';
			return false;
		}

		$do->error_message_ar['pre_del']='';
		return true;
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
		$id = $do->get('id');
		
		$this->db->where('id', $id);
		$this->db->delete('iddescu');

		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	//Funciones it
	function _pre_insertit($do){
		$fecha = date('Y-m-d H:i:s');
		$do->set('fecha',$fecha);
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_updateit($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_deleteit($do){
		$do->error_message_ar['pre_del']='';
		return false;
	}

	function _post_insertit($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_updateit($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_deleteit($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	//******************************************************************
	// BUSCA DATOS EN TARJETA
	//
	function buscatipo(){
		$data		= array();
		$codigo		= $this->input->post('tipo');
		$dbcodigo	= $this->db->escape($codigo);
		$mSQL 		= "SELECT nombre,moneda FROM tarjeta WHERE tipo=${dbcodigo}";
		$rows		= $this->datasis->damerow($mSQL);
		$data['nombre']= $rows['nombre'];
		$data['moneda']= $rows['moneda'];
		echo json_encode($data);
	}

	function instalar(){
		if (!$this->db->table_exists('descu')) {
			$mSQL="CREATE TABLE `descu` (
			  `tipo` varchar(2) NOT NULL DEFAULT '',
			  `descrip` varchar(20) DEFAULT '',
			  `moneda` VARCHAR(3) NOT NULL DEFAULT 'USD',
			  `activo` VARCHAR(1) NOT NULL DEFAULT 'S',
			  `usuario` VARCHAR(12) NULL DEFAULT NULL,
			  `estampa` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `tipo` (`tipo`)
			) ENGINE=Aria DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci PAGE_CHECKSUM=1 COMMENT='Descuentos'";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('descu');
		//if(!in_array('<#campo#>',$campos)){ }

		if (!$this->db->table_exists('itdescu')) {
			$mSQL="CREATE TABLE `itdescu` (
				`fecha` DATETIME NULL DEFAULT NULL,
				`tipofp` VARCHAR(2) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`descu` DECIMAL(5,2) UNSIGNED NOT NULL DEFAULT '0.00',
				`moneda` VARCHAR(3) NOT NULL DEFAULT 'USD' COLLATE 'latin1_swedish_ci',
				`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `fecha` (`fecha`, `tipofp`) USING BTREE
			)
			COMMENT='Detalles de descuentos'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}

		$mSQL = "SELECT COUNT(*) FROM descu";
		$cana = floatval($this->datasis->dameval($mSQL));
		if($cana==0){
			$mSQL = "SELECT tipo,nombre,moneda FROM tarjeta WHERE moneda !='VES' AND moneda IS NOT NULL";
			$query= $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$data = array();
					$data['tipo']	= trim($row->tipo);
					$data['descrip']= trim($row->nombre);
					$data['moneda']	= trim($row->moneda);
					$this->db->insert('descu',$data);
				}
			}
		}
	}
}

?>