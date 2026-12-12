<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Hchk extends Controller {
	var $mModulo = 'HCHK';
	var $titp    = 'HUESPEDES';
	var $tits    = 'HUESPEDES';
	var $url     = 'hospitalidad/hchk/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'HCHK', $ventana=0, $this->titp  );
	}

	function index(){
		if ( !$this->datasis->iscampo('hchk','id') ) {
			$this->db->query('ALTER TABLE hchk ADD UNIQUE INDEX cedula (cedula)');
			$this->db->query('ALTER TABLE hchk ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};
		$this->datasis->creaintramenu(array('modulo'=>'808','titulo'=>'Huespedes','mensaje'=>'Huespedes','panel'=>'HOTEL','ejecutar'=>'hospitalidad/hchk','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('HCHK', 'JQ');
		$param['otros']       = $this->datasis->otros('HCHK', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('hchk', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'hchk', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'hchk', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('hchk', $ngrid, $this->url );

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

		$grid->addField('cedula');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('apellido');
		$grid->label('Apellido');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

/*
		$grid->addField('dire1');
		$grid->label('Dire1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('dire2');
		$grid->label('Dire2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));
*/

		$grid->addField('telefono');
		$grid->label('Telefono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('edad');
		$grid->label('Edad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 40,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('civil');
		$grid->label('Civil');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('nacional');
		$grid->label('Nacional');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));


		$grid->addField('visa');
		$grid->label('Visa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('profesion');
		$grid->label('Profesion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

/*
		$grid->addField('proceden');
		$grid->label('Proceden');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('destino');
		$grid->label('Destino');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));
*/

		$grid->addField('email');
		$grid->label('Email');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('limite');
		$grid->label('Limite');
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

/*
		$grid->addField('garantia');
		$grid->label('Garantia');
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


		$grid->addField('observa1');
		$grid->label('Observa1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:60, maxlength: 60 }',
		));


		$grid->addField('observa2');
		$grid->label('Observa2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:60, maxlength: 60 }',
		));
*/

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

/*
		$grid->addField('cod_cli');
		$grid->label('Cod_cli');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('nom_cli');
		$grid->label('Nom_cli');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));
*/

		$grid->addField('ultima');
		$grid->label('Ultima');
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

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('HCHK','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('HCHK','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('HCHK','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('HCHK','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: hchkadd, editfunc: hchkedit, delfunc: hchkdel, viewfunc: hchkshow");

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
		$mWHERE = $grid->geneTopWhere('hchk');

		$response   = $grid->getData('hchk', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM hchk WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('hchk', $data);
					echo "Registro Agregado";

					logusu('HCHK',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM hchk WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM hchk WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE hchk SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("hchk", $data);
				logusu('HCHK',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('hchk', $data);
				logusu('HCHK',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM hchk WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM hchk WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM hchk WHERE id=$id ");
				logusu('HCHK',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'hchk');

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

		$edit->cedula = new inputField("Cedula","cedula");
		$edit->cedula->rule = "trim|strtoupper|required|callback_chrif|callback_chexiste";
		$edit->cedula->mode="autohide";
		$edit->cedula->maxlength =15;
		$edit->cedula->size =17;	

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =22;
		$edit->nombre->maxlength =20;

		$edit->apellido = new inputField('Apellido','apellido');
		$edit->apellido->rule='';
		$edit->apellido->size =22;
		$edit->apellido->maxlength =20;

		$edit->dire1 = new inputField("Direcci&oacute;n", "dire1");
		$edit->dire1->rule = "trim";
		$edit->dire1->size=50;
		$edit->dire1->maxlength=40;
		
		$edit->telefono = new inputField("Tel&eacute;fono", "telefono");
		$edit->telefono->rule = "trim";
		$edit->telefono->size=23;
		$edit->telefono->maxlength=20;

		$edit->telefono = new inputField('Telefono','telefono');
		$edit->telefono->rule='';
		$edit->telefono->size =22;
		$edit->telefono->maxlength =20;

		$edit->edad = new inputField('Edad','edad');
		$edit->edad->rule='integer';
		$edit->edad->css_class='inputonlynum';
		$edit->edad->size =4;
		$edit->edad->maxlength =2;

		$edit->visa = new dropdownField("Tipo de Visa", "visa");
		$edit->visa->option("","");
		$edit->visa->options(array("T"=> "Turista","R"=>"Residente","O"=>"Otros"));
		$edit->visa->style="width:100px";

		$edit->civil = new dropdownField("Estado Civil", "civil");
		$edit->civil->option("","");
		$edit->civil->options(array("S"=> "Soltero(a)","C"=>"Casado(a)","D"=>"Divorciado(a)","V"=>"Viudo(a)"));
		$edit->civil->style="width:130px";


		$edit->profesion = new inputField('Profesion','profesion');
		$edit->profesion->rule='';
		$edit->profesion->size =22;
		$edit->profesion->maxlength =20;



/*
		$edit->proceden = new inputField('Proceden','proceden');
		$edit->proceden->rule='';
		$edit->proceden->size =22;
		$edit->proceden->maxlength =20;

		$edit->destino = new inputField('Destino','destino');
		$edit->destino->rule='';
		$edit->destino->size =22;
		$edit->destino->maxlength =20;
*/
		$edit->email = new inputField("Correo Electronico", "email");
		$edit->email->size=40;     
		$edit->email->maxlength=40;
		$edit->email->rule = "valid_email|trim";

		$edit->nacional = new dropdownField("Nacionalidad", "nacional");
		$edit->nacional->option("","");
		$edit->nacional->options("SELECT codigo, pais FROM nacion where pais>'' ORDER BY codigo ");
		$edit->nacional->style="width:180px";


/*
		$edit->limite = new inputField('Limite','limite');
		$edit->limite->rule='integer';
		$edit->limite->css_class='inputonlynum';
		$edit->limite->size =13;
		$edit->limite->maxlength =11;

		$edit->garantia = new inputField('Garantia','garantia');
		$edit->garantia->rule='integer';
		$edit->garantia->css_class='inputonlynum';
		$edit->garantia->size =13;
		$edit->garantia->maxlength =11;

		$edit->observa1 = new inputField('Observa1','observa1');
		$edit->observa1->rule='';
		$edit->observa1->size =62;
		$edit->observa1->maxlength =60;

		$edit->observa2 = new inputField('Observa2','observa2');
		$edit->observa2->rule='';
		$edit->observa2->size =62;
		$edit->observa2->maxlength =60;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->cod_cli = new inputField('Cod_cli','cod_cli');
		$edit->cod_cli->rule='';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =5;

		$edit->nom_cli = new inputField('Nom_cli','nom_cli');
		$edit->nom_cli->rule='';
		$edit->nom_cli->size =32;
		$edit->nom_cli->maxlength =30;


		$edit->ultima = new dateonlyField('Ultima','ultima');
		$edit->ultima->rule='chfecha';
		$edit->ultima->calendar=false;
		$edit->ultima->size =10;
		$edit->ultima->maxlength =8;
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
			//$data['content']  =  $this->load->view('view_hchk', $conten, false);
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

	function chexiste($codigo){
		$codigo=$this->input->post('cedula');
		$chek=$this->datasis->dameval("SELECT COUNT(*) FROM hchk WHERE cedula='${codigo}'");
		if ($chek > 0){
			$nombre=$this->datasis->dameval("SELECT nombre FROM hchk WHERE cedula='$codigo'");
			$this->validation->set_message('chexiste',"La cedula $codigo ya existe para el huesped $nombre");
			return FALSE;
		}else {
			return TRUE;
		}
	}

	function instalar(){
		if (!$this->db->table_exists('hchk')) {
			$mSQL="CREATE TABLE `hchk` (
			  `cedula` char(15) NOT NULL DEFAULT '',
			  `nombre` char(20) DEFAULT NULL,
			  `apellido` char(20) DEFAULT NULL,
			  `dire1` char(40) DEFAULT NULL,
			  `dire2` char(40) DEFAULT NULL,
			  `telefono` char(20) DEFAULT NULL,
			  `edad` int(2) DEFAULT '33',
			  `civil` char(1) DEFAULT NULL,
			  `nacional` char(3) DEFAULT NULL,
			  `visa` char(1) DEFAULT NULL,
			  `profesion` char(20) DEFAULT NULL,
			  `proceden` char(20) DEFAULT NULL,
			  `destino` char(20) DEFAULT NULL,
			  `email` char(40) DEFAULT NULL,
			  `limite` int(11) DEFAULT NULL,
			  `garantia` int(11) DEFAULT NULL,
			  `observa1` char(60) DEFAULT NULL,
			  `observa2` char(60) DEFAULT NULL,
			  `fecha` date DEFAULT NULL,
			  `cod_cli` char(5) DEFAULT NULL,
			  `nom_cli` char(30) DEFAULT NULL,
			  `ultima` date DEFAULT NULL
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('hchk');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
