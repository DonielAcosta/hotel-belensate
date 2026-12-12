<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Smov extends Controller {
	var $mModulo = 'SMOV';
	var $titp    = 'Movimiento de Clientes';
	var $tits    = 'Movimiento de Clientes';
	var $url     = 'finanzas/smov/';
	var $_url    = '';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_id('525',1);
		$this->genesal=true;
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'525','titulo'=>'Movimiento de Clientes','mensaje'=>'Movimiento de Clientes','panel'=>'CLIENTES','ejecutar'=>'finanzas/smov','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>1050,'alto'=>700));
		$this->datasis->modintramenu( 1050, 700, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	//Layout en la Ventana
	//
	function jqdatag(){
		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		$readyLayout = $grid->readyLayout2( 212, 140, $param['grids'][0]['gridname']);

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'bimpri','img'=>'assets/default/images/print.png', 'alt' => 'Formato PDF', 'label'=>'Imprimir Doc.'  ));

		if($this->datasis->sidapuede('SMOV','INCLUIR%')){
			$grid->wbotonadd(array('id'=>'cobro' ,    'img'=>'images/dinero.png', 'alt' => 'Cobro a cliente', 'label'=>'Cobro a Cliente'));

			//Separa boton de cobranza de N.E.
			//$grid->wbotonadd(array('id'=>'cobrone' ,  'img'=>'images/snte.png',   'alt' => 'Cobro de N.E.',   'label'=>'Cobro de N.E.'));

			if ($this->datasis->traevalor('SMOVAJUSTE','(S/N) Para mostrar el boton de nota de ajuste')=='S')
				$grid->wbotonadd(array('id'=>'fajuste',   'img'=>'images/repara.png', 'alt' => 'Nota de Ajuste',  'label'=>'Nota de Ajuste' ));
/*			
			$grid->wbotonadd(array('id'=>'fnduna',   'img'=>'images/engrana.png', 'alt' => 'Convertir ND Fiscal', 'label'=>'Convertir ND Fiscal' ));
			$grid->wbotonadd(array('id'=>'frecibo',  'img'=>'images/engrana.png', 'alt' => 'Agrupar ND Fiscal',   'label'=>'Agrupar ND Fiscal' ));
			$grid->wbotonadd(array('id'=>'fantiand', 'img'=>'images/engrana.png', 'alt' => 'Anticipos a ND Fiscal',   'label'=>'Anticipos a ND' ));
			$grid->wbotonadd(array('id'=>'fndcredi', 'img'=>'images/engrana.png', 'alt' => 'ND a Abono',   'label'=>'ND a Abonos' ));
*/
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
			array('id'=>'fedita'  ,   'title'=>'Agregar Registro'),
			array('id'=>'fsclisel',   'title'=>'Seleccionar cliente'),
			array('id'=>'fscliselne', 'title'=>'Seleccionar cliente'),
			array('id'=>'fborra'  ,   'title'=>'Eliminar Registro')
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

/*		
		// Para cobro de N.E.
		$bodyscript .= '
		function selscli() {
			$.post("'.site_url($this->url.'selscline/').'/"+id,
				function(data){
					$("#fscliselne").html(data);
					$("#fscliselne").dialog( "open" );
				}
			);
		};';
*/

		// Imprime comprobante de IGTF
		$bodyscript .= '
		function impigtf(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var tipodoc = ret.tipo_doc;
				var nnumero = ret.numero.substr(0,1);
				if((tipodoc=="NC" || tipodoc=="ND") && nnumero=="A"){
					$.prompt("<h1>Las notas de ajuste no se pueden imprimir</h1>");
				}else{
					'.$this->datasis->jwinopen(site_url('formatos/ver/CCLIGTF')."/'+id").';
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Movimiento</h1>");
			}
		};
		';


		$bodyscript .= '$(function() { ';

		$bodyscript .= '
		$("#bimpri").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var tipodoc = ret.tipo_doc;
				var nnumero = ret.numero.substr(0,1);
				if((tipodoc=="NC" || tipodoc=="ND") && nnumero=="A"){
					$.prompt("<h1>Las notas de ajuste no se pueden imprimir</h1>");
				}else{
					window.open(\''.site_url($this->url.'smovprint').'/\'+id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
				}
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

		$mfecha = date('Y-m-d');

		// Movimiento de Ajuste
		$bodyscript .= '
		$("#fajuste1").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				$.prompt("<h1>Generar Ajuste:</h1><br/><center><table><tr><td>Cliente:</td><td>"+ret.cod_cli+"</td></tr><tr><td>Nombre: </td><td>"+ret.nombre+"</td></tr><tr><td>Tipo:</td><td><select id=\'mtipo\' name=\'mtipo\'><option value=\'NC\'>Nota de Cr&eacute;dito</option><option value=\'ND\'>Nota de D&eacute;bito</option></select></td></tr><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.dbdate_to_human($mfecha).'\' size=\'10\' /></td></tr><tr><td>Monto:</td><td><input class=\'inputnum\' type=\'text\' id=\'mmonto\' name=\'mmonto\' value=\'0.00\' size=\'12\' autocomplete=\'off\' /></td></tr></table></center>",
				{
					buttons: { Guardar: 1, Cancelar: false },
					submit: function(e,v,m,f){
						if(v == 1){
							$.post(\''.site_url($this->url.'fajuste').'/\'+id, { fecha:f.mfecha, monto:f.mmonto, abonado:0, tipo_doc:f.mtipo }).done(function(data){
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
					},
					loaded: function (){
						$("#mmonto").numeric(".");
					}
				});
				$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
			}else{
				$.prompt("<h1>Seleccione un Movimiento con el cliente a ajustar</h1>");
			}
		});';

		$tipo = $this->datasis->llenaopsel(array('D'=>'Documento','C'=>'Cliente'), true, 'mtipo','width:200px;','Tipo');
		$tipo = str_replace('"',"'",$tipo);

		// Generar ND fiscal
		$bodyscript .= '
		$("#frecibo").click(function(){
			var id    = $("#newapi'.$grid0.'").jqGrid("getGridParam","selrow");
			var manda = "";
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid("getRowData",id);
				if ( ret.tipo_doc=="ND" && ret.numero.substring(0,1)=="A" ){
					manda = "<h1>Generar ND fiscal:</h1><br/><center><table><tr><td>Cliente:</td><td>"+ret.cod_cli+"</td></tr><tr><td>Nombre: </td><td>"+ret.nombre+"</td></tr><tr><td>Numero: </td><td>"+ret.tipo_doc+"-"+ret.numero+"</td></tr><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.date('d/m/Y').'\' size=\'10\' /></td></tr></table></center>";
				} else {
					alert("Debe seleccionar una Nota de Debito cuyo numero empiece por la letra A");
					return;
				}
			} else {
				manda = "<h1>Agrupar Recibos en ND fiscal:</h1><br/><center><table><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.dbdate_to_human($mfecha).'\' size=\'10\' /></td></tr><tr><td>Agrupar por: </td><td>'.$tipo.'</td></tr></table></center>";
				id = 0;
			}
			$.prompt(manda,
			{
				buttons: { Agrupar: 1, Cancelar: false },
				submit: function(e,v,m,f){
					if(v == 1){
						$.blockUI({message: "<h1>Calculando Saldos.....</h1><img  src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
						$.post(\''.site_url($this->url.'frecibo').'/\'+id, { "fecha":f.mfecha, "id":id, "tipo":f.mtipo }).done(function(data){
							try{
								var json = JSON.parse(data);
								$.unblockUI();
								if(json.status == "A"){
									apprise(json.msj);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}else{
									apprise(json.msj);
								}
							}catch(e){
								$.unblockUI();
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


		$bodyscript .= '
		$("#fndcredi").click(function(){
			var id    = $("#newapi'.$grid0.'").jqGrid("getGridParam","selrow");
			var manda = "";
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid("getRowData",id);
				if ( ret.tipo_doc=="AB"){
					manda = "<h1>Generar ND por diferencia en cambio:</h1><br/><center><table><tr><td>Cliente:</td><td>"+ret.cod_cli+"</td></tr><tr><td>Nombre: </td><td>"+ret.nombre+"</td></tr><tr><td>Numero: </td><td>"+ret.tipo_doc+"-"+ret.numero+"</td></tr></table></center>";
				} else {
					alert("Debe seleccionar un Abono ");
					return;
				}
			} else {
				manda = "<h1>Agrupar Recibos en ND fiscal:</h1><br/><center><table><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.dbdate_to_human($mfecha).'\' size=\'10\' /></td></tr><tr><td>Agrupar por: </td><td>'.$tipo.'</td></tr></table></center>";
				id = 0;
				return;
			}
			$.prompt(manda,
			{
				buttons: { Aceptar: 1, Cancelar: false },
				submit: function(e,v,m,f){
					if(v == 1){
						$.blockUI({message: "<h1>Calculando Saldos.....</h1><img  src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
						$.post(\''.site_url($this->url.'creandab').'/\'+id).done(function(data){
							try{
								var json = JSON.parse(data);
								$.unblockUI();
								if(json.status == "A"){
									apprise(json.msj);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}else{
									apprise(json.msj);
								}
							}catch(e){
								$.unblockUI();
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


		// Convierte anticipos de diferencia cambiaria a ND
		$bodyscript .= '
		$("#fantiand").click(function(){
			var id    = $("#newapi'.$grid0.'").jqGrid("getGridParam","selrow");
			var manda = "";
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid("getRowData",id);
				if ( ret.tipo_doc=="AN" && ret.numero.substring(0,1)=="A" && ret.abonos==0 ){
					manda = "<h1>Generar ND fiscal por diferencia en cambio:</h1><br/><center><table><tr><td>Cliente:</td><td>"+ret.cod_cli+"</td></tr><tr><td>Nombre: </td><td>"+ret.nombre+"</td></tr><tr><td>Numero: </td><td>"+ret.tipo_doc+"-"+ret.numero+"</td></tr><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.date('d/m/Y').'\' size=\'10\' /></td></tr></table></center>";
				} else {
					alert("Debe seleccionar un Anticipo cuyo numero empiece por la letra A");
					return;
				}
			} else {
				manda = "<h1>Agrupar anticipos de diferecia en cambo a ND fiscal:</h1><br/><center><table><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.dbdate_to_human($mfecha).'\' size=\'10\' /></td></tr></table></center>";
				id = 0;
			}
			$.prompt(manda,
			{
				buttons: { Convertir: 1, Cancelar: false },
				submit: function(e,v,m,f){
					if(v == 1){
						$.blockUI({message: "<h1>Calculando Saldos.....</h1><img  src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
						$.post(\''.site_url($this->url.'anticipoxnd').'/\'+id, { "fecha":f.mfecha, "id":id }).done(function(data){
							try{
								var json = JSON.parse(data);
								$.unblockUI();
								if(json.status == "A"){
									apprise(json.msj);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}else{
									apprise(json.msj);
								}
							}catch(e){
								$.unblockUI();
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


		$bodyscript .= '
		$("#fnduna").click(function(){
			var id    = $("#newapi'.$grid0.'").jqGrid("getGridParam","selrow");
			var manda = "";
			if(id){
				var ret = $("#newapi'.$grid0.'").jqGrid("getRowData",id);
				if ( ret.tipo_doc=="ND" && ret.numero.substring(0,1)=="A" ){
					manda = "<h1>Convertir a ND fiscal:</h1><br/><center><table><tr><td>Cliente:</td><td>"+ret.cod_cli+"</td></tr><tr><td>Nombre: </td><td>"+ret.nombre+"</td></tr><tr><td>Numero: </td><td>"+ret.tipo_doc+"-"+ret.numero+"</td></tr><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.date('d/m/Y').'\' size=\'10\' /></td></tr></table></center>";
				} else {
					alert("Debe seleccionar una Nota de Debito cuyo numero empiece por la letra A");
					return;
				}
			} else {
				manda = "<h1>Agrupar Anticipos en ND fiscal:</h1><br/><center><table><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.dbdate_to_human($mfecha).'\' size=\'10\' /></td></tr><tr><td>Agrupar por: </td><td>'.$tipo.'</td></tr></table></center>";
				id = 0;
			}

			$.prompt(manda,
			{
				buttons: { Convertir: 1, Cancelar: false },
				submit: function(e,v,m,f){
					if(v == 1){
						$.blockUI({message: "<h1>Calculando Saldos.....</h1><img  src=\''.base_url().'images/doggydig.gif\' width=\'131px\' height=\'79px\'  /> "});
						$.post(\''.site_url($this->url.'reciboxnd').'\', { "fecha":f.mfecha, "id":id, "tipo":f.mtipo }).done(function(data){
							try{
								var json = JSON.parse(data);
								$.unblockUI();
								if(json.status == "A"){
									apprise(json.msj);
									$("#newapi'.$grid0.'").trigger("reloadGrid");
								}else{
									apprise(json.msj);
								}
							}catch(e){
								$.unblockUI();
								apprise(json.msj);
							}
						});
					}
				},
				loaded: function (){
					$("#mmonto").numeric(".");
				}
			});
		});';


		// Cambia cliente de factura pendiente a credito
		$bodyscript .= '
		$("#fajuste").click( function(){
			var id = $("newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
				var ret = $("newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Generar Ajuste:</h1><br/><center><table><tr><td>Cliente:</td><td><div id=\'tono\'><input type=\'text\' name=\'mcliente\' value=\'\' id=\'mcliente\' class=\'input\' size=\'20\' autocomplete=\'off\' /></td></tr><tr><td>Nombre: </td><td><div id=\'mnombrec\'></div></td></tr><tr><td>Tipo:</td><td><select id=\'mtipo\' name=\'mtipo\'><option value=\'NC\'>Nota de Cr&eacute;dito</option><option value=\'ND\'>Nota de D&eacute;bito</option></select></td></tr><tr><td>Fecha:</td><td><input class=\'input\' type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.dbdate_to_human($mfecha).'\' size=\'10\' /></td></tr><tr><td>Monto:</td><td><input class=\'inputnum\' type=\'text\' id=\'mmonto\' name=\'mmonto\' value=\'0.00\' size=\'12\' autocomplete=\'off\' /></td></tr></table></center>",{
					buttons: { Aplicar: true, Cancelar: false },
					position: { width: 450, arrow: \'lm\' },
					submit: function(e,v,m,f){
						if (v) {
							$.post(\''.site_url($this->url.'fajuste').'\', { cliente:f.mcliente, fecha:f.mfecha, monto:f.mmonto, abonado:0, tipo_doc:f.mtipo }).done(function(data){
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
		
		//Cobro de N.E.
		$bodyscript .= '
		$("#cobrone").click( function(){
			$.post("'.site_url($this->url.'selscline/').'",
				function(data){
					$("#fscliselne").html(data);
					$("#fscliselne").dialog("open");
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
			
		//Para cobro de N.E.
		$bodyscript .= '
			$("#fscliselne").dialog({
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

							$.post("'.site_url($this->url.'ccline').'"+"/"+$("#id_scli").val()+"/create", ddata, function(data) {
								$("#fedita").html(data);
								$("#fedita").dialog("open");
								$("#fscliselne").html("");
								$("#fscliselne").dialog("close");
							});
						}else{
							apprise("<b>Debe seleccionar un cliente primero.</b>");
						}
					},
					Cancel: function() {
						$("#fcobroser").html("");
						$("#fscliselne").dialog( "close" );
					}
				},
				close: function() {
					$("#fscliselne").html("");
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
		
		//**************************************************************
		//Coloca orden en al grid
		//
		$snteorden = $this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
		if($snteorden=='S'){
			$grid->addField('orden');
			$grid->label('Orden');
			$grid->params(array(
				'search'        => 'true',
				'editable'      => 'false',
				'width'         => 70,
				'edittype'      => "'text'",
		));
		}
		//
		//**************************************************************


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
		
		$grid->addField('montod');
		$grid->label('MontoD');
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
		
		$grid->addField('abonosd');
		$grid->label('AbonosD');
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

		//$grid->addField('reduiva');
		//$grid->label('Reb. IVA G.');
		//$grid->params(array(
		//	'search'        => 'true',
		//	'editable'      => 'false',
		//	'align'         => "'right'",
		//	'edittype'      => "'text'",
		//	'width'         => 100,
		//	'editrules'     => '{ required:true }',
		//	'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
		//	'formatter'     => "'number'",
		//	'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		//));
		//
		//$grid->addField('rebamonto');
		//$grid->label('R.Monto IVA G.');
		//$grid->params(array(
		//	'search'        => 'true',
		//	'editable'      => 'false',
		//	'align'         => "'right'",
		//	'edittype'      => "'text'",
		//	'width'         => 100,
		//	'editrules'     => '{ required:true }',
		//	'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
		//	'formatter'     => "'number'",
		//	'formatoptions' => '{decimalSeparator:",", thousandsSeparator: ".", decimalPlaces: 2 }'
		//));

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

		/*$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'    => "'center'",
			'frozen'   => 'true',
			'width'    => 50,
			'editable' => 'false',
			'search'   => 'false'
		));*/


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
					if(Number(aData.monto) >  Number(aData.abonos) && (aData.observa1!=="DIFERENCIA EN CAMBIO AGUPADOS HASTA LA FECHA")){
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#FF0000" },{title:"Saldo: "+nformat(saldo,2)});
					}else if (Number(aData.monto) <=  Number(aData.abonos) && (aData.observa1!=="DIFERENCIA EN CAMBIO AGUPADOS HASTA LA FECHA")){
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#0000CD" });
					}else{
						$(this).jqGrid( "setCell", rid, "tipo_doc","", {color:"#FFFFFF", background:"#008F39" },{title:"Nota de Débito Agrupada"})
					}
				}
				if(aData.nromanual !== undefined && aData.nromanual !== null){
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

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('smov');
		//if ( !empty($mWHERE)) print_r($mWHERE);

		$response   = $grid->getData('smov', array(array()), array(), false, $mWHERE, 'id', 'desc' );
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

	//******************************************************************
	// DataEdit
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

	//******************************************************************
	//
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

		$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM sfac WHERE transac=${dbtransac}"));
		if($cana>0){
			$do->error_message_ar['pre_del']='Movimiento originado en facturacion, debe eliminarlo por el modulo respectivo.';
			return false;
		}

		if($tipo_doc == 'GI'){
			$do->error_message_ar['pre_del']='Los giros no se pueden anular desde este modulo.';
			return false;
		}

		if($tipo_doc == 'ND' || $tipo_doc=='NC'){
			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM cruc WHERE transac=${dbtransac}"));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento originado a partir de un cruce, debe eliminarlo por el modulo respectivo.';
				return false;
			}

			$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM otin WHERE transac=${dbtransac}"));
			if($cana > 0){
				$do->error_message_ar['pre_del']='Movimiento originado en otros ingresos, debe eliminarlo por el modulo respectivo.';
				return false;
			}

			$cana=intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM rivc WHERE transac=${dbtransac}"));
			if($cana > 0){
				$do->error_message_ar['pre_del']='Movimiento originado en retenciones de clientes, debe eliminarlo por el modulo respectivo.';
				return false;
			}
		}
		
		// Busaca si esta conciliado
		if($tipo_doc == 'AB'){
			$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM bmov WHERE transac=${dbtransac} AND liable='S' AND concilia!='0000-00-00'"));
			if($cana>0){
				$do->error_message_ar['pre_del']="El pago ya esta conciliado abono. Reverse la conciliacion primero.";
				return false;
			}
		}

		// Busaca si esta conciliado
		if($tipo_doc == 'AN'){
			$cana = intval($this->datasis->dameval("SELECT COUNT(*) AS cana FROM bmov WHERE transac=${dbtransac} AND liable='S' AND concilia!='0000-00-00'"));
			if($cana>0){
				$do->error_message_ar['pre_del']="El pago ya esta conciliado abono. Reverse la conciliacion primero.";
				return false;
			}
		}

		// Busca si existe en apan
		$mSQL = "SELECT COUNT(*) AS cana FROM apan WHERE transac=${dbtransac}";
		$apan = intval($this->datasis->dameval($mSQL));
		if($tipo_doc=='AN' && $abonos>0 && $apan > 0){
			$do->error_message_ar['pre_del']='Anticipo ya esta aplicado, debe reversar su aplicacion primero.';
			return false;
		}

		// Revisa si viene de ordenes
		if($tipo_doc=='AN'){
			$mSQL = "SELECT COUNT(*) AS cana FROM ordc WHERE transac=${dbtransac}";
			$cana = intval($this->datasis->dameval($mSQL));
			if($cana > 0){
				$do->error_message_ar['pre_del']='Movimiento originado en orden de compra, debe eliminarlo por el modulo respectivo.';
				return false;
			}
			$mSQL = "SELECT COUNT(*) AS cana FROM ords WHERE transac=${dbtransac}";
			$cana = intval($this->datasis->dameval($mSQL));
			if($cana>0){
				$do->error_message_ar['pre_del']='Movimiento originado en orden de servicio, debe eliminarlo por el modulo respectivo.';
				return false;
			}
		}

		//Chequea movimientos principales
		$mSQL = "SELECT tipo_doc,cod_cli,monto,abonos,reteiva,numero,fecha FROM smov WHERE transac=${dbtransac} AND id<>${dbid}";
		$query = $this->db->query($mSQL);
		foreach($query->result() as $row){
			$it_tipo_doc = $row->tipo_doc;
			$it_cod_cli  = $row->cod_cli;
			$it_numero   = $row->numero;
			$it_monto    = floatval($row->monto);
			$it_abonos   = floatval($row->abonos);
			$it_reteiva  = floatval($row->reteiva);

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

		//Chequea las formas de pago cerraron
		$mSQL = "SELECT count(*) nume FROM sfpa WHERE transac=${dbtransac} AND cierre>0";
		$hay = $this->datasis->dameval($mSQL);
		if($hay > 0 ){
			$do->error_message_ar['pre_del']="La caja ya fue cerrada, reverse el cierre de caja para poder eliminar este movimiento.";
			return false;
			
		}
		
		
//**********************************************************************
/* *************ARREGLAR CON CIERRES ***********************************
//**********************************************************************
		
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
*/
		//Fin de las formas de pago

		//Chequea las aplicaciones al movimiento que se va a borrar
		$mSQL = "
			SELECT numccli,tipoccli 
			FROM itccli 
			WHERE tipo_doc=${dbtipo_doc} AND 
				  numero=${dbnumero}     AND 
				  cod_cli=${dbcod_cli}   AND 
				  fecha=${dbfecha}";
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
		$this->datasis->sincrodel('smov',"transac=${dbtransac}");

		return true;
	}

	function _post_delete($do){
		$transac    = $do->get('transac');
		$tipo_doc   = $do->get('tipo_doc');
		$numero     = $do->get('numero');
		$cod_cli    = $do->get('cod_cli');
		$cambio     = $do->get('cambio');
		$laplica    = array();
		$afecta     = '';

		$dbtransac  = $this->db->escape($transac);
		$dbtipo_doc = $this->db->escape($tipo_doc);
		$dbnumero   = $this->db->escape($numero);

		//Deshace las aplicaciones del efecto a eliminar
		$mSQL = "
		SELECT tipo_doc,numero,numccli,tipoccli,monto,abono,cod_cli,fecha 
		FROM itccli 
		WHERE transac=${dbtransac}";
			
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
			$mSQL  = 'DELETE FROM  bmov ';
			$mSQL .= "WHERE id=${it_id}";
			$this->datasis->sincrodel('bmov',"id=${it_id}");
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'smov'); }
		}
		//Fin de la eliminacion de los movimientos de banco

		$ppago   = $this->datasis->damerow("SELECT tipo_doc, numero, monto, codigo FROM smov WHERE transac = ${transac} AND tipo_doc = 'NC' AND codigo = 'DEPPC'");

		$mSQL = "DELETE FROM sfpa WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND transac=${dbtransac}";
		$this->datasis->sincrodel('sfpa',"tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND transac=${dbtransac}");
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL= "DELETE FROM smov WHERE transac=${dbtransac}";
		$ban = $this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM itccli WHERE transac=${dbtransac}";
		$this->datasis->sincrodel('itccli',"transac=${dbtransac}");
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM sprm WHERE transac=${dbtransac}";
		$this->datasis->sincrodel('sprm',"transac=${dbtransac}");
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM rivc WHERE transac=${dbtransac}";
		$this->datasis->sincrodel('rivc',"transac=${dbtransac}");
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM itrivc WHERE transac=${dbtransac}";
		$this->datasis->sincrodel('itrivc',"transac=${dbtransac}");
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM retc WHERE transac=${dbtransac}";
		$this->datasis->sincrodel('retc',"transac=${dbtransac}");
		$ban=$this->db->simple_query($mSQL);
		if($ban==false){ memowrite($mSQL,'smov'); }

		$mSQL="DELETE FROM itretc WHERE transac=${dbtransac}";
		$this->datasis->sincrodel('itretc',"transac=${dbtransac}");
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

		if($tipo_doc=='AB' && $cambio>0){
			$mSQL="DELETE FROM otin WHERE tipo_doc='ND' AND transac=${dbtransac}";
			$this->datasis->sincrodel('otin',"tipo_doc='ND' AND transac=${dbtransac}");
			$ban = $this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'smov'); }

			$mSQL = "DELETE FROM itotin WHERE tipo_doc='ND' AND transac=${dbtransac}";
			$this->datasis->sincrodel('itotin',"tipo_doc='ND' AND transac=${dbtransac}");
			$ban  = $this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'smov'); }
		}

		// Elimina de hcon
		if ($this->db->table_exists('hcon')) {
			$mSQL="DELETE FROM hcon WHERE transac=${dbtransac}";
			$this->datasis->sincrodel('hcon',"transac=${dbtransac}");
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'smov'); }
		}

		$lista   = implode(', ',$laplica);
		$mmonto  = $do->get('monto');
		$primary = implode(',',$do->pk);
		//die(implode($ppago));
		if(!empty($ppago)){
			logusu('smov',"Cobro a cliente ${tipo_doc} ${numero} ELIMINADO, Cliente: ${cod_cli}, Monto: ${mmonto}, Ppago: ".$ppago['tipo_doc']. " ".$ppago['numero'].", Transac: ${transac}, Aplicaciones: ${lista}");
		}else{
			logusu('smov',"Cobro a cliente ${tipo_doc} ${numero} ELIMINADO, Cliente: ${cod_cli}, Monto: ${mmonto}, Transac: ${transac}, Aplicaciones: ${lista}");
		}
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

	//******************************************************************
	// Selecciona clientes
	function selscli(){
		$this->rapyd->load('dataform');

		$apanpuede = $this->datasis->sidapuede('APAN','INCLUIR%');
		$script    = "
		function verdivisas(id){
			var mascara = '';
			$.ajax({
				url:  '".site_url('ajax/deudadivisas')."',
				type: 'POST',
				dataType: 'json',
				async: false,
				data: {'id': id, 'notas': 'N'},
				success:
				function(data){
					$('#dialog3').dialog({ autoOpen: true });
					$('#dialog3').dialog({ title: 'Divisas Por Documento', width: 300, height: 190, modal: true });
					$('#dialog3 tr').remove(); 
					var event_data = '';
					event_data += '<tr><td colspan=6 style=color:#702613;vertical-align:top;font-weight:bold;font-size:10pt;height:5px;><u>Monto en Divisas Usada en Documentos</u></td></tr>';
					$.each(data, function(index, value){
						if(value.mascara!='VES'){
							event_data += '<tr>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;height:5px;>Moneda:</td>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;color:#0D0D5C;height:5px;>'+value.mascara+'</td>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;height:5px;>Monto:</td>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;color:#117211;height:5px;>'+value.saldo+'</td>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;height:5px;>Nro Doc:</td>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;color:#BD1111;height:5px;>'+value.cantidad+'</td>';
							event_data += '</tr>';
						}
					});
					$('#dialog3').append(event_data);
				}
			});
		}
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
				setTimeout(function() {  
					$('#cod_cli').removeAttr('readonly'); 
					}, 1500
				);
				var saldo = $.parseJSON($.ajax({ type: 'POST',dataType: 'json', url: '".site_url($this->url.'ajaxsaldo')."/'+ui.item.id, async: false, data: {cod_cli: ui.item.cod_cli } }).responseText);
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

		$cajero = $this->secu->getcajero();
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

		$form->haber     = new freeField('Monto aplicable','aplsando','<b style="font-size:1em;color:#04B404;" id=\'haber_val\'></b>');
		$form->saldo     = new freeField('Monto de la deuda','saldo','<b style="font-size:2em;cursor: pointer;" id=\'saldo_val\' onclick=\'verdivisas($("#cod_cli").val())\'></b>');
		$form->container = new containerField('info','<div style="text-align:center" id="info"></div>');
		$form->divisas   = new containerField('divisas','<table id="dialog3"> </table>');
		$form->limite    = new containerField('Limite','<br><br><div style="text-align:center"><b style="font-size:1.2em">Limitar por rango de fechas</b></div>');

		$form->desde = new dateOnlyField('Desde la fecha', 'desde','d/m/Y');
		$form->desde->calendar  = false;
		$form->desde->rule      = 'chfecha';
		$form->desde->size      = 12;
		$form->desde->maxlength = 8;

		$form->hasta = new dateOnlyField('Hasta la fecha', 'hasta','d/m/Y');
		$form->hasta->calendar  = false;
		$form->hasta->rule      = 'chfecha';
		$form->hasta->size      = 12;
		$form->hasta->maxlength = 8;

		$form->pagado = new inputField('Pagado','pagado');
		$form->pagado->rule       = 'max_length[18]|numeric';
		$form->pagado->size       = 19;
		$form->pagado->maxlength  = 17;
		$form->pagado->css_class  ='inputnum';
		$form->pagado->showformat = 'decimal';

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


/*	
	//******************************************************************
	//Para Cobro de N.E.
	//
	function selscline(){
		$this->rapyd->load('dataform');

		$apanpuede=$this->datasis->sidapuede('APAN','INCLUIR%');
		$script="
		function verdivisas(id){
			var mascara = '';
			$.ajax({
				url:  '".site_url('ajax/deudadivisas')."',
				type: 'POST',
				dataType: 'json',
				async: false,
				data: {'id': id, 'notas': 'S'},
				success:
				function(data){
					$('#dialog2').dialog({ autoOpen: true });
					$('#dialog2').dialog({ title: 'Divisas Por Documento', width: 300, height: 190, modal: true });
					$('#dialog2 tr').remove(); 
					var event_data = '';
					event_data += '<tr><td colspan=6 style=color:#702613;vertical-align:top;font-weight:bold;font-size:10pt;height:5px;><u>Monto en Divisas Usada en Documentos</u></td></tr>';
					$.each(data, function(index, value){
						if(value.mascara!='VES'){
							event_data += '<tr>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;height:5px;>Moneda:</td>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;color:#0D0D5C;height:5px;>'+value.mascara+'</td>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;height:5px;>Monto:</td>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;color:#117211;height:5px;>'+value.saldo+'</td>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;height:5px;>Nro Doc:</td>';
							event_data += '<td style=vertical-align:top;font-weight:bold;font-size:10pt;color:#BD1111;height:5px;>'+value.cantidad+'</td>';
							event_data += '</tr>';
						}
					});
					$('#dialog2').append(event_data);
				}
			});
		}
		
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

				var saldo= $.parseJSON($.ajax({ type: 'POST',dataType: 'json', url: '".site_url($this->url.'ajaxsaldone')."/'+ui.item.id, async: false, data: {cod_cli: ui.item.cod_cli } }).responseText);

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

		$form->haber     = new freeField('Monto aplicable','aplsando','<b style="font-size:1em;color:#04B404;" id=\'haber_val\'></b>');
		$form->saldo     = new freeField('Monto de la deuda','saldo','<b style="font-size:2em;cursor: pointer;" id=\'saldo_val\' onclick=\'verdivisas($("#cod_cli").val())\'></b>');
		$form->container = new containerField('info','<div style="text-align:center" id="info"></div>');
		$form->divisas   = new containerField('divisas','<table id="dialog2"> </table>');

		$form->limite = new containerField('Limite','<br><br><div style="text-align:center"><b style="font-size:1.2em">Limitar por rango de fechas</b></div>');

		$form->desde = new dateOnlyField('Desde la fecha', 'desde','d/m/Y');
		$form->desde->calendar = false;
		$form->desde->rule='chfecha';
		$form->desde->size =12;
		$form->desde->maxlength =8;

		$form->hasta = new dateOnlyField('Hasta la fecha', 'hasta','d/m/Y');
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
*/


	//******************************************************************
	//Para Cobro de N.E.
	function selscline(){
		$this->rapyd->load('dataform');

		$apanpuede=$this->datasis->sidapuede('APAN','INCLUIR%');
		$estilo = "<td style='vertical-align:top;font-weight:bold;font-size:10pt;height:5px;";
		$script="
		function verdivisas(id){
			var mascara = '';
			$.ajax({
				url:  '".site_url('ajax/deudadivisas')."',
				type: 'POST',
				dataType: 'json',
				async: false,
				data: {'id': id, 'notas': 'S'},
				success:
				function(data){
					$('#dialog2').dialog({ autoOpen: true });
					$('#dialog2').dialog({ title: 'Divisas Por Documento', width: 300, height: 190, modal: true });
					$('#dialog2 tr').remove(); 
					var event_data = '';
					event_data += '<tr><td colspan=6 style=color:#702613;vertical-align:top;font-weight:bold;font-size:10pt;height:5px;><u>Monto en Divisas Usada en Documentos</u></td></tr>';
					$.each(data, function(index, value){
						if(value.mascara!='VES'){
							event_data += '<tr>';
							event_data += '".$estilo."'>Moneda:</td>';
							event_data += '".$estilo."color:#0D0D5C;'>'+value.mascara+'</td>';
							event_data += '".$estilo."'>Monto:</td>';
							event_data += '".$estilo."color:#117211;'>'+value.saldo+'</td>';
							event_data += '".$estilo."'>Nro Doc:</td>';
							event_data += '".$estilo."color:#BD1111;'>'+value.cantidad+'</td>';
							event_data += '</tr>';
						}
					});
					$('#dialog2').append(event_data);
				}
			});
		}
		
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

				var saldo= $.parseJSON($.ajax({ type: 'POST',dataType: 'json', url: '".site_url($this->url.'ajaxsaldone')."/'+ui.item.id, async: false, data: {cod_cli: ui.item.cod_cli } }).responseText);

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

		$form->haber     = new freeField('Monto aplicable','aplsando','<b style="font-size:1em;color:#04B404;" id=\'haber_val\'></b>');
		$form->saldo     = new freeField('Monto de la deuda','saldo','<b style="font-size:2em;cursor: pointer;" id=\'saldo_val\' onclick=\'verdivisas($("#cod_cli").val())\'></b>');
		$form->container = new containerField('info','<div style="text-align:center" id="info"></div>');
		$form->divisas   = new containerField('divisas','<table id="dialog2"> </table>');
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
	function smovprint($id){
		$dbid = $this->db->escape($id);
		$tipo = $this->datasis->dameval('SELECT tipo_doc FROM smov WHERE id='.$dbid);
		$dbtr = $this->datasis->dameval('SELECT transac FROM smov WHERE id='.$dbid);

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
				
			case 'AN':
				//Chequea si viene de NE
				$mSQL='
				SELECT b.dolarcambio
				FROM itccli AS a
				JOIN smov AS b
				ON a.numero=b.numero
				WHERE a.transac = '.$dbtr.'
				AND b.tipo_ref = "NE"
				';
				$rivc_id=$this->datasis->dameval($mSQL);
				if(!empty($rivc_id)){
					redirect('formatos/descargar/RECIBOAN/'.$id.'/'.$rivc_id);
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
				JOIN smov AS b ON a.transac=b.transac AND a.fecha=b.fecha AND a.numero=b.numero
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

	//******************************************************************
	// Busca el saldo del cliente
	function ajaxsaldo(){
		$cod_cli = $this->input->post('cod_cli');

		$rt=array('debe'=>0,'haber'=>0);
		if($cod_cli!==false){
			$this->db->select_sum('a.monto - a.abonos','saldo');
			$this->db->from('smov AS a');
			$this->db->where('a.cod_cli',$cod_cli);
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
			//Se agrega la excepcion de N.E.
			//$smovnean=$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');
			//if($smovnean=='S')
			$this->db->where('a.tipo_ref !=', 'NE');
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
	//Ajax para N.E.
	function ajaxsaldone(){
		$cod_cli = $this->input->post('cod_cli');

		$rt=array('debe'=>0,'haber'=>0);
		if($cod_cli!==false){
			$this->db->select_sum('a.monto - a.abonos','saldo');
			$this->db->from('smov AS a');
			$this->db->where('a.cod_cli',$cod_cli);
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('ND'));
			$this->db->where('a.tipo_ref','NE');
			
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
	// Agregar Recibo agrupado por factura
	function frecibo(){
		$this->load->library('validation');
		$fecha  = substr(human_to_dbdate($this->input->post('fecha')),0,10);
		$tipo   = $this->input->post('tipo');
		$id     = $this->input->post('id');
		$rt     = array('status'=>'B','msj'=>'');
		$salida = '';
		$dolarhoy = $this->datasis->dameval('SELECT oficial FROM monecam WHERE moneda="USD" ORDER BY fecha DESC LIMIT 1');
		$montodol = $this->datasis->traevalor('MINNDAGRUPADAS');
		if(!$montodol) $montodol=0;
		$montomin = ($montodol*$dolarhoy); 
		
		$campo = 'b.afecta';
		if ($tipo == 'C') $campo = 'a.cod_cli';

		if ($id == 0){
			$mSQL  = '
				SELECT a.cod_cli, a.nombre, count(*) cta, SUM(a.monto) monto, a.id, b.afecta
				FROM smov a 
				JOIN otin b ON a.transac = b.transac AND a.numero=b.numero 
				LEFT JOIN sfac c ON c.tipo_doc="F" AND c.numero=b.afecta
				JOIN smov d ON a.transac=d.transac
				WHERE a.tipo_doc="ND" AND MID(a.numero,1,1)="A" 
					AND (a.num_op="" OR a.num_op IS NULL) 
					AND a.fecha<"'.$fecha.'" AND a.cod_cli=b.cod_cli 
					AND d.monto=d.abonos
				GROUP BY '.$campo.'
				ORDER BY monto DESC';
				
		} else {
			$mSQL  = '
				SELECT a.cod_cli, a.nombre, count(*) cta, SUM(a.monto) monto, a.id, b.afecta
				FROM smov a 
				JOIN otin b ON a.transac = b.transac AND a.numero=b.numero 
				LEFT JOIN sfac c ON c.tipo_doc="F" AND c.numero=b.afecta
				JOIN smov d ON a.transac=d.transac
				WHERE a.tipo_doc="ND" AND MID(a.numero,1,1)="A" 
					AND (a.num_op="" OR a.num_op IS NULL) 
					AND a.fecha<"'.$fecha.'" AND a.cod_cli=b.cod_cli 
					AND d.monto=d.abonos
					AND a.id='.$id.'
				GROUP BY '.$campo.'
				ORDER BY monto DESC';
			}
			$todos = $this->db->query($mSQL);

			if($todos->num_rows() > 0 ){
				$botrcod   = 'DFCAC';
				$dbbotrcod = $this->db->escape($botrcod);
				$botrdes   = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
				$i=0;
				$j=0;
				foreach ($todos->result_array() as $row){

					//Si es una sola simplemente la cambia
					if ($row['cta'] == 1){
						$this->reciboxnd($row['id'], $fecha);
						continue;
					}
						
					// Genera la ND
					$transac  = $this->datasis->fprox_numero('ntransa');
					$fcvend   = $this->datasis->dameval("SELECT vendedor vd FROM scli WHERE cliente='".$row['cod_cli']."'");
					$control  = $this->datasis->fprox_numero('nsmov');
		
					// Inserta en SMOV
						
					//$ndnumero = $this->datasis->fprox_numero('ndcli');
					//$numan    = $this->datasis->fprox_numero('nancli');
					$transac  = $this->datasis->fprox_numero('ntransa');
					$ningreso = $this->datasis->fprox_numero('ningreso');

					if($row['monto']>=$montomin){
						$tipo_doc='ND';
						$numero= $this->datasis->fprox_numero('ndcli');
						$abono=$row['monto'];
						$observa1='DIFERENCIA EN CAMBIO AGUPADOS HASTA LA FECHA';
						$num_ref='';
						$i++;

					}elseif($row['monto']<$montomin && $row['monto']>0){
						$tipo_doc='AN';
						$numero=$this->datasis->fprox_numero('nancli');
						$abono=0;
						$observa1='REINTEGRO INDEXACION';
						$num_ref=$row['afecta'];
						$j++;
					}

					$data=array();
					$data['cod_cli']   = $row['cod_cli'];
					$data['nombre']    = $row['nombre'];
					$data['tipo_doc']  = $tipo_doc;
					$data['numero']    = $numero;
					$data['fecha']     = $fecha;
					$data['monto']     = $row['monto'];
					$data['impuesto']  = 0;
					$data['abonos']    = $abono;
					$data['vence']     = $fecha;
					$data['tipo_ref']  = '';
					$data['num_ref']   = $num_ref;
					$data['vendedor']  = $fcvend;
					$data['observa1']  = $observa1;
					$data['observa2']  = "CORRECCION MONETARIA";
					$data['fecha_op']  = date('Y-m-d');
					$data['control']   = $control;
					$data['transac']   = $transac;
					$data['usuario']   = $this->session->userdata('usuario');
					$data['estampa']   = date('Ymd');
					$data['hora']      = date('H:i:s'); 
					$data['codigo']    = $botrcod;//ojo
					$data['descrip']   = $botrdes;//ojo
					$data['exento']    = $row['monto'];
					$data['tasa']      = 0;
					$data['reducida']  = 0;
					$data['sobretasa'] = 0;
					$data['montasa']   = 0;
					$data['monredu']   = 0;
					$data['monadic']   = 0;
					$data['reduiva']   = 0;
					$data['rebamonto'] = 0;

					$mSQL = $this->db->insert_string('smov', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
						
					// Inserta en OTIN
					if($row['monto']>=$montomin){
						$data=array();
						$data['tipo_doc']  = 'ND';
						$data['numero']    = $numero;
						$data['fecha']     = $fecha;
						$data['orden']     = '';
						$data['cod_cli']   = $row['cod_cli'];
						$data['rifci']     = $this->datasis->dameval("SELECT TRIM(rifci) AS v FROM scli WHERE cliente='".$row['cod_cli']."'");
						$data['nombre']    = $row['nombre'];
						$data['totals']    = $row['monto'];
						$data['iva']       = 0;
						$data['totalg']    = $row['monto'];
						$data['vence']     = $fecha;
						$data['observa1']  = 'DIFERENCIA EN CAMBIO AGRUPADOS HASTA LA FECHA';
						$data['transac']   = $transac;
						$data['usuario']   = $this->session->userdata('usuario');
						$data['estampa']   = date('Ymd');
						$data['hora']      = date('H:i:s'); 
						$data['nfiscal']   = '';
						$data['maqfiscal'] = '';
						$data['afecta']    = '';
						$data['fafecta']   = '';
						$data['montasa']   = 0;
						$data['monredu']   = 0;
						$data['monadic']   = 0;
						$data['tasa']      = 0;
						$data['reducida']  = 0;
						$data['sobretasa'] = 0;
						$data['exento']    = $row['monto'];
						$data['sucu']      = $this->secu->getsucursal();
						$data['depto']     = '';
						$data['libro']     = 'S';
						$data['reduiva']   = 0;
						$data['rebamonto'] = 0;

						$mSQL = $this->db->insert_string('otin', $data);
						$ban=$this->db->simple_query($mSQL);
						if($ban==false){ memowrite($mSQL,'ccli'); }

						// Inserta itotin
						$mSQL = "
						INSERT INTO itotin (tipo_doc, numero, codigo, descrip, transac, usuario, estampa, hora, cantidad, larga, precio, impuesto, importe, recibodc )
						SELECT 
							'ND' tipo_doc, '${numero}' numero, '${botrcod}' codigo, 
							CONCAT('AJUSTE DE PRECIO POR DIFERENCIA CAMBIARIA ',COALESCE(a.control,'')) descrip, 
							'${transac}' transac, 
							'".$this->session->userdata('usuario')."' usuario, 
							curdate() estampa, curtime() hora, 1 cantidad, CONCAT(a.tipo_doc,a.numero) larga, 
							a.monto precio, 0 impuesto, a.monto importe, a.numero recibodc
						FROM smov a
						JOIN otin b ON a.transac = b.transac AND a.numero=b.numero 
						JOIN sfac c ON c.tipo_doc='F' AND c.numero=b.afecta
						JOIN smov d ON a.transac=d.transac
						WHERE a.tipo_doc='ND' AND MID(a.numero,1,1)='A' 
							AND (a.num_op='' OR a.num_op IS NULL) 
							AND a.fecha<'${fecha}' AND a.cod_cli=b.cod_cli 
							AND a.cod_cli='".$row['cod_cli']."' ";

						if ($tipo != 'C')
							$mSQL .= " AND b.afecta='".$row['afecta']."' ";
							$mSQL .= " AND d.monto=d.abonos ";
							$this->db->query($mSQL);

							// Itotin
							$mSQL = "
							UPDATE itotin a
							JOIN   otin   b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero
							JOIN   smov   c ON a.recibodc=c.numero AND c.tipo_doc='ND'
							SET c.num_op=a.numero
							WHERE b.cod_cli='".$row['cod_cli']."' 
								AND MID(a.recibodc,1,1)='A' 
								AND c.num_op IS NULL
							";
							$this->db->query($mSQL);

						
							// Hace una NC temporal
							$ncnumero = 'A'.$this->datasis->fprox_numero('najuste',-1);
							$data=array();
							$data['cod_cli']   = $row['cod_cli'];
							$data['nombre']    = $row['nombre'];
							$data['tipo_doc']  = 'NC';
							$data['numero']    = $ncnumero;
							$data['fecha']     = $fecha;
							$data['monto']     = $row['monto'];
							$data['impuesto']  = 0;
							$data['abonos']    = $row['monto'];
							$data['vence']     = $fecha;
							$data['tipo_ref']  = 'ND';
							$data['num_ref']   = $numero;
							$data['vendedor']  = $fcvend;
							$data['observa1']  = 'NC POR CALCULO DIFERENCIA EN CAMBIO AGRUPADOS';
							$data['observa2']  = "CORRECCION MONETARIA";
							$data['fecha_op']  = date('Y-m-d');
							$data['control']   = $control;
							$data['transac']   = $transac;
							$data['usuario']   = $this->session->userdata('usuario');
							$data['estampa']   = date('Ymd');
							$data['hora']      = date('H:i:s'); 
							$data['codigo']    = $botrcod;
							$data['descrip']   = $botrdes;
							$data['exento']    = $row['monto'];
							$data['tasa']      = 0;
							$data['reducida']  = 0;
							$data['sobretasa'] = 0;
							$data['montasa']   = 0;
							$data['monredu']   = 0;
							$data['monadic']   = 0;
							$data['reduiva']   = 0;
							$data['rebamonto'] = 0;
			
							$mSQL = $this->db->insert_string('smov', $data);
							$ban=$this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }
						}elseif($row['monto']<$montomin && $row['monto']>0){
							//marco las ND internas 
							$mSQL = "
							update smov a 
							JOIN otin b ON a.transac = b.transac AND a.numero=b.numero 
							JOIN sfac c ON c.tipo_doc='F' AND c.numero=b.afecta
							JOIN smov d ON a.transac=d.transac
							SET a.num_op=".$numero."
							WHERE a.tipo_doc='ND' AND MID(a.numero,1,1)='A' AND 
								  (a.num_op='' OR a.num_op IS NULL) AND 
								  a.fecha<'${fecha}' AND 
								  a.cod_cli='".$row['cod_cli']."' AND 
								  d.monto=d.abonos
							";
							$this->db->query($mSQL);
						}
				}


				// Coloca las facturas afectadas
				$query = $this->db->query('SELECT * FROM itotin WHERE estampa = curdate() AND recibodc IS NOT NULL');
				if ($query->num_rows() > 0){
					foreach ($query->result() as $row){
						$recibodc  = $row->recibodc;
						$idotin    = $row->id;
						$transac   = $this->datasis->dameval('SELECT transac FROM itccli WHERE tipo_doc="ND" AND numero="'.$recibodc.'"');
						$afectados = $this->datasis->dameval('SELECT GROUP_CONCAT(numero) docu FROM itccli WHERE transac="'.$transac.'" AND numero<>"'.$recibodc.'"');
						if (!empty($afectados)){
							$this->db->query('UPDATE itotin SET larga=CONCAT("DOC. AFECTADOS '.$afectados.' ",larga)  WHERE id='.$idotin);
						}
					}
				}
				
				logusu('smov',"ND y NC Agregada por indexacion");
				$rt['status'] = 'A';
				$rt['msj']    = 'Se agregaron '.$i.' ND y '.$j.' AN';
				echo json_encode($rt);
			} else {
				memowrite($mSQL,'smov');
				$rt['msj']    = 'No hay recibos para agregar';
				echo json_encode($rt);
			}
	}

	//******************************************************************
	// Convierte a ND los anticipos por diferencia cambiaria
	function anticipoxnd(){
		$this->load->library('validation');
		$fecha    = substr(human_to_dbdate($this->input->post('fecha')),0,10);
		$id       = intval($this->input->post('id'));
		$rt       = array('status'=>'B','msj'=>'');
		$salida   = '';
		$dolarhoy = $this->datasis->tasafechaeu('','oficial'); 
		$cod_cli  = '';
		
		if ($id>0)
			$cod_cli  = $this->datasis->dameval('SELECT cod_cli FROM smov WHERE id='.$id);

		$montodol = $this->datasis->traevalor('MINNDAGRUPADAS');
		if(!$montodol) $montodol=0;
		$montomin = ($montodol*$dolarhoy); 

		$campo = 'a.cod_cli';

		$mSQL  = '
			SELECT a.cod_cli, a.nombre, count(*) cta, SUM(a.monto) monto, a.id, GROUP_CONCAT(CONCAT(tipo_doc,numero)) aplica
			FROM smov a 
			WHERE a.tipo_doc="AN" AND MID(a.numero,1,1)="A" 
				AND a.fecha<"'.$fecha.'" ';
				
		if ($id>0)
			$mSQL .= 'AND cod_cli="'.$cod_cli.'"';
				
		$mSQL .= '
				AND a.abonos=0
			GROUP BY '.$campo.'
			ORDER BY monto DESC';
		$todos = $this->db->query($mSQL);

		if($todos->num_rows() > 0 ){
			$botrcod   = 'DFCAC';
			$dbbotrcod = $this->db->escape($botrcod);
			$botrdes   = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
			$i=0;
			$j=0;
			foreach ($todos->result_array() as $row){
				// Genera la ND
				$transac  = $this->datasis->fprox_numero('ntransa');
				$fcvend   = $this->datasis->dameval("SELECT vendedor vd FROM scli WHERE cliente='".$row['cod_cli']."'");
				$control  = $this->datasis->fprox_numero('nsmov');
				$ningreso = $this->datasis->fprox_numero('ningreso');

				//if($row['monto']>=$montomin){
					$tipo_doc='ND';
					$numero= $this->datasis->fprox_numero('ndcli');
					$abono=$row['monto'];
					$observa1='DIFERENCIA EN CAMBIO AGUPADOS HASTA LA FECHA';
					$num_ref='';
					$i++;
				//}

				$data = array();
				$data['cod_cli']   = $row['cod_cli'];
				$data['nombre']    = $row['nombre'];
				$data['tipo_doc']  = $tipo_doc;
				$data['numero']    = $numero;
				$data['fecha']     = $fecha;
				$data['monto']     = $row['monto'];
				$data['impuesto']  = 0;
				$data['abonos']    = $abono;
				$data['vence']     = $fecha;
				$data['tipo_ref']  = '';
				$data['num_ref']   = $num_ref;
				$data['vendedor']  = $fcvend;
				$data['observa1']  = $observa1;
				$data['observa2']  = "CORRECCION MONETARIA";
				$data['fecha_op']  = date('Y-m-d');
				$data['control']   = $control;
				$data['transac']   = $transac;
				$data['usuario']   = $this->session->userdata('usuario');
				$data['estampa']   = date('Ymd');
				$data['hora']      = date('H:i:s'); 
				$data['codigo']    = $botrcod;//ojo
				$data['descrip']   = $botrdes;//ojo
				$data['exento']    = $row['monto'];
				$data['tasa']      = 0;
				$data['reducida']  = 0;
				$data['sobretasa'] = 0;
				$data['montasa']   = 0;
				$data['monredu']   = 0;
				$data['monadic']   = 0;
				$data['reduiva']   = 0;
				$data['rebamonto'] = 0;
						
				$mSQL = $this->db->insert_string('smov', $data);
				$ban  = $this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
						
//				if($row['monto']>=$montomin){
					$data = array();
					$data['tipo_doc']  = 'ND';
					$data['numero']    = $numero;
					$data['fecha']     = $fecha;
					$data['orden']     = '';
					$data['cod_cli']   = $row['cod_cli'];
					$data['rifci']     = $this->datasis->dameval("SELECT TRIM(rifci) AS v FROM scli WHERE cliente='".$row['cod_cli']."'");
					$data['nombre']    = $row['nombre'];
					$data['totals']    = $row['monto'];
					$data['iva']       = 0;
					$data['totalg']    = $row['monto'];
					$data['vence']     = $fecha;
					$data['observa1']  = 'DIFERENCIA EN CAMBIO AGRUPADOS HASTA LA FECHA';
					$data['transac']   = $transac;
					$data['usuario']   = $this->session->userdata('usuario');
					$data['estampa']   = date('Ymd');
					$data['hora']      = date('H:i:s'); 
					$data['nfiscal']   = '';
					$data['maqfiscal'] = '';
					$data['afecta']    = '';
					$data['fafecta']   = '';
					$data['montasa']   = 0;
					$data['monredu']   = 0;
					$data['monadic']   = 0;
					$data['tasa']      = 0;
					$data['reducida']  = 0;
					$data['sobretasa'] = 0;
					$data['exento']    = $row['monto'];
					$data['sucu']      = $this->secu->getsucursal();
					$data['depto']     = '';
					$data['libro']     = 'S';
					$data['reduiva']   = 0;
					$data['rebamonto'] = 0;
			
					$mSQL = $this->db->insert_string('otin', $data);
					$ban  = $this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
			
					// Inserta itotin
					$mSQL = "
					INSERT INTO itotin (tipo_doc, numero, codigo, descrip, transac, usuario, estampa, hora, cantidad, larga, precio, impuesto, importe, recibodc )
					SELECT 
						'ND' tipo_doc, '${numero}' numero, '${botrcod}' codigo, 
						CONCAT('AJUSTE DE PRECIO POR DIFERENCIA CAMBIARIA ',COALESCE(a.control,'')) descrip, 
						'${transac}' transac, 
						'".$this->session->userdata('usuario')."' usuario, 
						curdate() estampa, curtime() hora, 1 cantidad, CONCAT(a.tipo_doc,a.numero) larga, 
						a.monto precio, 0 impuesto, a.monto importe, a.numero recibodc
					FROM smov a
					WHERE 
						a.tipo_doc='AN'       AND 
						MID(a.numero,1,1)='A' AND 
						a.fecha<'${fecha}'    AND 
						a.cod_cli='".$row['cod_cli']."' AND 
						a.abonos=0";
					$this->db->query($mSQL);

					// Crea APAN
					$napan  = $this->datasis->fprox_numero('napan');
					$data = [];
					$data['numero']   = $napan;
					$data['fecha']    = $fecha;
					$data['tipo']     = 'C';
					$data['clipro']   = $row['cod_cli'];
					$data['nombre']   = $row['nombre'];
					$data['monto']    = $row['monto'];
					$data['reinte']   = '';
					$data['observa1'] = 'APLICA '.$row['aplica'].' A ND'.$numero;
					$data['observa2'] = '';
					$data['transac']  = $transac;
					$data['estampa']  = date('Ymd');
					$data['hora']     = date('H:i:s'); 
					$data['usuario']  = $this->session->userdata('usuario');
					
					$mSQL = $this->db->insert_string('apan', $data);
					$ban  = $this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'smov'); }

					// Genera itccli
					$mSQL = "
					INSERT INTO itccli (numccli, tipoccli, cod_cli, tipo_doc, numero, fecha, monto, abono, ppago, reten, cambio, mora, transac, estampa, hora, usuario)
					SELECT 
						numero numccli, tipo_doc tipoccli, cod_cli, 
						'ND' tipo_doc, '${numero}' numero, 
						'${fecha}' fecha, ".$row['monto']." monto, monto abono
						, 0 ppago,0 reten, 0 cambio, 0 mora, 
						'${transac}' transac, 
						curdate() estampa, curtime() hora, 
						'".$this->session->userdata('usuario')."' usuario 
					FROM smov a
					WHERE 
						a.tipo_doc='AN'       AND 
						MID(a.numero,1,1)='A' AND 
						a.fecha<'${fecha}'    AND 
						a.cod_cli='".$row['cod_cli']."' AND 
						a.abonos=0";
					$this->db->query($mSQL);

					// Abona las AN
					$mSQL = "
					UPDATE smov a
					SET abonos = monto
					WHERE 
						a.tipo_doc='AN'       AND 
						MID(a.numero,1,1)='A' AND 
						a.fecha<'${fecha}'    AND 
						a.cod_cli='".$row['cod_cli']."' AND 
						a.abonos=0";
					$this->db->query($mSQL);
					
			} 
			logusu('smov',"ND y NC Agregada por indexacion");
			$rt['status'] = 'A';
			$rt['msj']    = 'Se agregaron '.$i.' ND y '.$j.' AN ';
			echo json_encode($rt);


		} // todos 

	} // fin anticipoxnd



	//******************************************************************
	// Cambia Recibo a ND fiscal
	function reciboxnd(){
		$fecha  = substr(human_to_dbdate($this->input->post('fecha')),0,10);
		$id     = $this->input->post('id');
		$rt      = array('status'=>'B','msj'=>'');
		$smov = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$id);
		if ( $smov['tipo_doc']=='ND' && substr($smov['numero'],0,1)=='A' ){
			// Cambia en smov
			$this->db->query('UPDATE smov SET nroex = numero WHERE id='.$id);
			$ndnumero = $this->datasis->fprox_numero('ndcli');
			$this->db->query('UPDATE smov SET numero="'.$ndnumero.'", fecha="'.$fecha.'" WHERE id='.$id);

			// Cambia en Otin
			$transac = $this->datasis->dameval('SELECT transac FROM smov WHERE id='.$id);
			$this->db->query('UPDATE otin   SET tipo_doc="ND", numero="'.$ndnumero.'", fecha="'.$fecha.'" WHERE transac="'.$transac.'" AND numero="'.$smov['numero'].'"');
			$this->db->query('UPDATE itotin SET tipo_doc="ND", numero="'.$ndnumero.'" WHERE transac="'.$transac.'" AND numero="'.$smov['numero'].'"');

			logusu('smov',"Recibo convertido a ND fiscal");
			$rt['status'] = 'A';
			$rt['msj']    = 'Exito registro cambiado';
			return json_encode($rt);
		} else {
			memowrite($sql,'smov');
			$rt['msj']    = 'No se encontro el recibo '.$smov['tipo_doc'].$smov['numero'];
			return json_encode($rt);
		}
	}

	//******************************************************************
	// Arregla las ultimas ND que sean de 2 meses
	function arrend(){
		//return;
		$mSQL = '
			SELECT a.id
			FROM smov a 
			JOIN smov b ON a.transac=b.transac AND a.tipo_doc<>b.tipo_doc
			LEFT JOIN casi c ON a.transac=c.comprob
			WHERE MID(a.nroex,1,1)="A" 
			AND MONTH(a.fecha)<>MONTH(b.fecha)
			AND a.fecha >= 20211001 
		';
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach ($query->result() as $row){
				$this->frecarregla($row->id);
				echo $row->id.'<br>';
			}
		}
	}


	//******************************************************************
	// Arregla las ND de otros meses
	function frecarregla($id=0){
		//return;
		$this->load->library('validation');
		$rt      = array('status'=>'B','msj'=>'');
		$salida = '';

		if ($id > 0){
			$smov = $this->datasis->damereg('SELECT * FROM smov WHERE tipo_doc="ND" AND MID(nroex,1,1)="A" AND id='.$id);
			if(!empty($smov)){
				$botrcod   = 'DFCAC';
				$dbbotrcod = $this->db->escape($botrcod);
				$botrdes   = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
					
				// Genera la ND
				$transac  = $this->datasis->fprox_numero('ntransa');
				//$fcvend   = $this->datasis->dameval("SELECT vendedor vd FROM scli WHERE cliente='".$row['cod_cli']."'");
				$control  = $this->datasis->fprox_numero('nsmov');
				$nroex    = $smov['nroex'];
				$fecha    = $this->datasis->dameval('SELECT fecha FROM smov WHERE tipo_doc IN ("AB","AN") AND transac="'.$smov['transac'].'"');
	
				// Inserta en SMOV
				$data=array();
				$data['cod_cli']   = $smov['cod_cli'];
				$data['nombre']    = $smov['nombre'];
				$data['tipo_doc']  = 'ND';
				$data['numero']    = $nroex;
				$data['fecha']     = $fecha;
				$data['monto']     = $smov['monto'];
				$data['impuesto']  = $smov['impuesto'];
				$data['abonos']    = $smov['monto'];
				$data['vence']     = $fecha;
				$data['tipo_ref']  = '';
				$data['num_ref']   = '';
				$data['vendedor']  = $smov['vendedor'];
				$data['observa1']  = $smov['observa1'];
				$data['observa2']  = $smov['observa2'];
				$data['fecha_op']  = $smov['fecha_op'];
				$data['control']   = $control;
				$data['transac']   = $smov['transac'];
				$data['usuario']   = $smov['usuario'];
				$data['estampa']   = $smov['estampa'];
				$data['hora']      = $smov['hora']; 
				$data['codigo']    = $smov['codigo'];
				$data['descrip']   = $smov['descrip'];
				$data['exento']    = $smov['exento'];
				$data['tasa']      = 0;
				$data['reducida']  = 0;
				$data['sobretasa'] = 0;
				$data['montasa']   = 0;
				$data['monredu']   = 0;
				$data['monadic']   = 0;
				$data['reduiva']   = 0;
				$data['rebamonto'] = 0;
	
				$mSQL = $this->db->insert_string('smov', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'frecarregla'); }
					
				// Inserta en OTIN
				$otin = $this->datasis->damereg('SELECT * FROM otin WHERE tipo_doc="ND" AND numero="'.$smov['numero'].'" ');
				$data=array();
				$data['tipo_doc']  = 'OC';
				$data['numero']    = $nroex;
				$data['fecha']     = $fecha;
				$data['orden']     = '';
				$data['cod_cli']   = $otin['cod_cli'];
				$data['rifci']     = $otin['rifci'];
				$data['nombre']    = $otin['nombre'];
				$data['totals']    = $otin['totals'];
				$data['iva']       = $otin['iva'];
				$data['totalg']    = $otin['totalg'];
				$data['vence']     = $fecha;
				$data['observa1']  = $otin['observa1'];
				$data['transac']   = $otin['transac'];
				$data['usuario']   = $otin['usuario'];
				$data['estampa']   = $smov['estampa'];
				$data['hora']      = $smov['hora']; 
				$data['nfiscal']   = '';
				$data['maqfiscal'] = '';
				$data['afecta']    = '';
				$data['fafecta']   = '';
				$data['montasa']   = 0;
				$data['monredu']   = 0;
				$data['monadic']   = 0;
				$data['tasa']      = 0;
				$data['reducida']  = 0;
				$data['sobretasa'] = 0;
				$data['exento']    = $otin['exento'];
				$data['sucu']      = $otin['sucu'];
				$data['depto']     = '';
				$data['libro']     = 'S';
				$data['reduiva']   = 0;
				$data['rebamonto'] = 0;
	
				$mSQL = $this->db->insert_string('otin', $data);
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
	
					// Inserta itotin
					$mSQL = '
						INSERT INTO itotin (tipo_doc, numero, codigo, descrip, transac, usuario, estampa, hora, cantidad, larga, precio, impuesto, importe, recibodc )
						SELECT tipo_doc, "'.$nroex.'" numero, codigo, descrip, transac, usuario, estampa, hora, cantidad, larga, precio, impuesto, importe, recibodc  
						FROM itotin 
						WHERE tipo_doc="ND" AND numero="'.$smov['numero'].'" ';
					$this->db->query($mSQL);

				
					// Hace una NC que paga la ND
					$data=array();
					$data['cod_cli']   = $smov['cod_cli'];
					$data['nombre']    = $smov['nombre'];
					$data['tipo_doc']  = 'NC';
					$data['numero']    = $nroex;
					$data['fecha']     = $smov['fecha'];
					$data['monto']     = $smov['monto'];
					$data['impuesto']  = 0;
					$data['abonos']    = $smov['monto'];
					$data['vence']     = $smov['fecha'];
					$data['tipo_ref']  = 'ND';
					$data['num_ref']   = $smov['num_ref'];
					$data['vendedor']  = $smov['vendedor'];
					$data['observa1']  = $smov['observa1'];
					$data['observa2']  = $smov['observa2'];
					$data['fecha_op']  = $smov['fecha_op'];
					$data['control']   = $control;
					$data['transac']   = $transac;
					$data['usuario']   = $smov['usuario'];
					$data['estampa']   = $smov['estampa'];
					$data['hora']      = $smov['hora']; 
					$data['codigo']    = $smov['codigo'];
					$data['descrip']   = $smov['descrip'];
					$data['exento']    = $smov['exento'];
					$data['tasa']      = 0;
					$data['reducida']  = 0;
					$data['sobretasa'] = 0;
					$data['montasa']   = 0;
					$data['monredu']   = 0;
					$data['monadic']   = 0;
					$data['reduiva']   = 0;
					$data['rebamonto'] = 0;
	
					$mSQL = $this->db->insert_string('smov', $data);
					$ban=$this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
					
					// Cambia la transaccion de los nuevos
					$this->db->query('UPDATE smov   SET transac="'.$transac.'" WHERE id='.$smov['id']);
					$this->db->query('UPDATE otin   SET transac="'.$transac.'" WHERE id='.$otin['id']);
					$this->db->query('UPDATE itotin SET transac="'.$transac.'" WHERE numero='.$otin['numero']);
				
			} else {
				$rt['msj']    = 'Registro no encontrado';
				echo json_encode($rt);
			}
		} else {
			$rt['msj']    = 'Registro no encontrado';
			echo json_encode($rt);
		}
	}


	//******************************************************************
	// Movimiento de Ajuste
	//
	function fajuste(){
		$this->load->library('validation');

		$rt=array('status'=>'B','msj'=>'');

		$cliente   = $this->input->post('cliente');
		$tipo_doc  = $this->input->post('tipo_doc');
		$monto     = floatval($this->input->post('monto'));
		$abonado   = floatval($this->input->post('abonado'));
		$fecha     = $this->input->post('fecha');
		$dbcliente = $this->db->escape($cliente);

		$rowval = $this->datasis->damerow("SELECT cliente, nombre FROM scli WHERE cliente=${dbcliente}");
		if(empty($rowval)){
			echo 'Registro de Cliente no encontrado';
			return false;
		}

		if($tipo_doc != 'NC' && $tipo_doc != 'ND'){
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
		$numero   = 'A'.$this->datasis->fprox_numero('najuste',-1);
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
		$data['impuesto'] = 0;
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
	// Para atender solo anticipos en clientes sin movimiento
	function cclia($id_scli){
		$id_scli = intval($id_scli);
		$cliente = $this->datasis->dameval("SELECT cliente FROM scli WHERE id=${id_scli}");

		$mSQL = '
		SELECT COUNT(*) 
		FROM smov a 
		LEFT JOIN sfac c ON a.transac=c.transac AND a.numero=c.numero AND ((a.tipo_doc="FC" AND c.tipo_doc="F") OR (a.tipo_doc="NC" AND c.tipo_doc="D"))
		WHERE a.cod_cli='.$this->db->escape($cliente).'
		AND a.monto > a.abonos AND a.tipo_doc IN ("FC","ND","GI")
		AND a.tipo_ref !="NE"';
		$hay = $this->datasis->dameval($mSQL);
		if ($hay > 0){
		   echo '<h1>Este cliente puede ser atendido por gestion</h1h1>';
		}else{
			$this->ccli($id_scli);
		}
	}


	//******************************************************************
	// Cobro a clientes
	function ccli($id_scli){
		$id_scli  = intval($id_scli);
		$gestion  = intval($this->input->post('gestion'));
		$itcambio = floatval($this->input->post('itcambio'));
		$mdolar   = 0;
		$gecli    = array();
		$saldot   = 0;
		$monto    = 0;
		if ( $gestion > 0){
			$hay = $this->datasis->dameval('SELECT count(*) FROM gecli WHERE id='.$gestion);
			if ( $hay > 0 ){
				$gecli     = $this->datasis->damereg('SELECT * FROM gecli WHERE id='.$gestion);
				$dbscli    = intval($gecli['cliente']);
				$scli      = $this->datasis->damerow("SELECT * FROM scli WHERE id=${dbscli}");
				$dbcliente = $this->db->escape($scli['cliente']);
				$mdolar    = $gecli['mdolar'];
				$saldot    = $this->datasis->saldoclitot($scli['cliente']);

				// Revisa si existe la getion
				$hay1  = $this->datasis->dameval('SELECT COUNT(*) saldo FROM itgecli a WHERE a.idgecli='.$gestion);
				if( $hay == 0){
					$rt=array(
						'status' =>'B',
						'mensaje'=>'El numero de gestion no existe o esta incompleta, anule y vueva a intentar',
						'pk'     =>null,
					);
					echo json_encode($rt);
					return;
				}
				$titgc = $this->datasis->dameval('SELECT sum(b.monto-b.abonos) saldo FROM itgecli a JOIN smov b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero WHERE b.cod_cli='.$dbcliente.' AND a.idgecli='.$gestion);

				// Calcula el monto indizado
				$query    = $this->db->query('SELECT a.*, b.monto, b.id idsmov, b.monto-b.abonos saldo, b.preabonod, c.mdolar FROM itgecli a JOIN gecli c ON a.idgecli=c.id JOIN smov b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero WHERE b.cod_cli='.$dbcliente.' AND a.idgecli='.$gestion);
				$saldoind = $titgc;
				if ($itcambio > 0){
					if($query->num_rows()>0){
						$saldoind = 0;
						foreach ($query->result() as $itgc){
							$idsmov     = $itgc->idsmov; 
							$razon      = $this->datasis->razoncli($idsmov, $gecli['fbanco']);
							$saldoind  += $this->datasis->saldocli($idsmov, $gecli['fbanco']);
						}
					}
				}
				// Cuando es en divisa
				if ( $mdolar > 0 ){
					$mdolar = $this->datasis->dameval('SELECT SUM(b.preabonod) mdolar FROM itgecli a JOIN gecli c ON a.idgecli=c.id JOIN smov b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero WHERE a.idgecli='.$gestion);
				}

				$monto  = $this->datasis->dameval('SELECT SUM(LEAST(b.preabono,(b.monto-b.abonos)))  monto  FROM itgecli a JOIN gecli c ON a.idgecli=c.id JOIN smov b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero WHERE a.idgecli='.$gestion);

				// Si el saldo total es mayor que el monto abonado
				if ( $saldot < $gecli['monto'] || $gecli['tipo_doc']=='AN' ){
					if ( $mdolar == 0 ){
						if( $saldoind < $gecli['monto'] ){
							$rt=array(
								'status' =>'A',
								'mensaje'=>'Se genero un Anticipo y se aplicaron a las facturas',
								'pk'     =>null,
							);
							echo json_encode($rt);
						}
					}
				}
			} else {
				$gestion = 0;
			}
		}

		$row = $this->datasis->damerow("SELECT cliente,nombre,rifci, cobrador, vendedor FROM scli WHERE id=${id_scli}");
		if(empty($row)){
			$rt=array(
				'status' =>'B',
				'mensaje'=>'No se encontro el cliente ',
				'pk'     =>null,
			);
			echo json_encode($rt);
			return;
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
				$rt=array(
					'status' =>'B',
					'mensaje'=>'El usuario debe tener registrado un cajero para poder usar este modulo',
					'pk'     =>null,
				);
				echo json_encode($rt);
				return;
			}
		}
		$this->rapyd->load('dataobject','datadetails');
		//$this->rapyd->uri->keep_persistence();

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

		$edit = new DataDetails('Cobro a cliente', $do);
		$edit->on_save_redirect=false;
		$edit->back_url = site_url('finanzas/ccli/filteredgrid');
		$edit->set_rel_title('itccli', 'Efecto <#o#>');
		$edit->set_rel_title('sfpa'  , 'Forma de pago <#o#>');

		$edit->pre_process('insert' , '_pre_ccli_insert');
		$edit->pre_process('update' , '_pre_ccli_update');
		$edit->pre_process('delete' , '_pre_ccli_delete');
		$edit->post_process('insert', '_post_ccli_insert');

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
		$edit->vendedor->style='width:150px;';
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
		if ($gestion > 0){
			$edit->fecdoc->insertValue=$gecli['fbanco'];
			$fecdoc = $gecli['fbanco'];
		} else {
			$edit->fecdoc->insertValue=date('Y-m-d');
			$fecdoc = date('Y-m-d');
		}

		$edit->monto = new inputField('Total','monto');
		$edit->monto->rule='max_length[17]|numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;
		$edit->monto->type='inputhidden';
		if ($monto > 0 ) $edit->monto->insertValue = $monto;

		$edit->montod = new inputField('Total $','montod');
		$edit->montod->rule='max_length[17]|numeric';
		$edit->montod->css_class='inputnum';
		$edit->montod->size =14;
		$edit->montod->maxlength =12;
		$edit->montod->type='inputhidden';
		if ($mdolar > 0 ) $edit->montod->insertValue = $mdolar;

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
		$edit->codigo->options('SELECT TRIM(codigo) AS cod, nombre FROM botr WHERE tipo="C" ORDER BY nombre');
		$edit->codigo->style='width:200px;';
		$edit->codigo->rule ='condi_required|callback_chobligatipo[NC]';

		$edit->nroex = new inputField('Ref. Externa','nroex');
		$edit->nroex->rule='max_length[15]';
		$edit->nroex->size =15;
		$edit->nroex->maxlength =15;

		$edit->depto = new  dropdownField ('Depto', 'depto');
		$edit->depto->option('','Seleccione un Departamento');
		$edit->depto->options('SELECT depto, CONCAT(depto," ",descrip) descrip FROM dpto WHERE tipo="G" ORDER BY depto');
		$edit->depto->style='width:150px;';
		$edit->depto->db_name='depto';

		$edit->sucursal = new  dropdownField ('Sucursal', 'sucursal');
		$edit->sucursal->option('','Seleccione una Sucursal');
		$edit->sucursal->options('SELECT codigo, CONCAT(codigo,\' \',sucursal) descrip FROM sucu ORDER BY sucursal');
		$edit->sucursal->style='width:100px;';
		$edit->sucursal->db_name='sucursal';

		$edit->moneref = new  dropdownField('Moneda', 'moneref');
		$edit->moneref->option('','Moneda');
		$edit->moneref->options('SELECT TRIM(moneda) AS c, TRIM(descrip) AS d FROM mone WHERE activo="S" AND omision="N" ORDER BY descrip');
		$edit->moneref->style='width:100px;background-color:#D5F5E3;';
		$edit->moneref->onchange='chmoneref()';

		$edit->usuario = new autoUpdateField('usuario' ,$this->secu->usuario(),$this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'    ,date('H:i:s'), date('H:i:s'));
		//$edit->fecha   = new autoUpdateField('fecha'   ,date('Ymd'), date('Ymd'));

		//Campos para ser usado en las NC
		$vreduiva = $this->datasis->traevalor('REDUIVA');
		if($vreduiva=='S'){
			$edit->reduiva = new inputField('','reduiva');
			$edit->reduiva->rule  = 'numeric';
			$edit->reduiva->type  = 'inputhidden';
			$edit->reduiva->insertValue = '0';
			//$edit->reduiva->showformat  = 'integer';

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

		//Fin de los campos a usar en las NC

		$edit->gestion = new hiddenField('','gestion');
		$edit->gestion->insertValue=$gestion;

		//**************************************************************
		//inicio detalle itccli
		$i = 0;
		$arr_ivas=$arr_parr=array();
		$edit->detail_expand_except('itccli');

		$sel = array('a.tipo_doc','a.numero','a.vence fecha','a.fecha emision','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.impuesto','a.reduiva','COALESCE(c.nfiscal,a.nfiscal) AS nfiscal','c.manual','a.reteiva','c.id AS sfacid','c.nromanual','DATEDIFF("'.$fecdoc.'",a.vence) dias, a.id');
		$this->db->select($sel);
		$this->db->from('smov AS a');
		$this->db->join('sfac AS c','a.transac=c.transac AND a.numero=c.numero AND ((a.tipo_doc="FC" AND c.tipo_doc="F") OR (a.tipo_doc="NC" AND c.tipo_doc="D"))','left');
		$this->db->where('a.cod_cli',$cliente);
		if(!empty($desde) && !empty($hasta) ){
			$this->db->where('a.fecha >=',human_to_dbdate($desde));
			$this->db->where('a.fecha <=',human_to_dbdate($hasta));
		}

		$transac = $edit->get_from_dataobjetct('transac');
		if($transac !== false) {
			$tipo_doc = $edit->get_from_dataobjetct('tipo_doc');
			$dbtransac= $this->db->escape($transac);
			$this->db->join('itccli AS b','a.tipo_doc = b.tipoccli AND a.numero=b.numccli AND a.transac='.$dbtransac);
			$this->db->where('a.tipo_doc',$tipo_doc);
		} else {
			$this->db->where('a.monto > a.abonos');
			$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
			$this->db->where('a.tipo_ref !=','NE');
		}

		$this->db->order_by('a.vence, a.numero');
		$query     = $this->db->get();

		$presaldo   = 0;
		$tpreabono  = 0;
		$presaldod  = 0;
		$tpreabonod = 0;
		$montoges   = 0;
		$totales    = array();
		if ( $gestion > 0){
			$montoges  = $this->datasis->dameval('SELECT monto-igtf monto FROM gecli WHERE id='.$gestion);
			$presaldo  = $this->datasis->dameval('SELECT SUM(preabono) FROM itgecli WHERE idgecli='.$gestion);
			$tpreabono = $presaldo;
			$mSQL = '
				SELECT c.monto, c.mdolar, sum(b.monto-b.abonos) saldo, SUM(a.preabono) preabono 
				FROM itgecli a 
				JOIN smov    b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero 
				JOIN gecli   c ON a.idgecli = c.id
				WHERE c.id='.$gestion;
			$totales = $this->datasis->damereg($mSQL);
		}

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
			$dias           = $row->dias;

			// Dolar a la Emision
			$emidolar = $this->datasis->tasafechaeu($row->emision);
			$hoydolar = $this->datasis->tasafechaeu($fecdoc);
			$razon    = $hoydolar/$emidolar;

			// Trae solo las preabonadas
			$itgecli  = 0; 
			$abono    = 0;
			$cambio   = 0;
			if ( $gestion > 0){
				$itgecli = $this->datasis->dameval('SELECT preabono FROM itgecli a JOIN gecli b ON a.idgecli=b.id WHERE a.idgecli='.$gestion.' AND a.numero="'.$row->numero.'" AND a.tipo_doc="'.$row->tipo_doc.'" AND b.status="A"');
				if( empty($itgecli) ){
					$itgecli = 0;
					//$esta = $this->datasis->dameval('SELECT count(*) FROM itgecli WHERE numero="'.$row->numero.'" AND tipo_doc="'.$row->tipo_doc.'"');
					//if ($esta > 0) continue;
				}
			}
			if ( $gestion > 0 && $presaldo <= 0 ) $itgecli = 0;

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
			
			//Numero de orden
			$snteorden = $this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
			if($snteorden=='S'){
				$numerodoc = $row->numero;
				$ordenn    = $this->datasis->dameval("SELECT orden FROM smov WHERE numero='$numerodoc' AND tipo_doc='ND'");
				$obj='orden_'.$i;
				$edit->$obj = new inputField('Orden',$obj);
				$edit->$obj->db_name='orden';
				$edit->$obj->rel_id = 'itccli';
				$edit->$obj->rule='max_length[12]';
				$edit->$obj->insertValue=$ordenn;
				$edit->$obj->size =12;
				$edit->$obj->maxlength =12;
				$edit->$obj->ind = $i;
				$edit->$obj->type='inputhidden';
			}

			$obj='fecha_'.$i;
			$edit->$obj = new dateonlyField('Fecha',$obj);
			$edit->$obj->db_name     = 'fecha';
			$edit->$obj->rel_id      = 'itccli';
			$edit->$obj->rule        = 'chfecha';
			$edit->$obj->size        = 10;
			$edit->$obj->maxlength   = 8;
			$edit->$obj->ind         = $i;
			$edit->$obj->type        = 'inputhidden';
			$edit->$obj->insertValue = $row->fecha;
			$edit->$obj->title       = 'Emitida: '.dbdate_to_human($row->emision);

			$obj='dias_'.$i;
			if( $row->dias > 0){
				$edit->$obj = new freeField($obj,$obj,'<span style="color:red;"><b>'.$row->dias.'</b></span>');
			} else {
				$edit->$obj = new freeField($obj,$obj,$row->dias);
			}

			$gesta = $this->buscagestion($row->tipo_doc, $row->numero );
			$obj='gestion_'.$i;
			if( $gesta > 0){
				if( $gesta == $gestion ){
					$edit->$obj = new freeField($obj,$obj,'<span style="background:#FBFF35;"><b>'.$gesta.'</b></span>');
				} else {
					$edit->$obj = new freeField($obj,$obj,$gesta);
				}
	
			} else {
				$edit->$obj = new freeField($obj,$obj,'-');
			}

			// Calcula los saldos con diferencia en cambio
			$cambio = 0;
			$saldoa = 0;

			if($mdolar==0){
				if ($emidolar < $hoydolar){
					if ( $gestion > 0 ){
						if( $row->dias > 0){
							// Calcula Saldo + ND
							$saldoa = round($itgecli*$razon,2);
							$cambio = $saldoa - $itgecli;
						} else {
							$cambio    = 0;
							$saldoa    = $itgecli;
						}
						
						if ($presaldo < $saldoa ){
							// Ajusta al saldo
							if( $row->dias > 0){
								$saldoa   = $presaldo;
								$itgecli  = round($presaldo/$razon,2);
								$cambio   = $saldoa - $itgecli;
								$presaldo = 0;
							} else {
								$saldoa   = $presaldo;
								$itgecli  = $presaldo;
								$cambio   = 0;
								$presaldo = 0;
							}
						} else {
							$presaldo -= $saldoa;
						}
					}
				}
			}
			$edit->$obj->ind = $i;
				
			$obj='monto_'.$i;
			$edit->$obj = new inputField('Monto',$obj);
			$edit->$obj->db_name    = 'monto';
			$edit->$obj->rel_id     = 'itccli';
			$edit->$obj->rule       = 'max_length[18]|numeric';
			$edit->$obj->css_class  = 'inputnum';
			$edit->$obj->size       = 20;
			$edit->$obj->insertValue= $row->monto;
			$edit->$obj->maxlength  = 18;
			$edit->$obj->ind        = $i;
			$edit->$obj->showformat ='decimal';
			$edit->$obj->type='inputhidden';

			$obj='saldo_'.$i;
			$edit->$obj = new freeField($obj,$obj,'<div id="saldo_'.$i.'" data-value="'.$row->saldo.'" title="'.$row->saldo.'">'.nformat($row->saldo).'</div>');
			$edit->$obj->ind = $i;

			$obj='montod_'.$i;
			$edit->$obj = new freeField($obj,$obj,'<div id="montod_'.$i.'" data-value="'.round($row->monto/$emidolar,2).'" title="'.round($row->saldo/$emidolar,2).'">'.nformat(round($row->saldo/$emidolar,2)).'</div>');
			$edit->$obj->ind = $i;

			$obj='saldod_'.$i;
			$edit->$obj = new freeField($obj,$obj,'<div id="saldod_'.$i.'" data-value="'.round($row->saldo/$emidolar,2).'" title="'.round($row->saldo/$emidolar,2).'">'.nformat(round($row->saldo/$emidolar,2)).'</div>');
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
			if ($itgecli>0){
				if ( $itgecli > $row->monto )
					$itgecli = $row->monto;

				$edit->$obj->insertValue  = $itgecli;
			}

			if( $gesta == $gestion && $itgecli == 0 ){
				// Elimina la entrada de la gestion 
				$this->db->query('UPDATE smov SET preabono=0 WHERE tipo_doc="'.$row->tipo_doc.'" AND numero="'.$row->numero.'" ');
			}

			if($mdolar>0){
				$edit->$obj->type='inputhidden';
				$edit->$obj->insertValue  = $itgecli;
			} else {
				$edit->$obj->onfocus      = 'itsaldo(this,'.round($row->saldo,2).');';
			}

	        $obj='ppago_'.$i;
			$edit->$obj = new inputField('Pronto Pago',$obj);
			$edit->$obj->db_name      = 'ppago';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chppago[$i]";
			$edit->$obj->css_class    = ($row->tipo_doc=='ND')?'':'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style        = 'background-color:#D6EAF8';
			$edit->$obj->onchange     = "itppago(this,'$i');";
			if($row->tipo_doc=='ND'){
				$edit->$obj->style = 'display: none;';
			}

	        $obj='itcambio_'.$i;
			$edit->$obj = new inputField('Dif.Cambio',$obj);
			$edit->$obj->db_name      = 'cambio';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = "max_length[18]|numeric|callback_chcambio[$i]";
			//$edit->$obj->rule         = "max_length[18]|numeric|positive|callback_chcambio[$i]";

			//Permite cobrar diferencia en cambio a ND
			$smovdifnd='S'; //$this->datasis->traevalor('SMOVDIFND','(S/N)Permite cobrar diferencia en cambio para ND');
			$edit->$obj->css_class    = ($row->tipo_doc=='ND')?'':'inputnum';

			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style        = 'background-color:#D5F5E3';
			$edit->$obj->onkeyup      = 'totaliza();';

			if(!empty($totales)){ 
				if($totales['mdolar']>0) $cambio = 0;
			}

			if ($cambio>0){
				$edit->$obj->insertValue  = round($cambio,2);
			}

			if($mdolar>0)
				$edit->$obj->type='inputhidden';
			else
				$edit->$obj->onfocus = 'itcambio(this);';

			//Permite cobrar diferencia en cambio a ND
			if($row->tipo_doc=='ND'){
				$edit->$obj->style = 'display: none;';
			}
			$i++;
		}
		
		$edit->tipo_doc = new  dropdownField('Tipo doc.', 'tipo_doc');
		if($i>0){
			$edit->tipo_doc->option('AB','Abono');
			$edit->tipo_doc->option('NC','Nota Credito');
		}else{
			$edit->tipo_doc->insertValue='AN';
		}
		if ($gestion > 0){
			if ($gecli['tipo_doc'] == 'AN') $edit->tipo_doc->insertValue='AN';
		}
		
		$edit->tipo_doc->option('AN','Anticipo');
		$edit->tipo_doc->style='width:100px;';
		$edit->tipo_doc->onchange='chtipodoc()';
		$edit->tipo_doc->rule ='enum[AB,NC,AN]|required';

		//**************************************************************
		//fin de campos para detalle,inicio detalle2 sfpa
		$edit->tipo = new  dropdownField('Tipo <#o#>', 'tipo_<#i#>');
		$edit->tipo->option('','Ninguno');
		$edit->tipo->options('SELECT tipo, nombre FROM tarjeta WHERE activo="S" AND tipo NOT IN ("FD","RP") ORDER BY nombre');
		$edit->tipo->db_name  = 'tipo';
		$edit->tipo->rel_id   = 'sfpa';
		$edit->tipo->style    = 'width:100px;';
		$edit->tipo->rule     = 'condi_required|callback_chsfpatipo[<#i#>]';
		$edit->tipo->onchange = 'sfpatipo(<#i#>)';
		if($gestion>0){
			$edit->tipo->insertValue = $gecli['fpago'];
		} else {
			$edit->tipo->insertValue='EF';
		}

		$edit->moneda = new inputField('Moneda <#o#>', 'moneda_<#i#>');
		$edit->moneda->db_name   = 'moneda';
		$edit->moneda->rel_id    = 'sfpa';
		$edit->moneda->size      = 4;
		$edit->moneda->rule      = '';
		$edit->moneda->status    = 'modify';
		if($gestion>0){
			$edit->moneda->insertValue = $this->datasis->dameval('SELECT moneda FROM tarjeta WHERE tipo="'.$gecli['fpago'].'"');
		} else {
			$edit->moneda->insertValue = 'VES';
		}

		$edit->percep = new hiddenField('Percepcion <#o#>', 'percep_<#i#>');
		$edit->percep->size     = 8;
	    $edit->percep->db_name  = 'percepcion';
		$edit->percep->rel_id   = 'sfpa';
		$edit->percep->rule     = '';
		$edit->percep->css_class = 'inputnum';
		$edit->percep->status = 'modify';
		
		$edit->igtf = new inputField('IGTF <#o#>', 'igtf_<#i#>');
		$edit->igtf->size      = 8;
		$edit->igtf->db_name   = 'igtf';
		$edit->igtf->rel_id    = 'sfpa';
		$edit->igtf->css_class = 'inputnum';
		$edit->igtf->rule      = '';
		$edit->igtf->status    = 'modify';
		$edit->igtf->readonly  = true;
		$edit->igtf->type      = 'inputhidden';

		$edit->numref = new inputField('Numero <#o#>', 'num_ref_<#i#>');
		$edit->numref->size     = 12;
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
		WHERE cod_banc<>"CAJ" AND activo="S"
		UNION ALL
		SELECT codbanc,CONCAT_WS(" ",codbanc,TRIM(banco),numcuent) FROM banc
		WHERE tbanco <> "CAJ" ORDER BY nomb_banc');

		$edit->banco->db_name = 'banco';
		$edit->banco->rel_id  = 'sfpa';
		$edit->banco->style   = 'width:200px;';
		$edit->banco->rule    = 'condi_required|callback_chtipopago[<#i#>]';
		if($gestion>0){
			$edit->banco->insertValue = $gecli['codbanc'];
		}

		$multimon = 'S';

		$edit->cambio = new hiddenField('Cambio <#o#>', 'cambio_<#i#>');
		$edit->cambio->db_name   = 'cambio';
		$edit->cambio->rel_id    = 'sfpa';
		$edit->cambio->showformat ='decimal';
		//$edit->cambio->rule      = 'callback_chreqmon';

		$edit->montodiv = new inputField('Monto <#o#>', 'montodiv_<#i#>');
		$edit->montodiv->db_name   = 'montodiv';
		$edit->montodiv->css_class = 'inputnum';
		$edit->montodiv->rel_id    = 'sfpa';
		$edit->montodiv->size      = 12;
		$edit->montodiv->showformat= 'decimal';
		$edit->montodiv->onkeyup   = 'montodivchan(<#i#>);';
		if($mdolar>0){
			$edit->montodiv->insertValue = $mdolar;
		}

		$edit->requerido = new inputField('Requerido <#o#>', 'requerido_<#i#>');
		$edit->requerido->db_name   = 'montod';
		$edit->requerido->rel_id    = 'sfpa';
		$edit->requerido->size      = 12;
		$edit->requerido->readonly  = true;
		$edit->requerido->type  = 'inputhidden';
		$edit->requerido->showformat= 'decimal';
		$edit->requerido->status    = 'modify';

		$edit->itmonto = new inputField('Monto <#o#>', 'itmonto_<#i#>');
		$edit->itmonto->db_name     = 'monto';
		$edit->itmonto->css_class   = 'inputnum';
		$edit->itmonto->rel_id      = 'sfpa';
		$edit->itmonto->size        = 12;
		//$edit->itmonto->rule        = 'condi_required|callback_positivo[<#i#>]|callback_chmontosfpa[<#i#>]';
		$edit->itmonto->showformat  = 'decimal';
		$edit->itmonto->onkeyup     = 'sfpabolivar(<#i#>)';
		$edit->itmonto->autocomplete= false;


		//**************************************************************
		// Fin detalle 2 (sfpa)
		if(!empty($this->_url)) $edit->_process_uri=$this->_url; //Necesario cuando se crea desde presupuesto

		$edit->buttons('add_rel');
		$edit->build();

		if($edit->on_success()){
			$rt=array(
				'status' =>'A',
				'mensaje'=>'Registro guardado',
				'pk'     =>$edit->_dataobject->pk
			);
			//$this->db->query("UPDATE smov SET monto=monto+cambio WHERE tipo_doc='AB'");
			echo json_encode($rt);
		}else{
			if($this->genesal){
				$conten['cobrane']   = 'N';
				$conten['cana']      = $i;
				$conten['form']      = & $edit;
				$conten['title']     = heading("Cobro a cliente: (${cliente}) ${scli_nombre} ${scli_rif}");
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


	//******************************************************************
	// Cobro a clientes N.E.
	function ccline($id_scli){
		$id_scli  = intval($id_scli);
		$gestion  = 0;
		$itcambio = floatval($this->input->post('itcambio'));
		$mdolar   = 0;
		$gecli    = array();
		$saldot   = 0;
		$monto    = 0;

		$mSQL = "
			SELECT cliente,nombre,rifci, cobrador, vendedor 
			FROM scli 
			WHERE id=${id_scli}";
		$row = $this->datasis->damerow($mSQL);
		if(empty($row)){
			$rt=array(
				'status' =>'B',
				'mensaje'=>'No se encontro el cliente ',
				'pk'     =>null,
			);
			echo json_encode($rt);
			return;
		}

		$cliente     = trim($row['cliente']);
		$dbcliente   = $this->db->escape($cliente);
		$scli_nombre = trim($row['nombre']);
		$scli_rif    = trim($row['rifci']);
		$cobrador    = trim($row['cobrador']);
		$vendedor    = trim($row['vendedor']);

		$desde = $this->input->post('desde');
		$hasta = $this->input->post('hasta');

		$cajero = $this->secu->getcajero();
		if(empty($cajero)){
			$cajero = $this->input->post('cajero');
			if(empty($cajero)){
				$rt = array(
					'status' =>'B',
					'mensaje'=>'El usuario debe tener registrado un cajero para poder usar este modulo',
					'pk'     =>null,
				);
				echo json_encode($rt);
				return;
			}
		}
		$this->rapyd->load('dataobject','datadetails');
		$this->rapyd->uri->keep_persistence();

		$do = new DataObject('smov');
		$do->rel_one_to_many('itccli', 'itccli', array(
			'tipo_doc' => 'tipoccli',
			'numero'   => 'numccli',
			'cod_cli'  => 'cod_cli',
			'transac'  => 'transac',)
		);
		$do->rel_one_to_many('sfpa'  , 'sfpa'  , array(
			'transac'  => 'transac',
			'numero'   => 'numero',
			'tipo_doc' => 'tipo_doc')
		);
		$do->order_by('itccli','itccli.fecha');

		$edit = new DataDetails('Cobro a cliente', $do);
		$edit->on_save_redirect=false;
		$edit->back_url = site_url('finanzas/ccli/filteredgrid');
		$edit->set_rel_title('itccli', 'Efecto <#o#>');
		$edit->set_rel_title('sfpa',   'Forma de pago <#o#>');

		$edit->pre_process('insert',  '_pre_ccli_insert');
		$edit->pre_process('update',  '_pre_ccli_update');
		$edit->pre_process('delete',  '_pre_ccli_delete');
		$edit->post_process('insert', '_post_ccli_insert');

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
		$edit->fecdoc->insertValue=date('Y-m-d');
		$edit->fecdoc->calendar = false;
		$edit->fecdoc->rule ='chfecha|chfechafut|required|callback_chcierre';
		$fecdoc = date('Y-m-d');

		$edit->monto = new inputField('Total','monto');
		$edit->monto->rule='max_length[17]|numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =19;
		$edit->monto->maxlength =17;
		$edit->monto->type='inputhidden';
		if ($monto > 0 ) $edit->monto->insertValue = $monto;
		
		$edit->montod = new inputField('Total $','montod');
		$edit->montod->rule='max_length[17]|numeric';
		$edit->montod->css_class='inputnum';
		$edit->montod->size =14;
		$edit->montod->maxlength =12;
		$edit->montod->type='inputhidden';
		$edit->montod->insertValue = 0;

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

		$edit->nroex = new inputField('Ref. Externa','nroex');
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

		$edit->moneref = new  dropdownField('Moneda', 'moneref');
		$edit->moneref->option('','Moneda');
		$edit->moneref->options('SELECT TRIM(moneda) AS c, TRIM(descrip) AS d FROM mone WHERE activo="S" AND omision="N" ORDER BY descrip');
		$edit->moneref->style='width:100px;background-color:#D5F5E3;';
		$edit->moneref->onchange='chmoneref()';

		$edit->usuario = new autoUpdateField('usuario' ,$this->secu->usuario(),$this->secu->usuario());
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'    ,date('H:i:s'), date('H:i:s'));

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

		//Fin de los campos a usar en las NC

		$edit->gestion = new hiddenField('','gestion');
		$edit->gestion->insertValue=$gestion;

		// inicio detalle itccli  ccline
		$i=0;
		$arr_ivas=$arr_parr=array();
		$edit->detail_expand_except('itccli');

		$sel=array('a.tipo_doc','a.numero','a.vence fecha','a.fecha emision','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.impuesto','a.reduiva','COALESCE(c.nfiscal,a.nfiscal) AS nfiscal','c.manual','a.reteiva','c.id AS sfacid','c.nromanual','DATEDIFF("'.$fecdoc.'",a.vence) dias, a.id');
		$this->db->select($sel);
		$this->db->from('smov AS a');
		$this->db->join('sfac AS c','a.transac=c.transac AND a.numero=c.numero AND ((a.tipo_doc="FC" AND c.tipo_doc="F") OR (a.tipo_doc="NC" AND c.tipo_doc="D"))','left');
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
			$this->db->where_in('a.tipo_doc',array('ND'));
			$this->db->where('a.tipo_ref','NE');
		}
		$this->db->order_by('a.fecha');
		$query = $this->db->get();
		
		$presaldo   = 0;
		$tpreabono  = 0;
		$presaldod  = 0;
		$tpreabonod = 0;
		$montoges   = 0;
		$totales    = array();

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
			$row->reteiva   = ($row->tipo_doc=='FC')? floatval($row->reteiva): 0;
			$dias           = $row->dias;

			// Dolar a la Emision
			$emidolar = $this->datasis->tasafechaeu($row->emision);
			$hoydolar = $this->datasis->tasafechaeu($fecdoc);
			$razon    = $hoydolar/$emidolar;

			// Trae solo las preabonadas
			$itgecli  = 0; 
			$abono    = 0;
			$cambio   = 0;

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

			// Numero de orden  ccline
			$snteorden = $this->datasis->traevalor('SNTEPASAORDEN','(S/N)Envia campo orden a cxc y la muestra en el cobro a cliente');
			if($snteorden=='S'){
				$numerodoc = $row->numero;
				$ordenn    = $this->datasis->dameval("SELECT orden FROM smov WHERE numero='$numerodoc' AND tipo_doc='ND'");
				$obj='orden_'.$i;
				$edit->$obj = new inputField('Orden',$obj);
				$edit->$obj->db_name='orden';
				$edit->$obj->rel_id = 'itccli';
				$edit->$obj->rule='max_length[12]';
				$edit->$obj->insertValue=$ordenn;
				$edit->$obj->size =12;
				$edit->$obj->maxlength =12;
				$edit->$obj->ind = $i;
				$edit->$obj->type='inputhidden';
			}

			$obj='fecha_'.$i;
			$edit->$obj = new dateonlyField('Fecha',$obj);
			$edit->$obj->db_name     = 'fecha';
			$edit->$obj->rel_id      = 'itccli';
			$edit->$obj->rule        = 'chfecha';
			$edit->$obj->size        = 10;
			$edit->$obj->maxlength   = 8;
			$edit->$obj->ind         = $i;
			$edit->$obj->type        = 'inputhidden';
			$edit->$obj->insertValue = $row->fecha;
			$edit->$obj->title       = 'Emitida: '.dbdate_to_human($row->emision);

			$obj='dias_'.$i;
			if( $row->dias > 0){
				$edit->$obj = new freeField($obj,$obj,'<span style="color:red;"><b>'.$row->dias.'</b></span>');
			} else {
				$edit->$obj = new freeField($obj,$obj,$row->dias);
			}

			$gesta = $this->buscagestion($row->tipo_doc, $row->numero );
			$obj='gestion_'.$i;
			$edit->$obj = new freeField($obj,$obj,'-');
			$edit->$obj->ind = $i;

			// Calcula los saldos con diferencia en cambio
			$cambio = 0;
			$saldoa = 0;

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
			$edit->$obj = new freeField($obj,$obj,'<div id="saldo_'.$i.'" data-value="'.$row->saldo.'" title="'.$row->saldo.'">'.nformat($row->saldo).'</div>');
			$edit->$obj->ind = $i;

			$obj='montod_'.$i;
			$edit->$obj = new freeField($obj,$obj,'<div id="montod_'.$i.'" data-value="'.round($row->monto/$emidolar,2).'" title="'.round($row->saldo/$emidolar,2).'">'.nformat(round($row->saldo/$emidolar,2)).'</div>');
			$edit->$obj->ind = $i;

			$obj='saldod_'.$i;
			$edit->$obj = new freeField($obj,$obj,'<div id="saldod_'.$i.'" data-value="'.round($row->saldo/$emidolar,2).'" title="'.round($row->saldo/$emidolar,2).'">'.nformat(round($row->saldo/$emidolar,2)).'</div>');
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
			$edit->$obj->onfocus      = 'itsaldo(this,'.round($row->saldo,2).');';
			//$edit->$obj->onkeyup	  = 'cambiabs(this);';
			
	        $obj='ppago_'.$i;
			$edit->$obj = new inputField('Pronto Pago',$obj);
			$edit->$obj->db_name      = 'ppago';
			$edit->$obj->rel_id       = 'itccli';
			$edit->$obj->rule         = 'max_length[18]|numeric|positive|callback_chppago[$i]';
			$edit->$obj->css_class    = ($row->tipo_doc=='ND')?'':'inputnum';
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style = 'background-color:#D6EAF8';
			$edit->$obj->onchange     = "itppago(this,'$i');";
			if($row->tipo_doc=='ND'){
				$edit->$obj->style = 'display: none;';
			}

	        $obj='itcambio_'.$i;
			$edit->$obj          = new inputField('Dif.Cambio',$obj);
			$edit->$obj->db_name = 'cambio';
			$edit->$obj->rel_id  = 'itccli';
			$edit->$obj->rule    = 'max_length[18]|numeric|callback_chcambio[$i]';

			//Permite cobrar diferencia en cambio a ND  ccline
			$smovdifnd = $this->datasis->traevalor('SMOVDIFND','(S/N)Permite cobrar diferencia en cambio para ND');
			$edit->$obj->css_class    = ($row->tipo_doc=='ND')?'':'inputnum';
			
			$edit->$obj->showformat   = 'decimal';
			$edit->$obj->autocomplete = false;
			$edit->$obj->disable_paste= true;
			$edit->$obj->size         = 15;
			$edit->$obj->maxlength    = 18;
			$edit->$obj->ind          = $i;
			$edit->$obj->style        = 'background-color:#D5F5E3';
			$edit->$obj->onkeyup      = 'totaliza();';

			if(!empty($totales))
				if($totales['mdolar']>0) $cambio = 0;

			if($cambio>0)
				$edit->$obj->insertValue  = round($cambio,2);

			if($mdolar>0)
				$edit->$obj->type='inputhidden';
			else
				$edit->$obj->onfocus = 'itcambio(this);';


			// Permite cobrar diferencia en cambio a ND
			if($row->tipo_doc=='ND'){
				$edit->$obj->style = 'display: none;';
			}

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

		//******************************************************
		//fin de campos para detalle,inicio detalle2 sfpa ccline

		$edit->tipo = new  dropdownField('Tipo <#o#>', 'tipo_<#i#>');
		$edit->tipo->option('','Ninguno');
		$edit->tipo->options('SELECT tipo, nombre FROM tarjeta WHERE activo=\'S\' AND tipo NOT IN (\'FD\',\'RP\') ORDER BY nombre');
		$edit->tipo->db_name  = 'tipo';
		$edit->tipo->rel_id   = 'sfpa';
		$edit->tipo->style    = 'width:160px;';
		$edit->tipo->rule     = 'condi_required|callback_chsfpatipo[<#i#>]';
		$edit->tipo->insertValue='EF';
		$edit->tipo->onchange = 'sfpatipo(<#i#>)';

		$edit->moneda = new inputField('Moneda <#o#>', 'moneda_<#i#>');
		$edit->moneda->db_name   = 'moneda';
		$edit->moneda->rel_id    = 'sfpa';
		$edit->moneda->size      = 4;
		$edit->moneda->rule      = '';
		$edit->moneda->status    = 'modify';
		$edit->moneda->insertValue = 'VES';

		$edit->percep = new hiddenField('Percepcion <#o#>', 'percep_<#i#>');
		$edit->percep->size     = 8;
	    $edit->percep->db_name  = 'percepcion';
		$edit->percep->rel_id   = 'sfpa';
		$edit->percep->rule     = '';
		$edit->percep->css_class = 'inputnum';
		$edit->percep->status = 'modify';

		$edit->igtf = new inputField('IGTF <#o#>', 'igtf_<#i#>');
		$edit->igtf->size      = 8;
		$edit->igtf->db_name   = 'igtf';
		$edit->igtf->rel_id    = 'sfpa';
		$edit->igtf->css_class = 'inputnum';
		$edit->igtf->rule      = '';
		$edit->igtf->status    = 'modify';
		$edit->igtf->readonly  = true;
		$edit->igtf->type      = 'inputhidden';

		$edit->numref = new inputField('Numero <#o#>', 'num_ref_<#i#>');
		$edit->numref->size     = 15;
		$edit->numref->maxlength= 12;
		$edit->numref->db_name  = 'num_ref';
		$edit->numref->rel_id   = 'sfpa';
		$edit->numref->rule     = 'trim|condi_required|callback_chtipo[<#i#>]';

		$edit->banco = new dropdownField('Banco <#o#>', 'banco_<#i#>');
		$edit->banco->option('','Ninguno');
		$edit->banco->options('
		SELECT cod_banc, CONCAT(cod_banc," ",nomb_banc) nomb_banc FROM tban 
		WHERE cod_banc<>"CAJ" AND activo="S"
		UNION ALL
		SELECT codbanc,CONCAT_WS(" ",codbanc,TRIM(banco),numcuent) FROM banc
		WHERE tbanco <> "CAJ" ORDER BY nomb_banc');

		$edit->banco->db_name='banco';
		$edit->banco->rel_id ='sfpa';
		$edit->banco->style  ='width:200px;';
		$edit->banco->rule   = 'condi_required|callback_chtipopago[<#i#>]';

		$multimon = 'S';

		$edit->cambio = new hiddenField('Cambio <#o#>', 'cambio_<#i#>');
		$edit->cambio->db_name   = 'cambio';
		$edit->cambio->rel_id    = 'sfpa';
		$edit->cambio->showformat ='decimal';

		$edit->montodiv = new inputField('Monto <#o#>', 'montodiv_<#i#>');
		$edit->montodiv->db_name   = 'montodiv';
		$edit->montodiv->css_class = 'inputnum';
		$edit->montodiv->rel_id    = 'sfpa';
		$edit->montodiv->size      = 12;
		$edit->montodiv->showformat= 'decimal';
		$edit->montodiv->onkeyup   = 'montodivchan(<#i#>);';
		if($mdolar>0){
			$edit->montodiv->insertValue = $mdolar;
		}

		$edit->requerido = new inputField('Requerido <#o#>', 'requerido_<#i#>');
		$edit->requerido->db_name   = 'montod';
		$edit->requerido->rel_id    = 'sfpa';
		$edit->requerido->size      = 12;
		$edit->requerido->readonly  = true;
		$edit->requerido->type  = 'inputhidden';
		$edit->requerido->showformat= 'decimal';
		$edit->requerido->status    = 'modify';

		$edit->itmonto = new inputField('Monto <#o#>', 'itmonto_<#i#>');
		$edit->itmonto->db_name     = 'monto';
		$edit->itmonto->css_class   = 'inputnum';
		$edit->itmonto->rel_id      = 'sfpa';
		$edit->itmonto->size        = 12;
		$edit->itmonto->showformat  = 'decimal';
		$edit->itmonto->onkeyup     = 'sfpabolivar(<#i#>)';
		$edit->itmonto->autocomplete= false;

		//*****************************
		// Fin detalle 2 (sfpa)  ccline
		if(!empty($this->_url)) $edit->_process_uri=$this->_url; //Necesario cuando se crea desde presupuesto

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
			if($this->genesal){
				$conten['cobrane'] = 'S';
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


	//******************************************************************
	//
	function _pre_ccli_insert($do){
		$cajero   = $this->secu->getcajero();
		$sucursal = $this->secu->getsucursal();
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
		$itabono = $sfpamonto=$ppagomonto=$impuesto=$ppimpuesto=$itcambio=0;
		$dbcod_cli=$this->db->escape($cod_cli);
		$this->ppagodata=$ivadata=array(
			'montasa'   => 0,
			'monredu'   => 0,
			'monadic'   => 0,
			'tasa'      => 0,
			'reducida'  => 0,
			'sobretasa' => 0,
			'exento'    => 0,
			'reduiva'   => 0,
			'rebamonto' => 0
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

		$arr_civa = array();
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
			$do->set('montasa',   0);
			$do->set('monredu',   0);
			$do->set('monadic',   0);
			$do->set('tasa',      0);
			$do->set('reducida',  0);
			$do->set('sobretasa', 0);
			$do->set('exento',    0);
			$do->set('rebamonto', 0);
			$do->set('reduiva',   0);
		}

		$mSQL = '
			SELECT nombre, rifci, dire11, dire12 
			FROM scli 
			WHERE cliente='.$this->db->escape($cliente);
		$rrow = $this->datasis->damerow($mSQL);
		if($rrow!=false){
			$do->set('nombre',$rrow['nombre']);
			$do->set('dire1' ,$rrow['dire11']);
			$do->set('dire2' ,$rrow['dire12']);
		}

		$itfecha = '';
		$rcana   = 0;
		$cfecha  = intval(str_replace('-','',$fecha));

		//Totaliza el abonado
		$rel  = 'itccli';
		$cana = $do->count_rel($rel);
		$dban = 'N';
		$jj   = array();
		$jj[] = 'XXnnnnnnnn';
		for($i = 0;$i < $cana; $i++){
			$ittipo   = $do->get_rel($rel, 'tipo_doc', $i);
			$itnumero = $do->get_rel($rel, 'numero',   $i);
			$dban 	  = 'N';

			$itaabono = $do->get_rel($rel, 'abono',  $i);
			$pppago   = $do->get_rel($rel, 'ppago',  $i);
			$itccambio= $do->get_rel($rel, 'cambio', $i);

			// Busca repetidos
			if ( array_search($ittipo.$itnumero, $jj) ){
				$do->rel_rm($rel,$i);
			} else {
				if(empty($itaabono) || $itaabono==0){
					$do->rel_rm($rel,$i);
				}else{
					$jj[] = $ittipo.$itnumero;
					$rcana++;
					$dbittipo   = $this->db->escape($ittipo);
					$dbitnumero = $this->db->escape($itnumero);
	
					$mSQL = "
						SELECT impuesto,monto,montasa,monredu,monadic,tasa,reducida,
						       sobretasa,exento,monto-abonos AS saldo,reduiva, fecha
						FROM smov 
						WHERE cod_cli=${dbcod_cli} AND 
						      tipo_doc=${dbittipo} AND 
						      numero=${dbitnumero}
					";

					$rrow = $this->datasis->damerow($mSQL);
					if(empty($rrow)){
						$do->error_message_ar['pre_ins']='Efecto inexistente '.$ittipo.$itnumero;
						return false;
					}
					if($tipo_doc=='NC'){
						$itreduiva = floatval($rrow['reduiva']);
						if($reduiva-$itreduiva<>0){
							$do->error_message_ar['pre_ins']='No puede afectar a un efecto con rebaja de iva diferente a la NC como el caso de '.$ittipo.$itnumero;
							return false;
						}
					}
					
					$titmontasa += floatval($rrow['montasa']);
					$titmonredu += floatval($rrow['monredu']);
					$titmonadic += floatval($rrow['monadic']);
					$titexento  += floatval($rrow['exento']);
	
					$do->set_rel($rel, 'fecha', $rrow['fecha'], $i);
					$demision = $this->datasis->tasafechaeu($rrow['fecha'], 'oficial');
					$do->set_rel($rel, 'abonod', round($itaabono/$demision,2), $i);
	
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

					if(empty($itccambio)){
						$do->set_rel($rel,'cambio',0,$i);
					}else{
						$itcambio += floatval($itccambio);
					}

					if(empty($pppago)){
						$do->set_rel($rel,'ppago',0,$i);
					}else{
						$ppagomonto += floatval($pppago);
					}
					$nnn= ' itaabono='.$itaabono.'  ';
				}
				if($ittipo=='AN') $dban = 'S';
			}
		}

		$itabono    = round($itabono,2);
		$titmontasa = round($titmontasa,2);
		$montasa    = round($montasa,2);

		//Validaciones para las NC
		if($tipo_doc=='NC'){
			$canaciva=0;
			foreach($arr_civa as $ff=>$vv){
				if($vv>0){ $canaciva++; }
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

		$soloncde = true; // Indica si la forma de pago no necesita cierre
		//Totaliza lo pagado
		$rel     ='sfpa';
		$sumigtf = 0;
		$cana    = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$sfpatipo   = trim($do->get_rel($rel, 'tipo', $i));
			$sfpamonto += $do->get_rel($rel, 'monto', $i);
			$sfpaigtf   = $do->get_rel($rel, 'igtf', $i);
			$sumigtf    = $sumigtf+$sfpaigtf;
			$mSQL       = 'SELECT cierre FROM tarjeta WHERE tipo="'.$sfpatipo.'"';
			$tipocta    = $this->datasis->dameval($mSQL);

			if($sfpatipo=='EF'){
				$do->set_rel($rel, 'banco' ,'', $i);
				$do->set_rel($rel, 'numero','', $i);
			}
			$do->set_rel($rel, 'fecha',$fecha, $i);

			if ($tipocta == 'S' ){
				$soloncde = false;
			}
		}

		$sfpamonto=round($sfpamonto,2);

		//Realiza las validaciones
		$this->load->library('validation');

		//Valida el estado del cajero si la plata entra en caja
		if(!$soloncde){
			$rt = $this->validation->cajerostatus($cajero);
			if(!$rt){
				$do->error_message_ar['pre_ins']='El cajero usado ('.$cajero.') esta cerrado para esta fecha';
				return false;
			}

			//Chequea si el cajero no esta cerrado para la fecha
			if(in_array($tipo_doc,array('AN','AB'))){
				$dbcajero = $this->db->escape($cajero);
				$dbfecha  = $this->db->escape($fecha);
				$mSQL = "
					SELECT COUNT(*) AS cana 
					FROM rcaj 
					WHERE cajero=${dbcajero} AND fecha=${dbfecha}";

				$cana = intval($this->datasis->dameval($mSQL));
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
				$itabono = $sfpamonto;
			}
		}else{
			if(abs(($sfpamonto-$sumigtf)-($itabono+$itcambio))>0.01){
				if($dban=='N'){
					$mtotal  = $itabono+$itcambio;
					$mtotals = $sfpamonto-$sumigtf;
					$nnn     = abs(($sfpamonto-$sumigtf)-($itabono+$itcambio));
					$do->error_message_ar['pre_ins']='El monto cobrado ('.$mtotals.') no coincide con el monto de la la transaccion ('.$mtotal.')   Dif:'.$nnn;
					return false;
				}
			}
			if($itabono==0){
				$do->error_message_ar['pre_ins']='Un Abono tiene que estar relacionado con una deuda, de lo contrario seria un anticipo.';
				return false;
			}
		}
		//fin de las validaciones
		$do->set('monto',$itabono+$itcambio-$sumigtf);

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
			$control = $this->datasis->fprox_numero('nsmov');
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
				$dbsucu = $this->db->escape($sucursal);
				$prefijo= trim($this->datasis->dameval("SELECT prefijo FROM sucu WHERE codigo=${dbsucu}"));
				if((preg_match('/^[a-zA-Z0-9]+$/',$prefijo)==0) || (preg_match('/^0+$/',$prefijo)>0)){
					$prefijo='';
				}
			}

			$bcontador = 'nccli'.$prefijo;
			$antnum    = $this->datasis->fant_sql($bcontador);
			//Verifica que sea consecutivo
			if(intval($antnum) > 0){
				$dbantnum = $this->db->escape($antnum);
				$sql = "SELECT COUNT(*) AS n FROM smov WHERE tipo_doc='NC' AND numero=${dbantnum}";
				$num = $this->datasis->dameval($sql);
				$num = intval($num);

				$daaanul    = $antnum;
				$daaanul[0] = 'D';
				$dbdaaanul  = $this->db->escape($daaanul);
				$sql  = "SELECT COUNT(*) AS n FROM sfac WHERE tipo_doc='X' AND numero=${dbdaaanul}";
				$nun  = $this->datasis->dameval($sql);
				$num += intval($nun);

				$sql  = "SELECT COUNT(*) AS n FROM sfac WHERE tipo_doc='D' AND numero=${dbantnum}";
				$nun  = $this->datasis->dameval($sql);
				$num += intval($nun);

				$sql  = "SELECT COUNT(*) AS n FROM smovanula WHERE tipo_doc='NC' AND numero=${dbantnum}";
				$nun  = $this->datasis->dameval($sql);
				$num += intval($nun);

				if($num==0){
					$canafac = $this->datasis->dameval("SELECT COUNT(*) AS a FROM sfac WHERE tipo_doc='D'");
					$canafac = intval($canafac);

					$canamov = $this->datasis->dameval("SELECT COUNT(*) AS a FROM smov WHERE tipo_doc='NC' AND transac IS NOT NULL AND transac<>''");
					$canamov = intval($canamov);
					if(($canafac+$canamov)>0){
						logusu('smov',"Problemas con la numeracion: TipoDoc: ${tipo_doc}, Ant-Numero: ${antnum}, Num: ${num}, CasaFac: ${canafac}, CanaSmov: ${canamov}");
						$do->error_message_ar['pre_ins']=$do->error_message_ar['pre_upd']='Problemas con la numeraci&oacute;n, solicite soporte ('.$antnum.')';
						return false;
					}
				}
			}
			//Fin de la verificaciocclin consecutiva

			$mnum   = $this->datasis->fprox_numero($bcontador);
			$len=strlen($prefijo);
			if($len>0){
				for($jj=0;$jj<$len;$jj++){
					$mnum[$jj]=$prefijo[$jj];
				}
			}

		}else{
			$mnum = $this->datasis->fprox_numero('nancli');
		}
		$do->set('vence',   $fecha);
		$do->set('numero',  $mnum);
		$do->set('transac', $transac);
		$do->set('control', $control);

		$rel     = 'itccli';
		$observa = $this->it_cambio = array();
		$cana    = $do->count_rel($rel);
		if($cana>0){
			$iis = array_keys($do->data_rel[$rel]);
			foreach($iis as $i){
				$itabono    = floatval($do->get_rel($rel, 'abono',  $i));
				$itccambio  = floatval($do->get_rel($rel, 'cambio', $i));
				$ittipo     = $do->get_rel($rel, 'tipo_doc', $i);
				$itnumero   = $do->get_rel($rel, 'numero'  , $i);
				$dbittipo   = $this->db->escape($ittipo);
				$dbitnumero = $this->db->escape($itnumero);

				$mSQL = "
					SELECT impuesto, monto, montasa, monredu, monadic, tasa, reducida,
						   sobretasa, exento, rebamonto 
					FROM smov 
					WHERE cod_cli = ${dbcod_cli}  AND 
						  tipo_doc= ${dbittipo}   AND 
						  numero  = ${dbitnumero}
				";
				$rrow = $this->datasis->damerow($mSQL);
				if(empty($rrow)){
					$do->error_message_ar['pre_ins']='Efecto inexistente '.$ittipo.$itnumero;
					return false;
				}
				$itimpuesto = floatval($rrow['impuesto']);
				$itmonto    = floatval($rrow['monto']);

				$impuesto  += ($itabono+$itccambio)*$itimpuesto/$itmonto;

				$observa[]=$ittipo.$itnumero;
				$do->set_rel($rel, 'tipoccli', $tipo_doc, $i);
				$do->set_rel($rel, 'cod_cli',  $cod_cli,  $i);
				$do->set_rel($rel, 'estampa',  $estampa,  $i);
				$do->set_rel($rel, 'hora',     $hora,     $i);
				$do->set_rel($rel, 'usuario',  $usuario,  $i);
				$do->set_rel($rel, 'transac',  $transac,  $i);
				$do->set_rel($rel, 'monto',    $itmonto,  $i);
				$do->set_rel($rel, 'mora',     0, $i);
				$do->set_rel($rel, 'reten',    0, $i);
				$do->set_rel($rel, 'reteiva',  0, $i);

				$pppago = $do->get_rel($rel, 'ppago', $i);
				if($pppago>0){
					$ppimpuesto += $pppago*$itimpuesto/$itmonto;

					$this->ppagodata['montasa'  ] += floatval($rrow['montasa'  ])*$pppago/$itmonto;
					$this->ppagodata['monredu'  ] += floatval($rrow['monredu'  ])*$pppago/$itmonto;
					$this->ppagodata['monadic'  ] += floatval($rrow['monadic'  ])*$pppago/$itmonto;
					$this->ppagodata['tasa'     ] += floatval($rrow['tasa'     ])*$pppago/$itmonto;
					$this->ppagodata['reducida' ] += floatval($rrow['reducida' ])*$pppago/$itmonto;
					$this->ppagodata['sobretasa'] += floatval($rrow['sobretasa'])*$pppago/$itmonto;
					$this->ppagodata['exento'   ] += floatval($rrow['exento'   ])*$pppago/$itmonto;
					$this->ppagodata['rebamonto'] += floatval($rrow['rebamonto'])*$pppago/$itmonto;
				}

				$this->it_cambio[]=[
					'tipo'     => $ittipo,
					'numero'   => $itnumero,
					'monto'    => $itccambio,
					'fecha'    => $do->get_rel($rel, 'fecha', $i),
					'impuesto' => $itccambio*$itimpuesto/$itmonto,
					'montasa'  => round(floatval($rrow['montasa'  ])*$itccambio/$itmonto,2),
					'monredu'  => round(floatval($rrow['monredu'  ])*$itccambio/$itmonto,2),
					'monadic'  => round(floatval($rrow['monadic'  ])*$itccambio/$itmonto,2),
					'tasa'     => round(floatval($rrow['tasa'     ])*$itccambio/$itmonto,2),
					'reducida' => round(floatval($rrow['reducida' ])*$itccambio/$itmonto,2),
					'sobretasa'=> round(floatval($rrow['sobretasa'])*$itccambio/$itmonto,2),
					'exento'   => round(floatval($rrow['exento'   ])*$itccambio/$itmonto,2),
					'rebamonto'=> round(floatval($rrow['rebamonto'])*$itccambio/$itmonto,2)
				];
			}
		}

		if(empty($concepto)){
			if(count($observa)>0){
				$observa = 'PAGA '.implode(',',$observa);
				$do->set('observa1' , $observa);
			}
		}else{
			$do->set('observa1' , $concepto);
		}

		$tdolar = $this->datasis->tasafechaeu($fecha);
		$rel    = 'sfpa';
		$cana   = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$sfpatipo=$do->get_rel($rel, 'tipo_doc', $i);
			if($sfpatipo=='EF') $do->set_rel($rel, 'fecha', $fecha, $i);

			$do->set_rel($rel,'estampa',     $estampa,  $i);
			$do->set_rel($rel,'hora',        $hora,     $i);
			$do->set_rel($rel,'usuario',     $usuario,  $i);
			$do->set_rel($rel,'transac',     $transac,  $i);
			$do->set_rel($rel,'f_factura',   $fecha,    $i);
			$do->set_rel($rel,'cod_cli',     $cliente,  $i);
			$do->set_rel($rel,'cobro',       $fecha,    $i);
			$do->set_rel($rel,'cobrador',    $cajero,   $i);
			$do->set_rel($rel,'vendedor',    $vendedor, $i);
			$do->set_rel($rel,'almacen',     $this->secu->getalmacen(), $i);
			$do->set_rel($rel,'dolarcambio', $tdolar, $i);

			$monto  = $do->get_rel($rel, 'monto',  $i);
			$montod = $do->get_rel($rel, 'montod', $i);
			if ($monto == $montod || $montod==0) {
				$do->set_rel($rel,'montod',   round($monto/$tdolar,2), $i);
				$do->set_rel($rel,'montodiv', round($monto/$tdolar,2), $i);
			}
		}

		$this->ppagomonto = $ppagomonto;
		$this->ppimpuesto = $ppimpuesto;

		if($tipo_doc=='NC'){
			$tasa      = floatval($do->get('tasa'));
			$reducida  = floatval($do->get('reducida'));
			$sobretasa = floatval($do->get('sobretasa'));
			$impuesto  = $tasa+$reducida+$sobretasa;
		}

		$do->set('mora',    0);
		$do->set('reten',   0);
		$do->set('reteiva', 0);
		$do->set('cambio',  $itcambio);
		$do->set('impuesto',$impuesto);
		$do->set('ppago',   $ppagomonto);
		$do->set('ningreso',$ningreso);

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


	//******************************************************************
	// Inserta Pagos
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
		$transac   = $do->get('transac');

		//Verifica si tiene el pronto pago, lo calcula y crea la NC
		$sppago     = $this->datasis->traevalor('SMOVPPAGO','(S/N) Activar Descuento Por Pronto Pago Automatico'); 
		$dppago     = $this->datasis->traevalor('DIASPPAGO','(Num) Cantidad de dias de credito minimos para aplicar pronto pago'); 
		$ppagodolar = $this->datasis->traevalor('DOLARPPAGO','(Num) Cantidad minima de dolares en base a los cuales se genera NC por ppago');
		$ppago      = 0;
		$tppago     = 0;
		$tpreabo    = 0;
		$tsaldo     = 0;
		$tppago2    = 0;

		$fechaa  = $this->datasis->dameval('SELECT CURDATE()');
		$tasa    = $this->datasis->tasafechaeu($fechaa,'oficial');

		if(!empty($tasa)){
			if($ppagodolar > 0)
				$dolares = $ppagodolar * $tasa;
			else
				$dolares = 0; 
		}

		$rel_id = 'itccli';
		$cana   = $do->count_rel($rel_id);
		if($cana>0){
			if($sppago == 'S'){
				$mSQL = '
				SELECT d.fecha, a.tipo_doc, a.numero, a.preabono, b.monto, b.abonos, 
					   b.monto - b.abonos saldo, a.idgecli, DATEDIFF(c.fbanco, 
					   IF(d.entregado IS NULL, d.fecha, d.entregado)) dppago, d.id sfacid, 
					   c.fbanco, b.monto - b.abonos - a.preabono resta, 
					   DATEDIFF(d.vence, d.fecha) diasc, a.ppago, e.auxiliar, e.mmargen
				FROM itgecli a 
				JOIN smov    b ON a.numero  = b.numero AND a.tipo_doc=b.tipo_doc
				JOIN gecli   c ON a.idgecli = c.id
			    JOIN sfac    d ON b.transac = d.transac AND b.numero = d.numero
			    JOIN scli    e ON b.cod_cli = e.cliente
				WHERE a.idgecli ='.$gestion. ' ORDER BY resta';
				$query = $this->db->query($mSQL); 
				$facondesc = array();
				if($query->num_rows() > 0){
					foreach($query->result_array() as $row){
						$ppago   = round($this->datasis->calppago($row['sfacid'],$row['fbanco']),2);

						$tpreabo += round($row['preabono'],2);
						$tsaldo  += round($row['saldo'],2);
						$tppago  += round($ppago,2);

						if(round($row['preabono']+$ppago,2) < round($row['saldo'],2) &&  $tsaldo > $tppago+$tpreabo){	
							$ppago = 0;
						}

						$mmargen  = $row['mmargen'];
						$tipodesc = $row['auxiliar'];

						if($mmargen > 0){
							$ppago = 0;
						}elseif($tipodesc == 'V' || $tipodesc == 'N'){
							$ppago = 0;
						}
						$tppago2 += $ppago;
					}

					if($tppago2 > $dolares ){
						if($tppago2 > 0){
							$mnumnc  = $this->datasis->fprox_numero('nccli');
							$control = $this->datasis->fprox_numero('nsmov');		
							$tppago2 = 0;
						}

						foreach($query->result_array() as $row){
							$ppago    = round($this->datasis->calppago($row['sfacid'],$row['fbanco']),2);
							$tppago  += round($ppago,2);
							$tpreabo += round($row['preabono'],2);
							$tsaldo  += round($row['saldo'],2);
	
							if(round($row['preabono']+$ppago,2) < round($row['saldo'],2) &&  $tsaldo > $tppago+$tpreabo){
								$ppago = 0;
							}
							$tppago2 += $ppago;
									
							if($ppago > 0){
								$tipo_doc = $row['tipo_doc'];
								$numero   = $row['numero'];
								$fecha    = $row['fecha'];
								$monto    = $row['preabono'];
								$aplmonto = $row['monto'];	
								$abonos   = $row['abonos'];

								$dbtipo_doc = $this->db->escape($tipo_doc);
								$dbnumero   = $this->db->escape($numero  );
								$dbfecha    = $this->db->escape($fecha   );
								$dbmonto    = $ppago;

								$itdbdata['cod_cli']  = $cliente;
								$itdbdata['numccli']  = $mnumnc;
								$itdbdata['tipoccli'] = 'NC';
								$itdbdata['estampa']  = $do->get('estampa');
								$itdbdata['hora']     = $do->get('hora');
								$itdbdata['transac']  = $do->get('transac');
								$itdbdata['usuario']  = $do->get('usuario');
								$itdbdata['fecha']    = $fechaa;
								$itdbdata['reten']    = 0;
								$itdbdata['cambio']   = 0;
								$itdbdata['mora']     = 0;

								$itdbdata['tipo_doc'] = $tipo_doc;
								$itdbdata['numero']   = $numero;
								$itdbdata['abono']    = $ppago;
								$itdbdata['ppago']    = $ppago;
	
								$itdbdata['monto']    = $aplmonto;
	
								if($aplmonto >= $monto+$ppago+$abonos){
									$mSQL = $this->db->insert_string('itccli', $itdbdata);
									$ban  = $this->db->simple_query($mSQL);
									if($ban==false){ memowrite($mSQL,'ccli'); }
	
									$mSQL = "UPDATE smov SET abonos=abonos+${dbmonto}, preabono=0, gestion=0 WHERE tipo_doc=${dbtipo_doc} AND numero=${dbnumero} AND cod_cli=${dbcliente} LIMIT 1";
									$ban  = $this->db->simple_query($mSQL);
									if($ban==false){ memowrite($mSQL,'ccli'); }	
		
								}
							}
						}

						if($tppago2 > 0){
							$dbdata=array();
							$dbdata['cod_cli']  = $cliente;
							$dbdata['nombre']   = $do->get('nombre');
							$dbdata['dire1']    = $do->get('dire1');
							$dbdata['dire2']    = $do->get('dire2');
							$dbdata['tipo_doc'] = 'NC';
							$dbdata['numero']   = $mnumnc;
							$dbdata['fecha']    = $fechaa;
							$dbdata['monto']    = $tppago2;
							$dbdata['impuesto'] = 0;
							
							$aplico = $this->datasis->dameval('SELECT IF(SUM(ppago) IS NULL, 0, SUM(ppago)) abono FROM itccli WHERE numccli ='.$mnumnc.' AND tipoccli = "NC" AND ppago > 0');
							if($aplico > 0){
								$dbdata['abonos'] = $aplico;	
							}else{
								$dbdata['abonos'] = 0;
							}

							$dbdata['vence']     = $fechaa;
							$dbdata['tipo_ref']  = 'AB';
							$dbdata['num_ref']   = $do->get('numero');
							$dbdata['observa1']  = 'DESC. P.PAGO EN ABONO QUE '.$concepto;
							$dbdata['estampa']   = $do->get('estampa');
							$dbdata['hora']      = $do->get('hora');
							$dbdata['transac']   = $do->get('transac');
							$dbdata['usuario']   = $do->get('usuario');
							$dbdata['codigo']    = 'DEPPC';
							$dbdata['descrip']   = 'DESCUENTO PRONTO PAGO';
							$dbdata['fecdoc']    = $do->get('fecha');
							$dbdata['control']   = $control;
							$dbdata['nroriva']   = '';
							$dbdata['emiriva']   = '';
							$dbdata['reten']     = 0;
							$dbdata['cambio']    = 0;
							$dbdata['mora']      = 0;
							$dbdata['montasa']   = 0;
							$dbdata['monredu']   = 0;
							$dbdata['monadic']   = 0;
							$dbdata['tasa']      = 0;
							$dbdata['reducida']  = 0;
							$dbdata['sobretasa'] = 0;
							$dbdata['exento']    = $tppago2;
							$dbdata['rebamonto'] = 0;
							$dbdata['reduiva']   = 0;

							$mSQL = $this->db->insert_string('smov', $dbdata);
							$ban  = $this->db->simple_query($mSQL);
							if($ban==false){ memowrite($mSQL,'ccli'); }

							unset($dbdata);
						}
					}
				}
			}

			foreach($do->data_rel[$rel_id] as $i=>$data){
				$tipo_doc = $data['tipo_doc'];
				$numero   = $data['numero'];
				$fecha    = $data['fecha'];
				$monto    = $data['abono'];
				$aplmonto = $data['monto'];
				$ppago    = 0;

				$dbtipo_doc = $this->db->escape($tipo_doc);
				$dbnumero   = $this->db->escape($numero  );
				$dbfecha    = $this->db->escape($fecha   );
				$dbmonto    = $monto+$ppago;

				$mSQL="
					UPDATE smov 
					SET abonos=abonos+${dbmonto}, preabono=0, gestion=0 
					WHERE tipo_doc = ${dbtipo_doc} AND 
					      numero   = ${dbnumero}   AND 
					      cod_cli  = ${dbcliente} 
					LIMIT 1";
				$ban=$this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }

				if($ttipo_doc=='AB' && $tipo_doc=='FC'){
					$mSQL = "
						UPDATE sfac 
						SET pagada=${dbffecha} 
						WHERE tipo_doc = 'F'         AND 
						      numero   = ${dbnumero} AND 
						      cod_cli  = ${dbcliente} 
						LIMIT 1";
					$ban  = $this->db->simple_query($mSQL);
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
								$data['fecha']    = $fecha;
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
				} // Fin Inmobiliaria
			}
		}

		$rel  = 'sfpa';
		$cana = $do->count_rel($rel);
		for($i = 0;$i < $cana;$i++){
			$sfpatipo = $do->get_rel($rel, 'tipo', $i);
			$monto    = $do->get_rel($rel,'monto',$i);
			$montod   = $do->get_rel($rel,'montodiv',$i);
			$tasa     = $this->datasis->tasafechaeu($ffecha,'oficial');
			$montod   = round($monto/$tasa,2); //$do->get_rel($rel,'montodiv',$i);

			$codbanc  = $do->get_rel($rel,'banco',$i);
			if(empty($codbanc)){
				$codbanc   = $this->datasis->dameval('SELECT caja FROM tarjeta WHERE tipo="'.$sfpatipo.'"');
				$dbcodbanc = $this->db->escape($codbanc);
			}else{
				$dbcodbanc= $this->db->escape($codbanc);
			}

			if ( $monto == $montod){
				$mSQL="UPDATE sfpa SET montodiv=round(montodiv/${tasa},2) WHERE montodiv>0 AND transac='$transac'";
				$this->db->query($mSQL);
			}

			//Si es deposito en banco o transferencia crea el movimiento
			$tipocta = $this->datasis->dameval('SELECT cierre FROM tarjeta WHERE tipo="'.$sfpatipo.'"');

			//if($sfpatipo=='DE' || $sfpatipo=='NC'){
			if ($tipocta == 'N' ){
				$mSQL = '
					SELECT tbanco,moneda,banco,saldo,depto,numcuent 
					FROM banc 
					WHERE codbanc='.$dbcodbanc;

				$fila    = $this->datasis->damerow($mSQL);
				$tipo_op = $do->get_rel($rel,'tipo',$i);

				if ($tipo_op <> 'DE' && $tipo_op <> 'NC') $tipo_op = 'NC';

				$ffecha   = $do->get_rel($rel,'fecha',$i);
				$itdbdata = array();
				$itdbdata['codbanc']  = $codbanc;
				$itdbdata['moneda']   = $fila['moneda'];
				$itdbdata['numcuent'] = $fila['numcuent'];
				$itdbdata['banco']    = $fila['banco'];
				$itdbdata['saldo']    = $fila['saldo']+$monto;
				$itdbdata['tipo_op']  = $tipo_op;
				$itdbdata['numero']   = str_pad($do->get_rel($rel,'num_ref',$i), 12,'0', STR_PAD_LEFT);
				$itdbdata['fecha']    = $ffecha;
				$itdbdata['clipro']   = 'C';
				$itdbdata['codcp']    = $cliente;
				$itdbdata['nombre']   = $do->get('nombre');
				$itdbdata['monto']    = $monto;
				$itdbdata['bruto']    = $monto;
				$itdbdata['montod']   = $montod;
				$itdbdata['brutod']   = $montod;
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

				$sfecha = str_replace('-','',$ffecha);
				$this->datasis->actusal($codbanc, $sfecha, $monto);
			}
		}

		if($cambio > 0){
			$efectos = array();
			$tnd     = 0;
			foreach($this->it_cambio as $ind=>$itdata){
				if($itdata['monto']<=0) continue;

				$dbanumero   = $this->db->escape($itdata['numero']);
				$dbatipo_doc = $this->db->escape($itdata['tipo']);

				$idsmov = $this->datasis->dameval('SELECT id FROM smov WHERE cod_cli="'.$cliente.'" AND tipo_doc='.$dbatipo_doc.' AND numero='.$dbanumero);
				$salcli = $this->datasis->saldocli($idsmov, $ffecha);

				$efectos[] = array('idsmov'=>$idsmov, 'preabono'=>$itdata['monto'], 'salcli'=>$salcli);

				$tnd += $itdata['monto'];
			}

			$fecha   = $do->get('fecha');
			$transac = $do->get('transac');

			if($this->datasis->traevalor('SMOVNDI','(S/N) Crea una ND por cada efecto')=='S'){
				$idnd  = $this->datasis->creandi($cliente, $fecha, $tnd, $numero, $transac, $efectos );
				foreach($idnd as $ndpc){
					$smov1 = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$ndpc);
					$data=array();
					$data['tipoccli'] = $ttipo_doc;
					$data['numccli']  = $do->get('numero');
					$data['cod_cli']  = $cliente;
					$data['tipo_doc'] = 'ND';
					$data['fecha']    = $smov1['fecha'];
					$data['numero']   = $smov1['numero'];
					$data['abono']    = $smov1['monto'];
					$data['cambio']   = $smov1['monto'];
					$data['monto']    = $smov1['monto'];
					$data['transac']  = $do->get('transac');
					$data['usuario']  = $do->get('usuario');
					$data['estampa']  = $do->get('estampa');
					$data['hora']     = $do->get('hora');
					$data['ppago']    = $data['reten'] = $data['mora'] = 0;

					$mSQL   = $this->db->insert_string('itccli', $data);
					$ban    = $this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
					$this->db->query('UPDATE smov SET abonos=monto WHERE tipo_doc<>"AN" AND id='.$ndpc);
				}
			} else {
				$idnd  = $this->datasis->creand($cliente, $fecha, $tnd, $numero, $transac, $efectos );
				$smov1 = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$idnd);
				$data  = array();

				$data['tipoccli'] = $ttipo_doc;
				$data['numccli']  = $do->get('numero');
				$data['cod_cli']  = $cliente;
				$data['tipo_doc'] = 'ND';
				$data['fecha']    = $smov1['fecha'];
				$data['numero']   = $smov1['numero'];
				$data['abono']    = $smov1['monto'];
				$data['cambio']   = $smov1['monto'];
				$data['monto']    = $smov1['monto'];
				$data['transac']  = $do->get('transac');
				$data['usuario']  = $do->get('usuario');
				$data['estampa']  = $do->get('estampa');
				$data['hora']     = $do->get('hora');
				$data['ppago']    = $data['reten'] = $data['mora'] = 0;

				$mSQL = $this->db->insert_string('itccli', $data);
				$ban  = $this->db->simple_query($mSQL);

				if($ban==false){ memowrite($mSQL,'ccli'); }
				$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$idnd);
			}
		} elseif ($cambio < 0) {  //Perdida en cambio
			$efectos = array();
			$tnd     = 0;
			foreach($this->it_cambio as $ind=>$itdata){
				$dbanumero   = $this->db->escape($itdata['numero']);
				$dbatipo_doc = $this->db->escape($itdata['tipo']);
				$idsmov = $this->datasis->dameval('SELECT id FROM smov WHERE cod_cli="'.$cliente.'" AND tipo_doc='.$dbatipo_doc.' AND numero='.$dbanumero);
				$salcli = $this->datasis->saldocli($idsmov, $ffecha);

				$efectos[] = array('idsmov'=>$idsmov, 'preabono'=>$itdata['monto'], 'salcli'=>$salcli);
			
				$tnd += $itdata['monto'];
			}
			$fecha   = $do->get('fecha');
			$transac = $do->get('transac');

			if($this->datasis->traevalor('SMOVNDI','(S/N) Crea una ND por cada efecto')=='S'){
				$idnd  = $this->creanci($cliente, $fecha, abs($tnd), $numero, $transac, $efectos );
				foreach($idnd as $ndpc){
					$smov1 = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$ndpc);
					$data=array();
					$data['tipoccli'] = $ttipo_doc;
					$data['numccli']  = $do->get('numero');
					$data['cod_cli']  = $cliente;
					$data['tipo_doc'] = 'NC';
					$data['fecha']    = $smov1['fecha'];
					$data['numero']   = $smov1['numero'];
					$data['abono']    = $smov1['monto'];
					$data['cambio']   = $smov1['monto'];
					$data['monto']    = $smov1['monto'];
					$data['transac']  = $do->get('transac');
					$data['usuario']  = $do->get('usuario');
					$data['estampa']  = $do->get('estampa');
					$data['hora']     = $do->get('hora');
					$data['ppago']    = $data['reten'] = $data['mora'] = 0;

					$mSQL = $this->db->insert_string('itccli', $data);
					$ban  = $this->db->simple_query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
					$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$ndpc);
				}
			} else {
				$idnd  = $this->creanc($cliente, $fecha, abs($tnd), $numero, $transac, $efectos);
				$smov1 = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$idnd);
				$data  = array();
				$data['tipoccli'] = $ttipo_doc;
				$data['numccli']  = $do->get('numero');
				$data['cod_cli']  = $cliente;
				$data['tipo_doc'] = 'NC';
				$data['fecha']    = $smov1['fecha'];
				$data['numero']   = $smov1['numero'];
				$data['abono']    = $smov1['monto'];
				$data['cambio']   = $smov1['monto'];
				$data['monto']    = $smov1['monto'];
				$data['transac']  = $do->get('transac');
				$data['usuario']  = $do->get('usuario');
				$data['estampa']  = $do->get('estampa');
				$data['hora']     = $do->get('hora');
				$data['ppago']    = $data['reten'] = $data['mora'] = 0;

				$mSQL = $this->db->insert_string('itccli', $data);
				$ban  = $this->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
				$this->db->query('UPDATE smov SET abonos=monto WHERE id='.$idnd);
			}
		}

		// Cancelar una N.E.
		$dbnumero = $this->datasis->dameval('SELECT numero FROM itccli WHERE tipoccli="AB" AND transac='.$transac);
		if(!empty($dbnumero)){
			$dbtiporef = $this->datasis->dameval("SELECT tipo_ref FROM smov WHERE numero='$dbnumero'");
			if($dbtiporef=='NE'){
				$data = array();
				$data['tipoccli'] = 'AN';
				$this->db->where('transac', $transac);
				$this->db->update('itccli', $data);

				$data = array();
				$data['tipo_doc'] = 'AN';
				$this->db->where('transac', $transac);
				$this->db->update('sfpa',   $data);
				
				//$data = array();
				//$data['tipo_doc'] = 'AN';
				//$this->db->where('transac', $transac);
				//$this->db->update('smov',   $data);
				
				$mSQL = 'UPDATE smov SET tipo_doc="AN", abonos=monto WHERE transac='.$transac;
				$this->db->query($mSQL);
				
			}
		}

		// Campos en divisa
		$numsmov = $this->datasis->dameval("SELECT numero FROM itccli WHERE transac = '$transac'");
		$mSQL = "
			UPDATE sfpa 
			SET montod = montodiv 
			WHERE montodiv > 0 AND transac='$transac'";
		$this->db->query($mSQL);

		// Nueva tasa en snte
		$numsnte = $this->datasis->dameval("SELECT num_ref FROM smov WHERE numero='$numsmov' AND tipo_ref='NE' AND tipo_doc='ND'");
		if (!empty($numsnte)){
			$tasanueva = $this->datasis->dameval("SELECT monto/montod FROM smov WHERE numero='${numsmov}' AND montod>0");
			if ($tasanueva>0){
				$this->db->query("UPDATE snte   SET dolarcambio=${tasanueva} WHERE numero='${numsnte}'");
				$this->db->query("UPDATE itsnte SET dolarcambio=${tasanueva} WHERE numero='${numsnte}'");
				$mSQL="
				UPDATE snte SET
					stotal   = stotald*dolarcambio,
					impuesto = impuestod*dolarcambio,
					gtotal   = gtotald*dolarcambio
				WHERE numero = '${numsnte}'
				";
				$this->db->query($mSQL);

				$mSQL="
				UPDATE itsnte SET
					precio   = preciod*dolarcambio,
					importe  = imported*dolarcambio,
					mostrado = mostradod*dolarcambio
				WHERE numero = '${numsnte}'
				";
				$this->db->query($mSQL);
				
				$mSQL="
				UPDATE smov SET dolarcambio=${tasanueva} 
				WHERE num_ref=${numsnte} AND abonos>0";
				$this->db->query($mSQL);
			}
		}

		if ( $gestion > 0){
			$this->db->query('DELETE FROM itgecli WHERE idgecli='.$gestion);
			$this->db->query('UPDATE gecli SET status="C" WHERE id='.$gestion);
		}

		//IGFTP
		$tipo_rete = $this->datasis->traevalor('CONTRIBUYENTE','Tipo de Comtribuyente, NORMAL, ESPECIAL y ESPECIALPN  (ESPECIAL PERSONA NAURAL)');
		if($tipo_rete=='ESPECIAL' || $tipo_rete=='ESPECIALPN' ){
			$transac = $do->get('transac');
			$this->igtfp($transac);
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

	//******************************************************************
	//Genera NC por diferencia en cambio   ***NO SE USA****
	function creanc($cliente, $fecha, $tnd, $ncruc, $transac, $efectos){
		$idnd = 0;
		if( $tnd > 0 ){
			$ndiva = $this->datasis->traevalor('NDCONIVA','Genera las ND por diferencia en cambio con IVA');

			$botrcod   = 'DFCAC';
			$dbbotrcod = $this->db->escape($botrcod);
			$botrdes   = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
			$dbcliente = $this->db->escape($cliente);
			$scli      = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$dbcliente);
			$tipo_ref  = '';
			if (strlen($ncruc)>8){ 
				$tipo_ref = substr($ncruc,0,2);
				$ncruc    = substr($ncruc,2);
			}

			$recibond = $this->datasis->traevalor('RECIBO/ND','GENERAR ND FISCAL, RECIBO O ANTICIPO N/R/A');
			if ( $recibond == 'R')
				$ndnumero  = 'R'.$this->datasis->fprox_numero('ncreci',7);
			elseif ( $recibond == 'A')
				$ndnumero  = 'A'.$this->datasis->fprox_numero('ncrean',7);
			else
				$ndnumero  = $this->datasis->fprox_numero('nccli');

			$fcvend    = $scli['vendedor'];
			$impuesto  = 0;
			$exento    = $tnd;
			$tasa      = 0;
			$reducida  = 0;
			$sobretasa = 0;
			$montasa   = 0;
			$monredu   = 0;
			$monadic   = 0;
			$monto     = 0;
			if ($ndiva == 'S' ) {
				foreach( $efectos AS $deta ){
					$razon      = $this->datasis->razoncli($deta['idsmov'], $fecha);
					$smov       = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$deta['idsmov']);
					$rz         = $deta['preabono']/$smov['monto'];
					if ($smov['impuesto']==0){
						$exento    += $deta['preabono'];
					} else {
						$impuesto  += round($rz*$smov['impuesto'], 2);
						$exento    += round($rz*$smov['exento'],   2);
						$tasa      += round($rz*$smov['tasa']     ,2);
						$reducida  += round($rz*$smov['reducida'] ,2);
						$sobretasa += round($rz*$smov['sobretasa'],2);
						$montasa   += round($rz*$smov['montasa']  ,2);
						$monredu   += round($rz*$smov['monredu']  ,2);
						$monadic   += round($rz*$smov['monadic']  ,2);
					}
				} 
			} else {
				$exento = $tnd;
				foreach( $efectos AS $deta ){
					$razon      = $this->datasis->razoncli($deta['idsmov'], $fecha);
					$smov       = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$deta['idsmov']);
					$rz         = $deta['preabono']/$smov['monto'];
				} 
			}
			$data=array();
			$data['cod_cli']   = $scli['cliente'];
			$data['nombre']    = $scli['nombre'];
			$data['dire1']     = $scli['dire11'];
			$data['dire2']     = $scli['dire12'];

			$data['tipo_doc']  = 'NC';

			$data['numero']    = $ndnumero;
			$data['fecha']     = $fecha;
			$data['monto']     = $tnd;
			$data['impuesto']  = $impuesto;
			$data['abonos']    = 0;
			$data['vence']     = $fecha;
			$data['tipo_ref']  = $tipo_ref;
			$data['num_ref']   = $ncruc;
			$data['vendedor']  = $scli['vendedor'];
			$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA: '.$smov['tipo_doc'].$smov['numero'];

			if ( $recibond == 'A') 
				$data['observa1']  = 'RECIBO DE INDIZACIÓN POR DIFERENCIA EN CAMBIO PARA: '.$smov['tipo_doc'].$smov['numero'];

			$data['observa2']  = '';
			$data['fecha_op']  = date('Y-m-d');
			$data['transac']   = $transac;
			$data['usuario']   = $this->session->userdata('usuario');
			$data['estampa']   = date('Ymd');
			$data['hora']      = date('H:i:s');
			$data['codigo']    = $botrcod;
			$data['descrip']   = $botrdes;
		
			$data['exento']    = $exento;
			$data['tasa']      = $tasa;
			$data['reducida']  = $reducida;
			$data['sobretasa'] = $sobretasa;
			$data['montasa']   = $montasa;
			$data['monredu']   = $monredu;
			$data['monadic']   = $monadic;
			$data['reduiva']   = 0;
			$data['rebamonto'] = 0;
		
			$mSQL = $this->db->insert_string('smov', $data);
			$ban=$this->db->simple_query($mSQL);
			if($ban==false){ memowrite($mSQL,'ccli'); }
			$idnd = $this->db->insert_id();
		
		}
		return $idnd;
	}


	//******************************************************************
	// Genera ND por diferencia en cambio    ***NO SE USA***
	function creanci($cliente, $fecha, $tnd, $ncruc, $transac, $efectos){
		die('creanci');
		$tnd = abs($tnd);
		$idnd = 0;
		$ids  = array();
		if( $tnd > 0 ){
			$ndiva    = $this->datasis->traevalor('NDCONIVA','Genera las ND por diferencia en cambio con IVA');
			$recibond = $this->datasis->traevalor('RECIBO/ND','GENERAR ND FISCAL, RECIBO O ANTICIPO N/R/A');
			$botrcod   = 'DFCAC';
			$dbbotrcod = $this->db->escape($botrcod);
			$botrdes   = $this->datasis->dameval("SELECT TRIM(nombre) AS n FROM botr WHERE codigo=${dbbotrcod}");
			$dbcliente = $this->db->escape($cliente);
			$scli      = $this->datasis->damereg('SELECT * FROM scli WHERE cliente='.$dbcliente);
			$tipo_ref  = '';

			if (strlen($ncruc)>8){ 
				$tipo_ref = substr($ncruc,0,2);
				$ncruc    = substr($ncruc,2);
			}

			$fcvend    = $scli['vendedor'];
			foreach( $efectos AS $deta ){
				$razon     = $this->datasis->razoncli($deta['idsmov'], $fecha);
				$smov      = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$deta['idsmov']);
				$rz        = $deta['preabono']/$smov['monto'];
				$monto     = 0;
				$impuesto  = 0;
				$exento    = 0;
				$tasa      = 0;
				$reducida  = 0;
				$sobretasa = 0;
				$montasa   = 0;
				$monredu   = 0;
				$monadic   = 0;
				if ($ndiva == 'S' ) {
					if ($smov['impuesto']==0){
						$monto     = $deta['preabono'];
						$exento    = $deta['preabono'];
					} else {
						$monto     = round($rz*$smov['monto'],    2);
						$impuesto  = round($rz*$smov['impuesto'], 2);
						$exento    = round($rz*$smov['exento'],   2);
						$tasa      = round($rz*$smov['tasa'],     2);
						$reducida  = round($rz*$smov['reducida'], 2);
						$sobretasa = round($rz*$smov['sobretasa'],2);
						$montasa   = round($rz*$smov['montasa'],  2);
						$monredu   = round($rz*$smov['monredu'],  2);
						$monadic   = round($rz*$smov['monadic'],  2);
					}
				} else {
					$monto     = $deta['preabono'];
					$exento    = $deta['preabono'];
					if ($tipo_ref=='AN'){
						$monto     = $deta['salcli'] - $deta['preabono'];
						$exento    = $deta['salcli'] - $deta['preabono'];
					}
				}

				// Por si acaso cambio algo
				if ($monto<=0) continue;

				// Genera el numero segun el caso
				if ( $recibond == 'R')
					$ndnumero  = 'R'.$this->datasis->fprox_numero('nreci',7);
				elseif ( $recibond == 'A')
					$ndnumero  = 'A'.$this->datasis->fprox_numero('nrean',7);
				else
					$ndnumero  = $this->datasis->fprox_numero('nccli');

				// Crea el recibo por factura
				$data = array();
				$data['cod_cli']   = $scli['cliente'];
				$data['nombre']    = $scli['nombre'];
				$data['dire1']     = $scli['dire11'];
				$data['dire2']     = $scli['dire12'];
	
				$data['tipo_doc']  = 'NC';
	
				$data['numero']    = $ndnumero;
				$data['fecha']     = $fecha;
				$data['monto']     = $monto;
				$data['impuesto']  = $impuesto;
				$data['abonos']    = $monto;
				$data['vence']     = $fecha;
				$data['tipo_ref']  = $tipo_ref;
				$data['num_ref']   = $ncruc;
				$data['vendedor']  = $scli['vendedor'];
				$data['observa1']  = 'DIFERENCIA EN CAMBIO PARA: '.$smov['tipo_doc'].$smov['numero'];
	
				if ( $recibond == 'A') 
					$data['observa1']  = 'RECIBO DE INDIZACIÓN POR DIFERENCIA EN CAMBIO PARA: '.$smov['tipo_doc'].$smov['numero'];
	
				$data['observa2']  = '';
				$data['fecha_op']  = date('Y-m-d');
				$data['transac']   = $transac;
				$data['usuario']   = $this->session->userdata('usuario');
				$data['estampa']   = date('Ymd');
				$data['hora']      = date('H:i:s');
				$data['codigo']    = $botrcod;
				$data['descrip']   = $botrdes;
			
				$data['exento']    = $exento;
				$data['tasa']      = $tasa;
				$data['reducida']  = $reducida;
				$data['sobretasa'] = $sobretasa;
				$data['montasa']   = $montasa;
				$data['monredu']   = $monredu;
				$data['monadic']   = $monadic;
				$data['reduiva']   = 0;
				$data['rebamonto'] = 0;
				$data['control']   = $smov['numero'];
			
				$mSQL = $this->db->insert_string('smov', $data);
				$ban=$CI->db->simple_query($mSQL);
				if($ban==false){ memowrite($mSQL,'ccli'); }
				$idnd = $this->db->insert_id();
				$ids[] = $idnd;
			}
		}
		return $ids; 
	}


	//**************************************************************
	// Crea el anticipo y aplica a las facturas
	function angestion($gestion, $ndebito='S'){
		if ($gestion <= 0){
			echo 'Numero de gestion errado ';
			return true;
		}

		if (!empty($this->input->post('ndebito'))) 
			$ndebito = $this->input->post('ndebito');

		$gecli  = $this->datasis->damereg('SELECT * FROM  gecli WHERE id='.$gestion);
		$fbanco	= $gecli['fbanco'];
	
		// Busca si esta repetido en banco
		$numero = str_pad($gecli['numero'], 12,'0', STR_PAD_LEFT);
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM bmov WHERE tipo_op="NC" AND codbanc="'.$gecli['codbanc'].'" AND numero="'.$numero.'"');
		if ($hay > 0){
			echo 'Numero repetido en bancos; por favor cambielo y vuela a intentar '.$numero.'  Original:'.$gecli['numero'].'  '.$gestion;
			return true;
		}

		// Monto original
		$pagotot = $gecli['monto'];
		$tpreab  = $this->datasis->dameval('SELECT SUM(preabono) preabono FROM itgecli WHERE idgecli='.$gestion);
		$tpreabd = $this->datasis->dameval('SELECT round(SUM(preabono/dcambio),2) preabono FROM itgecli WHERE idgecli='.$gestion);
		$tppago  = $this->datasis->dameval('SELECT SUM(ppago) ppagp FROM itgecli WHERE idgecli='.$gestion);

		// Tasa del pago
		$tasapago = $this->datasis->tasafechaeu($gecli['fbanco'],'oficial');

		// Ajusta si los montos estan bien
		$mSQL = "
		UPDATE itgecli a
		JOIN smov    b ON a.tipo_doc = b.tipo_doc AND a.numero = b.numero
		JOIN gecli   c ON a.idgecli = c.id 
		JOIN scli    d ON c.cliente = d.id
		SET a.preabono = b.monto-b.abonos, b.preabono = b.monto-b.abonos
		WHERE a.idgecli=${gestion} AND b.cod_cli = d.cliente
		AND a.preabono > b.monto-b.abonos OR a.preabono<>b.preabono
		";
		$this->db->query($mSQL);

		$mSQL = "
			SELECT a.*, d.cliente, b.fecha, b.monto, b.abonos, b.monto-b.abonos saldo, 
				   b.impuesto, b.id idsmov, b.vence, a.ppago
			FROM itgecli a
			JOIN smov    b ON a.tipo_doc = b.tipo_doc AND a.numero = b.numero
			JOIN gecli   c ON a.idgecli = c.id 
			JOIN scli    d ON c.cliente = d.id
			WHERE a.idgecli=${gestion} AND b.cod_cli = d.cliente";

		$itgecli   = $this->datasis->dameareg($mSQL);
		$scli      = $this->datasis->damereg( 'SELECT * FROM scli WHERE id='.$gecli['cliente']);
		$dbcliente = $this->db->escape($scli['cliente']);
		$gecmov    = $this->datasis->damereg('SELECT SUM(a.preabono) preabono, sum(b.monto-b.abonos) monto FROM itgecli a JOIN smov b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero AND b.cod_cli='.$dbcliente.' WHERE a.idgecli='.$gestion);
		$preab     = $gecmov['preabono'];
		$mdolar    = $gecli['mdolar'];
		$abonoge   = array();    // Colocar los saldos a cada efecto
		$enBs      = ($mdolar==0);

		$xencima = round($gecli['monto'] - $preab,2);

		$tcambio  = 0;         //Monto ajustado 
		$tcambioa = 0;
		$efectos = array();
		if ($ndebito == 'S'){  // Calcula la ND si es necesario
			$k = 0;
			foreach( $itgecli AS $deta ){
				if ($tcambio>=$gecli['monto']){ 
					break;
				} else {
					$tcambio += $this->datasis->saldocli( $deta['idsmov'], $fbanco );
					$k++;
				}
			} 
			$itgecli = array_slice($itgecli,0,$k);
			// Calcula la ND
			$tnd  = 0;
			$tndp = 0;
			//$efectos = array();

			if ( $gecli['monto'] < $tcambio ){
				// Calcula proporcional
				$tnd  = 0;
				$acum = $gecli['monto'];
				foreach( $itgecli AS $deta ){
					$razon  = $this->datasis->razoncli($deta['idsmov'], $fbanco);
					$salcli = $this->datasis->saldocli($deta['idsmov'], $fbanco);
					if ( $salcli > $acum ){
						$tnd      += $acum-round($acum/$razon,2);
						$tndp      = round($acum/$razon,2);
						$tcambioa += $acum;
						$salcli    = $acum;
						$acum = 0;
					} else {
						$tndp      = $deta['preabono'];
						$tnd      += $salcli-$deta['preabono'];
						$acum     -= $salcli;
						$tcambioa += $salcli;
					}
					$abonoge[$deta['idsmov']] = $tndp;
					$efectos[] = array('idsmov'=>$deta['idsmov'], 'preabono'=>$deta['preabono'], 'salcli'=>$salcli);
					if ($acum == 0) break;
				}
			}else{
				$acum = $tcambio;
				foreach( $itgecli AS $deta ){
					$razon  = $this->datasis->razoncli($deta['idsmov'], $fbanco);
					$salcli = $this->datasis->saldocli($deta['idsmov'], $fbanco);
					if ( $salcli > $acum ){

						$tnd   += $acum-round($acum/$razon,2);
						$tndp   = $acum;
						$salcli = $acum;
						$acum = 0;
					} else {
						$tndp  = $deta['preabono'];
						$tnd  += $salcli-$deta['preabono']; 
						$acum -= $salcli; //round($deta['preabono']*$razon,2);
					}
					$abonoge[$deta['idsmov']] = $tndp;
					if ($deta['preabono']<>$salcli)
						$efectos[] = array('idsmov'=>$deta['idsmov'], 'preabono'=>$deta['preabono'], 'salcli'=>$salcli );
					if ($acum == 0) break;
				}
			}
		} else {
			$tcambio = $preab;
			$tnd = 0;
		}
		$tnd = round($tnd,2);
		if ($tnd<0){
			$tcambio = $preab;
			$tnd     = 0;
		}
		if ( $tcambio=='' ) $tcambio = 0;
		$abonoan = $tcambio; // - $tnd;

//print_r($efectos);
//die($tnd.'  '.$tcambio.'  '.$abonoan);

		if( $gecli['tipo_doc']=='AN' && !empty($gecli['pedido']))
			$observa1 = 'Anticipo a pedido '.$gecli['pedido'].' desde la gestion '.$gestion;
		else
			$observa1 = 'Anticipo desde la gestion Nro. '.$gestion;

		// Revisa si tiene otra factura para aplicar 
		$numan    = $this->datasis->fprox_numero('nancli');
		$transac  = $this->datasis->fprox_numero('ntransa');
		$ningreso = $this->datasis->fprox_numero('ningreso');
		$control  = $this->datasis->fprox_numero('nsmov');
		$preab    = floatval($preab);
		
		if ($tppago > 0 ) $numnc = $this->datasis->fprox_numero('nccli');
			
		// Crea el Anticipo
		if ( $tcambio > $gecli['monto']) $abonoan=$gecli['monto'];
		$montotot  = $tpreab + ($mdolar-$tpreabd)*$tasapago;
		if ($enBs) $montotot = $gecli['monto'];
		$montototd = $mdolar;
		$igtfd     = round($gecli['igtf']/$tasapago,2);

		$data = array(
			'cod_cli'  => $scli['cliente'],
			'nombre'   => $scli['nombre'],
			'dire1'    => $scli['dire11'],
			'dire2'    => $scli['dire12'],
			'tipo_doc' => 'AN',
			'numero'   => $numan,
			'fecha'    => $gecli['fbanco'],
			'monto'    => $montotot-$gecli['igtf'],  //$tpreab-$gecli['igtf'],
			'montod'   => $gecli['mdolar']-$igtfd,
			'abonos'   => $abonoan-$tppago, 
			'abonosd'  => $tpreabd, 
			'impuesto' => 0,
			'vence'    => $gecli['fbanco'],
			'observa1' => $observa1,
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
		$saldoant = $gecli['monto'] - $abonoan;
		$anid = $this->db->insert_id();

		// Crea la NC por pronto pago
		if ( $tppago > 0 ){
			$data['tipo_doc'] = 'NC';
			$data['numero']   = $numnc;
			$data['monto']    = $tppago;
			$data['montod']   = round($tppago/$tasapago,2);
			$data['abonos']   = $tppago;
			$data['abonosd']  = round($tppago/$tasapago,2);
			$data['exento']   = $tppago;
			$data['fecha']    = date('Y-m-d');

			//Debe poner el IVA
			$data['impuesto'] = 0;
			$data['observa1'] = "DESCUENTO PRONTO PAGO ";
			$data['codigo']   = 'DEPPC';
			$data['descrip']  = 'DESCUENTO PRONTO PAGO';
			$data['control']  = $control;
			$data['ningreso'] = $ningreso;
			$this->db->insert('smov',$data);
			$saldoant += $tppago;
			$anid = $this->db->insert_id();
		}

		// Crea el registro en bancos
		$banc = $this->datasis->damereg('SELECT * FROM banc WHERE codbanc='.$this->db->escape($gecli['codbanc']));
		$data=array();
		$data['codbanc']  = $gecli['codbanc'];
		$data['moneda']   = $banc['moneda'];
		$data['numcuent'] = $banc['numcuent'];
		$data['banco']    = $banc['banco'];
		$data['saldo']    = $banc['saldo']+$montotot-$gecli['igtf'];
		$data['tipo_op']  = 'NC';
		$data['numero']   = str_pad($gecli['numero'], 12,'0', STR_PAD_LEFT);
		$data['fecha']    = $gecli['fbanco'];
		$data['clipro']   = 'C';
		$data['codcp']    = $scli['cliente'];
		$data['nombre']   = $scli['nombre'];
		$data['monto']    = $montotot-$gecli['igtf'];
		$data['montod']   = $gecli['mdolar']-$igtfd;
		$data['bruto']    = $montotot;
		$data['concepto'] = 'INGRESO POR ANTICIPO';
		$data['concep2']  = 'Anticipo de Cliente';
		$data['status']   = 'P';
		$data['liable']   = 'S';
		$data['transac']  = $transac;
		$data['usuario']  = $this->session->userdata('usuario');
		$data['estampa']  = date('Ymd');
		$data['hora']     = date('H:i:s');
		$data['negreso']  = $ningreso;
		$data['anulado']  = 'N';

		$mSQL = $this->db->insert_string('bmov', $data);
		$ban=$this->db->query($mSQL);
		if($ban==false){ memowrite($mSQL,'angestion'); }

		$sfecha=str_replace( '-', '', $gecli['fbanco']);
		$this->datasis->actusal($gecli['codbanc'], $sfecha, $gecli['monto']);

		$data=array();
		$data['tipo_doc']   = 'AN';
		$data['numero']     = $numan;
		$data['tipo']       = $gecli['fpago'];
		$data['monto']      = $montotot; //$tpreab;
		$data['montod']     = $gecli['mdolar'];
		$data['num_ref']    = $gecli['numero'];
		$data['clave']      = '';
		$data['fecha']      = $gecli['fbanco'];
		$data['banco']      = $gecli['codbanc'];
		$data['f_factura']  = $gecli['fbanco'];
		$data['cod_cli']    = $scli['cliente'];
		$data['vendedor']   = $scli['vendedor'];
		$data['cobrador']   = $scli['cobrador'];
		$data['cobro']      = $gecli['fbanco'];
		$data['transac']    = $transac;
		$data['usuario']    = $this->session->userdata('usuario');
		$data['estampa']    = date('Ymd');
		$data['hora']       = date('H:i:s');
		$data['moneda']     = $banc['moneda'];
		$data['igtf']       = $gecli['igtf'];
		$data['percepcion'] = $gecli['percepcion'];
		
		$mSQL = $this->db->insert_string('sfpa', $data);
		$ban=$this->db->query($mSQL);
		if($ban==false) memowrite($mSQL,'angestion'); 
		// Aplica percepcion
		if($gecli['igtf'] > 0){
			// Crea en sfpa
			$data['tipo_doc']   = 'AN';
			$data['numero']     = $numan;
			$data['tipo']       = 'PI';
			$data['monto']      = -$gecli['igtf'];
			$data['montod']     = round(-$gecli['igtf']*$gecli['mdolar']/$tpreab,2);
			$data['clave']      = '';
			$data['banco']      = '';
			$data['moneda']     = 'VES';
			$data['igtf']       = 0;
			$data['percepcion'] = 0;
			$mSQL = $this->db->insert_string('sfpa', $data);
			$ban=$this->db->query($mSQL);
			if($ban==false) memowrite($mSQL,'angestion'); 
			 $this->igtfp($transac);
		 }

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
		$totapli = $gecli['monto'];  // Aplica el total en gecli
		if ( count($itgecli) > 0 ){
			foreach( $itgecli AS $deta ){
				$aplica  .= ' '.$deta['tipo_doc'].$deta['numero'].',';
			} 
			$aplica = substr($aplica,0,-1); // Quita la ultima coma
			$numero = $this->datasis->fprox_numero('napan');

			$data = array(
				'numero'   => $numero,
				'fecha'    => $gecli['fbanco'],
				'tipo'     => 'C',
				'clipro'   => $scli['cliente'],
				'nombre'   => $scli['nombre'],
				'monto'    => $tcambio,  //$preab,
				'reinte'   => '',
				'observa1' => 'APLICA AN'.$numan.' A '.$aplica,
				'transac'  => $transac,
				'estampa'  => date('Ymd'),
				'hora'     => date('H:i:s'),
				'usuario'  => $this->session->userdata('usuario')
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
			$data['ppago']    = 0;
			$data['reteiva']  = '';
			$data['nroriva']  = '';
			$data['emiriva']  = '';
			$data['recriva']  = '';

			// Factor de ajuste
			$factor1 = ($totapli-$saldoant)/$preab;

			foreach($itgecli as $apl){
				$data['fecha']    = $apl['fecha'];
				$data['numero']   = $apl['numero'];
				$data['tipo_doc'] = $apl['tipo_doc'];
				$data['monto']    = $apl['monto'];
				$preabono         = $apl['preabono'];
				$ppago            = $apl['ppago'];
				
				$smov = $this->datasis->damereg('SELECT * FROM smov WHERE id='.$apl['idsmov']);
				if( $ndebito == 'S' ){   // Va con diferencia en cambio
					$razon = $this->datasis->razoncli($apl['idsmov'],$gecli['fbanco']);
					if ( $saldoant >= 0){  // El anticipo cubre el saldo
						$data['abono'] = $apl['preabono'];
					} else {
						$preabono      = round($preabono*$factor1,2);
						$data['abono'] = round($preabono/$razon,2);
					}
				} else {
					$data['abono']           = $preabono;
					$abonoge[$apl['idsmov']] = $preabono;
				}

				$data['abono'] -= $ppago;
				$this->db->insert('itccli', $data);
				$mSQL = 'UPDATE smov SET abonos=if(abonos+'.$abonoge[$apl['idsmov']].'>monto,monto,abonos+'.$abonoge[$apl['idsmov']].') WHERE id='.$apl['idsmov'];
				$this->db->query($mSQL);
				$cambio = round($this->datasis->saldocli($apl['idsmov'],$gecli['fbanco'])*$data['abono'],2);

				// Genera el pronto pago
				if ($ppago > 0){
					$data['numccli']  = $numnc;
					$data['tipoccli'] = 'NC';
					$data['abono']    = $ppago;
					$data['ppago']    = $ppago;
					$this->db->insert('itccli', $data);
					//Regresa data a su valor de AN
					$data['numccli']  = $numan;
					$data['tipoccli'] = 'AN';
					$data['ppago']    = 0;
				}
			}
			
			if( $tnd > 0 ){
				if($this->datasis->traevalor('SMOVNDI','(S/N) Crea una ND por cada efecto')=='S'){
					$aidnd  = $this->datasis->creandi(
							$scli['cliente'], 
							$gecli['fbanco'], 
							$tnd, 
							'AN'.$numan, 
							$transac, 
							$efectos
						);
					$idnd = implode(',',$aidnd);
				} else {
					$idnd  = $this->datasis->creand(
							$scli['cliente'], 
							$gecli['fbanco'], 
							$tnd, 
							'AN'.$numan, 
							$transac, 
							$efectos
						);
					$aidnd = array($idnd);
				}

				$this->db->query('UPDATE smov SET abonos=monto WHERE tipo_doc<>"AN" AND id IN ('.$idnd.')');
				$smov = $this->datasis->dameareg('SELECT numero, monto FROM smov WHERE id IN ('.$idnd.')');
				
				foreach($smov AS $smov1 ){
					$data = array();
					$data['tipoccli'] = 'AN';
					$data['numccli']  = $numan;
					$data['cod_cli']  = $scli['cliente'];
					$data['tipo_doc'] = 'ND';
					$data['fecha']    = $gecli['fbanco'];
					$data['numero']   = $smov1['numero'];
					$data['abono']    = $smov1['monto'];   //$tnd; //$cambio - $preab;
					$data['cambio']   = 0;
					$data['monto']    = $smov1['monto'];   //$tnd; //$cambio - $preab;
					$data['transac']  = $transac;
					$data['usuario']  = $this->session->userdata('usuario');
					$data['estampa']  = date('Ymd');
					$data['hora']     = date('H:i:s');
					$data['ppago']    = $data['reten'] = $data['mora'] = 0;
	
					$mSQL = $this->db->insert_string('itccli', $data);
					$ban=$this->db->query($mSQL);
					if($ban==false){ memowrite($mSQL,'ccli'); }
				}
			}
		}
		$this->db->query('DELETE FROM itgecli WHERE idgecli='.$gestion);
		$this->db->query('UPDATE gecli SET status="C" WHERE id='.$gestion);
		$aa = 'No ';
		 
		// Autoriza el pedido
		if( $gecli['tipo_doc']=='AN' && !empty($gecli['pedido'])){
			$this->db->query('UPDATE pfac SET nanticipo="'.$numan.'" WHERE numero="'.$gecli['pedido'].'"');
			$aa = 'Actualizo pfac';
		}
		echo 'Anticipo creado y las facturas fueron abonadas ';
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

	//******************************************************************
	// IGTF percibido
	function igtfp($transac){
		$dbtransac 	= $this->db->escape($transac);
		$asumeigtf = trim($this->datasis->traevalor('ASUMEIGTF','ASUME LA EMPRESA EL PAGO DE IGTF S/N','HRES'));
		if($asumeigtf == 'S'){
			//Coloca el igtf en pfac
			$mSQL = '
				UPDATE sfpa a
				JOIN tarjeta b ON a.tipo=b.tipo
				SET a.igtf = round(a.monto*(b.percepcion)/100,2)
				WHERE transac = '.$dbtransac.' AND b.percepcion>0 AND a.igtf=0';
			$this->db->query($mSQL);
			$mSQL = '
				UPDATE sfpa a
				JOIN tarjeta b ON a.tipo=b.tipo
				SET a.monto = a.monto+a.igtf
				WHERE transac = '.$dbtransac.' AND b.percepcion>0 AND a.igtf>0';
			$this->db->query($mSQL);

			// Crea los 2 movimientos en sfpa
			$mSQL = '
			INSERT INTO sfpa (
				tipo_doc,numero,tipo,monto,num_ref,fecha,banco,f_factura,cod_cli,vendedor,
				cobrador,almacen,transac,usuario,estampa,hora,cierre,moneda,montod,cambiod,
				montodivd,dolarcambio,percepcion,igtf
			)
			SELECT 
				a.tipo_doc, a.numero, "PI" tipo, -a.igtf monto, "" num_ref, a.fecha, a.banco, a.f_factura, a.cod_cli, a.vendedor,
				a.cobrador, a.almacen, a.transac, a.usuario, a.estampa, a.hora, a.cierre, "VES" moneda, 0 montod, 0 cambiod, 
				a.montodivd, a.dolarcambio, 0 percepcion, 0 igtf
			FROM sfpa a 
			JOIN tarjeta b ON a.tipo=b.tipo
			WHERE transac = '.$dbtransac.' AND b.percepcion>0 AND a.igtf>0';
			$this->db->query($mSQL);
			$mSQL = '
			INSERT INTO sfpa (
				tipo_doc,numero,tipo,monto,num_ref,fecha,banco,f_factura,cod_cli,vendedor,
				cobrador,almacen,transac,usuario,estampa,hora,cierre,moneda,montod,cambiod,
				montodivd,dolarcambio,percepcion,igtf
			)
			SELECT 
				a.tipo_doc, a.numero, "TX" tipo, a.igtf monto, "" num_ref, a.fecha, a.banco, a.f_factura, a.cod_cli, a.vendedor,
				a.cobrador, a.almacen, a.transac, a.usuario, a.estampa, a.hora, a.cierre, "VES" moneda, 0 montod, 0 cambiod, 
				a.montodivd, a.dolarcambio, 0 percepcion, 0 igtf
			FROM sfpa a 
			JOIN tarjeta b ON a.tipo=b.tipo
			WHERE transac = '.$dbtransac.' AND b.percepcion>0 AND a.igtf>0 AND a.tipo <> "PI"';
			$this->db->query($mSQL);
		}

		$mSQL = '
			SELECT b.percepcion, SUM(a.igtf) igtf 
			FROM sfpa a 
			LEFT JOIN tarjeta b ON a.tipo=b.tipo
			WHERE a.transac='.$dbtransac.' AND b.percepcion>0
		';
		$rows = $this->datasis->damerow($mSQL);

		$tasa = $rows['percepcion'];
		$mSQL = 'SELECT * FROM smov WHERE tipo_doc IN ("AB","AN") AND transac='.$dbtransac;
		$smov = $this->datasis->damerow($mSQL);

		if($rows['igtf'] > 0){
			//Llena pigtf
			$numero = $this->datasis->fprox_numero('nigtf');

			$data=array();
			$data['numero']   	= $numero;
			$data['fecha']    	= $smov['fecha'];
			$data['tipo_doc'] 	= $smov['tipo_doc'];
			$data['no_doc']   	= $smov['numero'];
			$data['cod_cli']  	= $smov['cod_cli'];
			$data['base_imp']  	= round($rows['igtf']*100/$tasa, 2);
			$data['tasa']     	= $tasa;
			$data['percepcion'] = $rows['igtf'];
			$data['transac']   	= $transac;

			$this->db->insert('pigtf', $data);

			$mSQL = "UPDATE sfpa SET percepcion=${tasa} WHERE transac='${transac}' AND moneda IN ('USD', 'COP', 'EUR')";
			$this->db->query($mSQL);

			$this->igtfpnd($transac);

			//Arregla itccli
			$mSQL = 'UPDATE itccli SET monto = abono WHERE transac = '.$dbtransac;
			$this->db->query($mSQL);

			// Arregla smov
			$mSQL = 'UPDATE smov SET monto=monto+'.$rows['igtf'].' WHERE tipo_doc="AB" AND transac='.$dbtransac;
			$this->db->query($mSQL);
		}
	}

	//******************************************************************
	//Crea ND por IGTF Percibido
	function igtfpnd($transac){
		$ndnumero = '';
		// Revisa si tiene PI en sfpa
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM sfpa WHERE tipo="PI" AND transac="'.$transac.'"');
		if ( $hay == 0){
			$mSQL = "
			INSERT INTO sfpa (tipo_doc,numero,     tipo,       monto, num_ref,    clave, fecha,    banco, f_factura, cod_cli, vendedor, cobrador, cobro, cambio, almacen, transac, usuario, estampa, hora, cierre, deposito, cuentach,       moneda,   percepcion,   montod, cambiod, montodivd, dolarcambio,   igtf)
			SELECT            tipo_doc,numero,'PI' tipo, -igtf monto, num_ref, '' clave, fecha, '' banco, f_factura, cod_cli, vendedor, cobrador, cobro, cambio, almacen, transac, usuario, estampa, hora, cierre, deposito, cuentach, 'VES' moneda, 0 percepcion, 0 montod, cambiod, montodivd, dolarcambio, 0 igtf
			FROM sfpa
			WHERE transac= '$transac' AND igtf<>0 ";
			$this->db->query($mSQL);
		}
		
		$cod_cli  = $this->datasis->dameval("SELECT cod_cli FROM pigtf WHERE transac = '${transac}'");

		$nombre   = $this->datasis->dameval("SELECT nombre FROM scli  WHERE cliente = '${cod_cli}'");
		$dire11   = $this->datasis->dameval("SELECT dire11 FROM scli  WHERE cliente = '${cod_cli}'");
		$dire12   = $this->datasis->dameval("SELECT dire12 FROM scli  WHERE cliente = '${cod_cli}'");

		$fecha    = $this->datasis->dameval("SELECT fecha      FROM pigtf WHERE transac = '$transac'");
		$monto    = $this->datasis->dameval("SELECT percepcion FROM pigtf WHERE transac = '$transac'");

		$vende    = $this->datasis->dameval("SELECT vendedor FROM smov  WHERE transac = '${transac}'");
		$observa  = $this->datasis->dameval("SELECT observa1 FROM smov  WHERE transac = '${transac}'");
		$fecha    = $this->datasis->dameval("SELECT fecha    FROM smov  WHERE transac = '${transac}'");

		//Hace la ND en sprm
		$mmSQL 	 = 'SELECT SUM(percepcion) AS monto, fecha FROM pigtf WHERE transac='.$this->db->escape($transac);
		$qquery  = $this->db->query($mmSQL);
		$xnumero = 'P'.$this->datasis->fprox_numero('npigtf',-1);

		//Busca las fc relacionadas
		$afectadas = '';
		$mSQL = 'SELECT numero FROM itccli WHERE transac = '.$this->db->escape($transac);
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$afectadas .= $row->numero.',';
			}
		}

		foreach ($qquery->result() as $rrow){
			$data=array();
			$data['tipo_doc'] = 'ND';
			$data['numero']   = $xnumero;
			$data['cod_prv']  = 'PIGTF';
			$data['nombre']   = 'IGTF PERCIBIDO POR ENTERAR';
			$data['fecha']    = $rrow->fecha;
			$data['monto']    = $rrow->monto;
			$data['impuesto'] = 0;
			$data['vence']    = date('Ymd',mktime(0, 0, 0, substr($rrow->fecha,5,2)+1, 3, substr($rrow->fecha,0,4)));
			$data['observa1'] = 'PIGTF VTAS M.E, FC '.$afectadas; 
			$data['tipo_op']  = '';
			$data['reten']    = 0 ;
			$data['ppago']    = 0 ;
			$data['control']  = '';
			$data['cambio']   = 0 ;
			$data['mora']     = 0 ;
			$data['abonos']   = 0 ;
			$data['transac']  = $transac;
			$data['usuario']  = $this->session->userdata('usuario');
			$data['estampa']  = date('Y-m-d');
			$data['hora']     = date('H:i:s');
		
			$this->db->insert('sprm', $data);
		}
	}


	//******************************************************************
	// Corregir cxp de igtf
	function arreglaigtf($fecha='20250815'){
		// Busca los que faltan
		$mSQL = '
			SELECT a.transac
			FROM pigtf a
			LEFT JOIN sprm b ON a.transac=b.transac AND b.cod_prv="PIGTF"
			WHERE a.fecha >= '.$fecha.' AND b.cod_prv IS NULL 
			ORDER BY a.transac';
		$tran = $this->datasis->dameareg($mSQL);
		//Genera uno por uno
		if(!empty($tran)){
			foreach($tran AS $t){
				$this->igtfpnd($t['transac']);
			}
		}
	}

	//******************************************************************
	// Guarda directo cuando es divisa
	function pagodiv($gestion,$referencial){
		$gestion = intval($gestion);
		if ($gestion == 0){
			echo 'Error del identificador de gestion';
			return;
		}

		if(empty($referencial)){
			echo 'Error del numero de gestion';
			return;
		}
		
		$this->_url = $this->url.'pagodiv/'.$gestion.'/insert';

		$_POST = array();
		
		$dbgestion     = $this->db->escape($gestion);
		$dbreferencial = $this->db->escape($referencial);

		$salida    = '';
		$psaldo    = 0;
		$hoydolar  = $this->datasis->tasafechaeu();
		
		$cliente = $this->datasis->dameval('SELECT b.cliente FROM gecli a JOIN scli b ON a.cliente = b.id WHERE a.id='.$dbgestion);
		$hay     = $this->datasis->dameval('SELECT count(*)  FROM smov a WHERE a.monto > a.abonos AND tipo_doc="FC" AND a.cod_cli='.$this->db->escape($cliente));

		$saldot = $this->datasis->saldoclitot($cliente);
		$gecli  = $this->datasis->damereg('SELECT a.*, b.nombre, b.moneda, b.caja, b.percepcion FROM gecli a JOIN tarjeta b ON a.fpago=b.tipo WHERE a.id='.$dbgestion);

		// Si es diferente cambia el numero
		if ($referencial <> $gecli['numero']){
			$numant = $gecli['numero'];
			$this->db->query('UPDATE gecli SET numero='.$dbreferencial.' WHERE id='.$dbgestion);
			$gecli   = $this->datasis->damereg('SELECT a.*, b.nombre, b.moneda, b.caja, b.percepcion FROM gecli a LEFT JOIN tarjeta b ON a.fpago=b.tipo WHERE a.id='.$dbgestion);
			logusu('smov',"Pago Div cambio de numero de gestion ${gestion}, Num: ".$numant." por  ${referencial}");
		}

		if($gecli['monto'] == 0){
			//Simplemente Cierra la gestion
			$this->db->query('UPDATE gecli SET status="C" WHERE id='.$gestion);
			echo 'Gestion cerrada ';
			logusu('smov',"Pago Div gestion ${gestion} cerrada,Num: ${referencial}");
			return;
		}

		if ($gecli['tipo_doc'] == 'AN'){
			//Envia a Anticipo
			$this->angestion($gestion,'N');
			return;
		}

		$caja   = $this->datasis->dameval('SELECT banco FROM banc WHERE codbanc="'.$gecli['caja'].'"');

		$_POST['btn_submit'] = 'Guardar';
		$_POST['gestion']  = $gestion;
		$_POST['cod_cli']  = $cliente;
		$_POST['cajero']   = $this->secu->getcajero();
		$_POST['tipo_doc'] = 'AB';
		$_POST['codigo']   = '';

		$_POST['sucursal'] = '';
		$_POST['depto']    = '';
		$_POST['fecdoc']   = substr(dbdate_to_human($gecli['fbanco']),0,10);

		$montop  = round($gecli['mdolar']*$gecli['percepcion']/(100+$gecli['percepcion']),2);
		$mdolarn = $gecli['mdolar']-$montop;

		$mSQL = '
		SELECT a.id, a.cod_cli, a.nombre, a.tipo_doc, a.numero, a.fecha, a.monto, a.monto-a.abonos saldo, b.preabono, a.vence, DATEDIFF(curdate(),a.vence) dias 
		FROM itgecli b 
		JOIN smov a ON a.numero=b.numero AND a.tipo_doc=b.tipo_doc AND a.monto > a.abonos
		WHERE b.idgecli='.$dbgestion.'
		ORDER BY b.id, a.vence
		';

		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$nombre    = '';
			$saldo     = 0;
			$pabono    = 0;
			$saldod    = 0;
			$tsaldodiv = 0;
			$tpreabo   = 0;
			$tpreabod  = 0;
			$sparcial  = $gecli['monto'];

			$i = $query->num_rows();
			$j = 0;
			foreach ($query->result_array() as $row){
				$i--;
				$saldo   += $row['saldo'];
				$pabono  += $row['preabono'];
				$nombre   = $row['nombre'];
				$emidolar = $this->datasis->tasafechaeu($row['fecha']);
				$razon    = $hoydolar/$emidolar;
				$saldod1  = $row['saldo']; 
				$color    = '';
				$colorv   = '';
				if( $row['dias'] > 0){
					$saldod1  = round($row['saldo']*$razon,2);
					if ( $saldod1 < $row['saldo'] ) $saldod1  = $row['saldo']; 
					$colorv = 'color:#A52A2A;';
				}
				$saldod1 = $this->datasis->saldocli($row['id'],$gecli['fbanco']);
				$preabo  = $saldod1;
				$saldod += $saldod1;
				
				if ( $sparcial > $preabo ){
					$sparcial -= $preabo;
				} else {
					$preabo   = $sparcial;
					$sparcial = 0;
				}
				
				if ($saldod1 <> $row['saldo']) $color='color:#A52A2A;';

				if ( $i == 0){
					$preabo    = round(($mdolarn-$tsaldodiv)*$emidolar,2);
					$tsaldodiv += $mdolarn-$tsaldodiv;
				} else {
					$tsaldodiv += round($preabo/$emidolar,2);
				}
				$tpreabo += $row['preabono'];

				$_POST['tipo_doc_'.$j] = $row['tipo_doc'];
				$_POST['numero_'.$j]   = $row['numero'];
				$_POST['fecha_'.$j]    = dbdate_to_human($row['vence']);
				$_POST['monto_'.$j]    = $row['saldo'];
				$_POST['abono_'.$j]    = $row['preabono'];
				$_POST['itcambio_'.$j] = '';
				$j++;
				//if($sparcial == 0) break;
			}
			$_POST['tipo_0']      = $gecli['fpago'];
			$_POST['cambio_0']    = $tpreabo/$gecli['mdolar'];
			$_POST['moneda_0']    = $gecli['moneda'];
			$_POST['requerido_0'] = $gecli['mdolar'];
			$_POST['montodiv_0']  = $gecli['mdolar'];
			$_POST['itmonto_0']   = $pabono+$gecli['igtf'];
			$_POST['igtf_0']      = $gecli['igtf'];
			$_POST['num_ref_0']   = $referencial;
			$_POST['banco_0']     = $gecli['codbanc'];
			$_POST['percep_0']    = $gecli['percepcion'];

			$con = $this->datasis->ivaplica();
			$_POST['observa1'] = '';
			$_POST['observa2'] = '';
			$_POST['ptasa']      = $con['tasa'];
			$_POST['montasa']    = '';
			$_POST['tasa']       = '';
			$_POST['preducida']  = $con['redutasa'];
			$_POST['monredu']    = '';
			$_POST['reducida']   = '';
			$_POST['padicional'] = $con['sobretasa'];
			$_POST['monadic']    = '';
			$_POST['sobretasa']  = '';
			$_POST['exento']     = '';
		}
		//print_r($_POST);die();
		$this->genesal=false;
		ob_start();
			$this->ccli($gecli['cliente']);
			$rt=ob_get_contents();
		@ob_end_clean();
		$rt=json_decode($rt);
		echo $rt->mensaje;
	}

	//******************************************************************
	// Guarda directo pago en Bs
	function pagobs($gestion,$referencial){
		if ($gestion == 0){
			echo 'Error del numero de gestion'.$gestion;
			return;
		}
		//----------- Validaciones -----------\\
		if(empty($referencial)){
			echo 'Error del numero de gestion';
			return;
		}

		$this->_url = $this->url.'pagobs/'.$gestion.'/insert';

		$_POST = array();

		$dbgestion     = $this->db->escape($gestion);
		$dbreferencial = $this->db->escape($referencial);
		
		$salida    = '';
		$psaldo    = 0;
		$sparcial  = 0;
		$dcambio   = 0;
		$razon     = 1;
		$emidolar  = 1;

		$gecli = $this->datasis->damereg('SELECT a.*, b.nombre, b.moneda, b.caja, b.percepcion FROM gecli a LEFT JOIN tarjeta b ON a.fpago=b.tipo WHERE a.id='.$dbgestion);

		if(empty($gecli)){
			echo 'Gestion no encontrada';
			return;
		}

		// Si es diferente cambia el numero
		if ($referencial <> $gecli['numero']){
			$numant = $gecli['numero'];
			$this->db->query('UPDATE gecli SET numero='.$dbreferencial.' WHERE id='.$dbgestion);
			$gecli   = $this->datasis->damereg('SELECT a.*, b.nombre, b.moneda, b.caja, b.percepcion FROM gecli a LEFT JOIN tarjeta b ON a.fpago=b.tipo WHERE a.id='.$dbgestion);
			logusu('smov',"Pago Bs cambio de numero de gestion ${gestion}, Num: ".$numant." por  ${referencial}");
		}

		// Gestion sin monto se cierra
		if($gecli['monto'] == 0){
			$this->db->query('UPDATE gecli SET status="C" WHERE id='.$gestion);
			echo 'Gestion cerrada ';
			return;
		}

		$preabono = $this->datasis->dameval('SELECT SUM(preabono) FROM itgecli WHERE idgecli='.$gestion);
		// Envia a Anticipo
		if ($gecli['tipo_doc'] == 'AN'){
			// Para estar seguro compara los montos
			if ($preabono == $gecli['monto']){
				// Cambia a AB
				$this->db->query('UPDATE gecli SET tipo_doc="AB" WHERE id='.$gestion);
				$gecli = $this->datasis->damereg('SELECT a.*, b.nombre, b.moneda, b.caja, b.percepcion FROM gecli a LEFT JOIN tarjeta b ON a.fpago=b.tipo WHERE a.id='.$dbgestion);
			} else {
				$this->angestion($gestion);
				return;
			}
		}
		//-------- Fin de Validaciones ---------\\
		
		$cliente = $this->datasis->dameval('SELECT b.cliente FROM gecli a JOIN scli b ON a.cliente = b.id WHERE a.id='.$dbgestion);
		$hay     = $this->datasis->dameval('SELECT count(*)  FROM smov a WHERE a.monto > a.abonos AND tipo_doc="FC" AND a.cod_cli='.$this->db->escape($cliente));

		$saldot  = $this->datasis->saldoclitot($cliente);
		$caja    = $this->datasis->dameval('SELECT banco FROM banc WHERE codbanc="'.$gecli['caja'].'"');

		$hoydolar = $this->datasis->tasafechaeu($gecli['fbanco'],'oficial');
		$mdolar   = round($gecli['monto']/$hoydolar,2);
		 
		$_POST['btn_submit'] = 'Guardar';
		$_POST['gestion']  = $gestion;
		$_POST['cod_cli']  = $cliente;
		$_POST['cajero']   = $this->secu->getcajero();
		$_POST['tipo_doc'] = 'AB';
		$_POST['codigo']   = '';

		$_POST['sucursal'] = '';
		$_POST['depto']    = '';
		$_POST['fecdoc']   = substr(dbdate_to_human($gecli['fbanco']),0,10);

		$montop  = $mdolar; //round($mdolar*$gecli['percepcion']/(100+$gecli['percepcion']),2);
		$mdolarn = 0;       //$gecli['mdolar']-$montop;

		$mSQL = '
		SELECT a.id, b.id idge, b.dcambio, a.cod_cli, a.nombre, a.tipo_doc, a.numero, a.fecha, a.monto, a.monto-a.abonos saldo, b.preabono, a.vence, DATEDIFF(curdate(),a.vence) dias 
		FROM itgecli b 
		JOIN smov a ON a.numero=b.numero AND a.tipo_doc=b.tipo_doc AND a.monto > a.abonos
		WHERE b.idgecli='.$dbgestion.' AND b.preabono>0
		ORDER BY b.id
		';
		
		$pp = array();
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$saldo     = 0;
			$pabono    = 0;
			$nombre    = '';
			$saldod    = 0;
			$tsaldodiv = 0;
			$tpreabo   = 0;
			$tpreabod  = 0;
			$sparcial  = $gecli['monto'];

			$i = $query->num_rows();
			$j = 0;
			foreach ($query->result_array() as $row){
				if($sparcial > 0){
					$i--;
					$saldo   += $row['saldo'];
					$pabono  += $row['preabono'];
					$preabo   = $row['preabono'];
					$nombre   = $row['nombre'];
					$emidolar = $this->datasis->tasafechaeu($row['fecha'],'oficial');
					$razon    = $hoydolar/$emidolar;
					$saldod1  = $row['saldo']; 
					$dcambio  = 0;
	
					$saldod1 = $this->datasis->saldocli($row['id'],$gecli['fbanco']);
					$saldod += $saldod1;
	
					$descue  = $saldod1;
					//$dcambio = $saldod1-$preabo;
					$dcambio = $saldod1-$row['saldo'];
					if ($dcambio < 0) $dcambio = 0;
					$sparcial = round($sparcial,2);
	
					if ( $sparcial > $descue ){
						$sparcial -= $descue;
						$preabo    = $descue; //$sparcial;
					} else {
						$preabo   = $saldod1;
						if ($dcambio>0 && $sparcial < $descue){ //Pago proporcional
							$dcambio = round($sparcial-$sparcial/$razon ,2);
							if($dcambio<0) $dcambio = 0;
							$preabo  = $sparcial - $dcambio;
						} else {
							$saldod1 = $sparcial;
							$preabo  = $sparcial;
						}
						$sparcial = 0;
					}

					if( $sparcial < 0.02){
						$preabo  += $sparcial - $dcambio;
						$sparcial = 0;
					}
	
					$pp[$row['numero']] = $saldod1.'  '.$sparcial.'  '.$dcambio;
					$tpreabo += $preabo; //$saldod1; //$preabo; //$row['preabono'];
					$_POST['tipo_doc_'.$j] = $row['tipo_doc'];
					$_POST['numero_'.$j]   = $row['numero'];
					$_POST['fecha_'.$j]    = dbdate_to_human($row['vence']);
					$_POST['monto_'.$j]    = $row['monto'];
					$_POST['abono_'.$j]    = $row['preabono']-$row['dcambio'];    //$preabo;
					$_POST['itcambio_'.$j] = $row['dcambio'];    //$dcambio;

					$j++;
					$this->db->query('UPDATE itgecli SET preabono='.$preabo.' WHERE id='.$row['idge']);
					$this->db->query('UPDATE smov    SET preabono='.$preabo.' WHERE tipo_doc="'.$row['tipo_doc'].'" AND numero="'.$row['numero'].'"');
				}else{
					$this->db->query('DELETE FROM itgecli WHERE id='.$row['idge']);
					$this->db->query('UPDATE smov    SET preabono=0, gestion=0 WHERE tipo_doc="'.$row['tipo_doc'].'" AND numero="'.$row['numero'].'"');
				}
			}
			$_POST['tipo_0']      = $gecli['fpago'];
			$_POST['cambio_0']    = $tpreabo/$mdolar;
			$_POST['moneda_0']    = $gecli['moneda'];
			$_POST['requerido_0'] = $gecli['monto'];
			$_POST['montodiv_0']  = $mdolar;
			$_POST['itmonto_0']   = $gecli['monto'];
			$_POST['igtf_0']      = 0;
			$_POST['num_ref_0']   = $referencial;
			$_POST['banco_0']     = $gecli['codbanc'];
			$_POST['percep_0']    = 0;

			$con = $this->datasis->ivaplica();

			$_POST['observa1'] = '';
			$_POST['observa2'] = '';
			$_POST['ptasa']      = $con['tasa'];
			$_POST['montasa']    = '';
			$_POST['tasa']       = '';
			$_POST['preducida']  = $con['redutasa'];
			$_POST['monredu']    = '';
			$_POST['reducida']   = '';
			$_POST['padicional'] = $con['sobretasa'];
			$_POST['monadic']    = '';
			$_POST['sobretasa']  = '';
			$_POST['exento']     = '';
		} else {
			echo 'Gestion sin detalle de facturas';
			return;
		}

		$this->genesal=false;
		ob_start();
			$this->ccli($gecli['cliente']);
			$rt=ob_get_contents();
		@ob_end_clean();
		$rt=json_decode($rt);

		echo $rt->mensaje;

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

	// Valida montos positivos
	function positivo($val,$i){
		$this->validation->set_message('positivo', 'El campo %s debe contener un valor positivo (+)');
		$val = floatval($val);
		if ( $val>=0 )
			return true;
		else {
			$tipo = $this->input->post('tipo_'.$i);
			return ($tipo == 'DX')? true : false;
		}
	}

	// Valida pronto pago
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

		$this->db->select(array('monto - abonos AS saldo','id'));
		$this->db->from('smov');
		$this->db->where('tipo_doc', $tipo);
		$this->db->where('numero',   $numero);
		$this->db->where('cod_cli',  $cod_cli);
		
		$query = $this->db->get();
		$row   = $query->row();

		if($query->num_rows() == 0) return false;
		$saldo = $row->saldo;

		$monto = floatval($monto);
		$ppago = floatval($ppago);

		$saldoa = $this->datasis->saldocli($row->id);

		if(( round($monto+$ppago,2) )<= round($saldo,2) ){
			return true;
		}else{
			if ( round($monto+$ppago,2) <= round($saldoa,2) ){
				$this->validation->set_message('chabono', "No se le puede abonar al efecto $tipo-$numero un monto (".nformat($monto+$ppago,2).") mayor al saldo ".nformat($saldo,2).' Actualizado: '.$saldoa);
				return false;
			} else {
				$this->validation->set_message('chabono', "No se le puede abonar al efecto $tipo-$numero un monto (".nformat($monto+$ppago,2).") mayor al saldo ".nformat($saldo,2).' Actualizado: '.$saldoa);
				return false;
			}
		}
	
	}
	//******************************************************************
	// Fin cobro a clientes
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
		$query  = $this->db->query($mSQL);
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
			SELECT 'RIVA' tipo, b.periodo, b.nrocomp, a.reiva
			FROM itrivc a JOIN rivc b ON a.idrivc=b.id 
			WHERE a.tipo_doc=IF('$tipo_doc'='FC','F','D') AND a.numero=${dbnumero} AND b.anulado<>'S'
			UNION ALL
			SELECT 'RIVA' tipo, b.periodo, b.nrocomp, a.reiva
			FROM itrivc a JOIN rivc b ON a.idrivc=b.id 
			WHERE a.transac=${dbtransac}
			UNION ALL
			SELECT 'ISLR' tipo, DATE_FORMAT(b.emision,'%d/%m/%Y') emision, b.id, a.monto
			FROM itretc a
			JOIN retc b ON a.idretc=b.id
			WHERE a.tipo_doc=IF('$tipo_doc'='FC','F','D') AND a.numero=${dbnumero} AND b.anulado<>'S'
			UNION ALL
			SELECT 'ISLR' tipo, DATE_FORMAT(b.emision,'%d/%m/%Y') emision, b.id, a.monto
			FROM itretc a
			JOIN retc b ON a.idretc=b.id
			WHERE a.transac=${dbtransac}
			";
		$query = $this->db->query($mSQL);

		if($query->num_rows() > 0){
			$salida .= $td1;
			$salida .= 'Retenciones</caption>';
			$salida .= "<tr bgcolor='#e7e3e7'><td>Tipo</td><td>Per&iacute;odo</td><td align='center'>N&uacute;mero</td><td align='center'>Monto</tr>";
			foreach ($query->result_array() as $row){
				$salida .= '<tr>';
				$salida .= '<td>'.$row['tipo'].'</td>';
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
	//  Nota de debito desde una AB
	function creandab($id){
		$rt = array('status'=>'B','msj'=>'');
		$transao = $this->datasis->dameval('SELECT transac FROM smov WHERE id='.$id);
		$abnum   = $this->datasis->dameval('SELECT numero  FROM smov WHERE id='.$id);
		$usuario = $this->secu->usuario();
		$fechao  = $this->datasis->dameval('SELECT fecha FROM smov WHERE id='.$id);
		
		$oficial = $this->datasis->tasafecha($fechao,'oficial');
		$mSQLI = "
		SELECT  tipo_doc, numero, codigo, descrip, ROUND(importe/(1+porcen),2) precio,
				importe - ROUND(importe/(1+porcen),2) impuesto, importe, usuario, 
				estampa, hora, transac, cantidad, larga
		FROM (
			SELECT 
				'ND' tipo_doc, 'NNNNNNNN' numero, 'DFCAC' codigo, 'DIFERENCIA /CAMBIO CLIENTES' descrip,  
				ROUND(abonod*${oficial},2)-round(abonod*round(dolarcamnbio,2),2) importe,
				'${usuario}' usuario, CURDATE() estampa, CURTIME() hora, 'TTTTTTTT' transac, 1 cantidad, 
				CONCAT('DIFERENCIA EN CAMBIO ', aa.tipo_doc, aa.numero, ' ',aa.fecha) larga, porcen
			FROM (
				SELECT c.fecha, (b.totalg/b.totals)-1 porcen, a.tipo_doc, a.numero,
					round(b.dolarcambio,2) dolarcamnbio, a.abono, a.abonod, a.transac 
				FROM itccli a
				JOIN sfac   b ON a.tipo_doc = CONCAT(b.tipo_doc,'C') AND a.numero=b.numero
				JOIN smov   c ON a.tipoccli = c.tipo_doc AND a.numccli = c.numero
				WHERE a.transac = '${transao}' 
			) aa
		) bb
		"; 

		$mTOT = 'SELECT sum(precio) tprecio, SUM(impuesto) tiva, SUM(importe) timporte, COUNT(*) cana FROM (';
		$hay  = $this->datasis->damereg($mTOT.$mSQLI.' ) gg');
		
		if($hay['tprecio']==0) {
			$rt['msj'] = 'No hay diferencias en cambio';
			echo json_encode($rt);
			return false;
		}

		$ndebitos = $this->db->query($mSQLI);
		foreach( $ndebitos->result_array() AS $row ){
			$numerond = $this->datasis->fprox_numero('ndcli');
			$transac  = $this->datasis->fprox_numero('ntransa');
			$row['numero']  = $numerond;
			$row['transac'] = $transac;
//echo $row['numero'].' '.$row['transac'];

			$this->db->insert('itotin',$row);
			$tipo_doc = substr($row['larga'],21,2); 
			$numero   = substr($row['larga'],23,8);
			$fecha    = substr($row['larga'],32,10);

			$mSQL = "
			INSERT INTO otin (tipo_doc, numero, fecha, cod_cli, rifci, nombre, direc, dire1, totals, iva, 
						  totalg, vence, observa1,transac, usuario, estampa, hora, afecta, fafecta )
			SELECT 'ND' tipo_doc, '${numerond}' numero, CURDATE() fecha, a.cod_cli, b.rifci, a.nombre, 
				a.dire1 direc, a.dire2 dire1, 
				".$row['precio']." totals, ".$row['impuesto']." iva, ".$row['importe']." totalg, 
				CURDATE() vence, 'DIFERENCIA EN CAMBIO' observa1, '${transac}' transac, 
				'${usuario}' usuario, CURDATE() estampa, CURTIME() hora, '${numero}' afecta, '${fecha}' fafecta  
			FROM smov a
			JOIN scli b ON a.cod_cli=b.cliente
			WHERE transac = '${transao}'";
			$this->db->query($mSQL);
			$mSQL = "
			INSERT INTO smov (cod_cli, nombre, dire1, dire2, tipo_doc, numero, fecha, monto, impuesto, abonos, vence, tipo_ref, num_ref,
						  observa1, observa2, codigo, descrip, usuario, estampa, hora, transac, montasa, tasa, moneref,mascara)
			SELECT a.cod_cli, a.nombre, a.direc dire1, a.dire1 dire2, a.tipo_doc, a.numero, a.fecha, a.totalg monto, a.iva impuesto,
				0 abonos, a.vence, 'AB' tipo_ref, '${abnum}' num_ref, a.observa1, a.observa2, 'DFCAC' codigo, 'DIFERENCIA /CAMBIO CLIENTES' descrip, 
				a.usuario, a.estampa,a.hora,a.transac, a.totals montasa, a.iva tasa, 'VES' moneref,
				'VES' mascara
			FROM otin a
			JOIN scli b ON a.cod_cli=b.cliente
			WHERE transac = '${transac}'";
			//echo $mSQL;
			$this->db->query($mSQL);
		}

		/*
		//$mSQLI = str_replace('TTTTTTTT',$transac,$mSQLI);
		//$mSQLI = str_replace('NNNNNNNN',$numero, $mSQLI);
		$mSQL1 = "INSERT INTO itotin (tipo_doc, numero, codigo, descrip, precio, impuesto, importe,
					  usuario, estampa, hora, transac, cantidad, larga)";
		$this->db->query($mSQL1.$mSQLI);
		*/
		logusu('smov',"ND a abonos ${numero} CREADO, Monto: ".$hay['timporte']);
		$rt['status'] = 'A';
		$rt['msj']    = 'ND creada '.$numero.' por unonto'.$hay['timporte'];
		echo json_encode($rt);

	}


	//******************************************************************
	//  Nota de credito a factura pagada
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
		$cliente   = $do->get('cod_cli');
		$dbcliente = $this->db->escape($cliente);

		$ndmonto = $ndexento = $ndtasa = $ndreducida = $ndiva = 0;
		$ndsobretasa = $ndmontasa = $ndmonredu = $ndmonadic = 0;
		$mSQL= 'SELECT totalg,exento,tasa,reducida,sobretasa,montasa,monredu,monadic,iva FROM otin WHERE tipo_doc=\'ND\' AND afecta='.$dbfactura.' AND cod_cli='.$dbcliente;
		$row = $this->datasis->damerow($mSQL);
		if(!empty($row)){
			$ndiva       = floatval($row['iva']);
			$ndmonto     = floatval($row['totalg']);
			$ndexento    = floatval($row['exento']);
			$ndtasa      = floatval($row['tasa']);
			$ndreducida  = floatval($row['reducida']);
			$ndsobretasa = floatval($row['sobretasa']);
			$ndmontasa   = floatval($row['montasa']);
			$ndmonredu   = floatval($row['monredu']);
			$ndmonadic   = floatval($row['monadic']);
		}

		$monto  = floatval($do->get('monto'));

		$mSQL= 'SELECT transac,cod_cli,nombre,direc,dire1,totalg,iva,exento,tasa,reducida,sobretasa,montasa,monredu,monadic,numero FROM sfac WHERE tipo_doc=\'F\' AND numero='.$dbfactura;
		$row = $this->datasis->damerow($mSQL);
		if(empty($row)){
			$do->error_message_ar['pre_ins']='Factura inexistente.';
			return false;
		}
		$pamonto = floatval($row['totalg'])+$ndmonto;
		if($monto > $pamonto){
			$do->error_message_ar['pre_ins']='No puede  hacer una nota de credito por un monto mayor al de la factura '.nformat($pamonto);
			return false;
		}
		$do->set('cod_cli', $row['cod_cli']);
		$do->set('nombre' , $row['nombre']);
		$do->set('dire1'  , $row['direc']);
		$do->set('dire2'  , $row['dire1']);

		$exento    =$ndexento    + floatval($row['exento']);
		$tasa      =$ndtasa      + floatval($row['tasa']);
		$reducida  =$ndreducida  + floatval($row['reducida']);
		$sobretasa =$ndsobretasa + floatval($row['sobretasa']);
		$montasa   =$ndmontasa   + floatval($row['montasa']);
		$monredu   =$ndmonredu   + floatval($row['monredu']);
		$monadic   =$ndmonadic   + floatval($row['monadic']);
		$iva       =$ndiva       + floatval($row['iva']);
		$totalg    =floatval($row['totalg']);
		$ttransac  =$row['transac'];
		$dbttransac=$this->db->escape($ttransac);

		$saldo = $this->datasis->dameval('SELECT monto-abonos FROM smov WHERE tipo_doc=\'FC\' AND numero='.$dbfactura.' AND transac='.$dbttransac);
		$saldo = abs(floatval($saldo));
		if($saldo>=$monto){
			$do->error_message_ar['pre_ins']='La factura seleccionada todavia tiene suficiente saldo disponible';
			return false;
		}
		//$factor=$monto/$totalg;

		$do->set('abonos'   ,0);
		$do->set('vence'    ,$fecha);

		$ncexento    = floatval($do->get('exento'));
		$nctasa      = floatval($do->get('tasa'));
		$ncreducida  = floatval($do->get('reducida'));
		$ncsobretasa = floatval($do->get('sobretasa'));
		$ncmontasa   = floatval($do->get('montasa'));
		$ncmonredu   = floatval($do->get('monredu'));
		$ncmonadic   = floatval($do->get('monadic'));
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
	//
	//Fin Nota de credito a factura pagada
	//******************************************************************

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
			$edit->container = new containerField('impresion','Elija el formato: '.anchor('formatos/'.$sfacforma.'/CCLINC/'.$uid,'PDF').' '.anchor('formatos/descargartxt/CCLINC/'.$uid,'TXT'));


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
							$data['fecha']    = $fecha;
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
							$ban  = $this->db->simple_query($mSQL);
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
	// Pre Cobro a clientes
	//
	function pccli($id_scli){
		$id_scli = intval($id_scli);
		$row     = $this->datasis->damerow("SELECT cliente,nombre,rifci,cobrador,vendedor FROM scli WHERE id=${id_scli}");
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
		$edit->servicio->rule        = 'max_length[17]|numeric';
		$edit->servicio->css_class   = 'inputnum';
		$edit->servicio->size        = 15;
		$edit->servicio->maxlength   = 17;
		$edit->servicio->insertValue = '0.00';

		$edit->cambiod = new inputField('US$.','cambiod');
		$edit->cambiod->rule        = 'max_length[12]|numeric';
		$edit->cambiod->css_class   = 'inputnum';
		$edit->cambiod->size        = 11;
		$edit->cambiod->maxlength   = 17;
		$edit->cambiod->insertValue = '0.00';

		$edit->observa1 = new  textareaField('Comentario o acuerdo hablado','observa1');
		$edit->observa1->cols  = 60;
		$edit->observa1->rows  = 1;
		$edit->observa1->style = 'width:97%;';

		$edit->descrip = new inputField('Banco del Cliente','descrip');
		$edit->descrip->size =30;

		$edit->percepcion = new inputField('igtf','percepcion');
		$edit->percepcion->size = 30;
		$edit->percepcion->mode = 'autohide';

		$edit->banco = new dropdownField('Banco', 'banco');
		$edit->banco->option('','Ninguno');
		$edit->banco->options('
		SELECT codbanc,CONCAT_WS(" ",codbanc,TRIM(banco),numcuent) FROM banc
		WHERE tbanco <> "CAJ" ORDER BY codbanc');
		$edit->banco->style  ='width:200px;';

		$edit->fpago = new dropdownField('Forma de Pago', 'fpago');
		$edit->fpago->option('','Ninguno');
		$edit->fpago->options('SELECT tipo, nombre FROM tarjeta WHERE activo="S" ORDER BY nombre');
		$edit->fpago->style  ='width:200px;';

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

		$edit->pedido = new dropdownfield('Pedido','pedido');
		$edit->pedido->option('','Ninguno');
		$edit->pedido->options('SELECT numero, numero descrip FROM pfac WHERE prepago="S" AND autoriza="N" AND (factura IS NULL OR factura="") AND (nanticipo IS NULL OR nanticipo="") AND cod_cli='.$this->db->escape($cliente));
		$edit->pedido->style  ='width:70px;';

		$ivas = $this->datasis->ivaplica();

		//**************************************************************
		//inicio detalle itccli
		//
		$i=0;
		$arr_ivas=$arr_parr=array();
		//$this->db->query('UPDATE smov SET preabono=0 WHERE preabono IS NULL AND tipo_doc="FC" AND monto>abonos');
		
		$edit->detail_expand_except('itccli');
		$sel=array('a.tipo_doc','a.numero','a.vence fecha', 'a.fecha emision','a.monto','a.abonos','a.monto - a.abonos AS saldo','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.impuesto','a.reduiva','COALESCE(c.nfiscal,a.nfiscal) AS nfiscal','c.manual','a.reteiva','c.id AS sfacid','c.nromanual','a.preabono','datediff(curdate(),a.vence) dias, a.id');
		$this->db->select($sel);
		$this->db->from('smov AS a');
		$this->db->join('sfac AS c','a.transac=c.transac AND a.numero=c.numero AND ((a.tipo_doc=\'FC\' AND c.tipo_doc=\'F\') OR (a.tipo_doc=\'NC\' AND c.tipo_doc=\'D\'))','left');
		$this->db->where('a.cod_cli',$cliente);
		$this->db->where('a.monto > a.abonos');
		$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
		$this->db->order_by('a.vence');
		$query = $this->db->get();

		$tsaldob = 0;
		$tsaldoa = 0;
		$tsaldod = 0;
		foreach($query->result() as $row){
			// Calcula el nuevo saldo considerando los preabonos
			$preabdo = $this->datasis->dameval('SELECT SUM(a.preabono) pab FROM itgecli a JOIN gecli b ON a.idgecli=b.id WHERE a.tipo_doc="'.$row->tipo_doc.'" AND a.numero="'.$row->numero.'" AND b.status="A"');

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

			// Dolar a la Emision
			$emidolar = $this->datasis->tasafechaeu($row->emision);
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
			$edit->$obj->style = 'color:red';
			$edit->$obj->title='Fecha de Emision: '.dbdate_to_human($row->emision);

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
			if ( $row->dias > 0)
				$edit->$obj = new freeField($obj,$obj,'<div id="saldo_'.$i.'" style="color:red;"><b>'.nformat($row->saldo-$preabdo).'</b></div>');
			else
				$edit->$obj = new freeField($obj,$obj,'<div id="saldo_'.$i.'" style="color:green;">'.nformat($row->saldo-$preabdo).'</div>');
			$edit->$obj->ind = $i;

			$obj='montod_'.$i;
			$edit->$obj = new freeField($obj,$obj,'<div id="montod_'.$i.'">'.nformat(round($row->monto/$emidolar,2)).'</div>');
			$edit->$obj->ind = $i;

			$obj='saldod_'.$i;
			$edit->$obj = new freeField($obj,$obj,'<div id="saldod_'.$i.'">'.nformat(round(($row->saldo-$preabdo)/$emidolar,2)).'</div>');
			$edit->$obj->ind = $i;

			$hoydolar = $this->datasis->tasafechaeu();

			$razon  = $hoydolar/$emidolar;
			$ndeb   = round($row->saldo*$razon,2);
			if ( $row->dias <= 0) $ndeb = $row->saldo-$row->preabono; 

	        $obj='abono_'.$i;
			$edit->$obj = new inputField('Abono',$obj);
			$edit->$obj->db_name       = 'abono';
			$edit->$obj->rel_id        = 'itccli';
			$edit->$obj->rule          = "max_length[18]|numeric|positive|callback_chabono[$i]";
			$edit->$obj->css_class     = 'inputnum';
			$edit->$obj->showformat    = 'decimal';
			$edit->$obj->autocomplete  = false;
			$edit->$obj->disable_paste = true;
			$edit->$obj->size          = 15;
			$edit->$obj->maxlength     = 18;
			$edit->$obj->ind           = $i;
			$edit->$obj->insertValue   = 0; //round($row->preabono,2);
			//$edit->$obj->onfocus      = 'itsaldo(this,'.round($row->saldo-$preabdo,2).');';
			$edit->$obj->type='inputhidden';

	        $obj='ppago_'.$i;
			$edit->$obj = new inputField('Pronto Pago',$obj);
			$edit->$obj->db_name       = 'ppago';
			$edit->$obj->rel_id        = 'itccli';
			$edit->$obj->rule          = "max_length[18]|numeric|positive|callback_chppago[$i]";
			$edit->$obj->css_class     = 'inputnum';
			$edit->$obj->showformat    = 'decimal';
			$edit->$obj->autocomplete  = false;
			$edit->$obj->insertValue   = $row->impuesto;
			$edit->$obj->disable_paste = true;
			$edit->$obj->size          = 15;
			$edit->$obj->maxlength     = 18;
			$edit->$obj->ind           = $i;
			$edit->$obj->onchange      = "itppago(this,'$i');";
			$edit->$obj->type='inputhidden';

	        $obj='impuesto_'.$i;
			$edit->$obj = new freeField($obj,$obj,nformat($row->impuesto));
			$edit->$obj->ind = $i;

	        $obj='priori_'.$i;
			$edit->$obj = new checkboxField('Priorizar', $obj, 'S','N');
			$edit->$obj->insertValue = 'N';
			$edit->$obj->rule        ='enum[S,N]';
			$edit->$obj->onchange    = "subeobs('".$row->tipo_doc.$row->numero."',".$i.");";

			$obj='saldoa_'.$i;
			if ( $row->dias > 0)
				$edit->$obj = new freeField($obj,$obj,'<b  style="color:green;"><div id="saldoa_'.$i.'">'.nformat($ndeb-$preabdo).'</div></b>');
			else 
				$edit->$obj = new freeField($obj,$obj,'<b><div id="saldoa_'.$i.'">'.nformat($ndeb-$preabdo).'</div></b>');
			$edit->$obj->ind = $i;

			$gestion = $this->buscagestion($row->tipo_doc,$row->numero);
			$obj='preabono_'.$i;
			if ($gestion > 0){
				$edit->$obj = new freeField($obj,$obj,'<span title="'.$gestion.'">'.nformat($row->preabono).'</span>');
			}else{
				$edit->$obj = new freeField($obj,$obj,'<span title="'.$gestion.'">'.nformat(0).'</span>');
				// Arregla en smov preabono debe ser 0 si no hay gestion
				$this->db->query('UPDATE smov SET preabono=0 WHERE tipo_doc="'.$row->tipo_doc.'" AND numero="'.$row->numero.'" ');
			}
			
			$edit->$obj->ind = $i;

			$tsaldob += $row->saldo-$preabdo;
			$tsaldod += round($row->saldo/$emidolar,2);
			$tsaldoa += $ndeb;
		
			$i++;
		}

		//**************************************************************
		// Fin de campos para detalle,inicio detalle2 sfpa
		//
		$edit->tipo_doc = new  dropdownField('Tipo doc.', 'tipo_doc');
		$edit->tipo_doc->option('AB','Abono');
		$edit->tipo_doc->option('AN','Anticipo');
		$edit->tipo_doc->insertValue='AB';
		$edit->tipo_doc->style='width:140px;';
		$edit->tipo_doc->onchange='chtipodoc()';
		$edit->tipo_doc->rule ='enum[AB,AN]|required';

		$obj='tsaldob';
		$edit->$obj = new freeField($obj,$obj,nformat($tsaldob,2));
		$edit->$obj->ind = $i;

		$obj='tsaldod';
		$edit->$obj = new freeField($obj,$obj,nformat($tsaldod,2));
		$edit->$obj->ind = $i;

		$obj='tsaldoa';
		$edit->$obj = new freeField($obj,$obj,nformat($tsaldoa,2));
		$edit->$obj->ind = $i;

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
		$cliente  	= $do->get('cod_cli');
		$estampa  	= $do->get('estampa');
		$hora     	= $do->get('hora');
		$usuario  	= $do->get('usuario');
		$cod_cli  	= $do->get('cod_cli');
		$tipo_doc 	= $do->get('tipo_doc');
		$fecha    	= $this->input->post('fecdoc');
		$descrip  	= trim($do->get('observa1'));
		$bancocli 	= $do->get('descrip');
		$codigo   	= $do->get('codigo');
		$vendedor 	= $do->get('vendedor');
		$servicio 	= $do->get('servicio');
		$cambiod  	= $do->get('cambiod');
		$num_op   	= $do->get('num_op');
		$banco    	= $do->get('banco');
		$pedido   	= $_POST['pedido'];
		$morden   	= $_POST['morden'];
		$percepcion	= $_POST['percepcion'];
		$fpago      = $_POST['fpago'];
		$moneda   	= $_POST['moneda'];

		$cambiod  	= floatval($cambiod);
		$percepcion = floatval($percepcion);

		$igtf		= $cambiod*($percepcion/100);

		// Aviso 
		$fecprox  = $this->input->post('fecprox');
		$horaprox = $this->input->post('horaprox');
		$recorda  = $this->input->post('recorda');

		// Ordena las prioridades
		$aorden = array();
		if (!empty($morden)){
			if (substr($morden, -1) == ',') $morden = substr($morden,0,-1);
			$aorden = explode( ',', $morden );
		} 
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

		// Calcular servicio
		$mo = 0;
		$md = 0;
		$sa = 0;
		if (!empty($aorden)){
			for ($i = 0; $i < count($aorden); $i++) {
				$smov = $this->datasis->damereg('SELECT monto mo, montod md, monto-abonos sa FROM smov WHERE tipo_doc="'.substr($aorden[$i],0,2).'" AND numero="'.substr($aorden[$i],2).'"');
				$mo  += $smov['mo'];
				$md  += $smov['md'];
				$sa  += $smov['sa'];
				//$this->db->insert('gecliprio',array('idgecli'=>$idgest,'tipo_doc'=>substr($aorden[$i],0,2),'numero'=>substr($aorden[$i],2)));
			}
		}

		if ( $cambiod > 0 ) $servicio = $sa;
		$tasaprm = 1;
		if($md>0) $tasaprm  = round($mo/$md,2);
		$i = 0;

		while (array_key_exists('tipo_doc_'.$i, $_POST)){
			$i++;
		}
		$cana = $i;
		if ($cana <0) $cana = 0;

		$rel      = 'itccli';
		$abono    = 0;
		$servicio = round($servicio,2);
		$abono    = round($abono,2);
		if($servicio < $abono){
			$do->error_message_ar['pre_ins']='El monto depositado no puede ser menor al monto abonado '.$servicio.' '.$abono;
			return false;
		}

/*
		if($servicio <= 0){
			$do->error_message_ar['pre_ins']='El monto debe ser mayor que 0 '.$servicio.' abono='.$abono.'  i='.$i.'  mo='.$mo.'  md='.$md.' sa='.$sa;
			return false;
		}
*/

		$mSQL = '
		SELECT count(*) 
		FROM gecli 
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
		$data['cliente']  	= $scli['id'];
		$data['descrip']  	= $descrip;
		$data['usuario']  	= $this->session->userdata('usuario');
		$data['monto']    	= round($servicio*(100+$percepcion)/100,2);
		$data['codbanc']  	= $banco;
		$data['numero']   	= $num_op;
		$data['fbanco']    	= human_to_dbdate($fecha);
		$data['bancocli'] 	= $bancocli;
		$data['status']   	= 'A';
		$data['tipo_op']  	= 'NC';
		$data['mdolar']   	= $cambiod;
		$data['tipo_doc'] 	= $tipo_doc;
		$data['pedido']   	= $pedido;
		$data['percepcion'] = $percepcion;
		$data['igtf']       = round($servicio-$servicio*100/(100+$percepcion),2);
		$data['fpago']      = $fpago;

		$this->db->insert('gecli', $data);
		$idgest = $this->db->insert_id();
		$this->db->query('UPDATE scli SET fechag=now() WHERE cliente='.$this->db->escape($data['cliente']));

		// Guarda los prioritarios
		for ($i = 0; $i < count($aorden); $i++) {
			$data = array(
				'idgecli'  => $idgest,
				'tipo_doc' => substr($aorden[$i],0,2),
				'numero'   => substr($aorden[$i],2)
			);
			$this->db->insert('gecliprio',$data);
		}

		$rel   = 'itccli';
		$abono = 0;
		$aaa   = '';

/*
// Dejar por si se desea que el operado decida que facturas abona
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
*/

		if ($tipo_doc <> 'AN') $this->aplicagestion($idgest);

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

	//******************************************************************
	// Aplica la gestion a facturas
	function aplicagestion($idgest){
		// Ajusta le percepcion
		$gecli  = $this->datasis->damereg('SELECT * FROM gecli WHERE id='.$idgest);
		$percep = $gecli['percepcion'];

		// Borra los anteriores
		$this->db->query('DELETE FROM itgecli WHERE idgecli='.$idgest);

		if($gecli['tipo_doc'] == 'AN') return;

		$cliente  = $this->datasis->dameval('SELECT cliente FROM scli WHERE id='.$gecli['cliente']);
		$cambiod  = round($gecli['mdolar']*100/(100+$gecli['percepcion']),2); 
		$igtfd    = $gecli['mdolar']- $cambiod; 
		$servicio = $gecli['monto'] - $gecli['igtf'];
		$itaabono = 0;

		$aaa = '';
		$sel=array('a.tipo_doc','a.numero','a.vence fecha', 'a.fecha emision','a.monto','a.abonos','a.monto - a.abonos - a.preabono AS saldo','a.montasa','a.monredu','a.monadic','a.tasa','a.reducida','a.sobretasa','a.exento','a.impuesto','a.reduiva','COALESCE(c.nfiscal,a.nfiscal) AS nfiscal','c.manual','a.reteiva','c.id AS sfacid','c.nromanual','a.preabono','datediff(curdate(),a.vence) dias, a.id', 'COALESCE(d.id, 0) dos');
		$this->db->select($sel);
		$this->db->from('smov      a');
		$this->db->join('sfac      c','a.transac=c.transac AND a.numero=c.numero AND ((a.tipo_doc="FC" AND c.tipo_doc="F") OR (a.tipo_doc="NC" AND c.tipo_doc="D"))','LEFT');
		$this->db->join('gecliprio d','d.numero=a.numero AND a.tipo_doc=d.tipo_doc AND d.idgecli='.$idgest);
		$this->db->where('a.cod_cli',$cliente);
		$this->db->where('a.monto > a.abonos');
		$this->db->where_in('a.tipo_doc',array('FC','ND','GI'));
		$this->db->order_by('dos, dias DESC, saldo');
		$query = $this->db->get();

		//echo $this->db->last_query();

		$tsaldob = 0;
		$tsaldoa = 0;
		$tsaldod = 0;
		$tsaldo  = $servicio;


		if ( $cambiod == 0){
			// Aplica los correspondientes segun la indizacion 
			foreach($query->result() as $row){
				$ittipo   = $row->tipo_doc;
				$itnumero = $row->numero;

				// Revisa que no esta en otra gestion
				$mSQL = '
					SELECT COUNT(*) son
					FROM itgecli a 
					JOIN gecli b ON a.idgecli=b.id 
					JOIN smov  c ON a.tipo_doc = c.tipo_doc AND a.numero = c.numero
					WHERE b.status="A" AND a.tipo_doc="'.$ittipo.'" AND a.numero="'.$itnumero.'"
					AND c.monto <= c.abonos+a.preabono';
					
				$esta = $this->datasis->dameval($mSQL);
				if ($esta>0) continue;

				if( $row->saldo >= $tsaldo ){
					// Paga completo
					$itaabono = $tsaldo;
					$tsaldo   = 0;
				} else {
					$itaabono = $row->saldo;
					$tsaldo  -= $itaabono;
				}
				if (round($itaabono,2)>0){
					$this->db->where('tipo_doc', $ittipo);
					$this->db->where('numero',   $itnumero);
					$this->db->update('smov', array('preabono'=>$itaabono, 'gestion'=>$idgest ));
					// Crea en el detalle
					$data = array(
							'tipo_doc' => $ittipo, 
							'numero'   => $itnumero, 
							'preabono' => $itaabono, 
							'idgecli'  => $idgest);
							
					$this->db->insert('itgecli', $data);
				}
				if ($tsaldo<=0) break;
			}
		} else {
			// Aplica los correspondientes segun lo cobrado en divisa 
			$tsaldo  = $cambiod;
			$igtfd   = $gecli['mdolar']-$tsaldo;
			foreach($query->result() as $row){
				$ittipo   = $row->tipo_doc;
				$itnumero = $row->numero;
				// Revisa que no esta en otra gestion
				$mSQL = '
					SELECT COUNT(*) son
					FROM itgecli a 
					JOIN gecli b ON a.idgecli=b.id 
					JOIN smov  c ON a.tipo_doc = c.tipo_doc AND a.numero = c.numero
					WHERE b.status="A" AND a.tipo_doc="'.$ittipo.'" AND a.numero="'.$itnumero.'"
					AND c.monto <= c.abonos+ a.preabono';
				$esta = $this->datasis->dameval($mSQL);
				if ($esta>0) continue;

				//Busca la tasa de la emision
				$tc    = $this->datasis->tasafechaeu($row->emision,'oficial');
				$saldo = round($row->saldo/$tc,2);
				$aaa  .= ' num:'.$itnumero.' '.$saldo.' >= '.$tsaldo.' <br>';

				if( $saldo >= $tsaldo ){
					// Paga completo
					$itaabono  = round($tsaldo*$tc,2);
					$itaabonod = $tsaldo;
					$tsaldo    = 0;
				} else {
					$itaabono  = $row->saldo;
					$tsaldo   -= $saldo;
					$itaabonod = $saldo;
				}
				if (round($itaabono,2)>0){
					$this->db->where('tipo_doc', $ittipo);
					$this->db->where('numero',   $itnumero);
					$this->db->update('smov', array('preabono'=>$itaabono, 'gestion'=>$idgest, 'preabonod'=>$itaabonod ));
					// Crea en el detalle
					$this->db->insert('itgecli',array('tipo_doc'=>$ittipo, 'numero'=>$itnumero, 'preabono'=>$itaabono, 'idgecli'=>$idgest));
				}
				if ( $tsaldo <= 0) break;
			}

			// Ajusta el monto del gecli
			$tgecli = $this->datasis->dameval('SELECT sum(preabono) FROM itgecli WHERE idgecli='.$idgest);
			if ($tgecli > 0 ){
				$igtf = round($igtfd*$tgecli/$cambiod,2);
				$tgecli += $igtf;
				$this->db->query('UPDATE gecli SET monto='.$tgecli.', igtf='.$igtf.' WHERE id='.$idgest);
			}
		}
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
	// Calcula el cambio para el dia
	function pcclicambio(){
		$fecdoc = $this->input->post('fecdoc');
		$mdolar = $this->input->post('mdolar');
		$fecdoc = human_to_dbdate($fecdoc);
		echo $this->datasis->tasafechaeu($fecdoc)*$mdolar;
	}

	//******************************************************************
	// Busca la Gestion
	function buscagestion($tipo_doc, $numero){
		$mSQL = "SELECT a.idgecli
		FROM itgecli a 
		JOIN gecli   b ON a.idgecli = b.id
		WHERE a.numero='$numero' AND a.tipo_doc='${tipo_doc}' AND b.status='A'";
		return $this->datasis->dameval($mSQL);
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
			$ret   = $this->datasis->correoenv( $from, $user, $pass, $email, $titulo.' Estado de Cuenta', $salida, $tipo='html' );	
			echo $from.' '.$user.' '.$pass.' '.$email.' '.$titulo.' Estado de Cuenta'.' '.$salida.' '.$tipo='html';
		}
	}


	//******************************************************************
	//  Instalar
	function instalar(){
		$this->datasis->traevalor('USAEURO','Expresar los montos en euros','SFAC');
		$this->datasis->creaentmenus( 'SMOVOTR', 'impigtf', 'Imprimir IGTF.', 'Imprimir IGTF' );

		//Determina si separa el boton de cobro de N.E. y crea anticipo
		$this->datasis->traevalor('SMOVNEAN','(S/N)Separa el boton de cobro de N.E. y crea anticipo');

		//Para generar nota de debito, recibo o Anticipo 
		$recibond = $this->datasis->traevalor('RECIBO/ND','GENERAR ND FISCAL, RECIBO O ANTICIPO N/R/A');

		//Determina si se cobra con diferencial cambiario para las ND
		$this->datasis->traevalor('SMOVDIFND','(S/N)Permite cobrar diferencia en cambio para ND');

		$campos=$this->db->list_fields('smov');
		if(!in_array('id',$campos)){
			$this->db->simple_query('ALTER TABLE smov DROP PRIMARY KEY');
			$this->db->simple_query('ALTER TABLE smov ADD UNIQUE INDEX `unico` (`cod_cli`, `tipo_doc`, `numero`, `fecha`)');
			$this->db->simple_query('ALTER TABLE smov ADD COLUMN id INT(11) NULL AUTO_INCREMENT, ADD PRIMARY KEY (id)');
		}

		if(!in_array('nroex'    ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN nroex     VARCHAR(15)   NULL AFTER ncredito');
		if(!in_array('sucursal' ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN sucursal  VARCHAR(2)    NULL AFTER depto');
		if(!in_array('sclisucu' ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN sclisucu  INT(11)       NULL DEFAULT NULL AFTER `nroriva`');
		if(!in_array('reduiva'  ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN reduiva   DECIMAL(10,2) NULL DEFAULT "0.00"');
		if(!in_array('rebamonto',$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN rebamonto DECIMAL(17,2) NULL DEFAULT "0.00" AFTER reduiva');
		if(!in_array('nromanual',$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN nromanual VARCHAR(50)   NULL AFTER rebamonto');
		if(!in_array('moneref'  ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN moneref   CHAR(3)       NULL DEFAULT "VES"');
		if(!in_array('dolar'    ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN dolar     DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('gestion'  ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN gestion   INT(11)       NULL DEFAULT NULL');
		if(!in_array('reparto'  ,$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN reparto   INT(11)       NULL DEFAULT "0"');
		if(!in_array('ningreso', $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN ningreso  VARCHAR(8)    NULL AFTER maqfiscal');

		// Dolarizado
		if(!in_array('dolarcambio',$campos)) $this->db->query('ALTER TABLE smov ADD COLUMN dolarcambio DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('montod',     $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN montod      DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('impuestod',  $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN impuestod   DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('abonosd',    $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN abonosd     DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('cambiod',    $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN cambiod     DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('reteivad',   $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN reteivad    DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('montasad',   $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN montasad    DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('monredud',   $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN monredud    DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('monadicd',   $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN monadicd    DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('tasad',      $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN tasad       DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('reducidad',  $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN reducidad   DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('sobretasad', $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN sobretasad  DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('exentod',    $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN exentod     DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('rebamontod', $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN rebamontod  DECIMAL(18,4) NULL DEFAULT "0"');
		if(!in_array('preabono',   $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN preabono    DECIMAL(17,2) NULL DEFAULT "0.00"');
		if(!in_array('localiza',   $campos)) $this->db->query('ALTER TABLE smov ADD COLUMN localiza    VARCHAR(8)    NULL DEFAULT NULL');

		$itcampos=$this->db->list_fields('itccli');
		if(!in_array('id',$itcampos)){
			$mSQL='ALTER TABLE itccli ADD COLUMN id INT(11) NOT NULL AUTO_INCREMENT AFTER recriva, ADD PRIMARY KEY (id)';
			$this->db->simple_query($mSQL);
		}

		$campos = $this->db->list_fields('bmov');
		if(!in_array('percepcion', $campos)) $this->db->query('ALTER TABLE bmov ADD COLUMN percepcion  DECIMAL(17,2) NOT NULL DEFAULT "0.00" COMMENT "Monto de la percepcion"');
		if(!in_array('brutod',     $campos)) $this->db->query('ALTER TABLE bmov ADD COLUMN brutod      DECIMAL(17,2) NOT NULL DEFAULT "0.00" COMMENT "Monto bruto en divisa"');

		if(!$this->db->table_exists('smovanula')){
			$mSQL="
			CREATE TABLE smovanula (
				 cod_cli   CHAR(5) NOT   NULL,
				 nombre    VARCHAR(40)   NULL DEFAULT NULL,
				 tipo_doc  CHAR(2) NOT   NULL DEFAULT '',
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
				 afecta    VARCHAR(8) NOT NULL DEFAULT '',
				 id        INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`),
				UNIQUE INDEX `unic` (`cod_cli`, `tipo_doc`, `numero`, `fecha`),
				INDEX `transaccion` (`transac`),
				INDEX `numero` (`tipo_doc`, `numero`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->simple_query($mSQL);
		}

		$itcampos=$this->db->list_fields('smovanula');
		if(!in_array('sucursal',$itcampos)){
			$this->db->simple_query("ALTER TABLE smovanula ADD COLUMN sucursal CHAR(2) NULL DEFAULT NULL AFTER afecta");
		}

		$campos=$this->db->list_fields('sfpa');
		if(!in_array('moneda',$campos)){
			$this->db->query("ALTER TABLE sfpa ADD COLUMN moneda CHAR(3) NULL DEFAULT 'VES', ADD COLUMN montodiv DECIMAL(18,2) NULL AFTER moneda");
		}
		
		$campos=$this->db->list_fields('itccli');
		if(!in_array('abonod'    ,$campos)) $this->db->query("ALTER TABLE itccli ADD COLUMN abonod DECIMAL(18,4) NULL DEFAULT '0'");

		$campos=$this->db->list_fields('gecli');
		if(!in_array('bancocli',  $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN bancocli   VARCHAR(30)   NULL DEFAULT NULL');
		if(!in_array('respuesta', $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN respuesta  TEXT          NULL DEFAULT NULL');
		if(!in_array('frespuesta',$campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN frespuesta DATETIME      NULL DEFAULT NULL');
		if(!in_array('mdolar',    $campos)) $this->db->query('ALTER TABLE gecli ADD COLUMN mdolar     DECIMAL(10,2) NULL DEFAULT "0"');   //Monto en dolares

		$campos=$this->db->list_fields('itotin');
		if(!in_array('recibodc' ,$campos)) $this->db->query('ALTER TABLE itotin ADD COLUMN recibodc VARCHAR(8) NULL DEFAULT NULL COMMENT "Recibo por diferencia en cambio"');

		$campos=$this->db->list_fields('zona');
		if (!in_array('dppago',$campos))   $this->db->query('ALTER TABLE zona ADD COLUMN dppago   CHAR(1)      NULL DEFAULT "S"  COMMENT "Aplicar descuento PP general"');

		$campos=$this->db->list_fields('tarjeta');
		if(!in_array('cierre',$campos)){ 
			$this->db->query("ALTER TABLE tarjeta ADD COLUMN cierre CHAR(1) NULL DEFAULT 'S' AFTER efectivo");
			$this->db->simple_query("UPDATE tarjeta SET cierre='N' WHERE tipo IN ('NC','DE')");
		}

		if(!$this->db->table_exists('gecliprio')){
			$mSQL="
				CREATE TABLE gecliprio (
					idgecli   INT(11)     NULL DEFAULT NULL COMMENT 'Id gecli',
					tipo_doc  VARCHAR(2)  NULL DEFAULT NULL,
					numero    VARCHAR(8)  NULL DEFAULT NULL,
					id        INT(11) NOT NULL AUTO_INCREMENT,
					PRIMARY KEY (id),
					INDEX gecli (idgecli)
				)
				COMMENT='Prioritarias'
				ENGINE=MyISAM
				ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}

		//Crea tabla PIGTF
		if(!$this->db->table_exists('pigtf')){
			$mSQL = "
			CREATE TABLE IF NOT EXISTS pigtf (
				id         INT(11)       NOT NULL AUTO_INCREMENT,
				numero     VARCHAR(8)    DEFAULT NULL COMMENT 'Número de IGTF',
				fecha      DATE          DEFAULT NULL,
				tipo_doc   VARCHAR(2)    DEFAULT NULL COMMENT 'Tipo de documento',
				no_doc     VARCHAR(8)    DEFAULT NULL COMMENT 'Número de documento',
				cod_cli    VARCHAR(5)    DEFAULT NULL COMMENT 'Código del cliente',
				base_imp   DECIMAL(17,2) DEFAULT NULL COMMENT 'Monto Base',
				tasa       DECIMAL(10,2) DEFAULT '0'  COMMENT 'Tasa del IGTF',
				percepcion DECIMAL(17,2) DEFAULT NULL COMMENT 'Percepción del IGTF',
				transac    VARCHAR(8)    DEFAULT NULL,
			PRIMARY KEY (id),
			UNIQUE KEY Numero (numero)
			) 
			ENGINE=MyISAM ";
			$this->db->query($mSQL);
		}
	}
}

/*
UPDATE sfac a
SET a.dolarcambio = (
	SELECT referencia 
	FROM monecam b 
	WHERE a.fecha >= b.fecha 
	ORDER BY b.fecha DESC LIMIT 1
);

UPDATE sfac a
SET 
a.totalsd    = round(a.totals/a.dolarcambio,2),
a.totalgd    = round(a.totalg/a.dolarcambio,2),
a.ivad       = round(a.iva/a.dolarcambio,2),
a.exentod    = round(a.exento/a.dolarcambio,2),
a.tasad      = round(a.tasa/a.dolarcambio,2),
a.reducidad  = round(a.reducida/a.dolarcambio,2),
a.sobretasad = round(a.sobretasa/a.dolarcambio,2),
a.montasad   = round(a.montasa/a.dolarcambio,2)
;

UPDATE smov a 
JOIN sfac b ON a.transac = b.transac
SET 
a.dolarcambio = b.dolarcambio,
a.montod      = b.totalgd,
a.impuestod   = b.ivad,
a.exentod     = b.exentod,
a.tasad       = b.tasad, 
a.reducidad   = b.reducidad,
a.sobretasad  = b.sobretasad,
a.montasad    = b.montasa
;

*/
