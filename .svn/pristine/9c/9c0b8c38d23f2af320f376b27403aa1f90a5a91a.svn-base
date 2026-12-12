<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Clubex extends Controller {
	var $mModulo = 'CLUBEX';
	var $titp    = 'Modulo CLUBEX';
	var $tits    = 'Modulo CLUBEX';
	var $url     = 'ventas/clubex/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CLUBEX', $ventana=0, $this->titp  );
	}

	function index(){
		/*if ( !$this->datasis->iscampo('clubex','id') ) {
			$this->db->query('ALTER TABLE clubex DROP PRIMARY KEY');
			$this->db->query('ALTER TABLE clubex ADD UNIQUE INDEX numero (numero)');
			$this->db->query('ALTER TABLE clubex ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		};*/
		$this->datasis->creaintramenu(array('modulo'=>'14Z','titulo'=>'Club Externos','mensaje'=>'Club Externos','panel'=>'CLUB','ejecutar'=>'ventas/clubex','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>600,'alto'=>1200));
		$this->datasis->modintramenu( 1200, 800, substr($this->url,0,-1) );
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
		$param['listados']    = $this->datasis->listados('CLUBEX', 'JQ');
		$param['otros']       = $this->datasis->otros('CLUBEX', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('clubex', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'clubex', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'clubex', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('clubex', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '700', '1100' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '700', '900' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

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

		$grid->addField('carnet');
		$grid->label('Carnet');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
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


		$grid->addField('condicion');
		$grid->label('Condicion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('area');
		$grid->label('Area');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('actividad');
		$grid->label('Actividad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('fechai');
		$grid->label('Fechai');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('estatus');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('motivor');
		$grid->label('Motivor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('cargo');
		$grid->label('Cargo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('descripc');
		$grid->label('Descripc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('fechar');
		$grid->label('Fechar');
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
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:9, maxlength: 9 }',
		));


		$grid->addField('apellidos');
		$grid->label('Apellidos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('nombres');
		$grid->label('Nombres');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('edocivil');
		$grid->label('Edocivil');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('genero');
		$grid->label('Genero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('nacionalidad');
		$grid->label('Nacionalidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('fnacio');
		$grid->label('Fnacio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('edad');
		$grid->label('Edad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('fijo');
		$grid->label('Fijo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('movil');
		$grid->label('Movil');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));


		$grid->addField('email');
		$grid->label('Email');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('direccion');
		$grid->label('Direccion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('sangre');
		$grid->label('Sangre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('alergias');
		$grid->label('Alergias');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('patologias');
		$grid->label('Patologias');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('medicamentos');
		$grid->label('Medicamentos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));


		$grid->addField('turno');
		$grid->label('Turno');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('horadi');
		$grid->label('Horadi');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('horadf');
		$grid->label('Horadf');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('horati');
		$grid->label('Horati');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('horatf');
		$grid->label('Horatf');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('horani');
		$grid->label('Horani');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('horanf');
		$grid->label('Horanf');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('lunes');
		$grid->label('Lunes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('martes');
		$grid->label('Martes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('miercoles');
		$grid->label('Miercoles');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('jueves');
		$grid->label('Jueves');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('viernes');
		$grid->label('Viernes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('sabado');
		$grid->label('Sabado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('domingo');
		$grid->label('Domingo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('vehiculo');
		$grid->label('Vehiculo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('placa');
		$grid->label('Placa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('estatusv');
		$grid->label('Estatusv');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('modelov');
		$grid->label('Modelov');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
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
		$grid->setAdd(    $this->datasis->sidapuede('CLUBEX','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('CLUBEX','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('CLUBEX','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('CLUBEX','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: clubexadd, editfunc: clubexedit, delfunc: clubexdel, viewfunc: clubexshow");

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
		$mWHERE = $grid->geneTopWhere('clubex');

		$response   = $grid->getData('clubex', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM clubex WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('clubex', $data);
					echo "Registro Agregado";

					logusu('CLUBEX',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM clubex WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM clubex WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE clubex SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("clubex", $data);
				logusu('CLUBEX',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('clubex', $data);
				logusu('CLUBEX',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM clubex WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM clubex WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM clubex WHERE id=$id ");
				logusu('CLUBEX',"Registro ????? ELIMINADO");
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
			$("#fechai").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechar").datepicker({dateFormat:"dd/mm/yy"});
			$("#fnacio").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'clubex');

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

		$edit->carnet = new inputField('Carnet','carnet');
		$edit->carnet->rule='';
		$edit->carnet->style = 'width:90%;height:60px;font-size:18pt;color:#A52A2A;font-weight:bold;text-align:center;';

		$edit->codigo = new inputField('Codigo','codigo');
		$edit->codigo->rule='required';
		$edit->codigo->style = 'width:117px;';
		$edit->codigo->maxlength =10;

		$edit->tipo = new dropdownField('Tipo', 'tipo');
		$edit->tipo->rule = 'trim|required';
		$edit->tipo->option('','Seleccionar');
		$edit->tipo->option('T','TRAB. DEL CLUB');
		$edit->tipo->option('C','CONCESIONARIO');
		$edit->tipo->option('I','INSTRUCTOR');
		$edit->tipo->option('E','EMPLEADO CONC.');
		$edit->tipo->option('A','ALUMNO');
		$edit->tipo->option('O','OTRO');
		$edit->tipo->style = 'width:110px;font-size:7pt;';

		$edit->condicion = new dropdownField('Condicion','condicion');
		$edit->condicion->rule = 'trim|required';
		$edit->condicion->option('','Seleccionar');
		$edit->condicion->option('F','FIJO');
		$edit->condicion->option('C','CONTRATADO');
		$edit->condicion->option('E','EVENTUAL');
		$edit->condicion->option('P','PASAJERO');
		$edit->condicion->option('O','OTRO');
		$edit->condicion->style = 'width:110px;font-size:7pt;';

		$edit->area = new dropdownField('Area','area');
		$edit->area->rule = 'trim|required';
		$edit->area->option('','Seleccionar');
		$edit->area->option('A','ADMINISTRACION');
		$edit->area->option('O','OPERACIONES');
		$edit->area->option('M','MANTENIMIENTO');
		$edit->area->option('D','DEPORTIVO');
		$edit->area->style = 'width:110px;font-size:7pt;';

		$edit->actividad = new dropdownField('Actividad','actividad');
		$edit->actividad->rule = 'trim|required';
		$edit->actividad->option('','Seleccionar');
		$edit->actividad->options('SELECT id, CONCAT(id,\' \',actividad) nombre FROM clubact');
		$edit->actividad->style = 'width:110px;font-size:7pt;';

		$edit->fechai = new dateonlyField('Fechai','fechai');
		$edit->fechai->rule='chfecha|required';
		$edit->fechai->calendar=false;
		$edit->fechai->maxlength =8;
		$edit->fechai->style = 'width:105px;text-align:center;';

		$edit->estatus = new dropdownField('Estatus','estatus');
		$edit->estatus->rule = 'trim|required';
		$edit->estatus->option('','Seleccionar');
		$edit->estatus->option('A','ACTIVO');
		$edit->estatus->option('I','INACTIVO');
		$edit->estatus->option('S','SANCIONADO');
		$edit->estatus->option('R','RETIRADO');
		$edit->estatus->style = 'width:110px;font-size:7pt;';

		$edit->motivor = new inputField('Motivor','motivor');
		$edit->motivor->rule='';
		$edit->motivor->size =15;
		$edit->motivor->maxlength =50;

		$edit->cargo = new dropdownField('Cargo','cargo');
		$edit->cargo->rule = 'trim|required';
		$edit->cargo->option('','Seleccionar');
		$edit->cargo->options('SELECT id, CONCAT(id,\' \',nombre) nombre FROM clubcarg');
		$edit->cargo->style = 'width:110px;font-size:7pt;';

		$edit->descripc = new inputField('Descripc','descripc');
		$edit->descripc->rule='';
		$edit->descripc->style = 'width:118px;';
		$edit->descripc->maxlength =50;

		$edit->fechar = new dateonlyField('Fechar','fechar');
		$edit->fechar->rule='chfecha';
		$edit->fechar->calendar=false;
		$edit->fechar->style = 'width:118px;text-align:center;';
		$edit->fechar->maxlength =8;

		$edit->cedula = new inputField('Cedula','cedula');
		$edit->cedula->rule='trim|required';
		$edit->cedula->size =20;
		$edit->cedula->maxlength =9;

		$edit->apellidos = new inputField('Apellidos','apellidos');
		$edit->apellidos->rule='trim|required';
		$edit->apellidos->size =75;
		$edit->apellidos->maxlength =30;

		$edit->nombres = new inputField('Nombres','nombres');
		$edit->nombres->rule='trim|required';
		$edit->nombres->size =75;
		$edit->nombres->maxlength =30;

		$edit->edocivil = new dropdownField('Edocivil','edocivil');
		$edit->edocivil->rule = 'trim|required';
		$edit->edocivil->option('','Seleccionar');
		$edit->edocivil->option('S','SOLTERO');
		$edit->edocivil->option('C','CASADO');
		$edit->edocivil->option('D','DIVORCIADO');
		$edit->edocivil->option('V','VIUDO');
		$edit->edocivil->style = 'width:140px;font-size:7pt;';

		$edit->genero = new dropdownField('Genero','genero');
		$edit->genero->rule = 'trim|required';
		$edit->genero->option('','Seleccionar');
		$edit->genero->option('M','MASCULINO');
		$edit->genero->option('F','FEMENINO');
		$edit->genero->style = 'width:100px;font-size:7pt;';

		$edit->nacionalidad = new dropdownField('Nacionalidad','nacionalidad');
		$edit->nacionalidad->rule = 'trim|required';
		$edit->nacionalidad->option('','Seleccionar');
		$edit->nacionalidad->options('SELECT id, CONCAT(id,\' \',nacionalidad) nombre FROM clubnaci');
		$edit->nacionalidad->style = 'width:110px;font-size:7pt;';

		$edit->fnacio = new dateonlyField('Fnacio','fnacio');
		$edit->fnacio->rule='chfecha|required';
		$edit->fnacio->calendar=false;
		$edit->fnacio->size =10;
		$edit->fnacio->maxlength =8;
		$edit->fnacio->style= 'text-align:center;';

		$edit->edad = new inputField('Edad','edad');
		$edit->edad->rule='integer|required';
		$edit->edad->css_class='inputonlynum';
		$edit->edad->size =6;
		$edit->edad->maxlength =4;
		$edit->edad->onclick = 'edades();';

		$edit->fijo = new inputField('Fijo','fijo');
		$edit->fijo->rule='integer|required';
		$edit->fijo->size =14;
		$edit->fijo->maxlength =12;

		$edit->movil = new inputField('Movil','movil');
		$edit->movil->rule='integer|required';
		$edit->movil->size =14;
		$edit->movil->maxlength =12;

		$edit->email = new inputField('Email','email');
		$edit->email->rule='';
		$edit->email->size =20;
		$edit->email->maxlength =50;

		$edit->direccion = new textareaField('Direccion','direccion');
		$edit->direccion->rule='required';
		$edit->direccion->cols = 121;
		$edit->direccion->rows = 0;

		$edit->sangre = new dropdownField('TIPO DE SANGRE', 'sangre');
		$edit->sangre->rule = 'trim';
		$edit->sangre->option('','Seleccionar');
		$edit->sangre->option('A+','A+');
		$edit->sangre->option('A-','A-');
		$edit->sangre->option('B+','B+');
		$edit->sangre->option('B-','B-');
		$edit->sangre->option('AB+','AB+');
		$edit->sangre->option('AB-','AB-');
		$edit->sangre->option('O+','O+');
		$edit->sangre->option('O-','O-');
		$edit->sangre->style = 'width:110px;';

		$edit->alergias = new inputField('Alergias','alergias');
		$edit->alergias->rule='';
		$edit->alergias->style = 'width:95%;';

		$edit->patologias = new inputField('Patologias','patologias');
		$edit->patologias->rule='';
		$edit->patologias->style = 'width:90%;';

		$edit->medicamentos = new inputField('Medicamentos','medicamentos');
		$edit->medicamentos->rule='';
		$edit->medicamentos->style = 'width:93%;';

		$edit->turno = new dropdownField('Turno','turno');
		$edit->turno->rule = 'trim';
		$edit->turno->option('','Seleccionar');
		$edit->turno->option('D','DIURNO');
		$edit->turno->option('N','NOCTURNO');
		$edit->turno->option('T','TODOS');
		$edit->turno->style = 'width:110px;';

		$edit->horadi = new inputField('Horadi','horadi');
		$edit->horadi->rule='required';
		$edit->horadi->size =10;
		$edit->horadi->maxlength =8;
		$edit->horadi->style='text-align:center;';
		$edit->horadi->insertValue = date('08:00:00');
		$edit->horadi->type = "time";

		$edit->horadf = new inputField('Horadf','horadf');
		$edit->horadf->rule='required';
		$edit->horadf->size =10;
		$edit->horadf->maxlength =8;
		$edit->horadf->style='text-align:center;';
		$edit->horadf->insertValue = date('12:00:00');
		$edit->horadf->type = "time";

		$edit->horati = new inputField('Horati','horati');
		$edit->horati->rule='required';
		$edit->horati->size =10;
		$edit->horati->maxlength =8;
		$edit->horati->style='text-align:center;';
		$edit->horati->insertValue = date('14:00:00');
		$edit->horati->type = "time";

		$edit->horatf = new inputField('Horatf','horatf');
		$edit->horatf->rule='required';
		$edit->horatf->size =10;
		$edit->horatf->maxlength =8;
		$edit->horatf->style='text-align:center;';
		$edit->horatf->insertValue = date('18:00:00');
		$edit->horatf->type = "time";

		$edit->horani = new inputField('Horani','horani');
		$edit->horani->rule='required';
		$edit->horani->size =10;
		$edit->horani->maxlength =8;
		$edit->horani->style='text-align:center;';
		$edit->horani->insertValue = date('18:00:00');
		$edit->horani->type = "time";

		$edit->horanf = new inputField('Horanf','horanf');
		$edit->horanf->rule='required';
		$edit->horanf->size =10;
		$edit->horanf->maxlength =8;
		$edit->horanf->style='text-align:center;';
		$edit->horanf->insertValue = date('00:00:00');
		$edit->horanf->type = "time";

		$edit->lunes = new checkboxField('Lunes', 'lunes', 'S','N');
		$edit->lunes->insertValue='S';
		$edit->lunes->rule='enum[S,N]';

		$edit->martes = new checkboxField('Martes', 'martes', 'S','N');
		$edit->martes->insertValue='S';
		$edit->martes->rule='enum[S,N]';

		$edit->miercoles = new checkboxField('Miercoles', 'miercoles', 'S','N');
		$edit->miercoles->insertValue='S';
		$edit->miercoles->rule='enum[S,N]';

		$edit->jueves = new checkboxField('Jueves', 'jueves', 'S','N');
		$edit->jueves->insertValue='S';
		$edit->jueves->rule='enum[S,N]';

		$edit->viernes = new checkboxField('Viernes', 'viernes', 'S','N');
		$edit->viernes->insertValue='S';
		$edit->viernes->rule='enum[S,N]';

		$edit->sabado = new checkboxField('Sabado', 'sabado', 'S','N');
		$edit->sabado->insertValue='S';
		$edit->sabado->rule='enum[S,N]';

		$edit->domingo = new checkboxField('Domingo', 'domingo', 'S','N');
		$edit->domingo->insertValue='S';
		$edit->domingo->rule='enum[S,N]';

		$edit->vehiculo = new dropdownField('Vehiculo','vehiculo');
		$edit->vehiculo->rule = 'trim';
		$edit->vehiculo->option('S','SI');
		$edit->vehiculo->option('N','NO');
		$edit->vehiculo->style = 'width:110px;';
		$edit->vehiculo->onchange = 'vehicambia();';

		$edit->placa = new inputField('Placa','placa');
		$edit->placa->rule='';
		$edit->placa->style = 'width:110px;';

		$edit->estatusv = new inputField('Estatusv','estatusv');
		$edit->estatusv->rule='';
		$edit->estatusv->size =75;
		$edit->estatusv->maxlength =50;

		$edit->modelov = new inputField('Modelov','modelov');
		$edit->modelov->rule='';
		$edit->modelov->style = 'width:110px;';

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
			$data['content']  =  $this->load->view('view_clubex', $conten, false);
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
		if (!$this->db->table_exists('clubex')) {
			$mSQL="CREATE TABLE `clubex` (
			  `carnet` char(10) NOT NULL DEFAULT '' COMMENT 'Nro de carnet de la persona',
			  `codigo` char(10) NOT NULL DEFAULT '' COMMENT 'Codigo de la persona',
			  `tipo` char(1) NOT NULL DEFAULT '1' COMMENT '(T)Trabajador Club, (C)Concesionario, (I)Instructor, (E)Empleado conce. (A)Alumno, (O)Otro',
			  `condicion` char(1) NOT NULL DEFAULT '1' COMMENT '(F)Fijo, (C)Contratado, (E)Eventual, (P)pasajero, (O)Otro',
			  `area` char(1) NOT NULL DEFAULT '1' COMMENT '(A)Administracion, (O)Operaciones, (M)Mantenimiento, (D)Deportivo',
			  `actividad` char(1) NOT NULL DEFAULT '1' COMMENT 'Tabla de actividades clubact',
			  `fechai` date NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de ingreso',
			  `estatus` char(1) NOT NULL DEFAULT 'A' COMMENT '(A)Activo, (I)Inactivo, (S)Sancionado, (R)Retirado',
			  `motivor` char(50) NOT NULL DEFAULT '' COMMENT 'Motivo de retiro',
			  `cargo` char(1) NOT NULL DEFAULT '' COMMENT 'Tabla cargos clubcarg',
			  `descripc` char(50) NOT NULL DEFAULT '' COMMENT 'Descripcion del cargo',
			  `fechar` date NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de retiro',
			  `cedula` char(9) NOT NULL DEFAULT '' COMMENT 'Cedula de la persona',
			  `apellidos` char(30) NOT NULL DEFAULT '' COMMENT 'Apellidos de la persona',
			  `nombres` char(30) NOT NULL DEFAULT '' COMMENT 'Nombres de la persona',
			  `edocivil` char(1) NOT NULL DEFAULT '' COMMENT '(S)Soltero, (C)Casado, (D)Divorciado, (V)Viudo',
			  `genero` char(1) NOT NULL DEFAULT '' COMMENT '(M)Masculino, (F)Femenino',
			  `nacionalidad` char(1) NOT NULL DEFAULT '' COMMENT 'Tabla clubnaci',
			  `fnacio` date NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de nacimiento',
			  `edad` tinyint(4) NOT NULL DEFAULT 0 COMMENT 'Edad',
			  `fijo` char(12) NOT NULL DEFAULT '' COMMENT 'Telefono fijo',
			  `movil` char(12) NOT NULL DEFAULT '' COMMENT 'Telefono movil',
			  `email` char(50) NOT NULL DEFAULT '' COMMENT 'Correo electronico',
			  `direccion` text NOT NULL DEFAULT '' COMMENT 'Direccion de residencia',
			  `sangre` char(10) NOT NULL DEFAULT '' COMMENT 'Tipo de Sangre',
			  `alergias` char(200) NOT NULL DEFAULT '' COMMENT 'Condicion alergica',
			  `patologias` char(200) NOT NULL DEFAULT '' COMMENT 'Patologias medicas',
			  `medicamentos` char(200) NOT NULL DEFAULT '' COMMENT 'Medicamentos que toma',
			  `turno` char(1) NOT NULL DEFAULT '' COMMENT '(D)Diurno, (N)Nocturno, (T)Tarde',
			  `horadi` time NOT NULL DEFAULT '00:00:00' COMMENT 'Horario diurno inicio',
			  `horadf` time NOT NULL DEFAULT '00:00:00' COMMENT 'Harario diurno fin',
			  `horati` time NOT NULL DEFAULT '00:00:00' COMMENT 'Horario tarde inicio',
			  `horatf` time NOT NULL DEFAULT '00:00:00' COMMENT 'Horario tarde fin',
			  `horani` time NOT NULL DEFAULT '00:00:00' COMMENT 'Horario nocturno inicio',
			  `horanf` time NOT NULL DEFAULT '00:00:00' COMMENT 'Horario nocturno fin',
			  `lunes` char(1) NOT NULL DEFAULT 'S',
			  `martes` char(1) NOT NULL DEFAULT 'S',
			  `miercoles` char(1) NOT NULL DEFAULT 'S',
			  `jueves` char(1) NOT NULL DEFAULT 'S',
			  `viernes` char(1) NOT NULL DEFAULT 'S',
			  `sabado` char(1) NOT NULL DEFAULT 'S',
			  `domingo` char(1) NOT NULL DEFAULT 'S',
			  `vehiculo` char(1) NOT NULL DEFAULT 'S' COMMENT '(S/N)Posee vehiculo',
			  `placa` char(10) NOT NULL DEFAULT '' COMMENT 'Placa del vehiculo',
			  `estatusv` char(50) NOT NULL DEFAULT '' COMMENT 'Estatus en que se encuentra el vehiculo',
			  `modelov` char(50) NOT NULL DEFAULT '' COMMENT 'Modelo del vehiculo',
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `carnet` (`carnet`),
			  UNIQUE KEY `codigo` (`codigo`),
			  UNIQUE KEY `cedula` (`cedula`)
			) ENGINE=Aria DEFAULT CHARSET=utf8mb4 PAGE_CHECKSUM=1 COMMENT='Club Externos'";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('clubex');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
