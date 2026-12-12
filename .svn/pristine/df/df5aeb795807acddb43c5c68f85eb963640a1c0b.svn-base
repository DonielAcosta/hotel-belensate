<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Prode extends Controller {
	var $mModulo = 'PRODE';
	var $titp    = 'Estructura de Costo para Produccion';
	var $tits    = 'Estructura de Costo para Produccion';
	var $url     = 'inventario/prode/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'PRODE', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'39G','titulo'=>'Estructura de Costo para Produccion','mensaje'=>'Estructura de Costo para Produccion','panel'=>'PRODUCCION','ejecutar'=>'inventario/prode','target'=>'popu','visible'=>'S','pertenece'=>'3','ancho'=>600,'alto'=>800));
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
		$grid->wbotonadd(array("id"=>"fcargos",   "img"=>"images/engrana.png",  "alt" => "Cargos", "label"=>"Cargos"));
		$grid->wbotonadd(array("id"=>"fmantenimiento",   "img"=>"images/engrana.png",  "alt" => "Mantenimiento",        "label"=>"Mantenimiento", 'tema'=>'proteo'));
		$grid->wbotonadd(array("id"=>"fequipos",   "img"=>"images/engrana.png",  "alt" => "Equipos",        "label"=>"Equipos", 'tema'=>'proteo'));
		$grid->wbotonadd(array("id"=>"fgastosapinst",   "img"=>"images/engrana.png",  "alt" => "Gastos Apertura Instalacion",        "label"=>"Gastos Apertura Instalacion", 'tema'=>'proteo'));


		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro'),
			array('id'=>'fcarg'  , 'title'=>'Gestionar Cargos')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('PRODE', 'JQ');
		$param['otros']       = $this->datasis->otros('PRODE', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('prode', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'prode', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'prode', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('prode', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '700', '980' );
		$bodyscript .= $this->jqdatagrid->bsfshow(          '700', '980' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '700', '980' );
		

		$bodyscript .= '
		$("#fcarg").dialog({
			autoOpen: false, height: 400, width: 320, modal: true,
			close: function() {
				$("#fcarg").html("");
			}
		});';

		// Boton de Cargos
		$bodyscript .= '
		$("#fcargos").click(function(){
			$.post("'.site_url($this->url.'cargosform').'",
			function(data){
				$("#fcarg").html(data);
				$("#fcarg").dialog({height: 400, width: 320, title: "Editar Cargos"});
				$("#fcarg").dialog("open");
			});
		});';

		// Forma de Mantenimientos
		$bodyscript .= '
		$("#fmantenimiento").click(function(){
			$.post("'.site_url('inventario/prode/mantenimientoform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog({height: 450, width: 510, title: "fmantenimiento"});
				$("#fshow").dialog( "open" );
			});
		});';

		// Forma de EQUIPOS
		$bodyscript .= '
		$("#fequipos").click(function(){
			$.post("'.site_url('inventario/prode/equiposform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog({height: 450, width: 510, title: "fequipos"});
				$("#fshow").dialog( "open" );
			});
		});';

		// Forma de GASTOS DE APERTURA E INSTALACION
		$bodyscript .= '
		$("#fgastosapinst").click(function(){
			$.post("'.site_url('inventario/prode/gastosapinstform').'",
			function(data){
				$("#fshow").html(data);
				$("#fshow").dialog({height: 450, width: 510, title: "fgastosapinst"});
				$("#fshow").dialog( "open" );
			});
		});';
		//  $bodyscript .= '$(document).ready(function (){ $.ajax({url:\'produccion\',type:\'post\',success:function(r){ console.log(r); }}); });';

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}
	//******************************************************************
	// Forma de Grupos
	//
	function cargosform($id = 0){
		$grid  = new $this->jqdatagrid;
		$editar = 'true';

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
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
		$grid->setViewRecords(false);
		$grid->setWidth('300');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('inventario/prodec/getdata/'));
		$grid->setUrlput(site_url('inventario/prodec/setdata/'));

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
	// Definicion del Grid o Tabla
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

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

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 620, height:400, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 620, height:400, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('PRODE','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('PRODE','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('PRODE','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('PRODE','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: prodeadd, editfunc: prodeedit, delfunc: prodedel, viewfunc: prodeshow");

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
		$mWHERE = $grid->geneTopWhere('prode');

		$response   = $grid->getData('prode', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM prode WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('prode', $data);
					echo "Registro Agregado";

					logusu('PRODE',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];

			unset($data[$mcodp]);
			$this->db->where("id", $id);
			$this->db->update('prode', $data);
			logusu('PRODE',"Grupo de Cliente  ".$nuevo." MODIFICADO");
			echo "$mcodp Modificado";

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM prode WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM prode WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM prode WHERE id=$id ");
				logusu('PRODE',"Registro ????? ELIMINADO");
				echo "Registro Eliminado";
			}
		};
	}

	//******************************************************************
	// Edicion

	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('prode');
		$do->rel_one_to_many('prodemo', 'prodemo', 'numero');
		$do->rel_one_to_many('actinv', 'actinv', 'numero');
		$do->rel_one_to_many('mantrepa', 'mantrepa', 'numero');
		$do->rel_one_to_many('cargafmano', 'cargafmano', 'numero');
		$do->rel_one_to_many('empaque', 'empaque', 'numero');
		$do->rel_one_to_many('resumpremisa', 'resumpremisa', 'numero');
		$do->rel_one_to_many('premisa', 'premisa', 'numero');

		$edit = new DataDetails('Estructura de Costo', $do);
		$edit->set_rel_title('prodemo','Producto <#o#>');
		$edit->set_rel_title('mantrepa','Material <#o#>');
		$edit->set_rel_title('actinv','activo <#o#>');
		$edit->set_rel_title('cargafmano','Material <#o#>');
		$edit->set_rel_title('resumpremisa', 'Resumen <#o#>');
		$edit->set_rel_title('premisa', 'premisa <#o#>');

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

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		//Detalle de cargos 
		$mSQL 		= "SELECT * FROM carg WHERE ec ='S'";
		$query		= $this->db->query($mSQL);
		$cancargos 	= $query->num_rows();
		if($cancargos > 0){
			for ($i = 0; $i <= $cancargos; $i++){
				$obj = 'sueldob' . $i;
				$edit->$obj = new inputField('Sueldo <#o#>', $obj . '_<#i#>');
				$edit->$obj->db_name = 'sueldob';
				$edit->$obj->rel_id = 'prodemo';
				$edit->$obj->size = 10;
				$edit->$obj->maxlength = 10;
				$edit->$obj->rule = 'positive';
				$edit->$obj->insertValue = '0';
				$edit->$obj->style = 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='cantidad'.$i;
				$edit->$obj = new inputField('Cantidad <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'cantidad';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='totasb'.$i;
				$edit->$obj = new hiddenField('Total sueld <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'totasb';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				// $edit->$obj->readonly = true;
				// $edit->$obj->css_class   ='inputnum';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';


				$obj='bonifextras'.$i;
				$edit->$obj = new inputField('Boni Extras <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'bonifextras';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';


				$obj='domferi'.$i;
				$edit->$obj = new inputField('Domingo F <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'domferi';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';


				$obj='cticket'.$i;
				$edit->$obj = new inputField('Cesta T <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'cticket';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';


				$obj='transporte'.$i;
				$edit->$obj = new inputField('Transporte <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'transporte';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='vacaciones'.$i;
				$edit->$obj = new hiddenField('Vacaciones <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'vacaciones';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='bonovaca'.$i;
				$edit->$obj = new hiddenField('Bono Vaca <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'bonovaca';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='ferivaca'.$i;
				$edit->$obj = new inputField('Feriado Vaca <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'ferivaca';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='util'.$i;
				$edit->$obj = new inputField('Utilidades <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'util';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='antiguedad'.$i;
				$edit->$obj = new inputField('Antiguedad <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'antiguedad';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='sso'.$i;
				$edit->$obj = new inputField('S.S.O. <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'sso';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='pforzoso'.$i;
				$edit->$obj = new inputField('Paro Forzoso <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'pforzoso';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='faov'.$i;
				$edit->$obj = new inputField('F.A.O.V. <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'faov';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';


				$obj='ince'.$i;
				$edit->$obj = new inputField('I.N.C.E. <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'ince';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';


				$obj='dotaciones'.$i;
				$edit->$obj = new inputField('Dotaciones <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'dotaciones';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='habitacione'.$i;
				$edit->$obj = new inputField('Habitacion Emp <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'habitacione';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';


				$obj='utile'.$i;
				$edit->$obj = new inputField('Utiles E <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'utile';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='gmedico'.$i;
				$edit->$obj = new inputField('Gastos Medicos <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'gmedico';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

				$obj='hcm'.$i;
				$edit->$obj = new inputField('HCM <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'hcm';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';


				$obj='becacapa'.$i;
				$edit->$obj = new inputField('Becas <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'becacapa';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';


				$obj='otros'.$i;
				$edit->$obj = new inputField('Otros Gastos <#o#>', $obj.'_<#i#>');
				$edit->$obj->db_name   	= 'otros';
				$edit->$obj->rel_id    	= 'prodemo';
				$edit->$obj->size      	= 10;
				$edit->$obj->maxlength 	= 10;
				$edit->$obj->rule      	= 'positive';
				$edit->$obj->insertValue= '0';
				$edit->$obj->style 		= 'text-align:right;';
				$edit->$obj->onkeyup = 'importetotalMO('.$i.')';

			}
			$dbencargados = $query;
		}

		$edit->cantmes = new hiddenField('cant mes', 'cantmes');
		$edit->cantmes->css_class   ='inputnum';
		$edit->cantmes->readonly    =true;
		$edit->cantmes->size        = 20;
		$edit->cantmes->insertValue = '0';

		$edit->totames = new hiddenField('total mes', 'totames');
		$edit->totames->css_class   ='inputnum';
		$edit->totames->readonly    =true;
		$edit->totames->size        = 20;
		$edit->totames->insertValue = '0';

		$edit->totmsem = new hiddenField('total semana', 'totmsem');
		$edit->totmsem->css_class   ='inputnum';
		$edit->totmsem->readonly    =true;
		$edit->totmsem->size        = 20;
		$edit->totmsem->insertValue = '0';

		$edit->totmdia = new hiddenField('total dia', 'totmdia');
		$edit->totmdia->css_class   ='inputnum';
		$edit->totmdia->readonly    =true;
		$edit->totmdia->size        = 20;
		$edit->totmdia->insertValue = '0';

		$edit->totmh = new hiddenField('total hora', 'totmh');
		$edit->totmh->css_class   ='inputnum';
		$edit->totmh->readonly    =true;
		$edit->totmh->size        = 20;
		$edit->totmh->insertValue = '0';

		/******************
		 * Detalle activo e inventario
		*/

		//MAQUINARIA
		$edit->detallemaq = new dropdownField('Detalle <#o#>', 'detallemaq_<#i#>');
		$edit->detallemaq->db_name		='detallemaq';
		$edit->detallemaq->rel_id 		='actinv';
		$edit->detallemaq->style='width:150px;white-space:nowrap;font-size:7pt;';
		$edit->detallemaq->option('','Seleccionar');
		$edit->detallemaq->options('SELECT TRIM(descrip) AS des,descrip FROM afdeta  WHERE idgr="5" ORDER BY descrip ');
		$edit->detallemaq->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->detalle = new inputField('detalle  <#o#>','detalle_<#i#>');
		$edit->detalle->db_name	  ='detalle';
		$edit->detalle->rel_id 	  ='actinv';
		$edit->detalle->style 	  = 'width:97%;font-size:7pt;text-align:right;';

		$edit->fecha_c = new DateonlyField('Fecha <#o#>','fecha_c_<#i#>');
		$edit->fecha_c->size = 10;
		$edit->fecha_c->db_name	 ='fecha_c';
		$edit->fecha_c->rel_id 	  ='actinv';
		$edit->fecha_c->insertValue= date('Y/m/d');
		$edit->fecha_c->calendar=false;
		$edit->fecha_c->style='width:90px;white-space:nowrap;font-size:7pt;';
		$edit->fecha_c->style      = 'text-align:right;';
		$edit->fecha_c->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->cant = new inputField('Cant $<#o#>','cant_<#i#>');
		$edit->cant->db_name	 ='cant';
		$edit->cant->rel_id 	 ='actinv';
		$edit->cant->size 		 =10;
		$edit->cant->style='width:90px;white-space:nowrap;font-size:7pt;';
		$edit->cant->style      = 'text-align:right;';
		$edit->cant->insertValue= '0';
		$edit->cant->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_util = new inputField('Vida Util $<#o#>','v_util_<#i#>');
		$edit->v_util->db_name	 ='v_util';
		$edit->v_util->rel_id 	 ='actinv';
		$edit->v_util->size 		 =10;
		$edit->v_util->style      = 'text-align:right;';
		$edit->v_util->insertValue= '0';
		$edit->v_util->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_residual = new inputField('Valor Residual <#o#>','v_residual_<#i#>');
		$edit->v_residual->db_name	 ='v_residual';
		$edit->v_residual->rel_id 	 ='actinv';
		$edit->v_residual->size 		 =10;
		$edit->v_residual->style      = 'text-align:right;';
		$edit->v_residual->insertValue= '0';
		$edit->v_residual->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->costoud = new inputField('Costo Unit $ USD <#o#>','costoud_<#i#>');
		$edit->costoud->db_name	 ='costoud';
		$edit->costoud->rel_id 	 ='actinv';
		$edit->costoud->size 		 =10;
		$edit->costoud->style      = 'text-align:right;';
		$edit->costoud->insertValue= '0';
		$edit->costoud->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_actual = new inputField('Valor Actual $ USD <#o#>','v_actual_<#i#>');
		$edit->v_actual->db_name	 ='v_actual';
		$edit->v_actual->rel_id 	 ='actinv';
		$edit->v_actual->size 		 =10;
		$edit->v_actual->readonly    =true;
		$edit->v_actual->style      = 'text-align:right;';
		$edit->v_actual->insertValue= '0';
		$edit->v_actual->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionM = new inputField('Depreciacion Mensual <#o#>','depreciacionM_<#i#>');
		$edit->depreciacionM->db_name	 ='depreciacionM';
		$edit->depreciacionM->rel_id 	 ='actinv';
		$edit->depreciacionM->size 		 =10;
		$edit->depreciacionM->readonly    =true;
		$edit->depreciacionM->style      = 'text-align:right;';
		$edit->depreciacionM->insertValue= '0';
		$edit->depreciacionM->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionS = new inputField('Depreciacion Semanal <#o#>','depreciacionS_<#i#>');
		$edit->depreciacionS->db_name	 ='depreciacionS';
		$edit->depreciacionS->rel_id 	 ='actinv';
		$edit->depreciacionS->size 		 =10;
		$edit->depreciacionS->readonly    =true;
		$edit->depreciacionS->style      = 'text-align:right;';
		$edit->depreciacionS->insertValue= '0';
		$edit->depreciacionS->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionD = new inputField('Depreciacion Dias <#o#>','depreciacionD_<#i#>');
		$edit->depreciacionD->db_name	 ='depreciacionD';
		$edit->depreciacionD->rel_id 	 ='actinv';
		$edit->depreciacionD->size 		 =10;
		$edit->depreciacionD->readonly    =true;
		$edit->depreciacionD->style      = 'text-align:right;';
		$edit->depreciacionD->insertValue= '0';
		$edit->depreciacionD->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionH = new inputField('Depreciacion horas <#o#>','depreciacionH_<#i#>');
		$edit->depreciacionH->db_name	 ='depreciacionH';
		$edit->depreciacionH->rel_id 	 ='actinv';
		$edit->depreciacionH->size 		 =10;
		$edit->depreciacionH->readonly    =true;
		$edit->depreciacionH->style      = 'text-align:right;';
		$edit->depreciacionH->insertValue= '0';
		$edit->depreciacionH->onkeyup = 'importetotalinvact(<#i#>)';

		//MOBILIARIO

		$edit->detallemob = new dropdownField('Detalle <#o#>', 'detallemob_<#i#>');
		$edit->detallemob->db_name		='detallemob';
		$edit->detallemob->rel_id 		='actinv';
		$edit->detallemob->style='width:150px;white-space:nowrap;font-size:7pt;';
		$edit->detallemob->option('','Seleccionar');
		$edit->detallemob->options('SELECT TRIM(descrip) AS des,descrip FROM afdeta  WHERE idgr="4" ORDER BY descrip ');

		$edit->fecha_cmob = new DateonlyField('Fecha <#o#>','fecha_cmob_<#i#>');
		$edit->fecha_cmob->size = 10;
		$edit->fecha_cmob->db_name	 ='fecha_cmob';
		$edit->fecha_cmob->rel_id 	  ='actinv';
		$edit->fecha_cmob->insertValue= date('Y/m/d');
		$edit->fecha_cmob->calendar=false;
		$edit->fecha_cmob->style      = 'text-align:right;';
		$edit->fecha_cmob->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->cantmob = new inputField('Cant $<#o#>','cantmob_<#i#>');
		$edit->cantmob->db_name	 ='cantmob';
		$edit->cantmob->rel_id 	 ='actinv';
		$edit->cantmob->size 		 =10;
		$edit->cantmob->style      = 'text-align:right;';
		$edit->cantmob->insertValue= '0';
		$edit->cantmob->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_utilmob = new inputField('Vida Util $<#o#>','v_utilmob_<#i#>');
		$edit->v_utilmob->db_name	 ='v_utilmob';
		$edit->v_utilmob->rel_id 	 ='actinv';
		$edit->v_utilmob->size 		 =10;
		$edit->v_utilmob->style      = 'text-align:right;';
		$edit->v_utilmob->insertValue= '0';
		$edit->v_utilmob->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_residualmob = new inputField('Valor Residual <#o#>','v_residualmob_<#i#>');
		$edit->v_residualmob->db_name	 ='v_residualmob';
		$edit->v_residualmob->rel_id 	 ='actinv';
		$edit->v_residualmob->size 		 =10;
		$edit->v_residualmob->style      = 'text-align:right;';
		$edit->v_residualmob->insertValue= '0';
		$edit->v_residualmob->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->costoudmob = new inputField('Costo Unit $ USD <#o#>','costoudmob_<#i#>');
		$edit->costoudmob->db_name	 ='costoudmob';
		$edit->costoudmob->rel_id 	 ='actinv';
		$edit->costoudmob->size 		 =10;
		$edit->costoudmob->style      = 'text-align:right;';
		$edit->costoudmob->insertValue= '0';
		$edit->costoudmob->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_actualmob = new inputField('Valor Actual $ USD <#o#>','v_actualmob_<#i#>');
		$edit->v_actualmob->db_name	 ='v_actualmob';
		$edit->v_actualmob->rel_id 	 ='actinv';
		$edit->v_actualmob->size 		 =10;
		$edit->v_actualmob->readonly    =true;
		$edit->v_actualmob->style      = 'text-align:right;';
		$edit->v_actualmob->insertValue= '0';
		$edit->v_actualmob->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionMmob = new inputField('Depreciacion Mensual <#o#>','depreciacionMmob_<#i#>');
		$edit->depreciacionMmob->db_name	 ='depreciacionMmob';
		$edit->depreciacionMmob->rel_id 	 ='actinv';
		$edit->depreciacionMmob->size 		 =10;
		$edit->depreciacionMmob->readonly    =true;
		$edit->depreciacionMmob->style      = 'text-align:right;';
		$edit->depreciacionMmob->insertValue= '0';
		$edit->depreciacionMmob->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionSmob = new inputField('Depreciacion Semanal <#o#>','depreciacionSmob_<#i#>');
		$edit->depreciacionSmob->db_name	 ='depreciacionSmob';
		$edit->depreciacionSmob->rel_id 	 ='actinv';
		$edit->depreciacionSmob->size 		 =10;
		$edit->depreciacionSmob->readonly    =true;
		$edit->depreciacionSmob->style      = 'text-align:right;';
		$edit->depreciacionSmob->insertValue= '0';
		$edit->depreciacionSmob->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionDmob = new inputField('Depreciacion Dias <#o#>','depreciacionDmob_<#i#>');
		$edit->depreciacionDmob->db_name	 ='depreciacionDmob';
		$edit->depreciacionDmob->rel_id 	 ='actinv';
		$edit->depreciacionDmob->size 		 =10;
		$edit->depreciacionDmob->readonly    =true;
		$edit->depreciacionDmob->style      = 'text-align:right;';
		$edit->depreciacionDmob->insertValue= '0';
		$edit->depreciacionDmob->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionHmob = new inputField('Depreciacion horas <#o#>','depreciacionHmob_<#i#>');
		$edit->depreciacionHmob->db_name	 ='depreciacionHmob';
		$edit->depreciacionHmob->rel_id 	 ='actinv';
		$edit->depreciacionHmob->size 		 =10;
		$edit->depreciacionHmob->readonly    =true;
		$edit->depreciacionHmob->style      = 'text-align:right;';
		$edit->depreciacionHmob->insertValue= '0';
		$edit->depreciacionHmob->onkeyup = 'importetotalinvact(<#i#>)';

		//EQUIPOS

		$edit->detalleequi = new dropdownField('Detalle <#o#>', 'detalleequi_<#i#>');
		$edit->detalleequi->db_name		='detalleequi';
		$edit->detalleequi->rel_id 		='actinv';
		$edit->detalleequi->style='width:150px;white-space:nowrap;font-size:7pt;';
		$edit->detalleequi->option('','Seleccionar');
		$edit->detalleequi->options('SELECT TRIM(description) AS des, description FROM equipos ORDER BY description');

		$edit->fecha_cequi = new DateonlyField('Fecha <#o#>','fecha_cequi_<#i#>');
		$edit->fecha_cequi->size = 10;
		$edit->fecha_cequi->db_name	 ='fecha_cequi';
		$edit->fecha_cequi->rel_id 	  ='actinv';
		$edit->fecha_cequi->insertValue= date('Y-m-d');
		$edit->fecha_cequi->calendar=false;
		$edit->fecha_cequi->style      = 'text-align:right;';
		$edit->fecha_cequi->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->cantequi = new inputField('Cant $<#o#>','cantequi_<#i#>');
		$edit->cantequi->db_name	 ='cantequi';
		$edit->cantequi->rel_id 	 ='actinv';
		$edit->cantequi->size 		 =10;
		$edit->cantequi->style      = 'text-align:right;';
		$edit->cantequi->insertValue= '0';
		$edit->cantequi->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_utilequi = new inputField('Vida Util $<#o#>','v_utilequi_<#i#>');
		$edit->v_utilequi->db_name	 ='v_utilequi';
		$edit->v_utilequi->rel_id 	 ='actinv';
		$edit->v_utilequi->size 		 =10;
		$edit->v_utilequi->style      = 'text-align:right;';
		$edit->v_utilequi->insertValue= '0';
		$edit->v_utilequi->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_residualequi  = new inputField('Valor Residual <#o#>','v_residualequi_<#i#>');
		$edit->v_residualequi->db_name	 ='v_residualequi';
		$edit->v_residualequi->rel_id 	 ='actinv';
		$edit->v_residualequi->size 		 =10;
		$edit->v_residualequi->style      = 'text-align:right;';
		$edit->v_residualequi->insertValue= '0';
		$edit->v_residualequi->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->costoudequi = new inputField('Costo Unit $ USD <#o#>','costoudequi_<#i#>');
		$edit->costoudequi->db_name	 ='costoudequi';
		$edit->costoudequi->rel_id 	 ='actinv';
		$edit->costoudequi->size 		 =10;
		$edit->costoudequi->style      = 'text-align:right;';
		$edit->costoudequi->insertValue= '0';
		$edit->costoudequi->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_actualequi = new inputField('Valor Actual $ USD <#o#>','v_actualequi_<#i#>');
		$edit->v_actualequi->db_name	 ='v_actualequi';
		$edit->v_actualequi->rel_id 	 ='actinv';
		$edit->v_actualequi->size 		 =10;
		$edit->v_actualequi->style      = 'text-align:right;';
		$edit->v_actualequi->insertValue= '0';
		$edit->v_actualequi->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionMequi = new inputField('Depreciacion Mensual <#o#>','depreciacionMequi_<#i#>');
		$edit->depreciacionMequi->db_name	 ='depreciacionMequi';
		$edit->depreciacionMequi->rel_id 	 ='actinv';
		$edit->depreciacionMequi->size 		 =10;
		$edit->depreciacionMequi->readonly    =true;
		$edit->depreciacionMequi->style      = 'text-align:right;';
		$edit->depreciacionMequi->insertValue= '0';
		$edit->depreciacionMequi->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionSequi = new inputField('Depreciacion Semanal <#o#>','depreciacionSequi_<#i#>');
		$edit->depreciacionSequi->db_name	 ='depreciacionSequi';
		$edit->depreciacionSequi->rel_id 	 ='actinv';
		$edit->depreciacionSequi->size 		 =10;
		$edit->depreciacionSequi->readonly    =true;
		$edit->depreciacionSequi->style      = 'text-align:right;';
		$edit->depreciacionSequi->insertValue= '0';
		$edit->depreciacionSequi->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionDequi = new inputField('Depreciacion Dias <#o#>','depreciacionDequi_<#i#>');
		$edit->depreciacionDequi->db_name	 ='depreciacionDequi';
		$edit->depreciacionDequi->rel_id 	 ='actinv';
		$edit->depreciacionDequi->size 		 =10;
		$edit->depreciacionDequi->readonly    =true;
		$edit->depreciacionDequi->style      = 'text-align:right;';
		$edit->depreciacionDequi->insertValue= '0';
		$edit->depreciacionDequi->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionHequi = new inputField('Depreciacion horas <#o#>','depreciacionHequi_<#i#>');
		$edit->depreciacionHequi->db_name	 ='depreciacionHequi';
		$edit->depreciacionHequi->rel_id 	 ='actinv';
		$edit->depreciacionHequi->size 		 =10;
		$edit->depreciacionHequi->readonly    =true;
		$edit->depreciacionHequi->style      = 'text-align:right;';
		$edit->depreciacionHequi->insertValue= '0';
		$edit->depreciacionHequi->onkeyup = 'importetotalinvact(<#i#>)';

		//GASTOS DE APERTURA E INSTALACION

		$edit->detallegast = new dropdownField('Detalle <#o#>', 'detallegast_<#i#>');
		$edit->detallegast->db_name		='detallegast';
		$edit->detallegast->rel_id 		='actinv';
		$edit->detallegast->style='width:150px;white-space:nowrap;font-size:7pt;';
		$edit->detallegast->option('','Seleccionar');
		$edit->detallegast->options('SELECT TRIM(description) AS des,description FROM gastosapinst ORDER BY description');

		$edit->fecha_cgast = new DateonlyField('Fecha <#o#>','fecha_cgast_<#i#>');
		$edit->fecha_cgast->size = 10;
		$edit->fecha_cgast->db_name	 ='fecha_cgast';
		$edit->fecha_cgast->rel_id 	  ='actinv';
		$edit->fecha_cgast->insertValue= date('Y-m-d');
		$edit->fecha_cgast->calendar=false;
		$edit->fecha_cgast->style      = 'text-align:right;';
		$edit->fecha_cgast->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->cantgast = new inputField('Cant $<#o#>','cantgast_<#i#>');
		$edit->cantgast->db_name	 ='cantgast';
		$edit->cantgast->rel_id 	 ='actinv';
		$edit->cantgast->size 		 =10;
		$edit->cantgast->style      = 'text-align:right;';
		$edit->cantgast->insertValue= '0';
		$edit->cantgast->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_utilgast = new inputField('Vida Util $<#o#>','v_utilgast_<#i#>');
		$edit->v_utilgast->db_name	 ='v_utilgast';
		$edit->v_utilgast->rel_id 	 ='actinv';
		$edit->v_utilgast->size 		 =10;
		$edit->v_utilgast->style      = 'text-align:right;';
		$edit->v_utilgast->insertValue= '0';
		$edit->v_utilgast->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_residualgast  = new inputField('Valor Residual <#o#>','v_residualgast_<#i#>');
		$edit->v_residualgast->db_name	 ='v_residualgast';
		$edit->v_residualgast->rel_id 	 ='actinv';
		$edit->v_residualgast->size 		 =10;
		$edit->v_residualgast->style      = 'text-align:right;';
		$edit->v_residualgast->insertValue= '0';
		$edit->v_residualgast->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->costoudgast = new inputField('Costo Unit $ USD <#o#>','costoudgast_<#i#>');
		$edit->costoudgast->db_name	 ='costoudgast';
		$edit->costoudgast->rel_id 	 ='actinv';
		$edit->costoudgast->size 		 =10;
		$edit->costoudgast->style      = 'text-align:right;';
		$edit->costoudgast->insertValue= '0';
		$edit->costoudgast->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->v_actualgast = new inputField('Valor Actual $ USD <#o#>','v_actualgast_<#i#>');
		$edit->v_actualgast->db_name	 ='v_actualgast';
		$edit->v_actualgast->rel_id 	 ='actinv';
		$edit->v_actualgast->size 		 =10;
		$edit->v_actualgast->style      = 'text-align:right;';
		$edit->v_actualgast->insertValue= '0';
		$edit->v_actualgast->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionMgast = new inputField('Depreciacion Mensual <#o#>','depreciacionMgast_<#i#>');
		$edit->depreciacionMgast->db_name	 ='depreciacionMgast';
		$edit->depreciacionMgast->rel_id 	 ='actinv';
		$edit->depreciacionMgast->size 		 =10;
		$edit->depreciacionMgast->readonly    =true;
		$edit->depreciacionMgast->style      = 'text-align:right;';
		$edit->depreciacionMgast->insertValue= '0';
		$edit->depreciacionMgast->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionSgast = new inputField('Depreciacion Semanal <#o#>','depreciacionSgast_<#i#>');
		$edit->depreciacionSgast->db_name	 ='depreciacionSgast';
		$edit->depreciacionSgast->rel_id 	 ='actinv';
		$edit->depreciacionSgast->size 		 =10;
		$edit->depreciacionSgast->readonly    =true;
		$edit->depreciacionSgast->style      = 'text-align:right;';
		$edit->depreciacionSgast->insertValue= '0';
		$edit->depreciacionSgast->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionDgast = new inputField('Depreciacion Dias <#o#>','depreciacionDgast_<#i#>');
		$edit->depreciacionDgast->db_name	 ='depreciacionDgast';
		$edit->depreciacionDgast->rel_id 	 ='actinv';
		$edit->depreciacionDgast->size 		 =10;
		$edit->depreciacionDgast->readonly    =true;
		$edit->depreciacionDgast->style      = 'text-align:right;';
		$edit->depreciacionDgast->insertValue= '0';
		$edit->depreciacionDgast->onkeyup = 'importetotalinvact(<#i#>)';

		$edit->depreciacionHgast = new inputField('Depreciacion horas <#o#>','depreciacionHgast_<#i#>');
		$edit->depreciacionHgast->db_name	 ='depreciacionHgast';
		$edit->depreciacionHgast->rel_id 	 ='actinv';
		$edit->depreciacionHgast->size 		 =10;
		$edit->depreciacionHgast->readonly    =true;
		$edit->depreciacionHgast->style      = 'text-align:right;';
		$edit->depreciacionHgast->insertValue= '0';
		$edit->depreciacionHgast->onkeyup = 'importetotalinvact(<#i#>)';
		//totalizacion de todo

		$edit->totalva = new hiddenField('Total Valor Actual', 'totalva');
		$edit->totalva->css_class   ='inputnum';
		$edit->totalva->readonly    =true;
		$edit->totalva->size        = 10;
		$edit->totalva->insertValue = '0';
		$edit->totalva->style      = 'width:97%;font-size:7pt;text-align:right;';

		$edit->totaldm = new hiddenField('Total Depre M', 'totaldm');
		$edit->totaldm->css_class   ='inputnum';
		$edit->totaldm->readonly    =true;
		$edit->totaldm->size        = 10;
		$edit->totaldm->insertValue = '0';
		$edit->totaldm->style      = 'width:97%;font-size:7pt;text-align:right;';

		$edit->totalds = new hiddenField('Total Depre S', 'totalds');
		$edit->totalds->css_class   ='inputnum';
		$edit->totalds->readonly    =true;
		$edit->totalds->size        = 10;
		$edit->totalds->insertValue = '0';
		$edit->totalds->style      = 'width:97%;font-size:7pt;text-align:right;';

		$edit->totaldd = new hiddenField('Total Depre D', 'totaldd');
		$edit->totaldd->css_class   ='inputnum';
		$edit->totaldd->readonly    =true;
		$edit->totaldd->size        = 10;
		$edit->totaldd->insertValue = '0';
		$edit->totaldd->style      = 'width:97%;font-size:7pt;text-align:right;';

		$edit->totaldh = new hiddenField('Total Depre H', 'totaldh');
		$edit->totaldh->css_class   ='inputnum';
		$edit->totaldh->readonly    =true;
		$edit->totaldh->size        = 10;
		$edit->totaldh->insertValue = '0';
		$edit->totaldh->style      = 'width:97%;font-size:7pt;text-align:right;';
		/******************
		 * Mantenimiento y Reparaciones Planta
		*/
		$edit->nombre = new dropdownField('Componente <#o#>', 'nombre_<#i#>');
		$edit->nombre->db_name		='nombre';
		$edit->nombre->rel_id 		='mantrepa';
		$edit->nombre->style='width:120px;white-space:nowrap;font-size:7pt;';
		$edit->nombre->option('','Seleccionar');
		$edit->nombre->option('Mantenimiento  Planta','Mantenimiento  Planta ');
		

		$edit->detalle = new dropdownField('Detalle <#o#>','detalle_<#i#>');
		$edit->detalle->db_name		='detalle';
		$edit->detalle->rel_id 		='mantrepa';
		$edit->detalle->style='width:150px;white-space:nowrap;font-size:7pt;';
		$edit->detalle->option('','Seleccionar');
		$edit->detalle->options('SELECT TRIM(description) AS des,description FROM mantenimiento ORDER BY description');

		$edit->f_frecuencia = new dropdownField('Factor de Frecuencia  <#o#>','f_frecuencia_<#i#>');
		$edit->f_frecuencia->db_name	='f_frecuencia';
		$edit->f_frecuencia->rel_id 	='mantrepa';
		$edit->f_frecuencia->style='width:70px;white-space:nowrap;font-size:7pt;';
		$edit->f_frecuencia->option('','Seleccionar');
		$edit->f_frecuencia->option('Mes','Mes');
		$edit->f_frecuencia->option('Año','Año');
		$edit->f_frecuencia->onchange = 'cambiarFrecuencia(<#i#>)';

		$edit->frecuencia = new inputField('Frecuencia  <#o#>','frecuencia_<#i#>');
		$edit->frecuencia->db_name	  ='frecuencia';
		$edit->frecuencia->rel_id 	  ='mantrepa';
		$edit->frecuencia->style 	  = 'width:97%;font-size:7pt;text-align:right;';
		$edit->frecuencia->insertValue= '0';
		$edit->frecuencia->onkeyup = 'importetotalmaqui(<#i#>)';

		$edit->ctotald = new inputField('Costo Total$<#o#>','ctotald_<#i#>');
		$edit->ctotald->db_name	   ='ctotald';
		$edit->ctotald->rel_id     ='mantrepa';
		$edit->ctotald->style 	   = 'width:99%;font-size:7pt;text-align:right;';
		$edit->ctotald->insertValue= '0';
		$edit->ctotald->onkeyup = 'importetotalmaqui(<#i#>)';

		$edit->ctotala = new inputField('Costo Anual $<#o#>','ctotala_<#i#>');
		$edit->ctotala->db_name	   ='ctotala';
		$edit->ctotala->rel_id     ='mantrepa';
		$edit->ctotala->readonly  = true;
		$edit->ctotala->style 	   = 'width:97%;font-size:7pt;text-align:right;';
		$edit->ctotala->insertValue= '0';
		$edit->ctotala->onkeyup = 'importetotalmaqui(<#i#>)';

		$edit->ctotalm = new inputField('Costo Mensual $<#o#>','ctotalm_<#i#>');
		$edit->ctotalm->db_name	   ='ctotalm';
		$edit->ctotalm->rel_id 	   ='mantrepa';
		$edit->ctotalm->readonly  = true;
		$edit->ctotalm->style 	   = 'width:97%;font-size:7pt;text-align:right;';
		$edit->ctotalm->insertValue= '0';
		$edit->ctotalm->onkeyup = 'importetotalmaqui(<#i#>)';

		$edit->ctotals = new inputField('Costo semanal $<#o#>','ctotals_<#i#>');
		$edit->ctotals->db_name	   ='ctotals';
		$edit->ctotals->rel_id 	   ='mantrepa';
		$edit->ctotals->readonly  = true;
		$edit->ctotals->style      = 'width:97%;font-size:7pt;text-align:right;';
		$edit->ctotals->insertValue= '0';
		$edit->ctotals->onkeyup = 'importetotalmaqui(<#i#>)';

		$edit->ctotaldiar = new inputField('Costo Diario $<#o#>','ctotaldiar_<#i#>');
		$edit->ctotaldiar->db_name	  ='ctotaldiar';
		$edit->ctotaldiar->rel_id 	  ='mantrepa';
		$edit->ctotaldiar->size 	  =35;
		$edit->ctotaldiar->maxlength  =70;
		$edit->ctotaldiar->readonly  = true;
		$edit->ctotaldiar->style      = 'width:97%;font-size:7pt;text-align:right;';
		$edit->ctotaldiar->insertValue= '0';
		$edit->ctotaldiar->onkeyup = 'importetotalmaqui(<#i#>)';

		$edit->totalcd = new hiddenField('Costo Total', 'totalcd');
		$edit->totalcd->css_class   ='inputnum';
		$edit->totalcd->readonly    =true;
		$edit->totalcd->size        = 10;
		$edit->totalcd->insertValue = '0';
		$edit->totalcd->style      = 'width:97%;font-size:7pt;text-align:right;';

		$edit->totalca = new hiddenField('Total Anual', 'totalca');
		$edit->totalca->css_class   ='inputnum';
		$edit->totalca->readonly    =true;
		$edit->totalca->size        = 10;
		$edit->totalca->insertValue = '0';
		$edit->totalca->style      = 'width:97%;font-size:7pt;text-align:right;';

		$edit->totalcm = new hiddenField('Total Mensual', 'totalcm');
		$edit->totalcm->css_class   ='inputnum';
		$edit->totalcm->readonly    =true;
		$edit->totalcm->size        = 10;
		$edit->totalcm->insertValue = '0';
		$edit->totalcm->style      = 'width:97%;font-size:7pt;text-align:right;';

		$edit->totalcs = new hiddenField('Total Semanal', 'totalcs');
		$edit->totalcs->css_class   ='inputnum';
		$edit->totalcs->readonly    =true;
		$edit->totalcs->size        = 10;
		$edit->totalcs->insertValue = '0';
		$edit->totalcs->style      = 'width:97%;font-size:7pt;text-align:right;';

		$edit->totalcdiar = new hiddenField('Total Diario', 'totalcdiar');
		$edit->totalcdiar->css_class   ='inputnum';
		$edit->totalcdiar->readonly    =true;
		$edit->totalcdiar->size        = 10;
		$edit->totalcdiar->insertValue = '0';
		$edit->totalcdiar->style      = 'width:97%;font-size:7pt;text-align:right;';

		/******************
		 * Carga Fabril y Mano de Obra
		*/

		$edit->detallec = new dropdownField('Descripcion  <#o#>','detallec_<#i#>');
		$edit->detallec->db_name ='detallec';
		$edit->detallec->rel_id  ='cargafmano';
		$edit->detallec->option('','Seleccionar');
		$edit->detallec->options('SELECT TRIM(descrip) AS des,descrip FROM cargfmano  WHERE tipo ="MO" ORDER BY descrip');
		$edit->detallec->style='width:180px;font-size:0.9em';
		$edit->detallec->onkeyup = 'importetotalcargafmano(<#i#>)';

		$edit->cmensualdo = new inputField('Mensual $<#o#>','cmensualdo_<#i#>');
		$edit->cmensualdo->db_name	  ='cmensualdo';
		$edit->cmensualdo->rel_id 	  ='cargafmano';
		$edit->cmensualdo->size       =35;
		$edit->cmensualdo->maxlength  =70;
		$edit->cmensualdo->css_class   ='inputnum';
		$edit->cmensualdo->style 	  = 'width:97%;font-size:7pt;text-align:right;';
		$edit->cmensualdo->insertValue= '0';
		$edit->cmensualdo->onkeyup = 'importetotalcargafmano(<#i#>)';

		$edit->csemanaldo = new inputField('Semanal $<#o#>','csemanaldo_<#i#>');
		$edit->csemanaldo->db_name	  ='csemanaldo';
		$edit->csemanaldo->rel_id 	  ='cargafmano';
		$edit->csemanaldo->size 	  =35;
		$edit->csemanaldo->maxlength  =70;
		$edit->csemanaldo->css_class   ='inputnum';
		$edit->csemanaldo->style 	  = 'width:97%;font-size:7pt;text-align:right;';
		$edit->csemanaldo->insertValue= '0';
		$edit->csemanaldo->onkeyup = 'importetotalcargafmano(<#i#>)';

		$edit->cdiariodo = new inputField('Diario $<#o#>','cdiariodo_<#i#>');
		$edit->cdiariodo->db_name	 ='cdiariodo';
		$edit->cdiariodo->rel_id 	 ='cargafmano';
		$edit->cdiariodo->size 		 =35;
		$edit->cdiariodo->maxlength  =70;
		$edit->cdiariodo->css_class   ='inputnum';
		$edit->cdiariodo->style 	 = 'width:97%;font-size:7pt;text-align:right;';
		$edit->cdiariodo->insertValue= '0';
		$edit->cdiariodo->onkeyup = 'importetotalcargafmano(<#i#>)';

		$edit->chorad = new inputField('Horas $<#o#>','chorad_<#i#>');
		$edit->chorad->db_name	  ='chorad';
		$edit->chorad->rel_id 	  ='cargafmano';
		$edit->chorad->size       =35;
		$edit->chorad->maxlength  =70;
		$edit->chorad->css_class   ='inputnum';
		$edit->chorad->style 	  = 'width:97%;font-size:7pt;text-align:right;';
		$edit->chorad->insertValue= '0';
		$edit->chorad->onkeyup = 'importetotalcargafmano(<#i#>)';

		$edit->totalcme = new hiddenField('Total Mensual', 'totalcme');
		$edit->totalcme->css_class   ='inputnum';
		$edit->totalcme->readonly    =true;
		$edit->totalcme->size        = 30;
		$edit->totalcme->insertValue = '0';

		$edit->totalcse = new hiddenField('Total Semanal', 'totalcse');
		$edit->totalcse->css_class   ='inputnum';
		$edit->totalcse->readonly    =true;
		$edit->totalcse->size        = 30;
		$edit->totalcse->insertValue = '0';

		$edit->totalcdiari = new hiddenField('Total Diario', 'totalcdiari');
		$edit->totalcdiari->css_class   ='inputnum';
		$edit->totalcdiari->readonly    =true;
		$edit->totalcdiari->size        = 30;
		$edit->totalcdiari->insertValue = '0';

		$edit->totalchd = new hiddenField('Total Hora', 'totalchd');
		$edit->totalchd->css_class   ='inputnum';
		$edit->totalchd->readonly    =true;
		$edit->totalchd->size        = 30;
		$edit->totalchd->insertValue = '0';

		//carga fabril

		$edit->detallecf = new dropdownField('Descripcion  <#o#>','detallecf_<#i#>');
		$edit->detallecf->db_name ='detallecf';
		$edit->detallecf->rel_id  ='cargafmano';
		$edit->detallecf->option('','Seleccionar');
		$edit->detallecf->options('SELECT TRIM(descrip) AS des,descrip FROM cargfmano  WHERE tipo ="CF" ORDER BY descrip');
		$edit->detallecf->style='width:180px;font-size:0.9em;' ;
		$edit->detallecf->onkeyup = 'importetotalcargaf(<#i#>)';

		$edit->cmensualdocf = new inputField('Mensual $<#o#>','cmensualdocf_<#i#>');
		$edit->cmensualdocf->db_name	  ='cmensualdocf';
		$edit->cmensualdocf->rel_id 	  ='cargafmano';
		$edit->cmensualdocf->css_class   ='inputnum';
		$edit->cmensualdocf->size       =35;
		$edit->cmensualdocf->maxlength  =70;
		$edit->cmensualdocf->style 	  = 'width:97%;font-size:7pt;text-align:right;';
		$edit->cmensualdocf->insertValue= '0';
		$edit->cmensualdocf->onkeyup = 'importetotalcargaf(<#i#>)';

		$edit->csemanaldocf = new inputField('Semanal $<#o#>','csemanaldocf_<#i#>');
		$edit->csemanaldocf->db_name	  ='csemanaldocf';
		$edit->csemanaldocf->rel_id 	  ='cargafmano';
		$edit->csemanaldocf->css_class   ='inputnum';
		$edit->csemanaldocf->size 	  =35;
		$edit->csemanaldocf->maxlength  =70;
		$edit->csemanaldocf->style 	  = 'width:97%;font-size:7pt;text-align:right;';
		$edit->csemanaldocf->insertValue= '0';
		$edit->csemanaldocf->onkeyup = 'importetotalcargaf(<#i#>)';

		$edit->cdiariodocf = new inputField('Diario $<#o#>','cdiariodocf_<#i#>');
		$edit->cdiariodocf->db_name	 ='cdiariodocf';
		$edit->cdiariodocf->rel_id 	 ='cargafmano';
		$edit->cdiariodocf->size 		 =35;
		$edit->cdiariodocf->maxlength  =70;
		$edit->cdiariodocf->css_class   ='inputnum';
		$edit->cdiariodocf->style 	 = 'width:97%;font-size:7pt;text-align:right;';
		$edit->cdiariodocf->insertValue= '0';
		$edit->cdiariodocf->onkeyup = 'importetotalcargaf(<#i#>)';

		$edit->choradcf = new inputField('Horas $<#o#>','choradcf_<#i#>');
		$edit->choradcf->db_name	  ='choradcf';
		$edit->choradcf->rel_id 	  ='cargafmano';
		$edit->choradcf->size       =35;
		$edit->choradcf->maxlength  =70;
		$edit->choradcf->css_class   ='inputnum';
		$edit->choradcf->style 	  = 'width:97%;font-size:7pt;text-align:right;';
		$edit->choradcf->insertValue= '0';
		$edit->choradcf->onkeyup = 'importetotalcargaf(<#i#>)';

		$edit->totalcmecf = new hiddenField('Total Mensual', 'totalcmecf');
		$edit->totalcmecf->css_class   ='inputnum';
		$edit->totalcmecf->readonly    =true;
		$edit->totalcmecf->size        = 30;
		$edit->totalcmecf->insertValue = '0';

		$edit->totalcsecf = new hiddenField('Total Semanal', 'totalcsecf');
		$edit->totalcsecf->css_class   ='inputnum';
		$edit->totalcsecf->readonly    =true;
		$edit->totalcsecf->size        = 30;
		$edit->totalcsecf->insertValue = '0';

		$edit->totalcdiaricf = new hiddenField('Total Diario', 'totalcdiaricf');
		$edit->totalcdiaricf->css_class   ='inputnum';
		$edit->totalcdiaricf->readonly    =true;
		$edit->totalcdiaricf->size        = 30;
		$edit->totalcdiaricf->insertValue = '0';

		$edit->totalchdcf = new hiddenField('Total Hora', 'totalchd');
		$edit->totalchdcf->css_class   ='inputnum';
		$edit->totalchdcf->readonly    =true;
		$edit->totalchdcf->size        = 30;
		$edit->totalchdcf->insertValue = '0';

		/******************
		 * Empaque
		*/

		$edit->detalleemp = new dropdownField('Descripcion  <#o#>','detalleemp_<#i#>');
		$edit->detalleemp->db_name	 ='detalleemp';
		$edit->detalleemp->rel_id 	 ='empaque';
		$edit->detalleemp->option('','Seleccionar');
		$edit->detalleemp->options('SELECT codigo,descrip FROM sinv a WHERE a.codigo IN("BULTOPL","EMPAQ") ');
		$edit->detalleemp->style='width:170px;font-size:0.9em';
		$edit->detalleemp->onchange = 'importetotalempa(<#i#>)';

		$edit->e1kgr = new inputField('1kg $<#o#>','e1kgr_<#i#>');
		$edit->e1kgr->db_name	 ='e1kgr';
		$edit->e1kgr->css_class = 'inputnum';
		$edit->e1kgr->rel_id 	 ='empaque';
		$edit->e1kgr->size 		 =20;
		$edit->e1kgr->style      = 'text-align:right;';
		$edit->e1kgr->insertValue= '0';
		$edit->e1kgr->onkeyup = 'importetotalempa(<#i#>)';

		$edit->e500kgr = new inputField('500kgr $<#o#>','e500kgr_<#i#>');
		$edit->e500kgr->db_name	   ='e500kgr';
		$edit->e500kgr->rel_id 	   ='empaque';
		$edit->e500kgr->size 	   =20;
		$edit->e500kgr->css_class   ='inputnum';
		$edit->e500kgr->style 	   = 'text-align:right;';
		$edit->e500kgr->insertValue= '0';
		$edit->e500kgr->onkeyup = 'importetotalempa(<#i#>)';

		$edit->e250kgr = new inputField('250kgr <#o#>','e250kgr_<#i#>');
		$edit->e250kgr->db_name	   ='e250kgr';
		$edit->e250kgr->rel_id 	   ='empaque';
		$edit->e250kgr->css_class   ='inputnum';
		$edit->e250kgr->size 	   =20;
		$edit->e250kgr->style 	   = 'text-align:right;';
		$edit->e250kgr->insertValue= '0';
		$edit->e250kgr->onkeyup = 'importetotalempa(<#i#>)';

		$edit->e200kgr = new inputField('200kgr $<#o#>','e200kgr_<#i#>');
		$edit->e200kgr->db_name	   ='e200kgr';
		$edit->e200kgr->rel_id 	   ='empaque';
		$edit->e200kgr->css_class   ='inputnum';
		$edit->e200kgr->size 	   =20;
		$edit->e200kgr->style 	   = 'text-align:right;';
		$edit->e200kgr->insertValue= '0';
		$edit->e200kgr->onkeyup = 'importetotalempa(<#i#>)';

		$edit->total1kg = new hiddenField('Total 1kg', 'total1kg');
		$edit->total1kg->css_class   ='inputnum';
		$edit->total1kg->readonly    =true;
		$edit->total1kg->size        = 20;
		$edit->total1kg->insertValue = '0';

		$edit->total500kg = new hiddenField('Total 500kg', 'total500kg');
		$edit->total500kg->css_class   ='inputnum';
		$edit->total500kg->readonly    =true;
		$edit->total500kg->size        = 20;
		$edit->total500kg->insertValue = '0';

		$edit->total250kg = new hiddenField('Total 250kg', 'total250kg');
		$edit->total250kg->css_class   ='inputnum';
		$edit->total250kg->readonly    =true;
		$edit->total250kg->size        = 20;
		$edit->total250kg->insertValue = '0';

		$edit->total200kg = new hiddenField('Total 200kg', 'total200kg');
		$edit->total200kg->css_class   ='inputnum';
		$edit->total200kg->readonly    =true;
		$edit->total200kg->size        = 20;
		$edit->total200kg->insertValue = '0';

		$edit->btotal1kg = new hiddenField('Bulto 1kg', 'btotal1kg');
		$edit->btotal1kg->css_class   ='inputnum';
		$edit->btotal1kg->readonly    =true;
		$edit->btotal1kg->size        = 20;
		$edit->btotal1kg->insertValue = '0';

		$edit->btotal500kg = new hiddenField('Bulto 500kg', 'btotal500kg');
		$edit->btotal500kg->css_class   ='inputnum';
		$edit->btotal500kg->readonly    =true;
		$edit->btotal500kg->size        = 20;
		$edit->btotal500kg->insertValue = '0';

		$edit->btotal250kg = new hiddenField('Bulto 250kg', 'btotal250kg');
		$edit->btotal250kg->css_class   ='inputnum';
		$edit->btotal250kg->readonly    =true;
		$edit->btotal250kg->size        = 20;
		$edit->btotal250kg->insertValue = '0';

		$edit->btotal200kg = new hiddenField('Bulto 200kg', 'btotal200kg');
		$edit->btotal200kg->css_class   ='inputnum';
		$edit->btotal200kg->readonly    =true;
		$edit->btotal200kg->size        = 20;
		$edit->btotal200kg->insertValue = '0';

		/******************
		 * Resumen y premisas
		*/

		$edit->frecuenciap = new dropdownField('Frecuencia  <#o#>','frecuenciap_<#i#>');
		$edit->frecuenciap->db_name	='frecuenciap';
		$edit->frecuenciap->rel_id 	='resumpremisa';
		$edit->frecuenciap->style='width:98%;white-space:nowrap;font-size:7pt;';
		$edit->frecuenciap->option('','Seleccionar');
		$edit->frecuenciap->option('Mes','Mes');
		$edit->frecuenciap->option('Año','Año');
		$edit->frecuenciap->option('sem','Semana');
		$edit->frecuenciap->onchange = 'importepro(<#i#>)';

		$edit->prodesema = new inputField('Produccion Estimada <#o#>', 'prodesema_<#i#>');
		$edit->prodesema->db_name	  ='prodesema';
		$edit->prodesema->rel_id 	  ='resumpremisa';
		$edit->prodesema->css_class   ='inputnum';
		$edit->prodesema->size        = 20;
		$edit->prodesema->maxlength   = 40;
		$edit->prodesema->rule        = 'positive';
		$edit->prodesema->insertValue = '0';
		$edit->prodesema->style       = 'width:95%;white-space:nowrap;font-size:7pt;';
		$edit->prodesema->onkeyup = 'importepro(<#i#>)';

		$edit->merma  = new inputField('Merma <#o#>', 'merma_<#i#>');
		$edit->merma->db_name	  ='merma';
		$edit->merma->rel_id      ='resumpremisa';
		$edit->merma->css_class   ='inputnum';
		$edit->merma->size        = 20;
		$edit->merma->maxlength   = 40;
		$edit->merma->rule        = 'positive';
		$edit->merma->insertValue = '0';
		$edit->merma->style       = 'width:90%;white-space:nowrap;font-size:7pt';
		$edit->merma->onkeyup = 'importepro(<#i#>)';

		$edit->kgxbulto  = new inputField('Kg por Bulto <#o#>', 'kgxbulto_<#i#>');
		$edit->kgxbulto->db_name	 ='kgxbulto';
		$edit->kgxbulto->rel_id      ='resumpremisa';
		$edit->kgxbulto->css_class   ='inputnum';
		$edit->kgxbulto->size        = 20;
		$edit->kgxbulto->maxlength   = 40;
		$edit->kgxbulto->rule        = 'positive';
		$edit->kgxbulto->insertValue = '0';
		$edit->kgxbulto->style       = 'width:95%;white-space:nowrap;font-size:7pt;';
		$edit->kgxbulto->onkeyup = 'importepro(<#i#>)';

		$edit->pertigrano  = new inputField('Participacion del Grano <#o#>', 'pertigrano_<#i#>');
		$edit->pertigrano->db_name	   ='pertigrano';
		$edit->pertigrano->rel_id 	   ='resumpremisa';
		$edit->pertigrano->css_class   ='inputnum';
		$edit->pertigrano->size        = 20;
		$edit->pertigrano->maxlength   = 40;
		$edit->pertigrano->rule        = 'positive';
		$edit->pertigrano->insertValue = '0';
		$edit->pertigrano->style       = 'width:95%;white-space:nowrap;font-size:7pt';
		$edit->pertigrano->onkeyup = 'importepro(<#i#>)';

		$edit->molido500  = new inputField('Molido 500kgr <#o#>', 'molido500_<#i#>');
		$edit->molido500->db_name	  ='molido500';
		$edit->molido500->rel_id 	  ='resumpremisa';
		$edit->molido500->css_class   ='inputnum';
		$edit->molido500->size        = 20;
		$edit->molido500->maxlength   = 40;
		$edit->molido500->rule        = 'positive';
		$edit->molido500->insertValue = '0';
		$edit->molido500->style       = 'width:95%;white-space:nowrap;font-size:7pt';
		$edit->molido500->onkeyup = 'importepro(<#i#>)';

		$edit->molido250  = new inputField('Molido 250kgr <#o#>', 'molido250_<#i#>');
		$edit->molido250->db_name	  ='molido250';
		$edit->molido250->rel_id      ='resumpremisa';
		$edit->molido250->css_class   ='inputnum';
		$edit->molido250->size        = 20;
		$edit->molido250->maxlength   = 40;
		$edit->molido250->rule        = 'positive';
		$edit->molido250->insertValue = '0';
		$edit->molido250->style       = 'width:95%;white-space:nowrap;font-size:7pt';
		$edit->molido250->onkeyup = 'importepro(<#i#>)';

		$edit->molido200  = new inputField('Molido 200kgr <#o#>', 'molido200<#i#>');
		$edit->molido200->db_name	  ='molido200';
		$edit->molido200->rel_id      ='resumpremisa';
		$edit->molido200->css_class   ='inputnum';
		$edit->molido200->size        = 20;
		$edit->molido200->maxlength   = 40;
		$edit->molido200->rule        = 'positive';
		$edit->molido200->insertValue = '0';
		$edit->molido200->style       = 'width:95%;white-space:nowrap;font-size:7pt';
		$edit->molido200->onkeyup = 'importepro(<#i#>)';

		$edit->materialc = new dropdownField('Material  <#o#>','materialc_<#i#>');
		$edit->materialc->db_name='materialc';
		$edit->materialc->rel_id ='resumpremisa';
		$edit->materialc->option('','Seleccionar');
		$edit->materialc->options('SELECT codigo,descrip FROM sinv a WHERE a.codigo IN("BULTOPL","CAFEVE","EMP500G","EMP1KG","EMP250G")');
		$edit->materialc->style  ='width:180px;font-size:0.9em';
		$edit->materialc->onchange = 'importetotalpp(<#i#>)';

		$edit->recetax1  = new inputField('Recetax1 <#o#>', 'recetax1_<#i#>');
		$edit->recetax1->db_name     ='recetax1';
		$edit->recetax1->rel_id 	 ='resumpremisa';
		$edit->recetax1->size        = 20;
		$edit->recetax1->maxlength   = 40;
		$edit->recetax1->readonly    =true;
		$edit->recetax1->rule        = 'positive';
		$edit->recetax1->insertValue = '0';
		$edit->recetax1->style       = 'text-align:right;';
		$edit->recetax1->onkeyup = 'importetotalpp(<#i#>)';

		$edit->cantidad  = new inputField('Cantidad <#o#>', 'cantidad_<#i#>');
		$edit->cantidad->db_name     ='cantidad';
		$edit->cantidad->rel_id 	 ='resumpremisa';
		$edit->cantidad->size        = 20;
		$edit->cantidad->maxlength   = 40;
		$edit->cantidad->rule        = 'positive';
		$edit->cantidad->insertValue = '0';
		$edit->cantidad->style       = 'text-align:right;';
		$edit->cantidad->onkeyup = 'importetotalpp(<#i#>)';

		$edit->cadauno  = new inputField('C/U <#o#>', 'cadauno_<#i#>');
		$edit->cadauno->db_name		='cadauno';
		$edit->cadauno->rel_id 		='resumpremisa';
		$edit->cadauno->size        = 20;
		$edit->cadauno->maxlength   = 40;
		$edit->cadauno->rule        = 'positive';
		$edit->cadauno->insertValue = '0';
		$edit->cadauno->style       = 'text-align:right;';
		$edit->cadauno->onkeyup = 'importetotalpp(<#i#>)';

		$edit->cantidadtota  = new inputField('Cantidad Total <#o#>', 'cantidadtota_<#i#>');
		$edit->cantidadtota->db_name     ='cantidadtota';
		$edit->cantidadtota->rel_id      ='resumpremisa';
		$edit->cantidadtota->size        = 20;
		$edit->cantidadtota->maxlength   = 40;
		$edit->cantidadtota->rule        = 'positive';
		$edit->cantidadtota->insertValue = '0';
		$edit->cantidadtota->style       = 'text-align:right;';
		$edit->cantidadtota->onkeyup = 'importetotalpp(<#i#>)';

		$edit->totalmpi = new hiddenField('Total MP e Insumos <#o#>', 'totalmpi_<#i#>');
		$edit->totalmpi->css_class   = 'inputnum';
		$edit->totalmpi->db_name     = 'totalmpi';
		$edit->totalmpi->rel_id      = 'resumpremisa';
		$edit->totalmpi->readonly    = true;
		$edit->totalmpi->size        = 10;
		$edit->totalmpi->style       = 'text-align: right;'; 
		$edit->totalmpi->insertValue = '0';
		
		$edit->canthr = new inputField('Cantidad H<#o#>', 'canthr_<#i#>');
		$edit->canthr->css_class   = 'inputnum';
		$edit->canthr->db_name		='canthr';
		$edit->canthr->rel_id 		='resumpremisa';
		$edit->canthr->size        = 10;
		$edit->canthr->insertValue = '0';
		$edit->canthr->style       = 'font-size:0.9em;';
		$edit->canthr->onkeyup = 'importetotalcf(<#i#>);';

		$edit->canthrsem = new inputField('Cantidad HS <#o#>', 'canthrsem_<#i#>');
		$edit->canthrsem->css_class = 'inputnum';
		$edit->canthrsem->db_name   = 'canthrsem';
		$edit->canthrsem->rel_id    = 'resumpremisa';
		$edit->canthrsem->readonly    =true;
		$edit->canthrsem->size      = 10;
		$edit->canthrsem->insertValue = '0';
		$edit->canthrsem->style     = 'font-size:0.9em;';
		$edit->canthrsem->onkeyup   = 'importetotalcf(<#i#>);'; 

		$edit->canttmo = new inputField('Cantidad total h <#o#>', 'canttmo_<#i#>');
		$edit->canttmo->css_class   = 'inputnum';
		$edit->canttmo->db_name		='canttmo';
		$edit->canttmo->rel_id 		='resumpremisa';
		$edit->canttmo->readonly    =true;
		$edit->canttmo->size        = 10;
		$edit->canttmo->insertValue = '0';
		$edit->canttmo->style       = 'font-size:0.9em;';
		$edit->canttmo->onkeyup = 'importetotalcf(<#i#>);';

		$edit->porcentcf = new inputField('CF <#o#>', 'porcentcf_<#i#>');
		$edit->porcentcf->css_class   = 'inputnum';
		$edit->porcentcf->db_name		='porcentcf';
		$edit->porcentcf->rel_id 		='resumpremisa';
		$edit->porcentcf->readonly    =true;
		$edit->porcentcf->size        = 10;
		$edit->porcentcf->style       = 'font-size:0.9em;';
		$edit->porcentcf->insertValue = '0';
		$edit->porcentcf->style      = 'text-align:right;';
		$edit->porcentcf->onkeyup = 'importetotalcf(<#i#>);';

		$edit->canthrcf = new inputField('Cantidad HCF<#o#>', 'canthrcf_<#i#>');
		$edit->canthrcf->css_class   = 'inputnum';
		$edit->canthrcf->db_name		='canthrcf';
		$edit->canthrcf->rel_id 		='resumpremisa';
		$edit->canthrcf->readonly    =true;
		$edit->canthrcf->size        = 10;
		$edit->canthrcf->style       = 'font-size:0.9em';
		$edit->canthrcf->insertValue = '0';
		$edit->canthrcf->onkeyup = 'importetotalcf(<#i#>);';

		$edit->canthfinalcf = new inputField('Cantidad HF<#o#>', 'canthfinalcf_<#i#>');
		$edit->canthfinalcf->css_class   = 'inputnum';
		$edit->canthfinalcf->db_name		='canthfinalcf';
		$edit->canthfinalcf->rel_id 		='resumpremisa';
		$edit->canthfinalcf->readonly    =true;
		$edit->canthfinalcf->size        = 10;
		$edit->canthfinalcf->insertValue = '0';
		$edit->canthfinalcf->style       = 'font-size:0.9em;';
		$edit->canthfinalcf->onkeyup = 'importetotalcf(<#i#>);';

		$edit->totalcf = new inputField('Total CF<#o#>', 'totalcf_<#i#>');
		$edit->totalcf->css_class   = 'inputnum';
		$edit->totalcf->db_name		='totalcf';
		$edit->totalcf->rel_id 		='resumpremisa';
		$edit->totalcf->readonly    =true;
		$edit->totalcf->size        = 10;
		$edit->totalcf->insertValue = '0';
		$edit->totalcf->style       = 'font-size:0.9em;';
		$edit->totalcf->onkeyup = 'importetotalcf(<#i#>);';

		$edit->costotp = new inputField('Costo Total Produccion <#o#>', 'costotp_<#i#>');
		$edit->costotp->css_class   ='inputnum';
		$edit->costotp->db_name		='costotp';
		$edit->costotp->rel_id 		='resumpremisa';
		$edit->costotp->readonly    =true;
		$edit->costotp->size        = 10;
		$edit->costotp->insertValue = '0';
		$edit->costotp->onkeyup = 'importetotalcf(<#i#>);';

		/******************
		 * Productos terminados
		*/

		$edit->detallept = new dropdownField('Detalle  <#o#>', 'detallept_<#i#>');
		$edit->detallept->db_name = 'detallept';
		$edit->detallept->rel_id = 'resumpremisa';
		$edit->detallept->option('', 'Seleccionar');
		$edit->detallept->options('SELECT codigo, descrip FROM sinv a WHERE a.codigo IN("CM1K", "CM250", "CM500")');
		$edit->detallept->style = 'width:190px;font-size:0.9em';
		$edit->detallept->onchange = 'importetotalprodt(<#i#>)';

		$edit->bultost  = new inputField('Bultos  <#o#>', 'bultost_<#i#>');
		$edit->bultost->db_name	   ='bultost';
		$edit->bultost->rel_id 	   ='resumpremisa';
		$edit->bultost->size       = 20;
		$edit->bultost->maxlength  = 40;
		$edit->bultost->rule       = 'positive';
		$edit->bultost->insertValue= '0';
		$edit->bultost->readonly    =true;
		$edit->bultost->style      = 'text-align:right;';
		$edit->bultost->onkeyup = 'importetotalprodt(<#i#>)';

		$edit->kgrter  = new inputField('Kgrs <#o#>', 'kgrter_<#i#>');
		$edit->kgrter->db_name	  ='kgrter';
		$edit->kgrter->rel_id 	  ='resumpremisa';
		$edit->kgrter->size       = 20;
		$edit->kgrter->maxlength  = 40;
		$edit->kgrter->readonly    =true;
		$edit->kgrter->rule       = 'positive';
		$edit->kgrter->insertValue= '0';
		$edit->kgrter->style      = 'text-align:right;';
		$edit->kgrter->onkeyup = 'importetotalprodt(<#i#>)';

		$edit->costotterm  = new inputField('Costo Total <#o#>', 'costotterm_<#i#>');
		$edit->costotterm->db_name    ='costotterm';
		$edit->costotterm->rel_id 	  ='resumpremisa';
		$edit->costotterm->size       = 20;
		$edit->costotterm->maxlength  = 40;
		$edit->costotterm->readonly    =true;
		$edit->costotterm->rule       = 'positive';
		$edit->costotterm->insertValue= '0';
		$edit->costotterm->style      = 'text-align:right;';
		$edit->costotterm->onkeyup = 'importetotalprodt(<#i#>)';

		$edit->totalbul = new hiddenField('Total Bultos', 'totalbul');
		$edit->totalbul->css_class   ='inputnum';
		$edit->totalbul->readonly    =true;
		$edit->totalbul->size        = 20;
		$edit->totalbul->insertValue = '0';

		$edit->totalkgr = new hiddenField('Total KG', 'totalkgr');
		$edit->totalkgr->css_class   ='inputnum';
		$edit->totalkgr->readonly    =true;
		$edit->totalkgr->size        = 20;
		$edit->totalkgr->insertValue = '0';

		$edit->totalcantto = new hiddenField('Total Costo Total', 'totalcantto');
		$edit->totalcantto->css_class   ='inputnum';
		$edit->totalcantto->readonly    =true;
		$edit->totalcantto->size        = 20;
		$edit->totalcantto->insertValue = '0';

		$edit->costoxkgr = new inputField('Costo por kgs  <#o#>', 'costoxkgr_<#i#>');
		$edit->costoxkgr->css_class   ='inputnum';
		$edit->costoxkgr->db_name    ='costoxkgr';
		$edit->costoxkgr->rel_id 	  ='resumpremisa';
		$edit->costoxkgr->readonly    =true;
		$edit->costoxkgr->size        = 10;
		$edit->costoxkgr->insertValue = '0';
		$edit->costoxkgr->onkeyup = 'importetotalprodt(<#i#>)';

		$edit->preciovent = new inputField('Precio de venta <#o#>', 'preciovent_<#i#>');
		$edit->preciovent->css_class   = 'inputnum';
		$edit->preciovent->db_name    ='preciovent';
		$edit->preciovent->rel_id 	  ='resumpremisa';
		$edit->preciovent->size        = 10;
		$edit->preciovent->insertValue = '0';
		$edit->preciovent->style       = 'font-size:0.9em;';
		$edit->preciovent->onkeyup = 'mmargen(<#i#>);';

		$edit->margen = new inputField('Margen <#o#>', 'margen_<#i#>');
		$edit->margen->css_class   = 'inputnum';
		$edit->margen->db_name    ='margen';
		$edit->margen->rel_id 	  ='resumpremisa';
		$edit->margen->size        = 10;
		$edit->margen->insertValue = '0';
		$edit->margen->style       = 'font-size:0.9em;';
		$edit->margen->onkeyup = 'mmargen(<#i#>);';

	   /******************
		 * Premisas
		*/
		$edit->dolarbcv = new inputField('Dolar bcv $<#o#>','dolarbcv_<#i#>');
		$edit->dolarbcv->db_name	   ='dolarbcv';
		$edit->dolarbcv->rel_id 	   ='premisa';
		$edit->dolarbcv->readonly    =true;
		$edit->dolarbcv->size 	   =20;
		$edit->dolarbcv->css_class   ='inputnum';
		$edit->dolarbcv->style 	   = 'text-align:right;';
		$edit->dolarbcv->insertValue= $this->datasis->dameval("SELECT oficial FROM monecam WHERE moneda ='USD' ORDER BY fecha DESC LIMIT 1");
		
		$edit->dolarprom = new hiddenField('Dolar promedio  <#o#>', 'dolarprom_<#i#>');
		$edit->dolarprom->db_name	   ='dolarprom';
		$edit->dolarprom->rel_id 	   ='premisa';
		$edit->dolarprom->readonly    =true;
		$edit->dolarprom->css_class   ='inputnum';
		$edit->dolarprom->size        = 20;
		$edit->dolarprom->insertValue =$this->datasis->dameval("SELECT referencia FROM monecam WHERE moneda ='USD' ORDER BY fecha DESC LIMIT 1");

		$edit->diaslm = new inputField('Dias laborables mes <#o#>', 'diaslm_<#i#>');
		$edit->diaslm->css_class   ='inputnum';
		$edit->diaslm->db_name	   ='diaslm';
		$edit->diaslm->rel_id 	   ='premisa';
		$edit->diaslm->size        = 5;
		$edit->diaslm->style       = 'font-size:0.9em';
		$edit->diaslm->insertValue ='20';
		$edit->diaslm->onkeyup = 'premisas(<#i#>);';

		$edit->horasl = new inputField('Horas laborables día <#o#>', 'horasl_<#i#>');
		$edit->horasl->css_class   ='inputnum';
		$edit->horasl->db_name	   ='horasl';
		$edit->horasl->rel_id 	   ='premisa';
		$edit->horasl->size        = 5;
		$edit->horasl->style       = 'font-size:0.9em';
		$edit->horasl->insertValue ='8';
		$edit->horasl->onkeyup = 'premisas(<#i#>);';

		$edit->cestat = new inputField('Cesta Ticket Mensual <#o#>', 'cestat_<#i#>');
		$edit->cestat->css_class   ='inputnum';
		$edit->cestat->db_name	   ='cestat';
		$edit->cestat->rel_id 	   ='premisa';
		$edit->cestat->size        = 5;
		$edit->cestat->style       = 'font-size:0.9em';
		$edit->cestat->insertValue ='30';
		$edit->cestat->onkeyup = 'premisas(<#i#>);';

		$edit->sueldmm = new inputField('sueldo mensu Mensual <#o#>', 'sueldmm_<#i#>');
		$edit->sueldmm->css_class   ='inputnum';
		$edit->sueldmm->db_name	   ='sueldmm';
		$edit->sueldmm->rel_id 	   ='premisa';
		$edit->sueldmm->size        = 5;
		$edit->sueldmm->style       = 'font-size:0.9em';
		$edit->sueldmm->insertValue ='1.43';
		$edit->sueldmm->onkeyup = 'premisas();';

		$edit->bonot = new inputField('Bono de transporte <#o#>', 'bonot_<#i#>');
		$edit->bonot->css_class   ='inputnum';
		$edit->bonot->db_name	   ='bonot';
		$edit->bonot->rel_id 	   ='premisa';
		$edit->bonot->size        = 5;
		$edit->bonot->style       = 'font-size:0.9em';
		$edit->bonot->insertValue ='0';
		$edit->bonot->onkeyup = 'premisas(<#i#>);';

		$edit->vacaano = new inputField('Vacaciones Año <#o#>', 'vacaano_<#i#>');
		$edit->vacaano->css_class   ='inputnum';
		$edit->vacaano->db_name	   ='vacaano';
		$edit->vacaano->rel_id 	   ='premisa';
		$edit->vacaano->size        = 5;
		$edit->vacaano->style    = 'font-size:0.9em';
		$edit->vacaano->insertValue ='15';
		$edit->vacaano->onkeyup = 'premisas(<#i#>);';

		$edit->utilidaano = new inputField('Utilidades Año <#o#>', 'utilidaano_<#i#>');
		$edit->utilidaano->css_class   ='inputnum';
		$edit->utilidaano->db_name	   ='utilidaano';
		$edit->utilidaano->rel_id 	   ='premisa';
		$edit->utilidaano->size        = 5;
		$edit->utilidaano->style       = 'font-size:0.9em';
		$edit->utilidaano->insertValue ='90';
		$edit->utilidaano->onkeyup = 'premisas(<#i#>);';

		$edit->antiguedadano = new inputField('Antiguedad Año <#o#>', 'antiguedadano_<#i#>');
		$edit->antiguedadano->css_class   ='inputnum';
		$edit->antiguedadano->db_name	   ='antiguedadano';
		$edit->antiguedadano->rel_id 	   ='premisa';
		$edit->antiguedadano->size        = 5;
		$edit->antiguedadano->style       = 'font-size:0.9em';
		$edit->antiguedadano->insertValue ='60';
		$edit->antiguedadano->onkeyup = 'premisas(<#i#>);';

		$edit->vacames = new inputField('Vacaciones mes <#o#>', 'vacames_<#i#>');
		$edit->vacames->css_class   ='inputnum';
		$edit->vacames->db_name	   ='vacames';
		$edit->vacames->rel_id 	   ='premisa';
		$edit->vacames->size        = 5;
		$edit->vacames->style       = 'font-size:0.9em';
		$edit->vacames->insertValue ='1.25';
		$edit->vacames->onkeyup = 'premisas(<#i#>);';

		$edit->utilidames = new inputField('Utilidades mes <#o#>', 'utilidames_<#i#>');
		$edit->utilidames->css_class   ='inputnum';
		$edit->utilidames->db_name	   ='utilidames';
		$edit->utilidames->rel_id 	   ='premisa';
		$edit->utilidames->size        = 5;
		$edit->utilidames->style       = 'font-size:0.9em <#o#>';
		$edit->utilidames->insertValue ='10';
		$edit->utilidames->onkeyup = 'premisas(<#i#>);';

		$edit->antiguedadmes = new inputField('Antiguedad mes <#o#>', 'antiguedadmes_<#i#>');
		$edit->antiguedadmes->css_class   ='inputnum';
		$edit->antiguedadmes->db_name	   ='antiguedadmes';
		$edit->antiguedadmes->rel_id 	   ='premisa';
		$edit->antiguedadmes->size        = 5;
		$edit->antiguedadmes->style       = 'font-size:0.9em';
		$edit->antiguedadmes->insertValue ='5';
		$edit->antiguedadmes->onkeyup = 'premisas(<#i#>);';

		$edit->sso = new inputField('S.S.O. <#o#>', 'sso_<#i#>');
		$edit->sso->css_class   ='inputnum';
		$edit->sso->db_name	   ='sso';
		$edit->sso->rel_id 	   ='premisa';
		$edit->sso->size        = 5;
		$edit->sso->style       = 'font-size:0.9em';
		$edit->sso->insertValue ='11';
		$edit->sso->onkeyup = 'premisas(<#i#>);';

		$edit->parof = new inputField('Paro Forzoso <#o#>', 'parof_<#i#>');
		$edit->parof->css_class   ='inputnum';
		$edit->parof->db_name	   ='parof';
		$edit->parof->rel_id 	   ='premisa';
		$edit->parof->size        = 5;
		$edit->parof->style       = 'font-size:0.9em';
		$edit->parof->insertValue ='2';
		$edit->parof->onkeyup = 'premisas(<#i#>);';

		$edit->faov = new inputField('F.A.O.V. <#o#>', 'faov_<#i#>');
		$edit->faov->css_class   = 'inputnum';
		$edit->faov->db_name	   ='faov';
		$edit->faov->rel_id 	   ='premisa';
		$edit->faov->size        = 5;
		$edit->faov->style       = 'font-size:0.9em';
		$edit->faov->insertValue = '2';
		$edit->faov->onkeyup = 'premisas(<#i#>);';

		$edit->inces = new inputField('Inces <#o#>', 'inces_<#i#>');
		$edit->inces->css_class   = 'inputnum';
		$edit->inces->db_name	   ='inces';
		$edit->inces->rel_id 	   ='premisa';
		$edit->inces->size        = 5;
		$edit->inces->style       = 'font-size:0.9em';
		$edit->inces->insertValue = '2';
		$edit->inces->onkeyup = 'premisas(<#i#>);';

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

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
			$conten['cana']	 = $cancargos;
			$conten['encarg']= $dbencargados;

			$data['content'] =  $this->load->view('view_prode', $conten, false);
		}
	}


	public function produccion() {
		$retorno = array();
		$num = $this->input->post('prodesema');
		$qdb = $this->db->escape('%'.$num.'%');

		// Consulta SQL para obtener las descripciones de los productos
		$mSQL = "SELECT codigo, descrip FROM sinv WHERE codigo IN ('CM1K', 'CM250', 'CM500')";
		$query = $this->db->query($mSQL);

		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$retorno[] = array('codigo' => $row['codigo'], 'descrip' => trim($row['descrip']));
			}
		}

		echo json_encode($retorno);
		return true;
	}

	function _pre_insert($do) {
		// var_dump($do);die();
		// print_r($do);die();
		$numero = $this->datasis->fprox_numero('nestcost');
		$fecha = date('Y-m-d');

		// Asignar numero y fecha al objeto de datos
		$do->set('numero', $numero);
		$do->set('fecha', $fecha);
	
		/**
		 * MANO DE OBRA
		 */

		$totalsueldob = 0;
		$totalcant =0;
		$totaltotasb=0;
		$totalboni =0;
		$totaldomig=0;
		$totalcesta =0;
		$totaltrans=0;
		$totalvacaciones = 0;
		$totalbonovaca = 0;
		$totalferivaca = 0;
		$totalutil = 0;
		$totalantiguedad = 0;
		$totalsso = 0;
		$totalpforzoso = 0;
		$totalfaov = 0;
		$totalinces = 0;
		$totaldotaciones = 0;
		$totalhabitacione = 0;
		$totalutile = 0;
		$totalgmedico = 0;
		$totalhcm = 0;
		$totalbecacapa = 0;
		$totalotros = 0;

		$canaMO = $this->datasis->dameval("SELECT COUNT(*) FROM carg WHERE ec ='S'");

		$vaca          = $this->input->post('vacames');
		$utilidames    = $this->input->post('utilidames');
		$sso           = $this->input->post('utilidames');
		$parof         = $this->input->post('parof');
		$faov          = $this->input->post('faov');
		$ince          = $this->input->post('inces');
		$sueldmm       = $this->input->post('sueldmm');
		$antiguedadmes = $this->input->post('antiguedadmes');
		
		$unif1 = $this->datasis->dameval("SELECT totalger FROM uniformes ORDER BY id DESC LIMIT 1");
		$unif2 = $this->datasis->dameval("SELECT adm FROM uniformes ORDER BY id DESC LIMIT 1");
		$unif3 = $this->datasis->dameval("SELECT operador FROM uniformes ORDER BY id DESC LIMIT 1");
		$unif4 = $this->datasis->dameval("SELECT operador1 FROM uniformes ORDER BY id DESC LIMIT 1");
		$unif5 = $this->datasis->dameval("SELECT ayudante FROM uniformes ORDER BY id DESC LIMIT 1");
		
		$dotaciones = [$unif1, $unif2, $unif3, $unif4, $unif5];

		$data = array();
		$descrip = $this->input->post('descripro'); 
		// echo '<pre>'; print_r($descrip); echo '</pre>';
		for ($i = 0; $i < $canaMO; $i++) { 
			$data[] = array(
				'sueldob'     => floatval($_POST["sueldob{$i}_0"]),
				'cantidad'    => floatval($_POST["cantidad{$i}_0"]),
				'bonifextras' => floatval($_POST["bonifextras{$i}_0"]),
				'domferi'     => floatval($_POST["domferi{$i}_0"]),
				'cticket'     => floatval($_POST["cticket{$i}_0"]),
				'transporte'  => floatval($_POST["transporte{$i}_0"]),
				'habitacione' => floatval($_POST["habitacione{$i}_0"]),
				'utile'       => floatval($_POST["utile{$i}_0"]),
				'hcm'         => floatval($_POST["hcm{$i}_0"]),
				'becacapa'    => floatval($_POST["becacapa{$i}_0"])
			);
			$totasb			= round($data[$i]['sueldob'] * $data[$i]['cantidad'], 2);
			$vacaciones     = ($data[$i]['sueldob']/30)*$vaca;
			$bonovacacional = ($data[$i]['sueldob']/30)*$vaca;
			$ferivaca 		= round(($data[$i]['sueldob']*0.1),2);
			$totalg         = ($data[$i]['sueldob'] + $data[$i]['bonifextras']+$data[$i]['domferi']);
			$util1          = ($totalg * $utilidames / 30);
			$antiguedad     = round((($totalg + $vacaciones + $util1) * $antiguedadmes / 30), 2);
			$sso1			= round(($sso * $sueldmm / 100), 2);
			$pforzoso       = ($parof * $sueldmm / 100);
			$faov1			= round(($totalg * $faov / 100), 2);
			$inces			= ($totalg * $ince / 100);
			$totauni1 		= round(($dotaciones[$i]/12),2);
			$gmedico		= round(($data[$i]['cantidad']*2.5),2);
			$otros			= round(($data[$i]['cantidad']*7.75),2);
			

			// Acumulamos los totales opcional 
			$totalsueldob += $data[$i]['sueldob'];
			$totalcant += $data[$i]['cantidad'];
			$totaltotasb += $totasb;
			$totalboni += $data[$i]['bonifextras'];
			$totaldomig += $data[$i]['domferi'];
			$totalcesta += $data[$i]['cticket'];
			$totaltrans += $data[$i]['transporte'];
			$totalvacaciones += $vacaciones;
			$totalbonovaca += $bonovacacional;
			$totalferivaca += $ferivaca;
			$totalutil += $util1;
			$totalantiguedad += $antiguedad;
			$totalsso += $sso1;
			$totalpforzoso += $pforzoso;
			$totalfaov += $faov1;
			$totalinces += $inces;
			$totaldotaciones += $totauni1;
			$totalhabitacione += $data[$i]['habitacione'];
			$totalutile += $data[$i]['utile'];
			$totalgmedico += $gmedico;
			$totalhcm += $data[$i]['hcm'];
			$totalbecacapa += $data[$i]['becacapa'];
			$totalotros += $otros;


			$totalSueldoSB=$totalsueldob;
			$totalBONI    =$totalboni;
			$totalDF      =$totaldomig;
			$totalg       =$totalsueldob+$totalboni+$totaldomig;
			$totalcticket =$totalcesta;
			$totaltransporte =$totaltrans;
			$totalbonovacacional = $totalbonovaca;
			$totalunif= $totaldotaciones;
			// guardar los campos
			$do->set_rel('prodemo', 'sueldob'    , $data[$i]['sueldob'], $i);
			$do->set_rel('prodemo', 'cantidad'   , $data[$i]['cantidad'], $i);
			$do->set_rel('prodemo', 'totasb'     , $totasb, $i); 
			$do->set_rel('prodemo', 'bonifextras', $data[$i]['bonifextras'], $i);
			$do->set_rel('prodemo', 'domferi'    , $data[$i]['domferi'], $i);
			$do->set_rel('prodemo', 'cticket'    , $data[$i]['cticket'], $i);
			$do->set_rel('prodemo', 'transporte' , $data[$i]['transporte'], $i);
			$do->set_rel('prodemo', 'vacaciones' , $vacaciones, $i);
			$do->set_rel('prodemo', 'bonovaca'   , $bonovacacional, $i);
			$do->set_rel('prodemo', 'ferivaca'   , $ferivaca, $i);
			$do->set_rel('prodemo', 'util'       , $util1, $i);
			$do->set_rel('prodemo', 'antiguedad' , $antiguedad, $i);
			$do->set_rel('prodemo', 'sso'        , $sso1, $i);
			$do->set_rel('prodemo', 'pforzoso'   , $pforzoso, $i);
			$do->set_rel('prodemo', 'faov'       , $faov1, $i);
			$do->set_rel('prodemo', 'ince'       , $inces, $i);
			$do->set_rel('prodemo', 'dotaciones' , $totauni1, $i);
			$do->set_rel('prodemo', 'habitacione', $data[$i]['habitacione'], $i);
			$do->set_rel('prodemo', 'utile'      , $data[$i]['utile'], $i);
			$do->set_rel('prodemo', 'gmedico'    , $gmedico, $i);
			$do->set_rel('prodemo', 'hcm'        , $data[$i]['hcm'], $i);
			$do->set_rel('prodemo', 'becacapa'   , $data[$i]['becacapa'], $i);
			$do->set_rel('prodemo', 'otros'      , $otros, $i);

			//totales
			$do->set_rel('prodemo', 'cantmes'      , $data[$i]['cantidad'], $i);
			// $do->set_rel('prodemo', 'totames'      , $data[$i]['cantidad'], $i);

			$descripcionActual = isset($descrip[$i]) ? $descrip[$i] : '';
			$do->set_rel('prodemo', 'descripro', $descripcionActual, $i);

		}

		//para tener el valor y usar en el resumen 
		$totalSemanaSB = round(($totalSueldoSB * 12 / 52), 2);
		$totaldiaSB    = round(($totalSemanaSB / 5), 2);
		$totalhoraSB   = round(($totaldiaSB / 8), 2);
		
		$totalSemanaBONI = round(($totalBONI * 12 / 52), 2);
		$totaldiaBONI    = round(($totalSemanaBONI / 5), 2);
		$totalhoraBONI   = round(($totaldiaBONI / 8), 2);
		
		$totalSemanaDF = round(($totalDF * 12 / 52), 2);
		$totaldiaDF    = round(($totalSemanaDF / 5), 2);
		$totalhoraDF   = round(($totaldiaDF / 8), 2);
		
		// TOTAL SALARIO 
		$totalhora = round(($totalhoraSB + $totalhoraBONI + $totalhoraDF), 2);
		
		$totalSemanaticket = round(($totalcticket * 12 / 52), 2);
		$totaldiaticket    = round(($totalSemanaticket / 5), 2);
		$totalhoraticket   = round(($totaldiaticket / 8), 2);
		
		$totalSemanatransporte = round(($totaltransporte * 12 / 52), 2);
		$totaldiatransporte    = round(($totalSemanatransporte / 5), 2);
		$totalhoratransporte   = round(($totaldiatransporte / 8), 2);
		
  		 //TOTAL NO SALARIAL
		$totalhora1   =round(($totalhoraticket + $totalhoratransporte),2);

		$totalSemanavacaciones = round(($totalvacaciones * 12 / 52),2);
		$totaldiavacaciones    = round(($totalSemanavacaciones / 5),2);
		$totalhoravacaciones   = round(($totaldiavacaciones / 8),2);

		$totalSemanabonovacacional = round(($totalbonovacacional * 12 / 52),2);
		$totaldiabonovacacional    = round(($totalSemanabonovacacional / 5),2);
		$totalhorabonovacacional   = round(($totaldiabonovacacional / 8),2);

		$totalSemanaferivaca = round(($totalferivaca * 12 / 52),2);
		$totaldiaferivaca    = round(($totalSemanaferivaca / 5),2);
		$totalhorasferivaca  = round(($totaldiaferivaca / 8),2);

		$totalSemanautil = round(($totalutil * 12 / 52),);
		$totaldiautil    = round(($totalSemanautil / 5),);
		$totalhorasutil  = round(($totaldiautil / 8),2);

		$totalSemanaantiguedad = round(($totalantiguedad * 12 / 52),2);
		$totaldiaantiguedad    = round(($totalSemanaantiguedad / 5),2);
		$totalhorasantiguedad  = round(($totaldiaantiguedad / 8),2);

		//TOTAL BENEFICIOS
		$totalhorabene = $totalhoravacaciones + $totalhorabonovacacional + $totalhorasferivaca + $totalhorasutil + $totalhorasantiguedad;

		$totalSemanasso = round(($totalsso * 12 / 52),2);
		$totaldiasso    = round(($totalSemanasso / 5),2);
		$totalhorassso  = round(($totaldiasso / 8),2);

		$totalSemanapforzoso = round(($totalpforzoso * 12 / 52));
		$totaldiapforzoso    = round(($totalSemanapforzoso / 5));
		$totalhoraspforzoso  = round(($totaldiapforzoso / 8));

		$totalSemanafaov = round(($totalfaov * 12 / 52),2);
		$totaldiafaov    = round(($totalSemanafaov / 5),2);
		$totalhorasfaov  = round(($totaldiafaov / 8),2);

		$totalSemanainces = round(($totalinces * 12 / 52),2);
		$totaldiainces    = round(($totalSemanainces / 5),2);
		$totalhorasinces  = round(($totaldiainces / 8),2);

		//TOTAL APORTES
		$totalhoraaporte   =$totalhorassso + $totalhoraspforzoso + $totalhorasfaov + $totalhorasinces;

		$totalSemanaunif = round(($totalunif * 12 / 52),2);
		$totaldiaunif    = round(($totalSemanaunif / 5),2);
		$totalhorasunif  = round(($totaldiaunif / 8),2);

		$totalSemanahabitacione = round(($totalhabitacione * 12 / 52),2);
		$totaldiahabitacione    = round(($totalSemanahabitacione / 5),2);
		$totalhorahabitacione   = round(($totaldiahabitacione / 8),2);

		$totalSemanautile = round(($totalutile * 12 / 52),2);
		$totaldiautile    = round(($totalSemanautile / 5),2);
		$totalhorautile   = round(($totaldiautile /8),2);

		$totalSemanagmedico = round(($totalgmedico * 12 / 52),2);
		$totaldiagmedico    = round(($totalSemanagmedico / 5),2);
		$totalhoragmedico   = round(($totaldiagmedico / 8),2);

		$totalSemanahcm = round(($totalhcm * 12 / 52),2);
		$totaldiahcm    = round(($totalSemanahcm / 5),2);
		$totalhorahcm   = round(($totaldiahcm / 8),2);

		$totalSemanabecacapa = round(($totalbecacapa * 12 / 52),2);
		$totaldiabecacapa    = round(($totalSemanabecacapa / 5),2);
		$totalhorabecacapa   = round(($totaldiabecacapa / 8),2);

		$totalSemanaotros = round(($totalotros * 12 / 52),2);
		$totaldiaotros    = round(($totalSemanaotros / 5),2);
		$totalhoraotros   = round(($totaldiaotros / 8),2);

		//TOTAL INDIRECTOS
		$totalhoraIND   = $totalhorasunif + $totalhorahabitacione + $totalhorautile + $totalhoragmedico + $totalhorahcm + $totalhorabecacapa + $totalhoraotros;

		//TOTAL GENERAL
		$totalhoraGENERAL    = $totalhora + $totalhora1 + $totalhorabene  + $totalhoraaporte + $totalhoraIND;

		$do->error_message_ar['pre_ins'] = '';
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
	// Forma de Mantenimiento
	//
	function mantenimientoform(){
		$grid  = new $this->jqdatagrid;
		$editar = 'true';

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'false',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('description');
		$grid->label('Description');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('490');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('inventario/prode/ffmantenimientoget'));
		$grid->setUrlput(site_url('inventario/prode/ffmantenimientoset'));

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

		$msalida .= '</script>';
		$msalida .= '<div class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function ffmantenimientoget(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('mantenimiento');
		$response   = $grid->getData('mantenimiento', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda los cambios
	//
	function ffmantenimientoset(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'mantenimiento';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM mantenimiento WHERE description=".$this->db->escape($data['description'])));
				if($check == 0){
					$this->db->insert('mantenimiento', $data);
					echo 'Registro Agregado mantenimiento';
					logusu('mantenimiento','Registro '.$data['description'].' INCLUIDO');
				}else{
					echo "Ya existe es mantenimiento";
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id<=0){
				return false;
			}
			$nuevo  = $data[$mcodp];
			//unset($data[$mcodp]);
			$this->db->where('id', $id);
			$this->db->update('mantenimiento', $data);

			logusu('mantenimiento','mantenimiento '.$nuevo.' MODIFICADO');
			echo $nuevo." Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			//$this->db->where('id', $id);
			$this->db->delete('mantenimiento', array('id'=>$id));

			logusu('mantenimiento',"mantenimiento ELIMINADO");
			echo 'Registro Eliminado';
		}
	}

	//******************************************************************
	// Forma de Equipos
	//
	function equiposform(){
		$grid  = new $this->jqdatagrid;
		$editar = 'true';

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'false',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('description');
		$grid->label('Description');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('490');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('inventario/prode/ffequiposget'));
		$grid->setUrlput(site_url('inventario/prode/ffequiposset'));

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


		$msalida .= '</script>';
		$msalida .= '<div class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function ffequiposget(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('equipos');
		$response   = $grid->getData('equipos', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda los cambios
	//
	function ffequiposset(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'equipos';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		// print_r($data);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM equipos WHERE description=".$this->db->escape($data['description'])));
				if($check == 0){
					$this->db->insert('equipos', $data);
					echo 'Registro Agregado equipos';
					logusu('equipos','Registro '.$data['description'].' INCLUIDO');
				}else{
					echo "Ya existe es equipos";
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id<=0){
				return false;
			}
			$nuevo  = $data[$mcodp];
			//unset($data[$mcodp]);
			$this->db->where('id', $id);
			$this->db->update('equipos', $data);

			logusu('equipos','equipos '.$nuevo.' MODIFICADO');
			echo $nuevo." Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			//$this->db->where('id', $id);
			$this->db->delete('equipos', array('id'=>$id));

			logusu('equipos',"equipos ELIMINADO");
			echo 'Registro Eliminado';
		}
	}

	//******************************************************************
	// Forma de GASTOS DE APERTURA E INSTALACION
	//
	function gastosapinstform(){
		$grid  = new $this->jqdatagrid;
		$editar = 'true';

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'false',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('description');
		$grid->label('Description');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->showpager(true);
		$grid->setViewRecords(false);
		$grid->setWidth('490');
		$grid->setHeight('280');

		$grid->setUrlget(site_url('inventario/prode/ffgastosapinstget'));
		$grid->setUrlput(site_url('inventario/prode/ffgastosapinstset'));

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


		$msalida .= '</script>';
		$msalida .= '<div class="anexos"><table id="newapi'.$mgrid['gridname'].'"></table>';
		$msalida .= '<div id="pnewapi'.$mgrid['gridname'].'"></div></div>';

		echo $msalida;

	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function ffgastosapinstget(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('gastosapinst');
		$response   = $grid->getData('gastosapinst', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda los cambios
	//
	function ffgastosapinstset(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$mcodp  = 'gastosapinst';
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		// print_r($data);
		if($oper == 'add'){
			if(false == empty($data)){
				$check = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM gastosapinst WHERE description=".$this->db->escape($data['description'])));
				if($check == 0){
					$this->db->insert('gastosapinst', $data);
					echo 'Registro Agregado gastosapinst';
					logusu('gastosapinst','Registro '.$data['description'].' INCLUIDO');
				}else{
					echo "Ya existe es gastosapinst";
				}
			}else{
				echo 'Fallo Agregado!!!';
			}
		}elseif($oper == 'edit'){
			if($id<=0){
				return false;
			}
			$nuevo  = $data[$mcodp];
			//unset($data[$mcodp]);
			$this->db->where('id', $id);
			$this->db->update('gastosapinst', $data);

			logusu('gastosapinst','gastosapinst '.$nuevo.' MODIFICADO');
			echo $nuevo." Modificada";

		}elseif($oper == 'del'){
			if($id<=0){
				return false;
			}
			//$this->db->where('id', $id);
			$this->db->delete('gastosapinst', array('id'=>$id));

			logusu('gastosapinst',"gastosapinst ELIMINADO");
			echo 'Registro Eliminado';
		}
	}
	function instalar(){
		if (!$this->db->table_exists('prode')) {
			$mSQL="CREATE TABLE `prode` (
			  `numero` VARCHAR(8) NOT NULL COLLATE 'latin1_swedish_ci',
			  `fecha`  date        NOT NULL DEFAULT '0000-00-00',
			  `id`     int(11)     NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `numero` (`numero`)
			) ENGINE=Aria DEFAULT
			CHARSET=latin1 COLLATE=latin1_swedish_ci PAGE_CHECKSUM=1 COMMENT='Produccion estructura de costo'";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('prode');
		//if(!in_array('<#campo#>',$campos)){ }

		//Crea tabla para cargos
		if (!$this->db->table_exists('prodec')) {
			$mSQL="CREATE TABLE `prodec` (
			  `codigo`  varchar(5)  NOT NULL DEFAULT '',
			  `descrip` varchar(30) NOT NULL DEFAULT '',
			  `id`      int(11)     NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`),
			  UNIQUE KEY `codigo` (`codigo`,`descrip`)
			) ENGINE=Aria DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci PAGE_CHECKSUM=1 COMMENT='Produccion estructura de costos - Cargos'";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('prodemo')) {
			$mSQL="CREATE TABLE `prodemo` (
				`numero`     VARCHAR(8)    NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`descripro` VARCHAR(70) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`sueldob`    VARCHAR(8)    NOT NULL DEFAULT '' COMMENT 'sueldo basico' COLLATE 'latin1_swedish_ci',
				`cantidad`   DECIMAL(19,2) NOT NULL DEFAULT '0',
				`totasb`     DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'total sueldos basicos',
				`bonifextras`DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'bonificacion y extras',
				`domferi`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'domingos o feriados',
				`cticket`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'cesta ticket',
				`transporte` DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'transporte empleados',
				`vacaciones` DECIMAL(19,2) NOT NULL DEFAULT '0',
				`bonovaca`   DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'bono vacacional',
				`ferivaca`   DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'feriado en vacaciones',
				`util`       DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'utilidades',
				`antiguedad` DECIMAL(19,2) NOT NULL DEFAULT '0',
				`sso`        DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'seguro social obligatorio',
				`pforzoso`   DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'paro forzoso',
				`faov`       DECIMAL(19,2) NOT NULL DEFAULT '0',
				`ince`       DECIMAL(19,2) NOT NULL DEFAULT '0',
				`dotaciones` DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'dotaciones y uniformes',
				`habitacione`DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'habitacion a empleados',
				`utile`      DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'canastillas y utiles escolares',
				`gmedico`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'gastos medicos',
				`hcm`        DECIMAL(19,2) NOT NULL DEFAULT '0',
				`becacapa`   DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'becas y capaciotacion',
				`otros`      DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'otros gastos del personal',
				`totames`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'total mes',
				`totmsem`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'total mano de obra semanal',
				`totmdia`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'total mano de obra diaria',
				`totmh`      DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'total mano de obra por hora',
				`cantmes` DECIMAL(19,2) NOT NULL DEFAULT '0.00' COMMENT 'cantidad mes',
				`usuario`    VARCHAR(12)       NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`estampa`       TIMESTAMP     NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id`         INT(11)       NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE)
				COMMENT='Estructura de costo - Mano de obra'
				COLLATE='latin1_swedish_ci'
				ENGINE=Aria
				AUTO_INCREMENT=1";
			$this->db->query($mSQL);
		}

		//Tipo de produccion
		$this->datasis->traevalor('TIPOPRODUCCION','Tipo de produccion (ejemplo: cafe');

		//Para cafe
		$tipop = $this->datasis->traevalor('TIPOPRODUCCION','Tipo de produccion (ejemplo: cafe');
		if($tipop=='cafe'){
			//Crea cargos para estructura de costo cafe
			$mSQL 	= "SELECT COUNT(*) FROM prodec";
			$sql	= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data = array();
				$data['codigo']	= '01';
				$data['descrip']= 'Gerente';
				$this->db->insert('prodec',$data);

				$data = array();
				$data['codigo']	= '02';
				$data['descrip']= 'Administrador';
				$this->db->insert('prodec',$data);

				$data = array();
				$data['codigo']	= '03';
				$data['descrip']= 'Operador1';
				$this->db->insert('prodec',$data);

				$data = array();
				$data['codigo']	= '04';
				$data['descrip']= 'Operador2';
				$this->db->insert('prodec',$data);

				$data = array();
				$data['codigo']	= '05';
				$data['descrip']= 'Ayudante';
				$this->db->insert('prodec',$data);
			}
		}

		if (!$this->db->table_exists('mantenimiento')) {
			$mSQL="CREATE TABLE `mantenimiento` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`description` VARCHAR(100) NULL DEFAULT NULL,
				PRIMARY KEY (`id`) USING BTREE
			)
			COMMENT='Descripcion de mantenimiento'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			AUTO_INCREMENT=1
			";

			$this->db->query($mSQL);

			$mSQL = "SELECT COUNT(*) FROM mantenimiento";
			$exist= floatval($this->datasis->dameval($mSQL));
			if($exist==0){
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (1,'Mtto Tostadora')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (2,'Mtto Molino')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (3,'Calibración mesas de trabajo')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (4,'Kit Mtto de Compresores')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (5,'Kit Mtto Bombas')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (6,'Gomas para Tensores')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (7,'Lavado General')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (8,'Pintura')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (9,'Tensores Fijos')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (10,'Varios: Resortes, Tuercas y estoperas')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (11,'Mtto Planta Electrica')");
				$this->db->query("INSERT INTO `mantenimiento` (`id`, `description`) VALUES (12,'Detención y Extinción Incendio')");
			}
		}
		if(!$this->db->table_exists('nestcost')) {
			$mSQL="CREATE TABLE `nestcost` (
				`numero` INT(11) NOT NULL AUTO_INCREMENT,
				`usuario` CHAR(10) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`fecha` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`numero`) USING BTREE
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			AUTO_INCREMENT=1"
			;

			$this->db->query($mSQL);

		}

		if (!$this->db->table_exists('equipos')) {
			$mSQL="CREATE TABLE `equipos` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`description` VARCHAR(100) NULL DEFAULT NULL,
				PRIMARY KEY (`id`) USING BTREE
			)
			COMMENT='Descripcion de equipos'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			AUTO_INCREMENT=1
			";

			$this->db->query($mSQL);

			$mSQL = "SELECT COUNT(*) FROM equipos";
			$exist= floatval($this->datasis->dameval($mSQL));
			if($exist==0){
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (1,'BALANZAS')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (2,'BALANZAS 2')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (3,'MOLDES')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (4,'PINZAS')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (5,'MOLDES DE CUBIERTAS')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (6,'CHAROLAS DE SERVICIO')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (7,'BROCHAS 3”')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (8,'CHAROLAS PARA HORNEAR')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (9,'ESPATULAS')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (10,'CUCHARON SERVIDOR')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (11,'CACEROLAS')");
				$this->db->query("INSERT INTO `equipos` (`id`, `description`) VALUES (12,'TINAS DE ALUMINIO')");
			}
		}

		if (!$this->db->table_exists('gastosapinst')) {
			$mSQL="CREATE TABLE `gastosapinst` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`description` VARCHAR(100) NULL DEFAULT NULL,
				PRIMARY KEY (`id`) USING BTREE
			)
			COMMENT='GASTOS DE APERTURA E INSTALACION'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			AUTO_INCREMENT=1
			";

			$this->db->query($mSQL);

			$mSQL = "SELECT COUNT(*) FROM gastosapinst";
			$exist= floatval($this->datasis->dameval($mSQL));
			if($exist==0){
				$this->db->query("INSERT INTO `gastosapinst` (`id`, `description`) VALUES (1,'PERMISOS Y LICENCIAS')");
				$this->db->query("INSERT INTO `gastosapinst` (`id`, `description`) VALUES (2,'MEJORAS AL GALPON')");
				$this->db->query("INSERT INTO `gastosapinst` (`id`, `description`) VALUES (3,'GAS ESTACIONARIO')");
				$this->db->query("INSERT INTO `gastosapinst` (`id`, `description`) VALUES (4,'PLANTA ELECTRICA')");
				$this->db->query("INSERT INTO `gastosapinst` (`id`, `description`) VALUES (5,'TELEFONO')");
				$this->db->query("INSERT INTO `gastosapinst` (`id`, `description`) VALUES (6,'CHAROLAS DE SERVICIO')");
				$this->db->query("INSERT INTO `gastosapinst` (`id`, `description`) VALUES (7,'TANQUE DE AGUA ')");
			}
		}
		if (!$this->db->table_exists('actinv')) {
			$mSQL="CREATE TABLE `actinv` (
				`numero`        VARCHAR(8)   NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`id` 	        INT(11)      NOT NULL AUTO_INCREMENT,
				`detallemaq` 		VARCHAR(60)		 NULL DEFAULT NULL COMMENT 'Detalle maquinaria' COLLATE 'utf8mb4_spanish_ci',
				`detallemob` 		VARCHAR(60)		 NULL DEFAULT NULL COMMENT 'Detalle Mobiliario' COLLATE 'utf8mb4_spanish_ci',
				`detalleequi` 		VARCHAR(60)		 NULL DEFAULT NULL COMMENT 'Detalle equipos' COLLATE 'utf8mb4_spanish_ci',
				`detallegast` 		VARCHAR(60)		 NULL DEFAULT NULL COMMENT 'GASTOS DE APERTURA E INSTALACION' COLLATE 'utf8mb4_spanish_ci',
				`fecha_c`           DATE             NULL DEFAULT NULL COMMENT 'fecha de compra',
				`fecha_cmob`        DATE             NULL DEFAULT NULL COMMENT 'fecha de compra Mobiliario',
				`fecha_cequi`       DATE             NULL DEFAULT NULL COMMENT 'fecha de compra equipos',
				`fecha_cgast`       DATE             NULL DEFAULT NULL COMMENT 'fecha de compra gastos',
				`cant`              INT(11)          NULL DEFAULT '0' COMMENT 'cantidad',
				`cantmob`           INT(11)          NULL DEFAULT '0' COMMENT 'cantidad mobiliario',
				`cantequi`          INT(11)          NULL DEFAULT '0' COMMENT 'cantidad equipos',
				`cantgast`          INT(11)          NULL DEFAULT '0' COMMENT 'cantidad gastos',
				`v_util`            INT(11)          NULL DEFAULT '0' COMMENT 'Vida util Meses',
				`v_utilmob`         INT(11)          NULL DEFAULT '0' COMMENT 'Vida util Meses mobiliario',
				`v_utilequi`        INT(11)          NULL DEFAULT '0' COMMENT 'Vida util Meses equipos',
				`v_utilgast`        INT(11)          NULL DEFAULT '0' COMMENT 'Vida util Meses gastos',
				`v_residual`        INT(11)          NULL DEFAULT '0' COMMENT 'Valor Residual',
				`v_residualmob`     INT(11)          NULL DEFAULT '0' COMMENT 'Valor Residual mobiliario',
				`v_residualequi`    INT(11)          NULL DEFAULT '0' COMMENT 'Valor Residual equipos',
				`v_residualgast`    INT(11)          NULL DEFAULT '0' COMMENT 'Valor Residual gastos',
				`costoud`           DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'costo Unit $ USD',
				`costoudmob`        DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'costo Unit $ USD mobiliario',
				`costoudequi`       DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'costo Unit $ USD equipos',
				`costoudgast`       DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'costo Unit $ USD gastos',
				`v_actual`          DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Valor Actual $ USD',
				`v_actualmob`       DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Valor Actual $ USD mobiliario',
				`v_actualequi`      DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Valor Actual $ USD equipos',
				`v_actualgast`      DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Valor Actual $ USD gasto',
				`depreciacionM`     DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Mensual',
				`depreciacionMmob`  DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Mensual mobiliario',
				`depreciacionMequi` DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Mensual equipos',
				`depreciacionMgast` DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Mensual gastos',
				`depreciacionS`     DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Semana',
				`depreciacionSmob`  DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Semana mobiliario',
				`depreciacionSequi` DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Semana equipos',
				`depreciacionSgast` DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Semana gastos',
				`depreciacionD`     DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Diaria',
				`depreciacionDmob`  DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Diaria mobiliario',
				`depreciacionDequi` DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Diaria equipos',
				`depreciacionDgast` DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Diaria gastos',
				`depreciacionH`     DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Hora',
				`depreciacionHmob`  DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Horam mobiliario',
				`depreciacionHequi` DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Hora equipos',
				`depreciacionHgast` DECIMAL(19,2)    NULL DEFAULT '0' COMMENT 'Depreciacion Hora gastos',
				`estampa`       TIMESTAMP     NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				--`nombre`            VARCHAR(50)      NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				--`totalva`		    DECIMAL(19,2)    NULL DEFAULT NULL COMMENT 'Total Valor Actual $ USD',
				--`totaldm`           DECIMAL(19,2)    NULL DEFAULT NULL COMMENT 'Total Depreciacion Mensual',
				--`totalds`           DECIMAL(19,2)    NULL DEFAULT NULL COMMENT 'Total Depreciacion Semana',
				--`totaldd`           DECIMAL(19,2)    NULL DEFAULT NULL COMMENT 'Total Depreciacion Diaria',
				--`totaldh`           DECIMAL(19,2)    NULL DEFAULT NULL COMMENT 'Total Depreciacion Hora',
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE
			)
			COMMENT='Estructura de costo - Activos e Inventario'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			AUTO_INCREMENT=1";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('mantrepa')) {
			$mSQL="CREATE TABLE `mantrepa` (
				`id` 			INT(11) 	  NOT NULL AUTO_INCREMENT,
				`numero` 		VARCHAR(8)    NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`nombre` 		VARCHAR(50)		  NULL DEFAULT NULL COLLATE 'utf8mb4_spanish_ci',
				`detalle` 		VARCHAR(50)		  NULL DEFAULT NULL COMMENT 'Detalle' COLLATE 'utf8mb4_spanish_ci',
				`f_frecuencia` 	VARCHAR(15) 	  NULL DEFAULT NULL COMMENT 'Factor de Frecuencia' COLLATE 'utf8mb4_spanish_ci',
				`frecuencia`    INT(11)           NULL DEFAULT NULL COMMENT 'Frecuencia',
				`ctotald` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Costo Total en $',
				`ctotala` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Costo Anual  en $',
				`ctotalm` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Costo Mensual  en $',
				`ctotals` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Costo semanal en $',
				`ctotaldiar`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Costo Diario $',
				`estampa`       TIMESTAMP     NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE
			)
			COMMENT='Estructura de costo - Mantenimiento y Reparaciones Planta'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			AUTO_INCREMENT=1";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('cargafmano')) {
			$mSQL = "CREATE TABLE `cargafmano` (
				`id`            INT(11)      NOT NULL AUTO_INCREMENT,
				`numero`        VARCHAR(8)   NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`detallec`      VARCHAR(60)       NULL DEFAULT NULL COMMENT 'Detalle mano obra' COLLATE 'utf8mb4_spanish_ci',
				`detallecf`     VARCHAR(60)       NULL DEFAULT NULL COMMENT 'Detalle carga fabril' COLLATE 'utf8mb4_spanish_ci',
				`cmensualdo`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Mensual mo $',
				`csemanaldo`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Semanal mo $',
				`cdiariodo`     DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Diario  mo $',
				`chorad`        DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Hora mo $',
				`cmensualdocf`  DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Mensual cf $',
				`csemanaldocf`  DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Semanal cf $',
				`cdiariodocf`   DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Diario  cf $',
				`choradcf`      DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Hora cf $',
				-- `totalcme`      DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Total Costo Mensual Mo',
				-- `totalcse`      DECIMAL(19,2)       NULL DEFAULT '0' COMMENT 'Total Costo semanal MO',
				-- `totalcdiari`   DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Total Costo Diario MO',
				-- `totalchd`      DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Total Costo Hora MO',
				-- `totalcmecf`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Total Costo Mensual CF',
				-- `totalcsecf`    DECIMAL(19,2)       NULL DEFAULT '0' COMMENT 'Total Costo semanal CF',
				-- `totalcdiaricf` DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Total Costo Diario CF',
				-- `totalchdcf`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Total Costo Hora CF',
				`estampa`       TIMESTAMP     NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE
			)
			COMMENT='Estructura de costo - Mano de obra y Carga Fabril'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			AUTO_INCREMENT=1";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('empaque')) {
			$mSQL="CREATE TABLE `empaque` (
				`id` 			INT(11) 	  NOT NULL AUTO_INCREMENT,
				`numero` 		VARCHAR(8)    NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`detalleemp` 	VARCHAR(60)		  NULL DEFAULT NULL COMMENT 'Detalle' COLLATE 'utf8mb4_spanish_ci',
				`e1kgr` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT '1kgramo',
				`e500kgr` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT '500kgr',
				`e250kgr` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT '250kgr',
				`e200kgr` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT '200kgr',
			-- `total1kg`      DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'total 1kgramo',
			-- `total500kg`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'total 500kgramo',
			-- `total250kg`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Total 250kgram',
			-- `total200kg`    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Total 200kgram',
			-- `btotal1kg`     DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'total 1kgramo',
			-- `btotal500kg`   DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'total bultos 500kgramo',
			-- `btotal250kg`   DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Total bultos 250kgram',
			-- `btotal200kg`   DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Total bultos 200kgram',
				`estampa`       TIMESTAMP     NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE
			)
			COMMENT='Estructura de costo - Empaquetado'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria";
			$this->db->query($mSQL);
		}

		if (!$this->db->table_exists('resumpremisa')) {
			$mSQL="CREATE TABLE `resumpremisa` (
				`id` 			INT(11) 	  NOT NULL AUTO_INCREMENT,
				`numero` 		VARCHAR(8)    NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`prodesema` 	DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'produccion estimada semanal',
				`frecuenciap`    VARCHAR(10)       NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`merma` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'merma',
				`kgxbulto` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Kgs por Bulto',
				`pertigrano` 	DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Participacion Grano',
				`molido500` 	DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Molido de 500Grs',
				`molido250` 	DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Molido de 250Grs',
				`molido200` 	DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Molido de 200Grs',
				`materialc` 	VARCHAR(50)		  NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
				`recetax1` 		DECIMAL(19,2) 	  NULL DEFAULT '0',
				`cantidad` 		DECIMAL(19,2) 	  NULL DEFAULT '0',
				`cadauno` 		DECIMAL(19,2) 	  NULL DEFAULT '0',
				`cantidadtota` 	DECIMAL(19,2) 	  NULL DEFAULT '0',
				`totalmpi` 		DECIMAL(19,2)     NULL DEFAULT '0',
				`bultost`	    DECIMAL(19,2)     NULL DEFAULT '0',
				`kgrter`        DECIMAL(19,2)     NULL DEFAULT '0',
				`detallept`     VARCHAR(50)       NULL DEFAULT NULL COMMENT 'Descripcion del Articulo' COLLATE 'latin1_swedish_ci',
				`costotterm`    DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Costo Total Terminado',
				`canthr`        DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Cantidad horas mano de obra',
				`canthrsem`     DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Cantidad horas semana mano de obra',
				`canttmo`       DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Cantidad total en mano de obra',
				`porcentcf`     DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'porcentaje CF',
				`canthrcf`      DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Cantidad horas Carga Fabril',
				`canthfinalcf`  DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Cantidad horas final  Carga Fabril',
				`totalcf`       DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Total CF',
				`costotp`       DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Costo total de produccion',
				`costoxkgr`     DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Costo cafe produccion',
				`preciovent`    DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Precio de venta',
				`margen` 	    DECIMAL(19,2)     NULL DEFAULT '0' COMMENT 'Margen de venta',
				`estampa`       TIMESTAMP     NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE
			)
			COMMENT='Estructura de costo - Resumen '
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";
			$this->db->query($mSQL);

			$this->db->simple_query("INSERT INTO `sinv` (`codigo`, `grupo`, `descrip`, `descrip2`, `unidad`, `ubica`, `tipo`, `clave`, `comision`, `enlace`, `prov1`, `prepro1`, `pfecha1`, `prov2`, `prepro2`, `pfecha2`, `prov3`, `prepro3`, `pfecha3`, `pond`, `ultimo`, `pvp_s`, `pvp_bs`, `pvpprc`, `contbs`, `contprc`, `mayobs`, `mayoprc`, `exmin`, `exord`, `exdes`, `existen`, `fechav`, `fechac`, `iva`, `fracci`, `codbar`, `barras`, `exmax`, `margen1`, `margen2`, `margen3`, `margen4`, `base1`, `base2`, `base3`, `base4`, `precio1`, `precio2`, `precio3`, `precio4`, `serial`, `tdecimal`, `activo`, `dolar`, `redecen`, `formcal`, `fordeci`, `garantia`, `costotal`, `fechac2`, `peso`, `pesoneto`, `pondcal`, `alterno`, `aumento`, `modelo`, `marca`, `clase`, `oferta`, `fdesde`, `fhasta`, `derivado`, `cantderi`, `ppos1`, `ppos2`, `ppos3`, `ppos4`, `linea`, `depto`, `id`, `gasto`, `bonifica`, `bonicant`, `bonimax`, `fraccaja`, `standard`, `modificado`, `descufijo`, `exento`, `alto`, `ancho`, `largo`, `forma`, `mmargen`, `servidor`, `pm`, `pmb`, `mmargenplus`, `escala1`, `pescala1`, `escala2`, `pescala2`, `escala3`, `pescala3`, `url`, `ficha`, `maxven`, `minven`, `premin`, `vnega`, `mpps`, `cpe`, `linfe`, `lindia`, `lincan`, `margenu`, `sada`, `color`, `etiqueta`, `exhimax`, `exhimin`, `exhalma`, `aplicacion`, `area`, `conjunto`, `modides`, `preciomar`, `lote`, `pmarcado`, `talicuota`, `preciod1`, `preciod2`, `preciod3`, `preciod4`, `based1`, `based2`, `based3`, `based4`, `ultimod`, `pondd`, `standardd`, `origen`, `cotizacion`, `cotizaciond`, `preprod1`, `preprod2`, `preprod3`, `consigna`, `codigofp`, `ancla`, `anclaje`, `tasad`, `moneda`, `prvreg`, `ncompra`, `tasadolar`, `dolarizado`, `preciodolar`, `tasa`, `canxdtal`, `zonares`, `desdolar`, `vmayor`) VALUES ('BULTOPL', '0001', 'BULTO PLASTICO', NULL, 'BULTO', NULL, 'Articulo', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, 'FRUTO SANTO', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '00', '00', 441, NULL, 0.00, 0.00, 0.00, 0, 0.00, '2024-12-05 16:14:58', 0.0, 'N', NULL, NULL, NULL, NULL, 0.0, 'N', 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, NULL, NULL, 0, 0, '0', 'S', NULL, NULL, NULL, NULL, 0, 0.0, NULL, '', 'N', 0, 0, '', NULL, NULL, NULL, NULL, NULL, 'N', NULL, NULL, 0.000, 0.000, 0.000, 0.000, 0.000, 0.000, 0.000, 0.000, 0.0000, 0.0000, 0.0000, 'N', 0.0, 0.000, 0.000, 0.000, 0.000, 'N', NULL, 'N', 'N', 0.000, 'VES', NULL, '', 0.000, 'N', 0.000, NULL, 0, NULL, 0.0, 'N')");
			$this->db->simple_query("INSERT INTO `carg` (`cargo`, `descrip`, `sueldo`, `bono`, `grado`, `ec`) VALUES ('08', 'OPERADOR', 40.00, NULL, NULL, 'S');");
			$this->db->simple_query("INSERT INTO `carg` (`cargo`, `descrip`, `sueldo`, `bono`, `grado`, `ec`) VALUES ('09', 'OPERADOR II', 40.00, NULL, NULL, 'S');");
			$this->db->simple_query("INSERT INTO `carg` (`cargo`, `descrip`, `sueldo`, `bono`, `grado`, `ec`) VALUES ('10', 'AYUDANTE', 40.00, NULL, NULL, 'S');");
			


		}

		if (!$this->db->table_exists('premisa')) {
			$mSQL="CREATE TABLE `premisa` (
				`numero`        VARCHAR(8)   NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
				`id` 	        INT(11)      NOT NULL AUTO_INCREMENT,
				`dolarbcv` 		DECIMAL(19,2) NOT NULL DEFAULT '0',
				`dolarprom`	    DECIMAL(19,2) NOT NULL DEFAULT '0',
				`diaslm` 		INT(11)       NOT NULL DEFAULT '0' COMMENT 'días laborables mes',
				`horasl` 		INT(11) 	  NOT NULL DEFAULT '0' COMMENT 'Horas laborables día',
				`cestat` 		INT(11) 	  NOT NULL DEFAULT '0' COMMENT 'Cesta Ticket Mensual',
				`sueldmm`	    DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Sueldo Mínimo Mes',
				`bonot` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Bono de transporte',
				`vacaano` 		INT(11) 	  NOT NULL DEFAULT '0' COMMENT 'Vacaciones Año',
				`utilidaano` 	INT(11)		  NOT NULL DEFAULT '0' COMMENT 'Utilidades Año',
				`antiguedadano` INT(11) 	  NOT NULL DEFAULT '0' COMMENT 'Antiguedad Año',
				`vacames` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Vacaciones mes',
				`utilidames` 	INT(11)       NOT NULL DEFAULT '0' COMMENT 'Utilidades mes',
				`antiguedadmes` INT(11) 	  NOT NULL DEFAULT '0' COMMENT 'Antiguedad mes',
				`ssop` 			DECIMAL(19,2) NOT NULL DEFAULT '0',
				`parof` 		DECIMAL(19,2) NOT NULL DEFAULT '0' COMMENT 'Paro Forzoso',
				`faov` 			DECIMAL(19,2) NOT NULL DEFAULT '0',
				`inces` 		DECIMAL(19,2) NOT NULL DEFAULT '0',
				`estampa`       TIMESTAMP     NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				PRIMARY KEY (`id`) USING BTREE,
				INDEX `numero` (`numero`) USING BTREE
			)
			COMMENT='Estructura de costo - Premisas'
			COLLATE='latin1_swedish_ci'
			ENGINE=Aria
			";
			$this->db->query($mSQL);
		}
	}

}

?>