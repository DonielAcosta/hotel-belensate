<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Uniformes extends Controller {
	var $mModulo = 'UNIFORMES';
	var $titp    = 'Uniformes';
	var $tits    = 'Uniformes';
	var $url     = 'inventario/uniformes/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'UNIFORMES', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'39J','titulo'=>'Uniformes','mensaje'=>'Uniformes','panel'=>'PRODUCCION','ejecutar'=>'inventario/uniformes','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>600,'alto'=>800));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array("id"=>"funiformess",   "img"=>"images/engrana.png",  "alt" => "Uniformes",        "label"=>"Uniformes", 'tema'=>'proteo'));


		//Botones Panel Izq
		// $grid->wbotonadd(array("id"=>"imprime",  "img"=>"assets/default/images/print.png","alt" => 'Reimprimir', "label"=>"Reimprimir Documento"));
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
		$param['listados']     = $this->datasis->listados('UNIFORMES', 'JQ');
		$param['otros']        = $this->datasis->otros('UNIFORMES', 'JQ');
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
		function uniformesadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function uniformesedit(){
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
		function uniformesshow(){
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
		function uniformesdel() {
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/UNIFORMES').'/\'+json.pk.id+\'/id\'').';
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
		$("#funiformess").click(function(){
			$.post("'.site_url('inventario/uniformes/uniformessform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog({height: 450, width: 510, title: "funiformess"});
				$("#fshow").dialog( "open" );
			});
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
	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		// $grid->addField('id');
		// $grid->label('Id');
		// $grid->params(array(
		// 	'align'         => "'center'",
		// 	'frozen'        => 'true',
		// 	'width'         => 40,
		// 	'editable'      => 'false',
		// 	'search'        => 'false'
		// ));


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


		$grid->addField('estampa');
		$grid->label('Estampa');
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
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('totalger');
		$grid->label('Gerente');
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


		$grid->addField('adm');
		$grid->label('Administrador');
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


		$grid->addField('operador');
		$grid->label('Operador');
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


		$grid->addField('operador1');
		$grid->label('Operador1');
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


		$grid->addField('ayudante');
		$grid->label('Ayudante');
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
		$grid->setAdd(    $this->datasis->sidapuede('UNIFORMES','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('UNIFORMES','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('UNIFORMES','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('UNIFORMES','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: uniformesadd, editfunc: uniformesedit, delfunc: uniformesdel, viewfunc: uniformesshow");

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
		$mWHERE = $grid->geneTopWhere('uniformes');

		$response   = $grid->getData('uniformes', array(array()), array(), false, $mWHERE, 'id','desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM uniformes WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('uniformes', $data);
					echo "Registro Agregado";

					logusu('UNIFORMES',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM uniformes WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM uniformes WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE uniformes SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("uniformes", $data);
				logusu('UNIFORMES',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('uniformes', $data);
				logusu('UNIFORMES',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM uniformes WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM uniformes WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM uniformes WHERE id=$id ");
				logusu('UNIFORMES',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Uniformes detalle
	//
	function uniformessform(){
		$grid  = new $this->jqdatagrid;
		$editar = 'true';

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'false',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		
		$grid->addField('description');
		$grid->label('Description');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('490');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('inventario/uniformes/ffuniformessget'));
		$grid->setUrlput(site_url('inventario/uniformes/ffuniformessset'));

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
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';


		$msalida .= '</script>';
		$msalida .= '<div class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function ffuniformessget(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('uniformess');
		$response   = $grid->getData('uniformess', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}
	//******************************************************************
	// Guarda los cambios
	//
	function ffuniformessset(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'uniformess';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		print_r($data);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM uniformess WHERE description=".$this->db->escape($data['description'])));
				if($check == 0){
					$this->db->insert('uniformess', $data);
					echo 'Registro Agregado equipos';
					logusu('uniformess','Registro '.$data['description'].' INCLUIDO');
				}else{
					echo "Ya existe es equipos";
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id<=0){
				return false;
			}
			$nuevo  = $data[$mcodp];
			//unset($data[$mcodp]);
			$this->db->where('id', $id);
			$this->db->update('uniformess', $data);

			logusu('uniformess','uniformess '.$nuevo.' MODIFICADO');
			echo $nuevo." Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			//$this->db->where('id', $id);
			$this->db->delete('uniformess', array('id'=>$id));

			logusu('uniformess',"uniformess ELIMINADO");
			echo 'Registro Eliminado';
		}
	}
		
	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		// $grid->addField('id');
		// $grid->label('Id');
		// $grid->params(array(
		// 	'align'         => "'center'",
		// 	'frozen'        => 'true',
		// 	'width'         => 40,
		// 	'editable'      => 'false',
		// 	'search'        => 'false'
		// ));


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


		$grid->addField('cantidad');
		$grid->label('Cantidad');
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


		$grid->addField('descripcion');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));
		


		$grid->addField('descripuni');
		$grid->label('Uniforme');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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
			$id = $this->datasis->dameval("SELECT MAX(id) FROM uniformes");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM uniformes WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM ituniformes WHERE numero='$numero' ";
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
	//***********************************

	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('uniformes');

		$do->rel_one_to_many('ituniformes','ituniformes','numero');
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

		$edit->estampa = new autoUpdateField('estampa' ,date('Y-m-d'));

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));


		//******************************************************************
		// Detalle 
		// $edit->numero = new inputField('Numero','numero_<#i#>');
		// $edit->numero->rule='';
		// $edit->numero->size =10;
		// $edit->numero->maxlength =8;
		// $edit->numero->rel_id ='ituniformes';

		$edit->descripuni = new dropdownField('Descripuni','descripuni_<#i#>');
		$edit->descripuni->rule='';
		$edit->descripuni->size =40;
		$edit->descripuni->rel_id ='ituniformes';
		$edit->descripuni->db_name='descripuni';
		$edit->descripuni->style='width:140px;white-space:nowrap;font-size:7pt;';
		$edit->descripuni->option('','Seleccionar');
		$edit->descripuni->options('SELECT TRIM(description) AS des, description FROM uniformess ORDER BY description');
		$edit->descripuni->onchange = 'importetotaluniformes(<#i#>)';

		$edit->descripcion = new dropdownField('Descripcion','descripcion_<#i#>');
		$edit->descripcion->rule='';
		$edit->descripcion->size = 40;
		$edit->descripcion->rel_id ='ituniformes';
		$edit->descripcion->db_name='descripcion';
		$edit->descripcion->style='width:140px;white-space:nowrap;font-size:7pt;';
		$edit->descripcion->option('','Seleccionar');
		$edit->descripcion->options('SELECT TRIM(descrip) AS des, descrip FROM carg WHERE ec ="S" ORDER BY descrip');
		$edit->descripcion->onchange = 'importetotaluniformes(<#i#>)';

		$edit->cantidad = new inputField('Cantidad','cantidad_<#i#>');
		$edit->cantidad->db_name='cantidad';
		$edit->cantidad->rule='numeric';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->size =10;
		$edit->cantidad->rel_id ='ituniformes';
		$edit->cantidad->insertValue= '0';
		$edit->cantidad->onkeyup = 'importetotaluniformes(<#i#>)';


		$edit->precio = new inputField('Precio','precio_<#i#>');
		$edit->precio->db_name='precio';
		$edit->precio->rule='numeric';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =10;
		$edit->precio->rel_id ='ituniformes';
		$edit->precio->insertValue= '0';
		$edit->precio->onkeyup = 'importetotaluniformes(<#i#>)';

		// $edit->total = new inputField('Total_','total_<#i#>');
		// $edit->total->db_name='total';
		// $edit->total->rule='numeric';
		// $edit->total->css_class='inputnum';
		// $edit->total->size =10;
		// $edit->total->rel_id ='ituniformes';
		// $edit->total->insertValue= '0';
		// $edit->total->onkeyup = 'importetotaluniformes(<#i#>)';

		$edit->costoanual = new inputField('Costo anual','costoanual_<#i#>');
		$edit->costoanual->db_name='costoanual';
		$edit->costoanual->rule='numeric';
		$edit->costoanual->css_class='inputnum';
		$edit->costoanual->size =10;
		$edit->costoanual->rel_id ='ituniformes';
		$edit->costoanual->insertValue= '0';
		$edit->costoanual->readonly    =true;
		$edit->costoanual->onkeyup = 'importetotaluniformes(<#i#>)';


		$edit->totalger = new hiddenField('Gerente ', 'totalger');
		$edit->totalger->css_class   ='inputnum';
		$edit->totalger->readonly    =true;
		$edit->totalger->size        = 10;
		$edit->totalger->insertValue = '0';
		$edit->totalger->style      = 'width:97%;font-size:7pt;text-align:left;';

		$edit->operador = new hiddenField('Operador ', 'operador');
		$edit->operador->css_class   ='inputnum';
		$edit->operador->readonly    =true;
		$edit->operador->size        = 10;
		$edit->operador->insertValue = '0';


		$edit->operador1 = new hiddenField('Operador ', 'operador1');
		$edit->operador1->css_class   ='inputnum';
		$edit->operador1->readonly    =true;
		$edit->operador1->size        = 10;
		$edit->operador1->insertValue = '0';

		$edit->ayudante = new hiddenField('ayudante ', 'ayudante');
		$edit->ayudante->css_class   ='inputnum';
		$edit->ayudante->readonly    =true;
		$edit->ayudante->size        = 10;
		$edit->ayudante->insertValue = '0';

		$edit->adm = new hiddenField('ADM ', 'adm');
		$edit->adm->css_class   ='inputnum';
		$edit->adm->readonly    =true;
		$edit->adm->size        = 10;
		$edit->adm->insertValue = '0';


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
			$this->load->view('view_uniformes', $conten);
		}
	}

	function _pre_insert($do){
		$numero  = $this->datasis->fprox_numero('numero');
		$fecha = date('Y-m-d');
		// print_r($do);
		
		// Asignar numero y fecha al objeto de datos
		$do->set('numero', $numero);

		$totalGerente = 0;
		$totalAdmin = 0;
		$totalOperador = 0;
		$totalOperadorII = 0;
		$totalAyudante = 0;

		// Obtener la cantidad de registros relacionados en mano de obra
		$cana = $do->count_rel('ituniformes');

		for ($i = 0; $i < $cana; $i++) {
			$cantidad    = $do->get_rel('ituniformes', 'cantidad', $i);
			$precio      = floatval($do->get_rel('ituniformes', 'precio', $i));
			$trabajador = strtoupper($do->get_rel('ituniformes', 'descripcion', $i));
			$costofinal = $cantidad * $precio;
	
			if ($trabajador === '004' || $trabajador === 'ADMISTRADORA' || $trabajador === 'ADMISTRADOR') { // ADMISTRADORA
				$totalAdmin += $costofinal;
			} else if ($trabajador === '10' || $trabajador === 'AYUDANTE') { // AYUDANTE
				$totalAyudante += $costofinal;
			} else if ($trabajador === '001' || $trabajador === 'GERENTE GENERAL') { // GERENTE GENERAL
				$totalGerente += $costofinal;
			} else if ($trabajador === '08' || $trabajador === 'OPERADOR') { // OPERADOR
				$totalOperador += $costofinal;
			} else if ($trabajador === '09' || $trabajador === 'OPERADOR II') { // OPERADOR II
				$totalOperadorII += $costofinal;
			}
		}
	
		// Asignar los totales a los campos correspondientes en el objeto de datos
		$do->set('totalger', $totalGerente);
		$do->set('adm', $totalAdmin);
		$do->set('operador', $totalOperador);
		$do->set('operador1', $totalOperadorII);
		$do->set('ayudante', $totalAyudante);
		// $do->set('estampa', $fecha);
		return true;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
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
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	function instalar(){
		if (!$this->db->table_exists('uniformes')) {
			$mSQL="CREATE TABLE `uniformes` (
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `numero` varchar(8) NOT NULL DEFAULT '0',
			 ` estampa` date DEFAULT NULL,
			 `totalger` decimal(19,2) DEFAULT NULL,
			 `adm` decimal(19,2) DEFAULT NULL,
			 `operador` decimal(19,2) DEFAULT NULL,
			 `operador1` decimal(19,2) DEFAULT NULL,
			 `ayudante` decimal(19,2) DEFAULT NULL,
			  `usuario` varchar(20) NOT NULL DEFAULT '0',
			  PRIMARY KEY (`id`)
			) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci COMMENT='Estructura de costo'";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('uniformes');
		//if(!in_array('<#campo#>',$campos)){ }
		if (!$this->db->table_exists('ituniformes')) {
			$mSQL="CREATE TABLE `ituniformes` (
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `numero` varchar(8) DEFAULT NULL,
			  `cantidad` decimal(19,2) DEFAULT NULL,
			  `precio` decimal(19,2) DEFAULT NULL,
			  `costoanual` decimal(19,2) DEFAULT NULL,
			  `descripcion` varchar(50) DEFAULT NULL,
			  `descripuni` varchar(50) DEFAULT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('ituniformes');
		//if(!in_array('<#campo#>',$campos)){ }

		if (!$this->db->table_exists('uniformess')) {
			$mSQL="CREATE TABLE `uniformess` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`description` VARCHAR(100) NULL DEFAULT NULL,
				PRIMARY KEY (`id`) USING BTREE
			)
			COMMENT='Descripcion de uniformes'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			AUTO_INCREMENT=1
			";

			$this->db->query($mSQL);

			$mSQL = "SELECT COUNT(*) FROM uniformess";
			$exist= floatval($this->datasis->dameval($mSQL));
			if($exist==0){
				$this->db->query("INSERT INTO `uniformess` (`id`, `description`) VALUES (1,'Gorro')");
				$this->db->query("INSERT INTO `uniformess` (`id`, `description`) VALUES (2,'Casco')");
				$this->db->query("INSERT INTO `uniformess` (`id`, `description`) VALUES (3,'Guantes')");
				$this->db->query("INSERT INTO `uniformess` (`id`, `description`) VALUES (4,'Delantal')");
				$this->db->query("INSERT INTO `uniformess` (`id`, `description`) VALUES (5,'Bata')");
				$this->db->query("INSERT INTO `uniformess` (`id`, `description`) VALUES (6,'Camisa')");
				$this->db->query("INSERT INTO `uniformess` (`id`, `description`) VALUES (7,'Pantalon')");
				$this->db->query("INSERT INTO `uniformess` (`id`, `description`) VALUES (8,'Chaqueta')");
				$this->db->query("INSERT INTO `uniformess` (`id`, `description`) VALUES (9,'Bota')");
			}
		}
	}

	
}

?>