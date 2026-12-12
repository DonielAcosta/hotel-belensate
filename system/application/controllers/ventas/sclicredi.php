<?php
/**
* ProteoERP
*
* @autor    Carlos Piña
* @license  GNU GPL v3
*/
class Sclicredi extends Controller {
	var $mModulo = 'SCLICREDI';
	var $titp    = 'Modulo de Aprobaciones';
	var $tits    = 'Modulo SCLICREDI';
	var $url     = 'ventas/sclicredi/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'SCLICREDI', $ventana=0, $this->titp  );
	}

	function index(){
		/*if ( !$this->datasis->iscampo('sclicredi','id') ) {
			$this->db->query('ALTER TABLE sclicredi DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE sclicredi ADD UNIQUE INDEX numero (numero)');
			$this->db->query('ALTER TABLE sclicredi ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};*/
		//$this->datasis->creaintramenu(array('modulo'=>'000','titulo'=>'<#titulo#>','mensaje'=>'<#mensaje#>','panel'=>'<#panal#>','ejecutar'=>'<#ejecuta#>','target'=>'popu','visible'=>'S','pertenece'=>'<#pertenece#>','ancho'=>900,'alto'=>600));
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
		
		$pinclu = $this->datasis->sidapuede('SCLICREDI','OTROS%');
		if($pinclu){
			$grid->wbotonadd(array('id'=>'creditospendientes', 'img'=>'/images/circuloverde.png', 'alt'=>'Cr&eacute;ditos Pendientes', 'label'=>'Cr&eacute;ditos Pendientes',  'tema'=>'anexos'));
		}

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
		$param['listados']    = $this->datasis->listados('SCLICREDI', 'JQ');
		$param['otros']       = $this->datasis->otros('SCLICREDI', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('sclicredi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'sclicredi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'sclicredi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('sclicredi', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );
		
		//Aprobacion de creditos
		$bodyscript .= '
			$("#creditospendientes").click( function(){
				$.post("'.site_url($this->url.'creditospendientes/create').'",
				function(data){
					$("#fshow").dialog( {height: 450, width: 750, title: "Creditos por Aprobar"} );
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				})
			});';

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}
	
	//******************************************************************
	// Creditos por aprobacion 
	//
	function creditospendientes(){
		$this->rapyd->load('dataform');

		$edit = new DataForm('ventas/sclicredi/aprobacion/process');
		$edit->title('Deposito en caja de tarjetas');
		
		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'CT';
		
		$conten['form']  =&  $edit;
		$data['content']  =  $this->load->view('view_sclicredi', $conten, false);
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


		$grid->addField('status');
		$grid->label('Status');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('codcli');
		$grid->label('Codcli');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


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


		$grid->addField('crediact');
		$grid->label('Crediact');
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


		$grid->addField('credidpn');
		$grid->label('Credidpn');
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


		$grid->addField('credislta');
		$grid->label('Credislta');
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


		$grid->addField('formap');
		$grid->label('Formap');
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


		$grid->addField('credidias');
		$grid->label('Credidias');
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


		$grid->addField('autoriza');
		$grid->label('Autoriza');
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
		$grid->setAdd(    $this->datasis->sidapuede('SCLICREDI','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SCLICREDI','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SCLICREDI','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SCLICREDI','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: sclicrediadd, editfunc: sclicrediedit, delfunc: sclicredidel, viewfunc: sclicredishow");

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
		$mWHERE = $grid->geneTopWhere('sclicredi');

		$response   = $grid->getData('sclicredi', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM sclicredi WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('sclicredi', $data);
					echo "Registro Agregado";

					logusu('SCLICREDI',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM sclicredi WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM sclicredi WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE sclicredi SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("sclicredi", $data);
				logusu('SCLICREDI',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('sclicredi', $data);
				logusu('SCLICREDI',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM sclicredi WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM sclicredi WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM sclicredi WHERE id=$id ");
				logusu('SCLICREDI',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'sclicredi');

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

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->status = new inputField('Status','status');
		$edit->status->rule='';
		$edit->status->size =3;
		$edit->status->maxlength =1;

		$edit->codcli = new inputField('Codcli','codcli');
		$edit->codcli->rule='';
		$edit->codcli->size =7;
		$edit->codcli->maxlength =5;

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->factura = new inputField('Factura','factura');
		$edit->factura->rule='';
		$edit->factura->size =10;
		$edit->factura->maxlength =8;

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =24;
		$edit->monto->maxlength =22;

		$edit->crediact = new inputField('Crediact','crediact');
		$edit->crediact->rule='numeric';
		$edit->crediact->css_class='inputnum';
		$edit->crediact->size =24;
		$edit->crediact->maxlength =22;

		$edit->saldo = new inputField('Saldo','saldo');
		$edit->saldo->rule='numeric';
		$edit->saldo->css_class='inputnum';
		$edit->saldo->size =24;
		$edit->saldo->maxlength =22;

		$edit->credidpn = new inputField('Credidpn','credidpn');
		$edit->credidpn->rule='numeric';
		$edit->credidpn->css_class='inputnum';
		$edit->credidpn->size =24;
		$edit->credidpn->maxlength =22;

		$edit->credislta = new inputField('Credislta','credislta');
		$edit->credislta->rule='numeric';
		$edit->credislta->css_class='inputnum';
		$edit->credislta->size =24;
		$edit->credislta->maxlength =22;

		$edit->formap = new inputField('Formap','formap');
		$edit->formap->rule='integer';
		$edit->formap->css_class='inputonlynum';
		$edit->formap->size =8;
		$edit->formap->maxlength =6;

		$edit->credidias = new inputField('Credidias','credidias');
		$edit->credidias->rule='integer';
		$edit->credidias->css_class='inputonlynum';
		$edit->credidias->size =8;
		$edit->credidias->maxlength =6;

		$edit->autoriza = new inputField('Autoriza','autoriza');
		$edit->autoriza->rule='';
		$edit->autoriza->size =14;
		$edit->autoriza->maxlength =12;
		
		$edit->tipo = new hiddenField('Tipo','tipo');
		$edit->tipo->insertValue = 'CT';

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
			//echo $edit->output;
			//$conten['form']  =&  $edit;
			//$data['content']  =  $this->load->view('view_sclicredi', $conten, false);
		}
		$conten['form']  =&  $edit;
		$data['content']  =  $this->load->view('view_sclicredi', $conten, false);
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
		if (!$this->db->table_exists('sclicredi')) {
			$mSQL="CREATE TABLE `sclicredi` (
			  `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT 'id principal de la tabla',
			  `fecha` date NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha del movimiento',
			  `status` varchar(1) DEFAULT NULL COMMENT '(P)endiente, (C)cerrado',
			  `codcli` varchar(5) DEFAULT NULL COMMENT 'Codigo del cliente',
			  `numero` varchar(8) DEFAULT NULL COMMENT 'Numero de prefactura',
			  `factura` varchar(8) DEFAULT NULL COMMENT 'Numero de factura',
			  `monto` decimal(22,2) unsigned NOT NULL COMMENT 'Monto del documento',
			  `crediact` decimal(22,2) unsigned NOT NULL COMMENT 'Limite de credito actual',
			  `saldo` decimal(22,2) unsigned NOT NULL COMMENT 'Saldo de la deudas actuales',
			  `credidpn` decimal(22,2) unsigned NOT NULL COMMENT 'Limite de credito disponible',
			  `credislta` decimal(22,2) unsigned NOT NULL COMMENT 'Limite de credito solicitado',
			  `formap` int(6) unsigned NOT NULL COMMENT 'Dias de credito actual',
			  `credidias` int(6) unsigned NOT NULL COMMENT 'Dias de credito a otorgar',
			  `autoriza` varchar(12) DEFAULT NULL COMMENT 'Usuario que autoriza',
			  `estampa` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			  PRIMARY KEY (`id`)
			) ENGINE=Aria AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 PAGE_CHECKSUM=1 COMMENT='Temporal para creditos en FC clientes'";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('sclicredi');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
