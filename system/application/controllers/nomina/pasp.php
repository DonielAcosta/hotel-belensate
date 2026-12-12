<?php

class Pasp extends Controller {
	var $mModulo = 'PASP';
	var $titp    = 'Repositorio Curricula';    // aqui va el nombre del modulo no el codigo
	var $tits    = '';
	var $url     = 'nomina/pasp/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PASP', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'738','titulo'=>'Repositorio Curricula','mensaje'=>'Repositorio Curricula','panel'=>'REGISTROS','ejecutar'=>'nomina/pasp','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>900,'alto'=>600));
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

		//Botones Panel Izq
		
		$WestPanel = '<link rel="stylesheet" href="'.base_url().'assets/css/w3.css">
		<div id="LeftPane" class="ui-layout-west ui-widget ui-widget-content">
		<div class="otros">
		<table id="west-grid" align="center">
			<tr>
				<td><div class="tema1"><table id="listados"></table></div></td>
			</tr>
			<tr>
				<td><div class="tema1"><table id="otros"></table></div></td>
			</tr>
		</table> 

		<table id="west-grid" align="center" class="w3-table">
			<tr>
			<td><a id="ceasp" class="w3-button w3-dark-grey w3-round w3-border w3-border-dark-grey w3-tiny" style="width:100%;margin-top:1px;">Agg Exp Laboral<img class="w3-image w3-right" src="'.base_url().'images/registrar.png" alt="Agg Exp Laboral" style="width: 18px;"/></a></td>
			</tr>
			<tr>
			<td><a id="cedasp" class="w3-button w3-dark-grey w3-round w3-border w3-border-dark-grey w3-tiny" style="width:100%;margin-top:1px;">Agg Perfil Laboral<img class="w3-image w3-right" src="'.base_url().'images/registrar.png" alt="Agg Perfil Laboral" style="width: 18px;"/></a></td>
			</tr>
			<tr>
			<td><a id="fichapasp" class="w3-button w3-dark-grey w3-round w3-border w3-border-dark-grey w3-tiny" style="width:100%;margin-top:1px;">Imprimir Curriculum<img class="w3-image w3-right" src="'.base_url().'images/impresora.png" alt="Imprimir Curriculum" style="width: 18px;"/></a></td>
			</tr>
			<tr>
			<td><a id="elimeasp" class="w3-button w3-dark-grey w3-round w3-border w3-border-dark-grey w3-tiny" style="width:100%;margin-top:1px;">Eliminar Exp<img class="w3-image w3-right" src="'.base_url().'images/delete.png" alt="Eliminar Exp" style="width: 18px;"/></a></td>
			</tr>
		</table><br>

		<div id="soportes"></div>
	
		</div>
		</div> <!-- #LeftPane -->
		';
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
		$param['listados']     = $this->datasis->listados('PASP', 'JQ');
		$param['otros']        = $this->datasis->otros('PASP', 'JQ');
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
		$("body").click(function(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			$.ajax({url:\'fasp/\'+id,success:function(data){$(\'#soportes\').html(data);}});
		});';

		$bodyscript .= '
		$("#ceasp").click(function(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			console.log(id);
			if(id){
				$.post("'.site_url($this->url.'dataedit2/create').'",
				function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( { title:"Exp laboral", width: 520, height: 320, modal: true } );
					$("#fedita").dialog( "open" );
					document.getElementById(\'id_p\').value=id;
				});	
				
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		$bodyscript .= '
		$("#cedasp").click(function(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			//console.log(id);
			if(id){
				$.post("'.site_url($this->url.'dataedit3/create').'",
				function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( { title:"Formacion", width: 520, height: 320, modal: true } );
					$("#fedita").dialog( "open" );
					document.getElementById(\'id_p\').value=id;
				});	
				
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		
		$bodyscript .= '
		$("#fichapasp").click(function(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			//console.log(id);
			if(id){
			
				window.open(\''.site_url('formatos/ver/PASP').'/\'+id, \'_blank\', \'width=800,height=700,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
				
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';


		$bodyscript .= '
		$("#elimeasp").click(function(){
			var id = $("#newapi'.$grid1.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret = $("#newapi'.$grid1.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit2/do_delete').'/"+id, function(data){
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
		});';

	

		$bodyscript .= '
		function paspadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( { title:"Exp laboral", width: 520, height: 460, modal: true } );
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function paspedit(){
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
		function paspshow(){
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
		function paspdel() {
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
			autoOpen: false, height: 460, width: 520, modal: true,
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
									/*'.$this->datasis->jwinopen(site_url('formatos/ver/PASP').'/\'+json.pk.id+\'/id\'').';*/
									return true;
								} else {
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					});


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

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		/*$grid->addField('id');
		$grid->label('id');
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
		));*/


		$grid->addField('ci');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('nomape_p');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->addField('telf_p');
		$grid->label('Telefono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->addField('dirr_p');
		$grid->label('Direccion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));

		$grid->addField('mail_p');
		$grid->label('Correo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->addField('nac_p');
		$grid->label('Fecha Nacimiento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('descrip');
		$grid->label('Educacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->addField('profesion');
		$grid->label('Profesion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('comp');
		$grid->label('Competencias');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->addField('fech_ed');
		$grid->label('Fecha Estudios');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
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
		$grid->setAdd(    $this->datasis->sidapuede('PASP','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PASP','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PASP','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PASP','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: paspadd, editfunc: paspedit, delfunc: paspdel, viewfunc: paspshow");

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
		$mWHERE = $grid->geneTopWhere('pasp');
		$response   = $grid->getData('pasp', array(array("table" => "educa", "join" => "educa.id=pasp.id_edu", "fields" => array("descrip")), array("table" => "prof", "join" => "prof.id=pasp.id_prof", "fields" => array("profesion"))), array(), false, $mWHERE, 'id' );
		//$response   = $grid->getData('pasp', array(array()), array(), false, $mWHERE, 'id','desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM pasp WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('pasp', $data);
					echo "Registro Agregado";

					logusu('PASP',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM pasp WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM pasp WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE pasp SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("pasp", $data);
				logusu('PASP',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('pasp', $data);
				logusu('PASP',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM pasp WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM pasp WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM pasp WHERE id=$id ");
				logusu('PASP',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		/*$grid->addField('id');
		$grid->label('id');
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


		$grid->addField('id_p');
		$grid->label('id_p');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));*/


		$grid->addField('emp_e');
		$grid->label('Empresa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('carg_e');
		$grid->label('Cargo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('tar_e');
		$grid->label('Tarea Realizada');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('dsd_e');
		$grid->label('Desde');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('hst_e');
		$grid->label('Hasta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->setUrlput(site_url($this->url.'setdatait/'));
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
			$id = $this->datasis->dameval("SELECT MAX(id) FROM pasp");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT id FROM pasp WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM easp WHERE id_p='$numero' ";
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
			$("#fech_ed").datepicker({dateFormat:"dd/mm/yy"});
			$("#nac_p").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('pasp','edasp');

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

		$edit->ci_p = new inputField('Cedula','ci');
		$edit->ci_p->rule='';
		$edit->ci_p->size =12;
		$edit->ci_p->maxlength =10;

		$edit->nomape_p = new inputField('Nombre Completo','nomape_p');
		$edit->nomape_p->rule='';
		$edit->nomape_p->size =50;
		$edit->nomape_p->maxlength =100;

		$edit->telf_p = new inputField('Telefono','telf_p');
		$edit->telf_p->rule='';
		$edit->telf_p->size =50;
		$edit->telf_p->maxlength =100;

		$edit->dirr_p = new textareaField('Direccion','dirr_p');
		$edit->dirr_p->rule='';
		$edit->dirr_p->cols = 70;
		$edit->dirr_p->rows = 4;

		$edit->mail_p = new inputField('Correo','mail_p');
		$edit->mail_p->rule='';
		$edit->mail_p->size =50;
		$edit->mail_p->maxlength =100;

		$edit->nac_p = new dateonlyField('Fecha Nacimiento','nac_p');
		$edit->nac_p->rule='chfecha';
		$edit->nac_p->calendar=false;
		$edit->nac_p->size =10;
		$edit->nac_p->maxlength =8;

		$edit->educacion = new dropdownField('Educacion','id_edu');
		$edit->educacion->option(0 , 'Seleccione', 'disabled');
		$edit->educacion->options('SELECT id, descrip FROM educa');
		$edit->educacion->style ='width:100px';
		$edit->educacion->id='id_edu';

		$edit->prof = new dropdownField('Profesion','id_prof');
		$edit->prof->option(0 , 'Seleccione', 'disabled');
		$edit->prof->options('SELECT id, profesion FROM prof');
		$edit->prof->style ='width:100px';
		$edit->prof->id='id_prof';


		$edit->comp = new textareaField('Competencias','comp');
		$edit->comp->rule='';
		$edit->comp->cols = 70;
		$edit->comp->rows = 4;
		$edit->comp->id='comp';

		$edit->fech_ed = new dateonlyField('Fecha Estudios','fech_ed');
		$edit->fech_ed->rule='chfecha';
		$edit->fech_ed->size =10;
		$edit->fech_ed->maxlength =8;
		$edit->fech_ed->calendar=false;
		$edit->fech_ed->id='fech_ed';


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
			/*$conten['form']  =& $edit;
			$this->load->view('view_pasp', $conten);*/
		}
	}

	function dataedit2(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#dsd_e").datepicker({dateFormat:"dd/mm/yy"});
			$("#hst_e").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('easp');

		//$do->rel_one_to_many('easp','easp','numero');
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

		
		// Detalle 
		/*$edit->id = new inputField('id','id');
		$edit->id->rule='integer';
		$edit->id->css_class='inputonlynum';
		$edit->id->size =13;
		$edit->id->maxlength =11;*/
		

		$edit->id_p = new hiddenField('','id_p');
		$edit->id_p->size =12;
		$edit->id_p->maxlength =10;
		$edit->id_p->id='id_p';

		$edit->emp_e = new inputField('Empresa','emp_e');
		$edit->emp_e->size =50;
		$edit->emp_e->maxlength =100;

		$edit->carg_e = new inputField('Corgo Ocupado','carg_e');
		$edit->carg_e->size =52;
		$edit->carg_e->maxlength =50;

		$edit->tar_e = new textareaField('Terea Realizadas','tar_e');
		$edit->tar_e->cols = 70;
		$edit->tar_e->rows = 4;

		$edit->dsd_e = new dateonlyField('Desde','dsd_e');
		$edit->dsd_e->rule='chfecha';
		$edit->dsd_e->size =10;
		$edit->dsd_e->maxlength =8;
		$edit->dsd_e->calendar=false;

		$edit->hst_e = new dateonlyField('Hasta','hst_e');
		$edit->hst_e->rule='chfecha';
		$edit->hst_e->size =10;
		$edit->hst_e->maxlength =8;
		$edit->hst_e->calendar=false;

		//******************************************************************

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
            echo $edit->output;
			/*$conten['form']  =& $edit;
			$this->load->view('view_pasp', $conten);*/
		}
	}

	function dataedit3(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fech_ed").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('edasp');

		//$do->rel_one_to_many('easp','easp','numero');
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

		$bd=$this->db->query("SELECT MAX(id) id FROM pasp")->row();
		$idmax=$bd->id; $idnew=$idmax+1;
		
		$edit->id_p = new hiddenField('','id_p');
		$edit->id_p->size =12;
		$edit->id_p->maxlength =10;
		$edit->id_p->id='id_p';
		$edit->id_p->value=$idnew;

		$edit->educacion = new dropdownField('Educacion','id_edu');
		$edit->educacion->option(0 , 'Seleccione', 'disabled');
		$edit->educacion->options('SELECT id, descrip FROM educa');
		$edit->educacion->style ='width:100px';

		$edit->prof = new dropdownField('Profesion','id_prof');
		$edit->prof->option(0 , 'Seleccione', 'disabled');
		$edit->prof->options('SELECT id, profesion FROM prof');
		$edit->prof->style ='width:100px';

		$edit->comp = new textareaField('Competencias','comp');
		$edit->comp->rule='';
		$edit->comp->cols = 70;
		$edit->comp->rows = 4;

		$edit->fech_ed = new dateonlyField('Fecha Estudios','fech_ed');
		$edit->fech_ed->rule='chfecha';
		$edit->fech_ed->size =10;
		$edit->fech_ed->maxlength =8;
		$edit->fech_ed->calendar=false;

		//******************************************************************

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
            echo $edit->output;
			/*$conten['form']  =& $edit;
			$this->load->view('view_pasp', $conten);*/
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

	function fasp($a){
		$url=$this->datasis->traevalor('CurriURL','Para exportar los archivos del sevidor');
		$bd=$this->db->query("SELECT file FROM fasp WHERE id_p='$a'")->result();
		$sop='
		<table class="w3-table w3-centered w3-tiny">
		<tr class="w3-dark-grey">
		<th>Soportes</th>
		</tr>
		';
		foreach ($bd as $dt){
			$sop.='
			<tr><td><a href="'.$url.$dt->file.'" target="_blank">'.$dt->file.'</a></td></tr>
			';
		} $sop.='</table>';

		echo $sop;
	}


	function instalar(){


		if (!$this->db->table_exists('pasp')) {
			$mSQL="CREATE TABLE pasp
			(
				id INTEGER NOT NULL AUTO_INCREMENT,
				ci VARCHAR(10) NOT NULL,
				nomape_p VARCHAR(100) NOT NULL,
				telf_p VARCHAR(13) NOT NULL,
				dirr_p TEXT NOT NULL,
				mail_p VARCHAR(100) NULL,
				nac_p DATE NOT NULL,
				id_edu INTEGER NOT NULL,
				id_prof INTEGER NOT NULL,
				comp TEXT NOT NULL,
				fech_ed DATE NOT NULL,
				PRIMARY KEY (id),
				UNIQUE UQ_pasp_ci(ci)
			) 
			;
			";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('easp')) {
			$mSQL="CREATE TABLE easp
			(
				id INTEGER NOT NULL AUTO_INCREMENT,
				id_p INTEGER NOT NULL,
				emp_e VARCHAR(100) NOT NULL,
				carg_e VARCHAR(50) NOT NULL,
				tar_e TEXT NOT NULL,
				dsd_e DATE NOT NULL,
				hst_e DATE NOT NULL,
				PRIMARY KEY (id)
			) 
			;";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('edasp')) {
			$mSQL="CREATE TABLE edasp
			(
				id INTEGER NOT NULL AUTO_INCREMENT,
				id_p INTEGER NOT NULL,
				id_edu INTEGER NOT NULL,
				id_prof INTEGER NOT NULL,
				comp TEXT NOT NULL,
				fech_ed DATE NOT NULL,
				PRIMARY KEY (id)
			) 
			;";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('fasp')) {
			$mSQL="CREATE TABLE `fasp` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`id_p` INT(11) NOT NULL DEFAULT '0',
				`file` VARCHAR(150) NOT NULL DEFAULT '0' COLLATE 'utf8mb4_general_ci',
				PRIMARY KEY (`id`)
			)
			COLLATE='utf8mb4_general_ci'
			ENGINE=MyISAM;
			";
			$this->db->query($mSQL);
		}

		//$campos=$this->db->list_fields('easp');
		//if(!in_array('<#campo#>',$campos)){ }
	}

	
}


