<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Moneser extends Controller {
	var $mModulo = 'MONESER';
	var $titp    = 'Seriales de Billetes';
	var $tits    = 'Seriales de Billetes';
	var $url     = 'finanzas/moneser/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'MONESER', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'535','titulo'=>'Seriales de Divisa','mensaje'=>'Seriales de divisas','panel'=>'TESORERIA','ejecutar'=>'finanzas/moneser','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>900,'alto'=>600));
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
		$param['listados']    = $this->datasis->listados('MONESER', 'JQ');
		$param['otros']       = $this->datasis->otros('MONESER', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('moneser', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'moneser', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'moneser', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('moneser', $ngrid, $this->url );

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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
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


		$grid->addField('gestion');
		$grid->label('Gestion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('denomi');
		$grid->label('Denomi');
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


		$grid->addField('serial');
		$grid->label('Serial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('entregado');
		$grid->label('Entregado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('fechaent');
		$grid->label('Fechaent');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('MONESER','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('MONESER','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('MONESER','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('MONESER','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: moneseradd, editfunc: moneseredit, delfunc: moneserdel, viewfunc: monesershow");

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
		$mWHERE = $grid->geneTopWhere('moneser');

		$response   = $grid->getData('moneser', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM moneser WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('moneser', $data);
					echo "Registro Agregado";

					logusu('MONESER',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM moneser WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM moneser WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE moneser SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("moneser", $data);
				logusu('MONESER',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('moneser', $data);
				logusu('MONESER',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM moneser WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM moneser WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM moneser WHERE id=$id ");
				logusu('MONESER',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}


	//******************************************************************
	// Edicion 
	function agrega($gestion){
		$codigo = '';
		$conteo = 0;
		$denomi = '';
		$serial = '';
		$mensaje = $this->input->post('mesaje');

		$gecli   = $this->datasis->damereg('SELECT a.*, b.cliente cod_cli, b.nombre FROM gecli a JOIN scli b ON a.cliente=b.id WHERE a.id='.$this->db->escape($gestion));

		$descrip = '';
		$factura = '';

		if (!empty($_POST)){
			$denomi   = $this->input->post('denomi');
			$serial   = $this->input->post('serial');
			$dbserial = $this->db->escape($serial);
			$guarda   = true;

			if ( empty($serial)){
				$mensaje .= 'Serial Vacio ';
				$guarda = false;
			} else {
				// Revisa si esta repetido en la misma sesion
				$hay  = $this->datasis->dameval('SELECT count(*) FROM moneser WHERE gestion="'.$gestion.'" AND serial='.$dbserial);
				if ( $hay > 0){
					$mensaje .= 'Serial repetido';
					$guarda = false;
				}

				if ( $guarda ){
					$_POST    = array();
					// Si tiene lote lo guarda
					$data = array();
					$data['cliente']  = $gecli['cliente'];
					$data['fecha']    = date('Y-m-d');
					$data['gestion']  = $gestion;
					$data['denomi']   = $denomi;
					$data['serial']   = $serial;
					
					$this->db->insert('moneser',$data);
					$codigo = '';
				}
			}
		}

		$conteo    = $this->datasis->dameval('SELECT COUNT(*) tantos FROM moneser WHERE gestion='.$gestion);
		$monto     = $this->datasis->dameval('SELECT sum(denomi) tantos FROM moneser WHERE gestion='.$gestion);

		$this->rapyd->load('datagrid','fields');
		$grid = new DataGrid("Lista de Art&iacute;culos");

		function elimina($id){
			$rt='<a href="#" onclick="borra('.$id.')">'.img('images/delete.png').'</a>';
			return $rt;
		}
		$grid->use_function('elimina');

		$grid->db->select(array('cliente', 'fecha', 'gestion', 'denomi', 'serial','id'));
		$grid->db->from('moneser a');

		$grid->db->where("a.gestion",$gestion);
		$grid->order_by("denomi");                          

		$script = '';
		$grid->per_page = 50;
		$grid->column('Denominacion',  'denomi',  'align="left"');
		$grid->column('Serial',        'serial',  'align="left"');
		$grid->column('X',  '<elimina><#id#></elimina>','align="center"');
		$grid->build();



		$data['script']  = '
<script>
$(function(){
	$("#serial").focus();
});

function borra(id){
	$.prompt( "<h1>Eliminar entrada?</h1>", {
		buttons: { Eliminar: true, Cancelar: false },
		submit: function(e,v,m,f){
			if(v){
				$.post("'.site_url('finanzas/moneser/quitaser').'/"+id, function(data){
					//alert("Entrada Eliminada");
					window.location.replace("'.site_url('finanzas/moneser/agrega').'/'.$gestion.'");
				});
			}
		}
	})
}
</script>
';

		$data['content']  = '<h1 style="color:green;">Gestion Nro:'.$gestion.'</h1>';
		$data['content'] .= '<div>'.$mensaje.'</div>';

		$data['content'] .= '
		<table style="width:100%;font-size:12px;">
			<tr>
				<td>Fecha:</td>
				<td><b>'.date('d/m/Y').'</b></td>
				<td>Cliente:</td>
				<td>'.$gecli['cod_cli'].'</td>
				<td><b>'.$gecli['nombre'].'</b></td>
			</tr>
		</table>
		';

		$sele[  "1"] = '';
		$sele[  "5"] = '';
		$sele[ "10"] = '';
		$sele[ "20"] = '';
		$sele[ "50"] = '';
		$sele["100"] = '';
		
		$sele[$denomi] = 'selected';


		$data['content'] .= '
		<table style="width:100%;font-size:14px;">
			<tr>
				<td>
					<form action="'.site_url('finanzas/moneser/agrega/'.$gestion).'" method="post" id="df1"><div class="alert"></div>
					<fieldset  style="border: 1px outset #BFBFBF;background: #FFFFFF;">
					<table width="100%">
					<tr>   
						<td class="littletablerowth">Serial</td>
						<td class="littletablerow"  >
							<input type="text" name="serial" value="" id="serial" class="input" size="13" style="background:#F5F6CE;"  />
						</td>
						<td class="littletablerowth" style="width:90px">Denominacion</td>
						<td class="littletablerow"   style="width:80px">
							<select name="denomi" id="denomi" style="width:60px" class="select" title="">
								<option value=  "1" '.$sele["1"].'>1</option>
								<option value=  "5" '.$sele["5"].'>5</option>
								<option value= "10" '.$sele["10"].'>10</option>
								<option value= "20" '.$sele["20"].'>20</option>
								<option value= "50" '.$sele["50"].'>50</option>
								<option value="100" '.$sele["100"].'>100</option>
							</select>
						</td>

						<td class="littletablerowth" style="text-align:right"> </td>
						<td class="littletablerow"></td>
						<td class="littletablerowth">Conteo</td>
						<td class="littletablerow"  >'.$conteo.'</td>
						<td class="littletablerowth" style="text-align:center" colspan="2">Monto <b>'.$monto.'</b> </td>
					</tr>
					</table>
					<input type="submit" value="Guardar">
					</form>
				</td>
			</tr>
		</table>
		';

		$cgrid=$grid->output;

		//$data['content'] .= '<form action="'.site_url('compras/recibe/guarda/').'" method="post">';
		$data['content'] .= $cgrid;
		//$data['content'] .= '<input type="submit" value="Guardar"></form>';
		$data['content'] .= '<button style="float: right;" id="Cancelar" onclick="window.location.href=\''.site_url('compras/recibe').'\'">Regresar</button>';

		$data['title']   = '<h1>Seriales de Divisas</h1>';

		$data['head']  = $this->rapyd->get_head();

		$data['head'] .= styledi('rapyd.css');
		$data['head'] .= styledi('ventanas.css');
		$data['head'] .= style('themes/proteo/proteo.css');
		$data['head'] .= script('jquery-min.js');
		$data['head'] .= script('jquery-migrate-min.js');
		$data['head'] .= script('jquery-ui.custom.min.js');
		$data['head'] .= script('jquery-impromptu.js');
		$data['head'] .= script('jquery.ui.selectmenu.js');
		$data['head'] .= script('i18n/grid.locale-sp.js');
		$data['head'] .= script('jquery.plugin.js');

		$data['head'] .= style('impromptu/default.css');
		$data['head'] .= style('jquery.ui.selectmenu.css');
		$data['head'] .= style('themes/ui.jqgrid.css');

		$this->load->view('view_ventanas', $data);	


		$this->rapyd->load('datagrid','dataform','fields');

		$gestion  = $this->uri->segment(4);
		$cantidad = $this->uri->segment(5);
	
	}


	//******************************************************************
	// Quita Los seriales
	function quitaser(){
		$id       = intval($this->uri->segment($this->uri->total_segments()));
		$dbid     = $this->db->escape($id);

		$this->db->query('DELETE FROM moneser WHERE id='.$dbid);

		echo 'Entrada eliminada '.$id;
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

		$edit = new DataEdit('', 'moneser');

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

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='';
		$edit->cliente->size =7;
		$edit->cliente->maxlength =5;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->gestion = new inputField('Gestion','gestion');
		$edit->gestion->rule='';
		$edit->gestion->size =10;
		$edit->gestion->maxlength =8;

		$edit->denomi = new dropdownField('Denomi','denomi');
		$edit->denomi->option('1',  '1');
		$edit->denomi->option('5',  '5');
		$edit->denomi->option('10', '10');
		$edit->denomi->option('20', '20');
		$edit->denomi->option('50', '50');
		$edit->denomi->option('100','100');
		$edit->denomi->style = 'width:60px';

		$edit->serial = new inputField('Serial','serial');
		$edit->serial->rule='';
		$edit->serial->size =52;
		$edit->serial->maxlength =50;

		$edit->entregado = new inputField('Entregado','entregado');
		$edit->entregado->rule='';
		$edit->entregado->size =52;
		$edit->entregado->maxlength =50;

		$edit->fechaent = new inputField('Fechaent','fechaent');
		$edit->fechaent->rule='';
		$edit->fechaent->size =52;
		$edit->fechaent->maxlength =50;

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
			//$data['content']  =  $this->load->view('view_moneser', $conten, false);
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
		if (!$this->db->table_exists('moneser')) {
			$mSQL="
			CREATE TABLE moneser (
				cliente   VARCHAR(5)  DEFAULT NULL,
				fecha     DATE        DEFAULT NULL,
				gestion   int(11)     DEFAULT NULL,
				denomi    INT(11)     DEFAULT NULL,
				serial    VARCHAR(50) DEFAULT NULL,
				entregado VARCHAR(50) DEFAULT NULL,
				fechaent  DATE        DEFAULT NULL,
				id        INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
			) ENGINE=MyISAM 
			COMMENT='Seriales de billetes'
			";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('moneser');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
