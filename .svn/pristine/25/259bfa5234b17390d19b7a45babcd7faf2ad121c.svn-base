<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

class Igmo extends Controller {
	var $mModulo = 'IGMO';
	var $titp    = 'Movimiento de Inventario';
	var $tits    = 'Movimiento de Inventario';
	var $url     = 'finanzas/igmo/';

	function Igmo(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'IGMO', $ventana=0, $this->titp  );
	}

    function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'555','titulo'=>'Movimiento de I.G.','mensaje'=>'Movimiento de Gastos de INVENTARIO','panel'=>'INVENTARIO','ejecutar'=>'finanzas/igmo','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
    }

	//******************************************************************
	//Layout en la Ventana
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
		$grid->wbotonadd(array("id"=>"imprime",  "img"=>"assets/default/images/print.png","alt" => 'Reimprimir', "label"=>"Reimprimir Documento"));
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
		$param['listados']     = $this->datasis->listados('IGMO', 'JQ');
		$param['otros']        = $this->datasis->otros('IGMO', 'JQ');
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
		function igmoadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function igmoedit(){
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
		function igmoshow(){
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
		function igmodel() {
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
					if (json.status == "A"){
						apprise("Registro Guardado");
						$( "#fedita" ).dialog( "close" );
						grid.trigger("reloadGrid");
						'.$this->datasis->jwinopen(site_url('formatos/ver/IGMO').'/\'+json.pk.id+\'/id\'').';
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

		$bodyscript .= '
			$("#imprime").click( function(){
				var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if(id){
					var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
					'.$this->datasis->jwinopen(site_url('formatos/ver/IGMO').'/\'+id+"/id"').';
				} else { $.prompt("<h1>Por favor Seleccione un documento primero</h1>");}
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


	$grid->addField('tipo');
	$grid->label('Tipo');
	$grid->params(array(
	    'search'        => 'true',
	    'editable'      => $editar,
	    'width'         => 40,
	    'edittype'      => "'text'",
	    'editrules'     => '{ required:true}',
	    'editoptions'   => '{ size:1, maxlength: 1 }',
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
	$grid->label('Proveed');
	$grid->params(array(
	    'search'        => 'true',
	    'editable'      => $editar,
	    'width'         => 50,
	    'edittype'      => "'text'",
	    'editrules'     => '{ required:true}',
	    'editoptions'   => '{ size:5, maxlength: 5 }',
	));

/*
	$grid->addField('vehiculo');
	$grid->label('Vehiculo');
	$grid->params(array(
	    'search'        => 'true',
	    'editable'      => $editar,
	    'width'         => 50,
	    'edittype'      => "'text'",
	    'editrules'     => '{ required:true}',
	    'editoptions'   => '{ size:5, maxlength: 5 }',
	));
*/

	$grid->addField('cargo');
	$grid->label('Cargo');
	$grid->params(array(
	    'search'        => 'true',
	    'editable'      => $editar,
	    'width'         => 40,
	    'edittype'      => "'text'",
	    'editrules'     => '{ required:true}',
	    'editoptions'   => '{ size:5, maxlength: 5 }',
	));


	$grid->addField('observa');
	$grid->label('Observa');
	$grid->params(array(
	    'search'        => 'true',
	    'editable'      => $editar,
	    'width'         => 250,
	    'edittype'      => "'textarea'",
	    'editoptions'   => "'{rows:2, cols:60}'",
	));


	$grid->addField('total');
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
	    'width'         => 40,
	    'edittype'      => "'text'",
	    'editrules'     => '{ required:true}',
	    'editoptions'   => '{ size:4, maxlength: 4 }',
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
	$grid->setHeight('290');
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
	$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
	$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
	$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

	#show/hide navigations buttons
	$grid->setAdd(    $this->datasis->sidapuede('IGMO','INCLUIR%' ));
	$grid->setEdit(   $this->datasis->sidapuede('IGMO','MODIFICA%'));
	$grid->setDelete( $this->datasis->sidapuede('IGMO','BORR_REG%'));
	$grid->setSearch( $this->datasis->sidapuede('IGMO','BUSQUEDA%'));
	$grid->setRowNum(30);
	$grid->setShrinkToFit('false');

	$grid->setBarOptions("addfunc: igmoadd, editfunc: igmoedit, delfunc: igmodel, viewfunc: igmoshow");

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
	$mWHERE = $grid->geneTopWhere('igmo');

	$response   = $grid->getData('igmo', array(array()), array(), false, $mWHERE, 'id','desc' );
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
	    if(false == empty($data)){
		$check = $this->datasis->dameval("SELECT count(*) FROM igmo WHERE $mcodp=".$this->db->escape($data[$mcodp]));
		if ( $check == 0 ){
		    $this->db->insert('igmo', $data);
		    echo "Registro Agregado";

		    logusu('IGMO',"Registro ????? INCLUIDO");
		} else
		    echo "Ya existe un registro con ese $mcodp";
	    } else
		echo "Fallo Agregado!!!";

	} elseif($oper == 'edit') {
	    $nuevo  = $data[$mcodp];
	    $anterior = $this->datasis->dameval("SELECT $mcodp FROM igmo WHERE id=$id");
	    if ( $nuevo <> $anterior ){
		//si no son iguales borra el que existe y cambia
		$this->db->query("DELETE FROM igmo WHERE $mcodp=?", array($mcodp));
		$this->db->query("UPDATE igmo SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
		$this->db->where("id", $id);
		$this->db->update("igmo", $data);
		logusu('IGMO',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
		echo "Grupo Cambiado/Fusionado en clientes";
	    } else {
		unset($data[$mcodp]);
		$this->db->where("id", $id);
		$this->db->update('igmo', $data);
		logusu('IGMO',"Grupo de Cliente  ".$nuevo." MODIFICADO");
		echo "$mcodp Modificado";
	    }

	} elseif($oper == 'del') {
	    $meco = $this->datasis->dameval("SELECT $mcodp FROM igmo WHERE id=$id");
	    //$check =  $this->datasis->dameval("SELECT COUNT(*) FROM igmo WHERE id='$id' ");
	    if ($check > 0){
		echo " El registro no puede ser eliminado; tiene movimiento ";
	    } else {
		$this->db->query("DELETE FROM igmo WHERE id=$id ");
		logusu('IGMO',"Registro ????? ELIMINADO");
		echo "Registro Eliminado";
	    }
	};
    }

    //******************************************************************
    //Definicion del Grid y la Forma
    //
    function defgridit( $deployed = false ){
	$i      = 1;
	$editar = "false";

	$grid  = new $this->jqdatagrid;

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
	    'width'         => 230,
	    'edittype'      => "'text'",
	    'editrules'     => '{ required:true}',
	    'editoptions'   => '{ size:100, maxlength: 100 }',
	));


	$grid->addField('cantidad');
	$grid->label('Cantidad');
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


	$grid->addField('precio');
	$grid->label('Precio');
	$grid->params(array(
	    'search'        => 'true',
	    'editable'      => $editar,
	    'align'         => "'right'",
	    'edittype'      => "'text'",
	    'width'         => 70,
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

    /**
    * Busca la data en el Servidor por json
    */
    function getdatait( $id = 0 )
    {
	if ($id === 0 ){
	    $id = $this->datasis->dameval("SELECT MAX(id) FROM igmo");
	}
	if(empty($id)) return "";
	$numero   = $this->datasis->dameval("SELECT numero FROM igmo WHERE id=$id");
	$grid    = $this->jqdatagrid;
	$mSQL    = "SELECT * FROM itigmo WHERE numero='$numero' ";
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

		$do = new DataObject('igmo');

		$do->rel_one_to_many('itigmo','itigmo','numero');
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

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->mode = 'autohide';
		$edit->numero->maxlength = 8;
		$edit->numero->apply_rules = false; //necesario cuando el campo es clave y no se pide al usuario
		$edit->numero->when = array('show', 'modify');

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->option('','Seleccione');
		$edit->tipo->option('S','Salida/Entrega');
		$edit->tipo->option('E','Entrada/Recepcion');
		$edit->tipo->rule  = 'required';
		$edit->tipo->style = 'width:120px';
	
		$edit->fecha = new DateonlyField('Fecha', 'fecha');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->size = 12;
		$edit->fecha->rule = 'required';
		$edit->fecha->calendar = false;

		$edit->documen = new inputField('Documento','documen');
		$edit->documen->rule='';
		$edit->documen->size =10;
		$edit->documen->maxlength =8;

		$edit->proveed = new inputField('Proveedor','proveed');
		$edit->proveed->rule='';
		$edit->proveed->size =7;
		$edit->proveed->maxlength =15;

		$edit->vehiculo = new dropdownField('Vehiculo','vehiculo');
		$edit->vehiculo->option('','Ninguno');
		$edit->vehiculo->options('SELECT codigo, CONCAT(codigo," ",descrip) FROM flota ORDER BY codigo');
		$edit->vehiculo->rule  = '';
		$edit->vehiculo->style = 'width:300px';

		$edit->cargo = new dropdownField('Cargo','cargo');
		$edit->cargo->option('','Ninguno');
		$edit->cargo->options('SELECT codigo, CONCAT(codigo," ",nombre) nombre FROM usol ORDER BY codigo');
		$edit->cargo->rule  = '';
		$edit->cargo->style = 'width:300px';

		$edit->observa = new textareaField('Observaciones','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 70;
		$edit->observa->rows = 2;

		$edit->total = new inputField('Total','total');
		$edit->total->rule='numeric';
		$edit->total->css_class='inputnum';
		$edit->total->size =16;
		$edit->total->maxlength =14;

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));


		//**************************************************************
		// Detalle 
		$edit->codigo = new inputField('Codigo','codigo_<#i#>');
		$edit->codigo->rule      = '';
		$edit->codigo->size      = 15;
		$edit->codigo->maxlength = 15;
		$edit->codigo->rel_id    = 'itigmo';
		$edit->codigo->db_name   = 'codigo';

		$edit->descrip = new inputField('Descripcion','descrip_<#i#>');
		$edit->descrip->rule      = '';
		$edit->descrip->size      = 40;
		$edit->descrip->maxlength = 45;
		$edit->descrip->rel_id    = 'itigmo';
		$edit->descrip->db_name   = 'descrip';
		$edit->descrip->readonly  = true;

		$edit->cantidad = new inputField('Cantidad','cantidad_<#i#>');
		$edit->cantidad->rule      = 'numeric';
		$edit->cantidad->css_class = 'inputnum';
		$edit->cantidad->size      =  8;
		$edit->cantidad->maxlength = 12;
		$edit->cantidad->rel_id    = 'itigmo';
		$edit->cantidad->onkeyup   = 'importe(<#i#>)';
		$edit->cantidad->db_name   = 'cantidad';

		$edit->precio = new inputField('Precio','precio_<#i#>');
		$edit->precio->rule       = 'numeric';
		$edit->precio->css_class  = 'inputnum';
		$edit->precio->size       = 10;
		$edit->precio->maxlength  = 16;
		$edit->precio->rel_id     = 'itigmo';
		$edit->precio->onkeyup    = 'importe(<#i#>)';
		$edit->precio->showformat = 'decimal';
		$edit->precio->db_name    = 'precio';

		$edit->importe = new inputField('Importe','importe_<#i#>');
		$edit->importe->rule       = 'numeric';
		$edit->importe->css_class  = 'inputnum';
		$edit->importe->size       = 12;
		$edit->importe->maxlength  = 16;
		$edit->importe->rel_id     = 'itigmo';
		$edit->importe->showformat = 'decimal';
		$edit->importe->db_name    = 'importe';

		$edit->buttons('add_rel');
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
			$this->load->view('view_igmo', $conten);
		}
    }

    function _pre_insert($do){
		$cana = $do->count_rel('itigmo');
		if( $cana == 0 ){
			$do->error_message_ar['pre_ins']='No tiene detalle';
			return false;
		}

		for($i=0;$i<$cana;$i++){
			$itcodigo = $do->get_rel('itigmo','codigo',   $i);
			$itcana   = $do->get_rel('itigmo','cantidad', $i);
			$itprecio = $do->get_rel('itigmo','precio',   $i);
			$hay = $this->datasis->dameval('SELECT COUNT(*) FROM igas WHERE codigo='.$this->db->escape($itcodigo));
			if( $hay <> 1 ){
				$do->error_message_ar['pre_ins']='Detalle no existe en inventario '.$itcodigo;
				return false;
			}
		}
		$numero  = $this->datasis->fprox_numero('nigmo');
		$do->set('numero', $numero);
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
		$primary = implode(',',$do->pk);
		$tipo    = $do->get('tipo');

		$cana=$do->count_rel('itigmo');
		for($i=0;$i<$cana;$i++){
			$itcodigo = $do->get_rel('itigmo','codigo',   $i);
			$itcana   = $do->get_rel('itigmo','cantidad', $i);
			$itprecio = $do->get_rel('itigmo','precio',   $i);
			if( $tipo == 'E'){
				$sql  = 'UPDATE igas SET existen=existen+?, ultimo=? WHERE codigo=?';
				$this->db->query($sql,array($itcana, $itprecio, $itcodigo));
			} else {
				$sql  = 'UPDATE igas SET existen=existen-? WHERE codigo=?';
				$this->db->query($sql,array($itcana,$itcodigo));
			}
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




	//******************************************************************
	// Busca Articulos
	function buscaigas(){
		$mid     = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$data = '[]';
		if($mid !== false ){
			$qmid     = $this->db->escape($mid);
			$qdb      = $this->db->escape('%'.$mid.'%');
			$retArray = $retorno = array();

			//Mira si existe el codigo
			$mSQL="
			SELECT codigo, descrip, tipo, ultimo, existen FROM igas
			WHERE codigo LIKE ${qdb} OR descrip LIKE ${qdb}
			ORDER BY DESCRIP DESC LIMIT 50";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$descrip = (preg_match('//u', $row['descrip']))? $row['descrip'] : utf8_encode($row['descrip']);
					$retArray['value']   = $row['codigo'];
					$retArray['label']   = $row['codigo'].' '.$descrip.' '.number_format($row['existen'],2);
					$retArray['codigo']  = $row['codigo'];
					$retArray['descrip'] = $descrip;
					$retArray['monto']   = $row['ultimo'];
					$retArray['tipo']    = $row['tipo'];
					array_push($retorno, $retArray);
				}
			}

			if(count($retorno)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	//******************************************************************
	//
    function instalar(){
		if (!$this->db->table_exists('igmo')) {
			$mSQL="CREATE TABLE igmo (
			numero   varchar(8)    NOT NULL DEFAULT '',
			tipo     varchar(1)    DEFAULT NULL,
			fecha    date          DEFAULT NULL,
			proveed  char(5)       DEFAULT NULL COMMENT 'Para el caso de las compra',
			vehiculo char(5)       DEFAULT NULL,
			observa  text          DEFAULT NULL,
			total    decimal(14,2) DEFAULT NULL,
			estampa  date          DEFAULT NULL,
			hora     varchar(4)    DEFAULT NULL,
			usuario  varchar(12)   DEFAULT NULL,
			id       int(11)       NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			UNIQUE KEY numero (numero)
			) ENGINE=MyISAM  
			ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('igmo');
		if(!in_array('cargo',  $campos)) $this->db->query('ALTER TABLE igmo ADD cargo VARCHAR(2) NULL DEFAULT NULL ');

    


		if (!$this->db->table_exists('itigmo')) {
			$mSQL="CREATE TABLE `itigmo` (
			fecha    DATE NOT NULL,
			codigo   VARCHAR(15)   NOT NULL DEFAULT '',
			tipo     CHAR(1)       DEFAULT NULL COMMENT 'Entrada, Salida, Inventario Fisico, Ajuste',
			motivo   VARCHAR(100)  DEFAULT NULL,
			vehiculo VARCHAR(4)    DEFAULT NULL,
			cantidad DECIMAL(12,4) DEFAULT NULL,
			precio   DECIMAL(12,2) DEFAULT NULL,
			importe  DECIMAL(12,2) DEFAULT NULL,
			existen  INT(7)        DEFAULT NULL,
			id       INT(11)       NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			UNIQUE KEY `unico` (codigo)
			) ENGINE=MyISAM 
			ROW_FORMAT=DYNAMIC 
			COMMENT='Movimiento de inventario de gastos'";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('itigmo');
		//if(!in_array('<#campo#>',$campos)){ }
    }
}
