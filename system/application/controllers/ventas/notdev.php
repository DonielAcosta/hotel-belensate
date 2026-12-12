<?php

class Notdev extends Controller {
	var $mModulo = 'NOTDEV';
	var $titp    = 'Notas de Devolución';
	var $tits    = 'Notas de Devolución';
	var $url     = 'ventas/notdev/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre('NOTDEV', $ventana=0, $this->titp);
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'14B','titulo'=>'Notas de Devolución','mensaje'=>'Notas de Devolución','panel'=>'TRANSACCIONES','ejecutar'=>'ventas/notdev','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu(800, 600, substr($this->url,0,-1));
		redirect($this->url.'jqdatag');
	}

	//***************************
	//Layout en la Ventana
	//
	//***************************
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
		$grid->wbotonadd(array('id'=>'imprime',  'img'=>'assets/default/images/print.png','alt' => 'Imprimir', 'label'=>'Imprimir Documento'));
		$grid->wbotonadd(array('id'=>'bcargar',  'img'=>'images/arrow_down.png'          ,'alt' => 'Cargar Nota', 'label'=>'Cargar Nota'));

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
			if(typeof el != "undefined"){
				return \'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			}else{
				return "";
			}
		};';

		$param['WestPanel']    = $WestPanel;
		$param['script']       = '';
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('NOTDEV', 'JQ');
		$param['otros']        = $this->datasis->otros('NOTDEV', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);

	}

	//***************************
	//Funciones de los Botones
	//***************************
	function bodyscript($grid0, $grid1){
		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Transaccion invalida</h1>");
			}
		};';

		$bodyscript .= '
		function notdevadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function notdevedit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.status=="P"){
					mId = id;
					$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("open");
					});
				}else{
					$.prompt("<h1>Solo puede editar notas pendientes</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function notdevshow(){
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
		function notdevdel() {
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
			var grid = $("#newapi'.$grid0.'");
			var s;
			s = grid.getGridParam(\'selarrrow\');

			$("#bcargar").hide();
			';

		$bodyscript .= '
		$("#imprime").click(function (){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.iid>0){
					$.prompt("Seleccione si desea imprimir la Nota de cr&eacute;dito o la Nota de devoluci&oacute;n", {
						title: "Que desea Imprimir?",
						buttons: { "NC": true, "Nota Dev.": false },
						submit: function(e,v,m,f){
							if(v){
								window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+ret.iid, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
							}else{
								window.open(\''.site_url('formatos/ver/NOTDEV').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
							}
						}
					});
				}else{
					window.open(\''.site_url('formatos/ver/NOTDEV').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		$bodyscript .= '
		$("#bcargar").click(function (){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.status=="P"){
					var id_sfac=0;
					var s2bot;
					var mprepanom ={
						state0: {
							html: "<h1>Seguro desea cargar esta nota de devoluci&oacute;n?</h1>",
							buttons: { "Si": true, "No": false },
							submit: function(e,v,m,f){
								if(v){
									$.post("'.site_url($this->url.'cargar').'/"+id, { },
										function(data){
											$.prompt.goToState(\'state1\');
											try{
												var json = JSON.parse(data);
												if(json.status == "A"){
													$(\'#in_prome2\').text(json.msj);
													$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
													id_sfac = json.id;
												}else{
													$(\'#in_prome2\').text(json.msj);
												}
											}catch(e){
												$(\'#in_prome2\').text("Hubo un problema, por favor contacte a soporte.");
											}
									});
									return false;
								}
							}
						},
						state1: {
							html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
							focus: 1,
							buttons:  {"Ok":true},
							submit: function(e,v,m,f){
								if(id_sfac>0){
									window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+id_sfac, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
								}
								return true;
							}
						}
					};
					$.prompt(mprepanom);

				}else{
					$.prompt("<h1>La nota debe estar pendiente para cargarla</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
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
									//'.$this->datasis->jwinopen(site_url('formatos/ver/NOTDEV').'/\'+json.pk.id+\'/id\'').';
									return true;
								}else{
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					});
				},
				"Cancelar": function(){
					$("#fedita").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#fedita").html("");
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
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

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


		$grid->addField('cliente');
		$grid->label('Cliente');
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
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('ubica');
		$grid->label('Almac&eacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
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


		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 45,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('notacred');
		$grid->label('# NC');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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


		$grid->addField('observa');
		$grid->label('Observaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('motivo');
		$grid->label('Motivo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('iid');
		$grid->label('IId');
		$grid->params(array(
			'hidden'        => 'true',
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
				if(id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					var ret = $(gridId1).getRowData(id);

					if(ret.status=="P"){
						$("#bcargar").show();
					}else{
						$("#bcargar").hide();
					}
				}
			},
			afterInsertRow:
			function( rid, aData, rowe){
				if(aData.status=="P"){
					$(this).jqGrid( "setCell", rid, "id","", {color:"#FFFFFF", background:"#166D05" });
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('NOTDEV','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('NOTDEV','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('NOTDEV','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('NOTDEV','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: notdevadd, editfunc: notdevedit, delfunc: notdevdel, viewfunc: notdevshow");

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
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
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('notdev');

		$response   = $grid->getData('notdev', array(array()), array(), false, $mWHERE, 'id','desc' );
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
		$mcodp  = "??????";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM notdev WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('notdev', $data);
					echo "Registro Agregado";

					logusu('NOTDEV',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM notdev WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM notdev WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE notdev SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("notdev", $data);
				logusu('NOTDEV',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('notdev', $data);
				logusu('NOTDEV',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM notdev WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM notdev WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM notdev WHERE id=$id ");
				logusu('NOTDEV',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		/*
		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		*/

		/*
		$grid->addField('id_notdev');
		$grid->label('Id_notdev');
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

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('cana');
		$grid->label('Cant.');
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


		$grid->addField('preca');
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


		$grid->addField('tota');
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

		/*
		$grid->addField('lote');
		$grid->label('Lote');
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
	function getdatait($id=0){
		if($id===0){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM notdev");
		}
		if(empty($id)) return '';
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itnotdev WHERE id_notdev=${id}";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult($response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait()
	{
	}

	function buscasinvart($activo='S',$chneg='N'){

		$scli   = $this->input->post('scli');
		$dbscli = $this->db->escape($scli);

		$comodin= $this->datasis->traevalor('COMODIN');
		$mid    = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}
		$qdb  = $this->db->escape($mid.'%');
		$qba  = $this->db->escape($mid);

		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();

			if(empty($alma)){
				$mcana='a.existen';
			}

			if($chneg!='S'){
				$vnega  = trim(strtoupper($this->datasis->traevalor('VENTANEGATIVA')));
				if($vnega=='N'){
					if($gasto<>'S'){
						$wvnega=" AND ${mcana}>0 ";
					}else{
						$wvnega='';
					}
				}else{
					$wvnega='';
				}
			}else{
				$wvnega='';
			}

			$mSQL="SELECT DISTINCT TRIM(a.descrip) AS descrip, TRIM(a.codigo) AS codigo, a.precio1,precio2,precio3,precio4, a.iva,${mcana},a.tipo
				,a.peso, a.ultimo, a.pond, a.fracci
				FROM sinv AS a
				LEFT JOIN barraspos AS b ON a.codigo=b.codigo
				WHERE (a.codigo LIKE ${qdb} OR a.descrip LIKE  ${qdb} OR a.barras LIKE ${qdb} OR b.suplemen=${qba} OR a.alterno LIKE ${qba})
					AND a.tipo='Articulo' ${wvnega}
				ORDER BY a.descrip LIMIT 100";
			$cana=1;

			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				foreach($query->result_array() as  $row) {
					$retArray['label']   = '('.$row['codigo'].') '.$row['descrip'].' - '.round($row['existen'],2);
					$retArray['value']   = $row['codigo'];
					$retArray['codigo']  = $row['codigo'];
					$retArray['cana']    = $cana;
					$retArray['tipo']    = $row['tipo'];
					$retArray['peso']    = floatval($row['peso']);
					$retArray['ultimo']  = $row['ultimo'];
					$retArray['pond']    = $row['pond'];
					$retArray['existen'] = (empty($row['existen']))? 0 : round($row['existen'],2);
					$retArray['fracci']  = floatval($row['fracci']);
					$retArray['descrip'] = $row['descrip'];
					//$retArray['descrip'] = wordwrap($row['descrip'], 25, '<br />');
					$retArray['iva']     = $row['iva'];

					$retArray['descrip'] = (preg_match('//u', $retArray['descrip']))? $retArray['descrip'] : utf8_encode($retArray['descrip']);
					$retArray['codigo']  = (preg_match('//u', $retArray['codigo']))? $retArray['codigo'] : utf8_encode($retArray['codigo']);
					$retArray['label']   = (preg_match('//u', $retArray['label']))? $retArray['label'] : utf8_encode($retArray['label']);
					$retArray['value']   = (preg_match('//u', $retArray['value']))? $retArray['value'] : utf8_encode($retArray['value']);


					if(!empty($scli)){
						$dbcodigo = $this->db->escape($row['codigo']);
						$sql = "SELECT a.preca FROM sitems AS a JOIN sfac AS b ON a.numa=b.numero AND a.tipoa=b.tipo_doc WHERE codigoa=${dbcodigo} AND b.cod_cli=${dbscli} AND a.tipoa='F' GROUP BY a.preca ORDER BY b.fecha DESC LIMIT 10";
						$qq  = $this->db->query($sql);
						foreach($qq->result() as  $rrow){
							$retArray['base'][] = $rrow->preca;
						}
					}else{
						$retArray['base'] = array();
					}
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
	        }
		}
		echo $data;
	}


	//***********************************
	// DataEdit
	//***********************************

	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$do = new DataObject('notdev');
		$do->pointer('sfac' ,'notdev.factura=sfac.numero AND sfac.tipo_doc=\'F\'','sfac.totalg AS sfactotalg, sfac.totals AS sfactotals','left');
		$do->rel_one_to_many('itnotdev','itnotdev',array('id'=>'id_notdev'));
		$do->rel_pointer('itnotdev','sinv','itnotdev.codigo=sinv.codigo','sinv.descrip AS sinvdescrip, sinv.iva AS sinviva');

		$edit = new DataDetails($this->tits, $do);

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

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='';
		$edit->cliente->size =7;
		$edit->cliente->rule='required|existescli';
		$edit->cliente->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->type='inputhidden';
		$edit->nombre->size =52;
		$edit->nombre->maxlength =50;

		$edit->ubica= new dropdownField ('Almac&eacute;n', 'ubica');
		$edit->ubica->options('SELECT ubica,ubides FROM caub WHERE gasto="N" AND invfis="N" AND tipo<>"N" ORDER BY ubides');
		$edit->ubica->style='width:200px;';
		$edit->ubica->rule='required|existecaub';

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =14;
		$edit->monto->maxlength =12;
		$edit->monto->type='inputhidden';

		$edit->status = new inputField('Status','status');
		$edit->status->rule='';
		$edit->status->size =3;
		$edit->status->maxlength =1;

		$edit->factura = new inputField('Factura','factura');
		$edit->factura->rule='required';
		$edit->factura->size =10;
		$edit->factura->maxlength =8;

		$edit->sfactotalg = new inputField('F.Total', 'sfactotalg');
		$edit->sfactotalg->db_name = 'sfactotalg';
		$edit->sfactotalg->pointer = true;
		$edit->sfactotalg->type    ='inputhidden';

		$edit->sfactotals = new inputField('F.Sub-Total', 'sfactotals');
		$edit->sfactotals->db_name = 'sfactotals';
		$edit->sfactotals->pointer = true;
		$edit->sfactotals->type    ='inputhidden';

		$edit->observa = new textareaField('Observaci&oacute;n','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 60;
		$edit->observa->rows = 2;

		$edit->estampa = new autoUpdateField('estampa' ,date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->secu->usuario(),$this->secu->usuario());

		/*$edit->motivo = new inputField('Motivo','motivo');
		$edit->motivo->rule='';
		$edit->motivo->size =7;
		$edit->motivo->maxlength =5;*/


		//******************************************************************
		// Detalle

		$edit->codigo = new inputField('Codigo','codigo_<#i#>');
		$edit->codigo->db_name='codigo';
		$edit->codigo->rule='';
		$edit->codigo->size =12;
		$edit->codigo->maxlength =15;
		$edit->codigo->rule='required';
		$edit->codigo->rel_id ='itnotdev';

		$edit->descrip = new inputField('Descrip','descrip_<#i#>');
		$edit->descrip->db_name='descrip';
		$edit->descrip->type='inputhidden';
		$edit->descrip->rule='';
		$edit->descrip->size =52;
		$edit->descrip->maxlength =50;
		$edit->descrip->rel_id ='itnotdev';

		$edit->cana = new inputField('Cana','cana_<#i#>');
		$edit->cana->db_name='cana';
		$edit->cana->rule='numeric';
		$edit->cana->css_class='inputnum';
		$edit->cana->size =8;
		$edit->cana->maxlength =13;
		$edit->cana->onkeyup  ='importe(<#i#>)';
		$edit->cana->rel_id ='itnotdev';

		$edit->preca = new inputField('Preca','preca_<#i#>');
		$edit->preca->db_name='preca';
		$edit->preca->rule='numeric';
		$edit->preca->css_class='inputnum';
		$edit->preca->size =15;
		$edit->preca->maxlength =13;
		$edit->preca->onchange ='importe(<#i#>)';
		$edit->preca->onkeyup   ='importe(<#i#>)';
		$edit->preca->rel_id ='itnotdev';

		$edit->tota = new inputField('Tota','tota_<#i#>');
		$edit->tota->db_name='tota';
		$edit->tota->type='inputhidden';
		$edit->tota->rule='numeric|mayorcero';
		$edit->tota->css_class='inputnum';
		$edit->tota->size =15;
		$edit->tota->maxlength =13;
		$edit->tota->rel_id ='itnotdev';

		$edit->sinviva = new hiddenField('', 'sinviva_<#i#>');
		$edit->sinviva->db_name   = 'sinviva';
		$edit->sinviva->rel_id    = 'itnotdev';
		$edit->sinviva->pointer   = true;

		/*$edit->lote = new inputField('Lote','lote_<#i#>');
		$edit->lote->db_name='lote';
		$edit->lote->rule='integer';
		$edit->lote->css_class='inputonlynum';
		$edit->lote->size =13;
		$edit->lote->maxlength =11;
		$edit->lote->rel_id ='itnotdev';*/

		//******************************************************************

		$edit->buttons('add_rel');
		$edit->build();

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
				'pk'     =>null,
			);
			echo json_encode($rt);
			return true;
		}

		if($edit->on_show()){
			$conten['form']  =& $edit;
			$this->load->view('view_notdev', $conten);
			return true;
		}
	}

	function _pre_insert($do){
		$do->set('status','P');
		$do->set('iid',0);
		$factura = $do->get('factura');
		$monto   = $do->get('monto');

		$dbfactura = $this->db->escape($factura);
		$totals = $this->datasis->dameval("SELECT totals FROM sfac WHERE numero=${dbfactura} AND tipo_doc='F'");
		if($monto>$totals){
			$do->error_message_ar['pre_ins']='La factura afectada es por un monto menor.';
			return false;
		}



		$maxlin = $this->datasis->traevalor('MAXLIN');
		$cana=$do->count_rel('itnotdev');
		if($cana > $maxlin){
			$do->error_message_ar['pre_ins']='Debe eliminar '.($cana-$maxlin).' por que no caben todos en una forma';
			return false;
		}

		return true;
	}

	function _pre_update($do){
		$status  = $do->get('status');
		$factura = $do->get('factura');
		$monto   = $do->get('monto');

		$dbfactura = $this->db->escape($factura);
		$totals = $this->datasis->dameval("SELECT totals FROM sfac WHERE numero=${dbfactura} AND tipo_doc='F'");
		if($monto>$totals){
			$do->error_message_ar['pre_upd']='La factura afectada es por un monto menor.';
			return false;
		}

		$maxlin = $this->datasis->traevalor('MAXLIN');
		$cana=$do->count_rel('itnotdev');
		if($cana > $maxlin){
			$do->error_message_ar['pre_upd']='Debe eliminar '.($cana-$maxlin).' por que no caben todos en una forma';
			return false;
		}

		if($status=='P'){
			return true;
		}
		$do->error_message_ar['pre_upd']='Solo se puede modificar una nota pendiente';
		return false;
	}

	function _pre_delete($do){
		$status = $do->get('status');
		if($status=='P'){
			return true;
		}
		$do->error_message_ar['pre_del']='Solo se puede eliminar una nota pendiente';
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

	function cargar($id){
		$id = intval($id);
		$rrt=array('status'=>'B','msj'=>'', 'id'=>null);
		if($id>0){
			$mSQL = "SELECT a.factura, a.cliente,b.nombre, a.ubica, b.dire11, b.dire12, c.vd, c.sclisucu,
				b.rifci,c.reduiva, c.sclisucu, c.zona, c.ciudad
				FROM notdev AS a
				JOIN scli   AS b ON a.cliente=b.cliente
				JOIN sfac   AS c ON a.factura=c.numero AND c.tipo_doc='F'
				WHERE a.id=${id}";
			$rowval = $this->datasis->damerow($mSQL);
			if(empty($rowval)){
				$rrt['msj'] = 'No existen la nota de dev.';
				echo json_encode($rrt);
				return false;
			}

			$cliente = $rowval['cliente'];
			$nombre  = $rowval['nombre'];
			$alma    = $rowval['ubica'];
			$factura = $rowval['factura'];
			$reduiva = floatval($rowval['reduiva']);
			$usr     = $this->secu->usuario();
			$estampa = date('Ymd');
			$hora    = date('H:i:s');
			$fecha   = date('Ymd');
			$dbfactura = $this->db->escape($factura);

			$vreduiva = $this->datasis->traevalor('REDUIVA');
			if($vreduiva!='S'){
				$reduiva = 0;
			}else{
				$reduiva = floatval($rowval['reduiva']);
			}

			$dbusr   = $this->db->escape($usr);
			$dbalma  = $this->db->escape($alma);
			if(empty($alma) || empty($cliente) || empty($factura)){
				$rrt['msj'] = 'No se pudo cargar la nota, faltan parametros';
				echo json_encode($rrt);
				return false;
			}

			$con=$this->db->query('SELECT tasa,redutasa,sobretasa FROM civa ORDER BY fecha desc LIMIT 1');
			if($con->num_rows() > 0){
				$t =floatval($con->row('tasa'));
				$rt=floatval($con->row('redutasa'));
				$st=floatval($con->row('sobretasa'));
			}else{
				$rrt['msj'] = 'Debe cargar la tabla de IVA.';
				echo json_encode($rrt);
				return false;
			}

			$tasa = $montasa = $reducida = $monredu = $sobretasa = $monadic = $exento = $totneto = $peso = 0;
			$mSQL = "SELECT a.cliente, a.monto, b.codigo, b.preca, b.cana, b.tota, c.iva, c.peso
			FROM notdev   AS a
			JOIN itnotdev AS b ON a.id=b.id_notdev
			JOIN sinv     AS c ON b.codigo=c.codigo
			WHERE a.status='P' AND a.id=${id}";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$transac  = $this->datasis->fprox_numero('ntransa');

				foreach($query->result() as $row){
					$codigo    = $row->codigo;
					$itiva     = floatval($row->iva);
					$iva       = $row->tota*$itiva/100;
					$itimporte = floatval($row->tota);
					$itcana    = $row->cana;
					$peso     += $row->cana*$row->peso;

					if($itiva-$t==0){
						$montasa+=$itimporte;
					}elseif($itiva-$rt==0){
						$monredu +=$itimporte;
					}elseif($itiva-$st==0){
						$monadic  +=$itimporte;
					}else{
						$exento += $itimporte;
					}
					$totneto += $itimporte;
					$this->datasis->sinvcarga($codigo, $alma, $itcana);
				}
				$tasa     = round($montasa*$t/100 ,2);
				$reducida = round($monredu*$rt/100,2);
				$sobretasa= round($monadic*$st/100,2);
				$rebamonto= round($montasa*$reduiva/100 ,2);

				//Llena smov
				$tipotran = 'SFAC'; //SFAC para crear devolucion o STRA para una NC financiera.
				$motivo   = 'DEVEN';

				//Toma del prefijo
				$prefijo = '';
				$sucursal=$this->secu->getsucursal();
				if(!empty($sucursal)){
					$dbsucu =$this->db->escape($sucursal);
					$prefijo=trim($this->datasis->dameval("SELECT prefijo FROM sucu WHERE codigo=${dbsucu}"));
					if((preg_match('/^[a-zA-Z0-9]+$/',$prefijo)==0) || (preg_match('/^0+$/',$prefijo)>0)){
						$prefijo='';
					}
				}
				//Fin de la toma de prefijo

				$notacred = $this->datasis->fprox_numero('nccli'.$prefijo);
				$len=strlen($prefijo);
				for($jj=0;$jj<$len;$jj++){
					$notacred[$jj]=$prefijo[$jj];
				}
				$iva = $tasa+$reducida+$sobretasa;
				$totalg = $totneto+$iva-$rebamonto;

				$data=array();
				$data['cod_cli']    = $cliente;
				$data['nombre']     = $nombre;
				$data['dire1']      = $rowval['dire11'];
				$data['dire2']      = $rowval['dire12'];
				$data['tipo_doc']   = 'NC';
				$data['numero']     = $notacred;
				$data['fecha']      = $fecha;
				$data['monto']      = $totalg;
				$data['impuesto']   = $iva;
				$data['abonos']     = 0;
				$data['vence']      = $fecha;
				$data['tipo_ref']   = 'DV';
				$data['num_ref']    = $factura;
				$data['observa1']   = 'POR DEVOLUCION DE '.$factura ;
				$data['estampa']    = $estampa;
				$data['hora']       = $hora;
				$data['transac']    = $transac;
				$data['usuario']    = $usr;
				$data['reduiva']    = $reduiva;
				$data['rebamonto']  = $rebamonto;
				if($tipotran=='SFAC'){
					$data['codigo']     = '';
					$data['descrip']    = '';
				}else{
					$data['codigo']     = $motivo;
					$data['descrip']    = $this->datasis->dameval("SELECT nombre FROM botr WHERE codigo='DEVEN'");
				}

				$mSQL = $this->db->insert_string('smov', $data);
				$ban = $this->db->simple_query($mSQL);
				//Fin smov

				if($tipotran=='SFAC'){
					//Crea la devolucion
					$cajero = $this->secu->getcajero();
					$data = array();
					$data['tipo_doc']  = 'D';
					$data['referen']   = 'C';
					$data['numero']    = $notacred;
					$data['fecha']     = $data['vence'] = $fecha;
					$data['vd']        = $rowval['vd'];
					$data['cod_cli']   = $cliente;
					$data['rifci']     = $rowval['rifci'];
					$data['nombre']    = $nombre;
					$data['direc']     = $rowval['dire11'];
					$data['dire1']     = $rowval['dire12'];
					$data['orden']     = '';
					$data['iva']       = $iva;
					$data['inicial']   = 0;
					$data['totals']    = $totneto;
					$data['totalg']    = $totalg;
					$data['observa']   = 'Nota de  dev. '.$id;
					$data['observ1']   = '';
					$data['cajero']    = $cajero;
					$data['almacen']   = $alma;
					$data['peso']      = $peso;
					$data['factura']   = $factura;
					$data['pedido']    = '';
					$data['usuario']   = $usr;
					$data['estampa']   = $estampa;
					$data['hora']      = $hora;
					$data['transac']   = $transac;
					$data['zona']      = '';
					$data['exento']    = $exento;
					$data['tasa']      = $tasa ;
					$data['reducida']  = $reducida;
					$data['sobretasa'] = $sobretasa;
					$data['montasa']   = $montasa;
					$data['monredu']   = $monredu;
					$data['monadic']   = $monadic;
					$data['reduiva']   = $reduiva;
					$data['rebamonto'] = $rebamonto;
					$data['sclisucu']  = $rowval['sclisucu'];
					$data['zona']      = $rowval['zona'];
					$data['ciudad']    = $rowval['ciudad'];
					$mSQL = $this->db->insert_string('sfac', $data);
					$ban = $this->db->simple_query($mSQL);
					$id_insert = $this->db->insert_id();

					$mSQL = "INSERT INTO sitems (`tipoa`, `numa`, `codigoa`, `desca`, `cana`, `preca`, `tota`, `iva`, `fecha`, `vendedor`, `costo`, `pos`, `pvp`, `comision`, `cajero`,
					`mostrado`, `usuario`, `estampa`, `hora`, `transac`, `despacha`, `flote`, `precio4`, `detalle`, `fdespacha`, `udespacha`, `combo`, `descuento`, `descu`, `lote`, `bonifica`, `id_sfac`, `recurso`, `upago`, `contrato`)
					SELECT
						'D' AS tipoa ,'${notacred}'  AS numa, c.codigo AS codigoa
						, c.descrip AS desca, b.cana  AS cana
						, b.preca AS preca, b.tota AS tota, c.iva AS iva
						, '${fecha}'  AS fecha, '${fecha}'  AS vendedor, c.pond  AS costo
						,0  AS pos,0  AS pvp,0  AS comision,'${cajero}' AS cajero
						,ROUND(b.preca*(100+c.iva)/100,2) AS mostrado
						,'${usr}' AS usuario,'${estampa}' AS estampa,'${hora}' AS hora
						,'${transac}' AS transac,NULL AS despacha,NULL AS flote
						,c.precio4 AS precio4, ''  AS detalle #impresora
						,NULL AS fdespacha ,NULL AS udespacha
						,''   AS combo ,0    AS descuento
						,0    AS descu ,NULL AS lote
						,0    AS bonifica, ${id_insert} AS id_sfac
						,''   AS recurso ,NULL AS upago
						,NULL AS contrato
						FROM notdev     AS a
						JOIN itnotdev   AS b ON a.id=b.id_notdev
						JOIN sinv       AS c ON b.codigo=c.codigo
						WHERE a.id=${id}";
					$ban = $this->db->simple_query($mSQL);
					//Fin de la devolucion
				}else{
					//Crea stra
					$nstra = $this->datasis->fprox_numero('nstra');
					$dbnstra= $this->db->escape($nstra);
					$mSQL   = "INSERT INTO stra (`numero`,`fecha`,`envia`,`recibe`,`observ1`,`usuario`,`estampa`,`hora`,`transac`)
						VALUES (${dbnstra},'${fecha}','AJUS',${dbalma},'Nota de dev. ${id} cliente ${cliente} ',${dbusr},'${estampa}','${hora}','${transac}')";
					$ban = $this->db->simple_query($mSQL);
					$id_insert = $this->db->insert_id();

					$mSQL="INSERT INTO itstra (`numero`,`codigo`,`descrip`,`cantidad`)
						SELECT ${nstra},a.codigo, b.descrip,a.cana FROM itnotdev AS a JOIN sinv AS b ON a.codigo=b.codigo WHERE a.id_notdev=${id}";
					$ban = $this->db->simple_query($mSQL);
					//Fin de stra
				}

				$mSQL="UPDATE notdev SET status='C', transac='${transac}',notacred='${notacred}', motivo='${motivo}', iid=${id_insert} WHERE id=${id}";
				$ban = $this->db->simple_query($mSQL);

				$rrt['id']     = $id_insert;
				$rrt['status'] = 'A';
				$rrt['msj']    = 'Nota de devolucion cargada';
				echo json_encode($rrt);
				return true;
			}else{
				$rrt['msj'] = 'Nota de devolucion sin productos, no se puede cargar';
				echo json_encode($rrt);
				return false;
			}
		}else{
			$rrt['msj'] = 'ID invalido';
			echo json_encode($rrt);
			return false;
		}
	}

	function instalar(){
		if (!$this->db->table_exists('notdev')) {
			$mSQL="CREATE TABLE `notdev` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`cliente` CHAR(5) NULL DEFAULT NULL,
				`nombre` VARCHAR(50) NULL DEFAULT NULL,
				`ubica` VARCHAR(4) NULL DEFAULT NULL,
				`monto` DECIMAL(12,2) NULL DEFAULT NULL,
				`status` CHAR(1) NULL DEFAULT NULL,
				`factura` VARCHAR(8) NULL DEFAULT NULL,
				`notacred` VARCHAR(8) NULL DEFAULT NULL,
				`transac` VARCHAR(8) NULL DEFAULT NULL,
				`observa` TEXT NULL,
				`motivo` CHAR(5) NULL DEFAULT NULL,
				`estampa` DATETIME NULL DEFAULT NULL,
				`usuario` VARCHAR(12) NULL DEFAULT NULL,
				`iid` INT(11) NULL,
				PRIMARY KEY (`id`),
				INDEX `cliente` (`cliente`)
			)
			COMMENT='Notas de devolucion'
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}
		//$campos=$this->db->list_fields('notdev');
		//if(!in_array('<#campo#>',$campos)){ }

		if(!$this->db->table_exists('itnotdev')){
			$mSQL="CREATE TABLE `itnotdev` (
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `id_notdev` int(11) DEFAULT '0',
			  `codigo` varchar(15) DEFAULT '0',
			  `descrip` varchar(50) DEFAULT '0',
			  `cana` decimal(13,3) DEFAULT '0.000',
			  `preca` decimal(13,2) DEFAULT '0.000',
			  `tota` decimal(13,2) DEFAULT '0.000',
			  `lote` int(11) DEFAULT '0',
			  PRIMARY KEY (`id`),
			  KEY `id_notdev` (`id_notdev`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}
		//$campos=$this->db->list_fields('itnotdev');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}
