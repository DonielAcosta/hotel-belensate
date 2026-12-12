<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Reconv extends Controller {
	var $mModulo = 'RECONV';
	var $titp    = 'Reconversion Monetaria';
	var $tits    = 'Reconversion Monetaria';
	var $url     = 'supervisor/reconv/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'RECONV', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'940','titulo'=>'Reconversion','mensaje'=>'Reconversion','panel'=>'RECONVERSION','ejecutar'=>'supervisor/reconv','target'=>'popu','visible'=>'S','pertenece'=>'9','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"dupli",   "img"=>"images/engrana.png",  "alt" => "Duplicar Proteo",             "label"=>"Dupliacar Proteo"));
		$grid->wbotonadd(array("id"=>"respa",   "img"=>"images/engrana.png",  "alt" => "Respaldar",                   "label"=>"Copiar Datos"));
		$grid->wbotonadd(array("id"=>"llena",   "img"=>"images/engrana.png",  "alt" => "Llena tabla de reconversion", "label"=>"Llenar tabla"));
		$grid->wbotonadd(array("id"=>"recon",   "img"=>"images/engrana.png",  "alt" => "Reconvertir",                 "label"=>"Reconv. Monetaria"));
		$grid->wbotonadd(array("id"=>"asiento", "img"=>"images/engrana.png",  "alt" => "Asiento de Reconversion",     "label"=>"Generar Asiento"));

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
		$param['listados']    = $this->datasis->listados('RECONV', 'JQ');
		$param['otros']       = $this->datasis->otros('RECONV', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('reconv', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'reconv', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'reconv', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('reconv', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '400', '600' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$dbName = $this->db->database;
		$dbResp = $this->db->database;
		$user   = $this->db->username;

		$respaldo = $this->datasis->traevalor('RESPALDO','Respaldo ');
		$anterior = $this->datasis->traevalor('RECONV','Reconversion Monetaria');

		$bodyscript .= '
		var mrespaldo ={
			state0: {
				html: "<h1>Copiar la data de una bd a otra:</h1><br/><center><table><tr><td>Ultima copia:</td><td>'.$respaldo.'</td></tr><tr><td>Base de datos origen:</td><td>"+"'.$dbName.'"+"</td></tr><tr><td>Base datos Destino: </td><td><input class=\'input\' type=\'text\' id=\'mdbdestino\' name=\'mdbdestino\' value=\'\' size=\'20\' /></td></tr></table></center>",
				buttons: { Respaldar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.prompt.goToState(\'state2\');
						$.post(\''.site_url($this->url.'respaldo').'\', { destino:f.mdbdestino }).done(function(data){
							$.prompt.goToState(\'state1\');
							try{
								var json = JSON.parse(data);
								$(\'#in_prome2\').text(json.msj);
							}catch(e){
								$(\'#in_prome2\').text("No se pudo agregar el registro");
							}
						});
						return false;
					}
				}
			},
			state1: {
				html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
				focus: 1, buttons: { Ok:true },
				submit: function(e,v,m,f){return true;}
			},
			state2: {
				html: "<h1>Copiando Data</h1> Por favor espere...",
				buttons: {},
				submit: function(e,v,m,f){ return false; }
			}
		};';

		$bodyscript .= '
		$("#respa").click(function(){
			$.prompt(mrespaldo);
		});
		';

		// Reconversion Monetaria
		$bodyscript .= '
		var mreconver ={
			state0: {
				html: "<h1>Reconvertir:</h1><br/><center><table><tr><td>Reconversion Anterior:</td><td>'.$anterior.'</td></tr><tr><td>Ultimo Respaldo:</td><td>'.$respaldo.'</td></tr><tr><td>Base de datos origen:</td><td>"+"'.$dbName.'"+"</td></tr><tr><td>Base datos Destino: </td><td><input class=\'input\' type=\'text\' id=\'mdbdestino\' name=\'mdbdestino\' value=\'\' size=\'20\' /></td></tr><tr><td>Factor de conversion:</td><td><input class=\'inputnum\' type=\'text\' id=\'mmonto\' name=\'mmonto\' value=\'0.00\' size=\'12\' autocomplete=\'off\' /></td></tr></table></center>",
				buttons: { Reconvertir: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.prompt.goToState(\'state2\');
						$.post(\''.site_url($this->url.'convierte').'\', { destino:f.mdbdestino, factor: f.mmonto }).done(function(data){
							$.prompt.goToState(\'state1\');
							try{
								var json = JSON.parse(data);
								$(\'#in_prome2\').text(json.msj);
							}catch(e){
								$(\'#in_prome2\').text("No se realizar la conversion");
							}
						});
						return false;
					}
				},
				loaded: function (){
					$("#mmonto").numeric(".");
				}

			},
			state1: {
				html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
				focus: 1, buttons: { Ok:true },
				submit: function(e,v,m,f){return true;}
			},
			state2: {
				html: "<h1>Reconvirtiendo</h1> Por favor espere...",
				buttons: {},
				submit: function(e,v,m,f){ return false; }
			}
		};
		';

		$bodyscript .= '
		$("#recon").click(function(){
			$.prompt(mreconver);
		});
		';


		// Duplicar Proteo
		$bodyscript .= '
		var mduplica ={
			state0: {
				html: "<h1>Duplicar Proteo :</h1><br/><center><table><tr><td>Ultimo Respaldo:</td><td>'.$respaldo.'</td></tr><tr><td>Base de datos destino: </td><td><input class=\'input\' type=\'text\' id=\'mdbdestino\' name=\'mdbdestino\' value=\'\' size=\'20\' /></td></tr><tr><td>Carpeta destino:</td><td><input class=\'input\' type=\'text\' id=\'mcarpeta\' name=\'mcarpeta\' value=\'\' size=\'20\' autocomplete=\'off\' /></td></tr></table></center>",
				buttons: { Copiar: 1, Cancelar: false },
				submit: function(e,v,m,f){
					if(v == 1){
						$.prompt.goToState(\'state2\');
						$.post(\''.site_url($this->url.'duplicaproteo').'\', { destino:f.mdbdestino, carpeta:f.mcarpeta }).done(function(data){
							$.prompt.goToState(\'state1\');
							try{
								var json = JSON.parse(data);
								$(\'#in_prome2\').text(json.msj);
							}catch(e){
								$(\'#in_prome2\').text("No se pudo agregar el registro");
							}
						});
						return false;
					}
				}
			},
			state1: {
				html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
				focus: 1, buttons: { Ok:true },
				submit: function(e,v,m,f){return true;}
			},
			state2: {
				html: "<h1>Duplicando Proteo</h1> Por favor espere...",
				buttons: {},
				submit: function(e,v,m,f){ return false; }
			}
		};';

		$bodyscript .= '
		$("#dupli").click(function(){
			$.prompt(mduplica);
		});';

		// Llena recov con las tablas y los campos
		$bodyscript .= '
		var mllena ={
			state0: {
				html: "<h1>Trae las tablas y los campos a reconvertir</h1>",
				buttons: { Llenar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.prompt.goToState(\'state2\');
						$.post(\''.site_url($this->url.'llenareconv').'\').done(function(data){
							$.prompt.goToState(\'state1\');
							try{
								var json = JSON.parse(data);
								$(\'#in_prome2\').text(json.msj);
							}catch(e){
								$(\'#in_prome2\').text("Llenado fallido");
							}
						});
						return false;
					}
				}
			},
			state1: {
				html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
				focus: 1, buttons: { Ok:true },
				submit: function(e,v,m,f){return true;}
			},
			state2: {
				html: "<h1>llenando tabla de reconversion</h1> Por favor espere...",
				buttons: {},
				submit: function(e,v,m,f){ return false; }
			}
		};';

		$bodyscript .= '
		$("#llena").click(function(){
			$.prompt(mllena);
		});
		';

		// Genera asiento
		$bodyscript .= '
		var masiento ={
			state0: {
				html: "<h1>Crear asiento de reconversion</h1><table><tr><td>Fecha del Asiento:</td><td><input type=\'text\' id=\'mfechac\' name=\'mfechac\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td><tr><td>Factor de conversion:</td><td><input class=\'inputnum\' type=\'text\' id=\'mfactor\' name=\'mfactor\' value=\'0.00\' size=\'12\' autocomplete=\'off\' /></td></tr></table>",
				buttons: { Crear: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.prompt.goToState(\'state2\');
						$.post(\''.site_url($this->url.'asientorm').'\', { fecha:f.mfechac, factor:f.mfactor })
						.done(function(data){
							$.prompt.goToState(\'state1\');
							try{
								var json = JSON.parse(data);
								$(\'#in_prome2\').text(json.msj);
							}catch(e){
								$(\'#in_prome2\').text("Error generando asiento");
							}
						});
						return false;
					}
				}
			},
			state1: {
				html: "<h1>Resultado</h1><span id=\'in_prome2\'></span>",
				focus: 1, buttons: { Ok:true },
				submit: function(e,v,m,f){return true;}
			},
			state2: {
				html: "<h1>Copiando Data</h1> Por favor espere...",
				buttons: {},
				submit: function(e,v,m,f){ return false; }
			}
		};';

		$bodyscript .= '
		$("#asiento").click(function(){
			$.prompt(masiento);
			$("#mfechac").datepicker({dateFormat:"dd/mm/yy"});
			$("#mmonto").numeric(".");
		});
		';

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

		$grid->addField('tabla');
		$grid->label('Tabla');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('campo');
		$grid->label('Campo');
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
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:150, maxlength: 150 }',
		));

		$grid->addField('antes');
		$grid->label('Total Inicial');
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


		$grid->addField('despues');
		$grid->label('Total Final');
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

		$grid->addField('hay');
		$grid->label('Nro. Registros');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('error');
		$grid->label('Error');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));



		$grid->addField('cambio');
		$grid->label('Cambio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));



		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));
		$grid->setOndblClickRow('');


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
		$grid->setAdd(    $this->datasis->sidapuede('RECONV','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('RECONV','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('RECONV','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('RECONV','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: reconvadd, editfunc: reconvedit, delfunc: reconvdel, viewfunc: reconvshow");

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
		$mWHERE = $grid->geneTopWhere('reconv');

		$response   = $grid->getData('reconv', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM reconv WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('reconv', $data);
					echo "Registro Agregado";

					logusu('RECONV',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM reconv WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM reconv WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE reconv SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("reconv", $data);
				logusu('RECONV',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('reconv', $data);
				logusu('RECONV',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM reconv WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM reconv WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM reconv WHERE id=$id ");
				logusu('RECONV',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'reconv');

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

		$edit->tabla = new inputField('Tabla','tabla');
		$edit->tabla->rule='';
		$edit->tabla->size =32;
		$edit->tabla->maxlength =30;

		$edit->campo = new inputField('Campo','campo');
		$edit->campo->rule='';
		$edit->campo->size =32;
		$edit->campo->maxlength =30;

		$edit->tipo = new inputField('Tipo','tipo');
		$edit->tipo->rule='';
		$edit->tipo->size =52;
		$edit->tipo->maxlength =50;

		$edit->error = new textareaField('Error','error');
		$edit->error->rule='';
		$edit->error->cols = 70;
		$edit->error->rows = 4;

		$edit->antes = new inputField('Antes','antes');
		$edit->antes->rule='numeric';
		$edit->antes->css_class='inputnum';
		$edit->antes->size =22;
		$edit->antes->maxlength =20;

		$edit->despues = new inputField('Despues','despues');
		$edit->despues->rule='numeric';
		$edit->despues->css_class='inputnum';
		$edit->despues->size =22;
		$edit->despues->maxlength =20;

		$edit->cambio = new inputField('Cambio','cambio');
		$edit->cambio->rule='integer';
		$edit->cambio->css_class='inputonlynum';
		$edit->cambio->size =12;
		$edit->cambio->maxlength =10;

		$edit->hay = new inputField('Hay','hay');
		$edit->hay->rule='integer';
		$edit->hay->css_class='inputonlynum';
		$edit->hay->size =12;
		$edit->hay->maxlength =10;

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
			//$data['content']  =  $this->load->view('view_reconv', $conten, false);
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
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	//******************************************************************
	// Reconversion monetaria
	function convierte(){
		$dbName = $this->db->database;
		$user   = $this->db->username;
		$dbResp = $this->input->post('destino');
		$factor = $this->input->post('factor');
		if (empty($dbResp)){ 
			$dbResp = $this->db->database.'bsd';
			$rt=array('status'=>'B','msj'=>'Base de datos destino vacia');
			echo json_encode($rt);
			return;
		}
		
		$rt=array('status'=>'B','msj'=>'');

		//Chequea si no se ha corrido 2 veces
		$anterior = $this->datasis->traevalor('RECONV','Reconversion Monetaria');
		
		// Si esta vacia prepara la tabla reconv
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM reconv');
		if ($hay == 0) $this->llenareconv();

		//Seleccona las tablas que existan
		$tablas = array();
		$result = $this->db->query("SHOW FULL TABLES FROM `${dbName}`");
		foreach( $result->result_array() as $row ){
			if( $row['Table_type'] == 'BASE TABLE'){
				$tabla  = $row['Tables_in_'.$dbName];
				$query = $this->db->query("DESCRIBE `${tabla}`");
				foreach($query->result() AS $rcampos ){
					$tablas[$tabla][] = $rcampos->Field;
				}
			} 
		}

		$result = $this->db->query("SELECT tabla,campo FROM reconv ORDER BY tabla");
		foreach($result->result() AS $row ){
			$tabla   = strtolower($row->tabla);
			$campo   = strtolower($row->campo);
			$dbtabla = '\''.$this->db->escape($tabla).'\'';
			$dbcampo = '\''.$this->db->escape($campo).'\'';

			if(isset($tablas[$tabla])){
				if(in_array($campo, $tablas[$tabla])){
					$hay   = $this->datasis->dameval("SELECT COUNT(*) AS v FROM `${tabla}`");
					if ($hay == 0) continue;

					$sql = "UPDATE IGNORE ${tabla} SET ${campo}=ROUND(${campo}/${factor},2)";
					$this->db->query($sql);

				}else{
					//$this->db->query("DELETE FROM  reconv WHERE tabla=${dbtabla} AND campo=${dbcampo}");
				}
			}else{
				//$this->db->query("DELETE FROM  reconv WHERE tabla=${dbtabla}");
			}
		}
		$this->db->query("UPDATE sinv SET redecen='N'");
		$this->datasis->ponevalor('RECONV',$dbResp.','.date('d/m/Y h:i:s' ));

		logusu('Convierte',"Reconversion monetaria BD ${dbName} Usuario ${user} Destino ${dbResp} Factor ${factor}");

		echo "Reconversion realizada\n";
	}

	//******************************************************************
	// Respalda todo
	function respaldo(){
		$dbName = $this->db->database;
		$user   = $this->db->username;
		$dbResp = $this->input->post('destino');
		if (empty($dbResp)) $dbResp = $this->db->database.'bsd';
		$rt=array('status'=>'B','msj'=>'');

		$rt['status'] = 'A';
		$rt['msj']    = $dbResp;

		if ($dbResp == 'mysql'){
			$rt['msj'] = 'Nombre de base de datos incorrecto';
			echo json_encode($rt);
			return;
		}

		if ($dbResp == 'information_schema'){
			$rt['msj'] = 'Nombre de base de datos incorrecto';
			echo json_encode($rt);
			return;
		}

		$this->db->query("CREATE DATABASE IF NOT EXISTS `${dbResp}`");

		$shell="mysqldump -u${user} -d --opt ${dbName} |mysql -u${user} -D ${dbResp}";
		$salida = shell_exec($shell);

		$result = $this->db->query("SHOW FULL TABLES FROM `${dbName}`");
		foreach( $result->result_array() as $row ){
			if( $row['Table_type'] == 'BASE TABLE'){
				$tabla  = $row['Tables_in_'.$dbName];
				$origen = $dbName.'.'.$tabla;
				$copia  = $dbResp.'.'.$tabla;
				$this->db->query("DROP TABLE IF EXISTS ${copia} ");
				$this->db->query("CREATE TABLE ${copia} LIKE ${origen}");
				$this->db->query("ALTER TABLE ${copia} DISABLE KEYS");
				$this->db->query("INSERT INTO ${copia} SELECT * FROM ${origen}");
				$this->db->query("ALTER TABLE ${copia} ENABLE KEYS");
			}
		}

		$shell="mysqldump -u${user} -n -d -t -routines --triggers ${dbName}|mysql -u${user} -D ${dbResp}";
		$salida = shell_exec($shell);

		$sql = "UPDATE ${dbResp}.valores SET valor=CONCAT(valor,' Reconv: ') WHERE nombre='TITULO1'";
		$this->db->query($sql);
		
		$this->datasis->ponevalor('RESPLADO',$dbResp.','.date('d/m/Y h:i:s'));
		
		$rt['status'] = 'A';
		$rt['msj'] = 'Tablas copiadas a '.$dbResp;
		echo json_encode($rt);
	}

	//******************************************************************
	// Duplica Proteo
	function duplicaproteo(){
		$this->load->helper('file');
		$rt=array('status'=>'B','msj'=>'');

		$carpeta   = $this->input->post('carpeta');;
		$dbResp = $this->input->post('destino');;
		$dbName = $this->db->database;
		$origen = $this->config->item('base_url');

		if ($carpeta == str_replace('/','',$origen)){
			$rt['msj'] = 'La carpeta destino debe ser diferente a la de origen '.$carpeta;
			echo json_encode($rt);
			return;
		}

		// Copia el Directorio
		$salida = shell_exec('mkdir -p ../'.$carpeta);
		$salida = shell_exec('cp -R * ../'.$carpeta);
		$salida = shell_exec('cp .htaccess ../'.$carpeta);

		// Cambia htaccess
		$archivo = '../'.$carpeta.'/.htaccess';
		$meco = read_file($archivo);
		$meco = str_replace($origen,'/'.$carpeta.'/',$meco);
		write_file($archivo,$meco);

		// Cambia config.php
		$archivo = '../'.$carpeta.'/system/application/config/config.php';
		$meco = read_file($archivo);
		$meco = str_replace($origen,'/'.$carpeta.'/',$meco);
		write_file($archivo,$meco);

		// Cambia database.php
		$archivo = '../'.$carpeta.'/system/application/config/database.php';
		$separator = "\n";
		$trae = read_file($archivo);
		$org  = explode($separator,$trae);
		$meco = '';
		foreach($org AS $line ){
			if(substr($line,0,26)=='$'."db['default']['database']"){
				$meco .= str_replace($dbName,$dbResp,$line).$separator;
			} else
				$meco .= $line.$separator;
		}
		write_file($archivo,$meco);

		$rt['status'] = 'A';
		$rt['msj'] = 'Proteo duplicado a '.$carpeta;
		echo json_encode($rt);
		
	}



	//******************************************************************
	// Asiento de Reconversion
	function asientorm(){
		$rt=array('status'=>'B','msj'=>'');

		$fecha   = $this->input->post('fecha');
		$factor  = $this->input->post('factor');
		if($factor <= 0){
			$rt=array('status'=>'B','msj'=>'el factor debe ser mayor que 0');
			echo json_encode($rt);
			return;			
		}
		
		$comprob = 'RM'.substr($fecha,-4).substr($fecha,3,2);
		$mfecha  = substr(human_to_dbdate($fecha),0,10);

		// Borra si hay otro
		$this->db->query('DELETE FROM casi   WHERE comprob="'.$comprob.'"');
		$this->db->query('DELETE FROM itcasi WHERE comprob="'.$comprob.'"');

		$mSQL = "
		INSERT INTO casi SET 
			comprob = '${comprob}',
			fecha   = '${mfecha}',
			descrip = 'RECONVERSION MONETARIA AL ${fecha}',
			total   = 0,
			debe    = 0,
			haber   = 0,
			status  = 'A',
			tipo    = 'INDETERMIN',
			origen  = 'MANUAL',
			usuario = '".$this->session->userdata('usuario')."',
			estampa = curdate(), 
			hora    = curtime()
		";
		$this->db->query($mSQL);
		$idcasi = $this->db->insert_id();

		$mSQL = "
			INSERT INTO itcasi (fecha, comprob, origen, cuenta, referen, concepto, debe, haber, ccosto, sucursal, id, idcasi)
			SELECT '${mfecha}' fecha, '${comprob}' comprob, 'MANUAL' origen, cuenta, 
				'RECONVERSION' referen, 'RECONVERSION MONETARIA AL ${fecha}' concepto,
				IF(SUM(debe-haber)>0,ROUND(SUM(debe-haber)/${factor},2),SUM(haber-debe)) tdebe,
				IF(SUM(debe-haber)>0,SUM(debe-haber),ROUND(SUM(haber-debe)/${factor},2)) thaber, 
				'' ccosto, '' sucursal, 0 id, '${idcasi}' idcasi
			FROM itcasi
			WHERE fecha < '${mfecha}'
			GROUP BY cuenta
		";
		$this->db->query($mSQL);

		// Cuadra el asiento

		$rt['status'] = 'A';
		$rt['msj'] = 'Asiento de reconversion generado';
		echo json_encode($rt);
	}


	//******************************************************************
	// Llena reconv
	function llenareconv(){
		$rt=array('status'=>'B','msj'=>'');
		$dbName = $this->db->database;

		$this->db->query('TRUNCATE TABLE reconv');
		$bd=$this->db->query("
		SELECT table_schema AS db, TABLE_NAME tabla,COLUMN_NAME AS campo, column_type as type 
		FROM information_schema.columns
		WHERE table_schema='${dbName}' && column_type LIKE '%decimal%'
		&& TABLE_NAME NOT LIKE 'view%' 
		&& TABLE_NAME NOT LIKE'inv%' 
		&& TABLE_NAME NOT LIKE 'b2b%' 
		&& TABLE_NAME NOT LIKE 'carn%' 
		&& TABLE_NAME NOT LIKE 'ceri%' 
		&& TABLE_NAME NOT LIKE 'trans%'  
		&& TABLE_NAME NOT LIKE '%copy%'
		&& TABLE_NAME NOT LIKE '%copy%' 
		&& TABLE_NAME!='fact_ventas' 
		&& TABLE_NAME!='real30' 
		&& TABLE_NAME!='sinvmargenmal' 
		&& TABLE_NAME!='reconv' 
		&& TABLE_NAME!='itsinvdias' 
		&& TABLE_NAME!='sinvplog' 
		&& TABLE_NAME!='scststatis' 
		&& TABLE_NAME!='eventapp' 
		&& TABLE_NAME!='ccont'
		&& TABLE_NAME!='gsal'
		&& COLUMN_NAME NOT LIKE '%cana%' 
		&& COLUMN_NAME NOT LIKE '%exist%' 
		&& COLUMN_NAME NOT LIKE '%cantida%' 
		&& COLUMN_NAME NOT LIKE '%volum%'
		&& COLUMN_NAME NOT LIKE '%peso%' 
		&& COLUMN_NAME NOT LIKE '%escala%' 
		&& COLUMN_NAME NOT LIKE '%capaci%' 
		&& COLUMN_NAME NOT LIKE '%dolar%' 
		&& COLUMN_NAME NOT LIKE '%kilo%' 
		&& COLUMN_NAME NOT LIKE '%porcen%'
		&& COLUMN_NAME!='limited'
		");
		foreach ($bd->result_array() as $dt) {
			$may     = strtoupper($dt['tabla']);
			$ftype   = substr($dt['type'],11,-1);
			$inttype = intval($ftype); 
			if ($dt['tabla']!=$may && $inttype==2) {
				$bd2=$this->db->query("SELECT MAX(".$dt['campo'].") as antes FROM ".$dt['tabla']."");
				$dt2=$bd2->row_array();
				if ($dt2['antes'] > 0) {
					$this->db->query("INSERT INTO reconv (tabla, campo, tipo) VALUES ('".$dt['tabla']."','".$dt['campo']."','".$dt['type']."')");
					$this->db->query("UPDATE reconv SET antes='".$dt2['antes']."' WHERE tabla='".$dt['tabla']."' && campo='".$dt['campo']."'");
				}
			}
		}

		$this->db->query("INSERT IGNORE INTO reconv (tabla, campo, tipo) VALUES ('sinv','standard','DECIMAL(17,4)')");

		$rt['status'] = 'A';
		$rt['msj'] = 'Proceso terminado, valores insertados ';
		echo json_encode($rt);
	}

	//******************************************************************
	// Instalar
	function instalar(){
		if (!$this->db->table_exists('reconv')) {
			$mSQL="
			CREATE TABLE reconv (
				tabla   VARCHAR(30)   NOT NULL DEFAULT '',
				campo   VARCHAR(30)   NOT NULL DEFAULT '',
				tipo    VARCHAR(20)  NULL DEFAULT NULL  ,
				error   TEXT          NULL DEFAULT NULL  ,
				antes   DECIMAL(20,2) NULL DEFAULT NULL,
				despues DECIMAL(20,2) NULL DEFAULT NULL,
				cambio  INT(10)       NULL DEFAULT NULL,
				hay     INT(10)       NULL DEFAULT NULL,
				id      INT(11)   NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			UNIQUE INDEX tabla (tabla, campo)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('reconv');
		//if(!in_array('<#campo#>',$campos)){ }
		if ( !$this->datasis->iscampo('reconv','id') ) {
			$this->db->query('ALTER TABLE reconv DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE reconv ADD UNIQUE INDEX tabla (tabla,campo)');
			$this->db->query('ALTER TABLE reconv ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};
	}
}

?>
