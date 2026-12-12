<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Ftan extends Controller {
	var $mModulo = 'FTAN';
	var $titp    = 'TANQUES';
	var $tits    = 'TANQUES';
	var $url     = 'gas/ftan/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'FTAN', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'240','titulo'=>'Tanques','mensaje'=>'Tanques','panel'=>'GAS','ejecutar'=>'gas/ftan','target'=>'popu','visible'=>'S','pertenece'=>'2','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('FTAN', 'JQ');
		$param['otros']       = $this->datasis->otros('FTAN', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('ftan', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'ftan', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'ftan', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('ftan', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '500' );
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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('tanque');
		$grid->label('Tanque');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('serial');
		$grid->label('Serial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));

		$grid->addField('capacidad');
		$grid->label('Capacidad');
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

		$grid->addField('fabricado');
		$grid->label('Fabricado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('prueba');
		$grid->label('Prueba');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('precio');
		$grid->label('Precio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('ubica1');
		$grid->label('Ubica1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:35, maxlength: 35 }',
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
			'editoptions'   => '{ size:35, maxlength: 35 }',
		));


		$grid->addField('recarga');
		$grid->label('Recarga');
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


		$grid->addField('ullenado');
		$grid->label('Ullenado');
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
		$grid->setAdd(    $this->datasis->sidapuede('FTAN','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('FTAN','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('FTAN','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('FTAN','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: ftanadd, editfunc: ftanedit, delfunc: ftandel, viewfunc: ftanshow");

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
		$mWHERE = $grid->geneTopWhere('ftan');

		$response   = $grid->getData('ftan', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM ftan WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('ftan', $data);
					echo "Registro Agregado";

					logusu('FTAN',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM ftan WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM ftan WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE ftan SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("ftan", $data);
				logusu('FTAN',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('ftan', $data);
				logusu('FTAN',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM ftan WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM ftan WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM ftan WHERE id=$id ");
				logusu('FTAN',"Registro ????? ELIMINADO");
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
			$("#fabricado").datepicker({dateFormat:"dd/mm/yy"});
			$("#prueba"   ).datepicker({dateFormat:"dd/mm/yy"});
			$("#ullenado" ).datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$script .= '
		$("#cliente").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function( req, add){
				$.ajax({
					url:  "'.site_url("ajax/buscascli").'",
					type: "POST",
					dataType: "json",
					data: {"q":req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$("#nombre").val("");
								$("#cliente").val("");
							}else{
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
								add(sugiere);
							}
						},
				})
			},
			minLength: 2,
			select: function( event, ui ) {
				$("#cliente").attr("readonly", "readonly");
	
				$("#nombre").val(ui.item.nombre);
				$("#cliente").val(ui.item.cod_cli);
	
				setTimeout(function() { $("#cliente").removeAttr("readonly"); }, 1500);
			}
		});
		';


		$edit = new DataEdit('', 'ftan');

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

		$edit->tanque = new inputField('Tanque','tanque');
		$edit->tanque->rule='';
		$edit->tanque->size =7;
		$edit->tanque->maxlength =5;

		$edit->serial = new inputField('Serial','serial');
		$edit->serial->rule = '';
		$edit->serial->size = 13;
		$edit->serial->maxlength =10;

		$edit->capacidad = new inputField('Capacidad','capacidad');
		$edit->capacidad->rule = 'integer';
		$edit->capacidad->css_class='inputonlynum';
		$edit->capacidad->size =13;
		$edit->capacidad->maxlength =11;

		$edit->fabricado = new dateonlyField('Fabricado','fabricado');
		$edit->fabricado->rule='chfecha';
		$edit->fabricado->calendar=false;
		$edit->fabricado->size =10;
		$edit->fabricado->maxlength =8;

		$edit->prueba = new dateonlyField('P.H.','prueba');
		$edit->prueba->rule='chfecha';
		$edit->prueba->calendar=false;
		$edit->prueba->size =10;
		$edit->prueba->maxlength =8;

/*
		$edit->precio = new inputField('Precio','precio');
		$edit->precio->rule='';
		$edit->precio->size =10;
		$edit->precio->maxlength =8;

		$edit->ubica1 = new inputField('Ubicacion','ubica1');
		$edit->ubica1->rule='';
		$edit->ubica1->size =37;
		$edit->ubica1->maxlength =35;
*/
		$edit->ubica1 = new textareaField('Ubicacion','ubica1');
		$edit->ubica1->rule='';
		$edit->ubica1->cols = 40;
		$edit->ubica1->rows = 2;

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='';
		$edit->cliente->size =7;
		$edit->cliente->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =42;
		$edit->nombre->maxlength =42;
		$edit->nombre->readonly =true;

		$edit->recarga = new inputField('Recarga','recarga');
		$edit->recarga->rule='integer';
		$edit->recarga->css_class='inputonlynum';
		$edit->recarga->size =13;
		$edit->recarga->maxlength =11;

		$edit->ullenado = new dateonlyField('Ultimo Llenado','ullenado');
		$edit->ullenado->rule='chfecha';
		$edit->ullenado->calendar=false;
		$edit->ullenado->size =10;
		$edit->ullenado->maxlength =8;

		$edit->tfija = new dropdownField('Tarifa Fija', 'tfija');
		$edit->tfija->style ='width:50px;';
		$edit->tfija->rule='required|enum[S,N]';
		$edit->tfija->options(array('S'=>'Si','N'=>'No' ));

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
			//$data['content']  =  $this->load->view('view_ftan', $conten, false);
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

	function instalar(){
		if (!$this->db->table_exists('ftan')) {
			$mSQL="
			CREATE TABLE ftan (
				id          INT(11)       NOT NULL AUTO_INCREMENT,
				tanque      CHAR(5)       DEFAULT NULL,
				serial      CHAR(10)      DEFAULT NULL,
				capacidad   INT(11)       DEFAULT NULL,
				fabricado   DATE          DEFAULT NULL,
				prueba      DATE          DEFAULT NULL,
				precio      DECIMAL(12,2) DEFAULT NULL,
				ubica1      TEXT          DEFAULT NULL,
				cliente     CHAR(5)       DEFAULT NULL,
				nombre      CHAR(35)      DEFAULT NULL,
				recarga     INT(11)       DEFAULT NULL,
				ullenado    DATE          DEFAULT NULL,
				PRIMARY KEY (id)
			) ENGINE=M DEFAULT CHARSET=utf8";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('ftan');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
