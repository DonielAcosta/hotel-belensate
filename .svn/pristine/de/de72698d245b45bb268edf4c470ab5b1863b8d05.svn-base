<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Sconcon extends Controller {
	var $mModulo = 'SCONCON';
	var $titp    = 'Conciliacion de Consignaciones';
	var $tits    = 'Conciliacion de Consignaciones';
	var $url     = 'inventario/sconcon/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SCONCON', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'336','titulo'=>'Conciliacion/Consignacion','mensaje'=>'Conciliacion/Consignacion','panel'=>'CONSIGNACIONES','ejecutar'=>'inventario/sconcon','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array('id'=>'bcargar', 'img'=>'assets/default/images/folder_database.png','alt' => 'Cargar de Excel',     'label'=>'Cargar de Excel'));
		$grid->wbotonadd(array('id'=>'bconsig', 'img'=>'images/engrana.png','alt' => 'Enviar Consignacion', 'label'=>'Enviar Consignacion'));
		$grid->wbotonadd(array('id'=>'brecibe', 'img'=>'images/engrana.png','alt' => 'Recibir Coonsignacion', 'label'=>'Recibir consignacion'));
		$grid->wbotonadd(array('id'=>'belimi',  'img'=>'images/delete.png','alt' => 'Eliminar Consignacion', 'label'=>'Eliminar Consignacion'));
		//$grid->wbotonadd(array('id'=>'bordcom', 'img'=>'images/engrana.png','alt' => 'Enviar a Orden de C', 'label'=>'Enviar a Orden de C'));

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'ffact'  , 'title'=>'Convertir en factura'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('SCONCON', 'JQ');
		$param['otros']       = $this->datasis->otros('SCONCON', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('sconcon', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'sconcon', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'sconcon', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('sconcon', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow(          '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		// Cargar de Excel
		$bodyscript .= '
		$("#bcargar").click( function(){
			window.open(\''.site_url('inventario/sconcon/cargar').'\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';

		// Enviar Consignacion
		$bodyscript .= '
		$("#bconsig").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if ( ret.tipo == "P"){
					$.post("'.site_url('inventario/scon/creafromscon').'/"+ret.numero+"/create",
					function(data){
						$("#ffact").html(data);
						$("#ffact").dialog({\'title\':"Consignacion de Salida"});
						$("#ffact").dialog("open");
					});
				}else{
					$.prompt("<h1>Seleccione un registro Pendiente</h1>");
				}
			} else { 
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';

		// Elimina
		$bodyscript .= '
		$("#belimi").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if ( ret.tipo == "P"){
					$.prompt( "<h1>Eliminar consignacion "+ret.numero+"?</h1>", {
						buttons: { Eliminar: true, Cancelar: false },
						submit: function(e,v,m,f){
							if(v){
								$.post("'.site_url('inventario/sconcon/elimina').'/"+ret.numero,
								function(data){ 
									alert(data); 
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								});
							}
						}
					});
				}else{
					$.prompt("<h1>Seleccione un registro Pendiente</h1>");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';

		// Recibe
		$bodyscript .= '
		$("#brecibe").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if ( ret.tipo == "P"){
					$.prompt( "<h1>Recibir Consignacion "+ret.numero+"?</h1>", {
						buttons: { Aceptar: true, Cancelar: false },
						submit: function(e,v,m,f){
							if(v){
								$.post("'.site_url('inventario/sconcon/recibe').'/"+ret.numero,
								function(data){ 
									alert(data); 
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								});
							}
						}
					});
				}else{
					$.prompt("<h1>Seleccione un registro Pendiente</h1>");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';
	
	


		//Convierte Consignacion
		$bodyscript .= '
			$("#ffact").dialog({
				autoOpen: false, height: 550, width: 850, modal: true,
				buttons: {
					"Guardar": function() {
						var bValid = true;
						var murl = $("#df1").attr("action");
						$.ajax({
							type: "POST",
							dataType: "html",
							async: false,
							url: murl,
							data: $("#df1").serialize(),
							success: function(r,s,x){
								try{
									var json = JSON.parse(r);
									if ( json.status == "A" ) {
										$( "#ffact" ).dialog( "close" );
										$("#newapi'.$grid0.'").trigger("reloadGrid");
										return true;
									}else{
										apprise(json.mensaje);
									}
								}catch(e){
									$("#ffact").html(r);
								}
							}
						});
					},
					"Cancelar": function() {
						$("#ffact").html("");
						$( this ).dialog( "close" );
						$("#newapi'.$grid0.'").trigger("reloadGrid");
					}
				},
				close: function() {
					$("#ffact").html("");
				}
			});';



		$bodyscript .= '</script>';

		return $bodyscript;
	}

	// Elimina consignacion
	function elimina($numero){
		$dbnumero = $this->db->escape($numero);
		$this->db->query('DELETE FROM sconcon WHERE numero='.$dbnumero);
		$this->db->query('DELETE FROM sconc   WHERE numero='.$dbnumero);
		echo 'Consignacion numero '.$dbnumero.' Eliminada';
		logusu('SCONCON',"Registro ${numero} ELIMINADO");

	}

	// Recibir consignacion
	function recibe($numero){
		$dbnumero = $this->db->escape($numero);
		$this->db->query('UPDATE sconc SET tipo = "R" WHERE numero='.$dbnumero);
		echo 'Consignacion numero '.$dbnumero.' Recibida';
		//logusu('SCONCON',"Registro ${numero} Recibida");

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
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('proveed');
		$grid->label('Prov');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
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
			'edittype'      => "'text'",
		));

/*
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
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));
*/
		$grid->addField('venta');
		$grid->label('Venta');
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

		$grid->addField('inventa');
		$grid->label('Inventario');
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

		$grid->addField('saldo');
		$grid->label('Saldo/Prv');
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

/*
		$grid->addField('ultimo');
		$grid->label('Ultimo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 90,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));
*/

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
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

		$grid->setOndblClickRow('');   //show/hide navigations buttons
		$grid->setAdd(    false );     //$this->datasis->sidapuede('SCONCON','INCLUIR%' ));
		$grid->setEdit(   false );     //$this->datasis->sidapuede('SCONCON','MODIFICA%'));
		$grid->setDelete( false );    //$this->datasis->sidapuede('SCONCON','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SCONCON','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: sconconadd, editfunc: sconconedit, delfunc: sconcondel, viewfunc: sconconshow");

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
		$mWHERE = $grid->geneTopWhere('sconc');
		$response   = $grid->getData('sconc', array(array()), array(), false, $mWHERE, 'numero', 'DESC' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM sconcon WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('sconcon', $data);
					echo "Registro Agregado";

					logusu('SCONCON',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM sconcon WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM sconcon WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE sconcon SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("sconcon", $data);
				logusu('SCONCON',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('sconcon', $data);
				logusu('SCONCON',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM sconcon WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM sconcon WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM sconcon WHERE id=$id ");
				logusu('SCONCON',"Registro ????? ELIMINADO");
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
			$("#fecha2").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'sconcon');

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
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;
		$edit->numero->readonly = true;

		$edit->proveed = new inputField('Proveed','proveed');
		$edit->proveed->rule='';
		$edit->proveed->size =7;
		$edit->proveed->maxlength =5;
		$edit->proveed->readonly = true;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->readonly = true;

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;
		$edit->codigo->readonly = true;

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =52;
		$edit->descrip->maxlength =50;
		$edit->descrip->readonly = true;

		$edit->ultimo = new inputField('Ultimo','ultimo');
		$edit->ultimo->rule='numeric';
		$edit->ultimo->css_class='inputnum';
		$edit->ultimo->size =19;
		$edit->ultimo->maxlength =17;


		$edit->ultimo = new inputField('Venta','venta');
		$edit->ultimo->rule='numeric';
		$edit->ultimo->css_class='inputnum';
		$edit->ultimo->size =15;
		$edit->ultimo->maxlength =17;


		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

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
			//$data['content']  =  $this->load->view('view_sconcon', $conten, false);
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
		$numero   = $do->get('numero');
		$dbnumero = $this->db->escape($numero);
		$do->error_message_ar['pre_del']='Eliminada la relacion '.$numero;
		echo 'DELETE FROM sconcon WHERE numero='.$dbnumero;
		//$this->db->query('DELETE FROM sconcon WHERE numero='.$dbnumero);
		//$this->db->query('DELETE FROM sconc   WHERE numero='.$dbnumero);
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

		$numero   = $do->get('numero');
		$dbnumero = $this->db->escape($numero);
		$do->error_message_ar['pre_del']='Eliminada la relacion '.$numero;
		echo 'DELETE FROM sconcon WHERE numero='.$dbnumero;
		$this->db->query('DELETE FROM sconcon WHERE numero='.$dbnumero);
		//$this->db->query('DELETE FROM sconc   WHERE numero='.$dbnumero);
		logusu($do->table,"Elimino $this->tits $primary ");

	}

	//******************************************************************
	// Cargar precios desde excel precios en espera
	//
	function cargar(){
		$this->load->library('path');
		$this->load->helper('html');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'cargar/process');
		$form->title('Importar Archivos');
		$form->explica1  = new containerField('',"<p style='color:blue;background-color:C6DAF6;align:center'>Para cargar un nuevo archivo de data seleccionelo en el el bot&oacute;n Examinar y luego presione enviar.</p>");
		$form->container = new containerField('adver','Solo archivos en formato EXCEL, asegurese de que la informaci&oacute;n que desea importar este en la hoja 1.');
		$form->archivo   = new uploadField('Archivo','archivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'xlsx';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		$form->archivo->append('Solo archivos en formato xls/xlsx');

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$arch= '/tmp/'.$form->archivo->upload_data['file_name'];
			$rt=$this->_xlsread($arch,'sinvprec');
			$rti=$repe."<p>${rt}</p>";
		}

		$listaul = '';
		$lista   = '';

		$script = "<script></script>";

		$data['script']  = $script;
		$data['content'] = $rti.$form->output.$listaul;
		$data['title']   = heading('Importaci&oacute;n de data desde archivos');

		$data['head']    = $this->rapyd->get_head();
		$data['head']   .= script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .= phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('jquery.ui.selectmenu.js');
		$data['head']   .= script('jquery-impromptu.js');
		$data['head']   .= style('jquery.ui.selectmenu.css');
		$data['head']   .= style('jquery.timeentry.css');
		$data['head']   .= style('themes/ui.jqgrid.css');
		$data['head']   .= styledi('rapyd.css');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	function _xlsread($arch='',$destino=''){
		$pinfo = pathinfo($arch);
		$estampa = date('Y-m-d H:i:s');
		$numero  = $this->datasis->fprox_numero('nsconcon');
		$cana=$error=$c=$f=0;
		if(strtolower($pinfo['extension'])=='xlsx'){
			$this->load->library('Excelreader');
			$this->excelreader->load($arch);
			$sheetNames = $this->excelreader->getSheetNames();
			if(count($sheetNames)>0){
				$sheet = $this->excelreader->getSheet($sheetNames[1]);
				$ddata = $sheet->getData();
				$sconc = array();
				foreach($ddata as $row){
					if( $row[3] > 0  ){
						$dbcodigo = $this->db->escape($row[0]);
						$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$dbcodigo);
						if ( $esta > 0 ){
							if( $row[5] > 0  ){
								$sinv = $this->datasis->damereg('SELECT * FROM sinv WHERE codigo='.$dbcodigo);
								$data = array();
								$data['numero']  = $numero;
								$data['proveed'] = $row[1];
								$data['fecha']   = $estampa;
								$data['codigo']  = $row[0];
								$data['descrip'] = $sinv['descrip'];
								$data['venta']   = $row[5];
								$data['inventa'] = $row[8];
								$data['saldo']   = $row[9];
								$data['ultimo']  = $row[7];
								if ( isset($data['codprv']))
									$data['codprv']  = $row[10];

								$data['usuario'] = $this->session->userdata('usuario');
								$this->db->insert('sconcon',$data);
								$cana++;
							}
						}
						$f++;
					}
				}
				// Genera el encabezado
				$mSQL = "
				INSERT IGNORE INTO sconc
				SELECT 'P' tipo, sconcon.numero, sconcon.fecha, sconcon.proveed, sprv.nombre,   
						sum(sconcon.venta) venta, sum(sconcon.inventa) inventa,
						sum(sconcon.saldo) saldo, sconcon.ultimo, sconcon.usuario, 0 id 
				FROM sconcon JOIN sprv  ON sconcon.proveed = sprv.proveed
				WHERE sconcon.numero = '${numero}'
				GROUP BY sconcon.numero ";
				$this->db->query($mSQL);
			}
		}
		// POR SI SE COLEO ALGUNO
		$this->db->query('DELETE FROM sconcon WHERE venta=0 AND numero="'.$numero.'"');
		if(file_exists($arch)) unlink($arch);
		if($error>0){
			return 'Hubo algunos errores se generaron centinelas.';
		}else{
			return "<p style='font-size:1.3em'>Fueron cargadas ${cana} precios, Tabla: <b></b>.</p>";
		}
	}

	//******************************************************************
	//
	function instalar(){
		if (!$this->db->table_exists('sconcon')) {
			$mSQL="
				CREATE TABLE sconcon (
						numero   VARCHAR(8)    NOT NULL DEFAULT '',
						proveed  VARCHAR(5)    NOT NULL DEFAULT '',
						fecha    DATETIME          NULL DEFAULT NULL,
						codigo   VARCHAR(15)   NOT NULL DEFAULT '',
						descrip  VARCHAR(50)   NOT NULL DEFAULT '',
						venta    DECIMAL(12,3) NOT NULL DEFAULT '0',
						inventa  DECIMAL(12,3) NOT NULL DEFAULT '0',
						saldo    DECIMAL(12,3) NOT NULL DEFAULT '0',
						ultimo   DECIMAL(17,2) NOT NULL DEFAULT '0',
						usuario  VARCHAR(50)   NOT NULL DEFAULT '0.00',
						id       INT(11)       NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX numero  (numero),
					INDEX codigo  (codigo),
					INDEX proveed (proveed)
				)
				ENGINE=MyISAM
				ROW_FORMAT=FIXED
			";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('sconcon');
		if(!in_array('codprv',$campos)) $this->db->query('ALTER TABLE sconcon ADD COLUMN codprv VARCHAR(15) NULL COMMENT "Codigo Prv"');
	}
}

?>
