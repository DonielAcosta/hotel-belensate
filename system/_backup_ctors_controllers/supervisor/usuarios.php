<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
$funciones = "";
class Usuarios extends Controller {
	var $mModulo='usuarios';
	var $titp = 'Usuarios del Sistema';
	var $tits = 'Usuarios del Sistema';
	var $url  = 'supervisor/usuarios/';

	function Usuarios(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
	}

	function index(){
		$this->instalar();
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	///
	function jqdatag(){
		$this->datasis->modulo_id(901,1);
		$grid = $this->defgrid();
		$grid->setHeight('$("#RightPane").height()-100');
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		if($this->datasis->sidapuede('USERS','MODIFICA%')){
			$grid->wbotonadd(array('id'=>'camclave',   'img'=>'images/candado.png',  'alt' => 'Cambiar Clave', 'label'=>'Cambiar Clave', 'tema'=>'anexos'));
		}
		$WestPanel = $grid->deploywestp();

		$funciones = '';

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['funciones']   = $funciones;
		$param['listados']    = $this->datasis->listados('USUARIO', 'JQ');
		$param['otros']       = $this->datasis->otros('USUARIO', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}


	//******************************************************************
	// Body Script
	//
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= '
		function usuarioadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function usuarioedit(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").getRowData(id);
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
		function usuarioshow(){
			var id  = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("'.$ngrid.'").getRowData(id);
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
		function usuariodel() {
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("'.$ngrid.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Registro eliminado");
								jQuery("'.$ngrid.'").trigger("reloadGrid");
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
			var grid = jQuery("'.$ngrid.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 450, width: 580, modal: true,
			buttons: {
				"Guardar": function() {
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
									$.prompt("<h1>Registro Guardado</h1>",{
										submit: function(e,v,m,f){
											setTimeout(function(){ $("'.$ngrid.'").jqGrid(\'setSelection\',json.pk.id);}, 500);
										}}
									);
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									idactual = json.pk.id;
									return true;
								} else {
									$.prompt(json.mensaje);
								}
							} catch(e){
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
			autoOpen: false, height: 300, width: 400, modal: true,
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
					jQuery("'.$ngrid.'").trigger("reloadGrid");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				jQuery("'.$ngrid.'").trigger("reloadGrid");
				$("#fborra").html("");
			}
		});';

		$bodyscript .= '});'."\n";

		$bodyscript .= '
		jQuery("#camclave").click( function(){
			var id = jQuery("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = jQuery("'.$ngrid.'").jqGrid(\'getRowData\',id);
				$.get(\''.site_url('supervisor/usuarios/cclave').'/\'+id ,function(data){
					$.prompt(data,{
						buttons: { Guardar: true, Cancelar: false },
						focus: 1,
						submit: function(e,v,m,f){
							if(v == true){
								if(f.us_clave1 == f.us_clave){

									$.ajax({
										type: "POST",
										url:  $("#fclave").attr("action"),
										data: $("#fclave").serialize(),
										dataType: "json",
										success: function(data){
											if(data.status=="B"){
												alert(data.msj);
											}
										}
									});

								}else{
									m.children(\'#error\').html("ERROR: Claves Diferentes!!! intente de nuevo...");
									return false;
								}
							}
						}
					});
				});
			}else{
				$.prompt("<h2>Por favor Seleccione un Usuario</h2>");
			}
		});';

		$bodyscript .= '</script>';
		return $bodyscript;
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';

		// cajero
		$iscaja = $this->datasis->istabla('scaj');

		$grid  = new $this->jqdatagrid;

		$grid->addField('us_codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 12 }',
		));


		$grid->addField('us_nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('cedula');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('activo');
		$grid->label('Activo');
		$grid->params(array(
			'align'       => "'center'",
			'width'       => 40,
			'editable'    => 'false',
			'edittype'    => "'checkbox'",
			'search'      => 'false',
			'editrules'   => '{ required:true}',
			'editoptions' => '{value: "S:N" }'
		));

		$grid->addField('supervisor');
		$grid->label('Super');
		$grid->params(array(
			'align'       => "'center'",
			'width'       => 40,
			'editable'    => 'false',
			'edittype'    => "'checkbox'",
			'search'      => 'false',
			'editrules'   => '{ required:true}',
			'editoptions' => '{value: "S:N" }',
			'formoptions'   => '{ label:"Supervisor" }'
		));

		$grid->addField('remoto');
		$grid->label('A.Remoto');
		$grid->params(array(
			'align'       => "'center'",
			'width'       => 50,
			'editable'    => 'false',
			'edittype'    => "'checkbox'",
			'search'      => 'false',
			'editrules'   => '{ required:true}',
			'editoptions' => '{value: "S:N" }',
			'formoptions'   => '{ label:"Acceso Remoto" }'
		));

			/*aumento aqui*/
		$grid->addField('aumento');
		$grid->label('A.Aumento');
		$grid->params(array(
			'align'       => "'center'",
			'width'       => 50,
			'editable'    => 'false',
			'edittype'    => "'checkbox'",
			'search'      => 'false',
			'editrules'   => '{ required:true}',
			'editoptions' => '{value: "S:N" }',
			'formoptions'   => '{ label:"Permitir Aumento" }'
		));

		if($iscaja){
			$mSQL = "SELECT TRIM(vendedor) vendedor, CONCAT(trim(vendedor), ' ', trim(nombre)) nombre FROM vend ORDER BY vendedor ";
			$grid->addField('vendedor');
			$grid->label('Vende');
			$grid->params(array(
				'align'         => "'center'",
				'width'         => 50,
				'editable'      => $editar,
				'edittype'      => "'select'",
				'formoptions'   => '{ label:"Vendedor" }'
			));

			$mSQL = "SELECT cajero, CONCAT(cajero, ' ', nombre) nombre FROM scaj ORDER BY nombre";
			$grid->addField('cajero');
			$grid->label('Cajero');
			$grid->params(array(
				'align'    => "'center'",
				'width'         => 50,
				'editable'      => $editar,
				'edittype'      => "'select'",
				//'editoptions'   => '{ value: '.$link.', style:"width:250px "}',
			));
			
			$descuusu = $this->datasis->traevalor('DESCUUSU','Permite el descuento en FC por usuario');
			if($descuusu=='S'){
				$grid->addField('descuento');
				$grid->label('Descuento');
				$grid->params(array(
					'search'        => 'true',
					'editable'      => $editar,
					'align'         => "'right'",
					'edittype'      => "'text'",
					'width'         => 60,
					'editrules'     => '{ required:true }',
					'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
					'formatter'     => "'number'",
					'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
				));
			}

			$mSQL = "SELECT ubica, CONCAT(ubica, ' ', ubides) ubides FROM caub WHERE gasto='N' AND invfis='N' ORDER BY ubica ";
			$grid->addField('almacen');
			$grid->label('Almacen');
			$grid->params(array(
				'align'         => "'center'",
				'width'         => 50,
				'editable'      => $editar,
				'edittype'      => "'select'",
				//'editoptions'   => '{ value: '.$link.', style:"width:250px" }',
			));

			$grid->addField('sucursal');
			$grid->label('Sucursal');
			$grid->params(array(
				'align'    => "'center'",
				'width'         => 50,
				'editable'      => $editar,
				'edittype'      => "'select'",
			));

		}

		$grid->addField('us_clave');
		$grid->label('Clave');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'password'",
			'hidden'        => 'true',
			'editrules'     => '{edithidden:true, required:true}'
		));

		$grid->addField('us_fechae');
		$grid->label('Entrada');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('uuid');
		$grid->label('Movil UUID');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 200,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}'
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 40,
			'editable' => 'false',
			'search'   => 'false'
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

		//$grid->setOndblClickRow('');
		$grid->setAdd(    $this->datasis->sidapuede('USERS','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('USERS','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('USERS','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('USERS','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: usuarioadd, editfunc: usuarioedit, delfunc: usuariodel, viewfunc: usuarioshow');

		//$grid->setGridComplete("cosas");


		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		$descuusu = $this->datasis->traevalor('DESCUUSU','Permite el descuento en FC por usuario');
		if($descuusu=='S'){

			$grid->setAfterInsertRow('
				function(rid, aData, rowe){
					if(aData.activo == "N"){
						$(this).jqGrid( "setCell", rid, "activo","", {color:"#FFFFFF", background:"#FF5454"},{title:"No"});
					}else if(aData.activo == "S"){
						$(this).jqGrid( "setCell", rid, "activo","", {color:"#FFFFFF", background:"#5BDB5B"},{title:"Si"});
					}
	
					if(aData.remoto == "S"){
						$(this).jqGrid( "setCell", rid, "remoto","", {color:"#FFFFFF", background:"#0000EC"},{title:"Si"});
					}
	
					if(aData.supervisor == "S"){
						$(this).jqGrid( "setCell", rid, "supervisor","", {color:"#FF5454"},{title:"Si"});
					}
					
					if(aData.descuento > 0){
						$(this).jqGrid( "setCell", rid, "descuento","", {color:"#FFFFFF", background:"#0000FF"},{title:"Si"});
					}else{
						$(this).jqGrid( "setCell", rid, "descuento","", {color:"#FFFFFF", background:"#008000"},{title:"Si"});
					}
				}'
			);
		}else{
			$grid->setAfterInsertRow('
				function(rid, aData, rowe){
					if(aData.activo == "N"){
						$(this).jqGrid( "setCell", rid, "activo","", {color:"#FFFFFF", background:"#FF5454"},{title:"No"});
					}else if(aData.activo == "S"){
						$(this).jqGrid( "setCell", rid, "activo","", {color:"#FFFFFF", background:"#5BDB5B"},{title:"Si"});
					}
	
					if(aData.remoto == "S"){
						$(this).jqGrid( "setCell", rid, "remoto","", {color:"#FFFFFF", background:"#0000EC"},{title:"Si"});
					}
	
					if(aData.supervisor == "S"){
						$(this).jqGrid( "setCell", rid, "supervisor","", {color:"#FF5454"},{title:"Si"});
					}
				}'
			);
		}


		#show/hide navigations buttons
		/*$grid->setAdd(true);
		$grid->setEdit(true);
		$grid->setDelete(true);
		$grid->setSearch(true);*/
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: usuarioadd, editfunc: usuarioedit, delfunc: usuariodel, viewfunc: usuarioshow');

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
		$mWHERE = $grid->geneTopWhere('usuario');

		$response   = $grid->getData('usuario', array(array()), array(), false, $mWHERE, 'us_nombre' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setData(){
		//$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);

		if($oper == 'add'){
			echo 'Deshabilitado';
		}elseif($oper == 'edit'){


			$posibles=array('uuid');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			$row = $this->datasis->damerow("SELECT us_codigo,uuid FROM usuario WHERE id=${id}");
			if(empty($row)){
				echo 'Registro no encontrado';
				return false;
			}
			$uuid   = $row['uuid'];
			$codigo = $row['us_codigo'];

			if(isset($data['uuid'])){
				if($data['uuid'] == $uuid){
					unset($data['uuid']);
				}else{
					$data['uuid']=trim($data['uuid']);
				}
			}

			if(count($data)>0){
				$this->db->where('id'      , $id);
				$this->db->update('usuario', $data);
				logusu('usuario','Usuario '.$codigo.' UUID: '.$uuid.' -> '.$data['uuid'].'  MODIFICADO');
			}
			echo 'Registro Modificado';
		}elseif($oper == 'del'){
			echo 'Deshabilitado';
		}
	}

	function cambiaclave(){
		echo anchor( site_url('usuarios/cambiac'), img(array('src'=>'images/llave.png', 'height' => 16, 'alt'=>'Cambiar Clave', 'title'=>'Cambiar Clave', 'border'=>'0')) ) ;
	}

	//******************************************************************
	//
	//
	function dataedit(){
		$this->datasis->modulo_id(901,1);
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$iscaja = $this->datasis->istabla('scaj');

		$edit = new DataEdit('', 'usuario');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->script($script,'create');
		$edit->script($script,'modify');

		$edit->pre_process( 'delete','_pre_delete');
		$edit->pre_process( 'insert','_pre_insert');
		$edit->pre_process( 'update','_pre_update');

		$edit->post_process('delete','_pos_delete');
		$edit->post_process('insert','_pos_insert');
		$edit->post_process('update','_pos_update');

		$edit->us_codigo = new inputField('C&oacute;digo', 'us_codigo');
		$edit->us_codigo->rule = 'strtoupper|required|unique';
		$edit->us_codigo->mode = 'autohide';
		$edit->us_codigo->size = 20;
		$edit->us_codigo->maxlength = 15;

		$edit->us_nombre = new inputField('Nombre', 'us_nombre');
		$edit->us_nombre->rule = 'strtoupper|required';
		$edit->us_nombre->size = 30;

		$edit->activo = new checkboxField('Activo', 'activo', 'S','N');
		$edit->activo->insertValue='S';
		$edit->activo->rule='enum[S,N]';

		$edit->tipo = new dropdownField('Tipo', 'tipo');
		$edit->tipo->option('U','Usuario');
		$edit->tipo->option('C','Cliente');
		$edit->tipo->option('P','Proveedor');
		$edit->tipo->style='width:100px';


		if($iscaja){
			$edit->almacen = new dropdownField('Almac&eacute;n', 'almacen');
			$edit->almacen->option('','Ninguno');
			$edit->almacen->options("SELECT TRIM(ubica) AS ubica, CONCAT_WS('-',ubica,ubides) AS descrip FROM caub WHERE invfis<>'S' AND gasto<>'S' ORDER BY ubica");
			$edit->almacen->rule = 'existecaub';
			$edit->almacen->style='width:150px';

			$edit->vendedor = new dropdownField('Vendedor', 'vendedor');
			$edit->vendedor->option('','Ninguno');
			$edit->vendedor->options("SELECT TRIM(vendedor) AS ven, CONCAT(vendedor,'-',nombre) AS nom FROM vend WHERE tipo IN ('V','A') ORDER BY vendedor");
			$edit->vendedor->rule = 'existevend|trim';
			$edit->vendedor->style='width:150px';

			$edit->cajero = new dropdownField('Cajero', 'cajero');
			$edit->cajero->option('','Ninguno');
			$edit->cajero->options("SELECT TRIM(cajero) cajero, CONCAT_WS('-',trim(cajero), nombre) AS descri FROM scaj ORDER BY nombre");
			$edit->cajero->rule = 'existescaj';
			$edit->cajero->style='width:150px';
			
			$descuusu = $this->datasis->traevalor('DESCUUSU','Permite el descuento en FC por usuario');
			if($descuusu=='S'){
				$edit->descuento = new inputField('Descuento', 'descuento');
				$edit->descuento->css_class='inputnum';
				$edit->descuento->rule='numeric';
				$edit->descuento->insertValue = '0';
				$edit->descuento->maxlength = 5;
				$edit->descuento->size = 5;
				$edit->descuento->max  = 99;
				//$edit->descuento->append('% Tope de descuento en facturaci&oacute;n');
				
				$valorr = $edit->getval('descuento');
				if($valorr>99){
					echo 'Valor del descuento muy alto';
					return false;
				}
			}
		}

		$edit->cedula = new inputField('Cedula', 'cedula');
		$edit->cedula->rule = 'trim|strtoupper|required|chci';
		$edit->cedula->maxlength =11;
		$edit->cedula->size =13;

		$edit->sucursal = new dropdownField('Sucursal','sucursal');
		$edit->sucursal->option('','Ninguno');
		$edit->sucursal->options("SELECT TRIM(codigo) codigo, CONCAT(TRIM(codigo),' ',TRIM(sucursal)) sucursal FROM sucu ORDER BY codigo");
		$edit->sucursal->rule = 'existesucu';
		$edit->sucursal->style='width:150px';

		if($this->secu->essuper()){
			$edit->supervisor = new checkboxField('Es Supervisor', 'supervisor', 'S','N');
			$edit->supervisor->insertValue='N';
			$edit->supervisor->rule='enum[S,N]';
		}else{
			$edit->supervisor = new autoUpdateField('supervisor','N','N');
		}

		$edit->pers = new dropdownField('Trabajador', 'pers');
		$edit->pers->option('','Ninguno');
		$edit->pers->options("SELECT TRIM(codigo) AS cod, CONCAT(nombre,' ',apellido) AS val FROM pers WHERE status NOT IN ('R') ORDER BY nombre,apellido");
		$edit->pers->style='width:150px';

		$edit->uuid = new inputField('Movil UUID','uuid');
		$edit->uuid->rule ='unique';
		$edit->uuid->size =32;
		$edit->uuid->maxlength =100;
		$edit->uuid->append('Solo para dispositivo movil de pedidos');

		$edit->propio = new checkboxField('Solo ver los propios', 'propio', 'S','N');
		$edit->propio->insertValue='S';
		$edit->propio->rule='enum[S,N]';

		$edit->remoto = new checkboxField('Permite acceso remoto', 'remoto', 'S','N');
		$edit->remoto->insertValue='N';
		$edit->remoto->rule='enum[S,N]';

		/*permiso para aumentar precios*/
		$edit->aumento = new checkboxField('Permite aumentar Precios', 'aumento', 'S','N');
		$edit->aumento->insertValue='N';
		$edit->aumento->rule='enum[S,N]';
/*
		$edit->especial = new inputField('Especial','especial');
		$edit->especial->rule='';
		$edit->especial->size =17;
		$edit->especial->maxlength =15;
*/
		$edit->emailc = new inputField('Email Corporativo','emailc');
		$edit->emailc->rule='';
		$edit->emailc->size =46;
		$edit->emailc->maxlength =100;

		$edit->clavec = new inputField('Clave','clavec');
		$edit->clavec->size=10;
		$edit->clavec->rule='trim';
		$edit->clavec->maxlength=15;
		$edit->clavec->type='password';
		$edit->clavec->when =array('create','modify');

		$edit->emailp = new inputField('Email Personal','emailp');
		$edit->emailp->rule='';
		$edit->emailp->size =46;
		$edit->emailp->maxlength =100;

		$edit->tele1 = new inputField('Telefonos','tele1');
		$edit->tele1->rule='';
		$edit->tele1->size =20;
		$edit->tele1->maxlength =20;

		$edit->tele2 = new inputField('Telefono 2','tele2');
		$edit->tele2->rule='';
		$edit->tele2->size =20;
		$edit->tele2->maxlength =20;

		$edit->direc = new textareaField('Direccion','direc');
		$edit->direc->rule='';
		$edit->direc->cols = 40;
		$edit->direc->rows = 2;

		$edit->clipro = new inputField('Cliente/Proveed','clipro');
		$edit->clipro->rule='';
		$edit->clipro->size =7;
		$edit->clipro->maxlength =15;
		
		$edit->barras = new checkboxField('Cambiar tipo de despacho', 'barras', 'S','N');
		$edit->barras->insertValue='N';
		$edit->barras->rule='enum[S,N]';
		$edit->barras->append('Permite cambiar el tipo de despacho al utilizar códigos de barras.');


		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' => 'A',
				'mensaje'=> 'Registro guardado',
				'pk'     => $edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			//echo $edit->output;
			$conten['form']  =& $edit;
			$this->load->view('view_usuario', $conten);
		}
	}

	//******************************************************************
	//
	//
	function accesos($usr){
		$this->rapyd->load('datagrid2');
		$dbusr = $this->db->escape($usr);
		$mSQL="SELECT a.modulo,a.titulo, IFNULL(b.acceso,'N') AS acceso,a.panel,MID(a.modulo,1,1) AS pertenece
			FROM intramenu AS a
			LEFT JOIN intrasida AS b ON a.modulo=b.modulo AND b.usuario=${dbusr}
			WHERE MID(a.modulo,1,1)!=0 ORDER BY MID(a.modulo,1,1), a.panel,a.modulo";
		$select=array('a.modulo','a.titulo', "IFNULL(b.acceso,'N') AS acceso",'a.panel',"MID(a.modulo,1,1) AS pertenece");

		$mc = $this->db->query($mSQL);
		$tabla=form_open('accesos/guardar').form_hidden('usuario',$usr).'<div id=\'ContenedoresDeData\'><table width=100% cellspacing="0">';
		$i=0;
		$panel = '';
		foreach( $mc->result() as $row ){
			if(strlen($row->modulo)==1) {
				$tabla .= '<tr><th colspan=2>'.$row->titulo.'</th></tr>';
				$panel = '';
			}

			elseif( strlen($row->modulo)==3 ) {
				if ($panel <> $row->panel ) {
					$tabla .= '<tr><td colspan=2 bgcolor="#CCDDCC">'.$row->panel.'</td></tr>';
					$panel = $row->panel ;
				}

				$tabla .= '<tr><td>'.$row->titulo.'</td><td>'.form_checkbox('accesos['.$i.']',$row->modulo,$row->acceso).'</td></tr>';
				$i++;
			}else{
				$tabla .= '<tr><td><b>&nbsp;&nbsp;-&nbsp;</b>'.$row->titulo.'</td><td>'.form_checkbox('accesos['.$i.']',$row->modulo,$row->acceso).'</td></tr>';
				$i++;
			}
		}
		$tabla.='</table></div>';
		$tabla.=form_hidden('usuario',$usr).form_submit('pasa','Guardar').form_close();

		$data['content'] = $tabla;
		$data['title']   = heading('Asignar Accesos');
		$data['head']    = style('estilos.css').$this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);
	}

	function _pre_delete($do) {
		$codigo=$do->get('us_codigo');
		if ($codigo==$this->session->userdata('usuario')){
			$do->error_message_ar['pre_del'] = 'No se puede borrar usted mismo';
			return false;
		}
		return true;
	}

	function _pre_update($do){
		$id=$do->get('id');
		$super = strtoupper($this->datasis->dameval("SELECT supervisor FROM usuario WHERE id=${id}"));
		if($super=='S' && !$this->secu->essuper()){
			$do->error_message_ar['pre_upd']='Solo un usuario supervisor puede modificar otro supervisor';
			return false;
		}
	}

	function _pre_insert($do){
		$super = $do->get('supervisor');
		if($super=='S' && !$this->secu->essuper()){
			$do->error_message_ar['pre_upd']='Solo un usuario supervisor puede agregar otro supervisor';
			return false;
		}
	}

	function _pos_delete($do){
		$codigo=$do->get('us_codigo');
		$nombre=$do->get('us_nombre');
		$vend  =$do->get('vendedor');
		$uuid  =$do->get('uuid');
		$propio=$do->get('propio');
		$remoto=$do->get('remoto');
		$activo=$do->get('activo');
		$cajero=$do->get('cajero');
		$almace=$do->get('almacen');

		$dbcodigo=$this->db->escape($codigo);
		$mSQL="DELETE FROM intrasida WHERE usuario=${dbcodigo}";
		$this->db->simple_query($mSQL);
		$mSQL="DELETE FROM sida      WHERE usuario=${dbcodigo}";
		$this->db->simple_query($mSQL);

		logusu('usuarios',"Usuario ${codigo} ELIMINADO, Nombre: ${nombre}, Vendedor: '${vend}', UUID: '${uuid}', Propio: ${propio}, Remoto: ${remoto}, Activo: ${activo}, Cajero: '${cajero}', Almacen: '${almace}'");
		return true;
	}

	function _pos_insert($do){
		$codigo=$do->get('us_codigo');
		$nombre=$do->get('us_nombre');
		$superv=$do->get('supervisor');
		$vend  =$do->get('vendedor');
		$uuid  =$do->get('uuid');
		$propio=$do->get('propio');
		$remoto=$do->get('remoto');
		$aumento=$do->get('aumento');/* aumento aqui*/
		$activo=$do->get('activo');
		$cajero=$do->get('cajero');
		$almace=$do->get('almacen');

		/*aument aqui*/
		logusu('usuarios',"Usuario ${codigo} CREADO, Supervisor: ${superv}, Nombre: ${nombre}, Vendedor: '${vend}', UUID: '${uuid}', Propio: ${propio}, Remoto: ${remoto}, Aumento: ${aumento}, Activo: ${activo}, Cajero: '${cajero}', Almacen: '${almace}'");
		return true;
	}

	function _pos_update($do){
		$codigo=$do->get('us_codigo');
		$nombre=$do->get('us_nombre');
		$superv=$do->get('supervisor');
		$vend  =$do->get('vendedor');
		$uuid  =$do->get('uuid');
		$propio=$do->get('propio');
		$remoto=$do->get('remoto');
		$activo=$do->get('activo');
		$cajero=$do->get('cajero');
		$almace=$do->get('almacen');

		logusu('usuarios',"Usuario ${codigo} MODIFICADO, Supervisor: ${superv}, Nombre: ${nombre}, Vendedor: '${vend}', UUID: '${uuid}', Propio: ${propio}, Remoto: ${remoto}, Activo: ${activo}, Cajero: '${cajero}', Almacen: '${almace}'");
		return true;
	}

	function cclave(){
		$id = intval($this->uri->segment($this->uri->total_segments()));

		$us_codigo = $this->datasis->dameval("SELECT us_codigo FROM usuario WHERE id=${id}");
		$us_nombre = $this->datasis->dameval("SELECT us_nombre FROM usuario WHERE id=${id}");

		$salir = '
		<h2>Cambio de Clave:</h2><center><h1>'.$us_nombre.'</h1></center>
		<p id="error" style="color:red"></p>
		<form action="'.site_url('supervisor/usuarios/cclaveg').'" method="post" id="fclave">
			<table style="margin: 0pt; width: 98%;">
				<tbody>
				<tr id="tr_us_codigo">
					<td style="width: 120px;" >Código</td>
					<td style="padding: 1px;" id="td_us_codigo">'.$us_codigo.'&nbsp;</td>
				</tr>
				<tr id="tr_us_clave">
					<td style="width: 120px;" >Clave*</td>
					<td style="padding: 1px;" id="td_us_clave"><input name="us_clave" value="" id="us_clave" size="12" maxlength="15" type="password">&nbsp;</td>
				</tr>
				<tr id="tr_us_clave1">
					<td style="width: 120px;">Confirmar*</td>
					<td style="padding: 1px;" id="td_us_clave1"><input name="us_clave1" value="" id="us_clave1" size="12" maxlength="15" type="password">&nbsp;</td>
				</tr>
				</tbody>
			</table>
			<input name="id" value="'.$id.'" id="id" type="hidden">
		</form>';
		echo $salir;
	}

	function cclaveg(){
		$us_clave  = $this->input->post('us_clave');
		$us_clave1 = $this->input->post('us_clave1');
		$id        = $this->input->post('id');

		$rt=array('status'=>'A','msj'=>'');
		if($us_clave == $us_clave1){
			$clave = $this->db->escape($us_clave);
			if($id > 0){
				$row = $this->datasis->damerow("SELECT us_codigo,supervisor FROM usuario WHERE id=${id}");
				if(!empty($row)){
					$codigo = $row['us_codigo'];
					$super  = $row['supervisor'];
					if($super == 'S' && !$this->secu->essuper()){
						$rt['status']= 'B';
						$rt['msj']   = 'Solo un usuario supervisor le puede cambiar la clave a otro un supervisor';
					}else{
						$ban=$this->db->simple_query("UPDATE usuario SET us_clave=${clave} WHERE id=${id}");
						if($ban){
							logusu('usuarios',"CAMBIO LA CLAVE DEL USUARIO ${codigo}");
							$rt['status']= 'A';
							$rt['msj']   = 'Clave cambiada';
						}else{
							$rt['status']= 'B';
							$rt['msj']   = 'Problemas en el cambio';
						}
					}
				}
			}
		}

		echo json_encode($rt);
	}


	function ccclave(){
		$us_codigo =  $this->secu->usuario();
		$id        = $this->datasis->dameval('SELECT id FROM usuario WHERE us_codigo='.$this->db->escape($us_codigo));
		$us_nombre = $this->datasis->dameval("SELECT us_nombre FROM usuario WHERE id=${id}");

		$salir = '
		<h2 style="background: #13A9FB;">Cambio de Clave:</h2>
		<center><h1>'.$us_nombre.'</h1></center>
		<p id="error" style="color:red"></p>
		<form action="'.site_url('supervisor/usuarios/ccclaveg').'" method="post" id="fclave">
			<table style="margin: 0pt; width: 98%;">
				<tbody>
				<tr id="tr_us_codigo">
					<td style="width: 120px;" >Usuario</td>
					<td style="padding: 1px;" id="td_us_codigo">'.$us_codigo.'&nbsp;</td>
				</tr>
				<tr id="tr_us_actual">
					<td style="width: 120px;" >Clave Actual</td>
					<td style="padding: 1px;" id="td_us_actual"><input name="us_actual" value="" id="us_actual" size="12" maxlength="15" type="password">&nbsp;</td>
				</tr>
				<tr id="tr_us_clave">
					<td style="width: 120px;" >Clave*</td>
					<td style="padding: 1px;" id="td_us_clave"><input name="us_clave" value="" id="us_clave" size="12" maxlength="15" type="password">&nbsp;</td>
				</tr>
				<tr id="tr_us_clave1">
					<td style="width: 120px;">Confirmar*</td>
					<td style="padding: 1px;" id="td_us_clave1"><input name="us_clave1" value="" id="us_clave1" size="12" maxlength="15" type="password">&nbsp;</td>
				</tr>
				</tbody>
			</table>
			<br>
			<table style="margin: 0pt; width: 98%;border: 1px solid #FB8413; ">
				<tbody>
				<tr id="tr_us_especial">
					<td colspan="2" style="font-size:1.3em;background: #FB8413; color: black;text-align:center; font-weight:bold; ">Clave de Operaciones Especiales</td>
				</tr>
				<tr id="tr_us_especial">
					<td style="width: 120px;">Clave</td>
					<td style="padding: 1px;" id="td_us_clave1"><input name="especial" value="" id="us_clave1" size="12" maxlength="15" type="password">&nbsp;</td>
				</tr>
				</tbody>
			</table>
		</form>';
		echo $salir;

	}

	function ccclaveg(){
		$this->instalar();

		$us_actual = $this->input->post('us_actual');
		$us_clave  = $this->input->post('us_clave');
		$us_clave1 = $this->input->post('us_clave1');
		$especial  = $this->input->post('especial');
		$dbesp  = $this->db->escape($especial);

		$msg = 'Cambio Exitoso';
		$us_codigo = $this->secu->usuario();
		$clavea = $this->datasis->dameval("SELECT us_clave FROM usuario WHERE us_codigo=".$this->db->escape($us_codigo));
		$id = $this->datasis->dameval("SELECT id FROM usuario WHERE us_codigo=".$this->db->escape($us_codigo));
		$codigo = $this->datasis->dameval("SELECT us_codigo FROM usuario WHERE id=${id}");

//echo "SELECT us_clave FROM usuario WHERE us_codigo=".$this->db->escape($us_codigo);
//die("${clavea} == ${us_actual}");
		if ( $clavea == $us_actual ){
			if ( $us_clave == $us_clave1 && strlen($us_clave) > 0 ) {
				$clave = $this->db->escape($us_clave);
				$this->db->query("UPDATE usuario SET us_clave=${clave} WHERE id=${id}");
				if ( strlen($especial) > 3 ){
					$this->db->query("UPDATE usuario SET especial=${dbesp} WHERE id=${id}");
					logusu('usuarios',"El Usuario (${codigo}) cambio su clave de operaciones especiales");
					$msg = 'Clave de Operaciones Especiales cambiada!!!';
				}

				logusu('usuarios',"El Usuario (${codigo}) cambio su clave");
			} else {

				// revisa operaciones especiales
				if ( strlen($especial) > 3 ){
					$this->db->query("UPDATE usuario SET especial=${dbesp} WHERE id=${id}");
					logusu('usuarios',"El Usuario (${codigo}) cambio su clave de operaciones especiales");
					$msg = 'Clave de Operaciones Especiales cambiada!!!';
				} else {
					$msg = 'Claves no coinciden!!!';
				}
			}
		} else $msg = 'Clave actual incorrecta!!!';
		echo $msg;
	}

	function personal()
	{
		$this->instalar();
		$this->rapyd->load('dataform');

		$usuario = $this->session->userdata('usuario');
		$ause  = $this->datasis->damereg('SELECT * FROM usuario WHERE us_codigo='.$this->db->escape($usuario));

		$meco = $this->datasis->traevalor('CORREOCORP','Dominio del correo corporativo');
		//$edit = new DataForm($this->url.'personal/process', $do);  
		$edit = new DataForm($this->url.'personal/process');

		$edit->emailc = new inputField('Correo Corporativo', 'emailc');
		$edit->emailc->rule = 'trim|required|max_length[100]';
		$edit->emailc->size = 20;
		$edit->emailc->insertValue = $ause['emailc'];
		$edit->emailc->append = '<h1>'.$meco.'</h1>';

		$edit->clavec = new passwordField('Clave', 'clave');
		$edit->clavec->rule = "";
		$edit->clavec->size = 10;
		$edit->clavec->encrypt = false;
		
		$edit->emailp = new inputField('Correo Personal', 'emailp');
		$edit->emailp->rule = "trim|required|max_length[100]";
		$edit->emailp->size = 20;
		$edit->emailp->insertValue = $ause['emailp'];
		
		$edit->direc = new textareaField('Direccion', 'direc');
		$edit->direc->rule = 'required';
		$edit->direc->rows = 4;
		$edit->direc->insertValue = $ause['direc'];
		$edit->direc->cols = 60;

		$edit->tele1 = new inputField('Telefono 1', 'tele1');
		$edit->tele1->rule = "trim|required|max_length[20]";
		$edit->tele1->insertValue = $ause['tele1'];
		$edit->tele1->size = 25;

		$edit->tele2 = new inputField('Telefono 2', 'tele2');
		$edit->tele2->rule = "trim|max_length[20]";
		$edit->tele2->insertValue = $ause['tele2'];
		$edit->tele2->size = 25;

		$edit->submit    = new submitField('Guardar','btn_submit');
		$edit->build_form();

		$data["title"] = 'Usuario: '.$ause['us_nombre'];  
  
		if ($edit->on_show() || $edit->on_error()) {  
			$data["content"] = $edit->output;
		}  

		if ($edit->on_success()){
			// Guarda los valores

			$data = array();
			$data['emailc']    = $edit->emailc->value;
			if (!empty($edit->clavec->value)) $data['clavec']    = $edit->clavec->value;
			$data['emailp']    = $edit->emailp->value;
			$data['direc']     = $edit->direc->value;
			$data['tele1']     = $edit->tele1->value;
			$data['tele2']     = $edit->tele2->value;
			$usuario = $this->session->userdata('usuario');

			// Guarda
			$this->db->where('us_codigo',$usuario);
			$this->db->update('usuario',$data);

			$data["content"] = "Registro Actualizado";  
		}  
		$data['head']  = script('jquery.js');
		$data['head'] .= script('jquery-ui.js');
		$data['head'] .= script('plugins/jquery.numeric.pack.js');
		$data['head'] .= style('vino/jquery-ui.css');
		$data['head'] .= $this->rapyd->get_head();
		$this->load->view('view_ventanas', $data);  
	}


	function instalar(){
		$campos=$this->db->list_fields('usuario');
		if(!in_array('almacen',$campos)){
			$mSQL="ALTER TABLE `usuario`  ADD COLUMN `almacen` CHAR(4) NULL";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('sucursal',$campos)){
			$mSQL="ALTER TABLE `usuario`  ADD COLUMN `sucursal` CHAR(2) NULL";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('activo',$campos)){
			$mSQL="ALTER TABLE `usuario`  ADD COLUMN `activo` CHAR(1) NULL";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE usuario DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE usuario ADD UNIQUE INDEX codigo (codigo)');
			$this->db->simple_query('ALTER TABLE usuario ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};

		if(!in_array('uuid',    $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN uuid     VARCHAR(100) NULL DEFAULT NULL COMMENT 'Dispositivo movil para pedidos' AFTER activo");
		if(!in_array('propio',  $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN propio   CHAR(1)      NULL DEFAULT 'N' COMMENT 'Solo puede modificar los registros creado por este usuario' AFTER uuid");
		if(!in_array('remoto',  $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN remoto   CHAR(1)      NULL DEFAULT 'S' COMMENT 'Si permite acceso remoto' AFTER propio");
		if(!in_array('especial',$campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN especial VARCHAR(15)  NULL");
		if(!in_array('pers',    $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN pers     VARCHAR(15)  NULL DEFAULT NULL COMMENT 'Relacion con empleado' AFTER vendedor");

		if(!in_array('emailc',  $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN emailc VARCHAR(100) NULL DEFAULT NULL COMMENT 'Correo Corporativo'");
		if(!in_array('clavec',  $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN clavec VARCHAR(20)  NULL DEFAULT NULL COMMENT 'Clave Correo Corporativo'");
		if(!in_array('emailp',  $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN emailp VARCHAR(100) NULL DEFAULT NULL COMMENT 'Correo Personal'");
		if(!in_array('tele1',   $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN tele1  VARCHAR(20)  NULL DEFAULT NULL COMMENT 'Telefono 1'");
		if(!in_array('tele2',   $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN tele2  VARCHAR(20)  NULL DEFAULT NULL COMMENT 'Telefono 2'");
		if(!in_array('direc',   $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN direc  TEXT         NULL DEFAULT NULL COMMENT 'Direccion'");
		if(!in_array('cedula',  $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN cedula VARCHAR(13)  NULL DEFAULT NULL COMMENT 'Cedula'");
		if(!in_array('tipo',    $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN tipo   VARCHAR(1)   NULL DEFAULT 'U'  COMMENT 'Tipo de Usuario'");
		if(!in_array('clipro',  $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN clipro VARCHAR(5)   NULL DEFAULT NULL COMMENT 'Cliente/Proveedor'");
		if(!in_array('barras',  $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN barras VARCHAR(1)   NULL DEFAULT 'N'  COMMENT 'Permite cambiar el tipo de despacho al utilizar códigos de barras'");
		$descuusu = $this->datasis->traevalor('DESCUUSU','Permite el descuento en FC por usuario');
		if($descuusu=='S'){
			if(!in_array('descuento', $campos)) $this->db->query("ALTER TABLE usuario ADD COLUMN descuento  DECIMAL(10,2) UNSIGNED NOT NULL COMMENT 'Descuento tope usado en facturacion'");
		}

		$this->db->simple_query('DELETE FROM sida USING sida LEFT JOIN usuario ON sida.usuario=usuario.us_codigo WHERE usuario.us_codigo IS NULL');
	}
}
