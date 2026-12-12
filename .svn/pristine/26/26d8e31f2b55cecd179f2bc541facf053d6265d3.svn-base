<?php
class Viefac extends Controller {
	var $mModulo = 'VIEFAC';
	var $titp    = 'VENTAS POR PDV';
	var $tits    = 'VENTAS POR PDV';
	var $url     = 'supermercado/viefac/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'VIEFAC', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'160','titulo'=>'Facturas PDV','mensaje'=>'Facturas Punto de Ventas','panel'=>'SUPERMERCADO','ejecutar'=>'supermercado/viefac','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 900, 600, substr($this->url,0,-1) );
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

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		//Botones Panel Izq
		//$grid->wbotonadd(array("id"=>"imprime",   "img"=>"assets/default/images/print.png","alt" => 'Reimprimir Documento', "label"=>"Reimprimir"));
		$grid->wbotonadd(array("id"=>"retencion", "img"=>"images/agregar.jpg","alt" => 'Registrar Retencion',                 "label"=>"Retencion"));
		$grid->wbotonadd(array("id"=>"rimprime",  "img"=>"assets/default/images/print.png","alt" => 'Reimprimir Retencion',   "label"=>"Imprimir Ret"));
		$grid->wbotonadd(array("id"=>"sacalibro", "img"=>"images/delete.png","alt" => 'Saca del libro de ventas',      "label"=>"Sacar del Libro"));
		//$grid->wbotonadd(array("id"=>"rnfiscal",  "img"=>"assets/default/images/print.png","alt" => 'Busca Numeros fiscales', "label"=>"Buscar Nro F."));

		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = "radicional", $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$param['WestPanel']    = $WestPanel;
		$param['script']       = script('plugins/jquery.ui.autocomplete.autoSelectOne.js');
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('VIEFAC', 'JQ');
		$param['otros']        = $this->datasis->otros('VIEFAC', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$param['tamano']       = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}


	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0, $grid1 ){
		$bodyscript = '		<script type="text/javascript">';

		$bodyscript .= '
		function viefacadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function viefacedit(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret    = $("#newapi'.$grid0.'").getRowData(id);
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
		function viefacshow(){
			var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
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
		function viefacdel() {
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

		$bodyscript .= '
		$("#rimprime").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				'.$this->datasis->jwinopen(site_url('formatos/descargartxt/VIERIVC').'/\'+id').';
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';


		$bodyscript .= '
		$("#sacalibro").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				$.prompt("<h1>Sacar factura del Libro de Ventas?</h1>",
				{
					buttons: { Aceptar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v) {
							$.post("'.site_url($this->url.'sacalibro').'"+"/"+id, 
							function(data){
								$("#newapi'.$grid0.'").trigger("reloadGrid");
								alert("Resultado: "+data);	
							});
						}
					}
				});
			} else {
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		$tipocta = "<select id='mtipocta' name='mtipocta'><option value='C'>Corriente</option><option value='A'>Ahorro</option></select> ";

		$bodyscript .= '
		$("#retencion").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret  = $("#newapi'.$grid0.'").getRowData(id);
				var riva = Math.round(ret.impuesto*75)/100;
				var mcome1 = "<h1>Retencion de IVA a Factura </h1>"+
					"<table align=\'center\'>"+
					"<tr><td style=\'font-weight: bold;\'>Comprobante: </td><td><input id=\'mperiodo\' name=\'mperiodo\' size=\'9\' class=\'input\' value=\''.date('Ym').'\'>-<input id=\'mcomprobante\' name=\'mcomprobante\' size=\'9\' class=\'input\'></td></tr>"+
					"<tr><td style=\'font-weight: bold;\'>Fecha de emision: </td><td><input id=\'memision\'   name=\'memision\'   size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr>"+
					"<tr><td style=\'font-weight: bold;\'>Fecha de Recepcion: </td><td>'.date('d/m/Y').'</td></tr>"+
					"<tr><td style=\'font-weight: bold;\'>Iva facturado Bs: </td><td align=\'left\'><h2>"+ret.impuesto+"</h2></td></tr>"+
					"<tr><td style=\'font-weight: bold;\'>Retencion 75%: </td><td><input id=\'mriva\' name=\'mriva\' size=\'10\' class=\'inputnum\' value=\'"+riva+"\'></td></tr>"+
					"<tr><td style=\'font-weight: bold;\'>Banco:         </td><td><input id=\'mbancocli\'  name=\'mbancocli\'    size=\'30\' class=\'input\' /></td></tr>"+
					"<tr><td style=\'font-weight: bold;\'>Tipo de Cuenta </td><td>'.$tipocta.'</td></tr>"+
					"<tr><td style=\'font-weight: bold;\'>Nro. de Cuenta:</td><td><input id=\'mcuentacli\' name=\'mcuentacli\'   size=\'20\' class=\'input\' /></td></tr>"+
					"<tr><td style=\'font-weight: bold;\'>Telefono:      </td><td><input id=\'mtelefono\'  name=\'mtelefono\' size=\'20\' class=\'input\' /></td></tr>"+
					"<tr><td style=\'font-weight: bold;\'>Correo:        </td><td><input id=\'mcorreo\'    name=\'mcorreo\'   size=\'30\' class=\'input\' /></td></tr>"+
					"</table>";
				var mgene = {
				state0: {
					html: mcome1,
					buttons: { Cancelar: false, Aceptar: true },
					focus: 1,
					submit:function(e,v,m,f){
						if(v){
							e.preventDefault();
							$.ajax({
								url: \''.site_url($this->url.'retencion').'\',
								global: false,
								type: "POST",
								data: (
									{ 
										periodo:     f.mperiodo, 
										comprobante: f.mcomprobante, 
										emision:     f.memision, 
										recepcion:   \''.date('d/m/Y').'\', 
										idfac:       id, 
										riva:        f.mriva,
										bancocli : f.mbancocli,
										cuentacli: f.mcuentacli,
										telefono : f.mtelefono,
										correo   : f.mcorreo,
										tipocta  : f.mtipocta
									}
								),
								dataType: "text",
								async: false,
								success: function(sino) {
									var json = JSON.parse(sino);
									if (json.status == "A") {
									'.$this->datasis->jwinopen(site_url('formatos/descargartxt/VIERIVC').'/\'+id').';
										$.prompt.goToState("state1");
									} else {
										alert(json.mensaje);
										$.prompt.close();
									}
								},
								error: function(h,t,e) { alert("Error.. ",e) }
							});
							return false;
						}
					}
				},
				state1: {
					html:"<h1>Rtencion creada!</h1>",
					buttons: { Salir: 0 },
					focus: 1,
					submit:function(e,v,m,f){
						e.preventDefault();
						$.prompt.close();
					}}
				};
				$.prompt(mgene);
				$("#memision").datepicker({dateFormat:"dd/mm/yy"});
				$("#mrecepcion").datepicker({dateFormat:"dd/mm/yy"});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		});';

		//Wraper de javascript
		$bodyscript .= '
		$(function() {
			$("#dialog:ui-dialog").dialog( "destroy" );
			var mId = 0;
			var montotal = 0;
			var ffecha = $("#ffecha");
			var grid = $("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 500, width: 700, modal: true,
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/VIEFAC').'/\'+json.pk.id+\'/id\'').';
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
					$("#newapi'.$grid0.'").trigger("reloadGrid");
					$( this ).dialog( "close" );
				},
			},
			close: function() {
				$("#newapi'.$grid0.'").trigger("reloadGrid");
				$("#fborra").html("");
			}
		});';

		$bodyscript .= '});'."\n";

		$bodyscript .= "\n</script>\n";
		$bodyscript .= "";
		return $bodyscript;
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function retencion(){
		$id   = $this->input->post('idfac');
		$dbid = $this->db->escape($id);

		$periodo     = $this->input->post('periodo');
		$comprobante = $this->input->post('comprobante');
		$emision     = $this->input->post('emision');
		$recepcion   = $this->input->post('recepcion');
		$riva        = $this->input->post('riva');

		$bancocli    = $this->input->post('bancocli');
		$cuentacli   = $this->input->post('cuentacli');
		$telefono    = $this->input->post('telefono');
		$correo      = $this->input->post('correo');
		$tipocta     = $this->input->post('tipocta');

		$mSQL = "SELECT * FROM viefac WHERE id=".$dbid;
		$reg  = $this->datasis->damereg($mSQL);
		$rs = array('status' => 'B', 'mensaje' => 'Error desconocido');


		// Revisa si el monto esta en el rango
		if ( $riva <> $reg['impuesto'] ){
			if ( $riva < $reg['impuesto']*0.74 && $riva > $reg['impuesto']*0.76 ){
				$rs = array('status' => 'B', 'mensaje' => 'El monto de la retencion esta fuera de rango');
				echo json_encode($rs);
				return;
			}
		}

		$repetido = $this->datasis->dameval('SELECT COUNT(*) FROM vierivc WHERE factura='.$dbid);

		if ( $repetido == 0 ){
		
			// Revisa si el cliente es juridico
			$regclub = $this->datasis->damereg('SELECT * FROM club WHERE cod_tar="'.$reg['cliente'].'"');

			if  ( substr($regclub['cedula'],0,1) <> 'E' ){

				// Se trae el nombre de clubchk si esta
				$nombre = $this->datasis->dameval('SELECT nombre FROM clubchk WHERE cedula='.$this->db->escape($regclub['cedula']));
				if ( empty($nombre) ) $nombre = $regclub['nombres'].' '.$regclub['apellidos'];
				
				$data['periodo']   = $periodo;
				$data['nrocomp']   = $comprobante;
				$data['fecha']     = human_to_dbdate($recepcion);
				$data['emision']   = human_to_dbdate($emision);
				$data['factura']   = $id;
				$data['cliente']   = $regclub['cod_tar'];
				$data['nombre']    = $nombre;
				$data['rif']       = $regclub['cedula'];

				// MIENTRAS
				$data['exento']    = 0;
				$data['tasa']      = 12;
				$data['general']   = $reg['gtotal'];
				$data['geneimpu']  = $reg['impuesto'];
				$data['tasaadic']  = 0;
				$data['adicional'] = 0;
				$data['adicimpu']  = 0;
				$data['tasaredu']  = 0;
				$data['reducida']  = 0;
				$data['reduimpu']  = 0;
				$data['stotal']    = $reg['gtotal']-$reg['impuesto'];
				$data['impuesto']  = $reg['impuesto'];
				$data['gtotal']    = $reg['gtotal'];
				$data['reiva']     = $riva;

				$data['estampa']   = date('Ymd');
				$data['hora']      = date('H:i');
				$data['usuario']   = $this->secu->usuario();
				
				$data['cajero']    = $reg['caja'];
				$data['fechafac']  = $reg['fecha'];
				$data['numero']    = $reg['numero'];

				$data['bancocli']  = $bancocli;
				$data['cuentacli'] = $cuentacli;
				$data['telefono']  = $telefono;
				$data['correo']    = $correo;
				$data['tipocta']   = $tipocta;

				$data['anulado']   = 'N';
			
				$this->db->insert('vierivc',$data);
				$idret = $this->db->insert_id();

				$rs = array('status' => 'A','mensaje' => 'Exito', 'pk_id'=> $idret );
				
			} else {
				$rs = array('status' => 'B', 'mensaje' => 'El cliente no es Juridico');
			}
		} else {
			$rs = array('status' => 'B', 'mensaje' => 'Retencin ya incluida');
		}
		echo json_encode($rs);
	}


	//******************************************************************
	// Saca el libro del libro fiscal
	function sacalibro( $id=0 ){
		$id   = intval($id);
		if ($id == 0) return;
		$dbid = $this->db->escape($id);
		$mSQL = "SELECT * FROM viefac WHERE id=".$dbid;
		$reg  = $this->datasis->damereg($mSQL);

		// Revisa si el monto esta en el rango
		if ( $reg['nfiscal'] == 'NOFISCAL' ){
			$this->db->where('id',$id);
			$this->db->update('viefac',array('nfiscal'=>''));
			echo 'Factura incluida en el Libro de Ventas';
		} else {
			$this->db->where('id',$id);
			$this->db->update('viefac',array('nfiscal'=>'NOFISCAL'));
			echo 'Factura sacada del libro de Ventas';
		}

		// Ahora busca el registro anterior para sacar el nfiscal
		$nid = $this->datasis->dameval('SELECT id FROM viefac WHERE caja="'.$reg['caja'].'" AND numero='.($reg['numero']-1).' AND fecha<="'.$reg['fecha'].'" ORDER BY fecha DESC LIMIT 1');
		if ($nid > 0 ) $this->arreglafiscal($nid);

	}

	//******************************************************************
	// Definicion del Grid y la Forma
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


		$grid->addField('tipo');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 30,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('nfiscal');
		$grid->label('Nfiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));
/*
		$grid->addField('cajero');
		$grid->label('Cajero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
*/

		$grid->addField('caja');
		$grid->label('Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 30,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('cliente');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

/*
		$grid->addField('cedula');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));
*/
		$grid->addField('nombres');
		$grid->label('Nombres');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:25, maxlength: 25 }',
		));

/*
		$grid->addField('apellidos');
		$grid->label('Apellidos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:25, maxlength: 25 }',
		));
*/

		$grid->addField('impuesto');
		$grid->label('Impuesto');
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


		$grid->addField('gtotal');
		$grid->label('Gtotal');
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


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));


		$grid->addField('cuadre');
		$grid->label('Cuadre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('autoriza');
		$grid->label('Autoriza');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('serial');
		$grid->label('Serial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('afecta');
		$grid->label('Afecta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('dserial');
		$grid->label('Dserial');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('devfec');
		$grid->label('Devfec');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}

				$.ajax({
					url: "'.base_url().$this->url.'tabla/"+id,
					success: function(msg){
						$("#ladicional").html(msg);
					}
				});

			}'
		);
		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    false );   //$this->datasis->sidapuede('VIEFAC','INCLUIR%' ));
		$grid->setEdit(   false );   //$this->datasis->sidapuede('VIEFAC','MODIFICA%'));
		$grid->setDelete( false );   //$this->datasis->sidapuede('VIEFAC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('VIEFAC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: viefacadd, editfunc: viefacedit, delfunc: viefacdel, viewfunc: viefacshow");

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
	function tabla(){
		$id  = $this->uri->segment($this->uri->total_segments());
		$dbid= $this->db->escape($id);
		$row = $this->datasis->damerow("SELECT numero, caja, fecha, cliente FROM viefac WHERE id=${dbid}");
		if(empty($row)) return false;
		
		$numero  = $row['numero'];
		$cliente = $row['cliente'];
		$caja    = $row['caja'];
		$fecha   = $row['fecha'];

		$salida = '';
		$salida .= '<br><table width=\'100%\' border=\'1\'>';
		$pago  = 0;
		$encab = false;
		//Revisa formas de pago sfpa
		$mSQL = "SELECT tipo, num_ref, monto FROM viepag WHERE numero='${numero}' AND caja='${caja}' AND fecha='${fecha}' ";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$encab = true;
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td colspan=\'3\'>Forma de Pago</td></tr>';
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td>Tipo</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';
			foreach ($query->result_array() as $row){
				$salida .= '<tr>';
				$salida .= '<td>'.$row['tipo'].'</td>';
				$salida .= '<td>'.$row['num_ref'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
				$pago += $row['monto'];
			}
		}
		$salida .= '</table>';
		
		// Busca el cliente
		$mSQL    = "SELECT cedula, nombres, apellidos FROM club WHERE cod_tar='${cliente}' ";
		$club    = $this->datasis->damereg($mSQL);

		$salida .= '<br><table width=\'100%\' border=\'1\'>';

		$salida .= '<tr><td>Cliente</td></tr>';
		
		$salida .= '<tr><td>CI/RIF:'.$club['cedula'].'</td></tr>';
		$salida .= '<tr><td>'.$club['nombres'].'</td></tr>';
		$salida .= '<tr><td>'.$club['apellidos'].'</td></tr>';

		$salida .= '</table>';

		$riva = $this->datasis->dameval("SELECT COUNT(*) FROM vierivc WHERE numero='${numero}' AND cajero='${caja}' AND fechafac='${fecha}'");

		if ( $riva == 1 ){
			$reg     = $this->datasis->damereg("SELECT * FROM vierivc WHERE numero='${numero}' AND cajero='${caja}' AND fechafac='${fecha}'");
			$salida .= '<br><table width=\'100%\' border=\'1\'>';
			$salida .= "<tr><td>RETENCION DE IVA: <b></td><td>".$reg['periodo'].'-'.$reg['nrocomp']."</b></td></tr>"; 
			$salida .= "<tr><td>RECEPCION: <b></td><td>".dbdate_to_human($reg['fecha'])."</b></td></tr>"; 
			$salida .= "<tr><td>EMISION: <b></td><td>".dbdate_to_human($reg['emision'])."</b></td></tr>"; 
			$salida .= "<tr><td>MONTO: <b></td><td>".nformat($reg['reiva'])."</b></td></tr>"; 

			$salida .= '</table>';
		}

		echo $salida;
	}

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('viefac');
/*
		$response   = $grid->getData('viefac', array(array('table'=>'club', 'join'=>'club.cod_tar = viefac.cliente', 'fields'=> array('cedula'),'type'   => 'left')), array(), false, $mWHERE, 'viefac.id','desc' );
*/

		$response   = $grid->getData('viefac', array(array()),array(), false, $mWHERE, 'viefac.id','desc' );


		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	//
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$mcodp  = "";
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo "No se pueden agregar facturas";
		} elseif($oper == 'edit') {
			$clientea = $this->datasis->dameval("SELECT cliente FROM viefac WHERE id=$id");
			$cliente  = $data['cliente'];
			if ( $clientea == $cliente ){
				unset($data['cliente']);
			} else {
				//Busca el cliente 
				$esta = $this->datasis->dameval("SELECT count(*) FROM club WHERE cod_tar=".$this->db->escape($cliente));
				if ( $esta != 1 ){
					unset($data['cliente']);
				}
			}
			$this->db->where("id", $id);
			$this->db->update('viefac', $data);
			$cual = $this->datasis->dameval('SELECT CONCAT(caja," ",numero," ",fecha) todo FROM viefac WHERE id='.$id);
			logusu('VIEFAC',"Factura PDV ".$cual." MODIFICADO");
			$this->arreglafiscal($id);
			echo "Factura Modificada";

		} elseif($oper == 'del') {
			echo " El registro no puede ser eliminado ";
		};
	}

	// Genera el consecutivo
	function arreglafiscal($id = 0){
		$id = intval($id);
		if ( $id <= 0) return false;
		$reg = $this->datasis->damereg('SELECT caja, fecha, numero, nfiscal, serial, MONTH(fecha) mes FROM viefac WHERE id='.$id);
		$mes     = $reg['mes'];
		$caja    = $reg['caja'];
		$fecha   = $reg['fecha'];
		$serial  = $reg['serial'];
		$nfiscal = $reg['nfiscal'];
		$numero  = $reg['numero'];
		//Intent traerse el ultimo serial
		if ( $serial == '') $serial = $this->datasis->dameval('SELECT serial FROM viefac WHERE serial<>"" AND serial IS NOT NULL ORDER BY fecha DESC LIMIT 1');

		if ($reg['nfiscal'] > 0 ){
			$mSQL = 'SELECT id FROM viefac WHERE caja="'.$caja.'" AND fecha >="'.$fecha.'" AND numero>"'.$numero.'" AND nfiscal<>"NOFISCAL" ';
			if ( substr($reg['numero'],2) == 'NC' ){
				$mSQL .= ' AND MID(numero,1,2)="NC"';
			} else {
				$mSQL .= ' AND MID(numero,1,2)!="NC"';
			}
			$mSQL .= ' AND MONTH(fecha)='.$mes.' ORDER BY numero';
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach ($query->result() as $row){
					$nfiscal = $nfiscal+1;
					$data = array();
					$data['nfiscal'] = str_pad($nfiscal, 8, '0', STR_PAD_LEFT);
					if ( $serial != '' ) $data['serial'] = $serial;
					$this->db->where("id", $row->id);
					$this->db->update('viefac', $data);
				}
			}
		} else {
			echo 'Numero Fiscal Vacio';
		}
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
		$editar = "false";

		$grid  = new $this->jqdatagrid;


		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('descrip2');
		$grid->label('Descripcion');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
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


		$grid->addField('impuesto');
		$grid->label('Impuesto');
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

/*
		$grid->addField('costo');
		$grid->label('Costo');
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

		$grid->addField('almacen');
		$grid->label('Almacen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));


		$grid->addField('cajero');
		$grid->label('Cajero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('caja');
		$grid->label('Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));


		$grid->addField('referen');
		$grid->label('Referen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));


		$grid->addField('depto');
		$grid->label('Depto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:4, maxlength: 4 }',
		));

		$grid->setShrinkToFit('false');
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

	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdatait( $id = 0 ){
		if ($id === 0 ){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM viefac");
		}
		if(empty($id)) return "";
		$reg  = $this->datasis->damereg("SELECT numero, caja, fecha FROM viefac WHERE id=$id");
		$grid = $this->jqdatagrid;
		$mSQL = "SELECT a.*, b.descrip2 FROM vieite a JOIN sinv b ON a.codigo=b.codigo WHERE a.numero='".$reg['numero']."' AND a.caja='".$reg['caja']."' AND a.fecha='".$reg['fecha']."' ORDER BY a.codigo ";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs; //.' '.$mSQL;
	}


	//******************************************************************
	// Guarda la Informacion
	//
	function setDatait(){

	}

	//***********************************
	// DataEdit  
	//
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('viefac');

		$do->rel_one_to_many('viepag','viepag','numero');
		$edit = new DataDetails($this->tits, $do );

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

		$edit->tipo = new inputField('Tipo','tipo');
		$edit->tipo->rule='';
		$edit->tipo->size =3;
		$edit->tipo->maxlength =1;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='chfecha';
		$edit->fecha->calendar=false;
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->cajero = new inputField('Cajero','cajero');
		$edit->cajero->rule='';
		$edit->cajero->size =7;
		$edit->cajero->maxlength =5;

		$edit->caja = new inputField('Caja','caja');
		$edit->caja->rule='';
		$edit->caja->size =7;
		$edit->caja->maxlength =5;

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='';
		$edit->cliente->size =14;
		$edit->cliente->maxlength =12;

		$edit->nombres = new inputField('Nombres','nombres');
		$edit->nombres->rule='';
		$edit->nombres->size =27;
		$edit->nombres->maxlength =25;

		$edit->apellidos = new inputField('Apellidos','apellidos');
		$edit->apellidos->rule='';
		$edit->apellidos->size =27;
		$edit->apellidos->maxlength =25;

		$edit->impuesto = new inputField('Impuesto','impuesto');
		$edit->impuesto->rule='numeric';
		$edit->impuesto->css_class='inputnum';
		$edit->impuesto->size =20;
		$edit->impuesto->maxlength =18;

		$edit->gtotal = new inputField('Gtotal','gtotal');
		$edit->gtotal->rule='numeric';
		$edit->gtotal->css_class='inputnum';
		$edit->gtotal->size =20;
		$edit->gtotal->maxlength =18;

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->cuadre = new inputField('Cuadre','cuadre');
		$edit->cuadre->rule='';
		$edit->cuadre->size =10;
		$edit->cuadre->maxlength =8;

		$edit->autoriza = new inputField('Autoriza','autoriza');
		$edit->autoriza->rule='';
		$edit->autoriza->size =32;
		$edit->autoriza->maxlength =30;

		$edit->nfiscal = new inputField('Nfiscal','nfiscal');
		$edit->nfiscal->rule='';
		$edit->nfiscal->size =14;
		$edit->nfiscal->maxlength =12;

		$edit->serial = new inputField('Serial','serial');
		$edit->serial->rule='';
		$edit->serial->size =14;
		$edit->serial->maxlength =12;

		$edit->afecta = new inputField('Afecta','afecta');
		$edit->afecta->rule='';
		$edit->afecta->size =14;
		$edit->afecta->maxlength =12;

		$edit->dserial = new inputField('Dserial','dserial');
		$edit->dserial->rule='';
		$edit->dserial->size =14;
		$edit->dserial->maxlength =12;

		$edit->devfec = new dateonlyField('Devfec','devfec');
		$edit->devfec->rule='chfecha';
		$edit->devfec->calendar=false;
		$edit->devfec->size =10;
		$edit->devfec->maxlength =8;


		//******************************************************************
		// Detalle 
		$edit->tipo_doc = new inputField('Tipo_doc','tipo_doc_<#i#>');
		$edit->tipo_doc->rule='';
		$edit->tipo_doc->size =4;
		$edit->tipo_doc->maxlength =2;
		$edit->tipo_doc->rel_id ='viepag';

		$edit->numero = new inputField('Numero','numero_<#i#>');
		$edit->numero->rule='';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;
		$edit->numero->rel_id ='viepag';

		$edit->tipo = new inputField('Tipo','tipo_<#i#>');
		$edit->tipo->rule='';
		$edit->tipo->size =4;
		$edit->tipo->maxlength =2;
		$edit->tipo->rel_id ='viepag';

		$edit->monto = new inputField('Monto','monto_<#i#>');
		$edit->monto->rule='';
		$edit->monto->size =10;
		$edit->monto->maxlength =8;
		$edit->monto->rel_id ='viepag';

		$edit->num_ref = new inputField('Num_ref','num_ref_<#i#>');
		$edit->num_ref->rule='';
		$edit->num_ref->size =14;
		$edit->num_ref->maxlength =12;
		$edit->num_ref->rel_id ='viepag';

		$edit->clave = new inputField('Clave','clave_<#i#>');
		$edit->clave->rule='';
		$edit->clave->size =14;
		$edit->clave->maxlength =12;
		$edit->clave->rel_id ='viepag';

		$edit->fecha = new dateonlyField('Fecha','fecha_<#i#>');
		$edit->fecha->rule='chfecha';
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->rel_id ='viepag';

		$edit->banco = new inputField('Banco','banco_<#i#>');
		$edit->banco->rule='';
		$edit->banco->size =5;
		$edit->banco->maxlength =3;
		$edit->banco->rel_id ='viepag';

		$edit->f_factura = new dateonlyField('F_factura','f_factura_<#i#>');
		$edit->f_factura->rule='chfecha';
		$edit->f_factura->size =10;
		$edit->f_factura->maxlength =8;
		$edit->f_factura->rel_id ='viepag';

		$edit->cajero = new inputField('Cajero','cajero_<#i#>');
		$edit->cajero->rule='';
		$edit->cajero->size =7;
		$edit->cajero->maxlength =5;
		$edit->cajero->rel_id ='viepag';

		$edit->caja = new inputField('Caja','caja_<#i#>');
		$edit->caja->rule='';
		$edit->caja->size =7;
		$edit->caja->maxlength =5;
		$edit->caja->rel_id ='viepag';

		//******************************************************************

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
			$conten['form']  =& $edit;
			$this->load->view('view_viefac', $conten);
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
		if (!$this->db->table_exists('viefac')) {
			$mSQL="CREATE TABLE `viefac` (
			  `numero` char(8) DEFAULT NULL,
			  `tipo` char(1) DEFAULT NULL,
			  `fecha` date NOT NULL DEFAULT '0000-00-00',
			  `cajero` char(5) NOT NULL DEFAULT '',
			  `caja` char(5) NOT NULL DEFAULT '',
			  `cliente` char(12) DEFAULT NULL,
			  `nombres` char(25) DEFAULT NULL,
			  `apellidos` char(25) DEFAULT NULL,
			  `impuesto` decimal(18,2) DEFAULT NULL,
			  `gtotal` decimal(18,2) DEFAULT NULL,
			  `hora` char(8) DEFAULT NULL,
			  `cuadre` char(8) DEFAULT NULL,
			  `autoriza` varchar(30) DEFAULT NULL,
			  `nfiscal` varchar(12) DEFAULT NULL,
			  `serial` varchar(12) DEFAULT NULL,
			  `afecta` varchar(12) DEFAULT NULL,
			  `dserial` varchar(12) DEFAULT NULL,
			  `devfec` date DEFAULT NULL,
			  KEY `cajero` (`cajero`),
			  KEY `fecha` (`fecha`),
			  KEY `numero` (`numero`)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('viefac');
		//if(!in_array('<#campo#>',$campos)){ }

		if (!$this->db->table_exists('viepag')) {
			$mSQL="CREATE TABLE `viepag` (
			  `tipo_doc` char(2) DEFAULT NULL,
			  `numero` char(8) DEFAULT NULL,
			  `tipo` char(2) DEFAULT NULL,
			  `monto` double DEFAULT NULL,
			  `num_ref` char(12) DEFAULT NULL,
			  `clave` char(12) DEFAULT NULL,
			  `fecha` date DEFAULT NULL,
			  `banco` char(3) DEFAULT NULL,
			  `f_factura` date DEFAULT NULL,
			  `cajero` char(5) DEFAULT NULL,
			  `caja` char(5) NOT NULL DEFAULT '',
			  KEY `tipo` (`tipo`,`f_factura`),
			  KEY `cajero` (`cajero`),
			  KEY `numero` (`numero`),
			  KEY `caja` (`caja`),
			  KEY `fecha` (`fecha`,`caja`,`cajero`)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1";
			$this->db->query($mSQL);
		}
		//$campos=$this->db->list_fields('viepag');
		//if(!in_array('<#campo#>',$campos)){ }

		$campos = $this->db->list_fields('vierivc');
		if (!in_array('numero',   $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN numero  VARCHAR(8) NULL  ");
		if (!in_array('fechafac', $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN fechafac DATE NULL ");

	}
}

?>
