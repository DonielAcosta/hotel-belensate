<?php
error_reporting(0);

class Rudt extends Controller {
	var $mModulo = 'RUDT';
	var $titp    = 'Revision';
	var $tits    = 'Revision';
	var $url     = 'ventas/rudt/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'RUDT', $ventana=0, $this->titp  );
	}

	function index(){
		/*if ( !$this->datasis->iscampo('rudt','id') ) {
			$this->db->query('ALTER TABLE rudt DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE rudt ADD UNIQUE INDEX numero (numero)');
			$this->db->query('ALTER TABLE rudt ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};*/
		$this->datasis->creaintramenu(array('modulo'=>'166','titulo'=>'Revision','mensaje'=>'Revision','panel'=>'TALLER','ejecutar'=>'ventas/rudt','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"crevision",   "img"=>"images/engrana.png",  "alt" => "Crear Revision", "label"=>"Crear revision"));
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
		$param['listados']     = $this->datasis->listados('RUDT', 'JQ');
		$param['otros']        = $this->datasis->otros('RUDT', 'JQ');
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
		$("#crevision").click(function(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
			
				$.post("'.site_url('ventas/rudt/gripitrudt/').'/"+id,
				function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( { title:"Parametros de Revision", width: 512, height: 480, modal: true } );
					$("#fshow").dialog( "open" );
				});	
				
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		$bodyscript .= '
		function rudtadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function rudtedit(){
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
		function rudtshow(){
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
		function rudtdel() {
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
									/*'.$this->datasis->jwinopen(site_url('formatos/ver/reudt').'/\'+json.pk.id+\'/id\'').';*/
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

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('ID');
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


		$grid->addField('cichofer');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('flota');
		$grid->label('Flota');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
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
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('observ');
		$grid->label('Observ');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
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
		$grid->setAdd(    $this->datasis->sidapuede('RUDT','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('RUDT','false%'));
		$grid->setDelete( $this->datasis->sidapuede('RUDT','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('RUDT','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: rudtadd, editfunc: rudtedit, delfunc: rudtdel, viewfunc: rudtshow");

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
		$mWHERE = $grid->geneTopWhere('rudt');

		$response   = $grid->getData('rudt', array(array()), array(), false, $mWHERE, 'id','desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM rudt WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('rudt', $data);
					echo "Registro Agregado";

					logusu('RUDT',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM rudt WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM rudt WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE rudt SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("rudt", $data);
				logusu('RUDT',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('rudt', $data);
				logusu('RUDT',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM rudt WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM rudt WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM rudt WHERE id=$id ");
				logusu('RUDT',"Registro ????? ELIMINADO");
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

		$grid->addField('id');
		$grid->label('ID');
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


		$grid->addField('descrip');
		$grid->label('Parametro UDT');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('condi');
		$grid->label('Condicion');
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
			'width'         => 140,
			'edittype'      => "'text'",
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
			$id = $this->datasis->dameval("SELECT MAX(id) FROM rudt");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM rudt WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM itrudt as a JOIN pudt as b ON a.idpudt=b.id  WHERE a.numero='$numero' ";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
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

		$do = new DataObject('rudt');

		//$do->rel_one_to_many('itrudt','itrudt','numero');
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

		$edit->cichofer = new inputField('Cedula','cichofer');
		$edit->cichofer->rule='';
		$edit->cichofer->size =17;
		$edit->cichofer->maxlength =15;

		$edit->flota = new inputField('Flota','flota');
		$edit->flota->rule='';
		$edit->flota->size =7;
		$edit->flota->maxlength =5;

		$edit->fecha1 = new dateonlyField('Fecha','fecha');
		$edit->fecha1->rule='chfecha';
		$edit->fecha1->calendar='true';
		$edit->fecha1->size =10;
		$edit->fecha1->maxlength =8;

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->observ = new textareaField('Observacion','observ');
		$edit->observ->rule='';
		$edit->observ->cols = 70;
		$edit->observ->rows = 4;

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));


		//******************************************************************
		// Detalle
	

		/*$edit->idudt = new inputField('Parametro Revision','idpudt_<#i#>');
		$edit->idudt->rule='integer';
		$edit->idudt->css_class='inputonlynum';
		$edit->idudt->size =13;
		$edit->idudt->maxlength =11;
		$edit->idudt->rel_id ='itrudt';

		$edit->condi = new inputField('Condicion','condi_<#i#>');
		$edit->condi->rule='';
		$edit->condi->size =3;
		$edit->condi->maxlength =1;
		$edit->condi->rel_id ='itrudt';

		$edit->fecha2 = new dateonlyField('Fecha','fecha_<#i#>');
		$edit->fecha2->rule='chfecha';
		$edit->fecha2->calendar='true';
		$edit->fecha2->size =10;
		$edit->fecha2->maxlength =8;
		$edit->fecha2->rel_id ='itrudt';*/

		//******************************************************************

		///$edit->buttons('add_rel');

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
			//$conten['form']  =& $edit;
			//$this->load->view('view_rudt', $conten);
		}
	}

	function gripitrudt($id){
		
		$num=$this->datasis->dameval('SELECT numero FROM rudt WHERE id='.$this->db->escape($id));
		$html='<head><link rel="stylesheet" href="../../assets/css/w3.css?2"><script src="../../assets/js/sweetalert.min.js"> </script></head><div class="w3-center">';
		$bd=$this->db->query("SELECT DISTINCT nom, id FROM gudt");
		
	
		foreach ($bd->result_array() as $dt){
			$html.='
			<table class="w3-table-all w3-hoverable w3-centered w3-tiny">
			<caption class="w3-barras w3-text-white">'.$dt['nom'].'</caption>';

			$bd2=$this->db->query("SELECT descrip, id FROM pudt WHERE idgudt='".$dt['id']."' order by id");
			foreach ($bd2->result_array() as $dt2) {
				
				$html.='<tr>
						<td>'.$dt2['descrip'].'</td>
						<td><select class="w3-select" name="condi">
						<option value="" disabled selected>Seleccione</option>
						<option value="B">Bueno</option>
						<option value="R">Regular</option>
						<option value="M">Malo</option>
						</select</td>
						<td><input class="w3-check" type="checkbox" name="check"></td>
						<input type="hidden" value="'.$dt2['id'].'" name="idpudt">
						</tr>';
			}
			

			$html.='</table>';
		}
		$html.='<br>
		
		<input type="hidden" id="num" value="'.$num.'">
		<input type="submit" name="Submit" value="Guardar" onclick="guardar_rev()" class="w3-button w3-round w3-tiny w3-green w3-hover-white w3-border w3-hover-border-green"/></div>
		<script type="text/javascript">

		function guardar_rev() {
			var condi=[];
			var idpudt=[];
			var check=[];
			var num=document.getElementById(\'num\').value;

			var rows = document.getElementsByName("check").length;

			for(let i=0;i<rows;i++){
				check[i] = document.getElementsByName("check")[i].checked;
				if (check[i]) {
					
					condi[i] = document.getElementsByName("condi")[i].value;  
					idpudt[i] = document.getElementsByName("idpudt")[i].value;
					
					if (condi[i]==\'\') {
						swal(\';(\',\'Por favor seleccione Bueno, Regular, Malo\',\'error\');
						return false;
					}
					  
				} else {
					swal(\';(\',\'Por favor debe Clickear toda las opciones\',\'error\');
					return false;
				}
		};
	
			var datos= {
				"condi" : condi,
				"idpudt" : idpudt,
				"num" : num,
				"rows" : rows
			};

			$.ajax({
				data:  datos, //datos que se envian a traves de ajax
				url:   \'guardar_rev\', //archivo que recibe la peticion
				type:  \'post\', //método de envio
				beforeSend: function () {
				  //cargando
				},
				success:  function (data) { //una vez que el archivo recibe el request lo procesa y lo devuelve
					//console.log(data);
					if (data==1) { swal(\':)\',\'Sus datos fueron ingresados satisfactoriamente\',\'success\'); 
					} else { swal(\';(\',\'Error de red intente nuevamente\',\'error\');
					}
				}
			});
		} 
	

		</script>
		';
		echo $html;

		}

	function guardar_rev() {
		$this->load->model('m_trancerca');
		$condi=$this->input->post('condi');
		$ipudt=$this->input->post('idpudt');
		$row=$this->input->post('rows');
		$num=$this->input->post('num');


		for ($i=0; $i <= $row; $i++) {

			if ($ipudt[$i]>0) {

				$datos=array(
					'condi' => $condi[$i],
					'id' => $ipudt[$i],
					'num' => $num
				);

				$resp=$this->m_trancerca->regrev2($datos);
			}
			
		
			
		}

		if ($resp>0) {
			echo '1';
		} 

	}

	function getdataitrudt(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('pudt');

		//$response   = $grid->getData('gudt', array(array()), array(), false, $mWHERE );
		$response   = $grid->getData('pudt', array(array("table" => "gudt", "join" => "pudt.idgudt=gudt.id", "fields" => array("nom"))), array(), false, $mWHERE, 'descrip' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setdataitrudt(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = $this->datasis->dameval("SELECT count(*) FROM gudt WHERE id=".$this->db->escape($id));
				if ( $check == 0 ){
					$this->db->insert('gudt', $data);
					echo "Registro Agregado";

					logusu('GUDT',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {

			$posibles=array('idgudt','descrip');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}
			$this->db->where('id', $id);
			$this->db->update('pudt', $data);
			logusu('pudt',"parametro id:${id} MODIFICADO");
			echo "Parametro Modificado";

		} elseif($oper == 'del') {
			//$meco = $this->datasis->dameval("SELECT $mcodp FROM gudt WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM gudt WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM gudt WHERE id=$id ");
				logusu('GUDT',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}


	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		$num=$this->datasis->fprox_numero('nrudt');
		$do->set('numero',$num);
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
		if (!$this->db->table_exists('rudt')) {
			$mSQL="CREATE TABLE `rudt` (
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `numero` varchar(8) NOT NULL,
			  `cichofer` varchar(15) NOT NULL COMMENT 'cedula chofer',
			  `flota` varchar(5) DEFAULT NULL COMMENT 'vehiculo',
			  `fecha` date DEFAULT NULL,
			  `hora` varchar(8) DEFAULT NULL,
			  `usuario` varchar(15) DEFAULT NULL,
			  `observ` text DEFAULT NULL,
			  `estampa` date DEFAULT NULL,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `num` (`numero`) USING BTREE
			) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('itrudt')) {
			$mSQL="CREATE TABLE `itrudt` (
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `numero` varchar(8) NOT NULL,
			  `idudt` int(11) NOT NULL,
			  `condi` char(1) DEFAULT NULL,
			  `fecha` datetime DEFAULT NULL,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `numero` (`numero`)
			) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('rudt');
		//if(!in_array('<#campo#>',$campos)){ }
	}


}