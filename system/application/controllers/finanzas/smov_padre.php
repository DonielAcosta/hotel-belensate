<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Smov extends Controller {
	var $mModulo='SMOV';
	var $titp='Movimiento de Clientes';
	var $tits='Movimiento de Clientes';
	var $url ='finanzas/smov/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_id('525',1);
		$this->genesal=true;
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'525','titulo'=>'Movimiento de Clientes','mensaje'=>'Movimiento de Clientes','panel'=>'CLIENTES','ejecutar'=>'finanzas/smov','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>1000,'alto'=>600));
		$this->instalar();
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	//
	function jqdatag(){
		$this->datasis->creaentmenus( 'SMOVOTR', 'interna',   'Ver cxc privadas', 'Ver cxc privadas, trabajadores y directivos' );

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		$readyLayout = $grid->readyLayout2( 212, 140, $param['grids'][0]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'bimpri',    'img'=>'assets/default/images/print.png', 'alt' => 'Formato PDF',     'label'=>'Imprimir Doc.'  ));

		if($this->datasis->sidapuede('SMOV','INCLUIR%')){
			$grid->wbotonadd(array('id'=>'cobro' ,  'img'=>'images/dinero.png', 'alt' => 'Cobro a cliente', 'label'=>'Cobro a Cliente'));
			if ( $this->datasis->traevalor('CARGAINICIAL', 'Activa Botonas de Carga inicial') == 'S' )
				$grid->wbotonadd(array('id'=>'fajuste',   'img'=>'images/repara.png', 'alt' => 'Nota de Ajuste',  'label'=>'Carga Inicial' ));
		}

		if($this->db->table_exists('edrec')){
			$check = $this->datasis->dameval('SELECT COUNT(*) AS v FROM edrec');
			$check = intval($check);
			if($check>0) $grid->wbotonadd(array('id'=>'recoinmob', 'img'=>'images/check.png',                'alt' => 'Inmobiliaria'   , 'label'=>'Inmobiliaria'   ));
		}

		$WestPanel = $grid->deploywestp();

		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'] );

		$adic = array(
			array('id'=>'fedita'  , 'title'=>'Agregar Registro'),
			array('id'=>'fsclisel', 'title'=>'Seleccionar cliente'),
			array('id'=>'fborra'  , 'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']    = $WestPanel;
		//$param['EastPanel']  = $EastPanel;
		$param['readyLayout']  = $readyLayout;
		$param['SouthPanel']   = $SouthPanel;
		$param['listados']     = $this->datasis->listados('SMOV', 'JQ');
		$param['otros']        = $this->datasis->otros('SMOV', 'JQ');
		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;
		$param['temas']        = array('proteo','darkness','anexos1');
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;
		$this->load->view('jqgrid/crud2',$param);

	}

	//******************************************************************
	//Funciones de los Botones
	//
	function bodyscript($grid0){

		$bodyscript  = '<script type="text/javascript">';

		$bodyscript .= '
		function tconsulta(transac){
			if (transac)	{
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Transaccion invalida</h1>");
			}
		};';

		$bodyscript .= '
		function smovdel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if(json.status == "A"){
								//apprise("Registro eliminado");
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
		function selscli() {
			$.post("'.site_url($this->url.'selscli/').'/"+id,
				function(data){
					$("#fsclisel").html(data);
					$("#fsclisel").dialog( "open" );
				}
			);
		};';

		$bodyscript .= '$(function() { ';

		$bodyscript .= '
		$("#bimpri").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url($this->url.'smovprint').'/\'+id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
			}else{
				$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
			}
		});
		';

		$bodyscript .= '
		$("#recoinmob").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				$.post(\''.site_url($this->url.'recoinmob').'/\'+id);

			}else{
				$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
			}
		});
		';

		$mfecha = $this->datasis->dameval('SELECT min(fecha) FROM smov ');

		$bodyscript .= '
		$("#fajuste").click( function(){
			var id = $("newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				var ret = $("newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Movimiento Inicial: </h1><br/><center><table><tr><td>Cliente:</td><td><div id=\'tono\'><input type=\'text\' name=\'mcliente\' value=\'\' id=\'mcliente\' class=\'input\' size=\'20\' autocomplete=\'off\' /></td></tr><tr><td>Nombre: </td><td><div id=\'mnombrec\'></div></td></tr><tr><td>Numero:</td><td><div id=\'tono\'><input type=\'text\' name=\'mnumero\' value=\'\' id=\'mnumero\' class=\'input\' size=\'10\' autocomplete=\'off\' />Max. 7 digitos</td></tr><tr><td>Tipo:</td><td><select id=\'mtipo\' name=\'mtipo\'><option value=\'NC\'>Nota de Cr&eacute;dito</option><option value=\'ND\'>Nota de D&eacute;bito</option><option value=\'FC\'>Factura</option></select></td></tr><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.dbdate_to_human($mfecha).'\' size=\'10\' /></td></tr><tr><td>Monto con Impuesto:</td><td><input class=\'inputnum\' type=\'text\' id=\'mmonto\' name=\'mmonto\' value=\'0.00\' size=\'12\' autocomplete=\'off\' /></td></tr><tr><td>Impuesto:</td><td><input class=\'inputnum\' type=\'text\' id=\'miva\' name=\'miva\' value=\'0.00\' size=\'12\' autocomplete=\'off\' /></td></tr></table></center>",{
					buttons: { Aplicar: true, Cancelar: false },
					position: { width: 450, arrow: \'lm\' },
					submit: function(e,v,m,f){
						if (v) {
							$.post(\''.site_url($this->url.'fajuste').'\', { cliente:f.mcliente, fecha:f.mfecha, monto:f.mmonto, abonado:0, tipo_doc:f.mtipo, numero:f.mnumero, miva:f.miva }).done(function(data){
								try{
									var json = JSON.parse(data);
									if(json.status == "A"){
										apprise("Registro agregado");
										$("#newapi'.$grid0.'").trigger("reloadGrid");
									}else{
										apprise(json.msj);
									}
								}catch(e){
									apprise("No se pudo agregar el registro");
								}
							});
						}
					}
				});
				$("#mcliente").autocomplete({
					appendTo: "#tono",	delay: 600, autoFocus: true,
					source: function(req, add){
						$.ajax({
							url:  "'.site_url('ajax/buscascli').'",
							type: "POST",dataType: "json",
							data: {"q":req.term, "solo":"C"},
							success:
								function(data){
									var sugiere = [];
									if(data.length==0){
										$("#mnombrec").text("");
										$("#mid").val("");
									}else{
										$.each(data,function(i,val){sugiere.push(val);});
									}
									add(sugiere);
								}
						})
					},
					minLength: 2,
					select: function( event, ui ) {
						var tdirec;
						$("#cod_cli").attr("readonly", "readonly");
						$("#mnombrec").text(ui.item.nombre);
						$("#mid").val(ui.item.id);
						setTimeout(function(){  $("#cod_cli").removeAttr("readonly"); }, 1500);
					}
				});
		});';


		$bodyscript .= '
		$("#cobro").click( function(){
			$.post("'.site_url($this->url.'selscli/').'",
				function(data){
					$("#fsclisel").html(data);
					$("#fsclisel").dialog("open");
					var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret    = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
						var cod_cli= ret.cod_cli;
						$("#cod_cli").val(cod_cli);
						$("#cod_cli").focus();
						$("#cod_cli").autocomplete("search", cod_cli);
					}
				}
			);
		});';

		$bodyscript .= '
			$("#fedita").dialog({
				autoOpen: false, height: 500, width: 800, modal: true,
				buttons: {
					"Guardar": function(){
						var bValid = true;
						var murl = $("#df1").attr("action");
						$.ajax({
							type: "POST",
							dataType: "html",
							async: false,
							url: murl,
							data: $("#df1").serialize(),
							success: function(r,s,x){
								try{
									var json = JSON.parse(r);
									if(json.status == "A"){
										var esapan = $("#clipro").length;
										$("#fedita").dialog("close");
										$("#newapi'.$grid0.'").trigger("reloadGrid");
										if(!esapan){
											window.open(\''.site_url($this->url.'smovprint').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
										}
										return true;
									}else{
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
				close: function(){
					$("#fedita").html("");
				}
			});';

		$bodyscript .= '
			$("#fsclisel").dialog({
				autoOpen: false, height: 430, width: 540, modal: true,
				buttons: {
					"Seleccionar": function() {
						var id_scli=$("#id_scli").val();
						if(id_scli){
							var ddata;

							if($("#cajero").length>=1){
								if($("#cajero").val()==""){
									$("#cajero").css("border","2px solid #f00");
									return false;
								}
								ddata = { desde: $("#desde").val(), hasta: $("#hasta").val(), "cajero" : $("#cajero").val() };
							}else{
								ddata = { desde: $("#desde").val(), hasta: $("#hasta").val() };
							}

							$.post("'.site_url($this->url.'ccli').'"+"/"+$("#id_scli").val()+"/create", ddata, function(data) {
								$("#fedita").html(data);
								$("#fedita").dialog("open");
								$("#fsclisel").html("");
								$("#fsclisel").dialog("close");
							});
						}else{
							apprise("<b>Debe seleccionar un cliente primero.</b>");
						}
					},
					Cancel: function() {
						$("#fcobroser").html("");
						$("#fsclisel").dialog( "close" );
					}
				},
				close: function() {
					$("#fsclisel").html("");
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

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}



	//******************************************************************
	//
	//Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i = 1;

		$grid  = new $this->jqdatagrid;

		$grid->addField('cod_cli');
		$grid->label('Cliente');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60
		));


		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
			'search'       => 'true',
			'editable'     => 'false',
			'width'        => 200,
			'edittype'     => "'text'",
		));


		$grid->addField('tipo_doc');
		$grid->label('Tipo');
		$grid->params(array(
			'align'        => "'center'",
			'search'       => 'true',
			'editable'     => 'false',
			'width'        => 40,
			'edittype'     => "'text'",
		));


		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'align'        => "'center'",
			'search'       => 'true',
			'editable'     => 'false',
			'width'        => 70,
			'edittype'     => "'text'",
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('monto');
		$grid->label('Monto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('impuesto');
		$grid->label('Impuesto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('abonos');
		$grid->label('Abonos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => ($this->secu->essuper())? 'true' : 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('tipo_ref');
		$grid->label('Tipo/Ref');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('num_ref');
		$grid->label('Num.Ref');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
		));


		$grid->addField('observa1');
		$grid->label('Observaci&oacute;n 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 200,
			'edittype'      => "'text'",
		));


		$grid->addField('observa2');
		$grid->label('Observaci&oacute;n 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 200,
			'edittype'      => "'text'",
		));

		$grid->addField('banco');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('tipo_op');
		$grid->label('Tipo.Op');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('fecha_op');
		$grid->label('Fecha.Op');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('num_op');
		$grid->label('Num.Op');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 120,
			'edittype'      => "'text'",
		));


		$grid->addField('ppago');
		$grid->label('P.Pago');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('reten');
		$grid->label('R.ISLR');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 200,
			'edittype'      => "'text'",
		));


		$grid->addField('control');
		$grid->label('Control');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
		));


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'edittype'      => "'text'",
		));


		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 60,
			'edittype'      => "'text'",
		));


		$grid->addField('transac');
		$grid->label('Transaci&oacute;n');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
			'edittype'      => "'text'",
			'formatter'     => 'ltransac'
		));


		$grid->addField('origen');
		$grid->label('Or&iacute;gen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('cambio');
		$grid->label('Cambio');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('mora');
		$grid->label('I.Mora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('reteiva');
		$grid->label('R.IVA');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));

		$mSQL = "SELECT vendedor, CONCAT(vendedor, ' ', nombre) descrip FROM vend ORDER BY vendedor ";
		$vende = $this->datasis->llenajqselect($mSQL, true );

		$grid->addField('vendedor');
		$grid->label('Vendedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 50,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: '.$vende.',  style:"width:210px"}',
			'stype'         => "'text'",
		));


		$grid->addField('nfiscal');
		$grid->label('N.Fiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
		));

		$grid->addField('nroex');
		$grid->label('Referencia');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'edittype'      => "'text'",
		));

		$grid->addField('montasa');
		$grid->label('Base G.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('monredu');
		$grid->label('Base R.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('monadic');
		$grid->label('Base A.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('tasa');
		$grid->label('Impuesto G.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('reducida');
		$grid->label('Impuesto R.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('sobretasa');
		$grid->label('Impuesto A.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('exento');
		$grid->label('Exento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		));


		$grid->addField('fecdoc');
		$grid->label('F.Documento');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('nroriva');
		$grid->label('N.Ret.IVA');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 120,
			'edittype'      => "'text'",
		));


		$grid->addField('emiriva');
		$grid->label('Emision R.IVA');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));

		$grid->addField('nromanual');
		$grid->label('# Manual');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('codcp');
		$grid->label('Cod.CP');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 50,
			'edittype'      => "'text'",
		));


		$grid->addField('depto');
		$grid->label('Depto.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('maqfiscal');
		$grid->label('Maq.Fiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 100,
			'edittype'      => "'text'",
		));


		$grid->addField('modificado');
		$grid->label('Modificado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 130,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('ningreso');
		$grid->label('N.Ingreso');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'edittype'      => "'text'",
		));


		$grid->addField('ncredito');
		$grid->label('N.Cr&eacute;dito');
		$grid->params(array(
			'align'         => "'center'",
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 70,
			'edittype'      => "'text'",
		));

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight('240');
		$grid->setHeight('$(".centro-centro").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(false);
		//$grid->setDelete(true);
		$grid->setDelete($this->datasis->sidapuede('SMOV','BORR_REG%'));
		$grid->setSearch(true);
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		$grid->setBarOptions('delfunc: smovdel');

		$grid->setonSelectRow('
			function(id){
				$.ajax({
					url: "'.base_url().$this->url.'tabla/"+id,
					success: function(msg){
						$("#radicional").html(msg);
					}
				});
			},
			afterInsertRow:
			function(rid, aData, rowe){
				if(aData.tipo_doc=="FC" || aData.tipo_doc=="ND" || aData.tipo_doc=="GI"){
					var saldo = Number(aData.monto) - Number(aData.abonos);
					if(Number(aData.monto) >  Number(aData.abonos)){
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#FF0000" },{title:"Saldo: "+nformat(saldo,2)});
					}else{
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#0000CD" });
					}
				}
				if(aData.nromanual != null){
					if(aData.nromanual.length>0){
						$(this).jqGrid( "setCell", rid, "numero","", {}, {title:aData.nromanual});
					}
				}
			}
		');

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

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid  = $this->jqdatagrid;
		$priva = $this->datasis->puede_privado();
		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('smov');

		$grupo = $this->datasis->damereg('SELECT grupo FROM grcl WHERE privado="S" ');
		if ( ! empty($grupo) ) {
			if (!$this->datasis->puede_privado()){
				$mWHERE[] = array('NOTIN', 'grupo', $grupo, '' );
				$response = $grid->getData('view_smov', array(array()), array(), false, $mWHERE, 'id', 'desc' );
			} else 
				$response = $grid->getData('smov', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		} else {
			$response   = $grid->getData('smov', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		}
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/**
	* Guarda la Informacion
	*/
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$dbid   = $this->db->escape($id);
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo '';
			return '';
		}elseif($oper == 'edit'){

			$posibles=array('maqfiscal','nroex','nfiscal','vendedor');
			if($this->secu->essuper()){ $posibles[]='abonos'; }
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			if(isset($data['abonos'])){
				$monto =  $this->datasis->dameval("SELECT monto FROM smov WHERE id=${dbid}");
				$data['abonos'] = abs($data['abonos']);
				if($data['abonos'] > $monto ) $data['abonos'] = $monto;
			}
			$this->db->where('id', $id);
			$this->db->update('smov', $data);
			return 'Movimiento Modificado';
		}elseif($oper == 'del'){
			return 'Deshabilidado';
		}
	}

	function dataedit(){
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('', 'smov');
		$edit->on_save_redirect=false;
		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );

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
		$do->error_message_ar['pre_ins']='Accion no permitida';
		return false;
	}

	function _pre_update($do){
		$do->error_message_ar['pre_upd']='Accion no permitida';
		return false;
	}

	function _pre_delete($do){
		$id         = $do->get('id');
		$transac    = trim($do->get('transac'));
		$tipo_doc   = $do->get('tipo_doc');
		$cod_cli    = $do->get('cod_cli');
		$numero     = $do->get('numero');
		$reteiva    = $do->get('reteiva');
		$nfiscal    = $do->get('nfiscal');
		$abonos     = floatval($do->get('abonos'));

		$dbid       = $this->db->escape($id);
		$dbtransac  = $this->db->escape($transac);
		$dbtipo_doc = $this->db->escape($tipo_doc);
		$dbcod_cli  = $this->db->escape($cod_cli);
		$dbnumero   = $this->db->escape($numero);
		$dbfecha    = $this->db->escape($do->get('fecha'));

		if($tipo_doc=='NC'){
			$fiscal=$this->datasis->traevalor('IMPFISCAL');
			if($fiscal=='S' && !empty($nfiscal)){
				$do->error_message_ar['pre_del']='No puede eliminar una NC ya impresa por maquina fiscal';
				return false;
			}
		}

		if(empty($transac)){
			if($abonos==0 && ($tipo_doc=='NC' || $tipo_doc=='ND')){
				return true;
			}else{
				$do->error_message_ar['pre_del']='Transaccion de origen deconocido, probablemente de migracion, contacte a soporte para realizar esta operacion.';
				return false;
			}
		}

		if ( $this->datasis->traevalor('CPLAESTRICTO','Permite modificar asi este contabilizado') <> 'N' ) {
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM casi WHERE comprob=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='El efecto ya esta en contabilidad, no puede ser modificado ni eliminado (Asiento '.$transac.').';
				return false;
			}
		}

		$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE transac=${dbtransac}"));
		if($cana>0){
			$do->error_message_ar['pre_del']='Movimiento originado en facturacion, debe eliminarlo por el modulo respectivo.';
			return false;
		}

		if($tipo_doc=='GI'){
			$do->error_message_ar['pre_del']='Los giros no se pueden anular desde este modulo.';
			return false;
		}

		if($tipo_doc=='ND' || $tipo_doc=='NC'){
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM cruc WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento originado a partir de un cruce, debe eliminarlo por el modulo respectivo.';
				return false;
			}

			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM otin WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento originado en otros ingresos, debe eliminarlo por el modulo respectivo.';
				return false;
			}

			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM rivc WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento originado en retenciones de clientes, debe eliminarlo por el modulo respectivo.';
				return false;
			}
		}

		if($tipo_doc=='AN' && $abonos>0){
			$do->error_message_ar['pre_del']='Anticipo ya esta aplicado, debe reversar su aplicacion primero.';
			return false;
		}

		if($tipo_doc=='AN'){
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM ordc WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento originado en orden de compra, debe eliminarlo por el modulo respectivo.';
				return false;
			}

			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM ords WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento originado en orden de servicio, debe eliminarlo por el modulo respectivo.';
				return false;
			}
		}

		//Chequea movimientos principales
		$mSQL = "SELECT tipo_doc,cod_cli,monto,abonos,reteiva,numero,fecha FROM smov WHERE transac=${dbtransac} AND id<>${dbid}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$it_tipo_doc= $row->tipo_doc;
			$it_cod_cli = $row->cod_cli;
			$it_numero  = $row->numero;
			$it_monto   = floatval($row->monto);
			$it_abonos  = floatval($row->abonos);
			$it_reteiva = floatval($row->reteiva);

			if($it_tipo_doc=='AB'){
				$do->error_message_ar['pre_del']="Este movimiento fue originado por el abono ${it_numero}, no se puede eliminar a menos que elimine el abono.";
				return false;
			}

			if(($it_cod_cli=='REIVA' || $it_cod_cli=='RETEN') && $it_abonos>0){
				$do->error_message_ar['pre_del']="Este movimiento no puede ser eliminado debido a que la ${it_tipo_doc}${it_numero} ya fue cruzada.";
				return false;
			}
		}
		//Fin de los movimientos principales

		//Chequea las formas de pago
		$mSQL = "SELECT cobrador,tipo FROM sfpa WHERE transac=${dbtransac}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$it_tipo = $row->tipo;
			if($it_tipo=='NC' || $it_tipo=='DP' || $it_tipo=='DE') continue;

			$it_cobrador = $row->cobrador;
			$dbcobrador  = $this->db->escape($it_cobrador);

			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM rcaj WHERE cajero=${dbcobrador} AND fecha=${dbfecha}"));
			if($cana > 0){
				$do->error_message_ar['pre_del']="El cajero que cobro este movimiento ya fue cerrado para la fecha del efecto.";
				return false;
			}

			//Debe chequear si esta conciliado
			//if($it_tipo=='DE'){
			//	$do->error_message_ar['pre_del']="El efecto ya fue conciliado, no se puede elimnar";
			//	return false;
			//}

		}
		//Fin de las formas de pago

		//Chequea las aplicaciones al movimiento que se va a borrar
		$mSQL = "SELECT numccli,tipoccli FROM itccli WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND cod_cli=${dbcod_cli} AND fecha=${dbfecha}";
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$efeafec=array();
			foreach($query->result() as $row){
				$efeafec[]=$row->tipoccli.$row->numccli;
			}
			$do->error_message_ar['pre_del']='El efecto esta siendo afectado por: '.implode(',',$efeafec);
			return false;
		}
		//Fin

		return true;
	}

	function _post_delete($do){
		$transac    = $do->get('transac');
		$tipo_doc   = $do->get('tipo_doc');
		$numero     = $do->get('numero');
		$cod_cli    = $do->get('cod_cli');
		$laplica    = array();
		$afecta     = '';

		$dbtransac  = $this->db->escape($transac);
		$dbtipo_doc = $this->db->escape($tipo_doc);
		$dbnumero   = $this->db->escape($numero);

		// Eliminado de otin y de itotin si hay movimientos
		$this->db->query("DELETE FROM otin   WHERE transac=${dbtransac}");
		$this->db->query("DELETE FROM itotin WHERE transac=${dbtransac}");


		//Deshace las aplicaciones del efecto a eliminar
		$mSQL = "SELECT tipo_doc,numero,numccli,tipoccli,monto,abono,cod_cli,fecha FROM itccli WHERE transac=${dbtransac}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$it_tipo_doc= $this->db->escape($row->tipo_doc);
			$it_cod_cli = $this->db->escape($row->cod_cli);
			$it_numero  = $this->db->escape($row->numero);
			$it_fecha   = $this->db->escape($row->fecha);
			$it_abono   = floatval($row->abono);
			$laplica[]  = $row->tipo_doc.$row->numero.'/'.$it_abono;

			$mSQL="UPDATE smov SET abonos=abonos-(${it_abono}) WHERE tipo_doc=${it_tipo_doc} AND numero=${it_numero} AND cod_cli=${it_cod_cli}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'smov'); }
			if(empty($afecta)) $afecta = $it_numero;
		}
		//Fin

		//Elimina los movimientos de banco
		$mSQL = "SELECT codbanc,fecha,monto,tipo_op,numero,id FROM bmov WHERE transac=${dbtransac}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$it_id       = $row->id;
			$it_fecha    = $row->fecha;
			$it_monto    = floatval($row->monto);

			$sfecha = str_replace('-','',$it_fecha);
			$this->datasis->actusal($row->codbanc, $sfecha, (-1)*$it_monto);
			//$mSQL  = "UPDATE bmov SET liable='N', anulado='S' ";
			$mSQL  = 'DELETE FROM  bmov ';
			$mSQL .= "WHERE id=${it_id}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'smov'); }
		}
		//Fin de la eliminacion de los movimientos de banco

		$mSQL = "DELETE FROM sfpa WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM smov WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM itccli WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM sprm WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM rivc WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM itrivc WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM retc WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM itretc WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }


		$codigo = trim($do->get('codigo'));
		if($codigo!='NOCON' && $tipo_doc=='NC'){
			$num_ref = trim($do->get('num_ref'));
			if(isset($num_ref)) $afecta = $num_ref;

			$data=array();
			$data['cod_cli']   = $cod_cli;
			$data['nombre']    = $do->get('nombre');
			$data['tipo_doc']  = $tipo_doc;
			$data['numero']    = $numero;
			$data['fecha']     = $do->get('fecha');
			$data['monto']     = $do->get('monto');
			$data['impuesto']  = $do->get('impuesto');
			$data['vence']     = $do->get('vence');
			$data['observa1']  = $do->get('observa1');
			$data['observa2']  = $do->get('observa2');
			$data['tipo_op']   = $do->get('tipo_op');
			$data['fecha_op']  = $do->get('fecha_op');
			$data['num_op']    = $do->get('num_op');
			$data['codigo']    = $codigo;
			$data['descrip']   = $do->get('descrip');
			$data['usuario']   = $this->session->userdata('usuario');
			$data['estampa']   = date('Y-m-d');
			$data['hora']      = date('H:i:s');
			$data['transac']   = $transac;
			$data['vendedor']  = $do->get('vendedor');
			$data['nfiscal']   = $do->get('nfiscal');
			$data['montasa']   = $do->get('montasa');
			$data['monredu']   = $do->get('monredu');
			$data['monadic']   = $do->get('monadic');
			$data['tasa']      = $do->get('tasa');
			$data['reducida']  = $do->get('reducida');
			$data['sobretasa'] = $do->get('sobretasa');
			$data['exento']    = $do->get('exento');
			$data['sucursal']  = $do->get('sucursal');
			$data['afecta']    = $afecta;

			$sql = $this->db->insert_string('smovanula', $data);
			$ban = $this->db->simple_query($sql);
			if($ban==false){ memowrite($sql,'smov'); }
		}

		$lista   = implode(', ',$laplica);
		$mmonto  = $do->get('monto');
		$primary = implode(',',$do->pk);
		logusu('smov',"Cobro a cliente ${tipo_doc} ${numero} ELIMINADO, Cliente: ${cod_cli}, Monto: ${mmonto}, Transac: ${transac}, Aplicaciones: ${lista}");
	}

	function _post_insert($do){
		$transac    = $do->get('transac');
		$tipo_doc   = $do->get('tipo_doc');
		$numero     = $do->get('numero');
		$cod_cli    = $do->get('cod_cli');
		$mmonto     = $do->get('monto');
		$transac    = $do->get('transac');

		logusu('smov',"Cobro a cliente ${tipo_doc} ${numero} CREADO, Cliente: ${cod_cli}, Monto: ${mmonto}, Transac: ${transac}");
	}

	function _post_update($do){
		$transac    = $do->get('transac');
		$tipo_doc   = $do->get('tipo_doc');
		$numero     = $do->get('numero');
		$cod_cli    = $do->get('cod_cli');
		$mmonto     = $do->get('monto');
		$transac    = $do->get('transac');

		logusu('smov',"Cobro a cliente ${tipo_doc} ${numero} MODIFICADO, Cliente: ${cod_cli}, Monto: ${mmonto}, Transac: ${transac}");
	}


	function selscli(){
		$this->rapyd->load('dataform');

		$apanpuede=$this->datasis->sidapuede('APAN','INCLUIR%');
		$script="
		$('#desde').datepicker({dateFormat:'dd/mm/yy'});
		$('#hasta').datepicker({dateFormat:'dd/mm/yy'});

		$('#df1').keypress(function(e){	if(e.which == 13) return false; });

		$('#cod_cli').autocomplete({
			source: function( req, add){
				$.ajax({
					url:  '".site_url('ajax/buscascli/N')."',
					type: 'POST',
					dataType: 'json',
					data: {'q':req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$('#id_scli').val('');
								$('#nombre').val('');
								$('#nombre_val').text('');
								$('#rifci').val('');
								$('#rifci_val').text('');
								$('#direc').val('');
								$('#direc_val').text('');
								$('#saldo_val').text('');
							}else{
								if(data[0].cod_cli==$('#cod_cli').val()){
									$('#cod_cli').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
									$('#cod_cli').autocomplete('close');
								}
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
				$('#cod_cli').attr('readonly', 'readonly');

				$('#id_scli').val(ui.item.id);

				$('#nombre').val(ui.item.nombre);
				$('#nombre_val').text(ui.item.nombre);

				$('#rifci').val(ui.item.rifci);
				$('#rifci_val').text(ui.item.rifci);

				$('#cod_cli').val(ui.item.cod_cli);

				$('#direc').val(ui.item.direc);
				$('#direc_val').text(ui.item.direc);
				setTimeout(function() {  $('#cod_cli').removeAttr('readonly'); }, 1500);

				var saldo= $.parseJSON($.ajax({ type: 'POST',dataType: 'json', url: '".site_url($this->url.'ajaxsaldo')."/'+ui.item.id, async: false, data: {cod_cli: ui.item.cod_cli } }).responseText);

				$('#saldo_val').text(nformat(saldo.debe,2));

				$('#haber_val').text(nformat(saldo.haber,2));";
				if($apanpuede){
					$script.="if(saldo.haber > 0){ $('#info').html('El cliente presenta AN/NC pendiente por <a href=\'#\' onclick=\'aplcli()\'>aplicar</a>'); }";
				}else{
					$script.="if(saldo.haber > 0){ $('#info').html('El cliente presenta AN/NC pendiente por aplicar'); }";
				}
			$script.="} });";

		$form = new DataForm($this->url.'sclise/process');

		$form->cliente = new inputField('Cliente', 'cod_cli');

		$form->id = new hiddenField('', 'id_scli');
		$form->id->in='cliente';

		$form->nombre = new freeField('Nombre','nombre','<b id=\'nombre_val\'></b>');
		$form->rif    = new freeField('RIF/CI','rif','<b id=\'rifci_val\'></b>');
		$form->direc  = new freeField('Direcci&oacute;n','direc','<b id=\'direc_val\'></b>');

		$cajero=$this->secu->getcajero();
		if(empty($cajero)){
			$cajcana = $this->datasis->dameval('SELECT COUNT(*) AS c FROM scaj');
			$cajcana = intval($cajcana);
			$form->cajero = new dropdownField('Cajero', 'cajero');
			if($cajcana>1){
				$form->cajero->option('','Seleccionar');
			}
			$form->cajero->options('SELECT TRIM(cajero) cajero, CONCAT_WS(\'-\',TRIM(cajero), nombre) AS descri FROM scaj ORDER BY nombre');
			$form->cajero->rule = 'existescaj|required';
			$form->cajero->style= 'width:180px';
		}

		$form->haber  = new freeField('Monto aplicable','aplsando','<b style="font-size:1em;color:#04B404;" id=\'haber_val\'></b>');
		$form->saldo  = new freeField('Monto de la deuda','saldo','<b style="font-size:2em" id=\'saldo_val\'></b>');
		$form->container = new containerField('info','<div style="text-align:center" id="info"></div>');

		$form->limite = new containerField('Limite','<br><br><div style="text-align:center"><b style="font-size:1.2em">Limitar por rango de fechas</b></div>');

		$form->desde = new dateOnlyField('Desde la fecha', 'desde','d/m/Y');
		//$edit->desde->insertValue=date('Y-m-d');
		$form->desde->calendar = false;
		$form->desde->rule='chfecha';
		$form->desde->size =12;
		$form->desde->maxlength =8;

		$form->hasta = new dateOnlyField('Hasta la fecha', 'hasta','d/m/Y');
		//$edit->hasta->insertValue=date('Y-m-d');
		$form->hasta->calendar = false;
		$form->hasta->rule='chfecha';
		$form->hasta->size =12;
		$form->hasta->maxlength =8;

		if($apanpuede){
			$script .= '
			function aplcli(){
				$.post("'.site_url('finanzas/apan/decliente/create').'",
				function(data){
					$("#fedita").dialog( {height: 500, width: 750, title: "Aplicacion de Anticipo a Cliente"} );
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );

					var cod_cli = $("#cod_cli").val();
					$("#clipro").val(cod_cli);
					$("#clipro").val(cod_cli);
					$("#clipro").focus();
					$("#clipro").autocomplete("search", cod_cli);

					$("#fsclisel").dialog( "close" );
				});
			};';
		}

		$form->script($script);
		$form->build_form();

		echo $form->output;
	}

	//******************************************************************
	// Imprime Documentos
	//
	function smovprint($id){
		$dbid = $this->db->escape($id);
		$tipo = $this->datasis->dameval('SELECT tipo_doc FROM smov WHERE id='.$dbid);

		switch($tipo){
			case 'NC':
				//Chequea si viene de sfac
				$mSQL='SELECT a.id
				FROM sfac AS a
				JOIN smov AS b ON a.transac=b.transac AND a.tipo_doc="D" AND a.numero=b.numero AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$sfac_id=$this->datasis->dameval($mSQL);
				if(!empty($sfac_id)){
					redirect('ventas/sfac/dataprint/modify/'.$sfac_id);
					break;
				}

				//Chequea si viene de una retencion de cliente
				$mSQL='SELECT a.id
				FROM rivc AS a
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$rivc_id=$this->datasis->dameval($mSQL);
				if(!empty($rivc_id)){
					redirect('formatos/descargar/RIVC/'.$rivc_id);
					break;
				}

				//Chequea si viene de otin
				$mSQL='SELECT a.id
				FROM otin AS a
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$otin_id=$this->datasis->dameval($mSQL);
				if(!empty($otin_id)){
					redirect('ventas/otin/printotin/'.$otin_id);
					break;
				}

				//Chequea si viene de una retencion ISLR de cliente
				$mSQL='SELECT a.id
				FROM retc AS a
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$retc_id=$this->datasis->dameval($mSQL);
				if(!empty($retc_id)){
					redirect('formatos/descargar/RETC/'.$retc_id);
					break;
				}

				//Chequea si viene de un cruce de cuenta
				$mSQL='SELECT a.id
				FROM cruc AS a
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$cruc_id=$this->datasis->dameval($mSQL);
				if(!empty($cruc_id)){
					redirect('formatos/descargar/CRUCDE/'.$cruc_id);
					break;
				}

				$codigo = trim($this->datasis->dameval('SELECT codigo FROM smov WHERE id='.$id));
				if($codigo!='NOCON'){
					redirect($this->url.'dataprint/modify/'.$id);
				}else{
					echo 'NC interna, no se imprime';
				}
				break;
			case 'AN':
				//Chequea si viene de una retencion de cliente
				$mSQL='SELECT a.id
				FROM rivc AS a
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$rivc_id=$this->datasis->dameval($mSQL);
				if(!empty($rivc_id)){
					redirect('formatos/descargar/RIVC/'.$rivc_id);
					break;
				}

				//Chequea si viene de una retencion ISLR de cliente
				$mSQL='SELECT a.id
				FROM retc AS a
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$retc_id=$this->datasis->dameval($mSQL);
				if(!empty($retc_id)){
					redirect('formatos/descargar/RETC/'.$retc_id);
					break;
				}

				redirect('formatos/descargar/CCLIAN/'.$id);
				break;
			case 'AB':
				$multiforma=$this->datasis->traevalor('MULTIFORMATO','Da la posibilidad de que el usuario elija PDF o TXT al momento de imprimri una factura,si es S su valor FORMATOSFAC es irrelevante.');
				if($multiforma == 'S')
					redirect($this->url.'dataprintab/modify/'.$id);
				else
					redirect('formatos/descargar/CCLIAB/'.$id);
				break;
			case 'GI':
				redirect('formatos/descargar/CCLIGI/'.$id);
				break;
			case 'FC':
				$mSQL='SELECT a.id
				FROM sfac AS a
				JOIN smov AS b ON a.transac=b.transac AND a.tipo_doc="F" AND a.numero=b.numero AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$sfac_id=$this->datasis->dameval($mSQL);
				if(!empty($sfac_id))
					redirect('ventas/sfac/dataprint/modify/'.$sfac_id);
				break;
			case 'ND':
				//Chequea si viene de una retencion de cliente
				$mSQL='SELECT a.id
				FROM rivc AS a
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$rivc_id=$this->datasis->dameval($mSQL);
				if(!empty($rivc_id)){
					redirect('formatos/descargar/RIVC/'.$rivc_id);
					break;
				}

				//Chequea si viene de otin
				$mSQL='SELECT a.id
				FROM otin AS a
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$otin_id=$this->datasis->dameval($mSQL);
				if(!empty($otin_id)){
					redirect('ventas/otin/printotin/'.$otin_id);
					break;
				}

				//Chequea si viene de una retencion ISLR de cliente
				$mSQL='SELECT a.id
				FROM retc AS a
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$retc_id=$this->datasis->dameval($mSQL);
				if(!empty($retc_id)){
					redirect('formatos/descargar/RETC/'.$retc_id);
					break;
				}

				//Chequea si viene de un cruce de cuenta
				$mSQL='SELECT a.id
				FROM cruc AS a
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$cruc_id=$this->datasis->dameval($mSQL);
				if(!empty($cruc_id)){
					redirect('formatos/descargar/CRUCDE/'.$cruc_id);
					break;
				}

				redirect('formatos/descargar/CCLIND/'.$id);
				break;
			default:
				echo 'Formato no definido';
		}
	}

	function ajaxsaldo(){
		$cod_cli = $this->input->post('cod_cli');

		$rt=array('debe'=>0,'haber'=>0);
		if($cod_cli!==false){
			$this->db->select_sum('a.monto - a.abonos','saldo');
			$this->db->from('smov AS a');
			$this->db->where('a.cod_cli',$cod_cli);
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
			$q=$this->db->get();
			$row = $q->row_array();
			$rt['debe']= floatval($row['saldo']);

			$this->db->select_sum('a.monto - a.abonos','haber');
			$this->db->from('smov AS a');
			$this->db->where('a.cod_cli',$cod_cli);
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('NC','AN'));
			$q=$this->db->get();
			$row = $q->row_array();
			$rt['haber']= floatval($row['haber']);
		}
		header('Content-Type: application/json');
		echo json_encode($rt);
	}


	//******************************************************************
	// Movimiento de Ajuste
	//
	function fajuste(){
		$this->load->library('validation');

		$rt=array('status'=>'B','msj'=>'');

		$cliente   = $this->input->post('cliente');
		$tipo_doc  = $this->input->post('tipo_doc');
		$numero    = trim($this->input->post('numero'));
		$monto     = floatval($this->input->post('monto'));
		$abonado   = floatval($this->input->post('abonado'));
		$iva       = floatval($this->input->post('miva'));
		$fecha     = $this->input->post('fecha');
		$dbcliente = $this->db->escape($cliente);

		$rowval = $this->datasis->damerow("SELECT cliente, nombre FROM scli WHERE cliente=${dbcliente}");
		if(empty($rowval)){
			echo 'Registro de Cliente no encontrado';
			return false;
		}

		if($tipo_doc != 'NC' && $tipo_doc != 'ND' && $tipo_doc != 'FC'){
			$rt['msj'] = 'Tipo no valido';
			echo json_encode($rt);
			return false;
		}

		if($monto<=0){
			$rt['msj'] = 'Monto no valido';
			echo json_encode($rt);
			return false;
		}

		if($abonado<0){
			$rt['msj'] = 'Abono no valido';
			echo json_encode($rt);
			return false;
		}

		if($abonado>$monto){
			$rt['msj'] = 'El abonado no puede ser mayor al monto';
			echo json_encode($rt);
			return false;
		}

		if(!$this->validation->chfecha($fecha)){
			$rt['msj'] = 'Fecha no valida';
			echo json_encode($rt);
			return false;
		}

		$monto    = $monto;
		$abono    = $abonado;
		$cod_cli  = $rowval['cliente'];
		$nombre   = $rowval['nombre'];
		if( empty( $numero) )
			$numero   = 'A'.$this->datasis->fprox_numero('najuste',-1);
		else {
			$numero   = 'A'.substr($numero,-7);
			$hay = $this->datasis->dameval('SELECT count(*) FROM smov WHERE cod_cli='.$dbcliente.' AND tipo_doc="'.$tipo_doc.'" AND numero='.$this->db->escape($numero));
			if ( $hay > 0 ){
				$rt['msj'] = 'Numero de Movimiento Repetido';
				echo json_encode($rt);
				return false;
			}
		}
			
		$usuario  = $this->session->userdata('usuario');
		$transac  = $this->datasis->fprox_numero('ntransa');

		$data=array();
		$data['cod_cli']  = $cod_cli;
		$data['nombre']   = $nombre;
		$data['dire1']    = '';
		$data['dire2']    = '';
		$data['tipo_doc'] = $tipo_doc;
		$data['numero']   = $numero;
		$data['fecha']    = human_to_dbdate($fecha);
		$data['monto']    = $monto;
		$data['impuesto'] = $iva;
		$data['abonos']   = $abono;
		$data['vence']    = $fecha;
		$data['tipo_ref'] = '';
		$data['num_ref']  = '';
		$data['observa1'] = 'MOVIMIENTO DE AJUSTE';
		$data['estampa']  = date('Y-m-d');
		$data['hora']     = date('H:i:s');
		$data['transac']  = $transac;
		$data['usuario']  = $usuario;
		$data['codigo']   = '';
		$data['descrip']  = '';
		$data['montasa']  = 0;
		$data['monredu']  = 0;
		$data['monadic']  = 0;
		$data['tasa']     = 0;
		$data['reducida'] = 0;
		$data['sobretasa']= 0;
		$data['exento']   = 0;
		$data['vendedor'] = '';

		$sql= $this->db->insert_string('smov', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){
			memowrite($sql,'smov');
			$rt['msj']    = 'Error agregando el registro';
			echo json_encode($rt);
		}else{
			logusu('smov',"Nota de ajuste ${tipo_doc} ${numero} CREADO, Cliente: ${cod_cli}, Monto: ${monto}");
			$rt['status'] = 'A';
			$rt['msj']    = $cod_cli.' '.$fecha.' '.$monto.' '.$tipo_doc.' '.$cod_cli;
			echo json_encode($rt);
		}
	}

	//******************************************************************
	// Cobro a clientes
	//
	function ccli($id_scli){
		$id_scli = intval($id_scli);
		$gestion = intval($this->input->post('gestion'));
		$gecli = array();
		if ( $gestion > 0){
			$hay = $this->datasis->dameval('SELECT count(*) FROM gecli WHERE id='.$gestion);
			if ( $hay > 0 ){
				$gecli = $this->datasis->damereg('SELECT * FROM gecli WHERE id='.$gestion);
				// Revisa si va para anticipos o 
				$titgc = $this->datasis->dameval('SELECT SUM(preabono) FROM itgecli WHERE idgecli='.$gestion);
				if( $titgc <> $gecli['monto'] ){
					echo '<h1>Se genero un Anticipo y se aplicaron a las facturas</h1>';
					return true;
				}
			} else {
				$gestion = 0;
			}
		}

		$row = $this->datasis->damerow("SELECT cliente,nombre,rifci, cobrador, vendedor FROM scli WHERE id=${id_scli}");
		if(empty($row)){
			echo 'Cliente inexistente';
			return '';
		}
		$cliente     = trim($row['cliente']);
		$dbcliente   = $this->db->escape($cliente);
		$scli_nombre = trim($row['nombre']);
		$scli_rif    = trim($row['rifci']);
		$cobrador    = trim($row['cobrador']);
		$vendedor    = trim($row['vendedor']);

		$desde = $this->input->post('desde');
		$hasta = $this->input->post('hasta');

		$cajero=$this->secu->getcajero();
		if(empty($cajero)){
			$cajero=$this->input->post('cajero');
			if(empty($cajero)){
				echo 'El usuario debe tener registrado un cajero para poder usar este modulo';
				return;
			}
		}

		$this->rapyd->load('dataobject','datadetails');
		$this->rapyd->uri->keep_persistence();

		$do = new DataObject('smov');
		$do->rel_one_to_many('itccli', 'itccli', array(
			'tipo_doc'=>'tipoccli',
			'numero'  =>'numccli',
			'cod_cli' =>'cod_cli',
			'transac' =>'transac',)
		);
		$do->rel_one_to_many('sfpa'  , 'sfpa'  , array(
			'transac' =>'transac',
			'numero'  =>'numero',
			'tipo_doc'=>'tipo_doc')
		);
		$do->order_by('itccli','itccli.fecha');
		//$do->order_by('itccli','itccli.n');

		$edit = new DataDetails('Cobro a cliente', $do);
		$edit->on_save_redirect=false;
		$edit->back_url = site_url('finanzas/ccli/filteredgrid');
		$edit->set_rel_title('itccli', 'Efecto <#o#>');
		$edit->set_rel_title('sfpa'  , 'Forma de pago <#o#>');

		$edit->pre_process('insert' , '_pre_ccli_insert');
		$edit->pre_process('update' , '_pre_ccli_update');
		$edit->pre_process('delete' , '_pre_ccli_delete');
		$edit->post_process('insert', '_post_ccli_insert');
		//$edit->post_process('delete', '_post_delete');

		$edit->cod_cli = new hiddenField('Cliente','cod_cli');
		$edit->cod_cli->rule ='max_length[5]|trim';
		$edit->cod_cli->size =7;
		$edit->cod_cli->insertValue=$cliente;
		$edit->cod_cli->maxlength =5;

		$edit->cajero = new hiddenField('Cajero','cajero');
		$edit->cajero->rule ='existescaj';
		$edit->cajero->insertValue=$cajero;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='max_length[40]';
		$edit->nombre->size =42;
		$edit->nombre->maxlength =40;

		$edit->codigo = new  dropdownField('Motivo', 'codigo');
		$edit->codigo->option('','Seleccionar');
		$edit->codigo->options('SELECT TRIM(codigo) AS cod, nombre FROM botr WHERE tipo=\'C\' ORDER BY nombre');
		$edit->codigo->style='width:200px;';
		$edit->codigo->rule ='';

		$edit->vendedor = new  dropdownField ('Cobrador', 'vd');
		$edit->vendedor->option('','Seleccione cobrador');
		$edit->vendedor->options('SELECT TRIM(vendedor) AS vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend WHERE tipo NOT IN ("V","I") ORDER BY vendedor');
		$edit->vendedor->style='width:200px;';
		$edit->vendedor->db_name='vendedor';
		if(!empty($cobrador))
			$edit->vendedor->insertValue=$cobrador;
		elseif(!empty($vendedor))
			$edit->vendedor->insertValue=$vendedor;
		else
			$edit->vendedor->insertValue=trim($this->secu->getvendedor());

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='max_length[8]';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecdoc = new dateonlyField('Fecha','fecdoc');
		$edit->fecdoc->db_name='fecha';
		$edit->fecdoc->size =12;
		$edit->fecdoc->maxlength =8;
		$edit->fecdoc->calendar = false;
		$edit->fecdoc->rule ='chfecha|chfechafut|required|callback_chcierre';
		if ($gestion > 0)
			$edit->fecdoc->insertValue=$gecli['fbanco'];
		else
			$edit->fecdoc->insertValue=date('Y-m-d');

		$edit->monto = new inputField('Total','monto');
		$edit->monto->rule='max_length[17]|numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;
		$edit->monto->type='inputhidden';

		$edit->observa1 = new  textareaField('Concepto:','observa1');
		$edit->observa1->cols = 70;
		$edit->observa1->rows = 2;
		$edit->observa1->style='width:100%;';

		$edit->observa2 = new  textareaField('','observa2');
		$edit->observa2->cols = 70;
		$edit->observa2->rows = 2;
		$edit->observa2->style='width:100%;';
		$edit->observa2->when=array('show');

		$edit->codigo = new  dropdownField('Motivo', 'codigo');
		$edit->codigo->option('','Ninguno');
		$edit->codigo->options('SELECT TRIM(codigo) AS cod, nombre FROM botr WHERE tipo=\'C\' ORDER BY nombre');
		$edit->codigo->style='width:200px;';
		$edit->codigo->rule ='condi_required|callback_chobligatipo[NC]';

		$edit->nroex = new inputField('Referencia Externa','nroex');
		$edit->nroex->rule='max_length[15]';
		$edit->nroex->size =15;
		$edit->nroex->maxlength =15;

		$edit->depto = new  dropdownField ('Depto', 'depto');
		$edit->depto->option('','Seleccione un Departamento');
		$edit->depto->options('SELECT depto, CONCAT(depto,\' \',descrip) descrip FROM dpto WHERE tipo = "G" ORDER BY depto');
		$edit->depto->style='width:150px;';
		$edit->depto->db_name='depto';

		$edit->sucursal = new  dropdownField ('Sucursal', 'sucursal');
		$edit->sucursal->option('','Seleccione una Sucursal');
		$edit->sucursal->options('SELECT codigo, CONCAT(codigo,\' \',sucursal) descrip FROM sucu ORDER BY sucursal');
		$edit->sucursal->style='width:100px;';
		$edit->sucursal->db_name='sucursal';

		$edit->usuario = new autoUpdateField('usuario' ,$this->secu->usuario(),$this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'    ,date('H:i:s'), date('H:i:s'));
		//$edit->fecha   = new autoUpdateField('fecha'   ,date('Ymd'), date('Ymd'));

		//Campos para ser usado en las NC
		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$edit->reduiva = new inputField('','reduiva');
			$edit->reduiva->rule='numeric';
			$edit->reduiva->type='inputhidden';
			$edit->reduiva->insertValue='0';
			$edit->reduiva->showformat='integer';

			$edit->rebamonto = new inputField('','rebamonto');
			$edit->rebamonto->rule='numeric';
			$edit->rebamonto->type='inputhidden';
			$edit->rebamonto->insertValue='0';
			$edit->rebamonto->showformat='decimal';
		}

		$ivas = $this->datasis->ivaplica();
		$edit->ptasa = new inputField('','ptasa');
		$edit->ptasa->rule='numeric';
		$edit->ptasa->type='inputhidden';
		$edit->ptasa->insertValue=$ivas['tasa'];
		$edit->ptasa->showformat='decimal';

		$edit->preducida = new inputField('','preducida');
		$edit->preducida->rule='numeric';
		$edit->preducida->type='inputhidden';
		$edit->preducida->insertValue=$ivas['redutasa'];
		$edit->preducida->showformat='decimal';

		$edit->padicional = new inputField('','padicional');
		$edit->padicional->rule='numeric';
		$edit->padicional->type='inputhidden';
		$edit->padicional->insertValue=$ivas['sobretasa'];
		$edit->padicional->showformat='decimal';

		$edit->montasa = new inputField('Montasa','montasa');
		$edit->montasa->rule      ='max_length[17]|numeric|positive';
		$edit->montasa->css_class ='inputnum';
		$edit->montasa->size      =19;
		$edit->montasa->maxlength =17;
		$edit->montasa->rule='condi_required';

		$edit->monredu = new inputField('Monredu','monredu');
		$edit->monredu->rule      ='max_length[17]|numeric|positive';
		$edit->monredu->css_class ='inputnum';
		$edit->monredu->size      =19;
		$edit->monredu->maxlength =17;
		$edit->monredu->rule='condi_required';

		$edit->monadic = new inputField('Monadic','monadic');
		$edit->monadic->rule      ='max_length[17]|numeric|positive';
		$edit->monadic->css_class ='inputnum';
		$edit->monadic->size      =19;
		$edit->monadic->maxlength =17;
		$edit->monadic->rule='condi_required';

		$edit->tasa = new inputField('general','tasa');
		$edit->tasa->rule      ='max_length[17]|numeric';
		$edit->tasa->css_class ='inputnum';
		$edit->tasa->size      =12;
		$edit->tasa->maxlength =17;
		$edit->tasa->rule='condi_required|callback_chmontasa[G]';

		$edit->reducida = new inputField('reducida','reducida');
		$edit->reducida->rule      ='max_length[17]|numeric|positive';
		$edit->reducida->css_class ='inputnum';
		$edit->reducida->size      =12;
		$edit->reducida->maxlength =17;
		$edit->reducida->rule='condi_required|callback_chmontasa[R]';

		$edit->sobretasa = new inputField('adicional','sobretasa');
		$edit->sobretasa->rule      ='max_length[17]|numeric|positive';
		$edit->sobretasa->css_class ='inputnum';
		$edit->sobretasa->size      =12;
		$edit->sobretasa->maxlength =17;
		$edit->sobretasa->rule='condi_required|callback_chmontasa[A]|positive';

		$edit->exento = new inputField('Exento','exento');
		$edit->exento->rule      ='max_length[17]|numeric';
		$edit->exento->css_class ='inputnum';
		$edit->exento->size      =19;
		$edit->exento->maxlength =17;
		$edit->exento->rule='condi_required|positive';

		//Fin de los campos a user en las NC

		$edit->gestion = new hiddenField('','gestion');
		$edit->gestion->insertValue=$gestion;

		//**************************************************************
		//inicio detalle itccli
		//
		$i=0;
		$arr_ivas=$arr_parr=array();
		$edit->detail_expand_except('itccli');
		$sel=array('a.tipo_doc','a.numero','a.fecha','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.impuesto','a.reduiva','COALESCE(c.nfiscal,a.nfiscal) AS nfiscal','c.manual','a.reteiva','c.id AS sfacid','c.nromanual');
		$this->db->select($sel);
		$this->db->from('smov AS a');
		$this->db->join('sfac AS c','a.transac=c.transac AND a.numero=c.numero AND ((a.tipo_doc=\'FC\' AND c.tipo_doc=\'F\') OR (a.tipo_doc=\'NC\' AND c.tipo_doc=\'D\'))','left');
		$this->db->where('a.cod_cli',$cliente);
		if(!empty($desde) && !empty($hasta) ){
			$this->db->where('a.fecha >=',human_to_dbdate($desde));
			$this->db->where('a.fecha <=',human_to_dbdate($hasta));
		}

		$transac=$edit->get_from_dataobjetct('transac');
		if($transac!==false){
			$tipo_doc =$edit->get_from_dataobjetct('tipo_doc');
			$dbtransac=$this->db->escape($transac);
			$this->db->join('itccli AS b','a.tipo_doc = b.tipoccli AND a.numero=b.numccli AND a.transac='.$dbtransac);
			$this->db->where('a.tipo_doc',$tipo_doc);
		}else{
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
		}
		$this->db->order_by('a.fecha');
		$query = $this->db->get();
		foreach($query->result() as $row){
			$row->montasa   = floatval($row->montasa);
			$row->monredu   = floatval($row->monredu);
			$row->monadic   = floatval($row->monadic);
			$row->tasa      = floatval($row->tasa);
			$row->reducida  = floatval($row->reducida);
			$row->sobretasa = floatval($row->sobretasa);
			$row->exento    = floatval($row->exento);
			$row->impuesto  = floatval($row->impuesto);
			$row->reduiva   = floatval($row->reduiva);

			$itgecli = 0; 
			if ( $gestion > 0){
				$itgecli = $this->datasis->dameval('SELECT preabono FROM itgecli WHERE idgecli='.$gestion.' AND numero="'.$row->numero.'" AND tipo_doc="'.$row->tipo_doc.'"');
				if($itgecli == 0) continue; 
			}

			$row->reteiva   = ($row->tipo_doc=='FC')? floatval($row->reteiva): 0;

			$arr_parr[$i]   = array(
				'saldonoret' => ($row->reteiva>0 && $row->saldo-$row->reteiva>0)? round($row->saldo-$row->reteiva,2): 0,
				'sfacid'     => intval($row->sfacid),
				'nromanual'  => trim($row->nromanual)
			);

			if($row->montasa+$row->monredu+$row->monadic+$row->tasa+$row->reducida+$row->sobretasa+$row->exento > 0){
				$arr_ivas[$i]=array(
					'montasa'  =>$row->montasa  ,
					'monredu'  =>$row->monredu  ,
					'monadic'  =>$row->monadic  ,
					'tasa'     =>$row->tasa     ,
					'reducida' =>$row->reducida ,
					'sobretasa'=>$row->sobretasa,
					'exento'   =>$row->exento,
					'reduiva'  =>$row->reduiva

				);
			}else{
				if($row->impuesto>0){
					$arr_ivas[$i]=array(
						'montasa'  =>$row->monto-$row->impuesto,
						'monredu'  =>0,
						'monadic'  =>0,
						'tasa'     =>$row->impuesto,
						'reducida' =>0,
						'sobretasa'=>0,
						'exento'   =>$row->exento,
						'reduiva'  =>$row->reduiva
					);
				}else{
					$arr_ivas[$i]=array(
						'montasa'  =>0,
						'monredu'  =>0,
						'monadic'  =>0,
						'tasa'     =>0,
						'reducida' =>0,
						'sobretasa'=>0,
						'exento'   =>$row->exento+$row->monto,
						'reduiva'  =>$row->reduiva
					);
				}
			}

			$obj='cod_cli_'.$i;
			$edit->$obj = new autoUpdateField('cod_cli',$cliente,$cliente);
			$edit->$obj->rel_id  = 'itccli';
			$edit->$obj->ind     = $i;

			$obj='tipo_doc_'.$i;
			$edit->$obj = new inputField('Tipo_doc',$obj);
			$edit->$obj->db_name='tipo_doc';
			$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='max_length[2]';
			$edit->$obj->insertValue=$row->tipo_doc;
			$edit->$obj->size =4;
			$edit->$obj->maxlength =2;
			$edit->$obj->ind       = $i;
			$edit->$obj->type='inputhidden';

			$obj='numero_'.$i;
			$edit->$obj = new inputField('Numero',$obj);
			$edit->$obj->db_name='numero';
			$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='max_length[8]';
			$edit->$obj->insertValue=$row->numero;
			$edit->$obj->size =10;
			$edit->$obj->maxlength =8;
			$edit->$obj->ind = $i;
			$edit->$obj->type='inputhidden';
			$edit->$obj->title=(!empty($row->nfiscal)? $row->nfiscal:'');

			$obj='fecha_'.$i;
			$edit->$obj = new dateonlyField('Fecha',$obj);
			$edit->$obj->db_name='fecha';
			$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='chfecha';
			$edit->$obj->insertValue=$row->fecha;
			$edit->$obj->size =10;
			$edit->$obj->maxlength =8;
			$edit->$obj->ind = $i;
			$edit->$obj->type='inputhidden';

			$obj='monto_'.$i;
			$edit->$obj = new inputField('Monto',$obj);
			$edit->$obj->db_name='monto';
			$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			$edit->$obj->insertValue=$row->monto;
			$edit->$obj->maxlength =18;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';

			$obj='saldo_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($row->saldo));
			$edit->$obj->ind = $i;

	        $obj='abono_'.$i;
			$edit->$obj = new inputField('Abono',$obj);
			$edit->$obj->db_name      = 'abono';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chabono[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			if ($itgecli>0)
				$edit->$obj->insertValue  = $itgecli;
			$edit->$obj->onfocus      = 'itsaldo(this,'.round($row->saldo,2).');';

	        $obj='ppago_'.$i;
			$edit->$obj = new inputField('Pronto Pago',$obj);
			$edit->$obj->db_name      = 'ppago';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chppago[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->onchange     = "itppago(this,'$i');";

			$obj='itcambio_'.$i;
			$edit->$obj = new inputField('Dif.Cambio',$obj);
			$edit->$obj->db_name      = 'cambio';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chcambio[$i]";
			$edit->$obj->css_class    = ($row->tipo_doc=='HH')?'':'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style        = 'background-color:#D5F5E3';
			$edit->$obj->onkeyup      = 'totaliza();';
			$edit->$obj->onfocus      = 'itcambio(this);';

			$i++;
		}

		$edit->tipo_doc = new  dropdownField('Tipo doc.', 'tipo_doc');
		if($i>0){
			$edit->tipo_doc->option('AB','Abono');
			$edit->tipo_doc->option('NC','Nota de credito');
		}else{
			$edit->tipo_doc->insertValue='AN';
		}
		$edit->tipo_doc->option('AN','Anticipo');
		$edit->tipo_doc->style='width:140px;';
		$edit->tipo_doc->onchange='chtipodoc()';
		$edit->tipo_doc->rule ='enum[AB,NC,AN]|required';


		//**************************************************************
		//fin de campos para detalle,inicio detalle2 sfpa
		//
		$edit->tipo = new  dropdownField('Tipo <#o#>', 'tipo_<#i#>');
		$edit->tipo->option('','Ninguno');
		$edit->tipo->options('SELECT tipo, nombre FROM tarjeta WHERE activo=\'S\' AND tipo NOT IN (\'FD\',\'RP\') ORDER BY nombre');
		$edit->tipo->db_name  = 'tipo';
		$edit->tipo->rel_id   = 'sfpa';
		$edit->tipo->style    = 'width:160px;';
		$edit->tipo->rule     = 'condi_required|callback_chsfpatipo[<#i#>]';
		$edit->tipo->onchange = 'sfpatipo(<#i#>)';
		if($gestion>0){
			$edit->tipo->insertValue = 'NC';
		} else {
			$edit->tipo->insertValue='EF';
		}

		$edit->sfpafecha = new dateonlyField('Fecha','sfpafecha_<#i#>');
		$edit->sfpafecha->rel_id   = 'sfpa';
		$edit->sfpafecha->db_name  = 'fecha';
		$edit->sfpafecha->size     = 12;
		$edit->sfpafecha->maxlength= 8;
		$edit->sfpafecha->calendar = false;
		$edit->sfpafecha->rule ='condi_required|chitfecha|callback_chtipo[<#i#>]';
		if($gestion>0){
			$edit->sfpafecha->insertValue = $gecli['fbanco'];
		}

		$edit->numref = new inputField('Numero <#o#>', 'num_ref_<#i#>');
		$edit->numref->size     = 15;
		$edit->numref->maxlength= 12;
		$edit->numref->db_name  = 'num_ref';
		$edit->numref->rel_id   = 'sfpa';
		$edit->numref->rule     = 'trim|condi_required|callback_chtipo[<#i#>]';
		if($gestion>0){
			$edit->numref->insertValue = $gecli['numero'];
		}

		$edit->banco = new dropdownField('Banco <#o#>', 'banco_<#i#>');
		$edit->banco->option('','Ninguno');
		$edit->banco->options('
		SELECT cod_banc, CONCAT(cod_banc," ",nomb_banc) nomb_banc FROM tban 
		WHERE cod_banc<>\'CAJ\' AND activo=\'S\'
		UNION ALL
		SELECT codbanc,CONCAT_WS(\' \',codbanc,TRIM(banco),numcuent) FROM banc
		WHERE tbanco <> \'CAJ\' ORDER BY nomb_banc');

		$edit->banco->db_name = 'banco';
		$edit->banco->rel_id  = 'sfpa';
		$edit->banco->style   = 'width:200px;';
		$edit->banco->rule    = 'condi_required|callback_chtipopago[<#i#>]';
		if($gestion>0){
			$edit->banco->insertValue = $gecli['codbanc'];
		}

		$edit->itmonto = new inputField('Monto <#o#>', 'itmonto_<#i#>');
		$edit->itmonto->db_name     = 'monto';
		$edit->itmonto->css_class   = 'inputnum';
		$edit->itmonto->rel_id      = 'sfpa';
		$edit->itmonto->size        = 14;
		$edit->itmonto->rule        = 'condi_required|callback_positivo[<#i#>]|callback_chmontosfpa[<#i#>]';
		$edit->itmonto->showformat  = 'decimal';
		$edit->itmonto->autocomplete= false;
		if($gestion>0){
			$edit->itmonto->insertValue = floatval($gecli['monto']);
			//echo $gecli['monto'];
		}

		//**************************************************************
		// Fin detalle 2 (sfpa)
		//
		$edit->buttons('add_rel');
		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			$this->db->query("UPDATE smov SET monto = monto+cambio WHERE tipo_doc = 'AB'");
			echo json_encode($rt);
		}else{
			if($this->genesal){
				$conten['cana']  = $i;
				$conten['form']  = & $edit;
				$conten['title'] = heading("Cobro a cliente: (${cliente}) ${scli_nombre} ${scli_rif}");
				$conten['json_ivas'] = json_encode($arr_ivas);
				$conten['arr_parr']  = $arr_parr;

				$data['content'] = $this->load->view('view_ccli.php', $conten);
			}else{
				if($edit->on_error()){
					$rt=array(
						'status' =>'B',
						'mensaje'=>preg_replace('/<[^>]*>/', '', $edit->error_string),
						'pk'     =>null,
					);
					echo json_encode($rt);
				}

				 if($edit->on_success()){
					$rt=array(
						'status' =>'A',
						'mensaje'=>'Registro guardado',
						'pk'     =>null,
					);
					echo json_encode($rt);
				}
			}
		}
	}

	function _pre_ccli_insert($do){

		$cajero  = $this->secu->getcajero();
		$sucursal= $this->secu->getsucursal();
		if(empty($sucursal)) $sucursal = $this->datasis->traevalor('SUCURSAL');
		if(empty($sucursal)) $sucursal = '01';

		$do->set('sucursal', $sucursal);
		$montasa = 0;

		if(empty($cajero)){
			$cajero = $this->input->post('cajero');
			if(empty($cajero)){
				$do->error_message_ar['pre_ins']='Cajero vacio';
				return false;
			}
		}
		$do->rm_get('cajero');

		$cliente = $do->get('cod_cli');
		$estampa = $do->get('estampa');
		$hora    = $do->get('hora');
		$usuario = $do->get('usuario');
		$cod_cli = $do->get('cod_cli');
		$tipo_doc= $do->get('tipo_doc');
		$fecha   = $do->get('fecha');
		$concepto= $do->get('observa1');
		$codigo  = $do->get('codigo');
		$vendedor= $do->get('vendedor');
		$itabono = $sfpamonto=$ppagomonto=$impuesto=$ppimpuesto=0;
		$dbcod_cli=$this->db->escape($cod_cli);
		$this->ppagodata=$ivadata=array(
			'montasa'  =>0,
			'monredu'  =>0,
			'monadic'  =>0,
			'tasa'     =>0,
			'reducida' =>0,
			'sobretasa'=>0,
			'exento'   =>0,
			'reduiva'  =>0,
			'rebamonto'=>0
		);

		$titmontasa   = 0;
		$titmonredu   = 0;
		$titmonadic   = 0;
		$titexento    = 0;
		$ncmonto      = 0;

		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$reduiva = floatval($do->get('reduiva'));
		}else{
			$reduiva = 0;
		}

		$arr_civa=array();
		//Si es una NC coloca la fecha actual
		if($tipo_doc=='NC'){

			//Trae la tabla de los cambios de iva
			$mSQL = 'SELECT fecha FROM civa ORDER BY fecha DESC LIMIT 10';
			$qq   = $this->db->query($mSQL);
			if($qq->num_rows() > 0){
				foreach($qq->result() as $rr){
					$pivot=intval(str_replace('-','',$rr->fecha));
					$arr_civa[$pivot]=0;
				}
			}
			//Fin de la tabla de cambios de iva

			$fecha = date('Y-m-d');
			$do->set('fecha',$fecha);
			$montasa   = floatval($do->get('montasa'  ));
			$monredu   = floatval($do->get('monredu'  ));
			$monadic   = floatval($do->get('monadic'  ));
			$tasa      = floatval($do->get('tasa'     ));
			$reducida  = floatval($do->get('reducida' ));
			$sobretasa = floatval($do->get('sobretasa'));
			$exento    = floatval($do->get('exento'   ));
			$reduiva   = floatval($do->get('reduiva'  ));
			$rebamonto = round($montasa*$reduiva/100,2);
			$do->set('rebamonto',$rebamonto);

			$ncmonto = $montasa+$monredu+$monadic+$tasa+$reducida+$sobretasa+$exento-$rebamonto;
		}else{
			$do->set('montasa'  , 0);
			$do->set('monredu'  , 0);
			$do->set('monadic'  , 0);
			$do->set('tasa'     , 0);
			$do->set('reducida' , 0);
			$do->set('sobretasa', 0);
			$do->set('exento'   , 0);
			$do->set('rebamonto', 0);
			$do->set('reduiva'  , 0);
		}

		$rrow = $this->datasis->damerow('SELECT nombre,rifci,dire11,dire12 FROM scli WHERE cliente='.$this->db->escape($cliente));
		if($rrow!=false){
			$do->set('nombre',$rrow['nombre']);
			$do->set('dire1' ,$rrow['dire11']);
			$do->set('dire2' ,$rrow['dire12']);
		}

		$itfecha='';
		$rcana=0;
		$cfecha=intval(str_replace('-','',$fecha));
		//Totaliza el abonado
		$rel='itccli';
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana; $i++){
			$ittipo   = $do->get_rel($rel, 'tipo_doc', $i);
			$itnumero = $do->get_rel($rel, 'numero'  , $i);

			$itaabono = $do->get_rel($rel, 'abono', $i);
			$pppago   = $do->get_rel($rel, 'ppago', $i);

			if(empty($itaabono) || $itaabono==0){
				$do->rel_rm($rel,$i);
			}else{

/*
				if($tipo_doc=='NC' && ($ittipo='FC' || $ittipo='ND') ){
					$do->error_message_ar['pre_ins']='Las NC solo pueden afectar facturas';
					return false;
				}
*/
				$rcana++;
				$dbittipo   = $this->db->escape($ittipo);
				$dbitnumero = $this->db->escape($itnumero);

				//$this->db->simple_query("UPDATE smov SET montasa=monto-impuesto, tasa=impuesto WHERE cod_cli=${dbcod_cli} AND tipo_doc=${dbittipo} AND numero=${dbitnumero} AND (montasa IS NULL OR montasa=0)");

				$rrow=$this->datasis->damerow("SELECT impuesto,monto,montasa,monredu,monadic,tasa,reducida,sobretasa,exento,monto-abonos AS saldo,reduiva FROM smov WHERE cod_cli=${dbcod_cli} AND tipo_doc=${dbittipo} AND numero=${dbitnumero}");
				if(empty($rrow)){
					$do->error_message_ar['pre_ins']='Efecto inexistente '.$ittipo.$itnumero;
					return false;
				}
				if($tipo_doc=='NC'){
					$itreduiva=floatval($rrow['reduiva']);
					if($reduiva-$itreduiva<>0){
						$do->error_message_ar['pre_ins']='No puede afectar a un efecto con rebaja de iva diferente a la NC como el caso de '.$ittipo.$itnumero;
						return false;
					}
				}
				$titmontasa += floatval($rrow['montasa']);
				$titmonredu += floatval($rrow['monredu']);
				$titmonadic += floatval($rrow['monadic']);
				$titexento  += floatval($rrow['exento']);
				$itfecha  = $do->get_rel($rel, 'fecha', $i);

				$citfecha  = intval(str_replace('-','',$itfecha));
				if($citfecha>$cfecha){
					$do->error_message_ar['pre_ins']='No puede pagar un efecto con una fecha anterior a su emision como el caso de '.$ittipo.$itnumero;
					return false;
				}

				if(count($arr_civa)>0){
					foreach($arr_civa as $ff=>$vv){
						if($citfecha>=$ff){
							$arr_civa[$ff]++;
							break;
						}
					}
				}

				$itabono += floatval($itaabono);
				if(empty($pppago)){
					$do->set_rel($rel,'ppago',0,$i);
				}else{
					$ppagomonto += $do->get_rel($rel, 'ppago', $i);
				}
			}
		}
		$itabono    = round($itabono,2);
		$titmontasa = round($titmontasa,2);
		$montasa    = round($montasa,2);

		//Validaciones para las NC
		if($tipo_doc=='NC'){
			//if($rcana>1){
			//	$do->error_message_ar['pre_ins']='Una NC financiera solo puede afectar a una factura';
			//	return false;
			//}

			$canaciva=0;
			foreach($arr_civa as $ff=>$vv){
				if($citfecha[$ff]>0){
					$canaciva++;
				}
			}
			if($canaciva>1){
				$do->error_message_ar['pre_ins']='Esta afectando a efectos con diferentes alicuotas, los efectos afectados deben tener todos la misma alicuota';
				return false;
			}


			$ivas = $this->datasis->ivaplica($itfecha);
			if((round($ncmonto,2)-round($itabono,2))!=0){
				$do->error_message_ar['pre_ins']='El detalle de la NC no coincide con el monto total a abonar, detalle NC: '.nformat($ncmonto).' monto a abonar: '.nformat($itabono);
				return false;
			}

			if(round($montasa,2) > round($titmontasa,2)){
				$do->error_message_ar['pre_ins']='El monto de la base general debe ser menor o igual a '.nformat($titmontasa).' y coloco '.nformat($montasa);
				return false;
			}

			if(round($monredu,2) > round($titmonredu,2)){
				$do->error_message_ar['pre_ins']='El monto de la base reducida debe ser menor o igual a '.nformat($titmonredu).' y coloco '.nformat($monredu);
				return false;
			}

			if(round($monadic,2) > round($titmonadic,2)){
				$do->error_message_ar['pre_ins']='El monto de la base adicional debe ser menor o igual a '.nformat($titmonadic).' y coloco '.nformat($monadic,2);
				return false;
			}

			if(round($exento,2)  > round($titexento,2)){
				$do->error_message_ar['pre_ins']='El monto del exento debe ser menor o igual a '.nformat($titexento).' y coloco '.nformat($exento);
				return false;
			}

			$ctasa = round($montasa*($ivas['tasa']/100),2);
			if(abs($ctasa - $tasa)>0.05){
				$do->error_message_ar['pre_ins']='El monto del impuesto general esta mal ('.$ctasa.')';
				return false;
			}

			$creducida = round($monredu*($ivas['redutasa']/100),2);
			if(abs($creducida - $reducida )>0.05){
				$do->error_message_ar['pre_ins']='El monto del impuesto reducida esta mal ('.$creducida.')';
				return false;
			}

			$csobretasa = round($monadic*($ivas['sobretasa']/100),2);
			if(abs($csobretasa - $sobretasa)>0.05){
				$do->error_message_ar['pre_ins']='El monto del impuesto adicional esta mal ('.$csobretasa.')';
				return false;
			}
		}
		//Fin de las validaciones NC

		$soloncde=true; // Indica si la forma de pago es solo NC o DE (Entran directo a banco sin pasar por cajero)
		//Totaliza lo pagado
		$rel='sfpa';
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$sfpatipo  = trim($do->get_rel($rel, 'tipo', $i));
			$sfpamonto+= $do->get_rel($rel, 'monto', $i);

			if($sfpatipo=='EF'){
				$do->set_rel($rel, 'banco' ,'', $i);
				$do->set_rel($rel, 'numero','', $i);
				$do->set_rel($rel, 'fecha',$fecha, $i);
			}

			if(!in_array($sfpatipo,array('DE','NC'))){
				$soloncde=false;
			}
		}
		$sfpamonto=round($sfpamonto,2);

		//Realiza las validaciones
		$this->load->library('validation');

		//Valida el estado del cajero si la plata entra en caja
		if(!$soloncde){
			$rt=$this->validation->cajerostatus($cajero);
			if(!$rt){
				$do->error_message_ar['pre_ins']='El cajero usado ('.$cajero.') esta cerrado para esta fecha';
				return false;
			}

			//Chequea si el cajero no esta cerrado para la fecha
			if(in_array($tipo_doc,array('AN','AB'))){
				$dbcajero = $this->db->escape($cajero);
				$dbfecha  = $this->db->escape($fecha);
				$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM rcaj WHERE cajero=${dbcajero} AND fecha=${dbfecha}"));
				if($cana>0){
					$do->error_message_ar['pre_ins']="Ya existe un procedimiento de cierre para el cajero ${cajero} en la fecha ".dbdate_to_human($fecha);
					return false;
				}
			}
			//fin del chequeo del cajero
		}

		if($tipo_doc=='NC'){
			$do->set('abonos',$itabono);
			$do->truncate_rel('sfpa');
			if($itabono==0){
				$do->error_message_ar['pre_ins']='Si crea una nota de credito debe relacionarla con algun movimiento';
				return false;
			}
		}elseif($tipo_doc=='AN'){
			$do->truncate_rel('itccli');
			if($itabono!=0){
				$do->error_message_ar['pre_ins']='Un anticipo no puede estar relacionado con algun efecto, en tal caso seria un abono';
				return false;
			}else{
				$itabono=$sfpamonto;
			}
		}else{
			if(abs($sfpamonto-$itabono)>0.01){
				$do->error_message_ar['pre_ins']='El monto cobrado no coincide con el monto de la la transacci&oacute;n';
				return false;
			}
			if($itabono==0){
				$do->error_message_ar['pre_ins']='Un Abono tiene que estar relacionado con una deuda, de lo contrario seria un anticipo.';
				return false;
			}
		}
		//fin de las validaciones
		$do->set('monto',$itabono);

		$dbcliente= $this->db->escape($cliente);
		$rowscli  = $this->datasis->damerow('SELECT nombre,dire11,dire12 FROM scli WHERE cliente='.$dbcliente);
		if(empty($rowscli)){
			$do->error_message_ar['pre_ins']='Cliente inexistente.';
			return false;
		}
		$do->set('nombre', $rowscli['nombre']);
		$do->set('dire1' , $rowscli['dire11']);
		$do->set('dire2' , $rowscli['dire12']);

		$transac  = $this->datasis->fprox_numero('ntransa');
		$ningreso = $this->datasis->fprox_numero('ningreso');
		if($tipo_doc!='AN'){
			$control  = $this->datasis->fprox_numero('nsmov');
		}else{
			$control = '';
		}

		if($tipo_doc=='AB'){
			$mnum = $this->datasis->fprox_numero('nabcli');
		}elseif($tipo_doc=='GI'){
			$mnum = $this->datasis->fprox_numero('ngicli');
		}elseif($tipo_doc=='NC'){
			$prefijo='';
			if(!empty($sucursal)){
				$dbsucu =$this->db->escape($sucursal);
				$prefijo=trim($this->datasis->dameval("SELECT prefijo FROM sucu WHERE codigo=${dbsucu}"));
				if((preg_match('/^[a-zA-Z0-9]+$/',$prefijo)==0) || (preg_match('/^0+$/',$prefijo)>0)){
					$prefijo='';
				}
			}

			$mnum = $this->datasis->fprox_numero('nccli'.$prefijo);
			$len=strlen($prefijo);
			if($len>0){
				for($jj=0;$jj<$len;$jj++){
					$mnum[$jj]=$prefijo[$jj];
				}
			}

		}else{
			$mnum = $this->datasis->fprox_numero('nancli');
		}
		$do->set('vence'  , $fecha);
		$do->set('numero' , $mnum);
		$do->set('transac', $transac);
		$do->set('control', $control);

		$rel='itccli';
		$observa=array();
		$cana = $do->count_rel($rel);
		if($cana>0){
			$iis=array_keys($do->data_rel[$rel]);
			foreach($iis as $i){
				$itabono = floatval($do->get_rel($rel, 'abono'   , $i));
				$ittipo  = $do->get_rel($rel, 'tipo_doc', $i);
				$itnumero= $do->get_rel($rel, 'numero'  , $i);
				//$itmonto = floatval($do->get_rel($rel, 'monto'  , $i));

				$dbittipo   = $this->db->escape($ittipo);
				$dbitnumero = $this->db->escape($itnumero);

				$rrow=$this->datasis->damerow("SELECT impuesto,monto,montasa,monredu,monadic,tasa,reducida,sobretasa,exento,rebamonto  FROM smov WHERE cod_cli=${dbcod_cli} AND tipo_doc=${dbittipo} AND numero=${dbitnumero}");
				if(empty($rrow)){
					$do->error_message_ar['pre_ins']='Efecto inexistente '.$ittipo.$itnumero;
					return false;
				}
				$itimpuesto = floatval($rrow['impuesto']);
				$itmonto    = floatval($rrow['monto']);

				$impuesto  += $itabono*$itimpuesto/$itmonto;

				$observa[]=$ittipo.$itnumero;
				$do->set_rel($rel, 'tipoccli', $tipo_doc, $i);
				$do->set_rel($rel, 'cod_cli' , $cod_cli , $i);
				$do->set_rel($rel, 'estampa' , $estampa , $i);
				$do->set_rel($rel, 'hora'    , $hora    , $i);
				$do->set_rel($rel, 'usuario' , $usuario , $i);
				$do->set_rel($rel, 'transac' , $transac , $i);
				$do->set_rel($rel, 'monto'   , $itmonto , $i);
				$do->set_rel($rel, 'mora'    , 0, $i);
				$do->set_rel($rel, 'reten'   , 0, $i);
				$do->set_rel($rel, 'cambio'  , 0, $i);
				$do->set_rel($rel, 'reteiva' , 0, $i);

				//Eliminado pq ahora se le pide al usuario
				//if($tipo_doc=='NC'){
				//	$ivadata['montasa'  ]+= floatval($rrow['montasa'  ])*$itabono/$itmonto;
				//	$ivadata['monredu'  ]+= floatval($rrow['monredu'  ])*$itabono/$itmonto;
				//	$ivadata['monadic'  ]+= floatval($rrow['monadic'  ])*$itabono/$itmonto;
				//	$ivadata['tasa'     ]+= floatval($rrow['tasa'     ])*$itabono/$itmonto;
				//	$ivadata['reducida' ]+= floatval($rrow['reducida' ])*$itabono/$itmonto;
				//	$ivadata['sobretasa']+= floatval($rrow['sobretasa'])*$itabono/$itmonto;
				//	$ivadata['exento'   ]+= floatval($rrow['exento'   ])*$itabono/$itmonto;
				//}

				$pppago = $do->get_rel($rel, 'ppago', $i);
				if($pppago>0){
					$ppimpuesto += $pppago*$itimpuesto/$itmonto;

					$this->ppagodata['montasa'  ]+= floatval($rrow['montasa'  ])*$pppago/$itmonto;
					$this->ppagodata['monredu'  ]+= floatval($rrow['monredu'  ])*$pppago/$itmonto;
					$this->ppagodata['monadic'  ]+= floatval($rrow['monadic'  ])*$pppago/$itmonto;
					$this->ppagodata['tasa'     ]+= floatval($rrow['tasa'     ])*$pppago/$itmonto;
					$this->ppagodata['reducida' ]+= floatval($rrow['reducida' ])*$pppago/$itmonto;
					$this->ppagodata['sobretasa']+= floatval($rrow['sobretasa'])*$pppago/$itmonto;
					$this->ppagodata['exento'   ]+= floatval($rrow['exento'   ])*$pppago/$itmonto;
					$this->ppagodata['rebamonto']+= floatval($rrow['rebamonto'])*$pppago/$itmonto;
				}
			}
		}

		//Eliminado pq ahora se le pide al usuario
		//if($tipo_doc=='NC'){
		//	$do->set('montasa'  ,round($ivadata['montasa'  ],2));
		//	$do->set('monredu'  ,round($ivadata['monredu'  ],2));
		//	$do->set('monadic'  ,round($ivadata['monadic'  ],2));
		//	$do->set('tasa'     ,round($ivadata['tasa'     ],2));
		//	$do->set('reducida' ,round($ivadata['reducida' ],2));
		//	$do->set('sobretasa',round($ivadata['sobretasa'],2));
		//	$do->set('exento'   ,round($ivadata['exento'   ],2));
		//}

		if(empty($concepto)){
			if(count($observa)>0){
				$observa='PAGA '.implode(',',$observa);
				$do->set('observa1' , substr($observa,0,50));
				if(strlen($observa)>50) $do->set('observa2' , substr($observa,50));
			}
		}else{
			$do->set('observa1' , substr($concepto,0,50));
			if(strlen($concepto)>50) $do->set('observa2' , substr($concepto,50));
		}

		$rel='sfpa';
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$sfpatipo=$do->get_rel($rel, 'tipo_doc', $i);
			if($sfpatipo=='EF') $do->set_rel($rel, 'fecha' , $fecha , $i);

			$do->set_rel($rel,'estampa'  ,$estampa  , $i);
			$do->set_rel($rel,'hora'     ,$hora     , $i);
			$do->set_rel($rel,'usuario'  ,$usuario  , $i);
			$do->set_rel($rel,'transac'  ,$transac  , $i);
			$do->set_rel($rel,'f_factura',$fecha    , $i);
			$do->set_rel($rel,'cod_cli'  ,$cliente  , $i);
			$do->set_rel($rel,'cobro'    ,$fecha    , $i);
			$do->set_rel($rel,'cobrador' ,$cajero   , $i);
			$do->set_rel($rel,'vendedor' ,$vendedor ,$i);
			$do->set_rel($rel,'almacen'  ,$this->secu->getalmacen() ,$i);
		}
		$this->ppagomonto=$ppagomonto;
		$this->ppimpuesto=$ppimpuesto;

		if($tipo_doc=='NC'){
			$tasa      = floatval($do->get('tasa'));
			$reducida  = floatval($do->get('reducida'));
			$sobretasa = floatval($do->get('sobretasa'));
			$impuesto  = $tasa+$reducida+$sobretasa;
		}

		$do->set('mora'    ,0);
		$do->set('reten'   ,0);
		$do->set('cambio'  ,0);
		$do->set('reteiva' ,0);
		$do->set('impuesto',$impuesto);
		$do->set('ppago'   ,$ppagomonto);
		$do->set('ningreso',$ningreso);
		//$do->set('vendedor',$vendedor);

		$this->ppagodata['montasa'  ] = round($this->ppagodata['montasa'  ],2);
		$this->ppagodata['monredu'  ] = round($this->ppagodata['monredu'  ],2);
		$this->ppagodata['monadic'  ] = round($this->ppagodata['monadic'  ],2);
		$this->ppagodata['tasa'     ] = round($this->ppagodata['tasa'     ],2);
		$this->ppagodata['reducida' ] = round($this->ppagodata['reducida' ],2);
		$this->ppagodata['sobretasa'] = round($this->ppagodata['sobretasa'],2);
		$this->ppagodata['exento'   ] = round($this->ppagodata['exento'   ],2);
		$this->ppagodata['rebamonto'] = round($this->ppagodata['rebamonto'],2);

		if(!empty($codigo)){
			$dbcodigo = $this->db->escape($codigo);
			$do->set('descrip' ,$this->datasis->dameval("SELECT TRIM(nombre) AS val FROM botr WHERE codigo=${dbcodigo}"));
		}

		$do->rm_get('ptasa');
		$do->rm_get('preducida');
		$do->rm_get('padicional');

		return true;
	}

	function _post_ccli_insert($do){
		$numero    = $do->get('numero');
		$cliente   = $do->get('cod_cli');
		$dbcliente = $this->db->escape($cliente);
		$impuesto  = $do->get('impuesto');
		$ttipo_doc = $do->get('tipo_doc');
		$concepto  = $do->get('observa1');
		$ningreso  = $do->get('ningreso');
		$ffecha    = $do->get('fecha');
		$transac   = $do->get('transac');
		$mmonto    = $do->get('monto');
		$cambio    = floatval($do->get('cambio'));
		$dbffecha  = $this->db->escape($ffecha);
		$gestion   = $do->get('gestion');
		
		$rel_id='itccli';
		$cana = $do->count_rel($rel_id);
		if($cana>0){
			if($this->ppagomonto>0){
				//Crea la NC por Pronto pago
				$mnumnc  = $this->datasis->fprox_numero('nccli');
				$control = $this->datasis->fprox_numero('nsmov');

				$dbdata=array();
				$dbdata['cod_cli']    = $cliente;
				$dbdata['nombre']     = $do->get('nombre');
				$dbdata['dire1']      = $do->get('dire1');
				$dbdata['dire2']      = $do->get('dire2');
				$dbdata['tipo_doc']   = 'NC';
				$dbdata['numero']     = $mnumnc;
				$dbdata['fecha']      = $do->get('fecha');
				$dbdata['monto']      = $this->ppagomonto;
				$dbdata['impuesto']   = $this->ppimpuesto;
				$dbdata['abonos']     = $this->ppagomonto;
				$dbdata['vence']      = $do->get('fecha');
				$dbdata['tipo_ref']   = 'AB';
				$dbdata['num_ref']    = $do->get('numero');
				$dbdata['observa1']   = 'DESC. P.PAGO EN ABONO QUE '.$concepto;
				$dbdata['estampa']    = $do->get('estampa');
				$dbdata['hora']       = $do->get('hora');
				$dbdata['transac']    = $do->get('transac');
				$dbdata['usuario']    = $do->get('usuario');
				$dbdata['codigo']     = 'DEPPC';
				$dbdata['descrip']    = 'DESCUENTO PRONTO PAGO';
				$dbdata['fecdoc']     = $do->get('fecha');
				$dbdata['control']    = $control;
				$dbdata['nroriva']    = '';
				$dbdata['emiriva']    = '';
				$dbdata['reten']      = 0;
				$dbdata['cambio']     = 0;
				$dbdata['mora']       = 0;
				$dbdata['montasa']    = $this->ppagodata['montasa'  ];
				$dbdata['monredu']    = $this->ppagodata['monredu'  ];
				$dbdata['monadic']    = $this->ppagodata['monadic'  ];
				$dbdata['tasa']       = $this->ppagodata['tasa'     ];
				$dbdata['reducida']   = $this->ppagodata['reducida' ];
				$dbdata['sobretasa']  = $this->ppagodata['sobretasa'];
				$dbdata['exento']     = $this->ppagodata['exento'   ];
				$dbdata['rebamonto']  = $this->ppagodata['rebamonto'];
				$dbdata['rebaiva']    = round($this->ppagodata['rebamonto']*100/$this->ppagodata['montasa'],2);

				$mSQL = $this->db->insert_string('smov', $dbdata);
				$ban  = $this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

				$itdbdata=array();
				$itdbdata['cod_cli']  = $cliente;
				$itdbdata['numccli']  = $mnumnc;
				$itdbdata['tipoccli'] = 'NC';
				$itdbdata['estampa']  = $do->get('estampa');
				$itdbdata['hora']     = $do->get('hora');
				$itdbdata['transac']  = $do->get('transac');
				$itdbdata['usuario']  = $do->get('usuario');
				$itdbdata['fecha']    = $do->get('fecha');
				$itdbdata['reten']    = 0;
				$itdbdata['cambio']   = 0;
				$itdbdata['mora']     = 0;

				unset($dbdata);

			}

			foreach($do->data_rel[$rel_id] as $i=>$data){
				$tipo_doc = $data['tipo_doc'];
				$numero   = $data['numero'];
				$fecha    = $data['fecha'];
				$monto    = $data['abono'];
				$aplmonto = $data['monto'];
				$ppago    = (empty($data['ppago']))? 0: $data['ppago'];

				$dbtipo_doc = $this->db->escape($tipo_doc);
				$dbnumero   = $this->db->escape($numero  );
				$dbfecha    = $this->db->escape($fecha   );
				$dbmonto    = $monto+$ppago;

				$mSQL="UPDATE smov SET abonos=abonos+${dbmonto}, preabono=0, gestion=0 WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND cod_cli=${dbcliente} LIMIT 1";
				//$mSQL="UPDATE smov SET abonos=abonos+${dbmonto} WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND cod_cli=${dbcliente} LIMIT 1";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

				if($ttipo_doc=='AB' && $tipo_doc=='FC'){
					$mSQL="UPDATE sfac SET pagada=${dbffecha} WHERE tipo_doc='F' AND numero=${dbnumero} AND cod_cli=${dbcliente} LIMIT 1";
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}
				if($ppago > 0){
					$itdbdata['tipo_doc'] = $tipo_doc;
					$itdbdata['numero']   = $numero;
					$itdbdata['abono']    = $ppago;
					$itdbdata['ppago']    = $ppago;
					$itdbdata['monto']    = $aplmonto;

					$mSQL = $this->db->insert_string('itccli', $itdbdata);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}

				// Para Inmobiliaras
				if( $tipo_doc=='ND' && substr($numero,0,1) == 'R' ){
					$numref   = '00'.substr($numero,2,6); //$this->datasis->dameval('SELECT num_ref FROM smov WHERE tipo_doc="ND" AND numero='.$dbnumero);
					$dbnumref = $this->db->escape($numref);

					$an = intval($this->datasis->dameval('SELECT COUNT(*) FROM edrec WHERE numero='.$dbnumref));
					if($an > 0){
						$anomes = $this->datasis->dameval('SELECT anomes FROM edrec WHERE numero='.$dbnumref);

						$mSQL = "SELECT * FROM editrec WHERE tipo='FO' AND numero=".$dbnumref;
						$editr = $this->db->query($mSQL);
						if ($editr->num_rows() > 0){
							foreach( $editr->result() as  $row ) {
								$dbcodbanc = $this->db->escape($row->codigo);
								$prove     = $this->datasis->damereg("SELECT * FROM sprv WHERE proveed=".$dbcodbanc);
								//Crea la NC al fondo
								$mnsprm  = $this->datasis->fprox_numero('num_nd');
								$control = $this->datasis->fprox_numero('nsprm');
								$data=array();
								$data['cod_prv']    = $prove['proveed'];
								$data['nombre']     = $prove['nombre'];
								$data['tipo_doc']   = 'ND';
								$data['numero']     = $mnsprm;
								$data['fecha']      = $do->get('fecha');
								$data['monto']      = $row->cuota;
								$data['impuesto']   = 0;
								$data['abonos']     = 0;
								$data['vence']      = $do->get('fecha');
								$data['tipo_ref']   = 'AB';
								$data['num_ref']    = $do->get('numero');
								$data['observa1']   = 'FONDO RESERVA MES '.substr($anomes,4,2).' DEL '.substr($anomes,0,4);
								$data['observa2']   = '';
								$data['estampa']    = $do->get('estampa');
								$data['hora']       = $do->get('hora');
								$data['transac']    = $do->get('transac');
								$data['usuario']    = $do->get('usuario');
								$data['reteiva']    = 0;
								$data['montasa']    = 0;
								$data['monredu']    = 0;
								$data['monadic']    = 0;
								$data['tasa']       = 0;
								$data['reducida']   = 0;
								$data['sobretasa']  = 0;
								$data['exento']     = 0;
								$data['control']    = $control;
								$data['codigo']     = 'NOCON';
								$data['descrip']    = 'NOTA DE CONTABILIDAD';
								$sql=$this->db->insert_string('sprm', $data);
								$ban=$this->db->simple_query($sql);
								if($ban==false){ memowrite($sql,'smov_edrec');}

								// Crea la NC en Bancos
								$mSQL ='SELECT tbanco,moneda,banco,saldo,depto,numcuent FROM banc WHERE codbanc='.$dbcodbanc;
								$fila=$this->datasis->damerow($mSQL);

								$data=array();
								$data['codbanc']  = $prove['proveed'];
								$data['moneda']   = $fila['moneda'];
								$data['numcuent'] = $fila['numcuent'];
								$data['banco']    = $fila['banco'];
								$data['saldo']    = $fila['saldo']+$row->cuota;
								$data['tipo_op']  = 'NC';
								$data['numero']   = str_pad($numref, 12,'0', STR_PAD_LEFT);
								$tran = $do->get('transac');
								$data['fecha']    =  $this->datasis->dameval("SELECT fecha FROM smov where transac = $tran");
								//$data['fecha']    = $fecha;
								$data['clipro']   = 'P';
								$data['codcp']    = $prove['proveed'];
								$data['nombre']   = $prove['nombre'];
								$data['monto']    = $row->cuota;
								$data['bruto']    = $row->cuota;
								$data['concepto'] = 'FONDO RESERVA MES '.substr($anomes,4,2).' DEL '.substr($anomes,0,4);
								$data['concep2']  = '';
								$data['status']   = 'P';
								$data['liable']   = 'S';
								$data['estampa']  = $do->get('estampa');
								$data['hora']     = $do->get('hora');
								$data['transac']  = $do->get('transac');
								$data['usuario']  = $do->get('usuario');

								//$data['negreso']  = $ningreso;
								$data['anulado']  = 'N';
								$mSQL = $this->db->insert_string('bmov', $data);
								$ban=$this->db->simple_query($mSQL);
								if($ban==false){ memowrite($mSQL,'smov_edrc'); }

								$sfecha=str_replace('-','',$ffecha);
								$this->datasis->actusal($prove['proveed'], $fecha, $row->cuota);

							}
						}
					}
				}
			}
		}

		$rel='sfpa';
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$sfpatipo = $do->get_rel($rel, 'tipo', $i);
			$codbanc  = $do->get_rel($rel,'banco',$i);
			$dbcodbanc= $this->db->escape($codbanc);
			$monto    = $do->get_rel($rel,'monto',$i);

			//Si es deposito en banco o transferencia crea el movimiento
			if($sfpatipo=='DE' || $sfpatipo=='NC'){
				$sql ='SELECT tbanco,moneda,banco,saldo,depto,numcuent FROM banc WHERE codbanc='.$dbcodbanc;
				$fila=$this->datasis->damerow($sql);

				$ffecha  = $do->get_rel($rel,'fecha',$i);
				$itdbdata=array();
				$itdbdata['codbanc']  = $codbanc;
				$itdbdata['moneda']   = $fila['moneda'];
				$itdbdata['numcuent'] = $fila['numcuent'];
				$itdbdata['banco']    = $fila['banco'];
				$itdbdata['saldo']    = $fila['saldo']+$monto;
				$itdbdata['tipo_op']  = $do->get_rel($rel,'tipo',$i);
				$itdbdata['numero']   = str_pad($do->get_rel($rel,'num_ref',$i), 12,'0', STR_PAD_LEFT);
				$itdbdata['fecha']    = $ffecha;
				$itdbdata['clipro']   = 'C';
				$itdbdata['codcp']    = $cliente;
				$itdbdata['nombre']   = $do->get('nombre');
				$itdbdata['monto']    = $monto;
				$itdbdata['bruto']    = $monto;
				$itdbdata['concepto'] = 'INGRESO POR COBRANZA';
				$itdbdata['concep2']  = $concepto;
				$itdbdata['status']   = 'P';
				$itdbdata['liable']   = 'S';
				$itdbdata['transac']  = $do->get('transac');
				$itdbdata['usuario']  = $do->get('usuario');
				$itdbdata['estampa']  = $do->get('estampa');
				$itdbdata['hora']     = $do->get('hora');
				$itdbdata['negreso']  = $ningreso;
				$itdbdata['anulado']  = 'N';
				$mSQL = $this->db->insert_string('bmov', $itdbdata);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

				$sfecha=str_replace('-','',$ffecha);
				$this->datasis->actusal($codbanc, $sfecha, $monto);
			}
		}

		if($cambio>0){
			$botrcod   = 'DFCAC';
			$dbbotrcod = $this->db->escape($botrcod);
			$botrdes   = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
			foreach($this->it_cambio as $ind=>$itdata){
				$dbanumero   = $this->db->escape($itdata['numero']);
				$dbatipo_doc = $this->db->escape($itdata['tipo']);
				$fcvend      = $this->datasis->dameval("SELECT vd FROM sfac WHERE numero=${dbanumero} AND tipo_doc=${dbatipo_doc}");

				$ndnumero = $this->datasis->fprox_numero('ndcli');
				$data=array();
				$data['cod_cli']   = $cliente;
				$data['nombre']    = $do->get('nombre');
				$data['dire1']     = $do->get('dire1');
				$data['dire2']     = $do->get('dire2');
				$data['tipo_doc']  = 'ND';
				$data['numero']    = $ndnumero;
				$data['fecha']     = $do->get('fecha');
				$data['monto']     = $itdata['monto'];
				$data['impuesto']  = $itdata['impuesto'];
				$data['abonos']    = $itdata['monto'];
				$data['vence']     = $do->get('fecha');
				$data['tipo_ref']  = '';
				$data['num_ref']   = '';
				$data['vendedor']  = $fcvend;
				$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA: '.$itdata['tipo'].$itdata['numero'];
				$transaccion       = $do->get('transac');
				$tasa1             = $this->datasis->dameval("SELECT a.cambio FROM monecam AS a JOIN itccli AS b ON SUBSTRING(a.fecha, 1, 10)=b.fecha WHERE b.transac = $transaccion ORDER BY a.fecha ASC LIMIT 1");
				$tasa2             = $this->datasis->dameval("SELECT a.cambio FROM monecam AS a JOIN smov   AS b ON SUBSTRING(a.fecha, 1, 10)=b.fecha WHERE b.transac = $transaccion ORDER BY a.fecha ASC LIMIT 1");
				$data['observa2']  = "CORRECCION MONETARIA, TASA ANT: $tasa1 TASA ACT:$tasa2";
				$data['fecha_op']  = date('Y-m-d');
				$data['control']   = $do->get('control');
				$data['transac']   = $do->get('transac');
				$data['usuario']   = $do->get('usuario');
				$data['estampa']   = $do->get('estampa');
				$data['hora']      = $do->get('hora');
				$data['codigo']    = $botrcod;
				$data['descrip']   = $botrdes;
				$data['exento']    = $itdata['exento'];
				$data['tasa']      = $itdata['tasa'];
				$data['reducida']  = $itdata['reducida'];
				$data['sobretasa'] = $itdata['sobretasa'];
				$data['montasa']   = $itdata['montasa'];
				$data['monredu']   = $itdata['monredu'];
				$data['monadic']   = $itdata['monadic'];
				$data['reduiva']   = 0;
				$data['rebamonto'] = $itdata['rebamonto'];

				$mSQL = $this->db->insert_string('smov', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

				$data=array();
				$data['tipo_doc']  = 'ND';
				$data['numero']    = $ndnumero;
				$data['fecha']     = $do->get('fecha');
				$data['orden']     = '';
				$data['cod_cli']   = $cliente;
				$data['rifci']     = $this->datasis->dameval("SELECT TRIM(rifci) AS v FROM scli WHERE cliente=${dbcliente}");
				$data['nombre']    = $do->get('nombre');
				$data['direc']     = $do->get('dire1');
				$data['dire1']     = $do->get('dire2');
				$data['totals']    = round($itdata['monto']-$itdata['impuesto'],2);
				$data['iva']       = $itdata['impuesto'];
				$data['totalg']    = $itdata['monto'];
				$data['vence']     = $fecha;
				$data['observa1']  = 'CORRECCION MONETARIA '.$itdata['tipo'].$itdata['numero'];
				$transaccion       = $do->get('transac');
				$tasa1             = $this->datasis->dameval("SELECT a.cambio FROM monecam AS a JOIN itccli AS b ON SUBSTRING(a.fecha, 1, 10)=b.fecha WHERE b.transac = $transaccion ORDER BY a.fecha ASC LIMIT 1");
				$tasa2             = $this->datasis->dameval("SELECT a.cambio FROM monecam AS a JOIN smov   AS b ON SUBSTRING(a.fecha, 1, 10)=b.fecha WHERE b.transac = $transaccion ORDER BY a.fecha ASC LIMIT 1");
				$data['observa2']  = ", TASA ANT: $tasa1 TASA ACT:$tasa2";
				$data['transac']   = $do->get('transac');
				$data['usuario']   = $do->get('usuario');
				$data['estampa']   = $do->get('estampa');
				$data['hora']      = $do->get('hora');
				$data['nfiscal']   = '';
				$data['maqfiscal'] = '';
				$data['afecta']    = $itdata['numero'];
				$data['fafecta']   = $itdata['fecha'];
				$data['montasa']   = $itdata['montasa'];
				$data['monredu']   = $itdata['monredu'];
				$data['monadic']   = $itdata['monadic'];
				$data['tasa']      = $itdata['tasa'];
				$data['reducida']  = $itdata['reducida'];
				$data['sobretasa'] = $itdata['sobretasa'];
				$data['exento']    = $itdata['exento'];
				$data['sucu']      = $this->secu->getsucursal();
				$data['depto']     = '';
				$data['libro']     = 'S';
				$data['reduiva']   = 0;
				$data['rebamonto'] = 0;

				$mSQL = $this->db->insert_string('otin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

				$data=array();
				$data['tipo_doc'] = 'ND';
				$data['numero']   = $ndnumero;
				$data['codigo']   = $botrcod;
				$data['descrip']  = $botrdes;
				$data['transac']  = $do->get('transac');
				$data['usuario']  = $do->get('usuario');
				$data['estampa']  = $do->get('estampa');
				$data['hora']     = $do->get('hora');
				$data['cantidad'] = 1;
				$data['larga']    = 'DIFERENCIA EN CAMBIO '.$itdata['tipo'].$itdata['numero'];
					
				$data['precio']   = $itdata['monto'];
				$data['impuesto'] = $itdata['impuesto'];
				$data['importe']  = $itdata['monto']+$itdata['impuesto'];
	
				$mSQL = $this->db->insert_string('itotin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
					
				if($itdata['monadic']>0){
					$data['precio']   = $itdata['monadic'];
					$data['impuesto'] = $itdata['adicional'];
					$data['importe']  = $itdata['monadic']+$itdata['adicional'];

					$mSQL = $this->db->insert_string('itotin', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}

				if($itdata['monredu']>0){
					$data['precio']   = $itdata['monredu'];
					$data['impuesto'] = $itdata['educida'];
					$data['importe']  = $itdata['monredu']+$itdata['educida'];

					$mSQL = $this->db->insert_string('itotin', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}

				$data=array();
				$data['tipoccli'] = $ttipo_doc;
				$data['numccli']  = $do->get('numero');
				$data['cod_cli']  = $cliente;
				$data['tipo_doc'] = 'ND';
				$tran = $do->get('transac');
				$data['fecha']     = $this->datasis->dameval("SELECT fecha FROM smov where transac = $tran");
				
				$data['numero']   = $ndnumero;
				$data['abono']    = $itdata['monto'];

				// Graba cambio en cero cuando se cobra ND diferencia en cambio
				$data['cambio']   = 0.00;
				$data['monto']    = $itdata['monto'];
				$data['transac']  = $do->get('transac');
				$data['usuario']  = $do->get('usuario');
				$data['estampa']  = $do->get('estampa');
				$data['hora']     = $do->get('hora');
				$data['ppago']    = $data['reten'] = $data['mora'] = 0;

				$mSQL = $this->db->insert_string('itccli', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
			}
		}

		if ( $gestion > 0){
			$this->db->query('DELETE FROM itgecli WHERE idgecli='.$gestion);
			$this->db->query('UPDATE gecli SET status="C" WHERE id='.$gestion);
		}

		$numero = $do->get('numero');
		logusu('smov',"Cobro a cliente ${ttipo_doc} ${numero} CREADO, Cliente: ${cliente}, Monto: ${mmonto}, Transac ${transac}");
	}

	function _pre_ccli_update($do){
		return false;
	}

	function _pre_ccli_delete($do){
		return false;
	}

	//**************************************************************
	// Crea el anticipo y aplica a las facturas
	function angestion( $gestion ){
		if ($gestion <= 0){
			echo 'Numero de gestion errado ';
			return true;
		}

		$numero = trim($this->input->post('nume'));
		$fbanco = human_to_dbdate($this->input->post('fbanco'));
		
		$this->db->where('id',$gestion);
		$this->db->update('gecli', array('numero'=>$numero,'fbanco'=>$fbanco));

		$gecli   = $this->datasis->damereg( 'SELECT * FROM  gecli WHERE id='.$gestion);

		// Busca si esta repetido en banco
		$numero = str_pad($gecli['numero'], 12,'0', STR_PAD_LEFT);
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM bmov WHERE tipo_op="NC" AND codbanc="'.$gecli['codbanc'].'" AND numero="'.$numero.'"');
		if ($hay > 0){
			echo 'Numero repetido en bancos; por favor cambielo y vuela a intentar '.$numero;
			return true;
		}

		$mSQL = "
			SELECT a.*, d.cliente, b.fecha, b.monto, b.id idsmov 
			FROM itgecli a
			JOIN smov    b ON a.tipo_doc = b.tipo_doc AND a.numero = b.numero
			JOIN gecli   c ON a.idgecli = c.id 
			JOIN scli    d ON c.cliente = d.id
			WHERE a.idgecli=${gestion} AND b.cod_cli = d.cliente";

		$itgecli = $this->datasis->dameareg($mSQL);
		$scli    = $this->datasis->damereg( 'SELECT * FROM scli  WHERE id='.$gecli['cliente']);
		$preab   = $this->datasis->dameval('SELECT SUM(preabono) FROM itgecli WHERE idgecli='.$gestion);

		// Revisa si tiene otra factura para aplicar 
		$numan    = $this->datasis->fprox_numero('nancli');
		$transac  = $this->datasis->fprox_numero('ntransa');
		$ningreso = $this->datasis->fprox_numero('ningreso');
		$control  = $this->datasis->fprox_numero('nsmov');
		
		$preab = floatval($preab);
		// Crea el Anticipo
		$data = array(
			'cod_cli'  => $scli['cliente'],
			'nombre'   => $scli['nombre'],
			'dire1'    => $scli['dire11'],
			'dire2'    => $scli['dire12'],
			'tipo_doc' => 'AN',
			'numero'   => $numan,
			'fecha'    => $gecli['fbanco'],
			'monto'    => $gecli['monto'],
			'impuesto' => 0,
			'abonos'   => $preab,
			'vence'    => $gecli['fbanco'],
			'observa1' => 'Anticipo desde la gestion Nro. '.$gestion,
			'usuario'  => $this->session->userdata('usuario'),
			'estampa'  => date('Ymd'),
			'hora'     => date('H:i:s'), 
			'transac'  => $transac, 
			'vendedor' => $scli['vendedor'],
			'fecdoc'   => $gecli['fbanco'],
			'depto'    => '',
			'sucursal' => '',
			'control'  => $control,
			'ningreso' => $ningreso,
			'moneref'  => $this->datasis->dameval('SELECT moneda FROM mone WHERE omision="S" LIMIT 1')
		);
		$this->db->insert('smov',$data);

		// Crea el registro en bancos
		$banc = $this->datasis->damereg('SELECT * FROM banc WHERE codbanc='.$this->db->escape($gecli['codbanc']));
		$data=array();
		$data['codbanc']  = $gecli['codbanc'];
		$data['moneda']   = $banc['moneda'];
		$data['numcuent'] = $banc['numcuent'];
		$data['banco']    = $banc['banco'];
		$data['saldo']    = $banc['saldo']+$gecli['monto'];
		$data['tipo_op']  = 'NC';
		$data['numero']   = str_pad($gecli['numero'], 12,'0', STR_PAD_LEFT);
		$data['fecha']    = $gecli['fbanco'];
		$data['clipro']   = 'C';
		$data['codcp']    = $scli['cliente'];
		$data['nombre']   = $scli['nombre'];
		$data['monto']    = $gecli['monto'];
		$data['bruto']    = $gecli['monto'];
		$data['concepto'] = 'INGRESO POR ANTICIPO';
		$data['concep2']  = 'Anticipo de Cleinte';
		$data['status']   = 'P';
		$data['liable']   = 'S';
		$data['transac']  = $transac;
		$data['usuario']  = $this->session->userdata('usuario');
		$data['estampa']  = date('Ymd');
		$data['hora']     = date('H:i:s');
		$data['negreso']  = $ningreso;
		$data['anulado']  = 'N';
		$mSQL = $this->db->insert_string('bmov', $data);
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'angestion'); }

		$sfecha=str_replace( '-', '', $gecli['fbanco']);
		$this->datasis->actusal($gecli['codbanc'], $sfecha, $gecli['monto']);

		$data=array();
		$data['tipo_doc']  = 'AN';
		$data['numero']    = $numan;
		$data['tipo']      = 'NC';
		$data['monto']     = $gecli['monto'];
		$data['num_ref']   = $gecli['numero'];
		$data['clave']     = '';
		$data['fecha']     = $gecli['fbanco'];
		$data['banco']     = $gecli['codbanc'];
		$data['f_factura'] = $gecli['fbanco'];
		$data['cod_cli']   = $scli['cliente'];
		$data['vendedor']  = $scli['vendedor'];
		$data['cobrador']  = $scli['cobrador'];
		$data['cobro']     = $gecli['fbanco'];
		$data['transac']   = $transac;
		$data['usuario']   = $this->session->userdata('usuario');
		$data['estampa']   = date('Ymd');
		$data['hora']      = date('H:i:s');
		$data['moneda']    = $banc['moneda'];
		$mSQL = $this->db->insert_string('sfpa', $data);
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'angestion'); }


		// Por si hace falta el escript
/*
		#INSERT IGNORE INTO bmov (codbanc, moneda, numcuent, banco, saldo, tipo_op, numero, fecha, clipro, codcp, nombre, monto, bruto, concepto, concep2, status, liable, transac, usuario, estampa, hora, negreso, anulado)
		SELECT 
		b.codbanc, c.moneda, c.numcuent, c.banco, c.saldo, 'NC' tipo_op, LPAD(b.numero, 12,'0') numero, a.fecha, 
		'C' clipro, cod_cli codcp, a.nombre, a.monto, a.monto bruto, a.observa1 concepto, '' concep2, 'P' status,   
		'S' liable, a.transac, a.usuario, a.estampa, a.hora, a.ningreso negreso, 'N' anulado 
		FROM smov      a
		JOIN gecli     b ON b.id = MID(a.observa1,31,6) 
		JOIN banc      c ON b.codbanc = c.codbanc
		LEFT JOIN bmov d ON a.transac = d.transac
		WHERE a.tipo_doc = 'AN' AND a.fecha >= 20200101
		AND MID(observa1,1,25) = 'Anticipo desde la gestion' 
		AND d.codbanc IS NULL
		ORDER BY numero;

		INSERT INTO sfpa (tipo_doc,numero,tipo,monto,num_ref,clave,fecha,banco,f_factura,cod_cli,vendedor,cobrador,cobro,transac,usuario,estampa,hora,moneda)
		SELECT a.tipo_doc,a.numero, 'NC' tipo,a.monto,b.numero num_ref,'' clave,a.fecha,b.codbanc banco,a.fecha f_factura,a.cod_cli,'' vendedor,'01' cobrador,a.fecha cobro, a.transac, a.usuario, a.estampa, a.hora,'VES' moneda
		FROM smov      a
		JOIN bmov      b ON a.transac = b.transac
		LEFT JOIN sfpa d ON a.transac = d.transac 
		WHERE a.tipo_doc = 'AN' AND a.fecha >= 20200101
		AND MID(observa1,1,25) = 'Anticipo desde la gestion' 
		AND d.tipo_doc IS NULL
*/

		// Crea la aplicacion de anticipo
		$aplica = '';
		if ( count($itgecli) > 0 ){
			foreach( $itgecli AS $deta ){
				$aplica .= ' '.$deta['tipo_doc'].$deta['numero'].',';
			} 
			$aplica = substr($aplica,0,-1);

			$numero   = $this->datasis->fprox_numero('napan');
			$transac  = $this->datasis->fprox_numero('ntransa');
			$data = array(
				'numero'    => $numero,
				'fecha'     => $gecli['fbanco'],
				'tipo'      => 'C',
				'clipro'    => $scli['cliente'],
				'nombre'    => $scli['nombre'],
				'monto'     => $preab,
				'reinte'    => '',
				'observa1'  => 'APLICA AN'.$numan.' A '.$aplica,
				'transac'   => $transac,
				'estampa'   => date('Ymd'),
				'hora'      => date('H:i:s'),
				'usuario'   => $this->session->userdata('usuario')
			);
			$this->db->insert('apan',$data);

			// Actualiza itccli
			$data = array();
			$data['transac']  = $transac;
			$data['estampa']  = date('Ymd');
			$data['hora']     = date('H:i:s');
			$data['usuario']  = $this->session->userdata('usuario');
			$data['numccli']  = $numan;
			$data['tipoccli'] = 'AN';
			$data['cod_cli']  = $scli['cliente'];
			$data['ppago']=$data['reteiva']=$data['reten']=$data['cambio']=$data['mora']=0;

			foreach($itgecli as $apl){
				$data['fecha']    = $apl['fecha'];
				$data['numero']   = $apl['numero'];
				$data['tipo_doc'] = $apl['tipo_doc'];
				$data['monto']    = $apl['monto'];
				$data['abono']    = $apl['preabono'];
				$data['reteiva']  = '';
				$data['nroriva']  = '';
				$data['emiriva']  = '';
				$data['recriva']  = '';
	
				$this->db->insert('itccli', $data);
				$mSQL = 'UPDATE smov SET abonos=abonos+'.$data['abono'].' WHERE id='.$apl['idsmov'];
				$this->db->query($mSQL);
			}
		}
		$this->db->query('DELETE FROM itgecli WHERE idgecli='.$gestion);
		$this->db->query('UPDATE gecli SET status="C" WHERE id='.$gestion);
		echo 'Anticipo creado y las facturas fueron abonadas';
	}


	function chsfpatipo($val,$i){
		$tipo=$this->input->post('tipo_doc');
		if($tipo=='NC') {
			return true;
		}
		$this->validation->set_message('chsfpatipo', 'El campo %s es obligatorio');
		if(empty($val)){
			return false;
		}else{
			return true;
		}
	}

	function chfuturo($fecha){
		$fdoc=timestampFromInputDate($fecha);
		$fact=mktime();

		if($fdoc > $fact){
			$this->validation->set_message('chfuturo', 'No puede meter un efecto a futuro');
			return false;
		}
		return true;
	}

	function chnumrep($numero,$i,$func='chnumrep'){
		$codban = $this->input->post('banco_'.$i);
		$tipo   = $this->input->post('tipo_'.$i);
		$itmonto= round(floatval($this->input->post('itmonto_'.$i)),2);
		$cod_cli= $this->input->post('cod_cli');
		if(empty($tipo)) return true;

		if($tipo=='CH' || $tipo=='DE' || $tipo=='NC'){
			$dbcodban  = $this->db->escape($codban);
			$dbnumero  = $this->db->escape($numero);
			$dbcodban  = $this->db->escape($codban);
			$dbcod_cli = $this->db->escape($cod_cli);

			//$sql= "SELECT COUNT(*) AS cana FROM sfpa WHERE num_ref=${dbnumero} AND banco=${dbcodban} AND monto=${itmonto}";
			// El monto no es un parametro bueno mejor el cliente
			$sql  = "SELECT COUNT(*) AS cana FROM sfpa WHERE num_ref=${dbnumero} AND banco=${dbcodban} AND cod_cli=${dbcod_cli}";
			$cant = intval($this->datasis->dameval($sql));
			if($cant>0){
				$this->validation->set_message($func, 'Ya existe un pago en el sistema con el mismo numero y banco.');
				return false;
			}
		}
		return true;
	}

	function chtipo($val,$i,$func='chtipo'){
		$tipo = $this->input->post('tipo_'.$i);
		if(empty($tipo)) return true;
		$this->validation->set_message($func, 'El campo %s es obligatorio');
		if(empty($val) && ($tipo=='NC' || $tipo=='DP' || $tipo=='DE' || $tipo=='CH'))
			return false;
		else
			return true;
	}

	function chtipopago($val,$i){
		$numero = $this->input->post('num_ref_'.$i);
		$ver    = $this->chtipo($val,$i,'chtipopago');
		if($ver){
			$ver = $this->chnumrep($numero,$i,'chtipopago');
			if($ver){
				$ver = $this->chbmovrep('',$i,'chtipopago');
				return $ver;
			}
		}
		return false;
	}

	function chbmovrep($tipo,$i,$func='chbmovrep'){
		$tipo = $this->input->post('tipo_'.$i);
		if(empty($tipo)) return true;

		if($tipo=='NC' || $tipo=='DP' || $tipo=='DE'){
			$codban = $this->input->post('banco_'.$i);
			$numref = $this->input->post('num_ref_'.$i);
			$numero = str_pad(trim($numref), 12,'0', STR_PAD_LEFT);
			$numero = substr($numero,0,12);

			$dbtipo   = $this->db->escape($tipo);
			$dbnumero = $this->db->escape($numero);
			$dbcodban = $this->db->escape($codban);

			$mSQL = "SELECT COUNT(*) AS cana FROM bmov WHERE tipo_op=${dbtipo} AND numero=${dbnumero} AND codbanc=${dbcodban}";
			$cana = intval($this->datasis->dameval($mSQL));
			if($cana>0){
				$this->validation->set_message($func, 'Ya existe un movimiento en banco con las mismas caracteristicas dadas previamente registrado.');
				return false;
			}else{
				return true;
			}
		}else{
			return true;
		}
	}

	function chmontosfpa($monto){
		$tipo   = $this->input->post('tipo_doc');
		if($tipo=='NC'){
			return true;
		}
		if(empty($monto) || $monto==0){
			$this->validation->set_message('chmontosfpa', "El campo %s es obligatorio");
			return false;
		}
		return true;
	}

	function positivo($val,$i){
		$this->validation->set_message('positivo', 'El campo %s debe contener un valor positivo ');
		$val = floatval($val);
		if ( $val>=0 )
			return true;
		else {
			$tipo = $this->input->post('tipo_'.$i);
			return ($tipo == 'DX')? true : false;
		}
	}

	function chppago($monto,$i){
		$tipo   = $this->input->post('tipo_doc');
		$itmonto= floatval($this->input->post('abono_'.$i));
		if($tipo=='NC' && $monto>0){
			$this->validation->set_message('chppago', "No se puede hacer pronto pago cuando el tipo de documento es una nota de cr&eacute;dito");
			return false;
		}

		if($itmonto<=0 && floatval($monto)>0){
			$this->validation->set_message('chppago', "No se puede hacer pronto pago cuando a un efecto que no esta abonado.");
			return false;
		}
		return true;
	}

	function chcambio($monto,$i){
		$tipo   = $this->input->post('tipo_doc');
		$itmonto= floatval($this->input->post('abono_'.$i));
		if($tipo=='NC' && $monto>0){
			$this->validation->set_message('chcambio', "No se puede hacer una ND cuando el tipo de documento es una nota de cr&eacute;dito");
			return false;
		}

		if($itmonto<=0 && floatval($monto)>0){
			$this->validation->set_message('chcambio', "No se puede hacer una ND cuando a un efecto que no esta abonado.");
			return false;
		}
		return true;
	}

	//Obliga el campo segun el tipo
	function chobligatipo($val,$tipo){
		$tipo_doc = $this->input->post('tipo_doc');
		if($tipo_doc==$tipo && empty($val)){
			$this->validation->set_message('chobligatipo', "El campo %s es necesario cuando el tipo es ${tipo}");
			return false;
		}
		return true;
	}

	function chabono($monto,$i){
		$tipo   = $this->input->post('tipo_doc_'.$i);
		$ppago  = $this->input->post('ppago_'.$i);
		$numero = $this->input->post('numero_'.$i);
		$cod_cli= $this->input->post('cod_cli');
		$fecha  = human_to_dbdate($this->input->post('fecha_'.$i));
		if (!is_numeric($ppago)) $ppago = 0;

		$this->db->select(array('monto - abonos AS saldo'));
		$this->db->from('smov');
		$this->db->where('tipo_doc',$tipo);
		$this->db->where('numero'  ,$numero);
		$this->db->where('fecha'   ,$fecha);
		$this->db->where('cod_cli' ,$cod_cli);

		$query = $this->db->get();
		$row   = $query->row();

		if ($query->num_rows() == 0) return false;
		$saldo = $row->saldo;

		$monto = floatval($monto);
		$ppago = floatval($ppago);

		if(($monto+$ppago)<=$saldo){
			return true;
		}else{
			$this->validation->set_message('chabono', "No se le puede abonar al efecto $tipo-$numero un monto mayor al saldo");
			return false;
		}
	}
	// Fin cobro a clientes
	//******************************************************************


	//******************************************************************
	// Pre Cobro a clientes
	//
	function pccli($id_scli){
		$id_scli=intval($id_scli);
		$row = $this->datasis->damerow("SELECT cliente,nombre,rifci, cobrador, vendedor FROM scli WHERE id=${id_scli}");
		if(empty($row)){
			echo 'No se encontro el Cliente';
			return '';
		}
		$cliente     = trim($row['cliente']);
		$dbcliente   = $this->db->escape($cliente);
		$scli_nombre = trim($row['nombre']);
		$scli_rif    = trim($row['rifci']);
		$cobrador    = trim($row['cobrador']);
		$vendedor    = trim($row['vendedor']);

		$desde = $this->input->post('desde');
		$hasta = $this->input->post('hasta');

		$cajero=$this->secu->getcajero();
		if(empty($cajero)){
			$cajero=$this->input->post('cajero');
			if(empty($cajero)){
				echo 'El usuario debe tener registrado un cajero para poder usar este modulo';
				exit();
			}
		}

		$this->rapyd->load('dataobject','datadetails');
		$this->rapyd->uri->keep_persistence();

		$do = new DataObject('smov');

		$do->rel_one_to_many('itccli', 'itccli', array(
			'tipo_doc'=>'tipoccli',
			'numero'  =>'numccli',
			'cod_cli' =>'cod_cli',
			'transac' =>'transac',)
		);

		$edit = new DataDetails('Cobro a cliente', $do);
		$edit->on_save_redirect=false;
		$edit->back_url = site_url('finanzas/ccli/filteredgrid');

		$edit->pre_process('insert',  '_pre_pccli_insert');
		$edit->pre_process('update',  '_pre_pccli_update');
		$edit->pre_process('delete',  '_pre_pccli_delete');
		$edit->post_process('insert', '_post_pccli_insert');

		$edit->cod_cli = new hiddenField('Cliente','cod_cli');
		$edit->cod_cli->rule ='max_length[5]|trim';
		$edit->cod_cli->size =7;
		$edit->cod_cli->insertValue=$cliente;
		$edit->cod_cli->maxlength =5;

		$edit->cajero = new hiddenField('Cajero','cajero');
		$edit->cajero->rule ='existescaj';
		$edit->cajero->insertValue=$cajero;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='max_length[40]';
		$edit->nombre->size =42;
		$edit->nombre->maxlength =40;

		$edit->codigo = new  dropdownField('Motivo', 'codigo');
		$edit->codigo->option('','Seleccionar');
		$edit->codigo->options('SELECT TRIM(codigo) AS cod, nombre FROM botr WHERE tipo=\'C\' ORDER BY nombre');
		$edit->codigo->style='width:200px;';
		$edit->codigo->rule ='';

		$edit->vendedor = new  dropdownField ('Cobrador', 'vd');
		$edit->vendedor->option('','Seleccione cobrador');
		$edit->vendedor->options('SELECT TRIM(vendedor) AS vendedor, CONCAT(vendedor,\' \',nombre) nombre FROM vend WHERE tipo NOT IN ("V","I") ORDER BY vendedor');
		$edit->vendedor->style='width:200px;';
		$edit->vendedor->db_name='vendedor';
		if(!empty($cobrador))
			$edit->vendedor->insertValue=$cobrador;
		elseif(!empty($vendedor))
			$edit->vendedor->insertValue=$vendedor;
		else
			$edit->vendedor->insertValue=trim($this->secu->getvendedor());

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='max_length[8]';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecdoc = new dateonlyField('Fecha','fecdoc');
		$edit->fecdoc->db_name='fecha';
		$edit->fecdoc->size =10;
		$edit->fecdoc->maxlength =10;
		$edit->fecdoc->insertValue=date('Y-m-d');
		$edit->fecdoc->calendar = false;
		$edit->fecdoc->rule ='chfecha|chfechafut|required|callback_chcierre';

		$edit->monto = new inputField('Total','monto');
		$edit->monto->rule='max_length[17]|numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;
		$edit->monto->type='inputhidden';
		$edit->monto->insertValue ='0.00';

		$edit->servicio = new inputField('Pagado','servicio');
		$edit->servicio->rule='max_length[17]|numeric';
		$edit->servicio->css_class='inputnum';
		$edit->servicio->size =15;
		$edit->servicio->maxlength =17;
		$edit->servicio->insertValue ='0.00';

		$edit->observa1 = new  textareaField('Comentario o acuerdo hablado','observa1');
		$edit->observa1->cols = 70;
		$edit->observa1->rows = 2;
		$edit->observa1->style='width:100%;';

		$edit->descrip = new inputField('Banco del Cleinte','descrip');
		$edit->descrip->rule='max_length[30]';
		$edit->descrip->size =20;
		$edit->descrip->maxlength =30;

		$edit->banco = new dropdownField('Banco', 'banco');
		$edit->banco->option('','Ninguno');
		$edit->banco->options('
		SELECT codbanc,CONCAT_WS(" ",codbanc,TRIM(banco),numcuent) FROM banc
		WHERE tbanco <> "CAJ" ORDER BY codbanc');
		$edit->banco->style  ='width:200px;';

		$edit->num_op = new inputField('Nro Transaccion','num_op');
		$edit->num_op->rule      = 'max_length[12]';
		$edit->num_op->size      = 12;
		$edit->num_op->maxlength = 12;

		$edit->fecprox = new dateonlyField('Proximo Contacto','fecprox');
		$edit->fecprox->db_name   = 'fecprox';
		$edit->fecprox->size      = 10;
		$edit->fecprox->maxlength = 10;
		$edit->fecprox->calendar  = false;
		$edit->fecprox->rule      = 'chfecha';

		$edit->horaprox = new inputField('Hora','horaprox');
		$edit->horaprox->db_name   = 'horaprox';
		$edit->horaprox->size      = 6;
		$edit->horaprox->maxlength = 6;

		$edit->recorda = new inputField('Recordatorio','recorda');
		$edit->recorda->rule='max_length[100]';
		$edit->recorda->size =70;
		$edit->recorda->maxlength =100;

		$edit->usuario = new autoUpdateField('usuario' ,$this->secu->usuario(),$this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'    ,date('H:i:s'), date('H:i:s'));

		$ivas = $this->datasis->ivaplica();

		//**************************************************************
		//inicio detalle itccli
		//
		$i=0;
		$arr_ivas=$arr_parr=array();
		$edit->detail_expand_except('itccli');
		$sel=array('a.tipo_doc','a.numero','a.fecha','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.impuesto','a.reduiva','COALESCE(c.nfiscal,a.nfiscal) AS nfiscal','c.manual','a.reteiva','c.id AS sfacid','c.nromanual','a.preabono');
		$this->db->select($sel);
		$this->db->from('smov AS a');
		$this->db->join('sfac AS c','a.transac=c.transac AND a.numero=c.numero AND ((a.tipo_doc=\'FC\' AND c.tipo_doc=\'F\') OR (a.tipo_doc=\'NC\' AND c.tipo_doc=\'D\'))','left');
		$this->db->where('a.cod_cli',$cliente);
		$this->db->where('a.monto > a.abonos');
		$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
		$this->db->order_by('a.fecha');
		$query = $this->db->get();
		foreach($query->result() as $row){
			// Calcula el nuevo saldo considerando los preabonos
			$preabdo = $this->datasis->dameval('SELECT SUM(a.preabono) pab FROM itgecli a JOIN gecli b ON a.idgecli=b.id WHERE a.tipo_doc="'.$row->tipo_doc.'" AND a.numero="'.$row->numero.'" AND b.status="A"');
			//echo $preabdo; exit();
			if ( $row->saldo <= $preabdo ) continue;

			$row->montasa   = floatval($row->montasa);
			$row->monredu   = floatval($row->monredu);
			$row->monadic   = floatval($row->monadic);
			$row->tasa      = floatval($row->tasa);
			$row->reducida  = floatval($row->reducida);
			$row->sobretasa = floatval($row->sobretasa);
			$row->exento    = floatval($row->exento);
			$row->impuesto  = floatval($row->impuesto);
			$row->reduiva   = floatval($row->reduiva);
			$row->reteiva   = ($row->tipo_doc=='FC')? floatval($row->reteiva): 0;

			$arr_parr[$i]   = array(
				'saldonoret' => ($row->reteiva>0 && $row->saldo-$row->reteiva>0)? round($row->saldo-$row->reteiva,2): 0,
				'sfacid'     => intval($row->sfacid),
				'nromanual'  => trim($row->nromanual)
			);

			if($row->montasa+$row->monredu+$row->monadic+$row->tasa+$row->reducida+$row->sobretasa+$row->exento > 0){
				$arr_ivas[$i]=array(
					'montasa'  =>$row->montasa  ,
					'monredu'  =>$row->monredu  ,
					'monadic'  =>$row->monadic  ,
					'tasa'     =>$row->tasa     ,
					'reducida' =>$row->reducida ,
					'sobretasa'=>$row->sobretasa,
					'exento'   =>$row->exento,
					'reduiva'  =>$row->reduiva

				);
			}else{
				if($row->impuesto>0){
					$arr_ivas[$i]=array(
						'montasa'  =>$row->monto-$row->impuesto,
						'monredu'  =>0,
						'monadic'  =>0,
						'tasa'     =>$row->impuesto,
						'reducida' =>0,
						'sobretasa'=>0,
						'exento'   =>$row->exento,
						'reduiva'  =>$row->reduiva
					);
				}else{
					$arr_ivas[$i]=array(
						'montasa'  =>0,
						'monredu'  =>0,
						'monadic'  =>0,
						'tasa'     =>0,
						'reducida' =>0,
						'sobretasa'=>0,
						'exento'   =>$row->exento+$row->monto,
						'reduiva'  =>$row->reduiva
					);
				}
			}

			$obj='cod_cli_'.$i;
			$edit->$obj = new autoUpdateField('cod_cli',$cliente,$cliente);
			$edit->$obj->rel_id  = 'itccli';
			$edit->$obj->ind     = $i;

			$obj='tipo_doc_'.$i;
			$edit->$obj = new inputField('Tipo_doc',$obj);
			$edit->$obj->db_name='tipo_doc';
			$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='max_length[2]';
			$edit->$obj->insertValue=$row->tipo_doc;
			$edit->$obj->size =4;
			$edit->$obj->maxlength =2;
			$edit->$obj->ind       = $i;
			$edit->$obj->type='inputhidden';

			$obj='numero_'.$i;
			$edit->$obj = new inputField('Numero',$obj);
			$edit->$obj->db_name='numero';
			$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='max_length[8]';
			$edit->$obj->insertValue=$row->numero;
			$edit->$obj->size =10;
			$edit->$obj->maxlength =8;
			$edit->$obj->ind = $i;
			$edit->$obj->type='inputhidden';
			$edit->$obj->title=(!empty($row->nfiscal)? $row->nfiscal:'');

			$obj='fecha_'.$i;
			$edit->$obj = new dateonlyField('Fecha',$obj);
			$edit->$obj->db_name='fecha';
			$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='chfecha';
			$edit->$obj->insertValue=$row->fecha;
			$edit->$obj->size =10;
			$edit->$obj->maxlength =8;
			$edit->$obj->ind = $i;
			$edit->$obj->type='inputhidden';

			$obj='monto_'.$i;
			$edit->$obj = new inputField('Monto',$obj);
			$edit->$obj->db_name='monto';
			$edit->$obj->rel_id = 'itccli';
			$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			$edit->$obj->insertValue=$row->monto;
			$edit->$obj->maxlength =18;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';

			$obj='saldo_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($row->saldo-$preabdo));
			$edit->$obj->ind = $i;


	        $obj='abono_'.$i;
			$edit->$obj = new inputField('Abono',$obj);
			$edit->$obj->db_name      = 'abono';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chabono[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->insertValue  = 0; //round($row->preabono,2);
			$edit->$obj->onfocus      = 'itsaldo(this,'.round($row->saldo-$preabdo,2).');';

	        $obj='ppago_'.$i;
			$edit->$obj = new inputField('Pronto Pago',$obj);
			$edit->$obj->db_name      = 'ppago';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chppago[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->insertValue=$row->impuesto;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->onchange     = "itppago(this,'$i');";
			$edit->$obj->type='inputhidden';

	        $obj='impuesto_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($row->impuesto));
			$edit->$obj->ind = $i;

			$obj='itcambio_'.$i;
			$edit->$obj = new inputField('Dif.Cambio',$obj);
			$edit->$obj->db_name      = 'cambio';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chcambio[$i]";
			$edit->$obj->css_class    = ($row->tipo_doc=='HH')?'':'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style        = 'background-color:#D5F5E3';
			$edit->$obj->onkeyup      = 'totaliza();';
			$edit->$obj->onfocus      = 'itcambio(this);';

			$i++;
		}

		$edit->tipo_doc = new  dropdownField('Tipo doc.', 'tipo_doc');
		$edit->tipo_doc->option('AB','Abono');
		$edit->tipo_doc->option('AN','Anticipo');
		$edit->tipo_doc->insertValue='AB';
		$edit->tipo_doc->style='width:140px;';
		$edit->tipo_doc->onchange='chtipodoc()';
		$edit->tipo_doc->rule ='enum[AB,AN]|required';

		//**************************************************************
		// Fin de campos para detalle,inicio detalle2 sfpa
		//

		$edit->buttons('add_rel');
		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			$this->db->query("UPDATE smov SET monto = monto+cambio WHERE tipo_doc = 'AB'");
			echo json_encode($rt);
		}else{

			if($this->genesal){
				$conten['cana']  = $i;
				$conten['form']  = & $edit;
				$conten['title'] = "<div style='background:#EFEFEF;width:100%;text-align:center;font-size:12px;'><b>Cobro a cliente: (${cliente}) ${scli_nombre} ${scli_rif}</b></div>";
				$conten['json_ivas'] = json_encode($arr_ivas);
				$conten['arr_parr']  = $arr_parr;

				$data['content'] = $this->load->view('view_pccli.php', $conten);
			}else{
				if($edit->on_error()){
					$rt=array(
						'status' =>'B',
						'mensaje'=>preg_replace('/<[^>]*>/', '', $edit->error_string),
						'pk'     =>null,
					);
					echo json_encode($rt);
				}

				 if($edit->on_success()){
					$rt=array(
						'status' =>'A',
						'mensaje'=>'Registro guardado',
						'pk'     =>null,
					);
					echo json_encode($rt);
				}
			}
		}
	}

	function _pre_pccli_insert($do){
		$cliente  = $do->get('cod_cli');
		$estampa  = $do->get('estampa');
		$hora     = $do->get('hora');
		$usuario  = $do->get('usuario');
		$cod_cli  = $do->get('cod_cli');
		$tipo_doc = $do->get('tipo_doc');
		$fecha    = $this->input->post('fecdoc');
		$descrip  = trim($do->get('observa1'));
		$bancocli = $do->get('descrip');
		$codigo   = $do->get('codigo');
		$vendedor = $do->get('vendedor');
		$servicio = $do->get('servicio');
		$num_op   = $do->get('num_op');
		$tipo_doc = $do->get('tipo_doc');
		$banco    = $do->get('banco');

		// Aviso 
		$fecprox  = $this->input->post('fecprox');
		$horaprox = $this->input->post('horaprox');
		$recorda  = $this->input->post('recorda');

		$scli = $this->datasis->damerow('SELECT nombre,rifci,dire11,dire12, id FROM scli WHERE cliente='.$this->db->escape($cliente));
		if($scli==false){
			$do->error_message_ar['pre_ins']='Cliente no encontrado '.$cliente;
			return false;
		}

		if(empty($descrip)){
			$do->error_message_ar['pre_ins']='Debe indicar que hablo con el cliente';
			return false;
		}

		if ($servicio > 0){
			if(empty($banco)){
				$do->error_message_ar['pre_ins']='Debe indicar el banco donde depositaron';
				return false;
			}
			if(empty($num_op)){
				$do->error_message_ar['pre_ins']='Debe indicar el numero de transferencia';
				return false;
			}
			if(empty($bancocli)){
				$do->error_message_ar['pre_ins']='Debe indicar el banco del cliente';
				return false;
			}
		}

		$i = 0;
		while (array_key_exists('tipo_doc_'.$i, $_POST)){
			$i++;
		}
		$cana = $i;
		if ($cana <0) $cana = 0;

		$rel='itccli';
		$abono = 0;
		for($i = 0;$i < $cana; $i++){
			$ittipo   = $do->get_rel($rel, 'tipo_doc', $i);
			$itnumero = $do->get_rel($rel, 'numero'  , $i);
			$itaabono = $do->get_rel($rel, 'abono', $i);
			if(empty($itaabono) || $itaabono==0){
				//$do->rel_rm($rel,$i);
			} else {
				$abono += $itaabono;
			}
		}
		$servicio = round($servicio,2);
		$abono    = round($abono,2);
		if(round($servicio,2)<$abono){
			$do->error_message_ar['pre_ins']='El monto depositado no puede ser menor al monto abonado '.$servicio.' '.$abono;
			return false;
		}

		$mSQL = '
		SELECT count(*) FROM gecli 
		WHERE  cliente='.$scli['id'].' AND
		codbanc = "'.$banco.'" AND status <> "N" AND
		numero="'.$num_op.'" AND
		monto='.$abono.' AND fbanco='.$this->db->escape(substr(human_to_dbdate($fecha),0,10)).'
		';
		if($this->datasis->dameval($mSQL) <> 0){
			$do->error_message_ar['pre_ins']='Ya ese comentario fue ingresado';
			return false;
		}

		// Crea la entrada en gecli
		$data = array();
		$data['cliente']  = $scli['id'];
		$data['descrip']  = $descrip;
		$data['usuario']  = $this->session->userdata('usuario');
		$data['monto']    = $servicio;
		$data['codbanc']  = $banco;
		$data['numero']   = $num_op;
		$data['fbanco']    = human_to_dbdate($fecha);
		$data['bancocli'] = $bancocli;
		$data['status']   = 'A';
		$data['tipo_op']  = 'NC';

		$this->db->insert('gecli', $data);
		$idgest = $this->db->insert_id();
		$this->db->query('UPDATE scli SET fechag=NOW() WHERE cliente='.$this->db->escape($data['cliente']));

		$rel='itccli';
		$abono = 0;
		$aaa = '';
		for($i = 0;$i < $cana; $i++){
			$ittipo   = $_POST['tipo_doc_'.$i];
			$itnumero = $_POST['numero_'.$i];
			$itaabono = $_POST['abono_'.$i];
			$itabono = floatval($itaabono);
			$aaa .= ' num:'.$itnumero.' '.$itaabono.' ';
			if( $itabono>0){
				$this->db->where('tipo_doc', $ittipo);
				$this->db->where('numero',   $itnumero);
				$this->db->update('smov', array('preabono'=>$itabono, 'gestion'=>$idgest ));
				// Crea en el detalle
				$this->db->insert('itgecli',array('tipo_doc'=>$ittipo, 'numero'=>$itnumero, 'preabono'=>$itabono, 'idgecli'=>$idgest));
			}
		}

		// Coloca la alerta
		if(!empty($fecprox)){
			$data = array();
			$data['fecha']   = human_to_dbdate($fecprox);
			$data['hora']    = $horaprox;
			$data['mensaje'] = $recorda;
			$data['cod_cli'] = $cod_cli;
			$data['origen']  = 'A';
			$data['usuario'] = $this->session->userdata('usuario');
			$this->db->insert('ucale', $data);
		}

		$do->error_message_ar['pre_ins']= ' pre_EXITO Aviso: '.$fecprox;
		return false;
	}

	function _post_pccli_insert($do){
		return false;
	}

	function _pre_pccli_update($do){
		return false;
	}

	function _pre_pccli_delete($do){
		return false;
	}
	// Fin de pre cobro a clientes
	//******************************************************************

	//******************************************************************
	// Crea desde pre abono
	function creadpre(){
		$gestion = intval($this->input->post('gestion'));
		if ( $gestion==0){ 
			echo 'Nro de gestion errado';
			return;
		}
		$gecli = $this->datasis->damereg('SELECT * FROM gecli WHERE id='.$gestion);
		if (empty($gecli)){
			echo 'Nro de gestion no encontrada';
			return;
		}
		$scli = $this->datasis->damereg('SELECT * FROM scli WHERE id='.$gecli['cliente']);

		$cod_cli     = $scli['cliente'];
		$tipo_doc    = 'AB';
		$cajero      = $this->secu->getcajero();
		$fecdoc      = dbdate_to_human($gecli['fbanco']);
		$codigo	     = '';
		$vd	         = $this->secu->getvendedor();
		$sucursal    = '';	
		$depto	     = '';
		$monto	     = $gecli['monto'];
		$nroex       = '';	
		$observa1    = $gecli['descrip'];
		$observa2    = '';
		$tipo_0	     = 'DE';
		$sfpafecha_0 = dbdate_to_human($gecli['fbanco']);
		$num_ref_0	 = $gecli['numero'];
		$banco_0	 = $gecli['codbanc'];
		$itmonto_0	 = $monto;
		
		$con=$this->datasis->ivaplica($gecli['fbanco']);

		$ptasa	    = $con['tasa'];
		$montasa	= '';
		$tasa	    = '';
		$preducida	= $con['redutasa'];
		$monredu	= '';
		$reducida	= '';
		$padicional = $con['sobretasa'];
		$monadic	= '';
		$sobretasa	= '';
		$exento     = '';

		$_POST = array(
			'cod_cli'     => $cod_cli,
			'tipo_doc'    => $tipo_doc,
			'cajero'      => $cajero,
			'fecdoc'      => $fecdoc,
			'codigo'      => $codigo,
			'vd'          => $vd,
			'sucursal'    => $sucursal,
			'depto'       => $depto,
			'monto'	      => $monto,
			'nroex'       => $nroex,
			'observa1'    => $observa1,
			'observa2'    => $observa2,
			'tipo_0'      => $tipo_0,
			'sfpafecha_0' => $sfpafecha_0,
			'num_ref_0'   => $num_ref_0,
			'banco_0'     => $banco_0,
			'itmonto_0'   => $itmonto_0,
			'ptasa'       => $ptasa,
			'montasa'     => $montasa,
			'tasa'        => $tasa,
			'preducida'   => $preducida,
			'monredu'     => $monredu,
			'reducida'    => $reducida,
			'padicional'  => $padicional,
			'monadic'     => $monadic,
			'sobretasa'   => $sobretasa,
			'exento'      => $exento
		);

		$mSQL = 'SELECT tipo_doc, numero, fecha, monto, preabono FROM smov WHERE gestion='.$gestion;
		$query = $this->db->query($mSQL);
		$i = 0;
		$fact = array();
		if ($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$_POST['tipo_doc_'.$i] = $row->tipo_doc;
				$_POST['numero_'.$i]   = $row->numero;
				$_POST['fecha_'.$i]    = $row->fecha;
				$_POST['monto_'.$i]    = $row->monto;
				$_POST['abono_'.$i]    = $row->preabono;
				$_POST['ppago_'.$i]    = '';
				$i++;
			}
		}
		//print_r($_POST);
		$this->_url = $this->url.'ccli/'.$gecli['cliente'].'/insert';
                                //finanzas/smov/ccli/925/gfid/bfigidialghd/insert
                                //finanzas/smov/ccli/580/gfid/bfigidigcii/insert
		$this->genesal=false;
		//ob_start();
			$this->ccli($gecli['cliente']);
			//$rt=ob_get_contents();
		//@ob_end_clean();
		//echo $rt;
		/*
		$rt=json_decode($rt);
		if($rt->status =='B'){
			$error++;
			$errno=br().$rt->mensaje;
		}*/

		
	}

	function _exitescli($cliente){
		$dbscli= $this->db->escape($cliente);
		$mSQL  = "SELECT COUNT(*) AS cana FROM scli WHERE cliente=${dbscli}";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$row = $query->row();
			if( $row->cana>0) return true; else return false;
		}else{
			return false;
		}
	}

	function tabla(){
		$id  = $this->uri->segment($this->uri->total_segments());
		$dbid= $this->db->escape($id);

		$row = $this->datasis->damerow("SELECT cod_cli, tipo_doc, numero, estampa, transac FROM smov WHERE id=${dbid}");
		if(empty($row)){
			echo 'Registro no encontrado';
			return '';
		}

		$transac   = $row['transac'];
		$cod_cli   = $row['cod_cli'];
		$numero    = $row['numero'];
		$tipo_doc  = $row['tipo_doc'];
		$estampa   = $row['estampa'];

		if(empty($transac)){
			echo 'Movimiento sin transaccion.';
			return '';
		}

		$dbtipo_doc= $this->db->escape($tipo_doc);
		$dbnumero  = $this->db->escape($numero);
		$dbtiponum = $this->db->escape($tipo_doc.$numero);
		$dbestampa = $this->db->escape($estampa);
		$dbtransac = $this->db->escape($transac);
		$dbcod_cli = $this->db->escape($cod_cli);


		$td1  = "<td style='border-style:solid;border-width:1px;border-color:#78FFFF;' valign='top' align='center'>\n";
		$td1 .= "<table width='98%'>\n<caption style='background-color:#5E352B;color:#FFFFFF;font-style:bold'>";

		// Movimientos Relacionados en Proveedores SPRM
		$mSQL = "SELECT cod_prv, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos
			FROM sprm WHERE transac=${dbtransac} ORDER BY cod_prv ";
		$query = $this->db->query($mSQL);
		$salida = '<table width="100%"><tr>';
		$saldo  = 0;
		if($query->num_rows() > 0 ){
			$salida .= $td1;
			$salida .= 'Movimiento en Proveedores</caption>';
			$salida .= "<tr bgcolor='#E7E3E7'><td>Nombre</td><td>Tp</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td></tr>";
			foreach ($query->result_array() as $row){
				if ( $row['tipo_doc'] == 'FC' ) {
					$saldo = $row['monto']-$row['abonos'];
				}
				$salida .= '<tr>';
				$salida .= '<td>'.trim($row['cod_prv']).'-'.$row['nombre'].'</td>';
				$salida .= '<td>'.$row['tipo_doc'].'</td>';
				$salida .= '<td>'.$row['numero'].  '</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
			if ($saldo <> 0)
				$salida .= "<tr bgcolor='#d7c3c7'><td colspan='4' align='center'>Saldo : ".nformat($saldo).'</td></tr>';
			$salida .= '</table></td>';
		}

		// Movimientos Relacionados en SMOV
		$mSQL = "SELECT cod_cli, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos
			FROM smov WHERE transac=${dbtransac} AND id<>${dbid} ORDER BY cod_cli ";
		$query = $this->db->query($mSQL);
		$saldo = 0;
		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= 'Movimiento en Clientes</caption>';
			$salida .= "<tr bgcolor='#e7e3e7'><td>Nombre</td><td>Tp</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td></tr>";
			foreach ($query->result_array() as $row){
				if ( $row['tipo_doc'] == 'FC' ) {
					$saldo = $row['monto']-$row['abonos'];
				}
				$salida .= '<tr>';
				$salida .= '<td>'.$row['cod_cli'].'-'.$row['nombre'].'</td>';
				$salida .= '<td>'.$row['tipo_doc'].'</td>';
				$salida .= '<td>'.$row['numero'].  '</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '</table></td>';
		}

		//Retencion de IVA RIVC
		$mSQL = "
			SELECT b.periodo, b.nrocomp, a.reiva
			FROM itrivc a JOIN rivc b ON a.idrivc=b.id WHERE a.tipo_doc=IF('$tipo_doc'='FC','F','D') AND a.numero=${dbnumero} AND b.anulado<>'S'
			UNION ALL
			SELECT b.periodo, b.nrocomp, a.reiva
			FROM itrivc a JOIN rivc b ON a.idrivc=b.id WHERE a.transac=${dbtransac}";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= 'Retenciones de IVA</caption>';
			$salida .= "<tr bgcolor='#e7e3e7'><td>Per&iacute;odo</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</tr>";
			foreach ($query->result_array() as $row){
				$salida .= '<tr>';
				$salida .= '<td>'.$row['periodo'].'</td>';
				$salida .= '<td>'.$row['nrocomp'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['reiva']).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '</table></td>';
		}

		// Factura Relacionada SFAC
		if($tipo_doc <> 'FC'){
			$mSQL = "SELECT tipo_doc, numero, totalg FROM sfac a WHERE a.transac=${dbtransac}";
			$query = $this->db->query($mSQL);
			if ( $query->num_rows() > 0 ){
				$salida .= $td1;
				$salida .= 'Factura Relacionada</caption>';
				$salida .= "<tr bgcolor='#e7e3e7'><td>Tipo</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</tr>";
				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['tipo_doc'].'</td>';
					$salida .= '<td>'.$row['numero'].'</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['totalg']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table></td>';
			}
		}

		// Movimientos Relacionados ITCCLI
		$mSQL = "SELECT tipo_doc, numero, monto, abono FROM itccli WHERE transac=${dbtransac} AND estampa=${dbestampa}";
		$query = $this->db->query($mSQL);
		if($query->num_rows() == 0){
			$mSQL = "SELECT tipoccli tipo_doc, numccli numero, monto, abono FROM itccli WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} ";
			$query = $this->db->query($mSQL);
		}
		if($query->num_rows() == 0){
			$mSQL = "SELECT tipo_doc, numero, monto, abono FROM itccli WHERE tipoccli=${dbtipo_doc} AND numccli=${dbnumero} ";
			$query = $this->db->query($mSQL);
		}
		if($query->num_rows() > 0){
			$saldo = 0;
			$salida .= $td1;
			$salida .= 'Movimientos Relacionados</caption>';
			$salida .= "<tr bgcolor='#e7e3e7'><td>Tp</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td><td align='center'>Abono</td></tr>";
			foreach ($query->result_array() as $row){
				$saldo += $row['abono'];
				$salida .= '<tr>';
				$salida .= '<td>'.$row['tipo_doc'].'</td>';
				$salida .= '<td>'.$row['numero'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['abono']).'</td>';
				$salida .= '</tr>';
			}
			if ($saldo <> 0)
				$salida .= "<tr bgcolor='#d7c3c7'><td colspan='4' align='center'><b>Saldo : ".nformat($saldo). "</b></td></tr>";
			$salida .= '</table></td>';
		}

		// FORMA DE PAGO SFPA
		$mSQL = "SELECT CONCAT(a.tipo,' ', b.nombre) tipo, a.num_ref, a.banco, a.monto
			FROM sfpa a JOIN tarjeta b ON a.tipo=b.tipo WHERE a.transac=${dbtransac} AND a.monto<>0";
		$query = $this->db->query($mSQL);
		$codcli = 'XXXXXXXXXXXXXXXX';
		$saldo = 0;
		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= 'Formas de Pago</caption>';
			$salida .= "<tr bgcolor='#e7e3e7'><td>Forma de Pago</td><td align='center'>N&uacute;mero</td><td align='center'>Banco</td> <td align='center'>Monto</td></tr>";
			foreach ($query->result_array() as $row){
				$salida .= '<tr>';
				$salida .= '<td>'.$row['tipo'].'</td>';
				$salida .= '<td>'.$row['num_ref'].'</td>';
				$salida .= '<td>'.$row['banco'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '</table></td>';
		}

		// Prestamos PRMO
		$mSQL = "SELECT if(observa2='',observa1,observa2) observa, monto FROM prmo WHERE transac=${dbtransac} AND clipro=${dbcod_cli} AND monto<>0";
		$query = $this->db->query($mSQL);
		$saldo = 0;
		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= 'Prestamos</caption>';
			$salida .= "<tr bgcolor='#e7e3e7'><td>Observaci&oacute;n</td><td align='center'>Monto</td></tr>";
			foreach ($query->result_array() as $row){
				$salida .= '<tr>';
				$salida .= '<td>'.$row['observa'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '</table></td>';
		}

		//Cruce de Cuentas ITCRUC
		$mSQL = "
			SELECT b.tipo tipo, b.proveed codcp, MID(b.nombre,1,25) nombre, a.onumero, a.monto, b.numero, b.fecha
			FROM itcruc AS a JOIN cruc AS b ON a.numero=b.numero
			WHERE b.proveed=${dbcod_cli} AND b.transac=${dbtransac} AND a.onumero!=${dbtiponum}
			UNION ALL
			SELECT b.tipo tipo, b.cliente codcp, MID(b.nomcli,1,25) nombre, a.onumero, a.monto, b.numero, b.fecha
			FROM itcruc AS a JOIN cruc AS b ON a.numero=b.numero
			WHERE b.cliente=${dbcod_cli} AND b.transac=${dbtransac} ORDER BY onumero";
		$query = $this->db->query($mSQL);
		$saldo = 0;
		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= 'Cruce de Cuentas</caption>';
			$salida .= "<tr bgcolor='#e7e3e7'><td>Nombre</td><td>C&oacute;digo</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td></tr>";
			foreach ($query->result_array() as $row){
				$salida .= '<tr>';
				$salida .= '<td>('.trim($row['tipo']).') '.$row['nombre']."</td>";
				$salida .= '<td>'.$row['codcp'].'</td>';
				$salida .= '<td>'.$row['onumero'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '</table></td>';
		}

		//Cruces implicado
		$mSQL="SELECT e.numero,e.tipo, d.monto AS abono
			FROM `itcruc` AS d
			JOIN cruc AS e ON d.numero=e.numero
			WHERE e.tipo LIKE 'C%' AND e.proveed=${dbcod_cli} AND `d`.`onumero`= ${dbtiponum}
			UNION ALL
			SELECT e.numero,e.tipo, d.monto AS abono
			FROM `itcruc` AS d
			JOIN cruc AS e ON d.numero=e.numero
			WHERE e.tipo LIKE '%C' AND e.cliente=${dbcod_cli} AND `d`.`onumero`= ${dbtiponum}
			";
		$query = $this->db->query($mSQL);
		$saldo = 0;
		if($query->num_rows() > 0){
			$saldo = 0;
			$salida .= $td1;
			$salida .= 'Cruces implicado</caption>';
			$salida .= "<tr bgcolor='#e7e3e7'><td>Tp</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td></tr>";
			foreach ($query->result_array() as $row){
				$saldo += $row['abono'];
				$salida .= '<tr>';
				$salida .= '<td>'.$row['tipo'].'</td>';
				$salida .= '<td>'.$row['numero'].'</td>';
				$salida .= '<td align=\'right\'>'.nformat($row['abono']).'</td>';
				$salida .= '</tr>';
			}
			if ($saldo <> 0)
				$salida .= "<tr bgcolor='#d7c3c7'><td colspan='4' align='center'><b>Saldo : ".nformat($saldo). "</b></td></tr>";
			$salida .= '</table></td>';
		}
		echo $salida.'</tr></table>';
	}

	//******************************************************************
	//  Nota de credito a factura pagada
	//
	function ncfac(){
		$numero  = $this->uri->segment(4);
		$cod_cli = $nombre  = '';
		$monto   = $reduiva = $tasa = $reducida = $sobretasa  = $montasa = $monredu = $monadic = $exento = 0.00;

		if($numero && $numero!='insert'){
			$rowval = $this->datasis->damerow("SELECT transac, numero, cod_cli, nombre, totalg, reduiva, rebamonto,tasa,reducida,sobretasa,montasa,monredu,monadic, exento FROM sfac WHERE tipo_doc='F' AND numero=".$this->db->escape($numero));
			if(empty($rowval)) return;

			$transac   = $rowval['transac'];
			$numero    = $rowval['numero'];
			$cod_cli   = $rowval['cod_cli'];
			$nombre    = $rowval['nombre'];
			$monto     = $rowval['totalg'];
			$tasa      = $rowval['tasa'];
			$reducida  = $rowval['reducida'];
			$sobretasa = $rowval['sobretasa'];
			$montasa   = $rowval['montasa'];
			$monredu   = $rowval['monredu'];
			$monadic   = $rowval['monadic'];
			$exento    = $rowval['exento'];
			$reduiva   = intval($rowval['reduiva']);

			if($numero[0]=='_') return;
		}
		//exit('aqui '.$reduiva);
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");

			$("#num_ref").autocomplete({
				delay: 600,
				autoFocus: true,
				source: function( req, add){
					$.ajax({
						url:  "'.site_url('ajax/buscasfacdev').'",
						type: "POST",
						dataType: "json",
						data: {"q":req.term},
						success:
							function(data){
								var sugiere = [];
								if(data.length==0){
									$("#factura").val("");

									$("#nombre").val("");
									$("#nombre_val").text("");

									$("#cod_cli").val("");
									$("#cod_cli_val").text("");

									$("#sfacmonto").val("");
									$("#sfacmonto_val").text("");

								}else{
									$.each(data,
										function(i, val){
											sugiere.push( val );
										}
									);
									add(sugiere);
								}
							},
					})
				},
				minLength: 2,
				select: function( event, ui ) {
					$("#factura").attr("readonly", "readonly");
					$("#factura").val(ui.item.value);

					$("#nombre").val(ui.item.nombre);
					$("#nombre_val").text(ui.item.nombre);

					$("#cod_cli").val(ui.item.cod_cli);
					$("#cod_cli_val").text(ui.item.cod_cli);

					$("#sfacmonto").val(nformat(ui.item.totalg,2));
					$("#sfacmonto_val").text(nformat(ui.item.totalg,2));

					setTimeout(function() {  $("#factura").removeAttr("readonly"); }, 1500);
				}
			});
		});
		';

		$edit = new DataEdit('', 'smov');

		$edit->on_save_redirect=false;

		$edit->post_process('insert','_post_ncfac_insert');
		$edit->post_process('update','_post_ncfac_update');
		$edit->post_process('delete','_post_ncfac_delete');
		$edit->pre_process( 'insert', '_pre_ncfac_insert');
		$edit->pre_process( 'update', '_pre_ncfac_update');
		$edit->pre_process( 'delete', '_pre_ncfac_delete');

		$edit->num_ref = new inputField('Factura','num_ref');
		//$edit->num_ref->rule='required|existesfac';
		$edit->num_ref->type= 'inputhidden';
		$edit->num_ref->insertValue=$numero;
		$edit->num_ref->size =10;
		$edit->num_ref->maxlength =8;
		$edit->num_ref->group='Detalles de la factura afectada';

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		//$edit->cod_cli->rule='required|existescli';
		$edit->cod_cli->type = 'inputhidden';
		$edit->cod_cli->insertValue=$cod_cli;
		$edit->cod_cli->group='Detalles de la factura afectada';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule= '';
		$edit->nombre->type= 'inputhidden';
		$edit->nombre->in  = 'cod_cli';
		$edit->nombre->insertValue=$nombre;
		$edit->nombre->group='Detalles de la factura afectada';

		$edit->sfacmonto = new inputField('Monto de la factura','sfacmonto');
		$edit->sfacmonto->type = 'inputhidden';
		$edit->sfacmonto->insertValue=$monto;
		$edit->sfacmonto->showformat='decimal';
		$edit->sfacmonto->style='font-weight: bold;font-size: 1.2em';
		$edit->sfacmonto->group='Detalles de la factura afectada';

		$edit->monto = new inputField('Monto de la NC','monto');
		$edit->monto->rule='numeric|mayorcero|required';
		$edit->monto->css_class='inputnum';
		$edit->monto->type= 'inputhidden';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;

		$edit->codigo = new  dropdownField('Motivo', 'codigo');
		$edit->codigo->option('','Seleccionar');
		$edit->codigo->options('SELECT TRIM(codigo) AS cod, nombre FROM botr WHERE tipo=\'C\' ORDER BY nombre');
		$edit->codigo->style='width:280px;';
		$edit->codigo->rule ='required';

		$edit->observa1 = new inputField('Observaci&oacute;n','observa1');
		$edit->observa1->rule='required|trim|strtoupper';
		$edit->observa1->size =52;
		//$edit->observa1->maxlength =50;

		//$edit->observa2 = new inputField('Observa2','observa2');
		//$edit->observa2->rule='';
		//$edit->observa2->size =52;
		//$edit->observa2->maxlength =50;

		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$edit->reduiva = new inputField('Rebaja %','reduiva');
			$edit->reduiva->rule='numeric';
			$edit->reduiva->type='inputhidden';
			$edit->reduiva->insertValue=$reduiva;
			$edit->reduiva->showformat='integer';

			$edit->rebamonto = new inputField('Monto Rebaja','rebamonto');
			$edit->rebamonto->rule='numeric';
			$edit->rebamonto->type='inputhidden';
			$edit->rebamonto->insertValue='0';
			$edit->rebamonto->showformat='decimal';
		}


		$ivas = $this->datasis->ivaplica();
		$edit->ptasa = new inputField('','ptasa');
		$edit->ptasa->rule='numeric';
		$edit->ptasa->type='inputhidden';
		$edit->ptasa->insertValue=$ivas['tasa'];
		$edit->ptasa->showformat='decimal';

		$edit->preducida = new inputField('','preducida');
		$edit->preducida->rule='numeric';
		$edit->preducida->type='inputhidden';
		$edit->preducida->insertValue=$ivas['redutasa'];
		$edit->preducida->showformat='decimal';

		$edit->padicional = new inputField('','padicional');
		$edit->padicional->rule='numeric';
		$edit->padicional->type='inputhidden';
		$edit->padicional->insertValue=$ivas['sobretasa'];
		$edit->padicional->showformat='decimal';

		$edit->montasa = new inputField('Montasa','montasa');
		$edit->montasa->rule      ='max_length[17]|numeric|positive';
		$edit->montasa->css_class ='inputnum';
		$edit->montasa->size      =19;
		$edit->montasa->maxlength =17;
		$edit->montasa->rule='condi_required';

		$edit->monredu = new inputField('Monredu','monredu');
		$edit->monredu->rule      ='max_length[17]|numeric|positive';
		$edit->monredu->css_class ='inputnum';
		$edit->monredu->size      =19;
		$edit->monredu->maxlength =17;
		$edit->monredu->rule='condi_required';

		$edit->monadic = new inputField('Monadic','monadic');
		$edit->monadic->rule      ='max_length[17]|numeric|positive';
		$edit->monadic->css_class ='inputnum';
		$edit->monadic->size      =19;
		$edit->monadic->maxlength =17;
		$edit->monadic->rule='condi_required';

		$edit->tasa = new inputField('general','tasa');
		$edit->tasa->rule      ='max_length[17]|numeric';
		$edit->tasa->css_class ='inputnum';
		$edit->tasa->size      =12;
		$edit->tasa->maxlength =17;
		$edit->tasa->rule='condi_required|callback_chmontasa[G]';

		$edit->reducida = new inputField('reducida','reducida');
		$edit->reducida->rule      ='max_length[17]|numeric|positive';
		$edit->reducida->css_class ='inputnum';
		$edit->reducida->size      =12;
		$edit->reducida->maxlength =17;
		$edit->reducida->rule='condi_required|callback_chmontasa[R]';

		$edit->sobretasa = new inputField('adicional','sobretasa');
		$edit->sobretasa->rule      ='max_length[17]|numeric|positive';
		$edit->sobretasa->css_class ='inputnum';
		$edit->sobretasa->size      =12;
		$edit->sobretasa->maxlength =17;
		$edit->sobretasa->rule='condi_required|callback_chmontasa[A]|positive';

		$edit->exento = new inputField('Exento','exento');
		$edit->exento->rule      ='max_length[17]|numeric';
		$edit->exento->css_class ='inputnum';
		$edit->exento->size      =19;
		$edit->exento->maxlength =17;
		$edit->exento->rule='condi_required|positive';

		if($monadic<=0){
			$edit->monadic->readonly=true;
			$edit->sobretasa->readonly=true;
		}

		if($monredu<=0){
			$edit->monredu->readonly=true;
			$edit->reducida->readonly=true;
		}

		if($montasa<=0){
			$edit->montasa->readonly=true;
			$edit->tasa->readonly=true;
		}

		if($exento<=0){
			$edit->exento->readonly=true;
		}

		$edit->tipo_ref = new autoUpdateField('tipo_ref','F','F');
		$edit->tipo_doc = new autoUpdateField('tipo_doc' ,'NC', 'NC');
		$edit->usuario  = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa  = new autoUpdateField('estampa',date('Ymd'), date('Ymd'));
		$edit->hora     = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);

			echo json_encode($rt);
		}

		if($edit->on_error()){
			$rt=array(
				'status' =>'B',
				'mensaje'=>preg_replace('/<[^>]*>/', '', $edit->error_string),
				'pk'     =>null,
			);
			echo json_encode($rt);
			$act = false;
			return true;
		}

		if($edit->on_show()){
			$conten['form']      =& $edit;
			$conten['title']     = heading('Nota de cr&eacute;dito a factura pagada a proveedor');

			$this->load->view('view_ncccli', $conten);
		}


		/*if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			echo json_encode($rt);
		}else{
			echo $edit->output;
		}*/

	}

	function _post_ncfac_insert($do){
		$transac  = $do->get('transac');
		$cod_cli  = $do->get('cod_cli');
		$numero   = $do->get('numero');
		$monto    = $do->get('monto');
		logusu('smov',"Cobro a cliente NC ${numero} CREADA, Transac: ${transac}, Cliente: ${cod_cli}, Monto: ${monto}");
	}

	function _post_ncfac_update($do){
		$transac  = $do->get('transac');
		$cod_cli  = $do->get('cod_cli');
		$numero   = $do->get('numero');
		$monto    = $do->get('monto');
		logusu('smov',"Cobro a cliente NC ${numero} MODIFICADA, Transac: ${transac}, Cliente: ${cod_cli}, Monto: ${monto}");
	}

	function _post_ncfac_delete($do){
		$transac  = $do->get('transac');
		$cod_cli  = $do->get('cod_cli');
		$numero   = $do->get('numero');
		$monto    = $do->get('monto');
		logusu('smov',"Cobro a cliente NC ${numero} ELIMINADA, Transac: ${transac}, Cliente: ${cod_cli}, Monto: ${monto}");
	}

	function _pre_ncfac_insert($do){
		$factura  = $do->get('num_ref');
		$dbfactura= $this->db->escape($factura);
		$codigo   = $do->get('codigo');
		$fecha    = date('Y-m-d');
		$do->rm_get('sfacmonto');
		$do->set('fecha'   ,$fecha);
		$do->set('fecha_op',$fecha);

		$monto  = floatval($do->get('monto'));

		$mSQL= 'SELECT transac,cod_cli,nombre,direc,dire1,totalg,iva,exento,tasa,reducida,sobretasa,montasa,monredu,monadic,numero FROM sfac WHERE tipo_doc=\'F\' AND numero='.$dbfactura;
		$row = $this->datasis->damerow($mSQL);
		if(empty($row)){
			$do->error_message_ar['pre_ins']='Factura inexistente.';
			return false;
		}
		if($monto>floatval($row['totalg'])){
			$do->error_message_ar['pre_ins']='No puede  hacer una nota de credito por un monto mayor al de la factura '.nformat($monto);
			return false;
		}
		$do->set('cod_cli', $row['cod_cli']);
		$do->set('nombre' , $row['nombre']);
		$do->set('dire1'  , $row['direc']);
		$do->set('dire2'  , $row['dire1']);

		$exento    =floatval($row['exento']);
		$tasa      =floatval($row['tasa']);
		$reducida  =floatval($row['reducida']);
		$sobretasa =floatval($row['sobretasa']);
		$montasa   =floatval($row['montasa']);
		$monredu   =floatval($row['monredu']);
		$monadic   =floatval($row['monadic']);
		$iva       =floatval($row['iva']);
		$totalg    =floatval($row['totalg']);
		$ttransac  =$row['transac'];
		$dbttransac=$this->db->escape($ttransac);

		$saldo = $this->datasis->dameval('SELECT monto-abonos FROM smov WHERE tipo_doc=\'FC\' AND numero='.$dbfactura.' AND transac='.$dbttransac);
		$saldo = abs(floatval($saldo));
		if($saldo>0){
			$do->error_message_ar['pre_ins']='La factura seleccionada todavia tiene saldo disponible';
			return false;
		}
		$factor=$monto/$totalg;

		$do->set('abonos'   ,0);
		$do->set('vence'    ,$fecha);

		$ncexento    = $do->get('exento');
		$nctasa      = $do->get('tasa');
		$ncreducida  = $do->get('reducida');
		$ncsobretasa = $do->get('sobretasa');
		$ncmontasa   = $do->get('montasa');
		$ncmonredu   = $do->get('monredu');
		$ncmonadic   = $do->get('monadic');
		$do->set('impuesto' ,round($nctasa+$ncreducida+$ncsobretasa,2));

		if($ncexento   >$exento    ){ $do->error_message_ar['pre_ins']='El monto exento de la NC es mayor al facturado'; return false; }
		if($nctasa     >$tasa      ){ $do->error_message_ar['pre_ins']='El monto de la alicuota general de la NC es mayor al facturado'; return false; }
		if($ncreducida >$reducida  ){ $do->error_message_ar['pre_ins']='El monto de la alicuota reducida de la NC es mayor al facturado'; return false; }
		if($ncsobretasa>$sobretasa ){ $do->error_message_ar['pre_ins']='El monto de la alicuota adicional de la NC es mayor al facturado'; return false; }
		if($ncmontasa  >$montasa   ){ $do->error_message_ar['pre_ins']='El monto de la base imponible general de la NC es mayor al facturado'; return false; }
		if($ncmonredu  >$monredu   ){ $do->error_message_ar['pre_ins']='El monto de la base imponible reducida de la NC es mayor al facturado'; return false; }
		if($ncmonadic  >$monadic   ){ $do->error_message_ar['pre_ins']='El monto de la base imponible adicional de la NC es mayor al facturado'; return false; }

		/*
		$do->set('exento'   ,round($factor*$exento   ,2));
		$do->set('tasa'     ,round($factor*$tasa     ,2));
		$do->set('reducida' ,round($factor*$reducida ,2));
		$do->set('sobretasa',round($factor*$sobretasa,2));
		$do->set('montasa'  ,round($factor*$montasa  ,2));
		$do->set('monredu'  ,round($factor*$monredu  ,2));
		$do->set('monadic'  ,round($factor*$monadic  ,2));
		$do->set('impuesto' ,round($factor*$iva      ,2));
		*/

		$reduiva   = floatval($do->get('reduiva'));
		$rebamonto = round($ncmontasa*$reduiva/100,2);

		$transac  = $this->datasis->fprox_numero('ntransa');
		$control  = $this->datasis->fprox_numero('nsmov');
		$mnumnc   = $this->datasis->fprox_numero('nccli');
		$ningreso = $this->datasis->fprox_numero('ningreso');
		$do->set('transac' , $transac);
		$do->set('numero'  , $mnumnc);
		$do->set('vence'   , $fecha);
		$do->set('control' , $control);
		$do->set('ningreso', $ningreso);
		$do->set('ppago'   , 0);
		$do->set('reten'   , 0);
		$do->set('mora'    , 0);

		$dbcodigo = $this->db->escape($codigo);
		$do->set('descrip' ,$this->datasis->dameval("SELECT TRIM(nombre) AS val FROM botr WHERE codigo=${dbcodigo}"));

		return true;
	}

	function _pre_ncfac_update($do){
		$do->error_message_ar['pre_upd']='No es permitido modificar el registro';
		return false;
	}

	function _pre_ncfac_delete($do){
		$do->error_message_ar['pre_del']='';
		return false;
	}
	//*********************************
	//Fin Nota de credito a factura pagada
	//*********************************

	// IMPRIME LAS NC
	function dataprint($st,$uid){
		$this->rapyd->load('dataedit');

		$sfacforma=$this->datasis->traevalor('FORMATOSFAC');
		if(empty($sfacforma)) $sfacforma='descargar';

		$multiforma=$this->datasis->traevalor('MULTIFORMATO','Da la posibilidad de que el usuario elija PDF o TXT al momento de imprimri una factura,si es S su valor FORMATOSFAC es irrelevante.');

		$url=site_url('formatos/'.$sfacforma.'/CCLINC/'.$uid);
		$edit = new DataEdit('Imprimir Nota de Cr&eacute;dito', 'smov');
		//$id=$edit->get_from_dataobjetct('id');

		$edit->back_url = site_url('ajax/reccierraventana/N');

		$edit->back_save   = true;
		$edit->back_delete = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;
		//$edit->on_save_redirect   = false;

		$edit->post_process('update','_post_print_update');
		$edit->pre_process( 'insert','_pre_print_insert');
		$edit->pre_process( 'delete','_pre_print_delete');

		//$edit->container = new containerField('impresion','La descarga se realizara en algunos segundos, en caso de no hacerlo haga click '.anchor('formatos/'.$sfacforma.'/CCLINC/'.$uid,'aqui'));

		if($multiforma != 'S')
			$edit->container = new containerField('impresion','La descarga se realizara en algunos segundos, en caso de no hacerlo haga click '.anchor('formatos/'.$sfacforma.'/CCLINC/'.$uid,'aqui'));
		else
			$edit->container = new containerField('impresion','Elija el formato: '.anchor('formatos/'.$sfacforma.'/OTINND/'.$uid,'PDF').' '.anchor('formatos/descargartxt/CCLINC/'.$uid,'TXT'));


		$edit->tipo_doc = new inputField('Nota de Cr&eacute;dito','tipo_doc');
		$edit->tipo_doc->mode='autohide';

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->mode='autohide';
		$edit->numero->in='tipo_doc';

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->mode = 'autohide';

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->mode='autohide';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->mode='autohide';
		$edit->nombre->in='cod_cli';

		//$edit->rifci = new inputField('Rif/Ci','rifci');
		//$edit->rifci->mode='autohide';

		$edit->nfiscal = new inputField('Nro. Control','nfiscal');
		$edit->nfiscal->rule='max_length[15]|strtoupper|required';
		$edit->nfiscal->size=16;
		$edit->nfiscal->maxlength =15;

		$chkval   = false;
		$mmsj     = 'Dato sugerido por el sistema, no esta guardado';
		$tipo     = $edit->get_from_dataobjetct('tipo_doc');
		$dbtipo   = $this->db->escape($tipo);
		$dbcajero = $this->db->escape($edit->get_from_dataobjetct('cajero'));
		$numfis   = trim($edit->get_from_dataobjetct('nfiscal'));
		$fiscal=$this->datasis->traevalor('IMPFISCAL','Indica si se usa o no impresoras fiscales, esto activa opcion para cierre X y Z');
		if($fiscal=='S'){
			if(empty($numfis)){
				$num = $this->datasis->dameval("SELECT MAX(nfiscal) FROM sfac WHERE cajero=${dbcajero} AND tipo_doc=${dbtipo} AND MID(numero,1,1)!='_'");
				if($tipo=='NC'){
					$nums = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM smov WHERE tipo_doc IN ('NC') AND fecha=CURDATE() AND nfiscal IS NOT NULL"));
					if($nums>$num){
						$num=$nums;
					}
				}
				if(!empty($num)){
					$nn       = $num+1;
					$edit->nfiscal->updateValue=str_pad($nn,8,'0',STR_PAD_LEFT);
					$edit->nfiscal->style = 'background-color:#FFDD00';
				}
			}

			$edit->maqfiscal = new inputField('Serial m&aacute;quina f&iacute;scal','maqfiscal');
			$edit->maqfiscal->rule='max_length[15]|strtoupper|required';
			$edit->maqfiscal->size =16;
			$edit->maqfiscal->maxlength =15;

			$smaqfiscal=trim($edit->get_from_dataobjetct('maqfiscal'));
			if(empty($smaqfiscal)){
				$maqfiscal=trim($this->datasis->dameval("SELECT maqfiscal FROM sfac WHERE cajero=${dbcajero} AND tipo_doc=${dbtipo} AND MID(numero,1,1)!='_' ORDER BY id DESC LIMIT 1"));
				if(!empty($smaqfiscal)){
					$edit->maqfiscal->updateValue=trim($maqfiscal);
					$edit->maqfiscal->style = 'background-color:#FFDD00';
					$edit->maqfiscal->title = $mmsj;
					$chkval = true;
				}
			}

		}else{
			if(empty($numfis)){

				$numf = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM sfac WHERE cajero=${dbcajero} AND tipo_doc<>'X' AND MID(numero,1,1)!='_' AND fecha=CURDATE()"));
				$nums = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM smov WHERE tipo_doc IN ('NC','FC') AND fecha=CURDATE() AND nfiscal IS NOT NULL"));
				if($numf>$nums){
					$num=$numf;
				}else{
					$num=$nums;
				}

				if(!empty($num)){
					$arr_num  = explode('-',$num);
					$last     = count($arr_num)-1;
					if($last>=0){
						if(is_numeric($arr_num[$last])){
							$long = strlen($arr_num[$last]);
							$arr_num[$last] = $arr_num[$last]+1;
							$arr_num[$last] = str_pad($arr_num[$last],$long,'0',STR_PAD_LEFT);
							$nn = implode('-',$arr_num);
							$edit->nfiscal->updateValue=$nn;
							$edit->nfiscal->style = 'background-color:#FFDD00';
							$edit->nfiscal->title = $mmsj;
							$chkval = true;
						}
					}
				}
			}

		}

		$total   = $edit->get_from_dataobjetct('monto');
		$edit->totalg = new freeField('<b>Monto total</b>','monto','<b id="vh_monto" style="font-size:2em">'.nformat($total).'</b>');

		$edit->buttons('save');
		$edit->build();

		if($st=='modify' && $multiforma <> 'S'){
			$script= '<script type="text/javascript" >
			$(function() {
				setTimeout(\'window.location="'.$url.'"\',100);
			});
			</script>';
		}else{
			$script='';
		}

		$data['content'] = $edit->output;
		$data['head']    = $this->rapyd->get_head();
		$data['script']  = script('jquery.js');
		$data['script'] .= script('plugins/jquery.numeric.pack.js');
		$data['script'] .= script('plugins/jquery.floatnumber.js');
		$data['script'] .= $script;
		$data['title']   = '';
		$this->load->view('view_ventanas_sola', $data);
	}


	// IMPRIME LOS AB
	function dataprintab($st,$uid){
		$this->rapyd->load('dataedit');

		$sfacforma=$this->datasis->traevalor('FORMATOSFAC');
		if(empty($sfacforma)) $sfacforma='descargar';

		$multiforma=$this->datasis->traevalor('MULTIFORMATO','Da la posibilidad de que el usuario elija PDF o TXT al momento de imprimri una factura,si es S su valor FORMATOSFAC es irrelevante.');

		$url=site_url('formatos/'.$sfacforma.'/CCLIAB/'.$uid);
		$edit = new DataEdit('Imprimir Abono', 'smov');

		$edit->back_url = site_url('ajax/reccierraventana/N');

		$edit->back_save   = true;
		$edit->back_delete = true;
		$edit->back_cancel = true;
		$edit->back_cancel_save   = true;
		$edit->back_cancel_delete = true;
		//$edit->on_save_redirect   = false;

/*
		$edit->post_process('update','_post_print_update');
		$edit->pre_process( 'insert','_pre_print_insert');
		$edit->pre_process( 'delete','_pre_print_delete');
*/
		//$edit->container = new containerField('impresion','La descarga se realizara en algunos segundos, en caso de no hacerlo haga click '.anchor('formatos/'.$sfacforma.'/CCLINC/'.$uid,'aqui'));

		if($multiforma != 'S')
			$edit->container = new containerField('impresion','La descarga se realizara en algunos segundos, en caso de no hacerlo haga click '.anchor('formatos/'.$sfacforma.'/CCLIAB/'.$uid,'aqui'));
		else
			$edit->container = new containerField('impresion','Elija el formato: '.anchor('formatos/'.$sfacforma.'/CCLIAB/'.$uid,'PDF').' '.anchor('formatos/descargartxt/CCLIAB/'.$uid,'TXT'));

/*
		$edit->tipo_doc = new inputField('Nota de Cr&eacute;dito','tipo_doc');
		$edit->tipo_doc->mode='autohide';

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->mode='autohide';
		$edit->numero->in='tipo_doc';

		$edit->fecha = new dateField('Fecha','fecha');
		$edit->fecha->mode = 'autohide';

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->mode='autohide';

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->mode='autohide';
		$edit->nombre->in='cod_cli';

		//$edit->rifci = new inputField('Rif/Ci','rifci');
		//$edit->rifci->mode='autohide';

		$edit->nfiscal = new inputField('Nro. Control','nfiscal');
		$edit->nfiscal->rule='max_length[15]|strtoupper|required';
		$edit->nfiscal->size=16;
		$edit->nfiscal->maxlength =15;

		$chkval   = false;
		$mmsj     = 'Dato sugerido por el sistema, no esta guardado';
		$tipo     = $edit->get_from_dataobjetct('tipo_doc');
		$dbtipo   = $this->db->escape($tipo);
		$dbcajero = $this->db->escape($edit->get_from_dataobjetct('cajero'));
		$numfis   = trim($edit->get_from_dataobjetct('nfiscal'));
		$fiscal=$this->datasis->traevalor('IMPFISCAL','Indica si se usa o no impresoras fiscales, esto activa opcion para cierre X y Z');
		if($fiscal=='S'){
			if(empty($numfis)){
				$num = $this->datasis->dameval("SELECT MAX(nfiscal) FROM sfac WHERE cajero=${dbcajero} AND tipo_doc=${dbtipo} AND MID(numero,1,1)!='_'");
				if($tipo=='NC'){
					$nums = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM smov WHERE tipo_doc IN ('NC') AND fecha=CURDATE() AND nfiscal IS NOT NULL"));
					if($nums>$num){
						$num=$nums;
					}
				}
				if(!empty($num)){
					$nn       = $num+1;
					$edit->nfiscal->updateValue=str_pad($nn,8,'0',STR_PAD_LEFT);
					$edit->nfiscal->style = 'background-color:#FFDD00';
				}
			}

			$edit->maqfiscal = new inputField('Serial m&aacute;quina f&iacute;scal','maqfiscal');
			$edit->maqfiscal->rule='max_length[15]|strtoupper|required';
			$edit->maqfiscal->size =16;
			$edit->maqfiscal->maxlength =15;

			$smaqfiscal=trim($edit->get_from_dataobjetct('maqfiscal'));
			if(empty($smaqfiscal)){
				$maqfiscal=trim($this->datasis->dameval("SELECT maqfiscal FROM sfac WHERE cajero=${dbcajero} AND tipo_doc=${dbtipo} AND MID(numero,1,1)!='_' ORDER BY id DESC LIMIT 1"));
				if(!empty($smaqfiscal)){
					$edit->maqfiscal->updateValue=trim($maqfiscal);
					$edit->maqfiscal->style = 'background-color:#FFDD00';
					$edit->maqfiscal->title = $mmsj;
					$chkval = true;
				}
			}

		}else{
			if(empty($numfis)){

				$numf = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM sfac WHERE cajero=${dbcajero} AND tipo_doc<>'X' AND MID(numero,1,1)!='_' AND fecha=CURDATE()"));
				$nums = trim($this->datasis->dameval("SELECT MAX(nfiscal) AS nf FROM smov WHERE tipo_doc IN ('NC','FC') AND fecha=CURDATE() AND nfiscal IS NOT NULL"));
				if($numf>$nums){
					$num=$numf;
				}else{
					$num=$nums;
				}

				if(!empty($num)){
					$arr_num  = explode('-',$num);
					$last     = count($arr_num)-1;
					if($last>=0){
						if(is_numeric($arr_num[$last])){
							$long = strlen($arr_num[$last]);
							$arr_num[$last] = $arr_num[$last]+1;
							$arr_num[$last] = str_pad($arr_num[$last],$long,'0',STR_PAD_LEFT);
							$nn = implode('-',$arr_num);
							$edit->nfiscal->updateValue=$nn;
							$edit->nfiscal->style = 'background-color:#FFDD00';
							$edit->nfiscal->title = $mmsj;
							$chkval = true;
						}
					}
				}
			}

		}
*/
		$total   = $edit->get_from_dataobjetct('monto');
		$edit->totalg = new freeField('<b>Monto total</b>','monto','<b id="vh_monto" style="font-size:2em">'.nformat($total).'</b>');

		$edit->buttons('save');
		$edit->build();

		if($st=='modify' && $multiforma <> 'S'){
			$script= '<script type="text/javascript" >
			$(function() {
				setTimeout(\'window.location="'.$url.'"\',100);
			});
			</script>';
		}else{
			$script='';
		}

		$data['content'] = $edit->output;
		$data['head']    = $this->rapyd->get_head();
		$data['script']  = script('jquery.js');
		$data['script'] .= script('plugins/jquery.numeric.pack.js');
		$data['script'] .= script('plugins/jquery.floatnumber.js');
		$data['script'] .= $script;
		$data['title']   = '';
		$this->load->view('view_ventanas_sola', $data);
	}



	//******************************************************************
	// Cobro del reparto
	//
	function cobrorep($id){
		$id=intval($id);
		if($id<=0) return false;
		$tipo     = $this->datasis->dameval("SELECT tipo FROM reparto WHERE id=${id}");
		if($tipo != 'F' && $tipo != 'C' && $tipo != 'E'){ echo 'Reparto no se puede cobrar con tipo '.$tipo; return false; }

		$this->rapyd->load('dataform');

		$edit = new DataForm($this->url.'cobrorep/'.$id.'/insert');

		$edit->monto = new inputField('Monto total recibido','monto');
		$edit->monto->rule = 'required|numeric';
		$edit->monto->type = 'inputhidden';
		$edit->monto->insertValue='0.0';
		$edit->monto->css_class='inputnum';

		$edit->build_form();

		if($edit->on_success()){
			$errno='';
			$sfacfentre=$this->datasis->traevalor('SFACFENTRE');
			$itpago=$this->input->post('itpago');
			if(is_array($itpago)){
				$error=0;
				foreach($itpago as $itid=>$repcob){
					$itid=intval($itid);
					if($repcob=='EF' || $repcob=='CH' || $repcob=='MI' || $repcob=='FP'){
						$dbrepcob=$this->db->escape($repcob);
						if($itid>0){
							$sql="SELECT a.repcob, c.id AS idcli,a.cod_cli,b.numero,b.tipo_doc,b.fecha,b.monto-b.abonos AS saldo,b.monto
								FROM sfac AS a
								JOIN smov AS b ON a.transac=b.transac AND a.numero=b.numero
								JOIN scli AS c ON a.cod_cli=c.cliente
								WHERE a.id=${itid}";
							$row=$this->datasis->damerow($sql);
							if(empty($row)) continue;

							if($row['repcob']!=$repcob){
								$mSQL="UPDATE sfac SET repcob=${dbrepcob}, entregado = NOW() WHERE id=${itid}";
								$ban=$this->db->simple_query($mSQL);
								if(!$ban){ $error++; }

								if($sfacfentre== 'S'){
									$mSQL = "UPDATE smov a
									JOIN sfac b ON a.transac = b.transac AND a.numero = b.numero AND a.tipo_doc = 'FC' AND b.tipo_doc='F'
									SET a.vence = COALESCE(DATE_ADD(b.entregado, INTERVAL DATEDIFF(b.vence, b.fecha) DAY), b.vence)
									WHERE a.monto<>a.abonos AND b.entregado IS NOT NULL AND b.id=${itid}";
									$ban=$this->db->simple_query($mSQL);
									if(!$ban){ $error++; }
								}
							}

							if($repcob=='EF'){
								$chofer=trim($this->datasis->dameval("SELECT b.nombre FROM reparto AS a JOIN chofer AS b ON b.codigo=a.chofer WHERE a.id=${id}"));

								$_POST = array(
									'cod_cli'     => $row['cod_cli'],
									'tipo_doc'    => 'AB',
									'codigo'      => '',
									'vd'          => '',
									'fecdoc'      => dbdate_to_human(date('y-m-d')),
									'tipo_doc_0'  => $row['tipo_doc'],
									'numero_0'    => $row['numero'],
									'fecha_0'     => dbdate_to_human(date($row['fecha'])),
									'monto_0'     => $row['monto'],
									'abono_0'     => $row['saldo'],
									'ppago_0'     => '',
									'monto'       => $row['saldo'],
									'nroex'       => '',
									'tipo_0'      => 'EF',
									'sfpafecha_0' => '',
									'num_ref_0'   => '',
									'banco_0'     => '',
									'itmonto_0'   => $row['saldo'],
									'observa1'    => 'PAGA '.$row['tipo_doc'].$row['numero'].' DESDE REPARTO '.$id.' ',
									'observa2'    => 'CHOFER '.$chofer
								);
								$this->genesal=false;
								ob_start();
									$this->ccli($row['idcli']);
									$rt=ob_get_contents();
								@ob_end_clean();
								$rt=json_decode($rt);
								if($rt->status =='B'){
									$error++;
									$errno=br().$rt->mensaje;
								}
							}

						}
					}
				}
				if($error>0){
					$rt=array(
						'status' =>'B',
						'mensaje'=>'Problemas guardado '.$errno,
						'pk'     =>null
					);
				}else{
					$rt=array(
						'status' =>'A',
						'mensaje'=>'Cambio exitoso',
						'pk'     =>null
					);
				}

			}else{
				$rt=array(
					'status' =>'B',
					'mensaje'=>'No hubo cambios',
					'pk'     =>null
				);
			}
			echo json_encode($rt);
		}

		if($edit->on_error()){
			$rt=array(
				'status' =>'B',
				'mensaje'=>preg_replace('/<[^>]*>/', '', $edit->error_string),
				'pk'     =>null,
			);
			echo json_encode($rt);
			$act = false;
			return true;
		}

		if($edit->on_show()){
			$conten['id']   =  $id;
			$conten['form'] =& $edit;
			$this->load->view('view_repartocobro', $conten);
		}
	}

	//******************************************************************
	// Para Inmobiliaras
	//
	function recoinmob( $id = 0){
		if ( $id == 0){
			echo 'ID malo '.$id;
			return;
		}

		$dbid = $this->db->escape($id);
		$transac = $this->datasis->dameval('SELECT transac FROM smov WHERE tipo_doc="AB" AND id='.$dbid);
		if($transac<1){
			echo 'Transaccion mala '.$transac;
			return;
		}
		$dbtransac = $this->db->escape($transac);

		// Ver si ya genero
		$mSQL = "SELECT COUNT(*) AS val FROM bmov WHERE tipo_op='NC' AND MID(codbanc,1,1)='F' AND transac=".$dbtransac;
		$cuanto = $this->datasis->dameval($mSQL);
		if ( $cuanto <> 0 ) {
			echo 'Ya genero ';
			return;
		}

		$mSQL = "SELECT numero FROM itccli WHERE tipo_doc='ND' AND MID(numero,1,2)='RC' AND transac=".$dbtransac;
		$itccli = $this->db->query($mSQL);
		if ($itccli->num_rows() > 0){
			$smov     = $this->datasis->damereg("SELECT * FROM smov WHERE id=".$dbid);
			$estampa  = $smov['estampa'];
			$hora     = $smov['hora'];
			$transac  = $smov['transac'];
			$usuario  = $smov['usuario'];
			$fecha    = $smov['fecha'];
			$numero   = $smov['numero'];

			foreach( $itccli->result() as  $row ) {
				$dbnumero = $this->db->escape($row->numero);
				$numref   =  '00'.substr($row->numero,2,6);  //$this->datasis->dameval('SELECT num_ref FROM smov WHERE tipo_doc="ND" AND numero='.$dbnumero);
				$dbnumref = $this->db->escape($numref);

				$an = intval($this->datasis->dameval('SELECT COUNT(*) AS v FROM edrec WHERE numero='.$dbnumref));
				if ( $an > 0 ){
					$anomes = $this->datasis->dameval('SELECT anomes FROM edrec WHERE numero='.$dbnumref);
					$mSQL = "SELECT * FROM editrec WHERE tipo='FO' AND numero=".$dbnumref;
					$editr = $this->db->query($mSQL);
					if ($editr->num_rows() > 0){
						foreach( $editr->result() as  $row ) {
							$dbcodbanc = $this->db->escape($row->codigo);
							$prove     = $this->datasis->damereg("SELECT * FROM sprv WHERE proveed=".$dbcodbanc);
							//Crea la NC al fondo
							$mnsprm  = $this->datasis->fprox_numero('num_nd');
							$control = $this->datasis->fprox_numero('nsprm');
							$data=array();
							$data['cod_prv']    = $prove['proveed'];
							$data['nombre']     = $prove['nombre'];
							$data['tipo_doc']   = 'ND';
							$data['numero']     = $mnsprm;
							$data['fecha']      = $fecha;
							$data['monto']      = $row->cuota;
							$data['impuesto']   = 0;
							$data['abonos']     = 0;
							$data['vence']      = $fecha;
							$data['tipo_ref']   = 'AB';
							$data['num_ref']    = $numero;
							$data['observa1']   = 'FONDO RESERVA MES '.substr($anomes,4,2).' DEL '.substr($anomes,0,4);
							$data['observa2']   = '';
							$data['estampa']    = $estampa;
							$data['hora']       = $hora;
							$data['transac']    = $transac;
							$data['usuario']    = $usuario;
							$data['reteiva']    = 0;
							$data['montasa']    = 0;
							$data['monredu']    = 0;
							$data['monadic']    = 0;
							$data['tasa']       = 0;
							$data['reducida']   = 0;
							$data['sobretasa']  = 0;
							$data['exento']     = 0;
							$data['control']    = $control;
							$data['codigo']     = 'NOCON';
							$data['descrip']    = 'NOTA DE CONTABILIDAD';
							$sql=$this->db->insert_string('sprm', $data);
							$ban=$this->db->simple_query($sql);
							if($ban==false){ memowrite($sql,'smov_edrec');}

							// Crea la NC en Bancos
							$mSQL ='SELECT tbanco,moneda,banco,saldo,depto,numcuent FROM banc WHERE codbanc='.$dbcodbanc;
							$fila=$this->datasis->damerow($mSQL);

							$data=array();
							$data['codbanc']  = $prove['proveed'];
							$data['moneda']   = $fila['moneda'];
							$data['numcuent'] = $fila['numcuent'];
							$data['banco']    = $fila['banco'];
							$data['saldo']    = $fila['saldo']+$row->cuota;
							$data['tipo_op']  = 'NC';
							$data['numero']   = str_pad($numref, 12,'0', STR_PAD_LEFT);
							$tran = $do->get('transac');
							$data['fecha']    =  $this->datasis->dameval("SELECT fecha FROM smov where transac = $tran");
							$data['clipro']   = 'P';
							$data['codcp']    = $prove['proveed'];
							$data['nombre']   = $prove['nombre'];
							$data['monto']    = $row->cuota;
							$data['bruto']    = $row->cuota;
							$data['concepto'] = 'FONDO RESERVA MES '.substr($anomes,4,2).' DEL '.substr($anomes,0,4);
							$data['concep2']  = '';
							$data['status']   = 'P';
							$data['liable']   = 'S';
							$data['estampa']  = $estampa;
							$data['hora']     = $hora;
							$data['transac']  = $transac;
							$data['usuario']  = $usuario;

							//$data['negreso']  = $ningreso;
							$data['anulado']  = 'N';
							$mSQL = $this->db->insert_string('bmov', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'smov_edrc'); }

							//$sfecha=str_replace('-','',$ffecha);
							$this->datasis->actusal($prove['proveed'], $fecha, $row->cuota);
						}
					} else echo "SELECT * FROM editrec WHERE tipo='FO' AND numero=".$dbnumref;
				} else echo 'SELECT COUNT(*) FROM edrec WHERE numero='.$dbnumref;
			}
			echo "Terminado";
		}
	}

	//fin de cobro del reparto
	function _post_print_update(){
		return false;
	}

	function _pre_print_insert(){
		return false;
	}

	function _pre_print_delete(){
		return false;
	}

	function giro(){

	}

	//******************************************************************
	// Notificar por Correo con el id del cliente
	function mailedo($idcli){
		$puede = $this->datasis->traevalor('SMOVMAIL','Activa el envio de estado de cuenta al correos');
		if ( $puede != 'S' ) return;
		$dbidcli = $this->db->escape($idcli);
		$scli    = $this->datasis->damereg('SELECT * FROM scli WHERE id='.$dbidcli);
		$email   = $scli['email'];
		if(empty($email)) return;

		$salida = $this->datasis->formato('SMOVECMAIL',$scli['id']);
		if ($salida == '' )	return;
		$titulo = $this->datasis->traevalor('TITULO1');
		$salida = utf8_encode($salida);
		$zona = $this->datasis->damereg('SELECT * FROM zona WHERE codigo='.$this->db->escape($scli['zona']));
		if (empty($zona)){
			$ret = $this->datasis->correo( $email, $titulo.' Estado de Cuenta', $salida, $tipo='html' );
			echo $email.' '.$titulo.' Estado de Cuenta'.' '.$salida.' '.$tipo='html';
		} else {
			$user  = trim($zona['correo']);
			$from  = 'Zona '.$zona['nombre'].' <'.$user.'>';
			$pass  = trim($zona['clave']);
			//$email = 'albertoecheverri1@gmail.com'; // OJO ELIMINAR
			//$email = 'datasql@gmail.com';
			$ret   = $this->datasis->correoenv( $from, $user, $pass, $email, $titulo.' Estado de Cuenta', $salida, $tipo='html' );	
			echo $from.' '.$user.' '.$pass.' '.$email.' '.$titulo.' Estado de Cuenta'.' '.$salida.' '.$tipo='html';
		}
	}


	function instalar(){
		$campos=$this->db->list_fields('smov');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE `smov` DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE `smov` ADD UNIQUE INDEX `unico` (`cod_cli`, `tipo_doc`, `numero`, `fecha`)');
			$this->db->simple_query('ALTER TABLE `smov` ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if(!in_array('nroex',    $campos)) $this->db->query("ALTER TABLE smov ADD COLUMN nroex     VARCHAR(15)   NULL AFTER ncredito");
		if(!in_array('sucursal', $campos)) $this->db->query("ALTER TABLE smov ADD COLUMN sucursal  VARCHAR(2)    NULL AFTER depto");
		if(!in_array('sclisucu', $campos)) $this->db->query("ALTER TABLE smov ADD COLUMN sclisucu  INT(11)       NULL DEFAULT NULL AFTER nroriva;");
		if(!in_array('reduiva',  $campos)) $this->db->query("ALTER TABLE smov ADD COLUMN reduiva   DECIMAL(10,2) NULL DEFAULT '0.00'");
		if(!in_array('rebamonto',$campos)) $this->db->query("ALTER TABLE smov ADD COLUMN rebamonto DECIMAL(17,2) NULL DEFAULT '0.00' AFTER reduiva");
		if(!in_array('nromanual',$campos)) $this->db->query("ALTER TABLE smov ADD COLUMN nromanual VARCHAR(50)   NULL AFTER rebamonto");
		if(!in_array('moneref',  $campos)) $this->db->query("ALTER TABLE smov ADD COLUMN moneref   CHAR(3)       NULL DEFAULT 'VES'");
		if(!in_array('preabono', $campos)) $this->db->query("ALTER TABLE smov ADD COLUMN preabono  DECIMAL(17,2) NULL DEFAULT '0.00' ");
		if(!in_array('gestion',  $campos)) $this->db->query("ALTER TABLE smov ADD COLUMN gestion   INT(11)       NULL DEFAULT '0' comment 'Gestion de cobranza' ");
		if(!in_array('reparto',  $campos)) $this->db->query("ALTER TABLE smov ADD COLUMN reparto   INT(11)       NULL DEFAULT '0' comment 'Numero de Reparto' ");

		$itcampos=$this->db->list_fields('itccli');
		if(!in_array('id',$itcampos)){
			$mSQL="ALTER TABLE `itccli` ADD COLUMN `id` INT(11) NOT NULL AUTO_INCREMENT AFTER `recriva`, ADD PRIMARY KEY (`id`)";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('smovanula')){
			$mSQL="
			CREATE TABLE smovanula (
				cod_cli   CHAR(5)       NOT NULL,
				nombre    VARCHAR(40)   NULL DEFAULT NULL,
				tipo_doc  CHAR(2)       NOT NULL DEFAULT '',
				numero    VARCHAR(8)    NOT NULL DEFAULT '',
				fecha     DATE          NOT NULL DEFAULT '0000-00-00',
				monto     DECIMAL(17,2) NULL DEFAULT NULL,
				impuesto  DECIMAL(17,2) NOT NULL DEFAULT '0.00',
				vence     DATE          NULL DEFAULT NULL,
				observa1  VARCHAR(200)  NULL DEFAULT NULL,
				observa2  VARCHAR(50)   NULL DEFAULT NULL,
				tipo_op   CHAR(2)       NULL DEFAULT NULL,
				fecha_op  DATE          NULL DEFAULT NULL,
				num_op    VARCHAR(12)   NULL DEFAULT NULL,
				codigo    VARCHAR(6)    NULL DEFAULT NULL,
				descrip   VARCHAR(30)   NULL DEFAULT NULL,
				usuario   VARCHAR(12)   NULL DEFAULT NULL,
				estampa   DATE          NULL DEFAULT NULL,
				hora      VARCHAR(8)    NULL DEFAULT NULL,
				transac   VARCHAR(8)    NULL DEFAULT NULL,
				vendedor  VARCHAR(5)    NULL DEFAULT NULL,
				nfiscal   VARCHAR(8)    NULL DEFAULT NULL,
				montasa   DECIMAL(17,2) NULL DEFAULT NULL,
				monredu   DECIMAL(17,2) NULL DEFAULT NULL,
				monadic   DECIMAL(17,2) NULL DEFAULT NULL,
				tasa      DECIMAL(17,2) NULL DEFAULT NULL,
				reducida  DECIMAL(17,2) NULL DEFAULT NULL,
				sobretasa DECIMAL(17,2) NULL DEFAULT NULL,
				exento    DECIMAL(17,2) NULL DEFAULT NULL,
				afecta    VARCHAR(8)    NOT NULL DEFAULT '',
				id        INT(11)       NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id),
				UNIQUE INDEX unic (cod_cli, tipo_doc, numero, fecha),
				INDEX transaccion (transac),
				INDEX numero (tipo_doc, numero)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		if(!$this->db->table_exists('view_smov')){
			$mSQL="CREATE 
					ALGORITHM = UNDEFINED 
					SQL SECURITY INVOKER 
					VIEW `view_smov` AS SELECT a.*,  b.grupo
					FROM smov a 
					JOIN scli b ON a.cod_cli = b.cliente";
			$this->db->simple_query($mSQL);
		}

		$itcampos=$this->db->list_fields('smovanula');
		if(!in_array('sucursal',$itcampos)){
			$this->db->simple_query("ALTER TABLE `smovanula` ADD COLUMN `sucursal` CHAR(2) NULL DEFAULT NULL AFTER `afecta`");
		}
		$campos=$this->db->list_fields('grcl');
		if(!in_array('visible',$campos)) $this->db->query("ALTER TABLE grcl ADD COLUMN visible CHAR(1) NOT NULL DEFAULT 'S' AFTER cuenta");
		if(!in_array('privado',$campos)) $this->db->query("ALTER TABLE grcl ADD COLUMN privado CHAR(1) NOT NULL DEFAULT 'N' COMMENT 'Para que no sean visibles las CxC a todos'");

		if(!$this->db->table_exists('gecli')){
			$mSQL="
			CREATE TABLE gecli (
				cliente    INT(11)       NULL DEFAULT NULL COMMENT 'Id Origen',
				tabla      VARCHAR(15)   NULL DEFAULT '',
				descrip    TEXT          NULL,
				codbanc    VARCHAR(2)    NULL DEFAULT NULL,
				tipo_op    CHAR(2)       NULL DEFAULT NULL,
				monto      DECIMAL(19,2) NULL DEFAULT NULL,
				numero     VARCHAR(30)   NULL DEFAULT NULL,
				fbanco     DATE          NULL DEFAULT NULL,
				status     CHAR(1)       NULL DEFAULT 'A' COMMENT 'Abierto  Cerrado',
				usuario    VARCHAR(20)   NULL DEFAULT NULL,
				sigue      DATE          NULL DEFAULT NULL,
				fecha      TIMESTAMP     NULL DEFAULT CURRENT_TIMESTAMP,
				bancocli   VARCHAR(30)   NULL DEFAULT NULL,
				respuesta  TEXT          NULL DEFAULT NULL,
				frespuesta DATETIME      NULL DEFAULT NULL,
				id INT(11)           NOT NULL AUTO_INCREMENT,
			PRIMARY KEY (id),
			INDEX cliente (cliente)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM
			ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('gecli');
		if(!in_array('bancocli',  $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN bancocli VARCHAR(30) NULL DEFAULT NULL');
		if(!in_array('respuesta', $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN respuesta TEXT       NULL DEFAULT NULL');
		if(!in_array('frespuesta',$campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN frespuesta DATETIME  NULL DEFAULT NULL');

		if(!$this->db->table_exists('itgecli')){
			$mSQL="
				CREATE TABLE itgecli (
					idgecli   INT(11)       NULL DEFAULT NULL COMMENT 'Id Origen',
					tipo_doc  VARCHAR(2)    NULL DEFAULT NULL,
					numero    VARCHAR(30)   NULL DEFAULT NULL,
					preabono  DECIMAL(19,2) NULL DEFAULT NULL,
					id        INT(11)   NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX gecli (idgecli)
					)
				COMMENT='Detalle de pago'
				COLLATE='latin1_swedish_ci'
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}

	}
}


