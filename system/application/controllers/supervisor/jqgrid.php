<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Jqgrid extends Controller {
	var $mModulo = 'JQGRID';
	var $titp    = 'Configuracion de Grids';
	var $tits    = 'Configuracion de Grids';
	var $url     = 'supervisor/jqgrid/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'JQGRID', $ventana=0, $this->titp  );
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'940','titulo'=>'Configuracion de Grids','mensaje'=>'Configuracion de Grids','panel'=>'CONFIGURACION','ejecutar'=>'supervisor/jqgrid','target'=>'popu','visible'=>'S','pertenece'=>'9','ancho'=>900,'alto'=>600));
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
		//$grid->wbotonadd(array("id"=>"funcion",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Ejemplo"));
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
		$param['listados']    = $this->datasis->listados('JQGRID', 'JQ');
		$param['otros']       = $this->datasis->otros('JQGRID', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('jqgrid', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'jqgrid', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'jqgrid', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('jqgrid', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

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

		$grid  = new $this->jqdatagrid;

		$grid->addField('tabla');
		$grid->label('Tabla');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('campo');
		$grid->label('Campo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('orden');
		$grid->label('Orden');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'width'         => 30,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('ignora');
		$grid->label('Ignora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('label');
		$grid->label('Label');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('search');
		$grid->label('Search');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('editable');
		$grid->label('Editable');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('hidden');
		$grid->label('Hidden');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('align');
		$grid->label('Align');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('frozen');
		$grid->label('Frozen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('edittype');
		$grid->label('Edittype');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('width');
		$grid->label('Width');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('editrules');
		$grid->label('Editrules');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('editoptions');
		$grid->label('Editoptions');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('formatter');
		$grid->label('Formatter');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('formatoptions');
		$grid->label('Formatoptions');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('JQGRID','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('JQGRID','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('JQGRID','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('JQGRID','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: jqgridadd, editfunc: jqgridedit, delfunc: jqgriddel, viewfunc: jqgridshow");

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
		$mWHERE = $grid->geneTopWhere('jqgrid');

		$response   = $grid->getData('jqgrid', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM jqgrid WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('jqgrid', $data);
					echo "Registro Agregado";

					logusu('JQGRID',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM jqgrid WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM jqgrid WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE jqgrid SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("jqgrid", $data);
				logusu('JQGRID',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('jqgrid', $data);
				logusu('JQGRID',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM jqgrid WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM jqgrid WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM jqgrid WHERE id=$id ");
				logusu('JQGRID',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'jqgrid');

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

		$edit->tabla = new inputField('Tabla','tabla');
		$edit->tabla->rule='';
		$edit->tabla->size =22;
		$edit->tabla->maxlength =20;

		$edit->campo = new inputField('Campo','campo');
		$edit->campo->rule='';
		$edit->campo->size =22;
		$edit->campo->maxlength =20;

		$edit->orden = new inputField('Orden','orden');
		$edit->orden->rule='integer';
		$edit->orden->css_class='inputonlynum';
		$edit->orden->size =13;
		$edit->orden->maxlength =11;

		$edit->ignora = new inputField('Ignora','ignora');
		$edit->ignora->rule='';
		$edit->ignora->size =3;
		$edit->ignora->maxlength =1;

		$edit->label = new inputField('Label','label');
		$edit->label->rule='';
		$edit->label->size =22;
		$edit->label->maxlength =20;

		$edit->search = new inputField('Search','search');
		$edit->search->rule='';
		$edit->search->size =22;
		$edit->search->maxlength =20;

		$edit->editable = new inputField('Editable','editable');
		$edit->editable->rule='';
		$edit->editable->size =22;
		$edit->editable->maxlength =20;

		$edit->hidden = new inputField('Hidden','hidden');
		$edit->hidden->rule='';
		$edit->hidden->size =22;
		$edit->hidden->maxlength =20;

		$edit->align = new inputField('Align','align');
		$edit->align->rule='';
		$edit->align->size =22;
		$edit->align->maxlength =20;

		$edit->frozen = new inputField('Frozen','frozen');
		$edit->frozen->rule='';
		$edit->frozen->size =22;
		$edit->frozen->maxlength =20;

		$edit->edittype = new inputField('Edittype','edittype');
		$edit->edittype->rule='';
		$edit->edittype->size =52;
		$edit->edittype->maxlength =50;

		$edit->width = new inputField('Width','width');
		$edit->width->rule='';
		$edit->width->size =22;
		$edit->width->maxlength =20;

		$edit->editrules = new inputField('Editrules','editrules');
		$edit->editrules->rule='';
		$edit->editrules->size =202;
		$edit->editrules->maxlength =200;

		$edit->editoptions = new inputField('Editoptions','editoptions');
		$edit->editoptions->rule='';
		$edit->editoptions->size =202;
		$edit->editoptions->maxlength =200;

		$edit->formatter = new inputField('Formatter','formatter');
		$edit->formatter->rule='';
		$edit->formatter->size =202;
		$edit->formatter->maxlength =200;

		$edit->formatoptions = new inputField('Formatoptions','formatoptions');
		$edit->formatoptions->rule='';
		$edit->formatoptions->size =202;
		$edit->formatoptions->maxlength =200;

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
			//$data['content']  =  $this->load->view('view_jqgrid', $conten, false);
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
		if (!$this->db->table_exists('jqgrid')) {
			$mSQL="CREATE TABLE `jqgrid` (
			  `tabla` varchar(20) DEFAULT NULL,
			  `campo` varchar(20) DEFAULT NULL,
			  `orden` int(11) DEFAULT NULL,
			  `ignora` char(1) DEFAULT 'N',
			  `label` varchar(20) DEFAULT NULL,
			  `search` varchar(20) DEFAULT NULL,
			  `editable` varchar(20) DEFAULT NULL,
			  `hidden` varchar(20) DEFAULT NULL,
			  `align` varchar(20) DEFAULT NULL,
			  `frozen` varchar(20) DEFAULT NULL,
			  `edittype` varchar(50) DEFAULT NULL,
			  `width` varchar(20) DEFAULT NULL,
			  `editrules` varchar(200) DEFAULT NULL,
			  `editoptions` varchar(200) DEFAULT NULL,
			  `formatter` varchar(200) DEFAULT NULL,
			  `formatoptions` varchar(200) DEFAULT NULL,
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `tablacampo` (`tabla`,`campo`)
			) ENGINE=MyISAM AUTO_INCREMENT=86 DEFAULT CHARSET=utf8 COMMENT='Definicion de jqgrid'";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('jqgrid');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
