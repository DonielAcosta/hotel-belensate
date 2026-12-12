<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Itprepa extends Controller {
	var $mModulo = 'ITPREPA';
	var $titp    = 'PRODUCTOS PREPARADOS';
	var $tits    = 'PRODUCTOS PREPARADOS';
	var $url     = 'ventas/itprepa/';

	function Itprepa(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'ITPREPA', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'162','titulo'=>'Auditoria de Preparacion','mensaje'=>'Auditoria de Preparacion','panel'=>'PREPARACION','ejecutar'=>'ventas/itprepa','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"belimina", "img"=>"images/delete.png",       "alt" => "Eliminar", "label"=>"Eliminar"));
		$grid->wbotonadd(array("id"=>"bprepara", "img"=>"images/despachoexp2.png", "alt" => "Preparadores", "label"=>"Preparadores"));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'       ),
			array('id'=>'fborra',  'title'=>'Eliminar Registro'      ),
			array('id'=>'dialtg',  'title'=>'Gestionar ciudades'     )
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('ITPREPA', 'JQ');
		$param['otros']       = $this->datasis->otros('ITPREPA', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('itprepa', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'itprepa', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'itprepa', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('itprepa', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '
		$("#belimina").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id){
				var ret = $("'.$ngrid.'").getRowData(id);
				$.prompt("<h1>Seguro que desea ELIMINAR la preparacion de la factura Nro. "+ret.numa+"</h1>",{
				buttons: { Si: 1, No: 2 },
				submit: function(e,v,m,f){
					if(v == 1){
						mId = id;
						$.post("'.site_url('ventas/itprepa/elimina/').'/"+id, function(data){
							$.prompt("<h1>Prearacion eliminada</h1>");
						});
					}
				}})
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		});';


		// Preparadores
		$bodyscript .= '
		$("#bprepara").click( function(){
			$.post("'.site_url($this->url.'prepaform').'",
			function(data){
				$("#dialtg").html(data);
				$("#dialtg").dialog({height: 400, width: 300, title: "Tipos"});
				$("#dialtg").dialog( "open" );
			});
		});';

		$bodyscript .= '
		$("#dialtg").dialog({
			autoOpen: false, height: 400, width: 300, modal: true,
			close: function() {
				$("#dialtg").html("");
			}
		});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	//
	function elimina($id=0){
		$id = intval($id);
		if( $id == 0){ 
			echo 'Error al Eliminar, fallo de comunicacion';
			return;
		}
		$itprepa = $this->datasis->damereg('SELECT * FROM itprepa WHERE id='.$id);
		// Le quita el estatus a la factura
		$this->db->query('UPDATE pfac SET prepara="N", imprepa="N" WHERE numero="'.$itprepa['numa'].'"');
		// Elimina de itprepa
		$this->db->query('DELETE FROM itprepa WHERE numa="'.$itprepa['numa'].'"');
		echo 'Preparacion eliminada';
		
	}


	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;
/*
		$grid->addField('tipoa');
		$grid->label('Tipoa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));
*/

		$grid->addField('numa');
		$grid->label('Numero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('codigoa');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('cana');
		$grid->label('Cant Prep');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('canfac');
		$grid->label('Cat Ped');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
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
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('estampa');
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
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('transac');
		$grid->label('Transaccion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('id_sfac');
		$grid->label('Id_sfac');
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


		$grid->addField('barra');
		$grid->label('Barra');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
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

		//$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    false ); //$this->datasis->sidapuede('ITPREPA','INCLUIR%' ));
		$grid->setEdit(   false ); //$this->datasis->sidapuede('ITPREPA','MODIFICA%'));
		$grid->setDelete( false ); //$this->datasis->sidapuede('ITPREPA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('ITPREPA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: itprepaadd, editfunc: itprepaedit, delfunc: itprepadel, viewfunc: itprepashow");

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
		$mWHERE = $grid->geneTopWhere('itprepa');

		$response   = $grid->getData('itprepa', array(array()), array(), false, $mWHERE, 'estampa','desc' );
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
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo "No esta previsto agregar!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data['cana'];
			//$anterior = $this->datasis->dameval("SELECT $mcodp FROM itprepa WHERE id=$id");
			//unset($data[$mcodp]);
			$this->db->where("id", $id);
			$this->db->update('itprepa', array('cana'=>$nuevo));
			logusu('ITPREPA',"Cantidad Modificada ".$id." MODIFICADO");
			echo "Registro Modificado";

		} elseif($oper == 'del') {
			echo "No esta previsto eliminar";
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

		$edit = new DataEdit('', 'itprepa');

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

		$edit->tipoa = new inputField('Tipoa','tipoa');
		$edit->tipoa->rule='';
		$edit->tipoa->size =3;
		$edit->tipoa->maxlength =1;

		$edit->numa = new inputField('Numa','numa');
		$edit->numa->rule='';
		$edit->numa->size =10;
		$edit->numa->maxlength =8;

		$edit->codigoa = new inputField('Codigoa','codigoa');
		$edit->codigoa->rule='';
		$edit->codigoa->size =17;
		$edit->codigoa->maxlength =15;

		$edit->cana = new inputField('Cana','cana');
		$edit->cana->rule='numeric';
		$edit->cana->css_class='inputnum';
		$edit->cana->size =14;
		$edit->cana->maxlength =12;

		$edit->canfac = new inputField('Canfac','canfac');
		$edit->canfac->rule='numeric';
		$edit->canfac->css_class='inputnum';
		$edit->canfac->size =14;
		$edit->canfac->maxlength =12;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->transac = new inputField('Transac','transac');
		$edit->transac->rule='';
		$edit->transac->size =10;
		$edit->transac->maxlength =8;

		$edit->id_sfac = new inputField('Id_sfac','id_sfac');
		$edit->id_sfac->rule='integer';
		$edit->id_sfac->css_class='inputonlynum';
		$edit->id_sfac->size =13;
		$edit->id_sfac->maxlength =11;

		$edit->barra = new inputField('Barra','barra');
		$edit->barra->rule='';
		$edit->barra->size =17;
		$edit->barra->maxlength =15;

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
			//$data['content']  =  $this->load->view('view_itprepa', $conten, false);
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
	// Forma de Tipos
	function prepaform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
			)
		);

		$grid->addField('preparador');
		$grid->label('Preparador');
		$grid->params(array(
			'width'     => 180,
			'editable'  => 'true',
			'edittype'  => "'text'",
			'editrules' => '{required:true}'
			)
		);

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('300');
		$grid->setHeight('280');

		$grid->setUrlget(site_url($this->url.'prepagetd/'));
		$grid->setUrlput(site_url($this->url.'prepasetd/'));

		$mgrid = $grid->deploy();

		$msalida  = '<script type="text/javascript">'."\n";
		$msalida .= '
		$("#newapi'.$mgrid['gridname'].'").jqGrid({
			ajaxGridOptions : {type:"POST"}
			,jsonReader : { root:"data", repeatitems: false }
			'.$mgrid['table'].'
			,scroll: true
			,pgtext: null, pgbuttons: false, rowList:[]
		})
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'navGrid\',  "#pnewapi'.$mgrid['gridname'].'",{edit:false, add:false, del:true, search: false});
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'inlineNav\',"#pnewapi'.$mgrid['gridname'].'");
		$("#newapi'.$mgrid['gridname'].'").jqGrid(\'filterToolbar\');
		';

		$msalida .= "\n</script>\n";
		$msalida .= '<id class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div   id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function prepagetd(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('ppre');
		$response   = $grid->getData('ppre', array(array()), array(), false, $mWHERE, 'preparador' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function prepasetd(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'preparador';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM ppre WHERE preparador=".$this->db->escape($data['preparador'])));
				if($check == 0){
					$this->db->insert('ppre', $data);
					echo 'Registro Agregado';
					logusu('ppre','Registro '.$data['preparador'].' INCLUIDO');
				}else{
					echo "Ya existe un registro igual";
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id<=0){
				return false;
			}
			$this->db->where('id', $id);
			$this->db->update('ppre', $data);
			logusu('ppre','Personal de preparacion'.$data['preparador'].' MODIFICADO');
			echo "${mcodp} Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			$dbruta= $this->db->escape($id);
			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM pfac a WHERE a.preparador=${id}"));
			if($check > 0){
				echo 'El registro no puede ser eliminado; tiene productos asignados';
			}else{
				$this->db->query("DELETE FROM iggr WHERE id=${id}");
				logusu('iggr',"ID ${id} ELIMINADO");
				echo 'Registro Eliminado';
			}
		}
	}


	function instalar(){
		if (!$this->db->table_exists('itprepa')) {
			$mSQL="CREATE TABLE `itprepa` (
			  `tipoa` char(1) DEFAULT NULL,
			  `numa` varchar(8) DEFAULT NULL,
			  `codigoa` char(15) DEFAULT NULL,
			  `cana` decimal(12,3) DEFAULT NULL,
			  `canfac` decimal(12,3) DEFAULT NULL,
			  `usuario` varchar(12) DEFAULT NULL,
			  `estampa` date DEFAULT NULL,
			  `hora` varchar(8) DEFAULT NULL,
			  `transac` varchar(8) DEFAULT NULL,
			  `id_sfac` int(11) DEFAULT NULL,
			  `barra` varchar(15) DEFAULT NULL COMMENT 'Cod de barras',
			  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  KEY `numero` (`tipoa`,`numa`),
			  KEY `codigo` (`codigoa`),
			  KEY `transac` (`transac`),
			  KEY `sfac` (`id_sfac`)
			) ENGINE=MyISAM AUTO_INCREMENT=4416 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('itprepa');
		//if(!in_array('<#campo#>',$campos)){ }

		if (!$this->db->table_exists('ppre')) {
			$mSQL = "
			CREATE TABLE ppre (
				id         INT(11) NOT NULL AUTO_INCREMENT,
				preparador VARCHAR(100) NULL DEFAULT NULL,
				activo     CHAR(1) NULL DEFAULT 'S',
				PRIMARY KEY (id),
				UNIQUE INDEX preparador (preparador)
			)
			COMMENT='Preparadores de Mercancia'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}


	}
}

?>
