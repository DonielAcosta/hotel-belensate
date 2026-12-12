<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Clubchk extends Controller {
	var $mModulo = 'CLUBCHK';
	var $titp    = 'NOMBRES DE CLIENTES PDV';
	var $tits    = 'NOMBRES DE CLIENTES PDV';
	var $url     = 'supermercado/clubchk/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CLUBCHK', $ventana=0, $this->titp  );
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'164','titulo'=>'Nombres Clientes PDV','mensaje'=>'Nombre de clientes PDV','panel'=>'SUPERMERCADO','ejecutar'=>'supermercado/clubchk','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"factu",   "img"=>"images/engrana.png",  "alt" => "Actualizar", "label"=>"Actualizar"));
		$grid->wbotonadd(array("id"=>"farre",   "img"=>"images/engrana.png",  "alt" => "Arreglar exentos", "label"=>"Areegla Exento"));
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
		$param['listados']    = $this->datasis->listados('CLUBCHK', 'JQ');
		$param['otros']       = $this->datasis->otros('CLUBCHK', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('clubchk', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'clubchk', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'clubchk', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('clubchk', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '600' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		// Actualizar
		$bodyscript .= '
		$("#factu").click( function(){
			$.prompt( "<h1>Traer clientes nuevos de los puntos de ventas</h1><center>Esta operacion puede tardar unos minutos</center>", {
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.ajax({
							url: "'.site_url('supermercado/clubchk/actualiza').'",
							complete: function(data){ alert("Actualizacion Finalizada") }
						});
					}
				}
			});
		});
		';


		// Arregla los exentos
		$bodyscript .= '
		$("#farre").click( function(){
			$.prompt( "<h1>Arregla los montos exentos PDV</h1><center>Esta operacion puede tardar unos minutos</center>", {
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.ajax({
							url: "'.site_url('supermercado/clubchk/arregla').'",
							complete: function(data){ alert("Arreglo Finalizado") }
						});
					}
				}
			});
		});
		';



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
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('cod_tar');
		$grid->label('Cod_tar');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'text'",
		));


		$grid->addField('chequeado');
		$grid->label('Chequeado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 110,
			'edittype'      => "'text'",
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
		$grid->setAdd(    false);   //$this->datasis->sidapuede('CLUBCHK','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('CLUBCHK','MODIFICA%'));
		$grid->setDelete( false ); //$this->datasis->sidapuede('CLUBCHK','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('CLUBCHK','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: clubchkadd, editfunc: clubchkedit, delfunc: clubchkdel, viewfunc: clubchkshow");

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
		$mWHERE = $grid->geneTopWhere('clubchk');

		$response   = $grid->getData('clubchk', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Actualiza clientes nuevos
	function actualiza(){
		$mSQL = '
		INSERT IGNORE INTO clubchk  ( cedula, cod_tar, nombre, chequeado)
		SELECT a.cedula, a.cod_tar,  
		concat(trim(b.pnombre),   " ", trim(b.snombre), " ",
		trim(b.papellido), " ", b.sapellido) nombre, now() chequeado
		FROM datasis.club a 
		JOIN cne.electores b ON MID(a.cedula,1,1) = b.nacionalidad AND MID(a.cedula,2,10) = b.cedula
		WHERE MID(a.cedula,1,1) IN ("V","E")
		';
		$this->db->query($mSQL);

		$mSQL = '
		INSERT IGNORE INTO clubchk ( cedula, cod_tar, nombre, chequeado)
		SELECT cedula, cod_tar, CONCAT(trim(nombres), " ", apellidos) nombres, now() chequeado
		FROM club';
		$this->db->query($mSQL);
		echo 'Nombres Actualizados';
	}

	//******************************************************************
	// Actualiza clientes nuevos
	function arregla(){
		$mSQL = 'CALL sp_sfacfis()';
		$this->db->query($mSQL);
		echo 'Arreglado';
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
				$check = $this->datasis->dameval("SELECT count(*) FROM clubchk WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('clubchk', $data);
					echo "Registro Agregado";

					logusu('CLUBCHK',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM clubchk WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM clubchk WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE clubchk SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("clubchk", $data);
				logusu('CLUBCHK',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('clubchk', $data);
				logusu('CLUBCHK',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM clubchk WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM clubchk WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM clubchk WHERE id=$id ");
				logusu('CLUBCHK',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'clubchk');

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

		$edit->cedula = new inputField('Cedula','cedula');
		$edit->cedula->rule='';
		$edit->cedula->size =14;
		$edit->cedula->maxlength =12;
		$edit->cedula->mode = 'autohide';

		$edit->cod_tar = new inputField('Cod_tar','cod_tar');
		$edit->cod_tar->rule='';
		$edit->cod_tar->size =14;
		$edit->cod_tar->maxlength =12;
		$edit->cod_tar->mode = 'autohide';

		$edit->nombre = new textareaField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->cols = 70;
		$edit->nombre->rows = 4;

		$edit->chequeado = new dateonlyField('Chequeado','chequeado');
		$edit->chequeado->rule='chfecha';
		$edit->chequeado->calendar=false;
		$edit->chequeado->size =10;
		$edit->chequeado->maxlength =8;
		$edit->chequeado->mode = 'autohide';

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
			//$data['content']  =  $this->load->view('view_clubchk', $conten, false);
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
		if (!$this->db->table_exists('clubchk')) {
			$mSQL="CREATE TABLE `clubchk` (
			  `cedula` char(12) DEFAULT NULL,
			  `cod_tar` char(12) NOT NULL DEFAULT '',
			  `nombre` tinytext,
			  `chequeado` datetime DEFAULT NULL,
			  PRIMARY KEY (`cod_tar`),
			  UNIQUE KEY `cedula` (`cedula`),
			  KEY `fechamod` (`chequeado`)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=FIXED";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('clubchk');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
