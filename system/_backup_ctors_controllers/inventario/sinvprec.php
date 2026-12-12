<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Sinvprec extends Controller {
	var $mModulo = 'SINVPREC';
	var $titp    = 'CAMBIO DE PRECIOS';
	var $tits    = 'CAMBIO DE PRECIOS';
	var $url     = 'inventario/sinvprec/';

	function Sinvprec(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SINVPREC', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'334','titulo'=>'Cambio de Precios','mensaje'=>'Cambio de Precios','panel'=>'REGISTROS','ejecutar'=>'inventario/sinvprec','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array('id'=>'biniciar',  'img'=>'images/engrana.png'             ,'alt' => 'Iniciae en limpio',   'label'=>'Iniciar en Limpio'));
		$grid->wbotonadd(array('id'=>'bcargar',   'img'=>'images/engrana.png'             ,'alt' => 'Cargar de Excel',   'label'=>'Cargar de Excel'));
		$grid->wbotonadd(array('id'=>'bcalcula',  'img'=>'images/engrana.png'             ,'alt' => 'Calcular',   'label'=>'Calcular Precios'));
		$grid->wbotonadd(array('id'=>'bactua',    'img'=>'images/engrana.png'             ,'alt' => 'Actualizar Inventario',   'label'=>'Actualizar Inventario'));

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
		$param['listados']    = $this->datasis->listados('SINVPREC', 'JQ');
		$param['otros']       = $this->datasis->otros('SINVPREC', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('sinvprec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'sinvprec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'sinvprec', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('sinvprec', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		// Cargar de Excel
		$bodyscript .= '
		$("#bcargar").click( function(){
			window.open(\''.site_url('inventario/sinvprec/cargar').'\', \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
		});';

		// Cambiar iniciar
		$bodyscript .= '
		$("#biniciar").click( function(){
			$.prompt( "<h1>Iniciar el archivo con los precios del inventario:</h1><br/>", {
				buttons: { Iniciar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.ajax({
							url: "'.site_url('inventario/sinvprec/inicia').'",
							complete: function(){ alert("Inicializacion Finalizado") }
						});
					}
				}
			});
		});
		';

		// Recalcular Precios
		$bodyscript .= '
		$("#bcalcula").click( function(){
			$.prompt( "<h1>Recalcular los precios segun los nuevos costos:</h1><br/>", {
				buttons: { Calcular: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.ajax({
							url: "'.site_url('inventario/sinvprec/calcula').'",
							complete: function(){ alert("Inicializacion Finalizado") }
						});
					}
				}
			});
		});
		';

		// Recalcular Precios
		$bodyscript .= '
		$("#bactua").click( function(){
			$.prompt( "<h1>Enviar nuevos costos a el inventario</h1><br/>", {
				buttons: { Enviar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if (v) {
						$.ajax({
							url: "'.site_url('inventario/sinvprec/actua').'",
							complete: function(){ alert("Envio Finalizado") }
						});
					}
				}
			});
		});
		';

		$bodyscript .= '</script>';
		return $bodyscript;
	}

	// Inicia el archivo sinvprec
	function inicia(){
		$mSQL = 'REPLACE INTO sinvprec 
		      (codigo, descrip, fecha,         ultimo, base1, base2, base3, base4, oultimo, obase1,obase2,obase3,obase4, omargen1, omargen2, omargen3, omargen4) 
		SELECT codigo, descrip, now() fecha, 0 ultimo, base1, base2, base3, base4,  ultimo,  base1, base2, base3, base4, margen1, margen2, margen3, margen4
		FROM sinv ';
		$this->db->query($mSQL);
	}

	// Calcula los precios
	function calcula(){
		$mSQL = '
			UPDATE sinvprec a JOIN sinv b ON a.codigo=b.codigo
			SET
				a.base1=ROUND(a.ultimo*100/(100-b.margen1),2),
				a.base2=ROUND(a.ultimo*100/(100-b.margen2),2),
				a.base3=ROUND(a.ultimo*100/(100-b.margen3),2),
				a.base4=ROUND(a.ultimo*100/(100-b.margen4),2)
			WHERE 
			(100-b.margen1)<>0 AND (100-b.margen2)<>0 AND (100-b.margen3)<>0 AND (100-b.margen4)<>0
			AND a.ultimo > 0 
		';
		$this->db->query($mSQL);
	}


	// Calcula los precios
	function actua(){
		$mSQL = '
			UPDATE sinvprec a JOIN sinv b ON a.codigo=b.codigo
			SET b.ultimo = a.ultimo
			WHERE a.ultimo > 0 
		';
		$this->db->query($mSQL);
		$this->datasis->sinvrecalcular('P');
		$this->datasis->sinvredondear();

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
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('ultimo');
		$grid->label('Ultimo');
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


		$grid->addField('base1');
		$grid->label('Base1');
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


		$grid->addField('base2');
		$grid->label('Base2');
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


		$grid->addField('base3');
		$grid->label('Base3');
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


		$grid->addField('base4');
		$grid->label('Base4');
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


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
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

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('SINVPREC','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SINVPREC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SINVPREC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SINVPREC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: sinvprecadd, editfunc: sinvprecedit, delfunc: sinvprecdel, viewfunc: sinvprecshow");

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
		$mWHERE = $grid->geneTopWhere('sinvprec');

		$response   = $grid->getData('sinvprec', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM sinvprec WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('sinvprec', $data);
					echo "Registro Agregado";

					logusu('SINVPREC',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM sinvprec WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM sinvprec WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE sinvprec SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("sinvprec", $data);
				logusu('SINVPREC',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('sinvprec', $data);
				logusu('SINVPREC',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM sinvprec WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM sinvprec WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM sinvprec WHERE id=$id ");
				logusu('SINVPREC',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'sinvprec');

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
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->ultimo = new inputField('Ultimo','ultimo');
		$edit->ultimo->rule='numeric';
		$edit->ultimo->css_class='inputnum';
		$edit->ultimo->size =19;
		$edit->ultimo->maxlength =17;

		$edit->base1 = new inputField('Base1','base1');
		$edit->base1->rule='numeric';
		$edit->base1->css_class='inputnum';
		$edit->base1->size =19;
		$edit->base1->maxlength =17;

		$edit->base2 = new inputField('Base2','base2');
		$edit->base2->rule='numeric';
		$edit->base2->css_class='inputnum';
		$edit->base2->size =19;
		$edit->base2->maxlength =17;

		$edit->base3 = new inputField('Base3','base3');
		$edit->base3->rule='numeric';
		$edit->base3->css_class='inputnum';
		$edit->base3->size =19;
		$edit->base3->maxlength =17;

		$edit->base4 = new inputField('Base4','base4');
		$edit->base4->rule='numeric';
		$edit->base4->css_class='inputnum';
		$edit->base4->size =19;
		$edit->base4->maxlength =17;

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
			//$data['content']  =  $this->load->view('view_sinvprec', $conten, false);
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
		$data['head']   .= style('rapyd.css');
		$data['head']   .= style('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
	}


	function _xlsread($arch='',$destino=''){
		$pinfo = pathinfo($arch);
		$estampa = date('Y-m-d H:i:s');
		$cana=$error=$c=$f=0;
		if(strtolower($pinfo['extension'])=='xlsx'){
			$this->load->library('Excelreader');
			$this->excelreader->load($arch);
			$sheetNames = $this->excelreader->getSheetNames();
			if(count($sheetNames)>0){
				$sheet = $this->excelreader->getSheet($sheetNames[1]);
				$ddata = $sheet->getData();
				foreach($ddata as $row){
					if( $row[3] > 0  ){
						$dbcodigo = $this->db->escape($row[0]);
						$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$dbcodigo);
						if ( $esta > 0 ){
							$mSQL = 'UPDATE sinvprec SET ultimo='.$row[3].' WHERE  codigo='.$dbcodigo;
							$ban = $this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'sinvprec'); $error++; }
							$cana++;
						}
						$f++;
					}
				}
			}
		}else{
			$this->load->library('Spreadsheet_Excel_Reader');
			$this->spreadsheet_excel_reader->setOutputEncoding('CP1251');
			$this->spreadsheet_excel_reader->read($arch);
			foreach($this->spreadsheet_excel_reader->sheets[0]['cells'] as $row){
				foreach($ddata as $row){
					if( $row[9] > 0  ){
						$esta = $this->datasis->dameval('SELECT COUNT(*) FROM sinv WHERE codigo='.$this->db->escape($row[0]));
						if ( $esta > 0 ){
							$data = array(
							'fecha'    => $fecha,  //date('Y-m-d',($row[4] - 25568) * 86400),
							'cliente'  => $cod_cli,
							'codigo'   => $row[0],
							'cantidad' => $row[9], 
							'estampa'  => date('Y-m-d')
							);
							$mSQL = $this->db->insert_string('impedido', $data);

							$ban = $this->db->simple_query($mSQL);
							if(!$ban){ memowrite($mSQL,'impedido'); $error++; }
							$cana++;
						}
						$f++;
					}
				}
				$cana++;
				$f++;
			}
		}
		if(file_exists($arch)) unlink($arch);
		if($error>0){
			return 'Hubo algunos errores se generaron centinelas.';
		}else{
			//$this->gpfac( $cod_cli, $fecha );
			return "<p style='font-size:1.3em'>Fueron cargadas ${cana} precios, Tabla: <b></b>.</p>";
		}
	}

	function instalar(){
		if (!$this->db->table_exists('sinvprec')) {
			$mSQL="
			CREATE TABLE sinvprec (
				codigo   VARCHAR(15)   NOT NULL DEFAULT '',
				descrip  VARCHAR(50)   NOT NULL DEFAULT '',
				fecha    DATETIME      NULL,
				ultimo   DECIMAL(17,2) NOT NULL DEFAULT '0',
				base1    DECIMAL(17,2) NOT NULL DEFAULT '0',
				base2    DECIMAL(17,2) NOT NULL DEFAULT '0',
				base3    DECIMAL(17,2) NOT NULL DEFAULT '0',
				base4    DECIMAL(17,2) NOT NULL DEFAULT '0',
				usuario  VARCHAR(50)   NOT NULL DEFAULT '0.00',
				oultimo  DECIMAL(17,2) NOT NULL DEFAULT '0',
				obase1   DECIMAL(17,2) NOT NULL DEFAULT '0',
				obase2   DECIMAL(17,2) NOT NULL DEFAULT '0',
				obase3   DECIMAL(17,2) NOT NULL DEFAULT '0',
				obase4   DECIMAL(17,2) NOT NULL DEFAULT '0',
				omargen1 DECIMAL(17,2) NOT NULL DEFAULT '0',
				omargen2 DECIMAL(17,2) NOT NULL DEFAULT '0',
				omargen3 DECIMAL(17,2) NOT NULL DEFAULT '0',
				omargen4 DECIMAL(17,2) NOT NULL DEFAULT '0',
				id       INT(11)       NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX codigo (codigo)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			ROW_FORMAT=FIXED";

			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('sinvprec');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
