<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Arreglos extends Controller {
	var $mModulo = 'ARREGLOS';
	var $titp    = 'Modulo Arreglo De Movimientos';
	var $tits    = 'Modulo Arreglo De Movimientos';
	var $url     = 'supervisor/arreglos/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'ARREGLOS', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		/*if ( !$this->datasis->iscampo('arreglos','id') ) {
			$this->db->query('ALTER TABLE arreglos DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE arreglos ADD UNIQUE INDEX numero (numero)');
			$this->db->query('ALTER TABLE arreglos ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};*/
		//$this->datasis->creaintramenu(array('modulo'=>'000','titulo'=>'<#titulo#>','mensaje'=>'<#mensaje#>','panel'=>'<#panal#>','ejecutar'=>'<#ejecuta#>','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 1200, 600, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array('id'=>'fpago', 'img'=>'images/snte.png'         ,'alt' => 'Formas de Pago', 'label'=>'Formas de Pago'));
		$devopuede = $this->datasis->sidapuede('ARREGLOS','OTROS()%');
		if($devopuede)$grid->wbotonadd(array('id'=>'fapru', 'img'=>'images/circuloverde.png' ,'alt' => 'Aprobar', 	   'label'=>'Aprobar'));
		$WestPanel = $grid->deploywestp();
		
		/*
		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		* */
		$adic = array(
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('ARREGLOS', 'JQ');
		$param['otros']       = $this->datasis->otros('ARREGLOS', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('arreglos', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'arreglos', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'arreglos', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('arreglos', $ngrid, $this->url );
		
		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		
		//Arreglos en Formas de Pago
		$bodyscript .= '
			$("#fpago").click( function(){
				$.post("'.site_url($this->url.'formasdepago').'",
				function(data){
					$("#fshow").dialog( {height: 480, width: 950, title: "Formas de Pago"} );
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				})
			});';
			
		$bodyscript .= '
			$("#fapru").click( function(){
				var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id){
					var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
					if(ret.status=="P"){
						$.prompt("<h1>Aprobacion De Solicitud</h1>Usuario: <b>"+ret.usuario+"</b><br>Fecha: <b>"+ret.fecha+"</b> <br>Solicitud: <b>"+ret.solicitud+"</b> ",{
						buttons: { Aprobar: 2, Rechazar: 1, Salir: 0},
						submit: function(e,v,m,f){
							if( v == 2 ){
								$.post("'.site_url($this->url.'aprobarfp').'/"+id, function(data){
									alert("Resultado: "+data);
									location.reload();
								});
							}
							if( v == 1 ){
								$.post("'.site_url($this->url.'rechazarfp').'/"+id, function(data){
									alert("Resultado: "+data);
									location.reload();
								});
							}
						}
						});
					}else{
						$.prompt("<h1>La Solicitud Seleccionada No Se Encuentra Pendiente</h1>");
					}
				} else {
					$.prompt("<h1>Por favor Seleccione una Solicitud</h1>");
				}
			});';

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}
	
	//******************************************************************
	//Aprobacion de forma de pago
	//
	function aprobarfp($id){
		$dbid    = $this->db->escape($id);
		$fecha   = $this->db->escape(date('Y-m-d'));
		$hora    = $this->db->escape(date('H:i:s'));
		$usuario = $this->db->escape($this->session->userdata('usuario'));
		$dbquery = $this->datasis->dameval('SELECT query FROM arreglos WHERE id='.$dbid);
		if(!$this->db->simple_query($dbquery)){
			echo 'Ocurrio un error interno, por favor solicite soporte';
		}else{
			echo 'Solicitud aprobada con exito';
			$mSQL = 'UPDATE arreglos SET `status` = "A", usaprueba='.$usuario.', fechaaprueba='.$fecha.', horaaprueba='.$hora.' WHERE id='.$dbid;
			$this->db->query($mSQL);
		}
	}
	
	//******************************************************************
	//Rechazo de forma de pago
	//
	function rechazarfp($id){
		$dbid = $this->db->escape($id);
		$fecha   = $this->db->escape(date('Y-m-d'));
		$hora    = $this->db->escape(date('H:i:s'));
		$usuario = $this->db->escape($this->session->userdata('usuario'));
		$mSQL = 'UPDATE arreglos SET `status` = "R", usaprueba='.$usuario.', fechaaprueba='.$fecha.', horaaprueba='.$hora.' WHERE id='.$dbid;
		if(!$this->db->simple_query($mSQL)){
			echo 'Ocurrio un error interno, por favor solicite soporte';
		}else{
			echo 'Solicitud rechazada con exito';
		}
	}
	
	//******************************************************************
	// Arreglo de Formas de Pago
	//
	function formasdepago(){
		$this->rapyd->load('dataform');

		$edit = new DataForm('supervisor/arreglos');
		$edit->title('Modificacion en Formas de PAgo');
		
		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'FP';
		
		$edit->comenta = new textareaField('Observacion', 'comenta');
		$edit->comenta->rule = 'trim';
		$edit->comenta->cols = 35;
		$edit->comenta->rows =  3;
		$edit->comenta->maxlength =255;
		
		$edit->query = new textareaField('Query', 'query');
		$edit->query->rule = 'trim';
		$edit->query->cols = 35;
		$edit->query->rows =  3;
		$edit->query->maxlength =255;
		
		$edit->build_form();
		
		if($edit->on_success()){
			
			return true;
		}
		
		$conten['form'] =&  $edit;
		$this->load->view('view_arreglos', $conten);
	}
	
	//******************************************************************
	//Arreglo de Formas de Pago
	//
	function fpbusqueda(){
		//Array paso json
		$data  = array();
	
		//Valores
		$rcbtipo     = $this->input->post('tipo');
		$rcbbuscapor = $this->input->post('buscapor');
		$rcbnumero   = $this->db->escape($this->input->post('numero'));
		
		//Hace el query
		if($rcbbuscapor=='numero'){
			if($rcbtipo=='factura'){
				$mSQL = 'SELECT fecha,numero,tipo_doc,tipo,monto,cod_cli,transac FROM sfpa WHERE numero='.$rcbnumero.' AND tipo_doc="FE"';
				$mSQl = 'SELECT COUNT(*) FROM sfpa WHERE numero='.$rcbnumero.' AND tipo_doc="FE"';
			}else{
				$mSQL = 'SELECT fecha,numero,tipo_doc,tipo,monto,cod_cli,transac FROM sfpa WHERE numero='.$rcbnumero.' AND tipo_doc="DE"';
				$mSQl = 'SELECT COUNT(*) FROM sfpa WHERE numero='.$rcbnumero.' AND tipo_doc="DE"';
			}
		}else{
			$mSQL = 'SELECT fecha,numero,tipo_doc,tipo,monto,cod_cli,transac FROM sfpa WHERE transac='.$rcbnumero;
			$mSQl = 'SELECT COUNT(*) FROM sfpa WHERE transac='.$rcbnumero;
		}
		
		$query = $this->db->query($mSQL);
		$result=$query->result();
		
		$conteo = $this->datasis->dameval($mSQl);
		
		//Query para formas de pago
		$mSQL   = 'SELECT tipo FROM tarjeta';
		$sql    = $this->db->query($mSQL);
		$tarjeta=$sql->result();
		
		//Query para bancos
		$mSQL   = 'SELECT codbanc FROM banc WHERE tipocta !="K"';
		$sql    = $this->db->query($mSQL);
		$bancos =$sql->result();
		
		//Valores devueltos
		$data['result']  = $result;
		$data['conteo']  = $conteo;
		$data['tarjeta'] = $tarjeta;
		$data['bancos']  = $bancos;
		echo json_encode($data);
	}
	
	//******************************************************************
	//Guarda la solicitud para forma de pago
	//
	function guardarfp(){
		// Array paso json
		$data = array();
		
		//Valores
		$usuario = $this->db->escape($this->session->userdata('usuario'));
		$transac = $this->db->escape($this->input->post('transac'));
		$numero  = $this->db->escape($this->input->post('numero'));
		$comenta = $this->db->escape($this->input->post('comenta'));
		$estatus = $this->db->escape($this->input->post('estatus'));
		$query   = $this->db->escape($this->input->post('query'));
		$modulo  = $this->db->escape($this->input->post('modulo'));
		$solicita= $this->db->escape($this->input->post('solicita'));
		$fecha   = $this->db->escape(date('Y-m-d'));
		$hora    = $this->db->escape(date('H:i:s'));
		
		//Query
		$mSQL = '
		INSERT INTO arreglos(`usuario`,`fecha`,`hora`,`modulo`,`numero`,`transac`,`comenta`,`status`,`query`,`solicitud`)
		VALUES('.$usuario.','.$fecha.','.$hora.','.$modulo.','.$numero.','.$transac.','.$comenta.','.$estatus.','.$query.','.$solicita.')
		';
		if(!$this->db->simple_query($mSQL)){
			$data['result'] = 'error';
		}else{
			$data['result'] = 'ok';
		}
		
		//Valores devueltos
		echo json_encode($data);
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;
		
		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
			'align'         => "'center'",
		));


		$grid->addField('usuario');
		$grid->label('Solicita');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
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


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
		));

		$grid->addField('solicitud');
		$grid->label('Solicitud');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 300,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('modulo');
		$grid->label('Modulo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('transac');
		$grid->label('Transac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('comenta');
		$grid->label('Comenta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:255, maxlength: 255 }',
		));
		
		$grid->addField('usaprueba');
		$grid->label('US_Aprueba');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('fechaaprueba');
		$grid->label('Fecha_Aprueba');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('horaaprueba');
		$grid->label('Hora_Aprueba');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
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
		
		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.numero !== undefined){
					if(aData.status == "P"){
						$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#107510" });
					}
					if(aData.status == "A"){
						$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#315476" });
					}
					if(aData.status == "R"){
						$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#EC1212" });
					}
				}
			}
		');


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
		$grid->setAdd(    $this->datasis->sidapuede('ARREGLOS','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('ARREGLOS','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('ARREGLOS','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('ARREGLOS','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: arreglosadd, editfunc: arreglosedit, delfunc: arreglosdel, viewfunc: arreglosshow");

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
		$mWHERE = $grid->geneTopWhere('arreglos');

		$response   = $grid->getData('arreglos', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM arreglos WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('arreglos', $data);
					echo "Registro Agregado";

					logusu('ARREGLOS',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM arreglos WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM arreglos WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE arreglos SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("arreglos", $data);
				logusu('ARREGLOS',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('arreglos', $data);
				logusu('ARREGLOS',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM arreglos WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM arreglos WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM arreglos WHERE id=$id ");
				logusu('ARREGLOS',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'arreglos');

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

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->modulo = new inputField('Modulo','modulo');
		$edit->modulo->rule='';
		$edit->modulo->size =22;
		$edit->modulo->maxlength =20;

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =22;
		$edit->numero->maxlength =20;

		$edit->transac = new inputField('Transac','transac');
		$edit->transac->rule='';
		$edit->transac->size =10;
		$edit->transac->maxlength =8;

		$edit->comenta = new inputField('Comenta','comenta');
		$edit->comenta->rule='';
		$edit->comenta->size =257;
		$edit->comenta->maxlength =255;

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
			//$data['content']  =  $this->load->view('view_arreglos', $conten, false);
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
		if (!$this->db->table_exists('arreglos')) {
			$mSQL="
			CREATE TABLE `arreglos` (
			`usuario` CHAR(12) NULL DEFAULT NULL COMMENT 'Codigo del usuario' COLLATE 'utf8mb4_general_ci',
			`fecha` DATE NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de la solicitud',
			`hora` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'Hora de la solicitud',
			`solicitud` CHAR(255) NULL DEFAULT NULL COMMENT 'Solicitud realizada' COLLATE 'utf8mb4_general_ci',
			`modulo` CHAR(20) NULL DEFAULT NULL COMMENT 'Modulo afectado' COLLATE 'utf8mb4_general_ci',
			`numero` CHAR(20) NULL DEFAULT NULL COMMENT 'Numero del movimiento' COLLATE 'utf8mb4_general_ci',
			`transac` CHAR(8) NULL DEFAULT NULL COMMENT 'Transaccion del movimiento' COLLATE 'utf8mb4_general_ci',
			`comenta` CHAR(255) NULL DEFAULT NULL COMMENT 'Comentario de la correccion' COLLATE 'utf8mb4_general_ci',
			`status` CHAR(1) NOT NULL DEFAULT 'P' COMMENT 'Status de la solicitud (Pendiente,Finalizado,Rechazada)' COLLATE 'utf8mb4_general_ci',
			`query` CHAR(255) NULL DEFAULT NULL COMMENT 'Query a ejecutar' COLLATE 'utf8mb4_general_ci',
			`usaprueba` CHAR(12) NULL DEFAULT NULL COMMENT 'Usuario que aprueba' COLLATE 'utf8mb4_general_ci',
			`fechaaprueba` DATE NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de aprobacion',
			`horaaprueba` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'Hora de aprobacion',
			`id` INT(11) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT COMMENT 'ID principal',
			PRIMARY KEY (`id`) USING BTREE,
			INDEX `usuario` (`usuario`) USING BTREE,
			INDEX `fecha` (`fecha`) USING BTREE,
			INDEX `modulo` (`modulo`) USING BTREE,
			INDEX `numero` (`numero`) USING BTREE,
			INDEX `transac` (`transac`) USING BTREE,
			INDEX `status` (`status`) USING BTREE,
			INDEX `usaprueba` (`usaprueba`) USING BTREE,
			INDEX `fechaaprueba` (`fechaaprueba`) USING BTREE,
			FULLTEXT INDEX `comenta` (`comenta`))
			COMMENT='Registro de arreglos realizados por los mismos usuarios'
			COLLATE='utf8mb4_general_ci'
			ENGINE=Aria
			";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('arreglos');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
