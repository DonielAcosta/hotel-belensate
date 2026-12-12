<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Egrem extends Controller {
	var $mModulo = 'EGREM';
	var $titp    = 'Modulo Egresos Doc';
	var $tits    = 'Modulo Egresos Doc';
	var $url     = 'finanzas/egrem/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'EGREM', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'529','titulo'=>'Proyecto','mensaje'=>'Proyecto','panel'=>'TESORERIA','ejecutar'=>'finanzas/egrem','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>800,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		if($this->datasis->traevalor('RM','(S/N)')=='S'){
			redirect($this->url.'jqdatag');
		}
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
		$grid->wbotonadd(array('id'=>'print', 'img'=>'assets/default/images/print.png',  'alt' => 'Imprimir Recibo', 'label'=>'Imprimir Recibo', 'tema'=>'anexos'));
		$grid->wbotonadd(array('id'=>'bcaja', 'img'=>'assets/default/images/groups.png', 'alt' => 'Gestionar Cajas', 'label'=>'Gestionar Cajas', 'tema'=>'anexos'));
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fcaja'  , 'title'=>'Gestionar cajas'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['listados']    = $this->datasis->listados('EGREM', 'JQ');
		$param['otros']       = $this->datasis->otros('EGREM', 'JQ');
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
		
		/*
		$bodyscript .= '
		$("#print").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				'.$this->datasis->jwinopen(site_url('formatos/ver/EGREM').'/\'+id+"/id"').';
			} else { $.prompt("<h1>Por favor Seleccione un documento primero</h1>");}
		});';
		*/

		$bodyscript .= '
		$("#print").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h2>Qu&eacute; formato desea imprimir?</h2>",{
					buttons: { \'PDF\': \'P\',\'Texto\':\'T\'} ,
					submit: function(e,v,m,f){
						if(v=="T"){
							window.open(\''.site_url('formatos/descargartxt/EGREM/').'/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
						}
						if(v=="P"){
							var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
							'.$this->datasis->jwinopen(site_url('formatos/ver/EGREM').'/\'+id+"/id"').';
						}
					}
				});
			} else { $.prompt("<h1>Por favor Seleccione un documento primero</h1>");}
		});';
		
		$bodyscript .= '
		function egremdel(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Gasto eliminado");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else{
								apprise("Registro no se puede eliminado");
							}
						}catch(e){
							$("#fborra").html(data);
							$("#fborra").dialog( "open" );
						}
					});
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		}';
		
		$bodyscript .= '
		$("#bcaja").click(function(){
			$.post("'.site_url($this->url.'cajas').'",
			function(data){
				$("#fcaja").html(data);
				$("#fcaja").dialog({height: 400, width: 320, title: "Cajas"});
				$("#fcaja").dialog( "open" );
			});
		});';

		$bodyscript .= $this->jqdatagrid->bsshow('egrem', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'egrem', $ngrid, $this->url );
		//$bodyscript .= $this->jqdatagrid->bsdel( 'egrem', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('egrem', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '480', '750' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}
	
	function cajas(){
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

		$grid->addField('caja');
		$grid->label('Codigo');
		$grid->params(array(
			'width'     => 80,
			'editable'  => 'true',
			'edittype'  => "'text'",
			'editrules' => '{required:true}'
			)
		);
		
		$grid->addField('nombre');
		$grid->label('Nombre');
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

		$grid->setUrlget(site_url('finanzas/egremcaj/getdata/'));
		$grid->setUrlput(site_url('finanzas/egremcaj/setdata/'));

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

		$grid->addField('caja');
		$grid->label('Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('sede');
		$grid->label('Sede');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('dpto');
		$grid->label('Dpto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));


		$grid->addField('codprv');
		$grid->label('Codprv');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));


		$grid->addField('rif');
		$grid->label('Rif');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));
		
		$grid->addField('monto');
		$grid->label('Monto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'align'         => "'right'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('tipodoc');
		$grid->label('Tipodoc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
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


		$grid->addField('codgasto');
		$grid->label('Codgasto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
		));


		$grid->addField('descrip');
		$grid->label('Descrip');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:40, maxlength: 40 }',
		));


		$grid->addField('observa');
		$grid->label('Observa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));
		
		$grid->addField('usuario');
		$grid->label('Usuario');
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
		$grid->setAdd(    $this->datasis->sidapuede('EGREM','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('EGREM','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('EGREM','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('EGREM','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: egremadd, editfunc: egremedit, delfunc: egremdel, viewfunc: egremshow");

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
		$mWHERE = $grid->geneTopWhere('egrem');

		$response   = $grid->getData('egrem', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM egrem WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('egrem', $data);
					echo "Registro Agregado";

					logusu('EGREM',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM egrem WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM egrem WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE egrem SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("egrem", $data);
				logusu('EGREM',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('egrem', $data);
				logusu('EGREM',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM egrem WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM egrem WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM egrem WHERE id=$id ");
				logusu('EGREM',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'egrem');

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

		$edit->caja = new dropdownField('Caja','caja');
		$edit->caja->rule = 'trim|required';
		//$edit->caja->option('','Seleccionar');
		$edit->caja->options("SELECT TRIM(caja) AS codigo, CONCAT_WS('-',caja,TRIM(nombre)) AS label FROM egremcaj ORDER BY caja");
		$edit->caja->style = 'width:98%;';

		$edit->sede = new dropdownField('Sede','sede');
		$edit->sede->rule = 'trim|required';
		//$edit->sede->option('','Seleccionar');
		$edit->sede->option('S1','MERIDA');
		$edit->sede->option('S2','VIGIA');
		$edit->sede->option('S3','BARINAS');
		$edit->sede->style = 'width:98%;';

		$edit->dpto = new dropdownField('Departamento','dpto');
		$edit->dpto->options("SELECT TRIM(depto) AS codigo, CONCAT_WS('-',depto,TRIM(descrip)) AS label FROM dpto WHERE tipo IN ('G','A') ORDER BY depto");
		$edit->dpto->rule = 'max_length[2]|required';
		$edit->dpto->style= 'width:98%;';
		$edit->dpto->rule = 'required';

		$edit->codprv = new inputField('Provee.','codprv');
		$edit->codprv->style = 'width:93%;';
		$edit->codprv->rule = 'required';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='required';
		$edit->nombre->maxlength =30;
		$edit->nombre->style = 'width:96%;';

		$edit->rif = new inputField('Rif','rif');
		$edit->rif->rule='required';
		$edit->rif->maxlength =12;
		$edit->rif->style = 'width:93%;';

		$edit->tipodoc = new dropdownField('Tipo','tipodoc');
		$edit->tipodoc->rule = 'trim|required';
		$edit->tipodoc->option('','Seleccionar');
		$edit->tipodoc->option('FC','FACTURA');
		$edit->tipodoc->option('RC','RECIBO');
		$edit->tipodoc->option('CP','COMPRA');
		$edit->tipodoc->option('TR','TRANSFERENCIA');
		$edit->tipodoc->option('AN','ANTICIPO');
		$edit->tipodoc->option('IG','INGRESO');
		$edit->tipodoc->style = 'width:98%;';

		$edit->numero = new inputField('Numero','numero');
		$edit->numero->rule='required';
		$edit->numero->maxlength =8;
		$edit->numero->style = 'width:96%;';

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha|required';
		$edit->fecha->calendar=false;
		$edit->fecha->maxlength =8;
		$edit->fecha->style = 'width:93%;';

		$edit->codgasto = new inputField('Gasto','codgasto');
		$edit->codgasto->rule='';
		$edit->codgasto->style = 'width:93%;';

		$edit->descrip = new inputField('Descrip','descrip');
		$edit->descrip->rule='';
		$edit->descrip->maxlength =40;
		$edit->descrip->style = 'width:96%;';
		
		$edit->monto = new inputField('Monto','monto');
		$edit->monto->css_class = 'inputnum';
		$edit->monto->rule      = 'required|mayorcero';
		$edit->monto->showformat= 'decimal';
		$edit->monto->status = 'modify';
		$edit->monto->style = 'width:90%;height:30px;font-size:16pt;font-weight:bold;color:#000000;background-color:#F9ECE6;';

		$edit->observa = new textareaField('Observa','observa');
		$edit->observa->rule='required';
		$edit->observa->maxlength =200;
		$edit->observa->cols = 20;
		$edit->observa->rows = 3;
		$edit->observa->style = 'width:98%;';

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
			$data['content']  =  $this->load->view('view_egrem', $conten, false);
		}
	}

	function _pre_insert($do){
		$tipodoc 	= $do->get('tipodoc');
		$codgasto	= $do->get('codgasto');
		$descrip	= $do->get('descrip');
		
		if($tipodoc == 'FC' || $tipodoc == 'RC'){
			if(empty($codgasto) || empty($descrip)){
				$do->error_message_ar['pre_ins']='Debe llenar el concepto del gasto';
				return false;
			}
		}
	}

	function traenum(){
		$data  	 = array();
		$dbtipo  = $this->db->escape($this->input->post('tipo'));
		$proxnum   = $this->datasis->dameval("SELECT LPAD(id+1,8,'0')  AS proxnum
		FROM egrem
		ORDER BY id DESC
		LIMIT 1 ");

			$data['proxnum'] = $proxnum;
			echo json_encode($data);

	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='';
		return true;
	}

	function _pre_delete($do){
		/*
		$do->error_message_ar['pre_del']='';
		return false;*/
	}

	function _post_insert($do){
		$id  	= $do->get('id');
		$dbid	= $this->db->escape($id);
		$usu 	= $this->session->userdata('usuario');
		$dbusu	= $this->db->escape($usu);
		
		$mSQL= "UPDATE egrem SET usuario=${dbusu} WHERE id=${dbid}";
		$this->db->query($mSQL);
		
		$primary =implode(',',$do->pk);
		logusu($do->table,"Creo $this->tits $primary ");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$id  	= $do->get('id');
		$dbid	= $this->db->escape($id);
		
		$mSQL	= "DELETE FROM egrem WHERE id=${dbid}";
		$this->db->query($mSQL);
		
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	function instalar(){
		$this->datasis->traevalor('RM','(S/N)');
		if (!$this->db->table_exists('egrem')) {
			$mSQL="CREATE TABLE `egrem` (
			  `caja` char(2) NOT NULL DEFAULT '',
			  `sede` char(2) NOT NULL DEFAULT '',
			  `dpto` char(2) NOT NULL DEFAULT '',
			  `codprv` char(5) NOT NULL DEFAULT '',
			  `nombre` char(30) NOT NULL DEFAULT '',
			  `rif` char(12) NOT NULL DEFAULT '',
			  `tipodoc` char(2) NOT NULL DEFAULT '',
			  `numero` char(8) NOT NULL DEFAULT '',
			  `fecha` date NOT NULL DEFAULT '0000-00-00',
			  `codgasto` char(6) NOT NULL DEFAULT '',
			  `descrip` char(40) NOT NULL DEFAULT '',
			  `monto` decimal(17,2) NOT NULL DEFAULT '',
			  `observa` char(200) NOT NULL DEFAULT '',
			  `usuario` CHAR(15) NOT NULL DEFAULT '',
			  `estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Egresos Moneda'";
			$this->db->query($mSQL);
		}
		
		if (!$this->db->table_exists('egremcaj')) {
			$mSQL="
			CREATE TABLE `egremcaj` (
				`caja` CHAR(2) NOT NULL DEFAULT '' COLLATE 'utf8mb4_general_ci',
				`nombre` CHAR(30) NOT NULL DEFAULT '' COLLATE 'utf8mb4_general_ci',
				`estampa` TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`) USING BTREE,
				UNIQUE INDEX `caja` (`caja`) USING BTREE
			)
			COMMENT='Caja Egrem'
			COLLATE='utf8mb4_general_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}
	}
}

?>
