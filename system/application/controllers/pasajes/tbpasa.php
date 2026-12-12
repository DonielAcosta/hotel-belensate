<?php
class Tbpasa extends Controller {
	var $mModulo = 'TBPASA';
	var $titp    = 'Modulo de pasajes';
	var $tits    = 'Modulo de pasajes';
	var $url     = 'pasajes/tbpasa/';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'TBPASA', $ventana=0 );
	}

	function index(){
		$this->instalar();
		$this->datasis->creaintramenu(array('modulo'=>'163','titulo'=>'Pasajes','mensaje'=>'Pasajes','panel'=>'PASAJES','ejecutar'=>'pasajes/tbpasa','target'=>'popu','visible'=>'S','pertenece'=>'1','ancho'=>1000,'alto'=>600));
		$this->datasis->modintramenu( 1000, 600, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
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
		$grid->wbotonadd(array("id"=>"liquida",  "img"=>"images/rendicion.jpg",    "alt" => "Liquidacion",        "label"=>"Liquidacion"));
		$grid->wbotonadd(array("id"=>"bloqueo",  "img"=>"images/circulorojo.png",  "alt" => "Bloqueo de Puestos", "label"=>"Bloqueo"));
		$grid->wbotonadd(array("id"=>"anula",    "img"=>"images/delete.png",       "alt" => "Anulacion",          "label"=>"Anulacion"));

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita',  'title'=>'Agregar/Editar Registro'),
			array('id'=>'fshow' ,  'title'=>'Mostrar Registro'),
			array('id'=>'fborra',  'title'=>'Eliminar Registro')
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
		$param['listados']    = $this->datasis->listados('TBPASA', 'JQ');
		$param['otros']       = $this->datasis->otros('TBPASA', 'JQ');
		$param['temas']       = array('proteo','darkness','anexos1');
		$param['bodyscript']  = $bodyscript;
		$param['funciones']    = $funciones;
		$param['tabs']        = false;
		$param['encabeza']    = $this->titp;
		$param['tamano']      = $this->datasis->getintramenu( substr($this->url,0,-1) );
		$this->load->view('jqgrid/crud2',$param);
	}

	//******************************************************************
	//Funciones de los Botones
	//
	function bodyscript( $grid0 ){
		$bodyscript = '		<script type="text/javascript">';
		$ngrid      = "#newapi".$grid0;


		$bodyscript .= '
		function tbpasaadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';


		$bodyscript .= '
		function tbpasaedit(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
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
		function tbpasashow(){
			var id  = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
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
		function tbpasadel() {
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				if(confirm(" Seguro desea eliminar el registro?")){
					var ret    = $("#newapi'.$grid0.'").getRowData(id);
					mId = id;
					$.post("'.site_url($this->url.'dataedit/do_delete').'/"+id, 
					function(data){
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
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		//$bodyscript .= $this->jqdatagrid->bsfedita( $ngrid, $height = "550", $width = "770" );

		$link_pasaje='window.open(\''.site_url('ventas/sfac/dataprint/modify').'/\'+json.id_sfac, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');';

		$bodyscript .= '
			$("#fedita").dialog({
				autoOpen: false, height: 550, width: 870, modal: true, closeOnEscape: false,
				buttons: {
					"Guardar": function() {
						if($("#df1").length > 0){
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
							var murl = $("#df1").attr("action");
							limpiavacio();
							$.ajax({
								type: "POST",
								dataType: "html",
								async: false,
								url: murl,
								data: $("#df1").serialize(),
								error: function (xhr, ajaxOptions, thrownError) {
									$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
								},
								success: function(r,s,x){
									try {
										var json = JSON.parse(r);
										if(json.status == "A"){
											var id = json.pk.id;
											if ( json.id_sfac > 0 ){
											'.$link_pasaje.'
											}
											setTimeout(function(){ $("#newapi'.$grid0.'").jqGrid("setSelection",json.pk.id); }, 500);
											var fnclose = $("#fedita").dialog("option", "beforeClose");
											$("#fedita").dialog("option", "beforeClose", null);
											$("#fedita").dialog("close");
											$("#fedita").dialog("option", "beforeClose", fnclose);
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
											return true;
										}else{
											apprise(json.mensaje);
											$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
										}
									}catch(e){
										$("#fedita").html(r);
										$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
									}
								}
							});
						}
					},
					"Guardar y Seguir": function() {
						if($("#df1").length > 0){
							$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("disable");
							var murl = $("#df1").attr("action");
							//limpiavacio();
							$.ajax({
								type: "POST",
								dataType: "html",
								async: false,
								url: murl,
								data: $("#df1").serialize(),
								error: function (xhr, ajaxOptions, thrownError) {
									$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
								},
								success: function(r,s,x){
									try {
										var json = JSON.parse(r);
										if(json.status == "A" ){
											var id = json.pk.id;
											if ( json.id_sfac > 0 ){
											'.$link_pasaje.'
											}
											//apprise("Documento guardado");
											$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
											puestos();
											$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
											/*
											$.post("'.site_url($this->url.'dataedit').'/"+json.manual+"/create",function(data){
												$("#fedita").html(data);
												$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
											});
											*/

											return true;
										}else{
											apprise(json.mensaje);
											$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
										}
									}catch(e){
										$("#fedita").html(r);
										$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
									}
								}
							});
						}
					},
					"Cancelar": function() {
						$("#fedita").html("");
						var fnclose = $("#fedita").dialog("option", "beforeClose");
						$("#fedita").dialog("option", "beforeClose", null);
						$("#fedita").dialog("close");
						$("#fedita").dialog("option", "beforeClose", fnclose);

						$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
					}
				},
				close: function() {
					$("#fedita").html("");
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar y Seguir\')").show();
				},
				open: function() {
					$("div[aria-describedby=\'fedita\'] .ui-dialog-buttonpane button:contains(\'Guardar\')").button("enable");
				},
				beforeClose: function(event, ui){
					return confirm("Seguro desea cerrar?");
				}
			});';

		$bodyscript .= $this->jqdatagrid->bsfshow( $height = "500", $width = "700" );
		$bodyscript .= $this->jqdatagrid->bsfborra( $height = "450", $width = "750" );
		$bodyscript .= '});'."\n";

		// Rutas
		$mSQL = "
				SELECT b.codrut, CONCAT_WS(' ',a.codrut, c.desofi, d.desofi, a.hora ) desca 
				FROM tbdestinos a 
				JOIN tbrutas    b ON a.codrut  = b.codrut 
				JOIN tbofici    c ON b.origen  = c.codofi
				JOIN tbofici    d ON b.destino = d.codofi
				WHERE a.mostrar='S' 
				GROUP BY a.codrut";
		$rutas = $this->datasis->llenaopciones($mSQL, true, 'mrutas');
		$rutas = str_replace('"',"'",$rutas);

		$bodyscript .= '
		$("#bloqueo").click(function(){
			var mgene = {
				state0: {
					html:"<h1>Seleccione un asiento a Bloquear</h1><table><tr><td>Ruta;</td><td>'.$rutas.'</td></tr><tr><td>Fecha:</td><td><input id=\'mfecha\' name=\'mfecha\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td></tr><tr><td>Asiento:</td><td><input type=\'text\' id=\'mnroasi\' name=\'mnroasi\' value=\'\' maxlengh=\'4\' size=\'5\' autocomplete=\'off\'></td></tr><tr><td colspan=\'2\'>Observaciones: </td></tr><tr><td colspan=\'2\'><textarea id=\'mmotivo\' name=\'mmotivo\' rows=\'3\' cols=\'50\' ></textarea></td></tr></table>",
					buttons: { Cancelar: false, Aceptar: true },
					focus: 1,
					submit:function(e,v,m,f){
					if(v){
						e.preventDefault();
						$.post("'.site_url($this->url.'bloquea').'",
							{ "ruta" : f.mrutas, "fecha" : f.mfecha, "nroasi" : f.mnroasi, "motivo" : f.mmotivo }).done(
								function(data){
									$(\'#bloqre\').html(data);
									$.prompt.goToState("state1");
							});
						return false;
					}
				}},
				state1: {
					html:"<h2><div id=\'bloqre\'></div></h2> ",
					buttons: { Salir: 0 },
					focus: 1,
					submit:function(e,v,m,f){
						$.prompt.close();
					}
				}
			};
			$.prompt(mgene);
			$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
		});';


		$bodyscript .= '
		$("#anula").click(function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var mgene = {
					state0: {
						html:"<h1>Anular Pasaje</h1><table><tr><td colspan=\'2\'>Motivo: </td></tr><tr><td><textarea id=\'mmotivo\' name=\'mmotivo\' rows=\'3\' cols=\'50\' ></textarea></td></tr></table>",
						buttons: { Cancelar: false, Aceptar: true },
						focus: 1,
						submit:function(e,v,m,f){
						if(v){
							e.preventDefault();
							$.post("'.site_url($this->url.'anula').'",
								{ "id" : id, "motivo" : f.mmotivo }).done(
									function(data){
										$(\'#banul\').html(data);
										$.prompt.goToState("state1");
								});
							return false;
						}
					}},
					state1: {
						html:"<h2><div id=\'banul\'></div></h2> ",
						buttons: { Salir: 0 },
						focus: 1,
						submit:function(e,v,m,f){
							$.prompt.close();
						}
					}
				};
				$.prompt(mgene);
				$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
			} else {
				$.prompt("<h1>Por favor Seleccione un Pasaje</h1>");
			}
		});';


		$estilo = "style=\'text-align:right;\'";
		$mSQL = "
			SELECT aa.codrut,  CONCAT(aa.codrut,' ',cc.desofi,'->', dd.desofi,' ', MID(aa.fecpas,9,2),'/',MID(aa.fecpas,6,2)) descrip,  SUM(efectivo) efectivo, SUM(tarjeta) tarjeta, SUM(efectivo+tarjeta) total
			FROM (
				SELECT codrut, localiza, 0 efectivo, 0 tarjeta, fecpas
				FROM tbpuestos  
				WHERE liquida = 0
				GROUP BY codrut
				UNION ALL
				SELECT codrut, localiza, sum(efectivo) efectivo, sum(tarjeta) tarjeta, fecpas
				FROM tbpasa 
				WHERE liquida = 0
				GROUP BY codrut
			) aa
			JOIN tbrutas bb ON aa.codrut  = bb.codrut
			JOIN tbofici cc ON bb.origen  = cc.codofi
			JOIN tbofici dd ON bb.destino = dd.codofi
			GROUP BY aa.codrut";

		$rutasl = $this->datasis->llenaopciones($mSQL, true, 'mrutasl');
		$rutasl = str_replace('"',"'",$rutasl);

		$bodyscript .= '
		$("#liquida").click(function(){
			var mgene = {
				state0: {
					html:"<h1>Liquidacion de Unidades</h1><table border=\'0\'><tr><td>Ruta;</td><td colspan=\'4\'>'.$rutasl.'</td></tr><tr><td>Fecha:</td><td><input id=\'mfecha\' name=\'mfecha\' size=\'10\' class=\'input\' value=\''.date('d/m/Y').'\'></td><td>Control:</td><td><input type=\'text\' id=\'mcontrol\' name=\'mcontrol\' value=\'\' maxlengh=\'4\' size=\'5\' autocomplete=\'off\'></td></tr><tr><td>Efectivo:</td><td><input type=\'text\' style=\'text-align:right;\' id=\'mefectivo\' name=\'mefectivo\' value=\'0.00\' maxlengh=\'4\' size=\'12\' autocomplete=\'off\'></td><td>Listin:</td><td><input type=\'text\' id=\'mlistin\' name=\'mlistin\' style=\'text-align:right;\' value=\'0.00\' maxlengh=\'4\' size=\'12\' autocomplete=\'off\'></td></tr><tr><td>Comisionista:</td><td><input type=\'text\' id=\'mcomision\' name=\'mcomision\' style=\'text-align:right;\' value=\'0.00\' maxlengh=\'4\' size=\'12\' autocomplete=\'off\'></td><td>Gastos:</td><td><input type=\'text\' id=\'mgastos\' name=\'mgastos\' style=\'text-align:right;\' value=\'0.00\' maxlengh=\'4\' size=\'12\' autocomplete=\'off\'></td></tr><tr><td colspan=\'4\'>Observaciones: </td></tr><tr><td colspan=\'4\'><textarea id=\'mobserva\' name=\'mobserva\' rows=\'3\' cols=\'57\' ></textarea></td></tr></table>",
					position: { width: 450 },
					buttons: { Cancelar: false, Aceptar: true },
					focus: 1,
					submit:function(e,v,m,f){
					if(v){
						e.preventDefault();
						$.post("'.site_url($this->url.'liquida').'",
							{ "codrut":f.mrutasl,"fecha":f.mfecha,"control":f.mcontrol, "efectivo":f.mefectivo,"listin":f.mlistin,"comision":f.mcomision,"gastos":f.mgastos,"observa":f.mobserva}).done(
								function(data){
									var json = JSON.parse(data);
									if (json.status == "A"){
										$(\'#bloqre\').html(json.mensaje);
										$("#newapi'.$grid0.'").trigger("reloadGrid");
										'.$this->datasis->jwinopen(site_url('formatos/ver/LIQUIDA').'/\'+json.pk').';
									}else{
										$(\'#bloqre\').html(json.mensaje);
									}
									$.prompt.goToState("state1");
							});
						return false;
					}
				}},
				state1: {
					html:"<h2><div id=\'bloqre\'></div></h2> ",
					buttons: { Salir: 0 },
					focus: 1,
					submit:function(e,v,m,f){
						$.prompt.close();
					}
				}
			};
			$.prompt(mgene);
			$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
		});';

		$bodyscript .= '
		function tconsulta(transac){
			if(transac){
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Transacci&oacute;n invalida</h1>");
			}
		};';

//		$bodyscript .='.$this->datasis->jwinopen(site_url('formatos/ver/LIQUIDA').'/\'+json.pk\'').';

		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	// Bloquea Puesto
	//
	function bloquea(){
		$codrut = $this->input->post('ruta');
		$fecblo = human_to_dbdate($this->input->post('fecha'));
		$nroasi =  strtoupper($this->input->post('nroasi'));
		$motivo = $this->input->post('motivo');

		// Revisa si existe la ruta
		$mSQL = 'SELECT count(*) FROM tbrutas WHERE codrut='.$this->db->escape($codrut);
		$hay  = $this->datasis->dameval($mSQL);
		if ($hay == 0) {
			echo 'Ruta no encontrada '.$codrut;
			return;
		}

		$mSQL   = 'SELECT tipuni FROM tbrutas WHERE codrut='.$this->db->escape($codrut);
		$tipuni = $this->datasis->dameval($mSQL);
 
		// Revisa si existe el asiento
		$mSQL = 'SELECT count(*) FROM tbtipbus WHERE valor='.$this->db->escape($nroasi).' AND tipbus='.$this->db->escape($tipuni);
		$hay  = $this->datasis->dameval($mSQL);
		if ($hay == 0) {
			echo 'Asiento no encontrado '.$nroasi;
			return;
		}
		
		// Revisa si ya esta reservado
		$mSQL = 'SELECT count(*) FROM tbpuestos 
				WHERE nroasi='.$this->db->escape($nroasi).' 
					AND tipbus='.$this->db->escape($tipuni).' 
					AND fecpas='.$this->db->escape($fecblo);

		$hay  = $this->datasis->dameval($mSQL);
		if ($hay != 0) {
			echo 'Asiento ya reservado '.$nroasi;
			return;
		}

		// Revisa si ya esta bloqueada
		$mSQL = '
		SELECT count(*) FROM tbbloqueo 
		WHERE nroasi='.$this->db->escape($nroasi).' AND fecblo='.$this->db->escape($fecblo);
		$esta = $this->datasis->dameval($mSQL);
		if ( $esta > 0 ){
			// Elimina el registro de puestos
			$mSQL = '
			DELETE FROM tbpuestos 
			WHERE nroasi='.$this->db->escape($nroasi).' AND fecpas='.$this->db->escape($fecblo).' AND codrut='.$this->db->escape($codrut);
			$this->db->query($mSQL);
			return;
		}

		$data = array(
			'codrut'   => $codrut,
			'fecpas'   => $fecblo,
			'tipven'   => "B",
			'nroasi'   => $nroasi,  
			'inicio'   => 1,
			'fin'      => 1,
			'cedula'   => '',
			'nombre'   => '',
			'localiza' => '' );
		
		$istring = $this->db->insert_string('tbpuestos',$data);
		$istring = str_replace("INSERT INTO","INSERT IGNORE INTO",$istring);
		$this->db->query($istring);
		
		$idpuesto = $this->db->insert_id();

		$data = array(
			'codrut'   => $codrut,
			'fecblo'   => $fecblo,
			'nroasi'   => $nroasi,
			'motivo'   => $motivo,
			'idpuesto' => $idpuesto,
			'usuario'  => $this->session->userdata('usuario'),
			'estampa'  => date('Y-m-d')
		 );
		$this->db->insert('tbbloqueo',$data);

		echo 'Puesto Bloqueado';
	}

	//******************************************************************
	// Anulacion de Pasaje
	//
	function anula(){
		$pasajeid = $this->input->post('id');
		$motivo = $this->input->post('motivo');

		// Revisa si existe la ruta
		$mSQL = 'SELECT * FROM tbpasa WHERE id='.$this->db->escape($pasajeid);
		$tbpasa = $this->datasis->damereg($mSQL);
		if (empty($tbpasa)){
			echo 'No se encontro el pasaje';
			return;
		}

		//Anula los puestos
		$this->db->query("DELETE FROM tbpuestos WHERE id_pasa='".$tbpasa['id']."'");

		// Elimina el ingreso
		$this->db->query("UPDATE tbpasa SET tipven='A' WHERE id='".$tbpasa['id']."'");
		
		// Elimina la factura si tiene
		if ( $tbpasa['transac'] > 0 ){
			$dbtransac = $this->db->escape($tbpasa['transac']);
			$this->db->query('UPDATE sfac   SET tipo_doc="X" WHERE transac='.$dbtransac);
			$this->db->query('UPDATE sitems SET tipoa="X"     WHERE transac='.$dbtransac);
			$this->db->query('DELETE FROM sfpa WHERE transac='.$dbtransac);
		}

		$this->db->where('id', $pasajeid);
		$this->db->update('tbpasa', array('anula'=>'S'));
		echo 'Pasaje Anulado';
	}


	//******************************************************************
	// Bloquea Puesto
	//
	function liquida(){
		$codrut   = $this->input->post('codrut');
		$fecha    = $this->input->post('fecha');
		$control  = $this->input->post('control');
		$efectivo = $this->input->post('efectivo');
		$listin   = $this->input->post('listin');
		$comision = $this->input->post('comision');
		$gastos   = $this->input->post('gastos');
		$observa  = $this->input->post('observa');

		$rt=array(
			'status' =>'A',
			'mensaje'=>'Registro guardado',
			'pk'     =>0
		);


		$tbrutas  = $this->datasis->damereg('SELECT * FROM tbrutas WHERE codrut='.$this->db->escape($codrut)); 
		// Mira si existe el control
		$hay = $this->datasis->dameval('SELECT COUNT(*) FROM tbautobus WHERE codbus='.$this->db->escape($control));
		if ( $hay == 0){
			$rt['status']  = 'B';
			$rt['mensaje'] = 'El numero de control no existe intente de nuevo!!!';
			echo json_encode($rt);
			return;
		}
		$dbfecha  = human_to_dbdate($fecha);

		$mSQL = "
			SELECT a.localiza, SUM(a.efectivo-a.descuento) efectivo, SUM(a.tarjeta) tarjeta, COUNT(*) puestos, CURTIME() hora
			FROM tbpasa    a
			JOIN tbpuestos c ON a.codrut = c.codrut AND a.fecpas = c.fecpas AND a.id = c.id_pasa
			WHERE a.codrut=".$this->db->escape($codrut)." AND a.fecpas = ".$this->db->escape($dbfecha);

		$pasaje = $this->datasis->damereg($mSQL);

		$mSQL = " 
			SELECT COUNT(*) puestos
			FROM tbpuestos 
			WHERE tipven='V' AND codrut=".$this->db->escape($codrut)." AND fecpas = ".$this->db->escape($dbfecha);
		
		$puestos = $this->datasis->dameval($mSQL);

		$data = array(
			'codrut'       => $codrut,
			'control'      => $control,
			'horsal'       => $pasaje['hora'],
			'fecha'        => $dbfecha,
			'puestos'      => $puestos,
			'efrecibido'   => $efectivo,
			'efectivo'     => $pasaje['efectivo'],
			'tarjeta'      => $pasaje['tarjeta'],
			'seguro'       => 0.00,
			'finanzas'     => 0.00,
			'comisionista' => $comision,
			'listin'       => $listin,
			'gastos'       => $gastos,
			'origen'       => $tbrutas['origen'],
			'destino'      => $tbrutas['destino'],
			'observa'      => $observa
		);

		$this->db->insert('tbliqui',$data);
		$liqui = $this->db->insert_id();
		// Coloca el numero de liquidacion
		$mSQL = "UPDATE tbpasa SET liquida=${liqui}
		WHERE codrut=".$this->db->escape($codrut)." AND fecpas = ".$this->db->escape($dbfecha);
		$this->db->query($mSQL);
		
		$mSQL = "UPDATE tbpuestos SET liquida=${liqui}
		WHERE tipven='V' AND codrut=".$this->db->escape($codrut)." AND fecpas = ".$this->db->escape($dbfecha);
		$this->db->query($mSQL);

		$rt['status']  = 'A';
		$rt['mensaje'] = 'Registro Guardado';
		echo json_encode($rt);
		return;
	}


	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgrid( $deployed = false ){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('id');
		$grid->label('Pasaje');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
		));

/*
		$grid->addField('codppr');
		$grid->label('Codppr');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));
*/
		$grid->addField('usado');
		$grid->label('Usado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'select'",
			'editoptions'   => '{ value: {"S":"Utilizado","N":"No utilizado"},  style:"width:120px"}',
			'editrules'     => '{ required:true}',
			'stype'         => "'text'",
		));


		$grid->addField('codcli');
		$grid->label('Cedula');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('nomcli');
		$grid->label('Nombre');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:150, maxlength: 150 }',
		));

/*
		$grid->addField('codcarnet');
		$grid->label('Carnet');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));
*/

		$grid->addField('codrut');
		$grid->label('Ruta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));

		$grid->addField('codofi');
		$grid->label('Origen');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('dtn');
		$grid->label('Destino');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:100, maxlength: 100 }',
		));

		$grid->addField('fecven');
		$grid->label('F.Venta');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }',
		));

		$grid->addField('fecpas');
		$grid->label('F.Pasaje');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formoptions'   => '{ label:"Fecha" }',
		));


		$grid->addField('efectivo');
		$grid->label('Efectivo');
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

		$grid->addField('tarjeta');
		$grid->label('Tarjeta');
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

		$grid->addField('descuento');
		$grid->label('Descuento');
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


/*
		$grid->addField('tippas');
		$grid->label('Tippas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));
*/

		$grid->addField('anula');
		$grid->label('Anulado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

/*
		$grid->addField('prepas');
		$grid->label('Prepas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('seguro');
		$grid->label('Seguro');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('mondes');
		$grid->label('Mondes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('moncomi');
		$grid->label('Moncomi');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('tipven');
		$grid->label('Tipven');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));


		$grid->addField('horpas');
		$grid->label('Horpas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 200,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));


		$grid->addField('codptos');
		$grid->label('Codptos');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('coddes');
		$grid->label('Coddes');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));
*/

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:50, maxlength: 50 }',
		));



		$grid->addField('tippag');
		$grid->label('Tippag');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:10, maxlength: 10 }',
		));

/*
		$grid->addField('tasa');
		$grid->label('Tasa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 140,
			'edittype'      => "'text'",
		));


		$grid->addField('fecpas');
		$grid->label('Fecpas');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));
*/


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



		$grid->showpager(true);
		$grid->setWidth('');
		$grid->setHeight('290');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');


		$grid->setOnSelectRow('
		function(id){
			if (id){
				var ret = $(gridId1).jqGrid(\'getRowData\',id);
				$.ajax({
					url: "'.base_url().$this->url.'tabla/"+id,
					success: function(msg){
						$("#ladicional").html(msg);
					}
				});
			}
		}'
		);

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('TBPASA','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('TBPASA','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('TBPASA','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('TBPASA','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: tbpasaadd, editfunc: tbpasaedit, delfunc: tbpasadel, viewfunc: tbpasashow");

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
	// 
	//
	function tabla(){
		$id  = intval($this->uri->segment($this->uri->total_segments()));
		$msalida = '';
		$tbpasa = $this->datasis->damereg("SELECT * FROM tbpasa WHERE id=${id}");
		if ( empty($tbpasa) ){
			echo '';
			return;
		}
		// Origen y destino
		$dorigen  = $this->datasis->dameval('SELECT desofi FROM tbofici WHERE codofi='.$this->db->escape($tbpasa['codofi']));
		$ddestino = $this->datasis->dameval('SELECT desofi FROM tbofici WHERE codofi='.$this->db->escape($tbpasa['dtn']));

		$msalida .= 'Origen: '.$dorigen.'<br>';
		$msalida .= 'Destino: '.$ddestino.'<br>';


		$query = $this->db->query("SELECT * FROM tbpuestos WHERE id_pasa='".$tbpasa['id']."'");
		if ($query->num_rows() > 0){
			$msalida .= '<table width="100%" cellspacing="0">';
			$msalida .= '<tr style="background-color:#AF1001; color:#FFFFFF; font-size:12px;font-weight:bold;text-align:center;"><td>Asiento</td><td >Nombre</td></tr>'."\n";
			foreach( $query->result() as  $row ) {
				if ($row->nombre)
					$msalida .= '<tr><td style="border-bottom:1px solid black;">'.$row->nroasi.'</td><td style="border-bottom:1px solid black;">'.$row->nombre.'</td></t>';
				else
					$msalida .= '<tr><td style="border-bottom:1px solid black;">'.$row->nroasi.'</td><td style="border-bottom:1px solid black;">'.$tbpasa['nomcli'].'</td></t>';
			}
			$msalida .= '</table>';
		} else {
			$msalida .= '';
		}
		echo $msalida ;
	}

	/**
	* Busca la data en el Servidor por json
	*/
	function getdata(){
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('tbpasa');

		$response   = $grid->getData('tbpasa', array(array()), array(), false, $mWHERE, 'id', 'DESC' );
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
		$usado  = $this->input->post('usado');
		$data   = $_POST;
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo "No se agrega por este modulo";

		} elseif($oper == 'edit') {
			if ( $usado != 'N' ) $usado = 'S';
			$this->db->where("id", $id);
			$this->db->update('tbpasa', array('usado'=>$usado));
			logusu('TBPASA',"Pasaje no usado ".$id." MODIFICADO");
			echo "$mcodp Modificado";

		} elseif($oper == 'del') {
			echo " No se elimina por este modulo";
		};
	}

	//******************************************************************
	//  DataEdit
	//
	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function() {
			$("#fecven").datepicker({dateFormat:"dd/mm/yy"});
			$("#nace").datepicker({dateFormat:"dd/mm/yy"});
		});';

/*
		if(isset($this->_creapa) && $this->_creapa){
			//Para hacer el corte por maxlin en las facturas pendientes
			$this->rapyd->uri->un_set('update');
			$this->rapyd->uri->set('insert');
		}
*/

		$edit = new DataEdit($this->tits, 'tbpasa');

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

		$edit->fecven = new dateField('Fecha','fecven');
		$edit->fecven->rule        = 'chfecha';
		$edit->fecven->size        = 12;
		$edit->fecven->maxlength   = 12;
		$edit->fecven->insertValue = date('Y-m-d');
		$edit->fecven->calendar = false;

		$codofi = $this->datasis->dameval('SELECT pasaje FROM usuario WHERE us_codigo='.$this->db->escape($this->session->userdata('usuario')));
		$nomofi = $this->datasis->dameval('SELECT CONCAT(a.codofi," ", a.desofi) desofi FROM tbofici AS a WHERE a.codofi='.$this->db->escape($codofi));

		$edit->codofi = new dropdownField('Origen','codofi');
		$edit->codofi->rule = '';

		if (!empty($codofi)) 
			$edit->codofi->option( $codofi, $nomofi );
		else
			$edit->codofi->option('','Seleccionar');

		$edit->codofi->options('SELECT a.codofi, CONCAT(a.codofi," ", a.desofi) desofi FROM tbofici AS a WHERE a.estatus="A" ORDER BY a.codofi');
		$edit->codofi->style ='width:170px;';

		$codofid = $this->datasis->dameval('
			SELECT a.dtn 
			FROM tbpasa a JOIN tbofici b ON a.dtn = b.codofi
			WHERE a.usuario="'.$this->session->userdata('usuario').'" AND a.fecven = CURDATE()
			ORDER BY a.id DESC LIMIT 1'
		);
		
		$nomofid = $this->datasis->dameval('
			SELECT CONCAT(a.dtn," ", b.desofi) desofi 
			FROM tbpasa a JOIN tbofici b ON a.dtn = b.codofi
			WHERE a.usuario="'.$this->session->userdata('usuario').'" AND a.fecven = CURDATE()
			ORDER BY a.id DESC LIMIT 1');


		$edit->dtn = new dropdownField('Destino','dtn');
		$edit->dtn->rule='';

		if (!empty($codofid)) 
			$edit->dtn->option( $codofid, $nomofid );
		else
			$edit->dtn->option('','Seleccionar');

		if (!empty($codofi)) 
			$edit->dtn->options('SELECT a.codofi, CONCAT(a.codofi," ", a.desofi) desofi FROM tbofici AS a WHERE a.estatus="A" AND a.codofi<>'.$this->db->escape($codofi).' ORDER BY a.codofi');
		else
			$edit->dtn->options('SELECT a.codofi, CONCAT(a.codofi," ", a.desofi) desofi FROM tbofici AS a WHERE a.estatus="A" ORDER BY a.codofi');

		$edit->dtn->style='width:170px;';

		$edit->codppr = new inputField('Codppr','codppr');
		$edit->codppr->rule       = '';
		$edit->codppr->size       = 22;
		$edit->codppr->maxlength  = 20;

		$edit->nacio = new dropdownField('Nacionalidad','nacio');
		$edit->nacio->rule      = '';
		$edit->nacio->option('V','Venezolano');
		$edit->nacio->option('E','Extranjero');
		$edit->nacio->option('P','Pasaporte');
		$edit->nacio->option('J','Juridico');
		$edit->nacio->option('G','Gobierno');
		$edit->nacio->style ='width:100px;';

		$edit->codcli = new inputField('C.I./RIF','codcli');
		$edit->codcli->rule      = '';
		$edit->codcli->size      = 14;
		$edit->codcli->maxlength = 20;
		$edit->codcli->rule='trim|required';

		$edit->nomcli = new inputField('Nombre','nomcli');
		$edit->nomcli->rule      = '';
		$edit->nomcli->size      = 32;
		$edit->nomcli->maxlength = 150;
		$edit->nomcli->rule='trim|required';

		$edit->telcli = new inputField('Tlf.','telcli');
		$edit->telcli->rule      = '';
		$edit->telcli->size      = 12;
		$edit->telcli->maxlength = 16;

		$edit->codcarnet = new inputField('Codcarnet','codcarnet');
		$edit->codcarnet->rule      = '';
		$edit->codcarnet->size      = 22;
		$edit->codcarnet->maxlength = 20;

		$edit->codrut = new hiddenField('Ruta','codrut');

		$edit->tippas = new inputField('Tippas','tippas');
		$edit->tippas->rule='';
		$edit->tippas->size =7;
		$edit->tippas->maxlength =5;

		$edit->anula = new inputField('Anula','anula');
		$edit->anula->rule='';
		$edit->anula->size =3;
		$edit->anula->maxlength =1;
/*
		$edit->prepas = new inputField('Prepas','prepas');
		$edit->prepas->rule='';
		$edit->prepas->size =10;
		$edit->prepas->maxlength =8;

		$edit->seguro = new inputField('Seguro','seguro');
		$edit->seguro->rule='';
		$edit->seguro->size =10;
		$edit->seguro->maxlength =8;

		$edit->mondes = new inputField('Mondes','mondes');
		$edit->mondes->rule='';
		$edit->mondes->size =10;
		$edit->mondes->maxlength =8;

		$edit->moncomi = new inputField('Moncomi','moncomi');
		$edit->moncomi->rule='';
		$edit->moncomi->size =10;
		$edit->moncomi->maxlength =8;


		$edit->codofi = new inputField('Codofi','codofi');
		$edit->codofi->rule='';
		$edit->codofi->size =7;
		$edit->codofi->maxlength =5;
*/
		$edit->tipven = new inputField('Tipven','tipven');
		$edit->tipven->rule='';
		$edit->tipven->size =12;
		$edit->tipven->maxlength =10;

		$edit->horpas = new inputField('Horpas','horpas');
		$edit->horpas->rule='';
		$edit->horpas->size =22;
		$edit->horpas->maxlength =20;

		$edit->codptos = new inputField('Codptos','codptos');
		$edit->codptos->rule='';
		$edit->codptos->size =10;
		$edit->codptos->maxlength =8;

		$edit->coddes = new inputField('Coddes','coddes');
		$edit->coddes->rule='';
		$edit->coddes->size =17;
		$edit->coddes->maxlength =15;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

		$edit->tippag = new inputField('Tippag','tippag');
		$edit->tippag->rule='';
		$edit->tippag->size =12;
		$edit->tippag->maxlength =10;

		$edit->tasa = new inputField('Tasa','tasa');
		$edit->tasa->rule='';
		$edit->tasa->size =10;
		$edit->tasa->maxlength =8;

		$edit->fecpas = new inputField('Fecpas','fecpas');
		$edit->fecpas->rule='';
		$edit->fecpas->size =17;
		$edit->fecpas->maxlength =15;

		$edit->nace = new inputField('F. Nacimiento','nace');
		$edit->nace->rule      = 'trim|strtoupper';
		$edit->nace->size      = 10;
		$edit->nace->maxlength = 10;
		$edit->nace->insertValue = date('Y-m-d');

		$edit->efectivo = new inputField('Efectivo','efectivo');
		$edit->efectivo->size =12;
		$edit->efectivo->insertValue = '0.00';
		$edit->efectivo->maxlength=15;
		$edit->efectivo->rule='trim|numeric';
		$edit->efectivo->css_class='inputnum';

		$edit->tipopag = new dropdownField('Medio','tipopag');
		$edit->tipopag->rule='';
		$edit->tipopag->options('SELECT tipo, nombre FROM tarjeta WHERE activo=\'S\' AND tipo<>"EF" ORDER BY nombre');
		$edit->tipopag->style='width:180px;';
		$edit->tipopag->insertValue = 'TD';

		$edit->tarjeta = new inputField('Tarjeta','tarjeta');
		$edit->tarjeta->size =12;
		$edit->tarjeta->maxlength=15;
		$edit->tarjeta->rule='trim|numeric';
		$edit->tarjeta->css_class='inputnum';
		$edit->tarjeta->insertValue = '0.00';
		$edit->tarjeta->readonly    = true;

		$edit->referen = new inputField('Referencia','referen');
		$edit->referen->rule='';
		$edit->referen->size =17;
		$edit->referen->maxlength =15;

		$edit->bcambio = new inputField('Cambio de Pasaje','bcambio');
		$edit->bcambio->rule='';
		$edit->bcambio->size =17;
		$edit->bcambio->maxlength =15;

		$edit->descuento = new inputField('Descuento','descuento');
		$edit->descuento->size =12;
		$edit->descuento->insertValue = '0.00';
		$edit->descuento->maxlength=15;
		$edit->descuento->rule='trim|numeric';
		$edit->descuento->css_class='inputnum';

		$edit->build();

		if($edit->on_success()){
			$idpk = $edit->_dataobject->pk['id'];
			$id_sfac = $this->datasis->dameval('SELECT id FROM sfac WHERE transac=(SELECT transac FROM tbpasa WHERE id="'.$idpk.'")');
			if ( empty($id_sfac )) $id_sfac = 0;

			$rt=array(
				'status'  => 'A',
				'mensaje' => 'Registro guardado',
				'pk'      => $edit->_dataobject->pk,
				'id_sfac' => $id_sfac
			);
			echo json_encode($rt);
		}else{
			$conten['form']  =& $edit;
			$this->load->view('view_tbpasa', $conten);
		}
	}


	//******************************************************************
	// Get data para las rutas
	//
	function getbrutas(){
		$mid1  = $this->uri->segment(4);
		$mid2  = $this->uri->segment(5);
		$dia   = $this->uri->segment(6);
		$mes   = $this->uri->segment(7);
		$ano   = $this->uri->segment(8);
		$grid  = $this->jqdatagrid;
		$qmid1 = $this->db->escape($mid1);
		$qmid2 = $this->db->escape($mid2);

		$mSQL = "
			SELECT a.id, b.codrut, b.horsal, b.tipuni, b.origen, b.destino, a.orden, a.hora, IF(b.tipserv='01', prec_01, prec_02)+e.valsegu+e.vtasa precio  
			FROM tbdestinos a 
			JOIN tbrutas    b ON a.codrut = b.codrut 
			JOIN tbprecios  c ON c.codofiorg=a.codofiorg AND c.codofides=a.codofides
			LEFT JOIN tbbloqueo d ON a.codrut=d.codrut AND d.fecblo=${ano}${mes}${dia}   
			JOIN tbparam    e ON e.codofiori=a.codofiorg
			WHERE a.codofiorg = ${qmid1} AND a.codofides = ${qmid2} AND a.mostrar='S' AND d.codrut IS NULL
			ORDER BY b.horsal 
		";

		$mSQL = "
			SELECT a.id, b.codrut, b.horsal, b.tipuni, b.origen, b.destino, a.orden, a.hora, prec_01 precio  
			FROM tbdestinos a 
			JOIN tbrutas    b ON a.codrut = b.codrut 
			JOIN tbprecios  c ON c.codofiorg=a.codofiorg AND c.codofides=a.codofides
			WHERE a.codofiorg = ${qmid1} AND a.codofides = ${qmid2} AND a.mostrar='S' 
			ORDER BY b.horsal 
		";

		$response = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}


	//******************************************************************
	// Busca los puestos disponibles
	//
	function puestos(){
		$id    = $this->uri->segment(4);
		$dia   = $this->uri->segment(5);
		$mes   = $this->uri->segment(6);
		$ano   = $this->uri->segment(7);

		$reg  = $this->datasis->damereg('SELECT codrut,codofiorg,codofides FROM tbdestinos WHERE id='.$id);

		$codrut  = $reg['codrut'];
		$origen  = $reg['codofiorg'];
		$destino = $reg['codofides'];

		$mSQL = "SELECT orden FROM tbdestinos WHERE codrut = '${codrut}' AND codofiorg = '${origen}' AND codofides='${destino}' ";
		$inicio = $this->datasis->dameval($mSQL);

		$mSQL = "SELECT orden FROM tbdestinos WHERE codrut = '${codrut}' AND codofiorg = '${origen}' AND codofides='${destino}' ";
		$fin = $this->datasis->dameval($mSQL);

		$tipuni = $this->datasis->dameval("SELECT tipuni FROM tbrutas WHERE codrut='${codrut}'");
		$pisos  = $this->datasis->dameval("SELECT if(max(indice)>100,2,1) pisos FROM tbtipbus WHERE tipbus='${tipuni}'");

		// MEJORAR CUANDO SON RUTAS COMPUESTAS
		$mSQL1 = "
		SELECT b.indice, b.valor, if(c.nroasi is null, 'L', c.tipven ) estatus, b.id
		FROM tbrutas a JOIN tbtipbus b ON a.tipuni=b.tipbus 
			LEFT JOIN tbpuestos c ON a.codrut=c.codrut 
			AND b.valor=c.nroasi 
			AND c.fecpas=${ano}${mes}${dia} 
			AND c.inicio<${fin} AND c.fin>${inicio} 
		WHERE a.codrut='${codrut}' AND ";

		$mSQL1 = "
		SELECT b.indice, b.valor, if(c.nroasi is null, 'L', c.tipven ) estatus, b.id
		FROM tbrutas a 
		JOIN tbtipbus b ON a.tipuni=b.tipbus 
			LEFT JOIN tbpuestos c ON a.codrut=c.codrut 
			AND b.valor=c.nroasi 
			AND c.fecpas=${ano}${mes}${dia} 
		WHERE a.codrut='${codrut}' AND ";

		$rs = "No hay Disponibilidad";
		$bl = "\t\t<td>&nbsp;<td>\n";
		
		$rs  = "<table style='border-collapse:collapse;background-color:#E5E5E5;'>";
	
		if ( $pisos == 2)
			$rs .= "<tr><td><b>PRIMER PISO</b></td><td>&nbsp;&nbsp;</td><td>SEGUNDO PISO</td></tr>";
		else
			$rs .= "<tr><td><b>PISO UNICO</b></td><td>&nbsp;&nbsp;</td><td></td></tr>";

		$rs .= "<tr><td><table style='border-collapse:collapse;'>\n\t<tr>\n";

		$mSQL = $mSQL1." b.indice < 14 ORDER BY b.indice ";
		$rs .= $this->busfila($mSQL, 0);

		$mSQL = $mSQL1."b.indice > 13 AND b.indice < 28 ORDER BY b.indice ";
		$rs .= $this->busfila($mSQL, 14);

		$rs .= '<tr><td colspan="14">&nbsp;</td><tr>';

		$mSQL = $mSQL1." b.indice > 27 AND b.indice < 42 ORDER BY b.indice ";
		$rs .= $this->busfila($mSQL, 28);

		$mSQL = $mSQL1." b.indice > 41 AND b.indice < 56 ORDER BY b.indice ";
		$rs .= $this->busfila($mSQL, 42);

		$rs .= "</table>\n</td>\n<td>&nbsp;</td>";


		// SEGUNDO PISO
		if ( $pisos == 2){
			$rs .= "<td>\n<table style='border-collapse:collapse;'>\n\t<tr>\n";

			$mSQL = $mSQL1." b.indice >= 100 AND b.indice < 114 ORDER BY b.indice ";
			$rs .= $this->busfila($mSQL, 100);

			$mSQL = $mSQL1." b.indice > 113 AND b.indice < 128 ORDER BY b.indice ";
			$rs .= $this->busfila($mSQL, 114);

			$rs .= '<tr><td colspan="14">&nbsp;</td><tr>';

			$mSQL = $mSQL1." b.indice > 127 AND b.indice < 142 ORDER BY b.indice ";
			$rs .= $this->busfila($mSQL, 128);

			$mSQL = $mSQL1." b.indice > 141 AND b.indice < 156 ORDER BY b.indice ";
			$rs .= $this->busfila($mSQL, 142);
		}

		$rs .= "</table>\n</td></tr></table>";

		echo $rs;
		
	}

	//******************************************************************
	// Busca por filas
	//
	function busfila($mSQL, $i) {

		$libre     = "style='background:#0EF72D;font-size:8px;text-align:center;height:20px;min-width:20px;'";
		$ocupado   = "style='background:#008000;color:white;font-weight:bold;font-size:8px;text-align:center;height:20px;min-width:20px;'";
		$reserva   = "style='background:#FFFF00;color:black;font-weight:bold;font-size:8px;text-align:center;height:20px;min-width:20px;'";
		$manual    = "style='background:#F2A2F2;color:black;font-weight:bold;font-size:8px;text-align:center;height:20px;min-width:20px;'";
		$bloqueada = "style='background:#EB1611;color:white;font-weight:bold;font-size:8px;text-align:center;height:20px;min-width:20px;'";

		$mi = $i;
		$query = $this->db->query($mSQL);

		$bl = "\t\t<td>&nbsp;<td>\n";
		$rs = "";
		$f = $i+13;
		if ($query->num_rows() > 0){
			$rs  = "\t<tr>\n";
			$rs1 = '';
			foreach( $query->result_array() as  $row ){
				$color = $libre;
				if ($row['estatus'] == 'L')	$color = $libre;
				if ($row['estatus'] == 'R')	$color = $reserva;
				if ($row['estatus'] == 'V')	$color = $ocupado;
				if ($row['estatus'] == 'P')	$color = $manual;
				if ($row['estatus'] == 'B')	$color = $bloqueada;
				while ( $i != $row['indice'] ){ 
					$rs1 = $bl.$rs1; 
					$i++;	
					if ( $i > $mi+14  ) break;
				}
				if ( $i == $row['indice'] ){
					if ($row['estatus'] == 'L')
						$rs1 = "\t\t<td ".$color." >
						<input type='checkbox' id='asiento".$row['valor']."' name='asiento".$row['valor']."' onclick='resepu(\"".$row['valor']."\",\"".utf8_encode($row['valor'])."\")' >
						<label style='width:100%;' for='asiento".$row['valor']."'>".utf8_encode($row['valor'])."</label><td>\n".$rs1;
					else
						$rs1 = "\t\t<td ".$color."><label ".$color." for='asiento".$row['indice']."'>".utf8_encode($row['valor'])."</label><td>\n".$rs1;
				}
				$i ++;
			}
			while ( $i <= $f ){ $rs1 = $bl.$rs1;$i ++;}
			$rs .= $rs1."\t</tr>\n";
		}
		return $rs;
	}


	//******************************************************************
	//
	//
	function drutas(){
		session_write_close();
		$mid1  = $this->input->post('q1');
		$mid2  = $this->input->post('q2');
		$feven = $this->input->post('fecven');

		$data = '<h1>No se encontraron resultados</h1>';
		if($mid1 !== false && $mid2 !== false){
			$qmid1 = $this->db->escape($mid1);
			$qmid2 = $this->db->escape($mid2);

			$qlite = $this->db->escape($mid1.'%'.$mid2);

			$retArray = $retorno = array();
			$mSQL="SELECT aa.codrut,CONCAT_WS('-',b.origen,b.destino,hora) as label FROM (
				SELECT a.codrut,
				GROUP_CONCAT(DISTINCT codofides ORDER BY orden) AS toques, GROUP_CONCAT(DISTINCT a.hora ORDER BY orden) hora
				FROM tbdestinos AS a
				WHERE a.codofides IN (${qmid1},${qmid2})
				GROUP BY a.codrut) AS aa
				JOIN tbrutas AS b ON aa.codrut=b.codrut
				WHERE aa.toques LIKE ${qlite}";

			$mSQL = "
				SELECT a.id, b.codrut, b.horsal, b.tipuni, b.origen, b.destino, a.orden  
				FROM tbdestinos a JOIN tbrutas b ON a.codrut=b.codrut
				WHERE a.codofiorg = ${qmid1} AND a.codofides = ${qmid2}
			";

			//echo $mSQL;

			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				$data  = "<table>\n";
				$data .= "\t<tr>";
				$data .= "\t\t<td>Ruta<td>";
				$data .= "<td>Salida<td>";
				$data .= "<td>Unidad<td>";
				$data .= "<td>Origen<td>";
				$data .= "<td>Destino<td>";
				$data .= "<td>Orden<td>";
				$data .= "\t</tr>\n";

				foreach( $query->result_array() as  $row ) {
					$data .= "\t<tr>";
					$data .= "\t\t<td>".utf8_encode($row['codrut'])."<td>";
					$data .= "<td>".utf8_encode($row['horsal'])."<td>";
					$data .= "<td>".utf8_encode($row['tipuni'])."<td>";
					$data .= "<td>".utf8_encode($row['origen'])."<td>";
					$data .= "<td>".utf8_encode($row['destino'])."<td>";
					$data .= "<td>".utf8_encode($row['orden'])."<td>";
					$data .= "\t</tr>\n";
				}
				$data .= "</table>\n";
			}
		}
		echo $data;
		return true;
	}

	//******************************************************************
	// Busca las rutas para una oficina
	//
	function getruta(){
		session_write_close();
		$mid1 = $this->input->post('q1');
		$mid2 = $this->input->post('q2');

		$data = '[ ]';
		if($mid1 !== false && $mid2 !== false){
			$qmid1 = $this->db->escape($mid1);
			$qmid2 = $this->db->escape($mid2);

			$qlite = $this->db->escape($mid1.'%'.$mid2);

			$retArray = $retorno = array();
			$mSQL="SELECT aa.codrut,CONCAT_WS('-',b.origen,b.destino,hora) as label FROM (
				SELECT a.codrut,
				GROUP_CONCAT(DISTINCT codofides ORDER BY orden) AS toques, GROUP_CONCAT(DISTINCT a.hora ORDER BY orden) hora
				FROM tbdestinos AS a
				WHERE a.codofides IN (${qmid1},${qmid2})
				GROUP BY a.codrut) AS aa
				JOIN tbrutas AS b ON aa.codrut=b.codrut
				WHERE aa.toques LIKE ${qlite}";
			//echo $mSQL;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']    = utf8_encode($row['codrut']);
					$retArray['label']    = utf8_encode('('.$row['codrut'].') '.$row['label']);
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	function getpuestos(){
		session_write_close();
		$mid1 = $this->input->post('fecha');
		$mid2 = $this->input->post('ruta');

		$data = '[ ]';
		if($mid1 !== false && $mid2 !== false){
			$qmid1 = $this->db->escape($mid1);
			$qmid2 = $this->db->escape($mid2);

			$unidad= $this->datasis->dameval('SELECT tipuni FROM tbrutas WHERE codrut='.$qmid2);
			if(empty($unidad)){
				echo $data;
				return true;
			}
			$dbunidad= $this->db->escape($unidad);

			$qlite = $this->db->escape($mid1.'%'.$mid2);

			$retArray = $retorno = array();
			$mSQL="SELECT indice,valor FROM tbtipbus WHERE tipbus=${dbunidad}";
			//echo $mSQL;
			$query = $this->db->query($mSQL);
			if ($query->num_rows() > 0){
				foreach( $query->result_array() as  $row ) {
					$retArray['value']    = utf8_encode($row['valor']);
					$retArray['label']    = utf8_encode($row['indice']);
					array_push($retorno, $retArray);
				}
			}
			if(count($data)>0)
				$data = json_encode($retorno);
		}
		echo $data;
		return true;
	}

	function _pre_insert($do){
		$codrut  = $_POST['codrut'];
		$origen  = $_POST['codofi'];
		$destino = $_POST['dtn'];
		$fecpas  = $_POST['fecven'];
		$fecven  = date('Y-m-d');
		$nombre  = $_POST['nomcli'];
		$cedula  = $_POST['codcli'];
		$nomcli  = $_POST['nomcli'];

		$reto = false;
		$msj = "";
		$fecpas = substr($fecpas,6,4).substr($fecpas,3,2).substr($fecpas,0,2);

		$inicio = $this->datasis->dameval("SELECT orden FROM tbdestinos WHERE codrut='$codrut' AND codofiorg='$origen' AND codofides='$origen'");
		$fin    = $this->datasis->dameval("SELECT orden FROM tbdestinos WHERE codrut='$codrut' AND codofiorg='$origen' AND codofides='$destino'");

		$puestos = array();
		$localiza = $this->datasis->prox_numero('nlocaliza');
		$i = 0;
		foreach( $_POST as $id=>$nombre ){
			if (substr( $id,0,7) == 'asiento') {
				$nroasi = str_replace('asiento','',$id);
				$mSQL = 'SELECT COUNT(*) FROM tbpuestos WHERE codrut="'.$codrut.'"  AND nroasi="'.$nroasi.'"  AND fecpas="'.$fecpas.'"';
				if ( $this->datasis->dameval($mSQL) == 0 ) {
					$i++;
					// Guar1da los Puestos 
					$data = array(
						"codrut"   => $codrut,
						"fecpas"   => $fecpas,
						"tipven"   => "V",
						"nroasi"   => $nroasi,  
						"inicio"   => $inicio,
						"fin"      => $fin,
						"cedula"   => $cedula,
						"nombre"   => $nombre,
						"nombre"   => $nomcli,
						"localiza" => $localiza );
			
					$istring = $this->db->insert_string('tbpuestos',$data);
					$istring = str_replace("INSERT INTO","INSERT IGNORE INTO",$istring);
					$this->db->query($istring);
				
					$puestos = $this->db->insert_id();
					$reto = true;

					if  ($puestos == 0 ) {
						// No funciono deshace todo
						$this->db->query("delete from tbpuestos where localiza=$localiza"); 
						$reto = false;
						$msj = "Asientos Vendidos ";
						break;
					}
				}
			}
		}

		$do->set('usuario', $this->session->userdata('usuario'));
		$do->set('tipven',  'V');
		$do->set('localiza',$localiza);
		$do->set('fecpas',  $fecpas);
		$do->set('fecven',  $fecven);
		
		$do->error_message_ar['pre_ins']=$msj;
		return $reto;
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
		$primary = implode(',',$do->pk);
		$f = 0;
		foreach( $_POST as $id=>$nombre ){
			if (substr( $id,0,7) == 'asiento') {
				$f++;
			}
		}
		//Genera las facturas segun los asientos
		$c = 0;
		$maestra = '';
		foreach( $_POST as $id=>$nombre ){
			if (substr( $id,0,7) == 'asiento') {
				$c++;
				$nroasi = str_replace('asiento','',$id);
				if ( $c > 1){
					//Agrega Pasaje
					$mSQL = "
					INSERT INTO tbpasa (codppr,nacio,codcli,nomcli,telcli,codcarnet,dtn,fecven,tippas,anula,prepas,seguro,mondes,moncomi,codofi,tipven,horpas,codptos,coddes,usuario,tippag,tasa,codrut,fecpas,nace,localiza,efectivo,tarjeta,tipopag,referen,transac,liquida,descuento)
					SELECT codppr,nacio,codcli,nomcli,telcli,codcarnet,dtn,fecven,tippas,anula,prepas,seguro,mondes,moncomi,codofi,tipven,horpas,codptos,coddes,usuario,tippag,tasa,codrut,fecpas,nace,localiza,
					round(efectivo/${f},2) efectivo,
					round(tarjeta/${f},2) tarjeta,
					tipopag,referen,transac,liquida,
					round(descuento/${f},2) descuento
					FROM tbpasa
					WHERE id=${primary} ";
					$this->db->query($mSQL);
					$pasaje = $this->db->insert_id();
					// Agrega la factura
					$this->insertsfac($pasaje,$nroasi,$f,$maestra);
				} else {
					$maestra = $this->insertsfac($primary,$nroasi,$f);
					$pasaje  = $primary;
				}
				// Coloca el ID al pasaje
				$localiza = $this->datasis->dameval("SELECT localiza FROM tbpasa WHERE id=${primary}");
				$mSQL = "UPDATE tbpuestos SET id_pasa=${pasaje} WHERE id_pasa IS NULL AND localiza=${localiza} LIMIT 1";
				$this->db->query($mSQL);
			}
		}
		// Divide los montos del principal
		$mSQL = "
			UPDATE tbpasa 
			SET efectivo=round(efectivo/${f},2), tarjeta=round(tarjeta/${f},2), descuento=round(descuento/${f},2)
			WHERE id=${primary};
		";
		$this->db->query($mSQL);
		
		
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

	//******************************************************************
	// Crea una factura desde un pasaje
	//
	function insertsfac( $nropasa, $nroasi, $f, $maestra = '' ){

		$mSQL = 'SELECT count(*) FROM tbpasa WHERE id='.$this->db->escape($nropasa);
		$hay = $this->datasis->damereg($mSQL);

		if ( $hay == 0 ){
			echo $mSQL;
			die( 'No hay pasaje con ese numero '. $nropasa);
		}
		$tbpasa = $this->datasis->damereg('SELECT * FROM tbpasa WHERE id='.$this->db->escape($nropasa));

		// Si es venta por Anden no factura
		if ( $tbpasa['codcli'] == 'V00000000' ){
			return '0';
		}

		// Crea Cliente si no existe
		$rifci = $tbpasa['codcli'];
		$mSQL = 'SELECT COUNT(*) AS cana FROM scli WHERE rifci='.$this->db->escape($rifci);
		$hay = $this->datasis->dameval($mSQL);
		$hay = intval($hay);
		if ($hay == 0 ){
			//CREA EL CLIENTE
			$cod_cli = $this->datasis->proxcli($tbpasa['codcli']);
			$data = array (
				'cliente'     => $cod_cli,
				'rifci'       => $tbpasa['codcli'],
				'nombre'      => $tbpasa['nomcli'],
				'nomfis'      => $tbpasa['nomcli'],
				'estado'      => 'MERIDA',
				'tipo'        => '1',
				'tiva'        => 'N',
				'zona'        => $this->datasis->traevalor('ZONAXDEFECTO'),
				'grupo'       => '0001',
				'socio'       => '',
				'dire11'      => 'Merida Edo merida',
				'dire12'      => '',
				'ciudad1'     => 'MERIDA',
				'telefono'    => $tbpasa['telcli'],
				'fb'          => '',
				'pin'         => '',
				'email'       => '',
				'aniversario' => $tbpasa['nace'],
				'twitter'     => '',
				'cuenta'      => $this->datasis->dameval('SELECT cuenta FROM grcl WHERE grupo like "0001"'),
				'observa'     => ''
			);
			$this->db->insert('scli',$data);
		} else {
			$mSQL    = 'SELECT cliente FROM scli WHERE rifci='.$this->db->escape($rifci);
			$cod_cli = $this->datasis->dameval($mSQL);
		}

		$nsfac   =$this->datasis->fprox_numero('nsfac');
		if ( empty($maestra) ) $maestra = $nsfac;
		$transac =$this->datasis->fprox_numero('transac');
		
		// AGREGA SFAC
		$mSQL = "
		INSERT INTO sfac (tipo_doc,numero,fecha,vence,vd,cod_cli,rifci,nombre,direc,dire1,referen,iva,inicial,totals,totalg,observa,observ1,cajero,almacen,peso,maestra,usuario,estampa,hora,transac,zona,ciudad,exento,tasa,reducida,sobretasa,montasa,monredu,monadic)
		SELECT  'F' tipo_doc, '${nsfac}' numero, CURDATE() fecha, CURDATE() vence,
		c.vendedor vd, b.cliente, b.rifci, b.nombre, b.dire11 , b.dire12 , 'E' referen, 
		0 iva, 0 inicial, 
		round((a.efectivo+a.tarjeta-a.descuento)/".$f.",2) totals, 
		round((a.efectivo+a.tarjeta-a.descuento)/".$f.",2) totalg, 
		'${nroasi}' observa, '${nropasa}' observ1, c.cajero,'0001' alma, 0 peso, 
		'${maestra}' maestra, 
		a.usuario, CURDATE() estampa, CURTIME() hora, '${transac}' transac, 
		'01' zona, 'MERIDA' ciudad, 
		round((a.efectivo+a.tarjeta-a.descuento)/".$f.",2) exento,
		0 tasa, 0 redutasa, 0 sobretasa, 0 montasa, 0 monredu, 0 monadic
		FROM tbpasa  a
		left JOIN scli    b ON a.codcli = b.rifci
		JOIN usuario c ON a.usuario = c.us_codigo
		WHERE a.id ='${nropasa}'";
		$this->db->query($mSQL);
		$id_sfac = $this->db->insert_id();

		// AGREGA SITEMS
		$mSQL = "
		INSERT INTO sitems (tipoa,numa,codigoa,desca,cana,preca,tota,iva,fecha,vendedor,costo,pvp,cajero,mostrado,usuario,estampa,hora,transac,precio4,detalle,id_sfac)
		SELECT 'F' tipoa,'${nsfac}' numa, a.codrut codigoa, c.descrip, 1 cana, 
		round((a.efectivo+a.tarjeta-a.descuento)/".$f.",2) preca, 
		round((a.efectivo+a.tarjeta-a.descuento)/".$f.",2) tota, 
		0 iva, CURDATE() fecha, 
		d.vendedor, 1 costo, c.precio1, d.cajero, 
		round((a.efectivo+a.tarjeta-a.descuento)/".$f.",2) mostrado,
		a.usuario, CURDATE() estampa,CURTIME(), '${transac}' transac, c.precio4, 
		'${nroasi}' detalle, '${id_sfac}' idsfac
		FROM tbpasa  a
		JOIN sinv    c ON a.codrut = c.codigo
		JOIN usuario d ON a.usuario = d.us_codigo
		WHERE a.id='$nropasa'";
		$this->db->query($mSQL);

		//sfpa
		if ( $tbpasa['efectivo'] > 0 ){
			$mSQL = "
			INSERT INTO sfpa (tipo_doc, numero, tipo, monto, num_ref, clave, fecha, banco, f_factura, cod_cli, vendedor, cobrador, status, transac, usuario, estampa, hora)
			SELECT 'FE' tipo_doc, '${nsfac}' numero, 'EF' tipo, 
			round((a.efectivo-a.descuento)/".$f.",2) monto, 
			a.referen num_ref, '' clave,
			CURDATE() fecha, '' banco, CURDATE() f_factura, b.cliente cod_cli, d.vendedor, d.cajero cobrador,
			'' STATUS, '${transac}' transac, d.us_codigo usuario, CURDATE() estampa, CURTIME() hora
			FROM tbpasa  a
			left JOIN scli    b ON a.codcli = b.rifci
			JOIN usuario d ON a.usuario = d.us_codigo
			WHERE a.id='${nropasa}'";
			$this->db->query($mSQL);
		}

		if ( $tbpasa['tarjeta'] > 0 ){
			$mSQL = "
			INSERT INTO sfpa (tipo_doc, numero, tipo, monto, num_ref, clave, fecha, banco, f_factura, cod_cli, vendedor, cobrador, status, transac, usuario, estampa, hora)
			SELECT 'FE' tipo_doc, '${nsfac}' numero, a.tipopag tipo, 
			round(a.tarjeta/".$f.",2) monto, 
			a.referen num_ref, '' clave,
			CURDATE() fecha, '' banco, CURDATE() f_factura, b.cliente cod_cli, d.vendedor, d.cajero cobrador,
			'' STATUS, '${transac}' transac, d.us_codigo usuario, CURDATE() estampa, CURTIME() hora
			FROM tbpasa  a
			left JOIN scli    b ON a.codcli = b.rifci
			JOIN usuario d ON a.usuario = d.us_codigo
			WHERE a.id='${nropasa}'";
			$this->db->query($mSQL);
		}
		$this->db->where('id',$nropasa);
		$this->db->update('tbpasa',array('transac'=>$transac));
		return $nsfac;
	}

	//******************************************************************
	//
	function instalar(){
		if (!$this->db->table_exists('tbpasa')) {
			$mSQL="
				CREATE TABLE `tbpasa` (
					`id`        INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
					`codppr`    VARCHAR(20) NULL DEFAULT NULL,
					`nacio`     VARCHAR(1) NULL DEFAULT NULL,
					`codcli`    VARCHAR(20) NULL DEFAULT NULL COMMENT 'Cedula',
					`nomcli`    VARCHAR(150) NULL DEFAULT '',
					`telcli`    VARCHAR(50) NULL DEFAULT '',
					`codcarnet` VARCHAR(20) NULL DEFAULT '',
					`dtn`       VARCHAR(5) NULL DEFAULT '',
					`fecven`    DATE NULL DEFAULT NULL,
					`tippas`    VARCHAR(5) NULL DEFAULT '',
					`anula`     CHAR(1) NULL DEFAULT '',
					`prepas`    DOUBLE NULL DEFAULT 0,
					`seguro`    DOUBLE NULL DEFAULT 0,
					`mondes`    DOUBLE NULL DEFAULT 0,
					`moncomi`   DOUBLE NULL DEFAULT 0,
					`codofi`    VARCHAR(5) NULL DEFAULT '',
					`tipven`    VARCHAR(10) NULL DEFAULT '',
					`horpas`    VARCHAR(20) NULL DEFAULT '',
					`codptos`   DOUBLE NULL DEFAULT 0,
					`coddes`    VARCHAR(15) NULL DEFAULT '',
					`usuario`   VARCHAR(50) NULL DEFAULT '',
					`tippag`    VARCHAR(10) NULL DEFAULT NULL,
					`tasa`      DOUBLE NULL DEFAULT 0,
					`codrut`    VARCHAR(10) NULL DEFAULT NULL,
					`fecpas`    DATE NULL DEFAULT NULL,
					`nace`      DATE NULL DEFAULT NULL,
					`localiza`  VARCHAR(8) NULL DEFAULT NULL,
					`efectivo`  DECIMAL(17,2) NULL DEFAULT NULL,
					`tarjeta`   DECIMAL(17,2) NULL DEFAULT NULL,
					`tipopag`   VARCHAR(2) NULL DEFAULT 'TD',
					`referen`   VARCHAR(15) NULL DEFAULT NULL,
					`transac`   VARCHAR(8) NULL DEFAULT NULL,
				UNIQUE INDEX `nropasa` (`id`),
				INDEX `codptos` (`codptos`),
				INDEX `codofi` (`codofi`),
				INDEX `fecven` (`fecven`),
				INDEX `tipven` (`tipven`),
				INDEX `codcli` (`codcli`),
				INDEX `codppr` (`codppr`),
				INDEX `usuario` (`usuario`)
				)
				COLLATE='latin1_swedish_ci'
				ENGINE=MyISAM;
			";
			$this->db->simple_query($mSQL);
		}

		$campos = $this->db->list_fields('tbpasa');
		if(!in_array('descuento',$campos)) $this->db->query("ALTER TABLE tbpasa ADD descuento DECIMAL(17,2) ");
		if(!in_array('usado',    $campos)) $this->db->query("ALTER TABLE tbpasa ADD usado   VARCHAR(1) DEFAULT 'S' COMMENT 'PASAJE UTILIZADO' ");
		if(!in_array('bcambio',  $campos)) $this->db->query("ALTER TABLE tbpasa ADD bcambio INT(11) DEFAULT NULL COMMENT 'Pasaje de Cambio' ");

		$campos = $this->db->list_fields('tbpuestos');
		if(!in_array('id_pasa',$campos)) $this->db->query("ALTER TABLE tbpuestos ADD id_pasa INT(11) ");

		$mSQL = '
		INSERT IGNORE INTO sinv (
		codigo,grupo,descrip,tipo,pond,ultimo,exmin,exord,exdes,existen,iva,
		margen1,margen2,margen3,margen4,base1,base2,base3,base4,precio1,precio2,precio3,precio4,
		serial,tdecimal,activo,dolar,redecen,formcal,marca,clase,linea,depto,standard,exento
		)
		SELECT
		codrut codigo,"0001" grupo, CONCAT_WS(" ",a.origen, "-", a.destino, d.desofi)  descrip,
		"Servicio" tipo, 1 pond, 1 ultimo, 0 exmin, 0 exord, 0 exdes, 0 existen, 0 iva,
		100 margen1,100 margen2, 100 margen3, 100 margen4,  
		d.prec_01 base1, d.prec_01 base2, d.prec_01 base3, d.prec_01 base4, 
		d.prec_01 precio1, d.prec_01 precio2, d.prec_01 precio3, d.prec_01 precio4,
		"N" SERIAL, "N" tdecimal, "S" activo, 0 dolar, "N" redecen, "U" formcal, "TACHIRA-MERIDA" marca,
		"A" clase, "01" linea, "01" depto, 1 standard, "N" exento
		FROM tbrutas a
		JOIN tbofici b ON a.origen=b.codofi
		JOIN tbofici c ON a.destino=c.codofi
		JOIN tbprecios d ON a.origen=d.codofiorg AND a.destino=d.codofides;
		';
		$this->db->query($mSQL);

		
		$mSQL = 'INSERT IGNORE INTO scli SET 
		cliente="ANDEN", nombre="VENTA POR ANDEN", grupo="0014", tipo="1", 
		dire11="MERIDA", dire12="MERIDA", ciudad1="MERIDA", zona="01", estado="12",
		rifci="V00000000", tiva="N", nomfis="VENTA POR ANDEN", riffis="V00000000",
		sucursal="01", municipio="143"';
		$this->db->query($mSQL);
	}
}
