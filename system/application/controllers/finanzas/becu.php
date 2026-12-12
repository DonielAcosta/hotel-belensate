<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Becu extends Controller {
	var $mModulo = 'BECU';
	var $titp    = 'Balances de Bancos';
	var $tits    = 'Balances de Bancos';
	var $url     = 'finanzas/becu/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'BECU', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'533','titulo'=>'Balances del Banco','mensaje'=>'Balances del Banco','panel'=>'TESORERIA','ejecutar'=>'finanzas/becu','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array('id'=>'bcargar', 'img'=>'images/engrana.png', 'alt' => 'Cargar de Archivo',   'label'=>'Cargar de Archivo'));
		$grid->wbotonadd(array('id'=>'bborrar', 'img'=>'images/engrana.png', 'alt' => 'Eliminar Carga',   'label'=>'Eliminar Carga'));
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
		$param['listados']    = $this->datasis->listados('BECU', 'JQ');
		$param['otros']       = $this->datasis->otros('BECU', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('becu', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'becu', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'becu', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('becu', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '
		$("#bcargar").click( function(){
			window.open(\''.site_url($this->url.'/cargar').'\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';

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

		$grid->addField('codbanc');
		$grid->label('Codbanc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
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

		$grid->addField('referencia');
		$grid->label('Referencia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));


		$grid->addField('monto');
		$grid->label('Monto');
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


		$grid->addField('saldo');
		$grid->label('Saldo');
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


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('tiporeg');
		$grid->label('Tipo. Reg');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('BECU','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('BECU','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('BECU','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('BECU','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: becuadd, editfunc: becuedit, delfunc: becudel, viewfunc: becushow");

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
		$mWHERE = $grid->geneTopWhere('becu');

		$response   = $grid->getData('becu', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM becu WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('becu', $data);
					echo "Registro Agregado";

					logusu('BECU',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM becu WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM becu WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE becu SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("becu", $data);
				logusu('BECU',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('becu', $data);
				logusu('BECU',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM becu WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM becu WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM becu WHERE id=$id ");
				logusu('BECU',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'becu');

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

		$edit->codbanc = new inputField('Codbanc','codbanc');
		$edit->codbanc->rule='';
		$edit->codbanc->size =4;
		$edit->codbanc->maxlength =2;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->referencia = new inputField('Referencia','referencia');
		$edit->referencia->rule='';
		$edit->referencia->size =32;
		$edit->referencia->maxlength =30;

		$edit->tipo = new inputField('Tipo','tipo');
		$edit->tipo->rule='';
		$edit->tipo->size =6;
		$edit->tipo->maxlength =30;

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->size =102;
		$edit->descrip->maxlength =100;

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =20;
		$edit->monto->maxlength =18;

		$edit->saldo = new inputField('Saldo','saldo');
		$edit->saldo->rule='numeric';
		$edit->saldo->css_class='inputnum';
		$edit->saldo->size =20;
		$edit->saldo->maxlength =18;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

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
			//$data['content']  =  $this->load->view('view_becu', $conten, false);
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
		$id        = $do->get('id');
		$vinculado  = $this->datasis->dameval("SELECT idgecli FROM becu WHERE id=${id}");
		$dbvinculado= $this->db->escape($vinculado);
		$idcliente	= $this->datasis->dameval("SELECT cliente FROM gecli WHERE id=".$dbvinculado);
		$dbidcliente= $this->db->escape($idcliente);
		$cliente	= $this->datasis->dameval("SELECT nombre FROM scli WHERE id=".$dbidcliente);
		if(is_null($vinculado) || $vinculado=='') {
			return true;
		}else{
			$do->error_message_ar['pre_del']='Este movimimiento ya fue vinculado o conciliado ('.$cliente.')';
			return false;
		}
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
	// Leer archivo desde CSV
	function cargar($origen='N'){
		$this->load->library('path');
		$this->load->helper('html');
		$this->load->model('mpagos');

		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'cargar/'.$origen.'/process');
		$form->title('Importar Archivos');
		$form->explica1  = new containerField('',"<p style='color:blue;background-color:C6DAF6;align:center'>Para cargar un nuevo archivo de data seleccionelo en el el bot&oacute;n Examinar y luego presione enviar.</p>");

		$form->tiporeg = new dropdownField('Registro', 'tiporeg');
		$form->tiporeg->option('Historico','Historico');
		$form->tiporeg->option('Dia','Dia');
		$form->tiporeg->rule = 'required';
		$form->tiporeg->style  ='width:200px;';

		$form->archivo   = new uploadField('Archivo','archvivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'csv|json|text|txt|xlsx';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		//$form->archivo->append('Solo archivos en formato csv');

		$form->banco = new dropdownField('Banco', 'banco');
		$form->banco->option('','Ninguno');
		$form->banco->options('
		SELECT a.codbanc,CONCAT_WS(" ",a.codbanc,TRIM(a.banco),a.numcuent) FROM banc a
		JOIN tban b ON a.tbanco = b.cod_banc 
		WHERE a.tbanco <> "CAJ" AND a.activo ="S" AND a.tipocta = "C" ORDER BY a.codbanc');
		$form->banco->style  ='width:200px;';

		$form->fecha = new DateonlyField('Fecha', 'fecha','d/m/Y');
		$form->fecha->insertValue = date('Y-m-d');
		$form->fecha->rule = 'required';
		$form->fecha->size = 10;
		$form->fecha->calendar=false;

		$form->container = new containerField('ader','Seleccionar año y mes');
		$form->year = new inputField('Año', 'ano');
		$form->year->rule      = 'max_length[8]';
		$form->year->size      = 10;
		$form->year->maxlength = 8;
		$form->year->style  ='width:50px;';

		$form->mes = new dropdownField('Mes', 'mes');
		$form->mes->option('','Ninguno');
		$form->mes->options('
		SELECT mes,CONCAT(\'\',nombre) FROM meses');
		$form->mes->style  ='width:200px;';

		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$arch= '/tmp/'.$form->archivo->upload_data['file_name'];
			$codbanc = $form->banco->newValue;
			$year	 = $form->year->newValue;
			$mes	 = $form->mes->newValue;
			$fecha   = $form->fecha->newValue;
			$tiporeg = $form->tiporeg->newValue;
			$mSQL    = '
				SELECT b.fedo 
				FROM banc a 
				JOIN tban b ON a.tbanco = b.cod_banc 
				WHERE a.codbanc='.$this->db->escape($codbanc);

			$formato = $this->datasis->dameval($mSQL);
			$nomban  = $this->datasis->dameval('SELECT tbanco FROM banc WHERE codbanc='.$this->db->escape($codbanc));

			if ( $formato == 'BANESCO'){
				$this->banesco($codbanc,$arch);

			} elseif ($formato == 'BNC') {
				$arch = str_replace("\t",";",$arch);
				$csv  = $this->csv_to_array( $arch, "\t", 4, '"', array('Fecha','Hora','Referencia','Transac','Tipo','TipoO','Concepto','Debe','Haber','Saldo','RefDos') );
				if($tiporeg=='Dia'){
					foreach($csv AS $row){
						$fecha = array_values($row)[0];
						$valida = "/^\d{2}\/\d{2}\/\d{4}$/";
						if (preg_match($valida, $fecha)) {
							$fecha = substr(human_to_dbdate($fecha),0,10);

							$monto = str_replace(',','.',str_replace('.','',trim($row['Haber'])));
							$debe  = str_replace(',','.',str_replace('.','',trim($row['Debe'])));
							$saldo = str_replace(',','.',str_replace('.','',trim($row['Saldo'])));

							$descrip = array_values($row)[6];
							if ($monto<=0){
								$data = array(
									'codbanc'    => $codbanc,
									'fecha'      => $fecha,
									'referencia' => $row['Referencia'],
									'tipo'       => '',
									'tiporeg'    => $tiporeg,
									'descrip'    => $descrip,
									'monto'      => $debe,
									'saldo'      => $saldo,
									'usuario'    => $this->session->userdata('usuario'),
									'estampa'    => date('Y-m-d H:i:s')
								);
							} elseif ($debe<=0) {
								$data = array(
									'codbanc'    => $codbanc,
									'fecha'      => $fecha,
									'referencia' => $row['Referencia'],
									'tipo'       => '',
									'tiporeg'    => $tiporeg,
									'descrip'    => $descrip,
									'monto'      => $monto,
									'saldo'      => $saldo,
									'usuario'    => $this->session->userdata('usuario'),
									'estampa'    => date('Y-m-d H:i:s')
								);
							}
							$this->db->insert_ignore('becu',$data);
						}else{
							$timestamp = strtotime($fecha);
							$fecha = date('d/m/Y', $timestamp);
							$fecha = substr(human_to_dbdate($fecha),0,10);

							$monto = str_replace(',','.',str_replace('.','',trim($row['Haber'])));
							$debe  = str_replace(',','.',str_replace('.','',trim($row['Debe'])));
							$saldo = str_replace(',','.',str_replace('.','',trim($row['Saldo'])));
							$descrip = array_values($row)[6];

							if($descrip=='DescripciÃ³n' OR $descrip=='Descripción' OR $descrip=='Descripci�n'){
								$descrip = 'descrip';
							}
							if ($monto<=0){
								$data = array(
									'codbanc'    => $codbanc,
									'fecha'      => $fecha,
									'referencia' => $row['Referencia'],
									'tipo'       => '',
									'tiporeg'	 => $tiporeg,
									'descrip'    => $descrip,
									'monto'      => $debe,
									'saldo'      => $saldo,
									'usuario'    => $this->session->userdata('usuario'),
									'estampa'    => date('Y-m-d H:i:s')
								);
							} elseif ($debe<=0) {
								$data = array(
									'codbanc'    => $codbanc,
									'fecha'      => $fecha,
									'referencia' => $row['Referencia'],
									'tipo'       => '',
									'tiporeg'	 => $tiporeg,
									'descrip'    => $descrip,
									'monto'      => $monto,
									'saldo'      => $saldo,
									'usuario'    => $this->session->userdata('usuario'),
									'estampa'    => date('Y-m-d H:i:s')
								);
							}
							$this->db->insert_ignore('becu',$data);
						}
					}
				}elseif($tiporeg=='Historico'){
					foreach($csv AS $row){
						$fecha = array_values($row)[0];
						$fecha = substr(human_to_dbdate($fecha),0,10);
						$monto = str_replace(',','.',str_replace('.','',trim($row['Haber'])));
						$debe  = str_replace(',','.',str_replace('.','',trim($row['Debe'])));
						$saldo = str_replace(',','.',str_replace('.','',trim($row['Saldo'])));
						$descrip =array_values($row)[6];

						if($descrip=='DescripciÃ³n' OR $descrip=='Descripción' OR $descrip=='Descripci�n'){
							$descrip = 'descrip';
						}
						if ($monto<=0){
							$data = array(
								'codbanc'    => $codbanc,
								'fecha'      => $fecha,
								'referencia' => $row['Referencia'],
								'tipo'       => '',
								'tiporeg'	 => $tiporeg,
								'descrip'    => $descrip,
								'monto'      => $debe,
								'saldo'      => $saldo,
								'usuario'    => $this->session->userdata('usuario'),
								'estampa'    => date('Y-m-d H:i:s')
							);
						} elseif ($debe<=0) {
							$data = array(
								'codbanc'    => $codbanc,
								'fecha'      => $fecha,
								'referencia' => $row['Referencia'],
								'tipo'       => '',
								'tiporeg'	 => $tiporeg,
								'descrip'    => $descrip,
								'monto'      => $monto,
								'saldo'      => $saldo,
								'usuario'    => $this->session->userdata('usuario'),
								'estampa'    => date('Y-m-d H:i:s')
							);
						}
						$this->db->insert_ignore('becu',$data);
					}
				}
			}elseif($formato == 'SOFITASA' OR $nomban == 'SOF'){
				$csv = $this->csv_to_array( $arch, ';', 1);
				foreach($csv AS $row){
					$dia = array_values($row)[0];
					if(strlen($dia)<=1){
						$dia = '0'.array_values($row)[0];
					}

					if(strlen($mes)<=1){
						$mes = '0'.$mes;
					}

					//print_r($dia);die();
					$fecha = $year.'/'.$mes.'/'.$dia;
					$monto = str_replace(',','.',str_replace('.','',trim($row['Credito'])));
					$menos = str_replace(',','.',str_replace('.','',trim($row['Debito'])));
					$saldo = str_replace(',','.',str_replace('.','',trim($row['Saldo'])));
					$descrip = array_values($row)[1];

					if ($monto<=0){
						$data = array(
							'codbanc'    => $codbanc,
							'fecha'      => $fecha,
							'referencia' => $row['Referencia'],
							'tipo'       => $row['Operacion'],
							'descrip'    => '',
							'monto'      => '-'.$menos,
							'saldo'      => $saldo,
							'usuario'    => $this->session->userdata('usuario'),
							'estampa'    => date('Y-m-d H:i:s')
						);
					} elseif ($menos<=0) {
						$data = array(
							'codbanc'    => $codbanc,
							'fecha'      => $fecha,
							'referencia' => $row['Referencia'],
							'tipo'       => $row['Operacion'],
							'descrip'    => '',
							'monto'      => $monto,
							'saldo'      => $saldo,
							'usuario'    => $this->session->userdata('usuario'),
							'estampa'    => date('Y-m-d H:i:s')
						);
					}
					$this->db->insert_ignore('becu',$data);
				}
			} elseif($formato == 'TESORO'){
				$pinfo = pathinfo($arch);
				$estampa = date('Y-m-d H:i:s');
				$cana=$error=$c=$err=$f=0; $html='';
				$usuario = $this->session->userdata('usuario');
				if(strtolower($pinfo['extension'])=='xlsx'){
					$hoja = $this->datasis->fprox_numero('npfacxls');
					$this->load->library('Excelreader');
					$this->excelreader->load($arch);
					$sheetNames = $this->excelreader->getSheetNames();

					if(count($sheetNames)>0){
						$sheet = $this->excelreader->getSheet($sheetNames[1]);
						$ddata = $sheet->getData();
						$ff=0;
						foreach($ddata as $row){
							$ff++;
							$fecha = $row[1];
							$menos=$row[5];
							$monto=$row[6];
							$menos = str_replace(',', '', $menos);
							$menos = floatval($menos);
							$monto = str_replace(',', '', $monto);
							$monto = floatval($monto);
							$saldo = '0';
							$descrip = $row[4];

							if($ff > 4){
								if($monto<=0){
									print_r($fecha);die();
									$data = array(
										'codbanc'    => $codbanc,
										'fecha'      => $fecha,
										'referencia' => $row[2],
										'tipo'       => 'bte',
										'descrip'    => $descrip,
										'monto'      => '-'.$menos,
										'usuario'    => $this->session->userdata('usuario'),
										'estampa'    => date('Y-m-d H:i:s')
									);
								} elseif ($menos<=0) {
									$data = array(
										'codbanc'    => $codbanc,
										'fecha'      => $fecha,
										'referencia' => $row[2],
										'tipo'       => 'bte',
										'descrip'    => $descrip,
										'monto'      => $monto,
										'usuario'    => $this->session->userdata('usuario'),
										'estampa'    => date('Y-m-d H:i:s')
									);
								}
								//print_r($data);die();
								$cana++;

								$this->db->insert_ignore('becu',$data);
							}
						}
						return '<h1>Fueron cargados '.$cana.' registros</h1>';
					}
				}else{
					$csv = $this->csv_to_array( $arch, ';', 1);
					foreach($csv AS $row){
						$primer = substr(array_values($row)[0], 0, 1);
						$fecha = array_values($row)[1];
						//fecha viene con formato mal
						if(preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $fecha)){
							// Convertir a formato que se usa
							$fecha = DateTime::createFromFormat('j/n/Y', $fecha)->format('d/m/Y');
							$fecha = substr($fecha,6,4).substr($fecha,3,2).substr($fecha,0,2);
						}else{
							//formato normal
							$fecha = substr($fecha,6,4).substr($fecha,3,2).substr($fecha,0,2);
						}
						// var_dump($fecha);die();
						$monto = str_replace(',','.',str_replace('.','',trim(array_values($row)[6])));
						$menos = str_replace(',','.',str_replace('.','',trim(array_values($row)[5])));
						//$saldo = str_replace(',','.',str_replace('.','',trim($row['Saldo'])));
						$saldo = '0';
						$descrip = array_values($row)[4];

						if($monto<=0){
							$data = array(
								'codbanc'    => $codbanc,
								'fecha'      => $fecha,
								'referencia' => $row['Referencia'],
								'tipo'       => 'bte',
								'descrip'    => $descrip,
								'monto'      => '-'.$menos,
								'saldo'      => $saldo,
								'usuario'    => $this->session->userdata('usuario'),
								'estampa'    => date('Y-m-d H:i:s')
							);
						}elseif($menos<=0){
							$data = array(
								'codbanc'    => $codbanc,
								'fecha'      => $fecha,
								'referencia' => $row['Referencia'],
								'tipo'       => 'bte',
								'descrip'    => $descrip,
								'monto'      => $monto,
								'saldo'      => $saldo,
								'usuario'    => $this->session->userdata('usuario'),
								'estampa'    => date('Y-m-d H:i:s')
							);
						}
						$this->db->insert_ignore('becu',$data);
					}
				}
			}elseif ( $formato == 'MERCANTIL'){
				//$csv = $this->csv_to_array( $arch, ',', 0, '"');
				// txt_to_array($filename, $regex='', $head = 1, $cabeza=array())
				$csv = $this->txt_to_array($arch,'/^\s+(\S+)\s+(\S+)\s+(\S+)\s+(.+?)\s+(-?[\d.,]+)\s*$/',0,['tipo','fecha','numero','descrip','monto']);
				foreach($csv AS $row){
					if(in_array($row['tipo'],['SF','SI'])) continue;
					if($row['tipo'] =='DP') $row['tipo']='NC';
					$fecha = substr(human_to_dbdate($row['fecha']),0,10);
					$monto   = str_replace(',','.',str_replace('.','',$row['monto']));
					//$saldo   = str_replace(',','.',str_replace('.','',$row[8]));

					$data = array(
						'codbanc'    => $codbanc,
						'fecha'      => $fecha,
						'referencia' => $row['numero'],
						'tipo'       => $row['tipo'],
						'descrip'    => $row['descrip'],
						'monto'      => $monto,
						'saldo'      => $monto,
						'usuario'    => $this->session->userdata('usuario'),
						'estampa'    => date('Y-m-d H:i:s')
					);
					$this->db->insert_ignore('becu',$data);
				}
			}elseif ( $formato == 'VENEZUELA') {
				$csv = $this->csv_to_array( $arch, ';', 1, '"', array('Fecha','Referencia','Concepto','Saldo','Monto','Tipo','Rif','Nrocta') );
			
				$insertados = 0;
				$ignorados  = 0;
			
				foreach($csv as $row) {
					$fecha   = $row['Fecha'];
					$fecha   = substr(human_to_dbdate($fecha), 0, 10);
					$monto   = str_replace(',', '.', str_replace('.', '', $row['Monto']));
					$saldo   = str_replace(',', '.', str_replace('.', '', $row['Saldo']));
					$referen = ltrim(trim($row['Referencia']), '0');
					$tipo    = strtolower(trim($row['Tipo']));
			
					if (strpos($tipo, 'nota de cr') === 0 || strpos($tipo, 'dep') === 0) {
						$tipo = 'NC';
					} elseif (strpos($tipo, 'nota de d') === 0) {
						$tipo = 'ND';
					}
			
					$data = array(
						'codbanc'    => $codbanc,
						'tiporeg'    => $tiporeg,
						'fecha'      => $fecha,
						'referencia' => $referen,
						'tipo'       => $tipo,
						'descrip'    => $row['Concepto'],
						'monto'      => $monto,
						'saldo'      => $saldo,
						'usuario'    => $this->session->userdata('usuario'),
						'estampa'    => date('Y-m-d H:i:s')
					);
			
					$hay = $this->datasis->dameval('
						SELECT COUNT(*) hay FROM becu
						WHERE codbanc="'.$data['codbanc'].'" AND
							  referencia="'.$data['referencia'].'" AND
							  monto="'.$data['monto'].'" AND
							  fecha="'.$data['fecha'].'" ');
			
					if ($hay == 0) {
						$this->db->insert_ignore('becu', $data);
						$insertados++;
					} else {
						$ignorados++;
					}
				}
			
				echo "Registros insertados: $insertados<br>";
				echo "Registros ignorados (ya existentes): $ignorados<br>";
			}elseif ( $formato == 'BOD'){
				$csv = $this->json_to_array( $arch);
				$i = 0;
				foreach($csv AS $row){
					if ($i > 0){
						$fecha = substr(human_to_dbdate($row->Fecha),0,10);
						$data = array(
							'codbanc'    => $codbanc,
							'fecha'      => $fecha,
							'referencia' => $row->Referencia,
							'tipo'       => $row->Operacion,
							'descrip'    => $row->Descripcion,
							'monto'      => $row->Monto,
							'saldo'      => $row->Saldo,
							'usuario'    => $this->session->userdata('usuario'),
							'estampa'    => date('Y-m-d H:i:s')
						);
						$hay = $this->datasis->dameval('
							SELECT COUNT(*) hay FROM becu
							WHERE codbanc="'.$data['codbanc'].'" AND
								referencia="'.$data['referencia'].'" AND
								monto='.$data['monto'].' AND
								fecha="'.$data['fecha'].'" ');
						if ( $hay == 0 )
							$this->db->insert_ignore('becu',$data);

					}
					$i++;
				}
			}elseif ( $formato == 'BBVA'){    // PROVINCIAL

				$csv = $this->csv_to_array($arch, ';', 1, '"', array('Fecha', 'Referencia', 'Descripcion', 'Importe', 'Saldo'));
			
				$insertados = 0;
				$omitidos   = 0;
			
				foreach ($csv as $row) {
					$cant = $row['Importe'];
					$fecha = substr(human_to_dbdate($row['Fecha']), 0, 10);
			
					// Asegurar formato decimal válido
					$decimalSeparatorPosition = strrpos($cant, ',');
					if ($decimalSeparatorPosition !== false) {
						$decimalPart = substr($cant, $decimalSeparatorPosition + 1);
						if (strlen($decimalPart) === 1) {
							$cant .= '0';
						}
					}
			
					$cant  = str_replace(array('.', ','), array('', '.'), $cant);
					$monto = (float) $cant;
					$saldo = (float) str_replace(',', '.', str_replace('.', '', $row['Saldo'])) / 100;
			
					$tipo = ($monto >= 0) ? 'NC' : 'ND';
			
					$data = array(
						'codbanc'    => $codbanc,
						'fecha'      => $fecha,
						'referencia' => trim($row['Referencia']),
						'tipo'       => $tipo,
						'descrip'    => $row['Descripcion'],
						'monto'      => $monto,
						'saldo'      => $saldo,
						'usuario'    => $this->session->userdata('usuario'),
						'estampa'    => date('Y-m-d H:i:s')
					);
			
					// Evitar duplicados exactos
					$hay = $this->datasis->dameval('
						SELECT COUNT(*) hay FROM becu
						WHERE codbanc="'.$data['codbanc'].'" AND
							referencia="'.$data['referencia'].'" AND
							monto="'.$data['monto'].'" AND
							fecha="'.$data['fecha'].'" ');
			
					if ( $hay == 0 ){
						$this->db->insert_ignore('becu', $data);
						$insertados++;
					} else {
						$omitidos++;
					}
				}
			
				echo "<p><strong>BBVA Provincial:</strong> $insertados registro(s) insertado(s), $omitidos duplicado(s) omitido(s).</p>";
			} elseif ( $formato == 'BICENTENARIO'){    // BICENTENARIO
				$csv = $this->csv_to_array($arch, ';', 1);
				foreach ($csv as $row) {
					$data = array();
					
					$elementos = array_values($row);
					
					$fechaA     = $elementos[1];
					$debito     = $elementos[5];
					$credito    = $elementos[6];
					$Referencia = $elementos[2];
					$Concepto   = $elementos[4];
					$saldo      = $elementos[7];
					$codigo     = $elementos[3];
					$fecha      = substr(human_to_dbdate($fechaA), 0, 10);
					
					// Limpiar los valores de débito y crédito
					$debito = str_replace(',', '.', $debito);
					$credito = str_replace(',', '.', $credito);
					
					// Convertir a float
					$debito = floatval($debito);
					$credito = floatval($credito);

					if ($codigo == 'ND') {
						$monto = $debito * -1;
					} elseif ($codigo == 'NC' || $codigo == 'DP') {
						$monto = $credito;
					} 

					$data = array(
						'codbanc'    => $codbanc,
						'fecha'      => $fecha,
						'referencia' => $Referencia,
						'tipo'       => $codigo,
						'descrip'    => $Concepto,
						'monto'      => $monto,
						'saldo'      => $saldo,
						'usuario'    => $this->session->userdata('usuario'),
						'estampa'    => date('Y-m-d H:i:s')
					);

					$this->db->insert_ignore('becu', $data);
				}

			} elseif ( $formato == 'BANCAMIGA'){ // BANCAMIGA

				$csv = $this->csv_to_array($arch, ';', 2, '"', array('Referencia','Fecha','Hora','Concepto','Debito','Credito','Saldo'));
			
				$subidos = 0;
				$duplicados = 0;
			
				foreach ($csv as $row) {
					$fecha = substr(human_to_dbdate($row['Fecha']), 0, 10);
			
					$debito  = str_replace(',', '.', str_replace('.', '', $row['Debito']));
					$credito = str_replace(',', '.', str_replace('.', '', $row['Credito']));
			
					$debito  = is_numeric($debito)  ? (float)$debito  : 0;
					$credito = is_numeric($credito) ? (float)$credito : 0;
			
					$monto = $credito - $debito;
			
					$tipo = '';
					if ($credito > 0) {
						$tipo = 'NC';
					} elseif ($debito > 0) {
						$tipo = 'ND';
					}
			
					// Verificar si ya existe el registro
					$this->db->where('referencia', trim($row['Referencia']));
					$this->db->where('fecha', $fecha);
					$this->db->where('monto', $monto);
					$this->db->where('codbanc', $codbanc);
					$existe = $this->db->get('becu')->row();
			
					if (!$existe) {
						$data = array(
							'codbanc'    => $codbanc,
							'fecha'      => $fecha,
							'referencia' => trim($row['Referencia']),
							'tipo'       => $tipo,
							'descrip'    => utf8_decode($row['Concepto']),
							'monto'      => $monto,
							'saldo'      => 0,
							'usuario'    => $this->session->userdata('usuario'),
							'estampa'    => date('Y-m-d H:i:s')
						);
						$this->db->insert('becu', $data);
						$subidos++;
					} else {
						$duplicados++;
					}
				}

				echo "<p><strong>BANCAMIGA:</strong> $subidos registro(s) insertado(s), $duplicados duplicado(s) omitido(s).</p>";
			
			
			} elseif ( $formato == 'ACTIVO'){    // ACTIVO
				$csv = $this->csv_to_array( $arch, ';', 0, '"', array('Fecha','Concepto','Referencia','Tipo','Monto','Saldo'));
				//print_r($csv);die();
				foreach($csv AS $row){
					//$rompe =  explode("-", $row['Fecha']);
					$fecha = substr(human_to_dbdate($row['Fecha']),0,10);

					$monto = str_replace(',','.',str_replace('.','',$row['Monto']));
					$saldo = str_replace(',','.',str_replace('.','',$row['Saldo']));
    	        	$data = array(
						'codbanc'    => $codbanc,
						'fecha'      => $fecha,
						'referencia' => $row['Referencia'],
						'tipo'       => '',
						'descrip'    => utf8_decode($row['Concepto']),
						'monto'      => $monto,
						'saldo'      => $saldo,
						'usuario'    => $this->session->userdata('usuario'),
						'estampa'    => date('Y-m-d H:i:s')
					);
					//print_r($data);die();
					$this->db->insert_ignore('becu',$data);
				}

			} elseif ( $formato == 'BANCARIBE'){ // BANCARIBE

				$csv = $this->csv_to_array($arch, ';', 1, '"', array('Fecha','Referencia','Concepto','Tipo','Monto','nada1','nada2','nada3','nada4'));
			
				$subidos = 0;
				$duplicados = 0;
			
				foreach ($csv as $row) {
					$fecha = substr(human_to_dbdate($row['Fecha']), 0, 10);
			
					$monto = str_replace(',', '.', str_replace('.', '', $row['Monto']));
					$monto = (float) $monto;
			
					$tipo = '';
					if (strtoupper(trim($row['Tipo'])) == 'C') {
						$tipo = 'NC';
					} elseif (strtoupper(trim($row['Tipo'])) == 'D') {
						$tipo = 'ND';
						$monto = -1 * abs($monto); // Asegurar que sea negativo
					}
			
					// Verificar si ya existe el registro
					$this->db->where('referencia', trim($row['Referencia']));
					$this->db->where('fecha', $fecha);
					$this->db->where('monto', $monto);
					$this->db->where('codbanc', $codbanc);
					$existe = $this->db->get('becu')->row();
			
					if (!$existe) {
						$data = array(
							'codbanc'    => $codbanc,
							'fecha'      => $fecha,
							'referencia' => trim($row['Referencia']),
							'tipo'       => $tipo,
							'descrip'    => utf8_decode($row['Concepto']),
							'monto'      => $monto,
							'saldo'      => 0,
							'usuario'    => $this->session->userdata('usuario'),
							'estampa'    => date('Y-m-d H:i:s')
						);
						$this->db->insert('becu', $data);
						$subidos++;
					} else {
						$duplicados++;
					}
				}
			
				echo "<p><strong>BANCARIBE:</strong> $subidos registro(s) insertado(s), $duplicados duplicado(s) omitido(s).</p>";

			} elseif ( $formato == 'BFC'){    // BFC
				$csv = $this->csv_to_array( $arch, ';', 1, '"', array('FechaT','FechaE','Referencia','Descripcion','Monto') );
				//print_r($csv);die();
				foreach($csv AS $row){
					$fecha = substr(human_to_dbdate($row['FechaE']),0,10);
					$data = array(
						'codbanc'    => $codbanc,
						'fecha'      => $fecha,
						'referencia' => $row['Referencia'],
						'tipo'       => '',
						'descrip'    => $row['Descripcion'],
						'monto'      => str_replace(',','.',str_replace('.','',$row['Monto'])),
						'saldo'      => 0.00,
						'usuario'    => $this->session->userdata('usuario'),
						'estampa'    => date('Y-m-d H:i:s')
					);
					$this->db->insert_ignore('becu',$data);
				}
			} elseif ( $formato == 'CARONI'){
				// CARONI
				
				$csv = $this->csv_to_array($arch, ';', 0, '"', array('Descripción', 'Fecha', 'No. de Cheque', 'Código', 'Débito', 'Crédito', 'Saldo'));
				foreach($csv AS $k  => $row){
					if ($k == 0)  continue;

					$fecha = substr(human_to_dbdate($row['Fecha']),0,10);
					$cred  = str_replace(',', '.', str_replace('.', '', $row['Crédito']));
					$debi  = str_replace(',', '.', str_replace('.', '', $row['Débito']));
					$saldo = str_replace(',', '.', str_replace('.', '', $row['Saldo']));
					$tipo  = $row['Código'];
					$descrip = $row['Descripción'];
					$cheque = $row['No. de Cheque'];

					if($cred == ''){
						$data = array(
							'codbanc' => $codbanc,
							'fecha' => $fecha,
							'referencia' => $cheque,
							'tipo' => $tipo,
							'descrip' => $descrip,
							'monto' => $debi,
							'saldo' => $saldo,
							'usuario' => $this->session->userdata('usuario'),
							'estampa' => date('Y-m-d H:i:s')
						);
					} elseif($debi == ''){
						$data = array(
							'codbanc' => $codbanc,
							'fecha' => $fecha,
							'referencia' => $cheque,
							'tipo' => $tipo,
							'descrip' => $descrip,
							'monto' => $cred,
							'saldo' => $saldo,
							'usuario' => $this->session->userdata('usuario'),
							'estampa' => date('Y-m-d H:i:s')
						);
					}
					//print_r($data);die();
					$this->db->insert_ignore('becu', $data);
				}
			} elseif ( $formato == 'BPLAZA'){
				$this->bplaza($codbanc, $arch);
				
			} elseif($formato == 'BANPLUS' OR $nomban == 'BPL'){
				$this->banplus($codbanc, $arch);
				
			} elseif($formato == 'VDC'){
				$this->vdc($codbanc,$arch);
			} 
			$this->db->query('DELETE FROM becu WHERE monto=0');
			$this->mpagos->validarpagos();
		}
		$listaul = '';
		$lista   = '';

		$script = "
<script>
$(function(){
	$('#fecha').datepicker({ dateFormat: 'dd/mm/yy' });

	var banc = $('#banco').val();
	var ano = $('#ano').val();
	var mes = $('#mes').val();

	if($('#banco').val()=='' || $('#banco').val()=='Ninguno' || $('#banco').val()!='04' || $('#banco').val()!=04){
		$('#ano').attr('disabled','disabled');
		$('#mes').attr('disabled','disabled');
	}

$('#banco').change(function (e){
	if($('#banco').val()=='04' || $('#banco').val()==04 || $('#banco').val()=='24' || $('#banco').val()==24 || $('#banco').val()=='23' || $('#banco').val()==23) {
		$('#ano').removeAttr('disabled');
		$('#mes').removeAttr('disabled');
	}else if($('#banco').val()=='' || $('#banco').val()=='Ninguno' || $('#banco').val()!='04' || $('#banco').val()!=04 || $('#banco').val()!='24' || $('#banco').val()!=24 || $('#banco').val()!='23' || $('#banco').val()!=23){
		$('#ano').attr('disabled','disabled');
		$('#mes').attr('disabled','disabled');
	}else {
		$('#ano').attr('disabled','disabled');
		$('#mes').attr('disabled','disabled');
	}
})
})

</script>";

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
		$data['head']   .= style('rapyd.css');
		$data['head']   .= style('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	//
	function banesco($codbanc,$arc){
		$csv = $this->csv_to_array( $arch, ';', 1);
		$insertados = 0;
		$omitidos   = 0;
	
		foreach($csv AS $row){
			$fecha  = array_values($row)[0];
			if( !is_numeric(substr($fecha,0,1))) continue;
	
			$fecha = human_to_dbdate($fecha);
			$descrip = array_values($row)[2];
	
			if($descrip=='DescripciÃ³n' OR $descrip=='Descripción' OR $descrip=='Descripci�n'){
				$descrip = 'descrip';
			}
	
			$monto = str_replace(',', '.', str_replace('.', '', trim($row['Monto'])));
			$monto = floatval($monto);
			$saldo = str_replace(',', '.', str_replace('.', '', trim($row['Saldo'])));

			$referencia = ltrim(trim($row['Referencia']), '0');
	
			$tipo = ($monto >= 0) ? 'NC' : 'ND';
	
			$data = array(
				'codbanc'    => $codbanc,
				'fecha'      => $fecha,						
				'referencia' => $referencia,
				'descrip'    => $descrip,
				'monto'      => $monto,
				'saldo'      => $saldo,
				'tipo'       => $tipo,
				'usuario'    => $this->session->userdata('usuario'),
				'estampa'    => date('Y-m-d H:i:s')
			);
	
			$hay = $this->datasis->dameval('SELECT COUNT(*) hay FROM becu
				WHERE codbanc="'.$data['codbanc'].'" AND referencia="'.$data['referencia'].'" AND monto="'.$data['monto'].'" AND fecha="'.$data['fecha'].'" ');
	
			if ( $hay == 0 ){
				$this->db->insert_ignore('becu', $data);
				$insertados++;
			} else {
				$omitidos++;
			}
		}
		// Mostrar mensaje resumen
		echo "<p><strong>Banesco:</strong> $insertados registro(s) insertado(s), $omitidos duplicado(s) omitido(s).</p>";
	}

	//******************************************************************
	//
	function vdc($codbanc,$arch){
		$encab = ['Fecha','Concepto','Referencia','Cargos','Abonos','Nada'];
		$csv = $this->csv_to_array( $arch, ',', 11,'"',$encab);
		$insertados = 0;
		$omitidos   = 0;

		foreach($csv AS $row){
			$fecha      = $row['Fecha'];
			$fecha      = human_to_dbdate($fecha);
			$descrip    = $row['Concepto'];
			$referencia = ltrim(trim($row['Referencia']), '0');
			$cargos     = floatval($row['Cargos']);
			$abonos     = floatval($row['Abonos']);

			$monto = $abonos-$cargos;
			$saldo = 0;
	
			$tipo = ($monto >= 0) ? 'NC' : 'ND';
	
			$data = array(
				'codbanc'    => $codbanc,
				'fecha'      => $fecha,						
				'referencia' => $referencia,
				'descrip'    => $descrip,
				'monto'      => $monto,
				'saldo'      => $saldo,
				'tipo'       => $tipo,
				'usuario'    => $this->session->userdata('usuario'),
				'estampa'    => date('Y-m-d H:i:s')
			);
	
			$hay = $this->datasis->dameval('SELECT COUNT(*) hay FROM becu
				WHERE codbanc="'.$data['codbanc'].'" AND referencia="'.$data['referencia'].'" AND monto="'.$data['monto'].'" AND fecha="'.$data['fecha'].'" ');
	
			if ( $hay == 0 ){
				$this->db->insert_ignore('becu', $data);
				$insertados++;
			} else {
				$omitidos++;
			}
		}
		// Mostrar mensaje resumen
		echo "<p><strong>Venezolano de Credito:</strong> $insertados registro(s) insertado(s), $omitidos duplicado(s) omitido(s).</p>";
	}


	//******************************************************************
	//
	function bplaza($codbanc,$arch){
		$csv = $this->csv_to_array($arch, ';', 2, '"', array( 'Fecha', 'Referencia','Concepto', 'Cargo','Abono', 'Saldo','Código de Operación','Tipo de Operación','B'));
		$insertados = 0;
		$omitidos   = 0;
		//echo var_dump($csv);	
		//$csv = $this->csv_to_array( $arch, ';', 0);
		//print_r($csv);die();
		foreach($csv AS $k  => $row){
			if ($k <= 0)  continue;
			$fecha = substr(human_to_dbdate($row['Fecha']),0,10);
			$cred  = str_replace(',', '.', str_replace('.', '', $row['Abono']));
			$debi  = str_replace(',', '.', str_replace('.', '', $row['Cargo']));
			$saldo = str_replace(',', '.', str_replace('.', '', $row['Saldo']));
			$tipo  = $row['Código de Operación'];
			$descrip = $row['Concepto'];
			$cheque = $row['Referencia'];
			$tipoo = $row['Tipo de Operación'];
			$data=null;
			if($cred == 0){
				$data = array(
					'codbanc'    => $codbanc,
					'fecha'      => $fecha,
					'referencia' => $cheque,
					'tipo'       => $tipo,
					'tiporeg'    => $tipoo,
					'descrip'    => $descrip,
					'monto'      => $debi,
					'saldo'      => $saldo,
					'usuario'    => $this->session->userdata('usuario'),
					'estampa'    => date('Y-m-d H:i:s')
				);
			} elseif($debi == 0){
				$data = array(
					'codbanc'    => $codbanc,
					'fecha'      => $fecha,
					'referencia' => $cheque,
					'tipo'       => $tipo,
					'tiporeg'    => $tipoo,
					'descrip'    => $descrip,
					'monto'      => $cred,
					'saldo'      => $saldo,
					'usuario'    => $this->session->userdata('usuario'),
					'estampa'    => date('Y-m-d H:i:s')
				);
			}
			if($data ==null) {
				echo "Error en la data :".$k;
				continue;
			}
			$this->db->insert_ignore('becu', $data);
		}
		// Mostrar mensaje resumen
		echo "<p><strong>Venezolano de Credito:</strong> $insertados registro(s) insertado(s), $omitidos duplicado(s) omitido(s).</p>";
	}

	//******************************************************************
	//
	function banplus($codbanc,$arch){
		$csv = $this->csv_to_array( $arch, ';', 0);
		$i   = 0;
		foreach($csv AS $row){
			if($i>1){
				$fecha = substr(human_to_dbdate($row[0]),0,10);
				$monto = str_replace(',','.',str_replace('.','',trim($row[4])));
				$menos = str_replace(',','.',str_replace('.','',trim($row[3])));
				$saldo = str_replace(',','.',str_replace('.','',trim($row[5])));
				$descrip = array_values($row)[2];
				$refe = trim(str_replace("'","",$row[1]));
				if ($monto<=0){
					$data = array(
						'codbanc'    => $codbanc,
						'fecha'      => $fecha,
						'referencia' => $refe,
						'tipo'       => '',
						'descrip'    => $descrip,
						'monto'      => '-'.$menos,
						'saldo'      => $saldo,
						'usuario'    => $this->session->userdata('usuario'),
						'estampa'    => date('Y-m-d H:i:s')
					);
				} elseif ($menos<=0) {
					$data = array(
						'codbanc'    => $codbanc,
						'fecha'      => $fecha,
						'referencia' => $refe,
						'tipo'       => '',
						'descrip'    => $descrip,
						'monto'      => $monto,
						'saldo'      => $saldo,
						'usuario'    => $this->session->userdata('usuario'),
						'estampa'    => date('Y-m-d H:i:s')
					);
				}
				$this->db->insert_ignore('becu',$data);
			}
			$i++;
		}
	
	}
	
	//******************************************************************
	//
	function txt_to_array($filename, $regex='', $head = 1, $cabeza=array()){
		if(!file_exists($filename) || !is_readable($filename)){
			echo 'No leible o no existe '.$filename;
			return FALSE;
		}
		if($regex==''){
			$string = file_get_contents($filename);
			$data   = explode("\n",$string);
			return $data;
		}
		
		$header = NULL;
		$data = [];
		$i = 1;

		if (($handle = fopen($filename, 'r')) !== FALSE) {
			while (($line = fgets($handle)) !== FALSE) {
				if ($head > $i){
					$i++;
					continue;
				}				
				if (preg_match($regex, $line, $row)) {
					unset($row[0]);

					if ($head >= 1){
						if(!$header){
							//Si viene dado
							if(count($cabeza) > 0 ){
								$header = $cabeza;
							}else{
								$header = array_map('trim',$row);
							}
						}else{
							//if(count($header)<>count($row))
								//print_r($header);echo '  header <br>';print_r($row);die('row');
							$data[] = array_combine($header, $row);
						}
					} else {
						//print_r($cabeza);echo 'header <br>';print_r($row);die('row');
						if($cabeza){
							$data[] = array_combine($cabeza, $row);
						}else{
							$data[] = $row;
						}
					}
				}
			}
			fclose($handle);
		}
		return $data;
	}

	//******************************************************************
	//
	function csv_to_array($filename='', $delimiter=';', $head = 1, $enclosure='"', $cabeza=array()){
		if(!file_exists($filename) || !is_readable($filename)){
			echo 'No leible o no existe '.$filename;
			return FALSE;
		}
		
		$header = array();
		$data   = array();
		$i = 1;
		if (($handle = fopen($filename, 'r')) !== FALSE){
			while (($row = fgetcsv($handle, 1000, $delimiter, $enclosure)) !== FALSE)
			{
				if ($head > $i){
					$i++;
					continue;
				}
				if ($head >= 1){
					if(count($header)==0){
						//Si viene dado
						if(count($cabeza) > 0 ){
							$header = $cabeza;
						}else{
							$header = array_map('trim',$row);
						}
					}else{
						if(count($header)<>count($row)){
							//print_r($header);
							//echo '  header <br>';
							//print_r($row);
							//die('row');
							continue;
						}else{
							$data[] = array_combine($header, $row);
						}
					}
				} else {
					if($cabeza){
						$data[] = array_combine($cabeza, $row);
					}else{
						$data[] = $row;
					}
				}
			}
			fclose($handle);
		}
		return $data;
	}

	//******************************************************************
	// Busca el monto de percepcion del igtf de tarjeta
	function actuabanco(){
		$codbanc =  $this->db->escape($this->input->post('banco'));
		if($codbanc!==false){
			$row   = $this->datasis->damerow("SELECT b.fedo FROM banc a JOIN tban b ON a.tbanco = b.cod_banc WHERE a.codbanc=${codbanc}");
			$rt=array();
			//$rt['percepcion']    = $row['percepcion'];
			//$rt['moneda']    = $row['moneda'];
			$rt['nombre']    = $row['fedo'];
		}
		echo json_encode($rt);
		return true;
	}

	//******************************************************************
	//
	function json_to_array($filename){
		if(!file_exists($filename) || !is_readable($filename))
			return FALSE;

		$string = file_get_contents($filename);
		$data   = json_decode($string);
		return $data;
	}

	//******************************************************************
	//
	function instalar(){
		if (!$this->db->table_exists('becu')) {
			$mSQL='
			CREATE TABLE becu (
					codbanc    CHAR(2)       NULL DEFAULT NULL,
					fecha      DATE          NULL DEFAULT NULL,
					referencia VARCHAR(30)   NULL DEFAULT NULL,
					tipo       VARCHAR(3)    NULL DEFAULT NULL,
					tiporeg    VARCHAR(15)   NULL DEFAULT NULL,
					descrip    VARCHAR(100)  NULL DEFAULT NULL,
					monto      DECIMAL(18,2) NULL DEFAULT NULL,
					saldo      DECIMAL(18,2) NULL DEFAULT NULL,
					usuario    VARCHAR(12)   NULL DEFAULT NULL,
					estampa    DATE          NULL DEFAULT NULL,
					idgecli    INT(11)       NULL DEFAULT NULL,
					concilia   INT(11)       NULL DEFAULT NULL,
					numero     VARCHAR(8)    NULL DEFAULT NULL,
					id         INT(11)   NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX unicos (codbanc, fecha, referencia, monto),
				INDEX bancmonto (codbanc, monto),
				INDEX idgecli (idgecli)
			)
			ENGINE=MyISAM';
			$this->db->query($mSQL);
		}
		
		$campos = $this->db->list_fields('becu');
		if(!in_array('numero',$campos)){
			$mSQL='
			ALTER TABLE becu
			ADD COLUMN concilia INT(11)    NULL DEFAULT NULL AFTER idgecli,
			ADD COLUMN numero   VARCHAR(8) NULL DEFAULT NULL AFTER concilia';
			$this->db->simple_query($mSQL);
		}
		
		// Formato de los estados de cuenta en tban
		$campos = $this->db->list_fields('tban');
		if(!in_array('fedo',$campos)){
			$mSQL='ALTER TABLE tban ADD COLUMN fedo VARCHAR(50) NULL DEFAULT NULL COMMENT "Formato de los Edo de Cta para subir" AFTER activo';
			$this->db->query($mSQL);
		}

	}


}

?>
