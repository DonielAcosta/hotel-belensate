<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
 * versionn 
*/
require_once('common.php');

class Sprm extends Controller {
	var $mModulo='SPRM';
	var $titp='Movimiento de Proveedor';
	var $tits='Movimiento de Proveedor';
	var $url ='finanzas/sprm/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		if (!$this->datasis->sidapuede('SPRM', 'TODOS')) {
			redirect('/bienvenido/noautorizado');
		}
		//$this->rm = $this->load->database('remision',TRUE);
	}

	function index(){
		$this->instalar();
		$this->datasis->modintramenu( 1200, 700, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		$readyLayout = $grid->readyLayout2( 212, 140, $param['grids'][0]['gridname']);

		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'] );

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		$WpAdic = "
		<tr><td><div class=\"anexos\"><table id=\"bpos1\"></table></div><div id='pbpos1'></div></td></tr>\n
		<tr><td><div class=\"anexos\">
			<table cellpadding='0' cellspacing='0' style='width:100%;' align='center'>
				<tr>
					<td style='vertical-align:center;border:1px solid #AFAFAF;'><div class='botones'>".img(array('src' =>"assets/default/images/print.png",  'height'=>18, 'alt'=>'Imprimir', 'title'=>'Imprimir', 'border'=>'0','onclick'=>'allprint();'))."</div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;' href='#' id='reteprint'>R.I.V.A.</a></div></td>
					<td style='vertical-align:top;text-align:center;'><div class='botones'><a style='width:78px;text-align:left;vertical-align:top;' href='#' id='reteislrprint'>R.I.S.L.R.</a></div></td>
				</tr>
			</table>
			</div>
		</td></tr>";

		$grid->setWpAdicional($WpAdic);

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'imprime',    'img'=>'assets/default/images/print.png', 'alt' => 'Reimprimir Documento', 'label'=>'Imprimir'       , 'tema'=>'anexos'));
		//$grid->wbotonadd(array('id'=>'princheque', 'img'=>'images/check.png'               , 'alt' => 'Emitir Cheque'       , 'label'=>'Imprimir cheque', 'tema'=>'anexos'));
		if($this->datasis->sidapuede('SPRM','INCLUIR%')){
			$grid->wbotonadd(array('id'=>'pago',    'img'=>'images/dinero.png',           'alt' => 'Pago a proveedor', 'label'=>'Pago a proveedor'));
			$grid->wbotonadd(array('id'=>'anprv',   'img'=>'images/circuloverde.png',     'alt' => 'Anticipo',         'label'=>'Anticipo'));
			$grid->wbotonadd(array('id'=>'ncprv',   'img'=>'images/circuloazul.png',      'alt' => 'Nota de Creditor', 'label'=>'Nota de Credito'));
			$grid->wbotonadd(array('id'=>'bncpro',  'img'=>'images/circuloamarillo.png',  'alt' => 'NC a FC pagada',   'label'=>'NC a FC pagada'  ));
			$grid->wbotonadd(array('id'=>'convncd', 'img'=>'images/circuloamarillo.png',  'alt' => 'NC/ND Fiscal',     'label'=>'NC/ND Fiscal'  ));
			$grid->wbotonadd(array('id'=>'desagrupa','img'=>'images/circuloamarillo.png', 'alt' => 'Desagrupar ND',    'label'=>'Desagrupar ND'  ));
		}

		if($this->datasis->sidapuede('SPRM','INCLUIR%')){
			//$grid->wbotonadd(array('id'=>'fajuste',   'img'=>'images/repara.png',               'alt' => 'Nota de Ajuste'      , 'label'=>'Nota de Ajuste' ));
		}
		
		if($this->datasis->sidapuede('SPRMOTR','remision')){
			$grid->wbotonadd(array('id'=>'fremi','img'=>'images/acuerdo.png', 'alt' => 'Pago Remision', 'label'=>'Pago Remision'));
		}

		if($this->datasis->sidapuede('SPRMOTR','mabonos')){
			$grid->wbotonadd(array('id'=>'mabonos','img'=>'images/acuerdo.png', 'alt' => 'Modificacion de Abonos', 'label'=>'Cambiar Abono'));
		}

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita'  	, 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fabono'  	, 'title'=>'Abonar a Proveedor'),
			array('id'=>'fsprvsel'	, 'title'=>'Seleccionar proveedor'),
			array('id'=>'fsprvselan', 'title'=>'Seleccionar AN proveedor'),
			array('id'=>'fsprvselnc', 'title'=>'Seleccionar NC proveedor'),
			array('id'=>'fborra'  	, 'title'=>'Borrar registro'),
			array('id'=>'fremision' , 'title'=>'Cobro por remision'),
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
		$param['listados']     = $this->datasis->listados('SPRM', 'JQ');
		$param['otros']        = $this->datasis->otros('SPRM', 'JQ');

		$param['centerpanel']  = $centerpanel;
		$param['funciones']    = $funciones;
		$param['tema1']        = 'darkness';
		$param['anexos']       = 'anexos1';
		$param['bodyscript']   = $bodyscript;
		$param['tabs']         = false;
		$param['encabeza']     = $this->titp;

		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	// Funciones de los Botones
	//
	function bodyscript( $grid0 ){
		$bodyscript = '<script type="text/javascript">';

		$tfirma1 =intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM formatos WHERE nombre=\'RIVA\'   AND proteo LIKE \'%$sfirma%\''));
		$tfirma2 =intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM formatos WHERE nombre=\'SCSTRT\' AND proteo LIKE \'%$sfirma%\''));
		$tfirma2+=intval($this->datasis->dameval('SELECT COUNT(*) AS cana FROM formatos WHERE nombre=\'GSERRT\' AND proteo LIKE \'%$sfirma%\''));
		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Transaccion invalida</h1>");
			}
		};';

		$bodyscript .= '
		function allprint(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				fullprint(id);
			}else{ $.prompt("<h1>Por favor Seleccione un Egreso</h1>");}
		};';

		$bodyscript .='
		function fullprint(id){
			var imprimeex = {
				state0: {
					html : "<h1>Imprimir Documentos</h1>Seleccion el tipo dedocumento que desea imprimir.<br/><br/>",
					buttons: {"PDF":1,"TXT":4},
					focus: 0,
					submit: function(e,v,m,f){
						e.preventDefault();
						if(v==1){
							window.open(\''.site_url($this->url.'sprmprint').'/\'+id, \'_blank\', \'width=300,height=300,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
						}else if(v==4){
							window.open(\''.site_url($this->url.'sprmprintxt').'/\'+id, \'_blank\', \'width=300,height=300,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
						}else{
							$.prompt.close();
						}
					}
				},
				state1: {
					html:"<h1>Retenci&oacute;n de IVA</h1> ",
					buttons: { "Sin Firma":1, "Con Firma":2, "Regresar": 0 },
					focus: 1,
					submit:function(e,v,m,f){
						e.preventDefault();
						if(v==2){
							window.open(\''.site_url($this->url.'printrete').'/\'+id+\'/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v==1){
							window.open(\''.site_url($this->url.'printrete').'/\'+id+\'/N\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else{
							$.prompt.goToState("state0");
						}
					}
				},
				state2: {
					html:"<h1>Retenci&oacute;n de ISLR</h1> ",
					buttons: { "Sin Firma":1, "Con Firma":2, "Regresar": 0 },
					focus: 1,
					submit:function(e,v,m,f){
						e.preventDefault();
						if(v==2){
							window.open(\''.site_url($this->url.'printreteislr').'/\'+id+\'/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else if(v==1){
							window.open(\''.site_url($this->url.'printreteislr').'/\'+id+\'/N\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
						}else{
							$.prompt.goToState("state0");
						}
					}
				}
			};
			$.prompt(imprimeex);
		}';

		$bodyscript .= '
		function sprmadd(){
			//$.post("'.site_url($this->url.'dataedit/create').'",
			//function(data){
			//	$("#fedita").html(data);
			//	$("#fedita").dialog( "open" );
			//})
		};';

		$bodyscript .= '
		function sprmedit(){
			//var id     = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			//if(id){
			//	var ret    = $("#newapi'.$grid0.'").getRowData(id);
			//	mId = id;
			//	$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
			//		$("#fedita").html(data);
			//		$("#fedita").dialog( "open" );
			//	});
			//} else {
			//	$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			//}
		};';

		$bodyscript .= '
		function sprmshow(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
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
		function sprmdel() {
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
			var grid = $("#newapi'.$grid0.'");
			var s;
			var allFields = $( [] ).add( ffecha );
			var tips = $( ".validateTips" );
			s = grid.getGridParam(\'selarrrow\');
			';


		//Imprimir retencion
		$bodyscript .= '
		$("#reteprint").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(Number(ret.reteiva) > 0){';
				if($tfirma1>0){
					$bodyscript .= '
					btns={ "Con firma": "S","Sin firma":"N"};
					$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>",{
						buttons: btns,
						submit: function(e,v,m,f){
							if(v=="S"){
								window.open(\''.site_url($this->url.'printrete').'/\'+id+\'/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
							}else{
								window.open(\''.site_url($this->url.'printrete').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
							}
						}
					});';
				}else{
					$bodyscript	.= ' window.open(\''.site_url($this->url.'printrete').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\'); ';
				}
		$bodyscript	.= '}else{
					$.prompt("<h1>El efecto seleccionado no tiene retenci&oacute;n de iva</h1>");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione un efecto</h1>");
			}
		});';

		//Imprime retencion islr
		$bodyscript .= '
		$("#reteislrprint").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(Number(ret.reten) > 0){ ';
				if($tfirma2>0){
					$bodyscript .= '
					btns={ "Con firma": "S","Sin firma":"N"};
					$.prompt("<h2>Qu&eacute; modalidad desea imprimir?</h2>",{
						buttons: btns,
						submit: function(e,v,m,f){
							if(v=="S"){
								window.open(\''.site_url($this->url.'printreteislr').'/\'+id+\'/S\', \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
							}else{
								window.open(\''.site_url($this->url.'printreteislr').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\');
							}
						}
					}); ';
				}else{
					$bodyscript	.= ' window.open(\''.site_url($this->url.'printreteislr').'/\'+id, \'_blank\', \'width=900,height=800,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-450), screeny=((screen.availWidth/2)-400)\'); ';
				}
		$bodyscript .='}else{
					$.prompt("<h1>El efecto seleccionado no tiene retenci&oacute;n ISLR</h1>");
				}
			} else { $.prompt("<h1>Por favor Seleccione un efecto</h1>");}
		});';

		$bodyscript .= '
		$("#princheque").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				if(ret.tipo_op=="CH"){
					$.prompt("<h1>Elegir el formato para Imprimir el cheque</h1>",{
						buttons: { PDF: 1, "Texto": 2, Cancelar: 0 },
						submit: function(e,v,m,f){
							if ( v == 1 ){
								window.open(\''.site_url($this->url.'impcheque').'/\'+id+\'/1\', \'_blank\', \'width=300,height=400,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-200), screeny=((screen.availWidth/2)-150)\');
							} else if ( v == 2){
								window.open(\''.site_url('formatos/descargartxt/CHEQUE').'/\'+id, \'_blank\', \'width=300,height=400,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-200), screeny=((screen.availWidth/2)-150)\');
							}
						}
					});
				}else{
					$.prompt("<h1>El efecto seleccionado no possee cheques</h1>");
				}
			} else {
				$.prompt("<h1>Por favor Seleccione una Egreso</h1>");
			}
		});';

		$bodyscript .= '
		$("#bncpro").click( function(){
			$.post("'.site_url($this->url.'ncppro').'/create", function(data){
				$("#fedita").html(data);
				$("#fedita").dialog({ height: 470, width: 600 });
				$("#fedita").dialog( "open" );
			});
		});';

		$bodyscript .= '
		$("#imprime").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'. $grid0.'").jqGrid(\'getRowData\',id);
				window.open(\''.site_url($this->url.'sprmprint').'/\'+id, \'_blank\', \'width=300,height=300,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
			} else { $.prompt("<h1>Por favor Seleccione un Movimiento</h1>");}
		});';


		$mfecha = $this->datasis->dameval('SELECT min(fecha) FROM smov ');

		$bodyscript .= '
		$("#fajuste").click( function(){
			var id = $("newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				var ret = $("newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Movimiento Inicial: </h1><br/><center><table><tr><td>Proveedor:</td><td><div id=\'tono\'><input type=\'text\' name=\'mproveed\' value=\'\' id=\'mproveed\' class=\'input\' size=\'20\' autocomplete=\'off\' /></td></tr><tr><td>Nombre: </td><td><div id=\'mnombrec\'></div></td></tr><tr><td>Numero:</td><td><div id=\'tono\'><input type=\'text\' name=\'mnumero\' value=\'\' id=\'mnumero\' class=\'input\' size=\'10\' autocomplete=\'off\' />Max. 7 digitos</td></tr><tr><td>Tipo:</td><td><select id=\'mtipo\' name=\'mtipo\'><option value=\'NC\'>Nota de Cr&eacute;dito</option><option value=\'ND\'>Nota de D&eacute;bito</option><option value=\'FC\'>Factura</option></select></td></tr><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.dbdate_to_human($mfecha).'\' size=\'10\' /></td></tr><tr><td>Monto con Impuesto:</td><td><input class=\'inputnum\' type=\'text\' id=\'mmonto\' name=\'mmonto\' value=\'0.00\' size=\'12\' autocomplete=\'off\' /></td></tr><tr><td>Impuesto:</td><td><input class=\'inputnum\' type=\'text\' id=\'miva\' name=\'miva\' value=\'0.00\' size=\'12\' autocomplete=\'off\' /></td></tr></table></center>",{
					buttons: { Aplicar: true, Cancelar: false },
					position: { width: 450, arrow: \'lm\' },
					submit: function(e,v,m,f){
						if (v) {
							$.post(\''.site_url($this->url.'fajuste').'\', { proveed:f.mproveed, fecha:f.mfecha, monto:f.mmonto, abonado:0, tipo_doc:f.mtipo, numero:f.mnumero, miva:f.miva }).done(function(data){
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
				$("#mproveed").autocomplete({
					appendTo: "#tono",	delay: 600, autoFocus: true,
					source: function(req, add){
						$.ajax({
							url:  "'.site_url('ajax/buscasprv').'",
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
						$("#cod_prv").attr("readonly", "readonly");
						$("#mnombrec").text(ui.item.nombre);
						$("#mid").val(ui.item.id);
						setTimeout(function(){  $("#cod_prv").removeAttr("readonly"); }, 1500);
					}
				});
		});';


		//Abonos
		$bodyscript .= '
			$("#abonos").click(function() {
				var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				if (id)	{
					var ret = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url('finanzas/ppro/formaabono').'/"+id, function(data){
						$("#fpreabono").html("");
						$("#fabono").html(data);
					});
					$( "#fabono" ).dialog( "open" );
				} else { $.prompt("<h1>Por favor Seleccione un Proveedor</h1>");}
			});
		';

		$bodyscript .= '
			$("#fabono").dialog({
				autoOpen: false, height: 470, width: 790, modal: true,
				buttons: {
					"Abonar": function() {
						var bValid = true;
						var rows = $("#abonados").jqGrid("getGridParam","data");
						var paras = new Array();
						for(var i=0;i < rows.length; i++){
							var row=rows[i];
							paras.push($.param(row));
						}
						allFields.removeClass( "ui-state-error" );
						if ( bValid ) {
							// Coloca el Grid en un input
							$("#fgrid").val(JSON.stringify(paras));
							$.ajax({
								type: "POST", dataType: "html", async: false,
								url:"'.site_url('finanzas/ppro/abono').'",
								data: $("#abonoforma").serialize(),
								success: function(r,s,x){
									var res = $.parseJSON(r);
									if ( res.status == "A"){
										apprise(res.mensaje);
										grid.trigger("reloadGrid");
										'.$this->datasis->jwinopen(site_url($this->url.'sprmprint').'/\'+res.pk.id').';
										$( "#fabono" ).dialog( "close" );
										return [true, a ];
									} else {
										$.prompt("<div style=\"font-size:16px;font-weight:bold;background:red;color:white\">Error:</div> <h1>"+res.mensaje+"</h1>");
									}
								}
							});
						}
					},
					Cancel: function(){
						$("#fabono").html("");
						$( this ).dialog( "close" );
					}
				},
				close: function() {
					$("#fabono").html("");
					allFields.val( "" ).removeClass( "ui-state-error" );
				}
			});';

		$bodyscript .= '
		$("#pago").click( function(){
			$.post("'.site_url($this->url.'selsprv/').'",
				function(data){
					$("#fsprvsel").html(data);
					$("#fsprvsel").dialog("open");
					var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret    = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
						var cod_prv= ret.cod_prv;
						$("#cod_prv").val(cod_prv);
						$("#cod_prv").focus();
						$("#cod_prv").autocomplete("search", cod_prv);
					}
				}
			);
		});';

		$bodyscript .= '
		$("#anprv").click( function(){
			$.post("'.site_url($this->url.'selsprv/').'",
				function(data){
					$("#fsprvselan").html(data);
					
					$("#fsprvselan").dialog("open");

					var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret    = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
						var cod_prv= ret.cod_prv;
						$("#cod_prv").val(cod_prv);
						$("#cod_prv").focus();
						$("#cod_prv").autocomplete("search", cod_prv);
					}
				}
			);
		});';

		$bodyscript .= '
			$("#fsprvselan").dialog({
				autoOpen: false, height: 430, width: 540, modal: true,
				buttons: {
					"Seleccionar": function() {
						var id_sprv=$("#id_sprv").val();
						if(id_sprv){
							$.post("'.site_url($this->url.'pprovan').'"+"/"+id_sprv+"/create", { desde: $("#desde").val() , hasta: $("#hasta").val() }).done( function(data) {
								$("#fedita").html(data);
								$("#fedita").dialog({ height: 650, width: 1050 });
								$("#fedita").dialog("open");
								$("#fsprvselan").html("");
								$("#fsprvselan").dialog("close");
							});
						}else{
							$.prompt("<b>Debe seleccionar un proveedor primero.</b>");
						}
					},
					Cancel: function() {
						$("#fcobroser").html("");
						$("#fsprvselan").dialog( "close" );
					}
				},
				close: function() {
					$("#fsprvselan").html("");
				}
			});';

		$bodyscript .= '
		$("#ncprv").click( function(){
			$.post("'.site_url($this->url.'selsprv/').'",
				function(data){
					$("#fsprvselnc").html(data);
					
					$("#fsprvselnc").dialog("open");

					var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
					if(id){
						var ret    = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
						var cod_prv= ret.cod_prv;
						$("#cod_prv").val(cod_prv);
						$("#cod_prv").focus();
						$("#cod_prv").autocomplete("search", cod_prv);
					}
				}
			);
		});';

		$bodyscript .= '
			$("#fsprvselnc").dialog({
				autoOpen: false, height: 430, width: 540, modal: true,
				buttons: {
					"Seleccionar": function() {
						var id_sprv=$("#id_sprv").val();
						if(id_sprv){
							$.post("'.site_url($this->url.'pprovnc').'"+"/"+id_sprv+"/create", { desde: $("#desde").val() , hasta: $("#hasta").val() }).done( function(data) {
								$("#fedita").html(data);
								$("#fedita").dialog({ height: 650, width: 1050 });
								$("#fedita").dialog("open");
								$("#fsprvselnc").html("");
								$("#fsprvselnc").dialog("close");
							});
						}else{
							$.prompt("<b>Debe seleccionar un proveedor primero.</b>");
						}
					},
					Cancel: function() {
						$("#fcobroser").html("");
						$("#fsprvselnc").dialog( "close" );
					}
				},
				close: function() {
					$("#fsprvselnc").html("");
				}
			});';

		$bodyscript .= '
			$("#fsprvsel").dialog({
				autoOpen: false, height: 430, width: 540, modal: true,
				buttons: {
					"Seleccionar": function() {
						var id_sprv=$("#id_sprv").val();
						if(id_sprv){
							$.post("'.site_url($this->url.'pprov').'"+"/"+id_sprv+"/create", { desde: $("#desde").val() , hasta: $("#hasta").val() }).done( function(data) {
								$("#fedita").html(data);
								$("#fedita").dialog({ height: 650, width: 1050 });
								$("#fedita").dialog("open");
								$("#fsprvsel").html("");
								$("#fsprvsel").dialog("close");
							});
						}else{
							$.prompt("<b>Debe seleccionar un proveedor primero.</b>");
						}
					},
					Cancel: function() {
						$("#fcobroser").html("");
						$("#fsprvsel").dialog( "close" );
					}
				},
				close: function() {
					$("#fsprvsel").html("");
				}
			});';

		$bodyscript .= '
		$("#fedita").dialog({
			autoOpen: false, height: 700, width: 850, modal: true,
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
									var esapan = $("#clipro").length;
									var escruc = $("#cliente").length;
									$("#fedita").dialog( "close" );
									//$.prompt("Registro Guardado");
									grid.trigger("reloadGrid");
									if(!esapan && !escruc){
										'.$this->datasis->jwinopen(site_url($this->url.'sprmprint').'/\'+json.pk.id+\'/id\'').';
									}

									return true;
								} else {
									var resp=json.mensaje;
									$.prompt(resp.split("\\n").join("<br />"));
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
				allFields.val("").removeClass( "ui-state-error" );
			}
		});';

		$bodyscript .= '
		$("#fshow").dialog({
			autoOpen: false, height: 550, width: 700, modal: true,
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

		$bodyscript .= '
		$("#fremision").dialog({
			autoOpen:false,
			buttons: {
				"Cancelar": function(){
					$("#fremision").html("");
					$(this).dialog("close");
				}
			},
			close: function(){
				$("#fremision").html("");
			}
		});';

		// Ajustar Abonos
		$bodyscript .= '
		$("#mabonos").click(function(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt( "<h1>Ajustar Monto abonado."+ret.tipo_doc+ret.numero+" a: </h1> Monto Abonado <input type=\'text\' id=\'mab\' name=\'mab\' value=\'"+ret.monto+"\' maxlengh=\'12\' size=\'14\' >", 
				{
					buttons: { Ajustar: 1, Cancelar: 0 },
					submit: function(e,v,m,f){
						if(v == 1){
							$.post("'.site_url('finanzas/sprm/mabonos').'/"+id+"/"+f.mab,
								function(data){ 
									$("#newapi'.$grid0.'").trigger("reloadGrid");
									alert(data);
								});
						}
					}
				})
			} else { $.prompt("<h1>Por favor Seleccione un Presupuesto</h1>");}
		})';

		// Ajustar Abonos
		$bodyscript .= '
		$("#desagrupa").click(function(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if(ret.tipo_doc=="ND"){
					$.prompt( "<h1>Desagrupar "+ret.tipo_doc+" "+ret.numero+" ? </h1>", 
					{
						buttons: { Desagrupar: 1, Cancelar: 0 },
						submit: function(e,v,m,f){
							if(v == 1){
								$.post("'.site_url('finanzas/sprm/desagrupa').'/"+id,
									function(data){ 
										$("#newapi'.$grid0.'").trigger("reloadGrid");
										alert(data);
									});
							}
						}
					})
				} else {
					$.prompt("<h1>Por favor Seleccione una Nota se Debito (ND)</h1>");
				}
			} else { $.prompt("<h1>Por favor Seleccione un Registro</h1>");}
		})';


		$bodyscript .= '
		$("#fremi").click( function(){
			var id = $("#newapi'. $grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret= $("#newapi'.$grid0.'").getRowData(id);
			$.post("'.site_url($this->url.'premision').'/"+id+"/"+ret.cod_prv,
				function(data){
				$("#fremision").dialog( {height: 710, width: 820, title: "Cobro Remision"} );
				$("#fremision").html(data);
				$("#fremision").dialog( "open" );
			})
		});';


		// Convertir ND/NC a fiscal
		$bodyscript .= '
		$("#convncd").click(function(){
			var id    = $("#newapi'.$grid0.'").jqGrid("getGridParam","selrow");
			var manda = "";
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid("getRowData",id);
				if ( ret.numero.substring(0,1)!="0" ){
					manda = "<h1>Generar documento fiscal:</h1><br/><center><table>\
					<tr><td>Proveedor: </td><td>"+ret.cod_prv+"</td></tr>\
					<tr><td>Nombre:    </td><td>"+ret.nombre+"</td></tr>\
					<tr><td>Numero:    </td><td>"+ret.tipo_doc+"-"+ret.numero+"</td></tr>\
					<tr><td>Fecha:     </td><td><input class=\'input\' type=\'text\' id=\'mfecha\'   name=\'mfecha\'   value=\'"+ret.fecha+"\' size=\'10\' /></td></tr>\
					<tr><td>Numero:    </td><td><input class=\'input\' type=\'text\' id=\'mnumero\'  name=\'mnumero\'  value=\'"+ret.numero+"\' size=\'10\' /></td></tr>\
					<tr><td>C.Fiscal:  </td><td><input class=\'input\' type=\'text\' id=\'mcfiscal\' name=\'mcfiscal\' value=\'"+ret.nfiscal+"\' size=\'10\' /></td></tr>\
					</table></center>";
				} else {
					alert("Debe seleccionar un documento cuyo numero empiece por una letra");
					return;
				}
			}
			$.prompt(manda,{
				buttons: { Aceptar: 1, Cancelar: false },
				submit: function(e,v,m,f){
					if(v == 1){
						$.post(\''.site_url($this->url.'converncnd').'/\', 
						{ 	"fecha":f.mfecha, 
							"id":id, 
							"numero":f.mnumero, 
							"nfiscal":f.mcfiscal 
						}).done(
						function(data){
							try{
								var json = JSON.parse(data);
								if(json.status == "A"){
									apprise(json.msj);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}else{
									apprise(json.msj);
								}
							}catch(e){
								apprise(json.msj);
							}
						});
					}
				},
				loaded: function (){
					$("#mmonto").numeric(".");
				}
			});
			$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
		});';

		$bodyscript .= '});';
		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	//Definicion del Grid y la Forma remision
	function mabonos($id=0, $abono=0){
		if ( $id >0 ){
			$mSQL = 'UPDATE sprm SET abonos=? WHERE id=? AND monto>=?';
			$this->db->query($mSQL,[$abono,$id,$abono]);
			echo "Abono cambiado";
			$sprm = $this->datasis->dameval('SELECT CONCAT(tipo_doc,numero) num FROM sprm WHERE id='.$id);
			logusu('sprm',"Cambio de abono a documento ".$sprm." a monto=".$abono);
			
		} else {
			echo 'Error del id del registro ('.$id.')';
		}
	}

	//******************************************************************
	//Definicion del Grid y la Forma remision
	function premision($id=0,$cod_prv=''){
		$this->rapyd->load('dataform');

		$retArray = $retorno = array();

		$edit = new DataForm('finanzas/sprm/premision/process');
		$edit->title('Cobro por Remision');

		//En caso de no seleccionar un proveedor
		if($id==0){
			$tipos 	= array('NE','FC','AN');
			$this->rm->select('cod_prv,nombre,tipo_doc,numero,fecha,monto,abonos,id');
			$this->rm->from('sprm');
			$this->rm->where('abonos <','monto', false);
			$this->rm->where_in('tipo_doc', $tipos);
			$this->rm->order_by('fecha', 'DESC');
			$this->rm->limit(50);
			$query = $this->rm->get();
			
			if($query->num_rows()>0){
				foreach( $query->result_array() as  $row ) {
					$retArray['cod_prv']	= trim($row['cod_prv']);
					$retArray['nombre']		= trim($row['nombre']);
					$retArray['tipo_doc']	= trim($row['tipo_doc']);
					$retArray['numero']		= trim($row['numero']);
					$retArray['fecha']		= trim($row['fecha']);
					$retArray['monto']		= floatval($row['monto']);
					$retArray['abonos']		= floatval($row['abonos']);
					$retArray['id']			= trim($row['id']);
					array_push($retorno, $retArray);
				}
			}
		}else{
			$this->rm->select('cod_prv,nombre,tipo_doc,numero,fecha,monto,abonos,id');
			$this->rm->from('sprm');
			$this->rm->where('cod_prv', $cod_prv);
			$this->rm->where('abonos <','monto', false);
			$this->rm->order_by('fecha', 'DESC');
			$this->rm->limit(100);
			$query = $this->rm->get();
			
			if($query->num_rows()>0){
				foreach( $query->result_array() as  $row ) {
					$retArray['cod_prv']	= trim($row['cod_prv']);
					$retArray['nombre']		= trim($row['nombre']);
					$retArray['tipo_doc']	= trim($row['tipo_doc']);
					$retArray['numero']		= trim($row['numero']);
					$retArray['fecha']		= trim($row['fecha']);
					$retArray['monto']		= floatval($row['monto']);
					$retArray['abonos']		= floatval($row['abonos']);
					$retArray['id']			= trim($row['id']);
					array_push($retorno, $retArray);
				}
			}
		}
		
		$conten['tasad']	= floatval($this->datasis->tasadolar());
		$conten['tasae']	= floatval($this->datasis->tasaeuro());
		$conten['tasap']	= floatval($this->datasis->tasapeso());
		$conten['items']	= $retorno;
		$conten['form']  	=&  $edit;
		$data['content'] 	=  $this->load->view('view_sprmrm', $conten, false);
	}


	//******************************************************************
	//Definicion del Grid y la Forma
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('cod_prv');
		$grid->label('Prov.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
		));

		$grid->addField('nombre');
		$grid->label('Nombre del Proveedor');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
		));


		$grid->addField('tipo_doc');
		$grid->label('Tipo');
		$grid->params(array(
			'align'         => '"center"',
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));


		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"F. Registro" }'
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

		$grid->addField('montod');
		$grid->label('Monto $');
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

		$grid->addField('abonos');
		$grid->label('Abonos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => ($this->secu->essuper())? 'true' : 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('abonosd');
		$grid->label('Abonos $');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => ($this->secu->essuper())? 'true' : 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		)); 

		
		$grid->addField('dolarcambio');
		$grid->label('Tasa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 100,
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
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


		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }'
		));


		$grid->addField('tipo_ref');
		$grid->label('Ref. Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('num_ref');
		$grid->label('Ref.N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));


		$grid->addField('observa1');
		$grid->label('Observaciones 1');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
		));


		$grid->addField('observa2');
		$grid->label('Observaciones 2');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
		));


		$grid->addField('banco');
		$grid->label('Cta.Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
		));


		$grid->addField('tipo_op');
		$grid->label('Operaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
		));

/*
		$grid->addField('comprob');
		$grid->label('Comprobante');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
		));
*/

		$grid->addField('numche');
		$grid->label('Nro.Cheque');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
		));


		$grid->addField('codigo');
		$grid->label('C&oacute;digo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
		));


		$grid->addField('descrip');
		$grid->label('Descripci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
		));


		$grid->addField('ppago');
		$grid->label('Pronto Pago');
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


		$grid->addField('nppago');
		$grid->label('Nro.P.Pago');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));


		$grid->addField('reten');
		$grid->label('Retenci&oacute;n');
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


		$grid->addField('nreten');
		$grid->label('Nro.Reten.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));


		$grid->addField('mora');
		$grid->label('Mora');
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



		$grid->addField('benefi');
		$grid->label('Beneficiario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
		));

/*
		$grid->addField('control');
		$grid->label('Control');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));
*/

		$grid->addField('transac');
		$grid->label('Transaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'formatter'     => 'ltransac'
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


		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));


		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 120,
			'edittype'      => "'text'",
		));

/*
		$grid->addField('cambio');
		$grid->label('Cambio');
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

		$grid->addField('pmora');
		$grid->label('P.Mora');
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

		$grid->addField('reteiva');
		$grid->label('Rete.IVA');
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

		$grid->addField('nfiscal');
		$grid->label('Nro. Fiscal');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'text'",
			'formoptions'   => '{ label:"Numero fiscal" }',
			'editoptions'   => '{ size:15, maxlength: 20 }'
		));

		$grid->addField('montasa');
		$grid->label('Base G.');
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

		$grid->addField('monredu');
		$grid->label('Base R.');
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

		$grid->addField('monadic');
		$grid->label('Base A.');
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

		$grid->addField('tasa');
		$grid->label('Impuesto G.');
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

		$grid->addField('reducida');
		$grid->label('Impuesto R.');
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

		$grid->addField('sobretasa');
		$grid->label('Impuesto A.');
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

		$grid->addField('exento');
		$grid->label('Exento');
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

		$grid->addField('fecdoc');
		$grid->label('Fec.Doc');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha Documento" }'
		));

		$grid->addField('afecta');
		$grid->label('Afecta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 100,
			'edittype'      => "'text'",
			'formoptions'   => '{ label:"Factura Afectada" }',
			'editoptions'   => '{ size:10, maxlength: 20 }'
		));

		$grid->addField('fecapl');
		$grid->label('Emisi&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false,date:true}',
			'formoptions'   => '{ label:"F. Emision" }'
		));

		$grid->addField('serie');
		$grid->label('N&uacute;mero Completo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 120,
			'edittype'      => "'text'",
			'editoptions'   => '{ size:15, maxlength: 20 }',
		));

/*
		$grid->addField('depto');
		$grid->label('Depto');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
		));
*/

		$grid->addField('modificado');
		$grid->label('Modificado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Modificado" }'
		));
/*
		$grid->addField('negreso');
		$grid->label('Negreso');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));

		$grid->addField('ndebito');
		$grid->label('Ndebito');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));

		$grid->addField('causado');
		$grid->label('Causado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
		));
*/

		$mSQL   = "SELECT cod_banc, CONCAT(cod_banc, ' ', nomb_banc) descrip FROM tban ORDER BY cod_banc ";
		$tbanco = $this->datasis->llenajqselect($mSQL, true );

		$grid->addField('tbanco');
		$grid->label('Banco');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 40,
			'edittype'      => "'select'",
			'editrules'     => '{ required:false}',
			'editoptions'   => '{value: '.$tbanco.',  style:"width:300px" }',
		));



		$grid->addField('posdata');
		$grid->label('Fecha Pago');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:false,date:true}',
			'formoptions'   => '{ label:"Fecha Pago" }'
		));



		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 60,
			'editable' => $editar,
			'search'   => 'false'
		));

		$grid->showpager(true);
		$grid->setWidth('');
		//$grid->setHeight('240');
		$grid->setHeight('$(".centro-centro").height()-100');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 420, height:200, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 420, height:200, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");

		$grid->setonSelectRow('
			function(id){
				$.ajax({
					url: "'.site_url($this->url.'tabla').'/"+id,
					success: function(msg){
						//alert( "El ultimo codigo ingresado fue: " + msg );
						$("#radicional").html(msg);
					}
				});
			},
			afterInsertRow:
			function( rid, aData, rowe){
				if(aData.tipo_doc=="FC" || aData.tipo_doc=="ND"){
					if(Number(aData.monto) >  Number(aData.abonos)){
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#FF0000" });
					}else{
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#0000CD" });
					}
				}
			}
		');

		#show/hide navigations buttons
		$grid->setAdd(false);
		$grid->setEdit(   $this->datasis->sidapuede('SPRM','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('SPRM','BORR_REG%'));
		$grid->setSearch(true);

		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');
		$grid->setBarOptions('delfunc: sprmdel');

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
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('sprm');

		$response   = $grid->getData('sprm', array(array()), array(), false, $mWHERE, 'id', 'desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	//******************************************************************
	// Guarda la Informacion
	function setData(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = $this->input->post('id');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(false == empty($data)){
				//$this->db->insert('sprm', $data);
			}
			return 'Registro Agregado';

		}elseif($oper == 'edit'){

			if(!$this->datasis->sidapuede('SPRM','INCLUIR%')){
				echo 'No tiene acceso a modificar';
				return false;
			}

			$row = $this->datasis->damerow("SELECT fecha,tipo_doc, numero,cod_prv,transac,control,nfiscal,fecapl,reteiva FROM sprm WHERE id=${id}");
			if(empty($row)){
				echo 'Registro no encontrado';
				return false;
			}
			$transac  = $row['transac'];
			$dbtransac= $this->db->escape($transac);
			$control  = $row['control'];
			$fecapl   = $row['fecapl'];
			$fecha    = $row['fecha'];
			$fechadb  = substr(human_to_dbdate($fecha),0,10);
			$reteiva  = floatval($row['reteiva']);
			$sprv     = $row['cod_prv'];
			$cod_prv  = $row['cod_prv'];
			$tipo_doc = $row['tipo_doc'];
			$numero   = $row['numero'];
			$fecapldb = substr(human_to_dbdate($row['fecapl']),0,10);

			if($tipo_doc=='FC' || $tipo_doc=='AN' ){
				echo 'Documento no se puede alterar';
				return false;
			}

			if( $tipo_doc=='ND' && $cod_prv == 'RETEN' ){
				$this->db->where('id', $id);
				$this->db->update('sprm', array( 'serie' => $data['serie']));
				echo 'Numero de serie cambiada';
				return false;
			}

			if(!$this->secu->essuper()){

				if ( $this->datasis->traevalor('CPLAESTRICTO','Permite modificar asi este contabilizado') <> 'N' ) {
					$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM casi WHERE comprob=${dbtransac}");
					$cana = intval($cana);
					if($cana>0){
						echo 'Movimiento ya en contabilidad';
						return false;
					}
				}

				if ($cod_prv != 'RETEN'){
					$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM gser WHERE transac=${dbtransac} ");
					$cana = intval($cana);
					if($cana>0){
						echo 'Movimiento de gasto, debe modificarse por el modulo respectivo';
						return false;
					}
				}
				$cana = $this->datasis->dameval("SELECT COUNT(*) AS cana FROM scst WHERE transac=${dbtransac}");
				$cana = intval($cana);
				if($cana>0){
					echo 'Movimiento de compra, debe modificarse por el modulo respectivo';
					return false;
				}
			}

			$posibles = array('nfiscal','afecta','fecapl','serie','tbanco','posdata','fecha');
			if($this->secu->essuper()){ $posibles[]='abonos'; }
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			$this->load->library('validation');
			if ( $fecapldb != '0000-00-00'){
				if(!$this->validation->chfecha($fecapldb,'Y-m-d')){
					echo 'Fecha de emision invalida ',$fecapldb;
					return false;
				}
			}

			if ( $fechadb != '0000-00-00'){
				if(!$this->validation->chfecha($fechadb,'Y-m-d')){
					echo 'Fecha de registro invalida ',$fechadb;
					return false;
				}
			}

			$this->db->where('id', $id);
			$this->db->update('sprm', $data);

			if($reteiva>0){
				$dbfecapl   = $this->db->escape($fecapl);
				$dbsprv     = $this->db->escape($sprv);
				$dbtipo_doc = $this->db->escape($row['tipo_doc']);
				$mSQL="UPDATE riva SET fecha=${dbfecapl} WHERE transac=${dbtransac} AND clipro=${dbsprv} AND tipo_doc=${dbtipo_doc}";
				$this->db->simple_query($mSQL);
			}

			$strlog='';
			foreach($data as $ind=>$val){
				$ind = ucfirst($ind);
				$strlog .= ", ${ind}: ${val}";
			}

			$tipodesc='';
			if($tipo_doc=='NC'){
				$tipodesc='Nota de credito';
			}elseif($tipo_doc=='AB'){
				$tipodesc='Abono';
			}elseif($tipo_doc=='AN'){
				$tipodesc='Anticipo';
			}else{
				$tipodesc='Pago';
			}
			logusu('sprm',"${tipodesc} ${tipo_doc}${numero} MODIFICADO${strlog}");
			echo "Registro ${id} Modificado";
			return true;

		} elseif($oper == 'del'){
			echo "Accion no disponible";
		}
	}

	//******************************************************************
	// Tabla inferior
	function tabla() {
		$id  = intval($this->uri->segment($this->uri->total_segments()));

		$row = $this->datasis->damerow("SELECT cod_prv, tipo_doc, numero, estampa, transac, abonos, monto, fecha FROM sprm WHERE id=${id}");
		if(!empty($row)){
			$transac  = $row['transac'];
			$cod_prv  = $row['cod_prv'];
			$numero   = $row['numero'];
			$tipo_doc = $row['tipo_doc'];
			$estampa  = $row['estampa'];
			$fecha    = $row['fecha'];
			$abonos   = floatval($row['abonos']);
			$monto    = floatval($row['monto']);
			$salida   = '';
		}else{
			echo 'Registro no encontrado ('.$id.')';
			return '';
		}

		$dbtipo_doc= $this->db->escape($tipo_doc);
		$dbnumero  = $this->db->escape($numero);
		$dbcod_prv = $this->db->escape($cod_prv);

		if(!empty($transac)){
			$dbtransac = $this->db->escape($transac);
			$dbcod_prv = $this->db->escape($cod_prv);
			$td1  = "<td style='border-style:solid;border-width:1px;border-color:#78FFFF;' valign='top' align='center'>\n";
			$td1 .= "<table width='98%'>\n<caption style='background-color:#5E352B;color:#FFFFFF;font-style:bold'>";

			// Movimientos Relacionados en Proveedores SPRM
			$mSQL = "SELECT cod_prv, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos
				FROM sprm WHERE transac=${dbtransac} AND id<>${id} ORDER BY cod_prv ";
			$query = $this->db->query($mSQL);
			$salida = '<table width="100%"><tr>';
			$saldo  = 0;
			if($query->num_rows() > 0){
				$salida .= $td1;
				$salida .= 'Movimiento en Proveedores</caption>';
				$salida .= "<tr bgcolor='#E7E3E7'><td>Nombre</td><td>Tp</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td></tr>";
				foreach ($query->result_array() as $row){
					if($row['tipo_doc'] == 'FC' ) {
						$saldo = $row['monto']-$row['abonos'];
					}
					$salida .= '<tr>';
					$salida .= '<td>'.$row['cod_prv'].'-'.$row['nombre'].'</td>';
					$salida .= '<td>'.$row['tipo_doc'].'</td>';
					$salida .= '<td>'.$row['numero'].  '</td>';
					$salida .= "<td align='right'>".nformat($row['monto']).'</td>';
					$salida .= '</tr>';
				}
				if ($saldo <> 0)
					$salida .= "<tr bgcolor='#d7c3c7'><td colspan='4' align='center'>Saldo : ".nformat($saldo).'</td></tr>';
				$salida .= '</table></td>';
			}

			// Movimientos Relacionados en SMOV
			$mSQL = "SELECT cod_cli, MID(nombre,1,25) nombre, tipo_doc, numero, monto, abonos
				FROM smov WHERE transac=${dbtransac} ORDER BY cod_cli ";
			$query = $this->db->query($mSQL);
			$saldo = 0;
			if($query->num_rows() > 0){
				$salida .= $td1;
				$salida .= 'Movimiento en Clientes</caption>';
				$salida .= "<tr bgcolor='#e7e3e7'><td>Nombre</td><td>Tp</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td></tr>";
				foreach ($query->result_array() as $row){
					if($row['tipo_doc'] == 'FC'){
						$saldo = $row['monto']-$row['abonos'];
					}
					$salida .= '<tr>';
					$salida .= '<td>'.$row['cod_cli'].'-'.$row['nombre'].'</td>';
					$salida .= '<td>'.$row['tipo_doc'].'</td>';
					$salida .= '<td>'.$row['numero'].  '</td>';
					$salida .= "<td align='right'>".nformat($row['monto']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table></td>';
			}

			//Retencion de IVA RIVA
			$mSQL = "
				SELECT periodo, nrocomp, reiva FROM riva WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND MID(transac,1,1)<>'_'";
				"UNION ALL
				SELECT periodo, nrocomp, reiva FROM riva WHERE transac=${dbtransac} AND MID(transac,1,1)<>'_'
				";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$salida .= $td1;
				$salida .= 'Retenciones de IVA</caption>';
				$salida .= "<tr bgcolor='#e7e3e7'><td>Per&iacute;odo</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td></tr>";
				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['periodo'].'</td>';
					$salida .= '<td>'.$row['nrocomp'].'</td>';
					$salida .= "<td align='right'>".nformat($row['reiva']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table></td>';
			}

			$mSQL = "
				SELECT a.tipo_doc, a.numero, a.montonet,a.fecha FROM scst AS a WHERE a.transac=${dbtransac}
				UNION ALL
				SELECT a.tipo_doc, a.numero, a.totneto,a.fecha  FROM gser AS a WHERE a.transac=${dbtransac}";
			$query = $this->db->query($mSQL);
			if($query->num_rows() > 0){
				$salida .= $td1;
				$salida .= 'Gasto/Compra</caption>';
				$salida .= "<tr bgcolor='#e7e3e7'><td>Tipo</td><td align='center'>N&uacute;mero</td><td align='center'>Fecha</td><td align='center'>Monto</td></tr>";
				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['tipo_doc'].'</td>';
					$salida .= '<td>'.$row['numero'].  '</td>';
					$salida .= '<td align=\'center\'>'.dbdate_to_human($row['fecha']).   '</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['montonet']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table></td>';
			}

			// Movimientos Relacionados ITPPRO
			if($tipo_doc=='AB' || $tipo_doc=='AN' || $tipo_doc=='NC'){
				$mSQL = "SELECT tipo_doc, numero, monto, abono FROM itppro WHERE tipoppro=${dbtipo_doc} AND numppro=${dbnumero} AND cod_prv=${dbcod_prv}";
			}else{
				$mSQL = "SELECT tipoppro tipo_doc, numppro numero, monto, abono FROM itppro WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND cod_prv=${dbcod_prv}";
			}
			$query = $this->db->query($mSQL);

			if($query->num_rows() > 0){
				$saldo = 0;
				$salida .= $td1;
				$salida .= 'Movimientos Relacionados</caption>';
				$salida .= "<tr bgcolor='#e7e3e7'><td>Tp</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td><td align='center'>Abono</td></tr>";
				foreach ($query->result_array() as $row){
					$saldo += $row['abono'];
					$salida .= '<tr>';
					$salida .= '<td>'.$row['tipo_doc'].'</td>';
					$salida .= '<td>'.$row['numero'].  '</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['abono']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= "<tr bgcolor='#d7c3c7'><td colspan='4' align='center'><b>Monto Aplicado : ".nformat($saldo).'</b></td></tr>';
				$salida .= '</table></td>';

				if($this->secu->essuper()){
					if($saldo<=$monto && abs($saldo-$abonos)>0.05){
						$sql="UPDATE sprm SET abonos=${saldo} WHERE id=${id}";
						$this->db->simple_query($sql);
					}
				}
			}

			// Movimiento en Caja/Bancos
			$mSQL = "SELECT codbanc, tipo_op, numero, monto FROM bmov WHERE transac=${dbtransac} AND monto<>0";
			$query = $this->db->query($mSQL);
			$saldo = 0;
			if($query->num_rows() > 0){
				$salida .= $td1;
				$salida .= 'Movimiento en Caja y/o Bancos</caption>';
				$salida .= "<tr bgcolor='#e7e3e7'><td>Bco</td><td>Tipo</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td></tr>";
				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['codbanc'].'</td>';
					$salida .= '<td>'.$row['tipo_op'].'</td>';
					$salida .= '<td>'.$row['numero'].'</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table></td>';
			}

			// Prestamos PRMO
			$mSQL = "SELECT tipop, codban, if(observa2='',observa1,observa2) observa, monto FROM prmo WHERE transac=${dbtransac} AND clipro=${dbcod_prv} AND monto<>0";
			$query = $this->db->query($mSQL);
			$saldo = 0;
			if($query->num_rows() > 0){
				$salida .= $td1;
				$salida .= 'Otros movimientos</caption>';
				$salida .= "<tr bgcolor='#e7e3e7'><td></td><td>Bco</td><td>Observaci&oacute;n</td><td align='center'>Monto</td></tr>";
				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
					$salida .= '<td>'.$row['tipop'].'</td>';
					$salida .= '<td>'.$row['codban'].'</td>';
					$salida .= '<td>'.$row['observa'].'</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table></td>';
			}

			//Cruce de Cuentas
			$mSQL = "
				SELECT b.tipo tipo, b.proveed codcp, MID(b.nombre,1,25) nombre, a.onumero, SUM(a.monto) monto, b.numero, b.fecha
				FROM itcruc AS a 
				JOIN cruc AS b ON a.numero = b.numero
				WHERE b.proveed = ${dbcod_prv} AND a.onumero = '${tipo_doc}${numero}'
				UNION ALL
				SELECT b.tipo tipo, b.cliente codcp, MID(b.nomcli,1,25) nombre, a.onumero, a.monto, b.numero, b.fecha
				FROM itcruc AS a JOIN cruc AS b ON a.numero = b.numero
				WHERE b.cliente = ${dbcod_prv} AND b.transac = ${dbtransac} 
				ORDER BY onumero";
			$query = $this->db->query($mSQL);
			$saldo = 0;
			if( $query->num_rows() > 0 ){
				$salida .= $td1;
				$salida .= 'Cruce de Cuentas</caption>';
				$salida .= "<tr bgcolor='#e7e3e7'><td>Nombre</td><td>C&oacute;digo</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</td></tr>";
				foreach ($query->result_array() as $row){
					$salida .= '<tr>';
					$salida .= '<td>('.$row['tipo'].') '.$row['nombre'].'</td>';
					$salida .= '<td>'.$row['codcp'].'</td>';
					$salida .= '<td>'.$row['onumero'].'</td>';
					$salida .= '<td align=\'right\'>'.nformat($row['monto']).'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table></td>';
			}
		}
		echo $salida.'</tr></table>';
	}

	function sprmprint($id){
		$this->_sprmprint($id,'descargar');
	}

	function sprmprintxt($id){
		$this->_sprmprint($id,'descargartxt');
	}

	function _sprmprint($id,$opt){
		$dbid = $this->db->escape($id);
		$tipo = $this->datasis->dameval('SELECT tipo_doc FROM sprm WHERE id='.$dbid);

		switch($tipo){
			case 'NC':
				//Chequea si viene de una retencion
				$mSQL='SELECT a.id
				FROM riva AS a
				JOIN sprm AS b ON a.transac=b.transac AND a.emision=b.fecha
				WHERE (b.codigo IS NULL OR b.codigo="") AND b.id='.$dbid;
				$rivc_id = $this->datasis->dameval($mSQL);
				if(!empty($rivc_id)){
					redirect('formatos/'.$opt.'/RIVA/'.$rivc_id);
					break;
				}

				//Chequea si viene de un cruce de cuenta
				$mSQL='SELECT a.id
				FROM cruc AS a
				JOIN sprm AS b ON a.transac=b.transac AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$cruc_id=$this->datasis->dameval($mSQL);
				if(!empty($cruc_id)){
					redirect('formatos/'.$opt.'/CRUCDE/'.$cruc_id);
					break;
				}

				//Chequea si vino de scst
				$mSQL='
				SELECT a.id
				FROM scst AS a
				JOIN sprm AS b ON a.transac      = b.transac 
								  AND a.tipo_doc = "NC" 
								  AND a.numero   = b.numero 
								  AND a.recep    = b.fecha
				WHERE b.id='.$dbid;
				$scst_id=$this->datasis->dameval($mSQL);
				if(!empty($sfac_id)){
					redirect('formatos/'.$opt.'/COMPRA/'.$scst_id);
					break;
				}

				redirect('formatos/'.$opt.'/PPRONC/'.$id);

				break;
			case 'AN':
				redirect('formatos/'.$opt.'/PPROANC/'.$id);
				break;
			case 'AB':
				redirect('formatos/'.$opt.'/PPROABC/'.$id);
				break;
			case 'FC':
				//Chequea si vino de scst
				$mSQL='SELECT a.id
				FROM scst AS a
				JOIN sprm AS b ON a.transac=b.transac AND a.tipo_doc="FC" AND a.numero=b.numero AND a.recep=b.fecha
				WHERE b.id='.$dbid;
				$scst_id=$this->datasis->dameval($mSQL);
				if(!empty($sfac_id)){
					redirect('formatos/'.$opt.'/COMPRA/'.$scst_id);
					break;
				}

				//Chequea si vino de gser
				$mSQL='SELECT a.id
				FROM gser AS a
				JOIN sprm AS b ON a.transac=b.transac AND a.tipo_doc="FC" AND a.numero=b.numero AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$gser_id=$this->datasis->dameval($mSQL);
				if(!empty($gser_id)){
					redirect('formatos/'.$opt.'/GSER/'.$gser_id);
					break;
				}

				break;
			case 'ND':
				//Chequea si viene de una retencion IVA
				$mSQL='SELECT a.id
				FROM riva AS a
				JOIN sprm AS b ON a.transac=b.transac AND a.emision=b.fecha
				WHERE b.id='.$dbid;
				$rivc_id=$this->datasis->dameval($mSQL);
				if(!empty($rivc_id)){
					redirect('formatos/'.$opt.'/RIVA/'.$rivc_id);
					break;
				}

				//Chequea si viene de gser
				$mSQL='SELECT a.id
				FROM gser AS a
				JOIN sprm AS b ON a.transac=b.transac AND a.tipo_doc="ND" AND a.numero=b.numero AND a.fecha=b.fecha
				WHERE b.id='.$dbid;
				$gser_id=$this->datasis->dameval($mSQL);
				if(!empty($gser_id)){
					redirect('formatos/'.$opt.'/GSER/'.$gser_id);
					break;
				}

				break;
			default:
				echo 'Formato no definido';
		}
	}

	function impcheque($id_gser, $salida = 1){
		$dbid=$this->db->escape($id_gser);
		$fila=$this->datasis->damerow('SELECT a.banco,a.tipo_op,a.benefi,b.nombre,a.monto FROM sprm AS a JOIN sprv AS b ON a.cod_prv=b.proveed WHERE a.id='.$dbid);
		$fila['benefi']= trim($fila['benefi']);
		$fila['nombre']= trim($fila['nombre']);

		$banco  = Common::_traetipo($fila['banco']);

		if($banco!='CAJ' && $fila['tipo_op']=='CH'){
			$this->load->library('cheques');
			$nombre = (empty($fila['benefi']))? $fila['nombre']: $fila['benefi'];
			$monto  = $fila['monto'];
			$fecha  = date('Y-m-d');
			$banco  = $banco;
			$this->cheques->genera($nombre,$monto,$banco,$fecha,true, $salida);
		}else{
			echo 'Egreso no fue pagado con cheque de banco';
		}
	}


	//******************************************************************
	// Movimiento de Ajuste
	function fajuste(){
		$this->load->library('validation');
		$rt        = array('status'=>'B','msj'=>'');
		$proveed   = $this->input->post('proveed');
		$tipo_doc  = $this->input->post('tipo_doc');
		$numero    = trim($this->input->post('numero'));
		$monto     = floatval($this->input->post('monto'));
		$abonado   = floatval($this->input->post('abonado'));
		$iva       = floatval($this->input->post('miva'));
		$fecha     = $this->input->post('fecha');
		$dbproveed = $this->db->escape($proveed);

		$rowval = $this->datasis->damerow("SELECT proveed, nombre FROM sprv WHERE proveed=${dbproveed}");
		if(empty($rowval)){
			echo 'Registro de Proveedor no encontrado';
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
		$cod_prv  = $rowval['proveed'];
		$nombre   = $rowval['nombre'];
		if( empty( $numero) )
			$numero   = 'A'.$this->datasis->fprox_numero('npajuste',-1);
		else {
			$numero   = 'A'.substr($numero,-7);
			$hay = $this->datasis->dameval('SELECT count(*) FROM smov WHERE cod_cli='.$dbproveed.' AND tipo_doc="'.$tipo_doc.'" AND numero='.$this->db->escape($numero));
			if ( $hay > 0 ){
				$rt['msj'] = 'Numero de Movimiento Repetido';
				echo json_encode($rt);
				return false;
			}
		}
			
		$usuario  = $this->session->userdata('usuario');
		$transac  = $this->datasis->fprox_numero('ntransa');

		$data=array();
		$data['cod_prv']  = $cod_prv;
		$data['nombre']   = $nombre;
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


		$sql= $this->db->insert_string('sprm', $data);
		$ban=$this->db->simple_query($sql);
		if($ban==false){
			memowrite($sql,'sprv');
			$rt['msj']    = 'Error agregando el registro';
			echo json_encode($rt);
		}else{
			logusu('sprv',"Nota de ajuste ${tipo_doc} ${numero} CREADO, Proveedor: ${cod_prv}, Monto: ${monto}");
			$rt['status'] = 'A';
			$rt['msj']    = $cod_prv.' '.$fecha.' '.$monto.' '.$tipo_doc;
			echo json_encode($rt);
		}
	}

	//******************************************************************
	// Conversion de NC/ND a Fiscal
	function converncnd(){
		$id      = $this->input->post('id'); 
		$fecha   = $this->input->post('fecha'); 
		$numero  = $this->input->post('numero'); 
		$nfiscal = $this->input->post('nfiscal');
		$rt = array(
				'status' => 'A',
				'msj'    => 'Operacion exitosa',
				'pk'     => ''
			);
		$sprm = $this->datasis->damereg('SELECT * FROM sprm WHERE id='.$id);

		if( !in_array($sprm['tipo_doc'],['NC','ND'])){
			$rt['msj'] = 'Tipo_documento no es una NC o una ND';
			echo json_encode($rt);
			return;
		}

		$numeroo = $sprm['numero'];
		$data = [
			'fecha'   => $fecha,
			'vence'   => $fecha,
			'numero'  => $numero,
			'nfiscal' => $nfiscal
		];
		$this->db->where('id',$id);
		$this->db->update('sprm',$data);

		if ($sprm['tipo_doc'] == 'NC'){
			// Cambia en itppro
			$data = ['numppro'  => $numero];
			$this->db->where('transac',$sprm['transac']);
			$this->db->update('itppro',$data);
		}

		if ($sprm['tipo_doc'] == 'ND'){
			// Cambia en itppro
			$data = ['numero'  => $numero];
			$this->db->where('transac',$sprm['transac']);
			$this->db->where('numero', $numeroo );
			$this->db->update('itppro',$data);

			// Cambia en gser
			$data = ['numero'  => $numero];
			$this->db->where('transac',$sprm['transac']);
			$this->db->update('gser',$data);

			// Cambia en gitser
			$data = ['numero'  => $numero];
			$this->db->where('transac',$sprm['transac']);
			$this->db->update('gitser',$data);
		}
		echo json_encode($rt);
		
	}

	//******************************************************************
	// Data Edit
	function dataedit(){
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('', 'sprm');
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
		$transac    = $do->get('transac');
		$tipo_doc   = $do->get('tipo_doc');
		$cod_prv    = $do->get('cod_prv');
		$numero     = $do->get('numero');
		$reteiva    = $do->get('reteiva');
		$abonos     = floatval($do->get('abonos'));

		$dbid       = $this->db->escape($id);
		$dbtransac  = $this->db->escape($transac);
		$dbtipo_doc = $this->db->escape($tipo_doc);
		$dbcod_prv  = $this->db->escape($cod_prv);
		$dbnumero   = $this->db->escape($numero);
		$dbfecha    = $this->db->escape($do->get('fecha'));

		if(empty($transac)){
			$do->error_message_ar['pre_del']='Transaccion de origen deconocido, probablemente de migracion, contacte a soporte para realizar esta operacion.';
			return true;
		}

		if ( $this->datasis->traevalor('CPLAESTRICTO','Permite modificar asi este contabilizado') <> 'N' ) {
			$cana=$this->datasis->dameval("SELECT COUNT(*) AS cana FROM casi WHERE comprob=${dbtransac}");
			$cana=intval($cana);
			if($cana>0){
				$do->error_message_ar['pre_del']='El efecto ya esta en contabilidad, no puede ser modificado ni eliminado (Asiento '.$transac.').';
				return false;
			}
		}

		if($tipo_doc=='ND' || $tipo_doc=='NC'){
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM cruc WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento originado a partir de un cruce, debe eliminarlo por el modulo respectivo.';
				return false;
			}

			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM rivc WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento originado en retenciones de clientes, debe eliminarlo por el modulo respectivo.';
				return false;
			}

			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM apan WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento aplicado, reverse la aplicacion por el modulo respectivo.';
				return false;
			}
		}

		if($tipo_doc=='AN'){
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM ords WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Anticipo proveniente de una orden de servicio, debe eliminarla por el modulo respectivo.';
				return false;
			}

			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM ordc WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Anticipo proveniente de una orden de compra, debe eliminarla por el modulo respectivo.';
				return false;
			}

			if($abonos>0){
				$do->error_message_ar['pre_del']='Anticipo aplicado, no puede ser eliminado';
				return false;
			}
		}

		if($tipo_doc=='FC'){
			$do->error_message_ar['pre_del']='Factura proveniente de una compra o gasto, debe eliminarla del modulo respectivo.';
			return false;
		}

		if($tipo_doc=='ND'){
			$do->error_message_ar['pre_del']='Debe eliminarlo desde el modulo originario.';
			return false;
		}

		if($tipo_doc=='NC'){
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM scst WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento proveniente de compra, debe reversarlo por el modulo respectivo.';
				return false;
			}

			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM gser WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento proveniente de gasto, debe reversarlo por el modulo respectivo.';
				return false;
			}
		}

		if($tipo_doc=='AB'){
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM gser WHERE transac=${dbtransac} AND MID(cheque1,1,3)!='IDB'"));
			// Comprueba si el gasto corresponde a diferencial cambiario si es asi permite eliminarlo
			if($cana>0){
				$mSQL = '
				SELECT COUNT(*)
				FROM sprm AS a
				JOIN gser AS b
				JOIN gitser AS c
				ON a.transac = b.transac
				AND c.transac = a.transac 
				WHERE a.transac = '.$dbtransac.'
				AND a.tipo_doc = "AB"
				AND b.tipo_doc = "RE"
				AND c.codigo = "GFDICA"
				';
				$sql = $this->datasis->dameval($mSQL);
				if($sql>0){
					$this->db->query('DELETE FROM gser   WHERE transac='.$dbtransac);
					$this->db->query('DELETE FROM gitser WHERE transac='.$dbtransac);
				}else{
					//$do->error_message_ar['pre_del']='Abono proveniente de un gasto, debe eliminarlo del modulo respectivo.';
					//return false;
				}
			}
		}

		if($tipo_doc=='AB' || $tipo_doc=='AN'){
			//Chequea que no este conciliado
			$dbtransac = $this->db->escape($transac);
			$mSQL = "SELECT COUNT(*) AS cana
				FROM bmov AS a
				JOIN banc AS b ON a.codbanc=b.codbanc
				WHERE a.concilia >= fecha AND a.liable='S' AND a.transac=${dbtransac} AND a.status IS NOT NULL AND status<>'P' AND b.tbanco<>'CAJ'";

			$cana = $this->datasis->dameval($mSQL);
			$cana = intval($cana);
			if($cana>0){
				$do->error_message_ar['pre_del'] = $do->error_message_ar['delete']='No se puede anular el efecto por pagos ya conciliados.';
				return false;
			}
			//Fin del chequeo de la conciliacion
		}

		return true;
	}

	function _post_delete($do){
		$transac    = $do->get('transac');
		$tipo_doc   = $do->get('tipo_doc');
		$numero     = $do->get('numero');
		$cod_prv    = $do->get('cod_prv');
		$abonos     = floatval($do->get('abonos'));

		$dbtransac  = $this->db->escape($transac);
		$dbtipo_doc = $this->db->escape($tipo_doc);
		$dbnumero   = $this->db->escape($numero);
		$tasadia = round($this->datasis->tasadolar(),2); //adele
		$decimales = $this->datasis->decimalesdolar(); //adele
		$laplica    = array();

		//Deshace las aplicaciones del efecto a eliminar
		$benef= $this->datasis->dameval('SELECT benefi FROM gser WHERE transac ='.$this->db->escape($transac));
		if($benef == 'IGTFP'){
			$mSQL = "
			SELECT tipo_doc,numero,numppro,tipoppro,monto,abono,cod_prv,fecha,reteiva 
			FROM itppro 
			WHERE transac=${dbtransac} AND tipoppro != 'NC'";
		}else{
			$mSQL = "
			SELECT tipo_doc,numero,numppro,tipoppro,monto,abono,cod_prv,fecha,reteiva 
			FROM itppro 
			WHERE transac=${dbtransac}";
		}
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$it_tipo_doc= $this->db->escape($row->tipo_doc);
			$it_cod_prv = $this->db->escape($row->cod_prv);
			$it_numero  = $this->db->escape($row->numero);
			$it_fecha   = $this->db->escape($row->fecha);
			$it_reteiva = floatval($row->reteiva);
			$it_abono   = floatval($row->abono);
			$laplica[]  = $row->tipo_doc.$row->numero.'/'.$it_abono;

			$monto=$it_abono;

			/*Eliminado pq no cuadraba para el caso de las NC
			if($tipo_doc='NC'){
				$monto=$it_abono-$it_reteiva;
			}else{
				$monto=$it_abono;
			}*/

			$mSQL="UPDATE sprm SET abonos=abonos-(${monto}), abonosd= ROUND(abonosd-(${monto})/$tasadia,$decimales) WHERE tipo_doc=${it_tipo_doc} AND numero=${it_numero} AND cod_prv=${it_cod_prv}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sprm'); }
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
			$this->datasis->actusal($row->codbanc, $sfecha, $it_monto);
			//$mSQL  = "UPDATE bmov SET liable='N', anulado='S' ";
			$mSQL = "DELETE FROM bmov WHERE id=${it_id}";
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'sprm'); }
		}
		//Fin de la eliminacion de los movimientos de banco

		//Anula la retencion de IVA
		if(intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM riva WHERE transac=${dbtransac}")) > 0){
			$mTRANULA = '_'.$this->datasis->fprox_numero('rivanula',7);
			$this->db->simple_query("UPDATE riva SET transac='${mTRANULA}' WHERE transac=${dbtransac}");
		}
		//Fin de la anulacion de iva

		$mSQL="DELETE FROM itppro WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'sprm'); }

		$mSQL="DELETE FROM sprm WHERE transac=${dbtransac} AND tipo_doc IN ('AB','ND','NC')";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'sprm'); }

		//Elimina el gasto asociado
		
		$mSQL="DELETE FROM gser WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'sprm'); }

		$mSQL="DELETE FROM gitser WHERE transac=${dbtransac}";
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'sprm'); }
		//Fin de la eliminacion del gasto asociado

		$lista = implode(', ',$laplica);
		$fecha = $do->get('fecha');
		$mmonto= $do->get('monto');

		$tipodesc='';
		if($tipo_doc=='NC'){
			$tipodesc='Nota de credito';
		}elseif($tipo_doc=='AB'){
			$tipodesc='Abono';
		}elseif($tipo_doc=='AN'){
			$tipodesc='Anticipo';
		}else{
			$tipodesc='Pago';
		}
		logusu('sprm',"${tipodesc} ${tipo_doc}${numero} ELIMINADO, Fecha: ${fecha}, Proveedor: ${cod_prv}, Monto: ${mmonto}, Abonos: ${abonos}, Transac: ${transac}, Aplicaciones: ${lista}");
	}

	function _post_insert($do){
		$primary =implode(',',$do->pk);
		logusu('sprm',"Efecto id:$primary CREADO");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu('sprm',"Efecto id:${primary} MODIFICADO");
	}

	//******************************************************************
	// Selecciona proveedor
	function selsprv(){
		$this->rapyd->load('dataform');
		$apanpuede=$this->datasis->sidapuede('APAN','INCLUIR%');
		$crucpuede=$this->datasis->sidapuede('CRUC','INCLUIR%');

		$script="
		var vcrucli='';
		var vnomcli='';
		$('#desde').datepicker({dateFormat:'dd/mm/yy'});
		$('#hasta').datepicker({dateFormat:'dd/mm/yy'});

		$('#df1').keypress(function(e){
			if(e.which == 13) return false;
		});

		$('#cod_prv').autocomplete({
			source: function( req, add){
				$.ajax({
					url:  '".site_url('ajax/buscasprv')."',
					type: 'POST',
					dataType: 'json',
					data: {'q':req.term},
					success:
						function(data){
							var sugiere = [];
							if(data.length==0){
								$('#id_sprv').val('');

								$('#nombre').val('');
								$('#nombre_val').text('');

								$('#rifci').val('');
								$('#rifci_val').text('');

								$('#direc').val('');
								$('#direc_val').text('');

								$('#saldo_val').text('');
							}else{
								if(data[0].proveed==$('#cod_prv').val()){
									$('#cod_prv').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
									$('#cod_prv').autocomplete('close');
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
				$('#cod_prv').attr('readonly', 'readonly');

				var info='';
				$('#id_sprv').val(ui.item.id);

				$('#nombre').val(ui.item.nombre);
				$('#nombre_val').text(ui.item.nombre);

				$('#rifci').val(ui.item.rif);
				$('#rifci_val').text(ui.item.rif);

				$('#cod_prv').val(ui.item.proveed);

				$('#direc').val(ui.item.direc);
				$('#direc_val').text(ui.item.direc);
				setTimeout(function(){ $('#cod_prv').removeAttr('readonly'); }, 1500);

				var saldo= $.parseJSON($.ajax({ type: 'POST',dataType: 'json', url: '".site_url($this->url.'ajaxsaldo')."/'+ui.item.id, async: false, data: {cod_prv: ui.item.proveed}}).responseText);

				$('#saldo_val').text(nformat(saldo.debe,2));

				$('#haber_val').text(nformat(saldo.haber,2));";
				if($apanpuede){
					$script.="if(saldo.haber > 0){ info = info+'El proveedor presenta AN/NC pendiente por <a href=\'#\' onclick=\'aplcli()\'>aplicar</a>.'; }";
				}else{
					$script.="if(saldo.haber > 0){ info = info+'El proveedor presenta AN/NC pendiente por aplicar.'; }";
				}
				if($crucpuede){
					$script.="if(saldo.cruce > 0){ vcrucli=saldo.cliente; vnomcli=saldo.nomcli; if(info.length>0) info = info+'<br>'; info = info+'El proveedor presenta efectos para <a href=\'#\' onclick=\'crucli()\'>cruzar</a>.'; }";
				}else{
					$script.="if(saldo.cruce > 0){ if(info.length>0) info = info+'<br>'; info = info+'El proveedor presenta efectos para cruzar.'; }";
				}
			$script.=" $('#info').html(info); } });";

		$form = new DataForm($this->url.'sclise/process');
		$form->proveed = new inputField('Proveedor', 'cod_prv');

		$form->id = new hiddenField('', 'id_sprv');
		$form->id->in='proveed';

		$form->nombre = new freeField('Nombre','nombre','<b id=\'nombre_val\'></b>');
		$form->rif    = new freeField('RIF','rif','<b id=\'rifci_val\'></b>');
		$form->direc  = new freeField('Direcci&oacute;n','direc','<b id=\'direc_val\'></b>');
		$form->haber  = new freeField('Monto aplicable','aplsando','<b style="font-size:1.5em;color:#04B404;" id=\'haber_val\'></b>');
		$form->saldo  = new freeField('Saldo','saldo','<b style="font-size:2em" id=\'saldo_val\'></b>');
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
				$.post("'.site_url('finanzas/apan/deproveed/create').'",
				function(data){
					$("#fedita").dialog( {height: 500, width: 750, title: "Aplicacion de Anticipo a Proveedor"} );
					$("#fedita").html(data);
					$("#fedita").dialog( "open" );

					var cod_prv = $("#cod_prv").val();
					$("#clipro").val(cod_prv);
					$("#clipro").focus();
					$("#clipro").autocomplete("search", cod_prv);

					$("#fsprvsel").dialog( "close" );
				});
			}';
		}

		if($crucpuede){
			$script .= '
			function crucli(){
				$.post("'.site_url('finanzas/cruc/declipro/create').'",
				function(data){
					var cod_prv = $("#cod_prv").val();
					var nombre  = $("#nombre_val").text();
					$("#fsprvsel").dialog("close");

					$("#fedita").dialog( {height: 550, width: 620, title: "Cruce de cuenta C-P"} );
					$("#fedita").html(data);
					$("#fedita").dialog("open");

					$("#cliente").val(cod_prv);
					$("#nomcli").val(nombre);
					$("#nomcli_val").text(nombre);
					$("#cliente").focus();
					//$("#cliente").autocomplete("search", cod_prv);
					post_cli();

					$("#proveed").val(vcrucli);
					$("#nombre").val(vnomcli);
					$("#nombre_val").text(vnomcli);
					$("#proveed").focus();
					//$("#proveed").autocomplete("search", vcrucli);
					post_prv();

				});
			}
			';
		}
		$form->script($script);
		$form->build_form();
		echo $form->output;
	}

	//******************************************************************
	// 
	function ajaxsaldo(){
		$cod_prv = $this->input->post('cod_prv');

		$rt=array('debe'=>0,'haber'=>0, 'cruce'=>0, 'cliente'=>'', 'nomcli'=>'');
		if($cod_prv!==false){
			$this->db->select_sum('a.monto - a.abonos','saldo');
			$this->db->from('sprm AS a');
			$this->db->where('a.cod_prv',$cod_prv);
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
			$q=$this->db->get();
			$row = $q->row_array();
			$rt['debe']= floatval($row['saldo']);

			$this->db->select_sum('a.monto - a.abonos','haber');
			$this->db->from('sprm AS a');
			$this->db->where('a.cod_prv',$cod_prv);
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('AN','NC'));
			$q=$this->db->get();
			$row = $q->row_array();
			$rt['haber']= floatval($row['haber']);

			$dbcod_prv = $this->db->escape($cod_prv);
			$rowval=$this->datasis->damerow("SELECT TRIM(a.cliente) AS cliente, TRIM(b.nombre) AS nombre FROM sprv AS a JOIN scli AS b ON a.cliente=b.cliente WHERE a.proveed=${dbcod_prv}");
			if(!empty($rowval)){
				$cliente= $rowval['cliente'];
				$nombre = $rowval['nombre'];

				$this->db->select_sum('a.monto - a.abonos','saldo');
				$this->db->from('smov AS a');
				$this->db->where('a.cod_cli',$cliente);
				$this->db->where('a.monto > a.abonos');
				$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
				$q=$this->db->get();
				$row = $q->row_array();
				$debe = floatval($row['saldo']);

				$this->db->select_sum('a.monto - a.abonos','haber');
				$this->db->from('smov AS a');
				$this->db->where('a.cod_cli',$cliente);
				$this->db->where('a.monto > a.abonos');
				$this->db->where_in('a.tipo_doc',array('NC','AN'));
				$q=$this->db->get();
				$row = $q->row_array();
				$haber = floatval($row['haber']);

				$rt['cruce']   = ($debe>$haber)? $debe-$haber : 0;
				$rt['cliente'] = $cliente;
				$rt['nomcli']  = (preg_match('//u', $nombre))? $nombre : utf8_encode($nombre);
			}
		}

		header('Content-Type: application/json');
		echo json_encode($rt);
	}

	//******************************************************************
	// Nota de credito a factura pagada
	function ncppro(){
		$this->rapyd->load('dataedit');

		$edit = new DataEdit('Nota de credito a proveedor', 'sprm');
		$edit->on_save_redirect=false;

		$edit->pre_process('insert' , '_pre_ncppro_insert');
		$edit->pre_process('update' , '_pre_ncppro_update');
		$edit->pre_process('delete' , '_pre_ncppro_delete');
		$edit->post_process('insert', '_post_ncppro_insert');

		$edit->cod_prv = new inputField('Proveedor','cod_prv');
		$edit->cod_prv->rule ='existesprv|trim';
		$edit->cod_prv->size =8;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->type='inputhidden';
		$edit->nombre->in='cod_prv';

		$edit->sprvreteiva = new hiddenField('','sprvreteiva');

		$edit->codigo = new  dropdownField('Motivo', 'codigo');
		$edit->codigo->option('','Seleccionar');
		$edit->codigo->options('SELECT TRIM(codigo) AS cod, nombre FROM botr WHERE tipo=\'P\' ORDER BY nombre');
		$edit->codigo->style='width:200px;';
		$edit->codigo->rule ='required';

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->size =12;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue=date('Y-m-d');
		$edit->fecha->calendar = false;
		$edit->fecha->rule ='chfecha|valid_date';

		$edit->observa1 = new  textareaField('Concepto:','observa1');
		$edit->observa1->cols = 70;
		$edit->observa1->rows = 2;
		$edit->observa1->style='width:100%;';

		$edit->observa2 = new  textareaField('','observa2');
		$edit->observa2->cols = 70;
		$edit->observa2->rows = 2;
		$edit->observa2->style='width:100%;';
		$edit->observa2->when=array('show');

		$edit->nfiscal = new inputField('Control F&iacute;scal','nfiscal');
		$edit->nfiscal->rule='required';
		$edit->nfiscal->size =15;
		$edit->nfiscal->maxlength =17;

		$edit->serie = new inputField('N&uacute;mero','serie');
		$edit->serie->rule='required';
		$edit->serie->size =15;
		$edit->serie->maxlength =17;

		$edit->afecta = new inputField('#Fac.Afectada','afecta');
		$edit->afecta->rule='required';
		$edit->afecta->size =15;

		$edit->fecapl = new dateonlyField('Fecha de emisi&oacute;n','fecapl');
		$edit->fecapl->size =12;
		$edit->fecapl->maxlength =8;
		$edit->fecapl->insertValue=date('Y-m-d');
		$edit->fecapl->calendar = false;
		$edit->fecapl->rule ='chfecha|required';

		$edit->depto = new  dropdownField('Departamento', 'depto');
		$edit->depto->option('','Seleccionar');
		$edit->depto->options('SELECT depto,CONCAT_WS(\'-\',depto,TRIM(descrip)) AS descrip FROM dpto WHERE tipo=\'G\' ORDER BY descrip');
		$edit->depto->style='width:200px;';
		$edit->depto->rule ='required';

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

		//bases de los impuestos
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
		//fin de las bases de los impuestos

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

		$edit->reteiva = new inputField('Ret. IVA','reteiva');
		$edit->reteiva->rule      ='max_length[17]|numeric';
		$edit->reteiva->css_class ='inputnum';
		$edit->reteiva->size      =19;
		$edit->reteiva->maxlength =17;
		$edit->reteiva->insertValue='0';
		$edit->reteiva->rule='condi_required|callback_chobligatipo[NC]|positive';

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

		$edit->monto = new inputField('Total','monto');
		$edit->monto->rule='required|max_length[17]|numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;
		$edit->monto->type='inputhidden';

		//Campos comodines
		$edit->sprvreteiva = new hiddenField('','sprvreteiva');
		$edit->aplrete     = new hiddenField('','aplrete');
		//Fin de los campos comodines

		$edit->tipo_doc= new autoUpdateField('tipo_doc','NC', 'NC');
		$edit->usuario = new autoUpdateField('usuario' ,$this->secu->usuario(),$this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'    ,date('H:i:s'), date('H:i:s'));

		$arr_ptasa = array();
		$edit->apltasa = new dropdownField('', 'apltasa');
		$mSQL='SELECT fecha,tasa,redutasa,sobretasa FROM civa ORDER BY fecha DESC LIMIT 3';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$arr_ptasa[] = array(floatval($row->tasa),floatval($row->redutasa),floatval($row->sobretasa));
			$edit->apltasa->option($row->fecha,dbdate_to_human($row->fecha));
		}
		$edit->apltasa->onchange = 'chapltasa()';
		$edit->apltasa->style    = 'width:100px;';
		$edit->apltasa->rule     = 'required';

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
			$conten['json_ptasa']= json_encode($arr_ptasa);
			$conten['form']      =& $edit;
			$conten['title']     = heading('Nota de cr&eacute;dito a factura pagada a proveedor');
			$this->load->view('view_ncppro', $conten);
		}

	}
	//-----------------------------------------
	// Fin Nota de credito a factura pagada
	//-----------------------------------------


	//******************************************************************
	//
	function _pre_ncppro_insert($do){
		$montasa   = floatval($do->get('montasa'  ));
		$monredu   = floatval($do->get('monredu'  ));
		$monadic   = floatval($do->get('monadic'  ));
		$tasa      = floatval($do->get('tasa'     ));
		$reducida  = floatval($do->get('reducida' ));
		$sobretasa = floatval($do->get('sobretasa'));
		$exento    = floatval($do->get('exento'   ));
		$fecha     = $do->get('fecha');
		$serie     = $do->get('serie');
		$numero    = substr($serie ,(-1)*$this->datasis->long);
		$tipo_doc  = 'NC';//$do->get('tipo_doc');
		$cod_prv   = $do->get('cod_prv');
		$afecta    = $do->get('afecta');
		$codigo    = $do->get('codigo');

		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$reduiva  = floatval($do->get('reduiva'));
			$rebamonto= round($reduiva*$montasa/100,2);
		}else{
			$reduiva = $rebamonto = 0;
		}

		$impuesto= $tasa+$reducida+$sobretasa;
		$monto   = $montasa+$monredu+$monadic+$tasa+$reducida+$sobretasa+$exento-$rebamonto;

		if($monto<=0){
			$do->error_message_ar['pre_ins']='No se coloco monto';
			return false;
		}

		$dbcod_prv = $this->db->escape($cod_prv);
		$dbnumero  = $this->db->escape($numero);
		$dbtipo_doc= $this->db->escape($tipo_doc);
		$dbafecta  = $this->db->escape($afecta);
		$dbserie   = $this->db->escape($serie);

		$cana =0;
		$mSQL ="
			SELECT COUNT(*) AS cana
			FROM scst AS a
			LEFT JOIN sprm AS b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero AND a.transac=b.transac AND a.proveed=b.cod_prv
			WHERE a.tipo_doc='FC' AND a.proveed=${dbcod_prv} AND a.serie=${dbafecta} AND (b.monto-b.abonos<${monto} OR b.monto IS NULL)";
		$cana+= intval($this->datasis->dameval($mSQL));
		$mSQL ="
			SELECT COUNT(*) AS cana
			FROM gser AS a
			LEFT JOIN sprm AS b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero AND a.transac=b.transac AND a.proveed=b.cod_prv
			WHERE a.tipo_doc='FC' AND a.proveed=${dbcod_prv} AND a.serie=${dbafecta} AND (b.monto-b.abonos<${monto} OR b.monto IS NULL)";
		$cana+= intval($this->datasis->dameval($mSQL));
		if($cana<=0){
			$do->error_message_ar['pre_ins']='La factura afectada no esta pagada o tiene saldo suficiente para que se le aplique la nota';
			return false;
		}

		$mSQL = "SELECT COUNT(*) AS cana FROM sprm WHERE cod_prv=${dbcod_prv} AND tipo_doc=${dbtipo_doc} AND numero=${dbnumero}";
		$cana = intval($this->datasis->dameval($mSQL));
		if($cana>0){
			$do->error_message_ar['pre_ins']='Ya existe una nota de credito con el mismo proveedor y el mismo numero '.$numero;
			return false;
		}

		$transac   = $this->datasis->prox_sql('ntransa' ,$this->datasis->long);
		$mcontrol  = $this->datasis->prox_sql('nsprm'   ,$this->datasis->long);
		$mncausado = $this->datasis->prox_sql('ncausado',$this->datasis->long);

		$do->rm_get('aplrete');
		$do->rm_get('sprvreteiva');

		$do->set('tipo_doc', 'NC');
		$do->set('transac' , $transac);
		$do->set('numero'  , $numero);
		$do->set('vence'   , $fecha);
		$do->set('causado' , $mncausado);
		$do->set('negreso' , '');
		$do->set('ndebito' , '');
		$do->set('monto'   , $monto);
		$do->set('impuesto', $impuesto);
		$do->set('reten'   , 0 );
		$do->set('ppago'   , 0 );
		$do->set('control' , $mcontrol);
		$do->set('cambio'  , 0 );
		$do->set('nfiscal' , '') ;
		$do->set('mora'    , 0 );
		$do->set('comprob' , '');
		$do->set('banco'   , '');
		$do->set('tipo_op' , '');
		$do->set('numche'  , '');
		$do->set('benefi'  , '');
		$do->set('posdata' , '');
		$do->set('abonos'  , 0);
		$do->set('fecdoc'  ,$fecha);
		$do->set('posdata' ,$fecha);

		$dbcodigo = $this->db->escape($codigo);
		$do->set('descrip' ,$this->datasis->dameval("SELECT TRIM(nombre) AS val FROM botr WHERE codigo=${dbcodigo}"));

	}

	function _post_ncppro_insert($do){
		$this->_post_pprv_insert($do);
	}

	function _pre_ncppro_update($do){
		return false;
	}

	function _pre_ncppro_delete($do){
		return false;
	}

	//******************************************************************
	// Inicio anticipo a proveedor NC
	function pprovan($id_sprv){
		$id_sprv = intval($id_sprv);
		$row     = $this->datasis->damerow('SELECT proveed,nombre,rif FROM sprv WHERE id='.$id_sprv);
		if(empty($row)){
			echo 'El usuario debe tener registrado un cajero para poder usar este modulo';
			return '';
		}

		$desde = $this->input->post('desde');
		$hasta = $this->input->post('hasta');

		$proveed     = $row['proveed'];
		$sprv_nombre = $row['nombre'];
		$sprv_rif    = $row['rif'];


		//Retencion de IVA semanal
		$rivafechai = date('Ymd',strtotime('last Monday'));
		$rivafechac = date('Ymd',strtotime('next Monday -1 day'));
		//Fin retenciones Semanales

		$this->rapyd->load('dataobject','datadetails');

		$do = new DataObject('sprm');
		$do->rel_one_to_many('itppro', 'itppro', array(
			'tipo_doc'=>'tipoppro',
			'numero'  =>'numppro',
			'cod_prv' =>'cod_prv',
			'transac' =>'transac')
		);
		$do->order_by('itppro','itppro.fecha');

		$edit = new DataDetails('Pago a proveedor', $do);
		$edit->on_save_redirect=false;
		$edit->set_rel_title('itppro', 'Efecto <#o#>');
		//$edit->set_rel_title('sfpa'  , 'Forma de pago <#o#>');

		$edit->pre_process('insert' , '_pre_pprv_insert_old');
		$edit->pre_process('update' , '_pre_pprv_update');
		$edit->pre_process('delete' , '_pre_pprv_delete');
		$edit->post_process('insert', '_post_pprv_insert_old');
		//$edit->post_process('delete', '_post_pprv_delete');
		
		//Tasa Dolar
		/*cambios aqui tasas*/ 
		$edit->tasaaplica = new inputField('USD','tasaaplica');
		$edit->tasaaplica->rule = 'required';
		$edit->tasaaplica->style= 'width:120px;text-align:right;font-weight:bold;color:#000000;background-color:#D9EAF4;border-width: 1px;border-style: rige;';
		$edit->tasaaplica->insertValue=number_format($this->datasis->tasadolar(), 5, '.', '');
		$edit->tasaaplica->size = 20;
		$edit->tasaaplica->maxlength = 28;
		$edit->tasaaplica->onfocus  = 'focodolar();';
		//
		
		//Tasa Euro
		$edit->tasaaplicae = new inputField('EUR','tasaaplicae');
		$edit->tasaaplicae->rule = 'required';
		$edit->tasaaplicae->style= 'width:120px;text-align:right;font-weight:bold;color:#000000;background-color:#D9EAF4;border-width: 1px;border-style: rige;';
		$edit->tasaaplicae->insertValue=number_format($this->datasis->tasaeuro(), 5, '.', '');
		$edit->tasaaplicae->size = 20;
		$edit->tasaaplicae->maxlength = 28;
		//
		
		//Tasa Pesos
		$edit->tasaaplicap = new inputField('COP','tasaaplicap');
		$edit->tasaaplicap->rule = 'required';
		$edit->tasaaplicap->style= 'width:120px;text-align:right;font-weight:bold;color:#000000;background-color:#D9EAF4;border-width: 1px;border-style: rige;';
		$edit->tasaaplicap->insertValue=number_format($this->datasis->tasapeso(), 6, '.', '');
		$edit->tasaaplicap->size = 20;
		$edit->tasaaplicap->maxlength = 28;
		//

		$edit->cod_prv = new hiddenField('Proveedor','cod_prv');
		$edit->cod_prv->rule ='existesprv';
		$edit->cod_prv->size =7;
		$edit->cod_prv->insertValue=$proveed;
		$edit->cod_prv->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='max_length[40]';
		$edit->nombre->size =42;
		$edit->nombre->maxlength =40;

		$edit->tipo_doc = new  dropdownField('Tipo doc.', 'tipo_doc');
		$edit->tipo_doc->option('AB','Abono');
		$edit->tipo_doc->option('NC','Nota de credito');
		$edit->tipo_doc->option('AN','Anticipo');
		$edit->tipo_doc->onchange='chtipodoc()';
		$edit->tipo_doc->style='width:140px;';
		$edit->tipo_doc->rule ='enum[AB,NC,AN]|required';

		$edit->codigo = new  dropdownField('Motivo', 'codigo');
		$edit->codigo->option('','Seleccionar');
		$edit->codigo->options('SELECT TRIM(codigo) AS cod, nombre FROM botr WHERE tipo=\'P\' ORDER BY nombre');
		$edit->codigo->style='width:200px;';
		$edit->codigo->rule ='condi_required|callback_chobligatipo[NC]';

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='max_length[8]';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->size =12;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue=date('Y-m-d');
		$edit->fecha->calendar = false;
		$edit->fecha->rule ='condi_required|chfecha';
		$edit->fecha->onchange = 'fechadocu();';
		
		$edit->aplicadfic = new  dropdownField('Aplica Dif.Cambio', 'aplicadfic');
		$edit->aplicadfic->option('S','Si');
		$edit->aplicadfic->option('N','No');
		$edit->aplicadfic->onchange='aplicadifcambio()';
		$edit->aplicadfic->style='width:50px;';

		$edit->fecapl = new dateonlyField('Fecha de emisi&oacute;n','fecapl');
		$edit->fecapl->size =12;
		$edit->fecapl->maxlength =8;
		$edit->fecapl->insertValue=date('Y-m-d');
		$edit->fecapl->calendar = false;
		$edit->fecapl->rule ='chfecha|required';

		$edit->monto = new inputField('Total a pagar Bs','monto');
		$edit->monto->rule='max_length[17]|numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;
		$edit->monto->type='inputhidden';
		$edit->monto->onkeyup ='montodolar()';

		$edit->observa1 = new  textareaField('Concepto:','observa1');
		$edit->observa1->cols = 70;
		$edit->observa1->rows = 2;
		$edit->observa1->style='width:100%;';

		$edit->observa2 = new  textareaField('','observa2');
		$edit->observa2->cols = 70;
		$edit->observa2->rows = 2;
		$edit->observa2->style='width:100%;';
		$edit->observa2->when=array('show');

		$edit->depto = new  dropdownField('Asignar a departamento', 'depto');
		$edit->depto->option('','Seleccionar');
		$edit->depto->options('SELECT depto,CONCAT_WS(\'-\',depto,TRIM(descrip)) AS descrip FROM dpto WHERE tipo IN (\'G\',\'A\') ORDER BY descrip');
		$edit->depto->style='width:180px;';
		$edit->depto->rule ='condi_required|callback_chdepto';

		$edit->usuario = new autoUpdateField('usuario' ,$this->secu->usuario(),$this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'    ,date('H:i:s'), date('H:i:s'));

		//Campos propios de las NC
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


		//Campos comodines
		$arr_ptasa = array();
		$edit->apltasa = new dropdownField('', 'apltasa');
		$mSQL='SELECT fecha,tasa,redutasa,sobretasa FROM civa ORDER BY fecha DESC LIMIT 3';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$arr_ptasa[] = array(floatval($row->tasa),floatval($row->redutasa),floatval($row->sobretasa));
			$edit->apltasa->option($row->fecha,dbdate_to_human($row->fecha));
		}
		$edit->apltasa->onchange='chapltasa()';
		$edit->apltasa->style='width:100px;';
		$edit->apltasa->rule='condi_required|callback_chobligatipo[NC]';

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
		//Fin de los comodines

		$edit->serie = new inputField('N&uacute;mero','serie');
		$edit->serie->rule='condi_required|callback_chnumrep|trim';
		$edit->serie->size =15;
		$edit->serie->maxlength =17;

		$edit->nfiscal = new inputField('Control F&iacute;scal','nfiscal');
		$edit->nfiscal->rule='condi_required|callback_chobligatipo[NC]';
		$edit->nfiscal->size =15;
		$edit->nfiscal->maxlength =17;

		$edit->montasa = new inputField('Montasa','montasa');
		$edit->montasa->rule      ='max_length[17]|numeric|positive';
		$edit->montasa->css_class ='inputnum';
		$edit->montasa->size      =19;
		$edit->montasa->maxlength =17;
		$edit->montasa->rule='condi_required|callback_chobligatipo[NC]';

		$edit->monredu = new inputField('Monredu','monredu');
		$edit->monredu->rule      ='max_length[17]|numeric|positive';
		$edit->monredu->css_class ='inputnum';
		$edit->monredu->size      =19;
		$edit->monredu->maxlength =17;
		$edit->monredu->rule='condi_required|callback_chobligatipo[NC]';

		$edit->monadic = new inputField('Monadic','monadic');
		$edit->monadic->rule      ='max_length[17]|numeric|positive';
		$edit->monadic->css_class ='inputnum';
		$edit->monadic->size      =19;
		$edit->monadic->maxlength =17;
		$edit->monadic->rule='condi_required|callback_chobligatipo[NC]';

		$edit->tasa = new inputField('general','tasa');
		$edit->tasa->rule      ='max_length[17]|numeric';
		$edit->tasa->css_class ='inputnum';
		$edit->tasa->size      =12;
		$edit->tasa->maxlength =17;
		$edit->tasa->rule='condi_required|callback_chobligatipo[NC]|callback_chmontasa[G]';

		$edit->reducida = new inputField('reducida','reducida');
		$edit->reducida->rule      ='max_length[17]|numeric|positive';
		$edit->reducida->css_class ='inputnum';
		$edit->reducida->size      =12;
		$edit->reducida->maxlength =17;
		$edit->reducida->rule='condi_required|callback_chobligatipo[NC]|callback_chmontasa[R]';

		$edit->sobretasa = new inputField('adicional','sobretasa');
		$edit->sobretasa->rule      ='max_length[17]|numeric|positive';
		$edit->sobretasa->css_class ='inputnum';
		$edit->sobretasa->size      =12;
		$edit->sobretasa->maxlength =17;
		$edit->sobretasa->rule='condi_required|callback_chobligatipo[NC]|callback_chmontasa[A]|positive';

		$edit->exento = new inputField('exento','exento');
		$edit->exento->rule      ='max_length[17]|numeric';
		$edit->exento->css_class ='inputnum';
		$edit->exento->size      =19;
		$edit->exento->maxlength =17;
		$edit->exento->rule='condi_required|callback_chobligatipo[NC]|positive';

		$edit->reteiva = new inputField('Ret. IVA','reteiva');
		$edit->reteiva->rule      ='max_length[17]|numeric';
		$edit->reteiva->css_class ='inputnum';
		$edit->reteiva->size      =19;
		$edit->reteiva->maxlength =17;
		$edit->reteiva->insertValue='0';
		$edit->reteiva->rule='condi_required|callback_chobligatipo[NC]|positive';

		$edit->afecta = new inputField('Factura Afectada','afecta');
		$edit->afecta->rule='callback_chafectanc|trim';
		$edit->afecta->size =15;

		//Para la retencion de iva si aplica
		$contribu= trim($this->datasis->traevalor('CONTRIBUYENTE'));
		$rif     = trim($this->datasis->traevalor('RIF'));
		if($contribu=='ESPECIAL' && strtoupper($rif[0])!='V'){
			$por_rete=$this->datasis->dameval('SELECT reteiva FROM sprv WHERE proveed='.$this->db->escape($proveed));
			if($por_rete!=100){
				$por_rete=0.75;
			}else{
				$por_rete=$por_rete/100;
			}
		}else{
			$por_rete=-1;
		}
		//fin de la retencion

		//Fin de los campos para la nc

		//Detalle del pago
		$edit->banco = new dropdownField('Banco', 'banco');
		$edit->banco->option('','Seleccionar');
		$edit->banco->options('SELECT TRIM(codbanc) AS codbanc,CONCAT_WS(\' \',TRIM(codbanc),TRIM(banco),numcuent) FROM banc ORDER BY banco');
		$edit->banco->style  = 'width:150px;';
		$edit->banco->rule   = 'condi_required|callback_chbanc';
		$edit->banco->onchange = 'bancos();';
		
		$edit->moneda = new inputField('Monda', 'moneda');
	    $edit->moneda->size        = 5;
	    $edit->moneda->status      = 'modify';
	    $edit->moneda->insertValue = 'VES';
	    $edit->moneda->style       = 'text-align:center;font-weight:bold;';

		$edit->tipo_op = new  dropdownField('Tipo', 'tipo_op');
		$edit->tipo_op->option('ND','Nota de debito');
		$edit->tipo_op->option('CH','Cheque');
		$edit->tipo_op->style='width:100px;';
		$edit->tipo_op->rule ='condi_required|enum[CH,ND,NC]|callback_chtipoop';

		$edit->numche = new inputField('N&uacute;mero', 'numche');
		$edit->numche->size     = 8;
		$edit->numche->style      = 'width:100px;';
		$edit->numche->rule     = 'condi_required|callback_chbmovrep';
		//benefi aqui
		$edit->benefi = new inputField('Beneficiario', 'benefi');
		$edit->benefi->size       = 12;
		$edit->benefi->rule       = 'condi_required|callback_chtipo';
		$edit->benefi->style      = 'width:90%;';
		$edit->benefi->insertValue= $sprv_nombre;
		
		//Dolar
		$edit->mdivisa = new inputField('Moneda Banco','mdivisa');
		$edit->mdivisa->rule='numeric';
		$edit->mdivisa->css_class='inputnum';
		$edit->mdivisa->size =8;
		$edit->mdivisa->maxlength =17;
		$edit->mdivisa->insertValue = '0.00';
		$edit->mdivisa->onkeyup  = 'escribe();';
		
		$edit->montobs = new inputField('Monto Bs','montobs');
		$edit->montobs->rule		= 'numeric';
		$edit->montobs->css_class	= 'inputnum';
		$edit->montobs->size 		= 8;
		$edit->montobs->maxlength 	= 17;
		$edit->montobs->insertValue = '0.00';
		
		$edit->igtfp = new inputField('IGTFP','igtfp');
		$edit->igtfp->rule		  = 'numeric';
		$edit->igtfp->css_class	  = 'inputnum';
		$edit->igtfp->size 		  = 8;
		$edit->igtfp->maxlength   = 17;
		$edit->igtfp->insertValue = '0.00';
		$edit->igtfp->style       = 'Background-color: #A52A2A;color:#FFFFFF;font-weight:bold;';
		
		$edit->montoprv = new inputField('Monto Prov','montoprv');
		$edit->montoprv->rule		  = 'numeric';
		$edit->montoprv->css_class	  = 'inputnum';
		$edit->montoprv->size 		  = 8;
		$edit->montoprv->maxlength    = 17;
		$edit->montoprv->insertValue  = '0.00';

		$edit->posdata = new dateonlyField('Fecha','posdata');
		$edit->posdata->size =8;
		$edit->posdata->maxlength =8;
		$edit->posdata->style = 'width:120px;';
		$edit->posdata->insertValue=date('Y-m-d');
		$edit->posdata->calendar = false;
		$edit->posdata->rule ='condi_required|chfecha';
		//Fin del detalle del pago

		//inicio detalle itppro
		$i=0;
		$arr_ivas=$arr_parr=array();
		$edit->detail_expand_except('itppro');
		$sel=array('a.tipo_doc','a.numero','a.fecha','a.vence','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.impuesto','a.reteiva','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.reduiva','a.ppago');
		$this->db->select($sel);
		$this->db->from('sprm AS a');
		$this->db->where('a.cod_prv',$proveed);
		if(!empty($desde) && !empty($hasta)){
			$this->db->where('a.fecha >=',human_to_dbdate($desde));
			$this->db->where('a.fecha <=',human_to_dbdate($hasta));
		}
		$transac=$edit->get_from_dataobjetct('transac');
		if($transac!==false){
			$tipo_doc =$edit->get_from_dataobjetct('tipo_doc');
			$dbtransac=$this->db->escape($transac);
			$this->db->join('itppro AS b','a.tipo_doc = b.tipoccli AND a.numero=b.numccli AND a.transac='.$dbtransac);
			$this->db->where('a.tipo_doc',$tipo_doc);
		}else{
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
		}
		$this->db->order_by('a.fecha,a.vence');
		$query = $this->db->get();
		//echo $this->db->last_query();
		$sumtotalbs    = 0;
		$sumsaldobs    = 0;
		$sumsaldototal = 0;
		$summontototal = 0;
		foreach ($query->result() as $row){
			$sumtotalbs = $sumtotalbs+$row->monto;
			$sumsaldobs = $sumsaldobs+$row->saldo;
		}
		foreach ($query->result() as $row){
			$row->montasa   = floatval($row->montasa);
			$row->monredu   = floatval($row->monredu);
			$row->monadic   = floatval($row->monadic);
			$row->tasa      = floatval($row->tasa);
			$row->reducida  = floatval($row->reducida);
			$row->sobretasa = floatval($row->sobretasa);
			$row->exento    = floatval($row->exento);
			$row->impuesto  = floatval($row->impuesto);
			$row->reduiva   = floatval($row->reduiva);

			$arr_parr[$i] = array('saldoppago' => 0, 'ppago' => 0);
			$saldodesc = $row->saldo-$row->ppago;
			if($row->tipo_doc=='FC' && $row->ppago>0 && $saldodesc>0){
				$arr_parr[$i]['saldoppago'] = round($saldodesc,2);
				$arr_parr[$i]['ppago']      = $row->ppago;
			}

			if($row->montasa+$row->monredu+$row->monadic+$row->tasa+$row->reducida+$row->sobretasa+$row->exento > 0){
				$arr_ivas[$i]=array(
					'montasa'  =>$row->montasa  ,
					'monredu'  =>$row->monredu  ,
					'monadic'  =>$row->monadic  ,
					'tasa'     =>$row->tasa     ,
					'reducida' =>$row->reducida ,
					'sobretasa'=>$row->sobretasa,
					'exento'   =>$row->exento   ,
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

			$obj='cod_prv_'.$i;
			$edit->$obj = new autoUpdateField('cod_prv',$proveed,$proveed);
			$edit->$obj->rel_id  = 'itppro';
			$edit->$obj->ind     = $i;

			$obj='tipo_doc_'.$i;
			$edit->$obj = new inputField('Tipo_doc',$obj);
			$edit->$obj->db_name='tipo_doc';
			$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='max_length[2]';
			$edit->$obj->insertValue=$row->tipo_doc;
			$edit->$obj->size =4;
			$edit->$obj->maxlength =2;
			$edit->$obj->ind       = $i;
			$edit->$obj->type='inputhidden';

			$obj='numero_'.$i;
			$edit->$obj = new inputField('Numero',$obj);
			$edit->$obj->db_name='numero';
			$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='max_length[15]';
			$edit->$obj->insertValue=$row->numero;
			$edit->$obj->size =10;
			$edit->$obj->maxlength =15;
			$edit->$obj->ind       = $i;
			$edit->$obj->type='inputhidden';

			$obj='fecha_'.$i;
			$edit->$obj = new dateonlyField('Fecha',$obj);
			$edit->$obj->db_name='fecha';
			$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='chfecha';
			$edit->$obj->insertValue=$row->fecha;
			$edit->$obj->size =10;
			$edit->$obj->maxlength =8;
			$edit->$obj->ind       = $i;
			$edit->$obj->type='inputhidden';

			$obj='monto_'.$i;
			$edit->$obj = new inputField('Monto',$obj);
			$edit->$obj->db_name='monto';
			$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			$edit->$obj->insertValue=$row->monto;
			$edit->$obj->maxlength =18;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';

			$obj='riva_'.$i;
			$edit->$obj = new hiddenField('riva',$obj);
			$edit->$obj->db_name='riva';
			$edit->$obj->rel_id = 'itppro';
			$fecha  = str_replace('-','',$row->fecha);
			if(floatval($row->reteiva)>0){
				if($fecha>=$rivafechai && $fecha<=$rivafechac){
					$aplrete='S';
				}else{
					$aplrete='V';
				}
			}else{
				$aplrete='N';
			}

			$aplrete='S';
			
			$edit->$obj->insertValue= $aplrete;
			$edit->$obj->ind        = $i;
			$edit->$obj->showformat ='decimal';

			$obj='saldo_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($row->saldo));
			$edit->$obj->ind = $i;

			$obj='vence_'.$i;
			$edit->$obj = new freeField($obj,$obj,dbdate_to_human($row->vence));
			$edit->$obj->ind = $i;
			
			//Campos dolarizados
			//
			//Variable para origen del doc
			$origendoc  = '';
			$origentasa = '';
			//Usa la tasa dependiendo del origen
			$dbnum = $this->db->escape($row->numero);
			$dbpro = $this->db->escape($proveed);
			$mSQL  = 'SELECT COUNT(*) FROM scst WHERE numero='.$dbnum.' AND proveed='.$dbpro;
			$query = $this->datasis->dameval($mSQL);
			if($query>0){
				//En el caso que provenga de compra
				$origendoc='Compra';
				$dbcdolar = $this->datasis->dameval('SELECT cdolar FROM scst WHERE numero='.$dbnum.' AND proveed='.$dbpro);
				if($dbcdolar>0){
					$dolarhoy   = $dbcdolar;
					$origentasa = 'Tasa original del Doc.';
				}else{
					$dolarhoy = $this->datasis->tasadolarfecha($row->fecha);
					if($dolarhoy<=0){
						$dolarhoy   = 0;
						$origentasa = 'Doc sin tasa, usa tasa hoy';
					}else{
						$origentasa = 'Tasa de la fecha del Doc.';
					}
				}
			}else{
				//En el caso que provenga de gasto
				$origendoc='Gasto';
				$dbcdolar = $this->datasis->dameval('SELECT cdolar   FROM gser WHERE numero='.$dbnum.' AND proveed='.$dbpro);
				$dbmontog = $this->datasis->dameval('SELECT totbruto FROM gser WHERE numero='.$dbnum.' AND proveed='.$dbpro);
				if($dbcdolar>0){
					$dolarhoy   = $dbcdolar;
					$origentasa = 'Tasa original del Doc.';
				}else{
					$dolarhoy = $this->datasis->tasadolarfecha($row->fecha);
					if($dolarhoy<=0){
						$dolarhoy=0;
						$origentasa = 'Doc sin tasa, usa tasa hoy';
					}else{
						$origentasa = 'Tasa de la fecha del Doc.';
					}
				}
			}
			//Fin usa la tasa dependiendo del origen
			
			$obj='origent_'.$i;
			$edit->$obj = new freeField($obj,$obj,$origentasa);
			$edit->$obj->ind = $i;
			
			//$obj='saldod_'.$i;
			//$edit->$obj = new freeField($obj,$obj,nformat($row->saldo/$dolarhoy));
			//$edit->$obj->ind = $i;
			
			$obj='saldod_'.$i;
			$edit->$obj = new inputField('Saldod',$obj);
			//$edit->$obj->db_name='monto';
			//$edit->$obj->rel_id = 'itppro';
			//$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			if($dolarhoy>0)$edit->$obj->insertValue =$row->saldo/$dolarhoy;
			if($dolarhoy==0)$edit->$obj->insertValue=nformat(0);
			$edit->$obj->maxlength =18;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';
			
			$obj='montod_'.$i;
			if($dolarhoy>0)$edit->$obj  = new freeField($obj,$obj,nformat($row->monto/$dolarhoy));
			if($dolarhoy==0)$edit->$obj = new freeField($obj,$obj,nformat(0));
			$edit->$obj->ind = $i;
			//
			
			//Origen del documento
			$obj='origen_'.$i;
			$edit->$obj = new freeField($obj,$obj,$origendoc);
			$edit->$obj->ind = $i;
			//
			
			//Tasa del documento
			$obj='dolardoc_'.$i;
			$edit->$obj = new inputField('dolardoc_',$obj);
			//$edit->$obj->db_name='monto';
			//$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			$edit->$obj->insertValue =$dolarhoy;
			$edit->$obj->maxlength =18;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';
			//
			
			//Totales
			if($dolarhoy>0){
				$sumsaldototal=$sumsaldototal+($row->saldo/$dolarhoy);
				$summontototal=$summontototal+($row->monto/$dolarhoy);
			}
			
			$obj='montot_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($sumtotalbs));
			$edit->$obj->ind = $i;
			
			$obj='saldot_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($sumsaldobs));
			$edit->$obj->ind = $i;
			
			$obj='montodt_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($summontototal));
			$edit->$obj->ind = $i;
			
			$obj='saldodt_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($sumsaldototal));
			$edit->$obj->ind = $i;
			
			//Dias de vencimiento
			$hoy  = date("Y-m-d");
			$dias = (strtotime($row->fecha)-strtotime($hoy))/86400;
			$dias = abs($dias); $dias = floor($dias);
			$diasvence = $dias;
			
			$obj='dias_'.$i;
			$edit->$obj = new freeField($obj,$obj,$diasvence);
			$edit->$obj->ind = $i;
			
			//Diferencia en cambio
			$obj='itcambio_'.$i;
			$edit->$obj = new inputField('Dif.Cambio',$obj);
			$edit->$obj->db_name      = 'cambio';
			$edit->$obj->rel_id       = 'itppro';
			//$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chabono[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style        = 'background-color:#FFFFFF';
			$edit->$obj->onfocus      = 'itcambio(this);';
			$edit->$obj->onkeyup      = 'itcambioescribe(this);';
			//

			$obj='abono_'.$i;
			$edit->$obj = new inputField('Abono',$obj);
			$edit->$obj->db_name      = 'abono';
			$edit->$obj->rel_id       = 'itppro';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chabono[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->onfocus      = 'itsaldo(this,'.round($row->saldo,2).');';
			
			$i++;
		}
		//fin de campos para detalle

		$edit->tipo_doc = new  dropdownField('Tipo doc.', 'tipo_doc');
		if($i>0){
			//$edit->tipo_doc->option('AB','Abono');
			//$edit->tipo_doc->option('NC','Nota de credito');
			$edit->tipo_doc->insertValue='AN';
		}else{
			$edit->tipo_doc->insertValue='AN';
		}
		$edit->tipo_doc->option('AN','Anticipo');
		$edit->tipo_doc->onchange='chtipodoc()';
		$edit->tipo_doc->style='width:140px;';
		$edit->tipo_doc->rule ='enum[AB,NC,AN]|required';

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
			$conten['json_ptasa']= json_encode($arr_ptasa);
			$conten['json_ivas'] = json_encode($arr_ivas);
			$conten['arr_parr']  = $arr_parr;
			$conten['tipodocu']	 = $edit->tipo_doc->newValue;
			$conten['cana']      = $i;
			$conten['form']      = & $edit;
			$conten['title']     = ("Proveedor: (${proveed}) ${sprv_nombre} RIF: ${sprv_rif}"); //CAmbio aqui nuevo
			$conten['por_rete']  = $por_rete;
			$this->load->view('view_pprvnc', $conten);
		}
	}

	//******************************************************************
	// Inicio pago a proveedor NC
	function pprovnc($id_sprv){
		$id_sprv=intval($id_sprv);
		$row = $this->datasis->damerow('SELECT proveed,nombre,rif FROM sprv WHERE id='.$id_sprv);
		if(empty($row)){
			echo 'El usuario debe tener registrado un cajero para poder usar este modulo';
			return '';
		}

		$desde = $this->input->post('desde');
		$hasta = $this->input->post('hasta');

		$proveed     = $row['proveed'];
		$sprv_nombre = $row['nombre'];
		$sprv_rif    = $row['rif'];

		//Retencion de IVA semanal
		$rivafechai = date('Ymd',strtotime('last Monday'));
		$rivafechac = date('Ymd',strtotime('next Monday -1 day'));
		//Fin retenciones Semanales

		$this->rapyd->load('dataobject','datadetails');

		$do = new DataObject('sprm');
		$do->rel_one_to_many('itppro', 'itppro', array(
			'tipo_doc'=>'tipoppro',
			'numero'  =>'numppro',
			'cod_prv' =>'cod_prv',
			'transac' =>'transac')
		);
		$do->order_by('itppro','itppro.fecha');

		$edit = new DataDetails('Pago a proveedor', $do);
		$edit->on_save_redirect = false;
		$edit->set_rel_title('itppro', 'Efecto <#o#>');
		//$edit->set_rel_title('sfpa'  , 'Forma de pago <#o#>');

		$edit->pre_process('insert',  '_pre_pprv_insert_old');
		$edit->pre_process('update',  '_pre_pprv_update');
		$edit->pre_process('delete',  '_pre_pprv_delete');
		$edit->post_process('insert', '_post_pprv_insert_old');


		//Tasa Dolar
		$edit->tasaaplica = new inputField('USD','tasaaplica');
		$edit->tasaaplica->rule = 'required';
		$edit->tasaaplica->style= 'width:120px;text-align:right;font-weight:bold;color:#000000;background-color:#D9EAF4;border-width: 1px;border-style: rige;';
		$edit->tasaaplica->insertValue=number_format($this->datasis->tasadolar(), 5, '.', '');
		$edit->tasaaplica->size = 20;
		$edit->tasaaplica->maxlength = 28;
		$edit->tasaaplica->onfocus  = 'focodolar();';
		
		//Tasa Euro
		$edit->tasaaplicae = new inputField('EUR','tasaaplicae');
		$edit->tasaaplicae->rule = 'required';
		$edit->tasaaplicae->style= 'width:120px;text-align:right;font-weight:bold;color:#000000;background-color:#D9EAF4;border-width: 1px;border-style: rige;';
		$edit->tasaaplicae->insertValue=number_format($this->datasis->tasaeuro(), 5, '.', '');
		$edit->tasaaplicae->size = 20;
		$edit->tasaaplicae->maxlength = 28;
		
		//Tasa Pesos
		$edit->tasaaplicap = new inputField('COP','tasaaplicap');
		$edit->tasaaplicap->rule = 'required';
		$edit->tasaaplicap->style= 'width:120px;text-align:right;font-weight:bold;color:#000000;background-color:#D9EAF4;border-width: 1px;border-style: rige;';
		$edit->tasaaplicap->insertValue=number_format($this->datasis->tasapeso(), 6, '.', '');
		$edit->tasaaplicap->size = 20;
		$edit->tasaaplicap->maxlength = 28;

		$edit->cod_prv = new hiddenField('Proveedor','cod_prv');
		$edit->cod_prv->rule ='existesprv';
		$edit->cod_prv->size =7;
		$edit->cod_prv->insertValue=$proveed;
		$edit->cod_prv->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='max_length[40]';
		$edit->nombre->size =42;
		$edit->nombre->maxlength =40;

		$edit->tipo_doc = new  dropdownField('Tipo doc.', 'tipo_doc');
		$edit->tipo_doc->option('AB','Abono');
		$edit->tipo_doc->option('NC','Nota de credito');
		$edit->tipo_doc->option('AN','Anticipo');
		$edit->tipo_doc->onchange='chtipodoc()';
		$edit->tipo_doc->style='width:140px;';
		$edit->tipo_doc->rule ='enum[AB,NC,AN]|required';

		$edit->codigo = new  dropdownField('Motivo', 'codigo');
		$edit->codigo->option('','Seleccionar');
		$edit->codigo->options('SELECT TRIM(codigo) AS cod, nombre FROM botr WHERE tipo=\'P\' ORDER BY nombre');
		$edit->codigo->style='width:200px;';
		$edit->codigo->rule ='condi_required|callback_chobligatipo[NC]';

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='max_length[8]';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->size =12;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue=date('Y-m-d');
		$edit->fecha->calendar = false;
		$edit->fecha->rule ='chfecha|required';
		$edit->fecha->onchange = 'fechadocu();';
		
		$edit->aplicadfic = new  dropdownField('Aplica Dif.Cambio', 'aplicadfic');
		$edit->aplicadfic->option('S','Si');
		$edit->aplicadfic->option('N','No');
		$edit->aplicadfic->onchange='aplicadifcambio()';
		$edit->aplicadfic->style='width:50px;';

		$edit->fecapl = new dateonlyField('Fecha de emisi&oacute;n','fecapl');
		$edit->fecapl->size =12;
		$edit->fecapl->maxlength =8;
		$edit->fecapl->insertValue=date('Y-m-d');
		$edit->fecapl->calendar = false;
		$edit->fecapl->rule ='chfecha|required';

		$edit->monto = new inputField('Total a pagar Bs','monto');
		//$edit->monto->rule='required|max_length[17]|numeric';
		$edit->monto->rule='condi_required|callback_montoig[monto]';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;
		$edit->monto->type='inputhidden';
		$edit->monto->onkeyup ='montodolar()';

		$edit->observa1 = new  textareaField('Concepto:','observa1');
		$edit->observa1->cols = 70;
		$edit->observa1->rows = 2;
		$edit->observa1->style='width:100%;';

		$edit->observa2 = new  textareaField('','observa2');
		$edit->observa2->cols = 70;
		$edit->observa2->rows = 2;
		$edit->observa2->style='width:100%;';
		$edit->observa2->when=array('show');

		$edit->depto = new  dropdownField('Asignar a departamento', 'depto');
		$edit->depto->option('','Seleccionar');
		$edit->depto->options('SELECT depto,CONCAT_WS(\'-\',depto,TRIM(descrip)) AS descrip FROM dpto WHERE tipo IN (\'G\',\'A\') ORDER BY descrip');
		$edit->depto->style='width:180px;';
		$edit->depto->rule ='condi_required|callback_chdepto';

		$edit->usuario = new autoUpdateField('usuario' ,$this->secu->usuario(),$this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'    ,date('H:i:s'), date('H:i:s'));

		//Campos propios de las NC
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


		//Campos comodines
		$arr_ptasa = array();
		$edit->apltasa = new dropdownField('', 'apltasa');
		$mSQL='SELECT fecha,tasa,redutasa,sobretasa FROM civa ORDER BY fecha DESC LIMIT 3';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$arr_ptasa[] = array(
				floatval($row->tasa),
				floatval($row->redutasa),
				floatval($row->sobretasa)
			);
			$edit->apltasa->option($row->fecha,dbdate_to_human($row->fecha));
		}
		$edit->apltasa->onchange='chapltasa()';
		$edit->apltasa->style='width:100px;';
		$edit->apltasa->rule='condi_required|callback_chobligatipo[NC]';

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
		//Fin de los comodines

		$edit->serie = new inputField('N&uacute;mero','serie');
		$edit->serie->rule='condi_required|callback_chnumrep|trim';
		$edit->serie->size =15;
		$edit->serie->maxlength =17;

		$edit->nfiscal = new inputField('Control F&iacute;scal','nfiscal');
		$edit->nfiscal->rule='condi_required|callback_chobligatipo[NC]';
		$edit->nfiscal->size =15;
		$edit->nfiscal->maxlength =17;

		$edit->montasa = new inputField('Montasa','montasa');
		$edit->montasa->rule      ='max_length[17]|numeric|positive';
		$edit->montasa->css_class ='inputnum';
		$edit->montasa->size      =19;
		$edit->montasa->maxlength =17;
		$edit->montasa->rule='condi_required|callback_chobligatipo[NC]';

		$edit->monredu = new inputField('Monredu','monredu');
		$edit->monredu->rule      ='max_length[17]|numeric|positive';
		$edit->monredu->css_class ='inputnum';
		$edit->monredu->size      =19;
		$edit->monredu->maxlength =17;
		$edit->monredu->rule='condi_required|callback_chobligatipo[NC]';

		$edit->monadic = new inputField('Monadic','monadic');
		$edit->monadic->rule      ='max_length[17]|numeric|positive';
		$edit->monadic->css_class ='inputnum';
		$edit->monadic->size      =19;
		$edit->monadic->maxlength =17;
		$edit->monadic->rule='condi_required|callback_chobligatipo[NC]';

		$edit->tasa = new inputField('general','tasa');
		$edit->tasa->rule      ='max_length[17]|numeric';
		$edit->tasa->css_class ='inputnum';
		$edit->tasa->size      =12;
		$edit->tasa->maxlength =17;
		$edit->tasa->rule='condi_required|callback_chobligatipo[NC]|callback_chmontasa[G]';

		$edit->reducida = new inputField('reducida','reducida');
		$edit->reducida->rule      ='max_length[17]|numeric|positive';
		$edit->reducida->css_class ='inputnum';
		$edit->reducida->size      =12;
		$edit->reducida->maxlength =17;
		$edit->reducida->rule='condi_required|callback_chobligatipo[NC]|callback_chmontasa[R]';

		$edit->sobretasa = new inputField('adicional','sobretasa');
		$edit->sobretasa->rule      ='max_length[17]|numeric|positive';
		$edit->sobretasa->css_class ='inputnum';
		$edit->sobretasa->size      =12;
		$edit->sobretasa->maxlength =17;
		$edit->sobretasa->rule='condi_required|callback_chobligatipo[NC]|callback_chmontasa[A]|positive';

		$edit->exento = new inputField('exento','exento');
		$edit->exento->rule      ='max_length[17]|numeric';
		$edit->exento->css_class ='inputnum';
		$edit->exento->size      =19;
		$edit->exento->maxlength =17;
		$edit->exento->rule='condi_required|callback_chobligatipo[NC]|positive';

		$edit->reteiva = new inputField('Ret. IVA','reteiva');
		$edit->reteiva->rule      ='max_length[17]|numeric';
		$edit->reteiva->css_class ='inputnum';
		$edit->reteiva->size      =19;
		$edit->reteiva->maxlength =17;
		$edit->reteiva->insertValue='0';
		$edit->reteiva->rule='condi_required|callback_chobligatipo[NC]|positive';

		$edit->afecta = new inputField('Factura Afectada','afecta');
		$edit->afecta->rule='callback_chafectanc|trim';
		$edit->afecta->size =15;

		//Para la retencion de iva si aplica
		$contribu= trim($this->datasis->traevalor('CONTRIBUYENTE'));
		$rif     = trim($this->datasis->traevalor('RIF'));
		if($contribu=='ESPECIAL' && strtoupper($rif[0])!='V'){
			$por_rete=$this->datasis->dameval('SELECT reteiva FROM sprv WHERE proveed='.$this->db->escape($proveed));
			if($por_rete!=100){
				$por_rete=0.75;
			}else{
				$por_rete=$por_rete/100;
			}
		}else{
			$por_rete=-1;
		}
		//fin de la retencion

		//Fin de los campos para la nc

		//Detalle del pago
		$edit->banco = new dropdownField('Banco', 'banco');
		$edit->banco->option('','Seleccionar');
		$edit->banco->options('SELECT TRIM(codbanc) AS codbanc,CONCAT_WS(\' \',TRIM(codbanc),TRIM(banco),numcuent) FROM banc ORDER BY banco');
		$edit->banco->style  = 'width:150px;';
		$edit->banco->rule   = 'condi_required|callback_chbanc';
		$edit->banco->onchange = 'bancos();';
		
		$edit->moneda = new inputField('Monda', 'moneda');
	    $edit->moneda->size        = 5;
	    $edit->moneda->status      = 'modify';
	    $edit->moneda->insertValue = 'VES';
	    $edit->moneda->style       = 'text-align:center;font-weight:bold;';

		$edit->tipo_op = new  dropdownField('Tipo', 'tipo_op');
		$edit->tipo_op->option('ND','Nota de debito');
		$edit->tipo_op->option('CH','Cheque');
		$edit->tipo_op->style='width:100px;';
		$edit->tipo_op->rule ='condi_required|enum[CH,ND]|callback_chtipoop';

		$edit->numche = new inputField('N&uacute;mero', 'numche');
		$edit->numche->size     = 8;
		$edit->numche->style      = 'width:100px;';
		$edit->numche->rule     = 'condi_required|callback_chbmovrep';
//benefi aqui 
		$edit->benefi = new inputField('Beneficiario', 'benefi');
		$edit->benefi->size       = 12;
		$edit->benefi->rule       = 'condi_required|callback_chtipo';
		$edit->benefi->style      = 'width:90%;';
		$edit->benefi->insertValue= $sprv_nombre;
		
		//Dolar
		$edit->mdivisa = new inputField('Moneda Banco','mdivisa');
		$edit->mdivisa->rule='numeric';
		$edit->mdivisa->css_class='inputnum';
		$edit->mdivisa->size =8;
		$edit->mdivisa->maxlength =17;
		$edit->mdivisa->insertValue = '0.00';
		
		$edit->montobs = new inputField('Monto Bs','montobs');
		$edit->montobs->rule		= 'numeric';
		$edit->montobs->css_class	= 'inputnum';
		$edit->montobs->size 		= 8;
		$edit->montobs->maxlength 	= 17;
		$edit->montobs->insertValue = '0.00';
		
		$edit->igtfp = new inputField('IGTFP','igtfp');
		$edit->igtfp->rule		  = 'numeric';
		$edit->igtfp->css_class	  = 'inputnum';
		$edit->igtfp->size 		  = 8;
		$edit->igtfp->maxlength   = 17;
		$edit->igtfp->insertValue = '0.00';
		$edit->igtfp->style       = 'Background-color: #A52A2A;color:#FFFFFF;font-weight:bold;';
		
		$edit->montoprv = new inputField('Monto Prov','montoprv');
		$edit->montoprv->rule		  = 'numeric';
		$edit->montoprv->css_class	  = 'inputnum';
		$edit->montoprv->size 		  = 8;
		$edit->montoprv->maxlength    = 17;
		$edit->montoprv->insertValue  = '0.00';

		$edit->posdata = new dateonlyField('Fecha','posdata');
		$edit->posdata->size =8;
		$edit->posdata->maxlength =8;
		$edit->posdata->style = 'width:120px;';
		$edit->posdata->insertValue=date('Y-m-d');
		$edit->posdata->calendar = false;
		$edit->posdata->rule ='condi_required|chfecha';
		//Fin del detalle del pago

		//-------------------------------\\
		//    Inicio detalle itppro
		//-------------------------------\\
		$i = 0;
		$arr_ivas = $arr_parr=array();
		$edit->detail_expand_except('itppro');
		$sel = array('a.tipo_doc','a.numero','a.fecha','a.vence','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.impuesto','a.reteiva','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.reduiva','a.ppago');
		$this->db->select($sel);
		$this->db->from('sprm AS a');
		$this->db->where('a.cod_prv',$proveed);
		if(!empty($desde) && !empty($hasta)){
			$this->db->where('a.fecha >=',human_to_dbdate($desde));
			$this->db->where('a.fecha <=',human_to_dbdate($hasta));
		}
		$transac=$edit->get_from_dataobjetct('transac');
		if($transac!==false){
			$tipo_doc =$edit->get_from_dataobjetct('tipo_doc');
			$dbtransac=$this->db->escape($transac);
			$this->db->join('itppro AS b','a.tipo_doc = b.tipoccli AND a.numero=b.numccli AND a.transac='.$dbtransac);
			$this->db->where('a.tipo_doc',$tipo_doc);
		}else{
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
		}
		$this->db->order_by('a.fecha,a.vence');
		$query = $this->db->get();
//echo $this->db->last_query();die();
		$sumtotalbs    = 0;
		$sumsaldobs    = 0;
		$sumsaldototal = 0;
		$summontototal = 0;
		foreach ($query->result() as $row){
			$sumtotalbs = $sumtotalbs+$row->monto;
			$sumsaldobs = $sumsaldobs+$row->saldo;
		}
		foreach ($query->result() as $row){
			$row->montasa   = floatval($row->montasa);
			$row->monredu   = floatval($row->monredu);
			$row->monadic   = floatval($row->monadic);
			$row->tasa      = floatval($row->tasa);
			$row->reducida  = floatval($row->reducida);
			$row->sobretasa = floatval($row->sobretasa);
			$row->exento    = floatval($row->exento);
			$row->impuesto  = floatval($row->impuesto);
			$row->reduiva   = floatval($row->reduiva);

			$arr_parr[$i] = array('saldoppago' => 0, 'ppago' => 0);
			$saldodesc    = $row->saldo-$row->ppago;
			if($row->tipo_doc=='FC' && $row->ppago>0 && $saldodesc>0){
				$arr_parr[$i]['saldoppago'] = round($saldodesc,2);
				$arr_parr[$i]['ppago']      = $row->ppago;
			}

			if($row->montasa+$row->monredu+$row->monadic+$row->tasa+$row->reducida+$row->sobretasa+$row->exento > 0){
				$arr_ivas[$i]=array(
					'montasa'  =>$row->montasa  ,
					'monredu'  =>$row->monredu  ,
					'monadic'  =>$row->monadic  ,
					'tasa'     =>$row->tasa     ,
					'reducida' =>$row->reducida ,
					'sobretasa'=>$row->sobretasa,
					'exento'   =>$row->exento   ,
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

			$obj='cod_prv_'.$i;
			$edit->$obj = new autoUpdateField('cod_prv',$proveed,$proveed);
			$edit->$obj->rel_id  = 'itppro';
			$edit->$obj->ind     = $i;

			$obj='tipo_doc_'.$i;
			$edit->$obj = new inputField('Tipo_doc',$obj);
			$edit->$obj->db_name     = 'tipo_doc';
			$edit->$obj->rel_id      = 'itppro';
			$edit->$obj->rule        = 'max_length[2]';
			$edit->$obj->insertValue = $row->tipo_doc;
			$edit->$obj->size        = 4;
			$edit->$obj->maxlength   = 2;
			$edit->$obj->ind         = $i;
			$edit->$obj->type        = 'inputhidden';

			$obj='numero_'.$i;
			$edit->$obj = new inputField('Numero',$obj);
			$edit->$obj->db_name     = 'numero';
			$edit->$obj->rel_id      = 'itppro';
			$edit->$obj->rule        = 'max_length[15]';
			$edit->$obj->insertValue = $row->numero;
			$edit->$obj->size        = 10;
			$edit->$obj->maxlength   = 8;
			$edit->$obj->ind         = $i;
			$edit->$obj->type        = 'inputhidden';

			$obj='fecha_'.$i;
			$edit->$obj = new dateonlyField('Fecha',$obj);
			$edit->$obj->db_name     = 'fecha';
			$edit->$obj->rel_id      = 'itppro';
			$edit->$obj->rule        = 'chfecha';
			$edit->$obj->insertValue = $row->fecha;
			$edit->$obj->size        = 10;
			$edit->$obj->maxlength   = 8;
			$edit->$obj->ind         = $i;
			$edit->$obj->type='inputhidden';

			$obj='monto_'.$i;
			$edit->$obj = new inputField('Monto',$obj);
			$edit->$obj->db_name     = 'monto';
			$edit->$obj->rel_id      = 'itppro';
			$edit->$obj->rule        = 'max_length[18]|numeric';
			$edit->$obj->css_class   = 'inputnum';
			$edit->$obj->size        = 20;
			$edit->$obj->insertValue = $row->monto;
			$edit->$obj->maxlength   = 18;
			$edit->$obj->ind         = $i;
			$edit->$obj->showformat  = 'decimal';
			$edit->$obj->type        = 'inputhidden';

			$obj='riva_'.$i;
			$edit->$obj = new hiddenField('riva',$obj);
			$edit->$obj->db_name  = 'riva';
			$edit->$obj->rel_id   = 'itppro';
			$fecha  = str_replace('-','',$row->fecha);
			if(floatval($row->reteiva)>0){
				if($fecha>=$rivafechai && $fecha<=$rivafechac){
					$aplrete = 'S';
				}else{
					$aplrete = 'V';
				}
			}else{
				$aplrete = 'N';
			}
			$nopare = $this->datasis->traevalor('SPRMRETEIVA','Ignorar el limite de fechas de retencion de IVA','SPRM');
			if($nopare == 'S') $aplrete = 'S';

			$edit->$obj->insertValue = $aplrete;
			$edit->$obj->ind         = $i;
			//$edit->$obj->showformat  ='decimal';

			$obj='saldo_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($row->saldo));
			$edit->$obj->ind = $i;

			$obj='vence_'.$i;
			$edit->$obj = new freeField($obj,$obj,dbdate_to_human($row->vence));
			$edit->$obj->ind = $i;
			
			//**********************************************************
			//Campos dolarizados
			//
			//Variable para origen del doc
			$origendoc  = '';
			$origentasa = '';
			//Usa la tasa dependiendo del origen
			$dbnum = $this->db->escape($row->numero);
			$dbpro = $this->db->escape($proveed);
			$mSQL  = 'SELECT COUNT(*) FROM scst WHERE numero='.$dbnum.' AND proveed='.$dbpro;
			$query = $this->datasis->dameval($mSQL);
			if($query>0){
				//En el caso que provenga de compra
				$origendoc='Compra';
				$dbcdolar = $this->datasis->dameval('SELECT cdolar FROM scst WHERE numero='.$dbnum.' AND proveed='.$dbpro);
				if($dbcdolar>0){
					$dolarhoy   = $dbcdolar;
					$origentasa = 'Tasa original del Doc.';
				}else{
					$dolarhoy = $this->datasis->tasadolarfecha($row->fecha);
					if($dolarhoy<=0){
						/*$dolarhoy=$this->datasis->tasadolar();*/
						$dolarhoy=0;
						$origentasa = 'Doc sin tasa, usa tasa hoy';
					}else{
						$origentasa = 'Tasa de la fecha del Doc.';
					}
				}
			}else{
				//En el caso que provenga de gasto
				$origendoc='Gasto';
				$dbcdolar = $this->datasis->dameval('SELECT cdolar  FROM gser WHERE numero='.$dbnum.' AND proveed='.$dbpro);
				$dbmontog = $this->datasis->dameval('SELECT totbruto FROM gser WHERE numero='.$dbnum.' AND proveed='.$dbpro);
				if($dbcdolar>0){
					$dolarhoy   = $dbcdolar;
					$origentasa = 'Tasa original del Doc.';
				}else{
					$dolarhoy = $this->datasis->tasadolarfecha($row->fecha);
					if($dolarhoy<=0){
						/*$dolarhoy=$this->datasis->tasadolar();*/
						$dolarhoy=0;
						$origentasa = 'Doc sin tasa, usa tasa hoy';
					}else{
						$origentasa = 'Tasa de la fecha del Doc.';
					}
				}
			}
			//Fin usa la tasa dependiendo del origen
			
			$obj='origent_'.$i;
			$edit->$obj = new freeField($obj,$obj,$origentasa);
			$edit->$obj->ind = $i;
			
			//$obj='saldod_'.$i;
			//$edit->$obj = new freeField($obj,$obj,nformat($row->saldo/$dolarhoy));
			//$edit->$obj->ind = $i;
			
			$obj='saldod_'.$i;
			$edit->$obj = new inputField('Saldod',$obj);
			//$edit->$obj->db_name='monto';
			//$edit->$obj->rel_id = 'itppro';
			//$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			if($dolarhoy>0)$edit->$obj->insertValue =$row->saldo/$dolarhoy;
			if($dolarhoy==0)$edit->$obj->insertValue=nformat(0);
			$edit->$obj->maxlength =18;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';
			
			$obj='montod_'.$i;
			if($dolarhoy>0)$edit->$obj  = new freeField($obj,$obj,nformat($row->monto/$dolarhoy));
			if($dolarhoy==0)$edit->$obj = new freeField($obj,$obj,nformat(0));
			$edit->$obj->ind = $i;
			//
			//**********************************************************
			
			//**********************************************************
			//Origen del documento
			$obj='origen_'.$i;
			$edit->$obj = new freeField($obj,$obj,$origendoc);
			$edit->$obj->ind = $i;
			//
			//**********************************************************
			
			//**********************************************************
			//Tasa del documento
			//$obj='dolardoc_'.$i;
			//$edit->$obj = new freeField($obj,$obj,$dolarhoy);
			//$edit->$obj->ind = $i;
			
			$obj='dolardoc_'.$i;
			$edit->$obj = new inputField('dolardoc_',$obj);
			//$edit->$obj->db_name='monto';
			//$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			$edit->$obj->insertValue =$dolarhoy;
			$edit->$obj->maxlength =18;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';
			//
			//**********************************************************
			
			//**********************************************************
			//Totales
			//
			if($dolarhoy>0){
				$sumsaldototal=$sumsaldototal+($row->saldo/$dolarhoy);
				$summontototal=$summontototal+($row->monto/$dolarhoy);
			}
			
			$obj='montot_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($sumtotalbs));
			$edit->$obj->ind = $i;
			
			$obj='saldot_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($sumsaldobs));
			$edit->$obj->ind = $i;
			
			$obj='montodt_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($summontototal));
			$edit->$obj->ind = $i;
			
			$obj='saldodt_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($sumsaldototal));
			$edit->$obj->ind = $i;
			//
			//**********************************************************
			
			//**********************************************************
			//Dias de vencimiento
			//
			$hoy  = date("Y-m-d");
			$dias = (strtotime($row->fecha)-strtotime($hoy))/86400;
			$dias = abs($dias); $dias = floor($dias);
			$diasvence = $dias;
			
			$obj='dias_'.$i;
			$edit->$obj = new freeField($obj,$obj,$diasvence);
			$edit->$obj->ind = $i;
			//
			//**********************************************************
			
			//**********************************************************
			//Diferencia en cambio
			//
			$obj='itcambio_'.$i;
			$edit->$obj = new inputField('Dif.Cambio',$obj);
			$edit->$obj->db_name      = 'cambio';
			$edit->$obj->rel_id       = 'itppro';
			//$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chabono[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style        = 'background-color:#FFFFFF';
			$edit->$obj->onfocus      = 'itcambio(this);';
			$edit->$obj->onkeyup      = 'itcambioescribe(this);';
			//
			//**********************************************************

			$obj='abono_'.$i;
			$edit->$obj = new inputField('Abono',$obj);
			$edit->$obj->db_name      = 'abono';
			$edit->$obj->rel_id       = 'itppro';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chabono[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			
			$edit->$obj->onfocus      = 'itsaldo(this,'.round($row->saldo,2).');';
			
			$i++;
		}
		//************************************************
		//fin de campos para detalle
		//************************************************

		$edit->tipo_doc = new  dropdownField('Tipo doc.', 'tipo_doc');
		if($i>0){
			$edit->tipo_doc->option('NC','Nota de credito');
		}
		//$edit->tipo_doc->option('AN','Anticipo');
		$edit->tipo_doc->onchange='chtipodoc()';
		$edit->tipo_doc->style='width:140px;';
		$edit->tipo_doc->rule ='enum[AB,NC,AN]|required';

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
			$conten['json_ptasa']= json_encode($arr_ptasa);
			$conten['json_ivas'] = json_encode($arr_ivas);
			$conten['arr_parr']  = $arr_parr;
			$conten['cana']      = $i;
			$conten['form']      = & $edit;
			$conten['tipodocu']	 = $edit->tipo_doc->newValue;
			$conten['title']     = ("Proveedor: (${proveed}) ${sprv_nombre} RIF: ${sprv_rif}"); //CAmbio aqui nuevo
			$conten['por_rete']  = $por_rete;
			$this->load->view('view_pprvnc', $conten);
		}
	}

	//******************************************************************
	// dalarizacion de campos
	//
	function dolarizacion($transac){
		$tasad = $this->datasis->tasadolar();
		$tasae = $this->datasis->tasaeuro();
		$tasap = $this->datasis->tasapeso();

		$mSQL = "
			UPDATE gser SET

			retend		= IF(reten 		!=0,ROUND(reten/cdolar, 2), 0),
			exentod		= IF(exento		!=0,ROUND(exento/cdolar, 2), 0),
			anticipod	= IF(anticipo	!=0,ROUND(anticipo/cdolar, 2), 0),
			creditod	= IF(credito	!=0,ROUND(credito/cdolar, 2), 0),
			monto1d		= IF(monto1		!=0,ROUND(monto1/cdolar, 2), 0),
			totnetod	= IF(totneto	!=0,ROUND(totneto/cdolar, 2), 0),
			totbrutod	= IF(totbruto	!=0,ROUND(totbruto/cdolar, 2), 0),
			totivad		= IF(totiva		!=0,ROUND(totiva/cdolar, 2), 0),
			totpred		= IF(totpre		!=0,ROUND(totpre/cdolar, 2), 0),
			mdivisa		= IF(totpre		!=0,ROUND(totpre/cdolar, 2), 0)
			WHERE transac = '$transac'
		";
		$this->db->query($mSQL);

		$mSQL = "
			UPDATE gitser SET
			preciod		= IF(precio 	!=0,ROUND(precio/$tasad, 2), 0),
			imported	= IF(importe 	!=0,ROUND(importe/$tasad, 2), 0),
			ivad		= IF(iva 		!=0,ROUND(iva/$tasad, 2), 0)
			WHERE transac = '$transac'
		";
		$this->db->query($mSQL);

		$mSQL = "
			UPDATE bmov SET
			moneda		= IF(moneda IS NULL, 'VES', IF(moneda = '', 'VES', moneda))
			WHERE transac = '$transac'
		";
		$this->db->query($mSQL);
		//Banco Mercantil Cuenta Corriente Nro: 0105 0672 76 1672023882
		$mSQL = "
			UPDATE bmov SET
			
			montod		= IF(monto	!=0,ROUND(monto/$tasad, 2), 0)
			WHERE transac = '$transac'
		";
		$this->db->query($mSQL);
		
		$mSQL = "
			UPDATE bmov aa JOIN
				(
				SELECT fecha, transac
				FROM sprm
				WHERE transac = '$transac'
				LIMIT 1
				) bb
			ON aa.transac = bb.transac
			SET aa.fecha = bb.fecha
			WHERE aa.transac = '$transac' AND aa.fecha = '0000-00-00'
		";
		$this->db->query($mSQL);

		//cambio aqui para benefi
		$mSQL="UPDATE 
  		bmov a INNER JOIN sprm b  ON a.transac = b.transac AND a.codcp=b.cod_prv
		SET
  		a.benefi = b.benefi,
  		b.benefi=''
		WHERE a.transac='$transac'";
		$this->db->query($mSQL);
		
		$mSQL = "
			UPDATE bmov aa JOIN
				(
				SELECT fecha, transac
				FROM sprm
				WHERE transac = '$transac'
				LIMIT 1
				) bb
			ON aa.transac = bb.transac
			SET aa.fecha = bb.fecha
			WHERE aa.transac = '$transac' AND aa.fecha = '0000-00-00'
		";
		$this->db->query($mSQL);
	}

	//******************************************************************
	// Inicio pago a proveedor
	function pprov($id_sprv){
		$id_sprv=intval($id_sprv);
		$row = $this->datasis->damerow('SELECT proveed,nombre,rif FROM sprv WHERE id='.$id_sprv);
		if(empty($row)){
			echo 'El usuario debe tener registrado un cajero para poder usar este modulo';
			return '';
		}

		$desde = $this->input->post('desde');
		$hasta = $this->input->post('hasta');

		$proveed     = $row['proveed'];
		$sprv_nombre = $row['nombre'];
		$sprv_rif    = $row['rif'];

		//Retencion de IVA semanal
		$rivafechai = date('Ymd',strtotime('last Monday'));
		$rivafechac = date('Ymd',strtotime('next Monday -1 day'));
		//Fin retenciones Semanales

		$this->rapyd->load('dataobject','datadetails');

		$do = new DataObject('sprm');
		$do->rel_one_to_many('itppro', 'itppro', array(
			'tipo_doc' => 'tipoppro',
			'numero'   => 'numppro',
			'cod_prv'  => 'cod_prv',
			'transac'  => 'transac')
		);
		$do->order_by('itppro','itppro.fecha');
		$do->rel_one_to_many('bmov', 'bmov', ['transac'=>'transac']);
		$do->order_by('bmov','bmov.transac');

		$edit = new DataDetails('Pago a proveedor', $do);
		$edit->on_save_redirect=false;
		$edit->set_rel_title('itppro', 'Efecto <#o#>');
		$edit->set_rel_title('bmov'  , 'Forma de pago <#o#>');

		$edit->pre_process('insert' , '_pre_pprv_insert');
		$edit->pre_process('update' , '_pre_pprv_update');
		$edit->pre_process('delete' , '_pre_pprv_delete');
		$edit->post_process('insert', '_post_pprv_insert');
		//$edit->post_process('delete', '_post_pprv_delete');
		
		//Tasa Dolar
		$edit->tasaaplica = new inputField('USD','tasaaplica');
		$edit->tasaaplica->rule = 'required';
		$edit->tasaaplica->style= 'text-align:right;';
		$edit->tasaaplica->insertValue=number_format($this->datasis->tasadolar(), 2, '.', '');
		$edit->tasaaplica->size = 8;
		$edit->tasaaplica->maxlength = 15;
		$edit->tasaaplica->onfocus  = 'focodolar();';
		
		//Tasa Euro
		$edit->tasaaplicae = new inputField('EUR','tasaaplicae');
		$edit->tasaaplicae->rule = 'required';
		$edit->tasaaplicae->style= 'text-align:right;';
		$edit->tasaaplicae->insertValue=number_format($this->datasis->tasaeuro(), 2, '.', '');
		$edit->tasaaplicae->size = 8;
		$edit->tasaaplicae->maxlength = 15;
		
		//Tasa Pesos
		$edit->tasaaplicap = new inputField('COP','tasaaplicap');
		$edit->tasaaplicap->rule = 'required';
		$edit->tasaaplicap->style= 'text-align:right;';
		$edit->tasaaplicap->insertValue=number_format($this->datasis->tasapeso(), 2, '.', '');
		$edit->tasaaplicap->size = 8;
		$edit->tasaaplicap->maxlength = 15;

		$edit->cod_prv = new hiddenField('Proveedor','cod_prv');
		$edit->cod_prv->rule ='existesprv';
		$edit->cod_prv->size =7;
		$edit->cod_prv->insertValue=$proveed;
		$edit->cod_prv->maxlength =5;

		$edit->nombre = new inputField('Nombre','nombre');
		$edit->nombre->rule='max_length[40]';
		$edit->nombre->size =42;
		$edit->nombre->maxlength =40;

		$edit->tipo_doc = new  dropdownField('Tipo doc.', 'tipo_doc');
		$edit->tipo_doc->option('AB','Abono');
		//$edit->tipo_doc->option('NC','Nota de credito');
		//$edit->tipo_doc->option('AN','Anticipo');
		
		$edit->tipo_doc->onchange='chtipodoc()';
		$edit->tipo_doc->style='width:140px;';
		$edit->tipo_doc->rule ='enum[AB,NC,AN]|required';

		$edit->codigo = new  dropdownField('Motivo', 'codigo');
		$edit->codigo->option('','Seleccionar');
		$edit->codigo->options('SELECT TRIM(codigo) AS cod, nombre FROM botr WHERE tipo=\'P\' ORDER BY nombre');
		$edit->codigo->style='width:200px;';
		$edit->codigo->rule ='condi_required|callback_chobligatipo[NC]';

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='max_length[8]';
		$edit->numero->size =10;
		$edit->numero->maxlength =8;

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->size =12;
		$edit->fecha->maxlength =8;
		$edit->fecha->insertValue=date('Y-m-d');
		$edit->fecha->calendar = false;
		$edit->fecha->rule ='chfecha|chfechafut|required';
		$edit->fecha->onchange = 'fechadocu();';
		
		$edit->aplicadfic = new  dropdownField('Aplica Dif.Cambio', 'aplicadfic');
		$edit->aplicadfic->option('S','Si');
		$edit->aplicadfic->option('N','No');
		$edit->aplicadfic->onchange='aplicadifcambio()';
		$edit->aplicadfic->style='width:50px;';

		$edit->fecapl = new dateonlyField('Fecha de emisi&oacute;n','fecapl');
		$edit->fecapl->size =12;
		$edit->fecapl->maxlength =8;
		$edit->fecapl->insertValue=date('Y-m-d');
		$edit->fecapl->calendar = false;
		$edit->fecapl->rule ='chfecha|required';

		$edit->monto = new inputField('Total a pagar Bs','monto');
		$edit->monto->rule='required|max_length[17]|numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;
		$edit->monto->type='inputhidden';
		$edit->monto->onkeyup ='montodolar()';

		$edit->observa1 = new  textareaField('Concepto:','observa1');
		$edit->observa1->cols = 70;
		$edit->observa1->rows = 2;
		$edit->observa1->style='width:100%;';

		$edit->observa2 = new  textareaField('','observa2');
		$edit->observa2->cols = 70;
		$edit->observa2->rows = 2;
		$edit->observa2->style='width:100%;';
		$edit->observa2->when=array('show');

		$edit->depto = new  dropdownField('Asignar a departamento', 'depto');
		$edit->depto->option('','Seleccionar');
		$edit->depto->options('SELECT depto,CONCAT_WS(\'-\',depto,TRIM(descrip)) AS descrip FROM dpto WHERE tipo IN (\'G\',\'A\') ORDER BY descrip');
		$edit->depto->style='width:180px;';
		$edit->depto->rule ='condi_required|callback_chdepto';

		$edit->usuario = new autoUpdateField('usuario' ,$this->secu->usuario(),$this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'    ,date('H:i:s'), date('H:i:s'));

		//Campos propios de las NC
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


		//Campos comodines
		$arr_ptasa = array();
		$edit->apltasa = new dropdownField('', 'apltasa');
		$mSQL='SELECT fecha,tasa,redutasa,sobretasa FROM civa ORDER BY fecha DESC LIMIT 3';
		$query = $this->db->query($mSQL);
		foreach ($query->result() as $row){
			$arr_ptasa[] = array(floatval($row->tasa),floatval($row->redutasa),floatval($row->sobretasa));
			$edit->apltasa->option($row->fecha,dbdate_to_human($row->fecha));
		}
		$edit->apltasa->onchange='chapltasa()';
		$edit->apltasa->style='width:100px;';
		$edit->apltasa->rule='condi_required|callback_chobligatipo[NC]';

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
		//Fin de los comodines

		$edit->serie = new inputField('N&uacute;mero','serie');
		$edit->serie->rule='condi_required|callback_chnumrep|trim';
		$edit->serie->size =15;
		$edit->serie->maxlength =17;
		//benefi aqui
		$edit->benefi = new inputField('Beneficiario', 'benefi');
		$edit->benefi->size       = 12;
		$edit->benefi->rule       = 'condi_required|callback_chtipo';
		$edit->benefi->style      = 'width:90%;';
		$edit->benefi->insertValue= $sprv_nombre;

		$edit->nfiscal = new inputField('Control F&iacute;scal','nfiscal');
		$edit->nfiscal->rule='condi_required|callback_chobligatipo[NC]';
		$edit->nfiscal->size =15;
		$edit->nfiscal->maxlength =17;

		$edit->montasa = new inputField('Montasa','montasa');
		$edit->montasa->rule      ='max_length[17]|numeric|positive';
		$edit->montasa->css_class ='inputnum';
		$edit->montasa->size      =19;
		$edit->montasa->maxlength =17;
		$edit->montasa->rule='condi_required|callback_chobligatipo[NC]';

		$edit->monredu = new inputField('Monredu','monredu');
		$edit->monredu->rule      ='max_length[17]|numeric|positive';
		$edit->monredu->css_class ='inputnum';
		$edit->monredu->size      =19;
		$edit->monredu->maxlength =17;
		$edit->monredu->rule='condi_required|callback_chobligatipo[NC]';

		$edit->monadic = new inputField('Monadic','monadic');
		$edit->monadic->rule      ='max_length[17]|numeric|positive';
		$edit->monadic->css_class ='inputnum';
		$edit->monadic->size      =19;
		$edit->monadic->maxlength =17;
		$edit->monadic->rule='condi_required|callback_chobligatipo[NC]';

		$edit->tasa = new inputField('general','tasa');
		$edit->tasa->rule      ='max_length[17]|numeric';
		$edit->tasa->css_class ='inputnum';
		$edit->tasa->size      =12;
		$edit->tasa->maxlength =17;
		$edit->tasa->rule='condi_required|callback_chobligatipo[NC]|callback_chmontasa[G]';

		$edit->reducida = new inputField('reducida','reducida');
		$edit->reducida->rule      ='max_length[17]|numeric|positive';
		$edit->reducida->css_class ='inputnum';
		$edit->reducida->size      =12;
		$edit->reducida->maxlength =17;
		$edit->reducida->rule='condi_required|callback_chobligatipo[NC]|callback_chmontasa[R]';

		$edit->sobretasa = new inputField('adicional','sobretasa');
		$edit->sobretasa->rule      ='max_length[17]|numeric|positive';
		$edit->sobretasa->css_class ='inputnum';
		$edit->sobretasa->size      =12;
		$edit->sobretasa->maxlength =17;
		$edit->sobretasa->rule='condi_required|callback_chobligatipo[NC]|callback_chmontasa[A]|positive';

		$edit->exento = new inputField('exento','exento');
		$edit->exento->rule      ='max_length[17]|numeric';
		$edit->exento->css_class ='inputnum';
		$edit->exento->size      =19;
		$edit->exento->maxlength =17;
		$edit->exento->rule='condi_required|callback_chobligatipo[NC]|positive';

		$edit->reteiva = new inputField('Ret. IVA','reteiva');
		$edit->reteiva->rule      ='max_length[17]|numeric';
		$edit->reteiva->css_class ='inputnum';
		$edit->reteiva->size      =19;
		$edit->reteiva->maxlength =17;
		$edit->reteiva->insertValue='0';
		$edit->reteiva->rule='condi_required|callback_chobligatipo[NC]|positive';

		$edit->afecta = new inputField('Factura Afectada','afecta');
		$edit->afecta->rule='callback_chafectanc|trim';
		$edit->afecta->size =15;

		//Para la retencion de iva si aplica
		$contribu= trim($this->datasis->traevalor('CONTRIBUYENTE'));
		$rif     = trim($this->datasis->traevalor('RIF'));
		if($contribu=='ESPECIAL' && strtoupper($rif[0])!='V'){
			$por_rete=$this->datasis->dameval('SELECT reteiva FROM sprv WHERE proveed='.$this->db->escape($proveed));
			if($por_rete!=100){
				$por_rete=0.75;
			}else{
				$por_rete=$por_rete/100;
			}
		}else{
			$por_rete=-1;
		}
		//fin de la retencion

		//Fin de los campos para la nc

		//Detalle del pago
		$edit->banco = new dropdownField('Banco <#o#>', 'banco_<#i#>');
		$edit->banco->option('','Seleccionar');
		$edit->banco->options('SELECT TRIM(codbanc) AS codbanc,CONCAT_WS(\' \',TRIM(codbanc),TRIM(banco),numcuent) FROM banc ORDER BY banco');
		$edit->banco->style  = 'width:260px;';
		$edit->banco->rule   = 'condi_required|callback_chbanc';
		$edit->banco->onchange = 'bancos(<#i#>);';
		$edit->banco->db_name   = 'codbanc';
		$edit->banco->rel_id    = 'bmov';
		
		$edit->moneda = new inputField('Monda <#o#>', 'moneda_<#i#>');
	    $edit->moneda->size        = 5;
	    //$edit->moneda->status      = 'modify';
		$edit->moneda->readonly = true;
	    $edit->moneda->insertValue = 'VES';
	    $edit->moneda->style       = 'text-align:center;';
	    $edit->moneda->db_name   = 'moneda';
		$edit->moneda->rel_id    = 'bmov';

		$edit->tipo_op = new  dropdownField('Tipo <#o#>', 'tipo_op_<#i#>');
		$edit->tipo_op->option('ND','Nota de debito');
		$edit->tipo_op->option('CH','Cheque');

		//$edit->tipo_op->option('NC','Nota de credito');
		$edit->tipo_op->style='width:100px;';
		$edit->tipo_op->rule ='condi_required|enum[CH,ND]|callback_chtipoop';
		$edit->tipo_op->db_name   = 'tipo_op';
		$edit->tipo_op->rel_id    = 'bmov';

		$edit->numche = new inputField('N&uacute;mero <#o#>', 'numche_<#i#>');
		$edit->numche->size     = 8;
		$edit->numche->style    = 'width:260px;';
		$edit->numche->rule     = 'required';
		$edit->numche->db_name  = 'numero';
		$edit->numche->rel_id   = 'bmov';
		$edit->numche->onchange = 'numizq(<#i#>);';
		$edit->numche->onfocus  = 'delnum(<#i#>);';

		/*$edit->benefi = new inputField('Beneficiario <#o#>', 'benefi_<#i#>');
		$edit->benefi->size       = 33;
		$edit->benefi->rule       = 'condi_required|callback_chtipo';
		//$edit->benefi->style      = 'width:140%;';
		$edit->benefi->insertValue= $sprv_nombre;
		$edit->benefi->db_name   = 'benefi';
		$edit->benefi->rel_id    = 'bmov';*/
		
		//Dolar
		$edit->mdivisa = new inputField('Moneda Banco <#o#>','mdivisa_<#i#>');
		$edit->mdivisa->rule='numeric';
		$edit->mdivisa->css_class='inputnum';
		$edit->mdivisa->size =11;
		$edit->mdivisa->maxlength =17;
		$edit->mdivisa->insertValue = '0.00';
		$edit->mdivisa->db_name   = 'mdivisa';
		$edit->mdivisa->rel_id    = 'bmov';
		$edit->mdivisa->onkeyup  = 'escribe(<#i#>);';

		$edit->montousd = new inputField('USDolar','montousd');
		$edit->montousd->rule='required';
		$edit->montousd->css_class='inputnum';
		$edit->montousd->size =11;
		$edit->montousd->maxlength =17;
		$edit->montousd->insertValue = '0.00';
		$edit->montousd->onkeyup  = 'escribeig();';
		// $edit->mdivisa2->db_name   = 'mdivisa';
		// $edit->mdivisa2->rel_id    = 'bmov';
		//$edit->mdivisa2->onkeyup  = 'escribe(<#i#>);';

		$edit->montoeur = new inputField('EUR','montoeur');
		$edit->montoeur->rule='required';
		$edit->montoeur->css_class='inputnum';
		$edit->montoeur->size =11;
		$edit->montoeur->maxlength =17;
		$edit->montoeur->insertValue = '0.00';
		$edit->montoeur->onkeyup  = 'escribeig();';

	
		$edit->montope = new inputField('PESOS','montope');
		$edit->montope->rule='required';
		$edit->montope->css_class='inputnum';
		$edit->montope->size =11;
		$edit->montope->maxlength =17;
		$edit->montope->insertValue = '0.00';
		$edit->montope->onkeyup  = 'escribeig();';

		$edit->spigtf = new inputField('IGTFS','spigtf');
		$edit->spigtf->css_class    = 'inputnum';
		$edit->spigtf->type      ='inputhidden';
		$edit->spigtf->size =15;
		$edit->spigtf->maxlength =18;
		//$edit->spigtf->insertValue = '0.00';
		
		$edit->spigtfd = new inputField('IGTFSD','spigtfd');
		$edit->spigtfd->css_class    = 'inputnum';
	
		$edit->spigtfd->type      ='inputhidden';
		$edit->spigtfd->size         = 15;
		$edit->spigtfd->maxlength    = 18;
		
		$edit->montobs = new inputField('Monto Bs <#o#>','montobs_<#i#>');
		$edit->montobs->rule		= 'numeric';
		$edit->montobs->css_class	= 'inputnum';
		$edit->montobs->size 		= 9;
		$edit->montobs->maxlength 	= 17;
		$edit->montobs->insertValue = '0.00';
		$edit->montobs->db_name   = 'monto';
		$edit->montobs->rel_id    = 'bmov';
		$edit->montobs->readonly = true;
		
		$edit->igtfp = new inputField('IGTFP <#o#>','igtfp_<#i#>');
		$edit->igtfp->rule		  = 'numeric';
		$edit->igtfp->css_class	  = 'inputnum';
		$edit->igtfp->size 		  = 10;
		$edit->igtfp->maxlength   = 20;
		$edit->igtfp->insertValue = '0.00';
		$edit->igtfp->style       = 'Background-color: #E4BBBB;color:#000000;font-weight:bold;';
		$edit->igtfp->db_name   = 'igtfp';
		$edit->igtfp->rel_id    = 'bmov';
		$edit->igtfp->readonly = true;
		
		$edit->montoprv = new inputField('Monto Prov <#o#>','montoprv_<#i#>');
		$edit->montoprv->rule		  = 'numeric';
		$edit->montoprv->css_class	  = 'inputnum';
		$edit->montoprv->size 		  = 10;
		$edit->montoprv->maxlength    = 17;
		$edit->montoprv->insertValue  = '0.00';
		$edit->montoprv->db_name   = 'montoprv';
		$edit->montoprv->rel_id    = 'bmov';
		$edit->montoprv->readonly = true;

		$edit->posdata = new dateonlyField('Fecha <#o#>','posdata_<#i#>');
		$edit->posdata->size =8;
		$edit->posdata->maxlength =8;
		//$edit->posdata->style = 'width:120px;';
		$edit->posdata->insertValue=date('Y-m-d');
		$edit->posdata->calendar = false;
		$edit->posdata->rule ='condi_required|chfecha';
		$edit->posdata->db_name   = 'fecha';
		$edit->posdata->rel_id    = 'bmov';
		//Fin del detalle del pago

		// Inicio detalle itppro
		$i=0;
		$arr_ivas=$arr_parr=array();
		$edit->detail_expand_except('itppro');
		//$edit->detail_expand_except('bmov');
		$sel=array('a.tipo_doc','a.numero','a.fecha','a.vence','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.impuesto','a.reteiva','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.reduiva','a.ppago');
		$this->db->select($sel);
		$this->db->from('sprm AS a');
		$this->db->where('a.cod_prv',$proveed);
		if(!empty($desde) && !empty($hasta)){
			$this->db->where('a.fecha >=',human_to_dbdate($desde));
			$this->db->where('a.fecha <=',human_to_dbdate($hasta));
		}
		$transac=$edit->get_from_dataobjetct('transac');
		if($transac!==false){
			$tipo_doc =$edit->get_from_dataobjetct('tipo_doc');
			$dbtransac=$this->db->escape($transac);
			$this->db->join('itppro AS b','a.tipo_doc = b.tipoccli AND a.numero=b.numccli AND a.transac='.$dbtransac);
			$this->db->where('a.tipo_doc',$tipo_doc);
		}else{
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
		}
		$this->db->order_by('a.fecha,a.vence');
		$query = $this->db->get();
		//echo $this->db->last_query();
		$sumtotalbs=0;
		$sumsaldobs=0;
		$sumsaldototal=0;
		$summontototal=0;
		foreach ($query->result() as $row){
			$sumtotalbs = $sumtotalbs+$row->monto;
			$sumsaldobs = $sumsaldobs+$row->saldo;
		}
		foreach ($query->result() as $row){

			$row->montasa   = floatval($row->montasa);
			$row->monredu   = floatval($row->monredu);
			$row->monadic   = floatval($row->monadic);
			$row->tasa      = floatval($row->tasa);
			$row->reducida  = floatval($row->reducida);
			$row->sobretasa = floatval($row->sobretasa);
			$row->exento    = floatval($row->exento);
			$row->impuesto  = floatval($row->impuesto);
			$row->reduiva   = floatval($row->reduiva);

			$arr_parr[$i] = array('saldoppago' => 0, 'ppago' => 0);
			$saldodesc = $row->saldo-$row->ppago;
			if($row->tipo_doc=='FC' && $row->ppago>0 && $saldodesc>0){
				$arr_parr[$i]['saldoppago'] = round($saldodesc,2);
				$arr_parr[$i]['ppago']      = $row->ppago;
			}

			if($row->montasa+$row->monredu+$row->monadic+$row->tasa+$row->reducida+$row->sobretasa+$row->exento > 0){
				$arr_ivas[$i]=array(
					'montasa'  =>$row->montasa  ,
					'monredu'  =>$row->monredu  ,
					'monadic'  =>$row->monadic  ,
					'tasa'     =>$row->tasa     ,
					'reducida' =>$row->reducida ,
					'sobretasa'=>$row->sobretasa,
					'exento'   =>$row->exento   ,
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

			$obj='cod_prv_'.$i;
			$edit->$obj = new autoUpdateField('cod_prv',$proveed,$proveed);
			$edit->$obj->rel_id  = 'itppro';
			$edit->$obj->ind     = $i;

			$obj='tipo_doc_'.$i;
			$edit->$obj = new inputField('Tipo_doc',$obj);
			$edit->$obj->db_name='tipo_doc';
			$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='max_length[2]';
			$edit->$obj->insertValue=$row->tipo_doc;
			$edit->$obj->size =4;
			$edit->$obj->maxlength =2;
			$edit->$obj->ind       = $i;
			$edit->$obj->type='inputhidden';

			$obj='numero_'.$i;
			$edit->$obj = new inputField('Numero',$obj);
			$edit->$obj->db_name='numero';
			$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='max_length[15]';
			$edit->$obj->insertValue=$row->numero;
			$edit->$obj->size =10;
			$edit->$obj->maxlength =8;
			$edit->$obj->ind       = $i;
			$edit->$obj->type='inputhidden';

			$obj='fecha_'.$i;
			$edit->$obj = new dateonlyField('Fecha',$obj);
			$edit->$obj->db_name='fecha';
			$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='chfecha';
			$edit->$obj->insertValue=$row->fecha;
			$edit->$obj->size =10;
			$edit->$obj->maxlength =8;
			$edit->$obj->ind       = $i;
			$edit->$obj->type='inputhidden';

			$obj='monto_'.$i;
			$edit->$obj = new inputField('Monto',$obj);
			$edit->$obj->db_name='monto';
			$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			$edit->$obj->insertValue=$row->monto;
			$edit->$obj->maxlength =18;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';

			$obj='riva_'.$i;
			$edit->$obj = new hiddenField('riva',$obj);
			$edit->$obj->db_name='riva';
			$edit->$obj->rel_id = 'itppro';
			$fecha  = str_replace('-','',$row->fecha);
			if(floatval($row->reteiva)>0){
				if($fecha>=$rivafechai && $fecha<=$rivafechac){
					$aplrete='S';
				}else{
					$aplrete='V';
				}
			}else{
				$aplrete='N';
			}
			$edit->$obj->insertValue= $aplrete;
			$edit->$obj->ind        = $i;
			$edit->$obj->showformat ='decimal';

			$obj='saldo_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($row->saldo));
			$edit->$obj->ind = $i;

			$obj='vence_'.$i;
			$edit->$obj = new freeField($obj,$obj,dbdate_to_human($row->vence));
			$edit->$obj->ind = $i;
			
			//Campos dolarizados
			//Variable para origen del doc
			$origendoc  = '';
			$origentasa = '';
			//Usa la tasa dependiendo del origen
			$dbnum = $this->db->escape($row->numero);
			$dbpro = $this->db->escape($proveed);
			$mSQL  = 'SELECT COUNT(*) FROM scst WHERE numero='.$dbnum.' AND proveed='.$dbpro;
			$query = $this->datasis->dameval($mSQL);
			if($query>0){
				//En el caso que provenga de compra
				$origendoc='Compra';
				$dbcdolar = $this->datasis->dameval('SELECT cdolar FROM scst WHERE numero='.$dbnum.' AND proveed='.$dbpro);
				if($dbcdolar>0){
					$dolarhoy   = $dbcdolar;
					$origentasa = 'Tasa original del Doc.';
				}else{
					$dolarhoy = $this->datasis->tasadolarfecha($row->fecha);
					if($dolarhoy<=0){
						/*$dolarhoy=$this->datasis->tasadolar();*/
						$dolarhoy=0;
						$origentasa = 'Doc sin tasa, usa tasa hoy';
					}else{
						$origentasa = 'Tasa de la fecha del Doc.';
					}
				}
			}else{
				//En el caso que provenga de gasto
				$origendoc='Gasto';
				$dbcdolar = $this->datasis->dameval('SELECT cdolar  FROM gser WHERE numero='.$dbnum.' AND proveed='.$dbpro.' AND tipo_doc <> "XX"');
				$dbmontog = $this->datasis->dameval('SELECT totbruto FROM gser WHERE numero='.$dbnum.' AND proveed='.$dbpro);
				if($dbcdolar>0){
					$dolarhoy   = $dbcdolar;
					$origentasa = 'Tasa original del Doc.';
				}else{
					$dolarhoy = $this->datasis->tasadolarfecha($row->fecha);
					if($dolarhoy<=0){
						/*$dolarhoy=$this->datasis->tasadolar();*/
						$dolarhoy=0;
						$origentasa = 'Doc sin tasa, usa tasa hoy';
					}else{
						$origentasa = 'Tasa de la fecha del Doc.';
					}
				}
			}
			//Fin usa la tasa dependiendo del origen
			
			$obj='origent_'.$i;
			$edit->$obj = new freeField($obj,$obj,$origentasa);
			$edit->$obj->ind = $i;
			
			//$obj='saldod_'.$i;
			//$edit->$obj = new freeField($obj,$obj,nformat($row->saldo/$dolarhoy));
			//$edit->$obj->ind = $i;
			
			$obj='saldod_'.$i;
			$edit->$obj = new inputField('Saldod',$obj);
			//$edit->$obj->db_name='monto';
			//$edit->$obj->rel_id = 'itppro';
			//$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			if($dolarhoy>0)$edit->$obj->insertValue =$row->saldo/$dolarhoy;
			if($dolarhoy==0)$edit->$obj->insertValue=nformat(0);
			$edit->$obj->maxlength =18;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';
			
			$obj='montod_'.$i;
			if($dolarhoy>0)$edit->$obj  = new freeField($obj,$obj,nformat($row->monto/$dolarhoy));
			if($dolarhoy==0)$edit->$obj = new freeField($obj,$obj,nformat(0));
			$edit->$obj->ind = $i;
			
			//Origen del documento
			$obj='origen_'.$i;
			$edit->$obj = new freeField($obj,$obj,$origendoc);
			$edit->$obj->ind = $i;
			
			//Tasa del documento
			//$obj='dolardoc_'.$i;
			//$edit->$obj = new freeField($obj,$obj,$dolarhoy);
			//$edit->$obj->ind = $i;
			
			$obj='dolardoc_'.$i;
			$edit->$obj = new inputField('dolardoc_',$obj);
			//$edit->$obj->db_name='monto';
			//$edit->$obj->rel_id = 'itppro';
			$edit->$obj->rule='max_length[18]|numeric';
			$edit->$obj->css_class='inputnum';
			$edit->$obj->size =20;
			$edit->$obj->insertValue =$dolarhoy;
			$edit->$obj->maxlength =18;
			$edit->$obj->ind       = $i;
			$edit->$obj->showformat='decimal';
			$edit->$obj->type='inputhidden';
			
			//Totales
			if($dolarhoy>0){
				$sumsaldototal=$sumsaldototal+($row->saldo/$dolarhoy);
				$summontototal=$summontototal+($row->monto/$dolarhoy);
			}
			
			$obj='montot_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($sumtotalbs));
			$edit->$obj->ind = $i;
			
			$obj='saldot_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($sumsaldobs));
			$edit->$obj->ind = $i;
			
			$obj='montodt_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($summontototal));
			$edit->$obj->ind = $i;
			
			$obj='saldodt_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($sumsaldototal));
			$edit->$obj->ind = $i;
			
			//Dias de vencimiento
			$hoy  = date("Y-m-d");
			$dias = (strtotime($row->fecha)-strtotime($hoy))/86400;
			$dias = abs($dias); $dias = floor($dias);
			$diasvence = $dias;
			
			$obj='dias_'.$i;
			$edit->$obj = new freeField($obj,$obj,$diasvence);
			$edit->$obj->ind = $i;
			
			//Diferencia en cambio
			$obj='itcambio_'.$i;
			$edit->$obj = new inputField('Dif.Cambio',$obj);
			$edit->$obj->db_name      = 'cambio';
			$edit->$obj->rel_id       = 'itppro';
			//$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chabono[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style        = 'background-color:#FFFFFF';
			$edit->$obj->onfocus      = 'itcambio(this);';
			$edit->$obj->onkeyup      = 'itcambioescribe(this);';

			$obj='abono_'.$i;
			$edit->$obj = new inputField('Abono',$obj);
			$edit->$obj->db_name      = 'abono';
			$edit->$obj->rel_id       = 'itppro';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chabono[$i]";
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			
			$edit->$obj->onfocus      = 'itsaldo(this,'.round($row->saldo,2).');';
			$obj='pagobs_'.$i;
			$edit->$obj = new inputField('Pago Bs',$obj);
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->type      ='inputhidden';
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;

			//$edit->$obj->onfocus      = 'itpagobs(this,'.round($row->saldo,2).');';
			
			$obj='pagousd_'.$i;
			$edit->$obj = new inputField('Pago USD',$obj);
			$edit->$obj->css_class    = 'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->type      ='inputhidden';
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			
			//$edit->$obj->onfocus      = 'itsaldo(this,'.round($row->saldo,2).');';
			$i++;
		}
		//fin de campos para detalle

		$edit->tipo_doc = new  dropdownField('Tipo doc.', 'tipo_doc');
		if($i>0){
			$edit->tipo_doc->option('AB','Abono');
			//$edit->tipo_doc->option('NC','Nota de credito');
		}else{
			//$edit->tipo_doc->insertValue='AN';
		}
		//$edit->tipo_doc->option('AN','Anticipo');
		$edit->tipo_doc->onchange='chtipodoc()';
		$edit->tipo_doc->style='width:140px;';
		$edit->tipo_doc->rule ='enum[AB,NC,AN]|required';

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
			$conten['json_ptasa']= json_encode($arr_ptasa);
			$conten['json_ivas'] = json_encode($arr_ivas);
			$conten['arr_parr']  = $arr_parr;
			$conten['cana']      = $i;
			$conten['form']      = & $edit;
			$conten['bene']		 = $sprv_nombre;
			$conten['tipodocu']	 = $edit->tipo_doc->newValue;
			$conten['title']     = ("Proveedor: (${proveed}) ${sprv_nombre} RIF: ${sprv_rif}"); //CAmbio aqui nuevo
			$conten['por_rete']  = $por_rete;

			$this->load->view('view_pprv', $conten);
		}
	}

	function chdepto($dpto){
		$tipo  = $this->input->post('tipo_doc');
		if($tipo=='AN' && empty($dpto)){
			$this->validation->set_message('chdepto', 'El campo %s es necesario para los anticipos.');
			return false;
		}
		return true;
	}

	function chbanc($val){
		$tipo  = $this->input->post('tipo_doc');
		if($tipo=='NC') return true;
		if(empty($val)){
			$this->validation->set_message('chbanc', 'El campo %s es obligatorio.');
			return false;
		}else{
			if(!$this->validation->existeban($val)){
				$this->validation->set_message('chbanc', 'El banco propuesto en el campo %s no existe.');
				return false;
			}
		}
		return true;
	}

	function montoig($monto){
		$monto  = $this->input->post('monto');
		if($monto=0){
			$this->validation->set_message('montoig', 'El campo %s es necesario para los anticipos.');
			return false;
		}
		return true;
	}

	function chbmovrep($numref){
		$doctipo = $this->input->post('tipo_doc');

		if($doctipo=='NC') return true;

		$codban = $this->input->post('banco');
		$tipo   = $this->input->post('tipo_op');
		$numero = str_pad(trim($numref), 12,'0', STR_PAD_LEFT);
		$dbcodban = $this->db->escape($codban);

		$sql     = "SELECT tbanco FROM banc WHERE codbanc=${dbcodban}";
		$tipoban = $this->datasis->dameval($sql);
		if($tipoban=='CAJ') return true;

		if(empty($numref) && $tipo=='CH'){
			$this->validation->set_message('chbmovrep', 'El campo %s es obligatorio');
			return false;
		}else{
			$this->validation->set_message('chbmovrep', 'Ya existe un movimiento en banco con las mismas caracteristicas dadas previamente registrado.');
		}

		$dbtipo   = $this->db->escape($tipo);
		$dbnumero = $this->db->escape($numero);

		$mSQL = "SELECT COUNT(*) AS cana FROM bmov WHERE tipo_op=${dbtipo} AND numero=${dbnumero} AND codbanc=${dbcodban}";
		$cana = intval($this->datasis->dameval($mSQL));

		if($cana>0){
			return false;
		}else{
			return true;
		}
	}

	function printrete($id_sprm,$firma=''){
		$sel=array('b.id');
		$this->db->select($sel);
		$this->db->from('sprm AS a');
		$this->db->join('riva AS b','a.transac=b.transac');
		$this->db->where('a.id' , $id_sprm);
		$mSQL_1 = $this->db->get();

		if ($mSQL_1->num_rows() == 0){ show_error('Retención no encontrada');}

		$row = $mSQL_1->row();
		$id  = $row->id;
		redirect("formatos/ver/RIVA/${id}/${firma}");
	}

	function printreteislr($iid,$firma=''){
		$ecto=false;
		$iid = intval($iid);
		if($iid>0){
			$transac   = trim($this->datasis->dameval("SELECT transac FROM sprm WHERE id=${iid}"));
			$dbtransac = $this->db->escape($transac);

			$id = intval($this->datasis->dameval('SELECT id FROM gser WHERE transac='.$dbtransac));
			if($id>0){
				$ecto=true;
				redirect("formatos/ver/GSERRT/${id}/${firma}");
			}

			$id = intval($this->datasis->dameval('SELECT id FROM scst WHERE transac='.$dbtransac));
			if($id>0){
				$ecto=true;
				redirect("formatos/ver/SCSTRT/${id}/${firma}");
			}
		}
		if(!$ecto){
			show_error('Retención no encontrada');
		}
	}

	function chtipoop($val){
		$tipo  = $this->input->post('tipo_doc');
		if($tipo=='NC') return true;
		$banco  = $this->input->post('banco');
		$dbbanco= $this->db->escape($banco);
		$tbanco = trim($this->datasis->dameval("SELECT tbanco FROM banc WHERE codbanc=${dbbanco}"));

		//if($tbanco=='CAJ' && $val=='CH'){
			//$this->validation->set_message('chtipoop', 'El campo %s no puede ser cheque cuando se paga por caja.');
			//return false;
		//}
		return true;
	}

	function chppago($monto,$i){
		$tipo   = $this->input->post('tipo_doc');
		$monto  = floatval($monto);
		$itmonto= floatval($this->input->post('abono_'.$i));
		if($tipo=='NC' && $monto>0){
			$this->validation->set_message('chppago', 'No se puede hacer pronto pago cuando el tipo de documento es una nota de cr&eacute;dito.');
			return false;
		}

		if($itmonto<=0 && $monto>0){
			$this->validation->set_message('chppago', 'No se puede hacer pronto pago cuando a un efecto que no esta abonado.');
			return false;
		}
		return true;
	}

	function chmontasa($impuesto,$tipo){
		if($tipo=='R'){
			$base  = floatval($this->input->post('monredu'));
			$ptasa = floatval($this->input->post('preducida'));
		}elseif($tipo=='A'){
			$base  = floatval($this->input->post('monadic'));
			$ptasa = floatval($this->input->post('psobretasa'));
		}else{
			$base  = floatval($this->input->post('montasa'));
			$ptasa = floatval($this->input->post('ptasa'));
		}
		$ptasa = $ptasa/100;
		$impuesto=floatval($impuesto);
		if(abs($impuesto-($base*$ptasa))>0.2){
			$this->validation->set_message('chmontasa', 'El monto del impuesto %s no coincide con la tasa.');
			return false;
		}
		return true;
	}
	
	//******************************************************************
	// Pre insert pagos
	function _pre_pprv_insert($do){
		$tipo_doc = $do->get('tipo_doc');
		//campos aqui para validar fechas 
		$fecha     = $do->get('fecha');

		$cod_prv   = $do->get('cod_prv');
		$dbcod_prv = $this->db->escape($cod_prv);
		//campos aqui para validar fechas 
		$fecha     = $do->get('fecha');
		$monto     = $do->get('monto');
		$fiscal    = trim($this->datasis->dameval("SELECT fiscal FROM sprv WHERE proveed='$cod_prv'"));

		$cfecha = intval(str_replace('-','',$fecha));
		$rel    = 'itppro';
		$cana   = $do->count_rel($rel);
		for($i = 0;$i < $cana; $i++){
			$itabono  = floatval($do->get_rel($rel, 'abono', $i));
			$itpppago = floatval($do->get_rel($rel, 'ppago', $i));
			$ittipo   = $do->get_rel($rel, 'tipo_doc', $i);
			$itnumero = $do->get_rel($rel, 'numero'  , $i);
			$itfecha  = $do->get_rel($rel, 'fecha'   , $i);
			
			if(empty($itabono) || $itabono==0){
				continue; 
			}else{
				$citfecha  = intval(str_replace('-','',$itfecha));
				$dbittipo   = $this->db->escape($ittipo);
				$dbitnumero = $this->db->escape($itnumero);
				if($citfecha>$cfecha){
					$do->error_message_ar['pre_ins']='No puede pagar un efecto con una fecha anterior a su emision como el caso de '.$ittipo.$itnumero;
					return false;
				}
			}
		}
		if($tipo_doc!='NC'){
			$rel      = 'bmov';
			$summonto = 0; 
			$sumigtf  = 0; 
			$cana     = $do->count_rel($rel);
			for($i = 0;$i < $cana;$i++){
				$banco     = $do->get_rel($rel, 'codbanc', $i);
				$tipo_op   = $do->get_rel($rel, 'tipo_op', $i);
				$montobmov = $do->get_rel($rel, 'monto',   $i);
				$montoigtf = $do->get_rel($rel, 'igtfp',   $i);
				//verifica monto aqui
				$sumigtf   = $sumigtf+$montoigtf; 
				if($tipo_op=='NC'){
					$summonto = $summonto-$montobmov;
				}else{
					$summonto = $summonto+$montobmov;
				}
				$this->_pre_pprv_insert_2($do,$banco,$tipo_op);
			}
		
			$monton = floatval($monto);
			if($fiscal=='S'){
				$montot = floatval($summonto);
			}else{
				$montot = floatval($summonto-$sumigtf);
			}
		
			$result = strcmp($monton, $montot);
			//verifica monto aqui
			if($result == 0){
				$this->_pre_pprv_insert_2($do,$banco,$tipo_op);
			}else{
				$do->error_message_ar['pre_ins']='El monto del abono tiene que ser igual al monto pagado al banco, aplique diferencia ';
				return false;
			}
		}else{
			$this->_pre_pprv_insert_2($do,$banco='',$tipo_op='');
		}
		$this->guardaitppro($do);
	}

	//******************************************************************
	// Guarda itppro
	function guardaitppro($do){
		$tipo_doc  = $do->get('tipo_doc');
		$cod_prv   = $do->get('cod_prv');
		$dbcod_prv = $this->db->escape($cod_prv);
		$estampa   = $do->get('estampa');
		$usuario   = $do->get('usuario');
		$hora      = $do->get('hora');
		$transac   = $do->get('transac');

		$arr_itimpuestos=array();

		$rel       = 'itppro';
		$sumcambio = 0;
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$ittipo     = $do->get_rel($rel, 'tipo_doc', $i);
			$itnumero   = $do->get_rel($rel, 'numero'  , $i);
			$dbittipo   = $this->db->escape($ittipo);
			$dbitnumero = $this->db->escape($itnumero);
			$itabono  	= floatval($do->get_rel($rel, 'abono', $i));

			$mSQL = "
				SELECT impuesto,monto,montasa,monredu,monadic,tasa,reducida,sobretasa,exento,noabonable,reteiva,reten,monto-abonos AS saldo 
				FROM sprm 
				WHERE cod_prv=${dbcod_prv} AND tipo_doc=${dbittipo} AND numero=${dbitnumero}";
			
			$rrow       = $this->datasis->damerow($mSQL);
			$itimpuesto = floatval($rrow['impuesto']);
			$itmonto    = floatval($rrow['monto']);
			
			if($itmonto==0)$itmonto=1;
			$arr_itimpuestos[$i]=round($itabono*$itimpuesto/$itmonto,2);
		}

		$rel       = 'itppro';
		$sumcambio = 0;
		$cana      = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){

			$itcambio  = floatval($do->get_rel($rel, 'cambio', $i));
			$sumcambio = $sumcambio+$itcambio;
			$itabono   = floatval($do->get_rel($rel, 'abono', $i));
			if(empty($itabono) || $itabono==0){
				$do->rel_rm($rel,$i);
			}else{
				$ittipo    = $do->get_rel($rel, 'tipo_doc', $i);
				$itnumero  = $do->get_rel($rel, 'numero'  , $i);


				$dbittipo   = $this->db->escape($ittipo);
				$dbitnumero = $this->db->escape($itnumero);

				$mSQL = "SELECT impuesto, monto, montasa, monredu, monadic, tasa, reducida, sobretasa, 
								exento, noabonable, reteiva, reten, monto-abonos AS saldo 
						 FROM sprm 
						 WHERE cod_prv=${dbcod_prv} AND tipo_doc=${dbittipo} AND numero=${dbitnumero}";
				$rrow=$this->datasis->damerow($mSQL);

				$itimpuesto = $arr_itimpuestos[$i];
				if(!empty($impuesto)){
					$rriva = $reteiva*$itimpuesto/$impuesto;
				}else{
					$rriva = 0;
				}
				
				$do->set_rel($rel, 'tipoppro', $tipo_doc, $i);
				$do->set_rel($rel, 'cod_prv' , $cod_prv , $i);
				$do->set_rel($rel, 'estampa' , $estampa , $i);
				$do->set_rel($rel, 'hora'    , $hora    , $i);
				$do->set_rel($rel, 'usuario' , $usuario , $i);
				$do->set_rel($rel, 'transac' , $transac , $i);
				$do->set_rel($rel, 'mora'    , 0        , $i);
				$do->set_rel($rel, 'reteiva' , $rriva   , $i);
				$do->set_rel($rel, 'reten'   , 0, $i);
				$do->set_rel($rel, 'cambio'  , $itcambio, $i);
				//$do->set_rel($rel, 'reteiva' , 0, $i);
			} 

			if($itcambio>0){
				$this->it_cambio[]=[
					'tipo'     => $ittipo,
					'numero'   => $itnumero,
					'monto'    => $itcambio,
					'fecha'    => $do->get_rel($rel, 'fecha', $i),
				];
			}
			
			if($itcambio<0){
				$this->it_cambio[]=[
					'tipo'     => $ittipo,
					'numero'   => $itnumero,
					'monto'    => $itcambio,
					'fecha'    => $do->get_rel($rel, 'fecha', $i),
				];
			}
		}
	}

	//******************************************************************
	//
	function _pre_pprv_insert_2($do,$banco,$tipo_op){
		$tipo_doc  = $do->get('tipo_doc');
		$estampa   = $do->get('estampa');
		$usuario   = $do->get('usuario');
		$hora      = $do->get('hora');
		$transac   = $do->get('transac');
		$cod_prv   = $do->get('cod_prv');
		$dbcod_prv = $this->db->escape($cod_prv);
		$fecha     = $do->get('fecha');
		$fecapl    = $do->get('fecapl');
		$codigo    = $do->get('codigo');
		$reteiva   = floatval($do->get('reteiva'));

		if($tipo_doc=='NC'){
			$banco   = $do->get('banco');
			$tipo_op = $do->get('tipo_op');
		}

		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$reduiva  = floatval($do->get('reduiva'));
			$rebamonto= floatval($do->get('rebamonto'));
		}else{
			$reduiva = $rebamonto = 0;
		}

		$this->ppagodata = $ivadata=array(
			'montasa'  => 0,
			'monredu'  => 0,
			'monadic'  => 0,
			'tasa'     => 0,
			'reducida' => 0,
			'sobretasa'=> 0,
			'exento'   => 0
		);

		//Elimina los comodines
		$do->rm_get('ptasa');
		$do->rm_get('preducida');
		$do->rm_get('padicional');
		$do->rm_get('apltasa');

		$cfecha = intval(str_replace('-','',$fecha));
		$ppago  = $totalab = $impuesto = $ppimpuesto = 0;
		$arr_itimpuestos = array();
		//Totaliza el abonado
		$rel  = 'itppro';
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$itabono  = floatval($do->get_rel($rel, 'abono', $i));
			$itpppago = floatval($do->get_rel($rel, 'ppago', $i));
			$ittipo   = $do->get_rel($rel, 'tipo_doc', $i);
			$itnumero = $do->get_rel($rel, 'numero'  , $i);
			$itfecha  = $do->get_rel($rel, 'fecha'   , $i);

			if(empty($itabono) || $itabono==0){
				continue;
			}else{
				$totalab   += $itabono;
				$dbittipo   = $this->db->escape($ittipo);
				$dbitnumero = $this->db->escape($itnumero);

				$citfecha  = intval(str_replace('-','',$itfecha));
				if($citfecha>$cfecha){
					$do->error_message_ar['pre_ins']='No puede pagar un efecto con una fecha anterior a la emision del pago como el caso de '.$ittipo.$itnumero;
					return false;
				}

				$rrow=$this->datasis->damerow("SELECT impuesto,monto,montasa,monredu,monadic,tasa,reducida,sobretasa,exento,noabonable,reteiva,reten,monto-abonos AS saldo FROM sprm WHERE cod_prv=${dbcod_prv} AND tipo_doc=${dbittipo} AND numero=${dbitnumero}");
				if(empty($rrow)){
					$do->error_message_ar['pre_ins']='Efecto inexistente '.$ittipo.$itnumero;
					return false;
				}
				$itimpuesto  = floatval($rrow['impuesto']);
				$itmonto     = floatval($rrow['monto']);
				$itnoabonale = floatval($rrow['noabonable']);
				$itsaldo     = floatval($rrow['saldo']);
				$itreteiva   = floatval($rrow['reteiva']);
				$itreten     = floatval($rrow['reten']);
				$arr_itimpuestos[$i]=round($itabono*$itimpuesto/$itmonto,2);

				if($itabono+$itpppago > $itsaldo){
					$do->error_message_ar['pre_ins']='No se puede abonar un monto mayor al saldo para el efecto '.$ittipo.$itnumero;
					return false;
				}

				if($tipo_doc=='AB' && $itnoabonale>0){
					$yaabonado=$this->datasis->dameval("SELECT SUM(abono) AS val FROM itppro WHERE tipoppro='AB' AND tipo_doc=${dbittipo} AND numero=${dbitnumero} AND cod_prv=${dbcod_prv}");
					$yaabonado=floatval($yaabonado);

					$ddif=($yaabonado+$itabono+$itpppago)-($itmonto-$itnoabonale-$itreteiva-$itreten);
					if($ddif > $itmonto*0.001){
						$do->error_message_ar['pre_ins']='El efecto '.$ittipo.$itnumero.' tiene un saldo bloqueado de '.nformat($itnoabonale).' que solo puede ser pagado con una NC';
						return false;
					}
				}

				if($tipo_doc=='NC'){

					$ivadata['montasa'  ] += floatval($rrow['montasa'  ])*$itabono/$itmonto;
					$ivadata['monredu'  ] += floatval($rrow['monredu'  ])*$itabono/$itmonto;
					$ivadata['monadic'  ] += floatval($rrow['monadic'  ])*$itabono/$itmonto;
					$ivadata['tasa'     ] += floatval($rrow['tasa'     ])*$itabono/$itmonto;
					$ivadata['reducida' ] += floatval($rrow['reducida' ])*$itabono/$itmonto;
					$ivadata['sobretasa'] += floatval($rrow['sobretasa'])*$itabono/$itmonto;
					$ivadata['exento'   ] += floatval($rrow['exento'   ])*$itabono/$itmonto;
				}

				if(empty($itpppago)){
					$do->set_rel($rel,'ppago',0,$i);
					$itpppago=0;
				}else{
					$ppago     += $do->get_rel($rel, 'ppago', $i);
					$ppimpuesto+= round($itpppago*$itimpuesto/$itmonto,2);

					$this->ppagodata['montasa'  ]= floatval($rrow['montasa'  ])*$itpppago/$itmonto;
					$this->ppagodata['monredu'  ]= floatval($rrow['monredu'  ])*$itpppago/$itmonto;
					$this->ppagodata['monadic'  ]= floatval($rrow['monadic'  ])*$itpppago/$itmonto;
					$this->ppagodata['tasa'     ]= floatval($rrow['tasa'     ])*$itpppago/$itmonto;
					$this->ppagodata['reducida' ]= floatval($rrow['reducida' ])*$itpppago/$itmonto;
					$this->ppagodata['sobretasa']= floatval($rrow['sobretasa'])*$itpppago/$itmonto;
					$this->ppagodata['exento'   ]= floatval($rrow['exento'   ])*$itpppago/$itmonto;
				}

				$impuesto  += round(($itabono-$itpppago)*$itimpuesto/$itmonto,2);
			}

			$do->rel_rm_field($rel,'riva',$i);
		}
		$totalab=round($totalab,2);
		$this->ppimpuesto=$ppimpuesto;

		if($tipo_doc=='NC'){
			$montasa   = floatval($do->get('montasa'  ));
			$monredu   = floatval($do->get('monredu'  ));
			$monadic   = floatval($do->get('monadic'  ));
			$tasa      = floatval($do->get('tasa'     ));
			$reducida  = floatval($do->get('reducida' ));
			$sobretasa = floatval($do->get('sobretasa'));
			$exento    = floatval($do->get('exento'   ));

			//Limpia la forma de pago ya que no se necesita para una NC
			$do->set('banco'  ,'');
			$do->set('tipo_op','');
			$do->set('numche' ,'');
			$do->set('benefi' ,'');
			$do->set('posdata','');

			$iivast = $montasa+$monredu+$monadic+$tasa+$reducida+$sobretasa+$exento-$rebamonto;

			if(abs($iivast-$totalab)>0.2){
				$do->error_message_ar['pre_ins']="El monto detallado de los impuestos no coincide con el monto total (${iivast} - ${totalab}).";
				return false;
			}

			if($montasa>0 && $ivadata['montasa']<=0){
				$do->error_message_ar['pre_ins']='No puede realizar una NC con impuesto general si los documentos afectados no tienen este impuesto.';
				// Arregla por si viene de datasis
				$mSQL = 'UPDATE sprm a JOIN scst b ON a.transac=b.transac AND a.numero=b.numero  AND a.tipo_doc = b.tipo_doc
						SET a.nfiscal = b.nfiscal, a.montasa = b.cgenera, a.monredu = b.creduci,
						a.monadic = b.cadicio, a.tasa = b.civagen,
						a.reducida = b.civared, a.sobretasa = b.civaadi, a.exento    = b.cexento
						WHERE a.nfiscal IS NULL';
				$this->db->simple_query($mSQL);

				return false;
			}

			if($monredu>0 && $ivadata['monredu']<=0){
				$do->error_message_ar['pre_ins']='No puede realizar una NC con impuesto reducido si los documentos afectados no tienen este impuesto.';
				return false;
			}

			if($sobretasa>0 && $ivadata['sobretasa']<=0){
				$do->error_message_ar['pre_ins']='No puede realizar una NC con impuesto adicional si los documentos afectados no tienen este impuesto.';
				return false;
			}

/*
			if($exento>0 && $ivadata['exento']<=0){
				$do->error_message_ar['pre_ins']='No puede realizar una NC con monto exento si los documentos afectados no tienen este monto.';
				return false;
			}
*/
			$impuesto = $sobretasa+$reducida+$tasa;
		}else{
			$reteiva=0;
		}

		//Inicio Validaciones
		if($tipo_doc=='NC' && $ppago>0){
			$do->error_message_ar['pre_ins']='No puede tener una nota de credito con pronto pago.';
			return false;
		}
		if($tipo_doc=='NC' || $tipo_doc=='AB'){
			//Debe borrar los detalles del pago
			if($totalab==0){
				$do->error_message_ar['pre_ins']='Debe relacionar el pago con algun movimiento';
				return false;
			}
		}elseif($tipo_doc=='AN'){
			$do->truncate_rel('itppro');
			if($totalab!=0){
				$do->error_message_ar['pre_ins']='Un anticipo no puede estar relacionado con algun efecto, en tal caso seria un abono';
				return false;
			}
			
			$totalab= floatval($do->get('monto'));
			if($totalab<=0){
				$do->error_message_ar['pre_ins']='Debe colocar el monto del anticipo.';
				return false;
			}
			$ppago  = 0;
		}
		//Fin de las validaciones

		$tbanco   = '';
		$transac  = $this->datasis->prox_sql('ntransa',$this->datasis->long);
		$mcontrol = $this->datasis->prox_sql('nsprm'  ,$this->datasis->long);
		if($tipo_doc!='NC'){
			$mnroegre  = $this->datasis->prox_sql('negreso',$this->datasis->long);
			$bdata     = Common::_traebandata($banco);
			$tbanco    = $bdata['tbanco'];
			$mndebito  = ($tipo_op == 'ND' && $tbanco != 'CAJ')? $this->datasis->prox_sql('ndebito',$this->datasis->long) : '';
			$mncausado = '';
		}else{
			$mnroegre  = '';
			$mndebito  = '';
			$mncausado = $this->datasis->prox_sql('ncausado',$this->datasis->long);
		}

		if($tipo_doc == 'AB'){
			$xnumero = $this->datasis->prox_sql('num_ab',8); //,$this->datasis->long);
		}elseif($tipo_doc == 'AN'){
			$xnumero = $this->datasis->prox_sql('num_an',8); //,$this->datasis->long);
		}else{
			$xnumero = substr($do->get('serie'),-8);
		}
		$do->set('numero',$xnumero);

		$row = $this->datasis->damerow('SELECT nombre FROM sprv WHERE proveed='.$this->db->escape($cod_prv));
		if(!empty($row)){
			$do->set('nombre' ,$row['nombre']);
		}

		$rel       = 'itppro';
		$sumcambio = 0;
		$cana      = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$itcambio = floatval($do->get_rel($rel, 'cambio', $i));
			$sumcambio=$sumcambio+$itcambio;
		}

		$observa=$do->get('observa1');
		if(strlen($observa)>50){
			$do->set('observa1',substr($observa,0 ,50));
			$obs2 =  substr($observa,50,50);
			if($obs2!==false){
				$do->set('observa2',$obs2);
			}
		}

		$do->set('vence'   , $fecha);
		$do->set('causado' , $mncausado);
		$do->set('negreso' , $mnroegre);
		$do->set('ndebito' , $mndebito);
		$do->set('monto'   , $totalab-$ppago+$sumcambio);
		$do->set('impuesto', $impuesto);
		$do->set('reten'   , 0);
		$do->set('ppago'   , $ppago);
		$do->set('control' , $mcontrol);
		$do->set('cambio'  , $sumcambio);
		if($tipo_doc=='NC'){
			$serie = $do->get('serie');
		}else{
			$do->set('nfiscal' , '');
		}
		$do->set('mora'    , 0 );
		$do->set('comprob' , '');
		if($tipo_doc=='AB' || $tipo_doc=='NC'){
			$do->set('abonos'  , $totalab-$ppago);
			if($tipo_doc=='NC'){
				$do->set('fecdoc',$itfecha);
			}else{
				$do->set('fecdoc',$fecha);
			}
		}else{
			$do->set('abonos'  , 0);
		}
		if($tipo_doc=='AB')
			$do->set('fecapl',$fecha);

		$do->set('transac', $transac);
		if($tipo_doc!='NC'){
			if($tbanco=='CAJ'){
				$do->set('numche' , str_pad($this->datasis->banprox($banco), 12,'0', STR_PAD_LEFT));
				$do->set('tipo_op','ND' );
			}else{
				$do->set('numche' , str_pad($do->get('numche'), 12,'0', STR_PAD_LEFT));
			}
		}
		if(!empty($codigo)){
			$dbcodigo = $this->db->escape($codigo);
			$do->set('descrip' ,$this->datasis->dameval("SELECT TRIM(nombre) AS val FROM botr WHERE codigo=${dbcodigo}"));
		}
		return true;
	}

	//******************************************************************
	// preinsert old
	function _pre_pprv_insert_old($do){
		$tipo_doc = $do->get('tipo_doc');
		$estampa  = $do->get('estampa');
		$usuario  = $do->get('usuario');
		$hora     = $do->get('hora');
		$transac  = $do->get('transac');
		$cod_prv  = $do->get('cod_prv');
		$banco    = $do->get('banco');
		$dbcod_prv= $this->db->escape($cod_prv);
		$tipo_op  = $do->get('tipo_op');
		$fecha    = $do->get('fecha');
		$fecapl   = $do->get('fecapl');
		$codigo   = $do->get('codigo');
		$reteiva  = floatval($do->get('reteiva'));

		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$reduiva  = floatval($do->get('reduiva'));
			$rebamonto= floatval($do->get('rebamonto'));
		}else{
			$reduiva = $rebamonto = 0;
		}

		$this->ppagodata=$ivadata=array(
			'montasa'  =>0,
			'monredu'  =>0,
			'monadic'  =>0,
			'tasa'     =>0,
			'reducida' =>0,
			'sobretasa'=>0,
			'exento'   =>0
		);

		//Elimina los comodines
		$do->rm_get('ptasa');
		$do->rm_get('preducida');
		$do->rm_get('padicional');
		$do->rm_get('apltasa');

		$cfecha=intval(str_replace('-','',$fecha));
		$ppago=$totalab=$impuesto=$ppimpuesto=0;
		$arr_itimpuestos=array();
		//Totaliza el abonado
		$rel='itppro';
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$itabono  = floatval($do->get_rel($rel, 'abono', $i));
			$itpppago = floatval($do->get_rel($rel, 'ppago', $i));
			$ittipo   = $do->get_rel($rel, 'tipo_doc', $i);
			$itnumero = $do->get_rel($rel, 'numero'  , $i);
			$itfecha  = $do->get_rel($rel, 'fecha'   , $i);
			
			

			if(empty($itabono) || $itabono==0){
				continue;
			}else{
				$totalab   += $itabono;
				$dbittipo   = $this->db->escape($ittipo);
				$dbitnumero = $this->db->escape($itnumero);

				$citfecha  = intval(str_replace('-','',$itfecha));
				if($citfecha>$cfecha){
					$do->error_message_ar['pre_ins']='No puede pagar un efecto con una fecha anterior a la emision del pago como el caso de '.$ittipo.$itnumero;
					return false;
				}

				$rrow=$this->datasis->damerow("SELECT impuesto,monto,montasa,monredu,monadic,tasa,reducida,sobretasa,exento,noabonable,reteiva,reten,monto-abonos AS saldo FROM sprm WHERE cod_prv=${dbcod_prv} AND tipo_doc=${dbittipo} AND numero=${dbitnumero}");
				if(empty($rrow)){
					$do->error_message_ar['pre_ins']='Efecto inexistente '.$ittipo.$itnumero;
					return false;
				}
				$itimpuesto = floatval($rrow['impuesto']);
				$itmonto    = floatval($rrow['monto']);
				$itnoabonale= floatval($rrow['noabonable']);
				$itsaldo    = floatval($rrow['saldo']);
				$itreteiva  = floatval($rrow['reteiva']);
				$itreten    = floatval($rrow['reten']);
				$arr_itimpuestos[$i]=round($itabono*$itimpuesto/$itmonto,2);

				if($itabono+$itpppago > $itsaldo){
					$do->error_message_ar['pre_ins']='No se puede abonar un monto mayor al saldo para el efecto '.$ittipo.$itnumero;
					return false;
				}

				if($tipo_doc=='AB' && $itnoabonale>0){
					$yaabonado=$this->datasis->dameval("SELECT SUM(abono) AS val FROM itppro WHERE tipoppro='AB' AND tipo_doc=${dbittipo} AND numero=${dbitnumero} AND cod_prv=${dbcod_prv}");
					$yaabonado=floatval($yaabonado);

					$ddif=($yaabonado+$itabono+$itpppago)-($itmonto-$itnoabonale-$itreteiva-$itreten);
					if($ddif > $itmonto*0.001){
						$do->error_message_ar['pre_ins']='El efecto '.$ittipo.$itnumero.' tiene un saldo bloqueado de '.nformat($itnoabonale).' que solo puede ser pagado con una NC';
						return false;
					}
				}

				if($tipo_doc=='NC'){

					$ivadata['montasa'  ] += floatval($rrow['montasa'  ])*$itabono/$itmonto;
					$ivadata['monredu'  ] += floatval($rrow['monredu'  ])*$itabono/$itmonto;
					$ivadata['monadic'  ] += floatval($rrow['monadic'  ])*$itabono/$itmonto;
					$ivadata['tasa'     ] += floatval($rrow['tasa'     ])*$itabono/$itmonto;
					$ivadata['reducida' ] += floatval($rrow['reducida' ])*$itabono/$itmonto;
					$ivadata['sobretasa'] += floatval($rrow['sobretasa'])*$itabono/$itmonto;
					$ivadata['exento'   ] += floatval($rrow['exento'   ])*$itabono/$itmonto;
				}

				if(empty($itpppago)){
					$do->set_rel($rel,'ppago',0,$i);
					$itpppago=0;
				}else{
					$ppago     += $do->get_rel($rel, 'ppago', $i);
					$ppimpuesto+= round($itpppago*$itimpuesto/$itmonto,2);

					$this->ppagodata['montasa'  ]= floatval($rrow['montasa'  ])*$itpppago/$itmonto;
					$this->ppagodata['monredu'  ]= floatval($rrow['monredu'  ])*$itpppago/$itmonto;
					$this->ppagodata['monadic'  ]= floatval($rrow['monadic'  ])*$itpppago/$itmonto;
					$this->ppagodata['tasa'     ]= floatval($rrow['tasa'     ])*$itpppago/$itmonto;
					$this->ppagodata['reducida' ]= floatval($rrow['reducida' ])*$itpppago/$itmonto;
					$this->ppagodata['sobretasa']= floatval($rrow['sobretasa'])*$itpppago/$itmonto;
					$this->ppagodata['exento'   ]= floatval($rrow['exento'   ])*$itpppago/$itmonto;
				}

				$impuesto  += round(($itabono-$itpppago)*$itimpuesto/$itmonto,2);
			}

			$do->rel_rm_field($rel,'riva',$i);
		}
		$totalab=round($totalab,2);
		$this->ppimpuesto=$ppimpuesto;

		if($tipo_doc=='NC'){
			$montasa   = floatval($do->get('montasa'  ));
			$monredu   = floatval($do->get('monredu'  ));
			$monadic   = floatval($do->get('monadic'  ));
			$tasa      = floatval($do->get('tasa'     ));
			$reducida  = floatval($do->get('reducida' ));
			$sobretasa = floatval($do->get('sobretasa'));
			$exento    = floatval($do->get('exento'   ));

			//Limpia la forma de pago ya que no se necesita para una NC
			$do->set('banco'  ,'');
			$do->set('tipo_op','');
			$do->set('numche' ,'');
			$do->set('benefi' ,'');
			$do->set('posdata','');

			$iivast = $montasa+$monredu+$monadic+$tasa+$reducida+$sobretasa+$exento-$rebamonto;

			if(abs($iivast-$totalab)>0.2){
				$do->error_message_ar['pre_ins']="El monto detallado de los impuestos no coincide con el monto total (${iivast} - ${totalab}).";
				return false;
			}

			if($montasa>0 && $ivadata['montasa']<=0){
				$do->error_message_ar['pre_ins']='No puede realizar una NC con impuesto general si los documentos afectados no tienen este impuesto.';
				// Arregla por si viene de datasis
				$mSQL = 'UPDATE sprm a JOIN scst b ON a.transac=b.transac AND a.numero=b.numero  AND a.tipo_doc = b.tipo_doc
						SET a.nfiscal = b.nfiscal, a.montasa = b.cgenera, a.monredu = b.creduci,
						a.monadic = b.cadicio, a.tasa = b.civagen,
						a.reducida = b.civared, a.sobretasa = b.civaadi, a.exento    = b.cexento
						WHERE a.nfiscal IS NULL';
				$this->db->simple_query($mSQL);

				return false;
			}

			if($monredu>0 && $ivadata['monredu']<=0){
				$do->error_message_ar['pre_ins']='No puede realizar una NC con impuesto reducido si los documentos afectados no tienen este impuesto.';
				return false;
			}

			if($sobretasa>0 && $ivadata['sobretasa']<=0){
				$do->error_message_ar['pre_ins']='No puede realizar una NC con impuesto adicional si los documentos afectados no tienen este impuesto.';
				return false;
			}

			//if($exento>0 && $ivadata['exento']<=0){
			//	$do->error_message_ar['pre_ins']='No puede realizar una NC con monto exento si los documentos afectados no tienen este monto.';
			//	return false;
			//}

			$impuesto=$sobretasa+$reducida+$tasa;
		}else{
			$reteiva=0;
		}

		//Inicio Validaciones
		if($tipo_doc=='NC' && $ppago>0){
			$do->error_message_ar['pre_ins']='No puede tener una nota de credito con pronto pago.';
			return false;
		}
		if($tipo_doc=='NC' || $tipo_doc=='AB'){
			//Debe borrar los detalles del pago
			if($totalab==0){
				$do->error_message_ar['pre_ins']='Debe relacionar el pago con algun movimiento';
				return false;
			}
		}elseif($tipo_doc=='AN'){
			$do->truncate_rel('itppro');
			if($totalab!=0){
				$do->error_message_ar['pre_ins']='Un anticipo no puede estar relacionado con algun efecto, en tal caso seria un abono';
				return false;
			}
			$totalab= floatval($do->get('monto'));
			if($totalab<=0){
				$do->error_message_ar['pre_ins']='Debe colocar el monto del anticipo.';
				return false;
			}
			$ppago  = 0;
		}
		//Fin de las validaciones

		$tbanco   = '';
		$transac  = $this->datasis->prox_sql('ntransa',$this->datasis->long);
		$mcontrol = $this->datasis->prox_sql('nsprm'  ,$this->datasis->long);
		if($tipo_doc!='NC'){
			$mnroegre  = $this->datasis->prox_sql('negreso',$this->datasis->long);
			$bdata     = Common::_traebandata($banco);
			$tbanco    = $bdata['tbanco'];
			$mndebito  = ($tipo_op == 'ND' && $tbanco != 'CAJ')? $this->datasis->prox_sql('ndebito',$this->datasis->long) : '';
			$mncausado = '';
		}else{
			$mnroegre  = '';
			$mndebito  = '';
			$mncausado = $this->datasis->prox_sql('ncausado',$this->datasis->long);
		}

		if($tipo_doc == 'AB'){
			$xnumero = $this->datasis->prox_sql('num_ab',8); //$this->datasis->long);
		}elseif($tipo_doc == 'AN'){
			$xnumero = $this->datasis->prox_sql('num_an',8); //$this->datasis->long);
		}else{
			$xnumero = substr($do->get('serie'),-8);
		}
		$do->set('numero',$xnumero);

		$row=$this->datasis->damerow("SELECT nombre FROM sprv WHERE proveed=".$this->db->escape($cod_prv));
		if(!empty($row)){
			$do->set('nombre' ,$row['nombre']);
		}

		$rel='itppro';
		$sumcambio=0;
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){

			$itcambio = floatval($do->get_rel($rel, 'cambio', $i));
			$sumcambio=$sumcambio+$itcambio;
			$itabono  = floatval($do->get_rel($rel, 'abono', $i));
			if(empty($itabono) || $itabono==0){
				$do->rel_rm($rel,$i);
			}else{
				$ittipo    = $do->get_rel($rel, 'tipo_doc', $i);
				$itnumero  = $do->get_rel($rel, 'numero'  , $i);
				$itimpuesto= $arr_itimpuestos[$i];
				if(!empty($impuesto)){
					$rriva = $reteiva*$itimpuesto/$impuesto;
				}else{
					$rriva = 0;
				}
				
				$do->set_rel($rel, 'tipoppro', $tipo_doc, $i);
				$do->set_rel($rel, 'cod_prv' , $cod_prv , $i);
				$do->set_rel($rel, 'estampa' , $estampa , $i);
				$do->set_rel($rel, 'hora'    , $hora    , $i);
				$do->set_rel($rel, 'usuario' , $usuario , $i);
				$do->set_rel($rel, 'transac' , $transac , $i);
				$do->set_rel($rel, 'mora'    , 0        , $i);
				$do->set_rel($rel, 'reteiva' , $rriva   , $i);
				$do->set_rel($rel, 'reten'   , 0, $i);
				$do->set_rel($rel, 'cambio'  , $itcambio, $i);
				//$do->set_rel($rel, 'reteiva' , 0, $i);
			}

			if($itcambio>0){
	
				$this->it_cambio[]=[
					'tipo'     => $ittipo,
					'numero'   => $itnumero,
					'monto'    => $itcambio,
					'fecha'    => $do->get_rel($rel, 'fecha', $i),
				];
			}
			
		if($itcambio<0){
				$this->it_cambio[]=[
					'tipo'     => $ittipo,
					'numero'   => $itnumero,
					'monto'    => $itcambio,
					'fecha'    => $do->get_rel($rel, 'fecha', $i),
				];
			}
		
		}

		$observa=$do->get('observa1');
		if(strlen($observa)>50){
			$do->set('observa1',substr($observa,0 ,50));
			$obs2 =  substr($observa,50,50);
			if($obs2!==false){
				$do->set('observa2',$obs2);
			}
		}

		$do->set('vence'   , $fecha);
		$do->set('causado' , $mncausado);
		$do->set('negreso' , $mnroegre);
		$do->set('ndebito' , $mndebito);
		$do->set('monto'   , $totalab-$ppago+$sumcambio);
		$do->set('impuesto', $impuesto);
		$do->set('reten'   , 0);
		$do->set('ppago'   , $ppago);
		$do->set('control' , $mcontrol);
		$do->set('cambio'  , $sumcambio);
		if($tipo_doc=='NC'){
			$serie = $do->get('serie');
		}else{
			$do->set('nfiscal' , '');
		}
		$do->set('mora'    , 0 );
		$do->set('comprob' , '');
		if($tipo_doc=='AB' || $tipo_doc=='NC'){
			$do->set('abonos'  , $totalab-$ppago);
			if($tipo_doc=='NC'){
				$do->set('fecdoc',$itfecha);
			}else{
				$do->set('fecdoc',$fecha);
			}
		}else{
			$do->set('abonos'  , 0);
		}
		if($tipo_doc=='AB')
			$do->set('fecapl',$fecha);

		$do->set('transac', $transac);
		if($tipo_doc!='NC'){
			if($tbanco=='CAJ'){
				//$do->set('numche' , str_pad($this->datasis->banprox($banco), 12,'0', STR_PAD_LEFT));
				$p = str_pad($this->datasis->banprox($banco), 12,'0', STR_PAD_LEFT);
				$do->set('numche' , str_pad($do->get('numche'), 12,'0', STR_PAD_LEFT));
				$do->set('tipo_op','ND' );
			}else{
				$do->set('numche' , str_pad($do->get('numche'), 12,'0', STR_PAD_LEFT));
			}
		}
		if(!empty($codigo)){
			$dbcodigo = $this->db->escape($codigo);
			$do->set('descrip' ,$this->datasis->dameval("SELECT TRIM(nombre) AS val FROM botr WHERE codigo=${dbcodigo}"));
		}
		return true;
	}  


	function _pre_pprv_update($do){
		return false;
	}

	function _pre_pprv_delete($do){
		return false;
	}

	//******************************************************************
	// 
	function _post_pprv_insert($do){
		//Campos de forma de pago
		$transac = $do->get('transac');
		$totalab = $do->get('monto');
		$fecha 	 = $do->get('fecha');
		$nombre  = $do->get('nombre');
		$cod_prv = $do->get('cod_prv');
		$tipo_doc= $do->get('tipo_doc');

		$igtfp      = 0;
		$sumigtf    = 0;
		$montoprv   = 0;
		$summdivisa = 0;
		$mdivisa	= 0;

		//igtfp
		if($tipo_doc!='NC'){
			$rel  = 'bmov';
			$cana = $do->count_rel($rel);
			for($i = 0;$i < $cana;$i++){
				$mdivisa = $do->get_rel($rel, 'mdivisa', $i);
				$totalab = $do->get_rel($rel, 'monto', $i);
				$banco	 = $do->get_rel($rel, 'codbanc', $i);
				$benefi	 = $do->get_rel($rel, 'benefi', $i);
				$numche	 = $do->get_rel($rel, 'numero', $i);
				$igtfp	 = floatval($do->get_rel($rel, 'igtfp', $i));
				$sumigtf = $sumigtf+$igtfp;
				$this->datasis->actusal(  $banco, $fecha, (-1)*$totalab);
				$this->datasis->cargaidb( $banco, $fecha, $totalab, $numche, $transac, $benefi);
			}
			$rowsperc = $this->datasis->damerow('SELECT moneda, percepcion igtfme FROM banc WHERE codbanc = '.$this->db->escape($banco));
			$dbmoneda = $rowsperc['moneda'];
			$dbigtfme = $rowsperc['igtfme'];
			if($sumigtf>0){
				$this->genera_igtfp($tipo_doc,$sumigtf,$banco,$cod_prv,$fecha,$transac,$nombre);
				//Ajusta AB
				$this->db->query("UPDATE sprm SET monto=monto-${sumigtf}, abonos=abonos-${sumigtf} WHERE transac='${transac}' AND tipo_doc='AB'");
			}
		}

		$this->_post_pprv_insert2($do);
		$tasadia = $this->datasis->tasadolar();
		$cdolar  = $this->input->post('tasaaplica');    //aqui nueva
		if(empty($cdolar)) 
			$cdolar = $this->datasis->tasafecha(human_to_dbdate($fecha));
		
		$mSQL = '
			UPDATE sprm 
			SET abonosd   = round(abonos/?,2), 
				impuestod = round(impuesto/?,2),
				montod    = round(monto/?,2), 
				tasadolar = ? 
			WHERE transac=?';
		$this->db->query($mSQL,[$cdolar,$cdolar,$cdolar,$cdolar,$transac]);
		$mSQL = '
			UPDATE itppro 
			SET montod    = (abono+cambio)/?,
				abonod    = abono/?,
				cambiod   = cambio/? 
			WHERE transac = ?';
		$this->db->query($mSQL,[$cdolar,$cdolar,$cdolar,$transac]);
		$this->db->query('UPDATE gser SET cdolar=? WHERE transac=?',[$cdolar,$transac]);
	}

	//******************************************************************
	// Agrega el IGTF
	function genera_igtfp($tipo_doc,$igtfp,$banco,$cod_prv,$fecha,$transac,$nombre){
		if($tipo_doc != 'NC'){
			$contribuyente = $this->datasis->dameval('SELECT fiscal FROM sprv WHERE proveed = '.$this->db->escape($cod_prv));
			$rowsperc= $this->datasis->damerow('SELECT moneda, percepcion igtfme FROM banc WHERE codbanc = '.$this->db->escape($banco));
			$dbmoneda= $rowsperc['moneda'];
			$dbigtfme= $rowsperc['igtfme'];

			//Numeradores
			$numrecibo = '!'.$this->datasis->fprox_numero('num_nd',7);
			$ndnumero  = '!'.$this->datasis->fprox_numero('ndpigtf',-1);
			$ncausado  = $this->datasis->fprox_numero('ncausado');
			$numabono  = $this->datasis->dameval('SELECT numero FROM sprm WHERE transac='.$transac.' AND tipo_doc="AB"');
			
			//Graba en gser
			$data=array();
			$data['fecha']      = $fecha;
			$data['numero']     = $ndnumero;
			$data['proveed']    = $cod_prv;
			$data['nombre']     = $nombre;
			$data['vence']      = $fecha;
			$data['totpre']     = $igtfp;
			$data['totiva']     = 0;
			$data['totbruto']   = $igtfp;
			$data['reten']      = 0;
			$data['totneto']    = $igtfp;
			$data['codb1']      = '';
			$data['tipo1']      = '';
			$data['cheque1']    = '';
			$data['credito']    = $igtfp;
			$data['tipo_doc']   = 'RE';
			$data['orden']      = '';
			$data['anticipo']   = 0;
			$data['benefi']     = 'IGTFP';
			$data['mdolar']     = 0;
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['transac']    = $transac;
			$data['preten']     = '';
			$data['creten']     = '';
			$data['breten']     = '';
			$data['huerfano']   = '';
			$data['reteiva']    = 0;
			$data['nfiscal']    = $igtfp;
			$data['afecta']     = '';
			$data['fafecta']    = '';
			$data['ffactura']   = $fecha;
			$data['cajachi']    = 'N';
			$data['montasa']    = 0;
			$data['monredu']    = 0;
			$data['monadic']    = 0;
			$data['tasa']       = 0;
			$data['reducida']   = 0;
			$data['sobretasa']  = 0;
			$data['exento']     = $igtfp;
			$data['compra']     = '';
			$data['serie']      = $numrecibo;
			$data['reteica']    = 0;
			$data['retesimple'] = 0;
			$data['negreso']    = 0;
			$data['ncausado']   = $ncausado;
			$data['tipo_or']    = '';
			$data['cargaidb']   = 'N';
			
			$this->db->insert('gser', $data);
			
			//Graba en gitser
			$data=array();
			$data['fecha']      = $fecha;
			$data['numero']     = $ndnumero;
			$data['proveed']    = $cod_prv;
			$data['codigo']     = $this->datasis->dameval('SELECT gastoidb FROM banc WHERE codbanc = '.$this->db->escape($banco));
			$data['descrip']    = 'IGTF EN PAGO A PROVEEDOR';
			$data['precio']     = $igtfp;
			$data['iva']        = 0;
			$data['importe']    = $igtfp;
			$data['unidades']   = '';
			$data['fraccion']   = '';
			$data['almacen']    = '';
			$data['sucursal']   = '00';
			$data['departa']    = '97';
			$data['transac']    = $transac;
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['huerfano']   = '';
			$data['rif']        = '';
			$data['proveedor']  = '';
			$data['numfac']     = '';
			$data['fechafac']   = $fecha;
			$data['nfiscal']    = '';
			$data['feprox']     = '';
			$data['dacum']      = '';
			$data['residual']   = '';
			$data['vidau']      = '';
			$data['montasa']    = '';
			$data['monredu']    = '';
			$data['monadic']    = '';
			$data['tasa']       = '';
			$data['reducida']   = '';
			$data['sobretasa']  = '';
			$data['exento']     = $igtfp;
			$data['reteica']    = 0;
			
			$this->db->insert('gitser', $data);
			
			//Graba en sprm y itppro
			if($tipo_doc == 'AB'){
				$data=array();
				$data['tipo_doc'] = 'ND';
				$data['numero']   = $ndnumero;
				$data['cod_prv']  = $cod_prv;
				$data['nombre']   = $nombre;
				$data['fecha']    = $fecha;
				$data['monto']    = $igtfp;
				$data['impuesto'] = 0;
				$data['vence']    = date('Y-m-d');
				$data['observa1'] = 'PIGTF';
				$data['tipo_op']  = '';
				$data['reten']    = 0 ;
				$data['ppago']    = 0 ;
				$data['control']  = '';
				$data['cambio']   = 0 ;
				$data['mora']     = 0 ;
				$data['abonos']   = $igtfp;
				$data['transac']  = $transac;
				$data['usuario']  = $this->session->userdata('usuario');
				$data['estampa']  = date('Y-m-d');
				$data['hora']     = date('H:i:s'); 
			
				$this->db->insert('sprm', $data);
				
				$mSQL = "UPDATE sprm SET igtf = $igtfp WHERE transac = '$transac' AND tipo_doc = 'AB'";
				$this->db->query($mSQL);
				
				
				$numabono  = $this->datasis->dameval('SELECT numero FROM sprm WHERE transac='.$transac.' AND tipo_doc="AB"');
				$data=array();
				$data['numppro']	= $numabono;
				$data['tipoppro']	= 'AB';
				$data['cod_prv']	= $cod_prv;
				$data['tipo_doc']	= 'ND';
				$data['numero']		= $ndnumero;
				$data['fecha']		= $fecha;
				$data['monto'] 		= $igtfp;
				$data['abono'] 		= $igtfp;
				$data['ppago']		= 0;
				$data['reten']		= 0;
				$data['cambio']		= 0;
				$data['mora']		= 0;
				$data['transac']    = $transac;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['preten']		= 0;
				$data['creten']		= 0;
				$data['breten']		= 0;
				$data['reteiva']	= 0;
				
				$this->db->insert('itppro', $data);
				
				$mSQL = "SELECT SUM(abono) FROM itppro WHERE tipoppro='AB' and transac =".$this->db->escape($transac);
				$suma = $this->datasis->dameval($mSQL);
				$mSQL = "UPDATE sprm SET monto = $suma, abonos = $suma WHERE transac = '$transac' AND tipo_doc = 'AB'";
				$this->db->query($mSQL);
			
			}
			
			if($tipo_doc == 'AN'){
				$mSQL = "UPDATE sprm SET igtf = $igtfp WHERE transac = '$transac'";
				$this->db->query($mSQL);
				$mSQL = "UPDATE bmov SET monto = monto+$igtfp WHERE transac = '$transac'";
				$this->db->query($mSQL);
			}
		}
	}
	
	//******************************************************************
	// Post inser despues del post insert
	function _post_pprv_insert2($do){
		$cod_prv  = $do->get('cod_prv');
		$numero   = $do->get('numero');
		$tipo_doc = $do->get('tipo_doc');
		$ppago    = $do->get('ppago');
		$fecha    = $do->get('fecha');
		$mnumero  = $do->get('numero');
		$nombre   = $do->get('nombre');
		$estampa  = $do->get('estampa');
		$usuario  = $do->get('usuario');
		$hora     = $do->get('hora');
		$transac  = $do->get('transac');
		$tipo_op  = $do->get('tipo_op');
		$banco    = $do->get('banco');
		$benefi   = $do->get('benefi');
		$totalab  = $do->get('monto');
		$impuesto = $do->get('impuesto');
		$numche   = $do->get('numche');
		$observa1 = $do->get('observa1');
		$observa2 = $do->get('observa2');
		$mnroegre = $do->get('negreso');
		$mndebito = $do->get('ndebito');
		$posdata  = $do->get('posdata');
		$reteiva  = $do->get('reteiva');
		$nfiscal  = $do->get('nfiscal');
		$afecta   = $do->get('afecta');
		$fecapl   = $do->get('fecapl');
		$reduiva  = $do->get('reduiva');
		$mdivisa  = $do->get('mdivisa');
		$cdolar   = $do->get('tasaaplica');
		$cambio   = floatval($do->get('cambio'));
		$tasadia  = $this->datasis->tasadolar();

		//Llena campos faltantes en bmov
		$mSQL  = 'SELECT codbanc FROM bmov WHERE transac='.$this->db->escape($transac);
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$dbcodbanc	= $row->codbanc;
			$bdata 		= $this->datasis->damerow("SELECT numcuent, banco FROM banc WHERE codbanc='${dbcodbanc}'");
			$numcuenta	= $bdata['numcuent'];
			$nombrebanc	= $bdata['banco'];
			
			$mSQL = "
				UPDATE bmov 
				SET numcuent='$numcuenta', banco='$nombrebanc' 
				WHERE transac='$transac' AND codbanc='$dbcodbanc'";
			
			$this->db->query($mSQL);
		}
		
		$dbcod_prv = $this->db->escape($cod_prv);
		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$reduiva  = floatval($do->get('reduiva'));
			$rebamonto= floatval($do->get('rebamonto'));
		}else{
			$reduiva = $rebamonto = 0;
		}

		$do->set('vence',$fecha);

		//Aplica el abono
		$ppobserva = array();
		$rel       = 'itppro';
		$cana      = $do->count_rel($rel);
		$decimales = $this->datasis->decimalesdolar(); //adele
		//$tasadia   = ROUND($this->datasis->tasadolar(),$decimales); //adele
		//hasta aqui 
		
		for($i = 0;$i < $cana;$i++){
			$itabono  = floatval($do->get_rel($rel, 'abono'   , $i));
			$ittipo   = $do->get_rel($rel, 'tipo_doc', $i);
			$itnumero = $do->get_rel($rel, 'numero'  , $i);
			$itfecha  = $do->get_rel($rel, 'fecha'   , $i);
			$itpppago = $do->get_rel($rel, 'ppago'   , $i);
			if($itpppago>0){
				$ppobserva[] = $ittipo.$itnumero;
			}
			$dbittipo   = $this->db->escape($ittipo  );
			$dbitnumero = $this->db->escape($itnumero);
			$dbitfecha  = $this->db->escape($itfecha );

			//El monto noabonable es la cantidad que solo se puede reducir mediante
			//NC para evitar pagar de mas a los proveedores en el caso de mercancia
			//devuelta
			if($ittipo=='FC' && $tipo_doc=='NC'){
				$noabo=", noabonable = IF(${itabono} > noabonable,0,noabonable-${itabono})";
			}else{
				$noabo='';
			}
			//adele
			$mSQL = "
				UPDATE sprm 
				SET abonos   = abonos+${itabono},
					preabono = 0, 
					preppago = 0 ${noabo}, 
					abonosd  = ROUND(abonos/round(monto/montod,2),2)
			WHERE tipo_doc   = ${dbittipo} AND 
				  numero     = ${dbitnumero} AND 
				  cod_prv    = ${dbcod_prv}";
			$this->db->query($mSQL);
			//hasta aqui
		}

		// Si tiene pronto pago genera la NC
		if($ppago > 0){
			$mnumero   = $this->datasis->prox_sql('num_nc',$this->datasis->long);
			$mcontrol  = $this->datasis->prox_sql('nsprm' ,$this->datasis->long);

			$data = array();
			$data['tipo_doc'] = 'NC';
			$data['numero']   = $mnumero;
			$data['cod_prv']  = $cod_prv;
			$data['nombre']   = $nombre;
			$data['fecha']    = $fecha;
			$data['monto']    = $ppago;
			$data['impuesto'] = round($this->ppimpuesto,2) ;
			$data['vence']    = $fecha;
			$data['observa1'] = 'DESC. P.PAGO A '.$tipo_doc.$numero; //implode(',',$ppobserva);
			$data['codigo']   = 'DESPP';
			$data['descrip']  = 'DESCUENTO PRONTO PAGO';
			$data['abonos']   = $ppago;
			$data['control']  = $mcontrol;
			$data['usuario']  = $usuario;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$data['transac']  = $transac;
			$data['reduiva']  = $reduiva;

			$this->db->insert('sprm',$data);
		}

		if($tipo_doc=='NC' && $reteiva>0){
			$montasa   = $do->get('montasa'  );
			$monredu   = $do->get('monredu'  );
			$monadic   = $do->get('monadic'  );
			$tasa      = $do->get('tasa'     );
			$reducida  = $do->get('reducida' );
			$sobretasa = $do->get('sobretasa');
			$exento    = $do->get('exento'   );
			$mcontrol  = $this->datasis->prox_sql('nsprm' ,$this->datasis->long);

			//Crea la nota de debito
			$mnumnd = $this->datasis->fprox_numero('num_nd');
			$sprm=array();
			$sprm['cod_prv']    = $cod_prv;
			$sprm['nombre']     = $nombre;
			$sprm['tipo_doc']   = 'ND';
			$sprm['numero']     = $mnumnd;
			$sprm['fecha']      = $fecha;
			$sprm['monto']      = $reteiva;
			$sprm['impuesto']   = 0;
			$sprm['abonos']     = 0;
			//$sprm['abonos']     = $reteiva; //Ver nota de abajo
			$sprm['vence']      = $fecha;
			$sprm['tipo_ref']   = $tipo_doc;
			$sprm['num_ref']    = $mnumero;
			$sprm['observa1']   = 'RET/IVA A '.$tipo_doc.$mnumero;
			$sprm['estampa']    = $estampa;
			$sprm['hora']       = $hora;
			$sprm['transac']    = $transac;
			$sprm['usuario']    = $usuario;
			$sprm['control']    = $mcontrol;
			$sprm['codigo']     = '';
			$sprm['descrip']    = '';
			$mSQL = $this->db->insert_string('sprm', $sprm);
			$ban=$this->db->simple_query($mSQL);
			if(!$ban){ memowrite($mSQL,'sprm'); $error++; }

			//Fin de aplicar la NC a la ND de REIVA

			//Crea la nota de credito
			$mnumnc   = $this->datasis->fprox_numero('num_nc');
			$mcontrol = $this->datasis->prox_sql('nsprm' ,$this->datasis->long);
			$sprm     = array();
			$sprm['cod_prv']   = 'REIVA';
			$sprm['nombre']    = 'RETENCION DE I.V.A. POR COMPENSAR';
			$sprm['tipo_doc']  = 'NC';
			$sprm['numero']    = $mnumnc;
			$sprm['fecha']     = $fecha;
			$sprm['monto']     = $reteiva;
			$sprm['impuesto']  = 0;
			$sprm['abonos']    = 0;
			$sprm['vence']     = $fecha;
			$sprm['tipo_ref']  = '';
			$sprm['num_ref']   = '';
			$sprm['observa1']  = 'RET/IVA A '.$tipo_doc.$mnumero;
			$sprm['estampa']   = $estampa;
			$sprm['hora']      = $hora;
			$sprm['transac']   = $transac;
			$sprm['usuario']   = $usuario;
			$sprm['control']   = $mcontrol;
			$sprm['codigo']    = 'NOCON';
			$sprm['descrip']   = 'NOTA DE CONTABILIDAD';
				
			$mSQL = $this->db->insert_string('sprm', $sprm);
			$ban=$this->db->simple_query($mSQL);
			if(!$ban){ memowrite($mSQL,'scst'); $error++;}

			//Crea la retencion
			$niva    = $this->datasis->fprox_numero('niva');

			$riva = array();
			$riva['nrocomp']    = $niva;
			$riva['emision']    = $fecha;
			$riva['periodo']    = substr($fecha,0,6) ;
			$riva['tipo_doc']   = $tipo_doc;
			$riva['fecha']      = $fecapl;
			$riva['numero']     = $numero;
			$riva['nfiscal']    = $nfiscal;
			if(empty($afecta)){
				if(isset($itnumero)){
					$riva['afecta'] = $itnumero;
				}
			}else{
				$riva['afecta'] = $afecta;
			}
			$riva['clipro']     = $cod_prv;
			$riva['nombre']     = $nombre;
			$riva['rif']        = $this->datasis->dameval('SELECT rif FROM sprv WHERE proveed='.$this->db->escape($cod_prv));
			$riva['exento']     = $exento;
			$riva['tasa']       = $this->input->post('ptasa');
			$riva['tasaadic']   = $this->input->post('padicional');
			$riva['tasaredu']   = $this->input->post('preducida');
			$riva['general']    = $montasa;
			$riva['geneimpu']   = $tasa ;
			$riva['adicional']  = $monadic;
			$riva['adicimpu']   = $sobretasa;
			$riva['reducida']   = $monredu;
			$riva['reduimpu']   = $reducida;
			$riva['stotal']     = $montasa+$monadic+$monredu+$exento;
			$riva['impuesto']   = $impuesto;
			$riva['gtotal']     = $totalab+$rebamonto;
			$riva['reiva']      = $reteiva;
			$riva['transac']    = $transac;
			$riva['estampa']    = $estampa;
			$riva['hora']       = $hora;
			$riva['usuario']    = $usuario;
			$riva['reduiva']    = $reduiva;
			$riva['rebamonto']  = $rebamonto;

			$mSQL=$this->db->insert_string('riva', $riva);
			$ban =$this->db->simple_query($mSQL);
			if(!$ban){ memowrite($mSQL,'scst'); $error++; }

		}//Fin de la retencion

		$tipodesc='';
		if($tipo_doc=='NC'){
			$tipodesc='Nota de credito';
		}elseif($tipo_doc=='AB'){
			$tipodesc='Abono';
		}elseif($tipo_doc=='AN'){
			$tipodesc='Anticipo';
		}else{
			$tipodesc='Pago';
		}
		logusu('sprm',"${tipodesc} ${tipo_doc}${numero} CREADO, Prov: ${cod_prv}, Monto: ${totalab}, Transac: ${transac}, Aplicaciones: ${cana}");
		
	
		//Graba moneda en sprm
		$moneda = $this->datasis->dameval("SELECT moneda FROM banc WHERE codbanc='${banco}'");
		$this->db->query("UPDATE sprm SET moneda='${moneda}' WHERE numero='${numero}'");

		//Graba tasa segun pago al prov aqui 
		$tasadia = $this->datasis->tasadolar();
		if($moneda=='USD'){
			$tasadia = $this->datasis->tasadolar();
		}else{
			$tasadia = $this->datasis->tasadolar();
			$mSQL = "
				UPDATE sprm 
				SET abonosd   = round(abonos/${tasadia},2), 
					impuestod = round(impuesto/${tasadia},2),
					montod    = round(monto/${tasadia},2) 
				WHERE tipo_doc='${tipo_doc}' AND numero  = '${numero}'";
			$this->db->query($mSQL);
			
			$mSQL = "
				UPDATE itppro 
				SET montod  = round(monto/${tasadia},2), 
					abonod  = round(abono/${tasadia},2),
					cambiod = round(cambio/${tasadia},2) 
				WHERE tipo_doc='${tipo_doc}' AND numppro='${numero}'";
			$this->db->query($mSQL);
		}
	
		//Cambia conceptos en observacion
		if(empty($observa1)){
			if($tipo_doc=='AN'){
				$this->db->simple_query("UPDATE sprm SET observa1='ANTICIPO A $nombre POR EL BANCO $banco' WHERE transac=$transac");
				$this->db->simple_query("UPDATE bmov SET concepto='ANTICIPO A $nombre POR EL BANCO $banco' WHERE transac=$transac");
			}
		}

		//Crea recibo por diferencia en cambio 
		if($cambio>0){
			$ndagrupada = $this->datasis->dameval('SELECT ndagrupa FROM sprv WHERE proveed="'.$cod_prv.'"');
			if ($ndagrupada != 'N') $ndagrupada = 'S';
			$ncausado  = $this->datasis->fprox_numero('ncausado');
			$numabono  = $this->datasis->dameval('SELECT numero FROM sprm WHERE transac='.$transac.' AND tipo_doc="AB"');
			
			if($ndagrupada == 'S'){   //ND agrupadas en una sola
				//Numeradores
				$numrecibo = '!'.$this->datasis->fprox_numero('num_nd',7);

				// Guarda en gser
				$this->agregagser($fecha,$numrecibo,$cod_prv,$cambio,$transac,$ncausado,'GFDICA');

				//Guarda en itppro
				foreach($this->it_cambio as $ind=>$itdata){
					$dbmonto	 = $itdata['monto'];
					//Graba en itppro
					$data=array();
					$data['numppro']	= $numabono;
					$data['tipoppro']	= 'AB';
					$data['cod_prv']	= $cod_prv;
					$data['tipo_doc']	= 'ND';
					$data['numero']		= $numrecibo;
					$data['fecha']		= $fecha;
					$data['monto']		=  $dbmonto;
					$data['abono']		=  $dbmonto;
					$data['ppago']		= 0;
					$data['reten']		= 0;
					$data['cambio']		= 0;
					$data['mora']		= 0;
					$data['transac']    = $transac;
					$data['usuario']    = $this->session->userdata('usuario');
					$data['estampa']    = date('Y-m-d');
					$data['hora']       = date('H:i:s');
					$data['preten']		= 0;
					$data['creten']		= 0;
					$data['breten']		= 0;
					$data['reteiva']	= 0;

					$mSQL = $this->db->insert_string('itppro', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}
			} else {
				//Guarda en itppro
				foreach($this->it_cambio as $ind=>$itdata){
					$dbmonto	 = $itdata['monto'];
					//Numeradores
					$numrecibo = '!'.$this->datasis->fprox_numero('num_nd',7);

					// Guarda en gser
					$this->agregagser($fecha,$numrecibo,$cod_prv,$dbmonto,$transac,$ncausado,'GFDICA');
				
					//Graba en itppro
					$data=array();
					$data['numppro']	= $numabono;
					$data['tipoppro']	= 'AB';
					$data['cod_prv']	= $cod_prv;
					$data['tipo_doc']	= 'ND';
					$data['numero']		= $numrecibo;
					$data['fecha']		= $fecha;
					$data['monto']		=  $dbmonto;
					$data['abono']		=  $dbmonto;
					$data['ppago']		= 0;
					$data['reten']		= 0;
					$data['cambio']		= 0;
					$data['mora']		= 0;
					$data['transac']    = $transac;
					$data['usuario']    = $this->session->userdata('usuario');
					$data['estampa']    = date('Y-m-d');
					$data['hora']       = date('H:i:s');
					$data['preten']		= 0;
					$data['creten']		= 0;
					$data['breten']		= 0;
					$data['reteiva']	= 0;

					$mSQL = $this->db->insert_string('itppro', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}
			}
			
			//Ajusta monto de AB en sprm
			$monto = $this->datasis->dameval('SELECT SUM(abono) FROM itppro WHERE transac='.$transac);
			$this->db->query('UPDATE sprm SET monto  ='.$monto.' WHERE transac='.$transac.' AND tipo_doc="AB"');
			$this->db->query('UPDATE sprm SET abonos ='.$monto.' WHERE transac='.$transac.' AND tipo_doc="AB"');
			
			//Ajusta montod en itppro
			$tasadia = $this->datasis->tasadolar();
			$this->db->query('UPDATE itppro SET montod=(abono+cambio)/'.$tasadia.' WHERE transac='.$transac);

		}
		
		//Crea la NC en caso de ser negativa la diferencia en cambio
		
		if( $cambio < 0 ){
			$ncausado  = $this->datasis->fprox_numero('ncausado');
			$numrecibo = 'R'.$this->datasis->fprox_numero('num_nc',7);
			$numabono  = $this->datasis->dameval('SELECT numero FROM sprm WHERE transac='.$transac.' AND tipo_doc="AB"');
			foreach($this->it_cambio as $ind=>$itdata){
				//if($itdata['monto']<=0) continue;
			
				$dbanumero   = $itdata['numero'];
				$dbatipo_doc = $this->db->escape($itdata['tipo']);
				//$conteo2     = $conteo2+1;
				$fecha_doc   = $itdata['fecha'];
				$dbmonto	 = $itdata['monto'];

				//Graba en itppro
				$data=array();
				$data['numppro']	= $numabono;
				$data['tipoppro']	= 'NC';
				$data['cod_prv']	= $cod_prv;
				$data['tipo_doc']	= 'FC';
				$data['numero']		= $numrecibo;
				$data['fecha']		= $fecha;
				$data['monto']		= (-1)*$dbmonto;
				$data['abono']		= (-1)*$dbmonto;
				$data['ppago']		= 0;
				$data['reten']		= 0;
				$data['cambio']		= 0;
				$data['mora']		= 0;
				$data['transac']    = $transac;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['preten']		= 0;
				$data['creten']		= 0;
				$data['breten']		= 0;
				$data['reteiva']	= 0;

				$mSQL = $this->db->insert_string('itppro', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sprm'); }
			}

			//Graba en sprm
			$data=array();
			$data['cod_prv']	= $cod_prv;
			$data['nombre']		= $nombre;
			$data['tipo_doc']	= 'NC';
			$data['numero']		= $numrecibo;
			$data['fecha']		= $fecha;
			$data['monto']		= (-1)*$cambio;
			$data['abonos']		= (-1)*$cambio;
			$data['impuesto']	= 0;
			$data['vence']		= $fecha;
			$data['tipo_ref']   = '';
			$data['num_ref']    = '';
			$data['observa1']	= 'DIFERENCIA EN CAMBIO';
			$data['observa2']	= '';
			$data['banco']		= '';
			$data['tipo_op']	= '';
			$data['comprob']	= '';
			$data['numche']		= '';
			$data['codigo']		= 'DFCAP';
			$data['descrip']	= 'DIFERENCIA /CAMBIO PROVEEEDOR';
			$data['ppago']		= '';
			$data['nppago']		= '';
			$data['reten']		= '';
			$data['nreten']		= '';
			$data['mora']		= '';
			$data['posdata']	= $fecha;
			$data['benefi']		= '';
			$data['control']	= '';
			$data['transac']    = $transac;
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['cambio']		= 0;
			$data['pmora']		= '';
			$data['reteiva']	= 0;
			$data['nfiscal']	= '';
			$data['montasa']	= 0;
			$data['monredu']	= 0;
			$data['monadic']	= 0;
			$data['tasa']		= 0;
			$data['reducida']	= 0;
			$data['sobretasa']	= 0;
			$data['exento']		= (-1)*$cambio;
			$data['fecdoc']		= $fecha;
			$data['afecta']		= '';
			$data['fecapl']		= $fecha;
			$data['serie']		= '';
			$data['depto']		= '';
			$data['negreso']	= '';
			$data['ndebito']	= '';
			$data['causado']	= '';
			$data['preabono']	= 0;
			$data['preppago']	= 0;
			$data['noabonable']	= 0;
			$data['tbanco']		= '';
			$data['reduiva']	= 0;
			$data['rebamonto']	= 0;
			$data['moneda']		= 'VES';
			
			$this->db->insert('sprm', $data);
			//Ajusta monto de AB en sprm aqui 
			$monto = $this->datasis->dameval("SELECT SUM(abono) FROM itppro WHERE  tipoppro='AB' AND transac='$transac'");
			$this->db->query('UPDATE sprm SET abonos ='.$monto.' WHERE transac='.$transac.' AND tipo_doc="AB"');
			$this->db->query('UPDATE sprm SET monto  ='.$monto.' WHERE transac='.$transac.' AND tipo_doc="AB"');
		}

		$mSQL   = "SELECT monto FROM itppro WHERE monto<0 AND transac= '$transac'";
		$actual = $this->datasis->dameval($mSQL);
		$numrecibo = 'R'.$this->datasis->fprox_numero('num_nd',7);
		$numabono  = $this->datasis->dameval('SELECT numero FROM sprm WHERE transac='.$transac.' AND tipo_doc="AB"');
		if(!empty($actual)){

			$mSQL   = "UPDATE itppro SET monto = (-1)*monto ,abono=(-1)*abono ,numppro='$numabono', tipo_doc='FC', tipoppro='NC' WHERE transac = '$transac' and tipo_doc='ND' and monto<0";
			$this->db->query($mSQL);

			$mSQL   = "UPDATE itppro SET monto = (-1)*monto ,abono=(-1)*abono ,numppro='$numabono', tipo_doc='ND',tipoppro='AB' WHERE transac ='$transac' and tipoppro='NC' and monto<0";
			$this->db->query($mSQL);
		
		}
	
		$mSQL   = 'SELECT contribuyente FROM sprvtemp WHERE cod_prv='.$this->db->escape($cod_prv);
		$actual = $this->datasis->dameval($mSQL);
		if(!empty($actual)){
			$mSQL   = "UPDATE sprv SET fiscal = '$actual' WHERE proveed = '$cod_prv'";
			$this->db->query($mSQL);
			$mSQL   = 'DELETE FROM sprvtemp WHERE cod_prv = '.$this->db->escape($cod_prv);
			$this->db->query($mSQL);
		}
		

		//Abona otros movimientos cuando es NC
		$dbtransac 	= $this->db->escape($do->get('transac'));
		$dbcodprv	= $this->db->escape($do->get('cod_prv'));
		//Comprueba en itppro que aplica el caso
		$count = $this->datasis->dameval("SELECT COUNT(*) FROM itppro WHERE transac=${dbtransac} AND tipoppro='NC' AND tipo_doc='FC' AND reteiva>0");
		if($count>0){
			$rete = $this->datasis->dameval("SELECT SUM(reteiva) FROM itppro WHERE transac=${dbtransac} AND tipoppro='NC' AND tipo_doc='FC' AND reteiva>0");
			//Se abona el mismo
			$this->db->query("UPDATE sprm SET abonos = monto WHERE transac=${dbtransac} AND cod_prv='REIVA'");
			//Consulta y recorre itppro
			$query = $this->db->query("SELECT numero, reteiva, numppro, transac FROM itppro WHERE transac=${dbtransac} AND tipoppro='NC' AND tipo_doc='FC' AND reteiva>0");
			foreach($query->result() as $row){
				$dbnumgser 	= $this->db->escape($row->numero);
				$reteiva	= $row->reteiva;
				//Obtiene transac de gser o de scst
				$dbtrangser = $this->datasis->dameval("SELECT transac FROM gser WHERE numero=${dbnumgser} AND proveed=${dbcodprv} AND tipo_doc='FC'");
				if(empty($dbtrangser)){
					$dbtrangser = $this->datasis->dameval("SELECT transac FROM scst WHERE numero=${dbnumgser} AND proveed=${dbcodprv} AND tipo_doc='FC'");
				}
				//Abona la ND original
				$this->db->query("UPDATE sprm SET abonos = '$reteiva' WHERE transac=${dbtrangser} AND cod_prv='REIVA'");
				//Obtiene datos de la ND de cada FC
				$query2		= $this->datasis->damerow("SELECT numero, fecha, monto, abonos FROM sprm WHERE transac=${dbtrangser} AND cod_prv='REIVA'");
				$data=array();
				$data['numppro']	= $row->numppro;
				$data['tipoppro']	= 'NC';
				$data['cod_prv']	= 'REIVA';
				$data['tipo_doc']	= 'ND';
				$data['numero']		= $query2['numero'];
				$data['fecha']		= $query2['fecha'];
				$data['monto'] 		= $query2['monto'];
				$data['abono'] 		= $row->reteiva;
				$data['ppago']		= 0;
				$data['reten']		= 0;
				$data['cambio']		= 0;
				$data['mora']		= 0;
				$data['transac']    = $row->transac;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['preten']		= 0;
				$data['creten']		= 0;
				$data['breten']		= 0;
				$data['reteiva']	= 0;
				
				$this->db->insert('itppro', $data);
			}
		}
		//Fin
	
		//Graba en bmov el codigo y nombre
		$this->db->query("UPDATE sprm SET tasadolar = '$cdolar' WHERE transac = '$transac'");
		$mSQL = "SELECT * FROM bmov WHERE transac = '$transac'";
		$sql  = $this->db->query($mSQL);
		foreach($sql->result() as $row){
			$mone  = $row->moneda;
			$monto = $row->monto;
			$codba = $row->codbanc;
			$clipro= $row->clipro;
			$codcp = $row->codcp;
			$concepto= $row->concepto;
		
			//Nombre de proveed en bmov
			if($clipro==NULL){
				$cod_prv = $do->get('cod_prv');
				$nombre  = $do->get('nombre');
				$observa1= $this->datasis->dameval("SELECT observa1 FROM sprm WHERE transac = '$transac' AND tipo_doc = 'AB'");
				$this->db->query("UPDATE bmov SET clipro='P', codcp='$cod_prv', nombre='$nombre', concepto='$observa1' WHERE transac = '$transac' AND codbanc = '$codba' AND codcp IS NULL");
			}
		}
	
		$this->dolarizacion($transac);

		$this->revisa($transac);
		$this->conceptobmov($transac);
	}
	
	//******************************************************************
	// Desagrupar una ND agrupada //abonosd
	function desagrupa($id){
		$id   = intval($id);
		$sprm = $this->datasis->damereg('SELECT * FROM sprm WHERE id='.$id);
		if(empty($sprm)){ 
			echo 'No se consiguio el registro';
			return;
		}
		$transac = $sprm['transac'];
		if($sprm['tipo_doc'] <> 'ND'){ 
			echo 'El registro seleccionado no es una ND';
			return;
		}
		//Revisar si es desagrupable
		$mSQL = '
			SELECT count(*) cana
			FROM itppro a 
			WHERE a.transac="'.$transac.'" AND a.tipo_doc="ND"';
		$nd1 = $this->datasis->dameval($mSQL);
		if ( $nd1 <= 1 ){
			echo 'Este registro no necesita agrupacion';
			return;
		}
		$mSQL = '
			SELECT count(*) cana 
			FROM sprm 
			WHERE transac="'.$transac.'" AND tipo_doc="ND"';
		$nd2  = $this->datasis->dameval($mSQL);
		if ( $nd2 > 1 ){
			echo 'Este registro no esta agrupado';
			return;
		}
		// Listo con las verificaciones
		$mSQL = '
			SELECT * 
			FROM itppro a 
			WHERE a.transac="'.$transac.'" AND a.tipo_doc="ND"';
		$itppro   = $this->datasis->dameareg($mSQL);
		$fecha    = $sprm['fecha'];
		$cod_prv  = $sprm['cod_prv'];
		$ncausado = $this->datasis->dameval('SELECT ncausado FROM gser WHERE transac="'.$transac.'" AND tipo_doc="ND"');
		$cdolar   = $this->datasis->dameval('SELECT cdolar FROM gser WHERE transac="'.$transac.'" AND tipo_doc="RE"');
		$i        = 0;
		foreach ($itppro AS $ppro){
			if ($i == 0){  // Cambia el que esta
				$monto  = $ppro['abono'];
				$numero = $ppro['numero'];
				$montod = round($monto/$cdolar,2);
				// SPRM
				$mSQL = '
					UPDATE sprm 
					SET monto='.$monto.', abonos='.$monto.', exento='.$monto.' 
					WHERE tipo_doc="ND" AND numero="'.$numero.'" AND transac="'.$transac.'"	' ;
				$this->db->query($mSQL);
				// GSER
				$mSQL = '
					UPDATE gser 
					SET totpre='.$monto.', totneto='.$monto.', totbruto='.$monto.', credito='.$monto.', exento='.$monto.'
					WHERE tipo_doc="RE" AND transac="'.$transac.'"	' ;
				$this->db->query($mSQL);
				//GEITSER
				$mSQL = '
					UPDATE gitser 
					SET precio='.$monto.', importe='.$monto.', exento='.$monto.', preciod='.$montod.', imported='.$montod.' 
					WHERE proveed="'.$cod_prv.'"  AND transac="'.$transac.'"	' ;
				$this->db->query($mSQL);
				
			} else {  // Agrega los que faltan
				$numrecibo = '!'.$this->datasis->fprox_numero('num_nd',7);
				$cambio    = $ppro['abono'];
				$this->agregagser($fecha,$numrecibo,$cod_prv,$cambio,$transac,$ncausado);
				$this->db->query('UPDATE itppro SET numero="'.$numrecibo.'" WHERE id='.$ppro['id']);
			}
			$i++;
		}
		echo 'Desagrupacion culminada';
	}
	
	
	//******************************************************************
	// Agrega gser
	function agregagser($fecha,$numrecibo,$cod_prv,$cambio,$transac,$ncausado,$codigo = 'GFDICA'){
		//Guarda en gser
		$nombre = $this->datasis->dameval('SELECT nombre FROM sprv WHERE proveed="'.$cod_prv.'"');
		$data=array();
		$data['fecha']      = $fecha;
		$data['numero']     = $numrecibo;
		$data['proveed']    = $cod_prv;
		$data['nombre']     = $nombre;
		$data['vence']      = $fecha;
		$data['totpre']     = $cambio;
		$data['totiva']     = 0;
		$data['totbruto']   = $cambio;
		$data['reten']      = 0;
		$data['totneto']    = $cambio;
		$data['codb1']      = '';
		$data['tipo1']      = '';
		$data['cheque1']    = '';
		$data['credito']    = $cambio;
		$data['tipo_doc']   = 'RE';
		$data['orden']      = '';
		$data['anticipo']   = 0;
		$data['benefi']     = '';
		$data['mdolar']     = 0;
		$data['usuario']    = $this->session->userdata('usuario');
		$data['estampa']    = date('Y-m-d');
		$data['hora']       = date('H:i:s');
		$data['transac']    = $transac;
		$data['preten']     = '';
		$data['creten']     = '';
		$data['breten']     = '';
		$data['huerfano']   = '';
		$data['reteiva']    = 0;
		$data['nfiscal']    = $numrecibo;
		$data['afecta']     = '';
		$data['fafecta']    = '';
		$data['ffactura']   = $fecha;
		$data['cajachi']    = 'N';
		$data['montasa']    = 0;
		$data['monredu']    = 0;
		$data['monadic']    = 0;
		$data['tasa']       = 0;
		$data['cdolar']  	= $this->input->post('tasaaplica');
		$data['reducida']   = 0;
		$data['sobretasa']  = 0;
		$data['exento']     = $cambio;
		$data['compra']     = '';
		$data['serie']      = $numrecibo;
		$data['reteica']    = 0;
		$data['retesimple'] = 0;
		$data['negreso']    = 0;
		$data['ncausado']   = $ncausado;
		$data['tipo_or']    = '';
		$data['cargaidb']   = 'N';
		$this->db->insert('gser', $data);
		
		//Guarda en gitser
		$data = array();
		$data['fecha']      = $fecha;
		$data['numero']     = $numrecibo;
		$data['proveed']    = $cod_prv;
		$data['codigo']     = $codigo;
		$data['descrip']    = 'DIFERENCIA EN CAMBIO';
		$data['precio']     = $cambio;
		$data['iva']        = 0;
		$data['importe']    = $cambio;
		$data['unidades']   = '';
		$data['fraccion']   = '';
		$data['almacen']    = '';
		$data['sucursal']   = '00';
		$data['departa']    = '97';
		$data['transac']    = $transac;
		$data['usuario']    = $this->session->userdata('usuario');
		$data['estampa']    = date('Y-m-d');
		$data['hora']       = date('H:i:s');
		$data['huerfano']   = '';
		$data['rif']        = '';
		$data['proveedor']  = '';
		$data['numfac']     = '';
		$data['fechafac']   = $fecha;
		$data['nfiscal']    = '';
		$data['feprox']     = '';
		$data['dacum']      = '';
		$data['residual']   = '';
		$data['vidau']      = '';
		$data['montasa']    = '';
		$data['monredu']    = '';
		$data['monadic']    = '';
		$data['tasa']       = '';
		$data['reducida']   = '';
		$data['sobretasa']  = '';
		$data['exento']     = $cambio;
		$data['reteica']    = 0;
		$this->db->insert('gitser', $data);
		
		//Guarda en sprm
		$data=array();
		$data['cod_prv']	= $cod_prv;
		$data['nombre']		= $nombre;
		$data['tipo_doc']	= 'ND';
		$data['numero']		= $numrecibo;
		$data['fecha']		= $fecha;
		$data['monto']		= $cambio;
		$data['abonos']		= $cambio;
		$data['impuesto']	= 0;
		$data['vence']		= $fecha;
		$data['tipo_ref']   = '';
		$data['num_ref']    = '';
		$data['observa1']	= 'DIFERENCIA EN CAMBIO';
		$data['observa2']	= '';
		$data['banco']		= '';
		$data['tipo_op']	= '';
		$data['comprob']	= '';
		$data['numche']		= '';
		$data['codigo']		= '';
		$data['descrip']	= '';
		$data['ppago']		= '';
		$data['nppago']		= '';
		$data['reten']		= '';
		$data['nreten']		= '';
		$data['mora']		= '';
		$data['posdata']	= $fecha;
		$data['benefi']		= '';
		$data['control']	= '';
		$data['transac']    = $transac;
		$data['usuario']    = $this->session->userdata('usuario');
		$data['estampa']    = date('Y-m-d');
		$data['hora']       = date('H:i:s');
		$data['cambio']		= 0;
		$data['pmora']		= '';
		$data['reteiva']	= 0;
		$data['nfiscal']	= '';
		$data['montasa']	= 0;
		$data['monredu']	= 0;
		$data['monadic']	= 0;
		$data['tasa']		= 0;
		$data['reducida']	= 0;
		$data['sobretasa']	= 0;
		$data['exento']		= $cambio;
		$data['fecdoc']		= $fecha;
		$data['afecta']		= '';
		$data['fecapl']		= $fecha;
		$data['serie']		= '';
		$data['depto']		= '';
		$data['negreso']	= '';
		$data['ndebito']	= '';
		$data['causado']	= '';
		$data['preabono']	= 0;
		$data['preppago']	= 0;
		$data['noabonable']	= 0;
		$data['tbanco']		= '';
		$data['reduiva']	= 0;
		$data['rebamonto']	= 0;
		$data['moneda']		= 'VES';
		$this->db->insert('sprm', $data);
	}

	//******************************************************************
	// Ajusta monto de AB aqui quitar abonos
	function revisa($transac){
		$dbtransac   = $this->db->escape($transac);
		$mSQL  = "
			SELECT SUM(abono)-(SELECT if(SUM(cambio)*-1 IS NULL,0,SUM(cambio)*-1 ) AS cambionc 
			FROM itppro 
			WHERE transac=${dbtransac}  AND cambio<0) AS abono 
			FROM itppro 
			WHERE transac=${dbtransac}  AND tipoppro='AB'";

		$montoitppro = $this->datasis->dameval("SELECT SUM(abono)-(SELECT if(SUM(cambio)*-1 IS NULL,0,SUM(cambio)*-1 ) AS cambionc FROM itppro WHERE transac=${dbtransac}  AND cambio<0) AS abono FROM itppro WHERE transac=${dbtransac}  AND tipoppro='AB'");

		$montoab	 = $this->datasis->dameval("SELECT monto FROM sprm WHERE transac=${dbtransac} AND tipo_doc='AB'");
		if($montoitppro!=$montoab){
			$mSQL = "UPDATE sprm SET monto = ${montoitppro}, abonos = ${montoitppro} WHERE transac=${dbtransac} AND tipo_doc='AB'";
			$this->db->query($mSQL);
		}
	}

	//******************************************************************
	// Concepto BMOV diferencia
	function conceptobmov($transac){
		$dbtransac   = $this->db->escape($transac);
		$mSQL = "UPDATE bmov 
			SET concepto = 'REDONDEO EN PAGO'
			WHERE transac=${dbtransac} AND codbanc='DF'";
		$this->db->query($mSQL);
	}


	/*POST INSERT OLD*/
	function _post_pprv_insert_old($do){
		$cod_prv = $do->get('cod_prv');
		$numero  = $do->get('numero');
		$tipo_doc= $do->get('tipo_doc');
		$ppago   = $do->get('ppago');
		$fecha   = $do->get('fecha');
		$mnumero = $do->get('numero');
		$nombre  = $do->get('nombre');
		$estampa = $do->get('estampa');
		$usuario = $do->get('usuario');
		$hora    = $do->get('hora');
		$transac = $do->get('transac');
		$tipo_op = $do->get('tipo_op');
		$banco   = $do->get('banco');
		$benefi  = $do->get('benefi');
		$totalab = $do->get('monto');
		$impuesto= $do->get('impuesto');
		$numche  = $do->get('numche');
		$observa1= $do->get('observa1');
		$observa2= $do->get('observa2');
		$mnroegre= $do->get('negreso');
		$mndebito= $do->get('ndebito');
		$posdata = $do->get('posdata');
		$reteiva = $do->get('reteiva');
		$nfiscal = $do->get('nfiscal');
		$afecta  = $do->get('afecta');
		$fecapl  = $do->get('fecapl');
		$reduiva = $do->get('reduiva');
		$mdivisa = $do->get('mdivisa');
		$cdolar  = $do->get('tasaaplica');
		$cambio  =floatval($do->get('cambio'));
		$dbfiscal= $this->datasis->dameval("SELECT fiscal FROM sprv WHERE proveed='$cod_prv'");

		//IGTFP
		if($tipo_doc != 'NC'){
			$cambio  = $this->datasis->dameval('SELECT SUM(cambio) FROM sprm WHERE transac='.$this->db->escape($transac));
			$rowsperc= $this->datasis->damerow('SELECT moneda, percepcion igtfme FROM banc WHERE codbanc = '.$this->db->escape($banco));
			$dbmoneda= $rowsperc['moneda'];
			$dbigtfme= $rowsperc['igtfme'];
			if($dbigtfme > 0 && $dbfiscal=='E'){
				//$igtfp   = ((($totalab)*$dbigtfme)/100);
				$percep  = ($dbigtfme/100)+1;
				$igtfp   = ((($totalab)*$dbigtfme)/100)/($percep);
				$montoprv= ($totalab)-$igtfp;
			}else{
				$igtfp   = 0;
				$montoprv= 0;
			}
		}

		$dbcod_prv = $this->db->escape($cod_prv);
		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$reduiva  = floatval($do->get('reduiva'));
			$rebamonto= floatval($do->get('rebamonto'));
		}else{
			$reduiva = $rebamonto = 0;
		}

		$do->set('vence',$fecha);

		//Aplica el abono
		$ppobserva=array();
		$rel='itppro';
		$cana = $do->count_rel($rel);
		$decimales = $this->datasis->decimalesdolar(); //adele
		$tasadia = ROUND($this->datasis->tasadolar(),$decimales); //adele
		

		//hasta aqui 
		
		
		for($i = 0;$i < $cana;$i++){
			$itabono  = floatval($do->get_rel($rel, 'abono'   , $i));
			$ittipo   = $do->get_rel($rel, 'tipo_doc', $i);
			$itnumero = $do->get_rel($rel, 'numero'  , $i);
			$itfecha  = $do->get_rel($rel, 'fecha'   , $i);
			$itpppago = $do->get_rel($rel, 'ppago'   , $i);
			if($itpppago>0){
				$ppobserva[] = $ittipo.$itnumero;
			}
			$dbittipo   = $this->db->escape($ittipo  );
			$dbitnumero = $this->db->escape($itnumero);
			$dbitfecha  = $this->db->escape($itfecha );

			//El monto noabonable es la cantidad que solo se puede reducir mediante
			//NC para evitar pagar de mas a los proveedores en el caso de mercancia
			//devuelta
			if($ittipo=='FC' && $tipo_doc=='NC'){
				$noabo=", noabonable = IF(${itabono} > noabonable,0,noabonable-${itabono})";
			}else{
				$noabo='';
			}
			//adele
			$mSQL = "UPDATE sprm SET abonos=abonos+${itabono}, preabono=0, preppago=0 ${noabo}, abonosd= ROUND(abonos/$tasadia,$decimales)
			WHERE tipo_doc=${dbittipo} AND numero=${dbitnumero} AND cod_prv=${dbcod_prv}";
			$this->db->query($mSQL);
			//hasta aqui
		}

		//Crea Movimiento en Bancos
		if($tipo_doc!='NC'){
			$moneda = $this->datasis->dameval("SELECT moneda FROM banc WHERE codbanc='$banco'");
			$decimales = $this->datasis->decimalesdolar(); //adele
			$tasadia = $this->datasis->tasadolar(); //adele
			//$cdolar  = $do->get('tasaaplica');
			$bdata = Common::_traebandata($banco);

			$data = array();
			$data['codbanc']  = $banco;
			$data['numcuent'] = trim($bdata['numcuent']);
			$data['banco']    = trim($bdata['banco']);
			$data['saldo']    = $bdata['saldo']-$totalab;
			$data['fecha']    = $fecha;
			$data['tipo_op']  = $tipo_op;
			$data['numero']   = $numche;
			$data['concepto'] = $observa1;
			$data['concep2']  = $observa2;
			$data['monto']    = $totalab;
			$data['clipro']   = 'P' ;
			$data['codcp']    = $cod_prv;
			$data['nombre']   = $nombre;
			$data['benefi']   = $benefi;
			$data['posdata']  = $posdata;
			$data['negreso']  = $mnroegre;
			$data['ndebito']  = $mndebito;
			$data['usuario']  = $usuario;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$data['transac']  = $transac;
			$data['mdivisa']  = $mdivisa;
			$data['moneda']   = $moneda;
			//Aqui ADele
			//$data['montod']   = $mdivisa;
			$data['saldod']   = $data['saldo']/$tasadia;

			$this->db->insert('bmov',$data);
			$this->datasis->actusal(  $banco, $fecha, (-1)*$totalab);
			$this->datasis->cargaidb( $banco, $fecha, $totalab, $numche, $transac, $benefi);

		}

		// Si tiene pronto pago genera la NC
		if($ppago > 0){
			$mnumero   = $this->datasis->prox_sql('num_nc',$this->datasis->long);
			$mcontrol  = $this->datasis->prox_sql('nsprm' ,$this->datasis->long);

			$data = array();
			$data['tipo_doc'] = 'NC';
			$data['numero']   = $mnumero;
			$data['cod_prv']  = $cod_prv;
			$data['nombre']   = $nombre;
			$data['fecha']    = $fecha;
			$data['monto']    = $ppago;
			$data['impuesto'] = round($this->ppimpuesto,2) ;
			$data['vence']    = $fecha;
			$data['observa1'] = 'DESC. P.PAGO A '.$tipo_doc.$numero; //implode(',',$ppobserva);
			$data['codigo']   = 'DESPP';
			$data['descrip']  = 'DESCUENTO PRONTO PAGO';
			$data['abonos']   = $ppago;
			$data['control']  = $mcontrol;
			$data['usuario']  = $usuario;
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$data['transac']  = $transac;
			$data['reduiva']  = $reduiva;

			$this->db->insert('sprm',$data);
		}

		if($tipo_doc=='NC' && $reteiva>0){
			$montasa   = $do->get('montasa'  );
			$monredu   = $do->get('monredu'  );
			$monadic   = $do->get('monadic'  );
			$tasa      = $do->get('tasa'     );
			$reducida  = $do->get('reducida' );
			$sobretasa = $do->get('sobretasa');
			$exento    = $do->get('exento'   );
			if(!is_numeric($exento)) $exento = 0;
			$mcontrol  = $this->datasis->prox_sql('nsprm' ,$this->datasis->long);

			//Crea la nota de debito
			$mnumnd = $this->datasis->fprox_numero('num_nd');
			$sprm=array();
			$sprm['cod_prv']    = $cod_prv;
			$sprm['nombre']     = $nombre;
			$sprm['tipo_doc']   = 'ND';
			$sprm['numero']     = $mnumnd;
			$sprm['fecha']      = $fecha;
			$sprm['monto']      = $reteiva;
			$sprm['impuesto']   = 0;
			$sprm['abonos']     = 0;
			//$sprm['abonos']     = $reteiva; //Ver nota de abajo
			$sprm['vence']      = $fecha;
			$sprm['tipo_ref']   = $tipo_doc;
			$sprm['num_ref']    = $mnumero;
			$sprm['observa1']   = 'RET/IVA A '.$tipo_doc.$mnumero;
			$sprm['estampa']    = $estampa;
			$sprm['hora']       = $hora;
			$sprm['transac']    = $transac;
			$sprm['usuario']    = $usuario;
			$sprm['control']    = $mcontrol;
			$sprm['codigo']     = '';
			$sprm['descrip']    = '';
			$mSQL = $this->db->insert_string('sprm', $sprm);
			$ban=$this->db->simple_query($mSQL);
			if(!$ban){ memowrite($mSQL,'sprm'); $error++; }


			//Intenta aplicar la NC a la ND de REIVA
			//$afecta

			//Fin de aplicar la NC a la ND de REIVA

			//Crea la nota de credito
			$mnumnc  = $this->datasis->fprox_numero('num_nc');
			$mcontrol= $this->datasis->prox_sql('nsprm' ,$this->datasis->long);
			$sprm=array();
			$sprm['cod_prv']   = 'REIVA';
			$sprm['nombre']    = 'RETENCION DE I.V.A. POR COMPENSAR';
			$sprm['tipo_doc']  = 'NC';
			$sprm['numero']    = $mnumnc;
			$sprm['fecha']     = $fecha;
			$sprm['monto']     = $reteiva;
			$sprm['impuesto']  = 0;
			$sprm['abonos']    = 0;
			$sprm['vence']     = $fecha;
			$sprm['tipo_ref']  = '';
			$sprm['num_ref']   = '';
			$sprm['observa1']  = 'RET/IVA A '.$tipo_doc.$mnumero;
			$sprm['estampa']   = $estampa;
			$sprm['hora']      = $hora;
			$sprm['transac']   = $transac;
			$sprm['usuario']   = $usuario;
			$sprm['control']   = $mcontrol;
			$sprm['codigo']    = 'NOCON';
			$sprm['descrip']   = 'NOTA DE CONTABILIDAD';
				
			$mSQL = $this->db->insert_string('sprm', $sprm);
			$ban=$this->db->simple_query($mSQL);
			if(!$ban){ memowrite($mSQL,'scst'); $error++;}

			//Crea la retencion
			$niva    = $this->datasis->fprox_numero('niva');

			$riva = array();
			$riva['nrocomp']    = $niva;
			$riva['emision']    = $fecha;
			$riva['periodo']    = substr($fecha,0,6) ;
			$riva['tipo_doc']   = $tipo_doc;
			$riva['fecha']      = $fecapl;
			$riva['numero']     = $numero;
			$riva['nfiscal']    = $nfiscal;
			if(empty($afecta)){
				if(isset($itnumero)){
					$riva['afecta'] = $itnumero;
				}
			}else{
				$riva['afecta'] = $afecta;
			}
			$riva['clipro']     = $cod_prv;
			$riva['nombre']     = $nombre;
			$riva['rif']        = $this->datasis->dameval('SELECT rif FROM sprv WHERE proveed='.$this->db->escape($cod_prv));
			$riva['exento']     = $exento;
			$riva['tasa']       = $this->input->post('ptasa');
			$riva['tasaadic']   = $this->input->post('padicional');
			$riva['tasaredu']   = $this->input->post('preducida');
			$riva['general']    = $montasa;
			$riva['geneimpu']   = $tasa ;
			$riva['adicional']  = $monadic;
			$riva['adicimpu']   = $sobretasa;
			$riva['reducida']   = $monredu;
			$riva['reduimpu']   = $reducida;
			$riva['stotal']     = $montasa+$monadic+$monredu+$exento;
			$riva['impuesto']   = $impuesto;
			$riva['gtotal']     = $totalab+$rebamonto;
			$riva['reiva']      = $reteiva;
			$riva['transac']    = $transac;
			$riva['estampa']    = $estampa;
			$riva['hora']       = $hora;
			$riva['usuario']    = $usuario;
			$riva['reduiva']    = $reduiva;
			$riva['rebamonto']  = $rebamonto;

			$mSQL=$this->db->insert_string('riva', $riva);
			$ban =$this->db->simple_query($mSQL);
			if(!$ban){ memowrite($mSQL,'scst'); $error++; }

		}//Fin de la retencion

		$tipodesc='';
		if($tipo_doc=='NC'){
			$tipodesc='Nota de credito';
		}elseif($tipo_doc=='AB'){
			$tipodesc='Abono';
		}elseif($tipo_doc=='AN'){
			$tipodesc='Anticipo';
		}else{
			$tipodesc='Pago';
		}
		logusu('sprm',"${tipodesc} ${tipo_doc}${numero} CREADO, Prov: ${cod_prv}, Monto: ${totalab}, Transac: ${transac}, Aplicaciones: ${cana}");
		
	
		//Graba moneda en sprm
		$moneda = $this->datasis->dameval("SELECT moneda FROM banc WHERE codbanc='${banco}'");
		$this->db->query("UPDATE sprm SET moneda='$moneda' WHERE numero='${numero}'");

		//Graba tasa segun pago al prov aqui
		if($moneda=='USD'){
			$tasadia = $this->datasis->tasadolar();
			//$cdolar  = $do->get('tasaaplica');
			$cdolar = $this->datasis->dameval("SELECT monto/mdivisa AS cdolar FROM sprm WHERE transac='${transac}' limit 1");
			//aqui cambios para los anticipos en dolares nueva
			$this->db->query("UPDATE sprm SET abonosd=round(abonos/$cdolar,2), impuestod=round(impuesto/$cdolar,2),montod=monto/$cdolar WHERE numero='${numero}'");
			$this->db->query("UPDATE itppro SET montod=round(monto/$tasadia,2), abonod=round(abono/$tasadia,2) , cambiod=round(cambio/$tasadia,2) WHERE numppro='${numero}'");
		}else{
			$tasadia = $this->datasis->tasadolar();
			$this->db->query("UPDATE sprm SET abonosd=round(abonos/$tasadia,2), impuestod=round(impuesto/$tasadia,2),montod=monto/$tasadia WHERE numero='${numero}'");
			$this->db->query("UPDATE itppro SET montod=round(monto/$tasadia,2), abonod=round(abono/$tasadia,2),cambiod=round(cambio/$tasadia,2) WHERE numppro='${numero}'");
		}
	
		//Cambia conceptos en observacion
		if(empty($observa1)){
			if($tipo_doc=='AN'){
				$this->db->simple_query("UPDATE sprm SET observa1='ANTICIPO A $nombre POR EL BANCO $banco' WHERE transac=$transac");
				$this->db->simple_query("UPDATE bmov SET concepto='ANTICIPO A $nombre POR EL BANCO $banco' WHERE transac=$transac");
			}
		}
		
		//Crea recibo por diferencia en cambio aqui 
		//$cambio = $this->datasis->dameval('SELECT cambio FROM sprm WHERE transac='.$transac);


		if($cambio>0){
			
			//Numeradores
			$numrecibo = '!'.$this->datasis->fprox_numero('num_nd',7);
			$ncausado  = $this->datasis->fprox_numero('ncausado');
			$numabono  = $this->datasis->dameval('SELECT numero FROM sprm WHERE transac='.$transac.' AND tipo_doc="AB"');
			
			//Guarda en gser
			$data=array();
			$data['fecha']      = $fecha;
			$data['numero']     = $numrecibo;
			$data['proveed']    = $cod_prv;
			$data['nombre']     = $nombre;
			$data['vence']      = $fecha;
			$data['totpre']     = $cambio;
			$data['totiva']     = 0;
			$data['totbruto']   = $cambio;
			$data['reten']      = 0;
			$data['totneto']    = $cambio;
			$data['codb1']      = '';
			$data['tipo1']      = '';
			$data['cheque1']    = '';
			$data['credito']    = $cambio;
			$data['tipo_doc']   = 'RE';
			$data['orden']      = '';
			$data['anticipo']   = 0;
			$data['benefi']     = '';
			$data['mdolar']     = 0;
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['transac']    = $transac;
			$data['preten']     = '';
			$data['creten']     = '';
			$data['breten']     = '';
			$data['huerfano']   = '';
			$data['reteiva']    = 0;
			$data['nfiscal']    = $numrecibo;
			$data['afecta']     = '';
			$data['fafecta']    = '';
			$data['ffactura']   = $fecha;
			$data['cajachi']    = 'N';
			$data['montasa']    = 0;
			$data['monredu']    = 0;
			$data['monadic']    = 0;
			$data['tasa']       = 0;
			$data['cdolar']  	=$this->input->post('tasaaplica');
			$data['reducida']   = 0;
			$data['sobretasa']  = 0;
			$data['exento']     = $cambio;
			$data['compra']     = '';
			$data['serie']      = $numrecibo;
			$data['reteica']    = 0;
			$data['retesimple'] = 0;
			$data['negreso']    = 0;
			$data['ncausado']   = $ncausado;
			$data['tipo_or']    = '';
			$data['cargaidb']   = 'N';
			
			$this->db->insert('gser', $data);
			//$ban=$this->db->simple_query($sql);
			//if($ban==false){ memowrite($sql,'gser'); $error++;}
			
			//Graba en gitser
			$data=array();
			$data['fecha']      = $fecha;
			$data['numero']     = $numrecibo;
			$data['proveed']    = $cod_prv;
			$data['codigo']     = 'GFDICA';
			$data['descrip']    = 'DIFERENCIA EN CAMBIO';
			$data['precio']     = $cambio;
			$data['iva']        = 0;
			$data['importe']    = $cambio;
			$data['unidades']   = '';
			$data['fraccion']   = '';
			$data['almacen']    = '';
			$data['sucursal']   = '00';
			$data['departa']    = '97';
			$data['transac']    = $transac;
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['huerfano']   = '';
			$data['rif']        = '';
			$data['proveedor']  = '';
			$data['numfac']     = '';
			$data['fechafac']   = $fecha;
			$data['nfiscal']    = '';
			$data['feprox']     = '';
			$data['dacum']      = '';
			$data['residual']   = '';
			$data['vidau']      = '';
			$data['montasa']    = '';
			$data['monredu']    = '';
			$data['monadic']    = '';
			$data['tasa']       = '';
			$data['reducida']   = '';
			$data['sobretasa']  = '';
			$data['exento']     = $cambio;
			$data['reteica']    = 0;
			
			$this->db->insert('gitser', $data);
			
			//Graba en itppro

			foreach($this->it_cambio as $ind=>$itdata){

				//if($itdata['monto']<=0) continue;
			
				$dbanumero   = $itdata['numero'];
				$dbatipo_doc = $this->db->escape($itdata['tipo']);
				//$conteo2     = $conteo2+1;
				$fecha_doc   = $itdata['fecha'];
				$dbmonto	 = $itdata['monto'];
			
			    //Graba en itppro
					
				$data=array();
				$data['numppro']	= $numabono;
				$data['tipoppro']	= 'AB';
				$data['cod_prv']	= $cod_prv;
				$data['tipo_doc']	= 'ND';
				$data['numero']		= $dbanumero;
				$data['fecha']		= $fecha;
				$data['monto']		=  $dbmonto;
				$data['abono']		=  $dbmonto;
				$data['ppago']		= 0;
				$data['reten']		= 0;
				$data['cambio']		= 0;
				$data['mora']		= 0;
				$data['transac']    = $transac;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['preten']		= 0;
				$data['creten']		= 0;
				$data['breten']		= 0;
				$data['reteiva']	= 0;
				
				$mSQL = $this->db->insert_string('itppro', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

			}
							
			//Graba en sprm
			$data=array();
			$data['cod_prv']	= $cod_prv;
			$data['nombre']		= $nombre;
			$data['tipo_doc']	= 'ND';
			$data['numero']		= $numrecibo;
			$data['fecha']		= $fecha;
			$data['monto']		= $cambio;
			$data['abonos']		= $cambio;
			$data['impuesto']	= 0;
			$data['vence']		= $fecha;
			$data['tipo_ref']   = '';
			$data['num_ref']    = '';
			$data['observa1']	= 'DIFERENCIA EN CAMBIO';
			$data['observa2']	= '';
			$data['banco']		= '';
			$data['tipo_op']	= '';
			$data['comprob']	= '';
			$data['numche']		= '';
			$data['codigo']		= '';
			$data['descrip']	= '';
			$data['ppago']		= '';
			$data['nppago']		= '';
			$data['reten']		= '';
			$data['nreten']		= '';
			$data['mora']		= '';
			$data['posdata']	= $fecha;
			$data['benefi']		= '';
			$data['control']	= '';
			$data['transac']    = $transac;
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['cambio']		= 0;
			$data['pmora']		= '';
			$data['reteiva']	= 0;
			$data['nfiscal']	= '';
			$data['montasa']	= 0;
			$data['monredu']	= 0;
			$data['monadic']	= 0;
			$data['tasa']		= 0;
			$data['reducida']	= 0;
			$data['sobretasa']	= 0;
			$data['exento']		= $cambio;
			$data['fecdoc']		= $fecha;
			$data['afecta']		= '';
			$data['fecapl']		= $fecha;
			$data['serie']		= '';
			$data['depto']		= '';
			$data['negreso']	= '';
			$data['ndebito']	= '';
			$data['causado']	= '';
			$data['preabono']	= 0;
			$data['preppago']	= 0;
			$data['noabonable']	= 0;
			$data['tbanco']		= '';
			$data['reduiva']	= 0;
			$data['rebamonto']	= 0;
			$data['moneda']		= 'VES';
			
			$this->db->insert('sprm', $data);
			
			##############################
			# Modificaciones posteriores #
			##############################
			
			//Ajusta monto de AB en sprm
			$monto = $this->datasis->dameval('SELECT SUM(abono) FROM itppro WHERE transac='.$transac);
			$this->db->query('UPDATE sprm SET monto  ='.$monto.' WHERE transac='.$transac.' AND tipo_doc="AB"');
			$this->db->query('UPDATE sprm SET abonos ='.$monto.' WHERE transac='.$transac.' AND tipo_doc="AB"');
			
			
			//Ajusta montod en itppro
			$tasadia = $this->datasis->tasadolar();
			$cdolar= $this->input->post('tasaaplica');//tasa aqui adele nueva
			$this->db->query('UPDATE itppro SET montod=(abono+cambio)/'.$cdolar.',abonod=abono/'.$cdolar.',cambiod=cambio/'.$cdolar.' WHERE transac='.$transac);
			
		}
		
		//Crea la NC en caso de ser negativa la diferencia en cambio
		if($cambio<0){
			$ncausado  = $this->datasis->fprox_numero('ncausado');
			$numrecibo = 'R'.$this->datasis->fprox_numero('num_nd',7);
			$numabono  = $this->datasis->dameval('SELECT numero FROM sprm WHERE transac='.$transac.' AND tipo_doc="AB"');
			
			//$numafect  = $this->datasis->dameval('SELECT numero FROM itppro WHERE transac='.$transac.' AND tipo_doc="FC"');
			
			foreach($this->it_cambio as $ind=>$itdata){
				$dbanumero   = $itdata['numero'];
				$dbatipo_doc = $this->db->escape($itdata['tipo']);
				//$conteo2     = $conteo2+1;
				$fecha_doc   = $itdata['fecha'];
				$dbmonto	 = $itdata['monto'];
				//$documentos .= $itdata['tipo'].$itdata['numero'].', ';
				//Graba en itppro
				$data=array();
				$data['numppro']	= $numrecibo;
				$data['tipoppro']	= 'NC';
				$data['cod_prv']	= $cod_prv;
				$data['tipo_doc']	= 'FC';
				$data['numero']		= $dbanumero;
				$data['fecha']		= $fecha;
				$data['monto']		= (-1)*$dbmonto;
				$data['abono']		= (-1)*$dbmonto;
				$data['ppago']		= 0;
				$data['reten']		= 0;
				$data['cambio']		= 0;
				$data['mora']		= 0;
				$data['transac']    = $transac;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['preten']		= 0;
				$data['creten']		= 0;
				$data['breten']		= 0;
				$data['reteiva']	= 0;
									
				$mSQL = $this->db->insert_string('itppro', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'sprm'); }
			}
		

			//Graba en sprm
			$data=array();
			$data['cod_prv']	= $cod_prv;
			$data['nombre']		= $nombre;
			$data['tipo_doc']	= 'NC';
			$data['numero']		= $numrecibo;
			$data['fecha']		= $fecha;
			$data['monto']		= (-1)*$cambio;
			$data['abonos']		= (-1)*$cambio;
			$data['impuesto']	= 0;
			$data['vence']		= $fecha;
			$data['tipo_ref']   = '';
			$data['num_ref']    = '';
			$data['observa1']	= 'DIFERENCIA EN CAMBIO';
			$data['observa2']	= '';
			$data['banco']		= '';
			$data['tipo_op']	= '';
			$data['comprob']	= '';
			$data['numche']		= '';
			$data['codigo']		= 'DFCAP';
			$data['descrip']	= 'DIFERENCIA /CAMBIO PROVEEEDOR';
			$data['ppago']		= '';
			$data['nppago']		= '';
			$data['reten']		= '';
			$data['nreten']		= '';
			$data['mora']		= '';
			$data['posdata']	= $fecha;
			$data['benefi']		= '';
			$data['control']	= '';
			$data['transac']    = $transac;
			$data['usuario']    = $this->session->userdata('usuario');
			$data['estampa']    = date('Y-m-d');
			$data['hora']       = date('H:i:s');
			$data['cambio']		= 0;
			$data['pmora']		= '';
			$data['reteiva']	= 0;
			$data['nfiscal']	= '';
			$data['montasa']	= 0;
			$data['monredu']	= 0;
			$data['monadic']	= 0;
			$data['tasa']		= 0;
			$data['reducida']	= 0;
			$data['sobretasa']	= 0;
			$data['exento']		= (-1)*$cambio;
			$data['fecdoc']		= $fecha;
			$data['afecta']		= '';
			$data['fecapl']		= $fecha;
			$data['serie']		= '';
			$data['depto']		= '';
			$data['negreso']	= '';
			$data['ndebito']	= '';
			$data['causado']	= '';
			$data['preabono']	= 0;
			$data['preppago']	= 0;
			$data['noabonable']	= 0;
			$data['tbanco']		= '';
			$data['reduiva']	= 0;
			$data['rebamonto']	= 0;
			$data['moneda']		= 'VES';
			
			$this->db->insert('sprm', $data);
			//Resta el monto de NC al AB aqui
			if($cambio < 0){
				$this->db->query("UPDATE itppro set abono= (abono+cambio) WHERE transac='$transac' AND cambio<0");
				//$this->db->query("update itppro SET cambio = (-1)*cambio WHERE cambio < 0 AND transac = '$transac'");
			}else{
				$this->db->query("UPDATE itppro set abono= (abono+cambio) WHERE transac='$transac' AND cambio<0");
			}
			//Ajusta monto de AB en sprm aqui 
			$monto = $this->datasis->dameval("SELECT SUM(abono) FROM itppro WHERE  tipoppro='AB' AND transac='$transac'");
			$this->db->query('UPDATE sprm SET abonos ='.$monto.' WHERE transac='.$transac.' AND tipo_doc="AB"');
			$this->db->query('UPDATE sprm SET monto ='.$monto.' WHERE transac='.$transac.' AND tipo_doc="AB"');
		}


		$mSQL   = "SELECT monto FROM itppro WHERE monto<0 AND transac= '$transac'";
		$actual = $this->datasis->dameval($mSQL);
		$numrecibo = 'R'.$this->datasis->fprox_numero('num_nd',7);
		$numabono  = $this->datasis->dameval('SELECT numero FROM sprm WHERE transac='.$transac.' AND tipo_doc="AB"');
		if(!empty($actual)){

			$mSQL   = "UPDATE itppro SET monto = (-1)*monto ,abono=(-1)*abono ,numppro='$numrecibo', tipo_doc='FC', tipoppro='NC' WHERE transac = '$transac' and tipo_doc='ND' and monto<0";
			$this->db->query($mSQL);

			$mSQL   = "UPDATE itppro SET monto = (-1)*monto ,abono=(-1)*abono ,numppro='$numabono', tipo_doc='ND',tipoppro='AB' WHERE transac ='$transac' and tipoppro='NC' and monto<0";
			$this->db->query($mSQL);
		
		}
	
		//*******************
		//IGTFP
		//*******************
		if($tipo_doc != 'NC'){
			$contribuyente = $this->datasis->dameval('SELECT fiscal FROM sprv WHERE proveed = '.$this->db->escape($cod_prv));
			
			if($dbigtfme > 0 && ($tipo_doc == 'AB' || $tipo_doc == 'AN')  && $dbmoneda != 'VES' && $contribuyente != 'N'){
				//Numeradores
				$numrecibo = '!'.$this->datasis->fprox_numero('num_nd',7);
				$ncausado  = $this->datasis->fprox_numero('ncausado');
				$numabono  = $this->datasis->dameval('SELECT numero FROM sprm WHERE transac='.$transac.' AND tipo_doc="AB"');
				
				//Graba en gser
				$data=array();
				$data['fecha']      = $fecha;
				$data['numero']     = $numrecibo;
				$data['proveed']    = $cod_prv;
				$data['nombre']     = $nombre;
				$data['vence']      = $fecha;
				$data['totpre']     = $igtfp;
				$data['totiva']     = 0;
				$data['totbruto']   = $igtfp;
				$data['reten']      = 0;
				$data['totneto']    = $igtfp;
				$data['codb1']      = '';
				$data['tipo1']      = '';
				$data['cheque1']    = '';
				$data['credito']    = $igtfp;
				$data['tipo_doc']   = 'RE';
				$data['orden']      = '';
				$data['anticipo']   = 0;
				$data['benefi']     = 'IGTFP';
				$data['mdolar']     = 0;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['transac']    = $transac;
				$data['preten']     = '';
				$data['creten']     = '';
				$data['breten']     = '';
				$data['huerfano']   = '';
				$data['reteiva']    = 0;
				$data['nfiscal']    = $igtfp;
				$data['afecta']     = '';
				$data['fafecta']    = '';
				$data['ffactura']   = $fecha;
				$data['cajachi']    = 'N';
				$data['montasa']    = 0;
				$data['monredu']    = 0;
				$data['monadic']    = 0;
				$data['tasa']       = 0;
				$data['reducida']   = 0;
				$data['sobretasa']  = 0;
				$data['exento']     = $igtfp;
				$data['compra']     = '';
				$data['serie']      = $numrecibo;
				$data['reteica']    = 0;
				$data['retesimple'] = 0;
				$data['negreso']    = 0;
				$data['ncausado']   = $ncausado;
				$data['tipo_or']    = '';
				$data['cargaidb']   = 'N';
				
				$this->db->insert('gser', $data);
				
				//Graba en gitser
				$data=array();
				$data['fecha']      = $fecha;
				$data['numero']     = $numrecibo;
				$data['proveed']    = $cod_prv;
				$data['codigo']     = $this->datasis->dameval('SELECT gastoidb FROM banc WHERE codbanc = '.$this->db->escape($banco));
				$data['descrip']    = 'IGTF EN PAGO A PROVEEDOR';
				$data['precio']     = $igtfp;
				$data['iva']        = 0;
				$data['importe']    = $igtfp;
				$data['unidades']   = '';
				$data['fraccion']   = '';
				$data['almacen']    = '';
				$data['sucursal']   = '00';
				$data['departa']    = '97';
				$data['transac']    = $transac;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['huerfano']   = '';
				$data['rif']        = '';
				$data['proveedor']  = '';
				$data['numfac']     = '';
				$data['fechafac']   = $fecha;
				$data['nfiscal']    = '';
				$data['feprox']     = '';
				$data['dacum']      = '';
				$data['residual']   = '';
				$data['vidau']      = '';
				$data['montasa']    = '';
				$data['monredu']    = '';
				$data['monadic']    = '';
				$data['tasa']       = '';
				$data['reducida']   = '';
				$data['sobretasa']  = '';
				$data['exento']     = $igtfp;
				$data['reteica']    = 0;
				
				$this->db->insert('gitser', $data);
				
				//Graba en sprm y itppro
				if($tipo_doc == 'AB'){
					$ndnumero = '!'.$this->datasis->fprox_numero('ndpigtf',-1);
				
					$data=array();
					$data['tipo_doc'] = 'ND';
					$data['numero']   = $ndnumero;
					$data['cod_prv']  = $cod_prv;
					$data['nombre']   = $nombre;
					$data['fecha']    = date('Y-m-d');
					$data['monto']    = $igtfp;
					$data['impuesto'] = 0;
					$data['vence']    = date('Y-m-d');
					$data['observa1'] = 'PIGTF';
					$data['tipo_op']  = '';
					$data['reten']    = 0 ;
					$data['ppago']    = 0 ;
					$data['control']  = '';
					$data['cambio']   = 0 ;
					$data['mora']     = 0 ;
					$data['abonos']   = $igtfp;
					$data['transac']  = $transac;
					$data['usuario']  = $this->session->userdata('usuario');
					$data['estampa']  = date('Y-m-d');
					$data['hora']     = date('H:i:s'); 
				
					$this->db->insert('sprm', $data);
					
					$mSQL = "UPDATE sprm SET igtf = $igtfp WHERE transac = '$transac' AND tipo_doc = 'AB'";
					$this->db->query($mSQL);
					
					
					$numabono  = $this->datasis->dameval('SELECT numero FROM sprm WHERE transac='.$transac.' AND tipo_doc="AB"');
					$data=array();
					$data['numppro']	= $numabono;
					$data['tipoppro']	= 'AB';
					$data['cod_prv']	= $cod_prv;
					$data['tipo_doc']	= 'ND';
					$data['numero']		= $ndnumero;
					$data['fecha']		= $fecha;
					$data['monto'] 		= $igtfp;
					$data['abono'] 		= $igtfp;
					$data['ppago']		= 0;
					$data['reten']		= 0;
					$data['cambio']		= 0;
					$data['mora']		= 0;
					$data['transac']    = $transac;
					$data['usuario']    = $this->session->userdata('usuario');
					$data['estampa']    = date('Y-m-d');
					$data['hora']       = date('H:i:s');
					$data['preten']		= 0;
					$data['creten']		= 0;
					$data['breten']		= 0;
					$data['reteiva']	= 0;
					
					$this->db->insert('itppro', $data);
					
					$mSQL = "SELECT SUM(abono) FROM itppro WHERE tipoppro='AB' and transac =".$this->db->escape($transac);
					$suma = $this->datasis->dameval($mSQL);
					$mSQL = "UPDATE sprm SET monto = $suma, abonos = $suma WHERE transac = '$transac' AND tipo_doc = 'AB'";
					$this->db->query($mSQL);
					$mSQL = "UPDATE bmov SET monto = monto+$igtfp WHERE transac = '$transac'";
					$this->db->query($mSQL);
				}
				
				if($tipo_doc == 'AN'){
					$mSQL = "UPDATE sprm SET igtf = $igtfp WHERE transac = '$transac'";
					$this->db->query($mSQL);
					//$mSQL = "UPDATE bmov SET monto = monto+$igtfp WHERE transac = '$transac'";
					//$this->db->query($mSQL);
				}
			}
		}
		
		$mSQL   = 'SELECT contribuyente FROM sprvtemp WHERE cod_prv = '.$this->db->escape($cod_prv);
		$actual = $this->datasis->dameval($mSQL);
		if(!empty($actual)){
			$mSQL   = "UPDATE sprv SET fiscal = '$actual' WHERE proveed = '$cod_prv'";
			$this->db->query($mSQL);
			$mSQL   = 'DELETE FROM sprvtemp WHERE cod_prv = '.$this->db->escape($cod_prv);
			$this->db->query($mSQL);
		}
		
		//**************************************************************
		//Abona otros movimientos cuando es NC
		$dbtransac 	= $this->db->escape($do->get('transac'));
		$dbcodprv	= $this->db->escape($do->get('cod_prv'));
		//Comprueba en itppro que aplica el caso
		$count = $this->datasis->dameval("SELECT COUNT(*) FROM itppro WHERE transac=${dbtransac} AND tipoppro='NC' AND tipo_doc='FC' AND reteiva>0");
		if($count>0){
			$rete = $this->datasis->dameval("SELECT SUM(reteiva) FROM itppro WHERE transac=${dbtransac} AND tipoppro='NC' AND tipo_doc='FC' AND reteiva>0");
			//Se abona el mismo
			$this->db->query("UPDATE sprm SET abonos = monto WHERE transac=${dbtransac} AND cod_prv='REIVA'");
			//Consulta y recorre itppro
			$query = $this->db->query("SELECT numero, reteiva, numppro, transac FROM itppro WHERE transac=${dbtransac} AND tipoppro='NC' AND tipo_doc='FC' AND reteiva>0");
			foreach($query->result() as $row){
				$dbnumgser 	= $this->db->escape($row->numero);
				$reteiva	= $row->reteiva;
				//Obtiene transac de gser o de scst
				$dbtrangser = $this->datasis->dameval("SELECT transac FROM gser WHERE numero=${dbnumgser} AND proveed=${dbcodprv} AND tipo_doc='FC'");
				if(empty($dbtrangser)){
					$dbtrangser = $this->datasis->dameval("SELECT transac FROM scst WHERE numero=${dbnumgser} AND proveed=${dbcodprv} AND tipo_doc='FC'");
				}
				//Abona la ND original
				$this->db->query("UPDATE sprm SET abonos = '$reteiva' WHERE transac=${dbtrangser} AND cod_prv='REIVA'");
				//Obtiene datos de la ND de cada FC
				$query2		= $this->datasis->damerow("SELECT numero, fecha, monto, abonos FROM sprm WHERE transac=${dbtrangser} AND cod_prv='REIVA'");
				$data=array();
				$data['numppro']	= $row->numppro;
				$data['tipoppro']	= 'NC';
				$data['cod_prv']	= 'REIVA';
				$data['tipo_doc']	= 'ND';
				$data['numero']		= $query2['numero'];
				$data['fecha']		= $query2['fecha'];
				$data['monto'] 		= $query2['monto'];
				$data['abono'] 		= $row->reteiva;
				$data['ppago']		= 0;
				$data['reten']		= 0;
				$data['cambio']		= 0;
				$data['mora']		= 0;
				$data['transac']    = $row->transac;
				$data['usuario']    = $this->session->userdata('usuario');
				$data['estampa']    = date('Y-m-d');
				$data['hora']       = date('H:i:s');
				$data['preten']		= 0;
				$data['creten']		= 0;
				$data['breten']		= 0;
				$data['reteiva']	= 0;
				
				$this->db->insert('itppro', $data);
			}
		}
		
		//Fin
		//**************************************************************
	
		//Acomoda en sprm las tasas
		if($tipo_doc!='NC'){
			//Graba la tasa en sprm
			if($moneda=='USD')$cdolar=$this->datasis->tasadolar();
			if($moneda=='EUR')$cdolar=$this->datasis->tasaeuro();
			if($moneda=='COP')$cdolar=$this->datasis->tasapeso();
			if($moneda=='VES')$cdolar=$this->datasis->tasadolar();

			$this->db->query("UPDATE sprm SET tasadolar = $cdolar WHERE transac = '$transac' AND tipo_doc='AN'");

			//Graba en bmov el igtf
			$mSQL = "SELECT * FROM bmov WHERE transac = '$transac'";
			$sql  = $this->db->query($mSQL);
			foreach($sql->result() as $row){
				$mone  = $row->moneda;
				$monto = $row->monto;
				$codba = $row->codbanc;
				$clipro= $row->clipro;
				$codcp = $row->codcp;

				//Busca si el banco tiene igft
				$perc = floatval($this->datasis->dameval("SELECT percepcion igtfme FROM banc WHERE codbanc = '$codba'"));
				if($perc>0 && $dbfiscal=='E'){
					//Graba el igtfp en el banco
					$percep = ($perc/100)+1;

					$mSQL = "UPDATE bmov SET igtfp = (monto-(monto/$percep)) WHERE transac = '$transac' AND codbanc = '$codba'";
					$this->db->query($mSQL);

					$mSQL = "UPDATE bmov SET montoprv = (monto-igtfp) WHERE transac = '$transac' AND codbanc = '$codba'";
					$this->db->query($mSQL);

					//Acomoda el AN en sprm
					if($tipo_doc=='AN'){
						$mSQL = "UPDATE sprm SET igtf = (monto-(monto/$percep)) WHERE transac = '$transac' AND tipo_doc = 'AN'";
						$this->db->query($mSQL);

						$mSQL = "UPDATE sprm SET monto = (monto-igtf) WHERE transac = '$transac' AND tipo_doc = 'AN'";
						$this->db->query($mSQL);

						$mSQL = "UPDATE sprm SET mdivisa = (monto/tasadolar) WHERE transac = '$transac' AND tipo_doc = 'AN'";
						$this->db->query($mSQL);

						$mSQL = "UPDATE sprm SET montod = (monto/tasadolar) WHERE transac = '$transac' AND tipo_doc = 'AN'";
						$this->db->query($mSQL);

						$mSQL = "UPDATE sprm SET abonosd = (abonos/tasadolar) WHERE transac = '$transac' AND tipo_doc = 'AN'";
						$this->db->query($mSQL);
					}
				}

				//Nombre de proveed en bmov
				if($codcp==NULL){
					$cod_prv = $do->get('cod_prv');
					$nombre  = $do->get('nombre');
					$this->db->query("UPDATE bmov SET clipro='P', codcp='$cod_prv', nombre='$nombre' WHERE transac = '$transac' AND codbanc = '$codba'");
				}
			}
		}

		$this->dolarizacion($transac);
	}

	//**********************************************
	// Fin de pago a proveedor
	//***********************************************


	//Obliga el campo segun el tipo
	function chobligatipo($val,$tipo){
		$tipo_doc = $this->input->post('tipo_doc');
		if($tipo_doc==$tipo && $val==''){
			//$this->validation->set_message('chobligatipo', "El campo %s es necesario cuando el tipo es ${tipo}");
			//return false;
		}
		return true;
	}

	function chnumrep($numero){
		$numero   = trim($numero);
		$tipo_doc = $this->input->post('tipo_doc');
		$sprv     = $this->input->post('cod_prv');

		if($tipo_doc=='NC'){
			if(empty($numero)){
				$this->validation->set_message('chnumrep', 'El numero es requerido cuando  el tipo es NC');
				return false;
			}
			$dbtipo_doc = $this->db->escape($tipo_doc);
			$dbsprv     = $this->db->escape($sprv    );
			$dbnumero   = $this->db->escape($numero  );

			$mSQL = "SELECT COUNT(*) AS cana FROM sprm WHERE cod_prv=${dbsprv} AND serie=${dbnumero} AND tipo_doc=${dbtipo_doc}";
			$cana= intval($this->datasis->dameval($mSQL ));

			if($cana>0){
				$this->validation->set_message('chnumrep', "Ya existe una ${tipo_doc} registrada en el sistema con el mismo numero");
				return false;
			}
		}
		return true;
	}


	function chafectanc($serie){
		$tipo_doc = $this->input->post('tipo_doc');
		$sprv     = $this->input->post('cod_prv');
		if($tipo_doc=='NC'){
			$dbserie = $this->db->escape($serie);
			$dbsprv  = $this->db->escape($sprv);

			$cana = 0;
			$mSQL = "SELECT COUNT(*) AS cana FROM scst WHERE proveed=${dbsprv} AND serie=${dbserie} AND tipo_doc='FC'";
			$cana+= intval($this->datasis->dameval($mSQL ));
			$mSQL = "SELECT COUNT(*) AS cana FROM gser WHERE proveed=${dbsprv} AND serie=${dbserie} AND tipo_doc='FC'";
			$cana+= intval($this->datasis->dameval($mSQL ));

			if($cana==0){
				$this->validation->set_message('chafectanc', "La factura en el campo %s no esta registrada en el sistema");
				return false;
			}
		}

		return true;
	}

	//Chequea los campos de numero y fecha en las formas de pago
	//cuando deban corresponder
	function chtipo($val){
		$tipo_doc = $this->input->post('tipo_doc');
		if($tipo_doc=='NC') return true;

		$tipo=$this->input->post('tipo_op');
		if(empty($tipo)) return true;
		$this->validation->set_message('chtipo', 'El campo %s es obligatorio');

		if(empty($val) && ($tipo=='CH'))
			return false;
		else
			return true;
	}
	
	//******************************************************************
	//Asigna tasa al documento
	//
	function asignatasa(){
		//Array paso json
		$data = array();
    
		//Valores
		$numdoc = $this->db->escape($this->input->post('doc'));
		$origen = $this->input->post('procedencia');
		$tasa   = floatval($this->input->post('tasa'));
		$codprv = $this->db->escape($this->input->post('codprv'));
		
		if(empty($numdoc) || empty($origen) || $tasa<=0 || empty($codprv)){
			$valores = 'NO';
		}else{
			$valores = 'SI';
			if($origen=='Compra'){
				$this->db->query('UPDATE scst SET cdolar='.$tasa.'  WHERE numero='.$numdoc.' AND proveed='.$codprv);
			}else{
				$this->db->query('UPDATE gser SET mdivisa=totbruto*'.$tasa.' WHERE numero='.$numdoc.' AND proveed='.$codprv);
			}
		}
		
		 //Valores devueltos
		$data['valores'] = $valores;
		echo json_encode($data);
	}
	
	############################################
    # DEVUELVE TASA DE FECHA SPRM SELECCIONADA #
    ############################################
    function tasafechassprm(){
		// Array paso json
		$data  = array();
	
		//Valores
		$fecharecibida = $this->input->post('fecha');
		//$dbfecha = $this->db->escape($fecharecibida);
		
		
		//Formatea fecha
		//$date=date_create("$fecharecibida");
		//$fecha = date_format($date,"Y-m-d");
		$fecha = $fecharecibida;
		
		//Query
		$mSQL = "SELECT 
			IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'USD' LIMIT 1) IS NULL,
			(SELECT cambio FROM monecam WHERE fecha < '$fecha' AND moneda = 'USD' ORDER BY fecha DESC LIMIT 1),
			(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'USD' LIMIT 1)) AS cambio
			FROM monecam
			LIMIT 1
		";
		
		$cambiod = $this->datasis->dameval($mSQL);
		if(empty($cambiod))$cambiod = 0;
		
		$mSQL = "SELECT 
			IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'EUR' LIMIT 1) IS NULL,
			(SELECT cambio FROM monecam WHERE fecha < '$fecha' AND moneda = 'EUR' ORDER BY fecha DESC LIMIT 1),
			(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'EUR' LIMIT 1)) AS cambio
			FROM monecam
			LIMIT 1
		";
		
		$cambioe = $this->datasis->dameval($mSQL);
		if(empty($cambioe))$cambioe = 0;
		
		$mSQL = "SELECT 
			IF((SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'COP' LIMIT 1) IS NULL,
			(SELECT cambio FROM monecam WHERE fecha < '$fecha' AND moneda = 'COP' ORDER BY fecha DESC LIMIT 1),
			(SELECT cambio FROM monecam WHERE SUBSTRING(fecha, 1, 10)='$fecha' AND moneda = 'COP' LIMIT 1)) AS cambio
			FROM monecam
			LIMIT 1
		";
		
		$cambiop = $this->datasis->dameval($mSQL);
		if(empty($cambiop))$cambiop = 0;
		
		$data['dolar'] = $cambiod;
		$data['euro']  = $cambioe;
		$data['peso']  = $cambiop;
	
		echo json_encode($data);
	}
	
	//******************************************************************
	//Devuelve valores de banco y sprv
	//
	function sprmbancoyprv(){
		$data  			= array();
		$banco 			= $this->input->post('banco');
		$cod_prv		= $this->input->post('cod_prv');
		$rows   		= $this->datasis->damerow("SELECT moneda, percepcion igtfme FROM banc WHERE codbanc='${banco}'");
		$fiscal			= $this->datasis->dameval("SELECT fiscal FROM sprv WHERE proveed = '${cod_prv}'");
		$data['moneda']	= $rows['moneda'];
		$data['igtfme']	= $rows['igtfme'];
		$data['fiscal']	= $fiscal;
		echo json_encode($data);
	}

	//******************************************************************
	//Valida que l NC no este duplicada
	//funcion vieja por si acaso
	/*function bmovncdupli(){
		$data  	 = array();
		$dbbanco = $this->db->escape($this->input->post('banco'));
		$dbnc    = $this->db->escape($this->input->post('nc'));
		$dbtipo  = $this->db->escape($this->input->post('tipo'));
		$cannc   = $this->datasis->dameval("SELECT COUNT(*) FROM bmov WHERE codbanc = ${dbbanco} AND numero = ${dbnc} AND tipo_op = ${dbtipo}");
		$data['cananc'] = $cannc;
		echo json_encode($data);
	}*/

//funcion para validar aqui 
function bmovncdupli(){
	$data  	 = array();
	$dbbanco = $this->db->escape($this->input->post('banco'));
	$dbnc    = $this->db->escape($this->input->post('nc'));
	$dbtipo  = $this->db->escape($this->input->post('tipo'));
	$cannc   = $this->datasis->dameval("SELECT COUNT(*) FROM bmov WHERE codbanc = ${dbbanco} AND numero = ${dbnc} AND tipo_op = ${dbtipo}");
	//cambios para no repetir proxch
	if($cannc>0){
		$mSQL      = "UPDATE banc SET proxch=LPAD(proxch+1,12,'0') WHERE codbanc= ${dbbanco} AND tbanco='CAJ'";
		$this->db->query($mSQL);
	}

	$nuenum   = $this->datasis->dameval("SELECT proxch FROM banc WHERE codbanc = ${dbbanco}");
	$tbanco  = $this->datasis->dameval("SELECT tbanco FROM banc WHERE codbanc = ${dbbanco}");
	$data['cananc'] = $cannc;
	$data['nuenum'] = $nuenum;
	$data['tbanco'] = $tbanco;
	echo json_encode($data);
}
	
	//******************************************************************
	//Devielve tipo de contribuyente del proveedor
	function sprvtipo(){
		$data  	      = array();
		$cod_prv      = $this->input->post('cod_prv');
		$dbfiscal     = $this->datasis->dameval('SELECT fiscal FROM sprv WHERE proveed = '.$this->db->escape($cod_prv));
		$data['tipo'] = $dbfiscal;
		echo json_encode($data);
	}
	
	//******************************************************************
	//Cambia tipo de contribuyente del proveedor
	function sprvtipocambia(){
		$retorno  = array();
		$cod_prv  = $this->input->post('cod_prv');
		$dbfiscal = $this->datasis->dameval('SELECT fiscal FROM sprv WHERE proveed = '.$this->db->escape($cod_prv));
		
		$mSQL	  = 'SELECT COUNT(*) FROM sprvtemp WHERE cod_prv = '.$this->db->escape($cod_prv);
		$existe   = $this->datasis->dameval($mSQL);
		
		if($existe == 0){
			$data	  				= array();
			$data['cod_prv'] 		= $cod_prv;
			$data['contribuyente'] 	= $dbfiscal;
			$this->db->insert('sprvtemp', $data);
		}
		if($dbfiscal == 'E'){
			$nuevo = 'N';
		}else if($dbfiscal =='N'){
			$nuevo = 'S';
		}else{
			$nuevo = 'E';
		}
		$mSQL      = "UPDATE sprv SET fiscal = '$nuevo' WHERE proveed = '$cod_prv'";
		$this->db->query($mSQL);
		
		$retorno['nuevo'] = $nuevo;
		echo json_encode($retorno);
	}

	//******************************************************************
	//Cambia tipo de pago sobre
	function sprvpagocambia(){

		$retorno  = array();
		$cod_prv  = $this->input->post('cod_prv');
		$dbfiscal = $this->datasis->dameval('SELECT fiscal FROM sprv WHERE proveed = '.$this->db->escape($cod_prv));

		if($dbfiscal == 'E'){
			$nuevo = 'N';
		}else{
			$nuevo = 'E';
		}

		$retorno['cod_prv'] = $cod_prv;
		$retorno['sobrepago'] = $nuevo;
		
		$this->db->insert('sprmsobre',$retorno);
		echo json_encode($retorno);
	}
	
	//******************************************************************
	//Devuelve valores de banco
	function sprmbanco(){
		// Array paso json
		$data  = array();
		
		//Valores
		$banco = $this->input->post('banco');
		
		$rows  = $this->datasis->damerow("SELECT moneda, tipocta, proxch, gastoidb  FROM banc WHERE codbanc='$banco'");
		
		if($rows['moneda'] != 'VES'){
			$respuesta = 'S';
		}else{
			$respuesta = 'N';
		}
		
		$tasa = $this->datasis->dameval("SELECT cambio FROM monecam WHERE moneda='USD' ORDER BY fecha DESC LIMIT 1");
		
		$data['respuesta'] = $respuesta;
		$data['moneda']    = $rows['moneda'];
		$data['tipo']      = $rows['tipocta'];
		$data['cheque']    = $rows['proxch'];
		$data['gastoidb']  = $rows['gastoidb'];
		$data['tasa']      = $tasa;
		
		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve remisiones pendientes
	function devremipend(){
		$bandera= $this->input->post('bandera');
		$tipos 	= array('NE','FC','AN');
		if($bandera=='1'){
			$this->rm->select('cod_prv,nombre,tipo_doc,numero,fecha,monto,abonos,id');
			$this->rm->from('sprm');
			$this->rm->where('abonos <','monto', false);
			$this->rm->where_in('tipo_doc', $tipos);
			$this->rm->order_by('fecha', 'DESC');
			$this->rm->limit(50);
		}else{
			$this->rm->select('cod_prv,nombre,tipo_doc,numero,fecha,monto,abonos,id');
			$this->rm->from('sprm');
			$this->rm->where('abonos =','monto', false);
			$this->rm->where_in('tipo_doc', $tipos);
			$this->rm->order_by('fecha', 'DESC');
			$this->rm->limit(50);
		}
		
		$query = $this->rm->get();

		if($query->num_rows()>0){
			$data['rr'] = $query->result();
		}else{
			$data['rr'] = 'N';
		}

		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve remisiones
	function devremi(){
		$data  	= array();
		$proveed= $this->input->post('proveed');
		$fecha 	= $this->input->post('fecha');
		$numero = $this->input->post('numero');
		$bandera= $this->input->post('bandera');
		$tipo	= $this->input->post('tipo');

		if($tipo=='TD')$tipos = array('NE','FC','AN');
		if($tipo!='TD')$tipos = array("$tipo");

		if($bandera=='1'){
			$this->rm->select('cod_prv,nombre,tipo_doc,numero,fecha,monto,abonos,id');
			$this->rm->from('sprm');
			if(!empty($proveed))$this->rm->where('cod_prv', $proveed);
			if(!empty($fecha))$this->rm->where('fecha', $fecha);
			if(!empty($numero))$this->rm->where('numero', $numero);
			$this->rm->where('abonos <','monto', false);
			$this->rm->where_in('tipo_doc', $tipos);
			$this->rm->order_by('fecha', 'DESC');
			$this->rm->limit(50);
		}else{
			$this->rm->select('cod_prv,nombre,tipo_doc,numero,fecha,monto,abonos,id');
			$this->rm->from('sprm');
			if(!empty($proveed))$this->rm->where('cod_prv', $proveed);
			if(!empty($fecha))$this->rm->where('fecha', $fecha);
			if(!empty($numero))$this->rm->where('numero', $numero);
			$this->rm->where('abonos =','monto', false);
			$this->rm->where_in('tipo_doc', $tipos);
			$this->rm->order_by('fecha', 'DESC');
			$this->rm->limit(50);
		}

		$query = $this->rm->get();

		if($query->num_rows()>0){
			$data['rr'] = $query->result();
		}else{
			$data['rr'] = 'N';
		}

		echo json_encode($data);
	}

	//******************************************************************
	//Guarda aplicacion de AN remision
	function saveremian(){
		$data  	= array();
		$banco 	= $this->input->post('banco');
		$tipo 	= $this->input->post('tipo');
		$numero = $this->input->post('numero');
		$benefi = $this->input->post('benefi');
		$id 	= $this->input->post('id');

		//Numeradores
		$transac= $this->datasis->fprox_numeror('ntransaizq');
		$napan	= $this->datasis->fprox_numeror('napan');

		//Llena apan
		$codprv		= $this->datasis->traevalor('RMCODPRV','Codigo de proveedor usado para AN de remision');
		$dbcodprv 	= $this->db->escape($codprv);
		$nombre		= $this->datasis->dameval("SELECT nombre FROM sprv WHERE proveed = ${dbcodprv}");
		$dbid		= $this->db->escape($id);
		$sprm		= $this->datasis->damerowr("SELECT monto,numero,tipo_doc FROM sprm WHERE id=${dbid}");

		$data	= array();
		$data['numero']		= trim($napan);
		$data['fecha']		= date('Y-m-d');
		$data['tipo']		= trim('P');
		$data['clipro']		= trim($codprv);
		$data['nombre']		= trim($nombre);
		$data['monto']		= floatval($sprm['monto']);
		$data['observa1']	= trim('REINTEGRO AN'.$sprm['numero']);
		$data['transac']	= trim($transac);
		$data['usuario']	= $this->session->userdata('usuario');
		$data['fecha']		= date('Y-m-d');
		$data['hora']		= date('H:i:s');
		$data['estampa']	= date('Y-m-d');

		$this->rm->insert('apan',$data);

		//Llena bmov
		$dbbanco = $this->db->escape($banco);

		$data 	= array();
		$data['codbanc']	= trim($banco);
		$data['moneda']		= trim('USD');
		$data['banco']		= trim($this->datasis->damevalr("SELECT para FROM bancizq WHERE id=${dbbanco}"));
		$data['tipo_op']	= trim($tipo);
		$data['numero']		= $data['numero']		= trim($numero);
		$data['fecha']		= date('Y-m-d');
		$data['clipro']		= trim('P');
		$data['codcp']		= trim($codprv);
		$data['nombre']		= trim($nombre);
		$data['monto']		= floatval($sprm['monto']);
		$data['concepto']	= trim('REINTEGRO DE AN');
		$data['transac']	= trim($transac);
		$data['usuario']	= $this->session->userdata('usuario');
		$data['fecha']		= date('Y-m-d');
		$data['hora']		= date('H:i:s');
		$data['estampa']	= date('Y-m-d');

		$this->rm->insert('bmov',$data);

		//Llena itppro
		$data	= array();
		$data['numppro']	= trim($sprm['numero']);
		$data['tipoppro']	= trim('AN');
		$data['cod_prv']	= trim($codprv);
		$data['tipo_doc']	= trim($banco);
		$data['numero']		= trim('DE'.$numero);
		$data['fecha']		= date('Y-m-d');
		$data['monto']		= floatval($sprm['monto']);
		$data['abono']		= floatval($sprm['monto']);
		$data['transac']	= trim($transac);
		$data['usuario']	= $this->session->userdata('usuario');
		$data['fecha']		= date('Y-m-d');
		$data['hora']		= date('H:i:s');
		$data['estampa']	= date('Y-m-d');

		$this->rm->insert('itppro',$data);

		$data	= array();
		$data['numppro']	= trim($sprm['numero']);
		$data['tipoppro']	= trim('AN');
		$data['cod_prv']	= trim($codprv);
		$data['tipo_doc']	= trim('AN');
		$data['numero']		= trim($sprm['numero']);
		$data['fecha']		= date('Y-m-d');
		$data['monto']		= floatval($sprm['monto']);
		$data['abono']		= floatval($sprm['monto']);
		$data['transac']	= trim($transac);
		$data['usuario']	= $this->session->userdata('usuario');
		$data['fecha']		= date('Y-m-d');
		$data['hora']		= date('H:i:s');
		$data['estampa']	= date('Y-m-d');

		$this->rm->insert('itppro',$data);

		//Salda el AN
		$nran = trim($sprm['numero']);
		$monto= floatval($sprm['monto']);
		$this->rm->set('abonos', $monto);
		$this->rm->where('numero', $nran);
		$this->rm->where('tipo_doc', 'AN');
		$this->rm->update('sprm');

		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve remisiones para abonar
	//
	function devabona(){
		$data  	= array();
		$id		= $this->input->post('id');
		$prv	= $this->input->post('prv');
		$tipos 	= array('NE','FC','AN');

		$this->rm->select('tipo_doc,numero,fecha,monto,abonos,monto-abonos saldo,id,DATEDIFF(NOW(), fecha) dias', false);
		$this->rm->from('sprm');
		$this->rm->where('cod_prv', $prv);
		//$this->rm->where('abonos <','monto', false);
		$this->rm->where_in('tipo_doc', $tipos);
		$this->rm->order_by('fecha', 'ASC');

		$query = $this->rm->get();

		if($query->num_rows()>0){
			$data['rr'] = $query->result();

			//Verifica si es AN
			foreach($query->result() as $row){
				if($row->tipo_doc=='AN'){
					$mt = floatval($row->monto);
					$ab = floatval($row->abonos);
					
					if($mt==$ab){
						//Busca relacion
						$dbnro 	= $this->db->escape($row->numero);
						$sql 	= $this->rm->query("SELECT * FROM itppro WHERE numppro=${dbnro}");
						$data['rela'] = $sql->result();
					}
				}
			}
		}else{
			$data['rr'] = 'N';
		}

		//Banco izq
		$this->rm->select('para,id');
		$this->rm->from('bancizq');
		$this->rm->order_by('para', 'ASC');
		$sql = $this->rm->get();
		$data['bc'] = $sql->result();

		//Codigo proveedor para AN
		if($this->datasis->traevalor('RMCODPRV','Codigo de proveedor usado para AN de remision')){
			$data['codprvan'] = 'S';
			//Valida que proveedor exista
			$codprv		= $this->datasis->traevalor('RMCODPRV','Codigo de proveedor usado para AN de remision');
			$dbcodprv 	= $this->db->escape($codprv);
			$mSQL 		= "SELECT COUNT(*) FROM sprv WHERE proveed = ${dbcodprv}";
			$sql 		= floatval($this->datasis->dameval($mSQL));
			if($sql==0){
				$data['prvexiste'] 	= 'N';
			}else{
				$data['prvexiste'] 	= 'S';
				$data['codprv']		= trim($codprv);
				$data['nombre']		= trim($this->datasis->dameval("SELECT nombre FROM sprv WHERE proveed = ${dbcodprv}"));
			}
		}else{
			$data['codprvan'] = 'N';
		}

		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve saldo remision
	function devsaldo(){
		$data  	= array();
		$id		= $this->input->post('id');
		$dbid	= $this->db->escape($id);

		$mSQL = "SELECT monto-abonos saldo FROM sprm WHERE id = ${dbid}";
		$data['saldo'] = floatval($this->datasis->damevalr($mSQL));

		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve datos para forma de pago remision
	function getfp(){
		$data = array();

		//Tardejta
		$this->db->select('tipo,nombre');
		$this->db->from('tarjeta');
		$this->db->where('activo', 'S');
		$this->db->order_by('tipo', 'ASC');
		$sql = $this->db->get();
		$data['fp'] = $sql->result();

		//Banco izq
		$this->rm->select('para,id');
		$this->rm->from('bancizq');
		$this->rm->order_by('para', 'ASC');
		$sql = $this->rm->get();
		$data['bc'] = $sql->result();

		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve moneda de tarjeta
	//
	function getmoneda(){
		$data 	= array();
		$tipo 	= $this->input->post('tipo');
		$dbtipo	= $this->db->escape($tipo);

		$mSQL = "SELECT moneda FROM tarjeta WHERE tipo = ${dbtipo}";
		$mone = $this->datasis->dameval($mSQL);
		if(empty($mone)){
			$data['mone'] = 'VES';
		}else{
			$data['mone'] = $mone;
		}

		echo json_encode($data);
	}

	//******************************************************************
	//Guarda en remision
	function saveremi(){
		$data 	= array();
		$data['msj'] = 'A';
		$fp 	= $this->input->post('fp');
		$doc 	= $this->input->post('doc');
		$tasad 	= floatval($this->input->post('tasad'));

		//Validacion
		if(empty($fp)){
			$data['msj'] = 'Formas de pago vacias';
		}elseif(empty($doc)){
			$data['msj'] = 'Documentos vacios';
		}else{
			//Numeradores
			$transac= $this->datasis->fprox_numeror('ntransaizq');
			$numab	= $this->datasis->fprox_numeror('nabcliizq');

			//Recorre documentos para obtener algunos datos
			$i 		= 0;
			$paga 	= 'PAGA: ';
			foreach($doc as $docrow){
				if($i==0){
					$dbid 	= $this->db->escape($docrow['id']);
					$sprmrow= $this->datasis->damerowr("SELECT cod_prv,nombre FROM sprm WHERE id=${dbid}");
				}

				$paga .= $docrow['numero'].', ';

				$i++;
			}
				
			//Recorre formas de pago
			foreach($fp as $fprow){
				//Ubica datos del banco
				$dbbanco= $this->db->escape($fprow['banco']);
				$mSQL = "SELECT para,id,LPAD(ROUND(CAST(proxche AS INT)+1),12,'0') proxche 
				FROM bancizq
				WHERE id = ${dbbanco}";
				$bancrow = $this->datasis->damerowr($mSQL);

				//Guarda en bmov
				$itbmov 			= array();
				$itbmov['codbanc']	= trim($bancrow['id']);
				$itbmov['moneda']	= trim($fprow['mone']);
				$itbmov['banco']	= trim($bancrow['para']);
				$itbmov['tipo_op']	= trim('ND');
				$itbmov['numero']	= trim($bancrow['proxche']);
				$itbmov['fecha']	= date('Y-m-d');
				$itbmov['clipro']	= trim('P');
				$itbmov['codcp']	= trim($sprmrow['cod_prv']);
				$itbmov['nombre']	= trim($sprmrow['nombre']);
				$itbmov['monto']	= floatval($fprow['montob']/$tasad);
				$itbmov['concepto']	= trim($paga);
				$itbmov['benefi']	= trim($sprmrow['nombre']);
				$itbmov['transac']	= trim($transac);
				$itbmov['usuario']	= $this->session->userdata('usuario');
				$itbmov['fecha']	= date('Y-m-d');
				$itbmov['hora']		= date('H:i:s');
				$itbmov['estampa']	= date('Y-m-d');
				$itbmov['anulado']	= trim('N');

				$this->rm->insert('bmov',$itbmov);

				//Actualiza proxche
				$this->rm->set('proxche', $bancrow['proxche']);
				$this->rm->where('id', $bancrow['id']);
				$this->rm->update('bancizq');
			}

			//Recorre documentos
			foreach($doc as $docrow){
				$dbid 	= $this->db->escape($docrow['id']);
				$montdoc= floatval($this->datasis->damevalr("SELECT monto FROM sprm WHERE id = ${dbid}"));
				
				//Guarda en itppro
				$itppro = array();
				$itppro['numppro'] 	= trim($numab);
				$itppro['tipoppro']	= trim('AB');
				$itppro['cod_prv']	= trim($sprmrow['cod_prv']);
				$itppro['tipo_doc']	= trim($docrow['tipo']);
				$itppro['numero']	= trim($docrow['numero']);
				$itppro['fecha']	= trim($docrow['fecha']);
				$itppro['monto']	= $montdoc;
				$itppro['abono']	= floatval($docrow['abono']);
				$itppro['transac']	= trim($transac);
				$itppro['usuario']	= $this->session->userdata('usuario');
				$itppro['fecha']	= date('Y-m-d');
				$itppro['hora']		= date('H:i:s');
				$itppro['estampa']	= date('Y-m-d');

				$this->rm->insert('itppro',$itppro);
			}

			//Crea AB en sprm
			$dbtransac = $this->db->escape($transac);
			$mSQL = "SELECT numppro,cod_prv,SUM(abono) abono
			FROM itppro
			WHERE transac = ${dbtransac}";
			$rows = $this->datasis->damerowr($mSQL);

			$dbcodprv = $this->db->escape($rows['cod_prv']);
			
			$itsprm = array();
			$itsprm['cod_prv']	= trim($rows['cod_prv']);
			$itsprm['nombre']	= trim($this->datasis->dameval("SELECT nombre FROM sprv WHERE proveed = ${dbcodprv}"));
			$itsprm['tipo_doc']	= trim('AB');
			$itsprm['numero']	= trim($numab);
			$itsprm['fecha']	= date('Y-m-d');
			$itsprm['monto']	= floatval($rows['abono']);
			$itsprm['impuesto']	= floatval(0);
			$itsprm['abonos']	= floatval($rows['abono']);
			$itsprm['observa1']	= trim($paga);
			$itsprm['transac']	= trim($transac);
			$itsprm['usuario']	= $this->session->userdata('usuario');
			$itsprm['fecha']	= date('Y-m-d');
			$itsprm['hora']		= date('H:i:s');
			$itsprm['estampa']	= date('Y-m-d');

			$this->rm->insert('sprm',$itsprm);

			//Recorre documentos
			foreach($doc as $docrow){
				//Prepara variables
				$abono 	= floatval($docrow['abono']);
				$codprv	= trim($sprmrow['cod_prv']);
				$numero	= trim($docrow['numero']);
				$tipo	= trim($docrow['tipo']);

				//Abona los documentos en sprm
				$this->rm->set('abonos', $abono);
				$this->rm->where('cod_prv', $codprv);
				$this->rm->where('numero', $numero);
				$this->rm->where('tipo_doc', $tipo);
				$this->rm->update('sprm');
			}
		}

		echo json_encode($data);
	}

	//******************************************************************
	//Devuelve relacion del documento
	//
	function damerelacion(){
		$data 	= array();
		$data['msj'] = 'A';
		$id 	= $this->input->post('id');

		//Obtiene datos del documento
		$dbid 	= $this->db->escape($id);
		$mSQL	= "SELECT cod_prv,tipo_doc,numero FROM sprm WHERE id = $dbid";
		$sprmrow= $this->datasis->damerowr($mSQL);

		//Obtiene nro de transac
		$dbcodprv 	= $this->db->escape($sprmrow['cod_prv']);
		$dbtipodoc	= $this->db->escape($sprmrow['tipo_doc']);
		$dbnumero	= $this->db->escape($sprmrow['numero']);
		$mSLQ		= "SELECT transac FROM itppro WHERE numero=${dbnumero} AND cod_prv=$dbcodprv AND tipo_doc=${dbtipodoc}";
		$transac	= $this->datasis->damevalr($mSLQ);

		if(empty($transac))$data['msj'] = 'B';

		//Busca en bmov
		$this->rm->select('codbanc,moneda,banco,tipo_op,numero,fecha,monto');
		$this->rm->from('bmov');
		$this->rm->where('transac', $transac);
		$sql = $this->rm->get();

		if($sql->num_rows()>0){
			$data['bmov'] = $sql->result();
		}else{
			$data['bmov'] = 'N';
		}

		//Busca en itppro
		$this->rm->select('numppro,tipoppro,tipo_doc,numero,fecha,monto,abono');
		$this->rm->from('itppro');
		$this->rm->where('transac', $transac);
		$sql = $this->rm->get();

		if($sql->num_rows()>0){
			$data['itppro'] = $sql->result();
		}else{
			$data['itppro'] = 'N';
		}

		//Busca en sprm
		$this->rm->select('tipo_doc,numero,fecha,monto,abonos,id');
		$this->rm->from('sprm');
		$this->rm->where('transac', $transac);
		$sql = $this->rm->get();

		if($sql->num_rows()>0){
			$data['sprm'] = $sql->result();
		}else{
			$data['sprm'] = 'N';
		}

		echo json_encode($data);
	}

	//******************************************************************
	// Anula AB remision
	function anulaab(){
		$data = array();
		$data['msj'] = 'A';
		$id = $this->input->post('id');
		$dbid = $this->db->escape($id);

		//Validacion
		$existe = floatval($this->datasis->damevalr("SELECT COUNT(*) FROM sprm WHERE id = ${dbid}"));
		if($existe==0){
			$data['msj'] = 'Ocurrio un error interno, contacte soporte';
		}else{
			$rows 	= $this->datasis->damerowr("SELECT abonos,transac FROM sprm WHERE id = ${dbid}");
			$abono	= floatval($rows['abonos']);
			$transac= trim($rows['transac']); 
			if($abono<=0){
				$data['msj'] = 'Ocurrio un error interno, contacte soporte';
			}else{
				//Busca en itppro
				$dbtransac  = $this->db->escape($transac);
				$sql		= $this->rm->query("SELECT cod_prv,tipo_doc,numero,abono FROM itppro WHERE transac = ${dbtransac}");
				if($sql->num_rows()>0){
					foreach($sql->result() as $row){
						$cod_prv 	= trim($row->cod_prv);
						$tipo_doc	= trim($row->tipo_doc);
						$numero		= trim($row->numero);
						$abonoo		= floatval($row->abono);
						$dbcod_prv	= $this->db->escape($cod_prv);
						$dbnumero	= $this->db->escape($numero);
						$dbtipo_doc	= $this->db->escape($tipo_doc);

						//Devuelve saldos
						$mSQL = "UPDATE sprm SET abonos=abonos-$abonoo WHERE numero=$dbnumero AND cod_prv=$dbcod_prv AND tipo_doc=${dbtipo_doc}";
						$this->rm->query($mSQL);
					}

					//Elimina itppro
					$this->rm->where('transac', $transac);
					$this->rm->delete('itppro');

					//Elimina bmov
					$this->rm->where('transac', $transac);
					$this->rm->delete('bmov');

					//Elimina AB
					$this->rm->where('id', $id);
					$this->rm->delete('sprm');
				}else{
					$data['msj'] = 'Ocurrio un error interno, contacte soporte';
				}
			}
		}
		echo json_encode($data);
	}

	//******************************************************************
	// Devuelve campo medioe de tarjeta
	function tarjetamedio(){
		$data 	= array();
		$tipo 	= $this->input->post('fptip');
		$dbtipo	= $this->db->escape($tipo);
		$mSQL	= 'SELECT medioe FROM tarjeta WHERE tipo='.$dbtipo;
		$medioe = $this->datasis->dameval($mSQL);
		$data['medioe'] = $medioe;
		echo json_encode($data);
	}

	//******************************************************************
	function instalar(){
		$this->datasis->creaentmenus( 'SPRMOTR', 'mabonos', 'Modificar Abono', 'Modificar Abono' );

		//Campos Dolares Itppro
		$campos = $this->db->list_fields('itppro');
		if(!in_array('montod',  $campos)) $this->db->query('ALTER TABLE itppro ADD COLUMN montod  DECIMAL(19,4) NULL DEFAULT "0.00"');
		if(!in_array('cambiod', $campos)) $this->db->query('ALTER TABLE itppro ADD COLUMN cambiod DECIMAL(19,4) NULL DEFAULT "0.00"');
		if(!in_array('riva',    $campos)) $this->db->query('ALTER TABLE itppro ADD COLUMN riva    VARCHAR(1)    NULL DEFAULT ""');
		//

		$campos = $this->db->list_fields('gser');
		if(!in_array('mdivisa',$campos)){
		$this->db->simple_query('ALTER TABLE gser ADD COLUMN `mdivisa` DECIMAL(17,2) NOT NULL DEFAULT "0.00"');
		}
		if(!in_array('cdolar',$campos)){
			$this->db->simple_query("ALTER TABLE gser ADD COLUMN `cdolar` DECIMAL(17,2) NOT NULL DEFAULT '0.00'");
		}
		
		$campos=$this->db->list_fields('bmov');
		if(!in_array('mdivisa',$campos)){
			$this->db->simple_query("ALTER TABLE bmov ADD COLUMN `mdivisa` DECIMAL(17,2) NOT NULL DEFAULT '0.00'");
		}
		if(!in_array('igtfp',$campos)){
			$this->db->simple_query("ALTER TABLE bmov ADD COLUMN `igtfp` DECIMAL(17,2) NOT NULL DEFAULT '0.00'");
		}
		if(!in_array('montoprv',$campos)){
			$this->db->simple_query("ALTER TABLE bmov ADD COLUMN `montoprv` DECIMAL(17,2) NOT NULL DEFAULT '0.00'");
		}
		
		$campos=$this->db->list_fields('sprm');
		if(!in_array('tasadolar',$campos)){
			$this->db->simple_query("ALTER TABLE sprm ADD COLUMN `tasadolar` DECIMAL(17,6) NOT NULL DEFAULT '0.00'");
		}
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE sprm DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE sprm ADD UNIQUE INDEX `unico` (cod_prv, tipo_doc, numero, fecha)');
			$this->db->simple_query('ALTER TABLE sprm ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}
		
		if(!in_array('igtf',$campos)){
			$this->db->simple_query("ALTER TABLE sprm ADD COLUMN `igtf` DECIMAL(17,2) NOT NULL DEFAULT '0.00'");
		}
		
		if(!in_array('igtfp',$campos)){
			$this->db->simple_query("ALTER TABLE sprm ADD COLUMN `igtfp` DECIMAL(17,2) NOT NULL DEFAULT '0.00'");
		}

		if(!in_array('mdivisa',$campos)){
			$this->db->simple_query("ALTER TABLE sprm ADD COLUMN `mdivisa` DECIMAL(17,2) NOT NULL DEFAULT '0.00'");
		}
		
		if(!in_array('tbanco',$campos)){
			$this->db->simple_query('ALTER TABLE sprm ADD COLUMN `tbanco` CHAR(3)');
		}
		
		if(!in_array('moneda',$campos)){
			$this->db->simple_query('ALTER TABLE sprm ADD COLUMN `moneda` CHAR(3)');
		}

		if(!in_array('preabono',$campos)){
			$this->db->simple_query('ALTER TABLE sprm ADD preabono DECIMAL(17,2) NULL DEFAULT 0');
		}

		if(!in_array('preppago',$campos)){
			$this->db->simple_query('ALTER TABLE sprm ADD preppago DECIMAL(17,2) NULL DEFAULT 0');
		}

		if(!in_array('reduiva' ,$campos)){
			$this->db->query("ALTER TABLE sprm ADD COLUMN reduiva  DECIMAL(10,2) NULL DEFAULT '0.00'");
		}

		if(!in_array('rebamonto',$campos)){
			$this->db->query("ALTER TABLE sprm ADD COLUMN rebamonto DECIMAL(17,2) NULL DEFAULT '0.00' AFTER `reduiva");
		}

		if(!in_array('noabonable',$campos)){
			$mSQL="ALTER TABLE sprm ADD COLUMN noabonable DECIMAL(17,2) NULL DEFAULT '0' COMMENT 'Monto no abonable' AFTER `id`";
			$this->db->simple_query($mSQL);
		}

		$itcampos=$this->db->list_fields('itppro');
		if(!in_array('id',$itcampos)){
			$mSQL="ALTER TABLE `itppro` ADD COLUMN `id` INT(11) NOT NULL AUTO_INCREMENT AFTER `reteiva`, ADD PRIMARY KEY (`id`)";
			$this->db->simple_query($mSQL);
		}

		if(!in_array('modificado',$itcampos)){
			$mSQL="ALTER TABLE `itppro` ADD COLUMN `modificado` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `id`, ADD INDEX `modificado` (`modificado`)";
			$this->db->simple_query($mSQL);
		}

		
		if(!$this->db->table_exists('sprvtemp')){
			$mSQL = '
			CREATE TABLE sprvtemp (
				cod_prv       CHAR(5) NOT NULL DEFAULT "",
				contribuyente CHAR(1) NOT NULL DEFAULT "",
				id            INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (id)
			)
			COMMENT="Tabla temporal proveedores"
			ENGINE=MyISAM
			';
			$this->db->query($mSQL);
		}
		
		$mSQL = '
			SELECT COUNT(*) 
			FROM tmenus 
			WHERE modulo = "SPRMOTR" AND proteo = "remision"';
		$existe	= floatval($this->datasis->dameval($mSQL));
		if($existe==0){
			$mSQL = '
				INSERT INTO tmenus (modulo,secu,titulo,mensaje,proteo)
				VALUES ("SPRMOTR",0,"Remision","Remision","remision")';
			$this->db->query($mSQL);
		}
	}

/*
DEVOLUCIONES
========================================================================
Al hacer una devolucion si la factura a aplicar esta pendiente cargar automaticamente
La retencion debe advertir si tiene 15 dias colocarla por defecto sino colocar 0

Cuando reversa la devolucion se joden los saldos de la FC
En itppro no borra la transaccion reversada

NOTA DE CREDITO
========================================================================
La ND por dev de reiva no la carga al saldo


*/

}
