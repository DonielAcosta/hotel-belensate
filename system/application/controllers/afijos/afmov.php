<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Afmov extends Controller {
	var $mModulo = 'AFMOV';
	var $titp    = 'Movimientos de Activos';
	var $tits    = 'Movimientos de Activos';
	var $url     = 'afijos/afmov/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'AFMOV', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'621','titulo'=>'Movimiento de Activos','mensaje'=>'Movimiento de Activos','panel'=>'Activos Fijos','ejecutar'=>'afijos/afmov','target'=>'popu','visible'=>'S','pertenece'=>'620','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('AFMOV', 'JQ');
		$param['otros']       = $this->datasis->otros('AFMOV', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('afmov', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'afmov', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'afmov', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('afmov', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '500', '600' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '500', '500' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '500', '600' );

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";
		$link  = site_url($this->url.'buscactivo');

		$grid  = new $this->jqdatagrid;

		$grid->addField('fasig');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

	
		$grid->addField('ubicao');
		$grid->label('CO');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('desubicao');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('ubica');
		$grid->label('CD');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('desdestino');
		$grid->label('Destino');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('motivo');
		$grid->label('Motivo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));

		$grid->addField('responsable');
		$grid->label('Responsable');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('status');
		$grid->label('CS');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('destatus');
		$grid->label('Status');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('condicion');
		$grid->label('CC');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('descondicion');
		$grid->label('Condicion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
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

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('AFMOV','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('AFMOV','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('AFMOV','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('AFMOV','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: afmovadd, editfunc: afmovedit, delfunc: afmovdel, viewfunc: afmovshow");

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
		$mWHERE = $grid->geneTopWhere('view_afmov');

		$response   = $grid->getData('view_afmov', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM afmov WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('afmov', $data);
					echo "Registro Agregado";

					logusu('AFMOV',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM afmov WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM afmov WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE afmov SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("afmov", $data);
				logusu('AFMOV',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('afmov', $data);
				logusu('AFMOV',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM afmov WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM afmov WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM afmov WHERE id=$id ");
				logusu('AFMOV',"Registro ????? ELIMINADO");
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
			$("#codigo").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function(req, add){
					$.ajax({
					    url:  "'.site_url($this->url.'buscactivo').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#descrip").val("");
									$("#descrip_val").text("");

									$("#codigo").val("");
									$("#codigo_val").text("");

								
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
					$("#codigo").attr("readonly", "readonly");

					$("#descrip").val(ui.item.descrip);
					$("#descrip_val").text(ui.item.descrip);

					$("#codigo").val(ui.item.codigo);
					$("#codigo_val").text(ui.item.codigo);

				
					setTimeout(function() {  $("#codigo").removeAttr("readonly"); }, 1500);
				}
			});
		});';
	
	
		$edit = new DataEdit('', 'afmov');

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

		//$edit->codigo = new dropdownField('Codigo','codigo');
		//$edit->codigo->option('','Activos');
		//$edit->codigo->options('SELECT codigo, descrip FROM afdeta ORDER BY descrip asc');

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =22;
		$edit->codigo->maxlength =20;


		//$edit->fasig = new dateonlyField('Fecha','fasig');
		//$edit->fasig->rule='chfecha';
		//$edit->fasig->calendar=false;
		//$edit->fasig->size =10;
		//$edit->fasig->maxlength =8;

		$edit->fasig = new DateonlyField('Fecha', 'fasig');
		$edit->fasig->insertValue = date('Y-m-d');
		$edit->fasig->size = 12;
		$edit->fasig->rule ='required|chfecha';
		$edit->fasig->calendar=false;

		$edit->ubicao = new dropdownField('Origen','ubicao');
		$edit->ubicao->style='width:150px;white-space:nowrap;';
		$edit->ubicao->option('','');
		$edit->ubicao->options('SELECT id, ubicacion FROM afubica ORDER BY ubicacion');

		$edit->ubica = new dropdownField('Destino','ubica');
		$edit->ubica->style='width:150px;white-space:nowrap;';
		$edit->ubica->option('','');
		$edit->ubica->options('SELECT id, ubicacion FROM afubica ORDER BY ubicacion');

			
		$edit->motivo = new textareaField('Motivo','motivo');
		$edit->motivo->rule='';
		$edit->motivo->cols = 52;
		$edit->motivo->rows = 1;

		$edit->responsable = new inputField('Responsable','responsable');
		$edit->responsable->rule='';
		$edit->responsable->size =52;
		$edit->responsable->maxlength =50;

		$edit->status = new  dropdownField('Status','status');
		$edit->status->option('S','Stock');
		$edit->status->option('O','Ocupado');
		$edit->status->option('P','Mant.Preventivo');
		$edit->status->option('C','Mant.Correctivo');
		$edit->status->option('I','Inactivo');
		$edit->status->option('D','Desincorporar');
		$edit->status->style='width:100px;';
		$edit->status->rule='required';

		$edit->condicion = new  dropdownField('Condicion','condicion');
		$edit->condicion->option('E','Excelente');
		$edit->condicion->option('B','Bueno');
		$edit->condicion->option('A','Aceptable');
		$edit->condicion->option('D','Deteriorado');
		$edit->condicion->option('R','Roto');
		$edit->condicion->style='width:100px;';
		$edit->condicion->rule='required';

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
			//$conten['form']  =&  $edit;
			//$data['content']  =  $this->load->view('view_afmov', $conten, false);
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

	function en_utf8($str){
		return (preg_match('//u', $str))? $str : utf8_encode($str);
		//if($this->config->item('charset')=='UTF-8' && $this->db->char_set=='latin1'){
		//	return utf8_encode($str);
		//}else{
		//	return $str;
		//}
	}


	// busca activos
	function buscactivo(){
	$mid  = $this->input->post('q');
	if($mid == false) $mid  = $this->input->post('term');

	$qdb  = $this->db->escape('%'.$mid.'%');
	$qmid = $this->db->escape($mid.'%');

		$data = '[{ }]';
	
		$mSQL = " SELECT a.codigo, CONCAT(a.codigo,' ',a.descrip) AS label
			FROM afdeta AS a
		WHERE a.descrip LIKE ${qdb}";

		$query = $this->db->query($mSQL);
		$retArray = array();
		$retorno = array();
		if ($query->num_rows() > 0){
			foreach( $query->result_array() as  $row ) {
				$retArray['value']   = $row['codigo'];
				
				$retArray['label']   = $this->en_utf8($row['label']);

				array_push($retorno, $retArray);
			}
			$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}
	function instalar(){
		if (!$this->db->table_exists('afmov')) {
			$mSQL="CREATE TABLE `afmov` (
			  `codigo`      VARCHAR(20)    DEFAULT NULL COMMENT 'Codigo',
			  `fasig`       DATE           DEFAULT NULL COMMENT 'Fecha de Asignacion',
			  `ubica`       VARCHAR(30)    DEFAULT NULL COMMENT 'Ubicacion Destino',
			  `ubicao`      VARCHAR(30)    DEFAULT NULL COMMENT 'Ubicacion Original'
			  `motivo`      text           DEFAULT NULL COMMENT 'Motivo',
			  `responsable` VARCHAR(50)    DEFAULT NULL COMMENT 'Persona Responsable',
			  `status`      char(1)        DEFAULT NULL COMMENT 'Status  Stock, Ocupado, Mant.Preventivo, Mant.Correctivo, Inactivo, Desincorporar',
			  `condicion`   char(1)        DEFAULT NULL COMMENT 'Condicion Excelente, Bueno, Aceptable, Deteriorado, Roto',
			  `id`          int(11)        NOT NULL     AUTO_INCREMENT,
			  PRIMARY KEY (`id`) 
			  ) ENGINE=MyISAM";

			$this->db->query($mSQL);
			}

if (!$this->db->table_exists('view_fmov')){
	$mSQL="ALTER 
	ALGORITHM=UNDEFINED 
	DEFINER=`datasis`@`%` 
	SQL SECURITY INVOKER 
	VIEW `view_afmov` AS 
	SELECT
		`a`.`codigo` AS `codigo`,
		`a`.`fasig` AS `fasig`,
		`a`.`ubica` AS `ubica`,
		`a`.`ubicao` AS `ubicao`,
		`a`.`motivo` AS `motivo`,
		`a`.`responsable` AS `responsable`,
		`a`.`status` AS `status`,
		`a`.`condicion` AS `condicion`,
		`a`.`id` AS `id`,
		`b`.`descrip` AS `descrip`,
		`c`.`ubicacion` AS `desubicao`,
		`f`.`ubicacion` AS `desdestino`,
		`d`.`status` AS `destatus`,
		`e`.`condicion` AS `descondicion`
	FROM
		(
			(
				(
					(
						(
							`afmov` `a`
							LEFT JOIN `afdeta` `b` ON (`a`.`codigo` = `b`.`codigo`)
						)
						LEFT JOIN `afubica` `c` ON (`a`.`ubicao` = `c`.`id`)
					)
					LEFT JOIN `afubica` `f` ON (`a`.`ubica` = `f`.`id`)
				)
				LEFT JOIN `afstat` `d` ON (`d`.`codigo` = `a`.`status`)
			)
			LEFT JOIN `afcond` `e` ON (
				`e`.`codigo` = `a`.`condicion`
			)
		)" ;
	
	$this->db->query($mSQL);
			}
   			
		//$campos=$this->db->list_fields('afmov');
		//if(!in_array('<#campo#>',$campos)){ }

	}
}



?>
