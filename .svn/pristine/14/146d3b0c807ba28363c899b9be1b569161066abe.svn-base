<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Fidepers extends Controller {
	var $mModulo = 'FIDEPERS';
	var $titp    = 'Fideicomisos del personal';
	var $tits    = 'Fideicomisos del personal';
	var $url     = 'nomina/fidepers/';
	var $cols    = array();

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre('FIDEPERS', $ventana=0, $this->titp);

		$mSQL='SHOW FULL COLUMNS FROM fidepers';
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$key = trim($row->Field);
			if(in_array($key,array('observa','manual','formula','monto','corte','tipo','codigo','id','nombre','estampa','usuario'))) continue;
			$comment=(empty($row->Comment))? ucfirst($row->Field) : ucfirst(trim($row->Comment));
			$comment=(preg_match('//u', $comment)? $comment : utf8_encode($comment));
			$this->cols[$key] = $comment;
		}

	}

	function index(){
		$this->instalar();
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
		if($this->datasis->sidapuede('FIDEPERS','INCLUIR%')){
			$grid->wbotonadd(array('id'=>'bgenerar',   'img'=>'images/engrana.png',  'alt' => 'Generar', 'label'=>'Generar'));
		}
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro'),
			array('id'=>'foper' ,  'title'=>'Operaciones con fideicomisos')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('FIDEPERS', 'JQ');
		$param['otros']       = $this->datasis->otros('FIDEPERS', 'JQ');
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
	function bodyscript($grid0){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('fidepers', $ngrid, $this->url);
		$bodyscript .= $this->jqdatagrid->bsadd( 'fidepers', $ngrid, $this->url);
		$bodyscript .= $this->jqdatagrid->bsdel( 'fidepers', $ngrid, $this->url);
		$bodyscript .= $this->jqdatagrid->bsedit('fidepers', $ngrid, $this->url);

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '550' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '
		$("#bgenerar").click(function(){
			$.post("'.site_url($this->url.'generar').'/", function(data){
				$("#foper").html(data);
				$("#foper").dialog("open");
			});
		});';

		$bodyscript .= '
		$("#foper").dialog({
			autoOpen: false, height: 300, width: 490, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");

					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if(json.status=="A" || json.status=="C"){
									apprise(json.mensaje);
									$("#foper").html("");
									$("#foper").dialog("close");
									$("'.$ngrid.'").trigger("reloadGrid",[{current:true}]);
								}else{
									$(".alert").html(json.mensaje);
								}
							}catch(e){
								$("#foper").html(r);
								$("#foper").dialog("open");
							}
						}
					})},
				"Cancelar": function(){
					$("#foper").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#foper").html("");
			}
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'     => "'center'",
			'frozen'    => 'true',
			'width'     => 40,
			'editable'  => 'false',
			'search'    => 'false',
			'hidden'    => 'true'
		));


		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 55,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 190,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('corte');
		$grid->label('F.Corte');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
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
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		foreach($this->cols as $key=>$comment){
			$grid->addField($key);
			$grid->label($comment);
			$grid->params(array(
				'search'        => 'true',
				'editable'      => $editar,
				'align'         => "'right'",
				'edittype'      => "'text'",
				'width'         => 100,
				'editrules'     => '{required:true}',
				'editoptions'   => '{size:8, maxlength: 10, dataInit: function (elem){ $(elem).numeric(); }}',
				'formatter'     => "'number'",
				'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2}'
			));
		}


		$grid->addField('observa');
		$grid->label('Observaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('manual');
		$grid->label('Manual');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('formula');
		$grid->label('F&oacute;rmula');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => 'false',
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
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

		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight('290');
		$grid->setHeight('$("#RightPane").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				if(aData.tipo == "R"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#FF5454"},{title:"Retiro"});
				}else if(aData.tipo == "A"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#5BDB5B"},{title:"Acreditaci&oacute;n"});
				}

				if(aData.manual == "S"){
					$(this).jqGrid( "setCell", rid, "codigo","", {color:"#000000", background:"#FFBB00"},{title:"Registro Manual"});
				}
				$(this).jqGrid( "setCell", rid, "monto","", {background:\'#E4E4E4\',\'font-weight\':\'bold\'});
			}'
		);

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('FIDEPERS','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('FIDEPERS','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('FIDEPERS','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('FIDEPERS','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: fidepersadd, editfunc: fidepersedit, delfunc: fidepersdel, viewfunc: fidepersshow');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('fidepers');

		$response   = $grid->getData('fidepers', array(array()), array(), false, $mWHERE );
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
		$mcodp  = 'codigo';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){

		}elseif($oper == 'edit'){


		}elseif($oper == 'del'){

		}
	}

	//******************************************************************
	// Edicion

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '$(function(){
			$("#corte").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$edit = new DataEdit('', 'fidepers');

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

		$edit->codigo = new dropdownField('C&oacute;digo','codigo');
		$edit->codigo->option( '', 'Seleccionar' );
		$edit->codigo->options("SELECT codigo, CONCAT_WS(' ',TRIM(nombre), TRIM(apellido)) AS v FROM pers WHERE status<>'R' ORDER BY v");
		$edit->codigo->rule='required|existepers';

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->option( '', 'Seleccionar' );
		$edit->tipo->option( 'A', 'Acreditacion' );
		$edit->tipo->option( 'R', 'Retiro' );
		$edit->tipo->style = 'width:150px';
		$edit->tipo->rule='required|enum[A,R]';


		$edit->corte = new dateonlyField('Corte','corte');
		$edit->corte->rule='chfecha';
		$edit->corte->calendar=false;
		$edit->corte->size =10;
		$edit->corte->maxlength =8;


		foreach($this->cols as $key=>$comment){
			$edit->$key = new inputField($comment,$key);
			$edit->$key->rule='numeric';
			$edit->$key->css_class='inputnum';
			$edit->$key->size =20;
			$edit->$key->maxlength =18;
			$edit->$key->when = array('show');
		}

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='numeric|required|mayorcero';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =20;
		$edit->monto->maxlength =18;

		$edit->observa = new textareaField('Observaci&oacute;n','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 60;
		$edit->observa->rows = 4;

		//$edit->formula = new textareaField('Formula','formula');
		//$edit->formula->rule='';
		//$edit->formula->cols = 70;
		//$edit->formula->rows = 4;
		//$edit->formula->when = array('show');

		$edit->estampa = new autoUpdateField('estampa' ,date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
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
		}
	}

	function _pre_insert($do){
		$codigo   = $do->get('codigo');
		$tipo     = $do->get('tipo');
		$corte    = $do->get('corte');
		$dbcorte  = $this->db->escape($corte);
		$dbcodigo = $this->db->escape($codigo);

		$dt1 = DateTime::createFromFormat('Ymd',$corte);
		$dt2 = new DateTime('NOW');

		if($dt1>$dt2){
			$do->error_message_ar['pre_ins']='No puede colocar fecha futura';
			return false;
		}

		$nombre = $this->datasis->dameval("SELECT CONCAT_WS(', ',apellido, nombre) AS nombre FROM pers WHERE codigo=${dbcodigo}");
		if($tipo!='R'){
			$mes = $dt1->format('n');
			$ani = $dt1->format('Y');

			$ingreso = $this->datasis->dameval("SELECT ingreso FROM pers WHERE codigo=${dbcodigo}");
			if(empty($ingreso)){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='El trabajador debe tener una fecha de ingreso ';
				return false;
			}
			$arr_fecha = explode('-',$ingreso);

			$nfecha = date('Y-m-d', mktime(0, 0, 0, $mes, intval($arr_fecha[2])-1, $ani));
			$do->set('corte',$nfecha);
		}else{
			$cana = $this->datasis->dameval("SELECT COUNT(*) AS v FROM fidepers WHERE codigo=${dbcodigo} AND corte>${dbcorte}");
			$cana = intval($cana);
			if($cana>0){
				$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='No puede hacer un retiro intercalado entre 2 acreditaciones';
				return true;
			}
		}
		$do->set('manual','S');
		$do->set('nombre',$nombre);

		return true;
	}

	function _pre_update($do){
		$rt = $this->_pre_insert($do);
		if(!$rt) return false;

		return true;
	}

	function _pre_delete($do){
		$do->error_message_ar['pre_del']='';
		return false;
	}

	function _post_insert($do){
		$codigo = $do->get('codigo');
		$monto  = $do->get('monto');
		$corte  = $do->get('corte');
		$primary =implode(',',$do->pk);
		logusu('fidepers',"Fideicomiso ${primary} AGREGADO, Codigo: ${codigo}, Monto: ${monto}, Corte: ${corte}");
	}

	function _post_update($do){
		$codigo = $do->get('codigo');
		$monto  = $do->get('monto');
		$corte  = $do->get('corte');
		$primary =implode(',',$do->pk);
		logusu('fidepers',"Fideicomiso ${primary} MODIFICADO, Codigo: ${codigo}, Monto: ${monto}, Corte: ${corte}");
	}

	function _post_delete($do){
		$codigo = $do->get('codigo');
		$monto  = $do->get('monto');
		$corte  = $do->get('corte');
		$primary =implode(',',$do->pk);
		logusu('fidepers',"Fideicomiso ${primary} ELIMINADO, Codigo: ${codigo}, Monto: ${monto}, Corte: ${corte}");
	}

	function chinicial($val){
		$remplaza = $this->input->post('remplaza');
		if($remplaza=='S' && empty($val)){
			$this->validation->set_message('chinicial', 'Debe colocar una fecha inicial');
			return false;
		}elseif($remplaza=='S'){
			$rt=$this->validation->chfecha($val);
			if(!$rt){
				$this->validation->set_message('chinicial', 'Debe colocar una fecha inicial valida');
				return false;
			}
		}
		return true;
	}

	function generar(){
		$this->rapyd->load('dataform');

		$arr_cont=$arr_nont=array();
		$mSQL = "SELECT TRIM(a.codigo) AS cod,TRIM(a.contrato) AS cont, TRIM(b.nombre) AS nom FROM pers AS a JOIN noco AS b ON a.contrato=b.codigo  WHERE a.status<>'R' ORDER BY contrato";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$arr_cont[$row->cont][]=$row->cod;
			if(!isset($arr_nont[$row->cont])){
				$nom = (preg_match('//u', $row->nom)? $row->nom : utf8_encode($row->nom));
				$arr_nont[$row->cont] = anchor('#', $nom, 'title="Seleccionar todos los trabajadores de este contrato" onclick="selcont(\''.$row->cont.'\');return false;"');
			}
		}
		$jcont = json_encode($arr_cont);
		$conts = implode(', ', $arr_nont);

		$script= '
		var jcont = '.$jcont.';
		$(function(){
			$("#fechad").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechah").datepicker({dateFormat:"dd/mm/yy"});
			$("#remplaza").change(function (){
				if($("#remplaza").is(":checked")){
					$("#tr_fechad").show();
				}else{
					$("#tr_fechad").hide();
				}
			});
			$("#remplaza").change();
		});

		function selcont(ind){
			if(jcont.hasOwnProperty(ind)){
				$("select[name^=pers]").val(jcont[ind]);
			}
		}';

		$form = new DataForm($this->url.'generar/process');
		$form->script($script);

		$form->codigo = new dropdownField('Trabajador','pers[]');
		//$form->codigo->option( '', 'Todos' );
		$form->codigo->options("SELECT codigo, CONCAT_WS(' ',TRIM(nombre), TRIM(apellido)) AS v FROM pers WHERE status<>'R' ORDER BY v");
		$form->codigo->multiple = true;
		//$form->codigo->rule='required|existepers';

		$form->container = new containerField('selcont',$conts);

		$form->remplaza = new checkboxField('Reemplazar', 'remplaza', 'S','N');
		$form->remplaza->append('Remplaza los fideicomidos ya guardados');
		$form->remplaza->insertValue='N';
		$form->remplaza->rule='enum[S,N]';

		$form->fechad = new dateonlyField('Fecha inicia', 'fechad','d/m/Y');
		$form->fechah = new dateonlyField('Fecha final' , 'fechah','d/m/Y');
		$form->fechad->insertValue = date('Y-m-d',mktime(0, 0, 0, date('n')-1, 1));
		$form->fechah->insertValue = date('Y-m-d',mktime(0, 0, 0, date('n')  , 0));
		$form->fechad->dbformat = $form->fechah->dbformat = 'Y-m-d';
		$form->fechad->calendar = $form->fechah->calendar = false;
		$form->fechah->size  = $form->fechad->size = 12;

		$form->fechah->rule  = 'required|chfecha';
		$form->fechad->rule  = 'condi_required|callback_chinicial';

		$form->build_form();

		if($form->on_success() && $this->datasis->sidapuede('FIDEPERS','INCLUIR%')){
			$mCONTRATO = 'FIDEI';
			$idfecha   = ($form->remplaza->newValue=='S')? $form->fechad->newValue:0;
			$ihfecha   = $form->fechah->newValue;

			//$arr_pers  = array('00001');
			$arr_pers  = $this->input->post('pers');
			$rt = $this->_generar($mCONTRATO,$idfecha,$ihfecha,$arr_pers);

			if($rt['error']==0 && $rt['adver']==0){
				logusu('fidepers',"Fideicoisos calculados, Corte: ${ihfecha}, Inicio: ${idfecha}, Codigo: ".implode(', ',$arr_pers));
				$rt=array(
						'status' =>'A',
						'mensaje'=>'Fideicomisos calculados',
						'pk'     =>null
					);
			}elseif($rt['adver']>0){
				$rt=array(
						'status' =>'C',
						'mensaje'=>$rt['msj'],
						'pk'     =>null
					);
			}else{
				$rt=array(
						'status' =>'B',
						'mensaje'=>$rt['msj'],
						'pk'     =>null
					);
			}
			echo json_encode($rt);
		}

		if($form->on_error()){
			$rt=array(
				'status' =>'B',
				'mensaje'=>$form->error_string,
				'pk'     =>null
			);
			echo json_encode($rt);
			//return false;
		}

		if($form->on_show()){
			echo $form->output;
		}
	}


	function _generar($mCONTRATO,$idfecha,$ihfecha,$arr_pers){
		$this->load->library('pnomina');

		$fideiscript="
		VDIAGARA     = IF(XINTFDESDE<20120501,TABUSCA('garanant'),TABUSCA('garanvig'))
		VDANTIGUEDAD = TABUSCA('dadicional')
		VDUTILIDADES = TABUSCA('utilidades')
		VDVACACIONES = IF(XINTFDESDE<20120501,TABUSCA('vacaant'),TABUSCA('vacavig'))
		VSDPROM      = SUELDPROM()
		VSDINT       = (VSDPROM+(VSDPROM*(VDUTILIDADES+VDVACACIONES)/360))
		VANTIGUE     = VSDINT*(VDIAGARA+VDANTIGUEDAD)
		VTASAI       = FIDEITASA('A')
		VDIASI       = DIAS_MES()[0]
		VINTERES     = ((FIDEIACUM()*VTASAI/100)/365)*VDIASI
		VMONTO       = VANTIGUE+VINTERES
		RETURN VMONTO";

		$retorna= array('adver' => 0, 'error' => 0, 'msj' => '');
		$intidfecha = (empty($idfecha))? 0:intval(preg_replace('/[^0-9]/','',$idfecha));
		$intihfecha = intval(preg_replace('/[^0-9]/','',$ihfecha));
		$hoy        = intval(date('Ymd'));
		if($intidfecha>$intihfecha){
			$retorna['error'] = 1;
			$retorna['msj']   = 'Fecha inicial mayor a la final';
			return $retorna;
		}

		if($intihfecha>$hoy){
			$retorna['error'] = 1;
			$retorna['msj']   = 'No puede generar fideicomisos a fecha futura';
			return $retorna;
		}

		if(!$this->db->table_exists('intpresbcv')){
			$retorna['error'] = 1;
			$retorna['msj']   = 'Tabla de intereses no cargada';
			return $retorna;
		}

		if(count($arr_pers)==0){
			$retorna['error'] = 1;
			$retorna['msj']   = 'No se seleccionaron trabajadores';
			return $retorna;
		}

		$campos=array_keys($this->cols);
		foreach($arr_pers as $codigo){
			$dbcodigo = $this->db->escape($codigo);
			$rowval = $this->datasis->damerow("SELECT sueldo, vari1, vari2, vari3, vari4, vari5, vari6, CONCAT_WS(', ',apellido, nombre) AS nombre, ingreso FROM pers WHERE codigo=${dbcodigo}");
			if(empty($rowval)) continue;

			$arr_fecha = explode('-',$rowval['ingreso']);

			$mes = intval($rowval['ingreso'][1]);
			$ani = intval($rowval['ingreso'][0]);

			$minnomfecha = $this->datasis->dameval("SELECT MIN(fecha) AS v FROM nomina WHERE codigo=${dbcodigo}");
			if(empty($minnomfecha)) continue;
			$maxnomfecha    = $this->datasis->dameval("SELECT MAX(fecha) AS v FROM nomina WHERE codigo=${dbcodigo}");
			$intminnomfecha = intval(preg_replace('/[^0-9]/','',$minnomfecha));
			$intmaxnomfecha = intval(preg_replace('/[^0-9]/','',$maxnomfecha));
			$ingresofecha   = date('Ymd', mktime(0, 0, 0, intval($arr_fecha[1]), intval($arr_fecha[2]), $arr_fecha[0]));

			$ufecha = '';
			if(empty($idfecha)){
				$ufecha = $this->datasis->dameval("SELECT MAX(corte + INTERVAL 1 MONTH) AS v FROM fidepers WHERE codigo=${dbcodigo} AND tipo='A'");
				if(empty($ufecha)){
					$ufecha = $minnomfecha;
				}
			}else{
				if($intminnomfecha>$intidfecha){
					$ufecha = $minnomfecha;
				}else{
					$ufecha = $idfecha;
				}
			}

			$mes = intval(substr($ufecha,5,2));
			$ani = substr($ufecha,0,4);

			$this->pnomina->SUELDO    = $rowval['sueldo'];
			$this->pnomina->SPROME    = $rowval['sueldo'];
			$this->pnomina->DIAS      = 1;
			$this->pnomina->VARI1     = $rowval['vari1'];
			$this->pnomina->VARI2     = $rowval['vari2'];
			$this->pnomina->VARI3     = $rowval['vari3'];
			$this->pnomina->VARI4     = $rowval['vari4'];
			$this->pnomina->VARI5     = $rowval['vari5'];
			$this->pnomina->VARI6     = $rowval['vari6'];
			$this->pnomina->FORMULA   = '';
			$this->pnomina->CONCEPTO  = '';

			$data = array('codigo'=>$codigo,'tipo'=>'A','manual'=>'N','nombre'=>$rowval['nombre']);
			$inthasta=0;
			while($inthasta<$intihfecha){
				$desde = date('Y-m-d', mktime(0, 0, 0, $mes  , 1, $ani));
				$hasta = date('Y-m-d', mktime(0, 0, 0, $mes+1, 0, $ani));
				$mes++;
				$inthasta = intval(preg_replace('/[^0-9]/','',$hasta));

				$dbdesde  = $this->db->escape($desde);
				$dbhasta  = $this->db->escape($hasta);
				$cana = $this->datasis->dameval("SELECT COUNT(*) AS v FROM nomina WHERE codigo=${dbcodigo} AND fecha BETWEEN ${dbdesde} AND ${dbhasta}");
				$acum = $this->datasis->dameval("SELECT SUM(IF(tipo='A',1,-1)*monto) AS v FROM fidepers WHERE codigo=${dbcodigo} AND corte<${dbdesde}");
				$acum = floatval($acum);
				$cana = intval($cana);
				if($cana==0 && $acum==0) continue;

				$this->pnomina->fdesde = $desde;
				$this->pnomina->fhasta = $hasta;

				//$this->pnomina->arr_notabu= array();
				$this->pnomina->arr_vars  = array();
				$this->pnomina->CODIGO    = $codigo;
				$this->pnomina->MONTO     = 0;

				$valor = $this->pnomina->evalform($fideiscript);
				$errfo = $this->pnomina->get_error();
				if($errfo !== false){
					$retorna['adver'] = 1;
					if(strlen($retorna['msj'])>0){
						$retorna['msj'] .= ', '.$codigo;
					}else{
						$retorna['msj']  .= "Problemas en el calculo de fideicomisos de: ${codigo}";
					}
				}

				$data['monto'] = $valor;
				$data['corte'] = $this->pnomina->fhasta;
				foreach($this->pnomina->arr_vars as $ke=>$v){
					$k=strtolower(substr($ke,1));
					if(in_array($k,$campos)){
						$data[$k]=$v;
					}
				}
				$mSQL = $this->db->insert_string('fidepers', $data);
				$mSQL = str_replace('INSERT', 'REPLACE', $mSQL);
				$ban  = $this->db->simple_query($mSQL);
			}
		}
		return $retorna;
	}

	function instalar(){
		$this->datasis->creaintramenu(array('modulo'=>'70B','titulo'=>'Fideicomisos','mensaje'=>'Fideicomisos','panel'=>'TRANSACCIONES','ejecutar'=>'nomina/fidepers','target'=>'popu','visible'=>'S','pertenece'=>'7','ancho'=>900,'alto'=>600));

		if(!$this->db->table_exists('fidepers')){
			$mSQL="
			CREATE TABLE `fidepers` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`codigo` VARCHAR(15) NULL DEFAULT NULL,
				`nombre` VARCHAR(150) NULL DEFAULT NULL,
				`tipo` CHAR(1) NULL DEFAULT NULL COMMENT 'Acreditacion, Retiro',
				`corte` DATE NULL DEFAULT NULL,
				`diagara` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Días Gar. Antig LOT.',
				`dantiguedad` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Días Antig. Adc.',
				`dutilidades` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Días de Utilidades',
				`dvacaciones` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Días bono Vacacional',
				`sdprom` DECIMAL(18,2) NULL DEFAULT NULL COMMENT 'Salario diario promedio',
				`sdint` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL COMMENT 'Saladio diario integral',
				`antigue` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL COMMENT 'Acreditación Pres. Antiguedad',
				`interes` DECIMAL(18,2) UNSIGNED NULL DEFAULT NULL COMMENT 'Interés Causado',
				`tasai` DECIMAL(10,2) UNSIGNED NULL DEFAULT NULL COMMENT 'Tasa de interés',
				`diasi` DECIMAL(10,2) UNSIGNED NULL DEFAULT NULL COMMENT 'Días de interés período',
				`monto` DECIMAL(18,2) NULL DEFAULT NULL,
				`manual` CHAR(1) NULL DEFAULT NULL COMMENT 'N',
				`observa` TEXT NULL,
				`formula` TEXT NULL,
				`estampa` DATETIME NULL DEFAULT NULL,
				`usuario` VARCHAR(50) NULL DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `codigo_tipo_corte` (`codigo`, `tipo`, `corte`),
				INDEX `codigo` (`codigo`)
			)
			COMMENT='fideicomisos del personal'
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM
			";
			$this->db->query($mSQL);

			$mSQL = "REPLACE INTO `intrarepo` (`nombre`, `modulo`, `titulo`, `mensaje`, `activo`) VALUES ('FIDEPERS', 'FIDEPERS', 'Fideicomisos', 'Listado de Fideicomisos', 'S')";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('fidepers');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}
