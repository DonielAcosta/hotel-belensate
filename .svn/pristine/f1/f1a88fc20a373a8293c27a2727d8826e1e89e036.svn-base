<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
//require_once('gecli.php');

class Geclicob extends Controller {   //Gecli {
	var $mModulo = 'GCLICOB';
	var $url  = 'finanzas/geclicob/';
	var $titp = 'Supervision de cobranzas';
	var $tits = 'Supervision de cobranzas';

	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		$this->load->library('jqdatagrid');
		$this->datasis->modulo_id('525',1);
	}

	function index(){
		$campos=$this->db->list_fields('itgecli');
		if(!in_array('dcambio', $campos)) $this->db->query('ALTER TABLE itgecli ADD COLUMN dcambio  DECIMAL(18,2)  NULL DEFAULT "0" AFTER preabono');

		$campos=$this->db->list_fields('itgecli');
		if(!in_array('ppago', $campos)) $this->db->query('ALTER TABLE itgecli ADD COLUMN ppago DECIMAL(18,2)  NULL DEFAULT "0.00" AFTER preabono');

		$campos=$this->db->list_fields('zona');
		if (!in_array('dppago',$campos))   $this->db->query('ALTER TABLE zona ADD COLUMN dppago   CHAR(1)      NULL DEFAULT "S"  COMMENT "Aplicar descuento PP general"');
		
		$this->datasis->creaintramenu(array('modulo'=>'541','titulo'=>'Cobranza por Gestion','mensaje'=>'Gestion de Cobranza','panel'=>'CLIENTES','ejecutar'=>'finanzas/geclicob','target'=>'popu','visible'=>'S','pertenece'=>'5','ancho'=>1000,'alto'=>650));
		$this->datasis->modintramenu( 1050, 700, substr($this->url,0,-1) );
		redirect($this->url.'jqdatag');
	}

	//******************************************************************
	// Layout en la Ventana
	//
	function jqdatag(){
		$grid = $this->defgrid();
		//$grid->setHeight('170');
		$param['grids'][] = $grid->deploy();

		//Funciones que ejecutan los botones
		$bodyscript = $this->bodyscript( $param['grids'][0]['gridname']);

		//Botones Panel Izq
		$grid->wbotonadd(array('id'=>'cobro',  'img'=>'images/dinero.png', 'alt' => 'Cobro a cliente', 'label'=>'Cobro a Cliente'));
		$grid->wbotonadd(array('id'=>'brepo',  'img'=>'assets/default/images/print.png', 'alt' => 'Reporte', 'label'=>'Lista de Cobros'));
		$grid->wbotonadd(array('id'=>'bedoc',  'img'=>'assets/default/images/print.png', 'alt' => 'Reporte', 'label'=>'Balance de Bancos'));
		$grid->wbotonadd(array('id'=>'recal',  'img'=>'images/RedoGreen.png', 'alt' => 'Reporte', 'label'=>'Reasignar Gestion'));
		$grid->wbotonadd(array('id'=>'anticip','img'=>'images/dinero.png', 'alt' => 'Anticipo', 'label'=>'Anticipo'));

		$readyLayout = $grid->readyLayout2( 212, 160, $param['grids'][0]['gridname'],'');

		$WestPanel = $grid->deploywestp();

		$adic = array(
			array('id'=>'fedita'  ,   'title'=>'Agregar Registro'),
			array('id'=>'fsclisel',   'title'=>'Seleccionar cliente'),
			array('id'=>'fscliselne', 'title'=>'Seleccionar cliente'),
			array('id'=>'fborra',     'title'=>'Eliminar Registro'),
			array('id'=>'fshow' ,     'title'=>'Mostrar Registro')
		);
		$SouthPanel = $grid->SouthPanel($this->datasis->traevalor('TITULO1'), $adic);

		//Panel Central y Sur
		$centerpanel = $grid->centerpanel( $id = 'radicional', $param['grids'][0]['gridname'] );

		$param['WestPanel']   = $WestPanel;
		$param['readyLayout'] = $readyLayout;
		$param['SouthPanel']  = $SouthPanel;
		$param['centerpanel'] = $centerpanel;
		$param['listados']    = $this->datasis->listados('GECLI', 'JQ');
		$param['otros']       = $this->datasis->otros('GECLI', 'JQ');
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
		$bodyscript = '<script type="text/javascript"> var instrucciones="";';
		$ngrid = '#newapi'.$grid0;

		$bodyscript .= $this->jqdatagrid->bsshow('gecli', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsadd( 'gecli', $ngrid, $this->url );
		$bodyscript .= $this->jqdatagrid->bsdel( 'gecli', $ngrid, $this->url );
		//$bodyscript .= $this->jqdatagrid->bsedit('gecli', $ngrid, $this->url );

		//$bodyscript .= 'function gecliedit(){};';

		//Wraper de javascript
		$bodyscript .= $this->jqdatagrid->bswrapper($ngrid);

		$bodyscript .= $this->jqdatagrid->bsfshow( '300', '400' );
		$bodyscript .= $this->jqdatagrid->bsfborra( $ngrid, '300', '400' );

		$bodyscript .= '
		$("#cobro").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				if (ret.mdolar > 0 ){
					if(ret.concidolar == "N"){
						$.prompt("<h1>El registro selecionado no tiene autorizacion de pago en divisa</h1>");
						return;
					} else {
						$.post( "'.site_url($this->url.'rpagod').'", { gestion: id,referencial:ret.numero }).done(
							function( data ) {
								$.prompt(data, {
									position:{width:600},
									buttons: { Aceptar: true, Cancelar: false },
									submit: function(e,v,m,f){
										if(v){
											var referencial=$("#referencial").val();
											$.post( "'.site_url('finanzas/smov/pagodiv').'/"+id+"/"+referencial+"/insert", { gestion:id, nume:f.mnume, fbanco:f.mfecha, ndebito:f.ndebito }).done(
												function( data ){
													alert(data);
													$("#newapi'.$grid0.'").trigger("reloadGrid");
											})
										}
								}});
								return;
							}
						);
						return;
					}
				}
				if (ret.status !== "C"){
					if(ret.cliente.length>0){
				';


		$bodyscript .= '
						$.post( "'.site_url($this->url.'rpago').'", { gestion: id,referencial:ret.numero}).done(
							function( data ) {
								$.prompt(data, {
									position:{width:600},
									buttons: { Aceptar: true, Cancelar: false },
									submit: function(e,v,m,f){
										if(v){
											var referencial=$("#referencial").val();
											$.post( "'.site_url('finanzas/smov/pagobs').'/"+id+"/"+referencial+"/insert", {}).done(
												function( data ){
													alert(data);
													$("#newapi'.$grid0.'").trigger("reloadGrid");
											})
										}
								}});
								return;
							}
						);
						return;
					';

		$bodyscript .= '
					}else{
						$.prompt("<h1>El registro selecionado no tiene un cliente asociado</h1>");
					}
				}else{
					$.prompt("<h1>El registro no esta abierto</h1>");
				}
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';


		$bodyscript .= '
		$("#anticip").click( function(){
			$.post("'.site_url('finanzas/smov/selscli/').'",
				function(data){
					$("#fsclisel").html(data);
					$("#fsclisel").dialog("open");
				}
			);
		});';

		$bodyscript .= '
		function selscli() {
			$.post("'.site_url('finanzas/smov/selscli/').'/"+id,
				function(data){
					$("#fsclisel").html(data);
					$("#fsclisel").dialog( "open" );
				}
			);
		};';


		$bodyscript .= '
		$("#recal").click( function(){
			var id = $("#newapi'.$grid0.'").jqGrid(\'getGridParam\',\'selrow\');
			if(id){
				var ret = $("#newapi'.$grid0.'").getRowData(id);
				$.prompt("<h1>Reasignar facturas en la gestion?</h1> ",{
					buttons: { Aceptar: 1, Salir: 0},
					submit: function(e,v,m,f){
						if ( v == 1 ){
						$.post("'.site_url('finanzas/smov/aplicagestion').'/"+id,);
					}}
				})
			}else{
				$.prompt("<h1>Por favor Seleccione un registro</h1>");
			}
		});';


		$bodyscript .= '
		$("#brepo").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
			'.$this->datasis->jwinopen(site_url('reportes/ver/GECCLI').'/\'').';
		});
		';

		$bodyscript .= '
		$("#bedoc").click( function(){
			var id = $("'.$ngrid.'").jqGrid(\'getGridParam\',\'selrow\');
			var ret = $("'.$ngrid.'").jqGrid(\'getRowData\',id);
			'.$this->datasis->jwinopen(site_url('reportes/ver/BECU').'/\'').';
		});
		';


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
											window.open(\''.site_url('finanzas/smov/smovprint').'/\'+json.pk.id, \'_blank\', \'width=400,height=420,scrollbars=yes,status=yes,resizable=yes\');
										}
										return true;
									}else{
										apprise(json.mensaje);
									}
								}catch(e){
									$("#fedita").html(instrucciones+r);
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
		$bodyscript .= '});';

		$bodyscript .= '
		function cerrar(nid){
			$.prompt(\'<h1>Por que se Cierra?</h1><textarea id="respu" name="respu" rows="3" cols="50"></textarea>\', 
			{
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.post(\''.site_url($this->url.'cerrar').'/\'+nid, { respuesta: f.respu }).done(
							function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
								$.ajax({ url: "'.site_url($this->url.'tabla').'/"+nid,
									success: function(msg){
										$("#ladicional").html(msg);
										$("#ladicional").append("<p style=\'color:red;font-size:12pt;text-align:center;\'>Estatus cambiado </p>");
									}
								});
							}
						)
					}
				}
			});
		};';

		$bodyscript .= '
		function anular(nid){
			$.prompt(\'<h1>Por que se esta anulando?</h1><textarea id="respu" name="respu" rows="3" cols="50"></textarea>\', 
			{
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.post(\''.site_url($this->url.'anular').'/\'+nid, { respuesta: f.respu }).done(
							function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
								$.ajax({ url: "'.site_url($this->url.'tabla').'/"+nid,
									success: function(msg){
										$("#ladicional").html(msg);
										$("#ladicional").append("<p style=\'color:red;font-size:12pt;text-align:center;\'>Estatus cambiado </p>");
									}
								});
							}
						)
					}
				}
			});
		};';
			
			
		$bodyscript .= '
		function pendiente(nid){
			$.prompt(\'<h1>Cual es el motivo para cerrarlo?</h1><textarea id="respu" name="respu" rows="3" cols="50"></textarea>\', 
			{
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.post(\''.site_url($this->url.'pendiente').'/\'+nid, { respuesta: f.respu }).done(
							function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
								$.ajax({ url: "'.site_url($this->url.'tabla').'/"+nid,
									success: function(msg){
										$("#ladicional").html(msg);
										$("#ladicional").append("<p style=\'color:red;font-size:12pt;text-align:center;\'>Estatus cambiado </p>");
									}
								});
							}
						)
					}
				}
			});
		};';

		$bodyscript .= '
		function divisa(nid){
			$.prompt(\'<h1>Confirmacion de recepcion de divisas?</h1><textarea id="respu" name="respu" rows="3" cols="50"></textarea>\', 
			{
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.post(\''.site_url($this->url.'divisa').'/\'+nid, { respuesta: f.respu }).done(
							function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
								$.ajax({ url: "'.site_url($this->url.'tabla').'/"+nid,
									success: function(msg){
										$("#ladicional").html(msg);
										$("#ladicional").append("<p style=\'color:red;font-size:12pt;text-align:center;\'>Estatus cambiado </p>");
									}
								});
							}
						)
					}
				}
			});
		};';


		$bodyscript .= '
		function autorizar(nid){
			var mboton = { "Autorizar": 1,  Cancelar: 0  };
			var mgene;
			$.post( "'.site_url($this->url.'resumen').'", { gestion: nid }).done(function( data ) {
				if( data=="" ){
					alert("Gestion sin detalle de pago");
					return true;
				}
				var mgene = {
				state0: {
					html:data,
					buttons: mboton,
					focus: 0,
					submit:function(e,v,m,f){
						if(v == 1){
							$.post( "'.site_url('finanzas/smov/creadpre').'", { gestion: nid }).done(
								function( data ) {
								alert(data);
								$.prompt.close();
							});
						} else {
							$.prompt.close();
						}
					}
				},
				state1: {
					html:"<h2>Pago efectuado</h2> ",
					buttons: { Volver:1, Salir: 0 },
					focus: 1,
					submit:function(e,v,m,f){
						if(v == 1){
							e.preventDefault();
							$.prompt.goToState("state0");
						} else {
							$.prompt.close();
						}
					}
				}};
				$.prompt(mgene);

			});

		}';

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

							$.post("'.site_url('finanzas/smov/cclia').'"+"/"+$("#id_scli").val()+"/create", ddata, 
							function(data) {
								if (data.substring(0,2)=="<h" ){
									alert(data);
								} else {
									$("#fedita").html(data);
									$("#fedita").dialog("open");
									$("#fsclisel").html("");
									$("#fsclisel").dialog("close");
								}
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
		function marca(ngecli, nbecu){
			$.prompt(\'<h1>(Des)Vincular el comentario al movimiento de banco?</h1>\', 
			{
				buttons: { Aceptar: true, Cancelar: false },
				submit: function(e,v,m,f){
					if(v){
						$.post(\''.site_url($this->url.'marca').'/\'+ngecli+"/"+nbecu, { respuesta: f.respu }).done(
							function(data){
								alert(data);
								$("#newapi'.$grid0.'").trigger("reloadGrid",[{current:true}]);
								$.ajax({ url: "'.site_url($this->url.'tabla').'/"+nid,
									success: function(msg){
										$("#ladicional").html(msg);
										$("#ladicional").append("<p style=\'color:red;font-size:12pt;text-align:center;\'>Estatus cambiado </p>");
									}
								});
							}
						)
					}
				}
			});
		};';

		$bodyscript .= "
		function fconsulta(transac){
			window.open('".site_url('ventas/sfac/dataedit/show')."/'+transac, '_blank', 'width=870, height=600, scrollbars=yes, status=yes, resizable=yes,screenx=((screen.availHeight/2)-300), screeny=((screen.availWidth/2)-400)');
		}";

		$bodyscript .= '</script>';
		return $bodyscript;
	}

	//******************************************************************
	// Ventana de Resumen cuando es Anticipo
	function resumen(){
		$gestion   = $this->input->post('gestion');
		$dbgestion = $this->db->escape($gestion);
		$salida    = '';
		$psaldo    = 0;
		$hoydolar  = $this->datasis->tasafecha();
		
		$cliente = $this->datasis->dameval('SELECT b.cliente FROM gecli a JOIN scli b ON a.cliente = b.id WHERE a.id='.$dbgestion);
		$hay     = $this->datasis->dameval('SELECT count(*)  FROM smov a WHERE a.monto > a.abonos AND tipo_doc="FC" AND a.cod_cli='.$this->db->escape($cliente));

		$saldot = $this->datasis->saldoclitot($cliente);
		$gecli  = $this->datasis->damereg('SELECT a.*, b.banco, MID(b.numcuent,16,5) cta FROM gecli a JOIN banc b ON a.codbanc=b.codbanc WHERE a.id='.$dbgestion);
		
		if ( $hay == 0 || $gecli['tipo_doc'] == 'AN' ){ 

			$salida .= '<h1>ANTICIPO</h1>';
			$salida .= '<table style="width:100%;border-collapse:collapse;padding:0px;background: #EEEEEE;">';
			$salida .= '<tr>';
			$salida .= '<td>Banco:</td><td colspan="3"><b>'.$gecli['codbanc'].' '.$gecli['banco'].' ('.$gecli['cta'].')<b></td>';
			$salida .= '</tr>';

			$salida .= '<tr style="background: #DDDDDD;">';

			$salida .= '<td>Nro.</td><td><input type="text" id="mnume" name="mnume" value="'.$gecli['numero'].'" size=\'12\' autocomplete=\'off\' /></td>';
			$salida .= '<td>Fecha:</td><td><input type="text" id="mfecha" name="mfecha" value="'.dbdate_to_human($gecli['fbanco']).'" size="10" /></td>';
			
			$salida .= '</tr><tr>';
			$salida .= '<td>Monto: </td><td><b>'.nformat($gecli['monto']).'</b></td><td>Diferencia:</td><td><b>'.nformat($psaldo-$gecli['monto']).'</b></td><td>Deuda Total</td><td><b>'.nformat($saldot).'</b></td>';
			$salida .= '</tr>';

			$salida .= '</table>';
			echo $salida;
			return true;
		}
		
		$mSQL = '
		SELECT a.id, a.cod_cli, a.nombre, a.tipo_doc, a.numero, a.fecha, a.monto, a.monto-a.abonos saldo, b.preabono, a.vence, DATEDIFF(curdate(),a.vence) dias 
		FROM itgecli b 
		JOIN smov a ON a.numero=b.numero AND a.tipo_doc=b.tipo_doc AND a.monto > a.abonos
		WHERE b.idgecli='.$dbgestion;

		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$psaldo = $this->datasis->dameval('SELECT SUM(preabono) pabono FROM smov WHERE gestion='.$dbgestion);

			$gecli = $this->datasis->damereg('SELECT a.*, b.banco, MID(b.numcuent,16,5) cta FROM gecli a JOIN banc b ON a.codbanc=b.codbanc WHERE a.id='.$dbgestion);
			$salida .= '<table style="width:100%;border-collapse:collapse;padding:0px;background: #EEEEEE;">';
			$salida .= '<tr>';
			$salida .= '<td>Banco:</td><td colspan="3"><b>'.$gecli['codbanc'].' '.$gecli['banco'].' ('.$gecli['cta'].')<b></td>';
			$salida .= '</tr>';

			$salida .= '<tr style="background: #DDDDDD;">';

			$salida .= '<td>Nro.       </td><td><input type="text" id="mnume" name="mnume" value="'.$gecli['numero'].'" size=\'12\' autocomplete=\'off\' /></td>';
			$salida .= '<td>Fecha:     </td><td><input type="text" id="mfecha" name="mfecha" value="'.dbdate_to_human($gecli['fbanco']).'" size="10" /></td>';
			$salida .= '<td>Aplica ND:</td><td><input type="checkbox" name="ndebito" value="S" id="ndebito" checked></td>';
			
			$salida .= '</tr><tr>';
			$salida .= '<td>Monto: </td><td><b>'.nformat($gecli['monto']).'</b></td><td>Diferencia:</td><td><b>'.nformat($psaldo-$gecli['monto']).'</b></td><td>Deuda Total</td><td><b>'.nformat($saldot).'</b></td>';

			//$salida .= '<td>Monto: </td><td><b>'.nformat($gecli['monto']).'</b></td><td>Diferencia</td><td><b>'.nformat($psaldo-$gecli['monto']).'</b></td>';
			$salida .= '</tr>';

			$salida .= '</table>';
			$salida .= '<br><table style="width:100%;border-collapse:collapse;padding:0px;" border="1">';
			$salida .= '
			<tr bgcolor="#e7e3e7">
				<td>Numero</td>
				<td align="center">Vence</td>
				<td align="center">Saldo</td>
				<td align="center">Actualizado</td>
				<td align="center">Abono</td>
			</tr>';
			$saldo    = 0;
			$pabono   = 0;
			$nombre   = '';
			$saldod   = 0;
			$tpreabo  = 0;
			$sparcial = $gecli['monto'];
			foreach ($query->result_array() as $row){
				$saldo   += $row['saldo'];
				$pabono  += $row['preabono'];
				$nombre   = $row['nombre'];
				$emidolar = $this->datasis->tasafecha($row['fecha']);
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
				$tpreabo += $preabo;
				
				if ($saldod1 <> $row['saldo']) $color='color:#A52A2A;';

				$salida .= '<tr>';
				$salida .= '<td>'.$row['tipo_doc'].$row['numero'].' </td>';
				$salida .= '<td style="text-align:center;'.$colorv.'">'.dbdate_to_human($row['vence']).  '</td>';
				$salida .= '<td style="text-align:right;">'.nformat($row['saldo']).'</td>';
				$salida .= '<td style="text-align:right;'.$color.'">'.nformat($saldod1).'</b></td>';
				$salida .= '<td style="text-align:right;">'.nformat($preabo).'</td>';
				$salida .= '</tr>';
				if($sparcial == 0) break;
			}
			$salida .= '
			<tr bgcolor=\'#d7c3c7\'>
				<td style="text-align:right" colspan="2">TOTALES</td>
				<td style="text-align:right"><b>'.nformat($saldo ).'</b></td>
				<td style="text-align:right"><b>'.nformat($saldod).'</b></td>
				<td style="text-align:right"><b>'.nformat($tpreabo).'</b></td>
			</tr>';
			$salida .= '</table>';
			$salida = '<h1>('.$cliente.')  '.$nombre.'</h1>'.$salida;

		}
		echo $salida;
	}


	//******************************************************************
	// Ventana de Resumen cuando es Pago en divisa
	function rpagod(){
		$gestion     = $this->input->post('gestion');
		$referencial = $this->input->post('referencial');
		$dbgestion   = $this->db->escape($gestion);
		$salida      = '';
		$psaldo      = 0;

		$scli    = $this->datasis->damereg('SELECT b.cliente, b.nombre, b.rifci, auxiliar FROM gecli a JOIN scli b ON a.cliente = b.id WHERE a.id='.$dbgestion);
		$cliente = $scli['cliente'];
		$hay     = $this->datasis->dameval('SELECT count(*)  FROM smov a WHERE a.monto > a.abonos AND tipo_doc="FC" AND a.cod_cli='.$this->db->escape($cliente));
		$saldot  = $this->datasis->saldoclitot($cliente);
		$gecli   = $this->datasis->damereg('SELECT a.*, b.nombre, b.moneda, b.caja, b.percepcion FROM gecli a JOIN tarjeta b ON a.fpago=b.tipo WHERE a.id='.$dbgestion);

		$fbanco = $gecli['fbanco'];

		$dppago     = $this->datasis->traevalor('DIASPPAGO','(Num) Cantidad de dias de credito minimos para aplicar pronto pago'); 
		$ppagodolar = $this->datasis->traevalor('DOLARPPAGO','(Num) Cantidad minima de dolares en base a los cuales se genera NC por ppago');
		$tasa       = $this->datasis->tasafecha($gecli['fbanco'],'oficial');

		if(!empty($tasa)) $dolares = $ppagodolar * $tasa;

		if(empty($gecli)){
			echo '<h1>Falta vincular la caja que recibe las divisas, pida que se arregle por el modulo formas de pago. </h1>';
			return false;
		}
		
		if (empty($gecli['codbanc']))
			$caja     = $this->datasis->dameval('SELECT banco FROM banc WHERE codbanc="'.$gecli['caja'].'"');
		else
			$caja     = $this->datasis->dameval('SELECT banco FROM banc WHERE codbanc="'.$gecli['codbanc'].'"');
			
		$hoydolar = $this->datasis->tasafecha($gecli['fbanco'],'oficial');
		$montob = $gecli['mdolar']*$tasa;  // Monto en Bs
		
		$montop  = round($gecli['mdolar']*$gecli['percepcion']/(100+$gecli['percepcion']),2); //Percepcion
		$montopb = $montop*$tasa;
		
		$mdolarn = $gecli['mdolar']-$montop;  //Monto neto (sin el igtf)

		$this->ponedolar($dbgestion);

		$mSQL = 'SELECT SUM(preabono) preabono, SUM(round(preabono/dcambio,2)) preabonod
				FROM itgecli
				WHERE idgecli='.$dbgestion;

		// Totales de itgecli, preabono y preabonod
		$geclitot = $this->datasis->damereg($mSQL);

		$salida .= '
		<h1>'.$scli['nombre'].' ('.$scli['cliente'].') Gestion: '.$gestion.'</h1>
		<table style="width:100%;border-collapse:collapse;padding:0px;background:#EEEEEE;font-size:1.2em;" border="0">
			<tr>
				<td>Forma de Pago:</td><td><b>'.$gecli['fpago'].' '.$gecli['nombre'].'</td><td>&nbsp</td><td colspan="3"><b>'.$gecli['caja'].' '.$caja.'</b></td>
			</tr>
		</table>';

		$salida .= '
		<table style="width:100%;border-collapse:collapse;padding:0px;background:#EEEEEE;font-size:1.2em;" border="0">
			<tr>
				<td>Divisas: </td><td><b>'.nformat($gecli['mdolar']).'</b></td><td>Monto:</td><td><b>'.nformat($geclitot['preabono']).'</b></td><td>Deuda Total</td><td><b>'.nformat($saldot).'</b></td>
			</tr>';

		$salida .= '<tr>';
		$salida .= '<td>Base:</td><td><b>'.nformat($mdolarn).'</b></td><td>P IGTF '.$gecli['percepcion'].'%: </td><td><b>'.nformat($montop).'</b></td><td>Monto:</td><td><b>'.nformat($gecli['mdolar']).'</b></td>';
		$salida .= '</tr>';
		$salida .= '<tr><td style=\'font-weight: bold;\'>Referencia: </td><td><input type=\'text\' id=\'referencial\'  name=\'referencial\' size=\'10\' class=\'input\' value=\''.$gecli['numero'].'\'></td><td>Fecha Banco::</td><td><b>'.dbdate_to_human($gecli['fbanco']).'</b></td></tr>';
		$salida .= '</table>';

		$mSQL = '
		SELECT a.id, b.id idge, a.cod_cli, a.nombre, a.tipo_doc, a.numero, a.fecha, a.monto, 
			   a.monto-a.abonos saldo, b.preabono, a.vence, DATEDIFF(curdate(),a.vence) dias, 
			   c.id sfacid, DATEDIFF(c.vence, c.fecha) diasc, c.descuento descuento
		FROM itgecli b 
		JOIN smov a ON a.numero=b.numero AND a.tipo_doc=b.tipo_doc AND a.monto>a.abonos
		LEFT JOIN sfac c ON c.transac = a.transac AND a.numero=b.numero
		WHERE b.idgecli='.$dbgestion.'
		ORDER BY b.id, a.vence';
		
		$query = $this->db->query($mSQL);
		$numrow = $query->num_rows();
		if($numrow >0){
			$estiloh = 'style="position:sticky;top:0;text-align:center;background:#e7e3e7;"';
			$estilof = 'style="position:sticky;bottom:0;text-align:right;background:#d7c3c7;"';
			$lineas  = ($numrow+1.5)*30;
			if ($numrow<=3)  $lineas += 30; 
			if ($lineas>300) $lineas=300;
			$salida .= '
			<div style="background:#557186;color:white;text-align:center;"><b>Documentos Seleccionados</b></div>
			<div style="overflow-y:auto;border-collapse:collapse;background: #FAFAFA;height:'.$lineas.'px;width:100%;">
			<table style="width:100%;border-collapse:collapse;padding:0px;" border="1">
			<tr>
				<td '.$estiloh.'>Numero</td>
				<td '.$estiloh.'>Vence</td>
				<td '.$estiloh.'>Saldo</td>
				<td '.$estiloh.'>Tasa</td>
				<td '.$estiloh.'>Saldo Div.</td>
				<td '.$estiloh.'>P.Pago</td>
				<td '.$estiloh.'>Actualizado</td>
				<td '.$estiloh.'>Abono</td>
			</tr>';

			$saldo     = 0;
			$pabono    = 0;
			$nombre    = '';
			$saldod    = 0;
			$tsaldodiv = 0;
			$tpreabo   = 0;
			$tpreabod  = 0;
			$tppago    = 0;
			$tsaldo    = 0;
			$tppago2   = 0;
			$sparcial  = $gecli['monto'];
			$sparciald = $gecli['mdolar']-$montop;  //dolares - igtf
			$diferen   = 0;
			$diferend  = 0;

			$pp = array();
			$i  = $query->num_rows();
			foreach ($query->result_array() as $row){
				if($sparciald > 0) {
					$i--;
					$saldo   += $row['saldo'];
					$pabono  += $row['preabono'];
					$nombre   = $row['nombre'];
					$emidolar = $this->datasis->tasafecha($row['fecha'],'oficial');
					$razon    = $hoydolar/$emidolar;
					$saldod1  = $row['saldo']; 
					$dcambio  = 0;

					$color    = '';
					$colorv   = '';

					$saldod1 = $row['saldo']; //$this->datasis->saldocli($row['id'],$gecli['fbanco']);
					$preabo  = $saldod1;
					$saldod += $saldod1;
					$preabod = round($preabo/$emidolar,2);

					$pp[] = [
						'saldod1'   => $saldod1,
						'preabo'    => $preabo, 
						'saldod'    => $saldod, 
						'preabod'   => $preabod,
						'sparcial'  => $sparcial, 
						'sparciald' => $sparciald 
					];

					if ( $sparciald > $preabod ){
						$sparcial  -= $preabo;
						$sparciald -= $preabod;
					} else {
						$preabod   = $sparciald;
						$sparciald = 0;
						$preabo    = round($preabod*$emidolar,2);
						$sparcial  = 0;
					}

					if ($saldod1 <> $row['saldo']) $color='color:#A52A2A;';

					if ( $i == 0){	
						$preabo  = round(($mdolarn-$tsaldodiv)*$emidolar,2);
						$preabod = round($preabo/$emidolar,2);
						$tsaldodiv += $preabod;
					} else {
						$tsaldodiv += $preabod;
					}

					if (abs($saldod1-$preabo) < 0.02 ) $preabo = $saldod1;

					$mmargen  = $this->datasis->dameval('SELECT b.mmargen FROM sfac a JOIN scli b ON a.cod_cli = b.cliente WHERE a.id ='.$row['sfacid']);
					$tipodesc = $scli['auxiliar'];
					$ppago    = $this->datasis->calppago($row['sfacid'], $fbanco);  //Calcula ppagp

					$tpreabo += round($row['preabono'],2); //$preabo;
					$tsaldo  += round($row['saldo'],2);
					$tppago  += round($ppago,2);

					//echo $tsaldo.' abonos = '. $tpreabo.' ppago= '.$tppago.'<br>';

					if(round($preabo+$ppago,2)<round($row['saldo'],2) && $tsaldo > $tpreabo+$tppago){
						$ppago = 0;
					}elseif($row['diasc'] <= $dppago){
						$ppago = 0;
					}
					$tppago2 += $ppago;

					// Guarda el ppago
					$this->db->query('UPDATE itgecli SET ppago='.$ppago.', dcambio='.$emidolar.' WHERE id='.$row['idge']);

					if($tppago2 < $dolares){
						$tppago2 = 0;
						$tppago  = 0;
						$ppago   = 0; 
					}
					$salida .= '
					<tr>
						<td>'.$row['tipo_doc'].$row['numero'].' </td>
						<td style="text-align:center;'.$colorv.'">'.dbdate_to_human($row['vence']).  '</td>
						<td style="text-align:right;">'.nformat($row['saldo']).'</td>
						<td style="text-align:right;">'.nformat($emidolar).'</td>
						<td style="text-align:right;">';
					if($saldod1>=$preabo){
						$salida .= nformat($preabo/$emidolar);
					}else{
						$salida   .= nformat($saldod1/$emidolar);
						$diferen  += $preabo-$saldod1;
						$diferend += round(($preabo-$saldod1)/$emidolar,2);
					}
					$salida .= '</td>
						<td style="text-align:right;">'.nformat($ppago).'</td>
						<td style="text-align:right;'.$color.'">'.nformat($saldod1).'</b></td>
						<td style="text-align:right;">';
					if($saldod1>=$preabo)
						$salida   .= nformat($preabo);
					else
						$salida   .= nformat($saldod1);

					$salida .= '</td>
					</tr>';

					$this->db->query('UPDATE itgecli SET preabono='.$preabo.' WHERE id='.$row['idge']);
					$this->db->query('UPDATE smov    SET gestion='.$gestion.', preabono='.$preabo.' WHERE tipo_doc="'.$row['tipo_doc'].'" AND numero="'.$row['numero'].'"');
				} else {
					$this->db->query('UPDATE smov SET preabono=0, gestion=0 WHERE tipo_doc="'.$row['tipo_doc'].'" AND numero="'.$row['numero'].'"');
					$this->db->query('DELETE FROM itgecli WHERE id='.$row['idge']);
				}
			}
			
			if ($diferen>0){
				$diferen = $diferend*$hoydolar;
				$salida .= '
				<tr>
					<td>ANTICIPO</td>
					<td style="text-align:center;'.$colorv.'">&nbsp;</td>
					<td style="text-align:right;">&nbsp;</td>
					<td style="text-align:right;">&nbsp;</td>
					<td style="text-align:right;">'.nformat($diferend).'</td>
					<td style="text-align:right;">&nbsp;</td>
					<td style="text-align:right;'.$color.'">&nbsp;</b></td>
					<td style="text-align:right;">'.nformat($diferen).'</td>
				</tr>';
				// Anticipo
				$this->db->query('UPDATE gecli  SET tipo_doc="AN", monto=mdolar*'.$tasa.', igtf='.$montopb.' WHERE id='.$dbgestion);
			} else {
				// Abono
				$this->db->query('UPDATE gecli  SET tipo_doc="AB", igtf='.$montopb.' WHERE id='.$dbgestion);
			}

			$salida .= '
			<tr>
				<td '.$estilof.' colspan="2">TOTALES '.$i.'</td>
				<td '.$estilof.'><b>'.nformat($saldo ).'</b></td>
				<td '.$estilof.'><b>'.nformat($tpreabo/$tsaldodiv ).'</b></td>
				<td '.$estilof.'><b>'.nformat($tsaldodiv).'</b></td>
				<td '.$estilof.'><b>'.nformat($tppago).'</b></td>
				<td '.$estilof.'><b>'.nformat($saldod).'</b></td>
				<td '.$estilof.'><b>'.nformat($tpreabo).'</b></td>
			</tr>';
			$salida .= '</table></div>';
		}
		echo $salida;
		return true;
	}


	//******************************************************************
	// Ventana de Resumen cuando es Pago en bolivares
	function rpago(){
		$gestion     = $this->input->post('gestion');
		$referencial = $this->input->post('referencial');
		$dbgestion   = $this->db->escape($gestion);
		$salida      = '';
		$psaldo      = 0;
		
		$scli    = $this->datasis->damereg('SELECT b.cliente, b.nombre, b.rifci, b.auxiliar, zona, mmargen  FROM gecli a JOIN scli b ON a.cliente = b.id WHERE a.id='.$dbgestion);
		$cliente = $scli['cliente'];
		$hay     = $this->datasis->dameval('SELECT count(*)  FROM smov a WHERE a.monto > a.abonos AND tipo_doc="FC" AND a.cod_cli='.$this->db->escape($cliente));

		$saldot = $this->datasis->saldoclitot($cliente);
		$gecli  = $this->datasis->damereg('SELECT a.*, c.banco, b.nombre, b.moneda, b.caja, b.percepcion FROM gecli a LEFT JOIN tarjeta b ON a.fpago=b.tipo LEFT JOIN banc c ON a.codbanc=c.codbanc WHERE a.id='.$dbgestion);
		$becu   = $this->datasis->damereg('SELECT * FROM becu a WHERE a.idgecli='.$dbgestion);

		$tasa       = $this->datasis->tasafecha($gecli['fbanco'],'oficial');

		if($becu){
			$refeban = $becu['referencia'];
			$msj     = 'Pago Vinculado';
			$aviso   = '<td style=\'font-weight: bold; color: green \'>'.$msj.'</td>';

		}else{
			$refeban = $gecli['numero'];
			$msj     = 'Pago NO Vinculado';
			$aviso   = '<td style=\'font-weight: bold; color: red \'>'.$msj.'</td>';
		}

		$hoydolar  = $this->datasis->tasafecha($gecli['fbanco'],'oficial');

		$caja = '';
		if (!empty($gecli['caja'])){
			//die('Banco no encontrado, anule y vuelva a intentar '.'SELECT a.*, c.banco, b.nombre, b.moneda, b.caja, b.percepcion FROM gecli a LEFT JOIN tarjeta b ON a.fpago=b.tipo LEFT JOIN banc c ON a.codbanc=c.codbanc WHERE a.id='.$dbgestion);
			$caja   = $this->datasis->dameval('SELECT banco FROM banc WHERE codbanc="'.$gecli['caja'].'"');
		}
		$fbanco = $gecli['fbanco'];

		$salida .= 
		'<h1>'.$scli['nombre'].' ('.$scli['cliente'].') Gestion: '.$gestion.'</h1>
		<table style="width:100%;border-collapse:collapse;padding:0px;background:#EEEEEE;font-size:1.2em;" border="0">
			<tr>
				<td>F. Pago:</td><td><b>'.$gecli['fpago'].' '.$gecli['nombre'].'</td><td> Banco:</td><td colspan="3"><b>'.$gecli['codbanc'].' '.$gecli['banco'].'</b></td>
			</tr><tr>
				<td>Fecha: </td><td><b>'.dbdate_to_human($fbanco).'</b> Tasa <b>'.$hoydolar.'</b></td><td>Monto:</td><td><b>'.nformat($gecli['monto']).'</b></td><td>Deuda Total</td><td><b>'.nformat($saldot).'</b></td>
			</tr><tr>
			<tr><td style=\'font-weight: bold;\'>Referencia: </td><td><input type=\'text\' id=\'referencial\'  name=\'referencial\' size=\'10\' class=\'input\' value=\''.$refeban.'\'></td>
			'.$aviso.'
			</tr>
		</tr>
		</table>';

		$montop  = round($gecli['mdolar']*$gecli['percepcion']/(100+$gecli['percepcion']),2);
		$mdolarn = $gecli['mdolar']-$montop;

		if ($gecli['mdolar'] > 0 ){
		$salida .= '
		<table style="width:100%;border-collapse:collapse;padding:0px;background:#FFFF00;font-size:1.2em;" border="0">
			<tr>
				<td>Percepcion IGTF</td><td> Base:</td><td><b>'.nformat($mdolarn).'</b></td><td>Tasa: '.$gecli['percepcion'].'%: </td><td><b>'.nformat($montop).'</b></td><td>Monto:</td><td><b>'.nformat($gecli['mdolar']).'</b></td>
			</tr>
		</table>';
		}

		$mSQL = '
		SELECT a.id, b.id idge, a.cod_cli, a.nombre, a.tipo_doc, a.numero, a.fecha, a.monto, 
			   a.monto-a.abonos saldo, b.preabono, a.vence, DATEDIFF("'.$fbanco.'",a.vence) dias, 
			   c.id sfacid, c.fentrega, DATEDIFF(c.vence, c.fecha) diasc, c.descuento descuento,
			   d.mmargen
		FROM itgecli b 
		JOIN smov    a ON a.numero=b.numero AND a.tipo_doc=b.tipo_doc AND a.monto > a.abonos
		JOIN sfac    c ON c.transac = a.transac AND a.numero=b.numero
		JOIN scli    d ON a.cod_cli=d.cliente
		WHERE b.idgecli='.$dbgestion.'
		ORDER BY b.id, a.vence';

		$query  = $this->db->query($mSQL);
		$numrow = $query->num_rows();
		if($numrow > 0){
			$estiloh = 'style="position:sticky;top:0;text-align:center;background:#e7e3e7;"';
			$estilof = 'style="position:sticky;bottom:0;text-align:right;background:#d7c3c7;"';
			$lineas = ($numrow+1.5)*30;
			if ($numrow<=3)  $lineas += 30; 
			if ($lineas>300) $lineas = 300;
			$salida .= '
			<div style="background:#557186;color:white;text-align:center;"><b>Documentos Seleccionados</b></div>
			<div style="overflow-y:auto;border-collapse:collapse;background: #FAFAFA;height:'.$lineas.'px;width:100%;">
			<table style="width:100%;border-collapse:collapse;padding:0px;;opacity: 1;" border="1">
			<thead>
			<tr>
				<th '.$estiloh.'>Numero</th>
				<th '.$estiloh.'>Vence</th>
				<th '.$estiloh.'>Saldo</th>
				<th '.$estiloh.'>Tasa</th>
				<th '.$estiloh.'>Saldo Div.</th>
				<th '.$estiloh.'>Actualizado</th>
				<th '.$estiloh.'>P.Pago</th>
				<th '.$estiloh.'>Abono</th>
				<th '.$estiloh.'>D. Cambio</th>
			</tr>
			</thead>';

			$saldo     = 0;
			$pabono    = 0;
			$nombre    = '';
			$saldod    = 0;
			$tsaldodiv = 0;
			$tpreabo   = 0;
			$tpreabod  = 0;
			$tppago    = 0;
			$tdcambio  = 0;
			$tsaldo    = 0;
			$tppago2   = 0;
			$diferen   = 0;
			$diferend  = 0;

			$sparcial  = $gecli['monto'];
			$i = $query->num_rows();
			foreach ($query->result_array() as $row){
				if($sparcial > 0){
					$i--;
					$saldo   += $row['saldo'];
					$nombre   = $row['nombre'];
					$emidolar = $this->datasis->tasafecha($row['fecha'],'oficial');
					$razon    = $tasa/$emidolar; //$hoydolar/$emidolar;
					$saldod1  = $row['saldo']; 
					$fentrega = $row['fentrega']; 
					$dcambio  = 0;
					$ppago    = 0;
					$color    = '';
					$colorv   = '';

					if( $row['dias'] <= 0) $razon=1;
					if($tasa < $emidolar)  $razon=1;


					$saldod1t = $this->datasis->saldocli($row['id'],$gecli['fbanco']);
					$saldod2t = $saldod1t;
					
					if ( $saldod1t > $sparcial ) $saldod1t = $sparcial;

					// Ajusta a lo recibido
					if( $saldod1t > $gecli['monto'] ){
						$saldod1  = $gecli['monto'];
						$preabo   = $saldod1;
						$dcambio  = $saldod1 - round($saldod1/$razon,2);
						if($dcambio<0) $dcambio = 0;
						$saldod1  = round($saldod1/$razon,2);
					} else {
						$saldod1 = $saldod1t;
						$preabo  = $saldod1;
						$dcambio = $saldod1t - round($saldod1t/$razon,2) ;
						if($dcambio<0) $dcambio = 0;
						$saldod1 = round($saldod1t/$razon,2);
					}

					if ( $sparcial>$preabo ){
						$sparcial -= $preabo;
					} else {
						$preabo   = $sparcial;
						$sparcial = 0;
					}

					if( $sparcial < 0.02 && $dcambio >0 ){
						$dcambio = $dcambio + $sparcial;
						$sparcial = 0;
					}
					
					if ($saldod1 <> $row['saldo']) $color='color:#A52A2A;';

					$mmargen  = $this->datasis->dameval('SELECT b.mmargen FROM sfac a JOIN scli b ON a.cod_cli = b.cliente WHERE a.id ='.$row['sfacid']);
					$tipodesc = $scli['auxiliar'];//$this->datasis->dameval('SELECT b.auxiliar FROM sfac a JOIN scli b ON a.cod_cli = b.cliente WHERE a.id ='.$row['sfacid']);

					$ppago = $this->datasis->calppago($row['sfacid'], $fbanco);  //Calcula ppagp

					$tsaldodiv += round($preabo/$emidolar,2);
					$tpreabo   += $row['preabono']; //$preabo;
					$tsaldo    += $row['saldo'];
					$tppago    += $ppago;

					if(round($row['preabono']+$ppago,2)<round($row['saldo'],2) &&  $tsaldo>$tppago+$tpreabo){
						$ppago = 0;
					}

					//if($row['diasc'] <= $dppago) $ppago = 0;

					$zona    = $scli['zona'];    //$this->datasis->dameval('SELECT zona    FROM scli a JOIN scli b ON a.cod_cli=b.cliente WHERE a.id='.$row['sfacid']);
					$mmargen = $scli['mmargen']; //this->datasis->dameval('SELECT mmargen FROM scli WHERE cliente='.$this->db->escape($scli['cliente']) );

					// Grupos excluidos del descuento 
					//$dppago = $this->datasis->dameval('SELECT dppago FROM zona WHERE codigo="'.$zona.'"');

					//if($zona == '61' || $zona == '62') $ppago = 0;
					//if($dppago != 'S') $ppago = 0;
					if($mmargen > 0) $ppago = 0;

					$tppago2 += $ppago;

					// Guarda el ppago
					$this->db->query('UPDATE itgecli SET ppago='.$ppago.', dcambio='.$emidolar.' WHERE id='.$row['idge']);

					$link = '';
					if ($row['sfacid']>0)
						$link = "onclick='fconsulta(".$row['sfacid'].")' style='cursor: pointer;'";
	
					$salida .= '<tr>';
					$salida .= '<td '.$link.'>'.$row['tipo_doc'].$row['numero'].' </td>';
					$salida .= '<td style="text-align:center;'.$colorv.'">'.dbdate_to_human($row['vence']).  '</td>';
					$salida .= '<td style="text-align:right;">'.nformat($row['saldo']).'</td>';
					$salida .= '<td style="text-align:right;">'.nformat($emidolar).'</td>';
					$salida .= '<td style="text-align:right;">'.nformat($preabo/$emidolar).'</td>';
					$salida .= '<td style="text-align:right;'.$color.'">'.nformat($saldod2t).'</b></td>';
					$salida .= '<td style="text-align:right;">'.nformat($ppago).'</td>';
					$salida .= '<td style="text-align:right;">'.nformat($preabo).'</td>';
					$salida .= '<td style="text-align:right;">'.nformat($dcambio).'</td>';
					$salida .= '</tr>';
					$tdcambio += $dcambio;
					$pabono   += $saldod1;
					$saldod   += $saldod1t;

					$preabo  = $saldod1+$dcambio;
					$this->db->query('UPDATE itgecli SET preabono='.$preabo.', dcambio='.$dcambio.' WHERE id='.$row['idge']);
					$this->db->query('UPDATE smov    SET gestion='.$gestion.', preabono='.$preabo.' WHERE tipo_doc="'.$row['tipo_doc'].'" AND numero="'.$row['numero'].'"');
				} else {
					$this->db->query('UPDATE smov SET preabono=0, gestion=0 WHERE tipo_doc="'.$row['tipo_doc'].'" AND numero="'.$row['numero'].'"');
					$this->db->query('DELETE FROM itgecli WHERE id='.$row['idge']);
				}
			}
			$diferen = round($gecli['monto']+$tppago-$tpreabo,2);
			if ($diferen > 0){
				$diferend = round($diferen*$tsaldodiv/$pabono,2);
				$salida .= '
				<tr>
					<td>ANTICIPO</td>
					<td style="text-align:center;'.$colorv.'">&nbsp;</td>
					<td style="text-align:right;">&nbsp;</td>
					<td style="text-align:right;">&nbsp;</td>
					<td style="text-align:right;">'.nformat($diferend).'</td>
					<td style="text-align:right;">&nbsp;</td>
					<td style="text-align:right;>&nbsp;</b></td>
					<td style="text-align:right;>&nbsp;</b></td>
					<td style="text-align:right;">'.nformat($diferen).'</td>
					<td style="text-align:right;">&nbsp;</td>
				</tr>';
				// Anticipo
				$tipo_doc ='AN';
			} else {
				// Abono
				if ( ($saldod-$tppago2+$tdcambio) >= ($tpreabo+$diferen) )
					$tipo_doc ='AB';
				else 
					$tipo_doc ='AN';
			}
			$this->db->query('UPDATE gecli  SET tipo_doc="'.$tipo_doc.'" WHERE id='.$dbgestion);
			
			$salida .= '
			<tfooter>
			<tr>
				<td '.$estilof.'>'.$tipo_doc.'</td>
				<td '.$estilof.'>TOTALES: </td>
				<td '.$estilof.'><b>'.nformat($saldo ).'</b></td>
				<td '.$estilof.'><b></b></td>
				<td '.$estilof.'><b>'.nformat($tsaldodiv).'</b></td>
				<td '.$estilof.'><b>'.nformat($saldod).'</b></td>
				<td '.$estilof.'><b>'.nformat($tppago2).'</b></td>
				<td '.$estilof.'><b>'.nformat($tpreabo+$diferen).'</b></td>
				<td '.$estilof.'><b>'.nformat($tdcambio).'</b></td>
			</tr>
			</tfooter>
			';
			$salida .= '</table></div>';
		}

		echo $salida;
		return true;
	}

	//******************************************************************
	// Coloca dolar en igecli
	function ponedolar($dbgestion){
		// Coloca la tasa a cada itgecli
		$mSQL = '
		SELECT a.id, b.id idge, a.tipo_doc, a.numero, a.fecha
		FROM itgecli b 
		JOIN smov a ON a.numero=b.numero AND a.tipo_doc=b.tipo_doc AND a.monto>a.abonos
		WHERE b.idgecli='.$dbgestion.'
		ORDER BY b.id, a.vence';
		$query = $this->db->query($mSQL);
		if($query->num_rows()>0){
			foreach ($query->result_array() as $row){
				$emidolar = $this->datasis->tasafecha($row['fecha'],'oficial');
				$this->db->query('UPDATE itgecli SET dcambio='.$emidolar.' WHERE id='.$row['idge']);
			}
		}
	}

	//******************************************************************
	// Cerrar comentario
	function cerrar($id=0){
		$id = intval($id);
		if($id>0){
			$respu = $this->input->post('respuesta');
			$this->db->query("UPDATE gecli SET status=IF(status='C','P','C'), respuesta=".$this->db->escape($respu).", frespuesta=now() WHERE id=".$id);
			$sta = $this->datasis->dameval("SELECT status FROM gecli WHERE id=${id}");
			// Elimina de becu
			$this->db->query("UPDATE becu SET idgecli=NULL WHERE idgecli=".$id);
			logusu('gecli',"Gestion de Cliente ${id} MODIFICADO, Estatus: ${sta}");
			echo 'El estatus de la Gestion '.$id.' se cambio a '.$sta;
		} else {
			echo 'Gestion no encontrada';
		}
	}

	// Volverlo Pendiente
	function pendiente($id=0){
		if($id>0){
			$respu = $this->input->post('respuesta');
			$this->db->query("UPDATE gecli SET status='P', respuesta=".$this->db->escape($respu).", frespuesta=now() WHERE id=".$id);
			$sta = $this->datasis->dameval("SELECT status FROM gecli WHERE id=${id}");
			logusu('gecli',"Gestion de Cliente ${id} MODIFICADO, Estatus: ${sta}");
			echo 'El estatus de la Gestion '.$id.' se cambio a '.$sta;
		} else {
			echo 'Gestion no encontrada';
		}
	}

	// Anular la Gestion
	function anular($id=0){
		$id = intval($id);
		if($id>0){
			$respu = $this->input->post('respuesta');
			$this->db->query("UPDATE gecli SET status='N', respuesta=".$this->db->escape($respu).", frespuesta=now() WHERE id=".$id);
			$sta = $this->datasis->dameval("SELECT status FROM gecli WHERE id=${id}");
			// Elimina de itgecli
			$this->db->query('DELETE FROM itgecli WHERE idgecli='.$id);
			// Elimina de smov
			$this->db->query('UPDATE smov SET gestion=0, preabono=0 WHERE gestion='.$id);
			// Elimina de becu
			$this->db->query('UPDATE becu SET idgecli=NULL WHERE idgecli='.$id);
			logusu('gecli',"Gestion de Cliente ${id} MODIFICADO, Estatus: ${sta}");
			echo 'Gestion '.$id.' anulada';
		} else {
			echo 'Gestion no encontrada';
		}
	}

	// Anular la Gestion
	function divisa($id=0){
		$id = intval($id);
		if($id>0){
			$respu = $this->input->post('respuesta');
			$this->db->query("UPDATE gecli SET concidolar='S', respuesta=".$this->db->escape($respu).", frespuesta=now() WHERE id=".$id);
			$sta = $this->datasis->dameval("SELECT status FROM gecli WHERE id=${id}");
			logusu('gecli',"Gestion de Cliente ${id} MODIFICADO, Autorizado pago en divisa");
			echo 'Gestion '.$id.' autorizada';
		} else {
			echo 'Gestion no encontrada';
		}
	}

	// Volverlo Marca Mov Banco
	function marca($idge=0,$id=0){
		if( $id>0 && $idge > 0){
			//$respu = $this->input->post('respuesta');
			$this->db->query("UPDATE becu SET idgecli=if(idgecli IS NULL,${idge},NULL) WHERE id=".$id);
			logusu('gecli',"Gestion de Cliente ${id} MODIFICADO");
			echo 'Cambiada la vinculacion del comentario '.$id.' ';
		} else {
			echo 'Gestion no encontrada';
		}
	}


	//******************************************************************
	// Definicion del Grid o Tabla
	//
	function defgrid($deployed = false){
		$i      = 1;
		$editar = 'false';

		$grid  = new $this->jqdatagrid;

		$grid->addField('status');
		$grid->label('St.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'center'",
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:1, maxlength: 1 }',
		));

		$grid->addField('fbanco');
		$grid->label('Fecha Mov.');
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

		$grid->addField('cod_cli');
		$grid->label('Cliente');
		$grid->params(array(
			'width'       => 50,
			'editable'    => 'false',
			'edittype'    => "'text'",
			'align'       => "'center'",
		));

		$grid->addField('sclinom');
		$grid->label('Nombre');
		$grid->params(array(
			'width'       => 160,
			'editable'    => 'false',
			'edittype'    => "'text'",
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

		$grid->addField('mdolar');
		$grid->label('Dolar');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'align'         => "'right'",
			'edittype'      => "'text'",
			'width'         => 70,
			'editrules'     => '{ required:true }',
			'editoptions'   => '{ size:10, maxlength: 10, dataInit: function (elem) { $(elem).numeric(); }  }',
			'formatter'     => "'number'",
			'formatoptions' => '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2 }'
		));

		$grid->addField('concidolar');
		$grid->label('Aprv.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
			'align'       => "'center'",
		));

		$grid->addField('descrip');
		$grid->label('Acordado');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 250,
			'edittype'      => "'textarea'",
			'editoptions'   => "'{rows:2, cols:60}'",
		));

		$grid->addField('tipo_op');
		$grid->label('Tipo');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'align'       => "'center'",
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));

		$grid->addField('codbanc');
		$grid->label('C&oacute;d.Ban.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 40,
			'edittype'      => "'text'",
			'align'       => "'center'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:2, maxlength: 2 }',
		));

		$grid->addField('banco');
		$grid->label('Banco');
		$grid->params(array(
				'width'       => 100,
				'editable'    => 'false',
				'edittype'    => "'text'",
			)
		);

		$grid->addField('numcuent');
		$grid->label('Cuenta');
		$grid->params(array(
				'width'       => 100,
				'editable'    => 'false',
				'edittype'    => "'text'",
			)
		);

		$grid->addField('numero');
		$grid->label('N&uacute;mero');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 80,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:30, maxlength: 30 }',
		));

		$grid->addField('bancocli');
		$grid->label('Banco Cli.');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('zona');
		$grid->label('Zona');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 50,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:15, maxlength: 15 }',
			'align'       => "'center'",
		));

		$grid->addField('usuario');
		$grid->label('Usuario');
		$grid->params(array(
			'search'        => 'true',
			'editable'      => $editar,
			'width'         => 100,
			'edittype'      => "'text'",
			'editrules'     => '{ required:true}',
			'editoptions'   => '{ size:20, maxlength: 20 }',
		));

		$grid->addField('fecha');
		$grid->label('Fecha');
		$grid->params(array(
			'search'        => 'false',
			'editable'      => $editar,
			'width'         => 110,
			'align'         => "'center'",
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
		$grid->setHeight('200');
		$grid->setTitle($this->titp);
		$grid->setfilterToolbar(true);
		$grid->setToolbar('false', '"top"');

		$grid->setFormOptionsE('closeAfterEdit:true, mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setFormOptionsA('closeAfterAdd:true,  mtype: "POST", width: 520, height:300, closeOnEscape: true, top: 50, left:20, recreateForm:true, afterSubmit: function(a,b){if (a.responseText.length > 0) $.prompt(a.responseText); return [true, a ];},afterShowForm: function(frm){$("select").selectmenu({style:"popup"});} ');
		$grid->setAfterSubmit("$('#respuesta').html('<span style=\'font-weight:bold; color:red;\'>'+a.responseText+'</span>'); return [true, a ];");

		$grid->setOnSelectRow('
			function(id){
				if(id){
					$.ajax({ url: "'.site_url($this->url.'tabla').'/"+id,
						success: function(msg){
							$("#ladicional").html(msg);
						}
					});
					$.ajax({
						url: "'.base_url().$this->url.'tablabaja/"+id,
						success: function(msg){
							$("#radicional").html(msg);
						}
					});
				}
			},afterInsertRow:
			function( rid, aData, rowe){
				if(typeof aData.fecha != "undefined"){
					var d1 = new Date();
					var d2 = new Date(aData.fecha.substr(0,10));
					var dife = 0;
					if(aData.status == "C"){
						$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#4D4D4D" });
					}else if(aData.status == "P"){
						dife = Math.ceil( Math.abs( d1.getTime() - d2.getTime() )/(1000*3600*24));
						if ( dife < 3 ){
							$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#008000" });
						}else{
							$(this).jqGrid( "setCell", rid, "status","", {color:"#FFFFFF", background:"#B80B0B" });
						}
					}else{
						$(this).jqGrid( "setCell", rid, "status","", {color:"#000000", background:"#E4E4E4" });
						dolar = Number(aData.mdolar);
						if ( dolar > 0 ){
							$(this).jqGrid( "setCell", rid, "mdolar",    "", {color:"#FFFFFF", background:"#008000" });
							if( aData.concidolar == "S" ){
								$(this).jqGrid( "setCell", rid, "concidolar","", {color:"#000000", background:"#0BF80D" });
							}
						}
					}
				}
			}'
		);

		$grid->setOndblClickRow(''); #show/hide navigations buttons
		$grid->setAdd(    false );   //  $this->datasis->sidapuede('GECLI','INCLUIR%' ));
		$grid->setEdit(   false );   //  $this->datasis->sidapuede('GECLI','MODIFICA%'));
		$grid->setDelete( false );   //  $this->datasis->sidapuede('GECLI','BORR_REG%'));
		$grid->setSearch( $this->datasis->sidapuede('GECLI','BUSQUEDA%'));
		$grid->setRowNum(30);
		$grid->setShrinkToFit('false');

		//$grid->setBarOptions('addfunc: gecliadd, editfunc: gecliedit, delfunc: geclidel, viewfunc: geclishow');
		$grid->setBarOptions('addfunc: gecliadd, delfunc: geclidel, viewfunc: geclishow');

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
		$grid   = $this->jqdatagrid;
		$join   = array();

		$join[] = array('table'=>'scli', 'join'=>'gecli.cliente=scli.id',      'fields'=>array('nombre AS sclinom','cliente AS cod_cli','rifci','zona'));
		$join[] = array('table'=>'banc', 'join'=>'gecli.codbanc=banc.codbanc', 'fields'=>array('numcuent','banco'), 'type'=>'left');

		$mWHERE = $grid->geneSqlWhere('gecli', $join);

		$response = $grid->getData('gecli', $join, array(), false, $mWHERE, 'if(status="C",1,if(status="N",3,0) ),fecha','DESC' );
		$rs = $grid->jsonresult($response);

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
		$check  = 0;

		unset($data['oper']);
		unset($data['id']);
		if($oper == 'add'){

		}elseif($oper == 'edit'){

		}elseif($oper == 'del'){

		}
	}

	//******************************************************************
	//
	function tabla(){
		$id   = $this->uri->segment($this->uri->total_segments());
		$id = intval($id);
		if($id==0){ return false; }
		$hoydolar = $this->datasis->tasafecha();

		$rrow   = $this->datasis->damerow("SELECT * FROM gecli WHERE id=${id}");
		if(empty($rrow)) return false;

		$dbscli   = intval($rrow['cliente']);
		$scli     = $this->datasis->damerow("SELECT * FROM scli WHERE id=${dbscli}");
		$dbcliente= $this->db->escape($scli['cliente']);

		$salida = '';
		$descrip = $rrow['descrip'];
		if(preg_match_all('@(?P<urls>(https?|ftp)://(-\.)?([^\s/?\.#-]+\.?)+(/[^\s,]*)?)@',$descrip,$m)>0){
			$o=0;
			foreach($m['urls'] as $url){
				$o++;
				$descrip = str_replace($url, "<a href='${url}' target='_blank'>link ${o}</a>",$descrip);
			}
		}

		$respuesta = $rrow['respuesta'];
		if(preg_match_all('@(?P<urls>(https?|ftp)://(-\.)?([^\s/?\.#-]+\.?)+(/[^\s,]*)?)@',$respuesta,$m)>0){
			$o=0;
			foreach($m['urls'] as $url){
				$o++;
				$respuesta = str_replace($url, "<a href='${url}' target='_blank'>link ${o}</a>",$respuesta);
			}
		}

		$titgc = round($this->datasis->dameval('SELECT SUM(preabono) FROM itgecli WHERE idgecli='.$id),2);

		// Calcula el monto indizado
		$query = $this->db->query('SELECT * FROM itgecli WHERE idgecli='.$id);
		$saldoind = $titgc;
		if($query->num_rows()>0){
			$saldoind = 0;
			foreach ($query->result() as $itgc){
				$idsmov    = $this->datasis->dameval('SELECT id FROM smov WHERE tipo_doc="'.$itgc->tipo_doc.'" AND numero="'.$itgc->numero.'" AND cod_cli='.$dbcliente); 
				$razon     = $this->datasis->razoncli($idsmov);
				$saldoind  += round($itgc->preabono*$razon,2);
			}
		}

		if ($rrow['monto'] > $saldoind ){
			if($titgc==0)
				if ( $rrow['tipo_doc'] == 'AN')
					$salida .= '<div style="font-size:16px;color:white;background:#C60808;text-align:center;width:100%;"><b>**ANTICIPO**</b></div>';
				else
					$salida .= '<div style="font-size:16px;color:white;background:#0B0C87;text-align:center;width:100%;"><b>SIN APLICACIONES</b></div>';


			else
				$salida .= '<div style="font-size:16px;color:white;background:#C60808;text-align:center;width:100%;"><b>**ANTICIPO**</b></div>';
		} 
		$salida .= '<table width=\'100%\' style="border-collapse:collapse;padding:0px;">';
		
		if ( !empty($respuesta))
			$salida .= '<tr style=\'background:#1A1A1A;color:#FFFF00;font-size:14px;\'><td colspan="2" style="text-align:center;">R:<b>'.$respuesta.'</b></td></tr>';

		$salida .= '<tr bgcolor="#FFFFFF"><td colspan="2" style="text-align:center;">'.$descrip.'</td></td></tr>';
		$salida .= '<tr bgcolor="#E7E3E7"><td>Usuario: </td><td>'.$rrow['usuario'].'</td></td></tr>';
		$salida .= '<tr bgcolor="#F1EAF1"><td>Monto Bs: </td><td>'.nformat($rrow['monto']).'</td></td></tr>';
		$salida .= '<tr bgcolor="#E7E3E7"><td>Aplicado Bs: </td><td>'.nformat($titgc).'</td></td></tr>';
		$salida .= '<tr bgcolor="#90EE90"><td>Reajustado Bs: </td><td><b>'.nformat($saldoind).'</b></td></td></tr>';
		$salida .= '<tr bgcolor="#F1EAF1"><td>Fecha: </td><td>'.dbdate_to_human($rrow['fbanco']).'</td></td></tr>';
		$salida .= '<tr bgcolor="#E7E3E7"><td>N&uacute;mero: </td><td>'.$rrow['numero'].'</td></td></tr>';
		$conti  = 'ORDINARIO';
		if ($scli['tiva']=='E') $conti  = '<b style="color:red">*ESPECIAL*</b>';
		$salida .= '<tr bgcolor=\'#F1EAF1\'><td>Contribuyente</td><td>'.$conti.'</td></td></tr>';
		$salida .= '<tr bgcolor=\'#E7E3E7\'><td>RIF: </td><td>'.$scli['rifci'].'</td></td></tr>';
		$salida .= '<tr bgcolor="#90EE90"><td>Cambio de Hoy: </td><td><b>'.nformat($hoydolar).'</b></td></td></tr>';

		$sta = trim($rrow['status']);

		$salida .= '
			<tr>
				<td align="center">
					<button style="width:100%;background-color:#008000;border:none;color:white;padding: 5px 16px;font-weight:bold;text-align: center;display: inline-block;font-size:1.4em;"  onclick="cerrar('.$id.')"   >'.(($sta!='C')? 'Cerrar':'Pendiente').'</button>
				</td>
		';
		
		if($sta!='C' && $sta != 'N')
			$salida .= '
				<td colspan="2" align="center">
					<button style="width:100%;background-color:#FA5708;border:none;color:white;padding: 5px 16px;font-weight:bold;text-align: center;display: inline-block;font-size:1.4em;"  onclick="anular('.$id.')"   >'.'Anular'.'</button>
				</td>
			</tr>';
		else
			$salida .= '<td align="center"></td></tr>';
		
		if($sta!='C' && $sta!='P'){
			$salida .= '</tr>';
			if ($rrow['mdolar'] > 0 ) {
				$salida .= '<td align="center"><button style="width:100%;background-color:#0000FF;border:none;color:white;padding: 5px 16px;font-weight:bold;text-align: center;display: inline-block;font-size:1.4em;"  onclick="pendiente('.$id.')">'.(($sta=='P')? 'Abrir Entrada':'Pendiente').'</button></td></td>';
				$salida .= '<td align="center"><button style="width:100%;background-color:#8EFF00;border:none;color:black;padding: 5px 16px;font-weight:bold;text-align: center;display: inline-block;font-size:1.4em;"  onclick="divisa('.$id.')">'.(($sta=='P')? 'Cerrar Entrada':'Divisas').'</button></td></td>';
			} else {
				$salida .= '<td colspan="2" align="center"><button style="width:100%;background-color:#0000FF;border:none;color:white;padding: 5px 16px;font-weight:bold;text-align: center;display: inline-block;font-size:1.4em;"  onclick="pendiente('.$id.')">'.(($sta=='P')? 'Abrir Entrada':'Marcar Pendiente').'</button></td></td></tr>';
			}
			$salida .= '</tr>';
		}
				
		$salida .= '</table>';
		
		// Busca si ya subio la 
		if($sta == 'A' ){
			//Revisa si ya esta asignado
			$hay = $this->datasis->dameval('SELECT COUNT(*) FROM becu WHERE idgecli='.$id);
			//$hay = intval($hay);
			if ( $hay == 0){
				$mSQL = '
				SELECT * FROM becu 
				WHERE idgecli IS NULL AND abs(monto) = '.$rrow['monto'].' AND codbanc = "'.$rrow['codbanc'].'" 
				AND ADDDATE(fecha,3) >= "'.substr($rrow['fbanco'],0,10).'"';
			} else {
				$mSQL = 'SELECT * FROM becu WHERE idgecli ='.$id;
			}

			$query  = $this->db->query($mSQL);
			if($query->num_rows()>0){
				$salida .= '<table style="width:100%;border-collapse:collapse;padding:0px;" border="0">';
				$salida .= '
				<tr style="background:#2D4870;color:white;">
					<th align=\'center\'>Fecha</th>
					<th align=\'center\'>Referencia</th>
					<th align=\'center\'></th>
				</tr>';
				foreach ($query->result_array() as $row){
					$link   = "onclick='fconsulta(".$row['id'].")' style='cursor: pointer;text-align:center;'";
					$salida .= '<tr >';
					$salida .= '<td '.$link.'><b>'.dbdate_to_human($row['fecha']).'</b></td>';
					$salida .= '<td style="text-align:center;">'.$row['referencia'].'</td>';
					$salida .= '<td style="text-align:right;border-bottom:1px solid #2B4161;" rowspan="2">';
					if ( $hay == 0){
						$salida .= '<a href=# onclick="marca('.$id.','.$row['id'].');">'.img('images/agrega4.png').'</a>';
					}else{
						$salida .= '<a href=# onclick="marca('.$id.','.$row['id'].');">'.img('images/delete.png').'</a>';
					}

					$salida .= '</td></tr>';
					$salida .= '<tr><td colspan="2" style="font-size:7;border-bottom:1px solid #2B4161;background:#E5E5E5;">'.$row['descrip'].'</td>';
					$salida .= '</tr>';
				}
				$salida .= '</table>';
			}
		}
		
		$query = $this->db->query('SELECT a.*, b.monto-b.abonos saldo FROM gecliprio a JOIN smov b ON a.tipo_doc=b.tipo_doc AND a.numero=b.numero WHERE a.idgecli='.$id);
		if($query->num_rows()>0){
			$salida .= '<br><table style="width:100%;border-collapse:collapse;padding:0px;" border="0">';
			$salida .= '
			<legend style="background:#2D4870;color:white;text-align:center;"><b>PRIORIZADO</b></legend>
			<tr style="background:#2D4870;color:white;">
				<th align=\'center\'>Tipo</th>
				<th align=\'center\'>Numero</th>
				<th align=\'center\'>Saldo</th>
			</tr>';
			foreach ($query->result() as $prio){
				$salida .= '<tr >';
				$salida .= '<td>'.$prio->tipo_doc.'</td>';
				$salida .= '<td>'.$prio->numero.'</td>';
				$salida .= '<td align="right">'.nformat($prio->saldo).'</td>';

				$salida .= '</tr>';
			}
			$salida .= '</table>';
		}


		$socio = $this->datasis->dameval('SELECT a.socio from scli a join gecli b on a.id=b.cliente  WHERE b.id='.$id);
		if ($socio<>''){
		$socio= $this->db->escape($socio);
		$query = $this->db->query('SELECT cliente,rifci from  scli WHERE cliente='.$socio.'OR socio='.$socio);
		if($query->num_rows()>0){
			$salida .= '<br><table style="width:100%;border-collapse:collapse;padding:0px;" border="0">';
			$salida .= '
			<legend style="background:#6571ac;color:white;text-align:center;"><b>Consorcios Registrados</b></legend>
			<tr style="background:#6571ac;color:white;">
				<th align=\'LEFT\'>Código</th>
				<th align=\'LEFT\'>RIF</th>
			</tr>';
			foreach ($query->result() as $cons){
				$salida .= '<tr >';
				$salida .= '<td>'.$cons->cliente.'</td>';
				$salida .= '<td>'.$cons->rifci.'</td>';

				$salida .= '</tr>';
			}
			$salida .= '</table>';
		}
		}

		echo $salida;
	}

	//******************************************************************
	//
	function tablabaja(){
		$id   = $this->uri->segment($this->uri->total_segments());
		$id = intval($id);
		if($id==0){ return false; }

		$rrow   = $this->datasis->damerow("SELECT cliente,descrip,usuario,monto,fbanco,numero,status, respuesta FROM gecli WHERE id=${id}");
		if(empty($rrow)) return false;

		$dbscli   = intval($rrow['cliente']);
		$scli     = $this->datasis->damerow("SELECT * FROM scli WHERE id=${dbscli}");
		$dbcliente= $this->db->escape($scli['cliente']);

		$salida = '<div  >  ';
		$saldo  = 0;
		$tprabo = 0;
		$tmonto = 0;
		$tabono = 0;
		$timpu  = 0;
		$mSQL   = "
		SELECT  CONCAT(a.tipo_doc,' ',a.numero) numero, a.fecha, a.vence, a.tipo_doc, a.numero num, a.monto, a.impuesto, a.abonos, a.monto-a.abonos saldo, IF( entregado IS NULL,0,DATEDIFF(a.vence,curdate())) dias, b.id idfac, b.entregado 
		FROM smov a
		LEFT JOIN sfac b ON a.transac = b.transac AND a.numero=b.numero
		WHERE a.cod_cli=${dbcliente} AND a.monto<>a.abonos AND a.tipo_doc IN ('FC','AN','NC','ND') 
		ORDER BY fecha";
		$query  = $this->db->query($mSQL);
		if($query->num_rows()>0){
			$salida .= '<table style="width:100%;border-collapse:collapse;padding:0px;">';
			$salida .= '
				<tr style="background:#2D4870;color:white;">
					<th>Factura</th>
					<th align=\'center\'>Fecha</th>
					<th align=\'center\'>Entrega</th>
					<th align=\'center\'>Vence</th>
					<th align=\'center\'>Dias</th>
					<th align=\'center\'>Monto</th>
					<th align=\'center\'>IVA</th>
					<th align=\'center\'>Abonado</th>
					<th align=\'center\'>Saldo</th>
					<th align=\'center\'>Preabono</th>
				</tr>';
			foreach ($query->result_array() as $row){
				$preabdo = $this->datasis->dameval('SELECT SUM(a.preabono) pab FROM itgecli a JOIN gecli b ON a.idgecli=b.id WHERE a.tipo_doc="'.$row['tipo_doc'].'" AND a.numero="'.$row['num'].'" AND b.status="A"');
				$tprabo += $preabdo;
				$tmonto += $row['monto'];
				$tabono += $row['abonos'];
				$timpu  += $row['impuesto'];
				$link   = "onclick='fconsulta(".$row['idfac'].")' style='cursor: pointer;text-align:center;'";
				$color = '';
				if ($preabdo > 0 ) $color = 'background:#F9F9A6;';
				$saldo = $row['monto']-$row['abonos'];
				$salida .= '<tr style="border-bottom:1px solid #2B4161;'.$color.'">';
				$salida .= '<td '.$link.'>'.$row['numero'].'</td>';
				$salida .= '<td style="text-align:center;">'.dbdate_to_human($row['fecha']).'</td>';
				$salida .= '<td style="text-align:center;">'.dbdate_to_human($row['entregado']).'</td>';
				$salida .= '<td style="text-align:center;">'.dbdate_to_human($row['vence']).'</td>';
				$salida .= '<td style="text-align:center;">'.$row['dias'].'</td>';
				$salida .= '<td style="text-align:right;">'.nformat($row['monto']).'</td>';
				$salida .= '<td style="text-align:right;">'.nformat($row['impuesto']).'</td>';
				$salida .= '<td style="text-align:right;">'.nformat($row['abonos']).'</td>';
				$salida .= '<td style="text-align:right;">'.nformat($row['saldo']).'</td>';
				$salida .= '<td style="text-align:right;">'.nformat($preabdo).'</td>';
				$salida .= '</tr>';
			}
			$salida .= '<tr style="background:#D6E4F1;font-size:9pt;">';
			$salida .= '<td colspan="5"></td>';
			$salida .= '<td style="text-align:right;"><b>'.nformat($tmonto).'</b></td>';
			$salida .= '<td style="text-align:right;"><b>'.nformat($timpu).'</b></td>';
			$salida .= '<td style="text-align:right;"><b>'.nformat($tabono).'</b></td>';
			$salida .= '<td style="text-align:right;"><b>'.nformat($saldo).'</b></td>';
			$salida .= '<td style="text-align:right;"><b>'.nformat($tprabo).'</b></td>';
			$salida .= '</tr></table>';
		}
/*
		$descrip = $rrow['descrip'];
		if(preg_match_all('@(?P<urls>(https?|ftp)://(-\.)?([^\s/?\.#-]+\.?)+(/[^\s,]*)?)@',$descrip,$m)>0){
			$o=0;
			foreach($m['urls'] as $url){
				$o++;
				$descrip = str_replace($url, "<a href='${url}' target='_blank'>link ${o}</a>",$descrip);
			}
		}

		$respuesta = $rrow['respuesta'];
		if(preg_match_all('@(?P<urls>(https?|ftp)://(-\.)?([^\s/?\.#-]+\.?)+(/[^\s,]*)?)@',$respuesta,$m)>0){
			$o=0;
			foreach($m['urls'] as $url){
				$o++;
				$respuesta = str_replace($url, "<a href='${url}' target='_blank'>link ${o}</a>",$respuesta);
			}
		}

		$titgc = round($this->datasis->dameval('SELECT SUM(preabono) FROM itgecli WHERE idgecli='.$id),2);

		if ($rrow['monto'] > $titgc ){
			if($titgc==0)
				$salida .= '<div style="font-size:16px;color:white;background:#0B0C87;text-align:center;width:100%;"><b>SIN APLICACIONES</b></div>';
			else
				$salida .= '<div style="font-size:16px;color:white;background:#C60808;text-align:center;width:100%;"><b>**ANTICIPO**</b></div>';
		} 
		$salida .= '<table width=\'100%\' style="border:1px solid grey;">';
		
		if ( !empty($respuesta))
			$salida .= '<tr style=\'background:#1A1A1A;color:#FFFF00;font-size:14px;\'><td colspan="2">R:<b>'.$respuesta.'</b></td></tr>';

		$salida .= '<tr bgcolor=\'#e7e3e7\'><td colspan="2">'.$descrip.'</td></td></tr>';
		$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Usuario: </td><td>'.$rrow['usuario'].'</td></td></tr>';
		$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Monto Bs: </td><td>'.nformat($rrow['monto']).'</td></td></tr>';
		$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Aplicado Bs: </td><td>'.nformat($titgc).'</td></td></tr>';
		$salida .= '<tr bgcolor=\'#e7e3e7\'><td>Fecha: </td><td>'.dbdate_to_human($rrow['fbanco']).'</td></td></tr>';
		$salida .= '<tr bgcolor=\'#e7e3e7\'><td>N&uacute;mero: </td><td>'.$rrow['numero'].'</td></td></tr>';
		$salida .= '<tr bgcolor=\'#e7e3e7\'><td>RIF: </td><td>'.$scli['rifci'].'</td></td></tr>';
		$sta = trim($rrow['status']);

		$salida .= '
		<tr>
			<td colspan="2" align="center">
				<button style="width:100%;background-color:#4CAF50;border:none;color:white;padding: 10px 32px;font-weight:bold;text-align: center;display: inline-block;font-size:1.4em;"  onclick="cerrar('.$id.')"   >'.(($sta!='C')? 'Cerrar Entrada':'Marcar Pendiente').'</button>
			</td>
		</tr>';
		
		if($sta!='C' && $sta != 'N')
		$salida .= '
		<tr>
			<td colspan="2" align="center">
				<button style="width:100%;background-color:#FA5708;border:none;color:white;padding: 10px 32px;font-weight:bold;text-align: center;display: inline-block;font-size:1.4em;"  onclick="anular('.$id.')"   >'.'Anular'.'</button>
			</td>
		</tr>';
		
		if($sta!='C' && $sta!='P')
			$salida .= '<tr><td colspan="2" align="center"><button style="width:100%;background-color:#0000FF;border:none;color:white;padding: 10px 32px;font-weight:bold;text-align: center;display: inline-block;font-size:1.4em;"  onclick="pendiente('.$id.')">'.(($sta=='P')? 'Abrir Entrada':'Marcar Pendiente').'</button></td></td></tr>';
		$salida .= '</table>';
*/
		echo $salida;
	}


	//******************************************************************
	// Edicion
	function dataedit(){
		$this->rapyd->load('dataedit');
		$script= '
		$(function(){
			$("#fecha").datepicker({dateFormat:"dd/mm/yy"});
			$(".inputnum").numeric(".");
		});';


		$do = new DataObject('gecli');
		$do->pointer('scli' ,'gecli.cliente=scli.id','scli.nombre AS sclinombre, scli.rifci AS sclirifci','left');

		$edit = new DataEdit('', $do);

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

		$edit->sclinombre = new inputField('Cliente','sclinombre');
		$edit->sclinombre->rule='';
		$edit->sclinombre->pointer = true;

		$edit->sclirifci = new inputField('RIF/CI','sclirifci');
		$edit->sclirifci->rule='';
		$edit->sclirifci->pointer = true;
		$edit->sclirifci->in = 'sclinombre';

		$edit->cliente = new hiddenField('','cliente');
		$edit->cliente->rule='integer';
		$edit->cliente->css_class='inputonlynum';
		$edit->cliente->size =13;
		$edit->cliente->maxlength =11;
		$edit->cliente->in = 'sclinombre';

		$edit->fecha = new inputField('Fecha','fecha');
		$edit->fecha->rule='';
		$edit->fecha->size =10;
		$edit->fecha->maxlength =8;
		$edit->fecha->when = array('show');

		$edit->descrip = new textareaField('Nota','descrip');
		$edit->descrip->rule='';
		$edit->descrip->cols = 70;
		$edit->descrip->rows = 4;

		$edit->codbanc = new dropdownField('Banco','codbanc');
        $edit->codbanc->option('','Seleccionar');
        $edit->codbanc->options("SELECT codbanc, CONCAT_WS('-',codbanc,banco) AS label FROM banc WHERE tbanco!='CAJ' AND codbanc<>'00' ORDER BY codbanc");

		$edit->tipo_op = new dropdownField('Tipo Operaci&oacute;n','tipo_op');
		$edit->tipo_op->option('-','Seleccionar');
		$edit->tipo_op->option('NC','Transferencia');
		$edit->tipo_op->option('DE','Dep&oacute;sito');

		$edit->numero = new inputField('N&uacute;mero','numero');
		$edit->numero->rule='';
		$edit->numero->size =32;
		$edit->numero->maxlength =30;

		$edit->fbanco = new dateonlyField('Fecha M.Banco','fbanco');
		$edit->fbanco->rule='chfecha';
		$edit->fbanco->calendar=false;
		$edit->fbanco->size =10;
		$edit->fbanco->maxlength =8;

		$edit->monto = new inputField('Monto','monto');
		$edit->monto->rule='numeric';
		$edit->monto->css_class='inputnum';
		$edit->monto->size =21;
		$edit->monto->maxlength =19;

		$edit->usuario = new autoUpdateField('usuario',$this->session->userdata('usuario'),$this->session->userdata('usuario'));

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
			//$data['content']  =  $this->load->view('view_gecli', $conten, false);
		}
	}

	function _pre_insert($do){
		$do->set('status','A');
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
		logusu($do->table,"Gestion de cliente ${primary} CREADA");
	}

	function _post_update($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Gestion de cliente ${primary} MODIFICADA");
	}

	function _post_delete($do){
		$primary =implode(',',$do->pk);
		logusu($do->table,"Gestion de cliente ${primary} ELIMINADA");
	}

	//******************************************************************
	// 
	function leemecli(){
		$mSQL = '
		SELECT  a.id, a.cliente, a.descrip, a.codbanc, a.monto, a.numero, a.fbanco, a.status, 
				a.usuario, a.fecha, a.bancocli, a.mdolar 
		FROM wecli   a 
		JOIN itwecli b ON a.id=b.idwecli 
		WHERE a.status = "A" 
		GROUP BY a.cliente,a.usuario,a.monto, a.mdolar'; 
		$bd = $this->db->query($mSQL);
		if($bd->num_rows()>0){
			foreach($bd->result() as $dt){
				$data= array(
					'cliente' =>$dt->cliente,
					'descrip' =>$dt->descrip,
					'codbanc' =>$dt->codbanc,
					'monto'   =>$dt->monto,
					'numero'  =>$dt->numero,
					'fbanco'  =>$dt->fbanco,
					'status'  =>$dt->status,
					'usuario' =>$dt->usuario,
					'fecha'   =>date('Y-m-d H:i:s'),
					'bancocli'=>$dt->bancocli,
					'mdolar'  =>$dt->mdolar
				);
				$this->db->insert('gecli',$data);
				$id = $this->db->insert_id();
				
				$bd2 = $this->db->query("SELECT * FROM itwecli WHERE idwecli='$dt->id'");
				foreach($bd2->result() as $dt2){
					$data2 = array(
						'idgecli'  => $id,
						'tipo_doc' => $dt2->tipo_doc,
						'numero'   => $dt2->numero,
						'preabono' => $dt2->preabono,
						'dcambio'  => $dt2->dcambio
					);
					$this->db->insert('itgecli',$data2);

					$data3 = array(
						'idgecli'  => $id,
						'tipo_doc' => $dt2->tipo_doc,
						'numero'   => $dt2->numero
					);
					$this->db->insert('gecliprio',$data3);
					
					if($this->db->affected_rows()>0){ 
						$this->db->query("UPDATE wecli set status='E' WHERE id='$dt->id'");
						$this->db->query("DELETE FROM wecli WHERE id NOT IN (SELECT idwecli FROM itwecli);");
						$this->db->query("DELETE FROM itwecli WHERE idwecli NOT IN (SELECT id FROM wecli);");
						echo "Pagos Leidos satisfactoriamente.";
					}
				}
			}
	    } else {
			$this->db->query("DELETE FROM wecli WHERE id NOT IN (SELECT idwecli FROM itwecli)");
			$this->db->query("DELETE FROM itwecli WHERE idwecli NOT IN (SELECT id FROM wecli)");
			echo "No hay pagos web.";
	    }
	}


}
