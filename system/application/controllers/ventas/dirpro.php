<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Dirpro extends Controller {
	var $mModulo = 'DIRPRO';
	var $titp    = 'DIRECTORIO PROFESIONAL';
	var $tits    = 'DIRECTORIO PROFESIONAL';
	var $url     = 'ventas/dirpro/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'DIRPRO', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'179','titulo'=>'Directorio Profesional','mensaje'=>'Directorio Profesional','panel'=>'MERCADEO','ejecutar'=>'ventas/dirpro','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"formespec",   "img"=>"images/reportes.gif",  "alt" => "Especialidades Medicas", "label"=>"Especialidades"));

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
		$param['listados']    = $this->datasis->listados('DIRPRO', 'JQ');
		$param['otros']       = $this->datasis->otros('DIRPRO', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('dirpro', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'dirpro', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'dirpro', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('dirpro', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '650' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		// Especialidad
		$bodyscript .= '
			$("#formespec").click( function () {
				$.post("'.site_url('ventas/dirpro/especform').'",
				function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( { title:"EEPECIALIDADES", width: 310, height: 420, modal: true } );
					$("#fshow").dialog( "open" );
				});
			})
		';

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

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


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

		$grid->addField('matricula');
		$grid->label('Matricula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->addField('telefono1');
		$grid->label('Telefono1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->addField('email');
		$grid->label('Email');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->addField('especial1');
		$grid->label('Especial1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('especial2');
		$grid->label('Especial2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('clinica');
		$grid->label('Clinica');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));




		$grid->addField('telefono2');
		$grid->label('Telefono2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('telefono3');
		$grid->label('Telefono3');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


/*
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

		$grid->addField('evento');
		$grid->label('Evento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('facebook');
		$grid->label('Facebook');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('instagram');
		$grid->label('Instagram');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('twitter');
		$grid->label('Twitter');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->addField('frecu');
		$grid->label('Frecuencia');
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


		$grid->addField('pacientes');
		$grid->label('Pacientes');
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


		$grid->addField('lider');
		$grid->label('Lider');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('estatus');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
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
		$grid->setAdd(    $this->datasis->sidapuede('DIRPRO','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('DIRPRO','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('DIRPRO','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('DIRPRO','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: dirproadd, editfunc: dirproedit, delfunc: dirprodel, viewfunc: dirproshow");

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
		$mWHERE = $grid->geneTopWhere('dirpro');

		$response   = $grid->getData('dirpro', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM dirpro WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('dirpro', $data);
					echo "Registro Agregado";

					logusu('DIRPRO',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM dirpro WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM dirpro WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE dirpro SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("dirpro", $data);
				logusu('DIRPRO',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('dirpro', $data);
				logusu('DIRPRO',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM dirpro WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM dirpro WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM dirpro WHERE id=$id ");
				logusu('DIRPRO',"Registro ????? ELIMINADO");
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

		$cate = ['' =>'Seleccione', 
		 '1'=>'Consulta privada', 
		 '2'=>'Director de Hospital', 
		 '3'=>'Jefe de Servicio',
		 '4'=>'Adjunto de Servicio',
		 '5'=>'Residente 3',
		 '6'=>'Residente 2',
		 '7'=>'Residente 1'];


		$edit = new DataEdit('', 'dirpro');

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

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =25;
		$edit->nombre->maxlength =100;

		$edit->cedula = new inputField('Cedula','cedula');
		$edit->cedula->rule='';
		$edit->cedula->size =15;
		$edit->cedula->maxlength =15;

		$edit->matricula = new inputField('Matricula','matricula');
		$edit->matricula->rule='';
		$edit->matricula->size =15;
		$edit->matricula->maxlength =50;

		$edit->especial1 = new dropdownField('Especialidad 1','especial1');
		$edit->especial1->options('SELECT especialidad,TRIM(especialidad) AS nombre FROM espec ORDER BY especialidad');
		$edit->especial1->style='width:164px;';
		$edit->especial1->option('','Seleccione una especialidad');

		$edit->especial2 = new dropdownField('Especialidad 2','especial2');
		$edit->especial2->options('SELECT especialidad,TRIM(especialidad) AS nombre FROM espec ORDER BY especialidad');
		$edit->especial2->style='width:164px;';
		$edit->especial2->option('','Seleccione una especialidad');

		$edit->clinica1 = new inputField('Cent/Salud 1','clinica1');
		$edit->clinica1->rule='';
		$edit->clinica1->size =37;
		$edit->clinica1->maxlength =100;

		$edit->clicat1 = new dropdownField('Cat.','clicat1');
		$edit->clicat1->options($cate);
		$edit->clicat1->style='width:144px;';

		$edit->clitel1 = new inputField('Telf.','clitel1');
		$edit->clitel1->rule='';
		$edit->clitel1->size =13;
		$edit->clitel1->maxlength =100;

		$edit->clinica2 = new inputField('Cent/Salud 2','clinica2');
		$edit->clinica2->rule='';
		$edit->clinica2->size =37;
		$edit->clinica2->maxlength =100;

		$edit->clicat2 = new dropdownField('Cat.','clicat2');
		$edit->clicat2->options($cate);
		$edit->clicat2->style='width:144px;';

		$edit->clitel2 = new inputField('Telf.','clitel2');
		$edit->clitel2->rule='';
		$edit->clitel2->size =13;
		$edit->clitel2->maxlength =100;

		$edit->telefono1 = new inputField('Telf. 1','telefono1');
		$edit->telefono1->rule='';
		$edit->telefono1->size =15;
		$edit->telefono1->maxlength =100;

		$edit->telefono2 = new inputField('Telf. 2','telefono2');
		$edit->telefono2->rule='';
		$edit->telefono2->size =15;
		$edit->telefono2->maxlength =100;

		$edit->telefono3 = new inputField('Telf. 3','telefono3');
		$edit->telefono3->rule='';
		$edit->telefono3->size =15;
		$edit->telefono3->maxlength =100;

		$edit->secretaria = new inputField('Secretaria','secretaria');
		$edit->secretaria->rule='';
		$edit->secretaria->size =37;
		$edit->secretaria->maxlength =100;

		$edit->secemail = new inputField('Email','secemail');
		$edit->secemail->rule='';
		$edit->secemail->size =22;
		$edit->secemail->maxlength =100;

		$edit->secretel = new inputField('Telf.','secretel');
		$edit->secretel->rule='';
		$edit->secretel->size =13;
		$edit->secretel->maxlength =100;

		$edit->email = new inputField('Email','email');
		$edit->email->rule='';
		$edit->email->size =22;
		$edit->email->maxlength =100;

		$edit->observa = new textareaField('Observaciones','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 75;
		$edit->observa->rows = 3;

		$edit->estado = new dropdownField('Estado','estado');
		$edit->estado->style='width:140px;';
		$edit->estado->option('','Seleccione un Estado');
		$edit->estado->options('SELECT codigo, entidad FROM estado ORDER BY entidad');
		$edit->estado->insertValue=$this->datasis->dameval("SELECT codigo FROM estado WHERE entidad=".$this->db->escape(trim($this->datasis->traevalor('ESTADO'))));

		$edit->ciudad = new inputField('Ciudad','ciudad');
		$edit->ciudad->rule='';
		$edit->ciudad->size =21;
		$edit->ciudad->maxlength =50;

		$edit->evento = new inputField('Ultimo Evento','evento');
		$edit->evento->rule='';
		$edit->evento->size =75;
		$edit->evento->maxlength =100;

		$edit->facebook = new inputField('Facebook','facebook');
		$edit->facebook->rule='';
		$edit->facebook->size =22;
		$edit->facebook->maxlength =100;

		$edit->instagram = new inputField('Instagram','instagram');
		$edit->instagram->rule      = '';
		$edit->instagram->size      = 22;
		$edit->instagram->maxlength = 100;

		$edit->twitter = new inputField('Twitter','twitter');
		$edit->twitter->rule      = '';
		$edit->twitter->size      = 22;
		$edit->twitter->maxlength = 100;

		$edit->categoria = new inputField('Categoria','categoria');
		$edit->categoria->rule      = '';
		$edit->categoria->size      = 52;
		$edit->categoria->maxlength = 100;

		$edit->frecuencia = new inputField('Frecuencia','frecuencia');
		$edit->frecuencia->rule      = 'integer';
		$edit->frecuencia->css_class = 'inputonlynum';
		$edit->frecuencia->size      = 5;
		$edit->frecuencia->maxlength = 11;

		$edit->pacientes = new inputField('Pacientes/Dia','pacientes');
		$edit->pacientes->rule      = 'integer';
		$edit->pacientes->css_class = 'inputonlynum';
		$edit->pacientes->size      = 5;
		$edit->pacientes->maxlength = 11;

		$edit->lider = new checkboxField('Lider de opinion', 'lider', 'S','N');
		$edit->lider->insertValue = 'N';
		$edit->lider->rule        = 'enum[S,N]';

		$edit->estatus = new checkboxField('Activo', 'estatus', 'A','I');
		$edit->estatus->insertValue = 'A';
		$edit->estatus->rule        = 'enum[A,I]';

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
			$data['content']  =  $this->load->view('view_dirpro', $conten, false);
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

	//******************************************************************
	// Forma de Especialidades
	function especform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('ID');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
			)
		);

		$grid->addField('especialidad');
		$grid->label('Especialidad');
		$grid->params(array(
			'width'     => 180,
			'editable'  => 'true',
			'edittype'  => "'text'",
			'editrules' => '{required:true}'
			)
		);

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('300');
		$grid->setHeight('240');

		$grid->setUrlget(site_url('ventas/dirpro/getespec/'));
		$grid->setUrlput(site_url('ventas/dirpro/setespec/'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Guarda la informacion en el grid o tabla 
	function getespec(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('espec');
		$response   = $grid->getData('espec', array(array()), array(), false, $mWHERE, 'especialidad' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Put information
	function setespec(){
		$this->load->library('jqdatagrid');
		$oper  = $this->input->post('oper');
		$id    = $this->input->post('id');
		$data  = $_POST;
		$check = 0;

		$id    = str_replace('jqg','',$id);

		// ver si puede borrar
		if ($oper == 'del') {
			// si tiene registros no puede borrar
			$id   = $this->input->post('id');
			$especiali = $this->datasis->dameval('SELECT especialidad FROM espec WHERE id='.$id);
			$mSQL = "SELECT COUNT(*) FROM dirpro WHERE '${especiali}' IN (especial1,especial2)";
			if ($this->datasis->dameval($mSQL) == 0 ){
				$grid      = $this->jqdatagrid;
				$response  = $grid->operations('espec','id');
				echo 'Registro Borrado!!!';
			} else {
				echo 'No se puede borrar, existen productos con esta unidad';
			}			
		} else {
			$grid       = $this->jqdatagrid;
			$response   = $grid->operations('espec','id');
			echo 'Registro Actualizado';
		}
	}


	function instalar(){
		if (!$this->db->table_exists('dirpro')) {
			$mSQL="
			CREATE TABLE dirpro (
				 nombre      VARCHAR(100) NULL DEFAULT NULL,
				 cedula      VARCHAR(15)  NULL DEFAULT NULL,
				 especial1   VARCHAR(100) NULL DEFAULT NULL,
				 especial2   VARCHAR(100) NULL DEFAULT NULL,
				 clinica1    VARCHAR(100) NULL DEFAULT NULL,
				 clicat1     VARCHAR(5)   NULL DEFAULT NULL,
				 clitel1     VARCHAR(25)  NULL DEFAULT NULL,
				 clinica2    VARCHAR(100) NULL DEFAULT NULL,
				 clicat2     VARCHAR(5)   NULL DEFAULT NULL,
				 clitel2     VARCHAR(25)  NULL DEFAULT NULL,
				 telefono1   VARCHAR(25)  NULL DEFAULT NULL,
				 telefono2   VARCHAR(25)  NULL DEFAULT NULL,
				 telefono3   VARCHAR(25)  NULL DEFAULT NULL,
				 email       VARCHAR(100) NULL DEFAULT NULL,
				 observa     TEXT         NULL DEFAULT NULL,
				 estado      INT(11)      NULL DEFAULT NULL,
				 ciudad      VARCHAR(50)  NULL DEFAULT NULL,
				 evento      VARCHAR(100) NULL DEFAULT NULL,
				 facebook    VARCHAR(50)  NULL DEFAULT NULL,
				 instagram   VARCHAR(50)  NULL DEFAULT NULL,
				 twitter     VARCHAR(50)  NULL DEFAULT NULL,
				 secretaria  VARCHAR(100) NULL DEFAULT NULL,
				 secretel    VARCHAR(25)  NULL DEFAULT NULL,
				 secemail    VARCHAR(50)  NULL DEFAULT NULL,
				 id          INT(11) NOT  NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
			)
			COMMENT='Directorio Profesional'
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC
			";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('dirpro');
		//if(!in_array('<#campo#>',$campos)){ }
		
		if (!$this->db->table_exists('espec')) {
			$mSQL="
				CREATE TABLE espec (
					especialidad VARCHAR(100) NOT NULL DEFAULT '',
					id           INT(11) NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					UNIQUE INDEX especial (especialidad)
				)
				ENGINE=MyISAM
				ROW_FORMAT=FIXED
			";
			$this->db->query($mSQL);
		}

		
	}
}

?>
