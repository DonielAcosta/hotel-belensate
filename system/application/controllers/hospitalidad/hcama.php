<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Hcama extends Controller {
	var $mModulo = 'HCAMA';
	var $titp    = 'Ama de llaves';
	var $tits    = 'Ama de llaves';
	var $url     = 'hospitalidad/hcama/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'HCAMA', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'827','titulo'=>'Ama de llaves','mensaje'=>'Ama de llaves','panel'=>'REGISTROS','ejecutar'=>'hospitalidad/hcama','target'=>'popu','visible'=>'S','pertenece'=>'8','ancho'=>1000,'alto'=>600));
		$this->datasis->modintramenu( 1000, 600, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array("id"=>"genelista",  "img"=>"assets/default/images/database_table.png", "alt" => "Generar tabla",   "label"=>"Generar Lista"));
		$grid->wbotonadd(array("id"=>"lista",      "img"=>"assets/default/images/print.png",          "alt" => "Imprimir Lista",  "label"=>"Imprimir Lista"));
		$grid->wbotonadd(array("id"=>"registrar",  "img"=>"assets/default/images/finished-work.png",  "alt" => "Ingresar Lista", "label"=>"Ingresar Lista"));
		$grid->wbotonadd(array("id"=>"cargos",     "img"=>"images/editar.png",  "alt" => "Cargos a habitaciones", "label"=>"Cargos "));
		$grid->wbotonadd(array("id"=>"vercargos",  "img"=>"assets/default/images/print.png",          "alt" => "Ver e imprimir cargos", "label"=>"Ver Cargos"));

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
		$param['listados']    = $this->datasis->listados('HCAMA', 'JQ');
		$param['otros']       = $this->datasis->otros('HCAMA', 'JQ');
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

		$bodyscript .= '
		$("#lista").click(
			function(){
				window.open(\''.site_url('formatos/ver/HCAMALIS/').'/\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
		});
		';

		$bodyscript .= '
		$("#genelista").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var mreca ={
				state0: {
					html: "<h1>Generar Lista del dia </h1>Fecha: <input type=\'text\' id=\'mfechac\' name=\'mfechac\' size=\'10\' class=\'input\' value=\''.date('d-m-Y').'\'>",
					buttons: { Proceder: true, Cancelar: false },
					submit: function(e,v,m,f){
						if(v){
							$.prompt.goToState(\'state2\');
							$.post("'.site_url('hospitalidad/hcama/genelista').'/"+f.mfechac, 
								function(data){
									$(\'#in_prome2\').html(data);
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
					html: "<h1>Generando </h1><img src=\''.site_url('images').'/doggydig.gif\'>  Por favor espere...",
					buttons: {},
					submit: function(e,v,m,f){ return false; }
				}
			};

			$.prompt(mreca);
			$("#mfechac").datepicker({dateFormat:"dd-mm-yy"});

		});';

		$mSQL="SELECT DISTINCT piso, piso desca FROM habi";
		$piso = $this->datasis->llenaopciones($mSQL, false, 'piso', 'width:80px');
		$piso = str_replace('"',"'",$piso);

		$mSQL2 = '
		SELECT vendedor, CONCAT(nombre," ",vendedor) nombre 
		FROM vend 
		WHERE tipo = "K"
		';
		$camarera = $this->datasis->llenaopciones($mSQL2, false, 'camarera', 'width:360px;max-width:100%');
		$camarera = str_replace('"',"'",$camarera);

		$bodyscript .= '
		$("#registrar").click( function(){
				var mcome1 = "<h1>Chequeo de Habitaciones</h1>"+
					"<table style=\'width:100%;border-collapse:collapse\'>"+
					"<tr><td style=\'padding:6px 10px 6px 0;white-space:nowrap;vertical-align:middle\'>Ubicacion/Area:</td>"+
					"<td style=\'padding:6px 0;width:100%\'>'.$piso.'</td></tr>"+
					"<tr><td style=\'padding:6px 10px 6px 0;white-space:nowrap;vertical-align:middle\'>Camarera:</td>"+
					"<td style=\'padding:6px 0\'>'.$camarera.'</td></tr>"+
					"<tr><td style=\'padding:6px 10px 6px 0;white-space:nowrap;vertical-align:middle\'>Fecha:</td>"+
					"<td style=\'padding:6px 0\'><input type=\'text\' id=\'mfechad\' name=\'mfechad\' size=\'10\' class=\'input\' value=\''.date('d-m-Y').'\'></td></tr>"+
					"</table>";
				var mprepbusca =
				{
					state0: {
						html: mcome1,
						position: { width: 520 },
						buttons: { Buscar: 2, Cancelar: 0 },
						submit: function(e,v,m,f){
							if (v >= 1) {
								if(f.piso != ""){
									window.open(\''.site_url('hospitalidad/hcama/ingresalista').'/\'+f.piso+"/"+f.camarera+"/"+f.mfechad, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
									return true;
								}else{
									$.prompt("<h1>Por favor Seleccione una camarera y Area</h1>");
									return false;
								}
							}
						}
					}
				}
				$.prompt(mprepbusca);
				$("#mfechad").datepicker({dateFormat:"dd-mm-yy"});
			});';


		$mSQL = "
			SELECT grupo, CONCAT(cod_gas,' ',descrip) descrip 
			FROM hgas 
			WHERE grupo IS NOT NULL AND grupo <> ''";
		$cgrupo = $this->datasis->llenaopciones($mSQL, true, 'mgrupo');
		$cgrupo = str_replace('"',"'",$cgrupo);

		$mSQL = "
		SELECT b.localiza, concat(MID(a.habit,2,10),' ',a.descrip) desca 
		FROM habi a
		JOIN hres b ON a.habit=b.habit AND b.checkin>0 AND b.checkout=0
		WHERE status='A' AND a.ocupada='S' AND MID(a.habit,1,1)<>'Z'
		ORDER BY LPAD(MID(a.habit,2,10),3,'0')";
		$habio = $this->datasis->llenaopciones($mSQL, true, 'mhabio');
		$habio = str_replace('"',"'",$habio);

		$bodyscript .= '
		$("#cargos").click( function(){
			var mcome2 = "<h1>Cargo Compuesto</h1>"+
				"<p style=\'background:#ADD5DC;font-size:12pt;\'>Seleccione el grupo de Cargo.</p>"+
				"<center><table>"+
				"<tr><td>Habitacion: </td><td>'.$habio.'</td></tr>"+
				"<tr><td>Cargo: </td><td>'.$cgrupo.'</td></tr>"+
				"</table></center><br/><br>";

			var mpcargo =
				{
					state0: {
						html: mcome2,
						position: { width: 500 },
						buttons: { "Aceptar": 1, "Cancelar": 0 },
						focus: 1,
						submit: function(e,v,m,f){
							if ( v == 0){ 
								$.prompt.close();
							} else if (v==1) {
								e.preventDefault();
								window.open(\''.site_url('hospitalidad/hres/cargocomp').'/\'+f.mgrupo+\'/\'+f.mhabio, \'_blank\', \'width=760,height=720,scrollbars=yes,status=yes,resizable=yes\');
								$.prompt.close();
							}
						}
					}
				}
			$.prompt(mpcargo);
		});';

		$bodyscript .= '
		$("#vercargos").click( function(){
			var mcome3 = "<h1>Ver / Imprimir Cargos</h1>"+
				"<table style=\'width:100%;border-collapse:collapse\'>"+
				"<tr><td style=\'padding:6px 10px 6px 0;white-space:nowrap\'>Fecha:</td>"+
				"<td style=\'padding:6px 0\'><input type=\'text\' id=\'mfechav\' name=\'mfechav\' size=\'10\' class=\'input\' value=\''.date('d-m-Y').'\'></td></tr>"+
				"</table>"+
				"<p style=\'color:#5b6b7c;font-size:12px;margin:8px 0 0\'>Muestra las notas de consumo cargadas ese dia.</p>";
			var mpvercargos = {
				state0: {
					html: mcome3,
					position: { width: 420 },
					buttons: { "Buscar": 1, "Cancelar": 0 },
					focus: 1,
					submit: function(e,v,m,f){
						if (v == 1) {
							if (f.mfechav == "") {
								$.prompt("<h1>Indique la fecha</h1>");
								return false;
							}
							window.open(\''.site_url('hospitalidad/hcama/vercargos').'/\'+f.mfechav, \'_blank\', \'width=980,height=720,scrollbars=yes,status=yes,resizable=yes\');
							return true;
						}
					}
				}
			};
			$.prompt(mpvercargos);
			$("#mfechav").datepicker({dateFormat:"dd-mm-yy"});
		});
		';

		$bodyscript .= $this->jqdatagrid->bsshow('hcama', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'hcama', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'hcama', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('hcama', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '600', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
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

		$grid->addField('piso');
		$grid->label('Area');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));

		$grid->addField('habit');
		$grid->label('Habitacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('camarera');
		$grid->label('Camarera');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

/*
		$grid->addField('personas');
		$grid->label('Personas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:3, maxlength: 3 }',
		));
*/

		$grid->addField('equipaje');
		$grid->label('Equipaje');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

/*
		$grid->addField('bloqueada');
		$grid->label('Bloqueada');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));
*/

		$grid->addField('ocupada');
		$grid->label('Ocupada');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('sucia');
		$grid->label('Limpia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('limpiada');
		$grid->label('Limpiada');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('toallas');
		$grid->label('Toallas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'

		));

		$grid->addField('tmano');
		$grid->label('T/Mano');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('alfombrines');
		$grid->label('Alfombrines');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('agua');
		$grid->label('Agua');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('papels');
		$grid->label('Papel');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('amenities');
		$grid->label('Amenities');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('observa');
		$grid->label('Observa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));


		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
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

		$grid->setOndblClickRow(''); //show/hide navigations buttons
		$grid->setAdd(    false );   //$this->datasis->sidapuede('HCAMA','INCLUIR%' ));
		$grid->setEdit(   false );   //$this->datasis->sidapuede('HCAMA','MODIFICA%'));
		$grid->setDelete( false );   //$this->datasis->sidapuede('HCAMA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('HCAMA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: hcamaadd, editfunc: hcamaedit, delfunc: hcamadel, viewfunc: hcamashow");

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
		$mWHERE = $grid->geneTopWhere('hcama');

		$response   = $grid->getData('hcama', array(array()), array(), false, $mWHERE, 'fecha','desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM hcama WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('hcama', $data);
					echo "Registro Agregado";

					logusu('HCAMA',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM hcama WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM hcama WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE hcama SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("hcama", $data);
				logusu('HCAMA',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('hcama', $data);
				logusu('HCAMA',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM hcama WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM hcama WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM hcama WHERE id=$id ");
				logusu('HCAMA',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'hcama');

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

		$edit->habit = new inputField('Habit','habit');
		$edit->habit->rule='';
		$edit->habit->size =12;
		$edit->habit->maxlength =10;

		$edit->equipaje = new inputField('Equipaje','equipaje');
		$edit->equipaje->rule='';
		$edit->equipaje->size =3;
		$edit->equipaje->maxlength =1;

		$edit->acomp = new inputField('Personas','acomp');
		$edit->acomp->rule='integer';
		$edit->acomp->css_class='inputonlynum';
		$edit->acomp->size =5;
		$edit->acomp->maxlength =3;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->tipo = new inputField('Tipo','tipo');
		$edit->tipo->rule='';
		$edit->tipo->size =3;
		$edit->tipo->maxlength =1;

		$edit->cambio = new inputField('Cambio','cambio');
		$edit->cambio->rule='';
		$edit->cambio->size =3;
		$edit->cambio->maxlength =1;

		$edit->arreglo = new inputField('Arreglo','arreglo');
		$edit->arreglo->rule='';
		$edit->arreglo->size =3;
		$edit->arreglo->maxlength =1;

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
			//$data['content']  =  $this->load->view('view_hcama', $conten, false);
		}
	}

	//******************************************************************
	// Para ingresar las listas de los estatus de las habitaciones
	function ingresalista($piso, $camarera, $fecha){
		$nombre  = $this->datasis->dameval('SELECT nombre FROM vend WHERE vendedor ="'.$camarera.'"');
		$fecha   = substr(human_to_dbdate($fecha),0,10);
 
		$mSQL = '
			SELECT a.* 
			FROM hcama a 
			JOIN habi b ON a.habit = b.habit 
			WHERE fecha = ? AND b.piso = ? 
			ORDER BY MID(a.habit,2,3)';

		$query = $this->db->query($mSQL, [$fecha, $piso]);
		
		$data = array();

		if ($query->num_rows() > 0) {
			$mSQL = 'SELECT vendedor, CONCAT(nombre," ",vendedor) nombre FROM vend WHERE tipo = "K" ORDER BY nombre ';
			$opti  = $this->datasis->llenaopciones($mSQL, false, 'camareras" onchange="camarera(this)','', array(), 'N');
			$opti  = str_replace('"',"'",$opti);
			
			$usuario = $this->secu->usuario();
			$mSQL = '
			UPDATE hcama a 
			JOIN habi b ON a.habit = b.habit 
			SET a.camarera = ?,
			    a.usuario  = ?,
			    a.horac    = DATE_FORMAT(NOW(), "%H:%i:%s"),
			    a.estampa  = NOW()
			WHERE a.fecha = ? AND b.piso = ? ';
			$this->db->query($mSQL, [$camarera, $usuario, $fecha, $piso ]);
	
			$salida = "
			<div class='hcama-wrap'>
				<div class='hcama-hero'><h1>Ama de Llaves</h1></div>
				<div class='hcama-meta'>
					<span class='hcama-chip'>Camarera <strong>".htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8')."</strong></span>
					<span class='hcama-chip'>Fecha <strong>".htmlspecialchars($fecha, ENT_QUOTES, 'UTF-8')."</strong></span>
					<span class='hcama-chip'>Piso <strong>".htmlspecialchars($piso, ENT_QUOTES, 'UTF-8')."</strong></span>
				</div>
				<div class='hcama-panel'>
				<div class='hcama-table-wrap'>
				<table class='hcama-table'>
					<thead>
					<tr class='hcama-groups'>
						<th>&nbsp;</th>
						<th class='hcama-group-cond' colspan='3'>Condiciones</th>
						<th class='hcama-group-acc' colspan='7'>Acciones</th>
						<th>&nbsp;</th>
					</tr>
					<tr class='hcama-cols'>
						<th>Habitaci&oacute;n</th>
						<th class='hcama-sep'>Equipaje</th>
						<th>Estado</th>
						<th>Condici&oacute;n</th>
						<th class='hcama-sep'>Servicio</th>
						<th>Toallas</th>
						<th>T. de Mano</th>
						<th>Alfombr&iacute;n</th>
						<th>Agua</th>
						<th>Papel</th>
						<th>Amenities</th>
						<th class='hcama-sep'>Observaci&oacute;n</th>
					</tr>
					</thead>
					<tbody>";
			foreach( $query->result_array() as  $row ) {
				$habit = htmlspecialchars($row['habit'], ENT_QUOTES, 'UTF-8');
				$observa = htmlspecialchars(isset($row['observa']) ? $row['observa'] : '', ENT_QUOTES, 'UTF-8');
				$ocupada_cls = ($row['ocupada'] == 'S') ? 'is-ocupada' : 'is-vacante';
				$ocupada_txt = ($row['ocupada'] == 'S') ? 'Ocupada' : 'Vacante';
				$sucia_cls   = ($row['sucia'] == 'S') ? 'is-limpia' : 'is-sucia';
				$sucia_txt   = ($row['sucia'] == 'S') ? 'Limpia' : 'Sucia';
				$limp_cls    = ($row['limpiada'] == 'S') ? 'is-limpiada' : 'is-sin-cambio';
				$limp_txt    = ($row['limpiada'] == 'S') ? 'Limpia' : 'Sin cambio';

				$salida .= "
				<tr>
					<td class='hcama-habit'><input type='hidden' value='".$habit."' id='habit_".$habit."'>".$habit."</td>
					<td class='hcama-sep'>
						<label class='hcama-check'>
							<input type='checkbox' value='S' onclick=\"enviar('equipaje','".$fecha."', '".$habit."',this.checked)\"".($row['equipaje'] == 'S' ? ' checked' : '').">
						</label>
					</td>
					<td>
						<label class='hcama-check'>
							<input type='checkbox' value='S' onclick=\"enviar('ocupada','".$fecha."', '".$habit."',this.checked)\"".($row['ocupada'] == 'S' ? ' checked' : '').">
							<span id='ocupada_".$habit."' class='hcama-badge ".$ocupada_cls."'>".$ocupada_txt."</span>
						</label>
					</td>
					<td>
						<label class='hcama-check'>
							<input type='checkbox' value='S' onclick=\"enviar('sucia','".$fecha."', '".$habit."',this.checked)\"".($row['sucia'] == 'S' ? ' checked' : '').">
							<span id='sucia_".$habit."' class='hcama-badge ".$sucia_cls."'>".$sucia_txt."</span>
						</label>
					</td>
					<td class='hcama-sep'>
						<label class='hcama-check'>
							<input type='checkbox' value='S' onclick=\"enviar('limpiada','".$fecha."', '".$habit."',this.checked)\"".($row['limpiada'] == 'S' ? ' checked' : '').">
							<span id='limpiada_".$habit."' class='hcama-badge ".$limp_cls."'>".$limp_txt."</span>
						</label>
					</td>
					<td><input type='number' onchange=\"enviar('toallas','".$fecha."', '".$habit."',this.value)\" value='".$row['toallas']."' min='0' max='10'></td>
					<td><input type='number' onchange=\"enviar('tmano','".$fecha."', '".$habit."',this.value)\" value='".$row['tmano']."' min='0' max='10'></td>
					<td><input type='number' onchange=\"enviar('alfombrines','".$fecha."', '".$habit."',this.value)\" value='".$row['alfombrines']."' min='0' max='10'></td>
					<td><input type='number' onchange=\"enviar('agua','".$fecha."', '".$habit."',this.value)\" value='".$row['agua']."' min='0' max='10'></td>
					<td><input type='number' onchange=\"enviar('papels','".$fecha."', '".$habit."',this.value)\" value='".$row['papels']."' min='0' max='10'></td>
					<td><input type='number' onchange=\"enviar('amenities','".$fecha."', '".$habit."',this.value)\" value='".$row['amenities']."' min='0' max='10'></td>
					<td class='hcama-sep'><textarea onchange=\"enviar('observa','".$fecha."', '".$habit."',this.value)\" rows='1'>".$observa."</textarea></td>
				</tr>";
			}
			$aimagen1 = ['src'=>'assets/default/images/print.png','height'=>18,'alt'=>'Imprimir','title'=>'Imprimir','border'=>'0'];
			$aimagen2 = ['src'=>'images/arrow_left.png','height'=>18,'alt'=>'Regresar','title'=>'Regresar','border'=>'0'];
			$salida .= "</tbody></table>
			</div>
			<div class='hcama-actions'>
				<a class='hcama-btn' href='#' onclick='regresar();return false;'>".img($aimagen2)."Regresar</a>
				<a class='hcama-btn hcama-btn-primary' href='#' onclick='imprime();return false;'>".img($aimagen1)."Imprimir</a>
			</div>
			</div>
			</div>";

		} else {
			$salida = "<div class='hcama-wrap'><div class='hcama-hero'><h1>Ama de Llaves</h1></div><div class='hcama-empty'>No hay registros para la fecha <strong>".htmlspecialchars($fecha, ENT_QUOTES, 'UTF-8')."</strong> y piso <strong>".htmlspecialchars($piso, ENT_QUOTES, 'UTF-8')."</strong>.</div></div>";
		}

		$data = array();
		$data['header']  = '';
		$data['content'] = $salida;
		$data['footer']  = '';

		$data['script']  = script('jquery-min.js');
		$data['script'] .= phpscript('nformat.js');

		$script ="
		<script>
			function setBadge(id, text, cls){
				var el = document.getElementById(id);
				if(!el){ return; }
				el.textContent = text;
				el.className = 'hcama-badge ' + cls;
			}

			function enviar(campo, fecha, habit, valor){
				if (valor===true){
					valor='S';
				} else if (valor===false){
					valor='N';
				}

				if (campo=='ocupada'){
					if (valor=='S'){
						setBadge(campo+'_'+habit, 'Ocupada', 'is-ocupada');
					} else {
						setBadge(campo+'_'+habit, 'Vacante', 'is-vacante');
					}
				}

				if (campo=='sucia'){
					if (valor=='S'){
						setBadge(campo+'_'+habit, 'Limpia', 'is-limpia');
					} else {
						setBadge(campo+'_'+habit, 'Sucia', 'is-sucia');
					}
				}

				if (campo=='limpiada'){
					if (valor=='S'){
						setBadge(campo+'_'+habit, 'Limpia', 'is-limpiada');
					} else {
						setBadge(campo+'_'+habit, 'Sin cambio', 'is-sin-cambio');
					}
				}

				$.post('".site_url('hospitalidad/hcama/enviar')."/',{ campo: campo, fecha: fecha, habit: habit, valor:valor});
			}

			function regresar(){
				window.location.replace('".site_url('hospitalidad/hcama')."');
			}

			function imprime(){
				window.open('".site_url('formatos/ver/HCAMARES').'/'.$piso.'/'.$fecha."', '_blank', 'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)');
			}
		</script>";

		$data['script'] .= $script;
		$data['style']   = style('hospitalidad.css');
		$data['panel']   = '';
		$data['title']   = heading('Chequeo de Habitaciones');

		$this->load->view('view_ventanasjq', $data);

	}

	//******************************************************************
	// Popula la data del dia
	function genelista($fecha){
		$fecha = substr(human_to_dbdate($fecha),0,10);  //date('Y-m-d');
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM hcama WHERE fecha ="'.$fecha.'"');

		if($hay > 0){
			echo 'Lista ya generada previamente '.$fecha;
			$mSQL = '
			INSERT IGNORE INTO hcama (habit,fecha,	piso, status, ocupa, estado, hora)
			SELECT  habit, "'.$fecha.'" fecha, piso, status, ocupada, estado, curtime()
			FROM habi
			WHERE comodin<>"S"';
			$this->db->query($mSQL);
		}else{
			$mSQL = '
			INSERT INTO hcama (habit,fecha,	piso, status, ocupa, estado, hora)
			SELECT  habit, "'.$fecha.'" fecha, piso, status, ocupada, estado, curtime()
			FROM habi
			WHERE comodin<>"S"';
			$this->db->query($mSQL);
			echo 'Lista generada '.$fecha;
		}
	}

	//******************************************************************
	// Ver e imprimir cargos compuestos cargados
	function vercargos($fecha = ''){
		if ($fecha == '') {
			$fecha = date('d-m-Y');
		}
		$fecha = str_replace('_', '-', $fecha);
		if (strpos($fecha, '-') !== false && strlen($fecha) == 10 && substr($fecha, 2, 1) == '-') {
			$fechadb = human_to_dbdate($fecha);
		} else {
			$fechadb = substr($fecha, 0, 10);
			$fecha   = dbdate_to_human($fechadb);
		}
		$dbfecha = $this->db->escape($fechadb);

		$mSQL = "
			SELECT a.id, a.numero, a.fecha, a.hora,
			       COALESCE(NULLIF(b.habit,''), a.orden) AS habit,
			       a.nombre, a.gtotal, a.gtotald, a.usuario, a.localiza,
			       COALESCE(b.desca, a.observa) AS servicio,
			       b.codigoa
			FROM snte a
			LEFT JOIN hcon b ON b.refe = a.numero
			WHERE a.fecha = ${dbfecha}
			  AND a.tipo = 'C'
			  AND a.observa LIKE 'CONSUMO DE%'
			ORDER BY a.id DESC
		";
		$query = $this->db->query($mSQL);
		$rows  = $query->result_array();
		$cant  = count($rows);

		$html  = "<div class='vc-wrap'>";
		$html .= "<div class='vc-toolbar'>";
		$html .= "<div class='vc-meta'>";
		$html .= "<span class='vc-chip'>Fecha: <strong>".htmlspecialchars($fecha)."</strong></span>";
		$html .= "<span class='vc-chip'>Cargos: <strong>${cant}</strong></span>";
		$html .= "</div></div>";

		$html .= "<div class='vc-panel'>";
		if ($cant == 0) {
			$html .= "<div class='vc-empty'><strong>Sin cargos</strong>No hay notas de consumo cargadas para esta fecha.</div>";
		} else {
			$html .= "<table class='vc-table'><thead><tr>";
			$html .= "<th>Nota</th><th>Hab.</th><th>Servicio</th><th>Cliente</th><th style='text-align:right'>Monto \$</th><th style='text-align:right'>Acciones</th>";
			$html .= "</tr></thead><tbody>";
			foreach ($rows as $r) {
				$id     = intval($r['id']);
				$numero = htmlspecialchars($r['numero']);
				$habit  = htmlspecialchars($r['habit']);
				$serv   = htmlspecialchars($r['servicio']);
				$nombre = htmlspecialchars($r['nombre']);
				$monto  = nformat($r['gtotald'], 2);
				$urlver = site_url('formatos/verhtml/SNTE/'.$id.'/N');
				$urlimp = site_url('formatos/ver/SNTE/'.$id.'/N');
				$html .= "<tr>";
				$html .= "<td class='col-num'>${numero}</td>";
				$html .= "<td class='col-hab'>${habit}</td>";
				$html .= "<td class='col-serv' title='${serv}'>${serv}</td>";
				$html .= "<td class='col-cli' title='${nombre}'>${nombre}</td>";
				$html .= "<td class='col-monto'>${monto}</td>";
				$html .= "<td class='col-acc'>";
				$html .= "<a class='vc-btn vc-btn-ver' href='${urlver}' target='_blank'>Ver</a>";
				$html .= "<a class='vc-btn vc-btn-print' href='${urlimp}' target='_blank'>Imprimir</a>";
				$html .= "</td>";
				$html .= "</tr>";
			}
			$html .= "</tbody></table>";
		}
		$html .= "</div></div>";

		$data['content'] = $html;
		$data['style']   = style('hospitalidad.css');
		$data['head']    = script('jquery.js');
		$data['title']   = heading('Cargos cargados');
		$this->load->view('view_ventanas', $data);
	}

	//******************************************************************
	// Funciones que actualiza hcama
    function enviar(){
		$campo = $this->input->post('campo');
		$fecha = $this->input->post('fecha');
		$habit = $this->input->post('habit');
		$valor = $this->input->post('valor');

		$permitidos = array(
			'equipaje','ocupada','sucia','limpiada','bloqueada',
			'toallas','tmano','alfombrines','agua','amenities','papels',
			'observa','personas','camarera'
		);
		if (!in_array($campo, $permitidos, true)) {
			return;
		}

		$usuario = $this->secu->usuario();
		$mSQL = 'UPDATE hcama
			SET '.$campo.' = ?,
			    usuario = ?,
			    horac   = DATE_FORMAT(NOW(), "%H:%i:%s"),
			    estampa = NOW()
			WHERE habit = ? AND fecha = ?';
		$this->db->query($mSQL, [$valor, $usuario, $habit, $fecha]);

		// Cambia estatus de la habitacion si es limpiada si la fecha es hoy
		if ($campo == 'limpiada'){
			if ($valor=='S'){   // Marca limpia 
				$estado = 'L';
			}else{ // Coloca el estado inicial
				$estado = $this->datasis->dameval('SELECT estado FROM hcama WHERE habit="'.$habit.'" AND fecha=CURDATE()');
			}
			$this->db->query('UPDATE habi SET estado=? WHERE habit=? AND CURDATE()=?',[$estado, $habit, $fecha]);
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
		if (!$this->db->table_exists('hcama')) {
			$mSQL="
			CREATE TABLE hcama (
				id          INT(11) NOT NULL AUTO_INCREMENT,
				fecha       DATE        NULL DEFAULT NULL,
				habit       VARCHAR(4)  NULL DEFAULT NULL,
				camarera    VARCHAR(5)  NULL DEFAULT NULL COMMENT 'Camarera',
				personas    INT(3)      NULL DEFAULT '0'  COMMENT 'Nro de personas',
				equipaje    VARCHAR(1)  NULL DEFAULT 'N'  COMMENT 'Hay equipaje',
				bloqueada   VARCHAR(1)  NULL DEFAULT 'N'  COMMENT 'Si esta bloqueada',
				ocupada     VARCHAR(1)  NULL DEFAULT 'N'  COMMENT 'Si estaba ocupada',
				sucia       VARCHAR(1)  NULL DEFAULT 'N'  COMMENT 'Si estaba sucia',
				limpiada    VARCHAR(1)  NULL DEFAULT 'N'  COMMENT 'Si se limpio',
				toallas     INT(3)      NULL DEFAULT '0'  COMMENT 'Cantidad de toallas cambiadas',
				tmano       INT(3)      NULL DEFAULT '0'  COMMENT 'Cantidad de toallas de mano cambiadas',
				alfombrines INT(3)      NULL DEFAULT '0'  COMMENT 'Cantidad de alfombrines cambiadas',
				agua        INT(3)      NULL DEFAULT '0'  COMMENT 'Botellas de agua',
				amenities   INT(3)      NULL DEFAULT '0'  COMMENT 'Amenidad o Amenities',
				papels      INT(3)      NULL DEFAULT '0'  COMMENT 'Papel Sanitario',
				observa     TEXT        NULL DEFAULT NULL,
				piso        VARCHAR(5)  NULL DEFAULT NULL COMMENT 'Area/Ubicacion',
				status      VARCHAR(1)  NULL DEFAULT NULL COMMENT 'Estatus orifinal habi',
				ocupa       VARCHAR(1)  NULL DEFAULT NULL COMMENT 'Ocupada en habi',
				estado      VARCHAR(1)  NULL DEFAULT NULL COMMENT 'Estado habi',
				hora        VARCHAR(10) NULL DEFAULT NULL COMMENT 'hora de generacion',
				horac       VARCHAR(10) NULL DEFAULT NULL COMMENT 'hora de carga',
				usuario     VARCHAR(12) NULL DEFAULT NULL,
				estampa     DATETIME    NULL DEFAULT NULL,
			PRIMARY KEY (id),
			UNIQUE INDEX fechahab (fecha, habit)
			)
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
		$campos = $this->db->list_fields('hcama');
		if(!in_array('camarera',    $campos)) $this->db->query('ALTER TABLE hcama ADD camarera    VARCHAR(5) DEFAULT NULL');
		if(!in_array('sucia',       $campos)) $this->db->query('ALTER TABLE hcama ADD sucia       VARCHAR(1) DEFAULT "N" ');
		if(!in_array('bloqueada',   $campos)) $this->db->query('ALTER TABLE hcama ADD bloqueada   VARCHAR(1) DEFAULT "N" ');
		if(!in_array('limpiada',    $campos)) $this->db->query('ALTER TABLE hcama ADD limpiada    VARCHAR(2) DEFAULT "N" ');
		if(!in_array('alfombrines', $campos)) $this->db->query('ALTER TABLE hcama ADD alfombrines INT(3)     DEFAULT "0" ');
		if(!in_array('tmano',       $campos)) $this->db->query('ALTER TABLE hcama ADD tmano       INT(3)     DEFAULT "0" ');
		if(!in_array('agua',        $campos)) $this->db->query('ALTER TABLE hcama ADD agua        INT(3)     DEFAULT "0" ');
		if(!in_array('amenities',   $campos)) $this->db->query('ALTER TABLE hcama ADD amenities   INT(3)     DEFAULT "0" ');
		if(!in_array('papels',      $campos)) $this->db->query('ALTER TABLE hcama ADD papels      INT(3)     DEFAULT "0"  COMMENT "Papel Sanitario" AFTER amenities');

		if(!in_array('piso',    $campos)) $this->db->query('ALTER TABLE hcama ADD piso   VARCHAR(5)  NULL DEFAULT NULL COMMENT "Area/Ubicacion/Piso"');
		if(!in_array('status',  $campos)) $this->db->query('ALTER TABLE hcama ADD status VARCHAR(1)  NULL DEFAULT NULL COMMENT "Estatus original habi"');
		if(!in_array('ocupa',   $campos)) $this->db->query('ALTER TABLE hcama ADD ocupa  VARCHAR(1)  NULL DEFAULT NULL COMMENT "Ocupada en habi"');
		if(!in_array('estado',  $campos)) $this->db->query('ALTER TABLE hcama ADD estado VARCHAR(1)  NULL DEFAULT NULL COMMENT "Estado en habi"');
		if(!in_array('hora',    $campos)) $this->db->query('ALTER TABLE hcama ADD hora   VARCHAR(10) NULL DEFAULT NULL COMMENT "hora de generacion"');
		if(!in_array('horac',   $campos)) $this->db->query('ALTER TABLE hcama ADD horac  VARCHAR(10) NULL DEFAULT NULL COMMENT "hora de carga"');
		if(!in_array('usuario', $campos)) $this->db->query('ALTER TABLE hcama ADD usuario VARCHAR(12) NULL DEFAULT NULL');
		if(!in_array('estampa', $campos)) $this->db->query('ALTER TABLE hcama ADD estampa     DATETIME NULL DEFAULT NULL');
	}
}
