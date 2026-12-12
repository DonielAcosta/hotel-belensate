<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Recla extends Controller {
	var $mModulo = 'RECLA';
	var $titp    = 'Reclamos de Clientes';
	var $tits    = 'Reclamos de Clientes';
	var $url     = 'ventas/recla/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'RECLA', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'160','titulo'=>'Reclamos','mensaje'=>'Reclamos de Clientes','panel'=>'DESPACHO','ejecutar'=>'ventas/recla','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>1000,'alto'=>600));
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

		$sidaincluir = $this->datasis->sidapuede('RECLA','INCLUIR%');
		if($sidaincluir){
			$grid->wbotonadd(array("id"=>"motivos",  "img"=>"images/rendicion.jpg","alt" => 'Motivo de devolucion', "label"=>"Motivos Desv."));
			$grid->wbotonadd(array("id"=>"fpers",    "img"=>"images/face-crying.png","alt" => 'Agregar Trabajador', "label"=>"Agregar Trabajador"));
		}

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
		$param['listados']     = $this->datasis->listados('RECLA', 'JQ');
		$param['otros']        = $this->datasis->otros('RECLA', 'JQ');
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
		function reclaadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function reclaedit(){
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
		function reclashow(){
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
		function recladel() {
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/RECLA').'/\'+json.pk.id+\'/id\'').';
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
			$.post("'.site_url('ventas/recla/motivoform').'",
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
				'.$this->datasis->jwinopen(site_url('formatos/ver/RECLA').'/\'+id').';
			} else { $.prompt("<h1>Por favor Seleccione un reclamo primero</h1>");}
		});';

		// Agregar Persona
		$mSQL = 'SELECT cedula, CONCAT(TRIM(nombre)," ",TRIM(apellido)) nombre FROM pers WHERE status="A" ORDER BY nombre ';
		$traba = $this->datasis->llenaopciones($mSQL, false, 'mcedula');
		$traba = str_replace('"',"'",$traba);
		
		$bodyscript .= '
		$("#fpers").click( function(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h1>Agrega Persona?</h1>  Trabajador '.$traba.'",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
							$.post("'.site_url($this->url.'fpersona').'/"+id+"/"+f.mcedula,
							function(data){
								alert(data);
							})
						}}
				})
			}else{
				$.prompt("<h1>Por favor Seleccione un reclamo</h1>");
			}
		});';


		$bodyscript .= '});'."\n";

		$bodyscript .= '
		function borraper(nid){
			$.post("'.site_url($this->url.'borraper').'/"+nid,
			function(data){
				alert(data);
			})
		};';


		$bodyscript .= "\n</script>\n";
		return $bodyscript;
	}

	//******************************************************************
	// Agrega trabajador a reclamo
	function fpersona($id=0, $cedula = 0){
		$recla = $this->datasis->damereg("SELECT * FROM recla WHERE id=".$this->db->escape($id));
		$pers  = $this->datasis->damereg("SELECT * FROM pers WHERE cedula=".$this->db->escape($cedula));
		$data = array(
			'numero' => $recla['numero'],
			'cedula' => $pers['cedula'],
			'nombre' => $pers['nombre']." ".$pers['apellido']
		);
		$this->db->insert('itreclai',$data);
		echo "Trabajador de Cedula: ".$cedula." realizado.";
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


		$grid->addField('cod_cli');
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

		$grid->addField('zona');
		$grid->label('Zona');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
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

*/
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
					$.ajax({
						url: "'.site_url('ventas/recla/tabla/').'/"+id,
						success: function(data){
							$("#ladicional").append(data);
						}
					});
				}
			}'
		);
		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('RECLA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('RECLA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('RECLA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('RECLA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: reclaadd, editfunc: reclaedit, delfunc: recladel, viewfunc: reclashow");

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
		$mWHERE = $grid->geneTopWhere('recla');

		$response   = $grid->getData('recla', array(array()), array(), false, $mWHERE, 'id','desc' );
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
			echo "Deshabilitado!!!";

		} elseif($oper == 'edit') {

			if(!$this->datasis->sidapuede('RECLA','MODIFICA%')){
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

			$row = $this->datasis->damerow("SELECT numero FROM recla WHERE id=${id}");
			if(empty($row)){
				echo 'Registro no encontrado';
				return false;
			}

			$this->db->where('id',     $id);
			$this->db->update('recla', $data);

			logusu('RECLA','Reclamo '.$row['numero'].' MODIFICADO');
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


		$grid->addField('desca');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('cana');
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

		$grid->setHeight('100');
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
			$id = $this->datasis->dameval("SELECT MAX(id) FROM recla");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM recla WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itrecla WHERE numero='$numero' ";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setDatait()
	{ }

	//******************************************************************
	// Panel izquierdo
	function tabla($id=0){
		if ( $id == 0){ return true;}
		$msalida = '';
		$id = intval($id);
		$recla = $this->datasis->damereg('SELECT * FROM recla WHERE id='.$id);
		$tipo  = $recla['tipo'];
		$dbnumero = $this->db->escape($recla['numero']); 

		$sidaincluir = $this->datasis->sidapuede('RECLA','INCLUIR%');

		$zona = $this->datasis->dameval('SELECT c.nombre FROM recla a JOIN scli b ON a.cod_cli=b.cliente JOIN zona c ON b.zona=c.codigo WHERE a.id='.$id);
		$msalida .= 'Zona: '.$zona;

		// Busca los implicados
		$query = $this->db->query('SELECT * FROM itreclai WHERE numero='.$dbnumero);
		if ($query->num_rows() > 0){
			$msalida .= '<table border="1" style="font-size:7pt;width:100%;border-collapse:collapse;padding:0px;">';
			$msalida .= '<tr><th>Cedula</th><th>Nombre</th><th></th>*</th></tr>';
			foreach( $query->result() as  $row ) {
				$msalida .= '<tr><td>'.$row->cedula.'</td><td>'.$row->nombre.'</td>';
				if($sidaincluir){
					$msalida .= '<td>'.img(array('src' =>'images/delete.png', 'height' => 16, 'alt'=>'Agregar fila', 'title' => 'Agregar fila', 'border'=>'0', 'margin'=>'0', 'onclick'=>'borraper(\''.$row->id.'\')')).'</td></tr>';
				}else{
					$msalida .= '<td>'.img(array('src' =>'images/delete.png', 'height' => 16, 'alt'=>'Agregar fila', 'title' => 'Agregar fila', 'border'=>'0', 'margin'=>'0', 'onclick'=>'alert(\'No tiene derechos de Eliminar\')')).'</td></tr>';
				}
			}
			$msalida .= '</table>';
		}
		
		// Busca el pedido y la preparacion
		if($tipo == 'F'){
			$query = $this->db->query('
				SELECT a.factura, COALESCE(e.us_codigo,concat("*",d.usuario)) usuario, c.estampa, d.fecha
				FROM itrecla a 
				JOIN pfac    b ON a.factura=b.factura
				JOIN itprepa c ON b.numero = c.numa
				JOIN sfac    d ON a.factura = d.numero AND tipo_doc = "F"
				LEFT JOIN usuario e ON c.usuario = e.us_codigo
				WHERE a.numero='.$dbnumero.'
				GROUP BY a.factura');
			if ($query->num_rows() > 0){
				$msalida .= '<table border="1" style="font-size:7pt;width:100%;border-collapse:collapse;padding:0px;">';
				$msalida .= '<tr><th>Factura</th><th>Fecha</th><th>Usuario</th></tr>';
				foreach( $query->result() as  $row ) {
					$msalida .= '<tr><td>'.$row->factura.'</td>';
					$msalida .= '<td>'.dbdate_to_human($row->fecha).'</td>';
					$msalida .= '<td>'.$row->usuario.'</td></tr>';
				}
				$msalida .= '</table>';
			}
		}else{
			$query = $this->db->query('
				SELECT a.factura, COALESCE(e.us_codigo,concat("*",d.usuario)) usuario, d.fecha
				FROM itrecla a 
				JOIN snte    d ON a.factura = d.numero 
				LEFT JOIN usuario e ON d.usuario = e.us_codigo
				WHERE a.numero= '.$dbnumero.'
				GROUP BY a.factura');
			if ($query->num_rows() > 0){
				$msalida .= '<table border="1" style="font-size:7pt;width:100%;border-collapse:collapse;padding:0px;">';
				$msalida .= '<tr><th>Nota de entrega</th><th>Fecha</th><th>Usuario</th></tr>';
				foreach( $query->result() as  $row ) {
					$msalida .= '<tr><td>'.$row->factura.'</td>';
					$msalida .= '<td>'.dbdate_to_human($row->fecha).'</td>';
					$msalida .= '<td>'.$row->usuario.'</td></tr>';
				}
				$msalida .= '</table>';
			}
		}
		echo $msalida;
		
	}

	// Borra la persona implicada
	function borraper($id = 0){
		$id = intval($id);
		$this->db->query('DELETE FROM itreclai WHERE id='.$id);
		echo 'Persona Borrada';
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


		$do = new DataObject('recla');
		$do->rel_one_to_many('itrecla','itrecla','numero');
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

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->rule='';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =15;

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->option('F','Factura');
		$edit->tipo->option('N','Nota de entrega');
		$edit->tipo->rule='';
		$edit->tipo->style= 'width:130px;';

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

		$edit->cliobser = new textareaField('Argumento del Cliente', 'cliobser');
		$edit->cliobser->rule = 'trim';
		$edit->cliobser->cols = 55;
		$edit->cliobser->rows =  2;
		$edit->cliobser->maxlength =200;

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));
		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));


		//******************************************************************
		// Detalle 
		$edit->factura = new inputField('Factura','factura_<#i#>');
		$edit->factura->rule      = '';
		$edit->factura->size      = 8;
		$edit->factura->maxlength = 8;
		$edit->factura->rel_id    = 'itrecla';
		$edit->factura->db_name   = 'factura';

		$edit->codigo = new inputField('Codigo','codigo_<#i#>');
		$edit->codigo->rule      = '';
		$edit->codigo->size      = 13;
		$edit->codigo->maxlength = 15;
		$edit->codigo->rel_id    = 'itrecla';
		$edit->codigo->db_name  = 'codigo';
		$edit->codigo->readonly  = true;

		$edit->desca = new inputField('Descripcion','desca_<#i#>');
		$edit->desca->rule      = '';
		$edit->desca->size      = 52;
		$edit->desca->maxlength = 50;
		$edit->desca->rel_id    = 'itrecla';
		$edit->desca->type      = 'inputhidden';
		$edit->desca->db_name   = 'desca';

		$edit->cana = new inputField('Cana','cana_<#i#>');
		$edit->cana->rule       = 'numeric';
		$edit->cana->css_class  = 'inputnum';
		$edit->cana->size       = 6;
		$edit->cana->maxlength  = 10;
		$edit->cana->rel_id     = 'itrecla';
		$edit->cana->db_name    = 'cana';

		$edit->preca = new inputField('Preca','preca_<#i#>');
		$edit->preca->rule='numeric';
		$edit->preca->css_class = 'inputnum';
		$edit->preca->size      = 10;
		$edit->preca->maxlength = 15;
		$edit->preca->rel_id    = 'itrecla';
		$edit->preca->db_name   = 'preca';
		$edit->preca->readonly  = true;

		$edit->tota = new inputField('Tota','tota_<#i#>');
		$edit->tota->rule      = 'numeric';
		$edit->tota->css_class = 'inputnum';
		$edit->tota->size      = 10;
		$edit->tota->maxlength = 15;
		$edit->tota->rel_id    = 'itrecla';
		$edit->tota->readonly  = true;
		$edit->tota->db_name   = 'tota';

		$edit->motivo = new dropdownField('Motivo','motivo_<#i#>');
		$edit->motivo->options('SELECT id, motivo FROM reclamot  ORDER BY motivo');
		$edit->motivo->style     = 'width:80px;';
		$edit->motivo->maxlength = 15;
		$edit->motivo->rel_id    = 'itrecla';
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
			$this->load->view('view_recla', $conten);
		}
	}

	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		$tipo = $do->get('tipo');
		// Valida que exista la factura y el preducto y que no haya sido devuleto 2 veces
/*
		$envia   = $do->get('envia');
		if($envia=='INFI'){
			$do->error_message_ar['pre_ins']='No se puede crear un inventario fisico desde este modulo';
			return false;
		}
*/
		$cana = $do->count_rel('itrecla');
	//	$cana2 = $do->count_rel('itsnte');

		if($tipo == 'F'){
			for($i = 0;$i < $cana;$i++){
				$itfactura   = $do->get_rel('itrecla', 'factura', $i);
				$dbitfactura = $this->db->escape($itfactura);
				$sinvrow=$this->datasis->damerow('SELECT fecha FROM sfac WHERE tipo_doc="F" AND numero='.$dbitfactura);

				if(empty($sinvrow)){
					$do->error_message_ar['pre_ins']='Factura ('.$i.')'.$itcodigo.' no valido';
					return false;
				}
				//$do->set_rel('itrecla', 'fecha',  $sinvrow['fecha'], $i);
			}
		}
	/*	for($i = 0;$i < $cana2;$i++){
			$itsnte    = $do->get_rel('itsnte', 'factura', $i);
			$dbitsnte  = $this->db->escape($itsnte);
			$sinvrow2  = $this->datasis->damerow('SELECT fecha FROM snte WHERE  numero='.$dbitsnte);
			if(empty($sinvrow2)){
				$do->error_message_ar['pre_ins']='Factura ('.$i.')'.$itcodigo.' no valido';
				return false;
			}
			//$do->set_rel('itrecla', 'fecha',  $sinvrow['fecha'], $i);
		}*/


		$numero  = $this->datasis->fprox_numero('nrecla');
		//$transac = $this->datasis->fprox_numero('ntransa');
		$do->set('numero' , $numero );
		//$do->set('transac', $transac);
		
		
		///INSERTA ZONA
		$cod_cli  = $do->get('cod_cli');
		$dbcod_cli= $this->db->escape($cod_cli);
		$scli     = $this->datasis->dameval("SELECT zona FROM scli WHERE cliente=${dbcod_cli}");
		$do->set('zona'  ,trim($scli));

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
		$mid    = trim($this->input->post('q'));
		$scli   = $this->input->post('scli');
		$sclidb = $this->db->escape($scli);

		$data = '{}';
		if(empty($scli)){
			$retArray[0]['label']   = 'Debe seleccionar un cliente primero';
			$retArray[0]['value']   = '';
			$retArray[0]['numero']  = 0;
			$retArray[0]['codigo']  = 0;
			$retArray[0]['desca']   = 0;
			$retArray[0]['preca']   = '';
			$data = json_encode($retArray);
			echo $data;
			return;
		}

		$csfac = $this->datasis->dameval("SELECT COUNT(*) FROM sfac WHERE cod_cli = ${sclidb} AND numero like '${mid}%'");
		$csnte = $this->datasis->dameval("SELECT COUNT(*) FROM snte WHERE cod_cli = ${sclidb} AND numero like '${mid}%'");
		if(!empty($mid)){
			$retArray = $retorno = array();

			if($csfac > 0){

				//echo $csfac;

				$mSQL = 
				"SELECT a.numero, b.codigoa, b.desca, b.preca
				FROM sfac a JOIN sitems b ON a.transac = b.transac
				WHERE a.cod_cli = ${sclidb} AND a.numero LIKE '${mid}%' 
				ORDER BY a.fecha DESC
				LIMIT 50";

				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$retArray['label']    = 'FC'.$row['numero'];
						$retArray['label']   .= ' Cod: '.$row['codigoa'].' '.preg_replace('/[^A-Za-z0-9. -]/', '', $row['desca']);      //htmlspecialchars($row['desca']);
						$retArray['value']    = $row['numero'];
						$retArray['factura']  = $row['numero'];
						$retArray['codigo']   = $row['codigoa'];
						$retArray['desca']    = preg_replace('/[^A-Za-z0-9. -]/', '', $row['desca']);
						$retArray['preca']    = $row['preca'];
						array_push($retorno, $retArray);
					}
					if ( !empty($retorno)) 
						$data = json_encode($retorno);
				}
			}


			if($csnte > 0 ){
				//echo $csnte;
				$mSQL = 
				"SELECT a.numero, b.codigo as codigoa, b.desca, b.precio as preca
				FROM snte a JOIN itsnte b ON a.transac = b.transac
				WHERE a.cod_cli = ${sclidb} AND a.numero LIKE '${mid}%' 
				ORDER BY a.fecha DESC
				LIMIT 50";

				$query = $this->db->query($mSQL);
				if ($query->num_rows() > 0){
					foreach( $query->result_array() as  $row ) {
						$retArray['label']    = 'NE'.$row['numero'];
						$retArray['label']   .= ' Cod: '.$row['codigoa'].' '.preg_replace('/[^A-Za-z0-9. -]/', '', $row['desca']);      //htmlspecialchars($row['desca']);
						$retArray['value']    = $row['numero'];
						$retArray['factura']  = $row['numero'];
						$retArray['codigo']   = $row['codigoa'];
						$retArray['desca']    = preg_replace('/[^A-Za-z0-9. -]/', '', $row['desca']);
						$retArray['preca']    = $row['preca'];
						array_push($retorno, $retArray);
					}
					if ( !empty($retorno)) 
						$data = json_encode($retorno);
				}
			}
		}
		//echo $mSQL.'  Data:'.$data;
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

		$grid->setUrlget(site_url('ventas/recla/getmotivo'));
		$grid->setUrlput(site_url('ventas/recla/setmotivo'));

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


	//******************************************************************
	// Notificar por Correo
	function mailnoti($id){
		$puede = $this->datasis->traevalor('RECLAMAIL','Activa el envio de correos al facturar');
		if ( $puede != 'S' ) return;
		$numero   = $this->datasis->dameval('SELECT maestra FROM sfac WHERE id='.$id);
		$dbnumero = $this->db->escape($numero);
		$pfac   = $this->datasis->damereg('SELECT a.*, b.email, b.zona FROM sfac a JOIN scli b ON a.cod_cli=b.cliente WHERE a.numero='.$dbnumero);
		$email  = $pfac['email'];
		if(empty($email)) return;
		$salida = $this->datasis->formato('RECLAMAIL',$pfac['id']);
		$titulo = $this->datasis->traevalor('TITULO1');
		
		$zona = $this->datasis->damereg('SELECT * FROM zona WHERE codigo='.$this->db->escape($pfac['zona']));
		if (empty($zona)){
			$ret = $this->datasis->correo( $email, $titulo.' factura cargada', $salida, $tipo='html' );	
		} else {
			$user   = trim($zona['correo']);
			$from   = 'Zona '.$zona['nombre'].' <'.$user.'>';
			$pass   = trim($zona['clave']);
			//echo $salida;
			$ret = $this->datasis->correoenv( $from, $user, $pass, $email, $titulo.' factura cargada', $salida, $tipo='html' );	
		}
	}


	function instalar(){
		if (!$this->db->table_exists('recla')) {
			$mSQL="
			CREATE TABLE recla (
				numero     VARCHAR(8) NOT NULL DEFAULT '',
				fecha      DATE NULL DEFAULT NULL,
				cod_cli    VARCHAR(5) NULL DEFAULT NULL,
				nombre     VARCHAR(200) NULL DEFAULT NULL,
				observa    TEXT NULL,
				exento     DECIMAL(15,2) NULL DEFAULT NULL,
				tasa       DECIMAL(5,2) NULL DEFAULT NULL,
				general    DECIMAL(15,2) NULL DEFAULT NULL,
				geneimpu   DECIMAL(15,2) NULL DEFAULT NULL,
				tasaadic   DECIMAL(5,2) NULL DEFAULT NULL,
				adicional  DECIMAL(15,2) NULL DEFAULT NULL,
				adicimpu   DECIMAL(15,2) NULL DEFAULT NULL,
				tasaredu   DECIMAL(5,2) NULL DEFAULT NULL,
				reducida   DECIMAL(15,2) NULL DEFAULT NULL,
				reduimpu   DECIMAL(15,2) NULL DEFAULT NULL,
				stotal     DECIMAL(15,2) NULL DEFAULT NULL,
				impuesto   DECIMAL(15,2) NULL DEFAULT NULL,
				gtotal     DECIMAL(15,2) NULL DEFAULT NULL,
				estampa    DATE NULL DEFAULT NULL,
				hora       CHAR(8) NULL DEFAULT NULL,
				usuario    VARCHAR(12) NULL DEFAULT NULL,
				modificado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				transac    VARCHAR(8) NULL DEFAULT NULL,
				operacion  CHAR(1) NOT NULL DEFAULT 'A' COMMENT 'Abierto, Cerrado',
				anulado    CHAR(1) NULL DEFAULT 'N',
				cliobser   TEXT NULL,
				id         INT(6) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id),
			  KEY modificado (modificado),
			  KEY nrocomp_cod_cli (numero,cod_cli)
			) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=latin1 ROW_FORMAT=FIXED";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('recla');
		if(!in_array('cliobser',$campos)) $this->db->query("ALTER TABLE recla ADD COLUMN cliobser TEXT       NULL DEFAULT '' ");
		if(!in_array('reparto', $campos)) $this->db->query("ALTER TABLE recla ADD COLUMN reparto  INT(11)    NULL COMMENT 'Reparto en el que se envio'");
		if(!in_array('zona',    $campos)) $this->db->query("ALTER TABLE recla ADD COLUMN zona     VARCHAR(8) NULL COMMENT 'Zona del Cliente'");
		if(!in_array('tipo',    $campos)) $this->db->query("ALTER TABLE recla ADD COLUMN tipo     VARCHAR(8) NULL DEFAULT ''");
		
		$this->db->query('UPDATE recla a JOIN scli b ON a.cod_cli = b.cliente SET a.zona = b.zona WHERE a.zona <> b.zona');

		if (!$this->db->table_exists('itrecla')) {
			$mSQL="
			CREATE TABLE itrecla (
				numero  VARCHAR(8)    NULL DEFAULT NULL,
				factura VARCHAR(8)    NULL DEFAULT NULL,
				codigo  VARCHAR(15)   NULL DEFAULT NULL,
				desca   VARCHAR(50)   NULL DEFAULT NULL,
				cana    DECIMAL(10,2) NULL DEFAULT NULL,
				preca   DECIMAL(15,2) NULL DEFAULT NULL,
				tota    DECIMAL(15,2) NULL DEFAULT NULL,
				motivo  INT(11)       NULL DEFAULT NULL,
				iva     DECIMAL(5,2)  NULL DEFAULT NULL,
				transac CHAR(8)       NULL DEFAULT NULL,
				estampa DATE          NULL DEFAULT NULL,
				hora    CHAR(8)       NULL DEFAULT NULL,
				usuario CHAR(12)      NULL DEFAULT NULL,
				idrecla INT(6)        NULL DEFAULT NULL,
				id      INT(6) NOT    NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX Numero (numero),
				INDEX factura (factura)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			ROW_FORMAT=FIXED;
			";
			$this->db->query($mSQL);
		}

		// Tabla de Imputados
		if (!$this->db->table_exists('itreclai')) {  
			$mSQL="
			CREATE TABLE itreclai (
				numero  VARCHAR(8)    NULL DEFAULT NULL,
				cedula  VARCHAR(10)   NULL DEFAULT NULL,
				nombre  VARCHAR(50)   NULL DEFAULT NULL,
				id      INT(6) NOT    NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				INDEX numero (numero),
				INDEX cedula (cedula)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			ROW_FORMAT=FIXED;
			";
			$this->db->query($mSQL);
		}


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
	}
}
