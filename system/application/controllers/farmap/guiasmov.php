<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Guiasmov extends Controller {
	var $mModulo = 'GUIASMOV';
	var $titp    = 'GUIAS DE MOVIMIENTO';
	var $tits    = 'GUIAS DE MOVIMIENTO';
	var $url     = 'farmap/guiasmov/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'GUIASMOV', $ventana=0, $this->titp  );
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'170','titulo'=>'Guias Farmapatria','mensaje'=>'Guias Farmapatria','panel'=>'FARMA PATRIA','ejecutar'=>'/farmap/guiasmov','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$param['listados']     = $this->datasis->listados('GUIASMOV', 'JQ');
		$param['otros']        = $this->datasis->otros('GUIASMOV', 'JQ');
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
		function guiasmovadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function guiasmovedit(){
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
		function guiasmovshow(){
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
		function guiasmovdel() {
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/GUIASMOV').'/\'+json.pk.id+\'/id\'').';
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
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				alert(ret.numero);
				window.open(\'http://www.sicm.gob.ve/g_4cguia.php?id_guia=\'+ret.numero, \'_blank\', \'width=900, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}}
		)
		';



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
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('estatus');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('ndoc');
		$grid->label('Documento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('esicm');
		$grid->label('Esicm');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('rsicm');
		$grid->label('Rsicm');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('erazon');
		$grid->label('Erazon');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('rrazon');
		$grid->label('Rrazon');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('erif');
		$grid->label('Erif');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('rrif');
		$grid->label('Rrif');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('etipo');
		$grid->label('Etipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('rtipo');
		$grid->label('Rtipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('edirecc');
		$grid->label('Edirecc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('rdirecc');
		$grid->label('Rdirecc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('eciudad');
		$grid->label('Eciudad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('rciudad');
		$grid->label('Rciudad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('etlf');
		$grid->label('Etlf');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('rtlf');
		$grid->label('Rtlf');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('econt');
		$grid->label('Econt');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('rcont');
		$grid->label('Rcont');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('eemail');
		$grid->label('Eemail');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('remail');
		$grid->label('Remail');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('bultos');
		$grid->label('Bultos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('renglones');
		$grid->label('Renglones');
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


		$grid->addField('unidades');
		$grid->label('Unidades');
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
		$grid->setAdd(    $this->datasis->sidapuede('GUIASMOV','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('GUIASMOV','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('GUIASMOV','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('GUIASMOV','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: guiasmovadd, editfunc: guiasmovedit, delfunc: guiasmovdel, viewfunc: guiasmovshow");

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
		$mWHERE = $grid->geneTopWhere('farmap.guiasmov');

		$response   = $grid->getData('farmap.guiasmov', array(array()), array(), false, $mWHERE, 'id','desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM guiasmov WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('guiasmov', $data);
					echo "Registro Agregado";

					logusu('GUIASMOV',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM guiasmov WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM guiasmov WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE guiasmov SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("guiasmov", $data);
				logusu('GUIASMOV',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('guiasmov', $data);
				logusu('GUIASMOV',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM guiasmov WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM guiasmov WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM guiasmov WHERE id=$id ");
				logusu('GUIASMOV',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	//Definicion del Grid y la Forma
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


		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 350,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('cantidad');
		$grid->label('Cantidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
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
			$id = $this->datasis->dameval("SELECT MAX(id) FROM farmap.guiasmov");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM farmap.guiasmov WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM farmap.guiasitem WHERE numero='$numero' ";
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

	//***********************************
	// DataEdit  
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('guiasmov');

		$do->rel_one_to_many('guiasitem','guiasitem','numero');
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
		$edit->numero->size =17;
		$edit->numero->maxlength =15;

		$edit->estatus = new inputField('Estatus','estatus');
		$edit->estatus->rule='';
		$edit->estatus->size =52;
		$edit->estatus->maxlength =50;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->vence = new dateonlyField('Vence','vence');
		$edit->vence->rule='chfecha';
		$edit->vence->calendar=false;
		$edit->vence->size =10;
		$edit->vence->maxlength =8;

		$edit->ndoc = new inputField('Ndoc','ndoc');
		$edit->ndoc->rule='';
		$edit->ndoc->size =52;
		$edit->ndoc->maxlength =50;

		$edit->esicm = new inputField('Esicm','esicm');
		$edit->esicm->rule='';
		$edit->esicm->size =12;
		$edit->esicm->maxlength =10;

		$edit->rsicm = new inputField('Rsicm','rsicm');
		$edit->rsicm->rule='';
		$edit->rsicm->size =12;
		$edit->rsicm->maxlength =10;

		$edit->erazon = new inputField('Erazon','erazon');
		$edit->erazon->rule='';
		$edit->erazon->size =202;
		$edit->erazon->maxlength =200;

		$edit->rrazon = new inputField('Rrazon','rrazon');
		$edit->rrazon->rule='';
		$edit->rrazon->size =202;
		$edit->rrazon->maxlength =200;

		$edit->erif = new inputField('Erif','erif');
		$edit->erif->rule='';
		$edit->erif->size =52;
		$edit->erif->maxlength =50;

		$edit->rrif = new inputField('Rrif','rrif');
		$edit->rrif->rule='';
		$edit->rrif->size =52;
		$edit->rrif->maxlength =50;

		$edit->etipo = new inputField('Etipo','etipo');
		$edit->etipo->rule='';
		$edit->etipo->size =52;
		$edit->etipo->maxlength =50;

		$edit->rtipo = new inputField('Rtipo','rtipo');
		$edit->rtipo->rule='';
		$edit->rtipo->size =52;
		$edit->rtipo->maxlength =50;

		$edit->edirecc = new inputField('Edirecc','edirecc');
		$edit->edirecc->rule='';
		$edit->edirecc->size =202;
		$edit->edirecc->maxlength =200;

		$edit->rdirecc = new inputField('Rdirecc','rdirecc');
		$edit->rdirecc->rule='';
		$edit->rdirecc->size =202;
		$edit->rdirecc->maxlength =200;

		$edit->eciudad = new inputField('Eciudad','eciudad');
		$edit->eciudad->rule='';
		$edit->eciudad->size =52;
		$edit->eciudad->maxlength =50;

		$edit->rciudad = new inputField('Rciudad','rciudad');
		$edit->rciudad->rule='';
		$edit->rciudad->size =52;
		$edit->rciudad->maxlength =50;

		$edit->etlf = new inputField('Etlf','etlf');
		$edit->etlf->rule='';
		$edit->etlf->size =52;
		$edit->etlf->maxlength =50;

		$edit->rtlf = new inputField('Rtlf','rtlf');
		$edit->rtlf->rule='';
		$edit->rtlf->size =52;
		$edit->rtlf->maxlength =50;

		$edit->econt = new inputField('Econt','econt');
		$edit->econt->rule='';
		$edit->econt->size =52;
		$edit->econt->maxlength =50;

		$edit->rcont = new inputField('Rcont','rcont');
		$edit->rcont->rule='';
		$edit->rcont->size =52;
		$edit->rcont->maxlength =50;

		$edit->eemail = new inputField('Eemail','eemail');
		$edit->eemail->rule='';
		$edit->eemail->size =102;
		$edit->eemail->maxlength =100;

		$edit->remail = new inputField('Remail','remail');
		$edit->remail->rule='';
		$edit->remail->size =102;
		$edit->remail->maxlength =100;

		$edit->bultos = new inputField('Bultos','bultos');
		$edit->bultos->rule='integer';
		$edit->bultos->css_class='inputonlynum';
		$edit->bultos->size =13;
		$edit->bultos->maxlength =11;

		$edit->renglones = new inputField('Renglones','renglones');
		$edit->renglones->rule='integer';
		$edit->renglones->css_class='inputonlynum';
		$edit->renglones->size =13;
		$edit->renglones->maxlength =11;

		$edit->unidades = new inputField('Unidades','unidades');
		$edit->unidades->rule='integer';
		$edit->unidades->css_class='inputonlynum';
		$edit->unidades->size =13;
		$edit->unidades->maxlength =11;


		//******************************************************************
		// Detalle 
		$edit->numero = new inputField('Numero','numero_<#i#>');
		$edit->numero->rule='';
		$edit->numero->size =17;
		$edit->numero->maxlength =15;
		$edit->numero->rel_id ='guiasitem';

		$edit->descrip = new inputField('Descrip','descrip_<#i#>');
		$edit->descrip->rule='';
		$edit->descrip->size =202;
		$edit->descrip->maxlength =200;
		$edit->descrip->rel_id ='guiasitem';

		$edit->lote = new inputField('Lote','lote_<#i#>');
		$edit->lote->rule='';
		$edit->lote->size =52;
		$edit->lote->maxlength =50;
		$edit->lote->rel_id ='guiasitem';

		$edit->cantidad = new inputField('Cantidad','cantidad_<#i#>');
		$edit->cantidad->rule='integer';
		$edit->cantidad->css_class='inputonlynum';
		$edit->cantidad->size =13;
		$edit->cantidad->maxlength =11;
		$edit->cantidad->rel_id ='guiasitem';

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
		}else{
			$conten['form']  =& $edit;
			$this->load->view('view_guiasmov', $conten);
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

	function instalar(){
		if (!$this->db->table_exists('guiasmov')) {
			$mSQL="
			CREATE TABLE guiasmov (
			   id         INT(11) NOT NULL AUTO_INCREMENT,
			   numero     VARCHAR(15)  DEFAULT NULL,
			   estatus    VARCHAR(50)  DEFAULT NULL,
			   fecha      DATE         DEFAULT NULL,
			   vence      DATE         DEFAULT NULL,
			   ndoc       VARCHAR(50)  DEFAULT NULL,
			   esicm      VARCHAR(10)  DEFAULT NULL,
			   rsicm      VARCHAR(10)  DEFAULT NULL,
			   erazon     VARCHAR(200) DEFAULT NULL,
			   rrazon     VARCHAR(200) DEFAULT NULL,
			   erif       VARCHAR(50)  DEFAULT NULL,
			   rrif       VARCHAR(50)  DEFAULT NULL,
			   etipo      VARCHAR(50)  DEFAULT NULL,
			   rtipo      VARCHAR(50)  DEFAULT NULL,
			   edirecc    VARCHAR(200) DEFAULT NULL,
			   rdirecc    VARCHAR(200) DEFAULT NULL,
			   eciudad    VARCHAR(50)  DEFAULT NULL,
			   rciudad    VARCHAR(50)  DEFAULT NULL,
			   etlf       VARCHAR(50)  DEFAULT NULL,
			   rtlf       VARCHAR(50)  DEFAULT NULL,
			   econt      VARCHAR(50)  DEFAULT NULL,
			   rcont      VARCHAR(50)  DEFAULT NULL,
			   eemail     VARCHAR(100) DEFAULT NULL,
			   remail     VARCHAR(100) DEFAULT NULL,
			   bultos     INT(11)      DEFAULT NULL,
			   renglones  INT(11)      DEFAULT NULL,
			   unidades   INT(11)      DEFAULT NULL,
			  PRIMARY KEY (ID),
			  KEY numero (numero),
			  KEY esicm  (esicm),
			  KEY ndoc   (ndoc)
			) 
			ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('guiasmov');
		//if(!in_array('<#campo#>',$campos)){ }


		if (!$this->db->table_exists('guiasitem')) {
			$mSQL="CREATE TABLE guiasitem (
			   id       INT(11)      NOT NULL AUTO_INCREMENT,
			   numero   VARCHAR(15)  NOT NULL,
			   descrip  VARCHAR(200) NOT NULL,
			   lote     VARCHAR(50)  DEFAULT NULL,
			   cantidad INT(11)      DEFAULT NULL,
			  PRIMARY KEY (id),
			  KEY numero (numero)
			) 
			ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('guiasitem');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}


