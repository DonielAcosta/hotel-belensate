<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Dnoc extends Controller {
	var $mModulo = 'DNOC';
	var $titp    = 'Descuento Nomina de Terceros';
	var $tits    = 'Modulo DNOC';
	var $url     = 'finanzas/dnoc/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'DNOC', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'556','titulo'=>'Descuento Nom Terceros','mensaje'=>'Descuento Nom Terceros','panel'=>'CLIENTES','ejecutar'=>'finanzas/dnoc','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array('id'=>'bcargar', 'img'=>'images/engrana.png', 'alt' => 'Cargar de Archivo',   'label'=>'Leer TXT'));
		$grid->wbotonadd(array('id'=>'bcruzar', 'img'=>'images/engrana.png', 'alt' => 'Cruzar pagos',   'label'=>'Cruzar pagos'));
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
		$param['listados']    = $this->datasis->listados('dnoc', 'JQ');
		$param['otros']       = $this->datasis->otros('dnoc', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('dnoc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'dnoc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'dnoc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('dnoc', $ngrid, $this->url );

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

		$numero = $this->datasis->dameval('SELECT MAX(numero) FROM dnoc ');
		$bodyscript .= '
		$("#bcruzar").click( function(){
			$.prompt("<h1>¿Cruzar cuentas de Nomina de terceros?</h1>Numero de Relacion: <input class=\'input\' type=\'text\' id=\'mnumero\' name=\'mnumero\' value=\''.$numero.'\' maxlengh=\'8\' size=\'8\' autocomplete=\'off\'>",{
			buttons: { Si: 1, No: 2 },
			submit: function(e,v,m,f){
				if(v == 1){
					$.post("'.site_url($this->url.'cruzar').'/"+f.mnumero, function(data){
						$.prompt("<h1>"+data+"</h1>");
					});
				}
			}})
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

		
		$grid->addField('numero');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));
		
		
		
		$grid->addField('cliente');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));

		
		
		
		$grid->addField('nomina');
		$grid->label('Nomina');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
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

		$grid->addField('cedula');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('dnoc','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('dnoc','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('dnoc','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('dnoc','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: dnocadd, editfunc: dnocedit, delfunc: dnocdel, viewfunc: dnocshow");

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
		$mWHERE = $grid->geneTopWhere('dnoc');

		$response   = $grid->getData('dnoc', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM dnoc WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('dnoc', $data);
					echo "Registro Agregado";

					logusu('dnoc',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM dnoc WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM dnoc WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE dnoc SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("dnoc", $data);
				logusu('dnoc',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('dnoc', $data);
				logusu('dnoc',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM dnoc WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM dnoc WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM dnoc WHERE id=$id ");
				logusu('dnoc',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'dnoc');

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

		$edit->cliente = new inputField('cliente','cliente');
		$edit->cliente->rule='';
		$edit->cliente->size =10;
		$edit->cliente->maxlength =2;
		
		
		$edit->nomina = new inputField('nomina','nomina');
		$edit->nomina->rule='';
		$edit->nomina->size =10;
		$edit->nomina->maxlength =2;


		$edit->cedula = new inputField('cedula','cedula');
		$edit->cedula->rule='';
		$edit->cedula->size =32;
		$edit->cedula->maxlength =30;


		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;


		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =20;
		$edit->monto->maxlength =18;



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
			//$data['content']  =  $this->load->view('view_dnoc', $conten, false);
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
		//Elimina toda la nomina
		$numero = $do->get('numero');
		if ( $numero > 0 ){
			$this->db->query('DELETE FROM dnoc WHERE numero='.$this->db->escape($numero));
			$do->error_message_ar['pre_del']='Eliminada relacion Nro. '.$numero;
			logusu($do->table,"Eliminada relacion Nro. ".$numero);
		}
		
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
	// Leer pedido desde CSV
	function cargar($origen='N'){
		$this->load->library('path');
		$this->load->helper('html');
		$path=new Path();
		$path->setPath($this->config->item('uploads_dir'));
		$path->append('/archivos');
		$this->upload_path =$path->getPath().'/';

		$this->rapyd->load('dataform');
		$form = new DataForm($this->url.'cargar/'.$origen.'/process');
		$form->title('Importar Archivos');
		$form->explica1  = new containerField('',"<p style='color:blue;background-color:C6DAF6;align:center'>Para cargar un nuevo archivo de data seleccionelo en el el bot&oacute;n Examinar y luego presione enviar.</p>");
		//$form->container = new containerField('adver','Solo archivos en formato EXCEL, asegurese de que la informaci&oacute;n que desea importar este en la hoja 1.');
		
		$form->archivo   = new uploadField('Archivo','archivo');
		$form->archivo->upload_path   = '';
		$form->archivo->allowed_types = 'csv|json|text|txt';
		$form->archivo->delete_file   = false;
		$form->archivo->upload_root   = '/tmp';
		$form->archivo->rule          = 'required';
		//$form->archivo->append('Solo archivos en formato csv');

		$form->numero = new inputField('','numero');
		$form->numero->type='inputhidden';
		$form->numero->rule='numeric';
		$form->numero->css_class='inputnum';
		$form->numero->size =20;
		$form->numero->maxlength =18;


		$form->submit('btnsubmit','Enviar');
		$form->build_form();

		$rti  = '';
		$repe = '';
		$rt   = '';
		if($form->on_success()){
			$arch= '/tmp/'.$form->archivo->upload_data['file_name'];
			$csv = $this->csv_to_array( $arch, ';', 0, '"', array('cliente','nomina','cedula','monto','fecha') );
				//print_r($csv);die();

				$numero=$this->datasis->dameval("SELECT MAX(numero) from dnoc")+1;
				$numero=str_pad($numero, 6, "0", STR_PAD_LEFT);
				foreach($csv AS $row){
					//$fecha = date("Y-m-d", $row['fecha']);
					//die($fecha);
					$data = array(
						'numero'    => $numero,
						'cliente'    => $row['cliente'],
						'nomina'     => $row['nomina'],
						'cedula'     => $row['cedula'],
						'monto'      => $row['monto'],
						'fecha'      => $row['fecha'],
						'usuario'    => $this->session->userdata('usuario'),
						'estampa'    => date('Y-m-d H:i:s')
					);
					$this->db->insert_ignore('dnoc',$data);
				}
			
			$this->db->query('DELETE FROM dnoc WHERE monto=0');
		
		}
		$listaul = '';
		$lista   = '';

		$script = "
<script>
			$(function(){
				$('#fecha').datepicker({ dateFormat: 'dd/mm/yy' });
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
		$data['head']   .= styledi('rapyd.css');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');
		$data['head']   .= style('impromptu/default.css');

		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Cruza los clientes con la empresa pagadora
	function cruzar($numero){
		//Revisa si tiene que cruzar sobrante
		if(empty($numero)){
			echo 'Numero vacio';
			return;
		}
		$cliente = $this->datasis->dameval('SELECT cliente FROM dnoc WHERE numero="'.$numero.'" LIMIT 1');

		$esta = $this->datasis->dameval('SELECT COUNT(*) FROM smov WHERE tipo_ref="DN" AND num_ref="'.$numero.'" AND cod_cli="'.$cliente.'"');
		if ($esta>0){
			echo 'Relacion ya cargada';
			return;
		}

		$mSQL    = 'SELECT * FROM dnoc WHERE numero="'.$numero.'"';
		$query   = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$monto = 0;
			foreach($query->result_array() AS $row){
				$aplmonto = abs($row['monto']);
				
				$scli     = $this->datasis->damereg('SELECT * FROM scli WHERE rifci="'.$row['cedula'].'"');
				$mnumnc   = 'I'.$this->datasis->fprox_numero('ncint',-1); 
				$transac  = $this->datasis->fprox_numero('ntransa');
				$hora     = date('H:i:s');
				$usuario  = $this->session->userdata('usuario');
				$estampa  = date('Y-m-d');
				$comprob  = $row['nomina'];
				$fecha    = $row['fecha'];
				$monto    += $aplmonto;

				$data=array();
				$data['cod_cli']  = $scli['cliente'];
				$data['nombre']   = $scli['nombre'];;
				$data['tipo_doc'] = 'NC';
				$data['numero']   = $mnumnc;
				$data['fecha']    = $fecha;
				$data['monto']    = $aplmonto;
				$data['impuesto'] = 0;
				$data['abonos']   = $aplmonto;
				$data['vence']    = $fecha;
				$data['tipo_ref'] = '';
				$data['num_ref']  = '';
				$data['observa1'] = 'DESCUENTO POR NOMINA ';
				$data['estampa']  = $estampa;
				$data['hora']     = $hora;
				$data['transac']  = $transac;
				$data['usuario']  = $usuario;
				$data['codigo']   = 'NOCON';
				$data['descrip']  = 'NOTA DE CONTABILIDAD';
				$data['fecdoc']   = $fecha;
				$data['nroriva']  = $comprob;

				$mSQL = $this->db->insert_string('smov', $data);
				$ban=$this->db->query($mSQL);
				
				// Abona
				$this->abonacli($scli['cliente'], $aplmonto, 'NC', $mnumnc, $transac); 
				
			}
			
			// Carga la deuda a la empresa
			$mnumnd = 'I'.$this->datasis->fprox_numero('ndint',-1);
			$scli   = $this->datasis->damereg('SELECT * FROM scli WHERE cliente="'.$cliente.'"');
			
			$data=array();
			$data['cod_cli']  = $cliente;
			$data['nombre']   = $scli['nombre'];;
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $mnumnd;
			$data['fecha']    = $fecha;
			$data['monto']    = $monto;
			$data['impuesto'] = 0;
			$data['abonos']   = 0;
			$data['vence']    = $fecha;
			$data['tipo_ref'] = 'DN';
			$data['num_ref']  = $numero;
			$data['observa1'] = 'DESCUENTO POR NOMINA ';
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$data['transac']  = $transac;
			$data['usuario']  = $usuario;
			$data['codigo']   = 'NOCON';
			$data['descrip']  = 'NOTA DE CONTABILIDAD';
			$data['fecdoc']   = $fecha;
			$data['nroriva']  = $comprob;

			$mSQL = $this->db->insert_string('smov', $data);
			$ban=$this->db->query($mSQL);
			echo 'Cruces efectuados';
		} else {
			echo 'No existe una relacion con ese numero '.$numero;
		}
		//Fin del cruce del sobrante
	}

	//******************************************************************
	//  Abona un monto a efectos 
	function abonacli($cliente, $monto, $tipo_doc, $numabnc, $transac){
		$dbcliente = $this->db->escape($cliente);
		$query = $this->db->query('SELECT id, fecha, tipo_doc, numero, cod_cli, monto, abonos, monto-abonos saldo FROM smov WHERE cod_cli='.$dbcliente.' AND tipo_doc IN ("ND","FC","GI") AND abonos < monto ORDER BY fecha');
		$hora     = date('H:i:s');
		$usuario  = $this->session->userdata('usuario');
		$estampa  = date('Y-m-d');

		if($query->num_rows() > 0){
			$abonado = 0;
			$saldo   = $monto;
			foreach($query->result_array() AS $row){
				$apliccado = 0;
				if( $saldo <= $row['saldo']){
					$this->db->query('UPDATE smov SET abonos=abonos+'.$saldo.' WHERE id='.$row['id']);
					$aplicado = $saldo;
					$saldo    = 0;
				} else {
					$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$row['id']);
					$aplicado = $row['saldo'];
					$saldo -= $row['saldo'];
				}
				$data=array();
				$data['tipoccli'] = $tipo_doc;
				$data['numccli']  = $numabnc;
				$data['cod_cli']  = $cliente;
				$data['tipo_doc'] = $row['tipo_doc'];
				$data['fecha']    = $row['fecha'];
				$data['numero']   = $row['numero'];
				$data['abono']    = $aplicado;
				$data['cambio']   = 0;
				$data['monto']    = $aplicado;
				$data['transac']  = $transac;
				$data['usuario']  = $usuario;
				$data['estampa']  = $estampa;
				$data['hora']     = $hora;
				$data['ppago']    = $data['reten'] = $data['mora'] = 0;

				$mSQL = $this->db->insert_string('itccli', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

				
				
				if ($saldo <= 0) break;
			}
		}
	}

	//******************************************************************
	//
	function csv_to_array($filename='', $delimiter=';', $head = 1, $enclosure='"', $cabeza=array()){
		if(!file_exists($filename) || !is_readable($filename))
			return FALSE;

		$header = NULL;
		$data = array();
		$i = 1;
		if (($handle = fopen($filename, 'r')) !== FALSE){
			while (($row = fgetcsv($handle, 1000, $delimiter, $enclosure)) !== FALSE)
			{
				if ($head > $i){
					$i++;
					continue;
				}
				if ($head >= 1){
					if(!$header){
						//Si viene dado
						if($cabeza){
							$header = $cabeza;
						}else{
							$header = array_map('trim',$row);
						}
					}else{
						$data[] = array_combine($header, $row);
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
		if (!$this->db->table_exists('dnoc')) {
			$mSQL="CREATE TABLE `dnoc` (
			  id       INT(11)       NOT NULL AUTO_INCREMENT,
			  numero   VARCHAR(8)    NULL DEFAULT NULL,
			  nomina   CHAR(8)       DEFAULT NULL,
			  cedula   VARCHAR(13)   DEFAULT NULL,
			  monto    DECIMAL(20,2) DEFAULT NULL,
			  fecha    DATE          DEFAULT NULL,
			  cliente  VARCHAR(5)    DEFAULT NULL,
			  usuario  VARCHAR(12)   NULL DEFAULT NULL,
			  estampa  DATE          NULL DEFAULT NULL,
			  PRIMARY KEY (id) 
			) 
			ENGINE=MyISAM 
			DEFAULT CHARSET=utf8mb4 
			COMMENT='Pagos de deuda a traves de nomina terceros'";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('dnoc');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
