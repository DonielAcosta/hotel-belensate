<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Wfac extends Controller {
	var $mModulo = 'WFAC';
	var $titp    = 'Pedidos Web';
	var $tits    = 'Pedidos Web';
	var $url     = 'ventas/wfac/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'WFAC', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'190','titulo'=>'Pedidos Web','mensaje'=>'Pedidos hechos desde la web','panel'=>'WEB','ejecutar'=>'ventas/wfac','target'=>'popu','visible'=>'S','pertenece'=>'100','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 950, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){
		$grid = $this->defgrid();
		$grid->setHeight('185');
		$param['grids'][] = $grid->deploy();

		$grid1   = $this->defgridit();
		$grid1->setHeight('190');
		$param['grids'][] = $grid1->deploy();

		// Configura los Paneles
		$readyLayout = $grid->readyLayout2( 212, 220, $param['grids'][0]['gridname'],$param['grids'][1]['gridname']);

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = "radicional", $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );


		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		$grid->wbotonadd(array("id"=>"imprime",  "img"=>"assets/default/images/print.png",  "alt" => "Reimprimir", "label"=>"Reimprimir"));
		$grid->wbotonadd(array("id"=>"envia",    "img"=>"assets/default/images/print.png",  "alt" => "Envia",      "label"=>"Envia"));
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
		$param['listados']    = $this->datasis->listados('WFAC', 'JQ');
		$param['otros']       = $this->datasis->otros('WFAC', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['readyLayout']  = $readyLayout;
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

		$bodyscript .= 'function devitload(id){$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1}); $(gridId2).trigger("reloadGrid");}';

		$bodyscript .= '
		$("#imprime").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				window.open(\''.site_url('formatos/ver/WFAC/').'/\'+id, \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes\');
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		});';

		$bodyscript .= '
		$("#envia").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				$.post("'.site_url('ventas/wfac/enviarped').'/"+ret.numero,
				function(data){
					$.prompt(data);
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un pedido</h1>");
			}
		});';


		$bodyscript .= $this->jqdatagrid->bsshow('wfac', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'wfac', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'wfac', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('wfac', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Enviar Pedido
	function enviarped($numero){
		$this->load->model('m_pedido');
		$resp=$this->m_pedido->enviarfac($numero);
		if ($resp=='1') {
			echo 'Pedido fue enviado satisfactoriamente!';
	
		} else {
			echo 'No hay Conexion intente mas tarde!';
		}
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
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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
			'cellattr'      => 'function(rowId, tv, aData, cm, rdata){
				var tips = "";
				if(aData.status !== undefined){
					if(aData.status=="C"){
						tips = "Cerrado";
					}else if(aData.status=="E"){
						tips = "Enviado";
					}else if(aData.status=="N"){
						tips = "Pendiente";
					}else if(aData.status=="A"){
						tips = "Autorizado";
					}else if(aData.status=="P"){
						tips = "Preparada";
					}else if(aData.status=="D"){
						tips = "Despachado";
					}
				}
				return \'title="\'+tips+\'"\';
			}'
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


		$grid->addField('cod_cli');
		$grid->label('Cod_cli');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('totals');
		$grid->label('Totals');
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


		$grid->addField('totalg');
		$grid->label('Totalg');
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




/*		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));*/


		$grid->addField('bultos');
		$grid->label('Bultos');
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
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('unidades');
		$grid->label('Unidades');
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
		$grid->setAdd(    $this->datasis->sidapuede('WFAC','FALSE' ));
		$grid->setEdit(   $this->datasis->sidapuede('WFAC','FALSE'));
		$grid->setDelete( $this->datasis->sidapuede('WFAC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('WFAC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: wfacadd, editfunc: wfacedit, delfunc: wfacdel, viewfunc: wfacshow");

		$grid->setOnSelectRow('		
		function(id){
			if(id){
				$(gridId2).jqGrid(\'setGridParam\',{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
				$(gridId2).trigger("reloadGrid");
			}
		}');

		$grid->setAfterInsertRow('
		function( rid, aData, rowe){
			if(aData.status == "C"){
				$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#616161" });
			}else if(aData.status =="E"){
				$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#ffeb3b" });
			}else if(aData.status =="N"){
				$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#ed0915" });
			}else if(aData.status =="A"){
				$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#f77500" });
			}else if(aData.status =="P"){
				$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#0373fc" });
			}else if(aData.status =="D"){
				$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#008B00" });
			}
		}'
		
		);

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
		$mWHERE = $grid->geneTopWhere('wfac');

		$response   = $grid->getData('wfac', array(array()), array(), false, $mWHERE );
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
				$check = $this->datasis->dameval("SELECT count(*) FROM wfac WHERE $mcodp=".$this->db->escape($data[$mcodp]));
				if ( $check == 0 ){
					$this->db->insert('wfac', $data);
					echo "Registro Agregado";

					logusu('WFAC',"Registro ????? INCLUIDO");
				} else
					echo "Ya existe un registro con ese $mcodp";
			} else
				echo "Fallo Agregado!!!";

		} elseif($oper == 'edit') {
			$nuevo  = $data[$mcodp];
			$anterior = $this->datasis->dameval("SELECT $mcodp FROM wfac WHERE id=$id");
			if ( $nuevo <> $anterior ){
				//si no son iguales borra el que existe y cambia
				$this->db->query("DELETE FROM wfac WHERE $mcodp=?", array($mcodp));
				$this->db->query("UPDATE wfac SET $mcodp=? WHERE $mcodp=?", array( $nuevo, $anterior ));
				$this->db->where("id", $id);
				$this->db->update("wfac", $data);
				logusu('WFAC',"$mcodp Cambiado/Fusionado Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Grupo Cambiado/Fusionado en clientes";
			} else {
				unset($data[$mcodp]);
				$this->db->where("id", $id);
				$this->db->update('wfac', $data);
				logusu('WFAC',"Grupo de Cliente  ".$nuevo." MODIFICADO");
				echo "$mcodp Modificado";
			}

		} elseif($oper == 'del') {
			$meco = $this->datasis->dameval("SELECT $mcodp FROM wfac WHERE id=$id");
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM wfac WHERE id='$id' ");
			if ($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			} else {
				$this->db->query("DELETE FROM wfac WHERE id=$id ");
				logusu('WFAC',"Registro ????? ELIMINADO");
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

		$edit = new DataEdit('', 'wfac');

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

		$edit->vence = new dateonlyField('Vence','vence');
		$edit->vence->rule='chfecha';
		$edit->vence->calendar=false;
		$edit->vence->size =10;
		$edit->vence->maxlength =8;

		$edit->vd = new inputField('Vd','vd');
		$edit->vd->rule='';
		$edit->vd->size =7;
		$edit->vd->maxlength =5;

		$edit->cod_cli = new inputField('Cod_cli','cod_cli');
		$edit->cod_cli->rule='';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =5;

		$edit->rifci = new inputField('Rifci','rifci');
		$edit->rifci->rule='';
		$edit->rifci->size =15;
		$edit->rifci->maxlength =13;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =42;
		$edit->nombre->maxlength =40;

		$edit->direc = new inputField('Direc','direc');
		$edit->direc->rule='';
		$edit->direc->size =202;
		$edit->direc->maxlength =200;

		$edit->dire1 = new inputField('Dire1','dire1');
		$edit->dire1->rule='';
		$edit->dire1->size =42;
		$edit->dire1->maxlength =40;

		$edit->referen = new inputField('Referen','referen');
		$edit->referen->rule='';
		$edit->referen->size =14;
		$edit->referen->maxlength =12;

		$edit->totals = new inputField('Totals','totals');
		$edit->totals->rule='numeric';
		$edit->totals->css_class='inputnum';
		$edit->totals->size =20;
		$edit->totals->maxlength =18;

		$edit->iva = new inputField('Iva','iva');
		$edit->iva->rule='numeric';
		$edit->iva->css_class='inputnum';
		$edit->iva->size =20;
		$edit->iva->maxlength =18;

		$edit->totalg = new inputField('Totalg','totalg');
		$edit->totalg->rule='numeric';
		$edit->totalg->css_class='inputnum';
		$edit->totalg->size =20;
		$edit->totalg->maxlength =18;

		$edit->status = new inputField('Status','status');
		$edit->status->rule='';
		$edit->status->size =3;
		$edit->status->maxlength =1;

		$edit->observa = new inputField('Observa','observa');
		$edit->observa->rule='';
		$edit->observa->size =52;
		$edit->observa->maxlength =50;

		$edit->observ1 = new inputField('Observ1','observ1');
		$edit->observ1->rule='';
		$edit->observ1->size =52;
		$edit->observ1->maxlength =50;

		$edit->cajero = new inputField('Cajero','cajero');
		$edit->cajero->rule='';
		$edit->cajero->size =7;
		$edit->cajero->maxlength =5;

		$edit->peso = new inputField('Peso','peso');
		$edit->peso->rule='numeric';
		$edit->peso->css_class='inputnum';
		$edit->peso->size =19;
		$edit->peso->maxlength =17;

		$edit->factura = new inputField('Factura','factura');
		$edit->factura->rule='';
		$edit->factura->size =10;
		$edit->factura->maxlength =8;

		$edit->snte = new inputField('Snte','snte');
		$edit->snte->rule='';
		$edit->snte->size =10;
		$edit->snte->maxlength =8;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->transac = new inputField('Transac','transac');
		$edit->transac->rule='';
		$edit->transac->size =10;
		$edit->transac->maxlength =8;

		$edit->zona = new inputField('Zona','zona');
		$edit->zona->rule='';
		$edit->zona->size =10;
		$edit->zona->maxlength =8;

		$edit->ciudad = new inputField('Ciudad','ciudad');
		$edit->ciudad->rule='';
		$edit->ciudad->size =42;
		$edit->ciudad->maxlength =40;

		$edit->presup = new inputField('Presup','presup');
		$edit->presup->rule='';
		$edit->presup->size =10;
		$edit->presup->maxlength =8;

		$edit->anticipo = new inputField('Anticipo','anticipo');
		$edit->anticipo->rule='';
		$edit->anticipo->size =19;
		$edit->anticipo->maxlength =17;

		$edit->entregar = new dateonlyField('Entregar','entregar');
		$edit->entregar->rule='chfecha';
		$edit->entregar->calendar=false;
		$edit->entregar->size =10;
		$edit->entregar->maxlength =8;

		$edit->numant = new inputField('Numant','numant');
		$edit->numant->rule='';
		$edit->numant->size =10;
		$edit->numant->maxlength =8;

		$edit->ftoma = new dateonlyField('Ftoma','ftoma');
		$edit->ftoma->rule='chfecha';
		$edit->ftoma->calendar=false;
		$edit->ftoma->size =10;
		$edit->ftoma->maxlength =8;

		$edit->fenvia = new dateonlyField('Fenvia','fenvia');
		$edit->fenvia->rule='chfecha';
		$edit->fenvia->calendar=false;
		$edit->fenvia->size =10;
		$edit->fenvia->maxlength =8;

		$edit->faplica = new dateonlyField('Faplica','faplica');
		$edit->faplica->rule='chfecha';
		$edit->faplica->calendar=false;
		$edit->faplica->size =10;
		$edit->faplica->maxlength =8;

		$edit->reserva = new inputField('Reserva','reserva');
		$edit->reserva->rule='';
		$edit->reserva->size =3;
		$edit->reserva->maxlength =1;

		$edit->bultos = new inputField('Bultos','bultos');
		$edit->bultos->rule='integer';
		$edit->bultos->css_class='inputonlynum';
		$edit->bultos->size =12;
		$edit->bultos->maxlength =10;

		$edit->autoriza = new inputField('Autoriza','autoriza');
		$edit->autoriza->rule='';
		$edit->autoriza->size =3;
		$edit->autoriza->maxlength =1;

		$edit->producir = new inputField('Producir','producir');
		$edit->producir->rule='';
		$edit->producir->size =3;
		$edit->producir->maxlength =1;

		$edit->ordprod = new inputField('Ordprod','ordprod');
		$edit->ordprod->rule='';
		$edit->ordprod->size =10;
		$edit->ordprod->maxlength =8;

		$edit->impresa = new inputField('Impresa','impresa');
		$edit->impresa->rule='';
		$edit->impresa->size =3;
		$edit->impresa->maxlength =1;

		$edit->lat = new inputField('Lat','lat');
		$edit->lat->rule='';
		$edit->lat->size =10;
		$edit->lat->maxlength =8;

		$edit->lon = new inputField('Lon','lon');
		$edit->lon->rule='';
		$edit->lon->size =10;
		$edit->lon->maxlength =8;

		$edit->acc = new inputField('Acc','acc');
		$edit->acc->rule='';
		$edit->acc->size =10;
		$edit->acc->maxlength =8;

		$edit->cprecio = new inputField('Cprecio','cprecio');
		$edit->cprecio->rule='';
		$edit->cprecio->size =3;
		$edit->cprecio->maxlength =1;

		$edit->prepara = new inputField('Prepara','prepara');
		$edit->prepara->rule='';
		$edit->prepara->size =3;
		$edit->prepara->maxlength =1;

		$edit->imprepa = new inputField('Imprepa','imprepa');
		$edit->imprepa->rule='';
		$edit->imprepa->size =3;
		$edit->imprepa->maxlength =1;

		$edit->fprepa = new dateonlyField('Fprepa','fprepa');
		$edit->fprepa->rule='chfecha';
		$edit->fprepa->calendar=false;
		$edit->fprepa->size =10;
		$edit->fprepa->maxlength =8;

		$edit->fimpre = new dateonlyField('Fimpre','fimpre');
		$edit->fimpre->rule='chfecha';
		$edit->fimpre->calendar=false;
		$edit->fimpre->size =10;
		$edit->fimpre->maxlength =8;

		$edit->impfis = new inputField('Impfis','impfis');
		$edit->impfis->rule='';
		$edit->impfis->size =3;
		$edit->impfis->maxlength =1;

		$edit->preparador = new inputField('Preparador','preparador');
		$edit->preparador->rule='integer';
		$edit->preparador->css_class='inputonlynum';
		$edit->preparador->size =13;
		$edit->preparador->maxlength =11;

		$edit->errores = new inputField('Errores','errores');
		$edit->errores->rule='integer';
		$edit->errores->css_class='inputonlynum';
		$edit->errores->size =13;
		$edit->errores->maxlength =11;

		$edit->piquero = new inputField('Piquero','piquero');
		$edit->piquero->rule='';
		$edit->piquero->size =22;
		$edit->piquero->maxlength =20;

		$edit->piqini = new dateonlyField('Piqini','piqini');
		$edit->piqini->rule='chfecha';
		$edit->piqini->calendar=false;
		$edit->piqini->size =10;
		$edit->piqini->maxlength =8;

		$edit->piqfin = new dateonlyField('Piqfin','piqfin');
		$edit->piqfin->rule='chfecha';
		$edit->piqfin->calendar=false;
		$edit->piqfin->size =10;
		$edit->piqfin->maxlength =8;

		$edit->descuento = new inputField('Descuento','descuento');
		$edit->descuento->rule='numeric';
		$edit->descuento->css_class='inputnum';
		$edit->descuento->size =12;
		$edit->descuento->maxlength =10;

		$edit->aprobado = new inputField('Aprobado','aprobado');
		$edit->aprobado->rule='';
		$edit->aprobado->size =3;
		$edit->aprobado->maxlength =1;

		$edit->hautoriza = new dateonlyField('Hautoriza','hautoriza');
		$edit->hautoriza->rule='chfecha';
		$edit->hautoriza->calendar=false;
		$edit->hautoriza->size =10;
		$edit->hautoriza->maxlength =8;

		$edit->promotor = new inputField('Promotor','promotor');
		$edit->promotor->rule='';
		$edit->promotor->size =7;
		$edit->promotor->maxlength =5;

		$edit->unidades = new inputField('Unidades','unidades');
		$edit->unidades->rule='numeric';
		$edit->unidades->css_class='inputnum';
		$edit->unidades->size =12;
		$edit->unidades->maxlength =10;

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
			//$data['content']  =  $this->load->view('view_wfac', $conten, false);
		}
	}

	//******************************************************************
	//Definicion del Grid y la Forma
	function defgridit( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('numa');
		$grid->label('Doc.');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => "'false'",
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('codigoa');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 15 }',
		));

		$grid->addField('descrip');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 280,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 15 }',
		));


		$grid->addField('cana');
		$grid->label('Cantidad');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 60,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


		$grid->addField('tota');
		$grid->label('Total');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 110,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));



		$grid->addField('iva');
		$grid->label('IVA');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('precio1');
		$grid->label('Precio 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));


/*		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));*/

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('190');
		$grid->setfilterToolbar(false);
		$grid->setToolbar('false', '"top"');

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		$grid->setDelete(false);
		$grid->setSearch(true);
		$grid->setRowNum(1000);
		$grid->setShrinkToFit('false');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdatait/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdatait/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdatait(){
		$id = $this->uri->segment(4);
		if($id === false){
			$id = $this->datasis->dameval('SELECT MAX(id) AS id FROM wfac');
		}
		if(empty($id)) return '';
		$dbid     = $this->db->escape($id);
		$row      = $this->datasis->damerow("SELECT status, numero FROM wfac WHERE id=${dbid}");
		if(empty($row)){
			return null;
		}
		$numero   = $row['numero'];
		$dbnumero = $this->db->escape($numero);

		$orderby= ' ORDER BY codigoa DESC ';
		
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT a.numa, a.codigoa, a.cana, a.tota, a.iva, a.fecha, b.descrip, b.precio1 FROM itwfac a JOIN sinv b ON a.codigoa = b.codigo WHERE numa=${dbnumero} ${orderby}";
		$response= $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	//Guarda la Informacion
	function setdatait(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;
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
		if (!$this->db->table_exists('wfac')) {
			$mSQL="CREATE TABLE `wfac` (
			  `numero`  char(8) NOT NULL DEFAULT '',
			  `fecha`   date DEFAULT '0000-00-00',
			  `vence`   date DEFAULT NULL,
			  `vd`      char(5) DEFAULT NULL,
			  `cod_cli` char(5) DEFAULT NULL,
			  `rifci`   char(13) DEFAULT NULL,
			  `nombre`  char(40) DEFAULT NULL,
			  `direc`   varchar(200) DEFAULT NULL,
			  `dire1`   char(40) DEFAULT NULL,
			  `referen` char(12) DEFAULT NULL,
			  `totals`  decimal(18,2) DEFAULT NULL,
			  `iva`     decimal(18,2) DEFAULT NULL,
			  `totalg`  decimal(18,2) DEFAULT NULL,
			  `status`  char(1) NOT NULL DEFAULT 'T',
			  `observa` char(50) DEFAULT NULL,
			  `observ1` char(50) DEFAULT NULL,
			  `cajero`  char(5) DEFAULT NULL,
			  `peso`    decimal(17,2) DEFAULT NULL,
			  `factura` char(8) DEFAULT NULL,
			  `snte`    char(8) DEFAULT NULL,
			  `usuario` char(12) DEFAULT NULL,
			  `estampa` date DEFAULT NULL,
			  `hora`    char(20) DEFAULT NULL,
			  `transac` char(8) DEFAULT NULL,
			  `zona`    char(8) DEFAULT NULL,
			  `ciudad`  char(40) DEFAULT NULL,
			  `presup`  char(8) DEFAULT NULL,
			  `anticipo` double(17,2) DEFAULT 0.00,
			  `entregar` date DEFAULT '0000-00-00',
			  `numant` char(8) DEFAULT NULL,
			  `ftoma` date DEFAULT '0000-00-00',
			  `fenvia` date DEFAULT '0000-00-00' COMMENT 'fecha en que el vendedor termino el pedido',
			  `faplica` date DEFAULT '0000-00-00' COMMENT 'fecha en que se aplicaron los descuentos',
			  `reserva` char(1) NOT NULL DEFAULT 'N',
			  `id` int(11) NOT NULL AUTO_INCREMENT,
			  `bultos` int(10) DEFAULT 1,
			  `autoriza` char(1) NOT NULL DEFAULT 'N',
			  `producir` char(1) NOT NULL DEFAULT 'N' COMMENT 'Enviar a Produccion',
			  `ordprod` varchar(8) NOT NULL DEFAULT '' COMMENT 'Nro de orden de Produccion',
			  `impresa` varchar(1) NOT NULL DEFAULT 'N' COMMENT 'Si fue impresa',
			  `lat` float DEFAULT NULL,
			  `lon` float DEFAULT NULL,
			  `acc` float DEFAULT NULL,
			  `cprecio` char(1) DEFAULT 'N',
			  `prepara` varchar(1) DEFAULT 'N',
			  `imprepa` varchar(1) DEFAULT 'N',
			  `fprepa` datetime DEFAULT NULL COMMENT 'Hora de Preparacion',
			  `fimpre` datetime DEFAULT NULL COMMENT 'Hora de impresion de hoja de picking',
			  `impfis` varchar(1) DEFAULT 'N' COMMENT 'Si esta en fisico',
			  `preparador` int(11) DEFAULT NULL COMMENT 'Preparador de Pedidos',
			  `errores` int(11) DEFAULT NULL COMMENT 'Preparador de Pedidos',
			  `piquero` varchar(20) DEFAULT NULL COMMENT 'Usuario piquero',
			  `piqini` datetime DEFAULT NULL COMMENT 'inicio de pique',
			  `piqfin` datetime DEFAULT NULL COMMENT 'fin de pique',
			  `descuento` decimal(10,2) DEFAULT 0.00,
			  `aprobado` varchar(1) DEFAULT 'N' COMMENT 'Aprobado por supervisor',
			  `hautoriza` datetime DEFAULT NULL COMMENT 'Hora de autorizacion',
			  `promotor` varchar(5) DEFAULT NULL COMMENT 'Promotor',
			  `unidades` decimal(10,2) DEFAULT 0.00,
			  PRIMARY KEY (`id`) USING BTREE,
			  UNIQUE KEY `numero` (`numero`) USING BTREE,
			  KEY `factura` (`factura`) USING BTREE,
			  KEY `cliente` (`cod_cli`) USING BTREE
			) ENGINE=MyISAM AUTO_INCREMENT=120639 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('wfac');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}

?>
