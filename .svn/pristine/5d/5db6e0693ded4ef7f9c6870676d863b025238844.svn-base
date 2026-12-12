<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Prodp extends Controller {
	var $mModulo = 'Productos prod';
	var $titp    = 'Productos Para Produccion';
	var $tits    = 'Productos Para Produccion';
	var $url     = 'inventario/prodp/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PRODP', $ventana=0, $this->titp  );
	}

	function index(){
	$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'39F','titulo'=>'Productos Para Produccion','mensaje'=>'Productos Para Produccion','panel'=>'PRODUCCION','ejecutar'=>'inventario/prodp','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>500,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"festa",   "img"=>"images/engrana.png",  "alt" => "Agregar a Estación", "label"=>"Agregar a Estación"));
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
		$param['listados']    = $this->datasis->listados('PRODP', 'JQ');
		$param['otros']       = $this->datasis->otros('PRODP', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('prodp', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'prodp', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'prodp', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('prodp', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '
		$("#festa").click( function(){
			var id  = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret = $("#newapi'.$grid0.'").getRowData(id);
			if (id)	{
				$.post("'.site_url($this->url.'dataeditit/create').'/"+id,
				function(data){
					$("#fedita").dialog( {height: 300, width: 400, title: "Agregar Componentes"} );
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
					$("#producto").prop("readonly", true); 
				})		
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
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
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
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

		
		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('observa');
		$grid->label('Observa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('PRODP','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PRODP','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PRODP','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PRODP','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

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
		
		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.tipo == "E"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#5BDB5B" });
				}else if(aData.tipo =="S"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#FF5454" });
				}else{
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#FFFFFF", background:"#1E90FF" });
				}
			}'
		);

		$grid->setBarOptions("addfunc: prodpadd, editfunc: prodpedit, delfunc: prodpdel, viewfunc: prodpshow");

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
		$mWHERE = $grid->geneTopWhere('prodp');

		$response   = $grid->getData('prodp', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM prodp WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('prodp', $data);
					echo "Registro Agregado";

					logusu('PRODP',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM prodp WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM prodp WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE prodp SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("prodp", $data);
				logusu('PRODP',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('prodp', $data);
				logusu('PRODP',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM prodp WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM prodp WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM prodp WHERE id=$id ");
				logusu('PRODP',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	function tabla(){
		$id       = $this->uri->segment($this->uri->total_segments());
		$dbid     = intval($id);
		if($id==0){ return false; }
		
		$codigo 	= $this->datasis->dameval("SELECT codigo FROM prodp WHERE id=${dbid}");
		$dbcodigo	= $this->db->escape($codigo);
		
		$mSQL = "SELECT estacion,nombre
		FROM itprodp
		WHERE producto=${dbcodigo}";
		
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
	// Agregar items
	//
	function dataeditit($valor,$id){
		$this->rapyd->load('dataedit');

		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'itprodp');
		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;


		$edit->post_process('insert','_post_itinsert');
		$edit->post_process('update','_post_itupdate');
		$edit->post_process('delete','_post_itdelete');
		$edit->pre_process( 'insert','_pre_itinsert' );
		$edit->pre_process( 'update','_pre_itupdate' );
		$edit->pre_process( 'delete','_pre_itdelete' );
		
		$dbid = $this->db->escape($id);
		$edit->producto = new inputField('Producto','producto');
		$edit->producto->rule='max_length[15]|required';
		$edit->producto->size =16;
		$edit->producto->maxlength =15;
		$edit->producto->insertValue = $this->datasis->dameval("SELECT codigo FROM prodp WHERE id=${dbid}");

		$edit->estacion = new dropdownField('Estacion', 'estacion');
		$edit->estacion->rule ='required';
		$edit->estacion->style='width:150px;white-space:nowrap;font-size:7pt;';
		$edit->estacion->option('','Seleccionar');
		$edit->estacion->options('SELECT estacion, CONCAT(estacion,\'-\',nombre) descrip FROM esta ORDER BY id ASC');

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
		}
	}

	function _post_itinsert($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_itupdate($do){
		return true;
	}

	function _post_itdelete($do){
		return true;
	}

	function _pre_itinsert($do){
		$producto 	= $do->get('producto');
		$estacion 	= $do->get('estacion');
		$dbproducto	= $this->db->escape($producto);
		$dbestacion	= $this->db->escape($estacion);

		$mSQL = "SELECT COUNT(*) FROM itprodp WHERE producto=${dbproducto} AND estacion=${dbestacion}";
		$cana = floatval($this->datasis->dameval($mSQL));
		if($cana>0){
			$do->error_message_ar['pre_ins']='Ya existe el producto en la estacion';
			return false;
		}

		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_itupdate($do){
		return true;
	}

	function _pre_itdelete($do){
		return true;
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

		$edit = new DataEdit('', 'prodp');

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
		$edit->codigo->rule='required';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='required';
		$edit->descrip->size =40;
		$edit->descrip->maxlength =45;
		
		$edit->tipo = new dropdownField('Tipo', 'tipo');
		$edit->tipo->style='width:100px;';
		$edit->tipo->rule='required';
		$edit->tipo->option('E' ,'Entrada');
		$edit->tipo->option('S' ,'Salida');
		$edit->tipo->option('A','Ambos');
		$edit->tipo->rule='callback_chtipo';
		
		$edit->observa       = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->cols = 40;
		$edit->observa->rows = 3;
		$edit->observa->rule='';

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
			$data['content']  =  $this->load->view('view_prodp', $conten, false);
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
		if (!$this->db->table_exists('prodp')) {
			$mSQL="CREATE TABLE `prodp` (
			  `codigo` varchar(15) NOT NULL DEFAULT '',
			  `descrip` varchar(45) DEFAULT NULL,
			  `tipo` varchar(1) NOT NULL DEFAULT 'E' COMMENT '(E)entrada (S)salida (A)ambos',
			  `observa` varchar(100) DEFAULT NULL,
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `codigo` (`codigo`),
			  KEY `tipo` (`tipo`)
			) ENGINE=Aria DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci PAGE_CHECKSUM=1 COMMENT='Productos en produccion'";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('prodp');
		//if(!in_array('<#campo#>',$campos)){ }

		if(!$this->db->table_exists('itprodp')){
			$mSQL="CREATE TABLE `itprodp` (
				`producto` VARCHAR(15) NOT NULL DEFAULT '',
				`estacion` VARCHAR(5) NOT NULL DEFAULT '',
				`nombre` VARCHAR(30) NOT NULL DEFAULT '',
				`id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `producto` (`producto`, `estacion`) USING BTREE)
				COMMENT='Detalle Productos para Produccion'
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria";
			$this->db->query($mSQL);
		}
	}
}

?>
