<?php
/**
* ProteoERP
*
* @autor    Andres Hocevar
* @license  GNU GPL v3
*/
class Vierivc extends Controller {
	var $mModulo = 'VIERIVC';
	var $titp    = 'RETENCIONES DE CLIENTES PDV';
	var $tits    = 'RETENCIONES DE CLIENTES PDV';
	var $url     = 'supermercado/vierivc/';

	function Vierivc(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'VIERIVC', $ventana=0, $this->titp  );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'162','titulo'=>'Retenciones Clientes PDV','mensaje'=>'Retenciones Clientes PDV','panel'=>'SUPERMERCADO','ejecutar'=>'supermercado/vierivc','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>900,'alto'=>600));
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
		$grid->wbotonadd(array("id"=>"transferir", "img"=>"images/engrana.png",  "alt" => "Realizar Transferencia",      "label"=>"Transferencia"));
		$grid->wbotonadd(array("id"=>"pretrans",   "img"=>"images/engrana.png",  "alt" => "Datos para la Transferencia", "label"=>"Datos Transfer."));
		$grid->wbotonadd(array("id"=>"hpendiente", "img"=>"images/engrana.png", "alt" => "Ver retenciones pendientes", "label"=>"Ver Pendientes"));

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']   = $WestPanel;
		//$param['EastPanel'] = $EastPanel;
		$param['SouthPanel']  = $SouthPanel;
		$param['funciones']   = $funciones;
		$param['listados']    = $this->datasis->listados('VIERIVC', 'JQ');
		$param['otros']       = $this->datasis->otros('VIERIVC', 'JQ');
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
		var solopen = 0;
		';

		$bodyscript .= $this->jqdatagrid->bsshow('vierivc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'vierivc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'vierivc', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsedit('vierivc', $ngrid, $this->url );

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '});';

		$mSQL = "
		SELECT codbanc, CONCAT(codbanc,' ',banco,' ',numcuent) nombre 
		FROM banc WHERE activo='S' AND tbanco <> 'CAJ' ";
		$banco = $this->datasis->llenaopciones($mSQL, true, 'mbanco');
		$banco = str_replace('"',"'",$banco);

		$tipocta = "<select id='mtipocta' name='mtipocta'><option value='C'>Corriente</option><option value='A'>Ahorro</option></select> ";

		$bodyscript .= '
		$("#transferir").click(function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("'.$ngrid.'").getRowData(id);
				var tran = ret.codbanc;
				if ( !tran || 0 === tran.length ){
					$.prompt("<h1>Reembolso IVA Fac. Nro. "+ret.numero+" </h1><table><caption style=\'font-size:14pt;\'>Monto Bs: "+nformat(ret.reiva,2)+"</caption><tr><td>Nombre: </td><td><b>"+ret.nombre+"</b></td></tr><tr><td>RIF: </td><td><b style=\'font-size:12pt;\'>"+ret.rif+"</b></td></tr><tr><td>Cuenta: </td><td>'.$banco.'</td></tr><tr><td>Numero: </td><td><input type=\'text\' id=\'mnumero\' name=\'mnumero\' /></td></tr><tr><td>Fecha: </td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.date('d/m/Y').'\' size=\'10\' /></td></tr><tr><td>Banco Cliente: </td><td><input type=\'text\' id=\'mbancocli\' name=\'mbancocli\' value=\'"+ret.bancocli+"\' /></td></tr><tr><td>Cuenta Cliente: </td><td><input type=\'text\' id=\'mcuentacli\' name=\'mcuentacli\' value=\'"+ret.cuentacli+"\' /></td></tr><tr><td>Correo: </td><td><input type=\'text\' id=\'mcorreo\' name=\'mcorreo\' value=\'"+ret.correo+"\' /></td></tr></table>", {
					position: { width: 550 },
					buttons: { Guardar: 1, Cancelar: 0 },
					submit: function(e,v,m,f){
						if(v == 1){
							$.post("'.site_url($this->url).'/transferencia", 
								{"id":id, "fecha":f.mfecha, "numero":f.mnumero, "codbanc":f.mbanco, "bancocli": f.mbancocli, "cuentacli": f.mcuentacli, "correo": f.mcorreo }).done(
								function(data){
									if(data=="0")
										alert("Hubo un problema actualizando la data");
									$("'.$ngrid.'").trigger("reloadGrid",[{current:true}]);
							});
						}
					}})
					$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
				}else{ 
					$.prompt("<h1>Retencion ya aplicada, intente con otro</h1>");
				}
			}else{ 
				$.prompt("<h1>Por favor Seleccione una retencion</h1>");
			}
		});
		';

		$bodyscript .= '
		$("#pretrans").click(function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret  = $("'.$ngrid.'").getRowData(id);
				var tran = ret.codbanc;
				//if ( !tran || 0 === tran.length ){
					$.prompt("<h1>Datos del Cliente para transferir</h1><table><caption style=\'font-size:14pt;\'>Monto Bs: "+nformat(ret.reiva,2)+"</caption><tr><td>Banco del Cliente: </td><td><input type=\'text\' id=\'mbancocli\' name=\'mbancocli\' value=\'"+ret.bancocli+"\' /></td></tr></td></tr><tr><td>Tipo de Cuenta: </td><td>'.$tipocta.'</td></tr><tr><td>Nro. de Cuenta: </td><td><input type=\'text\' id=\'mcuentacli\' name=\'mcuentacli\' value=\'"+ret.cuentacli+"\' size=\'20\' /></td></tr><tr><td>Correo: </td><td><input type=\'text\' id=\'mcorreo\' name=\'mcorreo\' value=\'"+ret.correo+"\' /></td></tr><tr><td>Telefono: </td><td><input type=\'text\' id=\'mtelefono\' name=\'mtelefono\' value=\'"+ret.telefono+"\' /></td></tr></table>", {
					position: { width: 400 },
					buttons:  { Guardar: 1, Cancelar: 0 },
					submit: function(e,v,m,f){
						if(v == 1){
							$.post("'.site_url($this->url).'/pretrans", 
								{"id":id,"bancocli":f.mbancocli, "tipocta":f.mtipocta,"cuentacli":f.mcuentacli,"telefono":f.mtelefono,"correo":f.mcorreo }).done(
								function(data){
									if(data=="0") alert("Hubo un problema actualizando la data");
								});
						}
					}})
				//}else{ 
					//$.prompt("<h1>Retencion ya aplicada, intente con otro</h1>");
				//}
			}else{ 
				$.prompt("<h1>Por favor Seleccione una retencion</h1>");
			}
		});
		';


		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Transacci&oacute;n invalida</h1>");
			}
		};';

		$bodyscript .= '
		$("#hpendiente").click( function(){
			if (solopen==0){ solopen=1; } else { solopen=0;};
			$("'.$ngrid.'").jqGrid(\'setGridParam\', {postData: { "solopen": solopen }})
			$("'.$ngrid.'").trigger("reloadGrid");
		});';

		$bodyscript .= '</script>';

		return $bodyscript;
	}

	//******************************************************************
	// Tansferencia para reembolso de retencion
	function transferencia(){
		$id        = intval($this->input->post('id'));
		$fecha     = $this->input->post('fecha');
		$numero    = $this->input->post('numero');
		$codbanc   = $this->input->post('codbanc');
		$bancocli  = $this->input->post('bancocli');
		$cuentacli = $this->input->post('cuentacli');
		$correo    = $this->input->post('correo');
		$dbcodbanc = $this->db->escape($codbanc);

		// Valida
		if ( $id <= 0 ){ 
			echo 'Error on el registro';
			return false;
		}

		if ( trim($numero) == '' ){ 
			echo 'El numero no puede quedar vacio';
			return false;
		}
		$fecha = human_to_dbdate($fecha);

		$cuanto = $this->datasis->dameval('SELECT COUNT(*) FROM banc WHERE codbanc='.$dbcodbanc);
		if ( $cuanto <> 1 ){ 
			echo 'Error en la seleccion del banco '.$codbanc.' '.$mSQL;
		}

		if ( empty($fecha) || $fecha=='00-00-000' ){
			echo 'Error con la fecha';
		}

		$vierivc  = $this->datasis->damereg('SELECT * FROM vierivc WHERE id='.$id);
		$banc     = $this->datasis->damereg('SELECT * FROM banc    WHERE codbanc='.$dbcodbanc);
		$transac  = $this->datasis->prox_sql('ntransa',$this->datasis->long);
		
		// Genera movimiento en bancos
		$data = array();
		$data['codbanc']  = $codbanc;
		$data['numcuent'] = trim($banc['numcuent']);
		$data['banco']    = trim($banc['banco']);
		$data['saldo']    = $banc['saldo']-$vierivc['reiva'];
		$data['fecha']    = $fecha;
		$data['tipo_op']  = 'NC';
		$data['numero']   = $numero;
		$data['concepto'] = 'REINTEGRO DE RETENCION DE IVA PDV '.$vierivc['nrocomp'];
		$data['concep2']  = 'FACTURA: '.$vierivc['factura'].' PERIODO: '.$vierivc['periodo'].' CAJERO: '.$vierivc['cajero'];
		$data['monto']    = $vierivc['reiva'];
		$data['clipro']   = 'C';
		$data['codcp']    = 'REINT';
		$data['nombre']   = $vierivc['nombre'];
		$data['benefi']   = '';
		$data['usuario']  = $this->secu->usuario();
		$data['estampa']  = date('Ymd');
		$data['hora']     = date('H:i:s');
		$data['transac']  = $transac;
		$this->db->insert('bmov',$data);
		$this->datasis->actusal(  $codbanc, $fecha, (-1)*$vierivc['reiva']);
		$this->datasis->cargaidb( $codbanc, $fecha, $vierivc['reiva'], $numero, $transac, $vierivc['nombre']);

		// Comision Bancaria
		$data = array();
		$data['codbanc']  = $codbanc;
		$data['numcuent'] = trim($banc['numcuent']);
		$data['banco']    = trim($banc['banco']);
		$data['saldo']    = $banc['saldo']-$vierivc['reiva'];
		$data['fecha']    = $fecha;
		$data['tipo_op']  = 'NC';
		$data['numero']   = 'CO'.$numero;
		$data['concepto'] = 'COMISION POR REINTEGRO DE RET. IVA PDV '.$vierivc['nrocomp'];
		$data['concep2']  = 'FACTURA: '.$vierivc['factura'].' PERIODO: '.$vierivc['periodo'].' CAJERO: '.$vierivc['cajero'];
		$data['monto']    = $vierivc['reiva']*0.001;
		$data['clipro']   = 'C';
		$data['codcp']    = 'REINT';
		$data['nombre']   = $vierivc['nombre'];
		$data['benefi']   = '';
		$data['usuario']  = $this->secu->usuario();
		$data['estampa']  = date('Ymd');
		$data['hora']     = date('H:i:s');
		$data['transac']  = $transac;
		$this->db->insert('bmov',$data);
		$this->datasis->actusal(  $codbanc, $fecha, (-1)*$vierivc['reiva']);
		$this->datasis->cargaidb( $codbanc, $fecha, 27, 'CO'.$numero, $transac, $vierivc['nombre']);

		$data = array();
		$data['codbanc']   = $codbanc;
		$data['fbanco']    = $fecha;
		$data['numtran']   = $numero;
		$data['transac']   = $transac;
		$data['bancocli']  = $bancocli;
		$data['cuentacli'] = $cuentacli;
		$data['correo']    = $correo;

		$this->db->where('id', $id);
		$this->db->update('vierivc', $data);
		echo 'Transferecia guardada';
	}


	//******************************************************************
	// Tansferencia para reembolso de retencion
	function pretrans(){
		$id        = intval($this->input->post('id'));
		$bancocli  = $this->input->post('bancocli');
		$cuentacli = $this->input->post('cuentacli');
		$correo    = $this->input->post('correo');
		$tipocta   = $this->input->post('tipocta');
		$telefono  = $this->input->post('telefono');

		// Valida
		if ( $id <= 0 ){ 
			echo 'Error on el registro';
			return false;
		}

		$vierivc = $this->datasis->damereg('SELECT * FROM vierivc WHERE id='.$id);

		$data = array();
		
		$data['bancocli']  = $bancocli;
		$data['cuentacli'] = $cuentacli;
		$data['correo']    = $correo;
		$data['tipocta']   = $tipocta;
		$data['telefono']  = $telefono;
		
		$this->db->where('id', $id);
		$this->db->update('vierivc', $data);
		
	}

	//******************************************************************
	// Definicion del Grid o Tabla 
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = "false";

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Numero');
		$grid->params(array(
			'align'         => "'center'",
			'frozen'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('periodo');
		$grid->label('Periodo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 45,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:6, maxlength: 6 }',
		));

		$grid->addField('nrocomp');
		$grid->label('Nrocomp');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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

		$grid->addField('emision');
		$grid->label('Emision');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('factura');
		$grid->label('Factura');
		$grid->params(array(
			'hidden'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 0 }'
		));

		$grid->addField('cajero');
		$grid->label('Caja');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('cliente');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));

		$grid->addField('rif');
		$grid->label('Rif');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:14, maxlength: 14 }',
		));

		$grid->addField('transac');
		$grid->label('Transacci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
			'formatter'     => 'ltransac'
		));

		$grid->addField('fbanco');
		$grid->label('F/Trans.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',  //$editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha de Transaccion" }'
		));

		$grid->addField('bancocli');
		$grid->label('Banco Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('tipocta');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('cuentacli');
		$grid->label('Cta.Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('correo');
		$grid->label('Correo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('telefono');
		$grid->label('Telefono');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('codbanc');
		$grid->label('Cuenta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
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

		$grid->addField('reiva');
		$grid->label('Reiva');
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

		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$.ajax({
						url: "'.base_url().$this->url.'tabla/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
				}

			}'
		);

		$grid->setAfterInsertRow('
			function( rid, aData, rowe){
				if ( aData.transac == "" && aData.cuentacli > 0 ){
					$(this).jqGrid( "setCell", rid, "id","", {color:"#FFFFFF", background:"#008000" });
					if ( aData.codbanc == "" ){
						$(this).jqGrid( "setCell", rid, "periodo","", {color:"#FFFFFF", background:"#D6A956" });
					}
				} else {
					if ( aData.transac == "" ){
						$(this).jqGrid( "setCell", rid, "id","",      { background:"#FFFF00" });
						$(this).jqGrid( "setCell", rid, "periodo","", { background:"#FFFF00" });
					}
				}
			}
		');


		//$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    false ); //$this->datasis->sidapuede('VIERIVC','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('VIERIVC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('VIERIVC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('VIERIVC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: vierivcadd, editfunc: vierivcedit, delfunc: vierivcdel, viewfunc: vierivcshow");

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
		$rivc = $this->datasis->damerow("SELECT * FROM vierivc WHERE id=${dbid}");
		if(empty($rivc)) return false;
		
		$numero  = $rivc['numero'];
		$caja    = $rivc['cajero'];
		$fecha   = $rivc['fechafac'];
		$transac = $rivc['transac'];
		$salida  = '';

		$salida .= '<br><table width=\'100%\' border=\'1\'>';
		$pago  = 0;
		$encab = false;
		//Revisa formas de pago sfpa
		$mSQL = "SELECT numero, nombres, gtotal monto FROM viefac WHERE numero='${numero}' AND caja='${caja}' AND fecha='${fecha}' ";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$encab = true;
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td colspan=\'3\'>Factura</td></tr>';
			//$salida .= '<tr bgcolor=\'#E7E3E7\'><td>Tipo</td><td align=\'center\'>N&uacute;mero</td><td align=\'center\'>Monto</td></tr>';
			foreach ($query->result_array() as $row){
				$salida .= '<tr>';
				$salida .= '<td colspan="2">'.$row['nombres'].'</td>';
				$salida .= '</tr><tr>';
				$salida .= '<td>'.$row['numero'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
		}
		$salida .= '</table>';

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
			}
		}
		$salida .= '</table>';

		//Revisa si tiene transacciones
		if( $transac > 0 ){
			//Revisa formas de pago sfpa
			$bmov = $this->datasis->damereg("SELECT * FROM bmov WHERE transac='".$transac."' ");
			$salida .= '<br><table width=\'100%\' border=\'1\'>';
			$salida .= '<tr bgcolor=\'#E7E3E7\'><td colspan=\'2\'>Retencion Pagada</td></tr>';
			$salida .= '<tr><td>Codigo: </td><td>'.$bmov['codbanc'].'</td></tr>';
			$salida .= '<tr><td>Banco:  </td><td>'.$bmov['banco'].'</td></tr>';
			$salida .= '<tr><td>Monto:  </td><td align="center">'.nformat($bmov['monto']).'</td></tr>';
			$salida .= '<tr><td>Fecha:  </td><td align="center">'.dbdate_to_human($bmov['fecha']).'</td></tr>';
			$salida .= '</table>';
		}

		echo $salida;
	}


	//******************************************************************
	// Busca la data en el Servidor por json
	//
	function getdata(){
		$grid       = $this->jqdatagrid;
		$iactivo = $this->input->post('solopen');

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('vierivc');

		if($iactivo == 1){
			$mWHERE[] = array('>', 'cuentacli', '0', '' );
			$mWHERE[] = array('=', 'transac', '', '' );
		}



		$response   = $grid->getData('vierivc', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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
		$fbanco = $this->input->post('fbanco');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo "Fallo Agregado!!!";
		} elseif($oper == 'edit') {
			$transac = $this->datasis->dameval("SELECT transac FROM vierivc WHERE id=$id");
			if ($transac > 0 ){
				$dbfbanco  = $this->db->escape($fbanco);
				$dbtransac = $this->db->escape($transac);
				
				$this->db->where("id", $id);
				$this->db->update('vierivc', $data);
				
				$mSQL = "UPDATE bmov SET fecha=".$dbfbanco." WHERE transac=".$dbtransac;
				$this->db->query($mSQL);

				$mSQL = "UPDATE gser SET fecha=".$dbfbanco." WHERE transac=".$dbtransac;
				$this->db->query($mSQL);

				$mSQL = "UPDATE gitser SET fecha=".$dbfbanco." WHERE transac=".$dbtransac;
				$this->db->query($mSQL);
				
				logusu('VIERIVC',"Retenciones al Detal ".$transac." ".$fbanco." MODIFICADO");
				echo "Fecha cambiada Modificado";
			}
		} elseif($oper == 'del') {
			echo "Borrad Inactivado";
		};
	}

	//******************************************************************
	// Edicion 

	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#emision").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$edit = new DataEdit('', 'vierivc');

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

		$edit->periodo = new inputField('Periodo','periodo');
		$edit->periodo->rule='';
		$edit->periodo->size =8;
		$edit->periodo->maxlength =6;

		$edit->nrocomp = new inputField('Comprobante','nrocomp');
		$edit->nrocomp->rule='';
		$edit->nrocomp->size =10;
		$edit->nrocomp->maxlength =8;

		$edit->fecha = new dateonlyField('Recepcion','fecha');
		$edit->fecha->rule      = 'chfecha';
		$edit->fecha->calendar  = false;
		$edit->fecha->size      = 10;
		$edit->fecha->maxlength = 8;
		$edit->fecha->readonly  = true;
		

		$edit->emision = new dateonlyField('Emision','emision');
		$edit->emision->rule='chfecha';
		$edit->emision->calendar=false;
		$edit->emision->size =10;
		$edit->emision->maxlength =8;

/*
		$edit->factura = new inputField('Factura','factura');
		$edit->factura->rule='integer';
		$edit->factura->css_class='inputonlynum';
		$edit->factura->size =13;
		$edit->factura->maxlength =11;

		$edit->cliente = new inputField('Cliente','cliente');
		$edit->cliente->rule='';
		$edit->cliente->size =14;
		$edit->cliente->maxlength =12;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='';
		$edit->nombre->size =202;
		$edit->nombre->maxlength =200;

		$edit->rif = new inputField('Rif','rif');
		$edit->rif->rule='';
		$edit->rif->size =16;
		$edit->rif->maxlength =14;

		$edit->exento = new inputField('Exento','exento');
		$edit->exento->rule='numeric';
		$edit->exento->css_class='inputnum';
		$edit->exento->size =17;
		$edit->exento->maxlength =15;

		$edit->tasa = new inputField('Tasa','tasa');
		$edit->tasa->rule='numeric';
		$edit->tasa->css_class='inputnum';
		$edit->tasa->size =7;
		$edit->tasa->maxlength =5;

		$edit->general = new inputField('General','general');
		$edit->general->rule='numeric';
		$edit->general->css_class='inputnum';
		$edit->general->size =17;
		$edit->general->maxlength =15;

		$edit->geneimpu = new inputField('Geneimpu','geneimpu');
		$edit->geneimpu->rule='numeric';
		$edit->geneimpu->css_class='inputnum';
		$edit->geneimpu->size =17;
		$edit->geneimpu->maxlength =15;

		$edit->tasaadic = new inputField('Tasaadic','tasaadic');
		$edit->tasaadic->rule='numeric';
		$edit->tasaadic->css_class='inputnum';
		$edit->tasaadic->size =7;
		$edit->tasaadic->maxlength =5;

		$edit->adicional = new inputField('Adicional','adicional');
		$edit->adicional->rule='numeric';
		$edit->adicional->css_class='inputnum';
		$edit->adicional->size =17;
		$edit->adicional->maxlength =15;

		$edit->adicimpu = new inputField('Adicimpu','adicimpu');
		$edit->adicimpu->rule='numeric';
		$edit->adicimpu->css_class='inputnum';
		$edit->adicimpu->size =17;
		$edit->adicimpu->maxlength =15;

		$edit->tasaredu = new inputField('Tasaredu','tasaredu');
		$edit->tasaredu->rule='numeric';
		$edit->tasaredu->css_class='inputnum';
		$edit->tasaredu->size =7;
		$edit->tasaredu->maxlength =5;

		$edit->reducida = new inputField('Reducida','reducida');
		$edit->reducida->rule='numeric';
		$edit->reducida->css_class='inputnum';
		$edit->reducida->size =17;
		$edit->reducida->maxlength =15;

		$edit->reduimpu = new inputField('Reduimpu','reduimpu');
		$edit->reduimpu->rule='numeric';
		$edit->reduimpu->css_class='inputnum';
		$edit->reduimpu->size =17;
		$edit->reduimpu->maxlength =15;

		$edit->stotal = new inputField('Stotal','stotal');
		$edit->stotal->rule='numeric';
		$edit->stotal->css_class='inputnum';
		$edit->stotal->size =17;
		$edit->stotal->maxlength =15;

		$edit->impuesto = new inputField('Impuesto','impuesto');
		$edit->impuesto->rule='numeric';
		$edit->impuesto->css_class='inputnum';
		$edit->impuesto->size =17;
		$edit->impuesto->maxlength =15;

		$edit->gtotal = new inputField('Gtotal','gtotal');
		$edit->gtotal->rule='numeric';
		$edit->gtotal->css_class='inputnum';
		$edit->gtotal->size =17;
		$edit->gtotal->maxlength =15;
*/
		$edit->reiva = new inputField('Monto Retenido','reiva');
		$edit->reiva->rule='numeric';
		$edit->reiva->css_class='inputnum';
		$edit->reiva->size =17;
		$edit->reiva->maxlength =15;

		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));

		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->cajero = new inputField('Cajero','cajero');
		$edit->cajero->rule='';
		$edit->cajero->size =7;
		$edit->cajero->maxlength =5;

/*
		$edit->anulado = new inputField('Anulado','anulado');
		$edit->anulado->rule='';
		$edit->anulado->size =3;
		$edit->anulado->maxlength =1;
*/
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
			//$data['content']  =  $this->load->view('view_vierivc', $conten, false);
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

	function instalar(){
		if (!$this->db->table_exists('vierivc')) {
			$mSQL="
			CREATE TABLE vierivc (
				id        INT(6)        NOT NULL AUTO_INCREMENT,
				periodo   VARCHAR(6)    DEFAULT NULL,
				nrocomp   VARCHAR(8)    NOT NULL DEFAULT '',
				fecha     DATE          DEFAULT NULL,
				emision   DATE          DEFAULT NULL,
				factura   INT(11)       DEFAULT NULL,
				cliente   VARCHAR(12)   DEFAULT NULL,
				nombre    VARCHAR(200)  DEFAULT NULL,
				rif       VARCHAR(14)   DEFAULT NULL,
				exento    DECIMAL(15,2) DEFAULT NULL,
				tasa      DECIMAL( 5,2) DEFAULT NULL,
				general   DECIMAL(15,2) DEFAULT NULL,
				geneimpu  DECIMAL(15,2) DEFAULT NULL,
				tasaadic  DECIMAL( 5,2) DEFAULT NULL,
				adicional DECIMAL(15,2) DEFAULT NULL,
				adicimpu  DECIMAL(15,2) DEFAULT NULL,
				tasaredu  DECIMAL( 5,2) DEFAULT NULL,
				reducida  DECIMAL(15,2) DEFAULT NULL,
				reduimpu  DECIMAL(15,2) DEFAULT NULL,
				stotal    DECIMAL(15,2) DEFAULT NULL,
				impuesto  DECIMAL(15,2) DEFAULT NULL,
				gtotal    DECIMAL(15,2) DEFAULT NULL,
				reiva     DECIMAL(15,2) DEFAULT NULL,
				estampa   DATE          DEFAULT NULL,
				hora      CHAR(8)       DEFAULT NULL,
				usuario   VARCHAR(12)   DEFAULT NULL,
				cajero    VARCHAR(5)    DEFAULT NULL,
				anulado   CHAR(1)       DEFAULT 'N',
				PRIMARY KEY (`id`),
				UNIQUE KEY nrocomp_clipro (nrocomp,cliente)
			) ENGINE=MyISAM 
			DEFAULT CHARSET=latin1 
			ROW_FORMAT=FIXED";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('vierivc');
		if(!in_array('codbanc',   $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN codbanc   CHAR(2)     NULL DEFAULT NULL");
		if(!in_array('fbanco',    $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN fbanco    DATE        NULL DEFAULT NULL");
		if(!in_array('numtran',   $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN numtran   VARCHAR(12) NULL DEFAULT NULL");
		if(!in_array('transac',   $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN transac   VARCHAR(8)  NULL DEFAULT NULL");
		if(!in_array('bancocli',  $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN bancocli  VARCHAR(40) NULL DEFAULT NULL");
		if(!in_array('cuentacli', $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN cuentacli VARCHAR(30) NULL DEFAULT NULL");
		if(!in_array('correo',    $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN correo    VARCHAR(40) NULL DEFAULT NULL");
		if(!in_array('telefono',  $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN telefono  VARCHAR(40) NULL DEFAULT NULL");
		if(!in_array('tipocta',   $campos)) $this->db->query("ALTER TABLE vierivc ADD COLUMN tipocta   VARCHAR(40) NULL DEFAULT NULL");

	}
}

?>
