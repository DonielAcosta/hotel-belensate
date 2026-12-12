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

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'HABI', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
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
		$grid->wbotonadd(array("id"=>"bmante",  "img"=>"images/engrana.png",  "alt" => "Colocar en Mantenimiento", "label"=>"Mantenimiento"));

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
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

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '500', '500' );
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

		// Mantenimiento
		$bodyscript .= '
		$("#bmante").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h1>Marcar en mantenimiento </h1>Desde: <input class=\'input\' type=\'text\' id=\'mdesde\' name=\'mdesde\' value=\''.date('d-m-Y').'\' maxlengh=\'10\' size=\'10\' autocomplete=\'off\'><br>Desde: <input class=\'input\' type=\'text\' id=\'mhasta\' name=\'mhasta\' value=\''.date('d-m-Y').'\' maxlengh=\'10\' size=\'10\'><br>Observaciones: <textarea id=\'mobserva\' name=\'mobserva\' rows=\'3\' cols=\'50\'></textarea>",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
							$.post("'.site_url($this->url.'mante').'/"+id,{ "fdesde":f.mdesde,"fhasta":f.mhasta, "fobserva":f.mobserva }).done(
								function(data){ alert(data); });
						}
					}
				})
				$("#mdesde").datepicker({dateFormat:"dd/mm/yy"});
				$("#mhasta").datepicker({dateFormat:"dd/mm/yy"});

			}else{
				$.prompt("<h1>Por favor Seleccione una habitacion</h1>");
			}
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

		$id = $data['id'];
		//$this->datasis->dameval('SELECT id FROM thab WHERE tipo='.$this->db->escape($tipo));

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
			logusu('THAB',"Tipo de Habitacion $id ELIMINADA");
			echo "Tipo de habitaci&oacute;n Eliminada";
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

		$grid->addField('tarifa');
		$grid->label('Tarifa');
		$grid->params(array(
			'width'       => 50,
			'align'       => "'center'",
			'editable'    => 'true',
			'edittype'    => "'text'",
			'editrules'   => '{required:true}'
		));

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('enlinea');
		$grid->label('E/Lin');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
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
		$grid->label('Ubicacion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('telefono');
		$grid->label('Ext.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'align'         => "'center'",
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

		$grid->addField('estado');
		$grid->label('Estado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 70,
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

		$grid->setOnSelectRow('function(id){
				if(id){
					var ret = $(gridId1).getRowData(id);
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}
			},
			afterInsertRow:
			function( rid, aData, rowe){
				if(aData.tipo == "E"){
					$(this).jqGrid( "setCell", rid, "tipo","",{color:"#000000", background:"#DCFFB5" });
				}else if(aData.tipo == "A"){
					$(this).jqGrid( "setCell", rid, "tipo","",{color:"#000000", background:"#C90623" });
				}
			}
		');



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
	// Anexo a la reservaciones
	function tabla($id=0){
		$id = intval($id);
		if($id==0){
			$id = isset($_REQUEST['id'])  ? intval($_REQUEST['id']) : 0;
		}

		// Busca Movimientos en hres
		$salida = 'ID = '.$id;
		if($id > 0){
			$habit  = $this->datasis->dameval("SELECT habit FROM habi WHERE id=${id}");
			$salida = '';
			$mSQL   = "SELECT * FROM hres WHERE habit='${habit}' AND checkout=0";
			$hres  = $this->datasis->dameareg($mSQL);
			if(empty($hres)){
				return '';
			} 

			$salida .= '<table width=\'100%\' border=1>';
			$salida .= '<tr bgcolor=\'#e7e3e7\'><td colspan=\'3\'>Reservaciones</td></tr>';
			$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Localizador</td><td align=\'center\'>Entrada</td><td align=\'center\'>Salida</td></tr>';
			
			foreach ($hres as $row){
				$salida .= '<td>'.$row['localiza'].'</td>';
				$salida .= '<td>'.$row['fecha_in'].'</td>';
				$salida .= '<td>'.$row['fecha_ou'].'</td>';
				$salida .= '</tr>';
			}
			$salida .= '</table>';

		}
		echo $salida;
	}



	//******************************************************************
	// Busca la data en el Servidor por json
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
		$edit->habit->size = 6;
		$edit->habit->maxlength =4;

		$edit->tipo = new dropdownField('Tipo', 'tipo');
		$edit->tipo->option('','');
		$edit->tipo->options('SELECT tipo, CONCAT(tipo," ",descrip) descrip FROM thab ORDER BY tipo');
		$edit->tipo->style='width:280px';

		$edit->comodin = new checkboxField('Comodin', 'comodin', 'S','N');
		$edit->comodin->insertValue='N';
		$edit->comodin->rule='enum[S,N]';

		$edit->tarifa = new dropdownField('Tarifa', 'tarifa');
		$edit->tarifa->option('','');
		$edit->tarifa->options("SELECT codigo, concat(codigo,' ',aplica,' ',precio) aplica FROM prec WHERE lista='GENERAL' ORDER BY aplica");
		$edit->tarifa->style='width:280px';

		$edit->descrip = new inputField('Descripci&oacute;n', 'descrip');
		$edit->descrip->rule = 'trim';
		$edit->descrip->maxlength =40;
		$edit->descrip->size =50;	

		$edit->piso = new inputField('Ubicacion','piso');
		$edit->piso->rule='';
		$edit->piso->size =7;
		$edit->piso->maxlength =5;

		$edit->telefono = new inputField('Extensi&oacute;n','telefono');
		$edit->telefono->rule='';
		$edit->telefono->size =9;
		$edit->telefono->maxlength =7;

		$edit->servicio = new inputField('Servicio','servicio');
		$edit->servicio->rule='';
		$edit->servicio->size =42;
		$edit->servicio->maxlength =40;

		$edit->status = new dropdownField('Estatus', 'status');
		$edit->status->option('','');
		$edit->status->options(array('A'=> 'Activa','B'=>'Bloqueada','M'=>'Mantenimiento','D'=>'Da&ntilde;ana','S'=>'Salon','C'=>'Comodin'));
		$edit->status->style='width:130px';

		$edit->estado = new dropdownField('Estado', 'estado');
		$edit->estado->option('','');
		$edit->estado->options(array('S'=> 'SUCIA','L'=>'LIMPIA','A'=>'ARREGLO'));
		$edit->estado->style='width:130px';

		$edit->ocupada = new dropdownField('Ocupada', 'ocupada');
		$edit->ocupada->option('','');
		$edit->ocupada->options(array('S'=> 'SI','N'=>'NO'));
		$edit->ocupada->style='width:60px';

		$edit->plazas = new inputField('M&aacute;ximo de Personas','plazas');
		$edit->plazas->rule='numeric';
		$edit->plazas->css_class='inputnum';
		$edit->plazas->size =10;

		$edit->quejas = new textareaField('Observ.','quejas');
		$edit->quejas->rule='';
		$edit->quejas->cols = 60;
		$edit->quejas->rows = 2;

		$edit->enlinea = new dropdownField('Vender EnLinea', 'enlinea');
		$edit->enlinea->option('','');
		$edit->enlinea->options(array('N'=>'NO','S'=> 'SI'));
		$edit->enlinea->style='width:60px';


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

	//******************************************************************
	// Mantenimiento
	function mante($id){
		$id      = intval($id);
		$fdesde  = substr(human_to_dbdate($this->input->post('fdesde')),0,10);
		$fhasta  = substr(human_to_dbdate($this->input->post('fhasta')),0,10);
		$observa = $this->input->post('fobserva');
		$habit  = $this->datasis->dameval('SELECT habit FROM habi WHERE id='.$id);

		// Comprueba que no hay colisiones
		$mSQL = "
			SELECT count(*) cua
			FROM hres AS a JOIN habi AS b ON a.habit = b.habit
			WHERE a.fecha_in <= '${fhasta}' AND 
				  a.fecha_ou >= '${fdesde}' AND 
				  a.checkout = 0            AND 
				  a.habit='${habit}' ";
		$hay = $this->datasis->dameval($mSQL);

		if ( $hay > 0 ){
			echo 'Para es fecha de salida la habitacion esta reservada';
			return false;
		} 

		$data  = [];
		$nloca = 'M'.$this->datasis->fprox_numero('nmante',7);

		$data['localiza'] = $nloca;
		$data['habit']    = $habit;
		$data['fecha_in'] = $fdesde;
		$data['fecha_ou'] = $fhasta;
		$data['vence']    = $fhasta; 
		$data['confirma'] = 'N'; 
		$data['cedula']   = ''; 
		$data['nacional'] = ''; 
		$data['nombre']   = 'EN MANTENIMIENTO';
		$data['apellido'] = 'EN MANTENIMIENTO';
		$data['dire1']    = 'EN MANTENIMIENTO';
		$data['dire2']    = 'EN MANTENIMIENTO';
		$data['telefono'] = 'EN MANTENIMIENTO';
		$data['email']    = 'EN MANTENIMIENTO';
		$data['tipoh']    = '';
		$data['tarifa']   = '';
		$data['montop']   = 0;
		$data['cod_cli']  = '';
		$data['nom_cli']  = 'EN MANTENIMIENTO';
		$data['imptur']   = 0;
		$data['observa1'] = $observa;
		$data['fecha']    = date('Y-m-d');
		$data['hora']     = date('H:i');
		$data['dias']     = 1;
		$data['saldo']    = 0;
		$data['cliente']  = '';
		$data['descu']    = 0;
		$data['nacio']    = '';
		$data['master']   = $nloca;
		$data['lista']    = '';

		$this->db->insert('hres',$data);
	
		echo $habit.' '.$fdesde.' '.$fhasta;

	}

	//******************************************************************
	// Mantnimiento
	function instalar(){
		if (!$this->db->table_exists('habi')) {
			$mSQL='
			CREATE TABLE habi (
				habit    VARCHAR(4) NOT NULL DEFAULT "",
				tipo     VARCHAR(6)     NULL DEFAULT NULL,
				descrip  VARCHAR(40)    NULL DEFAULT NULL,
				piso     VARCHAR(5)     NULL DEFAULT NULL,
				telefono VARCHAR(7)     NULL DEFAULT NULL,
				servicio VARCHAR(40)    NULL DEFAULT NULL,
				status   CHAR(1)        NULL DEFAULT NULL,
				montoa   DECIMAL(17,2)  NULL DEFAULT "0.00",
				montob   DECIMAL(17,2)  NULL DEFAULT "0.00",
				montoc   DECIMAL(17,2)  NULL DEFAULT "0.00",
				ocupada  CHAR(1)        NULL DEFAULT NULL,
				num_fac  VARCHAR(8)     NULL DEFAULT NULL,
				dia1     INT(11)        NULL DEFAULT NULL,
				desc1    DECIMAL(17,2)  NULL DEFAULT "0.00",
				dia2     INT(11)        NULL DEFAULT NULL,
				desc2    DECIMAL(17,2)  NULL DEFAULT "0.00",
				dia3     INT(11)        NULL DEFAULT NULL,
				desc3    DECIMAL(17,2)  NULL DEFAULT "0.00",
				dia4     INT(11)        NULL DEFAULT NULL,
				desc4    DECIMAL(17,2)  NULL DEFAULT "0.00",
				monto    DECIMAL(17,2)  NULL DEFAULT "0.00",
				estado   VARCHAR(1)     NULL DEFAULT NULL,
				ultima   DATE           NULL DEFAULT NULL,
				quejas   LONGTEXT       NULL DEFAULT NULL,
				dota1    VARCHAR(50)    NULL DEFAULT NULL,
				dota2    VARCHAR(50)    NULL DEFAULT NULL,
				dota3    VARCHAR(50)    NULL DEFAULT NULL,
				dota4    VARCHAR(50)    NULL DEFAULT NULL,
				dota5    VARCHAR(50)    NULL DEFAULT NULL,
				tarifa   VARCHAR(3)     NULL DEFAULT NULL,
				plazas   INT(11)        NULL DEFAULT NULL,
				comodin  CHAR(1)        NULL DEFAULT "N",
				enlinea  CHAR(1)        NULL DEFAULT "N",
				id       INT(11) NOT    NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			UNIQUE INDEX habitacion (habit))
			ENGINE=MyISAM;
			';
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('habi');
		if(!in_array('dota1',  $campos)) $this->db->query('ALTER TABLE habi ADD COLUMN dota1   VARCHAR(50)');
		if(!in_array('dota2',  $campos)) $this->db->query('ALTER TABLE habi ADD COLUMN dota2   VARCHAR(50)');
		if(!in_array('dota3',  $campos)) $this->db->query('ALTER TABLE habi ADD COLUMN dota3   VARCHAR(50)');
		if(!in_array('dota4',  $campos)) $this->db->query('ALTER TABLE habi ADD COLUMN dota4   VARCHAR(50)');
		if(!in_array('dota5',  $campos)) $this->db->query('ALTER TABLE habi ADD COLUMN dota5   VARCHAR(50)');
		if(!in_array('tarifa', $campos)) $this->db->query('ALTER TABLE habi ADD COLUMN tarifa  VARCHAR(3)');
		if(!in_array('plazas', $campos)) $this->db->query('ALTER TABLE habi ADD COLUMN plazas  INT(11)');
		if(!in_array('comodin',$campos)) $this->db->query('ALTER TABLE habi ADD COLUMN comodin CHAR(1) NULL DEFAULT "N"');
		if(!in_array('enlinea',$campos)) $this->db->query('ALTER TABLE habi ADD COLUMN enlinea CHAR(1) NULL DEFAULT "N"');

		$mSQL = '
			ALTER TABLE habi
				ADD COLUMN id INT NOT NULL AUTO_INCREMENT AFTER quejas,
				DROP PRIMARY KEY,
				ADD UNIQUE INDEX habitacion (habit),
				ADD PRIMARY KEY (id);';
		if ( !$this->datasis->iscampo('habi','id') ) {
			$this->db->query($mSQL);
		};

		$mSQL ='
			ALTER TABLE thab
				ADD COLUMN id INT NULL AUTO_INCREMENT AFTER descrip,
				DROP PRIMARY KEY,
				ADD UNIQUE INDEX tipohab (tipo),
				ADD PRIMARY KEY (id);';
		if ( !$this->datasis->iscampo('thab','id') ) {
			$this->db->query($mSQL);
		};
		
		$this->db->query('UPDATE habi SET estado ="L" WHERE estado=""  OR estado IS NULL');
		$this->db->query('UPDATE habi SET ocupada="N" WHERE ocupada="" OR ocupada IS NULL');

		$campos=$this->db->list_fields('thab');
		if(!in_array('thabita',$campos)) $this->db->query('ALTER TABLE thab ADD COLUMN thabita DECIMAL(10) NULL DEFAULT NULL COMMENT "TOTAL HABITACIONES"');

	}
}
?>
