<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Soivt extends Controller {
	var $mModulo = 'SOIVT';
	var $titp    = 'Modulo Invitados de Socios';
	var $tits    = 'Modulo Invitados de Socios';
	var $url     = 'ventas/soivt/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->load->library('pi18n');
		$this->datasis->modulo_nombre( 'SOIVT', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'14E','titulo'=>'Socios Invitados','mensaje'=>'Socios Invitados','panel'=>'CLUB','ejecutar'=>'ventas/soivt','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>1100,'alto'=>800));
		$this->datasis->modintramenu( 1100, 800, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();
		
		$grid1   = $this->defgridit();
		$param['grids'][] = $grid1->deploy();
		
		$readyLayout = $grid->readyLayout2( 220, 255, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Funciones que ejecutan los botones
		//$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		//$grid->wbotonadd(array("id"=>"funcion",   "img"=>"images/engrana.png",  "alt" => "Formato PDF", "label"=>"Ejemplo"));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);
		
		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('SOIVT', 'JQ');
		$param['otros']       = $this->datasis->otros('SOIVT', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['readyLayout']  = $readyLayout;
		$param['centerpanel']  = $centerpanel;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0){
		$bodyscript = '<script type="text/javascript">';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('soivt', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'soivt', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'soivt', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('soivt', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '650', '1070' );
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

		$grid->addField('accion');
		$grid->label('Accion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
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


		$grid->addField('horai');
		$grid->label('Horai');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('fechas');
		$grid->label('Fechas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('horas');
		$grid->label('Horas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('placavh');
		$grid->label('Placavh');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('modelovh');
		$grid->label('Modelovh');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('estadovh');
		$grid->label('Estadovh');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('motivo');
		$grid->label('Motivo');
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
		$grid->setAdd(    $this->datasis->sidapuede('SOIVT','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SOIVT','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SOIVT','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SOIVT','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		
		$grid->setOnSelectRow('
			function(id){
				if(id){
					var ret = $(gridId1).jqGrid(\'getRowData\',id);
					$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							if ( msg.substring(0,5) == "email" ){
								$("#bcorreo").show();
							} else {
								$("#bcorreo").hide();
							}
							$("#ladicional").html(msg);
						}
					});
				}
			}
		');

		$grid->setBarOptions("addfunc: soivtadd, editfunc: soivtedit, delfunc: soivtdel, viewfunc: soivtshow");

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
	
	
	function defgridit($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;
		
		$grid->addField('tipopase');
		$grid->label('Pase');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));
		
		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 90,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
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


		$grid->addField('horai');
		$grid->label('Horai');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('fechas');
		$grid->label('Fechas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('horas');
		$grid->label('Horas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));
		
		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('160');
		//$grid->setTitle($this->titp);
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(true);
		$grid->setDelete(true);
		$grid->setSearch(true);
		$grid->setRowNum(1000);
		$grid->setShrinkToFit('false');
		
		$grid->setAfterInsertRow('
			function(rid, aData, rowe){
				var pase   = aData.tipopase;
				var tipo   = aData.tipo;
				
				if(pase=="CORTESIA"){
					$(this).jqGrid( "setCell", rid, "tipopase","", {color:"#FFFFFF", background:"#53789C" });
				}else{
					$(this).jqGrid( "setCell", rid, "tipopase","", {color:"#FFFFFF", background:"#487F48" });
				}
				
				if(tipo=="INSTALACIONES"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#BBD8BB" });
				}else if(tipo=="PISCINA"){
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#B6C8DA" });
				}else{
					$(this).jqGrid( "setCell", rid, "tipo","", {color:"#000000", background:"#DCCEB4" });
				}
			}
		');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdatait/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if ($deployed) {
			return $grid->deploy();
		} else {
			return $grid;
		}
	}
	
	function getdatait(){
		$id = $this->uri->segment(4);
		if ($id == false ){
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM soivt');
		}
		if(empty($id)) return '';
		$dbid = intval($id);

		$numero   = $this->datasis->dameval("SELECT id FROM soivt WHERE id=${dbid}");
		$dbnumero = $this->db->escape($numero);

		$orderby= '';
		$sidx=$this->input->post('sidx');
		if($sidx){
			$campos = $this->db->list_fields('itsoivt');
			if(in_array($sidx,$campos)){
				$sidx = trim($sidx);
				$sord   = $this->input->post('sord');
				$orderby="ORDER BY `${sidx}` ".(($sord=='asc')? 'ASC':'DESC');
			}
		}

		$grid     = $this->jqdatagrid;
		$mSQL     = "SELECT apellidos, nombres, cedula, fechai, horai, fechas, horas, 'CORTESIA' AS tipopase,
					IF(tipo='P', 'PISCINA', IF(tipo='I', 'INSTALACIONES', 'NOCTURNO')) AS tipo
					FROM itsoivt 
					WHERE id_soivt=${dbnumero}
					UNION ALL
					SELECT apellidos, nombres, cedula, fechai, horai, fechas, horas , 'PAGO' AS tipopase,
					IF(tipo='P', 'PISCINA', IF(tipo='I', 'INSTALACIONES', 'NOCTURNO')) AS tipo
					FROM itsoivtp
					WHERE id_soivt=${dbnumero} ${orderby}";
		$response = $grid->getDataSimple($mSQL);

		$rs = $grid->jsonresult( $response);
		echo $rs;
	}
	
	function setDatait(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = '??????';
		$check  = 0;
	}
	
	

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('soivt');

		$response   = $grid->getData('soivt', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM soivt WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('soivt', $data);
					echo "Registro Agregado";

					logusu('SOIVT',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM soivt WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM soivt WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE soivt SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("soivt", $data);
				logusu('SOIVT',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('soivt', $data);
				logusu('SOIVT',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM soivt WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM soivt WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM soivt WHERE id=$id ");
				logusu('SOIVT',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit','datadetails');
		$script= '
		$(function() {
			$("#fechai").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechas").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechaic").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechasc").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechaip").datepicker({dateFormat:"dd/mm/yy"});
			$("#fechasp").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('soivt');
		$do->rel_one_to_many('itsoivt', 'itsoivt', array('id'=>'id_soivt'));
		$do->rel_one_to_many('itsoivtp', 'itsoivtp', array('id'=>'id_soivt'));
		/*$do->pointer('scliclub' ,'scliclub.accion=soivt.accion','left');
		$do->rel_pointer('soivt','itsoivt','soivt.id=itsoivt.id_soivt',
		'itsoivt.cedula AS itsoivtcedula,
		itsoivt.apellidos AS itsoivtapellidos,
		itsoivt.nombres AS itsoivtnombres,
		itsoivt.edad AS itsoivtedad,
		itsoivt.fechai AS itsoivtfechai,
		itsoivt.horai AS itsoivthorai,
		itsoivt.fechas AS itsoivtfechas,
		itsoivt.horas AS itsoivthoras,
		itsoivt.tipo AS itsoivttipo
		');*/

		$edit = new DataDetails('Invitados', $do);
		$edit->on_save_redirect=false;
		$edit->set_rel_title('itsoivt','Socio <#o#>');
		$edit->set_rel_title('itsoivtp','Socio Pago<#o#>');
		
		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process('insert', '_pre_insert' );
		$edit->pre_process('update', '_pre_update' );
		$edit->pre_process('delete', '_pre_delete' );

		$edit->accion = new inputField('Accion','accion');
		$edit->accion->rule='';
		$edit->accion->size =12;
		$edit->accion->maxlength =10;
		$edit->accion->style = 'background-color:#DEEBF7;font-size:14pt;height:35px;width:80%;color:#FF0000;text-align:center;';
		$edit->accion->onkeyup = 'accionwrite();';

		$edit->apellidos = new inputField('APELLIDOS','apellidos');
		$edit->apellidos->rule='required';
		$edit->apellidos->style = 'height:100%;width:98%;text-transform: uppercase;';
		$edit->apellidos->maxlength =30;
		$edit->apellidos->onkeyup = 'nocambia();';

		$edit->nombres = new inputField('NOMBRES','nombres');
		$edit->nombres->rule='required';
		$edit->nombres->style = 'height:100%;width:98%;text-transform: uppercase;';
		$edit->nombres->maxlength =30;
		$edit->nombres->onkeyup = 'nocambia();';

		$edit->cedula = new inputField('CEDULA','cedula');
		$edit->cedula->style = 'height:100%;width:90%;text-transform: uppercase;';
		$edit->cedula->maxlength =9;
		$edit->cedula->onkeyup = 'nocambia();';
		
		$edit->fechai = new DateonlyField('Fechai','fechai', 'd/m/Y');
		$edit->fechai->rule='chfecha';
		$edit->fechai->calendar=false;
		$edit->fechai->size =10;
		$edit->fechai->insertValue = date('Y-m-d');
		$edit->fechai->onchange = 'nocambia();';

		$edit->horai = new inputField('Horai','horai');
		$edit->horai->rule='';
		$edit->horai->size =8;
		$edit->horai->maxlength =8;
		$edit->horai->insertValue = date('h:i:s');
		$edit->horai->type = "time";
		$edit->horai->onkeyup = 'nocambia();';

		$edit->fechas = new DateonlyField('Fechas','fechas', 'd/m/Y');
		$edit->fechas->rule='chfecha';
		$edit->fechas->calendar=false;
		$edit->fechas->size =10;
		//$edit->fechas->insertValue = date('Y-m-d');

		$edit->horas = new inputField('Horas','horas');
		$edit->horas->rule='';
		$edit->horas->size =8;
		$edit->horas->maxlength =8;
		//$edit->horas->insertValue = date('00:00:00');
		$edit->horas->type = "time";

		$edit->placavh = new inputField('Placavh','placavh');
		$edit->placavh->rule='';
		$edit->placavh->size =10;
		$edit->placavh->maxlength =10;

		$edit->modelovh = new inputField('Modelovh','modelovh');
		$edit->modelovh->rule='';
		$edit->modelovh->size =10;
		$edit->modelovh->maxlength =30;

		$edit->estadovh = new inputField('Estadovh','estadovh');
		$edit->estadovh->rule='';
		$edit->estadovh->size =25;
		$edit->estadovh->maxlength =30;

		$edit->motivo = new inputField('Motivo','motivo');
		$edit->motivo->rule='';
		$edit->motivo->size =25;
		$edit->motivo->maxlength =50;
		
		//*************************************
		//Campos para el detalle pases cortesia
		$edit->cedulac = new inputField('Cedula <#o#>', 'cedulac_<#i#>');
		$edit->cedulac->size     = 15;
		$edit->cedulac->db_name  = 'cedula';
		$edit->cedulac->rel_id   = 'itsoivt';
		$edit->cedulac->rule     = 'required';
		$edit->cedulac->style 	 = 'width:80px;';
		$edit->cedulac->onkeyup  = 'buscacedc(<#i#>,this);';
		
		$edit->apellidosc = new inputField('Apellidos <#o#>', 'apellidosc_<#i#>');
		$edit->apellidosc->size     = 30;
		$edit->apellidosc->db_name  = 'apellidos';
		$edit->apellidosc->rel_id   = 'itsoivt';
		$edit->apellidosc->rule     = 'required';
		$edit->apellidosc->style 	= 'width:130px;';
		
		$edit->nombresc = new inputField('Nombres <#o#>', 'nombresc_<#i#>');
		$edit->nombresc->size     = 30;
		$edit->nombresc->db_name  = 'nombres';
		$edit->nombresc->rel_id   = 'itsoivt';
		$edit->nombresc->rule     = 'required';
		$edit->nombresc->style 	  = 'width:130px;';
		
		
		$edit->edadc = new inputField('Nombres <#o#>', 'edadc_<#i#>');
		$edit->edadc->size     = 12;
		$edit->edadc->db_name  = 'edad';
		$edit->edadc->rel_id   = 'itsoivt';
		$edit->edadc->rule     = 'required';
		$edit->edadc->style    = 'width:80px;';
		
		$edit->fechaic = new dateonlyField('Fecha I. <#o#>', 'fechaic_<#i#>', 'd/m/Y');
		$edit->fechaic->rule='chfecha';
		$edit->fechaic->db_name = 'fechai';
		$edit->fechaic->rel_id = 'itsoivt';
		$edit->fechaic->calendar=false;
		$edit->fechaic->size =10;
		$edit->fechaic->style = 'width:80px;';
		$edit->fechaic->insertValue = date('Y-m-d');
		
		$edit->horasic = new inputField('Hora I. <#o#>', 'horasic_<#i#>');
		$edit->horasic->rule='';
		$edit->horasic->db_name = 'horai';
		$edit->horasic->rel_id = 'itsoivt';
		$edit->horasic->size =8;
		$edit->horasic->maxlength =8;
		$edit->horasic->style = 'width:80px;';
		$edit->horasic->insertValue = date('h:i:s');
		
		$edit->fechasc = new dateonlyField('Fecha S. <#o#>', 'fechasc_<#i#>', 'd/m/Y');
		$edit->fechasc->rule='chfecha';
		$edit->fechasc->db_name = 'fechas';
		$edit->fechasc->rel_id = 'itsoivt';
		$edit->fechasc->calendar=false;
		$edit->fechasc->size =10;
		$edit->fechasc->style = 'width:80px;';
		$edit->fechasc->insertValue = date('Y-m-d');
		
		$edit->horassc = new inputField('Hora S. <#o#>', 'horassc_<#i#>');
		$edit->horassc->rule='';
		$edit->horassc->db_name = 'horas';
		$edit->horassc->rel_id = 'itsoivt';
		$edit->horassc->size =8;
		$edit->horassc->maxlength =8;
		$edit->horassc->style = 'width:80px;';
		
		$edit->tipoc = new dropdownField('Tipo <#o#>', 'tipoc_<#i#>');
		$edit->tipoc->db_name  = 'tipo';
		$edit->tipoc->rel_id   = 'itsoivt';
		$edit->tipoc->rule = 'trim|required';
		$edit->tipoc->option('','Seleccionar');
		$edit->tipoc->option('P','PISCINA');
		$edit->tipoc->option('I','INSTALACIONES');
		$edit->tipoc->option('N','NOCTURNO');
		$edit->tipoc->style = 'width:120px;';
		//Fin campos detalles pases cortesia
		//**********************************
		
		//*************************************
		//Campos para el detalle pases pagos
		$edit->cedulap = new inputField('Cedula <#o#>', 'cedulap_<#i#>');
		$edit->cedulap->size     = 15;
		$edit->cedulap->db_name  = 'cedula';
		$edit->cedulap->rel_id   = 'itsoivtp';
		$edit->cedulap->rule     = 'required';
		$edit->cedulap->style 	 = 'width:80px;';
		$edit->cedulap->onkeyup  = 'buscacedp(<#i#>,this);';
		
		$edit->apellidosp = new inputField('Apellidos <#o#>', 'apellidosp_<#i#>');
		$edit->apellidosp->size     = 30;
		$edit->apellidosp->db_name  = 'apellidos';
		$edit->apellidosp->rel_id   = 'itsoivtp';
		$edit->apellidosp->rule     = 'required';
		$edit->apellidosp->style 	= 'width:130px;';
		
		$edit->nombresp = new inputField('Nombres <#o#>', 'nombresp_<#i#>');
		$edit->nombresp->size     = 30;
		$edit->nombresp->db_name  = 'nombres';
		$edit->nombresp->rel_id   = 'itsoivtp';
		$edit->nombresp->rule     = 'required';
		$edit->nombresp->style 	  = 'width:130px;';
		
		
		$edit->edadp = new inputField('Nombres <#o#>', 'edadp_<#i#>');
		$edit->edadp->size     = 12;
		$edit->edadp->db_name  = 'edad';
		$edit->edadp->rel_id   = 'itsoivtp';
		$edit->edadp->rule     = 'required';
		$edit->edadp->style    = 'width:80px;';
		
		$edit->fechaip = new dateonlyField('Fecha I. <#o#>', 'fechaip_<#i#>', 'd/m/Y');
		$edit->fechaip->rule='chfecha';
		$edit->fechaip->db_name = 'fechai';
		$edit->fechaip->rel_id = 'itsoivtp';
		$edit->fechaip->calendar=false;
		$edit->fechaip->size =10;
		$edit->fechaip->style = 'width:80px;';
		$edit->fechaip->insertValue = date('Y-m-d');
		
		$edit->horasip = new inputField('Hora I. <#o#>', 'horasip_<#i#>');
		$edit->horasip->rule='';
		$edit->horasip->db_name = 'horai';
		$edit->horasip->rel_id = 'itsoivtp';
		$edit->horasip->size =8;
		$edit->horasip->maxlength =8;
		$edit->horasip->style = 'width:80px;';
		$edit->horasip->insertValue = date('h:i:s');
		
		$edit->fechasp = new dateonlyField('Fecha S. <#o#>', 'fechasp_<#i#>', 'd/m/Y');
		$edit->fechasp->rule='chfecha';
		$edit->fechasp->db_name = 'fechas';
		$edit->fechasp->rel_id = 'itsoivtp';
		$edit->fechasp->calendar=false;
		$edit->fechasp->size =10;
		$edit->fechasp->style = 'width:80px;';
		$edit->fechasp->insertValue = date('Y-m-d');
		
		$edit->horassp = new inputField('Hora S. <#o#>', 'horassp_<#i#>');
		$edit->horassp->rule='';
		$edit->horassp->db_name = 'horas';
		$edit->horassp->rel_id = 'itsoivtp';
		$edit->horassp->size =8;
		$edit->horassp->maxlength =8;
		$edit->horassp->style = 'width:80px;';
		
		$edit->tipop = new dropdownField('Tipo <#o#>', 'tipop_<#i#>');
		$edit->tipop->db_name  = 'tipo';
		$edit->tipop->rel_id   = 'itsoivtp';
		$edit->tipop->rule = 'trim|required';
		$edit->tipop->option('','Seleccionar');
		$edit->tipop->option('P','PISCINA');
		$edit->tipop->option('I','INSTALACIONES');
		$edit->tipop->option('N','NOCTURNO');
		$edit->tipop->style = 'width:120px;';
		//Fin campos detalles pases pagos
		//**********************************

		$edit->buttons('add_rel');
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
			$data['content']  =  $this->load->view('view_soivt', $conten, false);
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
	
	function search_accion(){
		$data	= array();
		$accion = $this->input->post('accion');
		$dbacci = $this->db->escape($accion);
		$mSQL	= "SELECT carnet, tipo, relacion, derivado, codcli, cedula, apellidos, nombres FROM scliclub WHERE accion=${dbacci}";
		$rows	= $this->datasis->damerow($mSQL);
		
		if(!empty($rows)){
			$data['carnet'] 	= $rows['carnet'];
			$data['tipo'] 		= $rows['tipo'];
			$data['relacion'] 	= $rows['relacion'];
			$data['derivado'] 	= $rows['derivado'];
			$data['codcli'] 	= $rows['codcli'];
			$data['cedula'] 	= $rows['cedula'];
			$data['apellidos'] 	= $rows['apellidos'];
			$data['nombres'] 	= $rows['nombres'];
			
			$codcli				= $rows['codcli'];
			$dbcodcli 			= $this->db->escape($codcli);
			$mSQL				= "SELECT COUNT(*) FROM smov WHERE cod_cli=${dbcodcli} AND monto!=abonos";
			$cana				= $this->datasis->dameval($mSQL);
			$data['cana'] 		= $cana;
			$amarillo			= $this->datasis->traevalor('CLUBAMARILLO','Cantidad limite de cuotas vencidas');
			if(empty($amarillo)){
				$data['amarillo'] = 2;
			}else{
				$data['amarillo'] = floatval($amarillo);
			}
		}
		
		echo json_encode($data);
	}
	
	function search_ceduc(){
		$data	= array();
		$cedula = $this->input->post('cedula');
		$dbcedu = $this->db->escape($cedula);
		$mSQL	= "SELECT apellidos, nombres, edad FROM itsoivt WHERE cedula=${dbcedu}";
		$rows	= $this->datasis->damerow($mSQL);
		$lado	= $this->input->post('lado');
		
		if(!empty($rows)){
			$data['apellidos'] 	= $rows['apellidos'];
			$data['nombres'] 	= $rows['nombres'];
			$data['edad'] 		= $rows['edad'];
		}else{
			$mSQL	= "SELECT apellidos, nombres, edad FROM itsoivtp WHERE cedula=${dbcedu}";
			$rows	= $this->datasis->damerow($mSQL);
			
			if(!empty($rows)){
				$data['apellidos'] 	= $rows['apellidos'];
				$data['nombres'] 	= $rows['nombres'];
				$data['edad'] 		= $rows['edad'];
			}
		}
		
		$invtota	= 0;
		$mSQL 		= "SELECT COUNT(*) FROM itsoivt WHERE  cedula=${dbcedu} AND MONTH(fechai) = MONTH(CURDATE())";
		$invcana	= floatval($this->datasis->dameval($mSQL));
		$mSQL 		= "SELECT COUNT(*) FROM itsoivtp WHERE cedula=${dbcedu} AND MONTH(fechai) = MONTH(CURDATE())";
		$invcana2	= floatval($this->datasis->dameval($mSQL));
		$invtota	= $invcana+$invcana2;
		$invmax		= floatval($this->datasis->traevalor('CLUBINVIMAX','Cantidad maxima que un invitado puede entrar al mes'));
		if($invtota>=$invmax){
			$data['pasa'] = 'N';
			$data['lado'] = $lado;
		}else{
			$data['pasa'] = 'S';
			$data['lado'] = $lado;
		}
	
		echo json_encode($data);
	}
	
	function puede(){
		$data		= array();
		$accion 	= $this->input->post('accion');
		$dbaccion	= $this->db->escape($accion);
		$maxgratis	= $this->datasis->traevalor('CLUBNROPASESMES','Cantidad maxima de pases gractuitos al mes por socio');
		$mSQL		= "SELECT COUNT(*) AS cuenta
						FROM soivt AS a
						JOIN itsoivt AS b ON a.id=b.id_soivt
						WHERE a.accion=${dbaccion} AND MONTH(b.fechai) = MONTH(CURDATE())";
		
		$caninvmes	= $this->datasis->dameval($mSQL);
		$data['canvisitas'] = floatval($caninvmes);
		$data['maxgratis']  = floatval($maxgratis);
		
		echo json_encode($data);
	}
	
	function puedep(){
		$data		= array();
		$accion 	= $this->input->post('accion');
		$dbaccion	= $this->db->escape($accion);
		$maxpagos	= $this->datasis->traevalor('CLUBMAXPASESMES','Cantidad maxima por socio de pases adicionales (pagos)');
		$mSQL		= "SELECT COUNT(*) AS cuenta
						FROM soivt AS a
						JOIN itsoivtp AS b ON a.id=b.id_soivt
						WHERE a.accion=${dbaccion} AND MONTH(b.fechai) = MONTH(CURDATE())";
		
		$caninvmes	= $this->datasis->dameval($mSQL);
		$data['canvisitas'] = floatval($caninvmes);
		$data['maxpagos']  	= floatval($maxpagos);
		
		echo json_encode($data);
	}

	function instalar(){
		$this->datasis->traevalor('CLUBNROPASESMES','Cantidad maxima de pases gractuitos al mes por socio');
		$this->datasis->traevalor('CLUBAMARILLO','Cantidad limite de cuotas vencidas');
		$this->datasis->traevalor('CLUBEDADARRIBA','Apartir de esta edad no paga');
		$this->datasis->traevalor('CLUBEDADABAJO','Menor igual de esta edad no paga');
		$this->datasis->traevalor('CLUBINVIMAX','Cantidad maxima que un invitado puede entrar al mes');
		$this->datasis->traevalor('CLUBMAXPASESMES','Cantidad maxima por socio de pases adicionales (pagos)');
		
		if (!$this->db->table_exists('soivt')) {
			$mSQL="CREATE TABLE `soivt` (
			  `accion` char(10) NOT NULL DEFAULT '' COMMENT 'Nro de accion del socio',
			  `apellidos` char(30) NOT NULL DEFAULT '' COMMENT 'Apellidos del socio',
			  `nombres` char(30) NOT NULL DEFAULT '' COMMENT 'Nombres del socio',
			  `cedula` char(9) NOT NULL DEFAULT '' COMMENT 'Cedula del socio',
			  `fechai` date NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de ingreso',
			  `horai` time NOT NULL DEFAULT '00:00:00' COMMENT 'Hora de ingreso',
			  `fechas` date NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de salida',
			  `horas` time NOT NULL DEFAULT '00:00:00' COMMENT 'Hora Salida',
			  `placavh` char(10) NOT NULL DEFAULT '' COMMENT 'Placa del vehiculo',
			  `modelovh` char(30) NOT NULL DEFAULT '' COMMENT 'Modelo del vehiculo',
			  `estadovh` char(30) NOT NULL DEFAULT '' COMMENT 'Estado del vehiculo',
			  `motivo` char(50) NOT NULL DEFAULT '' COMMENT 'Motivo de ingreso',
			  `tipo` CHAR(1) NOT NULL DEFAULT 'P PISCINA, I INSTALACIONES, N NOCTURNO',
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`)
			) ENGINE=Aria DEFAULT CHARSET=latin1 PAGE_CHECKSUM=1 COMMENT='Invitados de socios'";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('itsoivt')) {
			$mSQL="CREATE TABLE `itsoivt` (
				`id_soivt` INT(11) NOT NULL DEFAULT '0' COMMENT 'Id tabla encabezado soing',
				`cedula` CHAR(9) NOT NULL DEFAULT '' COMMENT 'Cedula del invitado',
				`nombres` CHAR(30) NOT NULL DEFAULT '' COMMENT 'Nombres del invitado',
				`apellidos` CHAR(30) NOT NULL DEFAULT '' COMMENT 'Apellidos del invitado',
				`edad` TINYINT(4) NOT NULL DEFAULT '0' COMMENT 'Edad del invitado',
				`fechai` DATE NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de ingreso',
				`horai` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'Hora de ingreso',
				`fechas` DATE NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de salida',
				`horas` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'Hora de salida',
				`tipo` CHAR(1) NOT NULL DEFAULT '' COMMENT 'P PISCINA, I INSTALACIONES, N NOCTURNO',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE
			)
			COMMENT='Items ingreso de invitados'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('itsoivtp')) {
			$mSQL="CREATE TABLE `itsoivtp` (
				`id_soivt` INT(11) NOT NULL DEFAULT '0' COMMENT 'Id tabla encabezado soing',
				`cedula` CHAR(9) NOT NULL DEFAULT '' COMMENT 'Cedula del invitado',
				`nombres` CHAR(30) NOT NULL DEFAULT '' COMMENT 'Nombres del invitado',
				`apellidos` CHAR(30) NOT NULL DEFAULT '' COMMENT 'Apellidos del invitado',
				`edad` TINYINT(4) NOT NULL DEFAULT '0' COMMENT 'Edad del invitado',
				`fechai` DATE NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de ingreso',
				`horai` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'Hora de ingreso',
				`fechas` DATE NOT NULL DEFAULT '0000-00-00' COMMENT 'Fecha de salida',
				`horas` TIME NOT NULL DEFAULT '00:00:00' COMMENT 'Hora de salida',
				`tipo` CHAR(1) NOT NULL DEFAULT '' COMMENT 'P PISCINA, I INSTALACIONES, N NOCTURNO',
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE
			)
			COMMENT='Items ingreso de invitados Pagos'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}
	}
}

?>
