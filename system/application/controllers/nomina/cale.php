<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Cale extends Controller {
	var $mModulo = 'CALE';
	var $titp    = 'Calendario de feriados';
	var $tits    = 'Calendario de feriados';
	var $url     = 'nomina/cale/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre('CALE', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'711','titulo'=>'Dias Feriados','mensaje'=>'Dias Feriados','panel'=>'REGISTROS','ejecutar'=>'nomina/cale','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array('id'=>'bgen',   'img'=>'images/engrana.png',  'alt' => 'Generar Feriados', 'label' => 'Generar Feriados'));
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
		$param['listados']    = $this->datasis->listados('CALE', 'JQ');
		$param['otros']       = $this->datasis->otros('CALE', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('cale', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'cale', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'cale', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('cale', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$opt=array();
		for($i=date('Y')+3; $i>=date('Y')-6;$i--) $opt[$i]=$i;

		$addform  = '<form id=\'formsclicont\'>';
		$addform .= str_replace("\n",'',addslashes(form_dropdown('_ganio', $opt,array(date('Y')),'id="_ganio"')));
		$addform .= '</form>';
		$stdform  = 'manio:$(\'#_ganio\').val()';

		$bodyscript .= '
		$("#bgen").click(function(){
			var temp = {
				state0:{
					html: "<h1>Generaci&oacute;n de fechas feriadas o no laborables</h1> '.$addform.'",
					buttons: { Cancelar: false, Generar: true},
					focus: 1,
					submit: function(e,v,m,f){
						if (v){
							var murl = "'.site_url($this->url.'generar').'/"+$(\'#_ganio\').val();
							$.post(murl,{'.$stdform.'}  ,function (data){
								var jso = JSON.parse(data);
								$("#resuldata").html("Fechas generadas: "+jso.cana);
								$.prompt.goToState("state1");
								jQuery("'.$ngrid.'").trigger("reloadGrid");
							});
							e.preventDefault();
						}
					}
				},
				state1: {
					html: "<h1>Generaci&oacute;n Concluida</h1><p id=\'resuldata\'></p>",
					focus: 2
				}
			};
			$.prompt(temp);
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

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


		$grid->addField('feria');
		$grid->label('D.Feriado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('motivo');
		$grid->label('Motivo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('fijo');
		$grid->label('Fijo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('origen');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('CALE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('CALE','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('CALE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('CALE','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: caleadd, editfunc: caleedit, delfunc: caledel, viewfunc: caleshow');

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
		$grid     = $this->jqdatagrid;
		$mWHERE   = $grid->geneTopWhere('cale');
		$response = $grid->getData('cale', array(array()), array(), false, $mWHERE );
		$rs       = $grid->jsonresult( $response);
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
				$check = $this->datasis->dameval("SELECT count(*) FROM cale WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('cale', $data);
					echo "Registro Agregado";

					logusu('CALE',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM cale WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM cale WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE cale SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("cale", $data);
				logusu('CALE',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('cale', $data);
				logusu('CALE',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM cale WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM cale WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM cale WHERE id=$id ");
				logusu('CALE',"Registro ????? ELIMINADO");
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
			$("#feria").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'cale');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );

		$edit->feria = new dateonlyField('Dia no laborable','feria');
		$edit->feria->rule='required|chfecha';
		$edit->feria->calendar=false;
		$edit->feria->size =10;
		$edit->feria->maxlength =8;

		$edit->motivo = new inputField('Motivo','motivo');
		$edit->motivo->rule='';
		$edit->motivo->size =40;
		$edit->motivo->maxlength =100;

		$edit->fijo = new dropdownField('Fijo','fijo');
		$edit->fijo->options(['S'=> 'Si','N'=>'No']);
		$edit->fijo->style = 'width:70px;';


		$edit->origen   = new autoUpdateField('origen','M', 'M');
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
			//$data['content']  =  $this->load->view('view_cale', $conten, false);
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
		$feria   = $do->get('feria');
		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits ${primary} ${feria}");
	}

	function _post_update($do){
		$feria   = $do->get('feria');
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits ${primary} ${feria}");
	}

	function _post_delete($do){
		$feria   = $do->get('feria');
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits ${primary} ${feria}");
	}

	function _generar($anio){
		$this->load->library('holidays');
		$holidays = new Holidays($anio);
		$holidays->setObservances(false);

		$cana=0;
		$data=array();
		foreach($holidays as $name => $date){

			$data['feria']  =$date;
			$data['motivo'] =$name;
			$data['fijo']   ='S';
			$data['origen'] ='A';
			$sql = str_replace('INSERT INTO ','INSERT IGNORE INTO ',$this->db->insert_string('cale', $data));
			$ban = $this->db->simple_query($sql);
			$cana++;
		}
		return $cana;
	}

	function generar($anio){
		$anio = intval($anio);
		$rt   = array('status'=>'A','cana'=>0);
		if($anio>1900 && $anio<9999){
			$rt['cana'] += $this->_generar($anio);
		}
		echo json_encode($rt);

	}

	function instalar(){
		$this->datasis->creaintramenu(array('modulo'=>'711','titulo'=>'Calendario','mensaje'=>'Calendario','panel'=>'REGISTROS','ejecutar'=>'nomina/cale','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>800,'alto'=>600));
		if(!$this->db->table_exists('cale')){
			$mSQL="CREATE TABLE `cale` (
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `feria` date DEFAULT NULL,
			  `motivo` varchar(100) NOT NULL DEFAULT '0',
			  `fijo` char(1) NOT NULL DEFAULT '0',
			  `origen` char(1) NOT NULL DEFAULT '0' COMMENT 'Automativo, Manual',
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `feria` (`feria`)
			) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='Calendario de feriados'";
			$this->db->query($mSQL);

			for($y=date('Y');$y<=date('Y')+5;$y++){
				$this->_generar($y);
			}
		}
		//$campos=$this->db->list_fields('cale');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}
