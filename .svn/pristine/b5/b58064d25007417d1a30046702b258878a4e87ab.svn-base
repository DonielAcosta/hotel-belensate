<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Clubsanc extends Controller {
	var $mModulo = 'CLUBSANC';
	var $titp    = 'Modulo Sanciones';
	var $tits    = 'Modulo Sanciones';
	var $url     = 'ventas/clubsanc/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CLUBSANC', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->vencen();
		$this->datasis->creaintramenu(array('modulo'=>'18Z','titulo'=>'Club Sanciones','mensaje'=>'Club Sanciones','panel'=>'CLUB','ejecutar'=>'ventas/clubsanc','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>600,'alto'=>800));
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
		$grid->wbotonadd(array("id"=>"fanula", "img"=>"images/delete.png", "alt" => "Anula Sanci&oacute;n", "label"=>"Anula Sanci&oacute;n", 'tema'=>'anexos'));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('CLUBSANC', 'JQ');
		$param['otros']       = $this->datasis->otros('CLUBSANC', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('clubsanc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'clubsanc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'clubsanc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('clubsanc', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '420', '580' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '420', '580' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '
		$("#fanula").click( function(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var est = ret.estatus;
				
				if(est=="A"){
					alert("La sancion ya se encuentra anulada");
				}else if(est=="E"){
					alert("La sancion se encuentra vencida");
				}else{
					$.prompt(
						"<h1>Anulaci&oacute;n o Levantamiento de Sanci&oacute;n</h1><br/><div style=\'text-align: center\'>Por Favor Justifique la Anulacion de la Sanci&oacute;n:<br><textarea type=\'text\' cols=\'40\' rows=\'6\' id=\'mtexto\' name=\'mtexto\' value=\'\' maxlengh=\'255\' size=\'255\' autocomplete=\'off\'></textarea><br><br>Clave de Aprobacion:<input type=\'password\' id=\'mclave\' name=\'mclave\' value=\'\' maxlengh=\'15\' size=\'15\' autocomplete=\'off\'></div>",
						{
							buttons: { "Anular":true, "Cancelar": false }, focus: 1,
							submit: function(e,v,m,f){
								if(v){
									$.ajax({
										type: "POST",
										url: "'.site_url('ventas/clubsanc/anusanc').'",
										dataType: "json",
										data: { texto: f.mtexto, clave: f.mclave, id: id },
										success: 
										function(data){
											var msj = data.msj;
											alert(msj);
											$("#newapi'.$grid0.'").trigger("reloadGrid");
										}
									});
								}
							}
						}
					);
				}
			}else{
				$.prompt("<h1>Por favor Seleccione una Sanci&oacute;n</h1>");
			}
		});';
		

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Anula sancion
	//
	function anusanc(){
		$data 	= array();
		$id 	= $this->input->post('id');
		$texto	= $this->input->post('texto');
		$clave	= trim($this->input->post('clave'));
		$varlorc= trim($this->datasis->traevalor('CLUBCLAVESANC','Clave para anular sanciones'));

		if(empty($varlorc)){
			$data['msj'] = 'No existe clave definida para esta accion, por favor contacte a soporte';
		}elseif(empty($texto)){
			$data['msj'] = 'Debe escribir un motivo';
		}elseif(empty($clave)){
			$data['msj'] = 'Debe proporcionar una clave';
		}elseif($clave!=$varlorc){
			$data['msj'] = 'La clave proporcionada es incorrecta';
		}else{
			$this->db->set('estatus', 'A');
			$this->db->set('motivoanu', $texto);
			$this->db->where('id', $id);
			$this->db->update('clubsanc');

			$data['msj'] = 'Anulada con exito!!!';
		}

		echo json_encode($data);
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('estatus');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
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


		$grid->addField('accion');
		$grid->label('Accion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('cedula');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:9, maxlength: 9 }',
		));


		$grid->addField('apellidos');
		$grid->label('Apellidos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('nombres');
		$grid->label('NombreS');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('accioninv');
		$grid->label('Accioninv');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('incidente');
		$grid->label('Incidente');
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
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 110,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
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

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.id !== undefined){
					if(aData.estatus == "V"){
						$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#6385A7" });
					}
					if(aData.estatus == "A"){
						$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#B25353" });
					}
					if(aData.estatus == "E"){
						$(this).jqGrid( "setCell", rid, "estatus","", {color:"#FFFFFF", background:"#A3A33F" });
					}
				}
			}
		');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(true);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: clubsancadd, editfunc: clubsancedit, delfunc: clubsancdel, viewfunc: clubsancshow");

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
		$mWHERE = $grid->geneTopWhere('clubsanc');

		$response   = $grid->getData('clubsanc', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM clubsanc WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('clubsanc', $data);
					echo "Registro Agregado";

					logusu('CLUBSANC',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM clubsanc WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM clubsanc WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE clubsanc SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("clubsanc", $data);
				logusu('CLUBSANC',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('clubsanc', $data);
				logusu('CLUBSANC',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM clubsanc WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM clubsanc WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM clubsanc WHERE id=$id ");
				logusu('CLUBSANC',"Registro ????? ELIMINADO");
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
			$("#incidente").datepicker({dateFormat:"dd/mm/yy"});
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'clubsanc');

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

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->rule = 'trim';
		$edit->tipo->option('ACCIONISTA','ACCIONISTA');
		$edit->tipo->option('INVITADO','INVITADO');
		$edit->tipo->option('EXTERNO','EXTERNO');
		$edit->tipo->option('EVENTUAL','EVENTUAL');
		$edit->tipo->style = 'width:110px;';
		$edit->tipo->onchange = 'tipochange()';

		$edit->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->rule = 'required';
		$edit->fecha->calendar = false;
		$edit->fecha->size = 10;

		$edit->accion = new inputField('Accion','accion');
		$edit->accion->rule='';
		$edit->accion->size =22;
		$edit->accion->maxlength =20;

		$edit->cedula = new inputField('Cedula','cedula');
		$edit->cedula->rule='required';
		$edit->cedula->size =11;
		$edit->cedula->maxlength =9;

		$edit->apellidos = new inputField('Apellidos','apellidos');
		$edit->apellidos->rule='required';
		$edit->apellidos->size =32;
		$edit->apellidos->maxlength =30;

		$edit->nombres = new inputField('Nombres','nombres');
		$edit->nombres->rule='required';
		$edit->nombres->size =32;
		$edit->nombres->maxlength =30;

		$edit->accioninv = new inputField('Accioninv','accioninv');
		$edit->accioninv->rule='';
		$edit->accioninv->size =22;
		$edit->accioninv->maxlength =20;

		$edit->incidente = new dateonlyField('Incidente','incidente');
		$edit->incidente->rule='chfecha|required';
		$edit->incidente->calendar=false;
		$edit->incidente->size =10;
		$edit->incidente->maxlength =8;

		$edit->descrip = new textareaField('Descrip','descrip');
		$edit->descrip->rule='required';
		$edit->descrip->cols = 70;
		$edit->descrip->rows = 4;

		$edit->vence = new dateonlyField('Vence','vence');
		$edit->vence->rule='chfecha|required';
		$edit->vence->calendar=false;
		$edit->vence->size =10;
		$edit->vence->maxlength =8;

		$edit->realizada = new inputField('Realizada por','realizada');
		$edit->realizada->rule='required';
		$edit->realizada->size =22;
		$edit->realizada->maxlength =20;

		$edit->aprobada = new inputField('Aprobada por','aprobada');
		$edit->aprobada->rule='required';
		$edit->aprobada->size =22;
		$edit->aprobada->maxlength =20;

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
			$conten['form']  =&  $edit;
			$data['content']  =  $this->load->view('view_clubsanc', $conten, false);
		}
	}

	function _pre_insert($do){
		$tipo 	= $do->get('tipo');
		$accion = $do->get('accion');
		$accinv	= $do->get('accioninv');
		$fecha	= $do->get('fecha');
		$incid	= $do->get('incidente');
		$vence	= $do->get('vence');

		if($tipo=='ACCIONISTA' && empty($accion)){
			$do->error_message_ar['pre_ins']=' Debe introducir un numero de accion';
			return false;
		}

		if($tipo=='INVITADO' && empty($accinv)){
			$do->error_message_ar['pre_ins']=' Debe introducir el numero de accion que invito al invitado';
			return false;
		}

		if($incid>$fecha){
			$do->error_message_ar['pre_ins']=' La fecha del incidente no puede ser mayor a la fecha actual';
			return false;
		}

		if($vence<=$fecha){
			$do->error_message_ar['pre_ins']=' La fecha de vencimiento no puede ser menor o igual a la fecha actual';
			return false;
		}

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
		$id 	= $do->get('id');
		$usucod	= $this->session->userdata('usuario');

		$this->db->set('usuario', $usucod);
		$this->db->where('id', $id);
		$this->db->update('clubsanc');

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
	// Verifica y cambia acciones expiradas
	//
	function vencen(){
		$hoy = date('Y-m-d');
		$this->db->set('estatus', 'E');
		$this->db->where('vence <=', $hoy);
		$this->db->update('clubsanc');
	}

	function instalar(){
		if (!$this->db->table_exists('clubsanc')) {
			$mSQL="CREATE TABLE `clubsanc` (
				`tipo` CHAR(10) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`fecha` DATE NOT NULL DEFAULT '0000-00-00',
				`accion` CHAR(20) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`cedula` CHAR(9) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`apellidos` CHAR(30) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`nombres` CHAR(30) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`accioninv` CHAR(20) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`incidente` DATE NOT NULL DEFAULT '0000-00-00',
				`descrip` TEXT NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`vence` DATE NOT NULL DEFAULT '0000-00-00',
				`realizada` CHAR(30) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`aprobada` CHAR(30) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`estatus` CHAR(1) NOT NULL DEFAULT 'V' COMMENT '(V)Vigente, (A)Anulada, (E)Expirada' COLLATE 'latin1_swedish_ci',
				`motivoanu` CHAR(255) NOT NULL DEFAULT '' COMMENT 'Motivo de anulacion en caso de ser anulada' COLLATE 'latin1_swedish_ci',
				`usuario` CHAR(20) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp(),
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `accion` (`accion`) USING BTREE,
				INDEX `cedula` (`cedula`) USING BTREE
			)
			COMMENT='Sanciones Club'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('clubsanc');
		//if(!in_array('<#campo#>',$campos)){ }

		//Crea clave para anular sancion
		$this->datasis->traevalor('CLUBCLAVESANC','Clave para anular sanciones');
	}
}

?>