<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Pfacondi extends Controller {
	var $mModulo = 'PFACONDI';
	var $titp    = 'Condiciones de Pedidos';
	var $tits    = 'Condiciones de Pedidos';
	var $url     = 'ventas/pfacondi/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PFACONDI', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'932','titulo'=>'Activacion de Ofertas','mensaje'=>'Activacion de Ofertas','panel'=>'UNICO','ejecutar'=>'ventas/pfacondi','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('PFACONDI', 'JQ');
		$param['otros']       = $this->datasis->otros('PFACONDI', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('pfacondi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'pfacondi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'pfacondi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('pfacondi', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '600' );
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

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.tipo !== undefined){
					if(aData.tipo=="P"){
						tips = "Principal";
					}else if(aData.tipo=="A"){
						tips = "Adicional";
					}else if(aData.tipo=="U"){
						tips = "Uno por Otro";
					}else if(aData.tipo=="E"){
						tips = "Pre Empaque";
					}else if(aData.tipo=="O"){
						tips = "Posterior";
					}else if(aData.tipo=="Q"){
						tips = "Quitar ";
					}else{
						tips = "Indeterminado";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('desde');
		$grid->label('Desde');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('hasta');
		$grid->label('Hasta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('condicion');
		$grid->label('Condicion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('descuento');
		$grid->label('Descuento');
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

		$grid->addField('escala');
		$grid->label('Escala');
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

		$grid->addField('diascredito');
		$grid->label('Diascredito');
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
		$grid->setAdd(    $this->datasis->sidapuede('PFACONDI','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PFACONDI','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PFACONDI','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PFACONDI','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: pfacondiadd, editfunc: pfacondiedit, delfunc: pfacondidel, viewfunc: pfacondishow");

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
		$mWHERE = $grid->geneTopWhere('pfacondi');

		$response   = $grid->getData('pfacondi', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM pfacondi WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('pfacondi', $data);
					echo "Registro Agregado";

					logusu('PFACONDI',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM pfacondi WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM pfacondi WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE pfacondi SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("pfacondi", $data);
				logusu('PFACONDI',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('pfacondi', $data);
				logusu('PFACONDI',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM pfacondi WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM pfacondi WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM pfacondi WHERE id=$id ");
				logusu('PFACONDI',"Registro ????? ELIMINADO");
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
			$("#desde").datepicker({dateFormat:"dd/mm/yy"});
			$("#hasta").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'pfacondi');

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

		$edit->nombre = new textareaField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->cols = 70;
		$edit->nombre->rows = 2;

		$edit->desde = new dateonlyField('Desde','desde');
		$edit->desde->rule='chfecha';
		$edit->desde->calendar=false;
		$edit->desde->size =10;
		$edit->desde->maxlength =8;

		$edit->hasta = new dateonlyField('Hasta','hasta');
		$edit->hasta->rule='chfecha';
		$edit->hasta->calendar=false;
		$edit->hasta->size =10;
		$edit->hasta->maxlength =8;

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->options(array(	'P' => 'Principal',
									'A' => 'Adicional',
									'U' => 'Uno por Otro',
									'E' => 'Pre Empaque',
									'O' => 'Posterior',
									'Q' => 'Quitar'
									));
		$edit->tipo->style='width:90px';

		$edit->condicion = new textareaField('Condicion','condicion');
		$edit->condicion->rule='';
		$edit->condicion->cols = 70;
		$edit->condicion->rows = 4;

		$edit->descuento = new inputField('Descuento','descuento');
		$edit->descuento->rule='numeric';
		$edit->descuento->css_class='inputnum';
		$edit->descuento->size =12;
		$edit->descuento->maxlength =10;

		$edit->diascredito = new inputField('Diascredito','diascredito');
		$edit->diascredito->rule='integer';
		$edit->diascredito->css_class='inputonlynum';
		$edit->diascredito->size =13;
		$edit->diascredito->maxlength =11;

		$edit->escala = new inputField('Escala','escala');
		$edit->escala->rule='integer';
		$edit->escala->css_class='inputonlynum';
		$edit->escala->size =13;
		$edit->escala->maxlength =11;

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =15;
		$edit->codigo->maxlength =15;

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
			//$data['content']  =  $this->load->view('view_pfacondi', $conten, false);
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
		if (!$this->db->table_exists('pfacondi')) {
			$mSQL="
			CREATE TABLE pfacondi (
				nombre      TEXT          NULL DEFAULT NULL,
				desde       DATE          NULL DEFAULT NULL,
				hasta       DATE          NULL DEFAULT NULL,
				condicion   TEXT          NULL DEFAULT NULL,
				descuento   DECIMAL(10,2) NULL DEFAULT NULL,
				diascredito INT(11)       NULL DEFAULT NULL,
				escala      INT(11)       NULL DEFAULT NULL COMMENT 'Escala a partir de',
				tipo        VARCHAR(1)    NULL DEFAULT 'P'  COMMENT 'Primarios, Adicionales, UnoXOtro',
				codigo      VARCHAR(50)   NULL DEFAULT NULL COMMENT 'Codigo de regalo',
				id          INT(11) NOT   NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
			) 
			ENGINE=MyISAM 
			COMMENT='Condiciones de Ventas en Pedido bajados'";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('pfacondi');
		if(!in_array('escala', $campos)) $this->db->query("ALTER TABLE pfacondi ADD COLUMN escala INT(11)     NULL DEFAULT NULL COMMENT 'Escala a partir de'      AFTER diascredito");
		if(!in_array('tipo',   $campos)) $this->db->query("ALTER TABLE pfacondi ADD COLUMN tipo   VARCHAR(1)  NULL DEFAULT 'P'  COMMENT 'Primarios y Adicionales' AFTER escala");
		if(!in_array('codigo', $campos)) $this->db->query("ALTER TABLE pfacondi ADD COLUMN codigo VARCHAR(15) NULL DEFAULT NULL COMMENT 'Codigo de regalo' ");

	}
}

?>
