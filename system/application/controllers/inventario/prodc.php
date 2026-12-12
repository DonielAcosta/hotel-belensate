<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Prodc extends Controller {
	var $mModulo = 'PRODC';
	var $titp    = 'Componentes de Produccion';
	var $tits    = 'Componentes de Produccion';
	var $url     = 'inventario/prodc/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PRODC', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'39B','titulo'=>'Componentes de Produccion','mensaje'=>'Componentes de Produccion','panel'=>'PRODUCCION','ejecutar'=>'inventario/prodc','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>500,'alto'=>600));
		$this->datasis->modintramenu( 600, 500, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){
		$grid = $this->defgrid();
		$grid->setHeight('210');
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
		$param['listados']    = $this->datasis->listados('PRODC', 'JQ');
		$param['otros']       = $this->datasis->otros('PRODC', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('prodc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'prodc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'prodc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('prodc', $ngrid, $this->url );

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
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('origen');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));
		
		$grid->addField('unidad');
		$grid->label('Unidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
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
		
		$grid->setOnSelectRow('
			function(id){
				if (id){
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			}
		');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('PRODC','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PRODC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PRODC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PRODC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: prodcadd, editfunc: prodcedit, delfunc: prodcdel, viewfunc: prodcshow");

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
	
	function tabla(){
		$id       = $this->uri->segment($this->uri->total_segments());
		$dbid     = intval($id);
		if($id==0){ return false; }
		
		$codigo 	= $this->datasis->dameval("SELECT codigo FROM prodc WHERE id=${dbid}");
		$dbcodigo	= $this->db->escape($codigo);
		
		$mSQL = "SELECT b.estacion,b.nombre
		FROM itesta AS a
		JOIN esta AS b ON a.codesta=b.estacion
		WHERE a.codcomp=${dbcodigo}";
		
		$sql = $this->db->query($mSQL);
		
		$salida = '';
		
		if($sql->num_rows()>0){
			$salida .= '<table align="center" style="border-top-style: none;width:80%; border: 1px outset #000000;background-color:#E0E2E4;" cellspacing="1" cellpadding="1">';
			$salida .= '<tr>';
			$salida .= '<td style="font-size:7pt;border: 1px outset #000000;background-color:#E0E2E4;color:#466686;font-weight: bold;text-align:center;">ESTACION</td>';
			$salida .= '<td style="font-size:7pt;border: 1px outset #000000;background-color:#E0E2E4;color:#466686;font-weight: bold;text-align:center;">NOMBRE</td>';
			$salida .= '</tr>';
			foreach($sql->result() as $row){
				$estacion 	= trim($row->estacion);
				$nombre		= trim($row->nombre);
				
				$salida .= '<tr>';
				$salida .= '<td style="background-color:#FFFFFF;font-size:7pt;border: 1px outset #000000;">'.$estacion.'</td>';
				$salida .= '<td style="background-color:#FFFFFF;font-size:7pt;border: 1px outset #000000;">'.$nombre.'</td>';
				$salida .= '<tr>';
			}
			$salida .= '</table>';
		}
		
		echo $salida;
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('prodc');

		$response   = $grid->getData('prodc', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM prodc WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('prodc', $data);
					echo "Registro Agregado";

					logusu('PRODC',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM prodc WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM prodc WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE prodc SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("prodc", $data);
				logusu('PRODC',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('prodc', $data);
				logusu('PRODC',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM prodc WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM prodc WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM prodc WHERE id=$id ");
				logusu('PRODC',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'prodc');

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

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =7;
		$edit->codigo->maxlength =5;

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =32;
		$edit->descrip->maxlength =30;
		
		$edit->origen = new dropdownField('Origen', 'origen');
		$edit->origen->style='width:90px;';
		$edit->origen->option('INV' ,'Inventario');
		$edit->origen->option('ACT' ,'Activo');
		$edit->origen->insertValue='INV';
		
		$edit->unidad = new dropdownField('Unidad', 'unidad');
		$edit->unidad->style='width:90px;';
		$edit->unidad->option('KG' ,'Kilogramos');
		$edit->unidad->option('HM' ,'Horas Maquina');
		$edit->unidad->option('HH' ,'Horas Hombre');
		$edit->unidad->option('UND','Unidad');
		$edit->unidad->option('BOLSA','BULTO');

		$edit->unidad->insertValue='INV';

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
			//$data['content']  =  $this->load->view('view_prodc', $conten, false);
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
		$codigo 	= $do->get('codigo');
		$descrip 	= $do->get('descrip');
		
		$this->db->where('codigo', $codigo);
		$this->db->delete('prodc');
		
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino Codigo: ${codigo}, Descripcion: ${descrip} ID: ${primary} ");
	}

	function instalar(){
		if (!$this->db->table_exists('prodc')) {
			$mSQL="CREATE TABLE `prodc` (
				`codigo` VARCHAR(5) NOT NULL DEFAULT '',
				`descrip` VARCHAR(30) NULL DEFAULT NULL,
				`origen` VARCHAR(3) NOT NULL DEFAULT 'INV' COMMENT '(INV)INVENTARIO, (ACT)ACTIVO',
				`unidad` VARCHAR(3) NULL DEFAULT NULL,
				`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id` TINYINT(3) UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `codigo` (`codigo`) USING BTREE
			)
			COMMENT='Produccion componentes'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('prodc');
		//if(!in_array('<#campo#>',$campos)){ }

		//Tipo de produccion
		$this->datasis->traevalor('TIPOPRODUCCION','Tipo de produccion (ejemplo: cafe');

		//Para cafe
		$tipop = $this->datasis->traevalor('TIPOPRODUCCION','Tipo de produccion (ejemplo: cafe');
		if($tipop=='cafe'){
			$mSQL 	= "SELECT COUNT(*) FROM prodc";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo'] = 'MP';
				$data['descrip']= 'MATERIA PRIMA';
				$data['origen'] = 'INV';
				$data['unidad'] = 'KG';
				$this->db->insert('prodc',$data);

				$data = array();
				$data['codigo'] = 'PP';
				$data['descrip']= 'PRODUCTOS EN PROCESO';
				$data['origen'] = 'INV';
				$data['unidad'] = 'KG';
				$this->db->insert('prodc',$data);

				$data = array();
				$data['codigo'] = 'PT';
				$data['descrip']= 'PRODUCTOS TERMINADOS';
				$data['origen'] = 'INV';
				$data['unidad'] = 'KG';
				$this->db->insert('prodc',$data);

				$data = array();
				$data['codigo'] = 'PS';
				$data['descrip']= 'PRODUCTOS SEMIELABORADOS';
				$data['origen'] = 'INV';
				$data['unidad'] = 'KG';
				$this->db->insert('prodc',$data);

				$data = array();
				$data['codigo'] = 'MAQ';
				$data['descrip']= 'MAQUINARIA';
				$data['origen'] = 'ACT';
				$data['unidad'] = 'HM';
				$this->db->insert('prodc',$data);

				$data = array();
				$data['codigo'] = 'MO';
				$data['descrip']= 'MANO DE OBRA';
				$data['origen'] = 'ACT';
				$data['unidad'] = 'HH';
				$this->db->insert('prodc',$data);

				$data = array();
				$data['codigo'] = 'EMB';
				$data['descrip']= 'EMBALAJE';
				$data['origen'] = 'INV';
				$data['unidad'] = 'KG';
				$this->db->insert('prodc',$data);
			}
		}
	}
}

?>
