<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Solicitud extends Controller {
	var $mModulo = 'SOLICITUD';
	var $titp    = 'Solicitudes';
	var $tits    = 'Solicitudes';
	var $url     = 'nomina/solicitud/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		//$this->datasis->modulo_nombre( 'SUELDOMIN', $ventana=0 );
	}

	function index(){
		$this->instalar();
		redirect($this->url.'principal');
	}

	function principal(){
		//Revisa si ingreso
		if(!$this->session->userdata('logged_in')){ 
			echo '<h1>Debe entrar al sistema con su usuario</h1>';
			return;
		}
		// 
		$script = '<script>';

		$script .= '
		function anticipo(){
			$.post("'.site_url('nomina/solianti/dataedit/create').'",{ usu: 1 }).done(
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog({ title:"Anticipos", height: 300, width: 450});
				$("#fedita").dialog( "open");
			});
		}';

		$script .= '
		function vacaciones(){
			$.post("'.site_url('nomina/solivaca/dataedit/create').'",{ usu: 1 }).done(
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog({ title:"Vacaciones", height: 400, width: 600});
				$("#fedita").dialog( "open");
			});
		}';

		$script .= '
		function permisos(){
			$.post("'.site_url('nomina/noper/dataedit/create').'",{ usu: 1 }).done(
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog({ title:"Permisos", height: 400, width: 600 });
				$("#fedita").dialog( "open");
			});
		}';


		$script .= '
		function productos(){
			$.post("'.site_url('ventas/snin/dataedit/create').'",{ usu: 1 }).done(
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog({ title:"Permisos", height: 500, width: 700 });
				$("#fedita").dialog( "open");
			});
		}';

		$script .= '
		function consultas(){
			window.open("'.site_url('reportes/ver/PRENOMTRA').'", \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
		}';

		$script .= '
		$("#fedita").dialog({
			autoOpen: false, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									$.prompt("Registro Guardado");
									$("#fedita").dialog( "close" );
									return true;
								} else {
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					})
				},
				"Cancelar": function() {
					$("#fedita").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function() {
				$("#fedita").html("");
			}
		});';


		$script .= '
	Calendar._DN = new Array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo");
	Calendar._SMN = new Array("Ene", "Feb", "Mar", "Abr", "Mayo", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic");
	Calendar._SDN = new Array("Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa", "Do");
	Calendar._MN = new Array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
	Calendar._TT = {};
	Calendar._TT["TODAY"] = "Hoy";
';

		$script .= '</script>';
	
		//Prepara la Factura
		$mError = '';
		$bultos     = 1;
		$preparador = 0;
		$errores    = 0;

		$content  = '<h1>Solicitudes</h1>';
		$content .= '<button id="banticip" onclick="anticipo()"   >Solicitar Anticipos</button>';
		$content .= '<button id="banticip" onclick="vacaciones()" >Solicitar Vacaciones</button>';
		$content .= '<button id="banticip" onclick="permisos()"   >Solicitar Permisos</button>';
		$content .= '<button id="banticip" onclick="productos()"  >Solicitar Productos</button>';
		$content .= '<button id="banticip" onclick="consultas()"  >Nomina</button>';

		$content .= '<div id="fedita" title="Agregar/Editar Registro"></div>';

		// Solicitudes pendientes
		$mSQL = '
			SELECT b.* 
			FROM usuario a 
			JOIN scli    b ON a.cedula = b.rifci
			WHERE us_codigo = '.$this->db->escape($this->session->userdata('usuario'));
		
		$scli      = $this->datasis->damereg($mSQL);
		if (empty($scli)){
			die('La cedula en la ficha de usuario debe conicidir con el rif en la ficha de cliente para el usuario');
		}
		
		$dbcliente = $this->db->escape($scli['cliente']);

		$mSQL  = "SELECT cod_cli, MID(nombre,1,25) nombre, fecha, tipo_doc, numero, monto, abonos FROM smov WHERE cod_cli=${dbcliente} AND abonos<>monto AND tipo_doc<>'AB' ORDER BY fecha DESC";
		$query = $this->db->query($mSQL);
		$saldo = 0;
		$salida = '<table width=><tr><td valign="top">';
		if($query->num_rows() > 0){
			$salida .= '
			<table style="width:200pt;border:1px solid black;border-collapse:collapse;padding:0px;">
				<tr bgcolor=\'#e7e3e7\'>
					<td colspan="4" align="center"><b>Movimiento en Cuentas X Cobrar</b></td>
				</tr>
				<tr bgcolor=\'#e7e3e7\'>
					<td align=\'center\'>Fecha</td>
					<td>Tp</td>
					<td align=\'center\'>N&uacute;mero</td>
					<td align=\'center\'>Monto</td>
				</tr>';
			foreach ($query->result_array() as $row){
				$salida .= '<tr>';
				$salida .= '<td>'.dbdate_to_human($row['fecha']).'</td>';
				$salida .= '<td>'.$row['tipo_doc'].'</td>';
				$salida .= '<td>'.$row['numero'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']-$row['abonos']).'</td>';
				$salida .= '</tr>';
				if($row['tipo_doc'] == 'FC' || $row['tipo_doc'] == 'ND' || $row['tipo_doc'] == 'GI' )
					$saldo += $row['monto']-$row['abonos'];
				else
					$saldo -= $row['monto']-$row['abonos'];
			}
			$salida .= '<tr bgcolor="#BABBC2"><td colspan="3" align="right">Total Adeudado</td><td align=\'right\'><b>'.nformat($saldo).'</b></td></tr>';
			$salida .= '<tr bgcolor="#C4F7BB"><td colspan="3" align="right">Limite de Credito</td><td align=\'right\'><b>'.nformat($scli['limite']).'</b></td></tr>';
			$salida .= '<tr bgcolor="#d7c3c7"><td colspan="3" align="right">Monto Disponible</td><td align="right"><b style="font-size:12pt;">'.nformat($scli['limite']-$saldo).'</b></td></tr>';
			$salida .= '</table>';
		}
		$query->free_result();

		// Busca las solicitudes
		$mSQL  = "
		SELECT a.*, b.fecha 
		FROM itsnin a 
		JOIN snin b ON a.numero=b.numero 
		WHERE b.cod_cli=${dbcliente} AND b.tipo != 'A'
		ORDER BY a.numero DESC, a.codigo
		LIMIT 120
		";
		//$salida .= $mSQL;
		$query = $this->db->query($mSQL);
		$saldoit = 0;
		$salida .= '</td><td valign="top">';
		$numero = 'XXXX';
		if($query->num_rows() > 0){
			$salida .= '
			<table style="width:100%;border:1px solid black;border-collapse:collapse;padding:0px;">
				<tr bgcolor="#ADD8E6">
					<th colspan="4" align="center"><b>Pedidos Reciente (ultimos 120 productos)</b></th>
				</tr>
				<tr bgcolor="#e7e3e7">
					<td align="center">Codigo</td>
					<td align="center">Descripcion</td>
					<td align="center">Cant.</td>
					<td align="center">Importe</td>
				</tr>';
			foreach ($query->result_array() as $row){
				if ($numero <> $row['numero'] ){
					if ( $saldoit > 0 )
						$salida .= '<tr bgcolor="#ADD8E6"><td colspan="3" align="right">Monto </td><td align="right"><b style="font-size:10pt;">'.nformat($saldoit).'</b></td></tr>';
					$salida .= '<tr bgcolor="#161672">';
					$salida .= '<td style="color:white;font-size:10pt;" colspan="4"><b>Fecha: '.dbdate_to_human($row['fecha']).' ';
					$salida .= 'Nro. '.$row['numero'].' Tipo: '.$row['tipo'].'</b></td>';
					$salida .= '</tr>';
					
					$numero = $row['numero'];
					$saldoit = 0;
				}
				$salida .= '<tr>';
				$salida .= '<td>'.$row['codigo'].'</td>';
				$salida .= '<td>'.$row['desca'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['cana'],0).'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['importe']).'</td>';
				$salida .= '</tr>';
				$saldoit += $row['importe'];
			}
			$salida .= '<tr bgcolor="#ADD8E6"><td colspan="3" align="right">Monto </td><td align="right"><b style="font-size:10pt;">'.nformat($saldoit).'</b></td></tr>';
			$salida .= '</table>';
		}
		$query->free_result();
		$salida .= '</td></tr></table>';

		$content  .= $salida;
		$content .= $script;

		$data['error']   = $mError;
		$data['head']    = script('jquery-min.js');
		$data['head']   .= script('jquery-migrate-min.js');
		$data['head']   .=  phpscript('nformat.js');
		$data['head']   .= script('jquery-ui.custom.min.js');
		$data['head']   .= script('plugins/jquery.numeric.pack.js');
		$data['head']   .= script('plugins/jquery.floatnumber.js');
		$data['head']   .= script('plugins/jquery.maskedinput.min.js');
		$data['head']   .= styledi('rapyd.css');
		$data['head']   .= styledi('ventanas.css');
		$data['head']   .= style('themes/proteo/proteo.css');

		$data['head']   .= '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.css" type="text/css">'."\n";
		$data['head']   .= '<link rel="stylesheet" href="'.base_url().'system/application/rapyd/elements/proteo/css/rapyd_components.css" type="text/css" />'."\n";
		$data['head']   .= '<script language="javascript" type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar.js"></script>'."\n";
		$data['head']   .= '<script language="javascript" type="text/javascript" src="'.base_url().'system/application/rapyd/libraries/jscalendar/calendar-setup.js"></script>'."\n";

		
		$data['head']   .= $this->rapyd->get_head();
		$data['head']   .= style('impromptu/default.css');
		$data['head']   .= script('jquery-impromptu.js');
		$data['content'] = $content;
		$this->load->view('view_ventanas', $data);  
	}

	//******************************************************************
	//Layout en la Ventana
	//
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		//$grid->wbotonadd(array("id"=>"edocta",   "img"=>"images/pdf_logo.gif",  "alt" => "Formato PDF", "label"=>"Ejemplo"));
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
		$param['listados']    = $this->datasis->listados('SUELDOMIN', 'JQ');
		$param['otros']       = $this->datasis->otros('SUELDOMIN', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	//Funciones de los Botones
	//
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';

		$bodyscript .= '
		function sueldominadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			});
		};';

		$bodyscript .= '
		function sueldominedit(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function sueldominshow(){
			var id = jQuery("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
				mId = id;
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog( "open" );
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function sueldomindel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if (json.status == "A"){
								apprise("Registro eliminado");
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
		};';
		//Wraper de javascript
		$bodyscript .= '
		$(function(){
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = jQuery("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 300, width: 500, modal: true,
			buttons: {
				"Guardar": function() {
					var bValid = true;
					var murl = $("#df1").attr("action");
					allFields.removeClass( "ui-state-error" );
					$.ajax({
						type: "POST", dataType: "html", async: false,
						url: murl,
						data: $("#df1").serialize(),
						success: function(r,s,x){
							try{
								var json = JSON.parse(r);
								if (json.status == "A"){
									apprise("Registro Guardado");
									$( "#fedita" ).dialog( "close" );
									grid.trigger("reloadGrid");
									//'.$this->datasis->jwinopen(site_url('formatos/ver/SUELDOMIN').'/\'+res.id+\'/id\'').';
									return true;
								} else {
									apprise(json.mensaje);
								}
							}catch(e){
								$("#fedita").html(r);
							}
						}
					})
				},
				"Cancelar": function() {
					$("#fedita").html("");
					$( this ).dialog( "close" );
				}
			},
			close: function() {
				$("#fedita").html("");
				allFields.val( "" ).removeClass( "ui-state-error" );
			}
		});';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fshow").html("");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				$("#fshow").html("");
			}
		});';

		$bodyscript .= '
		$("#fborra").dialog({
			autoOpen: false, height: 300, width: 400, modal: true,
			buttons: {
				"Aceptar": function() {
					$("#fborra").html("");
					jQuery("#newapi'.$grid0.'").trigger("reloadGrid");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				jQuery("#newapi'.$grid0.'").trigger("reloadGrid");
				$("#fborra").html("");
			}
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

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


		$grid->addField('gaceta');
		$grid->label('Gaceta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));

		$grid->addField('aplica');
		$grid->label('Aplicaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Aplicacion" }'
		));

		$grid->addField('valor');
		$grid->label('Valor');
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
		$grid->setAdd(    $this->datasis->sidapuede('SUELDOMIN','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('SUELDOMIN','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SUELDOMIN','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('SUELDOMIN','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: sueldominadd, editfunc: sueldominedit, delfunc: sueldomindel, viewfunc: sueldominshow');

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
		$mWHERE = $grid->geneTopWhere('sueldomin');

		$response   = $grid->getData('sueldomin', array(array()), array(), false, $mWHERE );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion del Grid o Tabla
	//
	function setData(){
		echo 'Deshabilitado';
	}

	//******************************************************************
	// Edicion

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#aplica").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';

		$edit = new DataEdit($this->tits, 'sueldomin');

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert', '_pre_insert');
		$edit->pre_process( 'update', '_pre_update');
		$edit->pre_process( 'delete', '_pre_delete');

		$edit->gaceta = new inputField('Gaceta','gaceta');
		$edit->gaceta->rule='';
		$edit->gaceta->size =20;
		$edit->gaceta->maxlength =50;

		$edit->fecha = new dateonlyField('Fecha de la gaceta','fecha');
		$edit->fecha->rule='chfecha|required';
		$edit->fecha->size =12;
		$edit->fecha->maxlength = 8;
		$edit->fecha->calendar=false;

		$edit->aplica = new dateonlyField('Fecha de aplicaci&oacute;n','aplica');
		$edit->aplica->rule='chfecha|required';
		$edit->aplica->size =12;
		$edit->aplica->maxlength = 8;
		$edit->aplica->calendar=false;

		$edit->valor = new inputField('Monto del sueldo m&iacute;nimo','valor');
		$edit->valor->rule='numeric|required';
		$edit->valor->css_class='inputnum';
		$edit->valor->size = 14;
		$edit->valor->maxlength = 12;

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
		$valor  = $do->get('valor');
		$aplica = $do->get('aplica');
		$sueldo = floatval($this->datasis->dameval("SELECT valor FROM sueldomin ORDER BY fecha DESC LIMIT 1"));
		if($sueldo>0){
			$this->db->simple_query("UPDATE valores SET valor=${sueldo} WHERE nombre='SUELDOMINIMO'");
		}
		$primary =implode(',',$do->pk);
		logusu($do->table,"Sueldo minimo CREADO ${primary}, Valor: ${valor}, Aplica: ${aplica}");
	}

	function _post_update($do){
		$valor  = $do->get('valor');
		$aplica = $do->get('aplica');
		$sueldo = floatval($this->datasis->dameval("SELECT valor FROM sueldomin ORDER BY fecha DESC LIMIT 1"));
		if($sueldo>0){
			$this->db->simple_query("UPDATE valores SET valor=${sueldo} WHERE nombre='SUELDOMINIMO'");
		}
		$primary =implode(',',$do->pk);
		logusu($do->table,"Sueldo minimo MODIFICADO ${primary}, Valor: ${valor}, Aplica: ${aplica}");
	}

	function _post_delete($do){
		$valor  = $do->get('valor');
		$aplica = $do->get('aplica');
		$primary =implode(',',$do->pk);
		logusu($do->table,"Sueldo minimo ELIMINADO ${primary}, Valor: ${valor}, Aplica: ${aplica}");
	}

	function instalar(){
		$this->datasis->creaintramenu( $opcion = array('modulo'=>'70C','titulo'=>'Sueldo Minimo','mensaje'=>'Sueldo Minimo','panel'=>'REGISTROS','ejecutar'=>'nomina/sueldomin','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>530,'alto'=>400) );   // Crea opcion en el menu
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
		if (!$this->db->table_exists('sueldomin')){
			$mSQL="CREATE TABLE sueldomin (
				fecha  DATE          NULL DEFAULT NULL COMMENT 'Fecha de la Gaceta',
				gaceta VARCHAR(50)   NULL DEFAULT NULL COMMENT 'Numero de Gaceta',
				aplica DATE          NULL DEFAULT NULL COMMENT 'Fecha de Aplicacion',
				valor  DECIMAL(12,2) NULL DEFAULT NULL COMMENT 'Sueldo Minimo Mensual',
				id     INT(11)   NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			UNIQUE INDEX `aplica` (`aplica`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);

		}

		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2007-05-02', '38.674', '2007-05-01', 614.79 )");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2008-04-30', '38.921', '2008-05-01', 799.23 )");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2009-04-01', '39.151', '2009-09-01', 959.08 )");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2009-04-01', '39.151', '2009-05-01', 879.15 )");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2010-02-23', '39.372', '2010-03-01', 1064.25)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2010-02-23', '39.372', '2010-09-01', 1223.89)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2011-04-26', '39.660', '2011-05-01', 1407.47)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2011-04-26', '39.660', '2011-09-01', 1548.22)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2012-04-24', '39.908', '2012-09-01', 2047.48)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2012-04-24', '39.908', '2012-05-01', 1780.45)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2013-04-30', '41.157', '2013-05-01', 2457.02)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2013-04-30', '41.157', '2013-09-01', 2702.73)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2013-04-30', '41.275', '2013-11-01', 2973.00)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2014-01-06', '40.327', '2014-01-01', 3270.30)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2014-04-29', '4.0401', '2014-05-01', 4251.40)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2014-11-17', '4.542' , '2014-12-01', 4889.11)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2015-02-06', '4.597' , '2015-02-01', 5622.48)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2015-05-08', '6.181' , '2015-05-01', 6746.98)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2015-05-08', '6.181' , '2015-07-01', 7421.68)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2015-10-19', '40.769', '2015-11-01', 9648.18)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2016-02-19', '40.852', '2016-03-01', 11577.81)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2016-04-29', '40.893', '2016-05-01', 15051.15)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2016-08-12', '40.965', '2016-09-01', 22576.73)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2016-10-28', '41.019', '2016-11-01', 27092.10)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2017-01-09', '41.070', '2017-01-01', 40638.15)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2017-05-01', '6.292' , '2017-05-01', 65021.04)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2017-07-02', '6.313' , '2017-07-01', 97531.00)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2017-09-07', '41.231', '2017-09-01', 136544.18)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2017-11-01', '41.269', '2017-11-01', 177507.44)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2018-01-01', '6.354' , '2018-01-01', 248510.42)");
		$this->db->simple_query("INSERT IGNORE INTO `sueldomin` (`fecha`, `gaceta`, `aplica`, `valor`) VALUES ('2018-03-01', '41.351', '2018-03-01', 392646.00)");

		//$campos=$this->db->list_fields('sueldomin');
		//if(!in_array('<#campo#>',$campos)){ }
	}
}
