<?php
class Chgara extends Controller {
	var $mModulo='CHGARA';
	var $titp='Cheques en Garantía';
	var $tits='Cheques en Garantia';
	var $url ='finanzas/chgara/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'CHGARA', $ventana=0, $this->titp);
	}

	function index(){
		$this->instalar();
		redirect($this->url.'jqdatag');
	}

	//***************************
	//Layout en la Ventana
	//
	//***************************
	function jqdatag(){

		$grid = $this->defgrid();
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		#Set url
		$grid->setUrlput(site_url($this->url.'setdata/'));

		//Botones Panel Izq
		//$grid->wbotonadd(array('id'=>'listado',   'img'=>'assets/default/images/print.png',          'alt' => 'Listado',               'label'=>'Listado'));
		if($this->datasis->sidapuede('CHGARA','MODIFICA%')){
			$grid->wbotonadd(array('id'=>'mpendiente','img'=>'images/circuloverde.png',                  'alt' => 'Marcar Pendiente',      'label'=>'Marcar Pendiente'));
			$grid->wbotonadd(array('id'=>'depositar', 'img'=>'assets/default/images/cheque.png',         'alt' => 'Enviar a Depositar',    'label'=>'Enviar a Depositar'));
			$grid->wbotonadd(array('id'=>'cobrados',  'img'=>'assets/default/images/monedas.png',        'alt' => 'Cheques Cobrados',      'label'=>'Cheques Cobrados'));
			$grid->wbotonadd(array('id'=>'devueltos', 'img'=>'assets/default/images/process-stop32.png', 'alt' => 'Cheques Devueltos',     'label'=>'Cheques Devueltos'));
			$grid->wbotonadd(array('id'=>'cerrar',    'img'=>'images/face-cool.png',                     'alt' => 'Pagar Manualmente',     'label'=>'Pago Manual'));
			$grid->wbotonadd(array('id'=>'anular',    'img'=>'images/face-devilish.png',                 'alt' => 'Cheque Incobrable',     'label'=>'Incobrable'));
			$grid->wbotonadd(array('id'=>'pagar',     'img'=>'images/face-smile.png',                    'alt' => 'Aplicar Pago a Cliente','label'=>'Aplicar Pago a Cliente'));
		}
		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'forma1', 'title'=>'Recepcion de Depositos'),
			array('id'=>'fedita', 'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' , 'title'=>'Mostrar Registro'),
			array('id'=>'fborra', 'title'=>'Eliminar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		$funciones = '
		function fstatus(el, val, opts){
			var meco=\'<div data-status="\'+el+\'" title="Pendiente"><img src="'.base_url().'images/circuloverde.png" width="20" height="18" border="0" /></div>\';
			if(el == "E"){
				meco=\'<div data-status="\'+el+\'" title="Enviado a depositar"><img src="'.base_url().'assets/default/images/cheque.png" width="20" height="18" border="0" /></div>\';
			}else if(el == "C"){
				meco=\'<div data-status="\'+el+\'" title="Cobrado"><img src="'.base_url().'assets/default/images/monedas.png" width="20" height="18" border="0" /></div>\';
			}else if(el == "D"){
				meco=\'<div data-status="\'+el+\'" title="Devuelto"><img src="'.base_url().'images/N.gif" width="20" height="20" border="0" /></div>\';
			}else if(el == "A"){
				meco=\'<div data-status="\'+el+\'" title="Aplicado a cliente"><img src="'.base_url().'images/face-smile.png" width="20" height="20" border="0" /></div>\';
			}else if(el == "0"){
				meco=\'<div data-status="\'+el+\'" title="Incobrable"><img src="'.base_url().'images/face-devilish.png" width="20" height="20" border="0" /></div>\';
			}else if(el == "B"){
				meco=\'<div data-status="\'+el+\'" title="Cobrado Manual"><img src="'.base_url().'images/face-cool.png" width="20" height="20" border="0" /></div>\';
			}
			return meco;
		}
		function ltransac(el, val, opts){
			var link=\'<div><a href="#" onclick="tconsulta(\'+"\'"+el+"\'"+\');">\' +el+ \'</a></div>\';
			return link;
		};';

		$param['WestPanel']  = $WestPanel;
		$param['funciones']  = $funciones;
		//$param['EastPanel']  = $EastPanel;
		$param['SouthPanel'] = $SouthPanel;
		$param['listados']   = $this->datasis->listados('CHGARA', 'JQ');
		$param['otros']      = $this->datasis->otros('CHGARA', 'JQ');
		$param['temas']      = array('proteo','darkness','anexos1');
		$param['bodyscript'] = $bodyscript;
		$param['tabs']       = false;
		$param['encabeza']   = $this->titp;
		$this->load->view('jqgrid/crud2',$param);
	}


	//***************************
	//Funciones de los Botones
	//***************************
	function bodyscript($grid0){
		$mSQL  = "SELECT codbanc, CONCAT(codbanc,' ', TRIM(banco),' ', numcuent) banco
			FROM banc WHERE activo='S'  AND tbanco<>'CAJ'
			ORDER BY (tbanco='CAJ'), codbanc";
		$obanc = $this->datasis->llenaopciones($mSQL, false,  'cuenta' );
		$obanc = str_replace('"','\'', $obanc);
		$ngrid = '#newapi'.$grid0;

		$bodyscript = '<script type="text/javascript">';
		$bodyscript .= 'var grid = jQuery("#newapi'.$grid0.'");';
		$bodyscript .= 'var sstatus = "";';

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			}else{
				$.prompt("<h1>Transacci&oacute;n invalida</h1>");
			}
		};';

		$bodyscript .= '
		function chgaraadd(){
			$.post("'.site_url($this->url.'dataedit/create').'/", function(data){
				$("#fedita").html(data);
				$("#fedita").dialog("open");
			});
		};';

		$bodyscript .= '
		function chgaraedit(){
			var id = grid.jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = grid.getRowData(id);
				sta = $(ret.status).attr("data-status");
				if(sta=="P"){
					$.post("'.site_url($this->url.'dataedit/modify').'/"+id, function(data){
						$("#fedita").html(data);
						$("#fedita").dialog("open");
					});
				}else{
					$.prompt("<h1>Solo puede editar cheques pendientes</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .= '
		function chgarashow(){
			var id = grid.jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = grid.getRowData(id);
				$.post("'.site_url($this->url.'dataedit/show').'/"+id, function(data){
					$("#fshow").html(data);
					$("#fshow").dialog("open");
				});
			}else{
				$.prompt("<h1>Por favor Seleccione un Registro</h1>");
			}
		};';

		$bodyscript .='
		function chgaradel(){
			xestatus = "del";
			var id = grid.jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm("Seguro desea eliminar el registro?")){
					var ret = $("#newapi_14878196").getRowData(id);
					$.post("'.site_url($this->url.'dataedit').'/do_delete/"+id, function(data){
						try{
							var json = JSON.parse(data);
							if(json.status == "A"){
								grid.trigger("reloadGrid");
							}else{
								apprise(json.mensaje);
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
		jQuery("#listado").click(function(){
			window.open(\''.site_url('reportes/ver/CHGARA').'/\', \'_blank\', \'width=800,height=600,scrollbars=yes,status=yes,resizable=yes,screenx=((screen.availHeight/2)-400), screeny=((screen.availWidth/2)-300)\');
		});';

		// Envia a Depositar, marca el cheque status='E'
		$bodyscript .= '
		$("#depositar").click(function(){
			var s = grid.getGridParam(\'selarrrow\');
			if(s.length){
				if(sstatus=="P" || sstatus=="D"){
					meco = sumamonto(0);
					$.prompt( "<h1>Enviar a Depositar ?</h1>", {
						buttons: { Guardar: true, Cancelar: false },
						submit: function(e,v,m,f){
							if(v){
								$.get("'.site_url('finanzas/chgara/chenvia').'/"+meco,
								function(data){
									apprise("<h1>"+data+"</h1>");
									grid.trigger("reloadGrid");
								});
							}
						}
					});
				}else{
					$.prompt("<h1>Solo puede depositar cheques pendientes</h1>");
				}
			}else{
				$.prompt("<h1>Seleccione los Cheques</h1>");
			}
		});';


		// Marca como Cobrado el cheque status='C' y guarda el Nro Dep, banco y fecha
		$bodyscript .= '
		$("#cobrados").click(function(){
			var s = grid.getGridParam(\'selarrrow\');
			if(s.length){
				meco = sumamonto(0);
				$.prompt("<h1>Marcar como Cobrado?</h1>Marca solo los cheques que fueron previamente Enviados al Cobro<br/>Cuenta Bancaria: '.$obanc.'<br>Fecha del deposito: <br/> <input type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.date('d-m-Y').'\' maxlengh=\'10\' size=\'10\' ><br/>N&uacute;mero de Deposito:<br/><input type=\'text\' id=\'numdep\' name=\'numdep\' value=\'\'><br/>", {
					buttons: { Guardar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v){
							mfecha = f.mfecha.substr(6,4)+f.mfecha.substr(3,2)+f.mfecha.substr(0,2);
							if(f.numdep == ""){
								alert("Debe colocar el Nro de deposito!!!");
							}else{
								$.get("'.site_url('finanzas/chgara/chcobrados').'/"+meco+"/"+f.numdep+"/"+f.cuenta+"/"+mfecha,
								function(data){
									apprise("<h1>"+data+"</h1>");
									grid.trigger("reloadGrid");
								});
							}
						}
					}
				});
				$("#mfecha").datepicker({dateFormat:"dd-mm-yy"});
			} else {
				$.prompt("<h1>Seleccione los Cheques</h1>");
			}
		});';

		// Vuelve a marcar como Pendiente el cheque status='P'
		$bodyscript .= '
		$("#mpendiente").click(function(){
			var s = grid.getGridParam(\'selarrrow\');
			if(s.length){
				meco = sumamonto(0);
				$.prompt( "<h1>Marcar los cheques como Pendiente ?</h1>", {
					buttons: { Guardar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v){
							$.get("'.site_url('finanzas/chgara/chpendiente').'/"+meco,
							function(data){
								apprise("<h1>"+data+"</h1>");
								grid.trigger("reloadGrid");
							});
						}
					}
				});
			}else{
				$.prompt("<h1>Seleccione los Cheques</h1>");
			}
		});';

		$bodyscript .= '
		$("#devueltos").click(function(){
			var s = grid.getGridParam(\'selarrrow\');
			if(s.length){
				meco = sumamonto(0);
				$.prompt( "<h1>Marcar los cheques Devueltos ?</h1>Marca solo los cheques que fueron previamente Enviados al Cobro", {
					buttons: { Guardar: true, Cancelar: false },
					submit: function(e,v,m,f){
						if (v){
							$.get("'.site_url('finanzas/chgara/chdevueltos').'/"+meco,
							function(data){
								apprise("<h1>"+data+"</h1>");
								grid.trigger("reloadGrid");
							});
						}
					}
				});
			}else{
				$.prompt("<h1>Seleccione los Cheques</h1>");
			}
		});';

		// Marca como Cobrado el cheque status='C' y guarda el Nro Dep, banco y fecha
		$bodyscript .= '
		$("#cerrar").click(function(){
			var s = grid.getGridParam(\'selarrrow\');
			var sta;
			if(s.length == 1){
				entirerow = grid.jqGrid(\'getRowData\',s[0]);
				sta = $(entirerow["status"]).attr("data-status");
				if(sta!="C"){
					$.prompt("<h1>Cheque no cobrado o ya aplicado</h1>Seleccione uno que este depositado y cobrado");
				}else{
					$.prompt("<h1>Registrar pago y deposito manualmente?</h1>Cerrar cheque cobrado por carga manual? ", {
						buttons: { Guardar: true, Cancelar: false },
						submit: function(e,v,m,f){
							if (v){
								$.get("'.site_url('finanzas/chgara/chcerrar').'/"+entirerow["id"],
								function(data){
									apprise("<h1>"+data+"</h1>");
									grid.trigger("reloadGrid");
								});
							}
						}
					});
				}
			}else{
				$.prompt("<h1>Seleccione un solo Cheque</h1>");
			}
		});';

		// Marca como Cobrado el cheque status='C' y guarda el Nro Dep, banco y fecha
		$bodyscript .= '
		$("#anular").click(function(){
			var s = grid.getGridParam(\'selarrrow\');
			var sta;
			if(s.length == 1){
				entirerow = grid.jqGrid(\'getRowData\',s[0]);

				sta = $(entirerow["status"]).attr("data-status");
				if(sta!="P" && sta!="D"){
					$.prompt("<h1>Cheque no esta pendiente</h1>Seleccione otro");
				}else{
					$.prompt( "<h1>Anular Cheque en garantia?</h1>Anular este cheque por Incobrable? ", {
						buttons: { Guardar: true, Cancelar: false },
						submit: function(e,v,m,f){
							if (v){
								$.get("'.site_url('finanzas/chgara/chanular').'/"+entirerow["id"],
								function(data){
									apprise("<h1>"+data+"</h1>");
									grid.trigger("reloadGrid");
								});
							}
						}
					});
				}
			}else{
				$.prompt("<h1>Seleccione un solo Cheque</h1>");
			}
		});';


		// Marca como Genera dep en banco y pago a cliente
		$bodyscript .= '
		$("#pagar").click(function(){
			var s = grid.getGridParam(\'selarrrow\');
			var id = 0;
			var entirerow,sta;
			if(s.length == 1){
				entirerow = grid.jqGrid(\'getRowData\',s[0]);
				id = entirerow["id"];
				var ret   = $("#newapi'. $grid0.'").getRowData(id);
				$.post("'.site_url('finanzas/chgara/formapaga').'/"+id, function(data){
					$("#forma1").html(data);
				});
				sta = $(entirerow["status"]).attr("data-status");
				if(sta!="C"){
					$.prompt("<h1>Cheque no cobrado o ya aplicado</h1>Seleccione uno que este depositado y cobrado");
				}else{
					$("#forma1").dialog("open");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un Deposito</h1>");
			}
		});';


		// Marca como Cobrado el cheque status='C' y guarda el Nro Dep, banco y fecha
		$bodyscript .= '
		$("#forma1").dialog({
			autoOpen: false,
			height: 470,
			width: 550,
			modal: true,
			buttons: {
				"Aplicar Pago": function(){
					var bValid = true;
					//allFields.removeClass( "ui-state-error" );
					if(bValid){
						$.ajax({
							type: "POST",
							dataType: "html",
							url:"'.site_url('finanzas/chgara/chpagar').'",
							async: false,
							data: $("#pagaforma").serialize(),
							success: function(r,s,x){
								var res = $.parseJSON(r);
								if(res.status == "E"){
									apprise("<h2>Error:</h2> <h1>"+res.mensaje+"</h1>");
								}else{
									apprise("<h1>"+res.mensaje+"</h1>");
									grid.trigger("reloadGrid");
									$("#forma1").dialog("close");
									return true;
								}
							}
						});
					}
				},
				Cancel: function() {
					$("#forma1").html("");
					$(this).dialog("close");
				}
			}
		});';

		$bodyscript .= '
		function actbotones(){
			var cana=0;

			s = grid.getGridParam(\'selarrrow\');
			cana = s.length;
			if(cana==0){ sstatus=""; }

			if(cana == 1 && sstatus == "C"){
				$("#pagar").show();
			}else{
				$("#pagar").hide();
			}

			if(sstatus == "E"){
				$("#depositar").hide();
				$("#cobrados").show();
				$("#devueltos").show();
				$("#cerrar").hide();
				$("#anular").hide();
				$("#mpendiente").show();
			}else if(sstatus == "C"){
				$("#depositar").hide();
				$("#cobrados").hide();
				$("#devueltos").hide();
				if(cana == 1){
					$("#cerrar").show();
				}else{
					$("#cerrar").hide();
				}
				$("#anular").hide();
				$("#mpendiente").show();
			}else if(sstatus == "D"){
				$("#depositar").hide();
				$("#cobrados").hide();
				$("#devueltos").hide();
				$("#cerrar").hide();
				$("#anular").hide();
				$("#mpendiente").show();
			}else if(sstatus == "A"){
				$("#depositar").hide();
				$("#cobrados").hide();
				$("#devueltos").hide();
				$("#cerrar").hide();
				$("#anular").hide();
				$("#mpendiente").hide();
			}else if(sstatus == "0"){
				$("#depositar").hide();
				$("#cobrados").hide();
				$("#devueltos").hide();
				$("#cerrar").hide();
				$("#anular").hide();
				$("#mpendiente").show();
			}else if(sstatus == "B"){
				$("#depositar").hide();
				$("#cobrados").hide();
				$("#devueltos").hide();
				$("#cerrar").hide();
				$("#anular").hide();
				$("#mpendiente").show();
			}else if(sstatus == "P" || sstatus == "D"){
				$("#depositar").show();
				$("#cobrados").hide();
				$("#devueltos").hide();
				$("#cerrar").hide();
				if(cana == 1){
					$("#anular").show();
				}else{
					$("#anular").hide();
				}
				$("#mpendiente").hide();
			}else{
				$("#depositar").hide();
				$("#cobrados").hide();
				$("#devueltos").hide();
				$("#cerrar").hide();
				$("#anular").hide();
				$("#mpendiente").hide();
			}
		}';

		// Marca como Cobrado el cheque status='C' y guarda el Nro Dep, banco y fecha
		$bodyscript .= '
		function sumamonto(rowId){
			var rowcells= new Array();
			var hoy     = new Date('.date('Y').','.date('n').','.date('j').');
			var s, entirerow, fecha, sta, arrfecha;
			var total = 0;
			var meco  = "";

			s = grid.getGridParam(\'selarrrow\');
			if(rowId > 0){
				entirerow = grid.jqGrid(\'getRowData\',rowId);
				arrfecha  = entirerow["fecha"].split("-");
				fecha     = new Date(arrfecha[0],arrfecha[1],arrfecha[2])
				if(hoy < fecha){
					apprise( "<h1>Cheque no vencido</h1>" );
				}
				if(s.length == 1){
					sstatus = $(entirerow["status"]).attr("data-status");
				}
			}

			$("#totaldep").html("");
			if(s.length){
				for(var i=0;i<s.length;i++){
					entirerow = grid.jqGrid(\'getRowData\',s[i]);
					sta = $(entirerow["status"]).attr("data-status");
					if(sstatus == sta){
						fecha = new Date(entirerow["fecha"].split("-").join("/"))
						if(hoy >= fecha){
							total += Number(entirerow["monto"]);
							meco   = meco+entirerow["id"]+"-";
						}else{
							if(rowId == 0){
								grid.resetSelection(s[i]);
							}
						}
					}else{
						grid.setSelection(rowId, false);
					}
				}
				total = Math.round(total*100)/100;
				$("#totaldep").html("Bs. "+nformat(total,2));
				$("#montoform").html("Monto: "+nformat(total,2));
				montotal = total;
			}
			actbotones();

			return meco;
		};';


		$bodyscript .= '
			$("#fedita").dialog({
				autoOpen: false, height: 420, width: 500, modal: true,  closeOnEscape: false,
				buttons: {
					"Guardar": function(){
						if($("#df1").length > 0){
							var bValid = true;
							var murl = $("#df1").attr("action");
							if(bValid){
								$.ajax({
									type: "POST", dataType: "html", async: false,
									url: murl,
									data: $("#df1").serialize(),
									success: function(r,s,x){
										try{
											var json = JSON.parse(r);
											if(json.status == "A"){
												$("#fedita").dialog( "close" );
												$("#newapi'.$grid0.'").trigger("reloadGrid");
												$("#fedita").html("");
												$.prompt(r.mensaje);
												//grid.jqGrid("setSelection",json.pk.id,true);
												return true;
											}else{
												var msj = json.mensaje;
												msj = msj.replace(/(?:\r\n|\r|\n)/g, "<br />");
												$.prompt(msj);
											}
										}catch(e){
											$("#fedita").html(r);
										}
									}
								});
							}
						}else{
							$(this).dialog("close");
							$("#fedita").html("");
						}
					},
					Cancelar: function(){
						$(this).dialog( "close" );
						$("#fedita").html("");
					}
				},
				close: function(){
					$("#fedita").html("");
				}
			});';

		//$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);
		$bodyscript .= $this->jqdatagrid->bsfshow('370', '430');
		$bodyscript .= $this->jqdatagrid->bsfborra($ngrid, '300', '400' );


		$bodyscript .= '$(function(){
			$(".inputnum").numeric(".");
			actbotones();
			$("#cb_"+grid[0].id).hide();
		});';

		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//E Enviado a depositar
	//C Cobrado
	//D Devuelto
	//P Pendiente
	//A Aplicado a pago cliente
	//B Pago manual
	//0 Incobrable
	//*********************************************
	// Guarda los que se enviaron a depositar
	//*********************************************
	function chenvia(){
		$ids = $this->uri->segment(4);
		if(preg_match("/^([0-9]+\-?)+$/", $ids)>0){
			if(substr($ids,-1)=='-'){ $ids = substr($ids,0,-1); }
			$ids = str_replace('-',',',$ids);
			$mSQL = "UPDATE chgara SET status='E', enviado=CURDATE() WHERE id IN (${ids}) AND status IN ('P','D') ";
			if($this->db->query($mSQL)){
				echo 'Cheques enviados';
			}else{
				echo 'Error Guardando Cambios';
			}
		}
	}

	//*********************************************
	// Guarda los que se cobraron
	//*********************************************
	function chcobrados(){
		$ids     = $this->uri->segment(4);
		$numdep  = $this->uri->segment(5);
		$codbanc = $this->uri->segment(6);
		$fecha   = intval($this->uri->segment(7));

		$dbcodbanc= $this->db->escape($codbanc);
		$canaban  = $this->datasis->dameval("SELECT COUNT(*) AS v FROM banc WHERE codbanc=${dbcodbanc}");
		$canaban  = intval($canaban);

		if(preg_match("/^([0-9]+\-?)+$/", $ids)>0 && $canaban>0 && !empty($numdep) && !empty($codbanc) && $fecha>date('Ymd', mktime(0, 0, 0, 1,1, date('Y')-2)) && checkdate(substr($fecha,4,2),substr($fecha,6,2),substr($fecha,0,4))){
			if(substr($ids,-1)=='-'){ $ids = substr($ids,0,-1); }
			$ids = str_replace('-',',', $ids);
			$mSQL = "UPDATE chgara SET status='C', deposito=?, codbanc=?, fdeposito=? WHERE id IN (${ids}) AND status='E' ";
			$this->db->query($mSQL, array($numdep, $codbanc, $fecha));
			echo 'Cheques marcados como Cobrados '.dbdate_to_human($fecha);
			logusu('chgara',"Cheques ${ids} marcados como COBRADOS deposito:${numdep}, fecha: ${fecha}");
		}else{
			echo 'Error en los datos';
		}
	}

	//*********************************************
	// Guarda los que se devolvieron
	//*********************************************
	function chdevueltos(){
		$ids = $this->uri->segment(4);
		if(preg_match("/^([0-9]+\-?)+$/", $ids)>0){
			if(substr($ids,-1)=='-'){ $ids = substr($ids,0,-1); }
			$ids = str_replace('-',',', $ids);
			$mSQL = "UPDATE chgara SET status='D', deposito='DEVUELTO' WHERE id IN (${ids}) AND status='E'";
			$this->db->query($mSQL);
			echo 'Cheques marcados como Devueltos';
			logusu('chgara',"Cheques ${ids} marcados como DEVUELTO");
		}
	}

	//*********************************************
	// Anula los cheques incobrables
	//*********************************************
	function chanular(){
		$ids = $this->uri->segment(4);
		if(preg_match("/^([0-9]+,?)+$/", $ids)>0){
			if(substr($ids,-1)==','){ $ids = substr($ids,0,-1); }
			$mSQL = "UPDATE chgara SET status='0', deposito='INCOBRABLE' WHERE id IN (${ids}) AND status IN ('P','D')";
			$this->db->query($mSQL);
			echo 'Cheques marcados como Incobrables';
			logusu('chgara',"Cheques ${ids} marcados como INCOBRABLES");
		}
	}

	//*********************************************
	// Cierra los cheques que se depositan manualmente
	//*********************************************
	function chcerrar(){
		$ids = $this->uri->segment(4);
		if(preg_match("/^([0-9]+,?)+$/", $ids)>0){
			if(substr($ids,-1)==','){ $ids = substr($ids,0,-1); }
			$mSQL = "UPDATE chgara SET status='B', deposito='MANUAL' WHERE id IN (${ids}) AND status='C'";
			$this->db->query($mSQL);
			echo 'Cheques marcados como cobrados manualmente';
			logusu('chgara',"Cheques ${ids} marcados como COBRADOS MANUALMENTE");
		}
	}

	//*********************************************
	// Marca pendiente los cheques por error
	//*********************************************
	function chpendiente(){
		$ids = $this->uri->segment(4);
		if(preg_match("/^([0-9]+,?)+$/", $ids)>0){
			if(substr($ids,-1)==','){ $ids = substr($ids,0,-1); }
			$mSQL = "UPDATE chgara SET status='P', deposito='' WHERE id IN (${ids}) AND status<>'A'";
			$this->db->query($mSQL);
			echo 'Cheques marcados como pendiente';
			logusu('chgara',"Cheques ${ids} marcados como PENDIENTES");
		}
	}

	//*********************************************
	// Guarda los que se enviaron a depositar
	//*********************************************
	function chpagar(){
		$id       = $this->input->get_post('fid');
		$monto    = $this->input->get_post('fmonto');
		$efectos  = trim($this->input->get_post('fsele'));
		$caja     = '';
		$codbanc  = '';
		$mensaje  = '';
		$envia    = '00';
		$mcajero  = $this->secu->getcajero();

		$rt  = array('status'=>'E','numero'=>'','mensaje'=>'');
		if(empty($mcajero)){
			$rt['mensaje']= 'Debe tener un cajero asignado';
			echo json_encode($rt);
			return false;
		}

		$reg = $this->datasis->damerow("SELECT a.monto, a.cod_cli, a.deposito, a.codbanc, a.fecha, b.nombre FROM chgara AS a JOIN scli AS b ON a.cod_cli=b.cliente WHERE a.status='C' AND a.id=${id}");
		if(empty($reg)){
			$rt['mensaje']= 'Registro inexistente';
			echo json_encode($rt);
			return false;
		}

		$chmonto  = floatval($reg['monto']);
		$deposito = $reg['deposito'];
		$codbanc  = $reg['codbanc'];
		$fecha    = $reg['fecha'];
		$estampa  = date('Ymd');
		$hora     = date('H:i:s');
		$sclinom  = $reg['nombre'];
		$cod_cli  = $reg['cod_cli'];
		$dbcod_cli= $this->db->escape($cod_cli);
		$dbcodbanc= $this->db->escape($codbanc);
		$bmovnum  = str_pad($deposito,12,'0',STR_PAD_LEFT);
		$dbbmovnum= $this->db->escape($bmovnum);

		$rt['numero'] = $deposito;
		$cana = $this->datasis->dameval("SELECT COUNT(*) AS v FROM bmov WHERE codbanc=${dbcodbanc} AND tipo_op='DE' AND numero=${dbbmovnum}");
		$cana = intval($cana);
		if($cana>0){
			$rt['mensaje']= 'Ya existe un deposito con el mismo numero y banco registrado en el sistema';
			echo json_encode($rt);
			return false;
		}

		if(strlen($efectos) == 0){
			$rt['mensaje']= 'Seleccione algun efecto';
			echo json_encode($rt);
			return false;
		}

		if(preg_match("/^([0-9]+,?)+$/", $efectos)>0){
			if(substr($efectos,-1)==','){ $efectos = substr($efectos,0,-1); }
		}else{
			$rt['mensaje']= 'Error en los datos';
			echo json_encode($rt);
			return false;
		}

		$rowval = $this->datasis->damerow("SELECT COUNT(*) AS cana, SUM(monto-abonos) AS saldo, SUM(impuesto)/SUM(monto) AS factor, GROUP_CONCAT(CONCAT(tipo_doc, numero)) AS efecto FROM smov WHERE id IN (${efectos}) AND cod_cli=${dbcod_cli}");
		if(empty($rowval)){
			$rt['mensaje']= 'Error en os datos';
			echo json_encode($rt);
			return false;
		}
		if($rowval['cana']<=0){
			$rt['mensaje']= 'Efectos no validos';
			echo json_encode($rt);
			return false;
		}

		$saldo  = floatval($rowval['saldo']);
		$factor = floatval($rowval['factor']);
		$obser  = $rowval['efecto'];

		if($chmonto > $saldo){
			$rt['mensaje'] = 'Monto del cheque ('.nformat($chmonto).') es mayor que el saldo deudor ('.nformat($saldo).') , debe generar un Anticipo o seleccionar mas efectos';
			echo json_encode($rt);
			return false;
		}

		// CREA EL ABONO
		$xnumero   = $this->datasis->fprox_numero('nabcli');
		$mcontrol  = $this->datasis->fprox_numero('nsmov');
		$transac   = $this->datasis->fprox_numero('ntransa');
		$xningreso = $this->datasis->fprox_numero('ningreso');

		$data = array();
		$data['cod_cli']  = $cod_cli;
		$data['nombre']   = $sclinom;
		$data['tipo_doc'] = 'AB';
		$data['numero']   = $xnumero;
		$data['fecha']    = $fecha;
		$data['monto']    = $chmonto;
		$data['impuesto'] = $chmonto*$factor;
		$data['vence']    = $fecha;
		//$data['tipo_ref'] = $efecto['tipo_doc'];
		//$data['num_ref']  = $efecto['numero'];
		$data['observa1'] = 'PAGA: '.$obser;   //$efecto['tipo_doc'].$efecto['numero'];
		$data['observa2'] = '';
		$data['banco']    = $codbanc;
		$data['fecha_op'] = $fecha;
		$data['num_op']   = $deposito;
		$data['tipo_op']  = 'DE';
		$data['reten']    = 0;
		$data['ppago']    = 0;
		$data['cambio']   = 0;
		$data['mora']     = 0;
		$data['control']  = $mcontrol;
		$data['codigo']   = '';
		$data['descrip']  = '';
		$data['reteiva']  =  0;
		$data['nroriva']  = '';
		$data['emiriva']  = '';
		$data['ningreso'] = $xningreso;

		$data['usuario']  = $this->secu->usuario();
		$data['estampa']  = $estampa;
		$data['hora']     = $hora;
		$data['transac']  = $transac;

		$this->db->insert('smov',$data);

		// FORMA DE PAGO
		$data = array();
		$data['tipo_doc']  = 'AB';
		$data['numero']    = $xnumero;
		$data['tipo']      = 'DE';
		$data['monto']     = $chmonto;
		$data['num_ref']   = $deposito;
		$data['clave']     = '';
		$data['fecha']     = $fecha;
		$data['banco']     = $codbanc;
		$data['cambio']    = 0;
		$data['f_factura'] = $fecha;
		$data['cod_cli']   = $cod_cli;
		$data['vendedor']  = $mcajero;
		$data['cobrador']  = $mcajero;
		$data['usuario']   = $this->secu->usuario();
		$data['estampa']   = $estampa;
		$data['hora']      = $hora;
		$data['transac']   = $transac;

		$this->db->insert('sfpa',$data);

		// CARGA A EL BANCO
		$msql = "SELECT numcuent, banco, moneda, saldo FROM banc WHERE codbanc=".$dbcodbanc;
		$banreg = $this->datasis->damereg($msql);

		$data = array();
		$data['codbanc']   = $codbanc;
		$data['numcuent']  = $banreg['numcuent'];
		$data['banco']     = $banreg['banco'];
		$data['moneda']    = $banreg['moneda'];
		$data['saldo']     = $banreg['saldo'];
		$data['fecha']     = $fecha;   //Se altera la contabilidad si la fecha no es igual
		$data['benefi']    = '';
		$data['tipo_op']   = 'DE';
		$data['numero']    = $bmovnum;
		$data['monto']     = $chmonto;
		$data['clipro']    = 'C';
		$data['codcp']     = $cod_cli;
		$data['nombre']    = $sclinom;
		$data['concepto']  = 'INGRESO POR COBRANZA ';
		$data['concep2']   = '';
		$data['concep3']   = '';
		$data['status']    = 'P';
		$data['bruto']     = $chmonto;
		$data['negreso']   = $xningreso;
		$data['usuario']   = $this->secu->usuario();
		$data['estampa']   = $estampa;
		$data['hora']      = $hora;
		$data['transac']   = $transac;

		$this->db->insert('bmov',$data);
		$this->datasis->actusal($codbanc, $fecha, $chmonto);

		$resta = $chmonto;
		$query = $this->db->query("SELECT tipo_doc, numero, monto, impuesto, abonos, id, fecha FROM smov WHERE id IN (${efectos}) AND cod_cli=${dbcod_cli} ORDER BY fecha DESC, monto DESC");
		foreach($query->result_array() as $efecto){
			$itsaldo = $efecto['monto']-$efecto['abonos'];
			$abonar  = ($itsaldo > $resta)? $resta : $itsaldo;
			$resta   = $resta-$abonar;

			//Detalle en itccli
			$data = array();
			$data['numccli']  = $xnumero;
			$data['tipoccli'] = 'AB';
			$data['cod_cli']  = $cod_cli;
			$data['numero']   = $efecto['numero'];
			$data['tipo_doc'] = $efecto['tipo_doc'];
			$data['fecha']    = $fecha;
			$data['monto']    = $efecto['monto'];
			$data['abono']    = $abonar;
			$data['reten']    = 0;
			$data['ppago']    = 0;
			$data['cambio']   = 0;
			$data['mora']     = 0;
			$data['reteiva']  = '';
			$data['usuario']  = $this->secu->usuario();
			$data['estampa']  = $estampa;
			$data['hora']     = $hora;
			$data['transac']  = $transac;

			$this->db->insert('itccli',$data);

			//Actualiza la Factura
			$mSQL = "UPDATE smov SET abonos=abonos+? WHERE id=?";
			$this->db->query($mSQL,	array($abonar, $efecto['id']));
			if($resta<=0) break;
		}
		$mSQL = "UPDATE chgara SET status='A', transac='${transac}' WHERE id=${id}";
		$this->db->simple_query($mSQL);
		logusu('chgara',"Cheque ${efectos} APLICADOS A CLIENTE, abono: ${xnumero}, monto: ${chmonto}, cliente: ${cod_cli}, fecha: $fecha");

		$rt['status'] = 'G';
		$rt['mensaje']= 'Deposito Aplicado a CxC';
		echo json_encode($rt);
		return true;
	}

	//***************************
	//Definicion del Grid y la Forma
	//***************************
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'true';

		$grid  = new $this->jqdatagrid;

		$link  = site_url('ajax/buscascli');
		$afterhtml = '<div id=\"aaaaaa\">Nombre <strong>"+ui.item.nombre+" </strong>RIF/CI <strong>"+ui.item.rifci+" </strong><br>Direccion <strong>"+ui.item.direc+"</strong></div>';
		$auto = $grid->autocomplete( $link, 'cod_cli', 'aaaaa', $afterhtml, '', '\'#editmod\'+gridId1.substring(1)' );

		$grid->addField('status');
		$grid->label('Estatus');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => 'false',
			'width'         => 45,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 1 }',
			'formatter'     => 'fstatus'
		));

		$grid->addField('cod_cli');
		$grid->label('Cliente');
		$grid->params(array(
				'width'       => 50,
				'editable'    => $editar,
				'edittype'    => "'text'",
				'editrules'   => '{ edithidden:true, required:true }',
				'editoptions' => '{'.$auto.'}'
			)
		);

		$grid->addField('nombre');
		$grid->label('Nombre');
		$grid->params(array(
				'width'       => 160,
				'editable'    => 'false',
				'edittype'    => "'text'",
			)
		);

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

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 16 }',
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

		$grid->addField('banco');
		$grid->label('Banco');
		$grid->params(array(
			'align'         => "'center'",
			'width'         => 40,
			'editable'      => $editar,
			'edittype'      => "'select'",
			'editrules'     => '{ edithidden:true, required:true }',
			'editoptions'   => '{ dataUrl: "'.base_url().'ajax/ddbanco"}',
			'stype'         => "'text'",
		));

		$grid->addField('cuentach');
		$grid->label('Cuenta Bancaria');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 170,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 22 }',
		));

		$grid->addField('vendedor');
		$grid->label('Vendedor');
		$grid->params(array(
			'width'         => 40,
			'hidden'        => 'true',
			'editable'      => 'true',
			'edittype'      => "'select'",
			'editrules'     => '{ edithidden:true, required:true }',
			'editoptions'   => '{ dataUrl: "'.base_url().'ajax/ddvende"}',
		));

		$grid->addField('observa');
		$grid->label('Observaci&oacute;n');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editoptions'   => '{ size:30, maxlength: 250 }',
		));

		$grid->addField('enviado');
		$grid->label('Enviado Depositar');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}'
		));

		$grid->addField('codbanc');
		$grid->label('Cuenta');
		$grid->params(array(
			'align'         => "'center'",
			'width'         => 40,
			'editable'      => 'false',
			'edittype'      => "'text'",
		));

		$grid->addField('fdeposito');
		$grid->label('F.Deposito');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha Deposito" }'
		));


		$grid->addField('deposito');
		$grid->label('Deposito');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 120,
			'edittype'      => "'text'",
		));

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 120,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 12 }',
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

		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Estampa" }'
		));

		$grid->addField('hora');
		$grid->label('Hora');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 8 }',
		));

		$grid->addField('modificado');
		$grid->label('Modificado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'false',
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
		$grid->setHeight('385');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');
		$grid->setMultiSelect(true);

		$grid->setonSelectRow('sumamonto');

		$grid->setAfterInsertRow('function(rid, aData, rowe){
			var hoy = new Date('.date('Y').','.date('n').','.date('j').');
			if(typeof aData.fecha !== "undefined" && aData.fecha !== null ){
				var arrfecha= aData.fecha.split("-");
				var fecha   = new Date(arrfecha[0],arrfecha[1],arrfecha[2]);
				if(hoy >= fecha){
					$(this).jqGrid( "setCell", rid, "fecha","", {color:"#FFFFFF", background:"#166D05" });
				}
			}
		}');

		//$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:350, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		//$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:350, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];} ');
		//$grid->setAfterSubmit("$.prompt('Respuesta:'+a.responseText); return [true, a ];");
		$grid->setFormOptionsE('');
		$grid->setFormOptionsA('');
		$grid->setAfterSubmit('');


		#show/hide navigations buttons
		$grid->setOndblClickRow('');		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('CHGARA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('CHGARA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('CHGARA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('CHGARA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions('addfunc: chgaraadd, editfunc: chgaraedit, delfunc: chgaradel, viewfunc: chgarashow');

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

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid = $this->jqdatagrid;
		$join = array(array('table'=>'scli', 'join'=>'chgara.cod_cli=scli.cliente', 'fields'=>array('nombre')));

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneSqlWhere('chgara', $join);

		$response   = $grid->getData('chgara', $join , array(), false, $mWHERE, 'status desc,fecha' );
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
		$data   = $_POST;
		$check  = 0;
		$status = 'P';

		if($id>0){
			$status = $this->datasis->dameval("SELECT status FROM chgara WHERE id=${id}");
		}

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			if(!empty($data)){
				$data['status']  = 'P';
				$data['usuario'] = $this->secu->usuario();
				$data['estampa'] = date('Ymd');
				$data['hora']    = date('H:i:s');
				$this->db->insert('chgara', $data);
				echo 'Registro Agregado';
				logusu('chgara','Registro  INCLUIDO');
			}else{
				echo 'Fallo Agregando!!!';
			}
		}elseif($oper == 'edit'){
			// Solo modifica los Cheques pendientes
			if($status == 'P'){
				$this->db->where('id', $id);
				$this->db->update('chgara', $data);
				logusu('chgara',"Registro ${id} MODIFICADO");
				echo 'Registro Modificado';
			}else{
				echo 'Cheque no puede modificarse, no esta pendiente';
			}

		}elseif($oper == 'del'){
			//$check =  $this->datasis->dameval("SELECT COUNT(*) FROM chgara WHERE id='$id' ");
			if($check > 0){
				echo " El registro no puede ser eliminado; tiene movimiento ";
			}else{
				$this->db->simple_query("DELETE FROM chgara WHERE id=${id}");
				logusu('chgara',"Registro $id  ELIMINADO");
				echo 'Registro Eliminado';
			}
		}
	}

	//******************************************************************
	// Edicion
	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= "
		$(function(){
			$('#fecha').datepicker({dateFormat:\"dd/mm/yy\"});
			$('.inputnum').numeric(\".\");

			$('#cod_cli').autocomplete({
				source: function( req, add){
					$.ajax({
						url:  '".site_url('ajax/buscascli/S')."',
						type: 'POST',
						dataType: 'json',
						data: {'q':req.term},
						success: function(data){
							var sugiere = [];
							if(data.length==0){
								$('#sclinombre').val('');
								$('#sclinombre_val').text('');
								$('#sclirifci').val('');
								$('#sclirifci_val').text('');
							}else{
								if(data[0].cod_cli==$('#cod_cli').val()){
									$('#cod_cli').data('ui-autocomplete')._trigger('select', 'autocompleteselect', {item : data[0]});
									$('#cod_cli').autocomplete('close');
								}
								$.each(data, function(i, val){ sugiere.push( val );});
							}
							add(sugiere);
						},
					});
				},
				minLength: 2,
				select: function( event, ui ){
					$('#cod_cli').attr('readonly', 'readonly');

					$('#sclinombre').val(ui.item.nombre);
					$('#sclinombre_val').text(ui.item.nombre);
					$('#sclirifci').val(ui.item.rifci);
					$('#sclirifci_val').text(ui.item.rifci);

					$('#cod_cli').val(ui.item.cod_cli);
					setTimeout(function(){ $('#cod_cli').removeAttr('readonly'); }, 1500);
				}
			});
		});";


		$do = new DataObject('chgara');
		$do->pointer('scli' ,'scli.cliente=chgara.cod_cli','scli.nombre AS sclinombre, scli.rifci AS sclirifci','left');

		$edit = new DataEdit('', $do);
		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		$edit->post_process('insert','_post_insert');
		$edit->post_process('update','_post_update');
		$edit->post_process('delete','_post_delete');
		$edit->pre_process( 'insert','_pre_insert' );
		$edit->pre_process( 'update','_pre_update' );
		$edit->pre_process( 'delete','_pre_delete' );

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->rule='required|existescli';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =5;
		$edit->cod_cli->mode  = 'autohide';
		$edit->cod_cli->group = 'Datos del cliente';

		$edit->sclinombre = new inputField('Nombre','sclinombre');
		$edit->sclinombre->pointer=true;
		$edit->sclinombre->type='inputhidden';
		$edit->sclinombre->group = 'Datos del cliente';

		$edit->sclirifci = new inputField('Rif/CI','sclirifci');
		$edit->sclirifci->pointer=true;
		$edit->sclirifci->type='inputhidden';
		$edit->sclirifci->in = 'cod_cli';
		$edit->sclirifci->group = 'Datos del cliente';

		$edit->fecha = new dateonlyField('Fecha','fecha');
		$edit->fecha->rule='required|chfecha';
		$edit->fecha->mode  = 'autohide';
		$edit->fecha->calendar=false;
		$edit->fecha->insertValue=date('Y-m-d');
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='required';
		$edit->numero->size =18;
		$edit->numero->maxlength =16;

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='required|numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =18;
		$edit->monto->maxlength =18;

		$edit->banco = new dropdownField('Banco', 'banco');
		$edit->banco->style  ='width:220px;';
		$edit->banco->rule   ='required';
		$edit->banco->option('','Seleccionar');
		$edit->banco->options('SELECT cod_banc,nomb_banc FROM tban WHERE cod_banc<>\'CAJ\' AND activo=\'S\'');

		$edit->cuentach = new inputField('Cuenta Bancaria','cuentach');
		$edit->cuentach->rule='required';
		$edit->cuentach->size =24;
		$edit->cuentach->maxlength =22;

		$edit->vendedor = new dropdownField('Vendedor', 'vendedor');
		$edit->vendedor->option('','Seleccionar');
		$edit->vendedor->options("SELECT TRIM(vendedor) AS ven, CONCAT(vendedor,'-',nombre) AS nom FROM vend WHERE tipo IN ('V','A') ORDER BY vendedor");
		$edit->vendedor->rule = 'existevend|trim';
		$edit->vendedor->style='width:220px';

		$edit->observa = new textareaField('Observaci&oacute;n', 'observa');
		$edit->observa->rule = 'trim';
		$edit->observa->cols = 45;
		$edit->observa->rows = 2;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa = new autoUpdateField('estampa',date('Ymd')  , date('Ymd'));
		$edit->hora    = new autoUpdateField('hora'   ,date('H:i:s'), date('H:i:s'));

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
		}

		if($edit->on_show()){
			echo $edit->output;
		}
	}

	function _pre_insert($do){
		$cod_cli = $do->get('cod_cli');
		$fecha   = $do->get('fecha');
		$numero  = $do->get('numero');
		$banco   = $do->get('banco');

		$dbcod_cli = $this->db->escape($cod_cli);
		$dbfecha   = $this->db->escape($fecha);
		$dbnumero  = $this->db->escape($numero);
		$dbbanco   = $this->db->escape($banco);

		$cana = $this->datasis->dameval("SELECT COUNT(*) AS v FROM chgara WHERE cod_cli=${dbcod_cli} AND fecha=${dbfecha} AND numero=${dbnumero} AND banco=${dbbanco}");
		$cana = intval($cana);
		if($cana>0){
			$do->error_message_ar['pre_ins']='Se esta registrando un cheque repedito.';
			return false;
		}

		$do->set('status','P');
		return true;
	}

	function _pre_update($do){
		$status = $do->get('status');
		if($status<>'P'){
			$do->error_message_ar['pre_upd']='Solo se pueden editar los cheques pendientes';
			return false;
		}
		return true;
	}

	function _pre_delete($do){
		$status = $do->get('status');
		if($status<>'P'){
			$do->error_message_ar['pre_del']='Solo se pueden eliminar los cheques pendientes';
			return false;
		}

		return true;
	}

	function _post_insert($do){
		$cod_cli = $do->get('cod_cli');
		$monto   = $do->get('monto');
		$numero  = $do->get('numero');
		$banco   = $do->get('banco');

		$primary =implode(',',$do->pk);
		logusu($do->table,"Cheque en garantia ${numero} AGREGADO, monto: ${monto}, banco: ${banco}, cliente: ${cod_cli} ${primary}");
	}

	function _post_update($do){
		$cod_cli = $do->get('cod_cli');
		$monto   = $do->get('monto');
		$numero  = $do->get('numero');
		$banco   = $do->get('banco');

		$primary =implode(',',$do->pk);
		logusu($do->table,"Cheque en garantia ${numero} MODIFICADO, monto: ${monto}, banco: ${banco}, cliente: ${cod_cli} ${primary}");
	}

	function _post_delete($do){
		$cod_cli = $do->get('cod_cli');
		$monto   = $do->get('monto');
		$numero  = $do->get('numero');
		$banco   = $do->get('banco');

		$primary =implode(',',$do->pk);
		logusu($do->table,"Cheque en garantia ${numero} ELIMINADO, monto: ${monto}, banco: ${banco}, cliente: ${cod_cli}, id: ${primary}");
	}


	// forma de cierre de deposito
	function formapaga(){
		$id  = $this->uri->segment($this->uri->total_segments());
		$reg = $this->datasis->damerow("SELECT a.numero, a.cod_cli, a.banco, a.fecha, a.monto, b.nomb_banc FROM chgara AS a JOIN tban AS b ON a.banco=b.cod_banc WHERE a.id=${id}");
		if(empty($reg)){
			echo 'Registro no valido';
			return false;
		}
		$dbcliente = $this->db->escape($reg['cod_cli']);

		$salida = '
<script type="text/javascript">
	jQuery("#aceptados").jqGrid({
		datatype: "local",
		height: 190,
		colNames:["id","Tipo","Numero","Fecha", "Saldo"],
		colModel:[
			{name:"id",       index:"id",       width:10, hidden:true},
			{name:"tipo_doc", index:"tipo_doc", width:40},
			{name:"numero",   index:"numero",   width:90},
			{name:"fecha",    index:"fecha",    width:90},
			{name:"saldo",    index:"saldo",    width:80, align:"right"},
		],
		multiselect: true,
		onSelectRow: sumadepo,
		onSelectAll: sumadepo
	});

	var mcheques = [
';
		$mSQL = "SELECT id, tipo_doc, numero, fecha, monto-abonos AS saldo FROM smov WHERE tipo_doc='FC' AND monto>abonos AND cod_cli=${dbcliente} ORDER BY fecha";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach( $query->result() as $row){
				$salida .= '{id:"'.     $row->id.      '",';
				$salida .= 'tipo_doc:"'.$row->tipo_doc.'",';
				$salida .= 'numero:"'.  $row->numero.  '",';
				$salida .= 'fecha:"'.   $row->fecha.   '",';
				$salida .= 'saldo:"'.   $row->saldo.   '" },';
			}
		}
		$salida .= '
	];
	for(var i=0;i<=mcheques.length;i++) jQuery("#aceptados").jqGrid(\'addRowData\',i+1,mcheques[i]);

	$("#ffecha").datepicker({dateFormat:"dd/mm/yy"});

	function sumadepo(){
		var grid = jQuery("#aceptados");
		var s;
		var total = 0;
		var meco = "";
		var rowcells=new Array();
		s = grid.getGridParam(\'selarrrow\');
		$("#fsele").html("");
		if(s.length){
			for(var i=0; i<s.length; i++){
				var entirerow = grid.jqGrid(\'getRowData\',s[i]);
				total += Number(entirerow["saldo"]);
				meco = meco+entirerow["id"]+",";
			}
			total = Math.round(total*100)/100;
			$("#grantotal").html(nformat(total,2));
			$("input#fsele").val(meco);
			$("input#fmonto").val(total);
			montotal = total;
		}else{
			total = 0;
			$("#grantotal").html(" "+nformat(total,2));
			$("input#fsele").val("");
			$("input#fmonto").val(total);
			montotal = total;
		}

		if(montotal>='.$reg['monto'].'){
			$("#grantotal").css("color", "green");
		}else{
			$("#grantotal").css("color", "red");
		}
	};
</script>
	<p class="validateTips"></p>
	<h1 style="text-align:center">Aplicaci&oacute;n de Garant&iacute;a Nro. '.$reg['numero'].'</h1>
	<p style="text-align:center;font-size:12px;">Fecha: <b>'.dbdate_to_human($reg['fecha']).'</b> Banco: <b>'.$reg['banco'].'-'.$reg['nomb_banc'].'</b></p>
	<form id="pagaforma">
	<input id="fmonto"   name="fmonto"   type="hidden">
	<input id="fsele"    name="fsele"    type="hidden">
	<input id="fnumbcaj" name="fnumbcaj" type="hidden" value="'.$reg['numero'].'">
	<input id="fid"      name="fid"      type="hidden" value="'.$id.'">
	<input id="ftipo"    name="ftipo"    type="hidden" value="C">
	</form>
	<br>
	<center><table id="aceptados"><table></center>
	<table width="80%">
	<td>Monto Cobrado: <div style="font-size:20px;font-weight:bold">'.nformat($reg['monto']).'</div></td>
	<td style="text-align:right">Aplicar:<div id="grantotal" style="font-size:20px;font-weight:bold">0.00</div>
	</td></table>
	';
		echo $salida;
	}

	function instalar(){
		if(!$this->db->table_exists('chgara')){
			$mSQL="CREATE TABLE `chgara` (
				`cod_cli` VARCHAR(5) NULL DEFAULT NULL,
				`fecha` DATE NULL DEFAULT NULL,
				`numero` VARCHAR(16) NULL DEFAULT NULL,
				`cuentach` VARCHAR(22) NULL DEFAULT NULL,
				`banco` CHAR(3) NULL DEFAULT NULL,
				`monto` DECIMAL(18,2) NULL DEFAULT NULL,
				`vendedor` VARCHAR(5) NULL DEFAULT NULL,
				`observa` VARCHAR(250) NULL DEFAULT NULL,
				`status` CHAR(1) NULL DEFAULT NULL,
				`usuario` VARCHAR(12) NULL DEFAULT NULL,
				`estampa` DATE NULL DEFAULT NULL,
				`hora` VARCHAR(8) NULL DEFAULT NULL,
				`modificado` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				`deposito` CHAR(12) NULL DEFAULT NULL,
				`enviado` DATE NULL DEFAULT NULL,
				`codbanc` CHAR(2) NULL DEFAULT NULL,
				`fdeposito` DATE NULL DEFAULT NULL,
				`transac` VARCHAR(8) NULL DEFAULT NULL,
				`id` INT(11) NOT NULL AUTO_INCREMENT,
				PRIMARY KEY (`id`),
				INDEX `modificado` (`modificado`),
				INDEX `fecha` (`fecha`)
			)
			COLLATE='latin1_swedish_ci'
			ENGINE=MyISAM";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('chgara');
		if(!in_array('enviado', $campos)){
			$this->db->query('ALTER TABLE chgara ADD COLUMN enviado DATE NULL AFTER deposito');
		}

		if(!in_array('codbanc', $campos)){
			$this->db->query('ALTER TABLE chgara ADD COLUMN codbanc CHAR(2) NULL AFTER enviado');
		}

		if(!in_array('fdeposito', $campos)){
			$this->db->query('ALTER TABLE chgara ADD COLUMN fdeposito DATE NULL AFTER codbanc');
		}

		if(!in_array('transac', $campos)){
			$this->db->query('ALTER TABLE chgara ADD COLUMN transac VARCHAR(8) NULL AFTER fdeposito');
		}

		//ALTER TABLE `chgara` ADD UNIQUE INDEX `cod_cli_fecha_numero_banco` (`cod_cli`, `fecha`, `numero`, `banco`), ADD INDEX `cod_cli` (`cod_cli`);

		//$this->db->query('ALTER TABLE bmov DROP INDEX idunico, ADD INDEX principal (codbanc, tipo_op, numero)');

	}
}
