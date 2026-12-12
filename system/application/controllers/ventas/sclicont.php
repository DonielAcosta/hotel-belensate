<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
//require_once(BASEPATH.'application/controllers/ventas/sfac.php');
class Sclicont extends Controller {
	var $mModulo = 'SCLICONT';
	var $titp    = 'Contratos Periódicos';
	var $tits    = 'Contratos Periódicos';
	var $url     = 'ventas/sclicont/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre('SCLICONT', $ventana=0 );
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'159','titulo'=>'Contratos','mensaje'=>'Contratos','panel'=>'CONTRATOS','ejecutar'=>'ventas/sclicont','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		$this->instalar();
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
		$grid->wbotonadd(array('id'=>'gfactura',  'img'=>'images/circuloverde.png',    'alt' => 'Facturar', 'label'=>'Facturar todo'    ));
		$grid->wbotonadd(array('id'=>'gcliente',  'img'=>'images/circuloamarillo.png', 'alt' => 'Facturar', 'label'=>'Facturar cliente' ));
		$grid->wbotonadd(array('id'=>'gcontrato', 'img'=>'images/circuloazul.png',     'alt' => 'Facturar', 'label'=>'Facturar contrato'));

		if($this->datasis->sidapuede('SCLICONT','MODIFICA%')){
			$grid->wbotonadd(array('id'=>'gprecios',   'img'=>'images/cambiocodigo.jpg', 'alt' => 'Actualizar los precios por los de el maestro', 'label'=>'Actualizar Precios'));
		}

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
		$param['listados']    = $this->datasis->listados('SCLICONT', 'JQ');
		$param['otros']       = $this->datasis->otros('SCLICONT', 'JQ');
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

		$bodyscript .= $this->jqdatagrid->bsshow('sclicont', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'sclicont', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'sclicont', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('sclicont', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '380', '620' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$opt = array();
		for($i=0;$i<16;$i++){
			$mk  = mktime(0, 0, 0, date('n')+$i+1, 0, date('Y'));
			$ind = date('Ymd',$mk);
			$opt[$ind] = date('Y-m',$mk);
		}

		$addform  = '<form id=\'formsclicont\'>';
		$addform .= '<input type=\'checkbox\' id=\'_pend\' name=\'pend\' value=\'S\'>Crear facturas en estado pendiente<br />';
		$addform .= '<input type=\'checkbox\' id=\'_smes\' name=\'smes\' value=\'S\' onchange=\'if(this.checked){ $(\\"#mmhasta\\").hide(); }else{ $(\\"#mmhasta\\").show(); }\'>Facturar un solo mes <br />';
		$addform .= '<span id=\'mmhasta\'>Hasta el mes: '.str_replace("\n",'',addslashes(form_dropdown('mhasta', $opt,array(),'id="mhasta"'))).'</span><br />';
		$addform .= '</form>';
		$stdform  = 'pend:$(\'#_pend:checked\').val(), smes:$(\'#_smes:checked\').val(), mhasta:$(\'#mhasta\').val()';

		$bodyscript .= '
		$("#gfactura").click(function(){
			var temp = {
				state0:{
					html: "<h1>Generar las facturas</h1>Facturar todos los contratos de todos los clientes que esten pendientes. '.$addform.'",
					buttons: { Cancelar: false, Facturar: true},
					focus: 1,
					submit: function(e,v,m,f){
						if (v){
							$.prompt.goToState("state2");
							var murl = "'.site_url('ventas/sfac/lote/insert').'";
							$.post(murl,{'.$stdform.'}  ,function (data){
								$("'.$ngrid.'").trigger("reloadGrid");
								var jso = JSON.parse(data);
								$("#resuldata").html("Facturas generadas: "+jso.cana+"<br>"+jso.msj);
								$.prompt.goToState("state1");
							});
							e.preventDefault();
						}
					}
				},
				state1: {
					html: "<h1>Facturaci&oacute;n Concluida</h1><p id=\'resuldata\'></p>",
					focus: 2
				},
				state2: {
					html: "<h1>Por favor espere mientras se procesa la solicitud...</h1></p>",
					focus: 2
				}
			};
			$.prompt(temp);
		});';

		$fnow=date('Ym01');
		$bodyscript .= '
		$("#gcliente").click(function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var fnow= '.$fnow.';
				var fpag=Number(ret.upago.replace(/-/g, ""));

				if(fnow>fpag || true){
					var temp = {
						state0:{
							html: "<h1>Generar las facturas por cliente</h1>Facturar todos los contratos del cliente "+ret.cliente+" que esten pendientes. '.$addform.'",
							buttons: { Cancelar: false, Facturar: true},
							focus: 1,
							submit: function(e,v,m,f){
								if (v){
									$.prompt.goToState("state2");
									var murl = "'.site_url('ventas/sfac/lote/insert').'";
									$.post(murl,{'.$stdform.', cliente:ret.cliente}  ,function (data){
										jQuery("'.$ngrid.'").trigger("reloadGrid");
										var jso = JSON.parse(data);
										$("#resuldata").html("Facturas generadas: "+jso.cana+"<br>"+jso.msj);
										$.prompt.goToState("state1");
									});
									e.preventDefault();
								}
							}
						},
						state1: {
							html: "<h1>Facturaci&oacute;n Concluida</h1><p id=\'resuldata\'></p>",
							focus: 2
						},
						state2: {
							html: "<h1>Por favor espere mientras se procesa la solicitud...</h1></p>",
							focus: 2
						}
					};
					$.prompt(temp);
				}else{
					$.prompt("<h1>Registro no esta vencido</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';

		$bodyscript .= '
		$("#gcontrato").click(function(){
			var id = jQuery("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var fnow= '.$fnow.';
				var fpag=Number(ret.upago.replace(/-/g, ""));

				if(fnow>fpag || true){
					var temp = {
						state0:{
							html: "<h1>Generar las facturas por cliente</h1>Facturar solo el contrato "+ret.numero+". '.$addform.'",
							buttons: { Cancelar: false, Facturar: true},
							focus: 1,
							submit: function(e,v,m,f){
								if (v){
									$.prompt.goToState("state2");
									var murl = "'.site_url('ventas/sfac/lote/insert').'";
									$.post(murl,{'.$stdform.', contrato:ret.numero}  ,function (data){
										jQuery("'.$ngrid.'").trigger("reloadGrid");
										var jso = JSON.parse(data);
										$("#resuldata").html("Facturas generadas: "+jso.cana+"<br>"+jso.msj);
										$.prompt.goToState("state1");
									});
									e.preventDefault();
								}
							}
						},
						state1: {
							html: "<h1>Facturaci&oacute;n Concluida</h1><p id=\'resuldata\'></p>",
							focus: 2
						},
						state2: {
							html: "<h1>Por favor espere mientras se procesa la solicitud...</h1></p>",
							focus: 2
						}
					};
					$.prompt(temp);
				}else{
					$.prompt("<h1>Registro no esta vencido</h1>");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';


		$bodyscript .= '
		$("#gprecios").click(function(){
			var temp = {
				state0:{
					html: "<h1>Confirmaci&oacute;n:</h1>Seguro desea cambiar TODOS los precios de los servicios por los precios de el maestro?",
					buttons: {Si: true, No: false},
					focus: 1,
					submit: function(e,v,m,f){
						if(v){
							$.prompt.goToState("state2");
							var murl = "'.site_url($this->url.'cprecios').'";
							$.post(murl,{ },function (data){
								jQuery("'.$ngrid.'").trigger("reloadGrid");
								$("#resuldata").html("Fueron cambiados "+data+" precios.");
								$.prompt.goToState("state1");
							});
							e.preventDefault();
						}
					}
				},
				state1: {
					html: "<h1>Cambio Concluido</h1><p id=\'resuldata\'></p>",
					focus: 2
				},
				state2: {
					html: "<h1>Por favor espere mientras se procesa la solicitud...</h1></p>",
					focus: 2
				}
			};
			$.prompt(temp);
		});';

		$bodyscript .= '</script>';
		return $bodyscript;
	}

	function cprecios(){
		$mSQL="UPDATE sclicont AS a
			JOIN sinv AS b ON a.codigo=b.codigo
			SET
				a.base=a.cantidad*ROUND((b.precio1*100/(100+b.iva)),2),
				a.iva =a.cantidad*b.precio1*(1-100/(100+b.iva)),
				a.precio=ROUND((b.precio1*100/(100+b.iva)),2)
			WHERE a.cprecio<>'N'";
		$this->db->simple_query($mSQL);
		$afecta = $this->db->affected_rows();

		logusu('sclicont','Actualizo precios con el maestro de inventario, afectados: '.$afecta);
		echo $afecta;
	}

	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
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
		));


		$grid->addField('upago');
		$grid->label('Ult.Fact');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 75,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"U.Pago" }'
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 75,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('inicio');
		$grid->label('F.Inicio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('final');
		$grid->label('F.Final');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('cliente');
		$grid->label('Cliente');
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
			'editable'      => 'false',
			'width'         => 180,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));


		$grid->addField('cantidad');
		$grid->label('Cantidad');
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


		$grid->addField('base');
		$grid->label('Base');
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


		$grid->addField('precio');
		$grid->label('Precio');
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


		$grid->addField('importe');
		$grid->label('Importe');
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

		$grid->addField('cprecio');
		$grid->label('C.Precio');
		$grid->params(array(
			'align'         => "'center'",
			'width'         => 50,
			'editable'      => 'false',
			'search'        => 'true'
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
		$grid->setAdd(    $this->datasis->sidapuede('SCLICONT','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SCLICONT','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SCLICONT','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SCLICONT','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: sclicontadd, editfunc: sclicontedit, delfunc: sclicontdel, viewfunc: sclicontshow');

		$fnow=date('Ym01');

		$grid->setOnSelectRow('
		function(id){
			if(id){
				$.ajax({
					url: "'.site_url($this->url).'/tabla/"+id,
					success: function(msg){
						$("#ladicional").html(msg);
					}
				});
			}
		}');

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if(aData.status=="A"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#166D05" });
					var fnow = '.$fnow.';
					var fpag = 0;
					var upag = aData.upago;
					if (upag){
						fpag=Number(upag.replace(/-/g, ""));
						if(fnow>fpag){
							$(this).jqGrid( "setCell", rid, "upago","", {color:"#000000", background:"#FFDD00" });
						}
					} 
				}else if(aData.status=="S"){
					$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#C90623" });
				}
			}
		');

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		#GET url
		$grid->setUrlget(site_url($this->url.'getdata/'));

		if($deployed){
			return $grid->deploy();
		}else{
			return $grid;
		}
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		//$mWHERE = $grid->geneTopWhere('sclicont');
		//$response   = $grid->getData('sclicont', array(array("table" => "scli", "join" => "sclicont.cliente=scli.cliente", "fields" => array("nombre nombre"))), array(), false, $mWHERE, 'numero' );

		$mWHERE = $grid->geneTopWhere('view_sclicont');
		$response   = $grid->getData('view_sclicont', array(array()), array(), false, $mWHERE, 'id' );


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

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'inhabilitado';
		}elseif($oper == 'edit'){
			if(!is_array($data)){
				echo 'Parametros invalidos';
				return false;
			}

			$rowval = $this->datasis->damerow("SELECT cliente, numero, upago, status FROM sclicont WHERE id=${id}");
			if(empty($rowval)){
				echo 'Registro no encontrado';
				return false;
			}

			$posibles=array('upago');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			if(count($data)==0){
				echo 'No hay cambios';
				return false;
			}

			$this->db->where('id'       , $id);
			$this->db->update('sclicont', $data);

			$numero = $rowval['numero'];
			$status = $rowval['status'];
			$aupago = $rowval['upago'];
			if(isset($data['upago'])){
				$nupago = $data['upago'];
			}else{
				$nupago = $rowval['upago'];
			}

			logusu('sclicont',"Contrato periodico ${numero} MODIFICADO, U.Pago: ${aupago} -> ${nupago}, Estatus: ${status}, id: ${id}");

		}elseif($oper == 'del'){
			echo 'inabilitado';
		}
	}

	//******************************************************************
	// Edicion

	function dataedit(){
		$ivaaplica= $this->datasis->ivaplica();
		$this->rapyd->load('dataedit');
		$script = '
		var mtasa = '.floatval($ivaaplica['tasa']).';
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#inicio").datepicker({dateFormat:"dd/mm/yy"});
			$("#final").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
			totaliza();
			$("#cliente").focus();
		});
		';

		$script .= '
		$("#cliente").autocomplete({
			source: function( req, add){
				$.ajax({
					url:  "'.site_url('ajax/buscascli').'",
					type: "POST",
					dataType: "json",
					data: {"q":req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$("#cliente").val("");
								$("#nombre").html("");
								apprise("Cliente inexistente");
							}else{
								$.each(data,
									function(i, val){
										sugiere.push( val );
									}
								);
							}
							add(sugiere);
						},
					})
				},
				minLength: 2,
				select: function( event, ui ){
					$("#cliente").attr("readonly", "readonly");
					$("#cliente").val(ui.item.value);
					$("#nombre").html(ui.item.nombre);
					setTimeout(function() {  $("#cliente").removeAttr("readonly"); }, 1500);
				}
			});
		';

		$script .= '
		$("#codigo").autocomplete({
			delay: 600,
			autoFocus: true,
			source: function( req, add){
			$.ajax({
				url:  "'.site_url('ajax/buscasinv').'",
				type: "POST",
				dataType: "json",
				data: {"q":req.term.trim()},
				success:
					function(data){
						var sugiere = [];
						if(data.length==0){
							$("#codigoa").val("")
							$("#descrip").val("");
							$("#base").val("");
							$("#iva").val("");
							$("#precio").val("");
						}else{
							$.each(data,
								function(i, val){
									sugiere.push( val );
								}
							);
							add(sugiere);
						}
					}
			})
		},
		minLength: 2,
			select: function( event, ui ){
				var cana = Number($("#cantidad").val());
				mtasa = ui.item.iva;

				$("#codigo").attr("readonly", "readonly");
				$("#codigo").val(ui.item.value);
				$("#descrip").val(ui.item.descrip);
				if(!cana){
					$("#cantidad").val(1);
				}
				$("#precio").val(ui.item.base1);
				$("#base").val(ui.item.base1);
				totaliza();
				setTimeout(function() {  $("#codigo").removeAttr("readonly"); }, 1500);
			}
		});
		';

		$script .= '
		function totaliza(){
			var iva      = 0;
			var precio   = 0;
			var base     = 0;
			var importe  = 0;
			var cantidad = 0;

			cantidad = Number($("#cantidad").val())
			precio   = Number($("#precio").val());

			base    = roundNumber(cantidad*precio,2);
			iva     = roundNumber(base*mtasa/100,2);
			importe = base+iva;

			$("#base").val(base);
			$("#iva").val(iva);
			$("#importe").val(importe);

			$("#base_val").text(nformat(base,2));
			$("#iva_val").text(nformat(iva,2));
			$("#importe_val").text(nformat(importe,2));
		}
		';

		$script .= '
		$("#cantidad").keyup(function () {
			totaliza();
		});

		$("#precio").keyup(function () {
			totaliza();
		});
		';

		$edit = new DataEdit('', 'sclicont');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->back_url = site_url($this->url.'filteredgrid');

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='unique';
		$edit->numero->size =12;
		$edit->numero->maxlength =8;

		$edit->status = new dropdownField('Estatus','status');
		$edit->status->options(array('A'=> 'Activo','S'=>'Suspendido', 'T'=>'Terminado'));
		$edit->status->style='width:100px';
		$edit->status->rule ='required';

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha|required';
		$edit->fecha->insertValue = date('Y-m-d');
		$edit->fecha->calendar=false;
		$edit->fecha->size =12;
		$edit->fecha->maxlength =10;
		$edit->fecha->insertValue = date('Y-m-d');

		$edit->inicio = new dateonlyField('Inicio','inicio');
		$edit->inicio->rule='chfecha|required';
		$edit->inicio->insertValue = date('Y-m-d');
		$edit->inicio->calendar=false;
		$edit->inicio->size =12;
		$edit->inicio->maxlength =10;

		$edit->final = new dateonlyField('Final','final');
		$edit->final->rule='chfecha';
		$edit->final->calendar=false;
		$edit->final->size =12;
		$edit->final->maxlength =10;

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='required|existescli';
		$edit->cliente->size =12;
		$edit->cliente->maxlength =5;

		$edit->codigo = new inputField('C&oacute;digo','codigo');
		$edit->codigo->rule='required|existesinv';
		$edit->codigo->size =14;
		$edit->codigo->maxlength =15;

		$edit->descrip = new textareaField('Descripci&oacute;n','descrip');
		$edit->descrip->rule='';
		$edit->descrip->cols = 35;
		$edit->descrip->rows = 2;

		$edit->cantidad = new inputField('Cantidad','cantidad');
		$edit->cantidad->rule='numeric|mayorcero';
		$edit->cantidad->css_class='inputnum';
		$edit->cantidad->size =8;
		$edit->cantidad->maxlength =17;

		$edit->base = new inputField('Base','base');
		$edit->base->rule='numeric|mayorcero';
		$edit->base->type='inputhidden';

		$edit->iva = new inputField('IVA','iva');
		$edit->iva->rule='numeric|mayorcero';
		$edit->iva->type='inputhidden';

		$edit->precio = new inputField('Precio','precio');
		$edit->precio->rule='numeric|mayorcero';
		$edit->precio->css_class='inputnum';
		$edit->precio->size =16;
		$edit->precio->maxlength =17;

		$edit->observa = new textareaField('Observaciones','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 68;
		$edit->observa->rows = 2;

		$edit->cprecio = new checkboxField('Permitir cambio de precios', 'cprecio', 'S','N');
		$edit->cprecio->insertValue='S';
		$edit->cprecio->rule='enum[S,N]';

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			$conten['form']  =&  $edit;
			$data['content']  =  $this->load->view('view_sclicont', $conten, false);
		}
	}

	function _pre_insert($do){
		$do->set('upago',null);
		$numero  = $do->get('numero');
		$codigo  = $do->get('codigo');
		$dbcodigo= $this->db->escape($codigo);
		$tipo    = trim($this->datasis->dameval("SELECT tipo FROM sinv WHERE codigo=${dbcodigo}"));
		if($tipo[0]!='S'){
			$do->error_message_ar['pre_ins']='El codigo debe ser un servicio ';
			return false;
		}

		if(empty($numero)){
			$i = 0;
			do{
				$numero   = $this->datasis->fprox_numero('nsclicont');
				$dbnumero = $this->db->escape($numero);
				$sql  = "SELECT COUNT(*) AS cana FROM sclicont WHERE numero=${dbnumero}";
				$cana = $this->datasis->dameval($sql);
				$cana = intval($cana);

				if($i>1000){
					$do->error_message_ar['pre_ins']='Debe sugerir un codigo';
					return false;
				}
				$i++;
			}while($cana>0);

			$do->set('numero',$numero);
		}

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
		$numero  = $do->get('numero');
		$codigo  = $do->get('codigo');
		$cliente = $do->get('cliente');
		$status  = $do->get('status');
		$inicio  = $do->get('inicio');

		$primary =implode(',',$do->pk);
		logusu('sclicont',"Contrato periodico ${numero} CREADO, Estatus: ${status}, Cliente: ${cliente}, Codigo: ${codigo}, Inicio: ${inicio}, id: ${primary}");
	}

	function _post_update($do){
		$numero  = $do->get('numero');
		$codigo  = $do->get('codigo');
		$cliente = $do->get('cliente');
		$status  = $do->get('status');
		$inicio  = $do->get('inicio');

		$primary =implode(',',$do->pk);
		logusu('sclicont',"Contrato periodico ${numero} MODIFICADO, Estatus: ${status}, Cliente: ${cliente}, Codigo: ${codigo}, Inicio: ${inicio}, id: ${primary}");
	}

	function _post_delete($do){
		$numero  = $do->get('numero');
		$codigo  = $do->get('codigo');
		$cliente = $do->get('cliente');
		$status  = $do->get('status');
		$inicio  = $do->get('inicio');

		$primary =implode(',',$do->pk);
		logusu('sclicont',"Contrato periodico ${numero} ELIMINADO, Estatus: ${status}, Cliente: ${cliente}, Codigo: ${codigo}, Inicio: ${inicio}, id: ${primary}");
	}

	function tabla($id=null){
		$dbid=intval($id);
		$salida='';
		if($id>0){
			$row=$this->datasis->damerow("SELECT codigo,cliente,upago,numero FROM sclicont WHERE id=${dbid}");
			if(!empty($row)){
				$dbcliente = $this->db->escape(trim($row['cliente']));
				$dbcodigo  = $this->db->escape(trim($row['codigo']));
				$dbnumero  = $this->db->escape(trim($row['numero']));
				$upago     = $row['upago'];

				$tcodr = $this->datasis->damerow("SELECT SUM(base) AS t, COUNT(*) AS cana FROM sclicont WHERE status='A' AND codigo=${dbcodigo}");
				$tclir = $this->datasis->damerow("SELECT SUM(base) AS t, COUNT(*) AS cana FROM sclicont WHERE status='A' AND cliente=${dbcliente}");

				$ctcod = intval($tcodr['cana']);
				$ctcli = intval($tclir['cana']);

				$tota = floatval($this->datasis->dameval("SELECT SUM(base) AS t FROM sclicont WHERE status='A'"));
				$tcli = floatval($tclir['t']);
				$tcod = floatval($tcodr['t']);

				$fhasta=date('Y-m-d', mktime(0, 0, 0, date('n')+1, 0, date('Y')));
				$vtota = floatval($this->datasis->dameval("SELECT SUM(base) AS t FROM sclicont WHERE '${fhasta}' >= (upago + INTERVAL 1 MONTH) AND  status='A'"));

				$salida .= '<table>';
				$salida .= '<tr><td>Total cliente '.$ctcli.'</td><td align="right"><b>'.nformat($tcli).'</b></td><td align="right" style="font-size:0.8em">'.nformat($tcli*100/$tota,0).'%</td></tr>';
				$salida .= '<tr><td>Total servicio '.$ctcod.'</td><td align="right"><b>'.nformat($tcod).'</b></td><td align="right" style="font-size:0.8em">'.nformat($tcod*100/$tota,0).'%</td></tr>';
				$salida .= '<tr><td>Total general</td><td align="right"><b>'.nformat($tota).'</b></td><td align="right"></td></tr>';
				$salida .= '<tr><td>Vencido</td><td align="right"><b style="color:#FFDD00">'.nformat($vtota).'</b></td><td align="right"></td></tr>';
				$salida .= '</table>';

				//$rupago= $this->datasis->dameval("SELECT MAX(upago) AS v FROM sitems WHERE tipoa='F' AND contrato=${dbnumero}");
				//if(!empty($rupago)){
				//	if($upago!=$rupago){
				//		$dbrupago  = $this->db->escape($rupago);
				//		$this->db->simple_query("UPDATE sclicont SET upago=${dbrupago} WHERE id=${dbid}");
				//		$salida .= '**Ajustado**';
				//	}
				//}

				//Cuentas por Cobrar
				$mSQL = "SELECT cod_cli, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos FROM smov WHERE cod_cli=${dbcliente} AND abonos<>monto AND tipo_doc<>'AB' ORDER BY fecha DESC ";
				$query = $this->db->query($mSQL);
				$saldo = 0;
				if($query->num_rows() > 0){
					$salida .= '<br><table width=\'100%\' border=\'1\'>';
					$salida .= '<tr bgcolor=\'#E7E3E7\'><td colspan=\'3\'>Movimiento Pendientes en CxC</td></tr>';
					$salida .= '<tr bgcolor=\'#E7E3E7\'><td>Tp</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';
					$i = 1;
					foreach($query->result_array() as $row){
						if($i < 6){
							$salida .= '<tr>';
							$salida .= '<td>'.$row['tipo_doc'].'</td>';
							$salida .= '<td>'.$row['numero'].  '</td>';
							$salida .= '<td align=\'right\'>'.nformat($row['monto']-$row['abonos']).'</td>';
							$salida .= '</tr>';
						}
						if($i == 6){
							$salida .= '<tr>';
							$salida .= '<td colspan=\'3\'>Mas......</td>';
							$salida .= '</tr>';
						}
						if($row['tipo_doc'] == 'FC' || $row['tipo_doc'] == 'ND' || $row['tipo_doc'] == 'GI'){
							$saldo += $row['monto']-$row['abonos'];
						}else{
							$saldo -= $row['monto']-$row['abonos'];
						}
						$i ++;
					}
					$salida .= '<tr bgcolor=\'#D7C3C7\'><td colspan=\'4\' align=\'center\'>Saldo : '.nformat($saldo).'</td></tr>';
					$salida .= '</table>';
				}
				$query->free_result();
			}
		}
		echo $salida;
	}

	function instalar(){
		if(!$this->db->table_exists('sclicont')){
			$mSQL="CREATE TABLE `sclicont` (
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				`numero` CHAR(8) NULL DEFAULT NULL,
				`status` CHAR(1) NOT NULL DEFAULT 'A' COMMENT 'Activo, Suspendido, Terminado',
				`fecha` DATE NULL DEFAULT NULL,
				`inicio` DATE NULL DEFAULT NULL,
				`final` DATE NULL DEFAULT NULL,
				`cliente` CHAR(5) NULL DEFAULT NULL,
				`codigo` VARCHAR(15) NULL DEFAULT NULL,
				`descrip` TEXT NULL,
				`cantidad` DECIMAL(17,2) NULL DEFAULT '0.00',
				`base` DECIMAL(17,2) NULL DEFAULT '0.00',
				`iva` DECIMAL(17,2) NULL DEFAULT '0.00',
				`precio` DECIMAL(17,2) NULL DEFAULT '0.00',
				`observa` TEXT NULL,
				`upago` DATE NULL DEFAULT NULL,
				`cprecio` CHAR(1) NULL DEFAULT 'S',
				PRIMARY KEY (`id`)
			)
			COMMENT='Contratos recurrentes'
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('sclicont');
		if(!in_array('observa',$campos)){
			$this->db->simple_query('ALTER TABLE sclicont ADD COLUMN observa TEXT NULL ');
		}

		if(!in_array('upago',$campos)){
			$this->db->simple_query('ALTER TABLE sclicont ADD COLUMN upago DATE NULL ');
		}

		if(!in_array('cprecio',$campos)){
			$this->db->simple_query('ALTER TABLE `sclicont` ADD COLUMN `cprecio` CHAR(1) NULL DEFAULT \'S\' AFTER `upago`');
			$this->db->simple_query('DROP VIEW `view_sclicont`');
		}

		//$mSQL = "ALTER TABLE sclicont CHANGE COLUMN `upago` `upago` DATE NULL DEFAULT NULL AFTER observa;";
		//$this->db->query($mSQL);

		if(!$this->db->table_exists('view_sclicont')){
			$mSQL="CREATE ALGORITHM=UNDEFINED DEFINER=`".$this->db->username."`@`".$this->db->hostname."` SQL SECURITY DEFINER VIEW `view_sclicont` AS
				SELECT
					a.id,a.numero,a.status,a.fecha,a.inicio,a.final,a.cliente,b.nombre,a.codigo,a.descrip,a.cantidad,
					a.base,a.iva,a.precio,a.observa,a.upago,a.base+a.iva AS importe,a.cprecio
				FROM sclicont AS a
				JOIN scli     AS b ON a.cliente=b.cliente ";
			$this->db->simple_query($mSQL);
		}

	}
}
