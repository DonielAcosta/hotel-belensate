<?php
class Edrec extends Controller {
	var $mModulo = 'EDREC';
	var $titp    = 'RECIBOS DE COBRO';
	var $tits    = 'RECIBOS DE COBRO';
	var $url     = 'construccion/edrec/';

	function Edrec(){
		parent::Controller();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_nombre( 'EDREC', $ventana=0 );
		$this->instalar();
	}

	function index(){
		$this->datasis->creaintramenu(array('modulo'=>'A07','titulo'=>'Recibos de Cobro','mensaje'=>'Recibos de Cobro','panel'=>'CONDOMINIO','ejecutar'=>'construccion/edrec','target'=>'popu','visible'=>'S','pertenece'=>'A','ancho'=>900,'alto'=>600));
		$this->datasis->modintramenu( 800, 600, substr($this->url,0,-1) );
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
		$grid->wbotonadd(array('id'=>'imprime',   'img'=>'assets/default/images/print.png','alt' => 'Reimprimir', 'label'=>'Imprimir Recibo'));
		$grid->wbotonadd(array('id'=>'edtraegas', 'img'=>'images/engrana.png',     'alt' => 'Traer Gastos', 'label'=>'Traer Gastos'));
		$grid->wbotonadd(array('id'=>'generec',   'img'=>'images/engrana.png',     'alt' => 'Generar Recibos', 'label'=>'Generar Recibos'));
		$grid->wbotonadd(array('id'=>'genecobro', 'img'=>'images/engrana.png',     'alt' => 'Enviar Recibos al cobro', 'label'=>'Recibos al cobro'));
		$grid->wbotonadd(array('id'=>'elirec',    'img'=>'images/delete.png',      'alt' => 'Enviar Recibos al cobro', 'label'=>'Eliminar ultimo'));
		$grid->wbotonadd(array('id'=>'sendrec',   'img'=>'images/circuloazul.png', 'alt' => 'Enviar Recibos al cobro', 'label'=>'Envia Paralelo'));

		$WestPanel = $grid->deploywestp();

		//Panel Central
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'], $param['grids'][1]['gridname'] );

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
		$param['listados']     = $this->datasis->listados('EDREC', 'JQ');
		$param['otros']        = $this->datasis->otros('EDREC', 'JQ');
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
		function tconsulta(transac){
			if (transac)	{
				window.open(\''.site_url('contabilidad/casi/localizador/transac/procesar').'/\'+transac, \'_blank\', \'width=800, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)\');
			} else {
				$.prompt("<h1>Transacci&oacute;n invalida</h1>");
			}
		};';

		$anomes = $this->datasis->dameval('SELECT MAX(anomes) FROM edrec');
		$ano = substr($anomes,0,4);
		$mes = substr($anomes,4,2);

		// Pide Fecha
		$ano0 = date('Y',mktime(0,0,0,date('m'),date('d'),date('Y')+1));

		$mano  = '<select id=\'mano\' name=\'mano\'>';
		$mano .= '<option '.($ano==$ano0   ? 'selected' : '').' value=\''.$ano0.    '\'>'.$ano0    .'</option>';
		$mano .= '<option '.($ano==$ano0-1 ? 'selected' : '').' value=\''.($ano0-1).'\'>'.($ano0-1).'</option>';
		$mano .= '<option '.($ano==$ano0-2 ? 'selected' : '').' value=\''.($ano0-2).'\'>'.($ano0-2).'</option>';
		$mano .= '<option '.($ano==$ano0-3 ? 'selected' : '').' value=\''.($ano0-3).'\'>'.($ano0-3).'</option>';
		$mano .= '</select>';

		$mmes  = '<select id=\'mmes\' name=\'mmes\'>';
		for ( $i = 1; $i < 13; $i++ ){
			$m = str_pad($i,2,'0', STR_PAD_LEFT);
			$mmes .= '<option '.($mes==$m ? 'selected':'').' value=\''.$m.'\'>'.$m.'</option>';
		}
		$mmes .= '</select>';
		$mes  = '<select id=\'mmes\' name=\'mmes\'><option value=\'01\'>01</option><option value=\'02\'>02</option><option value=\'03\'>03</option><option value=\'04\'>04</option><option value=\'05\'>05</option><option value=\'06\'>06</option><option value=\'07\'>07</option><option value=\'08\'>08</option><option value=\'09\'>09</option><option value=\'10\'>10</option><option value=\'11\'>11</option><option value=\'12\'>12</option></select>';
		$mfecha = '<input type=\'text\' id=\'mfecha\' name=\'mfecha\' value=\''.date('d/m/Y').'\' maxlengh=\'8\' size=\'8\' >';
		$bodyscript .= '
		$("#generec").click(function(){
			var  mpasa = "Meco";
			var mgene = {
			state0: {
				html:"<h1>Generar Recibos para la fecha: </h1><br/><center>Fecha: '.$mano.'&nbsp; Mes: '.$mmes.'<br/>Fecha de Recibos: '.$mfecha.'<br/>Observaciones al pie del recibo: <textarea id=\'mensaje\' name=\'mensaje\' cols=\'45\'></textarea><br><br></center>",
				buttons: { Cancelar: false, Aceptar: true },
				focus: 1,
				submit:function(e,v,m,f){
					if(v){
						e.preventDefault();
						$.ajax({
							url: \''.site_url('construccion/edrec/generec').'\',
							global: false,
							type: "POST",
							data: ({ "anomes" : (f.mano+f.mmes), "mensaje" : f.mensaje, "fecha" : f.mfecha }),
							dataType: "text",
							async: false,
							success: function(sino) {
								$("#int_msg").html(sino);
								if (sino.substring(0,1)=="S"){
									$.prompt.goToState("state1");
								} else {
									$.prompt.goToState("state1");
								}
							},
							error: function(h,t,e) { alert("Error.. ",e) }
						});
						return false;
					}
				}
			},
			state1: {
				html:"<h1>Resultado</h1><div id=\'int_msg\'></div>",
				buttons: { Volver: -1, Salir: 0 },
				focus: 1,
				submit:function(e,v,m,f){
					e.preventDefault();
					if(v==0) {
						$("#newapi'.$grid0.'").trigger("reloadGrid");
						$.prompt.close();
					} else if(v==-1)
						$.prompt.goToState("state0");
				}
			}
			};
			$.prompt(mgene);
			$("#mfecha").datepicker({dateFormat:"dd/mm/yy"});
		});


		';

		$bodyscript .= '
		$("#genecobro").click(function(){
			var mgene = {
			state0: {
				html:"<h1>Recibos al Cobro: </h1><br/><center>Fecha: '.$mano.'&nbsp; Mes: '.$mmes.'</center><br/>",
				buttons: { Cancelar: false, Aceptar: true },
				focus: 1,
				submit:function(e,v,m,f){
					if(v){
						e.preventDefault();
						$.ajax({
							url: \''.site_url('construccion/edrec/genecobro').'\',
							global: false,
							type: "POST",
							data: ({ anomes : encodeURIComponent(f.mano+f.mmes) }),
							dataType: "text",
							async: false,
							success: function(sino) {
								if (sino.substring(0,1)=="S"){
									$.prompt.goToState("state1");
								} else {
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
				html:"Salir or what!?",
				buttons: { Salir: -1, Exit: 0 },
				focus: 1,
				submit:function(e,v,m,f){
					e.preventDefault();
					if(v==0)
						$.prompt.close();
					else if(v==-1)
						$.prompt.goToState("state0");
				}
			}
			};
			$.prompt(mgene);
		});';

		$bodyscript .= '
		$("#edtraegas").click(function(){
			var meco = "";
			var mgene = {
			state0: {
				html:"<h1>Traer Gastos: </h1><br/><center>Fecha: '.$mano.'&nbsp; Mes: '.$mes.'</center><br/>",
				buttons: { Cancelar: false, Aceptar: true },
				focus: 1,
				submit:function(e,v,m,f){
					if(v){
						e.preventDefault();
						$.ajax({
							url: \''.site_url('construccion/edgasto/edtraegas').'\',
							global: false,
							type: "POST",
							data: ({ anomes : encodeURIComponent(f.mano+f.mmes) }),
							dataType: "text",
							async: false,
							success: function(sino) {
								meco = " sino="+sino;
								if (sino.substring(0,1)=="S"){
									$.prompt.goToState("state1");
								} else {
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
				html:"Gastos transferidos!"+meco,
				buttons: { Regresar: -1, Salir: 0 },
				focus: 1,
				submit:function(e,v,m,f){
					e.preventDefault();
					if(v==0)
						$.prompt.close();
					else if(v==-1)
						$.prompt.goToState("state0");
				}
			}
			};
			$.prompt(mgene);
		});';

		$bodyscript .= '
		$("#elirec").click(function(){
			var mgene = {
			state0: {
				html:"<h1>Reversar ultima Generacion de Recibos?</h1>",
				buttons: { Cancelar: false, Aceptar: true },
				focus: 1,
				submit:function(e,v,m,f){
					if(v){
						e.preventDefault();
						$.ajax({
							url: \''.site_url('construccion/edrec/elirec').'\',
							global: false,
							type: "POST",
							async: false,
							success: function(sino) {
								if (sino.substring(0,1)=="S"){
									$("#newapi'.$grid0.'").trigger("reloadGrid");
									$.prompt.goToState("state1");
								} else {
									$("#newapi'.$grid0.'").trigger("reloadGrid");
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
				html:"Was that awesome or what!?",
				buttons: { Back: -1, Exit: 0 },
				focus: 1,
				submit:function(e,v,m,f){
					e.preventDefault();
					if(v==0)
						$.prompt.close();
					else if(v==-1)
						$.prompt.goToState("state0");
				}
			}
			};
			$.prompt(mgene);
		});';

		$bodyscript .= '
		$("#imprime").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				'.$this->datasis->jwinopen(site_url('formatos/ver/EDREC').'/\'+id').';
			} else { $.prompt("<h1>Por favor Seleccione un Recibo</h1>");}
		});';

		$bodyscript .= '
		function edrecadd(){
			$.post("'.site_url($this->url.'dataedit/create').'",
			function(data){
				$("#fedita").html(data);
				$("#fedita").dialog( "open" );
			})
		};';

		$bodyscript .= '
		function edrecedit(){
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
		function edrecshow(){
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
		function edrecdel() {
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
			autoOpen: false, height: 500, width: 750, modal: true,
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
									'.$this->datasis->jwinopen(site_url('formatos/ver/EDREC').'/\'+json.pk.id+\'/id\'').';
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
		
		//Envia a sistema paralelo
		$bodyscript .= '
		$("#sendrec").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if (id)	{
				var ret = $("#newapi'.$grid0.'").jqGrid(\'getRowData\',id);
				var fecha = ret.fecha;
				if(confirm("Seguro desea enviar al paralelo los recibos de fecha "+fecha+"?")){
					$.post("'.site_url($this->url.'paralelo').'/"+id, function(data){
						try{
							var json = JSON.parse(data);
							
							if (json.error == "N"){
								apprise("Registros Enviados");
								$("#newapi'.$grid0.'").trigger("reloadGrid");
							}else if(json.error == "Y"){
								apprise("Registros ya Existen en CxC");
							}else if(json.error == "S"){
								apprise("Registros no enviados");
							}
						}catch(e){
							
						}
					});
				}
			} else { $.prompt("<h1>Por favor Seleccione un Recibo</h1>");}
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
	// Envia recibos al sistema paralelo
	//
	function paralelo($id){
		//Variables
		$dbid 		= $this->db->escape($id);
		$dbparalelo = $this->datasis->traevalor('DBEDREC2','Nombre de la BD para envio de recibos a sistema paralelo');
		$data2  	= array();
		//$tasa		= $this->datasis->tasadolar();
		
		//Validacion
		if(empty($id) || empty($dbparalelo)){
			$data2['error'] = 'S';
		}else{			
			//Ubica fecha
			$dbfecha = $this->db->escape($this->datasis->dameval("SELECT fecha FROM edrec WHERE id = ${dbid}"));
			
			//Valida si ya existen
			$mSQL = "SELECT COUNT(*) FROM edrec WHERE fecha = ${dbfecha} AND paralelo = 'N'";
			$cana = $this->datasis->dameval($mSQL);
			
			if($cana == 0){
				$data2['error'] = 'Y';
			}else{
				//Arma query
				$mSQL = "SELECT
					a.cod_cli, b.nombre, 'ND' tipo_doc, CONCAT('RC',MID(a.numero,3,6)) numero,
					a.fecha, a.cuota monto, 0 impuesto, 0 abonos, a.vence, 'RC' tipo_ref,
					a.numero num_ref, 'RECIBO DE CONDOMINIO' observa1, a.id,
					CONCAT('CORRESPONDIENTE AL MES ',MID(a.anomes,5,2),'-',MID(a.anomes,1,4)) observa2,
					a.usuario,a.estampa, a.hora,a.transac, 'NOCON' codigo, 0 montasa, 0 monredu,
					0 monadic, 0 tasa, 0 reducida, 0 sobretasa, 0 exento, c.id AS smovid
					FROM edrec AS a
					JOIN scli  AS b ON a.cod_cli=b.cliente
					LEFT JOIN smov  AS c ON c.transac=a.transac AND c.cod_cli=a.cod_cli AND c.tipo_doc='ND' AND c.fecha=a.fecha
					WHERE a.fecha = ${dbfecha}
				";
				
				$query = $this->db->query($mSQL);
				
				if ($query->num_rows() > 0){
					foreach( $query->result() as  $row ) {
						//Pasa la data dolarizada a smovedrec
						
						$data = array();
						$data['cod_cli']   = $row->cod_cli;
						$data['nombre']    = $row->nombre;
						$data['tipo_doc']  = $row->tipo_doc;
						$data['numero']    = $row->numero;
						$data['fecha']     = $row->fecha;
						$tasa 			   = $this->datasis->tasadolarfecha($row->fecha);
						$data['monto']     = round($row->monto/$tasa, 2);
						$data['impuesto']  = round($row->impuesto/$tasa, 2);
						$data['vence']     = $row->vence;
						$data['tipo_ref']  = $row->tipo_ref;
						$data['num_ref']   = $row->num_ref;
						$data['observa1']  = $row->observa1;
						$data['observa2']  = $row->observa2;
						$data['usuario']   = $row->usuario;
						$data['estampa']   = date('h:m:s');
						$data['hora']      = date('h:m:s');
						$data['codigo']    = $row->codigo;
						$data['montasa']   = round($row->montasa/$tasa, 2);
						$data['monredu']   = round($row->monredu/$tasa, 2);
						$data['monadic']   = round($row->monadic/$tasa, 2);
						$data['tasa']      = $tasa;
						$data['reducida']  = round($row->reducida/$tasa, 2);
						$data['sobretasa'] = round($row->sobretasa/$tasa, 2);
						$data['exento']    = round($row->exento/$tasa, 2);
						$data['abonos']    = round($row->abonos/$tasa, 2);
						
						//$transac   = $this->datasis->fprox_numero('ntransa');
						//$data['transac']   = $row->transac;

						//Genera nueva transac en paralelo
						$us = $row->usuario;
						$fec= date('Y-m-d h:m:s');
						$sql= "INSERT INTO $dbparalelo.ntransa (usuario, fecha) VALUES ('$us', '$fec')";
						$this->db->query($sql);
						$numstra = $this->datasis->dameval("SELECT numero FROM $dbparalelo.ntransa ORDER BY numero DESC LIMIT 1");
						$data['transac']= str_pad($numstra,8,'0',STR_PAD_LEFT);

						$this->db->insert('smovedrec',$data);
		
						
						// Actualiza edrec
						/*
						$data = array();
						$data['transac'] = $transac;
						$data['status']  = 'F';
						$this->db->where('id', $row->id);
						$this->db->update('edrec',$data);*/
		
					}
				}
				
				$mSQL 	= "SELECT COUNT(*) FROM smovedrec";
				$sql	= $this->datasis->dameval($mSQL);
				
				if($sql > 0){
					//Pasa de smovedrec al smov paralelo
					$mSQL = "SELECT * FROM smovedrec";
					$query= $this->db->query($mSQL);
					foreach($query->result() as $row){
						$cod_cli 		= $row->cod_cli;
						$nombre 		= $row->nombre;
						$tipo_doc 		= $row->tipo_doc;
						$numero 		= $row->numero;
						$fecha 			= $row->fecha;
						$monto 			= $row->monto;
						$impuesto 		= $row->impuesto;
						$vence 			= $row->vence;
						$tipo_ref 		= $row->tipo_ref;
						$num_ref 		= $row->num_ref;
						$observa1 		= $row->observa1;
						$observa2 		= $row->observa2;
						$usuario 		= $row->usuario;
						$estampa 		= $row->estampa;
						$hora 			= $row->hora;
						$codigo 		= $row->codigo;
						$montasa 		= $row->montasa;
						$monredu 		= $row->monredu;
						$monadic 		= $row->monadic;
						$tasa 			= $row->tasa;
						$reducida 		= $row->reducida;
						$sobretasa 		= $row->sobretasa;
						$exento 		= $row->exento;
						$transac   		= $row->transac;
						$abonos 		= $row->abonos;
						
						
						$mSQL = "
							INSERT INTO $dbparalelo.smov 
								(cod_cli, nombre, tipo_doc, numero, fecha, monto, impuesto, vence, tipo_ref, num_ref, observa1, observa2, usuario,
								estampa, hora, codigo, montasa, monredu, monadic, dolarcambio, reducida, sobretasa, exento, transac, abonos)
							VALUES
								('$cod_cli', '$nombre', '$tipo_doc', '$numero', '$fecha', '$monto', '$impuesto', '$vence', '$tipo_ref', '$num_ref', 
								'$observa1', '$observa2', '$usuario', '$estampa', '$hora', '$codigo', '$montasa', '$monredu', '$monadic', '$tasa', 
								'$reducida', '$sobretasa', '$exento', '$transac', '$abonos')
						";
						
						$this->db->query($mSQL);
					}
					
					//Trunca
					$this->db->query('TRUNCATE TABLE smovedrec');
					//$this->db->query("TRUNCATE TABLE $dbparalelo.ntransa");
					
					//Duplica transac
					/*
					$this->db->query("DROP TABLE $dbparalelo.ntransa");
					
					$mSQL = "
						CREATE TABLE $dbparalelo.ntransa
						SELECT numero, usuario, fecha
						FROM
						ntransa;
					";
					
					$this->db->query($mSQL);
					*/

					//Marca en edrec como ya pasado
					$mSQL = "UPDATE edrec SET paralelo = 'S' WHERE fecha = ${dbfecha}";
					$this->db->query($mSQL);
				}
				
				$data2['error'] = 'N';
			}
			
		}
		
		//Envia json
		echo json_encode($data2);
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
			'width'         => 70,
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
			//'editrules'     => '{ required:true,date:true}',
			'formatter'     => "'date'",
			'sorttype'      => "'date'",
			'datefmt'       => "'d/m/Y'",
			'formoptions'   => '{ label:"Fecha", srcformat: "Y-m-d", newformat: "d-m-Y" }',
		));

		$grid->addField('vence');
		$grid->label('Vence');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 70,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true,date:true}',
			'formatter'     => "'date'",
			'sorttype'      => "'date'",
			'datefmt'       => "'d/m/Y'",
			'formoptions'   => '{ label:"Fecha", srcformat: "Y-m-d", newformat: "d-m-Y" }'
		));

		$grid->addField('cod_cli');
		$grid->label('Cliente');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('inmueble');
		$grid->label('Inmueble');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'width'         => 50,
			'editrules'     => '{ required:true }',
		));

		$grid->addField('total');
		$grid->label('Total');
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

		$grid->addField('alicuota');
		$grid->label('Alicuota');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 10 }'
		));

		$grid->addField('cuota');
		$grid->label('Cuota');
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

		$grid->addField('status');
		$grid->label('Status');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('anomes');
		$grid->label('Mes');
		$grid->params(array(
			'search'        => 'true',
			'align'         => "'center'",
			'editable'      => $editar,
			'width'         => 70,
			'edittype'      => "'text'"
		));

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:12, maxlength: 12 }',
		));

		$grid->addField('estampa');
		$grid->label('Estampa');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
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
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:5, maxlength: 5 }',
		));

		$grid->addField('transac');
		$grid->label('Transac');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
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

		$grid->setOnSelectRow('
			function(id){
				if (id){
					$(gridId2).jqGrid("setGridParam",{url:"'.site_url($this->url.'getdatait/').'/"+id+"/", page:1});
					$(gridId2).trigger("reloadGrid");
				}
			}'
		);
		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		#show/hide navigations buttons
		$grid->setAdd(    $this->datasis->sidapuede('EDREC','INCLUIR%' ));
		$grid->setEdit(   $this->datasis->sidapuede('EDREC','MODIFICA%'));
		$grid->setDelete( $this->datasis->sidapuede('EDREC','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('EDREC','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		$grid->setBarOptions("addfunc: edrecadd, editfunc: edrecedit, delfunc: edrecdel, viewfunc: edrecshow");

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

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdata()
	{
		$grid       = $this->jqdatagrid;

		// CREA EL WHERE PARA LA BUSQUEDA EN EL ENCABEZADO
		$mWHERE = $grid->geneTopWhere('edrec');

		$response   = $grid->getData('edrec', array(array()), array(), false, $mWHERE, 'id','desc' );
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setData()
	{
		$this->load->library('jqdatagrid');
		$oper    = $this->input->post('oper');
		$id      = $this->input->post('id');
		$data    = $_POST;
		$cod_cli = $data['cod_cli'];
		$check   = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo "No esta permitido agregar!!!";

		} elseif($oper == 'edit') {
			$nuevo     = $cod_cli;
			$anterior  = $this->datasis->dameval("SELECT cod_cli FROM edrec WHERE id=${id}");
			$transac   = $this->datasis->dameval("SELECT transac FROM edrec WHERE id=${id}");

			$dbcod_cli = $this->db->escape($cod_cli);
			$exist = $this->datasis->dameval("SELECT count(*) FROM scli WHERE cliente=${dbcod_cli}");
			if ( $nuevo <> $anterior && $exist == 1 ){
				$nombre  = $this->datasis->dameval("SELECT nombre FROM scli WHERE cliente=${dbcod_cli}");
				$data = array(
					'cod_cli' => $cod_cli
				);
				$this->db->where("id", $id);
				$this->db->update("edrec", $data);

				$data = array(
					'cod_cli' => $cod_cli,
					'nombre'  => $nombre
				);
				$this->db->where("transac", $transac);
				$this->db->update("smov",   $data);

				logusu('EDREC',"Cambiado el cliente Nuevo:".$nuevo." Anterior: ".$anterior." MODIFICADO");
				echo "Cliente cambiado";
			} else {
				echo "Cliente no Modificado";
			}

		} elseif($oper == 'del') {
			echo "No se puede eliminar";
		};
	}

	//******************************************************************
	// Definicion del Grid y la Forma
	//
	function defgridit( $deployed = false ){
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
			'width'         => 40,
			'align'         => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:8, maxlength: 8 }',
		));

		$grid->addField('codigo');
		$grid->label('Codigo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 60,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
		));

		$grid->addField('detalle');
		$grid->label('Detalle');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 150,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:200, maxlength: 200 }',
		));

		$grid->addField('cuota');
		$grid->label('Cuota');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => 'true',
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('total');
		$grid->label('Total');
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

		$grid->addField('alicuota');
		$grid->label('Alicuota');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 80,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 10 }'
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

		$grid->addField('id');
		$grid->label('Id');
		$grid->params(array(
			'align'         => "'center'",
			'hidden'        => 'true',
			'width'         => 40,
			'editable'      => 'false',
			'search'        => 'false'
		));

		$grid->addField('id_edrc');
		$grid->label('Id_edrc');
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

		$grid->setRowNum(100);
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

	/*******************************************************************
	* Busca la data en el Servidor por json
	*/
	function getdatait( $id = 0 )
	{
		if ($id === 0 ){
			$id = $this->datasis->dameval("SELECT MAX(id) FROM edrec");
		}
		if(empty($id)) return "";
		$numero   = $this->datasis->dameval("SELECT numero FROM edrec WHERE id=$id");
		$grid    = $this->jqdatagrid;
		$mSQL    = "SELECT * FROM editrec WHERE numero='$numero' ";
		$response   = $grid->getDataSimple($mSQL);
		$rs = $grid->jsonresult( $response);
		echo $rs;
	}

	/*******************************************************************
	* Guarda la Informacion
	*/
	function setDatait(){
		$this->load->library('jqdatagrid');
		$oper   = $this->input->post('oper');
		$id     = intval($this->input->post('id'));
		$data   = $_POST;
		$check  = 0;

		if(empty($id)) return false;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){
			echo 'Deshabilitado';
		}elseif($oper == 'edit'){

			$posibles=array('cuota');
			foreach($data as $ind=>$val){
				if(!in_array($ind,$posibles)){
					echo 'Campo no permitido ('.$ind.')';
					return false;
				}
			}

			$numero  = $this->datasis->dameval("SELECT numero FROM editrec WHERE id=${id}");
			if(empty($numero)){
				echo 'No existe el registro';
				return false;
			}

			if(isset($data['cuota'])){
				if(!is_numeric($data['cuota'])){
					echo 'Datos invalidos';
					return false;
				}else{
					$data['cuota']=floatval($data['cuota']);
					if($data['cuota'] < 0 ){
						echo 'No se pueden usar valores negativos';
						return false;
					}
				}
			}

			$this->db->where('id',       $id);
			$this->db->update('editrec', $data);

			$mSQL = 'SELECT SUM(b.cuota) FROM editrec b WHERE b.numero = "'.$numero.'"';
			$ccc = $this->datasis->dameval($mSQL);

			$mSQL = 'UPDATE edrec a SET a.cuota = '.$ccc.' WHERE a.numero="'.$numero.'"';
			$this->db->query($mSQL);

			$mSQL = 'SELECT SUM(b.total) FROM editrec b WHERE b.numero="'.$numero.'" AND b.tipo NOT IN ("FO","Z1","Z2","Z3" )';
			$ttt = $this->datasis->dameval($mSQL);

			$mSQL = 'UPDATE edrec a SET a.total = '.$ttt.' WHERE a.numero="'.$numero.'"';
			$this->db->query($mSQL);

			echo 'Renglon actualizado';

		} elseif($oper == 'del') {
			echo 'Deshabilitado';
		};

	}

	//******************************************************************
	// DataEdit
	//
	function dataedit(){
		$this->rapyd->load('dataobject','datadetails');
		$script= '
		$(function() {
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$("#vence").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});
		';

		$do = new DataObject('edrec');
		$do->rel_one_to_many('editrec','editrec','numero');
		//$do->rel_one_to_many('itpfac', 'itpfac', array('numero' => 'numa'));


		$edit = new DataDetails($this->tits, $do );

		$edit->script($script,'modify');
		$edit->script($script,'create');
		$edit->on_save_redirect=false;

		//$edit->back_url = site_url($this->url.'filteredgrid');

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
		$edit->fecha->insertValue = date('Y-m-d');

		$edit->vence = new dateonlyField('Vence','vence');
		$edit->vence->rule='chfecha';
		$edit->vence->calendar=false;
		$edit->vence->size =10;
		$edit->vence->maxlength =8;
		$edit->vence->insertValue = date('Y-m-d');

		$edit->cod_cli = new inputField('Cliente','cod_cli');
		$edit->cod_cli->rule='';
		$edit->cod_cli->size =7;
		$edit->cod_cli->maxlength =5;

		$edit->inmueble = new dropdownField('Inmueble','inmueble');
		$edit->inmueble->style='width:550px;';
		$edit->inmueble->options('SELECT a.codigo, CONCAT(a.codigo," ", a.descripcion, " ", b.nombre) descrip FROM edinmue a JOIN scli b ON a.ocupante=b.cliente ORDER BY a.codigo ');

		$edit->total = new inputField('Total','total');
		$edit->total->rule='numeric';
		$edit->total->css_class='inputnum';
		$edit->total->size =14;
		$edit->total->maxlength =12;

		$edit->alicuota = new inputField('Alicuota','alicuota');
		$edit->alicuota->rule='numeric';
		$edit->alicuota->css_class='inputnum';
		$edit->alicuota->size =14;
		$edit->alicuota->maxlength =12;

		$edit->cuota = new inputField('Cuota','cuota');
		$edit->cuota->rule='numeric';
		$edit->cuota->css_class='inputnum';
		$edit->cuota->size =14;
		$edit->cuota->maxlength =17;

		$edit->status = new dropdownField('Status','status');
		$edit->status->style='width:100px;';
		$edit->status->option('P' ,'Pendiente');
		$edit->status->option('F' ,'Facturado');

		$edit->observa = new textareaField('Observacion','observa');
		$edit->observa->rule='';
		$edit->observa->cols = 40;
		$edit->observa->rows = 2;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));
		$edit->estampa = new autoUpdateField('estampa' ,date('Ymd'), date('Ymd'));
		$edit->hora    = new autoUpdateField('hora',date('H:i:s'), date('H:i:s'));

		//**************************************************************
		// Detalle

		$edit->tipo = new dropdownField('Tipo','tipo_<#i#>');
		$edit->tipo->style='width:120px;';
		$edit->tipo->options('SELECT depto, CONCAT(depto," ", descrip) descrip FROM dpto WHERE tipo="G" AND depto <> "GP" UNION ALL SELECT codbanc, CONCAT(codbanc," ",banco) banco FROM banc WHERE tbanco="FO" AND activo="S"');
		$edit->tipo->db_name   = 'tipo';
		$edit->tipo->rel_id    = 'editrec';

		$edit->codigo = new inputField('Codigo','codigo_<#i#>');
		$edit->codigo->size     = 7;
		$edit->codigo->rule      = 'required';
		$edit->codigo->db_name   = 'codigo';
		$edit->codigo->rel_id    = 'editrec';

		$edit->detalle = new inputField('Detalle','detalle_<#i#>');
		$edit->detalle->rule      =  '';
		$edit->detalle->size      =  35;
		$edit->detalle->maxlength = 200;
		$edit->detalle->db_name   = 'detalle';
		$edit->detalle->rel_id    = 'editrec';

		$edit->totald = new inputField('Total','total_<#i#>');
		$edit->totald->rule       = 'numeric';
		$edit->totald->css_class  = 'inputnum';
		$edit->totald->size       = 12;
		$edit->totald->maxlength  = 12;
		$edit->totald->db_name    = 'total';
		$edit->totald->rel_id     = 'editrec';
		$edit->totald->onkeyup='cuotatot(<#i#>)';

		$edit->alicuotad = new inputField('Alicuota','alicuota_<#i#>');
		$edit->alicuotad->rule        = 'numeric';
		$edit->alicuotad->css_class   = 'inputnum';
		$edit->alicuotad->size        = 12;
		$edit->alicuotad->insertValue = 1;
		$edit->alicuotad->maxlength   = 12;
		$edit->alicuotad->db_name     = 'alicuota';
		$edit->alicuotad->rel_id      = 'editrec';
		$edit->alicuotad->onkeyup='cuotatot(<#i#>)';

		$edit->cuotad = new inputField('Cuota','cuota_<#i#>');
		$edit->cuotad->rule      = 'numeric';
		$edit->cuotad->css_class = 'inputnum';
		$edit->cuotad->size      = 10;
		$edit->cuotad->maxlength = 12;
		$edit->cuotad->db_name   = 'cuota';
		$edit->cuotad->rel_id    = 'editrec';

		//**************************************************************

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
			$this->load->view('view_edrec', $conten);
		}
	}

	function _pre_insert($do){
		$numero=$this->datasis->fprox_numero('nedrec');
		$do->set('numero', $numero);
		$do->set('origen', 'M');
		$inmueble = $this->db->escape($do->get('inmueble'));
		$cod_cli = $this->datasis->dameval('SELECT ocupante FROM edinmue WHERE codigo='.$inmueble);
		$do->set('cod_cli', $cod_cli);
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
		$numero  = $this->db->escape($do->get('numero'));
		$usuario = $this->db->escape($this->session->userdata('usuario'));
		$mSQL = 'UPDATE editrec SET estampa=curdate(), hora=curtime(), usuario='.$usuario.', id_edrc='.$primary.' WHERE numero='.$numero;
		$this->db->query($mSQL);
		logusu('edrec',"Recibo ".$do->get('numero'));
		return true;
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		$numero  = $this->db->escape($do->get('numero'));
		$usuario = $this->db->escape($this->session->userdata('usuario'));
		$mSQL = 'UPDATE editrec SET estampa=curdate(), hora=curtime(), usuario='.$usuario.', id_edrc='.$primary.' WHERE numero='.$numero;
		logusu('edrec',"Modifico $this->tits $primary ");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Elimino $this->tits $primary ");
	}

	//******************************************************************
	// Eliminar Recibos de Cobro
	//
	function borrarec( $anomes = 0){
		if ( $anomes == 0 ) $anomes = $this->input->post('anomes');
		if ( $anomes <= 0  ) {
			echo 'Error en la Fecha ('.$anomes.')';
			return false;
		}
		$dbanomes = $this->db->escape($anomes);

		//Busca si ya se facturaron
		$mSQL = "SELECT COUNT(*) AS v FROM edrec WHERE anomes=".$dbanomes;
		if ( $this->datasis->dameval($mSQL) > 0 ){
			$mSQL = "DELETE FROM edrec WHERE anomes=".$dbanomes;
			$this->db->query($mSQL);
			echo "Recibos Eliminados";
			return true;
		}
	}

	//******************************************************************
	// Genera Recibos de Cobro
	//
	function generec( $anomes = 0){
		if($anomes == 0) $anomes = $this->input->post('anomes');
		if($anomes <= 0){
			echo 'N Error en la Fecha ('.$anomes.')';
			return false;
		}
		$dbanomes = $this->db->escape($anomes);
		$user     = $this->db->escape($this->session->userdata('usuario'));
		$mensaje  = $this->input->post('mensaje');
		$fecha    = human_to_dbdate($this->input->post('fecha'));
		$fecha    = substr($fecha,0,10);

		//Busca si ya se facturaron
		$mSQL = "SELECT COUNT(*) AS v FROM edrec WHERE anomes=".$dbanomes;
		$cana = $this->datasis->dameval($mSQL);
		$cana = intval($cana);
		if($cana > 0){
			echo 'Fecha ya Generada';
			return false;
		}

		$tasa = $this->datasis->traevalor('CONDOADM','COMISION DE GASTOS ADMINISTRATIVOS');
		if($tasa == '') $tasa = 10;

		// Calculas las alicuotas por tipo
		$mSQL = "
		SELECT aplicacion indice, SUM(alicuota) valor FROM (
			SELECT a.aplicacion,
				(SELECT bb.alicuota FROM edalicuota bb WHERE a.id=bb.inmueble AND EXTRACT(YEAR_MONTH FROM bb.fecha)<=${dbanomes} ORDER BY bb.fecha DESC LIMIT 1 ) alicuota
			FROM edinmue a WHERE a.status != 'O' ) aa
		WHERE aa.aplicacion IS NOT NULL AND aa.aplicacion NOT IN ('CO','')";
		$query = $this->db->query($mSQL);

		$malit = array();
		$malit['CO'] = 0;
		$malit['NC'] = 0;
		if ($query->num_rows() > 0){
			foreach ( $query->result() as $row ) {
				$malit[$row->indice] = $row->valor;
				$malit['CO'] = $malit['CO'] + $row->valor;
			}
		}

		// GRUPO DE INMUEBLES
		$GRUIN    = array();
		$GRUIN[0] = 0;
		$mSQL = "SELECT id indice FROM edgrupo";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){ $GRUIN[$row->indice] = 0; }
		}

		// GRUPO DE GASTOS
		$GRUPO = array();
		$mSQL = "SELECT grupo indice FROM grga";
		$query = $this->db->query($mSQL);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){ $GRUPO[$row->indice] = 0; }
		}
		$GRUPOORG = $GRUPO;

		//Genera los recibos
		$mSQL = "
			SELECT '000001' numero, CURDATE() fecha, CURDATE() + INTERVAL 5 DAY vence, cliente cod_cli, inmueble, total, alicuota, cuota, 'P' status, 'Recibo' observa, ".$user." usuario, CURDATE() estampa, CURTIME() hora, 0 transac, 0 id, grupo, area, depto, 'N' agrupado
			FROM (
				SELECT d.id, a.aplicacion, d.codigo inmueble, b.codigo, b.descrip, SUM(a.total*if(a.origen='G',1,-1)) total, mm.alicuota, ROUND(mm.alicuota*sum(a.total*if(a.origen='G',1,-1))/100,2) cuota, e.cliente, e.nombre, a.detalle, f.descrip aplidesc, b.grupo, d.area, d.aplicacion depto
				FROM edgasto   a
				JOIN mgas      b ON a.partida = b.id
				JOIN edinmue   d ON d.status != 'O'
				JOIN scli e ON IF(d.ocupante='' OR d.ocupante IS NULL, d.propietario,d.ocupante) = e.cliente
				JOIN dpto f ON a.aplicacion=f.depto
				JOIN (
					SELECT aa.id,  aa.codigo, (SELECT bb.alicuota FROM edalicuota bb
					WHERE aa.id=bb.inmueble AND EXTRACT(YEAR_MONTH FROM bb.fecha)<=${dbanomes} ORDER BY bb.fecha DESC LIMIT 1 ) alicuota
					FROM edinmue aa WHERE aa.status != 'O') mm ON d.id = mm.id
				WHERE e.grupo <> '91' AND EXTRACT(YEAR_MONTH FROM a.causado)=${dbanomes}
			GROUP BY d.codigo ) aa
			HAVING alicuota > 0
			UNION ALL
			SELECT '000001' numero, CURDATE() fecha, CURDATE() + INTERVAL 5 DAY vence, cliente cod_cli, inmueble, total, SUM(alicuota) alicuota, SUM(cuota) cuota, 'P' status, 'Recibo' observa, ".$user." usuario, CURDATE() estampa, CURTIME() hora, 0 transac, 0 id, grupo, area, depto, 'S' agrupado
			FROM (
				SELECT d.id, a.aplicacion, d.codigo inmueble, b.codigo, b.descrip, sum(a.total*if(a.origen='G',1,-1)) total, mm.alicuota, ROUND(mm.alicuota*sum(a.total*if(a.origen='G',1,-1))/100,2) cuota, e.cliente, e.nombre, a.detalle, f.descrip aplidesc, b.grupo, d.area, d.aplicacion depto
				FROM edgasto   a
				JOIN mgas      b ON a.partida = b.id
				JOIN edinmue   d ON d.status != 'O'
				JOIN scli e ON IF(d.ocupante='' OR d.ocupante IS NULL, d.propietario,d.ocupante) = e.cliente
				JOIN dpto f ON a.aplicacion=f.depto
				JOIN (
					SELECT aa.id,  aa.codigo, (SELECT bb.alicuota FROM edalicuota bb
					WHERE aa.id=bb.inmueble AND EXTRACT(YEAR_MONTH FROM bb.fecha)<=${dbanomes} ORDER BY bb.fecha DESC LIMIT 1 ) alicuota
					FROM edinmue aa WHERE aa.status != 'O') mm ON d.id = mm.id
				WHERE e.grupo = '91' AND EXTRACT(YEAR_MONTH FROM a.causado)=${dbanomes}
			GROUP BY d.codigo ) aa
			GROUP BY cod_cli
			HAVING alicuota > 0";
		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			$cua = 0;
			foreach( $query->result() as  $row ) {
				$numero = $this->datasis->fprox_numero('nedrec');
				//$fecha  = date('Ymd');
				$inmueble = $this->db->escape($row->inmueble);
				$AREA = $row->area;

				$data = array();
				$data['numero']   = $numero;
				$data['fecha']    = $fecha;
				$data['vence']    = date('Ymd',mktime(0,0,0, date('m'), date('d')+5,date('Y') ));
				$data['cod_cli']  = $row->cod_cli;
				$data['inmueble'] = $row->inmueble;
				$data['total']    = $row->total;
				$data['alicuota'] = $row->alicuota;
				$data['cuota']    = $row->cuota;
				$data['status']   = 'P';
				$data['observa']  = $mensaje;
				$data['usuario']  = $this->session->userdata('usuario');
				$data['estampa']  = date('Ymd');
				$data['hora']     = date('h:m:s');
				$data['anomes']   = $anomes;
				$this->db->insert('edrec',$data);
				$id = $this->db->insert_id();
				$cua += 1;

				// Agrega el detalle
				if($row->agrupado == 'N'){
				$mSQL = "
					SELECT '000001' numero, tipo, origen, codigo, detalle, total, alicuota, cuota, curdate() fecha, ${user} usuario, curdate() estampa, curtime() hora, 0 transac, 0 id, 0 id_edrc, grupo, asignado
					FROM (
						SELECT d.id, a.aplicacion tipo, a.origen, d.codigo inmueble, b.codigo, b.descrip, SUM(a.total*if(a.origen='G',1,-1)) total, mm.alicuota, ROUND(mm.alicuota*SUM(a.total*if(a.origen='G',1,-1))/100,2) cuota, e.cliente, e.nombre, a.detalle, f.descrip aplidesc, b.grupo, a.inmueble asignado
						FROM edgasto a
						JOIN mgas    b ON a.partida = b.id
						JOIN edinmue d ON d.status != 'O'
						JOIN scli    e ON IF(d.ocupante='' OR d.ocupante IS NULL, d.propietario,d.ocupante) = e.cliente
						JOIN dpto f ON a.aplicacion=f.depto
						JOIN (
							SELECT aa.id,  aa.codigo, (SELECT bb.alicuota FROM edalicuota bb
							WHERE aa.id=bb.inmueble AND EXTRACT(YEAR_MONTH FROM bb.fecha)<=${anomes} ORDER BY bb.fecha DESC LIMIT 1 ) alicuota
							FROM edinmue aa WHERE aa.status != 'O') mm ON d.id = mm.id
						WHERE EXTRACT(YEAR_MONTH FROM a.causado)=${anomes} AND d.codigo = ${inmueble} AND
						(
							a.aplicacion='CO'
							OR (a.aplicacion = d.aplicacion AND (a.inmueble='' OR a.inmueble IS  NULL) )
							OR d.codigo = a.inmueble
						)
					GROUP BY a.origen, a.aplicacion, d.codigo, a.partida ) aa
					HAVING codigo<>'COMADM'
					UNION ALL
					SELECT '000002' numero, c.departa tipo, 'G' origen, c.codigo, c.descrip,
					(SELECT sum(monto) FROM edgasmed WHERE EXTRACT(YEAR_MONTH FROM edgasmed.fecha) = ${anomes} AND edgasmed.gasto=c.id) total,
					a.lectura alicuota, a.monto cuota,
					CURDATE() fecha, ${user} usuario, CURDATE() estampa, CURTIME() hora, 0 transac, 0 id, 0 id_edrc, 'XXXX' grupo, '' asignado
					FROM edgasmed a
					JOIN edinmue  b ON a.inmueble = b.id AND b.status != 'O'
					JOIN gitser   c ON a.gasto    = c.id
					WHERE a.status = 'P' AND a.monto>0 AND b.codigo=${inmueble} AND EXTRACT(YEAR_MONTH FROM a.fecha) = ${anomes}";
					//memowrite($mSQL,'Recibos sin Agrupar');
					//print_r($mSQL);die();
				}else{
/*
					$mSQL = "
					SELECT '000001' numero, tipo, origen, codigo, detalle, total, alicuota, cuota, curdate() fecha, ".$user." usuario, curdate() estampa, curtime() hora, 0 transac, 0 id, 0 id_edrc, grupo, asignado
					FROM (
						SELECT d.id, a.aplicacion tipo, a.origen, d.codigo inmueble, b.codigo, b.descrip, sum(a.total*if(a.origen='G',1,-1)) total, mm.alicuota, ROUND(mm.alicuota*sum(a.total*if(a.origen='G',1,-1))/100,2) cuota, e.cliente, e.nombre, a.detalle, f.descrip aplidesc, b.grupo, a.inmueble asignado
						FROM edgasto a
						JOIN mgas    b ON a.partida = b.id
						JOIN edinmue d ON d.status != 'O'
						JOIN scli    e ON IF(d.ocupante='' OR d.ocupante IS NULL, d.propietario,d.ocupante) = e.cliente
						JOIN dpto f ON a.aplicacion=f.depto
						JOIN (
							SELECT aa.id,  aa.codigo, (SELECT bb.alicuota FROM edalicuota bb
							WHERE aa.id=bb.inmueble AND EXTRACT(YEAR_MONTH FROM bb.fecha)<=${anomes}
							ORDER BY bb.fecha DESC LIMIT 1 ) alicuota
							FROM edinmue aa
							WHERE aa.status != 'O'
						) mm ON d.id = mm.id
					WHERE EXTRACT(YEAR_MONTH FROM a.causado)=${anomes}
					AND e.grupo = '91'
					AND (
						a.aplicacion='CO'
						OR (a.aplicacion = d.aplicacion AND (a.inmueble='' OR a.inmueble IS  NULL) )
						OR d.codigo = a.inmueble
					)
					GROUP BY a.origen, a.aplicacion, e.cliente, a.partida ) aa
					HAVING codigo<>'COMADM'
					UNION ALL
					SELECT '000002' numero, c.departa tipo, 'G' origen, c.codigo, c.descrip,
					(SELECT sum(monto) FROM edgasmed WHERE EXTRACT(YEAR_MONTH FROM edgasmed.fecha) = ${anomes} AND edgasmed.gasto=c.id) total,
					a.lectura alicuota, a.monto cuota,
					curdate() fecha, ".$user." usuario, curdate() estampa, curtime() hora, 0 transac, 0 id, 0 id_edrc, 'XXXX' grupo, '' asignado
					FROM edgasmed a
					JOIN edinmue  b ON a.inmueble = b.id AND b.status != 'O'
					JOIN gitser   c ON a.gasto    = c.id
					JOIN scli    e ON IF(b.ocupante='' OR b.ocupante IS NULL, b.propietario,b.ocupante) = e.cliente
					WHERE a.status = 'P'
					AND e.grupo = '91'
					AND a.monto>0
					AND EXTRACT(YEAR_MONTH FROM a.fecha) = ${anomes}
					";
*/
					$this->db->query("DROP TEMPORARY TABLE IF EXISTS ITRECPAR");

					// CREA TABLA TEMPORAL ITRECPAR
					$mSQL = "
					CREATE TEMPORARY TABLE ITRECPAR
					SELECT '000001' numero, tipo, origen, codigo, detalle, total, alicuota, cuota, CURDATE() fecha, ${user} usuario, CURDATE() estampa, CURTIME() hora, 0 transac, 0 id, 0 id_edrc, grupo, cliente, asignado
					FROM (
						SELECT d.id, a.aplicacion tipo, a.origen, d.codigo inmueble, b.codigo, b.descrip, SUM(a.total*if(a.origen='G',1,-1)) total, mm.alicuota, ROUND(mm.alicuota*sum(a.total*if(a.origen='G',1,-1))/100,2) cuota, e.cliente, e.nombre, a.detalle, f.descrip aplidesc, b.grupo, a.inmueble asignado
						FROM edgasto a
						JOIN mgas    b ON a.partida = b.id
						JOIN edinmue d ON d.status != 'O'
						LEFT JOIN scli    e ON IF(d.ocupante='' OR d.ocupante IS NULL, d.propietario,d.ocupante) = e.cliente
						JOIN dpto f ON a.aplicacion=f.depto
						JOIN (
							SELECT aa.id,  aa.codigo, (SELECT bb.alicuota FROM edalicuota bb
							WHERE aa.id=bb.inmueble AND EXTRACT(YEAR_MONTH FROM bb.fecha)<=${anomes} ORDER BY bb.fecha DESC LIMIT 1 ) alicuota
							FROM edinmue aa WHERE aa.status != 'O') mm ON d.id = mm.id
						WHERE EXTRACT(YEAR_MONTH FROM a.causado)=${anomes}
						AND e.grupo = '91'
						AND (
							a.aplicacion='CO'
							OR (a.aplicacion = d.aplicacion AND (a.inmueble='' OR a.inmueble IS  NULL) )
							OR d.codigo = a.inmueble
						)
					GROUP BY a.origen, a.aplicacion, d.codigo, a.partida ) aa
					HAVING codigo<>'COMADM' AND alicuota IS NOT NULL
					UNION ALL
					SELECT '000002' numero, c.departa tipo, 'G' origen, c.codigo, c.descrip,
					(SELECT SUM(monto) FROM edgasmed WHERE EXTRACT(YEAR_MONTH FROM edgasmed.fecha) = ${anomes} AND edgasmed.gasto=c.id) total,
					a.lectura alicuota, a.monto cuota,
					CURDATE() fecha, ${user} usuario, CURDATE() estampa, CURTIME() hora, 0 transac, 0 id, 0 id_edrc, 'XXXX' grupo, e.cliente, '' asignado
					FROM edgasmed   a
					JOIN edinmue    b ON a.inmueble = b.id AND b.status != 'O'
					JOIN gitser     c ON a.gasto    = c.id
					LEFT JOIN scli  e ON IF(b.ocupante='' OR b.ocupante IS NULL, b.propietario,b.ocupante) = e.cliente
					WHERE a.status = 'P' AND a.monto>0
					AND e.grupo='91'
					AND EXTRACT(YEAR_MONTH FROM a.fecha) = ${anomes}
					HAVING alicuota IS NOT NULL";
					$this->db->query($mSQL);
					//if( !empty($mSQL)) memowrite($mSQL,'Recibos Agrupados');
					//print_r($mSQL);die();
					$this->db->query("DELETE FROM ITRECPAR WHERE cuota IS NULL ");

					$mSQL = "
					SELECT numero, tipo, origen, codigo, detalle, total, alicuota, SUM(cuota) cuota, CURDATE() fecha,  usuario, estampa, hora, 0 transac, 0 id, 0 id_edrc, grupo, cliente, asignado
					FROM ITRECPAR
					GROUP BY cliente, codigo";
				}


				// Reinicia Contadores
				$GRUPO     = $GRUPOORG;
				$ingresos  = 0;
				$tingresos = 0;
				$monto     = 0;
				$query1    = $this->db->query($mSQL);
				foreach( $query1->result() as  $row1 ) {
					$data1 = array();
					$data1['numero']   = $numero;
					$data1['tipo']     = $row1->tipo;
					$data1['codigo']   = $row1->codigo;
					$data1['detalle']  = $row1->detalle;
					$data1['total']    = $row1->total;
					$data1['alicuota'] = $row1->alicuota;
					$data1['origen']   = $row1->origen;
					$data1['cuota']    = $row1->cuota;

					if($row1->origen == 'G'){
						if($row1->tipo == 'CO'){
							$data1['cuota'] = $row1->cuota;
						}else{
							if($row1->numero == '000002'){
								$data1['cuota'] = $row1->cuota;
							}else{
								if($malit[$row1->tipo] <> 0)
									$data1['cuota'] = round($row1->total*($row1->alicuota/$malit[$row1->tipo]),2);
								else
									memowrite("malit = ".$row1->tipo, $row1->tipo);
							}
						}
					}elseif($row1->origen == 'P'){
							$data1['cuota'] = $row1->cuota;
							$data1['codigo']  = 'NCP001';
							$data1['detalle'] = 'NOTAS DE CREDITO DE PROVEEDORES';
					}else{
						$ingresos  += $row1->cuota;
						$tingresos += $row1->total;
						continue;
					}

					if($row1->asignado <> '') $data1['cuota'] = $row1->total;

					$data1['fecha']    = $row1->fecha;
					$data1['usuario']  = $this->session->userdata('usuario');
					$data1['estampa']  = date('Ymd');
					$data1['hora']     = date('h:m:s');
					$data1['id_edrc']  = $id;
					$this->db->insert('editrec',$data1);
					$monto = $monto + $data1['cuota'];
					if($row1->grupo <> 'XXXX'){
						$GRUPO[$row1->grupo] = $GRUPO[$row1->grupo]+$data1['cuota'];
					}

					// GRUPO DE INMUEBLES
					$mSQL = '
					SELECT a.grupo
					FROM editgrupo  a JOIN edinmue b ON a.inmueble = b.id
					WHERE b.codigo = '.$this->db->escape($row->inmueble);

					$qgrin = $this->db->query($mSQL);
					foreach($qgrin->result() as  $row7){
						$GRUIN[$row7->grupo] += $monto;
					}
				}
				$data1 = array();
				$data1['numero']   = $numero;
				$data1['tipo']     = 'Z1';
				$data1['codigo']   = 'COMADM';
				$data1['detalle']  = 'COMISION POR SERVICIOS ADMINISTRATIVOS';
				$data1['total']    = $monto;
				$data1['alicuota'] = 0;
				$data1['cuota']    = round($monto*$tasa/100,2);
				$data1['fecha']    = $fecha;
				$data1['usuario']  = $this->session->userdata('usuario');
				$data1['estampa']  = date('Ymd');
				$data1['hora']     = date('h:m:s');
				$data1['id_edrc']  = $id;
				$this->db->insert('editrec',$data1);
				$monto = $monto + $data1['cuota'];

				// Agrega los Fondos
				$mSQL = "SELECT codbanc, banco, formula, depto, id FROM banc WHERE tbanco = 'FO' AND activo='S'";
				$query1 = $this->db->query($mSQL);
				$UT     = $this->datasis->utri($anomes.'01');
				foreach($query1->result() as  $row2){
					memowrite('$cuota='.$row2->formula.' GR='.$GRUPO['0000'], $row2->codbanc );
					if($row2->depto != 'CO'){
						if($row->depto != $row2->depto){
							continue;
						}
					}
					$cuota = 0;
					if(trim($row2->formula) != '')
						eval('$cuota='.$row2->formula.';');

					if($cuota <> 0){
						$data1 = array();
						$data1['numero']   = $numero;
						$data1['tipo']     = 'FO';
						$data1['codigo']   = $row2->codbanc;
						$data1['detalle']  = $row2->banco;
						$data1['total']    = $monto;
						$data1['alicuota'] = 0;
						$data1['cuota']    = round($cuota,2);
						$data1['fecha']    = $fecha;
						$data1['usuario']  = $this->session->userdata('usuario');
						$data1['estampa']  = date('Ymd');
						$data1['hora']     = date('h:m:s');
						$data1['id_edrc']  = $id;
						$this->db->insert('editrec',$data1);
					}
				}
				// OTROS INGRESOS
				if($ingresos <> 0){
					$data1 = array();
					$data1['numero']   = $numero;
					$data1['tipo']     = 'IN';
					$data1['codigo']   = 'IPC001';
					$data1['detalle']  = 'INGRESOS PROPIOS';
					$data1['total']    = $tingresos;
					$data1['alicuota'] = 0;
					$data1['cuota']    = $ingresos;
					$data1['fecha']    = $fecha;
					$data1['usuario']  = $this->session->userdata('usuario');
					$data1['estampa']  = date('Ymd');
					$data1['hora']     = date('h:m:s');
					$data1['id_edrc']  = $id;
					$this->db->insert('editrec',$data1);
					$monto = $monto + $data1['cuota'];
				}
			}

			$mSQL = 'UPDATE edrec a SET a.cuota = (SELECT SUM(b.cuota) FROM editrec b WHERE a.numero = b.numero)';
			$this->db->query($mSQL);

			echo 'Se generaron '.$cua.' recibos';
		}else{
			echo 'No hay registros de gastos para esa fecha';
		}
	}

	//******************************************************************
	//
	//
	function gruin( $inmueble, $grupo ){
		$mSQL  = "SELECT id FROM edinmue WHERE codigo=".$this->db->escape($inmueble);
		$inmue = $this->datasis->dameval($mSQL);
		$mSQL  = "SELECT count(*) FROM editgrupo WHERE grupo=${grupo} AND inmueble=${inmue} ";
		$si    = $this->datasis->dameval($mSQL);
		if ( $si == 0)
			return 0;
		else
			return 1;
	}

	//******************************************************************
	// Reversa Recibos de Cobro
	//
	function elirec(){
		// Busca la fecha ultima factura
		$fecha   = $this->datasis->dameval('SELECT max(fecha) FROM edrec');
		$anomes  = $this->datasis->dameval('SELECT max(anomes) FROM edrec');
		$transac = $this->datasis->dameval('SELECT transac FROM edrec WHERE fecha="'.$fecha.'" AND anomes="'.$anomes.'"');

		if ( $transac > 0 ) {
			echo "No hay recibos que se puedan reversar";
		} else {
			$mSQL = 'DELETE FROM edrec WHERE fecha="'.$fecha.'" AND anomes="'.$anomes.'"';
			$this->db->query($mSQL);
			$mSQL = 'DELETE editrec FROM editrec LEFT JOIN edrec ON editrec.numero=edrec.numero WHERE edrec.id IS NULL';
			$this->db->query($mSQL);
			$numero = $this->datasis->dameval('SELECT MAX(numero) FROM edrec');
			$this->db->query('TRUNCATE TABLE nedrec');
			if ( $numero )
				$this->db->query('INSERT INTO nedrec (numero, usuario) VALUES ('.$numero.', "'.$this->secu->usuario().'" )');
			echo "Ultimos recibos reversados";
		}
	}

	//******************************************************************
	// Genera Recibos de Cobro
	//
	function genecobro( $anomes = 0){
		if ( $anomes == 0 ) $anomes = $this->input->post('anomes');
		if ( $anomes <= 0  ) {
			echo 'Error en la fecha ('.$anomes.')';
			return false;
		}
		$dbanomes = $this->db->escape($anomes);

		//Genera los recibos
		$mSQL = "SELECT
				a.cod_cli, b.nombre, 'ND' tipo_doc, CONCAT('RC',MID(a.numero,3,6)) numero,
				a.fecha, a.cuota monto, 0 impuesto, 0 abonos, a.vence, 'RC' tipo_ref,
				a.numero num_ref, 'RECIBO DE CONDOMINIO ${anomes}' observa1, a.id,
				CONCAT('CORRESPONDIENTE AL MES ',MID(a.anomes,5,2),'-',MID(a.anomes,1,4)) observa2,
				a.usuario,a.estampa, a.hora,a.transac, 'NOCON' codigo, 0 montasa, 0 monredu,
				0 monadic, 0 tasa, 0 reducida, 0 sobretasa, 0 exento, c.id AS smovid
			FROM edrec AS a
			JOIN scli  AS b ON a.cod_cli=b.cliente
			LEFT JOIN smov  AS c ON c.transac=a.transac AND c.cod_cli=a.cod_cli AND c.tipo_doc='ND' AND c.fecha=a.fecha
			WHERE
				a.status = 'P' AND
				( a.anomes <= ${dbanomes} OR a.anomes IS NULL)";

		$query = $this->db->query($mSQL);
		if ($query->num_rows() > 0){
			foreach( $query->result() as  $row ) {

				$data = array();
				$data['cod_cli']   = $row->cod_cli;
				$data['nombre']    = $row->nombre;
				$data['tipo_doc']  = $row->tipo_doc;
				$data['numero']    = $row->numero;
				$data['fecha']     = $row->fecha;
				$data['monto']     = $row->monto;
				$data['impuesto']  = $row->impuesto;
				$data['vence']     = $row->vence;
				$data['tipo_ref']  = $row->tipo_ref;
				$data['num_ref']   = $row->num_ref;
				$data['observa1']  = $row->observa1;
				$data['observa2']  = $row->observa2;
				$data['usuario']   = $row->usuario;
				$data['estampa']   = date('h:m:s');
				$data['hora']      = date('h:m:s');
				$data['codigo']    = $row->codigo;
				$data['montasa']   = $row->montasa;
				$data['monredu']   = $row->monredu;
				$data['monadic']   = $row->monadic;
				$data['tasa']      = $row->tasa;
				$data['reducida']  = $row->reducida;
				$data['sobretasa'] = $row->sobretasa;
				$data['exento']    = $row->exento;

				if(empty($row->smovid)){
					$transac   = $this->datasis->fprox_numero('ntransa');
					$data['transac']   = $transac;
					$data['abonos']    = $row->abonos;

					$this->db->insert('smov',$data);

				}else{
					$transac   = $row->transac;

					$this->db->where('id', $row->smovid);
					$this->db->update('smov',$data);
				}

				// Actualiza edrec
				$data = array();
				$data['transac'] = $transac;
				$data['status']  = 'F';
				$this->db->where('id', $row->id);
				$this->db->update('edrec',$data);

			}
			echo 'Si se Guardaron';
		}
	}

	function instalar(){
		//Para envio de recibos a sistema paralelo
		$this->datasis->traevalor('DBEDREC2','Nombre de la BD para envio de recibos a sistema paralelo');
		
		if (!$this->db->table_exists('smovedrec')) {
			$mSQL = "
				CREATE TABLE `smovedrec` (
					`cod_cli` CHAR(5) NOT NULL COLLATE 'latin1_swedish_ci',
					`nombre` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`dire1` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`dire2` VARCHAR(40) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`tipo_doc` CHAR(2) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
					`numero` VARCHAR(8) NOT NULL DEFAULT '' COLLATE 'latin1_swedish_ci',
					`fecha` DATE NOT NULL DEFAULT '0000-00-00',
					`monto` DECIMAL(17,2) NULL DEFAULT NULL,
					`impuesto` DECIMAL(17,2) NOT NULL DEFAULT '0.00',
					`abonos` DECIMAL(17,2) NOT NULL DEFAULT '0.00',
					`vence` DATE NULL DEFAULT NULL,
					`tipo_ref` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`num_ref` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`observa1` VARCHAR(200) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`observa2` VARCHAR(200) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`servicio` DECIMAL(17,2) NULL DEFAULT NULL,
					`banco` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`tipo_op` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`fecha_op` DATE NULL DEFAULT NULL,
					`num_op` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`ppago` DECIMAL(17,2) NULL DEFAULT NULL,
					`reten` DECIMAL(17,2) NULL DEFAULT NULL,
					`codigo` VARCHAR(6) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`descrip` VARCHAR(30) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`control` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`usuario` VARCHAR(12) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`estampa` DATE NULL DEFAULT NULL,
					`hora` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`transac` VARCHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`origen` CHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`cambio` DECIMAL(17,2) NULL DEFAULT NULL,
					`mora` DECIMAL(17,2) NULL DEFAULT NULL,
					`reteiva` DECIMAL(18,2) NOT NULL DEFAULT '0.00',
					`vendedor` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`nfiscal` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`montasa` DECIMAL(17,2) NULL DEFAULT NULL,
					`monredu` DECIMAL(17,2) NULL DEFAULT NULL,
					`monadic` DECIMAL(17,2) NULL DEFAULT NULL,
					`tasa` DECIMAL(17,2) NULL DEFAULT NULL,
					`reducida` DECIMAL(17,2) NULL DEFAULT NULL,
					`sobretasa` DECIMAL(17,2) NULL DEFAULT NULL,
					`exento` DECIMAL(17,2) NULL DEFAULT NULL,
					`fecdoc` DATE NULL DEFAULT NULL,
					`nroriva` VARCHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`sclisucu` INT(11) NULL DEFAULT NULL,
					`emiriva` DATE NULL DEFAULT NULL,
					`codcp` VARCHAR(5) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`depto` CHAR(3) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`sucursal` VARCHAR(2) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`maqfiscal` CHAR(20) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`ningreso` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`ncredito` CHAR(8) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`nroex` CHAR(15) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`rcobro` INT(11) NULL DEFAULT NULL,
					`id` INT(11) NOT NULL AUTO_INCREMENT,
					`reduiva` DECIMAL(10,2) NULL DEFAULT '0.00',
					`rebamonto` DECIMAL(17,2) NULL DEFAULT '0.00',
					`nromanual` VARCHAR(50) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
					`moneref` CHAR(3) NULL DEFAULT 'VES' COLLATE 'latin1_swedish_ci',
					`dolar` DECIMAL(18,4) NULL DEFAULT '0.0000',
					`dolarcambio` DECIMAL(18,4) NULL DEFAULT '0.0000',
					PRIMARY KEY (`id`) USING BTREE,
					UNIQUE INDEX `unic` (`cod_cli`, `tipo_doc`, `numero`, `fecha`) USING BTREE,
					INDEX `transaccion` (`transac`) USING BTREE,
					INDEX `numero` (`tipo_doc`, `numero`) USING BTREE
				)
				COLLATE='latin1_swedish_ci'
				ENGINE=MyISAM
			";
			
			$this->db->query($mSQL);
		}
		
		
		if (!$this->db->table_exists('edrec')) {
			$mSQL="
			CREATE TABLE edrec (
				numero    VARCHAR(8) NOT NULL DEFAULT '',
				fecha     DATE NOT NULL  DEFAULT '0000-00-00',
				vence     DATE           DEFAULT NULL,
				cod_cli   VARCHAR(5)     DEFAULT NULL,
				inmueble  INT(11)        DEFAULT NULL,
				total     DECIMAL(12,2)  DEFAULT NULL,
				alicuota  DECIMAL(12,10) DEFAULT NULL,
				cuota     DECIMAL(17,2)  DEFAULT NULL,
				status    CHAR(1)        DEFAULT NULL,
				observa   TEXT,
				origen    CHAR(1)        DEFAULT 'A' COMMENT 'Origen',
				usuario   VARCHAR(12)    DEFAULT NULL,
				estampa   DATE           DEFAULT NULL,
				hora      VARCHAR(5)     DEFAULT NULL,
				transac   VARCHAR(8)     DEFAULT NULL,
				id        INT(11) NOT NULL AUTO_INCREMENT,
			  PRIMARY KEY (id),
			  UNIQUE KEY numero (numero),
			  KEY fecha (fecha),
			  KEY cliente (cod_cli)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}
		$campos=$this->db->list_fields('edrec');
		if(!in_array('origen',  $campos)) $this->db->query("ALTER TABLE edrec ADD COLUMN origen   CHAR(1) NULL DEFAULT 'A' COMMENT 'Origen' AFTER observa");
		if(!in_array('paralelo',$campos)) $this->db->query("ALTER TABLE edrec ADD COLUMN paralelo CHAR(1) NULL DEFAULT 'N' COMMENT '(N/S)Paso a paralelo'");


		if (!$this->db->table_exists('editrec')) {
			$mSQL="
			CREATE TABLE editrec (
				numero   VARCHAR(8)     DEFAULT NULL,
				tipo     VARCHAR(8)     DEFAULT NULL,
				codigo   VARCHAR(15)    DEFAULT NULL,
				detalle  VARCHAR(200)   DEFAULT NULL,
				total    DECIMAL(12,2)  DEFAULT NULL,
				alicuota DECIMAL(12,10) DEFAULT NULL,
				cuota    DECIMAL(12,2)  DEFAULT NULL,
				fecha    DATE           DEFAULT NULL,
				origen    CHAR(1)        DEFAULT 'A' COMMENT 'Origen',
				usuario  VARCHAR(12)    DEFAULT NULL,
				estampa  DATE           DEFAULT NULL,
				hora     VARCHAR(5)     DEFAULT NULL,
				transac  VARCHAR(8)     DEFAULT NULL,
				id       INT(11)        unsigned NOT NULL AUTO_INCREMENT,
				id_edrc  INT(11)        DEFAULT NULL,
			PRIMARY KEY (id),
			KEY numero  (numero),
			KEY codigo  (codigo),
			KEY transac (transac)
			) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC";
			$this->db->query($mSQL);
		}

		$campos=$this->db->list_fields('editrec');
		if(!in_array('origen',$campos)) $this->db->query("ALTER TABLE editrec ADD COLUMN origen CHAR(1) NULL DEFAULT 'A' COMMENT 'Origen' AFTER fecha");

		$campos=$this->db->list_fields('edgasto');
		if(!in_array('inmueble',$campos)) $this->db->query("ALTER TABLE edgasto ADD COLUMN inmueble VARCHAR(15) NULL DEFAULT '' COMMENT 'Inmueble asignado'");
	}
}
