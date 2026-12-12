<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Evalp extends Controller {
	var $mModulo = 'EVALP';
	var $titp    = 'Evaluaciones';
	var $tits    = 'Evaluaciones';
	var $url     = 'nomina/evalp/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'EVALP', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'736','titulo'=>'Evaluacion','mensaje'=>'Evaluaciones','panel'=>'EVALUACION','ejecutar'=>'nomina/evalp','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>900,'alto'=>600));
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
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro'),
			array('id'=>'feval',  'title'=>'Evaluacion'),
			
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['script']       = script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('EVALP', 'JQ');
		$param['otros']        = $this->datasis->otros('EVALP', 'JQ');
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
		$bodyscript = '		<script type="text/javascript">';

		$bodyscript .= '
		function evalpadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		$("#feval").dialog({
			autoOpen: false, height: 500, width: 700, modal: true
		});';

		$bodyscript .= '
		function evalpedit(){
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
		function evalpshow(){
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
		function evalpdel() {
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/EVALP').'/\'+json.pk.id+\'/id\'').';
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
		$("#imprime").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				'.$this->datasis->jwinopen(site_url('formatos/ver/EVALP').'/\'+id+\'\'').';
			}else{
				$.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");
			}
		});';

		$bodyscript .= '});'."\n";

		$bodyscript .= "\n</script>\n";
		$bodyscript .= "";
		return $bodyscript;
	}

	function evalua(){
		echo '<h1>Hola</h1>';
		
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
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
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

		$grid->addField('periodo');
		$grid->label('Periodo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('resultado');
		$grid->label('Resultado');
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

		$grid->addField('evaluado');
		$grid->label('Trabajador');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('trabajador');
		$grid->label('Trabajador');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('nevalua');
		$grid->label('Evaluador');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('evaluador');
		$grid->label('Evaluador');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('resultado');
		$grid->label('Resultado');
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


		$grid->addField('comenta2');
		$grid->label('Comentario Trabajador');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));

		$grid->addField('comenta1');
		$grid->label('Comentario Evaluador');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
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
					$.ajax({
						url: "'.site_url($this->url.'tabla').'/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			}'
		);
		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('EVALP','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('EVALP','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('EVALP','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('EVALP','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: evalpadd, editfunc: evalpedit, delfunc: evalpdel, viewfunc: evalpshow");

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
	// Tabla
	function tabla($id){
		$mSQL = "
		SELECT 
			b.codigo, 
			CONCAT(b.nombre,' ',b.apellido) evaluador, 
			CONCAT(c.nombre,' ',c.apellido) evaluado, 
			d.descrip cargo1, 
			e.descrip cargo2
		FROM evalp a
		JOIN pers  b ON a.evaluador = b.codigo
		JOIN pers  c ON a.evaluado  = c.codigo
		JOIN carg  d ON b.cargo = d.cargo
		JOIN carg  e ON c.cargo = e.cargo
		WHERE a.id = ${id}";
		$salida = '';
		$evalp = $this->datasis->damereg($mSQL); 
		if (!empty($evalp)){
			$salida .= '<table style="font-size:8pt;width:100%;border:1px solid;">';
			$salida .= '<tr><td style="background:#E5E5E5;"><b>Nombre del Trabajador</b></td></tr>';
			$salida .= '<tr><td>'.$evalp['evaluado'].'</td></tr>';
			$salida .= '<tr><td style="background:#E5E5E5;">Cargo</td></tr><tr><td>'.$evalp['cargo2'].'</td></tr>';
			$salida .= '</table>';

			$salida .= '<table style="font-size:8pt;width:100%;border:1px solid;">';
			$salida .= '<tr><td style="background:#E5E5E5;"><b>Nombre del Evaluador</b></td></tr>';
			$salida .= '<tr><td>'.$evalp['evaluador'].'</td></tr>';
			$salida .= '<tr><td style="background:#E5E5E5;">Cargo</td></tr><tr><td>'.$evalp['cargo1'].'</td></tr>';
			$salida .= '</table>';
		}
		echo $salida;
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('view_evalp');

		$response   = $grid->getData('view_evalp', array(array()), array(), false, $mWHERE, 'numero','desc' );
		//$response   = $grid->getData('evalp', array(array("table" => "pers", "join" => "evalp.evaluado=pers.codigo", "fields" => array("nombre","apellido"))), array(), false, $mWHERE, 'numero','DESC' );


		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData()
	{
/*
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
				$check = $this->datasis->dameval("SELECT count(*) FROM evalp WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('evalp', $data);
					echo "Registro Agregado";

					logusu('EVALP',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM evalp WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM evalp WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE evalp SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("evalp", $data);
				logusu('EVALP',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('evalp', $data);
				logusu('EVALP',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM evalp WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM evalp WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM evalp WHERE id=$id ");
				logusu('EVALP',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
		*/ 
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


		$grid->addField('funcion');
		$grid->label('Funcion');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('grupof');
		$grid->label('Grupo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 400,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));

		$grid->addField('nota');
		$grid->label('Ponderacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));
		$grid->setGrouping('grupof');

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
			$id = $this->datasis->dameval("SELECT MAX(numero) FROM evalp");
		}
		if(empty($id)) return "";
		$numero = $this->datasis->dameval("SELECT numero FROM evalp WHERE id=$id");
		$grid   = $this->jqdatagrid;
		$mSQL   = "
			SELECT a.*, c.grupo grupof 
			FROM itevalp a 
			JOIN evalf b ON a.funcion=b.id 
			JOIN evalg c ON b.grupo = c.id
			WHERE a.numero='$numero' 
			ORDER BY b.grupo, b.cargo, b.id ";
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
		
		';

		$script .= '
			$("#evaluador").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
						url:  "'.site_url('nomina/evalp/buscaevador').'/S",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#nevaluador").html("");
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
					$("#evaluador").attr("readonly", "readonly");
					$("#nevaluador").html(ui.item.nombre);
					setTimeout(function() {  $("#evaluador").removeAttr("readonly"); }, 1500);
				}
			});
		';

		$script .= '
			$("#evaluado").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					neva = $("evaluador").val();
					$.ajax({
						url:  "'.site_url('nomina/evalp/buscaevaldo').'",
						type: "POST",
						dataType: "json",
						data: ({"q":req.term, "nevalua":neva}),
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#ntrabajador").html("");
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
					$("#evaluado").attr("readonly", "readonly");
					$("#ntrabajador").html(ui.item.nombre);
					setTimeout(function() {  $("#evaluado").removeAttr("readonly"); }, 1500);
					$.post("'.site_url('nomina/evalp/buscafun').'", { trabajador: ui.item.value })
					.done(function( data ) { 
						$("#funciones").html(data); 
						totalizar();
					});
				}
			});
		';

		$script .= '
		});
		';

		$do = new DataObject('evalp');

		$do->rel_one_to_many('itevalp','itevalp','numero');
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
		$edit->numero->readonly = true;
		$edit->numero->mode='autohide';
		$edit->numero->maxlength=8;
		//$edit->numero->apply_rules=false; //necesario cuando el campo es clave y no se pide al usuario
		//$edit->numero->when=array('show','modify');

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->periodo = new dropdownField('Periodo','periodo');
		$edit->periodo->options('SELECT MID(fecha,1,7) codigo, MID(fecha,1,7) periodo FROM logusu WHERE fecha > DATE_ADD(CURDATE(), INTERVAL -180 DAY) GROUP BY MID(fecha,1,7) ORDER BY fecha DESC');
		$edit->periodo->style = 'width:70px;';

		$edit->evaluado = new inputField('Trabajador','evaluado');
		$edit->evaluado->rule='required';
		$edit->evaluado->size =10;
		$edit->evaluado->maxlength =15;
		
		$edit->evaluador = new inputField('Evaluador','evaluador');
		$edit->evaluador->rule='required';
		$edit->evaluador->size =10;
		$edit->evaluador->maxlength =15;

		$edit->comenta1 = new textareaField('Comentario Evaluador','comenta1');
		$edit->comenta1->rule='';
		$edit->comenta1->cols = 50;
		$edit->comenta1->rows = 2;

		$edit->comenta2 = new textareaField('Comentario Trabajador','comenta2');
		$edit->comenta2->rule='';
		$edit->comenta2->cols = 50;
		$edit->comenta2->rows = 2;

		$edit->resultado = new inputField('Resultado','resultado');
		$edit->resultado->css_class='inputnum';
		$edit->resultado->size =10;
		$edit->resultado->maxlength =10;
		$edit->resultado->readonly = true;
		
		//******************************************************************
		// Detalle 
		$edit->funcion = new hiddenField('Funciones','funcion_<#i#>');
		$edit->funcion->rule='integer';
		$edit->funcion->db_name  = 'funcion';
		$edit->funcion->css_class='inputonlynum';
		$edit->funcion->size = 13;
		$edit->funcion->maxlength =11;
		$edit->funcion->rel_id ='itevalp';

		$edit->descrip = new inputField('Descrip','descrip_<#i#>');
		$edit->descrip->rule='';
		$edit->descrip->db_name  = 'descrip';
		$edit->descrip->css_class='';
		$edit->descrip->size =70;
		$edit->descrip->maxlength =100;
		$edit->descrip->rel_id ='itevalp';

		$edit->nota = new inputField('Nota','nota_<#i#>');
		$edit->nota->rule      = 'integer';
		$edit->nota->db_name   = 'nota';
		$edit->nota->css_class = 'inputonlynum';
		$edit->nota->size      = 13;
		$edit->nota->maxlength = 11;
		$edit->nota->rel_id    = 'itevalp';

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
			$conten['detalle'] = '';
			$sal    = array();
			$salida = 'No se encontraron resultados';
			$maxi = $edit->max_rel_count['itevalp'];
			$grid = array( 1=>true, 2=>true, 3=>true, );
			if ( $maxi > 0 ){
				$salida = '<table width="100%">';
				$grupo = 'X]X]X]X]X';
				for ( $i=0;$i<$maxi;$i++ ){
					$total=0;
					$obj = "funcion_$i";
					if ($edit->$obj->value > 0 ){
						$mSQL = '
						SELECT b.id idf, b.porcent porcentaje, 
							c.id, c.grupo, 
							b.nombre funcion, 
							b.base, b.grupo grupoid
							FROM evalf b 
							JOIN evalg c ON b.grupo = c.id
							WHERE b.id = '.$edit->$obj->value;
						$evalf = $this->datasis->damereg($mSQL);
						if ( $grid[$evalf['id']] ){
							$sal[$evalf['id']] = '<tr><td colspan="2" style="background:#FAFAFA;font-size:14pt;"><b>'.$this->datasis->en_utf8($evalf['grupo']).'</b></td></tr>';
							$grid[$evalf['id']] = false;
						}
						$onota = "nota_$i";
						$sal[$evalf['id']] .= '<input type="hidden" id="funcion_'.$i.'"    name="funcion_'.$i.'"    value="'.$evalf['idf'].'">';
						$sal[$evalf['id']] .= '<input type="hidden" id="base_'.$i.'"       name="base_'.$i.'"       value="'.$evalf['base'].'">';
						$sal[$evalf['id']] .= '<tr>';
						$sal[$evalf['id']] .= '<td class="littletablerowth"><textarea id="descrip_'.$i.'" name="descrip_'.$i.'" cols="80" rows="1">'.$this->datasis->en_utf8($evalf['funcion']).'</textarea></td>';
						$sal[$evalf['id']] .= '<td class="littletablerow"  ><input    id="nota_'.$i.'"    name="nota_'.$i.'"    type="number" size="4" min="0" max="'.$evalf['base'].'" value="'.$edit->$onota->value.'"/></td></td>';
						$sal[$evalf['id']] .= '<td class="littletablerow"  ><input type="hidden"   id="porcentaje_'.$i.'"    name="porcentaje_'.$i.'"    type="number" size="4" min="0" max="'.$evalf['porcentaje'].'" value="'.$evalf['porcentaje'].'"/></td></td>';

						$sal[$evalf['id']] .= '</tr>';
					}
				}
				$salida .= implode(" ",$sal);
				$salida .= '</table>';
				$conten['detalle'] = $salida;
			}
			$conten['form']    =& $edit;
			$this->load->view('view_evalp', $conten);
		}
	}

	//******************************************************************
	// BUSCA EVALUADOR
	function buscaevador($evalua='N'){
		$mid  = $this->input->post('q');
		if($mid == false) $mid  = $this->input->post('term');

		$qdb  = $this->db->escape('%'.$mid.'%');
		$qmid = $this->db->escape($mid.'%');

		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="
			SELECT codigo, CONCAT(TRIM(apellido),', ',TRIM(nombre),' (',nacional,TRIM(cedula),')') AS label,
				CONCAT(TRIM(apellido),', ',TRIM(nombre))  nombre, sueldo, enlace,TRIM(cedula) AS cedula, nacional
			FROM pers 
			WHERE ";
			//if ( $evalua == 'S') 
			$mSQL .= " evalua = 'S' AND ";
			
			$mSQL .= "
			(nombre LIKE ${qdb} OR apellido LIKE ${qdb} OR codigo LIKE ${qmid}  OR enlace LIKE ${qmid})
			ORDER BY nombre LIMIT 20";
			$query = $this->db->query($mSQL);

			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['codigo'];
					$retArray['label']   = $this->datasis->en_utf8($row['label']);
					$retArray['nombre']  = $this->datasis->en_utf8($row['nombre']);
					$retArray['sueldo']  = $row['sueldo'];
					$retArray['cedula']  = $row['cedula'];
					$retArray['nacional']= $row['nacional'];
					$retArray['enlace']  = $this->datasis->en_utf8($row['enlace']);
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
		return true;
	}

	//******************************************************************
	// BUSCA EVALUADO
	function buscaevaldo($evalua='N'){
		$mid     = $this->input->post('q');
		$nevalua = $this->input->post('nevalua');
		if($mid == false) $mid  = $this->input->post('term');

		$qdb  = $this->db->escape('%'.$mid.'%');
		$qmid = $this->db->escape($mid.'%');

		$data = '[]';
		if($mid !== false){
			$retArray = $retorno = array();
			$mSQL="
			SELECT codigo, CONCAT(TRIM(apellido),', ',TRIM(nombre),' (',nacional,TRIM(cedula),')') AS label,
				CONCAT(TRIM(apellido),', ',TRIM(nombre))  nombre, sueldo, enlace,TRIM(cedula) AS cedula, nacional
			FROM pers 
			WHERE ";
			//if ( $evalua == 'S') 
			//$mSQL .= " evaluador=".$this->db->escape($nevalua)." AND ";
			
			$mSQL .= "
			(nombre LIKE ${qdb} OR apellido LIKE ${qdb} OR codigo LIKE ${qmid}  OR enlace LIKE ${qmid})
			ORDER BY nombre LIMIT 20";
			$query = $this->db->query($mSQL);

			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']   = $row['codigo'];
					$retArray['label']   = $this->datasis->en_utf8($row['label']);
					$retArray['nombre']  = $this->datasis->en_utf8($row['nombre']);
					$retArray['sueldo']  = $row['sueldo'];
					$retArray['cedula']  = $row['cedula'];
					$retArray['nacional']= $row['nacional'];
					$retArray['enlace']  = $this->datasis->en_utf8($row['enlace']);
					array_push($retorno, $retArray);
				}
				$data = json_encode($retorno);
			}
		}
		echo $data;
		return true;
	}


	//******************************************************************
	// Crea tabla de Funciones
	function creatabfun($trabajador){
		$mSQL = "
		SELECT a.codigo, b.id idf, b.porcent porcentaje,
			CONCAT(a.nacional,a.cedula) cedula, 
			CONCAT(a.nombre,' ',a.apellido) nombre, c.id,
			c.grupo, a.cargo, b.nombre funcion, b.base, b.grupo grupoid
		FROM pers a 
		JOIN evalf b ON a.cargo = b.cargo
		JOIN evalg c ON b.grupo = c.id
		WHERE b.activo='S' AND a.status = 'A' AND a.codigo = '${trabajador}'
		UNION ALL
		SELECT a.codigo, b.id idf, b.porcent porcentaje,
			CONCAT(a.nacional,a.cedula) cedula, 
			CONCAT(a.nombre,' ',a.apellido) nombre, c.id,
			c.grupo, a.cargo, b.nombre funcion, b.base, b.grupo grupoid
		FROM pers a 
		JOIN evalf b ON b.cargo = ''
		JOIN evalg c ON b.grupo = c.id
		WHERE b.activo = 'S' AND a.status = 'A' AND a.codigo = '${trabajador}'
		ORDER BY codigo, id, idf";
		return $mSQL;
	}

	//******************************************************************
	// Busca las Funciones
	function buscafun(){
		$trabajador = $this->input->post('trabajador');
		$mSQL = $this->creatabfun($trabajador);
		$salida = 'No se encontraron resultados';
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0) {
			$salida = '<table width="100%">';
			$grupo = 0;
			$i = 0;
			foreach($query->result() as $row){
				if ($grupo <> $row->id){
					$salida .= '<tr><td colspan="2" style="background:#FAFAFA;font-size:14pt;"><b>'.$this->datasis->en_utf8($row->grupo).'</b></td></tr>';
					$grupo = $row->id;
				}
				$idf = $row->idf;
				$salida .= '<input type="hidden" id="funcion_'.$i.'"    name="funcion_'.$i.'"    value="'.$row->idf.'">';
				$salida .= '<input type="hidden" id="porcentaje_'.$i.'" name="porcentaje_'.$i.'" value="'.$row->porcentaje.'">';
				$salida .= '<input type="hidden" id="base_'.$i.'"       name="base_'.$i.'"       value="'.$row->base.'">';
				
				$salida .= '<tr>';
				$salida .= '<td class="littletablerowth"><textarea readonly id="descrip_'.$i.'" name="descrip_'.$i.'" cols="80" rows="1">'.$this->datasis->en_utf8($row->funcion).'</textarea></td>';
				$salida .= '<td class="littletablerow"  ><input    id="nota_'.$i.'"    name="nota_'.$i.'"    type="number" size="4" min="0" max="'.$row->base.'" value="1" /></td>';
				$salida .= '</tr>';
				$i++;
			}
			$salida .= '</table>';
		} 
		echo $salida;
	}

	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		$cana=$do->count_rel('itevalp');
		for($i=0;$i<$cana;$i++){
			$itfuncion = $do->get_rel('itevalp','funcion',$i);
			$max    = $this->datasis->dameval('SELECT base FROM evalf WHERE id='.$itfuncion);
			$itcana = $do->get_rel('itevalp','nota',$i);
			if ( $itcana > $max ){
				$do->error_message_ar['pre_ins']='Funcion con ponderacion superior al maximo';
				return false;
			}
			if ( $itcana < 1 ){
				$do->error_message_ar['pre_ins']='Funcion con ponderacion menor que 1';
				return false;
			}
		}
		$numero  = $this->datasis->fprox_numero('nevalp');
		$do->set('numero',$numero);
		$do->set('estampa',  date('Y-m-d'));
		$do->set('hora',     date('h:i:s'));
		$do->set('usuario',  $this->session->userdata('usuario'));
		return true;
	}

	function _pre_update($do){
		$numero  = $do->get('numero');
		$cana=$do->count_rel('itevalp');
		for($i=0;$i<$cana;$i++){
			$itfuncion = $do->get_rel('itevalp','funcion',$i);
			$max    = $this->datasis->dameval('SELECT base FROM evalf WHERE id='.$itfuncion);
			$itcana = $do->get_rel('itevalp','nota',$i);
			if ( $itcana > $max ){
				$do->error_message_ar['pre_upd']='Funcion con nota superior al maximo';
				return false;
			}
		}
		$do->set('estampa',  date('Y-m-d'));
		$do->set('hora',     date('h:i:s'));
		$do->set('usuario',  $this->session->userdata('usuario'));
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		return true;
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		$numero = $do->get('numero');
		$mSQL = "
		UPDATE evalp SET resultado = 
			(SELECT ROUND(sum(prom2),2) prom FROM (
			SELECT (sum(a.nota*b.porcent)/b.base) prom2
			FROM itevalp a 
			JOIN evalf   b ON a.funcion = b.id 
			WHERE a.numero = '${numero}' ) aaa)
			WHERE numero =  '${numero}'
		";
		$this->db->query($mSQL);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		$numero = $do->get('numero');
		$mSQL = "
		UPDATE evalp SET resultado = 
			(SELECT ROUND(sum(prom2),2) prom FROM (
			SELECT (sum(a.nota*b.porcent)/b.base) prom2
			FROM itevalp a 
			JOIN evalf   b ON a.funcion = b.id 
			WHERE a.numero = '${numero}' ) aaa)
			WHERE numero =  '${numero}'
		";
		$this->db->query($mSQL);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	function instalar(){
		if (!$this->db->table_exists('evalp')) {
			$mSQL="
			CREATE TABLE evalp (
				numero    VARCHAR(8) NOT NULL DEFAULT '',
				fecha     DATE      NOT NULL,
				periodo   VARCHAR(7)    NULL DEFAULT NULL,
				evaluador VARCHAR(15)   NULL DEFAULT NULL,
				evaluado  VARCHAR(15)   NULL DEFAULT NULL,
				comenta1  VARCHAR(300)  NULL DEFAULT NULL,
				comenta2  VARCHAR(300)  NULL DEFAULT NULL,
				resultado DECIMAL(10,2) NULL DEFAULT NULL,
				usuario   VARCHAR(12)   NULL DEFAULT '',
				estampa   DATE          NULL DEFAULT NULL,
				hora      VARCHAR(8)    NULL DEFAULT '',
				id        INT(11)   NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX numero (`numero`)
			)
			COLLATE='utf8mb4_general_ci'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('itevalp')) {
			$mSQL="
			CREATE TABLE itevalp (
				numero   VARCHAR(8) NOT NULL DEFAULT '',
				funcion  INT(11) NULL DEFAULT NULL,
				descrip  VARCHAR(300) NULL DEFAULT NULL,
				nota     INT(11) NULL DEFAULT NULL,
				id       INT(11)   NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX numero (numero, funcion)
			)
			COLLATE='utf8mb4_general_ci'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('evalp');
		if(!in_array('periodo',$campos)) $this->db->query("ALTER TABLE evalp ADD COLUMN periodo VARCHAR(7) NOT NULL AFTER fecha");

		if(!$this->db->table_exists('view_evalp')) {
			$mSQL = '
				CREATE ALGORITHM=UNDEFINED 
				DEFINER=`'.$this->db->username.'`@`'.$this->db->hostname.'` 
				SQL SECURITY INVOKER 
				VIEW view_evalp AS 
				select a.numero AS numero,a.fecha AS fecha,a.periodo AS periodo,a.evaluador AS `evaluador`,`a`.`evaluado` AS `evaluado`,`a`.`comenta1` AS `comenta1`,`a`.`comenta2` AS `comenta2`,`a`.`resultado` AS `resultado`,`a`.`usuario` AS `usuario`,`a`.`estampa` AS `estampa`,`a`.`hora` AS `hora`,`a`.`id` AS `id`,concat(`b`.`nombre`," ",`b`.`apellido`) AS `trabajador`,concat(`c`.`nombre`," ",`c`.`apellido`) AS `nevalua` 
				from ((`evalp` `a` join `pers` `b` on(`a`.`evaluado` = `b`.`codigo`)) join `pers` `c` on(`a`.`evaluador` = `c`.`codigo`))';
			$this->db->simple_query($mSQL);
		}

	}
}

