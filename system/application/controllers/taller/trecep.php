<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Trecep extends Controller {
	var $mModulo = 'TRECEP';
	var $titp    = 'RECEPCION DE EQUIPOS';
	var $tits    = 'RECEPCION DE EQUIPOS';
	var $url     = 'taller/trecep/';
	var $_modifica = true;  //Modifica la Factura

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'TRECEP', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'163','titulo'=>'Recepcion','mensaje'=>'Recepcion','panel'=>'TALLER','ejecutar'=>'taller/trecep','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'boton1','img'=>'assets/default/images/print.png','alt'=> 'Imprimir transferencia', 'label'=>'Reimprimir'));

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'scliexp', 'title'=>'Ficha de Cliente' ),
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('TRECEP', 'JQ');
		$param['otros']       = $this->datasis->otros('TRECEP', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('trecep', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'trecep', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'trecep', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('trecep', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '500', '600' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '
		$("#boton1").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				imptrece(id);
			} else {
				$.prompt("<h1>Por favor Seleccione una tranferencia</h1>");
			}
		});';

		$bodyscript .= '
		function imptrece(id){
			$.prompt("<h1>Formato de Salida</h1>",{
				buttons: { PDF: 1, Texto: 2 },
				submit: function(e,v,m,f){
					if(v == 1){
						window.open(\''.site_url('formatos/ver/TRECEP').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
					} else {
						window.open(\''.site_url('formatos/descargartxt/TRECEP').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');

					}
				}
			});
		};';


		$bodyscript .= '
		$("#scliexp").dialog({
			autoOpen:false, modal:true, width:500, height:350, closeOnEscape: false,
			buttons: {
				"Guardar": function(){
					if($("#sclidialog")[0]!== undefined){
						var murl = $("#sclidialog").attr("action");
						$.ajax({
							type: "POST", dataType: "json", async: false,
							url: murl,
							data: $("#sclidialog").serialize(),
							success: function(r,s,x){
								if(r.status=="B"){
									$("#sclidialog").find(".alert").html(r.mensaje);
								}else{
									$("#scliexp").dialog( "close" );
									$("#cliente").val(r.data.cliente);
									$("#nombre").val(r.data.nombre);
									$("#nombre_val").text(r.data.nombre);
									return true;
								}
							}
						});
					}

				},
				"Cancelar": function(){
					$("#scliexp").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#scliexp").html("");
			}
		});';


		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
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
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('grupo');
		$grid->label('Grupo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('marca');
		$grid->label('Marca');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('modelo');
		$grid->label('Modelo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

/*
		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('falla');
		$grid->label('Falla');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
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
*/

		$grid->addField('status');
		$grid->label('Status');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('TRECEP','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('TRECEP','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('TRECEP','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('TRECEP','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: trecepadd, editfunc: trecepedit, delfunc: trecepdel, viewfunc: trecepshow");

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
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('trecep');

		$response   = $grid->getData('trecep', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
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
				$check = $this->datasis->dameval("SELECT count(*) FROM trecep WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('trecep', $data);
					echo "Registro Agregado";

					logusu('TRECEP',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM trecep WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM trecep WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE trecep SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("trecep", $data);
				logusu('TRECEP',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('trecep', $data);
				logusu('TRECEP',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM trecep WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM recep WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM trecep WHERE id=$id ");
				logusu('TRECEP',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$script.= '
		$("#cliente").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function(req, add){
				$.ajax({
					url:  "'.site_url('ajax/buscascli').'",
					type: "POST",
					dataType: "json",
					data: {"q":req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$("#nombre").val("");
								$("#nombre_val").text("");
	
								$("#rifci").val("");
								$("#rifci_val").text("");
	
								$("#direc").val("");
								$("#direc_val").text("");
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
				$("#cod_cli").attr("readonly", "readonly");
	
				$("#nombre").val(ui.item.nombre);
				$("#nombre_val").text(ui.item.nombre);
	
				$("#rifci").val(ui.item.rifci);
				$("#rifci_val").text(ui.item.rifci);
	
				$("#cliente").val(ui.item.cod_cli);
	
				$("#direc").val(ui.item.direc);
				$("#direc_val").text(ui.item.direc);
				setTimeout(function() {  $("#cod_cli").removeAttr("readonly"); }, 1500);
			}
		});
		';


		$modbusp=array(
			'tabla'   =>'scli',
			'columnas'=> array(
				'cliente' =>'C&oacute;digo Cliente',
				'nombre'  =>'Nombre',
				'dire11'  =>'Direcci&oacute;n',
				'rifci'   =>'Rif/CI'
			),
			'filtro'  =>array('nombre'=>'Nombre','cliente'=>'C&oacute;digo Cliente'),
			'retornar'=>array('cliente'=>'cliente'),
			'titulo'  =>'Buscar Cliente');

		$boton=$this->datasis->modbus($modbusp);

		$edit = new DataEdit('', 'trecep');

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

		//$edit->numero = new inputField('Numero','numero');
		//$edit->numero->rule='';
		//$edit->numero->size =10;
		//$edit->numero->maxlength =8;

		$edit->numero = new inputField('N&uacute;mero', 'numero');
		$edit->numero->size = 10;
		$edit->numero->rule= 'required';
		$edit->numero->mode= 'autohide';
		$edit->numero->maxlength=8;
		$edit->numero->when = array('show');


		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->mode='autohide';
		$edit->fecha->rule='chfecha';
		$edit->fecha->size=12;
		$edit->fecha->calendar=false;

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='';
		$edit->cliente->size =7;
		$edit->cliente->maxlength =5;
		$edit->cliente->append($boton);

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =52;
		$edit->nombre->maxlength =100;

		$edit->grupo = new dropdownField('Grupo', 'grupo');
		$edit->grupo->rule ='required';
		$edit->grupo->style='width:230px;';
		$edit->grupo->options("SELECT grupo, CONCAT(grupo,'-',nom_grup) nom_grup FROM grup ORDER BY nom_grup");

		$edit->marca = new dropdownField('Marca', 'marca');
		$edit->marca->rule = 'required';
		$edit->marca->style='width:230px;';
		$edit->marca->option('','Seleccionar');
		$edit->marca->options('SELECT marca AS codigo, marca FROM marc ORDER BY marca');

		$edit->modelo = new inputField('Modelo','modelo');
		$edit->modelo->rule='';
		$edit->modelo->size =32;
		$edit->modelo->maxlength =30;

		$edit->descrip = new textareaField('Descripcion','descrip');
		$edit->descrip->rule='';
		$edit->descrip->cols = 70;
		$edit->descrip->rows = 4;

		$edit->falla = new textareaField('Falla','falla');
		$edit->falla->rule='';
		$edit->falla->cols = 70;
		$edit->falla->rows = 4;

		$edit->observa = new textareaField('Observacion','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 70;
		$edit->observa->rows = 4;

		$edit->status = new dropdownField('Estatus', 'status');
		$edit->status->option('1','Recibido');
		$edit->status->option('2','Revisado');
		$edit->status->option('3','Reparado');
		$edit->status->option('4','');
		$edit->status->option('E','Entregado');
		$edit->status ->style='width:80px;';

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			//echo $edit->output;
			$this->_modifica = true;
			$conten['form']  =&  $edit;
			$conten['_modifica']  = $this->_modifica;
			$data['content']  =  $this->load->view('view_trecep', $conten, false);
		}
	}

	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		$numero  = $this->datasis->fprox_numero('ntrecep');
		$do->set('numero' , $numero );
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
		if (!$this->db->table_exists('trecep')) {
			$mSQL="
				CREATE TABLE `trecep` (
					`numero` VARCHAR(8) NOT NULL DEFAULT '',
					`fecha` DATE NULL DEFAULT NULL,
					`cliente` VARCHAR(5) NULL DEFAULT NULL,
					`nombre` VARCHAR(100) NULL DEFAULT NULL,
					`grupo` CHAR(4) NULL DEFAULT NULL,
					`marca` VARCHAR(30) NULL DEFAULT NULL,
					`modelo` VARCHAR(30) NULL DEFAULT NULL,
					`descrip` TEXT NULL,
					`falla` TEXT NULL,
					`observa` TEXT NULL,
					`status` CHAR(1) NULL DEFAULT NULL COMMENT 'Recibido, Diagnosticado, Entregado',
					`usuario` VARCHAR(50) NULL DEFAULT NULL,
					`estampa` DATE NULL DEFAULT NULL,
					`hora` VARCHAR(8) NULL DEFAULT NULL,
					`id` INT(11) NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (`id`),
					UNIQUE INDEX `numero` (`numero`)
				)
				COLLATE='latin1_swedish_ci'
				ENGINE=MyISAM;";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('trecep');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
