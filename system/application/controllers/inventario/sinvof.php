<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Sinvof extends Controller {
	var $mModulo = 'SINVOF';
	var $titp    = 'OFERTAS EN ESPERA';
	var $tits    = 'OFERTAS EN ESPERA';
	var $url     = 'inventario/sinvof/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SINVOF', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'335','titulo'=>'Ofertas en espera','mensaje'=>'Ofertas en espera','panel'=>'REGISTROS','ejecutar'=>'inventario/sinvof','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array('id'=>'btrae', 'img'=>'images/engrana.png',  "alt" => "Traer Ofertas", "label"=>"Traer Ofertas"));
		$grid->wbotonadd(array('id'=>'bpasa', 'img'=>'images/engrana.png',  "alt" => "Pasar ofertas a Inventario", "label"=>"Pasar a Inventario"));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('SINVOF', 'JQ');
		$param['otros']       = $this->datasis->otros('SINVOF', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('sinvof', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'sinvof', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'sinvof', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('sinvof', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '480', '500' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		// Traer Ofertas de Inventario
		$bodyscript .= '
		$("#btrae").click( function(){
			var mreca ={
				state0: {
					html: "<h1>Traer ofertas de Inventario?</h1>",
					buttons: { Proceder: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.prompt.goToState(\'state2\');
							$.post("'.site_url('inventario/sinvof/traer').'") 
							.done(function(data){
									$(\'#in_prome2\').text(data);
									$.prompt.goToState(\'state1\');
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
					html: "<h1>Trayendo ofertas actuales...</h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
					buttons: {},
					submit: function(e,v,m,f){ return false; }
				}
			};
			$.prompt(mreca);
		});';

		// Pasar a Inventario
		$bodyscript .= '
		$("#bpasa").click( function(){
			var mpasa ={
				state0: {
					html: "<h1>Pasar ofertas al inventario?</h1>",
					buttons: { Proceder: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.prompt.goToState(\'state2\');
							$.post("'.site_url('inventario/sinvof/pasar').'") 
							.done(function(data){
									$(\'#in_prome3\').text(data);
									$.prompt.goToState(\'state1\');
							});
							return false;
						}
					}
				},
				state1: {
					html: "<h1>Resultado</h1><span id=\'in_prome3\'></span>",
					focus: 1, buttons: { Ok:true },
					submit: function(e,v,m,f){return true;}
				},
				state2: {
					html: "<h1>Pasando Ofertas</h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
					buttons: {},
					submit: function(e,v,m,f){ return false; }
				}
			};
			$.prompt(mpasa);
		});';

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Trae la data
	function traer(){
		// Borra la data
		$this->db->query('TRUNCATE sinvof');
		$campos ='codigo, descrip, prov1, fdesde, fhasta, bonifica, bonicant, bonimax, escala1, pescala1, escala2, pescala2, escala3, pescala3';
		$this->db->query('INSERT INTO sinvof ('.$campos.') SELECT '.$campos.' FROM sinv WHERE activo="S"');
		echo 'Ofertas traidas';

	}
	

	//******************************************************************
	// Pasa las ofertas
	function pasar(){
		// Envia la data
		$campos = '
			a.fdesde   =b.fdesde, 
			a.fhasta   =b.fhasta, 
			a.bonifica =b.bonifica, 
			a.bonicant =b.bonicant, 
			a.bonimax  =b.bonimax, 
			a.escala1  =b.escala1, 
			a.pescala1 =b.pescala1, 
			a.escala2  =b.escala2, 
			a.pescala2 =b.pescala2, 
			a.escala3  =b.escala3, 
			a.pescala3 =b.pescala3';

		$mSQL = 'UPDATE sinv a JOIN sinvof b ON a.codigo=b.codigo SET '.$campos;
		$this->db->query($mSQL);
		echo 'Ofertas pasadas';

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
			'width'         => 250,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('prov1');
		$grid->label('Prov.');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('fdesde');
		$grid->label('Desde');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('fhasta');
		$grid->label('Hasta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('bonicant');
		$grid->label('Si compra');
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

		$grid->addField('bonifica');
		$grid->label('Bonifica');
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




		$grid->addField('bonimax');
		$grid->label('Maximo');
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


		$grid->addField('escala1');
		$grid->label('Escala1');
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


		$grid->addField('pescala1');
		$grid->label('Desc 1');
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


		$grid->addField('escala2');
		$grid->label('Escala2');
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


		$grid->addField('pescala2');
		$grid->label('Desc 2');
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


		$grid->addField('escala3');
		$grid->label('Escala3');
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


		$grid->addField('pescala3');
		$grid->label('Desc 3');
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
		$grid->setAdd(    false ); //$this->datasis->sidapuede('SINVOF','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SINVOF','MODIFICA%'));
		$grid->setDelete( false ); //$this->datasis->sidapuede('SINVOF','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SINVOF','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: sinvofadd, editfunc: sinvofedit, delfunc: sinvofdel, viewfunc: sinvofshow");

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
		$mWHERE = $grid->geneTopWhere('sinvof');

		$response   = $grid->getData('sinvof', array(array()), array(), false, $mWHERE, 'codigo' );

		//$response   = $grid->getData('sinvof', array(array("table" => "sinv", "join" => "sinvof.codigo=sinv.codigo", "fields" => array("descrip"))), array(), false, $mWHERE, 'codigo' );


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
				$check = $this->datasis->dameval("SELECT count(*) FROM sinvof WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('sinvof', $data);
					echo "Registro Agregado";

					logusu('SINVOF',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM sinvof WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM sinvof WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE sinvof SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("sinvof", $data);
				logusu('SINVOF',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('sinvof', $data);
				logusu('SINVOF',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM sinvof WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM sinvof WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM sinvof WHERE id=$id ");
				logusu('SINVOF',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit($status='',$id=''){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fdesde").datepicker({dateFormat:"dd/mm/yy"});
			$("#fhasta").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'sinvof');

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

		$descrip = $this->datasis->dameval('SELECT a.descrip FROM sinv a JOIN sinvof b ON a.codigo=b.codigo WHERE b.id='.$this->db->escape($id));

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='';
		$edit->codigo->size =17;
		$edit->codigo->maxlength =15;
		$edit->codigo->mode = 'autohide';
		$edit->codigo->append('Desc: '.$descrip);

		$edit->descrip = new freeField("Descripcion","descrip",$descrip);  

		$edit->fdesde = new dateonlyField('Desde','fdesde');
		$edit->fdesde->rule='chfecha';
		$edit->fdesde->calendar=false;
		$edit->fdesde->size =10;
		$edit->fdesde->maxlength =8;

		$edit->fhasta = new dateonlyField('Hasta','fhasta');
		$edit->fhasta->rule='chfecha';
		$edit->fhasta->calendar=false;
		$edit->fhasta->size =10;
		$edit->fhasta->maxlength =8;

		$edit->bonicant = new inputField('Si compra','bonicant');
		$edit->bonicant->rule='numeric';
		$edit->bonicant->css_class='inputnum';
		$edit->bonicant->size =10;
		$edit->bonicant->maxlength =15;
		$edit->bonicant->group='Bonificaciones';

		$edit->bonifica = new inputField('Se Bonifica','bonifica');
		$edit->bonifica->rule='numeric';
		$edit->bonifica->css_class='inputnum';
		$edit->bonifica->size =10;
		$edit->bonifica->maxlength =15;
		$edit->bonifica->group='Bonificaciones';


		$edit->bonimax = new inputField('Hasta un maximo','bonimax');
		$edit->bonimax->rule='numeric';
		$edit->bonimax->css_class='inputnum';
		$edit->bonimax->size =10;
		$edit->bonimax->maxlength =15;
		$edit->bonimax->group='Bonificaciones';

		$edit->escala1 = new inputField('Escala1','escala1');
		$edit->escala1->rule='numeric';
		$edit->escala1->css_class='inputnum';
		$edit->escala1->size =10;
		$edit->escala1->maxlength =12;
		$edit->escala1->group='Escalas';

		$edit->pescala1 = new inputField('Descuento 1','pescala1');
		$edit->pescala1->rule='numeric';
		$edit->pescala1->css_class='inputnum';
		$edit->pescala1->size =10;
		$edit->pescala1->maxlength =5;
		$edit->pescala1->group='Escalas';

		$edit->escala2 = new inputField('Escala 2','escala2');
		$edit->escala2->rule='numeric';
		$edit->escala2->css_class='inputnum';
		$edit->escala2->size =10;
		$edit->escala2->maxlength =12;
		$edit->escala2->group='Escalas';

		$edit->pescala2 = new inputField('Descuento 2','pescala2');
		$edit->pescala2->rule='numeric';
		$edit->pescala2->css_class='inputnum';
		$edit->pescala2->size =10;
		$edit->pescala2->maxlength =5;
		$edit->pescala2->group='Escalas';

		$edit->escala3 = new inputField('Escala 3','escala3');
		$edit->escala3->rule='numeric';
		$edit->escala3->css_class='inputnum';
		$edit->escala3->size =10;
		$edit->escala3->maxlength =12;
		$edit->escala3->group='Escalas';

		$edit->pescala3 = new inputField('Descuento 3','pescala3');
		$edit->pescala3->rule='numeric';
		$edit->pescala3->css_class='inputnum';
		$edit->pescala3->size =10;
		$edit->pescala3->maxlength =5;
		$edit->pescala3->group='Escalas';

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
			//$data['content']  =  $this->load->view('view_sinvof', $conten, false);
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
		if (!$this->db->table_exists('sinvof')) {
			$mSQL="
			CREATE TABLE sinvof (
			  codigo    VARCHAR(15)   NOT NULL DEFAULT '',
			  descrip   VARCHAR(50)   DEFAULT NULL,
			  prov1     VARCHAR(5)    DEFAULT NULL,
			  fdesde    DATE          DEFAULT NULL,
			  fhasta    DATE          DEFAULT NULL,
			  bonifica  DECIMAL(15,3) DEFAULT 0.000,
			  bonicant  DECIMAL(15,3) DEFAULT 0.000,
			  bonimax   DECIMAL(15,3) DEFAULT 0.000,
			  escala1   DECIMAL(12,2) DEFAULT 0.00,
			  pescala1  DECIMAL(5,2)  DEFAULT 0.00,
			  escala2   DECIMAL(12,2) DEFAULT 0.00,
			  pescala2  DECIMAL(5,2)  DEFAULT 0.00,
			  escala3   DECIMAL(12,2) DEFAULT 0.00,
			  pescala3  DECIMAL(5,2)  DEFAULT 0.00,
			  id        INT(11)       unsigned NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id) ,
			  UNIQUE KEY codigo (codigo) 
			) ENGINE=MyISAM 
			ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('sinvof');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
