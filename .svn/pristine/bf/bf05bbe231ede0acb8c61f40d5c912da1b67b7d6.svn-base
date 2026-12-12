<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Prec extends Controller {
	var $mModulo = 'PREC';
	var $titp    = 'LISTA DE PRECIOS';
	var $tits    = 'LISTA DE PRECIOS';
	var $url     = 'hospitalidad/prec/';

	function Prec(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PREC', $ventana=0, $this->titp  );
	}

	function index(){
		if ( !$this->datasis->iscampo('prec','id') ) {
			$mSQL = 'ALTER TABLE `prec`
				ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER mongas4,
				ADD PRIMARY KEY (id),
				ADD UNIQUE INDEX codigoprec (codigo);';
			$this->db->query($mSQL);
		};
		$this->datasis->creaintramenu(array('modulo'=>'810','titulo'=>'Precios','mensaje'=>'Lista de Precios','panel'=>'HOTEL','ejecutar'=>'hospitalidad/prec','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('PREC', 'JQ');
		$param['otros']       = $this->datasis->otros('PREC', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('prec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'prec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'prec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('prec', $ngrid, $this->url );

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

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('aplica');
		$grid->label('Aplica');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('iva');
		$grid->label('Iva');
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


		$grid->addField('moneda');
		$grid->label('Moneda');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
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


		$grid->addField('alta');
		$grid->label('Alta');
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

/*
		$grid->addField('codgas1');
		$grid->label('Codgas1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('desgas1');
		$grid->label('Desgas1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:29, maxlength: 29 }',
		));


		$grid->addField('mongas1');
		$grid->label('Mongas1');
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


		$grid->addField('codgas2');
		$grid->label('Codgas2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('desgas2');
		$grid->label('Desgas2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:29, maxlength: 29 }',
		));


		$grid->addField('mongas2');
		$grid->label('Mongas2');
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


		$grid->addField('codgas3');
		$grid->label('Codgas3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('desgas3');
		$grid->label('Desgas3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:29, maxlength: 29 }',
		));


		$grid->addField('mongas3');
		$grid->label('Mongas3');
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


		$grid->addField('codgas4');
		$grid->label('Codgas4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('desgas4');
		$grid->label('Desgas4');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:29, maxlength: 29 }',
		));


		$grid->addField('mongas4');
		$grid->label('Mongas4');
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
*/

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
		$grid->setAdd(    $this->datasis->sidapuede('PREC','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PREC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PREC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PREC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: precadd, editfunc: precedit, delfunc: precdel, viewfunc: precshow");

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
		$mWHERE = $grid->geneTopWhere('prec');

		$response   = $grid->getData('prec', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM prec WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('prec', $data);
					echo "Registro Agregado";

					logusu('PREC',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM prec WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM prec WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE prec SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("prec", $data);
				logusu('PREC',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('prec', $data);
				logusu('PREC',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM prec WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM prec WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM prec WHERE id=$id ");
				logusu('PREC',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'prec');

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

		$edit->codigo = new inputField("Codigo","codigo");
		$edit->codigo->rule = "required|callback_chexiste";
		$edit->codigo->mode="autohide";
		$edit->codigo->maxlength =3;
		$edit->codigo->size =5;	

		$edit->aplica = new inputField('Aplicacion','aplica');
		$edit->aplica->rule='';
		$edit->aplica->size =32;
		$edit->aplica->maxlength =30;

		$edit->tipo = new inputField('Tipo','tipo');
		$edit->tipo->rule='';
		$edit->tipo->size =7;
		$edit->tipo->maxlength =5;

		$edit->iva = new inputField('Iva','iva');
		$edit->iva->rule='numeric';
		$edit->iva->css_class='inputnum';
		$edit->iva->size =8;
		$edit->iva->maxlength =6;

		$edit->moneda = new inputField('Moneda','moneda');
		$edit->moneda->rule='';
		$edit->moneda->size =4;
		$edit->moneda->maxlength =2;

		$edit->precio = new inputField('Temporada Baja','precio');
		$edit->precio->rule='numeric';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =13;
		$edit->precio->maxlength =11;

		$edit->alta = new inputField('Temporada Alta','alta');
		$edit->alta->rule='numeric';
		$edit->alta->css_class='inputnum';
		$edit->alta->size =13;
		$edit->alta->maxlength =11;
/*
		$edit->codgas1 = new inputField('Codgas1','codgas1');
		$edit->codgas1->rule='';
		$edit->codgas1->size =6;
		$edit->codgas1->maxlength =4;

		$edit->desgas1 = new inputField('Desgas1','desgas1');
		$edit->desgas1->rule='';
		$edit->desgas1->size =31;
		$edit->desgas1->maxlength =29;

		$edit->mongas1 = new inputField('Mongas1','mongas1');
		$edit->mongas1->rule='numeric';
		$edit->mongas1->css_class='inputnum';
		$edit->mongas1->size =13;
		$edit->mongas1->maxlength =11;

		$edit->codgas2 = new inputField('Codgas2','codgas2');
		$edit->codgas2->rule='';
		$edit->codgas2->size =6;
		$edit->codgas2->maxlength =4;

		$edit->desgas2 = new inputField('Desgas2','desgas2');
		$edit->desgas2->rule='';
		$edit->desgas2->size =31;
		$edit->desgas2->maxlength =29;

		$edit->mongas2 = new inputField('Mongas2','mongas2');
		$edit->mongas2->rule='numeric';
		$edit->mongas2->css_class='inputnum';
		$edit->mongas2->size =13;
		$edit->mongas2->maxlength =11;

		$edit->codgas3 = new inputField('Codgas3','codgas3');
		$edit->codgas3->rule='';
		$edit->codgas3->size =6;
		$edit->codgas3->maxlength =4;

		$edit->desgas3 = new inputField('Desgas3','desgas3');
		$edit->desgas3->rule='';
		$edit->desgas3->size =31;
		$edit->desgas3->maxlength =29;

		$edit->mongas3 = new inputField('Mongas3','mongas3');
		$edit->mongas3->rule='numeric';
		$edit->mongas3->css_class='inputnum';
		$edit->mongas3->size =13;
		$edit->mongas3->maxlength =11;

		$edit->codgas4 = new inputField('Codgas4','codgas4');
		$edit->codgas4->rule='';
		$edit->codgas4->size =6;
		$edit->codgas4->maxlength =4;

		$edit->desgas4 = new inputField('Desgas4','desgas4');
		$edit->desgas4->rule='';
		$edit->desgas4->size =31;
		$edit->desgas4->maxlength =29;

		$edit->mongas4 = new inputField('Mongas4','mongas4');
		$edit->mongas4->rule='numeric';
		$edit->mongas4->css_class='inputnum';
		$edit->mongas4->size =13;
		$edit->mongas4->maxlength =11;
*/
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
			//$data['content']  =  $this->load->view('view_prec', $conten, false);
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

	function chexiste($codigo){
		$codigo=$this->input->post('codigo');
		$chek=$this->datasis->dameval("SELECT COUNT(*) FROM prec WHERE codigo='$codigo'");
		if ($chek > 0){
			$nombre=$this->datasis->dameval("SELECT aplica FROM prec WHERE codigo='$codigo'");
			$this->validation->set_message('chexiste',"El codigo $codigo ya existe para el precio $nombre");
			return FALSE;
		}else {
  		return TRUE;
		}	
	}
	function instalar(){
		if (!$this->db->table_exists('prec')) {
			$mSQL="CREATE TABLE `prec` (
			  `codigo` char(3) DEFAULT NULL,
			  `aplica` char(30) DEFAULT NULL,
			  `tipo` char(5) DEFAULT NULL,
			  `iva` decimal(6,2) DEFAULT NULL,
			  `moneda` char(2) DEFAULT NULL,
			  `precio` decimal(11,2) DEFAULT NULL,
			  `alta` decimal(11,2) DEFAULT NULL,
			  `codgas1` char(4) DEFAULT NULL,
			  `desgas1` char(29) DEFAULT NULL,
			  `mongas1` decimal(11,2) DEFAULT NULL,
			  `codgas2` char(4) DEFAULT NULL,
			  `desgas2` char(29) DEFAULT NULL,
			  `mongas2` decimal(11,2) DEFAULT NULL,
			  `codgas3` char(4) DEFAULT NULL,
			  `desgas3` char(29) DEFAULT NULL,
			  `mongas3` decimal(11,2) DEFAULT NULL,
			  `codgas4` char(4) DEFAULT NULL,
			  `desgas4` char(29) DEFAULT NULL,
			  `mongas4` decimal(11,2) DEFAULT NULL
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('prec');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
