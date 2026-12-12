<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Ordclote extends Controller {
	var $mModulo = 'ORDCLOTE';
	var $titp    = 'Lotes recibidos';
	var $tits    = 'Lotes recibidos';
	var $url     = 'compras/ordclote/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'ORDCLOTE', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'213','titulo'=>'Lotes de mercancia recibida','mensaje'=>'Lotes de mercancia recibida','panel'=>'TRANSACCIONES','ejecutar'=>'compras/ordclote','target'=>'popu','visible'=>'S','pertenece'=>'200','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 900, 600, substr($this->url,0,-1) );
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
			array('id'=>'fedita',  'title'=>'Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('ORDCLOTE', 'JQ');
		$param['otros']       = $this->datasis->otros('ORDCLOTE', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('ordclote', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'ordclote', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'ordclote', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('ordclote', $ngrid, $this->url );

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

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 350,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('lote');
		$grid->label('Lote');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('cantidad');
		$grid->label('Cantidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('precio1');
		$grid->label('Precio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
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
						success: function(data){
							$("#ladicional").html(data);
						}
					});
				}
			}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    false ); //$this->datasis->sidapuede('ORDCLOTE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('ORDCLOTE','MODIFICA%'));
		$grid->setDelete( false ); //$this->datasis->sidapuede('ORDCLOTE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('ORDCLOTE','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: ordcloteadd, editfunc: ordcloteedit, delfunc: ordclotedel, viewfunc: ordcloteshow");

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
		$mWHERE = $grid->geneTopWhere('view_ordclote');

		$response   = $grid->getData('view_ordclote', array(array()), array(), false, $mWHERE, 'numero','DESC' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM ordclote WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('ordclote', $data);
					echo "Registro Agregado";

					logusu('ORDCLOTE',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM ordclote WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM ordclote WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE ordclote SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("ordclote", $data);
				logusu('ORDCLOTE',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('ordclote', $data);
				logusu('ORDCLOTE',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM ordclote WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM ordclote WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM ordclote WHERE id=$id ");
				logusu('ORDCLOTE',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 
	function tabla($id){
		$ordclote = $this->datasis->damereg('SELECT * FROM ordclote WHERE id='.$id);
		$numero = $ordclote['numero'];
		// Busca la orden
		$ordc = $this->datasis->damereg('SELECT fecha, nombre, proveed, almacen FROM ordc WHERE numero='.$this->db->escape($numero));
		if (empty($ordc)){
			$sinv = array('fecha'=>date('Y-m-d'), 'nombre'=>'NO ENCONTRADO', 'proveed'=>'****', 'almacen'=>'****');
		}
		
		$codigo = $ordclote['codigo'];
		// Busca la orden
		$sinv = $this->datasis->damereg('SELECT descrip, existen FROM sinv WHERE codigo='.$this->db->escape($codigo));
		if (empty($sinv)){
			$sinv = array('descrip'=>'<b style="font-size:14px;color:red;">**PRODUCTO ELIMINADO**</b>', 'existen'=>0);
		}

		$msalida = '
			<table width="100%">
				<tr>
					<td class="littletablerowth">Proveedor </td>
					<td class="littletablerow"  >'.$ordc['proveed'].'</td>
				</tr><tr>
					<td class="littletablerowth">Nombre </td>
					<td class="littletablerow"  >'.$ordc['nombre'].'</td>
				</tr>
			</table>
			<br>';

		$msalida .= '
			<table width="100%">
				<tr>
					<td class="littletablerowth" colspan="2"><b>Producto</b></td>
				</tr><tr>
					<td colspan="2">'.$sinv['descrip'].'</td>
				</tr><tr>
					<td  class="littletablerowth">Existencia</td>
					<td style="text-align:rigth;" >'.round($sinv['existen'],0).'</td>
				</tr>
			</table>';

		echo $msalida;
	}

	//******************************************************************
	// Edicion 
	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'ordclote');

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

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->readonly='true';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->factura = new inputField('Factura','factura');
		$edit->factura->readonly='true';
		$edit->factura->size =10;
		$edit->factura->maxlength =8;

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->readonly='true';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->descrip = new inputField('Descripcion','descrip');
		$edit->descrip->rule='';
		$edit->descrip->cols = 35;
		$edit->descrip->rows = 1;


		$edit->cantidad = new inputField('Cantidad','cantidad');
		$edit->cantidad->rule='numeric';
	   	$edit->cantidad->readonly='true';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->size =15;
		$edit->cantidad->maxlength =13;


		$edit->lote = new inputField('Lote','lote');
		$edit->lote->rule='';
		$edit->lote->size =14;
		$edit->lote->maxlength =12;

		//$edit->vence = new dateonlyField('Vence','vence');
		//$edit->vence->rule='chfecha';
		//$edit->vence->calendar=false;
		//$edit->vence->size =10;
		//$edit->vence->maxlength =8;

		$edit->vence = new DateonlyField('Vence', 'vence');
		$edit->vence->insertValue = date('Y-m-d');
		$edit->vence->size = 12;
		$edit->vence->rule ='chfecha';
		$edit->vence->calendar=false;

		$edit->precio = new inputField('Precio','precio');
		$edit->precio->rule='numeric';
	   	$edit->precio->readonly='true';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =19;
		$edit->precio->maxlength =17;

		$edit->factura = new inputField('Factura','factura');
		$edit->factura->rule='';
		$edit->factura->size =14;
		$edit->factura->maxlength =12;
	
	    $edit->usuario= new inputField('Usuario','usuario');
		$edit->usuario->rule='';
		$edit->usuario->size =14;
		$edit->usuario->maxlength =12;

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
			$data['content']  =  $this->load->view('view_ordclote', $conten, false);
		}
	
	}
	function _pre_insert($do){
		// Coloca la fecha al 25
		$vence = $do->get('vence');
		$do->set('vence', substr($vence,0,-2).'25');
		$do->error_message_ar['pre_ins']='';
		return true;
	}

	function _pre_update($do){
		// Coloca la fecha al 25
		$vence = $do->get('vence');
		$do->set('vence', substr($vence,0,-2).'25');
		$do->error_message_ar['pre_upd']='';

		$id= intval($do->get('id'));
		$viejo = $this->datasis->damereg('SELECT * FROM ordclote WHERE id='.$id);
		$sinvl = $this->datasis->dameval('SELECT id FROM lotesinv WHERE codigo="'.$viejo['codigo'].'" AND lote="'.$viejo['lote'].'" AND vence="'.$viejo['vence'].'"');
		// Arregla la tabla de sinvlotes
		if ($sinvl > 0){
			$data = array(
				'codigo' => $do->get('codigo'),
				'lote'   => $do->get('lote')
			);
			$this->db->where('id',$sinvl);
			$this->db->update('lotesinv', $data);
			
		}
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

	//******************************************************************
	function instalar(){
		if (!$this->db->table_exists('ordclote')) {
			$mSQL="
			CREATE TABLE ordclote (
				numero   VARCHAR(8)    NOT NULL DEFAULT '',
				codigo   VARCHAR(15)   NOT NULL DEFAULT '',
				lote     VARCHAR(12)   NOT NULL DEFAULT '',
				vence    DATE          NOT NULL,
				cantidad DECIMAL(13,3) DEFAULT 0.000,
				precio   DECIMAL(17,2) DEFAULT 0.00,
				id       INT(11)       NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id),
			  KEY codigolote (numero, codigo, lote)
			) ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('view_ordclote')){
			$mSQL="
				ALTER ALGORITHM = UNDEFINED 
				DEFINER=`datasis`@`%` 
				SQL SECURITY INVOKER 
				VIEW view_ordclote AS 
				SELECT b.fecha, a.numero, a.codigo,b.descrip, a.lote, a.vence, 
					   a.cantidad, b.precio1, b.factura, a.usuarior,a.id 
				FROM ordclote a 
				JOIN itordc b ON a.numero=b.numero AND a.codigo = b.codigo 
				ORDER BY b.fecha DESC ";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('ordclote');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
