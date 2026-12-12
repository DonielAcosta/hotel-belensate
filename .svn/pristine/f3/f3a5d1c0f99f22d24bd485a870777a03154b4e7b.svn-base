<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Habi extends Controller {
	var $mModulo = 'HABI';
	var $titp    = 'HABITACIONES';
	var $tits    = 'HABITACIONES';
	var $url     = 'hospitalidad/habi/';

	function Habi(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'HABI', $ventana=0, $this->titp  );
	}

	function index(){
		$mSQL = 'ALTER TABLE habi
				ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER quejas,
				DROP PRIMARY KEY,
				ADD UNIQUE INDEX habitacion (habit),
				ADD PRIMARY KEY (id);';
		if ( !$this->datasis->iscampo('habi','id') ) {
			$this->db->query($mSQL);
		};

		$mSQL = 'ALTER TABLE thab
				ADD COLUMN `id` INT NULL AUTO_INCREMENT AFTER `descrip`,
				DROP PRIMARY KEY,
				ADD UNIQUE INDEX `tipohab` (`tipo`),
				ADD PRIMARY KEY (`id`);';
		if ( !$this->datasis->iscampo('thab','id') ) {
			$this->db->query($mSQL);
		};
	
	
		$this->datasis->creaintramenu(array('modulo'=>'811','titulo'=>'Habitaciones','mensaje'=>'Control de Habitaciones','panel'=>'HOTEL','ejecutar'=>'hospitalidad/habi','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"bthabi",  "img"=>"images/engrana.png",  "alt" => "Tipos de Habitaciones", "label"=>"Tipos"));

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
		$param['listados']    = $this->datasis->listados('HABI', 'JQ');
		$param['otros']       = $this->datasis->otros('HABI', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('habi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'habi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'habi', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('habi', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '450', '500' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		// Tipos de Habitaciones
		$bodyscript .= '
		$("#bthabi").click(function(){
			$.post("'.site_url('hospitalidad/habi/thabiform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog( { title:"TIPOS DE HABITACIONES", width: 320, height: 400, modal: true } );
				$("#fshow").dialog( "open" );
			});
		});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}


	//******************************************************************
	// Forma para tipos de Habitaciones
	function thabiform(){
		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'hidden'      => 'true',
			'align'       => "'center'",
			'width'       => 20,
			'editable'    => 'false',
			'editoptions' => '{readonly:true,size:10}'
		));

		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'width'       => 60,
			'editable'    => 'true',
			'edittype'    => "'text'",
			'editrules'   => '{required:true}'
		));

		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'width'       => 180,
			'editable'    => 'true',
			'edittype'    => "'text'",
			'editrules'   => '{required:true}'
		));

		$grid->showpager(true);
		$grid->setViewRecords(true);
		$grid->setWidth('300');
		$grid->setHeight('240');

		$grid->setUrlget(site_url('hospitalidad/habi/getthabi/'));
		$grid->setUrlput(site_url('hospitalidad/habi/setthabi/'));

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
	function getthabi(){
		$grid       = $this->jqdatagrid;
		$mWHERE = $grid->geneTopWhere('thab');
		$response   = $grid->getData('thab', array(array()), array(), false, $mWHERE, 'tipo' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	//
	function setthabi(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$tipo   = $this->input->post('tipo');
		$data   = $_POST;
		$check  = 0;

		$id = $this->datasis->dameval('SELECT id FROM thab WHERE tipo='.$this->db->escape($tipo));

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check  = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM thab WHERE tipo=".$this->db->escape($data['tipo'])));
				if ( $check == 0 ){
					$this->db->insert('thab', $data);
					logusu('THAB',"Thab  ".$data['tipo']."' INCLUIDA");
					echo 'Tipo agregado';
				} else
					echo 'Ya existe un registro con ese tipo';
			} else
				echo 'Fallo Agregando!!!';

		} elseif($oper == 'edit') {
			$check = $this->datasis->dameval("SELECT count(*) FROM thab WHERE id <> $id AND tipo=".$this->db->escape($data['tipo']));
			if ( $check == 0 ){
				$this->db->where("id", $id);
				$this->db->update('thab', $data);
				logusu('THAB',"Aplicacion ".$data['tipo']." MODIFICADO");
				echo $data['tipo']." Modificado";
			} else
				echo 'Fallo Agregando!!!';

		} elseif($oper == 'del') {
			$this->db->query("DELETE FROM thab WHERE id=$id ");
			logusu('THAB',"Thab $id ELIMINADA");
			echo "Thab Eliminada";
		};
	}




	//******************************************************************
	// Definicion del Grid o Tabla 
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('habit');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('piso');
		$grid->label('Piso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('telefono');
		$grid->label('Extension');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:7, maxlength: 7 }',
		));


		$grid->addField('servicio');
		$grid->label('Servicios');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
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

/*
		$grid->addField('montoa');
		$grid->label('Montoa');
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


		$grid->addField('montob');
		$grid->label('Montob');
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


		$grid->addField('montoc');
		$grid->label('Montoc');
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
*/

		$grid->addField('ocupada');
		$grid->label('Ocupada');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

/*
		$grid->addField('num_fac');
		$grid->label('Num_fac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('dia1');
		$grid->label('Dia1');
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


		$grid->addField('desc1');
		$grid->label('Desc1');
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


		$grid->addField('dia2');
		$grid->label('Dia2');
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


		$grid->addField('desc2');
		$grid->label('Desc2');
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


		$grid->addField('dia3');
		$grid->label('Dia3');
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


		$grid->addField('desc3');
		$grid->label('Desc3');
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


		$grid->addField('dia4');
		$grid->label('Dia4');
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


		$grid->addField('desc4');
		$grid->label('Desc4');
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

*/
		$grid->addField('estado');
		$grid->label('Estado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('ultima');
		$grid->label('Ultima');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('quejas');
		$grid->label('Quejas');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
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
		$grid->setAdd(    $this->datasis->sidapuede('HABI','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('HABI','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('HABI','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('HABI','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: habiadd, editfunc: habiedit, delfunc: habidel, viewfunc: habishow");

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
		$mWHERE = $grid->geneTopWhere('habi');

		$response   = $grid->getData('habi', array(array()), array(), false, $mWHERE, 'habit' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM habi WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('habi', $data);
					echo "Registro Agregado";

					logusu('HABI',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM habi WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM habi WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE habi SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("habi", $data);
				logusu('HABI',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('habi', $data);
				logusu('HABI',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM habi WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM habi WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM habi WHERE id=$id ");
				logusu('HABI',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'habi');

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

		$edit->habit = new inputField('C&oacute;digo','habit');
		$edit->habit->rule = 'trim|required|callback_chexiste|alpha_dash_slash';
		$edit->habit->mode = 'autohide';
		$edit->habit->size =6;
		$edit->habit->maxlength =4;

		$edit->tipo = new dropdownField("Tipo", "tipo");
		$edit->tipo->option("","");
		$edit->tipo->options("SELECT tipo,descrip FROM thab ORDER BY tipo");
		$edit->tipo->style="width:150px";

		$edit->descrip = new inputField("Descripci&oacute;n", "descrip");
		$edit->descrip->rule = 'trim';
		$edit->descrip->maxlength =40;
		$edit->descrip->size =50;	

		$edit->piso = new inputField('Piso','piso');
		$edit->piso->rule='';
		$edit->piso->size =7;
		$edit->piso->maxlength =5;

		$edit->telefono = new inputField('Extension','telefono');
		$edit->telefono->rule='';
		$edit->telefono->size =9;
		$edit->telefono->maxlength =7;

		$edit->servicio = new inputField('Servicio','servicio');
		$edit->servicio->rule='';
		$edit->servicio->size =42;
		$edit->servicio->maxlength =40;

		$edit->status = new dropdownField("Status", "status");
		$edit->status->option("","");
		$edit->status->options(array("A"=> "Activa","B"=>"Bloqueada","M"=>"Mantenimiento","D"=>"Da&ntilde;ana","S"=>"Salon","C"=>"Comodin"));
		$edit->status->style="width:130px";

		$edit->estado = new dropdownField("Estado", "estado");
		$edit->estado->option("","");
		$edit->estado->options(array("S"=> "SUCIA","L"=>"LIMPIA","A"=>"ARREGLO"));
		$edit->estado->style="width:130px";
				
		$edit->ocupada = new dropdownField("Ocupada", "ocupada");
		$edit->ocupada->option("","");
		$edit->ocupada->options(array("S"=> "SI","N"=>"NO"));
		$edit->ocupada->style="width:60px";

		$edit->dota1 = new inputField('Dotacione 1','dota1');
		$edit->dota1->rule='';
		$edit->dota1->size =42;
		$edit->dota1->maxlength =40;

		$edit->dota2 = new inputField('Dotacione 2','dota2');
		$edit->dota2->rule='';
		$edit->dota2->size =42;
		$edit->dota2->maxlength =40;

		$edit->dota3 = new inputField('Dotacione 3','dota3');
		$edit->dota3->rule='';
		$edit->dota3->size =42;
		$edit->dota3->maxlength =40;

		$edit->dota4 = new inputField('Dotacione 4','dota4');
		$edit->dota4->rule='';
		$edit->dota4->size =42;
		$edit->dota4->maxlength =40;

		$edit->dota5 = new inputField('Dotacione 5','dota5');
		$edit->dota5->rule='';
		$edit->dota5->size =42;
		$edit->dota5->maxlength =40;

/*
		$edit->ultima = new dateonlyField('Ultima','ultima');
		$edit->ultima->rule='chfecha';
		$edit->ultima->calendar=false;
		$edit->ultima->size =10;
		$edit->ultima->maxlength =8;

		$edit->quejas = new textareaField('Quejas','quejas');
		$edit->quejas->rule='';
		$edit->quejas->cols = 70;
		$edit->quejas->rows = 4;
*/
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
			//$data['content']  =  $this->load->view('view_habi', $conten, false);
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
		$dbcodigo = $this->db->escape($codigo);
		$check=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM habi WHERE habit=${dbcodigo}"));
		if ($check > 0){
			$this->validation->set_message('chexiste',"La habitacion ${codigo} ya existe!!");
			return false;
		}else{
			return true;
		}
	}

	function instalar(){
		if (!$this->db->table_exists('habi')) {
			$mSQL="
			CREATE TABLE habi (
				habit    VARCHAR(4)    NOT NULL DEFAULT '',
				tipo     VARCHAR(6)    NULL DEFAULT NULL,
				descrip  VARCHAR(40)   NULL DEFAULT NULL,
				piso     VARCHAR(5)    NULL DEFAULT NULL,
				telefono VARCHAR(7)    NULL DEFAULT NULL,
				servicio VARCHAR(40)   NULL DEFAULT NULL,
				status   CHAR(1)       NULL DEFAULT NULL,
				montoa   DECIMAL(17,2) NULL DEFAULT '0.00',
				montob   DECIMAL(17,2) NULL DEFAULT '0.00',
				montoc   DECIMAL(17,2) NULL DEFAULT '0.00',
				ocupada  CHAR(1)       NULL DEFAULT NULL,
				num_fac  VARCHAR(8)    NULL DEFAULT NULL,
				dia1     INT(11)       NULL DEFAULT NULL,
				desc1    DECIMAL(17,2) NULL DEFAULT '0.00',
				dia2     INT(11)       NULL DEFAULT NULL,
				desc2    DECIMAL(17,2) NULL DEFAULT '0.00',
				dia3     INT(11)       NULL DEFAULT NULL,
				desc3    DECIMAL(17,2) NULL DEFAULT '0.00',
				dia4`    INT(11)       NULL DEFAULT NULL,
				desc4    DECIMAL(17,2) NULL DEFAULT '0.00',
				monto    DECIMAL(17,2) NULL DEFAULT '0.00',
				estado   VARCHAR(10)   NULL DEFAULT NULL,
				ultima   DATE          NULL DEFAULT NULL,
				quejas   MEDIUMTEXT    NULL,
				dota1    VARCHAR(50)   NOT NULL DEFAULT '',
				dota2    VARCHAR(50)   NOT NULL DEFAULT '',
				dota3    VARCHAR(50)   NOT NULL DEFAULT '',
				dota4    VARCHAR(50)   NOT NULL DEFAULT '',
				dota5    VARCHAR(50)   NOT NULL DEFAULT '',
				id       INT(11)       NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX habitacion (habit)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM;
			";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('habi');
		if(!in_array('dota1',$campos)) $this->db->simple_query('ALTER TABLE habi ADD COLUMN dota1 VARCHAR(50)');
		if(!in_array('dota2',$campos)) $this->db->simple_query('ALTER TABLE habi ADD COLUMN dota2 VARCHAR(50)');
		if(!in_array('dota3',$campos)) $this->db->simple_query('ALTER TABLE habi ADD COLUMN dota3 VARCHAR(50)');
		if(!in_array('dota4',$campos)) $this->db->simple_query('ALTER TABLE habi ADD COLUMN dota4 VARCHAR(50)');
		if(!in_array('dota5',$campos)) $this->db->simple_query('ALTER TABLE habi ADD COLUMN dota5 VARCHAR(50)');
	}
}
?>
