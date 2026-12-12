<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Flle extends Controller {
	var $mModulo = 'FLLE';
	var $titp    = 'LLENADO DE TANQUES';
	var $tits    = 'LLENADO DE TANQUES';
	var $url     = 'gas/flle/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'FLLE', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'247','titulo'=>'Llenado','mensaje'=>'Llenado de Tanques','panel'=>'GAS','ejecutar'=>'gas/flle','target'=>'popu','visible'=>'S','pertenece'=>'2','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 900, 600, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array("id"=>"imprime",  "img"=>"assets/default/images/print.png","alt" => 'Reimprimir', "label"=>"Reimprimir"));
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
		$param['listados']     = $this->datasis->listados('FLLE', 'JQ');
		$param['otros']        = $this->datasis->otros('FLLE', 'JQ');
		$param['centerpanel']  = $centerpanel;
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
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '		<script type="text/javascript">';

		$bodyscript .= '
		$("#imprime").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url('formatos/ver/FLLE').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
			} else { $.prompt("<h1>Por favor Seleccione una tranferencia</h1>");}
		});';



		$bodyscript .= '
		function flleadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function flleedit(){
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
		function flleshow(){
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
		function flledel() {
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/FLLE').'/\'+json.pk.id+\'/id\'').';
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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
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


		$grid->addField('vehiculo');
		$grid->label('vehiculo');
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


		$grid->addField('chofer');
		$grid->label('Chofer');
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


		$grid->addField('litros');
		$grid->label('Litros');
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
		$grid->setAdd(    $this->datasis->sidapuede('FLLE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('FLLE','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('FLLE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('FLLE','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: flleadd, editfunc: flleedit, delfunc: flledel, viewfunc: flleshow");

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
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('flle');

		$response   = $grid->getData('flle', array(array()), array(), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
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
				$check = $this->datasis->dameval("SELECT count(*) FROM flle WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('flle', $data);
					echo "Registro Agregado";

					logusu('FLLE',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM flle WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM flle WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE flle SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("flle", $data);
				logusu('FLLE',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('flle', $data);
				logusu('FLLE',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM flle WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM flle WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM flle WHERE id=$id ");
				logusu('FLLE',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

/*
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


		$grid->addField('boleta');
		$grid->label('Boleta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));
*/


		$grid->addField('cliente');
		$grid->label('Cliente');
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
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('tanque');
		$grid->label('Tanque');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('inicial');
		$grid->label('Inicial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('final');
		$grid->label('Final');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('litros');
		$grid->label('Litros');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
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


		$grid->addField('iva');
		$grid->label('Iva');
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


		$grid->addField('monto');
		$grid->label('Monto');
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

/*
		$grid->addField('formap');
		$grid->label('Formap');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('referen');
		$grid->label('Referen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));
*/

		$grid->addField('tasa');
		$grid->label('Tasa');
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
			$id = $this->datasis->dameval("SELECT MAX(id) FROM flle");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM flle WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itflle WHERE numero='$numero' ";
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

		$do = new DataObject('flle');

		$do->rel_one_to_many('itflle','itflle','numero');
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

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;
		$edit->numero->readonly    = true;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue = date('Y-m-d');
	
		$edit->chofer = new dropdownField('Chofer','chofer');
		$edit->chofer->option('','Seleccione');
		$edit->chofer->options('SELECT  id, CONCAT(nombre," C.I.: ",cedula," Telf: ",telefono) nombre FROM chofer ORDER BY nombre');
		$edit->chofer->rule  = 'required';
		$edit->chofer->style = 'width:320px';

		$edit->vehiculo = new dropdownField('Vehiculo','vehiculo');
		$edit->vehiculo->option('','Ninguno');
		$edit->vehiculo->options('SELECT  id, CONCAT(codigo," ",placa," ",descrip) carro FROM flota ORDER BY codigo');
		$edit->vehiculo->rule  = 'required';
		$edit->vehiculo->style = 'width:320px';

		$edit->tlitros = new inputField('Total Litros','tlitros');
		$edit->tlitros->rule      = 'integer';
		$edit->tlitros->readonly  = true;
		$edit->tlitros->css_class = 'inputonlynum';
		$edit->tlitros->size      = 8;
		$edit->tlitros->maxlength = 11;

		$edit->precio = new inputField('Precio','precio');
		$edit->precio->rule      = 'numeric';
		$edit->precio->css_class = 'inputnum';
		$edit->precio->size      = 12;
		$edit->precio->maxlength = 10;

		$edit->iva = new inputField('Iva','iva');
		$edit->iva->rule      = 'numeric';
		$edit->iva->css_class = 'inputnum';
		$edit->iva->size      = 12;
		$edit->iva->maxlength = 10;

		$edit->total = new inputField('Total','total');
		$edit->total->rule      = 'numeric';
		$edit->total->css_class = 'inputnum';
		$edit->total->size      = 12;
		$edit->total->maxlength = 10;


		//******************************************************************
		// Detalle 
/*
		$edit->numeroit = new inputField('Numero','numero_<#i#>');
		$edit->numeroit->rule='';
		$edit->numeroit->size =10;
		$edit->numeroit->maxlength =8;
		$edit->numeroit->rel_id ='itflle';

		$edit->boleta = new inputField('Boleta','boleta_<#i#>');
		$edit->boleta->rule='';
		$edit->boleta->size = 8;
		$edit->boleta->maxlength =10;
		$edit->boleta->rel_id ='itflle';
*/

		$edit->cliente = new inputField('Cliente','cliente_<#i#>');
		$edit->cliente->rule      ='';
		$edit->cliente->size      = 7;
		$edit->cliente->maxlength = 35;
		$edit->cliente->rel_id    = 'itflle';
		$edit->cliente->db_name   = 'cliente';

		$edit->nombre = new inputField('Nombre','nombre_<#i#>');
		$edit->nombre->readonly    = true;
		$edit->nombre->rule        = '';
		$edit->nombre->insertValue = 'Nombre...';
		$edit->nombre->size        = 40;
		$edit->nombre->maxlength   = 40;
		$edit->nombre->rel_id      = 'itflle';
		$edit->nombre->db_name     = 'nombre';

		$edit->tanqued = new hiddenField('Tanque','tanqued_<#i#>');
		$edit->tanqued->rel_id   = 'itflle';
		$edit->tanqued->db_name  ='tanque';

		$edit->tanque = new dropDownField('Tanque','tanque_<#i#>');
		$edit->tanque->option("","Seleccione"); 
		$edit->tanque->style    = "width:90px";
		$edit->tanque->rel_id   = 'itflle';
		$edit->tanque->db_name  ='tanque';

		$edit->factura = new inputField('Factura','factura_<#i#>');
		$edit->factura->rule      = '';
		$edit->factura->size      = 8;
		$edit->factura->maxlength = 10;
		$edit->factura->rel_id    = 'itflle';
		$edit->factura->db_name   = 'factura';

		$edit->inicial = new inputField('% Inicial','inicial_<#i#>');
		$edit->inicial->rule      = 'integer';
		$edit->inicial->css_class = 'inputonlynum';
		$edit->inicial->size      = 5;
		$edit->inicial->maxlength = 11;
		$edit->inicial->rel_id    = 'itflle';
		$edit->inicial->db_name   = 'inicial';

		$edit->final = new inputField('% Final','final_<#i#>');
		$edit->final->rule      = 'integer';
		$edit->final->css_class = 'inputonlynum';
		$edit->final->size      = 5;
		$edit->final->maxlength = 11;
		$edit->final->rel_id    = 'itflle';
		$edit->final->db_name   = 'final';

		$edit->litros = new inputField('Litros','litros_<#i#>');
		$edit->litros->rule      = 'integer';
		$edit->litros->css_class = 'inputonlynum';
		$edit->litros->size      = 8;
		$edit->litros->maxlength = 11;
		$edit->litros->rel_id    = 'itflle';
		$edit->litros->db_name   = 'litros';

/*
		$edit->precio = new hiddenField('Precio','precio_<#i#>');
		$edit->precio->rule='numeric';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =12;
		$edit->precio->maxlength =10;
		$edit->precio->rel_id ='itflle';

		$edit->iva = new hiddenField('Iva','iva_<#i#>');
		$edit->iva->rule='numeric';
		$edit->iva->css_class='inputnum';
		$edit->iva->size =12;
		$edit->iva->maxlength =10;
		$edit->iva->rel_id ='itflle';

		$edit->monto = new hiddenField('Monto','monto_<#i#>');
		$edit->monto->rule='numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =12;
		$edit->monto->maxlength =10;
		$edit->monto->rel_id ='itflle';

		$edit->formap = new inputField('Formap','formap_<#i#>');
		$edit->formap->rule='';
		$edit->formap->size =3;
		$edit->formap->maxlength =1;
		$edit->formap->rel_id ='itflle';

		$edit->referen = new inputField('Referen','referen_<#i#>');
		$edit->referen->rule='';
		$edit->referen->size =52;
		$edit->referen->maxlength =50;
		$edit->referen->rel_id ='itflle';

		$edit->tasa = new inputField('Tasa','tasa_<#i#>');
		$edit->tasa->rule='numeric';
		$edit->tasa->css_class='inputnum';
		$edit->tasa->size =12;
		$edit->tasa->maxlength =10;
		$edit->tasa->rel_id ='itflle';
*/
		//**************************************************************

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
			$this->load->view('view_flle', $conten);
		}
	}

	function _pre_insert($do){
		// Cambia el numero
		$numero = $this->datasis->fprox_numero('nflle');
		$do->set('numero',$numero);

		$cana   = $do->count_rel('itflle');
		if($cana <= 0){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Debe tener al menos un llenado';
			return false;
		}
		for( $i=0; $i < $cana; $i++ ){
			$itcliente = $do->get_rel('itflle', 'cliente', $i);
			$litros    = $do->get_rel('itflle', 'litros',  $i);

			$dbcliente = $this->db->escape($itcliente);
			$tipo   = $this->datasis->dameval('SELECT tipo FROM scli WHERE cliente='.$dbcliente);
			$tarifa = $this->datasis->dameval('SELECT tarifa FROM tarigas WHERE tipo='.$tipo);
			$iva    = $this->datasis->dameval('SELECT iva    FROM tarigas WHERE tipo='.$tipo);

			$precio = $litros*$tarifa;
			$monto  = round($litros*$tarifa*(100+$iva)/100,2);

			//Llena los montosro
			$do->set_rel('itflle', 'tasa',   $tarifa, $i);
			$do->set_rel('itflle', 'precio', $precio, $i);
			$do->set_rel('itflle', 'iva',    $monto-$precio,    $i);
			$do->set_rel('itflle', 'monto',  $monto,  $i);

			$do->rel_rm_field('itflle', 'tanqued', $i);

		}
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';

		$cana   = $do->count_rel('itflle');
		if($cana <= 0){
			$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Debe tener al menos un llenado';
			return false;
		}
		for($i=0;$i<$cana;$i++){
			$itcliente = $do->get_rel('itflle', 'cliente', $i);
			$litros    = $do->get_rel('itflle', 'litros',  $i);
			$tanque    = $do->get_rel('itflle', 'tanque',  $i);
			$tanqued   = $this->input->post('tanqued_'.$i);
			
	
			$dbcliente = $this->db->escape($itcliente);
			$tipo   = $this->datasis->dameval('SELECT tipo FROM scli WHERE cliente='.$dbcliente);
			$tarifa = $this->datasis->dameval('SELECT tarifa FROM tarigas WHERE tipo='.$tipo);
			$iva    = $this->datasis->dameval('SELECT iva    FROM tarigas WHERE tipo='.$tipo);
			
			$precio = $litros*$tarifa;
			$monto  = round($litros*$tarifa*(100+$iva)/100,2);
			
			//Llena los montos
			$do->set_rel('itflle', 'tasa',   $tarifa, $i);
			$do->set_rel('itflle', 'precio', $precio, $i);
			$do->set_rel('itflle', 'iva',    $monto-$precio,    $i);
			$do->set_rel('itflle', 'monto',  $monto,  $i);

			// Tanqued
			if ( $tanque == '')
				$do->set_rel('itflle', 'tanque',  $tanqued,  $i);

		}
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		return true;
	}

	function _post_insert($do){
		$primary = implode(',',$do->pk);
		$mSQL = '
			UPDATE ( SELECT a.tanque, MAX(b.fecha) fecha
			FROM itflle a JOIN flle b   ON a.numero = b.numero
			WHERE b.id = '.$primary.'
			GROUP BY a.tanque ) tf
			JOIN ftan c ON tf.tanque = c.id
			SET c.ullenado = tf.fecha';
		$this->db->query($mSQL);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		$mSQL = '
			UPDATE ( SELECT a.tanque, MAX(b.fecha) fecha
			FROM itflle a JOIN flle b   ON a.numero = b.numero
			WHERE b.id = '.$primary.'
			GROUP BY a.tanque ) tf
			JOIN ftan c ON tf.tanque = c.id
			SET c.ullenado = tf.fecha';
		$this->db->query($mSQL);
		logusu($do->table,"Modifico $this->tits ${primary} ");
	}

	function _post_delete($do){
		$primary = implode(',',$do->pk);
		$numero = $this->datasis->dameval('SELECT numero FROM flle WHERE id='.$primary);
		$this->db->query('DELETE FROM itflle WHERE numero="'.$numero.'"');
		$this->db->query('DELETE FROM flle WHERE id='.$primary);
		logusu($do->table,"Elimino llenado ${numero} ".$this->tits." id=${primary}");
	}

	function buscatan(){
		$cliente   = $this->input->post('cliente');
		$dbcliente = $this->db->escape($cliente);
		
		$tanque    = $this->input->post('tanque');
		//$dbtanque  = $this->db->escape($tanque);

		echo "<option value=''>Seleccione</option>";
			
		if(!empty($cliente)){
			$mSQL = $this->db->query("SELECT id, CONCAT(tanque,' Cap. ',capacidad,'Gal.') descrip FROM ftan WHERE cliente=${dbcliente} ORDER BY tanque");
			if($mSQL){
				foreach($mSQL->result() AS $fila ){
					if ( $tanque == $fila->id)
						echo "<option value='".$fila->id."' selected='selected'>".$fila->descrip."</option>";
					else
						echo "<option value='".$fila->id."'>".$fila->descrip."</option>";
				}
			}
		}
	}

	/**************************************************************
	 *
	 *  BUSCA LOS CLIENTES POR TANQUE
	 *
	*/
	function buscagascli($sactivo='S'){
		$comodin= $this->datasis->traevalor('COMODIN');
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		if(strlen($comodin)==1 && $comodin!='%' && $mid!==false){
			$mid=str_replace($comodin,'%',$mid);
		}

		// Crea el indice en pers si
		$indice = $this->datasis->dameval('SHOW INDEX FROM pers WHERE Column_name="enlace"');
		$mSQL = 'ALTER TABLE pers ADD INDEX enlace (enlace);';
		if ($indice != 'pers') $this->db->query($mSQL);

		$qmid = $this->db->escape($mid);
		$qdb  = $this->db->escape('%'.$mid.'%');

		if($sactivo=='N'){
			$wactivo = '';
		}else{
			$wactivo = 'AND a.tipo<>0';
		}

		$data = '[ ]';
		if($mid !== false){
			$retArray = $retorno = array();
			$sel ='
			a.id, b.tanque, TRIM(a.nombre) AS nombre, TRIM(a.rifci) AS rifci, a.cliente, a.tipo,
			CONCAT(TRIM(a.dire11)," ",a.dire12) AS direc, CONCAT(TRIM(a.telefono)," ", 
			a.telefon2) telefono, a.mmargen, a.ciudad1, a.estado, a.vendedor, a.observa, a.grupo, a.contacto';

			//Mira si existe el codigo
			$mSQL="
			SELECT ${sel}
			FROM scli a
			JOIN ftan b ON a.cliente = b.cliente
			WHERE a.cliente=${qmid} ${wactivo}";

			// DEBE SER ACTIVO

			$query = $this->db->query($mSQL);
			if ($query->num_rows() == 1){
				$row = $query->row_array();
				$retArray['value']   = $row['cliente'];
				$retArray['label']   = 'Tanque '.$row['tanque'].' ('.$row['rifci'].') '.$this->en_utf8($row['nombre']);
				//$retArray['label']   = '('.$row['rifci'].') '.$this->en_utf8($row['nombre']);
				$retArray['rifci']   = $row['rifci'];
				$retArray['nombre']  = $this->en_utf8($row['nombre']);
				$retArray['cod_cli'] = $row['cliente'];
				$retArray['tipo']    = $row['tipo'];
				$retArray['telef']   = $this->en_utf8($row['telefono']);
				$retArray['direc']   = $this->en_utf8($row['direc']);
				$retArray['desc']    = floatval($row['mmargen']);
				$retArray['telefono']= $this->en_utf8($row['telefono']);
				$retArray['ciudad']  = $this->en_utf8($row['ciudad1']);
				$retArray['estado']  = $this->en_utf8($row['estado']);
				$retArray['vendedor']= $row['vendedor'];
				$retArray['observa'] = $this->en_utf8($row['observa']);
				$retArray['contacto']= $this->en_utf8($row['contacto']);
				$retArray['grupo']   = $row['grupo'];
				$retArray['tanque']  = $row['tanque'];
				$retArray['id']      = $row['id'];
				array_push($retorno, $retArray);
				$ww=" AND cliente<>${qmid}";
			}else{
				$ww='';
			}

			$mSQL="
			SELECT ${sel}
			FROM scli a
			JOIN ftan b ON a.cliente = b.cliente
			WHERE (a.cliente LIKE ${qdb} OR a.rifci LIKE ${qdb} OR a.nombre LIKE ${qdb} OR b.tanque LIKE ${qdb}) ${wactivo} ${ww}
			ORDER BY a.nombre LIMIT 50";

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['cliente'];
					$retArray['label']   = 'Tanque '.$row['tanque'].' ('.$row['rifci'].') '.$this->en_utf8($row['nombre']);
					$retArray['rifci']   = $row['rifci'];
					$retArray['nombre']  = $this->en_utf8($row['nombre']);
					$retArray['cod_cli'] = $row['cliente'];
					$retArray['tipo']    = $row['tipo'];
					$retArray['telef']   = $this->en_utf8($row['telefono']);
					$retArray['direc']   = $this->en_utf8($row['direc']);
					$retArray['desc']    = floatval($row['mmargen']);
					$retArray['telefono']= $this->en_utf8($row['telefono']);
					$retArray['ciudad']  = $this->en_utf8($row['ciudad1']);
					$retArray['estado']  = $this->en_utf8($row['estado']);
					$retArray['vendedor']= $row['vendedor'];
					$retArray['observa'] = $this->en_utf8($row['observa']);
					$retArray['contacto']= $this->en_utf8($row['contacto']);
					$retArray['grupo']   = $row['grupo'];
					$retArray['tanque']  = $row['tanque'];
					$retArray['id']      = $row['id'];
					array_push($retorno, $retArray);
				}
			}
			//if(($data)>0) 
			$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}


	function instalar(){
		if (!$this->db->table_exists('flle')) {
			$mSQL="
			CREATE TABLE flle (
				id       INT(11) NOT NULL AUTO_INCREMENT,
				numero   VARCHAR(8) NULL DEFAULT NULL,
				fecha    DATE NULL DEFAULT NULL,
				vehiculo INT(11) NULL DEFAULT NULL,
				chofer   INT(11) NULL DEFAULT NULL,
				tlitros  INT(11) NULL DEFAULT NULL,
				precio   DECIMAL(10,2) NULL DEFAULT NULL,
				iva      DECIMAL(10,2) NULL DEFAULT NULL,
				total    DECIMAL(10,2) NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('flle');
		//if(!in_array('<#campo#>',$campos)){ }
	
		if (!$this->db->table_exists('itflle')) {
			$mSQL="
			CREATE TABLE itflle (
				id        INT(11)       NOT NULL AUTO_INCREMENT,
				numero    VARCHAR(8)    NULL DEFAULT NULL,
				boleta    VARCHAR(10)   NULL DEFAULT NULL,
				factura   VARCHAR(10)   NULL DEFAULT NULL,
				cliente   CHAR(5)       NULL DEFAULT NULL,
				nombre    VARCHAR(40)   NULL DEFAULT NULL,
				tanque    INT(11)       NULL DEFAULT NULL,
				inicial   INT(11)       NULL DEFAULT NULL,
				final     INT(11)       NULL DEFAULT NULL,
				litros    INT(11)       NULL DEFAULT NULL,
				precio    DECIMAL(10,2) NULL DEFAULT NULL,
				iva       DECIMAL(10,2) NULL DEFAULT NULL,
				monto     DECIMAL(10,2) NULL DEFAULT NULL,
				formap    CHAR(1)       NULL DEFAULT NULL,
				referen   VARCHAR(50)   NULL DEFAULT NULL,
				tasa      DECIMAL(10,4) NULL DEFAULT NULL,
				PRIMARY KEY (id)
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM
			ROW_FORMAT=COMPACT			
			";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('tarigas')) {
			$mSQL="
			CREATE TABLE tarigas (
				tipo    CHAR(1)       NULL DEFAULT NULL,
				gaceta  VARCHAR(50)   NULL DEFAULT NULL,
				fecha   DATE          NULL DEFAULT NULL,
				tarifa  DECIMAL(10,4) NULL DEFAULT NULL,
				iva     DECIMAL(10,2) NULL DEFAULT NULL,
				id      INT(11)       NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
			)
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM
			ROW_FORMAT=COMPACT;
			";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('itflle');
		//if(!in_array('<#campo#>',$campos)){ }
	}
	
	function en_utf8($str){
		if($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1'){
			return utf8_encode($str);
		}else{
			return $str;
		}
	}

}



