<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Cdest extends Controller {
	var $mModulo = 'CDEST';
	var $titp    = 'Destinatarios';
	var $tits    = 'Destinatarios';
	var $url     = 'encomiendas/cdest/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CDEST', $ventana=0, $this->titp  );
    }

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'158','titulo'=>'Destinatarios','mensaje'=>'Destinatarios','panel'=>'DESPACHO','ejecutar'=>'encomiendas/cdest','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"ciudad", "img"=>"images/engrana.png",  "alt" => "Ciudades", "label"=>"Ciudades"));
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
		$param['listados']    = $this->datasis->listados('CDEST', 'JQ');
		$param['otros']       = $this->datasis->otros('CDEST', 'JQ');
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
		
		$bodyscript .= $this->jqdatagrid->bsshow('cdest', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'cdest', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'cdest', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('cdest', $ngrid, $this->url );
		
		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);
		
		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '500' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		
		$bodyscript .= '});';

		$bodyscript .= '
		$("#ciudad").click(function(){
			var url = "'.site_url('ventas/ciud').'";
			window.open(url, "ciuda",\'width=700,height=500,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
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
		
		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		
		
		$grid->addField('codigo');
		$grid->label('Codigo');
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
			'editoptions'   => '{ size:65, maxlength: 65 }',
		));
		
		
		$grid->addField('contacto');
		$grid->label('Contacto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));
		
		
		$grid->addField('telefono');
		$grid->label('Telefono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));
		
		
		$grid->addField('ciudad');
		$grid->label('Ciudad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));
		
		$grid->addField('rif');
		$grid->label('Rif');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 130,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:13, maxlength: 13 }',
		));
		
		
		$grid->addField('direccion');
		$grid->label('Direccion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));
		
		
		$grid->addField('estado');
		$grid->label('Estado');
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

		$grid->addField('ruta');
		$grid->label('Ruta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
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
		$grid->setAdd(    $this->datasis->sidapuede('CDEST','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('CDEST','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('CDEST','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('CDEST','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		
		$grid->setBarOptions("addfunc: cdestadd, editfunc: cdestedit, delfunc: cdestdel, viewfunc: cdestshow");
		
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
		$mWHERE = $grid->geneTopWhere('cdest');
		
		$response   = $grid->getData('cdest', array(array()), array(), false, $mWHERE );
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
			$check = $this->datasis->dameval("SELECT count(*) FROM cdest WHERE $mcodp=".$this->db->escape($data[$mcodp]));
			if ( $check == 0 ){
				$this->db->insert('cdest', $data);
				echo "Registro Agregado";
		
				logusu('CDEST',"Registro ????? INCLUIDO");
			} else
				echo "Ya existe un registro con ese $mcodp";
			} else
			echo "Fallo Agregado!!!";
		
		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM cdest WHERE id=$id");
			if ( $nuevo <> $anterior ){
			//si no son iguales borra el que existe y cambia
			$this->db->query("DELETE FROM cdest WHERE $mcodp=?", array($mcodp));
			$this->db->query("UPDATE cdest SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
			$this->db->where("id", $id);
			$this->db->update("cdest", $data);
			logusu('CDEST',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
			echo "Grupo Cambiado/Fusionado en clientes";
			} else {
			unset($data[$mcodp]);
			$this->db->where("id", $id);
			$this->db->update('cdest', $data);
			logusu('CDEST',"Grupo de Cliente  ".$nuevo." MODIFICADO");
			echo "$mcodp Modificado";
			}
		
		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM cdest WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM cdest WHERE id='$id' ");
			if ($check > 0){
			echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
			$this->db->query("DELETE FROM cdest WHERE id=$id ");
			logusu('CDEST',"Registro ????? ELIMINADO");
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
		

		$edit = new DataEdit('', 'cdest');
		$ultimoid=0;
		$codigonuevo=0;

		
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
		
		
		$ultimoid=$this->datasis->dameval('select MAX(id) from cdest');
		$codigonuevo="T"."0".$ultimoid++;
		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule = 'trim|strtoupper|alpha_dash_slash|callback_chexiste';
		$edit->codigo->mode = 'autohide';
		$edit->codigo->size = 8;
		$edit->codigo->maxlength = 5;
		$edit->codigo->insertValue=$codigonuevo;
		$edit->codigo->readonly  = true;

		$edit->rif = new inputField('R.I.F.','rif');
		$edit->rif->rule='required';
		$edit->rif->size =15;
		$edit->rif->maxlength =13;
		
		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='required';
		$edit->nombre->size =50;
		$edit->nombre->maxlength =65;
		
		$edit->contacto = new inputField('Contacto','contacto');
		$edit->contacto->rule='required';
		$edit->contacto->size =50;
		$edit->contacto->maxlength =40;
		
		$edit->telefono = new inputField('Telefono','telefono');
		$edit->telefono->rule='required';
		$edit->telefono->size =50;
		$edit->telefono->maxlength =50;
		

		$edit->ciudad = new dropdownField('Ciudad','ciudad');
		$edit->ciudad->rule = 'required|trim';
		$edit->ciudad->option('','Seleccionar');
		$edit->ciudad->options('SELECT TRIM(ciudad) codigo, TRIM(ciudad) AS ciudad FROM ciud ORDER BY ciudad');
		$edit->ciudad->style = 'width:200px';
		$edit->ciudad->insertValue = trim($this->datasis->traevalor('CIUDAD'));

		$edit->estado = new dropdownField('Estado','estado');
		$edit->estado->style='width:166px;';
		$edit->estado->option('','Seleccione un Estado');
		$edit->estado->options('SELECT codigo, entidad FROM estado ORDER BY entidad');
		$edit->estado->insertValue=$this->datasis->dameval("SELECT codigo FROM estado WHERE entidad=".$this->db->escape(trim($this->datasis->traevalor('ESTADO'))));
		
		$edit->ruta = new dropdownField('Ruta','ruta');
		$edit->ruta->style='width:166px;';
		$edit->ruta->option('','Seleccione una Ruta');
		$edit->ruta->options('SELECT ruta, CONCAT_WS(\'-\',ruta,descrip) AS descrip FROM sclirut ORDER BY descrip');
		//$edit->ruta->insertValue=$this->datasis->dameval("SELECT codigo FROM estado WHERE entidad=".$this->db->escape(trim($this->datasis->traevalor('ESTADO'))));
		
		
		
		$edit->direccion = new textareaField('Direcci&oacute;n','direccion');
		$edit->direccion->rule = 'required|trim';
		$edit->direccion->cols = 43;
		$edit->direccion->rows =  2;
		$edit->direccion->maxlength =240;
		$edit->direccion->style = 'width:100%;';
		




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
			//$data['content']  =  $this->load->view('view_cdest', $conten, false);
		}
	}
	
	function _pre_insert($do){
		$do->error_message_ar['pre_ins']='';
		$codigo = $do->get('codigo');
		if(empty($codigo)){
			$i=0;
			$encon=false;
			do{
				$codcli  = $this->datasis->numatri('ncdest');
				$dbcodcli= $this->db->escape($codcli );
				$mSQL = "SELECT COUNT(*) AS cana FROM cdest WHERE codigo=${dbcodcli}";
				$cana = intval($this->datasis->dameval($mSQL));
				if($cana==0){
					$do->set('codigo',$codcli);
					$encon = true;
					break;
				}
				$i++;
			} while ($i<100);
			if(!$encon){
				$do->error_message_ar['pre_ins']='Debe colocar un c&oacute;digo de cliente';
				return false;
			}
		}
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
	
	function chexiste($codigo){
		$codigo   = $this->input->post('codigo');
		$dbcodigo = $this->db->escape($codigo);
		$check=$this->datasis->dameval("SELECT COUNT(*) AS cana FROM cdest WHERE codigo=${dbcodigo}");
		if($check > 0){
			$mSQL_1=$this->db->query("SELECT nombre, rif FROM cdest WHERE codigo=${dbcodigo}");
			$row = $mSQL_1->row();
			$nombre =$row->nombre;
			$rifci  =$row->rif;
			$this->validation->set_message('chexiste',"El codigo ${codigo} ya existe para el cliente ${nombre} ${rifci}");
			return false;
		}else {
			return true;
		}
	}

	
	
	function instalar(){
		if (!$this->db->table_exists('cdest')) {
			$mSQL="
			CREATE TABLE cdest (
				id        int(11) NOT NULL AUTO_INCREMENT,
				codigo    varchar(5)   DEFAULT NULL,
				nombre    varchar(65)  DEFAULT NULL,
				contacto  varchar(40)  DEFAULT NULL,
				telefono  varchar(30)  DEFAULT NULL,
				ciudad    varchar(40)  DEFAULT NULL,
				rif       varchar(13)  DEFAULT NULL,
				direccion varchar(200) DEFAULT NULL,
				estado    int(11) unsigned DEFAULT NULL,
				PRIMARY KEY (id),
				UNIQUE INDEX indrif (rif)
			) ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		if(!in_array('id_ciud',$campos)){
			$mSQL="ALTER TABLE cdest ADD COLUMN id_ciud int(11) NULL DEFAULT ''";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('ruta',$campos)){
			$mSQL="ALTER TABLE cdest ADD COLUMN ruta varchar(5) NULL DEFAULT ''";
			$this->db->simple_query($mSQL);
		}

		//$campos=$this->db->list_fields('cdest');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}
