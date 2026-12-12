<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Igas extends Controller {
	var $mModulo = 'IGAS';
	var $titp    = 'Inventario Gastos';
	var $tits    = 'Inventario Gastos';
	var $url     = 'finanzas/igas/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'IGAS', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'550','titulo'=>'Inventario de Gastos','mensaje'=>'Inventario de Gastos','panel'=>'INVENTARIO','ejecutar'=>'finanzas/igas','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"itipo",   "img"=>"images/engrana.png",  "alt" => "Tipos de Inventario", "label"=>"Tipos de Inv."));
		$grid->wbotonadd(array("id"=>"igrup",   "img"=>"images/engrana.png",  "alt" => "Grupos d Inventario", "label"=>"Grupos Inv."));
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
		$param['listados']    = $this->datasis->listados('IGAS', 'JQ');
		$param['otros']       = $this->datasis->otros('IGAS', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('igas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'igas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'igas', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('igas', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '465' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		// Tipos
		$bodyscript .= '
		$("#itipo").click(function(){
			$.post("'.site_url($this->url.'tipoform').'",
			function(data){
				$("#dialtg").html(data);
				$("#dialtg").dialog({height: 400, width: 300, title: "Tipos"});
				$("#dialtg").dialog( "open" );
			});
		});';

		// Grupo
		$bodyscript .= '
		$("#igrup").click(function(){
			$.post("'.site_url($this->url.'grupform').'",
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
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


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

		$grid->addField('existen');
		$grid->label('Existen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 4 }'
		));


		$grid->addField('grupo');
		$grid->label('Grupo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('iva');
		$grid->label('Iva');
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


		$grid->addField('medida');
		$grid->label('Medida');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('minimo');
		$grid->label('Minimo');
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


		$grid->addField('maximo');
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
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));


		$grid->addField('ultimo');
		$grid->label('Ultimo');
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


		$grid->addField('promedio');
		$grid->label('Promedio');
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


		$grid->addField('gasto');
		$grid->label('Gasto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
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
		$grid->setAdd(    $this->datasis->sidapuede('IGAS','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('IGAS','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('IGAS','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('IGAS','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: igasadd, editfunc: igasedit, delfunc: igasdel, viewfunc: igasshow");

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
		$mWHERE = $grid->geneTopWhere('igas');

		$response   = $grid->getData('igas', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM igas WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('igas', $data);
					echo "Registro Agregado";

					logusu('IGAS',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM igas WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM igas WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE igas SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("igas", $data);
				logusu('IGAS',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('igas', $data);
				logusu('IGAS',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM igas WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM igas WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM igas WHERE id=$id ");
				logusu('IGAS',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Forma de Tipos
	function tipoform(){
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

		$grid->addField('tipo');
		$grid->label('Tipo');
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

		$grid->setUrlget(site_url($this->url.'tipogetd/'));
		$grid->setUrlput(site_url($this->url.'tiposetd/'));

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
	function tipogetd(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('igtipo');
		$response   = $grid->getData('igtipo', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function tiposetd(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'tipo';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM igtipo WHERE tipo=".$this->db->escape($data['tipo'])));
				if($check == 0){
					$this->db->insert('igtipo', $data);
					echo 'Registro Agregado';

					logusu('igtipo','Registro '.$data['tipo'].' INCLUIDO');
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
			$this->db->update('igtipo', $data);
			logusu('igtipo','Tipo de Inventario de Gasto'.$data['tipo'].' MODIFICADO');
			echo "${mcodp} Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			$dbruta= $this->db->escape($id);
			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM igas a WHERE a.tipo=${id}"));
			if($check > 0){
				echo 'El registro no puede ser eliminado; tiene productos asignados';
			}else{
				$this->db->query("DELETE FROM igtipo WHERE id=${id}");
				logusu('igtipo',"ID ${id} ELIMINADO");
				echo 'Registro Eliminado';
			}
		}
	}


	//******************************************************************
	// Forma de Tipos
	function grupform(){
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

		$grid->addField('grupo');
		$grid->label('Grupo');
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

		$grid->setUrlget(site_url($this->url.'grupgetd/'));
		$grid->setUrlput(site_url($this->url.'grupsetd/'));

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
	function grupgetd(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('iggr');
		$response   = $grid->getData('iggr', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function grupsetd(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'grupo';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM iggr WHERE grupo=".$this->db->escape($data['grupo'])));
				if($check == 0){
					$this->db->insert('iggr', $data);
					echo 'Registro Agregado';

					logusu('iggr','Registro '.$data['grupo'].' INCLUIDO');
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
			$this->db->update('iggr', $data);
			logusu('iggr','Grupo de Inventario de Gasto'.$data['tipo'].' MODIFICADO');
			echo "${mcodp} Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			$dbruta= $this->db->escape($id);
			$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM igas a WHERE a.grupo=${id}"));
			if($check > 0){
				echo 'El registro no puede ser eliminado; tiene productos asignados';
			}else{
				$this->db->query("DELETE FROM iggr WHERE id=${id}");
				logusu('iggr',"ID ${id} ELIMINADO");
				echo 'Registro Eliminado';
			}
		}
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

		$edit = new DataEdit('', 'igas');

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

		$edit->codigo = new inputField('Codigo/#Parte','codigo');
		$edit->codigo->size =15;
		$edit->codigo->maxlength =15;
		$edit->codigo->rule = 'alpha_dash_slash|trim|strtoupper|callback_chexiste';
		$edit->codigo->mode = 'autohide';

		$edit->tipo = new dropdownField('Tipo','tipo');
		$edit->tipo->option('','Ninguno');
		$edit->tipo->options("SELECT id, tipo FROM igtipo WHERE activo='S' ORDER BY tipo");
		$edit->tipo->rule  = 'required';
		$edit->tipo->style = 'width:120px';

		$edit->grupo = new dropdownField('Grupo','grupo');
		$edit->grupo->option('','Ninguno');
		$edit->grupo->options("SELECT id, grupo FROM iggr WHERE activo='S' ORDER BY grupo");
		$edit->grupo->rule  = 'required';
		$edit->grupo->style = 'width:120px';

		$edit->descrip = new textareaField('Descripcion','descrip');
		$edit->descrip->cols = 50;
		$edit->descrip->rows =  2;

		$ivas=$this->datasis->ivaplica();
		$edit->iva = new dropdownField('IVA %', 'iva');
		foreach($ivas as $tasa=>$ivamonto){
			$edit->iva->option($ivamonto,nformat($ivamonto));
		}
		$edit->iva->style='width:70px;';
		$edit->iva->insertValue=$ivas['tasa'];

		$edit->medida = new inputField('Medida','medida');
		$edit->medida->rule='';
		$edit->medida->size =7;
		$edit->medida->maxlength =5;

		$edit->existen = new inputField('Existencia','existen');
		$edit->existen->rule='numeric';
		$edit->existen->css_class='inputnum';
		$edit->existen->size =9;
		$edit->existen->insertValue='0';
		$edit->existen->maxlength =7;

		$edit->minimo = new inputField('Minimo','minimo');
		$edit->minimo->rule='integer';
		$edit->minimo->css_class='inputonlynum';
		$edit->minimo->size =9;
		$edit->minimo->maxlength =5;
		$edit->minimo->insertValue='0';

		$edit->maximo = new inputField('Maximo','maximo');
		$edit->maximo->rule='integer';
		$edit->maximo->css_class='inputonlynum';
		$edit->maximo->size =9;
		$edit->maximo->insertValue='0';
		$edit->maximo->maxlength =5;

		$edit->ultimo = new inputField('Ultimo','ultimo');
		$edit->ultimo->rule='numeric';
		$edit->ultimo->css_class='inputnum';
		$edit->ultimo->size =14;
		$edit->ultimo->insertValue='0.00';
		$edit->ultimo->maxlength =12;

		$edit->promedio = new inputField('Promedio','promedio');
		$edit->promedio->rule='numeric';
		$edit->promedio->css_class='inputnum';
		$edit->promedio->size =14;
		$edit->promedio->insertValue='0.00';
		$edit->promedio->maxlength =12;

		$edit->gasto = new dropdownField('Cta Gasto', 'gasto');
		$edit->gasto->style ='width:350px;';
		$edit->gasto->style='width:210px;';
		$edit->gasto->options("SELECT codigo,CONCAT_WS(' ',descrip,codigo) AS descrip FROM mgas WHERE tipo='I' ORDER BY descrip");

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
			$conten['form']  =&  $edit;
			$data['content']  =  $this->load->view('view_igas', $conten, false);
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

	function chexiste($codigo){
		$dbcodigo=$this->db->escape($codigo);
		$check=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM igas WHERE codigo=${dbcodigo}"));
		if($check > 0){
			$descrip=$this->datasis->dameval("SELECT descrip FROM igas WHERE codigo=${dbcodigo}");
			$this->validation->set_message('chexiste',"El codigo ${codigo} ya existe para el producto ${descrip}");
			return false;
		}else{
		 return true;
		}
	}

	//******************************************************************
	// Recalcular
	function recalcula(){
		$this->db->query('UPDATE igas SET existen=0');
		$mSQL = 'SELECT a.*, b.tipo FROM itigmo a JOIN igmo b ON a.numero=b.numero ORDER BY codigo, numero';
		$qq   = $this->db->query($mSQL);
		if($qq->num_rows() > 0){
			foreach($qq->result() as $rr){
				if ($rr->tipo == 'E')         // Entrada
					$this->db->query('UPDATE igas SET existen=existen+? WHERE codigo=?',array($rr->cantidad, $rr->codigo));
				else if($rr->tipo == 'S')     // Salida
					$this->db->query('UPDATE igas SET existen=existen-? WHERE codigo=?',array($rr->cantidad, $rr->codigo));
				else if($rr->tipo == 'I')     // Inventario
					$this->db->query('UPDATE igas SET existen=?         WHERE codigo=?',array($rr->cantidad, $rr->codigo));
			}
		}
	}

	//******************************************************************
	// Instalar
	function instalar(){
		if (!$this->db->table_exists('igas')) {
			$mSQL="
			CREATE TABLE igas (
				codigo   VARCHAR(15)   NOT NULL DEFAULT '',
				tipo     SMALLINT(6)   NULL DEFAULT NULL,
				descrip  TEXT NULL,
				grupo    SMALLINT(6)   NULL DEFAULT NULL,
				iva      DECIMAL(5,2)  NULL DEFAULT NULL,
				medida   VARCHAR(5)    NULL DEFAULT NULL,
				minimo   INT(5)        NULL DEFAULT NULL,
				maximo   INT(5)        NULL DEFAULT NULL,
				ultimo   DECIMAL(12,2) NULL DEFAULT NULL,
				promedio DECIMAL(12,2) NULL DEFAULT NULL,
				existen  DECIMAL(12,4) NULL DEFAULT NULL,
				gasto    VARCHAR(6)    NULL DEFAULT NULL,
				id       INT(11)       NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id),
			  UNIQUE KEY unico (codigo)
			) 
			ENGINE=MyISAM 
			COLLATE='latin1_swedish_ci'
			";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('igtipo')) {
			$mSQL = "
			CREATE TABLE igtipo (
				id INT(11) NOT NULL AUTO_INCREMENT,
				tipo VARCHAR(100) NULL DEFAULT NULL,
				activo CHAR(1) NULL DEFAULT 'S',
				PRIMARY KEY (id),
				UNIQUE INDEX itipo (tipo)
			)
			COMMENT='Tipos de Inventario de Gastos'
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
			$this->db->query("INSERT INTO igtipo (tipo) VALUES ('Repuestos')");
			$this->db->query("INSERT INTO igtipo (tipo) VALUES ('Consumibles')");
			$this->db->query("INSERT INTO igtipo (tipo) VALUES ('Herramientas')");
		}

		if (!$this->db->table_exists('iggr')) {
			$mSQL = "
			CREATE TABLE iggr (
				grupo  VARCHAR(100) NULL DEFAULT NULL,
				activo CHAR(1) NULL DEFAULT 'S',
				id     INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX igrupo (grupo)
			)
			COMMENT='Grupo de Inventario de Gastos'
			COLLATE='utf8_general_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
			$this->db->query("INSERT INTO iggr (grupo) VALUES ('ELECTRICIDAD')");
			$this->db->query("INSERT INTO iggr (grupo) VALUES ('TRANSMISION')");
			$this->db->query("INSERT INTO iggr (grupo) VALUES ('MOTOR')");
			$this->db->query("INSERT INTO iggr (grupo) VALUES ('RODAMIENTOS')");
			$this->db->query("INSERT INTO iggr (grupo) VALUES ('ACEITES Y FILTROS')");
			$this->db->query("INSERT INTO iggr (grupo) VALUES ('EXTERIOR')");
		}

		//$campos=$this->db->list_fields('igas');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
